<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F627 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
do {
if (($addr = $l0 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l5 = (($l1 >> 9) & 36028797018963967);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
$t3 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t3) { break 2; }
$l1 = $l1 & 511;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
$l8 = ($l5 & 0xFFFFFFFF);
$l9 = ($l7 + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
$t6 = !(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t6) { break 3; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t7;
$l9 = ($l1 & 0xFFFFFFFF);
$l11 = ($l10 + (($l9 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t8;
$t9 = __loadF32($l11 + 8);
$l13 = $t9;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 !== 0);
if ($t11) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l6);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l7);
F106::run(($l4 + 8) & 0xFFFFFFFF, $l6, $l6, 4218972693);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t12;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t13;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t14);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l7);
$l10 = ($l7 + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t15;
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t16;
} while (false);
$t17 = !(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t17) { break 4; }
$l13 = __f32(($l2 + $l13));
do {
$l7 = ($l7 + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 !== 0);
if ($t19) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l5);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l10);
F107::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l5, 4218972693);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t20;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t21;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t22);
__storeI64($l7 + 8, $l5);
__storeI32($l7 + 4, 0);
__storeI32($l7, $l10);
} while (false);
__storeF32((((($l10 + (($l9 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF), $l13);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($t23 + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t24;
$t25 = !(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t25) { break 5; }
$l2 = $l3 + $l12;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t26;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t28 = ($t27 !== 0);
if ($t28) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l5);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l8);
F107::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l5, 4218972693);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t29;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t30;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t31);
__storeI64($l0 + 8, $l1);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l8);
} while (false);
__storeF64((($l8 + (($l9 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(2109486346, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2109486346, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2109486346, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2109486346, 35);
throw new \RuntimeException('wasm trap: unreachable');
}
}
