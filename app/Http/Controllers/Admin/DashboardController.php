<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'total' => Lead::count(),
            'today' => Lead::whereDate('created_at', today())->count(),
            'fresh' => Lead::where('status', 'baru')->count(),
            'priority' => Lead::whereIn('category', ['S', 'A'])->count(),
            'visits' => Lead::where('status', 'kunjungan')->count(),
            'bookings' => Lead::where('booking_fee_paid', true)->count(),
            'bySource' => Lead::selectRaw("coalesce(utm_source, 'Langsung') as source, count(*) as total")
                ->groupBy('source')->orderByDesc('total')->limit(6)->get(),
            'latest' => Lead::latest()->limit(6)->get(),
        ]);
    }
}
