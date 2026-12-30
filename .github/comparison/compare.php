<?php

declare(strict_types=1);

// Run in a disposable copy with the comparison packages installed. See README.md.
use Barryvdh\DomPDF\Facade\Pdf as DomPdf;
use Barryvdh\DomPDF\ServiceProvider;
use Composer\InstalledVersions;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf;
use Mccarlosen\LaravelMpdf\LaravelMpdfServiceProvider;
use Orchestra\Testbench\Foundation\Application;
use Spatie\LaravelPdf\Facades\Pdf as SpatiePdf;
use Spatie\LaravelPdf\PdfServiceProvider;
use Symfony\Component\Process\Process;

$root = dirname(__DIR__, 2);
require $root.'/vendor/autoload.php';

$chrome = getenv('CHROME_PATH');
$wkhtmltopdf = getenv('WKHTMLTOPDF_PATH');
$output = $argv[1] ?? '';
$rounds = (int) ($argv[2] ?? 15);
if (! $chrome || ! is_executable($chrome) || ! $wkhtmltopdf || ! is_executable($wkhtmltopdf) || $rounds < 1 || $rounds % 2 === 0 || ! $output || ! mkdir($output)) {
    throw new InvalidArgumentException('Set CHROME_PATH and WKHTMLTOPDF_PATH and pass a new output directory and an odd number of rounds.');
}

$app = Application::create();
set_exception_handler(static function (Throwable $error): never {
    fwrite(STDERR, $error->getMessage().PHP_EOL);
    exit(1);
});
$app->register(Barryvdh\Snappy\ServiceProvider::class);
$app->register(PdfServiceProvider::class);
$app->register(JoDeveloper\LaravelPdf\PdfServiceProvider::class);
$app->register(ServiceProvider::class);
$app->register(LaravelMpdfServiceProvider::class);
$app['view']->addNamespace('comparison', __DIR__);
config([
    'snappy.pdf.binary' => $wkhtmltopdf,
    'bloodpdf.binary' => null,
    'bloodpdf.fonts' => [],
    'laravel-pdf.cache.automatic' => false,
    'laravel-pdf.browsershot.chrome_path' => $chrome,
    'laravel-pdf.browsershot.node_modules_path' => $root.'/node_modules',
    'laravel-pdf.chrome.chrome_binary' => $chrome,
]);

$renderers = [
    'bloodpdf' => fn ($html) => Pdf::html($html)->format('A4')->margin(12)->output(),
    'laravel-dompdf' => fn ($html) => DomPdf::loadHTML($html)->setPaper('a4')->output(),
    'laravel-snappy' => fn ($html) => app('snappy.pdf.wrapper')->loadHTML($html)->setPaper('a4')->setOptions([
        'margin-top' => '12mm', 'margin-bottom' => '12mm', 'margin-left' => '12mm', 'margin-right' => '12mm',
        'disable-javascript' => true,
    ])->output(),
    'laravel-mpdf' => fn ($html) => LaravelMpdf::loadHTML($html, [
        'format' => 'A4', 'margin_top' => 12, 'margin_bottom' => 12, 'margin_left' => 12, 'margin_right' => 12,
    ])->output(),
];
foreach (['bloodpdf', 'dompdf', 'chrome', 'browsershot'] as $driver) {
    $renderers['spatie-'.$driver] = fn ($html) => SpatiePdf::html($html)->driver($driver)
        ->format('A4')->margins(12, 12, 12, 12)->generatePdfContent();
}

function runCommand(array $args, ?string $input = null): string
{
    return trim((new Process($args))->setInput($input)->mustRun()->getOutput());
}

function checkInvoice(string $pdf, int $number, array $items, string $total): int
{
    $info = runCommand(['pdfinfo', '-'], $pdf);
    if (! preg_match('/^Pages:\s+(\d+)/m', $info, $pages)
        || ! preg_match('/^Page size:\s+([\d.]+) x ([\d.]+) pts/m', $info, $size)
        || abs((float) $size[1] - 595.28) > 2 || abs((float) $size[2] - 841.89) > 2) {
        throw new RuntimeException('Expected an A4 PDF.');
    }
    $text = runCommand(['pdftotext', '-layout', '-', '-'], $pdf);
    $text = preg_replace('/\s+/', ' ', $text);
    if (! str_contains($text, "Invoice $number") || ! str_contains($text, "Total USD $total")
        || substr_count($text, 'Product ') !== count($items)) {
        throw new RuntimeException("Incorrect invoice, row count or total. $text");
    }
    foreach ($items as $sku => $cents) {
        if (! str_contains($text, "Product $sku ".number_format($cents / 100, 2))) {
            throw new RuntimeException("Incorrect row for product $sku.");
        }
    }

    return (int) $pages[1];
}

function median(array $samples): int|float
{
    sort($samples);

    return $samples[intdiv(count($samples), 2)];
}

$environment = [
    'os' => PHP_OS_FAMILY.' '.php_uname('m'),
    'php' => PHP_VERSION,
    'worker_sha256' => hash_file('sha256', BundledBinaries::bloodpdf()),
    'node' => runCommand(['node', '--version']),
    'puppeteer' => json_decode(file_get_contents($root.'/node_modules/puppeteer/package.json'), true)['version'],
    'wkhtmltopdf' => runCommand([$wkhtmltopdf, '--version']),
    'chrome' => runCommand([$chrome, '--version']),
    'rounds' => $rounds,
];
foreach (['laravel/framework', 'barryvdh/laravel-snappy', 'knplabs/knp-snappy', 'barryvdh/laravel-dompdf', 'dompdf/dompdf', 'carlos-meneses/laravel-mpdf', 'mpdf/mpdf',
    'spatie/laravel-pdf', 'spatie/browsershot', 'chrome-php/chrome'] as $package) {
    $environment[$package] = InstalledVersions::getPrettyVersion($package);
}

$results = [];
foreach ([8, 160] as $rows) {
    $items = [];
    for ($i = 1; $i <= $rows; $i++) {
        $items[1000 + $i] = 100 + (137 * $i) % 10000;
    }
    $total = number_format(array_sum($items) / 100, 2);
    $order = array_keys($renderers);
    for ($round = 0; $round <= $rounds; $round++) {
        $number = 50100 + $round;
        $html = view('comparison::invoice', compact('number', 'items', 'total'))->render();
        foreach ($order as $name) {
            gc_collect_cycles();
            $start = hrtime(true);
            $pdf = $renderers[$name]($html);
            $ms = (hrtime(true) - $start) / 1_000_000;
            $pages = checkInvoice($pdf, $number, $items, $total);
            if ($round === 0) {
                printf("%d rows, %s: %d pages, %d bytes\n", $rows, $name, $pages, strlen($pdf));

                continue;
            }
            if ($round === 1) {
                file_put_contents("$output/$name-$rows.pdf", $pdf);
            }
            $results[$rows][$name]['ms'][] = round($ms, 4);
            $results[$rows][$name]['bytes'][] = strlen($pdf);
            $results[$rows][$name]['pages'][] = $pages;
        }
        $order[] = array_shift($order);
    }
    foreach ($results[$rows] as $name => $samples) {
        printf("%d rows, %s: %.2f ms, %.2f KiB, %s pages\n", $rows, $name,
            median($samples['ms']), median($samples['bytes']) / 1024, implode('/', array_unique($samples['pages'])));
    }
}
file_put_contents("$output/results.json", json_encode(compact('environment', 'results'), JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES)."\n");
