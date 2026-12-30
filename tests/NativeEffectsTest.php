<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\Facades\Pdf;

final class NativeEffectsTest extends TestCase
{
    public function test_native_paints_the_mask_backdrop_blend_border_and_shadows(): void
    {
        $html = <<<'HTML'
        <!doctype html><html><head><style>
            @page { margin: 0 }
            * { box-sizing: border-box }
            body { margin: 0; font: 16px Arial, sans-serif }
            .box { position: absolute }
            .backdrop-base { left: 10px; top: 10px; width: 100px; height: 50px; background: #e00000 }
            .backdrop { inset: 0; background: rgb(255 255 255 / 1%); backdrop-filter: grayscale(1) }
            .mask { left: 130px; top: 10px; width: 100px; height: 50px; background: #00c040; mask-image: linear-gradient(to right, #000 0%, transparent 100%) }
            .multiply { left: 250px; top: 10px; width: 100px; height: 50px; background-color: #808080; background-image: linear-gradient(#ff0000, #ff0000); background-blend-mode: multiply }
            .gradient-border { left: 10px; top: 100px; width: 80px; height: 80px; border: 8px solid transparent; border-image: linear-gradient(to right, #ff0000, #0000ff) 1 }
            .ring { left: 120px; top: 100px; width: 70px; height: 60px; background: #eeeeee; --tw-ring-shadow: 0 0 0 6px #0080ff; box-shadow: var(--tw-ring-shadow) }
            .shadow { left: 250px; top: 100px; width: 70px; height: 60px; background: #eeeeee; box-shadow: 0 0 12px 4px rgb(220 0 0 / 80%); filter: blur(2px) }
        </style></head><body>
            <div class="box backdrop-base"><div class="box backdrop"></div></div>
            <div class="box mask"></div><div class="box multiply"></div>
            <div class="box gradient-border"></div><div class="box ring"></div><div class="box shadow"></div>
        </body></html>
        HTML;

        $pdf = Pdf::html($html)->native()->paperSize(360, 200, 'px')->margin(0)->output();
        $pixels = $this->rasterize($pdf, 360, 200);

        $backdrop = $this->pixel($pixels, 50, 35, 360);
        self::assertLessThan(65, ord($backdrop[0]), 'Backdrop grayscale should turn the red base into a neutral gray.');
        self::assertLessThan(35, abs(ord($backdrop[0]) - ord($backdrop[1])), 'Backdrop grayscale should reduce the red channel difference.');
        self::assertLessThan(35, abs(ord($backdrop[1]) - ord($backdrop[2])), 'Backdrop grayscale should reduce the green and blue channel difference.');

        $maskOpaque = $this->pixel($pixels, 138, 35, 360);
        $maskTransparent = $this->pixel($pixels, 224, 35, 360);
        self::assertLessThan(40, ord($maskOpaque[0]));
        self::assertGreaterThan(215, ord($maskTransparent[0]));

        $multiply = $this->pixel($pixels, 290, 35, 360);
        self::assertGreaterThan(90, ord($multiply[0]));
        self::assertLessThan(170, ord($multiply[0]));
        self::assertLessThan(10, ord($multiply[1]));
        self::assertLessThan(10, ord($multiply[2]));

        $borderLeft = $this->pixel($pixels, 13, 140, 360);
        $borderRight = $this->pixel($pixels, 86, 140, 360);
        self::assertGreaterThan(ord($borderLeft[2]), ord($borderLeft[0]), 'The left gradient border should be red.');
        self::assertGreaterThan(ord($borderRight[0]), ord($borderRight[2]), 'The right gradient border should be blue.');

        $ring = $this->pixel($pixels, 116, 130, 360);
        self::assertSame("\x00\x80\xff", $ring);

        $shadow = $this->pixel($pixels, 326, 130, 360);
        self::assertGreaterThan(0, ord($shadow[0]), 'Blurred shadow should extend beyond the element edge.');
        self::assertGreaterThan(ord($shadow[1]), ord($shadow[0]), 'The visible shadow should retain its red tint.');
    }

    public function test_shadow_and_blur_preserve_a_single_searchable_text_run(): void
    {
        foreach (['text-shadow:24px 22px 0 red', 'filter:blur(5px)'] as $effect) {
            $pdf = $this->label($effect, 'Invoice');
            self::assertSame('Invoice', trim($this->extractText($pdf), " \r\n\f\t"), $effect);
        }
    }

    public function test_shadow_and_blur_paint_the_expected_text_colors(): void
    {
        foreach (['text-shadow:24px 22px 0 red', 'filter:blur(5px)'] as $effect) {
            $pixels = $this->rasterize($this->label($effect, 'Invoice'));
            $visible = 0;
            $red = 0;
            $dark = 0;
            for ($i = 0; $i < strlen($pixels); $i += 3) {
                $r = ord($pixels[$i]);
                $g = ord($pixels[$i + 1]);
                $visible += (int) ($g < 235);
                $red += (int) ($r > $g + 80);
                $dark += (int) ($r < 40);
            }
            self::assertGreaterThan(200, $visible);
            if (str_starts_with($effect, 'text-shadow')) {
                self::assertGreaterThan(200, $red);
                self::assertGreaterThan(200, $dark);
            } else {
                self::assertSame(0, $dark);
            }
        }
    }

    public function test_balance_moves_the_last_word_of_a_long_line_to_the_short_one(): void
    {
        foreach (['wrap' => 'Alpha bravo delta', 'balance' => 'Alpha bravo'] as $wrap => $firstLine) {
            $pdf = $this->label("font:20px/24px Courier;width:210px;text-wrap:{$wrap}", 'Alpha bravo delta golf');
            $lines = preg_split('/\R/', trim($this->extractText($pdf), " \r\n\f\t"));
            self::assertCount(2, $lines);
            self::assertSame($firstLine, trim($lines[0]));
            self::assertSame('Alpha bravo delta golf', trim($lines[0]).' '.trim($lines[1]));
        }
    }

    private function label(string $style, string $text): string
    {
        $html = "<style>body{margin:0}div{font:36px/40px Arial;{$style}}</style><div>{$text}</div>";

        return Pdf::html($html)->native()->paperSize(320, 160, 'px')->margin(0)->output();
    }
}
