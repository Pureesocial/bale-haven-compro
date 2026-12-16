<?php

return [
    'whatsapp' => env('WA_NUMBER', ''),
    'ga4_id' => env('GA4_ID'),
    // Bila GTM_ID diisi, GA4 sebaiknya dipasang di dalam GTM (GA4_ID tidak dimuat langsung agar tidak terhitung ganda).
    'gtm_id' => preg_match('/^GTM-[A-Z0-9]{4,}$/', (string) env('GTM_ID')) ? env('GTM_ID') : null,
    'meta_pixel_id' => env('META_PIXEL_ID'),
    // Cari negara pengunjung lewat api.country.is (hanya IP dikirim, tidak disimpan). Isi GEO_LOOKUP=false untuk mematikan.
    'geo_lookup' => filter_var(env('GEO_LOOKUP', true), FILTER_VALIDATE_BOOLEAN),
    'sales_email' => env('SALES_EMAIL', 'info@balehaven.com'),
];
