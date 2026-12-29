"""Test the actual worker protocol, including a chart and a multi-chunk HTML input."""
import json
from pathlib import Path
import subprocess
import sys

worker, charts = (Path(arg).resolve() for arg in sys.argv[1:])
payload = {"width": 320, "height": 160, "option": {"series": [{"type": "pie", "data": [1, 2, 3]}]}}
svg = subprocess.run([charts], input=json.dumps(payload).encode(), capture_output=True,
                     check=True, timeout=10).stdout
assert b"<svg" in svg and b"<path" in svg
html = b"<!doctype html><body><!--" + b" " * 70000 + b"--><h1 style='color:oklch(62% .2 50)'>Sales</h1>" + svg
args = [worker, "--stdin", "--output", "-", "--page-size", "LETTER", "--landscape", "--margin", "10mm"]
pdf = subprocess.run(args, input=html, stdout=subprocess.PIPE, check=True, timeout=15).stdout
assert pdf.startswith(b"%PDF-") and pdf.rstrip().endswith(b"%%EOF")
assert b"/MediaBox [0 0 792 612]" in pdf and b"/Subtype /Image" not in pdf
assert subprocess.run([worker, "--page-size", "invalid"], input=b"", capture_output=True, timeout=5).returncode != 0
print(f"{worker.name} rendered a {len(pdf)} byte PDF with a vector chart")
