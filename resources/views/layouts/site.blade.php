<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
@include('partials.icons')
@php
  $pageTitle = trim($__env->yieldContent('title', __('Bale Haven Apartments - Investasi Leasehold di Kuta, Bali')));
  $pageDescription = trim($__env->yieldContent('description', __('Apartemen leasehold fully furnished di Kuta, Bali. Konstruksi sedang berjalan — target selesai Januari 2028.')));
  $socialImage = \App\Support\Content::url(\App\Support\Content::group('hero')['image']);
@endphp
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDescription }}">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDescription }}">
@if ($socialImage)<meta property="og:image" content="{{ $socialImage }}">@endif
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
<link rel="stylesheet" href="{{ asset('css/home.css') }}?v={{ filemtime(public_path('css/home.css')) }}">
@php($page = explode('.', request()->route()->getName() ?? '')[0])
@if (isset(\App\Http\Middleware\SetLocale::SLUGS['id'][$page]))
@foreach (array_keys(\App\Http\Middleware\SetLocale::LOCALES) as $code)
<link rel="alternate" hreflang="{{ $code }}" href="{{ \App\Http\Middleware\SetLocale::pageUrl($page, [], $code) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ route($page) }}">
@endif
@if (config('balehaven.gtm_id'))
<script>window.bhGtm=true;(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',{{ Illuminate\Support\Js::from(config('balehaven.gtm_id')) }});</script>
@elseif (config('balehaven.ga4_id'))
<script async src="https://www.googletagmanager.com/gtag/js?id={{ config('balehaven.ga4_id') }}"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config',{{ Illuminate\Support\Js::from(config('balehaven.ga4_id')) }});</script>
@endif
@if (config('balehaven.meta_pixel_id'))
<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init',{{ Illuminate\Support\Js::from(config('balehaven.meta_pixel_id')) }});fbq('track','PageView');</script>
@endif
</head>
<body>
@if (config('balehaven.meta_pixel_id'))<noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id={{ config('balehaven.meta_pixel_id') }}&amp;ev=PageView&amp;noscript=1" alt=""></noscript>@endif
@if (config('balehaven.gtm_id'))<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ config('balehaven.gtm_id') }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>@endif
<a class="skip" href="#main">{{ __('Lewati ke konten') }}</a>
@include('partials.header')
<main id="main" tabindex="-1">
@yield('content')
</main>
@include('partials.footer')
<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
<script src="{{ asset('js/analytics.js') }}?v={{ filemtime(public_path('js/analytics.js')) }}" defer></script>
@stack('scripts')
</body>
</html>
