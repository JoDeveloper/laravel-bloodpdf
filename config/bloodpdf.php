<?php

declare(strict_types=1);

return [
    'binary' => env('BLOODPDF_BINARY'),
    'timeout' => (int) env('BLOODPDF_TIMEOUT', 60),

    'charts' => [
        'timeout' => (float) env('BLOODPDF_CHARTS_TIMEOUT', 5),
    ],

    // Use absolute paths to TrueType files, one entry for each weight.
    'fonts' => [
        // ['family' => 'Noto Sans Arabic', 'path' => resource_path('fonts/NotoSansArabic-Regular.ttf')],
    ],

];
