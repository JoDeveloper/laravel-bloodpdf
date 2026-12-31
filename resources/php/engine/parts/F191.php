<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F191 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0;
$l9 = ($__bloodpdfEngineG0 - 880) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = 0;
do {
$t0 = __loadI64($l1 + 1344);
$t1 = !__ltu64($l3, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 1336);
$t3 = __loadI32((($t2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t3;
} while (false);
do {
do {
do {
$t4 = __loadI64($l1 + 264);
$t5 = !__ltu64($l10, $t4);
if ($t5) { break 1; }
$t6 = __loadI32($l1 + 256);
$l11 = ($t6 + (__mul32($l10, 2936))) & 0xFFFFFFFF;
F148::run(($l9 + 664) & 0xFFFFFFFF, $l11, $l4);
F149::run(($l9 + 632) & 0xFFFFFFFF, $l11);
F150::run(($l9 + 600) & 0xFFFFFFFF, $l11, $l4);
$l12 = ($l1 + 1360) & 0xFFFFFFFF;
F1198::run(($l9 + 568) & 0xFFFFFFFF, $l12, $l3);
$t7 = __loadF64($l11 + 2752);
$l13 = $t7;
F197::run(($l9 + 88) & 0xFFFFFFFF, ($l11 + 1320) & 0xFFFFFFFF, $l4);
$t8 = __loadI64($l9 + 96);
$l14 = $t8;
F197::run(($l9 + 72) & 0xFFFFFFFF, ($l11 + 1344) & 0xFFFFFFFF, $l5);
$t9 = __loadF64($l9 + 584);
$l15 = $t9;
$l16 = (int)(($l15 > (0.001)));
$t10 = __loadI64($l9 + 72);
$l17 = $t10;
$l18 = 0.0;
$l19 = 0;
$t11 = __loadF64($l9 + 80);
$l20 = $t11;
$l21 = 0;
$l22 = 0.0;
do {
$t12 = __loadI64($l9 + 88);
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
$l21 = 1;
$t14 = __loadI328U((($l11 + 2853) & 0xFFFFFFFF));
$t15 = __loadF64($l9 + 672);
$t16 = __loadF64($l9 + 688);
$t17 = __loadF64($l9 + 640);
$t18 = __loadF64($l9 + 656);
$t19 = F151::run($t14, \unpack('e', \pack('q', $l14))[1], $t15, $t16, $t17, $t18);
$l22 = $t19;
} while (false);
$l15 = ($l16) ? $l15 : (2.0);
$l16 = (int)(($l13 > (0.001)));
do {
$t20 = ($l17 !== 1);
if ($t20) { break 1; }
$l19 = 1;
$t21 = __loadI328U((($l11 + 2853) & 0xFFFFFFFF));
$t22 = __loadF64($l9 + 664);
$t23 = __loadF64($l9 + 680);
$t24 = __loadF64($l9 + 632);
$t25 = __loadF64($l9 + 648);
$t26 = F1056::run($t21, $l20, $t22, $t23, $t24, $t25);
$l18 = $t26;
} while (false);
$l15 = ($l16) ? $l13 : $l15;
$t27 = __loadI328U($l9 + 593);
$l23 = $t27;
do {
$t28 = __loadI328U($l9 + 592);
$t29 = ($t28 !== 1);
if ($t29) { break 1; }
$t30 = __loadF64($l9 + 568);
$l13 = $t30;
$t31 = ($l13 > (0.0));
if ($t31) { break 4; }
} while (false);
$t32 = (($l23 & 1) === 0);
if ($t32) { break 2; }
$t33 = __loadF64($l9 + 576);
$l13 = $t33;
$t34 = (((int)(($l13 > (0.0)))) === 0);
if ($t34) { break 2; }
$t35 = __loadI328U($l9 + 594);
$l13 = ($t35) ? ($l15 * $l13) : (225.0);
$l23 = 1;
break 3;
} while (false);
F41::run(1855824993, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t36 = __loadI328U($l9 + 594);
$t37 = $t36;
if ($t37) { break 1; }
$l13 = 225.0;
break 2;
} while (false);
$t38 = __loadF64($l9 + 688);
$t39 = __loadF64($l9 + 672);
$t40 = __loadF64($l9 + 656);
$t41 = __loadF64($l9 + 640);
$t42 = __loadF64($l9 + 624);
$t43 = __loadF64($l9 + 608);
$l13 = ((((($l4 - $t38) - $t39) - $t40) - $t41) - $t42) - $t43;
$l13 = (($l4 < (10000000.0))) ? ((($l13 > (0.0))) ? $l13 : (225.0)) : (225.0);
} while (false);
$l16 = ($l9 + 224) & 0xFFFFFFFF;
$l24 = ($l9 + 192) & 0xFFFFFFFF;
$l25 = ($l17 & 0xFFFFFFFF);
do {
do {
$t44 = (($l23 & 1) === 0);
if ($t44) { break 1; }
$t45 = __loadF64($l9 + 576);
$l26 = $t45;
$t46 = ($l26 > (0.0));
if ($t46) { break 2; }
} while (false);
$t47 = __loadI328U($l9 + 594);
$l26 = ($t47) ? (__fdiv($l13, $l15)) : (112.5);
} while (false);
F1200::run(($l9 + 56) & 0xFFFFFFFF, $l11, $l7, $l8, $l21, $l22, $l19, $l18, $l25, $l20, $l13, $l26, $l15, $l4, $l5, ($l9 + 664) & 0xFFFFFFFF, ($l9 + 632) & 0xFFFFFFFF);
$t48 = __loadF64($l9 + 64);
$l5 = $t48;
$t49 = __loadF64($l9 + 56);
$l13 = $t49;
$t50 = F811::run($l13);
$l15 = $t50;
__storeI64($l9 + 544, 0);
__storeI64($l9 + 536, 0);
$t51 = F811::run($l5);
__storeF64($l9 + 560, $t51);
__storeF64($l9 + 552, $l15);
__fill($__bloodpdfEngineM, ($l9 + 408) & 0xFFFFFFFF, 0, 128);
F1316::run($l1, $l3, 0, ($l9 + 408) & 0xFFFFFFFF);
$t52 = __loadI32($l11 + 2844);
F1324::run(($l9 + 384) & 0xFFFFFFFF, $l12, $l3, ($l9 + 536) & 0xFFFFFFFF, $l2, $t52, $l1, ($l9 + 408) & 0xFFFFFFFF);
$t53 = __loadF64($l9 + 648);
$l15 = $t53;
$t54 = __loadF64($l9 + 632);
$l18 = $t54;
$t55 = __loadF64($l9 + 680);
$l20 = $t55;
$t56 = __loadF64($l9 + 664);
$l22 = $t56;
$t57 = __loadF64($l9 + 688);
$t58 = __loadF64($l9 + 672);
$t59 = __loadF64($l9 + 656);
$t60 = __loadF64($l9 + 640);
$l13 = ((($l13 + $t57) + $t58) + $t59) + $t60;
F1204::run($l11, $l4, $l13, $l7, ($l9 + 600) & 0xFFFFFFFF);
$t61 = __loadI64($l9 + 664);
__storeI64($l24, $t61);
$t62 = __loadI64($l9 + 672);
__storeI64($l24 + 8, $t62);
$t63 = __loadI64($l9 + 680);
__storeI64($l24 + 16, $t63);
$t64 = __loadI64($l9 + 688);
__storeI64($l24 + 24, $t64);
$t65 = __loadI64($l9 + 632);
__storeI64($l16, $t65);
$t66 = __loadI64($l9 + 640);
__storeI64($l16 + 8, $t66);
$t67 = __loadI64($l9 + 648);
__storeI64($l16 + 16, $t67);
$t68 = __loadI64($l9 + 656);
__storeI64($l16 + 24, $t68);
$t69 = __loadI64($l9 + 624);
__storeI64($l9 + 184, $t69);
$t70 = __loadI64($l9 + 616);
__storeI64($l9 + 176, $t70);
$t71 = __loadI64($l9 + 608);
__storeI64($l9 + 168, $t71);
$t72 = __loadI64($l9 + 600);
__storeI64($l9 + 160, $t72);
$t73 = F252::run(($l1 + 1880) & 0xFFFFFFFF, ($l9 + 160) & 0xFFFFFFFF);
$l11 = $t73;
__storeF64($l9 + 304, $l15 + ($l18 + ($l20 + ($l5 + $l22))));
__storeF64($l9 + 296, $l13);
__storeI32($l9 + 368, $l11);
__storeI32($l9 + 364, $l10);
__storeI32($l9 + 360, 0);
__storeI64($l9 + 336, -4167731427214848790);
__storeI64($l9 + 280, 0);
__storeI64($l9 + 288, 0);
__storeI32($l9 + 380, 851968);
__storeI64($l9 + 372, 4294967295);
__storeI64($l9 + 352, -4167731427214848790);
__storeI64($l9 + 344, 0);
__storeI64($l9 + 312, 0);
__storeI64($l9 + 320, 0);
__storeI64($l9 + 328, 0);
do {
do {
do {
$t74 = __loadI64($l9 + 392);
$t75 = ($t74 === 0);
if ($t75) { break 1; }
$l16 = ($l1 + 2808) & 0xFFFFFFFF;
$t76 = F254::run(($l9 + 280) & 0xFFFFFFFF, $l16);
$l17 = $t76;
$t77 = __loadI64($l1 + 2816);
$l14 = $t77;
$t78 = !__ltu64($l17, $l14);
if ($t78) { break 3; }
$t79 = __loadI32($l1 + 2808);
$l11 = $t79;
do {
$t80 = __loadI64($l1 + 2824);
$t81 = ($t80 !== 0);
if ($t81) { break 1; }
__storeI64($l9 + 696, 0);
__storeI64($l9 + 712, 0);
__storeI64($l9 + 704, $l14);
__storeI32($l9 + 696, $l11);
F255::run(($l9 + 696) & 0xFFFFFFFF, $l14, $l14, 3711649987);
$t82 = __loadI32($l9 + 696);
$l11 = $t82;
__storeI32($l16, $l11);
$t83 = __loadI64($l9 + 704);
__storeI64($l16 + 8, $t83);
$t84 = __loadI64($l9 + 712);
__storeI64($l16 + 16, $t84);
} while (false);
$l11 = ($l11 + (__mul32((($l17 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
$t85 = __loadI32($l11 + 240);
$t86 = __loadI64($l11 + 248);
$t87 = __loadI64($l11 + 256);
F420::run($t85, $t86, $t87);
$t88 = __loadI64($l9 + 400);
__storeI64($l11 + 256, $t88);
$t89 = __loadI64($l9 + 392);
__storeI64($l11 + 248, $t89);
$t90 = __loadI64($l9 + 384);
__storeI64($l11 + 240, $t90);
break 2;
} while (false);
$t91 = __loadI32($l9 + 384);
$t92 = __loadI64($l9 + 400);
F420::run($t91, 0, $t92);
} while (false);
F959::run($l1, ($l9 + 280) & 0xFFFFFFFF, $l3, $l6);
do {
$t93 = __loadI32($l9 + 360);
$t94 = ($t93 === 0);
if ($t94) { break 1; }
$l1 = 0;
__fill($__bloodpdfEngineM, ($l9 + 752) & 0xFFFFFFFF, 0, 128);
__storeI328($l9 + 751, 0);
F1325::run(($l9 + 32) & 0xFFFFFFFF, $l12, $l3, ($l9 + 752) & 0xFFFFFFFF, ($l9 + 751) & 0xFFFFFFFF);
$t95 = __loadI64($l9 + 48);
$l17 = $t95;
__storeI64($l9 + 736, $l17);
$t96 = __loadI64($l9 + 40);
__storeI64($l9 + 728, $t96);
$t97 = __loadI64($l9 + 32);
__storeI64($l9 + 720, $t97);
F440::run(($l9 + 752) & 0xFFFFFFFF);
F1326::run(($l9 + 104) & 0xFFFFFFFF, $l12, $l3, 1, ($l9 + 720) & 0xFFFFFFFF);
do {
$t98 = ($l17 < 1);
if ($t98) { break 1; }
F61::run(($l9 + 720) & 0xFFFFFFFF);
} while (false);
do {
do {
$t99 = __loadI328U($l9 + 104);
$t100 = ($t99 === 1);
if ($t100) { break 1; }
$l17 = 0;
$l11 = 309776;
$l14 = 0;
break 2;
} while (false);
$t101 = __loadI64($l9 + 128);
$l14 = $t101;
$t102 = __loadI64($l9 + 120);
$l17 = $t102;
$t103 = __loadI32($l9 + 116);
$l1 = $t103;
$t104 = __loadI32($l9 + 112);
$l11 = $t104;
} while (false);
__storeI64($l9 + 264, $l17);
__storeI32($l9 + 260, $l1);
__storeI32($l9 + 256, $l11);
__storeI64($l9 + 272, $l14);
F59::run(($l9 + 8) & 0xFFFFFFFF, ($l9 + 256) & 0xFFFFFFFF);
$t105 = __loadI64($l9 + 24);
$l17 = $t105;
__storeI64($l9 + 152, $l17);
$t106 = __loadI64($l9 + 16);
$l27 = $t106;
__storeI64($l9 + 144, $l27);
$t107 = __loadI64($l9 + 8);
__storeI64($l9 + 136, $t107);
do {
$t108 = ($l14 < 1);
if ($t108) { break 1; }
F61::run(($l9 + 256) & 0xFFFFFFFF);
} while (false);
$l14 = (($l17 < -6917529027641081856)) ? ((__shru64($l17, 56)) & 31) : $l27;
do {
$t109 = ($l17 < 1);
if ($t109) { break 1; }
F61::run(($l9 + 136) & 0xFFFFFFFF);
} while (false);
$t110 = ($l14 !== 0);
if ($t110) { break 1; }
$t111 = __loadI328U($l9 + 383);
__storeI328($l9 + 383, $t111 | 2);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l9 + 280) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l9 + 880) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1855824993, 272);
throw new \RuntimeException('wasm trap: unreachable');
}
}
