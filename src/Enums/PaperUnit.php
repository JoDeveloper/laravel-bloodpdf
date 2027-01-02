<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Enums;

enum PaperUnit: string
{
    case Millimeter = 'mm';
    case Centimeter = 'cm';
    case Inch = 'in';
    case Pixel = 'px';
}
