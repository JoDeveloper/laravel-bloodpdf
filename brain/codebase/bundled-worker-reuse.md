# Bundled Worker Reuse

- `NativeRenderer::usesBundledBinary()` is true when `binary` is null or `bloodpdf`, and when an explicit path's `realpath` equals `BundledBinaries::bloodpdf()`. The result is cached per renderer.
- Bundled mode enables `NativeWorker` reuse (Linux/macOS only, scoped per request or job), `--batch` grouping in `nativeBatch()`, `selectLayout()` full-layout hints and native colour handling. Other custom binaries keep the conservative path: fresh process per export, `NativeColors::convert()`, no worker.
- `NativeWorker::supports()` refuses Windows, `--full-layout`, and template prefix plus HTML over 2 MiB. Header/footer templates (`--templates`) and registered fonts (`--font`) share the worker: the prefix is written once after startup and the worker restarts when arguments, prefix or a font file's mtime/size change. The worker rotates after 32 documents or 2 MiB of HTML (prefix included).
- PHP fallback (`BLOODPDF_RUNTIME=php`, or no executable): `NativeRenderer::phpOutput()` tries the direct table renderer first ([[codebase/php-table-direct-renderer]]), then `NativeRuntime::renderPdf()`.
