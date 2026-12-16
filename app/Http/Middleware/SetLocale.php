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

    public const SLUGS = [
        'id' => ['home' => '', 'units' => 'unit-harga', 'roi' => 'kalkulator-roi', 'gallery' => 'galeri', 'contact' => 'hubungi-kami', 'privacy' => 'kebijakan-privasi', 'terms' => 'syarat-ketentuan', 'faq' => 'faq'],
        'en' => ['home' => '', 'units' => 'units-and-prices', 'roi' => 'roi-calculator', 'gallery' => 'gallery', 'contact' => 'contact', 'privacy' => 'privacy-policy', 'terms' => 'terms', 'faq' => 'faq'],
        'ja' => ['home' => '', 'units' => 'units', 'roi' => 'roi', 'gallery' => 'gallery', 'contact' => 'contact', 'privacy' => 'privacy', 'terms' => 'terms', 'faq' => 'faq'],
        'zh' => ['home' => '', 'units' => 'huxing', 'roi' => 'shouyi', 'gallery' => 'tuku', 'contact' => 'lianxi', 'privacy' => 'yinsi', 'terms' => 'tiaokuan', 'faq' => 'faq'],
        'ko' => ['home' => '', 'units' => 'yunit', 'roi' => 'suik', 'gallery' => 'gaelleori', 'contact' => 'munui', 'privacy' => 'gaeinjeongbo', 'terms' => 'yakgwan', 'faq' => 'faq'],
        'fr' => ['home' => '', 'units' => 'logements-et-prix', 'roi' => 'simulateur', 'gallery' => 'galerie', 'contact' => 'contact', 'privacy' => 'confidentialite', 'terms' => 'conditions', 'faq' => 'faq'],
        'ru' => ['home' => '', 'units' => 'kvartiry', 'roi' => 'dohodnost', 'gallery' => 'galereya', 'contact' => 'kontakty', 'privacy' => 'konfidencialnost', 'terms' => 'usloviya', 'faq' => 'faq'],
    ];

    public static function pageUrl(string $page, array $params = [], ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return route($locale === 'id' ? $page : "$page.$locale", $params);
    }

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
