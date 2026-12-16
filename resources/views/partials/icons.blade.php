@php $iv = '?v='.filemtime(public_path('favicon.ico')); @endphp
<link rel="icon" href="{{ asset('favicon.ico') }}{{ $iv }}" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}{{ $iv }}">
<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icon-192.png') }}{{ $iv }}">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}{{ $iv }}">
<meta name="theme-color" content="#193425">
