# Rendering guide

[Quick start](https://jodeveloper.github.io/laravel-bloodpdf/#install) · [PDF demos](https://jodeveloper.github.io/laravel-bloodpdf/) · [Back to Laravel BloodPDF](../README.md)

For working examples, [render a report, invoice, sales dashboard or bilingual boarding pass](demos/README.md).

## Set up the Native engine

On a supported platform, Composer installs a prebuilt BloodPDF executable. PHP runs it with `proc_open`, sending HTML through standard input and reading the PDF from standard output. If process functions are disabled or the bundled executable is missing or lacks execute permission, BloodPDF automatically uses its in-process PHP renderer. Both renderers work offline.

[Check the PHP permissions and choose a renderer](https://jodeveloper.github.io/laravel-bloodpdf/#permissions) if you need to configure the host. Check the PHP runtime serving the request or queue job, which can use a different `php.ini` from the terminal.

| System | BloodPDF worker |
| --- | --- |
| Linux | x64 and ARM64 |
| macOS | Apple Silicon and Intel from macOS 14.4 |
| Windows | x64 with the Microsoft Visual C++ runtime |

For executable mode, preserve execute permissions for the worker in `vendor/jodeveloper/laravel-bloodpdf/resources/bin` and the [WOFF2 decoder](../engine/woff2/README.md) in `resources/woff2/bin`. Composer includes both for every supported platform. WOFF2 fonts can also use the in-process PHP decoder when the bundled decoder is missing or lacks execute permission.

`Pdf::chart()` accepts supported Chart.js and ECharts-style PHP arrays and returns SVG. It never runs JavaScript. The in-process renderer supports these chart configurations too. Enable PHP DOM to validate returned SVG.

Each PDF is limited to **16 MiB**, including documents in a batch. An oversized render raises `RenderException` and discards the affected worker response. Split a large report into separate documents or reduce its image sizes. These limits also apply when using a custom executable through Laravel.

Inline data URLs in the body, header and footer share a 16 MiB encoded budget. On route exports, inline images also count toward the asset budget below, including every inline candidate in `srcset`.

The bundled engine limits a PNG’s inflated scanlines and decoded color and alpha planes to 8 MiB combined. The same limit applies to BMP color and alpha planes and to GIF palette indices and decoded planes. The engine retains up to 16 MiB of image data per document, including backgrounds and templates. An image that exceeds the decoder budget is skipped and can trigger an [image warning](#native-images). Resize large images before embedding them.

Set `BLOODPDF_RUNTIME=php` to force the in-process renderer. This is useful on shared hosting and `noexec` mounts. We translate the engine from WebAssembly to PHP at build time. You need 64-bit PHP 8.2 or later. There is no runtime dependency on `proc_open`, FFI or a WebAssembly extension. Refresh cached configuration and restart long-running queue workers after switching. PHP OPcache improves repeated requests. Supported A4 tables render [without the general engine](#regular-php-tables) and peak around 16 MiB. Allow 128 MiB PHP memory for other simple PDFs and 256 MiB for larger reports with charts or embedded fonts. Each translated module has a separate 64 MiB linear memory limit. PHP also needs memory for Laravel, compiled code and your data. Test large exports against both limits.

Publish optional settings with `php artisan vendor:publish --tag=bloodpdf-config`. Set `BLOODPDF_BINARY` only for a compatible custom executable and use a trusted absolute path. An absolute path to the bundled executable keeps worker reuse and batches. The existing `php artisan bloodpdf:install-charts` command now verifies the bundled worker against its [checksum](../resources/SHA256SUMS) offline. See the [build guide](../engine/README.md).

## Upgrade from 1.x

Laravel BloodPDF 2.0 removes Browser and Exact. Existing `->native()` calls still work. If your app used a browser renderer or JavaScript charts, update those exports before deploying.

- Replace `Pdf::url()` with `Pdf::view()` or `Pdf::html()`. Load data in PHP, embed images and styles, and render charts as SVG.
- Remove `->browser()`, `->exact()`, viewport and readiness calls. Set the target sheet with `->paperSize()` and check page breaks in the PDF. There is no screenshot or page-range API.
- In Spatie, replace `bloodpdf-browser` and `bloodpdf-exact` with `bloodpdf`. Finish queued jobs using old driver names before upgrading.
- Remove the old mode and browser settings from published configuration, including `BLOODPDF_MODE`. Remove the browser preparation command from deployments. Refresh cached configuration and restart queue workers.
- Remove `BLOODPDF_CHARTS_BINARY`. Test any custom ECharts options against the [native chart settings](#native-charts) before deploying. Existing `series` examples still work, but arbitrary ECharts options no longer pass through to a JavaScript library.

To move an existing installation to the stable 2.x series, run the following command and test your PDFs before deploying.

```sh
composer require "jodeveloper/laravel-bloodpdf:^2.0"
```

## Use the standalone facade

```php
use JoDeveloper\LaravelPdf\Facades\Pdf;

return Pdf::view('invoices.show')
    ->native()
    ->format('A4')
    ->margin(12)
    ->download('invoice.pdf');
```

Use `Pdf::html($html)` for an HTML string or `Pdf::view($view, $data)` for a Blade view. Get bytes with `->output()`, save with `->save($path)` or `->disk('local')->save($path)`, or return `->download()` or `->inline()` from a controller. Clone the document before changing options if you need two variants.

The Native renderer accepts trusted HTML and local, embedded assets. It does not navigate to URLs, fetch remote assets or execute page scripts. Chart.js and ECharts JavaScript are not evaluated. Pass chart options as PHP arrays to `Pdf::chart()` instead.

## Export a Laravel route

If `invoices.show` displays an invoice at `/invoices/{invoice}`, add a separate download endpoint in `routes/web.php`.

```php
use Illuminate\Support\Facades\Route;
use JoDeveloper\LaravelPdf\Facades\Pdf;

Route::get('/invoices/{invoice}/pdf', function (string $invoice) {
    return Pdf::route('invoices.show', ['invoice' => $invoice, 'print' => 1])
        ->format('A4')
        ->download('invoice.pdf');
})->middleware('auth');
```

Laravel passes the invoice to the existing page and adds `?print=1` to its query string. Use `request()->boolean('print')` in the view to hide navigation or buttons.

You can also pass a URL generated by Laravel, including a signed URL. Include all parameters when building the URL.

```php
$page = route('invoices.show', ['invoice' => $invoice, 'print' => 1]);

return Pdf::route($page)->inline('invoice.pdf');
```

- **Access checks.** Laravel runs the page’s middleware and route bindings with the current user and active session. Protect both endpoints and authorize access to the requested record. Choose the route in your code. Never pass a user-supplied URL or route name.
- **Page response.** Use a read-only, named GET route on the current scheme, host and port. It must return a nonempty HTML page with status 200. Redirects, error pages, JSON and file streams cannot be printed.
- **Rendering.** Laravel renders the page and BloodPDF embeds assets in a copy of the HTML. Include the data you want to print in the server response. Native does not run page scripts.

### Automatic route assets

Keep your existing Blade page, `@vite` directives and `asset()` calls. Only the PDF copy changes. For Tailwind, deploy the compiled CSS and Vite manifest with the app. If the Vite development server is running, the export uses the latest local build when available. Rebuild after changing styles or entry points.

| On the page | What the PDF uses |
| --- | --- |
| Stylesheets | `<link rel="stylesheet">` files, including CSS emitted for a Vite JavaScript entry. Relative `@import` and `url()` paths resolve from each stylesheet. |
| Images | PNG, JPEG, GIF, BMP and SVG files in `<img>` and CSS backgrounds. PHP GD can also convert WebP and AVIF images up to 4,194,304 pixels when the relevant codec is available. |
| Fonts | `@font-face` sources in TTF, OTF, WOFF or WOFF2 with TrueType outlines. The bundled decoder converts WOFF2 files and base64 WOFF2 data URLs automatically. |

BloodPDF looks for files under `public/` and Laravel’s standard `public/storage` link to `storage/app/public` first. This also works for URLs under your configured `ASSET_URL`. Local files and embedded fonts work offline.

Use a static font for each weight and style you need. WOFF2 collections and fonts with CFF outlines are unsupported. If a font is missing or cannot be decoded, Native can use a later supported source or a [registered TrueType font](#fonts). Missing images may leave gaps. Native [CSS support](#native-css-effects) still applies.

Each export has a 16 MiB asset budget, including repeated references and base64 expansion. It can load up to 128 linked stylesheets with 16 levels of imports and attempt up to 64 WOFF2 conversions. Exceeding these limits raises `RenderException`.

The PHP decoder skips WOFF2 files larger than 2 MiB compressed or decoded. Add a TrueType source next in your CSS for larger fonts. A local font registered with `->font()` can be up to 12 MiB in PHP mode.

Decoded WOFF2 fonts are cached in memory for the current PHP process, up to 16 fonts or 4 MiB in total. Repeated exports or batch documents reuse them without decoding again.

### Remote assets

To include remote files, enable PHP cURL and set `BLOODPDF_REMOTE_ASSET_HOSTS` once in `.env`. For a page using Google Fonts and a logo from your own CDN, replace `cdn.example.com` with your CDN hostname.

```dotenv
BLOODPDF_REMOTE_ASSET_HOSTS=fonts.googleapis.com,fonts.gstatic.com,cdn.example.com
```

Refresh Laravel’s configuration cache if you use it. Keep the same Blade view and `Pdf::route()` call. PHP fetches the allowed files before handing the HTML to the offline worker. Leave the setting empty to disable downloads. It has no effect on `Pdf::view()` or `Pdf::html()`.

- List exact hostnames, including any hosts used by redirects, imported CSS and font files. For Google Fonts, `fonts.googleapis.com` serves the CSS and `fonts.gstatic.com` serves the fonts.
- Use public HTTPS URLs on port 443. The downloader skips the application host, private network addresses and URLs with embedded credentials. It does not forward the visitor’s cookies or authorization headers. Only allow hosts you trust with the requested paths and query strings.
- A missing file, failed request or unsupported response can cause a missing style, image or font. Serve CSS as `text/css` and use the matching image or font content type.
- Downloads share a 16 MiB limit and a budget of 32 requests per export, including redirects. Each file can follow up to three redirects. The downloader allows up to five seconds per transfer within a 15-second budget. System DNS resolution can take longer.
- Files from the same host reuse one HTTPS connection within an export, so only the first file pays for a new TCP and TLS handshake.
- Independent files referenced by the page or its downloaded stylesheets are fetched in parallel. The same host allow-list, address checks, redirect validation and budgets apply.

## Headers, footers and page numbers

The bundled worker repeats a header or footer on every page.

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

## Paged media

Use CSS inside the document when each chapter needs a different header, footnotes or references to other pages. The bundled [BloodPDF 1.8.2](https://github.com/ilyasakin/bloodpdf/releases/tag/v1.8.2) engine resolves these during pagination. The [Blade report](../examples/paged-media.blade.php) combines these features with native charts. Copy the example into `resources/views/paged-media.blade.php` and call `Pdf::view('paged-media')->tagged()->download('report.pdf')`.

```html
<style>
  @page {
    margin: 48pt;
    @top-left { content: string(chapter); }
    @bottom-right { content: counter(page) " / " counter(pages); }
    @footnote { border-top: 1px solid #ccc; padding-top: 6px; }
  }
  h1 { string-set: chapter content(); bookmark-level: 1; }
  .note { float: footnote; font-size: 9pt; }
  .toc::before { content: target-text(attr(href)) " "; }
  .toc::after { content: leader(dotted) " " target-counter(attr(href), page); }
</style>
<body>
  <a class="toc" href="#results"></a>
  <h1 id="results" style="break-before: page">Results</h1>
  <p>Sales grew by 9%<span class="note">Compared with the same quarter last year.</span>.</p>
</body>
```

| Goal | CSS |
| --- | --- |
| Put notes at the foot of the page | Use `float: footnote`, `footnote-display`, `footnote-policy`, `::footnote-call` and `::footnote-marker`. Set the note area's `max-height` in `@footnote`. Use `@page { counter-reset: footnote; }` to restart numbering. Tagged PDFs mark notes with the Note role. |
| Repeat styled HTML | Set `position: running(header)` on an element and `content: element(header)` in a page margin box. Use `first`, `start`, `last` or `first-except` as the second argument to `element()` or `string()`. |
| Repeat a chapter title | Use `string-set` with `content()`, `content(before)`, `content(after)` or `content(first-letter)`. Retrieve the name with `string()`. |
| Generate a table of contents | Link to an element ID. Use `target-text()`, `target-counter()`, `target-counters()` and `leader()` to show titles, counters and page numbers. Put counter resets on an explicit ancestor such as `<body>`. |
| Customize the PDF outline | Set `bookmark-level` from 1 to 64, or `none` to suppress an entry. Set `bookmark-label` and `bookmark-state: open` or `closed`. |
| Select numbered pages | Use `@page :nth(2)`, `@page :nth(2n+1)` or a sequence within a named group, such as `@page :nth(1 of chapter)`. |

Footnotes, running elements and target references can require the entire document in memory, including long tables. Cross-references can require multiple layout passes. The package makes this choice separately for each document in a batch.

## PDF standards, metadata and attachments

Set an ISO profile for archival or accessible PDFs. `pdfStandard()` accepts a `PdfStandard` enum case or `pdfa-2b`, `pdfa-2u`, `pdfa-2a`, `pdfa-3b`, `pdfa-3u`, `pdfa-3a`, `pdfua-1` or `none`. PDF/A-3 with a Factur-X, ZUGFeRD or XRechnung XML attachment produces an electronic invoice.

```php
use JoDeveloper\LaravelPdf\Enums\PdfStandard;

$facturx = file_get_contents(storage_path('invoices/2026-017.xml'));

return Pdf::view('invoices.show', ['invoice' => $invoice])
    ->format('A4')
    ->margin(12)
    ->pdfStandard(PdfStandard::PdfA3b)
    ->lang('de-DE')
    ->title('Invoice 2026-017')
    ->author('Harbour Joinery')
    ->creationDate($invoice->created_at)
    ->attach($facturx, 'factur-x.xml', 'text/xml', 'alternative', 'Factur-X invoice')
    ->save('invoices/2026-017.pdf');
```

| Method | Effect |
| --- | --- |
| `pdfStandard($standard)` | Writes PDF/A-2b/2u/2a, PDF/A-3b/3u/3a or PDF/UA-1 from a `PdfStandard` enum or string. `pdfa-2a`, `pdfa-3a` and `pdfua-1` also write the tagged structure tree. |
| `lang($tag)` | BCP-47 document language, such as `en` or `de-DE`. |
| `title($text)`, `author($text)` | Document information and XMP metadata. They override the HTML `<title>` and `<meta name="author">`. |
| `creationDate($date)` | ISO-8601 string or `DateTimeInterface`. Date objects are converted to UTC. |
| `attach($bytes, $name, $mime, $relationship, $description)` | Embeds a file in the `/EmbeddedFiles` name tree and `/AF` entry. Relationships: `data`, `source`, `alternative`, `supplement` or `unspecified`. |

- PDF/A requires embedded fonts. Register a TrueType font per weight and style with `->font()` or `@font-face`; Standard 14 fonts are not embedded.
- PDF/UA-1 and tagged PDF/A expect a document title, a language (`lang()` or `<html lang="...">`) and `alt` text on non-decorative images.
- Attachments require PDF/A-3. Under PDF/A-2 the engine skips them.
- Set `creationDate()` for real records. Without it, the engine uses a fixed timestamp so identical inputs produce identical bytes.
- These options apply to every document in a batch. A document can hold up to 256 attachments and 16 MiB of attachment data.
- Both the native worker and the [PHP renderer](#set-up-the-native-engine) write the same standard, metadata and attachments. Custom binaries set through `BLOODPDF_BINARY` must be v1.8.2 or newer to understand the new flags.

## Repeated exports

On Linux and macOS, the first PDF in a Laravel request or queue job starts the bundled worker. Later calls with the same print settings, templates and unchanged font files can use it again. This works with both `Pdf::html()` and the Spatie BloodPDF driver. The worker renders each document from its own HTML. It never caches completed PDFs.

Laravel releases the worker at the end of the scope. It also restarts after 32 documents, before the combined HTML would exceed 2 MiB, or when print settings, templates, attachments, a font file or the layout mode change. Set `BLOODPDF_REUSE_WORKER=false` to start a new process for each individual export.

Windows, custom binaries other than the bundled executable and documents over 2 MiB use separate processes for individual exports. Headers, footers, attachments, registered fonts and full-layout documents such as footnotes, running elements and target references share the worker instead. The PHP fallback continues to run in process.

## Export invoices in batches

The same batch API works with the bundled executable and the PHP renderer.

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

Use the optional second argument to pass one `JoDeveloper\LaravelPdf\RenderOptions` instance for the whole export. Each call to `Pdf::chart()` in a view still runs separately.

```php
use JoDeveloper\LaravelPdf\RenderOptions;

$options = new RenderOptions;
$options->paperSize = RenderOptions::parsePaperSize('4in 6in');
$options->preferCssPageSize = false;
$options->precisePaperSize = true;
$options->tagged = true;
$options->scale = 0.9;

foreach (Pdf::nativeBatch($documents, $options) as $id => $pdf) {
    Storage::disk('local')->put("labels/{$id}.pdf", $pdf);
}
```

To repeat the same footer across a batch, set `$options->footerHtml = view('pdf.footer')->render();` and pass `$options` to `Pdf::nativeBatch($documents, $options)`. Each PDF starts at page 1 and has its own total. Use `$options->headerHtml` for a shared header.

The executable renderer groups up to 32 documents or 2 MiB of source HTML in one worker process. The PHP renderer consumes the iterable lazily and renders one document at a time. If a document fails, rendering raises an exception. It does not retry automatically with another renderer.

Within a bundled worker process, consecutive documents with the same embedded stylesheets can share compiled CSS. This includes long tables from v1.6.1 onward. Keep the CSS in a shared Blade template and put invoice data in the markup. Changes to the stylesheets trigger a fresh compilation. Stylesheets with `@font-face` or container queries skip reuse. Each PDF has its own layout and font subsets.

For one invoice, keep using `Pdf::view(...)->native()`. See the [benchmark](../benchmarks/README.md) for timings and output checks.

### Regular PHP tables

The PHP runtime can render a narrow subset of A4 tables directly. It parses the HTML, measures text and paginates every document independently. There is no template setup or cross-document cache. Both single renders and ordinary batches can use this path.

The [invoice fixture](../.github/comparison/invoice.blade.php) shows the supported structure. Use a titled document with a single style block, an A4 page with whole-millimetre margins, 10pt sans-serif body text and a full-width collapsed table. The table has 1–2,048 rows including its header, single-line ASCII labels and right-aligned values, uniform padding and bottom borders. An optional heading needs an explicit size. HTML is limited to 256 KiB on this path.

Tables of 1–127 rows follow the engine's regular layout and tables of 128–2,048 rows use its streaming layout. Both produce the same bytes as the general engine. An 8-item invoice renders in about 1 ms and peaks at 16 MiB; a 160-item invoice takes about 6.6 ms. See [short PHP tables](../benchmarks/README.md#short-php-tables) and [regular PHP tables](../benchmarks/README.md#regular-php-tables).

Other documents use the general engine automatically, including documents with images, custom fonts, extra CSS, wrapping text, tagging or page templates. Budget memory for that engine when inputs vary.

### Prepared PHP batches

Use `Pdf::preparedBatch($documents, $options)` when many documents share the same HTML and only the digits in the text change. It accepts the same iterable of HTML strings and optional `RenderOptions` as `nativeBatch()`. It preserves keys and yields one PDF at a time.

```php
use Illuminate\Support\Facades\Storage;
use JoDeveloper\LaravelPdf\Facades\Pdf;

$documents = (function () use ($invoices) {
    foreach ($invoices as $invoice) {
        yield $invoice->id => view('invoices.summary', ['invoice' => $invoice])->render();
    }
})();

foreach (Pdf::preparedBatch($documents) as $id => $pdf) {
    Storage::disk('local')->put("invoices/{$id}.pdf", $pdf);
}
```

The [runtime setting](#set-up-the-native-engine) still applies. With `BLOODPDF_RUNTIME=php`, or when the executable is unavailable, PHP renders the first document normally. On the next compatible document, it renders one extra copy with different digits to check where those digits appear in the PDF. It reuses the layout only if it can reproduce the check PDF byte for byte. The layout belongs to this generator and expires with it. An available native worker continues to use its usual batch path in automatic mode.

For example, `<p>Total USD 123.45</p>` can reuse the layout for `<p>Total USD 764.00</p>`. Changing the number of digits, punctuation, customer name, markup or CSS sends that document through normal rendering. A later matching document can still reuse the layout. If the first document is ineligible or the layout check fails, the rest of that batch renders normally.

Preparation supports simple ASCII text, tables and headings with built-in Helvetica or Helvetica Bold. Images, custom fonts, tagged PDFs, headers, footers and unsupported styles use normal rendering. Preparation also requires PHP zlib and limits the input to 128 KiB of HTML and 4,096 numeric fields. Output limits, inline image checks and warning events still apply. A render error or timeout stops the batch.

Preparation pays off over a series of compatible documents. See the [64-invoice comparison](../benchmarks/README.md#prepared-php-batches) for full batch timings, including setup. If your PHP memory budget is tight, enable OPcache for the runtime that handles exports. Mixing small and large tables in a single process can load extra renderer code even after earlier PDFs have been saved.

## Native images

`Pdf::route()` [embeds local images automatically](#automatic-route-assets). For `Pdf::view()` or `Pdf::html()`, embed images in the HTML yourself. Here is a Blade example for `public/logo.png`.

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

The event fires after the renderer returns a valid PDF. For `Pdf::nativeBatch()` and `Pdf::preparedBatch()`, `documentKey` is the original key and `documentIndex` counts from zero across the whole batch. For a single PDF they are `null` and `0`. Without a listener the package writes no log entry.

## Native layout

The bundled engine supports Flexbox on `<body>`, container queries and escaped selectors in compiled CSS, such as `.w-1\/2` for `class="w-1/2"`. Native does not run Tailwind's browser script.

When you stack inline labels in a column Flexbox or single-column Grid, Native measures the widest label to size the column. This leaves room for neighboring invoice totals. For older HTML templates, `<table rules="rows">` adds lines between rows. Native also supports `cols`, `groups`, `all` and `none`.

Native keeps `color: transparent` text in the PDF text layer. Use this for searchable document references. Anyone who can open the PDF can extract those values, so omit confidential data from the HTML.

To start each invoice group on a new page, put each group in a separate `<tbody>` and use the rule below. The engine repeats the table header on the next page.

```css
tbody + tbody { break-before: page; }
```

From v1.8, you can also put `break-before: page` on the first `<tr>` of a new `<tbody>`, even if the row is empty. A break at the start of the table keeps the first row with its `<thead>` and avoids an empty first page.

### Use compiled Tailwind CSS

Build your Vite assets first. For `Pdf::route()`, keep your usual `@vite` directive. For `Pdf::view()`, embed the compiled stylesheet in the invoice view as in this Tailwind v4 example.

```blade
<style>{!! Vite::content('resources/css/app.css') !!}</style>

<div class="flex justify-between rounded-lg p-4 text-white
            bg-linear-to-r from-blue-600 to-indigo-700 ring-2 ring-blue-800">
    <span>Invoice #{{ $number }}</span>
    <span>Total due: ${{ $total }}</span>
</div>
```

## Native CSS effects

Compile Tailwind when you build your app. The PDF server needs neither Node.js nor Chrome.

| Style | What Native renders |
| --- | --- |
| Gradients and rings | Linear, radial and conic gradients, including Tailwind v4’s `in oklab` and `/srgb`. Registered length variables with a zero initial value work in `calc()` and ring shadows. |
| Masks and borders | Gradient alpha masks with add or intersect, and sliced linear gradients such as `border-image: linear-gradient(red, blue) 1`. Bitmap masks are unsupported. |
| Shadows and blur | Blurred box shadows use PDF soft masks. Multiple text shadows can include blur while the original text stays searchable. |
| Blending and backdrops | `background-blend-mode` combines background layers. Backdrop filters such as grayscale and blur work over simple opaque color panels. Flatten complex artwork into an embedded image if needed. |
| Headings and labels | `text-wrap: balance` balances short, space-separated headings up to six lines. `vertical-rl` and `vertical-lr` support basic block flow, logical sizes and sideways Latin labels. Complex vertical typesetting and upright CJK glyphs are unsupported. |
| Transforms | `rotateX()`, `rotateY()` and `rotate3d()` project onto a flat page. Use `perspective()` before `rotateX()` or `rotateY()` to foreshorten the far edge. Depth ordering is unsupported. |

Native uses print media with a light theme, a fine pointer and no preference for reduced motion or increased contrast. Forced colors are off. Unknown media features do not match. You can still use a class to select a different theme in Blade.

The [visual tests](../engine/README.md#verify-native-output) compare 104 examples with saved Native images. Font metrics, blur and antialiasing can differ. Test your own invoice with the fonts you ship.

## Native colors

The bundled engine handles `oklch()`, `color-mix()` and relative colors in Native mode and Spatie's `bloodpdf` driver. You can use `oklch()` in embedded stylesheets, inline styles, CSS custom properties, gradients and inline SVG paints.

```css
:root { --brand: oklch(58% 0.19 35); }
.total { color: var(--brand); background: color-mix(in srgb, var(--brand) 10%, white); }
.muted { color: rgb(from #3b82f6 r g b / 0.5); }
```

If you set `BLOODPDF_BINARY` to an older external build, the PHP fallback converts literal `oklch()` colors to sRGB. Support for other color functions depends on that build.

## Native charts

`Pdf::chart()` accepts PHP arrays for [all eight built-in Chart.js types](https://www.chartjs.org/docs/latest/api/interfaces/ChartTypeRegistry.html). PHP reads the settings and Blood draws the vector shapes and text. Chart.js itself does not run. Use the [gallery view](../examples/chart-types.blade.php) with `->paperSize('1000px 1336px')->margin(0)` to see all eight examples.

Identical chart options and dimensions reuse the rendered SVG from an in-memory cache for the current PHP process, up to 16 charts or 2 MiB. Repeated exports skip the renderer process.

```php
use JoDeveloper\LaravelPdf\Facades\Pdf;

$chart = Pdf::chart([
    'type' => 'bar',
    'data' => [
        'labels' => ['Jan', 'Feb', 'Mar'],
        'datasets' => [
            ['label' => 'Completed', 'data' => [9, 14, 12]],
            ['label' => 'Planned', 'data' => [10, 12, 14]],
        ],
    ],
    'options' => [
        'scales' => ['y' => ['beginAtZero' => true]],
    ],
], 480, 240);
```

Render `$chart` in Blade with `{{ $chart }}`. The helper returns an `HtmlString` containing the validated SVG. For a complete report, copy [chartjs.blade.php](../examples/chartjs.blade.php) to `resources/views/chartjs.blade.php` and register Arial or change the font to one available to the worker.

```php
use JoDeveloper\LaravelPdf\Facades\Pdf;

return Pdf::view('chartjs')->paperSize('1000px 600px')
    ->margin(0)->tagged()->download('orders.pdf');
```

In a Spatie application, pass the same chart value to a view and select `->driver('bloodpdf')` on Spatie's PDF builder.

| Chart | Supported settings |
| --- | --- |
| Bar and line | Use numeric data with optional `null` gaps or `x` and `y` pairs in matching category order. Set each dataset's `type` to mix bars and lines. Use `indexAxis` set to `y` for horizontal bars. Bars group by default. Use `stack` or `scales.y.stacked` for stacks. |
| Line and area | Set `tension`, `pointRadius`, `fill`, `showLine` and `spanGaps`. Set `scales.x.type` to `linear` to preserve numeric spacing between points. |
| Scatter | Use numeric `['x' => 2, 'y' => 7]` or `[2, 7]` pairs. Set `showLine` to draw connecting lines. You can mix scatter, bubble and line datasets on numeric axes. |
| Bubble | Each point has numeric `x` and `y` values. The optional `r` sets its radius in pixels. The dataset's `radius` supplies the fallback. |
| Radar | Supply category names in `data.labels` and a value per spoke. Configure `scales.r.pointLabels`, `angleLines`, `grid.circular`, `startAngle`, `ticks` and limits. |
| Polar area | Use `polarArea`. Equal-angle sectors use the radial scale for their lengths. Set per-sector colors in `backgroundColor`. |
| Pie and doughnut | Use `backgroundColor` for slices, `radius` and `cutout` in pixels or percentages, and `rotation` and `circumference` in degrees. Multiple datasets form concentric rings, ordered from outside in. Set `weight` to control relative thickness. |
| Titles and legends | Configure `options.plugins.title`, `subtitle` and `legend`. Place the legend at the top or bottom. |
| Static plugins | Use [data labels, annotations and PHP drawing hooks](#chart-plugins). |
| Points and scales | Use `pointStyle`, `pointRotation`, `pointRadius`, point colors and borders. Numeric axes support `min`, `max`, `suggestedMin`, `suggestedMax`, `beginAtZero`, `reverse`, grid styling and tick intervals. |
| Existing series format | See [charts.blade.php](../examples/charts.blade.php) for grid spacing, axes, bar and line styles, label formatters and a doughnut with a center label. |

Build the settings in your app and validate incoming data. Each chart runs in a new worker process or an isolated instance of the PHP renderer. Dimensions range from 1 to 4096 pixels. Lists can contain up to 4096 entries and each text setting can use up to 4096 UTF-8 bytes. Both the input and converted JSON request must fit in 1 MiB. The timeout defaults to five seconds per chart, configurable with `BLOODPDF_CHARTS_TIMEOUT`.

Use `options.datasets` for type-specific defaults and `options.elements` for shared point, line, bar or arc styles. Dataset settings take precedence. Use `options.layout.padding` for extra space around the plot.

### Chart scales and styling

The [advanced Blade example](../examples/advanced-charts.blade.php) renders six charts on a single page. Save the view as `resources/views/advanced-charts.blade.php` and render it with `Pdf::view('advanced-charts')->paperSize('1100px 1112px')->margin(0)->tagged()->output()`.

Give each scale an ID under `options.scales` and assign datasets with `xAxisID` or `yAxisID`. For example, a report can compare order counts with revenue using different units on each side.

```php
$chart = Pdf::chart([
    'type' => 'line',
    'data' => [
        'labels' => ['Jan', 'Feb', 'Mar'],
        'datasets' => [
            ['type' => 'bar', 'label' => 'Orders', 'data' => [9, 12, 10], 'yAxisID' => 'orders'],
            ['label' => 'Revenue ($)', 'data' => [720, 1100, 1050], 'yAxisID' => 'revenue'],
        ],
    ],
    'options' => ['scales' => [
        'orders' => ['position' => 'left', 'min' => 0, 'max' => 20],
        'revenue' => ['position' => 'right', 'min' => 0, 'max' => 1500,
            'grid' => ['drawOnChartArea' => false]],
    ]],
], 560, 280);
```

| Setting | Behavior in the PDF |
| --- | --- |
| `type` on a Cartesian axis | Choose `category`, `linear`, `logarithmic`, `time` or `timeseries`. A logarithmic axis spaces powers of ten evenly. Values and explicit limits must be positive. Use `null` for a missing point. |
| Dates | Use ISO dates, timestamps with offsets or Unix milliseconds. The default calendar uses UTC for labels and dates without a timezone. [Time](https://www.chartjs.org/docs/latest/axes/cartesian/time.html) preserves elapsed time. [Time series](https://www.chartjs.org/docs/latest/axes/cartesian/timeseries.html) spaces distinct observation dates evenly. |
| Time ticks | Set `time.unit` or `time.minUnit` from millisecond through year, including week and quarter. Use `time.round`, `time.isoWeekday`, `time.parser` and `time.displayFormats` for calendar grouping and common date formats such as `yyyy-MM-dd` or `MMM d`. Use `ticks.source` of `auto`, `data` or `labels`. |
| Axes | Choose `top` or `bottom` for x axes, `left` or `right` for y axes. Set titles, limits, tick colors, font settings and `reverse` on each axis. Use `ticks.autoSkip` to hide overlapping labels, `ticks.minRotation` to rotate them and `grid.drawOnChartArea` to control grid lines. |
| Stacked lines | Set `scales.y.stacked` to `true` and use dataset `stack` names for separate groups. Positive and negative values accumulate separately. Use `'single'` to combine signs. Set `fill` to `'stack'` to color each band. |
| Area fills | Use `true`, `'origin'`, `'start'`, `'end'`, `'shape'`, a fixed axis value like `['value' => 25]` or a dataset target such as `0` or `'-1'`. Lines on the same axes can have different sample coordinates. |
| Gaps and scale limits | Use `spanGaps` with a number to connect points only up to that distance along the index axis. Time scales use milliseconds. On linear scales, set `grace` in units or as a percentage for extra space and `ticks.precision` for the decimal precision of automatic steps. |
| Lines and points | Use `stepped` with `'before'`, `'middle'` or `'after'`, or set `cubicInterpolationMode` to `'monotone'`. Style strokes with `borderDash`, `borderDashOffset`, `borderCapStyle` and `borderJoinStyle`. Use lists for per-point colors, radii, border widths, styles and rotations on Cartesian lines. |
| Bars | Use `[start, end]` pairs for floating bars on a category axis. Set `barThickness`, `maxBarThickness`, `minBarLength`, `grouped`, `categoryPercentage` and `barPercentage`. Set `borderRadius` in pixels or by corner with `topLeft`, `topRight`, `bottomLeft` and `bottomRight`. |

### Gradients, patterns and area fills

Pass a paint array as a dataset's `backgroundColor` or use a list to style individual points, bars or slices. Use gradients for strokes as well. [Chart.js uses canvas objects](https://www.chartjs.org/docs/latest/general/colors.html#patterns-and-gradients) for these effects. Blood builds local SVG definitions from the PHP arrays.

```php
$gradient = [
    'type' => 'linear', 'x1' => 0, 'y1' => 0, 'x2' => 0, 'y2' => 1,
    'stops' => [
        ['offset' => 0, 'color' => '#087d74'],
        ['offset' => 1, 'color' => '#a0e1d3'],
    ],
];
$dots = [
    'type' => 'pattern', 'motif' => 'dots', 'color' => '#d26931',
    'backgroundColor' => '#fce2cf', 'size' => 14, 'width' => 2,
];
$chart = Pdf::chart([
    'type' => 'line',
    'data' => ['labels' => ['Jan', 'Feb', 'Mar', 'Apr'], 'datasets' => [[
        'data' => [21, 37, 41, 22], 'borderColor' => '#385bb7',
        'fill' => ['target' => ['value' => 30], 'above' => $gradient, 'below' => $dots],
    ]]],
    'options' => ['plugins' => ['legend' => false]],
], 480, 260);
```

- Linear coordinates run from 0 to 1 within the painted shape. For `'type' => 'radial'`, use `cx`, `cy`, `r` and optional focal coordinates `fx`, `fy`. The center and radius default to 0.5. Supply 2 to 64 stops in ascending order with `offset`, `color` and optional `opacity`. A chart can contain up to 64 distinct paints.
- Choose `diagonal`, `crosshatch`, `dots`, `horizontal`, `vertical`, `grid` or `checkerboard` for pattern fills. Tile size is 4 to 512 pixels. Width sets the stroke width or dot radius. PHP increases the tile size when necessary to stay within Blood's limit of 4,096 tiles across the chart.
- For a [two-color area](https://www.chartjs.org/docs/latest/charts/area.html), replace the fixed threshold with `'target' => 1` to follow the second dataset, or `'target' => '-1'` for the preceding dataset. Each Cartesian line or scatter series retains its own points, gaps and curves. The fill covers their shared range. A missing color falls back to the dataset's background. A hidden target passes the fill to its own target by default. Set `options.plugins.filler.propagate` to `false` to suppress that fill. Use `fill` set to `'shape'` to close a path directly.

### Image patterns

Use `ChartImage::pattern()` to fill bars, slices, areas and custom shapes with a PNG or JPEG. Read a trusted image in PHP. The chart renderer accepts embedded bytes and never opens a path or downloads an image.

```php
use JoDeveloper\LaravelPdf\Charts\ChartImage;
use JoDeveloper\LaravelPdf\Facades\Pdf;

$tile = ChartImage::pattern(file_get_contents(resource_path('images/waves.png')), 32, 32);
$chart = Pdf::chart([
    'type' => 'bar',
    'data' => ['labels' => ['Jan', 'Feb', 'Mar'], 'datasets' => [[
        'data' => [42, 64, 57], 'backgroundColor' => $tile,
    ]]],
    'options' => ['plugins' => ['legend' => false]],
], 480, 240);
```

- The optional width and height are in pixels. Omit both to use the original size or supply one to preserve the aspect ratio. The fourth argument accepts `repeat` (default), `repeat-x`, `repeat-y` or `no-repeat`. Blood enlarges very small tiles to stay within 4,096 repetitions across the chart.
- For serialized configurations, use `['type' => 'pattern', 'image' => 'data:image/png;base64,…', 'width' => 32, 'height' => 32, 'repeat' => 'repeat']`. Only PNG and JPEG base64 data URIs are supported. Image files can be up to 512 KiB, 4,096 pixels per side and 4,194,304 pixels in total. Base64 counts toward the 1 MiB chart limit.
- The tile remains a raster image. Blood reuses it across repetitions and keeps the surrounding chart geometry and text in vector form. For a fully vector PDF, use the built-in pattern motifs.

### Chart plugins

The [Blade report](../examples/chart-plugins.blade.php) uses [a PHP plugin](../examples/chart-plugins.php) to add the wave texture and draw a total inside the doughnut. Keep [waves.png](../examples/waves.png) beside the registration file. Load that file once during application boot, save the view in `resources/views`, then render it with `Pdf::view('chart-plugins')->paperSize('1100px 800px')->margin(0)->tagged()->output()`.

Two built-in options cover common static uses of [data labels](https://chartjs-plugin-datalabels.netlify.app/guide/options.html) and [annotations](https://www.chartjs.org/chartjs-plugin-annotation/latest/guide/types/line.html). No registration is required.

```php
$chart = Pdf::chart([
    'type' => 'line',
    'data' => ['labels' => ['Jan', 'Feb', 'Mar'], 'datasets' => [['data' => [82, 87, 94]]]],
    'options' => [
        'scales' => ['y' => ['min' => 75, 'max' => 100]],
        'plugins' => [
            'legend' => false,
            'datalabels' => ['formatter' => '{value}%', 'align' => 'top', 'color' => '#172f43'],
            'annotation' => ['annotations' => [
                'goal' => [
                    'type' => 'line', 'scaleID' => 'y', 'value' => 90,
                    'borderColor' => '#087d74', 'borderDash' => [6, 4],
                    'label' => ['content' => 'Goal 90%', 'position' => 'start'],
                ],
            ]],
        ],
    ],
], 480, 240);
```

- `datalabels` works with all eight built-in chart types. Override it per dataset. Set `display`, `color`, `font`, `rotation`, `offset`, `anchor` (start, center or end) and `align` (start, center, end, left, right, top or bottom). A text template can use `{value}`, `{label}`, `{dataset}` and `{percent}`. The percentage uses the absolute value divided by the sum of absolute values in that dataset. Add the % sign in the template.
- Cartesian charts accept `line`, `box`, `point` and `label` annotations. Use `scaleID` with `value` and optional `endValue` for a line. Use `xMin`, `xMax`, `yMin` and `yMax` for a range, or `xValue` and `yValue` for a point or label. Choose `xScaleID` and `yScaleID` for multiple axes. Coordinates use the existing scales and clamp to the visible range. Use `drawTime` to draw before or after the datasets and `z` to order annotations within that phase.

For custom static effects, register trusted PHP callbacks with `Pdf::registerChartPlugin($id, $hooks, $defaults)`. Each receives the chart array, merged options, width and height in pixels. Hooks run once per chart in registration order within each phase.

| PHP hook | Return value |
| --- | --- |
| `beforeUpdate` | The updated chart array, before controller and scale processing |
| `beforeDraw` | Drawing commands above the background and below the axes |
| `beforeDatasetsDraw` | Commands under the data, after any axes |
| `afterDatasetsDraw` | Commands above the data, before titles and legends |
| `afterDraw` | Commands on top of the chart |

Drawing hooks return a list of [controller commands](#php-chart-controllers-and-date-adapters) or an empty list. Registered plugins apply to Chart.js-style inputs and custom chart types. Existing `series` arrays bypass them. Set `options.plugins.<id>` to an options array to override the plugin defaults, or to `false` to disable that plugin. Set `options.plugins` to `false` to skip registered hooks, data labels, annotations, titles and legends.

### PHP chart controllers and date adapters

Register trusted code once in your application's service provider. Chart inputs reference registered names. The [registration example](../examples/chart-extensions.php) and [Blade report](../examples/chart-extensions.blade.php) work together. Load the registrations during boot, copy the Blade file into `resources/views`, then call `Pdf::view('chart-extensions')->paperSize('1100px 1112px')->margin(0)->tagged()->output()`.

```php
use JoDeveloper\LaravelPdf\Charts\CalendarDateAdapter;
use JoDeveloper\LaravelPdf\Facades\Pdf;

Pdf::registerChartDateAdapter('new-york', new CalendarDateAdapter('America/New_York'));
Pdf::registerChartController('spark', static function (array $chart, int $width, int $height): array {
    return [
        'type' => 'line',
        'data' => ['datasets' => [['data' => $chart['data'], 'pointRadius' => 0]]],
        'options' => ['plugins' => false, 'scales' => ['x' => ['display' => false], 'y' => ['display' => false]]],
    ];
});
```

Use `Pdf::chart(['type' => 'spark', 'data' => [2, 5, 3, 8]], 160, 42)` for the registered chart. A controller receives the entire chart and pixel dimensions. Return a built-in chart configuration or `['drawing' => [...]]` for custom geometry. Commands use a top-left origin. Each requires a `type` and the following fields.

| Type | Required fields |
| --- | --- |
| `rect` | `x`, `y`, `width`, `height`. Optional `rx` rounds the corners. |
| `circle` | `cx`, `cy`, `r` |
| `line` | `x1`, `y1`, `x2`, `y2` |
| `polygon`, `polyline` | `points` as a list of `[x, y]` pairs |
| `path` | `d` as SVG path data |
| `text` | `x`, `y`, `text`. Optional `anchor`, `fontFamily`, `fontSize` and `fontWeight` style the label. |

Use `fill`, `stroke`, `strokeWidth`, `dash` and `opacity` on applicable shapes. The renderer accepts structured commands only. Validate any app-specific input in your controller.

On a `time` or `timeseries` scale, set `'adapters' => ['date' => ['name' => 'new-york']]`. The adapter interprets local dates, formats labels and advances calendar ticks across daylight-saving changes. Explicit offsets identify an instant. For another calendar, extend `CalendarDateAdapter` or implement [ChartDateAdapter](../src/Charts/ChartDateAdapter.php). Its `parse`, `startOf` and `add` methods return Unix milliseconds, and `format` returns the label.

**Compatibility limits** — [Chart.js plugins](https://www.chartjs.org/docs/latest/developers/plugins.html), controllers and date adapters written in JavaScript require a PHP implementation. The native hooks cover static drawing. They have no browser canvas, event loop or Chart.js instance. The built-in chart options cover a subset of static Chart.js settings. Font metrics, legend layout, default colors, curves and tick spacing can differ from Chart.js on canvas.

The PDF has fixed dimensions and shows the final state. `responsive`, `maintainAspectRatio` and boolean `animation` settings do not change it. Hover tooltips, click handlers, animations, JavaScript callbacks and third-party JavaScript plugins cannot run. Compute scriptable values in PHP before calling `Pdf::chart()`. For example, use `array_map` to build a list of point colors. Unknown settings raise `InvalidArgumentException` with the option path. For custom drawings, use [inline SVG in Blade](../examples/dashboard.blade.php).

## Print a dashboard

Copy [the dashboard view](../examples/dashboard.blade.php) to `resources/views/dashboard.blade.php`. It uses inline SVG for the bar chart. Register regular and bold fonts that cover the English and Arabic text.

```php
use JoDeveloper\LaravelPdf\Facades\Pdf;

return Pdf::view('dashboard')
    ->paperSize('960px 600px')
    ->tagged()
    ->margin(0)
    ->download('dashboard.pdf');
```

## Fonts

`Pdf::route()` includes [supported fonts](#automatic-route-assets) from your stylesheets. You can also supply a TrueType file through `->font()` or the published `fonts` array. Match the font family used by the page.

```php
return Pdf::view('invoice')
    ->font('Noto Sans Arabic', resource_path('fonts/NotoSansArabic-Regular.ttf'))
    ->download('invoice.pdf');
```

Register each weight and style a document needs, and use the same family name in CSS. The engine accepts TrueType outlines. It does not fetch web fonts. Unsupported web-font formats and platform font collections are not portable Native inputs.

## Paper sizes

The default sheet is A4. Pass a `PaperFormat` enum to `format()` or `paperSize()` for a standard sheet; string names still work. Supported formats are A0 through A6, Letter, Legal, Tabloid and Ledger.

```php
use JoDeveloper\LaravelPdf\Enums\PaperFormat;
use JoDeveloper\LaravelPdf\Enums\PaperUnit;
use JoDeveloper\LaravelPdf\PaperSize;

Pdf::html('Report')->format(PaperFormat::A4);
Pdf::html('Label')->paperSize(PaperSize::inches(4, 6));
Pdf::html('Label')->paperSize(PaperSize::mm(100, 50));
Pdf::html('Label')->paperSize(100, 50, PaperUnit::Millimeter);
```

Each custom dimension must be at least one inch. Strings require a unit on each dimension. Numeric arguments share a unit and default to millimetres; the final argument also accepts a `PaperUnit` enum. Supported units are `mm`, `cm`, `in` and `px` at 96 pixels per inch. These examples produce the same page.

```php
Pdf::html('Label')->paperSize('4in 6in');
Pdf::html('Label')->paperSize('4in,6in');
Pdf::html('Label')->paperSize('4in 152.4mm');
Pdf::html('Label')->paperSize(4, 6, 'in');
Pdf::html('Label')->paperSize(PaperSize::inches(4, 6));
```

Use `->landscape()` to swap the sheet dimensions and `->margins(10, 8, 10, 8)` for top, right, bottom and left margins; `margins()` and `margin()` also accept a `PaperUnit` enum as their unit. By default, a CSS `@page` size takes precedence. For labels shorter than one inch, specify the size in CSS, for example `@page { size: 50mm 20mm; margin: 0 }`. Use `->preferCssPageSize(false)` to keep the requested paper size. CSS can still affect orientation and margins.

The bundled engine rounds paper options up to whole points before computing the usable page height. This can change page breaks on A5 and A4 landscape. The default preserves the 300 dpi print rounding introduced in v1.9. For labels or measured stock, `->precisePaperSize()` preserves fractional PDF points. For example, a requested 100 × 50 mm sheet with no CSS override produces 283.465 × 141.732 pt with this option and 283.92 × 142.08 pt by default. Verify page breaks and print at actual size. Printer scaling can change the result.

The option affects sheet dimensions only. Numeric print margins round down to whole PDF points. For instance, `->margin(15)` gives 42 pt on each side. CSS `@page` margins preserve fractional precision.

### Print a shipping label

For 100 × 50 mm stock, override any CSS page size and keep fractional PDF points.

```php
use JoDeveloper\LaravelPdf\Facades\Pdf;

return Pdf::html('Order #1001')
    ->paperSize('100mm 50mm')
    ->preferCssPageSize(false)
    ->precisePaperSize()
    ->margin(4)
    ->download('label.pdf');
```

## Scale and document structure

```php
return Pdf::view('reports.monthly', $data)
    ->format('A4')
    ->scale(0.9)
    ->tagged()
    ->download('monthly.pdf');
```

`->scale()` accepts 0.1 through 2.0. It scales content while keeping the sheet size fixed. Check line wrapping and page breaks when changing the scale.

BloodPDF creates bookmarks from headings. `->tagged()` also writes a PDF structure tree. Give the HTML a language, title, meaningful headings, table headers and descriptive links. Check reading order and accessibility separately before claiming conformance to an accessibility standard.

## Use Spatie Laravel PDF

With `spatie/laravel-pdf:^2.14`, select the `bloodpdf` driver.

```php
use Spatie\LaravelPdf\Facades\Pdf;

Pdf::view('reports.monthly')
    ->driver('bloodpdf')
    ->format('A4')
    ->save('monthly.pdf');
```

The `bloodpdf` driver supports Spatie's numeric paper sizes, orientation, margins, headers, footers, page numbers, scale and tagging. It creates heading bookmarks automatically. It rejects page ranges and JavaScript readiness. Set `LARAVEL_PDF_DRIVER=bloodpdf` to use this driver by default. Use the standalone facade for string sizes and `->precisePaperSize()`.

## Trusted input

Use application-controlled Blade and HTML. Embed images and SVG data that the application has already validated. Native never executes scripts or opens network connections from document content. PDF links support internal destinations, safe relative paths and the `http`, `https`, `mailto`, `tel` and `ftp` schemes. The renderer omits links to local files and other disallowed URI targets.

## Tests

The [upstream update guide](upstream.md) explains how maintainers rebuild and test all five workers when BloodPDF releases a new version.

From a Git checkout, run `composer install` and `composer test`. The PHP tests cover the API, validation, responses, storage, Native rendering, CSS effects, text extraction, page templates, native charts and the Spatie Native driver.

The engine tests use the Blood compiler during development. Run `php engine/smoke.php path/to/worker` to check paper sizes, batch framing, headers, footers, warnings, charts and malformed input with PHP and the packaged worker.

The visual regression suite renders Native PDFs at 96 dpi with Poppler and PHP GD and compares them with committed Native reference images. It does not need Chromium, Node.js or Python.

[MIT license](../LICENSE)
