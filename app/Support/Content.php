<?php

namespace App\Support;

use App\Http\Middleware\SetLocale;
use App\Models\Setting;

class Content
{
    public static function defaults(string $group): array
    {
        $out = [];
        foreach (config("content.groups.$group.fields", []) as $k => $f) {
            $out[$k] = $f['default'] ?? ($f['type'] === 'list' ? [] : '');
        }

        return $out;
    }

    // Nilai tersimpan menimpa default; field yang belum pernah disimpan memakai default.
    // $translate=false mengembalikan nilai asli (Indonesia), untuk validasi dan penyimpanan data.
    public static function group(string $group, bool $translate = true): array
    {
        $data = self::raw($group);

        if (! $translate) {
            return $data;
        }
        if (app()->getLocale() !== 'id') {
            return self::translate($data);
        }
        array_walk_recursive($data, static function (&$value) {
            if (is_string($value)) {
                $value = str_replace(['mengikutiperjanjian', 'Notariil.Jaminan', ' Juta', ' Miliar'], ['mengikuti perjanjian', 'Notariil. Jaminan', ' juta', ' miliar'], $value);
            }
        });

        return $data;
    }

    private static function translate(array $data): array
    {
        return array_map(fn ($v) => is_array($v) ? self::translate($v) : (is_string($v) && $v !== '' ? __($v) : $v), $data);
    }

    private static function raw(string $group): array
    {
        $attributes = request()->attributes;
        $key = 'balehaven.content.'.$group;
        if (! $attributes->has($key)) {
            $saved = [];
            try {
                $row = Setting::find($group);
                $saved = $row ? (json_decode($row->value, true) ?: []) : [];
            } catch (\Throwable) {
            }
            $attributes->set($key, array_replace(self::defaults($group), $saved));
        }

        return $attributes->get($key);
    }

    public static function save(string $group, array $values): void
    {
        Setting::updateOrCreate(['key' => $group], ['value' => json_encode($values, JSON_UNESCAPED_UNICODE)]);
        request()->attributes->remove('balehaven.content.'.$group);
    }

    public static function url(?string $path): string
    {
        if (! $path) {
            return '';
        }

        return str_starts_with($path, 'http') ? $path : asset($path);
    }

    // Format angka mengikuti bahasa tampilan; data yang disimpan (mis. lead) tetap berformat Indonesia.
    public static function num(float $n, int $decimals = 0): string
    {
        return match (app()->getLocale()) {
            'id' => number_format($n, $decimals, ',', '.'),
            'fr', 'ru' => number_format($n, $decimals, ',', "\u{00A0}"),
            default => number_format($n, $decimals, '.', ','),
        };
    }

    public static function floorPlanUrl(string $path): string
    {
        if (preg_match('~^uploads/site/[a-zA-Z0-9_-]+\\.png$~', $path)) {
            $webp = substr($path, 0, -4).'.webp';
            if (is_file(public_path($webp))) {
                return asset($webp);
            }
        }

        return self::url($path);
    }

    public static function exchangeEstimate(float $price): string
    {
        $rates = match (app()->getLocale()) {
            'ja' => ['JPY' => 0.0087989],
            'en' => ['USD' => 0.0000543, 'SGD' => 0.000070642],
            'ru' => ['USD' => 0.0000543],
            default => [],
        };
        $amounts = [];
        foreach ($rates as $currency => $rate) {
            $amounts[] = $currency.' '.self::num($price * $rate);
        }

        return $amounts ? '≈ '.implode(' / ', $amounts) : '';
    }

    public static function rp(float $v): string
    {
        return in_array(app()->getLocale(), ['ja', 'id'], true) ? self::price($v) : 'Rp'.self::num($v);
    }

    // Format harga seragam di seluruh situs: "Rp890 juta" / "Rp1,074 miliar"; ja/zh/ko memakai satuan lokal (億・万 / 亿・万 / 억・만).
    public static function price(float $v): string
    {
        return match (app()->getLocale()) {
            'ja' => self::cjk($v, '億', '万', '', 'ルピア'),
            'zh' => self::cjk($v, '亿', '万', '', '印尼盾'),
            'ko' => self::cjk($v, '억', '만', ' ', ' 루피아'),
            default => self::latinPrice($v),
        };
    }

    // Nama lama; tetap dipakai oleh view dan kalkulator.
    public static function jt(float $v): string
    {
        return self::price($v);
    }

    private static function latinPrice(float $v): string
    {
        if ($v >= 1e9) {
            return 'Rp'.preg_replace('/[.,]?0+$/', '', self::num($v / 1e9, 3)).' '.__('miliar');
        }

        return 'Rp'.preg_replace('/[.,]0$/', '', self::num($v / 1e6, 1)).' '.__('juta');
    }

    private static function cjk(float $v, string $big, string $small, string $sep, string $suffix): string
    {
        $v = round($v / 1e4) * 1e4;
        $b = (int) floor($v / 1e8);
        $s = (int) round(($v - $b * 1e8) / 1e4);
        $parts = [];
        if ($b) {
            $parts[] = number_format($b).$big;
        }
        if ($s || ! $b) {
            $parts[] = number_format($s).$small;
        }

        return implode($sep, $parts).$suffix;
    }

    // Tautan WhatsApp dengan pesan pembuka dalam bahasa tampilan pengunjung; null bila nomor belum diisi.
    public static function waLink(?string $unit = null): ?string
    {
        $number = self::group('contact')['wa'];
        if (! $number) {
            return null;
        }

        $text = $unit
            ? __('Halo Bale Haven, saya tertarik dengan unit :unit. Saya menghubungi melalui website.', ['unit' => $unit])
            : __('Halo, saya tertarik dengan Bale Haven. Saya menghubungi melalui website.');

        return 'https://wa.me/'.$number.'?text='.rawurlencode($text);
    }

    public static function navigationUrl(string $anchor): string
    {
        $routes = ['units' => 'units', 'roi' => 'roi', 'gallery' => 'gallery', 'inquiry' => 'contact'];

        return isset($routes[$anchor]) ? SetLocale::pageUrl($routes[$anchor]) : SetLocale::pageUrl('home').'#'.$anchor;
    }

    public static function icon(string $name): string
    {
        $file = resource_path("icons/$name.svg");

        return is_file($file) ? preg_replace('~\s+(width|height|class)="[^"]*"~', '', file_get_contents($file)) : '';
    }

    // Link reel Instagram menjadi URL embed; null bila bukan link Instagram.
    public static function reelEmbed(?string $url): ?string
    {
        return preg_match('~instagram\.com/(?:[\w.]+/)?(reel|reels|p|tv)/([\w-]+)~', (string) $url, $m)
            ? 'https://www.instagram.com/'.($m[1] === 'reels' ? 'reel' : $m[1]).'/'.$m[2].'/embed'
            : null;
    }

    // Mengubah link Drive/YouTube menjadi URL embed.
    public static function embed(?string $url): string
    {
        $url = (string) $url;
        if (preg_match('~drive\.google\.com/file/d/([\w-]+)~', $url, $m)) {
            return 'https://drive.google.com/file/d/'.$m[1].'/preview';
        }
        if (preg_match('~(?:youtu\.be/|v=|embed/)([\w-]{6,})~', $url, $m)) {
            return 'https://www.youtube.com/embed/'.$m[1];
        }

        return $url;
    }
}
