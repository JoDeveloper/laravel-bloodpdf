<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use Illuminate\Foundation\Vite;
use Illuminate\Foundation\ViteException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Vite as ViteFacade;
use JoDeveloper\LaravelPdf\Assets\InlineImages;
use JoDeveloper\LaravelPdf\Assets\PublicAssets;
use JoDeveloper\LaravelPdf\Assets\RouteAssets;
use JoDeveloper\LaravelPdf\Assets\Woff2;
use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\RenderException;
use JoDeveloper\LaravelPdf\RoutePage;
use Symfony\Component\Filesystem\Filesystem;

final class RouteAssetsTest extends TestCase
{
    private Filesystem $files;

    private string $root;

    protected function setUp(): void
    {
        parent::setUp();
        $this->root = sys_get_temp_dir().'/bloodpdf-'.bin2hex(random_bytes(8));
        $this->files = new Filesystem;
        $this->app->usePublicPath($this->root.'/public');
        $this->app->useStoragePath($this->root.'/storage');
        $this->files->mkdir(public_path());
    }

    protected function tearDown(): void
    {
        try {
            $this->files->remove($this->root);
        } finally {
            parent::tearDown();
        }
    }

    protected function defineRoutes($router): void
    {
        $router->get('orders/42', fn () => (string) app(Vite::class)('resources/js/app.js'))->name('orders.show');
    }

    public function test_stylesheet_order_media_import_cycles_and_relative_urls(): void
    {
        $this->files->dumpFile(public_path('build/app.css'), <<<'CSS'
            @charset "UTF-8";
            @import "./nested/print.css" print;
            @import url('theme.css') layer(brand) supports(display: flex) screen;
            .logo { background:url(../images/logo%20blue.png?v=2#image) }
            CSS);
        $this->files->dumpFile(public_path('build/nested/print.css'), <<<'CSS'
            @import url(../app.css?v=1);
            @font-face{font-family:Acme;src:url('a.woff2'),url("a.woff") format("woff")}
            CSS);
        $this->files->dumpFile(public_path('build/nested/a.woff'), 'font');
        $this->files->dumpFile(public_path('build/theme.css'), '.brand{color:red}');
        $this->files->dumpFile(public_path('images/logo blue.png'), 'image');

        $html = $this->embed(<<<'HTML'
            <link rel="preload" as="style" href="/build/app.css">
            <link href="../build/app.css?id=1&amp;cache=0" REL='StyleSheet' media=print>
            <style>.brand{color:blue}</style>
            HTML);

        self::assertStringContainsString('<link rel="preload" as="style" href="/build/app.css">', $html);
        self::assertStringContainsString('<style>@media print{', $html);
        self::assertSame(2, substr_count($html, '@media print{'));
        self::assertSame(1, substr_count($html, '@font-face'));
        self::assertStringContainsString('url(data:font/woff;base64,'.base64_encode('font').')', $html);
        self::assertStringContainsString('@layer brand{@supports (display: flex){@media screen{.brand{color:red}}}}', $html);
        self::assertStringContainsString('url(data:image/png;base64,'.base64_encode('image').')', $html);
        self::assertStringNotContainsString('@import', $html);
        self::assertStringEndsWith('<style>.brand{color:blue}</style>', $html);
    }

    public function test_images_inline_styles_and_base_urls_preserve_unrelated_markup(): void
    {
        $this->files->dumpFile(public_path('orders/logo.svg'), '<svg/>');
        $this->files->dumpFile(public_path('files/a.png'), 'a');
        $this->files->dumpFile(public_path('files/b.jpg'), 'b');
        $this->files->dumpFile(public_path('files/more.css'), 'i{background:url(a.png)}');

        $html = $this->embed(<<<'HTML'
            <img src=logo.svg>
            <base href="/files/">
            <style>@import 'more.css';</style>
            <img alt='a > b' src="a.png?abc=1&amp;b=2" style="background:url(&quot;b.jpg&quot;)">
            <img style="background:url(a.png)" src="//localhost/files/b.jpg">
            <img srcset="data:image/jpeg,b.jpg 1x, missing.png 2x, a.png 3x">
            <img src="data:image/png;base64,MTIz">
            <svg><image xlink:href="a.png"/></svg>
            HTML);

        self::assertStringContainsString('src="data:image/svg+xml;base64,'.base64_encode('<svg/>').'"', $html);
        self::assertStringContainsString("alt='a > b'", $html);
        self::assertSame(5, substr_count($html, 'data:image/png;base64,YQ=='));
        self::assertSame(2, substr_count($html, 'data:image/jpeg;base64,Yg=='));
        self::assertStringContainsString('<img src="data:image/png;base64,MTIz">', $html);
    }

    public function test_scripts_comments_disabled_links_and_css_strings_are_left_alone(): void
    {
        $this->files->dumpFile(public_path('a.css'), '.a{color:red}');
        $this->files->dumpFile(public_path('a.png'), 'a');
        $html = <<<'HTML'
            <!-- <img src="/a.png"> -->
            <textarea><img src="/a.png"></textarea>
            <script>const page = '<link rel="stylesheet" href="/a.css">';</script>
            <link rel="alternate stylesheet" href="/a.css"><link disabled rel=stylesheet href=/a.css>
            <style>/* @import "/a.css"; */span:before {content:"url('/a.png')"}</style>
            <p data-style="background:url(/a.png)" title=' style="background:url(/a.png)"'>نص عربي</p>
            HTML;
        self::assertSame($html, $this->embed($html));
    }

    public function test_asset_origin_is_mapped_only_under_its_configured_prefix(): void
    {
        app('url')->useAssetOrigin('https://cdn.example.test/static');
        $this->files->dumpFile(public_path('css/site.css'), <<<'CSS'
            .a{background:url(../a.png)}.b:after{content:"</style><script>"}
            CSS);
        $this->files->dumpFile(public_path('a.png'), 'a');
        $other = '<img src="https://cdn.example.test/a.png">';

        $html = $this->embed('<link rel="stylesheet" href="'.asset('css/site.css').'">'.$other);

        self::assertStringContainsString('url(data:image/png;base64,YQ==)', $html);
        self::assertStringContainsString('<\/style><script>', $html);
        self::assertStringEndsWith('</style>'.$other, $html);
        self::assertSame($html, $this->embed($html));
    }

    public function test_all_bundled_woff2_decoders_match_their_checksums(): void
    {
        $root = __DIR__.'/../resources/woff2';
        $checksums = file_get_contents($root.'/SHA256SUMS');
        foreach (['linux-arm64', 'linux-x64', 'macos-arm64', 'macos-x64', 'windows-x64.exe'] as $platform) {
            $file = 'woff2-'.$platform;
            $path = $root.'/bin/'.$file;
            self::assertFileExists($path);
            self::assertStringContainsString(hash_file('sha256', $path).'  '.$file."\n", $checksums);
        }
        self::assertNotNull(BundledBinaries::woff2());
    }

    public function test_local_and_inline_woff2_fonts_are_automatically_decoded_offline(): void
    {
        $bytes = file_get_contents(__DIR__.'/Fixtures/fonts/ibm-plex-sans-latin-400-normal.woff2');
        $this->files->dumpFile(public_path('fonts/plex.woff2'), $bytes);
        $this->files->dumpFile(public_path('css/fonts.css'), <<<'CSS'
            @font-face{font-family:Plex;src:url(../fonts/plex.woff2?v=2) format('woff2')}
            CSS);
        $inline = 'data:font/woff2;base64,'.base64_encode($bytes);
        $html = $this->embed('<link rel="stylesheet" href="/css/fonts.css">'
            .'<style>@font-face{font-family:Other;src:url("'.$inline.'"),url('.$inline.')}</style>');

        self::assertSame(3, preg_match_all('~url\(data:font/ttf;base64,([^)]+)\)~', $html, $matches));
        self::assertCount(1, array_unique($matches[1]));
        self::assertStringStartsWith("\x00\x01\x00\x00", base64_decode($matches[1][0], true));
        self::assertSame($bytes, file_get_contents(public_path('fonts/plex.woff2')));
    }

    public function test_woff2_fonts_decode_in_php_when_process_execution_is_disabled(): void
    {
        config(['bloodpdf.runtime' => 'php']);
        $bytes = file_get_contents(__DIR__.'/Fixtures/fonts/ibm-plex-sans-latin-400-normal.woff2');
        $html = $this->embed('<style>@font-face{font-family:Plex;src:url(data:font/woff2;base64,'.base64_encode($bytes).') format("woff2")}</style>');

        self::assertSame(1, preg_match('~url\(data:font/ttf;base64,([^)]+)\)~', $html, $matches));
        $font = base64_decode($matches[1], true);
        self::assertStringStartsWith("\x00\x01\x00\x00", $font);
        self::assertSame('b23e70be9e4cb70b85c4a85f92a51d314522e46213d31b85b37f53c4316cf58b', hash('sha256', $font));
    }

    public function test_woff2_php_decoder_obeys_its_deadline(): void
    {
        config(['bloodpdf.runtime' => 'php']);
        $bytes = file_get_contents(__DIR__.'/Fixtures/fonts/ibm-plex-sans-latin-400-normal.woff2');

        self::assertNull((new Woff2(0.000000001))->decode($bytes));
    }

    public function test_decoded_woff2_fonts_are_reused_within_the_process(): void
    {
        $bytes = file_get_contents(__DIR__.'/Fixtures/fonts/ibm-plex-sans-latin-400-normal.woff2');
        $font = (new Woff2)->decode($bytes);
        self::assertNotNull($font);

        $cache = new \ReflectionProperty(Woff2::class, 'cache');
        self::assertSame($font, $cache->getValue()[hash('sha256', $bytes)]);
        self::assertSame($font, (new Woff2)->decode($bytes));
    }

    public function test_broken_or_unsupported_woff2_files_leave_the_next_source_usable(): void
    {
        $this->files->dumpFile(public_path('broken.woff2'), "wOF2\x00\x01".str_repeat("\0", 64));
        $this->files->dumpFile(public_path('cff.woff2'), 'wOF2OTTO'.str_repeat("\0", 64));
        $this->files->dumpFile(public_path('large.woff2'), "wOF2\x00\x01".str_repeat("\0", 10).pack('N', 100_000_000).str_repeat("\0", 48));
        $this->files->dumpFile(public_path('ok.ttf'), 'ttf');
        foreach (['auto', 'php'] as $runtime) {
            config(['bloodpdf.runtime' => $runtime]);
            $html = $this->embed('<style>@font-face{src:url(/broken.woff2),url(/cff.woff2),url(/large.woff2),url(/ok.ttf)}</style>');

            self::assertStringContainsString('url(/broken.woff2),url(/cff.woff2),url(/large.woff2),url(data:font/ttf;base64,dHRm)', $html);
        }
    }

    public function test_unsupported_font_sources_do_not_mask_truetype_fallbacks(): void
    {
        $this->files->dumpFile(public_path('a.otf'), 'OTTO');
        $this->files->dumpFile(public_path('a.woff'), 'wOFFOTTO');
        $this->files->dumpFile(public_path('a.ttf'), 'ttf');
        $html = $this->embed('<style>@font-face{src:url(/a.otf),url(/a.woff),url(/a.ttf)}</style>');

        self::assertStringContainsString('url(/a.otf),url(/a.woff),url(data:font/ttf;base64,dHRm)', $html);
    }

    public function test_webp_and_avif_are_converted_to_native_png_when_gd_supports_them(): void
    {
        foreach (['webp', 'avif'] as $format) {
            $encode = 'image'.$format;
            if (! function_exists($encode) || ! function_exists('imagepng')) {
                $this->files->dumpFile(public_path('a.'.$format), 'unreadable');
                $tag = '<img src="/a.'.$format.'">';
                self::assertSame($tag, $this->embed($tag));

                continue;
            }
            $image = imagecreatetruecolor(8, 8);
            self::assertTrue($encode($image, public_path('a.'.$format)));
            $html = $this->embed('<img src="/a.'.$format.'">');
            self::assertStringStartsWith('<img src="data:image/png;base64,iVBORw0KGgo', $html);
        }
    }

    public function test_unknown_origins_private_files_and_unsupported_sources_are_never_read(): void
    {
        Http::fake();
        $this->files->dumpFile(public_path('a.css'), 'secret');
        $this->files->dumpFile(public_path('a.png'), 'secret');
        $this->files->dumpFile(public_path('.hidden/a.png'), 'secret');
        $this->files->dumpFile(public_path('app.php'), 'secret');
        $this->files->dumpFile($this->root.'/private.png', 'secret');
        $html = <<<'HTML'
            <link rel=stylesheet href="https://elsewhere.test/a.css">
            <link rel=stylesheet href="https://localhost/a.css">
            <img src="http://user@localhost/a.png"><img src="//localhost:8080/a.png">
            <img src="/%2e%2e/private.png"><img src="/.hidden/a.png">
            <img src="/app.php"><img src="/a.png%00x.png"><img src="php://filter/resource=/a.png">
            <img src="file:///a.png"><img src="missing.png">
            <base href="https://other.test/"><img src="/a.png">
            HTML;
        self::assertSame($html, $this->embed($html));
        Http::assertNothingSent();
    }

    public function test_public_storage_link_is_allowed_but_an_escaping_link_is_not(): void
    {
        if (PHP_OS_FAMILY === 'Windows') {
            self::markTestSkipped('Creating symlinks on Windows requires special permissions.');
        }
        $this->files->dumpFile(storage_path('app/public/logo.png'), 'a');
        $this->files->dumpFile(storage_path('app/private/private.png'), 'b');
        $this->files->symlink(storage_path('app/public'), public_path('storage'));
        $this->files->symlink(storage_path('app/private'), public_path('other'));
        $this->files->symlink(storage_path('app/private'), storage_path('app/public/other'));

        $other = '<img src="/other/private.png"><img src="/storage/other/private.png">';
        self::assertSame('<img src="data:image/png;base64,YQ==">'.$other, $this->embed('<img src="/storage/logo.png">'.$other));
    }

    public function test_vite_hot_mode_uses_the_last_build_and_restores_the_app_instance(): void
    {
        $this->files->dumpFile(public_path('hot'), 'http://localhost:5173');
        $this->files->dumpFile(public_path('build/manifest.json'), json_encode([
            'resources/js/app.js' => ['file' => 'assets/app.js', 'src' => 'resources/js/app.js', 'isEntry' => true, 'css' => ['assets/app.css']],
            'resources/css/app.css' => ['file' => 'assets/app.css', 'src' => 'resources/css/app.css'],
        ], JSON_THROW_ON_ERROR));
        $this->files->dumpFile(public_path('build/assets/app.css'), '.invoice{display:flex}');
        $vite = app(Vite::class);
        $normal = (string) $vite('resources/js/app.js');
        self::assertStringContainsString('localhost:5173', $normal);

        $export = (new RoutePage)->render('orders.show', []);
        self::assertStringContainsString('<style>.invoice{display:flex}</style>', $export);
        self::assertSame($vite, app(Vite::class));
        self::assertSame($vite, ViteFacade::getFacadeRoot());
        self::assertSame($normal, (string) $vite('resources/js/app.js'));
    }

    public function test_vite_is_restored_if_the_build_is_missing_an_entry(): void
    {
        $this->withoutExceptionHandling();
        $this->files->dumpFile(public_path('hot'), 'http://localhost:5173');
        $this->files->dumpFile(public_path('build/manifest.json'), '{}');
        $vite = app(Vite::class);

        try {
            (new RoutePage)->render('orders.show', []);
            self::fail('An incomplete build should report the missing entry.');
        } catch (ViteException $e) {
            self::assertStringContainsString('resources/js/app.js', $e->getMessage());
        }
        self::assertSame($vite, app(Vite::class));
        self::assertSame($vite, ViteFacade::getFacadeRoot());
        self::assertTrue($vite->isRunningHot());
    }

    public function test_first_data_uri_is_limited_after_base64_encoding(): void
    {
        $file = fopen(public_path('big.png'), 'wb');
        ftruncate($file, 12 * 1024 * 1024);
        fclose($file);

        $this->expectException(RenderException::class);
        $this->expectExceptionMessage('exceed 16 MiB');
        $this->embed('<img src="/big.png">');
    }

    public function test_inline_and_local_images_spend_the_same_route_budget(): void
    {
        $this->files->dumpFile(public_path('pixel.png'), 'a');
        $assets = new RouteAssets('https://localhost/');
        $files = (new \ReflectionProperty($assets, 'assets'))->getValue($assets);
        $remaining = new \ReflectionProperty($files, 'remaining');
        $inline = 'DaTa:image/png;base64,YQ==';
        $remaining->setValue($files, 4 * strlen($inline));
        $html = '<img src="'.$inline.'"><svg><image xlink:href="'.$inline.'"/></svg>'
            .'<style>p{background:url("'.$inline.'")}</style>';
        self::assertSame($html, $assets->embed($html));
        self::assertStringContainsString('data:image/png;base64,YQ==', $assets->embed('<img src="/pixel.png">'));
        self::assertSame(0, $remaining->getValue($files));
        $this->expectException(RenderException::class);
        $assets->embed('<img src="'.$inline.'">');
    }

    public function test_inline_srcset_candidates_count_even_after_a_source_has_been_selected(): void
    {
        $assets = new RouteAssets('https://localhost/');
        $files = (new \ReflectionProperty($assets, 'assets'))->getValue($assets);
        $remaining = new \ReflectionProperty($files, 'remaining');
        $inline = 'data:image/png;base64,YQ==';
        $remaining->setValue($files, 4 * strlen($inline));
        $html = '<picture><source srcset="a.png 1x, '.$inline.' 2x">'
            .'<img src="'.$inline.'" srcset="'.$inline.', '.$inline.' 2x"></picture>';
        self::assertSame($html, $assets->embed($html));
        self::assertSame(0, $remaining->getValue($files));
        $this->expectException(RenderException::class);
        $assets->embed('<source srcset="a.png 1x, '.$inline.' 2x">');
    }

    public function test_srcset_preflight_counts_data_after_other_candidates(): void
    {
        $source = '<source srcset="a.png 1x, data:image/png;base64,'.str_repeat('A', intdiv(PublicAssets::MAX_BYTES, 3)).' 2x">';
        InlineImages::check($source, $source);
        $this->expectException(RenderException::class);
        $this->expectExceptionMessage('exceed 16 MiB');
        InlineImages::check($source, $source, $source);
    }

    public function test_template_and_body_data_urls_share_a_budget_before_rendering(): void
    {
        // Reuse the same string to exercise the aggregate limit with one allocation.
        $image = '<img src="data&#58;image/png;base64,'.str_repeat('A', intdiv(PublicAssets::MAX_BYTES, 3)).'">';
        InlineImages::check($image, $image);
        $this->expectException(RenderException::class);
        $this->expectExceptionMessage('exceed 16 MiB');
        InlineImages::check($image, $image, $image);
    }

    public function test_oversized_import_chains_stop_before_unbounded_growth(): void
    {
        for ($i = 0; $i < 18; $i++) {
            $this->files->dumpFile(public_path($i.'.css'), '@import "'.($i + 1).'.css";');
        }

        $this->expectException(RenderException::class);
        $this->expectExceptionMessage('nested stylesheets');
        $this->embed('<link rel=stylesheet href="/0.css">');
    }

    private function embed(string $html): string
    {
        return (new RouteAssets('http://localhost/orders/42'))->embed($html);
    }
}
