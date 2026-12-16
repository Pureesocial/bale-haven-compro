@extends('admin.layout')
@section('title', 'Traffic Website')
@section('content')
@php
  $max = max(1, $series->max('visitors'));
  $names = ['ID' => 'Indonesia', 'AU' => 'Australia', 'SG' => 'Singapura', 'MY' => 'Malaysia', 'JP' => 'Jepang', 'KR' => 'Korea Selatan', 'CN' => 'Tiongkok', 'HK' => 'Hong Kong', 'TW' => 'Taiwan', 'IN' => 'India', 'TH' => 'Thailand', 'VN' => 'Vietnam', 'PH' => 'Filipina', 'US' => 'Amerika Serikat', 'CA' => 'Kanada', 'GB' => 'Inggris', 'DE' => 'Jerman', 'FR' => 'Prancis', 'NL' => 'Belanda', 'IT' => 'Italia', 'ES' => 'Spanyol', 'RU' => 'Rusia', 'AE' => 'Uni Emirat Arab', 'SA' => 'Arab Saudi', 'NZ' => 'Selandia Baru', 'BR' => 'Brasil', 'CH' => 'Swiss', 'SE' => 'Swedia', 'NO' => 'Norwegia', 'DK' => 'Denmark', 'BE' => 'Belgia', 'AT' => 'Austria', 'PL' => 'Polandia', 'TR' => 'Turki', 'ZA' => 'Afrika Selatan', 'UA' => 'Ukraina', 'KZ' => 'Kazakhstan'];
  $countryName = function ($cc) use ($names) {
      if (! $cc) { return 'Tidak diketahui'; }
      return $names[$cc] ?? (class_exists(\Locale::class) ? (\Locale::getDisplayRegion('-'.$cc, 'id') ?: $cc) : $cc);
  };
  $countryLabels = $countries->mapWithKeys(fn ($c) => [$c->k => $countryName($c->k)])->all();
  $deviceLabels = ['mobile' => 'Ponsel', 'tablet' => 'Tablet', 'desktop' => 'Desktop'];
  $placeLabels = ['fab' => 'Tombol WhatsApp melayang', 'footer' => 'Footer', 'header' => 'Header', 'hero' => 'Hero (atas beranda)', 'page' => 'Halaman (umum)', 'thanks' => 'Halaman terima kasih'];
  $localeLabels = collect($localeNames)->all();
  $n = fn ($v) => number_format($v, 0, ',', '.');
  $rate = fn ($a, $b) => $b ? rtrim(rtrim(number_format($a / $b * 100, 1, ',', '.'), '0'), ',').'%' : '-';
@endphp
<div class="top"><h1>Traffic Website</h1>
  <div class="range" role="group" aria-label="Rentang waktu">
    @foreach ($ranges as $d => $label)<a href="{{ route('admin.traffic', ['range' => $d]) }}" @class(['on' => $days === $d]) @if ($days === $d) aria-current="true" @endif>{{ $label }}</a>@endforeach
  </div>
</div>
<p class="muted" style="margin:-8px 0 20px">
  Pengunjung dihitung unik per hari (tanpa cookie, tanpa menyimpan IP). Bot dan pengguna CMS tidak dihitung.
  @if ($since)Pencatatan dimulai {{ $since->translatedFormat('d M Y H:i') }}.@else Belum ada data tercatat; data muncul setelah ada pengunjung.@endif
</p>
<div class="kpis">
  <div class="kpi"><small>Pengunjung</small><b class="num">{{ $n($visitors) }}</b></div>
  <div class="kpi"><small>Tampilan halaman</small><b class="num">{{ $n($pageviews) }}</b></div>
  <div class="kpi"><small>Halaman / pengunjung</small><b class="num">{{ $visitors ? number_format($pageviews / $visitors, 1, ',', '.') : '-' }}</b></div>
  <div class="kpi"><small>Klik WhatsApp</small><b class="num">{{ $n($waClicks) }}</b></div>
  <div class="kpi"><small>Prospek (form)</small><b class="num">{{ $n($leads) }}</b></div>
  <div class="kpi"><small>Konversi (WA + form)</small><b class="num">{{ $rate($waVisitors + $leads, $visitors) }}</b></div>
  <div class="kpi"><small>Aktif 30 menit terakhir</small><b class="num">{{ $n($online) }}</b></div>
</div>

<div class="panel"><h2>Pengunjung per hari</h2>
  <div class="spark" role="img" aria-label="Grafik pengunjung per hari">
    @foreach ($series as $p)
      <div class="col" title="{{ \Illuminate\Support\Carbon::parse($p['date'])->translatedFormat('d M Y') }}: {{ $p['visitors'] }} pengunjung, {{ $p['views'] }} tampilan">
        <i style="height:{{ $p['visitors'] ? max(3, round($p['visitors'] / $max * 100)) : 0 }}%"></i>
        @if ($series->count() <= 31 || $loop->iteration % 7 === 1)<span>{{ \Illuminate\Support\Carbon::parse($p['date'])->format('d/m') }}</span>@endif
      </div>
    @endforeach
  </div>
</div>

<div class="cols">
  <div class="panel"><h2>Halaman terpopuler</h2>
    <div class="tw"><table><thead><tr><th>Halaman</th><th class="num">Tampilan</th><th class="num">Pengunjung</th></tr></thead><tbody>
    @forelse ($pages as $p)<tr><td>{{ $p->k }}</td><td class="num">{{ $n($p->n) }}</td><td class="num">{{ $n($p->v) }}</td></tr>
    @empty<tr><td colspan="3" class="empty">Belum ada data.</td></tr>@endforelse
    </tbody></table></div></div>
  @include('admin.traffic._list', ['title' => 'Sumber traffic', 'rows' => $sources, 'total' => $visitors, 'labels' => ['direct' => 'Langsung', '(internal)' => 'Lanjutan sesi']])
</div>

<div class="grid2">
  @include('admin.traffic._list', ['title' => 'Negara', 'rows' => $countries, 'total' => $visitors, 'labels' => $countryLabels])
  @include('admin.traffic._list', ['title' => 'Perangkat', 'rows' => $devices, 'total' => $visitors, 'labels' => $deviceLabels])
  @include('admin.traffic._list', ['title' => 'Browser', 'rows' => $browsers, 'total' => $visitors, 'labels' => []])
  @include('admin.traffic._list', ['title' => 'Sistem operasi', 'rows' => $systems, 'total' => $visitors, 'labels' => []])
  @include('admin.traffic._list', ['title' => 'Bahasa halaman', 'rows' => $locales, 'total' => $visitors, 'labels' => $localeLabels])
  @include('admin.traffic._list', ['title' => 'Klik WhatsApp per posisi tombol', 'rows' => $placements, 'total' => $waClicks, 'labels' => $placeLabels])
</div>
@endsection
