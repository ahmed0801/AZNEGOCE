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
