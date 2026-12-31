<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1497 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 944) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
do {
do {
do {
$t0 = (($l4 & 255) + 4294967294) & 0xFFFFFFFF;
if ($t0 === 0) { break 2; } elseif ($t0 === 1) { break 1; } else { break 3; }
} while (false);
$l4 = ((($l9 + 224) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$t1 = __loadI64($l8 + 16);
__storeI64($l4 + 16, $t1);
$t2 = __loadI64($l8);
__storeI64($l4, $t2);
$t3 = __loadI64($l8 + 8);
__storeI64($l4 + 8, $t3);
__storeI328($l9 + 224, 0);
$t4 = __loadF64($l2 + 440);
$t5 = __loadF64($l2 + 448);
$t6 = __loadI328U($l2 + 637);
$t7 = __loadF64($l2 + 552);
$l10 = (($t6) ? ($t4 + $t5) : (0.0)) + $t7;
do {
do {
$t8 = __loadI64($l9 + 280);
$l11 = $t8;
$t9 = ($l11 > 0);
if ($t9) { break 1; }
$t10 = ($l11 !== -5764607523034234880);
if ($t10) { break 2; }
} while (false);
F179::run($l4);
} while (false);
__storeI32($l9 + 344, $l3);
__storeI64($l9 + 292, 0);
__storeI32($l9 + 288, 309776);
__storeI64($l9 + 300, 0);
__storeI32($l9 + 308, 0);
__storeI3216($l9 + 356, 256);
__storeF64($l9 + 320, $l10);
__storeI64($l9 + 348, 0);
__storeI64($l9 + 328, 0);
__storeI64($l9 + 336, 0);
$t11 = __loadF64($l2 + 128);
__storeF64($l9 + 312, $t11);
$t12 = __loadI32($l0 + 2928);
$l2 = $t12;
do {
$t13 = __loadI64($l0 + 2936);
$l11 = $t13;
$t14 = __loadI64($l0 + 2944);
$l12 = $t14;
$t15 = __ltu64($l11, $l12);
if ($t15) { break 1; }
F68::run(($l9 + 56) & 0xFFFFFFFF, $l2, $l11, $l12, 136, 2890712165);
$t16 = __loadI32($l9 + 56);
$l2 = $t16;
$t17 = __loadI64($l9 + 64);
$l12 = $t17;
__storeI64($l0 + 2928, 0);
__storeI64($l0 + 2944, $l12);
__storeI32($l0 + 2928, $l2);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + (__mul32((($l11 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l9 + 224) & 0xFFFFFFFF, 136);
__storeI64($l0 + 2936, __add64($l11, 1));
break 3;
} while (false);
$l4 = ((($l9 + 88) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$t18 = __loadI64($l8 + 16);
__storeI64($l4 + 16, $t18);
$t19 = __loadI64($l8);
__storeI64($l4, $t19);
$t20 = __loadI64($l8 + 8);
__storeI64($l4 + 8, $t20);
__storeI328($l9 + 88, 0);
$t21 = __loadF64($l2 + 440);
$t22 = __loadF64($l2 + 448);
$t23 = __loadI328U($l2 + 637);
$t24 = __loadF64($l2 + 552);
$l10 = (($t23) ? ($t21 + $t22) : (0.0)) + $t24;
do {
do {
$t25 = __loadI64($l9 + 144);
$l11 = $t25;
$t26 = ($l11 > 0);
if ($t26) { break 1; }
$t27 = ($l11 !== -5764607523034234880);
if ($t27) { break 2; }
} while (false);
F179::run($l4);
} while (false);
__storeI32($l9 + 208, $l3);
__storeI64($l9 + 156, 0);
__storeI32($l9 + 152, 309776);
__storeI64($l9 + 164, 0);
__storeI32($l9 + 172, 0);
__storeI3216($l9 + 220, 256);
__storeF64($l9 + 184, $l10);
__storeI64($l9 + 212, 0);
__storeI64($l9 + 192, 0);
__storeI64($l9 + 200, 0);
$t28 = __loadF64($l2 + 128);
__storeF64($l9 + 176, $t28);
$t29 = __loadI32($l0 + 2904);
$l2 = $t29;
do {
$t30 = __loadI64($l0 + 2912);
$l11 = $t30;
$t31 = __loadI64($l0 + 2920);
$l12 = $t31;
$t32 = __ltu64($l11, $l12);
if ($t32) { break 1; }
F68::run(($l9 + 72) & 0xFFFFFFFF, $l2, $l11, $l12, 136, 2890712165);
$t33 = __loadI32($l9 + 72);
$l2 = $t33;
$t34 = __loadI64($l9 + 80);
$l12 = $t34;
__storeI64($l0 + 2904, 0);
__storeI64($l0 + 2920, $l12);
__storeI32($l0 + 2904, $l2);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + (__mul32((($l11 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l9 + 88) & 0xFFFFFFFF, 136);
__storeI64($l0 + 2912, __add64($l11, 1));
break 2;
} while (false);
$l13 = 0;
do {
$t35 = __loadI64($l0 + 1344);
$t36 = !__ltu64($l3, $t35);
if ($t36) { break 1; }
$t37 = __loadI32($l0 + 1336);
$t38 = __loadI32((($t37 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t38;
} while (false);
do {
do {
do {
do {
do {
$t39 = __loadI64($l0 + 264);
$t40 = !__ltu64($l13, $t39);
if ($t40) { break 1; }
do {
$t41 = __loadI32($l0 + 256);
$l4 = ($t41 + (__mul32($l13, 2936))) & 0xFFFFFFFF;
$t42 = __loadI64((($l4 + 2488) & 0xFFFFFFFF));
$l11 = $t42;
$t43 = __loadI64((($l4 + 2480) & 0xFFFFFFFF));
$t44 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t43) === 0);
if ($t44) { break 1; }
$t45 = __loadI328U($l0 + 3295);
$t46 = $t45;
if ($t46) { break 1; }
$t47 = F1382::run($l0, $l1, $l3, $l13, $l8);
$l3 = $t47;
__storeI64($l9 + 552, 0);
__storeI64($l9 + 560, 0);
__storeI64($l9 + 568, 0);
__storeI64($l9 + 576, 0);
__storeI64($l9 + 584, 0);
__storeI64($l9 + 632, 0);
__storeI64($l9 + 624, -4294967296);
__storeI32($l9 + 616, 0);
__storeI64($l9 + 592, -4167731427214848790);
$t48 = __loadI32($l0 + 304);
__storeI32($l9 + 620, $t48);
$t49 = __loadF64($l2 + 128);
__storeF64($l9 + 536, $t49);
$t50 = __loadF64($l2 + 440);
$t51 = __loadF64($l2 + 448);
$t52 = __loadI328U($l2 + 637);
$t53 = __loadF64($l2 + 552);
__storeF64($l9 + 544, (($t52) ? ($t50 + $t51) : (0.0)) + $t53);
__storeI64($l9 + 608, -4167731427214848790);
__storeI64($l9 + 600, 0);
$l4 = ($l0 + 2808) & 0xFFFFFFFF;
$t54 = F254::run(($l9 + 536) & 0xFFFFFFFF, $l4);
$l11 = $t54;
$t55 = __loadI64($l0 + 2816);
$l12 = $t55;
$t56 = !__ltu64($l11, $l12);
if ($t56) { break 3; }
$t57 = __loadI32($l0 + 2808);
$l8 = $t57;
do {
$t58 = __loadI64($l0 + 2824);
$t59 = ($t58 !== 0);
if ($t59) { break 1; }
__storeI64($l9 + 664, 0);
__storeI64($l9 + 680, 0);
__storeI64($l9 + 672, $l12);
__storeI32($l9 + 664, $l8);
F255::run(($l9 + 664) & 0xFFFFFFFF, $l12, $l12, 2890712165);
$t60 = __loadI32($l9 + 664);
$l8 = $t60;
__storeI32($l4, $l8);
$t61 = __loadI64($l9 + 672);
__storeI64($l4 + 8, $t61);
$t62 = __loadI64($l9 + 680);
__storeI64($l4 + 16, $t62);
} while (false);
__storeI32((($l8 + (__mul32((($l11 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF) + 664, $l3);
$t63 = __loadI32($l2 + 264);
$l0 = $t63;
do {
$t64 = __loadI64($l2 + 272);
$l11 = $t64;
$t65 = __loadI64($l2 + 280);
$l12 = $t65;
$t66 = __ltu64($l11, $l12);
if ($t66) { break 1; }
F68::run(($l9 + 40) & 0xFFFFFFFF, $l0, $l11, $l12, 104, 2890712165);
$t67 = __loadI32($l9 + 40);
$l0 = $t67;
$t68 = __loadI64($l9 + 48);
$l12 = $t68;
__storeI64($l2 + 264, 0);
__storeI64($l2 + 280, $l12);
__storeI32($l2 + 264, $l0);
} while (false);
__copy($__bloodpdfEngineM, ($l0 + (__mul32((($l11 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l9 + 536) & 0xFFFFFFFF, 104);
__storeI64($l2 + 272, __add64($l11, 1));
break 7;
} while (false);
do {
$t69 = __loadI328U($l4 + 2928);
$t70 = ($t69 !== 1);
if ($t70) { break 1; }
$t71 = __loadI328U($l0 + 3294);
$t72 = $t71;
if ($t72) { break 1; }
$l4 = 1;
do {
$t73 = __loadI32($l2 + 288);
$t74 = __loadI64($l2 + 296);
$l11 = $t74;
$t75 = F1431::run((($l11 === 0)) ? 437376 : $t73, $l11);
$t76 = (($t75 & 1) === 0);
if ($t76) { break 1; }
$t77 = __loadF64($l2 + 160);
F1381::run($l0, $l1, ($l2 + 288) & 0xFFFFFFFF, $l3, $l13, $l7, $t77, $l8, ($l2 + 649) & 0xFFFFFFFF);
break 9;
} while (false);
$t78 = F1928::run($l0, $l1, $l3, $l13, $l7, $l8);
$l8 = $t78;
__storeI64($l9 + 448, 0);
__storeI64($l9 + 456, 0);
__storeI64($l9 + 464, 0);
__storeI64($l9 + 472, 0);
__storeI64($l9 + 480, 0);
__storeI64($l9 + 528, 0);
__storeI64($l9 + 520, -4294967296);
__storeI32($l9 + 512, 0);
__storeI64($l9 + 488, -4167731427214848790);
$t79 = __loadI32($l0 + 304);
__storeI32($l9 + 516, $t79);
$t80 = __loadF64($l2 + 128);
__storeF64($l9 + 432, $t80);
$t81 = __loadF64($l2 + 440);
$t82 = __loadF64($l2 + 448);
$t83 = __loadI328U($l2 + 637);
$t84 = __loadF64($l2 + 552);
__storeF64($l9 + 440, (($t83) ? ($t81 + $t82) : (0.0)) + $t84);
__storeI64($l9 + 504, -4167731427214848790);
__storeI64($l9 + 496, 0);
$l4 = ($l0 + 2808) & 0xFFFFFFFF;
$t85 = F254::run(($l9 + 432) & 0xFFFFFFFF, $l4);
$l11 = $t85;
F68::run(($l9 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, 2890712165);
$t86 = __loadI64($l9 + 32);
$l12 = $t86;
$t87 = __loadI32($l9 + 24);
$l3 = $t87;
__storeI32($l3, $l8);
$t88 = __loadI64($l0 + 2816);
$l14 = $t88;
$t89 = !__ltu64($l11, $l14);
if ($t89) { break 4; }
$t90 = __loadI32($l0 + 2808);
$l8 = $t90;
do {
$t91 = __loadI64($l0 + 2824);
$t92 = ($t91 !== 0);
if ($t92) { break 1; }
__storeI64($l9 + 640, 0);
__storeI64($l9 + 656, 0);
__storeI64($l9 + 648, $l14);
__storeI32($l9 + 640, $l8);
F255::run(($l9 + 640) & 0xFFFFFFFF, $l14, $l14, 2890712165);
$t93 = __loadI32($l9 + 640);
$l8 = $t93;
__storeI32($l4, $l8);
$t94 = __loadI64($l9 + 648);
__storeI64($l4 + 8, $t94);
$t95 = __loadI64($l9 + 656);
__storeI64($l4 + 16, $t95);
} while (false);
do {
$l0 = ($l8 + (__mul32((($l11 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
$t96 = __loadI64($l0 + 544);
$t97 = ($t96 === 0);
if ($t97) { break 1; }
$t98 = __loadI6432U($l0 + 528);
F70::run($t98);
} while (false);
__storeI64($l0 + 544, $l12);
__storeI64($l0 + 536, 1);
__storeI32($l0 + 532, 0);
__storeI32($l0 + 528, $l3);
$t99 = __loadI32($l2 + 264);
$l0 = $t99;
do {
$t100 = __loadI64($l2 + 272);
$l11 = $t100;
$t101 = __loadI64($l2 + 280);
$l12 = $t101;
$t102 = __ltu64($l11, $l12);
if ($t102) { break 1; }
F68::run(($l9 + 8) & 0xFFFFFFFF, $l0, $l11, $l12, 104, 2890712165);
$t103 = __loadI32($l9 + 8);
$l0 = $t103;
$t104 = __loadI64($l9 + 16);
$l12 = $t104;
__storeI64($l2 + 264, 0);
__storeI64($l2 + 280, $l12);
__storeI32($l2 + 264, $l0);
} while (false);
__copy($__bloodpdfEngineM, ($l0 + (__mul32((($l11 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l9 + 432) & 0xFFFFFFFF, 104);
__storeI64($l2 + 272, __add64($l11, 1));
break 7;
} while (false);
do {
$t105 = $l5 & 255;
if ($t105) { break 1; }
$l4 = 0;
break 8;
} while (false);
$l4 = ($l2 + 288) & 0xFFFFFFFF;
do {
$t106 = __loadI32($l2 + 288);
$t107 = __loadI64($l2 + 296);
$l11 = $t107;
$t108 = F1431::run((($l11 === 0)) ? 437376 : $t106, $l11);
$t109 = (($t108 & 1) === 0);
if ($t109) { break 1; }
$t110 = __loadI64($l0 + 264);
$t111 = !__ltu64($l7, $t110);
if ($t111) { break 5; }
$t112 = __loadI32($l0 + 256);
$l2 = ($t112 + (__mul32($l7, 2936))) & 0xFFFFFFFF;
$t113 = __loadI32($l2 + 1848);
$t114 = __loadI64((($l2 + 1856) & 0xFFFFFFFF));
$t115 = __loadI3216U($l2 + 2828);
$t116 = __loadI328U($l2 + 2865);
$t117 = F158::run($l1, $t113, $t114, $t115, $t116, 100.0);
$l7 = $t117;
$l0 = ($l9 + 704) & 0xFFFFFFFF;
$t118 = __loadI64($l8 + 16);
__storeI64($l0 + 16, $t118);
$t119 = __loadI64($l8 + 8);
__storeI64($l0 + 8, $t119);
$t120 = __loadI64($l8);
__storeI64($l0, $t120);
do {
do {
$t121 = __loadI64($l9 + 720);
$l11 = $t121;
$t122 = ($l11 > 0);
if ($t122) { break 1; }
$t123 = ($l11 !== -5764607523034234880);
if ($t123) { break 2; }
} while (false);
F179::run($l0);
} while (false);
__storeI328($l9 + 701, $l6);
__storeI328($l9 + 700, $l5);
__storeI32($l9 + 696, $l3);
__storeI328($l9 + 688, 9);
F1124::run(($l9 + 360) & 0xFFFFFFFF, $l2);
F1141::run($l4, ($l9 + 688) & 0xFFFFFFFF, ($l9 + 360) & 0xFFFFFFFF, $l7, 0.0, 0.0, 0.0, 0.0, $l8);
break 7;
} while (false);
F1432::run($l4);
$t124 = __loadI64($l0 + 264);
$t125 = !__ltu64($l7, $t124);
if ($t125) { break 5; }
$t126 = __loadI32($l0 + 256);
$t127 = __loadI328U((($t126 + (__mul32($l7, 2936))) & 0xFFFFFFFF) + 2917);
$l4 = $t127;
$t128 = __loadF64($l2 + 128);
$l15 = $t128;
$t129 = __loadF64($l2 + 552);
$l16 = $t129;
$t130 = __loadI328U($l2 + 637);
$l7 = $t130;
$t131 = __loadF64($l2 + 448);
$l17 = $t131;
$t132 = __loadF64($l2 + 440);
$l18 = $t132;
$t133 = __loadI328U($l2 + 192);
$l13 = $t133;
$t134 = __loadF64($l2 + 160);
$l10 = $t134;
$t135 = __loadF64($l2 + 152);
$l19 = $t135;
__fill($__bloodpdfEngineM, ($l9 + 792) & 0xFFFFFFFF, 0, 152);
F1745::run(($l9 + 792) & 0xFFFFFFFF, $l0, $l1, $l3, $l10, $l19, $l8);
__copy($__bloodpdfEngineM, ($l9 + 688) & 0xFFFFFFFF, ($l9 + 792) & 0xFFFFFFFF, 104);
__fill($__bloodpdfEngineM, ($l9 + 792) & 0xFFFFFFFF, 0, 104);
F964::run($l0, ($l9 + 688) & 0xFFFFFFFF, ($l9 + 896) & 0xFFFFFFFF, $l5, $l6, $l15, $l10, ($l13) ? $l19 : (-1.0), $l4, $l16 + (($l7) ? ($l18 + $l17) : (0.0)), ($l2 + 312) & 0xFFFFFFFF, ($l2 + 264) & 0xFFFFFFFF);
break 6;
} while (false);
F41::run(1445356082, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1445356082, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1445356082, 232);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1445356082, 258);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1445356082, 322);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l9 + 944) & 0xFFFFFFFF;
return $l4;
}
}
