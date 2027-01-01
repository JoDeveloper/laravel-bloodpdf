<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F828 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l6 = ($__bloodpdfEngineG0 - 3264) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = $l2 & 1;
if ($t0) { break 1; }
$t1 = ($l3 !== 0);
if ($t1) { break 1; }
$t2 = (($l4 & 255) === 0);
if ($t2) { break 1; }
do {
do {
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t3;
$t4 = ($l2 === 4294967295);
if ($t4) { break 1; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t5;
$l7 = $l2;
$t6 = !(($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t7;
$t8 = __loadI328U((($l4 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$t10 = (((int)(($l5 <= (0.0)))) === 0);
if ($t10) { break 3; }
do {
if (($addr = $l0 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$l8 = 0;
$l9 = ($l4 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI328($l9, 0);
if (($addr = $l9 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t13;
break 3;
} while (false);
__storeI64($l6 + 3256, 0);
__storeI64($l6 + 3248, $l3);
__storeI32($l6 + 3244, 0);
__storeI32($l6 + 3240, $l4);
F148::run(($l6 + 3240) & 0xFFFFFFFF, $l3, $l3, 156972943);
if (($addr = $l6 + 3240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t14;
if (($addr = $l6 + 3248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t15;
if (($addr = $l6 + 3256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t16;
__storeI64($l0 + 2632, $l11);
__storeI64($l0 + 2624, $l3);
__storeI32($l0 + 2620, 0);
__storeI32($l0 + 2616, $l4);
$l9 = ($l4 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t17;
__storeI328($l9, 0);
$t18 = ($l8 === 0);
if ($t18) { break 3; }
if (($addr = $l9 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t19;
$l8 = (int)(($l11 === 0));
break 2;
} while (false);
$l12 = ($l0 + 1304) & 0xFFFFFFFF;
$l13 = ($l6 + 2808) & 0xFFFFFFFF;
$l14 = ($l6 + 2840) & 0xFFFFFFFF;
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t20;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t21;
$l11 = $l7;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ((($l3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l3;
$l4 = ($l3 & 0xFFFFFFFF);
$l2 = ((($l15 + ((($l4 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF;
if (($addr = $l0 + 1568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t22;
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l7 === $l3);
if ($t24) { break 4; }
do {
do {
do {
$t25 = ($l10 === $l3);
if ($t25) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t26;
$t27 = ($l9 >= $l16);
if ($t27) { break 2; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l8 = ($l17 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t28 = __loadI328U((($l8 + 2708) & 0xFFFFFFFF));
$t29 = $t28;
if ($t29) { break 3; }
$t30 = __loadI328U((($l8 + 2740) & 0xFFFFFFFF));
$t31 = ($t30 < 2);
if ($t31) { break 3; }
F497::run(($l6 + 112) & 0xFFFFFFFF, $l12, $l9);
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 8, $t32);
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13, $t33);
$t34 = F139::run($l12, ($l6 + 112) & 0xFFFFFFFF);
$l2 = $t34;
do {
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = ($t35 !== 0);
if ($t36) { break 1; }
__storeI64($l6 + 3256, 0);
__storeI64($l6 + 3248, $l11);
__storeI32($l6 + 3244, 0);
__storeI32($l6 + 3240, $l15);
F474::run(($l6 + 3240) & 0xFFFFFFFF, $l11, $l11, 156972943);
if (($addr = $l6 + 3240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t37;
if (($addr = $l6 + 3248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t38;
if (($addr = $l6 + 3256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 48, $t39);
__storeI64($l1 + 40, $l11);
__storeI32($l1 + 36, 0);
__storeI32($l1 + 32, $l15);
} while (false);
__storeI32((((($l15 + ((($l4 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF), $l2);
continue 5;
} while (false);
F48::run(78486471, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(78486471, 88);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = ($l2 + 104) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 16) & 0xFFFFFFFF, ($l9 + 8) & 0xFFFFFFFF, 96);
do {
$t40 = (($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t40) { break 1; }
F48::run(78486471, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = (($l10 >> 8) & 72057594037927935);
do {
do {
$t41 = $l8;
if ($t41) { break 1; }
$l2 = ($l4 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l6 + 3256, 0);
__storeI64($l6 + 3248, $l3);
__storeI32($l6 + 3244, 0);
__storeI32($l6 + 3240, $l4);
F148::run(($l6 + 3240) & 0xFFFFFFFF, $l3, $l3, 156972943);
if (($addr = $l6 + 3240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t42;
if (($addr = $l6 + 3248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t43;
if (($addr = $l6 + 3256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2632, $t44);
__storeI64($l0 + 2624, $l3);
__storeI32($l0 + 2620, 0);
__storeI32($l0 + 2616, $l4);
$l2 = ($l4 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
$t46 = ($t45 !== 1);
if ($t46) { break 1; }
F766::run($l2);
} while (false);
__storeI328($l2, 1);
__copy($__bloodpdfEngineM, ($l2 + 1) & 0xFFFFFFFF, ($l6 + 9) & 0xFFFFFFFF, 103);
__storeI648((($l2 + 111) & 0xFFFFFFFF), (($l7 >> 48) & 65535));
__storeI6416((($l2 + 109) & 0xFFFFFFFF), (($l7 >> 32) & 4294967295));
__storeI6432($l2 + 105, $l7);
__storeI328($l2 + 104, 1);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 3264) & 0xFFFFFFFF;
}
}
