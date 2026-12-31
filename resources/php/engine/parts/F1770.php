<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1770 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 1456) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 0;
do {
$t0 = __loadI64($l4 + 16);
$l14 = $t0;
$t1 = __loadI64($l4 + 8);
$t2 = (((($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $t1) === 0);
if ($t2) { break 1; }
$t3 = F1395::run($l1, $l2, $l4);
$l14 = $t3;
$t4 = (($l14 & 255) !== 1);
if ($t4) { break 1; }
$l15 = ((__shru64($l14, 32)) & 0xFFFFFFFF);
F189::run(($l12 + 272) & 0xFFFFFFFF, $l1, $l15);
$t5 = __loadI64($l12 + 288);
$l16 = $t5;
__storeI64($l12 + 720, $l16);
$t6 = __loadI64($l12 + 280);
__storeI64($l12 + 712, $t6);
$t7 = __loadI64($l12 + 272);
__storeI64($l12 + 704, $t7);
F1006::run(($l12 + 248) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF);
__storeI32($l12 + 348, 0);
$t8 = __loadI64($l12 + 264);
$l14 = $t8;
__storeI64($l12 + 360, $l14);
$t9 = __loadI64($l12 + 256);
$l17 = $t9;
__storeI64($l12 + 352, $l17);
$t10 = __loadI32($l12 + 248);
$l13 = $t10;
__storeI32($l12 + 344, $l13);
do {
$t11 = ($l16 < 1);
if ($t11) { break 1; }
F61::run(($l12 + 704) & 0xFFFFFFFF);
} while (false);
$l4 = 1;
do {
$l18 = (int)(($l14 < -6917529027641081856));
$t12 = ((($l18) ? ((__shru64($l14, 56)) & 31) : $l17) !== 14);
if ($t12) { break 1; }
$t13 = F20::run(($l18) ? (($l12 + 344) & 0xFFFFFFFF) : $l13, 264232, 14);
$l4 = (int)(($t13 !== 0));
} while (false);
do {
$t14 = ($l14 < 1);
if ($t14) { break 1; }
F61::run(($l12 + 344) & 0xFFFFFFFF);
} while (false);
$l13 = 0;
$t15 = $l4;
if ($t15) { break 1; }
$l19 = ($l0 + 16) & 0xFFFFFFFF;
__storeI328($l12 + 1392, 0);
__storeI328($l12 + 1424, 0);
__storeI328($l12 + 1360, 0);
__storeI328($l12 + 1328, 0);
__storeI328($l12 + 1296, 0);
__storeI328($l12 + 1264, 0);
__storeI328($l12 + 1232, 0);
__storeI328($l12 + 1200, 0);
__storeI328($l12 + 1168, 0);
$l20 = ($l12 + 1120) & 0xFFFFFFFF;
$l17 = 1;
$l21 = 0;
$l22 = 0;
$l18 = 0;
$l16 = 0;
$l23 = 0;
$l24 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = $l17;
$l4 = $l18;
do {
$t16 = ($l16 !== 16);
if ($t16) { break 1; }
$t17 = (((int)(($l23 === 0))) === 0);
if ($t17) { break 4; }
break 5;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = __add64($l14, -1);
$t18 = ($l14 === 0);
if ($t18) { break 2; }
$t19 = __loadI32($l4);
$l13 = $t19;
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$t20 = ($l13 !== $l15);
if ($t20) { continue 1; }
break;
}
$t21 = (((int)(($l23 === 0))) === 0);
if ($t21) { break 4; }
break 5;
} while (false);
do {
$t22 = __ltu64($l16, $l23);
if ($t22) { break 1; }
F68::run(($l12 + 232) & 0xFFFFFFFF, $l18, $l16, $l23, 4, 4121442881);
$t23 = __loadI32($l12 + 232);
$l18 = $t23;
$t24 = __loadI64($l12 + 240);
$l23 = $t24;
} while (false);
__storeI32((($l18 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
F189::run(($l12 + 208) & 0xFFFFFFFF, $l1, $l15);
$t25 = __loadI64($l12 + 224);
$l25 = $t25;
__storeI64($l12 + 696, $l25);
$t26 = __loadI64($l12 + 216);
__storeI64($l12 + 688, $t26);
$t27 = __loadI64($l12 + 208);
__storeI64($l12 + 680, $t27);
F1006::run(($l12 + 184) & 0xFFFFFFFF, ($l12 + 680) & 0xFFFFFFFF);
$t28 = __loadI64($l12 + 200);
$l14 = $t28;
$t29 = __loadI64($l12 + 192);
$l26 = $t29;
$t30 = __loadI32($l12 + 184);
$l4 = $t30;
do {
$t31 = ($l25 < 1);
if ($t31) { break 1; }
F61::run(($l12 + 680) & 0xFFFFFFFF);
} while (false);
$l13 = 0;
__storeI32($l12 + 1148, 0);
__storeI32($l12 + 1144, $l4);
__storeI64($l12 + 1160, $l14);
__storeI64($l12 + 1152, $l26);
do {
$l27 = (int)(($l14 < -6917529027641081856));
$t32 = ((($l27) ? ((__shru64($l14, 56)) & 31) : $l26) !== 14);
if ($t32) { break 1; }
$t33 = F20::run(($l27) ? (($l12 + 1144) & 0xFFFFFFFF) : $l4, 264232, 14);
$l13 = (int)(($t33 === 0));
} while (false);
do {
$t34 = ($l14 < 1);
if ($t34) { break 1; }
F61::run(($l12 + 1144) & 0xFFFFFFFF);
} while (false);
do {
$t35 = ($l13 === 0);
if ($t35) { break 1; }
do {
$t36 = __loadI328U($l12 + 1424);
$t37 = $t36;
if ($t37) { break 1; }
__storeI64($l12 + 672, 0);
__storeI64($l12 + 664, 2);
__storeI32($l12 + 660, 0);
__storeI32($l12 + 656, 263262);
F1005::run(($l12 + 1424) & 0xFFFFFFFF, $l1, $l15, ($l12 + 656) & 0xFFFFFFFF);
} while (false);
do {
$t38 = __loadI328U($l12 + 1392);
$t39 = $t38;
if ($t39) { break 1; }
__storeI64($l12 + 648, 0);
__storeI64($l12 + 640, 2);
__storeI32($l12 + 636, 0);
__storeI32($l12 + 632, 263073);
F1005::run(($l12 + 1392) & 0xFFFFFFFF, $l1, $l15, ($l12 + 632) & 0xFFFFFFFF);
} while (false);
do {
$t40 = __loadI328U($l12 + 1360);
$t41 = $t40;
if ($t41) { break 1; }
__storeI64($l12 + 624, 0);
__storeI64($l12 + 616, 1);
__storeI32($l12 + 612, 0);
__storeI32($l12 + 608, 266781);
F1005::run(($l12 + 1360) & 0xFFFFFFFF, $l1, $l15, ($l12 + 608) & 0xFFFFFFFF);
} while (false);
do {
$t42 = __loadI328U($l12 + 1328);
$t43 = $t42;
if ($t43) { break 1; }
__storeI64($l12 + 600, 0);
__storeI64($l12 + 592, 2);
__storeI32($l12 + 588, 0);
__storeI32($l12 + 584, 263256);
F1005::run(($l12 + 1328) & 0xFFFFFFFF, $l1, $l15, ($l12 + 584) & 0xFFFFFFFF);
} while (false);
do {
$t44 = __loadI328U($l12 + 1296);
$t45 = $t44;
if ($t45) { break 1; }
__storeI64($l12 + 576, 0);
__storeI64($l12 + 568, 2);
__storeI32($l12 + 564, 0);
__storeI32($l12 + 560, 263052);
F1005::run(($l12 + 1296) & 0xFFFFFFFF, $l1, $l15, ($l12 + 560) & 0xFFFFFFFF);
} while (false);
$t46 = __loadI328U($l12 + 1264);
$t47 = $t46;
if ($t47) { break 1; }
__storeI64($l12 + 552, 0);
__storeI64($l12 + 544, 2);
__storeI32($l12 + 540, 0);
__storeI32($l12 + 536, 266224);
F1005::run(($l12 + 1264) & 0xFFFFFFFF, $l1, $l15, ($l12 + 536) & 0xFFFFFFFF);
} while (false);
do {
$t48 = __loadI328U($l12 + 1232);
$t49 = $t48;
if ($t49) { break 1; }
__storeI64($l12 + 528, 0);
__storeI64($l12 + 520, 13);
__storeI32($l12 + 516, 0);
__storeI32($l12 + 512, 265325);
F1005::run(($l12 + 1232) & 0xFFFFFFFF, $l1, $l15, ($l12 + 512) & 0xFFFFFFFF);
} while (false);
do {
$t50 = __loadI328U($l12 + 1200);
$t51 = $t50;
if ($t51) { break 1; }
__storeI64($l12 + 504, 0);
__storeI64($l12 + 496, 17);
__storeI32($l12 + 492, 0);
__storeI32($l12 + 488, 267735);
F1005::run(($l12 + 1200) & 0xFFFFFFFF, $l1, $l15, ($l12 + 488) & 0xFFFFFFFF);
} while (false);
do {
$t52 = __loadI328U($l12 + 1168);
$t53 = $t52;
if ($t53) { break 1; }
__storeI64($l12 + 480, 0);
__storeI64($l12 + 472, 12);
__storeI32($l12 + 468, 0);
__storeI32($l12 + 464, 271593);
F1005::run(($l12 + 1168) & 0xFFFFFFFF, $l1, $l15, ($l12 + 464) & 0xFFFFFFFF);
} while (false);
do {
do {
$t54 = (($l21 & 255) === 0);
if ($t54) { break 1; }
$l21 = 1;
break 2;
} while (false);
do {
$t55 = F1394::run($l1, $l15);
$t56 = $t55 & 1;
if ($t56) { break 1; }
$l21 = 0;
break 2;
} while (false);
$l21 = 1;
$l22 = $l15;
$l24 = 1;
} while (false);
F1340::run(($l12 + 1112) & 0xFFFFFFFF, $l1, $l15);
$t57 = __loadI328U($l12 + 1112);
$t58 = ($t57 === 0);
if ($t58) { break 2; }
$t59 = __loadI64($l12 + 1136);
$l26 = $t59;
$t60 = F1395::run($l1, $l2, $l20);
$l14 = $t60;
do {
$t61 = ($l26 < 1);
if ($t61) { break 1; }
F61::run($l20);
} while (false);
$l16 = __add64($l16, 1);
$l17 = __add64($l17, 1);
$l15 = ((__shru64($l14, 32)) & 0xFFFFFFFF);
$t62 = (($l14 & 255) === 1);
if ($t62) { continue 1; }
break;
}
$t63 = (((int)(($l23 === 0))) === 0);
if ($t63) { break 2; }
break 3;
} while (false);
$t64 = ($l23 === 0);
if ($t64) { break 2; }
} while (false);
F70::run($l18);
} while (false);
do {
do {
do {
$t65 = (($l24 & 255) !== 1);
if ($t65) { break 1; }
F1392::run(($l12 + 1088) & 0xFFFFFFFF, $l1, $l22, $l3, $l11);
do {
$t66 = __loadI64($l12 + 1096);
$t67 = (((int)(($t66 === 0))) === 0);
if ($t67) { break 1; }
do {
$t68 = __loadI64($l12 + 1104);
$t69 = ($t68 === 0);
if ($t69) { break 1; }
$t70 = __loadI6432U($l12 + 1088);
F70::run($t70);
} while (false);
do {
$t71 = __loadI328U($l12 + 1168);
$t72 = ($t71 !== 1);
if ($t72) { break 1; }
F1066::run(($l12 + 1168) & 0xFFFFFFFF);
} while (false);
do {
$t73 = __loadI328U($l12 + 1200);
$t74 = ($t73 !== 1);
if ($t74) { break 1; }
F1066::run(($l12 + 1200) & 0xFFFFFFFF);
} while (false);
do {
$t75 = __loadI328U($l12 + 1232);
$t76 = ($t75 !== 1);
if ($t76) { break 1; }
F1066::run(($l12 + 1232) & 0xFFFFFFFF);
} while (false);
do {
$t77 = __loadI328U($l12 + 1264);
$t78 = ($t77 !== 1);
if ($t78) { break 1; }
F1066::run(($l12 + 1264) & 0xFFFFFFFF);
} while (false);
do {
$t79 = __loadI328U($l12 + 1296);
$t80 = ($t79 !== 1);
if ($t80) { break 1; }
F1066::run(($l12 + 1296) & 0xFFFFFFFF);
} while (false);
do {
$t81 = __loadI328U($l12 + 1328);
$t82 = ($t81 !== 1);
if ($t82) { break 1; }
F1066::run(($l12 + 1328) & 0xFFFFFFFF);
} while (false);
do {
$t83 = __loadI328U($l12 + 1360);
$t84 = ($t83 !== 1);
if ($t84) { break 1; }
F1066::run(($l12 + 1360) & 0xFFFFFFFF);
} while (false);
do {
$t85 = __loadI328U($l12 + 1392);
$t86 = ($t85 !== 1);
if ($t86) { break 1; }
F1066::run(($l12 + 1392) & 0xFFFFFFFF);
} while (false);
$l13 = 0;
$t87 = __loadI328U($l12 + 1424);
$t88 = ($t87 !== 1);
if ($t88) { break 5; }
F1066::run(($l12 + 1424) & 0xFFFFFFFF);
break 5;
} while (false);
do {
do {
$t89 = __loadI328U($l12 + 1232);
$t90 = $t89 & 1;
if ($t90) { break 1; }
$l16 = 0;
$l14 = 17;
$l4 = 263210;
$l13 = 0;
break 2;
} while (false);
$t91 = __loadI32($l12 + 1240);
$l4 = $t91;
$t92 = __loadI32($l12 + 1244);
$l13 = $t92;
$t93 = __loadI64($l12 + 1248);
$l14 = $t93;
$t94 = __loadI64($l12 + 1256);
$l16 = $t94;
} while (false);
__storeI64($l12 + 448, $l14);
__storeI32($l12 + 444, $l13);
__storeI32($l12 + 440, $l4);
__storeI64($l12 + 456, $l16);
F1006::run(($l12 + 160) & 0xFFFFFFFF, ($l12 + 440) & 0xFFFFFFFF);
__storeI32($l12 + 324, 0);
$t95 = __loadI64($l12 + 176);
$l14 = $t95;
__storeI64($l12 + 336, $l14);
$t96 = __loadI64($l12 + 168);
$l17 = $t96;
__storeI64($l12 + 328, $l17);
$t97 = __loadI32($l12 + 160);
$l13 = $t97;
__storeI32($l12 + 320, $l13);
do {
$t98 = ($l16 < 1);
if ($t98) { break 1; }
F61::run(($l12 + 440) & 0xFFFFFFFF);
} while (false);
$l4 = 0;
do {
$l15 = (int)(($l14 < -6917529027641081856));
$t99 = ((($l15) ? ((__shru64($l14, 56)) & 31) : $l17) !== 14);
if ($t99) { break 1; }
$t100 = F20::run(($l15) ? (($l12 + 320) & 0xFFFFFFFF) : $l13, 270232, 14);
$l4 = (int)(($t100 === 0));
} while (false);
do {
$t101 = ($l14 < 1);
if ($t101) { break 1; }
F61::run(($l12 + 320) & 0xFFFFFFFF);
} while (false);
do {
do {
$t102 = __loadI328U($l12 + 1168);
$t103 = $t102 & 1;
if ($t103) { break 1; }
$l16 = 0;
$l14 = 3;
$l13 = 272200;
$l15 = 0;
break 2;
} while (false);
$t104 = __loadI32($l12 + 1176);
$l13 = $t104;
$t105 = __loadI32($l12 + 1180);
$l15 = $t105;
$t106 = __loadI64($l12 + 1184);
$l14 = $t106;
$t107 = __loadI64($l12 + 1192);
$l16 = $t107;
} while (false);
__storeI64($l12 + 424, $l14);
__storeI32($l12 + 420, $l15);
__storeI32($l12 + 416, $l13);
__storeI64($l12 + 432, $l16);
F1006::run(($l12 + 136) & 0xFFFFFFFF, ($l12 + 416) & 0xFFFFFFFF);
__storeI32($l12 + 300, 0);
$t108 = __loadI64($l12 + 152);
$l14 = $t108;
__storeI64($l12 + 312, $l14);
$t109 = __loadI64($l12 + 144);
$l17 = $t109;
__storeI64($l12 + 304, $l17);
$t110 = __loadI32($l12 + 136);
$l13 = $t110;
__storeI32($l12 + 296, $l13);
do {
$t111 = ($l16 < 1);
if ($t111) { break 1; }
F61::run(($l12 + 416) & 0xFFFFFFFF);
} while (false);
$l15 = 0;
do {
$l1 = (int)(($l14 < -6917529027641081856));
$t112 = ((($l1) ? ((__shru64($l14, 56)) & 31) : $l17) !== 6);
if ($t112) { break 1; }
$t113 = F20::run(($l1) ? (($l12 + 296) & 0xFFFFFFFF) : $l13, 265122, 6);
$l15 = (int)(($t113 === 0));
} while (false);
do {
$t114 = ($l14 < 1);
if ($t114) { break 1; }
F61::run(($l12 + 296) & 0xFFFFFFFF);
} while (false);
do {
do {
$t115 = __loadI328U($l12 + 1200);
$t116 = ($t115 === 0);
if ($t116) { break 1; }
$t117 = __loadI64($l12 + 1224);
__storeI64($l12 + 1080, $t117);
$t118 = __loadI64($l12 + 1216);
__storeI64($l12 + 1072, $t118);
$t119 = __loadI64($l12 + 1208);
__storeI64($l12 + 1064, $t119);
F1019::run(($l12 + 1016) & 0xFFFFFFFF, ($l12 + 1064) & 0xFFFFFFFF);
$t120 = __loadI64($l12 + 1080);
$t121 = ($t120 < 1);
if ($t121) { break 2; }
F61::run(($l12 + 1064) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l12 + 1024, 0);
__storeI64($l12 + 1016, 4607182418800017408);
__storeI64($l12 + 1032, 0);
__storeI64($l12 + 1048, 0);
__storeI64($l12 + 1040, 4607182418800017408);
__storeI64($l12 + 1056, 0);
} while (false);
$t122 = F1169::run($l9, $l10);
$l28 = $t122;
do {
do {
$t123 = __loadI328U($l12 + 1424);
$t124 = ($t123 === 0);
if ($t124) { break 1; }
$t125 = __loadI64($l12 + 1448);
__storeI64($l12 + 1008, $t125);
$t126 = __loadI64($l12 + 1440);
__storeI64($l12 + 1000, $t126);
$t127 = __loadI64($l12 + 1432);
__storeI64($l12 + 992, $t127);
$t128 = ($l4 === 0);
if ($t128) { break 2; }
F1012::run(($l12 + 120) & 0xFFFFFFFF, ($l12 + 992) & 0xFFFFFFFF, $l9, 12.0);
$t129 = __loadI64($l12 + 128);
$l14 = $t129;
$t130 = __loadI64($l12 + 120);
$l16 = $t130;
do {
$t131 = __loadI64($l12 + 1008);
$t132 = ($t131 < 1);
if ($t132) { break 1; }
F61::run(($l12 + 992) & 0xFFFFFFFF);
} while (false);
$l29 = (($l16 === 0)) ? ($l9 * (0.5)) : (\unpack('e', \pack('q', $l14))[1]);
break 5;
} while (false);
$l29 = ($l4) ? ($l9 * (0.5)) : (0.5);
break 4;
} while (false);
$t133 = F1402::run(($l12 + 992) & 0xFFFFFFFF, 0.5);
$l29 = $t133;
$t134 = __loadI64($l12 + 1008);
$t135 = ($t134 > 0);
if ($t135) { break 2; }
break 3;
} while (false);
do {
$t136 = __loadI328U($l12 + 1168);
$t137 = ($t136 !== 1);
if ($t137) { break 1; }
F1066::run(($l12 + 1168) & 0xFFFFFFFF);
} while (false);
do {
$t138 = __loadI328U($l12 + 1200);
$t139 = ($t138 !== 1);
if ($t139) { break 1; }
F1066::run(($l12 + 1200) & 0xFFFFFFFF);
} while (false);
do {
$t140 = __loadI328U($l12 + 1232);
$t141 = ($t140 !== 1);
if ($t141) { break 1; }
F1066::run(($l12 + 1232) & 0xFFFFFFFF);
} while (false);
do {
$t142 = __loadI328U($l12 + 1264);
$t143 = ($t142 !== 1);
if ($t143) { break 1; }
F1066::run(($l12 + 1264) & 0xFFFFFFFF);
} while (false);
do {
$t144 = __loadI328U($l12 + 1296);
$t145 = ($t144 !== 1);
if ($t145) { break 1; }
F1066::run(($l12 + 1296) & 0xFFFFFFFF);
} while (false);
do {
$t146 = __loadI328U($l12 + 1328);
$t147 = ($t146 !== 1);
if ($t147) { break 1; }
F1066::run(($l12 + 1328) & 0xFFFFFFFF);
} while (false);
do {
$t148 = __loadI328U($l12 + 1360);
$t149 = ($t148 !== 1);
if ($t149) { break 1; }
F1066::run(($l12 + 1360) & 0xFFFFFFFF);
} while (false);
do {
$t150 = __loadI328U($l12 + 1392);
$t151 = ($t150 !== 1);
if ($t151) { break 1; }
F1066::run(($l12 + 1392) & 0xFFFFFFFF);
} while (false);
$l13 = 0;
$t152 = __loadI328U($l12 + 1424);
$t153 = ($t152 !== 1);
if ($t153) { break 3; }
F1066::run(($l12 + 1424) & 0xFFFFFFFF);
break 3;
} while (false);
F61::run(($l12 + 992) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t154 = __loadI328U($l12 + 1392);
$t155 = ($t154 === 0);
if ($t155) { break 1; }
$t156 = __loadI64($l12 + 1416);
__storeI64($l12 + 984, $t156);
$t157 = __loadI64($l12 + 1408);
__storeI64($l12 + 976, $t157);
$t158 = __loadI64($l12 + 1400);
__storeI64($l12 + 968, $t158);
$t159 = ($l4 === 0);
if ($t159) { break 2; }
F1012::run(($l12 + 104) & 0xFFFFFFFF, ($l12 + 968) & 0xFFFFFFFF, $l10, 12.0);
$t160 = __loadI64($l12 + 112);
$l14 = $t160;
$t161 = __loadI64($l12 + 104);
$l16 = $t161;
do {
$t162 = __loadI64($l12 + 984);
$t163 = ($t162 < 1);
if ($t163) { break 1; }
F61::run(($l12 + 968) & 0xFFFFFFFF);
} while (false);
$l30 = (($l16 === 0)) ? ($l10 * (0.5)) : (\unpack('e', \pack('q', $l14))[1]);
break 3;
} while (false);
$l30 = ($l4) ? ($l10 * (0.5)) : (0.5);
break 2;
} while (false);
$t164 = F1402::run(($l12 + 968) & 0xFFFFFFFF, 0.5);
$l30 = $t164;
$t165 = __loadI64($l12 + 984);
$t166 = ($t165 <= 0);
if ($t166) { break 1; }
F61::run(($l12 + 968) & 0xFFFFFFFF);
} while (false);
$l31 = $l28 * (0.7071067811865475);
do {
do {
do {
$t167 = __loadI328U($l12 + 1360);
$t168 = ($t167 === 0);
if ($t168) { break 1; }
$t169 = __loadI64($l12 + 1384);
__storeI64($l12 + 960, $t169);
$t170 = __loadI64($l12 + 1376);
__storeI64($l12 + 952, $t170);
$t171 = __loadI64($l12 + 1368);
__storeI64($l12 + 944, $t171);
$t172 = ($l4 === 0);
if ($t172) { break 2; }
F1012::run(($l12 + 88) & 0xFFFFFFFF, ($l12 + 944) & 0xFFFFFFFF, $l31, 12.0);
$t173 = __loadI64($l12 + 96);
$l14 = $t173;
$t174 = __loadI64($l12 + 88);
$l16 = $t174;
do {
$t175 = __loadI64($l12 + 960);
$t176 = ($t175 < 1);
if ($t176) { break 1; }
F61::run(($l12 + 944) & 0xFFFFFFFF);
} while (false);
$l28 = (($l16 === 0)) ? ($l31 * (0.5)) : (\unpack('e', \pack('q', $l14))[1]);
break 3;
} while (false);
$l28 = ($l4) ? ($l31 * (0.5)) : (0.5);
break 2;
} while (false);
$t177 = F1402::run(($l12 + 944) & 0xFFFFFFFF, 0.5);
$l28 = $t177;
$t178 = __loadI64($l12 + 960);
$t179 = ($t178 <= 0);
if ($t179) { break 1; }
F61::run(($l12 + 944) & 0xFFFFFFFF);
} while (false);
$l32 = $l29;
do {
$t180 = __loadI328U($l12 + 1328);
$t181 = ($t180 === 0);
if ($t181) { break 1; }
$t182 = __loadI64($l12 + 1352);
__storeI64($l12 + 936, $t182);
$t183 = __loadI64($l12 + 1344);
__storeI64($l12 + 928, $t183);
$t184 = __loadI64($l12 + 1336);
__storeI64($l12 + 920, $t184);
do {
$t185 = ($l4 === 0);
if ($t185) { break 1; }
F1012::run(($l12 + 72) & 0xFFFFFFFF, ($l12 + 920) & 0xFFFFFFFF, $l9, 12.0);
$t186 = __loadI64($l12 + 80);
$l14 = $t186;
$t187 = __loadI64($l12 + 72);
$l16 = $t187;
do {
$t188 = __loadI64($l12 + 936);
$t189 = ($t188 < 1);
if ($t189) { break 1; }
F61::run(($l12 + 920) & 0xFFFFFFFF);
} while (false);
$l32 = (($l16 === 0)) ? $l29 : (\unpack('e', \pack('q', $l14))[1]);
break 2;
} while (false);
$t190 = F1402::run(($l12 + 920) & 0xFFFFFFFF, $l29);
$l32 = $t190;
$t191 = __loadI64($l12 + 936);
$t192 = ($t191 <= 0);
if ($t192) { break 1; }
F61::run(($l12 + 920) & 0xFFFFFFFF);
} while (false);
$l9 = $l30;
do {
$t193 = __loadI328U($l12 + 1296);
$t194 = ($t193 === 0);
if ($t194) { break 1; }
$t195 = __loadI64($l12 + 1320);
__storeI64($l12 + 912, $t195);
$t196 = __loadI64($l12 + 1312);
__storeI64($l12 + 904, $t196);
$t197 = __loadI64($l12 + 1304);
__storeI64($l12 + 896, $t197);
do {
$t198 = ($l4 === 0);
if ($t198) { break 1; }
F1012::run(($l12 + 56) & 0xFFFFFFFF, ($l12 + 896) & 0xFFFFFFFF, $l10, 12.0);
$t199 = __loadI64($l12 + 64);
$l14 = $t199;
$t200 = __loadI64($l12 + 56);
$l16 = $t200;
do {
$t201 = __loadI64($l12 + 912);
$t202 = ($t201 < 1);
if ($t202) { break 1; }
F61::run(($l12 + 896) & 0xFFFFFFFF);
} while (false);
$l9 = (($l16 === 0)) ? $l30 : (\unpack('e', \pack('q', $l14))[1]);
break 2;
} while (false);
$t203 = F1402::run(($l12 + 896) & 0xFFFFFFFF, $l30);
$l9 = $t203;
$t204 = __loadI64($l12 + 912);
$t205 = ($t204 <= 0);
if ($t205) { break 1; }
F61::run(($l12 + 896) & 0xFFFFFFFF);
} while (false);
do {
do {
$t206 = __loadI328U($l12 + 1264);
$t207 = $t206;
if ($t207) { break 1; }
$l10 = 0.0;
break 2;
} while (false);
$t208 = __loadI64($l12 + 1288);
__storeI64($l12 + 888, $t208);
$t209 = __loadI64($l12 + 1280);
__storeI64($l12 + 880, $t209);
$t210 = __loadI64($l12 + 1272);
__storeI64($l12 + 872, $t210);
do {
do {
$t211 = $l4;
if ($t211) { break 1; }
$t212 = F1402::run(($l12 + 872) & 0xFFFFFFFF, 0.0);
$l10 = $t212;
$t213 = __loadI64($l12 + 888);
$t214 = ($t213 > 0);
if ($t214) { break 2; }
break 3;
} while (false);
F1012::run(($l12 + 40) & 0xFFFFFFFF, ($l12 + 872) & 0xFFFFFFFF, $l31, 12.0);
$t215 = __loadI64($l12 + 48);
$l14 = $t215;
$t216 = __loadI64($l12 + 40);
$l16 = $t216;
do {
$t217 = __loadI64($l12 + 888);
$t218 = ($t217 < 1);
if ($t218) { break 1; }
F61::run(($l12 + 872) & 0xFFFFFFFF);
} while (false);
$l10 = (($l16 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l14))[1]);
break 2;
} while (false);
F61::run(($l12 + 872) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
$l13 = 0;
do {
$t219 = __loadF64($l12 + 1024);
$t220 = (((int)(((\abs($t219)) < (1.0E-6)))) === 0);
if ($t220) { break 1; }
$l13 = 0;
$t221 = __loadF64($l12 + 1032);
$t222 = (((int)(((\abs($t221)) < (1.0E-6)))) === 0);
if ($t222) { break 1; }
$l13 = 1;
} while (false);
do {
$t223 = __loadF64($l8 + 8);
$t224 = (((int)(((\abs($t223)) < (1.0E-6)))) === 0);
if ($t224) { break 1; }
$t225 = __loadF64($l8 + 16);
$t226 = (((int)(((\abs($t225)) < (1.0E-6)))) === 0);
if ($t226) { break 1; }
$l1 = $l13;
} while (false);
do {
do {
$t227 = $l4;
if ($t227) { break 1; }
$t228 = ($l1 === 0);
if ($t228) { break 2; }
__storeI32($l0 + 144, 16843009);
__storeI328($l0 + 8, 0);
$l13 = 1;
__storeI328($l0 + 148, 1);
__storeI328($l0 + 152, 0);
__storeI328($l0 + 151, $l15);
__storeI3216($l0 + 149, 1024);
$t229 = __loadF64($l12 + 1016);
$l7 = $t229;
$l6 = \abs($l7);
__storeF64($l0 + 136, $l10 * $l6);
$t230 = __loadF64($l12 + 1040);
$l10 = $t230;
$t231 = __loadF64($l12 + 1056);
$t232 = $l9 * $l10;
$l9 = $t231;
__storeF64($l0 + 128, $t232 + $l9);
$t233 = __loadF64($l12 + 1048);
$t234 = $l32 * $l7;
$l32 = $t233;
__storeF64($l0 + 120, $t234 + $l32);
__storeF64($l0 + 112, $l28 * (\abs($l10)));
__storeF64($l0 + 104, $l28 * $l6);
__storeF64($l0 + 96, $l9 + ($l30 * $l10));
__storeF64($l0 + 88, $l32 + ($l29 * $l7));
$t235 = __loadI64($l12 + 1104);
__storeI64($l0 + 80, $t235);
$t236 = __loadI64($l12 + 1096);
__storeI64($l0 + 72, $t236);
$t237 = __loadI64($l12 + 1088);
__storeI64($l0 + 64, $t237);
break 3;
} while (false);
F1020::run(($l12 + 728) & 0xFFFFFFFF, $l8, ($l12 + 1016) & 0xFFFFFFFF);
do {
$t238 = __loadF64($l12 + 736);
$t239 = (((int)(((\abs($t238)) < (1.0E-6)))) === 0);
if ($t239) { break 1; }
$t240 = __loadF64($l12 + 744);
$t241 = (((int)(((\abs($t240)) < (1.0E-6)))) === 0);
if ($t241) { break 1; }
F1235::run(($l12 + 24) & 0xFFFFFFFF, ($l12 + 728) & 0xFFFFFFFF, $l29, $l30);
$t242 = __loadF64($l12 + 24);
$l29 = $t242;
$t243 = __loadF64($l12 + 32);
$l30 = $t243;
F1235::run(($l12 + 8) & 0xFFFFFFFF, ($l12 + 728) & 0xFFFFFFFF, $l32, $l9);
$t244 = __loadF64($l12 + 8);
$l9 = $t244;
$t245 = __loadF64($l12 + 16);
$l32 = $t245;
__storeI328($l0 + 152, 0);
__storeI328($l0 + 151, $l15);
__storeI3216($l0 + 149, 1024);
__storeI32($l0 + 145, 16843009);
__storeI328($l0 + 144, 0);
__storeF64($l0 + 96, $l30 - $l7);
__storeF64($l0 + 88, $l29 - $l6);
__storeI328($l0 + 8, 0);
$t246 = __loadI64($l12 + 1088);
__storeI64($l0 + 64, $t246);
$t247 = __loadI64($l12 + 1096);
__storeI64($l0 + 72, $t247);
$t248 = __loadI64($l12 + 1104);
__storeI64($l0 + 80, $t248);
__storeF64($l0 + 128, $l32 - $l7);
__storeF64($l0 + 120, $l9 - $l6);
$t249 = __loadF64($l12 + 728);
$l9 = \abs($t249);
__storeF64($l0 + 136, $l10 * $l9);
$t250 = __loadF64($l12 + 752);
__storeF64($l0 + 112, $l28 * (\abs($t250)));
__storeF64($l0 + 104, $l28 * $l9);
$l13 = 1;
break 3;
} while (false);
__copy($__bloodpdfEngineM, $l19, ($l12 + 728) & 0xFFFFFFFF, 48);
__storeI328($l0 + 152, 0);
__storeI328($l0 + 151, $l15);
__storeI3216($l0 + 149, 1024);
__storeI32($l0 + 145, 16843009);
__storeI328($l0 + 144, 0);
__storeF64($l0 + 136, $l10);
__storeF64($l0 + 128, $l9);
__storeF64($l0 + 120, $l32);
__storeF64($l0 + 112, $l28);
__storeF64($l0 + 104, $l28);
__storeF64($l0 + 96, $l30);
__storeF64($l0 + 88, $l29);
$l13 = 1;
__storeI328($l0 + 8, 1);
$t251 = __loadI64($l12 + 1088);
__storeI64($l0 + 64, $t251);
$t252 = __loadI64($l12 + 1096);
__storeI64($l0 + 72, $t252);
$t253 = __loadI64($l12 + 1104);
__storeI64($l0 + 80, $t253);
break 2;
} while (false);
__storeI64($l12 + 832, 0);
__storeI64($l12 + 840, 0);
$t254 = __loadF64($l5 + 16);
__storeF64($l12 + 824, $t254);
$t255 = __loadF64($l5 + 8);
__storeF64($l12 + 864, $t255);
$t256 = __loadF64($l5);
__storeF64($l12 + 856, $t256);
$t257 = __loadF64($l5 + 24);
__storeF64($l12 + 848, $t257);
F1020::run(($l12 + 368) & 0xFFFFFFFF, $l8, ($l12 + 824) & 0xFFFFFFFF);
F1020::run(($l12 + 776) & 0xFFFFFFFF, ($l12 + 368) & 0xFFFFFFFF, ($l12 + 1016) & 0xFFFFFFFF);
$l13 = 1;
__storeI328($l0 + 8, 1);
__copy($__bloodpdfEngineM, $l19, ($l12 + 776) & 0xFFFFFFFF, 48);
__storeI328($l0 + 152, 0);
__storeI328($l0 + 151, $l15);
__storeI3216($l0 + 149, 1024);
__storeI32($l0 + 145, 16843009);
__storeI328($l0 + 144, 0);
__storeF64($l0 + 136, $l10);
__storeF64($l0 + 128, $l9);
__storeF64($l0 + 120, $l32);
__storeF64($l0 + 112, $l28);
__storeF64($l0 + 104, $l28);
__storeF64($l0 + 96, $l30);
__storeF64($l0 + 88, $l29);
$t258 = __loadI64($l12 + 1088);
__storeI64($l0 + 64, $t258);
$t259 = __loadI64($l12 + 1096);
__storeI64($l0 + 72, $t259);
$t260 = __loadI64($l12 + 1104);
__storeI64($l0 + 80, $t260);
} while (false);
__storeI328($l0, $l13);
$__bloodpdfEngineG0 = ($l12 + 1456) & 0xFFFFFFFF;
}
}
