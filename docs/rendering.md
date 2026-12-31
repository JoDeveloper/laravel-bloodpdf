# Rendering guide

[Back to Laravel BloodPDF](../README.md)

## Set up the engines

Composer requires PHP's `sockets` extension because the included Chromium driver uses it. Check with `php --ri sockets`. On Windows, use `php --ini` to find the active `php.ini` and enable `extension=sockets` before installing the package.

**Native and Exact** use the PDF engine bundled by Composer. The package includes the [editable engine](../engine/) and prebuilt workers for these systems.

| System | PDF and chart workers |
| --- | --- |
| Linux | x64 and ARM64 |
| macOS | Apple Silicon from 14.4, Intel from 14.4 (15 for charts) |
| Windows | x64 with the Microsoft Visual C++ runtime |

PHP must allow `proc_open`. The worker account needs permission to execute the files in `vendor/jodeveloper/laravel-bloodpdf/resources/bin`. Preserve executable bits when copying a deployment. Chart rendering also requires PHP DOM. Composer includes the binaries for all supported platforms. Rendering never downloads them.

**Upgrading from 1.1** Remove `BLOODPDF_BINARY` and `BLOODPDF_CHARTS_BINARY` from your environment to use the bundled builds. An older published config with the default `bloodpdf` value works as is. Refresh cached config and restart long-running queue workers. You can remove `php artisan bloodpdf:install-charts` from deployment scripts. It now checks the bundled chart helper offline.

For a custom build or a read-only deployment with a no-exec vendor directory, set those environment variables to absolute paths on an executable filesystem. Use trusted, application-controlled locations. See the [build instructions](../engine/README.md), [engine checksums](../resources/SHA256SUMS) and [chart checksums](../resources/charts/SHA256SUMS).

### Browser and Exact

Browser prints the page. Exact captures the screen and passes the screenshot to the bundled PDF engine. Both run Chromium locally through [Chrome PHP](https://github.com/chrome-php/chrome). Neither needs Node.js, npm or Puppeteer. Native never starts or downloads a browser.

Starting with v1.5.0, BloodPDF looks for a browser in this order.

1. An explicit executable path in `BLOODPDF_CHROME_PATH` or Chrome PHP's `CHROME_PATH`. Fix or remove an invalid path before retrying.
2. A local Chrome or Chromium installation detected by Chrome PHP.
3. A private copy of [Chrome Headless Shell](https://googlechromelabs.github.io/chrome-for-testing/) in `storage/framework/bloodpdf`. If it's missing, BloodPDF downloads it from Google and verifies the archive size and SHA-256 against the [pinned version and checksums](../resources/browser.json) before extraction.

| System | Private browser builds |
| --- | --- |
| Linux | x64 and ARM64 |
| macOS | Apple Silicon (ARM64) and Intel (x64) |
| Windows | x64 |

The first download needs PHP `zip`, write access to the cache and HTTPS access to `storage.googleapis.com` (101–126 MiB). Workers sharing a cache download each version once. The browser stays pinned until a package update changes the version. Keep the package up to date and prepare the new version when deploying updates.

PHP needs `proc_open`, permission to run the browser and access to the document's fonts. Minimal Linux images may need Chromium's shared libraries and sandbox support. Use embedded assets or absolute URLs in HTML and Blade. For relative asset paths, use [a Laravel route](#export-a-laravel-route) or open a public page with `Pdf::url()`.

#### Prepare the browser before deployment

To keep downloads out of web requests, run this on the target platform as the account that generates PDFs.

```sh
php artisan bloodpdf:prepare-browser
```

This command prepares the private copy even if a system browser is installed or automatic downloads are disabled. It prints the executable path. Point `BLOODPDF_CHROME_PATH` at that path to use the same version on every worker.

The download has its own 180-second timeout. On slow connections, raise `BLOODPDF_BROWSER_DOWNLOAD_TIMEOUT` in seconds and rerun the command. This leaves the page rendering timeout unchanged.

For offline workers, prepare the cache while online and keep it available at runtime. To prevent downloads during rendering, set the following in `.env`.

```dotenv
BLOODPDF_BROWSER_AUTO_DOWNLOAD=false
```

Set `BLOODPDF_BROWSER_CACHE` to an absolute path to move the cache. Keep it private, outside the web root and upload directories. Only trusted accounts should be able to modify the executable and its supporting files.

#### Use an existing browser

To choose a specific browser, set the full path to its executable in `.env`. For example, a Linux deployment might use this path.

```dotenv
BLOODPDF_CHROME_PATH=/usr/bin/chromium
```

### Configuration and upgrades

Older published config files still work. BloodPDF ignores `BLOODPDF_NODE_BINARY` and `BLOODPDF_NODE_MODULES_PATH`. When removing Puppeteer, clear any browser path pointing to its installation. Refresh cached config and restart queue workers. If your app uses Spatie's own Browsershot driver elsewhere, keep its dependencies or select a BloodPDF driver for those exports.

Optional configuration can be published with `php artisan vendor:publish --tag=bloodpdf-config`. See [config/bloodpdf.php](../config/bloodpdf.php) for paths, native fonts and process timeouts in seconds. The default for HTML, views and `Pdf::route()` is `BLOODPDF_MODE=native`. `Pdf::url()` starts in Browser mode.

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

### Export a Laravel route

Suppose `invoices.show` already displays an invoice at `/invoices/{invoice}`. Add a separate download endpoint in `routes/web.php`.

```php
use Illuminate\Support\Facades\Route;
use JoDeveloper\LaravelPdf\Facades\Pdf;

Route::get('/invoices/{invoice}/pdf', function (string $invoice) {
    return Pdf::route('invoices.show', ['invoice' => $invoice, 'print' => 1])
        ->format('A4')
        ->download('invoice.pdf');
})->middleware('auth');
```

Laravel passes the invoice to the existing page and adds `?print=1` to its query string. In the view, use `request()->boolean('print')` to hide navigation or buttons.

You can also pass a URL created by Laravel, including a signed URL. Include all parameters when building the URL.

```php
$page = route('invoices.show', ['invoice' => $invoice, 'print' => 1]);

return Pdf::route($page)->exact()->viewport(1440, 900)->inline('invoice.pdf');
```

- **Access checks.** BloodPDF runs the named GET route inside Laravel using the current user and active session. Its middleware and route bindings still run. Protect both endpoints and authorize access to the requested record. Choose the route in your code. Never pass a user-supplied URL or route name.
- **Page response.** Use a read-only page on the current scheme, host and port. It must return a nonempty HTML page with status 200. Redirects, error pages, JSON and file streams cannot be printed. Keep the download action separate to prevent recursion.
- **Styles and scripts.** Native uses the server-rendered HTML. Embed CSS and images for offline rendering. Browser and Exact resolve relative assets against the page URL and run JavaScript in a fresh browser without the user's cookies. Include private data in the HTML if scripts would otherwise need to sign in.

For a public page that needs a real browser navigation, use `Pdf::url(route('public.dashboard'))`. The web server must be reachable by Chromium.

### Headers, footers and page numbers

Native and Browser repeat a header or footer on every page. Native does this offline with the bundled renderer. Exact captures one image and rejects print templates.

Create `resources/views/pdf/header.blade.php` with your company name.

```blade
<div style="font-size: 12px; padding-left: 15mm">{{ $company }}</div>
```

Create `resources/views/pdf/footer.blade.php` with the page count.

```blade
<div style="font-size: 12px; width: 100%; text-align: center">
    Page @pageNumber of @totalPages
</div>
```

Pass the data each view needs. Leave enough space in the top and bottom margins for the templates.

```php
use JoDeveloper\LaravelPdf\Facades\Pdf;

return Pdf::view('invoice', ['number' => 1001, 'total' => '49.00'])
    ->native()
    ->margins(20, 15, 20, 15)
    ->headerView('pdf.header', ['company' => 'Acme'])
    ->footerView('pdf.footer')
    ->download('invoice.pdf');
```

With **Spatie Laravel PDF**, import `Spatie\LaravelPdf\Facades\Pdf` and replace `->native()` with `->driver('bloodpdf')`. The views and Blade directives stay the same.

For plain HTML, use `->headerHtml($html)` or `->footerHtml($html)`. This footer uses the same page markers.

```html
<div style="font-size: 12px; width: 100%; text-align: center">
    Page <span class="pageNumber"></span> of <span class="totalPages"></span>
</div>
```

Set a font size in each template. The header and footer share styles with each other and start at 1px. They do not inherit the invoice stylesheet. Native supports `position: fixed` and `position: absolute` in templates. Page markers only work inside the header and footer. Pass dates and URLs as view data.

If you set `BLOODPDF_BINARY` to an older worker, remove the override to use the renderer bundled with v1.8 or later.

### Export invoices in batches

Available since v1.3.0 on Linux, macOS and Windows. Use the bundled worker to render multiple PDFs in one process. Custom executables and older workers render one document at a time through the same API.

Pass HTML strings keyed by invoice ID to the standalone facade. Each result has the original key and its own PDF bytes. Use a lazy collection to keep a large export out of memory.

```php
use App\Models\Invoice;
use Illuminate\Support\Facades\Storage;
use JoDeveloper\LaravelPdf\Facades\Pdf;

$documents = Invoice::query()->lazyById()->mapWithKeys(fn ($invoice) => [
    $invoice->id => view('invoices.show', ['invoice' => $invoice])->render(),
]);

foreach (Pdf::nativeBatch($documents) as $id => $pdf) {
    Storage::disk('local')->put("invoices/{$id}.pdf", $pdf);
}
```

Use the optional second argument to pass one `JoDeveloper\LaravelPdf\RenderOptions` instance for the whole export. Native mode keeps page scripts off. Any calls to `Pdf::chart()` in a view still run separately.

To repeat the same footer across a batch, set `$options->footerHtml = view('pdf.footer')->render();` and pass `$options` to `Pdf::nativeBatch($documents, $options)`. Each PDF starts at page 1 and has its own total. Use `$options->headerHtml` for a shared header.

Each group shares a worker, configured fonts and one process timeout. A group contains up to 32 documents or 2 MiB of source HTML. A single document or a larger input runs on its own. The output buffer spills to temporary storage above 1 MiB. If a later document fails, files you already saved remain in place.

Consecutive documents with the same embedded stylesheets can share compiled CSS. This includes long tables from v1.6.1 onward. Keep the CSS in a shared Blade template and put invoice data in the markup. Changes to the stylesheets trigger a fresh compilation. Stylesheets with `@font-face` or container queries skip reuse. Each PDF has its own layout and font subsets.

For one invoice, keep using `Pdf::view(...)->native()`. See the [benchmark](../benchmarks/README.md) for timings and output checks.

### Native images

Native reads embedded images. It does not fetch URLs or open image paths. For a logo stored at `public/logo.png`, let Blade read the file and embed it in the HTML.

```blade
<img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('logo.png'))) }}"
     width="120" alt="Acme">
```

You can also put an inline SVG directly in the template. If an image is missing, Native respects the dimensions you set. With no explicit size, a missing image shows its `alt` text at the current line height. An empty `alt=""` takes no space. Omitting `alt` leaves a 16 × 16 px box.

To log missing images, register a listener in `AppServiceProvider`.

```php
use Illuminate\Support\Facades\Event;
use JoDeveloper\LaravelPdf\Events\NativeImageWarning;

public function boot(): void
{
    Event::listen(NativeImageWarning::class, static function (NativeImageWarning $warning): void {
        logger()->warning('A PDF image could not be rendered', [
            'reason' => $warning->reason,
            'document' => $warning->documentIndex,
        ]);
    });
}
```

The bundled worker reports each reason once per PDF. `image-unresolved` means an `<img>` source was missing, `background-unresolved` means a CSS background was missing, and `image-decode` means the engine could not read the image data. The worker omits source paths, URLs and image contents.

The event fires after the renderer returns a valid PDF. For `Pdf::nativeBatch()`, `documentKey` is the original key and `documentIndex` counts from zero across the whole batch. For a single PDF they are `null` and `0`. Without a listener the package writes no log entry.

### Native layout

The bundled engine supports Flexbox on `<body>`, container queries and escaped selectors in compiled CSS, such as `.w-1\/2` for `class="w-1/2"`. Embed the compiled stylesheet in your HTML. Native does not run Tailwind's browser script.

When you stack inline labels in a column Flexbox or single-column Grid, Native measures the widest label to size the column. This leaves room for neighboring invoice totals. For older HTML templates, `<table rules="rows">` adds lines between rows. Native also supports `cols`, `groups`, `all` and `none`.

Native keeps `color: transparent` text in the PDF text layer. Use this for searchable document references. Anyone who can open the PDF can extract those values, so omit confidential data from the HTML.

To start each invoice group on a new page, put each group in a separate `<tbody>` and use the rule below. The engine repeats the table header on the next page.

```css
tbody + tbody { break-before: page; }
```

From v1.8, you can also put `break-before: page` on the first `<tr>` of a new `<tbody>`, even if the row is empty. A break at the start of the table keeps the first row with its `<thead>` and avoids an empty first page.

### Native CSS effects

Native reads the CSS you embed in your Blade view. Compile Tailwind when you build your app. The PDF server needs neither Node.js nor Chrome.

| Style | What Native renders |
| --- | --- |
| Gradients and rings | Linear, radial and conic gradients, including Tailwind v4’s `in oklab` and `/srgb`. Registered length variables with a zero initial value work in `calc()` and ring shadows. |
| Masks and borders | Gradient alpha masks with add or intersect, and a gradient painted around the border with `border-image: linear-gradient(red, blue) 1`. Image slicing and bitmap masks are outside this support. |
| Shadows and blur | Multiple text shadows and an approximation of blurred text. The original text stays searchable. |
| Blending and backdrops | `background-blend-mode` combines background layers. Backdrop filters such as grayscale and blur work over simple opaque color panels. Use Browser for backdrops containing photos, text or complex artwork. |
| Headings and labels | `text-wrap: balance` balances short, space-separated headings up to six lines. `vertical-rl` and `vertical-lr` support basic block flow, logical sizes and sideways Latin labels. Complex vertical typesetting and upright CJK glyphs need a browser. |
| Transforms | `rotateX()`, `rotateY()` and `rotate3d()` project onto a flat page. Perspective and depth ordering need a browser. |

Native uses print media with a light theme, a fine pointer and no preference for reduced motion or increased contrast. Forced colors are off. Unknown media features do not match. You can still use a class to select a different theme in Blade.

The [visual tests](../engine/README.md#compare-native-with-chromium) compare specific examples with a Chromium print preview. Font metrics, blur and antialiasing can differ. Test your own invoice with the fonts you ship.

### Native colors

The bundled engine handles `oklch()`, `color-mix()` and relative colors in Native mode and Spatie's `bloodpdf` driver. You can use `oklch()` in embedded stylesheets, inline styles, CSS custom properties, gradients and inline SVG paints.

```css
:root { --brand: oklch(58% 0.19 35); }
.total { color: var(--brand); background: color-mix(in srgb, var(--brand) 10%, white); }
.muted { color: rgb(from #3b82f6 r g b / 0.5); }
```

If you set `BLOODPDF_BINARY` to an older external build, the PHP fallback converts literal `oklch()` colors to sRGB. Support for other color functions depends on that build.

### Native charts

The included chart helper runs Apache ECharts 6.0.0 in QuickJS. See the [helper source](https://github.com/JoDeveloper/laravel-bloodpdf/tree/v1.2.0/charts) and [third-party licenses](../resources/charts/licenses).

Enable PHP DOM for SVG validation. To add a bar chart to a Blade view, pass the data and the chart dimensions in pixels to `Pdf::chart()`.

```blade
{{ \JoDeveloper\LaravelPdf\Facades\Pdf::chart([
    'xAxis' => ['type' => 'category', 'data' => ['Jan', 'Feb', 'Mar']],
    'yAxis' => ['type' => 'value'],
    'series' => [['type' => 'bar', 'data' => [9, 14, 12]]],
], 480, 240) }}
```

For the [full chart report (PDF)](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.2.0/charts.pdf), copy [charts.blade.php](../examples/charts.blade.php) to `resources/views/charts.blade.php`. The sample uses Arial regular and bold. Register these fonts or change the font family in the CSS and ECharts options to one you have.

```php
use JoDeveloper\LaravelPdf\Facades\Pdf;

return Pdf::view('charts')->native()
    ->paperSize(1000, 600, 'px')->margin(0)
    ->download('charts.pdf');
```

The helper inserts inline SVG. In a Spatie application, use the same Blade call and select `->driver('bloodpdf')` on Spatie's PDF builder. Each chart runs in its own process.

- Pass trusted, JSON-compatible arrays. Use a non-empty `series` list with `bar`, `line` or `pie`. For a doughnut, set `'radius' => ['50%', '80%']` on a pie series.
- Width and height are integers from 1 to 4096 pixels. The JSON request is limited to 1 MiB. The default timeout is five seconds per chart, configurable with `BLOODPDF_CHARTS_TIMEOUT`.
- The helper produces static SVG. JavaScript callbacks, remote images, DOM access and page scripts are unsupported. Build the options in your app and validate incoming values. Never pass a raw request as the options array.
- Use Browser or Exact to capture an existing browser chart or a page that loads data asynchronously.

### Charts and fonts

Only call `waitUntilReady()` on pages that signal completion. Set `window.pdfReady = true` in the chart's final animation callback, after asynchronous data and images have loaded. A custom condition such as `->waitUntilReady('window.reportReady === true', 15000)` uses milliseconds. The default is 30 seconds. A timeout raises a rendering error. Set the browser process timeout high enough for navigation and capture as well.

Both Chromium modes wait for loaded fonts. Use CSS `@font-face` with accessible URLs or embedded data. Browser printing enables backgrounds and screen media. For color-sensitive designs, use `print-color-adjust: exact` and `-webkit-print-color-adjust: exact` in the page CSS.

Native mode accepts local TrueType fonts through `->font('My Family', resource_path('fonts/Regular.ttf'))` or the published `fonts` array. Register the weights and scripts your document needs and use the same family in CSS. Embed styles and images in the HTML. Use the chart helper above or supply an SVG or image.

### Paper and screen sizes

Native and Browser default to A4. Use `->format('Letter')` for a standard sheet or `->paperSize(100, 50, 'mm')` for a [shipping label](../README.md#print-a-shipping-label). Both modes support A0 through A6, Letter, Legal, Tabloid and Ledger. Sizes and margins accept `mm`, `cm`, `in` and `px`. Native needs at least one inch in each direction. Use `->landscape()` to rotate a portrait sheet and `->margins(10, 8, 10, 8)` for top, right, bottom and left margins.

If the template contains `@page { size: ... }`, choose which size to use with the standalone facade.

- `->preferCssPageSize()` uses the CSS size when present. This is the Native default.
- `->preferCssPageSize(false)` keeps the requested paper size. This is the Browser default. CSS can still affect orientation and margins.

For `Pdf::nativeBatch()`, set `$options->preferCssPageSize` on the shared `RenderOptions` object. The bundled worker accepts custom dimensions directly. If you use an older `BLOODPDF_BINARY`, leave the preference unset to keep the CSS fallback for custom sizes.

**Upgrading to v1.9.0** changes how Native rounds paper dimensions to follow Chromium's print settings. For example, the default A4 page moves from 595.28 × 841.89 to 595.92 × 841.92 PDF points. CSS sizes round differently from print options. Check page breaks on tightly packed templates. Exact keeps the original pixel dimensions at 96 dpi.

Since v1.8.1, Native rounds `margin()` and `margins()` down to whole PDF points like Chromium's print settings. For example, `->margin(15)` gives 42 pt on each side. CSS `@page` margins keep their fractional precision.

For short Browser exports, [match the paper size to the viewport](../README.md#print-a-short-dashboard). When the body overflows by up to 24 CSS pixels and Chromium produces an empty or plain white last page, Browser prints the same page range again without that final sheet. Paper dimensions stay the same. Content, links, explicit page breaks and unfamiliar PDF structures keep the last page. Specifying a page range, header or footer disables this check.

Exact uses a 1280 × 800 viewport and captures the full page by default. Use `viewport($width, $height)->fullPage(false)` for a fixed crop. The equivalent `paperSize($width, $height, 'px')` also works through Spatie. Use whole pixels, at least 96 × 96. Print formats, landscape and nonzero margins are rejected. Large pages require more memory and can exceed Chromium or PDF viewer limits.

A screenshot preserves the browser's output at capture time. Compare at 96 dpi with the same browser version, fonts, viewport and content. A desktop browser and the private browser can draw slightly different pixels. Zoom levels, PDF viewers and animations can also change what you see.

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
| `bloodpdf` | Native pages, paper size, orientation, margins, [headers, footers and page numbers](#headers-footers-and-page-numbers) |
| `bloodpdf-browser` | Browser printing, readiness, headers, footers, scaling, page ranges, tagging and outlines |
| `bloodpdf-exact` | Screenshot readiness and optional fixed pixel dimensions |

Existing Spatie defaults stay in place unless you set `LARAVEL_PDF_DRIVER` to one of these names. The drivers work with Spatie's named queued jobs. Use the package's browser configuration for these drivers. Spatie's built-in Browsershot callbacks and Lambda settings apply to its own Browsershot driver. Use the standalone facade for live URLs.

## Run the example

[Original screen](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.0.1/reference.png) · [Native PDF](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.0.1/native.pdf) · [Browser PDF](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.0.1/browser.pdf) · [Exact PDF](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.0.1/exact.pdf)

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

Browser and Exact execute page scripts and can reach services available to the worker. Use application-controlled HTML, routes, URLs, readiness expressions and asset locations. Restrict worker network access and keep Chromium sandboxing enabled. The browser starts a fresh session without the current user's cookies. For private data, render an authorized Blade view or [export a Laravel route](#export-a-laravel-route).

## Tests

From a Git checkout, run `composer install` and `composer test` inside the package directory. The portable tests cover the API, validation, responses, storage and Spatie driver bindings. Native tests run against this package’s own builds on supported platforms.

For the full suite, install Poppler (`pdftoppm` and `pdftotext`) and export `BLOODPDF_CHROME_PATH` with the path printed by `php artisan bloodpdf:prepare-browser` in your Laravel app or the absolute path of an installed Chrome or Chromium. Run `vendor/bin/phpunit --display-skipped`. The tests check colors, Flexbox, page breaks, ECharts in both Native drivers, a delayed canvas chart and every pixel in a 320 × 160 Exact export.

[MIT license](../LICENSE)
