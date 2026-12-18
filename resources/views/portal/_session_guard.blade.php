{{-- Session expirée : tout appel en arrière-plan refusé (401/419) ou redirigé vers la connexion renvoie le client sur la page de connexion. --}}
<script>
(function () {
    var orig = window.fetch; if (!orig) return;
    var loginUrl = {!! json_encode(route('portal.login')) !!};
    var loginPath = {!! json_encode(parse_url(route('portal.login'), PHP_URL_PATH)) !!};
    var going = false;
    window.fetch = function () {
        return orig.apply(this, arguments).then(function (r) {
            var expired = r.status === 401 || r.status === 419 || (r.redirected && r.url && r.url.indexOf(loginPath) !== -1);
            if (expired && !going) { going = true; window.location.href = loginUrl; }
            return r;
        });
    };
})();
</script>
