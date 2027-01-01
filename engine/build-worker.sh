#!/usr/bin/env bash
# Run from engine/. The instrumented worker and its profile stay in the
# build directory. Only the second build is packaged.
set -euo pipefail
blood=$1
output=$2
shift 2
build=("$blood" build bloodpdf.worker.main --release --opt 3 --lto full)
profile=$(mktemp -d)
trap 'rm -rf "$profile"' EXIT
trainer="$profile/worker"
profdata=(llvm-profdata)
training_target=("$@")
case "$(uname -s)" in
  Darwin) profdata=(xcrun llvm-profdata) ;;
  Linux)
    # Collect counts on the host with clang's profiling runtime. Keep the
    # shipping binary statically linked to musl.
    training_target=()
    if command -v llvm-profdata-18 >/dev/null; then profdata=(llvm-profdata-18); fi
    ;;
  MINGW*|MSYS*) trainer="$trainer.exe" ;;
esac

"${build[@]}" "${training_target[@]}" --pgo "generate=$profile" -o "$trainer"
php smoke.php "$trainer"
php profile.php | "$trainer" --stdin --output - --page-size A4 --margin 12mm > "$profile/report.pdf"
test -s "$profile/report.pdf"
"${profdata[@]}" merge -output="$profile/worker.profdata" "$profile"/*.profraw
"${build[@]}" "$@" --pgo "use=$profile/worker.profdata" -o "$output"
