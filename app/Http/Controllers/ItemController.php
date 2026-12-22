<?php

namespace App\Http\Controllers;

use App\Exports\ArticleExport;
use App\Models\Arrivage;
use App\Models\Brand;
use App\Models\DiscountGroup;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\Store;
use App\Models\TvaGroup;
use App\Models\Unit;
use App\Services\BusinessCentralService;
use Illuminate\Http\Request;
use Composite\TecDoc\Facades\TecDoc;
use Maatwebsite\Excel\Facades\Excel;

class ItemController extends Controller
{
    protected $businessCentralService;

    public function __construct(BusinessCentralService $businessCentralService)
    {
        $this->businessCentralService = $businessCentralService;
    }






public function index(Request $request)
{
$query = Item::with(['category', 'subcategory', 'brand', 'tvaGroup', 'store', 'supplier', 'supplier2', 'supplier3', 'discountGroup', 'stocks']);

    // Recherche globale
    if ($request->filled('search')) {
        $query->where(function ($q) use ($request) {
            $q->where('name', 'like', "{$request->search}%")
              ->orWhere('code','like',$request->search);
            \App\Services\RefNormalizer::appel($q, 'ref_appel_norm', \App\Services\RefNormalizer::norm($request->search), mb_strlen(\App\Services\RefNormalizer::norm($request->search)) >= 4);

        });
    }

    // Filtres spécifiques
    if ($request->filled('brand_id')) {
        $query->where('brand_id', $request->brand_id);
    }

    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    if ($request->filled('subcategory_id')) {
        $query->where('subcategory_id', $request->subcategory_id);
    }

    if ($request->filled('store_id')) {
        $query->where('store_id', $request->store_id);
    }
    if ($request->filled('discount_group_id')) {
        $query->where('discount_group_id', $request->discount_group_id);
    }
    if (in_array($request->input('prix_net'), ['0', '1'], true)) {
        $query->where('prix_net', (int) $request->input('prix_net'));
    }
    $query->applyStockRotation($request);
    if ($request->filled('codefournisseur')) {
    $query->where('codefournisseur', $request->codefournisseur);
}

if ($request->has('is_active') && $request->is_active !== null && $request->is_active !== '') {
    $query->where('is_active', $request->is_active);
}



    $items = $query->orderBy('name')->paginate(50)->withQueryString();

    return view('articles', [
        'items' => $items,
        'categories' => ItemCategory::all(),
        'subcategories' => \App\Models\ItemSubcategory::orderBy('code')->get(['id','category_id','code','name']),
        'brands' => Brand::all(),
        'units' => Unit::all(),
        'stores' => Store::all(),
        'tvaGroups' => TvaGroup::all(),
        'discountGroups' => DiscountGroup::forArticles()->orderBy('name')->get(),
        'search' => $request->search,
        'brand_id' => $request->brand_id,
        'category_id' => $request->category_id,
        'store_id' => $request->store_id
    ]);
}


/** Contenu de la fenêtre « Détail du stock » (magasins + 20 derniers mouvements), chargé à l'ouverture pour alléger la liste. */
public function stockModal($id)
{
    $item = Item::with(['stocks.store', 'tvaGroup'])->findOrFail($id);
    $movements = $item->stockMovements()->with('store')->latest()->limit(20)->get();
    return view('articles._stock_body', compact('item', 'movements'));
}

/** Sous-famille valide uniquement si elle appartient à la famille choisie. */
private function resolveSubcategoryId(array $validated)
{
    if (empty($validated['subcategory_id']) || empty($validated['category_id'])) return null;
    $ok = \App\Models\ItemSubcategory::where('id', $validated['subcategory_id'])
        ->where('category_id', $validated['category_id'])->exists();
    return $ok ? $validated['subcategory_id'] : null;
}

public function export(Request $request)
{
    return Excel::download(new ArticleExport($request), 'articles.xlsx');
}





public function indexold(Request $request)
{
    $query = Item::with(['category', 'brand', 'tvaGroup']);

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('code', 'like', "%{$search}%");
        });
    }

    $items = $query->orderBy('name')->paginate(1)->withQueryString();

    return view('articles', [
        'items' => $items,
        'categories' => ItemCategory::all(),
        'brands' => Brand::all(),
        'units' => Unit::all(),
        'stores' => Store::all(),
        'tvaGroups' => TvaGroup::all(),
        'search' => $request->search
    ]);
}









public function store(Request $request)
{
    // 1️⃣ Validation des champs (sans la contrainte "unique")
    $validated = $request->validate([
        'code'           => 'required|string|max:255',
        'name'           => 'required|string|max:255',
        'description'    => 'nullable|string',
        'category_id'    => 'nullable|exists:item_categories,id',
        'subcategory_id' => 'nullable|exists:item_subcategories,id',
        'brand_id'       => 'nullable|exists:brands,id',
        'unit_id'        => 'nullable|exists:units,id',
        'tva_group_id'   => 'nullable|exists:tva_groups,id',
        'barcode'        => 'nullable|string|max:255',
        'ref_appel'      => 'nullable|string|max:100',
        'cost_price'     => 'nullable|numeric|min:0',
        'sale_price'     => 'nullable|numeric|min:0',
        'stock_min'      => 'nullable|integer|min:0',
        'stock_max'      => 'nullable|integer|min:0',
        'is_active'      => 'nullable|boolean',
        'store_id'       => 'nullable|exists:stores,id',
        'codefournisseur'=> 'nullable|exists:suppliers,code',
        'location'       => 'nullable|string|max:255',
        'discount_group_id' => 'nullable|exists:discount_groups,id', // ← Nouveau champ
        'prix_net'          => 'nullable|boolean',

        'remise_achat'      => 'nullable|numeric|min:0|max:100',
        'codefournisseur_2' => 'nullable|exists:suppliers,code',
        'cost_price_2'      => 'nullable|numeric|min:0',
        'remise_achat_2'    => 'nullable|numeric|min:0|max:100',
        'codefournisseur_3' => 'nullable|exists:suppliers,code',
        'cost_price_3'      => 'nullable|numeric|min:0',
        'remise_achat_3'    => 'nullable|numeric|min:0|max:100',

    ]);

    // 2️⃣ Gestion du code pour qu’il soit unique
    $code = $validated['code'];
    $originalCode = $code;
    $maxTries = 20; // pour éviter les boucles infinies
    $tries = 0;

    while (\App\Models\Item::where('code', $code)->exists() && $tries < $maxTries) {
        $code .= '.';
        $tries++;
    }

    // 3️⃣ Création de l’article avec le code corrigé
    $item = \App\Models\Item::create([
        'code'            => $code,
        'name'            => $validated['name'],
        'description'     => $validated['description'] ?? null,
        'category_id'     => $validated['category_id'] ?? null,
        'subcategory_id'  => $this->resolveSubcategoryId($validated),
        'brand_id'        => $validated['brand_id'] ?? null,
        'unit_id'         => $validated['unit_id'] ?? null,
        'tva_group_id'    => $validated['tva_group_id'] ?? null,
        'barcode'         => $validated['barcode'] ?? null,
        'cost_price'      => $validated['cost_price'] ?? 0.00,
        'sale_price'      => $validated['sale_price'] ?? 0.00,
        'stock_min'       => $validated['stock_min'] ?? 0,
        'stock_max'       => $validated['stock_max'] ?? 0,
        'store_id'        => $validated['store_id'] ?? null,
        'codefournisseur' => $validated['codefournisseur'] ?? null,
        'location'        => $validated['location'] ?? null,
        'is_active'       => true,
        'discount_group_id' => $validated['discount_group_id'] ?? 1, // ← Par défaut groupe ID 1
        'prix_net'        => !empty($validated['prix_net']),


        'remise_achat'      => $validated['remise_achat'] ?? 0.00,
        'codefournisseur_2' => $validated['codefournisseur_2'] ?? null,
        'cost_price_2'      => $validated['cost_price_2'] ?? 0.00,
        'remise_achat_2'    => $validated['remise_achat_2'] ?? 0.00,
        'codefournisseur_3' => $validated['codefournisseur_3'] ?? null,
        'cost_price_3'      => $validated['cost_price_3'] ?? 0.00,
        'remise_achat_3'    => $validated['remise_achat_3'] ?? 0.00,

    ] + (\App\Services\RefNormalizer::hasAppelCol() ? ['ref_appel' => isset($validated['ref_appel']) && trim($validated['ref_appel']) !== '' ? trim($validated['ref_appel']) : null] : []));

    // 4️⃣ Redirection avec message précisant le code final
    return redirect()
        ->back()
        ->with('success', "Article créé avec succès (code final : {$code}).");
}




public function destroy($id)
{
    $item = Item::findOrFail($id);
    $reasons = $item->lockReasons();
    if ($reasons) {
        return redirect()->back()->with('error', 'Suppression impossible : ' . implode(' ; ', $reasons) . '. Bloquez l\'article (inactif) à la place.');
    }
    try {
        $item->delete();
    } catch (\Illuminate\Database\QueryException $e) {
        return redirect()->back()->with('error', 'Suppression impossible : article référencé ailleurs.');
    }
    return redirect()->back()->with('success', 'Article supprimé avec succès.');
}



public function update(Request $request, $id)
{
    $item = Item::findOrFail($id);

    $validated = $request->validate([
        'code'         => 'required|string|max:255|unique:items,code,' . $item->id,
        'name'         => 'required|string|max:255',
        'description'  => 'nullable|string',
        'category_id'  => 'nullable|exists:item_categories,id',
        'subcategory_id' => 'nullable|exists:item_subcategories,id',
        'brand_id'     => 'nullable|exists:brands,id',
        'unit_id'      => 'nullable|exists:units,id',
        'tva_group_id' => 'nullable|exists:tva_groups,id',
        'barcode'      => 'nullable|string|max:255',
        'ref_appel'    => 'nullable|string|max:100',
        'cost_price'   => 'nullable|numeric|min:0',
        'sale_price'   => 'nullable|numeric|min:0',
        'stock_min'    => 'nullable|integer|min:0',
        'stock_max'    => 'nullable|integer|min:0',
        'store_id' => 'nullable|exists:stores,id',
        'codefournisseur' => 'nullable|exists:suppliers,code',
'location' => 'nullable|string|max:255',
'is_active' => 'required|boolean',
'discount_group_id' => 'nullable|exists:discount_groups,id', // ← Nouveau champ
'prix_net'          => 'nullable|boolean',


'remise_achat'      => 'nullable|numeric|min:0|max:100',
        'codefournisseur_2' => 'nullable|exists:suppliers,code',
        'cost_price_2'      => 'nullable|numeric|min:0',
        'remise_achat_2'    => 'nullable|numeric|min:0|max:100',
        'codefournisseur_3' => 'nullable|exists:suppliers,code',
        'cost_price_3'      => 'nullable|numeric|min:0',
        'remise_achat_3'    => 'nullable|numeric|min:0|max:100',
        

    ]);

    if (array_key_exists('category_id', $validated)) {
        $validated['subcategory_id'] = $this->resolveSubcategoryId($validated);
    }

    if (!\App\Services\RefNormalizer::hasAppelCol()) unset($validated['ref_appel']);   // migration pas encore passée : on ignore le champ
    elseif (array_key_exists('ref_appel', $validated)) $validated['ref_appel'] = trim((string) $validated['ref_appel']) ?: null;
    $item->update($validated);

    return redirect()->back()->with('success', 'Article mis à jour avec succès.');
}





public function search(Request $request)
{
    $search = $request->input('term');

    $items = Item::query()
        ->where(function ($q) use ($search) {
            $q->where('code', 'like', "%{$search}%")
              ->orWhere('name', 'like', "%{$search}%");
            \App\Services\RefNormalizer::appel($q, 'ref_appel_norm', \App\Services\RefNormalizer::norm($search), true);
        })
        ->limit(100)
        ->get();

    return response()->json(
        $items->map(fn($item) => [
            'id' => $item->code,
            'text' => "{$item->code} - {$item->name}",
            'price' => $item->cost_price,
            'sale_price' => $item->sale_price
        ])
    );
}



public function searchforstock(Request $request)
{
    $search = $request->input('term');

    $items = Item::query()
        ->where(function ($q) use ($search) {
            $q->where('code', 'like', "{$search}%")
              ->orWhere('name', 'like', "{$search}%");
            \App\Services\RefNormalizer::appel($q, 'ref_appel_norm', \App\Services\RefNormalizer::norm($search), true);
        })
        ->limit(30)
        ->get();

    return response()->json(
        $items->map(fn($item) => [
            'id' => $item->code,
            'text' => "{$item->code} - {$item->name}",
            'price' => $item->cost_price,
            'sale_price' => $item->sale_price
        ])
    );
}







    public function searchwithtecdoc(Request $request)
    {
        // Initialisation services et données
        $businessCentralService = new BusinessCentralService();
        
    // Vérifier si les vendors sont déjà dans la session
    $vendors = session('vendors');
    
    if (!$vendors) {
        // Si les vendors ne sont pas dans la session, appeler le service
        $businessCentralService = new BusinessCentralService();
        $vendors = $businessCentralService->getAllVendors();

        // Stocker les vendors dans la session pour les prochaines requêtes
        session(['vendors' => $vendors]);
    }
    

    // Vérifier si les clients sont déjà dans la session
    $clients = session('clients');
    if (!$clients) {
        // Si les clients ne sont pas dans la session, appeler le service
        $clients = $this->businessCentralService->CustomerList() ?? [];
        // Stocker les clients dans la session pour les prochaines requêtes
        session(['clients' => $clients]);
    }



    
    $selectedClient = session('selectedClient')['CustomerNo'] ?? '';
    
        // Récupération des filtres
        $itemFilter = $request->input('itemFilter');
        $descriptionFilter = $request->input('descriptionFilter');
        $originReferenceFilter = $request->input('originReferenceFilter');
    
        // Message d'erreur si tous les champs sont vides
        if (empty($itemFilter) && empty($descriptionFilter) && empty($originReferenceFilter)) {
            return redirect('/commande')->with('error', 'Veuillez entrer une référence, une description ou une référence d\'origine.');
        }
    
        $items = [];
        $articles = null;
    
        // Cas 1 : Recherche par Référence (Item)
        if (!empty($itemFilter)) {
            $articles = $this->searchTecDoc($itemFilter);
    
            // Crée un tableau des références
            $articleNos = [["ArticleNo" => $itemFilter]];
            if ($articles) {
                foreach ($articles as $article) {
                    if (isset($article->directArticle->articleNo)) {
                        $articleNos[] = ["ArticleNo" => $article->directArticle->articleNo];
                        if (count($articleNos) >= 10) break;
                    }
                }
            }
    
            $items = $this->businessCentralService->getItemsByGroup(json_encode($articleNos));
        }
    
        // Cas 2 : Recherche par Description
        elseif (!empty($descriptionFilter)) {
            $items = $this->businessCentralService->getItemsByDescription($descriptionFilter);
        }
    
        // Cas 3 : Recherche par Référence d’Origine
        elseif (!empty($originReferenceFilter)) {
            $articles = $this->searchTecDoc($originReferenceFilter);
    
            $articleNos = [["OrigineNo" => $originReferenceFilter]];
            $seenOeNumbers = [];
    
            if ($articles) {
                foreach ($articles as $article) {
                    if (!empty($article->oenNumbers)) {
                        foreach ($article->oenNumbers as $oen) {
                            if (!in_array($oen->oeNumber, $seenOeNumbers)) {
                                $articleNos[] = ["OrigineNo" => $oen->oeNumber];
                                $seenOeNumbers[] = $oen->oeNumber;
                                if (count($articleNos) >= 10) break 2;
                            }
                        }
                    }
                }
            }
    
            $items = $this->businessCentralService->searchByRefOriginGroup(json_encode($articleNos));
        }
    
        // Post-traitement : suppression des doublons et tri
        $items = collect($items)->unique('ItemNo')->sortBy('Desc')->values()->all();
    
        // Si aucun résultat
        if (empty($items) && empty($articles)) {
            return redirect('/commande')->with('error', 'Aucun article trouvé pour cette recherche.');
        }
        $scrollTo = 'searchresultat';
        return view('commande', compact('vendors', 'selectedClient', 'clients', 'items', 'itemFilter', 'descriptionFilter', 'originReferenceFilter', 'articles', 'scrollTo'));
    }
    
    private function searchTecDoc($reference)
    {
        $filter = ['numberType' => 10, 'searchExact' => true];
        try {
            $articles = TecDoc::articles()->findByNumber($reference, (array) $filter);
            return empty($articles) ? null : $articles;
        } catch (\Exception $e) {
            return null;
        }
    }
    
    
   
    














    public function cataloguesearch(Request $request)
{
    $descriptionFilter = $request->input('descriptionFilter');
    $Catalogue = $request->input('Catalogue');
    $itemFilter = "";
    $originReferenceFilter = "";
    

    $items = [];





     // Appel au service pour récupérer les fournisseurs
     $businessCentralService = new BusinessCentralService();
     $vendors = $businessCentralService->getAllVendors();

    $clients = $this->businessCentralService->CustomerList() ?? [];
    // session(['clients' => $clients]);


    $selectedClient = session('selectedClient')['CustomerNo'] ?? '';

    if ($descriptionFilter === "ALLUM") {
        // Recherche par "ALLUM"
        $items1 = $this->businessCentralService->getItemsByDescription("ALLUM");

        // Recherche par "BOUGIE"
        $items2 = $this->businessCentralService->getItemsByDescription("BOUGIE");

        // Fusion des résultats
        $items = array_merge($items1, $items2);
    } 

    elseif ($descriptionFilter === "ESSUI") {
        // Recherche par "ALLUM"
        $items1 = $this->businessCentralService->getItemsByDescription("ESSUI");

        // Recherche par "BOUGIE"
        $items2 = $this->businessCentralService->getItemsByDescription("LAVE");

        // Fusion des résultats
        $items = array_merge($items1, $items2);
    } 
    elseif ($descriptionFilter === "COURROI") {
        // Recherche par "ALLUM"
        $items1 = $this->businessCentralService->getItemsByDescription("COURROI");

        // Recherche par "BOUGIE"
        $items2 = $this->businessCentralService->getItemsByDescription("CHAINE");

        // Fusion des résultats
        $items = array_merge($items1, $items2);
    } 


    else {
        $items = $this->businessCentralService->getItemsByDescription($descriptionFilter);
    }

    // Filtrage et suppression des doublons
    $items = collect($items)
        ->unique('ItemNo')
        ->sortBy('Desc') // Tri par ordre alphabétique
        ->values()
        ->all();

    $descriptionFilter = $Catalogue;
    $arrivages = Arrivage::latest()->take(3)->get(); // 3 derniers arrivages

    if (empty($items)) {
        return redirect('/commande')->with('error', 'Aucun article trouvé pour cette recherche.');
    }

    $scrollTo = 'searchresultat';

    return view('commande', compact('vendors','clients','selectedClient','arrivages','items', 'itemFilter', 'descriptionFilter', 'originReferenceFilter','scrollTo'));
}




public function commande(Request $request)
{
    $itemFilter = '';
    $descriptionFilter = '';
    $originReferenceFilter = '';
    $items = [];


      // test a supprimer
      $clients = session('clients');
    if (!$clients) {
    $clients = $this->businessCentralService->CustomerList() ?? [];
    session(['clients' => $clients]);
    }

    // Ne pas pré-sélectionner un client automatiquement
    $selectedClient = session('selectedClient')['CustomerNo'] ?? '';

    // Vérifier si les vendors sont déjà stockés dans la session
    $vendors = session('vendors');
    
    if (!$vendors) {
        // Si les vendors ne sont pas dans la session, appeler le service
        $businessCentralService = new BusinessCentralService();
        $vendors = $businessCentralService->getAllVendors();

        // Stocker les vendors dans la session pour les prochaines requêtes
        session(['vendors' => $vendors]);
    }

    return view('commande', compact('vendors', 'items', 'itemFilter', 'descriptionFilter', 'originReferenceFilter', 'clients', 'selectedClient'));
}





public function history(Request $request)
{
    $itemNo = $request->query('itemNo');

    if (!$itemNo) {
        abort(404, 'Article non spécifié.');
    }

    $itemNo = urldecode($itemNo);
    $historique = $this->businessCentralService->getItemBLHistory($itemNo);
    $data = $historique['data'] ?? [];

    // Tri décroissant direct par BLNo
    usort($data, function ($a, $b) {
        return strcmp($b['BLNo'], $a['BLNo']); // tri décroissant
    });

    return view('history_popup', [
        'itemNo' => $itemNo,
        'historique' => $data
    ]);
}



    











public function commandetest(Request $request)
{
    $itemFilter = '';
    $descriptionFilter = '';
    $originReferenceFilter = '';
    $items = [];


      // test a supprimer
      $clients = session('clients');
    if (!$clients) {
    $clients = $this->businessCentralService->CustomerList() ?? [];
    session(['clients' => $clients]);
    }

    // Ne pas pré-sélectionner un client automatiquement
    $selectedClient = session('selectedClient')['CustomerNo'] ?? '';

    // Vérifier si les vendors sont déjà stockés dans la session
    $vendors = session('vendors');
    
    if (!$vendors) {
        // Si les vendors ne sont pas dans la session, appeler le service
        $businessCentralService = new BusinessCentralService();
        $vendors = $businessCentralService->getAllVendors();

        // Stocker les vendors dans la session pour les prochaines requêtes
        session(['vendors' => $vendors]);
    }

    return view('commandetest', compact('vendors', 'items', 'itemFilter', 'descriptionFilter', 'originReferenceFilter', 'clients', 'selectedClient'));
}

public function searchtest(Request $request)
    {
        // Initialisation services et données
        $businessCentralService = new BusinessCentralService();
        
    // Vérifier si les vendors sont déjà dans la session
    $vendors = session('vendors');
    
    if (!$vendors) {
        // Si les vendors ne sont pas dans la session, appeler le service
        $businessCentralService = new BusinessCentralService();
        $vendors = $businessCentralService->getAllVendors();

        // Stocker les vendors dans la session pour les prochaines requêtes
        session(['vendors' => $vendors]);
    }
    

    // Vérifier si les clients sont déjà dans la session
    $clients = session('clients');
    if (!$clients) {
        // Si les clients ne sont pas dans la session, appeler le service
        $clients = $this->businessCentralService->CustomerList() ?? [];
        // Stocker les clients dans la session pour les prochaines requêtes
        session(['clients' => $clients]);
    }



    
    $selectedClient = session('selectedClient')['CustomerNo'] ?? '';
    
        // Récupération des filtres
        $itemFilter = $request->input('itemFilter');
        $descriptionFilter = $request->input('descriptionFilter');
        $originReferenceFilter = $request->input('originReferenceFilter');
    
        // Message d'erreur si tous les champs sont vides
        if (empty($itemFilter) && empty($descriptionFilter) && empty($originReferenceFilter)) {
            return redirect('/commande')->with('error', 'Veuillez entrer une référence, une description ou une référence d\'origine.');
        }
    
        $items = [];
        $articles = null;
    
        // Cas 1 : Recherche par Référence (Item)
        if (!empty($itemFilter)) {
            $articles = $this->searchTecDoc($itemFilter);
    
            // Crée un tableau des références
            $articleNos = [["ArticleNo" => $itemFilter]];
            if ($articles) {
                foreach ($articles as $article) {
                    if (isset($article->directArticle->articleNo)) {
                        $articleNos[] = ["ArticleNo" => $article->directArticle->articleNo];
                        if (count($articleNos) >= 10) break;
                    }
                }
            }
    
            $items = $this->businessCentralService->getItemsByGroup(json_encode($articleNos));
        }
    
        // Cas 2 : Recherche par Description
        elseif (!empty($descriptionFilter)) {
            $items = $this->businessCentralService->getItemsByDescription($descriptionFilter);
        }
    
        // Cas 3 : Recherche par Référence d’Origine
        elseif (!empty($originReferenceFilter)) {
            $articles = $this->searchTecDoc($originReferenceFilter);
    
            $articleNos = [["OrigineNo" => $originReferenceFilter]];
            $seenOeNumbers = [];
    
            if ($articles) {
                foreach ($articles as $article) {
                    if (!empty($article->oenNumbers)) {
                        foreach ($article->oenNumbers as $oen) {
                            if (!in_array($oen->oeNumber, $seenOeNumbers)) {
                                $articleNos[] = ["OrigineNo" => $oen->oeNumber];
                                $seenOeNumbers[] = $oen->oeNumber;
                                if (count($articleNos) >= 10) break 2;
                            }
                        }
                    }
                }
            }
    
            $items = $this->businessCentralService->searchByRefOriginGroup(json_encode($articleNos));
        }
    
        // Post-traitement : suppression des doublons et tri
        $items = collect($items)->unique('ItemNo')->sortBy('Desc')->values()->all();
    
        // Si aucun résultat
        if (empty($items) && empty($articles)) {
            return redirect('/commandetest')->with('error', 'Aucun article trouvé pour cette recherche.');
        }
        $scrollTo = 'searchresultat';
        return view('commandetest', compact('vendors', 'selectedClient', 'clients', 'items', 'itemFilter', 'descriptionFilter', 'originReferenceFilter', 'articles', 'scrollTo'));
    }






    // ItemController.php
public function massUpdateDiscount(Request $request)
{
    $groupId = $request->input('mass_discount_group_id');

    if (!$groupId) {
        return response()->json(['success' => false, 'message' => 'Aucun groupe sélectionné']);
    }

    $query = Item::query();

    // On reprend **exactement** les mêmes filtres que dans index()
    if ($request->filled('search')) {
        $query->where(function ($q) use ($request) {
            $q->where('name', 'like', $request->search . '%')
              ->orWhere('code', 'like', $request->search);
        });
    }

    if ($request->filled('brand_id'))    $query->where('brand_id', $request->brand_id);
    if ($request->filled('category_id')) $query->where('category_id', $request->category_id);
    if ($request->filled('subcategory_id')) $query->where('subcategory_id', $request->subcategory_id);
    if ($request->filled('store_id'))    $query->where('store_id', $request->store_id);
    if ($request->filled('discount_group_id')) $query->where('discount_group_id', $request->discount_group_id);
    if (in_array($request->input('prix_net'), ['0', '1'], true)) $query->where('prix_net', (int) $request->input('prix_net'));
    $query->applyStockRotation($request);
    if ($request->filled('codefournisseur')) {
        $query->where('codefournisseur', $request->codefournisseur);
    }
    if ($request->has('is_active') && $request->is_active !== '') {
        $query->where('is_active', $request->is_active);
    }

    $count = $query->update([
        'discount_group_id' => $groupId,
        'updated_at'        => now(),
    ]);

    return response()->json([
        'success' => true,
        'updated' => $count,
        'message' => "$count article(s) ont reçu le nouveau groupe de remise."
    ]);
}





    
}
