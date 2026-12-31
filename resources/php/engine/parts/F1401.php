<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1401 {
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
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 1136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = 0;
do {
$t0 = __loadI64($l4 + 16);
$l12 = $t0;
$t1 = __loadI64($l4 + 8);
$t2 = (((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $t1) === 0);
if ($t2) { break 1; }
$t3 = F1395::run($l1, $l2, $l4);
$l12 = $t3;
$t4 = (($l12 & 255) !== 1);
if ($t4) { break 1; }
$l13 = ((__shru64($l12, 32)) & 0xFFFFFFFF);
F189::run(($l10 + 272) & 0xFFFFFFFF, $l1, $l13);
$t5 = __loadI64($l10 + 288);
$l14 = $t5;
__storeI64($l10 + 656, $l14);
$t6 = __loadI64($l10 + 280);
__storeI64($l10 + 648, $t6);
$t7 = __loadI64($l10 + 272);
__storeI64($l10 + 640, $t7);
F1006::run(($l10 + 248) & 0xFFFFFFFF, ($l10 + 640) & 0xFFFFFFFF);
__storeI32($l10 + 380, 0);
$t8 = __loadI64($l10 + 264);
$l12 = $t8;
__storeI64($l10 + 392, $l12);
$t9 = __loadI64($l10 + 256);
$l15 = $t9;
__storeI64($l10 + 384, $l15);
$t10 = __loadI32($l10 + 248);
$l11 = $t10;
__storeI32($l10 + 376, $l11);
do {
$t11 = ($l14 < 1);
if ($t11) { break 1; }
F61::run(($l10 + 640) & 0xFFFFFFFF);
} while (false);
$l4 = 1;
do {
$l16 = (int)(($l12 < -6917529027641081856));
$t12 = ((($l16) ? ((__shru64($l12, 56)) & 31) : $l15) !== 14);
if ($t12) { break 1; }
$t13 = F20::run(($l16) ? (($l10 + 376) & 0xFFFFFFFF) : $l11, 264217, 14);
$l4 = (int)(($t13 !== 0));
} while (false);
do {
$t14 = ($l12 < 1);
if ($t14) { break 1; }
F61::run(($l10 + 376) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
$t15 = $l4;
if ($t15) { break 1; }
$l17 = ($l0 + 8) & 0xFFFFFFFF;
__storeI328($l10 + 1072, 0);
__storeI328($l10 + 1104, 0);
__storeI328($l10 + 1040, 0);
__storeI328($l10 + 1008, 0);
__storeI328($l10 + 976, 0);
__storeI328($l10 + 944, 0);
__storeI328($l10 + 912, 0);
$l18 = ($l10 + 864) & 0xFFFFFFFF;
$l15 = 1;
$l19 = 0;
$l20 = 0;
$l16 = 0;
$l14 = 0;
$l21 = 0;
$l22 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = $l15;
$l4 = $l16;
do {
$t16 = ($l14 !== 16);
if ($t16) { break 1; }
$t17 = (((int)(($l21 === 0))) === 0);
if ($t17) { break 4; }
break 5;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = __add64($l12, -1);
$t18 = ($l12 === 0);
if ($t18) { break 2; }
$t19 = __loadI32($l4);
$l11 = $t19;
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$t20 = ($l11 !== $l13);
if ($t20) { continue 1; }
break;
}
$t21 = (((int)(($l21 === 0))) === 0);
if ($t21) { break 4; }
break 5;
} while (false);
do {
$t22 = __ltu64($l14, $l21);
if ($t22) { break 1; }
F68::run(($l10 + 232) & 0xFFFFFFFF, $l16, $l14, $l21, 4, 982845577);
$t23 = __loadI32($l10 + 232);
$l16 = $t23;
$t24 = __loadI64($l10 + 240);
$l21 = $t24;
} while (false);
__storeI32((($l16 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l13);
F189::run(($l10 + 208) & 0xFFFFFFFF, $l1, $l13);
$t25 = __loadI64($l10 + 224);
$l23 = $t25;
__storeI64($l10 + 632, $l23);
$t26 = __loadI64($l10 + 216);
__storeI64($l10 + 624, $t26);
$t27 = __loadI64($l10 + 208);
__storeI64($l10 + 616, $t27);
F1006::run(($l10 + 184) & 0xFFFFFFFF, ($l10 + 616) & 0xFFFFFFFF);
$t28 = __loadI64($l10 + 200);
$l12 = $t28;
$t29 = __loadI64($l10 + 192);
$l24 = $t29;
$t30 = __loadI32($l10 + 184);
$l4 = $t30;
do {
$t31 = ($l23 < 1);
if ($t31) { break 1; }
F61::run(($l10 + 616) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
__storeI32($l10 + 892, 0);
__storeI32($l10 + 888, $l4);
__storeI64($l10 + 904, $l12);
__storeI64($l10 + 896, $l24);
do {
$l25 = (int)(($l12 < -6917529027641081856));
$t32 = ((($l25) ? ((__shru64($l12, 56)) & 31) : $l24) !== 14);
if ($t32) { break 1; }
$t33 = F20::run(($l25) ? (($l10 + 888) & 0xFFFFFFFF) : $l4, 264217, 14);
$l11 = (int)(($t33 === 0));
} while (false);
do {
$t34 = ($l12 < 1);
if ($t34) { break 1; }
F61::run(($l10 + 888) & 0xFFFFFFFF);
} while (false);
do {
$t35 = ($l11 === 0);
if ($t35) { break 1; }
do {
$t36 = __loadI328U($l10 + 1104);
$t37 = $t36;
if ($t37) { break 1; }
__storeI64($l10 + 608, 0);
__storeI64($l10 + 600, 2);
__storeI32($l10 + 596, 0);
__storeI32($l10 + 592, 301195);
F1005::run(($l10 + 344) & 0xFFFFFFFF, $l1, $l13, ($l10 + 592) & 0xFFFFFFFF);
$t38 = __loadI64($l10 + 368);
__storeI64($l10 + 1128, $t38);
$t39 = __loadI64($l10 + 360);
__storeI64($l10 + 1120, $t39);
$t40 = __loadI64($l10 + 352);
__storeI64($l10 + 1112, $t40);
$t41 = __loadI64($l10 + 344);
__storeI64($l10 + 1104, $t41);
} while (false);
do {
$t42 = __loadI328U($l10 + 1072);
$t43 = $t42;
if ($t43) { break 1; }
__storeI64($l10 + 584, 0);
__storeI64($l10 + 576, 2);
__storeI32($l10 + 572, 0);
__storeI32($l10 + 568, 301192);
F1005::run(($l10 + 344) & 0xFFFFFFFF, $l1, $l13, ($l10 + 568) & 0xFFFFFFFF);
$t44 = __loadI64($l10 + 368);
__storeI64($l10 + 1096, $t44);
$t45 = __loadI64($l10 + 360);
__storeI64($l10 + 1088, $t45);
$t46 = __loadI64($l10 + 352);
__storeI64($l10 + 1080, $t46);
$t47 = __loadI64($l10 + 344);
__storeI64($l10 + 1072, $t47);
} while (false);
do {
$t48 = __loadI328U($l10 + 1040);
$t49 = $t48;
if ($t49) { break 1; }
__storeI64($l10 + 560, 0);
__storeI64($l10 + 552, 2);
__storeI32($l10 + 548, 0);
__storeI32($l10 + 544, 301096);
F1005::run(($l10 + 344) & 0xFFFFFFFF, $l1, $l13, ($l10 + 544) & 0xFFFFFFFF);
$t50 = __loadI64($l10 + 368);
__storeI64($l10 + 1064, $t50);
$t51 = __loadI64($l10 + 360);
__storeI64($l10 + 1056, $t51);
$t52 = __loadI64($l10 + 352);
__storeI64($l10 + 1048, $t52);
$t53 = __loadI64($l10 + 344);
__storeI64($l10 + 1040, $t53);
} while (false);
$t54 = __loadI328U($l10 + 1008);
$t55 = $t54;
if ($t55) { break 1; }
__storeI64($l10 + 536, 0);
__storeI64($l10 + 528, 2);
__storeI32($l10 + 524, 0);
__storeI32($l10 + 520, 301093);
F1005::run(($l10 + 344) & 0xFFFFFFFF, $l1, $l13, ($l10 + 520) & 0xFFFFFFFF);
$t56 = __loadI64($l10 + 368);
__storeI64($l10 + 1032, $t56);
$t57 = __loadI64($l10 + 360);
__storeI64($l10 + 1024, $t57);
$t58 = __loadI64($l10 + 352);
__storeI64($l10 + 1016, $t58);
$t59 = __loadI64($l10 + 344);
__storeI64($l10 + 1008, $t59);
} while (false);
do {
$t60 = __loadI328U($l10 + 976);
$t61 = $t60;
if ($t61) { break 1; }
__storeI64($l10 + 512, 0);
__storeI64($l10 + 504, 13);
__storeI32($l10 + 500, 0);
__storeI32($l10 + 496, 265325);
F1005::run(($l10 + 344) & 0xFFFFFFFF, $l1, $l13, ($l10 + 496) & 0xFFFFFFFF);
$t62 = __loadI64($l10 + 368);
__storeI64($l10 + 1000, $t62);
$t63 = __loadI64($l10 + 360);
__storeI64($l10 + 992, $t63);
$t64 = __loadI64($l10 + 352);
__storeI64($l10 + 984, $t64);
$t65 = __loadI64($l10 + 344);
__storeI64($l10 + 976, $t65);
} while (false);
do {
$t66 = __loadI328U($l10 + 944);
$t67 = $t66;
if ($t67) { break 1; }
__storeI64($l10 + 488, 0);
__storeI64($l10 + 480, 17);
__storeI32($l10 + 476, 0);
__storeI32($l10 + 472, 267735);
F1005::run(($l10 + 344) & 0xFFFFFFFF, $l1, $l13, ($l10 + 472) & 0xFFFFFFFF);
$t68 = __loadI64($l10 + 368);
__storeI64($l10 + 968, $t68);
$t69 = __loadI64($l10 + 360);
__storeI64($l10 + 960, $t69);
$t70 = __loadI64($l10 + 352);
__storeI64($l10 + 952, $t70);
$t71 = __loadI64($l10 + 344);
__storeI64($l10 + 944, $t71);
} while (false);
do {
$t72 = __loadI328U($l10 + 912);
$t73 = $t72;
if ($t73) { break 1; }
__storeI64($l10 + 464, 0);
__storeI64($l10 + 456, 12);
__storeI32($l10 + 452, 0);
__storeI32($l10 + 448, 271593);
F1005::run(($l10 + 344) & 0xFFFFFFFF, $l1, $l13, ($l10 + 448) & 0xFFFFFFFF);
$t74 = __loadI64($l10 + 368);
__storeI64($l10 + 936, $t74);
$t75 = __loadI64($l10 + 360);
__storeI64($l10 + 928, $t75);
$t76 = __loadI64($l10 + 352);
__storeI64($l10 + 920, $t76);
$t77 = __loadI64($l10 + 344);
__storeI64($l10 + 912, $t77);
} while (false);
do {
do {
$t78 = (($l19 & 255) === 0);
if ($t78) { break 1; }
$l19 = 1;
break 2;
} while (false);
do {
$t79 = F1394::run($l1, $l13);
$t80 = $t79 & 1;
if ($t80) { break 1; }
$l19 = 0;
break 2;
} while (false);
$l19 = 1;
$l20 = $l13;
$l22 = 1;
} while (false);
F1340::run(($l10 + 856) & 0xFFFFFFFF, $l1, $l13);
$t81 = __loadI328U($l10 + 856);
$t82 = ($t81 === 0);
if ($t82) { break 2; }
$t83 = __loadI64($l10 + 880);
$l24 = $t83;
$t84 = F1395::run($l1, $l2, $l18);
$l12 = $t84;
do {
$t85 = ($l24 < 1);
if ($t85) { break 1; }
F61::run($l18);
} while (false);
$l14 = __add64($l14, 1);
$l15 = __add64($l15, 1);
$l13 = ((__shru64($l12, 32)) & 0xFFFFFFFF);
$t86 = (($l12 & 255) === 1);
if ($t86) { continue 1; }
break;
}
$t87 = (((int)(($l21 === 0))) === 0);
if ($t87) { break 2; }
break 3;
} while (false);
$t88 = ($l21 === 0);
if ($t88) { break 2; }
} while (false);
F70::run($l16);
} while (false);
do {
do {
do {
$t89 = (($l22 & 255) !== 1);
if ($t89) { break 1; }
F1392::run(($l10 + 832) & 0xFFFFFFFF, $l1, $l20, $l3, $l9);
do {
$t90 = __loadI64($l10 + 840);
$t91 = (((int)(($t90 === 0))) === 0);
if ($t91) { break 1; }
do {
$t92 = __loadI64($l10 + 848);
$t93 = ($t92 === 0);
if ($t93) { break 1; }
$t94 = __loadI6432U($l10 + 832);
F70::run($t94);
} while (false);
do {
$t95 = __loadI328U($l10 + 912);
$t96 = ($t95 !== 1);
if ($t96) { break 1; }
F1066::run(($l10 + 912) & 0xFFFFFFFF);
} while (false);
do {
$t97 = __loadI328U($l10 + 944);
$t98 = ($t97 !== 1);
if ($t98) { break 1; }
F1066::run(($l10 + 944) & 0xFFFFFFFF);
} while (false);
do {
$t99 = __loadI328U($l10 + 976);
$t100 = ($t99 !== 1);
if ($t100) { break 1; }
F1066::run(($l10 + 976) & 0xFFFFFFFF);
} while (false);
do {
$t101 = __loadI328U($l10 + 1008);
$t102 = ($t101 !== 1);
if ($t102) { break 1; }
F1066::run(($l10 + 1008) & 0xFFFFFFFF);
} while (false);
do {
$t103 = __loadI328U($l10 + 1040);
$t104 = ($t103 !== 1);
if ($t104) { break 1; }
F1066::run(($l10 + 1040) & 0xFFFFFFFF);
} while (false);
do {
$t105 = __loadI328U($l10 + 1072);
$t106 = ($t105 !== 1);
if ($t106) { break 1; }
F1066::run(($l10 + 1072) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
$t107 = __loadI328U($l10 + 1104);
$t108 = ($t107 !== 1);
if ($t108) { break 5; }
F1066::run(($l10 + 1104) & 0xFFFFFFFF);
break 5;
} while (false);
do {
do {
$t109 = __loadI328U($l10 + 976);
$t110 = $t109 & 1;
if ($t110) { break 1; }
$l14 = 0;
$l12 = 17;
$l4 = 263210;
$l11 = 0;
break 2;
} while (false);
$t111 = __loadI32($l10 + 984);
$l4 = $t111;
$t112 = __loadI32($l10 + 988);
$l11 = $t112;
$t113 = __loadI64($l10 + 992);
$l12 = $t113;
$t114 = __loadI64($l10 + 1000);
$l14 = $t114;
} while (false);
__storeI64($l10 + 432, $l12);
__storeI32($l10 + 428, $l11);
__storeI32($l10 + 424, $l4);
__storeI64($l10 + 440, $l14);
F1006::run(($l10 + 160) & 0xFFFFFFFF, ($l10 + 424) & 0xFFFFFFFF);
__storeI32($l10 + 324, 0);
$t115 = __loadI64($l10 + 176);
$l12 = $t115;
__storeI64($l10 + 336, $l12);
$t116 = __loadI64($l10 + 168);
$l15 = $t116;
__storeI64($l10 + 328, $l15);
$t117 = __loadI32($l10 + 160);
$l11 = $t117;
__storeI32($l10 + 320, $l11);
do {
$t118 = ($l14 < 1);
if ($t118) { break 1; }
F61::run(($l10 + 424) & 0xFFFFFFFF);
} while (false);
$l4 = 0;
do {
$l13 = (int)(($l12 < -6917529027641081856));
$t119 = ((($l13) ? ((__shru64($l12, 56)) & 31) : $l15) !== 14);
if ($t119) { break 1; }
$t120 = F20::run(($l13) ? (($l10 + 320) & 0xFFFFFFFF) : $l11, 270232, 14);
$l4 = (int)(($t120 === 0));
} while (false);
do {
$t121 = ($l12 < 1);
if ($t121) { break 1; }
F61::run(($l10 + 320) & 0xFFFFFFFF);
} while (false);
do {
do {
$t122 = __loadI328U($l10 + 912);
$t123 = $t122 & 1;
if ($t123) { break 1; }
$l14 = 0;
$l12 = 3;
$l11 = 272200;
$l13 = 0;
break 2;
} while (false);
$t124 = __loadI32($l10 + 920);
$l11 = $t124;
$t125 = __loadI32($l10 + 924);
$l13 = $t125;
$t126 = __loadI64($l10 + 928);
$l12 = $t126;
$t127 = __loadI64($l10 + 936);
$l14 = $t127;
} while (false);
__storeI64($l10 + 408, $l12);
__storeI32($l10 + 404, $l13);
__storeI32($l10 + 400, $l11);
__storeI64($l10 + 416, $l14);
F1006::run(($l10 + 136) & 0xFFFFFFFF, ($l10 + 400) & 0xFFFFFFFF);
__storeI32($l10 + 300, 0);
$t128 = __loadI64($l10 + 152);
$l12 = $t128;
__storeI64($l10 + 312, $l12);
$t129 = __loadI64($l10 + 144);
$l15 = $t129;
__storeI64($l10 + 304, $l15);
$t130 = __loadI32($l10 + 136);
$l13 = $t130;
__storeI32($l10 + 296, $l13);
do {
$t131 = ($l14 < 1);
if ($t131) { break 1; }
F61::run(($l10 + 400) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
do {
$l1 = (int)(($l12 < -6917529027641081856));
$t132 = ((($l1) ? ((__shru64($l12, 56)) & 31) : $l15) !== 6);
if ($t132) { break 1; }
$t133 = F20::run(($l1) ? (($l10 + 296) & 0xFFFFFFFF) : $l13, 265122, 6);
$l11 = (int)(($t133 === 0));
} while (false);
do {
$t134 = ($l12 < 1);
if ($t134) { break 1; }
F61::run(($l10 + 296) & 0xFFFFFFFF);
} while (false);
do {
do {
$t135 = __loadI328U($l10 + 944);
$t136 = ($t135 === 0);
if ($t136) { break 1; }
$t137 = __loadI64($l10 + 968);
__storeI64($l10 + 824, $t137);
$t138 = __loadI64($l10 + 960);
__storeI64($l10 + 816, $t138);
$t139 = __loadI64($l10 + 952);
__storeI64($l10 + 808, $t139);
F1019::run(($l10 + 760) & 0xFFFFFFFF, ($l10 + 808) & 0xFFFFFFFF);
$t140 = __loadI64($l10 + 824);
$t141 = ($t140 < 1);
if ($t141) { break 2; }
F61::run(($l10 + 808) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l10 + 768, 0);
__storeI64($l10 + 760, 4607182418800017408);
__storeI64($l10 + 776, 0);
__storeI64($l10 + 792, 0);
__storeI64($l10 + 784, 4607182418800017408);
__storeI64($l10 + 800, 0);
} while (false);
$l26 = 0.0;
$l27 = 0.0;
$t142 = __loadI328U($l10 + 1104);
$t143 = ($t142 === 0);
if ($t143) { break 3; }
$t144 = __loadI64($l10 + 1128);
__storeI64($l10 + 752, $t144);
$t145 = __loadI64($l10 + 1120);
__storeI64($l10 + 744, $t145);
$t146 = __loadI64($l10 + 1112);
__storeI64($l10 + 736, $t146);
do {
$t147 = ($l4 === 0);
if ($t147) { break 1; }
F1012::run(($l10 + 120) & 0xFFFFFFFF, ($l10 + 736) & 0xFFFFFFFF, $l7, 12.0);
$t148 = __loadI64($l10 + 128);
$l12 = $t148;
$t149 = __loadI64($l10 + 120);
$l14 = $t149;
do {
$t150 = __loadI64($l10 + 752);
$t151 = ($t150 < 1);
if ($t151) { break 1; }
F61::run(($l10 + 736) & 0xFFFFFFFF);
} while (false);
$l27 = (($l14 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l12))[1]);
break 4;
} while (false);
$t152 = F1402::run(($l10 + 736) & 0xFFFFFFFF, 0.0);
$l27 = $t152;
$t153 = __loadI64($l10 + 752);
$t154 = ($t153 > 0);
if ($t154) { break 2; }
break 3;
} while (false);
do {
$t155 = __loadI328U($l10 + 912);
$t156 = ($t155 !== 1);
if ($t156) { break 1; }
F1066::run(($l10 + 912) & 0xFFFFFFFF);
} while (false);
do {
$t157 = __loadI328U($l10 + 944);
$t158 = ($t157 !== 1);
if ($t158) { break 1; }
F1066::run(($l10 + 944) & 0xFFFFFFFF);
} while (false);
do {
$t159 = __loadI328U($l10 + 976);
$t160 = ($t159 !== 1);
if ($t160) { break 1; }
F1066::run(($l10 + 976) & 0xFFFFFFFF);
} while (false);
do {
$t161 = __loadI328U($l10 + 1008);
$t162 = ($t161 !== 1);
if ($t162) { break 1; }
F1066::run(($l10 + 1008) & 0xFFFFFFFF);
} while (false);
do {
$t163 = __loadI328U($l10 + 1040);
$t164 = ($t163 !== 1);
if ($t164) { break 1; }
F1066::run(($l10 + 1040) & 0xFFFFFFFF);
} while (false);
do {
$t165 = __loadI328U($l10 + 1072);
$t166 = ($t165 !== 1);
if ($t166) { break 1; }
F1066::run(($l10 + 1072) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
$t167 = __loadI328U($l10 + 1104);
$t168 = ($t167 !== 1);
if ($t168) { break 3; }
F1066::run(($l10 + 1104) & 0xFFFFFFFF);
break 3;
} while (false);
F61::run(($l10 + 736) & 0xFFFFFFFF);
} while (false);
do {
$t169 = __loadI328U($l10 + 1072);
$t170 = ($t169 === 0);
if ($t170) { break 1; }
$t171 = __loadI64($l10 + 1096);
__storeI64($l10 + 728, $t171);
$t172 = __loadI64($l10 + 1088);
__storeI64($l10 + 720, $t172);
$t173 = __loadI64($l10 + 1080);
__storeI64($l10 + 712, $t173);
do {
$t174 = ($l4 === 0);
if ($t174) { break 1; }
F1012::run(($l10 + 104) & 0xFFFFFFFF, ($l10 + 712) & 0xFFFFFFFF, $l8, 12.0);
$t175 = __loadI64($l10 + 112);
$l12 = $t175;
$t176 = __loadI64($l10 + 104);
$l14 = $t176;
do {
$t177 = __loadI64($l10 + 728);
$t178 = ($t177 < 1);
if ($t178) { break 1; }
F61::run(($l10 + 712) & 0xFFFFFFFF);
} while (false);
$l26 = (($l14 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l12))[1]);
break 2;
} while (false);
$t179 = F1402::run(($l10 + 712) & 0xFFFFFFFF, 0.0);
$l26 = $t179;
$t180 = __loadI64($l10 + 728);
$t181 = ($t180 <= 0);
if ($t181) { break 1; }
F61::run(($l10 + 712) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t182 = __loadI328U($l10 + 1040);
$t183 = ($t182 === 0);
if ($t183) { break 1; }
$t184 = __loadI64($l10 + 1064);
__storeI64($l10 + 704, $t184);
$t185 = __loadI64($l10 + 1056);
__storeI64($l10 + 696, $t185);
$t186 = __loadI64($l10 + 1048);
__storeI64($l10 + 688, $t186);
$t187 = ($l4 === 0);
if ($t187) { break 2; }
F1012::run(($l10 + 88) & 0xFFFFFFFF, ($l10 + 688) & 0xFFFFFFFF, $l7, 12.0);
$t188 = __loadI64($l10 + 96);
$l12 = $t188;
$t189 = __loadI64($l10 + 88);
$l14 = $t189;
do {
$t190 = __loadI64($l10 + 704);
$t191 = ($t190 < 1);
if ($t191) { break 1; }
F61::run(($l10 + 688) & 0xFFFFFFFF);
} while (false);
$l28 = (($l14 === 0)) ? $l7 : (\unpack('e', \pack('q', $l12))[1]);
break 3;
} while (false);
$l28 = ($l4) ? $l7 : (1.0);
break 2;
} while (false);
$t192 = F1402::run(($l10 + 688) & 0xFFFFFFFF, 1.0);
$l28 = $t192;
$t193 = __loadI64($l10 + 704);
$t194 = ($t193 <= 0);
if ($t194) { break 1; }
F61::run(($l10 + 688) & 0xFFFFFFFF);
} while (false);
do {
do {
$t195 = __loadI328U($l10 + 1008);
$t196 = $t195;
if ($t196) { break 1; }
$l29 = 0.0;
break 2;
} while (false);
$t197 = __loadI64($l10 + 1032);
__storeI64($l10 + 680, $t197);
$t198 = __loadI64($l10 + 1024);
__storeI64($l10 + 672, $t198);
$t199 = __loadI64($l10 + 1016);
__storeI64($l10 + 664, $t199);
do {
do {
$t200 = $l4;
if ($t200) { break 1; }
$t201 = F1402::run(($l10 + 664) & 0xFFFFFFFF, 0.0);
$l29 = $t201;
$t202 = __loadI64($l10 + 680);
$t203 = ($t202 > 0);
if ($t203) { break 2; }
break 3;
} while (false);
F1012::run(($l10 + 72) & 0xFFFFFFFF, ($l10 + 664) & 0xFFFFFFFF, $l8, 12.0);
$t204 = __loadI64($l10 + 80);
$l12 = $t204;
$t205 = __loadI64($l10 + 72);
$l14 = $t205;
do {
$t206 = __loadI64($l10 + 680);
$t207 = ($t206 < 1);
if ($t207) { break 1; }
F61::run(($l10 + 664) & 0xFFFFFFFF);
} while (false);
$l29 = (($l14 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l12))[1]);
break 2;
} while (false);
F61::run(($l10 + 664) & 0xFFFFFFFF);
} while (false);
F1235::run(($l10 + 56) & 0xFFFFFFFF, ($l10 + 760) & 0xFFFFFFFF, $l27, $l26);
$t208 = __loadF64($l10 + 64);
$l7 = $t208;
$t209 = __loadF64($l10 + 56);
$l8 = $t209;
F1235::run(($l10 + 40) & 0xFFFFFFFF, ($l10 + 760) & 0xFFFFFFFF, $l28, $l29);
$t210 = __loadF64($l10 + 48);
$l26 = $t210;
$t211 = __loadF64($l10 + 40);
$l27 = $t211;
do {
$t212 = $l4;
if ($t212) { break 1; }
$t213 = __loadF64($l5 + 8);
$l28 = $t213;
$t214 = __loadF64($l5 + 24);
$l29 = $t214;
$l26 = $l28 + ($l26 * $l29);
$t215 = __loadF64($l5);
$l30 = $t215;
$t216 = __loadF64($l5 + 16);
$l31 = $t216;
$l27 = $l30 + ($l27 * $l31);
$l7 = $l28 + ($l7 * $l29);
$l8 = $l30 + ($l8 * $l31);
} while (false);
F1235::run(($l10 + 24) & 0xFFFFFFFF, $l6, $l8, $l7);
$t217 = __loadF64($l10 + 32);
$l7 = $t217;
$t218 = __loadF64($l10 + 24);
$l8 = $t218;
F1235::run(($l10 + 8) & 0xFFFFFFFF, $l6, $l27, $l26);
$t219 = __loadF64($l10 + 8);
$l26 = $t219;
$t220 = __loadF64($l10 + 16);
$l27 = $t220;
__storeI328($l0 + 72, $l11);
$l11 = 1;
__storeI3216($l0 + 73, 1);
__storeF64($l0 + 64, $l27);
__storeF64($l0 + 56, $l26);
__storeF64($l0 + 48, $l7);
__storeF64($l0 + 40, $l8);
$t221 = __loadI64($l10 + 832);
__storeI64($l17, $t221);
$t222 = __loadI64($l10 + 840);
__storeI64($l17 + 8, $t222);
$t223 = __loadI64($l10 + 848);
__storeI64($l17 + 16, $t223);
$t224 = F1403::run($l26 - $l8, -($l27 - $l7));
$t225 = F21::run($t224 * (57.29577951308232), 360.0);
$l7 = $t225;
__storeF64($l0 + 32, (($l7 < (0.0))) ? ($l7 + (360.0)) : $l7);
} while (false);
__storeI328($l0, $l11);
$__bloodpdfEngineG0 = ($l10 + 1136) & 0xFFFFFFFF;
}
}
