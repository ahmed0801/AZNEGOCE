<?php

namespace App\Services;

use App\Models\B2bSetting;
use App\Models\Customer;
use App\Models\CustomerB2bSetting;
use App\Models\Item;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Catalogue du portail B2B : recherche « métier » (références, codes-barres, désignation), filtres à compteurs,
 * suggestions instantanées, équivalences, stock affiché selon les réglages, prix du service de prix.
 *
 * SÉCURITÉ : ce service ne renvoie QUE des champs publics (référence, désignation, marque, catégorie, unité, TecDoc,
 * stock autorisé, prix client). Jamais de prix d'achat, remise d'achat, code fournisseur, marge ou emplacement.
 */
class PortalCatalogService
{
    const PER_PAGE = 24;
    /** Au-delà, on n'affiche plus le total exact (« 10 000+ articles ») : évite de compter des centaines de milliers de lignes. */
    const COUNT_CAP = 10000;
    /** Recherche texte : au plus ID_CAP articles trouvés => on mémorise leurs identifiants (une seule recherche large par saisie). */
    const ID_CAP = 500;
    /** Délai maximum (ms) d'une recherche large, 0 = aucune limite (par défaut : une limite ferait « perdre » des résultats valides si le serveur est lent). */
    const WIDE_MS = 0;
    /** Stock total d'un article : sous-requête corrélée (évalue seulement les articles trouvés, au lieu d'agréger tout le stock à chaque recherche). */
    const STOCK = '(SELECT COALESCE(SUM(sx.quantity), 0) FROM stocks sx WHERE sx.item_id = items.id)';

    /** Stock vu par le portail : stock réel, moins les quantités réservées par les commandes portail en cours si l'option est active. */
    public static function stockSql()
    {
        if (!PortalReservation::enabled()) return self::STOCK;
        return 'GREATEST(' . self::STOCK . ' - ' . PortalReservation::reservedSql('items.id') . ', 0)';
    }

    private $s;
    private $pricing;
    private $customerId = 0;
    private $userId = 0;
    private static $hasNorm = null;
    private $refStageMemo = [];
    private $noWide = false;       // vrai (suggestions) = jamais de balayage large du catalogue : seulement les recherches indexées / FULLTEXT
    private $legacy = false;      // vrai = recherche large LIKE '%mot%' (repli quand l'index FULLTEXT ne trouve rien)
    private static $nameFt = null;

    public function __construct(B2bSetting $s = null)
    {
        $this->s = $s ?: B2bSetting::current();
        $this->pricing = new B2bPricingService($this->s);
    }

    /** Client et utilisateur courants (favoris, panier). */
    public function forUser($customerId, $userId)
    {
        $this->customerId = (int) $customerId;
        $this->userId = (int) $userId;
        return $this;
    }

    // ───────────────────────── utilitaires ─────────────────────────

    private function hasNormColumns()
    {
        if (self::$hasNorm === null) {
            self::$hasNorm = Cache::remember('portal_has_norm_cols', 3600, function () {
                return Schema::hasColumn('items', 'search_refs') && Schema::hasColumn('items', 'code_norm');
            });
        }
        return self::$hasNorm;
    }

    private function likeEscape($v)
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $v);
    }

    public static function normalizeRef($q)
    {
        return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $q));
    }

    public static function tokens($q)
    {
        $t = array_values(array_filter(preg_split('/\s+/u', mb_strtolower(trim((string) $q))), function ($x) { return $x !== ''; }));
        return array_slice($t, 0, 6);
    }

    /** ref | barcode | text : pour indiquer au client ce que le moteur a compris. */
    public static function kindOf($q)
    {
        $n = self::normalizeRef($q);
        if ($n !== '' && ctype_digit($n) && strlen($n) >= 8 && strlen($n) <= 14 && !preg_match('/[A-Za-z]/', $q)) return 'barcode';
        if (strlen($n) >= 4 && preg_match('/[0-9]/', $n) && !preg_match('/\s{2,}/', $q)) return 'ref';
        return 'text';
    }

    private function cleanIds($v)
    {
        $out = [];
        foreach ((array) $v as $x) {
            if (is_scalar($x) && $x !== '' && strlen((string) $x) <= 40) $out[] = (string) $x;
        }
        return array_slice(array_values(array_unique($out)), 0, 30);
    }

    // ───────────────────────── requêtes ─────────────────────────

    /** Index FULLTEXT sur items.name présent ? (migration 2026_12_22_120000 ; sinon l'ancienne recherche LIKE continue seule). */
    private function hasNameFt()
    {
        if (self::$nameFt === null) {
            self::$nameFt = Cache::remember('portal_name_ft', 600, function () {
                try {
                    return DB::table('information_schema.statistics')->where('table_schema', DB::raw('DATABASE()'))->where('table_name', 'items')
                        ->where('column_name', 'name')->where('index_type', 'FULLTEXT')->exists();
                } catch (\Throwable $e) { return false; }
            });
        }
        return (bool) self::$nameFt;
    }

    /** Mots de la saisie, découpés sur toute ponctuation : [mots >= 3 lettres (index), mots courts (mot entier)]. */
    private function ftParts(array $tokens)
    {
        $long = []; $short = [];
        foreach ($tokens as $t) {
            foreach (preg_split('/[^\p{L}\p{N}]+/u', $t, -1, PREG_SPLIT_NO_EMPTY) as $p) {
                if (mb_strlen($p) >= 3) $long[] = $p; else $short[] = $p;
            }
        }
        return [array_slice(array_unique($long), 0, 6), array_slice(array_unique($short), 0, 4)];
    }

    /** Désignation via FULLTEXT : chaque mot = début de mot obligatoire (+filt* +air*) ; mots de 1-2 lettres = mot entier, en filtre sur les résultats déjà trouvés. */
    private function applyNameFt($qb, array $tokens)
    {
        list($long, $short) = $this->ftParts($tokens);
        $qb->whereRaw('MATCH(items.name) AGAINST (? IN BOOLEAN MODE)', [implode(' ', array_map(function ($p) { return '+' . $p . '*'; }, $long))]);
        foreach ($short as $p) {
            $qb->whereRaw("CONCAT(' ', REPLACE(REPLACE(REPLACE(REPLACE(items.name, '-', ' '), '/', ' '), '.', ' '), ',', ' '), ' ') LIKE ?", ['% ' . $this->likeEscape($p) . ' %']);
        }
    }

    /** Requête FULLTEXT « un des mots » (mots de 3 lettres et plus, début de mot) ou '' si indisponible. */
    private function approxFt(array $tokens)
    {
        if ($this->legacy || !$this->hasNameFt()) return '';
        list($long) = $this->ftParts($tokens);
        return $long ? implode(' ', array_map(function ($p) { return $p . '*'; }, $long)) : '';
    }

    /** La recherche texte peut-elle passer par FULLTEXT (désignation seule, sans balayage des références) ? */
    private function ftApplicable($q, array $tokens)
    {
        if ($this->legacy || !$this->hasNameFt()) return false;
        $kind = self::kindOf($q);
        if ($kind !== 'text' && count($tokens) < 2) return false;     // une référence seule non trouvée par l'étape 1 : recherche large habituelle
        list($long) = $this->ftParts($tokens);
        return count($long) > 0;
    }

    /**
     * ÉTAPE 1 de la recherche « référence » : égalité / DÉBUT de référence sur des colonnes INDEXÉES
     * (code_norm, ref_appel_norm, code-barres). Instantané même avec 700 000 articles, contrairement à LIKE '%…%'.
     */
    private function applyRefStage($qb, $q)
    {
        $norm = self::normalizeRef($q);
        $bar = preg_replace('/\s+/', '', trim((string) $q));
        $qb->where(function ($w) use ($norm, $bar) {
            $w->orWhere('items.code_norm', 'LIKE', $this->likeEscape($norm) . '%');
            \App\Services\RefNormalizer::appel($w, 'items.ref_appel_norm', $norm, true);
            if ($bar !== '' && ctype_digit($bar) && strlen($bar) >= 8 && strlen($bar) <= 14) $w->orWhere('items.barcode', $bar);
        });
    }

    /** Vrai si la saisie ressemble à une référence ET que l'étape 1 (indexée) trouve au moins un article. Sinon : recherche large habituelle. */
    private function useRefStage($q)
    {
        $q = trim((string) $q);
        if ($q === '' || !$this->hasNormColumns()) return false;
        if (isset($this->refStageMemo[$q])) return $this->refStageMemo[$q];
        $ok = false;
        $kind = self::kindOf($q);
        if ($kind === 'ref' || $kind === 'barcode') {
            try {
                $probe = DB::table('items')->where('items.is_active', 1);
                PortalVisibility::apply($probe);
                $this->applyRefStage($probe, $q);
                $ok = $probe->limit(1)->exists();
            } catch (\Throwable $e) { $ok = false; }
        }
        return $this->refStageMemo[$q] = $ok;
    }

    /** Condition « texte » (références + désignation) appliquée à un builder Eloquent ou Query. */
    private function applyQuery($qb, $q, $approx = false)
    {
        $q = trim((string) $q);
        if ($q === '') return;
        if (!$approx && $this->useRefStage($q)) { $this->applyRefStage($qb, $q); return; }   // référence trouvée : pas de balayage large
        $norm = self::normalizeRef($q);
        $tokens = self::tokens($q);

        if (!$approx && $this->ftApplicable($q, $tokens)) { $this->applyNameFt($qb, $tokens); return; }
        // résultats approchants : au moins un des mots (début de mot), via l'index FULLTEXT au lieu de LIKE '%mot%' sur tout le catalogue
        if ($approx && ($ft = $this->approxFt($tokens)) !== '') { $qb->whereRaw('MATCH(items.name) AGAINST (? IN BOOLEAN MODE)', [$ft]); return; }
        if ($this->noWide) { $qb->whereRaw('1 = 0'); return; }

        $qb->where(function ($w) use ($norm, $tokens, $q, $approx) {
            if ($norm !== '') {
                if ($this->hasNormColumns()) {
                    $w->orWhere('items.search_refs', 'LIKE', '%' . $this->likeEscape($norm) . '%');
                    // références d'appel : recherche large = aussi une partie de la référence (sous-chaîne), comme pour la référence article
                    if (\App\Services\RefNormalizer::hasAppel()) $w->orWhere('items.ref_appel_norm', 'LIKE', '%' . $this->likeEscape($norm) . '%');
                    else \App\Services\RefNormalizer::appel($w, 'items.ref_appel_norm', $norm, true);
                } else {
                    $w->orWhere('items.code', 'LIKE', '%' . $this->likeEscape($q) . '%')
                      ->orWhere('items.Ref_TecDoc', 'LIKE', '%' . $this->likeEscape($q) . '%')
                      ->orWhere('items.barcode', 'LIKE', '%' . $this->likeEscape($q) . '%');
                }
            }
            if ($approx) {
                // résultats approchants : au moins un des mots
                $w->orWhere(function ($n) use ($tokens) {
                    foreach ($tokens as $t) {
                        if (mb_strlen($t) >= 3) $n->orWhere('items.name', 'LIKE', '%' . $this->likeEscape($t) . '%');
                    }
                });
            } else {
                // désignation : tous les mots, dans n'importe quel ordre
                $w->orWhere(function ($n) use ($tokens) {
                    foreach ($tokens as $t) {
                        $n->where('items.name', 'LIKE', '%' . $this->likeEscape($t) . '%');
                    }
                });
            }
        });
    }

    private $idMemo = [];
    private static $hasTecdocNorm = null;
    /** Recherche « partie de référence » rapide : au plus FAST_CAP articles retenus (sinon ancienne recherche). */
    const FAST_CAP = 3000;

    private function hasTecdocNorm()
    {
        if (self::$hasTecdocNorm === null) {
            self::$hasTecdocNorm = (bool) Cache::remember('portal_has_tecdoc_norm', 600, function () {
                try { return Schema::hasColumn('items', 'tecdoc_norm'); } catch (\Throwable $e) { return false; }
            });
        }
        return self::$hasTecdocNorm;
    }

    /**
     * Référence saisie seule (un seul mot, avec chiffres) et rien trouvé en DÉBUT de référence : recherche d'une PARTIE de référence,
     * en plusieurs petites requêtes qui ne lisent chacune QUE leur index (code_norm, tecdoc_norm, référence d'appel, code-barres, début de mot de la désignation),
     * au lieu d'un balayage de toutes les fiches articles. Retourne la liste d'identifiants, ou null si non applicable (ancienne recherche).
     */
    private function fastRefIds($q)
    {
        $q = trim((string) $q);
        if ($this->legacy || $q === '' || !$this->hasNormColumns() || !$this->hasTecdocNorm()) return null;
        if (self::kindOf($q) === 'text' || count(self::tokens($q)) !== 1) return null;
        if ($this->useRefStage($q)) return null;                 // trouvé en début de référence : recherche indexée habituelle
        $norm = self::normalizeRef($q);
        if (strlen($norm) < 3) return null;
        try {
            $like = '%' . $this->likeEscape($norm) . '%';
            $ids = [];
            // chaque requête ne touche QUE son index (sélection de l'id seul, aucune autre condition : MySQL lit l'index sans ouvrir les fiches) ;
            // « actif » et visibilité sont vérifiés ensuite, par identifiant, sur les seuls articles trouvés
            $add = function ($qb) use (&$ids) {
                foreach ($qb->limit(self::FAST_CAP + 1)->pluck('items.id') as $id) $ids[(int) $id] = true;
            };
            $base = function () { return DB::table('items'); };
            $add($base()->where('items.code_norm', 'LIKE', $like));
            $add($base()->where('items.tecdoc_norm', 'LIKE', $like));
            if (\App\Services\RefNormalizer::hasAppel()) $add($base()->where('items.ref_appel_norm', 'LIKE', $like));
            $bar = preg_replace('/\s+/', '', $q);
            if ($bar !== '' && ctype_digit($bar) && strlen($bar) >= 8 && strlen($bar) <= 14) $add($base()->where('items.barcode', $bar));
            if ($this->hasNameFt()) {                              // début de mot dans la désignation (ex. « 0W20 », « FLEX5 »)
                list($long) = $this->ftParts(self::tokens($q));
                if ($long) { $n = $base(); $this->applyNameFt($n, self::tokens($q)); $add($n); }
            }
            if (count($ids) > self::FAST_CAP) return null;
            if (!$ids) return [];
            $ok = [];
            foreach (array_chunk(array_keys($ids), 1000) as $ch) {
                $v = DB::table('items')->whereIn('items.id', $ch)->where('items.is_active', 1);
                PortalVisibility::apply($v);
                foreach ($v->pluck('items.id') as $id) $ok[] = (int) $id;
            }
            return $ok;
        } catch (\Throwable $e) { return null; }
    }

    /**
     * Identifiants des articles qui correspondent au TEXTE saisi (avant filtres marque/famille/stock), ou null si plus de ID_CAP
     * (on retombe alors sur le fonctionnement d'origine). La recherche (parfois large = balayage du catalogue) n'est exécutée QU'UNE FOIS
     * par saisie : comptage, liste, compteurs de filtres et suggestions réutilisent ce résultat (cache 90 s), au lieu de la refaire chacun.
     */
    private function textIds($q, $approx)
    {
        $q = trim((string) $q);
        if ($q === '') return null;
        $key = md5($q) . ($approx ? 'a' : 'n') . ($this->legacy ? 'l' : 'f') . ($this->noWide ? 'w' : 'n') . ($this->hasNameFt() ? 't' : 'x') . PortalVisibility::sig();
        if (array_key_exists($key, $this->idMemo)) return $this->idMemo[$key];
        $ck = 'portal_tids_' . $key;
        try { $hit = Cache::get($ck); } catch (\Throwable $e) { $hit = null; }
        if ($hit !== null) return $this->idMemo[$key] = ($hit === false ? null : $hit);
        $ids = null; $ttl = 90;
        $fast = $approx ? null : $this->fastRefIds($q);
        if ($fast !== null) {
            try { Cache::put($ck, $fast, $ttl); } catch (\Throwable $e) { }
            return $this->idMemo[$key] = $fast;
        }
        try {
            $qb = DB::table('items')->where('items.is_active', 1);
            PortalVisibility::apply($qb);
            $this->applyQuery($qb, $q, $approx);
            $rows = $qb->select(self::WIDE_MS > 0 ? DB::raw('/*+ MAX_EXECUTION_TIME(' . self::WIDE_MS . ') */ items.id') : 'items.id')->limit(self::ID_CAP + 1)->get();
            $ids = $rows->count() > self::ID_CAP ? false : $rows->pluck('id')->map(function ($v) { return (int) $v; })->all();
        } catch (\Throwable $e) {
            $m = $e->getMessage();
            if (stripos($m, 'maximum statement execution time') !== false || strpos($m, '3024') !== false) {
                \Log::warning('[portail-recherche] délai dépassé (' . self::WIDE_MS . ' ms) pour « ' . mb_substr($q, 0, 60) . ' » : traité comme sans résultat');
                $ids = []; $ttl = 20;
            } else { $ids = false; $ttl = 5; }     // erreur inattendue : fonctionnement d'origine
        }
        try { Cache::put($ck, $ids, $ttl); } catch (\Throwable $e) { }
        return $this->idMemo[$key] = ($ids === false ? null : $ids);
    }

    /** Condition « texte » : liste d'identifiants déjà trouvée si elle existe, sinon recherche habituelle. */
    private function applyText($qb, $q, $approx)
    {
        $q = trim((string) $q);
        if ($q === '') return;
        $ids = $this->textIds($q, $approx);
        if ($ids !== null) { $qb->whereIn('items.id', $ids); return; }
        $this->applyQuery($qb, $q, $approx);
    }

    private function applyFilters($qb, array $f, $skip = null)
    {
        if ($skip !== 'brand' && !empty($f['brand']))       $qb->whereIn('items.brand_id', $f['brand']);
        if ($skip !== 'category' && !empty($f['category'])) $qb->whereIn('items.category_id', $f['category']);
        if ($skip !== 'sub' && !empty($f['sub']))           $qb->whereIn('items.subcategory_id', $f['sub']);
        if (!empty($f['fav'])) {
            $qb->whereIn('items.id', function ($s) {
                $s->select('item_id')->from('portal_favorites')->where('customer_id', $this->customerId);
            });
        }
        $this->applyShortcut($qb, $f);
    }

    /** Vrai si au moins un filtre « raccourci » (référence, désignation, top ventes) est actif. */
    public static function hasShortcut(array $f)
    {
        return trim((string) ($f['ref'] ?? '')) !== '' || trim((string) ($f['desc'] ?? '')) !== '' || (int) ($f['top'] ?? 0) > 0;
    }

    /** Filtres du raccourci d'une marque : référence commence par / contient, désignation commence par / contient, top ventes. */
    private function applyShortcut($qb, array $f)
    {
        $ref = trim((string) ($f['ref'] ?? ''));
        // raccourci à ARTICLES PRÉCIS (« #12-ab34 » : n° du raccourci + empreinte de sa liste) : seuls ces articles s'affichent
        if ($ref !== '' && preg_match('/^#([0-9]+)(?:-[a-z0-9]{1,12})?$/', $ref, $pm)) {
            $qb->whereIn('items.id', $this->pinnedIds((int) $pm[1]) ?: [0]);
            return;
        }
        if ($ref !== '') {
            $starts = ($f['refm'] ?? 'starts') !== 'contains';
            $norm = self::normalizeRef($ref);
            if ($norm !== '' && $this->hasNormColumns()) {
                $qb->where('items.code_norm', 'LIKE', ($starts ? '' : '%') . $this->likeEscape($norm) . '%');
            } else {
                $qb->where('items.code', 'LIKE', ($starts ? '' : '%') . $this->likeEscape($ref) . '%');
            }
        }
        $desc = trim((string) ($f['desc'] ?? ''));
        if ($desc !== '') {
            if (($f['descm'] ?? 'contains') === 'starts') {
                $qb->where('items.name', 'LIKE', $this->likeEscape($desc) . '%');
            } else {
                foreach (array_slice(self::tokens($desc), 0, 6) as $t) $qb->where('items.name', 'LIKE', '%' . $this->likeEscape($t) . '%');
            }
        }
        if ((int) ($f['top'] ?? 0) > 0) $qb->whereIn('items.id', $this->topItemIds($f) ?: [0]);
    }

    /** Articles actifs épinglés dans un raccourci (ERP > Marques vedettes > raccourci > Articles précis). Mémorisé pour la requête en cours. */
    private static $pinMemo = [];

    public function pinnedIds($shortcutId)
    {
        if (isset(self::$pinMemo[$shortcutId])) return self::$pinMemo[$shortcutId];
        $ids = [];
        try {
            if (PortalSchema::hasTable('portal_brand_shortcut_items')) {
                $ids = DB::table('portal_brand_shortcut_items as p')->join('items as i', 'i.id', '=', 'p.item_id')
                    ->where('p.shortcut_id', $shortcutId)->where('i.is_active', 1)->tap(function ($q) { PortalVisibility::apply($q, 'i'); })->pluck('p.item_id')->map(function ($i) { return (int) $i; })->all();
            }
        } catch (\Throwable $e) { $ids = []; }
        return self::$pinMemo[$shortcutId] = $ids;
    }

    /**
     * Articles les plus vendus (quantités livrées sur les 12 derniers mois, BL annulés exclus ; tout l'historique si rien sur 12 mois),
     * parmi ceux qui respectent les autres filtres (marque, famille, sous-famille, référence, désignation). Classés du plus vendu au moins vendu.
     * Ne renvoie que des identifiants d'articles : aucune donnée de vente d'un client. Cache 10 min.
     */
    public function topItemIds(array $f)
    {
        $n = max(0, min(200, (int) ($f['top'] ?? 0)));
        if ($n < 1) return [];
        $g = $f; $g['top'] = 0;
        $key = 'portal_top_' . md5(json_encode([$n, $g['brand'] ?? [], $g['category'] ?? [], $g['sub'] ?? [], $g['ref'] ?? '', $g['refm'] ?? '', $g['desc'] ?? '', $g['descm'] ?? '', $this->hasNormColumns(), PortalVisibility::sig()]));
        return Cache::remember($key, 600, function () use ($g, $n) {
            $run = function ($since) use ($g, $n) {
                $qb = DB::table('items')->where('items.is_active', 1);
                PortalVisibility::apply($qb);
                if (!empty($g['brand']))    $qb->whereIn('items.brand_id', $g['brand']);
                if (!empty($g['category'])) $qb->whereIn('items.category_id', $g['category']);
                if (!empty($g['sub']))      $qb->whereIn('items.subcategory_id', $g['sub']);
                $this->applyShortcut($qb, $g);
                $qb->join('delivery_note_lines as dnl', 'dnl.article_code', '=', 'items.code')
                    ->join('delivery_notes as dn', 'dn.id', '=', 'dnl.delivery_note_id')
                    ->where('dn.status', '!=', 'annulé');
                if ($since) $qb->where('dn.delivery_date', '>=', $since);
                return $qb->groupBy('items.id')->orderByRaw('SUM(dnl.delivered_quantity) DESC')->orderBy('items.id')->limit($n)->pluck('items.id')->map(function ($i) { return (int) $i; })->all();
            };
            try {
                $ids = $run(now()->subMonths(12)->toDateString());
                if (!$ids) $ids = $run(null);
                // Pas assez d'articles déjà vendus (ex. rayon neuf, jamais vendu) : on complète avec les autres articles de la
                // sélection, dans l'ordre alphabétique, pour que le raccourci n'affiche jamais une page vide. Dès qu'il y a des ventes, elles passent en premier.
                if (count($ids) < $n) {
                    $qb = DB::table('items')->where('items.is_active', 1);
                    PortalVisibility::apply($qb);
                    if (!empty($g['brand']))    $qb->whereIn('items.brand_id', $g['brand']);
                    if (!empty($g['category'])) $qb->whereIn('items.category_id', $g['category']);
                    if (!empty($g['sub']))      $qb->whereIn('items.subcategory_id', $g['sub']);
                    $this->applyShortcut($qb, $g);
                    if ($ids) $qb->whereNotIn('items.id', $ids);
                    $more = $qb->orderBy('items.name')->orderBy('items.id')->limit($n - count($ids))->pluck('items.id')->map(function ($i) { return (int) $i; })->all();
                    $ids = array_merge($ids, $more);
                }
                return $ids;
            } catch (\Throwable $e) { return []; }
        });
    }

    private function baseQuery()
    {
        return Item::query()
            ->select('items.*', DB::raw(self::stockSql() . ' AS stock_qty'))
            ->where('items.is_active', 1)
            ->where(function ($vis) { PortalVisibility::apply($vis); })   // hors stock masqué pour certaines marques (Paramètres portail > Stock)
            ->with(['brand', 'category', 'unit', 'discountGroup']);
    }

    private function relevanceOrder($qb, $q, $approx)
    {
        $norm = self::normalizeRef($q);
        if ($norm !== '' && $this->hasNormColumns()) {
            $qb->orderByRaw('CASE WHEN items.code_norm = ? THEN 0 WHEN items.code_norm LIKE ? THEN 1 WHEN items.search_refs LIKE ? THEN 2 ELSE 3 END',
                [$norm, $this->likeEscape($norm) . '%', '%' . $this->likeEscape($norm) . '%']);
        }
        if ($approx) {
            $ft = $this->approxFt(self::tokens($q));
            if ($ft !== '') { $qb->orderByRaw('MATCH(items.name) AGAINST (? IN BOOLEAN MODE) DESC', [$ft]); return; }
            $tokens = array_filter(self::tokens($q), function ($t) { return mb_strlen($t) >= 3; });
            if ($tokens) {
                $parts = []; $bind = [];
                foreach ($tokens as $t) { $parts[] = '(items.name LIKE ?)'; $bind[] = '%' . $this->likeEscape($t) . '%'; }
                $qb->orderByRaw('(' . implode(' + ', $parts) . ') DESC', $bind);
            }
        }
    }

    /** Requête de recherche complète (sans pagination). */
    private function searchQuery(array $f, $approx)
    {
        $qb = $this->baseQuery();
        $this->applyText($qb, $f['q'] ?? '', $approx);
        $this->applyFilters($qb, $f);
        if (!empty($f['stock'])) $qb->whereRaw(self::stockSql() . ' > 0');
        return $qb;
    }

    /** @return array ['pager', 'equiv', 'facets', 'approx'] */
    public function search(Customer $customer, CustomerB2bSetting $cs, array $f, $page = 1)
    {
        $q = trim((string) ($f['q'] ?? ''));
        $approx = false;

        // total plafonné (COUNT_CAP) et mis en cache 1 min : plus de COUNT complet ni de exists() séparé
        $m = $this->resolveMode($f);
        $approx = $m['approx']; $total = $m['total'];
        $capped = $total > self::COUNT_CAP;
        if ($capped) $total = self::COUNT_CAP;

        $qb = $this->searchQuery($f, $approx);
        switch ($f['sort'] ?? 'relevance') {
            case 'price_asc':  $qb->orderBy('items.sale_price'); break;
            case 'price_desc': $qb->orderByDesc('items.sale_price'); break;
            case 'stock':      $qb->orderByDesc('stock_qty'); break;
            case 'ref':        $qb->orderBy('items.code'); break;
            default:
                if ((int) ($f['top'] ?? 0) > 0) {
                    $top = $this->topItemIds($f);
                    if ($top) $qb->orderByRaw('FIELD(items.id, ' . implode(',', array_map('intval', $top)) . ')');
                }
                if ($q !== '') $this->relevanceOrder($qb, $q, $approx);
                // « en stock d'abord » : calculé seulement si la liste est raisonnable (sinon on trierait le stock de dizaines de milliers d'articles)
                if (!$capped) $qb->orderByRaw('(' . self::stockSql() . ' > 0) DESC');
        }
        $qb->orderBy('items.code');

        $page = max(1, (int) $page);
        $items = $total > 0 ? $qb->forPage($page, self::PER_PAGE)->get() : $qb->getModel()->newCollection();
        $pager = new \Illuminate\Pagination\LengthAwarePaginator($items, $total, self::PER_PAGE, $page, ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(), 'pageName' => 'page']);

        // équivalents des meilleurs résultats (page 1, recherche texte)
        $equivRows = [];
        if ($q !== '' && $page == 1 && $items->count()) {
            $ids = $this->equivalentIds($items->take(3)->pluck('id')->all(), $items->pluck('id')->all());
            if ($ids) {
                $eq = $this->baseQuery()->whereIn('items.id', $ids)
                    ->orderByRaw('(' . self::stockSql() . ' > 0) DESC')->orderBy('items.code')->limit(8)->get();
                $equivRows = $this->rows($eq, $customer, $cs);
            }
        }

        $pager->setCollection(collect($this->rows($items, $customer, $cs)));
        // les compteurs de filtres sont chargés À PART (facetsFor) : les résultats s'affichent sans les attendre
        return ['pager' => $pager, 'equiv' => $equivRows, 'facets' => ['brands' => [], 'categories' => [], 'subs' => []], 'approx' => $approx, 'capped' => $capped];
    }

    /** Nombre de résultats, plafonné à COUNT_CAP + 1 (donc jamais plus que ça à parcourir), en cache 60 s. */
    private function countCapped(array $f, $approx)
    {
        $key = 'portal_cnt_' . PortalVisibility::sig() . md5(json_encode([$f['q'] ?? '', $f['brand'] ?? [], $f['category'] ?? [], $f['sub'] ?? [], !empty($f['stock']), !empty($f['fav']) ? $this->customerId : 0, $f['ref'] ?? '', $f['refm'] ?? '', $f['desc'] ?? '', $f['descm'] ?? '', (int) ($f['top'] ?? 0), (bool) $approx, $this->legacy, $this->hasNameFt()]));
        return (int) Cache::remember($key, 60, function () use ($f, $approx) {
            $qb = DB::table('items')->where('items.is_active', 1);
            PortalVisibility::apply($qb);
            $this->applyText($qb, $f['q'] ?? '', $approx);
            $this->applyFilters($qb, $f);
            if (!empty($f['stock'])) $qb->whereRaw(self::stockSql() . ' > 0');
            $sub = $qb->select('items.id')->limit(self::COUNT_CAP + 1);
            return DB::table(DB::raw('(' . $sub->toSql() . ') as c'))->mergeBindings($sub)->count();
        });
    }

    /**
     * Choisit le mode de recherche : 1) normal (référence indexée / FULLTEXT) ; 2) si rien : recherche large LIKE (comme avant) ;
     * 3) si rien et 2 mots ou plus : résultats approchants. Règle l'état interne ($this->legacy) pour la suite de la requête.
     */
    private function resolveMode(array $f)
    {
        $q = trim((string) ($f['q'] ?? ''));
        $this->legacy = false;
        $total = $this->countCapped($f, false);
        $approx = false;
        // (l'ancien repli « LIKE '%mot%' » sur tout le catalogue est supprimé quand l'index FULLTEXT existe : il coûtait plusieurs secondes par recherche)
        if ($total === 0 && $q !== '' && count(self::tokens($q)) >= 2) {
            $this->legacy = false;
            $t2 = $this->countCapped($f, true);
            if ($t2 > 0) { $approx = true; $total = $t2; }
        }
        return ['approx' => $approx, 'total' => $total];
    }

    /** Compteurs de filtres pour la recherche en cours (appel séparé, après l'affichage des résultats). */
    public function facetsFor(array $f)
    {
        $m = $this->resolveMode($f);
        return $this->facets($f, $m['approx']);
    }

    /** Compteurs des filtres (marques, catégories) pour la recherche en cours, chaque filtre ignorant sa propre sélection. */
    public function facets(array $f, $approx = false)
    {
        $opts = $this->filterOptions();

        // UN SEUL balayage des articles qui correspondent au texte (au lieu d'un par filtre), puis comptage en mémoire.
        $key = 'portal_facets_' . PortalVisibility::sig() . md5(json_encode([$f['q'] ?? '', !empty($f['stock']), $f['ref'] ?? '', $f['refm'] ?? '', $f['desc'] ?? '', $f['descm'] ?? '', (int) ($f['top'] ?? 0), $f['brand'] ?? [], $approx, $this->legacy, $this->hasNameFt()]));
        $rows = Cache::remember($key, 120, function () use ($f, $approx) {
            $qb = DB::table('items')->where('items.is_active', 1);
            PortalVisibility::apply($qb);
            if (!empty($f['stock'])) $qb->whereRaw(self::stockSql() . ' > 0');
            $this->applyText($qb, $f['q'] ?? '', $approx);
            if (self::hasShortcut($f)) {   // raccourci : les compteurs tiennent compte de la marque et des filtres du raccourci
                if (!empty($f['brand'])) $qb->whereIn('items.brand_id', $f['brand']);
                $this->applyShortcut($qb, $f);
            }
            return $qb->limit(20000)->get(['items.id', 'items.brand_id', 'items.category_id', 'items.subcategory_id'])
                ->map(function ($r) { return [(int) $r->id, $r->brand_id, $r->category_id, $r->subcategory_id]; })->all();
        });
        $favSet = !empty($f['fav']) ? array_flip(DB::table('portal_favorites')->where('customer_id', $this->customerId)->pluck('item_id')->all()) : null;
        $sel = ['brand' => array_map('strval', $f['brand'] ?? []), 'category' => array_map('strval', $f['category'] ?? []), 'sub' => array_map('strval', $f['sub'] ?? [])];
        $count = function ($skip, $col) use ($rows, $favSet, $sel) {
            $out = [];
            foreach ($rows as $r) {
                if ($favSet !== null && !isset($favSet[$r[0]])) continue;
                if ($skip !== 'brand' && $sel['brand'] && !in_array((string) $r[1], $sel['brand'], true)) continue;
                if ($skip !== 'category' && $sel['category'] && !in_array((string) $r[2], $sel['category'], true)) continue;
                if ($skip !== 'sub' && $sel['sub'] && !in_array((string) $r[3], $sel['sub'], true)) continue;
                $k = $r[$col]; if ($k === null) continue;
                $out[$k] = ($out[$k] ?? 0) + 1;
            }
            return $out;
        };

        $bn = $count('brand', 1);
        $cn = $count('category', 2);

        $subs = [];
        if (!empty($f['category'])) {
            $sn = $count('sub', 3);
            $selSub = array_map('strval', $f['sub'] ?? []);
            $selCat = array_map('strval', $f['category']);
            foreach ($opts['subMap'] as $sid => $m) {
                if (!in_array((string) $m['parent'], $selCat, true)) continue;
                $n = (int) ($sn[$sid] ?? 0); $on = in_array((string) $sid, $selSub, true);
                if ($n > 0 || $on) $subs[] = ['id' => (string) $sid, 'name' => $m['name'], 'n' => $n, 'on' => $on];
            }
            usort($subs, function ($a, $b) { return ($b['on'] <=> $a['on']) ?: ($b['n'] <=> $a['n']) ?: strcasecmp($a['name'], $b['name']); });
        }

        $build = function ($list, $counts, $selected) {
            $out = [];
            foreach ($list as $x) {
                $n = (int) ($counts[$x['id']] ?? 0);
                $on = in_array((string) $x['id'], $selected, true);
                if ($n > 0 || $on) $out[] = ['id' => (string) $x['id'], 'name' => $x['name'], 'n' => $n, 'on' => $on];
            }
            usort($out, function ($a, $b) { return ($b['on'] <=> $a['on']) ?: ($b['n'] <=> $a['n']) ?: strcasecmp($a['name'], $b['name']); });
            return array_slice($out, 0, 80);
        };

        return [
            'brands'     => $build($opts['brands'], $bn, array_map('strval', $f['brand'] ?? [])),
            'categories' => $build($opts['categories'], $cn, array_map('strval', $f['category'] ?? [])),
            'subs'       => array_slice($subs, 0, 80),
        ];
    }

    /** Suggestions instantanées de la barre de recherche. */
    public function suggest($q, Customer $customer, CustomerB2bSetting $cs)
    {
        $q = trim((string) $q);
        $out = ['kind' => self::kindOf($q), 'total' => 0, 'articles' => [], 'brands' => [], 'categories' => []];
        if (mb_strlen($q) < 3) return $out;
        $ck = 'portal_sug_' . $this->customerId . '_' . $this->userId . '_' . md5(mb_strtolower($q));
        $hit = Cache::get($ck);
        if (is_array($hit)) return $hit;

        $f = ['q' => $q];
        $run = function ($approx) use ($f, $q) {
            $qb = $this->searchQuery($f, $approx);
            $this->relevanceOrder($qb, $q, $approx);
            return $qb->orderByRaw('(' . self::stockSql() . ' > 0) DESC')->orderBy('items.code')->limit(7)->get();
        };
        // saisie encore très courte et ressemblant à une référence (« ba7 », « 1234 ») sans correspondance indexée : pas de balayage du catalogue à chaque touche ;
        // la recherche complète (touche Entrée) reste disponible
        $nq = self::normalizeRef($q);
        $this->noWide = $this->hasNameFt();      // suggestions : uniquement les recherches indexées (référence, FULLTEXT) ; le balayage large n'a lieu que pour la recherche complète
        try {
        if (self::kindOf($q) !== 'text' && count(self::tokens($q)) < 2 && strlen($nq) < 5 && !$this->useRefStage($q)) {
            $items = new \Illuminate\Database\Eloquent\Collection();
        } else {
            $items = $run(false);
        }
        if ($items->isEmpty() && count(self::tokens($q)) >= 2) { $items = $run(true); $out['approx'] = true; }
        } finally { $this->noWide = false; }
        $out['more'] = $items->count() > 6;                 // « 6+ résultats » : inutile de tout compter pour une suggestion
        $items = $items->take(6);
        $out['total'] = $items->count();
        $out['articles'] = $this->rows($items, $customer, $cs);

        $needle = mb_strtolower($q);
        $opts = $this->filterOptions();
        foreach ($opts['brands'] as $b) {
            if (mb_stripos($b['name'], $needle) !== false) $out['brands'][] = $b;
            if (count($out['brands']) >= 4) break;
        }
        foreach ($opts['categories'] as $c) {
            if (mb_stripos($c['name'], $needle) !== false) $out['categories'][] = $c;
            if (count($out['categories']) >= 4) break;
        }
        Cache::put($ck, $out, 60);
        return $out;
    }

    // ───────────────────────── équivalences / détail ─────────────────────────

    /** Équivalents (dans les deux sens) d'une liste d'articles, hors ceux déjà affichés. */
    public function equivalentIds(array $ofIds, array $exclude = [])
    {
        if (!$ofIds) return [];
        $a = DB::table('item_equivalents')->whereIn('item_id', $ofIds)->pluck('equivalent_item_id')->all();
        $b = DB::table('item_equivalents')->whereIn('equivalent_item_id', $ofIds)->pluck('item_id')->all();
        return array_values(array_diff(array_unique(array_merge($a, $b)), $exclude, $ofIds));
    }

    public function equivalentsOf($itemId, Customer $customer, CustomerB2bSetting $cs, $limit = 30)
    {
        $ids = $this->equivalentIds([(int) $itemId]);
        if (!$ids) return [];
        $eq = $this->baseQuery()->whereIn('items.id', $ids)
            ->orderByRaw('(' . self::stockSql() . ' > 0) DESC')->orderBy('items.code')->limit($limit)->get();
        return $this->rows($eq, $customer, $cs);
    }

    /** Fiche détaillée (tiroir). Champs publics uniquement. */
    public function detail($itemId, Customer $customer, CustomerB2bSetting $cs)
    {
        $it = $this->baseQuery()->where('items.id', $itemId)->first();
        if (!$it) return null;
        $row = $this->rows([$it], $customer, $cs)[0];
        $row['description'] = trim((string) $it->description);
        $row['barcode']     = $it->barcode;
        $row['tecdoc']      = $it->Ref_TecDoc;
        $dims = array_filter([$it->Longueur ? (float) $it->Longueur : null, $it->Largeur ? (float) $it->Largeur : null, $it->Hauteur ? (float) $it->Hauteur : null]);
        $row['dimensions']  = count($dims) === 3 ? implode(' × ', $dims) . ' cm' : null;
        $row['weight']      = $it->Poids ? (float) $it->Poids : null;
        $row['origin']      = $it->Code_pays ?: null;
        $row['equivalents_rows'] = $this->equivalentsOf($itemId, $customer, $cs, 12);
        return $row;
    }

    // ───────────────────────── lignes d'affichage ─────────────────────────

    public function rows($items, Customer $customer, CustomerB2bSetting $cs)
    {
        $items = collect($items);
        if ($items->isEmpty()) return [];
        $ids = $items->pluck('id')->all();

        $a = DB::table('item_equivalents')->whereIn('item_id', $ids)->select('item_id as id', 'equivalent_item_id as other')->get();
        $b = DB::table('item_equivalents')->whereIn('equivalent_item_id', $ids)->select('equivalent_item_id as id', 'item_id as other')->get();
        $eqCount = [];
        foreach ($a->concat($b) as $r) { $eqCount[$r->id][$r->other] = true; }

        $favs = $this->customerId
            ? array_flip(DB::table('portal_favorites')->where('customer_id', $this->customerId)->whereIn('item_id', $ids)->pluck('item_id')->all())
            : [];
        $cart = $this->userId
            ? DB::table('portal_cart_items')->where('b2b_user_id', $this->userId)->whereIn('item_id', $ids)->pluck('quantity', 'item_id')->all()
            : [];

        $showPrices = $this->s->show_prices && $cs->show_prices;
        $oosHide = !$this->s->showsOosPrices();
        $zm = $this->s->zero_price_mode ?: 'both';
        $zHide = in_array($zm, ['hide', 'both'], true); $zBlock = in_array($zm, ['block', 'both'], true);
        $out = [];
        foreach ($items as $it) {
            $price = $showPrices ? $this->pricing->price($it, $customer) : null;
            $zero = $price && $price['net_ht'] !== null && (float) $price['net_ht'] <= 0;   // article à prix 0 : « sur demande »
            if ($zero && $zHide) $price = null;
            $oos = $oosHide && (float) $it->stock_qty <= 0;     // réglage « prix des articles en rupture » désactivé -> prix masqué, achat impossible
            if ($oos) $price = null;
            $out[] = [
                'id'       => $it->id,
                'can_buy'  => !($zero && $zBlock) && !$oos,
                'oos_hidden' => $oos,
                'code'     => $it->code,
                'name'     => $it->name,
                'brand'    => optional($it->brand)->name,
                'brand_logo' => $this->brandLogos()[(string) $it->brand_id] ?? null,
                'ref_appel' => \App\Services\RefNormalizer::hasAppelCol() && trim((string) $it->ref_appel) !== '' ? trim((string) $it->ref_appel) : null,
                'category' => optional($it->category)->name,
                'unit'     => optional($it->unit)->name,
                // jamais le code fournisseur (identifie vos sources d'achat) : uniquement la référence TecDoc
                'alt_refs' => array_values(array_filter([$it->Ref_TecDoc])),
                'stock'    => $this->stockInfo((float) $it->stock_qty),
                'price'    => $price ? [
                    'net_ht'   => $price['net_ht'],
                    'net_ttc'  => $price['net_ttc'],
                    'list_ht'  => $price['list_ht'],
                    'discount' => $price['effective_rate'],
                    'prix_net' => $price['prix_net'],
                    'rule'     => !empty($price['rule']) ? $price['rule']['name'] : null,
                    'promo'    => !empty($price['promo']) ? [
                        'promo_id' => $price['promo']['promo_id'], 'name' => $price['promo']['name'], 'ends_at' => $price['promo']['ends_at'],
                        'ends' => date('d/m', strtotime($price['promo']['ends_at'])), 'remaining' => $price['promo']['remaining'],
                        'regular_net' => $price['promo']['regular_net'],
                    ] : null,
                ] : null,
                'equivalents' => isset($eqCount[$it->id]) ? count($eqCount[$it->id]) : 0,
                'fav'      => isset($favs[$it->id]),
                'in_cart'  => isset($cart[$it->id]) ? (int) $cart[$it->id] : 0,
            ];
        }
        return $out;
    }

    /** Stock tel que le client doit le voir (jamais plus que ce que les réglages autorisent). */
    public function stockInfo($qty)
    {
        if (!$this->s->show_stock || $this->s->stock_display === 'hidden') {
            return ['state' => $qty > 0 ? 'in' : 'out', 'label' => null, 'qty' => null, 'hidden' => true];
        }
        if ($qty <= 0) return ['state' => 'out', 'label' => 'Rupture', 'qty' => null, 'hidden' => false];
        $low = $qty <= (int) $this->s->stock_low_threshold;
        if ($this->s->stock_display === 'exact') {
            return ['state' => $low ? 'low' : 'in', 'label' => (floor($qty) == $qty ? (int) $qty : $qty) . ' en stock', 'qty' => $qty, 'hidden' => false];
        }
        return ['state' => $low ? 'low' : 'in', 'label' => $low ? 'Stock limité' : 'En stock', 'qty' => null, 'hidden' => false];
    }

    // ───────────────────────── listes de filtres / accueil ─────────────────────────

    /**
     * Marques, familles et sous-familles ayant des articles actifs, avec leur effectif.
     * UNE seule requête groupée, mise en cache 1 h (l'accueil ne refait aucun comptage à chaque visite).
     */
    /**
     * Marques vedettes (ERP « Marques vedettes ») : actives, dans l'ordre choisi, uniquement celles qui ont des articles actifs.
     * Chemin du logo RELATIF (le sous-domaine du portail peut différer de l'ERP : l'URL est construite à l'affichage).
     */
    public function featuredBrands()
    {
        return Cache::remember('portal_featured_brands_v4', 600, function () {
            try {
                if (!PortalSchema::hasTable('portal_featured_brands')) return [];
                $n = [];
                foreach ($this->filterOptions()['brands'] as $b) { $n[(string) $b['id']] = (int) $b['n']; }
                $bname = DB::table('brands')->pluck('name', 'id')->all();

                // raccourcis créés dans l'ERP (Marques vedettes) : filtres préréglés, le client n'a qu'à cliquer
                $sc = [];
                if (PortalSchema::hasTable('portal_brand_shortcuts')) {
                    $hasX = PortalSchema::hasColumn('portal_brand_shortcuts', 'extra_brand_ids');
                    $cat = DB::table('item_categories')->pluck('name', 'id')->all();
                    $sub = []; try { $sub = DB::table('item_subcategories')->pluck('name', 'id')->all(); } catch (\Throwable $e) { }
                    // articles précis par raccourci : [id raccourci => [nombre d'articles actifs, somme des identifiants]] (une seule requête)
                    $pins = [];
                    if (PortalSchema::hasTable('portal_brand_shortcut_items')) {
                        foreach (DB::table('portal_brand_shortcut_items as p')->join('items as i', 'i.id', '=', 'p.item_id')->where('i.is_active', 1)->tap(function ($q) { PortalVisibility::apply($q, 'i'); })
                            ->groupBy('p.shortcut_id')->selectRaw('p.shortcut_id as sid, COUNT(*) as n, SUM(p.item_id) as s')->get() as $x) { $pins[(int) $x->sid] = [(int) $x->n, (int) $x->s]; }
                    }
                    foreach (DB::table('portal_brand_shortcuts')->where('active', 1)->orderBy('position')->orderBy('id')->get() as $r) {
                        if (isset($pins[(int) $r->id])) {
                            $pn = $pins[(int) $r->id];
                            $mode = ($hasX && in_array($r->image_mode ?? 'logo', ['image', 'none'], true)) ? $r->image_mode : 'logo';
                            $img = ($mode === 'image' && !empty($r->image_path) && @is_file(public_path($r->image_path))) ? $r->image_path : null;
                            if ($mode === 'image' && !$img) $mode = 'logo';
                            $sc[(string) $r->brand_id][] = [
                                'id' => (string) $r->id, 'title' => trim((string) $r->title), 'label' => $pn[0] . ' article' . ($pn[0] > 1 ? 's' : '') . ' sélectionné' . ($pn[0] > 1 ? 's' : ''),
                                'brands' => '', 'multi' => false, 'img' => $img, 'imode' => $mode, 'cat' => '', 'sub' => '',
                                'ref' => '#' . (int) $r->id . '-' . dechex(crc32($pn[0] . '-' . $pn[1])), 'refm' => 'starts', 'desc' => '', 'descm' => 'contains', 'top' => 0,
                            ];
                            continue;
                        }
                        $lab = [];
                        if ($r->subcategory_id !== null && isset($sub[$r->subcategory_id])) $lab[] = $sub[$r->subcategory_id];
                        elseif ($r->category_id !== null && isset($cat[$r->category_id])) $lab[] = $cat[$r->category_id];
                        if (trim((string) $r->ref_q) !== '') $lab[] = 'réf. ' . ($r->ref_mode === 'contains' ? '…' . $r->ref_q . '…' : $r->ref_q . '…');
                        if (trim((string) $r->desc_q) !== '') $lab[] = '« ' . $r->desc_q . ' »';
                        if ((int) $r->top_n > 0) $lab[] = 'Top ' . (int) $r->top_n;
                        // marques du raccourci : la marque d'ancrage + les marques ajoutées
                        $ids = [(string) $r->brand_id];
                        if ($hasX && trim((string) ($r->extra_brand_ids ?? '')) !== '') {
                            foreach (explode(',', (string) $r->extra_brand_ids) as $x) { $x = trim($x); if ($x !== '' && ctype_digit($x) && !in_array($x, $ids, true)) $ids[] = $x; }
                        }
                        $has = 0; foreach ($ids as $i) $has += (int) ($n[$i] ?? 0);
                        if ($has <= 0) continue;                                          // aucune marque du raccourci n'a d'article actif
                        $mode = ($hasX && in_array($r->image_mode ?? 'logo', ['image', 'none'], true)) ? $r->image_mode : 'logo';
                        $img = ($mode === 'image' && !empty($r->image_path) && @is_file(public_path($r->image_path))) ? $r->image_path : null;
                        if ($mode === 'image' && !$img) $mode = 'logo';                   // image absente : on retombe sur le logo
                        $sc[(string) $r->brand_id][] = [
                            'id' => (string) $r->id, 'title' => trim((string) $r->title), 'label' => implode(' · ', $lab),
                            'brands' => implode(',', $ids), 'multi' => count($ids) > 1, 'img' => $img, 'imode' => $mode,
                            'cat' => $r->category_id !== null ? (string) $r->category_id : '', 'sub' => $r->subcategory_id !== null ? (string) $r->subcategory_id : '',
                            'ref' => (string) $r->ref_q, 'refm' => $r->ref_mode === 'contains' ? 'contains' : 'starts',
                            'desc' => (string) $r->desc_q, 'descm' => $r->desc_mode === 'starts' ? 'starts' : 'contains', 'top' => (int) $r->top_n,
                        ];
                    }
                }

                $out = [];
                $rows = DB::table('portal_featured_brands as f')->join('brands as b', 'b.id', '=', 'f.brand_id')->where('f.active', 1)
                    ->orderBy('f.position')->orderBy('b.name')->get(['b.id', 'b.name', 'f.logo_path']);
                foreach ($rows as $r) {
                    $list = [];
                    foreach (($sc[(string) $r->id] ?? []) as $x) { if ($x['title'] === '') $x['title'] = $r->name; $list[] = $x; }
                    if (empty($n[(string) $r->id]) && !$list) continue;                  // marque sans article et sans raccourci utile
                    $out[] = ['id' => (string) $r->id, 'name' => $r->name, 'logo' => $r->logo_path, 'n' => (int) ($n[(string) $r->id] ?? 0), 'shortcuts' => $list];
                }
                return $out;
            } catch (\Throwable $e) { return []; }
        });
    }

    /** Familles / sous-familles de PLUSIEURS marques réunies (réglage d'un raccourci multi-marques) : mêmes compteurs additionnés. */
    public function brandFamiliesMulti(array $brandIds)
    {
        $brandIds = array_values(array_unique(array_filter(array_map('intval', $brandIds))));
        if (count($brandIds) <= 1) return $this->brandFamilies($brandIds ? $brandIds[0] : 0);
        $merged = [];
        foreach ($brandIds as $bid) {
            foreach ($this->brandFamilies($bid) as $c) {
                if (!isset($merged[$c['id']])) $merged[$c['id']] = ['id' => $c['id'], 'name' => $c['name'], 'n' => 0, 'subs' => []];
                $merged[$c['id']]['n'] += $c['n'];
                foreach ($c['subs'] as $sb) {
                    if (!isset($merged[$c['id']]['subs'][$sb['id']])) $merged[$c['id']]['subs'][$sb['id']] = ['id' => $sb['id'], 'name' => $sb['name'], 'n' => 0];
                    $merged[$c['id']]['subs'][$sb['id']]['n'] += $sb['n'];
                }
            }
        }
        foreach ($merged as &$m) { $m['subs'] = array_values($m['subs']); usort($m['subs'], function ($a, $b) { return strcasecmp($a['name'], $b['name']); }); }
        unset($m);
        $out = array_values($merged);
        usort($out, function ($a, $b) { return strcasecmp($a['name'], $b['name']); });
        return $out;
    }

    /** Familles / sous-familles des articles actifs d'une marque, avec compteurs : [['id','name','n','subs'=>[['id','name','n']]]]. Cache 10 min. */
    public function brandFamilies($brandId)
    {
        $brandId = (int) $brandId;
        return Cache::remember('portal_brand_fam_' . PortalVisibility::sig() . '_' . $brandId, 600, function () use ($brandId) {
            $rows = DB::table('items')->where('items.is_active', 1)->where('items.brand_id', $brandId)->whereNotNull('items.category_id')->tap(function ($q) { PortalVisibility::apply($q); })
                ->select('category_id', 'subcategory_id', DB::raw('COUNT(*) as n'))->groupBy('category_id', 'subcategory_id')->get();
            if ($rows->isEmpty()) return [];
            $cat = DB::table('item_categories')->pluck('name', 'id')->all();
            $sub = [];
            try { $sub = DB::table('item_subcategories')->pluck('name', 'id')->all(); } catch (\Throwable $e) { }
            $out = [];
            foreach ($rows as $r) {
                $c = (string) $r->category_id;
                if (!isset($out[$c])) $out[$c] = ['id' => $c, 'name' => $cat[$r->category_id] ?? $c, 'n' => 0, 'subs' => []];
                $out[$c]['n'] += (int) $r->n;
                if ($r->subcategory_id !== null && isset($sub[$r->subcategory_id])) $out[$c]['subs'][] = ['id' => (string) $r->subcategory_id, 'name' => $sub[$r->subcategory_id], 'n' => (int) $r->n];
            }
            foreach ($out as &$o) { usort($o['subs'], function ($a, $b) { return strcasecmp($a['name'], $b['name']); }); }
            unset($o);
            $out = array_values($out);
            usort($out, function ($a, $b) { return strcasecmp($a['name'], $b['name']); });
            return $out;
        });
    }

    /**
     * Copie du logo SANS marges transparentes / blanches (le logo remplit alors son cadre et reste lisible, quelle que soit
     * l'image d'origine). Créée une seule fois dans public/uploads/b2b/brands/trim/ ; si GD manque ou en cas d'erreur : logo d'origine.
     */
    private function trimmedLogo($rel, $brandId)
    {
        try {
            $src = public_path($rel);
            $ext = strtolower(pathinfo($src, PATHINFO_EXTENSION));
            if (!function_exists('imagecreatetruecolor') || !in_array($ext, ['png', 'jpg', 'jpeg', 'gif', 'webp'], true)) return $rel;
            $dirRel = 'uploads/b2b/brands/trim';
            $outRel = $dirRel . '/' . (int) $brandId . '_' . substr(md5($rel . '|' . @filemtime($src)), 0, 10) . '.png';
            if (@is_file(public_path($outRel))) return $outRel;
            $loaders = ['png' => 'imagecreatefrompng', 'jpg' => 'imagecreatefromjpeg', 'jpeg' => 'imagecreatefromjpeg', 'gif' => 'imagecreatefromgif', 'webp' => 'imagecreatefromwebp'];
            $fn = $loaders[$ext];
            if (!function_exists($fn)) return $rel;
            $im = @$fn($src);
            if (!$im) return $rel;
            $w = imagesx($im); $h = imagesy($im);
            if ($w * $h > 6000000) { imagedestroy($im); return $rel; }
            $x0 = $w; $y0 = $h; $x1 = -1; $y1 = -1;
            for ($y = 0; $y < $h; $y++) {
                for ($x = 0; $x < $w; $x++) {
                    $c = imagecolorat($im, $x, $y);
                    $a = ($c >> 24) & 0x7F;                                  // 127 = transparent
                    if ($a > 100) continue;
                    if ((($c >> 16) & 0xFF) > 244 && (($c >> 8) & 0xFF) > 244 && ($c & 0xFF) > 244) continue;   // blanc
                    if ($x < $x0) $x0 = $x; if ($x > $x1) $x1 = $x;
                    if ($y < $y0) $y0 = $y; if ($y > $y1) $y1 = $y;
                }
            }
            if ($x1 < 0) { imagedestroy($im); return $rel; }
            $pad = 2;
            $x0 = max(0, $x0 - $pad); $y0 = max(0, $y0 - $pad); $x1 = min($w - 1, $x1 + $pad); $y1 = min($h - 1, $y1 + $pad);
            $cw = $x1 - $x0 + 1; $ch = $y1 - $y0 + 1;
            if ($cw >= $w - 4 && $ch >= $h - 4) { imagedestroy($im); return $rel; }   // rien à rogner
            $dst = imagecreatetruecolor($cw, $ch);
            imagealphablending($dst, false); imagesavealpha($dst, true);
            imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 255, 255, 255, 127));
            imagecopy($dst, $im, 0, 0, $x0, $y0, $cw, $ch);
            if (!is_dir(public_path($dirRel))) @mkdir(public_path($dirRel), 0775, true);
            $ok = @imagepng($dst, public_path($outRel), 6);
            imagedestroy($im); imagedestroy($dst);
            return $ok ? $outRel : $rel;
        } catch (\Throwable $e) { return $rel; }
    }

    /** Logos des marques vedettes (actives ou non, dès qu'un logo est téléversé) : [brand_id => chemin relatif]. Une seule requête, en cache (aucun coût par article). */
    public function brandLogos()
    {
        return Cache::remember('portal_brand_logos_v2', 600, function () {
            try {
                if (!Schema::hasTable('portal_featured_brands')) return [];
                $o = [];
                foreach (DB::table('portal_featured_brands')->whereNotNull('logo_path')->where('logo_path', '!=', '')->get(['brand_id', 'logo_path']) as $r) if (@is_file(public_path($r->logo_path))) $o[(string) $r->brand_id] = $this->trimmedLogo($r->logo_path, $r->brand_id);   // fichier absent -> on garde le nom en texte
                return $o;
            } catch (\Throwable $e) { return []; }
        });
    }

    /** Clé de cache des compteurs marques/familles : change avec le réglage « hors stock » (aucun compteur périmé après un changement). */
    public static function filterKey()
    {
        $sig = PortalVisibility::sig();
        return 'portal_filter_options_v3' . ($sig !== '' ? '_' . $sig : '');
    }

    public function filterOptions()
    {
        // Compteurs marques/familles : calcul lourd (GROUP BY sur tout le catalogue). On garde TOUJOURS une copie « périmée » :
        // quand le cache de 1 h expire, UN seul visiteur recalcule (verrou) et les autres reçoivent l'ancienne copie sans attendre.
        $key = self::filterKey();
        $hit = Cache::get($key);
        if ($hit !== null) return $hit;
        $stale = Cache::get($key . '_stale');
        $lock = null;
        try { $lock = Cache::lock($key . '_lock', 120); } catch (\Throwable $e) { $lock = null; }
        $got = true;
        if ($lock) { try { $got = $lock->get(); } catch (\Throwable $e) { $lock = null; $got = true; } }
        if (!$got) {
            if ($stale !== null) return $stale;                       // un autre visiteur recalcule : on ne l'attend pas
            for ($i = 0; $i < 40 && ($hit = Cache::get($key)) === null; $i++) usleep(250000);   // tout premier calcul : on patiente (10 s max)
            if ($hit !== null) return $hit;
        }
        try {
            $val = $this->computeFilterOptions();
            Cache::put($key, $val, 3600);
            Cache::forever($key . '_stale', $val);
            return $val;
        } finally {
            if ($lock && $got) { try { $lock->release(); } catch (\Throwable $e) { } }
        }
    }

    /** Calcul réel des compteurs (voir filterOptions). */
    public function computeFilterOptions()
    {
        return call_user_func(function () {
            $rows = DB::table('items')->where('items.is_active', 1)->tap(function ($q) { PortalVisibility::apply($q); })
                ->select('brand_id', 'category_id', 'subcategory_id', DB::raw('COUNT(*) as n'))
                ->groupBy('brand_id', 'category_id', 'subcategory_id')->get();
            $bc = []; $cc = []; $sc = [];
            foreach ($rows as $r) {
                if ($r->brand_id !== null)    $bc[$r->brand_id] = ($bc[$r->brand_id] ?? 0) + $r->n;
                if ($r->category_id !== null) {
                    $cc[$r->category_id] = ($cc[$r->category_id] ?? 0) + $r->n;
                    if ($r->subcategory_id !== null) $sc[$r->category_id][$r->subcategory_id] = ($sc[$r->category_id][$r->subcategory_id] ?? 0) + $r->n;
                }
            }
            $subNames = [];
            try {
                $tbl = class_exists('\\App\\Models\\ItemSubcategory') ? (new \App\Models\ItemSubcategory)->getTable() : 'item_subcategories';
                $subNames = DB::table($tbl)->pluck('name', 'id')->all();
            } catch (\Throwable $e) { $subNames = []; }

            $brands = DB::table('brands')->orderBy('name')->get(['id', 'name'])->filter(function ($b) use ($bc) { return isset($bc[$b->id]); })
                ->map(function ($b) use ($bc) { return ['id' => (string) $b->id, 'name' => $b->name, 'n' => (int) $bc[$b->id]]; })->values()->all();

            $subMap = [];
            $cats = DB::table('item_categories')->orderBy('name')->get(['id', 'name'])->filter(function ($c) use ($cc) { return isset($cc[$c->id]); })
                ->map(function ($c) use ($cc, $sc, $subNames, &$subMap) {
                    $subs = [];
                    foreach (($sc[$c->id] ?? []) as $sid => $n) {
                        $name = $subNames[$sid] ?? null; if ($name === null) continue;
                        $subs[] = ['id' => (string) $sid, 'name' => $name, 'n' => (int) $n];
                        $subMap[$sid] = ['name' => $name, 'parent' => (string) $c->id];
                    }
                    usort($subs, function ($a, $b) { return strcasecmp($a['name'], $b['name']); });
                    return ['id' => (string) $c->id, 'name' => $c->name, 'n' => (int) $cc[$c->id], 'subs' => $subs];
                })->values()->all();

            return ['brands' => $brands, 'categories' => $cats, 'subMap' => $subMap, 'total' => (int) array_sum($cc)];
        });
    }

    /** Lignes de la liste de références collée par le client : « référence [quantité] » par ligne. */
    public function bulk(array $lines, Customer $customer, CustomerB2bSetting $cs)
    {
        $out = [];
        $norms = [];
        foreach (array_slice($lines, 0, 100) as $ln) {
            $norms[] = self::normalizeRef($ln['ref']);
        }
        foreach (array_slice($lines, 0, 100) as $i => $ln) {
            $n = $norms[$i];
            $found = null; $multi = false;
            if (strlen($n) >= 3) {
                $qb = $this->baseQuery();
                if ($this->hasNormColumns()) {
                    $exact = (clone $qb)->where('items.code_norm', $n)->orderByRaw('(' . self::stockSql() . ' > 0) DESC')->limit(2)->get();
                    if ($exact->count()) { $found = $exact->first(); $multi = $exact->count() > 1; }
                    else {
                        $like = (clone $qb)->where('items.search_refs', 'LIKE', '%' . $this->likeEscape($n) . '%')->orderByRaw('(' . self::stockSql() . ' > 0) DESC')->limit(2)->get();
                        if ($like->count()) { $found = $like->first(); $multi = $like->count() > 1; }
                    }
                } else {
                    $like = $qb->where('items.code', 'LIKE', '%' . $this->likeEscape($ln['ref']) . '%')->limit(2)->get();
                    if ($like->count()) { $found = $like->first(); $multi = $like->count() > 1; }
                }
            }
            $row = $found ? $this->rows([$found], $customer, $cs)[0] : null;
            $out[] = ['input' => $ln['ref'], 'qty' => $ln['qty'], 'row' => $row, 'multi' => $multi];
        }
        return $out;
    }
}
