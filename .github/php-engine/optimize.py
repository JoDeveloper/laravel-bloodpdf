"""Use PHP built-ins where the translated Wasm operation has identical semantics."""
from hashlib import sha256


def arithmetic(header):
    # PHP promotes overflowing arithmetic to float. Only use an exact integer
    # result, otherwise let the translator's wrapping 64-bit code do the work.
    for name, op in [('add', '+'), ('sub', '-'), ('mul', '*')]:
        signature = f"function __{name}64(int $a, int $b): int {{ "
        header = header.replace(signature, signature + rf"$v = $a {op} $b; if (\is_int($v)) return $v; ")
    return header.replace('PHP_INT_', r'\PHP_INT_')


def memory_operations(header):
    # substr_replace needs a second copy of linear memory. When space is
    # tight, copy in place in memmove order, even for overlapping ranges.
    start = header.index('function __copy(')
    end = header.index('function __grow(', start)
    return header[:start] + r"""function __canCopy(int $bytes): bool
{
    if (!\function_exists('ini_get') || !\function_exists('ini_parse_quantity') || !\function_exists('memory_get_usage')) return false;
    $limit = \ini_parse_quantity(\ini_get('memory_limit'));
    return $limit < 0 || \memory_get_usage(true) + $bytes + 8192 <= $limit;
}
function __copy(string &$M, int $d, int $s, int $n): void
{
    $size = strlen($M);
    if ($d < 0 || $s < 0 || $n < 0 || $d + $n > $size - 8 || $s + $n > $size - 8) __oob(max($d, $s));
    if ($n === 0 || $d === $s) return;
    if ($n <= 512 + ($size >> 10)) {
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
    if ($n > 512 + ($size >> 10) && __canCopy($size + $n)) {
        $M = substr_replace($M, str_repeat($c, $n), $d, $n);
        return;
    }
    for ($i = 0; $i < $n; $i += 65536) {
        if ($i) __deadline();
        $end = min($i + 65536, $n);
        for ($j = $i; $j < $end; $j++) $M[$d + $j] = $c;
    }
}
""" + header[end:]


# Match the reviewed argument list and body, never a Wasm function number.
# A different translation automatically keeps its original checked loops.
INITIALIZE_HANDLES = 'fd3d36311381a8a37d95a58e5f11b7495c34f33529fcdd2865c0f24a33e8d925'
PACKED_STR_IDX = 'ef99f103692ef93b6b051ff7a71f87df50ad8e034b3c98b37053195f8471f82b'
ASCII_CONTAINS_CI = '924841a7fb5dd5b77959f16afe004b072871fa1cffde2c0b886b76f8c61c6bba'
# Blood 0.0.29 regenerated the same bodies with new helper IDs. Keep these
# exact fingerprints separate so an unrelated function can never opt in.
INITIALIZE_HANDLES_V18 = 'bd8f7ae5d577bfec1e4582fce5722a6a8899ac0d41278607543b1865fb3ded0e'
PACKED_STR_IDX_V18 = '5e45df187540c72d2846c403a4e4fdb72c4f6bc19e54f18982746dbd1fc3b570'
BUFFER_PUSH_SLOT = '4295461691f922b07d655b283f14039e8c3d4bbc343f535a820dd1eff4e701f1'
BUFFER_PUSH_SLOT_ALIGNED = 'a74879a7d680c0144a71bfbfb9169cb943c96833f0d7124e767c1b86eba9b5fe'


def optimize_body(args, body):
    digest = sha256(f"{args}) {{\n{body}".encode()).hexdigest()
    if digest in (BUFFER_PUSH_SLOT, BUFFER_PUSH_SLOT_ALIGNED):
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
        return body.replace("""__storeI64($l7, 0);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l3 = __add64($l3, 8);""", """__fill($__bloodpdfEngineM, $l7, 0, 65536);
__deadline();
$l7 += 65536;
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
    return body
