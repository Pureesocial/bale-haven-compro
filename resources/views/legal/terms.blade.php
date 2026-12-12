@extends('layouts.site')
@section('title', __('terms.title').' - Bale Haven')
@section('content')
<div class="wrap"><article class="prose">
  <h1>{{ __('terms.title') }}</h1>
  @foreach (['information', 'ownership', 'guarantee', 'schedule', 'inquiry'] as $section)
    <h2>{{ __("terms.$section.title") }}</h2>
    <p>{{ __("terms.$section.body") }}</p>
    @if ($section === 'guarantee')<p>{{ __('marketing.direct_guarantee') }}</p>@endif
  @endforeach
</article></div>
@endsection
