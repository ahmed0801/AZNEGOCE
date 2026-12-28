<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Services\RefNormalizer;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Création rapide d'un article et correction de désignation depuis les pages de documents de vente (devis, commande, BL, facture).
 *  GET  /sales/items/quick-check   -> l'article existe-t-il déjà ? (code, code normalisé, référence d'appel)
 *  POST /sales/items/quick-store   -> crée l'article dans le catalogue (jamais d'écrasement d'un article existant)
 *  POST /sales/items/quick-rename  -> corrige la désignation d'un article existant
 */
class SalesQuickItemController extends Controller
{
    /** Articles qui ressemblent aux références données : même code, même code sans espaces/tirets/points, ou même référence d'appel. */
    private function matches(array $refs, $limit = 6)
    {
        $refs = array_values(array_unique(array_filter(array_map('trim', $refs), function ($r) { return $r !== ''; })));
        if (!$refs) return [];
        $norms = [];
        foreach ($refs as $r) { $n = RefNormalizer::norm($r); if ($n !== '') $norms[$n] = true; }
        $norms = array_keys($norms);

        $q = Item::with('stocks')->where(function ($w) use ($refs, $norms) {
            $w->whereIn('code', $refs);
            foreach ($norms as $n) {
                if (RefNormalizer::ready()) $w->orWhere('code_norm', $n);
                RefNormalizer::appel($w, 'ref_appel_norm', $n, false);
            }
        });
        $out = [];
        foreach ($q->limit($limit)->get() as $it) {
            $exact = false;
            foreach ($refs as $r) { if (strcasecmp(trim((string) $it->code), $r) === 0) { $exact = true; break; } }
            $out[] = [
                'code'       => $it->code,
                'name'       => $it->name,
                'ref_appel'  => RefNormalizer::hasAppelCol() ? $it->ref_appel : null,
                'sale_price' => $it->sale_price,
                'stock'      => (float) $it->getStockQuantityAttribute(),
                'exact'      => $exact,
            ];
        }
        return $out;
    }

    public function check(Request $request)
    {
        return response()->json(['matches' => $this->matches([(string) $request->query('code', ''), (string) $request->query('ref_appel', '')])]);
    }

    public function store(Request $request)
    {
        $d = $request->validate([
            'code'        => 'required|string|max:255',
            'name'        => 'required|string|max:255',
            'ref_appel'   => 'nullable|string|max:100',
            'cost_price'  => 'nullable|numeric|min:0',
            'sale_price'  => 'nullable|numeric|min:0',
            'category_id' => 'nullable|exists:item_categories,id',
            'subcategory_id' => 'nullable|exists:item_subcategories,id',
            'store_id'    => 'nullable|exists:stores,id',
        ]);

        $code = trim(preg_replace('/\s+/u', ' ', $d['code']));
        $name = trim(preg_replace('/\s+/u', ' ', $d['name']));
        $appel = isset($d['ref_appel']) ? trim($d['ref_appel']) : '';
        if ($code === '' || $name === '') {
            return response()->json(['message' => 'La référence et la désignation sont obligatoires.'], 422);
        }

        // 1) Même code exact : on n'écrase jamais, on renvoie l'article existant
        // 2) Code « presque identique » ou référence d'appel déjà utilisée : on prévient, sauf si l'utilisateur confirme (force)
        $found = $this->matches([$code, $appel]);
        $exact = array_values(array_filter($found, function ($m) { return $m['exact']; }));
        if ($exact) {
            return response()->json(['message' => 'Cette référence existe déjà dans le catalogue.', 'matches' => $found], 409);
        }
        if ($found && !$request->boolean('force')) {
            return response()->json(['message' => 'Un article très proche existe déjà.', 'similar' => true, 'matches' => $found], 409);
        }

        $data = [
            'code'              => $code,
            'name'              => $name,
            'cost_price'        => isset($d['cost_price']) ? $d['cost_price'] : 0,
            'sale_price'        => isset($d['sale_price']) ? $d['sale_price'] : 0,
            'category_id'       => isset($d['category_id']) ? $d['category_id'] : null,
            'subcategory_id'    => null,
            'store_id'          => !empty($d['store_id']) ? $d['store_id'] : 1,
            'discount_group_id' => 1,   // comme la création depuis la page Articles
            'is_active'         => 1,
        ];
        // la sous-famille n'est gardée que si elle appartient bien à la famille choisie
        if (!empty($d['subcategory_id']) && !empty($d['category_id']) && \App\Models\ItemSubcategory::where('id', $d['subcategory_id'])->where('category_id', $d['category_id'])->exists()) $data['subcategory_id'] = $d['subcategory_id'];
        if ($appel !== '' && RefNormalizer::hasAppelCol()) $data['ref_appel'] = $appel;

        try {
            $item = Item::create($data);
        } catch (QueryException $e) {
            // doublon (deux vendeurs ont créé la même référence au même moment) : code MySQL 1062 ; toute autre erreur est remontée telle quelle
            if ((int) (isset($e->errorInfo[1]) ? $e->errorInfo[1] : 0) !== 1062) throw $e;
            return response()->json(['message' => 'Cette référence vient d\'être créée par un autre utilisateur.', 'matches' => $this->matches([$code])], 409);
        }

        Log::info('[article] créé depuis un document de vente', ['user_id' => optional($request->user())->id, 'code' => $item->code, 'name' => $item->name]);
        return response()->json(['ok' => true, 'code' => $item->code, 'name' => $item->name]);
    }

    public function rename(Request $request)
    {
        $d = $request->validate(['code' => 'required|string|max:255', 'name' => 'required|string|max:255']);
        $name = trim(preg_replace('/\s+/u', ' ', $d['name']));
        if ($name === '') return response()->json(['message' => 'La désignation ne peut pas être vide.'], 422);

        $item = Item::where('code', $d['code'])->first();
        if (!$item) return response()->json(['message' => 'Article introuvable.'], 404);

        $old = $item->name;
        if ($old !== $name) {
            $item->name = $name;
            $item->save();
            Log::info('[article] désignation modifiée depuis un document de vente', ['user_id' => optional($request->user())->id, 'code' => $item->code, 'ancienne' => $old, 'nouvelle' => $name]);
        }
        return response()->json(['ok' => true, 'name' => $name]);
    }
}
