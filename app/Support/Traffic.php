<?php

namespace App\Support;

use App\Http\Middleware\SetLocale;
use App\Models\SiteVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

// Pencatatan traffic tanpa cookie dan tanpa menyimpan IP/User-Agent mentah:
// pengunjung hanya berupa hash harian (IP + UA + tanggal), jadi tidak bisa dilacak lintas hari.
class Traffic
{
    private const BOT = '/bot|crawl|spider|slurp|headless|lighthouse|preview|facebookexternalhit|whatsapp\/|telegram|curl|wget|python|java\/|go-http|monitor|uptime|pingdom|gtmetrix|scrapy|axios|node-fetch|httpclient|bytespider|semrush|ahrefs|mj12/i';

    private const SEARCH = ['google', 'bing', 'yahoo', 'duckduckgo', 'baidu', 'yandex', 'ecosia', 'brave', 'naver', 'seznam'];

    private const SOCIAL = ['facebook', 'instagram', 'tiktok', 'youtube', 'linkedin', 'twitter', 't.co', 'x.com', 'wa.me', 'whatsapp', 'pinterest', 'reddit', 'threads', 'line.me', 'telegram', 't.me'];

    public static function isBot(?string $ua): bool
    {
        return $ua === null || trim($ua) === '' || preg_match(self::BOT, $ua) === 1;
    }

    public static function device(string $ua): string
    {
        return match (true) {
            (bool) preg_match('/ipad|tablet|android(?!.*mobile)/i', $ua) => 'tablet',
            (bool) preg_match('/mobi|iphone|ipod|windows phone/i', $ua) => 'mobile',
            default => 'desktop',
        };
    }

    public static function browser(string $ua): string
    {
        return match (true) {
            str_contains($ua, 'Instagram') => 'Instagram (app)',
            (bool) preg_match('/FBAN|FBAV/', $ua) => 'Facebook (app)',
            (bool) preg_match('/TikTok|musical_ly|Bytedance/i', $ua) => 'TikTok (app)',
            (bool) preg_match('/\bLine\//', $ua) => 'LINE (app)',
            str_contains($ua, 'Edg/') || str_contains($ua, 'EdgA/') => 'Edge',
            str_contains($ua, 'OPR/') || str_contains($ua, 'Opera') => 'Opera',
            str_contains($ua, 'SamsungBrowser') => 'Samsung Internet',
            (bool) preg_match('/Firefox|FxiOS/', $ua) => 'Firefox',
            (bool) preg_match('/Chrome|CriOS/', $ua) => 'Chrome',
            str_contains($ua, 'Safari') => 'Safari',
            default => 'Lainnya',
        };
    }

    public static function os(string $ua): string
    {
        return match (true) {
            (bool) preg_match('/iPhone|iPad|iPod/', $ua) => 'iOS',
            str_contains($ua, 'Android') => 'Android',
            str_contains($ua, 'Windows') => 'Windows',
            (bool) preg_match('/Macintosh|Mac OS X/', $ua) => 'macOS',
            str_contains($ua, 'CrOS') => 'ChromeOS',
            str_contains($ua, 'Linux') => 'Linux',
            default => 'Lainnya',
        };
    }

    // [source, medium, campaign]; source '(internal)' = perpindahan antarhalaman situs sendiri.
    public static function attribution(Request $r): array
    {
        $clean = fn ($v, $n = 120) => is_string($v) && trim($v) !== '' ? mb_substr(mb_strtolower(trim($v)), 0, $n) : null;

        if ($src = $clean($r->query('utm_source'))) {
            return [$src, $clean($r->query('utm_medium'), 20) ?? 'campaign', $clean($r->query('utm_campaign'))];
        }
        if ($r->query('gclid')) {
            return ['google', 'paid', null];
        }
        if ($r->query('fbclid')) {
            return ['facebook', 'paid', null];
        }

        $host = parse_url((string) $r->headers->get('referer'), PHP_URL_HOST);
        if (! $host) {
            return ['direct', 'direct', null];
        }
        $host = preg_replace('/^(www|m|l|lm)\./', '', mb_strtolower($host));
        if ($host === preg_replace('/^www\./', '', mb_strtolower($r->getHost()))) {
            return ['(internal)', null, null];
        }

        $medium = 'referral';
        foreach (self::SEARCH as $s) {
            if (str_contains($host, $s)) {
                $medium = 'organic';
            }
        }
        foreach (self::SOCIAL as $s) {
            if ($host === $s || str_contains($host, $s)) {
                $medium = 'social';
            }
        }

        return [mb_substr($host, 0, 120), $medium, null];
    }

    public static function visitorHash(Request $r): string
    {
        return substr(hash('sha256', config('app.key').'|'.now()->toDateString().'|'.$r->ip().'|'.$r->userAgent()), 0, 16);
    }

    // Negara dicari sekali per pengunjung per hari; gagal/timeout dibiarkan kosong.
    private static function country(Request $r, string $visitor): ?string
    {
        $ip = $r->ip();
        if (! config('balehaven.geo_lookup') || ! $ip || ! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return null;
        }

        return Cache::remember('geo:'.$visitor, now()->addDay(), function () use ($ip) {
            try {
                $cc = Http::timeout(2)->get('https://api.country.is/'.$ip)->json('country');

                return is_string($cc) && preg_match('/^[A-Z]{2}$/', $cc) ? $cc : null;
            } catch (\Throwable) {
                return null;
            }
        });
    }

    public static function path(string $path): string
    {
        $path = preg_split('/[?#]/', $path, 2)[0];
        $segments = array_values(array_filter(explode('/', trim($path, '/')), 'strlen'));
        if ($segments && isset(SetLocale::LOCALES[$segments[0]])) {
            array_shift($segments);
        }

        return mb_substr('/'.implode('/', $segments), 0, 255);
    }

    public static function record(Request $r, string $kind = 'view', ?string $name = null, ?string $label = null, ?string $path = null): void
    {
        $ua = (string) $r->userAgent();
        if (self::isBot($ua) || Auth::check()) {
            return;
        }

        $visitor = self::visitorHash($r);
        [$source, $medium, $campaign] = $kind === 'view' ? self::attribution($r) : [null, null, null];

        SiteVisit::create([
            'visitor' => $visitor,
            'kind' => $kind,
            'name' => $name,
            'label' => $label ? mb_substr($label, 0, 40) : null,
            'path' => self::path($path ?? $r->path()),
            'locale' => app()->getLocale(),
            'source' => $source,
            'medium' => $medium,
            'campaign' => $campaign,
            'device' => self::device($ua),
            'browser' => self::browser($ua),
            'os' => self::os($ua),
            'country' => self::country($r, $visitor),
        ]);
    }
}
