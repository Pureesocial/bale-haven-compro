<?php

namespace App\Support;

use App\Models\Setting;

class Content
{
    private static array $cache = [];

    public static function defaults(string $group): array
    {
        $out = [];
        foreach (config("content.groups.$group.fields", []) as $k => $f) {
            $out[$k] = $f['default'] ?? ($f['type'] === 'list' ? [] : '');
        }

        return $out;
    }

    // Nilai tersimpan menimpa default; field yang belum pernah disimpan memakai default.
    public static function group(string $group): array
    {
        if (! isset(self::$cache[$group])) {
            $saved = [];
            try {
                $row = Setting::find($group);
                $saved = $row ? (json_decode($row->value, true) ?: []) : [];
            } catch (\Throwable) {
            }
            self::$cache[$group] = array_replace(self::defaults($group), $saved);
        }

        return self::$cache[$group];
    }

    public static function save(string $group, array $values): void
    {
        Setting::updateOrCreate(['key' => $group], ['value' => json_encode($values, JSON_UNESCAPED_UNICODE)]);
        unset(self::$cache[$group]);
    }

    public static function url(?string $path): string
    {
        if (! $path) {
            return '';
        }

        return str_starts_with($path, 'http') ? $path : asset($path);
    }

    public static function navigationUrl(string $anchor): string
    {
        $routes = ['units' => 'units', 'roi' => 'roi', 'gallery' => 'gallery', 'inquiry' => 'contact'];

        return isset($routes[$anchor]) ? route($routes[$anchor]) : route('home').'#'.$anchor;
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
