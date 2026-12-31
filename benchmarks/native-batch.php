<?php

declare(strict_types=1);

use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\PdfServiceProvider;
use Orchestra\Testbench\Foundation\Application;

require __DIR__.'/../vendor/autoload.php';

$app = Application::create();
$app->register(PdfServiceProvider::class);
$app['view']->addNamespace('bench', __DIR__);
config(['bloodpdf.binary' => null, 'bloodpdf.reuse_worker' => false, 'bloodpdf.fonts' => isset($argv[1])
    ? [['family' => 'Arial', 'path' => $argv[1]]] : []]);

function invoices(int $count, int $round, int $rows): Generator
{
    for ($i = 0; $i < $count; $i++) {
        $number = 10000 + $round * $count + $i;
        $items = [];
        for ($row = 1; $row <= $rows; $row++) {
            $items[$row] = 100 + ($number * $row) % 10000;
        }
        yield $number => view('bench::invoice', compact('number', 'items'))->render();
    }
}

function measure(bool $batch, int $count, int $round, int $rows): array
{
    $start = hrtime(true);
    $input = invoices($count, $round, $rows);
    $output = [];
    if ($batch) {
        $output = iterator_to_array(Pdf::nativeBatch($input));
    } else {
        foreach ($input as $number => $html) {
            $output[$number] = Pdf::html($html)->native()->output();
        }
    }

    return [(hrtime(true) - $start) / 1e6, $output];
}

printf("PHP %s, Laravel %s, %s %s, %s\n", PHP_VERSION, $app->version(), PHP_OS_FAMILY, php_uname('m'), $argv[1] ?? 'default fonts');
foreach ([[1, 8], [32, 8], [8, 1000]] as [$count, $rows]) {
    $timings = [[], []];
    // Warm up both paths, then alternate which one runs first.
    for ($round = 0; $round <= 15; $round++) {
        foreach ($round % 2 ? [1, 0] : [0, 1] as $batch) {
            [$time, $pdfs[$batch]] = measure((bool) $batch, $count, $round, $rows);
            if ($round > 0) {
                $timings[$batch][] = $time;
            }
        }
        if ($pdfs[0] !== $pdfs[1] || count(array_unique($pdfs[1])) !== $count) {
            throw new RuntimeException("PDF output or keys differ in round $round.");
        }
    }
    sort($timings[0]);
    sort($timings[1]);
    printf("Invoices %d, items per invoice %d, identical PDFs. Median of 15 runs in ms (min–max)\n", $count, $rows);
    foreach (['Single', 'Batch'] as $id => $label) {
        printf("%s %.2f (%.2f–%.2f)\n", $label, $timings[$id][7], $timings[$id][0], $timings[$id][14]);
    }
    printf("%.2fx\n", $timings[0][7] / $timings[1][7]);
}
