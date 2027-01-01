#!/bin/sh
set -eu
here=$(cd "$(dirname "$0")" && pwd)
tmp=$(mktemp -d)
trap 'rm -rf "$tmp"' EXIT
version=a47a3abdba42273c1bb577a1f03c98d2460c1e10
if [ -z "${WASM2PHP:-}" ]; then
    git init -q "$tmp/compiler"
    git -C "$tmp/compiler" fetch -q --depth=1 https://github.com/naokin0415/opentype-shaper.git "$version"
    git -C "$tmp/compiler" checkout -q FETCH_HEAD -- tools/wasm2php.php tools/wasm2php-runtime.php.inc wasm/waddiwasi
    WASM2PHP=$tmp/compiler
fi
test "$(git -C "$WASM2PHP" rev-parse --verify HEAD 2>/dev/null || git -C "$WASM2PHP" rev-parse FETCH_HEAD)" = "$version"
mkdir "$tmp/tools"
cp -R "$WASM2PHP/wasm" "$tmp/"
cp "$WASM2PHP/tools/wasm2php-runtime.php.inc" "$tmp/tools/"
# Match the decoder's CopySign spelling and omit the notice for the unrelated shaping library.
sed -e 's/Copysign/CopySign/g' -e 's/^const NOTICE = .*/const NOTICE = "";/' \
    "$WASM2PHP/tools/wasm2php.php" > "$tmp/tools/wasm2php.php"
python3 "$here/memory.py" "$tmp/tools/wasm2php.php" "$tmp/tools/wasm2php-runtime.php.inc"
php -d memory_limit=1G "$tmp/tools/wasm2php.php" "$1" "$tmp/module.php" "JoDeveloper\\LaravelPdf\\Generated\\$2"
if [ "$2" = Engine ]; then
    # Count load sites once at build time. Neither counters nor training data
    # are needed in the distributed renderer.
    python3 -B "$here/split.py" "$tmp/module.php" "$tmp/profile" --train
    php -d memory_limit=256M -d opcache.enable_cli=0 "$here/profile.php" "$tmp/profile/runtime.php" "$tmp/reads.json"
    python3 -B "$here/split.py" "$tmp/module.php" "$3" "$tmp/reads.json"
else
    python3 -B "$here/split.py" "$tmp/module.php" "$3"
fi
