<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1829 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0;
$l80 = 0;
$l81 = 0;
$l82 = 0;
$l83 = 0;
$l84 = 0;
$l85 = 0;
$l86 = 0;
$l87 = 0;
$l88 = 0;
$l89 = 0;
$l90 = 0;
$l91 = 0;
$l92 = 0;
$l3 = ($__bloodpdfEngineG0 - 688) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
__storeI64($l1 + 8, 0);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
__storeI64($l1, 0);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
__storeI64($l1 + 16, 0);
$l7 = ($l3 + 136) & 0xFFFFFFFF;
$l8 = ($l3 + 120) & 0xFFFFFFFF;
$l9 = ($l3 + 104) & 0xFFFFFFFF;
$l10 = ($l3 + 88) & 0xFFFFFFFF;
$l1 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l4 === 0);
if ($t4) { break 2; }
__copy($__bloodpdfEngineM, ($l3 + 56) & 0xFFFFFFFF, $l1, 96);
F1851::run(($l3 + 664) & 0xFFFFFFFF, $l10);
F1851::run(($l3 + 640) & 0xFFFFFFFF, $l9);
F1851::run(($l3 + 616) & 0xFFFFFFFF, $l8);
F1851::run(($l3 + 592) & 0xFFFFFFFF, $l7);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t5;
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $l11 + $t6;
if (($addr = $l3 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t7;
do {
do {
if (($addr = $l3 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t8;
$t9 = (((int)(($l14 > (0.0)))) === 0);
if ($t9) { break 1; }
$t10 = F1590::run($l12 + ($l14 * (-0.5)));
$l15 = $l14 + $t10;
break 2;
} while (false);
$t11 = F1590::run($l12);
$l15 = $t11;
} while (false);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t12;
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $l16 + $t13;
if (($addr = $l3 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t14;
do {
do {
if (($addr = $l3 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t15;
$t16 = (((int)(($l19 > (0.0)))) === 0);
if ($t16) { break 1; }
$t17 = F1590::run($l17 + ($l19 * (-0.5)));
$l20 = $l19 + $t17;
break 2;
} while (false);
$t18 = F1590::run($l17);
$l20 = $t18;
} while (false);
$l21 = $l18 * (0.5);
$l22 = $l16 - $l21;
$t19 = F1590::run((($l18 > (0.0))) ? $l22 : $l16);
$l16 = $t19;
$l23 = 0.0;
do {
$l24 = $l13 * (0.5);
$l25 = $l11 - $l24;
$t20 = F1590::run((($l13 > (0.0))) ? $l25 : $l11);
$l11 = $t20;
$l26 = $l15 - $l11;
$t21 = (((int)(($l26 >= (0.0)))) === 0);
if ($t21) { break 1; }
$l23 = $l26;
$t22 = ($l26 != (0.0));
if ($t22) { break 1; }
$l23 = 0.0;
} while (false);
do {
do {
$l26 = $l20 - $l16;
$t23 = (((int)(($l26 >= (0.0)))) === 0);
if ($t23) { break 1; }
$t24 = ($l26 != (0.0));
if ($t24) { break 2; }
} while (false);
$l26 = 0.0;
} while (false);
__storeF64($l3 + 272, $l18);
__storeF64($l3 + 264, $l23);
$t25 = F1590::run($l22);
$l18 = $t25;
__storeF64($l3 + 256, $l18);
__storeF64($l3 + 248, $l11);
$l18 = $l21 + $l18;
F2344::run($l0, ($l3 + 664) & 0xFFFFFFFF, ($l3 + 248) & 0xFFFFFFFF, $l11, $l18, $l15, $l18);
__storeF64($l3 + 240, $l19);
__storeF64($l3 + 232, $l23);
$l18 = $l19 * (0.5);
$t26 = F1590::run($l17 - $l18);
$l19 = $t26;
__storeF64($l3 + 224, $l19);
__storeF64($l3 + 216, $l11);
$l18 = $l19 + $l18;
F2344::run($l0, ($l3 + 616) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF, $l11, $l18, $l15, $l18);
__storeF64($l3 + 208, $l26);
__storeF64($l3 + 200, $l13);
__storeF64($l3 + 192, $l16);
$t27 = F1590::run($l25);
$l11 = $t27;
__storeF64($l3 + 184, $l11);
$l11 = $l24 + $l11;
F2344::run($l0, ($l3 + 592) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF, $l11, $l16, $l11, $l20);
__storeF64($l3 + 176, $l26);
__storeF64($l3 + 168, $l14);
__storeF64($l3 + 160, $l16);
$l11 = $l14 * (0.5);
$t28 = F1590::run($l12 - $l11);
$l26 = $t28;
__storeF64($l3 + 152, $l26);
$l11 = $l26 + $l11;
F2344::run($l0, ($l3 + 640) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF, $l11, $l16, $l11, $l20);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l1 = ($l1 + 96) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t29 = __loadI64(0 + 1298456);
$l27 = $t29;
$l4 = $l27 & 4294967295;
$l27 = ((($l4 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1)))) | ($l27 & -4294967296);
__storeI64(0 + 1298456, $l27);
do {
$t30 = ($l6 === 0);
if ($t30) { break 1; }
F85::run($l5);
$t31 = __loadI64(0 + 1298456);
$l27 = $t31;
} while (false);
__storeI64(0 + 1298456, ($l27 & -4294967296) | $l4);
} while (false);
do {
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t32;
$t33 = ($l28 === 0);
if ($t33) { break 1; }
$l29 = (\is_int($v64 = $l28 + -1) ? $v64 : __add64($l28, -1));
$l30 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l31 = $l30;
$t34 = !(($l31 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t34) { break 7; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t35;
$l33 = ($l31 & 0xFFFFFFFF);
$l34 = (($l33 * 120) & 0xFFFFFFFF);
$l7 = $l34;
$l30 = $l31;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t36 = ($l29 !== $l30);
if ($t36) { break 1; }
$l6 = $l29;
$l30 = $l28;
break 3;
} while (false);
$l9 = 0;
do {
$l1 = ($l32 + $l7) & 0xFFFFFFFF;
$t37 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l4 = $t37;
$t38 = __loadI64((($l1 + 128) & 0xFFFFFFFF));
$t39 = ($l4 !== $t38);
if ($t39) { break 1; }
$t40 = ($l4 === 0);
if ($t40) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t41;
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t43 = __loadI32((($l1 + 120) & 0xFFFFFFFF));
$l10 = $t43;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t45 = (((int)(((\abs(($t42 - $t44))) < (0.5)))) === 0);
if ($t45) { break 1; }
$l5 = ((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t46 = __loadF64((((($l8 + $l5) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$t47 = __loadF64((((($l10 + $l5) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$t48 = (((int)(((\abs(($t46 - $t47))) < (0.5)))) === 0);
if ($t48) { break 1; }
$l9 = 1;
} while (false);
$t49 = __loadF64((($l1 + 224) & 0xFFFFFFFF));
$t50 = __loadF64((($l1 + 112) & 0xFFFFFFFF));
$l16 = \abs(($t49 - $t50));
$l8 = 1;
do {
$t51 = __loadI328U((($l1 + 98) & 0xFFFFFFFF));
$t52 = ($t51 !== 1);
if ($t52) { break 1; }
$t53 = __loadI328U((($l1 + 218) & 0xFFFFFFFF));
$l8 = $t53;
} while (false);
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
do {
$t54 = (($l9 & ((int)(($l16 < (1.0))))) !== 1);
if ($t54) { break 1; }
$t55 = (($l8 & 1) === 0);
if ($t55) { break 1; }
$l7 = ($l7 + 120) & 0xFFFFFFFF;
$t56 = __loadI328U((($l1 + 99) & 0xFFFFFFFF));
$t57 = __loadI328U((($l1 + 219) & 0xFFFFFFFF));
$t58 = (($t56 & 255) === ($t57 & 255));
if ($t58) { continue 2; }
} while (false);
break;
}
$l6 = (\is_int($v64 = $l30 + -1) ? $v64 : __add64($l30, -1));
} while (false);
$l35 = (\is_int($v64 = $l30 - $l31) ? $v64 : __sub64($l30, $l31));
$t59 = (($l30 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t59) { break 6; }
$t60 = ($l35 === 0);
if ($t60) { continue 1; }
$l36 = ($l32 + ((($l33 * 120) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t61 = __loadI64((($l36 + 8) & 0xFFFFFFFF));
$l37 = $t61;
$t62 = (($l37 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t62) { continue 1; }
$l38 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$t63 = ($l38 === 0);
if ($t63) { break 5; }
if (($addr = $l36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l39 = (($l37 === 0)) ? 1298688 : $t64;
$l27 = (\is_int($v64 = $l37 + -1) ? $v64 : __add64($l37, -1));
$t65 = __loadF64((($l39 + (((($l27 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $t65;
if (($addr = $l39) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t66;
F78::run(($l3 + 32) & 0xFFFFFFFF, 0, 0, 0, 8, $l38, 0, 2304671213);
__storeI64($l3 + 192, 0);
__storeI32($l3 + 188, 0);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 200, $t67);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l3 + 184, $t68);
$l1 = ((($l32 + $l34) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l4 = $l31;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t69 = ($l30 === $l4);
if ($t69) { break 2; }
$t70 = ($l28 === $l4);
if ($t70) { break 6; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t71;
$t72 = F74::run(($l3 + 184) & 0xFFFFFFFF, 8, 2304671213);
__storeF64($t72, $l16);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l1 = ($l1 + 120) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t73 = !(($l6 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t73) { break 3; }
$l40 = ($l32 + (__mul32((($l6 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
if (($addr = $l40 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t74;
$t75 = F74::run(($l3 + 184) & 0xFFFFFFFF, 8, 2304671213);
__storeF64($t75, $l16);
F20::run(($l3 + 16) & 0xFFFFFFFF, $l38, 0, $l27, 0);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t77 = (((int)(($t76 === 0))) === 0);
if ($t77) { break 2; }
$l41 = 0;
do {
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t78;
$l42 = (int)(($l4 === 0));
$t79 = $l42;
if ($t79) { break 1; }
$t80 = F292::run($l4, 24, 2304671213);
$l41 = ($t80 & 0xFFFFFFFF);
$l1 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI64($l1 + 7, 0);
__storeI64($l1, 0);
__storeI32((($l1 + 16) & 0xFFFFFFFF), 4294967295);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$t81 = ($l4 !== 0);
if ($t81) { continue 1; }
break;
}
} while (false);
F20::run($l3, $l35, 0, $l37, 0);
do {
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t83 = (((int)(($t82 === 0))) === 0);
if ($t83) { break 1; }
$l1 = 0;
$l43 = 0;
do {
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t84;
$l44 = (int)(($l4 === 0));
$t85 = $l44;
if ($t85) { break 1; }
$t86 = F292::run($l4, 24, 2304671213);
$l43 = ($t86 & 0xFFFFFFFF);
$l7 = $l43;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI64($l7 + 7, 0);
__storeI64($l7, 0);
__storeI32((($l7 + 16) & 0xFFFFFFFF), 4294967295);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$t87 = ($l4 !== 0);
if ($t87) { continue 1; }
break;
}
} while (false);
$l45 = ($l37 & 0xFFFFFFFF);
$l46 = ($l45 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l41 + (__mul32((__mul32((((($l30 & 0xFFFFFFFF)) - $l33) & 0xFFFFFFFF), $l46)), 24))) & 0xFFFFFFFF;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t88 = ($l27 !== $l4);
if ($t88) { break 1; }
$l47 = (($l45 * 24) & 0xFFFFFFFF);
$l48 = ($l47 + 4294967272) & 0xFFFFFFFF;
$l49 = ($l41 + $l47) & 0xFFFFFFFF;
$l6 = 1;
break 3;
} while (false);
do {
if (($addr = $l36 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t90 = !(($l4 ^ \PHP_INT_MIN) < ($t89 ^ \PHP_INT_MIN));
if ($t90) { break 1; }
if (($addr = $l36 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t91 + $l1) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t92;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t93;
$l8 = ($l41 + $l1) & 0xFFFFFFFF;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t94);
__storeI64($l8 + 8, $l38);
__storeI64($l8, $l6);
} while (false);
do {
if (($addr = $l40 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t96 = !(($l4 ^ \PHP_INT_MIN) < ($t95 ^ \PHP_INT_MIN));
if ($t96) { break 1; }
if (($addr = $l40 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t97 + $l1) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t98;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t99;
$l8 = ($l9 + $l1) & 0xFFFFFFFF;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t100);
__storeI64($l8 + 8, $l38);
__storeI64($l8, $l6);
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t101 = ($l6 !== $l35);
if ($t101) { break 1; }
$l50 = 0;
$l8 = $l43;
break 2;
} while (false);
$l51 = ($l32 + (__mul32(((((\is_int($v64 = $l6 + $l31) ? $v64 : __add64($l6, $l31))) & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
$l52 = ($l51 + 4294967224) & 0xFFFFFFFF;
$l53 = ($l51 + 4294967232) & 0xFFFFFFFF;
$l4 = 0;
$l1 = 4294967272;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t102 = ($l27 === $l4);
if ($t102) { break 3; }
$l10 = 4294967295;
$l5 = 0;
$l16 = 0.0;
$l11 = 0.0;
$l9 = 0;
$l8 = 0;
$l33 = 0;
$l34 = 0;
$l54 = 4294967295;
do {
if (($addr = $l53) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t104 = !(($l4 ^ \PHP_INT_MIN) < ($t103 ^ \PHP_INT_MIN));
if ($t104) { break 1; }
if (($addr = $l52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t105 + $l1) & 0xFFFFFFFF;
$t106 = __loadI32((($l7 + 44) & 0xFFFFFFFF));
$l55 = $t106;
$t107 = __loadI32((($l7 + 40) & 0xFFFFFFFF));
$l54 = $t107;
$t108 = __loadI328U((($l7 + 39) & 0xFFFFFFFF));
$l56 = $t108;
$t109 = __loadI328U((($l7 + 38) & 0xFFFFFFFF));
$l34 = $t109;
$t110 = __loadI328U((($l7 + 37) & 0xFFFFFFFF));
$l33 = $t110;
$t111 = __loadI328U((($l7 + 36) & 0xFFFFFFFF));
$l8 = $t111;
$t112 = __loadI32((($l7 + 32) & 0xFFFFFFFF));
$l9 = $t112;
$t113 = __loadF64((($l7 + 24) & 0xFFFFFFFF));
$l11 = $t113;
} while (false);
__storeI32($l3 + 172, $l55);
__storeI32($l3 + 168, $l54);
__storeI328($l3 + 167, $l56);
__storeI328($l3 + 166, $l34);
__storeI328($l3 + 165, $l33);
__storeI328($l3 + 164, $l8);
__storeI32($l3 + 160, $l9);
__storeF64($l3 + 152, $l11);
$l9 = 0;
$l33 = 0;
$l34 = 0;
do {
$t114 = __loadI64((($l51 + 32) & 0xFFFFFFFF));
$t115 = !(($l4 ^ \PHP_INT_MIN) < ($t114 ^ \PHP_INT_MIN));
if ($t115) { break 1; }
$t116 = __loadI32((($l51 + 24) & 0xFFFFFFFF));
$l7 = ($t116 + $l1) & 0xFFFFFFFF;
$t117 = __loadI32((($l7 + 44) & 0xFFFFFFFF));
$l57 = $t117;
$t118 = __loadI32((($l7 + 40) & 0xFFFFFFFF));
$l10 = $t118;
$t119 = __loadI328U((($l7 + 39) & 0xFFFFFFFF));
$l58 = $t119;
$t120 = __loadI328U((($l7 + 38) & 0xFFFFFFFF));
$l34 = $t120;
$t121 = __loadI328U((($l7 + 37) & 0xFFFFFFFF));
$l33 = $t121;
$t122 = __loadI328U((($l7 + 36) & 0xFFFFFFFF));
$l9 = $t122;
$t123 = __loadI32((($l7 + 32) & 0xFFFFFFFF));
$l5 = $t123;
$t124 = __loadF64((($l7 + 24) & 0xFFFFFFFF));
$l16 = $t124;
} while (false);
__storeI32($l3 + 684, $l57);
__storeI32($l3 + 680, $l10);
__storeI328($l3 + 679, $l58);
__storeI328($l3 + 678, $l34);
__storeI328($l3 + 677, $l33);
__storeI328($l3 + 676, $l9);
__storeI32($l3 + 672, $l5);
__storeF64($l3 + 664, $l16);
do {
do {
$t125 = (($l8 & 255) !== 1);
if ($t125) { break 1; }
$l7 = ($l3 + 152) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t126 = (($l9 & 255) !== 1);
if ($t126) { break 1; }
$l7 = ($l3 + 664) & 0xFFFFFFFF;
break 2;
} while (false);
$t127 = F2499::run(($l3 + 664) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF);
$l7 = ((($t127 >= 0x80000000 ? $t127 - 0x100000000 : $t127) > __s32(0))) ? (($l3 + 664) & 0xFFFFFFFF) : (($l3 + 152) & 0xFFFFFFFF);
} while (false);
$l8 = ($l49 + $l1) & 0xFFFFFFFF;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t128);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t129);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t130);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t131 = ($l50 === $l35);
if ($t131) { break 1; }
$l1 = ($l32 + (__mul32(((((\is_int($v64 = $l50 + $l31) ? $v64 : __add64($l50, $l31))) & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
$t132 = __loadI64((($l1 + 80) & 0xFFFFFFFF));
$l6 = $t132;
$l4 = ((($l6 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN))) ? $l6 : $l37;
$t133 = __loadI32((($l1 + 72) & 0xFFFFFFFF));
$l1 = (($l6 === 0)) ? 1298688 : $t133;
$l7 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t134 = ($l4 === 0);
if ($t134) { break 3; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t135;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t136;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t137);
__storeI64($l7 + 8, $l38);
__storeI64($l7, $l6);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l53 = ($l41 + 4294967272) & 0xFFFFFFFF;
$l59 = ($l35 & 0xFFFFFFFF);
if (($addr = $l40 + 97) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t138 = \ord($__bloodpdfEngineM[$addr]);
$l32 = $t138;
if (($addr = $l36 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t139 = \ord($__bloodpdfEngineM[$addr]);
$l52 = $t139;
$l38 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t140 = !(($l35 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t140) { break 1; }
$l36 = ($l43 + 4294967272) & 0xFFFFFFFF;
$l38 = 0;
$l8 = 0;
break 2;
} while (false);
$l60 = (\is_int($v64 = $l38 * $l37) ? $v64 : __mul64($l38, $l37));
$l50 = (\is_int($v64 = $l38 + 1) ? $v64 : __add64($l38, 1));
$l31 = __mul64(((\is_int($v64 = $l38 + 4294967295) ? $v64 : __add64($l38, 4294967295))), $l37);
$l61 = (\is_int($v64 = $l38 * $l27) ? $v64 : __mul64($l38, $l27));
$l62 = (\is_int($v64 = $l61 + 4294967295) ? $v64 : __add64($l61, 4294967295));
$l63 = ((int)(($l38 === $l35))) & $l32;
$l9 = (int)(($l38 === 0));
$l47 = $l9 & $l52;
$l4 = 0;
$l64 = ((($l38 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l53 + (__mul32((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l4;
$t141 = ($l27 === $l6);
if ($t141) { break 5; }
$l4 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$t142 = F2500::run($l1);
$t143 = (($t142 & 1) === 0);
if ($t143) { continue 1; }
break;
}
if (($addr = $l1 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t144 = \ord($__bloodpdfEngineM[$addr]);
$l48 = $t144;
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l65 = $t145;
$l10 = 4294967295;
$l5 = 0;
$l11 = 0.0;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t147 = F1557::run($t146);
$l16 = $t147;
do {
do {
$t148 = (((int)(($l6 === 0))) === 0);
if ($t148) { break 1; }
$l33 = 0;
$l26 = 0.0;
$l34 = 0;
$l54 = 0;
$l51 = 0;
$l49 = 4294967295;
break 2;
} while (false);
$l7 = ($l41 + (__mul32(((((\is_int($v64 = $l62 + $l6) ? $v64 : __add64($l62, $l6))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l66 = $t149;
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = $t150;
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t151 = \ord($__bloodpdfEngineM[$addr]);
$l67 = $t151;
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t152 = \ord($__bloodpdfEngineM[$addr]);
$l51 = $t152;
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t153 = \ord($__bloodpdfEngineM[$addr]);
$l54 = $t153;
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t154 = \ord($__bloodpdfEngineM[$addr]);
$l34 = $t154;
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t155;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t156;
} while (false);
__storeI32($l3 + 660, $l66);
__storeI32($l3 + 656, $l49);
__storeI328($l3 + 655, $l67);
__storeI328($l3 + 654, $l51);
__storeI328($l3 + 653, $l54);
__storeI328($l3 + 652, $l34);
__storeI32($l3 + 648, $l33);
__storeF64($l3 + 640, $l26);
do {
do {
$t157 = ($l9 === 0);
if ($t157) { break 1; }
$l33 = 0;
$l34 = 0;
$l54 = 0;
break 2;
} while (false);
$l7 = ($l43 + (__mul32(((((\is_int($v64 = $l6 + $l31) ? $v64 : __add64($l6, $l31))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l68 = $t158;
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t159;
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t160 = \ord($__bloodpdfEngineM[$addr]);
$l69 = $t160;
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t161 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t161;
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t162 = \ord($__bloodpdfEngineM[$addr]);
$l33 = $t162;
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t163 = \ord($__bloodpdfEngineM[$addr]);
$l34 = $t163;
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t164;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t165;
} while (false);
__storeI32($l3 + 636, $l68);
__storeI32($l3 + 632, $l10);
__storeI328($l3 + 631, $l69);
__storeI328($l3 + 630, $l5);
__storeI328($l3 + 629, $l33);
__storeI328($l3 + 628, $l34);
__storeI32($l3 + 624, $l54);
__storeF64($l3 + 616, $l11);
$l11 = 0.0;
$l10 = 0;
$l5 = 4294967295;
$l33 = 4294967295;
$l34 = 0;
$l54 = 0;
$l51 = 0;
$l49 = 0;
$l26 = 0.0;
do {
$l36 = (int)(!(($l38 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)));
$t166 = $l36;
if ($t166) { break 1; }
$l7 = ($l43 + (__mul32(((((\is_int($v64 = $l6 + $l60) ? $v64 : __add64($l6, $l60))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l70 = $t167;
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t168;
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t169 = \ord($__bloodpdfEngineM[$addr]);
$l71 = $t169;
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t170 = \ord($__bloodpdfEngineM[$addr]);
$l34 = $t170;
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t171 = \ord($__bloodpdfEngineM[$addr]);
$l54 = $t171;
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t172 = \ord($__bloodpdfEngineM[$addr]);
$l51 = $t172;
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = $t173;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t174;
} while (false);
__storeI32($l3 + 612, $l70);
__storeI32($l3 + 608, $l33);
__storeI328($l3 + 607, $l71);
__storeI328($l3 + 606, $l34);
__storeI328($l3 + 605, $l54);
__storeI328($l3 + 604, $l51);
__storeI32($l3 + 600, $l49);
__storeF64($l3 + 592, $l26);
F2501::run(($l3 + 576) & 0xFFFFFFFF, ($l3 + 640) & 0xFFFFFFFF, $l1, ($l3 + 616) & 0xFFFFFFFF, ($l3 + 592) & 0xFFFFFFFF, 1, 0, 0);
if (($addr = $l3 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t175;
if (($addr = $l3 + 576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t176 = \ord($__bloodpdfEngineM[$addr]);
$l51 = $t176;
do {
do {
$t177 = (($l4 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t177) { break 1; }
$l33 = 0;
$l34 = 0;
$l54 = 0;
break 2;
} while (false);
$l7 = ($l41 + (__mul32(((((\is_int($v64 = $l4 + $l61) ? $v64 : __add64($l4, $l61))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l72 = $t178;
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t179;
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t180 = \ord($__bloodpdfEngineM[$addr]);
$l73 = $t180;
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t181 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t181;
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t182 = \ord($__bloodpdfEngineM[$addr]);
$l33 = $t182;
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t183 = \ord($__bloodpdfEngineM[$addr]);
$l34 = $t183;
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t184;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t185;
} while (false);
__storeI32($l3 + 572, $l72);
__storeI32($l3 + 568, $l5);
__storeI328($l3 + 567, $l73);
__storeI328($l3 + 566, $l10);
__storeI328($l3 + 565, $l33);
__storeI328($l3 + 564, $l34);
__storeI32($l3 + 560, $l54);
__storeF64($l3 + 552, $l11);
$l11 = 0.0;
$l10 = 0;
$l5 = 4294967295;
do {
do {
$t186 = ($l9 === 0);
if ($t186) { break 1; }
$l33 = 4294967295;
$l34 = 0;
$l54 = 0;
$l49 = 0;
$l40 = 0;
$l13 = 0.0;
break 2;
} while (false);
$l7 = ($l43 + (__mul32(((((\is_int($v64 = $l4 + $l31) ? $v64 : __add64($l4, $l31))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l74 = $t187;
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t188;
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t189 = \ord($__bloodpdfEngineM[$addr]);
$l75 = $t189;
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t190 = \ord($__bloodpdfEngineM[$addr]);
$l34 = $t190;
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t191 = \ord($__bloodpdfEngineM[$addr]);
$l54 = $t191;
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t192 = \ord($__bloodpdfEngineM[$addr]);
$l49 = $t192;
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t193;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t194;
} while (false);
__storeI32($l3 + 548, $l74);
__storeI32($l3 + 544, $l33);
__storeI328($l3 + 543, $l75);
__storeI328($l3 + 542, $l34);
__storeI328($l3 + 541, $l54);
__storeI328($l3 + 540, $l49);
__storeI32($l3 + 536, $l40);
__storeF64($l3 + 528, $l13);
$l33 = 0;
$l34 = 0;
$l54 = 0;
do {
$t195 = $l36;
if ($t195) { break 1; }
$l7 = ($l43 + (__mul32(((((\is_int($v64 = $l4 + $l60) ? $v64 : __add64($l4, $l60))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l76 = $t196;
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t197;
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t198 = \ord($__bloodpdfEngineM[$addr]);
$l77 = $t198;
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t199 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t199;
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t200 = \ord($__bloodpdfEngineM[$addr]);
$l33 = $t200;
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t201 = \ord($__bloodpdfEngineM[$addr]);
$l34 = $t201;
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t202;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t203;
} while (false);
__storeI32($l3 + 524, $l76);
__storeI32($l3 + 520, $l5);
__storeI328($l3 + 519, $l77);
__storeI328($l3 + 518, $l10);
__storeI328($l3 + 517, $l33);
__storeI328($l3 + 516, $l34);
__storeI32($l3 + 512, $l54);
__storeF64($l3 + 504, $l11);
F2501::run(($l3 + 488) & 0xFFFFFFFF, $l1, ($l3 + 552) & 0xFFFFFFFF, ($l3 + 528) & 0xFFFFFFFF, ($l3 + 504) & 0xFFFFFFFF, 1, 1, 0);
if (($addr = $l3 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t204;
if (($addr = $l3 + 488) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t205 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t205;
do {
do {
$t206 = (((int)(($l26 > (0.0)))) === 0);
if ($t206) { break 1; }
$t207 = __loadF64((($l39 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t207 + ($l26 * (-0.5));
break 2;
} while (false);
$t208 = __loadF64((($l39 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t208;
} while (false);
$t209 = F1590::run($l11);
$l11 = $t209;
do {
do {
$t210 = (((int)(($l13 > (0.0)))) === 0);
if ($t210) { break 1; }
$t211 = __loadF64((($l39 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t211 + ($l13 * (-0.5));
break 2;
} while (false);
$t212 = __loadF64((($l39 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t212;
} while (false);
$l15 = $l26 + $l11;
$l7 = $l51 & 1;
$t213 = F1590::run($l14);
$l26 = $t213;
$l13 = $l13 + $l26;
$l1 = $l1 & 1;
$l10 = (int)(($l19 > $l18));
$l14 = ($l10) ? (($l7) ? $l15 : $l11) : (($l1) ? $l13 : $l26);
$l11 = ($l10) ? (($l1) ? $l26 : $l13) : (($l7) ? $l11 : $l15);
$t214 = ($l14 <= ($l11 + (0.001)));
if ($t214) { continue 1; }
if (($addr = $l3 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t216 = !(($l38 ^ \PHP_INT_MIN) < ($t215 ^ \PHP_INT_MIN));
if ($t216) { break 3; }
$l13 = $l16 * (0.5);
do {
do {
$l1 = (int)(($l16 > (1.0)));
$t217 = $l47 & $l1;
if ($t217) { break 1; }
if (($addr = $l3 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t218;
$t219 = __loadF64((($l7 + $l64) & 0xFFFFFFFF));
$t220 = F1590::run($t219 - $l13);
$l26 = $t220;
$t221 = (($l63 & $l1) === 0);
if ($t221) { break 2; }
do {
do {
$t222 = F1590::run($l13);
$l16 = $t222;
$t223 = ($l16 < (0.75));
if ($t223) { break 1; }
$t224 = ($l16 != $l16);
if ($t224) { break 1; }
$t225 = ($l16 != (0.75));
if ($t225) { break 2; }
} while (false);
$l16 = 0.75;
} while (false);
$t226 = __loadF64((($l7 + (($l59 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t227 = F1590::run($t226);
$l26 = $t227 - $l16;
break 2;
} while (false);
do {
do {
$t228 = F1590::run($l13);
$l16 = $t228;
$t229 = ($l16 < (0.75));
if ($t229) { break 1; }
$t230 = ($l16 != $l16);
if ($t230) { break 1; }
$t231 = ($l16 != (0.75));
if ($t231) { break 2; }
} while (false);
$l16 = 0.75;
} while (false);
if (($addr = $l3 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $t232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t234 = F1590::run($t233);
$l26 = $t234;
} while (false);
__storeI3216($l3 + 485, 0);
__storeI328($l3 + 484, $l48);
__storeI32($l3 + 480, $l65);
__storeF64($l3 + 472, $l16);
__storeF64($l3 + 272, $l16);
__storeF64($l3 + 248, $l11);
__storeF64($l3 + 264, $l14 - $l11);
__storeF64($l3 + 256, $l26);
$l16 = $l26 + ($l16 * (0.5));
F2344::run($l0, ($l3 + 472) & 0xFFFFFFFF, ($l3 + 248) & 0xFFFFFFFF, $l11, $l16, $l14, $l16);
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t235 = ($l38 === $l35);
if ($t235) { break 1; }
$l31 = (\is_int($v64 = $l38 + 1) ? $v64 : __add64($l38, 1));
$l78 = (\is_int($v64 = $l31 * $l37) ? $v64 : __mul64($l31, $l37));
$l79 = (\is_int($v64 = $l38 * $l27) ? $v64 : __mul64($l38, $l27));
$l60 = (\is_int($v64 = $l79 + 4294967295) ? $v64 : __add64($l79, 4294967295));
$l62 = __mul64(((\is_int($v64 = $l38 + 4294967295) ? $v64 : __add64($l38, 4294967295))), $l37);
$l40 = (int)(($l38 === 0));
$l9 = $l40 & $l52;
$l80 = (\is_int($v64 = $l31 * $l27) ? $v64 : __mul64($l31, $l27));
$l61 = (\is_int($v64 = $l80 + 4294967295) ? $v64 : __add64($l80, 4294967295));
$l10 = ((int)(($l31 === $l35))) & $l32;
$l63 = ($l31 & 0xFFFFFFFF);
$l65 = ($l38 & 0xFFFFFFFF);
$l6 = 0;
break 2;
} while (false);
do {
$t236 = $l44;
if ($t236) { break 1; }
F85::run($l43);
} while (false);
do {
$t237 = $l42;
if ($t237) { break 1; }
F85::run($l41);
} while (false);
if (($addr = $l3 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t239 = ($t238 === 0);
if ($t239) { continue 11; }
$t240 = __loadI6432U($l3 + 184);
F85::run($t240);
continue 11;
} while (false);
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l36 + (__mul32((($l8 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = $l6;
$t241 = ($l37 === $l4);
if ($t241) { break 8; }
$l6 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$t242 = F2500::run($l1);
$t243 = (($t242 & 1) === 0);
if ($t243) { continue 1; }
break;
}
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t244;
if (($addr = $l1 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t245 = \ord($__bloodpdfEngineM[$addr]);
$l33 = $t245;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t246;
$l5 = 0;
__storeI3216($l3 + 469, 0);
__storeI328($l3 + 468, $l33);
__storeI32($l3 + 464, $l7);
$t247 = F1557::run($l16);
$l13 = $t247;
__storeF64($l3 + 456, $l13);
$l16 = 0.0;
$l33 = 4294967295;
do {
do {
$t248 = ($l40 === 0);
if ($t248) { break 1; }
$l34 = 4294967295;
$l54 = 0;
$l51 = 0;
$l49 = 0;
$l53 = 0;
$l11 = 0.0;
break 2;
} while (false);
$l7 = ($l43 + (__mul32(((((\is_int($v64 = $l4 + $l62) ? $v64 : __add64($l4, $l62))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l81 = $t249;
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t250;
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t251 = \ord($__bloodpdfEngineM[$addr]);
$l82 = $t251;
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t252 = \ord($__bloodpdfEngineM[$addr]);
$l54 = $t252;
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t253 = \ord($__bloodpdfEngineM[$addr]);
$l51 = $t253;
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t254 = \ord($__bloodpdfEngineM[$addr]);
$l49 = $t254;
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l53 = $t255;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t256;
} while (false);
__storeI32($l3 + 452, $l81);
__storeI32($l3 + 448, $l34);
__storeI328($l3 + 447, $l82);
__storeI328($l3 + 446, $l54);
__storeI328($l3 + 445, $l51);
__storeI328($l3 + 444, $l49);
__storeI32($l3 + 440, $l53);
__storeF64($l3 + 432, $l11);
do {
do {
$l47 = (int)(($l4 === 0));
$t257 = ($l47 === 0);
if ($t257) { break 1; }
$l34 = 0;
$l54 = 0;
$l51 = 0;
break 2;
} while (false);
$l7 = ($l41 + (__mul32(((((\is_int($v64 = $l60 + $l4) ? $v64 : __add64($l60, $l4))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l83 = $t258;
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t259;
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t260 = \ord($__bloodpdfEngineM[$addr]);
$l84 = $t260;
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t261 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t261;
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t262 = \ord($__bloodpdfEngineM[$addr]);
$l34 = $t262;
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t263 = \ord($__bloodpdfEngineM[$addr]);
$l54 = $t263;
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = $t264;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t265;
} while (false);
__storeI32($l3 + 428, $l83);
__storeI32($l3 + 424, $l33);
__storeI328($l3 + 423, $l84);
__storeI328($l3 + 422, $l5);
__storeI328($l3 + 421, $l34);
__storeI328($l3 + 420, $l54);
__storeI32($l3 + 416, $l51);
__storeF64($l3 + 408, $l16);
$l16 = 0.0;
$l5 = 0;
$l33 = 4294967295;
$l34 = 4294967295;
$l54 = 0;
$l51 = 0;
$l49 = 0;
$l53 = 0;
$l11 = 0.0;
do {
$l48 = (int)(!(($l4 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)));
$t266 = $l48;
if ($t266) { break 1; }
$l7 = ($l41 + (__mul32(((((\is_int($v64 = $l4 + $l79) ? $v64 : __add64($l4, $l79))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l85 = $t267;
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t268;
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t269 = \ord($__bloodpdfEngineM[$addr]);
$l86 = $t269;
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t270 = \ord($__bloodpdfEngineM[$addr]);
$l54 = $t270;
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t271 = \ord($__bloodpdfEngineM[$addr]);
$l51 = $t271;
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t272 = \ord($__bloodpdfEngineM[$addr]);
$l49 = $t272;
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l53 = $t273;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t274;
} while (false);
__storeI32($l3 + 404, $l85);
__storeI32($l3 + 400, $l34);
__storeI328($l3 + 399, $l86);
__storeI328($l3 + 398, $l54);
__storeI328($l3 + 397, $l51);
__storeI328($l3 + 396, $l49);
__storeI32($l3 + 392, $l53);
__storeF64($l3 + 384, $l11);
F2501::run(($l3 + 368) & 0xFFFFFFFF, ($l3 + 408) & 0xFFFFFFFF, ($l3 + 384) & 0xFFFFFFFF, ($l3 + 432) & 0xFFFFFFFF, $l1, 0, 0, $l9);
if (($addr = $l3 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t275;
if (($addr = $l3 + 368) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t276 = \ord($__bloodpdfEngineM[$addr]);
$l64 = $t276;
do {
do {
$t277 = (($l31 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t277) { break 1; }
$l34 = 0;
$l54 = 0;
$l51 = 0;
break 2;
} while (false);
$l7 = ($l43 + (__mul32(((((\is_int($v64 = $l4 + $l78) ? $v64 : __add64($l4, $l78))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l87 = $t278;
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t279;
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t280 = \ord($__bloodpdfEngineM[$addr]);
$l88 = $t280;
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t281 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t281;
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t282 = \ord($__bloodpdfEngineM[$addr]);
$l34 = $t282;
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t283 = \ord($__bloodpdfEngineM[$addr]);
$l54 = $t283;
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = $t284;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t285;
} while (false);
__storeI32($l3 + 364, $l87);
__storeI32($l3 + 360, $l33);
__storeI328($l3 + 359, $l88);
__storeI328($l3 + 358, $l5);
__storeI328($l3 + 357, $l34);
__storeI328($l3 + 356, $l54);
__storeI32($l3 + 352, $l51);
__storeF64($l3 + 344, $l16);
$l16 = 0.0;
$l5 = 0;
$l33 = 4294967295;
do {
do {
$t286 = ($l47 === 0);
if ($t286) { break 1; }
$l34 = 4294967295;
$l54 = 0;
$l51 = 0;
$l49 = 0;
$l53 = 0;
$l26 = 0.0;
break 2;
} while (false);
$l7 = ($l41 + (__mul32(((((\is_int($v64 = $l61 + $l4) ? $v64 : __add64($l61, $l4))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l89 = $t287;
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t288;
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t289 = \ord($__bloodpdfEngineM[$addr]);
$l90 = $t289;
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t290 = \ord($__bloodpdfEngineM[$addr]);
$l54 = $t290;
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t291 = \ord($__bloodpdfEngineM[$addr]);
$l51 = $t291;
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t292 = \ord($__bloodpdfEngineM[$addr]);
$l49 = $t292;
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l53 = $t293;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t294;
} while (false);
__storeI32($l3 + 340, $l89);
__storeI32($l3 + 336, $l34);
__storeI328($l3 + 335, $l90);
__storeI328($l3 + 334, $l54);
__storeI328($l3 + 333, $l51);
__storeI328($l3 + 332, $l49);
__storeI32($l3 + 328, $l53);
__storeF64($l3 + 320, $l26);
$l34 = 0;
$l54 = 0;
$l51 = 0;
do {
$t295 = $l48;
if ($t295) { break 1; }
$l7 = ($l41 + (__mul32(((((\is_int($v64 = $l4 + $l80) ? $v64 : __add64($l4, $l80))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l91 = $t296;
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t297;
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t298 = \ord($__bloodpdfEngineM[$addr]);
$l92 = $t298;
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t299 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t299;
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t300 = \ord($__bloodpdfEngineM[$addr]);
$l34 = $t300;
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t301 = \ord($__bloodpdfEngineM[$addr]);
$l54 = $t301;
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = $t302;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t303;
} while (false);
__storeI32($l3 + 316, $l91);
__storeI32($l3 + 312, $l33);
__storeI328($l3 + 311, $l92);
__storeI328($l3 + 310, $l5);
__storeI328($l3 + 309, $l34);
__storeI328($l3 + 308, $l54);
__storeI32($l3 + 304, $l51);
__storeF64($l3 + 296, $l16);
F2501::run(($l3 + 280) & 0xFFFFFFFF, ($l3 + 320) & 0xFFFFFFFF, ($l3 + 296) & 0xFFFFFFFF, $l1, ($l3 + 344) & 0xFFFFFFFF, 0, 1, $l10);
if (($addr = $l3 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t304;
if (($addr = $l3 + 280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t305 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t305;
do {
do {
do {
$t306 = ($l9 === 0);
if ($t306) { break 1; }
if (($addr = $l3 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t307;
$t308 = ($l50 === 0);
if ($t308) { break 3; }
if (($addr = $l3 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t309;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t311 = F1590::run($t310);
$l16 = $t311;
break 2;
} while (false);
if (($addr = $l3 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t312;
do {
do {
$t313 = (((int)(($l11 > (0.0)))) === 0);
if ($t313) { break 1; }
$t314 = !(($l38 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN));
if ($t314) { break 6; }
if (($addr = $l3 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t315;
$t316 = __loadF64((($l1 + (($l65 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t316 + ($l11 * (-0.5));
break 2;
} while (false);
$t317 = !(($l38 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN));
if ($t317) { break 6; }
if (($addr = $l3 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t318;
$t319 = __loadF64((($l1 + (($l65 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t319;
} while (false);
$t320 = F1590::run($l16);
$l16 = $t320;
$l16 = ($l64 & 1) ? $l16 : ($l11 + $l16);
} while (false);
do {
do {
$t321 = ($l10 === 0);
if ($t321) { break 1; }
$t322 = !(($l35 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN));
if ($t322) { break 7; }
$t323 = __loadF64((($l1 + (($l59 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t324 = F1590::run($t323);
$l11 = $t324;
break 2;
} while (false);
do {
do {
$t325 = (((int)(($l26 > (0.0)))) === 0);
if ($t325) { break 1; }
$t326 = !(($l31 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN));
if ($t326) { break 9; }
$t327 = __loadF64((($l1 + (($l63 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t327 + ($l26 * (-0.5));
break 2;
} while (false);
$t328 = !(($l31 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN));
if ($t328) { break 9; }
$t329 = __loadF64((($l1 + (($l63 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t329;
} while (false);
$t330 = F1590::run($l11);
$l11 = $t330;
$l11 = ($l7 & 1) ? ($l26 + $l11) : $l11;
} while (false);
$t331 = ($l11 <= ($l16 + (0.001)));
if ($t331) { continue 2; }
$t332 = __loadF64((($l39 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l26 = $t332;
__storeF64($l3 + 240, $l11 - $l16);
__storeF64($l3 + 232, $l13);
__storeF64($l3 + 224, $l16);
$l13 = $l13 * (0.5);
$t333 = F1590::run($l26 - $l13);
$l26 = $t333;
__storeF64($l3 + 216, $l26);
$l26 = $l13 + $l26;
F2344::run($l0, ($l3 + 456) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF, $l26, $l16, $l26, $l11);
continue 2;
} while (false);
break;
}
F48::run(1152335606, 739);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1152335606, 749);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1152335606, 756);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1152335606, 769);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1152335606, 779);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1152335606, 788);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l8 + $l45) & 0xFFFFFFFF;
$l38 = $l31;
continue 1;
}
} while (false);
F48::run(1152335606, 495);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l8 + $l46) & 0xFFFFFFFF;
$l38 = $l50;
continue 1;
}
} while (false);
$l8 = ($l8 + $l47) & 0xFFFFFFFF;
$l50 = (\is_int($v64 = $l50 + 1) ? $v64 : __add64($l50, 1));
continue 1;
}
} while (false);
$l49 = ($l49 + $l48) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
break;
}
F45::run(1152335606, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1152335606, 72);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1152335606, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1152335606, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1152335606, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1152335606, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1830::run($t334, $t335, $t336);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 688) & 0xFFFFFFFF;
}
}
