@extends('layouts.site')
@php($faq = \App\Support\Content::group('faq-'.app()->getLocale(), false))
@section('title', $faq['title'].' - Bale Haven')
@section('content')
<div class="wrap"><article class="prose">
  <h1>{{ $faq['title'] }}</h1>
  @foreach ($faq['items'] as $item)
    <details><summary>{{ $item['question'] }}</summary><p>{{ $item['answer'] }}</p></details>
  @endforeach
</article></div>
<p style="text-align:center;padding-bottom:60px"><a class="btn btn-dark" href="{{ \App\Http\Middleware\SetLocale::pageUrl('contact', ['visit'=>1]) }}">{{ __('Jadwalkan Kunjungan') }}</a></p>
@endsection
