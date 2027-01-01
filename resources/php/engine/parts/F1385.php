<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1385 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 3216) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
__storeI64($l4 + 1600, 0);
__storeI64($l4 + 1592, 0);
__storeI64($l4 + 1584, 0);
__storeI64($l4 + 1576, 0);
__storeI64($l4 + 1544, 0);
__storeI64($l4 + 1552, 0);
__storeI64($l4 + 1560, 0);
__storeI64($l4 + 1568, 0);
do {
do {
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = (($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
__storeI3216($l0 + 1504, 0);
__storeI64($l0 + 1488, 4637616900656857088);
__storeI64($l0 + 1480, 4642120500284227584);
__storeI328($l0, 0);
__storeI328($l0 + 1506, 0);
__storeI64($l0 + 1496, 4611686018427387904);
break 2;
} while (false);
F1895::run(($l4 + 1576) & 0xFFFFFFFF, $l1, $l2, 1246992);
$l6 = 0;
$l7 = 1097352;
$l8 = 1097352;
$l9 = 0;
$l10 = 0;
do {
if (($addr = $l4 + 1576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
if (($addr = $l4 + 1600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t4;
if (($addr = $l4 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
if (($addr = $l4 + 1588) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
if (($addr = $l4 + 1584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t7;
} while (false);
__storeI64($l4 + 3208, $l10);
__storeI64($l4 + 3200, $l5);
__storeI32($l4 + 3196, $l9);
__storeI32($l4 + 3192, $l8);
F1895::run(($l4 + 1544) & 0xFFFFFFFF, $l1, $l2, 1240312);
$l5 = 0;
$l10 = 0;
do {
if (($addr = $l4 + 1544) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
if (($addr = $l4 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t10;
if (($addr = $l4 + 1560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t11;
if (($addr = $l4 + 1556) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t12;
if (($addr = $l4 + 1552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t13;
} while (false);
__storeI64($l4 + 3184, $l10);
__storeI64($l4 + 3176, $l5);
__storeI32($l4 + 3172, $l6);
__storeI32($l4 + 3168, $l7);
__storeI64($l4 + 3148, 0);
__storeI32($l4 + 3144, 1097352);
__storeI64($l4 + 3156, 0);
__storeI32($l4 + 3164, 0);
F191::run(($l4 + 3192) & 0xFFFFFFFF, ($l4 + 3144) & 0xFFFFFFFF);
F186::run(($l4 + 3144) & 0xFFFFFFFF, 1093912, 1, 4114901801);
F191::run(($l4 + 3168) & 0xFFFFFFFF, ($l4 + 3144) & 0xFFFFFFFF);
F1744::run(($l4 + 40) & 0xFFFFFFFF, ($l4 + 3144) & 0xFFFFFFFF);
__storeI32($l4 + 3124, 0);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t14;
__storeI64($l4 + 3136, $l5);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3128, $t15);
if (($addr = $l4 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 3120, $t16);
do {
if (($addr = $l4 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 < 1);
if ($t18) { break 1; }
F64::run(($l4 + 3144) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
$t19 = F341::run(($l4 + 3120) & 0xFFFFFFFF, 1227528);
$t20 = (($t19 & 1) === 0);
if ($t20) { break 1; }
$t21 = ($l5 < 1);
if ($t21) { break 2; }
F64::run(($l4 + 3120) & 0xFFFFFFFF);
break 2;
} while (false);
$t22 = F341::run(($l4 + 3120) & 0xFFFFFFFF, 1227600);
$l6 = $t22;
do {
$t23 = ($l5 < 1);
if ($t23) { break 1; }
F64::run(($l4 + 3120) & 0xFFFFFFFF);
} while (false);
$t24 = $l6 & 1;
if ($t24) { break 1; }
$l11 = 16.0;
break 2;
} while (false);
do {
do {
$t25 = (($l3 & 1) === 0);
if ($t25) { break 1; }
F1388::run(($l4 + 1648) & 0xFFFFFFFF, $l1, 0.0, 0.0);
break 2;
} while (false);
F311::run(($l4 + 1648) & 0xFFFFFFFF);
} while (false);
$t26 = F1745::run($l1, $l2, ($l4 + 1648) & 0xFFFFFFFF, $l3);
$l11 = $t26;
do {
do {
do {
$t27 = (($l3 & 1) === 0);
if ($t27) { break 1; }
if (($addr = $l1 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (\is_int($v64 = $t28 + 1) ? $v64 : __add64($t28, 1));
$l6 = 4294967272;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$t29 = ($l5 === 0);
if ($t29) { break 3; }
if (($addr = $l1 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$t31 = F1976::run(($t30 + $l6) & 0xFFFFFFFF);
$t32 = (($t31 & 1) === 0);
if ($t32) { continue 1; }
break 4;
}
} while (false);
F338::run(($l4 + 1648) & 0xFFFFFFFF);
break 3;
} while (false);
$l6 = 1;
$t33 = F1976::run(($l1 + 192) & 0xFFFFFFFF);
$t34 = (($t33 & 1) === 0);
if ($t34) { break 3; }
} while (false);
F338::run(($l4 + 1648) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 72) & 0xFFFFFFFF, ($l4 + 1648) & 0xFFFFFFFF, 1472);
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t35;
F1977::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 3192) & 0xFFFFFFFF, $l11, $l12);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t36;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t37;
do {
if (($addr = $l4 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t39 = ($t38 < 1);
if ($t39) { break 1; }
F64::run(($l4 + 3192) & 0xFFFFFFFF);
} while (false);
F1977::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 3168) & 0xFFFFFFFF, $l11, $l12);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t40;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t41;
do {
if (($addr = $l4 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t43 = ($t42 < 1);
if ($t43) { break 1; }
F64::run(($l4 + 3168) & 0xFFFFFFFF);
} while (false);
F1978::run(($l4 + 1608) & 0xFFFFFFFF, $l1, $l2);
$l2 = (int)(($l10 !== 0));
$l7 = (int)(($l5 !== 0));
$l11 = \unpack('e', \pack('q', $l14))[1];
if (($addr = $l4 + 1608) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t44;
$l15 = \unpack('e', \pack('q', $l13))[1];
$l12 = $l15;
do {
do {
do {
do {
do {
do {
$t45 = ($l5 === 1);
if ($t45) { break 1; }
$l12 = 225.0;
$t46 = (($l1 & 255) === 0);
if ($t46) { break 1; }
$t47 = ($l10 !== 1);
if ($t47) { break 1; }
if (($addr = $l4 + 1632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = (__fdiv($t48, $t49)) * $l11;
break 2;
} while (false);
$t50 = ($l10 === 1);
if ($t50) { break 1; }
$t51 = (($l1 & 255) === 0);
if ($t51) { break 2; }
if (($addr = $l4 + 1640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = __fdiv($t52, $t53);
do {
$t54 = ($l5 !== 1);
if ($t54) { break 1; }
$l11 = $l11 * $l15;
break 2;
} while (false);
$l11 = $l11 * (225.0);
} while (false);
do {
$t55 = ($l5 === 0);
if ($t55) { break 1; }
$t56 = ($l10 !== 0);
if ($t56) { break 3; }
} while (false);
$t57 = (($l1 & 255) === 0);
if ($t57) { break 3; }
if (($addr = $l4 + 1632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = __fdiv($t58, $t59);
break 4;
} while (false);
$l11 = 112.5;
$t60 = ($l5 === 0);
if ($t60) { break 2; }
$t61 = ($l10 === 0);
if ($t61) { break 2; }
} while (false);
$l15 = (($l11 > (0.0))) ? (__fdiv($l12, $l11)) : (1.0);
break 2;
} while (false);
$l15 = 0.0;
$t62 = $l3 & 1;
if ($t62) { break 1; }
$l15 = (($l11 > (0.0))) ? (__fdiv($l12, $l11)) : (2.0);
} while (false);
__storeI328($l0 + 1505, $l2);
__storeI328($l0 + 1504, $l7);
__storeF64($l0 + 1488, $l11);
__storeF64($l0 + 1480, $l12);
__storeI328($l0 + 1506, $l1);
__storeF64($l0 + 1496, $l15);
__storeI328($l0, $l6);
__copy($__bloodpdfEngineM, ($l0 + 1) & 0xFFFFFFFF, ($l4 + 65) & 0xFFFFFFFF, 1479);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 3216) & 0xFFFFFFFF;
}
}
