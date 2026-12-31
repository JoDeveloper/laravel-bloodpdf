<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1392 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l5 = ($__bloodpdfEngineG0 - 1024) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 4294967295;
do {
$t0 = __loadI64($l1 + 152);
$l7 = $t0;
$t1 = !__ltu64($l2, $l7);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 144);
$t3 = __loadI32((($t2 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4);
$l6 = $t3;
} while (false);
$l8 = ((($l5 + 576) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l9 = ((($l5 + 608) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l10 = ((($l5 + 912) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l11 = ((($l5 + 968) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l12 = ((($l5 + 520) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l13 = 0;
$l14 = 0;
$l15 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t4 = ($l6 === 4294967295);
if ($t4) { break 1; }
$l16 = $l6;
$t5 = !__ltu64($l16, $l7);
if ($t5) { break 2; }
$t6 = __loadI32($l1 + 144);
$l17 = $t6;
$l18 = ($l17 + (__mul32($l6, 28))) & 0xFFFFFFFF;
$t7 = __loadI328U($l18 + 26);
$t8 = ($t7 !== 1);
if ($t8) { break 5; }
F189::run(($l5 + 176) & 0xFFFFFFFF, $l1, $l6);
$t9 = __loadI64($l5 + 192);
$l19 = $t9;
__storeI64($l5 + 512, $l19);
$t10 = __loadI64($l5 + 184);
__storeI64($l5 + 504, $t10);
$t11 = __loadI64($l5 + 176);
__storeI64($l5 + 496, $t11);
F1006::run(($l5 + 152) & 0xFFFFFFFF, ($l5 + 496) & 0xFFFFFFFF);
__storeI32($l5 + 332, 0);
$t12 = __loadI64($l5 + 168);
$l20 = $t12;
__storeI64($l5 + 344, $l20);
$t13 = __loadI64($l5 + 160);
$l21 = $t13;
__storeI64($l5 + 336, $l21);
$t14 = __loadI32($l5 + 152);
$l22 = $t14;
__storeI32($l5 + 328, $l22);
do {
$t15 = ($l19 < 1);
if ($t15) { break 1; }
F61::run(($l5 + 496) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
do {
$l23 = (int)(($l20 < -6917529027641081856));
$t16 = ((($l23) ? ((__shru64($l20, 56)) & 31) : $l21) !== 4);
if ($t16) { break 1; }
$t17 = __loadI32((($l23) ? (($l5 + 328) & 0xFFFFFFFF) : $l22));
$l2 = (int)(($t17 === 1886352499));
} while (false);
do {
$t18 = ($l20 < 1);
if ($t18) { break 1; }
F61::run(($l5 + 328) & 0xFFFFFFFF);
} while (false);
$t19 = ($l2 === 0);
if ($t19) { break 5; }
$l20 = 0;
__storeI64($l5 + 488, 0);
__storeI64($l5 + 480, 6);
$l2 = 0;
__storeI32($l5 + 476, 0);
__storeI32($l5 + 472, 264861);
F1005::run(($l5 + 296) & 0xFFFFFFFF, $l1, $l6, ($l5 + 472) & 0xFFFFFFFF);
do {
do {
$t20 = __loadI328U($l5 + 296);
$t21 = ($t20 === 1);
if ($t21) { break 1; }
$l19 = 1;
$l22 = 301448;
break 2;
} while (false);
$t22 = __loadI64($l5 + 320);
$l20 = $t22;
$t23 = __loadI64($l5 + 312);
$l19 = $t23;
$t24 = __loadI32($l5 + 308);
$l2 = $t24;
$t25 = __loadI32($l5 + 304);
$l22 = $t25;
} while (false);
__storeI64($l5 + 736, $l20);
__storeI64($l5 + 728, $l19);
__storeI32($l5 + 724, $l2);
__storeI32($l5 + 720, $l22);
F59::run(($l5 + 128) & 0xFFFFFFFF, ($l5 + 720) & 0xFFFFFFFF);
__storeI64($l5 + 440, 0);
__storeI32($l5 + 428, 0);
__storeI32($l5 + 424, 302843);
$t26 = __loadI64($l5 + 144);
$l20 = $t26;
__storeI64($l5 + 464, $l20);
$t27 = __loadI64($l5 + 136);
__storeI64($l5 + 456, $t27);
$t28 = __loadI64($l5 + 128);
__storeI64($l5 + 448, $t28);
__storeI64($l5 + 432, 1);
$t29 = F76::run(($l5 + 448) & 0xFFFFFFFF, ($l5 + 424) & 0xFFFFFFFF);
$l2 = $t29;
do {
$t30 = ($l20 < 1);
if ($t30) { break 1; }
F61::run(($l5 + 448) & 0xFFFFFFFF);
} while (false);
$t31 = F1015::run(($l5 + 720) & 0xFFFFFFFF, 0.0);
$l24 = $t31;
$t32 = __loadI64($l5 + 736);
$l20 = $t32;
do {
$t33 = (($l2 & 1) === 0);
if ($t33) { break 1; }
do {
$t34 = ($l20 < 1);
if ($t34) { break 1; }
F61::run(($l5 + 720) & 0xFFFFFFFF);
} while (false);
$l24 = __fdiv($l24, (100.0));
break 5;
} while (false);
$t35 = ($l20 > 0);
if ($t35) { break 3; }
break 4;
} while (false);
__storeI64($l0 + 16, $l14);
__storeI64($l0 + 8, $l13);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l15);
$__bloodpdfEngineG0 = ($l5 + 1024) & 0xFFFFFFFF;
return;
} while (false);
F41::run(987732460, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F61::run(($l5 + 720) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t36 = __loadI64($l3 + 1344);
$l25 = (int)(__ltu64($l16, $t36));
$t37 = $l25;
if ($t37) { break 1; }
$l26 = 0;
$l23 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t38 = ($l23 === 4294967295);
if ($t38) { break 3; }
$t39 = !__ltu64($l23, $l7);
if ($t39) { break 3; }
$t40 = ($l26 > 31);
if ($t40) { break 3; }
__storeI64($l5 + 904, 0);
__storeI64($l5 + 896, 5);
__storeI32($l5 + 892, 0);
__storeI32($l5 + 888, 270787);
F1005::run(($l5 + 968) & 0xFFFFFFFF, $l1, $l23, ($l5 + 888) & 0xFFFFFFFF);
do {
do {
$t41 = __loadI328U($l5 + 968);
$t42 = ($t41 === 0);
if ($t42) { break 1; }
$t43 = __loadI64($l11 + 16);
__storeI64($l5 + 1016, $t43);
$t44 = __loadI64($l11 + 8);
__storeI64($l5 + 1008, $t44);
$t45 = __loadI64($l11);
__storeI64($l5 + 1000, $t45);
F1008::run(($l5 + 792) & 0xFFFFFFFF, ($l5 + 1000) & 0xFFFFFFFF);
do {
$t46 = __loadI64($l5 + 1016);
$t47 = ($t46 < 1);
if ($t47) { break 1; }
F61::run(($l5 + 1000) & 0xFFFFFFFF);
} while (false);
$t48 = __loadI64($l5 + 808);
$l27 = $t48;
$t49 = __loadI64($l5 + 800);
$l28 = $t49;
$l20 = $l28;
$t50 = __loadI32($l5 + 792);
$l29 = $t50;
$l2 = $l29;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t51 = ($l20 === 0);
if ($t51) { break 2; }
do {
$t52 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l16 = $t52;
$t53 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l22 = (int)(($l16 < -6917529027641081856));
$t54 = ((($l22) ? ((__shru64($l16, 56)) & 31) : $t53) !== 5);
if ($t54) { break 1; }
$t55 = __loadI32($l2);
$t56 = F20::run(($l22) ? $l2 : $t55, 266142, 5);
$t57 = $t56;
if ($t57) { break 1; }
$l30 = ($l2 + 24) & 0xFFFFFFFF;
F59::run(($l5 + 104) & 0xFFFFFFFF, $l30);
$t58 = __loadI64($l5 + 120);
$l19 = $t58;
__storeI64($l5 + 880, $l19);
$t59 = __loadI64($l5 + 112);
__storeI64($l5 + 872, $t59);
$t60 = __loadI64($l5 + 104);
__storeI64($l5 + 864, $t60);
F1006::run(($l5 + 80) & 0xFFFFFFFF, ($l5 + 864) & 0xFFFFFFFF);
__storeI32($l5 + 772, 0);
$t61 = __loadI64($l5 + 96);
$l16 = $t61;
__storeI64($l5 + 784, $l16);
$t62 = __loadI64($l5 + 88);
$l21 = $t62;
__storeI64($l5 + 776, $l21);
$t63 = __loadI32($l5 + 80);
$l31 = $t63;
__storeI32($l5 + 768, $l31);
do {
$t64 = ($l19 < 1);
if ($t64) { break 1; }
F61::run(($l5 + 864) & 0xFFFFFFFF);
} while (false);
$l22 = 1;
do {
$l32 = (int)(($l16 < -6917529027641081856));
$t65 = ((($l32) ? ((__shru64($l16, 56)) & 31) : $l21) !== 12);
if ($t65) { break 1; }
$t66 = F20::run(($l32) ? (($l5 + 768) & 0xFFFFFFFF) : $l31, 266094, 12);
$l22 = (int)(($t66 !== 0));
} while (false);
do {
$t67 = ($l16 < 1);
if ($t67) { break 1; }
F61::run(($l5 + 768) & 0xFFFFFFFF);
} while (false);
$t68 = ($l22 === 0);
if ($t68) { break 1; }
$t69 = F1010::run($l30, $l4);
$l16 = $t69;
$t70 = (($l16 & 255) === 1);
if ($t70) { break 5; }
} while (false);
$l20 = __add64($l20, -1);
$l2 = ($l2 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F417::run($l29, $l28, $l27);
} while (false);
__storeI64($l5 + 856, 0);
__storeI64($l5 + 848, 5);
__storeI32($l5 + 844, 0);
__storeI32($l5 + 840, 266142);
F1005::run(($l5 + 912) & 0xFFFFFFFF, $l1, $l23, ($l5 + 840) & 0xFFFFFFFF);
do {
$t71 = __loadI328U($l5 + 912);
$t72 = ($t71 === 0);
if ($t72) { break 1; }
$t73 = __loadI64($l10 + 16);
__storeI64($l5 + 960, $t73);
$t74 = __loadI64($l10 + 8);
__storeI64($l5 + 952, $t74);
$t75 = __loadI64($l10);
__storeI64($l5 + 944, $t75);
F59::run(($l5 + 56) & 0xFFFFFFFF, ($l5 + 944) & 0xFFFFFFFF);
$t76 = __loadI64($l5 + 72);
$l16 = $t76;
__storeI64($l5 + 832, $l16);
$t77 = __loadI64($l5 + 64);
__storeI64($l5 + 824, $t77);
$t78 = __loadI64($l5 + 56);
__storeI64($l5 + 816, $t78);
F1006::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 816) & 0xFFFFFFFF);
__storeI32($l5 + 748, 0);
$t79 = __loadI64($l5 + 48);
$l20 = $t79;
__storeI64($l5 + 760, $l20);
$t80 = __loadI64($l5 + 40);
$l19 = $t80;
__storeI64($l5 + 752, $l19);
$t81 = __loadI32($l5 + 32);
$l22 = $t81;
__storeI32($l5 + 744, $l22);
do {
$t82 = ($l16 < 1);
if ($t82) { break 1; }
F61::run(($l5 + 816) & 0xFFFFFFFF);
} while (false);
$l2 = 1;
do {
$l30 = (int)(($l20 < -6917529027641081856));
$t83 = ((($l30) ? ((__shru64($l20, 56)) & 31) : $l19) !== 12);
if ($t83) { break 1; }
$t84 = F20::run(($l30) ? (($l5 + 744) & 0xFFFFFFFF) : $l22, 266094, 12);
$l2 = (int)(($t84 !== 0));
} while (false);
do {
$t85 = ($l20 < 1);
if ($t85) { break 1; }
F61::run(($l5 + 744) & 0xFFFFFFFF);
} while (false);
do {
$t86 = ($l2 === 0);
if ($t86) { break 1; }
$t87 = F1010::run(($l5 + 944) & 0xFFFFFFFF, $l4);
$l20 = $t87;
do {
$t88 = __loadI64($l5 + 960);
$t89 = ($t88 < 1);
if ($t89) { break 1; }
F61::run(($l5 + 944) & 0xFFFFFFFF);
} while (false);
$t90 = (($l20 & 255) !== 1);
if ($t90) { break 2; }
$l30 = ((__shru64($l20, 8)) & 0xFFFFFFFF);
break 7;
} while (false);
$t91 = __loadI64($l5 + 960);
$t92 = ($t91 < 1);
if ($t92) { break 1; }
F61::run(($l5 + 944) & 0xFFFFFFFF);
} while (false);
$l26 = ($l26 + 1) & 0xFFFFFFFF;
$t93 = __loadI32((($l17 + (__mul32($l23, 28))) & 0xFFFFFFFF));
$l23 = $t93;
continue 2;
} while (false);
break;
}
F417::run($l29, $l28, $l27);
$l30 = ((__shru64($l16, 8)) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t94 = __loadI64($l3 + 264);
$t95 = __loadI32($l3 + 1336);
$t96 = __loadI32((($t95 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t96;
$t97 = !__ltu64($l2, $t94);
if ($t97) { break 1; }
$t98 = __loadI32($l3 + 256);
$t99 = __loadI32((($t98 + (__mul32($l2, 2936))) & 0xFFFFFFFF) + 2844);
$l30 = $t99;
break 3;
} while (false);
F41::run(435334018, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l30 = $l4;
} while (false);
__storeI64($l5 + 712, 0);
__storeI64($l5 + 704, 5);
__storeI32($l5 + 700, 0);
__storeI32($l5 + 696, 268706);
__storeI64($l5 + 688, 0);
__storeI64($l5 + 680, 1);
__storeI32($l5 + 676, 0);
__storeI32($l5 + 672, 301284);
do {
do {
do {
$t100 = $l25;
if ($t100) { break 1; }
__storeI64($l5 + 416, 0);
__storeI64($l5 + 408, 10);
__storeI32($l5 + 404, 0);
__storeI32($l5 + 400, 266120);
F1005::run(($l5 + 608) & 0xFFFFFFFF, $l1, $l6, ($l5 + 400) & 0xFFFFFFFF);
do {
$t101 = __loadI328U($l5 + 608);
$t102 = ($t101 === 0);
if ($t102) { break 1; }
do {
$t103 = __loadI64($l5 + 712);
$t104 = ($t103 < 1);
if ($t104) { break 1; }
F61::run(($l5 + 696) & 0xFFFFFFFF);
} while (false);
$t105 = __loadI64($l9 + 16);
__storeI64($l5 + 712, $t105);
$t106 = __loadI64($l9 + 8);
__storeI64($l5 + 704, $t106);
$t107 = __loadI64($l9);
__storeI64($l5 + 696, $t107);
} while (false);
__storeI64($l5 + 392, 0);
__storeI64($l5 + 384, 12);
__storeI32($l5 + 380, 0);
__storeI32($l5 + 376, 262912);
F1005::run(($l5 + 576) & 0xFFFFFFFF, $l1, $l6, ($l5 + 376) & 0xFFFFFFFF);
do {
$t108 = __loadI328U($l5 + 576);
$t109 = ($t108 === 0);
if ($t109) { break 1; }
do {
$t110 = __loadI64($l5 + 688);
$t111 = ($t110 < 1);
if ($t111) { break 1; }
F61::run(($l5 + 672) & 0xFFFFFFFF);
} while (false);
$t112 = __loadI64($l8 + 16);
__storeI64($l5 + 688, $t112);
$t113 = __loadI64($l8 + 8);
__storeI64($l5 + 680, $t113);
$t114 = __loadI64($l8);
__storeI64($l5 + 672, $t114);
} while (false);
__storeI64($l5 + 368, 0);
__storeI64($l5 + 360, 5);
__storeI32($l5 + 356, 0);
__storeI32($l5 + 352, 270787);
F1005::run(($l5 + 520) & 0xFFFFFFFF, $l1, $l6, ($l5 + 352) & 0xFFFFFFFF);
$t115 = __loadI328U($l5 + 520);
$t116 = ($t115 === 0);
if ($t116) { break 3; }
$t117 = __loadI64($l12 + 16);
__storeI64($l5 + 568, $t117);
$t118 = __loadI64($l12 + 8);
__storeI64($l5 + 560, $t118);
$t119 = __loadI64($l12);
__storeI64($l5 + 552, $t119);
F1008::run(($l5 + 968) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF);
do {
$t120 = __loadI64($l5 + 568);
$t121 = ($t120 < 1);
if ($t121) { break 1; }
F61::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t122 = __loadI64($l5 + 984);
$l19 = $t122;
$t123 = __loadI64($l5 + 976);
$l21 = $t123;
$l20 = $l21;
$t124 = __loadI32($l5 + 968);
$l6 = $t124;
$l2 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t125 = ($l20 === 0);
if ($t125) { break 3; }
do {
$t126 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l16 = $t126;
$t127 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l22 = (int)(($l16 < -6917529027641081856));
$l16 = __add64((($l22) ? ((__shru64($l16, 56)) & 31) : $t127), -10);
$t128 = __ltu64(2, $l16);
if ($t128) { break 1; }
$l23 = ($l2 + 24) & 0xFFFFFFFF;
do {
do {
$t129 = ($l16 & 0xFFFFFFFF);
if ($t129 === 0) { break 1; } elseif ($t129 === 1) { break 3; } elseif ($t129 === 2) { break 2; } else { break 1; }
} while (false);
$t130 = __loadI32($l2);
$t131 = F20::run(($l22) ? $l2 : $t130, 266120, 10);
$t132 = $t131;
if ($t132) { break 2; }
$t133 = __loadI64($l23 + 16);
$l16 = $t133;
__storeI64($l5 + 240, $l16);
$t134 = __loadI64($l23 + 8);
__storeI64($l5 + 232, $t134);
$t135 = __loadI64($l23);
__storeI64($l5 + 224, $t135);
do {
do {
$t136 = ($l16 > 0);
if ($t136) { break 1; }
$t137 = ($l16 !== -5764607523034234880);
if ($t137) { break 2; }
} while (false);
F179::run(($l5 + 224) & 0xFFFFFFFF);
} while (false);
do {
$t138 = __loadI64($l5 + 712);
$t139 = ($t138 < 1);
if ($t139) { break 1; }
F61::run(($l5 + 696) & 0xFFFFFFFF);
} while (false);
$t140 = __loadI64($l5 + 240);
__storeI64($l5 + 712, $t140);
$t141 = __loadI64($l5 + 232);
__storeI64($l5 + 704, $t141);
$t142 = __loadI64($l5 + 224);
__storeI64($l5 + 696, $t142);
break 2;
} while (false);
$t143 = __loadI32($l2);
$t144 = F20::run(($l22) ? $l2 : $t143, 262912, 12);
$t145 = $t144;
if ($t145) { break 1; }
$t146 = __loadI64($l23 + 16);
$l16 = $t146;
__storeI64($l5 + 216, $l16);
$t147 = __loadI64($l23 + 8);
__storeI64($l5 + 208, $t147);
$t148 = __loadI64($l23);
__storeI64($l5 + 200, $t148);
do {
do {
$t149 = ($l16 > 0);
if ($t149) { break 1; }
$t150 = ($l16 !== -5764607523034234880);
if ($t150) { break 2; }
} while (false);
F179::run(($l5 + 200) & 0xFFFFFFFF);
} while (false);
do {
$t151 = __loadI64($l5 + 688);
$t152 = ($t151 < 1);
if ($t152) { break 1; }
F61::run(($l5 + 672) & 0xFFFFFFFF);
} while (false);
$t153 = __loadI64($l5 + 216);
__storeI64($l5 + 688, $t153);
$t154 = __loadI64($l5 + 208);
__storeI64($l5 + 680, $t154);
$t155 = __loadI64($l5 + 200);
__storeI64($l5 + 672, $t155);
} while (false);
$l20 = __add64($l20, -1);
$l2 = ($l2 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1003::run(($l5 + 640) & 0xFFFFFFFF, $l3, $l6);
$t156 = __loadI328U($l5 + 640);
$t157 = ($t156 === 0);
if ($t157) { break 2; }
$t158 = __loadI64($l5 + 664);
$l19 = $t158;
$t159 = __loadI64($l5 + 656);
$l21 = $t159;
$l20 = $l21;
$t160 = __loadI32($l5 + 648);
$l6 = $t160;
$l2 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t161 = ($l20 === 0);
if ($t161) { break 2; }
do {
$t162 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l16 = $t162;
$t163 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l22 = (int)(($l16 < -6917529027641081856));
$l16 = __add64((($l22) ? ((__shru64($l16, 56)) & 31) : $t163), -10);
$t164 = __ltu64(2, $l16);
if ($t164) { break 1; }
$l23 = ($l2 + 24) & 0xFFFFFFFF;
do {
do {
$t165 = ($l16 & 0xFFFFFFFF);
if ($t165 === 0) { break 1; } elseif ($t165 === 1) { break 3; } elseif ($t165 === 2) { break 2; } else { break 1; }
} while (false);
$t166 = __loadI32($l2);
$t167 = F20::run(($l22) ? $l2 : $t166, 266120, 10);
$t168 = $t167;
if ($t168) { break 2; }
$t169 = __loadI64($l23 + 16);
$l16 = $t169;
__storeI64($l5 + 288, $l16);
$t170 = __loadI64($l23 + 8);
__storeI64($l5 + 280, $t170);
$t171 = __loadI64($l23);
__storeI64($l5 + 272, $t171);
do {
do {
$t172 = ($l16 > 0);
if ($t172) { break 1; }
$t173 = ($l16 !== -5764607523034234880);
if ($t173) { break 2; }
} while (false);
F179::run(($l5 + 272) & 0xFFFFFFFF);
} while (false);
do {
$t174 = __loadI64($l5 + 712);
$t175 = ($t174 < 1);
if ($t175) { break 1; }
F61::run(($l5 + 696) & 0xFFFFFFFF);
} while (false);
$t176 = __loadI64($l5 + 288);
__storeI64($l5 + 712, $t176);
$t177 = __loadI64($l5 + 280);
__storeI64($l5 + 704, $t177);
$t178 = __loadI64($l5 + 272);
__storeI64($l5 + 696, $t178);
break 2;
} while (false);
$t179 = __loadI32($l2);
$t180 = F20::run(($l22) ? $l2 : $t179, 262912, 12);
$t181 = $t180;
if ($t181) { break 1; }
$t182 = __loadI64($l23 + 16);
$l16 = $t182;
__storeI64($l5 + 264, $l16);
$t183 = __loadI64($l23 + 8);
__storeI64($l5 + 256, $t183);
$t184 = __loadI64($l23);
__storeI64($l5 + 248, $t184);
do {
do {
$t185 = ($l16 > 0);
if ($t185) { break 1; }
$t186 = ($l16 !== -5764607523034234880);
if ($t186) { break 2; }
} while (false);
F179::run(($l5 + 248) & 0xFFFFFFFF);
} while (false);
do {
$t187 = __loadI64($l5 + 688);
$t188 = ($t187 < 1);
if ($t188) { break 1; }
F61::run(($l5 + 672) & 0xFFFFFFFF);
} while (false);
$t189 = __loadI64($l5 + 264);
__storeI64($l5 + 688, $t189);
$t190 = __loadI64($l5 + 256);
__storeI64($l5 + 680, $t190);
$t191 = __loadI64($l5 + 248);
__storeI64($l5 + 672, $t191);
} while (false);
$l20 = __add64($l20, -1);
$l2 = ($l2 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F417::run($l6, $l21, $l19);
} while (false);
$t192 = F1010::run(($l5 + 696) & 0xFFFFFFFF, $l30);
$l20 = $t192;
$l22 = ((__shru64($l20, 8)) & 0xFFFFFFFF);
do {
$t193 = __loadI64($l5 + 712);
$t194 = ($t193 < 1);
if ($t194) { break 1; }
F61::run(($l5 + 696) & 0xFFFFFFFF);
} while (false);
$l23 = (int)((($l20 & 255) === 0));
$l2 = ($l23) ? 4294967295 : ($l22 >> (24 & 31));
F1013::run(($l5 + 16) & 0xFFFFFFFF, ($l5 + 672) & 0xFFFFFFFF);
$t195 = __loadI64($l5 + 24);
$l20 = $t195;
$t196 = __loadI64($l5 + 16);
$l16 = $t196;
do {
$t197 = __loadI64($l5 + 688);
$t198 = ($t197 < 1);
if ($t198) { break 1; }
F61::run(($l5 + 672) & 0xFFFFFFFF);
} while (false);
$t199 = F1234::run(((($l16 === 0)) ? (1.0) : (\unpack('e', \pack('q', $l20))[1])) * ((float)($l2 & 255)));
$l6 = $t199;
do {
$t200 = __ltu64($l13, $l14);
if ($t200) { break 1; }
$t201 = ($l13 === -1);
if ($t201) { break 4; }
F68::run($l5, $l15, $l13, $l14, 40, 1975464921);
$t202 = __loadI32($l5);
$l15 = $t202;
$t203 = __loadI64($l5 + 8);
$l14 = $t203;
} while (false);
$l2 = ($l15 + (__mul32((($l13 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeI64($l2 + 8, 0);
__storeF64($l2, (($l24 < (0.0))) ? (0.0) : ((($l24 > (1.0))) ? (1.0) : $l24));
__storeI64($l2 + 16, 0);
__storeI64($l2 + 24, 0);
__storeI328($l2 + 38, 0);
__storeI3216($l2 + 36, 0);
__storeI328($l2 + 35, $l6);
__storeI328($l2 + 34, ($l23) ? 0 : ($l22 >> (16 & 31)));
__storeI328($l2 + 33, ($l23) ? 0 : (($l22 & 65280) >> (8 & 31)));
__storeI328($l2 + 32, ($l23) ? 0 : $l22);
$l13 = __add64($l13, 1);
} while (false);
$t204 = __loadI32($l18 + 8);
$l6 = $t204;
continue 1;
}
} while (false);
F44::run(987732460, 177);
throw new \RuntimeException('wasm trap: unreachable');
}
}
