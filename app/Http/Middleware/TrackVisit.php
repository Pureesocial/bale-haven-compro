<?php

namespace App\Http\Middleware;

use App\Support\Traffic;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TrackVisit
{
    public function handle(Request $request, Closure $next)
    {
        return $next($request);
    }

    // Berjalan setelah respons terkirim, jadi tidak memperlambat halaman.
    public function terminate(Request $request, $response): void
    {
        if (! $request->isMethod('GET')
            || $response->getStatusCode() !== 200
            || $request->is('cms', 'cms/*', 'lang/*', 't/*', 'up')
            || ! str_contains((string) $response->headers->get('Content-Type'), 'text/html')
            || str_contains((string) $request->headers->get('Sec-Purpose').$request->headers->get('Purpose'), 'prefetch')) {
            return;
        }

        try {
            Traffic::record($request);
        } catch (\Throwable $e) {
            Log::warning('Pencatatan traffic gagal: '.$e->getMessage());
        }
    }
}
