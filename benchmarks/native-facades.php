<?php

declare(strict_types=1);

use Composer\InstalledVersions;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\NativeRuntime;
use JoDeveloper\LaravelPdf\PdfServiceProvider;
use JoDeveloper\LaravelPdf\Renderers\NativeWorker;
use Orchestra\Testbench\Foundation\Application;
use Spatie\LaravelPdf\Facades\Pdf as SpatiePdf;
use Spatie\LaravelPdf\PdfServiceProvider as SpatieProvider;

require __DIR__.'/../vendor/autoload.php';
require __DIR__.'/../.github/comparison/invoice-checks.php';

$app = Application::create();
$app->register(SpatieProvider::class);
$app->register(PdfServiceProvider::class);
$app['view']->addNamespace('comparison', __DIR__.'/../.github/comparison');
config([
    'bloodpdf.binary' => null,
    'bloodpdf.fonts' => [],
    'bloodpdf.runtime' => 'auto',
    'bloodpdf.reuse_worker' => true,
    'laravel-pdf.cache.automatic' => false,
]);
$binary = BundledBinaries::bloodpdf();
check(NativeRuntime::canExecute($binary) && NativeWorker::supports([], ''),
    'This comparison requires the bundled executable and selectable process pipes.');

$renderers = [
    'direct' => fn ($html) => Pdf::html($html)->format('A4')->margin(12)->output(),
    'spatie' => fn ($html) => SpatiePdf::html($html)->driver('bloodpdf')->format('A4')
        ->margins(12, 12, 12, 12)->generatePdfContent(),
];
// Confirm that the timed call really was the first or second document on this process.
$documents = new ReflectionProperty(NativeWorker::class, 'documents');
$csv = isset($argv[1]) ? fopen($argv[1], 'xb') : null;
check($csv !== false, 'Choose a new CSV path.');
if ($csv) {
    fwrite($csv, "items,round,direct_fresh_ms,spatie_fresh_ms,direct_reused_ms,spatie_reused_ms\n");
}
printf("PHP %s, Laravel %s, Spatie %s, %s %s, worker SHA-256 %s\n", PHP_VERSION, $app->version(),
    InstalledVersions::getPrettyVersion('spatie/laravel-pdf'), PHP_OS_FAMILY, php_uname('m'), hash_file('sha256', $binary));

foreach ([8, 160] as $items) {
    $samples = $seen = [];
    $primer = view('comparison::invoice', invoice($items, -1))->render();
    for ($round = 0; $round <= 300; $round++) {
        $html = view('comparison::invoice', invoice($items, $round))->render();
        $pdfs = [];
        // Balance both orders over each block of four rounds.
        foreach ($round % 4 < 2 ? ['fresh', 'reused'] : ['reused', 'fresh'] as $mode) {
            foreach ($round % 2 ? $renderers : array_reverse($renderers) as $name => $render) {
                $app->forgetScopedInstances();
                if ($mode === 'reused') {
                    $render($primer);
                }
                gc_collect_cycles();
                $start = hrtime(true);
                $pdf = $render($html);
                $ms = (hrtime(true) - $start) / 1e6;
                check($documents->getValue(app(NativeWorker::class)) === ($mode === 'fresh' ? 1 : 2),
                    "Unexpected worker state for $name, $mode, round $round.");
                $pdfs[] = $pdf;
                if ($round > 0) {
                    $samples[$mode][$name][$round] = $ms;
                }
            }
        }
        $app->forgetScopedInstances();
        check(count(array_unique($pdfs)) === 1, "PDFs differ for $items items, round $round.");
        if ($round === 0) {
            continue;
        }
        $seen[hash('sha256', $pdf)] = true;
        if ($csv) {
            fprintf($csv, "%d,%d,%.6f,%.6f,%.6f,%.6f\n", $items, $round,
                $samples['fresh']['direct'][$round], $samples['fresh']['spatie'][$round],
                $samples['reused']['direct'][$round], $samples['reused']['spatie'][$round]);
        }
    }
    check(count($seen) === 300, "Expected 300 distinct invoices with $items items.");
    foreach (['fresh', 'reused'] as $mode) {
        printf("%d items, %s worker, direct %.2f ms, Spatie %.2f ms\n", $items, $mode,
            median($samples[$mode]['direct']), median($samples[$mode]['spatie']));
    }
}
