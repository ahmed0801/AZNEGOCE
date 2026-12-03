/* Bulle NEGOBOT : ouvre l'assistant dans un panneau sur toutes les pages de l'ERP. */
(function () {
    if (/^\/negobot/.test(location.pathname) || window.__nbw) return; window.__nbw = 1;
    var me = document.currentScript, url = (me && me.getAttribute('data-url')) || '/negobot';
    var css = document.createElement('style');
    css.textContent = '#nbw-b{position:fixed;right:18px;bottom:18px;z-index:9990;width:58px;height:58px;border-radius:50%;border:0;cursor:pointer;color:#fff;font-size:1.45rem;background:linear-gradient(135deg,#1E3A6B,#2563EB);box-shadow:0 8px 26px rgba(37,99,235,.45);display:flex;align-items:center;justify-content:center;transition:transform .15s}'
        + '#nbw-b:hover{transform:scale(1.07)}#nbw-b:focus-visible{outline:3px solid #93C5FD;outline-offset:3px}'
        + '#nbw-p{position:fixed;right:18px;bottom:88px;z-index:9991;width:410px;max-width:calc(100vw - 24px);height:640px;max-height:calc(100vh - 110px);background:#fff;border-radius:18px;box-shadow:0 24px 70px rgba(16,24,40,.38);overflow:hidden;display:none}'
        + '#nbw-p.on{display:block}#nbw-p iframe{width:100%;height:100%;border:0}'
        + '@media (max-width:640px){#nbw-p{right:0;bottom:0;width:100vw;max-width:100vw;height:100%;max-height:100%;border-radius:0}#nbw-b.open{display:none}}'
        + 'body.iv-pda-on #nbw-b{bottom:76px}@media print{#nbw-b,#nbw-p{display:none!important}}';
    document.head.appendChild(css);
    var b = document.createElement('button'); b.id = 'nbw-b'; b.type = 'button'; b.setAttribute('aria-label', 'Ouvrir NEGOBOT, l\'assistant'); b.innerHTML = '<i class="fas fa-robot"></i>';
    var p = document.createElement('div'); p.id = 'nbw-p';
    function toggle(on) {
        if (on === undefined) on = !p.classList.contains('on');
        if (on && !p.firstChild) { var f = document.createElement('iframe'); f.src = url + '?embed=1'; f.title = 'NEGOBOT'; f.allow = 'microphone'; p.appendChild(f); }
        p.classList.toggle('on', on); b.classList.toggle('open', on);
    }
    b.addEventListener('click', function () { toggle(); });
    window.addEventListener('message', function (e) { if (e.origin === location.origin && e.data === 'negobot:close') toggle(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && p.classList.contains('on')) toggle(false); });
    function add() { document.body.appendChild(p); document.body.appendChild(b); }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', add); else add();
})();
