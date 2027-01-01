<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2649 {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = (($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
F2652::run(($l4 + 24) & 0xFFFFFFFF, $l2, $l3);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = !(($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
$t4 = !(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$l7 = 0;
__storeI64($l4 + 72, 0);
$l8 = ($l6 & 0xFFFFFFFF);
$l9 = ($l0 + $l8) & 0xFFFFFFFF;
$l10 = ($l5 & 0xFFFFFFFF);
$l11 = ($l0 + $l10) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l1 - $l3) ? $v64 : __sub64($l1, $l3));
$l13 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$t5 = __loadI328U((($l2 + $l8) & 0xFFFFFFFF));
$l14 = $t5;
$t6 = __loadI328U((($l2 + $l10) & 0xFFFFFFFF));
$l15 = $t6;
do {
do {
do {
$t7 = !((126 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
$l16 = (\is_int($v64 = $l12 + -127) ? $v64 : __add64($l12, -127));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = (($l16 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
F2653::run($l4, $l11, $l13, $l9, $l13, $l7, $l13, $l15, $l14);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t9;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t10;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t11;
$t12 = (($l5 | $l17) === 0);
if ($t12) { break 2; }
$l18 = (int)(($l5 === 0));
$l6 = ($l18) ? 0 : $l17;
$l5 = ($l18) ? $l17 : $l5;
$l19 = (\is_int($v64 = $l7 + 64) ? $v64 : __add64($l7, 64));
$l17 = ($l18) ? $l19 : $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l5 === 0);
if ($t13) { break 2; }
do {
$l6 = __add64($l17, (__ctz64($l5)));
$t14 = (($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
$t15 = F2655::run($l0, $l1, $l6, $l2, $l3);
$t16 = $t15 & 1;
if ($t16) { break 7; }
$t17 = F2656::run($l0, $l1, $l6, $l2, $l3, ($l4 + 72) & 0xFFFFFFFF);
$t18 = $t17 & 1;
if ($t18) { break 8; }
} while (false);
$l5 = ((\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1))) & $l5;
$t19 = ($l5 !== 0);
if ($t19) { continue 1; }
break;
}
$l6 = 0;
$l5 = $l20;
$l17 = $l19;
$t20 = ($l20 !== 0);
if ($t20) { continue 2; }
} while (false);
break;
}
$l7 = (\is_int($v64 = $l7 + 128) ? $v64 : __add64($l7, 128));
continue 1;
}
} while (false);
$l21 = ($l7 & 0xFFFFFFFF);
$l18 = ($l0 + (($l10 + $l21) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = ($l0 + (($l8 + $l21) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t21 = __ltu64(31, ((\is_int($v64 = $l13 - $l7) ? $v64 : __sub64($l13, $l7))));
if ($t21) { break 1; }
$l15 = $l15 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = (($l12 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t22) { break 6; }
do {
if (($addr = $l18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$t24 = ($t23 !== $l15);
if ($t24) { break 1; }
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$t26 = ($t25 !== ($l14 & 255));
if ($t26) { break 1; }
do {
$t27 = F2655::run($l0, $l1, $l7, $l2, $l3);
$t28 = (($t27 & 1) === 0);
if ($t28) { break 1; }
$l1 = $l7;
break 8;
} while (false);
$t29 = F2656::run($l0, $l1, $l7, $l2, $l3, ($l4 + 72) & 0xFFFFFFFF);
$t30 = (($t29 & 1) === 0);
if ($t30) { break 1; }
$l6 = $l7;
break 6;
} while (false);
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
continue 1;
}
} while (false);
F2654::run(($l4 + 40) & 0xFFFFFFFF, $l11, $l13, $l9, $l13, $l7, $l15, $l14);
if (($addr = $l4 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 57) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 59) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 58) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t34 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 60) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 61) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 63) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 62) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 68) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 69) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 71) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 70) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 64) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t43 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 65) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 67) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 66) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 40) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 41) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 43) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t49 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 42) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t50 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 44) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t51 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 45) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t52 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 47) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 46) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 52) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t55 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 53) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t56 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 55) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 54) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t58 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t59 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 49) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t60 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 51) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t61 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 50) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t62 = \ord($__bloodpdfEngineM[$addr]);
$l5 = ((((((((((($t31 & 1) | (($t32 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t33 << (3 & 31)) & 0xFFFFFFFF) | ((($t34 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) | (((((($t35 & 1) | (($t36 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t37 << (3 & 31)) & 0xFFFFFFFF) | ((($t38 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) & 255) | ((((((($t39 & 1) | (($t40 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t41 << (3 & 31)) & 0xFFFFFFFF) | ((($t42 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((($t43 & 1) | (($t44 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t45 << (3 & 31)) & 0xFFFFFFFF) | ((($t46 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) << (8 & 31)) & 0xFFFFFFFF)))) & 65535) << (16 & 63)) | (((((((((($t47 & 1) | (($t48 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t49 << (3 & 31)) & 0xFFFFFFFF) | ((($t50 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) | (((((($t51 & 1) | (($t52 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t53 << (3 & 31)) & 0xFFFFFFFF) | ((($t54 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) & 255) | ((((((($t55 & 1) | (($t56 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t57 << (3 & 31)) & 0xFFFFFFFF) | ((($t58 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((($t59 & 1) | (($t60 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t61 << (3 & 31)) & 0xFFFFFFFF) | ((($t62 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) << (8 & 31)) & 0xFFFFFFFF)))) & 65535);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t63 = ($l5 === 0);
if ($t63) { break 2; }
do {
$l6 = __add64((__ctz64($l5)), $l7);
$t64 = (($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t64) { break 1; }
$t65 = F2655::run($l0, $l1, $l6, $l2, $l3);
$t66 = $t65 & 1;
if ($t66) { break 5; }
$t67 = F2656::run($l0, $l1, $l6, $l2, $l3, ($l4 + 72) & 0xFFFFFFFF);
$t68 = $t67 & 1;
if ($t68) { break 6; }
} while (false);
$l5 = ((\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1))) & $l5;
continue 1;
}
} while (false);
$l18 = ($l18 + 32) & 0xFFFFFFFF;
$l8 = ($l8 + 32) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 32) ? $v64 : __add64($l7, 32));
continue 1;
}
} while (false);
$l1 = $l6;
break 2;
} while (false);
$l5 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t69 = F2657::run(($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l1 - $l5) ? $v64 : __sub64($l1, $l5)), $l2, $l3);
$l1 = (\is_int($v64 = $t69 + $l5) ? $v64 : __add64($t69, $l5));
} while (false);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return $l1;
}
}
