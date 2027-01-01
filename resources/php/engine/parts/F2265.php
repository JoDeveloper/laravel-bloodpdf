<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2265 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l13 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
$l14 = 0;
$l15 = 0;
do {
if (($addr = $l10 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = F100::run(($l1 + 280) & 0xFFFFFFFF);
$l15 = $t2;
} while (false);
$l16 = ($l1 + 280) & 0xFFFFFFFF;
$t3 = F100::run($l16);
$l17 = $t3;
do {
if (($addr = $l10 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
$t6 = F100::run($l16);
$l14 = $t6;
} while (false);
$l18 = 0;
$l19 = 0;
$l20 = 0;
do {
$t7 = ($l12 !== 0);
if ($t7) { break 1; }
$l20 = 0;
if (($addr = $l10 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = (($t8 & 1) === 0);
if ($t9) { break 1; }
$t10 = F100::run($l16);
$l20 = $t10;
} while (false);
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
F2268::run($l1, $l17, $l6, $l7, $t11);
$l6 = 1;
do {
do {
do {
do {
$t12 = ($l9 === 0);
if ($t12) { break 1; }
$l21 = 0;
F78::run($l13, 0, 0, 0, 4, $l9, 0, 3815075513);
__storeI64($l13 + 64, 0);
__storeI32($l13 + 60, 0);
__storeI328($l13 + 54, 0);
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 72, $t13);
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l13 + 56, $t14);
$l22 = ($l1 + 808) & 0xFFFFFFFF;
$l23 = ($l1 + 784) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l21 === $l9);
if ($t15) { break 2; }
$l10 = ($l8 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l10 + 2) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l24 = $t16;
__storeI3216($l13 + 52, $l24);
if (($addr = $l10) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l6 = $t17;
__storeI3216($l13 + 50, $l6);
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
if (($addr = $l1 + 784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t18;
if (($addr = $l1 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t19;
$l18 = 0;
$l19 = 0;
$l6 = $l6 & 65535;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l7 === $l18);
if ($t20) { break 2; }
do {
do {
if (($addr = $l10) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t22 = ($t21 !== $l6);
if ($t22) { break 1; }
$t23 = __loadI3216U((($l10 + 2) & 0xFFFFFFFF));
$t24 = ($t23 === ($l24 & 65535));
if ($t24) { break 2; }
} while (false);
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : __add64($l18, 1));
$l10 = ($l10 + 6) & 0xFFFFFFFF;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l1 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = !(($l18 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN));
if ($t26) { break 6; }
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t28 = __loadI32((($t27 + (($l19 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t28;
break 2;
} while (false);
$t29 = F1464::run($l16, ($l13 + 50) & 0xFFFFFFFF);
$l10 = $t29;
F1125::run($l1);
$t30 = F74::run($l23, 6, 1169921725);
$l19 = $t30;
if (($addr = $l13 + 54) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l19 + 4, $t31);
if (($addr = $l13 + 50) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l19, $t32);
$t33 = F74::run($l22, 4, 1169921725);
__storeI32($t33, $l10);
} while (false);
$t34 = F74::run(($l13 + 56) & 0xFFFFFFFF, 4, 3815075513);
__storeI32($t34, $l10);
continue 1;
}
} while (false);
if (($addr = $l13 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($t35 === 0));
if (($addr = $l13 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t36;
if (($addr = $l13 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t37;
} while (false);
$l10 = ($l1 + 688) & 0xFFFFFFFF;
if (($addr = $l1 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2267::run($l10, $t38, ($l1 + 712) & 0xFFFFFFFF, $l2);
if (($addr = $l1 + 844) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F904::run($l10, 1245432, $t39);
F98::run($l10, 1093854, 16);
F1444::run($l10, $l4, $l5, 1245600);
$t40 = (($l14 | $l15) === 0);
if ($t40) { break 2; }
F98::run($l10, 1060660, 12);
do {
$t41 = ($l15 === 0);
if ($t41) { break 1; }
F1813::run($l10, $l15);
F99::run($l10, 32);
} while (false);
F1813::run($l10, $l17);
do {
$t42 = ($l14 === 0);
if ($t42) { break 1; }
F99::run($l10, 32);
F1813::run($l10, $l14);
} while (false);
F99::run($l10, 93);
break 3;
} while (false);
F48::run(584960862, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F904::run($l10, 1247280, $l17);
} while (false);
do {
do {
$t43 = (((int)(($l18 === 0))) === 0);
if ($t43) { break 1; }
do {
$t44 = $l6;
if ($t44) { break 1; }
F85::run($l19);
} while (false);
if (($addr = $l1 + 860) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F904::run($l10, 1246920, $t45);
break 2;
} while (false);
if (($addr = $l1 + 852) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F904::run($l10, 1246464, $t46);
if (($addr = $l1 + 856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F904::run($l10, 1244928, $t47);
F2032::run($l10, 1246632, 1245312, $l19, $l18);
do {
$t48 = $l6;
if ($t48) { break 1; }
F85::run($l19);
} while (false);
F98::run($l10, 1068101, 3);
} while (false);
do {
if (($addr = $l1 + 560) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t49 = \ord($__bloodpdfEngineM[$addr]);
$t50 = (((($t49 + 4294967295) & 0xFFFFFFFF) & 255) > 5);
if ($t50) { break 1; }
F98::run($l10, 1067941, 58);
} while (false);
do {
if (($addr = $l1 + 864) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t51 = \ord($__bloodpdfEngineM[$addr]);
$t52 = ($t51 !== 1);
if ($t52) { break 1; }
if (($addr = $l1 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1422::run($l10, 1247448, $t53);
if (($addr = $l1 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t54;
__storeI64($l1 + 664, 0);
if (($addr = $l1 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t55;
__storeI64($l1 + 672, 0);
if (($addr = $l1 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t56;
__storeI64($l1 + 680, 0);
__storeI64($l13 + 40, $l21);
__storeI64($l13 + 32, $l7);
__storeI64($l13 + 24, $l18);
$t57 = F74::run(($l1 + 360) & 0xFFFFFFFF, 40, 3815075513);
$l19 = $t57;
__storeI328($l19 + 32, 0);
__storeI32($l19 + 28, 0);
__storeI32($l19 + 24, $l2);
if (($addr = $l13 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 16, $t58);
if (($addr = $l13 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 8, $t59);
if (($addr = $l13 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19, $t60);
} while (false);
do {
do {
$t61 = ($l12 === 0);
if ($t61) { break 1; }
F901::run($l10, 1245744, $l11, $l12);
break 2;
} while (false);
$t62 = ($l20 === 0);
if ($t62) { break 1; }
F904::run($l10, 1247424, $l20);
} while (false);
F98::run($l10, 1094094, 11);
do {
$t63 = (($l3 & 1) === 0);
if ($t63) { break 1; }
$t64 = F74::run(($l1 + 736) & 0xFFFFFFFF, 4, 3815075513);
__storeI32($t64, $l2);
$t65 = F74::run(($l1 + 760) & 0xFFFFFFFF, 8, 3815075513);
__storeF64($t65, $l5);
} while (false);
__storeI32($l0 + 8, $l20);
__storeI32($l0 + 4, $l14);
__storeI32($l0, $l15);
$__bloodpdfEngineG0 = ($l13 + 80) & 0xFFFFFFFF;
}
}
