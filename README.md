# Laravel BloodPDF

Generate PDFs from Blade, HTML or an [existing Laravel page](#export-an-existing-laravel-page) with your own CSS or [Tailwind CSS](#tailwind-css-and-css3). Composer installs the PDF engine, so you can export invoices offline with selectable text, repeating headers and [page numbers](#add-page-numbers). All three modes work without Node.js, npm or Puppeteer.

Need to run JavaScript or capture a dashboard? [Choose a mode](#choose-a-mode). Already using Spatie? [Keep your existing facade](#already-using-spatie-laravel-pdf).

## Install

Use Laravel 12 or 13 and PHP 8.2+ with [`sockets` enabled](docs/rendering.md#set-up-the-engines). PHP must allow `proc_open` to start the renderer.

```sh
composer require "jodeveloper/laravel-bloodpdf:^1.10"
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

## Export an existing Laravel page

Already have an `invoices.show` route? Reuse its controller, access checks and Blade view. In a separate download action, pass the route name and parameters.

```php
return Pdf::route('invoices.show', ['invoice' => $invoice])
    ->download('invoice.pdf');
```

If you already have a URL from Laravel’s `route()` helper, pass it directly.

```php
return Pdf::route(route('invoices.show', $invoice))
    ->browser()
    ->inline('invoice.pdf');
```

Use a [named GET route](docs/rendering.md#export-a-laravel-route) in the same app that returns HTML. Native renders the page on the server. Add `->browser()` for JavaScript or `->exact()` for a snapshot.

## Add page numbers

To number pages without Chrome, create `resources/views/footer.blade.php`.

```blade
<div style="font-size:12px;margin:auto">
    Page @pageNumber of @totalPages
</div>
```

In your route, call `footerView('footer')` before `download()`. The sample invoice now shows **Page 1 of 1**. For longer invoices, BloodPDF updates the page number and total automatically.

You can also [repeat a header, use plain HTML or add page numbers with Spatie](docs/rendering.md#headers-footers-and-page-numbers).

## Choose a mode

Blade, HTML and Laravel routes use Native by default. To switch modes, add `->browser()` or `->exact()` before `->download()`.

- **Native** for invoices and reports with embedded CSS and SVG. Works offline and keeps page scripts off.
- **Browser** for pages with JavaScript, including Chart.js and ApexCharts. Prints selectable HTML text and can split content across pages.
- **Exact** for dashboards that change when printed. Captures the full page as one image. You can't select text or click links.

**Browser and Exact** use an installed Chrome or Chromium. If neither is available, BloodPDF downloads a private browser on first use. The download needs internet access and PHP `zip`. [Prepare it during deployment](docs/rendering.md#prepare-the-browser-before-deployment) to avoid a delay on the first request.

Use only [trusted HTML and URLs](docs/rendering.md#trusted-input). For charts that load data after the page opens, [wait for the chart to finish](docs/rendering.md#charts-and-fonts).

## Print a shipping label

This prints a 100 × 50 mm label in Native mode, even if your stylesheet specifies A4.

```php
return Pdf::html('Order #1001')
    ->paperSize(100, 50, 'mm')
    ->preferCssPageSize(false)
    ->margin(4)
    ->download('label.pdf');
```

For standard paper, use `->format('A6')`. Native and Browser support A0 through A6, Letter, Legal, Tabloid and Ledger. [See how CSS and paper sizes interact](docs/rendering.md#paper-and-screen-sizes).

## Print a short dashboard

For an 800 × 260 pixel dashboard, match the Browser viewport to the paper size. If a little extra padding creates a [blank last page](docs/rendering.md#paper-and-screen-sizes), Browser removes it without resizing the chart.

```php
return Pdf::view('dashboard')->browser()
    ->viewport(800, 260)
    ->paperSize(800, 260, 'px')
    ->margin(0)
    ->download('dashboard.pdf');
```

## Add a logo

Native works offline. [Embed your logo](docs/rendering.md#native-images) as a data URI or inline SVG. If a logo has no size and fails to load, Native shows its `alt` text. Use `alt=""` to leave no gap. You can also listen for `NativeImageWarning` to catch missing images in an invoice batch.

## Tailwind CSS and CSS3

**Native renders compiled Tailwind CSS without Chrome.** Use Flexbox, Grid, rounded corners, [container queries](docs/rendering.md#native-layout) and [modern colors](docs/rendering.md#native-colors) like `oklch()` and `color-mix()`.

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

For Tailwind's browser script, complex backdrops or 3D perspective, use `->browser()` for selectable text or `->exact()` for a screenshot.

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

[See all three Spatie drivers](docs/rendering.md#use-spatie-laravel-pdf)

In our [dashboard comparison](https://github.com/JoDeveloper/laravel-bloodpdf/blob/v1.10.0/.github/comparison/README.md), Native and Browsershot both kept the cards and chart on one page. Native did it without starting a browser. DOMPDF split the cards across two pages and omitted the bars.

## Supported systems

- **Linux** supports x64 and ARM64. Browser and Exact may need [Chromium libraries](docs/rendering.md#browser-and-exact).
- **macOS** supports Apple Silicon and Intel from macOS 14.4. Native charts on Intel require macOS 15 or later.
- **Windows** supports x64 with the Microsoft Visual C++ runtime.

## Examples and guides

- [Render HTML, save a file or export a URL](docs/rendering.md#use-the-standalone-facade)
- [Export a batch of invoices](docs/rendering.md#export-invoices-in-batches) · [View benchmark results](benchmarks/README.md)
- [Draw charts without a browser](docs/rendering.md#native-charts) · [Download the sample PDF](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.2.0/charts.pdf)
- [Render a dashboard in all three modes](docs/rendering.md#run-the-example)
- [Set up fonts](docs/rendering.md#charts-and-fonts) · [Change paper size and margins](docs/rendering.md#paper-and-screen-sizes)
- [How we review new BloodPDF releases](docs/upstream.md)

[Rendering guide](docs/rendering.md) · [Changelog](CHANGELOG.md) · [MIT license](LICENSE)
