<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1753 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0;
$l6 = ($__bloodpdfEngineG0 - 560) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = __loadI64((($l3 + 528) & 0xFFFFFFFF));
$l7 = $t0;
$l8 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l7 === 0);
if ($t1) { break 2; }
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
$t2 = (($l5 & 1) === 0);
if ($t2) { break 1; }
$l10 = 1;
do {
$t3 = __loadI328U($l3 + 320);
$t4 = $t3;
if ($t4) { break 1; }
$t5 = __loadI328U($l3);
$l10 = $t5;
} while (false);
do {
$t6 = __loadI328U($l3 + 600);
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
$t8 = __loadI32($l3 + 601);
$t9 = ($t8 <= 16777215);
if ($t9) { break 1; }
$t10 = __loadF64($l3 + 584);
$t11 = (((int)(($t10 > (0.0)))) === 0);
if ($t11) { break 1; }
$l11 = 1;
break 2;
} while (false);
$l11 = 0;
} while (false);
do {
do {
$t12 = (($l8 & 1) === 0);
if ($t12) { break 1; }
do {
do {
$t13 = __loadI328U($l3 + 400);
$t14 = $t13;
if ($t14) { break 1; }
$t15 = __loadI328U($l3 + 160);
$t16 = $t15;
if ($t16) { break 1; }
$l9 = 0;
break 2;
} while (false);
$l9 = 0;
$t17 = __loadF64($l3 + 568);
$t18 = (((int)(($t17 > (0.0)))) === 0);
if ($t18) { break 1; }
$t19 = __loadF64($l3 + 592);
$t20 = (((int)(($t19 > (0.0)))) === 0);
if ($t20) { break 1; }
$l9 = 1;
} while (false);
$t21 = __loadI328U($l3 + 605);
$t22 = ($t21 !== 1);
if ($t22) { break 1; }
$t23 = __loadI32($l3 + 606);
$t24 = ($t23 <= 16777215);
if ($t24) { break 1; }
$t25 = __loadF64($l3 + 568);
$t26 = (((int)(($t25 > (0.0)))) === 0);
if ($t26) { break 1; }
$t27 = __loadF64($l3 + 592);
$t28 = (((int)(($t27 > (0.0)))) === 0);
if ($t28) { break 1; }
$l12 = 1;
break 2;
} while (false);
$t29 = (($l10 | ($l9 | $l11)) !== 1);
if ($t29) { break 3; }
$l12 = 0;
} while (false);
do {
$t30 = __loadI328U($l3 + 613);
$t31 = (($l8 & ($l5 & (($l9 | $l12) & (($l10 | $l11) & $t30)))) !== 1);
if ($t31) { break 1; }
$l8 = 0;
F1753::run($l0, $l1, $l2, $l3, $l4, 0);
$l5 = 1;
continue 2;
} while (false);
break;
}
$l13 = $l10 ^ 1;
$l10 = 0;
$l8 = 0;
do {
$t32 = (($l5 & 1) === 0);
if ($t32) { break 1; }
do {
do {
do {
do {
do {
do {
do {
$t33 = __loadI328U($l3 + 320);
$t34 = ($t33 === 0);
if ($t34) { break 1; }
$t35 = __loadI32($l3 + 520);
$l8 = $t35;
F1754::run(($l6 + 528) & 0xFFFFFFFF, $l8, $l7);
$l10 = ($l3 + 328) & 0xFFFFFFFF;
F1385::run(($l6 + 344) & 0xFFFFFFFF, $l0, $l1, ($l6 + 528) & 0xFFFFFFFF, $l4, $l10);
$t36 = __loadI328U($l6 + 344);
$t37 = ($t36 === 1);
if ($t37) { break 2; }
$t38 = __loadI64((($l3 + 336) & 0xFFFFFFFF));
$l14 = $t38;
$t39 = ($l14 === 0);
if ($t39) { break 6; }
$t40 = __loadI32($l10);
$t41 = __loadI32((((($t40 + (__mul32((($l14 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l8 = $t41;
break 4;
} while (false);
$t42 = __loadI328U($l3);
$t43 = $t42;
if ($t43) { break 2; }
break 5;
} while (false);
$t44 = __loadI32($l6 + 384);
$l15 = $t44;
$t45 = __loadI32($l6 + 372);
$l16 = $t45;
$t46 = __loadI328U($l6 + 368);
$l17 = $t46;
$t47 = __loadF64($l6 + 360);
$l18 = $t47;
$t48 = __loadI328U($l6 + 352);
$l19 = $t48;
F98::run($l2, 1093989, 2);
$l10 = 0;
$t49 = __loadF64($l3 + 584);
F1755::run($l0, $l1, $l2, $l19, $l18, $t49, 0, $l17, $l16);
F1399::run($l2, $l8, $l7, $l4);
$t50 = __loadI328U($l3 + 610);
$l8 = $t50;
F98::run($l2, ($l8) ? 1094027 : 1094022, ($l8) ? 5 : 4);
F1443::run($l2, $l15);
break 5;
} while (false);
$t51 = __loadI32($l3 + 520);
$l10 = $t51;
F1754::run(($l6 + 496) & 0xFFFFFFFF, $l10, $l7);
F854::run(($l6 + 344) & 0xFFFFFFFF, $l0, $l1, ($l6 + 496) & 0xFFFFFFFF, $l4, ($l3 + 8) & 0xFFFFFFFF, 0.0);
$t52 = __loadI328U($l6 + 344);
$t53 = ($t52 === 1);
if ($t53) { break 2; }
$t54 = __loadI64((($l3 + 72) & 0xFFFFFFFF));
$l14 = $t54;
$t55 = ($l14 === 0);
if ($t55) { break 3; }
$t56 = __loadI32($l3 + 64);
$t57 = __loadI32((((($t56 + (__mul32((($l14 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l8 = $t57;
} while (false);
$l10 = 1;
break 4;
} while (false);
$t58 = __loadI328U($l6 + 352);
$l8 = $t58;
__copy($__bloodpdfEngineM, ($l6 + 441) & 0xFFFFFFFF, ($l6 + 353) & 0xFFFFFFFF, 55);
$t59 = __loadI32($l6 + 432);
$l15 = $t59;
$t60 = __loadI32($l6 + 428);
$l16 = $t60;
$t61 = __loadI328U($l6 + 424);
$l17 = $t61;
$t62 = __loadF64($l6 + 416);
$l18 = $t62;
$t63 = __loadI328U($l6 + 408);
$l19 = $t63;
F98::run($l2, 1093989, 2);
F1399::run($l2, $l10, $l7, $l4);
$t64 = __loadI328U($l3 + 610);
$l10 = $t64;
F98::run($l2, ($l10) ? 1094027 : 1094022, ($l10) ? 5 : 4);
$l10 = 0;
$t65 = __loadF64($l3 + 584);
F1755::run($l0, $l1, $l2, $l19, $l18, $t65, 0, $l17, $l16);
do {
$t66 = ($l8 !== 1);
if ($t66) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 296) & 0xFFFFFFFF, ($l6 + 448) & 0xFFFFFFFF, 48);
F1398::run($l2, ($l6 + 296) & 0xFFFFFFFF);
} while (false);
F1443::run($l2, $l15);
break 2;
} while (false);
$l10 = 0;
} while (false);
$l8 = 0;
} while (false);
do {
$t67 = (($l11 & $l13) !== 1);
if ($t67) { break 1; }
$t68 = __loadI6432U($l3 + 600);
$l14 = $t68;
$t69 = __loadI648U((($l3 + 604) & 0xFFFFFFFF));
$l8 = ((__shru64(($l14 | ($t69 << (32 & 63))), 8)) & 0xFFFFFFFF);
$l10 = ($l14 & 0xFFFFFFFF);
} while (false);
$l13 = $l9 ^ 1;
do {
do {
do {
do {
$t70 = (($l5 & ((int)((($l10 & 255) === 1)))) !== 1);
if ($t70) { break 1; }
$t71 = ($l8 < 16777216);
if ($t71) { break 1; }
$t72 = __loadF64($l3 + 584);
$l18 = $t72;
$t73 = (((int)(($l18 > (0.0)))) === 0);
if ($t73) { break 1; }
$l11 = 1;
do {
$t74 = (($l12 & $l13) === 0);
if ($t74) { break 1; }
$l5 = 1;
break 3;
} while (false);
do {
$t75 = __loadI328U($l3 + 480);
$t76 = $t75;
if ($t76) { break 1; }
$l5 = 0;
break 3;
} while (false);
__storeI32($l6 + 292, $l8);
F98::run($l2, 1093989, 2);
$l10 = ($l3 + 488) & 0xFFFFFFFF;
do {
$l18 = (__fdiv(((float)($l8 >> (24 & 31))), (255.0))) * $l18;
$t77 = (((int)(($l18 < (0.999)))) === 0);
if ($t77) { break 1; }
$t78 = F841::run($l0, $l1, $l18, $l18);
F1394::run($l2, $t78);
} while (false);
$t79 = __loadI32($l3 + 520);
F1399::run($l2, $t79, $l7, $l4);
$t80 = __loadI328U($l3 + 610);
$l3 = $t80;
F98::run($l2, ($l3) ? 1094027 : 1094022, ($l3) ? 5 : 4);
F1410::run($l2, ($l6 + 292) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l6 + 56) & 0xFFFFFFFF, 0, 64);
__storeI64($l6 + 96, -4647714812233515008);
__storeI64($l6 + 88, -4647714812233515008);
F1388::run($l2, $l10, ($l6 + 56) & 0xFFFFFFFF, $l4, 8);
F98::run($l2, 1094841, 4);
break 5;
} while (false);
$t81 = (($l12 & $l13) !== 1);
if ($t81) { break 3; }
$l11 = 0;
$l5 = 1;
$t82 = __loadI64((($l3 + 552) & 0xFFFFFFFF));
$l14 = $t82;
$t83 = ($l14 === 0);
if ($t83) { break 1; }
$t84 = __loadI328U($l3 + 611);
$t85 = $t84;
if ($t85) { break 1; }
$t86 = __loadF64($l3 + 568);
$l18 = $t86;
$t87 = (((int)(($l18 > (0.0)))) === 0);
if ($t87) { break 1; }
$t88 = (((int)(($l18 <= (1.5)))) === 0);
if ($t88) { break 1; }
$t89 = ($l7 !== 2);
if ($t89) { break 1; }
$l5 = 1;
$t90 = __loadI328U($l3 + 605);
$t91 = ($t90 !== 1);
if ($t91) { break 1; }
$t92 = __loadI32($l3 + 606);
$l13 = $t92;
__storeI32($l6 + 288, $l13);
$t93 = __loadI32($l3 + 520);
$l12 = $t93;
$t94 = __loadI328U($l12);
$t95 = $t94;
if ($t95) { break 1; }
$l5 = 1;
$t96 = __loadI328U((($l12 + 56) & 0xFFFFFFFF));
$t97 = ($t96 !== 1);
if ($t97) { break 1; }
$t98 = __loadF64((($l12 + 72) & 0xFFFFFFFF));
$l20 = $t98;
$t99 = __loadF64($l12 + 16);
$l21 = $t99;
$l22 = \abs(($l20 - $l21));
$t100 = __loadF64((($l12 + 64) & 0xFFFFFFFF));
$l23 = $t100;
$t101 = __loadF64($l12 + 8);
$l24 = $t101;
$l25 = \abs(($l23 - $l24));
$l15 = ((int)(($l22 < (0.0001)))) & ((int)(($l25 > (0.0001))));
do {
$t102 = ((int)(($l25 < (0.0001)))) & ((int)(($l22 > (0.0001))));
if ($t102) { break 1; }
$t103 = ($l15 === 0);
if ($t103) { break 2; }
} while (false);
$l13 = $l13 >> (24 & 31);
$t104 = __loadI32($l3 + 544);
$l12 = $t104;
$l26 = $l14;
$l27 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t105 = ($l26 === 0);
if ($t105) { break 2; }
$l26 = __add64($l26, -1);
$t106 = __loadF64($l12);
$t107 = F152::run(0.0, $t106);
$l27 = $l27 + $t107;
$l12 = ($l12 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t108 = (((int)(($l27 > (0.0001)))) === 0);
if ($t108) { break 1; }
$t109 = __loadF64($l3 + 592);
$l28 = $t109;
$t110 = __loadF64($l3 + 576);
$l29 = $t110;
F98::run($l2, 1093989, 2);
$t111 = F22::run($l29, $l27);
$l29 = $t111;
$l27 = (($l29 < (0.0))) ? ($l27 + $l29) : $l29;
$l10 = (int)(($l20 >= $l21));
$l11 = (int)(($l23 >= $l24));
do {
$l20 = $l28 * (__fdiv(((float)$l13), (255.0)));
$t112 = (((int)(($l20 < (0.999)))) === 0);
if ($t112) { break 1; }
$t113 = F841::run($l0, $l1, $l20, $l20);
F1394::run($l2, $t113);
} while (false);
$l25 = ($l15) ? $l25 : $l22;
$l29 = ($l10) ? (1.0) : (-1.0);
$l28 = ($l11) ? (1.0) : (-1.0);
F1410::run($l2, ($l6 + 288) & 0xFFFFFFFF);
$l18 = $l18 * (0.5);
$l30 = $l18 + $l21;
$l31 = $l21 - $l18;
$l32 = $l18 + $l24;
$l33 = $l24 - $l18;
$l18 = -$l27;
$l10 = 0;
$l26 = 0;
$l34 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t114 = (((int)(($l18 < $l25))) === 0);
if ($t114) { break 2; }
$t115 = __loadI32($l3 + 544);
$t116 = __loadF64((($t115 + (((($l26 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t117 = F152::run(0.0, $t116);
$l22 = $t117;
$t118 = F152::run(0.0, $l18);
$l27 = $t118;
$l18 = $l18 + $l22;
$t119 = F157::run($l25, $l18);
$l22 = $t119;
do {
$t120 = (($l34 & 0xFFFFFFFF)) & 1;
if ($t120) { break 1; }
$t121 = (((int)(($l22 > ($l27 + (0.0001))))) === 0);
if ($t121) { break 1; }
do {
do {
$t122 = ($l15 === 0);
if ($t122) { break 1; }
$l20 = $l24 + ($l28 * $l27);
$l22 = $l24 + ($l28 * $l22);
$t123 = F157::run($l20, $l22);
$l27 = $t123;
$t124 = F152::run($l20, $l22);
$l22 = $t124;
$l20 = $l31;
$l23 = $l30;
break 2;
} while (false);
$l27 = $l21 + ($l29 * $l27);
$l22 = $l21 + ($l29 * $l22);
$t125 = F157::run($l27, $l22);
$l20 = $t125;
$t126 = F152::run($l27, $l22);
$l23 = $t126;
$l27 = $l33;
$l22 = $l32;
} while (false);
$l20 = $l4 - $l20;
$l23 = $l4 - $l23;
F1406::run($l2, $l27, $l20, $l22, $l20, $l22, $l23, $l27, $l23, 1244328, 1244160, 1224568);
$l10 = 1;
} while (false);
$l26 = __add64($l26, 1);
$l26 = (($l26 === $l14)) ? 0 : $l26;
$l34 = __add64($l34, 1);
$t127 = ($l34 !== 4097);
if ($t127) { continue 1; }
break;
}
} while (false);
$t128 = (($l10 & 1) === 0);
if ($t128) { break 2; }
F98::run($l2, 1094193, 2);
break 2;
} while (false);
F98::run($l2, 1093989, 2);
$l27 = 1.0;
$l18 = 1.0;
do {
$t129 = (($l10 & 255) !== 1);
if ($t129) { break 1; }
$t130 = __loadF64($l3 + 584);
$l18 = (__fdiv(((float)($l8 >> (24 & 31))), (255.0))) * $t130;
} while (false);
do {
$t131 = __loadI328U($l3 + 605);
$l12 = $t131;
$t132 = ($l12 !== 1);
if ($t132) { break 1; }
$t133 = __loadI328U($l3 + 609);
$t134 = __loadF64($l3 + 592);
$l27 = (__fdiv(((float)$t133), (255.0))) * $t134;
} while (false);
do {
do {
$t135 = $l11 & ((int)(($l18 < (0.999))));
if ($t135) { break 1; }
$t136 = (($l5 & ((int)(($l27 < (0.999))))) === 0);
if ($t136) { break 2; }
} while (false);
$t137 = F841::run($l0, $l1, $l18, $l27);
F1394::run($l2, $t137);
} while (false);
do {
$t138 = (($l11 & ((int)((($l10 & 255) === 1)))) !== 1);
if ($t138) { break 1; }
__storeI32($l6 + 284, $l8);
F1410::run($l2, ($l6 + 284) & 0xFFFFFFFF);
} while (false);
do {
$t139 = ($l5 === 0);
if ($t139) { break 1; }
do {
$t140 = ($l12 !== 1);
if ($t140) { break 1; }
$t141 = __loadI32($l3 + 606);
__storeI32($l6 + 280, $t141);
F1416::run($l2, ($l6 + 280) & 0xFFFFFFFF);
} while (false);
F1756::run($l2, $l3);
} while (false);
$t142 = __loadI32($l3 + 520);
F1399::run($l2, $t142, $l7, $l4);
do {
do {
do {
$t143 = $l5 & $l11;
if ($t143) { break 1; }
$t144 = ($l11 === 0);
if ($t144) { break 2; }
$t145 = __loadI328U($l3 + 610);
$t146 = ($t145 === 0);
if ($t146) { break 3; }
F98::run($l2, 1097046, 3);
break 4;
} while (false);
do {
$t147 = __loadI328U($l3 + 610);
$t148 = ($t147 !== 1);
if ($t148) { break 1; }
F98::run($l2, 1097050, 3);
break 4;
} while (false);
F98::run($l2, 1094965, 2);
break 3;
} while (false);
F98::run($l2, 1094824, 2);
break 2;
} while (false);
F98::run($l2, 1094193, 2);
} while (false);
F98::run($l2, 1094854, 2);
} while (false);
$t149 = ($l9 === 0);
if ($t149) { break 1; }
$t150 = __loadI32($l3 + 520);
$l9 = $t150;
F1754::run(($l6 + 248) & 0xFFFFFFFF, $l9, $l7);
$t151 = __loadF64($l3 + 568);
$l18 = $t151;
$t152 = __loadI328U($l3 + 612);
$l18 = ($t152) ? $l18 : ($l18 * (5.0));
do {
do {
$t153 = __loadI328U($l3 + 400);
$t154 = ($t153 === 0);
if ($t154) { break 1; }
$t155 = __loadF64($l6 + 256);
$l27 = $t155;
$t156 = __loadI328U($l3 + 473);
$l10 = $t156;
__storeF64($l6 + 224, ($l10) ? ($l27 - $l18) : $l27);
$t157 = __loadF64($l6 + 248);
$l27 = $t157;
__storeF64($l6 + 216, ($l10) ? ($l27 - $l18) : $l27);
$l18 = $l18 + $l18;
$t158 = __loadF64($l6 + 272);
$l27 = $t158;
__storeF64($l6 + 240, ($l10) ? ($l18 + $l27) : $l27);
$t159 = __loadF64($l6 + 264);
$l27 = $t159;
__storeF64($l6 + 232, ($l10) ? ($l18 + $l27) : $l27);
$l10 = ($l3 + 408) & 0xFFFFFFFF;
F1385::run(($l6 + 344) & 0xFFFFFFFF, $l0, $l1, ($l6 + 216) & 0xFFFFFFFF, $l4, $l10);
do {
$t160 = __loadI328U($l6 + 344);
$t161 = ($t160 !== 1);
if ($t161) { break 1; }
__storeI328($l6, 0);
$t162 = __loadI32($l6 + 384);
$t163 = __loadI328U($l6 + 352);
$t164 = __loadF64($l6 + 360);
$t165 = __loadI328U($l6 + 368);
$t166 = __loadI32($l6 + 372);
F1757::run($l0, $l1, $l2, $l3, $l4, $t162, $l6, $t163, $t164, $t165, $t166);
break 4;
} while (false);
$t167 = __loadI64((($l3 + 416) & 0xFFFFFFFF));
$l14 = $t167;
$t168 = (((int)(($l14 === 0))) === 0);
if ($t168) { break 2; }
break 3;
} while (false);
$t169 = __loadI328U($l3 + 160);
$t170 = ($t169 === 0);
if ($t170) { break 2; }
F854::run(($l6 + 344) & 0xFFFFFFFF, $l0, $l1, ($l6 + 248) & 0xFFFFFFFF, $l4, ($l3 + 168) & 0xFFFFFFFF, $l18);
do {
$t171 = __loadI328U($l6 + 344);
$t172 = ($t171 !== 1);
if ($t172) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 128) & 0xFFFFFFFF, ($l6 + 352) & 0xFFFFFFFF, 88);
$t173 = __loadI32($l6 + 208);
$t174 = __loadI328U($l6 + 184);
$t175 = __loadF64($l6 + 192);
$t176 = __loadI328U($l6 + 200);
$t177 = __loadI32($l6 + 204);
F1757::run($l0, $l1, $l2, $l3, $l4, $t173, ($l6 + 128) & 0xFFFFFFFF, $t174, $t175, $t176, $t177);
break 3;
} while (false);
$t178 = __loadI64((($l3 + 232) & 0xFFFFFFFF));
$l14 = $t178;
$t179 = ($l14 === 0);
if ($t179) { break 2; }
$l10 = ($l3 + 224) & 0xFFFFFFFF;
} while (false);
$t180 = __loadI32($l10);
$t181 = __loadI32((((($t180 + (__mul32((($l14 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l10 = $t181;
__storeI32($l6 + 124, $l10);
$l10 = $l10 >> (24 & 31);
$t182 = ($l10 === 0);
if ($t182) { break 1; }
$t183 = __loadF64($l3 + 592);
$l18 = (__fdiv(((float)$l10), (255.0))) * $t183;
$t184 = (((int)(($l18 > (0.0)))) === 0);
if ($t184) { break 1; }
F98::run($l2, 1093989, 2);
do {
$t185 = (((int)(($l18 < (0.999)))) === 0);
if ($t185) { break 1; }
$t186 = F841::run($l0, $l1, 1.0, $l18);
F1394::run($l2, $t186);
} while (false);
F1416::run($l2, ($l6 + 124) & 0xFFFFFFFF);
F1756::run($l2, $l3);
F1399::run($l2, $l9, $l7, $l4);
F98::run($l2, 1094852, 4);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 560) & 0xFFFFFFFF;
}
}
