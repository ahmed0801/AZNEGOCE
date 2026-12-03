/* Réduit le menu latéral de l'ERP aux pages autorisées pour le rôle (préparateur) et renvoie « Dashboard » vers son espace. */
(function () {
    var me = document.currentScript; if (!me) return;
    var home = me.getAttribute('data-home') || '/', allow = [];
    try { allow = JSON.parse(me.getAttribute('data-allow') || '[]'); } catch (e) {}
    function path(a) { try { return new URL(a.getAttribute('href'), location.origin).pathname.replace(/\/+$/, '') || '/'; } catch (e) { return ''; } }
    function ok(a) {
        var h = a.getAttribute('href') || ''; if (!h || h.charAt(0) === '#' || h.indexOf('javascript') === 0) return null;
        var p = path(a); if (/logout|deconnexion/i.test(p)) return true;
        return allow.some(function (x) { return x.slice(-1) === '*' ? p.indexOf(x.slice(0, -1)) === 0 : p === x; });
    }
    function run() {
        var sb = document.querySelector('.sidebar'); if (!sb) return;
        [].forEach.call(sb.querySelectorAll('a[href]'), function (a) { if (path(a) === '/dashboard') a.setAttribute('href', home); });
        [].forEach.call(sb.querySelectorAll('.nav-collapse li'), function (li) {
            var a = li.querySelector('a[href]'); if (a && ok(a) === false) li.parentNode.removeChild(li);
        });
        [].forEach.call(sb.querySelectorAll('.nav-item'), function (it) {
            var sub = it.querySelectorAll('.nav-collapse li');
            if (it.querySelector('.nav-collapse')) { if (!sub.length) it.style.display = 'none'; return; }
            var a = it.querySelector('a[href]'); if (a && ok(a) === false) it.style.display = 'none';
        });
        [].forEach.call(sb.querySelectorAll('.nav-section'), function (sec) { sec.style.display = 'none'; });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run); else run();
})();
