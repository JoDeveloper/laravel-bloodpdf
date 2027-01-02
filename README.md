# Laravel BloodPDF

Turn Laravel routes, Blade views or HTML into real PDFs with selectable, searchable text — using a bundled engine that runs offline, without Chrome, Node.js or Puppeteer.

[![Latest Version on Packagist](https://img.shields.io/packagist/v/jodeveloper/laravel-bloodpdf.svg?style=flat-square)](https://packagist.org/packages/jodeveloper/laravel-bloodpdf)
[![Tests](https://github.com/JoDeveloper/laravel-bloodpdf/actions/workflows/tests.yml/badge.svg)](https://github.com/JoDeveloper/laravel-bloodpdf/actions/workflows/tests.yml)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777bb3.svg?style=flat-square)](composer.json)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=flat-square)](LICENSE)

**[Try the live playground](https://jodeveloper.github.io/laravel-bloodpdf/playground/)** · [PDF demos](https://jodeveloper.github.io/laravel-bloodpdf/) · [Documentation](https://jodeveloper.github.io/laravel-bloodpdf/#install) · [Rendering guide](docs/rendering.md) · [Benchmarks](benchmarks/README.md)

## Features

- **Routes, Blade views or HTML.** `Pdf::route()` prints an existing Laravel GET route, `Pdf::view()` a Blade view and `Pdf::html()` an HTML string. Route exports run the route's middleware and inline local stylesheets (including compiled Tailwind CSS), images and supported WOFF2 fonts.
- **Bundled native engine.** Prebuilt BloodPDF workers for Linux, macOS and Windows. No Chrome, Node.js, Puppeteer or network connection is needed.
- **Charts without JavaScript.** `Pdf::chart()` turns Chart.js and ECharts-style PHP arrays into vector SVG. Page scripts are never run.
- **Reports that look like reports.** Headers, footers and page numbers, custom paper sizes and margins, tagged PDFs, heading bookmarks, `oklch()` and `color-mix()` colors, [paged media](docs/rendering.md#paged-media) and Flexbox layouts.
- **Standards and e-invoices.** Write PDF/A-2, PDF/A-3 and PDF/UA-1 files, set document metadata, and attach Factur-X, ZUGFeRD or XRechnung XML with `->attach()`. See [standards, metadata and attachments](docs/rendering.md#pdf-standards-metadata-and-attachments).
- **Typed paper options.** Use `PaperFormat`, `PaperUnit` and `PdfStandard` enums plus a `PaperSize` value object for standard sheets, custom stock, margins and PDF profiles. Existing strings and numbers keep working.
- **Batches and worker reuse.** Render many documents with `Pdf::nativeBatch()` or `Pdf::preparedBatch()`. On Linux and macOS a worker is reused within a request or queue job.
- **Spatie Laravel PDF driver.** Use the same engine through `spatie/laravel-pdf` ^2.14 with the `bloodpdf` driver.

## Requirements and installation

### Requirements

- PHP 8.2 or later (64-bit) and Laravel 12 or 13.
- Linux x64/ARM64, macOS 14.4+ (Apple Silicon or Intel) or Windows x64 for the bundled native worker. On other systems BloodPDF uses its [PHP renderer](docs/rendering.md#set-up-the-native-engine).
- Optional: `ext-curl` for [remote route assets](docs/rendering.md#remote-assets) and `ext-dom` to validate chart SVG.
- Optional: `spatie/laravel-pdf` ^2.14 for the [Spatie driver](#using-it-as-a-spatie-laravel-pdf-driver).

### Install

```sh
composer require jodeveloper/laravel-bloodpdf
```

Laravel discovers `JoDeveloper\LaravelPdf\PdfServiceProvider` automatically. To publish the optional configuration file:

```sh
php artisan vendor:publish --tag=bloodpdf-config
```

## Quick start

### Render an existing route

If `invoices.show` is a named GET route that returns an HTML page, add a separate download endpoint:

```php
use Illuminate\Support\Facades\Route;
use JoDeveloper\LaravelPdf\Enums\PaperFormat;
use JoDeveloper\LaravelPdf\Facades\Pdf;

Route::get('/invoices/{invoice}/pdf', function (string $invoice) {
    return Pdf::route('invoices.show', ['invoice' => $invoice, 'print' => 1])
        ->format(PaperFormat::A4)
        ->download('invoice.pdf');
})->middleware('auth');
```

`Pdf::route()` runs the page's middleware and route bindings with the current user and session, then embeds local assets in a copy of the HTML. Use `request()->boolean('print')` in the view to hide navigation. Protect the download endpoint and authorize the record like any other route.

### Render a Blade view

```php
use JoDeveloper\LaravelPdf\Enums\PaperFormat;
use JoDeveloper\LaravelPdf\Facades\Pdf;

return Pdf::view('invoices.show', ['invoice' => $invoice])
    ->format(PaperFormat::A4)
    ->margin(12)
    ->footerView('pdf.footer')
    ->download('invoice.pdf');
```

`resources/views/pdf/footer.blade.php`:

```blade
<div style="font-size: 12px; width: 100%; text-align: center">
    Page @pageNumber of @totalPages
</div>
```

### Render HTML

```php
use JoDeveloper\LaravelPdf\Enums\PaperFormat;
use JoDeveloper\LaravelPdf\Facades\Pdf;

$pdf = Pdf::html('<h1>Invoice #1001</h1><p>Total: 49.00 USD</p>')
    ->format(PaperFormat::A4)
    ->margin(12)
    ->output();
```

Use `->output()` for the PDF bytes, `->save($path)` or `->disk('local')->save($path)` to store a file, or `->download()` and `->inline()` to return a response. Existing `->native()` calls keep working. Copy a full template from the [demo Blade files](examples/gallery), or read the [rendering guide](docs/rendering.md) for headers, fonts, charts, paper sizes and more.

Set a PDF standard and typed margins on the same document:

```php
use JoDeveloper\LaravelPdf\Enums\PaperFormat;
use JoDeveloper\LaravelPdf\Enums\PaperUnit;
use JoDeveloper\LaravelPdf\Enums\PdfStandard;
use JoDeveloper\LaravelPdf\Facades\Pdf;

return Pdf::view('invoices.show', ['invoice' => $invoice])
    ->format(PaperFormat::A4)
    ->pdfStandard(PdfStandard::PdfA3b)
    ->margins(12, 12, 12, 12, PaperUnit::Millimeter)
    ->download('invoice.pdf');
```

Use `PaperSize::mm(100, 50)` for custom stock and `->paperSize(PaperFormat::A4)` as a shortcut for standard sheets. See [paper sizes](docs/rendering.md#paper-sizes).

## Using it as a Spatie Laravel PDF driver

With `spatie/laravel-pdf` ^2.14 installed, select the `bloodpdf` driver:

```php
use Spatie\LaravelPdf\Enums\Format;
use Spatie\LaravelPdf\Facades\Pdf;

Pdf::view('reports.monthly')
    ->driver('bloodpdf')
    ->format(Format::A4)
    ->save('monthly.pdf');
```

Set `LARAVEL_PDF_DRIVER=bloodpdf` (or `'driver' => 'bloodpdf'` in `config/laravel-pdf.php`) to make it the default. The driver supports Spatie's paper sizes, orientation, margins, headers, footers, page numbers, scale and tagging. It rejects page ranges and JavaScript readiness. Use the standalone `JoDeveloper\LaravelPdf\Facades\Pdf` facade for string paper sizes and `->precisePaperSize()`.

## Performance

Medians of 300 rounds on an Apple M4 with PHP 8.4.29 and Laravel 13.50.0; times cover the PDF call after Blade renders the [comparison invoice](.github/comparison/invoice.blade.php).

| Invoice | Native, fresh process | Native, reused worker | PHP fallback |
| ---: | ---: | ---: | ---: |
| 8 items | 3.20 ms | 0.29 ms | 1.05 ms |
| 160 items | 3.73 ms | 0.62 ms | 6.62 ms |

**Native, fresh process** starts a worker for every export. **Native, reused worker** measures the second export in the same Laravel scope on Linux or macOS. **PHP fallback** forces the in-process PHP renderer (`BLOODPDF_RUNTIME=php`), which renders simple A4 tables directly.

See [benchmarks](benchmarks/README.md) for methodology, the 12-package comparison, PDF sizes and memory figures. In the [12-package comparison](benchmarks/README.md#laravel-pdf-package-comparison), the PHP fallback is fastest for 8 items (1.19 ms), the native modes lead for 160 items (4.93–5.02 ms) and the PHP fallback takes 6.89 ms, against 202.60 ms for the next package.

## Shared hosting and PHP fallback

When `proc_open` is disabled or the bundled worker lacks execute permission, BloodPDF automatically uses its in-process PHP renderer. Set `BLOODPDF_RUNTIME=php` in `.env` to force it, then refresh cached configuration and restart long-running queue workers.

- Needs 64-bit PHP 8.2+ only — no WebAssembly extension, FFI, Node.js or Chrome.
- Simple A4 tables with 1–2,048 rows render directly in PHP without loading the general engine: an 8-item invoice takes about 1 ms and peaks at 16 MiB. See [regular PHP tables](docs/rendering.md#regular-php-tables).
- Charts (enable PHP DOM for SVG validation) and WOFF2 fonts work in PHP too.
- Allow 128 MiB PHP memory for other simple PDFs and 256 MiB for larger reports with charts or embedded fonts. Enable OPcache for repeated exports and test your largest document.

[Shared hosting setup](https://jodeveloper.github.io/laravel-bloodpdf/#permissions) · [PHP renderer details](docs/rendering.md#set-up-the-native-engine)

## Upgrading, testing, contributing and license

### Upgrading

See the [changelog](CHANGELOG.md) and the [upgrade guide](docs/rendering.md#upgrade-from-1x). Laravel BloodPDF 2.0 removed the Browser and Exact renderers; existing `->native()` calls still work. Each PDF is capped at 16 MiB.

### Testing

```sh
composer install
composer test
```

The test suite covers the API, validation, responses, storage, native and PHP rendering, CSS effects, text extraction, page templates, charts and the Spatie driver. Run `composer format` to format with Pint. Maintainers can [rebuild the native workers](engine/README.md) and the [PHP renderer](.github/php-engine/README.md).

### Contributing

Issues and pull requests are welcome. Run `composer test` and `composer format` before opening a pull request.

### License

[MIT](LICENSE) © JoDeveloper
