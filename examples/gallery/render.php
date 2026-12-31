<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\PdfServiceProvider;
use Orchestra\Testbench\Foundation\Application;

$outputDirectory = $argv[1] ?? null;
$options = array_slice($argv, 2);

if ($outputDirectory === null || $outputDirectory === '' || str_starts_with($outputDirectory, '-')
    || array_diff($options, ['--webfonts']) !== []) {
    fwrite(STDERR, "Usage: php examples/gallery/render.php <output-directory> [--webfonts]\n");
    exit(64);
}

$renderWebfonts = in_array('--webfonts', $options, true);

require dirname(__DIR__, 2).'/vendor/autoload.php';

if (! is_dir($outputDirectory) && ! mkdir($outputDirectory, 0775, true) && ! is_dir($outputDirectory)) {
    throw new RuntimeException("Could not create output directory: $outputDirectory");
}

$app = Application::create();
$app->register(PdfServiceProvider::class);
$app['view']->addNamespace('gallery', __DIR__);

config(['bloodpdf.binary' => null, 'bloodpdf.fonts' => []]);

if ($renderWebfonts) {
    config(['bloodpdf.remote_asset_hosts' => ['cdn.jsdelivr.net']]);
    Route::view('/gallery/webfonts', 'gallery::webfonts')->name('gallery.webfonts');
    Route::getRoutes()->refreshNameLookups();
}

try {
    foreach (['report', 'invoice', 'dashboard'] as $view) {
        $path = rtrim($outputDirectory, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR."$view.pdf";

        Pdf::view("gallery::$view")
            ->format('A4')
            ->margin(0)
            ->tagged()
            ->save($path);

        printf("Created %s (%d bytes)\n", $path, filesize($path));
    }

    if ($renderWebfonts) {
        $path = rtrim($outputDirectory, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.'webfonts.pdf';

        $pdf = Pdf::route('gallery.webfonts')
            ->format('A4')
            ->margin(0)
            ->tagged()
            ->output();

        if (! str_contains($pdf, 'IBMPlexSans') || ! str_contains($pdf, 'NotoSansArabic')) {
            throw new RuntimeException('Missing web fonts. Check PHP cURL and access to cdn.jsdelivr.net.');
        }

        if (file_put_contents($path, $pdf) !== strlen($pdf)) {
            throw new RuntimeException("Could not write $path");
        }

        printf("Created %s (%d bytes)\n", $path, filesize($path));
    }
} catch (Throwable $exception) {
    fwrite(STDERR, 'Could not render the gallery: '.$exception->getMessage()."\n");
    exit(1);
}
