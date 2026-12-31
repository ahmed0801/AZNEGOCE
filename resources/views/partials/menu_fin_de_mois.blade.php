{{-- Ajoute "Facturation fin de mois" sous "Factures" dans le menu Ventes (sans modifier chaque page) --}}
@if(\Illuminate\Support\Facades\Route::has('salesinvoices.monthly'))
<script>
(function () {
    var url = @json(route('salesinvoices.monthly'));
    function add() {
        var links = document.querySelectorAll('li > a[href="/salesinvoices"] > .sub-item');
        for (var i = 0; i < links.length; i++) {
            var li = links[i].parentNode.parentNode;
            if (li.nextElementSibling && li.nextElementSibling.getAttribute('data-fin-mois')) continue;
            var n = document.createElement('li');
            n.setAttribute('data-fin-mois', '1');
            n.innerHTML = '<a href="' + url + '"><span class="sub-item">Facturation fin de mois</span></a>';
            li.parentNode.insertBefore(n, li.nextSibling);
        }
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', add); else add();
})();
</script>
@endif

{{-- Ajoute « Contrôle des soldes », « Export comptable » et « Aide TVA » sous « Règlements » du menu Comptabilité.
     Chaque lien n'apparaît que si le compte a l'autorisation correspondante (page /users). --}}
@php
    $accU = auth()->check() ? auth()->user() : null;
    $accItems = [];
    if ($accU && method_exists($accU, 'hasPermission')) {
        if (\Illuminate\Support\Facades\Route::has('acccheck.index') && $accU->hasPermission('accounting_check')) $accItems[] = ['id' => 'check', 'label' => 'Contrôle des soldes', 'url' => route('acccheck.index')];
        if (\Illuminate\Support\Facades\Route::has('accexport.index') && $accU->hasPermission('accounting_export')) $accItems[] = ['id' => 'export', 'label' => 'Export comptable', 'url' => route('accexport.index')];
        if (\Illuminate\Support\Facades\Route::has('accvat.index') && $accU->hasPermission('accounting_vat')) $accItems[] = ['id' => 'vat', 'label' => 'Aide TVA', 'url' => route('accvat.index')];
    }
@endphp
@if(count($accItems))
<script>
(function () {
    var items = @json($accItems);
    function add() {
        var links = document.querySelectorAll('#compta li > a[href$="/paymentlist"]');
        for (var i = 0; i < links.length; i++) {
            var anchor = links[i].parentNode;
            for (var k = 0; k < items.length; k++) {
                var it = items[k];
                if (anchor.parentNode.querySelector('li[data-acc-item="' + it.id + '"]')) { anchor = anchor.parentNode.querySelector('li[data-acc-item="' + it.id + '"]'); continue; }
                var n = document.createElement('li');
                n.setAttribute('data-acc-item', it.id);
                var a = document.createElement('a');
                a.href = it.url;
                var sp = document.createElement('span');
                sp.className = 'sub-item';
                sp.textContent = it.label;
                a.appendChild(sp);
                n.appendChild(a);
                anchor.parentNode.insertBefore(n, anchor.nextSibling);
                anchor = n;
            }
        }
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', add); else add();
})();
</script>
@endif
