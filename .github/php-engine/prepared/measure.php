<?php

declare(strict_types=1);

use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\NativeRuntime;
use JoDeveloper\LaravelPdf\PdfServiceProvider;
use JoDeveloper\LaravelPdf\RenderOptions;
use Orchestra\Testbench\Foundation\Application;

$root = dirname(__DIR__, 3);
$checkout = $argv[5] ?? $root;
require $checkout.'/vendor/autoload.php';
if (realpath($checkout.'/src/NativeRuntime.php') !== (new ReflectionClass(NativeRuntime::class))->getFileName()) {
    throw new RuntimeException('Composer resolved the wrong checkout.');
}
require $root.'/.github/comparison/invoice-checks.php';

$mode = $argv[1] ?? 'full';
$size = (int) ($argv[2] ?? 8);
$count = (int) ($argv[3] ?? 64);
check(in_array($mode, ['full', 'prepared'], true), 'Unknown mode');
check(in_array($size, [8, 160, 1000], true) && $count > 0 && $count <= 256, 'Invalid case');
$app = Application::create();
$app->register(PdfServiceProvider::class);
$app['view']->addNamespace('comparison', $root.'/.github/comparison');
config(['bloodpdf.runtime' => 'php', 'bloodpdf.fonts' => []]);
check(! NativeRuntime::allowsProcesses(), 'Unexpected runtime');

function example(int $size, int $round): string
{
    // Vary every product ID and all prices within a stable number of digits.
    $items = [];
    for ($i = 0; $i < $size; $i++) {
        $items[1000 + ($i + 31 * $round) % 9000] = 1100 + (137 * $i + 47 * $round) % 7200;
    }
    $html = view('comparison::invoice', [
        'number' => 50100 + $round, 'items' => $items,
        'total' => number_format(array_sum($items) / 100, 2),
    ])->render();

    return str_replace('Customer 2001', 'Customer '.(2001 + $round), $html);
}

$documents = static function () use ($size, $count): Generator {
    for ($i = 0; $i < $count; $i++) {
        yield "invoice-$i" => example($size, $i);
    }
};
$options = new RenderOptions;
$options->format = 'A4';
$options->margins = ['top' => 12, 'right' => 12, 'bottom' => 12, 'left' => 12, 'unit' => 'mm'];

$app->forgetScopedInstances();
$times = $hashes = [];
// Include the public API, Blade, preparation, any fallbacks and final cleanup.
// Keep checksum and file handling outside the timer.
$start = hrtime(true);
$batch = $mode === 'prepared'
    ? Pdf::preparedBatch($documents(), $options)
    : Pdf::nativeBatch($documents(), $options);
foreach ($batch as $key => $pdf) {
    $times[] = (hrtime(true) - $start) / 1e6;
    $i = count($hashes);
    check($key === "invoice-$i", 'Unexpected batch key');
    $hashes[] = hash('sha256', $pdf);
    if (isset($argv[4]) && ($i === 0 || $i === $count - 1)) {
        check(file_put_contents($argv[4]."/$mode-$size-$i.pdf", $pdf) === strlen($pdf), 'Cannot write example PDF.');
    }
    unset($pdf);
    $start = hrtime(true);
}
$cleanup = (hrtime(true) - $start) / 1e6;
check(count($times) === $count && count(array_unique($hashes)) === $count, 'Expected distinct PDFs');
$times[$count - 1] += $cleanup;
$summary = [
    'mode' => $mode, 'size' => $size, 'count' => $count,
    'median_ms' => median($times), 'batch_ms' => array_sum($times),
    'peak_mib' => memory_get_peak_usage(true) / 1048576,
];
fwrite(STDERR, json_encode($summary).PHP_EOL);
echo json_encode($summary + ['times' => $times, 'hashes' => $hashes], JSON_THROW_ON_ERROR).PHP_EOL;
