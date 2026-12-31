<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1223 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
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
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0;
$l8 = ($__bloodpdfEngineG0 - 592) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 4294967295;
do {
$t0 = __loadI64($l0 + 1512);
$t1 = !__ltu64($l2, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 1504);
$t3 = __loadI32((($t2 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4);
$l9 = $t3;
} while (false);
$t4 = F1224::run($l0, $l2, $l3);
$l10 = $t4;
$t5 = __loadF64($l4 + 144);
$l11 = $t5;
$t6 = __loadF64($l4 + 136);
$l12 = $t6;
$t7 = __loadF64($l4 + 128);
$l13 = $t7;
$t8 = __loadF64($l4 + 112);
$l3 = $t8;
$t9 = __loadF64($l4 + 120);
$l14 = $t9;
$l15 = ($l0 + 1360) & 0xFFFFFFFF;
F1225::run(($l8 + 88) & 0xFFFFFFFF, $l15, $l9);
$t10 = __loadI64($l8 + 104);
$l16 = $t10;
__storeI64($l8 + 584, $l16);
$t11 = __loadI64($l8 + 96);
$l17 = $t11;
__storeI64($l8 + 576, $l17);
$t12 = __loadI32($l8 + 92);
$l18 = $t12;
__storeI32($l8 + 572, $l18);
$t13 = __loadI32($l8 + 88);
$l19 = $t13;
__storeI32($l8 + 568, $l19);
do {
do {
do {
do {
$t14 = __loadI64($l0 + 264);
$t15 = !__ltu64($l10, $t14);
if ($t15) { break 1; }
do {
$t16 = __loadI32($l0 + 256);
$l20 = ($t16 + (__mul32($l10, 2936))) & 0xFFFFFFFF;
$t17 = __loadI328U($l20 + 2869);
$l21 = $t17;
$t18 = $l21;
if ($t18) { break 1; }
$l22 = 1;
$t19 = F1221::run(($l8 + 568) & 0xFFFFFFFF);
$t20 = (($t19 & 1) === 0);
if ($t20) { break 4; }
break 5;
} while (false);
F1226::run(($l8 + 64) & 0xFFFFFFFF, ($l8 + 568) & 0xFFFFFFFF, $l21, ($l20 + 2208) & 0xFFFFFFFF);
$t21 = __loadI64($l8 + 80);
$l16 = $t21;
$t22 = __loadI64($l8 + 72);
$l17 = $t22;
$t23 = __loadI32($l8 + 68);
$l18 = $t23;
$t24 = __loadI32($l8 + 64);
$l19 = $t24;
$t25 = __loadI64($l8 + 584);
$t26 = ($t25 > 0);
if ($t26) { break 2; }
break 3;
} while (false);
F41::run(1616281702, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F61::run(($l8 + 568) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 552, $l17);
__storeI32($l8 + 548, $l18);
__storeI32($l8 + 544, $l19);
__storeI64($l8 + 560, $l16);
$t27 = __loadI328U($l20 + 2871);
$t28 = __loadF64($l20 + 2672);
F1227::run(($l8 + 40) & 0xFFFFFFFF, ($l8 + 544) & 0xFFFFFFFF, $t27, $t28);
$t29 = __loadI64($l8 + 56);
$l23 = $t29;
__storeI64($l8 + 320, $l23);
$t30 = __loadI64($l8 + 48);
__storeI64($l8 + 312, $t30);
$t31 = __loadI64($l8 + 40);
__storeI64($l8 + 304, $t31);
do {
$t32 = ($l16 < 1);
if ($t32) { break 1; }
F61::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
F59::run(($l8 + 16) & 0xFFFFFFFF, ($l8 + 304) & 0xFFFFFFFF);
$l22 = 0;
$t33 = __loadI64($l8 + 32);
$l16 = $t33;
$t34 = __loadI64($l8 + 24);
$l17 = $t34;
$t35 = __loadI32($l8 + 20);
$l18 = $t35;
$t36 = __loadI32($l8 + 16);
$l19 = $t36;
$t37 = ($l23 < 1);
if ($t37) { break 1; }
F61::run(($l8 + 304) & 0xFFFFFFFF);
} while (false);
$l24 = ($l4 + 64) & 0xFFFFFFFF;
$l21 = ($l4 + 32) & 0xFFFFFFFF;
__storeI32($l8 + 524, $l18);
__storeI32($l8 + 520, $l19);
__storeI64($l8 + 536, $l16);
__storeI64($l8 + 528, $l17);
$t38 = __loadI328U((($l20 + 2851) & 0xFFFFFFFF));
$t39 = F1228::run($l15, $l2, $t38);
$l19 = $t39;
do {
do {
do {
do {
do {
$t40 = (((($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $l17) !== 0);
if ($t40) { break 1; }
$l18 = ((($l8 + 208) & 0xFFFFFFFF) + 64) & 0xFFFFFFFF;
$l9 = ((($l8 + 208) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
do {
$t41 = ($l16 < 1);
if ($t41) { break 1; }
F61::run(($l8 + 520) & 0xFFFFFFFF);
} while (false);
$t42 = F955::run($l19, $l20, 0.0, $l3, $l5, $l4, $l21);
$l3 = $t42;
$t43 = __loadI64($l4 + 24);
__storeI64($l9 + 24, $t43);
$t44 = __loadI64($l4 + 16);
__storeI64($l9 + 16, $t44);
$t45 = __loadI64($l4 + 8);
__storeI64($l9 + 8, $t45);
$t46 = __loadI64($l4);
__storeI64($l9, $t46);
$t47 = __loadI64($l21);
__storeI64($l18, $t47);
$t48 = __loadI64($l21 + 8);
__storeI64($l18 + 8, $t48);
$t49 = __loadI64($l21 + 16);
__storeI64($l18 + 16, $t49);
$t50 = __loadI64($l21 + 24);
__storeI64($l18 + 24, $t50);
$t51 = __loadI64($l24);
__storeI64($l8 + 208, $t51);
$t52 = __loadI64($l24 + 8);
__storeI64($l8 + 216, $t52);
$t53 = __loadI64($l24 + 16);
__storeI64($l8 + 224, $t53);
$t54 = __loadI64($l24 + 24);
__storeI64($l8 + 232, $t54);
$t55 = F1229::run($l0, ($l8 + 208) & 0xFFFFFFFF);
$l4 = $t55;
__storeI64($l8 + 424, 0);
__storeI64($l8 + 416, 0);
__storeI64($l8 + 448, 0);
__storeI64($l8 + 456, 0);
__storeI64($l8 + 464, 0);
__storeI32($l8 + 504, $l4);
__storeI32($l8 + 500, $l10);
__storeI32($l8 + 496, 0);
__storeI64($l8 + 472, -4167731427214848790);
__storeI32($l8 + 516, 0);
__storeI64($l8 + 508, 4294967295);
__storeF64($l8 + 440, $l11 + $l3);
__storeF64($l8 + 432, $l14);
__storeI64($l8 + 488, -4167731427214848790);
__storeI64($l8 + 480, 0);
F959::run($l0, ($l8 + 416) & 0xFFFFFFFF, $l2, $l6);
F960::run($l0, $l1, ($l8 + 416) & 0xFFFFFFFF);
break 2;
} while (false);
F1218::run(($l8 + 392) & 0xFFFFFFFF, $l0, $l1, $l10);
$t56 = __loadI32($l8 + 408);
$l18 = $t56;
do {
$t57 = __loadI328U($l8 + 412);
$t58 = $l22 & $t57;
if ($t58) { break 1; }
$t59 = F1219::run($l1, $l18, ($l8 + 520) & 0xFFFFFFFF);
$t60 = $t59 & 1;
if ($t60) { break 1; }
$t61 = ($l16 < 1);
if ($t61) { break 4; }
F61::run(($l8 + 520) & 0xFFFFFFFF);
break 4;
} while (false);
$t62 = __loadF64($l8 + 400);
$l25 = $t62;
$t63 = __loadF64($l8 + 392);
$l26 = $t63;
$t64 = F1222::run($l20);
$l27 = $t64;
$t65 = __loadI32($l20 + 2844);
__storeI32($l8 + 388, $t65);
$t66 = __loadI64($l0 + 1784);
__storeI64($l8 + 376, $t66);
$t67 = __loadI64($l0 + 1760);
__storeI64($l8 + 368, $t67);
$t68 = __loadI64($l0 + 1736);
__storeI64($l8 + 360, $t68);
$t69 = __loadI64($l0 + 1712);
__storeI64($l8 + 352, $t69);
$t70 = __loadI64($l0 + 1864);
__storeI64($l8 + 344, $t70);
$t71 = __loadI64($l0 + 1856);
__storeI64($l8 + 336, $t71);
$t72 = __loadI64($l0 + 1848);
__storeI64($l8 + 328, $t72);
$l15 = ($l0 + 1632) & 0xFFFFFFFF;
$t73 = __loadF64($l20 + 2632);
$l28 = $t73;
$t74 = __loadF64($l20 + 2648);
$t75 = __loadI328U($l20 + 2916);
$t76 = __loadI328U($l20 + 2870);
$t77 = F243::run($l1, $l15, $l18, ($l8 + 520) & 0xFFFFFFFF, $l28, ($l8 + 388) & 0xFFFFFFFF, $l13, $l12 + $l26, $t74, 0.0, 1, $t75, $t76);
$l22 = $t77;
do {
$t78 = ($l16 < 1);
if ($t78) { break 1; }
F61::run(($l8 + 520) & 0xFFFFFFFF);
} while (false);
$t79 = __loadI3216U($l20 + 2828);
$t80 = F1230::run($l1, $l18, $t79);
$l29 = $t80;
$t81 = __loadI328U($l20 + 2865);
$t82 = __loadF64($l20 + 2776);
$t83 = F1231::run($l1, $l18, $t81, $t82);
$l12 = $t83;
do {
do {
$t84 = $l29 & 1;
if ($t84) { break 1; }
$t85 = ($l12 == (0.0));
if ($t85) { break 2; }
} while (false);
F245::run($l15, $l22, $l29, $l12);
} while (false);
$l16 = $l22;
$t86 = F176::run($l15, $l16);
$l12 = $t86;
do {
$t87 = __loadI328U($l20 + 2870);
$l18 = $t87;
$t88 = F955::run($l19, $l20, ($l18) ? $l12 : $l25, $l3, $l5, $l4, $l21);
$l5 = $t88;
$t89 = (((int)(($l12 > ((($l18) ? $l5 : $l3) + (0.01))))) === 0);
if ($t89) { break 1; }
$t90 = __loadI328U($l20 + 2871);
$t91 = ($t90 === 1);
if ($t91) { break 1; }
F351::run($l15, ($l8 + 328) & 0xFFFFFFFF);
break 4;
} while (false);
do {
do {
$t92 = ($l18 === 0);
if ($t92) { break 1; }
$l13 = 0.0;
$t93 = __loadI328U($l20 + 2870);
$l3 = (($t93 === 1)) ? ($l3 - $l25) : (0.0);
do {
$l18 = $l27 & 255;
$t94 = ((1 << ($l18 & 31)) & 0xFFFFFFFF) & 25;
if ($t94) { break 1; }
do {
$t95 = ((1 << ($l18 & 31)) & 0xFFFFFFFF) & 36;
if ($t95) { break 1; }
$l13 = (($l5 > $l12)) ? ((($l5 - $l12) * (0.5)) + (0.0)) : (0.0);
break 2;
} while (false);
$l13 = (($l5 > $l12)) ? (($l5 - $l12) + (0.0)) : (0.0);
} while (false);
F362::run($l15, $l16, ($l25 + $l3) - $l26, ($l28 + $l13) - $l26);
break 2;
} while (false);
$l26 = $l13;
do {
do {
do {
$t96 = $l27 & 255;
if ($t96 === 0) { break 4; } elseif ($t96 === 1) { break 1; } elseif ($t96 === 2) { break 2; } elseif ($t96 === 3) { break 3; } elseif ($t96 === 4) { break 3; } elseif ($t96 === 5) { break 2; } elseif ($t96 === 6) { break 1; } else { break 4; }
} while (false);
$l26 = (($l3 > $l12)) ? ($l13 + (($l3 - $l12) * (0.5))) : $l13;
break 2;
} while (false);
$l26 = (($l3 > $l12)) ? ($l13 + ($l3 - $l12)) : $l13;
} while (false);
$t97 = ($l26 == $l13);
if ($t97) { break 1; }
F362::run($l15, $l16, $l26 - $l13, 0.0);
} while (false);
$t98 = __loadI64($l0 + 1512);
$t99 = !__ltu64($l9, $t98);
if ($t99) { break 2; }
$l18 = ((($l8 + 112) & 0xFFFFFFFF) + 64) & 0xFFFFFFFF;
$l29 = ((($l8 + 112) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$t100 = __loadI32($l0 + 1504);
$t101 = __loadI32((($t100 + (__mul32($l9, 28))) & 0xFFFFFFFF) + 20);
F225::run($l15, $l22, $t101);
do {
$t102 = (($l19 & ((int)(($l5 > $l25)))) !== 1);
if ($t102) { break 1; }
$t103 = __loadI328U($l20 + 2874);
$t104 = F1213::run($t103, $l5 - $l25);
$l3 = $t104;
$t105 = (((int)(($l3 > (0.0)))) === 0);
if ($t105) { break 1; }
F362::run($l15, $l16, 0.0, $l3);
} while (false);
$t106 = __loadI64($l4 + 24);
__storeI64($l29 + 24, $t106);
$t107 = __loadI64($l4 + 16);
__storeI64($l29 + 16, $t107);
$t108 = __loadI64($l4 + 8);
__storeI64($l29 + 8, $t108);
$t109 = __loadI64($l4);
__storeI64($l29, $t109);
$t110 = __loadI64($l21);
__storeI64($l18, $t110);
$t111 = __loadI64($l21 + 8);
__storeI64($l18 + 8, $t111);
$t112 = __loadI64($l21 + 16);
__storeI64($l18 + 16, $t112);
$t113 = __loadI64($l21 + 24);
__storeI64($l18 + 24, $t113);
$t114 = __loadI64($l24);
__storeI64($l8 + 112, $t114);
$t115 = __loadI64($l24 + 8);
__storeI64($l8 + 120, $t115);
$t116 = __loadI64($l24 + 16);
__storeI64($l8 + 128, $t116);
$t117 = __loadI64($l24 + 24);
__storeI64($l8 + 136, $t117);
$t118 = F1229::run($l0, ($l8 + 112) & 0xFFFFFFFF);
$l4 = $t118;
__storeI64($l8 + 424, 0);
__storeI64($l8 + 416, 0);
__storeI64($l8 + 448, 0);
__storeI64($l8 + 456, 0);
__storeI64($l8 + 464, 0);
__storeI32($l8 + 508, 4294967295);
__storeI32($l8 + 504, $l4);
__storeI32($l8 + 500, $l10);
__storeI32($l8 + 496, 0);
__storeI64($l8 + 472, -4167731427214848790);
__storeI32($l8 + 516, 1);
__storeI32($l8 + 512, $l22);
__storeF64($l8 + 440, $l11 + $l5);
__storeF64($l8 + 432, $l14);
__storeI64($l8 + 488, -4167731427214848790);
__storeI64($l8 + 480, 0);
F959::run($l0, ($l8 + 416) & 0xFFFFFFFF, $l2, $l6);
F960::run($l0, $l1, ($l8 + 416) & 0xFFFFFFFF);
} while (false);
$t119 = __loadI32($l7);
$l0 = $t119;
do {
$t120 = __loadI64($l7 + 8);
$l16 = $t120;
$t121 = __loadI64($l7 + 16);
$l17 = $t121;
$t122 = __ltu64($l16, $l17);
if ($t122) { break 1; }
F68::run($l8, $l0, $l16, $l17, 104, 4050545753);
$t123 = __loadI32($l8);
$l0 = $t123;
$t124 = __loadI64($l8 + 8);
$l17 = $t124;
__storeI64($l7, 0);
__storeI64($l7 + 16, $l17);
__storeI32($l7, $l0);
} while (false);
__copy($__bloodpdfEngineM, ($l0 + (__mul32((($l16 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l8 + 416) & 0xFFFFFFFF, 104);
__storeI64($l7 + 8, __add64($l16, 1));
$l0 = 1;
break 3;
} while (false);
F41::run(1616281702, 310);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l8 + 592) & 0xFFFFFFFF;
return $l0;
}
}
