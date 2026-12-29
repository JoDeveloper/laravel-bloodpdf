# Native renderer

Edit `core/src/` here to change HTML, CSS, SVG, layout or PDF output. The source comes from [BloodPDF 1.2.3](https://github.com/ilyasakin/bloodpdf/tree/81c2f860017938bfefe3e6765450b42bb8d2ca46) with [our OKLCH and RGB changes](https://github.com/JoDeveloper/bloodpdf/tree/ea49e76cacf9232914ae1953f7a0394689a0c284/core). The package builds directly from this directory. No upstream checkout or release is needed.

`worker/src/main.blood` calls the core streaming renderer. Laravel passes page settings and local font paths as arguments, writes HTML to stdin and reads PDF bytes from stdout. The worker has no file output or remote resource loader.

With `--batch 1`, each HTML input and each PDF output starts with a four-byte unsigned big-endian byte count. EOF between documents ends the batch. An incomplete header or document exits with code 2. The worker parses configured fonts once, then starts a fresh renderer and resets document fonts and glyph subsets for each PDF.

## Rebuild after editing

Install the [Blood 0.0.25 compiler](https://github.com/anomalyco/blood/releases/tag/v0.0.25) and the platform linker on a development machine. From this directory, on Linux x64 with musl-dev and lld installed, run

```sh
blood test
BLOOD_CPU=generic blood build bloodpdf.worker.main --release --opt 2 --lto full --target x86_64-unknown-linux-musl -o ../resources/bin/bloodpdf-linux-x64
python3 smoke.py ../resources/bin/bloodpdf-linux-x64 ../resources/bin/bloodpdf-echarts-linux-x64
```

On Linux ARM64, use `--target aarch64-unknown-linux-musl` and the `linux-arm64` suffix. For macOS, export `MACOSX_DEPLOYMENT_TARGET=14.4` and use `--target macos-arm64` or `--target macos-x64` with the matching filename. On Windows, use `$env:BLOOD_CPU = 'generic'` in PowerShell before running the build without the Linux target and with the `windows-x64.exe` suffix. Run the PHP suite from the project root after replacing the worker.

The [engine workflow](https://github.com/JoDeveloper/laravel-bloodpdf/blob/main/.github/workflows/engine.yml) builds Linux and Windows workers on their target systems. A push to a `build/engine-*` branch also commits the tested binaries back to that branch for review. Build both macOS workers on Apple Silicon. Refresh the checksums before shipping.

The [BloodPDF license](LICENSE) covers the imported core and portions of the worker. The [Blood runtime notices](runtime/) and [musl license](runtime/musl-COPYRIGHT) accompany the native binaries. The [ECharts helper](https://github.com/JoDeveloper/laravel-bloodpdf/tree/main/charts) is built separately.
