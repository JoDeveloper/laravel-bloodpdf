"""Test the actual worker protocol, including a chart and a multi-chunk HTML input."""
import json
from pathlib import Path
import struct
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

for size in ("invalid", "4in,", "4in,0", "1mm,3in", "1in,2in,3in", "1in,-2in", "nan,2in",
             "4in 6in 7in", "4in 6in,7in", "4in,,6in", "4in,6in,7in", ",4in"):
    result = subprocess.run([worker, "--page-size", size], input=b"", capture_output=True, timeout=5)
    assert result.returncode == 2 and not result.stdout and result.stderr, size


def paper(size, *flags, content=b"<p>Label</p>"):
    return subprocess.run([worker, "--page-size", size, "--margin", "0", *flags],
                          input=content, capture_output=True, check=True, timeout=5).stdout


assert b"/MediaBox [0 0 283.92 142.08]" in paper("100mm,50mm")
assert b"/MediaBox [0 0 600 194.88]" in paper("800px,260px")
assert b"/MediaBox [0 0 75.12 98.88]" in paper("100px,132px")
assert b"/MediaBox [0 0 288 432]" in paper("4in,6in")
assert b"/MediaBox [0 0 288 432]" in paper("4in 6in")
assert b"/MediaBox [0 0 288 432]" in paper("  4in\t6in  ")
assert b"/MediaBox [0 0 288 432]" in paper("4in , 6in")
assert b"/MediaBox [0 0 792 1224]" in paper("Tabloid")
label = b"<style>@page {size:100mm 50mm}</style>Order"
assert b"/MediaBox [0 0 282.96 142.08]" in paper("A4", content=label)
assert b"/MediaBox [0 0 841.92 595.92]" in paper("A4", "--no-prefer-css-page-size", content=label)
assert b"/MediaBox [0 0 720.75 450.75]" in paper("961px,601px", "--exact-page-size")


def frame(data):
    return struct.pack(">I", len(data)) + data


batch = [*args, "--batch", "1"]
small = "<h1>Invoice № 5</h1>".encode()
css = b"<style>@page{size:400px 300px}h1{color:#214263}</style>"
first = css + b"<h1>First</h1>"
second = css + b"<h1 style='margin:0'>Second</h1>"
changed = first.replace(b"#214263", b"#678abc")
table = (b"<table>" + b'<tr><td>Part (A)\\B</td><td class="price">12.00</td></tr>' * 300
         + b"</table><p class=price>Total 3600.00</p>")
stream = css + b"<style>.price{text-align:right}</style>" + table
variant = stream.replace(b"400px", b"500px").replace(b"right", b"left")
documents = [small, html, b"", first, second, changed, first, css + table,
             stream, stream.replace(b"Part (A)", b"Part (B)"), variant, stream, small]
expected = b"".join(frame(subprocess.run(args, input=doc, capture_output=True, check=True, timeout=15).stdout)
                    for doc in documents)
result = subprocess.run(batch, input=b"".join(map(frame, documents)), capture_output=True, check=True, timeout=15)
assert result.stdout == expected, "batch differs from single-document rendering"
for broken in [b"\x00\x00", frame(small)[:-1]]:
    assert subprocess.run(batch, input=broken, capture_output=True, timeout=5).returncode == 2

# Warnings must stay on stderr and belong only to the affected document.
missing = b'<img src="private.png" alt="Logo"><img src="private.png" alt="">'
background = b'<div style="background-image:url(private.jpg)">Cover</div>'
invalid = b'<img src="data:image/png;base64,AA==">'
result = subprocess.run(args, input=missing, capture_output=True, check=True, timeout=5)
assert result.stdout.startswith(b"%PDF-") and result.stderr.splitlines() == [b"bloodpdf: warning: 0 image-unresolved"]
docs = [missing, small, background, invalid, small]
result = subprocess.run(batch, input=b"".join(map(frame, docs)), capture_output=True, check=True, timeout=10)
assert result.stdout.count(b"%PDF-") == len(docs)
assert result.stderr.splitlines() == [
    b"bloodpdf: warning: 0 image-unresolved",
    b"bloodpdf: warning: 2 background-unresolved",
    b"bloodpdf: warning: 3 image-decode",
]

templates = [*args, "--templates", "1"]
header = b"<!--" + b" " * 70000 + b"--><div style='font-size:10px;position:fixed;top:4px'>Invoice</div>"
footer = b"<div style='font-size:10px'>Page <span class=pageNumber></span> of <span class=totalPages></span></div>"
prefix = frame(header) + frame(footer)
docs = [small, stream, small]
single = [subprocess.run(templates, input=prefix + doc, capture_output=True, check=True, timeout=15).stdout
          for doc in docs]
assert single[0] != subprocess.run(args, input=small, capture_output=True, check=True, timeout=15).stdout
result = subprocess.run([*templates, "--batch", "1"], input=prefix + b"".join(map(frame, docs)),
                        capture_output=True, check=True, timeout=15)
assert result.stdout == b"".join(map(frame, single)), "template state leaked between documents"
for broken in [b"\xff" * 4, frame(header)[:-1], frame(b"") + b"\0", prefix[:-1]]:
    result = subprocess.run(templates, input=broken, capture_output=True, timeout=5)
    assert result.returncode == 2 and not result.stdout and b"truncated" in result.stderr
print(f"{worker.name} rendered a {len(pdf)} byte PDF with a vector chart")
