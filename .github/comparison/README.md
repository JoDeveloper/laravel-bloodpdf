# Laravel PDF invoice comparison

The [comparison table](../../benchmarks/README.md#laravel-pdf-package-comparison) compares 12 configurations over 300 rounds for each of two invoice sizes. The 7,200 measured exports exclude 24 warm-ups. The [worker benchmarks](../../benchmarks/README.md) measure first and subsequent exports in a Laravel request separately.

We used the same [Blade invoice](invoice.blade.php) throughout. It has two text columns, A4 paper and 12 mm margins. The results cover text invoices only. Charts, images, custom fonts and complex layouts can change the results.

[All 7,200 measurements (CSV)](invoice-results.csv) · [Environment and raw data (JSON)](invoice-results.json) · [Benchmark script](compare.php) · [Checksums](SHA256SUMS)

## Inspect the PDFs

Each link opens invoice 50101, the first measured export after warm-up. The file sizes below are for that export. The ranges include the fastest and slowest of all 300 measured exports for each case.

| Package and driver | 8 items · PDF | Time range (ms) | 160 items · PDF | Time range (ms) |
| --- | ---: | ---: | ---: | ---: |
| Laravel BloodPDF (Native) | [1,738 bytes](samples/bloodpdf-8.pdf) | 3.78–14.53 | [5,816 bytes](samples/bloodpdf-160.pdf) | 4.17–20.07 |
| Spatie with BloodPDF (Native) | [1,738 bytes](samples/spatie-bloodpdf-8.pdf) | 3.95–17.82 | [5,816 bytes](samples/spatie-bloodpdf-160.pdf) | 4.28–23.44 |
| Laravel BloodPDF (PHP fallback) | [1,738 bytes](samples/bloodpdf-php-8.pdf) | 1.14–3.10 | [5,816 bytes](samples/bloodpdf-php-160.pdf) | 6.49–108.06 |
| Laravel mPDF | [29,562 bytes](samples/laravel-mpdf-8.pdf) | 36.83–77.68 | [36,430 bytes](samples/laravel-mpdf-160.pdf) | 192.08–502.86 |
| Spatie with Dompdf | [1,785 bytes](samples/spatie-dompdf-8.pdf) | 17.46–38.45 | [7,616 bytes](samples/spatie-dompdf-160.pdf) | 206.30–458.78 |
| Barryvdh Laravel Dompdf | [1,785 bytes](samples/laravel-dompdf-8.pdf) | 20.86–43.88 | [7,616 bytes](samples/laravel-dompdf-160.pdf) | 209.94–746.85 |
| WeasyPrint (reused Python process) | [8,501 bytes](samples/weasyprint-python-8.pdf) | 93.99–273.19 | [15,757 bytes](samples/weasyprint-python-160.pdf) | 232.57–719.26 |
| Spatie with Chrome PHP | [50,591 bytes](samples/spatie-chrome-8.pdf) | 236.47–1237.53 | [163,017 bytes](samples/spatie-chrome-160.pdf) | 245.08–1109.68 |
| Barryvdh Laravel Snappy | [12,379 bytes](samples/laravel-snappy-8.pdf) | 406.27–2329.25 | [20,899 bytes](samples/laravel-snappy-160.pdf) | 419.14–4025.60 |
| Spatie with Browsershot | [50,597 bytes](samples/spatie-browsershot-8.pdf) | 543.48–1854.61 | [163,056 bytes](samples/spatie-browsershot-160.pdf) | 551.06–1596.67 |
| pontedilana/php-weasyprint | [8,501 bytes](samples/php-weasyprint-8.pdf) | 583.53–1304.29 | [15,757 bytes](samples/php-weasyprint-160.pdf) | 714.61–1868.37 |
| WeasyPrint CLI | [8,501 bytes](samples/weasyprint-cli-8.pdf) | 601.62–1426.01 | [15,757 bytes](samples/weasyprint-cli-160.pdf) | 731.52–3391.20 |

Every short invoice fit on one A4 page and totaled **USD 57.32**. Every long invoice totaled **USD 7,505.60**. Snappy used four pages for the long invoice. The other configurations used five.

All three BloodPDF configurations produced identical PDF bytes for each invoice. The three WeasyPrint configurations also matched each other byte for byte. Across engines, the same HTML produced different fonts and page breaks. BloodPDF and Dompdf referenced standard Helvetica. Snappy embedded Helvetica, mPDF embedded DejaVu Sans Condensed, Chrome embedded Arial and WeasyPrint embedded Verdana.

## What we measured

We ran the nine non-BloodPDF configurations on 2027-01-01 with [Laravel BloodPDF at 1367902](https://github.com/JoDeveloper/laravel-bloodpdf/tree/136790265fa5b392fa4bc4ef3d329a3b2c03677b), then re-measured the three BloodPDF configurations on 2027-01-02 with Laravel BloodPDF v2.8.0 (BloodPDF 1.8.2). Both runs used an Apple M4 with macOS 27.4, PHP 8.4.29 (CLI OPcache off), Laravel 13.50.0 and Poppler 26.11.0. The [raw data](invoice-results.json) includes package versions, the re-run note and the SHA-256 hash of the bundled macOS ARM64 executable.

1. We loaded Laravel once and rendered the Blade view once per round. Every configuration received the same HTML in that round. The invoice number changed each round.
2. For each invoice size, we warmed up each configuration once, then ran 300 measured rounds. In the 12-configuration run we rotated the starting configuration by one place per round, so each configuration ran first 25 times; the BloodPDF re-run rotated the three BloodPDF configurations. We cleared Laravel’s scoped instances before each export, disabled Spatie’s automatic PDF cache and set `bloodpdf.reuse_worker` to `false`. Both native paths started a fresh process per PDF.
3. We timed the PHP call until the PDF bytes returned, including any subprocess startup and temporary file handling by the renderer. Laravel boot, Blade rendering, saving the samples and validation were outside the timer.
4. We [checked every PDF](invoice-checks.php), including warm-ups, with Poppler. `pdfinfo` checked every page’s dimensions. `pdftotext -layout` checked the invoice number, every product and price in order, and the total.
5. We sorted the 300 times and 300 byte counts separately and averaged the 150th and 151st values in each list. We divided the median byte count by 1,024 to report KiB.

Both Chrome drivers started a fresh ARM64 Chrome Headless Shell 161.0.8219.4 per export. Browsershot used Node.js 26.15.0 and Puppeteer 24.43.1. Snappy ran the Intel build of wkhtmltopdf 0.12.6 with patched Qt under Rosetta, with page JavaScript disabled.

WeasyPrint 70.0 used Python 3.15.3. The CLI and PHP wrapper launched a new process per export. The [persistent Python worker](weasyprint/worker.py) imported WeasyPrint once and kept running across invoices. Its timings include the cost of sending HTML from PHP and returning the PDF over pipes. In-process PHP renderers also reused the loaded application.

## Verify the numbers

For example, filter the [CSV](invoice-results.csv) to `bloodpdf` and 160 items. After sorting by time, the 150th and 151st values are 5.2180 ms and 5.2235 ms. Their average is **5.22075 ms**, shown as **5.22 ms**. Sorting the byte counts separately gives a median of **6,013 bytes**, or **5.87 KiB**.

Run the following from a source checkout with PHP 8.2 or later. The first check needs no Composer packages. It reconciles the CSV and JSON, all 48 values in the comparison table, the sample sizes, timing ranges and SHA-256 checksums. It also checks the fresh and reused worker results against both 300-round CSVs.

```sh
php .github/comparison/verify.php
```

- Add `--pdf` to check all 24 saved invoices with Poppler. The [Linux PHP 8.2 job](../workflows/package-tests.yml) runs this check on pushes and pull requests. Timings have no pass threshold.
- Add `--native` after installing the project’s development dependencies to time the local BloodPDF executable. The check also compares the first PDFs byte for byte when the executable matches the recorded build.

## Rendering dependencies

These are the packages and rendering requirements of the configurations tested. Composer resolves the complete PHP dependency tree for each application.

| Package or driver | Engine and requirements |
| --- | --- |
| [Laravel BloodPDF v2.8.0](../../README.md#install) | Bundled native BloodPDF 1.8.2 worker and Symfony Process. PHP needs `proc_open` and permission to execute the worker. The PHP fallback runs the same engine in the PHP process with `BLOODPDF_RUNTIME=php`. |
| [barryvdh/laravel-dompdf 3.1.2](https://github.com/barryvdh/laravel-dompdf) | [Dompdf 3.1.6](https://github.com/dompdf/dompdf/blob/v3.1.6/composer.json) runs in PHP with DOM and mbstring. GD is recommended for images. |
| [carlos-meneses/laravel-mpdf 2.1.13](https://packagist.org/packages/carlos-meneses/laravel-mpdf) | [mPDF 8.4.0](https://packagist.org/packages/mpdf/mpdf) runs in PHP with GD, mbstring and a writable temporary directory. |
| [barryvdh/laravel-snappy 1.0.5](https://github.com/barryvdh/laravel-snappy) | [Knp Snappy 1.7.5](https://github.com/KnpLabs/snappy) runs an external wkhtmltopdf executable. |
| [spatie/laravel-pdf 2.14.1](https://spatie.be/docs/laravel-pdf/v2/requirements) | The [BloodPDF driver](../../docs/rendering.md#use-spatie-laravel-pdf) uses this package. The [Dompdf driver](https://spatie.be/docs/laravel-pdf/v2/drivers/using-the-dompdf-driver) uses Dompdf directly. Neither driver needs Chrome. |
| Spatie with [Chrome PHP](https://spatie.be/docs/laravel-pdf/v2/drivers/using-the-chrome-driver) | `chrome-php/chrome` 1.17.1, the [PHP sockets extension](https://packagist.org/packages/chrome-php/wrench) and Chrome or Chromium. This driver runs without Node.js. |
| Spatie with [Browsershot](https://github.com/spatie/browsershot/blob/main/docs/requirements.md) | Browsershot 5.6.0, Node.js 22+, Puppeteer 23+ and Chrome or Chromium. |
| [WeasyPrint CLI and Python](https://doc.courtbouillon.org/weasyprint/stable/first_steps.html#installation) | WeasyPrint 70.0, Python, Pango and a writable font cache. |
| [pontedilana/php-weasyprint 3.0.0](https://github.com/pontedilana/php-weasyprint) | The PHP wrapper starts the same WeasyPrint CLI through Symfony Process. |

## Reproduce the invoice comparison

Start in the repository root. Use PHP 8.4 with DOM, mbstring, GD and sockets. Install Composer, Node.js, npm, Poppler, Chrome Headless Shell, wkhtmltopdf and WeasyPrint. Set `CHROME_PATH` and `WKHTMLTOPDF_PATH` to the absolute paths of the executables. Set `WEASYPRINT_PYTHON` to the Python interpreter that imports the same WeasyPrint version as the CLI.

The commands below install benchmark dependencies in a temporary directory. The benchmark uses its own trusted template.

```sh
runner="$PWD/.github/comparison/compare.php"
export WEASYPRINT_PATH="$(command -v weasyprint)"
export WEASYPRINT_PYTHON="${WEASYPRINT_PYTHON:-$(command -v python3)}"
work="$(mktemp -d)"
cd "$work" || exit 1
export XDG_CACHE_HOME="$work/cache"
mkdir -p "$XDG_CACHE_HOME"
composer require --no-plugins --no-scripts \
  jodeveloper/laravel-bloodpdf:dev-main#136790265fa5b392fa4bc4ef3d329a3b2c03677b pontedilana/php-weasyprint:3.0.0 \
  orchestra/testbench:11.5.1 laravel/framework:13.50.0 symfony/process:8.2.3 \
  spatie/laravel-pdf:2.14.1 spatie/browsershot:5.6.0 chrome-php/chrome:1.17.1 \
  barryvdh/laravel-dompdf:3.1.2 dompdf/dompdf:3.1.6 \
  carlos-meneses/laravel-mpdf:2.1.13 mpdf/mpdf:8.4.0 \
  barryvdh/laravel-snappy:1.0.5 knplabs/knp-snappy:1.7.5
npm install --no-save --ignore-scripts puppeteer@24.43.1
php -d opcache.enable_cli=0 "$runner" results 300
```

Use a new output directory for each run. It contains `results.csv`, `results.json` and every PDF. Round 0 is the warm-up. Round 1 supplies the linked samples.

The [15-round comparison for v2.4.0](https://github.com/JoDeveloper/laravel-bloodpdf/blob/136790265fa5b392fa4bc4ef3d329a3b2c03677b/.github/comparison/README.md), [earlier WeasyPrint run](weasyprint/README.md) and [original eight-way comparison](https://github.com/JoDeveloper/laravel-bloodpdf/blob/9b4923d84f75b9c4a828cfd28b03112a704b165b/.github/comparison/README.md) are archived separately. The [native batch benchmark](../../benchmarks/README.md) measures a different workload.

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
