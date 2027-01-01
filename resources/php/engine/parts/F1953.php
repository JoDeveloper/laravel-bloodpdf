<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1953 {
public static function run($l0, $l1) {
do {
do {
$t0 = (($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) >= __s32(((1 << ((($l1 + 4294967295) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF)));
if ($t0) { break 1; }
$l1 = ((4294967295 << ($l1 & 31)) & 0xFFFFFFFF) ^ 4294967295;
$t1 = (int)((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < ($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1)));
$l0 = ($l0 - $l1) & 0xFFFFFFFF;
$t2 = ($t1 !== ((int)((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < __s32(0)))));
if ($t2) { break 2; }
} while (false);
$s0 = $l0;
return $s0;
} while (false);
F45::run(1688982099, 19);
throw new \RuntimeException('wasm trap: unreachable');
}
}
