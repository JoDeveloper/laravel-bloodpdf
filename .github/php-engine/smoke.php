<?php

declare(strict_types=1);

use Illuminate\Config\Repository;
use JoDeveloper\LaravelPdf\Assets\Woff2;
use JoDeveloper\LaravelPdf\Charts\ECharts;
use JoDeveloper\LaravelPdf\NativeRuntime;
use JoDeveloper\LaravelPdf\Renderers\NativeRenderer;
use JoDeveloper\LaravelPdf\RenderOptions;

require __DIR__.'/../../vendor/autoload.php';

if (function_exists('proc_open') || NativeRuntime::allowsProcesses()) {
    throw new RuntimeException('Run this check with proc_open disabled.');
}

$autoloaders = spl_autoload_functions();
$bytes = file_get_contents(__DIR__.'/../../tests/Fixtures/fonts/ibm-plex-sans-latin-400-normal.woff2');
$ttf = (new Woff2)->decode($bytes);
if (! is_string($ttf) || ! str_starts_with($ttf, "\x00\x01\x00\x00")) {
    throw new RuntimeException('WOFF2 conversion failed.');
}
$charts = new ECharts(new Repository);
$svg = $charts->render(['series' => [['type' => 'bar', 'data' => [3, 4, 5]]]], 300, 120);
$font = base64_encode($ttf);
$html = '<style>@font-face{font-family:Plex;src:url(data:font/ttf;base64,'.$font.')}p{font-family:Plex}</style>'
    .'<p>Quarterly sales</p>'.$svg->toHtml();
$renderer = new NativeRenderer;
$options = new RenderOptions;
$pdf = $renderer->render($html, $options);
if (! str_contains($pdf, '/FontFile2') || str_contains($pdf, '/Subtype /Image') || ! str_contains($svg->toHtml(), '<svg')) {
    throw new RuntimeException('Expected an embedded font and a vector chart.');
}

$next = $renderer->render('<p>Another customer</p>', $options);
if (str_contains($next, '/FontFile2') || spl_autoload_functions() !== $autoloaders) {
    throw new RuntimeException('Renderer state leaked into the next document.');
}
$peak = memory_get_peak_usage(true);
printf("PHP %s rendered %d bytes with a chart and WOFF2 font, peak %.2f MiB\n",
    PHP_VERSION, strlen($pdf), $peak / 1048576);
if ($peak >= 50 * 1048576) {
    throw new RuntimeException('The restricted-host smoke test must use less than 50 MiB.');
}
