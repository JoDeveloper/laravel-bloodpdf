<?php

declare(strict_types=1);

use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\NativeRuntime;
use JoDeveloper\LaravelPdf\PdfServiceProvider;
use JoDeveloper\LaravelPdf\Renderers\NativeWorker;
use Orchestra\Testbench\Foundation\Application;

require __DIR__.'/../vendor/autoload.php';
require __DIR__.'/../.github/comparison/invoice-checks.php';

$app = Application::create();
$app->register(PdfServiceProvider::class);
$app['view']->addNamespace('comparison', __DIR__.'/../.github/comparison');
config(['bloodpdf.binary' => null, 'bloodpdf.fonts' => [], 'bloodpdf.runtime' => 'auto']);
check(NativeRuntime::canExecute(BundledBinaries::bloodpdf()) && NativeWorker::supports([], ''),
    'This comparison requires the bundled executable and selectable process pipes.');

$csv = isset($argv[1]) ? fopen($argv[1], 'xb') : null;
check($csv !== false, 'Choose a new CSV path.');
if ($csv) {
    fwrite($csv, "items,round,mode,first_ms,total_ms\n");
}

printf("PHP %s, Laravel %s, %s %s\n", PHP_VERSION, $app->version(), PHP_OS_FAMILY, php_uname('m'));
foreach ([8, 160] as $items) {
    $totals = $first = [];
    for ($round = 0; $round <= 300; $round++) {
        $documents = [];
        for ($i = 0; $i < 16; $i++) {
            $documents[] = view('comparison::invoice', invoice($items, 16 * $round + $i))->render();
        }
        $pdfs = [];
        foreach ($round % 2 ? ['reuse', 'fresh'] : ['fresh', 'reuse'] as $mode) {
            config(['bloodpdf.reuse_worker' => $mode === 'reuse']);
            $app->forgetScopedInstances();
            gc_collect_cycles();
            $start = hrtime(true);
            foreach ($documents as $index => $html) {
                $pdfs[$mode][] = Pdf::html($html)->format('A4')->margin(12)->output();
                if ($index === 0) {
                    $initial = (hrtime(true) - $start) / 1e6;
                }
            }
            // Include process shutdown as well as startup in the total.
            $app->forgetScopedInstances();
            $total = (hrtime(true) - $start) / 1e6;
            if ($round > 0) {
                $first[$mode][] = $initial;
                $totals[$mode][] = $total;
                if ($csv) {
                    fprintf($csv, "%d,%d,%s,%.4f,%.4f\n", $items, $round, $mode, $initial, $total);
                }
            }
        }
        check($pdfs['fresh'] === $pdfs['reuse'] && count(array_unique($pdfs['reuse'])) === 16,
            "Output mismatch for $items items, round $round.");
    }
    printf("%d items, first PDF %.2f → %.2f ms, all 16 PDFs %.2f → %.2f ms (%.2fx)\n", $items,
        median($first['fresh']), median($first['reuse']), median($totals['fresh']), median($totals['reuse']),
        median($totals['fresh']) / median($totals['reuse']));
}
