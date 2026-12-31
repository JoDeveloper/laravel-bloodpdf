<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F154 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l6 = ($__bloodpdfEngineG0 - 2224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
$t0 = ($l4 <= 48);
if ($t0) { break 1; }
__fill($__bloodpdfEngineM, $l0, 0, 33);
break 2;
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
do {
do {
do {
do {
do {
do {
do {
$t1 = __loadI64($l1 + 1512);
$l7 = $t1;
$l8 = $l3;
$t2 = !__ltu64($l8, $l7);
if ($t2) { break 1; }
do {
do {
do {
do {
$t3 = __loadI32($l1 + 1504);
$l9 = $t3;
$l10 = ($l9 + (__mul32($l3, 28))) & 0xFFFFFFFF;
$t4 = __loadI328U($l10 + 26);
$t5 = ($t4 + 4294967295) & 0xFFFFFFFF;
if ($t5 === 0) { break 4; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 1; } else { break 3; }
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 33);
break 25;
} while (false);
F1434::run($l0, $l1, $l2, $l3);
break 24;
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 33);
break 23;
} while (false);
$t6 = __loadI328U($l10 + 27);
$l11 = $t6;
$l12 = ($l1 + 1360) & 0xFFFFFFFF;
F189::run(($l6 + 288) & 0xFFFFFFFF, $l12, $l3);
$t7 = __loadI64($l6 + 304);
$l13 = $t7;
__storeI64($l6 + 1504, $l13);
$t8 = __loadI64($l6 + 296);
$l14 = $t8;
__storeI64($l6 + 1496, $l14);
$t9 = __loadI32($l6 + 292);
__storeI32($l6 + 1492, $t9);
$t10 = __loadI32($l6 + 288);
$l15 = $t10;
__storeI32($l6 + 1488, $l15);
do {
$t11 = F980::run(($l6 + 1488) & 0xFFFFFFFF);
$t12 = (($t11 & 1) === 0);
if ($t12) { break 1; }
do {
$t13 = ($l13 < 1);
if ($t13) { break 1; }
F61::run(($l6 + 1488) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 33);
break 23;
} while (false);
$l16 = 0;
do {
$t14 = __loadI64($l1 + 1344);
$l17 = $t14;
$l18 = (int)(!__ltu64($l8, $l17));
$t15 = $l18;
if ($t15) { break 1; }
$t16 = __loadI32($l1 + 1336);
$t17 = __loadI32((($t16 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t17;
} while (false);
$t18 = __loadI64($l1 + 264);
$l8 = $t18;
$t19 = !__ltu64($l16, $l8);
if ($t19) { break 2; }
do {
do {
$t20 = __loadI32($l1 + 256);
$l19 = $t20;
$l16 = ($l19 + (__mul32($l16, 2936))) & 0xFFFFFFFF;
$t21 = __loadI328U($l16 + 2851);
$l20 = $t21;
$t22 = ($l20 === 20);
if ($t22) { break 1; }
$t23 = ($l4 === 0);
if ($t23) { break 2; }
$t24 = __loadI328U($l16 + 2852);
$t25 = (($t24 & 6) !== 2);
if ($t25) { break 2; }
} while (false);
do {
$t26 = ($l13 < 1);
if ($t26) { break 1; }
F61::run(($l6 + 1488) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 33);
break 23;
} while (false);
F148::run(($l6 + 1456) & 0xFFFFFFFF, $l16, 0.0);
F149::run(($l6 + 1424) & 0xFFFFFFFF, $l16);
F150::run(($l6 + 1824) & 0xFFFFFFFF, $l16, 0.0);
$t27 = __loadF64($l6 + 1848);
$l21 = $t27;
$t28 = __loadF64($l6 + 1832);
$t29 = (($l21 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l21))[1]) & 9223372036854775807))) ? (0.0) : $l21) : (0.0);
$l21 = $t28;
$l22 = $t29 + ((($l21 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l21))[1]) & 9223372036854775807))) ? (0.0) : $l21) : (0.0));
$t30 = __loadF64($l6 + 1480);
$l21 = $t30;
$t31 = __loadF64($l6 + 1464);
$l23 = $t31;
$t32 = __loadF64($l6 + 1448);
$l24 = $t32;
$t33 = __loadF64($l6 + 1432);
$l25 = $t33;
$l26 = (($l21 + $l23) + $l24) + $l25;
do {
do {
$l27 = (($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $l14;
$l14 = __add64($l27, -4);
$t34 = __ltu64(1, $l14);
if ($t34) { break 1; }
do {
do {
$t35 = ($l14 & 0xFFFFFFFF);
if ($t35 === 0) { break 1; } elseif ($t35 === 1) { break 2; } else { break 1; }
} while (false);
$t36 = __loadI32(((($l13 < -6917529027641081856)) ? (($l6 + 1488) & 0xFFFFFFFF) : $l15));
$t37 = ($t36 !== 1752457581);
if ($t37) { break 2; }
do {
$t38 = ($l13 < 1);
if ($t38) { break 1; }
F61::run(($l6 + 1488) & 0xFFFFFFFF);
} while (false);
do {
do {
$t39 = __loadI328U($l16 + 1336);
$t40 = ($t39 !== 1);
if ($t40) { break 1; }
$t41 = __loadI328U((($l16 + 2853) & 0xFFFFFFFF));
$t42 = __loadF64($l16 + 1320);
$t43 = F151::run($t41, $t42, $l23, $l21, $l25, $l24);
$l28 = $t43;
break 2;
} while (false);
$t44 = F1232::run($l2, $l16);
$t45 = __loadF64($l16 + 2632);
F1435::run(($l6 + 1824) & 0xFFFFFFFF, $l12, $l3, $l2, $t44, $t45);
$t46 = __loadF64($l6 + 1848);
$l28 = $t46;
$t47 = __loadI32($l6 + 1824);
$t48 = __loadI64($l6 + 1832);
$t49 = __loadI64($l6 + 1840);
F1436::run($t47, $t48, $t49);
} while (false);
do {
$t50 = __loadI328U($l16 + 1408);
$t51 = ($t50 !== 1);
if ($t51) { break 1; }
$t52 = __loadI328U((($l16 + 2853) & 0xFFFFFFFF));
$t53 = __loadF64($l16 + 1392);
$t54 = F151::run($t52, $t53, $l23, $l21, $l25, $l24);
$t55 = F54::run($l28, $t54);
$l28 = $t55;
} while (false);
do {
$t56 = __loadI328U($l16 + 1384);
$t57 = ($t56 !== 1);
if ($t57) { break 1; }
$t58 = __loadI328U((($l16 + 2853) & 0xFFFFFFFF));
$t59 = __loadF64($l16 + 1368);
$t60 = F151::run($t58, $t59, $l23, $l21, $l25, $l24);
$t61 = F55::run($l28, $t60);
$l28 = $t61;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
$l21 = $l22 + ($l26 + $l28);
__storeF64($l0 + 8, $l21);
__storeF64($l0, $l21);
break 25;
} while (false);
$t62 = F20::run((($l13 < -6917529027641081856)) ? (($l6 + 1488) & 0xFFFFFFFF) : $l15, 271143, 5);
$t63 = ($t62 === 0);
if ($t63) { break 2; }
$t64 = (($l20 & 30) === 8);
if ($t64) { break 2; }
break 23;
} while (false);
$t65 = (($l20 & 30) !== 8);
if ($t65) { break 22; }
} while (false);
do {
$t66 = ($l13 < 1);
if ($t66) { break 1; }
F61::run(($l6 + 1488) & 0xFFFFFFFF);
} while (false);
$l10 = 0;
do {
$t67 = $l18;
if ($t67) { break 1; }
$t68 = __loadI32($l1 + 1336);
$t69 = __loadI32((($t68 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t69;
} while (false);
$t70 = !__ltu64($l10, $l8);
if ($t70) { break 3; }
$l25 = 0.0;
$l10 = ($l19 + (__mul32($l10, 2936))) & 0xFFFFFFFF;
F148::run(($l6 + 2144) & 0xFFFFFFFF, $l10, 0.0);
F149::run(($l6 + 2112) & 0xFFFFFFFF, $l10);
F150::run(($l6 + 2080) & 0xFFFFFFFF, $l10, 0.0);
$l28 = 0.0;
$l29 = 0.0;
do {
$t71 = __loadI328U($l10 + 2893);
$l11 = $t71;
$t72 = $l11;
if ($t72) { break 1; }
$t73 = __loadF64($l10 + 2728);
$l29 = $t73;
$t74 = __loadF64($l6 + 2168);
$l28 = $t74;
$t75 = __loadF64($l6 + 2152);
$l25 = $t75;
} while (false);
$t76 = __loadF64($l6 + 2088);
$l26 = $t76;
$t77 = __loadF64($l6 + 2104);
$l24 = $t77;
F203::run(($l6 + 2056) & 0xFFFFFFFF, $l1, $l3);
$t78 = __loadI32($l6 + 2056);
$l3 = $t78;
$t79 = __loadI64($l6 + 2064);
$l8 = $t79;
F940::run(($l6 + 1824) & 0xFFFFFFFF, $l1, (($l8 === 0)) ? 437376 : $l3, $l8);
do {
$t80 = __loadI64($l6 + 2072);
$t81 = ($t80 === 0);
if ($t81) { break 1; }
F70::run($l3);
} while (false);
$l9 = ($l6 + 1520) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l21 = 0.0;
$t82 = __loadI32($l6 + 1824);
$l3 = $t82;
$t83 = __loadI64($l6 + 1832);
$l8 = $t83;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t84 = ($l8 === 0);
if ($t84) { break 2; }
$t85 = __loadI32($l3);
F153::run(($l6 + 1712) & 0xFFFFFFFF, $l1, $l2, $t85, $l4);
$l8 = __add64($l8, -1);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$t86 = __loadF64($l6 + 1712);
$t87 = F55::run($l21, $t86);
$l21 = $t87;
continue 1;
}
} while (false);
F939::run(($l6 + 1808) & 0xFFFFFFFF, ($l10 + 2568) & 0xFFFFFFFF);
F939::run(($l6 + 1792) & 0xFFFFFFFF, ($l10 + 2536) & 0xFFFFFFFF);
do {
do {
$t88 = ($l11 === 0);
if ($t88) { break 1; }
$t89 = __loadF64($l6 + 1808);
$t90 = __loadI328U($l6 + 1820);
$t91 = F944::run($t89, $t90);
$l22 = $t91 * (0.5);
$t92 = __loadF64($l6 + 1792);
$t93 = __loadI328U($l6 + 1804);
$t94 = F944::run($t92, $t93);
$l30 = $t94 * (0.5);
break 2;
} while (false);
$t95 = __loadF64($l6 + 2120);
$l30 = $t95;
$t96 = __loadF64($l6 + 2136);
$l22 = $t96;
} while (false);
$l8 = 0;
do {
$t97 = __loadI64($l6 + 2040);
$l31 = $t97;
$t98 = ($l31 !== 0);
if ($t98) { break 1; }
F1437::run(($l6 + 1824) & 0xFFFFFFFF);
$l32 = $l30 + ($l22 + ($l28 + $l25));
$t99 = F55::run($l32, $l21);
$l21 = $t99;
$t100 = $l5 & 1;
if ($t100) { break 18; }
$t101 = __loadI328U($l10 + 1336);
$t102 = ($t101 !== 1);
if ($t102) { break 18; }
$t103 = __loadI328U((($l10 + 2853) & 0xFFFFFFFF));
$t104 = __loadF64($l10 + 1320);
$t105 = F811::run($t104);
$t106 = F151::run($t103, $t105, $l25, $l28, $l30, $l22);
$l29 = $l32 + $t106;
$t107 = F55::run($l21, $l29);
$l23 = $t107;
$t108 = F55::run($l23, $l29);
$l21 = $t108;
break 19;
} while (false);
$t109 = __loadI32($l6 + 1992);
$l15 = $t109;
$l3 = ($l15 + 8) & 0xFFFFFFFF;
$t110 = __loadI64($l6 + 2000);
$l14 = $t110;
$l7 = $l14;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t111 = ($l7 === 0);
if ($t111) { break 2; }
$t112 = __loadI64($l3);
$l13 = __add64($l8, $t112);
$t113 = __ltu64($l13, $l8);
if ($t113) { break 6; }
$l7 = __add64($l7, -1);
$l3 = ($l3 + 40) & 0xFFFFFFFF;
$l8 = $l13;
continue 1;
}
} while (false);
$t114 = __loadI328U($l10 + 2917);
$l16 = $t114;
$l3 = 0;
do {
$t115 = ($l11 === 0);
if ($t115) { break 1; }
$t116 = __ltu64(254, (__add64($l8, -1)));
if ($t116) { break 1; }
$t117 = __loadI32($l6 + 1944);
$t118 = __loadI64($l6 + 1952);
$l7 = $t118;
$t119 = __loadI32($l6 + 1968);
$t120 = __loadI64($l6 + 1976);
$l13 = $t120;
F942::run($l9, $l1, (($l14 === 0)) ? 437376 : $l15, $l14, (($l7 === 0)) ? 437376 : $t117, $l7, (($l13 === 0)) ? 437376 : $t119, $l13, $l10, $l31, $l8, (int)((($l16 & 255) !== 0)));
$l3 = 1;
} while (false);
__storeI328($l6 + 1512, $l3);
__copy($__bloodpdfEngineM, ($l6 + 1712) & 0xFFFFFFFF, ($l6 + 1512) & 0xFFFFFFFF, 80);
do {
$t121 = ($l11 === 0);
if ($t121) { break 1; }
$t122 = __loadI328U($l6 + 1712);
$t123 = (($t122 & 255) === 0);
if ($t123) { break 1; }
$l17 = __add64($l31, 1);
$t124 = ($l17 === 0);
if ($t124) { break 6; }
$l3 = $l16 & 255;
$l33 = ($l3) ? 0 : $l31;
$l34 = ($l3) ? $l31 : 0;
$l22 = 0.0;
$t125 = __loadI32($l6 + 1744);
$l3 = $t125;
$t126 = __loadI64($l6 + 1752);
$l27 = $t126;
$l13 = 0;
$l7 = 0;
$l23 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t127 = ($l8 === $l7);
if ($t127) { break 2; }
F19::run($l6, $l7, 0, $l17, 0);
$t128 = __loadI64($l6 + 8);
$t129 = (((int)(($t128 === 0))) === 0);
if ($t129) { break 9; }
$t130 = __loadI64($l6);
$l35 = $t130;
$l14 = __add64($l35, $l34);
$t131 = __ltu64($l14, $l35);
if ($t131) { break 10; }
$t132 = !__ltu64($l14, $l27);
if ($t132) { break 11; }
$t133 = F943::run(($l3 + (__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t134 = F55::run($l23, $t133);
$l23 = $t134;
$l14 = __add64($l13, $l33);
$t135 = __ltu64($l14, $l13);
if ($t135) { break 12; }
$t136 = !__ltu64($l14, $l27);
if ($t136) { break 13; }
$l7 = __add64($l7, 1);
$l13 = __add64($l13, $l17);
$t137 = F943::run(($l3 + (__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t138 = F55::run($l22, $t137);
$l22 = $t138;
continue 1;
}
} while (false);
$l30 = $l22 * (0.5);
$l22 = $l23 * (0.5);
} while (false);
$t139 = F720::run($l31, 16, 37698779);
$l9 = ($t139 & 0xFFFFFFFF);
$l3 = 0;
do {
$l16 = ((($l31 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
$l15 = (int)(($l16 === 0));
$t140 = $l15;
if ($t140) { break 1; }
__fill($__bloodpdfEngineM, $l9, 0, $l16);
} while (false);
__storeI64($l6 + 1688, 0);
__storeI64($l6 + 1704, $l31);
__storeI64($l6 + 1696, $l31);
__storeI32($l6 + 1688, $l9);
$t141 = F720::run($l31, 16, 37698779);
$l9 = ($t141 & 0xFFFFFFFF);
do {
$t142 = $l15;
if ($t142) { break 1; }
__fill($__bloodpdfEngineM, $l9, 0, $l16);
} while (false);
__storeI64($l6 + 1664, 0);
__storeI64($l6 + 1680, $l31);
__storeI64($l6 + 1672, $l31);
__storeI32($l6 + 1664, $l9);
$t143 = F721::run($l31, 8, 37698779);
$l8 = $t143;
__storeI64($l6 + 1640, 0);
__storeI64($l6 + 1656, $l31);
__storeI64($l6 + 1648, $l31);
__storeI6432($l6 + 1640, $l8);
$t144 = F721::run($l31, 8, 37698779);
$l8 = $t144;
__storeI64($l6 + 1616, 0);
__storeI64($l6 + 1632, $l31);
__storeI64($l6 + 1624, $l31);
__storeI6432($l6 + 1616, $l8);
$t145 = F721::run($l31, 8, 37698779);
$l8 = $t145;
__storeI64($l6 + 1592, 0);
__storeI64($l6 + 1608, $l31);
__storeI64($l6 + 1600, $l31);
__storeI6432($l6 + 1592, $l8);
$t146 = __loadI64($l6 + 1856);
$l8 = $t146;
$l7 = (__ltu64($l8, $l31)) ? $l8 : $l31;
$l32 = $l30 + ($l22 + ($l28 + $l25));
$l9 = 8;
$l16 = 0;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t147 = ($l7 === $l8);
if ($t147) { break 2; }
do {
do {
do {
$t148 = __loadI32($l6 + 1848);
$l15 = ($t148 + $l3) & 0xFFFFFFFF;
$t149 = __loadI328U((($l15 + 16) & 0xFFFFFFFF));
$l12 = $t149;
$t150 = ($l12 === 2);
if ($t150) { break 1; }
$t151 = ($l12 !== 1);
if ($t151) { break 3; }
$t152 = __loadF64($l15);
$l23 = $t152;
$t153 = (((int)(($l23 > (0.0)))) === 0);
if ($t153) { break 3; }
$t154 = __loadI64($l6 + 1672);
$l13 = $t154;
$t155 = !__ltu64($l8, $l13);
if ($t155) { break 17; }
$t156 = __loadI32($l6 + 1664);
$l15 = $t156;
$t157 = __loadI64($l6 + 1680);
$t158 = ($t157 !== 0);
if ($t158) { break 2; }
__storeI64($l6 + 2176, 0);
__storeI64($l6 + 2192, 0);
__storeI64($l6 + 2184, $l13);
__storeI32($l6 + 2176, $l15);
F947::run(($l6 + 2176) & 0xFFFFFFFF, $l13, $l13, 37698779);
__storeI64($l6 + 1664, 0);
$t159 = __loadI32($l6 + 2176);
$l15 = $t159;
__storeI32($l6 + 1664, $l15);
$t160 = __loadI64($l6 + 2192);
__storeI64($l6 + 1680, $t160);
$t161 = __loadI64($l6 + 2184);
__storeI64($l6 + 1672, $t161);
break 2;
} while (false);
$t162 = __loadF64((($l15 + 8) & 0xFFFFFFFF));
$l23 = $t162;
$t163 = (((int)(($l23 > (0.0)))) === 0);
if ($t163) { break 2; }
$t164 = __loadI64($l6 + 1696);
$l13 = $t164;
$t165 = !__ltu64($l8, $l13);
if ($t165) { break 15; }
$t166 = __loadI32($l6 + 1688);
$l15 = $t166;
$t167 = __loadI64($l6 + 1704);
$t168 = ($t167 !== 0);
if ($t168) { break 1; }
__storeI64($l6 + 2200, 0);
__storeI64($l6 + 2216, 0);
__storeI64($l6 + 2208, $l13);
__storeI32($l6 + 2200, $l15);
F947::run(($l6 + 2200) & 0xFFFFFFFF, $l13, $l13, 37698779);
__storeI64($l6 + 1688, 0);
$t169 = __loadI32($l6 + 2200);
$l15 = $t169;
__storeI32($l6 + 1688, $l15);
$t170 = __loadI64($l6 + 2216);
__storeI64($l6 + 1704, $t170);
$t171 = __loadI64($l6 + 2208);
__storeI64($l6 + 1696, $t171);
} while (false);
$l15 = ($l15 + $l9) & 0xFFFFFFFF;
__storeF64($l15, $l23);
__storeI64((($l15 + 4294967288) & 0xFFFFFFFF), 1);
} while (false);
do {
$t172 = __loadI64($l6 + 1880);
$t173 = !__ltu64($l8, $t172);
if ($t173) { break 1; }
$t174 = __loadI32($l6 + 1872);
$l15 = ($t174 + $l3) & 0xFFFFFFFF;
$t175 = __loadI328U((($l15 + 16) & 0xFFFFFFFF));
$t176 = ($t175 !== 1);
if ($t176) { break 1; }
$t177 = __loadF64($l15);
$l23 = $t177;
$t178 = (((int)(($l23 > (0.0)))) === 0);
if ($t178) { break 1; }
$t179 = !__ltu64($l8, $l31);
if ($t179) { break 16; }
$t180 = __loadI32($l6 + 1640);
$l12 = ($t180 + $l16) & 0xFFFFFFFF;
$t181 = __loadF64($l12);
$t182 = F55::run($t181, $l23);
__storeF64($l12, $t182);
$t183 = __loadI32($l6 + 1616);
$l12 = ($t183 + $l16) & 0xFFFFFFFF;
$t184 = __loadF64($l12);
$t185 = __loadF64($l15);
$t186 = F55::run($t184, $t185);
__storeF64($l12, $t186);
} while (false);
$l8 = __add64($l8, 1);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l16 = ($l16 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t187 = __loadF64($l6 + 1792);
$t188 = __loadI328U($l6 + 1804);
$t189 = F944::run($t187, $t188);
$l23 = $t189;
$t190 = __loadI32($l6 + 1992);
$t191 = __loadI64($l6 + 2000);
$l8 = $t191;
$t192 = __loadI32($l6 + 2016);
$t193 = __loadI64($l6 + 2024);
$l7 = $t193;
$t194 = __loadF64($l6 + 1808);
$t195 = __loadI328U($l6 + 1820);
$t196 = F944::run($t194, $t195);
F946::run($l1, $l2, (($l8 === 0)) ? 437376 : $t190, $l8, (($l7 === 0)) ? 437376 : $t192, $l7, 0.0, $l29, $l11, 0, $t196, $l23, ($l6 + 1712) & 0xFFFFFFFF, $l4, ($l6 + 1688) & 0xFFFFFFFF, ($l6 + 1664) & 0xFFFFFFFF, ($l6 + 1640) & 0xFFFFFFFF, ($l6 + 1616) & 0xFFFFFFFF, ($l6 + 1592) & 0xFFFFFFFF);
do {
$t197 = __loadI328U($l6 + 1712);
$t198 = ($t197 !== 1);
if ($t198) { break 1; }
F953::run(($l6 + 1712) & 0xFFFFFFFF);
} while (false);
$l8 = 0;
$t199 = __loadI32($l6 + 1592);
$l12 = $t199;
$t200 = __loadI32($l6 + 1664);
$l15 = $t200;
$t201 = __loadI64($l6 + 1672);
$l34 = $t201;
$t202 = __loadI32($l6 + 1688);
$l16 = $t202;
$t203 = __loadI64($l6 + 1696);
$l35 = $t203;
$t204 = __loadI32($l6 + 1616);
$l2 = $t204;
$t205 = __loadI32($l6 + 1640);
$l9 = $t205;
$t206 = __loadI32($l6 + 1896);
$l4 = $t206;
$t207 = __loadI64($l6 + 1904);
$l14 = $t207;
$t208 = __loadI64($l6 + 2040);
$l13 = $t208;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l4 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = (__ltu64($l14, $l8)) ? $l8 : $l14;
$l27 = __add64($l7, 1);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t209 = ($l13 === $l8);
if ($t209) { break 1; }
$t210 = ($l7 !== $l8);
if ($t210) { break 2; }
$l8 = $l27;
break 4;
} while (false);
F70::run($l12);
F70::run($l2);
F70::run($l9);
do {
$t211 = __loadI64($l6 + 1680);
$t212 = ($t211 === 0);
if ($t212) { break 1; }
F70::run($l15);
} while (false);
do {
$t213 = __loadI64($l6 + 1704);
$t214 = ($t213 === 0);
if ($t214) { break 1; }
F70::run($l16);
} while (false);
F1437::run(($l6 + 1824) & 0xFFFFFFFF);
do {
$t215 = (((int)(($l37 > (0.001)))) === 0);
if ($t215) { break 1; }
$l23 = 0.0;
do {
$l8 = \unpack('q', \pack('e', $l37))[1];
$t216 = __ltu64(9218868437227405312, $l8);
if ($t216) { break 1; }
$t217 = (((int)(($l38 > (0.001)))) === 0);
if ($t217) { break 1; }
$l41 = (($l37 < (100.0))) ? $l37 : ((($l37 > (100.0))) ? (100.0) : (\unpack('e', \pack('q', ($l8 | 4636737291354636288)))[1]));
$t218 = (((int)(($l41 < (99.999)))) === 0);
if ($t218) { break 1; }
$l23 = $l38 * (__fdiv((100.0), ((100.0) - $l41)));
} while (false);
$t219 = F55::run($l23, $l36);
$t220 = F55::run($l39, $t219);
$l39 = $t220;
} while (false);
$l29 = (($l17 === 0)) ? (0.0) : ($l29 * (__u64tof((__add64($l17, 1)))));
$t221 = F55::run($l32 + ($l40 + $l29), $l21);
$l23 = $t221;
$t222 = F55::run($l23, $l32 + ($l29 + $l39));
$l21 = $t222;
do {
$t223 = $l5 & 1;
if ($t223) { break 1; }
$t224 = __loadI328U($l10 + 1336);
$t225 = ($t224 !== 1);
if ($t225) { break 1; }
$t226 = __loadI328U((($l10 + 2853) & 0xFFFFFFFF));
$t227 = __loadF64($l10 + 1320);
$t228 = F811::run($t227);
$t229 = F151::run($t226, $t228, $l25, $l28, $l30, $l22);
$l21 = $l32 + $t229;
$t230 = F55::run($l23, $l21);
$l23 = $t230;
$t231 = F55::run($l23, $l21);
$l21 = $t231;
} while (false);
do {
$t232 = __loadI328U($l10 + 1408);
$t233 = ($t232 !== 1);
if ($t233) { break 1; }
$t234 = __loadI328U((($l10 + 2853) & 0xFFFFFFFF));
$t235 = __loadF64($l10 + 1392);
$t236 = F151::run($t234, $t235, $l25, $l28, $l30, $l22);
$t237 = F54::run($l21, $l32 + $t236);
$t238 = F55::run($l23, $t237);
$l21 = $t238;
} while (false);
$t239 = __loadI328U($l10 + 1384);
$t240 = ($t239 === 1);
if ($t240) { break 23; }
break 24;
} while (false);
$l8 = __add64($l8, 1);
$t241 = __loadI328U($l1);
$l3 = $t241;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t242 = $l3;
if ($t242) { continue 1; }
break;
}
$l7 = __add64($l8, -1);
} while (false);
$t243 = !__ltu64($l7, $l31);
if ($t243) { break 15; }
$l3 = ($l7 & 0xFFFFFFFF);
$l1 = ($l3 << (3 & 31)) & 0xFFFFFFFF;
$t244 = __loadF64((($l9 + $l1) & 0xFFFFFFFF));
$l41 = $t244;
$t245 = __loadF64((($l2 + $l1) & 0xFFFFFFFF));
$t246 = F55::run($l41, $t245);
$l23 = $t246;
$t247 = !__ltu64($l7, $l35);
if ($t247) { break 16; }
$l17 = __add64($l17, 1);
do {
$l3 = ($l3 << (4 & 31)) & 0xFFFFFFFF;
$l11 = ($l16 + $l3) & 0xFFFFFFFF;
$t248 = __loadI328U($l11);
$t249 = $t248;
if ($t249) { break 1; }
$t250 = !__ltu64($l7, $l34);
if ($t250) { break 18; }
do {
$l1 = ($l15 + $l3) & 0xFFFFFFFF;
$t251 = __loadI328U($l1);
$t252 = ($t251 !== 1);
if ($t252) { break 1; }
$t253 = __loadF64($l1 + 8);
$t254 = F55::run($l41, $t253);
$l23 = $t254;
} while (false);
$l38 = $l38 + $l23;
$l39 = $l39 + $l23;
$l40 = $l40 + $l41;
continue 2;
} while (false);
$t255 = __loadF64($l11 + 8);
$l42 = (100.0) - $l37;
$t256 = F620::run($t255, 0.0, (($l42 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l42))[1]) & 9223372036854775807))) ? (0.0) : $l42) : (0.0));
$l42 = $t256;
$l37 = $l37 + $l42;
$l39 = $l39 + $l23;
$l40 = $l40 + $l41;
$t257 = (((int)(($l23 > (0.0)))) === 0);
if ($t257) { continue 1; }
$t258 = (((int)(($l42 > (0.001)))) === 0);
if ($t258) { continue 1; }
$t259 = __loadF64((($l12 + $l1) & 0xFFFFFFFF));
$l23 = $l23 - $t259;
$t260 = F55::run($l36, (__fdiv((100.0), $l42)) * ((($l23 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l23))[1]) & 9223372036854775807))) ? (0.0) : $l23) : (0.0)));
$l36 = $t260;
continue 1;
}
} while (false);
F41::run(1626380424, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1626380424, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(18849389, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(18849389, 242);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(18849389, 291);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(18849389, 325);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(18849389, 324);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(18849389, 320);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(18849389, 337);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(18849389, 333);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(18849389, 421);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(18849389, 447);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(18849389, 486);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(18849389, 571);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(18849389, 582);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(18849389, 588);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = $l21;
} while (false);
do {
$t261 = __loadI328U($l10 + 1408);
$t262 = ($t261 !== 1);
if ($t262) { break 1; }
$t263 = __loadI328U((($l10 + 2853) & 0xFFFFFFFF));
$t264 = __loadF64($l10 + 1392);
$t265 = F151::run($t263, $t264, $l25, $l28, $l30, $l22);
$t266 = F54::run($l21, $l32 + $t265);
$t267 = F55::run($l23, $t266);
$l21 = $t267;
} while (false);
$t268 = __loadI328U($l10 + 1384);
$t269 = ($t268 !== 1);
if ($t269) { break 2; }
} while (false);
$t270 = __loadI328U((($l10 + 2853) & 0xFFFFFFFF));
$t271 = __loadF64($l10 + 1368);
$t272 = F151::run($t270, $t271, $l25, $l28, $l30, $l22);
$l22 = $l32 + $t272;
$t273 = F55::run($l23, $l22);
$l23 = $t273;
$t274 = F55::run($l21, $l22);
$l21 = $t274;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
$l22 = ((($l24 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l24))[1]) & 9223372036854775807))) ? (0.0) : $l24) : (0.0)) + ((($l26 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l26))[1]) & 9223372036854775807))) ? (0.0) : $l26) : (0.0));
__storeF64($l0 + 8, $l22 + $l21);
__storeF64($l0, $l22 + $l23);
break 2;
} while (false);
do {
$t275 = $l5 & 1;
if ($t275) { break 1; }
$t276 = __loadI328U($l16 + 1336);
$t277 = ($t276 !== 1);
if ($t277) { break 1; }
do {
do {
$t278 = __loadI328U((($l16 + 1408) & 0xFFFFFFFF));
$l20 = $t278;
$t279 = ($l20 === 2);
if ($t279) { break 1; }
$t280 = ($l20 !== 3);
if ($t280) { break 2; }
$t281 = __loadF64((($l16 + 1400) & 0xFFFFFFFF));
$t282 = ($t281 == (0.0));
if ($t282) { break 2; }
} while (false);
do {
$t283 = ($l27 !== 3);
if ($t283) { break 1; }
$t284 = F20::run((($l13 < -6917529027641081856)) ? (($l6 + 1488) & 0xFFFFFFFF) : $l15, 269543, 3);
$t285 = ($t284 === 0);
if ($t285) { break 3; }
} while (false);
$t286 = F190::run(($l6 + 1488) & 0xFFFFFFFF, $l11);
$t287 = $t286 & 1;
if ($t287) { break 2; }
} while (false);
do {
$t288 = ($l13 < 1);
if ($t288) { break 1; }
F61::run(($l6 + 1488) & 0xFFFFFFFF);
} while (false);
$t289 = __loadF64($l16 + 1320);
$l28 = $t289;
$t290 = __loadI328U((($l16 + 2853) & 0xFFFFFFFF));
$l1 = $t290;
__storeI64($l0 + 16, 0);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
$t291 = F811::run($l28);
$t292 = F151::run($l1, $t291, $l23, $l21, $l25, $l24);
$l21 = $l22 + ($l26 + $t292);
__storeF64($l0 + 8, $l21);
__storeF64($l0, $l21);
break 2;
} while (false);
do {
$t293 = F190::run(($l6 + 1488) & 0xFFFFFFFF, $l11);
$t294 = (($t293 & 1) === 0);
if ($t294) { break 1; }
do {
$t295 = ($l13 < 1);
if ($t295) { break 1; }
F61::run(($l6 + 1488) & 0xFFFFFFFF);
} while (false);
F1198::run(($l6 + 1392) & 0xFFFFFFFF, $l12, $l3);
$t296 = __loadF64($l16 + 2752);
$l28 = $t296;
$t297 = __loadF64($l6 + 1408);
$l30 = $t297;
$l32 = (($l28 > (0.001))) ? $l28 : ((($l30 > (0.001))) ? $l30 : (2.0));
$t298 = __loadI328U($l6 + 1417);
$l1 = $t298;
do {
do {
do {
do {
$t299 = __loadI328U($l6 + 1416);
$t300 = ($t299 !== 1);
if ($t300) { break 1; }
$t301 = __loadF64($l6 + 1392);
$l28 = $t301;
$t302 = (((int)(($l28 > (0.0)))) === 0);
if ($t302) { break 1; }
$t303 = __loadF64($l6 + 1400);
$l30 = $t303;
break 2;
} while (false);
$l28 = 225.0;
$t304 = (($l1 & 1) === 0);
if ($t304) { break 2; }
$l28 = 225.0;
$l1 = 1;
$t305 = __loadF64($l6 + 1400);
$l30 = $t305;
$t306 = (((int)(($l30 > (0.0)))) === 0);
if ($t306) { break 1; }
$t307 = __loadI328U($l6 + 1418);
$l28 = ($t307) ? ($l32 * $l30) : (225.0);
} while (false);
$t308 = (($l1 & 1) === 0);
if ($t308) { break 1; }
$t309 = ($l30 > (0.0));
if ($t309) { break 2; }
} while (false);
$t310 = __loadI328U($l6 + 1418);
$l30 = ($t310) ? (__fdiv($l28, $l32)) : (112.5);
} while (false);
$t311 = F1438::run($l16, $l28, $l30, $l32, 0, 0.0, 0, 0.0, ($l6 + 1456) & 0xFFFFFFFF, ($l6 + 1424) & 0xFFFFFFFF);
F996::run($l0, $l16, $t311, $l23, $l21, $l25, $l24, $l26 + $l22);
break 2;
} while (false);
do {
do {
do {
do {
$t312 = F193::run(($l6 + 1488) & 0xFFFFFFFF);
$t313 = (($t312 & 1) === 0);
if ($t313) { break 1; }
__storeI64($l6 + 832, 0);
__storeI64($l6 + 824, 38);
__storeI32($l6 + 820, 0);
__storeI32($l6 + 816, 284891);
$t314 = F58::run(($l6 + 816) & 0xFFFFFFFF, ($l6 + 1488) & 0xFFFFFFFF);
$l1 = $t314;
do {
$t315 = ($l13 < 1);
if ($t315) { break 1; }
F61::run(($l6 + 1488) & 0xFFFFFFFF);
} while (false);
$t316 = __loadI32($l16 + 1848);
$t317 = __loadI64((($l16 + 1856) & 0xFFFFFFFF));
$t318 = __loadI3216U($l16 + 2828);
$t319 = __loadI328U($l16 + 2865);
$t320 = F158::run($l2, $t316, $t317, $t318, $t319, 100.0);
$l4 = $t320;
$t321 = __loadF64($l16 + 2632);
$l21 = $t321;
$l23 = (($l21 > (0.0))) ? $l21 : (10.0);
$l21 = 64.0;
do {
do {
do {
do {
do {
$t322 = $l1;
if ($t322 === 0) { break 1; } elseif ($t322 === 1) { break 2; } elseif ($t322 === 2) { break 9; } elseif ($t322 === 3) { break 3; } elseif ($t322 === 4) { break 4; } else { break 5; }
} while (false);
$l7 = 0;
__storeI64($l6 + 808, 0);
$l8 = 4;
__storeI64($l6 + 800, 4);
$l1 = 0;
__storeI32($l6 + 796, 0);
__storeI32($l6 + 792, 270504);
F157::run(($l6 + 376) & 0xFFFFFFFF, $l12, $l3, ($l6 + 792) & 0xFFFFFFFF);
$l5 = 263469;
do {
$t323 = __loadI328U($l6 + 376);
$t324 = ($t323 !== 1);
if ($t324) { break 1; }
$t325 = __loadI64($l6 + 400);
$l7 = $t325;
$t326 = __loadI64($l6 + 392);
$l8 = $t326;
$t327 = __loadI32($l6 + 388);
$l1 = $t327;
$t328 = __loadI32($l6 + 384);
$l5 = $t328;
} while (false);
__storeI64($l6 + 776, $l8);
__storeI32($l6 + 772, $l1);
__storeI32($l6 + 768, $l5);
__storeI64($l6 + 784, $l7);
F60::run(($l6 + 24) & 0xFFFFFFFF, ($l6 + 768) & 0xFFFFFFFF);
$t329 = __loadI64($l6 + 40);
$l8 = $t329;
$t330 = __loadI64($l6 + 32);
$l13 = $t330;
$t331 = __loadI32($l6 + 28);
$l5 = $t331;
$t332 = __loadI32($l6 + 24);
$l1 = $t332;
do {
$t333 = ($l7 < 1);
if ($t333) { break 1; }
F61::run(($l6 + 768) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 1384, $l8);
__storeI64($l6 + 1376, $l13);
__storeI32($l6 + 1372, $l5);
__storeI32($l6 + 1368, $l1);
__storeI64($l6 + 760, 0);
__storeI64($l6 + 752, 49);
$l5 = 0;
__storeI32($l6 + 748, 0);
__storeI32($l6 + 744, 282552);
do {
do {
do {
do {
do {
do {
$t334 = F58::run(($l6 + 744) & 0xFFFFFFFF, ($l6 + 1368) & 0xFFFFFFFF);
$t335 = $t334;
if ($t335 === 0) { break 2; } elseif ($t335 === 1) { break 3; } elseif ($t335 === 2) { break 4; } elseif ($t335 === 3) { break 5; } elseif ($t335 === 4) { break 1; } elseif ($t335 === 5) { break 1; } elseif ($t335 === 6) { break 1; } else { break 6; }
} while (false);
$l7 = __add64(((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l13), -5);
$t336 = __ltu64(1, $l7);
if ($t336) { break 11; }
do {
do {
$t337 = ($l7 & 0xFFFFFFFF);
if ($t337 === 0) { break 1; } elseif ($t337 === 1) { break 2; } else { break 1; }
} while (false);
$t338 = F20::run((($l8 < -6917529027641081856)) ? (($l6 + 1368) & 0xFFFFFFFF) : $l1, 264902, 5);
$l5 = (int)(($t338 === 0));
break 12;
} while (false);
$t339 = F20::run((($l8 < -6917529027641081856)) ? (($l6 + 1368) & 0xFFFFFFFF) : $l1, 264497, 6);
$t340 = $t339;
if ($t340) { break 11; }
do {
$t341 = ($l8 < 1);
if ($t341) { break 1; }
F61::run(($l6 + 1368) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 1360, 0);
__storeI64($l6 + 1352, 6);
__storeI32($l6 + 1348, 0);
__storeI32($l6 + 1344, 264504);
break 12;
} while (false);
$l21 = 0.0;
$t342 = ($l8 < 1);
if ($t342) { break 12; }
F61::run(($l6 + 1368) & 0xFFFFFFFF);
break 12;
} while (false);
$l21 = 10.0;
$t343 = ($l8 < 1);
if ($t343) { break 11; }
F61::run(($l6 + 1368) & 0xFFFFFFFF);
break 11;
} while (false);
$l21 = 10.0;
$t344 = ($l8 < 1);
if ($t344) { break 10; }
F61::run(($l6 + 1368) & 0xFFFFFFFF);
break 10;
} while (false);
$l21 = 24.0;
$t345 = ($l8 < 1);
if ($t345) { break 9; }
F61::run(($l6 + 1368) & 0xFFFFFFFF);
break 9;
} while (false);
do {
$t346 = ($l8 < 1);
if ($t346) { break 1; }
F61::run(($l6 + 1368) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 712, 0);
__storeI64($l6 + 704, 4);
__storeI32($l6 + 700, 0);
__storeI32($l6 + 696, 269859);
$t347 = F1386::run($l12, $l3, ($l6 + 696) & 0xFFFFFFFF, 20);
$l1 = $t347;
__storeI64($l6 + 688, 0);
__storeI64($l6 + 680, 1);
__storeI32($l6 + 676, 0);
__storeI32($l6 + 672, 301448);
$t348 = __loadF64($l16 + 2648);
$t349 = __loadI328U($l16 + 2916);
$t350 = F160::run($l2, $l4, ($l6 + 672) & 0xFFFFFFFF, $l23, $t348, $t349);
$l21 = $t350;
$l21 = (((float)$l1) + (1.0)) * ((($l21 > (1.0))) ? $l21 : ($l23 * (0.56)));
break 8;
} while (false);
__storeI64($l6 + 664, 0);
__storeI64($l6 + 656, 4);
__storeI32($l6 + 652, 0);
__storeI32($l6 + 648, 265605);
$t351 = F1386::run($l12, $l3, ($l6 + 648) & 0xFFFFFFFF, 20);
$l1 = $t351;
__storeI64($l6 + 640, 0);
__storeI64($l6 + 632, 1);
__storeI32($l6 + 628, 0);
__storeI32($l6 + 624, 301448);
$t352 = __loadF64($l16 + 2648);
$t353 = __loadI328U($l16 + 2916);
$t354 = F160::run($l2, $l4, ($l6 + 624) & 0xFFFFFFFF, $l23, $t352, $t353);
$l21 = $t354;
$l21 = ((($l21 > (1.0))) ? $l21 : ($l23 * (0.6))) * ((float)$l1);
break 7;
} while (false);
$l21 = $l23 * (10.0);
break 6;
} while (false);
$l21 = $l23 * (5.0);
break 5;
} while (false);
$l21 = 120.0;
break 4;
} while (false);
$l11 = 0;
do {
$l14 = __add64($l27, -2);
$t355 = __ltu64(1, $l14);
if ($t355) { break 1; }
do {
do {
$t356 = ($l14 & 0xFFFFFFFF);
if ($t356 === 0) { break 2; } elseif ($t356 === 1) { break 1; } else { break 2; }
} while (false);
$t357 = F20::run((($l13 < -6917529027641081856)) ? (($l6 + 1488) & 0xFFFFFFFF) : $l15, 269543, 3);
$t358 = $t357;
if ($t358) { break 2; }
do {
$t359 = ($l13 < 1);
if ($t359) { break 1; }
F61::run(($l6 + 1488) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 616, 0);
__storeI64($l6 + 608, 3);
__storeI32($l6 + 604, 0);
__storeI32($l6 + 600, 272241);
F157::run(($l6 + 312) & 0xFFFFFFFF, $l12, $l3, ($l6 + 600) & 0xFFFFFFFF);
$l4 = 309776;
$l5 = 0;
$l7 = 0;
$l8 = 0;
do {
$t360 = __loadI328U($l6 + 312);
$t361 = ($t360 !== 1);
if ($t361) { break 1; }
$t362 = __loadI64($l6 + 336);
$l8 = $t362;
$t363 = __loadI64($l6 + 328);
$l7 = $t363;
$t364 = __loadI32($l6 + 324);
$l5 = $t364;
$t365 = __loadI32($l6 + 320);
$l4 = $t365;
} while (false);
__storeI64($l6 + 1304, $l7);
__storeI32($l6 + 1300, $l5);
__storeI32($l6 + 1296, $l4);
__storeI64($l6 + 592, 0);
__storeI64($l6 + 584, 5);
__storeI32($l6 + 580, 0);
__storeI32($l6 + 576, 269094);
__storeI64($l6 + 1312, $l8);
F1199::run(($l6 + 272) & 0xFFFFFFFF, $l12, $l3, ($l6 + 576) & 0xFFFFFFFF);
__storeI64($l6 + 568, 0);
__storeI64($l6 + 560, 6);
__storeI32($l6 + 556, 0);
__storeI32($l6 + 552, 264658);
$t366 = __loadI64($l6 + 272);
$l7 = $t366;
$t367 = __loadF64($l6 + 280);
$l28 = $t367;
F1199::run(($l6 + 256) & 0xFFFFFFFF, $l12, $l3, ($l6 + 552) & 0xFFFFFFFF);
$t368 = __loadI64($l6 + 264);
$l13 = $t368;
$t369 = __loadI64($l6 + 256);
$l14 = $t369;
F1424::run(($l6 + 1824) & 0xFFFFFFFF, $l1, ($l6 + 1296) & 0xFFFFFFFF);
do {
$t370 = ($l8 < 1);
if ($t370) { break 1; }
F61::run(($l6 + 1296) & 0xFFFFFFFF);
} while (false);
do {
$t371 = __loadI328U($l6 + 1824);
$t372 = ($t371 !== 1);
if ($t372) { break 1; }
$t373 = __loadF64($l6 + 1840);
$l30 = $t373;
$t374 = __loadF64($l6 + 1832);
$l29 = $t374;
do {
$t375 = __loadF64($l16 + 2752);
$l32 = $t375;
$t376 = ($l32 > (0.001));
if ($t376) { break 1; }
do {
$t377 = __loadI328U($l6 + 1848);
$t378 = (($t377 & 255) !== 1);
if ($t378) { break 1; }
$t379 = __loadF64($l6 + 1856);
$l32 = $t379;
break 2;
} while (false);
$l32 = (($l30 > (0.001))) ? (__fdiv($l29, $l30)) : (1.0);
} while (false);
$t380 = F1438::run($l16, $l29, $l30, $l32, $l7, $l28, $l14, \unpack('e', \pack('q', $l13))[1], ($l6 + 1456) & 0xFFFFFFFF, ($l6 + 1424) & 0xFFFFFFFF);
F996::run($l0, $l16, $t380, $l23, $l21, $l25, $l24, $l26 + $l22);
break 7;
} while (false);
F156::run(($l6 + 1240) & 0xFFFFFFFF, $l1, $l2, $l3, $l16);
$t381 = __loadF64($l6 + 1240);
$l30 = $t381;
F1439::run(($l6 + 1240) & 0xFFFFFFFF);
F197::run(($l6 + 240) & 0xFFFFFFFF, ($l16 + 1320) & 0xFFFFFFFF, 0.0);
do {
do {
$t382 = __loadI64($l6 + 240);
$t383 = ($t382 !== 1);
if ($t383) { break 1; }
$t384 = __loadI328U((($l16 + 2853) & 0xFFFFFFFF));
$t385 = __loadI64($l6 + 248);
$t386 = F151::run($t384, \unpack('e', \pack('q', $t385))[1], $l23, $l21, $l25, $l24);
$l28 = $t386;
break 2;
} while (false);
$l28 = ((($l7 & 255) === 0)) ? $l30 : $l28;
} while (false);
$t387 = F945::run($l16, $l28, 0.0, $l23, $l21, $l25, $l24);
F996::run($l0, $l16, $t387, $l23, $l21, $l25, $l24, $l26 + $l22);
break 6;
} while (false);
$t388 = __loadI3216U(((($l13 < -6917529027641081856)) ? (($l6 + 1488) & 0xFFFFFFFF) : $l15));
$l11 = (int)(($t388 === 29300));
} while (false);
do {
$t389 = ($l13 < 1);
if ($t389) { break 1; }
F61::run(($l6 + 1488) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
do {
$t390 = $l11;
if ($t390) { break 1; }
$t391 = __loadI328U($l16 + 2851);
$l15 = $t391;
$t392 = ($l15 !== 13);
if ($t392) { break 2; }
} while (false);
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = ($l10 + 4) & 0xFFFFFFFF;
$l21 = 0.0;
$l8 = 0;
$l23 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t393 = __loadI32($l3);
$l3 = $t393;
$t394 = ($l3 === 4294967295);
if ($t394) { break 2; }
$t395 = !__ltu64($l3, $l7);
if ($t395) { break 6; }
do {
$l4 = ($l9 + (__mul32($l3, 28))) & 0xFFFFFFFF;
$t396 = __loadI328U($l4 + 26);
$t397 = ($t396 !== 1);
if ($t397) { break 1; }
F153::run(($l6 + 1824) & 0xFFFFFFFF, $l1, $l2, $l3, $l5);
$l8 = __add64($l8, 1);
$t398 = ($l8 === 0);
if ($t398) { break 6; }
$t399 = __loadF64($l6 + 1824);
$l23 = $l23 + $t399;
$t400 = __loadF64($l6 + 1832);
$l21 = $l21 + $t400;
} while (false);
$l3 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l24 = 0.0;
do {
$t401 = ($l8 === 0);
if ($t401) { break 1; }
$t402 = __loadI328U($l16 + 2893);
$t403 = $t402;
if ($t403) { break 1; }
$l8 = __add64($l8, 1);
$t404 = ($l8 === 0);
if ($t404) { break 3; }
$t405 = __loadF64($l16 + 2728);
$l24 = $t405 * (__u64tof($l8));
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
__storeF64($l0, $l22 + ($l26 + ($l23 + $l24)));
__storeF64($l0 + 8, $l22 + ($l26 + ($l21 + $l24)));
break 9;
} while (false);
$l11 = $l15 & 30;
$t406 = ($l11 !== 4);
if ($t406) { break 4; }
$t407 = __loadI328U($l16 + 2886);
$t408 = ($t407 > 1);
if ($t408) { break 4; }
__storeI3216($l6 + 1238, 1);
$l21 = 0.0;
$l14 = 0;
$l13 = 0;
$l23 = 0.0;
$l24 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ((($l6 + 1238) & 0xFFFFFFFF) + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t409 = ($l13 === 2);
if ($t409) { break 2; }
$t410 = __loadI328U($l15);
F144::run(($l6 + 1824) & 0xFFFFFFFF, $l1, $l2, $l3, $t410);
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
$t411 = __loadI328U($l6 + 1824);
$t412 = ($t411 !== 1);
if ($t412) { continue 1; }
break;
}
$l14 = __add64($l14, 1);
$t413 = __loadF64($l6 + 1840);
$l23 = $l23 + $t413;
$t414 = __loadF64($l6 + 1832);
$l25 = $t414;
$l24 = $l24 + $l25;
$t415 = F55::run($l21, $l25);
$l21 = $t415;
continue 2;
} while (false);
break;
}
$l11 = ($l4 + 1) & 0xFFFFFFFF;
$l15 = ($l8 & 0xFFFFFFFF);
$t416 = __loadI32($l10 + 4);
$l3 = $t416;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t417 = ($l3 === 4294967295);
if ($t417) { break 1; }
$l8 = $l3;
$t418 = !__ltu64($l8, $l7);
if ($t418) { break 2; }
do {
do {
$l4 = ($l9 + (__mul32($l3, 28))) & 0xFFFFFFFF;
$t419 = __loadI328U($l4 + 26);
$t420 = ($t419 + 4294967295) & 0xFFFFFFFF;
if ($t420 === 0) { break 2; } elseif ($t420 === 1) { break 1; } else { break 8; }
} while (false);
F1225::run(($l6 + 72) & 0xFFFFFFFF, $l12, $l3);
$t421 = __loadI64($l6 + 88);
$l13 = $t421;
__storeI64($l6 + 544, $l13);
$t422 = __loadI64($l6 + 80);
__storeI64($l6 + 536, $t422);
$t423 = __loadI64($l6 + 72);
__storeI64($l6 + 528, $t423);
$t424 = F1440::run(($l6 + 528) & 0xFFFFFFFF);
$l10 = $t424;
do {
$t425 = ($l13 < 1);
if ($t425) { break 1; }
F61::run(($l6 + 528) & 0xFFFFFFFF);
} while (false);
$t426 = $l10 & 1;
if ($t426) { break 7; }
F153::run(($l6 + 1824) & 0xFFFFFFFF, $l1, $l2, $l3, $l11);
$t427 = __loadF64($l6 + 1832);
$l28 = $t427;
$t428 = __loadF64($l6 + 1824);
$l25 = $t428;
$t429 = F55::run($l21, $l25);
$l21 = $t429;
$l14 = __add64($l14, 1);
$t430 = ($l14 === 0);
if ($t430) { break 4; }
break 6;
} while (false);
F189::run(($l6 + 48) & 0xFFFFFFFF, $l12, $l3);
$t431 = __loadI64($l6 + 64);
$l13 = $t431;
__storeI64($l6 + 520, $l13);
$t432 = __loadI64($l6 + 56);
__storeI64($l6 + 512, $t432);
$t433 = __loadI64($l6 + 48);
__storeI64($l6 + 504, $t433);
$t434 = F980::run(($l6 + 504) & 0xFFFFFFFF);
$l10 = $t434;
do {
$t435 = ($l13 < 1);
if ($t435) { break 1; }
F61::run(($l6 + 504) & 0xFFFFFFFF);
} while (false);
$t436 = $l10 & 1;
if ($t436) { break 6; }
$l10 = 0;
do {
$t437 = !__ltu64($l8, $l17);
if ($t437) { break 1; }
$t438 = __loadI32($l1 + 1336);
$t439 = __loadI32((($t438 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t439;
} while (false);
$t440 = ($l10 >= $l15);
if ($t440) { break 4; }
$l10 = ($l19 + (__mul32($l10, 2936))) & 0xFFFFFFFF;
$t441 = __loadI328U($l10 + 2851);
$t442 = ($t441 === 20);
if ($t442) { break 6; }
$t443 = __loadI328U($l10 + 2852);
$t444 = (($t443 & 6) === 2);
if ($t444) { break 6; }
F153::run(($l6 + 1824) & 0xFFFFFFFF, $l1, $l2, $l3, $l11);
do {
do {
$t445 = __loadI328U($l10 + 1936);
$l20 = $t445;
$t446 = ($l20 === 9);
if ($t446) { break 1; }
$t447 = __loadF64($l6 + 1824);
$l25 = $t447;
do {
$t448 = ($l20 === 1);
if ($t448) { break 1; }
$t449 = __loadF64($l6 + 1832);
$l28 = $t449;
break 3;
} while (false);
F148::run(($l6 + 1824) & 0xFFFFFFFF, $l10, 0.0);
$t450 = __loadF64($l6 + 1848);
$l30 = $t450;
$t451 = __loadF64($l6 + 1832);
$l32 = $t451;
F149::run(($l6 + 1824) & 0xFFFFFFFF, $l10);
$t452 = __loadF64($l6 + 1832);
$l29 = $t452;
$t453 = __loadF64($l6 + 1848);
$l39 = $t453;
F150::run(($l6 + 1824) & 0xFFFFFFFF, $l10, 0.0);
$t454 = __loadF64($l6 + 1848);
$l28 = $t454;
$t455 = __loadF64($l6 + 1832);
$t456 = (($l28 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l28))[1]) & 9223372036854775807))) ? (0.0) : $l28) : (0.0);
$l28 = $t455;
$l40 = $t456 + ((($l28 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l28))[1]) & 9223372036854775807))) ? (0.0) : $l28) : (0.0));
$l38 = $l29 + ($l39 + ($l30 + $l32));
$t457 = __loadI328U((($l10 + 2853) & 0xFFFFFFFF));
$l20 = $t457;
$t458 = __loadF64($l10 + 1920);
$t459 = F151::run($l20, $t458, $l32, $l30, $l29, $l39);
$t460 = F945::run($l10, $t459, 0.0, $l32, $l30, $l29, $l39);
$l28 = $l40 + ($l38 + $t460);
do {
$t461 = __loadF64($l10 + 2688);
$t462 = ($t461 != (0.0));
if ($t462) { break 1; }
$t463 = F55::run($l25, $l28);
$l25 = $t463;
break 3;
} while (false);
do {
$t464 = __loadI328U($l10 + 1384);
$t465 = ($t464 !== 1);
if ($t465) { break 1; }
$t466 = __loadF64($l10 + 1368);
$t467 = F151::run($l20, $t466, $l32, $l30, $l29, $l39);
$l25 = $l40 + ($l38 + $t467);
break 3;
} while (false);
do {
$t468 = __loadI328U($l10 + 2854);
$t469 = ($t468 === 0);
if ($t469) { break 1; }
$l25 = $l38 + $l40;
break 3;
} while (false);
F154::run(($l6 + 1824) & 0xFFFFFFFF, $l1, $l2, $l3, $l11, 1);
$t470 = __loadF64($l6 + 1824);
$t471 = F54::run($t470, $l28);
$l25 = $t471;
break 2;
} while (false);
F154::run(($l6 + 1824) & 0xFFFFFFFF, $l1, $l2, $l3, $l11, 1);
$t472 = __loadF64($l6 + 1832);
$l28 = $t472;
$t473 = __loadF64($l6 + 1824);
$l25 = $t473;
} while (false);
$t474 = F55::run($l21, $l25);
$l21 = $t474;
$l14 = __add64($l14, 1);
$t475 = ($l14 !== 0);
if ($t475) { break 5; }
F38::run(1626380424, 1141);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l25 = 0.0;
do {
$t476 = __ltu64($l14, 2);
if ($t476) { break 1; }
$t477 = __loadF64($l16 + 2704);
$l25 = $t477 * (__u64tof((__add64($l14, -1))));
} while (false);
$t478 = __loadI328U($l16 + 2887);
$l21 = ($t478) ? $l21 : ($l24 + $l25);
$l23 = $l23 + $l25;
do {
$t479 = $l5 & 1;
if ($t479) { break 1; }
$t480 = __loadI328U((($l16 + 1336) & 0xFFFFFFFF));
$t481 = $t480;
if ($t481) { break 1; }
$t482 = __loadF64($l16 + 2752);
$t483 = (((int)(($t482 > (0.001)))) === 0);
if ($t483) { break 1; }
$t484 = __loadI328U($l16 + 1360);
$t485 = ($t484 !== 1);
if ($t485) { break 1; }
$t486 = __loadF64($l16 + 1344);
$t487 = F198::run($l16, $t486, ($l6 + 1456) & 0xFFFFFFFF, ($l6 + 1424) & 0xFFFFFFFF);
$l23 = $t487;
$l21 = $l23;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
__storeF64($l0 + 8, $l22 + ($l26 + $l23));
__storeF64($l0, $l22 + ($l26 + $l21));
break 14;
} while (false);
F41::run(1626380424, 826);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1626380424, 897);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1626380424, 934);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 4294967295;
do {
$t488 = !__ltu64($l8, $l7);
if ($t488) { break 1; }
$t489 = __loadI32($l4 + 8);
$l3 = $t489;
} while (false);
$l23 = $l23 + $l28;
$l24 = $l24 + $l25;
continue 2;
} while (false);
$t490 = __loadI32($l4 + 8);
$l3 = $t490;
continue 1;
}
} while (false);
F38::run(1626380424, 729);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1626380424, 702);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1626380424, 667);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t491 = ($l11 !== 6);
if ($t491) { break 1; }
$t492 = __loadI64((($l16 + 1952) & 0xFFFFFFFF));
$l34 = $t492;
$t493 = ($l34 === 0);
if ($t493) { break 1; }
$l3 = 0;
$l13 = $l34;
$t494 = F721::run($l34, 8, 3252760849);
$l43 = $t494;
$l20 = ($l43 & 0xFFFFFFFF);
$l12 = $l20;
$t495 = F721::run($l34, 8, 3252760849);
$l44 = $t495;
$l18 = ($l44 & 0xFFFFFFFF);
$l15 = $l18;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t496 = ($l13 === 0);
if ($t496) { break 2; }
do {
do {
do {
do {
$t497 = __loadI32($l16 + 1944);
$l11 = ($t497 + $l3) & 0xFFFFFFFF;
$t498 = __loadI328U((($l11 + 48) & 0xFFFFFFFF));
$t499 = ($t498 + 4294967295) & 0xFFFFFFFF;
if ($t499 === 0) { break 1; } elseif ($t499 === 1) { break 4; } elseif ($t499 === 2) { break 4; } elseif ($t499 === 3) { break 4; } elseif ($t499 === 4) { break 2; } else { break 4; }
} while (false);
$t500 = __loadF64($l11);
$l21 = $t500;
__storeF64($l12, $l21);
break 2;
} while (false);
$t501 = __loadI328U((($l11 + 55) & 0xFFFFFFFF));
$l45 = $t501;
$t502 = __loadF64((($l11 + 16) & 0xFFFFFFFF));
$l23 = $t502;
do {
do {
$t503 = __loadI328U((($l11 + 54) & 0xFFFFFFFF));
$t504 = ($t503 === 1);
if ($t504) { break 1; }
$t505 = __loadF64($l12);
$l21 = $t505;
break 2;
} while (false);
$t506 = __loadF64((($l11 + 8) & 0xFFFFFFFF));
$l21 = $t506;
__storeF64($l12, $l21);
} while (false);
$t507 = (($l45 & 255) !== 1);
if ($t507) { break 1; }
$t508 = F55::run($l21, $l23);
$l21 = $t508;
} while (false);
__storeF64($l15, $l21);
} while (false);
$l13 = __add64($l13, -1);
$l3 = ($l3 + 64) & 0xFFFFFFFF;
$l12 = ($l12 + 8) & 0xFFFFFFFF;
$l15 = ($l15 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l31 = __add64($l34, -1);
$l46 = __add64($l34, 1);
$l47 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = ($l10 + 4) & 0xFFFFFFFF;
$l48 = ($l8 & 0xFFFFFFFF);
$l49 = ($l16 + 1952) & 0xFFFFFFFF;
$l33 = 0;
do {
do {
do {
do {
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
$t509 = __loadI32($l3);
$l3 = $t509;
$t510 = ($l3 !== 4294967295);
if ($t510) { break 1; }
$l21 = 0.0;
$l8 = $l34;
$l23 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t511 = ($l8 === 0);
if ($t511) { break 3; }
$l8 = __add64($l8, -1);
$t512 = __loadF64($l18);
$l21 = $l21 + $t512;
$t513 = __loadF64($l20);
$l23 = $l23 + $t513;
$l20 = ($l20 + 8) & 0xFFFFFFFF;
$l18 = ($l18 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l8 = $l3;
$t514 = !__ltu64($l8, $l7);
if ($t514) { break 2; }
$l45 = ($l9 + (__mul32($l3, 28))) & 0xFFFFFFFF;
$t515 = __loadI328U($l45 + 26);
$t516 = ($t515 !== 1);
if ($t516) { break 8; }
$l4 = 0;
do {
$t517 = !__ltu64($l8, $l17);
if ($t517) { break 1; }
$t518 = __loadI32($l1 + 1336);
$t519 = __loadI32((($t518 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t519;
} while (false);
$t520 = ($l4 >= $l48);
if ($t520) { break 3; }
$l4 = ($l19 + (__mul32($l4, 2936))) & 0xFFFFFFFF;
$t521 = __loadI328U($l4 + 2851);
$t522 = ($t521 === 20);
if ($t522) { break 8; }
$t523 = __loadI328U($l4 + 2852);
$t524 = (($t523 & 6) === 2);
if ($t524) { break 8; }
do {
do {
$t525 = __loadI32($l4 + 808);
$l15 = $t525;
$t526 = ($l15 === 0);
if ($t526) { break 1; }
$t527 = __loadI32($l4 + 816);
$l10 = $t527;
$l12 = 1;
break 2;
} while (false);
$l12 = 1;
$t528 = __loadI32($l4 + 816);
$l10 = $t528;
$t529 = $l10;
if ($t529) { break 1; }
$l10 = 0;
$t530 = __loadI64((($l4 + 776) & 0xFFFFFFFF));
$l8 = $t530;
$t531 = __loadI64((($l4 + 768) & 0xFFFFFFFF));
$t532 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t531) !== 0);
if ($t532) { break 1; }
$t533 = __loadI64((($l4 + 800) & 0xFFFFFFFF));
$l8 = $t533;
$t534 = __loadI64((($l4 + 792) & 0xFFFFFFFF));
$t535 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t534) !== 0);
if ($t535) { break 1; }
$l10 = 0;
$l12 = 0;
$t536 = __loadI32($l4 + 812);
$t537 = ($t536 < 2);
if ($t537) { break 7; }
} while (false);
$t538 = __loadI32($l4 + 812);
$l4 = $t538;
$l13 = ((($l4 > 1)) ? $l4 : 1);
do {
do {
$t539 = ($l15 === 0);
if ($t539) { break 1; }
$l8 = __s32($l15);
$t540 = __add64($l8, -1);
$l8 = __add64($l46, $l8);
$l8 = ((__s32($l15) > __s32(0))) ? $t540 : ((($l8 > 0)) ? $l8 : 0);
do {
$t541 = ($l10 === 0);
if ($t541) { break 1; }
do {
do {
$t542 = (__s32($l10) < __s32(1));
if ($t542) { break 1; }
$l14 = __add64($l10, -1);
break 2;
} while (false);
$l13 = __add64($l46, (__s32($l10)));
$l14 = (($l13 > 0)) ? $l13 : 0;
} while (false);
$l27 = (__ltu64($l8, $l14)) ? $l8 : $l14;
$l13 = (__ltu64($l31, $l27)) ? $l31 : $l27;
$l35 = __sub64($l34, $l13);
$t543 = __ltu64($l34, $l35);
if ($t543) { break 7; }
$l8 = (__ltu64($l14, $l8)) ? $l8 : $l14;
$l14 = __sub64($l8, $l27);
$l8 = (__ltu64($l27, $l8)) ? ((__ltu64(1, $l14)) ? $l14 : 1) : 1;
$l8 = (__ltu64($l35, $l8)) ? $l35 : $l8;
$l27 = (__ltu64(1, $l8)) ? $l8 : 1;
break 3;
} while (false);
$l27 = (__ltu64($l34, $l13)) ? $l34 : $l13;
$l13 = (__ltu64($l34, (__add64($l8, $l27)))) ? ((__ltu64($l13, $l34)) ? (__sub64($l34, $l27)) : 0) : $l8;
break 2;
} while (false);
do {
$t544 = ($l10 === 0);
if ($t544) { break 1; }
do {
do {
$t545 = (__s32($l10) < __s32(1));
if ($t545) { break 1; }
$l8 = __add64($l10, -1);
break 2;
} while (false);
$l8 = __add64($l46, (__s32($l10)));
$l8 = (($l8 > 0)) ? $l8 : 0;
} while (false);
do {
$l27 = (__ltu64($l34, $l13)) ? $l34 : $l13;
$l8 = __sub64($l8, $l27);
$t546 = ($l8 >= 0);
if ($t546) { break 1; }
$l13 = (($l8 > -1)) ? $l8 : 0;
break 3;
} while (false);
$l13 = __sub64($l34, $l27);
$t547 = __ltu64($l34, $l13);
if ($t547) { break 7; }
$l13 = (__ltu64($l13, $l8)) ? $l13 : $l8;
break 2;
} while (false);
$l27 = (__ltu64($l34, $l13)) ? $l34 : $l13;
$l13 = 0;
} while (false);
$t548 = $l12;
if ($t548) { break 7; }
$l13 = __remu64($l33, $l34);
$l8 = __sub64($l34, $l13);
$l27 = (__ltu64($l8, $l27)) ? $l8 : $l27;
break 7;
} while (false);
F70::run($l44 & 4294967295);
F70::run($l43 & 4294967295);
$l24 = 0.0;
do {
$t549 = ($l34 === 1);
if ($t549) { break 1; }
$t550 = __loadF64($l16 + 2704);
$l24 = $t550 * (__u64tof($l31));
} while (false);
$l21 = $l21 + $l24;
$l23 = $l23 + $l24;
do {
$t551 = $l5 & 1;
if ($t551) { break 1; }
$t552 = __loadI328U((($l16 + 1336) & 0xFFFFFFFF));
$t553 = $t552;
if ($t553) { break 1; }
$t554 = __loadF64($l16 + 2752);
$t555 = (((int)(($t554 > (0.001)))) === 0);
if ($t555) { break 1; }
$t556 = __loadI328U($l16 + 1360);
$t557 = ($t556 !== 1);
if ($t557) { break 1; }
$t558 = __loadF64($l16 + 1344);
$t559 = F198::run($l16, $t558, ($l6 + 1456) & 0xFFFFFFFF, ($l6 + 1424) & 0xFFFFFFFF);
$l21 = $t559;
$l23 = $l21;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
__storeF64($l0 + 8, $l22 + ($l26 + $l21));
__storeF64($l0, $l22 + ($l26 + $l23));
break 17;
} while (false);
F41::run(1626380424, 1337);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1626380424, 1355);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1990554844, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1990554844, 173);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = __remu64($l33, $l34);
$l27 = 1;
} while (false);
F153::run(($l6 + 1192) & 0xFFFFFFFF, $l1, $l2, $l3, $l47);
do {
do {
do {
do {
do {
$t560 = ($l27 !== 1);
if ($t560) { break 1; }
$t561 = __loadI64($l49);
$t562 = !__ltu64($l13, $t561);
if ($t562) { break 8; }
$t563 = __loadI32($l16 + 1944);
$l10 = ($l13 & 0xFFFFFFFF);
$l3 = ($t563 + (($l10 << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t564 = __loadI328U($l3 + 48);
$l4 = $t564;
$t565 = ($l4 === 1);
if ($t565) { break 5; }
$t566 = __loadI328U($l3 + 56);
$l15 = $t566;
$t567 = __loadI328U($l3 + 55);
$l12 = $t567;
$t568 = __loadF64($l3 + 16);
$l24 = $t568;
$t569 = __loadF64($l3);
$l23 = $t569;
$l10 = ($l10 << (3 & 31)) & 0xFFFFFFFF;
$l3 = ($l20 + $l10) & 0xFFFFFFFF;
$t570 = __loadF64($l3);
$t571 = __loadF64($l6 + 1192);
$l21 = $t571;
$t572 = F55::run($t570, $l21);
__storeF64($l3, $t572);
$t573 = ($l4 !== 6);
if ($t573) { break 2; }
$l3 = ($l18 + $l10) & 0xFFFFFFFF;
$t574 = __loadF64($l3);
$t575 = F55::run($t574, $l21);
__storeF64($l3, $t575);
break 5;
} while (false);
$l50 = __add64($l27, -1);
$t576 = !__ltu64($l27, $l50);
if ($t576) { break 2; }
F38::run(1626380424, 1550);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t577 = ($l4 !== 8);
if ($t577) { break 1; }
$t578 = (($l15 & 1) === 0);
if ($t578) { break 3; }
} while (false);
$l3 = ($l18 + $l10) & 0xFFFFFFFF;
$t579 = __loadF64($l3);
$l21 = $t579;
$t580 = __loadF64($l6 + 1200);
$l23 = $t580;
do {
do {
$t581 = ($l4 !== 5);
if ($t581) { break 1; }
$t582 = (($l12 & 255) === 1);
if ($t582) { break 2; }
} while (false);
$t583 = F55::run($l21, $l23);
__storeF64($l3, $t583);
break 4;
} while (false);
$t584 = F54::run($l23, $l24);
$t585 = F55::run($l21, $t584);
__storeF64($l3, $t585);
break 3;
} while (false);
$l8 = 0;
$l14 = __sub64($l34, $l13);
$l35 = (__ltu64($l34, $l14)) ? 0 : $l14;
$l10 = ($l13 & 0xFFFFFFFF);
$l4 = ($l10 << (3 & 31)) & 0xFFFFFFFF;
$l15 = ($l20 + $l4) & 0xFFFFFFFF;
$l3 = $l15;
$l12 = ($l18 + $l4) & 0xFFFFFFFF;
$l4 = $l12;
$l11 = (($l10 << (6 & 31)) & 0xFFFFFFFF) | 48;
$l10 = $l11;
$l14 = 0;
$t586 = __loadF64($l16 + 2704);
$l21 = $t586 * (__u64tof($l50));
$l23 = $l21;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t587 = ($l27 === $l8);
if ($t587) { break 2; }
$t588 = ($l35 === $l8);
if ($t588) { break 8; }
$l8 = __add64($l8, 1);
$t589 = __loadF64($l4);
$l21 = $l21 + $t589;
$t590 = __loadF64($l3);
$l23 = $l23 + $t590;
$t591 = __loadI32($l16 + 1944);
$t592 = __loadI328U((($t591 + $l10) & 0xFFFFFFFF));
$l14 = __add64($l14, (((int)(($t592 !== 1)))));
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l10 = ($l10 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t593 = ($l14 === 0);
if ($t593) { break 2; }
$t594 = __loadF64($l6 + 1200);
$l21 = $t594 - $l21;
$l25 = __u64tof($l14);
$l24 = __fdiv(((($l21 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l21))[1]) & 9223372036854775807))) ? (0.0) : $l21) : (0.0)), $l25);
$t595 = __loadF64($l6 + 1192);
$l21 = $t595 - $l23;
$l23 = __fdiv(((($l21 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l21))[1]) & 9223372036854775807))) ? (0.0) : $l21) : (0.0)), $l25);
$l8 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t596 = ($l8 === 0);
if ($t596) { break 3; }
$t597 = __loadI64($l49);
$t598 = !__ltu64($l13, $t597);
if ($t598) { break 8; }
do {
$t599 = __loadI32($l16 + 1944);
$t600 = __loadI328U((($t599 + $l11) & 0xFFFFFFFF));
$t601 = ($t600 === 1);
if ($t601) { break 1; }
$t602 = __loadF64($l15);
$l21 = $l23 + $t602;
__storeF64($l15, $l21);
$t603 = __loadF64($l12);
$t604 = F55::run($l21, $l24 + $t603);
__storeF64($l12, $t604);
} while (false);
$l8 = __add64($l8, -1);
$l13 = __add64($l13, 1);
$l11 = ($l11 + 64) & 0xFFFFFFFF;
$l15 = ($l15 + 8) & 0xFFFFFFFF;
$l12 = ($l12 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l3 = ($l18 + $l10) & 0xFFFFFFFF;
$t605 = __loadF64($l3);
$t606 = __loadF64($l6 + 1200);
$t607 = F55::run($l21, $l23);
$t608 = F54::run($t606, $t607);
$t609 = F55::run($t605, $t608);
__storeF64($l3, $t609);
} while (false);
$l8 = __add64($l33, $l27);
$t610 = __ltu64($l8, $l33);
if ($t610) { break 6; }
$l33 = $l8;
} while (false);
$l3 = ($l45 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(1626380424, 1451);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1626380424, 1568);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1626380424, 1628);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1626380424, 1672);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$l15 = $l15 & 30;
$t611 = ($l15 === 4);
if ($t611) { break 1; }
$t612 = ($l15 !== 6);
if ($t612) { break 2; }
$t613 = __loadI64((($l16 + 1952) & 0xFFFFFFFF));
$t614 = ($t613 !== 0);
if ($t614) { break 2; }
} while (false);
__storeI3216($l6 + 1190, 1);
$l21 = 0.0;
$l13 = 0;
$l23 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ((($l6 + 1190) & 0xFFFFFFFF) + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t615 = ($l13 === 2);
if ($t615) { break 2; }
$t616 = __loadI328U($l15);
F144::run(($l6 + 1824) & 0xFFFFFFFF, $l1, $l2, $l3, $t616);
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
$t617 = __loadI328U($l6 + 1824);
$t618 = ($t617 !== 1);
if ($t618) { continue 1; }
break;
}
$t619 = __loadF64($l6 + 1832);
$t620 = F55::run($l23, $t619);
$l23 = $t620;
$t621 = __loadF64($l6 + 1840);
$t622 = F55::run($l21, $t621);
$l21 = $t622;
continue 2;
} while (false);
break;
}
$l11 = ($l4 + 1) & 0xFFFFFFFF;
$l15 = ($l8 & 0xFFFFFFFF);
$t623 = __loadI32($l10 + 4);
$l3 = $t623;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t624 = ($l3 === 4294967295);
if ($t624) { break 1; }
$l8 = $l3;
$t625 = !__ltu64($l8, $l7);
if ($t625) { break 2; }
do {
do {
$l4 = ($l9 + (__mul32($l3, 28))) & 0xFFFFFFFF;
$t626 = __loadI328U($l4 + 26);
$t627 = ($t626 + 4294967295) & 0xFFFFFFFF;
if ($t627 === 0) { break 2; } elseif ($t627 === 1) { break 1; } else { break 7; }
} while (false);
F1225::run(($l6 + 120) & 0xFFFFFFFF, $l12, $l3);
$t628 = __loadI64($l6 + 136);
$l13 = $t628;
__storeI64($l6 + 496, $l13);
$t629 = __loadI64($l6 + 128);
__storeI64($l6 + 488, $t629);
$t630 = __loadI64($l6 + 120);
__storeI64($l6 + 480, $t630);
$t631 = F1440::run(($l6 + 480) & 0xFFFFFFFF);
$l10 = $t631;
do {
$t632 = ($l13 < 1);
if ($t632) { break 1; }
F61::run(($l6 + 480) & 0xFFFFFFFF);
} while (false);
$t633 = $l10 & 1;
if ($t633) { break 6; }
F153::run(($l6 + 1824) & 0xFFFFFFFF, $l1, $l2, $l3, $l11);
$t634 = __loadF64($l6 + 1824);
$t635 = F55::run($l23, $t634);
$l23 = $t635;
break 5;
} while (false);
F189::run(($l6 + 96) & 0xFFFFFFFF, $l12, $l3);
$t636 = __loadI64($l6 + 112);
$l13 = $t636;
__storeI64($l6 + 472, $l13);
$t637 = __loadI64($l6 + 104);
__storeI64($l6 + 464, $t637);
$t638 = __loadI64($l6 + 96);
__storeI64($l6 + 456, $t638);
$t639 = F980::run(($l6 + 456) & 0xFFFFFFFF);
$l10 = $t639;
do {
$t640 = ($l13 < 1);
if ($t640) { break 1; }
F61::run(($l6 + 456) & 0xFFFFFFFF);
} while (false);
$t641 = $l10 & 1;
if ($t641) { break 5; }
$l10 = 0;
do {
$t642 = !__ltu64($l8, $l17);
if ($t642) { break 1; }
$t643 = __loadI32($l1 + 1336);
$t644 = __loadI32((($t643 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t644;
} while (false);
$t645 = ($l10 >= $l15);
if ($t645) { break 3; }
$l10 = ($l19 + (__mul32($l10, 2936))) & 0xFFFFFFFF;
$t646 = __loadI328U($l10 + 2851);
$t647 = ($t646 === 20);
if ($t647) { break 5; }
$t648 = __loadI328U($l10 + 2852);
$t649 = (($t648 & 6) === 2);
if ($t649) { break 5; }
F153::run(($l6 + 1824) & 0xFFFFFFFF, $l1, $l2, $l3, $l11);
$t650 = __loadF64($l6 + 1824);
$t651 = F55::run($l23, $t650);
$l23 = $t651;
break 4;
} while (false);
do {
$t652 = $l5 & 1;
if ($t652) { break 1; }
$t653 = __loadI328U((($l16 + 1336) & 0xFFFFFFFF));
$t654 = $t653;
if ($t654) { break 1; }
$t655 = __loadF64($l16 + 2752);
$t656 = (((int)(($t655 > (0.001)))) === 0);
if ($t656) { break 1; }
$t657 = __loadI328U($l16 + 1360);
$t658 = ($t657 !== 1);
if ($t658) { break 1; }
$t659 = __loadF64($l16 + 1344);
$t660 = F198::run($l16, $t659, ($l6 + 1456) & 0xFFFFFFFF, ($l6 + 1424) & 0xFFFFFFFF);
$l21 = $t660;
$l23 = $l21;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
__storeF64($l0 + 8, $l22 + ($l26 + $l21));
__storeF64($l0, $l22 + ($l26 + $l23));
break 10;
} while (false);
F41::run(1626380424, 1843);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1626380424, 1940);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 4294967295;
$t661 = __loadF64($l6 + 1832);
$t662 = F55::run($l21, $t661);
$l21 = $t662;
$t663 = !__ltu64($l8, $l7);
if ($t663) { continue 2; }
} while (false);
$t664 = __loadI32($l4 + 8);
$l3 = $t664;
continue 1;
}
} while (false);
F1441::run(($l6 + 1144) & 0xFFFFFFFF, $l1, $l2, $l3, 1);
__copy($__bloodpdfEngineM, ($l6 + 1104) & 0xFFFFFFFF, ($l6 + 1144) & 0xFFFFFFFF, 40);
do {
$t665 = __loadF64($l6 + 1152);
$l28 = $t665;
$t666 = ($l28 != (0.0));
if ($t666) { break 1; }
__storeI328($l6 + 1136, 1);
} while (false);
$l47 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = ($l10 + 4) & 0xFFFFFFFF;
$l10 = (int)(($l28 > (0.0)));
$t667 = __loadI328U($l16 + 2871);
$l48 = 44 >> ($t667 & 31);
$l11 = ($l8 & 0xFFFFFFFF);
$l51 = ($l16 + 1856) & 0xFFFFFFFF;
$l29 = 0.0;
$l40 = 0.0;
$l38 = 0.0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l45 = $l10;
$t668 = __loadI328U($l6 + 1136);
$l49 = $t668;
$l18 = $l49;
$t669 = __loadF64($l6 + 1128);
$l39 = $t669;
$l32 = $l39;
$l30 = $l29;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t670 = __loadI32($l4);
$l4 = $t670;
$t671 = ($l4 === 4294967295);
if ($t671) { break 4; }
$l8 = $l4;
$t672 = !__ltu64($l8, $l7);
if ($t672) { break 6; }
do {
do {
$l15 = ($l9 + (__mul32($l4, 28))) & 0xFFFFFFFF;
$t673 = __loadI328U($l15 + 26);
$t674 = ($t673 + 4294967295) & 0xFFFFFFFF;
if ($t674 === 0) { break 2; } elseif ($t674 === 1) { break 1; } else { break 4; }
} while (false);
F1225::run(($l6 + 192) & 0xFFFFFFFF, $l12, $l4);
$t675 = __loadI64($l6 + 208);
$l8 = $t675;
__storeI64($l6 + 1096, $l8);
$t676 = __loadI64($l6 + 200);
$l13 = $t676;
__storeI64($l6 + 1088, $l13);
$t677 = __loadI32($l6 + 196);
__storeI32($l6 + 1084, $t677);
$t678 = __loadI32($l6 + 192);
$l10 = $t678;
__storeI32($l6 + 1080, $l10);
do {
do {
do {
do {
do {
$l4 = $l48 & 1;
$t679 = $l4;
if ($t679) { break 1; }
do {
$t680 = F1440::run(($l6 + 1080) & 0xFFFFFFFF);
$t681 = (($t680 & 1) === 0);
if ($t681) { break 1; }
do {
$t682 = ($l8 < 1);
if ($t682) { break 1; }
F61::run(($l6 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t683 = (($l45 & ((int)(($l30 == (0.0))))) !== 1);
if ($t683) { break 1; }
$t684 = __loadI32($l16 + 1848);
$t685 = __loadI64($l51);
$t686 = __loadI3216U($l16 + 2828);
$t687 = __loadI328U($l16 + 2865);
$t688 = F158::run($l2, $t684, $t685, $t686, $t687, 100.0);
$l4 = $t688;
__storeI64($l6 + 448, 0);
__storeI64($l6 + 440, 1);
__storeI32($l6 + 436, 0);
__storeI32($l6 + 432, 306681);
$t689 = __loadF64($l16 + 2632);
$t690 = __loadF64($l16 + 2648);
$t691 = __loadI328U($l16 + 2916);
$t692 = F160::run($l2, $l4, ($l6 + 432) & 0xFFFFFFFF, $t689, $t690, $t691);
$t693 = __loadF64($l16 + 2656);
$l30 = $t692 + $t693;
} while (false);
$l4 = ($l15 + 8) & 0xFFFFFFFF;
$l32 = 0.0;
$l18 = 0;
continue 8;
} while (false);
__storeI328($l6 + 1136, $l18);
__storeF64($l6 + 1128, $l32);
$t694 = (($l45 & 1) === 0);
if ($t694) { break 3; }
$l29 = $l30;
break 2;
} while (false);
__storeI328($l6 + 1136, $l49);
__storeF64($l6 + 1128, $l39);
} while (false);
$t695 = __loadI64($l6 + 1096);
$l8 = $t695;
__storeI64($l6 + 880, $l8);
$t696 = __loadI64($l6 + 1088);
__storeI64($l6 + 872, $t696);
$t697 = __loadI64($l6 + 1080);
__storeI64($l6 + 864, $t697);
do {
do {
$t698 = ($l8 > 0);
if ($t698) { break 1; }
$t699 = ($l8 !== -5764607523034234880);
if ($t699) { break 2; }
} while (false);
F179::run(($l6 + 864) & 0xFFFFFFFF);
} while (false);
$t700 = __loadI64($l6 + 880);
__storeI64($l6 + 1072, $t700);
$t701 = __loadI64($l6 + 872);
__storeI64($l6 + 1064, $t701);
$t702 = __loadI64($l6 + 864);
__storeI64($l6 + 1056, $t702);
$t703 = ($l4 === 0);
if ($t703) { break 2; }
$t704 = __loadI64($l6 + 880);
$l8 = $t704;
__storeI64($l6 + 856, $l8);
$t705 = __loadI64($l6 + 872);
__storeI64($l6 + 848, $t705);
$t706 = __loadI64($l6 + 864);
__storeI64($l6 + 840, $t706);
do {
do {
$t707 = ($l8 > 0);
if ($t707) { break 1; }
$t708 = ($l8 !== -5764607523034234880);
if ($t708) { break 2; }
} while (false);
F179::run(($l6 + 840) & 0xFFFFFFFF);
} while (false);
$t709 = __loadI64($l6 + 856);
__storeI64($l6 + 1048, $t709);
$t710 = __loadI64($l6 + 848);
__storeI64($l6 + 1040, $t710);
$t711 = __loadI64($l6 + 840);
__storeI64($l6 + 1032, $t711);
$l4 = 0;
break 3;
} while (false);
$l4 = (int)(($l8 < -6917529027641081856));
$l13 = ($l4) ? ((__shru64($l8, 56)) & 31) : $l13;
$t712 = F1442::run(($l6 + 1080) & 0xFFFFFFFF);
$l8 = $t712;
$t713 = __ltu64($l13, $l8);
if ($t713) { break 10; }
F1443::run(($l6 + 168) & 0xFFFFFFFF, ((($l4) ? (($l6 + 1080) & 0xFFFFFFFF) : $l10) + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l13, $l8), 2863797501);
$t714 = __loadI64($l6 + 168);
$l8 = $t714;
__storeI64($l6 + 864, $l8);
$t715 = __loadI64($l6 + 184);
$l13 = $t715;
__storeI64($l6 + 880, $l13);
$t716 = __loadI64($l6 + 176);
$l14 = $t716;
__storeI64($l6 + 872, $l14);
__storeI64($l6 + 1056, $l8);
__storeI64($l6 + 1064, $l14);
__storeI64($l6 + 1072, $l13);
$l29 = $l30;
} while (false);
$t717 = __loadI64($l6 + 1072);
$l13 = $t717;
$t718 = __loadI64($l6 + 1064);
$l14 = $t718;
$t719 = __loadI32($l6 + 1056);
$l4 = $t719;
$t720 = F1444::run(($l6 + 1056) & 0xFFFFFFFF, 0);
$l8 = $t720;
$l10 = (int)(($l13 < -6917529027641081856));
$t721 = __ltu64((($l10) ? ((__shru64($l13, 56)) & 31) : $l14), $l8);
if ($t721) { break 10; }
$l4 = ($l10) ? (($l6 + 1056) & 0xFFFFFFFF) : $l4;
do {
do {
$t722 = __ltu64(15, $l8);
if ($t722) { break 1; }
do {
do {
$t723 = __ltu64($l8, 8);
if ($t723) { break 1; }
$t724 = __loadI64($l4);
$l14 = $t724;
$l13 = 0;
$t725 = ($l8 === 8);
if ($t725) { break 2; }
$t726 = __loadI64((((($l4 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l13 = __shru64($t726, (__sub64(128, ($l8 << (3 & 63)))));
break 2;
} while (false);
do {
$t727 = __ltu64($l8, 4);
if ($t727) { break 1; }
$l13 = __add64($l8, -4);
$t728 = __loadI6432U((($l4 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t729 = __loadI6432U($l4);
$l14 = ($t728 << (($l13 << (3 & 63)) & 63)) | $t729;
$l13 = 0;
break 2;
} while (false);
do {
$t730 = __ltu64($l8, 2);
if ($t730) { break 1; }
$t731 = __loadI6416U($l4);
$l14 = $t731;
$l13 = 0;
$t732 = ($l8 === 2);
if ($t732) { break 2; }
$t733 = __loadI648U($l4 + 2);
$l14 = ($t733 << (16 & 63)) | $l14;
break 2;
} while (false);
$l13 = 0;
do {
$t734 = (((int)(($l8 === 0))) === 0);
if ($t734) { break 1; }
$l14 = 0;
break 2;
} while (false);
$t735 = __loadI648U($l4);
$l14 = $t735;
} while (false);
$l8 = ($l8 << (56 & 63)) | (PHP_INT_MIN);
$l4 = ((__shru64($l14, 32)) & 0xFFFFFFFF);
$l10 = ($l14 & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t736 = __ltu64(23, $l8);
if ($t736) { break 1; }
$t737 = __loadI64($l4 + 8);
$l13 = $t737;
$t738 = __loadI64($l4);
$l14 = $t738;
$l27 = 0;
do {
$t739 = ($l8 === 16);
if ($t739) { break 1; }
$t740 = __loadI64((((($l4 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l27 = __shru64($t740, (__sub64(192, ($l8 << (3 & 63)))));
} while (false);
$l8 = (($l8 << (56 & 63)) | $l27) | (PHP_INT_MIN);
$l4 = ((__shru64($l14, 32)) & 0xFFFFFFFF);
$l10 = ($l14 & 0xFFFFFFFF);
break 2;
} while (false);
F1216::run(($l6 + 144) & 0xFFFFFFFF, $l4, $l8, 1774442475);
$t741 = __loadI64($l6 + 160);
$l8 = $t741;
$t742 = __loadI64($l6 + 152);
$l13 = $t742;
$t743 = __loadI32($l6 + 148);
$l4 = $t743;
$t744 = __loadI32($l6 + 144);
$l10 = $t744;
} while (false);
__storeI32($l6 + 840, $l10);
__storeI32($l6 + 844, $l4);
__storeI64($l6 + 848, $l13);
__storeI64($l6 + 1040, $l13);
__storeI64($l6 + 856, $l8);
$t745 = __loadI64($l6 + 840);
__storeI64($l6 + 1032, $t745);
__storeI64($l6 + 1048, $l8);
$t746 = __loadI64($l6 + 1072);
$t747 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l13;
$l8 = $t746;
$t748 = __loadI64($l6 + 1064);
$l4 = (int)(__ltu64($t747, ((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t748)));
} while (false);
F152::run(($l6 + 992) & 0xFFFFFFFF, $l2, ($l6 + 1032) & 0xFFFFFFFF, $l16);
do {
$t749 = __loadI64($l6 + 1048);
$t750 = ($t749 < 1);
if ($t750) { break 1; }
F61::run(($l6 + 1032) & 0xFFFFFFFF);
} while (false);
$t751 = __loadI64($l6 + 1072);
$l8 = $t751;
$l10 = (int)(($l8 < -6917529027641081856));
$l13 = (__shru64($l8, 56)) & 31;
$t752 = __loadI64($l6 + 1064);
$l14 = $t752;
do {
$t753 = ($l8 < 1);
if ($t753) { break 1; }
F61::run(($l6 + 1056) & 0xFFFFFFFF);
} while (false);
$l13 = ($l10) ? $l13 : $l14;
$t754 = __loadI64($l6 + 1096);
$l8 = $t754;
$t755 = __loadI64($l6 + 1088);
$l14 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t755;
do {
$t756 = ($l8 < 1);
if ($t756) { break 1; }
F61::run(($l6 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t757 = !__ltu64($l13, $l14);
if ($t757) { break 1; }
__storeI328($l6 + 1024, 0);
__storeI64($l6 + 1008, 0);
} while (false);
do {
$t758 = ($l4 === 0);
if ($t758) { break 1; }
__storeI328($l6 + 1024, 0);
__storeI64($l6 + 1016, 0);
} while (false);
do {
do {
$t759 = __loadF64($l6 + 1000);
$l30 = $t759;
$t760 = ($l30 > (0.0));
if ($t760) { break 1; }
$t761 = __loadF64($l6 + 992);
$t762 = ($t761 > (0.0));
if ($t762) { break 1; }
$l32 = $l29;
$l10 = $l45;
break 2;
} while (false);
$l32 = 0.0;
$l10 = 1;
$l28 = (($l45 & 1) ? ((($l29 > (0.0))) ? ($l29 + $l28) : $l28) : $l28) + $l30;
F1237::run(($l6 + 1104) & 0xFFFFFFFF, ($l6 + 992) & 0xFFFFFFFF);
} while (false);
do {
$t763 = (($l4 & $l10) === 1);
if ($t763) { break 1; }
$l29 = $l32;
break 5;
} while (false);
$t764 = __loadI32($l16 + 1848);
$t765 = __loadI64($l51);
$t766 = __loadI3216U($l16 + 2828);
$t767 = __loadI328U($l16 + 2865);
$t768 = F158::run($l2, $t764, $t765, $t766, $t767, 100.0);
$l4 = $t768;
__storeI64($l6 + 424, 0);
__storeI64($l6 + 416, 1);
__storeI32($l6 + 412, 0);
__storeI32($l6 + 408, 306681);
$t769 = __loadF64($l16 + 2632);
$t770 = __loadF64($l16 + 2648);
$t771 = __loadI328U($l16 + 2916);
$t772 = F160::run($l2, $l4, ($l6 + 408) & 0xFFFFFFFF, $t769, $t770, $t771);
$t773 = __loadF64($l16 + 2656);
$l29 = $t772 + $t773;
$l10 = 1;
break 4;
} while (false);
$l10 = 0;
do {
$t774 = !__ltu64($l8, $l17);
if ($t774) { break 1; }
$t775 = __loadI32($l1 + 1336);
$t776 = __loadI32((($t775 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t776;
} while (false);
$t777 = ($l10 >= $l11);
if ($t777) { break 9; }
do {
do {
$l10 = ($l19 + (__mul32($l10, 2936))) & 0xFFFFFFFF;
$t778 = __loadI328U($l10 + 2851);
$l20 = $t778;
$t779 = ($l20 === 20);
if ($t779) { break 1; }
$t780 = __loadI328U($l10 + 2852);
$t781 = (($t780 & 6) !== 2);
if ($t781) { break 2; }
} while (false);
$l4 = ($l15 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
__storeI328($l6 + 1136, $l18);
__storeF64($l6 + 1128, $l32);
F189::run(($l6 + 216) & 0xFFFFFFFF, $l12, $l4);
$t782 = __loadI64($l6 + 232);
$l8 = $t782;
__storeI64($l6 + 984, $l8);
$t783 = __loadI64($l6 + 224);
$l13 = $t783;
__storeI64($l6 + 976, $l13);
$t784 = __loadI32($l6 + 220);
__storeI32($l6 + 972, $t784);
$t785 = __loadI32($l6 + 216);
$l10 = $t785;
__storeI32($l6 + 968, $l10);
do {
$l18 = (int)(($l8 < -6917529027641081856));
$t786 = ((($l18) ? ((__shru64($l8, 56)) & 31) : $l13) !== 2);
if ($t786) { break 1; }
$t787 = __loadI3216U((($l18) ? (($l6 + 968) & 0xFFFFFFFF) : $l10));
$t788 = ($t787 !== 29282);
if ($t788) { break 1; }
do {
$t789 = ($l8 < 1);
if ($t789) { break 1; }
F61::run(($l6 + 968) & 0xFFFFFFFF);
} while (false);
$l10 = 0;
$t790 = F55::run($l40, $l28);
$l40 = $t790;
__storeI328($l6 + 1136, 0);
__storeI64($l6 + 1128, 0);
$l29 = 0.0;
$l28 = 0.0;
break 3;
} while (false);
do {
do {
do {
$t791 = F982::run($l20);
$t792 = (($t791 & 1) === 0);
if ($t792) { break 1; }
$t793 = ($l8 < 1);
if ($t793) { break 2; }
F61::run(($l6 + 968) & 0xFFFFFFFF);
break 2;
} while (false);
$t794 = F981::run(($l6 + 968) & 0xFFFFFFFF, 0);
$l10 = $t794;
do {
$t795 = ($l8 < 1);
if ($t795) { break 1; }
F61::run(($l6 + 968) & 0xFFFFFFFF);
} while (false);
$t796 = (($l10 & 1) === 0);
if ($t796) { break 2; }
} while (false);
F153::run(($l6 + 928) & 0xFFFFFFFF, $l1, $l2, $l4, $l47);
$l29 = 0.0;
$l10 = 1;
F1237::run(($l6 + 1104) & 0xFFFFFFFF, ($l6 + 928) & 0xFFFFFFFF);
$t797 = __loadF64($l6 + 936);
$l28 = (($l45 & 1) ? ((($l30 > (0.0))) ? ($l30 + $l28) : $l28) : $l28) + $t797;
break 3;
} while (false);
$l10 = 0;
$t798 = F55::run($l40, $l28);
$l28 = $t798;
__storeI328($l6 + 1136, 0);
__storeI64($l6 + 1128, 0);
F153::run(($l6 + 1824) & 0xFFFFFFFF, $l1, $l2, $l4, $l47);
$t799 = __loadF64($l6 + 1824);
$t800 = F55::run($l38, $t799);
$l38 = $t800;
$l29 = 0.0;
$t801 = __loadF64($l6 + 1832);
$t802 = F55::run($l28, $t801);
$l40 = $t802;
$l28 = 0.0;
break 2;
} while (false);
__storeI328($l6 + 1136, $l18);
__storeF64($l6 + 1128, $l32);
$l29 = $l30;
$l10 = $l45;
} while (false);
$l4 = ($l15 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
__storeI328($l6 + 1136, $l18);
__storeF64($l6 + 1128, $l32);
F1441::run(($l6 + 888) & 0xFFFFFFFF, $l1, $l2, $l3, 0);
do {
do {
$t803 = __loadF64($l6 + 896);
$l32 = $t803;
$t804 = ($l32 > (0.0));
if ($t804) { break 1; }
$t805 = __loadF64($l6 + 888);
$t806 = (((int)(($t805 > (0.0)))) === 0);
if ($t806) { break 2; }
} while (false);
$l28 = (($l45 & 1) ? ((($l30 > (0.0))) ? ($l30 + $l28) : $l28) : $l28) + $l32;
F1237::run(($l6 + 1104) & 0xFFFFFFFF, ($l6 + 888) & 0xFFFFFFFF);
} while (false);
$t807 = __loadF64($l6 + 1104);
$t808 = F55::run($l38, $t807);
$l30 = $t808;
$t809 = F55::run($l40, $l28);
$l28 = $t809;
do {
$t810 = $l5 & 1;
if ($t810) { break 1; }
do {
$t811 = __loadI328U((($l16 + 1336) & 0xFFFFFFFF));
$t812 = $t811;
if ($t812) { break 1; }
$t813 = __loadF64($l16 + 2752);
$t814 = (((int)(($t813 > (0.001)))) === 0);
if ($t814) { break 1; }
$t815 = __loadI328U($l16 + 1360);
$t816 = ($t815 !== 1);
if ($t816) { break 1; }
$t817 = __loadF64($l16 + 1344);
$t818 = F198::run($l16, $t817, ($l6 + 1456) & 0xFFFFFFFF, ($l6 + 1424) & 0xFFFFFFFF);
$l32 = $t818;
$t819 = F55::run($l30, $l32);
$l30 = $t819;
$t820 = F55::run($l28, $l32);
$l28 = $t820;
} while (false);
do {
$t821 = __loadI328U($l16 + 1384);
$t822 = ($t821 !== 1);
if ($t822) { break 1; }
$t823 = __loadI328U((($l16 + 2853) & 0xFFFFFFFF));
$t824 = __loadF64($l16 + 1368);
$t825 = F151::run($t823, $t824, $l23, $l21, $l25, $l24);
$l32 = $t825;
$t826 = F55::run($l30, $l32);
$l30 = $t826;
$t827 = F55::run($l28, $l32);
$l28 = $t827;
} while (false);
$t828 = __loadI328U($l16 + 1408);
$t829 = ($t828 !== 1);
if ($t829) { break 1; }
$t830 = __loadI328U((($l16 + 2853) & 0xFFFFFFFF));
$t831 = __loadF64($l16 + 1392);
$t832 = F151::run($t830, $t831, $l23, $l21, $l25, $l24);
$l21 = $t832;
$t833 = F54::run($l30, $l21);
$l30 = $t833;
$t834 = F54::run($l28, $l21);
$l28 = $t834;
} while (false);
$l21 = $l22 + ($l26 + $l30);
do {
$t835 = __loadI328U($l16 + 2851);
$t836 = ($t835 !== 2);
if ($t836) { break 1; }
__storeF64($l6 + 1104, $l21);
__storeF64($l6 + 1112, $l22 + ($l26 + $l28));
__copy($__bloodpdfEngineM, $l0, ($l6 + 1104) & 0xFFFFFFFF, 40);
break 9;
} while (false);
__storeI64($l0 + 16, 0);
__storeF64($l0, $l21);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
__storeF64($l0 + 8, $l22 + ($l26 + $l28));
break 8;
} while (false);
F41::run(1626380424, 2109);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1431898750, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(887221237, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1626380424, 2320);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t837 = ($l8 < 1);
if ($t837) { break 1; }
F61::run(($l6 + 1368) & 0xFFFFFFFF);
} while (false);
do {
$t838 = ($l5 === 0);
if ($t838) { break 1; }
__storeI64($l6 + 1360, 0);
__storeI64($l6 + 1352, 5);
__storeI32($l6 + 1348, 0);
__storeI32($l6 + 1344, 264908);
break 2;
} while (false);
__storeI64($l6 + 1360, 0);
__storeI64($l6 + 1352, 6);
__storeI32($l6 + 1348, 0);
__storeI32($l6 + 1344, 267146);
} while (false);
__storeI64($l6 + 736, 0);
__storeI64($l6 + 728, 5);
__storeI32($l6 + 724, 0);
__storeI32($l6 + 720, 270031);
F157::run(($l6 + 344) & 0xFFFFFFFF, $l12, $l3, ($l6 + 720) & 0xFFFFFFFF);
$t839 = __loadI328U($l6 + 344);
$l1 = ($t839) ? (($l6 + 352) & 0xFFFFFFFF) : (($l6 + 1344) & 0xFFFFFFFF);
$t840 = __loadI64($l1);
__storeI64($l6 + 1320, $t840);
$t841 = __loadI64($l1 + 8);
__storeI64($l6 + 1328, $t841);
$t842 = __loadI64($l1 + 16);
__storeI64($l6 + 1336, $t842);
$t843 = __loadF64($l16 + 2648);
$t844 = __loadI328U($l16 + 2916);
$t845 = F160::run($l2, $l4, ($l6 + 1320) & 0xFFFFFFFF, $l23, $t843, $t844);
$l21 = $t845;
do {
$t846 = __loadI64($l6 + 1336);
$t847 = ($t846 < 1);
if ($t847) { break 1; }
F61::run(($l6 + 1320) & 0xFFFFFFFF);
} while (false);
$l21 = $l21 + (16.0);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
$l21 = $l22 + ($l26 + $l21);
__storeF64($l0 + 8, $l21);
__storeF64($l0, $l21);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 2224) & 0xFFFFFFFF;
}
}
