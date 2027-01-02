<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Enums;

enum PdfStandard: string
{
    case None = 'none';
    case PdfA2b = 'pdfa-2b';
    case PdfA2u = 'pdfa-2u';
    case PdfA2a = 'pdfa-2a';
    case PdfA3b = 'pdfa-3b';
    case PdfA3u = 'pdfa-3u';
    case PdfA3a = 'pdfa-3a';
    case PdfUa1 = 'pdfua-1';
}
