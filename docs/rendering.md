# Rendering guide

[Back to Laravel BloodPDF](../README.md)

## Set up the engines

**Native and Exact** need the [BloodPDF CLI](https://github.com/ilyasakin/bloodpdf/releases). Set `BLOODPDF_BINARY` to an absolute path or put `bloodpdf` on the worker's PATH. We tested the unmodified 1.2.3 release.

**Browser and Exact** use Node.js, Puppeteer and Chromium. Use Node.js 22 or later and install Puppeteer in the Laravel project.

```sh
npm install puppeteer@24
```

Puppeteer normally downloads its own Chrome. If you use an installed Chromium browser, set `BLOODPDF_CHROME_PATH` to its executable. The web and queue workers need access to the same binaries, fonts and Node modules.

Optional configuration can be published with `php artisan vendor:publish --tag=bloodpdf-config`. See [config/bloodpdf.php](../config/bloodpdf.php) for paths, native fonts and process timeouts in seconds. The default for HTML and views is `BLOODPDF_MODE=native`. URLs start in Browser mode.

## Use the standalone facade

```php
use JoDeveloper\LaravelPdf\Facades\Pdf;

return Pdf::view('invoices.show', ['invoice' => $invoice])
    ->native()
    ->format('A4')
    ->margin(12)
    ->download('invoice.pdf');
```

```php
Pdf::view('reports.monthly', $data)
    ->browser()
    ->landscape()
    ->waitUntilReady()
    ->disk('local')
    ->save('reports/monthly.pdf');
```

```php
return Pdf::url(route('public.dashboard'))
    ->exact()
    ->viewport(1440, 900)
    ->fullPage(false)
    ->waitUntilReady()
    ->inline('dashboard.pdf');
```

Use `Pdf::html($html)` for a string, `->output()` for PDF bytes or `->save($path)` for a local file. Returning the document directly from a controller serves it inline. The builder is mutable. Clone a document before changing options if you need two variants.

### Native colors

Native converts literal `oklch()` colors to sRGB in PHP before sending the HTML to BloodPDF. This works automatically with the standalone API and Spatie's `bloodpdf` driver. You can use colors in embedded stylesheets, inline styles, CSS custom properties, gradients and inline SVG paints.

```css
:root { --brand: oklch(58% 0.19 35); }
.total { color: var(--brand); background: oklch(58% 0.19 35 / 10%); }
```

The converter clips out-of-range channels to sRGB and preserves opacity at 8-bit precision. Embed your CSS in the HTML. Use Browser or Exact for computed channels such as `oklch(var(--lightness) .19 35)`, `calc()` or relative colors.

### Native charts

Install the BloodPDF CLI as above and enable the PHP DOM extension. The optional chart helper bundles Apache ECharts 6.0.0 and QuickJS. Install it at deployment time on every machine that generates chart reports.

```sh
php artisan bloodpdf:install-charts
```

| Platform | Chart helper | BloodPDF CLI 1.2.3 prebuilt |
| --- | --- | --- |
| Linux | x64, ARM64 | x64, ARM64 |
| macOS | Apple Silicon, Intel | Apple Silicon |
| Windows | x64 | x64 |

Intel Mac users need a compatible BloodPDF CLI build. The command installs only the helper in `storage/app/bloodpdf/bin/bloodpdf-echarts` (with `.exe` on Windows). It checks SHA-256 against the manifest shipped in the Composer package, skips a matching installation and leaves the previous binary in place if verification fails. Rendering requires no downloads. Regular HTML and SVG reports need only the CLI.

For offline deployments, copy the matching [v1.1.0 binary](https://github.com/JoDeveloper/laravel-bloodpdf/releases/tag/v1.1.0) to an executable location on the worker. Verify its hash against [SHA256SUMS](../resources/charts/SHA256SUMS), give it execute permission on Unix, and set `BLOODPDF_CHARTS_BINARY` to its absolute path. Use an application-controlled path outside public uploads. To build from source, see the [build script](https://github.com/JoDeveloper/laravel-bloodpdf/blob/v1.1.0/charts/build.sh) and [third-party licenses](../resources/charts/licenses).

Copy [charts.blade.php](../examples/charts.blade.php) to `resources/views/charts.blade.php`. The sample uses Arial regular and bold. Register these fonts or change the font family in the CSS and ECharts options to one you have.

```php
use JoDeveloper\LaravelPdf\Facades\Pdf;

return Pdf::view('charts')->native()
    ->paperSize(1000, 600, 'px')->margin(0)
    ->download('charts.pdf');
```

In Blade, `{{ \JoDeveloper\LaravelPdf\Facades\Pdf::chart($option, 480, 240) }}` inserts inline SVG. In a Spatie application, use the same Blade call and select `->driver('bloodpdf')` on Spatie's PDF builder. Each chart runs in its own process.

- Pass trusted, JSON-compatible arrays. Use a non-empty `series` list with `bar`, `line` or `pie`. For a doughnut, set `'radius' => ['50%', '80%']` on a pie series.
- Width and height are integers from 1 to 4096 pixels. The JSON request is limited to 1 MiB. The default timeout is five seconds per chart, configurable with `BLOODPDF_CHARTS_TIMEOUT`.
- The helper produces static SVG. JavaScript callbacks, remote images, DOM access and page scripts are unsupported. Build the options in your app and validate incoming values. Never pass a raw request as the options array.
- Use Browser or Exact to capture an existing browser chart or a page that loads data asynchronously.

### Charts and fonts

Only call `waitUntilReady()` on pages that signal completion. Set `window.pdfReady = true` in the chart's final animation callback, after asynchronous data and images have loaded. A custom condition such as `->waitUntilReady('window.reportReady === true', 15000)` uses milliseconds. The default is 30 seconds. A timeout raises a rendering error. Set the browser process timeout high enough for navigation and capture as well.

Both Chromium modes wait for loaded fonts. Use CSS `@font-face` with accessible URLs or embedded data. Browser printing enables backgrounds and screen media. For color-sensitive designs, use `print-color-adjust: exact` and `-webkit-print-color-adjust: exact` in the page CSS.

Native mode accepts local TrueType fonts through `->font('My Family', resource_path('fonts/Regular.ttf'))` or the published `fonts` array. Register the weights and scripts your document needs and use the same family in CSS. Embed styles and images in the HTML. Use the chart helper above or supply an SVG or image.

### Paper and screen sizes

Native and Browser default to A4. Use `format('Letter')`, `landscape()`, `paperSize(210, 297, 'mm')` or `margins(10, 8, 10, 8)`. Sizes and margins accept `mm`, `cm`, `in` and `px`. Native supports A3, A4, A5, Letter and Legal. Custom native sizes use CSS `@page` and must be at least one inch in each direction. Avoid conflicting `@page` rules.

Exact uses a 1280 × 800 viewport and captures the full page by default. Use `viewport($width, $height)->fullPage(false)` for a fixed crop. The equivalent `paperSize($width, $height, 'px')` also works through Spatie. Use whole pixels, at least 96 × 96. Print formats, landscape and nonzero margins are rejected. Large pages require more memory and can exceed Chromium or PDF viewer limits.

A screenshot preserves the browser's output at capture time. Compare at 96 dpi with the same browser, fonts, viewport and content. Different machines, zoom levels, PDF viewers and animations can change what you see.

## Use Spatie Laravel PDF

In an application that uses `spatie/laravel-pdf:^2.14`, keep the Spatie facade and select a driver per document. Install the optional package with `composer require 'spatie/laravel-pdf:^2.14'` if needed.

```php
use Spatie\LaravelPdf\Facades\Pdf;

Pdf::view('reports.monthly', $data)
    ->driver('bloodpdf-browser')
    ->waitUntilReady()
    ->format('A4')
    ->save(storage_path('app/monthly.pdf'));
```

| Spatie driver | Options |
| --- | --- |
| `bloodpdf` | Native pages, paper size, orientation and margins |
| `bloodpdf-browser` | Browser printing, readiness, headers, footers, scaling, page ranges, tagging and outlines |
| `bloodpdf-exact` | Screenshot readiness and optional fixed pixel dimensions |

Existing Spatie defaults stay in place unless you set `LARAVEL_PDF_DRIVER` to one of these names. The drivers work with Spatie's named queued jobs. Use the package's browser configuration for these drivers. Spatie's built-in Browsershot callbacks and Lambda settings apply to its own Browsershot driver. Use the standalone facade for live URLs.

## Run the example

Copy [examples/dashboard.blade.php](../examples/dashboard.blade.php) to `resources/views/dashboard.blade.php`. It uses inline SVG in Native mode and draws the same six values on a JavaScript canvas in Browser and Exact modes. For the Arabic heading, configure an Arabic-capable font in the browser and native font list. The sample CSS uses Arial.

```php
use JoDeveloper\LaravelPdf\Facades\Pdf;

Pdf::view('dashboard', ['staticChart' => true])
    ->native()->paperSize(960, 600, 'px')->margin(0)
    ->save(storage_path('app/native.pdf'));

$report = Pdf::view('dashboard')
    ->viewport(960, 600)->paperSize(960, 600, 'px')->margin(0)
    ->waitUntilReady();

$report->browser()->save(storage_path('app/browser.pdf'));
$report->exact()->save(storage_path('app/exact.pdf'));
```

## Trusted input

Browser and Exact execute page scripts and can reach services available to the worker. Use application-controlled HTML, URLs, readiness expressions and asset locations. Avoid accepting raw URLs from requests. Restrict worker network access and keep Chromium sandboxing enabled. The browser starts a fresh session without the current user's cookies. For private data, render an authorized Blade view or use a short-lived signed URL.

## Tests

From a Git checkout, run `composer install` and `composer test` inside the package directory. The portable tests cover the API, validation, responses, storage and Spatie driver bindings. Engine tests skip when their executables are unavailable.

For the full suite, install Puppeteer 24 and Poppler (`pdftoppm`), then export `BLOODPDF_BINARY`, `BLOODPDF_CHARTS_BINARY`, `BLOODPDF_CHROME_PATH` and `BLOODPDF_NODE_MODULES_PATH` as absolute paths before running `vendor/bin/phpunit --display-skipped`. The pixel tests check OKLCH, an ECharts doughnut in both Native drivers, a delayed canvas chart and every pixel in a 320 × 160 Exact export.

[MIT license](../LICENSE)
