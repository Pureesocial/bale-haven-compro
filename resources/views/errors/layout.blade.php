<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
@include('partials.icons')
<meta name="robots" content="noindex,nofollow">
<title>@yield('code') — Bale Haven</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}
body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;background:#fffdf8;color:#1e1e1c;font:16px/1.6 Inter,system-ui,sans-serif}
.box{max-width:480px;text-align:center}
.brand{font:600 14px Inter,sans-serif;letter-spacing:.2em;color:#193425;margin-bottom:32px}
.code{font:600 72px/1 "Playfair Display",Georgia,serif;color:#a68a64;margin:0 0 12px}
h1{font:600 28px/1.2 "Playfair Display",Georgia,serif;color:#193425;margin:0 0 12px}
p{margin:0 0 28px;color:#4a4a45}
.btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
a,button{display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:0 24px;border-radius:999px;font:500 15px Inter,sans-serif;text-decoration:none;cursor:pointer;border:1px solid #193425}
.p{background:#193425;color:#fbe6b9}.g{background:transparent;color:#193425}
a:focus-visible,button:focus-visible{outline:3px solid #a68a64;outline-offset:2px}
</style>
</head>
<body>
<main class="box">
  <div class="brand">BALE HAVEN</div>
  <div class="code">@yield('code')</div>
  <h1>@yield('title')</h1>
  <p>@yield('message')</p>
  <div class="btns">
    <a class="p" href="{{ $backUrl ?? url('/') }}">{{ $backLabel ?? 'Kembali ke beranda' }}</a>
    <button class="g" type="button" onclick="history.length>1?history.back():location.href='/'">Halaman sebelumnya</button>
  </div>
</main>
</body>
</html>
