#!/bin/sh
set -eu
here=$(cd "$(dirname "$0")" && pwd)
root=$(cd "$here/../.." && pwd)
dest="$root/docs/playground/vendor/woff2"
work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT
cd "$work"
cp "$root/engine/woff2/Cargo.toml" "$root/engine/woff2/Cargo.lock" .
mkdir src
cp "$here/woff2.rs" src/lib.rs
printf '\n[lib]\ncrate-type = ["cdylib"]\n' >> Cargo.toml
export CARGO_ENCODED_RUSTFLAGS
CARGO_ENCODED_RUSTFLAGS=$(printf '%s\037%s\037%s' \
  "--remap-path-prefix=${CARGO_HOME:-$HOME/.cargo}=/cargo" "--remap-path-prefix=$work=/src" '-Clink-arg=--max-memory=67108864')
cargo build --locked --release --target wasm32-unknown-unknown
mkdir -p "$dest"
install -m 644 target/wasm32-unknown-unknown/release/bloodpdf_woff2.wasm "$dest/decode.wasm"
for name in wuff bytes alloc-no-stdlib brotli-decompressor rust rust-apache; do
  cp "$root/resources/woff2/LICENSE-$name" "$dest/"
done
