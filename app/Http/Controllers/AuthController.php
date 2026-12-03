<?php

namespace App\Http\Controllers;

use App\Models\Arrivage;
use App\Models\Contact;
use App\Models\Log;
use App\Models\Notification;
use App\Models\Permission;
use App\Models\User;
use App\Services\BusinessCentralService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;
use App\Models\SalesOrder;
use App\Models\DeliveryNote;
use App\Models\Customer;
use App\Models\DeliveryNoteLine;
use App\Models\Invoice;
use App\Models\SalesReturn;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    protected $businessCentralService;

    public function __construct(BusinessCentralService $businessCentralService)
    {
        $this->businessCentralService = $businessCentralService;
    }




    
        // Formulaire de connexion pour les administrateurs
        public function loginFormAdmin()
{
    return response()->view('admin.loginforadmin')
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
}



         // Processus de connexion pour les administrateurs
   public function loginAdmin(Request $request)
         {
             $request->validate([
                 'login' => 'required|string',
                 'password' => 'required',
             ]);
         
             // Vérifier si l'entrée est un email ou un nom d'utilisateur
             $loginField = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
         
             $credentials = [$loginField => $request->login, 'password' => $request->password];
         
             if (Auth::attempt($credentials)) {
                 return redirect()->route('admin.dashboard');
             }
         
             // En cas d'échec d'authentification
             return back()->withErrors(['login' => 'Email ou mot de passe incorrect.']);
         }



    // Déconnexion pour les administrateurs
    public function logoutAdmin()
    {
        Auth::logout();
        return redirect()->route('login.form.admin');
    }

    // Tableau de bord de l'administrateur
    public function adminDashboard_old()
    {
        $brands = [];

        try {
            $response = Http::timeout(3) // ⏱ max 3 secondes d'attente
                ->withHeaders([
                    'X-Api-Key' => config('tecdoc.api_key')
                ])
                ->post('https://webservice.tecalliance.services/pegasus-3-0/services/TecdocToCatDLB.jsonEndpoint', [
                    "getLinkageTargets" => [
                        "provider" => env('TECDOC_PROVIDER_ID'),
                        "linkageTargetCountry" => "TN",
                        "lang" => "fr",
                        "linkageTargetType" => "P",
                        "perPage" => 0,
                        "page" => 1,
                        "includeMfrFacets" => true
                    ]
                ]);
    
            $data = $response->json();
    
            if (isset($data['mfrFacets']['counts'])) {
                $brands = $data['mfrFacets']['counts'];
            }
    
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            // Pas d'internet ou domaine inaccessible : ignorer et continuer avec $brands = []
            \Log::warning("Connexion échouée vers TecDoc : " . $e->getMessage());
        } catch (\Exception $e) {
            // Autres erreurs : on log mais on n'interrompt pas le fonctionnement
            \Log::error("Erreur HTTP TecDoc : " . $e->getMessage());
        }


        return view('admin.dashboard',compact('brands'));
    }



public function adminDashboard()
    {
        // Le préparateur n'a pas ce tableau de bord (chiffre d'affaires…) : il arrive sur son espace de travail.
        if (Auth::user() && Auth::user()->role === 'preparateur' && \Illuminate\Support\Facades\Route::has('preparateur.home')) {
            return redirect()->route('preparateur.home');
        }

        // Today’s revenue (livré and en_cours, excluding annulé)
        // $todayRevenue = DeliveryNote::whereIn('status', ['Expédié', 'en_cours'])
        //     ->whereDate('delivery_date', Carbon::today())
        //     ->sum('total_ttc');

        $todayRevenue = DeliveryNote::whereIn('status', ['Expédié', 'en_cours'])
    ->whereDate('delivery_date', Carbon::today())
    ->sum('total_ttc') - 
    SalesReturn::whereDate('return_date', Carbon::today())  // Assumes 'return_date' for sales returns
    ->sum('total_ttc');


        // This month’s revenue (livré and en_cours, excluding annulé)
        // $monthRevenue = DeliveryNote::whereIn('status', ['Expédié', 'en_cours'])
        //     ->whereYear('delivery_date', Carbon::now()->year)
        //     ->whereMonth('delivery_date', Carbon::now()->month)
        //     ->sum('total_ttc');


        
// Revenu du mois (livré et en_cours, excluant annulé)
$monthRevenue = DeliveryNote::whereIn('status', ['Expédié', 'en_cours'])
    ->whereYear('delivery_date', Carbon::now()->year)
    ->whereMonth('delivery_date', Carbon::now()->month)
    ->sum('total_ttc');

// Soustraction des retours de ventes du mois
$salesReturns = SalesReturn::whereYear('return_date', Carbon::now()->year)
    ->whereMonth('return_date', Carbon::now()->month)
    ->sum('total_ttc');

// Revenu net du mois après les retours
$monthRevenue -= $salesReturns;



        // Pending deliveries (en_cours)
        $pendingDeliveries = DeliveryNote::where('status', 'en_cours')->count();
 
        // New customers (created this month)
        $newCustomers = Customer::whereYear('created_at', Carbon::now()->year)
            ->whereMonth('created_at', Carbon::now()->month)
                ->take(10)
            ->get();

        // Sales last 30 days (for chart, excluding annulé)
        $salesLastMonth = DeliveryNote::whereIn('status', ['Expédié', 'en_cours'])
            ->where('delivery_date', '>=', Carbon::now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get([
                DB::raw('DATE(delivery_date) as date'),
                DB::raw('SUM(total_ttc) as total')
            ])
            ->pluck('total', 'date')
            ->toArray(); // Convert to array to avoid array_keys() error


        // Retours des 30 derniers jours
$salesReturnsLastMonth = SalesReturn::where('return_date', '>=', Carbon::now()->subDays(30))
    ->groupBy(DB::raw('DATE(return_date)'))
    ->get([
        DB::raw('DATE(return_date) as date'),
        DB::raw('SUM(total_ttc) as total')
    ])
    ->pluck('total', 'date')
    ->toArray();
// Soustraction des retours jour par jour
foreach ($salesReturnsLastMonth as $date => $returnTotal) {
    if (isset($salesLastMonth[$date])) {
        $salesLastMonth[$date] -= $returnTotal;
    } else {
        // Si un jour n’a que des retours, on le garde négatif
        $salesLastMonth[$date] = -$returnTotal;
    }
}
        


$recentInvoices = Invoice::with('customer')
    ->orderByDesc('id') 
    ->take(5)
    ->get();



    

        // Deliveries by status
        $deliveriesByStatus = [
            'en_cours' => DeliveryNote::where('status', 'en_cours')->count(),
            'Expédié' => DeliveryNote::where('status', 'Expédié')->count(),
            'annulé' => DeliveryNote::where('status', 'annulé')->count(),
        ];

        // Top 5 articles by quantity (livré and en_cours)
        $topArticles = DeliveryNoteLine::select('article_code', DB::raw('SUM(delivered_quantity) as total_quantity'))
            ->join('delivery_notes', 'delivery_note_lines.delivery_note_id', '=', 'delivery_notes.id')
            ->whereIn('delivery_notes.status', ['Expédié', 'en_cours'])
            ->groupBy('article_code')
            ->orderByDesc('total_quantity')
            ->take(5)
            ->get();

        // Top 5 clients by revenue (livré and en_cours)
        $topClients = DeliveryNote::select('numclient', DB::raw('SUM(total_ttc) as total'))
            ->whereIn('status', ['Expédié', 'en_cours'])
            ->groupBy('numclient')
            ->with('customer')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        // Recent deliveries (last 7)
        $recentDeliveries = DeliveryNote::with('customer')
            ->orderBy('numdoc', 'desc')
            ->take(7)
            ->get();




            // Juste un COUNT, ultra rapide
$lateDeliveriesCount = DeliveryNote::whereIn('status', ['en_cours', 'Expédié'])
    ->where(function($q) {
        $q->whereNull('invoiced')->orWhere('invoiced', 0);
    })
    ->where('delivery_date', '<', Carbon::now()->startOfMonth())
    ->count();


        return view('admin.dashboard', compact(
            'todayRevenue',
            'monthRevenue',

            'pendingDeliveries',
            'newCustomers',
            'salesLastMonth',
            'deliveriesByStatus',
            'topArticles',
            'topClients',
            'recentDeliveries',
            'recentInvoices',
            'lateDeliveriesCount'
        ));
    }




   public function lateDeliveries()
{
    $deliveries = DeliveryNote::whereIn('status', ['en_cours', 'Expédié'])
        ->where(function($q) {
            $q->whereNull('invoiced')->orWhere('invoiced', 0);
        })
        ->where('delivery_date', '<', Carbon::now()->startOfMonth())
        ->get();

    // Charger les clients manuellement par code
    $customerCodes = $deliveries->pluck('numclient')->unique();
    $customers = Customer::whereIn('code', $customerCodes)
        ->get()
        ->keyBy('code'); // indexé par code pour accès rapide

    $lateDeliveries = $deliveries
        ->groupBy('numclient')
        ->map(function ($items, $numclient) use ($customers) {
            $customer = $customers->get($numclient);
            return [
                'customer_name' => $customer ? $customer->name : ($numclient ?? 'Client inconnu'),
                'customer_id'   => $numclient,
                'count'         => $items->count(),
                'total_ht'      => $items->sum('total_ht'),
                'total_ttc'     => $items->sum('total_ttc'),
                'bons'          => $items->map(fn($d) => [
                    'id'            => $d->id,
                    'numdoc'        => $d->numdoc,
                    'delivery_date' => $d->delivery_date->format('d/m/Y'),
                    'total_ttc'     => $d->total_ttc,
                    'status'        => $d->status,
                ])->values()
            ];
        })
        ->values();

    return view('admin.late-deliveries', compact('lateDeliveries'));
}




   public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'codevendeur' => 'nullable|string|max:255',
            'role' => 'required|string|in:admin,vendeur,master,livreur,comptable,preparateur',
            'permissions' => 'nullable|array'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'codevendeur' => $request->codevendeur,
            'role' => $request->role,
                'allow_multi_session' => $request->has('allow_multi_session'),

        ]);

        $user->permissions()->sync($request->permissions ?? []);

        return redirect()->back()->with('success', 'Utilisateur créé avec succès.');
    }
   
    



public function update(Request $request, User $user)
{
    $data = $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'password' => 'nullable',
        'role' => 'nullable|string',
        'permissions' => 'array'
    ]);

    $user->update([
        'name' => $data['name'],
        'email' => $data['email'],
        'role' => $data['role'],
            'allow_multi_session' => $request->has('allow_multi_session'),

    ]);

    if ($data['password']) {
        $user->password = bcrypt($data['password']);
        $user->save();
    }

    $user->permissions()->sync($data['permissions'] ?? []);

    return redirect()->back()->with('success', 'Utilisateur mis à jour avec succès');
}




 public function index()
    {
        // Récupérer tous les utilisateurs avec leurs permissions
        $users = User::with('permissions')->orderBy('name')->get();

        // Récupérer la liste complète des permissions pour le formulaire
        $permissions = Permission::orderBy('label')->get();

        return view('userlist', compact('users', 'permissions'));
    }




        public function destroy(User $user)
    {
        $user->delete();

        return redirect()->back()->with('success', 'Utilisateur supprimé avec succès.');
    }

    



    public function csrfRefresh()
{
    return response()->json(['token' => csrf_token()])
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
}



    
}
