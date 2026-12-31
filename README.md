# Laravel BloodPDF

Turn Laravel routes, Blade views or trusted HTML into searchable PDFs. The bundled Native engine works offline without Chrome or Node.js.

[Documentation](https://jodeveloper.github.io/laravel-bloodpdf/#install) · [Try the PDF demos](https://jodeveloper.github.io/laravel-bloodpdf/) · [Rendering reference](docs/rendering.md)

## Install

Use Laravel 12 or 13 with PHP 8.2 or later. Enable `proc_open` so PHP can start the renderer on Linux, macOS or Windows.

```sh
composer require jodeveloper/laravel-bloodpdf
```

## Sample PDFs

Select a preview to open the full A4 PDF. Composer includes all four Blade templates in `vendor/jodeveloper/laravel-bloodpdf/examples/gallery/`.

| Monthly report | Invoice | Sales dashboard |
| :---: | :---: | :---: |
| [<img src="docs/demos/report.png" width="245" alt="Trail report with a mountain illustration and a work table">](docs/demos/report.pdf) | [<img src="docs/demos/invoice.png" width="245" alt="Itemized invoice with a deposit and balance due">](docs/demos/invoice.pdf) | [<img src="docs/demos/dashboard.png" width="245" alt="Sales dashboard with line, bar and doughnut charts">](docs/demos/dashboard.pdf) |

See an [English and Arabic boarding pass](https://jodeveloper.github.io/laravel-bloodpdf/?demo=webfonts) rendered with `Pdf::route()` and WOFF2 fonts, or [run the demos in your app](docs/demos/README.md).

## Download your first invoice

Create `resources/views/invoice.blade.php`.

```blade
<h1>Invoice #{{ $number }}</h1>
<p>Total due: ${{ $total }}</p>
```

Add the PDF import and route to `routes/web.php`. Keep Laravel’s existing `Route` import.

```php
use JoDeveloper\LaravelPdf\Facades\Pdf;

Route::get('/invoice.pdf', function () {
    $pdf = Pdf::view('invoice', [
        'number' => 1001,
        'total' => '49.00',
    ]);

    return $pdf->download('invoice.pdf');
});
```

Open `/invoice.pdf` in your app. The downloaded invoice should show **#1001** and **$49.00**.

## Export an existing Laravel page

If `invoices.show` already displays an invoice, reuse its controller, access checks and Blade view in a separate download action.

```php
return Pdf::route('invoices.show', ['invoice' => $invoice])
    ->download('invoice.pdf');
```

You can also pass `Pdf::route(route('invoices.show', $invoice))`. Use a [named GET route](docs/rendering.md#export-a-laravel-route) in the same app that returns HTML.

**Keep your Blade page unchanged.** `Pdf::route()` includes local CSS, compiled Tailwind, images and [fonts with TrueType outlines](docs/rendering.md#automatic-route-assets), including WOFF2. If you use `@vite`, deploy the production build with your app.

**Using Google Fonts or a CDN?** Enable PHP cURL and list the HTTPS hosts you trust in `.env`. For example, Google Fonts uses two hosts.

```dotenv
BLOODPDF_REMOTE_ASSET_HOSTS=fonts.googleapis.com,fonts.gstatic.com
```

The same `Pdf::route()` call now includes [remote stylesheets, images and fonts](docs/rendering.md#remote-assets). Leave the list empty to stay offline.

## Common tasks

Use `$pdf` from the example above. Set the paper size before you save or download.

| Task | PHP |
| --- | --- |
| Preview in the browser | `return $pdf->inline('invoice.pdf');` |
| Save to disk | `$pdf->save(storage_path('app/invoice.pdf'));` |
| Get the PDF bytes | `$bytes = $pdf->output();` |
| Set a 100 × 50 mm label | `$pdf->paperSize('100mm 50mm')->precisePaperSize()->margin(4);` |

For `Pdf::view()` and `Pdf::html()`, embed images and compiled CSS yourself. These methods stay offline. Native does not run page scripts.

The [rendering guide](docs/rendering.md) covers page numbers, fonts, charts, Tailwind, Spatie, batch exports and upgrading from 1.x.

## Laravel PDF package comparison

We exported the same text-only invoice with 8 and 160 items. Each result is the median of 15 runs on an Apple M4 with PHP 8.4.29. Times include renderer startup. Both Chrome drivers started a fresh browser for each PDF.

| Package and driver | Time (8 items) | Size (8 items) | Time (160 items) | Size (160 items) | Requires |
| --- | ---: | ---: | ---: | ---: | --- |
| **Laravel BloodPDF** | **5.04 ms** | 1.80 KiB | **6.11 ms** | **5.87 KiB** | Bundled BloodPDF, `proc_open` |
| Barryvdh Laravel Dompdf | 25.74 ms | **1.74 KiB** | 334.04 ms | 7.44 KiB | DOM, mbstring |
| Laravel mPDF | 50.98 ms | 28.87 KiB | 299.90 ms | 35.58 KiB | GD, mbstring, writable temp directory |
| Barryvdh Laravel Snappy | 534.42 ms | 12.09 KiB | 594.26 ms | 20.48 KiB | wkhtmltopdf |
| Spatie with BloodPDF | 6.11 ms | 1.80 KiB | 6.38 ms | **5.87 KiB** | Laravel BloodPDF |
| Spatie with Dompdf | 23.10 ms | **1.74 KiB** | 384.52 ms | 7.44 KiB | Dompdf, DOM, mbstring |
| Spatie with Chrome PHP | 315.11 ms | 49.67 KiB | 337.52 ms | 159.46 KiB | Chrome or Chromium, sockets |
| Spatie with Browsershot | 687.62 ms | 49.68 KiB | 820.14 ms | 159.50 KiB | Chrome or Chromium, Node.js, Puppeteer |

BloodPDF was fastest in both tests. Dompdf’s short invoice was **58 bytes smaller**. On the long invoice, BloodPDF produced a **21% smaller PDF** than Dompdf. Font choices varied. Snappy ran under Rosetta and used four pages for the long invoice. The others used five.

[View all 240 measurements, 16 sample PDFs and reproduction steps](https://github.com/JoDeveloper/laravel-bloodpdf/blob/main/.github/comparison/README.md)
