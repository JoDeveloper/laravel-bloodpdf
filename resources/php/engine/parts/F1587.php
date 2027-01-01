<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1587 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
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
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l9 = ($__bloodpdfEngineG0 - 2752) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
F1851::run(($l9 + 2640) & 0xFFFFFFFF, $l3);
F1851::run(($l9 + 2624) & 0xFFFFFFFF, $l4);
F1851::run(($l9 + 2608) & 0xFFFFFFFF, $l5);
F1851::run(($l9 + 2592) & 0xFFFFFFFF, $l6);
do {
do {
do {
$t0 = F1852::run(($l9 + 2640) & 0xFFFFFFFF, ($l9 + 2624) & 0xFFFFFFFF, ($l9 + 2608) & 0xFFFFFFFF, ($l9 + 2592) & 0xFFFFFFFF);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
if (($addr = $l9 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t2;
do {
$t3 = F1419::run($l2);
$l3 = $t3;
$t4 = $l3 & 1;
if ($t4) { break 1; }
do {
if (($addr = $l9 + 2652) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t5;
$t6 = ($l4 === 2);
if ($t6) { break 1; }
$t7 = ($l4 !== 5);
if ($t7) { break 2; }
$t8 = (((int)(($l10 >= (1.5)))) === 0);
if ($t8) { break 2; }
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t9;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t10;
F1550::run(($l9 + 2528) & 0xFFFFFFFF, $l2, $l11, $l12);
do {
do {
$t11 = ($l4 !== 2);
if ($t11) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t12;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t13;
$l15 = 0.0;
$l16 = 0.0;
do {
$l17 = $l10 + $l10;
$l18 = $l11 - $l17;
$t14 = (((int)(($l18 >= (0.0)))) === 0);
if ($t14) { break 1; }
$l16 = $l18;
$t15 = ($l18 != (0.0));
if ($t15) { break 1; }
$l16 = 0.0;
} while (false);
$l18 = $l10 + $l13;
$l19 = $l10 + $l14;
do {
$l17 = $l12 - $l17;
$t16 = (((int)(($l17 >= (0.0)))) === 0);
if ($t16) { break 1; }
$l15 = $l17;
$t17 = ($l17 != (0.0));
if ($t17) { break 1; }
$l15 = 0.0;
} while (false);
__storeF64($l9 + 2520, $l15);
__storeF64($l9 + 2512, $l16);
__storeF64($l9 + 2504, $l18);
__storeF64($l9 + 2496, $l19);
F1401::run(($l9 + 2432) & 0xFFFFFFFF, ($l9 + 2528) & 0xFFFFFFFF, $l10);
F1550::run(($l9 + 2368) & 0xFFFFFFFF, ($l9 + 2432) & 0xFFFFFFFF, $l16, $l15);
if (($addr = $l9 + 2368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t26 = (((int)((((((\abs(($t18 - $t19))) + (\abs(($t20 - $t21)))) + (\abs(($t22 - $t23)))) + (\abs(($t24 - $t25)))) < (0.001)))) === 0);
if ($t26) { break 2; }
$t27 = (((int)(($l16 > (0.0)))) === 0);
if ($t27) { break 2; }
$t28 = (((int)(($l15 > (0.0)))) === 0);
if ($t28) { break 2; }
if (($addr = $l9 + 2528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t30 = __loadF32($l9 + 2560);
$t31 = F1964::run($t29, $t30, $l10);
$t32 = (($t31 & 1) === 0);
if ($t32) { break 2; }
if (($addr = $l9 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t34 = __loadF32($l9 + 2564);
$t35 = F1964::run($t33, $t34, $l10);
$t36 = (($t35 & 1) === 0);
if ($t36) { break 2; }
if (($addr = $l9 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t38 = __loadF32($l9 + 2568);
$t39 = F1964::run($t37, $t38, $l10);
$t40 = (($t39 & 1) === 0);
if ($t40) { break 2; }
if (($addr = $l9 + 2552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t42 = __loadF32($l9 + 2572);
$t43 = F1964::run($t41, $t42, $l10);
$t44 = (($t43 & 1) === 0);
if ($t44) { break 2; }
__storeF64($l9 + 952, $l12 - $l10);
__storeF64($l9 + 944, $l11 - $l10);
$l11 = $l10 * (0.5);
__storeF64($l9 + 936, $l11 + $l13);
__storeF64($l9 + 928, $l11 + $l14);
F1401::run(($l9 + 864) & 0xFFFFFFFF, ($l9 + 2528) & 0xFFFFFFFF, $l11);
if (($addr = $l9 + 2648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1834::run($l0, ($l9 + 928) & 0xFFFFFFFF, ($l9 + 864) & 0xFFFFFFFF, $t45, $l10, 2);
break 6;
} while (false);
$l18 = 1.0;
do {
$l16 = \floor((__fdiv(((\floor((($l10 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0))));
$t46 = ($l16 < (1.0));
if ($t46) { break 1; }
$t47 = ($l16 != $l16);
if ($t47) { break 1; }
$l18 = $l16;
$t48 = ($l16 != (1.0));
if ($t48) { break 1; }
$l18 = 1.0;
} while (false);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t49;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t50;
$l14 = 0.0;
$l17 = 0.0;
do {
$l16 = $l18 * (0.75);
$l18 = $l16 + $l16;
$l19 = $l11 - $l18;
$t51 = (((int)(($l19 >= (0.0)))) === 0);
if ($t51) { break 1; }
$l17 = $l19;
$t52 = ($l19 != (0.0));
if ($t52) { break 1; }
$l17 = 0.0;
} while (false);
$l19 = $l16 + $l15;
$l20 = $l13 + $l16;
do {
$l18 = $l12 - $l18;
$t53 = (((int)(($l18 >= (0.0)))) === 0);
if ($t53) { break 1; }
$l14 = $l18;
$t54 = ($l18 != (0.0));
if ($t54) { break 1; }
$l14 = 0.0;
} while (false);
__storeF64($l9 + 2360, $l14);
__storeF64($l9 + 2352, $l17);
__storeF64($l9 + 2344, $l19);
__storeF64($l9 + 2336, $l20);
F1401::run(($l9 + 800) & 0xFFFFFFFF, ($l9 + 2528) & 0xFFFFFFFF, $l16);
F1550::run(($l9 + 736) & 0xFFFFFFFF, ($l9 + 800) & 0xFFFFFFFF, $l17, $l14);
$l2 = ($l9 + 2648) & 0xFFFFFFFF;
F1854::run($l0, $l1, ($l9 + 2528) & 0xFFFFFFFF, ($l9 + 2336) & 0xFFFFFFFF, ($l9 + 736) & 0xFFFFFFFF, $l2);
$l14 = 0.0;
$l17 = 0.0;
do {
$l16 = $l10 - $l16;
$l18 = $l16 + $l16;
$l19 = $l11 - $l18;
$t55 = (((int)(($l19 >= (0.0)))) === 0);
if ($t55) { break 1; }
$l17 = $l19;
$t56 = ($l19 != (0.0));
if ($t56) { break 1; }
$l17 = 0.0;
} while (false);
$l19 = $l15 + $l16;
$l20 = $l13 + $l16;
do {
$l18 = $l12 - $l18;
$t57 = (((int)(($l18 >= (0.0)))) === 0);
if ($t57) { break 1; }
$l14 = $l18;
$t58 = ($l18 != (0.0));
if ($t58) { break 1; }
$l14 = 0.0;
} while (false);
__storeF64($l9 + 2328, $l14);
__storeF64($l9 + 2320, $l17);
__storeF64($l9 + 2312, $l19);
__storeF64($l9 + 2304, $l20);
$l18 = 0.0;
$l19 = 0.0;
do {
$l20 = $l10 + $l10;
$l11 = $l11 - $l20;
$t59 = (((int)(($l11 >= (0.0)))) === 0);
if ($t59) { break 1; }
$l19 = $l11;
$t60 = ($l11 != (0.0));
if ($t60) { break 1; }
$l19 = 0.0;
} while (false);
$l11 = $l10 + $l15;
$l15 = $l10 + $l13;
do {
$l12 = $l12 - $l20;
$t61 = (((int)(($l12 >= (0.0)))) === 0);
if ($t61) { break 1; }
$l18 = $l12;
$t62 = ($l12 != (0.0));
if ($t62) { break 1; }
$l18 = 0.0;
} while (false);
__storeF64($l9 + 2296, $l18);
__storeF64($l9 + 2288, $l19);
__storeF64($l9 + 2280, $l11);
__storeF64($l9 + 2272, $l15);
F1401::run(($l9 + 672) & 0xFFFFFFFF, ($l9 + 2528) & 0xFFFFFFFF, $l16);
F1550::run(($l9 + 544) & 0xFFFFFFFF, ($l9 + 672) & 0xFFFFFFFF, $l17, $l14);
F1401::run(($l9 + 608) & 0xFFFFFFFF, ($l9 + 2528) & 0xFFFFFFFF, $l10);
F1550::run(($l9 + 480) & 0xFFFFFFFF, ($l9 + 608) & 0xFFFFFFFF, $l19, $l18);
F1854::run($l0, ($l9 + 2304) & 0xFFFFFFFF, ($l9 + 544) & 0xFFFFFFFF, ($l9 + 2272) & 0xFFFFFFFF, ($l9 + 480) & 0xFFFFFFFF, $l2);
break 5;
} while (false);
F1854::run($l0, $l1, ($l9 + 2528) & 0xFFFFFFFF, ($l9 + 2496) & 0xFFFFFFFF, ($l9 + 2368) & 0xFFFFFFFF, ($l9 + 2648) & 0xFFFFFFFF);
break 4;
} while (false);
$t63 = ((($l7 & $l3) & 1) === 0);
if ($t63) { break 2; }
if (($addr = $l9 + 2652) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t64 = \ord($__bloodpdfEngineM[$addr]);
$t65 = (($t64 & 255) !== 2);
if ($t65) { break 2; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t66;
$l11 = $l10 + $l10;
$t67 = (((int)(($l12 > $l11))) === 0);
if ($t67) { break 2; }
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t68;
$t69 = (((int)(($l15 > $l11))) === 0);
if ($t69) { break 2; }
__storeI328($l9 + 1976, 0);
__storeI328($l9 + 2056, 0);
__storeI328($l9 + 1656, 0);
__storeI328($l9 + 2136, 0);
__storeI328($l9 + 1816, 0);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t70;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t71;
$l1 = ($l9 + 2176) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, $l1, 0, 48);
__storeI32($l9 + 2263, 0);
__storeI64($l9 + 2256, 0);
__storeI3216($l9 + 2267, 0);
__storeI64($l9 + 2224, 4607182418800017408);
__storeI328($l9 + 2269, 0);
__storeI64($l9 + 2248, 4607182418800017408);
__storeI64($l9 + 2240, 4607182418800017408);
__storeI64($l9 + 2232, 0);
$l12 = $l12 + $l11;
$l15 = $l15 + $l16;
F1299::run($l1, $l11, $l16, $l12, $l15);
F1299::run($l1, $l10 + $l11, $l10 + $l16, $l12 - $l10, $l15 - $l10);
__storeI328($l9 + 2266, 1);
__storeI328($l9 + 2256, 1);
if (($addr = $l9 + 2648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l9 + 2257, $t72);
F1414::run($l0, ($l9 + 1656) & 0xFFFFFFFF);
break 3;
} while (false);
if (($addr = $l9 + 2592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2604) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t74 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t74;
$l10 = (($l3 < 2)) ? (0.0) : $t73;
if (($addr = $l9 + 2608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2620) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t76 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t76;
$l12 = (($l4 < 2)) ? (0.0) : $t75;
if (($addr = $l9 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2636) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t78 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t78;
$l11 = (($l5 < 2)) ? (0.0) : $t77;
do {
if (($addr = $l9 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2652) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t80 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t80;
$l16 = (($l6 < 2)) ? (0.0) : $t79;
$t81 = (((int)(($l16 <= (0.0)))) === 0);
if ($t81) { break 1; }
$t82 = (((int)(($l11 <= (0.0)))) === 0);
if ($t82) { break 1; }
$t83 = (((int)(($l12 <= (0.0)))) === 0);
if ($t83) { break 1; }
$t84 = ($l10 <= (0.0));
if ($t84) { break 3; }
} while (false);
do {
$t85 = F1419::run($l2);
$t86 = $t85 & 1;
if ($t86) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t87;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t88;
F1550::run(($l9 + 1592) & 0xFFFFFFFF, $l2, $l19, $l18);
$l17 = 0.0;
$l14 = 0.0;
do {
$l15 = ($l19 - $l10) - $l11;
$t89 = (((int)(($l15 >= (0.0)))) === 0);
if ($t89) { break 1; }
$l14 = $l15;
$t90 = ($l15 != (0.0));
if ($t90) { break 1; }
$l14 = 0.0;
} while (false);
do {
$l15 = ($l18 - $l16) - $l12;
$t91 = (((int)(($l15 >= (0.0)))) === 0);
if ($t91) { break 1; }
$l17 = $l15;
$t92 = ($l15 != (0.0));
if ($t92) { break 1; }
$l17 = 0.0;
} while (false);
__storeF64($l9 + 1584, $l17);
__storeF64($l9 + 1576, $l14);
__storeF64($l9 + 368, $l12);
__storeF64($l9 + 360, $l11);
__storeF64($l9 + 352, $l16);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t93;
__storeF64($l9 + 1568, $l16 + $l15);
__storeF64($l9 + 376, $l10);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t94;
__storeF64($l9 + 1560, $l10 + $l13);
F1402::run(($l9 + 288) & 0xFFFFFFFF, ($l9 + 1592) & 0xFFFFFFFF, ($l9 + 352) & 0xFFFFFFFF);
F1550::run(($l9 + 1496) & 0xFFFFFFFF, ($l9 + 288) & 0xFFFFFFFF, $l14, $l17);
if (($addr = $l9 + 1616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t95;
if (($addr = $l9 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t96;
do {
$t97 = (((int)(($l16 <= (0.0)))) === 0);
if ($t97) { break 1; }
$t98 = (((int)(($l10 > (0.0)))) === 0);
if ($t98) { break 1; }
$t99 = (((int)(($l11 <= (0.0)))) === 0);
if ($t99) { break 1; }
$t100 = (((int)(($l12 <= (0.0)))) === 0);
if ($t100) { break 1; }
$t101 = (((int)(($l20 <= (0.0)))) === 0);
if ($t101) { break 1; }
$t102 = (((int)(($l21 <= (0.0)))) === 0);
if ($t102) { break 1; }
$t103 = ($l3 !== 2);
if ($t103) { break 1; }
if (($addr = $l9 + 2603) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t104 = \ord($__bloodpdfEngineM[$addr]);
$t105 = (($t104 & 255) === 0);
if ($t105) { break 1; }
F974::run($l0, $l1, ($l9 + 1592) & 0xFFFFFFFF);
__storeF64($l9 + 280, $l18);
__storeF64($l9 + 272, $l10);
__storeF64($l9 + 264, $l15);
__storeF64($l9 + 256, $l13);
if (($addr = $l9 + 2600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1853::run($l0, ($l9 + 256) & 0xFFFFFFFF, $t106);
F1409::run($l0);
break 4;
} while (false);
__storeI64($l9 + 1488, 0);
__storeI64($l9 + 1480, 0);
__storeI64($l9 + 1472, 0);
do {
do {
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t107 = \ord($__bloodpdfEngineM[$addr]);
$t108 = ($t107 === 0);
if ($t108) { break 1; }
$l22 = $l19 + $l13;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t109;
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t110;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $l24 + $t111;
if (($addr = $l8 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t112;
do {
$t113 = ($l13 < ($l24 + (-0.001)));
if ($t113) { break 1; }
$t114 = ($l15 < ($l23 + (-0.001)));
if ($t114) { break 1; }
$t115 = ($l22 > ($l25 + (0.001)));
if ($t115) { break 1; }
$t116 = (((int)((($l18 + $l15) > (($l23 + $l26) + (0.001))))) === 0);
if ($t116) { break 2; }
} while (false);
$l27 = $l13;
do {
$t117 = ($l13 > $l24);
if ($t117) { break 1; }
$l27 = $l13;
$t118 = ($l24 != $l24);
if ($t118) { break 1; }
do {
$t119 = ($l13 == $l24);
if ($t119) { break 1; }
$l27 = $l24;
break 2;
} while (false);
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l24))[1]) & (\unpack('q', \pack('e', $l13))[1]))))[1];
} while (false);
$l24 = $l15;
do {
$t120 = ($l15 > $l23);
if ($t120) { break 1; }
$l24 = $l15;
$t121 = ($l23 != $l23);
if ($t121) { break 1; }
$l24 = $l23;
$t122 = ($l15 != $l23);
if ($t122) { break 1; }
$l24 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
} while (false);
do {
$t123 = ($l22 < $l25);
if ($t123) { break 1; }
$t124 = ($l25 != $l25);
if ($t124) { break 1; }
do {
$t125 = ($l22 == $l25);
if ($t125) { break 1; }
$l22 = $l25;
break 2;
} while (false);
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) | (\unpack('q', \pack('e', $l22))[1]))))[1];
} while (false);
do {
$l25 = $l18 + $l15;
$l23 = $l23 + $l26;
$t126 = ($l25 < $l23);
if ($t126) { break 1; }
$t127 = ($l23 != $l23);
if ($t127) { break 1; }
do {
$t128 = ($l25 == $l23);
if ($t128) { break 1; }
$l25 = $l23;
break 2;
} while (false);
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) | (\unpack('q', \pack('e', $l25))[1]))))[1];
} while (false);
$t129 = (((int)(($l22 > $l27))) === 0);
if ($t129) { break 1; }
$t130 = (((int)(($l25 > $l24))) === 0);
if ($t130) { break 1; }
F1300::run(($l9 + 1472) & 0xFFFFFFFF, $l22, $l24);
F1301::run(($l9 + 1472) & 0xFFFFFFFF, $l27, $l24);
F1301::run(($l9 + 1472) & 0xFFFFFFFF, $l27, $l25);
F1301::run(($l9 + 1472) & 0xFFFFFFFF, $l22, $l25);
F1302::run(($l9 + 1472) & 0xFFFFFFFF);
break 2;
} while (false);
F1848::run(($l9 + 1472) & 0xFFFFFFFF, $l1, ($l9 + 1592) & 0xFFFFFFFF);
} while (false);
do {
$t131 = (((int)(($l14 > (0.0)))) === 0);
if ($t131) { break 1; }
$t132 = (((int)(($l17 > (0.0)))) === 0);
if ($t132) { break 1; }
F1848::run(($l9 + 1472) & 0xFFFFFFFF, ($l9 + 1560) & 0xFFFFFFFF, ($l9 + 1496) & 0xFFFFFFFF);
} while (false);
F974::run($l0, $l1, ($l9 + 1592) & 0xFFFFFFFF);
F1965::run($l0, ($l9 + 1472) & 0xFFFFFFFF, 1);
$t133 = __loadF32($l9 + 1624);
$l28 = $t133;
$l23 = (($l28 >= (0.0))) ? $l28 : $l20;
if (($addr = $l9 + 1600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t134;
$t135 = F1966::run($l10, $l11, $l22, $l20, $l19, $l14);
$t136 = __loadF32($l9 + 1636);
$l28 = $t136;
$l25 = (($l28 >= (0.0))) ? $l28 : $l21;
$t137 = F1966::run($l16, $l12, $l25, $l23, $l18, $l17);
F1967::run(($l9 + 48) & 0xFFFFFFFF, $l10, $l16, $l20, $l23, $t135, $t137);
$t138 = __loadF32($l9 + 1628);
$l28 = $t138;
$l24 = (($l28 >= (0.0))) ? $l28 : $l22;
if (($addr = $l9 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t139;
$t140 = F1966::run($l11, $l10, $l20, $l22, $l19, $l14);
$t141 = __loadF32($l9 + 1632);
$l28 = $t141;
if (($addr = $l9 + 1608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t142;
$l27 = (($l28 >= (0.0))) ? $l28 : $l20;
$t143 = F1966::run($l16, $l12, $l27, $l24, $l18, $l17);
F1967::run(($l9 + 32) & 0xFFFFFFFF, $l11, $l16, $l22, $l24, $t140, $t143);
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t144;
if (($addr = $l9 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t145;
$t146 = F1966::run($l11, $l10, $l21, $l20, $l19, $l14);
$t147 = F1966::run($l12, $l16, $l24, $l27, $l18, $l17);
F1967::run(($l9 + 16) & 0xFFFFFFFF, $l11, $l12, $l20, $l27, $t146, $t147);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t148;
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t149;
$t150 = F1966::run($l10, $l11, $l20, $l21, $l19, $l14);
$t151 = F1966::run($l12, $l16, $l23, $l25, $l18, $l17);
F1967::run($l9, $l10, $l12, $l21, $l25, $t150, $t151);
if (($addr = $l9 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $l15 + $t152;
__storeF64($l9 + 1464, $l17);
$l20 = $l13 + $l26;
__storeF64($l9 + 1456, $l20);
$l21 = $l15 + $l29;
__storeF64($l9 + 1448, $l21);
$l14 = $l19 + $l13;
$l19 = $l14 - $l22;
__storeF64($l9 + 1440, $l19);
__storeF64($l9 + 1432, $l15);
__storeF64($l9 + 1424, $l14);
__storeF64($l9 + 1416, $l15);
__storeF64($l9 + 1408, $l13);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t153;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t154;
$l16 = ($l16 * (0.5)) + $l15;
F1968::run($l0, ($l9 + 2640) & 0xFFFFFFFF, ($l9 + 1408) & 0xFFFFFFFF, $l1, ($l9 + 1592) & 0xFFFFFFFF, $l13, $l16, $l14, $l16);
$l16 = $l18 + $l15;
$l18 = $l16 - $l22;
__storeF64($l9 + 1400, $l18);
$l23 = $l13 + $l23;
__storeF64($l9 + 1392, $l23);
$l22 = $l16 - $l27;
__storeF64($l9 + 1384, $l22);
$l24 = $l14 - $l24;
__storeF64($l9 + 1376, $l24);
__storeF64($l9 + 1368, $l16);
__storeF64($l9 + 1360, $l14);
__storeF64($l9 + 1352, $l16);
__storeF64($l9 + 1344, $l13);
$l12 = $l16 - ($l12 * (0.5));
F1968::run($l0, ($l9 + 2608) & 0xFFFFFFFF, ($l9 + 1344) & 0xFFFFFFFF, $l1, ($l9 + 1592) & 0xFFFFFFFF, $l13, $l12, $l14, $l12);
__storeF64($l9 + 1336, $l16);
__storeF64($l9 + 1328, $l13);
__storeF64($l9 + 1320, $l18);
__storeF64($l9 + 1312, $l23);
__storeF64($l9 + 1304, $l17);
__storeF64($l9 + 1296, $l20);
__storeF64($l9 + 1288, $l15);
__storeF64($l9 + 1280, $l13);
$l10 = ($l10 * (0.5)) + $l13;
F1968::run($l0, ($l9 + 2592) & 0xFFFFFFFF, ($l9 + 1280) & 0xFFFFFFFF, $l1, ($l9 + 1592) & 0xFFFFFFFF, $l10, $l15, $l10, $l16);
__storeF64($l9 + 1272, $l16);
__storeF64($l9 + 1264, $l14);
__storeF64($l9 + 1256, $l22);
__storeF64($l9 + 1248, $l24);
__storeF64($l9 + 1240, $l21);
__storeF64($l9 + 1232, $l19);
__storeF64($l9 + 1224, $l15);
__storeF64($l9 + 1216, $l14);
$l10 = $l14 - ($l11 * (0.5));
F1968::run($l0, ($l9 + 2624) & 0xFFFFFFFF, ($l9 + 1216) & 0xFFFFFFFF, $l1, ($l9 + 1592) & 0xFFFFFFFF, $l10, $l15, $l10, $l16);
F1409::run($l0);
break 3;
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t155;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t156;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t157;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t158;
__storeF64($l9 + 2656, $l16);
if (($addr = $l9 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2664, $t159);
if (($addr = $l9 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2672, $t160);
__storeF64($l9 + 2680, $l11);
if (($addr = $l9 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2688, $t161);
if (($addr = $l9 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2696, $t162);
__storeF64($l9 + 2704, $l12);
if (($addr = $l9 + 2608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2712, $t163);
if (($addr = $l9 + 2616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2720, $t164);
__storeF64($l9 + 2728, $l10);
if (($addr = $l9 + 2592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2736, $t165);
if (($addr = $l9 + 2600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2744, $t166);
$l17 = $l15 + $l18;
$l14 = $l13 + $l19;
$l7 = ($l9 + 2632) & 0xFFFFFFFF;
$l8 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l2 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l7 + (__mul32((($l30 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t167 = ($l30 === 4);
if ($t167) { break 2; }
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t169 = ($t168 <= (0.0));
if ($t169) { continue 1; }
break;
}
if (($addr = $l1 + 20) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t170 = \ord($__bloodpdfEngineM[$addr]);
$t171 = ($t170 !== 2);
if ($t171) { break 3; }
if (($addr = $l1 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t172;
$l34 = $l1 >> (24 & 31);
$t173 = ($l34 === 0);
if ($t173) { break 3; }
$l35 = $l1 >> (16 & 31);
$l36 = $l1 >> (8 & 31);
do {
$t174 = $l2 & 1;
if ($t174) { break 1; }
$l2 = 1;
$l8 = $l1;
$l31 = $l36;
$l32 = $l35;
$l33 = $l34;
continue 3;
} while (false);
$t175 = (($l8 & 255) !== ($l1 & 255));
if ($t175) { break 3; }
$t176 = (($l31 & 255) !== ($l36 & 255));
if ($t176) { break 3; }
$t177 = (($l32 & 255) !== ($l35 & 255));
if ($t177) { break 3; }
$l2 = 1;
$t178 = (($l33 & 255) === $l34);
if ($t178) { continue 2; }
break 3;
} while (false);
break;
}
$l30 = ($l2 & 1) ? ((((((($l33 & 255) << (24 & 63)) | (($l32 & 255) << (16 & 63))) | (($l31 & 255) << (8 & 63))) | ($l8 & 255)) << (8 & 63)) | 1) : 0;
$t179 = (($l30 & 1) === 0);
if ($t179) { break 1; }
$l37 = (($l30 >> 32) & 4294967295);
$l1 = ($l37 & 0xFFFFFFFF);
$l2 = (((($l30 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
do {
$t180 = (((int)(($l16 > (0.0)))) === 0);
if ($t180) { break 1; }
$t181 = (((int)(($l19 > (0.0)))) === 0);
if ($t181) { break 1; }
$l20 = $l16;
do {
$t182 = ($l16 < $l18);
if ($t182) { break 1; }
$l20 = $l16;
$t183 = ($l18 != $l18);
if ($t183) { break 1; }
$l20 = $l18;
$t184 = ($l16 != $l18);
if ($t184) { break 1; }
$l20 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
} while (false);
__storeF64($l9 + 248, $l20);
__storeF64($l9 + 240, $l19);
__storeF64($l9 + 232, $l15);
__storeF64($l9 + 224, $l13);
F1853::run($l0, ($l9 + 224) & 0xFFFFFFFF, (($l1 << (24 & 31)) & 0xFFFFFFFF) | ($l2 & 16777215));
} while (false);
do {
$t185 = (((int)(($l12 > (0.0)))) === 0);
if ($t185) { break 1; }
$l20 = 0.0;
$t186 = (((int)(($l19 > (0.0)))) === 0);
if ($t186) { break 1; }
do {
$l21 = $l18 - $l16;
$t187 = (((int)(($l21 >= (0.0)))) === 0);
if ($t187) { break 1; }
$l20 = $l21;
$t188 = ($l21 != (0.0));
if ($t188) { break 1; }
$l20 = 0.0;
} while (false);
$l21 = $l12;
do {
$t189 = ($l12 < $l20);
if ($t189) { break 1; }
do {
$t190 = ($l12 == $l20);
if ($t190) { break 1; }
$l21 = $l20;
break 2;
} while (false);
$l21 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) | (\unpack('q', \pack('e', $l12))[1]))))[1];
} while (false);
$t191 = (((int)(($l21 > (0.0)))) === 0);
if ($t191) { break 1; }
__storeF64($l9 + 208, $l19);
__storeF64($l9 + 192, $l13);
__storeF64($l9 + 216, $l21);
__storeF64($l9 + 200, $l17 - $l21);
F1853::run($l0, ($l9 + 192) & 0xFFFFFFFF, (($l1 << (24 & 31)) & 0xFFFFFFFF) | ($l2 & 16777215));
} while (false);
do {
$l3 = (int)(($l37 === 255));
$t192 = $l3;
if ($t192) { break 1; }
$l18 = ($l18 - $l16) - $l12;
$t193 = (((int)(($l18 > (0.0)))) === 0);
if ($t193) { break 4; }
} while (false);
$l16 = ($l3) ? $l15 : ($l16 + $l15);
$l3 = (int)(($l18 > (0.0)));
do {
$t194 = (((int)(($l10 > (0.0)))) === 0);
if ($t194) { break 1; }
$t195 = (((int)(($l18 > (0.0)))) === 0);
if ($t195) { break 1; }
$l12 = $l10;
do {
$t196 = ($l10 < $l19);
if ($t196) { break 1; }
$l12 = $l10;
$t197 = ($l19 != $l19);
if ($t197) { break 1; }
$l12 = $l19;
$t198 = ($l10 != $l19);
if ($t198) { break 1; }
$l12 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) | (\unpack('q', \pack('e', $l10))[1]))))[1];
} while (false);
__storeF64($l9 + 184, $l18);
__storeF64($l9 + 176, $l12);
__storeF64($l9 + 168, $l16);
__storeF64($l9 + 160, $l13);
F1853::run($l0, ($l9 + 160) & 0xFFFFFFFF, (($l1 << (24 & 31)) & 0xFFFFFFFF) | ($l2 & 16777215));
$l3 = 1;
} while (false);
$t199 = (((int)(($l11 > (0.0)))) === 0);
if ($t199) { break 3; }
$t200 = ($l3 === 0);
if ($t200) { break 3; }
$l12 = 0.0;
do {
$l10 = $l19 - $l10;
$t201 = (((int)(($l10 >= (0.0)))) === 0);
if ($t201) { break 1; }
$l12 = $l10;
$t202 = ($l10 != (0.0));
if ($t202) { break 1; }
$l12 = 0.0;
} while (false);
do {
$t203 = ($l11 < $l12);
if ($t203) { break 1; }
do {
$t204 = ($l11 == $l12);
if ($t204) { break 1; }
$l11 = $l12;
break 2;
} while (false);
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l12))[1]) | (\unpack('q', \pack('e', $l11))[1]))))[1];
} while (false);
$t205 = (((int)(($l11 > (0.0)))) === 0);
if ($t205) { break 3; }
__storeF64($l9 + 152, $l18);
__storeF64($l9 + 136, $l16);
__storeF64($l9 + 144, $l11);
__storeF64($l9 + 128, $l14 - $l11);
F1853::run($l0, ($l9 + 128) & 0xFFFFFFFF, (($l1 << (24 & 31)) & 0xFFFFFFFF) | ($l2 & 16777215));
break 3;
} while (false);
$l1 = 1;
do {
$t206 = ($l10 <= (0.0));
if ($t206) { break 1; }
if (($addr = $l9 + 2603) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t207 = \ord($__bloodpdfEngineM[$addr]);
$l1 = ((int)(($l3 === 2))) & ((int)(($t207 === 255)));
} while (false);
do {
$t208 = ($l11 <= (0.0));
if ($t208) { break 1; }
if (($addr = $l9 + 2635) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t209 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $l1 & (((int)(($l5 === 2))) & ((int)(($t209 === 255))));
} while (false);
do {
do {
$t210 = (((int)(($l16 > (0.0)))) === 0);
if ($t210) { break 1; }
if (($addr = $l9 + 2651) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t211 = \ord($__bloodpdfEngineM[$addr]);
$t212 = (($l1 & (((int)(($l6 === 2))) & ((int)(($t211 === 255))))) !== 1);
if ($t212) { break 1; }
$l20 = $l16;
do {
$t213 = ($l16 < $l18);
if ($t213) { break 1; }
$l20 = $l16;
$t214 = ($l18 != $l18);
if ($t214) { break 1; }
$l20 = $l18;
$t215 = ($l16 != $l18);
if ($t215) { break 1; }
$l20 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
} while (false);
__storeF64($l9 + 120, $l20);
__storeF64($l9 + 112, $l19);
__storeF64($l9 + 104, $l15);
__storeF64($l9 + 96, $l13);
if (($addr = $l9 + 2648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1853::run($l0, ($l9 + 96) & 0xFFFFFFFF, $t216);
break 2;
} while (false);
__storeF64($l9 + 1176, $l15);
__storeF64($l9 + 1168, $l14);
__storeF64($l9 + 1160, $l15);
__storeF64($l9 + 1152, $l13);
$l20 = $l16 + $l15;
__storeF64($l9 + 1208, $l20);
__storeF64($l9 + 1200, $l10 + $l13);
__storeF64($l9 + 1192, $l20);
__storeF64($l9 + 1184, $l14 - $l11);
$l20 = ($l16 * (0.5)) + $l15;
F1969::run($l0, ($l9 + 2640) & 0xFFFFFFFF, ($l9 + 1152) & 0xFFFFFFFF, $l13, $l20, $l14, $l20, 1);
} while (false);
do {
do {
$t217 = (((int)(($l12 > (0.0)))) === 0);
if ($t217) { break 1; }
if (($addr = $l9 + 2619) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t218 = \ord($__bloodpdfEngineM[$addr]);
$t219 = (($l1 & (((int)(($l4 === 2))) & ((int)(($t218 === 255))))) !== 1);
if ($t219) { break 1; }
$l20 = 0.0;
do {
$l18 = $l18 - $l16;
$t220 = (((int)(($l18 >= (0.0)))) === 0);
if ($t220) { break 1; }
$l20 = $l18;
$t221 = ($l18 != (0.0));
if ($t221) { break 1; }
$l20 = 0.0;
} while (false);
$l18 = $l12;
do {
$t222 = ($l12 < $l20);
if ($t222) { break 1; }
do {
$t223 = ($l12 == $l20);
if ($t223) { break 1; }
$l18 = $l20;
break 2;
} while (false);
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) | (\unpack('q', \pack('e', $l12))[1]))))[1];
} while (false);
$t224 = (((int)(($l18 > (0.0)))) === 0);
if ($t224) { break 2; }
__storeF64($l9 + 80, $l19);
__storeF64($l9 + 64, $l13);
__storeF64($l9 + 88, $l18);
__storeF64($l9 + 72, $l17 - $l18);
if (($addr = $l9 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1853::run($l0, ($l9 + 64) & 0xFFFFFFFF, $t225);
break 2;
} while (false);
__storeF64($l9 + 1112, $l17);
__storeF64($l9 + 1104, $l14);
__storeF64($l9 + 1096, $l17);
__storeF64($l9 + 1088, $l13);
$l18 = $l17 - $l12;
__storeF64($l9 + 1144, $l18);
__storeF64($l9 + 1136, $l10 + $l13);
__storeF64($l9 + 1128, $l18);
__storeF64($l9 + 1120, $l14 - $l11);
$l18 = $l17 + ($l12 * (-0.5));
F1969::run($l0, ($l9 + 2608) & 0xFFFFFFFF, ($l9 + 1088) & 0xFFFFFFFF, $l13, $l18, $l14, $l18, 0);
} while (false);
__storeF64($l9 + 1048, $l17);
__storeF64($l9 + 1040, $l13);
__storeF64($l9 + 1032, $l15);
__storeF64($l9 + 1024, $l13);
$l16 = $l16 + $l15;
__storeF64($l9 + 1080, $l16);
$l18 = $l10 + $l13;
__storeF64($l9 + 1072, $l18);
$l12 = $l17 - $l12;
__storeF64($l9 + 1064, $l12);
__storeF64($l9 + 1056, $l18);
$l10 = ($l10 * (0.5)) + $l13;
F1969::run($l0, ($l9 + 2592) & 0xFFFFFFFF, ($l9 + 1024) & 0xFFFFFFFF, $l10, $l15, $l10, $l17, 1);
__storeF64($l9 + 1016, $l16);
$l10 = $l14 - $l11;
__storeF64($l9 + 1008, $l10);
__storeF64($l9 + 1000, $l12);
__storeF64($l9 + 992, $l10);
__storeF64($l9 + 984, $l17);
__storeF64($l9 + 976, $l14);
__storeF64($l9 + 968, $l15);
__storeF64($l9 + 960, $l14);
$l10 = $l14 - ($l11 * (0.5));
F1969::run($l0, ($l9 + 2624) & 0xFFFFFFFF, ($l9 + 960) & 0xFFFFFFFF, $l10, $l15, $l10, $l17, 0);
break 2;
} while (false);
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t226;
$t227 = (((int)(($l11 > $l10))) === 0);
if ($t227) { break 1; }
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t228;
$t229 = (((int)(($l12 > $l10))) === 0);
if ($t229) { break 1; }
__storeF64($l9 + 472, $l12 - $l10);
__storeF64($l9 + 464, $l11 - $l10);
$l11 = $l10 * (0.5);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 456, $l11 + $t230);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 448, $l11 + $t231);
F1401::run(($l9 + 384) & 0xFFFFFFFF, $l2, $l11);
if (($addr = $l9 + 2648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2652) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t233 = \ord($__bloodpdfEngineM[$addr]);
F1834::run($l0, ($l9 + 448) & 0xFFFFFFFF, ($l9 + 384) & 0xFFFFFFFF, $t232, $l10, $t233);
break 2;
} while (false);
if (($addr = $l9 + 2648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1553::run($l0, $l1, $l2, $t234);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 2752) & 0xFFFFFFFF;
}
}
