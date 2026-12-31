# Laravel BloodPDF

Generate searchable PDFs from Laravel routes, Blade views or HTML. The engine runs offline without Chrome, Node.js or Puppeteer.

**[Try the live playground](https://jodeveloper.github.io/laravel-bloodpdf/playground/)** · [PDF examples](https://jodeveloper.github.io/laravel-bloodpdf/) · [Documentation](https://jodeveloper.github.io/laravel-bloodpdf/#install)

## Why Laravel BloodPDF?

- **Reuse an existing page.** `Pdf::route()` runs the route’s middleware and includes compiled Tailwind CSS, images and supported WOFF2 fonts. Remote assets require an explicit list of trusted hosts.
- **Build reports and invoices.** Add SVG charts, page numbers, headers and footers. Use server-rendered HTML for content that depends on JavaScript.
- **Keep Spatie Laravel PDF.** Select the [BloodPDF driver](https://jodeveloper.github.io/laravel-bloodpdf/#spatie) to use the same engine with Spatie’s facade.

## Laravel PDF package comparison

On the same text-only invoice, BloodPDF was fastest at both sizes. Dompdf’s short invoice was **58 bytes smaller**. BloodPDF produced a **21% smaller PDF** than Dompdf on the long invoice.

| Package and driver | Time (8 items) | Size (8 items) | Time (160 items) | Size (160 items) |
| --- | ---: | ---: | ---: | ---: |
| **Laravel BloodPDF** | **5.04 ms** | 1.80 KiB | **6.11 ms** | **5.87 KiB** |
| Barryvdh Laravel Dompdf | 25.74 ms | **1.74 KiB** | 334.04 ms | 7.44 KiB |
| Laravel mPDF | 50.98 ms | 28.87 KiB | 299.90 ms | 35.58 KiB |
| Barryvdh Laravel Snappy | 534.42 ms | 12.09 KiB | 594.26 ms | 20.48 KiB |
| Spatie with BloodPDF | 6.11 ms | 1.80 KiB | 6.38 ms | **5.87 KiB** |
| Spatie with Dompdf | 23.10 ms | **1.74 KiB** | 384.52 ms | 7.44 KiB |
| Spatie with Chrome PHP | 315.11 ms | 49.67 KiB | 337.52 ms | 159.46 KiB |
| Spatie with Browsershot | 687.62 ms | 49.68 KiB | 820.14 ms | 159.50 KiB |

Medians of 15 runs on an Apple M4 with PHP 8.4. BloodPDF used its bundled executable. The PHP fallback is slower. Each export includes startup, with a fresh browser for Chrome drivers. Fonts and pagination varied. [See all 240 measurements and sample PDFs](https://github.com/JoDeveloper/laravel-bloodpdf/blob/main/.github/comparison/README.md).

### Performance comparison with WeasyPrint

| Renderer | 8 items | 160 items |
| --- | ---: | ---: |
| **BloodPDF executable** | **7.14 ms** | **7.26 ms** |
| BloodPDF in PHP | 99.48 ms | 359.05 ms |
| WeasyPrint CLI | 617.91 ms | 747.27 ms |
| pontedilana/php-weasyprint | 617.35 ms | 758.40 ms |
| WeasyPrint in a running Python process | 78.31 ms | 200.94 ms |

We repeated the same invoice test on an Apple M3 Max. Each time is the median of 15 exports. The CLI and PHP wrapper start WeasyPrint on every export. The last row reuses one Python process. [Measurements and sample PDFs](https://github.com/JoDeveloper/laravel-bloodpdf/blob/main/.github/comparison/weasyprint/README.md)

## Install

Laravel 12 or 13 · 64-bit PHP 8.2+ · [Supported systems](https://jodeveloper.github.io/laravel-bloodpdf/#install)

**Shared hosting works too.** When `proc_open` is disabled or the bundled files lack execute permission, BloodPDF runs in PHP, including charts and WOFF2 fonts. [Shared hosting setup](https://jodeveloper.github.io/laravel-bloodpdf/#permissions).

```sh
composer require jodeveloper/laravel-bloodpdf
```

Export an existing [invoice route](https://jodeveloper.github.io/laravel-bloodpdf/#route) from a separate download action.

```php
use JoDeveloper\LaravelPdf\Facades\Pdf;

return Pdf::route('invoices.show', ['invoice' => $invoice])
    ->download('invoice.pdf');
```
