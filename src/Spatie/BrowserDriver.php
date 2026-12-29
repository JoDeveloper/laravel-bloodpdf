<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Spatie;

use Spatie\LaravelPdf\Drivers\SupportsReadiness;

final class BrowserDriver extends BloodPdfDriver implements SupportsReadiness {}
