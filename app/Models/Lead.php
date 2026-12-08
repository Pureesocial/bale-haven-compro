<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name', 'whatsapp', 'purpose', 'unit_interest', 'budget', 'timeline',
    'status', 'category', 'contacted_at', 'visit_at', 'booking_fee_paid', 'notes',
    'utm_source', 'utm_campaign', 'utm_content', 'ad_code', 'fbclid', 'gclid',
    'privacy_consent', 'ip',
])]
class Lead extends Model
{
    public const STATUSES = [
        'baru' => 'Baru',
        'dihubungi' => 'Sudah dihubungi',
        'kunjungan' => 'Jadwal kunjungan',
        'booking' => 'Booking fee dibayar',
        'tidak_lanjut' => 'Tidak lanjut',
    ];

    public const CATEGORIES = ['S', 'A', 'B', 'C'];

    public const PURPOSES = ['Investasi', 'Tempat Tinggal', 'Keduanya'];

    public const BUDGETS = ['< Rp1 Miliar', 'Rp1–2 Miliar', '> Rp2 Miliar'];

    public const TIMELINES = ['< 1 bulan', '1–3 bulan', '3–6 bulan', '> 6 bulan'];

    protected function casts(): array
    {
        return [
            'contacted_at' => 'datetime',
            'visit_at' => 'datetime',
            'booking_fee_paid' => 'boolean',
            'privacy_consent' => 'boolean',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
