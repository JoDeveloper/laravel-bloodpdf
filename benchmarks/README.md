# Invoice benchmarks

## Short PHP tables

On Apple M4 with PHP 8.4.29 (2027-01-01), the direct PHP path now renders tables of 1–127 rows as well as the streaming layout above. Single [invoice](../.github/comparison/invoice.blade.php) renders build HTML with Blade first and time only the `Pdf::html($html)->format('A4')->margin(12)->output()` call; the medians cover nine fresh documents after one warm-up render. Both runs used CLI OPcache, JIT and pcov disabled and a 48 MiB limit unless noted. Peak PHP allocation is the process peak from `memory_get_peak_usage(true)`. Every output matched the general engine by SHA-256.

| Items | Before (ms) | After (ms) | Speedup | Peak before / after (MiB) |
| ---: | ---: | ---: | ---: | ---: |
| 8 | 97.43 | 0.90 | 108× | 48 / 14 |
| 30 | 162.34 | 1.68 | 97× | 48 / 14 |
| 60 | 258.70 | 3.11 | 83× | 48 / 14 |
| 126 | 462.98 | 5.99 | 77× | 48 / 14 |
| 127 | 4.69 | 4.67 | 1.0× | 14 / 14 |
| 160 | 5.64 | 5.66 | 1.0× | 14 / 14 |

The 127-item and larger invoices already used the streaming layout, and 1,000-item (32.24 / 32.31 ms) and 2,047-item (65.36 / 65.44 ms) renders were unchanged. A 64-document batch of 8-item invoices through `Pdf::nativeBatch()` took 6,509.9 ms before and 63.1 ms after (103×), peaking at 48 and 14 MiB. With CLI OPcache enabled the 8-item invoice went from 88.88 to 0.82 ms and from 14 to 6 MiB. An 8-item invoice now renders under a 20 MiB memory limit; before the change it exhausted a 30 MiB limit in the general engine.

A 300-round run of the same invoice with [`php-memory.php`](php-memory.php) on current code (BloodPDF 1.8.2, 2027-01-02; CLI OPcache, JIT and pcov off, 48 MiB limit) gave 1.05 ms for 8 items and 6.62 ms for 160 items, both peaking at 16 MiB:

```sh
php -d opcache.enable_cli=0 -d opcache.jit=disable -d memory_limit=48M benchmarks/php-memory.php 8 300 0
```

## Explicit path to the bundled binary

On Apple M4 with PHP 8.4.29 (2027-01-01), the native runtime with CLI OPcache, JIT and pcov disabled and an 8-item [invoice](../.github/comparison/invoice.blade.php). Setting `bloodpdf.binary` (or `BLOODPDF_BINARY`) to the absolute path of the bundled executable used to be treated as a custom binary, which disabled worker reuse and batch grouping. Unknown binaries keep that behavior.

| Workload | Before | After | Speedup |
| --- | ---: | ---: | ---: |
| One scope, 999 sequential exports | 3.491 ms each (3,500 ms) | 0.159 ms each (295 ms) | 22× |
| `Pdf::nativeBatch()`, 1,000 documents | 3,454 ms | 254 ms | 13.6× |

After the change the explicit path matches the bundled baseline (0.159 ms per export, 254 ms batch) and all outputs matched by SHA-256. With a scoped reset between exports both modes stay near 3.6 ms per export because the worker restarts either way.

## Regular PHP tables

On Apple M4 with PHP 8.4.29, the [160-item invoice](../.github/comparison/invoice.blade.php) took **6.63 ms** per regular render, down from 373.20 ms on `5475d2d5`. Peak PHP allocation fell from 52 to 20 MiB and process RSS from 84.06 to 51.55 MiB. The comparison app timed nine renders after one warm-up with HTML already built. All ten five-page PDFs matched the originals byte for byte.

The batch test below includes Blade, the first render and cleanup for 64 distinct invoices per row. Times are totals in milliseconds. The prior prepared figures are medians of three runs. Other totals are single runs. [Individual times and SHA-256 hashes](php-tables-1.8.1.csv) include the peak PHP allocation for each batch.

| Items | Regular before | Regular now | Prepared before | Prepared now | Peak MiB regular / prepared now |
| ---: | ---: | ---: | ---: | ---: | ---: |
| 8 | 7,224.60 | 7,638.34 | 497.52 | 529.33 | 48 / 48 |
| 160 | 23,818.29 | 459.83 | 1,292.37 | 373.39 | 14 / 16 |
| 1,000 | 108,700.91 | 2,597.51 | 5,505.02 | 2,052.23 | 16 / 18 |

All 384 PDFs matched the prior build byte for byte. Each batch ran in a fresh PHP process with CLI OPcache, FFI and process execution disabled. The 160- and 1,000-item batches ran with a 30 MiB PHP limit. The eight-item fixture used the general engine with a 48 MiB limit and was slower in this run; since the [short-table extension](#short-php-tables), 8-item invoices take the direct path too. The [direct table path](../docs/rendering.md#regular-php-tables) applies only to supported layouts. Prepared batches also benefit during setup, so their speedup over current regular rendering is smaller than in the historical results below.

## BloodPDF 1.8.1 upgrade

We compared the [main baseline](https://github.com/JoDeveloper/laravel-bloodpdf/commit/e74001703d67fe4caf7b1ae18b9a1406d6b73fc1) with the customized 1.8.1 build on Apple M4, PHP 8.4.29. Each batch streamed 64 distinct [invoices](../.github/comparison/invoice.blade.php) with fixed-width numeric fields. The table shows total milliseconds including Blade, engine startup and preparation. The speedup compares the two PHP paths in 1.8.1.

| Items | Native main | Native 1.8.1 | Prepared main | Prepared 1.8.1 | Full PHP 1.8.1 | Speedup |
| ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| 8 | 29.40 | 28.85 | 510.32 | 497.52 | 7,224.60 | 14.52× |
| 160 | 65.84 | 66.60 | 1,293.18 | 1,292.37 | 23,818.29 | 18.43× |
| 1,000 | 259.26 | 258.98 | 5,522.35 | 5,505.02 | 108,700.91 | 19.75× |

Native macOS ARM64 and prepared results are medians of five and three measured batches respectively, alternating version order after one warm-up batch per version. Full PHP used one batch per size. Median full-render times per invoice went from 108.92 to 109.24 ms, 363.67 to 367.30 ms and 1,685.87 to 1,686.91 ms. The main full-render samples contained 12, 12 and 5 invoices. Small timing differences can reflect run-to-run variation. [Batch timings](engine-1.8.1.csv)

With CLI OPcache and FFI disabled, all single-size PHP batches completed under a 48 MiB limit. We compared all 192 invoices byte for byte across the new worker and both PHP paths. They matched main after normalizing the two version strings in Creator and Producer. Poppler also checked page counts, headers, products, prices and totals for the first and last invoice in each batch.

The separate mixed-size stress case below peaked at 52 MiB with CLI OPcache off and 16 MiB with it on for both main and 1.8.1. PHP allocation excludes shared OPcache storage.

## Prepared PHP batches

For 64 invoices with the same layout, [`Pdf::preparedBatch()`](../docs/rendering.md#prepared-php-batches) was **14.4× to 19.7× faster** than `Pdf::nativeBatch()` in [v2.5.1](https://github.com/JoDeveloper/laravel-bloodpdf/tree/v2.5.1). Both used PHP. Each invoice had a different invoice number, customer ID, product IDs, prices and total. Digit counts and punctuation stayed constant.

Each time below covers the **whole batch**, including data generation, Blade, engine loading, preparation and cleanup. We ran each size twice, reversing which renderer ran first.

| Items per invoice | Pages | v2.5.1 first | Prepared second | Speedup | Prepared first | v2.5.1 second | Speedup | Prepared peak |
| ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| 8 | 1 | 7.284 s | 0.498 s | 14.63× | 0.500 s | 7.200 s | 14.41× | 46 MiB |
| 160 | 5 | 23.791 s | 1.276 s | 18.64× | 1.286 s | 23.313 s | 18.13× | 48 MiB |
| 1,000 | 28 | 107.693 s | 5.454 s | 19.74× | 5.441 s | 106.775 s | 19.62× | 48 MiB |

The first invoice renders normally. The next compatible invoice pays for an extra verification render. In these runs the cumulative speedup first reached 10× after 41–42 invoices with 8 items, 30–31 with 160 items and 26–27 with 1,000 items. Smaller batches and documents that need full rendering can see much smaller gains.

All 192 distinct invoices matched v2.5.1 by SHA-256 in both runs. We also compared the first and last files at each size directly and verified their page counts, headers, products, prices and totals with Poppler. The v2.5.1 processes peaked at 48 MiB. These figures measure peak PHP allocation for this workload, including Laravel.

We used an Apple M4, macOS 27.4, PHP 8.4.29 and Laravel 13.50.0. Each process ran with a 48 MiB memory limit and CLI OPcache, JIT, FFI and process execution disabled. Laravel boot, disk writes and verification were outside the timer. See the [reproduction instructions](../.github/php-engine/prepared/README.md) and raw timings for [v2.5.1 first](../.github/php-engine/prepared/timings.csv) and [prepared first](../.github/php-engine/prepared/timings-reverse.csv).

### Fallback and memory checks

We separately changed text, field widths and CSS within eight 1,000-item invoices. Peak PHP allocation stayed at 48 MiB, and later compatible documents reused the layout. Eight small invoices also passed at 48 MiB with `gzuncompress` disabled.

The 48 MiB figure applies to the measured batches. In a separate eight-invoice batch with 1,000, 1,000, 1,000, 8, 1,000, 1,000, 160 and 1,000 items, both versions exceeded a 48 MiB limit with CLI OPcache off. At a 64 MiB limit both peaked at 52 MiB as PHP loaded separate table layout code. With CLI OPcache enabled both completed at 16 MiB of PHP allocation, which excludes shared OPcache memory. Every completed fallback check matched v2.5.1 by SHA-256.

## PHP invoice rendering in v2.5.1

The PHP renderer now skips redundant writes when copying styles and handles short strings directly. On the eight-item invoice, median render time fell from 129.9 ms in [v2.5.0](https://github.com/JoDeveloper/laravel-bloodpdf/tree/v2.5.0) to 108.4 ms. The [BloodPDF 1.7.0 baseline](https://github.com/JoDeveloper/laravel-bloodpdf/tree/b1cda705f923cdf90068a16f5dac3831b8608da1) took 116.9 ms. Both v2.5.0 and the optimized build use BloodPDF 1.8.0.

| Items | Renders per version | 1.7.0 (ms) | v2.5.0 (ms) | Optimized (ms) | vs 1.7.0 | vs v2.5.0 | Optimized peak (MiB) |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| 4 | 18 | 101.948 | 114.970 | 95.366 | -6.5% | -17.1% | 48 |
| 8 | 30 | 116.894 | 129.904 | 108.377 | -7.3% | -16.6% | 46 |
| 16 | 18 | 148.456 | 160.904 | 136.576 | -8.0% | -15.1% | 48 |
| 160 | 30 | 451.389 | 409.211 | 368.151 | -18.4% | -10.0% | 48 |
| 1,000 | 9 | 2,053.769 | 1,845.931 | 1,702.338 | -17.1% | -7.8% | 48 |
| 8, first render | 12 | 403.082 | 352.288 | 330.472 | -18.0% | -6.2% | 48 |

The [individual timings, memory peaks and PDF hashes](engine-1.8.0-small-invoices.csv) come from an Apple M4 on macOS 27.4 with PHP 8.4.29, Laravel 13.50.0 and CLI OPcache and JIT disabled. We rotated the version order across three equal blocks. Each block ran in a fresh Laravel Testbench process with one warm-up document. The last row uses a fresh process for each invoice and skips the warm-up. The timer covers the PDF call after Blade renders the HTML. Negative changes mean less time.

All 117 optimized PDFs matched both v2.5.0 PHP and the bundled macOS ARM64 worker byte for byte. The 1.7.0 engine produced different bytes, so it serves as the performance baseline. Poppler checked page sizes, products, prices and totals on the first and last PDF of each block. Page counts were 1, 1, 1, 5 and 28 as invoice size increased. The [PDF and image limits](../docs/rendering.md) are unchanged.

Peak memory is the highest `memory_get_peak_usage(true)` across processes for that row. The chart and WOFF2 smoke test peaked at 42.52 MiB. These measurements depend on the document and application. To compare warm and first renders with the [PHP harness](php-memory.php), install the Composer development dependencies and Poppler, then run the following commands.

```sh
php -d opcache.enable_cli=0 -d opcache.jit=disable -d memory_limit=48M benchmarks/php-memory.php 8 10 0
php -d opcache.enable_cli=0 -d opcache.jit=disable -d memory_limit=48M benchmarks/php-memory.php 8 1 0 --first-render
```

## PHP memory and rendering limits

We compared [1.7.0](https://github.com/JoDeveloper/laravel-bloodpdf/tree/b1cda705f923cdf90068a16f5dac3831b8608da1), [1.8.0 after the table optimizations](https://github.com/JoDeveloper/laravel-bloodpdf/tree/ae6be6145049861a54675e8c5518b0fb070b1afa) and [1.8.0 with the memory changes and rendering limits](https://github.com/JoDeveloper/laravel-bloodpdf/tree/992d5b4b92c9f527d40eabb2bd37ef96d2625518). All measurements used an Apple M4 on macOS 27.4 with PHP 8.4.29, Laravel 13.50.0 and CLI OPcache and JIT disabled.

For the 1,000-item Laravel invoice, peak PHP allocation fell from 70.39 to 48 MiB and render time dropped 3.9% from the previous 1.8.0 build. The eight-item PHP invoice took 4.74 ms longer. The reused worker added 0.028 ms at 1,000 items and remained 5.8% faster than 1.7.0.

### Peak PHP allocation in MiB

| Workload | 1.7.0 | 1.8.0 before | 1.8.0 after |
| --- | ---: | ---: | ---: |
| Laravel invoice, 8 items | 52.03 | 68.39 | 48.00 |
| Laravel invoice, 160 items | 50.03 | 70.39 | 48.00 |
| Laravel invoice, 1,000 items | 52.03 | 70.39 | 48.00 |
| Direct PHP renderer, 1,000 items | 42.03 | 58.39 | 38.00 |
| Vector chart and WOFF2 font | 50.03 | 64.91 | 43.03 |

The Laravel invoice rows report the highest value of `memory_get_peak_usage(true)` across three fresh Laravel Testbench processes. The direct render used the same invoice HTML with Composer loaded and no Laravel application. The [restricted-host check](../.github/php-engine/smoke.php) includes font decoding, a chart and a second document with process execution and FFI disabled. These peaks depend on the document and application. They exclude native worker memory.

To repeat a PHP block with the [invoice harness](php-memory.php), install the Composer development dependencies and make Poppler available on the path. The three arguments are the item count, number of renders and first invoice number.

```sh
php -d opcache.enable_cli=0 -d opcache.jit=disable -d memory_limit=48M benchmarks/php-memory.php 1000 3 0
```

### Median render time in milliseconds

| Renderer | Items | 1.7.0 | 1.8.0 before | 1.8.0 after | vs 1.7.0 | vs before |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| PHP | 8 | 116.299 | 124.597 | 129.336 | +11.2% | +3.8% |
| PHP | 160 | 438.706 | 408.176 | 401.232 | -8.5% | -1.7% |
| PHP | 1,000 | 2,001.790 | 1,881.561 | 1,807.844 | -9.7% | -3.9% |
| Fresh worker | 8 | 2.929 | 2.919 | 2.946 | +0.6% | +0.9% |
| Fresh worker | 160 | 3.338 | 3.346 | 3.369 | +0.9% | +0.7% |
| Fresh worker | 1,000 | 5.081 | 4.979 | 4.985 | -1.9% | +0.1% |
| Reused worker | 8 | 0.250 | 0.245 | 0.253 | +1.3% | +3.4% |
| Reused worker | 160 | 0.583 | 0.534 | 0.545 | -6.4% | +2.1% |
| Reused worker | 1,000 | 2.237 | 2.080 | 2.108 | -5.8% | +1.4% |
| 8 separate exports | 1,000 | 58.323 | 57.966 | 58.340 | +0.03% | +0.6% |
| 8 in one batch | 1,000 | 34.623 | 33.454 | 33.676 | -2.7% | +0.7% |

The [PHP results](engine-1.8.0-php-memory.csv) contain 30 renders per version at 8 and 160 items and nine at 1,000. The [native results](engine-1.8.0-native-limits.csv) contain 300 individual renders per version, size and mode. We rotated the version order across three equal blocks and warmed up each process. The timer covers the Laravel PDF call after Blade generates the HTML. Fresh workers include startup. Reused workers render a different invoice before the timed call. For the last two rows, we timed eight 1,000-item invoices together, including Blade, across 30 rounds. We alternated separate exports and a single batch, verifying identical keys and PDF bytes. Negative changes mean less time.

Every measured PDF from the final 1.8.0 build matched [initial 1.8.0](https://github.com/JoDeveloper/laravel-bloodpdf/tree/9e27faf0042efc5c4347b5ce74bcd57369a1cdd7) byte for byte on the same input. For individual invoices, Poppler checked the first and last PDFs of each block for page dimensions, products, prices and totals. The invoices produced 1, 5 and 28 pages. PHP and both [macOS binaries](https://github.com/JoDeveloper/laravel-bloodpdf/tree/edbd6455157f2b89cf31d6b301af408c22962b12/resources/bin) also matched 59 table and font examples. [CI tested all five native workers](https://github.com/JoDeveloper/laravel-bloodpdf/actions/runs/53096419447). For larger documents, see the [PDF and image limits](../docs/rendering.md).

## Table optimizations before the memory changes

Both renderers matched or beat 1.7.0 on the 160- and 1,000-item invoices. At 1,000 items the reused worker took 2.165 ms and PHP took 1.93 seconds. Every measured PDF matched the initial 1.8.0 output byte for byte.

Median time in milliseconds on an Apple M4 running macOS 27.4, PHP 8.4.29 and Laravel 13.50.0. CLI OPcache and JIT were disabled. Both change columns compare the optimized build with the named version. Negative values mean less time.

| Renderer | Items per invoice | 1.7.0 | Initial 1.8.0 | Optimized 1.8.0 | vs initial 1.8.0 | vs 1.7.0 |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Fresh worker | 8 | 3.325 | 3.388 | 3.272 | -3.4% | -1.6% |
| Fresh worker | 160 | 3.740 | 4.119 | 3.731 | -9.4% | -0.2% |
| Fresh worker | 1,000 | 5.622 | 7.634 | 5.548 | -27.3% | -1.3% |
| Reused worker | 8 | 0.265 | 0.317 | 0.285 | -10.1% | +7.5% |
| Reused worker | 160 | 0.617 | 0.881 | 0.587 | -33.4% | -5.0% |
| Reused worker | 1,000 | 2.307 | 4.198 | 2.165 | -48.4% | -6.2% |
| PHP | 8 | 120.619 | 146.154 | 126.714 | -13.3% | +5.1% |
| PHP | 160 | 452.951 | 686.254 | 415.063 | -39.5% | -8.4% |
| PHP | 1,000 | 2,049.882 | 4,125.260 | 1,928.447 | -53.3% | -5.9% |
| 8 separate exports | 1,000 | 60.170 | 78.386 | 60.135 | -23.3% | -0.1% |
| 8 in one batch | 1,000 | 34.993 | 51.314 | 34.369 | -33.0% | -1.8% |

Fresh-worker times include process startup. The differences at 160 and 1,000 items were within run-to-run variation. The eight-item invoice took 0.020 ms longer on a reused worker and 6.096 ms longer in PHP than on 1.7.0.

The [raw timings](engine-1.8.0-parity.csv) cover [1.7.0](https://github.com/JoDeveloper/laravel-bloodpdf/tree/b1cda705f923cdf90068a16f5dac3831b8608da1), [initial 1.8.0](https://github.com/JoDeveloper/laravel-bloodpdf/tree/9e27faf0042efc5c4347b5ce74bcd57369a1cdd7) and the [optimized worker bundle](https://github.com/JoDeveloper/laravel-bloodpdf/tree/080d1d050e17aa88cca0e2b511df5a00d4f1ec15/resources/bin) with its matching PHP renderer. Each block ran all three versions in separate PHP processes, rotating which went first. We warmed up each case before timing and calculated changes from unrounded medians.

- **Single invoices.** We timed `Pdf::html($html)->format('A4')->margin(12)->output()` after rendering the [Blade view](../.github/comparison/invoice.blade.php). Fresh workers rendered their first invoice. Reused workers rendered a different invoice before the timed call. We started with 300 native and 30 PHP samples per case at 8 and 160 items in blocks of 10. At 1,000 items we started with 90 native and 9 PHP samples in blocks of 3. To check startup variability we added 300 fresh-worker samples at 160 items and 510 at 1,000, in blocks of 10. Both large-table fresh-worker medians include all 600 samples per version.
- **Groups of eight.** The final two rows measure total time for eight 1,000-item invoices, including Blade rendering. We alternated separate exports and `Pdf::nativeBatch()` using the [batch benchmark](native-batch.php) workload for 30 rounds in blocks of 10.
- **Output checks.** Every measured PDF from the optimized build matched the corresponding initial 1.8.0 PDF byte for byte. Within each version, fresh and reused workers agreed with PHP for every shared invoice number. Separate and batch exports had identical keys and PDF bytes. Poppler checked the first and last individual PDFs of each block for A4 dimensions, products, prices and totals. All three builds produced 1, 5 and 28 pages for 8, 160 and 1,000 items respectively.
- **Additional checks.** The macOS arm64 and x64 binaries and PHP each matched the initial 1.8.0 output on 39 table fixtures. The x64 binary ran under Rosetta. We verified all five platform builds with the [worker smoke tests](https://github.com/JoDeveloper/laravel-bloodpdf/actions/runs/53089236806). The timing table uses only macOS arm64.

## First round of 1.8.0 optimizations

For a 1,000-item invoice, a reused worker took 3.049 ms, down from 4.215 ms. PHP took 2.59 seconds, down from 4.07 seconds. Both still took longer than 1.7.0. The optimized build beat the initial 1.8.0 median in all 30 reused-worker blocks and all three PHP blocks at this size.

| Renderer | Items per invoice | 1.7.0 | Initial 1.8.0 | Optimized 1.8.0 | vs initial 1.8.0 | vs 1.7.0 |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Fresh worker | 8 | 3.128 | 3.258 | 3.253 | -0.2% | +4.0% |
| Fresh worker | 160 | 3.565 | 3.921 | 3.804 | -3.0% | +6.7% |
| Fresh worker | 1,000 | 5.911 | 7.959 | 6.907 | -13.2% | +16.8% |
| Reused worker | 8 | 0.268 | 0.303 | 0.303 | -0.1% | +13.1% |
| Reused worker | 160 | 0.604 | 0.878 | 0.733 | -16.5% | +21.3% |
| Reused worker | 1,000 | 2.355 | 4.215 | 3.049 | -27.6% | +29.5% |
| PHP | 8 | 118.521 | 145.776 | 141.444 | -3.0% | +19.3% |
| PHP | 160 | 445.605 | 676.264 | 535.012 | -20.9% | +20.1% |
| PHP | 1,000 | 2,028.913 | 4,067.853 | 2,592.606 | -36.3% | +27.8% |
| 8 separate exports | 1,000 | 59.112 | 77.387 | 66.176 | -14.5% | +12.0% |
| 8 in one batch | 1,000 | 34.792 | 50.228 | 40.639 | -19.1% | +16.8% |

The [raw timings](engine-1.8.0-tables.csv) cover [1.7.0](https://github.com/JoDeveloper/laravel-bloodpdf/tree/b1cda705f923cdf90068a16f5dac3831b8608da1), [initial 1.8.0](https://github.com/JoDeveloper/laravel-bloodpdf/tree/9e27faf0042efc5c4347b5ce74bcd57369a1cdd7) and the [optimized worker bundle](https://github.com/JoDeveloper/laravel-bloodpdf/tree/49b1b8bf30f9557afaf41b07e13569bb4ca58467/resources/bin) with its matching PHP renderer. Each block ran all three versions in separate PHP processes, rotating which went first. We warmed up each case before timing and calculated changes from unrounded medians.

## BloodPDF engine 1.7.0 to 1.8.0

The 160-item invoice took 0.36 ms longer on a reused worker and 237 ms longer in PHP. Starting a fresh worker for an 8-item invoice took about the same time. The table shows median elapsed time on an Apple M4 running macOS 27.4, PHP 8.4.29 and Laravel 13.50.0. CLI OPcache and JIT were off.

| Renderer | Items | 1.7.0 | 1.8.0 | Change |
| --- | ---: | ---: | ---: | ---: |
| Fresh worker | 8 | 3.423 ms | 3.433 ms | +0.3% |
| Fresh worker | 160 | 3.852 ms | 4.196 ms | +8.9% |
| Reused worker | 8 | 0.329 ms | 0.381 ms | +15.7% |
| Reused worker | 160 | 0.702 ms | 1.063 ms | +51.4% |
| PHP | 8 | 120.235 ms | 149.106 ms | +24.0% |
| PHP | 160 | 453.821 ms | 690.603 ms | +52.2% |

The [raw timings](engine-1.8.0.csv) compare [the previous package](https://github.com/JoDeveloper/laravel-bloodpdf/tree/b1cda705f923cdf90068a16f5dac3831b8608da1) with the [rebuilt workers](https://github.com/JoDeveloper/laravel-bloodpdf/tree/d586e71831f994557b98297e58187652bcc5f9c5/resources/bin) and regenerated PHP renderer. The same [Blade invoice](../.github/comparison/invoice.blade.php) ran in a separate PHP process per version, mode, size and block. We alternated version order in blocks of 15 with one untimed warm-up per block, then took the median of 300 native or 30 PHP samples per version and size. The CSV starts at round 0. Percentages use unrounded medians.

We timed `Pdf::html($html)->format('A4')->margin(12)->output()` after rendering Blade. Fresh and reused calls rendered document 1 and 2 respectively in a new Laravel scope. A different invoice primed the reused worker. Within each version, all 600 native pairs and all 60 corresponding PHP outputs matched byte for byte. Poppler checked the first and last PDFs in each block for A4 dimensions, invoice number, products, prices and total. Both versions produced one page for 8 items and five pages for 160.

In the separate [batch test](native-batch.php), the median for 32 invoices of 8 items each rose from 9.76 to 11.18 ms. For 8 invoices of 1,000 items each it rose from 35.02 to 50.00 ms. On 1.8.0, rendering those same sets individually took 118.06 and 76.80 ms respectively. The test verified identical keys and PDF bytes between individual and batch output in each version.

## Earlier native benchmarks

We tested [`main` at 26076fd](https://github.com/JoDeveloper/laravel-bloodpdf/tree/26076fda047d9edb0e0bfddb0246cf6d773fe664) on an Apple M4 running macOS 27.4, PHP 8.4.29 with CLI OPcache off, Laravel 13.50.0 and Spatie Laravel PDF 2.14.1. Both tests used the [same Blade invoice](../.github/comparison/invoice.blade.php) and the [bundled macOS ARM64 worker](../resources/SHA256SUMS). Each test ran one warm-up round and **300 measured rounds** per invoice size. Each median averages the 150th and 151st sorted times.

## Fresh and reused workers

This comparison enabled worker reuse for Laravel BloodPDF and Spatie’s `bloodpdf` driver. Each value is the median of **300 rounds** on the same Mac (Apple M4, PHP 8.4.29, Laravel 13.50.0, CLI OPcache and JIT off) using the bundled BloodPDF 1.8.2 worker. All four cases produced identical PDFs for each invoice.

| Invoice | Package and driver | Fresh worker | Reused worker |
| ---: | --- | ---: | ---: |
| 8 items | Laravel BloodPDF | 3.20 ms | 0.29 ms |
| 8 items | Spatie with BloodPDF | 3.27 ms | 0.36 ms |
| 160 items | Laravel BloodPDF | 3.73 ms | 0.62 ms |
| 160 items | Spatie with BloodPDF | 3.78 ms | 0.70 ms |

The [script](native-facades.php) measures a single call through Laravel BloodPDF or Spatie’s `bloodpdf` driver. It gives each case its own Laravel scope with worker reuse enabled and Spatie’s automatic PDF cache disabled. The separate [12-configuration comparison](#laravel-pdf-package-comparison) disables worker reuse and starts a standalone process for each native export.

- **Fresh worker** measures the first PDF, including worker startup.
- **Reused worker** measures the second PDF. The worker renders a different invoice before the timer starts.

On Linux and macOS, Laravel BloodPDF can [reuse a worker](../docs/rendering.md#repeated-exports) within a request or queue job. Each round sends the same HTML to all four cases and changes the invoice number for the next round. The order of the facades and worker modes alternates over blocks of four rounds. Timing starts at the facade call and ends when the PDF bytes return. Blade rendering, worker shutdown and checks run outside the timer. The script verifies the worker’s document count and checks that all four PDFs match byte for byte.

The [raw CSV](native-facades.csv) contains four timings per row, for 2,400 measured exports. Run the benchmark from a source checkout with development dependencies installed on Linux or macOS. Use a new path for each CSV.

```sh
php -d opcache.enable_cli=0 benchmarks/native-facades.php facades.csv
```

Run `php .github/comparison/verify.php` to check the published tables against the recorded timings without rerunning the benchmarks.

## Repeated exports in one Laravel request or queue job

On Linux and macOS, ordinary `Pdf::html($html)->output()` calls can [reuse the bundled worker](../docs/rendering.md#repeated-exports). The first export still starts a process. Each later export renders a new PDF. The same optimization applies to the Spatie BloodPDF driver.

| Items per invoice | First PDF with reuse | 16 PDFs, fresh processes | 16 PDFs, one process | Speedup for 16 |
| ---: | ---: | ---: | ---: | ---: |
| 8 | 3.32 ms | 56.79 ms | 6.57 ms | 8.64× |
| 160 | 3.97 ms | 65.69 ms | 12.24 ms | 5.37× |

The [script](native-worker.php) renders 16 different invoices through Laravel BloodPDF in a new scope for each mode. It alternates which mode runs first. With reuse disabled, each PDF starts a separate process. With reuse enabled, all 16 share one worker. The totals include startup and shutdown. Blade rendering and output checks run outside the timer. All 16 PDFs in each round were distinct and matched the fresh processes byte for byte.

The [raw timings](native-worker.csv) include the first export and the total for each mode in each of the 300 rounds.

```sh
php -d opcache.enable_cli=0 benchmarks/native-worker.php timings.csv
```

## Templates and fonts on the reused worker

On Apple M4 with PHP 8.4.29 (2027-01-02), CLI OPcache, JIT and pcov disabled: 120 single-document exports of the 8-item invoice in one Laravel scope after one warm-up, medians. Footers and registered fonts now share the scoped worker and restart it when the templates or a font file change. All four outputs matched by SHA-256.

| Export | Before | After | Speedup |
| --- | ---: | ---: | ---: |
| Plain invoice | 0.152 ms | 0.159 ms | 1.0× |
| Footer template with page numbers | 3.604 ms | 0.225 ms | 16× |
| Registered Arial font (773 KB) | 5.862 ms | 1.549 ms | 3.8× |
| Footer and registered font | 6.103 ms | 1.682 ms | 3.6× |

## Full-layout documents on the reused worker

On Apple M4 with PHP 8.4.29 (2027-01-02), CLI OPcache, JIT and pcov disabled: 120 single-document exports of a paged-media report in one Laravel scope after one warm-up, medians. The report used a footnote, which requires the engine's whole-document layout pass. Fresh mode disabled worker reuse; reused mode kept the scoped worker. Both produced the same PDF bytes.

| Export | Before | After | Speedup |
| --- | ---: | ---: | ---: |
| Paged-media report (footnote) | 3.48 ms | 0.14 ms | 24× |

## Cached WOFF2 decoding

On Apple M4 with PHP 8.4.29 (2027-01-02): full `Pdf::route()` exports of a page with an inline WOFF2 font in one process after a warm-up. Cache-miss runs cleared the in-memory font cache before each export; cache-hit runs kept it. Medians of six alternating runs each. The native mode reused the bundled worker; PHP mode ran with CLI OPcache disabled at 256 MiB. All outputs matched by SHA-256.

| Renderer | Cache miss | Cache hit | Speedup |
| --- | ---: | ---: | ---: |
| Native route export | 6.7 ms | 2.2 ms | 3.0× |
| PHP route export | 1,026.6 ms | 804.9 ms | 1.3× |

## Cached chart SVGs

On Apple M4 with PHP 8.4.29 (2027-01-02), CLI OPcache, JIT and pcov disabled: 120 calls to `Pdf::chart()` with the same bar chart in one process after a warm-up, alternating a cleared and a kept in-memory cache, medians. The PHP fallback ran at 256 MiB. All calls returned the same SVG.

| Renderer | Cache miss | Cache hit | Speedup |
| --- | ---: | ---: | ---: |
| Native chart renderer | 3.11 ms | 0.26 ms | 12× |
| PHP fallback chart renderer | 21.57 ms | 0.27 ms | 80× |

## Remote route assets

On Apple M4 with PHP 8.4.29 (2027-01-02): full `Pdf::route()` exports of a page with same-host remote `<img>` files, through a local HTTPS origin with one RTT added per connection, TLS setup and request. Medians of two runs after a warm-up. Transfers in one export now share a curl connection cache, so only the first file from a host opens a TCP and TLS connection. All four outputs matched by SHA-256.

| RTT per stage | Images | Before | After | Speedup |
| ---: | ---: | ---: | ---: | ---: |
| 30 ms | 5 | 525.2 ms | 205.8 ms | 2.6× |
| 30 ms | 20 | 2,079.6 ms | 680.3 ms | 3.1× |
| 150 ms | 5 | 2,334.2 ms | 932.9 ms | 2.5× |
| 150 ms | 20 | 9,306.3 ms | 3,084.2 ms | 3.0× |

The next change fetches independent remote files in parallel with `curl_multi`, keeping the same host allow-list, DNS pinning, redirect validation and request/byte/time budgets. On the same harness (2027-01-02, medians of two runs after a warm-up), full `Pdf::route()` exports with same-host images:

| RTT per stage | Images | Sequential | Parallel | Speedup |
| ---: | ---: | ---: | ---: | ---: |
| 30 ms | 5 | 253.5 ms | 116.9 ms | 2.17× |
| 30 ms | 20 | 772.5 ms | 182.3 ms | 4.24× |
| 30 ms | 32 | 1,189.0 ms | 252.4 ms | 4.71× |
| 150 ms | 5 | 1,096.3 ms | 479.8 ms | 2.29× |
| 150 ms | 20 | 3,419.4 ms | 787.5 ms | 4.34× |

All outputs matched by SHA-256.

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

## Laravel PDF package comparison

We rendered the same text-only invoices with 12 configurations on an Apple M4 running PHP 8.4.29 (CLI OPcache off). Each value is the median of **300 rounds**. The table is sorted by render time for 160 items. The three BloodPDF rows were re-measured on 2027-01-02 with Laravel BloodPDF v2.8.0 (BloodPDF 1.8.2); the other configurations are from the 2027-01-01 run with Laravel BloodPDF at [commit 1367902](https://github.com/JoDeveloper/laravel-bloodpdf/tree/136790265fa5b392fa4bc4ef3d329a3b2c03677b) (BloodPDF 1.7.0).

| Package and driver | Time (8 items) | Size (8 items) | Time (160 items) | Size (160 items) |
| --- | ---: | ---: | ---: | ---: |
| Laravel BloodPDF (Native) | 4.37 ms | **1.70 KiB** | **4.93 ms** | **5.68 KiB** |
| Spatie with BloodPDF (Native) | 4.47 ms | **1.70 KiB** | 5.02 ms | **5.68 KiB** |
| Laravel BloodPDF (PHP fallback) | **1.19 ms** | **1.70 KiB** | 6.89 ms | **5.68 KiB** |
| Laravel mPDF | 39.67 ms | 28.87 KiB | 202.60 ms | 35.58 KiB |
| Spatie with Dompdf | 19.15 ms | 1.74 KiB | 229.06 ms | 7.44 KiB |
| Barryvdh Laravel Dompdf | 22.81 ms | 1.74 KiB | 232.80 ms | 7.44 KiB |
| WeasyPrint (reused Python process) | 105.74 ms | 8.40 KiB | 258.79 ms | 15.54 KiB |
| Spatie with Chrome PHP | 268.49 ms | 49.91 KiB | 278.17 ms | 159.71 KiB |
| Barryvdh Laravel Snappy | 442.13 ms | 12.18 KiB | 469.87 ms | 20.57 KiB |
| Spatie with Browsershot | 587.07 ms | 49.92 KiB | 597.66 ms | 159.75 KiB |
| pontedilana/php-weasyprint | 653.89 ms | 8.40 KiB | 800.10 ms | 15.54 KiB |
| WeasyPrint CLI | 657.13 ms | 8.40 KiB | 808.99 ms | 15.54 KiB |

Both native BloodPDF configurations started a fresh process per export. Their PDFs matched the PHP fallback byte for byte. Both Chrome drivers launched a fresh browser. The WeasyPrint CLI and PHP wrapper started Python each time, while the Python worker stayed running. Fonts and page breaks varied by engine.

[See all 7,200 measurements, sample PDFs and test setup](../.github/comparison/README.md)
