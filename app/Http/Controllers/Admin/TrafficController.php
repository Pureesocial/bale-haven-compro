<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\SetLocale;
use App\Models\Lead;
use App\Models\SiteVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TrafficController extends Controller
{
    public const RANGES = [1 => 'Hari ini', 7 => '7 hari', 30 => '30 hari', 90 => '90 hari'];

    public function index(Request $request)
    {
        $days = array_key_exists((int) $request->query('range'), self::RANGES) ? (int) $request->query('range') : 30;
        $from = now()->subDays($days - 1)->startOfDay();

        $views = SiteVisit::views()->where('created_at', '>=', $from);
        // Satu baris per pengunjung (kunjungan pertamanya) agar sumber, perangkat dan negara tidak terhitung ganda.
        $firsts = SiteVisit::whereIn('id', (clone $views)->groupBy('visitor')->selectRaw('min(id)'));

        $perDay = (clone $views)->selectRaw('date(created_at) as d, count(*) as views, count(distinct visitor) as visitors')
            ->groupBy('d')->get()->keyBy('d');
        $series = collect(range($days - 1, 0))->map(function ($ago) use ($perDay) {
            $d = now()->subDays($ago)->toDateString();

            return ['date' => $d, 'visitors' => (int) ($perDay[$d]->visitors ?? 0), 'views' => (int) ($perDay[$d]->views ?? 0)];
        });

        $visitors = (clone $views)->distinct()->count('visitor');
        $pageviews = (clone $views)->count();
        $wa = SiteVisit::events('whatsapp_click')->where('created_at', '>=', $from);
        $leads = Lead::where('created_at', '>=', $from)->count();

        $group = fn (string $col, int $limit = 8) => (clone $firsts)
            ->selectRaw("coalesce($col, '') as k, count(*) as n")->groupBy('k')->orderByDesc('n')->limit($limit)->get();

        $first = SiteVisit::min('created_at');

        return view('admin.traffic', [
            'days' => $days,
            'ranges' => self::RANGES,
            'since' => $first ? Carbon::parse($first) : null,
            'series' => $series,
            'visitors' => $visitors,
            'pageviews' => $pageviews,
            'online' => SiteVisit::views()->where('created_at', '>=', now()->subMinutes(30))->distinct()->count('visitor'),
            'waClicks' => (clone $wa)->count(),
            'waVisitors' => (clone $wa)->distinct()->count('visitor'),
            'leads' => $leads,
            'pages' => (clone $views)->selectRaw('path as k, count(*) as n, count(distinct visitor) as v')
                ->groupBy('path')->orderByDesc('n')->limit(10)->get(),
            'sources' => (clone $firsts)->selectRaw("coalesce(source, 'direct') as k, medium, count(*) as n")
                ->groupBy('k', 'medium')->orderByDesc('n')->limit(10)->get(),
            'countries' => $group('country', 10),
            'devices' => $group('device'),
            'browsers' => $group('browser'),
            'systems' => $group('os'),
            'locales' => $group('locale'),
            'placements' => (clone $wa)->selectRaw("coalesce(label, 'page') as k, count(*) as n")->groupBy('k')->orderByDesc('n')->get(),
            'localeNames' => SetLocale::LOCALES,
        ]);
    }
}
