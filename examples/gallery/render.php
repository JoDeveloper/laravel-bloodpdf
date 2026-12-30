<?php

declare(strict_types=1);

use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\PdfServiceProvider;
use Orchestra\Testbench\Foundation\Application;

$outputDirectory = $argv[1] ?? null;

if ($outputDirectory === null || $outputDirectory === '' || str_starts_with($outputDirectory, '-')) {
    fwrite(STDERR, "Usage: php examples/gallery/render.php <output-directory>\n");
    exit(64);
}

require dirname(__DIR__, 2).'/vendor/autoload.php';

if (! is_dir($outputDirectory) && ! mkdir($outputDirectory, 0775, true) && ! is_dir($outputDirectory)) {
    throw new RuntimeException("Could not create output directory: $outputDirectory");
}

$app = Application::create();
$app->register(PdfServiceProvider::class);
$app['view']->addNamespace('gallery', __DIR__);

config(['bloodpdf.binary' => null, 'bloodpdf.fonts' => []]);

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
} catch (Throwable $exception) {
    fwrite(STDERR, 'Could not render the gallery: '.$exception->getMessage()."\n");
    exit(1);
}
