"""Review stable BloodPDF releases against the embedded engine."""

import json
import os
from pathlib import Path
import re
import statistics
import subprocess
import sys
import time

UPSTREAM = "ilyasakin/bloodpdf"
TAG = re.compile(r"v[0-9]+\.[0-9]+\.[0-9]+\Z")
PACKAGE = Path("package")
WORKER = PACKAGE / "resources/bin/bloodpdf-linux-x64"


def version(tag):
    if not isinstance(tag, str) or not TAG.fullmatch(tag):
        raise ValueError(f"Expected a stable release tag, got {tag!r}")
    return tuple(map(int, tag[1:].split(".")))


def output(key, value):
    target = os.environ.get("GITHUB_OUTPUT")
    if target:
        with open(target, "a", encoding="utf-8") as stream:
            print(f"{key}={value}", file=stream)


def base_version():
    manifest = (PACKAGE / "engine/core/package.blood").read_text(encoding="utf-8")
    match = re.search(r'version:\s*"([^"\n]+)"', manifest)
    if not match:
        raise ValueError("Could not read embedded engine version")
    tag = "v" + match[1].removeprefix("v")
    version(tag)
    return tag


def validate_inputs():
    source = os.getenv("SOURCE_REF", "")
    candidate = os.getenv("CANDIDATE_TAG", "")
    if source:
        version(source)
    if candidate:
        version(candidate)


def stable_releases():
    tags = subprocess.check_output([
        "gh", "api", "--paginate", f"repos/{UPSTREAM}/releases?per_page=100",
        "--jq", '.[] | select(.draft == false and .prerelease == false) | .tag_name',
    ], text=True)
    return sorted({line for line in tags.splitlines() if TAG.fullmatch(line)}, key=version)


def reviewed(tag):
    branch = f"automation/bloodpdf-{tag}"
    prs = subprocess.check_output([
        "gh", "pr", "list", "--repo", os.environ["GITHUB_REPOSITORY"], "--state", "all",
        "--head", branch, "--json", "number",
    ], text=True)
    return bool(json.loads(prs)) or (Path("docs/upstream-reviews") / f"{tag}.md").exists()


def discover():
    base = base_version()
    manual = os.environ.get("CANDIDATE_TAG", "")
    if manual:
        validate_inputs()
        candidates = [manual]
    else:
        candidates = [tag for tag in stable_releases() if version(tag) > version(base) and not reviewed(tag)]
    if any(version(tag) <= version(base) for tag in candidates):
        raise ValueError(f"Candidate must be newer than embedded engine {base}")
    matrix = {"include": [{"tag": tag} for tag in candidates]}
    output("matrix", json.dumps(matrix, separators=(",", ":")))
    output("has_candidates", str(bool(candidates)).lower())
    print(f"Embedded engine: {base}; candidates: {', '.join(candidates) or 'none'}")


def upstream_diff(base, candidate):
    return subprocess.check_output([
        "gh", "api", "-H", "Accept: application/vnd.github.diff",
        f"repos/{UPSTREAM}/compare/{base}...{candidate}",
    ])


def inspect():
    base = base_version()
    candidate = os.environ["CANDIDATE_TAG"]
    version(candidate)
    if version(candidate) <= version(base):
        raise ValueError(f"Candidate {candidate} is not newer than embedded engine {base}")
    patch = upstream_diff(base, candidate)
    apply = ["git", "apply", "-C2", "--directory=engine", "--include=engine/core/*"]
    stats = subprocess.check_output([*apply, "--numstat"], cwd=PACKAGE, input=patch)
    paths = [row.split("\t", 2)[2] for row in stats.decode().splitlines() if row.count("\t") >= 2]
    paths = sorted(set(paths))
    if any(not path.startswith("engine/core/") or ".." in Path(path).parts for path in paths):
        raise ValueError("Upstream patch contains an unsafe path")
    changed = [path for path in paths if path != "engine/core/package.blood"]
    status = "unchanged"
    conflicts = []
    if changed:
        # git apply is atomic. On failure, inspect each file independently.
        result = subprocess.run(apply, cwd=PACKAGE, input=patch, capture_output=True)
        status = "conflict" if result.returncode else "applied"
        if result.returncode:
            for path in paths:
                check = subprocess.run([*apply[:-1], f"--include={path}", "--check"], cwd=PACKAGE,
                                       input=patch, capture_output=True)
                if check.returncode:
                    conflicts.append(path)
            if not conflicts:
                raise RuntimeError("Unable to apply the upstream patch", result.stderr.decode(errors="replace"))
    report = dict(base=base, candidate=candidate, paths=paths, status=status, conflicts=conflicts)
    output("review", json.dumps(report, separators=(",", ":")))
    output("status", status)
    print(json.dumps(report, indent=2))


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
    data["timings"] = json.loads(os.environ["TIMINGS"]) if os.getenv("CHECKS") == "success" else None
    markdown = render_report(data)
    name = "upstream-review-" + data["candidate"]
    Path(name + ".md").write_text(markdown, encoding="utf-8")
    Path(name + ".json").write_text(json.dumps(data), encoding="utf-8")


def render_report(data):
    base, candidate = data["base"], data["candidate"]
    if version(candidate) <= version(base) or data["status"] not in ("applied", "conflict", "unchanged"):
        raise ValueError("Invalid comparison")
    url = f"https://github.com/{UPSTREAM}"
    run = f"https://github.com/{os.environ['GITHUB_REPOSITORY']}/actions/runs/{os.environ['GITHUB_RUN_ID']}"
    lines = [f"# Review BloodPDF {candidate}", "",
             f"[Release notes]({url}/releases/tag/{candidate}) · [Changes since {base}]({url}/compare/{base}...{candidate}) · [Check logs]({run})", ""]
    if data["status"] == "unchanged":
        lines.append("No embedded core code changed. Build and timing checks were skipped.")
    elif data["status"] == "conflict":
        lines.append("The core patch conflicts with the package. Resolve the listed files before testing.")
    elif data.get("timings"):
        before, after = data["timings"]
        lines.extend(["Core tests, worker smoke tests and Laravel Native checks passed.", "",
                      f"Median time for a 180-row invoice on Linux x64 was {before:.2f} ms with "
                      f"the bundled worker and {after:.2f} ms with the candidate ({after / before - 1:+.1%})."])
    else:
        lines.append("Candidate checks did not pass. Review the failed step in the check logs.")
    if data["conflicts"]:
        lines.extend(["", "## Conflicting files", ""])
        lines.extend(f"- `{safe_path(path)}`" for path in data["conflicts"])
    if data["paths"]:
        lines.extend(["", "## Embedded files", ""])
        lines.extend(f"- `{safe_path(path)}`" for path in data["paths"][:100])
        if len(data["paths"]) > 100:
            lines.append("See the comparison for the remaining files.")
    lines.extend(["", "This report does not change package source or publish a release. Rebuild and test all platforms before shipping.", ""])
    return "\n".join(lines)


def safe_path(path):
    return re.sub(r"[^A-Za-z0-9_./-]", "_", path)


def draft():
    tag = os.environ["CANDIDATE_TAG"]
    version(tag)
    if reviewed(tag):
        print(f"Already reviewed {tag}.")
        return
    # The build ran upstream code. Never copy its Markdown into a privileged PR.
    source = Path("review-artifacts") / f"upstream-review-{tag}.json"
    data = json.loads(source.read_text(encoding="utf-8"))
    if data["candidate"] != tag:
        raise ValueError("Wrong release in report artifact")
    markdown = render_report(data)
    branch = f"automation/bloodpdf-{tag}"
    target = Path("docs/upstream-reviews") / f"{tag}.md"
    # Reuse the report commit if PR creation failed after the last push.
    if subprocess.check_output(["git", "ls-remote", "--heads", "origin", branch]):
        subprocess.run(["git", "fetch", "origin", f"refs/heads/{branch}"], check=True)
        subprocess.run(["git", "checkout", "--detach", "FETCH_HEAD"], check=True)
    target.parent.mkdir(parents=True, exist_ok=True)
    target.write_text(markdown, encoding="utf-8")
    subprocess.run(["git", "config", "user.name", "github-actions[bot]"], check=True)
    subprocess.run(["git", "config", "user.email", "41898282+github-actions[bot]@users.noreply.github.com"], check=True)
    subprocess.run(["git", "add", str(target)], check=True)
    if subprocess.run(["git", "diff", "--cached", "--quiet"]).returncode:
        subprocess.run(["git", "commit", "-m", f"Review BloodPDF {tag}"], check=True)
    subprocess.run(["git", "push", "origin", f"HEAD:refs/heads/{branch}"], check=True)
    subprocess.run(["gh", "pr", "create", "--draft", "--base", "main", "--head", branch,
                    "--title", f"Review BloodPDF {tag}", "--body-file", str(target)], check=True)


COMMANDS = {"validate-inputs": validate_inputs, "discover": discover, "inspect": inspect,
            "benchmark": benchmark, "report": report, "draft": draft}

if __name__ == "__main__":
    COMMANDS[sys.argv[1]]()
