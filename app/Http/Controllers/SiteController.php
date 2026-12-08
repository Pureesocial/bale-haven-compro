<?php

namespace App\Http\Controllers;

use App\Models\UnitType;
use App\Support\Content;

class SiteController extends Controller
{
    public function home()
    {
        return view('home', [
            'units' => UnitType::where('is_published', true)->orderBy('sort')->get(),
        ]);
    }

    public function section(string $section)
    {
        abort_unless(in_array($section, ['units', 'roi', 'gallery', 'inquiry'], true), 404);
        $hidden = array_map('trim', explode(',', Content::group('menu')['hidden_sections']));
        abort_if($section !== 'inquiry' && in_array($section, $hidden, true), 404);

        return view('home', [
            'section' => $section,
            'units' => UnitType::where('is_published', true)->orderBy('sort')->get(),
        ]);
    }

    public function page(string $page)
    {
        abort_unless(in_array($page, ['privacy', 'terms', 'faq'], true), 404);

        return view('legal.'.$page);
    }
}
