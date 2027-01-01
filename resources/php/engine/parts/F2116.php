<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2116 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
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
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0.0;
$l39 = 0;
$l40 = 0.0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 1776) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t0;
$l11 = (int)(($l7 > ($l10 + (0.0001))));
$t1 = ($l11 === 0);
if ($t1) { break 1; }
__storeF64($l2 + 576, $l7);
} while (false);
do {
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t2;
$t3 = ($l12 === 0);
if ($t3) { break 1; }
$l13 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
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
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 3660) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
$l14 = ($l13 & 0xFFFFFFFF);
if (($addr = $l2 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t6;
do {
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t7 !== 0);
if ($t8) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l12);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F474::run(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
if (($addr = $l9 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t9;
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t10;
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 280, $t11);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l15);
} while (false);
$t12 = F147::run(($l15 + ((($l14 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l0 + 3080) & 0xFFFFFFFF);
$l12 = $t12;
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t13;
$t14 = !(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t14) { break 5; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t15;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 !== 0);
if ($t17) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l16);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F148::run(($l9 + 800) & 0xFFFFFFFF, $l16, $l16, 3952801013);
if (($addr = $l9 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t18;
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t19;
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t20);
__storeI64($l0 + 3088, $l16);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l15);
} while (false);
$l14 = ($l12 & 0xFFFFFFFF);
$l15 = ($l15 + ((($l14 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI328((($l15 + 643) & 0xFFFFFFFF), 0);
__storeI3216((($l15 + 641) & 0xFFFFFFFF), 0);
__storeI32((($l15 + 644) & 0xFFFFFFFF), $l3);
__storeI328((($l15 + 640) & 0xFFFFFFFF), 1);
F1168::run(($l9 + 632) & 0xFFFFFFFF, $l0, $l3);
if (($addr = $l9 + 632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$t22 = ($t21 !== 1);
if ($t22) { break 4; }
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t23;
$t24 = (($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t24) { break 2; }
F48::run(1976400506, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l0 + 3663) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$t26 = ($t25 !== 1);
if ($t26) { break 1; }
if (($addr = $l0 + 3664) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$t28 = (($t27 & 1) === 0);
if ($t28) { break 1; }
$l14 = ($l13 & 0xFFFFFFFF);
if (($addr = $l2 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t29;
do {
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t31 = ($t30 !== 0);
if ($t31) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l12);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F474::run(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
if (($addr = $l9 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t32;
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t33;
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 280, $t34);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l15);
} while (false);
$t35 = F147::run(($l15 + ((($l14 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l0 + 3080) & 0xFFFFFFFF);
$l12 = $t35;
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t36;
$t37 = !(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t37) { break 6; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t38;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t40 = ($t39 !== 0);
if ($t40) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l16);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F148::run(($l9 + 800) & 0xFFFFFFFF, $l16, $l16, 3952801013);
if (($addr = $l9 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t41;
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t42;
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t43);
__storeI64($l0 + 3088, $l16);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l15);
} while (false);
$l15 = ($l15 + (__mul32((($l12 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
__storeI328((($l15 + 643) & 0xFFFFFFFF), 0);
__storeI3216((($l15 + 641) & 0xFFFFFFFF), 0);
__storeI32((($l15 + 644) & 0xFFFFFFFF), $l3);
__storeI328((($l15 + 640) & 0xFFFFFFFF), 1);
} while (false);
F1168::run(($l9 + 608) & 0xFFFFFFFF, $l0, $l3);
if (($addr = $l9 + 608) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
$t45 = ($t44 !== 1);
if ($t45) { break 3; }
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t46;
$t47 = !(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t47) { break 7; }
if (($addr = $l9 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t48;
if (($addr = $l2 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t49;
$l14 = ($l13 & 0xFFFFFFFF);
do {
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t51 = ($t50 !== 0);
if ($t51) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l12);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F474::run(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
if (($addr = $l9 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t52;
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t53;
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 280, $t54);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l15);
} while (false);
$t55 = F147::run(($l15 + ((($l14 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l0 + 3080) & 0xFFFFFFFF);
$l12 = $t55;
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t56;
$t57 = !(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t57) { break 6; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t58;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t60 = ($t59 !== 0);
if ($t60) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l16);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F148::run(($l9 + 800) & 0xFFFFFFFF, $l16, $l16, 3952801013);
if (($addr = $l9 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t61;
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t62;
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t63);
__storeI64($l0 + 3088, $l16);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l15);
} while (false);
$l15 = ($l15 + (__mul32((($l12 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
break 2;
} while (false);
if (($addr = $l9 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t64;
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t65;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t67 = ($t66 !== 0);
if ($t67) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l16);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F148::run(($l9 + 800) & 0xFFFFFFFF, $l16, $l16, 3952801013);
if (($addr = $l9 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t68;
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t69;
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t70);
__storeI64($l0 + 3088, $l12);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l15);
} while (false);
$l15 = ($l15 + ((($l14 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
} while (false);
__storeF64((($l15 + 632) & 0xFFFFFFFF), $l7);
} while (false);
if (($addr = $l2 + 696) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t71 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 3664) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t72 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 3664, ($t71 | $t72) & 1);
do {
$t73 = (($l4 & 255) === 18);
if ($t73) { break 1; }
$l17 = $l3;
break 35;
} while (false);
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t74;
$t75 = !(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t75) { break 5; }
if (($addr = $l2 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t76;
if (($addr = $l2 + 648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t77;
do {
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t79 = ($t78 !== 0);
if ($t79) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l12);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l18);
F474::run(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
if (($addr = $l9 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t80;
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t81;
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 280, $t82);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l18);
} while (false);
if (($addr = $l2 + 687) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t83 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t83;
__storeI64($l9 + 728, 0);
__storeI64($l9 + 736, 0);
__storeI64($l9 + 744, 0);
__storeI64($l9 + 751, 0);
$l14 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $l3;
$t85 = !(($l17 ^ \PHP_INT_MIN) < ($t84 ^ \PHP_INT_MIN));
if ($t85) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t87 = __loadI32((($t86 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t87;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t89 = !(($l14 ^ \PHP_INT_MIN) < ($t88 ^ \PHP_INT_MIN));
if ($t89) { break 6; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t90;
do {
$t91 = F2021::run(($l0 + 1472) & 0xFFFFFFFF, $l3, 1238928);
$l12 = $t91;
$t92 = (($l12 & 255) !== 1);
if ($t92) { break 1; }
__storeI6432($l2 + 652, (($l12 >> 32) & 4294967295));
} while (false);
if (($addr = $l2 + 652) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t93;
$l22 = ($l21 + $l15) & 0xFFFFFFFF;
$t94 = (((int)((($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) < __s32(0)))) !== ((int)((($l22 >= 0x80000000 ? $l22 - 0x100000000 : $l22) < ($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21)))));
if ($t94) { break 7; }
$l15 = ($l20 + ((($l14 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l15 + 3068) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t95 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t95;
__storeI32($l2 + 652, $l22);
if (($addr = $l15 + 3069) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t96 = \ord($__bloodpdfEngineM[$addr]);
$t97 = $t96;
if ($t97) { break 34; }
F545::run(($l9 + 488) & 0xFFFFFFFF, ($l0 + 744) & 0xFFFFFFFF, $l3);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t99;
$l14 = ((($l12 & 255) === 0)) ? $l14 : ((((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF));
$t100 = !(($l14 ^ \PHP_INT_MIN) < ($t98 ^ \PHP_INT_MIN));
if ($t100) { break 8; }
$l23 = (int)(($l20 !== 4));
$l24 = $l19 & 255;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = ($t101 + ((($l14 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l25 + 3086) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t102 = \ord($__bloodpdfEngineM[$addr]);
$l26 = $t102;
if (($addr = $l25 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t104 = __loadI64((($l25 + 1960) & 0xFFFFFFFF));
if (($addr = $l25 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l25 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t106 = \ord($__bloodpdfEngineM[$addr]);
$t107 = F1173::run($l1, $t103, $t104, $t105, $t106, 100.0);
$l27 = $t107;
if (($addr = $l25 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t108;
__storeI32($l9 + 1532, $l28);
if (($addr = $l25 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t109 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t109;
if (($addr = $l25 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t110 = \ord($__bloodpdfEngineM[$addr]);
$l29 = $t110;
if (($addr = $l25 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t111;
if (($addr = $l15 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t112 = \ord($__bloodpdfEngineM[$addr]);
$l30 = $t112;
$l31 = ($l18 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t114;
F410::run(($l9 + 1496) & 0xFFFFFFFF, $l31, ($l0 + 2000) & 0xFFFFFFFF, (($l12 === 0)) ? 1298688 : $t113, $l12);
$t115 = F116::run($l1, $l27, $l7);
$l32 = $t115;
$t116 = F117::run($l1, $l27, $l7);
$l33 = -$t116;
$t117 = F1174::run($l1, $l27, $l25);
$l34 = $t117;
$l14 = 0;
do {
$t118 = ($l27 < 14);
if ($t118) { break 1; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = (int)(__ltu64(((($l27 + 4294967282) & 0xFFFFFFFF)), $t119));
} while (false);
$l18 = ($l23) ? $l20 : $l19;
$l23 = (int)(($l24 === 21));
F140::run(($l9 + 472) & 0xFFFFFFFF, $l14, $l34, $l32, $l33);
if (($addr = $l9 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t120;
$l19 = ($l0 + 1752) & 0xFFFFFFFF;
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t123;
F1366::run(($l9 + 456) & 0xFFFFFFFF, $l31, $l19, $t121, (($l12 === 0)) ? 1298688 : $t122, $l12, 0);
if (($addr = $l15 + 2016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t124;
__storeI64($l9 + 1488, $l12);
if (($addr = $l15 + 2000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1472, $t125);
if (($addr = $l15 + 2008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1480, $t126);
if (($addr = $l9 + 1504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t127;
$l33 = $l32 + ($l33 + $l35);
if (($addr = $l9 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t128;
$l24 = (int)(($l16 === 0));
if (($addr = $l9 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t129;
do {
do {
$t130 = ($l12 > 0);
if ($t130) { break 1; }
$t131 = ($l12 !== -5764607523034234880);
if ($t131) { break 2; }
} while (false);
F73::run(($l9 + 1472) & 0xFFFFFFFF);
} while (false);
$l14 = ($l23) ? $l20 : $l18;
$l34 = ($l24) ? $l33 : $l34;
do {
do {
do {
do {
do {
$t132 = $l26 & 1;
if ($t132) { break 1; }
if (($addr = $l9 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t133;
$l36 = ((($l12 >> 56) & 255)) & 31;
if (($addr = $l9 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l37 = $t134;
$t135 = (((($l12 < -6917529027641081856)) ? $l36 : $l37) !== 0);
if ($t135) { break 1; }
$t136 = (($l14 & 255) === 0);
if ($t136) { break 2; }
} while (false);
do {
$t137 = ($l16 !== 0);
if ($t137) { break 1; }
$t138 = __loadI328U((($l15 + 1488) & 0xFFFFFFFF));
$t139 = $t138;
if ($t139) { break 1; }
if (($addr = $l15 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t141 = __loadI64((($l15 + 1960) & 0xFFFFFFFF));
if (($addr = $l15 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t143 = \ord($__bloodpdfEngineM[$addr]);
$t144 = F1173::run($l1, $t140, $t141, $t142, $t143, 100.0);
$t145 = F1174::run($l1, $t144, $l15);
$l33 = $t145;
if (($addr = $l9 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t146;
$t147 = (((int)(($l38 < $l33))) === 0);
if ($t147) { break 1; }
if (($addr = $l31 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l31 + 24, ($l33 - $l38) + $t148);
} while (false);
$t149 = $l26 & 1;
if ($t149) { break 2; }
if (($addr = $l9 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t150;
$l36 = ((($l12 >> 56) & 255)) & 31;
if (($addr = $l9 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l37 = $t151;
} while (false);
$l20 = ($l0 + 3080) & 0xFFFFFFFF;
$t152 = (((($l12 < -6917529027641081856)) ? $l36 : $l37) === 0);
if ($t152) { break 2; }
if (($addr = $l9 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1380::run(($l9 + 1424) & 0xFFFFFFFF, $l0, $l1, ($l9 + 1472) & 0xFFFFFFFF, $l7, $l28, (int)((($l30 & 255) !== 0)), $t153, $l34 - $l35, 0);
do {
if (($addr = $l9 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t155 = ($t154 < 1);
if ($t155) { break 1; }
F64::run(($l9 + 1472) & 0xFFFFFFFF);
} while (false);
if (($addr = $l9 + 1424) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t156 = \ord($__bloodpdfEngineM[$addr]);
$t157 = ($t156 === 0);
if ($t157) { break 3; }
if (($addr = $l9 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t158;
if (($addr = $l9 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t159;
if (($addr = $l9 + 1432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t160;
$t161 = F147::run($l31, $l20);
$l36 = $t161;
$l20 = __mul32((($l36 & 0xFFFFFFFF)), 696);
$l12 = $l39;
$l15 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t162 = ($l12 === 0);
if ($t162) { break 21; }
__copy($__bloodpdfEngineM, ($l9 + 800) & 0xFFFFFFFF, $l15, 624);
do {
$t163 = ($l16 !== 0);
if ($t163) { break 1; }
F1866::run(($l9 + 800) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l37 = $t164;
$t165 = !(($l36 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN));
if ($t165) { break 13; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t166;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t168 = ($t167 !== 0);
if ($t168) { break 1; }
__storeI64($l9 + 1768, 0);
__storeI64($l9 + 1760, $l37);
__storeI32($l9 + 1756, 0);
__storeI32($l9 + 1752, $l14);
F148::run(($l9 + 1752) & 0xFFFFFFFF, $l37, $l37, 2057787771);
if (($addr = $l9 + 1752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t169;
if (($addr = $l9 + 1760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l37 = $t170;
if (($addr = $l9 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t171);
__storeI64($l0 + 3088, $l37);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l14);
} while (false);
$t172 = F74::run(((($l14 + $l20) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, 624, 2263002861);
__copy($__bloodpdfEngineM, $t172, ($l9 + 800) & 0xFFFFFFFF, 624);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l15 = ($l15 + 624) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l9 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t174 = ($t173 < 1);
if ($t174) { break 1; }
F64::run(($l9 + 1472) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 3596) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t175 + 1) & 0xFFFFFFFF;
$t176 = ($l15 === 0);
if ($t176) { break 13; }
if (($addr = $l0 + 3280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t177;
__storeI32($l9 + 828, $l15);
__storeI32($l9 + 824, $l21);
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, 9);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, 1055183);
$l15 = ($l0 + 3272) & 0xFFFFFFFF;
F1723::run($l15, ($l9 + 800) & 0xFFFFFFFF);
if (($addr = $l25 + 2144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l25 + 2152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t179;
F1195::run(($l9 + 312) & 0xFFFFFFFF, $l0, $l25, (($l16 === 0)) ? 1298688 : $t178, $l16, $l3);
if (($addr = $l9 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 776, $t180);
if (($addr = $l9 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 768, $t181);
if (($addr = $l9 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 760, $t182);
F1399::run($l15, $l12);
break 25;
} while (false);
$t183 = ($l12 < 1);
if ($t183) { break 1; }
F64::run(($l9 + 1472) & 0xFFFFFFFF);
} while (false);
do {
$t184 = (((($l14 + 4294967295) & 0xFFFFFFFF) & 255) > 2);
if ($t184) { break 1; }
$l33 = 1.0;
do {
$l38 = \floor((($l32 * (1.3333333333333333)) + (0.5)));
$l32 = \floor(((__fdiv($l38, (3.0))) + (0.5)));
$t185 = ($l32 < (1.0));
if ($t185) { break 1; }
$t186 = ($l32 != $l32);
if ($t186) { break 1; }
$l33 = $l32;
$t187 = ($l32 != (1.0));
if ($t187) { break 1; }
$l33 = 1.0;
} while (false);
if (($addr = $l9 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t188;
$t189 = F147::run($l31, $l20);
$l12 = $t189;
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t190;
$t191 = !(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t191) { break 11; }
$l40 = (\floor((((($l7 * (1.3333333333333333)) * (0.625)) + (7.0)) + (0.5)))) * (0.75);
$t192 = $l40 + $l32;
$l32 = $l33 * (0.75);
$l7 = $l32 * (0.5);
$l40 = ($l30 & 255) ? ($t192 - $l7) : ($l7 - $l40);
$l33 = $l7 + (($l34 - $l35) - (((\floor((__fdiv($l38, (6.0))))) + $l33) * (0.75)));
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t193;
$l20 = ($l12 & 0xFFFFFFFF);
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t195 = ($t194 !== 0);
if ($t195) { break 1; }
__storeI64($l9 + 1768, 0);
__storeI64($l9 + 1760, $l16);
__storeI32($l9 + 1756, 0);
__storeI32($l9 + 1752, $l15);
F148::run(($l9 + 1752) & 0xFFFFFFFF, $l16, $l16, 2057787771);
if (($addr = $l9 + 1752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t196;
if (($addr = $l9 + 1760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t197;
if (($addr = $l9 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t198);
__storeI64($l0 + 3088, $l12);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l15);
} while (false);
F1394::run(((($l15 + ((($l20 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, $l14, $l40, $l33, $l7, $l32, $l28);
break 35;
} while (false);
do {
$t199 = __loadI64((($l15 + 2640) & 0xFFFFFFFF));
$l12 = $t199;
$t200 = __loadI64((($l15 + 2632) & 0xFFFFFFFF));
$l20 = (int)(($l12 < -6917529027641081856));
$l36 = ($l20) ? (((($l12 >> 56) & 255)) & 31) : $t200;
$t201 = ($l36 === 0);
if ($t201) { break 1; }
if (($addr = $l15 + 2624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = ($l20) ? (($l15 + 2624) & 0xFFFFFFFF) : $t202;
if (($addr = $l0 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t203;
if (($addr = $l0 + 1440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ((((__mul32((($l12 & 0xFFFFFFFF)), 120)) + ((($l12 === 0)) ? 1298688 : $t204)) & 0xFFFFFFFF) + 4294967176) & 0xFFFFFFFF;
$l18 = ($l36 & 0xFFFFFFFF);
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t205 = ($l12 === 0);
if ($t205) { break 2; }
do {
do {
$t206 = __loadI64((($l15 + 16) & 0xFFFFFFFF));
$l16 = $t206;
$t207 = __loadI64((($l15 + 8) & 0xFFFFFFFF));
$l14 = (int)(($l16 < -6917529027641081856));
$t208 = ((($l14) ? (((($l16 >> 56) & 255)) & 31) : $t207) !== $l36);
if ($t208) { break 1; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t210 = F21::run(($l14) ? $l15 : $t209, $l20, $l18);
$t211 = ($t210 === 0);
if ($t211) { break 2; }
} while (false);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l15 = ($l15 + 4294967176) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t212 = __loadI64((($l15 + 56) & 0xFFFFFFFF));
$l12 = $t212;
$t213 = ($l12 === 0);
if ($t213) { break 1; }
$l14 = ($l12 & 0xFFFFFFFF);
if (($addr = $l15 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t214;
if (($addr = $l15 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = (int)(($l16 < -6917529027641081856));
$l16 = __add64((($l20) ? (((($l16 >> 56) & 255)) & 31) : $t215), -5);
$t216 = ((5 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t216) { break 3; }
if (($addr = $l15 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = ($l20) ? (($l15 + 24) & 0xFFFFFFFF) : $t217;
do {
do {
do {
do {
$t218 = ($l16 & 0xFFFFFFFF);
if ($t218 === 0) { break 1; } elseif ($t218 === 1) { break 6; } elseif ($t218 === 2) { break 4; } elseif ($t218 === 3) { break 2; } elseif ($t218 === 4) { break 7; } elseif ($t218 === 5) { break 3; } else { break 1; }
} while (false);
$t219 = __loadI6432U((($l20 + 1) & 0xFFFFFFFF));
$t220 = __loadI6432U($l20);
$t221 = ((($t219 << (32 & 63)) | $t220) !== 7234320770509859174);
if ($t221) { break 6; }
$t222 = (($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) < __s32(1));
if ($t222) { break 4; }
$t223 = (($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) > ($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14));
if ($t223) { break 4; }
$l14 = ($l21 + 4294967295) & 0xFFFFFFFF;
$t224 = !(($l14 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t224) { break 20; }
if (($addr = $l15 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t225 + ((($l14 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1584, $t226);
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1592, $t227);
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t228;
__storeI64($l9 + 1600, $l12);
do {
$t229 = ($l12 > 0);
if ($t229) { break 1; }
$t230 = ($l12 !== -5764607523034234880);
if ($t230) { break 31; }
} while (false);
F73::run(($l9 + 1584) & 0xFFFFFFFF);
break 30;
} while (false);
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t232 = ($t231 !== 7163375907957995891);
if ($t232) { break 5; }
$t233 = (($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) < __s32(1));
if ($t233) { break 3; }
$t234 = ($l14 === 0);
if ($t234) { break 20; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, 0);
__storeI64($l9 + 800, 0);
$l18 = ($l21 + 4294967295) & 0xFFFFFFFF;
$l21 = __divs32($l18, $l14);
$l20 = (($l21 | ((($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) >> (31 & 31)) & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF;
$l14 = ($l18 - (__mul32($l21, $l14))) & 0xFFFFFFFF;
$l36 = $l14;
$l18 = (($l14 * 24) & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t235 = ($l20 === 0);
if ($t235) { break 2; }
$t236 = !(($l36 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t236) { break 23; }
if (($addr = $l15 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t237 + $l18) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t239;
$l21 = (int)(($l16 < -6917529027641081856));
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F98::run(($l9 + 800) & 0xFFFFFFFF, ($l21) ? $l14 : $t238, ($l21) ? (((($l16 >> 56) & 255)) & 31) : $t240);
$l20 = ($l20 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l9 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t241;
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t242;
F639::run(($l9 + 408) & 0xFFFFFFFF, (($l12 === 0)) ? 1298688 : $l14, $l12);
if (($addr = $l9 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1600, $t243);
if (($addr = $l9 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1592, $t244);
if (($addr = $l9 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1584, $t245);
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t247 = ($t246 === 0);
if ($t247) { break 29; }
F85::run($l14);
break 29;
} while (false);
$t248 = F21::run($l20, 1059909, 10);
$t249 = $t248;
if ($t249) { break 4; }
$t250 = (($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) < __s32(1));
if ($t250) { break 2; }
$t251 = (($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) < __s32(2));
if ($t251) { break 2; }
__storeI64($l9 + 1768, 0);
__storeI64($l9 + 1760, 0);
__storeI64($l9 + 1752, 0);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t252 = (($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) < __s32(1));
if ($t252) { break 2; }
$l20 = ($l21 + 4294967295) & 0xFFFFFFFF;
$l21 = __divu($l20, $l14);
$l20 = ($l20 - (__mul32($l21, $l14))) & 0xFFFFFFFF;
$t253 = !(($l20 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t253) { break 23; }
if (($addr = $l15 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = ($t254 + ((($l20 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1560, $t255);
if (($addr = $l20 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1568, $t256);
if (($addr = $l20 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t257;
__storeI64($l9 + 1576, $l16);
do {
do {
$t258 = ($l16 > 0);
if ($t258) { break 1; }
$t259 = ($l16 !== -5764607523034234880);
if ($t259) { break 2; }
} while (false);
F73::run(($l9 + 1560) & 0xFFFFFFFF);
if (($addr = $l9 + 1576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t260;
} while (false);
if (($addr = $l9 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 1564) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F343::run(($l9 + 1752) & 0xFFFFFFFF, $t261, $t262, $t263, $l16);
continue 1;
}
} while (false);
__storeI64($l9 + 1720, 0);
__storeI64($l9 + 1712, 0);
__storeI64($l9 + 1704, 0);
if (($addr = $l9 + 1760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t264;
if (($addr = $l9 + 1752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t265;
$l14 = ((((__mul32((($l36 & 0xFFFFFFFF)), 24)) + $l21) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
$l12 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t266 = ($l12 === 0);
if ($t266) { break 2; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t268 = __loadI64((($l14 + 16) & 0xFFFFFFFF));
$l16 = $t268;
$l20 = (int)(($l16 < -6917529027641081856));
$t269 = __loadI64((($l14 + 8) & 0xFFFFFFFF));
F98::run(($l9 + 1704) & 0xFFFFFFFF, ($l20) ? $l14 : $t267, ($l20) ? (((($l16 >> 56) & 255)) & 31) : $t269);
$l14 = ($l14 + 4294967272) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
continue 1;
}
} while (false);
if (($addr = $l9 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l21, $l36, $t270);
if (($addr = $l9 + 1704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t271;
if (($addr = $l9 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t272;
F639::run(($l9 + 432) & 0xFFFFFFFF, (($l12 === 0)) ? 1298688 : $l14, $l12);
if (($addr = $l9 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1600, $t273);
if (($addr = $l9 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1592, $t274);
if (($addr = $l9 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1584, $t275);
if (($addr = $l9 + 1720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t277 = ($t276 === 0);
if ($t277) { break 28; }
F85::run($l14);
break 28;
} while (false);
$t278 = __loadI6432U((($l20 + 3) & 0xFFFFFFFF));
$t279 = __loadI6432U($l20);
$t280 = ((($t278 << (32 & 63)) | $t279) !== 7163382462128420206);
if ($t280) { break 3; }
$t281 = (($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) >= __s32(2));
if ($t281) { break 4; }
} while (false);
__storeI64($l9 + 728, 0);
__storeI64($l9 + 736, 0);
__storeI64($l9 + 744, 0);
__storeI64($l9 + 751, 0);
F1685::run(($l9 + 360) & 0xFFFFFFFF, 4, $l21);
if (($addr = $l9 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 776, $t282);
if (($addr = $l9 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 768, $t283);
if (($addr = $l9 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 760, $t284);
break 27;
} while (false);
$t285 = __loadI6432U((($l20 + 2) & 0xFFFFFFFF));
$t286 = __loadI6432U($l20);
$t287 = ((($t285 << (32 & 63)) | $t286) === 7163375856585505123);
if ($t287) { break 24; }
} while (false);
$l20 = ($l21 + 4294967295) & 0xFFFFFFFF;
$t288 = (($l20 >= 0x80000000 ? $l20 - 0x100000000 : $l20) < ($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21));
if ($t288) { break 22; }
F45::run(1377990126, 303);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t289 = (($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) > __s32(4294967295));
if ($t289) { break 1; }
$t290 = ($l21 === 2147483648);
if ($t290) { break 18; }
$l20 = (0 - $l21) & 0xFFFFFFFF;
break 21;
} while (false);
$l20 = $l21;
$t291 = $l21;
if ($t291) { break 20; }
if (($addr = $l15 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t292;
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1584, $t293);
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1592, $t294);
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t295;
__storeI64($l9 + 1600, $l12);
do {
$t296 = ($l12 > 0);
if ($t296) { break 1; }
$t297 = ($l12 !== -5764607523034234880);
if ($t297) { break 24; }
} while (false);
F73::run(($l9 + 1584) & 0xFFFFFFFF);
break 23;
} while (false);
$t298 = (($l14 & 255) === 20);
if ($t298) { break 18; }
F1685::run(($l9 + 336) & 0xFFFFFFFF, $l14, $l21);
if (($addr = $l9 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 776, $t299);
if (($addr = $l9 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 768, $t300);
if (($addr = $l9 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 760, $t301);
break 23;
} while (false);
F48::run(1976400506, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1028893885, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1028893885, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1028893885, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1028893885, 248);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1028893885, 365);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1028893885, 388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1377990126, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1377990126, 98);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1377990126, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1377990126, 161);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1377990126, 225);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t302 = __loadI64(0 + 1298456);
$l12 = $t302;
$l36 = $l12 & 4294967295;
__storeI64(0 + 1298456, ((($l36 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l36 + 1) ? $v64 : __add64($l36, 1)))) | ($l12 & -4294967296));
F349::run($l19, ($l19) ? ((($l16 === 0)) ? $l39 : 0) : $l39, $l16);
__storeI6432(0 + 1298456, $l12);
break 17;
} while (false);
if (($addr = $l15 + 1992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t303;
__storeI64($l9 + 776, $l12);
if (($addr = $l15 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 768, $t304);
if (($addr = $l15 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 760, $t305);
do {
$t306 = ($l12 > 0);
if ($t306) { break 1; }
$t307 = ($l12 !== -5764607523034234880);
if ($t307) { break 6; }
} while (false);
F73::run(($l9 + 760) & 0xFFFFFFFF);
break 5;
} while (false);
__storeI64($l9 + 1696, 0);
__storeI64($l9 + 1688, 0);
__storeI64($l9 + 1680, 0);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t308 = (($l20 >= 0x80000000 ? $l20 - 0x100000000 : $l20) < __s32(1));
if ($t308) { break 2; }
$l18 = __divu($l20, $l14);
$l20 = ($l20 - (__mul32($l18, $l14))) & 0xFFFFFFFF;
$t309 = !(($l20 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t309) { break 3; }
if (($addr = $l15 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = ($t310 + ((($l20 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1536, $t311);
if (($addr = $l20 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1544, $t312);
if (($addr = $l20 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t313 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t313;
__storeI64($l9 + 1552, $l16);
do {
do {
$t314 = ($l16 > 0);
if ($t314) { break 1; }
$t315 = ($l16 !== -5764607523034234880);
if ($t315) { break 2; }
} while (false);
F73::run(($l9 + 1536) & 0xFFFFFFFF);
if (($addr = $l9 + 1552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t316;
} while (false);
if (($addr = $l9 + 1536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t317 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 1540) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t319 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F343::run(($l9 + 1680) & 0xFFFFFFFF, $t317, $t318, $t319, $l16);
$l20 = $l18;
continue 1;
}
} while (false);
__storeI64($l9 + 1672, 0);
__storeI64($l9 + 1664, 0);
__storeI64($l9 + 1656, 0);
do {
$t320 = (($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) > __s32(4294967295));
if ($t320) { break 1; }
F99::run(($l9 + 1656) & 0xFFFFFFFF, 45);
} while (false);
if (($addr = $l9 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t321;
if (($addr = $l9 + 1680) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t322;
$l14 = ((((__mul32((($l36 & 0xFFFFFFFF)), 24)) + $l21) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
$l12 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t323 = ($l12 === 0);
if ($t323) { break 2; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t325 = __loadI64((($l14 + 16) & 0xFFFFFFFF));
$l16 = $t325;
$l20 = (int)(($l16 < -6917529027641081856));
$t326 = __loadI64((($l14 + 8) & 0xFFFFFFFF));
F98::run(($l9 + 1656) & 0xFFFFFFFF, ($l20) ? $l14 : $t324, ($l20) ? (((($l16 >> 56) & 255)) & 31) : $t326);
$l14 = ($l14 + 4294967272) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
continue 1;
}
} while (false);
if (($addr = $l9 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l21, $l36, $t327);
if (($addr = $l9 + 1656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t328;
if (($addr = $l9 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t329;
F639::run(($l9 + 384) & 0xFFFFFFFF, (($l12 === 0)) ? 1298688 : $l14, $l12);
if (($addr = $l9 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1600, $t330);
if (($addr = $l9 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t331 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1592, $t331);
if (($addr = $l9 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1584, $t332);
if (($addr = $l9 + 1672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t334 = ($t333 === 0);
if ($t334) { break 4; }
F85::run($l14);
break 4;
} while (false);
F48::run(1377990126, 248);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$t335 = ($l14 === 0);
if ($t335) { break 1; }
do {
$t336 = ($l20 !== 2147483648);
if ($t336) { break 1; }
$t337 = ($l14 === 4294967295);
if ($t337) { break 3; }
} while (false);
$l21 = __rems32($l20, $l14);
$l20 = ($l21 + $l14) & 0xFFFFFFFF;
$t338 = (((int)((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) < __s32(0)))) !== ((int)((($l20 >= 0x80000000 ? $l20 - 0x100000000 : $l20) < ($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21)))));
if ($t338) { break 3; }
do {
$t339 = ($l14 !== 4294967295);
if ($t339) { break 1; }
$t340 = ($l20 === 2147483648);
if ($t340) { break 5; }
} while (false);
$l14 = __rems32($l20, $l14);
$t341 = !__ltu64((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14)), $l12);
if ($t341) { break 5; }
if (($addr = $l15 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t342 + ((($l14 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t343 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1584, $t343);
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1592, $t344);
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t345 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t345;
__storeI64($l9 + 1600, $l12);
do {
$t346 = ($l12 > 0);
if ($t346) { break 1; }
$t347 = ($l12 !== -5764607523034234880);
if ($t347) { break 8; }
} while (false);
F73::run(($l9 + 1584) & 0xFFFFFFFF);
break 7;
} while (false);
F46::run(1377990126, 302);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1377990126, 302);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1377990126, 301);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1377990126, 300);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1377990126, 309);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l20 = ($l21 + 4294967295) & 0xFFFFFFFF;
$t348 = (($l20 >= 0x80000000 ? $l20 - 0x100000000 : $l20) >= ($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21));
if ($t348) { break 8; }
$t349 = ($l14 === 0);
if ($t349) { break 7; }
do {
$t350 = ($l20 !== 2147483648);
if ($t350) { break 1; }
$t351 = ($l14 === 4294967295);
if ($t351) { break 7; }
} while (false);
$l21 = __rems32($l20, $l14);
$l20 = ($l21 + $l14) & 0xFFFFFFFF;
$t352 = (((int)((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) < __s32(0)))) !== ((int)((($l20 >= 0x80000000 ? $l20 - 0x100000000 : $l20) < ($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21)))));
if ($t352) { break 5; }
do {
$t353 = ($l14 !== 4294967295);
if ($t353) { break 1; }
$t354 = ($l20 === 2147483648);
if ($t354) { break 5; }
} while (false);
$l14 = __rems32($l20, $l14);
$t355 = !__ltu64((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14)), $l12);
if ($t355) { break 3; }
if (($addr = $l15 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t356 + ((($l14 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1584, $t357);
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1592, $t358);
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t359;
__storeI64($l9 + 1600, $l12);
do {
$t360 = ($l12 > 0);
if ($t360) { break 1; }
$t361 = ($l12 !== -5764607523034234880);
if ($t361) { break 2; }
} while (false);
F73::run(($l9 + 1584) & 0xFFFFFFFF);
} while (false);
if (($addr = $l9 + 1600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1648, $t362);
if (($addr = $l9 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1640, $t363);
if (($addr = $l9 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t364 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1632, $t364);
__storeI64($l9 + 1612, 0);
__storeI32($l9 + 1608, 1097352);
__storeI64($l9 + 1620, 0);
__storeI32($l9 + 1628, 0);
F191::run(($l15 + 72) & 0xFFFFFFFF, ($l9 + 1608) & 0xFFFFFFFF);
F191::run(($l9 + 1632) & 0xFFFFFFFF, ($l9 + 1608) & 0xFFFFFFFF);
do {
if (($addr = $l9 + 1648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t366 = ($t365 < 1);
if ($t366) { break 1; }
F64::run(($l9 + 1632) & 0xFFFFFFFF);
} while (false);
F191::run(($l15 + 96) & 0xFFFFFFFF, ($l9 + 1608) & 0xFFFFFFFF);
if (($addr = $l9 + 1616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t367 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t367;
__storeI64($l9 + 743, $l12);
if (($addr = $l9 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t368;
__storeI64($l9 + 751, $l16);
if (($addr = $l9 + 1608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t369 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t369;
__storeI64($l9 + 735, $l36);
__storeI64($l9 + 760, $l36);
__storeI64($l9 + 768, $l12);
__storeI64($l9 + 776, $l16);
__storeI64($l9 + 744, 0);
__storeI64($l9 + 728, 0);
__storeI64($l9 + 736, 0);
__storeI64($l9 + 751, 0);
} while (false);
if (($addr = $l9 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t370;
__storeI64($l9 + 1672, $l12);
if (($addr = $l9 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t371;
__storeI64($l9 + 1664, $l16);
if (($addr = $l9 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1656, $t372);
do {
do {
$t373 = (((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $l16) === 0);
if ($t373) { break 1; }
$t374 = (($l30 & 255) === 0);
if ($t374) { break 9; }
$t375 = F887::run(($l9 + 760) & 0xFFFFFFFF, 1244232);
$l24 = $t375 & $l26;
$t376 = $l26 & 1;
if ($t376) { break 2; }
$t377 = F887::run(($l9 + 760) & 0xFFFFFFFF, 1223496);
$t378 = (($t377 & 1) === 0);
if ($t378) { break 2; }
if (($addr = $l9 + 1672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t379;
$l16 = (($l12 >> 56) & 255);
if (($addr = $l9 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t380;
$l15 = (int)(($l12 < -6917529027641081856));
$t381 = __ltu64((($l15) ? ($l16 & 30) : $l36), 2);
if ($t381) { break 2; }
__storeI32($l9 + 1564, 0);
__storeI64($l9 + 1576, (($l12 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l9 + 1656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l9 + 1560, ($l15) ? (($l9 + 1656) & 0xFFFFFFFF) : $t382);
$l12 = ($l15) ? ($l16 & 31) : $l36;
__storeI64($l9 + 1568, $l12);
F521::run(($l9 + 288) & 0xFFFFFFFF, ($l9 + 1560) & 0xFFFFFFFF, 0, (\is_int($v64 = $l12 + -2) ? $v64 : __add64($l12, -2)), 1, 2057787771);
__storeI64($l9 + 1768, 0);
__storeI32($l9 + 1756, 0);
__storeI32($l9 + 1752, 1088627);
if (($addr = $l9 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 816, $t383);
if (($addr = $l9 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 808, $t384);
if (($addr = $l9 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 800, $t385);
__storeI64($l9 + 1760, 1);
F191::run(($l9 + 800) & 0xFFFFFFFF, ($l9 + 1752) & 0xFFFFFFFF);
do {
if (($addr = $l9 + 1672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t387 = ($t386 < 1);
if ($t387) { break 1; }
F64::run(($l9 + 1656) & 0xFFFFFFFF);
} while (false);
if (($addr = $l9 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t388 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t388;
if (($addr = $l9 + 1760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t389 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t389;
if (($addr = $l9 + 1756) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t390;
if (($addr = $l9 + 1752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t391;
break 12;
} while (false);
if (($addr = $l9 + 1672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t392 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t393 = ($t392 < 1);
if ($t393) { break 12; }
F64::run(($l9 + 1656) & 0xFFFFFFFF);
break 12;
} while (false);
F1028::run(($l9 + 800) & 0xFFFFFFFF, ($l9 + 760) & 0xFFFFFFFF);
do {
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t394;
$t395 = ($l16 !== 0);
if ($t395) { break 1; }
$l14 = 1097352;
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t397 = ($t396 === 0);
if ($t397) { break 9; }
$t398 = __loadI6432U($l9 + 800);
F85::run($t398);
break 9;
} while (false);
if (($addr = $l9 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t399;
F1816::run(($l9 + 1752) & 0xFFFFFFFF, $l18, $l16, 1);
if (($addr = $l9 + 1672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t400 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t400;
if (($addr = $l9 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t401 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F97::run(($l9 + 1728) & 0xFFFFFFFF, (($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t401);
$l20 = ($l18 + 4) & 0xFFFFFFFF;
if (($addr = $l9 + 1752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t402 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t402;
if (($addr = $l9 + 1760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t403 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t403;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t404 = ($l12 === $l41);
if ($t404) { break 1; }
$l42 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$l15 = ($l23 + (__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t405 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t405;
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t406 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l37 = $t406;
do {
do {
do {
do {
do {
do {
if (($addr = $l15 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t407 = \ord($__bloodpdfEngineM[$addr]);
$t408 = $t407 & 1;
if ($t408) { break 1; }
$l12 = (\is_int($v64 = $l36 - $l37) ? $v64 : __sub64($l36, $l37));
$l12 = ((($l36 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? 0 : $l12;
$l36 = (\is_int($v64 = $l16 - $l37) ? $v64 : __sub64($l16, $l37));
$l36 = ((($l16 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? 0 : $l36;
$l15 = ($l18 + (((($l37 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t409 = ($l12 === 0);
if ($t409) { break 9; }
$t410 = ($l36 === 0);
if ($t410) { break 3; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t411 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1030::run(($l9 + 1728) & 0xFFFFFFFF, $t411);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : __add64($l36, -1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l9 + 1720, 0);
__storeI64($l9 + 1712, 0);
__storeI64($l9 + 1704, 0);
__storeI64($l9 + 1680, 0);
__storeI64($l9 + 1688, 0);
__storeI64($l9 + 1696, 0);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t412 = !(($l37 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t412) { break 2; }
$l12 = (\is_int($v64 = $l37 + 1) ? $v64 : __add64($l37, 1));
$l15 = ($l20 + (((($l37 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t413 = ($l36 !== $l12);
if ($t413) { break 1; }
$l12 = $l36;
break 3;
} while (false);
$t414 = !(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t414) { break 6; }
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t415 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t415;
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$t416 = F80::run($l14);
$t417 = $t416 & 1;
if ($t417) { continue 1; }
break;
}
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
} while (false);
F813::run(($l9 + 1704) & 0xFFFFFFFF, $l37);
F813::run(($l9 + 1680) & 0xFFFFFFFF, $l12);
$l37 = $l12;
continue 1;
}
} while (false);
if (($addr = $l9 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t418 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l37 = $t418;
$l43 = (\is_int($v64 = $l37 + -1) ? $v64 : __add64($l37, -1));
if (($addr = $l9 + 1680) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t419;
if (($addr = $l9 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t420 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l44 = $t420;
if (($addr = $l9 + 1704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t421;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t422 = ($l37 === 0);
if ($t422) { break 2; }
$t423 = !(($l43 ^ \PHP_INT_MIN) < ($l44 ^ \PHP_INT_MIN));
if ($t423) { break 5; }
$l37 = (\is_int($v64 = $l37 + -1) ? $v64 : __add64($l37, -1));
$l15 = ((($l37 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t424 = __loadI64((($l21 + $l15) & 0xFFFFFFFF));
$l39 = $t424;
$t425 = !(($l39 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t425) { break 6; }
$t426 = __loadI64((($l26 + $l15) & 0xFFFFFFFF));
$l36 = $t426;
$l12 = (\is_int($v64 = $l39 + 1) ? $v64 : __add64($l39, 1));
$l14 = ((($l39 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l15 = ($l20 + $l14) & 0xFFFFFFFF;
$t427 = __loadI32((($l18 + $l14) & 0xFFFFFFFF));
$t428 = F1286::run($t427);
$l14 = $t428;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F1030::run(($l9 + 1728) & 0xFFFFFFFF, $l14);
$t429 = !(($l12 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t429) { continue 2; }
$t430 = ($l16 === $l12);
if ($t430) { break 8; }
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t431 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t431;
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
do {
if (($addr = $l9 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t432 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t433 = ($t432 === 0);
if ($t433) { break 1; }
F85::run($l26);
} while (false);
$l12 = $l42;
if (($addr = $l9 + 1720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t435 = ($t434 === 0);
if ($t435) { continue 8; }
F85::run($l21);
break 7;
} while (false);
F48::run(747718083, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(747718083, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(747718083, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(747718083, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(747718083, 137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l9 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t437 = ($t436 === 0);
if ($t437) { break 1; }
F85::run($l23);
} while (false);
do {
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t438 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t439 = ($t438 === 0);
if ($t439) { break 1; }
F85::run($l18);
} while (false);
F264::run(($l9 + 264) & 0xFFFFFFFF, ($l9 + 1728) & 0xFFFFFFFF);
if (($addr = $l9 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t440 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t440;
if (($addr = $l9 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t441 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t441;
if (($addr = $l9 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t442 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t442;
break 11;
} while (false);
$l12 = $l42;
continue 1;
}
} while (false);
F48::run(1377990126, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1377990126, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1377990126, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1377990126, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1377990126, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1377990126, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l24 = 0;
if (($addr = $l9 + 1672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t443;
if (($addr = $l9 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t444;
if (($addr = $l9 + 1660) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t445 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t445;
if (($addr = $l9 + 1656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t446;
break 3;
} while (false);
$l16 = 0;
$l12 = 0;
} while (false);
$l15 = 0;
if (($addr = $l9 + 1672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t447 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t448 = ($t447 < 1);
if ($t448) { break 1; }
F64::run(($l9 + 1656) & 0xFFFFFFFF);
} while (false);
__storeI64($l9 + 1720, $l12);
__storeI64($l9 + 1712, $l16);
__storeI32($l9 + 1708, $l15);
__storeI32($l9 + 1704, $l14);
__storeI64($l9 + 1680, 0);
__storeI64($l9 + 1688, 0);
__storeI64($l9 + 1696, 0);
__storeI64($l9 + 1632, 0);
__storeI64($l9 + 1640, 0);
__storeI64($l9 + 1648, 0);
if (($addr = $l25 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t449;
do {
do {
do {
do {
do {
do {
$t450 = F1371::run($l1, $l27, ($l9 + 1704) & 0xFFFFFFFF);
$t451 = (($t450 & 1) === 0);
if ($t451) { break 1; }
F133::run(($l9 + 1680) & 0xFFFFFFFF, $l27);
if (($addr = $l9 + 1720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t452 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1624, $t452);
if (($addr = $l9 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t453 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1616, $t453);
if (($addr = $l9 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1608, $t454);
$t455 = F74::run(($l9 + 1632) & 0xFFFFFFFF, 24, 2057787771);
$l15 = $t455;
if (($addr = $l9 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t456 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t456);
if (($addr = $l9 + 1616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t457 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 8, $t457);
if (($addr = $l9 + 1608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t458 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15, $t458);
break 2;
} while (false);
if (($addr = $l9 + 1720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t459;
if (($addr = $l9 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l37 = (($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t460;
$l20 = ($l25 + 1960) & 0xFFFFFFFF;
$l36 = 0;
$l15 = 4294967295;
$l12 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t461 = !(($l12 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN));
if ($t461) { break 2; }
F119::run(($l9 + 784) & 0xFFFFFFFF, ($l9 + 1704) & 0xFFFFFFFF, $l12);
if (($addr = $l9 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t462 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t462;
if (($addr = $l25 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t463 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t464 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l25 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t465 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l25 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t466 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l9 + 784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t467 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t468 = F1219::run($l1, $l27, $t463, $t464, $t465, $t466, $t467);
$l14 = $t468;
do {
do {
$t469 = ($l15 === 4294967295);
if ($t469) { break 1; }
do {
$t470 = ($l14 !== $l15);
if ($t470) { break 1; }
$l14 = $l15;
break 3;
} while (false);
F133::run(($l9 + 1680) & 0xFFFFFFFF, $l15);
__storeI32($l9 + 1540, 0);
if (($addr = $l9 + 1720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t471;
__storeI64($l9 + 1552, (($l39 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l9 + 1704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = (int)(($l39 < -6917529027641081856));
__storeI32($l9 + 1536, ($l15) ? (($l9 + 1704) & 0xFFFFFFFF) : $t472);
if (($addr = $l9 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t473 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1544, ($l15) ? (((($l39 >> 56) & 255)) & 31) : $t473);
F521::run(($l9 + 216) & 0xFFFFFFFF, ($l9 + 1536) & 0xFFFFFFFF, $l36, $l12, 0, 2057787771);
if (($addr = $l9 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t474 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t474;
__storeI64($l9 + 1608, $l39);
if (($addr = $l9 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t475 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t475;
__storeI64($l9 + 1624, $l36);
if (($addr = $l9 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t476 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l43 = $t476;
__storeI64($l9 + 1616, $l43);
__storeI64($l9 + 720, $l36);
__storeI64($l9 + 704, $l39);
__storeI64($l9 + 712, $l43);
do {
do {
$t477 = ($l36 > 0);
if ($t477) { break 1; }
$t478 = ($l36 !== -5764607523034234880);
if ($t478) { break 2; }
} while (false);
F73::run(($l9 + 704) & 0xFFFFFFFF);
} while (false);
do {
$t479 = ($l36 < 1);
if ($t479) { break 1; }
F64::run(($l9 + 1608) & 0xFFFFFFFF);
} while (false);
if (($addr = $l9 + 704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 708) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t482 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t483 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F343::run(($l9 + 1632) & 0xFFFFFFFF, $t480, $t481, $t482, $t483);
} while (false);
$l36 = $l12;
} while (false);
$l16 = (\is_int($v64 = $l12 + $l16) ? $v64 : __add64($l12, $l16));
$t484 = (($l16 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t484) { break 4; }
$l15 = $l14;
$l12 = $l16;
continue 1;
}
} while (false);
do {
do {
$t485 = ($l15 === 4294967295);
if ($t485) { break 1; }
$t486 = !(($l36 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN));
if ($t486) { break 2; }
F133::run(($l9 + 1680) & 0xFFFFFFFF, $l15);
__storeI32($l9 + 684, 0);
if (($addr = $l9 + 1720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t487 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t487;
__storeI64($l9 + 696, (($l12 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l9 + 1704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t488 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = (int)(($l12 < -6917529027641081856));
__storeI32($l9 + 680, ($l15) ? (($l9 + 1704) & 0xFFFFFFFF) : $t488);
if (($addr = $l9 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t489 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 688, ($l15) ? (((($l12 >> 56) & 255)) & 31) : $t489);
F521::run(($l9 + 240) & 0xFFFFFFFF, ($l9 + 680) & 0xFFFFFFFF, $l36, $l37, 0, 2057787771);
if (($addr = $l9 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t490 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t490;
__storeI64($l9 + 1584, $l16);
if (($addr = $l9 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t491 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t491;
__storeI64($l9 + 1600, $l12);
if (($addr = $l9 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t492 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t492;
__storeI64($l9 + 1592, $l36);
__storeI64($l9 + 672, $l12);
__storeI64($l9 + 656, $l16);
__storeI64($l9 + 664, $l36);
do {
do {
$t493 = ($l12 > 0);
if ($t493) { break 1; }
$t494 = ($l12 !== -5764607523034234880);
if ($t494) { break 2; }
} while (false);
F73::run(($l9 + 656) & 0xFFFFFFFF);
} while (false);
do {
$t495 = ($l12 < 1);
if ($t495) { break 1; }
F64::run(($l9 + 1584) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l9 + 1720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t496 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t497 = ($t496 < 1);
if ($t497) { break 1; }
F64::run(($l9 + 1704) & 0xFFFFFFFF);
} while (false);
if (($addr = $l9 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t498 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 660) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t499 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t500 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t501 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F343::run(($l9 + 1632) & 0xFFFFFFFF, $t498, $t499, $t500, $t501);
break 3;
} while (false);
if (($addr = $l9 + 1720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t502 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t503 = ($t502 < 1);
if ($t503) { break 2; }
F64::run(($l9 + 1704) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l9 + 1720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t504 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t505 = ($t504 < 1);
if ($t505) { break 1; }
F64::run(($l9 + 1704) & 0xFFFFFFFF);
} while (false);
$l33 = 0.0;
$l12 = 0;
if (($addr = $l9 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t506 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l37 = $t506;
if (($addr = $l9 + 1640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t507 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t507;
if (($addr = $l9 + 1680) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t508 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t508;
$l15 = $l26;
if (($addr = $l9 + 1632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t509 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t509;
$l14 = $l21;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t510 = ($l36 === $l12);
if ($t510) { break 2; }
$t511 = ($l37 === $l12);
if ($t511) { break 4; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t512 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t513 = F1184::run($l1, $t512, $l14, $l7, $l32, $l29, $l22);
$l33 = $l33 + $t513;
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l14 = ($l14 + 24) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
continue 1;
}
} while (false);
$t514 = (($l30 & 255) === 0);
if ($t514) { break 3; }
do {
$t515 = $l24 & 1;
if ($t515) { break 1; }
$t516 = F1184::run($l1, $l27, 1244232, $l7, $l32, 0, 0);
if (($addr = $l9 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t517 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t518 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t516 + ($t517 + $t518);
break 5;
} while (false);
if (($addr = $l9 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t519 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t520 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t519 + $t520;
break 4;
} while (false);
F45::run(1028893885, 565);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1028893885, 604);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l9 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t521 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t521 - $l33;
} while (false);
if (($addr = $l31 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t522 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l18 = $t522;
$l12 = $l18 & 65535;
$t523 = __loadI6432U($l31 + 96);
$l16 = $t523;
if (($addr = $l0 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t524 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t524;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t525 = ($l12 === 0);
if ($t525) { break 2; }
$t526 = F1157::run($l19, $l16);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
continue 1;
}
} while (false);
$l27 = ($l39 & 0xFFFFFFFF);
$l12 = 0;
$l25 = (($l3 * 28) & 0xFFFFFFFF);
$l15 = $l26;
$l14 = $l21;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t527 = ($l36 === $l12);
if ($t527) { break 1; }
$t528 = ($l37 !== $l12);
if ($t528) { break 2; }
F48::run(1028893885, 679);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l9 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t529 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t530 = ($t529 === 0);
if ($t530) { break 1; }
F85::run($l26);
} while (false);
__storeI32($l31 + 96, $l27);
if (($addr = $l9 + 1648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t531 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l21, $l36, $t531);
$l15 = (($l18 & 65535) + ((($l36 & 0xFFFFFFFF)) & 65535)) & 0xFFFFFFFF;
$t532 = (($l15 & 65535) !== $l15);
if ($t532) { break 3; }
__storeI3216($l31 + 100, $l15);
break 4;
} while (false);
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t533 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t534 = F126::run($l1, $l19, $t533, $l14, $l7, ($l9 + 1532) & 0xFFFFFFFF, $l33, $l34, $l32, 0.0, 1, $l29, $l22, 0);
$l20 = $t534;
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t535 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t536 = !(($l17 ^ \PHP_INT_MIN) < ($t535 ^ \PHP_INT_MIN));
if ($t536) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t537 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t538 = __loadI32((((($t537 + $l25) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F105::run($l19, $l20, $t538);
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t539 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t540 = F1184::run($l1, $t539, $l14, $l7, $l32, $l29, $l22);
$l33 = $l33 + $t540;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l14 = ($l14 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1028893885, 699);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1028893885, 729);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l29 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t541 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l37 = $t541;
$t542 = !(($l17 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN));
if ($t542) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t543 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t544 = __loadI32((($t543 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l29 = $t544;
} while (false);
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
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t545 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t545;
$t546 = !(($l29 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t546) { break 1; }
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t547 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t547;
$t548 = !(($l13 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t548) { break 2; }
if (($addr = $l0 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t549 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t550 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t550;
$l25 = ($l13 & 0xFFFFFFFF);
$l20 = ($l21 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t551 = __loadI32((($l20 + 88) & 0xFFFFFFFF));
$l15 = $t551;
$t552 = !(($l15 ^ \PHP_INT_MIN) < ($t549 ^ \PHP_INT_MIN));
if ($t552) { break 3; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t553 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t553;
if (($addr = $l0 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t554 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t554 + ((($l15 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l15 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t555 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t555;
if (($addr = $l15 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t556 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t556;
if (($addr = $l15 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t557 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t557;
if (($addr = $l15 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t558 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l40 = $t558;
if (($addr = $l15 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t559 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t559;
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t560 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l46 = $t560;
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t561 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t561;
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t562 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t562;
do {
do {
if (($addr = $l2 + 682) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t563 = \ord($__bloodpdfEngineM[$addr]);
$t564 = ($t563 !== 1);
if ($t564) { break 1; }
if (($addr = $l2 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t565 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t565;
if (($addr = $l2 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t566 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t566;
if (($addr = $l2 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t567 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t567;
if (($addr = $l2 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t568 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t568;
break 2;
} while (false);
F1210::run(($l9 + 200) & 0xFFFFFFFF, $l47);
if (($addr = $l9 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t569 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t569;
if (($addr = $l9 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t570 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t570;
F1210::run(($l9 + 184) & 0xFFFFFFFF, $l46);
if (($addr = $l9 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t571 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t571;
if (($addr = $l9 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t572 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t572;
} while (false);
__storeI328($l2 + 682, 0);
do {
do {
if (($addr = $l2 + 684) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t573 = \ord($__bloodpdfEngineM[$addr]);
$t574 = ($t573 === 0);
if ($t574) { break 1; }
if (($addr = $l2 + 685) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t575 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t575;
break 2;
} while (false);
$l22 = ($l36 & 0xFFFFFFFF);
if (($addr = $l20 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t576 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t576;
$l12 = 0;
$l15 = 84;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t577 = ($l16 !== $l12);
if ($t577) { break 1; }
$l12 = $l16;
break 3;
} while (false);
if (($addr = $l20 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t578 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t579 = __loadI32((($t578 + $l15) & 0xFFFFFFFF));
$l14 = $t579;
$t580 = ($l14 >= $l22);
if ($t580) { break 7; }
$l15 = ($l15 + 104) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$t581 = __loadI328U((((($l19 + ((($l14 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3087) & 0xFFFFFFFF));
$t582 = $t581;
if ($t582) { continue 1; }
break;
}
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
} while (false);
$l14 = (int)(!(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)));
} while (false);
$l22 = 0;
__storeI328($l2 + 684, 0);
$l26 = 0;
do {
$l15 = ($l19 + ((($l29 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t583 = __loadI328U((($l15 + 1488) & 0xFFFFFFFF));
$t584 = ($t583 === 0);
if ($t584) { break 1; }
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t585 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F508::run(($l9 + 168) & 0xFFFFFFFF, ($l15 + 1472) & 0xFFFFFFFF, $t585);
if (($addr = $l9 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t586 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t587 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = ((int)(($t586 === 1))) & (((int)(($t587 <= (0.0001)))) ^ 1);
} while (false);
do {
if (($addr = $l20 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t588 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t589 = ((((((((int)(($l40 == (0.0)))) & ((int)(($l38 == (0.0))))) & ((int)(($t588 <= (0.0001))))) & ((int)(($l35 == (0.0))))) & ((int)(($l7 == (0.0))))) & $l14) !== 1);
if ($t589) { break 1; }
if (($addr = $l20 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t590 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t591 = $t590;
if ($t591) { break 1; }
$t592 = $l4 & 255;
if ($t592) { break 1; }
$t593 = F923::run($l15);
$t594 = $t593 & 1;
if ($t594) { break 1; }
if (($addr = $l15 + 3048) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t595 = \ord($__bloodpdfEngineM[$addr]);
$t596 = $t595;
if ($t596) { break 1; }
if (($addr = $l15 + 3047) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t597 = \ord($__bloodpdfEngineM[$addr]);
$t598 = $t597;
if ($t598) { break 1; }
if (($addr = $l15 + 3095) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t599 = \ord($__bloodpdfEngineM[$addr]);
$t600 = $t599;
if ($t600) { break 1; }
$t601 = F483::run(($l0 + 1472) & 0xFFFFFFFF, $l3, 1238616);
$t602 = ($l26 | $t601) & 1;
if ($t602) { break 1; }
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t603 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t604 = F252::run(($l15 + 1544) & 0xFFFFFFFF, $t603);
$t605 = (((int)(($t604 <= (0.0)))) === 0);
if ($t605) { break 1; }
$l22 = 1;
} while (false);
$l38 = -1.0E+18;
do {
if (($addr = $l15 + 3088) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t606 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t606;
$t607 = ($l14 === 0);
if ($t607) { break 1; }
if (($addr = $l2 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t608 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t608;
$t609 = ($l12 === 0);
if ($t609) { break 1; }
do {
do {
do {
if (($addr = $l2 + 681) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t610 = \ord($__bloodpdfEngineM[$addr]);
$t611 = ($t610 !== 1);
if ($t611) { break 1; }
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t612 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t613 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1211::run(($l9 + 152) & 0xFFFFFFFF, $t612, $t613, $l33, $l32);
if (($addr = $l9 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t614 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t614;
if (($addr = $l9 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t615 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t615;
break 2;
} while (false);
$l7 = 0.0;
$l35 = $l32;
$l38 = $l33;
$t616 = (($l5 & 1) === 0);
if ($t616) { break 2; }
} while (false);
$l7 = $l38 + $l35;
} while (false);
$l11 = 1;
if (($addr = $l2 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t617 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $l10 + $l7;
$t618 = F964::run($t617, $l12, $l14, $l7);
$l38 = $t618;
$t619 = ($l38 > ($l7 + (0.0001)));
if ($t619) { break 1; }
__storeF64($l2 + 576, $l10);
$l11 = 0;
$l38 = -1.0E+18;
} while (false);
$l14 = 0;
do {
if (($addr = $l2 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t620 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l29 = $t620;
$t621 = !(($l29 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN));
if ($t621) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t622 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t623 = __loadI32((($t622 + (($l29 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t623;
} while (false);
$t624 = !(($l14 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t624) { break 5; }
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t625 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t625;
$l19 = ($l19 + ((($l14 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l19 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t626 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t626;
do {
if (($addr = $l19 + 3054) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t627 = \ord($__bloodpdfEngineM[$addr]);
$l29 = $t627;
$t628 = ($l29 === 0);
if ($t628) { break 1; }
if (($addr = $l2 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t629 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t630 = ($t629 !== 0);
if ($t630) { break 1; }
if (($addr = $l2 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t631 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t631;
if (($addr = $l20 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t632 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t632;
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t633 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t634 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = (((($l29 === 1)) ? ((($l35 - $l7) - $l34) - $l33) : ($l45 + $l7)) + $t633) - $t634;
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t635 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t636 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l20 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t637 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t637;
if (($addr = $l2 + 192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t638 = \ord($__bloodpdfEngineM[$addr]);
$l10 = ($l14 & 255) ? (($t638 & 1) ? (($t636 - $l46) - $l8) : $l47) : $l47;
if (($addr = $l20 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t639 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = ($t635 + $l10) - $t639;
do {
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t640 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t641 = ($t640 !== 0);
if ($t641) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l39);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l21);
F474::run(($l9 + 800) & 0xFFFFFFFF, $l39, $l39, 3952801013);
if (($addr = $l9 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t642 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t642;
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t643 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t643;
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t644 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 280, $t644);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l21);
} while (false);
F112::run($l0, ($l21 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l7, $l32);
if (($addr = $l2 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t645 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t646 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2123::run($l0, $t645, $t646, $l7, $l32);
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t647 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t647;
$t648 = !(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t648) { break 7; }
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t649 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t650 = \ord($__bloodpdfEngineM[$addr]);
$l7 = ($t650) ? $t649 : (-1.0);
if (($addr = $l2 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t651 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t651;
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t652 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t652;
do {
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t653 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t654 = ($t653 !== 0);
if ($t654) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l12);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F474::run(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
if (($addr = $l9 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t655 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t655;
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t656 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t656;
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t657 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 280, $t657);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l15);
} while (false);
F926::run($l0, ($l15 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l32, $l7, (int)((($l14 & 255) !== 0)));
if (($addr = $l2 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t658 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 568, ($l34 + ($l45 + $l33)) + $t658);
do {
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t659 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t659;
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t660 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $l46 + ($l8 + ($l10 + $t660));
$t661 = ($l32 > $l7);
if ($t661) { break 1; }
$t662 = ($l7 != $l7);
if ($t662) { break 1; }
do {
$t663 = ($l32 == $l7);
if ($t663) { break 1; }
$l32 = $l7;
break 2;
} while (false);
$l32 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) & (\unpack('q', \pack('e', $l32))[1]))))[1];
} while (false);
__storeI328($l2 + 683, 1);
__storeF64($l2 + 576, $l32);
__storeI3216($l2 + 680, 257);
__storeI64($l2 + 464, 0);
__storeI64($l2 + 472, 0);
break 13;
} while (false);
$l29 = $l11 ^ 1;
$l7 = -1.0E+18;
do {
$t664 = ($l22 === 0);
if ($t664) { break 1; }
if (($addr = $l15 + 3088) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t665 = \ord($__bloodpdfEngineM[$addr]);
$l26 = $t665;
$t666 = ($l26 === 0);
if ($t666) { break 1; }
if (($addr = $l2 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t667 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t668 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t668;
$t669 = F964::run((($l12 === 0)) ? 1298688 : $t667, $l12, $l26, -1.0E+18);
$l7 = $t669;
} while (false);
$l18 = (int)(($l8 > (0.0)));
$l29 = $l22 & $l29;
do {
do {
do {
if (($addr = $l2 + 681) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t670 = \ord($__bloodpdfEngineM[$addr]);
$l26 = $t670;
$t671 = ($l26 !== 1);
if ($t671) { break 1; }
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t672 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t673 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1211::run(($l9 + 136) & 0xFFFFFFFF, $t672, $t673, $l33, $l32);
if (($addr = $l9 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t674 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t674;
if (($addr = $l9 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t675 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l46 = $t675;
break 2;
} while (false);
$l40 = 0.0;
$l47 = $l32;
$l46 = $l33;
$t676 = (($l5 & 1) === 0);
if ($t676) { break 2; }
} while (false);
$l40 = $l46 + $l47;
} while (false);
$l47 = ($l18) ? $l8 : $l35;
do {
do {
$t677 = (((((int)(($l7 > (-1.0E+18)))) & ($l5 | $l26)) & $l29) !== 1);
if ($t677) { break 1; }
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t678 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t679 = (((int)(($l7 >= (($l40 + $t678) + (-0.01))))) === 0);
if ($t679) { break 2; }
break 13;
} while (false);
$t680 = $l22 & $l11;
if ($t680) { break 12; }
} while (false);
do {
$t681 = ($l29 === 0);
if ($t681) { break 1; }
F1211::run(($l9 + 56) & 0xFFFFFFFF, $l33, $l32, $l49, $l48);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t682 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $l6 + $t682;
do {
do {
$t683 = (($l14 & 255) === 0);
if ($t683) { break 1; }
$t684 = __loadF64((($l20 + 16) & 0xFFFFFFFF));
$l7 = (($l47 + $l7) - $l34) - $t684;
break 2;
} while (false);
$l7 = $l45 + $l7;
} while (false);
if (($addr = $l9 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t685 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t685;
if (($addr = $l9 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t686 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t686;
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t687 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t687;
$l32 = 0.0;
do {
$t688 = __loadI64((($l20 + 40) & 0xFFFFFFFF));
$t689 = ($t688 === 0);
if ($t689) { break 1; }
do {
do {
$t690 = ($l26 === 0);
if ($t690) { break 1; }
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t691 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t692 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1211::run(($l9 + 40) & 0xFFFFFFFF, $t691, $t692, $l8, $l33);
if (($addr = $l9 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t693 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t693;
if (($addr = $l9 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t694 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t694;
break 2;
} while (false);
$l34 = $l33;
$l6 = $l8;
$t695 = (($l5 & 1) === 0);
if ($t695) { break 2; }
} while (false);
$l32 = $l6 + $l34;
} while (false);
$l7 = $l7 - $l10;
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t696 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t697 = __loadF64((($l20 + 8) & 0xFFFFFFFF));
$l32 = ($l32 + $t696) - $t697;
do {
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t698 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t699 = ($t698 !== 0);
if ($t699) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l39);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l21);
F474::run(($l9 + 800) & 0xFFFFFFFF, $l39, $l39, 3952801013);
if (($addr = $l9 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t700 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t700;
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t701 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t701;
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t702 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 280, $t702);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l21);
} while (false);
F112::run($l0, ($l21 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l7, $l32);
if (($addr = $l2 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t703 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t704 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2123::run($l0, $t703, $t704, $l7, $l32);
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t705 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t705;
$t706 = !(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t706) { break 8; }
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t707 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t708 = \ord($__bloodpdfEngineM[$addr]);
$l7 = ($t708) ? $t707 : (-1.0);
if (($addr = $l2 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t709 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t709;
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t710 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t710;
do {
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t711 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t712 = ($t711 !== 0);
if ($t712) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l12);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F474::run(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
if (($addr = $l9 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t713 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t713;
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t714 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t714;
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t715 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 280, $t715);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l15);
} while (false);
F926::run($l0, ($l15 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l32, $l7, (int)((($l14 & 255) !== 0)));
do {
if (($addr = $l2 + 681) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t716 = \ord($__bloodpdfEngineM[$addr]);
$t717 = ($t716 !== 1);
if ($t717) { break 1; }
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t718 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t719 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1211::run(($l9 + 8) & 0xFFFFFFFF, $t718, $t719, $l8, $l33);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t720 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t720;
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t721 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 472, $t721);
__storeF64($l2 + 464, $l7);
break 14;
} while (false);
do {
$t722 = $l5 & 1;
if ($t722) { break 1; }
if (($addr = $l2 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t723 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t724 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1211::run(($l9 + 24) & 0xFFFFFFFF, $t723, $t724, $l8, $l33);
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t725 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t725;
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t726 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 440, $t726);
__storeF64($l2 + 432, $l7);
break 14;
} while (false);
__storeI328($l2 + 681, 1);
__storeF64($l2 + 472, $l33);
__storeF64($l2 + 464, $l8);
break 13;
} while (false);
$t727 = ($l38 > (-1.0E+17));
if ($t727) { break 8; }
do {
$t728 = ($l26 === 0);
if ($t728) { break 1; }
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t729 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t730 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1211::run(($l9 + 88) & 0xFFFFFFFF, $t729, $t730, $l33, $l32);
if (($addr = $l9 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t731 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t732 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t731 + $t732;
break 11;
} while (false);
do {
$t733 = (($l5 & 1) === 0);
if ($t733) { break 1; }
$l7 = $l33 + $l32;
break 11;
} while (false);
do {
$t734 = ($l11 === 0);
if ($t734) { break 1; }
do {
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t735 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t735;
$l7 = $l10 + ($l33 + $l32);
$t736 = ($l8 > $l7);
if ($t736) { break 1; }
$t737 = ($l7 != $l7);
if ($t737) { break 1; }
do {
$t738 = ($l8 == $l7);
if ($t738) { break 1; }
$l8 = $l7;
break 2;
} while (false);
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) & (\unpack('q', \pack('e', $l8))[1]))))[1];
} while (false);
__storeF64($l2 + 576, $l8);
break 10;
} while (false);
if (($addr = $l2 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t739 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t740 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1211::run(($l9 + 104) & 0xFFFFFFFF, $t739, $t740, $l33, $l32);
if (($addr = $l9 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t741 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t741;
if (($addr = $l9 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t742 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 440, $t742);
__storeF64($l2 + 432, $l7);
break 9;
} while (false);
F48::run(1976400506, 144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 157);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 152);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(361187192, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 380);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 508);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 852);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l2 + 576, $l38);
} while (false);
$l7 = 0.0;
} while (false);
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t743 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 576, $l7 + $t743);
$l38 = 0.0;
do {
if (($addr = $l19 + 3052) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t744 = \ord($__bloodpdfEngineM[$addr]);
$t745 = ($t744 !== 6);
if ($t745) { break 1; }
$l38 = 0.0;
$t746 = __loadI328U((($l15 + 1680) & 0xFFFFFFFF));
$t747 = ($t746 === 0);
if ($t747) { break 1; }
$l38 = 0.0;
$t748 = __loadI328U((($l15 + 1632) & 0xFFFFFFFF));
$t749 = ($t748 === 0);
if ($t749) { break 1; }
$t750 = __loadF64((($l20 + 16) & 0xFFFFFFFF));
$l7 = $l34 + ($l45 + $t750);
$l38 = (($l35 > ($l7 + (0.001)))) ? (($l35 - $l7) * (0.5)) : (0.0);
} while (false);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t751 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $l6 + $t751;
do {
do {
$l29 = ((int)((($l14 & 255) !== 0))) & ((int)(($l38 == (0.0))));
$t752 = $l29;
if ($t752) { break 1; }
$l50 = $l38 + ($l45 + $l7);
break 2;
} while (false);
$t753 = __loadF64((($l20 + 16) & 0xFFFFFFFF));
$l50 = (($l47 + $l7) - $l34) - $t753;
} while (false);
do {
if (($addr = $l2 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t754 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t755 = ($t754 === 0);
if ($t755) { break 1; }
do {
$t756 = F1165::run($l0, $l3, $l4);
$t757 = $t756 & 1;
if ($t757) { break 1; }
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t758 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t758;
if (($addr = $l2 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t759 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t759;
break 2;
} while (false);
do {
do {
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t760 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t760;
$t761 = !(($l13 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t761) { break 1; }
$l32 = 0.0;
if (($addr = $l2 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t762 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t762;
$l20 = ($l21 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l20 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t763 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t763;
$l33 = 0.0;
do {
$t764 = (((int)(($l45 >= (0.0)))) === 0);
if ($t764) { break 1; }
$l33 = $l45;
$t765 = ($l45 != (0.0));
if ($t765) { break 1; }
$l33 = 0.0;
} while (false);
if (($addr = $l20 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t766 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t766;
$l33 = $l8 + $l33;
do {
$t767 = (((int)(($l34 >= (0.0)))) === 0);
if ($t767) { break 1; }
$l32 = $l34;
$t768 = ($l34 != (0.0));
if ($t768) { break 1; }
$l32 = 0.0;
} while (false);
$l40 = (($l7 < (0.01))) ? (0.01) : ((($l7 != $l7)) ? (0.01) : $l7);
$l51 = $l33 + $l32;
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t769 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t769;
$l46 = $l10 + (0.001);
$l32 = $l6 + $l10;
$l6 = $l47 + $l32;
$l22 = 0;
$l20 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t770 = ($l20 === 0);
if ($t770) { break 3; }
if (($addr = $l2 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t771 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t772 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t772;
$l19 = (($l12 === 0)) ? 1298688 : $t771;
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t773 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t773;
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t774 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t774;
$l8 = $l40 + $l7;
F965::run(($l9 + 72) & 0xFFFFFFFF, $l19, $l12, $l10, $l35, $l7, $l8);
if (($addr = $l9 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t775 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t775;
if (($addr = $l9 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t776 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t776;
$l33 = $l6 - $l32;
do {
do {
$t777 = (((int)(($l32 <= $l46))) === 0);
if ($t777) { break 1; }
$t778 = ($l6 >= (($l10 + $l35) + (-0.001)));
if ($t778) { break 5; }
$t779 = (((int)((($l33 + (0.5)) >= $l51))) === 0);
if ($t779) { break 2; }
break 5;
} while (false);
$t780 = (($l33 + (0.5)) >= $l51);
if ($t780) { break 4; }
} while (false);
$t781 = F1293::run($l19, $l12, $l7, $l8);
$l33 = $t781;
$t782 = ($l33 <= ($l7 + (0.001)));
if ($t782) { break 3; }
__storeF64($l2 + 576, $l33);
$l20 = ($l20 + 4294967295) & 0xFFFFFFFF;
$l22 = 1;
continue 1;
}
} while (false);
F48::run(1976400506, 1031);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t783 = (($l22 & 1) === 0);
if ($t783) { break 1; }
do {
do {
do {
do {
do {
$t784 = __loadI328U((($l15 + 1464) & 0xFFFFFFFF));
$t785 = ($t784 === 0);
if ($t785) { break 1; }
$t786 = __loadI328U((($l15 + 1680) & 0xFFFFFFFF));
$t787 = ($t786 === 0);
if ($t787) { break 1; }
$t788 = __loadI328U((($l15 + 1632) & 0xFFFFFFFF));
$t789 = $t788;
if ($t789) { break 2; }
} while (false);
$l7 = $l6 - $l32;
$t790 = (((int)(((\abs(($l7 - $l47))) > (0.5)))) === 0);
if ($t790) { break 1; }
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t791 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F317::run(($l9 + 504) & 0xFFFFFFFF, $l0, $l1, $l3, $l7, $t791, ($l2 + 240) & 0xFFFFFFFF, 0, 0.0);
if (($addr = $l0 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t792 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t793 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t793;
$t794 = !(($l15 ^ \PHP_INT_MIN) < ($t792 ^ \PHP_INT_MIN));
if ($t794) { break 2; }
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t795 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t795;
$t796 = !(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t796) { break 3; }
if (($addr = $l0 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t797 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t797 + ((($l15 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l15 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t798 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t798;
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t799 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t799;
if (($addr = $l2 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t800 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t800;
do {
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t801 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t802 = ($t801 !== 0);
if ($t802) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l12);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F474::run(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
if (($addr = $l9 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t803 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t803;
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t804 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t804;
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t805 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 280, $t805);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l15);
} while (false);
$l15 = ($l15 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t806 = __loadI32((($l15 + 32) & 0xFFFFFFFF));
$t807 = __loadI64((($l15 + 40) & 0xFFFFFFFF));
$t808 = __loadI64((($l15 + 48) & 0xFFFFFFFF));
F473::run($t806, $t807, $t808);
__copy($__bloodpdfEngineM, $l15, ($l9 + 504) & 0xFFFFFFFF, 104);
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t809 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t809;
} while (false);
$t810 = !(($l13 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t810) { break 3; }
if (($addr = $l2 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t811 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t811;
$t812 = __loadF64((((($l21 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$l50 = ($l29) ? (($l6 - $l34) - $t812) : ($l38 + ($l32 + $l45));
break 4;
} while (false);
F48::run(1976400506, 1211);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 1229);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 1238);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t813 = !(($l13 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t813) { break 1; }
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t814 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = (($l25 * 104) & 0xFFFFFFFF);
$l20 = ($l21 + $l15) & 0xFFFFFFFF;
if (($addr = $l20 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t815 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t814 - $t815;
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t816 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $l50 - $t816;
do {
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t817 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t818 = ($t817 !== 0);
if ($t818) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l39);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l21);
F474::run(($l9 + 800) & 0xFFFFFFFF, $l39, $l39, 3952801013);
if (($addr = $l9 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t819 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t819;
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t820 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t820;
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t821 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 280, $t821);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l21);
} while (false);
F112::run($l0, ($l21 + $l15) & 0xFFFFFFFF, $l32, $l7);
if (($addr = $l2 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t822 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t823 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2123::run($l0, $t822, $t823, $l32, $l7);
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t824 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t824;
$t825 = !(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t825) { break 2; }
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t826 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t827 = \ord($__bloodpdfEngineM[$addr]);
$l7 = ($t827) ? $t826 : (-1.0);
if (($addr = $l2 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t828 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t828;
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t829 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t829;
do {
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t830 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t831 = ($t830 !== 0);
if ($t831) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l12);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F474::run(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
if (($addr = $l9 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t832 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t832;
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t833 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t833;
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t834 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 280, $t834);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l15);
} while (false);
$l20 = (($l25 * 104) & 0xFFFFFFFF);
F926::run($l0, ($l15 + $l20) & 0xFFFFFFFF, $l32, $l7, (int)((($l14 & 255) !== 0)));
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t835 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t836 = !(($l13 ^ \PHP_INT_MIN) < ($t835 ^ \PHP_INT_MIN));
if ($t836) { break 3; }
if (($addr = $l2 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t837 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t838 = __loadF64((((($t837 + $l20) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l7 = $t838;
__storeI328($l2 + 683, 1);
__storeI3216($l2 + 680, 257);
__storeI328($l2 + 686, 0);
__storeF64($l2 + 472, $l48);
__storeF64($l2 + 464, $l49);
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t839 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 576, $l7 + $t839);
break 5;
} while (false);
F48::run(1976400506, 1267);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 1315);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 1327);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l8 = $l10 + $l40;
$t840 = ($l7 > $l8);
if ($t840) { break 1; }
$t841 = ($l8 != $l8);
if ($t841) { break 1; }
do {
$t842 = ($l7 == $l8);
if ($t842) { break 1; }
$l7 = $l8;
break 2;
} while (false);
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l7))[1]))))[1];
} while (false);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t843 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $l6 + $t843;
do {
do {
$t844 = (($l14 & 255) === 0);
if ($t844) { break 1; }
$t845 = __loadF64((($l20 + 16) & 0xFFFFFFFF));
$l10 = (($l47 + $l8) - $l34) - $t845;
break 2;
} while (false);
$l10 = $l45 + $l8;
} while (false);
if (($addr = $l20 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t846 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $l7 - $t846;
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t847 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $l10 - $t847;
do {
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t848 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t849 = ($t848 !== 0);
if ($t849) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l39);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l21);
F474::run(($l9 + 800) & 0xFFFFFFFF, $l39, $l39, 3952801013);
if (($addr = $l9 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t850 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t850;
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t851 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t851;
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t852 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 280, $t852);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l21);
} while (false);
F112::run($l0, ($l21 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l10, $l8);
if (($addr = $l2 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t853 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t854 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2123::run($l0, $t853, $t854, $l10, $l8);
do {
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t855 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t855;
$t856 = !(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t856) { break 1; }
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t857 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t858 = \ord($__bloodpdfEngineM[$addr]);
$l8 = ($t858) ? $t857 : (-1.0);
if (($addr = $l2 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t859 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t859;
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t860 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t860;
do {
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t861 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t862 = ($t861 !== 0);
if ($t862) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l12);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F474::run(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
if (($addr = $l9 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t863 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t863;
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t864 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t864;
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t865 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 280, $t865);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l15);
} while (false);
F926::run($l0, ($l15 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l10, $l8, (int)((($l14 & 255) !== 0)));
__storeF64($l2 + 576, $l7 - ($l33 + $l32));
F1211::run(($l9 + 120) & 0xFFFFFFFF, $l33, $l32, $l49, $l48);
if (($addr = $l9 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t866 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t866;
if (($addr = $l9 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t867 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t867;
__storeI328($l2 + 686, 1);
__storeI328($l2 + 681, 1);
__storeF64($l2 + 472, $l32);
__storeF64($l2 + 464, $l7);
$t868 = ($l11 === 0);
if ($t868) { break 2; }
__storeI328($l2 + 683, 1);
__storeI328($l2 + 680, 1);
break 2;
} while (false);
F48::run(1976400506, 703);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l9 + 1776) & 0xFFFFFFFF;
}
}
