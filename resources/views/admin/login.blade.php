<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
@include('partials.icons')
<meta name="robots" content="noindex,nofollow">
<title>Masuk — Bale Haven CMS</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
<div class="login"><form class="panel" method="POST" action="{{ route('admin.login') }}">
  @csrf
  <h1 style="font-size:30px;margin-bottom:6px">Masuk CMS</h1>
  <p style="color:var(--muted);margin:0 0 24px">Bale Haven Apartments</p>
  <label class="field">Email<input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus></label>
  <label class="field">Kata sandi<input type="password" name="password" autocomplete="current-password" required></label>
  @error('email')<p class="err-msg" role="alert">{{ $message }}</p>@enderror
  <button class="btn" type="submit">Masuk</button>
</form></div>
</body>
</html>
