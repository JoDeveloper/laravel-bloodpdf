<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf;

use Illuminate\Support\ServiceProvider;
use Illuminate\View\Compilers\BladeCompiler;
use JoDeveloper\LaravelPdf\Browser\BrowserRuntime;
use JoDeveloper\LaravelPdf\Commands\InstallChartsCommand;
use JoDeveloper\LaravelPdf\Commands\PrepareBrowserCommand;
use JoDeveloper\LaravelPdf\Renderers\BrowserRenderer;
use JoDeveloper\LaravelPdf\Renderers\NativeRenderer;
use JoDeveloper\LaravelPdf\Spatie\BloodPdfDriver;
use JoDeveloper\LaravelPdf\Spatie\BrowserDriver;
use Spatie\LaravelPdf\Drivers\PdfDriver;
use Spatie\LaravelPdf\Drivers\SupportsReadiness;

final class PdfServiceProvider extends ServiceProvider
{
    private const DRIVERS = [
        'bloodpdf' => Mode::Native,
        'bloodpdf-browser' => Mode::Browser,
        'bloodpdf-exact' => Mode::Exact,
    ];

    public function register(): void
    {
        $this->replaceConfigRecursivelyFrom(__DIR__.'/../config/bloodpdf.php', 'bloodpdf');

        $this->app->bind(NativeRenderer::class, fn ($app) => new NativeRenderer(
            $app['config']->get('bloodpdf.binary'),
            $app['config']->get('bloodpdf.timeout'),
            $app['config']->get('bloodpdf.fonts'),
            $app['events'],
        ));

        $this->app->bind(BrowserRuntime::class, fn ($app) => new BrowserRuntime(
            $app['config']->get('bloodpdf.browser.cache_path') ?? $app->storagePath('framework/bloodpdf'),
            downloadTimeout: $app['config']->get('bloodpdf.browser.download_timeout', 180),
        ));

        $this->app->bind(BrowserRenderer::class, fn ($app) => new BrowserRenderer(
            $app['config']->get('bloodpdf.browser'),
            $app->make(BrowserRuntime::class),
        ));

        if (! interface_exists(PdfDriver::class) || ! interface_exists(SupportsReadiness::class)) {
            return;
        }

        foreach (self::DRIVERS as $name => $mode) {
            $class = $mode === Mode::Native ? BloodPdfDriver::class : BrowserDriver::class;
            $this->app->bind("laravel-pdf.driver.{$name}", fn ($app) => new $class($app->make(PdfFactory::class), $mode));
        }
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
            $this->commands([InstallChartsCommand::class, PrepareBrowserCommand::class]);
        }

        $this->publishes([__DIR__.'/../config/bloodpdf.php' => config_path('bloodpdf.php')], 'bloodpdf-config');

        // Spatie resolves its configured default from a fixed list. Override that
        // binding only for an explicitly selected BloodPDF driver.
        $default = $this->app['config']->get('laravel-pdf.driver');
        if (isset(self::DRIVERS[$default]) && $this->app->bound("laravel-pdf.driver.{$default}")) {
            $this->app->bind(PdfDriver::class, fn ($app) => $app->make("laravel-pdf.driver.{$default}"));
        }
    }
}
