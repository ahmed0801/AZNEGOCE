<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\DiscountGroup;
use App\Models\Item;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Règles de remise d'un groupe remise CLIENT. Chaque règle = filtres (mêmes critères que l'inventaire) + remise %.
 * Pour un article et un client : parmi les règles du groupe du client qui correspondent à l'article, la plus avantageuse
 * s'applique (jamais de cumul). Les règles sont lues une fois (cache court) puis comparées en mémoire : aucun coût par article.
 */
class DiscountResolver
{
    const KEYS = ['categories', 'subcategories', 'brands', 'suppliers', 'article_groups'];

    private static $has = null;
    private static $mem = [];

    public static function ready()
    {
        if (self::$has === null) {
            try { self::$has = Schema::hasTable('discount_rules'); } catch (\Throwable $e) { self::$has = false; }
        }
        return self::$has;
    }

    public static function forget($groupId)
    {
        unset(self::$mem[(int) $groupId]);
        try { Cache::forget('disc_rules:' . (int) $groupId); } catch (\Throwable $e) { }
    }

    /** Règles actives (toutes dates confondues) d'un groupe, en tableaux simples. */
    private function load($groupId)
    {
        $groupId = (int) $groupId;
        if (isset(self::$mem[$groupId])) return self::$mem[$groupId];
        $fetch = function () use ($groupId) {
            return DB::table('discount_rules')->where('discount_group_id', $groupId)->where('active', 1)->orderBy('id')->get()->map(function ($r) {
                return ['id' => (int) $r->id, 'name' => $r->name, 'rate' => (float) $r->rate, 'filters' => self::cleanFilters(json_decode((string) $r->filters, true) ?: []),
                        'starts_at' => $r->starts_at, 'ends_at' => $r->ends_at];
            })->all();
        };
        try { $rules = Cache::remember('disc_rules:' . $groupId, 120, $fetch); } catch (\Throwable $e) { $rules = $fetch(); }
        return self::$mem[$groupId] = $rules;
    }

    public function activeRules($groupId)
    {
        if (!self::ready() || !$groupId) return [];
        $today = date('Y-m-d');
        return array_values(array_filter($this->load($groupId), function ($r) use ($today) {
            return (!$r['starts_at'] || substr($r['starts_at'], 0, 10) <= $today) && (!$r['ends_at'] || substr($r['ends_at'], 0, 10) >= $today);
        }));
    }

    /** Filtres nettoyés (listes de chaînes sans doublon + textes). */
    public static function cleanFilters(array $f)
    {
        $o = [];
        foreach (self::KEYS as $k) {
            $v = isset($f[$k]) ? (array) $f[$k] : [];
            $o[$k] = array_values(array_unique(array_slice(array_filter(array_map(function ($x) { return trim((string) $x); }, $v), function ($x) { return $x !== ''; }), 0, 300)));
        }
        foreach (['code_like', 'name_like'] as $k) $o[$k] = isset($f[$k]) ? trim(mb_substr((string) $f[$k], 0, 80)) : '';
        return $o;
    }

    public static function isEmptyFilter(array $f)
    {
        foreach (self::KEYS as $k) if (!empty($f[$k])) return false;
        return $f['code_like'] === '' && $f['name_like'] === '';
    }

    /** L'article correspond-il aux filtres ? (tous les critères se cumulent ; plusieurs choix d'un même critère = OU) */
    public function matches(array $f, $item)
    {
        if ($f['categories'] && !in_array((string) $item->category_id, $f['categories'], true)) return false;
        if ($f['subcategories'] && !in_array((string) $item->subcategory_id, $f['subcategories'], true)) return false;
        if ($f['brands'] && !in_array((string) $item->brand_id, $f['brands'], true)) return false;
        if ($f['article_groups'] && !in_array((string) $item->discount_group_id, $f['article_groups'], true)) return false;
        if ($f['suppliers']) {
            $ok = false;
            foreach (['codefournisseur', 'codefournisseur_2', 'codefournisseur_3'] as $c) if ($item->$c !== null && $item->$c !== '' && in_array((string) $item->$c, $f['suppliers'], true)) { $ok = true; break; }
            if (!$ok) return false;
        }
        if ($f['code_like'] !== '' && mb_stripos((string) $item->code, $f['code_like']) === false) return false;
        if ($f['name_like'] !== '' && mb_stripos((string) $item->name, $f['name_like']) === false) return false;
        return true;
    }

    /** Meilleure règle applicable (null si aucune). Un article à prix net n'a jamais de remise : à gérer par l'appelant. */
    public function best($item, Customer $customer)
    {
        $gid = (int) $customer->discount_group_id;
        if (!$gid) return null;
        $best = null;
        foreach ($this->activeRules($gid) as $r) {
            if ($r['rate'] <= 0 || !$this->matches($r['filters'], $item)) continue;
            if (!$best || $r['rate'] > $best['rate']) $best = $r;
        }
        return $best;
    }

    /** Requête d'articles actifs correspondant aux filtres (pour le compteur « N articles concernés »). */
    public function query(array $f)
    {
        $q = DB::table('items')->where(function ($w) { $w->where('items.is_active', 1)->orWhereNull('items.is_active'); });
        if ($f['categories']) $q->whereIn('items.category_id', $f['categories']);
        if ($f['subcategories']) $q->whereIn('items.subcategory_id', array_map('intval', $f['subcategories']));
        if ($f['brands']) $q->whereIn('items.brand_id', array_map('intval', $f['brands']));
        if ($f['article_groups']) $q->whereIn('items.discount_group_id', array_map('intval', $f['article_groups']));
        if ($f['suppliers']) $q->where(function ($w) use ($f) {
            $w->whereIn('items.codefournisseur', $f['suppliers'])->orWhereIn('items.codefournisseur_2', $f['suppliers'])->orWhereIn('items.codefournisseur_3', $f['suppliers']);
        });
        $like = function ($v) { return '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $v) . '%'; };
        if ($f['code_like'] !== '') $q->where('items.code', 'like', $like($f['code_like']));
        if ($f['name_like'] !== '') $q->where('items.name', 'like', $like($f['name_like']));
        return $q;
    }

    private function names($table, $col, array $ids, $keyCol = 'id')
    {
        if (!$ids) return [];
        return DB::table($table)->whereIn($keyCol, $ids)->orderBy($col)->pluck($col)->all();
    }

    /** Phrase lisible des critères : « marque BOSCH, TRW · famille Freinage ». */
    public function summary(array $f)
    {
        $short = function (array $n) { $c = count($n); return implode(', ', array_slice($n, 0, 3)) . ($c > 3 ? ' +' . ($c - 3) : ''); };
        $p = [];
        if ($f['categories']) $p[] = 'famille ' . $short(DB::table('item_categories')->whereIn('id', $f['categories'])->orderBy('id')->get(['id', 'name'])->map(function ($c) { return $c->id . ' - ' . $c->name; })->all());
        if ($f['subcategories']) $p[] = 'sous-famille ' . $short(DB::table('item_subcategories')->whereIn('id', array_map('intval', $f['subcategories']))->orderBy('code')->get(['code', 'name'])->map(function ($c) { return (trim((string) $c->code) !== '' ? $c->code . ' - ' : '') . $c->name; })->all());
        if ($f['brands']) $p[] = 'marque ' . $short($this->names('brands', 'name', array_map('intval', $f['brands'])));
        if ($f['suppliers']) $p[] = 'fournisseur ' . $short($this->names('suppliers', 'name', $f['suppliers'], 'code'));
        if ($f['article_groups']) $p[] = 'groupe article ' . $short($this->names('discount_groups', 'name', array_map('intval', $f['article_groups'])));
        if ($f['code_like'] !== '') $p[] = 'code contenant « ' . $f['code_like'] . ' »';
        if ($f['name_like'] !== '') $p[] = 'désignation contenant « ' . $f['name_like'] . ' »';
        return $p ? implode(' · ', $p) : 'tous les articles';
    }

    /** Règles du groupe d'un client, prêtes à afficher (portail « Mes conditions » ; ne contient aucune donnée interne). */
    public function publicRules(Customer $customer)
    {
        return array_map(function ($r) {
            return ['name' => $r['name'], 'rate' => $r['rate'], 'summary' => $this->summary($r['filters']), 'ends_at' => $r['ends_at']];
        }, array_values(array_filter($this->activeRules($customer->discount_group_id), function ($r) { return $r['rate'] > 0; })));
    }
}
