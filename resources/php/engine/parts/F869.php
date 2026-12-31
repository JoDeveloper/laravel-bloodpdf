<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F869 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l4 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = ($l3 >= 128);
if ($t0) { break 1; }
$t1 = __loadF64($l1 + 8);
$l5 = $t1;
F870::run($l0, $l1, $l2, $l5);
do {
$t2 = __loadI32($l1 + 92);
$l6 = $t2;
$t3 = ($l6 === 4294967295);
if ($t3) { break 1; }
$t4 = __loadI64($l0 + 4736);
$l7 = $l6;
$t5 = !__ltu64($l7, $t4);
if ($t5) { break 1; }
F871::run($l0, $l1, $l2, $l5);
do {
do {
do {
do {
do {
do {
do {
do {
$t6 = __loadI64($l0 + 4760);
$l8 = $l2;
$t7 = !__ltu64($l8, $t6);
if ($t7) { break 1; }
$t8 = __loadI64($l0 + 4736);
$t9 = !__ltu64($l7, $t8);
if ($t9) { break 2; }
$t10 = __loadI32($l0 + 4752);
$l9 = ($t10 + (__mul32($l2, 896))) & 0xFFFFFFFF;
$t11 = __loadF64($l9 + 848);
$l10 = $t11;
$t12 = __loadF64($l9 + 816);
$l11 = $t12;
$t13 = __loadF64($l9 + 808);
$l12 = $t13;
do {
$t14 = __loadI32($l0 + 4728);
$l9 = ($t14 + (__mul32($l6, 672))) & 0xFFFFFFFF;
$t15 = __loadI64((($l9 + 536) & 0xFFFFFFFF));
$t16 = ($t15 === 0);
if ($t16) { break 1; }
$t17 = __loadI64($l0 + 5048);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
$t19 = __loadI64($l9 + 544);
__storeI64($l4 + 248, $t19);
$t20 = __loadI64($l9 + 536);
__storeI64($l4 + 240, $t20);
$t21 = __loadI64($l9 + 528);
__storeI64($l4 + 232, $t21);
F853::run(($l4 + 232) & 0xFFFFFFFF);
$t22 = __loadI32($l4 + 232);
$l9 = $t22;
$t23 = __loadI64($l4 + 240);
$l13 = $t23;
F760::run($l0, (($l13 === 0)) ? 437376 : $l9, $l13, $l2, 0);
$t24 = __loadI64($l4 + 248);
$t25 = ($t24 === 0);
if ($t25) { break 1; }
F70::run($l9);
} while (false);
$t26 = __loadI64($l0 + 4736);
$t27 = !__ltu64($l7, $t26);
if ($t27) { break 3; }
do {
$t28 = __loadI32($l0 + 4728);
$t29 = __loadI32((($t28 + (__mul32($l6, 672))) & 0xFFFFFFFF) + 664);
$l9 = $t29;
$t30 = ($l9 === 4294967295);
if ($t30) { break 1; }
$t31 = __loadI64($l0 + 5096);
$t32 = !__ltu64($l9, $t31);
if ($t32) { break 1; }
$t33 = __loadI64($l0 + 4760);
$l13 = $t33;
$t34 = !__ltu64($l8, $l13);
if ($t34) { break 1; }
$t35 = __loadI32($l0 + 5088);
$l14 = ($t35 + (__mul32($l9, 136))) & 0xFFFFFFFF;
$t36 = __loadI64($l14 + 104);
__storeI64($l4 + 208, $t36);
$t37 = __loadI64($l14 + 112);
__storeI64($l4 + 216, $t37);
$t38 = __loadI64($l14 + 120);
$l15 = $t38;
__storeI64($l4 + 224, $l15);
do {
do {
$t39 = ($l15 > 0);
if ($t39) { break 1; }
$t40 = ($l15 !== -5764607523034234880);
if ($t40) { break 2; }
} while (false);
F179::run(($l4 + 208) & 0xFFFFFFFF);
} while (false);
do {
$t41 = __loadI32($l0 + 4752);
$l14 = $t41;
$l16 = ($l14 + (__mul32($l2, 896))) & 0xFFFFFFFF;
$t42 = __loadI32($l16 + 688);
$t43 = __loadI64($l16 + 696);
$l15 = $t43;
$t44 = F155::run((($l15 === 0)) ? 437376 : $t42, $l15, ($l4 + 208) & 0xFFFFFFFF);
$t45 = $t44 & 1;
if ($t45) { break 1; }
do {
$t46 = __loadI64($l0 + 4768);
$t47 = ($t46 !== 0);
if ($t47) { break 1; }
__storeI64($l4 + 280, 0);
__storeI64($l4 + 296, 0);
__storeI64($l4 + 288, $l13);
__storeI32($l4 + 280, $l14);
F363::run(($l4 + 280) & 0xFFFFFFFF, $l13, $l13, 2393348797);
$t48 = __loadI32($l4 + 280);
$l14 = $t48;
__storeI32($l0 + 4752, $l14);
$t49 = __loadI64($l4 + 288);
$l13 = $t49;
__storeI64($l0 + 4760, $l13);
$t50 = __loadI64($l4 + 296);
__storeI64($l0 + 4768, $t50);
} while (false);
F177::run(((($l14 + (__mul32($l2, 896))) & 0xFFFFFFFF) + 688) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, $l9);
} while (false);
$t51 = !__ltu64($l8, $l13);
if ($t51) { break 5; }
do {
$t52 = __loadI64($l0 + 4768);
$t53 = ($t52 !== 0);
if ($t53) { break 1; }
__storeI64($l4 + 256, 0);
__storeI64($l4 + 272, 0);
__storeI64($l4 + 264, $l13);
__storeI32($l4 + 256, $l14);
F363::run(($l4 + 256) & 0xFFFFFFFF, $l13, $l13, 2393348797);
$t54 = __loadI32($l4 + 256);
$l14 = $t54;
__storeI32($l0 + 4752, $l14);
$t55 = __loadI64($l4 + 264);
__storeI64($l0 + 4760, $t55);
$t56 = __loadI64($l4 + 272);
__storeI64($l0 + 4768, $t56);
} while (false);
F177::run(((($l14 + (__mul32($l2, 896))) & 0xFFFFFFFF) + 712) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, $l9);
$t57 = __loadI64($l4 + 224);
$t58 = ($t57 < 1);
if ($t58) { break 1; }
F61::run(($l4 + 208) & 0xFFFFFFFF);
} while (false);
$t59 = __loadI64($l0 + 4736);
$l8 = $t59;
$t60 = !__ltu64($l7, $l8);
if ($t60) { break 5; }
$l17 = (1.0) - $l10;
$l11 = $l17 * $l11;
do {
$t61 = __loadI32($l0 + 4728);
$l9 = ($t61 + (__mul32($l6, 672))) & 0xFFFFFFFF;
$t62 = __loadI64((($l9 + 304) & 0xFFFFFFFF));
$l13 = $t62;
$t63 = __loadI64((($l9 + 296) & 0xFFFFFFFF));
$t64 = (((($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $t63) === 0);
if ($t64) { break 1; }
$l14 = ($l0 + 4480) & 0xFFFFFFFF;
$l9 = ($l9 + 288) & 0xFFFFFFFF;
$t65 = F872::run($l14, $l9);
$t66 = $t65 & 1;
if ($t66) { break 1; }
$l18 = ($l5 * $l10) + $l11;
$t67 = __loadI32($l0 + 4824);
$l19 = $t67;
$t68 = __loadI64($l0 + 4832);
$l8 = $t68;
$l16 = ($l8 & 0xFFFFFFFF);
do {
$t69 = __loadI64($l0 + 4840);
$l13 = $t69;
$t70 = __ltu64($l8, $l13);
if ($t70) { break 1; }
F68::run(($l4 + 32) & 0xFFFFFFFF, $l19, $l8, $l13, 16, 2393348797);
$t71 = __loadI32($l4 + 32);
$l19 = $t71;
$t72 = __loadI64($l4 + 40);
$l13 = $t72;
__storeI64($l0 + 4824, 0);
__storeI64($l0 + 4840, $l13);
__storeI32($l0 + 4824, $l19);
} while (false);
$l19 = ($l19 + (($l16 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l19 + 8, $l2);
__storeF64($l19, $l18);
__storeI64($l0 + 4832, __add64($l8, 1));
$t73 = __loadI64($l9);
__storeI64($l4 + 184, $t73);
$t74 = __loadI64($l9 + 8);
__storeI64($l4 + 192, $t74);
$t75 = __loadI64($l9 + 16);
$l8 = $t75;
__storeI64($l4 + 200, $l8);
do {
do {
$t76 = ($l8 > 0);
if ($t76) { break 1; }
$t77 = ($l8 !== -5764607523034234880);
if ($t77) { break 2; }
} while (false);
F179::run(($l4 + 184) & 0xFFFFFFFF);
$t78 = __loadI64($l4 + 200);
$l8 = $t78;
} while (false);
$t79 = __loadI32($l4 + 184);
$t80 = __loadI32($l4 + 188);
$t81 = __loadI64($l4 + 192);
F403::run($l14, $t79, $t80, $t81, $l8, $l16);
$t82 = __loadI64($l0 + 4736);
$l8 = $t82;
} while (false);
$t83 = !__ltu64($l7, $l8);
if ($t83) { break 6; }
do {
$t84 = __loadI32($l0 + 4728);
$l6 = ($t84 + (__mul32($l6, 672))) & 0xFFFFFFFF;
$t85 = __loadI328U($l6 + 669);
$l9 = $t85;
$t86 = ($l9 === 0);
if ($t86) { break 1; }
$t87 = __loadI64((($l6 + 376) & 0xFFFFFFFF));
$l7 = $t87;
$t88 = __loadI64((($l6 + 368) & 0xFFFFFFFF));
$t89 = (((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t88) === 0);
if ($t89) { break 1; }
$t90 = __loadI64($l6 + 376);
$l7 = $t90;
__storeI64($l4 + 160, $l7);
$t91 = __loadI64($l6 + 368);
__storeI64($l4 + 152, $t91);
$t92 = __loadI64($l6 + 360);
__storeI64($l4 + 144, $t92);
$l18 = ($l5 * $l10) + $l11;
do {
do {
$t93 = ($l7 > 0);
if ($t93) { break 1; }
$t94 = ($l7 !== -5764607523034234880);
if ($t94) { break 2; }
} while (false);
F179::run(($l4 + 144) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 181, $l9);
__storeI32($l4 + 176, $l2);
__storeF64($l4 + 168, $l18);
$t95 = __loadI328U($l6 + 668);
__storeI328($l4 + 180, $t95);
$t96 = __loadI32($l0 + 4848);
$l9 = $t96;
do {
$t97 = __loadI64($l0 + 4856);
$l7 = $t97;
$t98 = __loadI64($l0 + 4864);
$l8 = $t98;
$t99 = __ltu64($l7, $l8);
if ($t99) { break 1; }
F68::run(($l4 + 16) & 0xFFFFFFFF, $l9, $l7, $l8, 40, 2393348797);
$t100 = __loadI32($l4 + 16);
$l9 = $t100;
$t101 = __loadI64($l4 + 24);
$l8 = $t101;
__storeI64($l0 + 4848, 0);
__storeI64($l0 + 4864, $l8);
__storeI32($l0 + 4848, $l9);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + (__mul32((($l7 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF, 40);
__storeI64($l0 + 4856, __add64($l7, 1));
} while (false);
$t102 = __loadI64((($l6 + 272) & 0xFFFFFFFF));
$t103 = __loadI64((($l6 + 280) & 0xFFFFFFFF));
$t104 = F594::run($l1, $t102, $t103);
$t105 = (($t104 & 1) === 0);
if ($t105) { break 9; }
$l9 = ($l4 + 80) & 0xFFFFFFFF;
$l12 = $l12 * $l17;
$t106 = __loadI3216U($l1 + 100);
$t107 = ($t106 === 0);
if ($t107) { break 7; }
$t108 = __loadI64($l0 + 4272);
$t109 = __loadI6432U($l1 + 96);
$l7 = $t109;
$t110 = !__ltu64($l7, $t108);
if ($t110) { break 7; }
F844::run(($l4 + 112) & 0xFFFFFFFF, ($l0 + 4056) & 0xFFFFFFFF, $l7);
$t111 = __loadI32($l4 + 136);
$l14 = $t111;
break 8;
} while (false);
F41::run(1196674398, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1196674398, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1196674398, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1196674398, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1196674398, 140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1196674398, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t112 = __loadI32($l1 + 80);
$l14 = $t112;
} while (false);
$t113 = __loadI64($l6 + 280);
__storeI64($l9 + 16, $t113);
$t114 = __loadI64($l6 + 264);
__storeI64($l9, $t114);
$t115 = __loadI64($l6 + 272);
__storeI64($l9 + 8, $t115);
$t116 = __loadF64($l1 + 24);
__storeF64($l4 + 72, $l10 * $t116);
$t117 = __loadF64($l1 + 16);
__storeF64($l4 + 64, $l10 * $t117);
__storeF64($l4 + 56, ($l5 * $l10) + $l11);
$t118 = __loadF64($l1);
__storeF64($l4 + 48, ($l10 * $t118) + $l12);
do {
do {
$t119 = __loadI64($l4 + 96);
$l7 = $t119;
$t120 = ($l7 > 0);
if ($t120) { break 1; }
$t121 = ($l7 !== -5764607523034234880);
if ($t121) { break 2; }
} while (false);
F179::run($l9);
} while (false);
__storeI32($l4 + 108, $l2);
__storeI32($l4 + 104, $l14);
$t122 = __loadI32($l0 + 4872);
$l6 = $t122;
do {
$t123 = __loadI64($l0 + 4880);
$l7 = $t123;
$t124 = __loadI64($l0 + 4888);
$l8 = $t124;
$t125 = __ltu64($l7, $l8);
if ($t125) { break 1; }
F180::run($l4, $l6, $l7, $l8, 64, 2393348797);
$t126 = __loadI32($l4);
$l6 = $t126;
$t127 = __loadI64($l4 + 8);
$l8 = $t127;
__storeI64($l0 + 4872, 0);
__storeI64($l0 + 4888, $l8);
__storeI32($l0 + 4872, $l6);
} while (false);
__copy($__bloodpdfEngineM, ($l6 + (((($l7 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF, 64);
__storeI64($l0 + 4880, __add64($l7, 1));
} while (false);
$l6 = ($l3 + 1) & 0xFFFFFFFF;
$t128 = __loadI64($l1 + 40);
$l7 = $t128;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t129 = ($l7 === 0);
if ($t129) { break 2; }
$t130 = __loadI32($l1 + 32);
F869::run($l0, ($t130 + $l3) & 0xFFFFFFFF, $l2, $l6);
$l7 = __add64($l7, -1);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 304) & 0xFFFFFFFF;
}
}
