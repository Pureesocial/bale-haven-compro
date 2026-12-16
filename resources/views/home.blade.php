@extends('layouts.site')
@php
  use App\Support\Content as C;
  $hero = C::group('hero'); $ig = C::group('instagram'); $about = C::group('about'); $loc = C::group('location');
  $lease = C::group('leasehold'); $uh = C::group('units'); $pay = C::group('payment'); $prog = C::group('progress');
  $fac = C::group('facilities'); $fp = C::group('floorplan'); $gal = C::group('gallery'); $roi = C::group('roi');
  $mkt = C::group('market'); $dev = C::group('developer'); $mgmt = C::group('management'); $inq = C::group('inquiry');
  $contact = C::group('contact'); $hide = array_map('trim', explode(',', C::group('menu')['hidden_sections']));
  $inqRaw = C::group('inquiry', false);
  $section = $section ?? null;
  $show = fn (string $id) => $section !== null
    ? $section === $id
    : ! in_array($id, $hide, true) && ! in_array($id, ['roi', 'gallery', 'inquiry'], true);
  $rp = fn ($v) => C::rp($v);
  $jt = fn ($v) => C::jt($v);
  $floorNames = $units->flatMap(fn ($u) => collect($u->floors)->pluck('floor'))->unique()->values();
  $cats = $units->pluck('category')->unique()->values();
  $roiUnits = $units->filter(fn ($u) => ! empty($u->floors));
  $legacyDestinations = ['#roi' => \App\Http\Middleware\SetLocale::pageUrl('roi'), '#gallery' => \App\Http\Middleware\SetLocale::pageUrl('gallery'), '#inquiry' => \App\Http\Middleware\SetLocale::pageUrl('contact')];
@endphp
@section('title', strip_tags(match ($section) {
  'units' => $uh['title'], 'roi' => $roi['title'], 'gallery' => $gal['title'],
  'inquiry' => $inq['title'], default => $hero['title'],
}).' - Bale Haven')
@section('content')

@if ($section === null)
<script>
  (() => {
    const destinations = @json($legacyDestinations);
    if (destinations[location.hash]) location.replace(destinations[location.hash] + location.search + location.hash);
  })();
</script>
<section class="hero" id="top">
  <div class="hero-bg"><img src="{{ C::url($hero['image']) }}" alt="{{ __('Tampak Bale Haven of Kuta') }}"></div>
  <div class="wrap hero-in">
    <p class="hero-tag">{{ $hero['tag'] }}</p>
    <h1>{{ $hero['title'] }}</h1>
    <p class="hero-sub">{{ $hero['subtitle'] }}</p>
    <div class="hero-badges">
      @if ($hero['badge1'])<span>{{ $hero['badge1'] }}</span>@endif
      @if ($hero['badge2'])<span class="gold">{{ $hero['badge2'] }}</span>@endif
    </div>
    <div class="hero-cta">
      <a class="btn btn-primary" href="{{ \App\Http\Middleware\SetLocale::pageUrl('contact') }}">{{ $hero['cta1'] }}</a>
      <a class="btn btn-outline" href="{{ \App\Http\Middleware\SetLocale::pageUrl('contact', ['visit' => 1]) }}">{{ $hero['cta2'] }}</a>
    </div>
    <div class="hero-stats">
      @foreach ($hero['stats'] as $s)<div><b class="num">{{ $s['value'] }}</b><span>{{ $s['label'] }}</span></div>@endforeach
    </div>
    @if ($hero['note'])<p class="hero-note">{{ $hero['note'] }}</p>@endif
  </div>
</section>
@endif

@php
  // Link postingan yang berupa reel/post Instagram otomatis tampil sebagai video yang bisa diputar
  $isPlayable = fn ($u) => $u && (C::reelEmbed($u) || preg_match('~\.(mp4|webm)(\?|$)~i', $u));
  $igCards = collect($ig['items'])->reject(fn ($it) => $isPlayable($it['url'] ?? ''))->values();
  $reels = collect($ig['reels'] ?? [])
    ->merge(collect($ig['items'])->filter(fn ($it) => $isPlayable($it['url'] ?? ''))->map(fn ($it) => ['title' => $it['title'], 'url' => $it['url'], 'image' => $it['image'] ?? '']))
    ->filter(fn ($r) => ! empty($r['url']))->values();
@endphp

@if ($show('about'))
<section id="about"><div class="wrap split">
  <div class="reveal">
    <p class="eyebrow">{{ $about['eyebrow'] }}</p>
    <h2 class="h2">{{ $about['title'] }}</h2>
    <p class="lead">{{ $about['text'] }}</p>
    <div class="feat">
      @foreach ($about['features'] as $f)<div><b>{{ $f['title'] }}</b><span>{{ $f['text'] }}</span></div>@endforeach
    </div>
  </div>
  <div class="reveal"><img class="photo" src="{{ C::url($about['image']) }}" alt="{{ $about['title'] }}" loading="lazy"></div>
</div></section>
@endif

@if ($show('location'))
<section id="location" class="alt"><div class="wrap">
  <div class="section-head reveal"><p class="eyebrow">{{ $loc['eyebrow'] }}</p><h2 class="h2">{{ $loc['title'] }}</h2><p class="lead">{{ $loc['text'] }}</p></div>
  <div class="split reveal">
    <div>
      <div class="map" data-map data-hl="{{ app()->getLocale() }}" data-home="{{ $loc['center'] }}">
        <iframe class="map-frame" src="https://www.google.com/maps?q={{ rawurlencode($loc['center']) }}&amp;z=16&amp;hl={{ app()->getLocale() }}&amp;output=embed" title="{{ __('Peta lokasi Bale Haven') }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
      </div>
      <p class="map-actions">
        <a class="btn btn-dark" data-map-open href="{{ $loc['maps_url'] ?: 'https://www.google.com/maps?q='.rawurlencode($loc['center']) }}" data-default="{{ $loc['maps_url'] }}" target="_blank" rel="noopener">{{ __('Buka di Google Maps') }}</a>
        <button type="button" class="btn btn-outline-dark" data-map-reset hidden>{{ __('Kembali ke Bale Haven') }}</button>
      </p>
    </div>
    <ul class="near">
      @php $defaultQ = collect(C::defaults('location')['places'])->pluck('query', 'name'); $rawPlaces = C::group('location', false)['places']; @endphp
      @foreach ($loc['places'] as $p)
        @php $q = $p['query'] ?? $defaultQ[$rawPlaces[$loop->index]['name']] ?? ''; @endphp
        <li>@if (! empty($q))<button type="button" data-place="{{ $q }}"><span>{{ $p['name'] }}</span><b class="num">{{ $p['time'] }}</b></button>@else<div><span>{{ $p['name'] }}</span><b class="num">{{ $p['time'] }}</b></div>@endif</li>
      @endforeach
    </ul>
  </div>
</div></section>
@endif

@if ($show('leasehold'))
<section id="leasehold"><div class="wrap">
  <div class="section-head reveal"><p class="eyebrow">{{ $lease['eyebrow'] }}</p><h2 class="h2">{{ $lease['title'] }}</h2><p class="lead">{{ $lease['text'] }}</p></div>
  <div class="guar reveal">
    <div class="guar-big num">{{ $lease['big'] }}</div>
    <div><h3>{{ $lease['g_title'] }}</h3><p>{{ $lease['g_text'] }}</p><p>{{ __('marketing.direct_guarantee') }}</p></div>
  </div>
  <p class="fine-l">{{ $lease['note'] }}</p>
  <p class="fine-l">{{ __('marketing.lease_terms') }}</p>
</div></section>
@endif

@if ($show('units'))
<section id="units" class="alt"><div class="wrap">
  <div class="section-head reveal"><p class="eyebrow">{{ $uh['eyebrow'] }}</p>@if ($section === 'units')<h1 class="h2">{{ $uh['title'] }}</h1>@else<h2 class="h2">{{ $uh['title'] }}</h2>@endif<p class="lead">{{ $uh['text'] }}</p></div>
  @if ($cats->count() > 1)
  <div class="chips" role="group"   aria-label="{{ __('Filter tipe unit') }}">
      <button type="button" class="chip on" data-filter="*">{{ __('Semua') }}</button>
    @foreach ($cats as $cat)<button type="button" class="chip" data-filter="{{ $cat }}">{{ __($cat) }}</button>@endforeach
  </div>
  @endif
  <div class="ucards">
    @foreach ($units as $u)
      @php $left = collect($u->floors)->sum('remaining'); @endphp
      <article class="ucard" data-cat="{{ $u->category }}">
        @if ($u->images)
          <div class="unit-media" data-unit-media>
            <div class="media-frame">
              @foreach ($u->images as $i => $image)
                <img src="{{ C::url($image) }}" alt="{{ $u->display_label }} - {{ __('Foto :n', ['n' => $i + 1]) }}" loading="lazy" data-unit-image @if ($i) hidden @endif>
              @endforeach
            </div>
            @if (count($u->images) > 1)
              <div class="unit-photos" role="group" aria-label="{{ __('Pilih foto :name', ['name' => $u->display_label]) }}">
                @foreach ($u->images as $i => $image)
                  <button type="button" data-unit-photo="{{ $i }}" aria-label="{{ __('Foto :n', ['n' => $i + 1]) }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}">{{ $i + 1 }}</button>
                @endforeach
              </div>
            @endif
          </div>
        @endif
        <div class="ucard-b">
          <h3>{{ $u->display_label }}</h3>
          <p class="uprice num">{{ $u->price_label }}</p>
          @if ($fx = C::exchangeEstimate($u->price_from))
          <small>{{ $fx }} · <a href="https://api.frankfurter.dev/v1/2026-12-15?base=IDR&amp;symbols=USD,JPY,SGD" rel="noopener" target="_blank">{{ __('Estimasi kurs') }} · 15/12/2026</a></small>
          @endif
          @if ($u->description)<p class="udesc">{{ $u->description }}</p>@endif
          @if ($u->floors)
          <table class="mini"><thead><tr><th>{{ __('Lantai') }}</th><th>{{ __('Harga') }}</th>@if ($uh['show_stock'])<th>{{ __('Total') }}</th><th>{{ __('Sisa') }}</th>@endif</tr></thead><tbody>
            @foreach ($u->floors as $f)<tr><td>{{ __($f['floor']) }}</td><td class="num">{{ $jt($f['price']) }}</td>@if ($uh['show_stock'])<td class="num">{{ $f['total'] }}</td><td class="num">{{ $f['remaining'] }}</td>@endif</tr>@endforeach
          </tbody></table>
          @endif
          @if ($uh['show_stock'])
            <p class="ustock">            <span class="pill ok">{{ trans_choice(':n unit tersisa', $left, ['n' => $left]) }}</span>
                          @if ($u->booked_units || $u->contracted_units)<span class="pill">{{ __('Sudah Booking: :b · Sudah Kontrak: :c', ['b' => $u->booked_units, 'c' => $u->contracted_units]) }}</span>@endif</p>
          @endif
          <a class="btn btn-dark" href="{{ \App\Http\Middleware\SetLocale::pageUrl('contact', ['unit' => $u->label]) }}">{{ $uh['cta'] }}</a>
        </div>
      </article>
    @endforeach
  </div>

  @if ($uh['show_stock'])
  <div class="tscroll"><table class="sum">
    <thead><tr><th>{{ __('Tipe') }}</th><th>{{ __('Total') }}</th>@foreach ($floorNames as $fn)<th>{{ __($fn) }}</th>@endforeach<th>{{ __('Booking') }}</th><th>{{ __('Kontrak') }}</th><th>{{ __('Tersedia') }}</th></tr></thead>
    <tbody>
    @foreach ($units as $u)
      <tr><td>{{ $u->display_label }}</td><td class="num">{{ $u->total_units }}</td>
        @foreach ($floorNames as $fn)@php $row = collect($u->floors)->firstWhere('floor', $fn); @endphp<td class="num">{{ $row ? $row['total'] : '–' }}</td>@endforeach
        <td class="num">{{ $u->booked_units }}</td><td class="num">{{ $u->contracted_units }}</td><td class="num"><b>{{ collect($u->floors)->sum('remaining') }}</b></td></tr>
    @endforeach
    </tbody>
    <tfoot><tr><td>{{ __('Total Fase 1') }}</td><td class="num">{{ $units->sum('total_units') }}</td>@foreach ($floorNames as $floor)<td class="num">{{ $units->sum(fn ($unit) => collect($unit->floors)->where('floor', $floor)->sum('total')) }}</td>@endforeach<td class="num">{{ $units->sum('booked_units') }}</td><td class="num">{{ $units->sum('contracted_units') }}</td><td class="num">{{ $units->sum(fn ($u) => collect($u->floors)->sum('remaining')) }}</td></tr></tfoot>
  </table></div>
  <p class="fine-l">{{ __('Sudah Booking: :b unit · Sudah Kontrak: :c unit. Total unit Fase 1: :t.', ['b' => $units->sum('booked_units'), 'c' => $units->sum('contracted_units'), 't' => $units->sum('total_units')]) }}</p>
  @endif
  @if ($section === null)<p class="unit-page-link"><a class="btn btn-dark" href="{{ \App\Http\Middleware\SetLocale::pageUrl('units') }}">{{ $uh['page_cta'] }}</a></p>@endif
</div></section>
@endif

@if ($show('payment'))
<section id="payment"><div class="wrap split">
  <div class="reveal"><p class="eyebrow">{{ $pay['eyebrow'] }}</p><h2 class="h2">{{ $pay['title'] }}</h2><p class="lead">{{ $pay['text'] }}</p>
    <ol class="pplan">
      <li><i class="pp-n">1</i><div class="pp-w">{{ __('Booking fee') }}</div><div class="pp-v num">{{ $rp($pay['booking_fee']) }}</div><div class="pp-d">{{ $pay['description1'] }}</div></li>
      <li><i class="pp-n">2</i><div class="pp-w">{{ $pay['when2'] }}</div><div class="pp-v">{{ $pay['pct1'] }}%</div><div class="pp-d">{{ $pay['description2'] }}</div></li>
      <li><i class="pp-n">3</i><div class="pp-w">{{ $pay['when3'] }}</div><div class="pp-v">{{ $pay['pct2'] }}%</div><div class="pp-d">{{ $pay['description3'] }}</div></li>
      <li><i class="pp-n">4</i><div class="pp-w">{{ $pay['when4'] }}</div><div class="pp-v">{{ $pay['pct3'] }}%</div><div class="pp-d">{{ $pay['description4'] }}</div></li>
    </ol>
  </div>
  <div class="calc reveal" id="paycalc">
    <h3>{{ __('Simulasi Pembayaran') }}</h3>
    <label>{{ __('Tipe unit') }}<select data-unit></select></label>
    <label>{{ __('Lantai') }}<select data-floor></select></label>
    <dl class="out">
      <div><dt>{{ __('Harga unit') }}</dt><dd class="num" data-o="price"></dd></div>
      <div><dt>{{ __('Booking fee') }}</dt><dd class="num" data-o="bf"></dd></div>
      <div><dt>{{ $pay['when2'] }} ({{ $pay['pct1'] }}% − BF)</dt><dd class="num" data-o="p1"></dd></div>
      <div><dt>{{ $pay['when3'] }} ({{ $pay['pct2'] }}%)</dt><dd class="num" data-o="p2"></dd></div>
      <div><dt>{{ $pay['when4'] }} ({{ $pay['pct3'] }}%)</dt><dd class="num" data-o="p3"></dd></div>
    </dl>
    <p class="fine-l">{{ $pay['note'] }}</p>
  </div>
</div></section>
@endif

@if ($show('progress'))
<section id="progress" class="alt"><div class="wrap">
  <div class="section-head reveal"><p class="eyebrow">{{ $prog['eyebrow'] }}</p><h2 class="h2">{{ $prog['title'] }}</h2><p class="lead">{{ $prog['text'] }}</p></div>
  <ol class="tl reveal">
    @foreach ($prog['steps'] as $s)<li class="{{ $s['status'] }}"><b>{{ $s['title'] }}</b><span>{{ $s['text'] }}</span></li>@endforeach
  </ol>
  <div class="pgrid reveal">
    @foreach ($prog['photos'] as $p)<div class="media-frame"><img src="{{ C::url($p['image']) }}" alt="{{ $p['alt'] }}" loading="lazy"></div>@endforeach
  </div>
  @if ($prog['note'])<p class="fine-l">{{ $prog['note'] }}</p>@endif
</div></section>
@endif

@if ($show('instagram') && ($igCards->count() || $reels->count()))
<section class="ig" id="instagram"><div class="wrap">
  <div class="ig-head"><h2 class="h3">{{ $ig['title'] }}</h2><a href="{{ $ig['url'] }}" target="_blank" rel="noopener">{{ $ig['handle'] }}</a></div>
  @if ($igCards->count())
  <div class="ig-grid">
    @foreach ($igCards as $it)
      <a class="ig-card" href="{{ $it['url'] ?: $ig['url'] }}" target="_blank" rel="noopener">
        @if ($it['image'])<div class="media-frame"><img src="{{ C::url($it['image']) }}" alt="{{ $it['title'] }}" loading="lazy"></div>@endif
        <b>{{ $it['title'] }}</b><span>{{ $it['text'] }}</span>
      </a>
    @endforeach
  </div>
  @endif
  @if ($reels->count())
  <h3 class="reels-title">{{ __('Reels terbaru') }}</h3>
  <div class="reels">
    @foreach ($reels as $r)
      @php
        $embed = C::reelEmbed($r['url']);
        $video = ! $embed && preg_match('~\.(mp4|webm)(\?|$)~i', $r['url']);
        $label = $r['title'] ?: $ig['handle'];
      @endphp
      @if ($embed || $video)
      <figure class="reel" data-reel="{{ $embed ?: C::url($r['url']) }}" data-kind="{{ $video ? 'video' : 'frame' }}" data-title="{{ $label }}">
        <div class="reel-frame">
          @if ($r['image'])<img src="{{ C::url($r['image']) }}" alt="{{ $label }}" loading="lazy">@endif
          <button type="button" aria-label="{{ __('Putar :title', ['title' => $label]) }}"><span class="reel-play">{!! C::icon('player-play') !!}</span></button>
        </div>
        <figcaption><b>{{ $label }}</b><a href="{{ $r['url'] }}" target="_blank" rel="noopener">{{ __('Buka di Instagram') }}</a></figcaption>
      </figure>
      @else
      <figure class="reel">
        <a class="reel-frame" href="{{ $r['url'] }}" target="_blank" rel="noopener" aria-label="{{ $label }}">
          @if ($r['image'])<img src="{{ C::url($r['image']) }}" alt="{{ $label }}" loading="lazy">@endif
          <span class="reel-play">{!! C::icon('brand-instagram') !!}</span>
        </a>
        <figcaption><b>{{ $label }}</b></figcaption>
      </figure>
      @endif
    @endforeach
  </div>
  @endif
</div></section>
@endif

@if ($show('facilities'))
<section id="facilities"><div class="wrap">
  <div class="section-head reveal"><p class="eyebrow">{{ $fac['eyebrow'] }}</p><h2 class="h2">{{ $fac['title'] }}</h2><p class="lead">{{ $fac['text'] }}</p></div>
  @if ($fac['image'])<img class="photo wide reveal" src="{{ C::url($fac['image']) }}" alt="{{ __('Fasilitas Bale Haven') }}" loading="lazy">@endif
  <div class="fgrid">
    @foreach ($fac['items'] as $f)
      <figure class="reveal"><div class="media-frame"><img src="{{ C::url($f['image']) }}" alt="{{ $f['name'] }}" loading="lazy"></div><figcaption><b>{{ $f['name'] }}</b><span>{{ $f['phase'] }}</span></figcaption></figure>
    @endforeach
  </div>
</div></section>
@endif

@if ($show('floorplan') && count($fp['plans']))
<section id="floorplan" class="alt"><div class="wrap">
  <div class="section-head reveal"><p class="eyebrow">{{ $fp['eyebrow'] }}</p><h2 class="h2">{{ $fp['title'] }}</h2><p class="lead">{{ $fp['text'] }}</p></div>
  <div class="chips" role="tablist">
    @foreach ($fp['plans'] as $i => $p)<button type="button" role="tab" class="chip {{ $i === 0 ? 'on' : '' }}" data-tab="plan{{ $i }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}">{{ $p['name'] }}</button>@endforeach
  </div>
  @foreach ($fp['plans'] as $i => $p)
    <img class="photo wide tabp" id="plan{{ $i }}" data-group="plan" src="{{ C::floorPlanUrl($p['image']) }}" alt="{{ __('Denah :name', ['name' => $p['name']]) }}" loading="lazy" @if ($i) hidden @endif>
  @endforeach
</div></section>
@endif

@if ($show('gallery'))
<section id="gallery"><div class="wrap">
  <div class="section-head reveal"><p class="eyebrow">{{ $gal['eyebrow'] }}</p><h1 class="h2">{{ $gal['title'] }}</h1></div>
  <div class="ggrid">
    @foreach ($gal['items'] as $g)
      <figure class="reveal"><div class="media-frame"><img src="{{ C::url($g['image']) }}" alt="{{ $g['title'] }}" loading="lazy"></div><figcaption>{{ $g['title'] }}</figcaption></figure>
    @endforeach
  </div>
  @if ($gal['note'])<p class="fine-l">{{ $gal['note'] }}</p>@endif

  @if (count($gal['videos']))
  <div class="section-head" style="margin-top:56px"><p class="eyebrow">{{ $gal['v_eyebrow'] }}</p><h2 class="h2">{{ $gal['v_title'] }}</h2><p class="lead">{{ $gal['v_text'] }}</p></div>
  <div class="chips" role="tablist">
    @foreach ($gal['videos'] as $i => $v)<button type="button" role="tab" class="chip {{ $i === 0 ? 'on' : '' }}" data-tab="vid{{ $i }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}">{{ $v['title'] }}</button>@endforeach
  </div>
  @foreach ($gal['videos'] as $i => $v)
    <div class="vid tabp" id="vid{{ $i }}" data-group="vid" @if ($i) hidden @endif>
      <iframe title="{{ $v['title'] }}" data-src="{{ C::embed($v['url']) }}" allow="autoplay; fullscreen"></iframe>
    </div>
  @endforeach
  @endif
</div></section>
@endif

@if ($show('roi'))
<section id="roi" class="alt"><div class="wrap">
  <div class="section-head reveal"><p class="eyebrow">{{ $roi['eyebrow'] }}</p><h1 class="h2">{{ $roi['title'] }}</h1></div>
  @if ($roiUnits->count())
  <div class="roi reveal" id="roicalc">
    <div class="calc">
      <label>{{ $roi['unit_label'] }}<select data-unit></select></label>
      <label>{{ $roi['floor_label'] }}<select data-floor></select></label>
      <label>{{ $roi['occupancy_label'] }}: <b class="num" data-occ-l>65%</b><input type="range" data-occ min="65" max="85" step="1" value="65"></label>
      <dl class="out">
        <div><dt>{{ $roi['price_label'] }}</dt><dd class="num" data-o="price"></dd></div>
        <div><dt>{{ $roi['month_label'] }}</dt><dd class="num" data-o="month"></dd></div>
        <div><dt>{{ $roi['yield_label'] }}</dt><dd class="num" data-o="yield"></dd></div>
      </dl>
    </div>
    <div class="kpi">
      <div><span>{{ $roi['year_label'] }}</span><b class="num" data-o="year"></b></div>
      <div><span>{{ $roi['bep_label'] }}</span><b class="num" data-o="bep"></b></div>
      <div>      <span>{{ __('Tahun 1 (jaminan :p%)', ['p' => $roi['guarantee_pct']]) }}</span><b class="num" data-o="y1"></b></div>
            <div><span>{{ __('Kumulatif :y tahun', ['y' => $roi['lease_years']]) }}</span><b class="num" data-o="cum"></b></div>
    </div>
  </div>
  <div class="chart reveal" id="roichart" role="img" aria-label="{{ __('Grafik pendapatan kumulatif per tahun') }}"></div>
  <h3>{{ __('Kumulatif :y tahun', ['y'=>$roi['lease_years']]) }}</h3>
  <div class="scenarios">
    @foreach ([65, 75, 85] as $occ)<div><b>{{ $occ }}%</b><p data-scenario="{{ $occ }}">—</p></div>@endforeach
  </div>
  <p data-roi-missing hidden>{{ __('Proyeksi pendapatan unit ini belum tersedia.') }}</p>
  <a class="btn btn-dark" data-roi-contact href="{{ \App\Http\Middleware\SetLocale::pageUrl('contact', ['unit' => $roiUnits->first()->label]) }}">{{ __('Terima simulasi & price list via WhatsApp') }}</a>
  <p class="fine-l">{{ $roi['note'] }}</p>
  <p class="fine-l">{{ __('marketing.direct_guarantee') }}</p>

  <h3 style="margin-top:40px">{{ $roi['matrix_title'] }}</h3>
  <div class="tscroll"><table class="sum">
    <thead><tr><th>{{ __('Tipe') }}</th><th>65%</th><th>75%</th><th>80%</th><th>85%</th></tr></thead>
    <tbody>@foreach ($roiUnits as $u)<tr><td>{{ $u->display_label }}</td>@foreach ([65, 75, 80, 85] as $o)<td class="num">{{ isset($u->roi[$o]) ? $jt($u->roi[$o]) : '–' }}</td>@endforeach</tr>@endforeach</tbody>
  </table></div>
  <p class="fine-l">{{ $roi['matrix_note'] }}</p>
  @else
  <p>{{ $roi['empty'] }}</p>
  <p class="unit-page-link"><a class="btn btn-dark" href="{{ \App\Http\Middleware\SetLocale::pageUrl('contact') }}">{{ __('Hubungi Kami') }}</a></p>
  @endif
</div></section>
@endif

@if ($show('market'))
<section id="market"><div class="wrap split">
  <div class="reveal"><p class="eyebrow">{{ $mkt['eyebrow'] }}</p><h2 class="h2">{{ $mkt['title'] }}</h2><p class="lead">{{ $mkt['text'] }}</p><p class="fine-l">{{ $mkt['note'] }} <a href="{{ \App\Http\Middleware\SetLocale::pageUrl('roi') }}">{{ __('marketing.roi_link') }}</a></p></div>
  <div class="bigstat reveal"><b class="num">{{ $mkt['stat'] }}</b><span>{{ $mkt['stat_label'] }}</span></div>
</div></section>
@endif

@if ($show('developer'))
<section id="developer" class="alt"><div class="wrap split">
  <div class="reveal">
    <p class="eyebrow">{{ $dev['eyebrow'] }}</p>
    @if ($dev['logo'])<img class="dev-logo" src="{{ C::url($dev['logo']) }}" alt="{{ $dev['title'] }}">@endif
    <h2 class="h2">{{ $dev['title'] }}</h2><p class="lead">{{ $dev['text'] }}</p>
    @if ($dev['founder_photo'] && $dev['founder_message'] && $dev['founder_name'])
    <figure><img class="photo" src="{{ C::url($dev['founder_photo']) }}" alt="{{ $dev['founder_name'] }}" loading="lazy">
      <blockquote>{{ $dev['founder_message'] }}</blockquote><figcaption>{{ $dev['founder_name'] }}</figcaption></figure>
    @endif
    @if ($dev['testimonial'] && $dev['owner_name'])<figure><blockquote>{{ $dev['testimonial'] }}</blockquote><figcaption>{{ $dev['owner_name'] }}</figcaption></figure>@endif
    <ul class="port">
      @foreach ($dev['portfolio'] as $p)
        @php $photos = collect(range(1, 6))->map(fn ($n) => $p['photo'.$n] ?? '')->filter()->values(); @endphp
        <li class="proj">
          @if ($photos->count())
          <div class="proj-gallery" data-proj>
            <img class="proj-main" src="{{ C::url($photos[0]) }}" alt="{{ $p['name'] }}" loading="lazy">
            @if ($photos->count() > 1)
            <div class="proj-thumbs" role="group" aria-label="{{ __('Foto :name', ['name' => $p['name']]) }}">
              @foreach ($photos as $i => $ph)<button type="button" data-src="{{ C::url($ph) }}" aria-label="{{ __('Foto :n', ['n' => $i + 1]) }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"><img src="{{ C::url($ph) }}" alt="{{ $p['name'] }} · {{ __('Foto :n', ['n'=>$i+1]) }}" loading="lazy"></button>@endforeach
            </div>
            @endif
          </div>
          @endif
          <a href="{{ $p['url'] }}" target="_blank" rel="noopener"><b>{{ $p['name'] }}</b><span>{{ $p['desc'] }}</span></a>
        </li>
      @endforeach
    </ul>
    <p class="fine-l">{{ $dev['note'] }}</p>
    <p class="fine-l">    <b>{{ __('Kantor:') }}</b> <a href="{{ $dev['address_url'] }}" target="_blank" rel="noopener">{{ $dev['address'] }}</a>
          @if ($dev['website']) · <a href="{{ $dev['website'] }}" target="_blank" rel="noopener">{{ __('Website') }}</a>@endif</p>
  </div>
  <div class="reveal">@if ($dev['office'])<img class="photo" src="{{ C::url($dev['office']) }}" alt="{{ __('Kantor :name', ['name' => $dev['title']]) }}" loading="lazy">@endif</div>
</div></section>
@endif

@if ($show('management'))
<section id="management"><div class="wrap">
  <div class="section-head reveal"><p class="eyebrow">{{ $mgmt['eyebrow'] }}</p><h2 class="h2">{{ $mgmt['title'] }}</h2><p class="lead">{{ $mgmt['text'] }}</p></div>
  <div class="feat four reveal">@foreach ($mgmt['items'] as $f)<div><b>{{ $f['title'] }}</b><span>{{ $f['text'] }}</span></div>@endforeach</div>
  <p class="fine-l">{{ $mgmt['note'] }}</p>
</div></section>
@endif

@if ($section === null)
<section class="close-cta"><div class="wrap">
  <h2>{{ __('Fase 1 tersisa :n unit', ['n' => $units->sum(fn ($unit) => collect($unit->floors)->sum('remaining'))]) }}</h2>
  <a class="btn btn-primary" href="{{ \App\Http\Middleware\SetLocale::pageUrl('contact') }}">{{ __('Terima Price List') }}</a>
  @if ($url = C::waLink())<a class="btn btn-outline" href="{{ $url }}" target="_blank" rel="noopener">WhatsApp</a>@endif
</div></section>
@endif
@if ($show('inquiry'))
@php $visit = request()->boolean('visit'); @endphp
<section id="inquiry" class="inquiry"><div class="wrap split">
  <div>
    <p class="eyebrow">{{ $inq['eyebrow'] }}</p>
    <h1 class="h2">{{ $visit ? __('Jadwalkan Kunjungan') : $inq['title'] }}</h1>
    <p class="lead">{{ $inq['text'] }}</p>
  </div>
  <form class="form reveal" method="POST" action="{{ route('inquiry.store') }}" data-inquiry>
    @csrf
    <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
    @foreach (['utm_source','utm_campaign','utm_content','ad_code','fbclid','gclid'] as $k)
      <input type="hidden" name="{{ $k }}" data-track="{{ $k }}" value="{{ old($k) }}">
    @endforeach

    <div class="row">
      <div class="field @error('name') err @enderror"><label for="name">{{ $inq['name_label'] }}</label>
        <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>
        @error('name')<div class="err-msg">{{ $message }}</div>@enderror</div>
      <div class="field @error('whatsapp') err @enderror"><label for="wa">{{ $inq['whatsapp_label'] }}</label>
        <select aria-label="{{ __('Kode negara') }}" name="dial" required>
          @foreach (['62','1','81','86','82','7','33','65','61','44','60','91','852','886','49','971','other'] as $prefix)
            <option value="{{ $prefix }}" @selected(old('dial', ['ja'=>'81','ru'=>'7','en'=>'1','zh'=>'86','ko'=>'82','fr'=>'33'][app()->getLocale()] ?? '62') == $prefix)>{{ $prefix === 'other' ? '+…' : '+'.$prefix }}</option>
          @endforeach
        </select>
        <input id="wa" name="whatsapp" type="tel" inputmode="tel" placeholder="812 3456 7890" value="{{ old('whatsapp') }}" autocomplete="tel" required>
        @error('whatsapp')<div class="err-msg">{{ $message }}</div>@enderror</div>
    </div>

    @if ($visit)
    <input type="hidden" name="visit" value="1">
    <label class="field">{{ __('Tanggal kunjungan') }}<input type="date" name="visit_date" required min="{{ today()->toDateString() }}" value="{{ old('visit_date') }}"></label>
    <label class="field">{{ __('Jenis kunjungan') }}<select name="visit_mode" required>
      @foreach (['site'=>'Jl. Kubu Anyar, Kuta', 'office'=>'Jl. Tukad Batanghari No. 3', 'online'=>__('Konsultasi online')] as $value=>$label)<option value="{{ $value }}" @selected(old('visit_mode') === $value)>{{ $label }}</option>@endforeach
    </select></label>
    @error('visit_date')<p role="alert">{{ $message }}</p>@enderror
    @error('visit_mode')<p role="alert">{{ $message }}</p>@enderror
    @endif
    <fieldset class="field optset @error('purpose') err @enderror"><legend>{{ $inq['purpose_label'] }}</legend>
      <div class="opts">@foreach ($inq['purposes'] as $k => $option) @php $o = $inqRaw['purposes'][$k]['label']; @endphp<label class="opt"><input type="radio" name="purpose" value="{{ $o }}" @checked(old('purpose') === $o)><span>{{ $option['label'] }}</span></label>@endforeach</div>
      @error('purpose')<div class="err-msg">{{ $message }}</div>@enderror</fieldset>

    <div class="field @error('unit_interest') err @enderror"><label for="unit">{{ $inq['unit_label'] }}</label>
      <select id="unit" name="unit_interest" required>
        <option value="" @selected(! old('unit_interest', request('unit'))) disabled>{{ $inq['unit_placeholder'] }}</option>
        @foreach ($units as $u)<option value="{{ $u->label }}" @selected(old('unit_interest', request('unit')) === $u->label)>{{ $u->display_label }}</option>@endforeach
      </select>
      @error('unit_interest')<div class="err-msg">{{ $message }}</div>@enderror</div>

    @if (count($inq['budgets']))
    <fieldset class="field optset @error('budget') err @enderror">    <legend>{{ $inq['budget_label'] }} <i>{{ __('(opsional)') }}</i></legend>
          <div class="opts">@foreach ($inq['budgets'] as $k => $option) @php $o = $inqRaw['budgets'][$k]['label']; @endphp<label class="opt"><input type="radio" name="budget" value="{{ $o }}" @checked(old('budget') === $o)><span>{{ $option['label'] }}</span></label>@endforeach</div>
      @error('budget')<div class="err-msg">{{ $message }}</div>@enderror</fieldset>
    @endif

    @if (count($inq['timelines']))
    <fieldset class="field optset @error('timeline') err @enderror">    <legend>{{ $inq['timeline_label'] }} <i>{{ __('(opsional)') }}</i></legend>
          <div class="opts">@foreach ($inq['timelines'] as $k => $option) @php $o = $inqRaw['timelines'][$k]['label']; @endphp<label class="opt"><input type="radio" name="timeline" value="{{ $o }}" @checked(old('timeline') === $o)><span>{{ $option['label'] }}</span></label>@endforeach</div>
      @error('timeline')<div class="err-msg">{{ $message }}</div>@enderror</fieldset>
    @endif

    <label class="check"><input type="checkbox" name="privacy_consent" value="1" required @checked(old('privacy_consent'))>
      <span>{{ $inq['consent'] }} <a href="{{ \App\Http\Middleware\SetLocale::pageUrl('privacy') }}" target="_blank">{{ __('Kebijakan Privasi') }}</a>.</span></label>
    @error('privacy_consent')<div class="err-msg" style="margin:-14px 0 16px">{{ $message }}</div>@enderror

    <button class="btn btn-dark" type="submit">{{ $visit ? __('Jadwalkan Kunjungan') : $inq['button'] }}</button>
    <p class="fine">{{ $inq['privacy_note'] }}</p>
  </form>
</div></section>
@endif
@endsection

@push('scripts')
@php
  $bh = [
    'locale' => app()->getLocale(),
    't' => [
      'sending' => __('Mengirim…'), 'years' => __(':n tahun'), 'year' => __('Tahun :n'), 'bep' => __('Harga unit - BEP'), 'juta' => __('juta'), 'miliar' => __('miliar'),
    ],
    'units' => $units->map(fn ($u) => ['label' => $u->display_label, 'key' => $u->label, 'floors' => collect($u->floors ?? [])->map(fn ($f) => array_merge($f, ['floor' => __($f['floor'])]))->all(), 'roi' => $u->roi ?: null])->values()->all(),
    'pay' => ['bf' => (float) $pay['booking_fee'], 'p1' => (float) $pay['pct1'], 'p2' => (float) $pay['pct2'], 'p3' => (float) $pay['pct3']],
    'roi' => ['g' => (float) $roi['guarantee_pct'], 'years' => (int) $roi['lease_years']],
  ];
@endphp
<script>window.BH = @json($bh);</script>
@endpush
