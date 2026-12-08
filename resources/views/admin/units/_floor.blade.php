<div class="grid2 frow" data-row style="grid-template-columns:repeat(auto-fit,minmax(110px,1fr)) auto;align-items:end;margin-bottom:10px">
  <label class="field">Lantai<input name="floors[{{ $i }}][floor]" value="{{ $r['floor'] ?? '' }}" placeholder="Lt 2"></label>
  <label class="field">Harga (Rp)<input name="floors[{{ $i }}][price]" type="number" min="0" value="{{ $r['price'] ?? '' }}"></label>
  <label class="field">Total unit<input name="floors[{{ $i }}][total]" type="number" min="0" value="{{ $r['total'] ?? '' }}"></label>
  <label class="field">Tersisa<input name="floors[{{ $i }}][remaining]" type="number" min="0" value="{{ $r['remaining'] ?? '' }}"></label>
  <button type="button" class="btn danger" data-del aria-label="Hapus lantai">✕</button>
</div>
