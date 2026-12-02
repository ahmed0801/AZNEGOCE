@php $canBuy = !$cart['block']; @endphp
@if($browse)
  <div class="home">
    @php
      $hour = (int) date('G'); $first = explode(' ', trim($pUser->name))[0];
      $today = ''; try { $today = ucfirst(\Carbon\Carbon::now()->locale('fr')->isoFormat('dddd D MMMM')); } catch (\Throwable $e) { }
      $slots = ''; for ($i = 0; $i < 28; $i++) { $slots .= '<line x1="120" y1="40" x2="120" y2="56" transform="rotate(' . ($i * 360 / 28) . ' 120 120)"/>'; }
      $bolts = ''; for ($i = 0; $i < 5; $i++) { $bolts .= '<circle cx="120" cy="100" r="5.5" transform="rotate(' . ($i * 72) . ' 120 120)"/>'; }
    @endphp
    @include('portal._announcements')

    <section class="hero rv" style="--d:0">
      <div class="hero-txt">
        <p class="hero-day">{{ $today }}</p>
        <h1>{{ $hour >= 18 || $hour < 5 ? 'Bonsoir' : 'Bonjour' }} {{ $first }}.</h1>
        <p class="sub">{{ $customer->name ?? '' }}@if(!empty($options['total'])) — <b class="cu" data-to="{{ (int) $options['total'] }}">{{ number_format($options['total'], 0, ',', ' ') }}</b> références à votre disposition.@endif</p>
        <div class="hero-cta">
          <a class="cta-main" href="{{ route('portal.quote.new') }}"><svg class="ic"><use href="#i-paste"/></svg><span><b>Demander un devis</b></span></a>
          <a class="cta-sec" href="{{ route('portal.orders') }}"><svg class="ic sm"><use href="#i-list"/></svg>Suivre mes commandes</a>
        </div>
      </div>
      <svg class="hero-disc" viewBox="0 0 240 240" aria-hidden="true" focusable="false">
        <g class="disc">
          <circle cx="120" cy="120" r="112"/><circle cx="120" cy="120" r="102"/>
          <g class="slots">{!! $slots !!}</g>
          <circle cx="120" cy="120" r="64" class="ring"/><circle cx="120" cy="120" r="34" class="hub"/><g class="bolts">{!! $bolts !!}</g><circle cx="120" cy="120" r="12" class="cap"/>
        </g>
        <path class="caliper" d="M 226 78 A 112 112 0 0 1 226 162 L 206 154 A 90 90 0 0 0 206 86 Z"/>
      </svg>
    </section>
    <div class="quick rv" style="--d:2" role="group" aria-label="Actions rapides">
      <button type="button" class="qa js-bulkopen"><span class="ico"><svg class="ic"><use href="#i-paste"/></svg></span><span><b>Coller une liste</b><span>Références et quantités, panier prêt en un clic</span></span></button>
      <button type="button" class="qa js-scanopen"><span class="ico"><svg class="ic"><use href="#i-scan"/></svg></span><span><b>Scanner un code-barres</b><span>Avec l'appareil photo de votre téléphone</span></span></button>
      <button type="button" class="qa js-gofav"><span class="ico"><svg class="ic"><use href="#i-star"/></svg></span><span><b>Mes favoris</b><span>{{ $favCount }} article{{ $favCount > 1 ? 's' : '' }} enregistré{{ $favCount > 1 ? 's' : '' }}</span></span></button>
    </div>

    @if(!empty($dash))
    @php
      $fin = $dash['fin']; $m = function ($n) { return number_format($n, 0, ',', ' ') . ' €'; };
      $tel = preg_replace('/[^0-9+]/', '', (string) ($s->phone ?? '')); $wa = preg_replace('/[^0-9]/', '', (string) ($s->whatsapp ?? ''));
    @endphp
    <div class="dash rv" style="--d:3">
      @php $qNo = ['answered' => [], 'erp' => [], 'count' => 0]; try { $qNo = \App\Services\PortalQuoteNotices::for(request()->attributes->get('portal_user')->customer_id); } catch (\Throwable $e) { } @endphp
      @php $pNo = ['count' => 0, 'list' => []]; $pcs = request()->attributes->get('portal_customer_settings'); if (($s->show_prices ?? false) && (!$pcs || $pcs->show_prices)) { try { $pNo = \App\Services\PortalPromoNotices::for(request()->attributes->get('portal_user')->customer, $s); } catch (\Throwable $e) { } } @endphp
      @php
        $qAns = 0; try { $qAns = \App\Models\PortalQuote::where('customer_id', request()->attributes->get('portal_user')->customer_id)->where('status', 'answered')->count(); } catch (\Throwable $e) { }
        $hl = []; try { $hl = \App\Services\PortalPromoNotices::highlights(request()->attributes->get('portal_user'), $s, $pcs, 6); } catch (\Throwable $e) { }
        $tk = [];
        foreach (array_slice($qNo['erp'], 0, 3) as $qe) { $tk[] = ['tone' => 'brand', 'ico' => 'i-paste', 'k' => 'Nouveau · de notre équipe', 't' => 'Devis ' . $qe->numdoc, 'm' => number_format($qe->total_ttc, 2, ',', ' ') . ' € TTC', 'url' => route('portal.quotes'), 'new' => true]; }
        foreach (array_slice($qNo['answered'], 0, 3) as $qa) { $tk[] = ['tone' => 'ok', 'ico' => 'i-check', 'k' => 'Votre demande a reçu une réponse', 't' => 'Devis ' . $qa->number . ' prêt', 'm' => number_format($qa->total_ttc, 2, ',', ' ') . ' € TTC' . ($qa->valid_until ? ' · valable jusqu\'au ' . $qa->valid_until->format('d/m') : ''), 'url' => route('portal.quote', ['id' => $qa->id]), 'new' => false]; }
        foreach (array_slice($pNo['list'], 0, 3) as $pn) { $tk[] = ['tone' => 'promo', 'ico' => 'i-star', 'k' => $pn['is_new'] ? 'Nouvelle promotion' : 'Promotion en cours', 't' => $pn['name'], 'm' => $pn['items'] . ' article' . ($pn['items'] > 1 ? 's' : '') . ' · jusqu\'au ' . $pn['ends'], 'url' => route('portal.promotions') . '#promo-' . $pn['id'], 'new' => $pn['is_new']]; }
        if ($fin && $fin['late']) { $tk[] = ['tone' => 'warn', 'ico' => 'i-clock', 'k' => 'À régler', 't' => $fin['late'] . ' facture' . ($fin['late'] > 1 ? 's' : '') . ' en retard', 'm' => $m($fin['unpaid']) . ' à régler', 'url' => route('portal.account.invoices', ['f' => 'unpaid']), 'new' => false]; }
        if ($cart['count'] > 0) { $tk[] = ['tone' => 'info', 'ico' => 'i-cart', 'k' => 'Panier en attente', 't' => $cart['count'] . ' article' . ($cart['count'] > 1 ? 's' : '') . ' vous attendent', 'm' => 'Reprendre où vous en étiez', 'url' => '', 'new' => false, 'cart' => true]; }
      @endphp
      <div class="sect rv" style="--d:3">Aujourd'hui pour vous</div>
      <div class="todo rv" style="--d:3">
        @foreach($tk as $t)
          @if(!empty($t['cart']))<button type="button" class="tk t-{{ $t['tone'] }} js-opencart">@else<a class="tk t-{{ $t['tone'] }}" href="{{ $t['url'] }}">@endif
            <span class="tk-stub"><svg class="ic"><use href="#{{ $t['ico'] }}"/></svg>@if($t['new'])<i class="tk-dot"></i>@endif</span>
            <span class="tk-body"><small>{{ $t['k'] }}</small><b>{{ $t['t'] }}</b><em>{{ $t['m'] }}</em></span>
            <svg class="ic sm tk-go"><use href="#i-arrow"/></svg>
          @if(!empty($t['cart']))</button>@else</a>@endif
        @endforeach
        @if(!count($tk))<div class="tk t-calm"><span class="tk-stub"><svg class="ic"><use href="#i-check"/></svg></span><span class="tk-body"><small>Tout est à jour</small><b>Rien à traiter pour le moment</b><em>Vos nouveaux devis et promotions apparaîtront ici.</em></span></div>@endif
      </div>
      <div class="kpis rv" style="--d:4">
        <a class="kpi" href="{{ route('portal.orders') }}"><span>Commandes en cours</span><b class="cu" data-to="{{ (int) $dash['active'] }}">{{ (int) $dash['active'] }}</b></a>
        <a class="kpi {{ $qAns ? 'on' : '' }}" href="{{ route('portal.quotes') }}"><span>Devis à valider</span><b class="cu" data-to="{{ (int) $qAns }}">{{ (int) $qAns }}</b></a>
        @if($fin)<a class="kpi {{ $fin['late'] ? 'bad' : '' }}" href="{{ route('portal.account.invoices', ['f' => 'unpaid']) }}"><span>À régler</span><b>{{ $m($fin['unpaid']) }}</b></a>
        <a class="kpi" href="{{ route('portal.account') }}"><span>Solde</span><b>{{ $m($fin['solde']) }}</b></a>@endif
      </div>
      @if(count($hl))
      <div class="sect rv" style="--d:4">En promotion pour vous <small>prix calculés pour votre compte</small> <a class="sect-a" href="{{ route('portal.promotions') }}">Tout voir</a></div>
      <div class="prail rv" style="--d:4">
        @foreach($hl as $h)
          <a class="pc" href="{{ route('portal.promotions') }}#promo-{{ $h['promo_id'] }}">
            <span class="pc-tag">−{{ rtrim(rtrim(number_format($h['discount'], 1, ',', ''), '0'), ',') }} %</span>
            <small class="pc-code">{{ $h['code'] }}@if($h['brand']) · {{ $h['brand'] }}@endif</small>
            <span class="pc-name">{{ $h['name'] }}</span>
            <span class="pc-price"><b>{{ number_format($h['net'], 2, ',', ' ') }} €</b><s>{{ number_format($h['list'], 2, ',', ' ') }}</s></span>
            <small class="pc-end">{{ $h['promo'] }} · jusqu'au {{ $h['ends'] }}</small>
          </a>
        @endforeach
      </div>
      @endif
      <div class="sect rv" style="--d:4">Raccourcis</div>
      <div class="dash-act">
        @if($cart['count'] > 0)<button type="button" class="dbtn pri js-opencart"><svg class="ic sm"><use href="#i-cart"/></svg>Reprendre mon panier <b>{{ $cart['count'] }}</b></button>@endif
        <a class="dbtn" href="{{ route('portal.orders') }}"><svg class="ic sm"><use href="#i-list"/></svg>Suivre mes commandes @if($dash['active'])<b>{{ $dash['active'] }}</b>@endif</a>
        @if($fin)<a class="dbtn" href="{{ route('portal.account') }}"><svg class="ic sm"><use href="#i-clock"/></svg>Mon compte</a>
        <a class="dbtn" href="{{ route('portal.account.invoices', ['f' => 'unpaid']) }}"><svg class="ic sm"><use href="#i-check"/></svg>Factures à régler @if($fin['nUnpaid'])<b class="{{ $fin['late'] ? 'bad' : '' }}">{{ $fin['nUnpaid'] }}</b>@endif</a>@endif
        <a class="dbtn" href="{{ route('portal.quotes') }}"><svg class="ic sm"><use href="#i-list"/></svg>Mes devis @if($qAns)<b>{{ $qAns }}</b>@endif</a>
        @if($pNo['count'])<a class="dbtn promo" href="{{ route('portal.promotions') }}"><svg class="ic sm"><use href="#i-star"/></svg>Promotions <b>{{ $pNo['count'] }}</b></a>@endif
        @if($tel)<a class="dbtn" href="tel:{{ $tel }}"><svg class="ic sm"><use href="#i-user"/></svg>Appeler</a>@endif
        @if(strlen($wa) >= 8)<a class="dbtn" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener"><svg class="ic sm"><use href="#i-arrow"/></svg>WhatsApp</a>@endif
      </div>
      <div class="dash-grid">
        @if($fin)
        <div class="dash-card">
          <div class="dc-h">Mon compte <a href="{{ route('portal.account') }}">Détail</a></div>
          <div class="dc-kpis">
            <div><span>Solde</span><b>{{ $m($fin['solde']) }}</b></div>
            <div class="{{ $fin['late'] ? 'bad' : '' }}"><span>À régler</span><b>{{ $m($fin['unpaid']) }}</b>@if($fin['late'])<small>{{ $fin['late'] }} en retard</small>@endif</div>
            <div class="{{ $fin['nDn'] ? 'warn' : '' }}"><span>Livré, non facturé</span><b>{{ $m($fin['dn']) }}</b><small>{{ $fin['nDn'] }} BL</small></div>
          </div>
        </div>
        @endif
        <div class="dash-card">
          <div class="dc-h">Mes dernières commandes <a href="{{ route('portal.orders') }}">Tout voir</a></div>
          @if(count($dash['recent']))@foreach($dash['recent'] as $o)
            <a class="dc-o" href="{{ route('portal.order', ['order' => $o['id']]) }}"><span class="n">{{ $o['number'] }}</span><span class="d">{{ $o['date'] }}</span><span class="t">{{ number_format($o['total'], 2, ',', ' ') }} €</span><span class="os st-{{ $o['status'] }}{{ $o['mod'] ? ' mod' : '' }}">{{ $o['label'] }}</span></a>
          @endforeach
          @else
            <div class="dc-e">Aucune commande pour l'instant. Votre première commande apparaîtra ici.</div>
          @endif
        </div>
      </div>
    </div>
    @endif

    @if(!empty($vehicles) || \App\Services\PlateLookup::enabled())
    <style>
    .vrail{margin-top:6px}
    .vrail-row{display:flex;gap:12px;overflow-x:auto;scroll-snap-type:x proximity;padding:4px 2px 14px}
    .vc{flex:0 0 250px;scroll-snap-align:start;display:flex;flex-direction:column;gap:6px;padding:14px 16px;background:var(--surface);border:1px solid var(--line);border-radius:16px;color:var(--ink);text-decoration:none;position:relative;transition:transform .2s,box-shadow .2s,border-color .2s}
    a.vc:hover,a.vc:focus-visible{transform:translateY(-3px);box-shadow:0 14px 30px rgba(17,22,29,.12);border-color:var(--brand);outline:none}
    .vplate{align-self:flex-start;display:inline-flex;align-items:stretch;border:2px solid #1b2230;border-radius:7px;overflow:hidden;background:#fff;box-shadow:0 2px 0 rgba(0,0,0,.08)}
    .vplate i{font-style:normal;background:#1d4ed8;color:#fff;font:800 .62rem var(--font);display:grid;place-items:end center;padding:3px 5px;min-width:22px}
    .vplate b{font:800 1.08rem var(--mono);letter-spacing:.06em;padding:4px 10px;color:#11161d}
    .vn{font-weight:700;font-stretch:92%;line-height:1.2;margin-top:4px}
    .ve{font-size:.82rem;color:var(--ink3);min-height:1.2em;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
    .vq{display:flex;justify-content:space-between;align-items:center;margin-top:auto;padding-top:8px;border-top:1px dashed var(--line);gap:8px}
    .vq small{color:var(--ink3);font-weight:600;white-space:nowrap}.vq em{white-space:nowrap}.vq em{font-style:normal;font-weight:700;font-size:.82rem;color:var(--brand)}
    .vc.vadd{border-style:dashed;justify-content:center;background:color-mix(in srgb,var(--brand) 4%,var(--surface))}
    .vadd label{font-weight:700;font-size:.9rem}
    .vadd input{height:42px;border:1.5px solid var(--line);border-radius:10px;padding:0 12px;font:800 1rem var(--mono);letter-spacing:.08em;text-transform:uppercase;background:var(--surface);color:var(--ink);width:100%;box-sizing:border-box}
    .vadd input:focus{outline:none;border-color:var(--brand);box-shadow:0 0 0 3px color-mix(in srgb,var(--brand) 18%,transparent)}
    .vadd button{height:40px;border:0;border-radius:10px;background:var(--brand);color:#fff;font:inherit;font-weight:700;cursor:pointer}.vadd button:disabled{opacity:.6;cursor:wait}
    </style>
    <section class="vrail rv" id="mes-vehicules" style="--d:3;scroll-margin-top:90px" aria-label="Mes véhicules">
      <h2 class="sect">Mes véhicules <small>Un clic pour demander un devis</small></h2>
      <div class="vrail-row">
        @foreach(($vehicles ?? []) as $v)
          <a class="vc" href="{{ route('portal.quote.new', ['vehicle' => $v['id']]) }}" title="Demander un devis pour ce véhicule">
            <span class="vplate"><i>F</i><b>{{ $v['plate'] !== '' ? $v['plate'] : '—' }}</b></span>
            <span class="vn">{{ trim($v['brand'] . ' ' . $v['model']) !== '' ? trim($v['brand'] . ' ' . $v['model']) : 'Véhicule' }}</span>
            <span class="ve">{{ $v['engine'] !== '' ? $v['engine'] : ' ' }}</span>
            <span class="vq"><small>{{ $v['quotes'] ? $v['quotes'] . ' devis' : 'Aucun devis' }}</small><em>Demander un devis</em></span>
          </a>
        @endforeach
        @if(\App\Services\PlateLookup::enabled())
          <form class="vc vadd" id="vAdd" autocomplete="off" action="{{ route('portal.vehicle.add', [], false) }}" method="POST">
            @csrf
            <label for="vPlate">Ajouter un véhicule</label>
            <input type="text" id="vPlate" name="plate" maxlength="12" placeholder="AB-123-CD" autocapitalize="characters" spellcheck="false" aria-label="Plaque d'immatriculation">
            <button type="submit">Ajouter</button>
          </form>
        @endif
      </div>
    </section>
    @endif

    @if(count($favRows))
      <div class="sect rv" style="--d:3">Vos favoris <small>achats habituels</small></div>
      <div class="parts rv" style="--d:3">@foreach($favRows as $r)@include('portal._part')@endforeach</div>
    @endif

    @if(!empty($options['categories']))
      <div class="sect rv" style="--d:4">Familles <small>choisissez une famille pour affiner par sous-famille</small></div>
      <div class="fams rv" style="--d:4">
        @foreach($options['categories'] as $c)
          <div class="fam">
            <a href="#" class="fam-h js-cat" data-id="{{ $c['id'] }}"><span class="fam-n">{{ $c['name'] }}</span><span class="fam-c">{{ number_format($c['n'], 0, ',', ' ') }}</span><svg class="ic sm fam-a"><use href="#i-arrow"/></svg></a>
            @if(!empty($c['subs']))<div class="fam-s">@foreach(array_slice($c['subs'], 0, 4) as $sb)<a href="#" class="js-sub" data-cat="{{ $c['id'] }}" data-id="{{ $sb['id'] }}">{{ $sb['name'] }}</a>@endforeach @if(count($c['subs']) > 4)<span class="fam-m">+{{ count($c['subs']) - 4 }}</span>@endif</div>@endif
          </div>
        @endforeach
      </div>
    @endif

    @if(!empty($options['brands']))
      <div class="sect rv" style="--d:5">Marques</div>
      <div class="brands rv" style="--d:5">@foreach(array_slice($options['brands'], 0, 40) as $b)<button type="button" class="chipb js-brand" data-id="{{ $b['id'] }}">{{ $b['name'] }}<small>{{ $b['n'] }}</small></button>@endforeach</div>
    @endif
  </div>
@else
  @if(!empty($approx) && $pager->total() > 0)<div class="note warn" style="margin-bottom:12px">Aucun résultat exact : voici les articles les plus proches de votre recherche.</div>@endif
  @if($pager->total() == 0)
    <div class="empty"><b>Aucun article trouvé</b>Vérifiez l'orthographe, essayez une partie de la référence, ou retirez un filtre.
      <div class="acts">
        <button type="button" class="btn2 js-reset">Effacer la recherche</button>
        <a class="btn2 pri" href="{{ route('portal.quote.new', ['name' => request()->query('q')]) }}">Demander un devis pour cette pièce</a>
        <button type="button" class="btn2 js-bulkopen"><svg class="ic sm"><use href="#i-paste"/></svg>Coller une liste</button>
        @if($s->phone)<a class="btn2" href="tel:{{ preg_replace('/[^0-9+]/', '', $s->phone) }}">Appeler {{ $s->phone }}</a>@endif
      </div></div>
  @else
    <div class="parts js-parts">@foreach($pager->items() as $r)@include('portal._part')@endforeach</div>
  @endif

  @if(count($equiv))
    <div class="sect">Équivalents et alternatives <small>articles de remplacement liés à votre recherche</small></div>
    <div class="parts js-parts">@foreach($equiv as $r)@php $noEq = true; @endphp @include('portal._part')@endforeach</div>
  @endif

  @if($pager->lastPage() > 1)
    <div class="pager">
      <button type="button" class="js-page" data-page="{{ $pager->currentPage() - 1 }}" @if($pager->currentPage() <= 1) disabled @endif>Précédent</button>
      <span>Page {{ $pager->currentPage() }} sur {{ $pager->lastPage() }}</span>
      <button type="button" class="js-page" data-page="{{ $pager->currentPage() + 1 }}" @if(!$pager->hasMorePages()) disabled @endif>Suivant</button>
    </div>
  @endif
@endif
