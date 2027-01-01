<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F150 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 480) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t0;
do {
$t1 = (($l3 & 1) === 0);
if ($t1) { break 1; }
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $l10 + $t2;
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l5, $l10 + $t3);
} while (false);
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t4;
__storeI64($l2 + 240, 0);
if (($addr = $l2 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t5;
__storeI64($l2 + 248, 0);
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t6;
__storeI64($l2 + 256, 0);
__storeI64($l9 + 8, $l11);
__storeI64($l9 + 16, $l12);
__storeI64($l9 + 24, $l13);
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t7;
do {
do {
if (($addr = $l2 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t8;
$l16 = $l3 & $l15;
$t9 = $l16 & 1;
if ($t9) { break 1; }
if (($addr = $l2 + 228) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t10;
$t11 = F151::run($l0, $l17, $l15 ^ 1, $l3 ^ 1);
$l5 = $t11;
break 2;
} while (false);
if (($addr = $l2 + 228) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t12;
$l5 = $l17;
} while (false);
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = !(($l5 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = ($t15 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F142::run(($l9 + 256) & 0xFFFFFFFF, $l18, $t16);
F143::run(($l9 + 424) & 0xFFFFFFFF, $l18);
__storeI64($l9 + 248, 0);
__storeI64($l9 + 240, 0);
__storeI64($l9 + 232, 0);
__storeI64($l9 + 224, 0);
if (($addr = $l9 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 288, $t17);
if (($addr = $l9 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 296, $t18);
if (($addr = $l9 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 304, $t19);
if (($addr = $l9 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 312, $t20);
$l19 = ($l0 + 2000) & 0xFFFFFFFF;
$t21 = F144::run($l19, ($l9 + 224) & 0xFFFFFFFF);
$l20 = $t21;
$l21 = 0;
do {
if (($addr = $l2 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t22;
$t23 = ($l22 < 14);
if ($t23) { break 1; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = (int)(__ltu64(((($l22 + 4294967282) & 0xFFFFFFFF)), $t24));
} while (false);
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t25;
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t26;
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t33 = F118::run($l21, $l2, $l23, $l24, $t27, $t28, $t29, $t30, $t31, $t32, $l4);
$l25 = $t33;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t34;
$l27 = 0.0;
$l28 = 0.0;
do {
$l10 = $l10 - $l14;
$t35 = (((int)(($l10 >= (0.0)))) === 0);
if ($t35) { break 1; }
$l28 = $l10;
$t36 = ($l10 != (0.0));
if ($t36) { break 1; }
$l28 = 0.0;
} while (false);
$l10 = $l25 + $l26;
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t37;
do {
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = ($l15 & 1) ? $t38 : (0.0);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = ($l28 - $l26) - (($l3 & 1) ? $t39 : (0.0));
$t40 = (((int)(($l29 >= (0.0)))) === 0);
if ($t40) { break 1; }
$l27 = $l29;
$t41 = ($l29 != (0.0));
if ($t41) { break 1; }
$l27 = 0.0;
} while (false);
$l10 = $l10 + $l25;
$l3 = 0;
$l4 = 0;
do {
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t43 = ($t42 !== 1);
if ($t43) { break 1; }
$l3 = 0;
$l4 = 0;
if (($addr = $l9 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t44;
if (($addr = $l15 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
$t46 = ($t45 !== 1);
if ($t46) { break 1; }
$l3 = 0;
$l4 = 0;
$t47 = __loadI64((($l15 + 40) & 0xFFFFFFFF));
$t48 = ($t47 !== 0);
if ($t48) { break 1; }
do {
if (($addr = $l15 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l21 = $t49;
$t50 = $l21;
if ($t50) { break 1; }
$l3 = 0;
$l4 = 0;
break 2;
} while (false);
$l3 = 0;
$l4 = 0;
if (($addr = $l15 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t53 = ($t51 !== $t52);
if ($t53) { break 1; }
$l3 = 0;
$l4 = 0;
$t54 = F152::run($l18);
$t55 = $t54 & 1;
if ($t55) { break 1; }
if (($addr = $l15 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t56;
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($l15, 1, $t57);
__storeI64($l9 + 24, 0);
__storeI64($l9 + 16, 0);
__storeI64($l9 + 8, 0);
$l3 = $l21;
} while (false);
__storeF64($l9 + 208, $l28);
$l28 = $l10 - $l23;
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t58;
__storeF64($l9 + 200, $l28 - $l10);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t59;
__storeF64($l9 + 192, $l14 + $l25);
$l23 = $l23 + $l24;
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 216, ($l10 + $l23) + $t60);
F145::run(($l9 + 320) & 0xFFFFFFFF, 1, ($l9 + 192) & 0xFFFFFFFF, $l5, $l20, $l4, $l3, ($l9 + 8) & 0xFFFFFFFF);
__storeF64($l9 + 184, $l23);
__storeF64($l9 + 176, $l27);
__storeF64($l9 + 168, $l28);
__storeF64($l9 + 160, $l25 + ($l14 + $l26));
$l5 = ($l0 + 3080) & 0xFFFFFFFF;
F146::run(($l9 + 320) & 0xFFFFFFFF, ($l9 + 160) & 0xFFFFFFFF, $l19, $l5);
do {
if (($addr = $l2 + 236) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t61 = \ord($__bloodpdfEngineM[$addr]);
$t62 = ($l16 | $t61) & 1;
if ($t62) { break 1; }
$t63 = F147::run(($l9 + 320) & 0xFFFFFFFF, $l5);
$l11 = $t63;
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t64;
$t65 = !(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t65) { break 3; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t66;
if (($addr = $l2 + 224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t67;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t69 = ($t68 !== 0);
if ($t69) { break 1; }
__storeI64($l9 + 472, 0);
__storeI64($l9 + 464, $l12);
__storeI32($l9 + 460, 0);
__storeI32($l9 + 456, $l3);
F148::run(($l9 + 456) & 0xFFFFFFFF, $l12, $l12, 2835302127);
if (($addr = $l9 + 456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t70;
if (($addr = $l9 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t71;
if (($addr = $l9 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t72);
__storeI64($l0 + 3088, $l12);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l3);
} while (false);
__storeI32((((($l3 + (__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF), $l4);
} while (false);
do {
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t73;
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t75 = (((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t74) === 0);
if ($t75) { break 1; }
$t76 = F147::run(($l9 + 320) & 0xFFFFFFFF, $l5);
$l11 = $t76;
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t77;
__storeI64($l9 + 152, $l12);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 144, $t78);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 136, $t79);
do {
do {
$t80 = ($l12 > 0);
if ($t80) { break 1; }
$t81 = ($l12 !== -5764607523034234880);
if ($t81) { break 2; }
} while (false);
F73::run(($l9 + 136) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t82;
$t83 = !(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t83) { break 4; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t84;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t86 = ($t85 !== 0);
if ($t86) { break 1; }
__storeI64($l9 + 472, 0);
__storeI64($l9 + 464, $l12);
__storeI32($l9 + 460, 0);
__storeI32($l9 + 456, $l3);
F148::run(($l9 + 456) & 0xFFFFFFFF, $l12, $l12, 2835302127);
if (($addr = $l9 + 456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t87;
if (($addr = $l9 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t88;
if (($addr = $l9 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t89);
__storeI64($l0 + 3088, $l12);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l3);
} while (false);
$l4 = ($l3 + (__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l3 = ($l4 + 264) & 0xFFFFFFFF;
do {
$t90 = __loadI64((($l4 + 280) & 0xFFFFFFFF));
$t91 = ($t90 < 1);
if ($t91) { break 1; }
F64::run($l3);
} while (false);
if (($addr = $l9 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t92);
if (($addr = $l9 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t93);
if (($addr = $l9 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t94);
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t96 = !(($l17 ^ \PHP_INT_MIN) < ($t95 ^ \PHP_INT_MIN));
if ($t96) { break 4; }
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t97 + ((($l17 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t98 = \ord($__bloodpdfEngineM[$addr]);
$t99 = ($t98 === 0);
if ($t99) { break 1; }
if (($addr = $l3 + 2984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t101 = ($t100 === 2294967296);
if ($t101) { break 1; }
$t102 = F147::run(($l9 + 320) & 0xFFFFFFFF, $l5);
$l11 = $t102;
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t103;
$t104 = !(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t104) { break 6; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t105;
if (($addr = $l3 + 2984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t106;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t108 = ($t107 !== 0);
if ($t108) { break 1; }
__storeI64($l9 + 472, 0);
__storeI64($l9 + 464, $l12);
__storeI32($l9 + 460, 0);
__storeI32($l9 + 456, $l5);
F148::run(($l9 + 456) & 0xFFFFFFFF, $l12, $l12, 2835302127);
if (($addr = $l9 + 456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t109;
if (($addr = $l9 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t110;
if (($addr = $l9 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t111);
__storeI64($l0 + 3088, $l12);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l5);
} while (false);
__storeI32((((($l5 + (__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF), $l4);
} while (false);
do {
$t112 = F154::run($l3);
$t113 = (($t112 & 1) === 0);
if ($t113) { break 1; }
if (($addr = $l9 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t114;
$l10 = 0.0;
$l23 = 0.0;
do {
if (($addr = $l9 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t116;
if (($addr = $l9 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = ($t115 - $l28) - $t117;
$t118 = (((int)(($l27 >= (0.0)))) === 0);
if ($t118) { break 1; }
$l23 = $l27;
$t119 = ($l27 != (0.0));
if ($t119) { break 1; }
$l23 = 0.0;
} while (false);
if (($addr = $l9 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t120;
if (($addr = $l9 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t121;
do {
if (($addr = $l9 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = ($t122 - $l14) - $t123;
$t124 = (((int)(($l25 >= (0.0)))) === 0);
if ($t124) { break 1; }
$l10 = $l25;
$t125 = ($l25 != (0.0));
if ($t125) { break 1; }
$l10 = 0.0;
} while (false);
$l14 = $l27 + $l14;
$l28 = $l24 + $l28;
$l21 = ($l0 + 3248) & 0xFFFFFFFF;
$t126 = F155::run($l3);
$l17 = $t126 & 1;
if (($addr = $l2 + 224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t127;
if (($addr = $l0 + 3256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t128;
if (($addr = $l3 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t129 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t129;
$l11 = 0;
$l5 = 0;
if (($addr = $l0 + 3248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t130;
$l3 = $l18;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t131 = ($l12 === $l11);
if ($t131) { break 2; }
do {
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t133 = ($t132 !== $l4);
if ($t133) { break 1; }
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t134;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t135;
$l27 = $l26;
do {
$t136 = ($l26 < $l28);
if ($t136) { break 1; }
$l27 = $l26;
$t137 = ($l28 != $l28);
if ($t137) { break 1; }
$l27 = $l28;
$t138 = ($l26 != $l28);
if ($t138) { break 1; }
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) | (\unpack('q', \pack('e', $l26))[1]))))[1];
} while (false);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t139;
$l24 = $l25;
do {
$t140 = ($l25 < $l14);
if ($t140) { break 1; }
$l24 = $l25;
$t141 = ($l14 != $l14);
if ($t141) { break 1; }
$l24 = $l14;
$t142 = ($l25 != $l14);
if ($t142) { break 1; }
$l24 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l25))[1]))))[1];
} while (false);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t143;
do {
$l26 = $l26 + $l29;
$l28 = $l28 + $l23;
$t144 = ($l26 > $l28);
if ($t144) { break 1; }
$t145 = ($l28 != $l28);
if ($t145) { break 1; }
do {
$t146 = ($l26 == $l28);
if ($t146) { break 1; }
$l26 = $l28;
break 2;
} while (false);
$l26 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l26))[1]))))[1];
} while (false);
do {
$l28 = $l25 + $l30;
$l14 = $l14 + $l10;
$t147 = ($l28 > $l14);
if ($t147) { break 1; }
$t148 = ($l14 != $l14);
if ($t148) { break 1; }
do {
$t149 = ($l28 == $l14);
if ($t149) { break 1; }
$l28 = $l14;
break 2;
} while (false);
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
} while (false);
$t150 = !(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t150) { break 11; }
do {
if (($addr = $l0 + 3264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t152 = ($t151 !== 0);
if ($t152) { break 1; }
__storeI64($l9 + 472, 0);
__storeI64($l9 + 464, $l12);
__storeI32($l9 + 460, 0);
__storeI32($l9 + 456, $l18);
F156::run(($l9 + 456) & 0xFFFFFFFF, $l12, $l12);
if (($addr = $l9 + 456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t153;
if (($addr = $l9 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t154;
if (($addr = $l9 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3264, $t155);
__storeI64($l0 + 3256, $l11);
__storeI32($l0 + 3252, 0);
__storeI32($l0 + 3248, $l18);
} while (false);
$l10 = $l28 - $l24;
$l23 = $l26 - $l27;
$l3 = ($l18 + ((($l5 * 48) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI32($l3, $l4);
break 4;
} while (false);
$l3 = ($l3 + 48) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
continue 1;
}
} while (false);
$t156 = F74::run($l21, 48, 2835302127);
$l3 = $t156;
__storeI32($l3, $l4);
$l27 = $l28;
$l24 = $l14;
} while (false);
__storeI328($l3 + 41, $l17);
__storeI328($l3 + 40, $l15);
__storeF64($l3 + 32, $l10);
__storeF64($l3 + 24, $l23);
__storeF64($l3 + 16, $l24);
__storeF64($l3 + 8, $l27);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 32) & 0xFFFFFFFF, ($l9 + 320) & 0xFFFFFFFF, 104);
F64::run(($l2 + 72) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, $l2, 0, 240);
F113::run((($l7 === 0)) ? $l8 : (((($l6 + (__mul32((($l7 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF), ($l9 + 32) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l9 + 480) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1417651063, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1417651063, 230);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1417651063, 249);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1417651063, 260);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1417651063, 284);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1417651063, 399);
throw new \RuntimeException('wasm trap: unreachable');
}
}
