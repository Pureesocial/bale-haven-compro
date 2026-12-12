@extends('layouts.site')
@section('title', __('faq.title').' - Bale Haven')
@section('content')
<div class="wrap"><article class="prose">
  <h1>{{ __('faq.title') }}</h1>
  <details><summary>{{ __('marketing.lease_question') }}</summary><p>{{ __('marketing.lease_terms') }}</p></details>
  @foreach (['leasehold', 'handover', 'payment', 'guarantee', 'response'] as $section)
    <details><summary>{{ __("faq.$section.question") }}</summary><p>{{ __("faq.$section.answer") }}</p></details>
  @endforeach
</article></div>
<p style="text-align:center;padding-bottom:60px"><a class="btn btn-dark" href="{{ route('home') }}#minat">{{ __('Jadwalkan Kunjungan') }}</a></p>
@endsection
