#!/bin/sh
# Build for this Linux/macOS host, or pass "windows" to cross-compile on Linux.
set -eu
cd "$(dirname "$0")"
src=$PWD
out=${1:?Usage: build.sh OUTPUT [windows]}
case "$out" in /*) ;; *) out="$OLDPWD/$out" ;; esac
build=$(mktemp -d)
trap 'rm -rf "$build"' EXIT
cd "$build"
qjs=quickjs-2026-06-04
if [ -n "${CHART_SOURCES:-}" ]; then
    cp "$CHART_SOURCES/$qjs.tar.xz" "$CHART_SOURCES/echarts.min.js" .
else
    curl -fsSL --retry 3 "https://bellard.org/quickjs/$qjs.tar.xz" -o "$qjs.tar.xz"
    curl -fsSL --retry 3 https://cdn.jsdelivr.net/npm/echarts@6.0.0/dist/echarts.min.js -o echarts.min.js
fi
if command -v sha256sum >/dev/null; then
    sha256sum -c "$src/SHA256SUMS"
else
    shasum -a 256 -c "$src/SHA256SUMS"
fi
tar -xf "$qjs.tar.xz"
cp "$src/render.mjs" .
if [ "${2:-}" = windows ]; then
    make -C "$qjs" -j4 CONFIG_WIN32=y host-qjsc libquickjs.a
    "$qjs/host-qjsc" -s -e -m -o render.c render.mjs
    x86_64-w64-mingw32-gcc -O2 -static -s -I"$qjs" render.c "$qjs/libquickjs.a" -lm -lpthread -o "$out"
else
    make -C "$qjs" -j4 qjsc libquickjs.a
    "$qjs/qjsc" -s -e -m -o render.c render.mjs
    if [ "$(uname -s)" = Darwin ]; then
        cc -O2 -I"$qjs" render.c "$qjs/libquickjs.a" -lm -lpthread -o "$out"
    else
        cc -O2 -static -s -I"$qjs" render.c "$qjs/libquickjs.a" -lm -lpthread -ldl -o "$out"
    fi
fi
