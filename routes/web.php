<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\TrackEventController;
use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/unit-harga', [SiteController::class, 'section'])->defaults('section', 'units')->name('units');
Route::get('/kalkulator-roi', [SiteController::class, 'section'])->defaults('section', 'roi')->name('roi');
Route::get('/galeri', [SiteController::class, 'section'])->defaults('section', 'gallery')->name('gallery');
Route::get('/hubungi-kami', [SiteController::class, 'section'])->defaults('section', 'inquiry')->name('contact');
Route::get('/kebijakan-privasi', [SiteController::class, 'page'])->defaults('page', 'privacy')->name('privacy');
Route::get('/syarat-ketentuan', [SiteController::class, 'page'])->defaults('page', 'terms')->name('terms');
Route::get('/faq', [SiteController::class, 'page'])->defaults('page', 'faq')->name('faq');

Route::post('/t/e', TrackEventController::class)->middleware('throttle:60,1')->name('track.event');

Route::get('/sitemap.xml', function () {
    $pages = array_keys(SetLocale::SLUGS['id']);
    $codes = array_keys(SetLocale::LOCALES);
    $url = fn (string $code, string $page) => SetLocale::pageUrl($page, [], $code);
    $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">';
    foreach ($pages as $page) {
        foreach ($codes as $code) {
            $xml .= '<url><loc>'.$url($code, $page).'</loc>';
            foreach ($codes as $alt) {
                $xml .= '<xhtml:link rel="alternate" hreflang="'.$alt.'" href="'.$url($alt, $page).'"/>';
            }
            $xml .= '</url>';
        }
    }

    return response($xml.'</urlset>', 200, ['Content-Type' => 'application/xml']);
})->name('sitemap');

foreach (SetLocale::SLUGS as $locale => $pages) {
    if ($locale === 'id') {
        continue;
    }
    foreach ($pages as $page => $slug) {
        $path = '/'.$locale.($slug ? '/'.$slug : '');
        if ($page === 'home') {
            $route = Route::get($path, [SiteController::class, 'home']);
        } elseif (in_array($page, ['units', 'roi', 'gallery', 'contact'], true)) {
            $route = Route::get($path, [SiteController::class, 'section'])->defaults('section', $page === 'contact' ? 'inquiry' : $page);
        } else {
            $route = Route::get($path, [SiteController::class, 'page'])->defaults('page', $page);
        }
        $route->name("$page.$locale");
        if ($slug !== SetLocale::SLUGS['id'][$page]) {
            Route::get('/'.$locale.'/'.SetLocale::SLUGS['id'][$page], function (Request $request) use ($page, $locale) {
                return redirect()->to(SetLocale::pageUrl($page, $request->query(), $locale), 301);
            });
        }
    }
}

Route::post('/inquiry', [InquiryController::class, 'store'])->middleware('throttle:6,1')->name('inquiry.store');
Route::get('/lang/{locale}', function (Request $request, string $locale) {
    abort_unless(isset(SetLocale::LOCALES[$locale]), 404);
    $page = $request->query('page', 'home');
    abort_unless(is_string($page) && isset(SetLocale::SLUGS['id'][$page]), 404);

    return redirect(SetLocale::pageUrl($page, $request->only(['unit', 'visit']), $locale))
        ->withCookie(cookie('lang', $locale, 60 * 24 * 365));
})->name('lang');
Route::get('/terima-kasih', [InquiryController::class, 'thanks'])->name('inquiry.thanks');

Route::prefix('cms')->name('admin.')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'show'])->name('login');
    Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:8,1');

    Route::middleware('auth')->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('traffic', [Admin\TrafficController::class, 'index'])->middleware('can.cms:traffic.view')->name('traffic');
        Route::get('leads/export', [Admin\LeadController::class, 'export'])->middleware('can.cms:leads.export')->name('leads.export');
        Route::get('leads', [Admin\LeadController::class, 'index'])->middleware('can.cms:leads.view')->name('leads.index');
        Route::get('leads/{lead}', [Admin\LeadController::class, 'show'])->middleware('can.cms:leads.view')->name('leads.show');
        Route::put('leads/{lead}', [Admin\LeadController::class, 'update'])->middleware('can.cms:leads.edit')->name('leads.update');
        Route::delete('leads/{lead}', [Admin\LeadController::class, 'destroy'])->middleware('can.cms:leads.delete')->name('leads.destroy');
        Route::get('content/{group?}', [Admin\ContentController::class, 'edit'])->middleware('can.cms:content.manage')->name('content.edit');
        Route::put('content/{group}', [Admin\ContentController::class, 'update'])->middleware('can.cms:content.manage')->name('content.update');
        Route::resource('units', Admin\UnitController::class)->except('show')->middleware('can.cms:units.manage');
        Route::resource('users', Admin\UserController::class)->except('show')->middleware('can.cms:users.manage');
    });
});
