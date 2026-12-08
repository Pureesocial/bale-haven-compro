@php($m = \App\Support\Content::group('menu'))
<header class="bh-head">
  <div class="bh-nav">
    <a class="bh-logo" href="{{ route('home') }}" aria-label="Bale Haven Apartments"><img src="{{ \App\Support\Content::url($m['logo']) }}" alt="Bale Haven Apartments — Kuta, Bali"></a>
    <nav id="mainnav" class="bh-links" aria-label="Menu utama">
      @foreach ($m['nav'] as $n)
        @if (! empty($n['show']))<a href="{{ \App\Support\Content::navigationUrl($n['anchor']) }}">{{ $n['label'] }}</a>@endif
      @endforeach
      <a class="bh-cta-m" href="{{ route('contact') }}">{{ $m['cta_label'] }}</a>
    </nav>
    <a class="bh-cta" href="{{ route('contact') }}">{{ $m['cta_label'] }}</a>
    <button class="bh-burger" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="mainnav"><span></span><span></span><span></span></button>
  </div>
</header>
