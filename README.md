# Laravel BloodPDF

Generate PDFs from Blade views, HTML or trusted URLs. Use the package on its own or [with Spatie Laravel PDF](#already-using-spatie-laravel-pdf).

## Why Laravel BloodPDF?

**Generate reports with CSS Grid, Flexbox and Apache ECharts on workers without Node.js or Chrome.** Native keeps text selectable and supports [literal `oklch()` colors](docs/rendering.md#native-colors). Pass [chart options](#native-charts) from Laravel to draw vector charts locally.

[See the chart report (PDF)](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.1.0/charts.pdf) · [View its Blade template](examples/charts.blade.php)

We gave three [Spatie Laravel PDF](https://spatie.be/docs/laravel-pdf/v2/introduction) drivers the same [Blade dashboard](examples/dashboard.blade.php), page size and fonts.

| Driver | PDF layout | Median time |
| --- | --- | ---: |
| **BloodPDF Native** | One page with all three cards in a row and the chart intact | **6.3 ms** |
| [DOMPDF](https://spatie.be/docs/laravel-pdf/v2/drivers/using-the-dompdf-driver) | Two pages with stacked cards and chart labels but no bars | 61.5 ms |
| [Browsershot](https://spatie.be/docs/browsershot/v4/introduction) | One page with all three cards in a row and the chart intact | 1,013 ms |

This benchmark used a static SVG, with no ECharts rendering time. We measured 15 local exports per driver after warm-up. Browsershot launched Chromium for each PDF. Your results will depend on your template and setup. [Compare the rendered pages and rerun the test](https://github.com/JoDeveloper/laravel-bloodpdf/blob/main/.github/comparison/README.md).

**Already using Spatie?** Keep your `Pdf` facade and add `->driver('bloodpdf')` only where you need it. If DOMPDF already handles your layout, you can skip the extra binary. For pages that run their own JavaScript, use Browsershot or our `browser()` mode.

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

## Choose a mode

| Mode | Use it for | What you get |
| --- | --- | --- |
| `native()` | Invoices and reports with SVG or ECharts | Selectable text without Node.js or Chrome. Page scripts stay off. |
| `browser()` | Multi-page reports with modern CSS and JavaScript charts | Browsershot prints the page with selectable HTML text. Paper size can change the layout. |
| `exact()` | Dashboards that shift or split when printed | A lossless Browsershot screenshot on a single PDF page sized to fit. Text isn't selectable and links aren't clickable. |

The Browser and Exact samples use a JavaScript canvas. For asynchronous charts, call `->waitUntilReady()` and set `window.pdfReady = true` after drawing the last frame.

[Original screen](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.0.1/reference.png) · [Native PDF](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.0.1/native.pdf) · [Browser PDF](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.0.1/browser.pdf) · [Exact PDF](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.0.1/exact.pdf)

On this 960 × 600 example, Exact matched all 576,000 screen pixels when rendered at 96 dpi in both MuPDF and Poppler. Fonts, viewport size and zoom can change results on other systems.

## Install

Requires PHP 8.2+ and Laravel 12 or 13.

```sh
composer require jodeveloper/laravel-bloodpdf
```

- **Native** needs the [BloodPDF CLI](https://github.com/ilyasakin/bloodpdf/releases) on your PATH or in `BLOODPDF_BINARY`.
- **Browser** needs Node.js, Puppeteer and Chromium. Run `npm install puppeteer@24` in your Laravel project.
- **Exact** needs both engines. It captures the full page by default. Add `->fullPage(false)` to capture only the viewport.

Only render [trusted HTML and URLs](docs/rendering.md#trusted-input).

## Native charts

With the BloodPDF CLI installed, run this once on each worker that renders charts.

```sh
php artisan bloodpdf:install-charts
```

The command downloads a helper for Linux or macOS (x64 and ARM64) or Windows (x64) and verifies its SHA-256 checksum. QuickJS runs Apache ECharts locally. PHP's DOM extension validates the SVG before Blade inserts it into the page.

Use the BloodPDF facade in Blade, including when Spatie generates the PDF.

```blade
{{ \JoDeveloper\LaravelPdf\Facades\Pdf::chart([
    'xAxis' => ['type' => 'category', 'data' => ['Jan', 'Feb', 'Mar']],
    'yAxis' => ['type' => 'value'],
    'series' => [['type' => 'bar', 'data' => [9, 14, 12]]],
], 480, 240) }}
```

Use trusted ECharts options for bar, line, pie and doughnut charts. Native does not execute page scripts or JavaScript callbacks. For existing Chart.js, ApexCharts or canvas pages, choose Browser or Exact.

[Platform requirements, manual installation and examples](docs/rendering.md#native-charts)

## Already using Spatie Laravel PDF?

Keep your Spatie facade and select `bloodpdf`, `bloodpdf-browser` or `bloodpdf-exact` per document. The integration supports Spatie Laravel PDF 2.x starting with 2.14.

```php
use Spatie\LaravelPdf\Facades\Pdf;

return Pdf::view('invoices.show', ['invoice' => $invoice])
    ->driver('bloodpdf')
    ->format('A4')
    ->download('invoice.pdf');
```

[Setup, fonts and examples](docs/rendering.md) · [Changelog](CHANGELOG.md) · [MIT license](LICENSE)
