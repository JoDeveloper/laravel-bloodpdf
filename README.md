# Laravel BloodPDF

Generate searchable PDFs from Laravel routes, Blade views or HTML. The engine runs offline without Chrome, Node.js or Puppeteer.

**[Try the live playground](https://jodeveloper.github.io/laravel-bloodpdf/playground/)** · [PDF demos](https://jodeveloper.github.io/laravel-bloodpdf/) · [Documentation](https://jodeveloper.github.io/laravel-bloodpdf/#install)

## Why Laravel BloodPDF?

- **Reuse an existing page.** `Pdf::route()` runs the route’s middleware and includes compiled Tailwind CSS, images and supported WOFF2 fonts. Remote assets require an explicit list of trusted hosts.
- **Build reports and invoices.** Add SVG charts, page numbers, headers and footers. Use server-rendered HTML for content that depends on JavaScript.
- **Keep Spatie Laravel PDF.** Select the [BloodPDF driver](https://jodeveloper.github.io/laravel-bloodpdf/#spatie) to use the same engine with Spatie’s facade.

## Laravel PDF package comparison

We rendered the same text-only invoices with 12 configurations on an Apple M4 running PHP 8.4.29. Each value is the median of **300 rounds**. The table is sorted by render time for 160 items.

| Package and driver | Time (8 items) | Size (8 items) | Time (160 items) | Size (160 items) |
| --- | ---: | ---: | ---: | ---: |
| Laravel BloodPDF (Native) | 4.71 ms | 1.80 KiB | **5.22 ms** | **5.87 KiB** |
| Spatie with BloodPDF (Native) | **4.67 ms** | 1.80 KiB | 5.34 ms | **5.87 KiB** |
| Laravel mPDF | 39.67 ms | 28.87 KiB | 202.60 ms | 35.58 KiB |
| Spatie with Dompdf | 19.15 ms | **1.74 KiB** | 229.06 ms | 7.44 KiB |
| Barryvdh Laravel Dompdf | 22.81 ms | **1.74 KiB** | 232.80 ms | 7.44 KiB |
| WeasyPrint (reused Python process) | 105.74 ms | 8.40 KiB | 258.79 ms | 15.54 KiB |
| Spatie with Chrome PHP | 268.49 ms | 49.91 KiB | 278.17 ms | 159.71 KiB |
| Laravel BloodPDF (PHP fallback) | 121.99 ms | 1.80 KiB | 456.95 ms | **5.87 KiB** |
| Barryvdh Laravel Snappy | 442.13 ms | 12.18 KiB | 469.87 ms | 20.57 KiB |
| Spatie with Browsershot | 587.07 ms | 49.92 KiB | 597.66 ms | 159.75 KiB |
| pontedilana/php-weasyprint | 653.89 ms | 8.40 KiB | 800.10 ms | 15.54 KiB |
| WeasyPrint CLI | 657.13 ms | 8.40 KiB | 808.99 ms | 15.54 KiB |

Both native BloodPDF configurations started a fresh process per export. Their PDFs matched the PHP fallback byte for byte. Both Chrome drivers launched a fresh browser. The WeasyPrint CLI and PHP wrapper started Python each time, while the Python worker stayed running. Fonts and page breaks varied by engine.

**Current PHP fallback timings:** the PHP fallback row above was recorded before the [direct table renderer](benchmarks/README.md#short-php-tables). Since then an 8-item invoice renders in **0.90 ms** and a 160-item invoice in **5.66 ms** on the same machine, with identical PDF bytes and a 14 MiB peak PHP allocation.

[See all 7,200 measurements, sample PDFs and test setup](https://github.com/JoDeveloper/laravel-bloodpdf/blob/main/.github/comparison/README.md)

## Fresh and reused workers

This separate test enabled worker reuse for Laravel BloodPDF and Spatie’s BloodPDF driver. Each value is the median of **300 rounds** on the same Mac. All four cases produced identical PDFs for each invoice.

| Invoice | Package and driver | Fresh worker | Reused worker |
| ---: | --- | ---: | ---: |
| 8 items | Laravel BloodPDF | 3.07 ms | 0.28 ms |
| 8 items | Spatie with BloodPDF | 3.13 ms | 0.34 ms |
| 160 items | Laravel BloodPDF | 3.55 ms | 0.62 ms |
| 160 items | Spatie with BloodPDF | 3.60 ms | 0.68 ms |

On Linux and macOS, Laravel BloodPDF can [reuse a worker](docs/rendering.md#repeated-exports) within a request or queue job. **Fresh worker** includes startup for the first PDF and leaves the process running. **Reused worker** measures the next PDF after the worker rendered a different invoice.

[All 2,400 timings](benchmarks/native-facades.csv) · [Test setup and 16-invoice results](benchmarks/README.md)

## Install

Laravel 12 or 13 · 64-bit PHP 8.2+ · [Supported systems](https://jodeveloper.github.io/laravel-bloodpdf/#install)

**Shared hosting works too.** When `proc_open` is disabled or the bundled files lack execute permission, BloodPDF runs in PHP, including charts and WOFF2 fonts. Simple A4 tables with 1–2,048 rows render [directly in PHP](docs/rendering.md#regular-php-tables): an 8-item invoice takes about 1 ms and peaks at 14 MiB. [Shared hosting setup](https://jodeveloper.github.io/laravel-bloodpdf/#permissions).

For PHP invoice batches where only fixed-width numbers change, [`Pdf::preparedBatch()`](docs/rendering.md#prepared-php-batches) reuses a verified layout. Documents that differ in text or layout render normally.

```sh
composer require jodeveloper/laravel-bloodpdf
```

**Upgrading from v2.4 or earlier?** The [rendering limits](docs/rendering.md) introduced in v2.5.0 cap each PDF at 16 MiB. Split larger reports into separate PDFs and resize images that exceed the decoder budget.

Export an existing [invoice route](https://jodeveloper.github.io/laravel-bloodpdf/#route) from a separate download action.

```php
use JoDeveloper\LaravelPdf\Facades\Pdf;

return Pdf::route('invoices.show', ['invoice' => $invoice])
    ->download('invoice.pdf');
```
