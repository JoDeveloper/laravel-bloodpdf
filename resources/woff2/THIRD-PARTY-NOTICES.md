# WOFF2 decoder notices

The bundled decoder is built from the Rust source in `engine/woff2`.

| Component | Version | License |
| --- | --- | --- |
| wuff | 0.2.10 | MIT |
| bytes | 1.12.2 | MIT |
| brotli-decompressor | 6.4.2 | BSD-3-Clause and MIT |
| alloc-no-stdlib | 3.0.0 | BSD-3-Clause |
| Rust standard library | 1.100.1 | MIT or Apache-2.0 |
| musl C library, for Linux binaries | Rust target toolchain | MIT, with component notices in `LICENSE-musl` |

The corresponding license texts are included beside this file. The Windows
binary is linked with LLVM-MinGW. The macOS and Linux binary output uses the
platform's system libraries or static musl as shown by the target triple.

The [Brotli static dictionary](../../engine/runtime/THIRD-PARTY-NOTICES.md#brotli-rfc-7932-static-dictionary--mit-license)
is copyright the Brotli Authors and is distributed under the
[MIT license](../../engine/runtime/THIRD-PARTY-NOTICES.md#mit-license).
