# Rebuild the PHP renderer

The Composer package ships generated PHP. Only maintainers need this toolchain. Rebuild after changing the embedded engine, worker parsers, chart renderer or WOFF2 decoder.

Use a Unix shell with Blood 0.0.29, LLVM 23 (including `llvm-dis` and `llc`), Rust with `rust-lld` and the `wasm32-unknown-unknown` target, Git, Python 3 and PHP 8.3 or later. The release build used Rust 1.100.1. Run these commands from the repository root.

```sh
# PDF and chart engine
.github/php-engine/build.sh

# Font decoder shared with the playground
.github/playground/build-fonts.sh
.github/php-engine/translate.sh docs/playground/vendor/woff2/decode.wasm Woff2 resources/php/woff2
```

The build reuses the [embedded engine](../../engine/) and worker source. It lowers SIMD operations before WebAssembly translation. The translator uses [wasm2php at a pinned commit](https://github.com/naokin0415/opentype-shaper/tree/a47a3abdba42273c1bb577a1f03c98d2460c1e10) and rejects modules with imports. For an offline translation, set `WASM2PHP` to a checkout of that commit.

`memory.py` shares checked memory operations. `split.py` generates classes that load on demand, limits each module to 64 MiB of linear memory and adds deadline checks in loops. PHP also needs memory for application data, code and output. The calling code releases per-document state after success or failure. OPcache can reuse the compiled classes.

`optimize.py` uses PHP integer arithmetic when the result fits in 64 bits and keeps the original wrapping arithmetic on overflow. After checking function fingerprints, the translator inlines simple integer operations and common loads in the PDF engine. It evaluates each address once and checks the full read against the current memory size. The WOFF2 decoder keeps its shared helpers. When a bulk copy or fill would exceed PHP's memory limit, the renderer writes in place in chunks of up to 64 KiB.

For handle initialization, name lookups and buffer appends, the translator checks a fingerprint of the generated arguments and function body. Appends that fit the current buffer read its header once. Growth, wide values and invalid addresses use the original checked code. BloodPDF 1.8 removes the earlier whole-document HTML scan. If the source or compiler changes a matched function, the translator keeps the original implementation. Review the new translation and test it against the original before updating a fingerprint.

## Check the generated files

Install Composer development dependencies and run both the package tests and the restricted-host check.

```sh
php vendor/bin/phpunit
php -d memory_limit=128M -d ffi.enable=0 \
  -d disable_functions=proc_open,proc_get_status,proc_close,proc_terminate \
  .github/php-engine/smoke.php
```

Commit the generated files in `resources/php` with the relevant source changes. Keep the licenses in [engine](../../engine/LICENSE), [the Blood runtime](../../engine/runtime/), [resources/php](../../resources/php/LICENSE-wasm2php) and [resources/woff2](../../resources/woff2/).
