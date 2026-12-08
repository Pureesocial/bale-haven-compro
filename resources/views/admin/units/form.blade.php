@extends('admin.layout')
@section('title', $unit->exists ? 'Edit Tipe Unit' : 'Tambah Tipe Unit')
@section('content')
<div class="top"><h1>{{ $unit->exists ? 'Edit Tipe Unit' : 'Tambah Tipe Unit' }}</h1><a class="btn ghost" href="{{ route('admin.units.index') }}">Kembali</a></div>
<form class="panel" method="POST" enctype="multipart/form-data"
  action="{{ $unit->exists ? route('admin.units.update', $unit) : route('admin.units.store') }}">
  @csrf @if ($unit->exists) @method('PUT') @endif
  <div class="grid2" style="margin-bottom:16px">
    <label class="field">Nama tipe<input name="name" value="{{ old('name', $unit->name) }}" placeholder="Studio A" required></label>
    <label class="field">Kategori (untuk filter)<input name="category" list="cats" value="{{ old('category', $unit->category ?? 'Studio') }}" required><datalist id="cats"><option>Studio</option><option>1 Bedroom</option></datalist></label>
    <label class="field">Luas (m²)<input name="size" type="number" step="0.1" value="{{ old('size', $unit->size) }}" required></label>
    <label class="field">Harga dari (Rp) <small style="font-weight:400">otomatis dari tabel lantai</small><input name="price_from" type="number" value="{{ old('price_from', $unit->price_from) }}"></label>
    <label class="field">Harga sampai (Rp) <small style="font-weight:400">opsional</small><input name="price_to" type="number" value="{{ old('price_to', $unit->price_to) }}"></label>
    <label class="field">Total unit <small style="font-weight:400">otomatis dari tabel lantai</small><input name="total_units" type="number" value="{{ old('total_units', $unit->total_units ?? 0) }}"></label>
    <label class="field">Booking<input name="booked_units" type="number" value="{{ old('booked_units', $unit->booked_units ?? 0) }}" required></label>
    <label class="field">Kontrak<input name="contracted_units" type="number" value="{{ old('contracted_units', $unit->contracted_units ?? 0) }}" required></label>
    <label class="check" style="align-self:end;min-height:44px"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $unit->is_published))>Tampil di website</label>
  </div>
  <div class="field" style="margin-bottom:20px"><span>Harga per lantai <small style="font-weight:400">(harga & total unit dihitung otomatis dari sini)</small></span>
    <div data-rows>
      @foreach (old('floors', $unit->floors ?? []) as $i => $r)
        @include('admin.units._floor', ['i' => $i, 'r' => $r])
      @endforeach
    </div>
    <template data-tpl>@include('admin.units._floor', ['i' => '__i__', 'r' => []])</template>
    <button type="button" class="btn ghost" data-add>+ Tambah lantai</button>
  </div>

  <div class="field" style="margin-bottom:20px"><span>Estimasi pendapatan bersih per tahun (Rp) menurut okupansi <small style="font-weight:400">— dipakai kalkulator ROI; kosongkan jika tidak ada simulasinya</small></span>
    <div class="grid2" style="grid-template-columns:repeat(auto-fit,minmax(130px,1fr))">
      @foreach ([65, 75, 80, 85] as $o)
        <label class="field">Okupansi {{ $o }}%<input name="roi[{{ $o }}]" type="number" min="0" value="{{ old("roi.$o", $unit->roi[$o] ?? '') }}"></label>
      @endforeach
    </div>
  </div>

  <label class="field" style="margin-bottom:20px">Deskripsi singkat <small style="font-weight:400">opsional, maks. 500 karakter</small><textarea name="description">{{ old('description', $unit->description) }}</textarea></label>

  <div class="field" style="margin-bottom:24px">Foto unit (1–3 gambar, JPG/PNG/WebP, maks. 2 MB per foto)
    <small>Gunakan gambar asli yang tajam, disarankan minimal 1200 px di sisi panjang. Foto kecil dapat terlihat kurang tajam.</small>
    @if ($unit->images)
      <div class="photos">
        @foreach ($unit->images as $img)
          <label class="ph"><img src="{{ asset($img) }}" alt="">
            <span class="check"><input type="checkbox" name="keep[]" value="{{ $img }}" checked> Simpan</span></label>
        @endforeach
      </div>
      <small style="font-weight:400;color:var(--muted)">Hilangkan centang untuk menghapus foto. Total foto tidak lebih dari 3.</small>
    @endif
    <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple style="padding:10px 14px">
  </div>
  <button class="btn" type="submit">Simpan</button>
</form>
<script>
(function () {
  var rows = document.querySelector('[data-rows]'), tpl = document.querySelector('[data-tpl]');
  function reindex() { rows.querySelectorAll('[data-row]').forEach(function (r, i) { r.querySelectorAll('[name]').forEach(function (el) { el.name = el.name.replace(/floors\[[^\]]*\]/, 'floors[' + i + ']'); }); }); }
  document.querySelector('[data-add]').onclick = function () { rows.insertAdjacentHTML('beforeend', tpl.innerHTML.replace(/__i__/g, rows.children.length)); reindex(); };
  rows.addEventListener('click', function (e) { var b = e.target.closest('[data-del]'); if (b) { b.closest('[data-row]').remove(); reindex(); } });
})();
</script>
@endsection
