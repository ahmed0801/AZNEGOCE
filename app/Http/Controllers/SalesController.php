<?php

namespace App\Http\Controllers;

use App\Exports\SalesExport;
use App\Exports\SalesInvoiceExport;
use App\Exports\SalesOrderExport;
use App\Models\CompanyInformation;
use App\Models\Customer;
use App\Models\Item;
use App\Models\SalesInvoice;
use App\Models\SalesInvoiceLine;
use App\Models\SalesOrder;
use App\Models\SalesOrderLine;
use App\Models\DeliveryNote;
use App\Models\DeliveryNoteLine;
use App\Models\DiscountGroup;
use App\Models\Invoice;
use App\Models\InvoiceLine;
use App\Models\PaymentMode;
use App\Models\PaymentTerm;
use App\Models\Souche;
use App\Models\Stock;
use App\Models\Store;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\TvaGroup;
use App\Models\User;
use App\Services\SalesOrderShipment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Picqer\Barcode\BarcodeGeneratorPNG;
use PDF;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SalesController extends Controller
{
    /**
     * List all sales orders with filtering capabilities.
     */
    public function list(Request $request)
    {
        $query = SalesOrder::with(['customer', 'lines.item', 'deliveryNote', 'deliveryNotes.lines'])
                        ->where('numdoc', 'like', 'C%') // ✅ uniquement les devis
                        ->orderBy('updated_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('order_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('order_date', '<=', $request->date_to);
        }

                 // ✅ NOUVEAU : filtre vendeur
    if ($request->filled('vendeur')) {
        $query->where('vendeur', $request->vendeur);
    }


        if ($request->filled('delivery_status')) {
            $query->whereHas('deliveryNote', function ($q) use ($request) {
                $q->where('status', $request->delivery_status);
            });
        }



        // Filtre par véhicule
if ($request->filled('search_vehicle')) {
    $search = trim($request->search_vehicle);
    $query->where(function ($q) use ($search) {
        $q->whereHas('vehicle', function ($sub) use ($search) {
            $sub->where('license_plate', 'like', "%{$search}%")
                ->orWhere('brand_name', 'like', "%{$search}%")
                ->orWhere('model_name', 'like', "%{$search}%")
                ->orWhereRaw("CONCAT(brand_name, ' ', model_name) LIKE ?", ["%{$search}%"]);
        })
        ->orWhere('notes', 'like', "%{$search}%");
    });
}

// Filtre par article
if ($request->filled('search_article')) {
    $search = trim($request->search_article);
    $query->whereHas('lines', function ($q) use ($search) {
        $q->where('article_code', 'like', "%{$search}%")
          ->orWhereHas('item', function ($sub) use ($search) {
              $sub->where('name', 'like', "%{$search}%");
          });
    });
}

// Filtre par numdoc
if ($request->filled('numdoc')) {
    $query->where('numdoc', 'like', '%' . trim($request->numdoc) . '%');
}








                        // On récupère aussi la liste des vendeurs uniques pour le select
    $vendeurs = User::where('role', 'vendeur')
        ->orderBy('name')
        ->pluck('name')
        ->unique();

            $sales = $query->paginate(50); // 50 par page, ultra rapide
        $customers = Customer::orderBy('name')->get();



        // Suivi des quantités (commandé / expédié / reste) + facture de chaque BL, pour les boutons de la liste
        $svc = app(SalesOrderShipment::class);
        $shipments = []; $blIds = [];
        foreach ($sales as $o) {
            $shipments[$o->id] = $svc->summary($o);
            foreach ($shipments[$o->id]['bls'] as $b) $blIds[] = $b->id;
        }
        $invoiceByBl = $blIds ? InvoiceLine::whereIn('delivery_note_id', $blIds)->whereNotNull('invoice_id')->pluck('invoice_id', 'delivery_note_id')->all() : [];

        return view('sales.list', compact('sales', 'customers', 'vendeurs', 'shipments', 'invoiceByBl'));
    }






   public function devislist(Request $request)
{
    $query = SalesOrder::with(['customer', 'lines.item', 'vehicle'])
            ->where('numdoc', 'like', 'D%') // uniquement les devis
            ->orderBy('updated_at', 'desc');

    // Recherche par numéro de document (numdoc) avec LIKE
    if ($request->filled('numdoc')) {
        $query->where('numdoc', 'like', '%' . trim($request->numdoc) . '%');
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    if ($request->filled('customer_id')) {
        $query->where('customer_id', $request->customer_id);
    }

    if ($request->filled('vendeur')) {
        $query->where('vendeur', $request->vendeur);
    }

    if ($request->filled('date_from')) {
        $query->whereDate('order_date', '>=', $request->date_from);
    }

    if ($request->filled('date_to')) {
        $query->whereDate('order_date', '<=', $request->date_to);
    }

    if ($request->filled('delivery_status')) {
        $query->whereHas('deliveryNote', function ($q) use ($request) {
            $q->where('status', $request->delivery_status);
        });
    }



    // NOUVEAU : Filtre par véhicule (lié OU dans les notes)
    if ($request->filled('search_vehicle')) {
        $search = trim($request->search_vehicle);

        $query->where(function ($q) use ($search) {
            // 1. Véhicule lié
            $q->whereHas('vehicle', function ($sub) use ($search) {
                $sub->where('license_plate', 'like', "%{$search}%")
                    ->orWhere('brand_name', 'like', "%{$search}%")
                    ->orWhere('model_name', 'like', "%{$search}%")
                    ->orWhereRaw("CONCAT(brand_name, ' ', model_name) LIKE ?", ["%{$search}%"]);
            })
            // 2. OU recherche dans les notes du devis
            ->orWhere('notes', 'like', "%{$search}%");
        });
    }


    if ($request->filled('search_article')) {
    $search = trim($request->search_article);
    $query->whereHas('lines', function ($q) use ($search) {
        $q->where('article_code', 'like', "%{$search}%")
          ->orWhereHas('item', function ($sub) use ($search) {
              $sub->where('name', 'like', "%{$search}%");
          });
    });
}



    

    // Récupération des données pour les filtres
    $vendeurs = User::where('role', 'vendeur')
        ->orderBy('name')
        ->pluck('name')
        ->unique();

    $sales = $query->paginate(50)->withQueryString();
    $customers = Customer::orderBy('name')->get();

    return view('sales.devislist', compact('sales', 'customers', 'vendeurs'));
}



    /**
     * Show the form to create a new sales order.
     */
  public function index()
    {
        $customers = Customer::with('tvaGroup')->get();
        $tvaRates = $customers->mapWithKeys(function ($c) {
            return [$c->id => is_numeric($c->tvaGroup->rate ?? 0) ? (float)$c->tvaGroup->rate : 0];
        })->toJson();

        return view('sales.create', compact('customers', 'tvaRates'));
    }

    public function stockDetails(Request $request)
    {
        $code = $request->query('code');
        // Use fully qualified Log to avoid conflicts
        \Illuminate\Support\Facades\Log::info('Fetching stock details for item code:', ['code' => $code]);

        try {
            $item = Item::where('code', $code)
                        ->with(['stocks.store','tvaGroup', 'stockMovements' => function ($query) {
                            $query->latest()->limit(20);
                        }])
                        ->first();

            if (!$item) {
                \Illuminate\Support\Facades\Log::warning('Item not found for code:', ['code' => $code]);
                return response()->json(['error' => 'Article not found'], 404);
            }

            $stocks = $item->stocks->map(function ($stock) {
                return [
                    'store_name' => optional($stock->store)->name ?? '-',
                    'quantity' => (int) ($stock->quantity ?? 0),
                    'updated_at' => $stock->updated_at ? $stock->updated_at->format('d/m/Y H:i') : '-',
                ];
            });

            $tvaRate = is_numeric(optional($item->tvaGroup)->rate) ? (float) $item->tvaGroup->rate : 20.0;
            $movements = $item->stockMovements->map(function ($movement) use ($tvaRate) {
                return [
                    'type' => ucfirst($movement->type ?? 'unknown'),
                    'quantity' => (int) ($movement->quantity ?? 0),
                    'store_name' => optional($movement->store)->name ?? '-',
                    'cost_price' => is_numeric($movement->cost_price) ? (float) $movement->cost_price : null,
'cost_price_ttc' => is_numeric($movement->cost_price) ? round((float) $movement->cost_price * (1 + $tvaRate / 100), 2) : null,
'tva_rate' => $tvaRate,
                    'supplier_name' => $movement->supplier_name ?? '-',
                    'reference' => $movement->reference ?? '-',
                    'note' => $movement->note ?? '-',
                    'created_at' => $movement->created_at ? $movement->created_at->format('d/m/Y H:i') : '-',
                ];
            });

            $response = [
                'stocks' => $stocks->toArray(),
                'movements' => $movements->toArray(),
            ];

            \Illuminate\Support\Facades\Log::info('Stock details response:', [
                'stocks_count' => $stocks->count(),
                'movements_count' => $movements->count(),
                'stocks' => $response['stocks'],
                'movements' => $response['movements'],
            ]);

            return response()->json($response);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error fetching stock details:', [
                'code' => $code,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Server error while fetching stock details'], 500);
        }
    }




    /**
     * Store a new sales order.
     */
    /**
 * Store a new sales order.
 */


    /**
 * Store a new sales order.
 */


    /**
 * Store a new sales order.
 */
public function store(Request $request)
{
    $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'order_date' => 'required|date',
        'lines' => 'required|array',
        'lines.*.article_code' => 'required|exists:items,code',
        'lines.*.ordered_quantity' => 'required|numeric|min:0',
        'lines.*.unit_price_ht' => 'required|numeric|min:0',
        'lines.*.remise' => 'nullable|numeric|min:0|max:100',
    ]);

    return DB::transaction(function () use ($request) {
        $customer = Customer::with('tvaGroup')->findOrFail($request->customer_id);
        $tvaRate = $customer->tvaGroup->rate ?? 0;
        $status = $request->input('action') === 'validate' ? 'validée' : 'brouillon';

        $maxRetries = 3;
        $retryCount = 0;

        while ($retryCount < $maxRetries) {
            $souche = Souche::where('type', 'commande_vente')->lockForUpdate()->first();
            if (!$souche) {
                \Log::error('Souche commande_vente manquante');
                throw new \Exception('Souche commande vente manquante');
            }

            $nextNumber = str_pad($souche->last_number + 1, $souche->number_length, '0', STR_PAD_LEFT);
            $numdoc = ($souche->prefix ?? '') . ($souche->suffix ?? '') . $nextNumber;

            \Log::info('Generating numdoc', ['numdoc' => $numdoc, 'last_number' => $souche->last_number, 'retry' => $retryCount]);

            if (!SalesOrder::where('numdoc', $numdoc)->exists()) {
                $order = SalesOrder::create([
                    'customer_id' => $request->customer_id,
                    'order_date' => $request->order_date,
                    'numclient' => $customer->code,
                    'status' => $status,
                    'total_ht' => 0,
                    'total_ttc' => 0,
                    'notes' => $request->notes,
                    'numdoc' => $numdoc,
                    'tva_rate' => $tvaRate,
                    'store_id' => $request->store_id ?? 1,
                ]);

                $total = 0;
                foreach ($request->lines as $line) {
                    $item = Item::where('code', $line['article_code'])->first();
                    if (!$item) {
                        throw new \Exception("Article {$line['article_code']} introuvable.");
                    }
                    if ($status === 'validée' && $item->getStockQuantityAttribute() < $line['ordered_quantity']) {
                        // throw new \Exception("Stock insuffisant pour l'article {$line['article_code']}.");
                    }

                    $ligne_total = $line['ordered_quantity'] * $line['unit_price_ht'] * (1 - ($line['remise'] ?? 0) / 100);
                    $unit_price_ttc = $line['unit_price_ht'] * (1 - ($line['remise'] ?? 0) / 100) * (1 + $tvaRate / 100);
                    $total_ligne_ttc = $ligne_total * (1 + $tvaRate / 100);
                    $total += $ligne_total;

                    SalesOrderLine::create([
                        'sales_order_id' => $order->id,
                        'article_code' => $line['article_code'],
                        'ordered_quantity' => $line['ordered_quantity'],
                        'unit_price_ht' => $line['unit_price_ht'],
                        'unit_price_ttc' => $unit_price_ttc,
                        'remise' => $line['remise'] ?? 0,
                        'total_ligne_ht' => $ligne_total,
                        'total_ligne_ttc' => $total_ligne_ttc,
                    ]);
                }

                $order->update([
                    'total_ht' => $total,
                    'total_ttc' => $total * (1 + $tvaRate / 100),
                ]);

                if ($status === 'validée') {
                    $this->createDeliveryNoteFromOrder($order, $request);
                }

                $souche->last_number += 1;
                $souche->save();
                \Log::info('Souche updated', ['numdoc' => $numdoc, 'new_last_number' => $souche->last_number]);

                return redirect()->route('sales.list')->with('success', 'Commande ' . ($status === 'validée' ? 'validée et créée' : 'créée'));
            }

            $souche->last_number += 1;
            $souche->save();
            $retryCount++;
            \Log::warning('Duplicate numdoc detected, retrying', ['numdoc' => $numdoc, 'retry' => $retryCount]);
        }

        \Log::error('Failed to find unique numdoc after retries', ['last_numdoc' => $numdoc, 'retries' => $maxRetries]);
        throw new \Exception('Impossible de générer un numéro de document unique après plusieurs tentatives.');
    });
}

    /**
     * Create a delivery note from a sales order.
     */
    /**
 * Create a delivery note from a sales order.
 */
protected function createDeliveryNoteFromOrder(SalesOrder $order, Request $request)
{
    return DB::transaction(function () use ($order, $request) {
        $deliveryDate = $request->input('delivery_date', now());
        $souche = Souche::where('type', 'bon_livraison')->lockForUpdate()->first();
        if (!$souche) {
            throw new \Exception('Souche bon de livraison manquante');
        }

        $nextNumber = str_pad($souche->last_number + 1, $souche->number_length, '0', STR_PAD_LEFT);
        $numdoc = ($souche->prefix ?? '') . ($souche->suffix ?? '') . $nextNumber;

        $deliveryNote = DeliveryNote::create([
            'sales_order_id' => $order->id,
            'delivery_date' => $deliveryDate,
            'status' => 'expédié',
            'total_delivered' => 0,
            'total_ht' => 0, // Initialize
            'total_ttc' => 0, // Initialize
            'numclient' => $order->numclient,
            'vehicle_id' => $request->vehicle_id,
            'tva_rate' => $order->tva_rate,
            'numdoc' => $numdoc,
            'notes' => $request->notes,
        ]);

        $totalDelivered = 0;
        $totalHt = 0;
        $tvaRate = $order->tva_rate ?? 0;

        foreach ($order->lines as $line) {
            $item = Item::where('code', $line->article_code)->first();
            if (!$item) {
                continue;
            }

            $total_ligne_ht = $line->ordered_quantity * $line->unit_price_ht * (1 - ($line->remise ?? 0) / 100);
            $unit_price_ttc = $line->unit_price_ht * (1 - ($line->remise ?? 0) / 100) * (1 + $tvaRate / 100);
            $total_ligne_ttc = $total_ligne_ht * (1 + $tvaRate / 100);

            DeliveryNoteLine::create([
                'delivery_note_id' => $deliveryNote->id,
                'article_code' => $line->article_code,
                'delivered_quantity' => $line->ordered_quantity,
                'unit_price_ht' => $line->unit_price_ht,
                'unit_price_ttc' => $unit_price_ttc,
                'remise' => $line->remise ?? 0,
                'total_ligne_ht' => $total_ligne_ht,
                'total_ligne_ttc' => $total_ligne_ttc,
                // === COPIE DES 3 CHAMPS DEPUIS LA COMMANDE ===
    'supplier_id' => $line->supplier_id,
    'unit_coast' => $line->unit_coast,
    'discount_coast' => $line->discount_coast,
            ]);

            $totalDelivered += $line->ordered_quantity;
            $totalHt += $total_ligne_ht;
        }

        $deliveryNote->update([
            'total_delivered' => $totalDelivered,
            'total_ht' => $totalHt,
            'total_ttc' => $totalHt * (1 + $tvaRate / 100),
        ]);

        foreach ($order->lines as $line) {
            $item = Item::where('code', $line->article_code)->first();
            if ($item) {
                $storeId = $order->store_id ?? 1;
                $stock = Stock::firstOrNew([
                    'item_id' => $item->id,
                    'store_id' => $storeId,
                ]);
                $stock->quantity = ($stock->quantity ?? 0) - $line->ordered_quantity;
                $stock->save();

                $cost_price = $line->unit_price_ht * (1 - ($line->remise ?? 0) / 100);
                StockMovement::create([
                    'item_id' => $item->id,
                    'store_id' => $storeId,
                    'type' => 'vente',
                    'quantity' => -$line->ordered_quantity,
                    'cost_price' => $cost_price,
                    'supplier_name' => $order->customer->name,
                    'reason' => 'Validation commande vente #' . $order->numdoc,
                    'reference' => $order->numdoc,
                ]);
            }
        }

        $souche->last_number += 1;
        $souche->save();
    });

}

    /**
     * Create a direct delivery note (without a sales order).
     */
    public function createDirectDeliveryNote_withoutajax()
    {
        $customers = Customer::with(['tvaGroup', 'vehicles'])->get();
        $tvaRates = $customers->mapWithKeys(fn($c) => [$c->id => $c->tvaGroup->rate ?? 0])->toJson();

                $tvaGroups = TvaGroup::all();
$discountGroups = DiscountGroup::all();
$paymentModes = PaymentMode::all();
$paymentTerms = PaymentTerm::all();


        return view('sales.create_direct_delivery', compact('customers', 'tvaRates','tvaGroups','discountGroups','paymentModes','paymentTerms'));
    }










    private function getTecdocBrands()
{
    $response = Http::withHeaders([
        'X-Api-Key' => config('tecdoc.api_key')
    ])->post('https://webservice.tecalliance.services/pegasus-3-0/services/TecdocToCatDLB.jsonEndpoint', [
        "getLinkageTargets" => [
            "provider" => env('TECDOC_PROVIDER_ID', 23454),
            "linkageTargetCountry" => env('TECDOC_COUNTRY', 'TN'),
            "lang" => env('TECDOC_LANG', 'fr'),
            "linkageTargetType" => "P",
            "perPage" => 0,
            "page" => 1,
            "includeMfrFacets" => true
        ]
    ]);

    return $response->successful() && isset($response->json()['mfrFacets']['counts'])
        ? $response->json()['mfrFacets']['counts']
        : [];
}


    public function createDirectDeliveryNote()
{
    $tvaRates = []; // Empty since tvaRate is fetched via AJAX
    $tvaGroups = TvaGroup::all();
    $discountGroups = DiscountGroup::all();
    $paymentModes = PaymentMode::all();
    $paymentTerms = PaymentTerm::all();

    $brands = $this->getTecdocBrands();
// ou directement le code si tu ne veux pas créer la fonction privée


// CORRECTION :
    $suppliers = Supplier::where('has_b2b', true)
                     ->orderBy('name')->get(['id', 'name', 'code']);
    // OU si tu veux filtrer les actifs :
    // $suppliers = Supplier::where('is_active', true)->orderBy('name')->get(['id', 'name', 'code']);

    $suppliersForSelect2 = $suppliers->map(function($s) {
        return [
            'id'   => $s->id,
            'text' => $s->name . ' (' . ($s->code ?? 'N/A') . ')'
        ];
    })->toArray();

    // Filtres Famille / Sous-famille de la recherche article
    $categories = \App\Models\ItemCategory::orderBy('name')->get(['id', 'name']);
    $subcategories = \App\Models\ItemSubcategory::orderBy('code')->get(['id', 'category_id', 'code', 'name']);

    return view('sales.create_direct_delivery', compact('tvaRates', 'tvaGroups', 'discountGroups', 'paymentModes', 'paymentTerms','brands','suppliers','suppliersForSelect2','categories','subcategories'));
    }


    /**
     * Store a direct delivery note.
     */
   /**
 * Store a direct delivery note.
 */

   /**
 * Store a direct delivery note.
 */
public function storeDirectDeliveryNote(Request $request)
{
    // Validation globale sans exists sur items.code
    $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'vehicle_id' => 'nullable|exists:vehicles,id',
        'order_date' => 'required|date',
        'lines' => 'required|array',
        'lines.*.ordered_quantity' => 'required|numeric|min:0.01',
        'lines.*.unit_price_ht' => 'required|numeric|min:0',
        'lines.*.remise' => 'nullable|numeric|min:0|max:100',
    ]);

    return DB::transaction(function () use ($request) {
        $customer = Customer::with('tvaGroup')->findOrFail($request->customer_id);
        $tvaRate = $customer->tvaGroup->rate ?? 0;
        $status = $request->input('action') === 'validate' ? 'validée' : 'brouillon';

        $maxRetries = 3;
        $retryCount = 0;

        while ($retryCount < $maxRetries) {
            $souche = Souche::where('type', 'commande_vente')->lockForUpdate()->first();
            if (!$souche) {
                \Log::error('Souche commande_vente manquante');
                throw new \Exception('Souche commande vente manquante');
            }

            $nextNumber = str_pad($souche->last_number + 1, $souche->number_length, '0', STR_PAD_LEFT);
            $numdoc = ($souche->prefix ?? '') . ($souche->suffix ?? '') . $nextNumber;

            \Log::info('Generating numdoc', ['numdoc' => $numdoc, 'last_number' => $souche->last_number, 'retry' => $retryCount]);

            if (!SalesOrder::where('numdoc', $numdoc)->exists()) {
                $order = SalesOrder::create([
                    'customer_id' => $request->customer_id,
                    'order_date' => $request->order_date,
                    'numclient' => $customer->code,
                    'status' => 'validée',
                    'total_ht' => 0,
                    'total_ttc' => 0,
                    'notes' => $request->notes,
                    'numdoc' => $numdoc,
                    'tva_rate' => $tvaRate,
                    'store_id' => $request->store_id ?? 1,
                ]);

                $total = 0;

foreach ($request->lines as $index => $line) {



    // ajoute ca correctif total
                    $line['unit_price_ht']    = (float) str_replace(',', '.', $line['unit_price_ht'] ?? 0);
    $line['ordered_quantity'] = (float) str_replace(',', '.', $line['ordered_quantity'] ?? 0);
    $line['remise']           = (float) str_replace(',', '.', $line['remise'] ?? 0);

// fin correctif total




    $articleCode = $line['article_code'] ?? null;
    $isNewItem = !empty($line['is_new_item']);
    $item = null;

    // === CAS 1 : Nouvel article "Divers" (créé à la volée) ===
    if ($isNewItem) {
        $request->validate([
            "lines.$index.item_name" => 'required|string|max:255',
            "lines.$index.unit_price_ht" => 'required|numeric|min:0',
        ]);

        $code = trim($line['article_code'] ?? 'DIVERS');

        $item = Item::where('code', $code)->first();

        if ($item) {
            if ($this->diversMayOverwrite($item)) $item->update([
                'name' => $line['item_name'],
                'sale_price' => $line['unit_price_ht'],
                'cost_price' => $line['unit_price_ht'],
                'location' => 'Divers',
                'is_active' => 1,
            ]);
        } else {
            $item = Item::create([
                'code' => $code,
                'name' => $line['item_name'],
                'sale_price' => $line['unit_price_ht'],
                'cost_price' => $line['unit_price_ht'],
                'is_active' => 1,
                'store_id' => $request->store_id ?? 1,
                'location' => 'Divers',
            ]);
        }
    }
    // === CAS 2 : Article existant (normal) ===
    else {
        $item = Item::where('code', $articleCode)->first();

        if (!$item) {
            throw ValidationException::withMessages([
                "lines.$index.article_code" => "L'article avec le code '$articleCode' n'existe pas."
            ]);
        }
    }

    // === À partir d'ici, $item est TOUJOURS un objet valide ===
    $remise = $line['remise'] ?? 0;
    $ligne_total = $line['ordered_quantity'] * $line['unit_price_ht'] * (1 - $remise / 100);
    $unit_price_ttc = $line['unit_price_ht'] * (1 - $remise / 100) * (1 + $tvaRate / 100);
    $total_ligne_ttc = $ligne_total * (1 + $tvaRate / 100);
    $total += $ligne_total;

    // Vérification stock uniquement si on valide
    if ($status === 'validée') {
        if ($item->getStockQuantityAttribute() < $line['ordered_quantity']) {
            throw new \Exception("Stock insuffisant pour l'article {$item->code} ({$item->name}).");
        }

        // Déduction du stock (comme dans l'autre fonction)
        $storeId = $order->store_id ?? 1;
        $stock = Stock::firstOrNew([
            'item_id' => $item->id,
            'store_id' => $storeId,
        ]);
        $stock->quantity = ($stock->quantity ?? 0) - $line['ordered_quantity'];
        $stock->save();

        StockMovement::create([
            'item_id' => $item->id,
            'store_id' => $storeId,
            'type' => 'vente',
            'quantity' => -$line['ordered_quantity'],
            'cost_price' => $line['unit_price_ht'] * (1 - $remise / 100),
            'supplier_name' => $customer->name,
            'reason' => 'Livraison directe depuis commande #' . $order->numdoc,
            'reference' => $order->numdoc,
        ]);
    }

    SalesOrderLine::create([
        'sales_order_id' => $order->id,
        'article_code' => $item->code, // maintenant $item est toujours valide
        'ordered_quantity' => $line['ordered_quantity'],
        'unit_price_ht' => $line['unit_price_ht'],
        'unit_price_ttc' => $unit_price_ttc,
        'remise' => $remise,
        'total_ligne_ht' => $ligne_total,
        'total_ligne_ttc' => $total_ligne_ttc,
        // === LES 3 CHAMPS ===
    'supplier_id' => $line['supplier_id'] ?? null,
    'unit_coast' => $line['unit_coast'] ?? $item->cost_price ?? 0,
    'discount_coast' => $line['discount_coast'] ?? 0,
    ]);
}

                $order->update([
                    'total_ht' => $total,
                    'total_ttc' => $total * (1 + $tvaRate / 100),
                ]);

                // Création du BL à partir de la commande
                $this->createDeliveryNoteFromOrder($order, $request);

                $souche->last_number += 1;
                $souche->save();
                \Log::info('Souche updated', ['numdoc' => $numdoc, 'new_last_number' => $souche->last_number]);

                return redirect()->route('delivery_notes.list')
                    ->with('success', 'Commande ' . ($status === 'validée' ? 'validée et bon de livraison créé' : 'créée en brouillon'));
            }

            $souche->last_number += 1;
            $souche->save();
            $retryCount++;
            \Log::warning('Duplicate numdoc detected, retrying', ['numdoc' => $numdoc, 'retry' => $retryCount]);
        }

        \Log::error('Failed to find unique numdoc after retries', ['last_numdoc' => $numdoc, 'retries' => $maxRetries]);
        throw new \Exception('Impossible de générer un numéro de document unique après plusieurs tentatives.');
    });
}










// creer et facturer un BL 
public function storedeliveryandinvoice(Request $request)
{
    // Validation globale (on enlève exists:items,code → gérée plus bas)
    $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'vehicle_id' => 'nullable|exists:vehicles,id',
        'order_date' => 'required|date',
        'lines' => 'required|array|min:1',
        'lines.*.ordered_quantity' => 'required|numeric|min:0.01',
        'lines.*.unit_price_ht' => 'required|numeric|min:0',
        'lines.*.remise' => 'nullable|numeric|min:0|max:100',
    ]);

    return DB::transaction(function () use ($request) {
        $customer = Customer::with('tvaGroup')->findOrFail($request->customer_id);
        $tvaRate = $customer->tvaGroup->rate ?? 0;

        // === GÉNÉRATION NUMÉRO BL ===
        $maxRetries = 3;
        $retryCount = 0;
        $souche = Souche::where('type', 'bon_livraison')->lockForUpdate()->first();
        if (!$souche) {
            \Log::error('Souche bon_livraison manquante');
            throw new \Exception('Souche pour bon de livraison manquante');
        }

        while ($retryCount < $maxRetries) {
            $nextNumber = str_pad($souche->last_number + 1, $souche->number_length, '0', STR_PAD_LEFT);
            $numdoc = ($souche->prefix ?? '') . ($souche->suffix ?? '') . $nextNumber;

            if (!DeliveryNote::where('numdoc', $numdoc)->exists()) {

                // === CRÉATION DU BL ===
                $deliveryNote = DeliveryNote::create([
                    'customer_id' => $request->customer_id,
                    'vehicle_id' => $request->vehicle_id,
                    'delivery_date' => $request->order_date,
                    'numclient' => $customer->code,
                    'status' => 'expédié',
                    'status_livraison' => 'livré',
                    'total_delivered' => 0,
                    'total_ht' => 0,
                    'total_ttc' => 0,
                    'notes' => $request->notes,
                    'numdoc' => $numdoc,
                    'tva_rate' => $tvaRate,
                    'store_id' => $request->store_id ?? 1,
                    'invoiced' => true,
                ]);

                // === INIT DES TOTAUX (comme avant) ===
                $totalDelivered = 0;
                $totalHt = 0;

                // === BOUCLE SUR LES LIGNES ===
                foreach ($request->lines as $index => $line) {

// ajoute ca correctif total
                    $line['unit_price_ht']    = (float) str_replace(',', '.', $line['unit_price_ht'] ?? 0);
    $line['ordered_quantity'] = (float) str_replace(',', '.', $line['ordered_quantity'] ?? 0);
    $line['remise']           = (float) str_replace(',', '.', $line['remise'] ?? 0);

// fin correctif total



                    $articleCode = $line['article_code'] ?? null;
                    $isNewItem = !empty($line['is_new_item']);

                    $item = null;

                    // === SI NOUVEL ARTICLE (divers) ===
                    // === SI NOUVEL ARTICLE (divers) ===
if ($isNewItem) {
    $request->validate([
        "lines.$index.item_name" => 'required|string|max:255',
        "lines.$index.unit_price_ht" => 'required|numeric|min:0',
    ]);

    $code = trim($line['article_code'] ?? 'DIVERS');

    $item = Item::where('code', $code)->first();

    if ($item) {
        if ($this->diversMayOverwrite($item)) $item->update([
            'name' => $line['item_name'],
            'sale_price' => $line['unit_price_ht'],
            'cost_price' => $line['unit_price_ht'],
            'location' => 'Divers',
            'is_active' => 1,
        ]);
    } else {
        $item = Item::create([
            'code' => $code,
            'name' => $line['item_name'],
            'sale_price' => $line['unit_price_ht'],
            'cost_price' => $line['unit_price_ht'],
            'is_active' => 1,
            'store_id' => $request->store_id ?? 1,
            'location' => 'Divers',
        ]);
    }

    $line['article_code'] = $item->code;
} else {
    $item = Item::where('code', $articleCode)->first();
    if (!$item) {
        throw new \Exception("Article {$articleCode} introuvable.");
    }
}

                    // === CALCULS (identiques à l’ancienne version) ===
                    $remise = $line['remise'] ?? 0;
                    $total_ligne_ht = $line['ordered_quantity'] * $line['unit_price_ht'] * (1 - $remise / 100);
                    $unit_price_ttc = $line['unit_price_ht'] * (1 - $remise / 100) * (1 + $tvaRate / 100);
                    $total_ligne_ttc = $total_ligne_ht * (1 + $tvaRate / 100);

                    // === CRÉATION DE LA LIGNE BL ===
                    DeliveryNoteLine::create([
                        'delivery_note_id' => $deliveryNote->id,
                        'article_code' => $item->code,
                        'delivered_quantity' => $line['ordered_quantity'],
                        'unit_price_ht' => $line['unit_price_ht'],
                        'unit_price_ttc' => $unit_price_ttc,
                        'remise' => $remise,
                        'total_ligne_ht' => $total_ligne_ht,
                        'total_ligne_ttc' => $total_ligne_ttc,
                        // === ENREGISTREMENT DES 3 NOUVEAUX CHAMPS ===
    'supplier_id' => $line['supplier_id'] ?? null,
    'unit_coast' => $line['unit_coast'] ?? $item->cost_price ?? 0,
    'discount_coast' => $line['discount_coast'] ?? 0,
                    ]);

                    // === MISE À JOUR DES TOTAUX ===
                    $totalDelivered += $line['ordered_quantity'];
                    $totalHt += $total_ligne_ht;

                    // === GESTION STOCK (identique) ===
                    $storeId = $deliveryNote->store_id ?? 1;
                    $stock = Stock::firstOrNew([
                        'item_id' => $item->id,
                        'store_id' => $storeId,
                    ]);
                    $stock->quantity = ($stock->quantity ?? 0) - $line['ordered_quantity'];
                    $stock->save();

                    $cost_price = $line['unit_price_ht'] * (1 - $remise / 100);
                    StockMovement::create([
                        'item_id' => $item->id,
                        'store_id' => $storeId,
                        'type' => 'vente',
                        'quantity' => -$line['ordered_quantity'],
                        'cost_price' => $cost_price,
                        'supplier_name' => $customer->name,
                        'reason' => 'Validation bon de livraison #' . $deliveryNote->numdoc,
                        'reference' => $deliveryNote->numdoc,
                    ]);
                }

                // === MISE À JOUR DU BL ===
                $deliveryNote->update([
                    'total_delivered' => $totalDelivered,
                    'total_ht' => $totalHt,
                    'total_ttc' => $totalHt * (1 + $tvaRate / 100),
                    'invoiced' => true,
                ]);

                // === CRÉATION FACTURE (identique) ===
                $soucheInvoice = Souche::where('type', 'facture_vente')->lockForUpdate()->first();
                if (!$soucheInvoice) {
                    throw new \Exception('Souche facture vente manquante.');
                }

                $nextNumberInvoice = str_pad($soucheInvoice->last_number + 1, $soucheInvoice->number_length, '0', STR_PAD_LEFT);
                $numdocInvoice = ($soucheInvoice->prefix ?? '') . ($soucheInvoice->suffix ?? '') . $nextNumberInvoice;

                $dueDate = $customer->paymentTerm
                    ? Carbon::parse($request->order_date)->addDays($customer->paymentTerm->days)
                    : null;

                $invoice = Invoice::create([
                    'numdoc' => $numdocInvoice,
                    'type' => 'direct',
                    'numclient' => $customer->code,
                    'customer_id' => $customer->id,
                    'vehicle_id' => $request->vehicle_id,
                    'invoice_date' => $request->order_date,
                    'due_date' => $dueDate,
                    'status' => 'validée',
                    'paid' => false,
                    'total_ht' => $totalHt,
                    'total_ttc' => $totalHt * (1 + $tvaRate / 100),
                    'tva_rate' => $tvaRate,
                    'notes' => $request->notes,
                ]);

                foreach ($deliveryNote->lines as $line) {
                    InvoiceLine::create([
                        'invoice_id' => $invoice->id,
                        'delivery_note_id' => $deliveryNote->id,
                        'article_code' => $line->article_code,
                        'quantity' => $line->delivered_quantity,
                        'unit_price_ht' => $line->unit_price_ht,
                        'remise' => $line->remise ?? 0,
                        'total_ligne_ht' => $line->total_ligne_ht,
                        'total_ligne_ttc' => $line->total_ligne_ttc,
                    ]);
                }

                // === MISE À JOUR SOLDE CLIENT ===
                $totalTtc = $totalHt * (1 + $tvaRate / 100);
                $customer->solde = ($customer->solde ?? 0) + $totalTtc;
                $customer->save();

                \Log::info('Customer balance updated', [
                    'customer_id' => $customer->id,
                    'invoice_id' => $invoice->id,
                    'numdoc' => $numdocInvoice,
                    'amount_added' => $totalTtc,
                    'new_balance' => $customer->solde,
                ]);

                // === FINALISATION ===
                $deliveryNote->update(['invoiced' => true]);
                $invoice->deliveryNotes()->attach($deliveryNote->id);

                $souche->last_number += 1;
                $souche->save();
                $soucheInvoice->last_number += 1;
                $soucheInvoice->save();

                return redirect("/salesinvoices")
                    ->with('success', 'Bon de livraison validé et facture créée avec succès. Facture n°' . $invoice->numdoc);
            }

            $souche->last_number += 1;
            $souche->save();
            $retryCount++;
        }

        throw new \Exception('Impossible de générer un numéro de document unique.');
    });
}
// fin creer et facturer un BL








    /**
     * Edit a sales order.
     */
    /**
 * Edit a sales order (devis / bon de livraison).
 */
public function edit($id)
{
    $order = SalesOrder::with('lines', 'customer')->findOrFail($id);

    // Liste des clients (avec leur groupe TVA)
    $customers = Customer::with('tvaGroup')->get();

    // Pour le JS côté front (tvaRates par client) – même si peu utilisé en edit, on le garde pour cohérence
    $tvaRates = $customers->mapWithKeys(fn($c) => [$c->id => $c->tvaGroup->rate ?? 0])->toJson();

    // === NOUVEAU : Fournisseurs pour le Select2 dans les lignes (prix achat + fournisseur) ===
    $suppliers = Supplier::where('has_b2b', true) // ou 'has_b2b' selon ton besoin
                        ->orderBy('name')
                        ->get(['id', 'name', 'code']);

    $suppliersForSelect2 = $suppliers->map(function ($s) {
        return [
            'id'   => $s->id,
            'text' => $s->name . ($s->code ? ' (' . $s->code . ')' : ''),
        ];
    })->toArray();

    // === NOUVEAU : Marques TECDOC pour le modal d'ajout rapide véhicule ===
    // Si tu as déjà une méthode privée ou un service pour ça, utilise-la
    // Sinon, voici un exemple simple (à adapter selon ton implémentation TecDoc)
    $brands = $this->getTecdocBrands();

    // Alternative si tu as une méthode dédiée (recommandé)
    // $brands = $this->getTecdocBrands();

    return view('sales.edit', compact(
        'order',
        'customers',
        'tvaRates',
        'suppliersForSelect2',
        'brands' // ← indispensable pour le modal "Nouveau (TECDOC)"
    ));
}

    /**
     * Update a sales order.
     */
   /**
 * Update a sales order.
 */

   /**
 * Update a sales order.
 */

public function update(Request $request, $numdoc)
{
    $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'vehicle_id' => 'nullable|exists:vehicles,id',
        'order_date' => 'required|date',
        'lines' => 'required|array',
        'lines.*.ordered_quantity' => 'required|numeric|min:0.01',
        'lines.*.unit_price_ht' => 'required|numeric|min:0',
        'lines.*.remise' => 'nullable|numeric|min:0|max:100',
    ]);

    return DB::transaction(function () use ($request, $numdoc) {
        $customer = Customer::with('tvaGroup')->findOrFail($request->customer_id);
        $tvaRate = $customer->tvaGroup->rate ?? 0;

        $order = SalesOrder::where('numdoc', $numdoc)->lockForUpdate()->firstOrFail();

        // Garde-fou : « valider » sur une commande qui a déjà un BL referait sortir le stock une 2e fois.
        // Le reliquat d'une commande partiellement livrée se génère depuis la liste (bouton « Expédier le reste »).
        if (in_array($request->input('action'), ['validate', 'validate_and_invoice'], true)
            && (DeliveryNote::where('sales_order_id', $order->id)->where('status', '<>', 'annulé')->exists() || \App\Services\SalesOrderShipment::onGroupedBl($order->id, true))) {
            return redirect()->back()->withInput()->with('error',
                "Cette commande a déjà un bon de livraison. Pour expédier le reste, utilisez le bouton « Expédier le reste » dans la liste des commandes : cela évite de faire sortir deux fois le même stock.");
        }

        // Mise à jour des champs principaux de la commande
        $order->update([
            'customer_id' => $request->customer_id,
            'numclient' => $customer->code,
            'order_date' => $request->order_date,
            'notes' => $request->notes,
            'vehicle_id' => $request->vehicle_id,
            'tva_rate' => $tvaRate,
        ]);

        // Suppression et recréation des lignes
        $order->lines()->delete();
        $total = 0;

        foreach ($request->lines as $index => $line) {
            $line['unit_price_ht'] = (float) str_replace(',', '.', $line['unit_price_ht'] ?? 0);
            $line['ordered_quantity'] = (float) str_replace(',', '.', $line['ordered_quantity'] ?? 0);
            $line['remise'] = (float) str_replace(',', '.', $line['remise'] ?? 0);

            $articleCode = $line['article_code'] ?? null;
            $isNewItem = !empty($line['is_new_item']);
            $item = null;

            if ($isNewItem) {
                $request->validate(["lines.$index.item_name" => 'required|string|max:255']);
                $code = trim($articleCode ?? 'DIVERS');
                $item = Item::firstOrCreate(['code' => $code], [
                    'name' => $line['item_name'],
                    'sale_price' => $line['unit_price_ht'],
                    'cost_price' => $line['unit_price_ht'],
                    'location' => 'Divers',
                    'is_active' => 1,
                    'store_id' => $order->store_id ?? 1,
                ]);
                if ($item->wasRecentlyCreated === false && $this->diversMayOverwrite($item)) {
                    $item->update([
                        'name' => $line['item_name'],
                        'sale_price' => $line['unit_price_ht'],
                        'cost_price' => $line['unit_price_ht'],
                    ]);
                }
                $line['article_code'] = $item->code;
            } else {
                $item = Item::where('code', $articleCode)->firstOrFail();
            }

            $remise = $line['remise'] ?? 0;
            $ligne_total = $line['ordered_quantity'] * $line['unit_price_ht'] * (1 - $remise / 100);
            $total += $ligne_total;

            SalesOrderLine::create([
                'sales_order_id' => $order->id,
                'article_code' => $item->code,
                'ordered_quantity' => $line['ordered_quantity'],
                'unit_price_ht' => $line['unit_price_ht'],
                'unit_price_ttc' => $line['unit_price_ht'] * (1 - $remise / 100) * (1 + $tvaRate / 100),
                'remise' => $remise,
                'total_ligne_ht' => $ligne_total,
                'total_ligne_ttc' => $ligne_total * (1 + $tvaRate / 100),
                'supplier_id' => $line['supplier_id'] ?? null,
                'unit_coast' => $line['unit_coast'] ?? $item->cost_price ?? 0,
                'discount_coast' => $line['discount_coast'] ?? 0,
            ]);
        }

        $order->update([
            'total_ht' => $total,
            'total_ttc' => $total * (1 + $tvaRate / 100),
        ]);

        // === CAS OÙ ON VALIDE (avec ou sans facturation) ===
        if (in_array($request->input('action'), ['validate', 'validate_and_invoice'])) {
            $order->update(['status' => 'validée']);

            // Récupération ou création du BL (exactement comme avant)
            $deliveryNote = $order->deliveryNote;

            if (!$deliveryNote) {
                // Création d'un nouveau BL si inexistant
                $soucheBl = Souche::where('type', 'bon_livraison')->lockForUpdate()->firstOrFail();
                $nextNumber = str_pad($soucheBl->last_number + 1, $soucheBl->number_length, '0', STR_PAD_LEFT);
                $numdocBl = ($soucheBl->prefix ?? '') . ($soucheBl->suffix ?? '') . $nextNumber;

                $deliveryNote = DeliveryNote::create([
                    'sales_order_id' => $order->id,
                    'customer_id' => $order->customer_id,
                    'vehicle_id' => $order->vehicle_id,
                    'delivery_date' => $request->order_date,
                    'status' => 'expédié',
                    'numclient' => $customer->code,
                    'notes' => $request->notes,
                    'numdoc' => $numdocBl,
                    'tva_rate' => $tvaRate,
                    'store_id' => $order->store_id ?? 1,
                    'total_delivered' => 0,
                    'total_ht' => 0,
                    'total_ttc' => 0,
                ]);
                $soucheBl->increment('last_number');
            } else {
                // Mise à jour du BL existant
                $deliveryNote->update([
                    'customer_id' => $order->customer_id,
                    'vehicle_id' => $order->vehicle_id,
                    'delivery_date' => $request->order_date,
                    'numclient' => $customer->code,
                    'notes' => $request->notes,
                    'tva_rate' => $tvaRate,
                ]);
                $deliveryNote->lines()->delete();
            }

            // Recréation des lignes du BL + sortie stock
            $totalDelivered = 0;
            $totalHt = 0;

            foreach ($order->lines as $line) {
                $item = Item::where('code', $line->article_code)->first();

                $total_ligne_ht = $line->total_ligne_ht;
                $totalHt += $total_ligne_ht;
                $totalDelivered += $line->ordered_quantity;

                DeliveryNoteLine::create([
                    'delivery_note_id' => $deliveryNote->id,
                    'article_code' => $line->article_code,
                    'delivered_quantity' => $line->ordered_quantity,
                    'unit_price_ht' => $line->unit_price_ht,
                    'unit_price_ttc' => $line->unit_price_ttc,
                    'remise' => $line->remise,
                    'total_ligne_ht' => $line->total_ligne_ht,
                    'total_ligne_ttc' => $line->total_ligne_ttc,
                    'supplier_id' => $line->supplier_id,
                    'unit_coast' => $line->unit_coast,
                    'discount_coast' => $line->discount_coast,
                ]);

                if ($item) {
                    $storeId = $order->store_id ?? 1;
                    $stock = Stock::firstOrNew(['item_id' => $item->id, 'store_id' => $storeId]);
                    $stock->quantity = ($stock->quantity ?? 0) - $line->ordered_quantity;
                    $stock->save();

                    StockMovement::create([
                        'item_id' => $item->id,
                        'store_id' => $storeId,
                        'type' => 'vente',
                        'quantity' => -$line->ordered_quantity,
                        'cost_price' => $line->unit_price_ht * (1 - ($line->remise ?? 0) / 100),
                        'supplier_name' => $customer->name,
                        'reason' => 'Validation commande #' . $order->numdoc,
                        'reference' => $order->numdoc,
                    ]);
                }
            }

            $deliveryNote->update([
                'total_delivered' => $totalDelivered,
                'total_ht' => $totalHt,
                'total_ttc' => $totalHt * (1 + $tvaRate / 100),
            ]);

            // === SI validate_and_invoice → on crée la facture maintenant ===
            if ($request->input('action') === 'validate_and_invoice') {
                $invoice = $this->createInvoiceFromDeliveryNote($deliveryNote, $request);

                return redirect()->route('salesinvoices.index') // ou ta route des factures
                    ->with('success', 'Commande mise à jour, validée et facturée avec succès ! Facture n° ' . $invoice->numdoc);
            }

            // Sinon : juste validation classique
            return redirect()->route('delivery_notes.list')
                ->with('success', 'Commande mise à jour et validée avec succès (Bon de livraison généré).');
        }

        
        
                // Cas simple : sauvegarde brouillon
        if (Str::startsWith($order->numdoc, 'D')) {
            return redirect()->route('sales.devislist')
                ->with('success', 'Devis mis à jour avec succès.');
        }

        return redirect()->route('sales.list')
            ->with('success', 'Commande mise à jour avec succès.');

    });
}






// essai perso 
/**
 * Crée une facture à partir d'un DeliveryNote existant
 * Utilisé lors de la validation + facturation directe (depuis update ou ailleurs)
 */
private function createInvoiceFromDeliveryNote(DeliveryNote $deliveryNote, Request $request)
{
    return DB::transaction(function () use ($deliveryNote, $request) {
        if ($deliveryNote->invoiced) {
            throw new \Exception('Ce bon de livraison est déjà facturé.');
        }

        $customer = $deliveryNote->customer;
        if (!$customer) {
            throw new \Exception('Client introuvable sur le bon de livraison.');
        }

        $tvaRate = $deliveryNote->tva_rate ?? 0;

        // Date de facture : on prend celle du BL ou celle fournie (optionnel)
        $invoiceDate = $request->input('invoice_date', $deliveryNote->delivery_date ?? now());

        $dueDate = $customer->paymentTerm
            ? Carbon::parse($invoiceDate)->addDays($customer->paymentTerm->days)
            : null;

        // Génération du numéro de facture
        $souche = Souche::where('type', 'facture_vente')->lockForUpdate()->firstOrFail();
        $nextNumber = str_pad($souche->last_number + 1, $souche->number_length, '0', STR_PAD_LEFT);
        $numdocInvoice = ($souche->prefix ?? '') . ($souche->suffix ?? '') . $nextNumber;

        // Création de la facture
        $invoice = Invoice::create([
            'numdoc' => $numdocInvoice,
            'type' => 'direct',
            'numclient' => $customer->code,
            'customer_id' => $customer->id,
            'vehicle_id' => $deliveryNote->vehicle_id,
            'invoice_date' => $invoiceDate,
            'due_date' => $dueDate,
            'status' => 'validée',
            'paid' => false,
            'total_ht' => $deliveryNote->total_ht,
            'total_ttc' => $deliveryNote->total_ttc,
            'tva_rate' => $tvaRate,
            'notes' => $request->notes ?? $deliveryNote->notes,
        ]);

        // Copie des lignes du BL vers la facture
        foreach ($deliveryNote->lines as $line) {
            InvoiceLine::create([
                'invoice_id' => $invoice->id,
                'delivery_note_id' => $deliveryNote->id,
                'article_code' => $line->article_code,
                'quantity' => $line->delivered_quantity,
                'unit_price_ht' => $line->unit_price_ht,
                'remise' => $line->remise ?? 0,
                'total_ligne_ht' => $line->total_ligne_ht,
                'total_ligne_ttc' => $line->total_ligne_ttc,
            ]);
        }

        // Mise à jour du solde client
        $customer->increment('solde', $deliveryNote->total_ttc);

        // Marquer le BL comme facturé + statut expédié
        $deliveryNote->update([
            'invoiced' => true,
            'status' => 'expédié',
            'status_livraison' => 'livré',
        ]);

        // Relation many-to-many
        $invoice->deliveryNotes()->attach($deliveryNote->id);

        // Incrémenter la souche
        $souche->increment('last_number');

        return $invoice;
    });
}

// fin essai perso 






    /**
     * Validate a sales order and create delivery note.
     */
  /**
 * Validate a sales order and create delivery note.
 */
// ═════════════════════════════════════════════════════════════════════════════════════════════
    //  Validation d'une commande : aperçu → BL seul / BL + facture (livraisons partielles gérées)
    // ═════════════════════════════════════════════════════════════════════════════════════════════

    /** Numéro indicatif du prochain document d'une souche (sans la consommer). */
    private function peekNumdoc($type)
    {
        $s = Souche::where('type', $type)->first();
        if (!$s) return null;
        return ($s->prefix ?? '') . ($s->suffix ?? '') . str_pad($s->last_number + 1, $s->number_length, '0', STR_PAD_LEFT);
    }

    /**
     * Données de la fenêtre « Valider la commande » : lignes avec commandé / déjà expédié / reste, stock, marge,
     * situation du client. Rien n'est modifié.
     */
    public function validationPreview(SalesOrderShipment $svc, $id)
    {
        $order = SalesOrder::with(['customer.tvaGroup', 'customer.paymentTerm', 'lines.item', 'deliveryNotes.lines', 'vehicle'])->findOrFail($id);
        $customer = $order->customer;
        $sum = $svc->summary($order);

        // Stock de chaque article dans CHAQUE magasin (les ajustements de stock s'enregistrent dans le magasin choisi,
        // qui n'est pas forcément celui enregistré sur la commande) + magasin de sortie proposé.
        $itemIds = $order->lines->map(function ($l) { return optional($l->item)->id; })->filter()->unique()->values()->all();
        $needByItem = [];
        foreach ($order->lines as $l) {
            $rem = $sum['lines'][$l->id]['remaining'];
            if ($l->item && $rem > 0) $needByItem[$l->item->id] = (isset($needByItem[$l->item->id]) ? $needByItem[$l->item->id] : 0) + $rem;
        }
        $stockMap = $this->stockByStore($itemIds);
        $storeId = $this->pickExitStore($order, $needByItem, $stockMap);
        $storesList = Store::orderBy('id')->get(['id', 'name'])->map(function ($st) { return ['id' => $st->id, 'name' => $st->name]; })->all();

        $tva = (float) ($order->tva_rate !== null ? $order->tva_rate : optional(optional($customer)->tvaGroup)->rate);
        $lines = [];
        foreach ($order->lines->sortBy('id') as $l) {
            $s = $sum['lines'][$l->id];
            $item = $l->item;
            $remise = (float) ($l->remise ?? 0);
            $net = (float) $l->unit_price_ht * (1 - $remise / 100);
            $cost = (float) ($l->unit_coast !== null ? $l->unit_coast : ($item ? $item->cost_price : 0)) * (1 - (float) ($l->discount_coast ?? 0) / 100);
            $lines[] = [
                'id' => $l->id, 'code' => $l->article_code, 'name' => $item ? $item->name : '',
                'ordered' => $s['ordered'], 'shipped' => $s['shipped'], 'remaining' => $s['remaining'],
                'unit_ht' => round((float) $l->unit_price_ht, 4), 'remise' => $remise, 'net_ht' => round($net, 4),
                'stock' => $item ? (float) (isset($stockMap[$item->id][$storeId]) ? $stockMap[$item->id][$storeId] : 0) : null,
                'stocks' => $item ? (object) array_map('floatval', isset($stockMap[$item->id]) ? $stockMap[$item->id] : []) : (object) [],
                'loss' => ($cost > 0 && $net > 0 && $net < $cost),
            ];
        }

        $term = optional(optional($customer)->paymentTerm);
        $bls = [];
        foreach ($sum['bls'] as $b) {
            $bls[] = ['numdoc' => $b->numdoc, 'status' => $b->status, 'invoiced' => (bool) $b->invoiced, 'total_ttc' => (float) $b->total_ttc];
        }

        return response()->json([
            'ok' => true,
            'store_id' => $storeId,
            'stores' => $storesList,
            'order' => [
                'id' => $order->id, 'numdoc' => $order->numdoc, 'status' => $order->status,
                'date' => $order->order_date ? Carbon::parse($order->order_date)->format('d/m/Y') : null,
                'vehicle' => $order->vehicle ? trim($order->vehicle->license_plate . ' ' . $order->vehicle->brand_name . ' ' . $order->vehicle->model_name) : null,
                'notes' => $order->notes,
            ],
            'customer' => $customer ? [
                'name' => $customer->name, 'code' => $customer->code,
                'solde' => (float) $customer->solde, 'plafond' => (float) $customer->plafond,
                'blocked' => (bool) $customer->blocked, 'particulier' => $customer->type === 'particulier',
                'term_days' => $term ? (int) $term->days : null,
            ] : null,
            'tva_rate' => $tva,
            'lines' => $lines,
            'state' => $sum['state'], 'shipped' => $sum['shipped'], 'ordered' => $sum['ordered'], 'remaining' => $sum['remaining'],
            'bls' => $bls,
            'next_bl' => $this->peekNumdoc('bon_livraison'),
            'next_invoice' => $this->peekNumdoc('facture_vente'),
            'today' => now()->toDateString(),
        ]);
    }

    /**
     * Génère un BL (quantités choisies, par défaut tout le reste à expédier) et, si demandé, la facture correspondante.
     * Verrouillage : on recalcule le reste à expédier sous verrou de la commande → impossible d'expédier deux fois la
     * même quantité (double clic, deux onglets), mais une commande déjà partiellement livrée reste expédiable.
     */
    /** [item_id => [store_id => quantité]] */
    private function stockByStore(array $itemIds)
    {
        $map = [];
        if (!$itemIds) return $map;
        foreach (DB::table('stocks')->whereIn('item_id', $itemIds)->get(['item_id', 'store_id', 'quantity']) as $r) {
            $map[$r->item_id][$r->store_id] = (float) $r->quantity;
        }
        return $map;
    }

    /**
     * Magasin de sortie : celui de la commande s'il couvre le mieux les quantités à expédier, sinon le magasin
     * qui en couvre le plus (à égalité, celui de la commande, puis le plus petit numéro).
     */
    private function pickExitStore(SalesOrder $order, array $needByItem, array $stockMap)
    {
        $orderStore = $order->store_id ?: 1;
        $ids = Store::orderBy('id')->pluck('id')->all();
        if (!$needByItem || count($ids) < 2) return $orderStore;
        $best = $orderStore; $bestScore = -1; $bestQty = -1;
        $candidates = array_values(array_unique(array_merge([$orderStore], $ids)));
        foreach ($candidates as $sid) {
            $score = 0; $qty = 0;
            foreach ($needByItem as $itemId => $need) {
                $have = isset($stockMap[$itemId][$sid]) ? $stockMap[$itemId][$sid] : 0;
                if ($have >= $need - 0.0005) $score++;
                $qty += max(0, min($have, $need));
            }
            if ($score > $bestScore || ($score === $bestScore && $qty > $bestQty + 0.0005)) { $best = $sid; $bestScore = $score; $bestQty = $qty; }
        }
        return $best;
    }

    private function shipOrder($id, $mode, array $qtyByLine, Request $request)
    {
        $svc = app(SalesOrderShipment::class);

        return DB::transaction(function () use ($id, $mode, $qtyByLine, $request, $svc) {
            $order = SalesOrder::lockForUpdate()->findOrFail($id);
            $order->load('lines', 'customer.tvaGroup', 'deliveryNotes.lines');

            if (!in_array($order->status, ['brouillon', 'Devis', 'validée'], true)) {
                throw new \DomainException('Cette commande ne peut pas être expédiée (statut : ' . $order->status . ').');
            }
            $customer = $order->customer;
            if (!$customer) throw new \DomainException('Client introuvable sur cette commande.');
            if ($customer->type === 'particulier' && $mode === 'bl') {
                throw new \DomainException('Un particulier ne peut pas avoir de bon de livraison seul : choisissez « BL + facture ».');
            }

            $sum = $svc->summary($order);
            $toShip = [];
            foreach ($order->lines as $l) {
                $rem = $sum['lines'][$l->id]['remaining'];
                if ($rem <= 0) continue;
                $q = array_key_exists($l->id, $qtyByLine) ? round((float) $qtyByLine[$l->id], 3) : $rem;
                if ($q < 0) throw new \DomainException('Quantité négative sur la ligne ' . $l->article_code . '.');
                if ($q > $rem + 0.0005) {
                    throw new \DomainException('Ligne ' . $l->article_code . ' : ' . $q . ' à expédier mais il ne reste que ' . $rem . '. La commande a peut-être été modifiée ou expédiée entre-temps : rouvrez la fenêtre.');
                }
                if ($q > 0) $toShip[$l->id] = $q;
            }
            if (!$toShip) throw new \DomainException('Rien à expédier : toutes les quantités de cette commande sont déjà livrées.');

            $souche = Souche::where('type', 'bon_livraison')->lockForUpdate()->first();
            if (!$souche) throw new \DomainException('Souche « bon de livraison » manquante (Paramètres > Souches).');
            $numdocBl = ($souche->prefix ?? '') . ($souche->suffix ?? '') . str_pad($souche->last_number + 1, $souche->number_length, '0', STR_PAD_LEFT);
            $tvaRate = (float) ($order->tva_rate !== null ? $order->tva_rate : optional($customer->tvaGroup)->rate);
            // magasin de sortie : celui choisi dans la fenêtre, sinon celui qui a le stock (voir pickExitStore)
            $storeId = (int) $request->input('store_id');
            if ($storeId && !Store::whereKey($storeId)->exists()) throw new \DomainException('Magasin de sortie introuvable.');
            if (!$storeId) {
                $needByItem = [];
                foreach ($order->lines as $l) {
                    if (!isset($toShip[$l->id])) continue;
                    $it = Item::where('code', $l->article_code)->first();
                    if ($it) $needByItem[$it->id] = (isset($needByItem[$it->id]) ? $needByItem[$it->id] : 0) + $toShip[$l->id];
                }
                $storeId = $this->pickExitStore($order, $needByItem, $this->stockByStore(array_keys($needByItem)));
            }
            // première expédition : la commande reprend le magasin de sortie (les retours remettront le stock au bon endroit)
            if ($storeId != ($order->store_id ?: 1) && $order->deliveryNotes->isEmpty()) $order->update(['store_id' => $storeId]);

            $bl = DeliveryNote::create([
                'sales_order_id' => $order->id, 'numclient' => $order->numclient ?: $customer->code, 'vehicle_id' => $order->vehicle_id,
                'delivery_date' => now(), 'status' => 'expédié', 'total_delivered' => 0, 'total_ht' => 0, 'total_ttc' => 0,
                'tva_rate' => $tvaRate, 'numdoc' => $numdocBl, 'notes' => $order->notes,
            ]);

            $totalQty = 0; $totalHt = 0;
            foreach ($order->lines as $l) {
                if (!isset($toShip[$l->id])) continue;
                $q = $toShip[$l->id];
                $item = Item::where('code', $l->article_code)->first();
                $remise = (float) ($l->remise ?? 0);
                $net = (float) $l->unit_price_ht * (1 - $remise / 100);
                $lineHt = $q * $net;

                DeliveryNoteLine::create([
                    'delivery_note_id' => $bl->id, 'article_code' => $l->article_code, 'delivered_quantity' => $q,
                    'unit_price_ht' => $l->unit_price_ht, 'unit_price_ttc' => $net * (1 + $tvaRate / 100), 'remise' => $remise,
                    'total_ligne_ht' => $lineHt, 'total_ligne_ttc' => $lineHt * (1 + $tvaRate / 100),
                    'supplier_id' => $l->supplier_id,
                    'unit_coast' => $l->unit_coast !== null ? $l->unit_coast : ($item ? ($item->cost_price ?? 0) : 0),
                    'discount_coast' => $l->discount_coast ?? 0,
                ]);
                $totalQty += $q; $totalHt += $lineHt;

                if ($item) {
                    $stock = Stock::firstOrNew(['item_id' => $item->id, 'store_id' => $storeId]);
                    $stock->quantity = ($stock->quantity ?? 0) - $q;
                    $stock->save();
                    StockMovement::create([
                        'item_id' => $item->id, 'store_id' => $storeId, 'type' => 'vente', 'quantity' => -$q, 'cost_price' => $net,
                        'supplier_name' => $customer->name, 'reason' => 'Validation commande vente #' . $order->numdoc . ' (BL ' . $numdocBl . ')',
                        'reference' => $order->numdoc,
                    ]);
                }
            }

            $bl->update(['total_delivered' => $totalQty, 'total_ht' => $totalHt, 'total_ttc' => $totalHt * (1 + $tvaRate / 100)]);
            if ($order->status !== 'validée') $order->update(['status' => 'validée']);
            $souche->last_number += 1;
            $souche->save();

            $invoice = null;
            if ($mode === 'bl_invoice') {
                $invoice = $this->createInvoiceFromDeliveryNote($bl->fresh('lines'), $request);
            }

            return ['bl' => $bl, 'invoice' => $invoice];
        });
    }

    /** Appelé par la fenêtre de validation (AJAX). */
    public function generateDocuments(Request $request, $id)
    {
        $data = $request->validate([
            'mode' => 'required|in:bl,bl_invoice',
            'qty' => 'nullable|array',
            'qty.*' => 'nullable|numeric|min:0',
            'invoice_date' => 'nullable|date',
            'store_id' => 'nullable|integer|exists:stores,id',
        ]);
        try {
            $r = $this->shipOrder($id, $data['mode'], isset($data['qty']) ? $data['qty'] : [], $request);
        } catch (\DomainException $e) {
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::channel('single')->error('sales generate failed', ['order' => $id, 'e' => $e->getMessage()]);
            return response()->json(['ok' => false, 'message' => 'Erreur technique : ' . $e->getMessage()], 500);
        }
        $bl = $r['bl']; $inv = $r['invoice'];
        return response()->json([
            'ok' => true,
            'bl' => ['id' => $bl->id, 'numdoc' => $bl->numdoc, 'print' => route('delivery_notes.print_single', $bl->id), 'total_ttc' => (float) $bl->total_ttc],
            'invoice' => $inv ? ['id' => $inv->id, 'numdoc' => $inv->numdoc, 'print' => route('salesinvoices.print', $inv->id)] : null,
            'message' => $inv ? 'Bon de livraison ' . $bl->numdoc . ' et facture ' . $inv->numdoc . ' générés.' : 'Bon de livraison ' . $bl->numdoc . ' généré.',
        ]);
    }

    /** Ancienne route « Générer BL » (devislist, liens existants) : même logique protégée, BL seul sur tout le reste à expédier. */
    public function validateOrder(Request $request, $id)
    {
        try {
            $r = $this->shipOrder($id, 'bl', [], $request);
        } catch (\DomainException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
        return redirect()->back()->with('success', 'Commande validée : bon de livraison ' . $r['bl']->numdoc . ' créé.');
    }

    /**
     * Suppression DÉFINITIVE d'une commande en brouillon (aucun BL, aucune facture, non liée à un devis portail).
     * Une commande venant du portail repasse « à créer dans l'ERP » côté portail (le vendeur peut la recréer ou la refuser).
     */
    public function destroyDraft($id)
    {
        try {
            $info = DB::transaction(function () use ($id) {
                $order = SalesOrder::lockForUpdate()->with('customer')->findOrFail($id);
                if ($order->status !== 'brouillon') {
                    throw new \DomainException('Seule une commande en brouillon peut être supprimée (statut actuel : ' . $order->status . ').');
                }
                if (DeliveryNote::where('sales_order_id', $order->id)->exists() || \App\Services\SalesOrderShipment::onGroupedBl($order->id)) {
                    throw new \DomainException('Cette commande a déjà un bon de livraison (même annulé) : elle ne peut plus être supprimée.');
                }
                if (\Illuminate\Support\Facades\Schema::hasTable('portal_quotes') && DB::table('portal_quotes')->where('sales_order_id', $order->id)->exists()) {
                    throw new \DomainException('Cette commande est liée à un devis du portail client : traitez-la depuis « Devis portail ».');
                }
                if (\Illuminate\Support\Facades\Schema::hasTable('portal_orders')) {
                    DB::table('portal_orders')->where('erp_document_id', $order->id)->update([
                        'erp_document_id' => null, 'erp_numdoc' => null, 'erp_document_type' => null,
                        'erp_error' => 'La commande vente ' . $order->numdoc . ' a été supprimée dans l\'ERP : utilisez « Réessayer » pour la recréer ou refusez la commande.',
                    ]);
                }
                $info = [
                    'numdoc' => $order->numdoc, 'customer' => optional($order->customer)->name, 'total_ttc' => (float) $order->total_ttc,
                    'lines' => $order->lines()->count(), 'user' => optional(\Illuminate\Support\Facades\Auth::user())->name,
                ];
                SalesOrderLine::where('sales_order_id', $order->id)->delete();
                $order->delete();
                return $info;
            });
        } catch (\DomainException $e) {
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::channel('single')->error('sales destroy failed', ['order' => $id, 'e' => $e->getMessage()]);
            return response()->json(['ok' => false, 'message' => 'Suppression impossible : ' . $e->getMessage()], 500);
        }
        \Illuminate\Support\Facades\Log::channel('single')->info('Commande de vente supprimée', $info);
        return response()->json(['ok' => true, 'message' => 'Commande ' . $info['numdoc'] . ' supprimée.']);
    }


    /**
     * Search sales orders for grouped invoices.
     */
    public function search(Request $request)
    {
        $customerId = $request->input('customer_id');
        $term = $request->input('term');

        $query = SalesOrder::where('status', 'validée')
            ->where('invoiced', 0)
            ->with(['lines.item', 'customer']);

        if ($customerId) {
            $query->where('customer_id', $customerId);
        }
        if ($term) {
            $query->where('numdoc', 'like', '%' . $term . '%');
        }

        $orders = $query->get()->map(function ($order) {
            return [
                'id' => $order->id,
                'numdoc' => $order->numdoc,
                'order_date' => $order->order_date,
                'customer_name' => $order->customer->name,
                'tva_rate' => $order->tva_rate ?? 0,
                'lines' => $order->lines->map(function ($line) {
                    return [
                        'article_code' => $line->article_code,
                        'item_name' => $line->item->name ?? null,
                        'ordered_quantity' => $line->ordered_quantity,
                        'unit_price_ht' => $line->unit_price_ht,
                        'remise' => $line->remise,
                    ];
                })->toArray(),
            ];
        });

        return response()->json($orders->toArray());
    }

    /**
     * Search items by brand, supplier, description, or reference.
     */
    // la fonction qui search les articles dans nouvelle commande
    /**
     * Une ligne « article divers » ne doit jamais écraser le nom ou les prix d'un vrai article du catalogue :
     * seuls CONSIGNE et les articles déjà créés comme « Divers » sont réajustés par la ligne.
     */
    private function diversMayOverwrite($item)
    {
        return strtoupper(trim((string) $item->code)) === 'CONSIGNE' || (string) $item->location === 'Divers';
    }

    public function searchItems(Request $request)
    {
        $query = Item::with(['brand', 'supplier', 'tvaGroup', 'stocks'])
         ->where('is_active', 1);

        if ($request->filled('query')) {
            $searchTerm = $request->query('query');
            $searchTerm = trim((string) $searchTerm);
            if (mb_strlen($searchTerm) < 4) {
                // 1 à 3 caractères : correspondance EXACTE (code ou code-barres) -> index, quelques lignes au plus, aucune explosion de résultats
                $normQ = \App\Services\RefNormalizer::ready() ? \App\Services\RefNormalizer::norm($searchTerm) : '';
                $query->where(function ($q) use ($searchTerm, $normQ) {
                    $q->where('code', $searchTerm)->orWhere('barcode', $searchTerm);
                    if ($normQ !== '') $q->orWhere('code_norm', $normQ);          // « 111 02 » = « 111-02 » : références normalisées
                    \App\Services\RefNormalizer::appel($q, 'ref_appel_norm', $normQ, false);   // références d'appel
                });
            } else {
                $normQ = \App\Services\RefNormalizer::ready() ? \App\Services\RefNormalizer::norm($searchTerm) : '';
                $query->where(function ($q) use ($searchTerm, $normQ) {
                    $q->Where('code', 'like', $searchTerm . '%')   // match "1234."
                      ->orWhere('name', 'like',$searchTerm . '%');
                    if (mb_strlen($normQ) >= 4) { $q->orWhere('code_norm', 'like', $normQ . '%'); \App\Services\RefNormalizer::appel($q, 'ref_appel_norm', $normQ, true); }   // préfixe indexé, sans espaces ni tirets
                });
            }
        }
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->input('brand_id'));
        }
        if ($request->filled('supplier_id')) {
            $query->where('codefournisseur', Supplier::find($request->input('supplier_id'))->code ?? null);
        }

                if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }
        if ($request->filled('subcategory_id')) {
            $query->where('subcategory_id', $request->input('subcategory_id'));
        }

        if ($request->filled('reference')) {
            $query->where('code', 'like', '%' . $request->input('reference') . '%')
                ->orWhere('barcode', 'like', '%' . $request->input('reference') . '%');
        }

        // Fournisseurs indexés par code normalisé (espaces / casse) : sert de secours quand la relation stricte code = code ne trouve rien
        $supMap = [];
        foreach (Supplier::all(['id', 'code', 'name']) as $sp) $supMap[strtoupper(trim((string) $sp->code))] = $sp;
        $items = $query->take(50)->get()->map(function ($item) use ($supMap) {
            $sup = $item->supplier;
            if (!$sup) foreach (['codefournisseur', 'codefournisseur_2', 'codefournisseur_3'] as $cf) {
                $k = strtoupper(trim((string) $item->{$cf}));
                if ($k !== '' && isset($supMap[$k])) { $sup = $supMap[$k]; break; }
            }
            return [
                'code' => $item->code,
                'name' => $item->name,
                'location' => $item->location,
                'description' => $item->description,
                'brand' => $item->brand->name ?? null,
                'supplier' => $sup->name ?? null,
                'supplier_id'   => $sup->id ?? null,
                'stock_quantity' => $item->getStockQuantityAttribute(),
                'cost_price' => $item->cost_price,
                'remise_achat' => $item->remise_achat, // ← AJOUTER ICI
                'sale_price' => $item->sale_price,


                'discount_rate' => $item->discountGroup->discount_rate ?? 0,
            'discount_rate_jobber' => $item->discountGroup->discount_rate_jobber ?? 0,
            'discount_rate_professionnel' => $item->discountGroup->discount_rate_professionnel ?? 0,


                 // 🔹 Nouveaux champs importés depuis GOLDA
            'Poids' => $item->Poids,
            'Hauteur' => $item->Hauteur,
            'Longueur' => $item->Longueur,
            'Largeur' => $item->Largeur,
            'Ref_TecDoc' => $item->Ref_TecDoc,
            'ref_appel' => \App\Services\RefNormalizer::hasAppelCol() ? $item->ref_appel : null,
            'Code_pays' => $item->Code_pays,
            'Code_douane' => $item->Code_douane,
            ];
        });

        return response()->json($items->toArray());
    }

    /**
     * Get item history (stock movements).
     */
    public function itemHistory($itemId)
    {
        $item = Item::with(['stockMovements' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }])->findOrFail($itemId);

        return view('sales.item_history', compact('item'));
    }

    /**
     * Export a single sales order.
     */
public function exportSingle($id)
{
    $order = SalesOrder::with(['customer', 'lines.item'])->findOrFail($id);
    return Excel::download(new SalesOrderExport($order), 'sales_order_' . $order->numdoc . '.xlsx');
}

    /**
     * Print a single sales order.
     */
    public function printSingle($id)
    {
        $order = SalesOrder::with(['customer', 'deliveryNote', 'lines.item', 'customer.tvaGroup'])->findOrFail($id);
        $company = CompanyInformation::first() ?? new CompanyInformation([
            'name' => 'Test Company S.A.R.L',
            'address' => '123 Rue Fictive, Tunis 1000',
            'phone' => '+216 12 345 678',
            'email' => 'contact@testcompany.com',
            'matricule_fiscal' => '1234567ABC000',
            'swift' => 'TESTTNTT',
            'rib' => '123456789012',
            'iban' => 'TN59 1234 5678 9012 3456 7890',
            'logo_path' => 'assets/img/test_logo.png',
        ]);

        $generator = new BarcodeGeneratorPNG();
        $barcode = 'data:image/png;base64,' . base64_encode(
            $generator->getBarcode($order->numdoc, $generator::TYPE_CODE_128)
        );

        $pdf = PDF::loadView('pdf.sales_order', compact('order', 'company', 'barcode'));
        return $pdf->stream("commande_vente_{$order->numdoc}.pdf");
    }





// devis sans ref
     public function printSinglesansref($id)
    {
        $order = SalesOrder::with(['customer', 'deliveryNote', 'lines.item', 'customer.tvaGroup'])->findOrFail($id);
        $company = CompanyInformation::first() ?? new CompanyInformation([
            'name' => 'Test Company S.A.R.L',
            'address' => '123 Rue Fictive, Tunis 1000',
            'phone' => '+216 12 345 678',
            'email' => 'contact@testcompany.com',
            'matricule_fiscal' => '1234567ABC000',
            'swift' => 'TESTTNTT',
            'rib' => '123456789012',
            'iban' => 'TN59 1234 5678 9012 3456 7890',
            'logo_path' => 'assets/img/test_logo.png',
        ]);

        $generator = new BarcodeGeneratorPNG();
        $barcode = 'data:image/png;base64,' . base64_encode(
            $generator->getBarcode($order->numdoc, $generator::TYPE_CODE_128)
        );

        $pdf = PDF::loadView('pdf.devissansref', compact('order', 'company', 'barcode'));
        return $pdf->stream("devis_{$order->numdoc}.pdf");
    }



    

    /**
     * Print a single invoice.
     */
    public function printSingleInvoice($id)
{
    $invoice = SalesInvoice::with([
        'customer', 
        'lines.item',
        'deliveryNotes',                 // Pour afficher numdoc + date
        'salesReturns',                  // Pour afficher numdoc + date des retours
        'payments' => function ($query) {
            $query->orderBy('payment_date', 'asc');
        },
        'payments.paymentMode' // Pour avoir le libellé
    ])->findOrFail($id);

    $company = CompanyInformation::first() ?? new CompanyInformation([
        'name' => 'Test Company S.A.R.L',
        'address' => '123 Rue Fictive, Tunis 1000',
        'phone' => '+216 12 345 678',
        'email' => 'contact@testcompany.com',
        'matricule_fiscal' => '1234567ABC000',
        'swift' => 'TESTTNTT',
        'rib' => '123456789012',
        'iban' => 'TN59 1234 5678 9012 3456 7890',
        'logo_path' => 'assets/img/test_logo.png',
    ]);

    $generator = new BarcodeGeneratorPNG();
    $barcode = 'data:image/png;base64,' . base64_encode(
        $generator->getBarcode($invoice->numdoc, $generator::TYPE_CODE_128)
    );

    $pdf = PDF::loadView('pdf.sales_invoice', compact('invoice', 'company', 'barcode'));
    return $pdf->stream("facture_vente_{$invoice->numdoc}.pdf");
}

    /**
     * Export a single invoice.
     */
    public function exportSingleInvoice($id)
    {
        $invoice = SalesInvoice::with(['customer', 'lines.item'])->findOrFail($id);
        return Excel::download(new SalesInvoiceExport($invoice), "facture_vente_{$invoice->numdoc}.xlsx");
    }










    public function togglePointed($id)
{
    $line = InvoiceLine::findOrFail($id);
    $line->pointed = !$line->pointed;
    $line->save();
    return response()->json(['success' => true, 'pointed' => $line->pointed]);
}











  public function storedevis(Request $request)
{
    // Validation globale sans exists sur items.code
    $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'order_date' => 'required|date',
        'vehicle_id' => 'nullable|exists:vehicles,id',
        'lines' => 'required|array',
        'lines.*.ordered_quantity' => 'required|numeric|min:0.01',
        'lines.*.unit_price_ht' => 'required|numeric|min:0',
        'lines.*.remise' => 'nullable|numeric|min:0|max:100',
    ]);

    return DB::transaction(function () use ($request) {
        $customer = Customer::with('tvaGroup')->findOrFail($request->customer_id);
        $tvaRate = $customer->tvaGroup->rate ?? 0;
        $status = $request->input('action') === 'validate' ? 'validée' : 'Devis';

        $maxRetries = 3;
        $retryCount = 0;

        while ($retryCount < $maxRetries) {
            $souche = Souche::where('type', 'devis')->lockForUpdate()->first();
            if (!$souche) {
                \Log::error('Souche devis manquante');
                throw new \Exception('Souche devis vente manquante');
            }

            $nextNumber = str_pad($souche->last_number + 1, $souche->number_length, '0', STR_PAD_LEFT);
            $numdoc = ($souche->prefix ?? '') . ($souche->suffix ?? '') . $nextNumber;

            \Log::info('Generating numdoc', ['numdoc' => $numdoc, 'last_number' => $souche->last_number, 'retry' => $retryCount]);

            if (!SalesOrder::where('numdoc', $numdoc)->exists()) {
                $order = SalesOrder::create([
                    'customer_id' => $request->customer_id,
                    'order_date' => $request->order_date,
                    'numclient' => $customer->code,
                    'vehicle_id' => $request->vehicle_id,
                    'status' => $status,
                    'total_ht' => 0,
                    'total_ttc' => 0,
                    'notes' => $request->notes,
                    'numdoc' => $numdoc,
                    'tva_rate' => $tvaRate,
                    'store_id' => $request->store_id ?? 1,
                ]);

                $total = 0;

                foreach ($request->lines as $index => $line) {




                    // ajoute ca correctif total
                    $line['unit_price_ht']    = (float) str_replace(',', '.', $line['unit_price_ht'] ?? 0);
    $line['ordered_quantity'] = (float) str_replace(',', '.', $line['ordered_quantity'] ?? 0);
    $line['remise']           = (float) str_replace(',', '.', $line['remise'] ?? 0);

// fin correctif total



                    $articleCode = $line['article_code'] ?? null;
                    $isNewItem = !empty($line['is_new_item']);
                    $item = null;

                    // === GESTION ARTICLE DIVERS (is_new_item) ===
                  if ($isNewItem) {
    $request->validate([
        "lines.$index.item_name" => 'required|string|max:255',
        "lines.$index.unit_price_ht" => 'required|numeric|min:0',
    ]);

    $code = trim($line['article_code'] ?? 'DIVERS');

    $item = Item::where('code', $code)->first();

    if ($item) {
        if ($this->diversMayOverwrite($item)) $item->update([
            'name' => $line['item_name'],
            'sale_price' => $line['unit_price_ht'],
            'cost_price' => $line['unit_price_ht'],
            'location' => 'Divers',
            'is_active' => 1,
        ]);
    } else {
        $item = Item::create([
            'code' => $code,
            'name' => $line['item_name'],
            'sale_price' => $line['unit_price_ht'],
            'cost_price' => $line['unit_price_ht'],
            'is_active' => 1,
            'store_id' => $request->store_id ?? 1,
            'location' => 'Divers',
        ]);
    }

    $line['article_code'] = $item->code;
} else {
    $item = Item::where('code', $articleCode)->first();
    if (!$item) {
        throw new \Exception("Article {$articleCode} introuvable.");
    }
}

                    // Vérification stock si validée
                    if ($status === 'validée' && $item->getStockQuantityAttribute() < $line['ordered_quantity']) {
                        throw new \Exception("Stock insuffisant pour l'article {$item->code}.");
                    }

                    $remise = $line['remise'] ?? 0;
                    $ligne_total = $line['ordered_quantity'] * $line['unit_price_ht'] * (1 - $remise / 100);
                    $unit_price_ttc = $line['unit_price_ht'] * (1 - $remise / 100) * (1 + $tvaRate / 100);
                    $total_ligne_ttc = $ligne_total * (1 + $tvaRate / 100);
                    $total += $ligne_total;

                    SalesOrderLine::create([
                        'sales_order_id' => $order->id,
                        'article_code' => $item->code,
                        'ordered_quantity' => $line['ordered_quantity'],
                        'unit_price_ht' => $line['unit_price_ht'],
                        'unit_price_ttc' => $unit_price_ttc,
                        'remise' => $remise,
                        'total_ligne_ht' => $ligne_total,
                        'total_ligne_ttc' => $total_ligne_ttc,
                        // === LES 3 CHAMPS ===
    'supplier_id' => $line['supplier_id'] ?? null,
    'unit_coast' => $line['unit_coast'] ?? $item->cost_price ?? 0,
    'discount_coast' => $line['discount_coast'] ?? 0,
                    ]);
                }

                $order->update([
                    'total_ht' => $total,
                    'total_ttc' => $total * (1 + $tvaRate / 100),
                ]);

                $souche->last_number += 1;
                $souche->save();
                \Log::info('Souche updated', ['numdoc' => $numdoc, 'new_last_number' => $souche->last_number]);

                return redirect()->route('sales.devislist')
                    ->with('success', 'Devis ' . ($status === 'validée' ? 'validé et créé' : 'créé en brouillon'));
            }

            $souche->last_number += 1;
            $souche->save();
            $retryCount++;
            \Log::warning('Duplicate numdoc detected, retrying', ['numdoc' => $numdoc, 'retry' => $retryCount]);
        }

        \Log::error('Failed to find unique numdoc after retries', ['last_numdoc' => $numdoc, 'retries' => $maxRetries]);
        throw new \Exception('Impossible de générer un numéro de document unique après plusieurs tentatives.');
    });
}











  public function storecommande(Request $request)
{
    // Validation globale sans exists sur items.code
    $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'order_date' => 'required|date',
        'vehicle_id' => 'nullable|exists:vehicles,id',
        'lines' => 'required|array',
        'lines.*.ordered_quantity' => 'required|numeric|min:0.01',
        'lines.*.unit_price_ht' => 'required|numeric|min:0',
        'lines.*.remise' => 'nullable|numeric|min:0|max:100',
    ]);

    return DB::transaction(function () use ($request) {
        $customer = Customer::with('tvaGroup')->findOrFail($request->customer_id);
        $tvaRate = $customer->tvaGroup->rate ?? 0;
        $status = $request->input('action') === 'validate' ? 'validée' : 'brouillon';

        $maxRetries = 3;
        $retryCount = 0;

        while ($retryCount < $maxRetries) {
            $souche = Souche::where('type', 'commande_vente')->lockForUpdate()->first();
            if (!$souche) {
                \Log::error('Souche Commande Vente manquante');
                throw new \Exception('Souche Commande Vente manquante');
            }

            $nextNumber = str_pad($souche->last_number + 1, $souche->number_length, '0', STR_PAD_LEFT);
            $numdoc = ($souche->prefix ?? '') . ($souche->suffix ?? '') . $nextNumber;

            \Log::info('Generating numdoc', ['numdoc' => $numdoc, 'last_number' => $souche->last_number, 'retry' => $retryCount]);

            if (!SalesOrder::where('numdoc', $numdoc)->exists()) {
                $order = SalesOrder::create([
                    'customer_id' => $request->customer_id,
                    'order_date' => $request->order_date,
                    'numclient' => $customer->code,
                    'vehicle_id' => $request->vehicle_id,
                    'status' => $status,
                    'total_ht' => 0,
                    'total_ttc' => 0,
                    'notes' => $request->notes,
                    'numdoc' => $numdoc,
                    'tva_rate' => $tvaRate,
                    'store_id' => $request->store_id ?? 1,
                ]);

                $total = 0;

                foreach ($request->lines as $index => $line) {




                    // ajoute ca correctif total
                    $line['unit_price_ht']    = (float) str_replace(',', '.', $line['unit_price_ht'] ?? 0);
    $line['ordered_quantity'] = (float) str_replace(',', '.', $line['ordered_quantity'] ?? 0);
    $line['remise']           = (float) str_replace(',', '.', $line['remise'] ?? 0);

// fin correctif total



                    $articleCode = $line['article_code'] ?? null;
                    $isNewItem = !empty($line['is_new_item']);
                    $item = null;

                    // === GESTION ARTICLE DIVERS (is_new_item) ===
                  if ($isNewItem) {
    $request->validate([
        "lines.$index.item_name" => 'required|string|max:255',
        "lines.$index.unit_price_ht" => 'required|numeric|min:0',
    ]);

    $code = trim($line['article_code'] ?? 'DIVERS');

    $item = Item::where('code', $code)->first();

    if ($item) {
        if ($this->diversMayOverwrite($item)) $item->update([
            'name' => $line['item_name'],
            'sale_price' => $line['unit_price_ht'],
            'cost_price' => $line['unit_price_ht'],
            'location' => 'Divers',
            'is_active' => 1,
        ]);
    } else {
        $item = Item::create([
            'code' => $code,
            'name' => $line['item_name'],
            'sale_price' => $line['unit_price_ht'],
            'cost_price' => $line['unit_price_ht'],
            'is_active' => 1,
            'store_id' => $request->store_id ?? 1,
            'location' => 'Divers',
        ]);
    }

    $line['article_code'] = $item->code;
} else {
    $item = Item::where('code', $articleCode)->first();
    if (!$item) {
        throw new \Exception("Article {$articleCode} introuvable.");
    }
}

                    // Vérification stock si validée
                    if ($status === 'validée' && $item->getStockQuantityAttribute() < $line['ordered_quantity']) {
                        throw new \Exception("Stock insuffisant pour l'article {$item->code}.");
                    }

                    $remise = $line['remise'] ?? 0;
                    $ligne_total = $line['ordered_quantity'] * $line['unit_price_ht'] * (1 - $remise / 100);
                    $unit_price_ttc = $line['unit_price_ht'] * (1 - $remise / 100) * (1 + $tvaRate / 100);
                    $total_ligne_ttc = $ligne_total * (1 + $tvaRate / 100);
                    $total += $ligne_total;

                    SalesOrderLine::create([
                        'sales_order_id' => $order->id,
                        'article_code' => $item->code,
                        'ordered_quantity' => $line['ordered_quantity'],
                        'unit_price_ht' => $line['unit_price_ht'],
                        'unit_price_ttc' => $unit_price_ttc,
                        'remise' => $remise,
                        'total_ligne_ht' => $ligne_total,
                        'total_ligne_ttc' => $total_ligne_ttc,
                        // === LES 3 CHAMPS ===
    'supplier_id' => $line['supplier_id'] ?? null,
    'unit_coast' => $line['unit_coast'] ?? $item->cost_price ?? 0,
    'discount_coast' => $line['discount_coast'] ?? 0,
                    ]);
                }

                $order->update([
                    'total_ht' => $total,
                    'total_ttc' => $total * (1 + $tvaRate / 100),
                ]);

                $souche->last_number += 1;
                $souche->save();
                \Log::info('Souche updated', ['numdoc' => $numdoc, 'new_last_number' => $souche->last_number]);

                return redirect()->route('sales.list')
                    ->with('success', 'Commande ' . ($status === 'validée' ? 'validé et créé' : 'créé en brouillon'));
            }

            $souche->last_number += 1;
            $souche->save();
            $retryCount++;
            \Log::warning('Duplicate numdoc detected, retrying', ['numdoc' => $numdoc, 'retry' => $retryCount]);
        }

        \Log::error('Failed to find unique numdoc after retries', ['last_numdoc' => $numdoc, 'retries' => $maxRetries]);
        throw new \Exception('Impossible de générer un numéro de document unique après plusieurs tentatives.');
    });
}










public function convertDevisToCommande(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:validée,brouillon', // tu peux autoriser les deux ou forcer 'validée'
    ]);

    return DB::transaction(function () use ($request, $id) {
        $order = SalesOrder::with('customer.tvaGroup')->findOrFail($id);

        // Sécurité : on ne convertit que les devis (ou brouillon si tu veux)
        if (!in_array($order->status, ['Devis', 'brouillon'])) {
            throw new \Exception('Seuls les devis peuvent être convertis en commande vente.');
        }

        $newStatus = $request->status; // 'validée' ou 'brouillon'

        $maxRetries = 5;
        $retryCount = 0;

        while ($retryCount < $maxRetries) {
            // On prend la souche des commandes vente
            $souche = Souche::where('type', 'commande_vente')->lockForUpdate()->first();

            if (!$souche) {
                throw new \Exception('Souche commande vente manquante dans la base.');
            }

            $nextNumber = str_pad($souche->last_number + 1, $souche->number_length, '0', STR_PAD_LEFT);
            $newNumdoc = ($souche->prefix ?? '') . ($souche->suffix ?? '') . $nextNumber;

            // Vérifier l'unicité du nouveau numéro
            if (!SalesOrder::where('numdoc', $newNumdoc)->exists()) {
                // Tout est bon → on met à jour le devis
                $order->update([
                    'numdoc'  => $newNumdoc,
                    'status'  => $newStatus,
                ]);

                // Incrémenter la souche
                $souche->increment('last_number');

                \Log::info('Devis converti en commande', [
                    'old_numdoc' => $order->getOriginal('numdoc'),
                    'new_numdoc' => $newNumdoc,
                    'order_id'   => $order->id,
                ]);

                return redirect()->route('sales.list')
                    ->with('success', "Devis {$order->getOriginal('numdoc')} converti en commande vente n° {$newNumdoc}");
            }

            // En cas de collision (très rare), on retente avec le numéro suivant
            $souche->increment('last_number');
            $retryCount++;
        }

        throw new \Exception('Impossible de générer un numéro de commande unique après plusieurs tentatives.');
    });
}








}
