{{-- Barre « Payer la sélection » + script (cases .pay-ck avec data-id et data-rest). Paiement par carte via Stripe Checkout. --}}
<div id="payBar" style="display:none;position:sticky;bottom:12px;margin-top:14px;background:#0F2A5C;color:#fff;border-radius:14px;padding:12px 16px;box-shadow:0 8px 24px rgba(15,42,92,.28);align-items:center;gap:14px;flex-wrap:wrap">
  <div style="flex:1;min-width:180px"><b id="payBarTotal" style="font-size:1.15rem"></b><div style="font-size:.8rem;opacity:.85" id="payBarCount"></div></div>
  <button type="button" id="payBarBtn" class="btn2 pri" style="background:#fff;color:#0F2A5C;border-color:#fff;font-weight:800">Payer par carte</button>
</div>
<div id="payErr" role="alert" style="display:none;margin-top:10px;background:#FDECEC;color:#A12626;border-radius:10px;padding:10px 14px;font-size:.9rem"></div>
<script>
(function(){
  var bar=document.getElementById('payBar'),btn=document.getElementById('payBarBtn'),err=document.getElementById('payErr');
  if(!bar||!btn)return;
  function boxes(){return [].slice.call(document.querySelectorAll('.pay-ck'));}
  function eur(n){return n.toFixed(2).replace('.',',').replace(/\B(?=(\d{3})+(?!\d))/g,' ')+' €';}
  function refresh(){
    var sel=boxes().filter(function(b){return b.checked;}),sum=0;
    sel.forEach(function(b){sum+=parseFloat(b.getAttribute('data-rest'))||0;});
    bar.style.display=sel.length?'flex':'none';
    document.getElementById('payBarTotal').textContent=eur(sum);
    document.getElementById('payBarCount').textContent=sel.length+' facture'+(sel.length>1?'s':'')+' sélectionnée'+(sel.length>1?'s':'');
  }
  document.addEventListener('change',function(e){
    var t=e.target;
    if(t.classList&&t.classList.contains('pay-all')){boxes().forEach(function(b){b.checked=t.checked;});}
    if(t.classList&&(t.classList.contains('pay-ck')||t.classList.contains('pay-all')))refresh();
  });
  window.payOne=function(id){boxes().forEach(function(b){b.checked=(b.getAttribute('data-id')===String(id));});pay([id]);};
  function pay(ids){
    err.style.display='none';btn.disabled=true;var old=btn.textContent;btn.textContent='Redirection vers le paiement…';
    var meta=document.querySelector('meta[name="csrf-token"]');
    var body=new FormData();ids.forEach(function(i){body.append('invoice_ids[]',i);});
    fetch('{{ route('portal.pay.start') }}',{method:'POST',headers:{'X-CSRF-TOKEN':meta?meta.content:'','Accept':'application/json','X-Requested-With':'XMLHttpRequest'},body:body,credentials:'same-origin'})
      .then(function(r){return r.json().catch(function(){return {ok:false,message:'Réponse inattendue.'};}).then(function(j){return {s:r.status,j:j};});})
      .then(function(x){
        if(x.s===401&&x.j&&x.j.login){location.href=x.j.login;return;}
        if(x.j&&x.j.ok&&x.j.url){location.href=x.j.url;return;}
        err.textContent=(x.j&&x.j.message)||'Le paiement n\'a pas pu être démarré.';err.style.display='block';btn.disabled=false;btn.textContent=old;
      }).catch(function(){err.textContent='Connexion impossible. Réessayez.';err.style.display='block';btn.disabled=false;btn.textContent=old;});
  }
  btn.addEventListener('click',function(){
    var ids=boxes().filter(function(b){return b.checked;}).map(function(b){return b.getAttribute('data-id');});
    if(ids.length)pay(ids);
  });
  window.payErrShow=function(m){err.textContent=m;err.style.display='block';};
  refresh();
})();
</script>
