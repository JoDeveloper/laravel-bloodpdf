<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use GuzzleHttp\Psr7\Uri;
use Illuminate\Support\Facades\Route;
use JoDeveloper\LaravelPdf\Assets\PublicAssets;
use JoDeveloper\LaravelPdf\Assets\RemoteAssets;
use JoDeveloper\LaravelPdf\Assets\RouteAssets;
use JoDeveloper\LaravelPdf\Facades\Pdf;
use JoDeveloper\LaravelPdf\RenderException;
use Psr\Http\Message\UriInterface;

final class RemoteAssetsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['bloodpdf.remote_asset_hosts' => ['fonts.example.test']]);
    }

    public function test_route_renders_trusted_remote_styles_images_and_woff2_without_modifying_the_page(): void
    {
        config(['bloodpdf.remote_asset_hosts' => ['fonts.example.test', 'static.example.test']]);
        $remote = new StubRemoteAssets;
        $this->app->instance(RemoteAssets::class, $remote);
        $remote->addresses = ['fonts.example.test' => ['8.8.8.8'], 'static.example.test' => ['1.1.1.1']];
        $remote->responses[] = ['status' => 302, 'type' => '', 'location' => 'https://static.example.test/v1/css/main', 'body' => ''];
        $remote->respond('text/css', <<<'CSS'
            @import "./theme?style=print";
            @font-face{font-family:"Route Plex";src:url(../missing.woff2),url(../fonts/plex.woff2?v=4) format("woff2")}
            body{margin:0;font-family:"Route Plex"}
            .logo{width:32px;height:32px;background-image:url(../logo?id=1&v=2)}
            CSS);
        $remote->respond('text/css', '.bar{height:32px;background:#00aa00}');
        $remote->responses[] = ['status' => 404, 'type' => 'text/html', 'location' => '', 'body' => 'File missing'];
        $remote->respond('font/woff2', file_get_contents(__DIR__.'/Fixtures/fonts/ibm-plex-sans-latin-400-normal.woff2'));
        $remote->respond('image/png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAgAAAAICAIAAABLbSncAAAACXBIWXMAAA7EAAAOxAGVKw4bAAAAFElEQVQImWP8z/CfARtgwio6aCUAkYsCDnUCGOEAAAAASUVORK5CYII='));

        Route::get('/remote-invoice', fn () => <<<'HTML'
            <html><head>
                <link rel="stylesheet" href="https://fonts.example.test/css2?family=Plex&amp;display=swap">
                <script src="https://static.example.test/app.js"></script>
            </head><body><div class="bar"></div><div class="logo"></div>
            <img width="32" height="32" src="https://static.example.test/v1/logo?id=1&amp;v=2#logo">
            <p>Remote invoice</p></body></html>
            HTML)->name('invoice.remote');
        Route::getRoutes()->refreshNameLookups();

        $pdf = Pdf::route('invoice.remote')->paperSize(320, 160, 'px')->margin(0)->output();
        self::assertSame(['fonts.example.test', 'static.example.test'], $remote->resolved);
        self::assertSame([
            'https://fonts.example.test/css2?family=Plex&display=swap',
            'https://static.example.test/v1/css/main',
            'https://static.example.test/v1/css/theme?style=print',
            'https://static.example.test/v1/missing.woff2',
            'https://static.example.test/v1/fonts/plex.woff2?v=4',
            'https://static.example.test/v1/logo?id=1&v=2',
        ], array_column($remote->transferred, 0));
        self::assertStringContainsString('/FontFile2', $pdf);
        self::assertStringContainsString('IBMPlexSans', $pdf);
        $this->get('/remote-invoice')->assertOk()->assertSee('https://fonts.example.test/css2', false)
            ->assertDontSee('data:image/png', false);
        self::assertStringContainsString('Remote invoice', $this->extractText($pdf));
        $pixels = $this->rasterize($pdf);
        self::assertSame("\x00\xaa\x00", $this->pixel($pixels, 10, 10));
        self::assertSame("\xff\x00\xff", $this->pixel($pixels, 3, 35));
        self::assertSame("\xff\x00\xff", $this->pixel($pixels, 10, 80));
    }

    public function test_invalid_remote_files_and_untrusted_imports_do_not_become_embedded_data(): void
    {
        $remote = new StubRemoteAssets;
        $this->app->instance(RemoteAssets::class, $remote);
        $remote->addresses['fonts.example.test'] = ['8.8.8.8'];
        $remote->respond('text/html', '<h1>Unexpected response</h1>');
        $remote->respond('image/png', '<html>Not an image</html>');
        $remote->respond('font/woff2', 'not a font');
        $remote->respond('text/css', '@import "https://other.example.test/fonts.css";.a{color:green}');
        $html = (new RouteAssets('https://app.example.test/'))->embed(<<<'HTML'
            <link rel="stylesheet" href="https://fonts.example.test/bad.css">
            <img src="https://fonts.example.test/bad.png">
            <style>@font-face{src:url(https://fonts.example.test/bad.woff2)}</style>
            <link rel="stylesheet" href="https://fonts.example.test/main.css">
            HTML);
        self::assertStringNotContainsString('data:', $html);
        self::assertStringNotContainsString('Unexpected response', $html);
        self::assertStringContainsString('.a{color:green}', $html);
        self::assertSame(['fonts.example.test'], array_unique($remote->resolved));
        self::assertCount(4, $remote->transferred);
    }

    public function test_allowlisting_the_app_does_not_enable_requests_to_routes_even_after_redirect(): void
    {
        config(['bloodpdf.remote_asset_hosts' => ['fonts.example.test', 'app.example.test']]);
        $remote = new StubRemoteAssets;
        $this->app->instance(RemoteAssets::class, $remote);
        $remote->addresses['fonts.example.test'] = ['8.8.8.8'];
        $remote->responses[] = ['status' => 302, 'type' => '', 'location' => 'https://app.example.test/private', 'body' => ''];
        $html = '<img src="/download"><img src="https://fonts.example.test/logo">';
        self::assertSame($html, (new RouteAssets('https://app.example.test/'))->embed($html));
        self::assertSame(['fonts.example.test'], $remote->resolved);
    }

    public function test_fetch_is_disabled_without_explicit_host_allowlist_and_does_not_resolve_dns(): void
    {
        config(['bloodpdf.remote_asset_hosts' => []]);
        $transport = new StubRemoteAssets;

        self::assertNull($transport->fetch(new Uri('https://fonts.example.test/a.css'), 1024));
        self::assertSame([], $transport->resolved);
        self::assertSame([], $transport->transferred);
    }

    public function test_host_allowlist_is_exact_and_rejects_http_userinfo_ports_and_numeric_hosts(): void
    {
        $transport = new StubRemoteAssets;
        config(['bloodpdf.remote_asset_hosts' => ['fonts.example.test', '127.1', '2130706433', '0x7f.0x1']]);
        foreach ([
            'https://0x7f.0x1/a.css',
            'https://sub.fonts.example.test/a.css',
            'https://fonts.example.test.attacker.test/a.css',
            'http://fonts.example.test/a.css',
            'https://fonts.example.test:444/a.css',
            'https://user@fonts.example.test/a.css',
            'https://127.1/a.css',
            'https://2130706433/a.css',
        ] as $url) {
            self::assertNull($transport->fetch(new Uri($url), 1024), $url);
        }
        self::assertSame([], $transport->resolved);
        self::assertSame([], $transport->transferred);
    }

    public function test_fetch_pins_public_address_and_returns_normalized_content_type_and_final_uri(): void
    {
        $transport = new StubRemoteAssets;
        $transport->addresses['fonts.example.test'] = ['8.8.8.8'];
        $transport->responses[] = ['status' => 200, 'type' => 'Text/CSS; charset=utf-8', 'location' => '', 'body' => 'body{color:red}'];

        $result = $transport->fetch(new Uri('https://fonts.example.test/a.css#section'), 1024);

        self::assertSame('text/css', $result['type']);
        self::assertSame('body{color:red}', $result['body']);
        self::assertSame('https://fonts.example.test/a.css', (string) $result['uri']);
        self::assertSame(['fonts.example.test'], $transport->resolved);
        self::assertSame([['https://fonts.example.test/a.css', '8.8.8.8', 1024]], $transport->transferred);
    }

    public function test_rejects_host_with_any_private_or_reserved_dns_answer(): void
    {
        $transport = new StubRemoteAssets;
        $transport->addresses['fonts.example.test'] = ['8.8.8.8', '127.0.0.1'];

        self::assertNull($transport->fetch(new Uri('https://fonts.example.test/a.css'), 1024));
        self::assertSame([], $transport->transferred);
    }

    public function test_rejects_non_public_multicast_and_transition_addresses(): void
    {
        foreach ([
            '0.0.0.0', '10.1.2.3', '169.254.169.254', '192.168.1.1', '100.64.0.1',
            '224.0.0.1', '239.255.255.255', '::1', 'fd00::1', 'fe80::1',
            '::ffff:8.8.8.8',
            '2002:0808:0808::1',
            '64:ff9b::808:808',
            'ff02::1',
        ] as $address) {
            $transport = new StubRemoteAssets;
            $transport->addresses['fonts.example.test'] = [$address];

            self::assertNull($transport->fetch(new Uri('https://fonts.example.test/a.css'), 1024), $address);
            self::assertSame([], $transport->transferred, $address);
        }
    }

    public function test_allows_globally_routable_ipv6_addresses(): void
    {
        $transport = new StubRemoteAssets;
        $transport->addresses['fonts.example.test'] = ['2606:4700:4700::1111'];
        $transport->responses[] = ['status' => 200, 'type' => 'text/css', 'location' => '', 'body' => 'body{}'];

        self::assertNotNull($transport->fetch(new Uri('https://fonts.example.test/a.css'), 1024));
        self::assertSame([['https://fonts.example.test/a.css', '2606:4700:4700::1111', 1024]], $transport->transferred);
    }

    public function test_redirect_is_resolved_and_revalidated_against_host_allowlist(): void
    {
        $transport = new StubRemoteAssets;
        $transport->addresses['fonts.example.test'] = ['8.8.8.8'];
        $transport->responses[] = ['status' => 302, 'type' => '', 'location' => 'https://elsewhere.example.test/a.css', 'body' => ''];

        self::assertNull($transport->fetch(new Uri('https://fonts.example.test/a.css'), 1024));
        self::assertSame(['fonts.example.test'], $transport->resolved);
        self::assertCount(1, $transport->transferred);
    }

    public function test_redirects_are_bounded(): void
    {
        $transport = new StubRemoteAssets;
        $transport->addresses['fonts.example.test'] = ['8.8.8.8'];
        for ($i = 0; $i < 4; $i++) {
            $transport->responses[] = ['status' => 302, 'type' => '', 'location' => '/'.$i.'.css', 'body' => ''];
        }

        self::assertNull($transport->fetch(new Uri('https://fonts.example.test/a.css'), 1024));
        self::assertCount(4, $transport->transferred);
    }

    public function test_imports_keep_distinct_queries_and_stop_on_cycles(): void
    {
        $remote = new StubRemoteAssets;
        $this->app->instance(RemoteAssets::class, $remote);
        $remote->addresses['fonts.example.test'] = ['8.8.8.8'];
        $remote->respond('text/css', '@import "?id=2";.a{}');
        $remote->respond('text/css', '@import "?id=1";.b{}');

        $html = (new RouteAssets('https://app.example.test/'))->embed('<link rel="stylesheet" href="https://fonts.example.test/css?id=1">');
        self::assertSame('<style>.b{}.a{}</style>', $html);
        self::assertCount(2, $remote->transferred);
    }

    public function test_redirects_and_errors_count_toward_total_download_limit(): void
    {
        $remote = new StubRemoteAssets;
        $remote->addresses['fonts.example.test'] = ['8.8.8.8'];
        $remote->responses[] = ['status' => 302, 'type' => '', 'location' => '/b', 'body' => '123'];
        $remote->responses[] = ['status' => 404, 'type' => '', 'location' => '', 'body' => '456'];
        $remote->respond('text/css', 'body{}');
        self::assertNull($remote->fetch(new Uri('https://fonts.example.test/a'), PublicAssets::MAX_BYTES));
        self::assertNotNull($remote->fetch(new Uri('https://fonts.example.test/c'), PublicAssets::MAX_BYTES));
        self::assertSame(PublicAssets::MAX_BYTES - 6, $remote->transferred[2][2]);
    }

    public function test_transfer_limit_raises_render_exception(): void
    {
        $transport = new StubRemoteAssets;
        $transport->addresses['fonts.example.test'] = ['8.8.8.8'];
        $transport->responses[] = ['status' => 200, 'type' => 'text/css', 'location' => '', 'body' => 'four'];

        $this->expectException(RenderException::class);
        $transport->fetch(new Uri('https://fonts.example.test/a.css'), 3);
    }

    public function test_request_count_is_bounded_per_transport_instance(): void
    {
        $transport = new StubRemoteAssets;
        $transport->addresses['fonts.example.test'] = ['8.8.8.8'];
        for ($i = 0; $i < 32; $i++) {
            $transport->responses[] = ['status' => 404, 'type' => '', 'location' => '', 'body' => ''];
        }
        for ($i = 0; $i < 32; $i++) {
            self::assertNull($transport->fetch(new Uri('https://fonts.example.test/a.css'), 1024));
        }

        $this->expectException(RenderException::class);
        $transport->fetch(new Uri('https://fonts.example.test/a.css'), 1024);
    }

    public function test_dns_attempts_without_answers_count_toward_request_budget(): void
    {
        $transport = new StubRemoteAssets;
        for ($i = 0; $i < 32; $i++) {
            self::assertNull($transport->fetch(new Uri('https://fonts.example.test/a.css'), 1024));
        }
        self::assertCount(32, $transport->resolved);

        $this->expectException(RenderException::class);
        $transport->fetch(new Uri('https://fonts.example.test/a.css'), 1024);
    }

    public function test_transfers_share_one_connection_cache(): void
    {
        if (! function_exists('curl_share_init') || ! defined('CURLOPT_SHARE') || ! defined('CURL_LOCK_DATA_CONNECT')) {
            self::markTestSkipped('This PHP build has no curl shared connection cache.');
        }

        $transport = new RemoteAssets;
        $share = new \ReflectionMethod(RemoteAssets::class, 'connectionShare');
        $first = $share->invoke($transport);
        self::assertNotNull($first);
        self::assertSame($first, $share->invoke($transport));
    }

    public function test_route_prefetches_remote_html_assets_in_one_validated_batch(): void
    {
        $remote = new StubRemoteAssets;
        $this->app->instance(RemoteAssets::class, $remote);
        $html = <<<'HTML'
            <link rel="stylesheet" href="https://fonts.example.test/style.css">
            <style>
                @import "https://fonts.example.test/more.css";
                .bg{background:url(https://fonts.example.test/bg.png)}
            </style>
            <div style="background:url('https://fonts.example.test/attr.png')"></div>
            <img src="https://fonts.example.test/a.png" srcset="https://fonts.example.test/c.png 2x">
            <a href="https://fonts.example.test/page">link</a>
            <script src="https://fonts.example.test/app.js"></script>
            <link rel="alternate stylesheet" href="https://fonts.example.test/alt.css">
            <img src="/local.png">
            HTML;

        (new RouteAssets('https://app.example.test/'))->embed($html);

        self::assertSame([[
            'https://fonts.example.test/style.css',
            'https://fonts.example.test/more.css',
            'https://fonts.example.test/bg.png',
            'https://fonts.example.test/attr.png',
            'https://fonts.example.test/a.png',
        ]], $remote->prefetches);
    }

    public function test_remote_stylesheet_prefetches_its_imports_and_urls(): void
    {
        $remote = new StubRemoteAssets;
        $this->app->instance(RemoteAssets::class, $remote);
        $remote->addresses['fonts.example.test'] = ['8.8.8.8'];
        $remote->respond('text/css', '@import "theme.css";.a{background:url(https://fonts.example.test/bg.png)}');

        (new RouteAssets('https://app.example.test/'))->embed('<link rel="stylesheet" href="https://fonts.example.test/main.css">');

        self::assertSame([
            ['https://fonts.example.test/main.css'],
            ['https://fonts.example.test/theme.css', 'https://fonts.example.test/bg.png'],
        ], $remote->prefetches);
    }
}

final class StubRemoteAssets extends RemoteAssets
{
    /** @var array<string, list<string>> */
    public array $addresses = [];

    /** @var list<string> */
    public array $resolved = [];

    /** @var list<array{string, string, int}> */
    public array $transferred = [];

    /** @var list<list<string>> */
    public array $prefetches = [];

    /** @var list<array{status: int, type: string, location: string, body: string}> */
    public array $responses = [];

    public function respond(string $type, string $body): void
    {
        $this->responses[] = ['status' => 200, 'type' => $type, 'location' => '', 'body' => $body];
    }

    public function prefetch(array $uris, int $maxBytes, string $pageHost = ''): void
    {
        $this->prefetches[] = array_map(static fn (UriInterface $uri): string => (string) $uri, $uris);
    }

    protected function lookupAddresses(string $host): array
    {
        $this->resolved[] = $host;

        return $this->addresses[$host] ?? [];
    }

    protected function curlAvailable(): bool
    {
        return true;
    }

    protected function transfer(UriInterface $uri, string $ip, int $maxBytes, int $timeoutMs): ?array
    {
        $this->transferred[] = [(string) $uri, $ip, $maxBytes];

        return array_shift($this->responses);
    }
}
