# Laravel BloodPDF

Generate searchable PDFs from Laravel routes, Blade views or HTML. The engine runs offline without Chrome, Node.js or Puppeteer.

**[Try the live playground](https://jodeveloper.github.io/laravel-bloodpdf/playground/)** · [PDF examples](https://jodeveloper.github.io/laravel-bloodpdf/) · [Documentation](https://jodeveloper.github.io/laravel-bloodpdf/#install)

## Why Laravel BloodPDF?

- **Reuse an existing page.** `Pdf::route()` runs the route’s middleware and includes compiled Tailwind CSS, images and supported WOFF2 fonts. Remote assets require an explicit list of trusted hosts.
- **Build reports and invoices.** Add SVG charts, page numbers, headers and footers. Use server-rendered HTML for content that depends on JavaScript.
- **Keep Spatie Laravel PDF.** Select the [BloodPDF driver](https://jodeveloper.github.io/laravel-bloodpdf/#spatie) to use the same engine with Spatie’s facade.

## Laravel PDF package comparison

Both packages use the same native BloodPDF engine. These are median times per PDF over **300 rounds** on an Apple M4 with PHP 8.4.29. Each round produced byte-identical PDFs across all four cases.

| Invoice | Package and driver | Fresh worker | Reused worker |
| ---: | --- | ---: | ---: |
| 8 items | Laravel BloodPDF | 3.07 ms | 0.28 ms |
| 8 items | Spatie with BloodPDF | 3.13 ms | 0.34 ms |
| 160 items | Laravel BloodPDF | 3.55 ms | 0.62 ms |
| 160 items | Spatie with BloodPDF | 3.60 ms | 0.68 ms |

On Linux and macOS, `main` can reuse a worker within a request or queue job. **Fresh worker** includes startup for the first PDF. **Reused worker** measures the next PDF after the worker rendered a different invoice.

[All 2,400 timings](benchmarks/native-facades.csv) · [Test setup and 16-invoice results](benchmarks/README.md)

<details>
<summary>Earlier comparison of 12 configurations with BloodPDF v2.4.0 (15 rounds)</summary>

In v2.4.0, median render time was **under 7 ms** for both invoice sizes with a fresh BloodPDF process. The PHP fallback produced identical PDFs.

| Package and driver | Time (8 items) | Size (8 items) | Time (160 items) | Size (160 items) |
| --- | ---: | ---: | ---: | ---: |
| Spatie with BloodPDF (Native) | 6.57 ms | 1.80 KiB | **5.99 ms** | **5.87 KiB** |
| Laravel BloodPDF (Native) | **6.39 ms** | 1.80 KiB | 6.76 ms | **5.87 KiB** |
| Laravel mPDF | 31.63 ms | 28.87 KiB | 145.16 ms | 35.58 KiB |
| Spatie with Dompdf | 14.98 ms | **1.74 KiB** | 148.20 ms | 7.44 KiB |
| Barryvdh Laravel Dompdf | 16.41 ms | **1.74 KiB** | 149.83 ms | 7.44 KiB |
| WeasyPrint (reused Python process) | 76.08 ms | 8.31 KiB | 190.32 ms | 15.44 KiB |
| Spatie with Chrome PHP | 286.20 ms | 49.67 KiB | 290.24 ms | 159.46 KiB |
| Laravel BloodPDF (PHP fallback) | 98.01 ms | 1.80 KiB | 352.08 ms | **5.87 KiB** |
| Barryvdh Laravel Snappy | 475.15 ms | 12.09 KiB | 486.66 ms | 20.48 KiB |
| Spatie with Browsershot | 561.77 ms | 49.68 KiB | 566.47 ms | 159.50 KiB |
| WeasyPrint CLI | 596.54 ms | 8.31 KiB | 699.22 ms | 15.44 KiB |
| pontedilana/php-weasyprint | 590.07 ms | 8.31 KiB | 702.68 ms | 15.44 KiB |

We rendered the same text-only invoices on one Apple M3 Max with PHP 8.4.28. The table shows medians from 15 exports per case, sorted by time for 160 items. Both Chrome drivers started a fresh browser per export. The WeasyPrint CLI and PHP wrapper started Python each time. Fonts and pagination varied.

[See all 360 measurements, sample PDFs and test setup](https://github.com/JoDeveloper/laravel-bloodpdf/blob/main/.github/comparison/README.md)

</details>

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
