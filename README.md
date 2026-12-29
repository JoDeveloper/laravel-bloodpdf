# Laravel BloodPDF

Render a Blade view, HTML string or trusted web page as a PDF. The package works on its own in Laravel 12 and 13. It also adds three drivers to Spatie Laravel PDF 2.14.

| Mode | Best for | Rendering | Trade-off |
| --- | --- | --- | --- |
| `native()` | Invoices and printable reports | BloodPDF CLI, selectable text, static CSS and inline SVG | No JavaScript or live URLs. CSS support depends on BloodPDF. |
| `browser()` | Reports with charts and modern CSS | Chromium with screen styles, backgrounds and selectable HTML text | Printing can reflow the layout and split pages. Canvas labels remain graphics. |
| `exact()` | Preserving a dashboard as it appears on screen | Chromium PNG embedded by BloodPDF as one lossless page | Image only. Text selection, links and pagination are unavailable. |

## Install from the source archive

Extract the `laravel-bloodpdf` folder into your Laravel application's `packages/` directory. Run these commands from the application root.

```sh
composer config repositories.bloodpdf path ./packages/laravel-bloodpdf
composer require 'jodeveloper/laravel-bloodpdf:@dev'
```

Use PHP 8.2 or later with a compatible Laravel release. Laravel discovers the provider automatically. Composer installs the Browsershot PHP library. Spatie Laravel PDF is optional.

### Set up the engines

**Native and Exact** need a BloodPDF executable. Set `BLOODPDF_BINARY` to an absolute path or put `bloodpdf` on the worker's PATH. The separate macOS arm64 archive contains the tested build for Apple silicon.

The native OKLCH and RGB changes are in [BloodPDF pull request 20](https://github.com/ilyasakin/bloodpdf/pull/20). The version string alone does not identify those changes. To reproduce the tested build on another supported platform, install [Blood 0.0.25](https://github.com/anomalyco/blood/releases/tag/v0.0.25) and a native linker, then build this revision.

```sh
git clone https://github.com/JoDeveloper/bloodpdf.git
cd bloodpdf
git checkout ea49e76cacf9232914ae1953f7a0394689a0c284
sh scripts/build.sh --release --cli-only
./dist/bloodpdf --version
```

**Browser and Exact** use Node.js, Puppeteer and Chromium. Use Node.js 22 or later and install Puppeteer in the Laravel project.

```sh
npm install puppeteer@24
```

Puppeteer normally downloads its own Chrome. If you use an installed Chromium browser, set `BLOODPDF_CHROME_PATH` to its executable. The web and queue workers need access to the same binaries, fonts and Node modules.

Optional configuration can be published with `php artisan vendor:publish --tag=bloodpdf-config`. See [config/bloodpdf.php](config/bloodpdf.php) for paths, native fonts and the two process timeouts in seconds. The default for HTML and views is `BLOODPDF_MODE=native`. URLs start in Browser mode.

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

### Charts and fonts

Only call `waitUntilReady()` on pages that signal completion. Set `window.pdfReady = true` in the chart's final animation callback, after asynchronous data and images have loaded. A custom condition such as `->waitUntilReady('window.reportReady === true', 15000)` uses milliseconds. The default is 30 seconds. A timeout raises a rendering error. Set the browser process timeout high enough for navigation and capture as well.

Both Chromium modes wait for loaded fonts. Use CSS `@font-face` with accessible URLs or embedded data. Browser printing enables backgrounds and screen media. For color-sensitive designs, use `print-color-adjust: exact` and `-webkit-print-color-adjust: exact` in the page CSS.

Native mode accepts local TrueType fonts through `->font('My Family', resource_path('fonts/Regular.ttf'))` or the published `fonts` array. Register the weights and scripts your document needs and use the same family in CSS. Embed styles and images in the HTML. Supply an SVG or image for charts.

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

Copy [examples/dashboard.blade.php](examples/dashboard.blade.php) to `resources/views/dashboard.blade.php`. It uses inline SVG in Native mode and draws the same six values on a JavaScript canvas in Browser and Exact modes. For the Arabic heading, configure an Arabic-capable font in the browser and native font list. The sample CSS uses Arial.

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

Run `composer install` and `composer test` inside the package directory. The portable tests cover the API, validation, responses, storage and Spatie driver bindings. Engine tests skip when their executables are unavailable.

For the full suite, install Puppeteer 24 and Poppler (`pdftoppm`), then export `BLOODPDF_BINARY`, `BLOODPDF_CHROME_PATH` and `BLOODPDF_NODE_MODULES_PATH` as absolute paths before running `vendor/bin/phpunit --display-skipped`. The pixel tests check OKLCH, a delayed canvas chart and every pixel in a 320 × 160 Exact export.

[MIT license](LICENSE)
