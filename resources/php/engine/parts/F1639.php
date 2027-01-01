<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1639 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l12 = ($__bloodpdfEngineG0 - 1280) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
do {
do {
do {
$l13 = ($l6 + 1) & 0xFFFFFFFF;
$t0 = ($l13 === 0);
if ($t0) { break 1; }
$l14 = ($l7 + 1) & 0xFFFFFFFF;
$t1 = ($l14 === 0);
if ($t1) { break 2; }
$t2 = __loadI64($l5 + 16);
$l15 = $t2;
$t3 = __loadI64($l5 + 8);
$l6 = (int)(($l15 < -6917529027641081856));
$l16 = ($l6) ? ((__shru64($l15, 56)) & 31) : $t3;
$l17 = ($l16 & 0xFFFFFFFF);
$t4 = __loadI32($l5);
$l18 = ($l6) ? $l5 : $t4;
$l19 = ($l0 + 320) & 0xFFFFFFFF;
$l20 = ($l0 + 344) & 0xFFFFFFFF;
$l21 = ($l1 + 320) & 0xFFFFFFFF;
$l22 = ($l1 + 368) & 0xFFFFFFFF;
$l23 = ($l1 + 344) & 0xFFFFFFFF;
$l24 = ($l0 + 416) & 0xFFFFFFFF;
$l25 = ($l0 + 400) & 0xFFFFFFFF;
$l26 = ($l0 + 384) & 0xFFFFFFFF;
$l27 = ($l0 + 368) & 0xFFFFFFFF;
$l28 = ($l1 + 289) & 0xFFFFFFFF;
$l29 = ($l1 + 257) & 0xFFFFFFFF;
$l30 = ($l1 + 225) & 0xFFFFFFFF;
$l31 = ($l1 + 193) & 0xFFFFFFFF;
$l32 = ($l1 + 161) & 0xFFFFFFFF;
$l33 = ($l1 + 129) & 0xFFFFFFFF;
$l34 = ($l1 + 97) & 0xFFFFFFFF;
$l35 = ($l1 + 65) & 0xFFFFFFFF;
$l36 = ($l1 + 33) & 0xFFFFFFFF;
$l37 = ($l1 + 1) & 0xFFFFFFFF;
$l38 = (($l9 & 1) ? 4294967294 : 4294967295) & (($l8 & 1) ? 4294967287 : 4294967291);
$l39 = ((($l12 + 8) & 0xFFFFFFFF) + 296) & 0xFFFFFFFF;
$l40 = ((($l12 + 8) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF;
$l41 = ($l12 + 472) & 0xFFFFFFFF;
$l42 = ($l12 + 280) & 0xFFFFFFFF;
$l43 = ($l12 + 232) & 0xFFFFFFFF;
$l44 = ((($l12 + 728) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l45 = $l11 & 1;
$l46 = $l10 & 1;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l47 = $l10 & 255;
$t5 = ($l47 > 7);
if ($t5) { break 2; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l15 === $l4);
if ($t6) { continue 2; }
$l5 = ($l15 & 0xFFFFFFFF);
$l48 = __add64($l15, 1);
$l15 = $l48;
$l8 = ($l3 + (__mul32($l5, 920))) & 0xFFFFFFFF;
$t7 = __loadI328U($l8 + 904);
$t8 = ($t7 !== 1);
if ($t8) { continue 1; }
do {
do {
$t9 = __loadI64((($l8 + 776) & 0xFFFFFFFF));
$l15 = $t9;
$t10 = __loadI64((($l8 + 768) & 0xFFFFFFFF));
$l5 = (int)(($l15 < -6917529027641081856));
$l49 = ($l5) ? ((__shru64($l15, 56)) & 31) : $t10;
$l6 = (int)(($l49 === 0));
$t11 = $l6;
if ($t11) { break 1; }
$l15 = $l48;
$t12 = ($l16 === 0);
if ($t12) { continue 3; }
$l15 = $l48;
$t13 = ($l49 !== $l16);
if ($t13) { continue 3; }
$l15 = $l48;
$l7 = ($l8 + 760) & 0xFFFFFFFF;
$t14 = __loadI32($l7);
$t15 = F21::run(($l5) ? $l7 : $t14, $l18, $l17);
$t16 = $t15;
if ($t16) { continue 3; }
$t17 = __loadI64((($l8 + 680) & 0xFFFFFFFF));
$l15 = $t17;
$t18 = __loadI64((($l8 + 672) & 0xFFFFFFFF));
$l5 = (int)(($l15 < -6917529027641081856));
$l49 = ($l5) ? ((__shru64($l15, 56)) & 31) : $t18;
$t19 = ($l49 === 0);
if ($t19) { break 2; }
$l15 = $l48;
$t20 = ($l49 !== $l16);
if ($t20) { continue 3; }
$l15 = $l48;
$t21 = __loadI32($l8 + 664);
$t22 = F21::run(($l5) ? (($l8 + 664) & 0xFFFFFFFF) : $t21, $l18, $l17);
$t23 = $t22;
if ($t23) { continue 3; }
break 2;
} while (false);
$l15 = $l48;
$t24 = __loadI64($l8 + 680);
$l49 = $t24;
$t25 = __loadI64($l8 + 672);
$l5 = (int)(($l49 < -6917529027641081856));
$t26 = ((($l5) ? ((__shru64($l49, 56)) & 31) : $t25) !== $l16);
if ($t26) { continue 2; }
$t27 = ($l16 === 0);
if ($t27) { break 1; }
$l15 = $l48;
$t28 = __loadI32($l8 + 664);
$t29 = F21::run(($l5) ? (($l8 + 664) & 0xFFFFFFFF) : $t28, $l18, $l17);
$t30 = $t29;
if ($t30) { continue 2; }
} while (false);
do {
$t31 = __loadI328U($l8 + 912);
$l5 = $t31;
$t32 = $l5;
if ($t32) { break 1; }
$t33 = __loadI328U($l8 + 901);
$l5 = ((__shru64(8724414720, ((($t33 << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
} while (false);
$l15 = $l48;
$t34 = ($l38 & $l5) & 255;
if ($t34) { continue 1; }
do {
$t35 = __loadI328U($l8 + 911);
$l7 = $t35;
$t36 = ($l7 !== 1);
if ($t36) { break 1; }
$l6 = ($l6) ? $l13 : $l14;
$t37 = __loadI32($l8 + 892);
$l9 = $t37;
do {
$t38 = __loadI32($l8 + 888);
$l11 = $t38;
$t39 = $l11;
if ($t39) { break 1; }
$l15 = $l48;
$t40 = ($l6 !== $l9);
if ($t40) { continue 3; }
break 2;
} while (false);
$l15 = $l48;
$l49 = __sub64((__s32($l6)), (__s32($l9)));
$l50 = __s32($l11);
$t41 = $l49;
$l49 = __divs64($l49, $l50);
$t42 = ($t41 !== (__mul64($l49, $l50)));
if ($t42) { continue 2; }
$l15 = $l48;
$t43 = ($l49 < 0);
if ($t43) { continue 2; }
} while (false);
$l15 = $l48;
$t44 = (((((((((($l5 >> (1 & 31)) & 1) + ($l5 & 1)) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) | ((int)((($l5 & 12) !== 0)))) !== $l47);
if ($t44) { continue 1; }
do {
do {
do {
$t45 = ($l45 === 0);
if ($t45) { break 1; }
do {
$t46 = __loadI328U($l8 + 784);
$l6 = $t46;
$t47 = ($l6 !== 1);
if ($t47) { break 1; }
__storeI328($l0 + 562, 1);
$t48 = __loadF64($l8 + 792);
__storeF64($l0 + 464, $t48);
} while (false);
do {
$t49 = __loadI328U($l8 + 800);
$t50 = ($t49 !== 1);
if ($t50) { break 1; }
__storeI328($l0 + 562, 1);
$t51 = __loadF64($l8 + 808);
__storeF64($l0 + 472, $t51);
} while (false);
$t52 = __loadI328U($l8 + 902);
$l5 = $t52;
$t53 = $l6;
if ($t53) { break 2; }
$t54 = (($l5 & 255) !== 2);
if ($t54) { break 2; }
break 3;
} while (false);
$t55 = __loadI328U($l8 + 902);
$l5 = $t55;
$t56 = ($l5 !== 2);
if ($t56) { break 1; }
$t57 = __loadI328U($l8 + 784);
$t58 = ($t57 !== 1);
if ($t58) { break 2; }
$t59 = __loadI328U($l8 + 800);
$t60 = ($t59 !== 1);
if ($t60) { break 2; }
$t61 = __loadF64($l8 + 792);
$l51 = $t61;
$t62 = __loadF64($l8 + 808);
$l52 = $t62;
$t63 = ($l51 == $l52);
if ($t63) { break 2; }
$l5 = (($l51 > $l52)) ? 1 : 2;
} while (false);
__storeI328($l2, $l5);
} while (false);
do {
do {
$t64 = __loadI328U($l8 + 906);
$t65 = ($t64 !== 1);
if ($t65) { break 1; }
__storeI328($l1, 0);
__storeI328($l0 + 558, 1);
break 2;
} while (false);
$t66 = __loadI328U($l8 + 320);
$t67 = ($t66 === 0);
if ($t67) { break 1; }
$t68 = __loadI64($l8 + 344);
__storeI64($l44 + 16, $t68);
$t69 = __loadI64($l8 + 336);
__storeI64($l44 + 8, $t69);
$t70 = __loadI64($l8 + 328);
__storeI64($l44, $t70);
__storeI328($l1, 1);
$t71 = __loadI64($l12 + 728);
__storeI64($l37, $t71);
$t72 = __loadI64($l12 + 736);
__storeI64($l37 + 8, $t72);
$t73 = __loadI64($l12 + 744);
__storeI64($l37 + 16, $t73);
$t74 = __loadI64($l12 + 751);
__storeI64($l37 + 23, $t74);
__storeI328($l0 + 558, 0);
} while (false);
do {
do {
$t75 = __loadI328U($l8 + 907);
$t76 = ($t75 !== 1);
if ($t76) { break 1; }
__storeI328($l1 + 32, 0);
__storeI328($l0 + 559, 1);
break 2;
} while (false);
$t77 = __loadI328U($l8 + 352);
$t78 = ($t77 === 0);
if ($t78) { break 1; }
$t79 = __loadI64($l8 + 376);
__storeI64($l44 + 16, $t79);
$t80 = __loadI64($l8 + 368);
__storeI64($l44 + 8, $t80);
$t81 = __loadI64($l8 + 360);
__storeI64($l44, $t81);
__storeI328($l1 + 32, 1);
$t82 = __loadI64($l12 + 728);
__storeI64($l36, $t82);
$t83 = __loadI64($l12 + 736);
__storeI64($l36 + 8, $t83);
$t84 = __loadI64($l12 + 744);
__storeI64($l36 + 16, $t84);
$t85 = __loadI64($l12 + 751);
__storeI64($l36 + 23, $t85);
__storeI328($l0 + 559, 0);
} while (false);
do {
do {
$t86 = __loadI328U($l8 + 908);
$t87 = ($t86 !== 1);
if ($t87) { break 1; }
__storeI328($l1 + 64, 0);
__storeI328($l0 + 560, 1);
break 2;
} while (false);
$t88 = __loadI328U($l8 + 384);
$t89 = ($t88 === 0);
if ($t89) { break 1; }
$t90 = __loadI64($l8 + 408);
__storeI64($l44 + 16, $t90);
$t91 = __loadI64($l8 + 400);
__storeI64($l44 + 8, $t91);
$t92 = __loadI64($l8 + 392);
__storeI64($l44, $t92);
__storeI328($l1 + 64, 1);
$t93 = __loadI64($l12 + 728);
__storeI64($l35, $t93);
$t94 = __loadI64($l12 + 736);
__storeI64($l35 + 8, $t94);
$t95 = __loadI64($l12 + 744);
__storeI64($l35 + 16, $t95);
$t96 = __loadI64($l12 + 751);
__storeI64($l35 + 23, $t96);
__storeI328($l0 + 560, 0);
} while (false);
do {
do {
$t97 = __loadI328U($l8 + 909);
$t98 = ($t97 !== 1);
if ($t98) { break 1; }
__storeI328($l1 + 96, 0);
__storeI328($l0 + 561, 1);
break 2;
} while (false);
$t99 = __loadI328U($l8 + 416);
$t100 = ($t99 === 0);
if ($t100) { break 1; }
$t101 = __loadI64($l8 + 440);
__storeI64($l44 + 16, $t101);
$t102 = __loadI64($l8 + 432);
__storeI64($l44 + 8, $t102);
$t103 = __loadI64($l8 + 424);
__storeI64($l44, $t103);
__storeI328($l1 + 96, 1);
$t104 = __loadI64($l12 + 728);
__storeI64($l34, $t104);
$t105 = __loadI64($l12 + 736);
__storeI64($l34 + 8, $t105);
$t106 = __loadI64($l12 + 744);
__storeI64($l34 + 16, $t106);
$t107 = __loadI64($l12 + 751);
__storeI64($l34 + 23, $t107);
__storeI328($l0 + 561, 0);
} while (false);
do {
$t108 = __loadI328U($l8 + 448);
$t109 = ($t108 === 0);
if ($t109) { break 1; }
$t110 = __loadI64($l8 + 472);
__storeI64($l44 + 16, $t110);
$t111 = __loadI64($l8 + 464);
__storeI64($l44 + 8, $t111);
$t112 = __loadI64($l8 + 456);
__storeI64($l44, $t112);
__storeI328($l1 + 128, 1);
$t113 = __loadI64($l12 + 728);
__storeI64($l33, $t113);
$t114 = __loadI64($l12 + 736);
__storeI64($l33 + 8, $t114);
$t115 = __loadI64($l12 + 744);
__storeI64($l33 + 16, $t115);
$t116 = __loadI64($l12 + 751);
__storeI64($l33 + 23, $t116);
} while (false);
do {
$t117 = __loadI328U($l8 + 480);
$t118 = ($t117 === 0);
if ($t118) { break 1; }
$t119 = __loadI64($l8 + 504);
__storeI64($l44 + 16, $t119);
$t120 = __loadI64($l8 + 496);
__storeI64($l44 + 8, $t120);
$t121 = __loadI64($l8 + 488);
__storeI64($l44, $t121);
__storeI328($l1 + 160, 1);
$t122 = __loadI64($l12 + 728);
__storeI64($l32, $t122);
$t123 = __loadI64($l12 + 736);
__storeI64($l32 + 8, $t123);
$t124 = __loadI64($l12 + 744);
__storeI64($l32 + 16, $t124);
$t125 = __loadI64($l12 + 751);
__storeI64($l32 + 23, $t125);
} while (false);
do {
$t126 = __loadI328U($l8 + 512);
$t127 = ($t126 === 0);
if ($t127) { break 1; }
$t128 = __loadI64($l8 + 536);
__storeI64($l44 + 16, $t128);
$t129 = __loadI64($l8 + 528);
__storeI64($l44 + 8, $t129);
$t130 = __loadI64($l8 + 520);
__storeI64($l44, $t130);
__storeI328($l1 + 192, 1);
$t131 = __loadI64($l12 + 728);
__storeI64($l31, $t131);
$t132 = __loadI64($l12 + 736);
__storeI64($l31 + 8, $t132);
$t133 = __loadI64($l12 + 744);
__storeI64($l31 + 16, $t133);
$t134 = __loadI64($l12 + 751);
__storeI64($l31 + 23, $t134);
} while (false);
do {
$t135 = __loadI328U($l8 + 544);
$t136 = ($t135 === 0);
if ($t136) { break 1; }
$t137 = __loadI64($l8 + 568);
__storeI64($l44 + 16, $t137);
$t138 = __loadI64($l8 + 560);
__storeI64($l44 + 8, $t138);
$t139 = __loadI64($l8 + 552);
__storeI64($l44, $t139);
__storeI328($l1 + 224, 1);
$t140 = __loadI64($l12 + 728);
__storeI64($l30, $t140);
$t141 = __loadI64($l12 + 736);
__storeI64($l30 + 8, $t141);
$t142 = __loadI64($l12 + 744);
__storeI64($l30 + 16, $t142);
$t143 = __loadI64($l12 + 751);
__storeI64($l30 + 23, $t143);
} while (false);
do {
$t144 = __loadI328U($l8 + 576);
$t145 = ($t144 === 0);
if ($t145) { break 1; }
$t146 = __loadI64($l8 + 600);
__storeI64($l44 + 16, $t146);
$t147 = __loadI64($l8 + 592);
__storeI64($l44 + 8, $t147);
$t148 = __loadI64($l8 + 584);
__storeI64($l44, $t148);
__storeI328($l1 + 256, 1);
$t149 = __loadI64($l12 + 728);
__storeI64($l29, $t149);
$t150 = __loadI64($l12 + 736);
__storeI64($l29 + 8, $t150);
$t151 = __loadI64($l12 + 744);
__storeI64($l29 + 16, $t151);
$t152 = __loadI64($l12 + 751);
__storeI64($l29 + 23, $t152);
} while (false);
do {
$t153 = __loadI328U($l8 + 608);
$t154 = ($t153 === 0);
if ($t154) { break 1; }
$t155 = __loadI64($l8 + 632);
__storeI64($l44 + 16, $t155);
$t156 = __loadI64($l8 + 624);
__storeI64($l44 + 8, $t156);
$t157 = __loadI64($l8 + 616);
__storeI64($l44, $t157);
__storeI328($l1 + 288, 1);
$t158 = __loadI64($l12 + 728);
__storeI64($l28, $t158);
$t159 = __loadI64($l12 + 736);
__storeI64($l28 + 8, $t159);
$t160 = __loadI64($l12 + 744);
__storeI64($l28 + 16, $t160);
$t161 = __loadI64($l12 + 751);
__storeI64($l28 + 23, $t161);
} while (false);
do {
$t162 = __loadI328U($l8 + 905);
$l5 = $t162;
$t163 = ($l5 === 2);
if ($t163) { break 1; }
__storeI328($l0 + 557, $l5);
} while (false);
do {
$t164 = __loadI328U($l8 + 896);
$t165 = ($t164 !== 1);
if ($t165) { break 1; }
__storeI328($l0 + 552, 1);
$t166 = __loadI32($l8 + 897);
__storeI32($l0 + 553, $t166);
} while (false);
do {
$t167 = __loadI328U($l8 + 903);
$t168 = ($t167 !== 1);
if ($t168) { break 1; }
$t169 = __loadI64($l8 + 824);
__storeI64($l27 + 8, $t169);
$t170 = __loadI64($l8 + 816);
__storeI64($l27, $t170);
$t171 = __loadI64($l8 + 832);
__storeI64($l26, $t171);
$t172 = __loadI64($l8 + 840);
__storeI64($l26 + 8, $t172);
$t173 = __loadI64($l8 + 848);
__storeI64($l25, $t173);
$t174 = __loadI64($l8 + 856);
__storeI64($l25 + 8, $t174);
$t175 = __loadI64($l8 + 864);
__storeI64($l24, $t175);
$t176 = __loadI64($l8 + 872);
__storeI64($l24 + 8, $t176);
} while (false);
do {
$t177 = __loadI328U($l8 + 910);
$t178 = ($t177 !== 1);
if ($t178) { break 1; }
__storeI328($l0 + 563, 1);
} while (false);
do {
$t179 = __loadI328U($l8);
$t180 = ($t179 === 0);
if ($t180) { break 1; }
$t181 = __loadI64($l8 + 232);
$l15 = $t181;
$t182 = F74::run($l23, 4, 3926114385);
__storeI6432($t182, $l15);
$t183 = __loadF64($l8 + 880);
$l51 = $t183;
$t184 = F74::run($l22, 8, 3926114385);
__storeF64($t184, $l51);
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t185 = ($l15 === 0);
if ($t185) { break 2; }
$t186 = __loadI32($l8 + 224);
__copy($__bloodpdfEngineM, ($l12 + 672) & 0xFFFFFFFF, ($t186 + $l5) & 0xFFFFFFFF, 56);
F1643::run(($l12 + 672) & 0xFFFFFFFF);
$t187 = F74::run($l21, 56, 3926114385);
__copy($__bloodpdfEngineM, $t187, ($l12 + 672) & 0xFFFFFFFF, 56);
$l15 = __add64($l15, -1);
$l5 = ($l5 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t188 = ($l46 === 0);
if ($t188) { break 1; }
$t189 = __loadF64($l8 + 880);
__storeF64($l0 + 512, $t189);
$t190 = __loadI64($l8 + 696);
$l15 = $t190;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t191 = ($l15 === 0);
if ($t191) { break 2; }
$t192 = __loadI32($l8 + 688);
__copy($__bloodpdfEngineM, ($l12 + 616) & 0xFFFFFFFF, ($t192 + $l5) & 0xFFFFFFFF, 56);
F1643::run(($l12 + 616) & 0xFFFFFFFF);
$t193 = F74::run($l20, 56, 3926114385);
__copy($__bloodpdfEngineM, $t193, ($l12 + 616) & 0xFFFFFFFF, 56);
$l15 = __add64($l15, -1);
$l5 = ($l5 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t194 = __loadI64($l8 + 648);
$l53 = $t194;
$l54 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t195 = ($l54 === $l53);
if ($t195) { break 2; }
$t196 = __loadI32($l8 + 640);
__copy($__bloodpdfEngineM, ($l12 + 8) & 0xFFFFFFFF, ($t196 + (__mul32((($l54 & 0xFFFFFFFF)), 608))) & 0xFFFFFFFF, 608);
$l54 = __add64($l54, 1);
F1644::run(($l12 + 8) & 0xFFFFFFFF);
$t197 = __loadI32($l0 + 320);
$l11 = $t197;
$l6 = ($l11 + 594) & 0xFFFFFFFF;
$t198 = __loadI64($l0 + 328);
$l49 = $t198;
$l50 = 0;
$l5 = 4294967295;
$t199 = __loadI328U($l12 + 602);
$l9 = $t199 & 255;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l50;
$t200 = ($l49 === $l15);
if ($t200) { break 2; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l50 = __add64($l15, 1);
$t201 = __loadI328U($l6);
$l7 = $t201;
$l6 = ($l6 + 608) & 0xFFFFFFFF;
$t202 = ($l7 !== $l9);
if ($t202) { continue 1; }
break;
}
$t203 = __loadI32($l12 + 232);
$t204 = __loadI64($l12 + 240);
$t205 = __loadI64($l12 + 248);
F820::run($t203, $t204, $t205);
__storeI64($l43 + 16, 0);
__storeI64($l43 + 8, 0);
__storeI64($l43, 0);
do {
$t206 = __loadI64($l12 + 296);
$t207 = ($t206 < 1);
if ($t207) { break 1; }
F64::run($l42);
} while (false);
__storeI64($l42 + 16, 0);
__storeI64($l42 + 8, 0);
__storeI64($l42, 0);
$t208 = __loadI32($l12 + 472);
$t209 = __loadI64($l12 + 480);
$t210 = __loadI64($l12 + 488);
F347::run($t208, $t209, $t210);
__storeI64($l41 + 16, 0);
__storeI64($l41 + 8, 0);
__storeI64($l41, 0);
$t211 = __loadI64($l12 + 264);
$l55 = $t211;
$t212 = __loadI32($l12 + 256);
$l7 = $t212;
__storeI64($l40 + 8, 0);
$t213 = __loadI64($l12 + 272);
$l56 = $t213;
__storeI64($l40 + 16, 0);
__storeI64($l40, 0);
$t214 = __loadI64($l0 + 336);
$l57 = $t214;
$l50 = $l55;
$l6 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t215 = ($l50 === 0);
if ($t215) { break 2; }
__copy($__bloodpdfEngineM, ($l12 + 1200) & 0xFFFFFFFF, $l6, 56);
do {
$t216 = ($l56 !== 0);
if ($t216) { break 1; }
F1643::run(($l12 + 1200) & 0xFFFFFFFF);
} while (false);
$t217 = !__ltu64($l15, $l49);
if ($t217) { break 11; }
do {
$t218 = ($l57 !== 0);
if ($t218) { break 1; }
__storeI64($l12 + 1272, 0);
__storeI64($l12 + 1264, $l49);
__storeI32($l12 + 1260, 0);
__storeI32($l12 + 1256, $l11);
F380::run(($l12 + 1256) & 0xFFFFFFFF, $l49, $l49, 1082845905);
$t219 = __loadI32($l12 + 1256);
$l11 = $t219;
$t220 = __loadI64($l12 + 1264);
$l49 = $t220;
$t221 = __loadI64($l12 + 1272);
$l57 = $t221;
__storeI64($l0 + 336, $l57);
__storeI64($l0 + 328, $l49);
__storeI32($l0 + 324, 0);
__storeI32($l0 + 320, $l11);
} while (false);
$t222 = F74::run(((($l11 + (__mul32($l5, 608))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF, 56, 2263002861);
__copy($__bloodpdfEngineM, $t222, ($l12 + 1200) & 0xFFFFFFFF, 56);
$l50 = __add64($l50, -1);
$l6 = ($l6 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t223 = __loadI64(0 + 1298392);
$l50 = $t223;
$l58 = $l50 & 4294967295;
__storeI64(0 + 1298392, ((($l58 === 4294967295)) ? 4294967295 : (__add64($l58, 1))) | ($l50 & -4294967296));
F254::run($l7, ($l7) ? ((($l56 === 0)) ? $l55 : 0) : $l55, $l56);
__storeI6432(0 + 1298392, $l50);
$t224 = __loadI32($l12 + 304);
$l9 = $t224;
__storeI64($l39, 0);
$t225 = __loadI64($l12 + 312);
$l55 = $t225;
__storeI64($l39 + 8, 0);
$t226 = __loadI64($l12 + 320);
$l56 = $t226;
__storeI64($l39 + 16, 0);
$t227 = __loadI32($l19);
$l7 = $t227;
$l50 = $l55;
$l6 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t228 = ($l50 === 0);
if ($t228) { break 2; }
__copy($__bloodpdfEngineM, ($l12 + 728) & 0xFFFFFFFF, $l6, 472);
do {
$t229 = ($l56 !== 0);
if ($t229) { break 1; }
F1645::run(($l12 + 728) & 0xFFFFFFFF);
} while (false);
$t230 = !__ltu64($l15, $l49);
if ($t230) { break 12; }
do {
$t231 = ($l57 !== 0);
if ($t231) { break 1; }
__storeI64($l12 + 1272, 0);
__storeI64($l12 + 1264, $l49);
__storeI32($l12 + 1260, 0);
__storeI32($l12 + 1256, $l7);
F380::run(($l12 + 1256) & 0xFFFFFFFF, $l49, $l49, 1082845905);
$t232 = __loadI32($l12 + 1256);
$l7 = $t232;
$t233 = __loadI64($l12 + 1264);
$l49 = $t233;
$t234 = __loadI64($l12 + 1272);
$l57 = $t234;
__storeI64($l0 + 336, $l57);
__storeI64($l0 + 328, $l49);
__storeI32($l0 + 324, 0);
__storeI32($l0 + 320, $l7);
} while (false);
$t235 = F74::run(((($l7 + (__mul32($l5, 608))) & 0xFFFFFFFF) + 296) & 0xFFFFFFFF, 472, 2263002861);
__copy($__bloodpdfEngineM, $t235, ($l12 + 728) & 0xFFFFFFFF, 472);
$l50 = __add64($l50, -1);
$l6 = ($l6 + 472) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t236 = __loadI64(0 + 1298392);
$l15 = $t236;
$l49 = $l15 & 4294967295;
__storeI64(0 + 1298392, ((($l49 === 4294967295)) ? 4294967295 : (__add64($l49, 1))) | ($l15 & -4294967296));
F385::run($l9, ($l9) ? ((($l56 === 0)) ? $l55 : 0) : $l55, $l56);
__storeI6432(0 + 1298392, $l15);
continue 2;
} while (false);
$t237 = F68::run($l19, 608, 1082845905);
__copy($__bloodpdfEngineM, $t237, ($l12 + 8) & 0xFFFFFFFF, 608);
continue 1;
}
} while (false);
$l15 = $l48;
continue 1;
}
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l12 + 1280) & 0xFFFFFFFF;
return;
} while (false);
F45::run(501640547, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(501640547, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(541422952, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(541422952, 30);
throw new \RuntimeException('wasm trap: unreachable');
}
}
