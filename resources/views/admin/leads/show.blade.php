@extends('admin.layout')
@section('title', $lead->name)
@section('content')
@php $canEdit = auth()->user()->hasPermission('leads.edit'); @endphp
<div class="top"><h1>{{ $lead->name }}</h1><a class="btn ghost" href="{{ route('admin.leads.index') }}">Kembali</a></div>
<div class="cols">
  <div class="panel"><h2>Tindak lanjut</h2>
    <form method="POST" action="{{ route('admin.leads.update', $lead) }}">@csrf @method('PUT')
          <fieldset @disabled(! $canEdit) style="border:0;padding:0;margin:0;min-width:0">      <div class="grid2" style="margin-bottom:16px">
        <label class="field">Status<select name="status">@foreach (\App\Models\Lead::STATUSES as $k => $v)<option value="{{ $k }}" @selected($lead->status === $k)>{{ $v }}</option>@endforeach</select></label>
        <label class="field">Kategori<select name="category"><option value="">—</option>@foreach (\App\Models\Lead::CATEGORIES as $c)<option @selected($lead->category === $c)>{{ $c }}</option>@endforeach</select></label>
        <label class="field">Jadwal kunjungan<input type="datetime-local" name="visit_at" value="{{ $lead->visit_at?->format('Y-m-d\TH:i') }}"></label>
        <label class="check" style="align-self:end;min-height:44px"><input type="checkbox" name="booking_fee_paid" value="1" @checked($lead->booking_fee_paid)>Booking fee dibayar</label>
      </div>
      <label class="field" style="margin-bottom:16px">Catatan<textarea name="notes">{{ old('notes', $lead->notes) }}</textarea></label>
      @if ($canEdit)<button class="btn" type="submit">Simpan</button>@else<p class="err-msg">Anda hanya punya akses lihat.</p>@endif
      </fieldset>
    </form>
    @if (auth()->user()->hasPermission('leads.delete'))
    <form method="POST" action="{{ route('admin.leads.destroy', $lead) }}" style="margin-top:14px" onsubmit="return confirm('Hapus prospek ini?')">@csrf @method('DELETE')<button class="btn danger" type="submit">Hapus</button></form>
    @endif
  </div>
  <div class="panel"><h2>Data prospek</h2>
    <dl class="d">
      <dt>WhatsApp</dt><dd><a href="https://wa.me/{{ preg_replace('/\D/', '', $lead->whatsapp) }}" target="_blank" rel="noopener">{{ $lead->whatsapp }}</a></dd>
      <dt>Tujuan</dt><dd>{{ $lead->purpose }}</dd>
      <dt>Unit</dt><dd>{{ $lead->unit_interest }}</dd>
      <dt>Anggaran</dt><dd>{{ $lead->budget ?: '—' }}</dd>
      <dt>Rencana beli</dt><dd>{{ $lead->timeline ?: '—' }}</dd>
      <dt>Masuk</dt><dd class="num">{{ $lead->created_at->translatedFormat('d M Y H:i') }}</dd>
      <dt>Dihubungi</dt><dd class="num">{{ $lead->contacted_at?->translatedFormat('d M Y H:i') ?: '—' }}</dd>
      <dt>Sumber</dt><dd>{{ $lead->utm_source ?: 'Langsung' }}</dd>
      <dt>Kampanye</dt><dd>{{ $lead->utm_campaign ?: '—' }}</dd>
      <dt>Kode iklan</dt><dd>{{ $lead->ad_code ?: '—' }}</dd>
    </dl>
  </div>
</div>
@endsection
