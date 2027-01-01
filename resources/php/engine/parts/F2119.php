<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2119 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0;
$l36 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI32((($t2 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t3;
} while (false);
__storeI64($l12 + 248, 0);
__storeI64($l12 + 240, 0);
__storeI64($l12 + 232, 0);
do {
if (($addr = $l3 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t4;
$t5 = (($l14 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t6;
$t7 = ($l15 === 0);
if ($t7) { break 1; }
$t8 = __loadF64((($l3 + 48) & 0xFFFFFFFF));
$l16 = $t8;
$t9 = __loadF64((($l3 + 16) & 0xFFFFFFFF));
$l17 = $t9;
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t10;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t11;
if (($addr = $l3 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t12;
if (($addr = $l3 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t13;
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t14;
if (($addr = $l3 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t15;
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t16;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t17;
$l25 = $l15;
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t18;
$l27 = $l26;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l25 === 0);
if ($t19) { break 2; }
$t20 = __loadI32((($l27 + 84) & 0xFFFFFFFF));
$l28 = $t20;
$t21 = !(($l28 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t21) { break 4; }
do {
do {
$t22 = __loadI328U((((($l24 + ((($l28 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF));
$t23 = $t22;
if ($t23) { break 1; }
$t24 = F2129::run($l27, $l24, $l23, 0);
$t25 = $t24 & 1;
if ($t25) { break 2; }
} while (false);
$l25 = (\is_int($v64 = $l25 + -1) ? $v64 : __add64($l25, -1));
$l27 = ($l27 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
__storeI64($l12 + 616, 0);
__storeI64($l12 + 608, 0);
__storeI64($l12 + 600, 0);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t26;
__storeI64($l10, 0);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t27;
__storeI64($l10 + 8, 0);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t28;
__storeI64($l10 + 16, 0);
__storeI64($l12 + 304, $l29);
__storeI64($l12 + 296, $l15);
__storeI64($l12 + 288, $l25);
F2130::run($l24, $l23, ($l12 + 288) & 0xFFFFFFFF, ($l12 + 600) & 0xFFFFFFFF, 0);
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t29, $t30, $t31);
if (($addr = $l12 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t32);
if (($addr = $l12 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t33;
__storeI64($l10 + 8, $l15);
if (($addr = $l12 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t34;
__storeI64($l10, $l25);
$l26 = ($l25 & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t35;
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t36;
} while (false);
$l27 = ($l26 + 84) & 0xFFFFFFFF;
$l30 = ($l23 & 0xFFFFFFFF);
$l25 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : __add64($l25, 1));
$t37 = ($l15 === $l25);
if ($t37) { break 5; }
if (($addr = $l27) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t38;
$t39 = ($l28 >= $l30);
if ($t39) { break 3; }
$l27 = ($l27 + 104) & 0xFFFFFFFF;
$t40 = __loadI328U((((($l24 + ((($l28 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF));
$t41 = ($t40 === 0);
if ($t41) { continue 1; }
break;
}
__storeI64($l10, 0);
__storeI64($l10 + 8, 0);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t42;
__storeI64($l10 + 16, 0);
$l29 = 0;
$l27 = 0;
$l25 = 0;
do {
$t43 = ($l15 === 0);
if ($t43) { break 1; }
F78::run(($l12 + 56) & 0xFFFFFFFF, 0, 0, 0, 104, $l15, 0, 680815549);
if (($addr = $l12 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t44;
if (($addr = $l12 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t45;
$l29 = $l15;
} while (false);
__storeI64($l12 + 568, $l25);
__storeI64($l12 + 560, 0);
__storeI32($l12 + 556, 0);
__storeI32($l12 + 552, $l27);
__storeI64($l12 + 528, 0);
__storeI64($l12 + 536, 0);
__storeI64($l12 + 544, 0);
$l30 = ($l0 + 2000) & 0xFFFFFFFF;
$l25 = 0;
$l28 = 1;
$l31 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l27 = ($l26 + (__mul32((($l25 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t46 = ($l15 === $l25);
if ($t46) { break 2; }
__copy($__bloodpdfEngineM, ($l12 + 320) & 0xFFFFFFFF, $l27, 104);
do {
$t47 = ($l23 !== 0);
if ($t47) { break 1; }
F329::run(($l12 + 320) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l12 + 424) & 0xFFFFFFFF, ($l12 + 320) & 0xFFFFFFFF, 104);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 508) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t49;
$t50 = !(($l24 ^ \PHP_INT_MIN) < ($t48 ^ \PHP_INT_MIN));
if ($t50) { break 6; }
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : __add64($l25, 1));
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t52 = __loadI328U((((($t51 + ((($l24 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF));
$t53 = ($t52 === 1);
if ($t53) { break 1; }
$l27 = ($l27 + 104) & 0xFFFFFFFF;
F113::run(($l12 + 528) & 0xFFFFFFFF, ($l12 + 320) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
do {
do {
if (($addr = $l12 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l32 = $t54;
$t55 = (((int)(($l32 === 0))) === 0);
if ($t55) { break 1; }
$l33 = $l31;
break 2;
} while (false);
if (($addr = $l12 + 528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t57 = __loadI32((((($t56 + (__mul32((($l32 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF));
F110::run(($l12 + 256) & 0xFFFFFFFF, $t57, $l30);
if (($addr = $l12 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l32 = $t58;
__storeI64($l12 + 528, 0);
if (($addr = $l12 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t59;
__storeI64($l12 + 536, 0);
if (($addr = $l12 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t60;
__storeI64($l12 + 544, 0);
if (($addr = $l12 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t61;
__storeI64($l12 + 272, $l35);
__storeI64($l12 + 264, $l34);
__storeI64($l12 + 256, $l32);
$l6 = ($l28 & 1) ? $l6 : ((($l31 > (0.0))) ? ($l31 + $l6) : $l6);
$t62 = F1686::run($l0, ($l12 + 256) & 0xFFFFFFFF, $l13, $l19, $l17, $l18, $l16, $l5, $l22, $l6, $l14, $l21, $l20, $l28, 1, ($l12 + 552) & 0xFFFFFFFF, ($l12 + 232) & 0xFFFFFFFF);
$l36 = $t62;
$l31 = 0.0;
do {
$t63 = (((int)(($l33 >= (0.0)))) === 0);
if ($t63) { break 1; }
$l31 = $l33;
$t64 = ($l33 != (0.0));
if ($t64) { break 1; }
$l31 = 0.0;
} while (false);
do {
do {
$l31 = $l36 - $l31;
$t65 = (((int)(($l31 >= (0.0)))) === 0);
if ($t65) { break 1; }
$t66 = ($l31 != (0.0));
if ($t66) { break 2; }
} while (false);
$l31 = 0.0;
} while (false);
$l6 = $l6 + $l31;
$l28 = 0;
} while (false);
if (($addr = $l12 + 512) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l12 + 288) & 0xFFFFFFFF, $t67, $l30);
if (($addr = $l12 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t68;
do {
do {
$t69 = (($l28 & 1) === 0);
if ($t69) { break 1; }
do {
$t70 = (((int)(($l31 >= (0.0)))) === 0);
if ($t70) { break 1; }
$t71 = ($l31 != (0.0));
if ($t71) { break 3; }
} while (false);
$l31 = 0.0;
break 2;
} while (false);
$t72 = F413::run($l33, $l31);
$l31 = $t72;
} while (false);
if (($addr = $l12 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $l6 + $l31;
if (($addr = $l12 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l0, ($l12 + 424) & 0xFFFFFFFF, ($l22 + $t73) - $t74, $l31 - $t75);
if (($addr = $l12 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $l31 + $t76;
if (($addr = $l12 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t77;
F113::run(($l12 + 552) & 0xFFFFFFFF, ($l12 + 424) & 0xFFFFFFFF);
$l28 = 0;
continue 2;
} while (false);
break;
}
$t78 = __loadI64(0 + 1298456);
$l25 = $t78;
$l15 = $l25 & 4294967295;
__storeI64(0 + 1298456, ((($l15 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1)))) | ($l25 & -4294967296));
F153::run($l26, ($l26) ? ((($l23 === 0)) ? $l29 : 0) : $l29, $l23);
__storeI6432(0 + 1298456, $l25);
do {
do {
if (($addr = $l12 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t80 = ($t79 === 0);
if ($t80) { break 1; }
$l31 = ($l28 & 1) ? $l6 : ((($l31 > (0.0))) ? ($l31 + $l6) : $l6);
$t81 = F1686::run($l0, ($l12 + 528) & 0xFFFFFFFF, $l13, $l19, $l17, $l18, $l16, $l5, $l22, $l31, $l14, $l21, $l20, $l28, 1, ($l12 + 552) & 0xFFFFFFFF, ($l12 + 232) & 0xFFFFFFFF);
$l6 = $l31 + $t81;
break 2;
} while (false);
if (($addr = $l12 + 528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t82, 0, $t83);
$t84 = (((int)(($l31 > (0.0)))) === 0);
if ($t84) { break 1; }
$l6 = $l31 + $l6;
} while (false);
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t85, $t86, $t87);
if (($addr = $l12 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t88);
if (($addr = $l12 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t89);
if (($addr = $l12 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t90);
break 5;
} while (false);
F48::run(340407774, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(340407774, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(340407774, 135);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t91;
__storeI64($l10, 0);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t92;
__storeI64($l10 + 8, 0);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t93;
__storeI64($l10 + 16, 0);
__storeI64($l12 + 304, $l23);
__storeI64($l12 + 296, $l25);
__storeI64($l12 + 288, $l15);
$l27 = 0;
$l15 = 0;
do {
$t94 = ($l25 === 0);
if ($t94) { break 1; }
F78::run(($l12 + 32) & 0xFFFFFFFF, 0, 0, 0, 104, $l25, 0, 680815549);
if (($addr = $l12 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t95;
if (($addr = $l12 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t96;
} while (false);
__storeI64($l12 + 592, $l15);
__storeI64($l12 + 584, 0);
__storeI32($l12 + 580, 0);
__storeI32($l12 + 576, $l27);
$t97 = F1686::run($l0, ($l12 + 288) & 0xFFFFFFFF, $l13, $l19, $l17, $l18, $l16, $l5, $l22, $l6, $l14, $l21, $l20, 1, 0, ($l12 + 576) & 0xFFFFFFFF, ($l12 + 232) & 0xFFFFFFFF);
$l31 = $t97;
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t98, $t99, $t100);
if (($addr = $l12 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t101);
if (($addr = $l12 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t102);
if (($addr = $l12 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t103);
$l6 = $l6 + $l31;
} while (false);
$l31 = 0.0;
do {
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $l6 - $t104;
$t105 = (((int)(($l6 >= (0.0)))) === 0);
if ($t105) { break 1; }
$l31 = $l6;
$t106 = ($l6 != (0.0));
if ($t106) { break 1; }
$l31 = 0.0;
} while (false);
do {
do {
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t108 = !(($l13 ^ \PHP_INT_MIN) < ($t107 ^ \PHP_INT_MIN));
if ($t108) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = ($t109 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t110 = __loadI328U((($l24 + 3035) & 0xFFFFFFFF));
$l27 = $t110;
do {
do {
do {
do {
do {
do {
if (($addr = $l3 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t111 = \ord($__bloodpdfEngineM[$addr]);
$t112 = ($t111 !== 1);
if ($t112) { break 1; }
$l5 = 0.0;
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t113 - $t114;
$t115 = ($l6 > (0.0));
if ($t115) { break 2; }
break 3;
} while (false);
if (($addr = $l3 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t117 = F955::run((int)((($l27 & 255) === 14)), $l24, $l31, $t116, $l5, $l3, ($l3 + 32) & 0xFFFFFFFF);
$l6 = $t117;
} while (false);
do {
$t118 = (($l27 & 255) !== 14);
if ($t118) { break 1; }
$t119 = ($l6 > $l31);
if ($t119) { break 3; }
} while (false);
$l5 = $l6;
} while (false);
$t120 = F483::run(($l0 + 1472) & 0xFFFFFFFF, $l2, 1229288);
$l27 = $t120;
$t121 = (((int)(($l5 > ($l31 + (0.01))))) === 0);
if ($t121) { break 5; }
$t122 = (($l27 & 1) === 0);
if ($t122) { break 5; }
$l31 = $l5 - $l31;
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t123;
$t124 = (((int)(($l25 === 0))) === 0);
if ($t124) { break 2; }
$l27 = 1298688;
break 3;
} while (false);
$l31 = $l6 - $l31;
do {
do {
if (($addr = $l24 + 3058) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t125 = \ord($__bloodpdfEngineM[$addr]);
$t126 = ($t125 + 4294967293) & 0xFFFFFFFF;
if ($t126 === 0) { break 1; } elseif ($t126 === 1) { break 2; } else { break 7; }
} while (false);
$l31 = $l31 * (0.5);
} while (false);
$t127 = (((int)(($l31 > (0.0)))) === 0);
if ($t127) { break 5; }
do {
do {
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t128;
$t129 = (((int)(($l25 === 0))) === 0);
if ($t129) { break 1; }
$l27 = 1298688;
break 2;
} while (false);
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t130;
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t132 = ($t131 !== 0);
if ($t132) { break 1; }
__storeI64($l12 + 304, 0);
__storeI64($l12 + 296, $l25);
__storeI32($l12 + 292, 0);
__storeI32($l12 + 288, $l27);
F474::run(($l12 + 288) & 0xFFFFFFFF, $l25, $l25, 3353133041);
if (($addr = $l12 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t133;
if (($addr = $l12 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t134;
if (($addr = $l12 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t135);
__storeI64($l10 + 8, $l15);
__storeI32($l10 + 4, 0);
__storeI32($l10, $l27);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t136 = ($l25 === 0);
if ($t136) { break 6; }
F112::run($l0, $l27, 0.0, $l31);
$l25 = (\is_int($v64 = $l25 + -1) ? $v64 : __add64($l25, -1));
$l27 = ($l27 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t137;
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t139 = ($t138 !== 0);
if ($t139) { break 1; }
__storeI64($l12 + 304, 0);
__storeI64($l12 + 296, $l25);
__storeI32($l12 + 292, 0);
__storeI32($l12 + 288, $l27);
F474::run(($l12 + 288) & 0xFFFFFFFF, $l25, $l25, 3353133041);
if (($addr = $l12 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t140;
if (($addr = $l12 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t141;
if (($addr = $l12 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t142);
__storeI64($l10 + 8, $l15);
__storeI32($l10 + 4, 0);
__storeI32($l10, $l27);
} while (false);
$l31 = $l31 * (0.5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t143 = ($l25 === 0);
if ($t143) { break 3; }
F112::run($l0, $l27, 0.0, $l31);
$l25 = (\is_int($v64 = $l25 + -1) ? $v64 : __add64($l25, -1));
$l27 = ($l27 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1676566520, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = $l5;
} while (false);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 80, $t144);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 88, $t145);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 96, $t146);
if (($addr = $l3 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 193) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t149 = \ord($__bloodpdfEngineM[$addr]);
F1772::run(($l12 + 128) & 0xFFFFFFFF, $l0, $l1, 0, $l2, $l13, $l3, ($l3 + 32) & 0xFFFFFFFF, $l4, $t147, $l6 + $t148, $t149, $l7, $l8, $l9, ($l12 + 80) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
$t150 = (($l14 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t150) { break 1; }
$l24 = ($l0 + 3080) & 0xFFFFFFFF;
$t151 = F147::run(($l12 + 128) & 0xFFFFFFFF, $l24);
$l15 = $t151;
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t152;
$t153 = !(($l15 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t153) { break 4; }
$l10 = ($l14 & 0xFFFFFFFF);
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t154;
$l23 = 0;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t156 = ($t155 !== 0);
if ($t156) { break 1; }
__storeI64($l12 + 304, 0);
__storeI64($l12 + 296, $l25);
__storeI32($l12 + 292, 0);
__storeI32($l12 + 288, $l28);
F148::run(($l12 + 288) & 0xFFFFFFFF, $l25, $l25, 3353133041);
if (($addr = $l12 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t157;
if (($addr = $l12 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t158;
if (($addr = $l12 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t159);
__storeI64($l0 + 3088, $l25);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l28);
} while (false);
$l30 = ($l15 & 0xFFFFFFFF);
$l27 = (($l30 * 696) & 0xFFFFFFFF);
__storeI32((((($l28 + $l27) & 0xFFFFFFFF) + 660) & 0xFFFFFFFF), $l10);
if (($addr = $l24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t160 + $l27) & 0xFFFFFFFF) + 560) & 0xFFFFFFFF), $t161);
if (($addr = $l24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t162 + $l27) & 0xFFFFFFFF) + 568) & 0xFFFFFFFF), $t163);
$l27 = 0;
do {
if (($addr = $l12 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t164;
$t165 = ($l25 === 0);
if ($t165) { break 1; }
F78::run(($l12 + 8) & 0xFFFFFFFF, 0, 0, 0, 8, $l25, 0, 3353133041);
if (($addr = $l12 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t166;
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t167;
} while (false);
__storeI64($l12 + 120, $l23);
__storeI64($l12 + 112, 0);
__storeI32($l12 + 108, 0);
__storeI32($l12 + 104, $l27);
if (($addr = $l12 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t168;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t169 = ($l25 === 0);
if ($t169) { break 3; }
if (($addr = $l27) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F948::run(($l12 + 104) & 0xFFFFFFFF, $t170);
$l25 = (\is_int($v64 = $l25 + -1) ? $v64 : __add64($l25, -1));
$l27 = ($l27 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l12 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t172 = ($t171 === 0);
if ($t172) { break 2; }
$t173 = __loadI6432U($l12 + 232);
F85::run($t173);
break 2;
} while (false);
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t174;
$t175 = !(($l15 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t175) { break 3; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t176;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t178 = ($t177 !== 0);
if ($t178) { break 1; }
__storeI64($l12 + 304, 0);
__storeI64($l12 + 296, $l25);
__storeI32($l12 + 292, 0);
__storeI32($l12 + 288, $l27);
F148::run(($l12 + 288) & 0xFFFFFFFF, $l25, $l25, 3353133041);
if (($addr = $l12 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t179;
if (($addr = $l12 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t180;
if (($addr = $l12 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t181);
__storeI64($l0 + 3088, $l25);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l27);
} while (false);
$l0 = (($l30 * 696) & 0xFFFFFFFF);
$l3 = ($l27 + $l0) & 0xFFFFFFFF;
$l27 = ($l3 + 456) & 0xFFFFFFFF;
do {
$t182 = __loadI64((($l3 + 472) & 0xFFFFFFFF));
$t183 = ($t182 === 0);
if ($t183) { break 1; }
$t184 = __loadI6432U($l27);
F85::run($t184);
} while (false);
if (($addr = $l12 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27 + 16, $t185);
if (($addr = $l12 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27 + 8, $t186);
if (($addr = $l12 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27, $t187);
if (($addr = $l24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($t188 + $l0) & 0xFFFFFFFF;
$l27 = ($l0 + 480) & 0xFFFFFFFF;
do {
$t189 = __loadI64((($l0 + 496) & 0xFFFFFFFF));
$t190 = ($t189 === 0);
if ($t190) { break 1; }
$t191 = __loadI6432U($l27);
F85::run($t191);
} while (false);
if (($addr = $l12 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27 + 16, $t192);
if (($addr = $l12 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27 + 8, $t193);
if (($addr = $l12 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27, $t194);
} while (false);
F113::run($l11, ($l12 + 128) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l12 + 624) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1676566520, 175);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1676566520, 211);
throw new \RuntimeException('wasm trap: unreachable');
}
}
