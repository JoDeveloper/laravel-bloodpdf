# Laravel BloodPDF

Export Blade views, HTML or trusted URLs as PDFs. Use Laravel BloodPDF on its own or [with Spatie Laravel PDF](#already-using-spatie-laravel-pdf).

## Why Laravel BloodPDF?

Printing a dashboard can move cards or split a chart across pages. **`exact()` keeps the screen layout on one PDF page.** It captures a lossless screenshot and sizes the page to match. The result is an image, so text isn't selectable and links aren't clickable.

For invoices, **`native()` keeps text selectable without running Node.js or Chrome**. It uses the BloodPDF CLI and automatically converts [literal `oklch()` colors](docs/rendering.md#native-colors) to sRGB.

| If you use | What you already get | What Laravel BloodPDF adds |
| --- | --- | --- |
| [Spatie Laravel PDF](https://spatie.be/docs/laravel-pdf/v2/introduction) | Blade views, queues, caching and several drivers, including DOMPDF for browser-free PDFs. | Three drivers for your existing `Pdf` facade, including `bloodpdf` for the native CLI and `bloodpdf-exact` for dashboard snapshots. |
| [Browsershot](https://spatie.be/docs/browsershot/v4/introduction) | Chromium PDF printing and screenshots as separate outputs. | `exact()` turns a Browsershot screenshot into a PDF in one call. `native()` skips Chromium entirely. |

## Export a dashboard

After [installation](#install), copy the [example dashboard](examples/dashboard.blade.php) to `resources/views/dashboard.blade.php`.

```php
use JoDeveloper\LaravelPdf\Facades\Pdf;

return Pdf::view('dashboard')
    ->exact()
    ->viewport(960, 600)
    ->waitUntilReady()
    ->download('dashboard.pdf');
```

The example sets `window.pdfReady = true` after drawing its chart. Omit `waitUntilReady()` if your page doesn't send this signal.

## Choose a mode

| Mode | Use it for | What you get |
| --- | --- | --- |
| `native()` | Invoices, receipts and static reports | Selectable text and inline SVG. JavaScript does not run. |
| `browser()` | Multi-page reports with modern CSS and JavaScript charts | Browsershot prints the page with selectable HTML text. Paper size can change the layout. |
| `exact()` | Dashboards that shift or split when printed | One image of the full page or just the viewport. |

Compare the same dashboard with Arabic text, an `oklch()` color and a chart. Native uses SVG. Browser and Exact render a JavaScript canvas.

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
