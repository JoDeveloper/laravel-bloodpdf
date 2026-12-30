<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\BundledBinaries;
use JoDeveloper\LaravelPdf\Facades\Pdf;

final class NativeTextLayerTest extends TestCase
{
    public function test_transparent_text_stays_searchable_without_becoming_visible(): void
    {
        if (BundledBinaries::bloodpdf() === null) {
            self::markTestSkipped('No BloodPDF binary is bundled for this platform.');
        }

        $html = <<<'HTML'
        <!doctype html><style>
            @page { margin: 0 }
            body { margin: 0; font: 20px/24px Arial, sans-serif }
            p { margin: 0; text-shadow: 1px 1px 0 #ddd }
            .metadata { position: absolute; top: 60px; left: 0; font-size: 1px; color: transparent; opacity: 0 }
        </style>
        <p>Visible invoice title</p>
        <span class="metadata">invoice-reference-4821</span>
        HTML;

        $pdf = Pdf::html($html)->native()->paperSize(320, 160, 'px')->margin(0)->output();
        $text = preg_replace('/\s+/u', ' ', $this->extractText($pdf));

        self::assertSame(1, substr_count($text, 'invoice-reference-4821'));
        self::assertSame(1, substr_count($text, 'Visible invoice title'));

        $pixels = $this->rasterize($pdf);
        $nonWhitePixels = 0;
        for ($y = 56; $y < 68; $y++) {
            for ($x = 0; $x < 120; $x++) {
                $nonWhitePixels += (int) ($this->pixel($pixels, $x, $y) !== "\xff\xff\xff");
            }
        }
        self::assertSame(0, $nonWhitePixels, 'The transparent text must not paint into its own area.');
    }
}
