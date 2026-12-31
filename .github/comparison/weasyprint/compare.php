<?php

declare(strict_types=1);

use Composer\InstalledVersions;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\NativeRuntime;
use JoDeveloper\LaravelPdf\PdfServiceProvider;
use Orchestra\Testbench\Foundation\Application;
use Pontedilana\PhpWeasyPrint\Pdf as WeasyPrint;
use Symfony\Component\Process\Process;

require getcwd().'/vendor/autoload.php';
require dirname(__DIR__).'/invoice-checks.php';

$output = $argv[1] ?? '';
$cli = getenv('WEASYPRINT_PATH');
$python = getenv('WEASYPRINT_PYTHON');
check($cli && is_executable($cli) && $python && is_executable($python), 'Set WEASYPRINT_PATH and WEASYPRINT_PYTHON.');
check($output && ! file_exists($output) && mkdir($output), 'Pass a new output directory.');
$app = Application::create();
$app->register(PdfServiceProvider::class);
$app['view']->addNamespace('comparison', dirname(__DIR__));
config(['bloodpdf.binary' => null, 'bloodpdf.fonts' => [], 'bloodpdf.runtime' => 'auto']);
check(NativeRuntime::canExecute(BundledBinaries::bloodpdf()), 'The native worker must be executable.');

foreach (['laravel/framework', 'jodeveloper/laravel-bloodpdf', 'pontedilana/php-weasyprint', 'symfony/process'] as $package) {
    printf("%s %s\n", $package, InstalledVersions::getPrettyVersion($package));
}
$version = trim((new Process([$cli, '--version']))->mustRun()->getOutput());
$module = trim((new Process([$python, '-c', 'import weasyprint; print(weasyprint.__version__)']))->mustRun()->getOutput());
check($version === "WeasyPrint version $module", 'CLI and Python versions must match.');
printf("PHP %s, %s\n", PHP_VERSION, $version);

$worker = proc_open([$python, __DIR__.'/worker.py'], [['pipe', 'r'], ['pipe', 'w'], STDERR], $pipes);
check(is_resource($worker), 'Could not start Python.');
$blood = fn ($html) => Pdf::html($html)->format('A4')->margin(12)->output();
$renderers = [
    'bloodpdf' => $blood,
    'bloodpdf-php' => $blood,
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

$csv = fopen("$output/results.csv", 'wb');
fwrite($csv, "items,round,invoice,renderer,ms,bytes,pages\n");
try {
    foreach ([8, 160] as $rows) {
        $order = array_keys($renderers);
        $times = $sizes = [];
        for ($round = 0; $round <= 15; $round++) {
            $data = invoice($rows, $round);
            $html = view('comparison::invoice', $data)->render();
            $hashes = [];
            foreach ($order as $name) {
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
                $times[$name][] = $ms;
                $sizes[$name][] = strlen($pdf);
                fprintf($csv, "%d,%d,%d,%s,%.4f,%d,%d\n", $rows, $round, $data['number'], $name, $ms, strlen($pdf), $pages);
            }
            check($hashes['bloodpdf'] === $hashes['bloodpdf-php'], 'BloodPDF runtimes produced different PDFs.');
            $order[] = array_shift($order);
        }
        foreach ($renderers as $name => $renderer) {
            printf("%d items, %s: %.2f ms, %.2f KiB\n", $rows, $name, median($times[$name]), median($sizes[$name]) / 1024);
        }
    }
} finally {
    fclose($csv);
    fclose($pipes[0]);
    fclose($pipes[1]);
    proc_close($worker);
}
