"""Exercise the release executable with real UTF-8 JSON over stdin."""
import json
import subprocess
import sys
import xml.etree.ElementTree as ET
from pathlib import Path

binary = Path(sys.argv[1]).resolve()


def render(payload):
    return subprocess.run([binary], input=json.dumps(payload, ensure_ascii=False).encode(),
                          capture_output=True, timeout=10)


for kind in ('bar', 'line', 'pie'):
    title = 'Été & يونيو'
    option = {'title': {'text': title}, 'series': [{'type': kind, 'data': [3, 8, 6]}]}
    if kind != 'pie':
        option.update(xAxis={'type': 'category', 'data': ['Jan', 'Feb', 'Mar']},
                      yAxis={'type': 'value'})
    result = render({'width': 360, 'height': 200, 'option': option})
    result.check_returncode()
    svg = ET.fromstring(result.stdout)
    assert svg.tag == '{http://www.w3.org/2000/svg}svg'
    assert svg.get('width') == '360' and svg.get('height') == '200'
    assert len(svg.findall('.//{*}path')) >= 3 and title in ''.join(svg.itertext())
    print(f'{kind}: {len(result.stdout)} bytes')

assert render({'width': 360, 'height': 200, 'option': {'series': [{'type': 'map'}]}}).returncode != 0
assert render({'width': 0, 'height': 200, 'option': option}).returncode != 0
