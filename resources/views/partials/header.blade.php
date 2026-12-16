@php
  $m = \App\Support\Content::group('menu');
  $locales = \App\Http\Middleware\SetLocale::LOCALES;
  $current = app()->getLocale();
@endphp
<header class="bh-head">
  <div class="bh-nav">
    <a class="bh-logo" href="{{ \App\Http\Middleware\SetLocale::pageUrl('home') }}" aria-label="Bale Haven Apartment"><img src="{{ \App\Support\Content::url($m['logo']) }}" alt="Bale Haven Apartment"></a>
    <nav id="mainnav" class="bh-links" aria-label="{{ __('Menu utama') }}">
      @foreach ($m['nav'] as $n)
        @if (! empty($n['show']))<a href="{{ \App\Support\Content::navigationUrl($n['anchor']) }}">{{ $n['label'] }}</a>@endif
      @endforeach
      <a class="bh-cta-m" href="{{ \App\Http\Middleware\SetLocale::pageUrl('contact') }}">{{ $m['cta_label'] }}</a>
    </nav>
    <a class="bh-cta" href="{{ \App\Http\Middleware\SetLocale::pageUrl('contact') }}">{{ $m['cta_label'] }}</a>
    <details class="lang">
      <summary aria-label="{{ __('Pilih bahasa') }}">{!! \App\Support\Content::icon('world') !!}<span>{{ strtoupper($current) }}</span></summary>
      <ul>
        @foreach ($locales as $code => $name)
          <li><a href="{{ route('lang', ['locale'=>$code, 'page'=>explode('.', request()->route()->getName() ?? 'home')[0] === 'inquiry' ? 'home' : explode('.', request()->route()->getName() ?? 'home')[0]] + request()->only(['unit','visit'])) }}" lang="{{ $code }}" hreflang="{{ $code }}" @if ($code === $current) aria-current="true" @endif>{{ $name }}</a></li>
        @endforeach
      </ul>
    </details>
    <button class="bh-burger" type="button" aria-label="{{ __('Buka menu') }}" aria-expanded="false" aria-controls="mainnav"><span></span><span></span><span></span></button>
  </div>
</header>
