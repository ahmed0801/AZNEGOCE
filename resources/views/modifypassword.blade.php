@extends('layouts.erp')
@section('title', 'Mon mot de passe — AZ ERP')

@section('head')
<style>
#pwx{max-width:520px;margin:10px auto;color:#1E2D4A}
#pwx .c{background:#fff;border:1px solid #E3E9F3;border-radius:16px;box-shadow:0 8px 28px rgba(22,35,62,.08);overflow:hidden}
#pwx .h{padding:18px 22px;background:linear-gradient(120deg,#16233E 0%,#1E3A6B 65%,#2563EB 140%);color:#fff}
#pwx .h h1{margin:0;font-size:1.1rem;font-weight:800;color:#fff}#pwx .h p{margin:3px 0 0;font-size:.8rem;opacity:.8;color:#fff}
#pwx .b{padding:20px 22px}
#pwx label{text-transform:none!important;letter-spacing:0!important;white-space:normal!important;font-size:12.5px!important;font-weight:700!important;color:#4A5876!important;display:block;margin:0 0 4px}
#pwx .f{margin-bottom:14px}
#pwx .w{position:relative}
#pwx input{width:100%;padding:10px 44px 10px 12px;border:1.5px solid #D5DDEB;border-radius:10px;font-size:.92rem;background:#fff;color:#1E2D4A;height:auto}
#pwx input:focus{outline:0;border-color:#8FB1FF;box-shadow:0 0 0 3px rgba(37,99,235,.12)}
#pwx input.bad{border-color:#E08A8A}
#pwx .eye{position:absolute;right:6px;top:50%;transform:translateY(-50%);border:0;background:#EEF2F9;border-radius:7px;width:32px;height:30px;cursor:pointer;color:#4A5876}
#pwx .err{color:#C53030;font-size:.78rem;margin-top:4px}
#pwx .hint{color:#6B7A99;font-size:.76rem;margin-top:4px}
#pwx .bar{height:6px;border-radius:99px;background:#E6ECF5;margin-top:7px;overflow:hidden}#pwx .bar i{display:block;height:100%;width:0;border-radius:99px;transition:width .2s,background .2s}
#pwx .ok,#pwx .ko{display:flex;gap:9px;align-items:flex-start;border-radius:12px;padding:11px 14px;font-size:.86rem;margin-bottom:14px}
#pwx .ok{background:#E8F8F1;border:1px solid #BFE9D6;color:#0B6B49}#pwx .ko{background:#FEECEC;border:1px solid #F7C4C4;color:#9B2323}
#pwx button.go{width:100%;border:0;border-radius:10px;padding:11px 16px;font-weight:700;font-size:.92rem;cursor:pointer;background:#2563EB;color:#fff}
#pwx button.go:hover{filter:brightness(1.08)}#pwx button.go[disabled]{opacity:.5;cursor:not-allowed}
</style>
@endsection

@section('content')
<div id="pwx">
    <div class="c">
        <div class="h"><h1><i class="fas fa-key"></i> Mon mot de passe</h1><p>Compte : {{ Auth::user()->name }} ({{ Auth::user()->email }})</p></div>
        <div class="b">
            @if(session('success'))<div class="ok"><i class="fas fa-check-circle"></i><div>{{ session('success') }}</div></div>@endif
            @if(session('error'))<div class="ko"><i class="fas fa-exclamation-circle"></i><div>{{ session('error') }}</div></div>@endif
            <form method="POST" action="{{ route('modify.password') }}" id="pwf" autocomplete="off">
                @csrf
                <div class="f"><label for="old_password">Mot de passe actuel</label>
                    <div class="w"><input type="password" id="old_password" name="old_password" required autocomplete="current-password" class="{{ $errors->has('old_password') ? 'bad' : '' }}"><button type="button" class="eye" data-eye><i class="fas fa-eye"></i></button></div>
                    @error('old_password')<div class="err">{{ $message }}</div>@enderror</div>
                <div class="f"><label for="new_password">Nouveau mot de passe</label>
                    <div class="w"><input type="password" id="new_password" name="new_password" required minlength="8" autocomplete="new-password" class="{{ $errors->has('new_password') ? 'bad' : '' }}"><button type="button" class="eye" data-eye><i class="fas fa-eye"></i></button></div>
                    <div class="bar"><i id="pw-bar"></i></div><div class="hint" id="pw-hint">8 caractères minimum. Mélangez lettres, chiffres et symboles.</div>
                    @error('new_password')<div class="err">{{ $message }}</div>@enderror</div>
                <div class="f"><label for="new_password_confirmation">Confirmer le nouveau mot de passe</label>
                    <div class="w"><input type="password" id="new_password_confirmation" name="new_password_confirmation" required autocomplete="new-password"><button type="button" class="eye" data-eye><i class="fas fa-eye"></i></button></div>
                    <div class="err" id="pw-match" style="display:none">Les deux mots de passe ne sont pas identiques.</div></div>
                <button type="submit" class="go" id="pw-go"><i class="fas fa-check"></i> Modifier mon mot de passe</button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
  var n = document.getElementById('new_password'), c = document.getElementById('new_password_confirmation'), bar = document.getElementById('pw-bar'),
      hint = document.getElementById('pw-hint'), m = document.getElementById('pw-match'), go = document.getElementById('pw-go');
  function score(p) { var s = 0; if (p.length >= 8) s++; if (p.length >= 12) s++; if (/[a-z]/.test(p) && /[A-Z]/.test(p)) s++; if (/\d/.test(p)) s++; if (/[^A-Za-z0-9]/.test(p)) s++; return s; }
  function upd() {
    var s = score(n.value), cols = ['#C9D2E3', '#C53030', '#D69E2E', '#D69E2E', '#0E9F6E', '#0E9F6E'], txt = ['', 'Faible', 'Moyen', 'Moyen', 'Bon', 'Très bon'];
    bar.style.width = (n.value ? s * 20 : 0) + '%'; bar.style.background = cols[s];
    if (n.value) hint.textContent = 'Solidité : ' + txt[s] + (n.value.length < 8 ? ' — 8 caractères minimum.' : '');
    var bad = c.value && c.value !== n.value; m.style.display = bad ? 'block' : 'none';
    go.disabled = n.value.length < 8 || c.value !== n.value;
  }
  n.addEventListener('input', upd); c.addEventListener('input', upd); upd();
  [].forEach.call(document.querySelectorAll('[data-eye]'), function (b) {
    b.addEventListener('click', function () { var i = b.parentNode.querySelector('input'); i.type = i.type === 'password' ? 'text' : 'password'; b.firstChild.className = 'fas ' + (i.type === 'password' ? 'fa-eye' : 'fa-eye-slash'); });
  });
})();
</script>
@endsection
