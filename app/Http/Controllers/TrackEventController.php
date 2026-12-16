<?php

namespace App\Http\Controllers;

use App\Support\Traffic;
use Illuminate\Http\Request;

class TrackEventController extends Controller
{
    public function __invoke(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'in:whatsapp_click,generate_lead'],
            'label' => ['nullable', 'string', 'max:40'],
            'path' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            Traffic::record($request, 'event', $data['name'], $data['label'] ?? null, $data['path'] ?? null);
        } catch (\Throwable) {
            // Pencatatan tidak boleh mengganggu pengunjung.
        }

        return response()->noContent();
    }
}
