# WOFF2 decoder

This small Rust program reads one WOFF2 font from standard input and writes a
TrueType font to standard output. It accepts fonts with TrueType outlines,
limits input and declared output to 12 MiB, and exits with an error for invalid
or unsupported fonts.

## Rebuild the bundled binaries

Use Rust 1.100.1 with the targets below. Linux targets are static musl builds.
These commands assume a macOS host with LLVM-MinGW on the path.

```sh
export MACOSX_DEPLOYMENT_TARGET=14.4
export CARGO_TARGET_AARCH64_UNKNOWN_LINUX_MUSL_LINKER=rust-lld
export CARGO_TARGET_X86_64_UNKNOWN_LINUX_MUSL_LINKER=rust-lld
export CARGO_TARGET_X86_64_PC_WINDOWS_GNULLVM_LINKER=x86_64-w64-mingw32-clang
cargo build --release --locked \
  --target aarch64-apple-darwin \
  --target x86_64-apple-darwin \
  --target aarch64-unknown-linux-musl \
  --target x86_64-unknown-linux-musl \
  --target x86_64-pc-windows-gnullvm
```

Copy each resulting
`target/<triple>/release/bloodpdf-woff2` into the matching name in
`resources/woff2/bin`. The Windows filename ends in `.exe`. From that
directory, run these commands to refresh and check the manifest.

```sh
shasum -a 256 woff2-* > ../SHA256SUMS
shasum -a 256 -c ../SHA256SUMS
```

Third-party license texts for the decoder and its static runtime are in
`resources/woff2`.
