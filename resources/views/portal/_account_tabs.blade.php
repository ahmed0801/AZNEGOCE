<div class="acct-tabs">
  <a href="{{ route('portal.account') }}" class="{{ request()->routeIs('portal.account') ? 'on' : '' }}">Situation</a>
  <a href="{{ route('portal.statement') }}" class="{{ request()->routeIs('portal.statement*') ? 'on' : '' }}">Relevé</a>
  <a href="{{ route('portal.account.invoices') }}" class="{{ request()->routeIs('portal.account.invoice*') ? 'on' : '' }}">Factures</a>
  <a href="{{ route('portal.account.dns') }}" class="{{ request()->routeIs('portal.account.dn*') ? 'on' : '' }}">Bons de livraison</a>
  <a href="{{ route('portal.returns') }}" class="{{ request()->routeIs('portal.return*') ? 'on' : '' }}">Retours</a>
  <a href="{{ route('portal.account.credits') }}" class="{{ request()->routeIs('portal.account.credit*') ? 'on' : '' }}">Avoirs</a>
</div>
