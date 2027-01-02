# Changelog

## Unreleased

- Reuse the scoped worker for full-layout documents with footnotes, running elements, cross-references or target references. On an Apple M4, a paged-media export fell from 3.48 ms to 0.14 ms per export (24×). See [full-layout documents on the reused worker](benchmarks/README.md#full-layout-documents-on-the-reused-worker).
- Cache rendered chart SVGs within the PHP process, up to 16 charts or 2 MiB. Repeated identical `Pdf::chart()` calls skip the renderer process: on an Apple M4, a native chart call fell from 3.11 ms to 0.26 ms and the PHP fallback from 21.57 ms to 0.27 ms. See [cached chart SVGs](benchmarks/README.md#cached-chart-svgs).

## v2.9.0

- Fetch independent remote route assets in parallel instead of one at a time. Images, stylesheets, fonts and CSS `url()` files keep the existing host allow-list, DNS pinning, redirect checks and download budgets. On 30–150 ms RTT links with 5–32 same-host images, full route exports were 2.2–4.7× faster with identical PDFs. See [remote route assets](benchmarks/README.md#remote-route-assets).
- Cache decoded WOFF2 fonts for the current PHP process, up to 16 fonts or 4 MiB. Repeated route exports skip decoding: on an Apple M4, a native route export fell from 6.7 ms to 2.2 ms and the PHP fallback from 1,026.6 ms to 804.9 ms. See [cached WOFF2 decoding](benchmarks/README.md#cached-woff2-decoding).
- Refresh the published native, worker, PHP table and 12-package comparison figures for Laravel BloodPDF on BloodPDF 1.8.2. See [benchmarks](benchmarks/README.md).

## v2.8.0

- Add `PaperFormat`, `PaperUnit` and `PdfStandard` enums plus a `PaperSize` value object for `format()`, `paperSize()`, `margins()` and `pdfStandard()`. Existing strings and numbers keep working. See [paper sizes](docs/rendering.md#paper-sizes).

## v2.7.0

- Upgrade all five native workers, the PHP renderer and the playground to [BloodPDF 1.8.2](https://github.com/ilyasakin/bloodpdf/releases/tag/v1.8.2) with Blood 0.0.30. The engine updates table pagination and layout, and the reviewed PHP translator shortcuts were updated for the new compiler. Existing table fast paths and PDF output were re-verified.
- Add `pdfStandard()`, `lang()`, `title()`, `author()`, `creationDate()` and `attach()` for PDF/A-2, PDF/A-3, PDF/UA-1, document metadata and Factur-X, ZUGFeRD or XRechnung electronic invoices. The native worker and the PHP renderer produce identical files. See [PDF standards, metadata and attachments](docs/rendering.md#pdf-standards-metadata-and-attachments).
- Reuse one HTTPS connection cache for remote route assets. Files from the same allowed host skip a new TCP and TLS handshake after the first transfer. See [remote route assets](benchmarks/README.md#remote-route-assets).
- Reuse the bundled worker for documents with headers, footers or registered fonts. Matching templates and unchanged font files share the scoped worker and restart it when they change, instead of starting a process for every export. On an Apple M4, an 8-item invoice with a page-number footer fell from 3.60 ms to 0.23 ms per export. See [templates and fonts on the reused worker](benchmarks/README.md#templates-and-fonts-on-the-reused-worker).

## v2.6.1

- Speed up regular PHP rendering for short tables with 1–127 rows. The direct renderer now mirrors the engine’s regular layout, so an 8-item invoice falls from 97 ms to 0.9 ms and peak PHP allocation from 48 to 14 MiB. Output stays byte identical to the general engine. See [short PHP tables](benchmarks/README.md#short-php-tables).
- Keep worker reuse and batch rendering when `BLOODPDF_BINARY` points at the bundled executable. Other custom executables keep their previous behavior. See [explicit path to the bundled binary](benchmarks/README.md#explicit-path-to-the-bundled-binary).

## v2.6.0

- Speed up regular PHP rendering for simple two-column A4 tables with 128–2,048 rows. Compatible documents render directly without loading the general PHP engine or preparing a template.

- Upgrade all five native workers, the PHP renderer and the playground to [BloodPDF 1.8.1](https://github.com/ilyasakin/bloodpdf/releases/tag/v1.8.1). The engine bounds work during parsing, layout and PDF generation and rejects malformed image data. Existing image and PDF byte limits still apply.
- Add [`Pdf::preparedBatch()`](docs/rendering.md#prepared-php-batches) for PHP exports that share a layout and change only fixed-width digits. Incompatible documents render normally. Existing batch calls and native workers keep their current behavior.

## v2.5.1

- Speed up [small invoices and large tables](benchmarks/README.md) in the PHP renderer. Compared with v2.5.0, median render time fell by 16.6% for eight items and 7.8% for 1,000 items. All 117 benchmark PDFs matched v2.5.0 byte for byte.

## v2.5.0

- Upgrade the native workers and PHP renderer to [BloodPDF 1.8.0](https://github.com/ilyasakin/bloodpdf/releases/tag/v1.8.0). The update improves pagination for large tables, supports tabular figures and keeps short CSS page sizes for labels.
- Reuse a bundled worker for compatible exports within a Laravel request or queue job on Linux and macOS. Set `BLOODPDF_REUSE_WORKER=false` to [start a new process for each export](docs/rendering.md#repeated-exports).
- Speed up large tables in both renderers by reusing cell measurements, styles and collapsed borders. Native workers use profile-guided builds, and the PHP renderer inlines checked memory reads and integer operations. See the [invoice benchmarks](benchmarks/README.md).
- Reduce the PHP renderer’s peak memory by sharing infrequent reads and repeated writes. The restricted-host chart and WOFF2 test now checks that peak allocation stays below 50 MiB.
- Limit each PDF to 16 MiB across fresh, reusable, batch and PHP renderers. Count inline assets and bound image decoding and retention. See the [rendering limits](docs/rendering.md).

## v2.4.0

- Generate PDFs on shared hosting with [the built-in PHP renderer](https://jodeveloper.github.io/laravel-bloodpdf/#permissions). It activates automatically when process functions are disabled or bundled executables are unavailable. Set `BLOODPDF_RUNTIME=php` to select it explicitly.
- Render supported Chart.js and ECharts configurations as SVG and decode static TrueType WOFF2 fonts in PHP. The PHP decoder supports up to 2 MiB per font, compressed and decoded.
- Load the PHP engine on demand, share memory checks and render batches one document at a time. Existing installations keep using the faster executable when available.

## v2.3.0

- `Pdf::route()` automatically decodes WOFF2 fonts with TrueType outlines using the bundled decoder. Local fonts work offline.
- Allow [remote stylesheets, images and fonts](docs/rendering.md#remote-assets) from trusted HTTPS hosts with `BLOODPDF_REMOTE_ASSET_HOSTS`. Downloads are off by default.
- Browse the [documentation and PDF demos](https://jodeveloper.github.io/laravel-bloodpdf/), including an [English and Arabic boarding pass](https://jodeveloper.github.io/laravel-bloodpdf/?demo=webfonts) with embedded web fonts.

## v2.2.0

- `Pdf::route()` now includes [local stylesheets, compiled Tailwind, images and supported fonts](docs/rendering.md#automatic-route-assets) automatically. Your existing Blade page stays unchanged.
- If the Vite development server is running, route exports use the latest local build when available. Deploy an up-to-date manifest and compiled assets with your app.

## v2.1.0

- [Export an existing Laravel page](docs/rendering.md#export-a-laravel-route) with `Pdf::route()`. Pass a route name and parameters or a URL from Laravel’s `route()` helper. Laravel runs the page’s middleware and route bindings with the current user and session.

## v2.0.1

- Open the report, invoice and sales dashboard PDFs from the README. Composer now includes the [demo guide](docs/demos/README.md), all three Blade templates, rendered PDFs and PNG previews.
- Added the [rendering guide](docs/rendering.md) to Composer’s documentation metadata.
- Native workers and runtime requirements are unchanged from v2.0.0.

## v2.0.0

Laravel BloodPDF now renders PDFs and charts with PHP and the bundled native BloodPDF engine. Read the [upgrade guide](docs/rendering.md#upgrade-from-1x) before migrating from 1.x.

- Automate upstream core merges, rebuild all five native workers and run the full Laravel test matrix for each new stable BloodPDF release. [Update pull requests](docs/upstream.md) include the verified binaries and checksums. Conflicts and failed checks produce a report-only draft.
- Upgrade the bundled native core to [BloodPDF v1.7.0](https://github.com/ilyasakin/bloodpdf/releases/tag/v1.7.0). Include its [resource-consumption fixes](https://github.com/ilyasakin/bloodpdf/security/advisories/GHSA-p2gf-75jv-mwgm), PNG and SVG limits, PDF link filtering and rendering optimizations.
- Use [footnotes, running elements, named strings, cross-references, leaders, CSS bookmarks and numbered page selectors](examples/paged-media.blade.php) in Blade. Long tables with late footnotes use full-document pagination, including in mixed batches.
- Check page breaks after upgrading. The engine corrects the usable height on A4 landscape and A5, table painting and text measurement. It also fixes rounded borders and page-top margins.
- **Breaking change** BloodPDF is now the only renderer. Remove `->browser()`, `->exact()`, `Pdf::url()`, screenshot and readiness options, and the two browser-based Spatie drivers. Render trusted HTML or Blade with the default facade or Spatie's `bloodpdf` driver. Replace JavaScript charts with inline SVG or `Pdf::chart()`.
- Drop the Chrome PHP client, browser downloads and the PHP sockets requirement. Remove obsolete `BLOODPDF_MODE` and browser settings from published configuration. The existing `->native()` remains valid.
- Use `->tagged()` to include document structure and `->scale(0.8)` to scale content while keeping the paper size. Both options work with Spatie and in batches. Headings create bookmarks automatically.
- Accept `->paperSize('4in 6in')` and `->paperSize('4in,6in')` on the BloodPDF facade. The numeric form still works.
- Use `->precisePaperSize()` for measured stock to keep fractional PDF points instead of rounding to a 300 dpi grid.
- Pass static Chart.js-style arrays to `Pdf::chart()` for all eight built-in types. The [Blade gallery](examples/chart-types.blade.php) includes scatter, bubble, radar, polar area, bar, line, pie and doughnut charts. Use mixed datasets, custom markers and concentric rings.
- Use [logarithmic and time scales, multiple axes, stacked lines and area fills](examples/advanced-charts.blade.php). Style individual markers, bar corners, dashed strokes and stepped or monotone curves with PHP arrays.
- Add [native gradients, seven repeating patterns and split area fills](examples/chart-extensions.blade.php). Lines can use different sample dates. Register PHP chart controllers and calendar adapters with `Pdf::registerChartController()` and `Pdf::registerChartDateAdapter()`.
- Add [image patterns and PHP chart plugins](examples/chart-plugins.blade.php). Use `ChartImage::pattern()` for PNG and JPEG fills and `Pdf::registerChartPlugin()` for static drawing hooks. Configure data labels on all eight chart types and annotations on Cartesian charts.
- **Chart migration** The Blood worker replaces the QuickJS and Apache ECharts helper. Existing `series` arrays can use the [native options](docs/rendering.md#native-charts). Unsupported settings raise an exception. Remove `BLOODPDF_CHARTS_BINARY`. The `bloodpdf:install-charts` command now verifies the main worker and its checksum.

## v1.9.0

- Upgrade Native to [BloodPDF 1.6.0](https://github.com/ilyasakin/bloodpdf/releases/tag/v1.6.0). Nested Flexbox columns need fewer layout passes. Headers and footers position elements with CSS `bottom` more accurately.
- Improve Syriac text shaping and preserve complete emoji sequences when searching or copying text.
- Add A0, A1, A2, A6, Tabloid and Ledger in Native. Set custom dimensions directly and choose whether CSS or the requested paper size takes priority with [`preferCssPageSize()`](docs/rendering.md#paper-sizes).
- Round Native paper sizes like Chromium. Check page breaks when upgrading. Exact keeps screenshot dimensions at 96 dpi.
- Rebuild the PDF and chart workers for Linux and macOS on x64 and ARM64, and Windows on x64.
- [Review upstream releases](docs/upstream.md) on every push to `main` and twice an hour. Automatic runs open draft reports and flag conflicts for review.

## v1.8.2

- Upgrade Native to [BloodPDF 1.5.4](https://github.com/ilyasakin/bloodpdf/releases/tag/v1.5.4). Stacked labels take the width of the widest item, HTML table rules draw borders and transparent text stays searchable. The engine limits repeated expansion of CSS variables and SVG references.
- Fix a [blank final page](docs/rendering.md#paper-sizes) caused by small amounts of whitespace on custom Browser paper sizes.
- Rebuild the PDF and chart workers for Linux and macOS on x64 and ARM64, and Windows on x64.
- [Check upstream releases hourly](docs/upstream.md). Each new stable version gets its own report. Conflicts fail the check and list the files that need attention.

## v1.8.1

- Upgrade to [BloodPDF 1.5.2](https://github.com/ilyasakin/bloodpdf/releases/tag/v1.5.2). Native print margins now round down to whole points like Chromium. CSS `@page` margins keep their existing precision.
- Show alt text for missing images and remove the gap for unsized images with `alt=""`. [Listen for image warnings](docs/rendering.md#native-images) in single exports and batches.
- Rebuild the PDF and chart workers for Linux and macOS on x64 and ARM64, and Windows on x64.
- Check for upstream releases in [GitHub Actions](docs/upstream.md). Maintainers review changes before shipping them.

## v1.8.0

- Repeat [Blade or HTML headers and footers](docs/rendering.md#headers-footers-and-page-numbers) in Native without Chrome. Use `@pageNumber` and `@totalPages` with either Laravel facade. Page counts restart for each PDF in a batch.
- Upgrade to [BloodPDF 1.5.1](https://github.com/ilyasakin/bloodpdf/releases/tag/v1.5.1) for fixed and absolute positioning in templates and page breaks on the first row of a table body.
- Rebuild the Native renderers for Linux and macOS on x64 and ARM64, and Windows on x64.

## v1.7.0

- Fix Tailwind v4 gradient directions, color interpolation, rings and print media variants in Native.
- Render text shadows, text blur, gradient masks and borders, background blending and simple backdrop filters.
- Balance short headings, lay out vertical labels and project 3D rotations onto the page. See [the supported effects and limits](docs/rendering.md#native-css-effects).
- Rebuild all five Native renderers and add 104 visual comparisons with Chromium. Native still runs offline without a browser.

## v1.6.1

- Speed up large Native invoices by reducing repeated work in table layout, text measurement and PDF compression. Long tables now reuse matching stylesheets in a batch.
- Keep right-aligned totals inside the page after long tables, including when the document has custom margins or padding.
- Simplify the [getting started guide](README.md#download-your-first-invoice) with a working Blade invoice and a Spatie example.

## v1.6.0

- Upgrade the embedded engine to [BloodPDF 1.5.0](https://github.com/ilyasakin/bloodpdf/releases/tag/v1.5.0). Native now handles `color-mix()`, container queries, escaped CSS class names and page breaks between table bodies.
- Fix a Flexbox regression that stacked cards on extra pages when `<body>` was the flex container. Preserve inline body styles when setting a custom paper size.
- Reuse matching stylesheets across consecutive PDFs in `Pdf::nativeBatch()`. Each invoice keeps its own text, layout and font subsets.

## v1.5.0

- Browser and Exact automatically download and verify Chrome Headless Shell when no local browser is available. Both modes reuse the same private copy.
- The first download requires PHP `zip` and internet access. Native stays offline.
- [Prepare the browser during deployment](https://github.com/JoDeveloper/laravel-bloodpdf/blob/v1.9.0/docs/rendering.md#browser-and-exact) with `php artisan bloodpdf:prepare-browser`. Set `BLOODPDF_BROWSER_AUTO_DOWNLOAD=false` to disable downloads during rendering.

## v1.4.0

- Browser and Exact now control Chrome or Chromium directly from PHP. All three BloodPDF modes work without Node.js, Puppeteer or Browsershot.
- The included PHP driver requires the sockets extension. If Puppeteer supplied your browser, [check the Chrome path](https://github.com/JoDeveloper/laravel-bloodpdf/blob/v1.9.0/docs/rendering.md#set-up-the-engines) before upgrading. Native still works without a browser.

## v1.3.0

- Export keyed HTML strings as separate PDFs with `Pdf::nativeBatch()`. Pass a lazy collection to process large exports in groups.
- Reuse the Native worker and configured fonts across up to 32 documents on Linux, macOS and Windows. Each PDF keeps its own styles, pages and font subsets.

## v1.2.0

- Bundle our editable BloodPDF engine and prebuilt PDF and ECharts workers for Linux, macOS and Windows. Native works offline after Composer installation.
- Handle `oklch()` in the engine. Keep custom executable paths and support for older published config files.
- Use `bloodpdf:install-charts` as an optional offline check. Existing deployments can drop the command.

## v1.1.0

- Render Apache ECharts bar, line, pie and doughnut charts as vector SVG in Blade with `Pdf::chart()`. Works with Native and Spatie's `bloodpdf` driver.
- Install the optional prebuilt chart helper for Linux, macOS and Windows with `php artisan bloodpdf:install-charts`. Each download is checked against a pinned SHA-256 hash.

## v1.0.1

- Render literal `oklch()` colors with the standard BloodPDF CLI in Native mode and Spatie's `bloodpdf` driver.

## v1.0.0

- Export Blade views and HTML with BloodPDF, Chromium or a single-page screenshot.
- Render trusted URLs and wait for JavaScript charts before capture.
- Save to Laravel disks, download a PDF or display it inline.
- Use all three modes as optional Spatie Laravel PDF drivers.
