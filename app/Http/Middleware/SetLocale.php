<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public const LOCALES = [
        'id' => 'Indonesia',
        'en' => 'English',
        'zh' => '中文',
        'ja' => '日本語',
        'ru' => 'Русский',
        'fr' => 'Français',
        'ko' => '한국어',
    ];

    public function handle(Request $request, Closure $next)
    {
        // CMS selalu berbahasa Indonesia.
        $locale = 'id';
        if (! $request->is('cms', 'cms/*')) {
            $prefix = isset(self::LOCALES[$request->segment(1)]) ? $request->segment(1) : null;
            $locale = $prefix ?: $request->cookie('lang') ?: $request->getPreferredLanguage(array_keys(self::LOCALES)) ?: 'id';
            if (! isset(self::LOCALES[$locale])) {
                $locale = 'id';
            }
            if ($prefix) {
                cookie()->queue(cookie('lang', $locale, 60 * 24 * 365));
            }
        }
        app()->setLocale($locale);

        return $next($request);
    }
}
