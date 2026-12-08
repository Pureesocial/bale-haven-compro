@extends('admin.layout')
@section('title', 'Prospek')
@section('content')
<div class="top"><h1>Prospek Investor</h1>
  @if (auth()->user()->hasPermission('leads.export'))<a class="btn" href="{{ route('admin.leads.export', request()->query()) }}">Export Excel</a>@endif</div>
<form class="filters" method="GET">
  <label class="field">Cari<input name="q" value="{{ request('q') }}" placeholder="Nama / WhatsApp"></label>
  <label class="field">Status<select name="status"><option value="">Semua</option>
    @foreach (\App\Models\Lead::STATUSES as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach</select></label>
  <label class="field">Kategori<select name="category"><option value="">Semua</option>
    @foreach (\App\Models\Lead::CATEGORIES as $c)<option @selected(request('category') === $c)>{{ $c }}</option>@endforeach</select></label>
  <label class="field">Dari<input type="date" name="from" value="{{ request('from') }}"></label>
  <label class="field">Sampai<input type="date" name="to" value="{{ request('to') }}"></label>
  <button class="btn ghost" type="submit">Terapkan</button>
</form>
<div class="panel tw"><table><thead><tr><th>Masuk</th><th>Nama</th><th>Tujuan</th><th>Unit</th><th>Anggaran</th><th>Status</th><th>Kat.</th><th></th></tr></thead><tbody>
@forelse ($leads as $l)
<tr><td class="num">{{ $l->created_at->translatedFormat('d M Y H:i') }}</td>
<td><b>{{ $l->name }}</b><br><a href="https://wa.me/{{ preg_replace('/\D/', '', $l->whatsapp) }}" target="_blank" rel="noopener" style="color:var(--muted)">{{ $l->whatsapp }}</a></td>
<td>{{ $l->purpose }}</td><td>{{ $l->unit_interest }}</td><td>{{ $l->budget ?: '—' }}</td>
<td><span class="badge {{ $l->status }}">{{ $l->status_label }}</span></td>
<td>@if($l->category)<span class="cat">{{ $l->category }}</span>@endif</td>
<td><a class="btn ghost" href="{{ route('admin.leads.show', $l) }}">Detail</a></td></tr>
@empty<tr><td colspan="8" class="empty">Tidak ada prospek yang cocok.</td></tr>@endforelse
</tbody></table>
<div class="pg" style="display:flex;gap:12px;align-items:center;justify-content:space-between">
  <span style="color:var(--muted)">{{ $leads->total() }} prospek · hal. {{ $leads->currentPage() }}/{{ $leads->lastPage() }}</span>
  <span>@if($leads->previousPageUrl())<a class="btn ghost" href="{{ $leads->previousPageUrl() }}">Sebelumnya</a>@endif
  @if($leads->nextPageUrl())<a class="btn ghost" href="{{ $leads->nextPageUrl() }}">Berikutnya</a>@endif</span>
</div></div>
@endsection
