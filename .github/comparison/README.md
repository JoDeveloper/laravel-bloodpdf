# Laravel PDF invoice comparison

The [published results](../../README.md#laravel-pdf-package-comparison) compare eight renderers on the same two invoices. We recorded 15 exports per renderer and invoice size.

See the [separate WeasyPrint comparison](weasyprint/README.md) for BloodPDF 2.4.0, its PHP fallback, WeasyPrint 70.0 and `pontedilana/php-weasyprint`. That run used the same invoices on another machine.

| File | Contents |
| --- | --- |
| [Measurements](invoice-results.csv) | All 240 exports, with render time, bytes and page count |
| [Raw results](invoice-results.json) | The test environment and measurements grouped by renderer |
| [Blade template](invoice.blade.php) | The invoice used in every run |
| [Benchmark script](compare.php) | The PHP code that runs the comparison |

## Inspect the original PDFs

Each PDF is **invoice 50101**, the first measured export after warm-up. The links show that file’s actual size. The timing ranges include every measured round, including slow runs. Each renderer received the same HTML in a given round.

| Package and driver | 8 items · PDF | Time range (ms) | 160 items · PDF | Time range (ms) |
| --- | ---: | ---: | ---: | ---: |
| Laravel BloodPDF | [1,841 bytes](samples/bloodpdf-8.pdf) | 4.21–16.45 | [6,005 bytes](samples/bloodpdf-160.pdf) | 4.58–13.08 |
| Barryvdh Laravel Dompdf | [1,785 bytes](samples/laravel-dompdf-8.pdf) | 22.57–47.11 | [7,616 bytes](samples/laravel-dompdf-160.pdf) | 250.98–582.47 |
| Laravel mPDF | [29,562 bytes](samples/laravel-mpdf-8.pdf) | 42.64–94.56 | [36,430 bytes](samples/laravel-mpdf-160.pdf) | 206.26–422.89 |
| Barryvdh Laravel Snappy | [12,379 bytes](samples/laravel-snappy-8.pdf) | 447.79–4121.65 | [20,899 bytes](samples/laravel-snappy-160.pdf) | 463.04–2189.35 |
| Spatie with BloodPDF | [1,841 bytes](samples/spatie-bloodpdf-8.pdf) | 4.57–11.27 | [6,005 bytes](samples/spatie-bloodpdf-160.pdf) | 5.27–12.21 |
| Spatie with Dompdf | [1,785 bytes](samples/spatie-dompdf-8.pdf) | 19.97–36.57 | [7,616 bytes](samples/spatie-dompdf-160.pdf) | 233.17–601.21 |
| Spatie with Chrome PHP | [50,591 bytes](samples/spatie-chrome-8.pdf) | 286.02–730.95 | [163,017 bytes](samples/spatie-chrome-160.pdf) | 282.06–667.07 |
| Spatie with Browsershot | [50,597 bytes](samples/spatie-browsershot-8.pdf) | 601.03–1114.83 | [163,056 bytes](samples/spatie-browsershot-160.pdf) | 613.98–1302.96 |

All eight short invoices show a total of **USD 57.32** on one A4 page. The long invoices show **USD 7,505.60**. Snappy used four pages and the others used five. We retained the 16 PDFs above so you can inspect pagination and text directly. We recorded measurements for all 240 exports.

## Verify the numbers

For a worked example, filter the [CSV](invoice-results.csv) to `bloodpdf` and `160` items. Sort the 15 times from lowest to highest. The eighth value is **6.1089 ms**, which rounds to **6.11 ms**. Sorting the byte counts separately gives a median of **6,013 bytes**, or **5.87 KiB**. The [first export](samples/bloodpdf-160.pdf) was 6,005 bytes.

From a source checkout, run this check with PHP 8.2 or later. It works without Composer or the other PDF engines.

```sh
php .github/comparison/verify.php
```

The [Linux PHP 8.2 job](../workflows/package-tests.yml) runs this check with `--pdf` on pushes and pull requests. It does not enforce a timing threshold.

The check compares the CSV with the [recorded samples](invoice-results.json), recalculates all 32 README values, verifies the ranges and checks the saved files against [SHA256SUMS](SHA256SUMS). The checksums cover the benchmark script, Blade template, recorded JSON and 16 PDFs. They let you detect changes to these files. Actual render time depends on the host and requires a new run to measure independently.

- Run `php .github/comparison/verify.php --pdf` with Poppler’s `pdfinfo` and `pdftotext` to check all 47 saved pages, the product numbers, prices and totals.
- Run `php .github/comparison/verify.php --native` after installing the package’s normal development dependencies to time BloodPDF locally without the competing renderers. It also compares the first export for each invoice size with the original bytes. The [full comparison](#reproduce-the-invoice-comparison) reruns all eight configurations.

## What we measured

We ran this comparison on December 30, 2026 with PHP 8.4.29, Laravel 13.50.0 and Poppler 26.11.0 on an Apple M4 running macOS 27.4. The package source and native workers match [commit 4dd54cc](https://github.com/JoDeveloper/laravel-bloodpdf/tree/4dd54ccbc13029767d7b341cfad0702b0f740912). The recorded `worker_sha256` identifies the [macOS ARM64 build](https://github.com/JoDeveloper/laravel-bloodpdf/blob/4dd54ccbc13029767d7b341cfad0702b0f740912/resources/SHA256SUMS) of BloodPDF 1.7.0. Each run produced a separate A4 invoice with 12 mm margins, a two-column table and a total. The 8-item and 160-item cases use the same template with no external assets, charts or page scripts.

- Blade rendered the HTML once per round. Every package received that same HTML. The invoice number changed each round.
- Each configuration warmed up once per case. We then rotated the starting renderer over 15 measured rounds and took the median of each set of times and file sizes separately. There were 240 measured PDFs.
- The timer covered the Laravel package call through the return of the PDF bytes in memory, including worker and browser startup. It excluded application boot, Blade rendering, validation and saving the samples. The test used single exports, disabled Spatie's automatic PDF cache and started a fresh browser for each Chrome export.
- Poppler's `pdfinfo` checked the page dimensions and counted pages. `pdftotext -layout` checked the invoice number, item count, every product and price, and the total on every export. These checks do not establish identical layout.
- The template requested generic sans-serif. In the sample PDFs, BloodPDF and Dompdf referenced standard Helvetica, mPDF embedded DejaVu Sans Condensed, Snappy embedded Helvetica and Chrome embedded Arial subsets. Font handling, compression, document structure and page count all affect size. A KiB is 1,024 bytes.
- Snappy used the Intel macOS build of wkhtmltopdf 0.12.6 with patched Qt under Rosetta, with page JavaScript disabled. It placed more rows on each page. The two Chrome drivers used the same ARM64 Chrome Headless Shell 159.0.8154.112. Browsershot used Node.js 26.15.0 and Puppeteer 24.43.1.

## Rendering dependencies

These are the packages and rendering requirements of the configurations tested. Composer resolves the complete PHP dependency tree for each application.

| Laravel integration | Engine and requirements |
| --- | --- |
| [Laravel BloodPDF](../../README.md#install) | Bundled native BloodPDF 1.7.0 worker and Symfony Process. PHP needs `proc_open` and permission to execute the worker. PHP DOM validates native chart SVGs. |
| [barryvdh/laravel-dompdf 3.1.2](https://github.com/barryvdh/laravel-dompdf) | [Dompdf 3.1.6](https://github.com/dompdf/dompdf/blob/v3.1.6/composer.json) runs in PHP with DOM and mbstring. GD is recommended for images. |
| [carlos-meneses/laravel-mpdf 2.1.13](https://packagist.org/packages/carlos-meneses/laravel-mpdf) | [mPDF 8.4.0](https://packagist.org/packages/mpdf/mpdf) runs in PHP with GD, mbstring and a writable temporary directory. |
| [barryvdh/laravel-snappy 1.0.5](https://github.com/barryvdh/laravel-snappy) | [Knp Snappy 1.7.5](https://github.com/KnpLabs/snappy) runs an external wkhtmltopdf executable. |
| [spatie/laravel-pdf 2.14.1](https://spatie.be/docs/laravel-pdf/v2/requirements) | The [BloodPDF driver](../../docs/rendering.md#use-spatie-laravel-pdf) uses this package. The [Dompdf driver](https://spatie.be/docs/laravel-pdf/v2/drivers/using-the-dompdf-driver) uses Dompdf directly. Neither driver needs Chrome. |
| Spatie with [Chrome PHP](https://spatie.be/docs/laravel-pdf/v2/drivers/using-the-chrome-driver) | `chrome-php/chrome` 1.17.1, the [PHP sockets extension](https://packagist.org/packages/chrome-php/wrench) and Chrome or Chromium. This driver runs without Node.js. |
| Spatie with [Browsershot](https://github.com/spatie/browsershot/blob/main/docs/requirements.md) | Browsershot 5.6.0, Node.js 22+, Puppeteer 23+ and Chrome or Chromium. |

We could not benchmark [elibyy/tcpdf-laravel 13.0.1](https://packagist.org/packages/elibyy/tcpdf-laravel). Composer blocked the compatible stable TCPDF releases because of [security advisories](https://packagist.org/packages/tecnickcom/tcpdf/advisories).

## Reproduce the invoice comparison

Use a disposable copy of this source checkout. The extra packages below are for benchmarking other renderers only. The comparison directory is excluded from Composer distribution archives.

Install PHP with DOM, mbstring, GD and sockets. Put Node.js, npm, Poppler's `pdfinfo` and `pdftotext` on your path. Set `CHROME_PATH` and `WKHTMLTOPDF_PATH` to the absolute paths of the two executables. The benchmark uses only its own trusted invoice template.

```sh
composer require --dev --no-update \
    laravel/framework:13.50.0 spatie/laravel-pdf:2.14.1 \
    barryvdh/laravel-dompdf:3.1.2 dompdf/dompdf:3.1.6 \
    carlos-meneses/laravel-mpdf:2.1.13 mpdf/mpdf:8.4.0 \
    barryvdh/laravel-snappy:1.0.5 knplabs/knp-snappy:1.7.5 \
    chrome-php/chrome:1.17.1 spatie/browsershot:5.6.0
composer update --with 'orchestra/testbench:^11.0'
npm install --no-save --ignore-scripts puppeteer@24.43.1
php .github/comparison/compare.php ./invoice-output 15
```

Choose a new output directory for each run. It will contain `results.json` and the first measured PDF for each configuration and invoice size. The [native batch benchmark](../../benchmarks/README.md) measures a different workload.

---

## Historical dashboard comparison

These historical timings compare three Spatie drivers. We passed the same [dashboard](../../examples/dashboard.blade.php) to each driver. The view uses CSS Grid for three cards, Flexbox for the header, an inline SVG bar chart and a literal `oklch()` color. All three received the static version of the chart.

| Driver | Median | Range | Pages | What happened |
| --- | ---: | ---: | ---: | --- |
| BloodPDF Native | 6.3 ms | 5.7–6.9 ms | 1 | The cards stayed in one row and all six bars were visible. |
| DOMPDF | 61.5 ms | 58.5–65.6 ms | 2 | The cards stacked. The chart labels appeared without the bars. |
| Browsershot | 1,013 ms | 946–1,079 ms | 1 | The cards stayed in one row and all six bars were visible. |

These are local timings for one template. Browsershot started a fresh browser for each PDF. A shared browser, a different template or different fonts can change the results. A [DOMPDF template using tables](https://spatie.be/docs/laravel-pdf/v2/drivers/using-the-dompdf-driver) could also produce a different layout.

### Compare the pages

These previews come from the first measured PDF for each driver, rendered at 96 dpi with Poppler. Native and Browsershot both kept the report text selectable.

| BloodPDF Native | Browsershot |
| --- | --- |
| [![Three cards and six chart bars on one PDF page](bloodpdf.png)](bloodpdf.png) | [![Three cards and six chart bars on one PDF page](browsershot.png)](browsershot.png) |

| DOMPDF, page 1 | DOMPDF, page 2 |
| --- | --- |
| [![First two cards stacked vertically](dompdf-1.png)](dompdf-1.png) | [![Third card and chart labels without the bars](dompdf-2.png)](dompdf-2.png) |

### Reproduce the dashboard comparison

Use a Laravel app with [Laravel BloodPDF](../../docs/rendering.md#set-up-the-native-engine), Spatie Laravel PDF, DOMPDF and Browsershot configured. Copy the example to `resources/views/dashboard.blade.php`. Make Arial Regular and Bold available to Chromium and register both fonts with BloodPDF and DOMPDF.

Save the following as a PHP script and run it in a bootstrapped Laravel app. It renders Blade once, warms up each driver once, then rotates the starting driver across 15 rounds. The timer includes PDF generation and process startup. It excludes Laravel boot, Blade rendering and saving files. The first measured PDFs go in `storage/`.

```php
use Spatie\LaravelPdf\Facades\Pdf;

config(['laravel-pdf.cache.automatic' => false]);
$html = view('dashboard')->render();
$drivers = ['dompdf', 'bloodpdf', 'browsershot'];
$times = [];

for ($round = 0; $round <= 15; $round++) {
    foreach ($drivers as $driver) {
        $start = hrtime(true);
        $pdf = Pdf::html($html)
            ->driver($driver)
            ->paperSize(960, 600, 'px')
            ->margins(0, 0, 0, 0)
            ->generatePdfContent();
        $elapsed = (hrtime(true) - $start) / 1_000_000;

        if ($round > 0) {
            $times[$driver][] = $elapsed;
        }

        if ($round === 1) {
            file_put_contents(storage_path("comparison-{$driver}.pdf"), $pdf);
        }
    }

    $drivers[] = array_shift($drivers);
}

foreach ($times as $driver => $samples) {
    sort($samples);
    printf("%s median %.2f ms\n", $driver, $samples[7]);
}
```

[Individual dashboard times in milliseconds](timings-ms.json)

Tested on macOS arm64 with PHP 8.6.1, Laravel 13.49.0, Spatie Laravel PDF 2.14.1, Laravel BloodPDF 1.0.1, BloodPDF CLI 1.2.3, DOMPDF 3.1.6, Browsershot 5.6.0, Node.js 26.15.1, Puppeteer 24.43.1 and Brave 159.1.101.68.
