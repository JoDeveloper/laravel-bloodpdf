"""Package a bounds-checked wasm2php translation as lazily loaded PHP code."""
from pathlib import Path
from itertools import count
import json
import re
import sys

from compact import compact, common_functions, helpers, initialize_memory
from optimize import (arithmetic, inline_operations, memory_operations, optimize_body,
                      short_string_helpers, short_string_paths)

source, dest = map(Path, sys.argv[1:3])
text = source.read_text()
namespace = re.search(r"^namespace (.+);$", text, re.M)[1]
prefix = "__bloodpdf" + namespace.split("\\")[-1]
engine = prefix == "__bloodpdfEngine"
training = sys.argv[3:] == ["--train"]
sites = count()
hot = None
if engine and not training:
    reads = json.loads(Path(sys.argv[3]).read_text())
    hot = {int(site) for site, hits in reads.items() if hits >= 1024}
text = text.replace("$__hb", "$" + prefix)
header, body = text.split("\nfunction f0(", 1)
body, init = body.split("function __init()", 1)
body = "function f0(" + body
header = arithmetic(header)
header = memory_operations(header, engine)
header = header.replace('$M = substr($M, 0, -8) . str_repeat("\\0", $n * 65536 + 8)',
                        '$M .= str_repeat("\\0", $n * 65536)')
header = header.replace("if ($old + $n > 65536) return 0xFFFFFFFF;",
                        r"if ($old + $n > 1024) throw new \RuntimeException('PHP renderer exceeded 64 MiB of linear memory.');")
# Restrict host reads and writes as well as the compiled code's loads/stores.
header = header.replace("return substr($" + prefix + "M, $p, $n);",
                        "if ($p < 0 || $n < 0 || $p + $n > strlen($" + prefix + "M) - 8) __oob($p); return substr($" + prefix + "M, $p, $n);")
header = header.replace("$" + prefix + "M = substr_replace(",
                        "if ($p < 0 || $p + strlen($s) > strlen($" + prefix + "M) - 8) __oob($p); $" + prefix + "M = substr_replace(")
if engine:
    # Writing even a short paper-size string with substr_replace duplicates
    # linear memory. A warm Laravel process may have little space left.
    write = "$__bloodpdfEngineM = substr_replace($__bloodpdfEngineM, $s, $p, strlen($s));"
    if header.count(write) != 1:
        raise ValueError("Unexpected host memory writer")
    header = header.replace(write, r"""
    $length = strlen($s);
    if ($length <= 65536) {
        __stb($__bloodpdfEngineM, $p, $s);
        return;
    }
    if (__canCopy(strlen($__bloodpdfEngineM) + 65536)) {
        $__bloodpdfEngineM = substr_replace($__bloodpdfEngineM, $s, $p, $length);
        return;
    }
    for ($i = 0; $i < $length; $i += 65536) {
        __deadline();
        __stb($__bloodpdfEngineM, $p + $i, substr($s, $i, 65536));
    }
""")
# Qualifying built-ins allows PHP to use opcodes such as STRLEN and avoids
# repeated namespace resolution in hot loops.
def qualify(s):
    return re.sub(r"(?<![\w\\])(ord|chr|strlen|pack|unpack|substr|intdiv|abs|min|max|floor|ceil|fdiv|str_repeat|substr_replace|is_nan|round|base64_decode)\(", r"\\\1(", s)

parts = dest / "parts"
parts.mkdir(parents=True, exist_ok=True)
proxies = []
used = set()
# Keep PHP-callable entry points and table targets. Internal calls go directly
# to methods so the caller pays no lazy-loader cost once the class is loaded.
public = set(re.findall(r"=> (\d+),", init) + re.findall(r"\\f(\d+)'", init))
functions = re.split(r"(?=^function f\d+\()", body, flags=re.M)
common = common_functions(body, functions) if engine and not training else set()
shortcuts = short_string_paths(functions) if engine and not training else {}
if engine and not training:
    header += helpers
    if shortcuts:
        header += short_string_helpers


def direct_call(match):
    index = match[1]
    return f"namespace\\f{index}(" if index in common else f"F{index}::run("


for part in functions:
    if not part:
        continue
    signature, implementation = part.split("\n", 1)
    index, args = re.fullmatch(r"function f(\d+)\((.*?)\) \{", signature).groups()
    if index in public and index not in common:
        proxies.append(f"{signature} return F{index}::run({args}); }}")
    implementation = re.sub(r"\bf(\d+)\(", r"F\1::run(", implementation)
    # Sample the deadline on loop back-edges, including loops without calls.
    if "while (true) {" in implementation:
        implementation = f"global ${prefix}Ticks;\n" + implementation.replace(
            "while (true) {", f"while (true) {{\nif ((++${prefix}Ticks & 8191) === 0) __deadline();")
    implementation = optimize_body(args, qualify(implementation).rstrip())
    if engine:
        implementation = inline_operations(implementation, sites, hot)
        if not training:
            implementation = compact(implementation)
            if signature in shortcuts:
                implementation = shortcuts[signature] + "\n" + implementation
            implementation = re.sub(r"\bF(\d+)::run\(", direct_call, implementation)
            if index in common:
                proxies.append(f"{signature}\n{implementation}")
                continue
    path = parts / f"F{index}.php"
    used.add(path)
    path.write_text(f"<?php\nnamespace {namespace};\nfinal class F{index} {{\n"
                    f"public static function run({args}) {{\n{implementation}\n}}\n")

for stale in set(parts.glob("F[0-9]*.php")) - used:
    stale.unlink()

globals_used = sorted(set(re.findall(r"\$("+prefix+r"\w+)", text)) | {prefix+"Ticks", prefix+"Deadline"})
reset = ", ".join("$GLOBALS['"+name+"']" for name in globals_used)
support = r"""
function __load(string $class): void {
    if (!str_starts_with($class, __NAMESPACE__ . '\\F')) return;
    $name = substr($class, strlen(__NAMESPACE__) + 1);
    if (preg_match('/^F[0-9]+$/D', $name) && is_file($path = __DIR__.'/parts/'.$name.'.php')) require $path;
}
function __invoke(string $export, int|float ...$arguments): mixed {
    $function = __NAMESPACE__ . '\\f' . EXPORTS[$export];
    return $function(...$arguments);
}
function __deadline(): void {
    if (hrtime(true) > $GLOBALS['PREFIXDeadline']) throw new \RuntimeException('PHP rendering timed out.');
}
function __reset(): void {
    spl_autoload_unregister(__NAMESPACE__ . '\\__load');
    unset(RESET);
}
function __init(float $timeout = 3.0): void {
    spl_autoload_register(__NAMESPACE__ . '\\__load', true, true);
    $GLOBALS['PREFIXTicks'] = 0;
    $GLOBALS['PREFIXDeadline'] = hrtime(true) + $timeout * 1e9;
""".replace("PREFIX", prefix).replace("RESET", reset)
init = init.split("{", 1)[1]
if engine:
    init = initialize_memory(init)
(dest / "runtime.php").write_text(qualify(header) + "\n".join(proxies) + "\n" + support + qualify(init).replace(";const EXPORTS", ";\nconst EXPORTS").rstrip() + "\n")
print(f"Generated {len(used)} functions for {namespace}")
