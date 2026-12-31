<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1335 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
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
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0;
$l10 = ($__bloodpdfEngineG0 - 10448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
__fill($__bloodpdfEngineM, ($l10 + 6856) & 0xFFFFFFFF, 0, 336);
__fill($__bloodpdfEngineM, ($l10 + 6424) & 0xFFFFFFFF, 0, 336);
__fill($__bloodpdfEngineM, ($l10 + 5272) & 0xFFFFFFFF, 0, 336);
__storeI64($l10 + 4664, 0);
__storeI64($l10 + 4656, 0);
__storeI64($l10 + 4648, 0);
__storeI64($l10 + 4504, 0);
__storeI64($l10 + 4512, 0);
__storeI64($l10 + 4520, 0);
__storeI64($l10 + 4104, 0);
__storeI64($l10 + 4112, 0);
__storeI64($l10 + 4120, 0);
do {
$t0 = ($l7 > 16);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 152);
$l11 = $t1;
$l12 = $l1;
$t2 = !__ltu64($l12, $l11);
if ($t2) { break 1; }
$t3 = __loadI32($l5 + 896);
$l13 = $t3;
$t4 = ($l13 >= 65536);
if ($t4) { break 1; }
__storeI32($l5 + 896, ($l13 + 1) & 0xFFFFFFFF);
$t5 = __loadI32($l0 + 144);
$l14 = $t5;
$l13 = ($l14 + (__mul32($l1, 28))) & 0xFFFFFFFF;
$t6 = __loadI328U($l13 + 26);
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
$t8 = __loadI32($l13 + 4);
$l13 = $t8;
F189::run(($l10 + 1816) & 0xFFFFFFFF, $l0, $l1);
$t9 = __loadI64($l10 + 1832);
$l15 = $t9;
__storeI64($l10 + 5264, $l15);
$t10 = __loadI64($l10 + 1824);
__storeI64($l10 + 5256, $t10);
$t11 = __loadI64($l10 + 1816);
__storeI64($l10 + 5248, $t11);
F1006::run(($l10 + 1792) & 0xFFFFFFFF, ($l10 + 5248) & 0xFFFFFFFF);
$t12 = __loadI64($l10 + 1808);
$l16 = $t12;
$t13 = __loadI64($l10 + 1800);
$l17 = $t13;
$t14 = __loadI32($l10 + 1792);
$l18 = $t14;
do {
$t15 = ($l15 < 1);
if ($t15) { break 1; }
F61::run(($l10 + 5248) & 0xFFFFFFFF);
} while (false);
__storeI64($l10 + 10136, $l16);
__storeI64($l10 + 10128, $l17);
__storeI32($l10 + 10124, 0);
__storeI32($l10 + 10120, $l18);
__storeI64($l10 + 5240, 0);
__storeI64($l10 + 5232, 98);
__storeI32($l10 + 5228, 0);
__storeI32($l10 + 5224, 286232);
do {
$t16 = F1018::run(($l10 + 5224) & 0xFFFFFFFF, ($l10 + 10120) & 0xFFFFFFFF);
$t17 = (($t16 & 1) === 0);
if ($t17) { break 1; }
$t18 = ($l16 < 1);
if ($t18) { break 2; }
F61::run(($l10 + 10120) & 0xFFFFFFFF);
break 2;
} while (false);
F1055::run(($l10 + 3112) & 0xFFFFFFFF, $l2);
__copy($__bloodpdfEngineM, ($l10 + 9656) & 0xFFFFFFFF, ($l10 + 3112) & 0xFFFFFFFF, 464);
F1002::run(($l10 + 9656) & 0xFFFFFFFF, $l0, $l1, $l3, $l4, $l6, 0);
do {
do {
$t19 = __loadI328U($l10 + 10109);
$t20 = $t19;
if ($t20) { break 1; }
$t21 = __loadF64($l10 + 10048);
$t22 = (((int)(($t21 <= (0.0)))) === 0);
if ($t22) { break 2; }
} while (false);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
$t23 = ($l16 < 1);
if ($t23) { break 2; }
F61::run(($l10 + 10120) & 0xFFFFFFFF);
break 2;
} while (false);
$l19 = 0;
$l20 = 0;
do {
$t24 = __loadI64($l10 + 9880);
$l15 = $t24;
$t25 = __loadI64($l10 + 9872);
$t26 = (((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $t25) === 0);
if ($t26) { break 1; }
do {
do {
$l2 = ($l5 + 256) & 0xFFFFFFFF;
$l18 = ($l10 + 9864) & 0xFFFFFFFF;
$t27 = F492::run($l2, $l18);
$l15 = $t27;
$t28 = (($l15 & 255) !== 1);
if ($t28) { break 1; }
$l15 = $l15 & -4294967295;
break 2;
} while (false);
$l20 = 0;
$t29 = __loadI328U($l5 + 908);
$t30 = $t29;
if ($t30) { break 2; }
F1330::run($l0, $l5);
$t31 = F492::run($l2, $l18);
$l15 = $t31;
} while (false);
$l20 = 0;
$t32 = (($l15 & 255) !== 1);
if ($t32) { break 1; }
$l17 = 0;
__storeI64($l10 + 5216, 0);
__storeI64($l10 + 5208, 13);
__storeI32($l10 + 5204, 0);
__storeI32($l10 + 5200, 265374);
$l21 = ((__shru64($l15, 32)) & 0xFFFFFFFF);
F1005::run(($l10 + 3080) & 0xFFFFFFFF, $l0, $l21, ($l10 + 5200) & 0xFFFFFFFF);
do {
do {
$t33 = __loadI328U($l10 + 3080);
$t34 = ($t33 === 1);
if ($t34) { break 1; }
$l15 = 14;
$l2 = 270232;
$l18 = 0;
break 2;
} while (false);
$t35 = __loadI64($l10 + 3104);
$l17 = $t35;
$t36 = __loadI64($l10 + 3096);
$l15 = $t36;
$t37 = __loadI32($l10 + 3092);
$l18 = $t37;
$t38 = __loadI32($l10 + 3088);
$l2 = $t38;
} while (false);
__storeI64($l10 + 5184, $l15);
__storeI32($l10 + 5180, $l18);
__storeI32($l10 + 5176, $l2);
__storeI64($l10 + 5192, $l17);
F1006::run(($l10 + 1768) & 0xFFFFFFFF, ($l10 + 5176) & 0xFFFFFFFF);
__storeI32($l10 + 3060, 0);
$t39 = __loadI64($l10 + 1784);
$l15 = $t39;
__storeI64($l10 + 3072, $l15);
$t40 = __loadI64($l10 + 1776);
$l22 = $t40;
__storeI64($l10 + 3064, $l22);
$t41 = __loadI32($l10 + 1768);
$l18 = $t41;
__storeI32($l10 + 3056, $l18);
do {
$t42 = ($l17 < 1);
if ($t42) { break 1; }
F61::run(($l10 + 5176) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
do {
$l20 = (int)(($l15 < -6917529027641081856));
$t43 = ((($l20) ? ((__shru64($l15, 56)) & 31) : $l22) !== 17);
if ($t43) { break 1; }
$t44 = F20::run(($l20) ? (($l10 + 3056) & 0xFFFFFFFF) : $l18, 263210, 17);
$l2 = (int)(($t44 === 0));
} while (false);
do {
$t45 = ($l15 < 1);
if ($t45) { break 1; }
F61::run(($l10 + 3056) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 9608) & 0xFFFFFFFF, ($l10 + 9656) & 0xFFFFFFFF, 48);
$l23 = $l4;
$l24 = $l3;
do {
$t46 = ($l2 === 0);
if ($t46) { break 1; }
$t47 = __loadF64($l10 + 10072);
F1446::run(($l10 + 9576) & 0xFFFFFFFF, $l0, $l1, ($l10 + 10120) & 0xFFFFFFFF, $l3, $l4, $t47, $l5, 0);
do {
do {
$t48 = __loadF64($l10 + 9592);
$l23 = $t48;
$t49 = ($l23 <= (1.0E-9));
if ($t49) { break 1; }
$t50 = __loadF64($l10 + 9600);
$l24 = $t50;
$t51 = (((int)(($l24 <= (1.0E-9)))) === 0);
if ($t51) { break 2; }
} while (false);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
$t52 = ($l16 < 1);
if ($t52) { break 4; }
F61::run(($l10 + 10120) & 0xFFFFFFFF);
break 4;
} while (false);
__storeI64($l10 + 5136, 0);
__storeF64($l10 + 5128, $l23);
__storeI64($l10 + 5144, 0);
$t53 = __loadF64($l10 + 9584);
__storeF64($l10 + 5168, $t53);
$t54 = __loadF64($l10 + 9576);
__storeF64($l10 + 5160, $t54);
__storeF64($l10 + 5152, $l24);
F1020::run(($l10 + 9608) & 0xFFFFFFFF, ($l10 + 9656) & 0xFFFFFFFF, ($l10 + 5128) & 0xFFFFFFFF);
$l23 = 1.0;
$l24 = 1.0;
} while (false);
__storeI64($l10 + 9568, 0);
__storeI64($l10 + 9560, 0);
__storeI64($l10 + 9552, 0);
$t55 = __loadF64($l10 + 10072);
$t56 = F1447::run($l0, $l21, ($l10 + 9608) & 0xFFFFFFFF, $l24, $l23, $t55, $l5, $l6, ($l10 + 9552) & 0xFFFFFFFF);
$l18 = $t56;
$t57 = __loadI32($l10 + 9552);
$l21 = $t57;
$t58 = __loadI64($l10 + 9560);
$l15 = $t58;
$l2 = (int)(($l15 === 0));
F1448::run(($l10 + 9520) & 0xFFFFFFFF, ($l2) ? 437376 : $l21, $l15);
do {
do {
$t59 = $l2;
if ($t59) { break 1; }
$t60 = __loadF64($l10 + 9536);
$t61 = ($t60 <= (1.0E-9));
if ($t61) { break 1; }
$t62 = __loadF64($l10 + 9544);
$t63 = (((int)(($t62 <= (1.0E-9)))) === 0);
if ($t63) { break 2; }
} while (false);
do {
$t64 = __loadI64($l10 + 9568);
$t65 = ($t64 === 0);
if ($t65) { break 1; }
F70::run($l21);
} while (false);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
$t66 = ($l16 < 1);
if ($t66) { break 3; }
F61::run(($l10 + 10120) & 0xFFFFFFFF);
break 3;
} while (false);
$t67 = __loadI32($l9);
$l2 = $t67;
do {
$t68 = __loadI64($l9 + 8);
$l15 = $t68;
$t69 = __loadI64($l9 + 16);
$l17 = $t69;
$t70 = __ltu64($l15, $l17);
if ($t70) { break 1; }
F68::run(($l10 + 1752) & 0xFFFFFFFF, $l2, $l15, $l17, 584, 1057053569);
$t71 = __loadI32($l10 + 1752);
$l2 = $t71;
$t72 = __loadI64($l10 + 1760);
$l17 = $t72;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l17);
__storeI32($l9, $l2);
} while (false);
$l18 = $l18 & 255;
__storeI328((($l2 + (__mul32((($l15 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 2);
$l17 = __add64($l15, 1);
__storeI64($l9 + 8, $l17);
$t73 = __loadI32($l9);
$l2 = $t73;
do {
$t74 = __loadI64($l9 + 16);
$l22 = $t74;
$t75 = __ltu64($l17, $l22);
if ($t75) { break 1; }
F68::run(($l10 + 1736) & 0xFFFFFFFF, $l2, $l17, $l22, 584, 1057053569);
$t76 = __loadI32($l10 + 1736);
$l2 = $t76;
$t77 = __loadI64($l10 + 1744);
$l22 = $t77;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l22);
__storeI32($l9, $l2);
} while (false);
$l2 = ($l2 + (__mul32((($l17 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$t78 = __loadI64($l10 + 9568);
__storeI64($l2 + 24, $t78);
$t79 = __loadI64($l10 + 9560);
__storeI64($l2 + 16, $t79);
$t80 = __loadI64($l10 + 9552);
__storeI64($l2 + 8, $t80);
__storeI328($l2 + 32, $l18);
__storeI328($l2, 13);
__storeI64($l9 + 8, __add64($l15, 2));
$l20 = 1;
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
$t81 = ($l7 > 11);
if ($t81) { break 1; }
$t82 = __loadI64($l10 + 9904);
$l15 = $t82;
$t83 = __loadI64($l10 + 9896);
$t84 = (((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $t83) === 0);
if ($t84) { break 1; }
do {
do {
$l2 = ($l5 + 640) & 0xFFFFFFFF;
$l18 = ($l10 + 9888) & 0xFFFFFFFF;
$t85 = F492::run($l2, $l18);
$l15 = $t85;
$t86 = (($l15 & 255) !== 1);
if ($t86) { break 1; }
$l15 = $l15 & -4294967295;
break 2;
} while (false);
$t87 = __loadI328U($l5 + 908);
$t88 = $t87;
if ($t88) { break 2; }
F1330::run($l0, $l5);
$t89 = F492::run($l2, $l18);
$l15 = $t89;
} while (false);
$t90 = (($l15 & 255) !== 1);
if ($t90) { break 1; }
$l17 = 0;
__storeI64($l10 + 5120, 0);
__storeI64($l10 + 5112, 9);
$l18 = 0;
__storeI32($l10 + 5108, 0);
__storeI32($l10 + 5104, 265364);
$l25 = __shru64($l15, 32);
$l2 = ($l25 & 0xFFFFFFFF);
F1005::run(($l10 + 3024) & 0xFFFFFFFF, $l0, $l2, ($l10 + 5104) & 0xFFFFFFFF);
do {
do {
$t91 = __loadI328U($l10 + 3024);
$t92 = ($t91 === 1);
if ($t92) { break 1; }
$l15 = 17;
$l21 = 263210;
break 2;
} while (false);
$t93 = __loadI64($l10 + 3048);
$l17 = $t93;
$t94 = __loadI64($l10 + 3040);
$l15 = $t94;
$t95 = __loadI32($l10 + 3036);
$l18 = $t95;
$t96 = __loadI32($l10 + 3032);
$l21 = $t96;
} while (false);
__storeI64($l10 + 5096, $l17);
__storeI64($l10 + 5088, $l15);
__storeI32($l10 + 5084, $l18);
__storeI32($l10 + 5080, $l21);
F59::run(($l10 + 1712) & 0xFFFFFFFF, ($l10 + 5080) & 0xFFFFFFFF);
$t97 = __loadI64($l10 + 1728);
$l17 = $t97;
__storeI64($l10 + 5072, $l17);
$t98 = __loadI64($l10 + 1720);
__storeI64($l10 + 5064, $t98);
$t99 = __loadI64($l10 + 1712);
__storeI64($l10 + 5056, $t99);
do {
$t100 = __loadI64($l10 + 5096);
$t101 = ($t100 < 1);
if ($t101) { break 1; }
F61::run(($l10 + 5080) & 0xFFFFFFFF);
} while (false);
F1006::run(($l10 + 1688) & 0xFFFFFFFF, ($l10 + 5056) & 0xFFFFFFFF);
$t102 = __loadI64($l10 + 1704);
$l15 = $t102;
$t103 = __loadI64($l10 + 1696);
$l26 = $t103;
$t104 = __loadI32($l10 + 1688);
$l18 = $t104;
do {
$t105 = ($l17 < 1);
if ($t105) { break 1; }
F61::run(($l10 + 5056) & 0xFFFFFFFF);
} while (false);
__storeI64($l10 + 9512, $l15);
__storeI64($l10 + 9504, $l26);
$l21 = 0;
__storeI32($l10 + 9500, 0);
__storeI32($l10 + 9496, $l18);
$l17 = 0;
__storeI64($l10 + 5048, 0);
__storeI64($l10 + 5040, 16);
__storeI32($l10 + 5036, 0);
__storeI32($l10 + 5032, 265308);
F1005::run(($l10 + 2992) & 0xFFFFFFFF, $l0, $l2, ($l10 + 5032) & 0xFFFFFFFF);
do {
do {
$t106 = __loadI328U($l10 + 2992);
$t107 = ($t106 === 1);
if ($t107) { break 1; }
$l22 = 14;
$l27 = 270232;
break 2;
} while (false);
$t108 = __loadI64($l10 + 3016);
$l17 = $t108;
$t109 = __loadI64($l10 + 3008);
$l22 = $t109;
$t110 = __loadI32($l10 + 3004);
$l21 = $t110;
$t111 = __loadI32($l10 + 3000);
$l27 = $t111;
} while (false);
__storeI64($l10 + 5024, $l17);
__storeI64($l10 + 5016, $l22);
__storeI32($l10 + 5012, $l21);
__storeI32($l10 + 5008, $l27);
F59::run(($l10 + 1664) & 0xFFFFFFFF, ($l10 + 5008) & 0xFFFFFFFF);
$t112 = __loadI64($l10 + 1680);
$l17 = $t112;
__storeI64($l10 + 5000, $l17);
$t113 = __loadI64($l10 + 1672);
__storeI64($l10 + 4992, $t113);
$t114 = __loadI64($l10 + 1664);
__storeI64($l10 + 4984, $t114);
do {
$t115 = __loadI64($l10 + 5024);
$t116 = ($t115 < 1);
if ($t116) { break 1; }
F61::run(($l10 + 5008) & 0xFFFFFFFF);
} while (false);
F1006::run(($l10 + 1640) & 0xFFFFFFFF, ($l10 + 4984) & 0xFFFFFFFF);
$t117 = __loadI64($l10 + 1656);
$l22 = $t117;
$t118 = __loadI64($l10 + 1648);
$l28 = $t118;
$t119 = __loadI32($l10 + 1640);
$l29 = $t119;
do {
$t120 = ($l17 < 1);
if ($t120) { break 1; }
F61::run(($l10 + 4984) & 0xFFFFFFFF);
} while (false);
__storeI64($l10 + 9488, $l22);
__storeI64($l10 + 9480, $l28);
$l21 = 0;
__storeI32($l10 + 9476, 0);
__storeI32($l10 + 9472, $l29);
$l17 = 0;
__storeI64($l10 + 4976, 0);
$l30 = 9;
__storeI64($l10 + 4968, 9);
__storeI32($l10 + 4964, 0);
__storeI32($l10 + 4960, 270386);
F1005::run(($l10 + 2960) & 0xFFFFFFFF, $l0, $l2, ($l10 + 4960) & 0xFFFFFFFF);
$l27 = 271437;
do {
$t121 = __loadI328U($l10 + 2960);
$t122 = ($t121 !== 1);
if ($t122) { break 1; }
$t123 = __loadI64($l10 + 2984);
$l17 = $t123;
$t124 = __loadI64($l10 + 2976);
$l30 = $t124;
$t125 = __loadI32($l10 + 2972);
$l21 = $t125;
$t126 = __loadI32($l10 + 2968);
$l27 = $t126;
} while (false);
__storeI64($l10 + 4952, $l17);
__storeI64($l10 + 4944, $l30);
__storeI32($l10 + 4940, $l21);
__storeI32($l10 + 4936, $l27);
F59::run(($l10 + 1616) & 0xFFFFFFFF, ($l10 + 4936) & 0xFFFFFFFF);
$t127 = __loadI64($l10 + 1632);
$l31 = $t127;
__storeI64($l10 + 4928, $l31);
$t128 = __loadI64($l10 + 1624);
__storeI64($l10 + 4920, $t128);
$t129 = __loadI64($l10 + 1616);
__storeI64($l10 + 4912, $t129);
do {
$t130 = __loadI64($l10 + 4952);
$t131 = ($t130 < 1);
if ($t131) { break 1; }
F61::run(($l10 + 4936) & 0xFFFFFFFF);
} while (false);
F1006::run(($l10 + 1592) & 0xFFFFFFFF, ($l10 + 4912) & 0xFFFFFFFF);
$t132 = __loadI64($l10 + 1608);
$l17 = $t132;
$t133 = __loadI64($l10 + 1600);
$l30 = $t133;
$t134 = __loadI32($l10 + 1592);
$l21 = $t134;
do {
$t135 = ($l31 < 1);
if ($t135) { break 1; }
F61::run(($l10 + 4912) & 0xFFFFFFFF);
} while (false);
$l27 = 0;
__storeI32($l10 + 9452, 0);
__storeI32($l10 + 9448, $l21);
__storeI64($l10 + 9464, $l17);
__storeI64($l10 + 9456, $l30);
do {
$l32 = (int)(($l17 < -6917529027641081856));
$t136 = ((($l32) ? ((__shru64($l17, 56)) & 31) : $l30) !== 5);
if ($t136) { break 1; }
$t137 = F20::run(($l32) ? (($l10 + 9448) & 0xFFFFFFFF) : $l21, 272458, 5);
$l27 = (int)(($t137 === 0));
} while (false);
do {
$t138 = ($l17 < 1);
if ($t138) { break 1; }
F61::run(($l10 + 9448) & 0xFFFFFFFF);
} while (false);
$l21 = 0;
$t139 = __loadF64($l10 + 10072);
F1446::run(($l10 + 9416) & 0xFFFFFFFF, $l0, $l1, ($l10 + 10120) & 0xFFFFFFFF, $l3, $l4, $t139, $l5, 0);
do {
$l32 = (int)(($l15 < -6917529027641081856));
$t140 = ((($l32) ? ((__shru64($l15, 56)) & 31) : $l26) !== 14);
if ($t140) { break 1; }
$t141 = F20::run(($l32) ? (($l10 + 9496) & 0xFFFFFFFF) : $l18, 270232, 14);
$l21 = (int)(($t141 === 0));
} while (false);
do {
$t142 = ($l15 < 1);
if ($t142) { break 1; }
F61::run(($l10 + 9496) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t143 = $l21;
if ($t143) { break 1; }
__storeI64($l10 + 4808, 0);
__storeI64($l10 + 4800, 1);
__storeI32($l10 + 4796, 0);
__storeI32($l10 + 4792, 263293);
F1005::run(($l10 + 9360) & 0xFFFFFFFF, $l0, $l2, ($l10 + 4792) & 0xFFFFFFFF);
$l24 = -0.1;
$l33 = -0.1;
do {
$t144 = __loadI328U($l10 + 9360);
$t145 = ($t144 === 0);
if ($t145) { break 1; }
$t146 = __loadI64($l10 + 9384);
__storeI64($l10 + 9408, $t146);
$t147 = __loadI64($l10 + 9376);
__storeI64($l10 + 9400, $t147);
$t148 = __loadI64($l10 + 9368);
__storeI64($l10 + 9392, $t148);
$t149 = F1402::run(($l10 + 9392) & 0xFFFFFFFF, -0.1);
$l33 = $t149;
$t150 = __loadI64($l10 + 9408);
$t151 = ($t150 <= 0);
if ($t151) { break 1; }
F61::run(($l10 + 9392) & 0xFFFFFFFF);
} while (false);
__storeI64($l10 + 4784, 0);
__storeI64($l10 + 4776, 1);
__storeI32($l10 + 4772, 0);
__storeI32($l10 + 4768, 263119);
F1005::run(($l10 + 9304) & 0xFFFFFFFF, $l0, $l2, ($l10 + 4768) & 0xFFFFFFFF);
$t152 = __loadI328U($l10 + 9304);
$t153 = ($t152 === 0);
if ($t153) { break 2; }
$t154 = __loadI64($l10 + 9328);
__storeI64($l10 + 9352, $t154);
$t155 = __loadI64($l10 + 9320);
__storeI64($l10 + 9344, $t155);
$t156 = __loadI64($l10 + 9312);
__storeI64($l10 + 9336, $t156);
$t157 = F1402::run(($l10 + 9336) & 0xFFFFFFFF, -0.1);
$l24 = $t157;
$t158 = __loadI64($l10 + 9352);
$t159 = ($t158 <= 0);
if ($t159) { break 2; }
F61::run(($l10 + 9336) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l10 + 4904, 0);
__storeI64($l10 + 4896, 1);
__storeI32($l10 + 4892, 0);
__storeI32($l10 + 4888, 263293);
$t160 = __loadF64($l10 + 10072);
F1397::run(($l10 + 1576) & 0xFFFFFFFF, $l0, $l2, ($l10 + 4888) & 0xFFFFFFFF, $l3, $t160);
__storeI64($l10 + 4880, 0);
__storeI64($l10 + 4872, 1);
__storeI32($l10 + 4868, 0);
__storeI32($l10 + 4864, 263119);
$t161 = __loadF64($l10 + 1584);
$l23 = $t161;
$t162 = __loadI64($l10 + 1576);
$l15 = $t162;
$t163 = __loadF64($l10 + 10072);
F1397::run(($l10 + 1560) & 0xFFFFFFFF, $l0, $l2, ($l10 + 4864) & 0xFFFFFFFF, $l4, $t163);
__storeI64($l10 + 4856, 0);
__storeI64($l10 + 4848, 5);
__storeI32($l10 + 4844, 0);
__storeI32($l10 + 4840, 269094);
$t164 = __loadF64($l10 + 1568);
$l24 = $t164;
$t165 = __loadI64($l10 + 1560);
$l17 = $t165;
$t166 = __loadF64($l10 + 10072);
F1397::run(($l10 + 1544) & 0xFFFFFFFF, $l0, $l2, ($l10 + 4840) & 0xFFFFFFFF, $l3, $t166);
__storeI64($l10 + 4832, 0);
__storeI64($l10 + 4824, 6);
__storeI32($l10 + 4820, 0);
__storeI32($l10 + 4816, 264658);
$t167 = __loadF64($l10 + 1552);
$l33 = $t167;
$t168 = __loadI64($l10 + 1544);
$l26 = $t168;
$t169 = __loadF64($l10 + 10072);
F1397::run(($l10 + 1528) & 0xFFFFFFFF, $l0, $l2, ($l10 + 4816) & 0xFFFFFFFF, $l4, $t169);
$l34 = (($l15 === 0)) ? ($l3 * (-0.1)) : $l23;
$l35 = (($l17 === 0)) ? ($l4 * (-0.1)) : $l24;
$l23 = (($l26 === 0)) ? ($l3 * (1.2)) : $l33;
$t170 = __loadF64($l10 + 1536);
$t171 = __loadI64($l10 + 1528);
$l36 = (($t171 === 0)) ? ($l4 * (1.2)) : $t170;
break 2;
} while (false);
__storeI64($l10 + 4760, 0);
__storeI64($l10 + 4752, 5);
__storeI32($l10 + 4748, 0);
__storeI32($l10 + 4744, 269094);
F1005::run(($l10 + 9248) & 0xFFFFFFFF, $l0, $l2, ($l10 + 4744) & 0xFFFFFFFF);
$l23 = 1.2;
$l35 = 1.2;
do {
$t172 = __loadI328U($l10 + 9248);
$t173 = ($t172 === 0);
if ($t173) { break 1; }
$t174 = __loadI64($l10 + 9272);
__storeI64($l10 + 9296, $t174);
$t175 = __loadI64($l10 + 9264);
__storeI64($l10 + 9288, $t175);
$t176 = __loadI64($l10 + 9256);
__storeI64($l10 + 9280, $t176);
$t177 = F1402::run(($l10 + 9280) & 0xFFFFFFFF, 1.2);
$l35 = $t177;
$t178 = __loadI64($l10 + 9296);
$t179 = ($t178 <= 0);
if ($t179) { break 1; }
F61::run(($l10 + 9280) & 0xFFFFFFFF);
} while (false);
__storeI64($l10 + 4736, 0);
__storeI64($l10 + 4728, 6);
__storeI32($l10 + 4724, 0);
__storeI32($l10 + 4720, 264658);
F1005::run(($l10 + 9192) & 0xFFFFFFFF, $l0, $l2, ($l10 + 4720) & 0xFFFFFFFF);
do {
$t180 = __loadI328U($l10 + 9192);
$t181 = ($t180 === 0);
if ($t181) { break 1; }
$t182 = __loadI64($l10 + 9216);
__storeI64($l10 + 9240, $t182);
$t183 = __loadI64($l10 + 9208);
__storeI64($l10 + 9232, $t183);
$t184 = __loadI64($l10 + 9200);
__storeI64($l10 + 9224, $t184);
$t185 = F1402::run(($l10 + 9224) & 0xFFFFFFFF, 1.2);
$l23 = $t185;
$t186 = __loadI64($l10 + 9240);
$t187 = ($t186 <= 0);
if ($t187) { break 1; }
F61::run(($l10 + 9224) & 0xFFFFFFFF);
} while (false);
$t188 = __loadF64($l10 + 9440);
$l34 = $t188;
$l36 = $l23 * $l34;
$t189 = __loadF64($l10 + 9432);
$l37 = $t189;
$l23 = $l35 * $l37;
$t190 = __loadF64($l10 + 9424);
$l35 = $t190 + ($l24 * $l34);
$t191 = __loadF64($l10 + 9416);
$l34 = $t191 + ($l33 * $l37);
} while (false);
do {
do {
$t192 = ($l23 <= (1.0E-9));
if ($t192) { break 1; }
$t193 = (((int)(($l36 <= (1.0E-9)))) === 0);
if ($t193) { break 2; }
} while (false);
do {
$t194 = ($l22 < 1);
if ($t194) { break 1; }
F61::run(($l10 + 9472) & 0xFFFFFFFF);
} while (false);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
do {
$t195 = ($l16 < 1);
if ($t195) { break 1; }
F61::run(($l10 + 10120) & 0xFFFFFFFF);
} while (false);
$t196 = ($l20 === 0);
if ($t196) { break 13; }
$t197 = __loadI32($l9);
$l0 = $t197;
do {
$t198 = __loadI64($l9 + 8);
$l11 = $t198;
$t199 = __loadI64($l9 + 16);
$l12 = $t199;
$t200 = __ltu64($l11, $l12);
if ($t200) { break 1; }
F68::run(($l10 + 1448) & 0xFFFFFFFF, $l0, $l11, $l12, 584, 1057053569);
$t201 = __loadI32($l10 + 1448);
$l0 = $t201;
$t202 = __loadI64($l10 + 1456);
$l12 = $t202;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l12);
__storeI32($l9, $l0);
} while (false);
__storeI328((($l0 + (__mul32((($l11 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 3);
__storeI64($l9 + 8, __add64($l11, 1));
break 13;
} while (false);
$l18 = 0;
do {
$l21 = (int)(($l22 < -6917529027641081856));
$t203 = ((($l21) ? ((__shru64($l22, 56)) & 31) : $l28) !== 17);
if ($t203) { break 1; }
$t204 = F20::run(($l21) ? (($l10 + 9472) & 0xFFFFFFFF) : $l29, 263210, 17);
$l18 = (int)(($t204 === 0));
} while (false);
do {
$t205 = ($l22 < 1);
if ($t205) { break 1; }
F61::run(($l10 + 9472) & 0xFFFFFFFF);
} while (false);
do {
do {
$t206 = ($l18 === 0);
if ($t206) { break 1; }
__storeI64($l10 + 4680, 0);
$t207 = __loadF64($l10 + 9432);
__storeF64($l10 + 4672, $t207);
__storeI64($l10 + 4688, 0);
$t208 = __loadF64($l10 + 9424);
__storeF64($l10 + 4712, $t208);
$t209 = __loadF64($l10 + 9416);
__storeF64($l10 + 4704, $t209);
$t210 = __loadF64($l10 + 9440);
__storeF64($l10 + 4696, $t210);
F1020::run(($l10 + 9128) & 0xFFFFFFFF, ($l10 + 9656) & 0xFFFFFFFF, ($l10 + 4672) & 0xFFFFFFFF);
$l24 = 1.0;
$l33 = 1.0;
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 9128) & 0xFFFFFFFF, ($l10 + 9656) & 0xFFFFFFFF, 48);
$l24 = $l3;
$l33 = $l4;
} while (false);
__storeF64($l10 + 9184, $l33);
__storeF64($l10 + 9176, $l24);
__copy($__bloodpdfEngineM, ($l10 + 9080) & 0xFFFFFFFF, ($l10 + 9128) & 0xFFFFFFFF, 48);
__storeI64($l10 + 9072, 0);
__storeI64($l10 + 9064, 0);
__storeI64($l10 + 9056, 0);
F1399::run(($l10 + 4648) & 0xFFFFFFFF, $l34, $l35, $l23, $l36, 0.0, 0.0);
$t211 = __loadI32($l10 + 4648);
$t212 = __loadI64($l10 + 4656);
$l16 = $t212;
F1400::run(($l10 + 9032) & 0xFFFFFFFF, (($l16 === 0)) ? 437376 : $t211, $l16, ($l10 + 9656) & 0xFFFFFFFF);
$t213 = __loadI32($l10 + 9056);
$l18 = $t213;
do {
$t214 = __loadI64($l10 + 9064);
$l16 = $t214;
$t215 = __loadI64($l10 + 9072);
$l17 = $t215;
$t216 = __ltu64($l16, $l17);
if ($t216) { break 1; }
F68::run(($l10 + 1512) & 0xFFFFFFFF, $l18, $l16, $l17, 584, 1057053569);
__storeI64($l10 + 9056, 0);
$t217 = __loadI32($l10 + 1512);
$l18 = $t217;
__storeI32($l10 + 9056, $l18);
$t218 = __loadI64($l10 + 1520);
$l17 = $t218;
__storeI64($l10 + 9072, $l17);
} while (false);
__storeI328((($l18 + (__mul32((($l16 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 2);
$l15 = __add64($l16, 1);
__storeI64($l10 + 9064, $l15);
do {
$t219 = __ltu64($l15, $l17);
if ($t219) { break 1; }
F68::run(($l10 + 1496) & 0xFFFFFFFF, $l18, $l15, $l17, 584, 1057053569);
__storeI64($l10 + 9056, 0);
$t220 = __loadI32($l10 + 1496);
$l18 = $t220;
__storeI32($l10 + 9056, $l18);
$t221 = __loadI64($l10 + 1504);
__storeI64($l10 + 9072, $t221);
} while (false);
$l18 = ($l18 + (__mul32((($l15 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l18, 13);
$t222 = __loadI64($l10 + 9032);
$l15 = $t222;
$t223 = __loadI64($l10 + 9040);
$l17 = $t223;
$t224 = __loadI64($l10 + 9048);
__storeI64($l18 + 24, $t224);
__storeI64($l18 + 16, $l17);
__storeI64($l18 + 8, $l15);
__storeI328($l18 + 32, 0);
__storeI64($l10 + 9064, __add64($l16, 2));
$t225 = __loadI32($l10 + 10098);
F1332::run(($l10 + 8568) & 0xFFFFFFFF, ($l10 + 9080) & 0xFFFFFFFF, $t225);
$t226 = !__ltu64($l25, $l11);
if ($t226) { break 3; }
$l18 = ($l7 + 1) & 0xFFFFFFFF;
$l2 = ((($l14 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t227 = __loadI32($l2);
$l2 = $t227;
$t228 = ($l2 === 4294967295);
if ($t228) { break 2; }
F1335::run($l0, $l2, ($l10 + 8568) & 0xFFFFFFFF, $l24, $l33, $l5, $l6, $l18, $l8, ($l10 + 9056) & 0xFFFFFFFF);
$t229 = !__ltu64($l2, $l11);
if ($t229) { break 4; }
$l2 = ((($l14 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1333::run(($l10 + 8568) & 0xFFFFFFFF);
$t230 = __loadI32($l10 + 9056);
$l2 = $t230;
do {
$t231 = __loadI64($l10 + 9064);
$l16 = $t231;
$t232 = __loadI64($l10 + 9072);
$l15 = $t232;
$t233 = __ltu64($l16, $l15);
if ($t233) { break 1; }
F68::run(($l10 + 1480) & 0xFFFFFFFF, $l2, $l16, $l15, 584, 1057053569);
__storeI64($l10 + 9056, 0);
$t234 = __loadI32($l10 + 1480);
$l2 = $t234;
__storeI32($l10 + 9056, $l2);
$t235 = __loadI64($l10 + 1488);
__storeI64($l10 + 9072, $t235);
} while (false);
__storeI328((($l2 + (__mul32((($l16 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 3);
__storeI64($l10 + 9064, __add64($l16, 1));
$t236 = __loadI32($l9);
$l2 = $t236;
do {
$t237 = __loadI64($l9 + 8);
$l16 = $t237;
$t238 = __loadI64($l9 + 16);
$l15 = $t238;
$t239 = __ltu64($l16, $l15);
if ($t239) { break 1; }
F68::run(($l10 + 1464) & 0xFFFFFFFF, $l2, $l16, $l15, 584, 1057053569);
$t240 = __loadI32($l10 + 1464);
$l2 = $t240;
$t241 = __loadI64($l10 + 1472);
$l15 = $t241;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l15);
__storeI32($l9, $l2);
} while (false);
$l2 = ($l2 + (__mul32((($l16 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$t242 = __loadI64($l10 + 9072);
__storeI64($l2 + 32, $t242);
$t243 = __loadI64($l10 + 9064);
__storeI64($l2 + 24, $t243);
$t244 = __loadI64($l10 + 9056);
__storeI64($l2 + 16, $t244);
__storeI328($l2 + 8, $l27);
__storeI328($l2, 9);
__storeI64($l9 + 8, __add64($l16, 1));
$l19 = 1;
} while (false);
__storeI64($l10 + 4640, 0);
__storeI64($l10 + 4632, 5);
__storeI32($l10 + 4628, 0);
__storeI32($l10 + 4624, 299867);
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
$t245 = F1018::run(($l10 + 4624) & 0xFFFFFFFF, ($l10 + 10120) & 0xFFFFFFFF);
$t246 = (($t245 & 1) === 0);
if ($t246) { break 1; }
do {
$t247 = __loadI64($l10 + 10136);
$t248 = ($t247 < 1);
if ($t248) { break 1; }
F61::run(($l10 + 10120) & 0xFFFFFFFF);
} while (false);
$t249 = __loadI64($l9 + 8);
$l12 = $t249;
do {
$t250 = __loadF64($l10 + 10048);
$l23 = $t250;
$t251 = (((int)(($l23 < (1.0)))) === 0);
if ($t251) { break 1; }
$t252 = __loadI32($l9);
$l1 = $t252;
do {
$t253 = __loadI64($l9 + 16);
$l16 = $t253;
$t254 = __ltu64($l12, $l16);
if ($t254) { break 1; }
F68::run(($l10 + 56) & 0xFFFFFFFF, $l1, $l12, $l16, 584, 1057053569);
$t255 = __loadI32($l10 + 56);
$l1 = $t255;
$t256 = __loadI64($l10 + 64);
$l16 = $t256;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l16);
__storeI32($l9, $l1);
} while (false);
$l1 = ($l1 + (__mul32((($l12 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeF64($l1 + 8, $l23);
__storeI328($l1, 5);
__storeI64($l9 + 8, __add64($l12, 1));
} while (false);
$l1 = ($l7 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t257 = ($l13 === 4294967295);
if ($t257) { break 3; }
F1335::run($l0, $l13, ($l10 + 9656) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l1, $l8, $l9);
$t258 = !__ltu64($l13, $l11);
if ($t258) { break 12; }
$t259 = __loadI32((($l14 + (__mul32($l13, 28))) & 0xFFFFFFFF) + 8);
$l13 = $t259;
continue 1;
}
} while (false);
$t260 = __loadI32($l10 + 10120);
$t261 = __loadI64($l10 + 10136);
$l16 = $t261;
$l18 = (int)(($l16 < -6917529027641081856));
$l2 = ($l18) ? (($l10 + 10120) & 0xFFFFFFFF) : $t260;
do {
$t262 = __loadI64($l10 + 10128);
$l15 = ($l18) ? ((__shru64($l16, 56)) & 31) : $t262;
$t263 = ($l15 !== 3);
if ($t263) { break 1; }
$t264 = F20::run($l2, 269322, 3);
$t265 = ($t264 === 0);
if ($t265) { break 3; }
$t266 = F20::run($l2, 270243, 3);
$t267 = ($t266 === 0);
if ($t267) { break 4; }
} while (false);
__storeI64($l10 + 4048, 0);
__storeI64($l10 + 4040, 48);
$l18 = 0;
__storeI32($l10 + 4036, 0);
__storeI32($l10 + 4032, 291838);
$t268 = F1018::run(($l10 + 4032) & 0xFFFFFFFF, ($l10 + 10120) & 0xFFFFFFFF);
$t269 = (($t268 & 1) === 0);
if ($t269) { break 4; }
$t270 = __loadF64($l10 + 10072);
F1449::run(($l10 + 7320) & 0xFFFFFFFF, $l0, $l1, ($l10 + 10120) & 0xFFFFFFFF, $l3, $l4, $t270);
__storeI64($l10 + 4024, 0);
__storeI64($l10 + 4016, 28);
$l13 = 0;
__storeI32($l10 + 4012, 0);
__storeI32($l10 + 4008, 291809);
$t271 = F1018::run(($l10 + 4008) & 0xFFFFFFFF, ($l10 + 10120) & 0xFFFFFFFF);
$t272 = (($t271 & 1) === 0);
if ($t272) { break 5; }
do {
$t273 = __loadI64($l10 + 9928);
$l11 = $t273;
$t274 = __loadI64($l10 + 9920);
$t275 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t274) !== 0);
if ($t275) { break 1; }
$t276 = __loadI64($l10 + 9952);
$l11 = $t276;
$t277 = __loadI64($l10 + 9944);
$t278 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t277) !== 0);
if ($t278) { break 1; }
$t279 = __loadI64($l10 + 9976);
$l11 = $t279;
$t280 = __loadI64($l10 + 9968);
$t281 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t280) === 0);
if ($t281) { break 6; }
} while (false);
$t282 = __loadI64($l10 + 7336);
__storeI64($l10 + 7312, $t282);
$t283 = __loadI64($l10 + 7328);
__storeI64($l10 + 7304, $t283);
$t284 = __loadI64($l10 + 7320);
__storeI64($l10 + 7296, $t284);
F123::run(($l10 + 7296) & 0xFFFFFFFF);
$l13 = 1;
break 6;
} while (false);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
$t285 = (((int)(($l23 < (1.0)))) === 0);
if ($t285) { break 19; }
do {
$t286 = __loadI64($l9 + 8);
$l11 = $t286;
$t287 = !__ltu64((__add64($l12, 1)), $l11);
if ($t287) { break 1; }
$t288 = __loadI32($l9);
$l0 = $t288;
do {
$t289 = __loadI64($l9 + 16);
$l12 = $t289;
$t290 = __ltu64($l11, $l12);
if ($t290) { break 1; }
F68::run(($l10 + 40) & 0xFFFFFFFF, $l0, $l11, $l12, 584, 1057053569);
$t291 = __loadI32($l10 + 40);
$l0 = $t291;
$t292 = __loadI64($l10 + 48);
$l12 = $t292;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l12);
__storeI32($l9, $l0);
} while (false);
__storeI328((($l0 + (__mul32((($l11 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 6);
__storeI64($l9 + 8, __add64($l11, 1));
break 20;
} while (false);
F429::run($l9, $l12);
break 19;
} while (false);
do {
$t293 = ($l16 < 1);
if ($t293) { break 1; }
F61::run(($l10 + 10120) & 0xFFFFFFFF);
} while (false);
__storeI64($l10 + 4616, 0);
__storeI64($l10 + 4608, 1);
__storeI32($l10 + 4604, 0);
__storeI32($l10 + 4600, 263293);
$t294 = __loadF64($l10 + 10072);
$t295 = F1450::run($l0, $l1, ($l10 + 4600) & 0xFFFFFFFF, $l3, $t294);
$l24 = $t295;
__storeI64($l10 + 4592, 0);
__storeI64($l10 + 4584, 1);
__storeI32($l10 + 4580, 0);
__storeI32($l10 + 4576, 263119);
$t296 = __loadF64($l10 + 10072);
$t297 = F1450::run($l0, $l1, ($l10 + 4576) & 0xFFFFFFFF, $l4, $t296);
$l33 = $t297;
__storeI64($l10 + 4568, 0);
__storeI64($l10 + 4560, 5);
__storeI32($l10 + 4556, 0);
__storeI32($l10 + 4552, 269094);
$t298 = __loadF64($l10 + 10072);
F1397::run(($l10 + 168) & 0xFFFFFFFF, $l0, $l1, ($l10 + 4552) & 0xFFFFFFFF, $l3, $t298);
__storeI64($l10 + 4544, 0);
__storeI64($l10 + 4536, 6);
__storeI32($l10 + 4532, 0);
__storeI32($l10 + 4528, 264658);
$t299 = __loadF64($l10 + 176);
$l23 = $t299;
$t300 = __loadI64($l10 + 168);
$l12 = $t300;
$t301 = __loadF64($l10 + 10072);
F1397::run(($l10 + 152) & 0xFFFFFFFF, $l0, $l1, ($l10 + 4528) & 0xFFFFFFFF, $l4, $t301);
$l23 = (($l12 === 0)) ? $l3 : $l23;
$t302 = (((int)(($l23 > (0.0)))) === 0);
if ($t302) { break 7; }
$t303 = __loadF64($l10 + 160);
$t304 = __loadI64($l10 + 152);
$l36 = (($t304 === 0)) ? $l4 : $t303;
$t305 = (((int)(($l36 > (0.0)))) === 0);
if ($t305) { break 6; }
$t306 = __loadI64($l9 + 8);
$l12 = $t306;
do {
$t307 = __loadF64($l10 + 10048);
$l35 = $t307;
$t308 = (((int)(($l35 < (1.0)))) === 0);
if ($t308) { break 1; }
$t309 = __loadI32($l9);
$l2 = $t309;
do {
$t310 = __loadI64($l9 + 16);
$l16 = $t310;
$t311 = __ltu64($l12, $l16);
if ($t311) { break 1; }
F68::run(($l10 + 136) & 0xFFFFFFFF, $l2, $l12, $l16, 584, 1057053569);
$t312 = __loadI32($l10 + 136);
$l2 = $t312;
$t313 = __loadI64($l10 + 144);
$l16 = $t313;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l16);
__storeI32($l9, $l2);
} while (false);
$l2 = ($l2 + (__mul32((($l12 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeF64($l2 + 8, $l35);
__storeI328($l2, 5);
__storeI64($l9 + 8, __add64($l12, 1));
} while (false);
do {
$t314 = __loadI328U($l10 + 10110);
$l18 = $t314;
$t315 = $l18;
if ($t315) { break 1; }
F1399::run(($l10 + 4504) & 0xFFFFFFFF, $l24, $l33, $l23, $l36, 0.0, 0.0);
$t316 = __loadI32($l10 + 4504);
$t317 = __loadI64($l10 + 4512);
$l16 = $t317;
F1400::run(($l10 + 8544) & 0xFFFFFFFF, (($l16 === 0)) ? 437376 : $t316, $l16, ($l10 + 9656) & 0xFFFFFFFF);
$t318 = __loadI32($l9);
$l2 = $t318;
do {
$t319 = __loadI64($l9 + 8);
$l16 = $t319;
$t320 = __loadI64($l9 + 16);
$l15 = $t320;
$t321 = __ltu64($l16, $l15);
if ($t321) { break 1; }
F68::run(($l10 + 120) & 0xFFFFFFFF, $l2, $l16, $l15, 584, 1057053569);
$t322 = __loadI32($l10 + 120);
$l2 = $t322;
$t323 = __loadI64($l10 + 128);
$l15 = $t323;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l15);
__storeI32($l9, $l2);
} while (false);
__storeI328((($l2 + (__mul32((($l16 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 2);
$l15 = __add64($l16, 1);
__storeI64($l9 + 8, $l15);
$t324 = __loadI32($l9);
$l2 = $t324;
do {
$t325 = __loadI64($l9 + 16);
$l17 = $t325;
$t326 = __ltu64($l15, $l17);
if ($t326) { break 1; }
F68::run(($l10 + 104) & 0xFFFFFFFF, $l2, $l15, $l17, 584, 1057053569);
$t327 = __loadI32($l10 + 104);
$l2 = $t327;
$t328 = __loadI64($l10 + 112);
$l17 = $t328;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l17);
__storeI32($l9, $l2);
} while (false);
$l2 = ($l2 + (__mul32((($l15 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$t329 = __loadI64($l10 + 8544);
__storeI64($l2 + 8, $t329);
__storeI328($l2, 13);
$t330 = __loadI64($l10 + 8552);
__storeI64($l2 + 16, $t330);
$t331 = __loadI64($l10 + 8560);
__storeI64($l2 + 24, $t331);
__storeI328($l2 + 32, 0);
__storeI64($l9 + 8, __add64($l16, 2));
} while (false);
F1055::run(($l10 + 8080) & 0xFFFFFFFF, ($l10 + 9656) & 0xFFFFFFFF);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
F1328::run(($l10 + 3112) & 0xFFFFFFFF, $l0, $l1);
do {
do {
do {
do {
$t332 = __loadI328U($l10 + 3112);
$t333 = ($t332 !== 1);
if ($t333) { break 1; }
$t334 = __loadF64($l10 + 3144);
$l3 = $t334;
$t335 = __loadF64($l10 + 3136);
$l4 = $t335;
$t336 = __loadF64($l10 + 3128);
$l34 = $t336;
$t337 = __loadF64($l10 + 3120);
$l37 = $t337;
$l16 = 0;
__storeI64($l10 + 4496, 0);
__storeI64($l10 + 4488, 19);
$l2 = 0;
__storeI32($l10 + 4484, 0);
__storeI32($l10 + 4480, 267066);
F1005::run(($l10 + 2928) & 0xFFFFFFFF, $l0, $l1, ($l10 + 4480) & 0xFFFFFFFF);
$t338 = __loadI328U($l10 + 2928);
$t339 = $t338;
if ($t339) { break 2; }
$l15 = 13;
$l1 = 264946;
break 3;
} while (false);
do {
do {
$t340 = ($l24 != (0.0));
if ($t340) { break 1; }
$t341 = ($l33 == (0.0));
if ($t341) { break 2; }
} while (false);
__storeI64($l10 + 4408, 0);
__storeI64($l10 + 4400, 4607182418800017408);
__storeI64($l10 + 4416, 0);
__storeF64($l10 + 4440, $l33);
__storeF64($l10 + 4432, $l24);
__storeI64($l10 + 4424, 4607182418800017408);
F1020::run(($l10 + 3112) & 0xFFFFFFFF, ($l10 + 8080) & 0xFFFFFFFF, ($l10 + 4400) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l10 + 8080) & 0xFFFFFFFF, ($l10 + 3112) & 0xFFFFFFFF, 48);
} while (false);
$l3 = $l36;
$l4 = $l23;
break 3;
} while (false);
$t342 = __loadI64($l10 + 2952);
$l16 = $t342;
$t343 = __loadI64($l10 + 2944);
$l15 = $t343;
$t344 = __loadI32($l10 + 2940);
$l2 = $t344;
$t345 = __loadI32($l10 + 2936);
$l1 = $t345;
} while (false);
__storeI64($l10 + 8072, $l16);
__storeI64($l10 + 8064, $l15);
__storeI32($l10 + 8060, $l2);
__storeI32($l10 + 8056, $l1);
__storeF64($l10 + 4472, $l36);
__storeF64($l10 + 4464, $l23);
__storeF64($l10 + 4456, $l33);
__storeF64($l10 + 4448, $l24);
F1329::run(($l10 + 8008) & 0xFFFFFFFF, $l37, $l34, $l4, $l3, ($l10 + 4448) & 0xFFFFFFFF, ($l10 + 8056) & 0xFFFFFFFF);
do {
$t346 = __loadI64($l10 + 8072);
$t347 = ($t346 < 1);
if ($t347) { break 1; }
F61::run(($l10 + 8056) & 0xFFFFFFFF);
} while (false);
F1020::run(($l10 + 3112) & 0xFFFFFFFF, ($l10 + 8080) & 0xFFFFFFFF, ($l10 + 8008) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l10 + 8080) & 0xFFFFFFFF, ($l10 + 3112) & 0xFFFFFFFF, 48);
} while (false);
$l1 = ($l7 + 1) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t348 = ($l13 === 4294967295);
if ($t348) { break 2; }
F1335::run($l0, $l13, ($l10 + 8080) & 0xFFFFFFFF, $l4, $l3, $l5, $l6, $l1, $l8, $l9);
$t349 = !__ltu64($l13, $l11);
if ($t349) { break 7; }
$t350 = __loadI32((($l14 + (__mul32($l13, 28))) & 0xFFFFFFFF) + 8);
$l13 = $t350;
continue 1;
}
} while (false);
F1333::run(($l10 + 8080) & 0xFFFFFFFF);
do {
$t351 = $l18;
if ($t351) { break 1; }
$t352 = __loadI32($l9);
$l0 = $t352;
do {
$t353 = __loadI64($l9 + 8);
$l11 = $t353;
$t354 = __loadI64($l9 + 16);
$l16 = $t354;
$t355 = __ltu64($l11, $l16);
if ($t355) { break 1; }
F68::run(($l10 + 88) & 0xFFFFFFFF, $l0, $l11, $l16, 584, 1057053569);
$t356 = __loadI32($l10 + 88);
$l0 = $t356;
$t357 = __loadI64($l10 + 96);
$l16 = $t357;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l16);
__storeI32($l9, $l0);
} while (false);
__storeI328((($l0 + (__mul32((($l11 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 3);
__storeI64($l9 + 8, __add64($l11, 1));
} while (false);
$t358 = (((int)(($l35 < (1.0)))) === 0);
if ($t358) { break 18; }
do {
$t359 = __loadI64($l9 + 8);
$l11 = $t359;
$t360 = !__ltu64((__add64($l12, 1)), $l11);
if ($t360) { break 1; }
$t361 = __loadI32($l9);
$l0 = $t361;
do {
$t362 = __loadI64($l9 + 16);
$l12 = $t362;
$t363 = __ltu64($l11, $l12);
if ($t363) { break 1; }
F68::run(($l10 + 72) & 0xFFFFFFFF, $l0, $l11, $l12, 584, 1057053569);
$t364 = __loadI32($l10 + 72);
$l0 = $t364;
$t365 = __loadI64($l10 + 80);
$l12 = $t365;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l12);
__storeI32($l9, $l0);
} while (false);
__storeI328((($l0 + (__mul32((($l11 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 6);
__storeI64($l9 + 8, __add64($l11, 1));
break 19;
} while (false);
F429::run($l9, $l12);
break 18;
} while (false);
do {
$t366 = ($l16 < 1);
if ($t366) { break 1; }
F61::run(($l10 + 10120) & 0xFFFFFFFF);
} while (false);
do {
$t367 = __loadI32($l5 + 900);
$l13 = $t367;
$t368 = ($l13 < 4096);
if ($t368) { break 1; }
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
$t369 = __loadI64($l10 + 4664);
$t370 = ($t369 === 0);
if ($t370) { break 19; }
$t371 = __loadI6432U($l10 + 4648);
F70::run($t371);
break 19;
} while (false);
__storeI32($l5 + 900, ($l13 + 1) & 0xFFFFFFFF);
F1340::run(($l10 + 7976) & 0xFFFFFFFF, $l0, $l1);
do {
$t372 = __loadI328U($l10 + 7976);
$t373 = ($t372 === 0);
if ($t373) { break 1; }
$t374 = __loadI64($l10 + 8000);
$l16 = $t374;
$l13 = ($l10 + 7984) & 0xFFFFFFFF;
$t375 = F1451::run($l0, $l5, $l13);
$l12 = $t375;
$t376 = ($l16 >= 1);
if ($t376) { break 16; }
break 17;
} while (false);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
break 17;
} while (false);
$l15 = __add64($l15, -4);
$t377 = __ltu64(1, $l15);
if ($t377) { break 11; }
$t378 = ($l15 & 0xFFFFFFFF);
if ($t378 === 0) { break 10; } elseif ($t378 === 1) { break 9; } else { break 10; }
} while (false);
__storeI64($l10 + 7312, 0);
__storeI64($l10 + 7304, 0);
__storeI64($l10 + 7296, 0);
} while (false);
$l1 = 1;
do {
$t379 = ($l15 !== 4);
if ($t379) { break 1; }
$t380 = __loadI32($l2);
$l1 = (int)(($t380 !== 1701734764));
} while (false);
do {
$t381 = ($l16 < 1);
if ($t381) { break 1; }
F61::run(($l10 + 10120) & 0xFFFFFFFF);
} while (false);
F1452::run($l0, ($l10 + 7320) & 0xFFFFFFFF, ($l10 + 9656) & 0xFFFFFFFF, $l5, $l6, $l3, $l4, $l1, $l7, $l8, $l9);
do {
$t382 = __loadI64($l10 + 7336);
$t383 = ($t382 === 0);
if ($t383) { break 1; }
$t384 = __loadI6432U($l10 + 7320);
F70::run($t384);
} while (false);
$t385 = ($l13 === 0);
if ($t385) { break 10; }
$t386 = __loadI64($l10 + 7304);
$l15 = $t386;
$t387 = __loadI32($l10 + 7296);
$l38 = $t387;
do {
$t388 = __loadI64($l10 + 9928);
$l11 = $t388;
$t389 = __loadI64($l10 + 9920);
$t390 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t389) !== 0);
if ($t390) { break 1; }
$t391 = __loadI64($l10 + 9952);
$l11 = $t391;
$t392 = __loadI64($l10 + 9944);
$t393 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t392) !== 0);
if ($t393) { break 1; }
$t394 = __loadI64($l10 + 9976);
$l11 = $t394;
$t395 = __loadI64($l10 + 9968);
$t396 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t395) === 0);
if ($t396) { break 12; }
} while (false);
$l14 = (($l15 === 0)) ? 437376 : $l38;
$l39 = ($l10 + 9912) & 0xFFFFFFFF;
$l3 = 0.0;
$l27 = 0;
$l25 = 0;
$l11 = 0;
$l2 = 0;
$l31 = 0;
$l4 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l40 = 0;
$l22 = 0;
$l41 = 0;
$l42 = 0;
$l30 = 0;
$l43 = 0;
$l44 = 0;
$l26 = 0;
$l45 = 0;
$l46 = 0;
$l28 = 0;
$l47 = 0;
$l29 = 0;
$l16 = 0;
$l48 = 0;
$l49 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = ($l31 & 0xFFFFFFFF);
$l12 = $l25;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = $l2 & ((int)(__ltu64($l31, $l12)));
$l1 = ($l14 + (__mul32((($l11 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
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
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t397 = ($l15 !== $l11);
if ($t397) { break 1; }
$l17 = __add64($l12, -1);
$l11 = 0;
$l2 = $l46;
$l14 = $l42;
$l1 = 0;
$l15 = 0;
$l32 = 0;
do {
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
do {
do {
$t398 = ($l12 === $l11);
if ($t398) { break 1; }
$l18 = (($l11 === 0)) ? 0 : ((($l17 === $l11)) ? 2 : 1);
$t399 = $l18;
if ($t399 === 0) { break 4; } elseif ($t399 === 1) { break 2; } elseif ($t399 === 2) { break 3; } else { break 2; }
} while (false);
do {
$t400 = ($l41 === 0);
if ($t400) { break 1; }
F70::run($l40);
} while (false);
do {
$t401 = ($l43 === 0);
if ($t401) { break 1; }
F70::run($l42);
} while (false);
do {
$t402 = ($l45 === 0);
if ($t402) { break 1; }
F70::run($l44);
} while (false);
do {
$t403 = ($l47 === 0);
if ($t403) { break 1; }
F70::run($l46);
} while (false);
do {
$t404 = ($l48 === 0);
if ($t404) { break 1; }
F70::run($l29);
} while (false);
do {
$t405 = ($l49 === 0);
if ($t405) { break 1; }
F70::run($l27);
} while (false);
$l2 = ($l5 + 384) & 0xFFFFFFFF;
$l21 = ($l10 + 9960) & 0xFFFFFFFF;
$l27 = ($l10 + 9936) & 0xFFFFFFFF;
$l1 = $l32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t406 = ($l12 === 0);
if ($t406) { break 1; }
$t407 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l3 = $t407;
$t408 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l4 = $t408;
$t409 = __loadF64($l1);
$l23 = $t409;
$t410 = __loadI328U((($l1 + 24) & 0xFFFFFFFF));
$l13 = $t410;
$t411 = $l13;
if ($t411) { break 2; }
__storeI32($l10 + 10420, 0);
$t412 = __loadI64($l10 + 9928);
$l16 = $t412;
$l14 = (int)(($l16 === 0));
$l11 = ($l14) ? 0 : -5764607523034234880;
__storeI64($l10 + 10432, $l11);
$t413 = __loadI32($l10 + 9912);
$l18 = (int)(($l16 < -6917529027641081856));
__storeI32($l10 + 10416, ($l18) ? $l39 : $t413);
$t414 = __loadI64($l10 + 9920);
$l16 = ($l18) ? ((__shru64($l16, 56)) & 31) : $t414;
__storeI64($l10 + 10424, $l16);
$t415 = ($l14 === 0);
if ($t415) { break 3; }
break 4;
} while (false);
$t416 = ($l15 === 0);
if ($t416) { break 70; }
F70::run($l32);
break 70;
} while (false);
do {
$t417 = ($l13 !== 2);
if ($t417) { break 1; }
__storeI32($l10 + 10420, 0);
$t418 = __loadI64($l10 + 9976);
$l16 = $t418;
$l14 = (int)(($l16 === 0));
$l11 = ($l14) ? 0 : -5764607523034234880;
__storeI64($l10 + 10432, $l11);
$t419 = __loadI32($l10 + 9960);
$l18 = (int)(($l16 < -6917529027641081856));
__storeI32($l10 + 10416, ($l18) ? $l21 : $t419);
$t420 = __loadI64($l10 + 9968);
$l16 = ($l18) ? ((__shru64($l16, 56)) & 31) : $t420;
__storeI64($l10 + 10424, $l16);
$t421 = ($l14 === 0);
if ($t421) { break 2; }
break 3;
} while (false);
__storeI32($l10 + 10420, 0);
$t422 = __loadI64($l10 + 9952);
$l16 = $t422;
$l14 = (int)(($l16 === 0));
$l11 = ($l14) ? 0 : -5764607523034234880;
__storeI64($l10 + 10432, $l11);
$t423 = __loadI32($l10 + 9936);
$l18 = (int)(($l16 < -6917529027641081856));
__storeI32($l10 + 10416, ($l18) ? $l27 : $t423);
$t424 = __loadI64($l10 + 9944);
$l16 = ($l18) ? ((__shru64($l16, 56)) & 31) : $t424;
__storeI64($l10 + 10424, $l16);
$t425 = $l14;
if ($t425) { break 2; }
} while (false);
F179::run(($l10 + 10416) & 0xFFFFFFFF);
$t426 = __loadI64($l10 + 10432);
$l11 = $t426;
$t427 = __loadI64($l10 + 10424);
$l16 = $t427;
} while (false);
$t428 = __loadI64($l10 + 10432);
__storeI64($l10 + 3128, $t428);
$t429 = __loadI64($l10 + 10424);
__storeI64($l10 + 3120, $t429);
$t430 = __loadI64($l10 + 10416);
__storeI64($l10 + 3112, $t430);
do {
do {
$t431 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $l16) === 0);
if ($t431) { break 1; }
do {
do {
$t432 = F492::run($l2, ($l10 + 3112) & 0xFFFFFFFF);
$l11 = $t432;
$t433 = (($l11 & 255) !== 1);
if ($t433) { break 1; }
$l11 = $l11 & -4294967295;
break 2;
} while (false);
$l11 = 0;
$t434 = __loadI328U($l5 + 908);
$t435 = $t434;
if ($t435) { break 1; }
F1330::run($l0, $l5);
$t436 = F492::run($l2, ($l10 + 3112) & 0xFFFFFFFF);
$l11 = $t436;
} while (false);
do {
$t437 = __loadI64($l10 + 3128);
$t438 = ($t437 < 1);
if ($t438) { break 1; }
F61::run(($l10 + 10416) & 0xFFFFFFFF);
} while (false);
$t439 = (($l11 & 255) !== 1);
if ($t439) { break 2; }
F1396::run($l0, ((__shru64($l11, 32)) & 0xFFFFFFFF), $l23, $l4, $l3, (int)(($l13 === 0)), ($l10 + 9656) & 0xFFFFFFFF, $l5, $l6, $l7, $l8, $l9);
break 2;
} while (false);
$t440 = __loadI64($l10 + 3128);
$t441 = ($t440 < 1);
if ($t441) { break 1; }
F61::run(($l10 + 10416) & 0xFFFFFFFF);
} while (false);
$l12 = __add64($l12, -1);
$l1 = ($l1 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t442 = __ltu64($l11, $l26);
if ($t442) { break 1; }
F41::run(1051863799, 518);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = ($l11 & 0xFFFFFFFF);
do {
$t443 = __loadI328U((($l44 + $l1) & 0xFFFFFFFF));
$t444 = $t443;
if ($t444) { break 1; }
do {
$t445 = !__ltu64($l11, $l22);
if ($t445) { break 1; }
$t446 = __loadI328U((($l40 + $l1) & 0xFFFFFFFF));
$t447 = ($t446 === 0);
if ($t447) { break 5; }
$t448 = __ltu64($l11, $l30);
if ($t448) { break 10; }
F41::run(1051863799, 575);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1051863799, 572);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t449 = !__ltu64($l11, $l22);
if ($t449) { break 1; }
do {
$t450 = __loadI328U((($l40 + $l1) & 0xFFFFFFFF));
$t451 = ($t450 !== 1);
if ($t451) { break 1; }
$t452 = !__ltu64($l11, $l28);
if ($t452) { break 3; }
$t453 = __loadF64($l2);
$t454 = F323::run($t453);
$l3 = $t454;
$t455 = !__ltu64($l11, $l30);
if ($t455) { break 4; }
do {
$t456 = __loadF64($l14);
$t457 = F323::run($t456);
$l3 = $l3 + $t457;
$t458 = __loadF64($l2);
$t459 = F332::run($t458);
$t460 = __loadF64($l14);
$t461 = F332::run($t460);
$l4 = $t459 + $t461;
$t462 = (((int)(((($l3 * $l3) + ($l4 * $l4)) > (1.0E-12)))) === 0);
if ($t462) { break 1; }
$t463 = F1403::run($l4, $l3);
$l3 = $t463;
break 14;
} while (false);
$t464 = __loadF64($l2);
$l3 = $t464 + (1.5707963267948966);
break 13;
} while (false);
$t465 = __ltu64($l11, $l28);
if ($t465) { break 10; }
F41::run(1051863799, 568);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1051863799, 521);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1051863799, 527);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1051863799, 531);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t466 = !__ltu64($l11, $l26);
if ($t466) { break 1; }
do {
do {
$t467 = __loadI328U((($l44 + $l1) & 0xFFFFFFFF));
$t468 = $t467;
if ($t468) { break 1; }
do {
$t469 = __ltu64($l11, $l22);
if ($t469) { break 1; }
F41::run(1051863799, 509);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t470 = __loadI328U((($l40 + $l1) & 0xFFFFFFFF));
$t471 = $t470;
if ($t471) { break 2; }
$l3 = 0.0;
$l13 = $l1;
break 13;
} while (false);
$t472 = !__ltu64($l11, $l28);
if ($t472) { break 3; }
$t473 = __loadF64($l2);
$l3 = $t473;
$l13 = $l1;
break 12;
} while (false);
$t474 = !__ltu64($l11, $l30);
if ($t474) { break 3; }
$t475 = __loadF64($l14);
$l3 = $t475;
$l13 = $l1;
break 11;
} while (false);
F41::run(1051863799, 502);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1051863799, 505);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1051863799, 512);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t476 = !__ltu64($l11, $l22);
if ($t476) { break 9; }
$l13 = ($l11 & 0xFFFFFFFF);
$t477 = __loadI328U((($l40 + $l1) & 0xFFFFFFFF));
$t478 = $t477;
if ($t478) { break 2; }
$t479 = !__ltu64($l11, $l26);
if ($t479) { break 3; }
$t480 = __loadI328U((($l44 + $l1) & 0xFFFFFFFF));
$t481 = $t480;
if ($t481) { break 4; }
} while (false);
$l3 = 0.0;
break 6;
} while (false);
$t482 = __ltu64($l11, $l30);
if ($t482) { break 4; }
F41::run(1051863799, 486);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1051863799, 490);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t483 = !__ltu64($l11, $l28);
if ($t483) { break 6; }
} while (false);
$t484 = __loadF64($l2);
$l3 = $t484;
break 2;
} while (false);
$t485 = __loadF64($l14);
$l3 = $t485;
} while (false);
$t486 = ($l16 === $l11);
if ($t486) { break 4; }
$l21 = ($l13 << (3 & 31)) & 0xFFFFFFFF;
$t487 = __loadF64((($l27 + $l21) & 0xFFFFFFFF));
$l4 = $t487;
$t488 = __loadF64((($l29 + $l21) & 0xFFFFFFFF));
$l23 = $t488;
do {
$t489 = __ltu64($l11, $l15);
if ($t489) { break 1; }
F180::run(($l10 + 376) & 0xFFFFFFFF, $l32, $l11, $l15, 32, 2103727599);
$t490 = __loadI32($l10 + 376);
$l32 = $t490;
$t491 = __loadI64($l10 + 384);
$l15 = $t491;
} while (false);
$l13 = ($l32 + (($l13 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI328($l13 + 24, $l18);
__storeF64($l13 + 16, $l3);
__storeF64($l13 + 8, $l23);
__storeF64($l13, $l4);
$l11 = __add64($l11, 1);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(1051863799, 483);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1051863799, 493);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1051863799, 585);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l17 = __add64($l11, 1);
do {
do {
do {
do {
$t492 = __loadI328U($l1);
$t493 = $t492;
if ($t493 === 0) { break 1; } elseif ($t493 === 1) { break 2; } elseif ($t493 === 2) { break 3; } elseif ($t493 === 3) { break 4; } else { break 1; }
} while (false);
$t494 = __loadF64($l1 + 16);
$l3 = $t494;
$t495 = __loadF64($l1 + 8);
$l4 = $t495;
do {
$t496 = __ltu64($l12, $l49);
if ($t496) { break 1; }
$t497 = ($l12 === -1);
if ($t497) { break 6; }
F68::run(($l10 + 472) & 0xFFFFFFFF, $l27, $l12, $l49, 8, 2103727599);
$t498 = __loadI32($l10 + 472);
$l27 = $t498;
$t499 = __loadI64($l10 + 480);
$l49 = $t499;
} while (false);
__storeF64((($l27 + (((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
do {
$t500 = __ltu64($l16, $l48);
if ($t500) { break 1; }
$t501 = ($l16 === -1);
if ($t501) { break 7; }
F68::run(($l10 + 456) & 0xFFFFFFFF, $l29, $l16, $l48, 8, 2103727599);
$t502 = __loadI32($l10 + 456);
$l29 = $t502;
$t503 = __loadI64($l10 + 464);
$l48 = $t503;
} while (false);
__storeF64((($l29 + (((($l16 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
do {
$t504 = __ltu64($l28, $l47);
if ($t504) { break 1; }
$t505 = ($l28 === -1);
if ($t505) { break 8; }
F68::run(($l10 + 440) & 0xFFFFFFFF, $l46, $l28, $l47, 8, 2103727599);
$t506 = __loadI32($l10 + 440);
$l46 = $t506;
$t507 = __loadI64($l10 + 448);
$l47 = $t507;
} while (false);
__storeI64((($l46 + (((($l28 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
do {
$t508 = __ltu64($l26, $l45);
if ($t508) { break 1; }
$t509 = ($l26 === -1);
if ($t509) { break 9; }
F68::run(($l10 + 424) & 0xFFFFFFFF, $l44, $l26, $l45, 1, 2103727599);
$t510 = __loadI32($l10 + 424);
$l44 = $t510;
$t511 = __loadI64($l10 + 432);
$l45 = $t511;
} while (false);
__storeI328((($l44 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
do {
$t512 = __ltu64($l30, $l43);
if ($t512) { break 1; }
$t513 = ($l30 === -1);
if ($t513) { break 10; }
F68::run(($l10 + 408) & 0xFFFFFFFF, $l42, $l30, $l43, 8, 2103727599);
$t514 = __loadI32($l10 + 408);
$l42 = $t514;
$t515 = __loadI64($l10 + 416);
$l43 = $t515;
} while (false);
$l25 = __add64($l12, 1);
__storeI64((($l42 + (((($l30 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
do {
$t516 = !__ltu64($l22, $l41);
if ($t516) { break 1; }
$l11 = $l17;
$l31 = $l12;
$l23 = $l3;
$l24 = $l4;
break 43;
} while (false);
$l11 = $l17;
$l31 = $l12;
$l23 = $l3;
$l24 = $l4;
$t517 = ($l22 === -1);
if ($t517) { break 10; }
break 40;
} while (false);
$t518 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l33 = $t518;
$t519 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l36 = $t519;
do {
do {
do {
$t520 = $l2 & 1;
if ($t520) { break 1; }
do {
$t521 = __ltu64($l12, $l49);
if ($t521) { break 1; }
$t522 = ($l12 === -1);
if ($t522) { break 14; }
F68::run(($l10 + 632) & 0xFFFFFFFF, $l27, $l12, $l49, 8, 2103727599);
$t523 = __loadI32($l10 + 632);
$l27 = $t523;
$t524 = __loadI64($l10 + 640);
$l49 = $t524;
} while (false);
__storeF64((($l27 + (((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l36);
do {
$t525 = __ltu64($l16, $l48);
if ($t525) { break 1; }
$t526 = ($l16 === -1);
if ($t526) { break 15; }
F68::run(($l10 + 616) & 0xFFFFFFFF, $l29, $l16, $l48, 8, 2103727599);
$t527 = __loadI32($l10 + 616);
$l29 = $t527;
$t528 = __loadI64($l10 + 624);
$l48 = $t528;
} while (false);
__storeF64((($l29 + (((($l16 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l33);
do {
$t529 = __ltu64($l28, $l47);
if ($t529) { break 1; }
$t530 = ($l28 === -1);
if ($t530) { break 16; }
F68::run(($l10 + 600) & 0xFFFFFFFF, $l46, $l28, $l47, 8, 2103727599);
$t531 = __loadI32($l10 + 600);
$l46 = $t531;
$t532 = __loadI64($l10 + 608);
$l47 = $t532;
} while (false);
__storeI64((($l46 + (((($l28 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
do {
$t533 = __ltu64($l26, $l45);
if ($t533) { break 1; }
$t534 = ($l26 === -1);
if ($t534) { break 17; }
F68::run(($l10 + 584) & 0xFFFFFFFF, $l44, $l26, $l45, 1, 2103727599);
$t535 = __loadI32($l10 + 584);
$l44 = $t535;
$t536 = __loadI64($l10 + 592);
$l45 = $t536;
} while (false);
__storeI328((($l44 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
do {
$t537 = __ltu64($l30, $l43);
if ($t537) { break 1; }
$t538 = ($l30 === -1);
if ($t538) { break 18; }
F68::run(($l10 + 568) & 0xFFFFFFFF, $l42, $l30, $l43, 8, 2103727599);
$t539 = __loadI32($l10 + 568);
$l42 = $t539;
$t540 = __loadI64($l10 + 576);
$l43 = $t540;
} while (false);
$l25 = __add64($l12, 1);
__storeI64((($l42 + (((($l30 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
do {
$t541 = !__ltu64($l22, $l41);
if ($t541) { break 1; }
$l11 = $l17;
$l31 = $l12;
$l3 = $l33;
$l4 = $l36;
break 3;
} while (false);
$l11 = $l17;
$l31 = $l12;
$l3 = $l33;
$l4 = $l36;
$l23 = $l33;
$l24 = $l36;
$t542 = ($l22 !== -1);
if ($t542) { break 42; }
F44::run(1051863799, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = 0.0;
do {
do {
do {
do {
do {
$l24 = $l36 - $l24;
$l23 = $l33 - $l23;
$l1 = (int)(((($l24 * $l24) + ($l23 * $l23)) > (1.0E-12)));
$t543 = ($l1 === 0);
if ($t543) { break 1; }
$t544 = F1403::run($l23, $l24);
$l35 = $t544;
$t545 = ($l12 === 0);
if ($t545) { break 2; }
$l11 = __add64($l12, -1);
$t546 = !__ltu64($l11, $l30);
if ($t546) { break 22; }
$l13 = ($l11 & 0xFFFFFFFF);
__storeF64((($l42 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l35);
$t547 = !__ltu64($l11, $l22);
if ($t547) { break 23; }
__storeI328((($l40 + $l13) & 0xFFFFFFFF), 1);
} while (false);
$t548 = !__ltu64($l12, $l49);
if ($t548) { break 2; }
$l11 = $l12;
break 4;
} while (false);
$l11 = 0;
$t549 = ($l49 === 0);
if ($t549) { break 2; }
break 3;
} while (false);
$l11 = $l12;
$t550 = ($l12 === -1);
if ($t550) { break 21; }
} while (false);
F68::run(($l10 + 552) & 0xFFFFFFFF, $l27, $l12, $l49, 8, 2103727599);
$t551 = __loadI32($l10 + 552);
$l27 = $t551;
$t552 = __loadI64($l10 + 560);
$l49 = $t552;
} while (false);
__storeF64((($l27 + (((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l36);
do {
$t553 = __ltu64($l16, $l48);
if ($t553) { break 1; }
$t554 = ($l16 === -1);
if ($t554) { break 21; }
F68::run(($l10 + 536) & 0xFFFFFFFF, $l29, $l16, $l48, 8, 2103727599);
$t555 = __loadI32($l10 + 536);
$l29 = $t555;
$t556 = __loadI64($l10 + 544);
$l48 = $t556;
} while (false);
__storeF64((($l29 + (((($l16 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l33);
do {
$t557 = __ltu64($l28, $l47);
if ($t557) { break 1; }
$t558 = ($l28 === -1);
if ($t558) { break 22; }
F68::run(($l10 + 520) & 0xFFFFFFFF, $l46, $l28, $l47, 8, 2103727599);
$t559 = __loadI32($l10 + 520);
$l46 = $t559;
$t560 = __loadI64($l10 + 528);
$l47 = $t560;
} while (false);
__storeF64((($l46 + (((($l28 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l35);
do {
$t561 = __ltu64($l26, $l45);
if ($t561) { break 1; }
$t562 = ($l26 === -1);
if ($t562) { break 23; }
F68::run(($l10 + 504) & 0xFFFFFFFF, $l44, $l26, $l45, 1, 2103727599);
$t563 = __loadI32($l10 + 504);
$l44 = $t563;
$t564 = __loadI64($l10 + 512);
$l45 = $t564;
} while (false);
__storeI328((($l44 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
do {
$t565 = __ltu64($l30, $l43);
if ($t565) { break 1; }
$t566 = ($l30 === -1);
if ($t566) { break 24; }
F68::run(($l10 + 488) & 0xFFFFFFFF, $l42, $l30, $l43, 8, 2103727599);
$t567 = __loadI32($l10 + 488);
$l42 = $t567;
$t568 = __loadI64($l10 + 496);
$l43 = $t568;
} while (false);
$l25 = __add64($l11, 1);
__storeI64((($l42 + (((($l30 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
$t569 = !__ltu64($l22, $l41);
if ($t569) { break 2; }
$l11 = $l17;
} while (false);
$l23 = $l33;
$l24 = $l36;
break 42;
} while (false);
$l11 = $l17;
$l23 = $l33;
$l24 = $l36;
$t570 = ($l22 !== -1);
if ($t570) { break 39; }
F44::run(1051863799, 180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = $l2 & 1;
$l2 = 0;
$l11 = $l17;
$t571 = ($l13 === 0);
if ($t571) { continue 39; }
do {
do {
do {
do {
$t572 = __loadF64($l1 + 40);
$l33 = $t572;
$l34 = $l33 - $l24;
$t573 = __loadF64($l1 + 24);
$l37 = $t573;
$t574 = __loadF64($l1 + 8);
$l50 = $t574;
$t575 = $l37 - $l24;
$l24 = $l50 - $l24;
$t576 = __loadF64($l1 + 16);
$l51 = $t576;
$l36 = $l51 - $l23;
$l13 = (int)(((($l36 * $l36) + ($l24 * $l24)) <= (1.0E-12)));
$l24 = ($l13) ? $t575 : $l24;
$t577 = __loadF64($l1 + 32);
$l52 = $t577;
$l36 = ($l13) ? ($l52 - $l23) : $l36;
$l13 = (int)(((($l24 * $l24) + ($l36 * $l36)) <= (1.0E-12)));
$l35 = ($l13) ? $l34 : $l24;
$t578 = __loadF64($l1 + 48);
$l24 = $t578;
$l53 = $l24 - $l23;
$l23 = ($l13) ? $l53 : $l36;
$t579 = (((int)(((($l35 * $l35) + ($l23 * $l23)) > (1.0E-12)))) === 0);
if ($t579) { break 1; }
$t580 = ($l12 === 0);
if ($t580) { break 2; }
$l11 = __add64($l12, -1);
$t581 = !__ltu64($l11, $l30);
if ($t581) { break 25; }
$l1 = ($l11 & 0xFFFFFFFF);
$t582 = F1403::run($l23, $l35);
__storeF64((($l42 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t582);
$t583 = !__ltu64($l11, $l22);
if ($t583) { break 26; }
__storeI328((($l40 + $l1) & 0xFFFFFFFF), 1);
} while (false);
$t584 = __ltu64($l12, $l49);
if ($t584) { break 3; }
$t585 = ($l12 !== -1);
if ($t585) { break 2; }
F44::run(1051863799, 343);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t586 = (((int)(($l49 === 0))) === 0);
if ($t586) { break 2; }
} while (false);
F68::run(($l10 + 728) & 0xFFFFFFFF, $l27, $l12, $l49, 8, 2103727599);
$t587 = __loadI32($l10 + 728);
$l27 = $t587;
$t588 = __loadI64($l10 + 736);
$l49 = $t588;
} while (false);
__storeF64((($l27 + (((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l33);
do {
$t589 = __ltu64($l16, $l48);
if ($t589) { break 1; }
$t590 = ($l16 === -1);
if ($t590) { break 24; }
F68::run(($l10 + 712) & 0xFFFFFFFF, $l29, $l16, $l48, 8, 2103727599);
$t591 = __loadI32($l10 + 712);
$l29 = $t591;
$t592 = __loadI64($l10 + 720);
$l48 = $t592;
} while (false);
__storeF64((($l29 + (((($l16 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l24);
$l35 = 0.0;
do {
$l23 = $l33 - $l37;
$l36 = $l24 - $l52;
$l1 = (int)(((($l36 * $l36) + ($l23 * $l23)) <= (1.0E-12)));
$l23 = ($l1) ? ($l33 - $l50) : $l23;
$t593 = $l23;
$t594 = $l23 * $l23;
$l23 = ($l1) ? ($l24 - $l51) : $l36;
$l1 = (int)((($t594 + ($l23 * $l23)) <= (1.0E-12)));
$l36 = ($l1) ? $l34 : $t593;
$l23 = ($l1) ? $l53 : $l23;
$l1 = (int)(((($l36 * $l36) + ($l23 * $l23)) > (1.0E-12)));
$t595 = ($l1 === 0);
if ($t595) { break 1; }
$t596 = F1403::run($l23, $l36);
$l35 = $t596;
} while (false);
do {
$t597 = __ltu64($l28, $l47);
if ($t597) { break 1; }
$t598 = ($l28 === -1);
if ($t598) { break 25; }
F68::run(($l10 + 696) & 0xFFFFFFFF, $l46, $l28, $l47, 8, 2103727599);
$t599 = __loadI32($l10 + 696);
$l46 = $t599;
$t600 = __loadI64($l10 + 704);
$l47 = $t600;
} while (false);
__storeF64((($l46 + (((($l28 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l35);
do {
$t601 = __ltu64($l26, $l45);
if ($t601) { break 1; }
$t602 = ($l26 === -1);
if ($t602) { break 26; }
F68::run(($l10 + 680) & 0xFFFFFFFF, $l44, $l26, $l45, 1, 2103727599);
$t603 = __loadI32($l10 + 680);
$l44 = $t603;
$t604 = __loadI64($l10 + 688);
$l45 = $t604;
} while (false);
__storeI328((($l44 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
do {
$t605 = __ltu64($l30, $l43);
if ($t605) { break 1; }
$t606 = ($l30 === -1);
if ($t606) { break 27; }
F68::run(($l10 + 664) & 0xFFFFFFFF, $l42, $l30, $l43, 8, 2103727599);
$t607 = __loadI32($l10 + 664);
$l42 = $t607;
$t608 = __loadI64($l10 + 672);
$l43 = $t608;
} while (false);
__storeI64((($l42 + (((($l30 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
$l1 = 0;
$t609 = __ltu64($l22, $l41);
if ($t609) { break 36; }
$l1 = 0;
$t610 = ($l22 === -1);
if ($t610) { break 27; }
break 35;
} while (false);
$l11 = __add64($l11, 1);
$l1 = ($l1 + 56) & 0xFFFFFFFF;
$t611 = ($l13 === 0);
if ($t611) { continue 1; }
break;
}
$l33 = $l4 - $l24;
$l36 = $l3 - $l23;
$l2 = 1;
$l23 = $l3;
$l24 = $l4;
$t612 = (((int)(((($l36 * $l36) + ($l33 * $l33)) > (1.0E-12)))) === 0);
if ($t612) { continue 37; }
$t613 = F1403::run($l36, $l33);
$l23 = $t613;
$l17 = __add64($l12, -1);
$t614 = !__ltu64($l17, $l30);
if ($t614) { break 26; }
$l1 = ($l17 & 0xFFFFFFFF);
__storeF64((($l42 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l23);
$t615 = !__ltu64($l17, $l22);
if ($t615) { break 27; }
__storeI328((($l40 + $l1) & 0xFFFFFFFF), 1);
do {
$t616 = __ltu64($l12, $l49);
if ($t616) { break 1; }
$t617 = ($l12 === -1);
if ($t617) { break 29; }
F68::run(($l10 + 808) & 0xFFFFFFFF, $l27, $l12, $l49, 8, 2103727599);
$t618 = __loadI32($l10 + 808);
$l27 = $t618;
$t619 = __loadI64($l10 + 816);
$l49 = $t619;
} while (false);
__storeF64((($l27 + (((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
do {
$t620 = __ltu64($l16, $l48);
if ($t620) { break 1; }
$t621 = ($l16 === -1);
if ($t621) { break 30; }
F68::run(($l10 + 792) & 0xFFFFFFFF, $l29, $l16, $l48, 8, 2103727599);
$t622 = __loadI32($l10 + 792);
$l29 = $t622;
$t623 = __loadI64($l10 + 800);
$l48 = $t623;
} while (false);
__storeF64((($l29 + (((($l16 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
do {
$t624 = __ltu64($l28, $l47);
if ($t624) { break 1; }
$t625 = ($l28 === -1);
if ($t625) { break 31; }
F68::run(($l10 + 776) & 0xFFFFFFFF, $l46, $l28, $l47, 8, 2103727599);
$t626 = __loadI32($l10 + 776);
$l46 = $t626;
$t627 = __loadI64($l10 + 784);
$l47 = $t627;
} while (false);
__storeF64((($l46 + (((($l28 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l23);
do {
$t628 = __ltu64($l26, $l45);
if ($t628) { break 1; }
$t629 = ($l26 === -1);
if ($t629) { break 32; }
F68::run(($l10 + 760) & 0xFFFFFFFF, $l44, $l26, $l45, 1, 2103727599);
$t630 = __loadI32($l10 + 760);
$l44 = $t630;
$t631 = __loadI64($l10 + 768);
$l45 = $t631;
} while (false);
__storeI328((($l44 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF), 1);
$t632 = __loadF64((($l42 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = $t632;
do {
$t633 = __ltu64($l30, $l43);
if ($t633) { break 1; }
$t634 = ($l30 === -1);
if ($t634) { break 33; }
F68::run(($l10 + 744) & 0xFFFFFFFF, $l42, $l30, $l43, 8, 2103727599);
$t635 = __loadI32($l10 + 744);
$l42 = $t635;
$t636 = __loadI64($l10 + 752);
$l43 = $t636;
} while (false);
__storeF64((($l42 + (((($l30 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l23);
$t637 = __loadI328U((($l40 + $l18) & 0xFFFFFFFF));
$l1 = $t637;
do {
$t638 = !__ltu64($l22, $l41);
if ($t638) { break 1; }
$l23 = $l3;
$l24 = $l4;
break 36;
} while (false);
$l17 = $l11;
$l24 = $l3;
$l33 = $l4;
$t639 = ($l22 !== -1);
if ($t639) { break 33; }
F44::run(1051863799, 441);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 37);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1051863799, 154);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1051863799, 159);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 168);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 171);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 174);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 177);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1051863799, 330);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1051863799, 337);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 346);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 349);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 357);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 360);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 363);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1051863799, 414);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1051863799, 419);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 424);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 427);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 430);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 433);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1051863799, 436);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F68::run(($l10 + 648) & 0xFFFFFFFF, $l40, $l22, $l41, 1, 2103727599);
$t640 = __loadI32($l10 + 648);
$l40 = $t640;
$t641 = __loadI64($l10 + 656);
$l41 = $t641;
} while (false);
$l11 = $l17;
$l23 = $l24;
$l24 = $l33;
} while (false);
__storeI328((($l40 + (($l22 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
$l22 = __add64($l22, 1);
$l30 = __add64($l30, 1);
$l26 = __add64($l26, 1);
$l28 = __add64($l28, 1);
$l16 = __add64($l16, 1);
$l12 = __add64($l12, 1);
$l2 = 1;
continue 2;
} while (false);
break;
}
F68::run(($l10 + 392) & 0xFFFFFFFF, $l40, $l22, $l41, 1, 2103727599);
$t642 = __loadI32($l10 + 392);
$l40 = $t642;
$t643 = __loadI64($l10 + 400);
$l41 = $t643;
} while (false);
__storeI328((($l40 + (($l22 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
$l22 = __add64($l22, 1);
$l30 = __add64($l30, 1);
$l26 = __add64($l26, 1);
$l28 = __add64($l28, 1);
$l16 = __add64($l16, 1);
$l2 = 1;
continue 1;
}
} while (false);
F41::run(528526784, 775);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
break 12;
} while (false);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
break 11;
} while (false);
F41::run(528526784, 567);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(528526784, 499);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(528526784, 471);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t644 = F20::run($l2, 271266, 5);
$t645 = $t644;
if ($t645) { break 2; }
do {
$t646 = ($l16 < 1);
if ($t646) { break 1; }
F61::run(($l10 + 10120) & 0xFFFFFFFF);
} while (false);
do {
$t647 = __loadI64($l5 + 8);
$l11 = $t647;
$t648 = ($l11 === 0);
if ($t648) { break 1; }
$t649 = __loadI64($l5 + 56);
$l16 = $t649;
$t650 = __ltu64($l16, 2);
if ($t650) { break 1; }
$t651 = __loadI64($l5 + 80);
$l15 = $t651;
$t652 = ($l15 === 0);
if ($t652) { break 1; }
do {
do {
do {
$t653 = __loadI32($l5 + 48);
$l12 = __rotl64((__mul64($l12, -3372029247567499371)), 32);
$t654 = __add64($l16, 4294967294);
$l16 = $l12 & (__add64($l16, -2));
$l7 = ($t653 + ((((($t654 & $l16) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t655 = __loadI328U($l7);
$l6 = $t655;
$l13 = (($l12 & 0xFFFFFFFF)) >> (25 & 31);
$t656 = __loadI328U($l7 + 1);
$l8 = $t656;
$t657 = __loadI328U($l7 + 2);
$l2 = $t657;
$t658 = __loadI328U($l7 + 3);
$l14 = $t658;
$t659 = __loadI328U($l7 + 4);
$l18 = $t659;
$t660 = __loadI328U($l7 + 5);
$l21 = $t660;
$t661 = __loadI328U($l7 + 6);
$l27 = $t661;
$t662 = __loadI328U($l7 + 7);
$l29 = $t662;
$t663 = __loadI328U($l7 + 8);
$l32 = $t663;
$t664 = __loadI328U($l7 + 9);
$l40 = $t664;
$t665 = __loadI328U($l7 + 10);
$l44 = $t665;
$t666 = __loadI328U($l7 + 11);
$l39 = $t666;
$t667 = __loadI328U($l7 + 12);
$l42 = $t667;
$t668 = __loadI328U($l7 + 13);
$l46 = $t668;
$t669 = __loadI328U($l7 + 14);
$l38 = $t669;
$t670 = __loadI328U($l7 + 15);
$l54 = $t670;
$t671 = F748::run((0 - ((int)(($l6 === $l13)))) & 0xFFFFFFFF, (0 - ((int)(($l8 === $l13)))) & 0xFFFFFFFF, (0 - ((int)(($l2 === $l13)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === $l13)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l13)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l13)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l13)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === $l13)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === $l13)))) & 0xFFFFFFFF, (0 - ((int)(($l40 === $l13)))) & 0xFFFFFFFF, (0 - ((int)(($l44 === $l13)))) & 0xFFFFFFFF, (0 - ((int)(($l39 === $l13)))) & 0xFFFFFFFF, (0 - ((int)(($l42 === $l13)))) & 0xFFFFFFFF, (0 - ((int)(($l46 === $l13)))) & 0xFFFFFFFF, (0 - ((int)(($l38 === $l13)))) & 0xFFFFFFFF, (0 - ((int)(($l54 === $l13)))) & 0xFFFFFFFF);
$l7 = $t671;
$t672 = ($l7 === 0);
if ($t672) { break 1; }
$l16 = __add64(($l16 << (3 & 63)), ((__ctz32($l7))));
$t673 = !__ltu64($l16, $l15);
if ($t673) { break 4; }
$t674 = __loadI32($l5 + 72);
$t675 = __loadI32((($t674 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t675;
$l16 = $l7;
$t676 = !__ltu64($l16, $l11);
if ($t676) { break 2; }
$t677 = __loadI32($l5);
$t678 = __loadI32((($t677 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t679 = ($t678 === $l1);
if ($t679) { break 3; }
break 2;
} while (false);
$t680 = F748::run((0 - ((int)(($l6 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l8 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l2 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l40 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l44 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l39 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l42 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l46 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l38 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l54 === 128)))) & 0xFFFFFFFF);
$t681 = $t680;
if ($t681) { break 3; }
} while (false);
$t682 = F1453::run($l5, $l1, $l12);
$l16 = $t682;
} while (false);
$t683 = __loadI64($l5 + 32);
$t684 = !__ltu64($l16, $t683);
if ($t684) { break 1; }
do {
$t685 = __loadI328U($l10 + 10108);
$t686 = ($t685 !== 1);
if ($t686) { break 1; }
$t687 = __loadF64($l10 + 10048);
$l24 = $t687;
$t688 = ($l24 <= (0.0));
if ($t688) { break 1; }
$t689 = __loadI32($l5 + 24);
$l5 = ($t689 + (__mul32((($l16 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t690 = __loadI32($l5 + 16);
$l7 = $t690;
$t691 = __loadF64($l5 + 8);
$l33 = $t691;
$t692 = __loadF64($l5);
$l36 = $t692;
__storeI64($l10 + 10384, 0);
__storeI64($l10 + 10376, 1);
__storeI32($l10 + 10372, 0);
__storeI32($l10 + 10368, 263293);
$t693 = __loadF64($l10 + 10072);
$l23 = $t693;
$t694 = F1450::run($l0, $l1, ($l10 + 10368) & 0xFFFFFFFF, $l3, $l23);
$l35 = $t694;
__storeI64($l10 + 10360, 0);
__storeI64($l10 + 10352, 1);
__storeI32($l10 + 10348, 0);
__storeI32($l10 + 10344, 263119);
$t695 = F1450::run($l0, $l1, ($l10 + 10344) & 0xFFFFFFFF, $l4, $l23);
$l34 = $t695;
__storeI64($l10 + 10336, 0);
__storeI64($l10 + 10328, 5);
__storeI32($l10 + 10324, 0);
__storeI32($l10 + 10320, 269094);
F1397::run(($l10 + 1432) & 0xFFFFFFFF, $l0, $l1, ($l10 + 10320) & 0xFFFFFFFF, $l3, $l23);
__storeI64($l10 + 10312, 0);
__storeI64($l10 + 10304, 6);
__storeI32($l10 + 10300, 0);
__storeI32($l10 + 10296, 264658);
$t696 = __loadI64($l10 + 1440);
$l15 = $t696;
$t697 = __loadI64($l10 + 1432);
$l12 = $t697;
F1397::run(($l10 + 1416) & 0xFFFFFFFF, $l0, $l1, ($l10 + 10296) & 0xFFFFFFFF, $l4, $l23);
$t698 = __loadI64($l10 + 1416);
$l11 = $t698;
$t699 = __loadI64($l10 + 1424);
$l16 = $t699;
do {
do {
$t700 = ($l12 !== 0);
if ($t700) { break 1; }
$l3 = __fdiv((((($l11 === 0)) ? $l33 : (\unpack('e', \pack('q', $l16))[1])) * $l36), $l33);
break 2;
} while (false);
$l3 = \unpack('e', \pack('q', $l15))[1];
} while (false);
do {
do {
$t701 = ($l11 !== 0);
if ($t701) { break 1; }
$l4 = __fdiv(($l3 * $l33), $l36);
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', $l16))[1];
} while (false);
$t702 = ($l3 <= (0.0));
if ($t702) { break 1; }
$t703 = ($l4 <= (0.0));
if ($t703) { break 1; }
__storeF64($l10 + 10440, $l4);
__storeF64($l10 + 10432, $l3);
__storeF64($l10 + 10424, $l34);
__storeF64($l10 + 10416, $l35);
$l11 = 0;
__storeI64($l10 + 10288, 0);
__storeI64($l10 + 10280, 19);
$l5 = 0;
__storeI32($l10 + 10276, 0);
__storeI32($l10 + 10272, 267066);
F1005::run(($l10 + 10192) & 0xFFFFFFFF, $l0, $l1, ($l10 + 10272) & 0xFFFFFFFF);
do {
do {
$t704 = __loadI328U($l10 + 10192);
$t705 = ($t704 === 1);
if ($t705) { break 1; }
$l12 = 13;
$l0 = 264946;
break 2;
} while (false);
$t706 = __loadI64($l10 + 10216);
$l11 = $t706;
$t707 = __loadI64($l10 + 10208);
$l12 = $t707;
$t708 = __loadI32($l10 + 10204);
$l5 = $t708;
$t709 = __loadI32($l10 + 10200);
$l0 = $t709;
} while (false);
__storeI64($l10 + 10408, $l11);
__storeI64($l10 + 10400, $l12);
__storeI32($l10 + 10396, $l5);
__storeI32($l10 + 10392, $l0);
F1329::run(($l10 + 3112) & 0xFFFFFFFF, 0.0, 0.0, $l36, $l33, ($l10 + 10416) & 0xFFFFFFFF, ($l10 + 10392) & 0xFFFFFFFF);
$t710 = __loadF64($l10 + 3136);
$l3 = $t710;
$t711 = __loadF64($l10 + 3112);
$l4 = $t711;
$t712 = __loadF64($l10 + 3152);
$l23 = $t712;
$t713 = __loadF64($l10 + 3144);
$l35 = $t713;
$t714 = __loadI64($l9 + 16);
$l16 = $t714;
$t715 = __loadI64($l9 + 8);
$l11 = $t715;
$t716 = __loadI32($l9);
$l0 = $t716;
do {
$t717 = (((int)(($l24 < (1.0)))) === 0);
if ($t717) { break 1; }
do {
$t718 = __ltu64($l11, $l16);
if ($t718) { break 1; }
F68::run(($l10 + 1400) & 0xFFFFFFFF, $l0, $l11, $l16, 584, 974893167);
$t719 = __loadI32($l10 + 1400);
$l0 = $t719;
$t720 = __loadI64($l10 + 1408);
$l16 = $t720;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l16);
__storeI32($l9, $l0);
} while (false);
$l5 = ($l0 + (__mul32((($l11 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeF64($l5 + 8, $l24);
__storeI328($l5, 5);
$l11 = __add64($l11, 1);
} while (false);
do {
do {
$t721 = !__ltu64($l11, $l16);
if ($t721) { break 1; }
$t722 = __loadI32($l9);
$l5 = $t722;
break 2;
} while (false);
F68::run(($l10 + 1384) & 0xFFFFFFFF, $l0, $l11, $l16, 584, 974893167);
$t723 = __loadI32($l10 + 1384);
$l5 = $t723;
$t724 = __loadI64($l10 + 1392);
$l16 = $t724;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l16);
__storeI32($l9, $l5);
$l0 = $l5;
} while (false);
__storeI328((($l0 + (__mul32((($l11 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 2);
do {
$l12 = __add64($l11, 1);
$t725 = __ltu64($l12, $l16);
if ($t725) { break 1; }
F68::run(($l10 + 1368) & 0xFFFFFFFF, $l5, $l12, $l16, 584, 974893167);
$t726 = __loadI32($l10 + 1368);
$l5 = $t726;
$t727 = __loadI64($l10 + 1376);
$l16 = $t727;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l16);
__storeI32($l9, $l5);
} while (false);
$l0 = ($l5 + (__mul32((($l12 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, ($l10 + 9656) & 0xFFFFFFFF, 48);
$l12 = __add64($l11, 2);
__storeI64($l9 + 8, $l12);
__storeI328($l0, 11);
F1006::run(($l10 + 1344) & 0xFFFFFFFF, ($l10 + 10392) & 0xFFFFFFFF);
__storeI32($l10 + 10252, 0);
$t728 = __loadI64($l10 + 1360);
$l15 = $t728;
__storeI64($l10 + 10264, $l15);
$t729 = __loadI64($l10 + 1352);
__storeI64($l10 + 10256, $t729);
$t730 = __loadI32($l10 + 1344);
__storeI32($l10 + 10248, $t730);
do {
$t731 = __loadI64($l10 + 10408);
$t732 = ($t731 < 1);
if ($t732) { break 1; }
F61::run(($l10 + 10392) & 0xFFFFFFFF);
} while (false);
__storeI64($l10 + 10240, 0);
__storeI64($l10 + 10232, 5);
__storeI32($l10 + 10228, 0);
__storeI32($l10 + 10224, 271476);
$t733 = F210::run(($l10 + 10248) & 0xFFFFFFFF, ($l10 + 10224) & 0xFFFFFFFF);
$l0 = $t733;
do {
$t734 = ($l15 < 1);
if ($t734) { break 1; }
F61::run(($l10 + 10248) & 0xFFFFFFFF);
} while (false);
do {
$t735 = (($l0 & 1) === 0);
if ($t735) { break 1; }
__storeI64($l10 + 10184, 0);
__storeI64($l10 + 10176, 0);
__storeI64($l10 + 10168, 0);
__storeI64($l10 + 10160, 0);
__storeI64($l10 + 10144, 0);
__storeI64($l10 + 10152, 0);
$t736 = __loadI64($l10 + 10416);
__storeI64($l10 + 3119, $t736);
$t737 = __loadI64($l10 + 10424);
__storeI64($l10 + 3127, $t737);
$t738 = __loadI64($l10 + 10432);
__storeI64($l10 + 3135, $t738);
$t739 = __loadI64($l10 + 10440);
__storeI64($l10 + 3143, $t739);
do {
$t740 = __ltu64($l12, $l16);
if ($t740) { break 1; }
F68::run(($l10 + 1328) & 0xFFFFFFFF, $l5, $l12, $l16, 584, 974893167);
$t741 = __loadI32($l10 + 1328);
$l5 = $t741;
$t742 = __loadI64($l10 + 1336);
$l16 = $t742;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l16);
__storeI32($l9, $l5);
} while (false);
$l0 = ($l5 + (__mul32((($l12 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l0, 12);
__copy($__bloodpdfEngineM, ($l0 + 1) & 0xFFFFFFFF, ($l10 + 3112) & 0xFFFFFFFF, 39);
$t743 = __loadI64($l10 + 10184);
$l15 = $t743;
$t744 = __loadI64($l10 + 10176);
$l12 = $t744;
$t745 = __loadI64($l10 + 10160);
$l17 = $t745;
$t746 = __loadI64($l10 + 10168);
$l22 = $t746;
__storeI64($l0 + 80, -4647714812233515008);
__storeI64($l0 + 72, -4647714812233515008);
__storeI64($l0 + 48, $l22);
__storeI64($l0 + 40, $l17);
__storeI64($l0 + 56, $l12);
$l12 = __add64($l11, 3);
__storeI64($l9 + 8, $l12);
__storeI64($l0 + 64, $l15);
$t747 = __loadI64($l10 + 10144);
__storeI64($l0 + 88, $t747);
$t748 = __loadI64($l10 + 10152);
__storeI64($l0 + 96, $t748);
} while (false);
$l3 = $l33 * $l3;
$l4 = $l36 * $l4;
do {
$t749 = __ltu64($l12, $l16);
if ($t749) { break 1; }
F68::run(($l10 + 1312) & 0xFFFFFFFF, $l5, $l12, $l16, 584, 974893167);
$t750 = __loadI32($l10 + 1312);
$l5 = $t750;
$t751 = __loadI64($l10 + 1320);
$l16 = $t751;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l16);
__storeI32($l9, $l5);
} while (false);
$l0 = ($l5 + (__mul32((($l12 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeF64($l0 + 40, $l3);
__storeF64($l0 + 32, $l4);
__storeF64($l0 + 24, $l23);
__storeF64($l0 + 16, $l35);
__storeI32($l0 + 8, $l7);
__storeI328($l0, 24);
do {
$l11 = __add64($l12, 1);
$t752 = __ltu64($l11, $l16);
if ($t752) { break 1; }
F68::run(($l10 + 1296) & 0xFFFFFFFF, $l5, $l11, $l16, 584, 974893167);
$t753 = __loadI32($l10 + 1296);
$l5 = $t753;
$t754 = __loadI64($l10 + 1304);
$l16 = $t754;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l16);
__storeI32($l9, $l5);
} while (false);
$l15 = __add64($l12, 2);
__storeI64($l9 + 8, $l15);
__storeI328((($l5 + (__mul32((($l11 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 3);
$t755 = (((int)(($l24 < (1.0)))) === 0);
if ($t755) { break 1; }
do {
$t756 = __ltu64($l15, $l16);
if ($t756) { break 1; }
F68::run(($l10 + 1280) & 0xFFFFFFFF, $l5, $l15, $l16, 584, 974893167);
$t757 = __loadI32($l10 + 1280);
$l5 = $t757;
$t758 = __loadI64($l10 + 1288);
$l11 = $t758;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l11);
__storeI32($l9, $l5);
} while (false);
__storeI64($l9 + 8, __add64($l12, 3));
__storeI328((($l5 + (__mul32((($l15 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 6);
} while (false);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
break 8;
} while (false);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
break 7;
} while (false);
$t759 = __loadI32($l2);
$l18 = (int)(($t759 === 1954047348));
} while (false);
do {
$t760 = ($l16 < 1);
if ($t760) { break 1; }
F61::run(($l10 + 10120) & 0xFFFFFFFF);
} while (false);
do {
do {
$t761 = ($l18 === 0);
if ($t761) { break 1; }
do {
$t762 = __loadI328U($l10 + 10108);
$t763 = ($t762 === 0);
if ($t763) { break 1; }
$t764 = __loadI64($l9 + 8);
$l17 = $t764;
do {
$t765 = __loadF64($l10 + 10048);
$l35 = $t765;
$l5 = (int)(($l35 < (1.0)));
$t766 = ($l5 === 0);
if ($t766) { break 1; }
$t767 = __loadI32($l9);
$l7 = $t767;
do {
$t768 = __loadI64($l9 + 16);
$l12 = $t768;
$t769 = __ltu64($l17, $l12);
if ($t769) { break 1; }
F68::run(($l10 + 1264) & 0xFFFFFFFF, $l7, $l17, $l12, 584, 1057053569);
$t770 = __loadI32($l10 + 1264);
$l7 = $t770;
$t771 = __loadI64($l10 + 1272);
$l12 = $t771;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l12);
__storeI32($l9, $l7);
} while (false);
$l7 = ($l7 + (__mul32((($l17 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeF64($l7 + 8, $l35);
__storeI328($l7, 5);
__storeI64($l9 + 8, __add64($l17, 1));
} while (false);
$l36 = ($l5) ? (1.0) : $l35;
__storeI64($l10 + 4000, 0);
__storeI64($l10 + 3992, 1);
__storeI32($l10 + 3988, 0);
__storeI32($l10 + 3984, 263293);
$t772 = __loadF64($l10 + 10072);
$t773 = F1450::run($l0, $l1, ($l10 + 3984) & 0xFFFFFFFF, $l3, $t772);
$l23 = $t773;
__storeI64($l10 + 3976, 0);
__storeI64($l10 + 3968, 1);
__storeI32($l10 + 3964, 0);
__storeI32($l10 + 3960, 263119);
$t774 = __loadF64($l10 + 10072);
$t775 = F1450::run($l0, $l1, ($l10 + 3960) & 0xFFFFFFFF, $l4, $t774);
$l33 = $t775;
__storeI64($l10 + 3952, 0);
__storeI64($l10 + 3944, 2);
__storeI32($l10 + 3940, 0);
__storeI32($l10 + 3936, 263259);
$t776 = __loadF64($l10 + 10072);
$t777 = F1450::run($l0, $l1, ($l10 + 3936) & 0xFFFFFFFF, $l3, $t776);
$l24 = $t777;
__storeI64($l10 + 3928, 0);
__storeI64($l10 + 3920, 2);
__storeI32($l10 + 3916, 0);
__storeI32($l10 + 3912, 263070);
$t778 = __loadF64($l10 + 10072);
$t779 = F1450::run($l0, $l1, ($l10 + 3912) & 0xFFFFFFFF, $l4, $t778);
$l34 = $t779;
$l5 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t780 = ($l5 === 4294967295);
if ($t780) { break 4; }
do {
$t781 = !__ltu64($l5, $l11);
if ($t781) { break 1; }
do {
$l7 = ($l14 + (__mul32($l5, 28))) & 0xFFFFFFFF;
$t782 = __loadI328U($l7 + 26);
$t783 = ($t782 !== 1);
if ($t783) { break 1; }
F189::run(($l10 + 1240) & 0xFFFFFFFF, $l0, $l5);
$t784 = __loadI64($l10 + 1256);
$l16 = $t784;
__storeI64($l10 + 3904, $l16);
$t785 = __loadI64($l10 + 1248);
__storeI64($l10 + 3896, $t785);
$t786 = __loadI64($l10 + 1240);
__storeI64($l10 + 3888, $t786);
F1006::run(($l10 + 1216) & 0xFFFFFFFF, ($l10 + 3888) & 0xFFFFFFFF);
__storeI32($l10 + 2876, 0);
$t787 = __loadI64($l10 + 1232);
$l12 = $t787;
__storeI64($l10 + 2888, $l12);
$t788 = __loadI64($l10 + 1224);
$l15 = $t788;
__storeI64($l10 + 2880, $l15);
$t789 = __loadI32($l10 + 1216);
$l18 = $t789;
__storeI32($l10 + 2872, $l18);
do {
$t790 = ($l16 < 1);
if ($t790) { break 1; }
F61::run(($l10 + 3888) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
do {
$l21 = (int)(($l12 < -6917529027641081856));
$t791 = ((($l21) ? ((__shru64($l12, 56)) & 31) : $l15) !== 5);
if ($t791) { break 1; }
$t792 = F20::run(($l21) ? (($l10 + 2872) & 0xFFFFFFFF) : $l18, 267591, 5);
$l2 = (int)(($t792 === 0));
} while (false);
do {
$t793 = ($l12 < 1);
if ($t793) { break 1; }
F61::run(($l10 + 2872) & 0xFFFFFFFF);
} while (false);
$t794 = $l2;
if ($t794) { break 6; }
} while (false);
$t795 = __loadI32($l7 + 8);
$l5 = $t795;
continue 2;
} while (false);
break;
}
F41::run(528526784, 1334);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
break 7;
} while (false);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
break 6;
} while (false);
__storeI64($l10 + 7288, 0);
__storeI64($l10 + 7280, 0);
__storeI64($l10 + 7272, 0);
$t796 = __loadI64($l10 + 9816);
__storeI64($l10 + 7248, $t796);
$t797 = __loadI64($l10 + 9824);
__storeI64($l10 + 7256, $t797);
$t798 = __loadI64($l10 + 9832);
$l12 = $t798;
__storeI64($l10 + 7264, $l12);
do {
do {
$t799 = ($l12 > 0);
if ($t799) { break 1; }
$t800 = ($l12 !== -5764607523034234880);
if ($t800) { break 2; }
} while (false);
F179::run(($l10 + 7248) & 0xFFFFFFFF);
} while (false);
$l23 = $l23 + $l24;
do {
do {
do {
$t801 = ($l5 !== 4294967295);
if ($t801) { break 1; }
__storeI64($l10 + 7240, 0);
__storeI64($l10 + 7232, 0);
__storeI64($l10 + 7224, 0);
__storeI64($l10 + 7216, 0);
F1454::run($l0, $l1, 0, ($l10 + 7216) & 0xFFFFFFFF);
F567::run(($l10 + 904) & 0xFFFFFFFF, ($l10 + 7216) & 0xFFFFFFFF);
__storeI32($l10 + 3868, 0);
$t802 = __loadI64($l10 + 920);
__storeI64($l10 + 3880, $t802);
$t803 = __loadI64($l10 + 912);
__storeI64($l10 + 3872, $t803);
$t804 = __loadI32($l10 + 904);
__storeI32($l10 + 3864, $t804);
F1455::run(($l10 + 880) & 0xFFFFFFFF, ($l10 + 3864) & 0xFFFFFFFF);
$t805 = __loadI64($l10 + 896);
$l11 = $t805;
__storeI64($l10 + 3856, $l11);
$t806 = __loadI64($l10 + 888);
__storeI64($l10 + 3848, $t806);
$t807 = __loadI64($l10 + 880);
__storeI64($l10 + 3840, $t807);
do {
$t808 = __loadI64($l10 + 3880);
$t809 = ($t808 < 1);
if ($t809) { break 1; }
F61::run(($l10 + 3864) & 0xFFFFFFFF);
} while (false);
F59::run(($l10 + 856) & 0xFFFFFFFF, ($l10 + 3840) & 0xFFFFFFFF);
$t810 = __loadI64($l10 + 872);
$l12 = $t810;
__storeI64($l10 + 7208, $l12);
$t811 = __loadI64($l10 + 864);
__storeI64($l10 + 7200, $t811);
$t812 = __loadI64($l10 + 856);
__storeI64($l10 + 7192, $t812);
do {
$t813 = ($l11 < 1);
if ($t813) { break 1; }
F61::run(($l10 + 3840) & 0xFFFFFFFF);
} while (false);
F1233::run(($l10 + 6856) & 0xFFFFFFFF, ($l10 + 7192) & 0xFFFFFFFF, ($l10 + 9656) & 0xFFFFFFFF, $l23, $l33 + $l34, $l36, $l8);
do {
$t814 = ($l12 < 1);
if ($t814) { break 1; }
F61::run(($l10 + 7192) & 0xFFFFFFFF);
} while (false);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
$t815 = __loadI328U($l10 + 6856);
$l0 = $t815;
__copy($__bloodpdfEngineM, ($l10 + 2545) & 0xFFFFFFFF, (($l10 + 6856) & 0xFFFFFFFF) | 1, 327);
do {
$t816 = ($l0 === 0);
if ($t816) { break 1; }
F180::run(($l10 + 840) & 0xFFFFFFFF, 0, 0, 0, 320, 1057053569);
__storeI64($l10 + 7272, 0);
$t817 = __loadI32($l10 + 840);
$l0 = $t817;
__storeI32($l10 + 7272, $l0);
$t818 = __loadI64($l10 + 848);
__storeI64($l10 + 7288, $t818);
__copy($__bloodpdfEngineM, $l0, ($l10 + 2552) & 0xFFFFFFFF, 320);
__storeI64($l10 + 7280, 1);
} while (false);
F1456::run(($l10 + 7272) & 0xFFFFFFFF, ($l10 + 7248) & 0xFFFFFFFF, $l23, $l9);
$t819 = __loadI64($l10 + 7264);
$t820 = ($t819 >= 1);
if ($t820) { break 2; }
break 3;
} while (false);
$l33 = $l33 + $l34;
$l32 = ((($l10 + 5736) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l40 = ((($l10 + 5792) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l44 = ((($l10 + 5848) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l39 = ((($l10 + 5904) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l29 = ((($l10 + 2218) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l27 = (($l10 + 6424) & 0xFFFFFFFF) | 1;
$l38 = ((($l10 + 1841) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l46 = (($l10 + 5272) & 0xFFFFFFFF) | 1;
$l42 = ($l10 + 6120) & 0xFFFFFFFF;
$l18 = 0;
$l21 = 0;
$l34 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$l5 = $l13;
$t821 = ($l5 === 4294967295);
if ($t821) { break 1; }
$t822 = !__ltu64($l5, $l11);
if ($t822) { break 2; }
$l1 = ($l14 + (__mul32($l5, 28))) & 0xFFFFFFFF;
$t823 = __loadI32($l1 + 8);
$l13 = $t823;
do {
do {
$t824 = __loadI328U($l1 + 26);
$t825 = ($t824 + 4294967295) & 0xFFFFFFFF;
if ($t825 === 0) { break 2; } elseif ($t825 === 1) { break 1; } else { continue 10; }
} while (false);
F1225::run(($l10 + 992) & 0xFFFFFFFF, $l0, $l5);
$t826 = __loadI64($l10 + 1008);
__storeI64($l10 + 3832, $t826);
$t827 = __loadI64($l10 + 1000);
__storeI64($l10 + 3824, $t827);
$t828 = __loadI64($l10 + 992);
__storeI64($l10 + 3816, $t828);
F1455::run(($l10 + 968) & 0xFFFFFFFF, ($l10 + 3816) & 0xFFFFFFFF);
$t829 = __loadI64($l10 + 984);
$l12 = $t829;
$t830 = __loadI64($l10 + 976);
$l16 = $t830;
$t831 = __loadI32($l10 + 972);
$l5 = $t831;
$t832 = __loadI32($l10 + 968);
$l1 = $t832;
do {
$t833 = __loadI64($l10 + 3832);
$t834 = ($t833 < 1);
if ($t834) { break 1; }
F61::run(($l10 + 3816) & 0xFFFFFFFF);
} while (false);
__storeI32($l10 + 6836, $l5);
__storeI32($l10 + 6832, $l1);
__storeI64($l10 + 6848, $l12);
__storeI64($l10 + 6840, $l16);
do {
do {
$t835 = (((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $l16) === 0);
if ($t835) { break 1; }
F59::run(($l10 + 944) & 0xFFFFFFFF, ($l10 + 6832) & 0xFFFFFFFF);
$t836 = __loadI64($l10 + 960);
$l12 = $t836;
__storeI64($l10 + 6824, $l12);
$t837 = __loadI64($l10 + 952);
$l16 = $t837;
__storeI64($l10 + 6816, $l16);
$t838 = __loadI64($l10 + 944);
__storeI64($l10 + 6808, $t838);
$t839 = (((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $l16) === 0);
if ($t839) { break 2; }
__storeI64($l10 + 3808, 0);
__storeI64($l10 + 3800, 1);
__storeI32($l10 + 3796, 0);
__storeI32($l10 + 3792, 306681);
$t840 = F165::run(($l10 + 6832) & 0xFFFFFFFF, ($l10 + 3792) & 0xFFFFFFFF);
$l1 = $t840;
__storeI64($l10 + 3784, 0);
__storeI64($l10 + 3776, 1);
__storeI32($l10 + 3772, 0);
__storeI32($l10 + 3768, 306681);
$t841 = F76::run(($l10 + 6832) & 0xFFFFFFFF, ($l10 + 3768) & 0xFFFFFFFF);
$l7 = $t841;
do {
$t842 = __loadI64($l10 + 6848);
$t843 = ($t842 < 1);
if ($t843) { break 1; }
F61::run(($l10 + 6832) & 0xFFFFFFFF);
} while (false);
$l5 = ($l10 + 6808) & 0xFFFFFFFF;
do {
$t844 = ((($l21 & ($l18 | $l1)) & 1) === 0);
if ($t844) { break 1; }
__storeI64($l10 + 6800, 0);
__storeI32($l10 + 6788, 0);
__storeI32($l10 + 6784, 306681);
__storeI64($l10 + 6792, 1);
F300::run(($l10 + 6808) & 0xFFFFFFFF, ($l10 + 6784) & 0xFFFFFFFF);
$l5 = ($l10 + 6784) & 0xFFFFFFFF;
$t845 = __loadI64($l10 + 6824);
$t846 = ($t845 < 1);
if ($t846) { break 1; }
F61::run(($l10 + 6808) & 0xFFFFFFFF);
} while (false);
$t847 = __loadI64($l5 + 16);
__storeI64($l10 + 6776, $t847);
$t848 = __loadI64($l5 + 8);
__storeI64($l10 + 6768, $t848);
$t849 = __loadI64($l5);
__storeI64($l10 + 6760, $t849);
F1233::run(($l10 + 6424) & 0xFFFFFFFF, ($l10 + 6760) & 0xFFFFFFFF, ($l10 + 9656) & 0xFFFFFFFF, $l23, $l33, $l36, $l8);
do {
$t850 = __loadI64($l10 + 6776);
$t851 = ($t850 < 1);
if ($t851) { break 1; }
F61::run(($l10 + 6760) & 0xFFFFFFFF);
} while (false);
$t852 = __loadI328U($l10 + 6424);
$l5 = $t852;
__copy($__bloodpdfEngineM, ($l10 + 2218) & 0xFFFFFFFF, $l27, 327);
__fill($__bloodpdfEngineM, ($l10 + 6424) & 0xFFFFFFFF, 0, 328);
$t853 = __loadF64($l10 + 6752);
$l24 = $t853;
do {
$t854 = ($l5 === 0);
if ($t854) { break 1; }
$t855 = __loadI32($l10 + 7272);
$l5 = $t855;
do {
$t856 = __loadI64($l10 + 7280);
$l12 = $t856;
$t857 = __loadI64($l10 + 7288);
$l16 = $t857;
$t858 = __ltu64($l12, $l16);
if ($t858) { break 1; }
F180::run(($l10 + 928) & 0xFFFFFFFF, $l5, $l12, $l16, 320, 1057053569);
__storeI64($l10 + 7272, 0);
$t859 = __loadI32($l10 + 928);
$l5 = $t859;
__storeI32($l10 + 7272, $l5);
$t860 = __loadI64($l10 + 936);
__storeI64($l10 + 7288, $t860);
} while (false);
__copy($__bloodpdfEngineM, ($l5 + (__mul32((($l12 & 0xFFFFFFFF)), 320))) & 0xFFFFFFFF, $l29, 320);
__storeI64($l10 + 7280, __add64($l12, 1));
} while (false);
$l23 = $l23 + $l24;
$l21 = 1;
$l18 = $l7;
continue 11;
} while (false);
$t861 = ($l12 < 1);
if ($t861) { continue 10; }
F61::run(($l10 + 6832) & 0xFFFFFFFF);
continue 10;
} while (false);
do {
$t862 = ($l12 < 1);
if ($t862) { break 1; }
F61::run(($l10 + 6808) & 0xFFFFFFFF);
} while (false);
do {
$t863 = __loadI64($l10 + 6848);
$t864 = ($t863 < 1);
if ($t864) { break 1; }
F61::run(($l10 + 6832) & 0xFFFFFFFF);
} while (false);
$l18 = $l21 | $l18;
continue 9;
} while (false);
F189::run(($l10 + 1192) & 0xFFFFFFFF, $l0, $l5);
$t865 = __loadI64($l10 + 1208);
$l16 = $t865;
__storeI64($l10 + 3760, $l16);
$t866 = __loadI64($l10 + 1200);
__storeI64($l10 + 3752, $t866);
$t867 = __loadI64($l10 + 1192);
__storeI64($l10 + 3744, $t867);
F1006::run(($l10 + 1168) & 0xFFFFFFFF, ($l10 + 3744) & 0xFFFFFFFF);
__storeI32($l10 + 2196, 0);
$t868 = __loadI64($l10 + 1184);
$l12 = $t868;
__storeI64($l10 + 2208, $l12);
$t869 = __loadI64($l10 + 1176);
$l15 = $t869;
__storeI64($l10 + 2200, $l15);
$t870 = __loadI32($l10 + 1168);
$l7 = $t870;
__storeI32($l10 + 2192, $l7);
do {
$t871 = ($l16 < 1);
if ($t871) { break 1; }
F61::run(($l10 + 3744) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
do {
$l2 = (int)(($l12 < -6917529027641081856));
$t872 = ((($l2) ? ((__shru64($l12, 56)) & 31) : $l15) !== 5);
if ($t872) { break 1; }
$t873 = F20::run(($l2) ? (($l10 + 2192) & 0xFFFFFFFF) : $l7, 267591, 5);
$l1 = (int)(($t873 === 0));
} while (false);
do {
$t874 = ($l12 < 1);
if ($t874) { break 1; }
F61::run(($l10 + 2192) & 0xFFFFFFFF);
} while (false);
$t875 = ($l1 === 0);
if ($t875) { continue 8; }
F1055::run(($l10 + 3112) & 0xFFFFFFFF, ($l10 + 9656) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l10 + 5960) & 0xFFFFFFFF, ($l10 + 3112) & 0xFFFFFFFF, 464);
F1002::run(($l10 + 5960) & 0xFFFFFFFF, $l0, $l5, $l3, $l4, $l6, 0);
$t876 = __loadI328U($l10 + 6413);
$t877 = $t876;
if ($t877) { break 3; }
$t878 = __loadI328U($l10 + 6412);
$t879 = ($t878 === 0);
if ($t879) { break 4; }
$t880 = __loadF64($l10 + 6352);
$t881 = (((int)(($t880 > (0.0)))) === 0);
if ($t881) { break 5; }
__storeI64($l10 + 3736, 0);
__storeI64($l10 + 3728, 1);
$l1 = 0;
__storeI32($l10 + 3724, 0);
__storeI32($l10 + 3720, 263293);
F1005::run(($l10 + 5904) & 0xFFFFFFFF, $l0, $l5, ($l10 + 3720) & 0xFFFFFFFF);
$l24 = $l23;
do {
$t882 = __loadI328U($l10 + 5904);
$t883 = ($t882 === 0);
if ($t883) { break 1; }
$t884 = __loadI64($l39 + 16);
__storeI64($l10 + 5952, $t884);
$t885 = __loadI64($l39 + 8);
__storeI64($l10 + 5944, $t885);
$t886 = __loadI64($l39);
__storeI64($l10 + 5936, $t886);
$t887 = __loadF64($l10 + 6376);
F1012::run(($l10 + 1152) & 0xFFFFFFFF, ($l10 + 5936) & 0xFFFFFFFF, $l3, $t887);
$t888 = __loadI64($l10 + 1160);
$l12 = $t888;
$t889 = __loadI64($l10 + 1152);
$l16 = $t889;
do {
$t890 = __loadI64($l10 + 5952);
$t891 = ($t890 < 1);
if ($t891) { break 1; }
F61::run(($l10 + 5936) & 0xFFFFFFFF);
} while (false);
$l1 = (int)(($l16 === 1));
$l24 = ($l1) ? (\unpack('e', \pack('q', $l12))[1]) : $l23;
} while (false);
__storeI64($l10 + 3712, 0);
__storeI64($l10 + 3704, 1);
__storeI32($l10 + 3700, 0);
__storeI32($l10 + 3696, 263119);
F1005::run(($l10 + 5848) & 0xFFFFFFFF, $l0, $l5, ($l10 + 3696) & 0xFFFFFFFF);
do {
do {
do {
$t892 = __loadI328U($l10 + 5848);
$t893 = ($t892 === 0);
if ($t893) { break 1; }
$t894 = __loadI64($l44 + 16);
__storeI64($l10 + 5896, $t894);
$t895 = __loadI64($l44 + 8);
__storeI64($l10 + 5888, $t895);
$t896 = __loadI64($l44);
__storeI64($l10 + 5880, $t896);
$t897 = __loadF64($l10 + 6376);
F1012::run(($l10 + 1136) & 0xFFFFFFFF, ($l10 + 5880) & 0xFFFFFFFF, $l4, $t897);
$t898 = __loadI64($l10 + 1144);
$l16 = $t898;
$t899 = __loadI64($l10 + 1136);
$l12 = $t899;
do {
$t900 = __loadI64($l10 + 5896);
$t901 = ($t900 < 1);
if ($t901) { break 1; }
F61::run(($l10 + 5880) & 0xFFFFFFFF);
} while (false);
$l7 = (int)(($l12 === 1));
$t902 = ($l7 | $l1) & 1;
if ($t902) { break 2; }
break 9;
} while (false);
$t903 = ($l1 === 0);
if ($t903) { break 8; }
break 2;
} while (false);
$l33 = ($l7) ? (\unpack('e', \pack('q', $l16))[1]) : $l33;
} while (false);
F1456::run(($l10 + 7272) & 0xFFFFFFFF, ($l10 + 7248) & 0xFFFFFFFF, $l34, $l9);
$t904 = __loadI64($l42 + 16);
$l12 = $t904;
__storeI64($l10 + 2184, $l12);
$t905 = __loadI64($l42 + 8);
__storeI64($l10 + 2176, $t905);
$t906 = __loadI64($l42);
__storeI64($l10 + 2168, $t906);
do {
do {
$t907 = ($l12 > 0);
if ($t907) { break 1; }
$t908 = ($l12 !== -5764607523034234880);
if ($t908) { break 2; }
} while (false);
F179::run(($l10 + 2168) & 0xFFFFFFFF);
} while (false);
do {
$t909 = __loadI64($l10 + 7264);
$t910 = ($t909 < 1);
if ($t910) { break 1; }
F61::run(($l10 + 7248) & 0xFFFFFFFF);
} while (false);
$t911 = __loadI64($l10 + 2184);
__storeI64($l10 + 7264, $t911);
$t912 = __loadI64($l10 + 2176);
__storeI64($l10 + 7256, $t912);
$t913 = __loadI64($l10 + 2168);
__storeI64($l10 + 7248, $t913);
$l7 = 0;
$l18 = 0;
$l34 = $l24;
break 7;
} while (false);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
F1456::run(($l10 + 7272) & 0xFFFFFFFF, ($l10 + 7248) & 0xFFFFFFFF, $l34, $l9);
$t914 = __loadI64($l10 + 7264);
$t915 = ($t914 < 1);
if ($t915) { break 9; }
break 8;
} while (false);
F41::run(528526784, 1440);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1333::run(($l10 + 5960) & 0xFFFFFFFF);
continue 5;
} while (false);
F1333::run(($l10 + 5960) & 0xFFFFFFFF);
continue 4;
} while (false);
F1333::run(($l10 + 5960) & 0xFFFFFFFF);
continue 3;
} while (false);
$l7 = $l21;
$l24 = $l23;
} while (false);
__storeI64($l10 + 3688, 0);
__storeI64($l10 + 3680, 2);
__storeI32($l10 + 3676, 0);
__storeI32($l10 + 3672, 263259);
F1005::run(($l10 + 5792) & 0xFFFFFFFF, $l0, $l5, ($l10 + 3672) & 0xFFFFFFFF);
do {
do {
$t916 = __loadI328U($l10 + 5792);
$t917 = $t916;
if ($t917) { break 1; }
$l23 = $l24;
break 2;
} while (false);
$t918 = __loadI64($l40 + 16);
__storeI64($l10 + 5840, $t918);
$t919 = __loadI64($l40 + 8);
__storeI64($l10 + 5832, $t919);
$t920 = __loadI64($l40);
__storeI64($l10 + 5824, $t920);
$t921 = __loadF64($l10 + 6376);
F1012::run(($l10 + 1120) & 0xFFFFFFFF, ($l10 + 5824) & 0xFFFFFFFF, $l3, $t921);
$t922 = __loadI64($l10 + 1128);
$l12 = $t922;
$t923 = __loadI64($l10 + 1120);
$l16 = $t923;
do {
$t924 = __loadI64($l10 + 5840);
$t925 = ($t924 < 1);
if ($t925) { break 1; }
F61::run(($l10 + 5824) & 0xFFFFFFFF);
} while (false);
$l23 = $l24 + ((($l16 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l12))[1]));
} while (false);
__storeI64($l10 + 3664, 0);
__storeI64($l10 + 3656, 2);
__storeI32($l10 + 3652, 0);
__storeI32($l10 + 3648, 263070);
F1005::run(($l10 + 5736) & 0xFFFFFFFF, $l0, $l5, ($l10 + 3648) & 0xFFFFFFFF);
do {
$t926 = __loadI328U($l10 + 5736);
$t927 = ($t926 === 0);
if ($t927) { break 1; }
$t928 = __loadI64($l32 + 16);
__storeI64($l10 + 5784, $t928);
$t929 = __loadI64($l32 + 8);
__storeI64($l10 + 5776, $t929);
$t930 = __loadI64($l32);
__storeI64($l10 + 5768, $t930);
$t931 = __loadF64($l10 + 6376);
F1012::run(($l10 + 1104) & 0xFFFFFFFF, ($l10 + 5768) & 0xFFFFFFFF, $l4, $t931);
$t932 = __loadI64($l10 + 1112);
$l12 = $t932;
$t933 = __loadI64($l10 + 1104);
$l16 = $t933;
do {
$t934 = __loadI64($l10 + 5784);
$t935 = ($t934 < 1);
if ($t935) { break 1; }
F61::run(($l10 + 5768) & 0xFFFFFFFF);
} while (false);
$l33 = $l33 + ((($l16 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l12))[1]));
} while (false);
__storeI64($l10 + 5728, 0);
__storeI64($l10 + 5720, 0);
__storeI64($l10 + 5712, 0);
__storeI64($l10 + 5704, 0);
F1454::run($l0, $l5, 0, ($l10 + 5704) & 0xFFFFFFFF);
F567::run(($l10 + 1080) & 0xFFFFFFFF, ($l10 + 5704) & 0xFFFFFFFF);
__storeI32($l10 + 3628, 0);
$t936 = __loadI64($l10 + 1096);
__storeI64($l10 + 3640, $t936);
$t937 = __loadI64($l10 + 1088);
__storeI64($l10 + 3632, $t937);
$t938 = __loadI32($l10 + 1080);
__storeI32($l10 + 3624, $t938);
F1455::run(($l10 + 1056) & 0xFFFFFFFF, ($l10 + 3624) & 0xFFFFFFFF);
$t939 = __loadI64($l10 + 1072);
$l12 = $t939;
$t940 = __loadI64($l10 + 1064);
$l16 = $t940;
$t941 = __loadI32($l10 + 1060);
$l5 = $t941;
$t942 = __loadI32($l10 + 1056);
$l1 = $t942;
do {
$t943 = __loadI64($l10 + 3640);
$t944 = ($t943 < 1);
if ($t944) { break 1; }
F61::run(($l10 + 3624) & 0xFFFFFFFF);
} while (false);
__storeI32($l10 + 5684, $l5);
__storeI32($l10 + 5680, $l1);
__storeI64($l10 + 5696, $l12);
__storeI64($l10 + 5688, $l16);
do {
do {
$t945 = (((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $l16) === 0);
if ($t945) { break 1; }
F59::run(($l10 + 1032) & 0xFFFFFFFF, ($l10 + 5680) & 0xFFFFFFFF);
$t946 = __loadI64($l10 + 1048);
$l12 = $t946;
__storeI64($l10 + 5672, $l12);
$t947 = __loadI64($l10 + 1040);
$l16 = $t947;
__storeI64($l10 + 5664, $l16);
$t948 = __loadI64($l10 + 1032);
__storeI64($l10 + 5656, $t948);
$t949 = (((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $l16) === 0);
if ($t949) { break 2; }
__storeI64($l10 + 3616, 0);
__storeI64($l10 + 3608, 1);
__storeI32($l10 + 3604, 0);
__storeI32($l10 + 3600, 306681);
$t950 = F165::run(($l10 + 5680) & 0xFFFFFFFF, ($l10 + 3600) & 0xFFFFFFFF);
$l1 = $t950;
__storeI64($l10 + 3592, 0);
__storeI64($l10 + 3584, 1);
__storeI32($l10 + 3580, 0);
__storeI32($l10 + 3576, 306681);
$t951 = F76::run(($l10 + 5680) & 0xFFFFFFFF, ($l10 + 3576) & 0xFFFFFFFF);
$l2 = $t951;
do {
$t952 = __loadI64($l10 + 5696);
$t953 = ($t952 < 1);
if ($t953) { break 1; }
F61::run(($l10 + 5680) & 0xFFFFFFFF);
} while (false);
$l5 = ($l10 + 5656) & 0xFFFFFFFF;
do {
$t954 = ((($l7 & ($l18 | $l1)) & 1) === 0);
if ($t954) { break 1; }
__storeI64($l10 + 5648, 0);
__storeI32($l10 + 5636, 0);
__storeI32($l10 + 5632, 306681);
__storeI64($l10 + 5640, 1);
F300::run(($l10 + 5656) & 0xFFFFFFFF, ($l10 + 5632) & 0xFFFFFFFF);
$l5 = ($l10 + 5632) & 0xFFFFFFFF;
$t955 = __loadI64($l10 + 5672);
$t956 = ($t955 < 1);
if ($t956) { break 1; }
F61::run(($l10 + 5656) & 0xFFFFFFFF);
} while (false);
$t957 = __loadI64($l5 + 16);
__storeI64($l10 + 5624, $t957);
$t958 = __loadI64($l5 + 8);
__storeI64($l10 + 5616, $t958);
$t959 = __loadI64($l5);
__storeI64($l10 + 5608, $t959);
$t960 = __loadF64($l10 + 6352);
F1233::run(($l10 + 5272) & 0xFFFFFFFF, ($l10 + 5608) & 0xFFFFFFFF, ($l10 + 5960) & 0xFFFFFFFF, $l23, $l33, $t960, $l8);
do {
$t961 = __loadI64($l10 + 5624);
$t962 = ($t961 < 1);
if ($t962) { break 1; }
F61::run(($l10 + 5608) & 0xFFFFFFFF);
} while (false);
F1333::run(($l10 + 5960) & 0xFFFFFFFF);
$t963 = __loadI328U($l10 + 5272);
$l5 = $t963;
__copy($__bloodpdfEngineM, ($l10 + 1841) & 0xFFFFFFFF, $l46, 327);
__fill($__bloodpdfEngineM, ($l10 + 5272) & 0xFFFFFFFF, 0, 328);
$t964 = __loadF64($l10 + 5600);
$l24 = $t964;
do {
$t965 = ($l5 === 0);
if ($t965) { break 1; }
$t966 = __loadI32($l10 + 7272);
$l5 = $t966;
do {
$t967 = __loadI64($l10 + 7280);
$l12 = $t967;
$t968 = __loadI64($l10 + 7288);
$l16 = $t968;
$t969 = __ltu64($l12, $l16);
if ($t969) { break 1; }
F180::run(($l10 + 1016) & 0xFFFFFFFF, $l5, $l12, $l16, 320, 1057053569);
__storeI64($l10 + 7272, 0);
$t970 = __loadI32($l10 + 1016);
$l5 = $t970;
__storeI32($l10 + 7272, $l5);
$t971 = __loadI64($l10 + 1024);
__storeI64($l10 + 7288, $t971);
} while (false);
__copy($__bloodpdfEngineM, ($l5 + (__mul32((($l12 & 0xFFFFFFFF)), 320))) & 0xFFFFFFFF, $l38, 320);
__storeI64($l10 + 7280, __add64($l12, 1));
} while (false);
$l23 = $l23 + $l24;
$l21 = 1;
$l18 = $l2;
continue 3;
} while (false);
do {
$t972 = ($l12 < 1);
if ($t972) { break 1; }
F61::run(($l10 + 5680) & 0xFFFFFFFF);
} while (false);
F1333::run(($l10 + 5960) & 0xFFFFFFFF);
continue 2;
} while (false);
do {
$t973 = ($l12 < 1);
if ($t973) { break 1; }
F61::run(($l10 + 5656) & 0xFFFFFFFF);
} while (false);
do {
$t974 = __loadI64($l10 + 5696);
$t975 = ($t974 < 1);
if ($t975) { break 1; }
F61::run(($l10 + 5680) & 0xFFFFFFFF);
} while (false);
$l18 = $l7 | $l18;
F1333::run(($l10 + 5960) & 0xFFFFFFFF);
continue 1;
}
} while (false);
F61::run(($l10 + 7248) & 0xFFFFFFFF);
} while (false);
$t976 = __loadI32($l10 + 7272);
$t977 = __loadI64($l10 + 7280);
$t978 = __loadI64($l10 + 7288);
F1457::run($t976, $t977, $t978);
$t979 = (((int)(($l35 < (1.0)))) === 0);
if ($t979) { break 5; }
do {
$t980 = __loadI64($l9 + 8);
$l11 = $t980;
$t981 = !__ltu64((__add64($l17, 1)), $l11);
if ($t981) { break 1; }
$t982 = __loadI32($l9);
$l0 = $t982;
do {
$t983 = __loadI64($l9 + 16);
$l12 = $t983;
$t984 = __ltu64($l11, $l12);
if ($t984) { break 1; }
F68::run(($l10 + 824) & 0xFFFFFFFF, $l0, $l11, $l12, 584, 1057053569);
$t985 = __loadI32($l10 + 824);
$l0 = $t985;
$t986 = __loadI64($l10 + 832);
$l12 = $t986;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l12);
__storeI32($l9, $l0);
} while (false);
__storeI328((($l0 + (__mul32((($l11 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 6);
__storeI64($l9 + 8, __add64($l11, 1));
break 6;
} while (false);
F429::run($l9, $l17);
break 5;
} while (false);
do {
$t987 = __loadI64($l10 + 7312);
$t988 = ($t987 === 0);
if ($t988) { break 1; }
$t989 = __loadI6432U($l10 + 7296);
F70::run($t989);
} while (false);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
break 4;
} while (false);
do {
$t990 = __loadI64($l10 + 7312);
$t991 = ($t990 === 0);
if ($t991) { break 1; }
F70::run($l38);
} while (false);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
break 3;
} while (false);
F61::run($l13);
} while (false);
do {
do {
do {
do {
do {
do {
$t992 = (($l12 & 255) !== 1);
if ($t992) { break 1; }
$l12 = __shru64($l12, 32);
$t993 = !__ltu64($l12, $l11);
if ($t993) { break 2; }
$l13 = ($l12 & 0xFFFFFFFF);
$t994 = __loadI64($l9 + 8);
$l16 = $t994;
do {
$t995 = __loadF64($l10 + 10048);
$l23 = $t995;
$t996 = (((int)(($l23 < (1.0)))) === 0);
if ($t996) { break 1; }
$t997 = __loadI32($l9);
$l2 = $t997;
do {
$t998 = __loadI64($l9 + 16);
$l15 = $t998;
$t999 = __ltu64($l16, $l15);
if ($t999) { break 1; }
F68::run(($l10 + 360) & 0xFFFFFFFF, $l2, $l16, $l15, 584, 1057053569);
$t1000 = __loadI32($l10 + 360);
$l2 = $t1000;
$t1001 = __loadI64($l10 + 368);
$l15 = $t1001;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l15);
__storeI32($l9, $l2);
} while (false);
$l2 = ($l2 + (__mul32((($l16 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeF64($l2 + 8, $l23);
__storeI328($l2, 5);
__storeI64($l9 + 8, __add64($l16, 1));
} while (false);
__storeI64($l10 + 4392, 0);
__storeI64($l10 + 4384, 1);
$l2 = 0;
__storeI32($l10 + 4380, 0);
__storeI32($l10 + 4376, 263293);
$t1002 = __loadF64($l10 + 10072);
$t1003 = F1450::run($l0, $l1, ($l10 + 4376) & 0xFFFFFFFF, $l3, $t1002);
$l24 = $t1003;
__storeI64($l10 + 4368, 0);
__storeI64($l10 + 4360, 1);
__storeI32($l10 + 4356, 0);
__storeI32($l10 + 4352, 263119);
$t1004 = __loadF64($l10 + 10072);
$t1005 = F1450::run($l0, $l1, ($l10 + 4352) & 0xFFFFFFFF, $l4, $t1004);
$l33 = $t1005;
F1055::run(($l10 + 7512) & 0xFFFFFFFF, ($l10 + 9656) & 0xFFFFFFFF);
$t1006 = __loadI64($l6 + 1344);
__storeI328($l10 + 7958, (int)(__ltu64($l12, $t1006)));
F189::run(($l10 + 336) & 0xFFFFFFFF, $l0, $l13);
$t1007 = __loadI64($l10 + 352);
$l17 = $t1007;
__storeI64($l10 + 4344, $l17);
$t1008 = __loadI64($l10 + 344);
__storeI64($l10 + 4336, $t1008);
$t1009 = __loadI64($l10 + 336);
__storeI64($l10 + 4328, $t1009);
F1006::run(($l10 + 312) & 0xFFFFFFFF, ($l10 + 4328) & 0xFFFFFFFF);
$t1010 = __loadI64($l10 + 328);
$l12 = $t1010;
$t1011 = __loadI64($l10 + 320);
$l15 = $t1011;
$t1012 = __loadI32($l10 + 312);
$l18 = $t1012;
do {
$t1013 = ($l17 < 1);
if ($t1013) { break 1; }
F61::run(($l10 + 4328) & 0xFFFFFFFF);
} while (false);
__storeI32($l10 + 7492, 0);
__storeI32($l10 + 7488, $l18);
__storeI64($l10 + 7504, $l12);
__storeI64($l10 + 7496, $l15);
do {
$l21 = (int)(($l12 < -6917529027641081856));
$t1014 = ((($l21) ? ((__shru64($l12, 56)) & 31) : $l15) !== 6);
if ($t1014) { break 1; }
$t1015 = F20::run(($l21) ? (($l10 + 7488) & 0xFFFFFFFF) : $l18, 268204, 6);
$l2 = (int)(($t1015 === 0));
} while (false);
do {
$t1016 = ($l12 < 1);
if ($t1016) { break 1; }
F61::run(($l10 + 7488) & 0xFFFFFFFF);
} while (false);
$t1017 = ($l2 === 0);
if ($t1017) { break 3; }
__storeI64($l10 + 4320, 0);
__storeI64($l10 + 4312, 5);
__storeI32($l10 + 4308, 0);
__storeI32($l10 + 4304, 269094);
$t1018 = __loadF64($l10 + 10072);
F1397::run(($l10 + 296) & 0xFFFFFFFF, $l0, $l1, ($l10 + 4304) & 0xFFFFFFFF, $l3, $t1018);
$t1019 = __loadI64($l10 + 296);
$t1020 = ($t1019 !== 1);
if ($t1020) { break 4; }
$t1021 = __loadI64($l10 + 304);
$l12 = $t1021;
$l2 = 0;
break 5;
} while (false);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
break 6;
} while (false);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
break 5;
} while (false);
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
do {
do {
$t1022 = ($l24 != (0.0));
if ($t1022) { break 1; }
$t1023 = ($l33 == (0.0));
if ($t1023) { break 2; }
} while (false);
__storeI64($l10 + 4064, 0);
__storeI64($l10 + 4056, 4607182418800017408);
__storeI64($l10 + 4072, 0);
__storeF64($l10 + 4096, $l33);
__storeF64($l10 + 4088, $l24);
__storeI64($l10 + 4080, 4607182418800017408);
F1020::run(($l10 + 3112) & 0xFFFFFFFF, ($l10 + 7512) & 0xFFFFFFFF, ($l10 + 4056) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l10 + 7512) & 0xFFFFFFFF, ($l10 + 3112) & 0xFFFFFFFF, 48);
} while (false);
F1335::run($l0, $l13, ($l10 + 7512) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, ($l7 + 1) & 0xFFFFFFFF, $l8, $l9);
F1333::run(($l10 + 7512) & 0xFFFFFFFF);
break 3;
} while (false);
__storeI64($l10 + 4296, 0);
__storeI64($l10 + 4288, 5);
__storeI32($l10 + 4284, 0);
__storeI32($l10 + 4280, 269094);
$t1024 = __loadF64($l10 + 10072);
F1397::run(($l10 + 280) & 0xFFFFFFFF, $l0, $l13, ($l10 + 4280) & 0xFFFFFFFF, $l3, $t1024);
$t1025 = __loadI64($l10 + 280);
$l2 = (int)(($t1025 === 0));
$t1026 = __loadI64($l10 + 288);
$l12 = $t1026;
} while (false);
__storeI64($l10 + 4272, 0);
__storeI64($l10 + 4264, 6);
__storeI32($l10 + 4260, 0);
__storeI32($l10 + 4256, 264658);
$t1027 = __loadF64($l10 + 10072);
F1397::run(($l10 + 264) & 0xFFFFFFFF, $l0, $l1, ($l10 + 4256) & 0xFFFFFFFF, $l4, $t1027);
do {
do {
$t1028 = __loadI64($l10 + 264);
$t1029 = ($t1028 !== 1);
if ($t1029) { break 1; }
$t1030 = __loadI64($l10 + 272);
$l15 = $t1030;
$l34 = \unpack('e', \pack('q', $l12))[1];
$l36 = ($l2) ? $l3 : $l34;
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
$l1 = 0;
$l37 = \unpack('e', \pack('q', $l15))[1];
$l35 = $l37;
break 2;
} while (false);
__storeI64($l10 + 4248, 0);
__storeI64($l10 + 4240, 6);
__storeI32($l10 + 4236, 0);
__storeI32($l10 + 4232, 264658);
$t1031 = __loadF64($l10 + 10072);
$l36 = $t1031;
F1333::run(($l10 + 9656) & 0xFFFFFFFF);
F1397::run(($l10 + 248) & 0xFFFFFFFF, $l0, $l13, ($l10 + 4232) & 0xFFFFFFFF, $l4, $l36);
$l34 = \unpack('e', \pack('q', $l12))[1];
$l36 = ($l2) ? $l3 : $l34;
$t1032 = __loadF64($l10 + 256);
$l37 = $t1032;
$t1033 = __loadI648U($l10 + 248);
$l1 = (int)(($t1033 === 0));
$l35 = ($l1) ? $l4 : $l37;
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 7440) & 0xFFFFFFFF, ($l10 + 7512) & 0xFFFFFFFF, 48);
F1328::run(($l10 + 3112) & 0xFFFFFFFF, $l0, $l13);
do {
do {
$t1034 = __loadI328U($l10 + 3112);
$t1035 = ($t1034 === 1);
if ($t1035) { break 1; }
do {
$t1036 = ($l24 != (0.0));
if ($t1036) { break 1; }
$t1037 = ($l33 == (0.0));
if ($t1037) { break 3; }
} while (false);
__storeI64($l10 + 4136, 0);
__storeI64($l10 + 4128, 4607182418800017408);
__storeI64($l10 + 4144, 0);
__storeF64($l10 + 4168, $l33);
__storeF64($l10 + 4160, $l24);
__storeI64($l10 + 4152, 4607182418800017408);
F1020::run(($l10 + 3112) & 0xFFFFFFFF, ($l10 + 7512) & 0xFFFFFFFF, ($l10 + 4128) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l10 + 7512) & 0xFFFFFFFF, ($l10 + 3112) & 0xFFFFFFFF, 48);
break 2;
} while (false);
$t1038 = __loadF64($l10 + 3144);
$l4 = $t1038;
$t1039 = __loadF64($l10 + 3136);
$l3 = $t1039;
$t1040 = __loadF64($l10 + 3128);
$l50 = $t1040;
$t1041 = __loadF64($l10 + 3120);
$l51 = $t1041;
$l12 = 0;
__storeI64($l10 + 4224, 0);
__storeI64($l10 + 4216, 19);
$l18 = 0;
__storeI32($l10 + 4212, 0);
__storeI32($l10 + 4208, 267066);
F1005::run(($l10 + 2896) & 0xFFFFFFFF, $l0, $l13, ($l10 + 4208) & 0xFFFFFFFF);
$l35 = ($l1) ? $l4 : $l37;
$l36 = ($l2) ? $l3 : $l34;
do {
do {
$t1042 = __loadI328U($l10 + 2896);
$t1043 = ($t1042 === 1);
if ($t1043) { break 1; }
$l15 = 13;
$l1 = 264946;
break 2;
} while (false);
$t1044 = __loadI64($l10 + 2920);
$l12 = $t1044;
$t1045 = __loadI64($l10 + 2912);
$l15 = $t1045;
$t1046 = __loadI32($l10 + 2908);
$l18 = $t1046;
$t1047 = __loadI32($l10 + 2904);
$l1 = $t1047;
} while (false);
__storeI64($l10 + 7432, $l12);
__storeI64($l10 + 7424, $l15);
__storeI32($l10 + 7420, $l18);
__storeI32($l10 + 7416, $l1);
__storeF64($l10 + 4200, $l35);
__storeF64($l10 + 4192, $l36);
__storeF64($l10 + 4184, $l33);
__storeF64($l10 + 4176, $l24);
F1329::run(($l10 + 7368) & 0xFFFFFFFF, $l51, $l50, $l3, $l4, ($l10 + 4176) & 0xFFFFFFFF, ($l10 + 7416) & 0xFFFFFFFF);
do {
$t1048 = __loadI64($l10 + 7432);
$t1049 = ($t1048 < 1);
if ($t1049) { break 1; }
F61::run(($l10 + 7416) & 0xFFFFFFFF);
} while (false);
F1020::run(($l10 + 3112) & 0xFFFFFFFF, ($l10 + 7512) & 0xFFFFFFFF, ($l10 + 7368) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l10 + 7512) & 0xFFFFFFFF, ($l10 + 3112) & 0xFFFFFFFF, 48);
} while (false);
F1002::run(($l10 + 7512) & 0xFFFFFFFF, $l0, $l13, $l3, $l4, $l6, 0);
do {
do {
$t1050 = __loadI328U($l10 + 7965);
$t1051 = $t1050;
if ($t1051) { break 1; }
$t1052 = __loadF64($l10 + 7904);
$t1053 = (((int)(($t1052 > (0.0)))) === 0);
if ($t1053) { break 2; }
do {
$t1054 = __loadI328U($l10 + 7966);
$l18 = (($t1054 ^ 4294967295) & ((int)(($l36 > (0.0))))) & ((int)(($l35 > (0.0))));
$t1055 = ($l18 === 0);
if ($t1055) { break 1; }
F1399::run(($l10 + 4104) & 0xFFFFFFFF, $l24, $l33, $l36, $l35, 0.0, 0.0);
$t1056 = __loadI32($l10 + 4104);
$t1057 = __loadI64($l10 + 4112);
$l12 = $t1057;
F1400::run(($l10 + 7344) & 0xFFFFFFFF, (($l12 === 0)) ? 437376 : $t1056, $l12, ($l10 + 7440) & 0xFFFFFFFF);
$t1058 = __loadI32($l9);
$l1 = $t1058;
do {
$t1059 = __loadI64($l9 + 8);
$l12 = $t1059;
$t1060 = __loadI64($l9 + 16);
$l15 = $t1060;
$t1061 = __ltu64($l12, $l15);
if ($t1061) { break 1; }
F68::run(($l10 + 232) & 0xFFFFFFFF, $l1, $l12, $l15, 584, 1057053569);
$t1062 = __loadI32($l10 + 232);
$l1 = $t1062;
$t1063 = __loadI64($l10 + 240);
$l15 = $t1063;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l15);
__storeI32($l9, $l1);
} while (false);
__storeI328((($l1 + (__mul32((($l12 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 2);
$l15 = __add64($l12, 1);
__storeI64($l9 + 8, $l15);
$t1064 = __loadI32($l9);
$l1 = $t1064;
do {
$t1065 = __loadI64($l9 + 16);
$l17 = $t1065;
$t1066 = __ltu64($l15, $l17);
if ($t1066) { break 1; }
F68::run(($l10 + 216) & 0xFFFFFFFF, $l1, $l15, $l17, 584, 1057053569);
$t1067 = __loadI32($l10 + 216);
$l1 = $t1067;
$t1068 = __loadI64($l10 + 224);
$l17 = $t1068;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l17);
__storeI32($l9, $l1);
} while (false);
$l1 = ($l1 + (__mul32((($l15 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$t1069 = __loadI64($l10 + 7344);
__storeI64($l1 + 8, $t1069);
__storeI328($l1, 13);
$t1070 = __loadI64($l10 + 7352);
__storeI64($l1 + 16, $t1070);
$t1071 = __loadI64($l10 + 7360);
__storeI64($l1 + 24, $t1071);
__storeI328($l1 + 32, 0);
__storeI64($l9 + 8, __add64($l12, 2));
} while (false);
$l2 = ($l7 + 1) & 0xFFFFFFFF;
$t1072 = __loadI32((($l14 + (__mul32($l13, 28))) & 0xFFFFFFFF) + 4);
$l7 = $t1072;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = $l7;
$t1073 = ($l1 === 4294967295);
if ($t1073) { break 2; }
F1335::run($l0, $l1, ($l10 + 7512) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l2, $l8, $l9);
$l7 = 4294967295;
$t1074 = !__ltu64($l1, $l11);
if ($t1074) { continue 1; }
$t1075 = __loadI32((($l14 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 8);
$l7 = $t1075;
continue 1;
}
} while (false);
F1333::run(($l10 + 7512) & 0xFFFFFFFF);
$t1076 = ($l18 === 0);
if ($t1076) { break 3; }
$t1077 = __loadI32($l9);
$l0 = $t1077;
do {
$t1078 = __loadI64($l9 + 8);
$l11 = $t1078;
$t1079 = __loadI64($l9 + 16);
$l12 = $t1079;
$t1080 = __ltu64($l11, $l12);
if ($t1080) { break 1; }
F68::run(($l10 + 200) & 0xFFFFFFFF, $l0, $l11, $l12, 584, 1057053569);
$t1081 = __loadI32($l10 + 200);
$l0 = $t1081;
$t1082 = __loadI64($l10 + 208);
$l12 = $t1082;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l12);
__storeI32($l9, $l0);
} while (false);
__storeI328((($l0 + (__mul32((($l11 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 3);
__storeI64($l9 + 8, __add64($l11, 1));
break 3;
} while (false);
F1333::run(($l10 + 7512) & 0xFFFFFFFF);
break 2;
} while (false);
F1333::run(($l10 + 7512) & 0xFFFFFFFF);
} while (false);
$t1083 = (((int)(($l23 < (1.0)))) === 0);
if ($t1083) { break 1; }
do {
$t1084 = __loadI64($l9 + 8);
$l11 = $t1084;
$t1085 = !__ltu64((__add64($l16, 1)), $l11);
if ($t1085) { break 1; }
$t1086 = __loadI32($l9);
$l0 = $t1086;
do {
$t1087 = __loadI64($l9 + 16);
$l12 = $t1087;
$t1088 = __ltu64($l11, $l12);
if ($t1088) { break 1; }
F68::run(($l10 + 184) & 0xFFFFFFFF, $l0, $l11, $l12, 584, 1057053569);
$t1089 = __loadI32($l10 + 184);
$l0 = $t1089;
$t1090 = __loadI64($l10 + 192);
$l12 = $t1090;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l12);
__storeI32($l9, $l0);
} while (false);
__storeI328((($l0 + (__mul32((($l11 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 6);
__storeI64($l9 + 8, __add64($l11, 1));
break 2;
} while (false);
F429::run($l9, $l16);
} while (false);
do {
$t1091 = ($l19 === 0);
if ($t1091) { break 1; }
$t1092 = __loadI32($l9);
$l0 = $t1092;
do {
$t1093 = __loadI64($l9 + 8);
$l11 = $t1093;
$t1094 = __loadI64($l9 + 16);
$l12 = $t1094;
$t1095 = __ltu64($l11, $l12);
if ($t1095) { break 1; }
F68::run(($l10 + 24) & 0xFFFFFFFF, $l0, $l11, $l12, 584, 1057053569);
$t1096 = __loadI32($l10 + 24);
$l0 = $t1096;
$t1097 = __loadI64($l10 + 32);
$l12 = $t1097;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l12);
__storeI32($l9, $l0);
} while (false);
__storeI328((($l0 + (__mul32((($l11 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 10);
__storeI64($l9 + 8, __add64($l11, 1));
} while (false);
do {
$t1098 = ($l20 === 0);
if ($t1098) { break 1; }
$t1099 = __loadI32($l9);
$l0 = $t1099;
do {
$t1100 = __loadI64($l9 + 8);
$l11 = $t1100;
$t1101 = __loadI64($l9 + 16);
$l12 = $t1101;
$t1102 = __ltu64($l11, $l12);
if ($t1102) { break 1; }
F68::run(($l10 + 8) & 0xFFFFFFFF, $l0, $l11, $l12, 584, 1057053569);
$t1103 = __loadI32($l10 + 8);
$l0 = $t1103;
$t1104 = __loadI64($l10 + 16);
$l12 = $t1104;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l12);
__storeI32($l9, $l0);
} while (false);
__storeI328((($l0 + (__mul32((($l11 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 3);
__storeI64($l9 + 8, __add64($l11, 1));
} while (false);
do {
$t1105 = __loadI64($l10 + 4664);
$t1106 = ($t1105 === 0);
if ($t1106) { break 1; }
$t1107 = __loadI6432U($l10 + 4648);
F70::run($t1107);
} while (false);
do {
$t1108 = __loadI64($l10 + 4520);
$t1109 = ($t1108 === 0);
if ($t1109) { break 1; }
$t1110 = __loadI6432U($l10 + 4504);
F70::run($t1110);
} while (false);
$t1111 = __loadI64($l10 + 4120);
$t1112 = ($t1111 === 0);
if ($t1112) { break 1; }
$t1113 = __loadI6432U($l10 + 4104);
F70::run($t1113);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 10448) & 0xFFFFFFFF;
}
}
