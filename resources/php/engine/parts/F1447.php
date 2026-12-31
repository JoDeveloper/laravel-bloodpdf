<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1447 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 1728) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = 0;
do {
$t0 = __loadI64($l0 + 152);
$l11 = $t0;
$t1 = !__ltu64($l1, $l11);
if ($t1) { break 1; }
__storeI64($l9 + 824, 0);
__storeI64($l9 + 816, 9);
__storeI32($l9 + 812, 0);
__storeI32($l9 + 808, 267760);
F1005::run(($l9 + 1424) & 0xFFFFFFFF, $l0, $l1, ($l9 + 808) & 0xFFFFFFFF);
do {
do {
$t2 = __loadI328U($l9 + 1424);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = __loadI64($l9 + 1448);
__storeI64($l9 + 1472, $t4);
$t5 = __loadI64($l9 + 1440);
__storeI64($l9 + 1464, $t5);
$t6 = __loadI64($l9 + 1432);
__storeI64($l9 + 1456, $t6);
F1019::run(($l9 + 760) & 0xFFFFFFFF, ($l9 + 1456) & 0xFFFFFFFF);
do {
$t7 = __loadI64($l9 + 1472);
$t8 = ($t7 < 1);
if ($t8) { break 1; }
F61::run(($l9 + 1456) & 0xFFFFFFFF);
} while (false);
F1020::run(($l9 + 832) & 0xFFFFFFFF, $l2, ($l9 + 760) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 832) & 0xFFFFFFFF, $l2, 48);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 1376) & 0xFFFFFFFF, ($l9 + 832) & 0xFFFFFFFF, 48);
$t9 = __loadI32($l0 + 144);
$l1 = ((($t9 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l12 = ((($l9 + 1648) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l13 = ((($l9 + 424) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ((($l9 + 1048) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l15 = ((($l9 + 1104) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l16 = ((($l9 + 1160) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = ((($l9 + 1240) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = ((($l9 + 1296) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l19 = ((($l9 + 520) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t10 = __loadI64($l8 + 16);
$l20 = $t10;
$t11 = __loadI64($l8 + 8);
$l21 = $t11;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = __loadI32($l1);
$l2 = $t12;
$t13 = ($l2 === 4294967295);
if ($t13) { break 2; }
do {
do {
do {
do {
do {
$l22 = $l2;
$t14 = !__ltu64($l22, $l11);
if ($t14) { break 1; }
$t15 = __loadI32($l0 + 144);
$l23 = ($t15 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t16 = __loadI328U($l23 + 26);
$t17 = ($t16 !== 1);
if ($t17) { break 5; }
do {
do {
$t18 = __loadI64($l7 + 1344);
$t19 = !__ltu64($l22, $t18);
if ($t19) { break 1; }
$t20 = __loadI64($l7 + 264);
$t21 = __loadI32($l7 + 1336);
$t22 = __loadI32((($t21 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t22;
$t23 = __ltu64($l1, $t20);
if ($t23) { break 2; }
F41::run(1789992039, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l9 + 1640, 0);
__storeI64($l9 + 1632, 7);
__storeI32($l9 + 1628, 0);
__storeI32($l9 + 1624, 263113);
F1005::run(($l9 + 424) & 0xFFFFFFFF, $l0, $l2, ($l9 + 1624) & 0xFFFFFFFF);
$t24 = __loadI328U($l9 + 424);
$t25 = $t24;
if ($t25) { break 3; }
break 4;
} while (false);
$t26 = __loadI32($l7 + 256);
$t27 = __loadI328U((($t26 + (__mul32($l1, 2936))) & 0xFFFFFFFF) + 2851);
$t28 = ($t27 === 20);
if ($t28) { break 5; }
break 4;
} while (false);
F41::run(2006229410, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = __loadI64($l13 + 16);
__storeI64($l9 + 1720, $t29);
$t30 = __loadI64($l13 + 8);
__storeI64($l9 + 1712, $t30);
$t31 = __loadI64($l13);
__storeI64($l9 + 1704, $t31);
F59::run(($l9 + 288) & 0xFFFFFFFF, ($l9 + 1704) & 0xFFFFFFFF);
$t32 = __loadI64($l9 + 304);
$l24 = $t32;
__storeI64($l9 + 1616, $l24);
$t33 = __loadI64($l9 + 296);
__storeI64($l9 + 1608, $t33);
$t34 = __loadI64($l9 + 288);
__storeI64($l9 + 1600, $t34);
do {
$t35 = __loadI64($l9 + 1720);
$t36 = ($t35 < 1);
if ($t36) { break 1; }
F61::run(($l9 + 1704) & 0xFFFFFFFF);
} while (false);
F1006::run(($l9 + 264) & 0xFFFFFFFF, ($l9 + 1600) & 0xFFFFFFFF);
__storeI32($l9 + 1532, 0);
$t37 = __loadI64($l9 + 280);
$l22 = $t37;
__storeI64($l9 + 1544, $l22);
$t38 = __loadI64($l9 + 272);
$l25 = $t38;
__storeI64($l9 + 1536, $l25);
$t39 = __loadI32($l9 + 264);
$l26 = $t39;
__storeI32($l9 + 1528, $l26);
do {
$t40 = ($l24 < 1);
if ($t40) { break 1; }
F61::run(($l9 + 1600) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
do {
$l27 = (int)(($l22 < -6917529027641081856));
$t41 = ((($l27) ? ((__shru64($l22, 56)) & 31) : $l25) !== 4);
if ($t41) { break 1; }
$t42 = __loadI32((($l27) ? (($l9 + 1528) & 0xFFFFFFFF) : $l26));
$l1 = (int)(($t42 === 1701736302));
} while (false);
do {
$t43 = ($l22 < 1);
if ($t43) { break 1; }
F61::run(($l9 + 1528) & 0xFFFFFFFF);
} while (false);
$t44 = $l1;
if ($t44) { break 3; }
} while (false);
__storeI64($l9 + 1592, 0);
__storeI64($l9 + 1584, 5);
__storeI32($l9 + 1580, 0);
__storeI32($l9 + 1576, 270787);
F1005::run(($l9 + 1648) & 0xFFFFFFFF, $l0, $l2, ($l9 + 1576) & 0xFFFFFFFF);
$t45 = __loadI328U($l9 + 1648);
$t46 = ($t45 === 0);
if ($t46) { break 1; }
$t47 = __loadI64($l12 + 16);
__storeI64($l9 + 1696, $t47);
$t48 = __loadI64($l12 + 8);
__storeI64($l9 + 1688, $t48);
$t49 = __loadI64($l12);
__storeI64($l9 + 1680, $t49);
F1008::run(($l9 + 1504) & 0xFFFFFFFF, ($l9 + 1680) & 0xFFFFFFFF);
do {
$t50 = __loadI64($l9 + 1696);
$t51 = ($t50 < 1);
if ($t51) { break 1; }
F61::run(($l9 + 1680) & 0xFFFFFFFF);
} while (false);
$t52 = __loadI64($l9 + 1520);
$l28 = $t52;
$t53 = __loadI64($l9 + 1512);
$l29 = $t53;
$l22 = $l29;
$t54 = __loadI32($l9 + 1504);
$l30 = $t54;
$l1 = $l30;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t55 = ($l22 === 0);
if ($t55) { break 2; }
do {
do {
$t56 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l24 = $t56;
$t57 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l26 = (int)(($l24 < -6917529027641081856));
$t58 = ((($l26) ? ((__shru64($l24, 56)) & 31) : $t57) !== 7);
if ($t58) { break 1; }
$t59 = __loadI32($l1);
$t60 = F20::run(($l26) ? $l1 : $t59, 263113, 7);
$t61 = $t60;
if ($t61) { break 1; }
F59::run(($l9 + 240) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t62 = __loadI64($l9 + 256);
$l25 = $t62;
__storeI64($l9 + 1568, $l25);
$t63 = __loadI64($l9 + 248);
__storeI64($l9 + 1560, $t63);
$t64 = __loadI64($l9 + 240);
__storeI64($l9 + 1552, $t64);
F1006::run(($l9 + 216) & 0xFFFFFFFF, ($l9 + 1552) & 0xFFFFFFFF);
__storeI32($l9 + 1484, 0);
$t65 = __loadI64($l9 + 232);
$l24 = $t65;
__storeI64($l9 + 1496, $l24);
$t66 = __loadI64($l9 + 224);
$l31 = $t66;
__storeI64($l9 + 1488, $l31);
$t67 = __loadI32($l9 + 216);
$l27 = $t67;
__storeI32($l9 + 1480, $l27);
do {
$t68 = ($l25 < 1);
if ($t68) { break 1; }
F61::run(($l9 + 1552) & 0xFFFFFFFF);
} while (false);
$l26 = 0;
do {
$l32 = (int)(($l24 < -6917529027641081856));
$t69 = ((($l32) ? ((__shru64($l24, 56)) & 31) : $l31) !== 4);
if ($t69) { break 1; }
$t70 = __loadI32((($l32) ? (($l9 + 1480) & 0xFFFFFFFF) : $l27));
$l26 = (int)(($t70 === 1701736302));
} while (false);
do {
$t71 = ($l24 < 1);
if ($t71) { break 1; }
F61::run(($l9 + 1480) & 0xFFFFFFFF);
} while (false);
$t72 = $l26;
if ($t72) { break 2; }
} while (false);
$l22 = __add64($l22, -1);
$l1 = ($l1 + 48) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F417::run($l30, $l29, $l28);
break 3;
} while (false);
F417::run($l30, $l29, $l28);
} while (false);
F189::run(($l9 + 192) & 0xFFFFFFFF, $l0, $l2);
$t73 = __loadI64($l9 + 208);
$l25 = $t73;
__storeI64($l9 + 752, $l25);
$t74 = __loadI64($l9 + 200);
__storeI64($l9 + 744, $t74);
$t75 = __loadI64($l9 + 192);
__storeI64($l9 + 736, $t75);
F1006::run(($l9 + 168) & 0xFFFFFFFF, ($l9 + 736) & 0xFFFFFFFF);
$t76 = __loadI64($l9 + 184);
$l22 = $t76;
$t77 = __loadI64($l9 + 176);
$l24 = $t77;
$t78 = __loadI32($l9 + 168);
$l1 = $t78;
do {
$t79 = ($l25 < 1);
if ($t79) { break 1; }
F61::run(($l9 + 736) & 0xFFFFFFFF);
} while (false);
__storeI64($l9 + 1368, $l22);
__storeI64($l9 + 1360, $l24);
__storeI32($l9 + 1356, 0);
__storeI32($l9 + 1352, $l1);
__storeI64($l9 + 728, 0);
__storeI64($l9 + 720, 9);
__storeI32($l9 + 716, 0);
__storeI32($l9 + 712, 270856);
F1005::run(($l9 + 1296) & 0xFFFFFFFF, $l0, $l2, ($l9 + 712) & 0xFFFFFFFF);
do {
$t80 = __loadI328U($l9 + 1296);
$t81 = ($t80 === 0);
if ($t81) { break 1; }
$t82 = __loadI64($l18 + 16);
__storeI64($l9 + 1344, $t82);
$t83 = __loadI64($l18 + 8);
__storeI64($l9 + 1336, $t83);
$t84 = __loadI64($l18);
__storeI64($l9 + 1328, $t84);
F59::run(($l9 + 144) & 0xFFFFFFFF, ($l9 + 1328) & 0xFFFFFFFF);
$t85 = __loadI64($l9 + 160);
$l31 = $t85;
$t86 = __loadI64($l9 + 152);
$l25 = $t86;
$t87 = __loadI32($l9 + 148);
$l26 = $t87;
$t88 = __loadI32($l9 + 144);
$l27 = $t88;
do {
$t89 = __loadI64($l9 + 1344);
$t90 = ($t89 < 1);
if ($t90) { break 1; }
F61::run(($l9 + 1328) & 0xFFFFFFFF);
} while (false);
__storeI64($l9 + 696, $l25);
__storeI32($l9 + 692, $l26);
__storeI32($l9 + 688, $l27);
__storeI64($l9 + 704, $l31);
F1006::run(($l9 + 120) & 0xFFFFFFFF, ($l9 + 688) & 0xFFFFFFFF);
__storeI32($l9 + 476, 0);
$t91 = __loadI64($l9 + 136);
$l25 = $t91;
__storeI64($l9 + 488, $l25);
$t92 = __loadI64($l9 + 128);
$l28 = $t92;
__storeI64($l9 + 480, $l28);
$t93 = __loadI32($l9 + 120);
$l26 = $t93;
__storeI32($l9 + 472, $l26);
do {
$t94 = ($l31 < 1);
if ($t94) { break 1; }
F61::run(($l9 + 688) & 0xFFFFFFFF);
} while (false);
do {
$l27 = (int)(($l25 < -6917529027641081856));
$t95 = ((($l27) ? ((__shru64($l25, 56)) & 31) : $l28) !== 7);
if ($t95) { break 1; }
$t96 = F20::run(($l27) ? (($l9 + 472) & 0xFFFFFFFF) : $l26, 272172, 7);
$l10 = ($t96) ? $l10 : 1;
} while (false);
$t97 = ($l25 < 1);
if ($t97) { break 1; }
F61::run(($l9 + 472) & 0xFFFFFFFF);
} while (false);
__storeI64($l9 + 680, 0);
__storeI64($l9 + 672, 9);
__storeI32($l9 + 668, 0);
__storeI32($l9 + 664, 267760);
F1005::run(($l9 + 1240) & 0xFFFFFFFF, $l0, $l2, ($l9 + 664) & 0xFFFFFFFF);
do {
do {
$t98 = __loadI328U($l9 + 1240);
$t99 = ($t98 === 0);
if ($t99) { break 1; }
$t100 = __loadI64($l17 + 16);
__storeI64($l9 + 1288, $t100);
$t101 = __loadI64($l17 + 8);
__storeI64($l9 + 1280, $t101);
$t102 = __loadI64($l17);
__storeI64($l9 + 1272, $t102);
F1019::run(($l9 + 424) & 0xFFFFFFFF, ($l9 + 1272) & 0xFFFFFFFF);
do {
$t103 = __loadI64($l9 + 1288);
$t104 = ($t103 < 1);
if ($t104) { break 1; }
F61::run(($l9 + 1272) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 616) & 0xFFFFFFFF, ($l9 + 424) & 0xFFFFFFFF, 48);
F1020::run(($l9 + 1192) & 0xFFFFFFFF, ($l9 + 1376) & 0xFFFFFFFF, ($l9 + 616) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 1192) & 0xFFFFFFFF, ($l9 + 1376) & 0xFFFFFFFF, 48);
} while (false);
do {
do {
do {
do {
do {
$l26 = (int)(($l22 < -6917529027641081856));
$t105 = ((($l26) ? ((__shru64($l22, 56)) & 31) : $l24) !== 3);
if ($t105) { break 1; }
$t106 = F20::run(($l26) ? (($l9 + 1352) & 0xFFFFFFFF) : $l1, 270243, 3);
$t107 = $t106;
if ($t107) { break 1; }
do {
$t108 = ($l22 < 1);
if ($t108) { break 1; }
F61::run(($l9 + 1352) & 0xFFFFFFFF);
} while (false);
F1340::run(($l9 + 1160) & 0xFFFFFFFF, $l0, $l2);
$t109 = __loadI328U($l9 + 1160);
$t110 = ($t109 === 0);
if ($t110) { break 6; }
$t111 = __loadI64($l9 + 1184);
$l24 = $t111;
$t112 = F1451::run($l0, $l6, $l16);
$l22 = $t112;
do {
$t113 = ($l24 < 1);
if ($t113) { break 1; }
F61::run($l16);
} while (false);
$t114 = (($l22 & 255) !== 1);
if ($t114) { break 6; }
__storeI64($l9 + 608, 0);
__storeI64($l9 + 600, 1);
__storeI32($l9 + 596, 0);
__storeI32($l9 + 592, 263293);
F1005::run(($l9 + 1104) & 0xFFFFFFFF, $l0, $l2, ($l9 + 592) & 0xFFFFFFFF);
$l33 = 0.0;
$l34 = 0.0;
do {
$t115 = __loadI328U($l9 + 1104);
$t116 = ($t115 === 0);
if ($t116) { break 1; }
$t117 = __loadI64($l15 + 16);
__storeI64($l9 + 1152, $t117);
$t118 = __loadI64($l15 + 8);
__storeI64($l9 + 1144, $t118);
$t119 = __loadI64($l15);
__storeI64($l9 + 1136, $t119);
F1012::run(($l9 + 88) & 0xFFFFFFFF, ($l9 + 1136) & 0xFFFFFFFF, $l3, $l5);
$t120 = __loadI64($l9 + 96);
$l24 = $t120;
$t121 = __loadI64($l9 + 88);
$l25 = $t121;
do {
$t122 = __loadI64($l9 + 1152);
$t123 = ($t122 < 1);
if ($t123) { break 1; }
F61::run(($l9 + 1136) & 0xFFFFFFFF);
} while (false);
$l34 = (($l25 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l24))[1]);
} while (false);
$l22 = __shru64($l22, 32);
__storeI64($l9 + 584, 0);
__storeI64($l9 + 576, 1);
__storeI32($l9 + 572, 0);
__storeI32($l9 + 568, 263119);
F1005::run(($l9 + 1048) & 0xFFFFFFFF, $l0, $l2, ($l9 + 568) & 0xFFFFFFFF);
do {
$t124 = __loadI328U($l9 + 1048);
$t125 = ($t124 === 0);
if ($t125) { break 1; }
$t126 = __loadI64($l14 + 16);
__storeI64($l9 + 1096, $t126);
$t127 = __loadI64($l14 + 8);
__storeI64($l9 + 1088, $t127);
$t128 = __loadI64($l14);
__storeI64($l9 + 1080, $t128);
F1012::run(($l9 + 72) & 0xFFFFFFFF, ($l9 + 1080) & 0xFFFFFFFF, $l4, $l5);
$t129 = __loadI64($l9 + 80);
$l24 = $t129;
$t130 = __loadI64($l9 + 72);
$l25 = $t130;
do {
$t131 = __loadI64($l9 + 1096);
$t132 = ($t131 < 1);
if ($t132) { break 1; }
F61::run(($l9 + 1080) & 0xFFFFFFFF);
} while (false);
$l33 = (($l25 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l24))[1]);
} while (false);
__storeI64($l19 + 8, 0);
__storeI64($l19, 0);
__storeF64($l9 + 560, $l33);
__storeF64($l9 + 552, $l34);
__storeI64($l9 + 544, 4607182418800017408);
__storeI64($l9 + 520, 4607182418800017408);
F1020::run(($l9 + 1000) & 0xFFFFFFFF, ($l9 + 1192) & 0xFFFFFFFF, ($l9 + 520) & 0xFFFFFFFF);
$t133 = !__ltu64($l22, $l11);
if ($t133) { break 6; }
$l1 = ($l22 & 0xFFFFFFFF);
F189::run(($l9 + 48) & 0xFFFFFFFF, $l0, $l1);
$t134 = __loadI64($l9 + 64);
$l24 = $t134;
__storeI64($l9 + 512, $l24);
$t135 = __loadI64($l9 + 56);
__storeI64($l9 + 504, $t135);
$t136 = __loadI64($l9 + 48);
__storeI64($l9 + 496, $t136);
F1006::run(($l9 + 24) & 0xFFFFFFFF, ($l9 + 496) & 0xFFFFFFFF);
$t137 = __loadI64($l9 + 40);
$l22 = $t137;
$t138 = __loadI64($l9 + 32);
$l25 = $t138;
$t139 = __loadI32($l9 + 24);
$l2 = $t139;
do {
$t140 = ($l24 < 1);
if ($t140) { break 1; }
F61::run(($l9 + 496) & 0xFFFFFFFF);
} while (false);
__storeI64($l9 + 984, $l25);
__storeI32($l9 + 980, 0);
__storeI32($l9 + 976, $l2);
__storeI64($l9 + 992, $l22);
F1449::run(($l9 + 952) & 0xFFFFFFFF, $l0, $l1, ($l9 + 976) & 0xFFFFFFFF, $l3, $l4, $l5);
do {
$t141 = ($l22 < 1);
if ($t141) { break 1; }
F61::run(($l9 + 976) & 0xFFFFFFFF);
} while (false);
$t142 = __loadI32($l9 + 952);
$l1 = $t142;
$t143 = __loadI64($l9 + 960);
$l22 = $t143;
F1400::run(($l9 + 928) & 0xFFFFFFFF, (($l22 === 0)) ? 437376 : $l1, $l22, ($l9 + 1000) & 0xFFFFFFFF);
do {
$t144 = __loadI64($l9 + 968);
$t145 = ($t144 === 0);
if ($t145) { break 1; }
F70::run($l1);
} while (false);
$l27 = __mul32((($l21 & 0xFFFFFFFF)), 56);
$l1 = 0;
$t146 = __loadI32($l9 + 928);
$l26 = $t146;
$t147 = __loadI64($l9 + 936);
$l22 = $t147;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t148 = ($l22 === 0);
if ($t148) { break 3; }
__copy($__bloodpdfEngineM, ($l9 + 368) & 0xFFFFFFFF, ($l26 + $l1) & 0xFFFFFFFF, 56);
$t149 = __loadI32($l8);
$l2 = $t149;
do {
$t150 = __ltu64($l21, $l20);
if ($t150) { break 1; }
F68::run(($l9 + 8) & 0xFFFFFFFF, $l2, $l21, $l20, 56, 4012458821);
$t151 = __loadI32($l9 + 8);
$l2 = $t151;
$t152 = __loadI64($l9 + 16);
$l20 = $t152;
__storeI64($l8, 0);
__storeI64($l8 + 16, $l20);
__storeI32($l8, $l2);
} while (false);
__copy($__bloodpdfEngineM, ((($l2 + $l27) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF, ($l9 + 368) & 0xFFFFFFFF, 56);
$l21 = __add64($l21, 1);
__storeI64($l8 + 8, $l21);
$l22 = __add64($l22, -1);
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1449::run(($l9 + 904) & 0xFFFFFFFF, $l0, $l2, ($l9 + 1352) & 0xFFFFFFFF, $l3, $l4, $l5);
do {
$t153 = ($l22 < 1);
if ($t153) { break 1; }
F61::run(($l9 + 1352) & 0xFFFFFFFF);
} while (false);
$t154 = __loadI64($l9 + 912);
$l22 = $t154;
$t155 = ($l22 === 0);
if ($t155) { break 2; }
$t156 = __loadI32($l9 + 904);
$l1 = $t156;
F1400::run(($l9 + 880) & 0xFFFFFFFF, $l1, $l22, ($l9 + 1192) & 0xFFFFFFFF);
do {
$t157 = __loadI64($l9 + 920);
$t158 = ($t157 === 0);
if ($t158) { break 1; }
F70::run($l1);
} while (false);
$l27 = __mul32((($l21 & 0xFFFFFFFF)), 56);
$l1 = 0;
$t159 = __loadI32($l9 + 880);
$l26 = $t159;
$t160 = __loadI64($l9 + 888);
$l22 = $t160;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t161 = ($l22 === 0);
if ($t161) { break 4; }
__copy($__bloodpdfEngineM, ($l9 + 312) & 0xFFFFFFFF, ($l26 + $l1) & 0xFFFFFFFF, 56);
$t162 = __loadI32($l8);
$l2 = $t162;
do {
$t163 = __ltu64($l21, $l20);
if ($t163) { break 1; }
F68::run(($l9 + 104) & 0xFFFFFFFF, $l2, $l21, $l20, 56, 4012458821);
$t164 = __loadI32($l9 + 104);
$l2 = $t164;
$t165 = __loadI64($l9 + 112);
$l20 = $t165;
__storeI64($l8, 0);
__storeI64($l8 + 16, $l20);
__storeI32($l8, $l2);
} while (false);
__copy($__bloodpdfEngineM, ((($l2 + $l27) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF, ($l9 + 312) & 0xFFFFFFFF, 56);
$l21 = __add64($l21, 1);
__storeI64($l8 + 8, $l21);
$l22 = __add64($l22, -1);
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t166 = __loadI64($l9 + 944);
$t167 = (((int)(($t166 === 0))) === 0);
if ($t167) { break 3; }
break 4;
} while (false);
$t168 = __loadI64($l9 + 920);
$t169 = ($t168 === 0);
if ($t169) { break 3; }
$t170 = __loadI32($l9 + 904);
$l26 = $t170;
break 2;
} while (false);
$t171 = __loadI64($l9 + 896);
$t172 = ($t171 === 0);
if ($t172) { break 2; }
} while (false);
F70::run($l26);
} while (false);
$l1 = ($l23 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l9 + 1728) & 0xFFFFFFFF;
return $l10;
}
}
