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



public function adminDashboard(Request $request)
    {
        // Le préparateur n'a pas ce tableau de bord (chiffre d'affaires…) : il arrive sur son espace de travail.
        if (Auth::user() && Auth::user()->role === 'preparateur' && \Illuminate\Support\Facades\Route::has('preparateur.home')) {
            return redirect()->route('preparateur.home');
        }

        // Tous les chiffres viennent d'un service qui agrège en SQL et met le résultat en cache 60 s.
        // Le livreur n'a que ses boutons : on ne calcule rien pour lui.
        $isLivreur = Auth::user() && Auth::user()->role === 'livreur';
        $lateDeliveriesCount = \App\Services\DashboardStats::lateDeliveries();
        $stats = $isLivreur ? [] : \App\Services\DashboardStats::get($request->query('p', 30), $request->boolean('refresh'));

        return view('admin.dashboard', compact('stats', 'lateDeliveriesCount'));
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




    // ─────────────────────────────  Gestion des utilisateurs (/users)  ─────────────────────────────

    /** Rôles qu'un utilisateur connecté a le droit d'attribuer : seul « master » peut créer / promouvoir un master. */
    private function assignableRoles()
    {
        $all = array_keys(config('permissions.roles'));
        return Auth::user() && Auth::user()->role === 'master' ? $all : array_values(array_diff($all, ['master']));
    }

    /** Nombre de comptes qui peuvent encore gérer les utilisateurs (garde-fou « dernier administrateur »). */
    private function otherManagers(User $except)
    {
        return User::whereIn('role', (array) config('permissions.manage_roles', ['admin', 'master']))->where('id', '!=', $except->id)->count();
    }

    private function userRules(Request $request, User $user = null)
    {
        $id = $user ? $user->id : 'NULL';
        return [
            'name'        => 'required|string|max:255|unique:users,name,' . $id,
            'email'       => 'required|string|email|max:255|unique:users,email,' . $id,
            'password'    => ($user ? 'nullable' : 'required') . '|string|min:6|max:100',
            'role'        => 'required|string|in:' . implode(',', $this->assignableRoles()),
            'permissions' => 'nullable|array',
            'permissions.*' => 'integer|exists:permissions,id',
        ];
    }

    private function userMessages()
    {
        return [
            'name.required' => 'Le nom est obligatoire.', 'name.unique' => 'Ce nom est déjà utilisé (il sert aussi d\'identifiant de connexion).',
            'email.required' => 'L\'email est obligatoire.', 'email.email' => 'Cet email n\'est pas valide.', 'email.unique' => 'Cet email est déjà utilisé.',
            'password.required' => 'Le mot de passe est obligatoire pour un nouvel utilisateur.', 'password.min' => 'Le mot de passe doit faire au moins 6 caractères.',
            'role.required' => 'Choisissez un rôle.', 'role.in' => 'Ce rôle n\'est pas autorisé pour votre compte.',
            'permissions.*.exists' => 'Une autorisation n\'existe pas.',
        ];
    }

    /** Retour vers la liste avec les erreurs ET la fenêtre rouverte au bon endroit (création ou édition). */
    private function backWithModal(Request $request, $validator)
    {
        return redirect()->route('users.index')->withErrors($validator)->withInput($request->except('password'))
            ->with('open_modal', $request->input('user_id') ? 'edit' : 'create');
    }

    public function store(Request $request)
    {
        $v = \Illuminate\Support\Facades\Validator::make($request->all(), $this->userRules($request), $this->userMessages());
        if ($v->fails()) return $this->backWithModal($request, $v);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'allow_multi_session' => $request->has('allow_multi_session'),
        ]);

        $user->permissions()->sync($request->role === 'master' ? [] : ($request->permissions ?? []));

        return redirect()->route('users.index')->with('success', 'Utilisateur « ' . $user->name . ' » créé.');
    }

    public function update(Request $request, User $user)
    {
        $me = Auth::user();
        // un admin ne touche pas aux comptes master
        if ($user->role === 'master' && $me->role !== 'master') {
            return redirect()->route('users.index')->with('error', 'Seul un master peut modifier un compte master.');
        }

        $rules = $this->userRules($request, $user);
        // on ne peut pas changer son propre rôle (évite de se retirer l'accès) ; le champ est alors ignoré
        $ownAccount = $me->id === $user->id;
        if ($ownAccount) $rules['role'] = 'nullable|string';
        $v = \Illuminate\Support\Facades\Validator::make($request->all(), $rules, $this->userMessages());
        if ($v->fails()) return $this->backWithModal($request, $v);

        $role = $ownAccount ? $user->role : $request->role;
        // garde-fou : on ne retire pas le rôle du dernier compte qui peut gérer les utilisateurs
        if (!$ownAccount && !in_array($role, (array) config('permissions.manage_roles'), true)
            && in_array($user->role, (array) config('permissions.manage_roles'), true) && $this->otherManagers($user) === 0) {
            return redirect()->route('users.index')->with('error', 'Impossible : ce serait le dernier compte capable de gérer les utilisateurs.');
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $role;
        $user->allow_multi_session = $request->has('allow_multi_session');
        if ($request->filled('password')) $user->password = Hash::make($request->password);
        $user->save();

        // chacun (admin compris) peut modifier ses propres autorisations ; seul le rôle est figé sur son propre compte
        $user->permissions()->sync($role === 'master' ? [] : ($request->permissions ?? []));

        return redirect()->route('users.index')->with('success', 'Utilisateur « ' . $user->name . ' » mis à jour.');
    }

    public function index()
    {
        \App\Services\Permissions::sync();

        $users = User::with('permissions')->orderBy('name')->get();
        $all = Permission::orderBy('label')->get()->keyBy('key');

        // groupes d'autorisations du catalogue, avec l'id en base ; ce qui n'est pas au catalogue va dans « Autres »
        $groups = []; $seen = [];
        foreach (config('permissions.groups') as $g) {
            $items = [];
            foreach ($g['perms'] as $p) {
                if (!isset($all[$p['key']])) continue;
                $items[] = $p + ['id' => $all[$p['key']]->id];
                $seen[$p['key']] = true;
            }
            if ($items) $groups[] = ['key' => $g['key'], 'title' => $g['title'], 'icon' => $g['icon'], 'perms' => $items];
        }
        $others = [];
        foreach ($all as $key => $perm) if (!isset($seen[$key])) $others[] = ['key' => $key, 'label' => $perm->label, 'hint' => '', 'id' => $perm->id];
        if ($others) $groups[] = ['key' => 'autres', 'title' => 'Autres', 'icon' => 'fa-key', 'perms' => $others];

        // profils par rôle, en id d'autorisation
        $presets = [];
        foreach (array_keys(config('permissions.roles')) as $role) {
            $presets[$role] = array_values(array_filter(array_map(function ($k) use ($all) { return isset($all[$k]) ? $all[$k]->id : null; }, \App\Services\Permissions::presetKeys($role))));
        }

        $total = $all->count();
        $payload = $users->map(function ($u) {
            return ['id' => $u->id, 'name' => $u->name, 'email' => $u->email, 'role' => $u->role, 'codevendeur' => $u->codevendeur,
                    'multi' => (bool) $u->allow_multi_session, 'perms' => $u->permissions->pluck('id')->values()->all()];
        })->values();

        return view('userlist', [
            'users' => $users, 'groups' => $groups, 'presets' => $presets, 'totalPerms' => $total,
            'roles' => config('permissions.roles'), 'assignable' => $this->assignableRoles(),
            'enforce' => (bool) config('permissions.enforce'), 'payload' => $payload, 'meId' => Auth::id(), 'meRole' => Auth::user()->role,
        ]);
    }

    public function destroy(User $user)
    {
        $me = Auth::user();
        if ($user->id === $me->id) return redirect()->route('users.index')->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        if ($user->role === 'master' && $me->role !== 'master') return redirect()->route('users.index')->with('error', 'Seul un master peut supprimer un compte master.');
        if (in_array($user->role, (array) config('permissions.manage_roles'), true) && $this->otherManagers($user) === 0) {
            return redirect()->route('users.index')->with('error', 'Impossible : ce serait le dernier compte capable de gérer les utilisateurs.');
        }
        $name = $user->name;
        $user->delete();

        return redirect()->route('users.index')->with('success', 'Utilisateur « ' . $name . ' » supprimé.');
    }

    /** Changement de mot de passe par l'utilisateur connecté (tous les rôles) : page /passwordform. */
    public function modifyPassword(Request $request)
    {
        $user = Auth::user();
        if (!$user) return redirect()->route('login');

        $v = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'old_password' => 'required|string',
            'new_password' => 'required|string|min:8|max:100|confirmed',
        ], [
            'old_password.required' => 'Saisissez votre mot de passe actuel.',
            'new_password.required' => 'Saisissez le nouveau mot de passe.',
            'new_password.min' => 'Le nouveau mot de passe doit faire au moins 8 caractères.',
            'new_password.confirmed' => 'La confirmation ne correspond pas au nouveau mot de passe.',
        ]);
        if ($v->fails()) return redirect('/passwordform')->withErrors($v);

        if (!Hash::check($request->old_password, $user->password)) {
            return redirect('/passwordform')->withErrors(['old_password' => 'Le mot de passe actuel est incorrect.']);
        }
        if (Hash::check($request->new_password, $user->password)) {
            return redirect('/passwordform')->withErrors(['new_password' => 'Le nouveau mot de passe doit être différent de l\'ancien.']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect('/passwordform')->with('success', 'Votre mot de passe a été modifié.');
    }


    public function csrfRefresh()
{
    return response()->json(['token' => csrf_token()])
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
}



    
}
