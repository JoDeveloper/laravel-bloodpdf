<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2091 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l7 = ($__bloodpdfEngineG0 - 896) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 4294967295;
do {
$t0 = __loadI64($l0 + 1624);
$l9 = $l2;
$t1 = !__ltu64($l9, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 1616);
$t3 = __loadI32((((($t2 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l8 = $t3;
} while (false);
$l10 = ($l0 + 1472) & 0xFFFFFFFF;
$l11 = 0;
do {
$t4 = __loadI64($l0 + 1424);
$t5 = !__ltu64($l9, $t4);
if ($t5) { break 1; }
$t6 = __loadI32($l0 + 1416);
$t7 = __loadI32((($t6 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t7;
} while (false);
$t8 = __loadF64($l3 + 144);
$l12 = $t8;
$t9 = __loadF64($l3 + 136);
$l13 = $t9;
$t10 = __loadF64($l3 + 128);
$l14 = $t10;
$t11 = __loadF64($l3 + 112);
$l15 = $t11;
$t12 = __loadF64($l3 + 120);
$l16 = $t12;
F474::run(($l7 + 72) & 0xFFFFFFFF, $l10, $l8);
$t13 = __loadI64($l7 + 88);
$l9 = $t13;
__storeI64($l7 + 888, $l9);
$t14 = __loadI64($l7 + 80);
$l17 = $t14;
__storeI64($l7 + 880, $l17);
$t15 = __loadI32($l7 + 76);
$l18 = $t15;
__storeI32($l7 + 876, $l18);
$t16 = __loadI32($l7 + 72);
$l19 = $t16;
__storeI32($l7 + 872, $l19);
do {
do {
do {
do {
$t17 = __loadI64($l0 + 264);
$t18 = !__ltu64($l11, $t17);
if ($t18) { break 1; }
do {
$t19 = __loadI32($l0 + 256);
$l10 = ($t19 + (__mul32($l11, 3128))) & 0xFFFFFFFF;
$t20 = __loadI328U($l10 + 3053);
$l20 = $t20;
$t21 = $l20;
if ($t21) { break 1; }
$l21 = 1;
$t22 = F1585::run(($l7 + 872) & 0xFFFFFFFF);
$t23 = (($t22 & 1) === 0);
if ($t23) { break 4; }
break 5;
} while (false);
F1235::run(($l7 + 48) & 0xFFFFFFFF, ($l7 + 872) & 0xFFFFFFFF, $l20, ($l10 + 2312) & 0xFFFFFFFF);
$t24 = __loadI64($l7 + 64);
$l9 = $t24;
$t25 = __loadI64($l7 + 56);
$l17 = $t25;
$t26 = __loadI32($l7 + 52);
$l18 = $t26;
$t27 = __loadI32($l7 + 48);
$l19 = $t27;
$t28 = __loadI64($l7 + 888);
$t29 = ($t28 > 0);
if ($t29) { break 2; }
break 3;
} while (false);
F48::run(1616281702, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l7 + 872) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 864, $l9);
__storeI64($l7 + 856, $l17);
__storeI32($l7 + 852, $l18);
__storeI32($l7 + 848, $l19);
$t30 = __loadI328U($l10 + 3055);
$t31 = __loadF64($l10 + 2848);
F1323::run(($l7 + 24) & 0xFFFFFFFF, ($l7 + 848) & 0xFFFFFFFF, $t30, $t31);
$t32 = __loadI64($l7 + 40);
$l22 = $t32;
__storeI64($l7 + 520, $l22);
$t33 = __loadI64($l7 + 32);
__storeI64($l7 + 512, $t33);
$t34 = __loadI64($l7 + 24);
__storeI64($l7 + 504, $t34);
do {
$t35 = __loadI64($l7 + 864);
$t36 = ($t35 < 1);
if ($t36) { break 1; }
F64::run(($l7 + 848) & 0xFFFFFFFF);
$t37 = __loadI64($l7 + 520);
$l22 = $t37;
} while (false);
F65::run($l7, ($l7 + 504) & 0xFFFFFFFF);
$l21 = 0;
$t38 = __loadI64($l7 + 16);
$l9 = $t38;
$t39 = __loadI64($l7 + 8);
$l17 = $t39;
$t40 = __loadI32($l7 + 4);
$l18 = $t40;
$t41 = __loadI32($l7);
$l19 = $t41;
$t42 = ($l22 < 1);
if ($t42) { break 1; }
F64::run(($l7 + 504) & 0xFFFFFFFF);
} while (false);
$l23 = ($l3 + 64) & 0xFFFFFFFF;
$l20 = ($l3 + 32) & 0xFFFFFFFF;
__storeI32($l7 + 828, $l18);
__storeI32($l7 + 824, $l19);
__storeI64($l7 + 840, $l9);
__storeI64($l7 + 832, $l17);
$t43 = __loadI328U((($l10 + 3035) & 0xFFFFFFFF));
$l19 = $t43;
do {
do {
do {
do {
do {
$t44 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l17) !== 0);
if ($t44) { break 1; }
$l18 = ((($l7 + 408) & 0xFFFFFFFF) + 64) & 0xFFFFFFFF;
$l8 = ((($l7 + 408) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
do {
$t45 = ($l9 < 1);
if ($t45) { break 1; }
F64::run(($l7 + 824) & 0xFFFFFFFF);
} while (false);
$t46 = F902::run((int)((($l19 & 255) === 14)), $l10, 0.0, $l15, $l4, $l3, $l20);
$l15 = $t46;
$t47 = __loadI64($l3 + 24);
__storeI64($l8 + 24, $t47);
$t48 = __loadI64($l3 + 16);
__storeI64($l8 + 16, $t48);
$t49 = __loadI64($l3 + 8);
__storeI64($l8 + 8, $t49);
$t50 = __loadI64($l3);
__storeI64($l8, $t50);
$t51 = __loadI64($l20);
__storeI64($l18, $t51);
$t52 = __loadI64($l20 + 8);
__storeI64($l18 + 8, $t52);
$t53 = __loadI64($l20 + 16);
__storeI64($l18 + 16, $t53);
$t54 = __loadI64($l20 + 24);
__storeI64($l18 + 24, $t54);
$t55 = __loadI64($l23);
__storeI64($l7 + 408, $t55);
$t56 = __loadI64($l23 + 8);
__storeI64($l7 + 416, $t56);
$t57 = __loadI64($l23 + 16);
__storeI64($l7 + 424, $t57);
$t58 = __loadI64($l23 + 24);
__storeI64($l7 + 432, $t58);
$t59 = F1118::run($l0, ($l7 + 408) & 0xFFFFFFFF);
$l3 = $t59;
__storeI64($l7 + 384, 0);
__storeI64($l7 + 376, 0);
__storeF64($l7 + 400, $l12 + $l15);
__storeF64($l7 + 392, $l16);
__storeI64($l7 + 224, 0);
__storeI64($l7 + 232, 0);
__storeI64($l7 + 240, 0);
F145::run(($l7 + 720) & 0xFFFFFFFF, 0, ($l7 + 376) & 0xFFFFFFFF, $l11, $l3, 0, 0, ($l7 + 224) & 0xFFFFFFFF);
$l3 = ($l7 + 720) & 0xFFFFFFFF;
break 2;
} while (false);
F1767::run(($l7 + 696) & 0xFFFFFFFF, $l0, $l1, $l11);
$t60 = __loadI32($l7 + 712);
$l18 = $t60;
do {
$t61 = __loadI328U($l7 + 716);
$t62 = $l21 & $t61;
if ($t62) { break 1; }
$t63 = F1340::run($l1, $l18, ($l7 + 824) & 0xFFFFFFFF);
$t64 = $t63 & 1;
if ($t64) { break 1; }
$t65 = ($l9 < 1);
if ($t65) { break 4; }
F64::run(($l7 + 824) & 0xFFFFFFFF);
break 4;
} while (false);
$t66 = __loadF64($l7 + 704);
$l24 = $t66;
$t67 = __loadF64($l7 + 696);
$l25 = $t67;
$t68 = F1768::run($l10);
$l26 = $t68;
$t69 = __loadI32($l10 + 3028);
__storeI32($l7 + 692, $t69);
$t70 = __loadI64($l0 + 1904);
__storeI64($l7 + 680, $t70);
$t71 = __loadI64($l0 + 1880);
__storeI64($l7 + 672, $t71);
$t72 = __loadI64($l0 + 1856);
__storeI64($l7 + 664, $t72);
$t73 = __loadI64($l0 + 1832);
__storeI64($l7 + 656, $t73);
$t74 = __loadI64($l0 + 1984);
__storeI64($l7 + 648, $t74);
$t75 = __loadI64($l0 + 1976);
__storeI64($l7 + 640, $t75);
$t76 = __loadI64($l0 + 1968);
__storeI64($l7 + 632, $t76);
$l21 = ($l0 + 1752) & 0xFFFFFFFF;
$t77 = __loadF64($l10 + 2808);
$l27 = $t77;
$t78 = __loadF64($l10 + 2824);
$t79 = __loadI328U($l10 + 3102);
$t80 = __loadI328U($l10 + 3103);
$t81 = __loadI328U($l10 + 3054);
$t82 = F127::run($l1, $l21, $l18, ($l7 + 824) & 0xFFFFFFFF, $l27, ($l7 + 692) & 0xFFFFFFFF, $l14, $l13 + $l25, $t78, 0.0, 1, $t79, $t80, $t81);
$l28 = $t82;
do {
$t83 = ($l9 < 1);
if ($t83) { break 1; }
F64::run(($l7 + 824) & 0xFFFFFFFF);
} while (false);
$t84 = __loadI3216U($l10 + 3012);
$t85 = F1236::run($l1, $l18, $t84);
$l29 = $t85;
$t86 = __loadI328U($l10 + 3049);
$t87 = __loadF64($l10 + 2952);
$t88 = F1319::run($l1, $l18, $t86, $t87);
$l13 = $t88;
do {
do {
$t89 = $l29 & 1;
if ($t89) { break 1; }
$t90 = ($l13 == (0.0));
if ($t90) { break 2; }
} while (false);
F128::run($l21, $l28, $l29, $l13);
} while (false);
$l9 = $l28;
$t91 = F131::run($l21, $l9);
$l13 = $t91;
do {
$t92 = __loadI328U($l10 + 3054);
$l18 = $t92;
$t93 = F902::run((int)((($l19 & 255) === 14)), $l10, ($l18) ? $l13 : $l24, $l15, $l4, $l3, $l20);
$l4 = $t93;
$t94 = (((int)(($l13 > ((($l18) ? $l4 : $l15) + (0.01))))) === 0);
if ($t94) { break 1; }
$t95 = __loadI328U($l10 + 3055);
$t96 = ($t95 === 1);
if ($t96) { break 1; }
F460::run($l21, ($l7 + 632) & 0xFFFFFFFF);
break 4;
} while (false);
do {
do {
$t97 = ($l18 === 0);
if ($t97) { break 1; }
$t98 = __loadI328U($l10 + 3054);
$t99 = F1248::run(0.0, $l4, $l13, $l26);
F630::run($l21, $l9, ($l24 + ((($t98 === 1)) ? ($l15 - $l24) : (0.0))) - $l25, ($l27 + $t99) - $l25);
break 2;
} while (false);
$t100 = (($l26 & 255) === 0);
if ($t100) { break 1; }
$t101 = F1260::run($l14, $l15, $l13, $l26);
$l15 = $t101;
$t102 = ($l15 == $l14);
if ($t102) { break 1; }
F630::run($l21, $l9, $l15 - $l14, 0.0);
} while (false);
$t103 = __loadI64($l0 + 1624);
$t104 = !__ltu64($l8, $t103);
if ($t104) { break 2; }
$l18 = ((($l7 + 280) & 0xFFFFFFFF) + 64) & 0xFFFFFFFF;
$l29 = ((($l7 + 280) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$t105 = __loadI32($l0 + 1616);
$t106 = __loadI32((((($t105 + (__mul32($l8, 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F106::run($l21, $l28, $t106);
do {
$t107 = (($l19 & 255) !== 14);
if ($t107) { break 1; }
$t108 = (((int)(($l4 > $l24))) === 0);
if ($t108) { break 1; }
$l15 = $l4 - $l24;
do {
do {
$t109 = __loadI328U($l10 + 3058);
$t110 = ($t109 + 4294967293) & 0xFFFFFFFF;
if ($t110 === 0) { break 1; } elseif ($t110 === 1) { break 2; } else { break 3; }
} while (false);
$l15 = $l15 * (0.5);
} while (false);
$t111 = (((int)(($l15 > (0.0)))) === 0);
if ($t111) { break 1; }
F630::run($l21, $l9, 0.0, $l15);
} while (false);
$t112 = __loadI64($l3 + 24);
__storeI64($l29 + 24, $t112);
$t113 = __loadI64($l3 + 16);
__storeI64($l29 + 16, $t113);
$t114 = __loadI64($l3 + 8);
__storeI64($l29 + 8, $t114);
$t115 = __loadI64($l3);
__storeI64($l29, $t115);
$t116 = __loadI64($l20);
__storeI64($l18, $t116);
$t117 = __loadI64($l20 + 8);
__storeI64($l18 + 8, $t117);
$t118 = __loadI64($l20 + 16);
__storeI64($l18 + 16, $t118);
$t119 = __loadI64($l20 + 24);
__storeI64($l18 + 24, $t119);
$t120 = __loadI64($l23);
__storeI64($l7 + 280, $t120);
$t121 = __loadI64($l23 + 8);
__storeI64($l7 + 288, $t121);
$t122 = __loadI64($l23 + 16);
__storeI64($l7 + 296, $t122);
$t123 = __loadI64($l23 + 24);
__storeI64($l7 + 304, $t123);
$t124 = F1118::run($l0, ($l7 + 280) & 0xFFFFFFFF);
$l3 = $t124;
__storeI64($l7 + 256, 0);
__storeI64($l7 + 248, 0);
__storeF64($l7 + 272, $l12 + $l4);
__storeF64($l7 + 264, $l16);
__storeI64($l7 + 200, 0);
__storeI64($l7 + 208, 0);
__storeI64($l7 + 216, 0);
F145::run(($l7 + 528) & 0xFFFFFFFF, 0, ($l7 + 248) & 0xFFFFFFFF, $l11, $l3, $l28, 1, ($l7 + 200) & 0xFFFFFFFF);
$l3 = ($l7 + 528) & 0xFFFFFFFF;
} while (false);
F815::run($l0, $l3, $l2, $l5);
F908::run($l0, $l1, $l3);
__copy($__bloodpdfEngineM, ($l7 + 96) & 0xFFFFFFFF, $l3, 104);
F114::run($l6, ($l7 + 96) & 0xFFFFFFFF);
$l0 = 1;
break 3;
} while (false);
F48::run(1616281702, 312);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l7 + 896) & 0xFFFFFFFF;
return $l0;
}
}
