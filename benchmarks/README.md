# Native invoice benchmarks

We tested [`main` at 26076fd](https://github.com/JoDeveloper/laravel-bloodpdf/tree/26076fda047d9edb0e0bfddb0246cf6d773fe664) on an Apple M4 running macOS 27.4, PHP 8.4.29 with CLI OPcache off, Laravel 13.50.0 and Spatie Laravel PDF 2.14.1. Both tests used the [same Blade invoice](../.github/comparison/invoice.blade.php) and the [bundled macOS ARM64 worker](../resources/SHA256SUMS). Each test ran one warm-up round and **300 measured rounds** per invoice size. Each median averages the 150th and 151st sorted times.

## Fresh and reused workers

The [worker comparison](../README.md#fresh-and-reused-workers) measures a single call through Laravel BloodPDF or Spatie’s `bloodpdf` driver. The [script](native-facades.php) gives each case its own Laravel scope with worker reuse enabled and Spatie’s automatic PDF cache disabled. The separate [12-configuration comparison](../README.md#laravel-pdf-package-comparison) disables worker reuse and starts a standalone process for each native export.

- **Fresh worker** measures the first PDF, including worker startup.
- **Reused worker** measures the second PDF. The worker renders a different invoice before the timer starts.

Each round sends the same HTML to all four cases and changes the invoice number for the next round. The order of the facades and worker modes alternates over blocks of four rounds. Timing starts at the facade call and ends when the PDF bytes return. Blade rendering, worker shutdown and checks run outside the timer. The script verifies the worker’s document count and checks that all four PDFs match byte for byte.

The [raw CSV](native-facades.csv) contains four timings per row, for 2,400 measured exports. Run the benchmark from a source checkout with development dependencies installed on Linux or macOS. Use a new path for each CSV.

```sh
php -d opcache.enable_cli=0 benchmarks/native-facades.php facades.csv
```

Run `php .github/comparison/verify.php` to check the published tables against the recorded timings without rerunning the benchmarks.

## Repeated exports in one Laravel request or queue job

On Linux and macOS, ordinary `Pdf::html($html)->output()` calls can [reuse the bundled worker](../docs/rendering.md#repeated-exports). The first export still starts a process. Each later export renders a new PDF. The same optimization applies to the Spatie BloodPDF driver.

| Items per invoice | First PDF with reuse | 16 PDFs, fresh processes | 16 PDFs, one process | Speedup for 16 |
| ---: | ---: | ---: | ---: | ---: |
| 8 | 3.21 ms | 56.33 ms | 6.70 ms | 8.41× |
| 160 | 3.84 ms | 64.50 ms | 12.47 ms | 5.17× |

The [script](native-worker.php) renders 16 different invoices through Laravel BloodPDF in a new scope for each mode. It alternates which mode runs first. With reuse disabled, each PDF starts a separate process. With reuse enabled, all 16 share one worker. The totals include startup and shutdown. Blade rendering and output checks run outside the timer. All 16 PDFs in each round were distinct and matched the fresh processes byte for byte.

The [raw timings](native-worker.csv) include the first export and the total for each mode in each of the 300 rounds.

```sh
php -d opcache.enable_cli=0 benchmarks/native-worker.php timings.csv
```

## Large invoices in v1.6.1

We timed `Pdf::nativeBatch()` on macOS ARM64 with PHP 8.5.13 and Laravel 13.49.0. Each version received the same invoices in each round. We warmed up each version once, rotated the run order and took the median for the full batch.

| Invoices | Items each | Font | Rounds | v1.5.0 | v1.6.0 | v1.6.1 |
| ---: | ---: | --- | ---: | ---: | ---: | ---: |
| 1 | 1,000 | Default | 75 | 8.99 ms | 9.07 ms | 8.39 ms |
| 8 | 1,000 | Default | 63 | 35.15 ms | 38.08 ms | 32.22 ms |
| 8 | 1,000 | Arial | 63 | 35.79 ms | 38.52 ms | 34.91 ms |
| 8 | 3,000 | Default | 33 | 80.40 ms | 86.58 ms | 75.40 ms |

Eight 1,000-item invoices with default fonts took 15.4% less time than v1.6.0. With embedded Arial, the saving was 9.4%. We also checked the rendered totals because earlier versions could omit or clip the amount after a long table.

## Individual exports and batches in v1.6.0

We measured Laravel BloodPDF v1.6.0 on macOS ARM64 with PHP 8.5.13 and Laravel 13.49.0. Times are medians for the complete set. Both paths produced identical keys and byte-for-byte identical PDFs in every round.

| Invoices | Items each | Font | One worker per invoice | Batch | Speedup |
| ---: | ---: | --- | ---: | ---: | ---: |
| 1 | 8 | Default | 5.90 ms | 5.95 ms | 0.99× |
| 32 | 8 | Default | 193.50 ms | 17.42 ms | 11.11× |
| 32 | 8 | Arial | 231.93 ms | 23.28 ms | 9.96× |
| 32 | 8 | Arial Unicode | 403.33 ms | 30.75 ms | 13.12× |
| 8 | 1,000 | Default | 75.11 ms | 36.02 ms | 2.09× |

For 32 invoices with default fonts, individual renders took 183.84–209.75 ms per set. Batches took 15.88–23.94 ms. These ratios compare two ways to use v1.6.0. Timings vary with the host, fonts and template.

## Compare individual exports with batches

Run from the package root with development dependencies installed and a bundled worker that supports batching.

```sh
php benchmarks/native-batch.php
php benchmarks/native-batch.php "/System/Library/Fonts/Supplemental/Arial.ttf"
php benchmarks/native-batch.php "/Library/Fonts/Arial Unicode.ttf"
```

The [script](native-batch.php) warms up each path once and alternates their order for 15 measured rounds. It generates distinct data for each [Blade invoice](invoice.blade.php) and compares `Pdf::html($html)->native()->output()` with `Pdf::nativeBatch($documents)` on the same inputs. Timing includes data generation, Blade rendering, worker startup and collecting the PDF bytes. Laravel boot, file storage and output checks run outside the timer. The template contains no charts.
