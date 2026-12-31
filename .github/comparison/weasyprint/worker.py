"""Read one HTML string per line and keep the Python interpreter running."""
import base64
import json
import sys

from weasyprint import HTML

for line in sys.stdin:
    pdf = HTML(string=json.loads(line)).write_pdf()
    print(base64.b64encode(pdf).decode("ascii"), flush=True)
