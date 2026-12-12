@extends('layouts.site')
@section('title', __('privacy.title').' - Bale Haven')
@section('content')
<div class="wrap"><article class="prose">
  <h1>{{ __('privacy.title') }}</h1>
  <p>{{ __('privacy.intro') }}</p>
  @foreach (['data', 'purpose', 'storage', 'rights', 'tracking'] as $section)
    <h2>{{ __("privacy.$section.title") }}</h2>
    <p>{{ __("privacy.$section.body") }}</p>
  @endforeach
</article></div>
@endsection
