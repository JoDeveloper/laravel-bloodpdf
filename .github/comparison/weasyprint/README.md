# Laravel BloodPDF and WeasyPrint performance

Median rendering time and PDF size over 15 exports per case. These measurements come from a separate run on an Apple M3 Max. The [original comparison](../README.md) used an M4.

| Renderer | 8 items | PDF size | 160 items | PDF size |
| --- | ---: | ---: | ---: | ---: |
| BloodPDF executable | 7.14 ms | 1.80 KiB | 7.26 ms | 5.87 KiB |
| BloodPDF in PHP | 99.48 ms | 1.80 KiB | 359.05 ms | 5.87 KiB |
| WeasyPrint CLI | 617.91 ms | 8.31 KiB | 747.27 ms | 15.44 KiB |
| pontedilana/php-weasyprint | 617.35 ms | 8.31 KiB | 758.40 ms | 15.44 KiB |
| WeasyPrint in a running Python process | 78.31 ms | 8.31 KiB | 200.94 ms | 15.44 KiB |

The PHP wrapper and direct CLI both start WeasyPrint for each invoice. The last row reuses one Python process through a [small test worker](worker.py), following [WeasyPrint’s advice for repeated exports](https://doc.courtbouillon.org/weasyprint/stable/first_steps.html#python-api). The worker includes communication with PHP in the measured time.

## Inspect the PDFs

| Invoice | BloodPDF | WeasyPrint via PHP | Checked total |
| --- | --- | --- | ---: |
| 8 items | [1 page](../samples/bloodpdf-8.pdf) | [1 page](../samples/weasyprint-8.pdf) | USD 57.32 |
| 160 items | [5 pages](../samples/bloodpdf-160.pdf) | [5 pages](../samples/weasyprint-160.pdf) | USD 7,505.60 |

These are the first measured exports, invoice 50101. The [Blade template](../invoice.blade.php) requests generic sans-serif. BloodPDF references standard Helvetica. WeasyPrint embeds Verdana subsets, which contributes to the larger files. Both rendered all 160 items. The first page held 33 products with BloodPDF and 32 with WeasyPrint.

Both BloodPDF runtimes returned identical bytes for each invoice. All three WeasyPrint paths also matched one another byte for byte. These text-only invoices do not measure images, charts or complex print layouts.

## Method and reproduction

[All 150 measurements](results.csv) · [PHP benchmark](compare.php) · [Invoice checks](../invoice-checks.php)

We tested Laravel BloodPDF 2.4.0, WeasyPrint 70.0 and pontedilana/php-weasyprint 3.0.0 with Laravel 13.50.0, PHP 8.4.28 (CLI OPcache off), Python 3.15.3, Pango 1.59.0 and Poppler 26.12.0 on macOS 27.3.1.

1. Render the same A4 Blade invoice once per round with 12 mm margins. Change the invoice number each round.
2. Warm up each configuration once per invoice size. Rotate the starting renderer each round so each goes first three times.
3. Measure from the PHP call until the PDF bytes return. Include subprocess startup where applicable and the wrapper’s temporary file handling. Exclude Laravel boot, Blade, saving test files and validation. The in-process PHP measurements reuse the loaded application and generated classes.
4. Check every export with Poppler for page dimensions, invoice number, each product and price in order, and the total. Compute medians separately for time and size.

From the repository root, verify the published measurements and four sample PDFs with PHP and Poppler.

```sh
php .github/comparison/weasyprint/verify.php --pdf
```

To rerun, use PHP 8.4, Composer, Poppler and [WeasyPrint 70.0](https://doc.courtbouillon.org/weasyprint/stable/first_steps.html#installation) with a writable font cache. Set `WEASYPRINT_PYTHON` to the interpreter that imports the same version of WeasyPrint as the CLI. The benchmark installs its dependencies in a temporary directory and leaves the results there.

```sh
runner="$PWD/.github/comparison/weasyprint/compare.php"
export WEASYPRINT_PATH="$(command -v weasyprint)"
export WEASYPRINT_PYTHON="$(command -v python3)"
work="$(mktemp -d)"
cd "$work" || exit 1
export XDG_CACHE_HOME="$work/cache"
mkdir -p "$XDG_CACHE_HOME"
composer require --no-plugins --no-scripts jodeveloper/laravel-bloodpdf:2.4.0 \
  pontedilana/php-weasyprint:3.0.0 laravel/framework:13.50.0 \
  orchestra/testbench:11.5.1 symfony/process:8.2.3
php -d opcache.enable_cli=0 "$runner" results
```
