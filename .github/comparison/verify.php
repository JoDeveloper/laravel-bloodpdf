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

function verifyWorkerBenchmarks(string $readme): void
{
    $facades = file('../../benchmarks/native-facades.csv', FILE_IGNORE_NEW_LINES);
    $batches = file('../../benchmarks/native-worker.csv', FILE_IGNORE_NEW_LINES);
    $guide = file_get_contents('../../benchmarks/README.md');
    check(array_shift($facades) === 'items,round,direct_fresh_ms,spatie_fresh_ms,direct_reused_ms,spatie_reused_ms', 'Unexpected facade CSV header.');
    check(array_shift($batches) === 'items,round,mode,first_ms,total_ms', 'Unexpected worker CSV header.');
    check(count($facades) === 600 && count($batches) === 1200, 'Expected 300 rounds per worker case.');
    check(str_contains($readme, '300 rounds') && str_contains($readme, '| Invoice | Package and driver | Fresh worker | Reused worker |'),
        'Missing 300-round worker comparison.');

    $i = $j = 0;
    foreach ([8, 160] as $items) {
        $times = $first = $totals = [];
        for ($round = 1; $round <= 300; $round++) {
            $row = explode(',', $facades[$i++]);
            check(count($row) === 6 && $row[0] === (string) $items && $row[1] === (string) $round, "Invalid facade row $i.");
            foreach (array_slice($row, 2) as $column => $ms) {
                check(is_numeric($ms) && is_finite((float) $ms) && $ms > 0, "Invalid time in facade row $i.");
                $times[$column][] = (float) $ms;
            }
            foreach ($round % 2 ? ['reuse', 'fresh'] : ['fresh', 'reuse'] as $mode) {
                $row = explode(',', $batches[$j++]);
                check(count($row) === 5 && array_slice($row, 0, 3) === [(string) $items, (string) $round, $mode], "Invalid batch row $j.");
                check(is_numeric($row[3]) && is_numeric($row[4]) && is_finite((float) $row[4])
                    && $row[3] > 0 && $row[4] > $row[3], "Invalid times in batch row $j.");
                $first[$mode][] = (float) $row[3];
                $totals[$mode][] = (float) $row[4];
            }
        }
        foreach (['Laravel BloodPDF', 'Spatie with BloodPDF'] as $index => $label) {
            $row = sprintf('| %d items | %s | %.2f ms | %.2f ms |', $items, $label,
                median($times[$index]), median($times[$index + 2]));
            check(str_contains($readme, $row), "Benchmark table mismatch. Expected $row");
        }
        $fresh = median($totals['fresh']);
        $reuse = median($totals['reuse']);
        $row = sprintf('| %d | %.2f ms | %.2f ms | %.2f ms | %.2f× |', $items, median($first['reuse']), $fresh, $reuse, $fresh / $reuse);
        check(str_contains($guide, $row), "Batch benchmark mismatch. Expected $row");
    }
}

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
    check($rounds === 300, 'Expected 300 measured rounds.');
    check(($data['environment']['reuse_worker'] ?? null) === false, 'Expected fresh native processes.');
    check(array_keys($data['results']) === [8, 160], 'Expected both invoice sizes.');
    $readme = file_get_contents('../../benchmarks/README.md');
    $table = preg_replace('/\[([^\]]+)\]\([^)]+\)/', '$1', str_replace('**', '', $readme));
    check(preg_match('/^## Laravel PDF package comparison\R(.*?)(?=^## |\z)/ms', $table, $section) === 1, 'Missing benchmark comparison.');
    check(str_contains($section[1], '300 rounds') && str_contains($section[1], '7,200'), 'Missing comparison sample counts.');
    check(preg_match_all('/^\|.*\|$/m', $section[1], $lines) === count(RENDERERS) + 2, 'Expected one table of 12 configurations.');
    check($lines[0][0] === '| Package and driver | Time (8 items) | Size (8 items) | Time (160 items) | Size (160 items) |',
        'Incorrect time and size columns.');
    check(preg_match('/^## Fresh and reused workers\R(.*?)(?=^## |\z)/ms', $table, $workers) === 1, 'Missing worker comparison.');
    verifyWorkerBenchmarks($workers[1]);
    $tableRows = array_slice($lines[0], 2);
    $guide = file_get_contents('README.md');
    $csv = ['items,round,invoice,renderer,ms,bytes,pages'];
    $files = [
        '../../benchmarks/native-facades.php',
        '../../benchmarks/native-facades.csv',
        '../../benchmarks/native-worker.php',
        '../../benchmarks/native-worker.csv',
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
    check($totalSamples === 7200, 'Expected exactly 7,200 measured exports.');
    check(file('invoice-results.csv', FILE_IGNORE_NEW_LINES) === $csv, 'CSV and original JSON differ.');
    $order = $times[160];
    asort($order, SORT_NUMERIC);
    $expectedRows = [];
    foreach (array_keys($order) as $name) {
        $label = RENDERERS[$name];
        $row = sprintf('| %s | %.2f ms | %.2f KiB | %.2f ms | %.2f KiB |', $label,
            $times[8][$name], $bytes[8][$name] / 1024, $times[160][$name], $bytes[160][$name] / 1024);
        check(in_array($row, $tableRows, true), "Benchmark table mismatch. Expected $row");
        $expectedRows[] = $row;
    }
    check($expectedRows === $tableRows, 'Sort the comparison by median time for 160 items.');
    foreach ([8, 160] as $rows) {
        foreach (['spatie-bloodpdf', 'bloodpdf-php'] as $name) {
            check($data['results'][$rows][$name]['bytes'] === $data['results'][$rows]['bloodpdf']['bytes'],
                "BloodPDF sizes differ for $rows items.");
            check(hash_file('sha256', "samples/$name-$rows.pdf") === hash_file('sha256', "samples/bloodpdf-$rows.pdf"), "BloodPDF samples differ for $rows items.");
        }
    }
    $hashes = array_map(fn ($file) => hash_file('sha256', $file).'  '.$file, $files);
    $recorded = file('SHA256SUMS', FILE_IGNORE_NEW_LINES);
    sort($hashes);
    sort($recorded);
    check($hashes === $recorded, 'SHA256SUMS does not match the benchmark inputs and outputs.');
    echo "Verified 2,400 facade timings and 1,200 sets of 16 invoices across 300 rounds per case.\n";
    echo "Verified 7,200 exports, 48 comparison medians, 24 sample sizes, timing ranges and SHA-256 checksums.\n";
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
