<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1474 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l6 === 0);
if ($t0) { break 1; }
$t1 = (((int)(($l7 <= (0.1)))) === 0);
if ($t1) { break 2; }
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l6 === 0);
if ($t2) { break 12; }
$t3 = ($l1 === 0);
if ($t3) { break 3; }
$t4 = ($l3 === 0);
if ($t4) { break 4; }
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2, $t5);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t6 = ($l10 < 1);
if ($t6) { break 9; }
$l11 = (\is_int($v64 = 0 - $l10) ? $v64 : __sub64(0, $l10));
$l4 = (int)(($l10 < 0));
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l12 === $l6);
if ($t7) { break 11; }
$l13 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$l7 = 0.0;
$l5 = $l11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l5 > $l10);
if ($t8) { break 2; }
$l14 = (\is_int($v64 = $l12 + $l5) ? $v64 : __add64($l12, $l5));
$t9 = (((int)(($l5 < 0))) !== ((int)(($l14 < $l12))));
if ($t9) { break 6; }
do {
$t10 = ($l14 < 0);
if ($t10) { break 1; }
$t11 = ($l14 >= $l6);
if ($t11) { break 1; }
$l15 = (\is_int($v64 = $l5 + $l10) ? $v64 : __add64($l5, $l10));
$t12 = ($l4 !== ((int)(($l15 < $l5))));
if ($t12) { break 8; }
$t13 = !(($l14 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t13) { break 9; }
$t14 = !(($l15 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t14) { break 10; }
$t15 = __loadF64((($l0 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t16 = __loadF64((($l8 + (((($l15 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $l7 + ($t15 * $t16);
} while (false);
$l14 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$t17 = ($l14 < $l5);
if ($t17) { break 10; }
$l5 = $l14;
continue 1;
}
} while (false);
$t18 = ($l12 === $l3);
if ($t18) { break 9; }
__storeF64((($l2 + (((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l7);
$l12 = $l13;
continue 1;
}
} while (false);
F48::run(1571544602, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1571544602, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1571544602, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1571544602, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1571544602, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1571544602, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1571544602, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1571544602, 88);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l14 = __sat_s64((\floor((($l7 * (1.8799712)) + (0.5)))));
$t19 = ($l14 > 1);
if ($t19) { break 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l6 === 0);
if ($t20) { break 3; }
$t21 = ($l1 === 0);
if ($t21) { break 5; }
$t22 = ($l3 === 0);
if ($t22) { break 6; }
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2, $t23);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t24 = (($l14 & 1) === 0);
if ($t24) { break 2; }
$l14 = __shru64(((\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1))), 1);
F2485::run($l0, $l1, $l2, $l3, $l6, $l14, $l14);
F2485::run($l2, $l3, $l4, $l5, $l6, $l14, $l14);
F2485::run($l4, $l5, $l2, $l3, $l6, $l14, $l14);
} while (false);
return;
} while (false);
$l14 = (($l14 >> 1) & 9223372036854775807);
$l12 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
F2485::run($l0, $l1, $l2, $l3, $l6, $l14, $l12);
F2485::run($l2, $l3, $l4, $l5, $l6, $l12, $l14);
F2485::run($l4, $l5, $l2, $l3, $l6, $l14, $l14);
return;
} while (false);
F48::run(1571544602, 117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1571544602, 113);
throw new \RuntimeException('wasm trap: unreachable');
}
}
