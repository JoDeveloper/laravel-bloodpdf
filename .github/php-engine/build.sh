#!/bin/sh
set -eu
ENGINE_DIR=$(cd "$(dirname "$0")" && pwd)
root=$(cd "$ENGINE_DIR/../.." && pwd)
ENGINE_BUILD=$(mktemp -d)
export ENGINE_BUILD ENGINE_DIR
trap 'rm -rf "$ENGINE_BUILD"' EXIT
cp -R "$root/engine/core" "$ENGINE_DIR/wasm" "$ENGINE_DIR/../playground/workspace.blood" "$ENGINE_BUILD/"
cd "$ENGINE_BUILD"
# Reuse the worker's exact option parsers and SVG implementation without its CLI.
for src in "$root"/engine/worker/src/*.blood; do
    case "${src##*/}" in
        main.blood)
            sed -n '1,/^pub fn main(/{ /^pub fn main(/!p; };/^priv fn ascii_lower(/,$p' "$src" > wasm/src/parsers.blood ;;
        chart_main.blood) sed -n '1p;/^priv fn chart_render(/,$p' "$src" > wasm/src/chart_main.blood ;;
        *_test.blood) ;;
        *) cp "$src" wasm/src/ ;;
    esac
done
BLOOD_WASM_LD="$ENGINE_DIR/linker" blood build bloodpdf.worker \
    --target wasm32-unknown-unknown --emit cdylib --release --opt z --lto full -o worker.wasm
llvm-dis pre.bc -o pre.ll
python3 "$ENGINE_DIR/scalar.py"
llc -mcpu=mvp -mattr=-simd128,+bulk-memory,+mutable-globals,+sign-ext,+nontrapping-fptoint \
    -filetype=obj -O2 -o code.o scalar.ll
"$ENGINE_DIR/../playground/wasm-ld" code.o --gc-sections --stack-first --no-entry \
    --export-if-defined=__wasm_call_ctors --export-memory -O2 --strip-all -o engine.wasm
"$ENGINE_DIR/translate.sh" engine.wasm Engine "$root/resources/php/engine"
