# Native renderer

Edit `core/src/` here to change HTML, CSS, SVG, layout or PDF output. We build from [BloodPDF 1.6.0](https://github.com/ilyasakin/bloodpdf/tree/5f0f0182eccec9c9f76c3a43226980c046d1ecc8) with local changes for [CSS effects](../docs/rendering.md#native-css-effects), Flexbox on the document body and stylesheet reuse in batches. The package builds directly from this directory. No upstream checkout or release is needed.

`worker/src/main.blood` calls the core streaming renderer. Laravel passes page settings and local font paths as arguments, writes HTML to stdin and reads PDF bytes from stdout. The worker has no file output or remote resource loader.

Use `--page-size A6` or `--page-size 100mm,50mm` to set the paper size. The worker honors CSS `@page` sizes by default. Pass `--no-prefer-css-page-size` to give the requested paper dimensions priority. Exact uses `--exact-page-size` to preserve fractional points at 96 dpi when embedding screenshots.

With `--templates 1`, stdin starts with two HTML fragments, header first and footer second. Prefix each with a four-byte unsigned big-endian byte count. Use zero for an absent fragment. Send both once per worker before the usual HTML or batch input. An incomplete fragment exits with code 2.

With `--batch 1`, each HTML input and each PDF output starts with a four-byte unsigned big-endian byte count. EOF between documents ends the batch. An incomplete header or document exits with code 2. The worker parses configured fonts once, then starts a fresh renderer and resets document fonts and glyph subsets for each PDF.

The worker reports image problems on stderr as `bloodpdf: warning: <index> <reason>`. The index starts at zero in each worker process. Each [reason](../docs/rendering.md#native-images) appears at most once per document. URLs, paths and image data stay out of the diagnostic.

The worker keeps one compiled stylesheet index per batch, including for invoices with long tables. It reuses the index only when all CSS sources match in order and the render options stay fixed. Documents with `@font-face` or container queries bypass reuse. The DOM, computed styles and layout stay local to each document.

## Rebuild after editing

Install the [Blood 0.0.25 compiler](https://github.com/anomalyco/blood/releases/tag/v0.0.25) and the platform linker on a development machine. From this directory, on Linux x64 with musl-dev and lld installed, run

```sh
blood test
BLOOD_CPU=generic blood build bloodpdf.worker.main --release --opt 2 --lto full --target x86_64-unknown-linux-musl -o ../resources/bin/bloodpdf-linux-x64
python3 smoke.py ../resources/bin/bloodpdf-linux-x64 ../resources/bin/bloodpdf-echarts-linux-x64
```

On Linux ARM64, use `--target aarch64-unknown-linux-musl` and the `linux-arm64` suffix. For macOS, export `MACOSX_DEPLOYMENT_TARGET=14.4` and use `--target macos-arm64` or `--target macos-x64` with the matching filename. On Windows, use `$env:BLOOD_CPU = 'generic'` in PowerShell before running the build without the Linux target and with the `windows-x64.exe` suffix. Run the PHP suite from the project root after replacing the worker.

The [engine workflow](https://github.com/JoDeveloper/laravel-bloodpdf/blob/main/.github/workflows/engine.yml) builds Linux and Windows workers on their target systems. A push to a `build/engine-*` branch also commits the tested binaries back to that branch for review. Build both macOS workers on Apple Silicon. Refresh the checksums before shipping.

The [BloodPDF license](LICENSE) covers the imported core and portions of the worker. The [Blood runtime notices](runtime/) and [musl license](runtime/musl-COPYRIGHT) accompany the native binaries. The [ECharts helper](https://github.com/JoDeveloper/laravel-bloodpdf/tree/main/charts) is built separately.

## Compare Native with Chromium

From the package root, run the offline checks with Poppler installed. These verify pixels, line breaks and text extraction in Native PDFs.

```sh
php vendor/bin/phpunit tests/NativeEffectsTest.php
```

For visual comparisons, developers also need PHP GD and a local Chrome or Chromium executable. Only the reference image uses the browser. The test skips when the path is unset.

```sh
BLOODPDF_CHROME_PATH=/path/to/chromium BLOODPDF_VISUAL_REPORT=1 \
  php vendor/bin/phpunit tests/NativeVisualTest.php
```

The [104 fixtures](../tests/Fixtures/css/cases.json) use embedded CSS compiled with Tailwind CSS 4.3.5. Each Native PDF must have one page. Poppler rasterizes that page at 96 dpi. The test compares it with a Chromium screenshot at the same dimensions with print media enabled. The default limit is a mean absolute difference of 2 per RGB channel on a 0–255 scale over the entire page. Text fixtures specify individual tolerances for font metrics and antialiasing. This checks regressions in these examples, without claiming pixel equality on arbitrary pages.
