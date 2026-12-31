<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Facades;

use Illuminate\Support\Facades\Facade;
use Illuminate\Support\HtmlString;
use JoDeveloper\LaravelPdf\PdfDocument;
use JoDeveloper\LaravelPdf\PdfFactory;
use JoDeveloper\LaravelPdf\RenderOptions;

/**
 * @method static PdfDocument html(string $html)
 * @method static PdfDocument view(string $view, array $data = [])
 * @method static PdfDocument route(string $name, mixed $parameters = [])
 * @method static \Generator nativeBatch(iterable $documents, ?RenderOptions $options = null)
 * @method static PdfDocument url(string $url)
 * @method static HtmlString chart(array $option, int $width, int $height)
 *
 * @see PdfFactory
 */
final class Pdf extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return PdfFactory::class;
    }
}
