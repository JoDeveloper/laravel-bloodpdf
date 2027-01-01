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

`optimize.py` uses PHP integer arithmetic when the result fits in 64 bits and keeps the original wrapping arithmetic on overflow. If a bulk copy or fill would put PHP above its configured limit, the renderer writes in place in chunks of up to 64 KiB. The PDF engine also uses this path when the temporary copy would push allocated memory above 48 MiB. This budget applies to temporary copies only. Larger documents can still grow linear memory.

For the PDF engine, `translate.sh` first builds a temporary module that counts memory reads while rendering the [stock report](../../engine/profile.php). The final pass inlines reads executed at least 1,024 times in that report. Other reads use shared helpers to keep the compiled PHP small. Both paths evaluate each address once and check the full read. The counters and profile stay in the temporary build directory. The WOFF2 decoder keeps its original shared helpers.

After the fingerprint checks, `compact.py` shares common sequences of checked writes and moves small, frequently referenced functions into the runtime. It folds single-use temporaries into the next expression only when the operand is evaluated unconditionally. It turns one-shot Wasm blocks into forward jumps while preserving loops and their deadline checks.

Invoice layout repeatedly copies style records that differ in only a few bytes. For copies of 128 bytes to 64 KiB, the PDF renderer compares 8 KiB windows and writes only the changed runs. It snapshots each window in the direction required for overlapping copies. Fills in the same size range skip matching bytes, and checked 64-bit stores can write zero directly. The range checks run before any writes.

For strings up to 23 bytes, the renderer uses PHP to pack the inline value, trim ASCII whitespace and lowercase ASCII letters. The generator enables these shortcuts only if all five translated functions in `SHORT_STRINGS` match their reviewed fingerprints, including both whitespace scans. Longer strings and unsupported inputs use the original translation.

At startup the engine builds its static data segment with trailing zeros and pads it on the left to the initial memory size. This avoids a second full allocation each time a warm process starts another PDF. The generator checks that the segment length matches the decoded bytes and preserves the translator’s eight guard bytes.

For handle initialization, name lookups and buffer appends, the translator checks a fingerprint of the generated arguments and function body. Appends that fit the current buffer read its header once. Growth, wide values and invalid addresses use the original checked code. BloodPDF 1.8 removes the earlier whole-document HTML scan. If the source or compiler changes a matched function, the translator keeps the original implementation. Review the new translation and test it against the original before updating a fingerprint.

## Check the generated files

Install Composer development dependencies and run the generator tests, package tests and restricted-host check.

```sh
python3 -B .github/php-engine/test_compact.py
php vendor/bin/phpunit
php -d memory_limit=50M -d ffi.enable=0 -d opcache.enable_cli=0 \
  -d disable_functions=proc_open,proc_get_status,proc_close,proc_terminate \
  .github/php-engine/smoke.php
```

The restricted-host check measures the whole PHP process, including the Composer autoloader, WOFF2 decoding, vector chart and a second document. It fails at a peak of 50 MiB or higher. Application memory and document contents affect the peak in production.

Commit the generated files in `resources/php` with the relevant source changes. Keep the licenses in [engine](../../engine/LICENSE), [the Blood runtime](../../engine/runtime/), [resources/php](../../resources/php/LICENSE-wasm2php) and [resources/woff2](../../resources/woff2/).
