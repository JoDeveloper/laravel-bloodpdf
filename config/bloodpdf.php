<?php

declare(strict_types=1);

return [
    // Use 'php' to run in process even if the worker is executable.
    'runtime' => env('BLOODPDF_RUNTIME', 'auto'),
    'binary' => env('BLOODPDF_BINARY'),
    'timeout' => (int) env('BLOODPDF_TIMEOUT', 60),
    'reuse_worker' => env('BLOODPDF_REUSE_WORKER', true),

    // Exact HTTPS hostnames for Pdf::route(). Leave empty to stay offline.
    'remote_asset_hosts' => array_values(array_filter(array_map(
        'trim', explode(',', (string) env('BLOODPDF_REMOTE_ASSET_HOSTS', ''))
    ))),

    'charts' => [
        'timeout' => (float) env('BLOODPDF_CHARTS_TIMEOUT', 5),
    ],

    // Use absolute paths to TrueType files, one entry for each weight.
    'fonts' => [
        // ['family' => 'Noto Sans Arabic', 'path' => resource_path('fonts/NotoSansArabic-Regular.ttf')],
    ],

];
