<?php

declare(strict_types=1);

require_once dirname(__DIR__).'/invoice-checks.php';

$labels = [
    'bloodpdf' => 'BloodPDF executable',
    'bloodpdf-php' => 'BloodPDF in PHP',
    'weasyprint-cli' => 'WeasyPrint CLI',
    'php-weasyprint' => 'pontedilana/php-weasyprint',
    'weasyprint-python' => 'WeasyPrint in a running Python process',
];

$csv = file(__DIR__.'/results.csv', FILE_IGNORE_NEW_LINES);
check(array_shift($csv) === 'items,round,invoice,renderer,ms,bytes,pages', 'Unexpected CSV header.');
check(count($csv) === 150, 'Expected 150 invoice exports.');
$results = [];
foreach ($csv as $line) {
    [$items, $round, $invoice, $name, $ms, $bytes, $pages] = explode(',', $line);
    check(in_array($items, ['8', '160'], true) && isset($labels[$name]), "Unknown benchmark case in $line");
    check(ctype_digit($round) && $round >= 1 && $round <= 15 && (string) (50100 + $round) === $invoice, "Invalid round in $line");
    check(! isset($results[$name][$items][$round]), "Duplicate result in $line");
    check(is_numeric($ms) && is_finite((float) $ms) && $ms > 0 && ctype_digit($bytes) && $bytes > 0, "Invalid measurement in $line");
    check($pages === ($items === '8' ? '1' : '5'), "Unexpected page count in $line");
    $results[$name][$items][$round] = ['ms' => (float) $ms, 'bytes' => (int) $bytes];
}

$guide = file_get_contents(__DIR__.'/README.md');
$readme = str_replace('**', '', file_get_contents(dirname(__DIR__, 3).'/README.md'));
foreach ($labels as $name => $label) {
    $timings = "| $label |";
    $row = "| $label |";
    foreach ([8, 160] as $items) {
        $samples = $results[$name][$items];
        check(count($samples) === 15, "Missing results for $name, $items items.");
        $engine = str_starts_with($name, 'bloodpdf') ? 'bloodpdf' : 'weasyprint';
        $path = dirname(__DIR__)."/samples/$engine-$items.pdf";
        check(filesize($path) === $samples[1]['bytes'], "Wrong sample size for $name, $items items.");
        if (in_array('--pdf', $argv, true) && in_array($name, ['bloodpdf', 'php-weasyprint'], true)) {
            inspectPdf($path, $items, $items === 8 ? 1 : 5);
        }
        $time = median(array_column($samples, 'ms'));
        $timings .= sprintf(' %.2f ms |', $time);
        $row .= sprintf(' %.2f ms | %.2f KiB |', $time, median(array_column($samples, 'bytes')) / 1024);
    }
    check(str_contains($readme, $timings), "Expected $timings");
    check(str_contains($guide, $row), "Expected $row");
}

echo "Verified 150 exports, 20 medians and four sample sizes.\n";
