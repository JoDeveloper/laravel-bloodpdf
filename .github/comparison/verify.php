<?php

declare(strict_types=1);

use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\PdfServiceProvider;
use Orchestra\Testbench\Foundation\Application;

const RENDERERS = [
    'bloodpdf' => 'Laravel BloodPDF',
    'laravel-dompdf' => 'Barryvdh Laravel Dompdf',
    'laravel-mpdf' => 'Laravel mPDF',
    'laravel-snappy' => 'Barryvdh Laravel Snappy',
    'spatie-bloodpdf' => 'Spatie with BloodPDF',
    'spatie-dompdf' => 'Spatie with Dompdf',
    'spatie-chrome' => 'Spatie with Chrome PHP',
    'spatie-browsershot' => 'Spatie with Browsershot',
];

function check(bool $ok, string $message): void
{
    if (! $ok) {
        throw new RuntimeException($message);
    }
}

function median(array $values): float
{
    sort($values, SORT_NUMERIC);

    return $values[intdiv(count($values), 2)];
}

function invoice(int $rows, int $round): array
{
    $items = [];
    for ($i = 1; $i <= $rows; $i++) {
        $items[1000 + $i] = 100 + (137 * $i) % 10000;
    }

    return ['number' => 50100 + $round, 'items' => $items, 'total' => number_format(array_sum($items) / 100, 2)];
}

function inspectPdf(string $file, int $rows, int $pages): void
{
    $path = escapeshellarg($file);
    exec("pdfinfo -f 1 -l $pages $path", $info, $code);
    $report = implode("\n", $info);
    check($code === 0 && preg_match("/^Pages:\s+$pages\s*$/m", $report), "Page count mismatch for $file");
    preg_match_all('/^Page\s+\d+ size:\s+([\d.]+) x ([\d.]+) pts/m', $report, $sizes, PREG_SET_ORDER);
    check(count($sizes) === $pages, "Missing page dimensions in $file");
    foreach ($sizes as [, $width, $height]) {
        check(abs($width - 595.28) < 2 && abs($height - 841.89) < 2, "Expected A4 in $file");
    }

    exec("pdftotext -layout $path -", $lines, $code);
    $text = preg_replace('/\s+/', ' ', implode(' ', $lines));
    $expected = invoice($rows, 1);
    check($code === 0 && str_contains($text, 'Invoice '.$expected['number'])
        && str_contains($text, 'Total USD '.$expected['total']), "Incorrect invoice or total in $file");
    preg_match_all('/Product (\d+) ([\d,]+\.\d{2})/', $text, $matches);
    check(count($matches[0]) === $rows, "Incorrect item count in $file");
    foreach ($expected['items'] as $sku => $cents) {
        $i = $sku - 1001;
        check($matches[1][$i] === (string) $sku && $matches[2][$i] === number_format($cents / 100, 2), "Incorrect product $sku in $file");
    }
}

// A new local timing is informational. Only the original worker should reproduce the original bytes.
function replayNative(string $workerHash, int $rounds): void
{
    require dirname(__DIR__, 2).'/vendor/autoload.php';
    $app = Application::create();
    $app->register(PdfServiceProvider::class);
    $app['view']->addNamespace('comparison', __DIR__);
    config(['bloodpdf.binary' => null, 'bloodpdf.fonts' => []]);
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
    $rounds = $data['environment']['rounds'];
    check($rounds === 15, 'Expected 15 measured rounds.');
    $readme = file_get_contents('../../README.md');
    $table = preg_replace('/\[([^\]]+)\]\([^)]+\)/', '$1', str_replace('**', '', $readme));
    $guide = file_get_contents('README.md');
    $csv = ['items,round,invoice,renderer,ms,bytes,pages'];
    $files = ['compare.php', 'invoice.blade.php', 'invoice-results.json'];

    foreach ([8, 160] as $rows) {
        $results = $data['results'][$rows];
        check(count($results) === count(RENDERERS), "Unexpected renderer count for $rows items.");
        foreach (RENDERERS as $name => $label) {
            $samples = $results[$name];
            foreach (['ms', 'bytes', 'pages'] as $metric) {
                $values = $samples[$metric];
                check(array_is_list($values) && count($values) === $rounds, "$name, $rows items: missing $metric measurements.");
                foreach ($values as $value) {
                    check((is_int($value) || ($metric === 'ms' && is_float($value))) && $value > 0 && is_finite($value), "Invalid $metric for $name.");
                }
            }
            $file = "samples/$name-$rows.pdf";
            $files[] = $file;
            $pages = $rows === 8 ? 1 : ($name === 'laravel-snappy' ? 4 : 5);
            check($samples['pages'] === array_fill(0, $rounds, $pages), "Unexpected pagination for $name.");
            check(filesize($file) === $samples['bytes'][0], "Round one size mismatch for $file");
            $link = sprintf('[%s bytes](%s) | %.2f–%.2f', number_format(filesize($file)), $file, min($samples['ms']), max($samples['ms']));
            check(str_contains($guide, $link), "Incorrect sample link, size or range for $file");
            if (in_array('--pdf', $argv, true)) {
                inspectPdf($file, $rows, $pages);
            }
            $times[$rows][$name] = median($samples['ms']);
            $bytes[$rows][$name] = median($samples['bytes']);
        }
        for ($i = 0; $i < $rounds; $i++) {
            foreach (RENDERERS as $name => $label) {
                $sample = $results[$name];
                $csv[] = sprintf('%d,%d,%d,%s,%.4f,%d,%d', $rows, $i + 1, 50101 + $i, $name, $sample['ms'][$i], $sample['bytes'][$i], $sample['pages'][$i]);
            }
        }
    }
    check(file('invoice-results.csv', FILE_IGNORE_NEW_LINES) === $csv, 'CSV and original JSON differ.');
    foreach (RENDERERS as $name => $label) {
        $row = sprintf('| %s | %.2f ms | %.2f KiB | %.2f ms | %.2f KiB |', $label,
            $times[8][$name], $bytes[8][$name] / 1024, $times[160][$name], $bytes[160][$name] / 1024);
        check(str_contains($table, $row), "README mismatch. Expected $row");
    }
    $difference = $bytes[8]['bloodpdf'] - $bytes[8]['laravel-dompdf'];
    $saving = round(100 * (1 - $bytes[160]['bloodpdf'] / $bytes[160]['laravel-dompdf']));
    check(str_contains($table, "$difference bytes smaller") && str_contains($table, "$saving% smaller PDF"), 'Size comparison differs from the medians.');
    foreach ($times as $values) {
        check(min($values) === $values['bloodpdf'], 'Check the fastest renderer claim.');
    }
    $hashes = array_map(fn ($file) => hash_file('sha256', $file).'  '.$file, $files);
    $recorded = file('SHA256SUMS', FILE_IGNORE_NEW_LINES);
    sort($hashes);
    sort($recorded);
    check($hashes === $recorded, 'SHA256SUMS does not match the benchmark inputs and original outputs.');
    echo "Verified 240 exports, 32 README medians, 16 sample sizes, timing ranges and SHA-256 checksums.\n";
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
