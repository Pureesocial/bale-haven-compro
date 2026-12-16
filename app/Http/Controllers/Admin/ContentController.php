<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Content;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function edit(?string $group = null)
    {
        $groups = config('content.groups');
        $group ??= array_key_first($groups);
        abort_unless(isset($groups[$group]), 404);

        return view('admin.content', [
            'groups' => $groups,
            'group' => $group,
            'schema' => $groups[$group],
            'values' => Content::group($group, false),
        ]);
    }

    public function update(Request $request, string $group)
    {
        $schema = config("content.groups.$group");
        abort_unless($schema, 404);

        $rules = [];
        $imageRules = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];
        foreach ($schema['fields'] as $key => $field) {
            if ($field['type'] === 'image') {
                $rules["files.$key"] = $imageRules;
            } elseif ($field['type'] === 'list') {
                foreach ($field['fields'] as $subkey => $subfield) {
                    if ($subfield['type'] === 'image') {
                        $rules["files.$key.*.$subkey"] = $imageRules;
                    }
                }
            }
        }
        if (str_starts_with($group, 'faq-')) {
            $rules += [
                'values.title' => ['required', 'string', 'max:255'],
                'values.items' => ['nullable', 'array', 'max:100'],
                'values.items.*.question' => ['required', 'string', 'max:500'],
                'values.items.*.answer' => ['required', 'string', 'max:5000'],
            ];
        }
        if ($group === 'inquiry') {
            $rules += [
                'values.purposes' => ['required', 'array', 'min:1', 'max:15'],
                'values.purposes.*.label' => ['required', 'string', 'max:40', 'distinct'],
                'values.budgets' => ['nullable', 'array', 'max:15'],
                'values.budgets.*.label' => ['required', 'string', 'max:40', 'distinct'],
                'values.timelines' => ['nullable', 'array', 'max:15'],
                'values.timelines.*.label' => ['required', 'string', 'max:20', 'distinct'],
            ];
        }
        if ($group === 'roi') {
            $rules += [
                'values.lease_years' => ['required', 'integer', 'min:1', 'max:100'],
                'values.guarantee_pct' => ['required', 'numeric', 'min:0', 'max:100'],
            ];
        }
        $request->validate($rules, [
            'image' => 'File harus berupa gambar (JPG, PNG, WebP).',
            'mimes' => 'File harus berupa gambar (JPG, PNG, WebP).',
            'max' => 'Ukuran tiap gambar maksimal 4 MB.',
            'uploaded' => 'Gambar gagal diunggah, pastikan ukurannya maksimal 4 MB.',
            'values.purposes.required' => 'Tambahkan minimal satu pilihan tujuan pembelian.',
        ]);

        $in = (array) $request->input('values', []);
        $out = [];
        foreach ($schema['fields'] as $key => $f) {
            if ($f['type'] === 'list') {
                $rows = [];
                foreach (array_values((array) ($in[$key] ?? [])) as $i => $row) {
                    $clean = [];
                    foreach ($f['fields'] as $sk => $sf) {
                        $clean[$sk] = $this->clean($sf, $row[$sk] ?? null, $request->file("files.$key.$i.$sk"));
                    }
                    if (array_filter($clean, fn ($v, $k) => $f['fields'][$k]['type'] !== 'checkbox' && $f['fields'][$k]['type'] !== 'select' && $v !== '' && $v !== null, ARRAY_FILTER_USE_BOTH)) {
                        $rows[] = $clean;
                    }
                }
                $out[$key] = $rows;
            } else {
                $out[$key] = $this->clean($f, $in[$key] ?? null, $request->file("files.$key"));
            }
        }

        Content::save($group, $out);

        return redirect()->route('admin.content.edit', $group)->with('ok', 'Konten "'.$schema['label'].'" disimpan.');
    }

    private function clean(array $f, mixed $val, mixed $file): mixed
    {
        if ($f['type'] === 'image') {
            if ($file && $file->isValid()) {
                $name = bin2hex(random_bytes(8)).'.'.$file->extension();
                $file->move(public_path('uploads/site'), $name);

                return 'uploads/site/'.$name;
            }

            return is_string($val) ? trim($val) : '';
        }
        if ($f['type'] === 'checkbox') {
            return $val ? 1 : 0;
        }
        if ($f['type'] === 'number') {
            return is_numeric($val) ? $val + 0 : 0;
        }
        if ($f['type'] === 'select') {
            return array_key_exists((string) $val, $f['options']) ? (string) $val : array_key_first($f['options']);
        }

        return is_string($val) ? trim($val) : '';
    }
}
