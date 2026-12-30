"""Check the pinned BloodPDF core in a disposable GitHub Actions checkout."""

import json
import os
from pathlib import Path
import re
import statistics
import subprocess
import sys
import time

UPSTREAM = "ilyasakin/bloodpdf"
TAG = r"v[0-9]+\.[0-9]+\.[0-9]+"
PACKAGE = Path("package")
WORKER = PACKAGE / "resources/bin/bloodpdf-linux-x64"


def output(key, value):
    with open(os.environ["GITHUB_OUTPUT"], "a") as stream:
        print(f"{key}={value}", file=stream)


def version(tag):
    if not re.fullmatch(TAG, tag):
        raise ValueError(f"Expected a stable release tag, got {tag!r}")
    return tuple(map(int, tag[1:].split(".")))


def latest():
    releases = json.loads(subprocess.check_output([
        "gh", "api", f"repos/{UPSTREAM}/releases?per_page=100",
    ]))
    return max((r["tag_name"] for r in releases if not r["draft"] and not r["prerelease"]
                and re.fullmatch(TAG, r["tag_name"])), key=version)


def inspect():
    manifest = (PACKAGE / "engine/core/package.blood").read_text()
    base = "v" + re.search(r'version:\s*"([^"]+)"', manifest)[1]
    candidate = os.getenv("CANDIDATE_TAG") or latest()
    if version(candidate) <= version(base):
        print(f"Embedded BloodPDF {base} is up to date with {candidate}.")
        return

    if os.environ["GITHUB_EVENT_NAME"] == "schedule":
        previous = subprocess.check_output([
            "gh", "pr", "list", "--repo", os.environ["GITHUB_REPOSITORY"], "--state", "all",
            "--head", f"automation/bloodpdf-{candidate}", "--json", "number",
        ])
        if json.loads(previous) or (PACKAGE / f"docs/upstream-reviews/{candidate}.md").exists():
            print(f"Already reviewed {candidate}.")
            return

    patch = subprocess.check_output([
        "gh", "api", "-H", "Accept: application/vnd.github.diff",
        f"repos/{UPSTREAM}/compare/{base}...{candidate}",
    ])
    # Only the core is embedded. Never apply the upstream CLI or workflow files.
    apply = ["git", "apply", "-C2", "--directory=engine", "--include=engine/core/*"]
    stats = subprocess.check_output([*apply, "--numstat"], cwd=PACKAGE, input=patch)
    paths = [row.split("\t", 2)[2] for row in stats.decode().splitlines()]
    status, conflicts = "unchanged", []
    if any(path != "engine/core/package.blood" for path in paths):
        result = subprocess.run(apply, cwd=PACKAGE, input=patch, capture_output=True)
        status = "conflict" if result.returncode else "applied"
        if result.returncode:
            errors = result.stderr.decode(errors="replace")
            print(errors)
            conflicts = [path for path in paths if path in errors]

    report = dict(base=base, candidate=candidate, paths=paths, status=status, conflicts=conflicts)
    print(report)
    output("review", json.dumps(report))
    output("status", status)


def benchmark():
    html = ("<style>table{width:100%}td{padding:2px}</style><table>"
            + "<tr><td>Invoice item</td><td>35.20</td></tr>" * 180 + "</table>").encode()
    binaries = [Path("baseline-worker").resolve(), WORKER.resolve()]
    samples = {binary: [] for binary in binaries}
    for round_number in range(17):
        for binary in binaries:
            start = time.perf_counter_ns()
            pdf = subprocess.check_output([binary, "--stdin", "--output", "-", "--margin", "10mm"],
                                          input=html, timeout=30)
            if not pdf.startswith(b"%PDF-") or not pdf.rstrip().endswith(b"%%EOF"):
                raise ValueError("Benchmark did not render a PDF")
            if round_number:
                samples[binary].append((time.perf_counter_ns() - start) / 1_000_000)
        binaries.reverse()
    output("timings", json.dumps([statistics.median(values) for values in samples.values()]))


def report():
    data = json.loads(os.environ["REVIEW"])
    base, candidate = data["base"], data["candidate"]
    if version(candidate) <= version(base):
        raise ValueError("Expected a newer candidate")
    url = f"https://github.com/{UPSTREAM}"
    run = f"https://github.com/{os.environ['GITHUB_REPOSITORY']}/actions/runs/{os.environ['GITHUB_RUN_ID']}"
    lines = [f"# Review BloodPDF {candidate}", "",
             f"[Release notes]({url}/releases/tag/{candidate}) · [Changes since {base}]({url}/compare/{base}...{candidate}) · [Check logs]({run})", ""]
    if data["status"] == "unchanged":
        lines.append("No embedded core code changed. The build and timing checks were skipped.")
    elif data["status"] == "conflict":
        lines.append("The core patch conflicts with the package. Resolve conflicts before running tests.")
    elif os.environ["CHECKS"] == "success":
        before, after = json.loads(os.environ["TIMINGS"])
        lines.extend(["Core tests, worker smoke tests and Laravel native checks passed.", "",
                      f"Median time for a 180-row invoice on Linux x64 was {before:.2f} ms with "
                      f"the bundled worker and {after:.2f} ms with the candidate ({after / before - 1:+.1%})."])
    else:
        lines.append("Candidate checks did not pass. Review the failed step in the check logs.")
    if data["paths"]:
        lines.extend(["", "## Embedded files", ""])
        for path in data["paths"][:100]:
            safe = re.sub(r"[^A-Za-z0-9_./-]", "_", path)
            lines.append(f"- `{safe}`" + (" (conflict)" if path in data["conflicts"] else ""))
        if len(data["paths"]) > 100:
            lines.append("See the comparison for the remaining files.")
    lines.extend(["", "This draft only records the review. Check local changes and rebuild all "
                  "platforms before shipping a renderer update.", ""])
    Path("upstream-review.md").write_text("\n".join(lines))
    output("candidate", candidate)


if __name__ == "__main__":
    {"inspect": inspect, "benchmark": benchmark, "report": report}[sys.argv[1]]()
