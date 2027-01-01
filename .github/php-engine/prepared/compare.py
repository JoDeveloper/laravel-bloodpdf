"""Compare PHP nativeBatch in a baseline checkout to preparedBatch in this checkout."""
import argparse
import csv
import json
import re
import subprocess
import sys
import tempfile
from pathlib import Path

HERE = Path(__file__).resolve().parent
PHP = [
    "php", "-d", "memory_limit=48M", "-d", "opcache.enable_cli=0",
    "-d", "opcache.jit=disable", "-d", "ffi.enable=0",
    "-d", "disable_functions=proc_open,proc_get_status,proc_close,proc_terminate,"
    "exec,system,shell_exec,passthru,popen,pcntl_exec",
]
COUNT = 64


def check(condition, message):
    if not condition:
        raise ValueError(message)


def inspect_pdf(file, size, i):
    text = subprocess.check_output(["pdftotext", "-layout", file, "-"], text=True)
    check(text.count("\f") == {8: 1, 160: 5, 1000: 28}[size], "Page count changed")
    lines = " ".join(text.split())
    check(f"Invoice {50100+i} Customer {2001+i}" in lines, "Unexpected header")
    prices = [1100 + (137 * k + 47 * i) % 7200 for k in range(size)]
    items = [(str(1000 + (k + 31 * i) % 9000), f"{c / 100:.2f}") for k, c in enumerate(prices)]
    check(re.findall(r"Product (\d+) ([\d.]+)", lines) == items, "Wrong products or prices")
    check(f"Total USD {sum(prices) / 100:,.2f}" in lines, "Wrong total")


def compare(size, folder, results):
    base, trial = results["full"], results["prepared"]
    for mode, result in results.items():
        check(result["mode"] == mode and result["size"] == size, "Unexpected measurement")
        check(result["peak_mib"] < 50, f"Peak allocation reached 50 MiB for {mode}")
        check(len(result["times"]) == len(set(result["hashes"])) == COUNT, "Wrong sample count")
    check(base["hashes"] == trial["hashes"], f"Different PDFs at {size} items")
    for i in (0, COUNT - 1):
        file = folder / f"prepared-{size}-{i}.pdf"
        check(file.read_bytes() == (folder / f"full-{size}-{i}.pdf").read_bytes(), "Different files")
        inspect_pdf(file, size, i)
    print(f'{size} items, {COUNT} identical pairs, {base["batch_ms"]/trial["batch_ms"]:.2f}x',
          file=sys.stderr, flush=True)


def write_samples(writer, size, results):
    for mode, result in results.items():
        for i, ms in enumerate(result["times"]):
            writer.writerow([size, mode, result["peak_mib"], i, ms, result["hashes"][i]])


HEADER = ["items", "mode", "peak_mib", "invoice", "render_ms", "pdf_sha256"]


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--baseline", required=True, type=Path,
                        help="Path to a v2.5.1 checkout with the same Composer dependencies")
    parser.add_argument("--prepared-first", action="store_true", help="Reverse the process order")
    args = parser.parse_args()
    writer = csv.writer(sys.stdout, lineterminator="\n")
    writer.writerow(HEADER)
    order = ("prepared", "full") if args.prepared_first else ("full", "prepared")
    with tempfile.TemporaryDirectory() as path:
        folder = Path(path)
        for size in (8, 160, 1000):
            results = {}
            for mode in order:
                cmd = [*PHP, HERE / "measure.php", mode, str(size), str(COUNT), folder]
                if mode == "full":
                    cmd.append(args.baseline.resolve())
                results[mode] = json.loads(subprocess.check_output(cmd))
            compare(size, folder, results)
            write_samples(writer, size, results)
            sys.stdout.flush()


if __name__ == "__main__":
    main()
