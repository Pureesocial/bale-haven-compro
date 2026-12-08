<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UnitType;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class UnitController extends Controller
{
    public function index()
    {
        return view('admin.units.index', ['units' => UnitType::orderBy('sort')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.units.form', ['unit' => new UnitType(['is_published' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['images'] = $this->saveImages($request, []);
        $data['sort'] = (UnitType::max('sort') ?? 0) + 1;

        $unit = UnitType::create($data);

        return redirect()->route('admin.units.index')->with('ok', $unit->label.' ditambahkan.');
    }

    public function edit(UnitType $unit)
    {
        return view('admin.units.form', compact('unit'));
    }

    public function update(Request $request, UnitType $unit)
    {
        $data = $this->validated($request);

        $keep = array_values(array_intersect($unit->images ?? [], (array) $request->input('keep', [])));
        if (count($keep) + count((array) $request->file('photos', [])) > 3) {
            throw ValidationException::withMessages(['photos' => 'Total foto yang disimpan dan diunggah tidak boleh lebih dari 3.']);
        }
        foreach (array_diff($unit->images ?? [], $keep) as $old) {
            if (str_starts_with($old, 'uploads/units/')) {
                @unlink(public_path($old));
            }
        }
        $data['images'] = $this->saveImages($request, $keep);

        $unit->update($data);

        return redirect()->route('admin.units.index')->with('ok', $unit->label.' diperbarui.');
    }

    public function destroy(UnitType $unit)
    {
        foreach ($unit->images ?? [] as $img) {
            if (str_starts_with($img, 'uploads/units/')) {
                @unlink(public_path($img));
            }
        }
        $unit->delete();

        return redirect()->route('admin.units.index')->with('ok', 'Tipe unit dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'size' => ['required', 'numeric', 'min:1', 'max:9999'],
            'category' => ['required', 'string', 'max:30'],
            'price_from' => ['nullable', 'integer', 'min:0'],
            'price_to' => ['nullable', 'integer', 'min:0'],
            'floors' => ['nullable', 'array', 'max:12'],
            'floors.*.floor' => ['nullable', 'string', 'max:30'],
            'floors.*.price' => ['nullable', 'integer', 'min:0'],
            'floors.*.total' => ['nullable', 'integer', 'min:0'],
            'floors.*.remaining' => ['nullable', 'integer', 'min:0'],
            'roi' => ['nullable', 'array'],
            'roi.*' => ['nullable', 'integer', 'min:0'],
            'total_units' => ['nullable', 'integer', 'min:0'],
            'booked_units' => ['nullable', 'integer', 'min:0'],
            'contracted_units' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:500'],
            'photos' => ['nullable', 'array', 'max:3'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'photos.*.max' => 'Ukuran tiap foto maksimal 2 MB.',
            'photos.*.image' => 'File harus berupa gambar (JPG, PNG, WebP).',
            'photos.*.uploaded' => 'Foto gagal diunggah, pastikan ukurannya maksimal 2 MB.',
        ]);
        unset($data['photos']);
        $data = $this->applyFloors($data);
        foreach (['total_units', 'booked_units', 'contracted_units'] as $k) {
            $data[$k] ??= 0;
        }
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }

    // Rentang harga dan total unit diturunkan dari baris lantai bila diisi.
    private function applyFloors(array $data): array
    {
        $floors = collect($data['floors'] ?? [])
            ->filter(fn ($r) => filled($r['floor'] ?? null) && filled($r['price'] ?? null))
            ->map(fn ($r) => [
                'floor' => $r['floor'],
                'price' => (int) $r['price'],
                'total' => (int) ($r['total'] ?? 0),
                'remaining' => min((int) ($r['remaining'] ?? 0), (int) ($r['total'] ?? 0)),
            ])->values();
        $data['floors'] = $floors->all();
        if ($floors->isNotEmpty()) {
            $data['price_from'] = $floors->min('price');
            $max = $floors->max('price');
            $data['price_to'] = $max > $data['price_from'] ? $max : null;
            $data['total_units'] = $floors->sum('total');
        }
        $data['price_from'] ??= 0;
        $data['roi'] = array_map('intval', array_filter($data['roi'] ?? [], 'filled'));

        return $data;
    }

    // Total foto per unit dibatasi 3: foto lama yang dipertahankan + unggahan baru.
    private function saveImages(Request $request, array $keep): array
    {
        foreach ((array) $request->file('photos', []) as $file) {
            if (count($keep) >= 3) {
                break;
            }
            $name = bin2hex(random_bytes(8)).'.'.$file->extension();
            $file->move(public_path('uploads/units'), $name);
            $keep[] = 'uploads/units/'.$name;
        }

        return $keep;
    }
}
