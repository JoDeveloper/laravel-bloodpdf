<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests;

use JoDeveloper\LaravelPdf\Css\OklchColor;
use PHPUnit\Framework\TestCase;

final class OklchColorTest extends TestCase
{
    public function test_it_converts_known_srgb_colors(): void
    {
        self::assertSame('#ff0000', OklchColor::toCss('oklch(62.795% 0.25768 29.2345)'));
        self::assertSame('#636363', OklchColor::toCss('oklch(50% 0 0)'));
        self::assertSame('#d23f18', OklchColor::toCss('oklch(58% 0.19 35)'));
        self::assertSame('#d23f18', OklchColor::toCss('oklch(58% /* brand */ .19 -325deg)'));
    }

    public function test_it_accepts_tailwind_style_leading_decimals_and_exponents(): void
    {
        self::assertSame('#615fff', OklchColor::toCss('oklch(58.5% .233 277.117)'));
        self::assertSame('#615fff', OklchColor::toCss('oklch(5.85e1% 2.33e-1 2.77117e2deg)'));
    }

    public function test_it_converts_hue_angle_units(): void
    {
        self::assertSame(
            OklchColor::toCss('oklch(58% 0.19 180deg)'),
            OklchColor::toCss('oklch(58% 0.19 0.5turn)'),
        );
        self::assertSame(
            OklchColor::toCss('oklch(58% 0.19 90deg)'),
            OklchColor::toCss('oklch(58% 0.19 100grad)'),
        );
        self::assertSame(
            OklchColor::toCss('oklch(58% 0.19 180deg)'),
            OklchColor::toCss('oklch(58% 0.19 3.141592653589793rad)'),
        );
    }

    public function test_it_converts_percentage_chroma_and_clamps_lightness(): void
    {
        self::assertSame(
            OklchColor::toCss('oklch(50% 0.2 180)'),
            OklchColor::toCss('oklch(50% 50% 180)'),
        );
        self::assertSame('#ffffff', OklchColor::toCss('oklch(120% 0 none)'));
        self::assertSame('#000000', OklchColor::toCss('oklch(-20% 1000% 200deg)'));
    }

    public function test_it_handles_missing_components_and_transparency(): void
    {
        self::assertSame('#000000', OklchColor::toCss('oklch(none none none)'));
        self::assertSame('#636363', OklchColor::toCss('oklch(50% none 270deg)'));
        self::assertSame('#d23f1866', OklchColor::toCss('oklch(58% 0.19 35 / 40%)'));
        self::assertSame('#63636300', OklchColor::toCss('oklch(50% 0 0 / none)'));
        self::assertSame('#63636300', OklchColor::toCss('oklch(50% 0 0 / -0.5)'));
        self::assertSame('#636363', OklchColor::toCss('oklch(50% 0 0 / 150%)'));
    }

    public function test_it_clamps_extreme_channels_without_losing_hue_parsing(): void
    {
        self::assertSame('#000000', OklchColor::toCss('oklch(0% 1e308 1e308deg)'));
        self::assertNotNull(OklchColor::toCss('oklch(50% 0.2 36000000000000010deg)'));
    }

    public function test_it_returns_null_for_non_literal_or_invalid_values(): void
    {
        foreach ([
            'rgb(0 0 0)',
            'oklch (50% 0.2 30)',
            'oklab(50% 0 0)',
            'oklch(var(--lightness) 0.2 30)',
            'oklch(calc(50% + 1%) 0.2 30)',
            'oklch(50% 0.2 30rad nonsense)',
            'oklch(50% 0.2 30 / 50% / 10%)',
            'oklch(50% 0.2 30deg 40%)',
            'oklch(50% 0.2 30px)',
            'oklch(50%, 0.2, 30)',
            'oklch(50.% 0.2 30)',
            'oklch(50% 0.2 30 / )',
            'oklch(50% 0.2 30%)',
            'oklch(50% 1e999 30)',
            'oklch(50% 30deg 30)',
        ] as $invalid) {
            self::assertNull(OklchColor::toCss($invalid), $invalid);
        }
    }
}
