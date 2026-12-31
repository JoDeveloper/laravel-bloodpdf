<?php

declare(strict_types=1);

return [
    // The default for Blade, raw HTML and Laravel routes. Pdf::url() starts in Browser.
    'default' => env('BLOODPDF_MODE', 'native'),

    'binary' => env('BLOODPDF_BINARY'),
    'timeout' => (int) env('BLOODPDF_TIMEOUT', 60),

    'charts' => [
        'binary' => env('BLOODPDF_CHARTS_BINARY'),
        'timeout' => (float) env('BLOODPDF_CHARTS_TIMEOUT', 5),
    ],

    // Use absolute paths to TrueType files, one entry for each weight.
    'fonts' => [
        // ['family' => 'Noto Sans Arabic', 'path' => resource_path('fonts/NotoSansArabic-Regular.ttf')],
    ],

    'browser' => [
        'chrome_path' => env('BLOODPDF_CHROME_PATH'),
        'cache_path' => env('BLOODPDF_BROWSER_CACHE'),
        'auto_download' => env('BLOODPDF_BROWSER_AUTO_DOWNLOAD', true),
        'download_timeout' => (int) env('BLOODPDF_BROWSER_DOWNLOAD_TIMEOUT', 180),
        'timeout' => (int) env('BLOODPDF_BROWSER_TIMEOUT', 60),
    ],
];
