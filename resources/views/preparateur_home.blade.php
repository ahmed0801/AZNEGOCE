<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Mon espace — préparateur</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
:root{--ink:#1E2D4A;--mut:#6B7A99;--bg:#EEF1F6;--bl:#2563EB;--line:#E6EBF3}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;color:var(--ink);padding:0 0 env(safe-area-inset-bottom)}
.top{background:linear-gradient(120deg,#16233E 0%,#1E3A6B 60%,#2563EB 130%);color:#fff;padding:calc(18px + env(safe-area-inset-top)) 18px 26px;display:flex;justify-content:space-between;align-items:flex-start;gap:12px}
.top h1{margin:0;font-size:1.25rem;letter-spacing:-.01em}.top p{margin:4px 0 0;opacity:.8;font-size:.88rem}
.top form{margin:0}.top button{background:rgba(255,255,255,.14);color:#fff;border:0;border-radius:10px;padding:10px 12px;font-size:.84rem;font-weight:700;cursor:pointer;min-height:44px}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;padding:0 14px;margin-top:-14px;max-width:760px;margin-left:auto;margin-right:auto}
.t{position:relative;display:flex;flex-direction:column;justify-content:space-between;gap:14px;min-height:132px;background:#fff;border-radius:16px;padding:16px;text-decoration:none;color:var(--ink);box-shadow:0 2px 14px rgba(30,45,74,.08);border:1.5px solid transparent;-webkit-tap-highlight-color:transparent}
.t:active{border-color:var(--bl);background:#F3F7FF}
.t i{width:46px;height:46px;border-radius:13px;display:flex;align-items:center;justify-content:center;font-size:1.25rem;color:#fff}
.t b{font-size:1.02rem;line-height:1.2}.t span{display:block;font-size:.78rem;color:var(--mut);font-weight:500;margin-top:3px}
.t .n{position:absolute;right:12px;top:12px;background:#E5484D;color:#fff;border-radius:999px;min-width:24px;height:24px;padding:0 7px;font-size:.78rem;font-weight:800;display:flex;align-items:center;justify-content:center}
.c1 i{background:#2563EB}.c2 i{background:#12A56B}.c3 i{background:#F5A524}.c4 i{background:#7C5CFC}.c5 i{background:#0EA5C6}.c6 i{background:#E5484D}
.t.wide{grid-column:1/-1;min-height:0;flex-direction:row;align-items:center}
.foot{text-align:center;color:var(--mut);font-size:.78rem;padding:22px 14px}
@media (min-width:700px){.grid{grid-template-columns:repeat(3,1fr)}}
</style>
</head>
<body>
<div class="top">
  <div><h1>Bonjour {{ \Illuminate\Support\Str::before($user->name, ' ') }}</h1><p>Votre espace de travail</p></div>
  <form method="POST" action="{{ route('logout.admin') }}">@csrf<button type="submit"><i class="fas fa-sign-out-alt"></i> Quitter</button></form>
</div>
<div class="grid">
  <a class="t c5" href="{{ route('purchases.list') }}"><i class="fas fa-file-invoice"></i><div><b>Commandes achat</b><span>Consulter et traiter les commandes fournisseurs</span></div></a>
  <a class="t c1" href="{{ route('receptions.index') }}"><i class="fas fa-dolly"></i><div><b>Réceptions</b><span>Scanner et contrôler la marchandise reçue</span></div></a>
  <a class="t c3" href="{{ route('sales.list') }}"><i class="fas fa-shopping-basket"></i><div><b>Commandes à préparer</b><span>Commandes clients en cours</span></div></a>
  <a class="t c6" href="{{ route('delivery_notes.list') }}"><i class="fas fa-box-open"></i><div><b>Bons de livraison</b><span>Préparer, pointer, expédier</span></div></a>
  <a class="t c2" href="{{ route('inventories.index') }}">@if($openInventories)<em class="n" style="font-style:normal">{{ $openInventories }}</em>@endif<i class="fas fa-clipboard-check"></i><div><b>Inventaires</b><span>Consulter et compter au scan ou à la caméra</span></div></a>
  <a class="t c4" href="{{ route('articles.index') }}"><i class="fas fa-search"></i><div><b>Articles et stock</b><span>Chercher une pièce, un emplacement</span></div></a>
</div>
<div class="foot">Une page manque ? Demandez à un administrateur d'ajuster vos droits.</div>
</body>
</html>
