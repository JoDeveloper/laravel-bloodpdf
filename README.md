# Laravel BloodPDF

Export Blade views, HTML or trusted URLs as PDFs. Use one Laravel API for invoices, reports with JavaScript charts and dashboards that need to keep their screen layout.

```php
use JoDeveloper\LaravelPdf\Facades\Pdf;

return Pdf::view('reports.dashboard', $data)
    ->exact()
    ->viewport(1440, 900)
    ->waitUntilReady()
    ->download('dashboard.pdf');
```

## Choose a mode

| Mode | Use it for | What you get |
| --- | --- | --- |
| `native()` | Invoices, receipts and static reports | Selectable text and inline SVG without Node.js or Chrome. JavaScript does not run. |
| `browser()` | Multi-page reports with modern CSS and JavaScript charts | Chromium prints the page with selectable HTML text. Paper size can change the layout. |
| `exact()` | Dashboards that shift or split when printed | A lossless screenshot on one PDF page. Text and links become part of the image. |

The [example dashboard](examples/dashboard.blade.php) includes Arabic text, an `oklch()` color and a chart. Native uses SVG. Browser and Exact render a JavaScript canvas.

[Original screen](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.0.0/reference.png) · [Native PDF](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.0.0/native.pdf) · [Browser PDF](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.0.0/browser.pdf) · [Exact PDF](https://github.com/JoDeveloper/laravel-bloodpdf/releases/download/v1.0.0/exact.pdf)

On this 960 × 600 example, Exact matched all 576,000 screen pixels when rendered at 96 dpi in both MuPDF and Poppler. Fonts, viewport size and zoom can change results on other systems.

## How it compares

| Package | Choose it when you need |
| --- | --- |
| **Laravel BloodPDF** | Browser-free invoices and screen-accurate dashboards in the same app. Choose the rendering mode per document. |
| [Spatie Laravel PDF](https://spatie.be/docs/laravel-pdf/v2/introduction) | Laravel features such as queued PDFs, caching and a choice of rendering drivers. You can add all three BloodPDF modes to it. |
| [Browsershot](https://spatie.be/docs/browsershot/v4/introduction) | Direct control over Chromium, screenshots and PDF printing. BloodPDF uses Browsershot for Browser and Exact. |

## Install

Requires PHP 8.2+ and Laravel 12 or 13.

```sh
composer require jodeveloper/laravel-bloodpdf
```

- **Native** needs the [BloodPDF CLI](https://github.com/ilyasakin/bloodpdf/releases) on your PATH or in `BLOODPDF_BINARY`. [Literal `oklch()` colors](docs/rendering.md#native-colors) work with the standard CLI.
- **Browser** needs Node.js, Puppeteer and Chromium. Run `npm install puppeteer@24` in your Laravel project.
- **Exact** needs both engines. It captures the full page by default. Add `->fullPage(false)` to capture only the viewport.

For asynchronous charts, set `window.pdfReady = true` after the final frame. Omit `waitUntilReady()` on pages that do not send this signal. Only render trusted HTML and URLs.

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
