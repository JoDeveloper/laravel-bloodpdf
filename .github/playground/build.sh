#!/bin/sh
set -eu
here=$(cd "$(dirname "$0")" && pwd)
root=$(cd "$here/../.." && pwd)
work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT
cp -R "$root/engine/core" "$here/wasm" "$here/workspace.blood" "$work/"
cd "$work"
BLOOD_WASM_LD="$here/wasm-ld" blood build bloodpdf.wasm \
  --target wasm32-unknown-unknown --emit cdylib --release --opt z --lto full \
  -o bloodpdf.wasm
node "$here/check.mjs" "$work/bloodpdf.wasm"
install -m 644 bloodpdf.wasm "$root/docs/playground/bloodpdf.wasm"
cp "$root/engine/LICENSE" "$root/docs/playground/"
mkdir -p "$root/docs/playground/vendor/blood"
cp "$root/engine/runtime/LICENSE" "$root/engine/runtime/THIRD-PARTY-NOTICES.md" \
  "$root/engine/runtime/UNICODE-LICENSE.txt" "$root/docs/playground/vendor/blood/"
