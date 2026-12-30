# Laravel BloodPDF

Generate selectable, searchable PDFs from Blade or trusted HTML with CSS, SVG and the bundled BloodPDF engine. Native rendering runs from PHP and the prebuilt Blood executable included in the Composer package. It does not require Chromium, Node.js, npm, Python, Puppeteer or network access at render time.

[Compare render times, PDF sizes and dependencies](#laravel-pdf-package-comparison)

## Install

Use Laravel 12 or 13 and PHP 8.2+. PHP must allow `proc_open` to execute the bundled worker.

```sh
composer require jodeveloper/laravel-bloodpdf
```

## Download your first invoice

**1. Create `resources/views/invoice.blade.php`.**

```blade
<h1>Invoice #{{ $number }}</h1>
<p>Total due: ${{ $total }}</p>
```

**2. Add this route to `routes/web.php`.** If the file already imports `Route`, keep only one copy of that import.

```php
use Illuminate\Support\Facades\Route;
use JoDeveloper\LaravelPdf\Facades\Pdf;

Route::get('/invoice.pdf', function () {
    return Pdf::view('invoice', [
        'number' => 1001,
        'total' => '49.00',
    ])->download('invoice.pdf');
});
```

**3. Open `/invoice.pdf` in your app.** Your browser downloads a PDF showing invoice #1001 and a total of $49.00.

To preview the PDF in the browser, change `download()` to `inline()`.

## Add page numbers

To number pages, create `resources/views/footer.blade.php`.

```blade
<div style="font-size:12px;margin:auto">
    Page @pageNumber of @totalPages
</div>
```

In your route, call `footerView('footer')` before `download()`. The sample invoice now shows **Page 1 of 1**. For longer invoices, BloodPDF updates the page number and total automatically.

You can also [repeat a header, use plain HTML or add page numbers with Spatie](docs/rendering.md#headers-footers-and-page-numbers).

## Native rendering

BloodPDF is the only renderer. It preserves selectable text, clickable links and vector artwork. Headings create PDF bookmarks. Use [`->tagged()` and `->scale(0.9)`](docs/rendering.md#scale-and-document-structure) to include a structure tree and adjust the printed content size.

The bundled [BloodPDF 1.7.0](https://github.com/ilyasakin/bloodpdf/releases/tag/v1.7.0) engine supports [footnotes, running headers, cross-references and CSS bookmarks](docs/rendering.md#paged-media). See the [two-page Blade report](examples/paged-media.blade.php) for a complete example with native charts.

Use trusted HTML and embedded assets. BloodPDF never navigates to a URL or runs page scripts. Prepare dynamic values in PHP before rendering. [Upgrading from Browser or Exact](docs/rendering.md#upgrade-from-1x) requires changes to those exports.

## Print a shipping label

This prints a 100 × 50 mm label in Native mode, even if your stylesheet specifies A4.

```php
return Pdf::html('Order #1001')
    ->paperSize('100mm 50mm')
    ->preferCssPageSize(false)
    ->precisePaperSize()
    ->margin(4)
    ->download('label.pdf');
```

For 4 × 6 inch stock, use `->paperSize('4in 6in')`, `->paperSize('4in,6in')` or `->paperSize(4, 6, 'in')`. The optional `->precisePaperSize()` preserves fractional PDF points. For standard sheets, use `->format('A6')`. [See paper sizes and CSS priority](docs/rendering.md#paper-sizes).

## Print a short dashboard

Copy [dashboard.blade.php](examples/dashboard.blade.php) to `resources/views/dashboard.blade.php`. The view draws all six bars as inline SVG in Blade. [Register regular and bold fonts](docs/rendering.md#fonts) that cover the English and Arabic text.

```php
return Pdf::view('dashboard')
    ->paperSize('960px 600px')
    ->tagged()
    ->margin(0)
    ->download('dashboard.pdf');
```

## Draw a native chart

[`Pdf::chart()`](docs/rendering.md#native-charts) accepts Chart.js-style PHP arrays. The same Blood worker draws the chart as inline SVG. Enable PHP DOM for SVG validation.

```php
use JoDeveloper\LaravelPdf\Facades\Pdf;

$chart = Pdf::chart([
    'type' => 'bar',
    'data' => [
        'labels' => ['Jan', 'Feb', 'Mar'],
        'datasets' => [
            ['label' => 'Completed', 'data' => [9, 14, 12]],
        ],
    ],
], 480, 240);
```

Use `{{ $chart }}` in Blade. The [chart gallery](examples/chart-types.blade.php) shows all eight built-in Chart.js types rendered by Blood. It draws bar, line, pie, doughnut, scatter, bubble, radar and polar area charts. You can also mix bars and lines or use the [existing series format](examples/charts.blade.php).

The [advanced chart examples](examples/advanced-charts.blade.php) compare elapsed time with equally spaced dates and show logarithmic scales, two independent axes, stacked areas and stepped lines. See [supported settings and limits](docs/rendering.md#chart-scales-and-styling).

Use [gradients, patterns and two-color fills](docs/rendering.md#gradients-patterns-and-area-fills) in PHP arrays. [Register a PHP controller or date adapter](docs/rendering.md#php-chart-controllers-and-date-adapters) to draw a new chart type or use a local calendar. The [example report](examples/chart-extensions.blade.php) uses [these registrations](examples/chart-extensions.php).

The [ferry report](examples/chart-plugins.blade.php) shows [PNG and JPEG image patterns](docs/rendering.md#image-patterns), data labels and target annotations. Use [PHP plugin hooks](docs/rendering.md#chart-plugins) to change a chart or draw extra elements such as a doughnut total.

Both formats cover a [subset of static options](docs/rendering.md#native-charts). The worker has its own layout and styling defaults. It does not execute JavaScript callbacks, third-party JavaScript plugins or interactive effects.

## Add a logo

Native works offline. [Embed your logo](docs/rendering.md#native-images) as a data URI or inline SVG. If a logo has no size and fails to load, Native shows its `alt` text. Use `alt=""` to leave no gap. You can also listen for `NativeImageWarning` to catch missing images in an invoice batch.

## Tailwind CSS and CSS3

**Native renders compiled Tailwind CSS without a browser.** Use Flexbox, Grid, rounded corners, [container queries](docs/rendering.md#native-layout) and [modern colors](docs/rendering.md#native-colors) like `oklch()` and `color-mix()`.

To style the invoice with Tailwind, replace the Blade view above with this example and rebuild your Vite assets. Use your CSS entry point if it differs from `resources/css/app.css`.

```blade
<style>{!! Vite::content('resources/css/app.css') !!}</style>

<div class="flex justify-between rounded-lg p-4 text-white
            bg-linear-to-r from-blue-600 to-indigo-700 ring-2 ring-blue-800">
    <span>Invoice #{{ $number }}</span>
    <span>Total due: ${{ $total }}</span>
</div>
```

`Vite::content()` embeds your stylesheet in the PDF template. The example uses Tailwind v4 to draw a blue gradient and a ring around the invoice header.

Native also renders text shadows, gradient masks, balanced headings and vertical labels. [See which effects work](docs/rendering.md#native-css-effects).

Native supports [table rules and stacked labels](docs/rendering.md#native-layout). Text styled with `color: transparent` stays searchable in the PDF. Remove sensitive values from the Blade view before exporting.

## Already using Spatie Laravel PDF?

If you use `spatie/laravel-pdf:^2.14`, keep your Spatie facade and add `->driver('bloodpdf')` to an export.

```php
use Spatie\LaravelPdf\Facades\Pdf;

return Pdf::view('invoice', [
    'number' => 1001,
    'total' => '49.00',
])->driver('bloodpdf')
    ->download('invoice.pdf');
```

[See the Spatie Native driver](docs/rendering.md#use-spatie-laravel-pdf)

## Laravel PDF package comparison

We rendered the same Blade invoice with **8 items** and **160 items**. Laravel BloodPDF had the lowest median render time in both tests. Dompdf produced the smallest one-page PDF, **58 bytes smaller** than BloodPDF. On the longer invoice, BloodPDF produced a **21% smaller PDF** than Dompdf.

| Package and driver | Time (8 items) | PDF (8 items) | Time (160 items) | PDF (160 items) | Rendering requirements |
| --- | ---: | ---: | ---: | ---: | --- |
| **Laravel BloodPDF** | **5.04 ms** | 1.80 KiB | **6.11 ms** | **5.87 KiB** | Bundled Blood worker, PHP `proc_open` |
| [Barryvdh Laravel Dompdf](https://github.com/barryvdh/laravel-dompdf) | 25.74 ms | **1.74 KiB** | 334.04 ms | 7.44 KiB | PHP with DOM and mbstring |
| [Laravel mPDF](https://packagist.org/packages/carlos-meneses/laravel-mpdf) | 50.98 ms | 28.87 KiB | 299.90 ms | 35.58 KiB | PHP with GD and mbstring, writable temp directory |
| [Barryvdh Laravel Snappy](https://github.com/barryvdh/laravel-snappy) | 534.42 ms | 12.09 KiB | 594.26 ms | 20.48 KiB | External wkhtmltopdf executable |
| Spatie with [BloodPDF](#already-using-spatie-laravel-pdf) | 6.11 ms | 1.80 KiB | 6.38 ms | **5.87 KiB** | This package and its bundled worker |
| Spatie with [Dompdf](https://spatie.be/docs/laravel-pdf/v2/drivers/using-the-dompdf-driver) | 23.10 ms | **1.74 KiB** | 384.52 ms | 7.44 KiB | Dompdf, PHP DOM and mbstring |
| Spatie with [Chrome PHP](https://spatie.be/docs/laravel-pdf/v2/drivers/using-the-chrome-driver) | 315.11 ms | 49.67 KiB | 337.52 ms | 159.46 KiB | Chrome or Chromium, PHP sockets |
| Spatie with [Browsershot](https://spatie.be/docs/laravel-pdf/v2/requirements) | 687.62 ms | 49.68 KiB | 820.14 ms | 159.50 KiB | Chrome or Chromium, Node.js and Puppeteer |

Each value is the median of 15 single-PDF exports on an Apple M4 with PHP 8.4.29, Laravel 13.50.0 and BloodPDF 1.7.0. A KiB is 1,024 bytes. Timing includes process startup and excludes Laravel boot, Blade rendering and file storage. Both Chrome drivers started a fresh browser per PDF. Browser reuse or [native batching](benchmarks/README.md) can change the results.

All short invoices fit on one A4 page. Snappy ran under Rosetta and used four pages for the long invoice. The others used five. We checked every product, price and total. File size varies with font embedding, images and layout. BloodPDF and Dompdf used standard Helvetica for these text-only invoices.

**Check the results** in the [240 individual measurements](.github/comparison/invoice-results.csv) or [open the 16 first-round PDFs](.github/comparison/README.md#inspect-the-original-pdfs). Each saved file represents one export, so its size can differ from the median above.

Run `php .github/comparison/verify.php` from a source checkout to recalculate the table and check the files. [Verify a calculation by hand](.github/comparison/README.md#verify-the-numbers) · [Benchmark method and versions](.github/comparison/README.md#what-we-measured) · [Raw JSON](.github/comparison/invoice-results.json) · [Run the comparison](.github/comparison/README.md#reproduce-the-invoice-comparison)

## Supported systems

- **Linux** supports x64 and ARM64.
- **macOS** supports Apple Silicon and Intel from macOS 14.4.
- **Windows** supports x64 with the Microsoft Visual C++ runtime.

## Examples and guides

- [Render HTML and save a file](docs/rendering.md#use-the-standalone-facade)
- [Export a batch of invoices](docs/rendering.md#export-invoices-in-batches) · [View benchmark results](benchmarks/README.md)
- [Draw native charts](docs/rendering.md#native-charts) · [All eight types](examples/chart-types.blade.php) · [Stacked bar report](examples/chartjs.blade.php)
- [Set up fonts](docs/rendering.md#fonts) · [Change paper size and margins](docs/rendering.md#paper-sizes)
- [How automatic BloodPDF upgrades work](docs/upstream.md)

[Rendering guide](docs/rendering.md) · [Changelog](CHANGELOG.md) · [MIT license](LICENSE)
