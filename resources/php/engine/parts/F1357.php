<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1357 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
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
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 944) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
do {
do {
$t0 = (($l4 & 1) === 0);
if ($t0) { break 1; }
$l9 = __add64($l2, -1);
$t1 = __ltu64($l2, $l9);
if ($t1) { break 2; }
} while (false);
do {
$t2 = !__ltu64($l9, $l2);
if ($t2) { break 1; }
__storeI64($l8 + 600, 0);
__storeI32($l8 + 588, 0);
$l10 = $l4 & 1;
__storeI64($l8 + 592, ($l10) ? 2 : 1);
__storeI32($l8 + 584, ($l10) ? 273509 : 273465);
$l11 = ($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l12 = ($l10) ? 16 : 8;
$t3 = __loadF64((($l11 + $l12) & 0xFFFFFFFF));
$l13 = $t3;
$t4 = __loadF64($l11);
$l14 = $t4;
F89::run($l0, ($l8 + 584) & 0xFFFFFFFF);
F1358::run(($l8 + 392) & 0xFFFFFFFF, $l3, $l14, $l13);
$t5 = __loadI64($l8 + 408);
$l15 = $t5;
__storeI64($l8 + 576, $l15);
$t6 = __loadI64($l8 + 400);
__storeI64($l8 + 568, $t6);
$t7 = __loadI64($l8 + 392);
__storeI64($l8 + 560, $t7);
F89::run($l0, ($l8 + 560) & 0xFFFFFFFF);
do {
$t8 = ($l15 < 1);
if ($t8) { break 1; }
F61::run(($l8 + 560) & 0xFFFFFFFF);
} while (false);
$t9 = __loadI32($l5);
$t10 = __loadI64($l5 + 16);
$l15 = $t10;
$l16 = (int)(($l15 < -6917529027641081856));
$l11 = ($l16) ? $l5 : $t9;
$l17 = (($l8 + 824) & 0xFFFFFFFF);
$l18 = (($l8 + 848) & 0xFFFFFFFF);
$l19 = (($l8 + 776) & 0xFFFFFFFF);
$l20 = (($l8 + 800) & 0xFFFFFFFF);
$l21 = (($l8 + 896) & 0xFFFFFFFF);
$l22 = (($l8 + 920) & 0xFFFFFFFF);
$l23 = (($l8 + 872) & 0xFFFFFFFF);
$t11 = __loadI64($l5 + 8);
$l24 = __add64((($l16) ? ((__shru64($l15, 56)) & 31) : $t11), -5);
$l7 = $l7 & 1;
$l25 = 1;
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
$t12 = ($l2 === $l25);
if ($t12) { break 1; }
do {
do {
$t13 = ($l10 === 0);
if ($t13) { break 1; }
$l15 = __add64($l9, -1);
$t14 = !__ltu64($l9, $l15);
if ($t14) { break 2; }
F38::run(464204333, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = __add64($l9, 1);
} while (false);
$t15 = !__ltu64($l15, $l2);
if ($t15) { break 2; }
$l5 = ($l1 + (__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t16 = __loadF64($l5);
$l26 = $t16;
$t17 = __loadF64((($l5 + $l12) & 0xFFFFFFFF));
$l27 = $t17;
do {
do {
do {
do {
do {
do {
$t18 = __ltu64(1, $l24);
if ($t18) { break 1; }
do {
do {
$t19 = ($l24 & 0xFFFFFFFF);
if ($t19 === 0) { break 2; } elseif ($t19 === 1) { break 1; } else { break 2; }
} while (false);
do {
$t20 = F20::run($l11, 270936, 6);
$t21 = ($t20 === 0);
if ($t21) { break 1; }
$t22 = F20::run($l11, 270357, 6);
$t23 = $t22;
if ($t23) { break 3; }
$t24 = ($l10 === 0);
if ($t24) { break 5; }
break 11;
} while (false);
__storeI64($l8 + 768, 0);
__storeI64($l8 + 760, 2);
__storeI32($l8 + 756, 0);
__storeI32($l8 + 752, 273509);
$l14 = ($l14 + $l26) * (0.5);
F1358::run(($l8 + 296) & 0xFFFFFFFF, $l3, $l14, $l13);
$t25 = __loadI64($l8 + 312);
__storeI64($l8 + 552, $t25);
$t26 = __loadI64($l8 + 304);
__storeI64($l8 + 544, $t26);
$t27 = __loadI64($l8 + 296);
__storeI64($l8 + 536, $t27);
F300::run(($l8 + 536) & 0xFFFFFFFF, ($l8 + 752) & 0xFFFFFFFF);
do {
$t28 = __loadI64($l8 + 552);
$t29 = ($t28 < 1);
if ($t29) { break 1; }
F61::run(($l8 + 536) & 0xFFFFFFFF);
} while (false);
$t30 = __loadI64($l8 + 760);
$l9 = $t30;
do {
do {
$t31 = __loadI64($l8 + 768);
$l28 = $t31;
$t32 = ($l28 < 1);
if ($t32) { break 1; }
$l29 = __add64($l9, 2);
$t33 = __ltu64($l28, $l29);
if ($t33) { break 1; }
$t34 = __loadI32($l8 + 752);
__storeI3216((($t34 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), 19488);
__storeI64($l8 + 760, $l29);
break 2;
} while (false);
__storeI64($l8 + 936, $l28);
__storeI64($l8 + 928, $l9);
$t35 = __loadI64($l8 + 752);
__storeI64($l8 + 920, $t35);
F301::run(($l8 + 272) & 0xFFFFFFFF, $l22, 273509, 2, 928408667);
$t36 = __loadI64($l8 + 288);
__storeI64($l8 + 768, $t36);
$t37 = __loadI64($l8 + 280);
__storeI64($l8 + 760, $t37);
$t38 = __loadI64($l8 + 272);
__storeI64($l8 + 752, $t38);
} while (false);
F1358::run(($l8 + 248) & 0xFFFFFFFF, $l3, $l14, $l27);
$t39 = __loadI64($l8 + 264);
__storeI64($l8 + 528, $t39);
$t40 = __loadI64($l8 + 256);
__storeI64($l8 + 520, $t40);
$t41 = __loadI64($l8 + 248);
__storeI64($l8 + 512, $t41);
F300::run(($l8 + 512) & 0xFFFFFFFF, ($l8 + 752) & 0xFFFFFFFF);
do {
$t42 = __loadI64($l8 + 528);
$t43 = ($t42 < 1);
if ($t43) { break 1; }
F61::run(($l8 + 512) & 0xFFFFFFFF);
} while (false);
$t44 = __loadI64($l8 + 760);
$l9 = $t44;
do {
$t45 = __loadI64($l8 + 768);
$l28 = $t45;
$t46 = ($l28 < 1);
if ($t46) { break 1; }
$l29 = __add64($l9, 2);
$t47 = __ltu64($l28, $l29);
if ($t47) { break 1; }
$t48 = __loadI32($l8 + 752);
__storeI3216((($t48 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), 19488);
__storeI64($l8 + 760, $l29);
$l5 = ($l8 + 752) & 0xFFFFFFFF;
break 13;
} while (false);
__storeI64($l8 + 912, $l28);
__storeI64($l8 + 904, $l9);
$t49 = __loadI64($l8 + 752);
__storeI64($l8 + 896, $t49);
F301::run(($l8 + 224) & 0xFFFFFFFF, $l21, 273509, 2, 928408667);
$t50 = __loadI64($l8 + 240);
$l9 = $t50;
__storeI64($l8 + 768, $l9);
$t51 = __loadI64($l8 + 232);
__storeI64($l8 + 760, $t51);
$t52 = __loadI64($l8 + 224);
__storeI64($l8 + 752, $t52);
F89::run($l0, ($l8 + 752) & 0xFFFFFFFF);
$t53 = ($l9 < 1);
if ($t53) { break 15; }
$l5 = ($l8 + 752) & 0xFFFFFFFF;
break 14;
} while (false);
$t54 = F20::run($l11, 266347, 5);
$t55 = ($t54 === 0);
if ($t55) { break 2; }
} while (false);
$t56 = ($l7 === 0);
if ($t56) { break 5; }
$l30 = __fdiv(($l26 - $l14), (3.0));
$t57 = F1359::run($l1, $l2, $l9, $l4);
F1358::run(($l8 + 104) & 0xFFFFFFFF, $l3, $l14 + $l30, $l13 + ($l30 * $t57));
$t58 = __loadI64($l8 + 120);
__storeI64($l8 + 696, $t58);
$t59 = __loadI64($l8 + 112);
__storeI64($l8 + 688, $t59);
$t60 = __loadI64($l8 + 104);
__storeI64($l8 + 680, $t60);
$t61 = F1359::run($l1, $l2, $l15, $l4);
F1358::run(($l8 + 80) & 0xFFFFFFFF, $l3, $l26 - $l30, $l27 - ($l30 * $t61));
__storeI64($l8 + 648, 0);
__storeI64($l8 + 640, 2);
__storeI32($l8 + 636, 0);
__storeI32($l8 + 632, 277768);
$t62 = __loadI64($l8 + 96);
__storeI64($l8 + 672, $t62);
$t63 = __loadI64($l8 + 88);
__storeI64($l8 + 664, $t63);
$t64 = __loadI64($l8 + 80);
__storeI64($l8 + 656, $t64);
F300::run(($l8 + 680) & 0xFFFFFFFF, ($l8 + 632) & 0xFFFFFFFF);
do {
$t65 = __loadI64($l8 + 696);
$t66 = ($t65 < 1);
if ($t66) { break 1; }
F61::run(($l8 + 680) & 0xFFFFFFFF);
} while (false);
$t67 = __loadI64($l8 + 640);
$l9 = $t67;
$t68 = __loadI64($l8 + 648);
$l28 = $t68;
$t69 = ($l28 < 1);
if ($t69) { break 3; }
$t70 = !__ltu64($l9, $l28);
if ($t70) { break 3; }
$t71 = __loadI32($l8 + 632);
__storeI328((($t71 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l9 = __add64($l9, 1);
break 4;
} while (false);
$t72 = ($l10 === 0);
if ($t72) { break 7; }
} while (false);
F1358::run(($l8 + 368) & 0xFFFFFFFF, $l3, $l26, $l13);
$t73 = __loadI64($l8 + 384);
$l9 = $t73;
$t74 = __loadI64($l8 + 376);
$l28 = $t74;
$t75 = __loadI32($l8 + 372);
$l5 = $t75;
$t76 = __loadI32($l8 + 368);
$l16 = $t76;
break 7;
} while (false);
__storeI64($l8 + 864, $l28);
__storeI64($l8 + 856, $l9);
$t77 = __loadI64($l8 + 632);
__storeI64($l8 + 848, $t77);
F301::run(($l8 + 56) & 0xFFFFFFFF, $l18, 306681, 1, 928408667);
$t78 = __loadI64($l8 + 72);
__storeI64($l8 + 648, $t78);
$t79 = __loadI64($l8 + 56);
__storeI64($l8 + 632, $t79);
$t80 = __loadI64($l8 + 64);
$l9 = $t80;
} while (false);
__storeI64($l8 + 640, $l9);
F300::run(($l8 + 656) & 0xFFFFFFFF, ($l8 + 632) & 0xFFFFFFFF);
do {
$t81 = __loadI64($l8 + 672);
$t82 = ($t81 < 1);
if ($t82) { break 1; }
F61::run(($l8 + 656) & 0xFFFFFFFF);
} while (false);
$t83 = __loadI64($l8 + 640);
$l9 = $t83;
do {
$t84 = __loadI64($l8 + 648);
$l28 = $t84;
$t85 = ($l28 < 1);
if ($t85) { break 1; }
$t86 = !__ltu64($l9, $l28);
if ($t86) { break 1; }
$t87 = __loadI32($l8 + 632);
__storeI328((($t87 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
__storeI64($l8 + 640, __add64($l9, 1));
$l5 = ($l8 + 632) & 0xFFFFFFFF;
break 7;
} while (false);
__storeI64($l8 + 840, $l28);
__storeI64($l8 + 832, $l9);
$t88 = __loadI64($l8 + 632);
__storeI64($l8 + 824, $t88);
F301::run(($l8 + 32) & 0xFFFFFFFF, $l17, 306681, 1, 928408667);
$t89 = __loadI64($l8 + 48);
$l9 = $t89;
__storeI64($l8 + 648, $l9);
$t90 = __loadI64($l8 + 32);
__storeI64($l8 + 632, $t90);
$t91 = __loadI64($l8 + 40);
__storeI64($l8 + 640, $t91);
F89::run($l0, ($l8 + 632) & 0xFFFFFFFF);
$t92 = ($l9 < 1);
if ($t92) { break 9; }
$l5 = ($l8 + 632) & 0xFFFFFFFF;
break 8;
} while (false);
do {
$t93 = (((int)(($l6 > (0.0)))) === 0);
if ($t93) { break 1; }
__storeI64($l8 + 624, 0);
__storeI64($l8 + 616, 2);
__storeI32($l8 + 612, 0);
__storeI32($l8 + 608, 277768);
$l30 = $l6 * ($l26 - $l14);
F1358::run(($l8 + 200) & 0xFFFFFFFF, $l3, $l14 + $l30, $l13);
$t94 = __loadI64($l8 + 216);
__storeI64($l8 + 504, $t94);
$t95 = __loadI64($l8 + 208);
__storeI64($l8 + 496, $t95);
$t96 = __loadI64($l8 + 200);
__storeI64($l8 + 488, $t96);
F300::run(($l8 + 488) & 0xFFFFFFFF, ($l8 + 608) & 0xFFFFFFFF);
do {
$t97 = __loadI64($l8 + 504);
$t98 = ($t97 < 1);
if ($t98) { break 1; }
F61::run(($l8 + 488) & 0xFFFFFFFF);
} while (false);
$t99 = __loadI64($l8 + 616);
$l9 = $t99;
do {
do {
$t100 = __loadI64($l8 + 624);
$l28 = $t100;
$t101 = ($l28 < 1);
if ($t101) { break 1; }
$t102 = !__ltu64($l9, $l28);
if ($t102) { break 1; }
$t103 = __loadI32($l8 + 608);
__storeI328((($t103 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l9 = __add64($l9, 1);
break 2;
} while (false);
__storeI64($l8 + 816, $l28);
__storeI64($l8 + 808, $l9);
$t104 = __loadI64($l8 + 608);
__storeI64($l8 + 800, $t104);
F301::run(($l8 + 176) & 0xFFFFFFFF, $l20, 306681, 1, 928408667);
$t105 = __loadI64($l8 + 192);
__storeI64($l8 + 624, $t105);
$t106 = __loadI64($l8 + 176);
__storeI64($l8 + 608, $t106);
$t107 = __loadI64($l8 + 184);
$l9 = $t107;
} while (false);
__storeI64($l8 + 616, $l9);
F1358::run(($l8 + 152) & 0xFFFFFFFF, $l3, $l26 - $l30, $l27);
$t108 = __loadI64($l8 + 168);
__storeI64($l8 + 480, $t108);
$t109 = __loadI64($l8 + 160);
__storeI64($l8 + 472, $t109);
$t110 = __loadI64($l8 + 152);
__storeI64($l8 + 464, $t110);
F300::run(($l8 + 464) & 0xFFFFFFFF, ($l8 + 608) & 0xFFFFFFFF);
do {
$t111 = __loadI64($l8 + 480);
$t112 = ($t111 < 1);
if ($t112) { break 1; }
F61::run(($l8 + 464) & 0xFFFFFFFF);
} while (false);
$t113 = __loadI64($l8 + 616);
$l9 = $t113;
do {
$t114 = __loadI64($l8 + 624);
$l28 = $t114;
$t115 = ($l28 < 1);
if ($t115) { break 1; }
$t116 = !__ltu64($l9, $l28);
if ($t116) { break 1; }
$t117 = __loadI32($l8 + 608);
__storeI328((($t117 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
__storeI64($l8 + 616, __add64($l9, 1));
$l5 = ($l8 + 608) & 0xFFFFFFFF;
break 7;
} while (false);
__storeI64($l8 + 792, $l28);
__storeI64($l8 + 784, $l9);
$t118 = __loadI64($l8 + 608);
__storeI64($l8 + 776, $t118);
F301::run(($l8 + 128) & 0xFFFFFFFF, $l19, 306681, 1, 928408667);
$t119 = __loadI64($l8 + 144);
$l9 = $t119;
__storeI64($l8 + 624, $l9);
$t120 = __loadI64($l8 + 128);
__storeI64($l8 + 608, $t120);
$t121 = __loadI64($l8 + 136);
__storeI64($l8 + 616, $t121);
F89::run($l0, ($l8 + 608) & 0xFFFFFFFF);
$t122 = ($l9 < 1);
if ($t122) { break 9; }
$l5 = ($l8 + 608) & 0xFFFFFFFF;
break 8;
} while (false);
__storeI64($l8 + 456, 0);
__storeI64($l8 + 448, 2);
__storeI32($l8 + 444, 0);
__storeI32($l8 + 440, 273509);
F89::run($l0, ($l8 + 440) & 0xFFFFFFFF);
break 8;
} while (false);
$__bloodpdfEngineG0 = ($l8 + 944) & 0xFFFFFFFF;
return;
} while (false);
F41::run(464204333, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1358::run(($l8 + 344) & 0xFFFFFFFF, $l3, $l14, $l27);
$t123 = __loadI64($l8 + 360);
$l9 = $t123;
$t124 = __loadI64($l8 + 352);
$l28 = $t124;
$t125 = __loadI32($l8 + 348);
$l5 = $t125;
$t126 = __loadI32($l8 + 344);
$l16 = $t126;
} while (false);
__storeI32($l8 + 728, $l16);
__storeI64($l8 + 720, 0);
__storeI64($l8 + 712, 2);
__storeI32($l8 + 708, 0);
__storeI32($l8 + 704, 273509);
__storeI32($l8 + 732, $l5);
__storeI64($l8 + 736, $l28);
__storeI64($l8 + 744, $l9);
F300::run(($l8 + 728) & 0xFFFFFFFF, ($l8 + 704) & 0xFFFFFFFF);
do {
$t127 = __loadI64($l8 + 744);
$t128 = ($t127 < 1);
if ($t128) { break 1; }
F61::run(($l8 + 728) & 0xFFFFFFFF);
} while (false);
$t129 = __loadI64($l8 + 712);
$l9 = $t129;
$t130 = __loadI64($l8 + 720);
$l28 = $t130;
$t131 = ($l28 < 1);
if ($t131) { break 2; }
$l29 = __add64($l9, 2);
$t132 = __ltu64($l28, $l29);
if ($t132) { break 2; }
$t133 = __loadI32($l8 + 704);
__storeI3216((($t133 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), 19488);
__storeI64($l8 + 712, $l29);
$l5 = ($l8 + 704) & 0xFFFFFFFF;
} while (false);
F89::run($l0, $l5);
break 2;
} while (false);
__storeI64($l8 + 888, $l28);
__storeI64($l8 + 880, $l9);
$t134 = __loadI64($l8 + 704);
__storeI64($l8 + 872, $t134);
F301::run(($l8 + 320) & 0xFFFFFFFF, $l23, 273509, 2, 928408667);
$t135 = __loadI64($l8 + 336);
$l9 = $t135;
__storeI64($l8 + 720, $l9);
$t136 = __loadI64($l8 + 328);
__storeI64($l8 + 712, $t136);
$t137 = __loadI64($l8 + 320);
__storeI64($l8 + 704, $t137);
F89::run($l0, ($l8 + 704) & 0xFFFFFFFF);
$t138 = ($l9 < 1);
if ($t138) { break 2; }
$l5 = ($l8 + 704) & 0xFFFFFFFF;
} while (false);
F61::run($l5);
} while (false);
F1358::run(($l8 + 8) & 0xFFFFFFFF, $l3, $l26, $l27);
$t139 = __loadI64($l8 + 24);
$l9 = $t139;
__storeI64($l8 + 432, $l9);
$t140 = __loadI64($l8 + 16);
__storeI64($l8 + 424, $t140);
$t141 = __loadI64($l8 + 8);
__storeI64($l8 + 416, $t141);
F89::run($l0, ($l8 + 416) & 0xFFFFFFFF);
do {
$t142 = ($l9 < 1);
if ($t142) { break 1; }
F61::run(($l8 + 416) & 0xFFFFFFFF);
} while (false);
$l25 = __add64($l25, 1);
$l13 = $l27;
$l14 = $l26;
$l9 = $l15;
continue 1;
}
} while (false);
F41::run(464204333, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(464204333, 3);
throw new \RuntimeException('wasm trap: unreachable');
}
}
