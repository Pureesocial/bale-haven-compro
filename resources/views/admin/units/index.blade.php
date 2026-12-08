@extends('admin.layout')
@section('title', 'Tipe Unit')
@section('content')
<div class="top"><h1>Tipe Unit &amp; Harga</h1><a class="btn" href="{{ route('admin.units.create') }}">+ Tambah Tipe Unit</a></div>
<div class="kpis" style="grid-template-columns:repeat(auto-fill,minmax(280px,1fr))">
@forelse ($units as $u)
  <div class="panel" style="padding:0;overflow:hidden;margin:0">
    <div class="thumb">@if ($u->images)<img src="{{ asset($u->images[0]) }}" alt="{{ $u->label }}">@else<span>Belum ada foto</span>@endif</div>
    <div style="padding:20px">
      <h2 style="margin-bottom:4px">{{ $u->label }}</h2>
      <p class="num" style="margin:0 0 10px;font-weight:600">{{ $u->price_label }}</p>
      <p style="margin:0 0 16px"><span class="badge {{ $u->is_published ? 'booking' : 'tidak_lanjut' }}">{{ $u->is_published ? 'Tampil di website' : 'Disembunyikan' }}</span>
        <span style="color:var(--muted);font-size:13px">· {{ count($u->images ?? []) }} foto</span></p>
      <div style="display:flex;gap:10px">
        <a class="btn ghost" href="{{ route('admin.units.edit', $u) }}">Edit</a>
        <form method="POST" action="{{ route('admin.units.destroy', $u) }}" onsubmit="return confirm('Hapus tipe unit ini?')">@csrf @method('DELETE')<button class="btn danger" type="submit">Hapus</button></form>
      </div>
    </div>
  </div>
@empty
  <p class="empty">Belum ada tipe unit.</p>
@endforelse
</div>
@endsection
