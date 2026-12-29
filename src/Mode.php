<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf;

enum Mode: string
{
    case Native = 'native';
    case Browser = 'browser';
    case Exact = 'exact';
}
