@extends('layouts.erp')
@section('title', 'Paramètres — AZ ERP')

@section('head')
<style>
#stx{--ink:#1E2D4A;--mut:#6B7A99;--line:#E3E9F3;--bg:#F3F6FB;--bl:#2563EB;color:var(--ink)}
#stx *{box-sizing:border-box}
#stx .st-hd{display:flex;align-items:center;gap:14px;flex-wrap:wrap;padding:16px 22px;background:linear-gradient(120deg,#16233E 0%,#1E3A6B 65%,#2563EB 140%);color:#fff;border-radius:14px 14px 0 0}
#stx .st-hd h1{margin:0;font-size:1.2rem;font-weight:800;color:#fff}#stx .st-hd p{margin:2px 0 0;font-size:.8rem;opacity:.8;color:#fff}#stx .st-hd .sp{flex:1}
#stx .st-q{position:relative;min-width:260px;flex:0 1 420px}
#stx .st-q i{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#8794AE;font-size:.88rem}
#stx .st-q input{width:100%;padding:10px 40px 10px 36px;border:0;border-radius:11px;font-size:.9rem;background:#fff;color:var(--ink);height:auto}
#stx .st-q input:focus{outline:0;box-shadow:0 0 0 3px rgba(255,255,255,.35)}
#stx .st-q kbd{position:absolute;right:10px;top:50%;transform:translateY(-50%);background:#EEF2F9;border:1px solid #D5DDEB;border-bottom-width:2px;border-radius:6px;padding:0 6px;font-size:.72rem;color:#6B7A99;font-family:inherit}
#stx .st-wrap{background:var(--bg);padding:16px 22px 24px;border:1px solid var(--line);border-top:0;border-radius:0 0 14px 14px}
#stx .st-tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px}
#stx .st-tab{border:1.5px solid var(--line);background:#fff;color:#4A5876;border-radius:999px;padding:7px 15px;font-size:.84rem;font-weight:700;cursor:pointer;display:inline-flex;gap:7px;align-items:center;line-height:1.2}
#stx .st-tab:hover{border-color:#BFD3FF}
#stx .st-tab.on{background:var(--bl);border-color:var(--bl);color:#fff}
#stx .st-tab b{background:#EEF2F9;color:#4A5876;border-radius:999px;font-size:.7rem;padding:0 7px}
#stx .st-tab.on b{background:rgba(255,255,255,.25);color:#fff}
#stx .st-sec{margin-bottom:24px}
#stx .st-sec h2{margin:0;font-size:1.02rem;font-weight:800;display:flex;align-items:center;gap:9px}
#stx .st-sec h2 i{width:30px;height:30px;border-radius:9px;display:inline-flex;align-items:center;justify-content:center;font-size:.9rem}
#stx .st-sec>p{margin:3px 0 10px 39px;font-size:.8rem;color:var(--mut)}
#stx .st-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:10px}
#stx .st-t{display:flex;gap:12px;align-items:center;background:#fff;border:1px solid var(--line);border-radius:14px;padding:13px 14px;text-decoration:none;color:var(--ink);box-shadow:0 1px 3px rgba(22,35,62,.05);transition:border-color .15s,box-shadow .15s,transform .15s;min-width:0}
#stx a.st-t:hover{border-color:#BFD3FF;box-shadow:0 6px 18px rgba(37,99,235,.12);transform:translateY(-1px);color:var(--ink)}
#stx .st-ic{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.05rem;flex:0 0 42px}
#stx .st-tx{min-width:0;flex:1}
#stx .st-tx b{display:block;font-size:.92rem;line-height:1.2}
#stx .st-tx span{display:block;font-size:.77rem;color:var(--mut);line-height:1.3;margin-top:2px}
#stx .st-go{color:#B0BAD0;font-size:.8rem}
#stx a.st-t:hover .st-go{color:#2563EB}
#stx .st-ch{font-style:normal;display:inline-block;margin-top:5px;border-radius:999px;padding:1px 9px;font-size:.68rem;font-weight:700;background:#EEF2F9;color:#4A5876}
#stx .st-ch.amber{background:#FDF0D2;color:#8A5A0B}
#stx .st-t.lock{background:#F7F9FC;border-style:dashed;cursor:not-allowed}
#stx .st-t.lock .st-ic{background:#E8ECF4!important;color:#9AA6BE!important}
#stx .st-t.lock .st-tx b{color:#7B88A3}
#stx .c-blue{background:#E4EDFF;color:#2563EB}#stx .c-green{background:#DDF5EA;color:#0E9F6E}#stx .c-purple{background:#ECE6FD;color:#7C5CE0}
#stx .c-amber{background:#FDF0D2;color:#B7791F}#stx .c-red{background:#FDE6E6;color:#C53030}#stx .c-teal{background:#D9F3F6;color:#0E8A9C}#stx .c-gray{background:#E8ECF4;color:#5B6985}
#stx .st-empty{display:none;text-align:center;padding:40px 12px;color:var(--mut);background:#fff;border:1px dashed var(--line);border-radius:14px}
</style>
@endsection

@section('content')
@php
    $me = Auth::user();
    $enforce = (bool) config('permissions.enforce');
    $isManager = $me->canManageUsers();
    $isAdminish = in_array($me->role, ['admin', 'master'], true);
    $nbUsers = $isManager ? \App\Models\User::count() : null;
    $lockAdmin = 'Réservé aux administrateurs';

    // lock : texte si l'accès est refusé à cet utilisateur ; perm : autorisation nécessaire pour MODIFIER (lecture libre)
    $sections = [
        ['key' => 'company', 'title' => 'Société', 'icon' => 'fa-building', 'color' => 'blue', 'desc' => 'L\'identité de l\'entreprise et la numérotation des documents.', 'items' => [
            ['Informations société', 'Nom, adresse, logo et coordonnées bancaires', 'fa-building', url('/company-information'), 'entreprise information logo adresse rib', null, 'edit_settings'],
            ['Souches', 'Numérotation des devis, BL, factures…', 'fa-file-invoice', url('/souches'), 'souche facture document numerotation', null, 'edit_settings'],
        ]],
        ['key' => 'stock', 'title' => 'Stock & articles', 'icon' => 'fa-boxes', 'color' => 'green', 'desc' => 'Magasins, classement et import des articles.', 'items' => [
            ['Magasins', 'Dépôts et points de stockage', 'fa-store', url('/magasins'), 'magasin depot entrepot', null, 'edit_settings'],
            ['Familles d\'articles', 'Familles et sous-familles', 'fa-tags', url('/categories'), 'article categorie famille classification', null, 'edit_settings'],
            ['Unités', 'Pièce, lot, litre…', 'fa-ruler', url('/units'), 'article unite mesure', null, 'edit_settings'],
            ['Marques', 'Marques des articles et des véhicules', 'fa-industry', url('/brands'), 'marque vehicule', null, 'edit_settings'],
            ['Import d\'articles (Excel)', 'Créer ou mettre à jour des articles en masse', 'fa-file-excel', url('/articles/import'), 'article import excel creation masse', null, 'edit_article'],
            ['Intégration de stock', 'Charger un stock depuis un fichier', 'fa-boxes', url('/stock/integration'), 'stock integration charger fichier', $me->hasPermission('stock_integration') ? null : 'Autorisation requise', 'stock_integration'],
        ]],
        ['key' => 'purchases', 'title' => 'Achats', 'icon' => 'fa-shopping-cart', 'color' => 'purple', 'desc' => 'Fonctionnement des commandes, réceptions et retours d\'achat.', 'items' => [
            ['Paramètres d\'achat', 'Règles des commandes, réceptions et retours', 'fa-shopping-cart', url('/purchase-settings'), 'achat commande reception retour fournisseur', null, 'edit_settings'],
        ]],
        ['key' => 'accounting', 'title' => 'Comptabilité & remises', 'icon' => 'fa-university', 'color' => 'amber', 'desc' => 'TVA, règlements, plan comptable et remises clients.', 'items' => [
            ['TVA', 'Groupes et taux de TVA', 'fa-percent', url('/grouptvas'), 'tva taxe fiscal', null, 'edit_settings'],
            ['Moyens de paiement', 'Espèces, chèque, virement…', 'fa-money-bill-wave', url('/paymentmodes'), 'paiement moyen transaction reglement', null, 'edit_settings'],
            ['Conditions de paiement', 'Délais et échéances', 'fa-handshake', url('/paymentterms'), 'paiement condition delai echeance', null, 'edit_settings'],
            ['Comptes généraux', 'Plan comptable et rapprochement', 'fa-university', url('/generalaccounts'), 'comptabilite finance banque plan comptable', null, 'edit_accounting_plan'],
            ['Groupes de remise', 'Remises par groupe de clients', 'fa-tags', url('/groupremises'), 'remise groupe reduction', null, 'edit_discount_groups'],
            ['Règles de remise', 'Taux par marque et par groupe, simulateur', 'fa-percentage', route('discount_rules.index'), 'remise regle taux simulateur marque', $me->hasPermission('discount_rules') ? null : 'Autorisation requise', 'edit_discount_groups'],
        ]],
        ['key' => 'portal', 'title' => 'Portail & imports', 'icon' => 'fa-globe', 'color' => 'teal', 'desc' => 'Portail de vente en ligne et synchronisation du catalogue fournisseur.', 'items' => [
            ['Portail B2B', 'Identité, commandes, impression, stock et prix', 'fa-globe', route('b2b.settings.edit'), 'portail b2b clients commande en ligne logo validation impression imprimante', $me->role === 'vendeur' ? 'Non disponible pour votre rôle' : null, null],
            ['Import GOLDA', 'Tarifs et nomenclature du fournisseur', 'fa-cloud-download-alt', route('admin.golda.index'), 'golda import tarif nomenclature fournisseur', null, null],
        ]],
        ['key' => 'modules', 'title' => 'Modules', 'icon' => 'fa-puzzle-piece', 'color' => 'blue', 'desc' => 'Activez uniquement les fonctions utilisées par votre entreprise.', 'items' => [
            ['Modules (Tournées…)', 'Activer ou désactiver le module Tournées', 'fa-route', url('/parametres/modules'), 'modules module tournee tournees livraison chauffeur activer desactiver', $me->role === 'vendeur' ? 'Non disponible pour votre rôle' : null, 'edit_settings'],
            ['Paiement en ligne (Stripe)', 'Clés Stripe, mode de règlement, activation du paiement par carte du portail', 'fa-credit-card', url('/parametres/paiement-en-ligne'), 'paiement en ligne stripe carte bancaire portail clés', $me->role === 'vendeur' ? 'Non disponible pour votre rôle' : null, 'edit_settings'],
        ]],
        ['key' => 'admin', 'title' => 'Administration', 'icon' => 'fa-user-shield', 'color' => 'red', 'desc' => 'Comptes, rôles et autorisations de chaque utilisateur.', 'items' => [
            ['Utilisateurs & autorisations', $nbUsers !== null ? $nbUsers . ' compte' . ($nbUsers > 1 ? 's' : '') . ' · rôles et droits de chacun' : 'Rôles et droits de chacun', 'fa-users-cog', route('users.index'), 'utilisateur compte acces role permission autorisation droit', $isManager ? null : $lockAdmin, null],
        ]],
        ['key' => 'account', 'title' => 'Mon compte', 'icon' => 'fa-key', 'color' => 'gray', 'desc' => 'Vos informations de connexion.', 'items' => [
            ['Mon mot de passe', 'Changer mon mot de passe', 'fa-key', url('/passwordform'), 'mot de passe compte securite connexion', null, null],
        ]],
    ];
    $total = 0; foreach ($sections as $s) $total += count($s['items']);
@endphp
<div id="stx">
    <div class="st-hd">
        <div><h1><i class="fas fa-cog"></i> Paramètres</h1><p>Choisissez un thème ou tapez un mot. Les éléments grisés demandent un autre rôle.</p></div>
        <div class="sp"></div>
        <div class="st-q"><i class="fas fa-search"></i><input type="text" id="st-q" placeholder="Rechercher : TVA, magasin, utilisateurs, mot de passe…" autocomplete="off"><kbd>/</kbd></div>
    </div>
    <div class="st-wrap">
        <div class="st-tabs" id="st-tabs">
            <button type="button" class="st-tab on" data-k="">Tout <b id="st-all">{{ $total }}</b></button>
            @foreach($sections as $s)
                <button type="button" class="st-tab" data-k="{{ $s['key'] }}"><i class="fas {{ $s['icon'] }}"></i> {{ $s['title'] }} <b>{{ count($s['items']) }}</b></button>
            @endforeach
        </div>
        <div>
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

            @foreach($sections as $s)
                <section class="st-sec" id="st-{{ $s['key'] }}" data-k="{{ $s['key'] }}">
                    <h2><i class="fas {{ $s['icon'] }} c-{{ $s['color'] }}"></i> {{ $s['title'] }}</h2>
                    <p>{{ $s['desc'] }}</p>
                    <div class="st-grid">
                        @foreach($s['items'] as $it)
                            @php
                                $locked = $it[5];
                                $ro = !$locked && $enforce && !empty($it[6]) && !$me->hasPermission($it[6]);
                            @endphp
                            @if($locked)
                                <div class="st-t lock" data-s="{{ mb_strtolower($it[0] . ' ' . $it[1] . ' ' . $it[4]) }}" title="{{ $locked }}">
                                    <div class="st-ic c-{{ $s['color'] }}"><i class="fas {{ $it[2] }}"></i></div>
                                    <div class="st-tx"><b>{{ $it[0] }}</b><span>{{ $it[1] }}</span><em class="st-ch"><i class="fas fa-lock"></i> {{ $locked }}</em></div>
                                </div>
                            @else
                                <a class="st-t" href="{{ $it[3] }}" data-s="{{ mb_strtolower($it[0] . ' ' . $it[1] . ' ' . $it[4]) }}">
                                    <div class="st-ic c-{{ $s['color'] }}"><i class="fas {{ $it[2] }}"></i></div>
                                    <div class="st-tx"><b>{{ $it[0] }}</b><span>{{ $it[1] }}</span>@if($ro)<em class="st-ch amber"><i class="fas fa-eye"></i> Lecture seule</em>@endif</div>
                                    <i class="fas fa-chevron-right st-go"></i>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </section>
            @endforeach
            <div class="st-empty" id="st-empty"><i class="fas fa-search" style="font-size:1.4rem"></i><div style="margin-top:8px;font-weight:700">Aucun réglage ne correspond</div><div style="font-size:.84rem">Essayez un autre mot, par exemple « tva » ou « magasin ».</div></div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
  var q = document.getElementById('st-q'), cat = '';
  function norm(t) { return (t || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, ''); }
  function filter() {
    var t = norm(q.value).trim(), any = false, total = 0;
    [].forEach.call(document.querySelectorAll('.st-sec'), function (s) {
      var inCat = !cat || s.getAttribute('data-k') === cat, n = 0;
      [].forEach.call(s.querySelectorAll('.st-t'), function (c) {
        var ok = inCat && (!t || norm(c.getAttribute('data-s')).indexOf(t) > -1); c.style.display = ok ? '' : 'none'; if (ok) n++;
      });
      s.style.display = n ? '' : 'none'; if (n) any = true; total += n;
    });
    document.getElementById('st-empty').style.display = any ? 'none' : 'block';
  }
  q.addEventListener('input', function () {
    // en cherchant, on cherche partout
    if (q.value && cat) { cat = ''; [].forEach.call(document.querySelectorAll('.st-tab'), function (x) { x.classList.toggle('on', !x.getAttribute('data-k')); }); }
    filter();
  });
  document.getElementById('st-tabs').addEventListener('click', function (e) {
    var b = e.target.closest('.st-tab'); if (!b) return;
    [].forEach.call(this.children, function (x) { x.classList.remove('on'); }); b.classList.add('on');
    cat = b.getAttribute('data-k') || ''; filter();
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === '/' && !/INPUT|TEXTAREA|SELECT/.test((document.activeElement || {}).tagName || '')) { e.preventDefault(); q.focus(); }
    if (e.key === 'Escape' && document.activeElement === q) { q.value = ''; filter(); q.blur(); }
  });
})();
</script>
@endsection