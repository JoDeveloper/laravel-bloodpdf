<?php

declare(strict_types=1);

use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\NativeRuntime;
use JoDeveloper\LaravelPdf\PdfServiceProvider;
use Orchestra\Testbench\Foundation\Application;

// Each block runs in its own process so the previous renderer cannot
// contribute compiled PHP classes or an earlier peak.
require __DIR__.'/../vendor/autoload.php';
require __DIR__.'/../.github/comparison/invoice-checks.php';

$items = (int) ($argv[1] ?? 1000);
$rounds = (int) ($argv[2] ?? 3);
$start = (int) ($argv[3] ?? 0);
$firstRender = ($argv[4] ?? '') === '--first-render';
check($items > 0 && $rounds > 0 && $start >= 0, 'Expected items, rounds and a nonnegative starting round.');
check(! $firstRender || $rounds === 1, 'Run each first render in a fresh PHP process with one round.');

$app = Application::create();
$app->register(PdfServiceProvider::class);
$app['view']->addNamespace('comparison', __DIR__.'/../.github/comparison');
config([
    'bloodpdf.runtime' => 'php',
    'bloodpdf.binary' => __DIR__.'/missing-bloodpdf-binary',
    'bloodpdf.fonts' => [],
    'bloodpdf.reuse_worker' => false,
]);
check(! NativeRuntime::allowsProcesses(), 'The PHP renderer must be selected.');

$render = static fn (string $html): string => Pdf::html($html)->format('A4')->margin(12)->output();
if (! $firstRender) {
    $app->forgetScopedInstances();
    $render(view('comparison::invoice', invoice($items, -1))->render());
}
$times = $hashes = $pages = [];
for ($offset = 0; $offset < $rounds; ++$offset) {
    $round = $start + $offset;
    $html = view('comparison::invoice', invoice($items, $round))->render();
    $app->forgetScopedInstances();
    gc_collect_cycles();
    $timer = hrtime(true);
    $pdf = $render($html);
    $times[] = (hrtime(true) - $timer) / 1e6;
    $hashes[] = hash('sha256', $pdf);

    if ($offset === 0 || $offset === $rounds - 1) {
        $file = tempnam(sys_get_temp_dir(), 'bloodpdf-bench-');
        check(is_string($file), 'Could not create a temporary PDF.');
        try {
            check(file_put_contents($file, $pdf) === strlen($pdf), 'Could not save the invoice.');
            $pages[] = inspectPdf($file, $items, round: $round);
        } finally {
            unlink($file);
        }
    }
}
check(count(array_unique($hashes)) === $rounds, 'Expected distinct invoice PDFs.');
echo json_encode([
    'items' => $items,
    'start_round' => $start,
    'samples_ms' => $times,
    'median_ms' => median($times),
    'peak_mib' => memory_get_peak_usage(true) / 1048576,
    'validated_pages' => $pages,
    'hashes' => $hashes,
], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT).PHP_EOL;
