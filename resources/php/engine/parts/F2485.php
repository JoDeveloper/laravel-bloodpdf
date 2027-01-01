<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2485 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l7 = ($l5 & 0xFFFFFFFF);
$l8 = ($l0 - (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l10 = __fdiv((1.0), (__u64tof(((\is_int($v64 = $l9 + $l5) ? $v64 : __add64($l9, $l5))))));
$l11 = 0.0;
$l12 = (\is_int($v64 = 0 - $l5) ? $v64 : __sub64(0, $l5));
$l5 = $l12;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l9 !== $l5);
if ($t0) { break 1; }
$l8 = ($l0 - (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l0 = ((((((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l5 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l5 === 0);
if ($t1) { break 4; }
$t2 = ($l3 === 0);
if ($t2) { break 6; }
__storeF64($l2, $l10 * $l11);
do {
$t3 = ($l12 < 0);
if ($t3) { break 1; }
$t4 = ($l12 >= $l4);
if ($t4) { break 1; }
$t5 = !(($l12 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t5) { break 8; }
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $l11 - $t6;
} while (false);
do {
$t7 = ($l9 >= $l4);
if ($t7) { break 1; }
$t8 = !(($l9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t8) { break 9; }
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $l11 + $t9;
} while (false);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t10 = ($l5 < 0);
if ($t10) { break 1; }
$t11 = ($l5 >= $l4);
if ($t11) { break 1; }
$t12 = !(($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t12) { break 4; }
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $l11 + $t13;
} while (false);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
} while (false);
return;
} while (false);
F48::run(7967311, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(7967311, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(7967311, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(7967311, 104);
throw new \RuntimeException('wasm trap: unreachable');
}
}
