<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\UnitType;
use App\Support\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        // Honeypot anti-spam: bot mengisi field tersembunyi ini.
        if ($request->filled('website')) {
            return redirect()->route('home');
        }

        $unitOptions = UnitType::where('is_published', true)->get()->pluck('label')->all();
        $content = Content::group('inquiry', false);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'whatsapp' => ['required', 'string', 'regex:/^\+?[0-9\s\-]{8,18}$/'],
            'purpose' => ['required', Rule::in(array_column($content['purposes'], 'label'))],
            'unit_interest' => ['required', Rule::in($unitOptions)],
            'budget' => ['nullable', Rule::in(array_column($content['budgets'], 'label'))],
            'timeline' => ['nullable', Rule::in(array_column($content['timelines'], 'label'))],
            'privacy_consent' => ['accepted'],
            'utm_source' => ['nullable', 'string', 'max:255'],
            'utm_campaign' => ['nullable', 'string', 'max:255'],
            'utm_content' => ['nullable', 'string', 'max:255'],
            'ad_code' => ['nullable', 'string', 'max:60'],
            'fbclid' => ['nullable', 'string', 'max:255'],
            'gclid' => ['nullable', 'string', 'max:255'],
        ], [
            'whatsapp.regex' => __('Masukkan nomor WhatsApp yang valid, contoh 0812xxxxxxx.'),
            'privacy_consent.accepted' => __('Anda perlu menyetujui Kebijakan Privasi.'),
            '*.required' => __('Bagian ini wajib diisi.'),
            '*.in' => __('Silakan pilih salah satu opsi.'),
        ]);

        $lead = Lead::create([...$data, 'privacy_consent' => true, 'ip' => $request->ip()]);

        try {
            Mail::raw(
                "Lead baru #{$lead->id}\n{$lead->name} · {$lead->whatsapp}\nTujuan: {$lead->purpose}\nUnit: {$lead->unit_interest}\n"
                ."Anggaran: {$lead->budget}\nRencana: {$lead->timeline}\nKode iklan: {$lead->ad_code}\n\nHubungi maksimal 15 menit.",
                fn ($m) => $m->to(config('balehaven.sales_email'))->subject("Lead baru: {$lead->name}"),
            );
        } catch (\Throwable $e) {
            Log::warning('Notifikasi lead gagal dikirim: '.$e->getMessage());
        }

        return redirect()->route('inquiry.thanks')->with('lead_id', $lead->id);
    }

    public function thanks()
    {
        $lead = Lead::find(session('lead_id'));
        $number = \App\Support\Content::group('contact')['wa'];
        $wa = null;

        if ($number) {
            $text = $lead
                ? "Halo Bale Haven, saya {$lead->name}. Saya tertarik dengan unit {$lead->unit_interest}.".($lead->ad_code ? " (Kode: {$lead->ad_code})" : '')
                : 'Halo Bale Haven, saya ingin informasi lebih lanjut.';
            $wa = 'https://wa.me/'.$number.'?text='.rawurlencode($text);
        }

        return view('thanks', ['submitted' => (bool) $lead, 'wa' => $wa, 'message' => \App\Support\Content::group('inquiry')['thanks']]);
    }
}
