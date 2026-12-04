/* Ventes internes : remise issue des règles du groupe client (même calcul que le portail).
   azRules.apply($rows, opts) – opts : customerId, done($row, rate) ; ne touche pas aux lignes dont la remise a été saisie à la main.
   Si le serveur n'a aucune règle / taux fixe pour l'article, la remise locale (groupe article) reste en place. */
(function () {
  var cache = {}, TOKEN = function () { var m = document.querySelector('meta[name="csrf-token"]'); return m ? m.getAttribute('content') : ''; };
  var URL_ = '/remises/taux';
  function codeOf($r) { return ($r.find('input[name$="[article_code]"]').val() || '').trim(); }
  function fetchRates(cid, codes) {
    var need = codes.filter(function (c) { return !(cache[cid] && cache[cid][c] !== undefined); });
    if (!need.length) return Promise.resolve();
    return fetch(URL_, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': TOKEN(), 'X-Requested-With': 'XMLHttpRequest' },
      body: JSON.stringify({ customer_id: cid, codes: need.slice(0, 80) }) })
      .then(function (r) { return r.ok ? r.json() : { rates: {} }; })
      .then(function (j) { cache[cid] = cache[cid] || {}; need.forEach(function (c) { cache[cid][c] = (j.rates && j.rates[c]) || null; }); })
      .catch(function () {});
  }
  window.azRules = {
    forget: function () { cache = {}; },
    apply: function ($rows, opts) {
      var cid = String(opts.customerId || ''); if (!cid) return;
      var rows = [], codes = [];
      $rows.each(function () { var $r = window.jQuery(this); if ($r.data('remiseManual')) return; var c = codeOf($r); if (c) { rows.push([$r, c]); if (codes.indexOf(c) === -1) codes.push(c); } });
      if (!rows.length) return;
      fetchRates(cid, codes).then(function () {
        if (String(window.jQuery('#customer_id').val() || '') !== cid) return; // le client a changé entre-temps
        rows.forEach(function (p) {
          var $r = p[0], d = cache[cid] && cache[cid][p[1]];
          if ($r.data('remiseManual') || !d) return;
          if (d.source === 'rule' || d.source === 'client_fixed') {
            $r.find('.remise').val(Number(d.rate).toFixed(2)).attr('title', d.rule ? 'Règle « ' + d.rule + ' »' : 'Taux du groupe client');
            $r.data('ruleSource', d.source);
          } else if ($r.data('ruleSource')) {           // la règle ne s'applique plus : retour au calcul habituel
            $r.removeData('ruleSource').find('.remise').removeAttr('title');
            if (opts.fallback) opts.fallback($r);
          }
          if (opts.done) opts.done($r, d.rate);
        });
      });
    }
  };
})();
