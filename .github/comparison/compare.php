<?php

declare(strict_types=1);

// Run from an isolated Composer project with the comparison packages installed. See README.md.
use Barryvdh\DomPDF\Facade\Pdf as DomPdf;
use Barryvdh\DomPDF\ServiceProvider;
use Composer\InstalledVersions;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\NativeRuntime;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf;
use Mccarlosen\LaravelMpdf\LaravelMpdfServiceProvider;
use Orchestra\Testbench\Foundation\Application;
use Pontedilana\PhpWeasyPrint\Pdf as WeasyPrint;
use Spatie\LaravelPdf\Facades\Pdf as SpatiePdf;
use Spatie\LaravelPdf\PdfServiceProvider;
use Symfony\Component\Process\Process;

$root = getcwd();
require $root.'/vendor/autoload.php';

require __DIR__.'/invoice-checks.php';

$chrome = getenv('CHROME_PATH');
$wkhtmltopdf = getenv('WKHTMLTOPDF_PATH');
$output = $argv[1] ?? '';
$rounds = filter_var($argv[2] ?? 300, FILTER_VALIDATE_INT);
$cli = getenv('WEASYPRINT_PATH');
$python = getenv('WEASYPRINT_PYTHON');
check($chrome && is_executable($chrome) && $wkhtmltopdf && is_executable($wkhtmltopdf), 'Set CHROME_PATH and WKHTMLTOPDF_PATH.');
check($cli && is_executable($cli) && $python && is_executable($python), 'Set WEASYPRINT_PATH and WEASYPRINT_PYTHON.');
check($rounds > 0, 'Pass a positive number of rounds.');
check($output && ! file_exists($output) && mkdir($output), 'Pass a new output directory.');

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
    'bloodpdf.runtime' => 'auto',
    // Neither facade should inherit a running worker from another export.
    'bloodpdf.reuse_worker' => false,
    'laravel-pdf.cache.automatic' => false,
    'laravel-pdf.browsershot.chrome_path' => $chrome,
    'laravel-pdf.browsershot.node_modules_path' => $root.'/node_modules',
    'laravel-pdf.chrome.chrome_binary' => $chrome,
]);

check(NativeRuntime::canExecute(BundledBinaries::bloodpdf()), 'The native worker must be executable.');

function runCommand(array $args): string
{
    return trim((new Process($args))->mustRun()->getOutput());
}

$environment = [
    'os' => PHP_OS_FAMILY.' '.php_uname('m'),
    'php' => PHP_VERSION,
    'opcache_cli' => (bool) ini_get('opcache.enable_cli'),
    'python' => runCommand([$python, '--version']),
    'weasyprint' => runCommand([$cli, '--version']),
    'worker_sha256' => hash_file('sha256', BundledBinaries::bloodpdf()),
    'reuse_worker' => config('bloodpdf.reuse_worker'),
    'node' => runCommand(['node', '--version']),
    'puppeteer' => json_decode(file_get_contents($root.'/node_modules/puppeteer/package.json'), true)['version'],
    'wkhtmltopdf' => runCommand([$wkhtmltopdf, '--version']),
    'chrome' => runCommand([$chrome, '--version']),
    'rounds' => $rounds,
];
foreach (['laravel/framework', 'jodeveloper/laravel-bloodpdf', 'pontedilana/php-weasyprint', 'orchestra/testbench', 'symfony/process', 'barryvdh/laravel-snappy', 'knplabs/knp-snappy', 'barryvdh/laravel-dompdf', 'dompdf/dompdf', 'carlos-meneses/laravel-mpdf', 'mpdf/mpdf',
    'spatie/laravel-pdf', 'spatie/browsershot', 'chrome-php/chrome'] as $package) {
    $environment[$package] = InstalledVersions::getPrettyVersion($package);
}

$module = runCommand([$python, '-c', 'import weasyprint; print(weasyprint.__version__)']);
check($environment['weasyprint'] === "WeasyPrint version $module", 'CLI and Python versions must match.');

$worker = proc_open([$python, __DIR__.'/weasyprint/worker.py'], [['pipe', 'r'], ['pipe', 'w'], STDERR], $pipes);
check(is_resource($worker), 'Could not start Python.');
$renderers = [
    'bloodpdf' => fn ($html) => Pdf::html($html)->format('A4')->margin(12)->output(),
    'laravel-dompdf' => fn ($html) => DomPdf::loadHTML($html)->setPaper('a4')->output(),
    'laravel-mpdf' => fn ($html) => LaravelMpdf::loadHTML($html, [
        'format' => 'A4', 'margin_top' => 12, 'margin_bottom' => 12, 'margin_left' => 12, 'margin_right' => 12,
    ])->output(),
    'laravel-snappy' => fn ($html) => app('snappy.pdf.wrapper')->loadHTML($html)->setPaper('a4')->setOptions([
        'margin-top' => '12mm', 'margin-bottom' => '12mm', 'margin-left' => '12mm', 'margin-right' => '12mm',
        'disable-javascript' => true,
    ])->output(),
];
foreach (['bloodpdf', 'dompdf', 'chrome', 'browsershot'] as $driver) {
    $renderers['spatie-'.$driver] = fn ($html) => SpatiePdf::html($html)->driver($driver)
        ->format('A4')->margins(12, 12, 12, 12)->generatePdfContent();
}

$renderers += [
    'bloodpdf-php' => $renderers['bloodpdf'],
    'weasyprint-cli' => static function ($html) use ($cli) {
        $process = (new Process([$cli, '-', '-']))->setInput($html)->mustRun();
        check(trim($process->getErrorOutput()) === '', $process->getErrorOutput());

        return $process->getOutput();
    },
    'php-weasyprint' => fn ($html) => (new WeasyPrint($cli))->getOutputFromHtml($html),
    'weasyprint-python' => static function ($html) use ($pipes) {
        $line = json_encode($html, JSON_THROW_ON_ERROR)."\n";
        check(fwrite($pipes[0], $line) === strlen($line), 'Incomplete Python input.');
        $result = fgets($pipes[1]);
        check($result !== false, 'No output from Python.');

        return base64_decode($result, true);
    },
];

$csv = fopen("$output/results.csv", 'xb');
check($csv !== false, 'Could not create results.csv.');
fwrite($csv, "items,round,invoice,renderer,ms,bytes,pages\n");
$results = [];
try {
    foreach ([8, 160] as $rows) {
        $order = array_keys($renderers);
        $results[$rows] = array_fill_keys($order, []);
        for ($round = 0; $round <= $rounds; $round++) {
            $data = invoice($rows, $round);
            $html = view('comparison::invoice', $data)->render();
            $hashes = [];
            foreach ($order as $name) {
                $app->forgetScopedInstances();
                config(['bloodpdf.runtime' => $name === 'bloodpdf-php' ? 'php' : 'auto']);
                gc_collect_cycles();
                $start = hrtime(true);
                $pdf = $renderers[$name]($html);
                $ms = (hrtime(true) - $start) / 1e6;
                $file = "$output/$name-$rows-$round.pdf";
                file_put_contents($file, $pdf);
                $pages = inspectPdf($file, $rows, round: $round);
                $hashes[$name] = hash('sha256', $pdf);
                if ($round === 0) {
                    printf("%d items, %s warm-up: %d pages, %d bytes\n", $rows, $name, $pages, strlen($pdf));

                    continue;
                }
                $results[$rows][$name]['ms'][] = round($ms, 4);
                $results[$rows][$name]['bytes'][] = strlen($pdf);
                $results[$rows][$name]['pages'][] = $pages;
            }
            check($hashes['bloodpdf'] === $hashes['bloodpdf-php'] && $hashes['bloodpdf'] === $hashes['spatie-bloodpdf'],
                "BloodPDF outputs differ for $rows items, round $round.");
            // Save each validated round in a fixed order, independent of the rotating run order.
            if ($round > 0) {
                $i = $round - 1;
                foreach ($results[$rows] as $name => $sample) {
                    fprintf($csv, "%d,%d,%d,%s,%.4f,%d,%d\n", $rows, $round, $data['number'], $name,
                        $sample['ms'][$i], $sample['bytes'][$i], $sample['pages'][$i]);
                }
                fflush($csv);
            }
            printf("%d items, round %d complete\n", $rows, $round);
            $order[] = array_shift($order);
        }
        foreach ($results[$rows] as $name => $samples) {
            printf("%d rows, %s: %.2f ms, %.2f KiB, %s pages\n", $rows, $name,
                median($samples['ms']), median($samples['bytes']) / 1024, implode('/', array_unique($samples['pages'])));
        }
    }
} finally {
    fclose($csv);
    fclose($pipes[0]);
    fclose($pipes[1]);
    proc_close($worker);
}

file_put_contents("$output/results.json", json_encode(compact('environment', 'results'), JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES)."\n");
