<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\SiteController;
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

// URL per bahasa: /en, /ja, /en/unit-harga, dst.
foreach (array_diff(array_keys(SetLocale::LOCALES), ['id']) as $code) {
    Route::prefix($code)->group(function () use ($code) {
        Route::get('/', [SiteController::class, 'home'])->name("home.$code");
        Route::get('/unit-harga', [SiteController::class, 'section'])->defaults('section', 'units');
        Route::get('/kalkulator-roi', [SiteController::class, 'section'])->defaults('section', 'roi');
        Route::get('/galeri', [SiteController::class, 'section'])->defaults('section', 'gallery');
        Route::get('/hubungi-kami', [SiteController::class, 'section'])->defaults('section', 'inquiry');
        Route::get('/kebijakan-privasi', [SiteController::class, 'page'])->defaults('page', 'privacy');
        Route::get('/syarat-ketentuan', [SiteController::class, 'page'])->defaults('page', 'terms');
        Route::get('/faq', [SiteController::class, 'page'])->defaults('page', 'faq');
    });
}

Route::post('/inquiry', [InquiryController::class, 'store'])->middleware('throttle:6,1')->name('inquiry.store');
Route::get('/lang/{locale}', function (Request $request, string $locale) {
    abort_unless(isset(SetLocale::LOCALES[$locale]), 404);
    $prev = url()->previous();
    $back = str_starts_with($prev, $request->getSchemeAndHttpHost()) ? $prev : route('home');

    return redirect($back)->withCookie(cookie('lang', $locale, 60 * 24 * 365));
})->name('lang');
Route::get('/terima-kasih', [InquiryController::class, 'thanks'])->name('inquiry.thanks');

Route::prefix('cms')->name('admin.')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'show'])->name('login');
    Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:8,1');

    Route::middleware('auth')->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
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
