<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2615 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
do {
do {
$t0 = (($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = (($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
$t2 = ($l3 === $l2);
if ($t2) { break 1; }
$t3 = __loadI328S((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t4 = (($t3 >= 0x80000000 ? $t3 - 0x100000000 : $t3) <= __s32(4294967231));
if ($t4) { break 3; }
} while (false);
do {
$t5 = ($l4 === $l2);
if ($t5) { break 1; }
$t6 = __loadI328S((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = (($t6 >= 0x80000000 ? $t6 - 0x100000000 : $t6) <= __s32(4294967231));
if ($t7) { break 4; }
} while (false);
F469::run($l0, ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l4 - $l3) ? $v64 : __sub64($l4, $l3)), 1140726275);
return;
} while (false);
F48::run(570363137, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(570363137, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(570363137, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
