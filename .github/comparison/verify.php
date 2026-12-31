<?php

declare(strict_types=1);

use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\PdfServiceProvider;
use Orchestra\Testbench\Foundation\Application;

const RENDERERS = [
    'bloodpdf' => 'Laravel BloodPDF (Native)',
    'laravel-dompdf' => 'Barryvdh Laravel Dompdf',
    'laravel-mpdf' => 'Laravel mPDF',
    'laravel-snappy' => 'Barryvdh Laravel Snappy',
    'spatie-bloodpdf' => 'Spatie with BloodPDF (Native)',
    'spatie-dompdf' => 'Spatie with Dompdf',
    'spatie-chrome' => 'Spatie with Chrome PHP',
    'spatie-browsershot' => 'Spatie with Browsershot',
    'bloodpdf-php' => 'Laravel BloodPDF (PHP fallback)',
    'weasyprint-cli' => 'WeasyPrint CLI',
    'php-weasyprint' => 'pontedilana/php-weasyprint',
    'weasyprint-python' => 'WeasyPrint (reused Python process)',
];

require __DIR__.'/invoice-checks.php';

// A new local timing is informational. Only the original worker should reproduce the original bytes.
function replayNative(string $workerHash, int $rounds): void
{
    require dirname(__DIR__, 2).'/vendor/autoload.php';
    $app = Application::create();
    $app->register(PdfServiceProvider::class);
    $app['view']->addNamespace('comparison', __DIR__);
    config(['bloodpdf.binary' => null, 'bloodpdf.fonts' => [], 'bloodpdf.runtime' => 'auto', 'bloodpdf.reuse_worker' => false]);
    $sameWorker = hash_file('sha256', BundledBinaries::bloodpdf()) === $workerHash;
    foreach ([8, 160] as $rows) {
        $times = $sizes = [];
        for ($round = 0; $round <= $rounds; $round++) {
            $html = view('comparison::invoice', invoice($rows, $round))->render();
            gc_collect_cycles();
            $start = hrtime(true);
            $pdf = Pdf::html($html)->format('A4')->margin(12)->output();
            $ms = (hrtime(true) - $start) / 1e6;
            if ($round > 0) {
                $times[] = $ms;
                $sizes[] = strlen($pdf);
            }
            if ($round === 1) {
                $samePdf = $pdf === file_get_contents(__DIR__."/samples/bloodpdf-$rows.pdf");
                check(! $sameWorker || $samePdf, "Round one differs with the recorded worker for $rows items.");
            }
        }
        printf("Local native replay, %d items: %.2f ms, %.2f KiB. Round one %s the saved PDF.\n",
            $rows, median($times), median($sizes) / 1024, $samePdf ? 'matches' : 'differs from');
    }
}

try {
    chdir(__DIR__);
    $data = json_decode(file_get_contents('invoice-results.json'), true, flags: JSON_THROW_ON_ERROR);
    $rounds = $data['environment']['rounds'] ?? null;
    check($rounds === 15, 'Expected 15 measured rounds.');
    check(array_keys($data['results']) === [8, 160], 'Expected both invoice sizes.');
    $readme = file_get_contents('../../README.md');
    $table = preg_replace('/\[([^\]]+)\]\([^)]+\)/', '$1', str_replace('**', '', $readme));
    check(preg_match('/^## Laravel PDF package comparison\R(.*?)(?=^## |\z)/ms', $table, $section) === 1, 'Missing README comparison.');
    check(preg_match_all('/^\|.*\|$/m', $section[1], $lines) === count(RENDERERS) + 2, 'Expected one table of 12 configurations.');
    $tableRows = array_slice($lines[0], 2);
    $guide = file_get_contents('README.md');
    $csv = ['items,round,invoice,renderer,ms,bytes,pages'];
    $files = [
        'compare.php',
        'invoice-checks.php',
        'invoice.blade.php',
        'invoice-results.json',
        'invoice-results.csv',
        'weasyprint/worker.py',
    ];
    $totalSamples = 0;

    foreach ([8, 160] as $rows) {
        $results = $data['results'][$rows];
        check(array_keys($results) === array_keys(RENDERERS), "Renderer list or order differs for $rows items.");
        foreach (RENDERERS as $name => $label) {
            $samples = $results[$name];
            check(array_keys($samples) === ['ms', 'bytes', 'pages'], "Unexpected fields for $name, $rows items.");
            foreach (['ms', 'bytes', 'pages'] as $metric) {
                $values = $samples[$metric];
                check(array_is_list($values) && count($values) === $rounds, "$name, $rows items: missing $metric measurements.");
                foreach ($values as $value) {
                    check((is_int($value) || ($metric === 'ms' && is_float($value))) && $value > 0 && is_finite($value), "Invalid $metric for $name.");
                }
            }
            $file = "samples/$name-$rows.pdf";
            check(is_file($file), "Missing sample PDF: $file");
            $files[] = $file;
            $pages = $samples['pages'][0];
            check($samples['pages'] === array_fill(0, $rounds, $pages), "Unexpected pagination for $name.");
            check(filesize($file) === $samples['bytes'][0], "Round one size mismatch for $file");
            $link = sprintf('[%s bytes](%s) | %.2f–%.2f', number_format(filesize($file)), $file, min($samples['ms']), max($samples['ms']));
            check(str_contains($guide, $link), "Incorrect sample link, size or range for $file");
            if (in_array('--pdf', $argv, true)) {
                inspectPdf($file, $rows, $pages);
            }
            $times[$rows][$name] = median($samples['ms']);
            $bytes[$rows][$name] = median($samples['bytes']);
            $totalSamples += $rounds;
        }
        for ($i = 0; $i < $rounds; $i++) {
            foreach (RENDERERS as $name => $label) {
                $sample = $results[$name];
                $csv[] = sprintf('%d,%d,%d,%s,%.4f,%d,%d', $rows, $i + 1, 50101 + $i, $name, $sample['ms'][$i], $sample['bytes'][$i], $sample['pages'][$i]);
            }
        }
    }
    check($totalSamples === 360, 'Expected exactly 360 measured exports.');
    check(file('invoice-results.csv', FILE_IGNORE_NEW_LINES) === $csv, 'CSV and original JSON differ.');
    foreach (RENDERERS as $name => $label) {
        $row = sprintf('| %s | %.2f ms | %.2f KiB | %.2f ms | %.2f KiB |', $label,
            $times[8][$name], $bytes[8][$name] / 1024, $times[160][$name], $bytes[160][$name] / 1024);
        check(in_array($row, $tableRows, true), "README mismatch. Expected $row");
    }
    foreach ([8, 160] as $rows) {
        if (preg_match('/under (\d+(?:\.\d+)?) ms/', $section[1], $claim)) {
            check(max($times[$rows]['bloodpdf'], $times[$rows]['spatie-bloodpdf']) < (float) $claim[1], 'Check the median time claim.');
        }
        foreach (['spatie-bloodpdf', 'bloodpdf-php'] as $name) {
            check(hash_file('sha256', "samples/$name-$rows.pdf") === hash_file('sha256', "samples/bloodpdf-$rows.pdf"), "BloodPDF samples differ for $rows items.");
        }
    }
    $hashes = array_map(fn ($file) => hash_file('sha256', $file).'  '.$file, $files);
    $recorded = file('SHA256SUMS', FILE_IGNORE_NEW_LINES);
    sort($hashes);
    sort($recorded);
    check($hashes === $recorded, 'SHA256SUMS does not match the benchmark inputs and outputs.');
    echo "Verified 360 exports, 48 README medians, 24 sample sizes, timing ranges and SHA-256 checksums.\n";
    if (in_array('--pdf', $argv, true)) {
        echo "Verified all sample pages, products, prices and totals using Poppler.\n";
    }
    if (in_array('--native', $argv, true)) {
        replayNative($data['environment']['worker_sha256'], $rounds);
    }
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage().PHP_EOL);
    exit(1);
}
