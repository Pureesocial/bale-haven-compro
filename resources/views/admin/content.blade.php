@extends('admin.layout')
@section('title', 'Konten Situs')
@section('content')
@php
  $isFaq = str_starts_with($group, 'faq-');
  $faqGroup = $isFaq ? $group : 'faq-id';
  $faqLocale = substr($faqGroup, 4);
  $contentSections = [
    'Umum' => [
      'menu' => ['Semua halaman', 'Logo, navigasi, dan tombol pada header.', route('home')],
      'contact' => ['Semua halaman', 'Informasi kontak, media sosial, dan bagian paling bawah website.', route('home').'#footer'],
    ],
    'Beranda' => [
      'hero' => ['Beranda: bagian paling atas', 'Foto latar, judul utama, angka ringkas, dan tombol pembuka.', route('home').'#top'],
      'instagram' => ['Beranda: setelah bagian atas', 'Judul, kartu postingan, dan video Reels Instagram. Untuk reels, tempel link reel (instagram.com/reel/...) atau link file .mp4.', route('home').'#instagram'],
      'about' => ['Beranda: Tentang', 'Profil singkat dan keunggulan Bale Haven.', route('home').'#about'],
      'location' => ['Beranda: Lokasi', 'Peta, alamat, dan jarak ke tempat terdekat.', route('home').'#location'],
      'leasehold' => ['Beranda: Leasehold & Jaminan', 'Penjelasan leasehold dan jaminan pendapatan.', route('home').'#leasehold'],
      'payment' => ['Beranda: Skema Pembayaran', 'Tahapan pembayaran dan keterangan simulasi.', route('home').'#payment'],
      'progress' => ['Beranda: Progres Pembangunan', 'Tahapan pembangunan dan foto dokumentasi.', route('home').'#progress'],
      'facilities' => ['Beranda: Fasilitas', 'Foto dan daftar fasilitas.', route('home').'#facilities'],
      'floorplan' => ['Beranda: Denah', 'Gambar denah per lantai.', route('home').'#floorplan'],
      'market' => ['Beranda: Potensi Pasar', 'Informasi potensi pasar sewa.', route('home').'#market'],
      'developer' => ['Beranda: Developer', 'Profil, legalitas, dan portofolio developer. Di daftar Portofolio proyek, unggah hingga 6 gambar per proyek (Foto 1 sampai Foto 6, SORA Renon dan SORA Sanur masing-masing). Foto 1 jadi gambar utama, sisanya thumbnail.', route('home').'#developer'],
      'management' => ['Beranda: Property Management', 'Informasi layanan pengelolaan properti.', route('home').'#management'],
    ],
    'Halaman lainnya' => [
      $faqGroup => ['Halaman FAQ', 'Tambah, ubah, hapus, atau urutkan pertanyaan untuk bahasa yang dipilih.', \App\Http\Middleware\SetLocale::pageUrl('faq', [], $faqLocale)],
      'units' => ['Beranda dan halaman Unit & Harga', 'Judul, pengantar, dan tombol pada bagian unit.', route('units')],
      'roi' => ['Halaman Kalkulator ROI', 'Label, catatan, dan pengaturan umum kalkulator.', route('roi')],
      'gallery' => ['Halaman Galeri', 'Foto, keterangan, dan video tur.', route('gallery')],
      'inquiry' => ['Halaman Hubungi Kami', 'Teks, label, dan pilihan pada formulir investor.', route('contact')],
    ],
  ];
  $currentSection = collect($contentSections)->first(fn ($items) => isset($items[$group]))[$group];
  $hiddenSections = array_map('trim', explode(',', \App\Support\Content::group('menu')['hidden_sections']));
@endphp
<div class="top content-top">
  <div><p class="page-path">Website / Konten Situs</p><h1>Konten Situs</h1><p class="page-description">Pilih bagian website yang ingin Anda ubah.</p></div>
  <a class="btn ghost" href="{{ $currentSection[2] }}" target="_blank" rel="noopener">Lihat bagian di website ↗</a>
</div>
<div class="content-workspace">
<nav class="content-nav" aria-label="Bagian konten website">
  <div class="content-nav-title">Bagian website</div>
  @foreach ($contentSections as $category => $items)
    <details @if (isset($items[$group])) open @endif>
      <summary>{{ $category }}</summary>
      <div class="content-nav-links">
        @foreach ($items as $k => $item)
          <a href="{{ route('admin.content.edit', $k) }}" @class(['on' => $k === $group]) @if ($k === $group) aria-current="page" @endif>{{ $groups[$k]['label'] }}</a>
        @endforeach
      </div>
    </details>
  @endforeach
</nav>
<div class="content-editor">
<div class="editor-heading">
  <p class="editor-location">{{ $currentSection[0] }}</p>
  <h2>{{ $schema['label'] }}</h2>
  <p>{{ $currentSection[1] }}</p>
  <p class="preview-note">Tautan website menampilkan versi yang sudah disimpan.</p>
</div>
@if ($isFaq)
  <nav class="range" aria-label="Bahasa FAQ">
    @foreach (\App\Http\Middleware\SetLocale::LOCALES as $code => $language)
      <a href="{{ route('admin.content.edit', 'faq-'.$code) }}" lang="{{ $code }}" @class(['on' => $code === $faqLocale]) @if ($code === $faqLocale) aria-current="page" @endif>{{ $language }}</a>
    @endforeach
  </nav>
  <p>Perubahan hanya berlaku untuk FAQ bahasa {{ \App\Http\Middleware\SetLocale::LOCALES[$faqLocale] }}.</p>
@endif
@if (! in_array($group, ['menu', 'contact', 'hero', 'inquiry'], true) && in_array($group, $hiddenSections, true))
  <div class="flash bad" role="status">Bagian ini sedang disembunyikan melalui Menu &amp; Logo. Pratinjau mungkin tidak tersedia.</div>
@endif
@if (($group === 'roi' || $group === 'units') && auth()->user()->hasPermission('units.manage'))
  <div class="editor-help">Harga, jumlah unit, lantai, foto, dan angka ROI per tipe diatur di <a href="{{ route('admin.units.index') }}">Tipe Unit &amp; Harga</a>.</div>
@elseif ($group === 'roi' || $group === 'units')
  <div class="editor-help">Harga, jumlah unit, lantai, foto, dan angka ROI per tipe diatur di menu Tipe Unit &amp; Harga oleh pengguna yang memiliki izin.</div>
@elseif ($group === 'inquiry')
  <div class="editor-help">Pilihan formulir berlaku untuk prospek baru. Data prospek yang sudah tersimpan tetap sama.</div>
@endif
<form class="panel content-form" method="POST" enctype="multipart/form-data" action="{{ route('admin.content.update', $group) }}" data-contentform>
  @csrf @method('PUT')
  <div class="form-heading"><h3>Isi konten</h3><p>Ubah informasi di bawah, lalu simpan perubahan.</p></div>
  <div class="cfields">
  @foreach ($schema['fields'] as $key => $f)
    @include('admin._field', ['f' => $f, 'key' => $key, 'name' => "values[$key]", 'fileName' => "files[$key]", 'val' => old("values.$key", $values[$key] ?? '')])
  @endforeach
  </div>
  <div class="form-actions"><button class="btn" type="submit">Simpan perubahan</button><span>Perubahan berlaku setelah disimpan.</span></div>
</form>
</div>
</div>
<script>
var contentForm = document.querySelector('[data-contentform]');
var contentChanged = false;
contentForm.addEventListener('input', function () { contentChanged = true; });
contentForm.addEventListener('change', function () { contentChanged = true; });
contentForm.addEventListener('submit', function () { contentChanged = false; });
window.addEventListener('beforeunload', function (e) {
  if (!contentChanged) return;
  e.preventDefault();
  e.returnValue = '';
});
document.querySelectorAll('[data-list]').forEach(function (L) {
  var rows = L.querySelector('[data-rows]'), tpl = L.querySelector('[data-tpl]');
  function reindex() {
    rows.querySelectorAll(':scope > [data-row]').forEach(function (r, i) {
      r.querySelectorAll('[name]').forEach(function (el) {
        el.name = el.name.replace(/^(values|files)\[([^\]]+)\]\[[^\]]*\]/, '$1[$2][' + i + ']');
      });
    });
  }
  L.querySelector('[data-add]').onclick = function () {
    var n = rows.children.length + 1000 + Math.floor(Math.random() * 1000);
    rows.insertAdjacentHTML('beforeend', tpl.innerHTML.replace(/__i__/g, n));
    reindex();
    contentChanged = true;
  };
  rows.addEventListener('click', function (e) {
    var row = e.target.closest('[data-row]'); if (!row || row.parentNode !== rows) return;
    if (e.target.closest('[data-del]')) { row.remove(); reindex(); }
    if (e.target.closest('[data-up]') && row.previousElementSibling) { rows.insertBefore(row, row.previousElementSibling); reindex(); }
    if (e.target.closest('[data-down]') && row.nextElementSibling) { rows.insertBefore(row.nextElementSibling, row); reindex(); }
    if (e.target.closest('[data-del], [data-up], [data-down]')) contentChanged = true;
  });
});
document.addEventListener('change', function (e) {
  var box = e.target.closest('.imgf'); if (!box) return;
  if (e.target.matches('[data-file]') && e.target.files[0]) box.querySelector('[data-prev]').src = URL.createObjectURL(e.target.files[0]);
  if (e.target.matches('[data-clear]')) box.querySelector('[data-path]').value = e.target.checked ? '' : box.querySelector('[data-path]').dataset.orig;
});
</script>
@endsection
