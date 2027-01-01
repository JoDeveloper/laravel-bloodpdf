<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1543 {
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
F1815::run(($l9 + 2640) & 0xFFFFFFFF, $l3);
F1815::run(($l9 + 2624) & 0xFFFFFFFF, $l4);
F1815::run(($l9 + 2608) & 0xFFFFFFFF, $l5);
F1815::run(($l9 + 2592) & 0xFFFFFFFF, $l6);
do {
do {
do {
$t0 = F1816::run(($l9 + 2640) & 0xFFFFFFFF, ($l9 + 2624) & 0xFFFFFFFF, ($l9 + 2608) & 0xFFFFFFFF, ($l9 + 2592) & 0xFFFFFFFF);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
$t2 = __loadF64($l9 + 2640);
$l10 = $t2;
do {
$t3 = F1387::run($l2);
$l3 = $t3;
$t4 = $l3 & 1;
if ($t4) { break 1; }
do {
$t5 = __loadI328U($l9 + 2652);
$l4 = $t5;
$t6 = ($l4 === 2);
if ($t6) { break 1; }
$t7 = ($l4 !== 5);
if ($t7) { break 2; }
$t8 = (((int)(($l10 >= (1.5)))) === 0);
if ($t8) { break 2; }
} while (false);
$t9 = __loadF64($l1 + 16);
$l11 = $t9;
$t10 = __loadF64($l1 + 24);
$l12 = $t10;
F1503::run(($l9 + 2528) & 0xFFFFFFFF, $l2, $l11, $l12);
do {
do {
$t11 = ($l4 !== 2);
if ($t11) { break 1; }
$t12 = __loadF64($l1);
$l13 = $t12;
$t13 = __loadF64($l1 + 8);
$l14 = $t13;
$l15 = $l10 + $l10;
$t14 = F152::run(0.0, $l11 - $l15);
$l16 = $t14;
$t15 = F152::run(0.0, $l12 - $l15);
$l15 = $t15;
__storeF64($l9 + 2520, $l15);
__storeF64($l9 + 2512, $l16);
__storeF64($l9 + 2504, $l10 + $l14);
__storeF64($l9 + 2496, $l10 + $l13);
F1369::run(($l9 + 2432) & 0xFFFFFFFF, ($l9 + 2528) & 0xFFFFFFFF, $l10);
F1503::run(($l9 + 2368) & 0xFFFFFFFF, ($l9 + 2432) & 0xFFFFFFFF, $l16, $l15);
$t16 = __loadF64($l9 + 2368);
$t17 = __loadF64($l9 + 2432);
$t18 = __loadF64($l9 + 2376);
$t19 = __loadF64($l9 + 2440);
$t20 = __loadF64($l9 + 2384);
$t21 = __loadF64($l9 + 2448);
$t22 = __loadF64($l9 + 2392);
$t23 = __loadF64($l9 + 2456);
$t24 = (((int)((((((\abs(($t16 - $t17))) + (\abs(($t18 - $t19)))) + (\abs(($t20 - $t21)))) + (\abs(($t22 - $t23)))) < (0.001)))) === 0);
if ($t24) { break 2; }
$t25 = (((int)(($l16 > (0.0)))) === 0);
if ($t25) { break 2; }
$t26 = (((int)(($l15 > (0.0)))) === 0);
if ($t26) { break 2; }
$t27 = __loadF64($l9 + 2528);
$t28 = __loadF32($l9 + 2560);
$t29 = F1932::run($t27, $t28, $l10);
$t30 = (($t29 & 1) === 0);
if ($t30) { break 2; }
$t31 = __loadF64($l9 + 2536);
$t32 = __loadF32($l9 + 2564);
$t33 = F1932::run($t31, $t32, $l10);
$t34 = (($t33 & 1) === 0);
if ($t34) { break 2; }
$t35 = __loadF64($l9 + 2544);
$t36 = __loadF32($l9 + 2568);
$t37 = F1932::run($t35, $t36, $l10);
$t38 = (($t37 & 1) === 0);
if ($t38) { break 2; }
$t39 = __loadF64($l9 + 2552);
$t40 = __loadF32($l9 + 2572);
$t41 = F1932::run($t39, $t40, $l10);
$t42 = (($t41 & 1) === 0);
if ($t42) { break 2; }
__storeF64($l9 + 952, $l12 - $l10);
__storeF64($l9 + 944, $l11 - $l10);
$l11 = $l10 * (0.5);
__storeF64($l9 + 936, $l11 + $l14);
__storeF64($l9 + 928, $l11 + $l13);
F1369::run(($l9 + 864) & 0xFFFFFFFF, ($l9 + 2528) & 0xFFFFFFFF, $l11);
$t43 = __loadI32($l9 + 2648);
F1798::run($l0, ($l9 + 928) & 0xFFFFFFFF, ($l9 + 864) & 0xFFFFFFFF, $t43, $l10, 2);
break 6;
} while (false);
$t44 = __loadF64($l1);
$l15 = $t44;
$t45 = __loadF64($l1 + 8);
$l13 = $t45;
$t46 = F152::run(1.0, \floor((__fdiv(((\floor((($l10 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0)))));
$l16 = $t46 * (0.75);
$l17 = $l16 + $l16;
$t47 = F152::run(0.0, $l11 - $l17);
$l14 = $t47;
$t48 = F152::run(0.0, $l12 - $l17);
$l17 = $t48;
__storeF64($l9 + 2360, $l17);
__storeF64($l9 + 2352, $l14);
__storeF64($l9 + 2344, $l16 + $l13);
__storeF64($l9 + 2336, $l15 + $l16);
F1369::run(($l9 + 800) & 0xFFFFFFFF, ($l9 + 2528) & 0xFFFFFFFF, $l16);
F1503::run(($l9 + 736) & 0xFFFFFFFF, ($l9 + 800) & 0xFFFFFFFF, $l14, $l17);
$l2 = ($l9 + 2648) & 0xFFFFFFFF;
F1818::run($l0, $l1, ($l9 + 2528) & 0xFFFFFFFF, ($l9 + 2336) & 0xFFFFFFFF, ($l9 + 736) & 0xFFFFFFFF, $l2);
$l16 = $l10 - $l16;
$l17 = $l16 + $l16;
$t49 = F152::run(0.0, $l11 - $l17);
$l14 = $t49;
$t50 = F152::run(0.0, $l12 - $l17);
$l17 = $t50;
__storeF64($l9 + 2328, $l17);
__storeF64($l9 + 2320, $l14);
__storeF64($l9 + 2312, $l13 + $l16);
__storeF64($l9 + 2304, $l15 + $l16);
$l18 = $l10 + $l10;
$t51 = F152::run(0.0, $l11 - $l18);
$l11 = $t51;
$t52 = F152::run(0.0, $l12 - $l18);
$l12 = $t52;
__storeF64($l9 + 2296, $l12);
__storeF64($l9 + 2288, $l11);
__storeF64($l9 + 2280, $l10 + $l13);
__storeF64($l9 + 2272, $l10 + $l15);
F1369::run(($l9 + 672) & 0xFFFFFFFF, ($l9 + 2528) & 0xFFFFFFFF, $l16);
F1503::run(($l9 + 544) & 0xFFFFFFFF, ($l9 + 672) & 0xFFFFFFFF, $l14, $l17);
F1369::run(($l9 + 608) & 0xFFFFFFFF, ($l9 + 2528) & 0xFFFFFFFF, $l10);
F1503::run(($l9 + 480) & 0xFFFFFFFF, ($l9 + 608) & 0xFFFFFFFF, $l11, $l12);
F1818::run($l0, ($l9 + 2304) & 0xFFFFFFFF, ($l9 + 544) & 0xFFFFFFFF, ($l9 + 2272) & 0xFFFFFFFF, ($l9 + 480) & 0xFFFFFFFF, $l2);
break 5;
} while (false);
F1818::run($l0, $l1, ($l9 + 2528) & 0xFFFFFFFF, ($l9 + 2496) & 0xFFFFFFFF, ($l9 + 2368) & 0xFFFFFFFF, ($l9 + 2648) & 0xFFFFFFFF);
break 4;
} while (false);
$t53 = ((($l7 & $l3) & 1) === 0);
if ($t53) { break 2; }
$t54 = __loadI328U($l9 + 2652);
$t55 = (($t54 & 255) !== 2);
if ($t55) { break 2; }
$t56 = __loadF64($l1 + 16);
$l12 = $t56;
$l11 = $l10 + $l10;
$t57 = (((int)(($l12 > $l11))) === 0);
if ($t57) { break 2; }
$t58 = __loadF64($l1 + 24);
$l15 = $t58;
$t59 = (((int)(($l15 > $l11))) === 0);
if ($t59) { break 2; }
__storeI328($l9 + 1976, 0);
__storeI328($l9 + 2056, 0);
__storeI328($l9 + 1656, 0);
__storeI328($l9 + 2136, 0);
__storeI328($l9 + 1816, 0);
$t60 = __loadF64($l1);
$l11 = $t60;
$t61 = __loadF64($l1 + 8);
$l16 = $t61;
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
F1271::run($l1, $l11, $l16, $l12, $l15);
F1271::run($l1, $l10 + $l11, $l10 + $l16, $l12 - $l10, $l15 - $l10);
__storeI328($l9 + 2266, 1);
__storeI328($l9 + 2256, 1);
$t62 = __loadI32($l9 + 2648);
__storeI32($l9 + 2257, $t62);
F1382::run($l0, ($l9 + 1656) & 0xFFFFFFFF);
break 3;
} while (false);
$t63 = __loadF64($l9 + 2592);
$t64 = __loadI328U($l9 + 2604);
$l3 = $t64;
$l10 = (($l3 < 2)) ? (0.0) : $t63;
$t65 = __loadF64($l9 + 2608);
$t66 = __loadI328U($l9 + 2620);
$l4 = $t66;
$l12 = (($l4 < 2)) ? (0.0) : $t65;
$t67 = __loadF64($l9 + 2624);
$t68 = __loadI328U($l9 + 2636);
$l5 = $t68;
$l11 = (($l5 < 2)) ? (0.0) : $t67;
do {
$t69 = __loadF64($l9 + 2640);
$t70 = __loadI328U($l9 + 2652);
$l6 = $t70;
$l16 = (($l6 < 2)) ? (0.0) : $t69;
$t71 = (((int)(($l16 <= (0.0)))) === 0);
if ($t71) { break 1; }
$t72 = (((int)(($l11 <= (0.0)))) === 0);
if ($t72) { break 1; }
$t73 = (((int)(($l12 <= (0.0)))) === 0);
if ($t73) { break 1; }
$t74 = ($l10 <= (0.0));
if ($t74) { break 3; }
} while (false);
do {
$t75 = F1387::run($l2);
$t76 = $t75 & 1;
if ($t76) { break 1; }
$t77 = __loadF64($l1 + 16);
$l18 = $t77;
$t78 = __loadF64($l1 + 24);
$l17 = $t78;
F1503::run(($l9 + 1592) & 0xFFFFFFFF, $l2, $l18, $l17);
$t79 = F152::run(0.0, ($l18 - $l10) - $l11);
$l14 = $t79;
$t80 = F152::run(0.0, ($l17 - $l16) - $l12);
$l19 = $t80;
__storeF64($l9 + 1584, $l19);
__storeF64($l9 + 1576, $l14);
__storeF64($l9 + 376, $l10);
__storeF64($l9 + 368, $l12);
__storeF64($l9 + 360, $l11);
__storeF64($l9 + 352, $l16);
$t81 = __loadF64($l1 + 8);
$l13 = $t81;
__storeF64($l9 + 1568, $l16 + $l13);
$t82 = __loadF64($l1);
$l15 = $t82;
__storeF64($l9 + 1560, $l10 + $l15);
F1370::run(($l9 + 288) & 0xFFFFFFFF, ($l9 + 1592) & 0xFFFFFFFF, ($l9 + 352) & 0xFFFFFFFF);
F1503::run(($l9 + 1496) & 0xFFFFFFFF, ($l9 + 288) & 0xFFFFFFFF, $l14, $l19);
$t83 = __loadF64($l9 + 1616);
$l20 = $t83;
$t84 = __loadF64($l9 + 1592);
$l21 = $t84;
do {
$t85 = (((int)(($l16 <= (0.0)))) === 0);
if ($t85) { break 1; }
$t86 = (((int)(($l10 > (0.0)))) === 0);
if ($t86) { break 1; }
$t87 = (((int)(($l11 <= (0.0)))) === 0);
if ($t87) { break 1; }
$t88 = (((int)(($l12 <= (0.0)))) === 0);
if ($t88) { break 1; }
$t89 = (((int)(($l21 <= (0.0)))) === 0);
if ($t89) { break 1; }
$t90 = (((int)(($l20 <= (0.0)))) === 0);
if ($t90) { break 1; }
$t91 = ($l3 !== 2);
if ($t91) { break 1; }
$t92 = __loadI328U($l9 + 2603);
$t93 = (($t92 & 255) === 0);
if ($t93) { break 1; }
F920::run($l0, $l1, ($l9 + 1592) & 0xFFFFFFFF);
__storeF64($l9 + 280, $l17);
__storeF64($l9 + 272, $l10);
__storeF64($l9 + 264, $l13);
__storeF64($l9 + 256, $l15);
$t94 = __loadI32($l9 + 2600);
F1817::run($l0, ($l9 + 256) & 0xFFFFFFFF, $t94);
F1377::run($l0);
break 4;
} while (false);
__storeI64($l9 + 1488, 0);
__storeI64($l9 + 1480, 0);
__storeI64($l9 + 1472, 0);
do {
do {
$t95 = __loadI328U($l8);
$t96 = ($t95 === 0);
if ($t96) { break 1; }
$l22 = $l17 + $l13;
$l23 = $l18 + $l15;
$t97 = __loadF64($l8 + 16);
$l24 = $t97;
$t98 = __loadF64($l8 + 32);
$l25 = $l24 + $t98;
$t99 = __loadF64($l8 + 8);
$l26 = $t99;
$t100 = __loadF64($l8 + 24);
$l27 = $l26 + $t100;
do {
$t101 = ($l15 < ($l26 + (-0.001)));
if ($t101) { break 1; }
$t102 = ($l13 < ($l24 + (-0.001)));
if ($t102) { break 1; }
$t103 = ($l23 > ($l27 + (0.001)));
if ($t103) { break 1; }
$t104 = (((int)(($l22 > ($l25 + (0.001))))) === 0);
if ($t104) { break 2; }
} while (false);
$t105 = F152::run($l15, $l26);
$l26 = $t105;
$t106 = F152::run($l13, $l24);
$l28 = $t106;
$t107 = F157::run($l23, $l27);
$l24 = $t107;
$t108 = F157::run($l22, $l25);
$l23 = $t108;
$t109 = (((int)(($l24 > $l26))) === 0);
if ($t109) { break 1; }
$t110 = (((int)(($l23 > $l28))) === 0);
if ($t110) { break 1; }
F1272::run(($l9 + 1472) & 0xFFFFFFFF, $l24, $l28);
F1273::run(($l9 + 1472) & 0xFFFFFFFF, $l26, $l28);
F1273::run(($l9 + 1472) & 0xFFFFFFFF, $l26, $l23);
F1273::run(($l9 + 1472) & 0xFFFFFFFF, $l24, $l23);
F1274::run(($l9 + 1472) & 0xFFFFFFFF);
break 2;
} while (false);
F1812::run(($l9 + 1472) & 0xFFFFFFFF, $l1, ($l9 + 1592) & 0xFFFFFFFF);
} while (false);
do {
$t111 = (((int)(($l14 > (0.0)))) === 0);
if ($t111) { break 1; }
$t112 = (((int)(($l19 > (0.0)))) === 0);
if ($t112) { break 1; }
F1812::run(($l9 + 1472) & 0xFFFFFFFF, ($l9 + 1560) & 0xFFFFFFFF, ($l9 + 1496) & 0xFFFFFFFF);
} while (false);
F920::run($l0, $l1, ($l9 + 1592) & 0xFFFFFFFF);
F1933::run($l0, ($l9 + 1472) & 0xFFFFFFFF, 1);
$t113 = __loadF32($l9 + 1624);
$l29 = $t113;
$l26 = (($l29 >= (0.0))) ? $l29 : $l21;
$t114 = __loadF64($l9 + 1600);
$l24 = $t114;
$t115 = F1934::run($l10, $l11, $l24, $l21, $l18, $l14);
$t116 = __loadF32($l9 + 1636);
$l29 = $t116;
$l27 = (($l29 >= (0.0))) ? $l29 : $l20;
$t117 = F1934::run($l16, $l12, $l27, $l26, $l17, $l19);
F1935::run(($l9 + 48) & 0xFFFFFFFF, $l10, $l16, $l21, $l26, $t115, $t117);
$t118 = __loadF32($l9 + 1628);
$l29 = $t118;
$l23 = (($l29 >= (0.0))) ? $l29 : $l24;
$t119 = __loadF64($l9 + 48);
$l25 = $t119;
$t120 = F1934::run($l11, $l10, $l21, $l24, $l18, $l14);
$t121 = __loadF32($l9 + 1632);
$l29 = $t121;
$t122 = __loadF64($l9 + 1608);
$l21 = $t122;
$l22 = (($l29 >= (0.0))) ? $l29 : $l21;
$t123 = F1934::run($l16, $l12, $l22, $l23, $l17, $l19);
F1935::run(($l9 + 32) & 0xFFFFFFFF, $l11, $l16, $l24, $l23, $t120, $t123);
$t124 = __loadF64($l9 + 32);
$l24 = $t124;
$t125 = __loadF64($l9 + 40);
$l28 = $t125;
$t126 = F1934::run($l11, $l10, $l20, $l21, $l18, $l14);
$t127 = F1934::run($l12, $l16, $l23, $l22, $l17, $l19);
F1935::run(($l9 + 16) & 0xFFFFFFFF, $l11, $l12, $l21, $l22, $t126, $t127);
$t128 = __loadF64($l9 + 16);
$l23 = $t128;
$t129 = __loadF64($l9 + 24);
$l22 = $t129;
$t130 = F1934::run($l10, $l11, $l21, $l20, $l18, $l14);
$t131 = F1934::run($l12, $l16, $l26, $l27, $l17, $l19);
F1935::run($l9, $l10, $l12, $l20, $l27, $t130, $t131);
$t132 = __loadF64($l9 + 56);
$l19 = $l13 + $t132;
__storeF64($l9 + 1464, $l19);
$l21 = $l15 + $l25;
__storeF64($l9 + 1456, $l21);
$l20 = $l13 + $l28;
__storeF64($l9 + 1448, $l20);
$l14 = $l18 + $l15;
$l18 = $l14 - $l24;
__storeF64($l9 + 1440, $l18);
__storeF64($l9 + 1432, $l13);
__storeF64($l9 + 1424, $l14);
__storeF64($l9 + 1416, $l13);
__storeF64($l9 + 1408, $l15);
$t133 = __loadF64($l9);
$l26 = $t133;
$t134 = __loadF64($l9 + 8);
$l24 = $t134;
$l16 = ($l16 * (0.5)) + $l13;
F1936::run($l0, ($l9 + 2640) & 0xFFFFFFFF, ($l9 + 1408) & 0xFFFFFFFF, $l1, ($l9 + 1592) & 0xFFFFFFFF, $l15, $l16, $l14, $l16);
$l16 = $l17 + $l13;
$l17 = $l16 - $l24;
__storeF64($l9 + 1400, $l17);
$l26 = $l15 + $l26;
__storeF64($l9 + 1392, $l26);
$l24 = $l16 - $l22;
__storeF64($l9 + 1384, $l24);
$l23 = $l14 - $l23;
__storeF64($l9 + 1376, $l23);
__storeF64($l9 + 1368, $l16);
__storeF64($l9 + 1360, $l14);
__storeF64($l9 + 1352, $l16);
__storeF64($l9 + 1344, $l15);
$l12 = $l16 - ($l12 * (0.5));
F1936::run($l0, ($l9 + 2608) & 0xFFFFFFFF, ($l9 + 1344) & 0xFFFFFFFF, $l1, ($l9 + 1592) & 0xFFFFFFFF, $l15, $l12, $l14, $l12);
__storeF64($l9 + 1336, $l16);
__storeF64($l9 + 1328, $l15);
__storeF64($l9 + 1320, $l17);
__storeF64($l9 + 1312, $l26);
__storeF64($l9 + 1304, $l19);
__storeF64($l9 + 1296, $l21);
__storeF64($l9 + 1288, $l13);
__storeF64($l9 + 1280, $l15);
$l10 = ($l10 * (0.5)) + $l15;
F1936::run($l0, ($l9 + 2592) & 0xFFFFFFFF, ($l9 + 1280) & 0xFFFFFFFF, $l1, ($l9 + 1592) & 0xFFFFFFFF, $l10, $l13, $l10, $l16);
__storeF64($l9 + 1272, $l16);
__storeF64($l9 + 1264, $l14);
__storeF64($l9 + 1256, $l24);
__storeF64($l9 + 1248, $l23);
__storeF64($l9 + 1240, $l20);
__storeF64($l9 + 1232, $l18);
__storeF64($l9 + 1224, $l13);
__storeF64($l9 + 1216, $l14);
$l10 = $l14 - ($l11 * (0.5));
F1936::run($l0, ($l9 + 2624) & 0xFFFFFFFF, ($l9 + 1216) & 0xFFFFFFFF, $l1, ($l9 + 1592) & 0xFFFFFFFF, $l10, $l13, $l10, $l16);
F1377::run($l0);
break 3;
} while (false);
$t135 = __loadF64($l1 + 16);
$l19 = $t135;
$t136 = __loadF64($l1);
$l13 = $t136;
$t137 = __loadF64($l1 + 24);
$l18 = $t137;
$t138 = __loadF64($l1 + 8);
$l15 = $t138;
__storeF64($l9 + 2656, $l16);
$t139 = __loadI64($l9 + 2640);
__storeI64($l9 + 2664, $t139);
$t140 = __loadI64($l9 + 2648);
__storeI64($l9 + 2672, $t140);
__storeF64($l9 + 2680, $l11);
$t141 = __loadI64($l9 + 2624);
__storeI64($l9 + 2688, $t141);
$t142 = __loadI64($l9 + 2632);
__storeI64($l9 + 2696, $t142);
__storeF64($l9 + 2704, $l12);
$t143 = __loadI64($l9 + 2608);
__storeI64($l9 + 2712, $t143);
$t144 = __loadI64($l9 + 2616);
__storeI64($l9 + 2720, $t144);
__storeF64($l9 + 2728, $l10);
$t145 = __loadI64($l9 + 2592);
__storeI64($l9 + 2736, $t145);
$t146 = __loadI64($l9 + 2600);
__storeI64($l9 + 2744, $t146);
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
$t147 = ($l30 === 4);
if ($t147) { break 2; }
$l30 = __add64($l30, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$t148 = __loadF64($l1);
$t149 = ($t148 <= (0.0));
if ($t149) { continue 1; }
break;
}
$t150 = __loadI328U($l1 + 20);
$t151 = ($t150 !== 2);
if ($t151) { break 3; }
$t152 = __loadI32($l1 + 16);
$l1 = $t152;
$l34 = $l1 >> (24 & 31);
$t153 = ($l34 === 0);
if ($t153) { break 3; }
$l35 = $l1 >> (16 & 31);
$l36 = $l1 >> (8 & 31);
do {
$t154 = $l2 & 1;
if ($t154) { break 1; }
$l2 = 1;
$l8 = $l1;
$l31 = $l36;
$l32 = $l35;
$l33 = $l34;
continue 3;
} while (false);
$t155 = (($l8 & 255) !== ($l1 & 255));
if ($t155) { break 3; }
$t156 = (($l31 & 255) !== ($l36 & 255));
if ($t156) { break 3; }
$t157 = (($l32 & 255) !== ($l35 & 255));
if ($t157) { break 3; }
$l2 = 1;
$t158 = (($l33 & 255) === $l34);
if ($t158) { continue 2; }
break 3;
} while (false);
break;
}
$l30 = ($l2 & 1) ? ((((((($l33 & 255) << (24 & 63)) | (($l32 & 255) << (16 & 63))) | (($l31 & 255) << (8 & 63))) | ($l8 & 255)) << (8 & 63)) | 1) : 0;
$t159 = (($l30 & 1) === 0);
if ($t159) { break 1; }
$l37 = __shru64($l30, 32);
$l1 = ($l37 & 0xFFFFFFFF);
$l2 = ((__shru64($l30, 8)) & 0xFFFFFFFF);
do {
$t160 = (((int)(($l16 > (0.0)))) === 0);
if ($t160) { break 1; }
$t161 = (((int)(($l19 > (0.0)))) === 0);
if ($t161) { break 1; }
$t162 = F157::run($l16, $l18);
__storeF64($l9 + 248, $t162);
__storeF64($l9 + 240, $l19);
__storeF64($l9 + 232, $l15);
__storeF64($l9 + 224, $l13);
F1817::run($l0, ($l9 + 224) & 0xFFFFFFFF, (($l1 << (24 & 31)) & 0xFFFFFFFF) | ($l2 & 16777215));
} while (false);
do {
$t163 = (((int)(($l12 > (0.0)))) === 0);
if ($t163) { break 1; }
$t164 = (((int)(($l19 > (0.0)))) === 0);
if ($t164) { break 1; }
$t165 = F152::run(0.0, $l18 - $l16);
$t166 = F157::run($l12, $t165);
$l21 = $t166;
$t167 = (((int)(($l21 > (0.0)))) === 0);
if ($t167) { break 1; }
__storeF64($l9 + 208, $l19);
__storeF64($l9 + 192, $l13);
__storeF64($l9 + 216, $l21);
__storeF64($l9 + 200, $l17 - $l21);
F1817::run($l0, ($l9 + 192) & 0xFFFFFFFF, (($l1 << (24 & 31)) & 0xFFFFFFFF) | ($l2 & 16777215));
} while (false);
$l17 = $l16 + $l15;
do {
$l3 = (int)(($l37 === 255));
$t168 = $l3;
if ($t168) { break 1; }
$t169 = F152::run(0.0, ($l18 - $l16) - $l12);
$l18 = $t169;
} while (false);
$l12 = ($l3) ? $l15 : $l17;
do {
$t170 = (((int)(($l10 > (0.0)))) === 0);
if ($t170) { break 1; }
$t171 = (((int)(($l18 > (0.0)))) === 0);
if ($t171) { break 1; }
__storeF64($l9 + 184, $l18);
$t172 = F157::run($l10, $l19);
__storeF64($l9 + 176, $t172);
__storeF64($l9 + 168, $l12);
__storeF64($l9 + 160, $l13);
F1817::run($l0, ($l9 + 160) & 0xFFFFFFFF, (($l1 << (24 & 31)) & 0xFFFFFFFF) | ($l2 & 16777215));
} while (false);
$t173 = (((int)(($l11 > (0.0)))) === 0);
if ($t173) { break 3; }
$t174 = (((int)(($l18 > (0.0)))) === 0);
if ($t174) { break 3; }
$t175 = F152::run(0.0, $l19 - $l10);
$t176 = F157::run($l11, $t175);
$l10 = $t176;
$t177 = (((int)(($l10 > (0.0)))) === 0);
if ($t177) { break 3; }
__storeF64($l9 + 152, $l18);
__storeF64($l9 + 136, $l12);
__storeF64($l9 + 144, $l10);
__storeF64($l9 + 128, $l14 - $l10);
F1817::run($l0, ($l9 + 128) & 0xFFFFFFFF, (($l1 << (24 & 31)) & 0xFFFFFFFF) | ($l2 & 16777215));
break 3;
} while (false);
$l1 = 1;
do {
$t178 = ($l10 <= (0.0));
if ($t178) { break 1; }
$t179 = __loadI328U($l9 + 2603);
$l1 = ((int)(($l3 === 2))) & ((int)(($t179 === 255)));
} while (false);
do {
$t180 = ($l11 <= (0.0));
if ($t180) { break 1; }
$t181 = __loadI328U($l9 + 2635);
$l1 = $l1 & (((int)(($l5 === 2))) & ((int)(($t181 === 255))));
} while (false);
do {
do {
$t182 = (((int)(($l16 > (0.0)))) === 0);
if ($t182) { break 1; }
$t183 = __loadI328U($l9 + 2651);
$t184 = (($l1 & (((int)(($l6 === 2))) & ((int)(($t183 === 255))))) !== 1);
if ($t184) { break 1; }
$t185 = F157::run($l16, $l18);
__storeF64($l9 + 120, $t185);
__storeF64($l9 + 112, $l19);
__storeF64($l9 + 104, $l15);
__storeF64($l9 + 96, $l13);
$t186 = __loadI32($l9 + 2648);
F1817::run($l0, ($l9 + 96) & 0xFFFFFFFF, $t186);
break 2;
} while (false);
__storeF64($l9 + 1176, $l15);
__storeF64($l9 + 1168, $l14);
__storeF64($l9 + 1160, $l15);
__storeF64($l9 + 1152, $l13);
$l21 = $l16 + $l15;
__storeF64($l9 + 1208, $l21);
__storeF64($l9 + 1200, $l10 + $l13);
__storeF64($l9 + 1192, $l21);
__storeF64($l9 + 1184, $l14 - $l11);
$l21 = ($l16 * (0.5)) + $l15;
F1937::run($l0, ($l9 + 2640) & 0xFFFFFFFF, ($l9 + 1152) & 0xFFFFFFFF, $l13, $l21, $l14, $l21, 1);
} while (false);
do {
do {
$t187 = (((int)(($l12 > (0.0)))) === 0);
if ($t187) { break 1; }
$t188 = __loadI328U($l9 + 2619);
$t189 = (($l1 & (((int)(($l4 === 2))) & ((int)(($t188 === 255))))) !== 1);
if ($t189) { break 1; }
$t190 = F152::run(0.0, $l18 - $l16);
$t191 = F157::run($l12, $t190);
$l18 = $t191;
$t192 = (((int)(($l18 > (0.0)))) === 0);
if ($t192) { break 2; }
__storeF64($l9 + 80, $l19);
__storeF64($l9 + 64, $l13);
__storeF64($l9 + 88, $l18);
__storeF64($l9 + 72, $l17 - $l18);
$t193 = __loadI32($l9 + 2616);
F1817::run($l0, ($l9 + 64) & 0xFFFFFFFF, $t193);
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
F1937::run($l0, ($l9 + 2608) & 0xFFFFFFFF, ($l9 + 1088) & 0xFFFFFFFF, $l13, $l18, $l14, $l18, 0);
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
F1937::run($l0, ($l9 + 2592) & 0xFFFFFFFF, ($l9 + 1024) & 0xFFFFFFFF, $l10, $l15, $l10, $l17, 1);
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
F1937::run($l0, ($l9 + 2624) & 0xFFFFFFFF, ($l9 + 960) & 0xFFFFFFFF, $l10, $l15, $l10, $l17, 0);
break 2;
} while (false);
do {
$t194 = __loadF64($l1 + 16);
$l11 = $t194;
$t195 = (((int)(($l11 > $l10))) === 0);
if ($t195) { break 1; }
$t196 = __loadF64($l1 + 24);
$l12 = $t196;
$t197 = (((int)(($l12 > $l10))) === 0);
if ($t197) { break 1; }
__storeF64($l9 + 472, $l12 - $l10);
__storeF64($l9 + 464, $l11 - $l10);
$l11 = $l10 * (0.5);
$t198 = __loadF64($l1 + 8);
__storeF64($l9 + 456, $l11 + $t198);
$t199 = __loadF64($l1);
__storeF64($l9 + 448, $l11 + $t199);
F1369::run(($l9 + 384) & 0xFFFFFFFF, $l2, $l11);
$t200 = __loadI32($l9 + 2648);
$t201 = __loadI328U($l9 + 2652);
F1798::run($l0, ($l9 + 448) & 0xFFFFFFFF, ($l9 + 384) & 0xFFFFFFFF, $t200, $l10, $t201);
break 2;
} while (false);
$t202 = __loadI32($l9 + 2648);
F1506::run($l0, $l1, $l2, $t202);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 2752) & 0xFFFFFFFF;
}
}
