<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F128 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
do {
do {
$t0 = $l2 & 1;
if ($t0) { break 1; }
$t1 = ($l3 == (0.0));
if ($t1) { break 2; }
} while (false);
if (($addr = $l0 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $l1;
$t3 = !(($l5 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$l6 = (($l5 >> 9) & 36028797018963967);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = !(($l6 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
$l5 = $l5 & 511;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l6 & 0xFFFFFFFF);
$l1 = ($t6 + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = !(($l5 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN));
if ($t8) { break 3; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l5 & 0xFFFFFFFF);
$t10 = __loadI3216U((((($t9 + (($l8 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 30) & 0xFFFFFFFF));
F141::run(($l4 + 4) & 0xFFFFFFFF, $l0, $t10);
$t11 = __loadF32($l4 + 4);
if (($addr = $l4 + 12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 14) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 16) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l1 = $t14;
if (($addr = $l4 + 22) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = F103::run($l0, $t11, ($l4 + 18) & 0xFFFFFFFF, $t12, $t13, ($l2 & 1) ? ($l1 | 16) : $l1, __f32($l3), $t15);
$l1 = $t16;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t17;
$t18 = !(($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t18) { break 4; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t19;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 !== 0);
if ($t21) { break 1; }
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, $l9);
__storeI32($l4 + 28, 0);
__storeI32($l4 + 24, $l2);
F106::run(($l4 + 24) & 0xFFFFFFFF, $l9, $l9, 1288446089);
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t22;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t23;
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t24);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
$l0 = ($l2 + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t25;
$t26 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t26) { break 5; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t27;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 !== 0);
if ($t29) { break 1; }
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, $l6);
__storeI32($l4 + 28, 0);
__storeI32($l4 + 24, $l2);
F107::run(($l4 + 24) & 0xFFFFFFFF, $l6, $l6, 1288446089);
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t30;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t31;
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t32);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
__storeI3216((((($l2 + (($l8 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 30) & 0xFFFFFFFF), $l1);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return;
} while (false);
F48::run(644223044, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(644223044, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(644223044, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(644223044, 64);
throw new \RuntimeException('wasm trap: unreachable');
}
}
