<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1678 {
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
$l18 = 0.0;
$l19 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 1136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F59::run(($l5 + 648) & 0xFFFFFFFF, $l0);
$t0 = __loadI64($l5 + 664);
$l6 = $t0;
__storeI64($l5 + 1024, $l6);
$t1 = __loadI64($l5 + 656);
__storeI64($l5 + 1016, $t1);
$t2 = __loadI64($l5 + 648);
__storeI64($l5 + 1008, $t2);
F60::run(($l5 + 624) & 0xFFFFFFFF, ($l5 + 1008) & 0xFFFFFFFF);
$t3 = __loadI64($l5 + 640);
$l7 = $t3;
$t4 = __loadI64($l5 + 632);
$l8 = $t4;
$t5 = __loadI32($l5 + 628);
$l0 = $t5;
$t6 = __loadI32($l5 + 624);
$l9 = $t6;
do {
$t7 = ($l6 < 1);
if ($t7) { break 1; }
F61::run(($l5 + 1008) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 1128, $l7);
__storeI64($l5 + 1120, $l8);
__storeI32($l5 + 1116, $l0);
__storeI32($l5 + 1112, $l9);
__storeI64($l5 + 1000, 0);
__storeI64($l5 + 992, 1);
__storeI32($l5 + 988, 0);
__storeI32($l5 + 984, 302742);
do {
do {
do {
$t8 = F165::run(($l5 + 1112) & 0xFFFFFFFF, ($l5 + 984) & 0xFFFFFFFF);
$t9 = (($t8 & 1) === 0);
if ($t9) { break 1; }
__storeI64($l5 + 976, 0);
__storeI64($l5 + 968, 1);
__storeI32($l5 + 964, 0);
__storeI32($l5 + 960, 302356);
$t10 = F76::run(($l5 + 1112) & 0xFFFFFFFF, ($l5 + 960) & 0xFFFFFFFF);
$t11 = (($t10 & 1) === 0);
if ($t11) { break 1; }
$l7 = (($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $l8;
$l8 = __add64($l7, -1);
$t12 = __ltu64($l7, $l8);
if ($t12) { break 2; }
F78::run(($l5 + 600) & 0xFFFFFFFF, ($l5 + 1112) & 0xFFFFFFFF, 1, $l8);
$t13 = __loadI64($l5 + 616);
__storeI64($l5 + 952, $t13);
$t14 = __loadI64($l5 + 608);
__storeI64($l5 + 944, $t14);
$t15 = __loadI64($l5 + 600);
__storeI64($l5 + 936, $t15);
F59::run(($l5 + 576) & 0xFFFFFFFF, ($l5 + 936) & 0xFFFFFFFF);
$t16 = __loadI64($l5 + 592);
$l7 = $t16;
$t17 = __loadI64($l5 + 584);
$l8 = $t17;
$t18 = __loadI32($l5 + 580);
$l0 = $t18;
$t19 = __loadI32($l5 + 576);
$l9 = $t19;
do {
$t20 = __loadI64($l5 + 952);
$t21 = ($t20 < 1);
if ($t21) { break 1; }
F61::run(($l5 + 936) & 0xFFFFFFFF);
} while (false);
do {
$t22 = __loadI64($l5 + 1128);
$t23 = ($t22 < 1);
if ($t23) { break 1; }
F61::run(($l5 + 1112) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 1128, $l7);
__storeI64($l5 + 1120, $l8);
__storeI32($l5 + 1116, $l0);
__storeI32($l5 + 1112, $l9);
} while (false);
do {
$l6 = (__shru64($l7, 56)) & 31;
$t24 = (((($l7 < -6917529027641081856)) ? $l6 : $l8) !== 0);
if ($t24) { break 1; }
do {
$t25 = ($l7 < 1);
if ($t25) { break 1; }
F61::run(($l5 + 1112) & 0xFFFFFFFF);
} while (false);
$l0 = $l3 ^ 1;
break 3;
} while (false);
do {
do {
do {
$t26 = $l3 & 1;
if ($t26) { break 1; }
__storeI64($l5 + 928, 0);
__storeI64($l5 + 920, 17);
__storeI32($l5 + 916, 0);
__storeI32($l5 + 912, 288682);
$t27 = F1018::run(($l5 + 912) & 0xFFFFFFFF, ($l5 + 1112) & 0xFFFFFFFF);
$t28 = $t27 & 1;
if ($t28) { break 2; }
$t29 = __loadI64($l5 + 1128);
$l7 = $t29;
$l6 = (__shru64($l7, 56)) & 31;
$t30 = __loadI64($l5 + 1120);
$l8 = $t30;
} while (false);
$l0 = (int)(($l7 < -6917529027641081856));
$l8 = ($l0) ? $l6 : $l8;
$t31 = ($l8 !== 10);
if ($t31) { break 2; }
$t32 = __loadI32($l5 + 1112);
$t33 = F20::run(($l0) ? (($l5 + 1112) & 0xFFFFFFFF) : $t32, 270628, 10);
$t34 = $t33;
if ($t34) { break 2; }
$l0 = 0;
$t35 = ($l7 < 1);
if ($t35) { break 4; }
F61::run(($l5 + 1112) & 0xFFFFFFFF);
break 4;
} while (false);
$l0 = 1;
$t36 = __loadI64($l5 + 1128);
$t37 = ($t36 < 1);
if ($t37) { break 3; }
F61::run(($l5 + 1112) & 0xFFFFFFFF);
break 3;
} while (false);
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = 0;
$l0 = 0;
$l14 = 0;
$l7 = 0;
$l15 = 0;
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
do {
do {
do {
do {
do {
do {
$t38 = !__ltu64($l7, $l8);
if ($t38) { break 1; }
do {
$t39 = __loadI32($l5 + 1112);
$t40 = __loadI64($l5 + 1128);
$l16 = (($t40 < -6917529027641081856)) ? (($l5 + 1112) & 0xFFFFFFFF) : $t39;
$t41 = __loadI328U((($l16 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t41;
$t42 = ($l9 !== 40);
if ($t42) { break 1; }
$l9 = ($l0 + 1) & 0xFFFFFFFF;
$t43 = (__s32($l9) < __s32($l0));
if ($t43) { break 3; }
$l7 = __add64($l7, 1);
$l0 = $l9;
continue 19;
} while (false);
do {
$t44 = ($l9 !== 41);
if ($t44) { break 1; }
$t45 = (__s32($l0) < __s32(1));
if ($t45) { break 1; }
$l7 = __add64($l7, 1);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
continue 19;
} while (false);
do {
$t46 = $l0;
if ($t46) { break 1; }
do {
do {
do {
do {
do {
$t47 = ($l9 + 4294967236) & 0xFFFFFFFF;
if ($t47 === 0) { break 2; } elseif ($t47 === 1) { break 5; } elseif ($t47 === 2) { break 1; } else { break 6; }
} while (false);
$l17 = __add64($l7, 1);
$t48 = !__ltu64($l17, $l8);
if ($t48) { break 2; }
$t49 = __loadI328U((($l16 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t50 = ($t49 !== 61);
if ($t50) { break 2; }
F78::run(($l5 + 56) & 0xFFFFFFFF, ($l5 + 1112) & 0xFFFFFFFF, $l14, $l7);
$t51 = __loadI64($l5 + 72);
__storeI64($l5 + 904, $t51);
$t52 = __loadI64($l5 + 64);
__storeI64($l5 + 896, $t52);
$t53 = __loadI64($l5 + 56);
__storeI64($l5 + 888, $t53);
F59::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 888) & 0xFFFFFFFF);
$t54 = __loadI64($l5 + 48);
$l14 = $t54;
$t55 = __loadI64($l5 + 40);
$l17 = $t55;
$t56 = __loadI32($l5 + 36);
$l9 = $t56;
$t57 = __loadI32($l5 + 32);
$l16 = $t57;
do {
$t58 = __loadI64($l5 + 904);
$t59 = ($t58 < 1);
if ($t59) { break 1; }
F61::run(($l5 + 888) & 0xFFFFFFFF);
} while (false);
do {
$t60 = __ltu64($l6, $l11);
if ($t60) { break 1; }
F68::run(($l5 + 16) & 0xFFFFFFFF, $l10, $l6, $l11, 24, 1638833909);
$t61 = __loadI32($l5 + 16);
$l10 = $t61;
$t62 = __loadI64($l5 + 24);
$l11 = $t62;
} while (false);
$l0 = ($l10 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l0 + 16, $l14);
__storeI64($l0 + 8, $l17);
__storeI32($l0 + 4, $l9);
__storeI32($l0, $l16);
do {
$t63 = __ltu64($l13, $l15);
if ($t63) { break 1; }
$t64 = ($l13 === -1);
if ($t64) { break 9; }
F68::run($l5, $l12, $l13, $l15, 1, 1638833909);
$t65 = __loadI32($l5);
$l12 = $t65;
$t66 = __loadI64($l5 + 8);
$l15 = $t66;
} while (false);
$l6 = __add64($l6, 1);
__storeI328((($l12 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF), 1);
break 21;
} while (false);
$l17 = __add64($l7, 1);
$t67 = !__ltu64($l17, $l8);
if ($t67) { break 2; }
$t68 = __loadI328U((($l16 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t69 = ($t68 !== 61);
if ($t69) { break 2; }
F78::run(($l5 + 216) & 0xFFFFFFFF, ($l5 + 1112) & 0xFFFFFFFF, $l14, $l7);
$t70 = __loadI64($l5 + 232);
__storeI64($l5 + 880, $t70);
$t71 = __loadI64($l5 + 224);
__storeI64($l5 + 872, $t71);
$t72 = __loadI64($l5 + 216);
__storeI64($l5 + 864, $t72);
F59::run(($l5 + 192) & 0xFFFFFFFF, ($l5 + 864) & 0xFFFFFFFF);
$t73 = __loadI64($l5 + 208);
$l14 = $t73;
$t74 = __loadI64($l5 + 200);
$l17 = $t74;
$t75 = __loadI32($l5 + 196);
$l9 = $t75;
$t76 = __loadI32($l5 + 192);
$l16 = $t76;
do {
$t77 = __loadI64($l5 + 880);
$t78 = ($t77 < 1);
if ($t78) { break 1; }
F61::run(($l5 + 864) & 0xFFFFFFFF);
} while (false);
do {
$t79 = __ltu64($l6, $l11);
if ($t79) { break 1; }
F68::run(($l5 + 176) & 0xFFFFFFFF, $l10, $l6, $l11, 24, 1638833909);
$t80 = __loadI32($l5 + 176);
$l10 = $t80;
$t81 = __loadI64($l5 + 184);
$l11 = $t81;
} while (false);
$l0 = ($l10 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l0 + 16, $l14);
__storeI64($l0 + 8, $l17);
__storeI32($l0 + 4, $l9);
__storeI32($l0, $l16);
do {
$t82 = __ltu64($l13, $l15);
if ($t82) { break 1; }
$t83 = ($l13 === -1);
if ($t83) { break 9; }
F68::run(($l5 + 160) & 0xFFFFFFFF, $l12, $l13, $l15, 1, 1638833909);
$t84 = __loadI32($l5 + 160);
$l12 = $t84;
$t85 = __loadI64($l5 + 168);
$l15 = $t85;
} while (false);
$l6 = __add64($l6, 1);
__storeI328((($l12 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF), 2);
break 20;
} while (false);
F78::run(($l5 + 136) & 0xFFFFFFFF, ($l5 + 1112) & 0xFFFFFFFF, $l14, $l7);
$t86 = __loadI64($l5 + 152);
__storeI64($l5 + 856, $t86);
$t87 = __loadI64($l5 + 144);
__storeI64($l5 + 848, $t87);
$t88 = __loadI64($l5 + 136);
__storeI64($l5 + 840, $t88);
F59::run(($l5 + 112) & 0xFFFFFFFF, ($l5 + 840) & 0xFFFFFFFF);
$t89 = __loadI64($l5 + 128);
$l7 = $t89;
$t90 = __loadI64($l5 + 120);
$l14 = $t90;
$t91 = __loadI32($l5 + 116);
$l9 = $t91;
$t92 = __loadI32($l5 + 112);
$l16 = $t92;
do {
$t93 = __loadI64($l5 + 856);
$t94 = ($t93 < 1);
if ($t94) { break 1; }
F61::run(($l5 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t95 = __ltu64($l6, $l11);
if ($t95) { break 1; }
F68::run(($l5 + 96) & 0xFFFFFFFF, $l10, $l6, $l11, 24, 1638833909);
$t96 = __loadI32($l5 + 96);
$l10 = $t96;
$t97 = __loadI64($l5 + 104);
$l11 = $t97;
} while (false);
$l0 = ($l10 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l14);
__storeI32($l0 + 4, $l9);
__storeI32($l0, $l16);
do {
$t98 = __ltu64($l13, $l15);
if ($t98) { break 1; }
$t99 = ($l13 === -1);
if ($t99) { break 9; }
F68::run(($l5 + 80) & 0xFFFFFFFF, $l12, $l13, $l15, 1, 1638833909);
$t100 = __loadI32($l5 + 80);
$l12 = $t100;
$t101 = __loadI64($l5 + 88);
$l15 = $t101;
} while (false);
$l6 = __add64($l6, 1);
__storeI328((($l12 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF), 3);
$l13 = __add64($l13, 1);
$l0 = 0;
$l14 = $l17;
$l7 = $l17;
continue 21;
} while (false);
F78::run(($l5 + 296) & 0xFFFFFFFF, ($l5 + 1112) & 0xFFFFFFFF, $l14, $l7);
$t102 = __loadI64($l5 + 312);
__storeI64($l5 + 832, $t102);
$t103 = __loadI64($l5 + 304);
__storeI64($l5 + 824, $t103);
$t104 = __loadI64($l5 + 296);
__storeI64($l5 + 816, $t104);
F59::run(($l5 + 272) & 0xFFFFFFFF, ($l5 + 816) & 0xFFFFFFFF);
$t105 = __loadI64($l5 + 288);
$l7 = $t105;
$t106 = __loadI64($l5 + 280);
$l14 = $t106;
$t107 = __loadI32($l5 + 276);
$l9 = $t107;
$t108 = __loadI32($l5 + 272);
$l16 = $t108;
do {
$t109 = __loadI64($l5 + 832);
$t110 = ($t109 < 1);
if ($t110) { break 1; }
F61::run(($l5 + 816) & 0xFFFFFFFF);
} while (false);
do {
$t111 = __ltu64($l6, $l11);
if ($t111) { break 1; }
F68::run(($l5 + 256) & 0xFFFFFFFF, $l10, $l6, $l11, 24, 1638833909);
$t112 = __loadI32($l5 + 256);
$l10 = $t112;
$t113 = __loadI64($l5 + 264);
$l11 = $t113;
} while (false);
$l0 = ($l10 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l14);
__storeI32($l0 + 4, $l9);
__storeI32($l0, $l16);
do {
$t114 = __ltu64($l13, $l15);
if ($t114) { break 1; }
$t115 = ($l13 === -1);
if ($t115) { break 9; }
F68::run(($l5 + 240) & 0xFFFFFFFF, $l12, $l13, $l15, 1, 1638833909);
$t116 = __loadI32($l5 + 240);
$l12 = $t116;
$t117 = __loadI64($l5 + 248);
$l15 = $t117;
} while (false);
$l6 = __add64($l6, 1);
__storeI328((($l12 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF), 4);
$l13 = __add64($l13, 1);
$l0 = 0;
$l14 = $l17;
$l7 = $l17;
continue 20;
} while (false);
F78::run(($l5 + 376) & 0xFFFFFFFF, ($l5 + 1112) & 0xFFFFFFFF, $l14, $l7);
$t118 = __loadI64($l5 + 392);
__storeI64($l5 + 808, $t118);
$t119 = __loadI64($l5 + 384);
__storeI64($l5 + 800, $t119);
$t120 = __loadI64($l5 + 376);
__storeI64($l5 + 792, $t120);
F59::run(($l5 + 352) & 0xFFFFFFFF, ($l5 + 792) & 0xFFFFFFFF);
$t121 = __loadI64($l5 + 368);
$l14 = $t121;
$t122 = __loadI64($l5 + 360);
$l17 = $t122;
$t123 = __loadI32($l5 + 356);
$l9 = $t123;
$t124 = __loadI32($l5 + 352);
$l16 = $t124;
do {
$t125 = __loadI64($l5 + 808);
$t126 = ($t125 < 1);
if ($t126) { break 1; }
F61::run(($l5 + 792) & 0xFFFFFFFF);
} while (false);
do {
$t127 = __ltu64($l6, $l11);
if ($t127) { break 1; }
F68::run(($l5 + 336) & 0xFFFFFFFF, $l10, $l6, $l11, 24, 1638833909);
$t128 = __loadI32($l5 + 336);
$l10 = $t128;
$t129 = __loadI64($l5 + 344);
$l11 = $t129;
} while (false);
$l0 = ($l10 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l0 + 16, $l14);
__storeI64($l0 + 8, $l17);
__storeI32($l0 + 4, $l9);
__storeI32($l0, $l16);
do {
$t130 = __ltu64($l13, $l15);
if ($t130) { break 1; }
$t131 = ($l13 === -1);
if ($t131) { break 9; }
F68::run(($l5 + 320) & 0xFFFFFFFF, $l12, $l13, $l15, 1, 1638833909);
$t132 = __loadI32($l5 + 320);
$l12 = $t132;
$t133 = __loadI64($l5 + 328);
$l15 = $t133;
} while (false);
$l6 = __add64($l6, 1);
__storeI328((($l12 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF), 5);
$l14 = __add64($l7, 1);
break 18;
} while (false);
$l7 = __add64($l7, 1);
continue 18;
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
do {
do {
do {
$t134 = ($l13 === 0);
if ($t134) { break 1; }
F78::run(($l5 + 552) & 0xFFFFFFFF, ($l5 + 1112) & 0xFFFFFFFF, $l14, $l8);
$t135 = __loadI64($l5 + 568);
__storeI64($l5 + 784, $t135);
$t136 = __loadI64($l5 + 560);
__storeI64($l5 + 776, $t136);
$t137 = __loadI64($l5 + 552);
__storeI64($l5 + 768, $t137);
do {
$t138 = __loadI64($l5 + 1128);
$t139 = ($t138 < 1);
if ($t139) { break 1; }
F61::run(($l5 + 1112) & 0xFFFFFFFF);
} while (false);
F59::run(($l5 + 528) & 0xFFFFFFFF, ($l5 + 768) & 0xFFFFFFFF);
$t140 = __loadI64($l5 + 544);
$l7 = $t140;
$t141 = __loadI64($l5 + 536);
$l8 = $t141;
$t142 = __loadI32($l5 + 532);
$l9 = $t142;
$t143 = __loadI32($l5 + 528);
$l16 = $t143;
do {
$t144 = __loadI64($l5 + 784);
$t145 = ($t144 < 1);
if ($t145) { break 1; }
F61::run(($l5 + 768) & 0xFFFFFFFF);
} while (false);
do {
$t146 = __ltu64($l6, $l11);
if ($t146) { break 1; }
F68::run(($l5 + 512) & 0xFFFFFFFF, $l10, $l6, $l11, 24, 1638833909);
$t147 = __loadI32($l5 + 512);
$l10 = $t147;
$t148 = __loadI64($l5 + 520);
$l11 = $t148;
} while (false);
$l0 = ($l10 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l8);
__storeI32($l0 + 4, $l9);
__storeI32($l0, $l16);
$l7 = __add64($l6, 1);
$t149 = ($l13 !== 1);
if ($t149) { break 5; }
$t150 = ($l7 !== 2);
if ($t150) { break 5; }
F1679::run(($l5 + 1032) & 0xFFFFFFFF, $l10, $l1, $l2, $l4);
$t151 = __loadI328U($l5 + 1032);
$t152 = ($t151 !== 1);
if ($t152) { break 4; }
$t153 = __loadI328U($l5 + 1048);
$l0 = $t153;
$t154 = __loadF64($l5 + 1040);
$l18 = $t154;
F1679::run(($l5 + 1032) & 0xFFFFFFFF, ($l10 + 24) & 0xFFFFFFFF, $l1, $l2, $l4);
F69::run($l10, 2, $l11);
$t155 = __loadI328U($l5 + 1032);
$t156 = ($t155 !== 1);
if ($t156) { break 3; }
$t157 = __loadI328U($l5 + 1048);
$t158 = ($t157 ^ $l0) & 1;
if ($t158) { break 2; }
$l0 = 0;
$t159 = ($l15 === 0);
if ($t159) { break 33; }
F70::run($l12);
break 33;
} while (false);
do {
$t160 = ($l15 === 0);
if ($t160) { break 1; }
F70::run($l12);
} while (false);
F69::run($l10, $l6, $l11);
__storeI64($l5 + 752, 1);
__storeI32($l5 + 748, 0);
__storeI32($l5 + 744, 300383);
__storeI64($l5 + 760, 0);
F1507::run(($l5 + 496) & 0xFFFFFFFF, ($l5 + 1112) & 0xFFFFFFFF, ($l5 + 744) & 0xFFFFFFFF);
$t161 = __loadI64($l5 + 496);
$t162 = ($t161 !== 0);
if ($t162) { break 5; }
$t163 = __loadI64($l5 + 504);
$l6 = $t163;
F78::run(($l5 + 472) & 0xFFFFFFFF, ($l5 + 1112) & 0xFFFFFFFF, 0, $l6);
$t164 = __loadI64($l5 + 488);
__storeI64($l5 + 736, $t164);
$t165 = __loadI64($l5 + 480);
__storeI64($l5 + 728, $t165);
$t166 = __loadI64($l5 + 472);
__storeI64($l5 + 720, $t166);
F59::run(($l5 + 448) & 0xFFFFFFFF, ($l5 + 720) & 0xFFFFFFFF);
$t167 = __loadI64($l5 + 464);
$l7 = $t167;
$t168 = __loadI64($l5 + 456);
$l8 = $t168;
$t169 = __loadI32($l5 + 452);
$l9 = $t169;
$t170 = __loadI32($l5 + 448);
$l0 = $t170;
do {
$t171 = __loadI64($l5 + 736);
$t172 = ($t171 < 1);
if ($t172) { break 1; }
F61::run(($l5 + 720) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 1104, $l7);
__storeI64($l5 + 1096, $l8);
__storeI32($l5 + 1092, $l9);
__storeI32($l5 + 1088, $l0);
$l6 = __add64($l6, 1);
$t173 = ($l6 === 0);
if ($t173) { break 20; }
$t174 = __loadI64($l5 + 1128);
$l13 = $t174;
$t175 = __loadI64($l5 + 1120);
F78::run(($l5 + 424) & 0xFFFFFFFF, ($l5 + 1112) & 0xFFFFFFFF, $l6, (($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $t175);
$t176 = __loadI64($l5 + 440);
__storeI64($l5 + 712, $t176);
$t177 = __loadI64($l5 + 432);
__storeI64($l5 + 704, $t177);
$t178 = __loadI64($l5 + 424);
__storeI64($l5 + 696, $t178);
do {
$t179 = __loadI64($l5 + 1128);
$t180 = ($t179 < 1);
if ($t180) { break 1; }
F61::run(($l5 + 1112) & 0xFFFFFFFF);
} while (false);
F59::run(($l5 + 400) & 0xFFFFFFFF, ($l5 + 696) & 0xFFFFFFFF);
$t181 = __loadI64($l5 + 416);
$l6 = $t181;
$t182 = __loadI64($l5 + 408);
$l13 = $t182;
$t183 = __loadI32($l5 + 404);
$l9 = $t183;
$t184 = __loadI32($l5 + 400);
$l16 = $t184;
do {
$t185 = __loadI64($l5 + 712);
$t186 = ($t185 < 1);
if ($t186) { break 1; }
F61::run(($l5 + 696) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 1080, $l6);
__storeI64($l5 + 1072, $l13);
__storeI32($l5 + 1068, $l9);
__storeI32($l5 + 1064, $l16);
__storeI64($l5 + 688, 0);
__storeI64($l5 + 680, 174);
$l9 = 0;
__storeI32($l5 + 676, 0);
__storeI32($l5 + 672, 290457);
$t187 = F58::run(($l5 + 672) & 0xFFFFFFFF, ($l5 + 1088) & 0xFFFFFFFF);
$t188 = $t187;
if ($t188 === 0) { break 6; } elseif ($t188 === 1) { break 7; } elseif ($t188 === 2) { break 8; } elseif ($t188 === 3) { break 9; } elseif ($t188 === 4) { break 10; } elseif ($t188 === 5) { break 11; } elseif ($t188 === 6) { break 12; } elseif ($t188 === 7) { break 13; } elseif ($t188 === 8) { break 6; } elseif ($t188 === 9) { break 7; } elseif ($t188 === 10) { break 8; } elseif ($t188 === 11) { break 9; } elseif ($t188 === 12) { break 10; } elseif ($t188 === 13) { break 11; } else { break 24; }
} while (false);
$t189 = __loadF64($l5 + 1040);
$l1 = $t189;
$t190 = __loadI328U($l12);
$l0 = $t190;
do {
$t191 = ($l15 === 0);
if ($t191) { break 1; }
F70::run($l12);
} while (false);
$t192 = F1680::run($l18, $l0, $l1);
$l0 = $t192;
break 31;
} while (false);
$l0 = 0;
$t193 = ($l15 === 0);
if ($t193) { break 30; }
F70::run($l12);
break 30;
} while (false);
do {
$t194 = ($l15 === 0);
if ($t194) { break 1; }
F70::run($l12);
} while (false);
F69::run($l10, 2, $l11);
$l0 = 0;
break 29;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t195 = ($l13 !== 2);
if ($t195) { break 1; }
$t196 = ($l7 !== 3);
if ($t196) { break 2; }
$t197 = __loadI328U((($l12 + 1) & 0xFFFFFFFF));
$l16 = $t197;
$t198 = __loadI328U($l12);
$l9 = $t198;
do {
$t199 = ($l15 === 0);
if ($t199) { break 1; }
F70::run($l12);
} while (false);
$t200 = ($l9 + 4294967294) & 0xFFFFFFFF;
if ($t200 === 0) { break 3; } elseif ($t200 === 1) { break 4; } elseif ($t200 === 2) { break 3; } else { break 4; }
} while (false);
$t201 = ($l15 === 0);
if ($t201) { break 29; }
F70::run($l12);
break 29;
} while (false);
$t202 = ($l15 === 0);
if ($t202) { break 28; }
F70::run($l12);
break 28;
} while (false);
$l0 = ($l16 + 4294967294) & 0xFFFFFFFF;
$t203 = (($l9 & 253) !== 1);
if ($t203) { break 3; }
$l0 = (int)((($l0 & 253) !== 0));
break 2;
} while (false);
$l0 = 1;
$t204 = (($l9 & 253) !== 1);
if ($t204) { break 3; }
} while (false);
$t205 = (($l16 & 253) === 1);
if ($t205) { break 24; }
$t206 = $l0;
if ($t206) { break 2; }
break 24;
} while (false);
$t207 = ((($l0 & 4294967293) & 255) === 0);
if ($t207) { break 23; }
} while (false);
F69::run($l10, 3, $l11);
$l0 = 0;
break 28;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t208 = (($l3 & 1) === 0);
if ($t208) { break 1; }
$l9 = 0;
$t209 = __loadI64($l5 + 1128);
$l7 = $t209;
$t210 = __loadI64($l5 + 1120);
$l0 = (int)(($l7 < -6917529027641081856));
$l8 = __add64((($l0) ? ((__shru64($l7, 56)) & 31) : $t210), -5);
$t211 = __ltu64(6, $l8);
if ($t211) { break 6; }
$t212 = __loadI32($l5 + 1112);
$l0 = ($l0) ? (($l5 + 1112) & 0xFFFFFFFF) : $t212;
do {
$t213 = ($l8 & 0xFFFFFFFF);
if ($t213 === 0) { break 1; } elseif ($t213 === 1) { break 5; } elseif ($t213 === 2) { break 7; } elseif ($t213 === 3) { break 7; } elseif ($t213 === 4) { break 7; } elseif ($t213 === 5) { break 6; } elseif ($t213 === 6) { break 3; } else { break 1; }
} while (false);
$t214 = F20::run($l0, 269094, 5);
$t215 = ($t214 === 0);
if ($t215) { break 3; }
break 6;
} while (false);
$l0 = 0;
$t216 = __loadI64($l5 + 1128);
$t217 = ($t216 < 1);
if ($t217) { break 33; }
F61::run(($l5 + 1112) & 0xFFFFFFFF);
break 33;
} while (false);
$t218 = F20::run($l0, 269695, 11);
$t219 = $t218;
if ($t219) { break 4; }
} while (false);
do {
$t220 = ($l7 < 1);
if ($t220) { break 1; }
F61::run(($l5 + 1112) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l1 > (0.0)));
break 31;
} while (false);
$t221 = F20::run($l0, 264658, 6);
$t222 = $t221;
if ($t222) { break 2; }
$t223 = ($l7 < 1);
if ($t223) { break 3; }
F61::run(($l5 + 1112) & 0xFFFFFFFF);
break 3;
} while (false);
$t224 = F20::run($l0, 269664, 10);
$l9 = (int)(($t224 === 0));
} while (false);
do {
$t225 = ($l7 < 1);
if ($t225) { break 1; }
F61::run(($l5 + 1112) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t226 = ($l9 === 0);
if ($t226) { break 28; }
} while (false);
$l0 = ((int)(($l2 > (0.0)))) & $l4;
break 27;
} while (false);
F74::run(($l5 + 1032) & 0xFFFFFFFF, ($l5 + 1064) & 0xFFFFFFFF, 12.0, 12.0, $l1, $l2);
$t227 = __loadI328U($l5 + 1032);
$t228 = ($t227 !== 1);
if ($t228) { break 18; }
$t229 = __loadI328U($l5 + 1056);
$t230 = (($t229 & 255) !== 1);
if ($t230) { break 18; }
$t231 = __loadF64($l5 + 1040);
$l2 = $t231;
do {
$t232 = __loadI64($l5 + 1080);
$t233 = ($t232 < 1);
if ($t233) { break 1; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
} while (false);
do {
$t234 = ($l7 < 1);
if ($t234) { break 1; }
F61::run(($l5 + 1088) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l1 >= ($l2 + (-0.01))));
break 26;
} while (false);
F74::run(($l5 + 1032) & 0xFFFFFFFF, ($l5 + 1064) & 0xFFFFFFFF, 12.0, 12.0, $l1, $l2);
$t235 = __loadI328U($l5 + 1032);
$t236 = ($t235 !== 1);
if ($t236) { break 17; }
$t237 = __loadI328U($l5 + 1056);
$t238 = (($t237 & 255) !== 1);
if ($t238) { break 17; }
$t239 = __loadF64($l5 + 1040);
$l2 = $t239;
do {
$t240 = __loadI64($l5 + 1080);
$t241 = ($t240 < 1);
if ($t241) { break 1; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
} while (false);
do {
$t242 = ($l7 < 1);
if ($t242) { break 1; }
F61::run(($l5 + 1088) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l1 <= ($l2 + (0.01))));
break 25;
} while (false);
F74::run(($l5 + 1032) & 0xFFFFFFFF, ($l5 + 1064) & 0xFFFFFFFF, 12.0, 12.0, $l1, $l2);
$t243 = __loadI328U($l5 + 1032);
$t244 = ($t243 !== 1);
if ($t244) { break 16; }
$t245 = __loadI328U($l5 + 1056);
$t246 = (($t245 & 255) !== 1);
if ($t246) { break 16; }
$t247 = __loadF64($l5 + 1040);
$l2 = $t247;
do {
$t248 = __loadI64($l5 + 1080);
$t249 = ($t248 < 1);
if ($t249) { break 1; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
} while (false);
do {
$t250 = ($l7 < 1);
if ($t250) { break 1; }
F61::run(($l5 + 1088) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(((\abs(($l1 - $l2))) < (0.5)));
break 24;
} while (false);
do {
$t251 = $l4 & 1;
if ($t251) { break 1; }
do {
$t252 = __loadI64($l5 + 1080);
$t253 = ($t252 < 1);
if ($t253) { break 1; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t254 = ($l7 < 1);
if ($t254) { break 24; }
F61::run(($l5 + 1088) & 0xFFFFFFFF);
break 24;
} while (false);
F74::run(($l5 + 1032) & 0xFFFFFFFF, ($l5 + 1064) & 0xFFFFFFFF, 12.0, 12.0, $l1, $l2);
$t255 = __loadI328U($l5 + 1032);
$t256 = ($t255 !== 1);
if ($t256) { break 15; }
$t257 = __loadI328U($l5 + 1056);
$t258 = (($t257 & 255) !== 1);
if ($t258) { break 15; }
$t259 = __loadF64($l5 + 1040);
$l1 = $t259;
do {
$t260 = __loadI64($l5 + 1080);
$t261 = ($t260 < 1);
if ($t261) { break 1; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
} while (false);
do {
$t262 = ($l7 < 1);
if ($t262) { break 1; }
F61::run(($l5 + 1088) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l2 >= ($l1 + (-0.01))));
break 23;
} while (false);
do {
$t263 = $l4 & 1;
if ($t263) { break 1; }
do {
$t264 = __loadI64($l5 + 1080);
$t265 = ($t264 < 1);
if ($t265) { break 1; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t266 = ($l7 < 1);
if ($t266) { break 23; }
F61::run(($l5 + 1088) & 0xFFFFFFFF);
break 23;
} while (false);
F74::run(($l5 + 1032) & 0xFFFFFFFF, ($l5 + 1064) & 0xFFFFFFFF, 12.0, 12.0, $l1, $l2);
$t267 = __loadI328U($l5 + 1032);
$t268 = ($t267 !== 1);
if ($t268) { break 14; }
$t269 = __loadI328U($l5 + 1056);
$t270 = (($t269 & 255) !== 1);
if ($t270) { break 14; }
$t271 = __loadF64($l5 + 1040);
$l1 = $t271;
do {
$t272 = __loadI64($l5 + 1080);
$t273 = ($t272 < 1);
if ($t273) { break 1; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
} while (false);
do {
$t274 = ($l7 < 1);
if ($t274) { break 1; }
F61::run(($l5 + 1088) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l2 <= ($l1 + (0.01))));
break 22;
} while (false);
do {
$t275 = $l4 & 1;
if ($t275) { break 1; }
do {
$t276 = __loadI64($l5 + 1080);
$t277 = ($t276 < 1);
if ($t277) { break 1; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t278 = ($l7 < 1);
if ($t278) { break 22; }
F61::run(($l5 + 1088) & 0xFFFFFFFF);
break 22;
} while (false);
F74::run(($l5 + 1032) & 0xFFFFFFFF, ($l5 + 1064) & 0xFFFFFFFF, 12.0, 12.0, $l1, $l2);
$t279 = __loadI328U($l5 + 1032);
$t280 = ($t279 !== 1);
if ($t280) { break 13; }
$t281 = __loadI328U($l5 + 1056);
$t282 = (($t281 & 255) !== 1);
if ($t282) { break 13; }
$t283 = __loadF64($l5 + 1040);
$l1 = $t283;
do {
$t284 = __loadI64($l5 + 1080);
$t285 = ($t284 < 1);
if ($t285) { break 1; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
} while (false);
do {
$t286 = ($l7 < 1);
if ($t286) { break 1; }
F61::run(($l5 + 1088) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(((\abs(($l2 - $l1))) < (0.5)));
break 21;
} while (false);
$t287 = (($l3 & 1) === 0);
if ($t287) { break 11; }
$t288 = (($l4 & 1) === 0);
if ($t288) { break 13; }
break 11;
} while (false);
do {
$t289 = ($l7 < 1);
if ($t289) { break 1; }
F61::run(($l5 + 1088) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t290 = __loadI64($l5 + 1080);
$l7 = $t290;
$t291 = __loadI64($l5 + 1072);
$l9 = (int)(($l7 < -6917529027641081856));
$t292 = ((($l9) ? ((__shru64($l7, 56)) & 31) : $t291) === 5);
if ($t292) { break 8; }
break 9;
} while (false);
F38::run(819416954, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(819416954, 141);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(819416954, 180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(819416954, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(819416954, 230);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(819416954, 255);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(819416954, 503);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t293 = __loadI32($l5 + 1064);
$t294 = F20::run(($l9) ? (($l5 + 1064) & 0xFFFFFFFF) : $t293, 264600, 5);
$l0 = (int)(($t294 === 0));
} while (false);
$t295 = ($l7 < 1);
if ($t295) { break 10; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
break 10;
} while (false);
$t296 = __loadI64($l5 + 1080);
$l6 = $t296;
$t297 = __loadI64($l5 + 1072);
$l16 = (int)(($l6 < -6917529027641081856));
$l13 = __add64((($l16) ? ((__shru64($l6, 56)) & 31) : $t297), -8);
$t298 = __ltu64(1, $l13);
if ($t298) { break 1; }
$t299 = __loadI32($l5 + 1064);
$l16 = ($l16) ? (($l5 + 1064) & 0xFFFFFFFF) : $t299;
do {
do {
$t300 = ($l13 & 0xFFFFFFFF);
if ($t300 === 0) { break 2; } elseif ($t300 === 1) { break 1; } else { break 2; }
} while (false);
$t301 = F20::run($l16, 270521, 9);
$t302 = $t301;
if ($t302) { break 2; }
do {
$t303 = ($l6 < 1);
if ($t303) { break 1; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
} while (false);
do {
$t304 = ($l7 < 1);
if ($t304) { break 1; }
F61::run(($l5 + 1088) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l1 > $l2));
break 10;
} while (false);
$t305 = __loadI64($l16);
$t306 = ($t305 !== 8388342925162082160);
if ($t306) { break 1; }
do {
$t307 = ($l6 < 1);
if ($t307) { break 1; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
} while (false);
do {
$t308 = ($l7 < 1);
if ($t308) { break 1; }
F61::run(($l5 + 1088) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l2 >= $l1));
break 9;
} while (false);
do {
do {
$l6 = (($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $l8;
$l8 = __add64($l6, -5);
$t309 = !__ltu64(11, $l8);
if ($t309) { break 1; }
$t310 = ($l6 !== 22);
if ($t310) { break 2; }
$t311 = F20::run((($l7 < -6917529027641081856)) ? (($l5 + 1088) & 0xFFFFFFFF) : $l0, 267205, 22);
$t312 = $t311;
if ($t312) { break 2; }
do {
$t313 = ($l7 < 1);
if ($t313) { break 1; }
F61::run(($l5 + 1088) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
do {
$t314 = __loadI64($l5 + 1080);
$l7 = $t314;
$t315 = __loadI64($l5 + 1072);
$l9 = (int)(($l7 < -6917529027641081856));
$t316 = ((($l9) ? ((__shru64($l7, 56)) & 31) : $t315) !== 13);
if ($t316) { break 1; }
$t317 = __loadI32($l5 + 1064);
$t318 = F20::run(($l9) ? (($l5 + 1064) & 0xFFFFFFFF) : $t317, 271414, 13);
$l0 = (int)(($t318 === 0));
} while (false);
$t319 = ($l7 < 1);
if ($t319) { break 10; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
break 10;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t320 = ($l8 & 0xFFFFFFFF);
if ($t320 === 0) { break 4; } elseif ($t320 === 1) { break 9; } elseif ($t320 === 2) { break 1; } elseif ($t320 === 3) { break 9; } elseif ($t320 === 4) { break 3; } elseif ($t320 === 5) { break 9; } elseif ($t320 === 6) { break 6; } elseif ($t320 === 7) { break 9; } elseif ($t320 === 8) { break 2; } elseif ($t320 === 9) { break 9; } elseif ($t320 === 10) { break 9; } elseif ($t320 === 11) { break 8; } else { break 4; }
} while (false);
$t321 = F20::run((($l7 < -6917529027641081856)) ? (($l5 + 1088) & 0xFFFFFFFF) : $l0, 266318, 7);
$t322 = ($t321 === 0);
if ($t322) { break 6; }
break 8;
} while (false);
$t323 = F20::run((($l7 < -6917529027641081856)) ? (($l5 + 1088) & 0xFFFFFFFF) : $l0, 265453, 13);
$t324 = $t323;
if ($t324) { break 7; }
do {
$t325 = ($l7 < 1);
if ($t325) { break 1; }
F61::run(($l5 + 1088) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
do {
$t326 = __loadI64($l5 + 1080);
$l7 = $t326;
$t327 = __loadI64($l5 + 1072);
$l9 = (int)(($l7 < -6917529027641081856));
$t328 = ((($l9) ? ((__shru64($l7, 56)) & 31) : $t327) !== 4);
if ($t328) { break 1; }
$t329 = __loadI32($l5 + 1064);
$t330 = __loadI32((($l9) ? (($l5 + 1064) & 0xFFFFFFFF) : $t329));
$l0 = (int)(($t330 === 1701736302));
} while (false);
$t331 = ($l7 < 1);
if ($t331) { break 15; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
break 15;
} while (false);
$t332 = F20::run((($l7 < -6917529027641081856)) ? (($l5 + 1088) & 0xFFFFFFFF) : $l0, 266251, 9);
$t333 = $t332;
if ($t333) { break 6; }
break 2;
} while (false);
$t334 = F20::run((($l7 < -6917529027641081856)) ? (($l5 + 1088) & 0xFFFFFFFF) : $l0, 266255, 5);
$t335 = $t334;
if ($t335) { break 5; }
} while (false);
do {
$t336 = ($l7 < 1);
if ($t336) { break 1; }
F61::run(($l5 + 1088) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
do {
$t337 = __loadI64($l5 + 1080);
$l7 = $t337;
$t338 = __loadI64($l5 + 1072);
$l9 = (int)(($l7 < -6917529027641081856));
$t339 = ((($l9) ? ((__shru64($l7, 56)) & 31) : $t338) !== 5);
if ($t339) { break 1; }
$t340 = __loadI32($l5 + 1064);
$t341 = F20::run(($l9) ? (($l5 + 1064) & 0xFFFFFFFF) : $t340, 266255, 5);
$l0 = (int)(($t341 === 0));
} while (false);
$t342 = ($l7 < 1);
if ($t342) { break 12; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
break 12;
} while (false);
$l0 = (($l7 < -6917529027641081856)) ? (($l5 + 1088) & 0xFFFFFFFF) : $l0;
$t343 = F20::run($l0, 266314, 11);
$t344 = ($t343 === 0);
if ($t344) { break 1; }
$t345 = F20::run($l0, 263544, 11);
$l9 = (int)(($t345 === 0));
break 3;
} while (false);
do {
$t346 = ($l7 < 1);
if ($t346) { break 1; }
F61::run(($l5 + 1088) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
do {
$t347 = __loadI64($l5 + 1080);
$l7 = $t347;
$t348 = __loadI64($l5 + 1072);
$l9 = (int)(($l7 < -6917529027641081856));
$t349 = ((($l9) ? ((__shru64($l7, 56)) & 31) : $t348) !== 4);
if ($t349) { break 1; }
$t350 = __loadI32($l5 + 1064);
$t351 = __loadI32((($l9) ? (($l5 + 1064) & 0xFFFFFFFF) : $t350));
$l0 = (int)(($t351 === 1701734758));
} while (false);
$t352 = ($l7 < 1);
if ($t352) { break 10; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
break 10;
} while (false);
$t353 = F20::run((($l7 < -6917529027641081856)) ? (($l5 + 1088) & 0xFFFFFFFF) : $l0, 263561, 16);
$t354 = $t353;
if ($t354) { break 1; }
do {
$t355 = ($l7 < 1);
if ($t355) { break 1; }
F61::run(($l5 + 1088) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
do {
$t356 = __loadI64($l5 + 1080);
$l7 = $t356;
$t357 = __loadI64($l5 + 1072);
$l9 = (int)(($l7 < -6917529027641081856));
$t358 = ((($l9) ? ((__shru64($l7, 56)) & 31) : $t357) !== 13);
if ($t358) { break 1; }
$t359 = __loadI32($l5 + 1064);
$t360 = F20::run(($l9) ? (($l5 + 1064) & 0xFFFFFFFF) : $t359, 271414, 13);
$l0 = (int)(($t360 === 0));
} while (false);
$t361 = ($l7 < 1);
if ($t361) { break 9; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
break 9;
} while (false);
do {
$t362 = ($l7 < 1);
if ($t362) { break 1; }
F61::run(($l5 + 1088) & 0xFFFFFFFF);
} while (false);
do {
$t363 = ($l9 === 0);
if ($t363) { break 1; }
$l0 = 0;
do {
$t364 = __loadI64($l5 + 1080);
$l7 = $t364;
$t365 = __loadI64($l5 + 1072);
$l9 = (int)(($l7 < -6917529027641081856));
$t366 = ((($l9) ? ((__shru64($l7, 56)) & 31) : $t365) !== 4);
if ($t366) { break 1; }
$t367 = __loadI32($l5 + 1064);
$t368 = __loadI32((($l9) ? (($l5 + 1064) & 0xFFFFFFFF) : $t367));
$l0 = (int)(($t368 === 1650946675));
} while (false);
$t369 = ($l7 < 1);
if ($t369) { break 9; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
break 9;
} while (false);
$l0 = 0;
$t370 = __loadI64($l5 + 1080);
$t371 = ($t370 < 1);
if ($t371) { break 8; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
break 8;
} while (false);
do {
$t372 = __loadI64($l5 + 1080);
$t373 = ($t372 < 1);
if ($t373) { break 1; }
F61::run(($l5 + 1064) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t374 = ($l7 < 1);
if ($t374) { break 7; }
F61::run(($l5 + 1088) & 0xFFFFFFFF);
break 7;
} while (false);
F1679::run(($l5 + 1032) & 0xFFFFFFFF, $l10, $l1, $l2, $l4);
do {
do {
$t375 = __loadI328U($l5 + 1032);
$t376 = ($t375 !== 1);
if ($t376) { break 1; }
$t377 = __loadI328U($l5 + 1048);
$l3 = $t377;
$t378 = __loadF64($l5 + 1040);
$l18 = $t378;
F1679::run(($l5 + 1032) & 0xFFFFFFFF, ($l10 + 24) & 0xFFFFFFFF, $l1, $l2, $l4);
do {
$t379 = __loadI328U($l5 + 1032);
$t380 = ($t379 === 1);
if ($t380) { break 1; }
F69::run($l10, 3, $l11);
$l0 = 0;
break 9;
} while (false);
$t381 = __loadI328U($l5 + 1048);
$l12 = $t381;
$t382 = __loadF64($l5 + 1040);
$l19 = $t382;
F1679::run(($l5 + 1032) & 0xFFFFFFFF, ($l10 + 48) & 0xFFFFFFFF, $l1, $l2, $l4);
F69::run($l10, 3, $l11);
$l0 = 0;
$t383 = __loadI328U($l5 + 1032);
$t384 = ($t383 !== 1);
if ($t384) { break 8; }
$t385 = $l3 & 1;
if ($t385) { break 8; }
$t386 = (($l12 & 1) === 0);
if ($t386) { break 8; }
$t387 = __loadI328U($l5 + 1048);
$t388 = (($t387 & 1) === 0);
if ($t388) { break 2; }
break 8;
} while (false);
F69::run($l10, 3, $l11);
$l0 = 0;
break 7;
} while (false);
$t389 = __loadF64($l5 + 1040);
$l1 = $t389;
$t390 = F1680::run($l18, $l9, $l19);
$t391 = (($t390 & 1) === 0);
if ($t391) { break 6; }
$t392 = F1680::run($l19, $l16, $l1);
$l0 = $t392;
break 6;
} while (false);
F69::run($l10, $l7, $l11);
$l0 = 0;
break 5;
} while (false);
$l14 = __add64($l7, 2);
} while (false);
$l13 = __add64($l13, 1);
$l0 = 0;
$l7 = $l14;
continue 1;
}
} while (false);
F38::run(819416954, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 1136) & 0xFFFFFFFF;
return $l0;
}
}
