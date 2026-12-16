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

        if ($request->has('dial')) {
            $phone = $request->validate([
                'dial' => ['required', Rule::in(['62', '1', '81', '86', '82', '7', '33', '65', '61', '44', '60', '91', '852', '886', '49', '971', 'other'])],
            ]);
            $digits = preg_replace('/[\\s-]+/', '', $data['whatsapp']);
            if (! str_starts_with($digits, '+') && $phone['dial'] !== 'other') {
                $digits = '+'.$phone['dial'].ltrim($digits, '0');
            }
            validator(['whatsapp' => $digits], ['whatsapp' => ['regex:/^\\+[1-9]\\d{7,14}$/']])->validate();
            $data['whatsapp'] = $digits;
        }
        if ($request->boolean('visit')) {
            $visit = $request->validate([
                'visit_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
                'visit_mode' => ['required', Rule::in(['site', 'office', 'online'])],
            ]);
            $location = ['site' => 'Jl. Kubu Anyar, Kuta', 'office' => 'Jl. Tukad Batanghari No. 3', 'online' => 'Konsultasi online'][$visit['visit_mode']];
            $data['notes'] = 'Permintaan kunjungan: '.$visit['visit_date'].' · '.$location;
        }
        $lead = Lead::create([...$data, 'privacy_consent' => true, 'ip' => $request->ip()]);

        try {
            Mail::raw(
                "Lead baru #{$lead->id}\n{$lead->name} · {$lead->whatsapp}\nTujuan: {$lead->purpose}\nUnit: {$lead->unit_interest}\n"
                ."Anggaran: {$lead->budget}\nRencana: {$lead->timeline}\nKode iklan: {$lead->ad_code}\n\n".($lead->notes ?? '')."\nHubungi maksimal 15 menit.",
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
        // Data lead tetap tersimpan apa adanya; hanya teks pesan WhatsApp yang mengikuti bahasa pengunjung.
        $unit = $lead ? (UnitType::all()->firstWhere('label', $lead->unit_interest)?->display_label ?? $lead->unit_interest) : null;
        $wa = Content::waLink($unit);

        return view('thanks', ['leadId' => $lead?->id, 'wa' => $wa, 'message' => Content::group('inquiry')['thanks']]);
    }
}
