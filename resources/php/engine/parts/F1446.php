<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1446 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 912) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
do {
$t0 = ($l8 > 12);
if ($t0) { break 1; }
$t1 = __loadI64($l1 + 152);
$l10 = $t1;
$t2 = !__ltu64($l2, $l10);
if ($t2) { break 1; }
$t3 = __loadI32($l7 + 904);
$l11 = $t3;
$t4 = ($l11 <= 16383);
if ($t4) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
__storeI32($l7 + 904, ($l11 + 1) & 0xFFFFFFFF);
__storeI64($l9 + 608, 0);
__storeI64($l9 + 600, 48);
$l11 = 0;
__storeI32($l9 + 596, 0);
__storeI32($l9 + 592, 291838);
do {
$t5 = F1018::run(($l9 + 592) & 0xFFFFFFFF, $l3);
$t6 = (($t5 & 1) === 0);
if ($t6) { break 1; }
F1449::run(($l9 + 888) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6);
$t7 = __loadI32($l9 + 888);
$l2 = $t7;
$t8 = __loadI64($l9 + 896);
$l10 = $t8;
F1448::run($l0, (($l10 === 0)) ? 437376 : $l2, $l10);
$t9 = __loadI64($l9 + 904);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
F70::run($l2);
break 2;
} while (false);
$t11 = __loadI32($l3);
$t12 = __loadI64($l3 + 16);
$l12 = $t12;
$l13 = (int)(($l12 < -6917529027641081856));
$l14 = ($l13) ? $l3 : $t11;
do {
$t13 = __loadI64($l3 + 8);
$l12 = __add64((($l13) ? ((__shru64($l12, 56)) & 31) : $t13), -3);
$t14 = __ltu64(2, $l12);
if ($t14) { break 1; }
do {
do {
$t15 = ($l12 & 0xFFFFFFFF);
if ($t15 === 0) { break 2; } elseif ($t15 === 1) { break 3; } elseif ($t15 === 2) { break 1; } else { break 2; }
} while (false);
$t16 = F20::run($l14, 271266, 5);
$t17 = $t16;
if ($t17) { break 2; }
__storeI64($l9 + 584, 0);
__storeI64($l9 + 576, 1);
__storeI32($l9 + 572, 0);
__storeI32($l9 + 568, 263293);
$t18 = F1450::run($l1, $l2, ($l9 + 568) & 0xFFFFFFFF, $l4, $l6);
$l15 = $t18;
__storeI64($l9 + 560, 0);
__storeI64($l9 + 552, 1);
__storeI32($l9 + 548, 0);
__storeI32($l9 + 544, 263119);
$t19 = F1450::run($l1, $l2, ($l9 + 544) & 0xFFFFFFFF, $l5, $l6);
$l16 = $t19;
__storeI64($l9 + 536, 0);
__storeI64($l9 + 528, 5);
__storeI32($l9 + 524, 0);
__storeI32($l9 + 520, 269094);
$t20 = F1450::run($l1, $l2, ($l9 + 520) & 0xFFFFFFFF, $l4, $l6);
$l4 = $t20;
__storeI64($l9 + 512, 0);
__storeI64($l9 + 504, 6);
__storeI32($l9 + 500, 0);
__storeI32($l9 + 496, 264658);
$t21 = F1450::run($l1, $l2, ($l9 + 496) & 0xFFFFFFFF, $l5, $l6);
__storeF64($l0 + 24, $t21);
__storeF64($l0 + 16, $l4);
__storeF64($l0 + 8, $l16);
__storeF64($l0, $l15);
break 3;
} while (false);
$l11 = 1;
$t22 = F20::run($l14, 269322, 3);
$t23 = $t22;
if ($t23) { break 1; }
__storeI64($l9 + 488, 0);
__storeI64($l9 + 480, 1);
__storeI32($l9 + 476, 0);
__storeI32($l9 + 472, 263293);
$t24 = F1450::run($l1, $l2, ($l9 + 472) & 0xFFFFFFFF, $l4, $l6);
$l15 = $t24;
__storeI64($l9 + 464, 0);
__storeI64($l9 + 456, 1);
__storeI32($l9 + 452, 0);
__storeI32($l9 + 448, 263119);
$t25 = F1450::run($l1, $l2, ($l9 + 448) & 0xFFFFFFFF, $l5, $l6);
$l16 = $t25;
__storeI64($l9 + 440, 0);
__storeI64($l9 + 432, 5);
__storeI32($l9 + 428, 0);
__storeI32($l9 + 424, 269094);
F1397::run(($l9 + 144) & 0xFFFFFFFF, $l1, $l2, ($l9 + 424) & 0xFFFFFFFF, $l4, $l6);
__storeI64($l9 + 416, 0);
__storeI64($l9 + 408, 6);
__storeI32($l9 + 404, 0);
__storeI32($l9 + 400, 264658);
$t26 = __loadF64($l9 + 152);
$l17 = $t26;
$t27 = __loadI64($l9 + 144);
$l10 = $t27;
F1397::run(($l9 + 128) & 0xFFFFFFFF, $l1, $l2, ($l9 + 400) & 0xFFFFFFFF, $l5, $l6);
$t28 = __loadF64($l9 + 136);
$l6 = $t28;
$t29 = __loadI64($l9 + 128);
$l12 = $t29;
__storeF64($l0 + 16, (($l10 === 0)) ? $l4 : $l17);
__storeF64($l0 + 8, $l16);
__storeF64($l0, $l15);
__storeF64($l0 + 24, (($l12 === 0)) ? $l5 : $l6);
break 2;
} while (false);
__storeI64($l9 + 392, 0);
__storeI64($l9 + 384, 12);
__storeI32($l9 + 380, 0);
__storeI32($l9 + 376, 288669);
do {
do {
$t30 = F1018::run(($l9 + 376) & 0xFFFFFFFF, $l3);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 1; }
$l11 = ($l8 + 1) & 0xFFFFFFFF;
$t32 = __loadI32($l1 + 144);
$l2 = ((($t32 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l13 = ((($l9 + 776) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l14 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t33 = __loadI32($l2);
$l2 = $t33;
$t34 = ($l2 === 4294967295);
if ($t34) { break 2; }
$t35 = !__ltu64($l2, $l10);
if ($t35) { break 4; }
do {
$t36 = __loadI32($l1 + 144);
$l8 = ($t36 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t37 = __loadI328U($l8 + 26);
$t38 = ($t37 !== 1);
if ($t38) { break 1; }
F189::run(($l9 + 24) & 0xFFFFFFFF, $l1, $l2);
$t39 = __loadI64($l9 + 40);
$l24 = $t39;
__storeI64($l9 + 368, $l24);
$t40 = __loadI64($l9 + 32);
__storeI64($l9 + 360, $t40);
$t41 = __loadI64($l9 + 24);
__storeI64($l9 + 352, $t41);
F1006::run($l9, ($l9 + 352) & 0xFFFFFFFF);
$t42 = __loadI64($l9 + 16);
$l12 = $t42;
$t43 = __loadI64($l9 + 8);
$l25 = $t43;
$t44 = __loadI32($l9);
$l3 = $t44;
do {
$t45 = ($l24 < 1);
if ($t45) { break 1; }
F61::run(($l9 + 352) & 0xFFFFFFFF);
} while (false);
__storeI64($l9 + 872, $l25);
__storeI32($l9 + 868, 0);
__storeI32($l9 + 864, $l3);
__storeI64($l9 + 880, $l12);
F1446::run(($l9 + 832) & 0xFFFFFFFF, $l1, $l2, ($l9 + 864) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l11);
do {
$t46 = ($l12 < 1);
if ($t46) { break 1; }
F61::run(($l9 + 864) & 0xFFFFFFFF);
} while (false);
$t47 = __loadF64($l9 + 856);
$l15 = $t47;
do {
$t48 = __loadF64($l9 + 848);
$l16 = $t48;
$t49 = ($l16 > (0.0));
if ($t49) { break 1; }
$t50 = (((int)(($l15 > (0.0)))) === 0);
if ($t50) { break 2; }
} while (false);
__storeI64($l9 + 344, 0);
__storeI64($l9 + 336, 9);
__storeI32($l9 + 332, 0);
__storeI32($l9 + 328, 267760);
F1005::run(($l9 + 776) & 0xFFFFFFFF, $l1, $l2, ($l9 + 328) & 0xFFFFFFFF);
do {
do {
$t51 = __loadI328U($l9 + 776);
$t52 = ($t51 === 0);
if ($t52) { break 1; }
$t53 = __loadI64($l13 + 16);
__storeI64($l9 + 824, $t53);
$t54 = __loadI64($l13 + 8);
__storeI64($l9 + 816, $t54);
$t55 = __loadI64($l13);
__storeI64($l9 + 808, $t55);
F1019::run(($l9 + 160) & 0xFFFFFFFF, ($l9 + 808) & 0xFFFFFFFF);
do {
$t56 = __loadI64($l9 + 824);
$t57 = ($t56 < 1);
if ($t57) { break 1; }
F61::run(($l9 + 808) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 728) & 0xFFFFFFFF, ($l9 + 160) & 0xFFFFFFFF, 48);
$t58 = __loadF64($l9 + 832);
$t59 = __loadF64($l9 + 840);
F1399::run(($l9 + 704) & 0xFFFFFFFF, $t58, $t59, $l16, $l15, 0.0, 0.0);
$t60 = __loadI32($l9 + 704);
$l2 = $t60;
$t61 = __loadI64($l9 + 712);
$l12 = $t61;
F1400::run(($l9 + 160) & 0xFFFFFFFF, (($l12 === 0)) ? 437376 : $l2, $l12, ($l9 + 728) & 0xFFFFFFFF);
do {
$t62 = __loadI64($l9 + 720);
$t63 = ($t62 === 0);
if ($t63) { break 1; }
F70::run($l2);
} while (false);
do {
$t64 = ($l22 === 0);
if ($t64) { break 1; }
F70::run($l23);
} while (false);
$t65 = __loadI64($l9 + 176);
$l22 = $t65;
$t66 = __loadI32($l9 + 160);
$l23 = $t66;
$t67 = __loadI64($l9 + 168);
$l12 = $t67;
F1448::run(($l9 + 616) & 0xFFFFFFFF, (($l12 === 0)) ? 437376 : $l23, $l12);
break 2;
} while (false);
$t68 = __loadI64($l9 + 856);
__storeI64($l9 + 640, $t68);
$t69 = __loadI64($l9 + 848);
__storeI64($l9 + 632, $t69);
$t70 = __loadI64($l9 + 840);
__storeI64($l9 + 624, $t70);
$t71 = __loadI64($l9 + 832);
__storeI64($l9 + 616, $t71);
} while (false);
$t72 = __loadF64($l9 + 640);
$l15 = $t72;
$t73 = __loadF64($l9 + 624);
$l16 = $t73;
$t74 = __loadF64($l9 + 616);
$l17 = $t74;
do {
do {
$t75 = __loadF64($l9 + 632);
$l26 = $t75;
$t76 = (((int)(($l26 <= (0.0)))) === 0);
if ($t76) { break 1; }
$t77 = ($l15 <= (0.0));
if ($t77) { break 2; }
} while (false);
do {
$t78 = $l14 & 1;
if ($t78) { break 1; }
$l18 = $l15;
$l19 = $l26;
$l20 = $l16;
$l21 = $l17;
break 2;
} while (false);
$l19 = $l21 + $l19;
$t79 = F54::run($l21, $l17);
$l21 = $t79;
$t80 = F54::run($l20, $l16);
$l27 = $t80;
$t81 = F55::run($l19, $l26 + $l17);
$l19 = $t81 - $l21;
$t82 = F55::run($l20 + $l18, $l15 + $l16);
$l18 = $t82 - $l27;
$l20 = $l27;
} while (false);
$l14 = 1;
} while (false);
$l2 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeF64($l0 + 24, $l18);
__storeF64($l0 + 16, $l19);
__storeF64($l0 + 8, $l20);
__storeF64($l0, $l21);
$t83 = ($l22 === 0);
if ($t83) { break 3; }
F70::run($l23);
break 3;
} while (false);
do {
$t84 = ($l11 === 0);
if ($t84) { break 1; }
$t85 = F20::run($l14, 270243, 3);
$t86 = $t85;
if ($t86) { break 1; }
F1340::run(($l9 + 672) & 0xFFFFFFFF, $l1, $l2);
$t87 = __loadI328U($l9 + 672);
$t88 = ($t87 === 0);
if ($t88) { break 1; }
$t89 = __loadI64($l9 + 696);
$l12 = $t89;
$l3 = ($l9 + 680) & 0xFFFFFFFF;
$t90 = F1451::run($l1, $l7, $l3);
$l10 = $t90;
do {
$t91 = ($l12 < 1);
if ($t91) { break 1; }
F61::run($l3);
} while (false);
$t92 = (($l10 & 255) !== 1);
if ($t92) { break 1; }
__storeI64($l9 + 320, 0);
__storeI64($l9 + 312, 1);
__storeI32($l9 + 308, 0);
__storeI32($l9 + 304, 263293);
$t93 = F1450::run($l1, $l2, ($l9 + 304) & 0xFFFFFFFF, $l4, $l6);
$l15 = $t93;
__storeI64($l9 + 296, 0);
__storeI64($l9 + 288, 1);
__storeI32($l9 + 284, 0);
__storeI32($l9 + 280, 263119);
$t94 = F1450::run($l1, $l2, ($l9 + 280) & 0xFFFFFFFF, $l5, $l6);
$l16 = $t94;
$l11 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
F189::run(($l9 + 104) & 0xFFFFFFFF, $l1, $l11);
$t95 = __loadI64($l9 + 120);
$l24 = $t95;
__storeI64($l9 + 272, $l24);
$t96 = __loadI64($l9 + 112);
__storeI64($l9 + 264, $t96);
$t97 = __loadI64($l9 + 104);
__storeI64($l9 + 256, $t97);
F1006::run(($l9 + 80) & 0xFFFFFFFF, ($l9 + 256) & 0xFFFFFFFF);
$t98 = __loadI64($l9 + 96);
$l10 = $t98;
$t99 = __loadI64($l9 + 88);
$l12 = $t99;
$t100 = __loadI32($l9 + 80);
$l3 = $t100;
do {
$t101 = ($l24 < 1);
if ($t101) { break 1; }
F61::run(($l9 + 256) & 0xFFFFFFFF);
} while (false);
__storeI32($l9 + 652, 0);
__storeI32($l9 + 648, $l3);
__storeI64($l9 + 664, $l10);
__storeI64($l9 + 656, $l12);
do {
$l13 = (int)(($l10 < -6917529027641081856));
$t102 = ((($l13) ? ((__shru64($l10, 56)) & 31) : $l12) !== 6);
if ($t102) { break 1; }
$t103 = F20::run(($l13) ? (($l9 + 648) & 0xFFFFFFFF) : $l3, 268204, 6);
$t104 = $t103;
if ($t104) { break 1; }
do {
$t105 = ($l10 < 1);
if ($t105) { break 1; }
F61::run(($l9 + 648) & 0xFFFFFFFF);
} while (false);
__storeI64($l9 + 248, 0);
__storeI64($l9 + 240, 5);
__storeI32($l9 + 236, 0);
__storeI32($l9 + 232, 269094);
F1397::run(($l9 + 64) & 0xFFFFFFFF, $l1, $l2, ($l9 + 232) & 0xFFFFFFFF, $l4, $l6);
__storeI64($l9 + 224, 0);
__storeI64($l9 + 216, 6);
__storeI32($l9 + 212, 0);
__storeI32($l9 + 208, 264658);
$t106 = __loadF64($l9 + 72);
$l17 = $t106;
$t107 = __loadI64($l9 + 64);
$l10 = $t107;
F1397::run(($l9 + 48) & 0xFFFFFFFF, $l1, $l2, ($l9 + 208) & 0xFFFFFFFF, $l5, $l6);
$t108 = __loadF64($l9 + 56);
$l6 = $t108;
$t109 = __loadI64($l9 + 48);
$l12 = $t109;
__storeF64($l0 + 16, (($l10 === 0)) ? $l4 : $l17);
__storeF64($l0 + 8, $l16);
__storeF64($l0, $l15);
__storeF64($l0 + 24, (($l12 === 0)) ? $l5 : $l6);
break 4;
} while (false);
F1446::run(($l9 + 160) & 0xFFFFFFFF, $l1, $l11, ($l9 + 648) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, ($l8 + 1) & 0xFFFFFFFF);
do {
$t110 = ($l10 < 1);
if ($t110) { break 1; }
F61::run(($l9 + 648) & 0xFFFFFFFF);
} while (false);
$t111 = __loadF64($l9 + 160);
$l6 = $t111;
$t112 = __loadF64($l9 + 168);
$l5 = $t112;
$t113 = __loadF64($l9 + 176);
$l4 = $t113;
$t114 = __loadF64($l9 + 184);
__storeF64($l0 + 24, $t114);
__storeF64($l0 + 16, $l4);
__storeF64($l0 + 8, $l16 + $l5);
__storeF64($l0, $l15 + $l6);
break 3;
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F41::run(1306029916, 147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l9 + 912) & 0xFFFFFFFF;
}
}
