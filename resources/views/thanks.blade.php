@extends('layouts.site')
@section('title', __('Terima kasih').' - Bale Haven')
@section('content')
<section class="center-page" @if ($leadId) data-lead-id="{{ $leadId }}" @endif><div class="wrap" style="max-width:560px">
  <div class="ico"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10"/></svg></div>
  <h1 class="h2">{{ __('Terima kasih') }}</h1>
  <p class="lead" style="margin-inline:auto">{{ $message }}</p>
  <p style="margin-top:28px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
    @if ($wa)<a class="btn btn-wa" href="{{ $wa }}" target="_blank" rel="noopener">{{ __('Lanjut ke WhatsApp') }}</a>@endif
    <a class="btn btn-outline-dark" href="{{ \App\Http\Middleware\SetLocale::pageUrl('home') }}">{{ __('Kembali ke beranda') }}</a>
  </p>
</div></section>
@endsection
