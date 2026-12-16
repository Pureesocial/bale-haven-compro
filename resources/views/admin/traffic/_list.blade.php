<div class="panel"><h2>{{ $title }}</h2>
  @forelse ($rows as $r)
    @php $label = $labels[$r->k] ?? ($r->k === '' ? 'Tidak diketahui' : $r->k); @endphp
    <div class="src"><div><span>{{ $label }}@if (! empty($r->medium) && ! in_array($r->medium, ['direct', $r->k], true)) <small class="muted">· {{ $r->medium }}</small>@endif</span><b class="num">{{ number_format($r->n, 0, ',', '.') }} <small class="muted">({{ $total ? round($r->n / $total * 100) : 0 }}%)</small></b></div>
    <div class="bar"><i style="width:{{ $total ? max(2, round($r->n / $total * 100)) : 0 }}%"></i></div></div>
  @empty<p class="empty">Belum ada data.</p>@endforelse
</div>
