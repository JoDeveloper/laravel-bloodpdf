<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Renderers;

/** @internal Keep every renderer's returned document within one bounded budget. */
final class RenderLimits
{
    public const MAX_PDF_BYTES = 16 * 1024 * 1024;

    public const MAX_DIAGNOSTIC_BYTES = 64 * 1024;

    private function __construct() {}
}
