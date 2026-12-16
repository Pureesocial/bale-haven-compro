<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
@include('partials.icons')
<meta name="robots" content="noindex,nofollow">
<title>@yield('title', 'CMS') — Bale Haven</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
<div class="shell">
  <aside>
    <div class="brand">BALE HAVEN</div><div class="sub">PANEL ADMIN</div>
    <div class="admin-account"><span>Masuk sebagai</span><strong>{{ auth()->user()->name }}</strong></div>
    <nav aria-label="Menu admin">
      <a href="{{ route('admin.dashboard') }}" @class(['on' => request()->routeIs('admin.dashboard')])>Dashboard</a>
      @if (auth()->user()->hasPermission('leads.view'))<a href="{{ route('admin.leads.index') }}" @class(['on' => request()->routeIs('admin.leads.*')])>Prospek Investor</a>@endif
      @if (auth()->user()->hasPermission('traffic.view'))<a href="{{ route('admin.traffic') }}" @class(['on' => request()->routeIs('admin.traffic')])>Traffic Website</a>@endif
      @if (auth()->user()->hasPermission('content.manage'))<a href="{{ route('admin.content.edit') }}" @class(['on' => request()->routeIs('admin.content.*')])>Konten Situs</a>@endif
      @if (auth()->user()->hasPermission('units.manage'))<a href="{{ route('admin.units.index') }}" @class(['on' => request()->routeIs('admin.units.*')])>Tipe Unit &amp; Harga</a>@endif
      @if (auth()->user()->hasPermission('users.manage'))<a href="{{ route('admin.users.index') }}" @class(['on' => request()->routeIs('admin.users.*')])>Pengguna &amp; Izin</a>@endif
      <a href="{{ route('home') }}" target="_blank" rel="noopener">Lihat Website <span aria-hidden="true">↗</span></a>
    </nav>
    <form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit">Keluar</button></form>
  </aside>
  <main>
    @if (session('ok'))<div class="flash" role="status">{{ session('ok') }}</div>@endif
    @if ($errors->any())<div class="flash bad" role="alert">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    @yield('content')
  </main>
</div>
</body>
</html>
