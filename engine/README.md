# Native renderer

Edit `core/src/` here to change HTML, CSS, SVG, layout or PDF output. We build from [BloodPDF 1.8.0](https://github.com/ilyasakin/bloodpdf/tree/9f989b69d92e6de5b12db7375530815e1321b1e3) with local changes for [CSS effects](../docs/rendering.md#native-css-effects), Flexbox on the document body and stylesheet reuse in batches. The package builds directly from this directory. No upstream checkout or release is needed.

`worker/src/main.blood` calls the core streaming renderer. Laravel passes page settings and local font paths as arguments, writes HTML to stdin and reads PDF bytes from stdout. The worker has no file output or remote resource loader.

Use `--page-size A6`, `--page-size 100mm,50mm` or `--page-size "4in 6in"` to set the paper size. Quote a space-separated pair so the shell passes it as one argument. The worker honors CSS `@page` sizes by default. Pass `--no-prefer-css-page-size` to give the requested paper dimensions priority. The Laravel facade accepts both numeric dimensions and the same string forms.

Use `--exact-page-size` to preserve fractional sheet dimensions, `--scale 0.9` to scale content and `--tagged` to write a PDF structure tree. The scale must be between 0.1 and 2 inclusive. These flags apply to every document in a batch.

With `--templates 1`, stdin starts with two HTML fragments, header first and footer second. Prefix each with a four-byte unsigned big-endian byte count. Use zero for an absent fragment. Send both once per worker before the usual HTML or batch input. An incomplete fragment exits with code 2.

With `--batch 1`, each HTML input and each PDF output starts with a four-byte unsigned big-endian byte count. EOF between documents ends the batch. An incomplete header or document exits with code 2. The worker parses configured fonts once, then starts a fresh renderer and resets document fonts and glyph subsets for each PDF.

For documents with footnotes, running elements or target references, Laravel sends `--full-layout INDEX` before writing any input. The zero-based index selects a document in the batch, or 0 for a single render. The flag can repeat. Blood keeps the full document for pagination so a late inline footnote can still affect earlier layout. Other documents continue to stream table rows.

The worker reports image problems on stderr as `bloodpdf: warning: <index> <reason>`. The index starts at zero in each worker process. Each [reason](../docs/rendering.md#native-images) appears at most once per document. URLs, paths and image data stay out of the diagnostic.

With `--chart`, stdin is one JSON object containing `width`, `height` and `option`. PHP converts [Chart.js arrays](../examples/chartjs.blade.php) to the native `series` format. The worker renders those series and writes one SVG to stdout.

For [independent axes and stacked lines](../examples/advanced-charts.blade.php), PHP resolves each scale, converts dates to UTC, and computes each stack's upper and lower values. It passes tick positions and data coordinates as fractions of the plot dimensions. Blood lays out the axes, draws bars and filled areas, then draws strokes and markers above the fills.

For [custom charts](../examples/chart-extensions.php), application code runs in PHP. Blood receives a validated drawing list and a deduplicated list of local paints. It writes SVG gradients, pattern tiles and clipping paths. Each half of a two-color fill follows both datasets' curves and respects gaps, even when the series have different sampling intervals. The PDF engine resolves the SVG references locally.

For [chart plugins](../docs/rendering.md#chart-plugins), PHP runs application hooks and formats data labels before sending the request. Blood draws the resulting commands in four layers and positions annotations against the resolved plot. Image patterns reference one embedded PNG or JPEG per tile definition. The PDF renderer reuses the image across repetitions.

The worker keeps one compiled stylesheet index per batch, including for invoices with long tables. It reuses the index only when all CSS sources match in order and the render options stay fixed. Documents with `@font-face` or container queries bypass reuse. The DOM, computed styles and layout stay local to each document.

## Rebuild after editing

Install the [Blood 0.0.29 compiler](https://github.com/anomalyco/blood/releases/tag/v0.0.29) and the platform linker on a development machine. From this directory, on Linux x64 with musl-dev and lld installed, run

```sh
blood test
BLOOD_CPU=generic bash build-worker.sh blood ../resources/bin/bloodpdf-linux-x64 --target x86_64-unknown-linux-musl
php smoke.php ../resources/bin/bloodpdf-linux-x64
```

The build uses profile-guided optimization. Install the Clang profiling runtime and matching `llvm-profdata`. The script runs the smoke suite and a [stock report](profile.php) through a temporary instrumented worker, then builds the final executable using the resulting profile. Linux collects counts on the host and links the distribution build with musl.

On Linux ARM64, use `--target aarch64-unknown-linux-musl` and the `linux-arm64` suffix. For macOS, export `MACOSX_DEPLOYMENT_TARGET=14.4` and use `--target macos-arm64` or `--target macos-x64` with the matching filename. On Windows, run the script in Git Bash without the Linux target and with the `windows-x64.exe` suffix. Run the PHP suite from the project root after replacing the worker.

The [engine workflow](https://github.com/JoDeveloper/laravel-bloodpdf/blob/main/.github/workflows/engine.yml) builds and smoke-tests all five workers, including both macOS targets on Apple Silicon. A push with engine changes to a `build/engine-*` branch also commits the tested binaries and checksums back to that branch for review. [Upstream updates](../docs/upstream.md) reuse the same builds and run the package tests before opening a pull request.

The [BloodPDF license](LICENSE) covers the imported core and portions of the worker. The [Blood runtime notices](runtime/) and [musl license](runtime/musl-COPYRIGHT) accompany the native binaries.

## Verify Native output

From the package root, run the offline checks with Poppler installed. These verify pixels, line breaks and text extraction in Native PDFs.

```sh
php vendor/bin/phpunit tests/NativeEffectsTest.php
```

The visual regression tests use PHP GD, Poppler and committed Native reference images. They do not start a browser or require Node.js or Python.

```sh
php vendor/bin/phpunit tests/NativeVisualTest.php
```

The [104 fixtures](../tests/Fixtures/css/cases.json) use embedded CSS and compiled utility classes. Each Native PDF must have one page. Poppler rasterizes the page at 96 dpi and compares it with a committed Native reference image. The default limit is a mean absolute difference of 2 per RGB channel on a 0–255 scale over the page. Text fixtures specify individual tolerances for font metrics and antialiasing. This checks the supported examples without claiming pixel equality on arbitrary pages.

For intentional rendering changes, run `BLOODPDF_VISUAL_EXPORT=preview php vendor/bin/phpunit tests/NativeVisualTest.php` from the project root. This writes candidate images and their row index to a new directory and skips the pixel comparison. Review the changed rows before replacing files in `tests/Fixtures/css`, then rerun without the export variable.
