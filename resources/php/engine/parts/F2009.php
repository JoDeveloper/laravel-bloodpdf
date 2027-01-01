<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2009 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0;
$l38 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 3232) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
do {
$t0 = __loadI64($l1 + 8);
$l12 = $t0;
$t1 = ($l12 === 0);
if ($t1) { break 1; }
$t2 = __loadI328U($l2 + 485);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
$t4 = __loadF64($l2 + 416);
$l13 = $t4;
$t5 = ($l13 <= (0.0));
if ($t5) { break 1; }
$t6 = __loadI32($l1);
$l14 = $t6;
F1879::run(($l11 + 3176) & 0xFFFFFFFF, $l14, $l12);
F1527::run(($l11 + 3152) & 0xFFFFFFFF, $l14, $l12, $l2);
$t7 = __loadI32($l11 + 3152);
$l15 = $t7;
$t8 = __loadI64($l11 + 3160);
$l16 = $t8;
F1879::run(($l11 + 3120) & 0xFFFFFFFF, (($l16 === 0)) ? 1298368 : $l15, $l16);
$t9 = __loadI32($l2 + 474);
$l17 = $t9;
$l18 = 1;
$l19 = 0;
$l20 = 0;
do {
$l1 = $l7 & 1;
$t10 = ($l1 === 0);
if ($t10) { break 1; }
$l18 = 1;
$l19 = 0;
do {
$t11 = __loadI328U($l2 + 76);
$t12 = ($t11 !== 1);
if ($t12) { break 1; }
$t13 = __loadI32($l2 + 72);
$t14 = __loadI328U($l2 + 77);
$l7 = ($t14) ? $l17 : $t13;
$t15 = ($l7 < 16777216);
if ($t15) { break 1; }
$l19 = 0;
$l20 = 0;
$t16 = __loadF64($l2 + 424);
$t17 = (((int)(($t16 > (0.0)))) === 0);
if ($t17) { break 2; }
$l19 = 1;
$l18 = 0;
$l20 = $l7;
break 2;
} while (false);
$l20 = 0;
} while (false);
$t18 = __loadI328U($l2 + 109);
$l7 = $t18;
$t19 = __loadI32($l2 + 104);
$l21 = $t19;
do {
do {
do {
do {
$t20 = ($l1 === 0);
if ($t20) { break 1; }
$l1 = ($l2 + 48) & 0xFFFFFFFF;
do {
$t21 = __loadF64($l2 + 424);
$l22 = $t21;
$t22 = ($l22 > (0.0));
if ($t22) { break 1; }
$l23 = 0;
__storeI328($l11 + 3040, 0);
break 3;
} while (false);
F1531::run(($l11 + 3040) & 0xFFFFFFFF, $l0, $l3, $l4, $l1, ($l11 + 3176) & 0xFFFFFFFF, $l2, $l5, $l6, $l17);
$l23 = 1;
$t23 = __loadI328U($l11 + 3040);
$t24 = $t23;
if ($t24) { break 2; }
__storeI328($l11 + 96, 1);
$t25 = __loadI64($l11 + 3120);
__storeI64($l11 + 104, $t25);
$t26 = __loadI64($l11 + 3128);
__storeI64($l11 + 112, $t26);
$t27 = __loadI64($l11 + 3136);
__storeI64($l11 + 120, $t27);
$t28 = __loadI64($l11 + 3144);
__storeI64($l11 + 128, $t28);
F1532::run(($l11 + 2880) & 0xFFFFFFFF, $l0, $l3, $l4, $l1, ($l11 + 3176) & 0xFFFFFFFF, ($l11 + 96) & 0xFFFFFFFF, $l2, $l5, $l6, $l17);
$l23 = 0;
break 3;
} while (false);
$l23 = 0;
__storeI328($l11 + 2880, 0);
__storeI328($l11 + 3040, 0);
$l24 = 0;
break 3;
} while (false);
__storeI328($l11 + 2880, 0);
} while (false);
$l24 = 0;
$t29 = ($l18 ^ 1) | $l23;
if ($t29) { break 1; }
$l23 = 0;
$t30 = __loadI328U($l11 + 2880);
$t31 = $t30;
if ($t31) { break 1; }
$t32 = __loadI64((($l2 + 64) & 0xFFFFFFFF));
$l16 = $t32;
$t33 = __loadI64((($l2 + 56) & 0xFFFFFFFF));
$t34 = (((($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $t33) === 0);
if ($t34) { break 1; }
$t35 = (((int)(($l22 > (0.0)))) === 0);
if ($t35) { break 1; }
$t36 = F1524::run($l0, $l3, 4, $l1);
$l24 = $t36;
} while (false);
$l25 = 0.75;
do {
$t37 = __loadI328U($l2 + 488);
$t38 = $t37;
if ($t38) { break 1; }
$t39 = F2010::run($l2);
$l25 = $t39;
} while (false);
$t40 = __loadF64($l2 + 400);
$l26 = $l25 * $t40;
$l1 = 0;
do {
do {
$t41 = __loadI328U($l2 + 108);
$t42 = ($t41 === 1);
if ($t42) { break 1; }
$l27 = 0;
break 2;
} while (false);
$l27 = 0;
$l7 = ($l7) ? $l17 : $l21;
$t43 = ($l7 < 16777216);
if ($t43) { break 1; }
$t44 = __loadF64($l2 + 432);
$l1 = ((int)(($t44 > (0.0)))) & ((int)(($l26 > (0.0))));
$l27 = ($l1) ? $l7 : 0;
} while (false);
do {
do {
do {
do {
$t45 = __loadF64($l2 + 432);
$l22 = $t45;
$l28 = ((int)(($l22 > (0.0)))) & ((int)(($l26 > (0.0))));
$t46 = $l28;
if ($t46) { break 1; }
__storeI328($l11 + 2800, 0);
break 2;
} while (false);
$l7 = ($l2 + 80) & 0xFFFFFFFF;
F1531::run(($l11 + 2800) & 0xFFFFFFFF, $l0, $l3, $l4, $l7, ($l11 + 3176) & 0xFFFFFFFF, $l2, $l5, $l6, $l17);
$t47 = __loadI328U($l11 + 2800);
$t48 = ($t47 === 0);
if ($t48) { break 2; }
} while (false);
__storeI328($l11 + 2640, 0);
break 2;
} while (false);
__storeI328($l11 + 56, 1);
$t49 = __loadI64($l11 + 3120);
__storeI64($l11 + 64, $t49);
$t50 = __loadI64($l11 + 3128);
__storeI64($l11 + 72, $t50);
$t51 = __loadI64($l11 + 3136);
__storeI64($l11 + 80, $t51);
$t52 = __loadI64($l11 + 3144);
__storeI64($l11 + 88, $t52);
F1532::run(($l11 + 2640) & 0xFFFFFFFF, $l0, $l3, $l4, $l7, ($l11 + 3176) & 0xFFFFFFFF, ($l11 + 56) & 0xFFFFFFFF, $l2, $l5, $l6, $l17);
$l28 = 0;
} while (false);
$l21 = 1;
$l7 = 1;
do {
$t53 = ($l18 ^ 1) | $l23;
if ($t53) { break 1; }
$l7 = 1;
$t54 = __loadI328U($l11 + 2880);
$t55 = $t54 & 255;
if ($t55) { break 1; }
$l7 = (int)((($l24 & 255) !== 0));
} while (false);
do {
$t56 = $l1 | $l28;
if ($t56) { break 1; }
$t57 = __loadI328U($l11 + 2640);
$l21 = $t57;
$t58 = $l7 | $l21;
if ($t58) { break 1; }
do {
$t59 = __loadI328U($l11 + 2880);
$t60 = ($t59 !== 1);
if ($t60) { break 1; }
F137::run(($l11 + 2880) & 0xFFFFFFFF);
} while (false);
do {
$t61 = ($l23 === 0);
if ($t61) { break 1; }
F136::run(($l11 + 3040) & 0xFFFFFFFF);
} while (false);
$t62 = __loadI64($l11 + 3168);
$t63 = ($t62 === 0);
if ($t63) { break 2; }
F85::run($l15);
break 2;
} while (false);
$l29 = $l20 << (8 & 63);
$l30 = $l19;
$l31 = __shru64($l24, 32);
$l32 = $l27 << (8 & 63);
$l33 = $l1;
$l34 = $l13 * $l22;
$l17 = (((int)(($l13 < (1.0)))) & $l7) & $l21;
$t64 = __loadF64($l2 + 424);
$l35 = $t64;
$l36 = $l13 * $l35;
$l1 = 0;
$l18 = 0;
$l37 = 0;
do {
$t65 = __loadI64($l2 + 120);
$l16 = $t65;
$t66 = ($l16 === 0);
if ($t66) { break 1; }
F78::run(($l11 + 8) & 0xFFFFFFFF, 0, 0, 0, 8, $l16, 0, 2534058697);
$t67 = __loadI32($l11 + 8);
$l18 = $t67;
$t68 = __loadI64($l11 + 24);
$l37 = $t68;
} while (false);
$l29 = $l29 | $l30;
$l20 = ($l31 & 0xFFFFFFFF);
$l30 = $l32 | $l33;
$l38 = ($l17) ? $l22 : $l34;
$l34 = ($l17) ? $l35 : $l36;
__storeI64($l11 + 2632, $l37);
__storeI64($l11 + 2624, 0);
__storeI32($l11 + 2620, 0);
__storeI32($l11 + 2616, $l18);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t69 = ($l16 === 0);
if ($t69) { break 2; }
$t70 = __loadI32($l2 + 112);
$t71 = __loadF64((($t70 + $l1) & 0xFFFFFFFF));
$l22 = $t71;
$t72 = F74::run(($l11 + 2616) & 0xFFFFFFFF, 8, 2534058697);
__storeF64($t72, $l25 * $l22);
$l16 = __add64($l16, -1);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t73 = ($l17 === 0);
if ($t73) { break 1; }
F1794::run($l10, $l13);
} while (false);
__storeI6432($l11 + 2600, $l29);
__storeI648((($l11 + 2604) & 0xFFFFFFFF), __shru64($l29, 32));
__storeI328($l11 + 2480, 0);
$t74 = __loadI64($l11 + 3152);
__storeI64($l11 + 2520, $t74);
$t75 = __loadI64($l11 + 3160);
__storeI64($l11 + 2528, $t75);
$t76 = __loadI64($l11 + 3168);
__storeI64($l11 + 2536, $t76);
$t77 = __loadI328U($l2 + 489);
$l18 = $t77;
$t78 = __loadF64($l2 + 408);
$l22 = $t78;
$t79 = __loadI328U($l2 + 479);
$l1 = $t79;
$t80 = __loadI328U($l2 + 480);
$l23 = $t80;
$t81 = __loadI328U($l2 + 481);
$l19 = $t81;
$l27 = ($l11 + 2320) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l27, ($l11 + 3040) & 0xFFFFFFFF, 80);
__storeI6432($l11 + 2605, $l30);
__storeI648((($l11 + 2609) & 0xFFFFFFFF), __shru64($l30, 32));
__storeI328($l11 + 2610, $l19);
__storeI328($l11 + 2612, $l23);
__storeI328($l11 + 2611, $l1);
__storeF64($l11 + 2568, $l26);
__storeF64($l11 + 2592, $l38);
__storeF64($l11 + 2584, $l34);
__storeF64($l11 + 2576, $l25 * $l22);
$t82 = __loadI64($l11 + 2616);
__storeI64($l11 + 2544, $t82);
$t83 = __loadI64($l11 + 2624);
__storeI64($l11 + 2552, $t83);
$t84 = __loadI64($l11 + 2632);
__storeI64($l11 + 2560, $t84);
__copy($__bloodpdfEngineM, ($l11 + 2000) & 0xFFFFFFFF, ($l11 + 2880) & 0xFFFFFFFF, 160);
__copy($__bloodpdfEngineM, ($l11 + 2400) & 0xFFFFFFFF, ($l11 + 2800) & 0xFFFFFFFF, 80);
__copy($__bloodpdfEngineM, ((($l11 + 2000) & 0xFFFFFFFF) + 160) & 0xFFFFFFFF, ($l11 + 2640) & 0xFFFFFFFF, 160);
__storeI328($l11 + 2613, $l18);
do {
do {
do {
do {
$t85 = (($l24 & 255) !== 1);
if ($t85) { break 1; }
do {
do {
do {
$t86 = $l21;
if ($t86) { break 1; }
F1530::run(($l11 + 2000) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 136) & 0xFFFFFFFF, ($l11 + 2000) & 0xFFFFFFFF, 616);
do {
$t87 = $l18 & 1;
if ($t87) { break 1; }
$l1 = $l18 ^ 1;
break 3;
} while (false);
F1374::run($l10, ($l11 + 2000) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
} while (false);
F1527::run(($l11 + 32) & 0xFFFFFFFF, $l14, $l12, $l2);
$t88 = F1528::run($l0, $l20, ($l11 + 3176) & 0xFFFFFFFF, ($l11 + 3176) & 0xFFFFFFFF, ($l11 + 32) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l34, $l8, $l9, $l10, 4096.0);
$t89 = (($l1 & 255) === 0);
if ($t89) { break 3; }
__copy($__bloodpdfEngineM, ($l11 + 1384) & 0xFFFFFFFF, ($l11 + 136) & 0xFFFFFFFF, 616);
$l9 = ($l11 + 1384) & 0xFFFFFFFF;
break 2;
} while (false);
$l3 = 1;
do {
$t90 = F157::run($l34, $l38);
$t91 = ($t90 < (0.999));
if ($t91) { break 1; }
__storeI6432($l11 + 1373, $l30);
__storeI648((($l11 + 1377) & 0xFFFFFFFF), __shru64($l30, 32));
__storeI6432($l11 + 1368, $l29);
__storeI648($l11 + 1372, __shru64($l29, 32));
$l1 = ($l11 + 1368) & 0xFFFFFFFF;
$l16 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t92 = (((int)(($l16 === 0))) === 0);
if ($t92) { break 1; }
$l3 = 0;
break 3;
} while (false);
do {
$t93 = __loadI328U($l1);
$t94 = ($t93 !== 1);
if ($t94) { break 1; }
$l3 = 1;
$t95 = __loadI32((($l1 + 1) & 0xFFFFFFFF));
$t96 = ($t95 < 4278190080);
if ($t96) { break 3; }
} while (false);
$l16 = __add64($l16, -1);
$l1 = ($l1 + 5) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = ($l11 + 2000) & 0xFFFFFFFF;
$t97 = __loadI328U($l2 + 490);
$t98 = (($l21 & ($l7 & ($l3 & $t97))) !== 1);
if ($t98) { break 1; }
$t99 = $l18 & 1;
if ($t99) { break 1; }
$t100 = __loadI32($l11 + 2520);
$l4 = $t100;
$t101 = __loadI64($l11 + 2528);
$l24 = $t101;
__storeI64($l11 + 3224, 0);
__storeI64($l11 + 3216, 0);
__storeI64($l11 + 3208, 0);
$l0 = (($l24 === 0)) ? 1298368 : $l4;
$l1 = 0;
$l22 = 0.0;
$l12 = 0;
$l25 = 0.0;
$l13 = 0.0;
$l26 = 0.0;
$l29 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l3 = (int)(($l12 === $l24));
$t102 = $l3;
if ($t102) { break 1; }
$t103 = !__ltu64($l12, $l24);
if ($t103) { break 7; }
$l2 = ($l12 & 0xFFFFFFFF);
$t104 = __loadI328U((($l4 + (__mul32($l2, 56))) & 0xFFFFFFFF));
$t105 = $t104;
if ($t105) { break 2; }
} while (false);
do {
$t106 = (($l1 & 1) === 0);
if ($t106) { break 1; }
$l16 = __sub64($l12, $l29);
$l16 = (__ltu64($l12, $l16)) ? 0 : $l16;
$l1 = ($l0 + (__mul32((($l29 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t107 = ($l16 === 0);
if ($t107) { break 2; }
$t108 = F74::run(($l11 + 3208) & 0xFFFFFFFF, 56, 530698621);
__copy($__bloodpdfEngineM, $t108, $l1, 56);
$l16 = __add64($l16, -1);
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t109 = $l3;
if ($t109) { break 3; }
$l2 = ($l12 & 0xFFFFFFFF);
$l25 = 0.0;
$l1 = 0;
$l29 = $l12;
$l22 = 0.0;
} while (false);
$l12 = __add64($l12, 1);
do {
do {
do {
$l2 = ($l0 + (__mul32($l2, 56))) & 0xFFFFFFFF;
$t110 = __loadI328U($l2);
$t111 = $t110;
if ($t111 === 0) { break 1; } elseif ($t111 === 1) { break 2; } elseif ($t111 === 2) { break 3; } elseif ($t111 === 3) { continue 4; } else { break 1; }
} while (false);
$t112 = __loadF64($l2 + 16);
$l26 = $t112;
$t113 = __loadF64($l2 + 8);
$l13 = $t113;
continue 3;
} while (false);
$t114 = __loadF64($l2 + 16);
$l6 = $t114 - $l26;
$t115 = __loadF64($l2 + 8);
$l5 = $t115 - $l13;
$l1 = ((int)(((\abs((($l22 * $l6) - ($l25 * $l5)))) > (0.001)))) | $l1;
$t116 = (((int)((((\abs($l5)) + (\abs($l6))) > ((\abs($l25)) + (\abs($l22)))))) === 0);
if ($t116) { continue 2; }
$l22 = $l5;
$l25 = $l6;
continue 2;
} while (false);
$l1 = 1;
continue 1;
}
} while (false);
$t117 = __loadI64($l11 + 3224);
$l16 = $t117;
$t118 = __loadI32($l11 + 3208);
$l1 = $t118;
do {
do {
$t119 = __loadI64($l11 + 3216);
$l12 = $t119;
$t120 = ($l12 === 0);
if ($t120) { break 1; }
$t121 = __loadI32($l11 + 3212);
$l2 = $t121;
__copy($__bloodpdfEngineM, ($l11 + 752) & 0xFFFFFFFF, ($l11 + 2000) & 0xFFFFFFFF, 616);
F2011::run(($l11 + 752) & 0xFFFFFFFF);
do {
$t122 = __loadI64($l11 + 1288);
$t123 = ($t122 === 0);
if ($t123) { break 1; }
$t124 = __loadI6432U($l11 + 1272);
F85::run($t124);
} while (false);
__storeI32($l11 + 1358, 0);
__storeI328($l11 + 1357, 0);
__storeI64($l11 + 1288, $l16);
__storeI64($l11 + 1280, $l12);
__storeI32($l11 + 1276, $l2);
__storeI32($l11 + 1272, $l1);
do {
$t125 = __loadI328U($l11 + 1152);
$t126 = ($t125 !== 1);
if ($t126) { break 1; }
F136::run(($l11 + 1152) & 0xFFFFFFFF);
} while (false);
__storeI328($l11 + 1152, 0);
do {
$t127 = __loadI328U($l11 + 912);
$t128 = ($t127 !== 1);
if ($t128) { break 1; }
F137::run(($l11 + 912) & 0xFFFFFFFF);
} while (false);
__storeI328($l11 + 912, 0);
F1374::run($l10, ($l11 + 752) & 0xFFFFFFFF);
break 2;
} while (false);
$t129 = ($l16 === 0);
if ($t129) { break 1; }
F85::run($l1);
} while (false);
__storeI32($l11 + 2601, 0);
__storeI328($l11 + 2600, 0);
do {
$t130 = __loadI328U($l11 + 2320);
$t131 = ($t130 !== 1);
if ($t131) { break 1; }
F136::run($l27);
} while (false);
__storeI328($l11 + 2320, 0);
do {
$t132 = __loadI328U($l11 + 2000);
$t133 = ($t132 !== 1);
if ($t133) { break 1; }
F137::run(($l11 + 2000) & 0xFFFFFFFF);
} while (false);
__storeI328($l11 + 2000, 0);
} while (false);
F1374::run($l10, $l9);
} while (false);
$t134 = ($l17 === 0);
if ($t134) { break 2; }
F1800::run($l10);
break 2;
} while (false);
F48::run(265349310, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l11 + 3232) & 0xFFFFFFFF;
}
}
