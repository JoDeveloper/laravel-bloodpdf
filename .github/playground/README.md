# Documentation playground

GitHub Pages serves `docs/playground/` from `main`. Editing requires no account or server process. The browser loads a WebAssembly build of [our core](../../engine/core), creates an isolated instance per edit and passes the PDF bytes to PDF.js. Only the theme preference persists. The playground and build tools are excluded from Git archives used for Composer distributions.

## Rebuild after changing the core

Use Blood 0.0.25 on PATH, LLVM lld with WebAssembly support or Rust's bundled rust-lld, and Node.js 22.7+ for the smoke test. Run these commands from the repository root.

```sh
.github/playground/build.sh
node .github/playground/check.mjs
php -S 127.0.0.1:8000 -t docs
```

The build copies the checked-out engine into a temporary workspace. It checks for zero host imports and renders the raw HTML of each example before installing `docs/playground/bloodpdf.wasm`. Run the feature checks below to exercise the browser preparation steps. To compare the PDFs byte for byte, set `BLOODPDF_COMPARE_WORKER` to the absolute path of the bundled worker for your platform. Commit the binary with the change. The [BloodPDF license](../../docs/playground/LICENSE) and [runtime notices](../../docs/playground/vendor/blood) accompany the compiled engine.

Open [the playground](http://127.0.0.1:8000/playground/) over HTTP. Check that changing the invoice heading and accent color updates the PDF. Download it and select the new heading. Try page two of the report, reset, an empty editor, both themes and a phone viewport. Switching examples should retain edits within the tab. Verify that the browser waits for **Load files** before requesting any remote URL in the editor.

## Preview dependency

Mozilla PDF.js comes from the `pdfjs-dist@6.5.438` npm package. The [vendored files](../../docs/playground/vendor/pdfjs) include `build/pdf.min.mjs`, `build/pdf.worker.min.mjs`, `standard_fonts/` and `LICENSE`. Keep the worker, font licenses and main module together when updating. The renderer works independently of PDF.js, so a browser unable to paint the canvas can still download the PDF.

## Tailwind CSS

The playground includes a lazy-loaded Tailwind CSS 4.3.3 compiler. It generates utilities from literal HTML `class` attributes without a Node.js install or network request. Add theme values with `@theme` in the CSS editor. Preflight is disabled so the renderer's HTML defaults stay intact. The compiler loads only when the submitted HTML has classes.

The browser build is the `tailwindcss-in-browser` 0.7.0 package. See [vendored licenses and scope](../../docs/playground/vendor/tailwind/README.md). JavaScript plugins, imports and dynamically assembled class names are not loaded. Utilities render according to BloodPDF's supported CSS properties.

Run `node .github/playground/tailwind-check.mjs` with Poppler’s `pdftotext` on PATH to check utility generation, custom `@theme`, class limits and rendered text.

## Chart.js

The [Chart.js browser bundle](../../docs/playground/vendor/charts/README.md) draws charts on an OffscreenCanvas in the worker. The parser accepts literal settings and never evaluates editor JavaScript. Each chart becomes an inline PNG in the HTML used for both the PDF and **Copy code**.

Run `node .github/playground/charts/check.mjs` with Playwright Core and Chromium available. To reuse existing installations set `PLAYWRIGHT_CORE` to the path of `playwright-core/index.mjs` and `CHROMIUM_PATH` to the browser executable. The test verifies chart colors in the PDF.js preview and rejection of dynamic settings.

## Remote images and fonts

The worker fetches approved HTTPS URLs with CORS, without credentials, referrers or redirects. A linked stylesheet can add font candidates for review. Only supported font declarations are embedded. Approved file contents stay in worker memory while the URL is in the document. The original input limit is 256 KiB. Compiled CSS, charts and loaded files must fit within a 6 MiB prepared document.

Run `node .github/playground/asset-check.mjs` to test approval, retry, size limits and actual WOFF2 embedding offline. The test supplies local files in place of network responses. To rebuild the decoder, use Rust with the WebAssembly target and run the commands below. The script uses the package’s [locked decoder dependencies](../../engine/woff2/Cargo.lock) and copies their licenses.

```sh
rustup target add wasm32-unknown-unknown
.github/playground/build-fonts.sh
node .github/playground/asset-check.mjs
```
