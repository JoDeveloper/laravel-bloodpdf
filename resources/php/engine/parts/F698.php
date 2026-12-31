<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F698 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l2 = ($__bloodpdfEngineG0 - 800) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F676::run(($l2 + 296) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 312);
__storeI64($l2 + 792, $t0);
$t1 = __loadI64($l2 + 304);
__storeI64($l2 + 784, $t1);
$t2 = __loadI64($l2 + 296);
__storeI64($l2 + 776, $t2);
F687::run(($l2 + 752) & 0xFFFFFFFF, ($l2 + 776) & 0xFFFFFFFF, 59);
do {
$t3 = __loadI64($l2 + 792);
$t4 = ($t3 < 1);
if ($t4) { break 1; }
F61::run(($l2 + 776) & 0xFFFFFFFF);
} while (false);
$l3 = ((($l2 + 320) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$t5 = __loadI64($l2 + 768);
$l4 = $t5;
$t6 = __loadI64($l2 + 760);
$l5 = $t6;
$l6 = $l5;
$t7 = __loadI32($l2 + 752);
$l7 = $t7;
$l1 = $l7;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l6 === 0);
if ($t8) { break 2; }
F59::run(($l2 + 272) & 0xFFFFFFFF, $l1);
$t9 = __loadI64($l2 + 288);
$l11 = $t9;
__storeI64($l2 + 744, $l11);
$t10 = __loadI64($l2 + 280);
$l12 = $t10;
__storeI64($l2 + 736, $l12);
$t11 = __loadI64($l2 + 272);
__storeI64($l2 + 728, $t11);
do {
do {
$t12 = (((int)((((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $l12) === 0))) === 0);
if ($t12) { break 1; }
$t13 = ($l11 < 1);
if ($t13) { break 2; }
F61::run(($l2 + 728) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l2 + 568, 1);
__storeI32($l2 + 564, 0);
__storeI32($l2 + 560, 300383);
__storeI64($l2 + 576, 0);
F1507::run(($l2 + 256) & 0xFFFFFFFF, ($l2 + 728) & 0xFFFFFFFF, ($l2 + 560) & 0xFFFFFFFF);
do {
do {
$t14 = __loadI64($l2 + 256);
$t15 = ($t14 !== 0);
if ($t15) { break 1; }
$t16 = __loadI64($l2 + 264);
$l13 = $t16;
F78::run(($l2 + 232) & 0xFFFFFFFF, ($l2 + 728) & 0xFFFFFFFF, 0, $l13);
$t17 = __loadI64($l2 + 248);
__storeI64($l2 + 552, $t17);
$t18 = __loadI64($l2 + 240);
__storeI64($l2 + 544, $t18);
$t19 = __loadI64($l2 + 232);
__storeI64($l2 + 536, $t19);
F59::run(($l2 + 208) & 0xFFFFFFFF, ($l2 + 536) & 0xFFFFFFFF);
$t20 = __loadI64($l2 + 224);
$l11 = $t20;
$t21 = __loadI64($l2 + 216);
$l12 = $t21;
$t22 = __loadI32($l2 + 212);
$l14 = $t22;
$t23 = __loadI32($l2 + 208);
$l15 = $t23;
do {
$t24 = __loadI64($l2 + 552);
$t25 = ($t24 < 1);
if ($t25) { break 1; }
F61::run(($l2 + 536) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 720, $l11);
__storeI64($l2 + 712, $l12);
__storeI32($l2 + 708, $l14);
__storeI32($l2 + 704, $l15);
__storeI64($l2 + 528, 0);
__storeI64($l2 + 520, 2);
__storeI32($l2 + 516, 0);
__storeI32($l2 + 512, 301596);
do {
$t26 = F165::run(($l2 + 704) & 0xFFFFFFFF, ($l2 + 512) & 0xFFFFFFFF);
$t27 = $t26 & 1;
if ($t27) { break 1; }
$l16 = (int)(($l11 > 0));
F60::run(($l2 + 184) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF);
$t28 = __loadI64($l2 + 200);
$l11 = $t28;
$t29 = __loadI64($l2 + 192);
$l12 = $t29;
$t30 = __loadI32($l2 + 188);
$l14 = $t30;
$t31 = __loadI32($l2 + 184);
$l15 = $t31;
$t32 = ($l16 === 0);
if ($t32) { break 1; }
F61::run(($l2 + 704) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 696, $l11);
__storeI64($l2 + 688, $l12);
__storeI32($l2 + 684, $l14);
__storeI32($l2 + 680, $l15);
$l13 = __add64($l13, 1);
$t33 = ($l13 === 0);
if ($t33) { break 6; }
$t34 = __loadI64($l2 + 744);
$l17 = $t34;
$t35 = __loadI64($l2 + 736);
F78::run(($l2 + 160) & 0xFFFFFFFF, ($l2 + 728) & 0xFFFFFFFF, $l13, (($l17 < -6917529027641081856)) ? ((__shru64($l17, 56)) & 31) : $t35);
$t36 = __loadI64($l2 + 176);
$l13 = $t36;
$t37 = __loadI64($l2 + 168);
$l17 = $t37;
$t38 = __loadI32($l2 + 164);
$l14 = $t38;
$t39 = __loadI32($l2 + 160);
$l15 = $t39;
do {
$t40 = __loadI64($l2 + 744);
$t41 = ($t40 < 1);
if ($t41) { break 1; }
F61::run(($l2 + 728) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 504, $l13);
__storeI64($l2 + 496, $l17);
__storeI32($l2 + 492, $l14);
__storeI32($l2 + 488, $l15);
F59::run(($l2 + 136) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF);
$t42 = __loadI64($l2 + 152);
$l13 = $t42;
__storeI64($l2 + 672, $l13);
$t43 = __loadI64($l2 + 144);
$l17 = $t43;
__storeI64($l2 + 664, $l17);
$t44 = __loadI64($l2 + 136);
__storeI64($l2 + 656, $t44);
do {
$t45 = __loadI64($l2 + 504);
$t46 = ($t45 < 1);
if ($t46) { break 1; }
F61::run(($l2 + 488) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 480, 0);
__storeI64($l2 + 472, 2);
__storeI32($l2 + 468, 0);
__storeI32($l2 + 464, 301596);
$t47 = F165::run(($l2 + 680) & 0xFFFFFFFF, ($l2 + 464) & 0xFFFFFFFF);
$l14 = $t47;
do {
$t48 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $l12) === 0);
if ($t48) { break 1; }
$t49 = (((int)((((($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $l17) !== 0))) | $l14) & 1;
if ($t49) { break 3; }
} while (false);
do {
$t50 = ($l13 < 1);
if ($t50) { break 1; }
F61::run(($l2 + 656) & 0xFFFFFFFF);
} while (false);
$t51 = ($l11 < 1);
if ($t51) { break 3; }
F61::run(($l2 + 680) & 0xFFFFFFFF);
break 3;
} while (false);
$t52 = __loadI64($l2 + 744);
$t53 = ($t52 < 1);
if ($t53) { break 2; }
F61::run(($l2 + 728) & 0xFFFFFFFF);
break 2;
} while (false);
$t54 = __loadI64($l2 + 672);
__storeI64($l2 + 648, $t54);
$t55 = __loadI64($l2 + 664);
__storeI64($l2 + 640, $t55);
$t56 = __loadI64($l2 + 656);
__storeI64($l2 + 632, $t56);
F60::run(($l2 + 112) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
__storeI64($l2 + 456, 0);
__storeI64($l2 + 448, 9);
__storeI32($l2 + 444, 0);
__storeI32($l2 + 440, 264268);
$t57 = __loadI64($l2 + 128);
$l12 = $t57;
__storeI64($l2 + 624, $l12);
$t58 = __loadI64($l2 + 120);
__storeI64($l2 + 616, $t58);
$t59 = __loadI64($l2 + 112);
__storeI64($l2 + 608, $t59);
$t60 = F76::run(($l2 + 608) & 0xFFFFFFFF, ($l2 + 440) & 0xFFFFFFFF);
$l15 = $t60;
do {
$t61 = ($l12 < 1);
if ($t61) { break 1; }
F61::run(($l2 + 608) & 0xFFFFFFFF);
} while (false);
do {
do {
$t62 = (($l15 & 1) === 0);
if ($t62) { break 1; }
$t63 = __loadI64($l2 + 648);
$l12 = $t63;
$t64 = __loadI64($l2 + 640);
$l12 = (($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $t64;
$l13 = __add64($l12, -9);
$t65 = __ltu64($l12, $l13);
if ($t65) { break 7; }
F78::run(($l2 + 88) & 0xFFFFFFFF, ($l2 + 632) & 0xFFFFFFFF, 0, $l13);
$t66 = __loadI64($l2 + 104);
__storeI64($l2 + 432, $t66);
$t67 = __loadI64($l2 + 96);
__storeI64($l2 + 424, $t67);
$t68 = __loadI64($l2 + 88);
__storeI64($l2 + 416, $t68);
F59::run(($l2 + 64) & 0xFFFFFFFF, ($l2 + 416) & 0xFFFFFFFF);
$t69 = __loadI64($l2 + 80);
$l12 = $t69;
$t70 = __loadI64($l2 + 72);
$l13 = $t70;
$t71 = __loadI32($l2 + 68);
$l15 = $t71;
$t72 = __loadI32($l2 + 64);
$l16 = $t72;
do {
$t73 = __loadI64($l2 + 432);
$t74 = ($t73 < 1);
if ($t74) { break 1; }
F61::run(($l2 + 416) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 600, $l12);
__storeI64($l2 + 592, $l13);
__storeI32($l2 + 588, $l15);
__storeI32($l2 + 584, $l16);
__storeI64($l2 + 408, 0);
__storeI64($l2 + 400, 1);
__storeI32($l2 + 396, 0);
__storeI32($l2 + 392, 303940);
do {
$t75 = F76::run(($l2 + 584) & 0xFFFFFFFF, ($l2 + 392) & 0xFFFFFFFF);
$t76 = (($t75 & 1) === 0);
if ($t76) { break 1; }
$l12 = (($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $l13;
$l13 = __add64($l12, -1);
$t77 = __ltu64($l12, $l13);
if ($t77) { break 9; }
F78::run(($l2 + 40) & 0xFFFFFFFF, ($l2 + 584) & 0xFFFFFFFF, 0, $l13);
$t78 = __loadI64($l2 + 56);
$l12 = $t78;
$t79 = __loadI64($l2 + 48);
$l13 = $t79;
$t80 = __loadI32($l2 + 44);
$l15 = $t80;
$t81 = __loadI32($l2 + 40);
$l16 = $t81;
do {
$t82 = __loadI64($l2 + 600);
$t83 = ($t82 < 1);
if ($t83) { break 1; }
F61::run(($l2 + 584) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 384, $l12);
__storeI64($l2 + 376, $l13);
__storeI32($l2 + 372, $l15);
__storeI32($l2 + 368, $l16);
F59::run(($l2 + 16) & 0xFFFFFFFF, ($l2 + 368) & 0xFFFFFFFF);
$t84 = __loadI64($l2 + 32);
$l12 = $t84;
$t85 = __loadI64($l2 + 24);
$l13 = $t85;
$t86 = __loadI32($l2 + 20);
$l15 = $t86;
$t87 = __loadI32($l2 + 16);
$l16 = $t87;
do {
$t88 = __loadI64($l2 + 384);
$t89 = ($t88 < 1);
if ($t89) { break 1; }
F61::run(($l2 + 368) & 0xFFFFFFFF);
} while (false);
do {
$t90 = __loadI64($l2 + 648);
$t91 = ($t90 < 1);
if ($t91) { break 1; }
F61::run(($l2 + 632) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 648, $l12);
__storeI64($l2 + 640, $l13);
__storeI32($l2 + 636, $l15);
__storeI32($l2 + 632, $l16);
$l15 = 1;
break 3;
} while (false);
$t92 = ($l12 < 1);
if ($t92) { break 1; }
F61::run(($l2 + 584) & 0xFFFFFFFF);
} while (false);
$l15 = 0;
$t93 = __loadI64($l2 + 640);
$l13 = $t93;
$t94 = __loadI64($l2 + 648);
$l12 = $t94;
} while (false);
do {
$t95 = ($l14 ^ 4294967295) & ((int)((((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $l13) === 0)));
if ($t95) { break 1; }
$t96 = __loadI64($l2 + 632);
__storeI64($l3, $t96);
$t97 = __loadI64($l2 + 640);
__storeI64($l3 + 8, $t97);
$t98 = __loadI64($l2 + 648);
__storeI64($l3 + 16, $t98);
$t99 = __loadI64($l2 + 696);
__storeI64($l2 + 336, $t99);
$t100 = __loadI64($l2 + 688);
__storeI64($l2 + 328, $t100);
$t101 = __loadI64($l2 + 680);
__storeI64($l2 + 320, $t101);
do {
$t102 = __ltu64($l8, $l9);
if ($t102) { break 1; }
$t103 = ($l8 === -1);
if ($t103) { break 9; }
F68::run($l2, $l10, $l8, $l9, 56, 3852920507);
$t104 = __loadI32($l2);
$l10 = $t104;
$t105 = __loadI64($l2 + 8);
$l9 = $t105;
} while (false);
$l14 = ($l10 + (__mul32((($l8 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l14, ($l2 + 320) & 0xFFFFFFFF, 48);
__storeI328($l14 + 48, $l15);
$l8 = __add64($l8, 1);
break 2;
} while (false);
do {
$t106 = ($l12 < 1);
if ($t106) { break 1; }
F61::run(($l2 + 632) & 0xFFFFFFFF);
} while (false);
$t107 = ($l11 < 1);
if ($t107) { break 1; }
F61::run(($l2 + 680) & 0xFFFFFFFF);
} while (false);
$l6 = __add64($l6, -1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F69::run($l7, $l5, $l4);
__storeI64($l0 + 16, $l9);
__storeI64($l0 + 8, $l8);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
$__bloodpdfEngineG0 = ($l2 + 800) & 0xFFFFFFFF;
return;
} while (false);
F38::run(1926460253, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1926460253, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1926460253, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1926460253, 114);
throw new \RuntimeException('wasm trap: unreachable');
}
}
