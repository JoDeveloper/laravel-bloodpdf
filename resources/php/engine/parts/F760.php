<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F760 {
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
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 1936) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__fill($__bloodpdfEngineM, ($l5 + 792) & 0xFFFFFFFF, 0, 224);
do {
$t0 = __loadI64($l0 + 5048);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 4760);
$l6 = $l3;
$t4 = !__ltu64($l6, $t3);
if ($t4) { break 1; }
$t5 = __loadI32($l0 + 4752);
$l7 = __mul32($l3, 896);
$l3 = ($t5 + $l7) & 0xFFFFFFFF;
$t6 = __loadF64($l3 + 824);
$t7 = __loadF64($l3 + 840);
F761::run(($l5 + 1520) & 0xFFFFFFFF, $l3, $t6, $t7);
$l8 = ($l0 + 4304) & 0xFFFFFFFF;
$l9 = ((($l5 + 561) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l10 = ($l5 + 1176) & 0xFFFFFFFF;
$l11 = ((($l5 + 792) & 0xFFFFFFFF) + 176) & 0xFFFFFFFF;
$l12 = ((($l5 + 792) & 0xFFFFFFFF) + 152) & 0xFFFFFFFF;
$l13 = ((($l5 + 792) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF;
$l14 = ((($l5 + 792) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l15 = ((($l5 + 281) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l16 = ((($l5 + 176) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = ((($l5 + 1296) & 0xFFFFFFFF) + 176) & 0xFFFFFFFF;
$l18 = ((($l5 + 1296) & 0xFFFFFFFF) + 152) & 0xFFFFFFFF;
$l19 = ((($l5 + 1296) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF;
$l20 = (($l5 + 1792) & 0xFFFFFFFF);
$l21 = (($l5 + 1816) & 0xFFFFFFFF);
$l22 = (($l5 + 1864) & 0xFFFFFFFF);
$l23 = (($l5 + 1888) & 0xFFFFFFFF);
$t8 = F762::run(($l5 + 1520) & 0xFFFFFFFF);
$l24 = $t8;
$l25 = $l4 & 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l2 === 0);
if ($t9) { break 3; }
do {
do {
$t10 = __loadI64($l0 + 5048);
$l26 = $t10;
$t11 = __loadI32($l1);
$l3 = $t11;
$l27 = $l3;
$t12 = !__ltu64($l27, $l26);
if ($t12) { break 1; }
$t13 = __loadI32($l0 + 5040);
$l28 = $t13;
$l4 = __mul32($l3, 232);
$t14 = __loadI328U((($l28 + $l4) & 0xFFFFFFFF));
$t15 = ($t14 === 0);
if ($t15) { break 1; }
do {
do {
do {
do {
do {
do {
do {
do {
$t16 = $l25;
if ($t16) { break 1; }
$t17 = __loadI32($l0 + 5196);
$l29 = ($t17 + 1) & 0xFFFFFFFF;
$t18 = ($l29 === 0);
if ($t18) { break 2; }
__storeI32($l0 + 5196, $l29);
$l30 = 0;
do {
$t19 = __loadI64($l0 + 5056);
$t20 = ($t19 !== 0);
if ($t20) { break 1; }
__storeI64($l5 + 1912, 0);
__storeI64($l5 + 1928, 0);
__storeI64($l5 + 1920, $l26);
__storeI32($l5 + 1912, $l28);
F763::run(($l5 + 1912) & 0xFFFFFFFF, $l26, $l26);
$t21 = __loadI32($l5 + 1912);
$l28 = $t21;
__storeI32($l0 + 5040, $l28);
$t22 = __loadI64($l5 + 1920);
__storeI64($l0 + 5048, $t22);
$t23 = __loadI64($l5 + 1928);
__storeI64($l0 + 5056, $t23);
$t24 = __loadI328U((($l28 + $l4) & 0xFFFFFFFF));
$l30 = (int)(($t24 === 0));
} while (false);
$l28 = ($l28 + $l4) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l5 + 1065) & 0xFFFFFFFF, ($l28 + 1) & 0xFFFFFFFF, 231);
__storeI328($l28, 0);
$t25 = $l30;
if ($t25) { break 1; }
__copy($__bloodpdfEngineM, ($l5 + 1296) & 0xFFFFFFFF, ($l28 + 8) & 0xFFFFFFFF, 224);
do {
$t26 = __loadI32($l5 + 1500);
$t27 = ($l29 === $t26);
if ($t27) { break 1; }
do {
$t28 = __loadI328U($l5 + 1516);
$t29 = ($t28 !== 1);
if ($t29) { break 1; }
$t30 = __loadI32($l5 + 1504);
$t31 = ($t30 === 4294967295);
if ($t31) { break 1; }
$t32 = __loadI64($l10 + 16);
$l26 = $t32;
__storeI64($l5 + 1056, $l26);
$t33 = __loadI64($l10 + 8);
__storeI64($l5 + 1048, $t33);
$t34 = __loadI64($l10);
__storeI64($l5 + 1040, $t34);
do {
do {
$t35 = ($l26 > 0);
if ($t35) { break 1; }
$t36 = ($l26 !== -5764607523034234880);
if ($t36) { break 2; }
} while (false);
F179::run(($l5 + 1040) & 0xFFFFFFFF);
$t37 = __loadI64($l5 + 1056);
$l26 = $t37;
} while (false);
$t38 = __loadI328U($l5 + 1514);
F764::run(($l5 + 152) & 0xFFFFFFFF, $t38, $l29);
$t39 = __loadI64($l5 + 168);
$l31 = $t39;
__storeI64($l5 + 552, $l31);
$t40 = __loadI64($l5 + 160);
$l32 = $t40;
__storeI64($l5 + 544, $l32);
$t41 = __loadI32($l5 + 156);
$l30 = $t41;
__storeI32($l5 + 540, $l30);
$t42 = __loadI32($l5 + 152);
$l28 = $t42;
__storeI32($l5 + 536, $l28);
do {
do {
$t43 = __loadI64($l5 + 1048);
$l33 = $t43;
$t44 = ((int)(($l26 !== (PHP_INT_MIN)))) & ((int)((($l26 | $l33) !== 0)));
if ($t44) { break 1; }
$t45 = __ltu64(-6917529027641081857, $l31);
if ($t45) { break 1; }
__storeI64($l5 + 1056, $l31);
__storeI64($l5 + 1048, $l32);
__storeI32($l5 + 1044, $l30);
__storeI32($l5 + 1040, $l28);
break 2;
} while (false);
do {
do {
$l30 = (int)(($l31 < -6917529027641081856));
$l32 = ($l30) ? ((__shru64($l31, 56)) & 31) : $l32;
$t46 = (((int)(($l32 === 0))) === 0);
if ($t46) { break 1; }
$l32 = $l33;
break 2;
} while (false);
$l30 = ($l30) ? (($l5 + 536) & 0xFFFFFFFF) : $l28;
$t47 = __loadI32($l5 + 1040);
$l28 = $t47;
do {
$t48 = __ltu64($l26, $l33);
if ($t48) { break 1; }
$t49 = __ltu64((__sub64($l26, $l33)), $l32);
if ($t49) { break 1; }
$t50 = ($l26 < 1);
if ($t50) { break 1; }
$t51 = ($l28 === 0);
if ($t51) { break 1; }
do {
$l34 = ($l32 & 0xFFFFFFFF);
$t52 = ($l34 === 0);
if ($t52) { break 1; }
__copy($__bloodpdfEngineM, ($l28 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l30, $l34);
} while (false);
$l32 = __add64($l33, $l32);
__storeI64($l5 + 1048, $l32);
break 2;
} while (false);
__storeI64($l5 + 1904, $l26);
__storeI64($l5 + 1896, $l33);
$t53 = __loadI32($l5 + 1044);
__storeI32($l5 + 1892, $t53);
__storeI32($l5 + 1888, $l28);
F265::run(($l5 + 128) & 0xFFFFFFFF, $l23, $l30, $l32, 1530653211);
$t54 = __loadI64($l5 + 144);
$l26 = $t54;
__storeI64($l5 + 1056, $l26);
$t55 = __loadI64($l5 + 136);
$l32 = $t55;
__storeI64($l5 + 1048, $l32);
$t56 = __loadI64($l5 + 128);
__storeI64($l5 + 1040, $t56);
} while (false);
do {
$t57 = ($l31 < 1);
if ($t57) { break 1; }
$t58 = __loadI64($l5 + 552);
$t59 = ($t58 < 1);
if ($t59) { break 1; }
F61::run(($l5 + 536) & 0xFFFFFFFF);
} while (false);
$l31 = $l26;
} while (false);
do {
$t60 = __loadI64($l5 + 1440);
$l26 = $t60;
$t61 = __loadI64($l5 + 1432);
$l28 = (int)(($l26 < -6917529027641081856));
$l26 = ($l28) ? ((__shru64($l26, 56)) & 31) : $t61;
$t62 = ($l26 === 0);
if ($t62) { break 1; }
$t63 = __loadI32($l5 + 1424);
$l28 = ($l28) ? $l19 : $t63;
do {
$t64 = __loadI32($l5 + 1040);
$l30 = $t64;
$t65 = ($l30 === 0);
if ($t65) { break 1; }
$t66 = ($l31 < 1);
if ($t66) { break 1; }
$t67 = __ltu64($l31, $l32);
if ($t67) { break 1; }
$t68 = __ltu64((__sub64($l31, $l32)), $l26);
if ($t68) { break 1; }
do {
$l34 = ($l26 & 0xFFFFFFFF);
$t69 = ($l34 === 0);
if ($t69) { break 1; }
__copy($__bloodpdfEngineM, ($l30 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l28, $l34);
} while (false);
__storeI64($l5 + 1048, __add64($l32, $l26));
break 2;
} while (false);
__storeI64($l5 + 1880, $l31);
__storeI64($l5 + 1872, $l32);
$t70 = __loadI32($l5 + 1044);
__storeI32($l5 + 1868, $t70);
__storeI32($l5 + 1864, $l30);
F265::run(($l5 + 104) & 0xFFFFFFFF, $l22, $l28, $l26, 1530653211);
$t71 = __loadI64($l5 + 120);
__storeI64($l5 + 1056, $t71);
$t72 = __loadI64($l5 + 112);
__storeI64($l5 + 1048, $t72);
$t73 = __loadI64($l5 + 104);
__storeI64($l5 + 1040, $t73);
} while (false);
$t74 = __loadI64($l0 + 4760);
$l26 = $t74;
$t75 = !__ltu64($l6, $l26);
if ($t75) { break 5; }
$t76 = __loadI32($l5 + 1504);
$l28 = $t76;
$t77 = __loadI64($l5 + 1040);
__storeI64($l16, $t77);
$t78 = __loadI64($l5 + 1048);
__storeI64($l16 + 8, $t78);
$t79 = __loadI64($l5 + 1056);
__storeI64($l16 + 16, $t79);
__storeI32($l5 + 176, $l28);
$t80 = __loadI32($l0 + 4752);
$l28 = $t80;
do {
$t81 = __loadI64($l0 + 4768);
$t82 = ($t81 !== 0);
if ($t82) { break 1; }
__storeI64($l5 + 1840, 0);
__storeI64($l5 + 1856, 0);
__storeI64($l5 + 1848, $l26);
__storeI32($l5 + 1840, $l28);
F363::run(($l5 + 1840) & 0xFFFFFFFF, $l26, $l26, 1530653211);
$t83 = __loadI32($l5 + 1840);
$l28 = $t83;
__storeI32($l0 + 4752, $l28);
$t84 = __loadI64($l5 + 1848);
__storeI64($l0 + 4760, $t84);
$t85 = __loadI64($l5 + 1856);
__storeI64($l0 + 4768, $t85);
} while (false);
F765::run(((($l28 + $l7) & 0xFFFFFFFF) + 784) & 0xFFFFFFFF, ($l5 + 176) & 0xFFFFFFFF);
} while (false);
do {
$t86 = __loadI328U($l5 + 1517);
$t87 = ($t86 !== 1);
if ($t87) { break 1; }
$t88 = __loadI32($l5 + 1508);
$t89 = ($t88 === 4294967295);
if ($t89) { break 1; }
$t90 = __loadI64($l18 + 16);
$l26 = $t90;
__storeI64($l5 + 1032, $l26);
$t91 = __loadI64($l18 + 8);
__storeI64($l5 + 1024, $t91);
$t92 = __loadI64($l18);
__storeI64($l5 + 1016, $t92);
do {
do {
$t93 = ($l26 > 0);
if ($t93) { break 1; }
$t94 = ($l26 !== -5764607523034234880);
if ($t94) { break 2; }
} while (false);
F179::run(($l5 + 1016) & 0xFFFFFFFF);
$t95 = __loadI64($l5 + 1032);
$l26 = $t95;
} while (false);
$t96 = __loadI328U($l5 + 1515);
F764::run(($l5 + 80) & 0xFFFFFFFF, $t96, $l29);
$t97 = __loadI64($l5 + 96);
$l31 = $t97;
__storeI64($l5 + 528, $l31);
$t98 = __loadI64($l5 + 88);
$l32 = $t98;
__storeI64($l5 + 520, $l32);
$t99 = __loadI32($l5 + 84);
$l30 = $t99;
__storeI32($l5 + 516, $l30);
$t100 = __loadI32($l5 + 80);
$l28 = $t100;
__storeI32($l5 + 512, $l28);
do {
do {
$t101 = __loadI64($l5 + 1024);
$l33 = $t101;
$t102 = ((int)(($l26 !== (PHP_INT_MIN)))) & ((int)((($l26 | $l33) !== 0)));
if ($t102) { break 1; }
$t103 = __ltu64(-6917529027641081857, $l31);
if ($t103) { break 1; }
__storeI64($l5 + 1032, $l31);
__storeI64($l5 + 1024, $l32);
__storeI32($l5 + 1020, $l30);
__storeI32($l5 + 1016, $l28);
break 2;
} while (false);
do {
do {
$l30 = (int)(($l31 < -6917529027641081856));
$l32 = ($l30) ? ((__shru64($l31, 56)) & 31) : $l32;
$t104 = (((int)(($l32 === 0))) === 0);
if ($t104) { break 1; }
$l32 = $l33;
break 2;
} while (false);
$l30 = ($l30) ? (($l5 + 512) & 0xFFFFFFFF) : $l28;
$t105 = __loadI32($l5 + 1016);
$l28 = $t105;
do {
$t106 = __ltu64($l26, $l33);
if ($t106) { break 1; }
$t107 = __ltu64((__sub64($l26, $l33)), $l32);
if ($t107) { break 1; }
$t108 = ($l26 < 1);
if ($t108) { break 1; }
$t109 = ($l28 === 0);
if ($t109) { break 1; }
do {
$l34 = ($l32 & 0xFFFFFFFF);
$t110 = ($l34 === 0);
if ($t110) { break 1; }
__copy($__bloodpdfEngineM, ($l28 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l30, $l34);
} while (false);
$l32 = __add64($l33, $l32);
__storeI64($l5 + 1024, $l32);
break 2;
} while (false);
__storeI64($l5 + 1832, $l26);
__storeI64($l5 + 1824, $l33);
$t111 = __loadI32($l5 + 1020);
__storeI32($l5 + 1820, $t111);
__storeI32($l5 + 1816, $l28);
F265::run(($l5 + 56) & 0xFFFFFFFF, $l21, $l30, $l32, 1530653211);
$t112 = __loadI64($l5 + 72);
$l26 = $t112;
__storeI64($l5 + 1032, $l26);
$t113 = __loadI64($l5 + 64);
$l32 = $t113;
__storeI64($l5 + 1024, $l32);
$t114 = __loadI64($l5 + 56);
__storeI64($l5 + 1016, $t114);
} while (false);
do {
$t115 = ($l31 < 1);
if ($t115) { break 1; }
$t116 = __loadI64($l5 + 528);
$t117 = ($t116 < 1);
if ($t117) { break 1; }
F61::run(($l5 + 512) & 0xFFFFFFFF);
} while (false);
$l31 = $l26;
} while (false);
do {
$t118 = __loadI64($l5 + 1488);
$l26 = $t118;
$t119 = __loadI64($l5 + 1480);
$l28 = (int)(($l26 < -6917529027641081856));
$l26 = ($l28) ? ((__shru64($l26, 56)) & 31) : $t119;
$t120 = ($l26 === 0);
if ($t120) { break 1; }
$t121 = __loadI32($l5 + 1472);
$l28 = ($l28) ? $l17 : $t121;
do {
$t122 = __loadI32($l5 + 1016);
$l30 = $t122;
$t123 = ($l30 === 0);
if ($t123) { break 1; }
$t124 = ($l31 < 1);
if ($t124) { break 1; }
$t125 = __ltu64($l31, $l32);
if ($t125) { break 1; }
$t126 = __ltu64((__sub64($l31, $l32)), $l26);
if ($t126) { break 1; }
do {
$l34 = ($l26 & 0xFFFFFFFF);
$t127 = ($l34 === 0);
if ($t127) { break 1; }
__copy($__bloodpdfEngineM, ($l30 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l28, $l34);
} while (false);
__storeI64($l5 + 1024, __add64($l32, $l26));
break 2;
} while (false);
__storeI64($l5 + 1808, $l31);
__storeI64($l5 + 1800, $l32);
$t128 = __loadI32($l5 + 1020);
__storeI32($l5 + 1796, $t128);
__storeI32($l5 + 1792, $l30);
F265::run(($l5 + 32) & 0xFFFFFFFF, $l20, $l28, $l26, 1530653211);
$t129 = __loadI64($l5 + 48);
__storeI64($l5 + 1032, $t129);
$t130 = __loadI64($l5 + 40);
__storeI64($l5 + 1024, $t130);
$t131 = __loadI64($l5 + 32);
__storeI64($l5 + 1016, $t131);
} while (false);
$t132 = __loadI64($l0 + 4760);
$l26 = $t132;
$t133 = !__ltu64($l6, $l26);
if ($t133) { break 6; }
$t134 = __loadI32($l5 + 1508);
$l28 = $t134;
$t135 = __loadI64($l5 + 1016);
__storeI64($l16, $t135);
$t136 = __loadI64($l5 + 1024);
__storeI64($l16 + 8, $t136);
$t137 = __loadI64($l5 + 1032);
__storeI64($l16 + 16, $t137);
__storeI32($l5 + 176, $l28);
$t138 = __loadI32($l0 + 4752);
$l28 = $t138;
do {
$t139 = __loadI64($l0 + 4768);
$t140 = ($t139 !== 0);
if ($t140) { break 1; }
__storeI64($l5 + 1768, 0);
__storeI64($l5 + 1784, 0);
__storeI64($l5 + 1776, $l26);
__storeI32($l5 + 1768, $l28);
F363::run(($l5 + 1768) & 0xFFFFFFFF, $l26, $l26, 1530653211);
$t141 = __loadI32($l5 + 1768);
$l28 = $t141;
__storeI32($l0 + 4752, $l28);
$t142 = __loadI64($l5 + 1776);
__storeI64($l0 + 4760, $t142);
$t143 = __loadI64($l5 + 1784);
__storeI64($l0 + 4768, $t143);
} while (false);
F765::run(((($l28 + $l7) & 0xFFFFFFFF) + 784) & 0xFFFFFFFF, ($l5 + 176) & 0xFFFFFFFF);
} while (false);
__storeI32($l5 + 1500, $l29);
} while (false);
__copy($__bloodpdfEngineM, $l15, ($l5 + 1296) & 0xFFFFFFFF, 224);
$t144 = __loadI64($l0 + 5048);
$l26 = $t144;
$t145 = !__ltu64($l27, $l26);
if ($t145) { break 5; }
$t146 = __loadI32($l0 + 5040);
$l28 = $t146;
do {
$t147 = __loadI64($l0 + 5056);
$t148 = ($t147 !== 0);
if ($t148) { break 1; }
__storeI64($l5 + 1744, 0);
__storeI64($l5 + 1760, 0);
__storeI64($l5 + 1752, $l26);
__storeI32($l5 + 1744, $l28);
F763::run(($l5 + 1744) & 0xFFFFFFFF, $l26, $l26);
$t149 = __loadI32($l5 + 1744);
$l28 = $t149;
__storeI32($l0 + 5040, $l28);
$t150 = __loadI64($l5 + 1752);
__storeI64($l0 + 5048, $t150);
$t151 = __loadI64($l5 + 1760);
__storeI64($l0 + 5056, $t151);
} while (false);
do {
$l28 = ($l28 + $l4) & 0xFFFFFFFF;
$t152 = __loadI328U($l28);
$t153 = ($t152 !== 1);
if ($t153) { break 1; }
F766::run($l28);
} while (false);
__storeI328($l28, 1);
__copy($__bloodpdfEngineM, ($l28 + 1) & 0xFFFFFFFF, ($l5 + 281) & 0xFFFFFFFF, 231);
} while (false);
$t154 = __loadI64($l0 + 5048);
$l26 = $t154;
$t155 = !__ltu64($l27, $l26);
if ($t155) { break 5; }
do {
do {
$t156 = __loadI32($l0 + 5040);
$l30 = $t156;
$l28 = ($l30 + $l4) & 0xFFFFFFFF;
$t157 = __loadI328U($l28);
$t158 = $t157;
if ($t158) { break 1; }
$l35 = 0.0;
break 2;
} while (false);
$t159 = F767::run(($l28 + 8) & 0xFFFFFFFF, $l8);
$l35 = $t159;
} while (false);
$t160 = __loadI64($l0 + 4760);
$l27 = $t160;
$t161 = !__ltu64($l6, $l27);
if ($t161) { break 6; }
$t162 = __loadI32($l0 + 4752);
$l28 = $t162;
$l29 = ($l28 + $l7) & 0xFFFFFFFF;
$t163 = __loadF64($l29 + 880);
$l35 = $l35 + $t163;
do {
$t164 = __loadI328U($l5 + 1584);
$t165 = ($t164 !== 1);
if ($t165) { break 1; }
$t166 = __loadI64((($l29 + 744) & 0xFFFFFFFF));
$t167 = ($t166 === 0);
if ($t167) { break 1; }
$t168 = __loadF64($l5 + 1592);
$t169 = (((int)(($l35 > ($t168 + (0.5))))) === 0);
if ($t169) { break 1; }
$t170 = __loadI32($l0 + 5064);
$l4 = $t170;
do {
$t171 = __loadI64($l0 + 5072);
$l27 = $t171;
$t172 = __loadI64($l0 + 5080);
$l26 = $t172;
$t173 = __ltu64($l27, $l26);
if ($t173) { break 1; }
F68::run(($l5 + 16) & 0xFFFFFFFF, $l4, $l27, $l26, 4, 1530653211);
$t174 = __loadI32($l5 + 16);
$l4 = $t174;
$t175 = __loadI64($l5 + 24);
$l26 = $t175;
__storeI64($l0 + 5064, 0);
__storeI64($l0 + 5080, $l26);
__storeI32($l0 + 5064, $l4);
} while (false);
__storeI64($l0 + 5072, __add64($l27, 1));
__storeI32((($l4 + (((($l27 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
break 9;
} while (false);
do {
$t176 = __loadI64($l0 + 5056);
$t177 = ($t176 !== 0);
if ($t177) { break 1; }
__storeI64($l5 + 1720, 0);
__storeI64($l5 + 1736, 0);
__storeI64($l5 + 1728, $l26);
__storeI32($l5 + 1720, $l30);
F763::run(($l5 + 1720) & 0xFFFFFFFF, $l26, $l26);
$t178 = __loadI32($l5 + 1720);
$l30 = $t178;
__storeI32($l0 + 5040, $l30);
$t179 = __loadI64($l5 + 1728);
__storeI64($l0 + 5048, $t179);
$t180 = __loadI64($l5 + 1736);
__storeI64($l0 + 5056, $t180);
} while (false);
$l3 = ($l30 + $l4) & 0xFFFFFFFF;
$t181 = __loadI328U($l3);
$l4 = $t181;
__copy($__bloodpdfEngineM, ($l5 + 561) & 0xFFFFFFFF, ($l3 + 1) & 0xFFFFFFFF, 231);
__storeI328($l3, 0);
$t182 = ($l4 === 0);
if ($t182) { break 8; }
__copy($__bloodpdfEngineM, ($l5 + 792) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, 224);
do {
$t183 = __loadI64($l5 + 912);
$t184 = ($t183 < 1);
if ($t184) { break 1; }
F61::run($l14);
} while (false);
__storeI64($l14 + 16, 0);
__storeI64($l14 + 8, 0);
__storeI64($l14, 0);
do {
$t185 = __loadI64($l5 + 936);
$t186 = ($t185 < 1);
if ($t186) { break 1; }
F61::run($l13);
} while (false);
__storeI64($l13 + 16, 0);
__storeI64($l13 + 8, 0);
__storeI64($l13, 0);
do {
$t187 = __loadI64($l5 + 960);
$t188 = ($t187 < 1);
if ($t188) { break 1; }
F61::run($l12);
} while (false);
__storeI64($l12 + 16, 0);
__storeI64($l12 + 8, 0);
__storeI64($l12, 0);
$t189 = __loadI64($l5 + 984);
$t190 = ($t189 < 1);
if ($t190) { break 7; }
F61::run($l11);
break 7;
} while (false);
F38::run(765326605, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(765326605, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(765326605, 166);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(765326605, 178);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(765326605, 190);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(765326605, 201);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l11 + 16, 0);
__storeI64($l11 + 8, 0);
__storeI64($l11, 0);
$t191 = __loadI32($l29 + 888);
$l3 = ($t191 + 1) & 0xFFFFFFFF;
$t192 = ($l3 === 0);
if ($t192) { break 2; }
do {
$t193 = __loadI64($l0 + 4768);
$t194 = ($t193 !== 0);
if ($t194) { break 1; }
__storeI64($l5 + 1696, 0);
__storeI64($l5 + 1712, 0);
__storeI64($l5 + 1704, $l27);
__storeI32($l5 + 1696, $l28);
F363::run(($l5 + 1696) & 0xFFFFFFFF, $l27, $l27, 1530653211);
$t195 = __loadI32($l5 + 1696);
$l28 = $t195;
__storeI32($l0 + 4752, $l28);
$t196 = __loadI64($l5 + 1704);
$l27 = $t196;
__storeI64($l0 + 4760, $l27);
$t197 = __loadI64($l5 + 1712);
__storeI64($l0 + 4768, $t197);
} while (false);
__storeI32((($l28 + $l7) & 0xFFFFFFFF) + 888, $l3);
$l3 = ($l28 + $l7) & 0xFFFFFFFF;
__storeF64($l3 + 872, $l24 + $l35);
__storeF64($l3 + 880, $l35);
$t198 = __loadI32($l3 + 760);
$l4 = $t198;
$t199 = __loadI328U($l5 + 1008);
$l29 = $t199;
do {
$t200 = __loadI64($l3 + 768);
$l26 = $t200;
$t201 = __loadI64($l3 + 776);
$l31 = $t201;
$t202 = __ltu64($l26, $l31);
if ($t202) { break 1; }
F68::run($l5, $l4, $l26, $l31, 1, 664158255);
$t203 = __loadI32($l5);
$l4 = $t203;
$t204 = __loadI64($l5 + 8);
$l31 = $t204;
__storeI64($l3 + 760, 0);
__storeI64($l3 + 776, $l31);
__storeI32($l3 + 760, $l4);
} while (false);
__storeI64($l3 + 768, __add64($l26, 1));
__storeI328((($l4 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l29);
$t205 = !__ltu64($l6, $l27);
if ($t205) { break 4; }
__copy($__bloodpdfEngineM, ($l5 + 176) & 0xFFFFFFFF, $l9, 104);
__fill($__bloodpdfEngineM, ($l5 + 792) & 0xFFFFFFFF, 0, 104);
do {
$t206 = __loadI64($l0 + 4768);
$t207 = ($t206 !== 0);
if ($t207) { break 1; }
__storeI64($l5 + 1672, 0);
__storeI64($l5 + 1688, 0);
__storeI64($l5 + 1680, $l27);
__storeI32($l5 + 1672, $l28);
F363::run(($l5 + 1672) & 0xFFFFFFFF, $l27, $l27, 1530653211);
$t208 = __loadI32($l5 + 1672);
$l28 = $t208;
__storeI32($l0 + 4752, $l28);
$t209 = __loadI64($l5 + 1680);
__storeI64($l0 + 4760, $t209);
$t210 = __loadI64($l5 + 1688);
__storeI64($l0 + 4768, $t210);
} while (false);
F272::run(((($l28 + $l7) & 0xFFFFFFFF) + 736) & 0xFFFFFFFF, ($l5 + 176) & 0xFFFFFFFF);
} while (false);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F38::run(765326605, 247);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(765326605, 287);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 1936) & 0xFFFFFFFF;
}
}
