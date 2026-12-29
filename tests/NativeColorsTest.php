<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\Css\NativeColors;
use PHPUnit\Framework\TestCase;

final class NativeColorsTest extends TestCase
{
    public function test_styles_inline_declarations_and_svg_paints_are_converted_in_place(): void
    {
        $html = <<<'HTML'
        <!doctype html><STYLE media="screen">
            :root { --brand: oklch(58% 0.19 35); }
            div { color: var(--brand, OKLCH(1 0 0)); background: linear-gradient(oklch(0 0 0 / .5),oklch(100% 0 0)); }
        </STYLE>
        <div title="a > b" STYLE = 'background:oklch(58% .19 35)'>Report</div>
        <svg><rect stroke="oklch(.58 .19 35)" fill='oklch(1 0 0)'/>
          <stop stop-color="oklch(0 0 0)"/><path style="fill:oklch(0 0 0/.5)"/></svg>
        HTML;

        $expected = <<<'HTML'
        <!doctype html><STYLE media="screen">
            :root { --brand: #d23f18; }
            div { color: var(--brand, #ffffff); background: linear-gradient(#00000080,#ffffff); }
        </STYLE>
        <div title="a > b" STYLE = 'background:#d23f18'>Report</div>
        <svg><rect stroke="#d23f18" fill='#ffffff'/>
          <stop stop-color="#000000"/><path style="fill:#00000080"/></svg>
        HTML;

        self::assertSame($expected, NativeColors::convert($html));
        self::assertSame($expected, NativeColors::convert($expected));
    }

    public function test_it_preserves_non_color_content_and_unsupported_expressions(): void
    {
        $unchanged = <<<'HTML'
        <!-- <b style="color:oklch(1 0 0)"> -->
        <title>oklch(1 0 0)</title>
        <p data-style="color:oklch(1 0 0)" title=' style="color:oklch(1 0 0)"'>oklch(1 0 0)</p>
        <script>const example = '<style>p { color:oklch(1 0 0) }</style>';</script>
        <textarea><b style="color:oklch(1 0 0)"></textarea>
        <a href="https://example.test/oklch(1 0 0)">oklch(1 0 0)</a>
        <div style="content:'oklch(1 0 0)';color:oklch(from red l c h)">Sample</div>
        <style>
        /* color:oklch(1 0 0) */
        b::before { content: "quoted \"oklch(1 0 0)\""; }
        .a { background:url("data:image/svg+xml,<svg fill='oklch(1 0 0)'/>"); }
        .b { color:oklch(var(--l) 0.1 23); border:my-oklch(1 0 0); }
        .c { color:oklch(1 2); --oklch:oklch(calc(1 - .5) 0 0); }
        </style>
        HTML;

        $style = '<style>.a { color: oklch(1 0 0) }</style>';
        self::assertSame($unchanged.str_replace('oklch(1 0 0)', '#ffffff', $style), NativeColors::convert($unchanged.$style));
    }

    public function test_it_respects_quoted_css_strings_escaped_by_blade(): void
    {
        $html = '<p style="content:&quot;oklch(1 0 0)&quot;;color:oklch(58% .19 35)">Example</p>';
        self::assertSame(str_replace('oklch(58% .19 35)', '#d23f18', $html), NativeColors::convert($html));
    }

    public function test_it_handles_minified_css_with_large_embedded_assets(): void
    {
        $asset = str_repeat('A', 1_200_000);
        $html = '<style>div{background:url(data:image/png;base64,'.$asset.');color:oklch(0 0 0)}</style>';

        self::assertSame(str_replace('oklch(0 0 0)', '#000000', $html), NativeColors::convert($html));
    }
}
