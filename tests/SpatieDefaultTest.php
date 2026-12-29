<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\Spatie\BloodPdfDriver;
use Spatie\LaravelPdf\Drivers\PdfDriver;

final class SpatieDefaultTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);
        $app['config']->set('laravel-pdf.driver', 'bloodpdf');
    }

    public function test_spatie_can_use_bloodpdf_as_the_configured_default(): void
    {
        self::assertInstanceOf(BloodPdfDriver::class, app(PdfDriver::class));
    }
}
