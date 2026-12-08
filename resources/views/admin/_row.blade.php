<div class="lrow" data-row>
  <div class="lctl">
    <button type="button" class="btn ghost" data-up title="Naikkan" aria-label="Naikkan">↑</button>
    <button type="button" class="btn ghost" data-down title="Turunkan" aria-label="Turunkan">↓</button>
    <button type="button" class="btn danger" data-del title="Hapus baris" aria-label="Hapus baris">✕</button>
  </div>
  <div class="lfields">
    @foreach ($f['fields'] as $sk => $sf)
      @include('admin._field', [
        'f' => $sf, 'key' => $sk,
        'name' => "values[$key][$i][$sk]",
        'fileName' => "files[$key][$i][$sk]",
        'val' => $row[$sk] ?? ($sf['type'] === 'checkbox' ? 1 : ''),
      ])
    @endforeach
  </div>
</div>
