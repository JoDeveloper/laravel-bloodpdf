<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use Illuminate\Auth\GenericUser;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Routing\Route as RouteInstance;
use Illuminate\Support\Facades\Request as RequestFacade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use InvalidArgumentException;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\Mode;
use JoDeveloper\LaravelPdf\Renderer;
use JoDeveloper\LaravelPdf\RenderException;
use JoDeveloper\LaravelPdf\Tests\Fixtures\InvoiceController;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;

final class RouteTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);
        $app['config']->set('app.key', 'base64:'.base64_encode(random_bytes(32)));
    }

    protected function defineRoutes($router): void
    {
        $router->get('invoices/{number}', InvoiceController::class)->name('invoices.show');
        $router->post('submit', fn () => 'submitted')->name('submit');
        $router->get('login', fn () => 'Sign in')->name('login');
        $router->get('moved', fn () => redirect('/login'))->name('moved');
        $router->get('data', fn () => ['id' => 12])->name('data');
        $router->get('empty', fn () => '')->name('empty');
        $router->get('stream', fn () => response()->stream(fn () => print 'Report'))->name('stream');
        $router->get('error', fn () => response('Private details', 403))->name('error');
        $router->get('signed', fn (Request $request) => 'Signed invoice '.$request->query('number'))
            ->middleware('signed')->name('signed');
        $router->get('recursive', fn () => Pdf::route('recursive'))->name('recursive');
        $router->get('screen', fn () => <<<'HTML'
            <!doctype html><html><head><title>Report</title></head>
            <body><script>
                document.body.style.background = '#009966';
                window.pdfReady = new URL('logo.svg', document.baseURI).pathname === '/logo.svg';
            </script></body></html>
            HTML)->name('screen');
    }

    protected function defineWebRoutes($router): void
    {
        $router->bind('report', fn ($id) => 'Report-'.$id);
        $router->get('reports/{report}', function (Request $request, $report) {
            return implode(' ', [
                $report, $request->user()->getAuthIdentifier(), $request->session()->get('company'),
                $request->cookie('region'), Route::currentRouteName(), RequestFacade::query('year'), url()->current(),
            ]);
        })->middleware('auth')->name('reports.show');
        $router->get('export/{id}', function (Request $request, $id) {
            $outer = Route::current();
            $session = $request->session()->getId();
            $document = Pdf::route('reports.show', ['report' => $id, 'year' => 2026]);

            self::assertSame($request, request());
            self::assertSame($request, RequestFacade::getFacadeRoot());
            self::assertSame($outer, Route::current());
            self::assertSame($outer, app(RouteInstance::class));
            self::assertSame($session, $request->session()->getId());
            self::assertTrue($request->session()->isStarted());
            self::assertSame('http://localhost/export/42', url()->current());

            return $document->download('report.pdf');
        })->name('export');
    }

    public function test_named_route_renders_a_blade_invoice_as_a_native_pdf(): void
    {
        $pdf = Pdf::route('invoices.show', ['number' => 42, 'period' => 'June 2026'])->output();

        self::assertStringStartsWith('%PDF-', $pdf);
        self::assertStringContainsString('Invoice 42 June 2026', $this->extractText($pdf));
    }

    public function test_repeated_exports_give_the_controller_a_fresh_request(): void
    {
        foreach (['June', 'July'] as $month) {
            $pdf = Pdf::route('invoices.show', ['number' => 42, 'period' => $month])->output();
            self::assertStringContainsString('Invoice 42 '.$month, $this->extractText($pdf));
        }
    }

    public function test_helper_urls_keep_query_parameters_and_use_the_configured_html_mode(): void
    {
        config(['bloodpdf.default' => 'browser']);
        $renderer = $this->createMock(Renderer::class);
        $renderer->expects(self::exactly(2))->method('render')
            ->with(self::callback(function (string $html) {
                self::assertStringContainsString('Invoice 42 Q1 &amp; Q2', $html);
                self::assertStringContainsString('<base href="http://localhost/invoices/42">', $html);
                self::assertStringNotContainsString('token=', $html);

                return true;
            }), false, Mode::Browser)->willReturn('%PDF-test');
        $this->app->instance(Renderer::class, $renderer);

        foreach ([true, false] as $absolute) {
            $url = route('invoices.show', ['number' => 42, 'period' => 'Q1 & Q2', 'token' => 'private'], $absolute);
            self::assertSame('%PDF-test', Pdf::route($url)->output());
        }
    }

    public function test_web_route_keeps_authentication_bindings_and_the_original_request(): void
    {
        $this->withoutExceptionHandling();
        $this->actingAs(new GenericUser(['id' => 7]))->withSession(['company' => 'Acme']);
        $response = $this->withCookie('region', 'West')->get('/export/42?year=2020');
        $response->assertOk()->assertDownload('report.pdf');

        $text = $this->extractText($response->getContent());
        self::assertStringContainsString('Report-42 7 Acme West reports.show 2026', $text);
        self::assertStringContainsString('http://localhost/reports/42', $text);
    }

    public function test_signed_links_are_validated_by_laravel(): void
    {
        $url = URL::signedRoute('signed', ['number' => 42]);
        self::assertStringContainsString('Signed invoice 42', $this->extractText(Pdf::route($url)->output()));

        $this->expectException(RenderException::class);
        $this->expectExceptionMessage('HTTP 403');
        Pdf::route(str_replace('number=42', 'number=43', $url));
    }

    public function test_global_middleware_can_block_an_export(): void
    {
        $this->app->make(Kernel::class)->setGlobalMiddleware([fn () => response('Unavailable', 503)]);

        $this->expectException(RenderException::class);
        $this->expectExceptionMessage('HTTP 503');
        Pdf::route('invoices.show', 42);
    }

    #[DataProvider('invalidPages')]
    public function test_it_rejects_invalid_pages_and_restores_the_original_request(string $name, string $error, ?int $status = null): void
    {
        $parent = request();
        $router = app('router');
        $this->expectException($error);
        if ($status) {
            $this->expectExceptionMessage("HTTP {$status}");
        }
        try {
            Pdf::route($name);
        } finally {
            self::assertSame($parent, request());
            self::assertSame($router, app('router'));
            self::assertSame($parent->url(), url()->current());
        }
    }

    public static function invalidPages(): iterable
    {
        yield 'guest on protected route' => ['/reports/42', RenderException::class, 302];
        yield 'redirect' => ['moved', RenderException::class, 302];
        yield 'access denied' => ['error', RenderException::class, 403];
        yield 'JSON' => ['data', RenderException::class, 200];
        yield 'empty HTML' => ['empty', RenderException::class, 200];
        yield 'streamed response' => ['stream', RenderException::class, 200];
        yield 'recursion' => ['recursive', RenderException::class];
        yield 'POST only' => ['submit', MethodNotAllowedHttpException::class];
        yield 'external origin' => ['https://example.test/invoices/42', InvalidArgumentException::class];
        yield 'different port' => ['http://localhost:8080/invoices/42', InvalidArgumentException::class];
        yield 'protocol relative' => ['//example.test/invoices/42', InvalidArgumentException::class];
    }

    public function test_browser_and_exact_execute_route_scripts_and_resolve_relative_paths(): void
    {
        if (! $path = getenv('BLOODPDF_CHROME_PATH')) {
            self::markTestSkipped('Set BLOODPDF_CHROME_PATH to run Chromium integration tests.');
        }
        config(['bloodpdf.browser.chrome_path' => $path]);
        $document = Pdf::route('screen')->viewport(320, 160)->waitUntilReady(timeout: 3000);
        $browser = (clone $document)->browser()->paperSize(320, 160, 'px')->output();
        $exact = $document->exact()->fullPage(false)->output();

        foreach ([$browser, $exact] as $pdf) {
            self::assertStringStartsWith('%PDF-', $pdf);
            self::assertSame("\x00\x99\x66", $this->pixel($this->rasterize($pdf), 40, 40));
        }
    }
}
