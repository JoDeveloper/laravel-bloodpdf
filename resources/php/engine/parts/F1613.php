<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1613 {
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
$l6 = ($__bloodpdfEngineG0 - 832) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
__storeI64($l6 + 816, 0);
__storeI64($l6 + 808, 4624971637328130867);
__storeI64($l6 + 800, 4624971637328130867);
__storeF64($l6 + 784, $l3);
__storeF64($l6 + 776, $l5);
__storeF64($l6 + 768, $l4);
__storeF64($l6 + 760, $l3);
__storeF64($l6 + 752, $l3);
__storeI64($l6 + 824, 0);
__storeF64($l6 + 792, $l3 * (0.5));
$l8 = ($l1 + 24) & 0xFFFFFFFF;
$l9 = 4278190080;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ($l8 + (__mul32((($l7 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l2 !== $l7);
if ($t0) { break 1; }
$l11 = ($l0 + 17) & 0xFFFFFFFF;
$l12 = ($l0 + 41) & 0xFFFFFFFF;
$l13 = ($l0 + 65) & 0xFFFFFFFF;
$l14 = ($l0 + 89) & 0xFFFFFFFF;
$l15 = ($l0 + 113) & 0xFFFFFFFF;
$l16 = ($l0 + 137) & 0xFFFFFFFF;
$l17 = ($l0 + 161) & 0xFFFFFFFF;
$l18 = ($l0 + 185) & 0xFFFFFFFF;
$l19 = ($l0 + 24) & 0xFFFFFFFF;
$l20 = ($l0 + 48) & 0xFFFFFFFF;
$l21 = ($l0 + 72) & 0xFFFFFFFF;
$l22 = ($l0 + 96) & 0xFFFFFFFF;
$l23 = ($l0 + 120) & 0xFFFFFFFF;
$l24 = ($l0 + 144) & 0xFFFFFFFF;
$l25 = ($l0 + 168) & 0xFFFFFFFF;
$l26 = ($l0 + 192) & 0xFFFFFFFF;
$l8 = ($l0 + 240) & 0xFFFFFFFF;
$l27 = ($l0 + 288) & 0xFFFFFFFF;
$l28 = ($l0 + 272) & 0xFFFFFFFF;
$l29 = ($l0 + 256) & 0xFFFFFFFF;
$l30 = ($l6 + 641) & 0xFFFFFFFF;
$l31 = ($l6 + 617) & 0xFFFFFFFF;
$l32 = ($l6 + 593) & 0xFFFFFFFF;
$l33 = ($l6 + 569) & 0xFFFFFFFF;
$l34 = ($l6 + 624) & 0xFFFFFFFF;
$l35 = ((($l6 + 544) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l36 = ($l6 + 576) & 0xFFFFFFFF;
$l37 = ($l6 + 87) & 0xFFFFFFFF;
$l38 = (($l6 + 544) & 0xFFFFFFFF) | 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t1 = ($l2 === 0);
if ($t1) { break 1; }
F1050::run(($l6 + 56) & 0xFFFFFFFF, $l1, 0, 0);
__storeI64($l6 + 176, 0);
__storeI64($l6 + 168, 6);
__storeI32($l6 + 164, 0);
__storeI32($l6 + 160, 266528);
$t2 = __loadI64($l6 + 72);
$l7 = $t2;
__storeI64($l6 + 744, $l7);
$t3 = __loadI64($l6 + 64);
__storeI64($l6 + 736, $t3);
$t4 = __loadI64($l6 + 56);
__storeI64($l6 + 728, $t4);
$l10 = ($l1 + 24) & 0xFFFFFFFF;
do {
$t5 = F165::run(($l6 + 728) & 0xFFFFFFFF, ($l6 + 160) & 0xFFFFFFFF);
$t6 = (($t5 & 1) === 0);
if ($t6) { break 1; }
$t7 = F57::run($l8, $l29, $l28, $l27, ($l6 + 728) & 0xFFFFFFFF, $l10, $l9, ($l6 + 752) & 0xFFFFFFFF);
$t8 = (($t7 & 1) === 0);
if ($t8) { break 1; }
$t9 = ($l7 < 1);
if ($t9) { break 4; }
F61::run(($l6 + 728) & 0xFFFFFFFF);
break 4;
} while (false);
__storeI64($l6 + 152, 0);
__storeI64($l6 + 144, 215);
__storeI32($l6 + 140, 0);
__storeI32($l6 + 136, 284445);
$t10 = F58::run(($l6 + 136) & 0xFFFFFFFF, ($l6 + 728) & 0xFFFFFFFF);
$l39 = $t10;
do {
$t11 = ($l7 < 1);
if ($t11) { break 1; }
F61::run(($l6 + 728) & 0xFFFFFFFF);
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
do {
do {
do {
do {
do {
$t12 = $l39;
if ($t12 === 0) { break 1; } elseif ($t12 === 1) { break 2; } elseif ($t12 === 2) { break 3; } elseif ($t12 === 3) { break 9; } elseif ($t12 === 4) { break 10; } elseif ($t12 === 5) { break 11; } elseif ($t12 === 6) { break 12; } elseif ($t12 === 7) { break 4; } elseif ($t12 === 8) { break 5; } elseif ($t12 === 9) { break 6; } elseif ($t12 === 10) { break 13; } elseif ($t12 === 11) { break 14; } elseif ($t12 === 12) { break 15; } elseif ($t12 === 13) { break 16; } elseif ($t12 === 14) { break 7; } elseif ($t12 === 15) { break 8; } elseif ($t12 === 16) { break 8; } else { break 19; }
} while (false);
F1805::run(($l6 + 544) & 0xFFFFFFFF, $l10, ($l6 + 752) & 0xFFFFFFFF);
$t13 = __loadI32($l33);
__storeI32($l6 + 720, $t13);
$t14 = __loadI32($l33 + 3);
__storeI32($l6 + 723, $t14);
$t15 = __loadI64($l36);
__storeI64($l6 + 704, $t15);
$t16 = __loadI64($l36 + 8);
__storeI64($l6 + 712, $t16);
$t17 = __loadI32($l32);
__storeI32($l6 + 696, $t17);
$t18 = __loadI32($l32 + 3);
__storeI32($l6 + 699, $t18);
$t19 = __loadI64($l35);
__storeI64($l6 + 680, $t19);
$t20 = __loadI64($l35 + 8);
__storeI64($l6 + 688, $t20);
$t21 = __loadF64($l6 + 560);
$l3 = $t21;
$t22 = __loadF64($l6 + 552);
$l5 = $t22;
$t23 = __loadI328U($l6 + 568);
$l39 = $t23;
$t24 = __loadI328U($l6 + 592);
$l40 = $t24;
$t25 = __loadI328U($l6 + 544);
$l10 = $t25;
$t26 = __loadI32($l31);
__storeI32($l6 + 672, $t26);
$t27 = __loadI32($l31 + 3);
__storeI32($l6 + 675, $t27);
$t28 = __loadI64($l34);
__storeI64($l6 + 656, $t28);
$t29 = __loadI64($l34 + 8);
__storeI64($l6 + 664, $t29);
$t30 = __loadI32($l30);
__storeI32($l6 + 648, $t30);
$t31 = __loadI32($l30 + 3);
__storeI32($l6 + 651, $t31);
$t32 = ($l10 !== 1);
if ($t32) { break 18; }
do {
$t33 = (($l39 & 255) === 0);
if ($t33) { break 1; }
__storeF64($l0, $l5);
__storeI328($l0 + 16, $l39);
$t34 = __loadI32($l6 + 720);
__storeI32($l11, $t34);
$t35 = __loadI32($l6 + 723);
__storeI32($l11 + 3, $t35);
__storeF64($l0 + 8, $l3);
} while (false);
do {
$t36 = (($l40 & 255) === 0);
if ($t36) { break 1; }
$t37 = __loadI64($l6 + 712);
__storeI64($l19 + 8, $t37);
$t38 = __loadI64($l6 + 704);
__storeI64($l19, $t38);
__storeI328($l0 + 40, $l40);
$t39 = __loadI32($l6 + 696);
__storeI32($l12, $t39);
$t40 = __loadI32($l6 + 699);
__storeI32($l12 + 3, $t40);
} while (false);
do {
$t41 = __loadI328U($l6 + 616);
$l10 = $t41;
$t42 = (($l10 & 255) === 0);
if ($t42) { break 1; }
$t43 = __loadI64($l6 + 688);
__storeI64($l20 + 8, $t43);
$t44 = __loadI64($l6 + 680);
__storeI64($l20, $t44);
__storeI328($l0 + 64, $l10);
$t45 = __loadI32($l6 + 672);
__storeI32($l13, $t45);
$t46 = __loadI32($l6 + 675);
__storeI32($l13 + 3, $t46);
} while (false);
$t47 = __loadI328U($l6 + 640);
$l10 = $t47;
$t48 = (($l10 & 255) === 0);
if ($t48) { break 18; }
$t49 = __loadI64($l6 + 664);
__storeI64($l21 + 8, $t49);
$t50 = __loadI64($l6 + 656);
__storeI64($l21, $t50);
__storeI328($l0 + 88, $l10);
$t51 = __loadI32($l6 + 648);
__storeI32($l14, $t51);
$t52 = __loadI32($l6 + 651);
__storeI32($l14 + 3, $t52);
break 18;
} while (false);
__storeI328($l6 + 536, 0);
__storeI64($l6 + 528, 0);
__storeI64($l6 + 520, 0);
__storeI64($l6 + 496, 0);
__storeI64($l6 + 504, 0);
__storeI328($l6 + 512, 0);
F1809::run(($l6 + 520) & 0xFFFFFFFF, ($l6 + 496) & 0xFFFFFFFF, $l10, ($l6 + 752) & 0xFFFFFFFF);
do {
$t53 = __loadI328U($l6 + 536);
$t54 = ($t53 === 0);
if ($t54) { break 1; }
$t55 = __loadI64($l6 + 536);
__storeI64($l21 + 16, $t55);
$t56 = __loadI64($l6 + 528);
__storeI64($l21 + 8, $t56);
$t57 = __loadI64($l6 + 520);
__storeI64($l21, $t57);
} while (false);
$t58 = __loadI328U($l6 + 512);
$t59 = ($t58 === 0);
if ($t59) { break 17; }
$t60 = __loadI64($l6 + 512);
__storeI64($l19 + 16, $t60);
$t61 = __loadI64($l6 + 504);
__storeI64($l19 + 8, $t61);
$t62 = __loadI64($l6 + 496);
__storeI64($l19, $t62);
break 17;
} while (false);
__storeI328($l6 + 488, 0);
__storeI64($l6 + 480, 0);
__storeI64($l6 + 472, 0);
__storeI64($l6 + 448, 0);
__storeI64($l6 + 456, 0);
__storeI328($l6 + 464, 0);
F1809::run(($l6 + 472) & 0xFFFFFFFF, ($l6 + 448) & 0xFFFFFFFF, $l10, ($l6 + 752) & 0xFFFFFFFF);
do {
$t63 = __loadI328U($l6 + 488);
$t64 = ($t63 === 0);
if ($t64) { break 1; }
$t65 = __loadI64($l6 + 488);
__storeI64($l0 + 16, $t65);
$t66 = __loadI64($l6 + 480);
__storeI64($l0 + 8, $t66);
$t67 = __loadI64($l6 + 472);
__storeI64($l0, $t67);
} while (false);
$t68 = __loadI328U($l6 + 464);
$t69 = ($t68 === 0);
if ($t69) { break 16; }
$t70 = __loadI64($l6 + 464);
__storeI64($l20 + 16, $t70);
$t71 = __loadI64($l6 + 456);
__storeI64($l20 + 8, $t71);
$t72 = __loadI64($l6 + 448);
__storeI64($l20, $t72);
break 16;
} while (false);
F1805::run(($l6 + 544) & 0xFFFFFFFF, $l10, ($l6 + 752) & 0xFFFFFFFF);
$t73 = __loadI32($l33);
__storeI32($l6 + 408, $t73);
$t74 = __loadI32($l33 + 3);
__storeI32($l6 + 411, $t74);
$t75 = __loadI64($l36);
__storeI64($l6 + 392, $t75);
$t76 = __loadI64($l36 + 8);
__storeI64($l6 + 400, $t76);
$t77 = __loadI32($l32);
__storeI32($l6 + 384, $t77);
$t78 = __loadI32($l32 + 3);
__storeI32($l6 + 387, $t78);
$t79 = __loadI64($l35);
__storeI64($l6 + 368, $t79);
$t80 = __loadI64($l35 + 8);
__storeI64($l6 + 376, $t80);
$t81 = __loadF64($l6 + 560);
$l3 = $t81;
$t82 = __loadF64($l6 + 552);
$l5 = $t82;
$t83 = __loadI328U($l6 + 568);
$l39 = $t83;
$t84 = __loadI328U($l6 + 592);
$l40 = $t84;
$t85 = __loadI328U($l6 + 544);
$l10 = $t85;
$t86 = __loadI32($l31);
__storeI32($l6 + 360, $t86);
$t87 = __loadI32($l31 + 3);
__storeI32($l6 + 363, $t87);
$t88 = __loadI64($l34);
__storeI64($l6 + 344, $t88);
$t89 = __loadI64($l34 + 8);
__storeI64($l6 + 352, $t89);
$t90 = __loadI32($l30);
__storeI32($l6 + 336, $t90);
$t91 = __loadI32($l30 + 3);
__storeI32($l6 + 339, $t91);
$t92 = ($l10 !== 1);
if ($t92) { break 15; }
do {
$t93 = (($l39 & 255) === 0);
if ($t93) { break 1; }
__storeF64($l0 + 96, $l5);
__storeI328($l0 + 112, $l39);
$t94 = __loadI32($l6 + 408);
__storeI32($l15, $t94);
$t95 = __loadI32($l6 + 411);
__storeI32($l15 + 3, $t95);
__storeF64($l0 + 104, $l3);
} while (false);
do {
$t96 = (($l40 & 255) === 0);
if ($t96) { break 1; }
$t97 = __loadI64($l6 + 400);
__storeI64($l23 + 8, $t97);
$t98 = __loadI64($l6 + 392);
__storeI64($l23, $t98);
__storeI328($l0 + 136, $l40);
$t99 = __loadI32($l6 + 384);
__storeI32($l16, $t99);
$t100 = __loadI32($l6 + 387);
__storeI32($l16 + 3, $t100);
} while (false);
do {
$t101 = __loadI328U($l6 + 616);
$l10 = $t101;
$t102 = (($l10 & 255) === 0);
if ($t102) { break 1; }
$t103 = __loadI64($l6 + 376);
__storeI64($l24 + 8, $t103);
$t104 = __loadI64($l6 + 368);
__storeI64($l24, $t104);
__storeI328($l0 + 160, $l10);
$t105 = __loadI32($l6 + 360);
__storeI32($l17, $t105);
$t106 = __loadI32($l6 + 363);
__storeI32($l17 + 3, $t106);
} while (false);
$t107 = __loadI328U($l6 + 640);
$l10 = $t107;
$t108 = (($l10 & 255) === 0);
if ($t108) { break 15; }
$t109 = __loadI64($l6 + 352);
__storeI64($l25 + 8, $t109);
$t110 = __loadI64($l6 + 344);
__storeI64($l25, $t110);
__storeI328($l0 + 184, $l10);
$t111 = __loadI32($l6 + 336);
__storeI32($l18, $t111);
$t112 = __loadI32($l6 + 339);
__storeI32($l18 + 3, $t112);
break 15;
} while (false);
__storeI328($l6 + 328, 0);
__storeI64($l6 + 320, 0);
__storeI64($l6 + 312, 0);
__storeI64($l6 + 288, 0);
__storeI64($l6 + 296, 0);
__storeI328($l6 + 304, 0);
F1809::run(($l6 + 312) & 0xFFFFFFFF, ($l6 + 288) & 0xFFFFFFFF, $l10, ($l6 + 752) & 0xFFFFFFFF);
do {
$t113 = __loadI328U($l6 + 328);
$t114 = ($t113 === 0);
if ($t114) { break 1; }
$t115 = __loadI64($l6 + 328);
__storeI64($l25 + 16, $t115);
$t116 = __loadI64($l6 + 320);
__storeI64($l25 + 8, $t116);
$t117 = __loadI64($l6 + 312);
__storeI64($l25, $t117);
} while (false);
$t118 = __loadI328U($l6 + 304);
$t119 = ($t118 === 0);
if ($t119) { break 14; }
$t120 = __loadI64($l6 + 304);
__storeI64($l23 + 16, $t120);
$t121 = __loadI64($l6 + 296);
__storeI64($l23 + 8, $t121);
$t122 = __loadI64($l6 + 288);
__storeI64($l23, $t122);
break 14;
} while (false);
__storeI328($l6 + 280, 0);
__storeI64($l6 + 272, 0);
__storeI64($l6 + 264, 0);
__storeI64($l6 + 240, 0);
__storeI64($l6 + 248, 0);
__storeI328($l6 + 256, 0);
F1809::run(($l6 + 264) & 0xFFFFFFFF, ($l6 + 240) & 0xFFFFFFFF, $l10, ($l6 + 752) & 0xFFFFFFFF);
do {
$t123 = __loadI328U($l6 + 280);
$t124 = ($t123 === 0);
if ($t124) { break 1; }
$t125 = __loadI64($l6 + 280);
__storeI64($l22 + 16, $t125);
$t126 = __loadI64($l6 + 272);
__storeI64($l22 + 8, $t126);
$t127 = __loadI64($l6 + 264);
__storeI64($l22, $t127);
} while (false);
$t128 = __loadI328U($l6 + 256);
$t129 = ($t128 === 0);
if ($t129) { break 13; }
$t130 = __loadI64($l6 + 256);
__storeI64($l24 + 16, $t130);
$t131 = __loadI64($l6 + 248);
__storeI64($l24 + 8, $t131);
$t132 = __loadI64($l6 + 240);
__storeI64($l24, $t132);
break 13;
} while (false);
F59::run(($l6 + 32) & 0xFFFFFFFF, $l10);
$t133 = __loadI64($l6 + 48);
$l41 = $t133;
__storeI64($l6 + 128, $l41);
$t134 = __loadI64($l6 + 40);
__storeI64($l6 + 120, $t134);
$t135 = __loadI64($l6 + 32);
__storeI64($l6 + 112, $t135);
F60::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 112) & 0xFFFFFFFF);
$t136 = __loadI64($l6 + 24);
$l7 = $t136;
$t137 = __loadI64($l6 + 16);
$l42 = $t137;
$t138 = __loadI32($l6 + 12);
$l40 = $t138;
$t139 = __loadI32($l6 + 8);
$l39 = $t139;
do {
$t140 = ($l41 < 1);
if ($t140) { break 1; }
F61::run(($l6 + 112) & 0xFFFFFFFF);
} while (false);
__storeI32($l6 + 188, $l40);
__storeI32($l6 + 184, $l39);
__storeI64($l6 + 200, $l7);
__storeI64($l6 + 192, $l42);
$l40 = 0;
do {
$l43 = (int)(($l7 < -6917529027641081856));
$t141 = ((($l43) ? ((__shru64($l7, 56)) & 31) : $l42) !== 4);
if ($t141) { break 1; }
$t142 = __loadI32((($l43) ? (($l6 + 184) & 0xFFFFFFFF) : $l39));
$l40 = (int)(($t142 === 1701736302));
} while (false);
do {
$t143 = ($l7 < 1);
if ($t143) { break 1; }
F61::run(($l6 + 184) & 0xFFFFFFFF);
} while (false);
do {
$t144 = ($l40 === 0);
if ($t144) { break 1; }
__storeI64($l26 + 8, 0);
__storeI64($l26, 0);
__storeI328($l0 + 208, 4);
break 13;
} while (false);
F82::run(($l6 + 544) & 0xFFFFFFFF, $l10, ($l6 + 752) & 0xFFFFFFFF);
$t145 = __loadI64($l38);
__storeI64($l6 + 80, $t145);
$t146 = __loadI64($l38 + 8);
__storeI64($l6 + 88, $t146);
$t147 = __loadI64($l38 + 16);
__storeI64($l6 + 96, $t147);
$t148 = __loadI64($l38 + 23);
__storeI64($l6 + 103, $t148);
$t149 = __loadI328U($l6 + 544);
$t150 = ($t149 !== 1);
if ($t150) { break 12; }
$t151 = __loadI64($l37 + 16);
__storeI64($l26 + 16, $t151);
$t152 = __loadI64($l37 + 8);
__storeI64($l26 + 8, $t152);
$t153 = __loadI64($l37);
__storeI64($l26, $t153);
break 12;
} while (false);
$t154 = F1084::run($l10);
$l7 = $t154;
$t155 = (($l7 & 255) !== 1);
if ($t155) { break 11; }
__storeI6432($l0 + 304, __shru64($l7, 8));
break 11;
} while (false);
F82::run(($l6 + 544) & 0xFFFFFFFF, $l10, ($l6 + 752) & 0xFFFFFFFF);
$t156 = __loadI32($l33);
__storeI32($l6 + 440, $t156);
$t157 = __loadI32($l33 + 3);
__storeI32($l6 + 443, $t157);
$t158 = __loadI328U($l6 + 544);
$t159 = ($t158 !== 1);
if ($t159) { break 10; }
$t160 = __loadI328U($l6 + 568);
$l10 = $t160;
$t161 = (($l10 & 255) === 0);
if ($t161) { break 10; }
$t162 = __loadF64($l6 + 560);
$l3 = $t162;
$t163 = __loadF64($l6 + 552);
__storeF64($l0, $t163);
__storeI328($l0 + 16, $l10);
$t164 = __loadI32($l6 + 440);
__storeI32($l11, $t164);
$t165 = __loadI32($l6 + 443);
__storeI32($l11 + 3, $t165);
__storeF64($l0 + 8, $l3);
break 10;
} while (false);
F82::run(($l6 + 544) & 0xFFFFFFFF, $l10, ($l6 + 752) & 0xFFFFFFFF);
$t166 = __loadI32($l33);
__storeI32($l6 + 432, $t166);
$t167 = __loadI32($l33 + 3);
__storeI32($l6 + 435, $t167);
$t168 = __loadI328U($l6 + 544);
$t169 = ($t168 !== 1);
if ($t169) { break 9; }
$t170 = __loadI328U($l6 + 568);
$l10 = $t170;
$t171 = (($l10 & 255) === 0);
if ($t171) { break 9; }
$t172 = __loadF64($l6 + 560);
$l3 = $t172;
$t173 = __loadF64($l6 + 552);
__storeF64($l0 + 24, $t173);
__storeI328($l0 + 40, $l10);
$t174 = __loadI32($l6 + 432);
__storeI32($l12, $t174);
$t175 = __loadI32($l6 + 435);
__storeI32($l12 + 3, $t175);
__storeF64($l0 + 32, $l3);
break 9;
} while (false);
F82::run(($l6 + 544) & 0xFFFFFFFF, $l10, ($l6 + 752) & 0xFFFFFFFF);
$t176 = __loadI32($l33);
__storeI32($l6 + 424, $t176);
$t177 = __loadI32($l33 + 3);
__storeI32($l6 + 427, $t177);
$t178 = __loadI328U($l6 + 544);
$t179 = ($t178 !== 1);
if ($t179) { break 8; }
$t180 = __loadI328U($l6 + 568);
$l10 = $t180;
$t181 = (($l10 & 255) === 0);
if ($t181) { break 8; }
$t182 = __loadF64($l6 + 560);
$l3 = $t182;
$t183 = __loadF64($l6 + 552);
__storeF64($l0 + 48, $t183);
__storeI328($l0 + 64, $l10);
$t184 = __loadI32($l6 + 424);
__storeI32($l13, $t184);
$t185 = __loadI32($l6 + 427);
__storeI32($l13 + 3, $t185);
__storeF64($l0 + 56, $l3);
break 8;
} while (false);
F82::run(($l6 + 544) & 0xFFFFFFFF, $l10, ($l6 + 752) & 0xFFFFFFFF);
$t186 = __loadI32($l33);
__storeI32($l6 + 416, $t186);
$t187 = __loadI32($l33 + 3);
__storeI32($l6 + 419, $t187);
$t188 = __loadI328U($l6 + 544);
$t189 = ($t188 !== 1);
if ($t189) { break 7; }
$t190 = __loadI328U($l6 + 568);
$l10 = $t190;
$t191 = (($l10 & 255) === 0);
if ($t191) { break 7; }
$t192 = __loadF64($l6 + 560);
$l3 = $t192;
$t193 = __loadF64($l6 + 552);
__storeF64($l0 + 72, $t193);
__storeI328($l0 + 88, $l10);
$t194 = __loadI32($l6 + 416);
__storeI32($l14, $t194);
$t195 = __loadI32($l6 + 419);
__storeI32($l14 + 3, $t195);
__storeF64($l0 + 80, $l3);
break 7;
} while (false);
F82::run(($l6 + 544) & 0xFFFFFFFF, $l10, ($l6 + 752) & 0xFFFFFFFF);
$t196 = __loadI32($l33);
__storeI32($l6 + 232, $t196);
$t197 = __loadI32($l33 + 3);
__storeI32($l6 + 235, $t197);
$t198 = __loadI328U($l6 + 544);
$t199 = ($t198 !== 1);
if ($t199) { break 6; }
$t200 = __loadI328U($l6 + 568);
$l10 = $t200;
$t201 = (($l10 & 255) === 0);
if ($t201) { break 6; }
$t202 = __loadF64($l6 + 560);
$l3 = $t202;
$t203 = __loadF64($l6 + 552);
__storeF64($l0 + 96, $t203);
__storeI328($l0 + 112, $l10);
$t204 = __loadI32($l6 + 232);
__storeI32($l15, $t204);
$t205 = __loadI32($l6 + 235);
__storeI32($l15 + 3, $t205);
__storeF64($l0 + 104, $l3);
break 6;
} while (false);
F82::run(($l6 + 544) & 0xFFFFFFFF, $l10, ($l6 + 752) & 0xFFFFFFFF);
$t206 = __loadI32($l33);
__storeI32($l6 + 224, $t206);
$t207 = __loadI32($l33 + 3);
__storeI32($l6 + 227, $t207);
$t208 = __loadI328U($l6 + 544);
$t209 = ($t208 !== 1);
if ($t209) { break 5; }
$t210 = __loadI328U($l6 + 568);
$l10 = $t210;
$t211 = (($l10 & 255) === 0);
if ($t211) { break 5; }
$t212 = __loadF64($l6 + 560);
$l3 = $t212;
$t213 = __loadF64($l6 + 552);
__storeF64($l0 + 120, $t213);
__storeI328($l0 + 136, $l10);
$t214 = __loadI32($l6 + 224);
__storeI32($l16, $t214);
$t215 = __loadI32($l6 + 227);
__storeI32($l16 + 3, $t215);
__storeF64($l0 + 128, $l3);
break 5;
} while (false);
F82::run(($l6 + 544) & 0xFFFFFFFF, $l10, ($l6 + 752) & 0xFFFFFFFF);
$t216 = __loadI32($l33);
__storeI32($l6 + 216, $t216);
$t217 = __loadI32($l33 + 3);
__storeI32($l6 + 219, $t217);
$t218 = __loadI328U($l6 + 544);
$t219 = ($t218 !== 1);
if ($t219) { break 4; }
$t220 = __loadI328U($l6 + 568);
$l10 = $t220;
$t221 = (($l10 & 255) === 0);
if ($t221) { break 4; }
$t222 = __loadF64($l6 + 560);
$l3 = $t222;
$t223 = __loadF64($l6 + 552);
__storeF64($l0 + 144, $t223);
__storeI328($l0 + 160, $l10);
$t224 = __loadI32($l6 + 216);
__storeI32($l17, $t224);
$t225 = __loadI32($l6 + 219);
__storeI32($l17 + 3, $t225);
__storeF64($l0 + 152, $l3);
break 4;
} while (false);
F82::run(($l6 + 544) & 0xFFFFFFFF, $l10, ($l6 + 752) & 0xFFFFFFFF);
$t226 = __loadI32($l33);
__storeI32($l6 + 208, $t226);
$t227 = __loadI32($l33 + 3);
__storeI32($l6 + 211, $t227);
$t228 = __loadI328U($l6 + 544);
$t229 = ($t228 !== 1);
if ($t229) { break 3; }
$t230 = __loadI328U($l6 + 568);
$l10 = $t230;
$t231 = $l10 & 255;
if ($t231) { break 2; }
break 3;
} while (false);
$__bloodpdfEngineG0 = ($l6 + 832) & 0xFFFFFFFF;
return;
} while (false);
$t232 = __loadF64($l6 + 560);
$l3 = $t232;
$t233 = __loadF64($l6 + 552);
__storeF64($l0 + 168, $t233);
__storeI328($l0 + 184, $l10);
$t234 = __loadI32($l6 + 208);
__storeI32($l18, $t234);
$t235 = __loadI32($l6 + 211);
__storeI32($l18 + 3, $t235);
__storeF64($l0 + 176, $l3);
} while (false);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t236 = __loadI64((($l10 + 4294967288) & 0xFFFFFFFF));
$l42 = $t236;
$t237 = __loadI64((($l10 + 4294967280) & 0xFFFFFFFF));
$l39 = (int)(($l42 < -6917529027641081856));
$t238 = ((($l39) ? ((__shru64($l42, 56)) & 31) : $t237) !== 5);
if ($t238) { break 1; }
$l33 = ($l10 + 4294967272) & 0xFFFFFFFF;
$t239 = __loadI32($l33);
$t240 = F20::run(($l39) ? $l33 : $t239, 266142, 5);
$t241 = $t240;
if ($t241) { break 1; }
$t242 = F1084::run($l10);
$l42 = $t242;
$t243 = (($l42 & 255) === 1);
if ($t243) { break 2; }
} while (false);
$l7 = __add64($l7, 1);
$l10 = ($l10 + 56) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l7 = __add64($l7, 1);
$l9 = ((__shru64($l42, 8)) & 0xFFFFFFFF);
continue 1;
}
}
}
