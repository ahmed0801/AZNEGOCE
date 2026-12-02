{{-- Messages du jour (ERP « Message du jour »). Fermeture mémorisée dans le navigateur du client ; un message modifié réapparaît (clé = id + empreinte). --}}
@php $ann = \App\Services\PortalAnnouncements::forCustomer($customer ?? null); @endphp
@if(count($ann))
<style>
.anns{display:flex;flex-direction:column;gap:10px;margin:0 0 14px}
.ann{--ac:#1d4ed8;--ab:#eaf1ff;position:relative;display:grid;grid-template-columns:44px minmax(0,1fr) auto;align-items:center;gap:14px;padding:12px 52px 12px 14px;background:var(--ab);border:1px solid color-mix(in srgb,var(--ac) 28%,transparent);border-left:6px solid var(--ac);border-radius:16px;color:var(--ink)}
.ann.t-important{--ac:#c2760a;--ab:#fff5e0}.ann.t-alert{--ac:#c0283a;--ab:#fdecee}.ann.t-good{--ac:#0f8a55;--ab:#e6f7ef}
.ann-ic{width:44px;height:44px;border-radius:50%;display:grid;place-items:center;background:var(--ac);color:#fff;font:800 1.15rem var(--font)}
.ann-t{display:block;font-weight:800;font-size:1.02rem;font-stretch:92%;line-height:1.25}
.ann-b{display:block;margin-top:2px;font-size:.9rem;color:var(--ink2);line-height:1.4;overflow-wrap:anywhere}
.ann-a{display:inline-flex;align-items:center;white-space:nowrap;padding:9px 16px;border-radius:10px;background:var(--ac);color:#fff;font-weight:700;font-size:.86rem;text-decoration:none}
.ann-a:hover{filter:brightness(1.08)}
.ann-x{position:absolute;top:50%;right:10px;transform:translateY(-50%);width:34px;height:34px;border-radius:50%;border:1.5px solid color-mix(in srgb,var(--ac) 40%,transparent);background:var(--surface);color:var(--ac);font:400 1.4rem/1 var(--font);cursor:pointer;display:grid;place-items:center;padding:0}
.ann-x:hover,.ann-x:focus-visible{background:var(--ac);color:#fff;outline:none}
.ann[hidden]{display:none}
@media (max-width:640px){.ann{grid-template-columns:36px minmax(0,1fr);padding:12px 46px 12px 12px;gap:10px}.ann-ic{width:36px;height:36px;font-size:1rem}.ann-a{grid-column:2;justify-self:start}}
@media (prefers-reduced-motion:no-preference){.ann{animation:annin .35s ease-out both}@keyframes annin{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:none}}}
</style>
<div class="anns" id="anns" role="region" aria-label="Messages de notre équipe">
  @foreach($ann as $a)
    <div class="ann t-{{ $a['tone'] }}" data-ann="{{ $a['key'] }}" role="{{ $a['tone'] === 'alert' ? 'alert' : 'status' }}">
      <span class="ann-ic" aria-hidden="true">{{ ['info' => 'i', 'important' => '!', 'alert' => '!', 'good' => '✓'][$a['tone']] }}</span>
      <span><b class="ann-t">{{ $a['title'] }}</b>@if($a['body'] !== '')<span class="ann-b">{{ $a['body'] }}</span>@endif</span>
      @if($a['url'])<a class="ann-a" href="{{ $a['url'] }}">{{ $a['label'] }}</a>@endif
      <button type="button" class="ann-x" data-annx="{{ $a['key'] }}" aria-label="Fermer ce message" title="Fermer ce message">&times;</button>
    </div>
  @endforeach
</div>
@endif
