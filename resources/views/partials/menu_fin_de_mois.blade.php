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

{{-- Ajoute « Contrôle des soldes » en 3e position du menu Comptabilité (admin / master uniquement), sans modifier chaque page --}}
@if(auth()->check() && \Illuminate\Support\Facades\Route::has('acccheck.index') && method_exists(auth()->user(), 'canManageUsers') && auth()->user()->canManageUsers())
<script>
(function () {
    var url = @json(route('acccheck.index'));
    function add() {
        var links = document.querySelectorAll('#compta li > a[href$="/paymentlist"]');
        for (var i = 0; i < links.length; i++) {
            var li = links[i].parentNode;
            if (li.nextElementSibling && li.nextElementSibling.getAttribute('data-acc-check')) continue;
            var n = document.createElement('li');
            n.setAttribute('data-acc-check', '1');
            n.innerHTML = '<a href="' + url + '"><span class="sub-item">Contrôle des soldes</span></a>';
            li.parentNode.insertBefore(n, li.nextSibling);
        }
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', add); else add();
})();
</script>
@endif

{{-- Ajoute « Export comptable » juste après « Contrôle des soldes » (4e position du menu Comptabilité, admin / master uniquement) --}}
@if(auth()->check() && \Illuminate\Support\Facades\Route::has('accexport.index') && method_exists(auth()->user(), 'canManageUsers') && auth()->user()->canManageUsers())
<script>
(function () {
    var url = @json(route('accexport.index'));
    function add() {
        var anchors = document.querySelectorAll('#compta li[data-acc-check]');
        if (!anchors.length) anchors = document.querySelectorAll('#compta li > a[href$="/paymentlist"]');
        for (var i = 0; i < anchors.length; i++) {
            var li = anchors[i].tagName === 'LI' ? anchors[i] : anchors[i].parentNode;
            if (li.nextElementSibling && li.nextElementSibling.getAttribute('data-acc-export')) continue;
            var n = document.createElement('li');
            n.setAttribute('data-acc-export', '1');
            n.innerHTML = '<a href="' + url + '"><span class="sub-item">Export comptable</span></a>';
            li.parentNode.insertBefore(n, li.nextSibling);
        }
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', add); else add();
})();
</script>
@endif
