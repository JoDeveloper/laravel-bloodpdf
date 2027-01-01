<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F129 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
do {
if (($addr = $l0 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $l1;
$t1 = !(($l4 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = (((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t3) === 0);
if ($t4) { break 1; }
do {
if (($addr = $l0 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
$t6 = ($l5 === 0);
if ($t6) { break 1; }
if (($addr = $l0 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l6 = ($t7 + (__mul32((($l5 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 !== $l1);
if ($t9) { break 1; }
do {
if (($addr = $l0 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = __loadI6432U($l6 + 4);
$l7 = $t11;
$t12 = !(($l7 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
__storeI64($l0 + 80, $l7);
} while (false);
__storeI64($l0 + 104, $l5);
} while (false);
F127::run($l0, $l1, $l2);
$l5 = (($l4 >> 9) & 36028797018963967);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = !(($l5 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN));
if ($t14) { break 2; }
$l4 = $l4 & 511;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($l5 & 0xFFFFFFFF);
$l1 = ($t15 + ((($l2 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = !(($l4 ^ \PHP_INT_MIN) < ($t16 ^ \PHP_INT_MIN));
if ($t17) { break 3; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l4 & 0xFFFFFFFF);
$t19 = __loadI3216U((((($t18 + (($l6 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 30) & 0xFFFFFFFF));
F141::run(($l3 + 4) & 0xFFFFFFFF, $l0, $t19);
$t20 = __loadF32($l3 + 4);
if (($addr = $l3 + 12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 14) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 16) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t24 = __loadF32($l3 + 8);
$t25 = F103::run($l0, $t20, ($l3 + 18) & 0xFFFFFFFF, $t21, $t22, $t23 | 2, $t24, 0);
$l8 = $t25;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t26;
$t27 = !(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t27) { break 4; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t28;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t30 = ($t29 !== 0);
if ($t30) { break 1; }
__storeI64($l3 + 40, 0);
__storeI64($l3 + 32, $l7);
__storeI32($l3 + 28, 0);
__storeI32($l3 + 24, $l1);
F106::run(($l3 + 24) & 0xFFFFFFFF, $l7, $l7, 3970129521);
if (($addr = $l3 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t31;
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t32;
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t33);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l1);
} while (false);
$l0 = ($l1 + ((($l2 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t34;
$t35 = !(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t35) { break 5; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t36;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t38 = ($t37 !== 0);
if ($t38) { break 1; }
__storeI64($l3 + 40, 0);
__storeI64($l3 + 32, $l5);
__storeI32($l3 + 28, 0);
__storeI32($l3 + 24, $l1);
F107::run(($l3 + 24) & 0xFFFFFFFF, $l5, $l5, 3970129521);
if (($addr = $l3 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t39;
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t40;
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t41);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l1);
} while (false);
__storeI3216((((($l1 + (($l6 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 30) & 0xFFFFFFFF), $l8);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1985064760, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1985064760, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1985064760, 90);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1985064760, 90);
throw new \RuntimeException('wasm trap: unreachable');
}
}
