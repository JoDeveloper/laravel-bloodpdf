# Laravel BloodPDF

Generate PDFs from Blade views, HTML or trusted URLs. Use it on its own or [with Spatie Laravel PDF](#already-using-spatie-laravel-pdf). **No mode requires Node.js, npm or Puppeteer.**

## Why Laravel BloodPDF?

**One Composer install gives you a PDF engine and vector charts.** Export Blade reports with Grid, Flexbox, [`oklch()` and `color-mix()`](docs/rendering.md#native-colors) and [Apache ECharts](#native-charts). Text stays selectable. Native runs offline without a separate BloodPDF installation, Node.js or Chrome.

**New in [v1.6.0](CHANGELOG.md#v160)** — Native keeps cards in a row when `<body>` is the flex container. It also handles container queries, escaped utility classes like `w-1/2` and page breaks between invoice groups. We build the renderer from the [source in this package](engine/).

[See the chart report (PDF)](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.2.0/charts.pdf) · [View its Blade template](examples/charts.blade.php)

We gave three [Spatie Laravel PDF](https://spatie.be/docs/laravel-pdf/v2/introduction) drivers the same [Blade dashboard](examples/dashboard.blade.php), page size and fonts.

| Driver | PDF layout | Median time |
| --- | --- | ---: |
| **BloodPDF Native** | One page with all three cards in a row and the chart intact | **6.3 ms** |
| [DOMPDF](https://spatie.be/docs/laravel-pdf/v2/drivers/using-the-dompdf-driver) | Two pages with stacked cards and chart labels but no bars | 61.5 ms |
| [Browsershot](https://spatie.be/docs/browsershot/v4/introduction) | One page with all three cards in a row and the chart intact | 1,013 ms |

We ran this comparison on v1.0.1 with a static SVG. These timings exclude ECharts rendering. We measured 15 local exports per driver after warm-up. Browsershot launched Chromium for each PDF. Your results will depend on your template and setup. [Compare the rendered pages and rerun the test](https://github.com/JoDeveloper/laravel-bloodpdf/blob/main/.github/comparison/README.md).

**Already using Spatie?** Keep your `Pdf` facade. Use `->driver('bloodpdf')` for offline reports or `->driver('bloodpdf-browser')` for pages that run JavaScript.

## Try Native

After [installation](#install), copy the [example dashboard](examples/dashboard.blade.php) to `resources/views/dashboard.blade.php`.

```php
use JoDeveloper\LaravelPdf\Facades\Pdf;

return Pdf::view('dashboard', ['staticChart' => true])
    ->native()
    ->paperSize(960, 600, 'px')
    ->margin(0)
    ->download('dashboard.pdf');
```

The example uses an SVG chart in Native mode. [Register an Arabic font](docs/rendering.md#charts-and-fonts) for the bilingual heading.

**Exporting many invoices?** [`Pdf::nativeBatch()`](docs/rendering.md#export-invoices-in-batches) reuses the worker, fonts and matching stylesheets for up to 32 separate PDFs. In our [v1.6.0 macOS benchmark](benchmarks/README.md), 32 short Blade invoices took 17 ms in a batch versus 194 ms individually. Every PDF matched its individual export byte for byte.

## Choose a mode

| Mode | Use it for | What you get |
| --- | --- | --- |
| `native()` | Invoices and reports with SVG or ECharts | Selectable text without Node.js or Chrome. Page scripts stay off. |
| `browser()` | Multi-page reports with modern CSS and JavaScript charts | Chromium prints the page with selectable HTML text. Paper size can change the layout. |
| `exact()` | Dashboards that shift or split when printed | A lossless Chromium screenshot on a single PDF page sized to fit. Text isn't selectable and links aren't clickable. |

The Browser and Exact samples use a JavaScript canvas. For asynchronous charts, call `->waitUntilReady()` and set `window.pdfReady = true` after drawing the last frame.

[Original screen](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.0.1/reference.png) · [Native PDF](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.0.1/native.pdf) · [Browser PDF](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.0.1/browser.pdf) · [Exact PDF](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.0.1/exact.pdf)

On this 960 × 600 example, Exact matched all 576,000 screen pixels when rendered at 96 dpi in both MuPDF and Poppler. Fonts, viewport size and zoom can change results on other systems.

## Install

Requires PHP 8.2+ with the [sockets extension](docs/rendering.md#set-up-the-engines) and Laravel 12 or 13.

```sh
composer require "jodeveloper/laravel-bloodpdf:^1.6"
```

Only render [trusted HTML and URLs](docs/rendering.md#trusted-input).

### Native

Composer includes the PDF engine. You can generate PDFs offline without installing a browser.

| Operating system | Supported processors | Requirements |
| --- | --- | --- |
| Linux | x64 and ARM64 | No extra software |
| macOS | Apple Silicon (ARM64) and Intel (x64) | macOS 14.4 or later. ECharts on Intel requires macOS 15 or later. |
| Windows | x64 | Microsoft Visual C++ runtime |

On all three systems, PHP needs [permission to run the bundled engine](docs/rendering.md#set-up-the-engines) through `proc_open`.

### Browser

Browser runs your page's JavaScript and prints a PDF with selectable text.

**You don't need to install Chrome.** BloodPDF uses [Chrome or Chromium](docs/rendering.md#use-an-existing-browser) if it finds one. Otherwise, it downloads and verifies a private copy of [Chrome Headless Shell](https://googlechromelabs.github.io/chrome-for-testing/) on first use. Browser and Exact share that copy.

The download needs PHP `zip` and internet access (101–126 MiB). Linux also needs the browser's shared libraries. To avoid a download during the first request, run this once during deployment.

```sh
php artisan bloodpdf:prepare-browser
```

[Browser setup and offline use](docs/rendering.md#browser-and-exact)

### Exact

Exact uses the [same browser](#browser) to take a screenshot. The [bundled PDF engine](#native) saves it as one PDF page. There is no extra setup. Text in the screenshot isn't selectable.

- `->exact()` captures the entire page, including content you would scroll to see.
- `->exact()->viewport(1280, 800)->fullPage(false)` captures only the first 1280 × 800 pixels.

## Native charts

Pass ECharts options to the BloodPDF facade in Blade, even when Spatie generates the PDF. The included QuickJS helper draws the chart locally. Enable PHP DOM for SVG validation.

```blade
{{ \JoDeveloper\LaravelPdf\Facades\Pdf::chart([
    'xAxis' => ['type' => 'category', 'data' => ['Jan', 'Feb', 'Mar']],
    'yAxis' => ['type' => 'value'],
    'series' => [['type' => 'bar', 'data' => [9, 14, 12]]],
], 480, 240) }}
```

Use trusted ECharts options for bar, line, pie and doughnut charts. Native does not execute page scripts or JavaScript callbacks. For existing Chart.js, ApexCharts or canvas pages, choose Browser or Exact.

[Chart options and examples](docs/rendering.md#native-charts)

## Already using Spatie Laravel PDF?

Keep your Spatie facade and select `bloodpdf`, `bloodpdf-browser` or `bloodpdf-exact` per document. Set `LARAVEL_PDF_DRIVER=bloodpdf` to use Native by default. Spatie's own Browsershot driver has separate requirements. The integration supports Spatie Laravel PDF 2.x starting with 2.14.

```php
use Spatie\LaravelPdf\Facades\Pdf;

return Pdf::view('invoices.show', ['invoice' => $invoice])
    ->driver('bloodpdf')
    ->format('A4')
    ->download('invoice.pdf');
```

[Setup, fonts and examples](docs/rendering.md) · [Changelog](CHANGELOG.md) · [MIT license](LICENSE)
