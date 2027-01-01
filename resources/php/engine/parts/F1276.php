<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1276 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
if (($addr = $l0 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2;
$t3 = ($l8 === 4294967295);
if ($t3) { break 1; }
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t4;
$t5 = !(($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t6;
$t7 = __loadI32((((($l10 + ((($l8 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF));
$l11 = $t7;
$t8 = ($l11 === 0);
if ($t8) { break 2; }
$l12 = 0;
$l13 = 0;
$l14 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l3 === $l12);
if ($t9) { break 3; }
do {
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 !== $l11);
if ($t11) { break 1; }
do {
do {
do {
$t12 = !(($l12 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t13;
do {
$t14 = __loadF64((($l4 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t14;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t15;
$t16 = (((int)(($l16 > ($l17 + (0.5))))) === 0);
if ($t16) { break 1; }
$t17 = !(($l12 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t17) { break 3; }
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t19 = __loadF64((($t18 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $t19;
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 !== 0);
if ($t21) { break 1; }
__storeI64($l7 + 24, 0);
__storeI64($l7 + 16, $l9);
__storeI32($l7 + 12, 0);
__storeI32($l7 + 8, $l10);
F148::run(($l7 + 8) & 0xFFFFFFFF, $l9, $l9, 1412761277);
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t22;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t23;
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t24);
__storeI64($l1 + 8, $l9);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l10);
} while (false);
$l14 = ($l10 + ((($l8 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeF64((($l14 + 600) & 0xFFFFFFFF), $l16);
__storeF64((($l14 + 592) & 0xFFFFFFFF), $l18);
} while (false);
$t25 = !(($l12 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t25) { break 3; }
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t26 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l14, $l17 + $t27);
break 7;
} while (false);
F48::run(706380638, 37);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(706380638, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(706380638, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
continue 1;
}
} while (false);
F48::run(706380638, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t28;
$t29 = (((int)(($l12 === 0))) === 0);
if ($t29) { break 1; }
$l14 = 1298688;
break 2;
} while (false);
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t30;
if (($addr = $l0 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = ($t31 !== 0);
if ($t32) { break 1; }
__storeI64($l7 + 24, 0);
__storeI64($l7 + 16, $l12);
__storeI32($l7 + 12, 0);
__storeI32($l7 + 8, $l14);
F474::run(($l7 + 8) & 0xFFFFFFFF, $l12, $l12, 1412761277);
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t33;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t34;
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 48, $t35);
__storeI64($l0 + 40, $l9);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l14);
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = ($l12 === 0);
if ($t36) { break 2; }
F1276::run($l14, $l1, $l2, $l3, $l4, $l5, $l6);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l14 = ($l14 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
}
}
