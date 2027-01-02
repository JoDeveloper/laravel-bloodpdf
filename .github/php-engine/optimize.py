"""Use PHP built-ins where the translated Wasm operation has identical semantics."""
from hashlib import sha256
import re


def inline_operations(body, sites=None, hot=None):
    """Inline common wasm2php operations on locals and small integer literals."""
    # Restrict operands to side-effect-free integer values. Keep the original
    # wrapping arithmetic whenever PHP promotes an overflowing result to float.
    arg = r"(\$[lt]\d+|-?\d{1,18})"
    body = re.sub(rf"__ltu64\({arg}, {arg}\)", r"((\1 ^ \\PHP_INT_MIN) < (\2 ^ \\PHP_INT_MIN))", body)
    body = re.sub(rf"__shru64\({arg}, ([1-9]|[1-5][0-9]|6[0-3])\)",
                  lambda m: f"(({m[1]} >> {m[2]}) & {0xffffffffffffffff >> int(m[2])})", body)
    for name, op in [('add', '+'), ('sub', '-'), ('mul', '*')]:
        body = re.sub(rf"__{name}64\({arg}, {arg}\)",
                      lambda m: rf"(\is_int($v64 = {m[1]} {op} {m[2]}) ? $v64 : {m[0]})", body)
    # A wasm32 local times a positive signed 32-bit constant fits in 63 bits.
    body = re.sub(r"__mul32\((\$[lt]\d+), (\d+)\)",
                  lambda m: f"(({m[1]} * {m[2]}) & 0xFFFFFFFF)" if int(m[2]) < 0x80000000 else m[0], body)
    body = re.sub(r"__s32\((\$[lt]\d+)\)", r"(\1 >= 0x80000000 ? \1 - 0x100000000 : \1)", body)

    # Keep all bounds checks and materialize each address exactly once. Only
    # rewrite standalone loads in functions that already import linear memory.
    if "global $__bloodpdfEngineM, $__bloodpdfEngineN;" not in body:
        return body
    formats = {"I32": (4, "V"), "I64": (8, "P"), "I3216U": (2, "v"), "F64": (8, "e"), "I328U": (1, "")}

    def load(match):
        if sites is not None:
            site = next(sites)
            if hot is None:
                return f"__hit({site});\n{match[0]}"
            if site not in hot:
                return match[0]
        target, op, address = match.groups()
        size, fmt = formats[op]
        read = rf"\unpack('{fmt}', $__bloodpdfEngineM, $addr)[1]" if fmt else r"\ord($__bloodpdfEngineM[$addr])"
        return (f"if (($addr = {address}) < 0 || $addr + {size} > $__bloodpdfEngineN) __oob($addr);\n"
                f"{target} = {read};")

    return re.sub(r"^(\$[lt]\d+) = __load(I32|I64|I328U|F64|I3216U)\((\$[lt]\d+(?: \+ \d+)?)\);$",
                  load, body, flags=re.M)


def arithmetic(header):
    # PHP promotes overflowing arithmetic to float. Only use an exact integer
    # result, otherwise let the translator's wrapping 64-bit code do the work.
    for name, op in [('add', '+'), ('sub', '-'), ('mul', '*')]:
        signature = f"function __{name}64(int $a, int $b): int {{ "
        header = header.replace(signature, signature + rf"$v = $a {op} $b; if (\is_int($v)) return $v; ")
    return header.replace('PHP_INT_', r'\PHP_INT_')


# Layout repeatedly copies mostly identical style records. In PHP a bulk
# substr_replace duplicates all linear memory, while a byte loop pays for
# every byte. Compare small windows and write only contiguous changed runs.
# Snapshot the source first and visit windows in memmove order for overlap.
COPY_RECORD = r"""    if ($n >= 128 && $n <= 65536) {
        for ($i = 0; $i < $n; $i += 8192) {
            __deadline();
            $len = min(8192, $n - $i);
            $offset = $d > $s ? $n - $i - $len : $i;
            $dest = $d + $offset;
            $chunk = substr($M, $s + $offset, $len);
            $old = substr($M, $dest, $len);
            if ($chunk === $old) continue;
            $diff = $chunk ^ $old;
            $j = 0;
            while (($j += \strspn($diff, "\0", $j)) < $len) {
                $end = $j + \strcspn($diff, "\0", $j);
                do { $M[$dest + $j] = $chunk[$j]; } while (++$j < $end);
            }
        }
        return;
    }
"""

# In particular, an already zeroed arena needs no writes on startup.
FILL_RECORD = r"""    if ($n >= 128 && $n <= 65536) {
        __deadline();
        $i = $d;
        $end = $d + $n;
        while (($i += \strspn($M, $c, $i, $end - $i)) < $end) {
            $last = $i + \strcspn($M, $c, $i, $end - $i);
            do { $M[$i] = $c; } while (++$i < $last);
        }
        return;
    }
"""


def memory_operations(header, engine=False):
    # Zeroing fields is common when initializing styles. Keep the translator's
    # range check ahead of every write, including the all-zero case.
    if engine:
        pack = "__oob($p); $s = pack('P', $v);"
        zero = " = ".join(f"$__bloodpdfEngineM[$p + {i}]" for i in range(8))
        if header.count(pack) != 1:
            raise ValueError("Unexpected checked 64-bit store")
        header = header.replace(pack, '__oob($p); if ($v === 0) { ' + zero + r""" = "\0"; return; } $s = pack('P', $v);""")

    # substr_replace needs a second copy of linear memory. When space is
    # tight, copy in place in memmove order, even for overlapping ranges.
    start = header.index('function __copy(')
    end = header.index('function __grow(', start)
    # Leave room for output and headers on small hosts. Larger documents
    # can still grow linear memory and use the in-place paths below.
    budget = (r"""$needed = \memory_get_usage(true) + $bytes;
    return $needed <= 48 * 1048576 && ($limit < 0 || $needed + 8192 <= $limit);"""
              if engine else r"return $limit < 0 || \memory_get_usage(true) + $bytes + 8192 <= $limit;")
    helpers = r"""function __canCopy(int $bytes): bool
{
    if (!\function_exists('ini_get') || !\function_exists('ini_parse_quantity') || !\function_exists('memory_get_usage')) return false;
    $limit = \ini_parse_quantity(\ini_get('memory_limit'));
    """ + budget + r"""
}
function __copy(string &$M, int $d, int $s, int $n): void
{
    $size = strlen($M);
    if ($d < 0 || $s < 0 || $n < 0 || $d + $n > $size - 8 || $s + $n > $size - 8) __oob(max($d, $s));
    if ($n === 0 || $d === $s) return;
""" + (COPY_RECORD if engine else "") + r"""    if ($n <= 512 + ($size >> 10)) {
        $chunk = substr($M, $s, $n);
        for ($i = 0; $i < $n; $i++) $M[$d + $i] = $chunk[$i];
        return;
    }
    if (__canCopy($size + $n)) {
        $M = substr_replace($M, substr($M, $s, $n), $d, $n);
        return;
    }
    for ($i = 0; $i < $n; $i += 65536) {
        __deadline();
        $len = min(65536, $n - $i);
        $offset = $d > $s ? $n - $i - $len : $i;
        __stb($M, $d + $offset, substr($M, $s + $offset, $len));
    }
}
function __fill(string &$M, int $d, int $v, int $n): void
{
    $size = strlen($M);
    if ($d < 0 || $n < 0 || $d + $n > $size - 8) __oob($d);
    if ($n === 0) return;
    $c = chr($v & 255);
""" + (FILL_RECORD if engine else "") + r"""    if ($n > 512 + ($size >> 10) && __canCopy($size + $n)) {
        $M = substr_replace($M, str_repeat($c, $n), $d, $n);
        return;
    }
    for ($i = 0; $i < $n; $i += 65536) {
        if ($i) __deadline();
        $end = min($i + 65536, $n);
        for ($j = $i; $j < $end; $j++) $M[$d + $j] = $c;
    }
}
"""
    return header[:start] + helpers + header[end:]


# These operations share Blood's 24-byte inline string representation. Check
# the complete translations together, including the two trim boundary scans.
# A changed helper or call target disables the shortcuts for the whole group.
SHORT_STRINGS = {
    '55f92e9daec62bde6f591243eed63916f83066c3f6e8b38fdc11cbf5bfbcf821': 'trim',
    'dbc714ac35757b877136073038ef74ece3e817a865f1127c0c7f2b85d86b0c3e': 'trim_start',
    '19f68c97cc9dc18a6e9aa20feb02a472c96367c946084856ed15cd3a5c3f8b8b': 'trim_end',
    'de6760cd9c8479c899caaf8a8a92775a136f63d92934f93fbfd0e2aa255ddbd0': 'pack',
    'eac091db77ffdd108eb10d6ac968b4a5e26d90de4f1300a0ff5bbef81d3a8084': 'lower',
}


def short_string_paths(functions):
    matches = {}
    for part in functions:
        kind = SHORT_STRINGS.get(sha256(part.rstrip().encode()).hexdigest())
        if kind:
            matches[kind] = part.split("\n", 1)[0]
    if len(matches) != len(SHORT_STRINGS):
        return {}
    return {
        matches['trim']: r"if (namespace\__inlineText($l0, $l1, true)) return;",
        matches['lower']: r"if (namespace\__inlineText($l0, $l1, false)) return;",
        matches['pack']: r"if (namespace\__packText($l0, $l1, $l2)) return;",
    }


short_string_helpers = r"""
function __inlineText($dst, $src, $trim): bool {
    global $__bloodpdfEngineM, $__bloodpdfEngineN, $__bloodpdfEngineG0;
    if ($src < 0 || $dst < 0 || $src > $__bloodpdfEngineN - 24 || $dst > $__bloodpdfEngineN - 24
        || $__bloodpdfEngineG0 < 176) return false;
    $len = \ord($__bloodpdfEngineM[$src + 23]) - 128;
    if ($len < 0 || $len > 23) return false;
    __deadline();
    $text = \substr($__bloodpdfEngineM, $src, $len);
    $value = $trim ? \trim($text, " \t\n\f\r") : \strtolower($text);
    $packed = !$trim && $value === $text ? \substr($__bloodpdfEngineM, $src, 24)
        : \str_pad($value, 23, "\0") . \chr(128 + \strlen($value));
    __stb($__bloodpdfEngineM, $dst, $packed);
    return true;
}
function __packText($dst, $src, $len): bool {
    global $__bloodpdfEngineM, $__bloodpdfEngineN, $__bloodpdfEngineG0;
    if ($len < 0 || $len > 23 || $src < 0 || $dst < 0 || $src > $__bloodpdfEngineN - $len
        || $dst > $__bloodpdfEngineN - 24 || $__bloodpdfEngineG0 < 32) return false;
    $text = \substr($__bloodpdfEngineM, $src, $len);
    __stb($__bloodpdfEngineM, $dst, \str_pad($text, 23, "\0") . \chr(128 + $len));
    return true;
}
"""


# Match the reviewed argument list and body, never a Wasm function number.
# A different translation automatically keeps its original checked loops.
INITIALIZE_HANDLES = 'fd3d36311381a8a37d95a58e5f11b7495c34f33529fcdd2865c0f24a33e8d925'
PACKED_STR_IDX = 'ef99f103692ef93b6b051ff7a71f87df50ad8e034b3c98b37053195f8471f82b'
ASCII_CONTAINS_CI = '924841a7fb5dd5b77959f16afe004b072871fa1cffde2c0b886b76f8c61c6bba'
# Blood 0.0.29 regenerated the same bodies with new helper IDs. Keep these
# exact fingerprints separate so an unrelated function can never opt in.
INITIALIZE_HANDLES_V18 = 'ff96fddf3199e6c87bf534c91ee99bbde1eceb845e9949949ab879e1c1f97850'
PACKED_STR_IDX_V18 = '5e45df187540c72d2846c403a4e4fdb72c4f6bc19e54f18982746dbd1fc3b570'
BUFFER_PUSH_SLOT = '4295461691f922b07d655b283f14039e8c3d4bbc343f535a820dd1eff4e701f1'
BUFFER_PUSH_SLOT_ALIGNED = 'a74879a7d680c0144a71bfbfb9169cb943c96833f0d7124e767c1b86eba9b5fe'
INITIALIZE_HANDLES_V030 = '4f6ecaf2182f2c5b57aa19b49974af73a6ecd224c5f5c80e5d8ab5d061293423'
# Blood 0.0.30 push slots call the growth helper directly.
BUFFER_PUSH_SLOT_V030 = (
    '70329342a0e128a04fd1041f78f1344fdc05fd95f0750eaed0ded77df62c4d39',
    '1109b97e2b502b1e8814053a060683a6f7421d1d89bd92edff21565ec2c266fb',
)


def optimize_body(args, body):
    digest = sha256(f"{args}) {{\n{body}".encode()).hexdigest()
    if digest in (BUFFER_PUSH_SLOT, BUFFER_PUSH_SLOT_ALIGNED) or digest in BUFFER_PUSH_SLOT_V030:
        # A wasm32 buffer holds a pointer, padding, u64 length and u64 capacity.
        # Read the header once. For small in-capacity pushes the high word of
        # the length stays zero and the address calculation fits a PHP integer.
        # Keep the checked translation for growth, wide values and bad pointers.
        start = '$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;'
        return body.replace(start, r"""if ($l0 >= 0 && $l0 <= $__bloodpdfEngineN - 24 && $l1 >= 0 && $l1 <= 0x7FFFFFFF) {
    [, $ptr, $len, $cap] = \unpack('P3', $__bloodpdfEngineM, $l0);
    if ($len >= 0 && $len < $cap && $cap <= 0xFFFFFFFF) {
        __storeI32($l0 + 8, $len + 1);
        return (($ptr & 0xFFFFFFFF) + $len * $l1) & 0xFFFFFFFF;
    }
}
""" + start, 1)
    if digest in (PACKED_STR_IDX, PACKED_STR_IDX_V18):
        # html.blood: the table starts at byte 1. Only whole, nonempty
        # entries can match. The number of earlier separators is the index.
        start = '$t8 = __loadI328U($l9);'
        return body.replace(start, r"""if ($l4 > 0 && $l4 <= $l6 - 2 && $l6 <= 65536
    && $l6 <= $__bloodpdfEngineN - $l7 && $l4 <= $__bloodpdfEngineN - $l9) {
    __deadline();
    $needle = __mem_read($l9, $l4);
    if (\str_contains($needle, ';')) return 0xFFFFFFFF;
    $table = __mem_read($l7, $l6);
    $table[0] = ';';
    $pos = \strpos($table, ';'.$needle.';');
    return $pos === false ? 0xFFFFFFFF : \substr_count($table, ';', 0, $pos);
}
""" + start)
    if digest == ASCII_CONTAINS_CI:
        # engine.blood: PHP 8.2+ strtolower folds only ASCII. Overlap chunks
        # so a paged-media keyword can span a boundary, with bounded scratch space.
        start = '$l5 = 0;\n$t7 = __loadI328U($l1);'
        return body.replace(start, r"""if ($l5 > 0 && $l5 <= 1024 && $l3 >= $l5
    && $l3 <= $__bloodpdfEngineN - $l9 && $l5 <= $__bloodpdfEngineN - $l1) {
    $needle = __mem_read($l1, $l5);
    for ($pos = 0; $pos <= $l8; $pos += 65536) {
        __deadline();
        $chunk = __mem_read($l9 + $pos, \min(65536 + $l5 - 1, $l3 - $pos));
        if (\str_contains(\strtolower($chunk), $needle)) return 1;
    }
    return 0;
}
""" + start)
    if digest == INITIALIZE_HANDLES:
        # Coalesce the allocator's 8192 zero stores. Preserve the terminating
        # iteration and check the deadline once per 64 KiB, as in the loop.
        return body.replace("""__storeI64($l8, 0);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l3 = __add64($l3, 8);""", """__fill($__bloodpdfEngineM, $l8, 0, 65536);
__deadline();
$l8 += 65536;
$l3 = 65536;""")
    if digest == INITIALIZE_HANDLES_V18:
        # Blood 0.0.29 moved the native handle arena to a helper with the
        # same 64 KiB zeroing loop and different locals.
        return body.replace("""__storeI64($l8, 0);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l3 = __add64($l3, 8);""", """__fill($__bloodpdfEngineM, $l8, 0, 65536);
__deadline();
$l8 += 65536;
$l3 = 65536;""")
    if digest == INITIALIZE_HANDLES_V030:
        # Blood 0.0.30 lays out the same 64 KiB zeroing loop with the arena
        # pointer in $l7 and the counter in $l3.
        return body.replace("""__storeI64($l7, 0);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l3 = __add64($l3, 8);""", """__fill($__bloodpdfEngineM, $l7, 0, 65536);
__deadline();
$l7 += 65536;
$l3 = 65536;""")
    return body
