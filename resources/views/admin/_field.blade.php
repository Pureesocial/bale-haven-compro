@php
  $id = 'f'.md5($name);
@endphp
@if ($f['type'] === 'checkbox')
  <label class="check" style="min-height:44px"><input type="hidden" name="{{ $name }}" value="0"><input type="checkbox" name="{{ $name }}" value="1" @checked($val)> {{ $f['label'] }}</label>
@elseif ($f['type'] === 'image')
  <div class="field">
    <div class="imgf">
      <img src="{{ \App\Support\Content::url($val) ?: 'data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==' }}" alt="" data-prev>
      <div>
        <input type="hidden" name="{{ $name }}" value="{{ $val }}" data-orig="{{ $val }}" data-path>
        <label class="image-label">{{ $f['label'] }}<input type="file" name="{{ $fileName }}" accept="image/jpeg,image/png,image/webp" data-file></label>
        <small>JPG/PNG/WebP, maks. 4 MB. Gunakan gambar asli yang tajam; untuk foto disarankan minimal 1200 px di sisi panjang. Gambar kecil dapat terlihat kurang tajam. Kosongkan untuk mempertahankan gambar saat ini.</small>
        @if ($val)<label class="check"><input type="checkbox" data-clear> Hapus gambar</label>@endif
      </div>
    </div>
  </div>
@elseif ($f['type'] === 'textarea')
  <label class="field">{{ $f['label'] }}<textarea name="{{ $name }}" rows="3">{{ $val }}</textarea></label>
@elseif ($f['type'] === 'select')
  <label class="field">{{ $f['label'] }}<select name="{{ $name }}">@foreach ($f['options'] as $ok => $ol)<option value="{{ $ok }}" @selected((string) $val === (string) $ok)>{{ $ol }}</option>@endforeach</select></label>
@elseif ($f['type'] === 'list')
  <div class="field listf" data-list>
    <span>{{ $f['label'] }}</span>
    <div data-rows>
      @foreach ((array) $val as $i => $row)
        @include('admin._row', ['key' => $key, 'f' => $f, 'i' => $i, 'row' => $row])
      @endforeach
    </div>
    <template data-tpl>@include('admin._row', ['key' => $key, 'f' => $f, 'i' => '__i__', 'row' => []])</template>
    <button type="button" class="btn ghost" data-add>+ Tambah baris</button>
  </div>
@else
  <label class="field">{{ $f['label'] }}<input name="{{ $name }}" type="{{ in_array($f['type'], ['number', 'url']) ? $f['type'] : 'text' }}" value="{{ $val }}"></label>
@endif
