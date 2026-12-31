<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf;

use Illuminate\Support\ServiceProvider;
use Illuminate\View\Compilers\BladeCompiler;
use JoDeveloper\LaravelPdf\Charts\ChartRegistry;
use JoDeveloper\LaravelPdf\Commands\InstallChartsCommand;
use JoDeveloper\LaravelPdf\Renderers\NativeRenderer;
use JoDeveloper\LaravelPdf\Renderers\NativeWorker;
use JoDeveloper\LaravelPdf\Spatie\BloodPdfDriver;
use Spatie\LaravelPdf\Drivers\PdfDriver;

final class PdfServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->replaceConfigRecursivelyFrom(__DIR__.'/../config/bloodpdf.php', 'bloodpdf');
        $this->app->singleton(ChartRegistry::class);
        $this->app->scoped(NativeWorker::class);

        $this->app->bind(NativeRenderer::class, fn ($app) => new NativeRenderer(
            $app['config']->get('bloodpdf.binary'),
            $app['config']->get('bloodpdf.timeout'),
            $app['config']->get('bloodpdf.fonts'),
            $app['events'],
            // A cached facade can outlive the current HTTP request or queue job.
            static fn () => config('bloodpdf.reuse_worker', true) ? app(NativeWorker::class) : null,
        ));

        if (! interface_exists(PdfDriver::class)) {
            return;
        }

        $this->app->bind('laravel-pdf.driver.bloodpdf', fn ($app) => new BloodPdfDriver($app->make(PdfFactory::class)));
    }

    public function boot(): void
    {
        // Match Spatie's markers and preserve any directives the app already provides.
        $this->callAfterResolving('blade.compiler', static function (BladeCompiler $blade): void {
            foreach (['pageNumber', 'totalPages'] as $name) {
                if (! isset($blade->getCustomDirectives()[$name])) {
                    $blade->directive($name, static fn () => '<span class="'.$name.'"></span>');
                }
            }
        });

        if ($this->app->runningInConsole()) {
            $this->commands([InstallChartsCommand::class]);
        }

        $this->publishes([__DIR__.'/../config/bloodpdf.php' => config_path('bloodpdf.php')], 'bloodpdf-config');

        // Spatie resolves its configured default from a fixed list. Override that
        // binding only for an explicitly selected BloodPDF driver.
        $default = $this->app['config']->get('laravel-pdf.driver');
        if ($default === 'bloodpdf' && $this->app->bound('laravel-pdf.driver.bloodpdf')) {
            $this->app->bind(PdfDriver::class, fn ($app) => $app->make('laravel-pdf.driver.bloodpdf'));
        }
    }
}
