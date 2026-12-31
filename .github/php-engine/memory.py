"""Emit shared, bounds-checked memory operations to keep PHP opcode memory small."""
from pathlib import Path
import sys

source, runtime = map(Path, sys.argv[1:])
code = source.read_text()
start = code.index("\t\t\tif ($op === 'Load') {")
end = code.index("\n\t\t\treturn;\n\t\t}", start)
# Preserve the compiler's spill points. Materialize each load exactly once even
# if its result is dropped, so invalid reads still trap at the original site.
code = code[:start] + r"""
            if ($op === 'Load') {
                $a = $this->pop();
                $address = self::p($a) . ($ins->offset ? " + {$ins->offset}" : '');
                $tmp = '$t' . $this->temps++;
                $this->e("$tmp = __load{$t}{$bits}{$sign}($address);");
                $this->pushE($tmp);
            } else {
                $v = $this->pop();
                $a = $this->pop();
                $this->spillMem();
                $address = self::p($a) . ($ins->offset ? " + {$ins->offset}" : '');
                $this->e("__store{$t}{$bits}($address, " . self::val($v) . ");");
            }""" + code[end:]
# Capture the WOFF2 module's exported buffer address instead of pinning a linker offset.
code = code.replace("$exp = [];", r"""
if ($nImp !== 0) throw new RuntimeException('Unexpected imports in BloodPDF module.');
foreach ($mod->exports as $ex) {
    if ($ex->name === 'BUFFER' && $ex->desc instanceof Nsfisis\Waddiwasi\WebAssembly\Structure\Modules\ExportDescs\Global_) {
        $src[] = 'const BUFFER = ' . $constOf($mod->globals[$ex->desc->global]->init) . ';';
    }
}
$exp = [];""")
source.write_text(code)

types = {
    'I32': ('V', 4), 'I64': ('P', 8), 'F32': ('g', 4), 'F64': ('e', 8),
    'I328': (None, 1), 'I648': (None, 1), 'I3216': ('v', 2),
    'I6416': ('v', 2), 'I6432': ('V', 4),
}
signed = {'I328': '__s8_32', 'I648': '__s8', 'I3216': '__s16_32', 'I6416': '__s16', 'I6432': '__s32'}
with runtime.open("a") as out:
    for kind, (fmt, size) in types.items():
        check = f"global $__hbM, $__hbN; if ($p < 0 || $p + {size} > $__hbN) __oob($p);"
        read = f"unpack('{fmt}', $__hbM, $p)[1]" if fmt else "ord($__hbM[$p])"
        if kind in signed:
            out.write(f"\nfunction __load{kind}S($p) {{ {check} return {signed[kind]}({read}); }}")
        suffix = 'U' if kind in signed else ''
        out.write(f"\nfunction __load{kind}{suffix}($p) {{ {check} return {read}; }}")
        value = f"pack('{fmt}', $v)" if fmt else "chr($v & 255)"
        write = "$__hbM[$p] = chr($v & 255);" if size == 1 else (
            f"$s = {value}; " + " ".join(f"$__hbM[$p + {i}] = $s[{i}];" for i in range(size)))
        out.write(f"\nfunction __store{kind}($p, $v) {{ {check} {write} }}\n")
