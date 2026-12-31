<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1817 {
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
$l4 = ($__bloodpdfEngineG0 - 768) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F64::run(($l4 + 744) & 0xFFFFFFFF, $l1);
do {
do {
do {
$t0 = __loadI64($l4 + 752);
$l5 = $t0;
$t1 = (((int)(($l5 === 0))) === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l4 + 744);
$t3 = __loadI64($l4 + 760);
F69::run($t2, 0, $t3);
break 2;
} while (false);
$l6 = ((($l4 + 184) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l7 = ((($l4 + 248) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l8 = ((($l4 + 280) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
__storeI328($l4 + 712, 0);
$l9 = 400;
$t4 = __loadI32($l4 + 744);
$l10 = $t4;
$l11 = 0;
$l12 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = (__ltu64($l5, $l11)) ? $l11 : $l5;
$l1 = ($l10 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t5 = ($l14 === $l11);
if ($t5) { break 1; }
$t6 = __loadI64($l1 + 16);
$l15 = $t6;
__storeI64($l4 + 360, $l15);
$t7 = __loadI64($l1 + 8);
__storeI64($l4 + 352, $t7);
$t8 = __loadI64($l1);
__storeI64($l4 + 344, $t8);
do {
do {
$t9 = ($l15 > 0);
if ($t9) { break 1; }
$t10 = ($l15 !== -5764607523034234880);
if ($t10) { break 2; }
} while (false);
F179::run(($l4 + 344) & 0xFFFFFFFF);
} while (false);
$t11 = __loadI64($l4 + 360);
__storeI64($l4 + 704, $t11);
$t12 = __loadI64($l4 + 352);
__storeI64($l4 + 696, $t12);
$t13 = __loadI64($l4 + 344);
__storeI64($l4 + 688, $t13);
F60::run(($l4 + 160) & 0xFFFFFFFF, ($l4 + 344) & 0xFFFFFFFF);
$t14 = __loadI64($l4 + 176);
$l15 = $t14;
__storeI64($l4 + 680, $l15);
$t15 = __loadI64($l4 + 168);
$l16 = $t15;
__storeI64($l4 + 672, $l16);
$t16 = __loadI32($l4 + 164);
__storeI32($l4 + 668, $t16);
$t17 = __loadI32($l4 + 160);
$l17 = $t17;
__storeI32($l4 + 664, $l17);
do {
$l18 = (int)(($l15 < -6917529027641081856));
$l16 = __add64((($l18) ? ((__shru64($l15, 56)) & 31) : $l16), -6);
$t18 = __ltu64(4, $l16);
if ($t18) { break 1; }
$l17 = ($l18) ? (($l4 + 664) & 0xFFFFFFFF) : $l17;
do {
do {
do {
do {
$t19 = ($l16 & 0xFFFFFFFF);
if ($t19 === 0) { break 1; } elseif ($t19 === 1) { break 2; } elseif ($t19 === 2) { break 5; } elseif ($t19 === 3) { break 5; } elseif ($t19 === 4) { break 4; } else { break 1; }
} while (false);
$t20 = F20::run($l17, 272252, 6);
$t21 = $t20;
if ($t21) { break 2; }
do {
$t22 = ($l15 < 1);
if ($t22) { break 1; }
F61::run(($l4 + 664) & 0xFFFFFFFF);
} while (false);
$l13 = 1;
$t23 = __loadI64($l4 + 704);
$t24 = ($t23 < 1);
if ($t24) { break 16; }
break 15;
} while (false);
$t25 = F20::run($l17, 269907, 7);
$t26 = $t25;
if ($t26) { break 3; }
do {
$t27 = ($l15 < 1);
if ($t27) { break 1; }
F61::run(($l4 + 664) & 0xFFFFFFFF);
} while (false);
$l13 = 2;
$t28 = __loadI64($l4 + 704);
$t29 = ($t28 >= 1);
if ($t29) { break 14; }
break 15;
} while (false);
$t30 = F20::run($l17, 268421, 6);
$t31 = $t30;
if ($t31) { break 2; }
do {
$t32 = ($l15 < 1);
if ($t32) { break 1; }
F61::run(($l4 + 664) & 0xFFFFFFFF);
} while (false);
$t33 = __loadI64($l4 + 704);
$t34 = ($t33 < 1);
if ($t34) { break 11; }
break 10;
} while (false);
$t35 = F20::run($l17, 265480, 10);
$t36 = $t35;
if ($t36) { break 1; }
do {
$t37 = ($l15 < 1);
if ($t37) { break 1; }
F61::run(($l4 + 664) & 0xFFFFFFFF);
} while (false);
do {
$t38 = __loadI64($l4 + 704);
$t39 = ($t38 < 1);
if ($t39) { break 1; }
F61::run(($l4 + 688) & 0xFFFFFFFF);
} while (false);
$l11 = __add64($l11, 1);
$l12 = 1;
continue 14;
} while (false);
__storeI64($l4 + 480, 0);
__storeI64($l4 + 472, 57);
__storeI32($l4 + 468, 0);
__storeI32($l4 + 464, 300031);
do {
$t40 = F1018::run(($l4 + 464) & 0xFFFFFFFF, ($l4 + 664) & 0xFFFFFFFF);
$t41 = (($t40 & 1) === 0);
if ($t41) { break 1; }
do {
$t42 = __loadI64($l4 + 704);
$t43 = ($t42 < 1);
if ($t43) { break 1; }
F61::run(($l4 + 688) & 0xFFFFFFFF);
} while (false);
$t44 = F700::run(($l4 + 664) & 0xFFFFFFFF, $l3);
$l9 = $t44;
$t45 = __loadI64($l4 + 680);
$t46 = ($t45 < 1);
if ($t46) { break 13; }
F61::run(($l4 + 664) & 0xFFFFFFFF);
break 13;
} while (false);
__storeI64($l4 + 456, 0);
__storeI64($l4 + 448, 111);
__storeI32($l4 + 444, 0);
__storeI32($l4 + 440, 298246);
$t47 = F1018::run(($l4 + 440) & 0xFFFFFFFF, ($l4 + 664) & 0xFFFFFFFF);
$l17 = $t47;
do {
$t48 = __loadI64($l4 + 680);
$t49 = ($t48 < 1);
if ($t49) { break 1; }
F61::run(($l4 + 664) & 0xFFFFFFFF);
} while (false);
do {
$t50 = (($l17 & 1) === 0);
if ($t50) { break 1; }
$t51 = __loadI64($l4 + 704);
$t52 = ($t51 >= 1);
if ($t52) { break 9; }
break 10;
} while (false);
F687::run(($l4 + 640) & 0xFFFFFFFF, ($l4 + 688) & 0xFFFFFFFF, 47);
do {
$t53 = __loadI64($l4 + 704);
$t54 = ($t53 < 1);
if ($t54) { break 1; }
F61::run(($l4 + 688) & 0xFFFFFFFF);
} while (false);
$t55 = __loadI64($l4 + 648);
$l15 = $t55;
$t56 = ($l15 === 0);
if ($t56) { break 3; }
$t57 = __loadI32($l4 + 640);
$l1 = $t57;
F59::run(($l4 + 136) & 0xFFFFFFFF, $l1);
$t58 = __loadI64($l4 + 152);
__storeI64($l4 + 632, $t58);
$t59 = __loadI64($l4 + 144);
__storeI64($l4 + 624, $t59);
$t60 = __loadI64($l4 + 136);
__storeI64($l4 + 616, $t60);
F213::run(($l4 + 120) & 0xFFFFFFFF, ($l4 + 616) & 0xFFFFFFFF, $l2);
$t61 = __loadI64($l4 + 128);
$l14 = $t61;
$t62 = __loadI64($l4 + 120);
$l16 = $t62;
do {
$t63 = __loadI64($l4 + 632);
$t64 = ($t63 < 1);
if ($t64) { break 1; }
F61::run(($l4 + 616) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
do {
$t65 = ($l16 !== 1);
if ($t65) { break 1; }
$t66 = ($l15 === 1);
if ($t66) { break 2; }
F59::run(($l4 + 96) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t67 = __loadI64($l4 + 112);
$l16 = $t67;
__storeI64($l4 + 608, $l16);
$t68 = __loadI64($l4 + 104);
$l19 = $t68;
__storeI64($l4 + 600, $l19);
$t69 = __loadI64($l4 + 96);
__storeI64($l4 + 592, $t69);
$t70 = __loadI64($l4 + 656);
F69::run($l1, $l15, $t70);
$t71 = (((($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $l19) === 0);
if ($t71) { break 3; }
$t72 = __loadI64($l4 + 592);
__storeI64($l4 + 320, $t72);
$t73 = __loadI64($l4 + 600);
__storeI64($l4 + 328, $t73);
$t74 = __loadI64($l4 + 608);
$l15 = $t74;
__storeI64($l4 + 336, $l15);
__storeI328($l4 + 712, 1);
__storeI64($l4 + 736, $l15);
$t75 = __loadI64($l4 + 313);
__storeI64($l4 + 713, $t75);
$t76 = __loadI64($l4 + 321);
__storeI64($l4 + 721, $t76);
$t77 = __loadI64($l4 + 329);
__storeI64($l4 + 729, $t77);
$l15 = __add64($l11, 1);
break 6;
} while (false);
$t78 = __loadI64($l4 + 656);
F69::run($l1, $l15, $t78);
$t79 = __loadI64($l4 + 760);
F69::run($l10, $l5, $t79);
break 19;
} while (false);
$t80 = __loadI64($l4 + 656);
F69::run($l1, 1, $t80);
$l15 = __add64($l11, 1);
$t81 = !__ltu64($l15, $l5);
if ($t81) { break 4; }
do {
$l1 = ($l10 + (__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t82 = __loadI64($l1 + 16);
$l16 = $t82;
$t83 = __loadI64($l1 + 8);
$l17 = (int)(($l16 < -6917529027641081856));
$l16 = ($l17) ? ((__shru64($l16, 56)) & 31) : $t83;
$t84 = ($l16 !== 1);
if ($t84) { break 1; }
$t85 = __loadI32($l1);
$t86 = __loadI328U((($l17) ? $l1 : $t85));
$t87 = ($t86 === 47);
if ($t87) { break 3; }
} while (false);
__storeI64($l4 + 432, 0);
__storeI64($l4 + 424, 1);
__storeI32($l4 + 420, 0);
__storeI32($l4 + 416, 301518);
$t88 = F165::run($l1, ($l4 + 416) & 0xFFFFFFFF);
$t89 = (($t88 & 1) === 0);
if ($t89) { break 4; }
F78::run(($l4 + 72) & 0xFFFFFFFF, $l1, 1, $l16);
$t90 = __loadI64($l4 + 88);
__storeI64($l4 + 408, $t90);
$t91 = __loadI64($l4 + 80);
__storeI64($l4 + 400, $t91);
$t92 = __loadI64($l4 + 72);
__storeI64($l4 + 392, $t92);
F59::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 392) & 0xFFFFFFFF);
$t93 = __loadI64($l4 + 64);
$l15 = $t93;
__storeI64($l4 + 584, $l15);
$t94 = __loadI64($l4 + 56);
$l16 = $t94;
__storeI64($l4 + 576, $l16);
$t95 = __loadI64($l4 + 48);
__storeI64($l4 + 568, $t95);
do {
$t96 = __loadI64($l4 + 408);
$t97 = ($t96 < 1);
if ($t97) { break 1; }
F61::run(($l4 + 392) & 0xFFFFFFFF);
} while (false);
$t98 = (((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $l16) === 0);
if ($t98) { break 3; }
$t99 = __loadI64($l4 + 568);
__storeI64($l4 + 224, $t99);
$t100 = __loadI64($l4 + 576);
__storeI64($l4 + 232, $t100);
$t101 = __loadI64($l4 + 584);
$l15 = $t101;
__storeI64($l4 + 240, $l15);
__storeI328($l4 + 712, 1);
__storeI64($l4 + 736, $l15);
$t102 = __loadI64($l4 + 217);
__storeI64($l4 + 713, $t102);
$t103 = __loadI64($l4 + 225);
__storeI64($l4 + 721, $t103);
$t104 = __loadI64($l4 + 233);
__storeI64($l4 + 729, $t104);
$l15 = __add64($l11, 2);
break 4;
} while (false);
do {
$t105 = ($l16 < 1);
if ($t105) { break 1; }
F61::run(($l4 + 592) & 0xFFFFFFFF);
} while (false);
do {
$l15 = __add64($l11, 1);
$t106 = !__ltu64($l15, $l5);
if ($t106) { break 1; }
$l1 = ($l10 + (__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t107 = __loadI64($l1 + 16);
__storeI64($l8 + 16, $t107);
$t108 = __loadI64($l1 + 8);
__storeI64($l8 + 8, $t108);
$t109 = __loadI64($l1);
__storeI64($l8, $t109);
do {
do {
$t110 = __loadI64($l4 + 304);
$l15 = $t110;
$t111 = ($l15 > 0);
if ($t111) { break 1; }
$t112 = ($l15 !== -5764607523034234880);
if ($t112) { break 2; }
} while (false);
F179::run($l8);
} while (false);
__storeI328($l4 + 280, 1);
$t113 = __loadI64($l4 + 288);
__storeI64($l4 + 720, $t113);
$t114 = __loadI64($l4 + 296);
__storeI64($l4 + 728, $t114);
$t115 = __loadI64($l4 + 304);
__storeI64($l4 + 736, $t115);
$t116 = __loadI64($l4 + 280);
__storeI64($l4 + 712, $t116);
$l15 = __add64($l11, 2);
break 4;
} while (false);
$t117 = __loadI64($l4 + 760);
F69::run($l10, $l5, $t117);
break 17;
} while (false);
do {
$l15 = __add64($l11, 2);
$t118 = !__ltu64($l15, $l5);
if ($t118) { break 1; }
$l1 = ($l10 + (__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t119 = __loadI64($l1 + 16);
__storeI64($l7 + 16, $t119);
$t120 = __loadI64($l1 + 8);
__storeI64($l7 + 8, $t120);
$t121 = __loadI64($l1);
__storeI64($l7, $t121);
do {
do {
$t122 = __loadI64($l4 + 272);
$l15 = $t122;
$t123 = ($l15 > 0);
if ($t123) { break 1; }
$t124 = ($l15 !== -5764607523034234880);
if ($t124) { break 2; }
} while (false);
F179::run($l7);
} while (false);
__storeI328($l4 + 248, 1);
$t125 = __loadI64($l4 + 256);
__storeI64($l4 + 720, $t125);
$t126 = __loadI64($l4 + 264);
__storeI64($l4 + 728, $t126);
$t127 = __loadI64($l4 + 272);
__storeI64($l4 + 736, $t127);
$t128 = __loadI64($l4 + 248);
__storeI64($l4 + 712, $t128);
$l15 = __add64($l11, 3);
break 3;
} while (false);
$t129 = __loadI64($l4 + 760);
F69::run($l10, $l5, $t129);
break 16;
} while (false);
do {
$t130 = ($l15 < 1);
if ($t130) { break 1; }
F61::run(($l4 + 568) & 0xFFFFFFFF);
} while (false);
$l15 = __add64($l11, 2);
$t131 = !__ltu64($l15, $l5);
if ($t131) { break 5; }
$l1 = ($l10 + (__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t132 = __loadI64($l1 + 16);
__storeI64($l6 + 16, $t132);
$t133 = __loadI64($l1 + 8);
__storeI64($l6 + 8, $t133);
$t134 = __loadI64($l1);
__storeI64($l6, $t134);
do {
do {
$t135 = __loadI64($l4 + 208);
$l15 = $t135;
$t136 = ($l15 > 0);
if ($t136) { break 1; }
$t137 = ($l15 !== -5764607523034234880);
if ($t137) { break 2; }
} while (false);
F179::run($l6);
} while (false);
__storeI328($l4 + 184, 1);
$t138 = __loadI64($l4 + 192);
__storeI64($l4 + 720, $t138);
$t139 = __loadI64($l4 + 200);
__storeI64($l4 + 728, $t139);
$t140 = __loadI64($l4 + 208);
__storeI64($l4 + 736, $t140);
$t141 = __loadI64($l4 + 184);
__storeI64($l4 + 712, $t141);
$l15 = __add64($l11, 3);
} while (false);
do {
$t142 = !__ltu64($l11, $l5);
if ($t142) { break 1; }
$t143 = __ltu64($l15, $l5);
if ($t143) { break 3; }
} while (false);
$t144 = __loadI328U($l4 + 712);
$t145 = ($t144 !== 1);
if ($t145) { break 1; }
F1066::run(($l4 + 712) & 0xFFFFFFFF);
} while (false);
$t146 = __loadI64($l4 + 760);
F69::run($l10, $l5, $t146);
break 13;
} while (false);
__storeI64($l4 + 560, 0);
__storeI64($l4 + 552, 0);
__storeI64($l4 + 544, 0);
__storeI64($l4 + 536, 0);
$l1 = ($l10 + (__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l11 = $l15;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t147 = ($l5 === $l11);
if ($t147) { break 2; }
do {
$t148 = !__ltu64($l15, $l11);
if ($t148) { break 1; }
F88::run(($l4 + 536) & 0xFFFFFFFF, 32);
} while (false);
$l11 = __add64($l11, 1);
F89::run(($l4 + 536) & 0xFFFFFFFF, $l1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t149 = __loadI64($l4 + 760);
F69::run($l10, $l5, $t149);
F120::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 536) & 0xFFFFFFFF);
$t150 = __loadI32($l4 + 32);
$t151 = __loadI64($l4 + 40);
F598::run(($l4 + 8) & 0xFFFFFFFF, $t150, $t151);
$t152 = __loadI64($l4 + 24);
$l11 = $t152;
__storeI64($l4 + 384, $l11);
$t153 = __loadI64($l4 + 16);
__storeI64($l4 + 376, $t153);
$t154 = __loadI64($l4 + 8);
__storeI64($l4 + 368, $t154);
F118::run(($l4 + 536) & 0xFFFFFFFF);
F1816::run(($l4 + 512) & 0xFFFFFFFF, ($l4 + 368) & 0xFFFFFFFF);
do {
$t155 = ($l11 < 1);
if ($t155) { break 1; }
F61::run(($l4 + 368) & 0xFFFFFFFF);
} while (false);
do {
$t156 = __loadI64($l4 + 520);
$l11 = $t156;
$t157 = ($l11 !== 0);
if ($t157) { break 1; }
$t158 = __loadI32($l4 + 512);
$t159 = __loadI64($l4 + 528);
F69::run($t158, 0, $t159);
$l1 = 0;
$t160 = __loadI328U($l4 + 712);
$t161 = ($t160 !== 1);
if ($t161) { break 14; }
F1066::run(($l4 + 712) & 0xFFFFFFFF);
break 14;
} while (false);
do {
$t162 = __loadI328U($l4 + 712);
$t163 = ($t162 === 0);
if ($t163) { break 1; }
$t164 = __loadI64($l4 + 736);
__storeI64($l4 + 504, $t164);
$t165 = __loadI64($l4 + 728);
__storeI64($l4 + 496, $t165);
$t166 = __loadI64($l4 + 720);
__storeI64($l4 + 488, $t166);
$t167 = __loadF64($l2);
$t168 = F1815::run($l0, ($l4 + 488) & 0xFFFFFFFF, $t167, $l2);
$l1 = $t168;
$t169 = __loadI64($l4 + 504);
$t170 = ($t169 >= 1);
if ($t170) { break 4; }
break 5;
} while (false);
__storeI3216($l0 + 2866, 257);
__storeI64($l0 + 2640, 4608533498688228557);
break 5;
} while (false);
F41::run(899950532, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t171 = __loadI64($l4 + 760);
F69::run($l10, $l5, $t171);
break 10;
} while (false);
F61::run(($l4 + 488) & 0xFFFFFFFF);
} while (false);
$t172 = $l1 & 1;
if ($t172) { break 1; }
$t173 = __loadI32($l4 + 512);
$t174 = __loadI64($l4 + 528);
F69::run($t173, $l11, $t174);
break 8;
} while (false);
__storeI328($l0 + 2916, 0);
__storeI328($l0 + 2915, $l12);
__storeI3216($l0 + 2828, $l9);
__storeI328($l0 + 2865, $l13);
__storeI64($l0 + 2632, $l14);
$t175 = __loadI32($l0 + 1848);
$t176 = __loadI64($l0 + 1856);
$t177 = __loadI64($l0 + 1864);
F69::run($t175, $t176, $t177);
$t178 = __loadI64($l4 + 528);
__storeI64($l0 + 1864, $t178);
$t179 = __loadI64($l4 + 520);
__storeI64($l0 + 1856, $t179);
$t180 = __loadI64($l4 + 512);
__storeI64($l0 + 1848, $t180);
$l1 = 1;
break 8;
} while (false);
F61::run(($l4 + 688) & 0xFFFFFFFF);
} while (false);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
continue 1;
}
} while (false);
F61::run(($l4 + 688) & 0xFFFFFFFF);
} while (false);
$l11 = __add64($l11, 1);
continue 1;
}
} while (false);
$l1 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 768) & 0xFFFFFFFF;
return $l1;
}
}
