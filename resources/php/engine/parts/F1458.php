<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1458 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l8 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
__storeI64($l8 + 88, 0);
__storeI64($l8 + 80, 0);
__storeI64($l8 + 72, 0);
$l10 = __sub64($l2, (((int)(($l2 !== 0)))));
$l11 = $l4 - $l6;
$l12 = $l4 + $l6;
$t0 = F2418::run($l4, $l11, $l12);
$l13 = $t0;
$l14 = $l5 - $l6;
$l15 = $l5 + $l6;
$t1 = F2418::run($l5, $l14, $l15);
$l16 = $t1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l9 === $l10);
if ($t2) { break 2; }
$l17 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l18 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
if (($addr = $l18 + 35) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t3;
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t4;
$l21 = ($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t5;
do {
do {
do {
do {
if (($addr = $l21 + 35) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = $t6;
if ($t7) { break 1; }
do {
$t8 = $l19 & 255;
if ($t8) { break 1; }
if (($addr = $l21 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t9;
__storeI32($l8 + 68, $l23);
$l24 = $l23 >> (16 & 31);
$l25 = $l23 >> (8 & 31);
break 3;
} while (false);
if (($addr = $l18 + 34) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$l24 = $t10;
if (($addr = $l18 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t11;
if (($addr = $l18 + 33) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$l25 = $t12;
__storeI32($l8 + 68, ((($l24 << (16 & 31)) & 0xFFFFFFFF) | $l23) | (($l25 << (8 & 31)) & 0xFFFFFFFF));
break 2;
} while (false);
if (($addr = $l21 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t13;
__storeI32($l8 + 68, $l23);
$l24 = $l23 >> (16 & 31);
$l25 = $l23 >> (8 & 31);
$t14 = (($l19 & 255) === 0);
if ($t14) { break 2; }
} while (false);
if (($addr = $l18 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t15;
break 2;
} while (false);
$l26 = $l23 & 16777215;
} while (false);
__storeI32($l8 + 64, $l26);
$l9 = $l17;
$l27 = $l20 - $l22;
$t16 = ($l27 <= (1.0E-6));
if ($t16) { continue 1; }
$l28 = $l26 >> (16 & 31);
$l29 = $l26 >> (8 & 31);
$l9 = __sat_u64((\ceil((($l27 * (360.0)) * (0.5)))));
$l30 = (((1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : 1;
$l31 = __u64tof($l30);
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t17 = ($l2 !== $l30);
if ($t17) { break 1; }
$l9 = $l17;
continue 3;
} while (false);
$l20 = __fdiv((__u64tof($l2)), $l31);
F884::run(($l8 + 60) & 0xFFFFFFFF, ($l8 + 68) & 0xFFFFFFFF, ($l8 + 64) & 0xFFFFFFFF, $l20);
$l20 = $l3 + (($l22 + ($l27 * $l20)) * (360.0));
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l32 = __fdiv((__u64tof($l2)), $l31);
F884::run(($l8 + 56) & 0xFFFFFFFF, ($l8 + 68) & 0xFFFFFFFF, ($l8 + 64) & 0xFFFFFFFF, $l32);
$l32 = $l3 + (($l22 + ($l27 * $l32)) * (360.0));
do {
if (($addr = $l8 + 63) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t18;
$t19 = $l18;
if ($t19) { break 1; }
__storeI328($l8 + 62, $l24);
__storeI328($l8 + 61, $l25);
__storeI328($l8 + 60, $l23);
$l18 = 0;
} while (false);
$l20 = $l20 * (0.017453292519943295);
$l32 = $l32 * (0.017453292519943295);
do {
if (($addr = $l8 + 59) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t20;
$t21 = $l21;
if ($t21) { break 1; }
__storeI328($l8 + 58, $l28);
__storeI328($l8 + 57, $l29);
__storeI328($l8 + 56, $l26);
$l21 = 0;
} while (false);
$t22 = F219::run($l20);
$l33 = $t22;
$t23 = F218::run($l20);
$l20 = $t23;
$t24 = F219::run($l32);
$l34 = $t24;
$t25 = F218::run($l32);
$l32 = $t25;
$t26 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t26, 0);
$l9 = 4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l9 === 0);
if ($t27) { break 2; }
F2419::run(($l8 + 72) & 0xFFFFFFFF, $l13);
F2419::run(($l8 + 72) & 0xFFFFFFFF, $l16);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
continue 1;
}
} while (false);
$l34 = $l4 + ($l6 * $l34);
$l32 = $l5 + ($l6 * $l32);
F2420::run(($l8 + 72) & 0xFFFFFFFF, $l4, $l5, $l34, $l32, $l11, $l12, $l14, $l15, 1);
$l33 = $l4 + ($l6 * $l33);
$l20 = $l5 + ($l6 * $l20);
F2420::run(($l8 + 72) & 0xFFFFFFFF, $l34, $l32, $l33, $l20, $l11, $l12, $l14, $l15, 1);
F2420::run(($l8 + 72) & 0xFFFFFFFF, $l33, $l20, $l4, $l5, $l11, $l12, $l14, $l15, 0);
$l19 = $l21;
$l35 = $l18;
do {
$t28 = $l7 & 1;
if ($t28) { break 1; }
if (($addr = $l8 + 60) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t29;
$t30 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t30, $l21);
if (($addr = $l8 + 61) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t31;
$t32 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t32, $l19);
if (($addr = $l8 + 62) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$l35 = $t33;
$t34 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t34, $l35);
if (($addr = $l8 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
$l36 = $t35;
$t36 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t36, $l36);
if (($addr = $l8 + 57) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
$l37 = $t37;
$t38 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t38, $l37);
if (($addr = $l8 + 58) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t39;
$t40 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t40, $l18);
$t41 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t41, $l36);
$t42 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t42, $l37);
} while (false);
$t43 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t43, $l18);
$t44 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t44, $l21);
$t45 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t45, $l19);
$t46 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t46, $l35);
continue 1;
}
break;
}
} while (false);
__storeI64($l8 + 48, 0);
__storeI64($l8 + 40, 0);
__storeI64($l8 + 32, 0);
F98::run(($l8 + 32) & 0xFFFFFFFF, 1092884, 27);
$l13 = $l7 & 1;
F98::run(($l8 + 32) & 0xFFFFFFFF, ($l13) ? 1050065 : 1067334, ($l13) ? 11 : 10);
F98::run(($l8 + 32) & 0xFFFFFFFF, 1060901, 67);
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, ($l13) ? 5 : 13);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, ($l13) ? 1060391 : 1060383);
F1448::run(($l8 + 32) & 0xFFFFFFFF, $l11, $l12, $l14, $l15, ($l8 + 8) & 0xFFFFFFFF);
if (($addr = $l8 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t47;
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t48;
if (($addr = $l8 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t49;
if (($addr = $l8 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t50;
$t51 = F1124::run($l0, (($l9 === 0)) ? 1298688 : $l16, $l9, (($l2 === 0)) ? 1298688 : $l18, $l2, 1);
$l13 = $t51;
do {
if (($addr = $l8 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t53 = ($t52 === 0);
if ($t53) { break 1; }
F85::run($l16);
} while (false);
do {
if (($addr = $l8 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t55 = ($t54 === 0);
if ($t55) { break 1; }
F85::run($l18);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 96) & 0xFFFFFFFF;
return $l13;
}
}
