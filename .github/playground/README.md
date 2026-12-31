# Documentation playground

GitHub Pages serves `docs/playground/` from `main`. Editing requires no account or server process. The browser loads a WebAssembly build of [our core](../../engine/core), creates an isolated instance per edit and passes the PDF bytes to PDF.js. Only the theme preference persists. The playground and build tools are excluded from Git archives used for Composer distributions.

## Rebuild after changing the core

Use Blood 0.0.25 on PATH, LLVM lld with WebAssembly support or Rust's bundled rust-lld, and Node.js 22.7+ for the smoke test. Run these commands from the repository root.

```sh
.github/playground/build.sh
node .github/playground/check.mjs
php -S 127.0.0.1:8000 -t docs
```

The build copies the checked-out engine into a temporary workspace. It checks for zero host imports and renders all three examples before installing `docs/playground/bloodpdf.wasm`. To compare the PDFs byte for byte, set `BLOODPDF_COMPARE_WORKER` to the absolute path of the bundled worker for your platform. Commit the binary with the change. The [BloodPDF license](../../docs/playground/LICENSE) and [runtime notices](../../docs/playground/vendor/blood) accompany the compiled engine.

Open [the playground](http://127.0.0.1:8000/playground/) over HTTP. Check that changing the invoice heading and accent color updates the PDF. Download it and select the new heading. Try page two of the report, reset, an empty editor, both themes and a phone viewport. Switching examples should retain edits within the tab. Verify that the browser never requests URLs entered in the editor.

## Preview dependency

Mozilla PDF.js comes from the `pdfjs-dist@6.5.438` npm package. The [vendored files](../../docs/playground/vendor/pdfjs) include `build/pdf.min.mjs`, `build/pdf.worker.min.mjs`, `standard_fonts/` and `LICENSE`. Keep the worker, font licenses and main module together when updating. The renderer works independently of PDF.js, so a browser unable to paint the canvas can still download the PDF.
