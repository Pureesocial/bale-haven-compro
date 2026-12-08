@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
<div class="top"><h1>Dashboard</h1>
  @if (auth()->user()->hasPermission('leads.export'))<a class="btn" href="{{ route('admin.leads.export') }}">Export Excel</a>@endif</div>
<div class="kpis">
  <div class="kpi"><small>Total prospek</small><b class="num">{{ $total }}</b></div>
  <div class="kpi"><small>Masuk hari ini</small><b class="num">{{ $today }}</b></div>
  <div class="kpi"><small>Belum dihubungi</small><b class="num">{{ $fresh }}</b></div>
  <div class="kpi"><small>Prioritas (S/A)</small><b class="num">{{ $priority }}</b></div>
  <div class="kpi"><small>Jadwal kunjungan</small><b class="num">{{ $visits }}</b></div>
  <div class="kpi"><small>Booking fee</small><b class="num">{{ $bookings }}</b></div>
</div>
<div class="cols">
  <div class="panel"><h2>Prospek terbaru</h2>
    <div class="tw"><table><thead><tr><th>Nama</th><th>Unit</th><th>Status</th><th>Masuk</th></tr></thead><tbody>
    @forelse ($latest as $l)
      <tr><td><a href="{{ route('admin.leads.show', $l) }}"><b>{{ $l->name }}</b></a><br><span style="color:var(--muted)">{{ $l->whatsapp }}</span></td>
      <td>{{ $l->unit_interest }}</td><td><span class="badge {{ $l->status }}">{{ $l->status_label }}</span></td>
      <td class="num">{{ $l->created_at->translatedFormat('d M H:i') }}</td></tr>
    @empty<tr><td colspan="4" class="empty">Belum ada prospek.</td></tr>@endforelse
    </tbody></table></div></div>
  <div class="panel"><h2>Sumber prospek</h2>
    @forelse ($bySource as $s)
      <div class="src"><div><span>{{ $s->source }}</span><b class="num">{{ $s->total }}</b></div>
      <div class="bar"><i style="width:{{ $total ? round($s->total / $total * 100) : 0 }}%"></i></div></div>
    @empty<p class="empty">Belum ada data.</p>@endforelse
  </div>
</div>
@endsection
