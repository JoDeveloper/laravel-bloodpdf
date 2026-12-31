<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1556 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l3 = ($__bloodpdfEngineG0 - 2560) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F59::run(($l3 + 880) & 0xFFFFFFFF, $l0);
$t0 = __loadI64($l3 + 896);
$l4 = $t0;
__storeI64($l3 + 2096, $l4);
$t1 = __loadI64($l3 + 888);
__storeI64($l3 + 2088, $t1);
$t2 = __loadI64($l3 + 880);
__storeI64($l3 + 2080, $t2);
F60::run(($l3 + 856) & 0xFFFFFFFF, ($l3 + 2080) & 0xFFFFFFFF);
$t3 = __loadI64($l3 + 872);
$l5 = $t3;
$t4 = __loadI64($l3 + 864);
$l6 = $t4;
$t5 = __loadI32($l3 + 860);
$l7 = $t5;
$t6 = __loadI32($l3 + 856);
$l0 = $t6;
do {
$t7 = ($l4 < 1);
if ($t7) { break 1; }
F61::run(($l3 + 2080) & 0xFFFFFFFF);
} while (false);
__storeI32($l3 + 2492, $l7);
__storeI32($l3 + 2488, $l0);
__storeI64($l3 + 2504, $l5);
__storeI64($l3 + 2496, $l6);
do {
do {
do {
do {
$l7 = (int)(($l5 < -6917529027641081856));
$l4 = ($l7) ? ((__shru64($l5, 56)) & 31) : $l6;
$t8 = ($l4 !== 12);
if ($t8) { break 1; }
$t9 = F20::run(($l7) ? (($l3 + 2488) & 0xFFFFFFFF) : $l0, 266094, 12);
$t10 = $t9;
if ($t10) { break 1; }
do {
$t11 = ($l5 < 1);
if ($t11) { break 1; }
F61::run(($l3 + 2488) & 0xFFFFFFFF);
} while (false);
$t12 = __loadI6432U($l1);
$t13 = __loadI648U((($l1 + 4) & 0xFFFFFFFF));
$l6 = $t12 | ($t13 << (32 & 63));
break 2;
} while (false);
__storeI64($l3 + 2072, 0);
__storeI64($l3 + 2064, 10);
__storeI32($l3 + 2060, 0);
__storeI32($l3 + 2056, 302358);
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
$t14 = F165::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 2056) & 0xFFFFFFFF);
$t15 = (($t14 & 1) === 0);
if ($t15) { break 1; }
__storeI64($l3 + 2048, 0);
__storeI64($l3 + 2040, 1);
__storeI32($l3 + 2036, 0);
__storeI32($l3 + 2032, 302356);
$t16 = F76::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 2032) & 0xFFFFFFFF);
$t17 = (($t16 & 1) === 0);
if ($t17) { break 1; }
do {
$t18 = ($l2 < 16);
if ($t18) { break 1; }
$l6 = 0;
$t19 = ($l5 < 1);
if ($t19) { break 23; }
F61::run(($l3 + 2488) & 0xFFFFFFFF);
break 23;
} while (false);
$l5 = __add64($l4, -1);
$t20 = __ltu64($l4, $l5);
if ($t20) { break 2; }
F78::run($l3, ($l3 + 2488) & 0xFFFFFFFF, 10, $l5);
$t21 = __loadI64($l3 + 16);
$l5 = $t21;
__storeI64($l3 + 2024, $l5);
$t22 = __loadI64($l3 + 8);
__storeI64($l3 + 2016, $t22);
$t23 = __loadI64($l3);
__storeI64($l3 + 2008, $t23);
do {
$t24 = __loadI64($l3 + 2504);
$t25 = ($t24 < 1);
if ($t25) { break 1; }
F61::run(($l3 + 2488) & 0xFFFFFFFF);
} while (false);
$t26 = F1558::run(($l3 + 2008) & 0xFFFFFFFF, $l1, ($l2 + 1) & 0xFFFFFFFF);
$l6 = $t26;
$t27 = ($l5 < 1);
if ($t27) { break 22; }
F61::run(($l3 + 2008) & 0xFFFFFFFF);
break 22;
} while (false);
__storeI64($l3 + 2000, 0);
__storeI64($l3 + 1992, 11);
__storeI32($l3 + 1988, 0);
__storeI32($l3 + 1984, 302596);
do {
$t28 = F165::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1984) & 0xFFFFFFFF);
$t29 = (($t28 & 1) === 0);
if ($t29) { break 1; }
__storeI64($l3 + 1976, 0);
__storeI64($l3 + 1968, 1);
__storeI32($l3 + 1964, 0);
__storeI32($l3 + 1960, 302356);
$t30 = F76::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1960) & 0xFFFFFFFF);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 1; }
do {
$t32 = ($l2 < 16);
if ($t32) { break 1; }
$l6 = 0;
$t33 = ($l5 < 1);
if ($t33) { break 23; }
F61::run(($l3 + 2488) & 0xFFFFFFFF);
break 23;
} while (false);
$l5 = __add64($l4, -1);
$t34 = __ltu64($l4, $l5);
if ($t34) { break 3; }
F78::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 2488) & 0xFFFFFFFF, 11, $l5);
$t35 = __loadI64($l3 + 40);
$l5 = $t35;
__storeI64($l3 + 1952, $l5);
$t36 = __loadI64($l3 + 32);
__storeI64($l3 + 1944, $t36);
$t37 = __loadI64($l3 + 24);
__storeI64($l3 + 1936, $t37);
do {
$t38 = __loadI64($l3 + 2504);
$t39 = ($t38 < 1);
if ($t39) { break 1; }
F61::run(($l3 + 2488) & 0xFFFFFFFF);
} while (false);
F687::run(($l3 + 2536) & 0xFFFFFFFF, ($l3 + 1936) & 0xFFFFFFFF, 44);
do {
$t40 = ($l5 < 1);
if ($t40) { break 1; }
F61::run(($l3 + 1936) & 0xFFFFFFFF);
} while (false);
$t41 = __loadI64($l3 + 2552);
$l5 = $t41;
$t42 = __loadI32($l3 + 2536);
$l0 = $t42;
do {
$t43 = __loadI64($l3 + 2544);
$l6 = $t43;
$t44 = ($l6 === 2);
if ($t44) { break 1; }
F69::run($l0, $l6, $l5);
break 21;
} while (false);
do {
$l7 = ($l2 + 1) & 0xFFFFFFFF;
$t45 = F1556::run($l0, $l1, $l7);
$l6 = $t45;
$t46 = (($l6 & 255) !== 1);
if ($t46) { break 1; }
$t47 = F1556::run(($l0 + 24) & 0xFFFFFFFF, $l1, $l7);
$l4 = $t47;
F69::run($l0, 2, $l5);
$l6 = ((($l4 & 255) === 1)) ? ($l6 & 1099511627521) : 0;
break 23;
} while (false);
F69::run($l0, 2, $l5);
break 20;
} while (false);
$l6 = 0;
do {
$t48 = ($l4 !== 0);
if ($t48) { break 1; }
$t49 = ($l5 < 1);
if ($t49) { break 22; }
F61::run(($l3 + 2488) & 0xFFFFFFFF);
break 22;
} while (false);
__storeI64($l3 + 1928, 0);
__storeI64($l3 + 1920, 1);
__storeI32($l3 + 1916, 0);
__storeI32($l3 + 1912, 302862);
do {
$t50 = F165::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1912) & 0xFFFFFFFF);
$t51 = (($t50 & 1) === 0);
if ($t51) { break 1; }
F78::run(($l3 + 48) & 0xFFFFFFFF, ($l3 + 2488) & 0xFFFFFFFF, 1, $l4);
$t52 = __loadI64($l3 + 64);
$l5 = $t52;
$t53 = __loadI64($l3 + 56);
$l6 = $t53;
$t54 = __loadI32($l3 + 52);
$l7 = $t54;
$t55 = __loadI32($l3 + 48);
$l0 = $t55;
do {
$t56 = __loadI64($l3 + 2504);
$t57 = ($t56 < 1);
if ($t57) { break 1; }
F61::run(($l3 + 2488) & 0xFFFFFFFF);
} while (false);
__storeI32($l3 + 2468, $l7);
__storeI32($l3 + 2464, $l0);
__storeI64($l3 + 2480, $l5);
__storeI64($l3 + 2472, $l6);
do {
do {
$l6 = __add64(((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l6), -3);
$t58 = __ltu64(5, $l6);
if ($t58) { break 1; }
do {
do {
do {
$t59 = ($l6 & 0xFFFFFFFF);
if ($t59 === 0) { break 1; } elseif ($t59 === 1) { break 2; } elseif ($t59 === 2) { break 4; } elseif ($t59 === 3) { break 3; } elseif ($t59 === 4) { break 4; } elseif ($t59 === 5) { break 5; } else { break 1; }
} while (false);
$l7 = (($l5 < -6917529027641081856)) ? (($l3 + 2464) & 0xFFFFFFFF) : $l0;
$t60 = __loadI328U($l7);
$t61 = F1591::run($t60);
$l6 = $t61;
$t62 = (($l6 & 255) === 1);
if ($t62) { break 23; }
$l6 = 0;
$t63 = ($l5 < 1);
if ($t63) { break 26; }
F61::run(($l3 + 2464) & 0xFFFFFFFF);
break 26;
} while (false);
$l7 = (($l5 < -6917529027641081856)) ? (($l3 + 2464) & 0xFFFFFFFF) : $l0;
$t64 = __loadI328U($l7);
$t65 = F1591::run($t64);
$l6 = $t65;
$t66 = (($l6 & 255) === 1);
if ($t66) { break 21; }
$l6 = 0;
$t67 = ($l5 < 1);
if ($t67) { break 25; }
F61::run(($l3 + 2464) & 0xFFFFFFFF);
break 25;
} while (false);
$l6 = 0;
$t68 = F1712::run(($l3 + 2464) & 0xFFFFFFFF, 0);
$l4 = $t68;
$t69 = (($l4 & 255) === 1);
if ($t69) { break 19; }
$t70 = ($l5 < 1);
if ($t70) { break 24; }
F61::run(($l3 + 2464) & 0xFFFFFFFF);
break 24;
} while (false);
$l6 = 0;
$t71 = ($l5 < 1);
if ($t71) { break 23; }
F61::run(($l3 + 2464) & 0xFFFFFFFF);
break 23;
} while (false);
$l6 = 0;
$t72 = F1712::run(($l3 + 2464) & 0xFFFFFFFF, 0);
$l4 = $t72;
$t73 = (($l4 & 255) === 1);
if ($t73) { break 16; }
$t74 = ($l5 < 1);
if ($t74) { break 22; }
F61::run(($l3 + 2464) & 0xFFFFFFFF);
break 22;
} while (false);
__storeI64($l3 + 1904, 0);
__storeI64($l3 + 1896, 4);
__storeI32($l3 + 1892, 0);
__storeI32($l3 + 1888, 302702);
do {
do {
$t75 = F165::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1888) & 0xFFFFFFFF);
$t76 = $t75 & 1;
if ($t76) { break 1; }
__storeI64($l3 + 1880, 0);
__storeI64($l3 + 1872, 5);
__storeI32($l3 + 1868, 0);
__storeI32($l3 + 1864, 302720);
$t77 = F165::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1864) & 0xFFFFFFFF);
$t78 = (($t77 & 1) === 0);
if ($t78) { break 2; }
} while (false);
__storeI64($l3 + 1856, 0);
__storeI64($l3 + 1848, 1);
__storeI32($l3 + 1844, 0);
__storeI32($l3 + 1840, 302356);
$t79 = F76::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1840) & 0xFFFFFFFF);
$t80 = (($t79 & 1) === 0);
if ($t80) { break 1; }
__storeI64($l3 + 1824, 1);
__storeI32($l3 + 1820, 0);
__storeI32($l3 + 1816, 302742);
$l6 = 0;
__storeI64($l3 + 1832, 0);
F1507::run(($l3 + 120) & 0xFFFFFFFF, ($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1816) & 0xFFFFFFFF);
do {
do {
$t81 = __loadI64($l3 + 120);
$t82 = ($t81 !== 0);
if ($t82) { break 1; }
$t83 = __loadI64($l3 + 128);
$l5 = __add64($t83, 1);
$t84 = (((int)(($l5 === 0))) === 0);
if ($t84) { break 2; }
F38::run(822750458, 301);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t85 = __loadI64($l3 + 2504);
$t86 = ($t85 < 1);
if ($t86) { break 23; }
F61::run(($l3 + 2488) & 0xFFFFFFFF);
break 23;
} while (false);
$t87 = __loadI64($l3 + 2504);
$l6 = $t87;
$t88 = __loadI64($l3 + 2496);
$l6 = (($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t88;
$l4 = __add64($l6, -1);
$t89 = __ltu64($l6, $l4);
if ($t89) { break 4; }
F78::run(($l3 + 96) & 0xFFFFFFFF, ($l3 + 2488) & 0xFFFFFFFF, $l5, $l4);
$t90 = __loadI64($l3 + 112);
$l4 = $t90;
__storeI64($l3 + 1808, $l4);
$t91 = __loadI64($l3 + 104);
__storeI64($l3 + 1800, $t91);
$t92 = __loadI64($l3 + 96);
__storeI64($l3 + 1792, $t92);
do {
$t93 = __loadI64($l3 + 2504);
$t94 = ($t93 < 1);
if ($t94) { break 1; }
F61::run(($l3 + 2488) & 0xFFFFFFFF);
} while (false);
F59::run(($l3 + 72) & 0xFFFFFFFF, ($l3 + 1792) & 0xFFFFFFFF);
$t95 = __loadI64($l3 + 88);
$l5 = $t95;
$t96 = __loadI64($l3 + 80);
$l6 = $t96;
$t97 = __loadI32($l3 + 76);
$l7 = $t97;
$t98 = __loadI32($l3 + 72);
$l0 = $t98;
do {
$t99 = ($l4 < 1);
if ($t99) { break 1; }
F61::run(($l3 + 1792) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 2456, $l5);
__storeI64($l3 + 2448, $l6);
__storeI32($l3 + 2444, $l7);
__storeI32($l3 + 2440, $l0);
__storeI64($l3 + 1784, 0);
__storeI64($l3 + 1776, 4);
__storeI32($l3 + 1772, 0);
__storeI32($l3 + 1768, 267818);
do {
$t100 = F165::run(($l3 + 2440) & 0xFFFFFFFF, ($l3 + 1768) & 0xFFFFFFFF);
$t101 = (($t100 & 1) === 0);
if ($t101) { break 1; }
$l7 = (int)(($l5 < -6917529027641081856));
$t102 = __ltu64((($l7) ? ((__shru64($l5, 56)) & 31) : $l6), 5);
if ($t102) { break 1; }
$t103 = __loadI648U((($l7) ? ((($l3 + 2440) & 0xFFFFFFFF) | 4) : (($l0 + 4) & 0xFFFFFFFF)));
$l5 = $t103;
$t104 = __ltu64(32, $l5);
if ($t104) { break 1; }
$t105 = (((((__shru64(4294981120, $l5)) & 0xFFFFFFFF)) & 1) === 0);
if ($t105) { break 1; }
$t106 = F1889::run(0, ($l3 + 2440) & 0xFFFFFFFF, $l1, $l2);
$l6 = $t106;
$t107 = __loadI64($l3 + 2456);
$t108 = ($t107 < 1);
if ($t108) { break 23; }
F61::run(($l3 + 2440) & 0xFFFFFFFF);
break 23;
} while (false);
F1412::run(($l3 + 2416) & 0xFFFFFFFF, ($l3 + 2440) & 0xFFFFFFFF);
do {
$t109 = __loadI64($l3 + 2456);
$t110 = ($t109 < 1);
if ($t110) { break 1; }
F61::run(($l3 + 2440) & 0xFFFFFFFF);
} while (false);
$t111 = __loadI32($l3 + 2416);
$l0 = $t111;
do {
$t112 = __loadI64($l3 + 2424);
$l5 = $t112;
$t113 = __ltu64(2, $l5);
if ($t113) { break 1; }
$t114 = __loadI64($l3 + 2432);
F69::run($l0, $l5, $t114);
break 21;
} while (false);
$t115 = F1047::run($l0);
$l6 = $t115;
$t116 = (($l6 & 255) === 1);
if ($t116) { break 15; }
$t117 = __loadI64($l3 + 2432);
F69::run($l0, $l5, $t117);
break 20;
} while (false);
__storeI64($l3 + 1760, 0);
__storeI64($l3 + 1752, 4);
__storeI32($l3 + 1748, 0);
__storeI32($l3 + 1744, 302586);
do {
do {
$t118 = F165::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1744) & 0xFFFFFFFF);
$t119 = $t118 & 1;
if ($t119) { break 1; }
__storeI64($l3 + 1736, 0);
__storeI64($l3 + 1728, 5);
__storeI32($l3 + 1724, 0);
__storeI32($l3 + 1720, 302714);
$t120 = F165::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1720) & 0xFFFFFFFF);
$t121 = (($t120 & 1) === 0);
if ($t121) { break 2; }
} while (false);
__storeI64($l3 + 1712, 0);
__storeI64($l3 + 1704, 1);
__storeI32($l3 + 1700, 0);
__storeI32($l3 + 1696, 302356);
$t122 = F76::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1696) & 0xFFFFFFFF);
$t123 = (($t122 & 1) === 0);
if ($t123) { break 1; }
__storeI64($l3 + 1680, 1);
__storeI32($l3 + 1676, 0);
__storeI32($l3 + 1672, 302742);
$l6 = 0;
__storeI64($l3 + 1688, 0);
F1507::run(($l3 + 224) & 0xFFFFFFFF, ($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1672) & 0xFFFFFFFF);
do {
do {
$t124 = __loadI64($l3 + 224);
$t125 = ($t124 !== 0);
if ($t125) { break 1; }
$t126 = __loadI64($l3 + 232);
$l5 = __add64($t126, 1);
$t127 = (((int)(($l5 === 0))) === 0);
if ($t127) { break 2; }
F38::run(822750458, 410);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t128 = __loadI64($l3 + 2504);
$t129 = ($t128 < 1);
if ($t129) { break 23; }
F61::run(($l3 + 2488) & 0xFFFFFFFF);
break 23;
} while (false);
$t130 = __loadI64($l3 + 2504);
$l6 = $t130;
$t131 = __loadI64($l3 + 2496);
$l6 = (($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t131;
$l4 = __add64($l6, -1);
$t132 = __ltu64($l6, $l4);
if ($t132) { break 5; }
F78::run(($l3 + 200) & 0xFFFFFFFF, ($l3 + 2488) & 0xFFFFFFFF, $l5, $l4);
$t133 = __loadI64($l3 + 216);
$l4 = $t133;
__storeI64($l3 + 1664, $l4);
$t134 = __loadI64($l3 + 208);
__storeI64($l3 + 1656, $t134);
$t135 = __loadI64($l3 + 200);
__storeI64($l3 + 1648, $t135);
do {
$t136 = __loadI64($l3 + 2504);
$t137 = ($t136 < 1);
if ($t137) { break 1; }
F61::run(($l3 + 2488) & 0xFFFFFFFF);
} while (false);
F59::run(($l3 + 176) & 0xFFFFFFFF, ($l3 + 1648) & 0xFFFFFFFF);
$t138 = __loadI64($l3 + 192);
$l5 = $t138;
$t139 = __loadI64($l3 + 184);
$l6 = $t139;
$t140 = __loadI32($l3 + 180);
$l7 = $t140;
$t141 = __loadI32($l3 + 176);
$l0 = $t141;
do {
$t142 = ($l4 < 1);
if ($t142) { break 1; }
F61::run(($l3 + 1648) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 2408, $l5);
__storeI64($l3 + 2400, $l6);
__storeI32($l3 + 2396, $l7);
__storeI32($l3 + 2392, $l0);
__storeI64($l3 + 1640, 0);
__storeI64($l3 + 1632, 4);
__storeI32($l3 + 1628, 0);
__storeI32($l3 + 1624, 267818);
do {
$t143 = F165::run(($l3 + 2392) & 0xFFFFFFFF, ($l3 + 1624) & 0xFFFFFFFF);
$t144 = (($t143 & 1) === 0);
if ($t144) { break 1; }
$l7 = (int)(($l5 < -6917529027641081856));
$t145 = __ltu64((($l7) ? ((__shru64($l5, 56)) & 31) : $l6), 5);
if ($t145) { break 1; }
$t146 = __loadI648U((($l7) ? ((($l3 + 2392) & 0xFFFFFFFF) | 4) : (($l0 + 4) & 0xFFFFFFFF)));
$l5 = $t146;
$t147 = __ltu64(32, $l5);
if ($t147) { break 1; }
$t148 = (((((__shru64(4294981120, $l5)) & 0xFFFFFFFF)) & 1) === 0);
if ($t148) { break 1; }
$t149 = F1889::run(1, ($l3 + 2392) & 0xFFFFFFFF, $l1, $l2);
$l6 = $t149;
$t150 = __loadI64($l3 + 2408);
$t151 = ($t150 < 1);
if ($t151) { break 23; }
F61::run(($l3 + 2392) & 0xFFFFFFFF);
break 23;
} while (false);
F1412::run(($l3 + 2368) & 0xFFFFFFFF, ($l3 + 2392) & 0xFFFFFFFF);
do {
$t152 = __loadI64($l3 + 2408);
$t153 = ($t152 < 1);
if ($t153) { break 1; }
F61::run(($l3 + 2392) & 0xFFFFFFFF);
} while (false);
$t154 = __loadI32($l3 + 2368);
$l0 = $t154;
do {
$t155 = __loadI64($l3 + 2376);
$l5 = $t155;
$t156 = __ltu64(2, $l5);
if ($t156) { break 1; }
$t157 = __loadI64($l3 + 2384);
F69::run($l0, $l5, $t157);
break 21;
} while (false);
F81::run(($l3 + 160) & 0xFFFFFFFF, $l0);
$t158 = __loadI64($l3 + 160);
$t159 = ($t158 === 1);
if ($t159) { break 14; }
$t160 = __loadI64($l3 + 2384);
F69::run($l0, $l5, $t160);
break 20;
} while (false);
__storeI64($l3 + 1616, 0);
__storeI64($l3 + 1608, 4);
__storeI32($l3 + 1604, 0);
__storeI32($l3 + 1600, 302697);
do {
$t161 = F165::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1600) & 0xFFFFFFFF);
$t162 = (($t161 & 1) === 0);
if ($t162) { break 1; }
__storeI64($l3 + 1592, 0);
__storeI64($l3 + 1584, 1);
__storeI32($l3 + 1580, 0);
__storeI32($l3 + 1576, 302356);
$t163 = F76::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1576) & 0xFFFFFFFF);
$t164 = (($t163 & 1) === 0);
if ($t164) { break 1; }
F78::run(($l3 + 304) & 0xFFFFFFFF, ($l3 + 2488) & 0xFFFFFFFF, 4, __add64($l4, -1));
$t165 = __loadI64($l3 + 320);
$l4 = $t165;
__storeI64($l3 + 1568, $l4);
$t166 = __loadI64($l3 + 312);
__storeI64($l3 + 1560, $t166);
$t167 = __loadI64($l3 + 304);
__storeI64($l3 + 1552, $t167);
do {
$t168 = __loadI64($l3 + 2504);
$t169 = ($t168 < 1);
if ($t169) { break 1; }
F61::run(($l3 + 2488) & 0xFFFFFFFF);
} while (false);
F59::run(($l3 + 280) & 0xFFFFFFFF, ($l3 + 1552) & 0xFFFFFFFF);
$t170 = __loadI64($l3 + 296);
$l5 = $t170;
$t171 = __loadI64($l3 + 288);
$l6 = $t171;
$t172 = __loadI32($l3 + 284);
$l7 = $t172;
$t173 = __loadI32($l3 + 280);
$l0 = $t173;
do {
$t174 = ($l4 < 1);
if ($t174) { break 1; }
F61::run(($l3 + 1552) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 2360, $l5);
__storeI64($l3 + 2352, $l6);
__storeI32($l3 + 2348, $l7);
__storeI32($l3 + 2344, $l0);
__storeI64($l3 + 1544, 0);
__storeI64($l3 + 1536, 4);
__storeI32($l3 + 1532, 0);
__storeI32($l3 + 1528, 267818);
do {
$t175 = F165::run(($l3 + 2344) & 0xFFFFFFFF, ($l3 + 1528) & 0xFFFFFFFF);
$t176 = (($t175 & 1) === 0);
if ($t176) { break 1; }
$l7 = (int)(($l5 < -6917529027641081856));
$t177 = __ltu64((($l7) ? ((__shru64($l5, 56)) & 31) : $l6), 5);
if ($t177) { break 1; }
$t178 = __loadI648U((($l7) ? ((($l3 + 2344) & 0xFFFFFFFF) | 4) : (($l0 + 4) & 0xFFFFFFFF)));
$l5 = $t178;
$t179 = __ltu64(32, $l5);
if ($t179) { break 1; }
$t180 = (((((__shru64(4294981120, $l5)) & 0xFFFFFFFF)) & 1) === 0);
if ($t180) { break 1; }
$t181 = F1889::run(2, ($l3 + 2344) & 0xFFFFFFFF, $l1, $l2);
$l6 = $t181;
$t182 = __loadI64($l3 + 2360);
$t183 = ($t182 < 1);
if ($t183) { break 23; }
F61::run(($l3 + 2344) & 0xFFFFFFFF);
break 23;
} while (false);
__storeI64($l3 + 1520, 0);
__storeI64($l3 + 1512, 1);
__storeI32($l3 + 1508, 0);
__storeI32($l3 + 1504, 301644);
do {
$t184 = F210::run(($l3 + 2344) & 0xFFFFFFFF, ($l3 + 1504) & 0xFFFFFFFF);
$t185 = (($t184 & 1) === 0);
if ($t185) { break 1; }
$l6 = 0;
$t186 = __loadI64($l3 + 2360);
$t187 = ($t186 < 1);
if ($t187) { break 23; }
F61::run(($l3 + 2344) & 0xFFFFFFFF);
break 23;
} while (false);
F1412::run(($l3 + 2320) & 0xFFFFFFFF, ($l3 + 2344) & 0xFFFFFFFF);
do {
$t188 = __loadI64($l3 + 2360);
$t189 = ($t188 < 1);
if ($t189) { break 1; }
F61::run(($l3 + 2344) & 0xFFFFFFFF);
} while (false);
$t190 = __loadI32($l3 + 2320);
$l0 = $t190;
do {
$t191 = __loadI64($l3 + 2328);
$l5 = $t191;
$t192 = __ltu64(-3, (__add64($l5, -5)));
if ($t192) { break 1; }
$t193 = __loadI64($l3 + 2336);
F69::run($l0, $l5, $t193);
break 21;
} while (false);
F81::run(($l3 + 264) & 0xFFFFFFFF, $l0);
$t194 = __loadI64($l3 + 264);
$t195 = ($t194 === 1);
if ($t195) { break 13; }
$t196 = __loadI64($l3 + 2336);
F69::run($l0, $l5, $t196);
break 20;
} while (false);
__storeI64($l3 + 1496, 0);
__storeI64($l3 + 1488, 6);
__storeI32($l3 + 1484, 0);
__storeI32($l3 + 1480, 302707);
do {
$t197 = F165::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1480) & 0xFFFFFFFF);
$t198 = (($t197 & 1) === 0);
if ($t198) { break 1; }
__storeI64($l3 + 1472, 0);
__storeI64($l3 + 1464, 1);
__storeI32($l3 + 1460, 0);
__storeI32($l3 + 1456, 302356);
$t199 = F76::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1456) & 0xFFFFFFFF);
$t200 = (($t199 & 1) === 0);
if ($t200) { break 1; }
F78::run(($l3 + 392) & 0xFFFFFFFF, ($l3 + 2488) & 0xFFFFFFFF, 6, __add64($l4, -1));
$t201 = __loadI64($l3 + 408);
$l4 = $t201;
__storeI64($l3 + 1448, $l4);
$t202 = __loadI64($l3 + 400);
__storeI64($l3 + 1440, $t202);
$t203 = __loadI64($l3 + 392);
__storeI64($l3 + 1432, $t203);
do {
$t204 = __loadI64($l3 + 2504);
$t205 = ($t204 < 1);
if ($t205) { break 1; }
F61::run(($l3 + 2488) & 0xFFFFFFFF);
} while (false);
F59::run(($l3 + 368) & 0xFFFFFFFF, ($l3 + 1432) & 0xFFFFFFFF);
$t206 = __loadI64($l3 + 384);
$l5 = $t206;
$t207 = __loadI64($l3 + 376);
$l6 = $t207;
$t208 = __loadI32($l3 + 372);
$l7 = $t208;
$t209 = __loadI32($l3 + 368);
$l0 = $t209;
do {
$t210 = ($l4 < 1);
if ($t210) { break 1; }
F61::run(($l3 + 1432) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 2312, $l5);
__storeI64($l3 + 2304, $l6);
__storeI32($l3 + 2300, $l7);
__storeI32($l3 + 2296, $l0);
__storeI64($l3 + 1424, 0);
__storeI64($l3 + 1416, 4);
__storeI32($l3 + 1412, 0);
__storeI32($l3 + 1408, 267818);
do {
$t211 = F165::run(($l3 + 2296) & 0xFFFFFFFF, ($l3 + 1408) & 0xFFFFFFFF);
$t212 = (($t211 & 1) === 0);
if ($t212) { break 1; }
$l7 = (int)(($l5 < -6917529027641081856));
$t213 = __ltu64((($l7) ? ((__shru64($l5, 56)) & 31) : $l6), 5);
if ($t213) { break 1; }
$t214 = __loadI648U((($l7) ? ((($l3 + 2296) & 0xFFFFFFFF) | 4) : (($l0 + 4) & 0xFFFFFFFF)));
$l5 = $t214;
$t215 = __ltu64(32, $l5);
if ($t215) { break 1; }
$t216 = (((((__shru64(4294981120, $l5)) & 0xFFFFFFFF)) & 1) === 0);
if ($t216) { break 1; }
$t217 = F1889::run(3, ($l3 + 2296) & 0xFFFFFFFF, $l1, $l2);
$l6 = $t217;
$t218 = __loadI64($l3 + 2312);
$t219 = ($t218 < 1);
if ($t219) { break 23; }
F61::run(($l3 + 2296) & 0xFFFFFFFF);
break 23;
} while (false);
__storeI64($l3 + 1400, 0);
__storeI64($l3 + 1392, 1);
__storeI32($l3 + 1388, 0);
__storeI32($l3 + 1384, 301644);
do {
$t220 = F210::run(($l3 + 2296) & 0xFFFFFFFF, ($l3 + 1384) & 0xFFFFFFFF);
$t221 = (($t220 & 1) === 0);
if ($t221) { break 1; }
$l6 = 0;
$t222 = __loadI64($l3 + 2312);
$t223 = ($t222 < 1);
if ($t223) { break 23; }
F61::run(($l3 + 2296) & 0xFFFFFFFF);
break 23;
} while (false);
F1412::run(($l3 + 2272) & 0xFFFFFFFF, ($l3 + 2296) & 0xFFFFFFFF);
do {
$t224 = __loadI64($l3 + 2312);
$t225 = ($t224 < 1);
if ($t225) { break 1; }
F61::run(($l3 + 2296) & 0xFFFFFFFF);
} while (false);
do {
$t226 = __loadI64($l3 + 2280);
$l5 = $t226;
$t227 = __ltu64(-3, (__add64($l5, -5)));
if ($t227) { break 1; }
$t228 = __loadI32($l3 + 2272);
$t229 = __loadI64($l3 + 2288);
F69::run($t228, $l5, $t229);
break 21;
} while (false);
$t230 = __loadI32($l3 + 2272);
$l0 = $t230;
F1048::run(($l3 + 2536) & 0xFFFFFFFF, $l0);
$t231 = __loadI328U($l3 + 2536);
$t232 = ($t231 === 1);
if ($t232) { break 12; }
$t233 = __loadI64($l3 + 2288);
F69::run($l0, $l5, $t233);
break 20;
} while (false);
__storeI64($l3 + 1376, 0);
__storeI64($l3 + 1368, 6);
__storeI32($l3 + 1364, 0);
__storeI32($l3 + 1360, 302613);
do {
$t234 = F165::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1360) & 0xFFFFFFFF);
$t235 = (($t234 & 1) === 0);
if ($t235) { break 1; }
__storeI64($l3 + 1352, 0);
__storeI64($l3 + 1344, 1);
__storeI32($l3 + 1340, 0);
__storeI32($l3 + 1336, 302356);
$t236 = F76::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1336) & 0xFFFFFFFF);
$t237 = (($t236 & 1) === 0);
if ($t237) { break 1; }
F78::run(($l3 + 496) & 0xFFFFFFFF, ($l3 + 2488) & 0xFFFFFFFF, 6, __add64($l4, -1));
$t238 = __loadI64($l3 + 512);
$l4 = $t238;
__storeI64($l3 + 1328, $l4);
$t239 = __loadI64($l3 + 504);
__storeI64($l3 + 1320, $t239);
$t240 = __loadI64($l3 + 496);
__storeI64($l3 + 1312, $t240);
do {
$t241 = __loadI64($l3 + 2504);
$t242 = ($t241 < 1);
if ($t242) { break 1; }
F61::run(($l3 + 2488) & 0xFFFFFFFF);
} while (false);
F59::run(($l3 + 472) & 0xFFFFFFFF, ($l3 + 1312) & 0xFFFFFFFF);
$t243 = __loadI64($l3 + 488);
$l5 = $t243;
$t244 = __loadI64($l3 + 480);
$l6 = $t244;
$t245 = __loadI32($l3 + 476);
$l7 = $t245;
$t246 = __loadI32($l3 + 472);
$l0 = $t246;
do {
$t247 = ($l4 < 1);
if ($t247) { break 1; }
F61::run(($l3 + 1312) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 2264, $l5);
__storeI64($l3 + 2256, $l6);
__storeI32($l3 + 2252, $l7);
__storeI32($l3 + 2248, $l0);
__storeI64($l3 + 1304, 0);
__storeI64($l3 + 1296, 4);
__storeI32($l3 + 1292, 0);
__storeI32($l3 + 1288, 267818);
do {
$t248 = F165::run(($l3 + 2248) & 0xFFFFFFFF, ($l3 + 1288) & 0xFFFFFFFF);
$t249 = (($t248 & 1) === 0);
if ($t249) { break 1; }
$l7 = (int)(($l5 < -6917529027641081856));
$t250 = __ltu64((($l7) ? ((__shru64($l5, 56)) & 31) : $l6), 5);
if ($t250) { break 1; }
$t251 = __loadI648U((($l7) ? ((($l3 + 2248) & 0xFFFFFFFF) | 4) : (($l0 + 4) & 0xFFFFFFFF)));
$l5 = $t251;
$t252 = __ltu64(32, $l5);
if ($t252) { break 1; }
$t253 = (((((__shru64(4294981120, $l5)) & 0xFFFFFFFF)) & 1) === 0);
if ($t253) { break 1; }
$t254 = F1889::run(4, ($l3 + 2248) & 0xFFFFFFFF, $l1, $l2);
$l6 = $t254;
$t255 = __loadI64($l3 + 2264);
$t256 = ($t255 < 1);
if ($t256) { break 23; }
F61::run(($l3 + 2248) & 0xFFFFFFFF);
break 23;
} while (false);
__storeI64($l3 + 1280, 0);
__storeI64($l3 + 1272, 1);
__storeI32($l3 + 1268, 0);
__storeI32($l3 + 1264, 301644);
do {
$t257 = F210::run(($l3 + 2248) & 0xFFFFFFFF, ($l3 + 1264) & 0xFFFFFFFF);
$t258 = (($t257 & 1) === 0);
if ($t258) { break 1; }
$l6 = 0;
$t259 = __loadI64($l3 + 2264);
$t260 = ($t259 < 1);
if ($t260) { break 23; }
F61::run(($l3 + 2248) & 0xFFFFFFFF);
break 23;
} while (false);
F1412::run(($l3 + 2224) & 0xFFFFFFFF, ($l3 + 2248) & 0xFFFFFFFF);
do {
$t261 = __loadI64($l3 + 2264);
$t262 = ($t261 < 1);
if ($t262) { break 1; }
F61::run(($l3 + 2248) & 0xFFFFFFFF);
} while (false);
do {
$t263 = __loadI64($l3 + 2232);
$l5 = $t263;
$t264 = __ltu64(-3, (__add64($l5, -5)));
if ($t264) { break 1; }
$t265 = __loadI32($l3 + 2224);
$t266 = __loadI64($l3 + 2240);
F69::run($t265, $l5, $t266);
break 21;
} while (false);
$t267 = __loadI32($l3 + 2224);
$l0 = $t267;
F1048::run(($l3 + 2536) & 0xFFFFFFFF, $l0);
$t268 = __loadI328U($l3 + 2536);
$t269 = ($t268 === 1);
if ($t269) { break 11; }
$t270 = __loadI64($l3 + 2240);
F69::run($l0, $l5, $t270);
break 20;
} while (false);
__storeI64($l3 + 1256, 0);
__storeI64($l3 + 1248, 4);
__storeI32($l3 + 1244, 0);
__storeI32($l3 + 1240, 302709);
do {
$t271 = F165::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1240) & 0xFFFFFFFF);
$t272 = (($t271 & 1) === 0);
if ($t272) { break 1; }
__storeI64($l3 + 1232, 0);
__storeI64($l3 + 1224, 1);
__storeI32($l3 + 1220, 0);
__storeI32($l3 + 1216, 302356);
$t273 = F76::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1216) & 0xFFFFFFFF);
$t274 = (($t273 & 1) === 0);
if ($t274) { break 1; }
F78::run(($l3 + 632) & 0xFFFFFFFF, ($l3 + 2488) & 0xFFFFFFFF, 4, __add64($l4, -1));
$t275 = __loadI64($l3 + 648);
$l4 = $t275;
__storeI64($l3 + 1208, $l4);
$t276 = __loadI64($l3 + 640);
__storeI64($l3 + 1200, $t276);
$t277 = __loadI64($l3 + 632);
__storeI64($l3 + 1192, $t277);
do {
$t278 = __loadI64($l3 + 2504);
$t279 = ($t278 < 1);
if ($t279) { break 1; }
F61::run(($l3 + 2488) & 0xFFFFFFFF);
} while (false);
F59::run(($l3 + 608) & 0xFFFFFFFF, ($l3 + 1192) & 0xFFFFFFFF);
$t280 = __loadI64($l3 + 624);
$l5 = $t280;
$t281 = __loadI64($l3 + 616);
$l6 = $t281;
$t282 = __loadI32($l3 + 612);
$l7 = $t282;
$t283 = __loadI32($l3 + 608);
$l0 = $t283;
do {
$t284 = ($l4 < 1);
if ($t284) { break 1; }
F61::run(($l3 + 1192) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 2216, $l5);
__storeI64($l3 + 2208, $l6);
__storeI32($l3 + 2204, $l7);
__storeI32($l3 + 2200, $l0);
__storeI64($l3 + 1184, 0);
__storeI64($l3 + 1176, 4);
__storeI32($l3 + 1172, 0);
__storeI32($l3 + 1168, 267818);
do {
$t285 = F165::run(($l3 + 2200) & 0xFFFFFFFF, ($l3 + 1168) & 0xFFFFFFFF);
$t286 = (($t285 & 1) === 0);
if ($t286) { break 1; }
$l7 = (int)(($l5 < -6917529027641081856));
$t287 = __ltu64((($l7) ? ((__shru64($l5, 56)) & 31) : $l6), 5);
if ($t287) { break 1; }
$t288 = __loadI648U((($l7) ? ((($l3 + 2200) & 0xFFFFFFFF) | 4) : (($l0 + 4) & 0xFFFFFFFF)));
$l5 = $t288;
$t289 = __ltu64(32, $l5);
if ($t289) { break 1; }
$t290 = (((((__shru64(4294981120, $l5)) & 0xFFFFFFFF)) & 1) === 0);
if ($t290) { break 1; }
$t291 = F1889::run(5, ($l3 + 2200) & 0xFFFFFFFF, $l1, $l2);
$l6 = $t291;
$t292 = __loadI64($l3 + 2216);
$t293 = ($t292 < 1);
if ($t293) { break 23; }
F61::run(($l3 + 2200) & 0xFFFFFFFF);
break 23;
} while (false);
__storeI64($l3 + 1160, 0);
__storeI64($l3 + 1152, 1);
__storeI32($l3 + 1148, 0);
__storeI32($l3 + 1144, 301644);
do {
$t294 = F210::run(($l3 + 2200) & 0xFFFFFFFF, ($l3 + 1144) & 0xFFFFFFFF);
$t295 = (($t294 & 1) === 0);
if ($t295) { break 1; }
$l6 = 0;
$t296 = __loadI64($l3 + 2216);
$t297 = ($t296 < 1);
if ($t297) { break 23; }
F61::run(($l3 + 2200) & 0xFFFFFFFF);
break 23;
} while (false);
F1412::run(($l3 + 2176) & 0xFFFFFFFF, ($l3 + 2200) & 0xFFFFFFFF);
do {
$t298 = __loadI64($l3 + 2216);
$t299 = ($t298 < 1);
if ($t299) { break 1; }
F61::run(($l3 + 2200) & 0xFFFFFFFF);
} while (false);
do {
$t300 = __loadI64($l3 + 2184);
$l5 = $t300;
$t301 = __ltu64(-3, (__add64($l5, -5)));
if ($t301) { break 1; }
$t302 = __loadI32($l3 + 2176);
$t303 = __loadI64($l3 + 2192);
F69::run($t302, $l5, $t303);
break 21;
} while (false);
$t304 = __loadI32($l3 + 2176);
$l0 = $t304;
F1048::run(($l3 + 2536) & 0xFFFFFFFF, $l0);
$t305 = __loadI328U($l3 + 2536);
$t306 = ($t305 === 1);
if ($t306) { break 10; }
$t307 = __loadI64($l3 + 2192);
F69::run($l0, $l5, $t307);
break 20;
} while (false);
__storeI64($l3 + 1136, 0);
__storeI64($l3 + 1128, 4);
__storeI32($l3 + 1124, 0);
__storeI32($l3 + 1120, 302615);
do {
$t308 = F165::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1120) & 0xFFFFFFFF);
$t309 = (($t308 & 1) === 0);
if ($t309) { break 1; }
__storeI64($l3 + 1112, 0);
__storeI64($l3 + 1104, 1);
__storeI32($l3 + 1100, 0);
__storeI32($l3 + 1096, 302356);
$t310 = F76::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1096) & 0xFFFFFFFF);
$t311 = (($t310 & 1) === 0);
if ($t311) { break 1; }
F78::run(($l3 + 784) & 0xFFFFFFFF, ($l3 + 2488) & 0xFFFFFFFF, 4, __add64($l4, -1));
$t312 = __loadI64($l3 + 800);
$l4 = $t312;
__storeI64($l3 + 1088, $l4);
$t313 = __loadI64($l3 + 792);
__storeI64($l3 + 1080, $t313);
$t314 = __loadI64($l3 + 784);
__storeI64($l3 + 1072, $t314);
do {
$t315 = __loadI64($l3 + 2504);
$t316 = ($t315 < 1);
if ($t316) { break 1; }
F61::run(($l3 + 2488) & 0xFFFFFFFF);
} while (false);
F59::run(($l3 + 760) & 0xFFFFFFFF, ($l3 + 1072) & 0xFFFFFFFF);
$t317 = __loadI64($l3 + 776);
$l5 = $t317;
$t318 = __loadI64($l3 + 768);
$l6 = $t318;
$t319 = __loadI32($l3 + 764);
$l7 = $t319;
$t320 = __loadI32($l3 + 760);
$l0 = $t320;
do {
$t321 = ($l4 < 1);
if ($t321) { break 1; }
F61::run(($l3 + 1072) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 2168, $l5);
__storeI64($l3 + 2160, $l6);
__storeI32($l3 + 2156, $l7);
__storeI32($l3 + 2152, $l0);
__storeI64($l3 + 1064, 0);
__storeI64($l3 + 1056, 4);
__storeI32($l3 + 1052, 0);
__storeI32($l3 + 1048, 267818);
do {
$t322 = F165::run(($l3 + 2152) & 0xFFFFFFFF, ($l3 + 1048) & 0xFFFFFFFF);
$t323 = (($t322 & 1) === 0);
if ($t323) { break 1; }
$l7 = (int)(($l5 < -6917529027641081856));
$t324 = __ltu64((($l7) ? ((__shru64($l5, 56)) & 31) : $l6), 5);
if ($t324) { break 1; }
$t325 = __loadI648U((($l7) ? ((($l3 + 2152) & 0xFFFFFFFF) | 4) : (($l0 + 4) & 0xFFFFFFFF)));
$l5 = $t325;
$t326 = __ltu64(32, $l5);
if ($t326) { break 1; }
$t327 = (((((__shru64(4294981120, $l5)) & 0xFFFFFFFF)) & 1) === 0);
if ($t327) { break 1; }
$t328 = F1889::run(6, ($l3 + 2152) & 0xFFFFFFFF, $l1, $l2);
$l6 = $t328;
$t329 = __loadI64($l3 + 2168);
$t330 = ($t329 < 1);
if ($t330) { break 23; }
F61::run(($l3 + 2152) & 0xFFFFFFFF);
break 23;
} while (false);
__storeI64($l3 + 1040, 0);
__storeI64($l3 + 1032, 1);
__storeI32($l3 + 1028, 0);
__storeI32($l3 + 1024, 301644);
do {
$t331 = F210::run(($l3 + 2152) & 0xFFFFFFFF, ($l3 + 1024) & 0xFFFFFFFF);
$t332 = (($t331 & 1) === 0);
if ($t332) { break 1; }
$l6 = 0;
$t333 = __loadI64($l3 + 2168);
$t334 = ($t333 < 1);
if ($t334) { break 23; }
F61::run(($l3 + 2152) & 0xFFFFFFFF);
break 23;
} while (false);
F1412::run(($l3 + 2128) & 0xFFFFFFFF, ($l3 + 2152) & 0xFFFFFFFF);
do {
$t335 = __loadI64($l3 + 2168);
$t336 = ($t335 < 1);
if ($t336) { break 1; }
F61::run(($l3 + 2152) & 0xFFFFFFFF);
} while (false);
do {
$t337 = __loadI64($l3 + 2136);
$l5 = $t337;
$t338 = __ltu64(-3, (__add64($l5, -5)));
if ($t338) { break 1; }
$t339 = __loadI32($l3 + 2128);
$t340 = __loadI64($l3 + 2144);
F69::run($t339, $l5, $t340);
break 21;
} while (false);
$t341 = __loadI32($l3 + 2128);
$l0 = $t341;
F1048::run(($l3 + 2536) & 0xFFFFFFFF, $l0);
$t342 = __loadI328U($l3 + 2536);
$t343 = ($t342 === 1);
if ($t343) { break 9; }
$t344 = __loadI64($l3 + 2144);
F69::run($l0, $l5, $t344);
break 20;
} while (false);
__storeI64($l3 + 1016, 0);
__storeI64($l3 + 1008, 6);
__storeI32($l3 + 1004, 0);
__storeI32($l3 + 1000, 302534);
do {
$t345 = F165::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 1000) & 0xFFFFFFFF);
$t346 = (($t345 & 1) === 0);
if ($t346) { break 1; }
__storeI64($l3 + 992, 0);
__storeI64($l3 + 984, 1);
__storeI32($l3 + 980, 0);
__storeI32($l3 + 976, 302356);
$t347 = F76::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 976) & 0xFFFFFFFF);
$t348 = (($t347 & 1) === 0);
if ($t348) { break 1; }
F78::run(($l3 + 832) & 0xFFFFFFFF, ($l3 + 2488) & 0xFFFFFFFF, 6, __add64($l4, -1));
$t349 = __loadI64($l3 + 848);
$l4 = $t349;
__storeI64($l3 + 968, $l4);
$t350 = __loadI64($l3 + 840);
__storeI64($l3 + 960, $t350);
$t351 = __loadI64($l3 + 832);
__storeI64($l3 + 952, $t351);
do {
$t352 = __loadI64($l3 + 2504);
$t353 = ($t352 < 1);
if ($t353) { break 1; }
F61::run(($l3 + 2488) & 0xFFFFFFFF);
} while (false);
F59::run(($l3 + 808) & 0xFFFFFFFF, ($l3 + 952) & 0xFFFFFFFF);
$t354 = __loadI64($l3 + 824);
$l5 = $t354;
$t355 = __loadI64($l3 + 816);
$l6 = $t355;
$t356 = __loadI32($l3 + 812);
$l7 = $t356;
$t357 = __loadI32($l3 + 808);
$l0 = $t357;
do {
$t358 = ($l4 < 1);
if ($t358) { break 1; }
F61::run(($l3 + 952) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 2120, $l5);
__storeI64($l3 + 2112, $l6);
__storeI32($l3 + 2108, $l7);
__storeI32($l3 + 2104, $l0);
__storeI64($l3 + 944, 0);
__storeI64($l3 + 936, 4);
__storeI32($l3 + 932, 0);
__storeI32($l3 + 928, 267818);
do {
$t359 = F165::run(($l3 + 2104) & 0xFFFFFFFF, ($l3 + 928) & 0xFFFFFFFF);
$t360 = (($t359 & 1) === 0);
if ($t360) { break 1; }
$l7 = (int)(($l5 < -6917529027641081856));
$t361 = __ltu64((($l7) ? ((__shru64($l5, 56)) & 31) : $l6), 5);
if ($t361) { break 1; }
$t362 = __loadI648U((($l7) ? ((($l3 + 2104) & 0xFFFFFFFF) | 4) : (($l0 + 4) & 0xFFFFFFFF)));
$l5 = $t362;
$t363 = __ltu64(32, $l5);
if ($t363) { break 1; }
$t364 = (((((__shru64(4294981120, $l5)) & 0xFFFFFFFF)) & 1) === 0);
if ($t364) { break 1; }
$t365 = F1889::run(7, ($l3 + 2104) & 0xFFFFFFFF, $l1, $l2);
$l6 = $t365;
$t366 = __loadI64($l3 + 2120);
$t367 = ($t366 < 1);
if ($t367) { break 23; }
F61::run(($l3 + 2104) & 0xFFFFFFFF);
break 23;
} while (false);
__storeI64($l3 + 920, 0);
__storeI64($l3 + 912, 1);
__storeI32($l3 + 908, 0);
__storeI32($l3 + 904, 301644);
do {
$t368 = F210::run(($l3 + 2104) & 0xFFFFFFFF, ($l3 + 904) & 0xFFFFFFFF);
$t369 = (($t368 & 1) === 0);
if ($t369) { break 1; }
$l6 = 0;
$t370 = __loadI64($l3 + 2120);
$t371 = ($t370 < 1);
if ($t371) { break 23; }
F61::run(($l3 + 2104) & 0xFFFFFFFF);
break 23;
} while (false);
$t372 = F1411::run(($l3 + 2104) & 0xFFFFFFFF);
$l6 = $t372;
$t373 = __loadI64($l3 + 2120);
$t374 = ($t373 < 1);
if ($t374) { break 22; }
F61::run(($l3 + 2104) & 0xFFFFFFFF);
break 22;
} while (false);
$l0 = (($l5 < -6917529027641081856)) ? (($l3 + 2488) & 0xFFFFFFFF) : $l0;
do {
do {
$t375 = ($l4 !== 11);
if ($t375) { break 1; }
$t376 = F20::run($l0, 264120, 11);
$t377 = $t376;
if ($t377) { break 2; }
$l6 = 1;
break 9;
} while (false);
$t378 = __ltu64((__add64($l4, -21)), -18);
if ($t378) { break 7; }
} while (false);
$t379 = __loadI328U($l0);
$t380 = ((((($t379 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t380) { break 6; }
$l6 = 0;
__storeI64($l3 + 2552, 0);
__storeI64($l3 + 2544, 1);
__storeI32($l3 + 2540, 0);
__storeI32($l3 + 2536, 302356);
$t381 = F76::run(($l3 + 2488) & 0xFFFFFFFF, ($l3 + 2536) & 0xFFFFFFFF);
$t382 = $t381 & 1;
if ($t382) { break 7; }
$l6 = 0;
__storeI64($l3 + 2528, 0);
__storeI64($l3 + 2520, 1471);
__storeI32($l3 + 2512, 286695);
__storeI32($l3 + 2516, 0);
$t383 = F58::run(($l3 + 2512) & 0xFFFFFFFF, ($l3 + 2488) & 0xFFFFFFFF);
$l0 = $t383;
$t384 = (__s32($l0) < __s32(0));
if ($t384) { break 7; }
$t385 = ($l0 >= 148);
if ($t385) { break 5; }
$l0 = __mul32($l0, 3);
$t386 = __loadI648U((($l0 + 382014) & 0xFFFFFFFF));
$t387 = __loadI648U((($l0 + 382013) & 0xFFFFFFFF));
$t388 = __loadI648U((($l0 + 382012) & 0xFFFFFFFF));
$l6 = (((($t386 << (16 & 63)) | ($t387 << (8 & 63))) | $t388) << (8 & 63)) | 1095216660481;
break 7;
} while (false);
F38::run(822750458, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(822750458, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(822750458, 304);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(822750458, 413);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(559384866, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0;
} while (false);
$t389 = __loadI64($l3 + 2504);
$t390 = ($t389 < 1);
if ($t390) { break 14; }
F61::run(($l3 + 2488) & 0xFFFFFFFF);
break 14;
} while (false);
$t391 = __loadF64($l3 + 2544);
$l8 = $t391;
F1048::run(($l3 + 2536) & 0xFFFFFFFF, ($l0 + 24) & 0xFFFFFFFF);
do {
$t392 = __loadI328U($l3 + 2536);
$t393 = ($t392 === 1);
if ($t393) { break 1; }
$t394 = __loadI64($l3 + 2144);
F69::run($l0, $l5, $t394);
break 12;
} while (false);
$t395 = __loadI328U($l3 + 2552);
$l7 = $t395;
$t396 = __loadF64($l3 + 2544);
$l9 = $t396;
F81::run(($l3 + 744) & 0xFFFFFFFF, ($l0 + 48) & 0xFFFFFFFF);
do {
$t397 = __loadI64($l3 + 744);
$t398 = ($t397 === 1);
if ($t398) { break 1; }
$t399 = __loadI64($l3 + 2144);
F69::run($l0, $l5, $t399);
break 12;
} while (false);
$t400 = __loadF64($l3 + 752);
$l10 = $t400;
do {
do {
$t401 = ($l5 === 4);
if ($t401) { break 1; }
$t402 = __loadI64($l3 + 2144);
F69::run($l0, $l5, $t402);
$l11 = 1.0;
break 2;
} while (false);
F1046::run(($l3 + 728) & 0xFFFFFFFF, ($l0 + 72) & 0xFFFFFFFF);
$t403 = __loadI64($l3 + 736);
$l6 = $t403;
$t404 = __loadI64($l3 + 728);
$l5 = $t404;
$t405 = __loadI64($l3 + 2144);
F69::run($l0, 4, $t405);
$t406 = ($l5 !== 1);
if ($t406) { break 12; }
$l11 = \unpack('e', \pack('q', $l6))[1];
} while (false);
$t407 = (($l8 < (0.0))) ? (0.0) : ((($l8 > (100.0))) ? (100.0) : $l8);
$l8 = ($l7 & 1) ? ($l9 * (1.5)) : $l9;
$l8 = (($l8 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l8))[1]) & 9223372036854775807))) ? (0.0) : $l8) : (0.0);
$l9 = __fdiv(($l10 * (3.141592653589793)), (180.0));
$t408 = F323::run($l9);
$t409 = F332::run($l9);
F1550::run(($l3 + 704) & 0xFFFFFFFF, $t407, $l8 * $t408, $l8 * $t409);
$t410 = __loadF64($l3 + 704);
$t411 = __loadF64($l3 + 712);
$t412 = __loadF64($l3 + 720);
F1417::run(($l3 + 680) & 0xFFFFFFFF, $t410, $t411, $t412);
$t413 = __loadF64($l3 + 680);
$t414 = __loadF64($l3 + 688);
$t415 = __loadF64($l3 + 696);
F1413::run(($l3 + 656) & 0xFFFFFFFF, $t413, $t414, $t415);
$t416 = __loadF64($l3 + 656);
$t417 = __loadF64($l3 + 664);
$t418 = __loadF64($l3 + 672);
F1414::run(($l3 + 2536) & 0xFFFFFFFF, $t416, $t417, $t418, $l11);
$t419 = __loadI6432U($l3 + 2536);
$l6 = ($t419 << (8 & 63)) | 1;
break 13;
} while (false);
$t420 = __loadF64($l3 + 2544);
$l8 = $t420;
F1048::run(($l3 + 2536) & 0xFFFFFFFF, ($l0 + 24) & 0xFFFFFFFF);
do {
$t421 = __loadI328U($l3 + 2536);
$t422 = ($t421 === 1);
if ($t422) { break 1; }
$t423 = __loadI64($l3 + 2192);
F69::run($l0, $l5, $t423);
break 11;
} while (false);
$t424 = __loadI328U($l3 + 2552);
$l7 = $t424;
$t425 = __loadF64($l3 + 2544);
$l9 = $t425;
F1048::run(($l3 + 2536) & 0xFFFFFFFF, ($l0 + 48) & 0xFFFFFFFF);
do {
$t426 = __loadI328U($l3 + 2536);
$t427 = ($t426 === 1);
if ($t427) { break 1; }
$t428 = __loadI64($l3 + 2192);
F69::run($l0, $l5, $t428);
break 11;
} while (false);
$t429 = __loadI328U($l3 + 2552);
$l1 = $t429;
$t430 = __loadF64($l3 + 2544);
$l10 = $t430;
do {
do {
$t431 = ($l5 === 4);
if ($t431) { break 1; }
$t432 = __loadI64($l3 + 2192);
F69::run($l0, $l5, $t432);
$l11 = 1.0;
break 2;
} while (false);
F1046::run(($l3 + 592) & 0xFFFFFFFF, ($l0 + 72) & 0xFFFFFFFF);
$t433 = __loadI64($l3 + 600);
$l6 = $t433;
$t434 = __loadI64($l3 + 592);
$l5 = $t434;
$t435 = __loadI64($l3 + 2192);
F69::run($l0, 4, $t435);
$t436 = ($l5 !== 1);
if ($t436) { break 11; }
$l11 = \unpack('e', \pack('q', $l6))[1];
} while (false);
F1550::run(($l3 + 568) & 0xFFFFFFFF, (($l8 < (0.0))) ? (0.0) : ((($l8 > (100.0))) ? (100.0) : $l8), ($l7 & 1) ? ($l9 * (1.25)) : $l9, ($l1 & 1) ? ($l10 * (1.25)) : $l10);
$t437 = __loadF64($l3 + 568);
$t438 = __loadF64($l3 + 576);
$t439 = __loadF64($l3 + 584);
F1417::run(($l3 + 544) & 0xFFFFFFFF, $t437, $t438, $t439);
$t440 = __loadF64($l3 + 544);
$t441 = __loadF64($l3 + 552);
$t442 = __loadF64($l3 + 560);
F1413::run(($l3 + 520) & 0xFFFFFFFF, $t440, $t441, $t442);
$t443 = __loadF64($l3 + 520);
$t444 = __loadF64($l3 + 528);
$t445 = __loadF64($l3 + 536);
F1414::run(($l3 + 2536) & 0xFFFFFFFF, $t443, $t444, $t445, $l11);
$t446 = __loadI6432U($l3 + 2536);
$l6 = ($t446 << (8 & 63)) | 1;
break 12;
} while (false);
$t447 = __loadI328U($l3 + 2552);
$l7 = $t447;
$t448 = __loadF64($l3 + 2544);
$l8 = $t448;
F1048::run(($l3 + 2536) & 0xFFFFFFFF, ($l0 + 24) & 0xFFFFFFFF);
do {
$t449 = __loadI328U($l3 + 2536);
$t450 = ($t449 === 1);
if ($t450) { break 1; }
$t451 = __loadI64($l3 + 2240);
F69::run($l0, $l5, $t451);
break 10;
} while (false);
$t452 = __loadI328U($l3 + 2552);
$l1 = $t452;
$t453 = __loadF64($l3 + 2544);
$l9 = $t453;
F81::run(($l3 + 456) & 0xFFFFFFFF, ($l0 + 48) & 0xFFFFFFFF);
do {
$t454 = __loadI64($l3 + 456);
$t455 = ($t454 === 1);
if ($t455) { break 1; }
$t456 = __loadI64($l3 + 2240);
F69::run($l0, $l5, $t456);
break 10;
} while (false);
$t457 = __loadF64($l3 + 464);
$l10 = $t457;
do {
do {
$t458 = ($l5 === 4);
if ($t458) { break 1; }
$t459 = __loadI64($l3 + 2240);
F69::run($l0, $l5, $t459);
$l11 = 1.0;
break 2;
} while (false);
F1046::run(($l3 + 440) & 0xFFFFFFFF, ($l0 + 72) & 0xFFFFFFFF);
$t460 = __loadI64($l3 + 448);
$l6 = $t460;
$t461 = __loadI64($l3 + 440);
$l5 = $t461;
$t462 = __loadI64($l3 + 2240);
F69::run($l0, 4, $t462);
$t463 = ($l5 !== 1);
if ($t463) { break 10; }
$l11 = \unpack('e', \pack('q', $l6))[1];
} while (false);
$l8 = ($l7 & 1) ? (__fdiv($l8, (100.0))) : $l8;
$l8 = (($l8 < (0.0))) ? (0.0) : ((($l8 > (1.0))) ? (1.0) : $l8);
do {
$t464 = (($l1 & 1) === 0);
if ($t464) { break 1; }
$l9 = __fdiv(($l9 * (0.4)), (100.0));
} while (false);
$l9 = (($l9 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l9))[1]) & 9223372036854775807))) ? (0.0) : $l9) : (0.0);
$l10 = __fdiv(($l10 * (3.141592653589793)), (180.0));
$t465 = F323::run($l10);
$t466 = F332::run($l10);
F1557::run(($l3 + 416) & 0xFFFFFFFF, $l8, $l9 * $t465, $l9 * $t466);
$t467 = __loadF64($l3 + 416);
$t468 = __loadF64($l3 + 424);
$t469 = __loadF64($l3 + 432);
F1414::run(($l3 + 2536) & 0xFFFFFFFF, $t467, $t468, $t469, $l11);
$t470 = __loadI6432U($l3 + 2536);
$l6 = ($t470 << (8 & 63)) | 1;
break 11;
} while (false);
$t471 = __loadI328U($l3 + 2552);
$l7 = $t471;
$t472 = __loadF64($l3 + 2544);
$l8 = $t472;
F1048::run(($l3 + 2536) & 0xFFFFFFFF, ($l0 + 24) & 0xFFFFFFFF);
do {
$t473 = __loadI328U($l3 + 2536);
$t474 = ($t473 === 1);
if ($t474) { break 1; }
$t475 = __loadI64($l3 + 2288);
F69::run($l0, $l5, $t475);
break 9;
} while (false);
$t476 = __loadI328U($l3 + 2552);
$l1 = $t476;
$t477 = __loadF64($l3 + 2544);
$l9 = $t477;
F1048::run(($l3 + 2536) & 0xFFFFFFFF, ($l0 + 48) & 0xFFFFFFFF);
do {
$t478 = __loadI328U($l3 + 2536);
$t479 = ($t478 === 1);
if ($t479) { break 1; }
$t480 = __loadI64($l3 + 2288);
F69::run($l0, $l5, $t480);
break 9;
} while (false);
$t481 = __loadI328U($l3 + 2552);
$l2 = $t481;
$t482 = __loadF64($l3 + 2544);
$l10 = $t482;
do {
do {
$t483 = ($l5 === 4);
if ($t483) { break 1; }
$t484 = __loadI64($l3 + 2288);
F69::run($l0, $l5, $t484);
$l11 = 1.0;
break 2;
} while (false);
F1046::run(($l3 + 352) & 0xFFFFFFFF, ($l0 + 72) & 0xFFFFFFFF);
$t485 = __loadI64($l3 + 360);
$l6 = $t485;
$t486 = __loadI64($l3 + 352);
$l5 = $t486;
$t487 = __loadI64($l3 + 2288);
F69::run($l0, 4, $t487);
$t488 = ($l5 !== 1);
if ($t488) { break 9; }
$l11 = \unpack('e', \pack('q', $l6))[1];
} while (false);
$l8 = ($l7 & 1) ? (__fdiv($l8, (100.0))) : $l8;
$l12 = (($l8 > (1.0))) ? (1.0) : $l8;
$l0 = (int)(($l8 < (0.0)));
do {
$t489 = (($l1 & 1) === 0);
if ($t489) { break 1; }
$l9 = __fdiv(($l9 * (0.4)), (100.0));
} while (false);
$l8 = ($l0) ? (0.0) : $l12;
do {
$t490 = (($l2 & 1) === 0);
if ($t490) { break 1; }
$l10 = __fdiv(($l10 * (0.4)), (100.0));
} while (false);
F1557::run(($l3 + 328) & 0xFFFFFFFF, $l8, $l9, $l10);
$t491 = __loadF64($l3 + 328);
$t492 = __loadF64($l3 + 336);
$t493 = __loadF64($l3 + 344);
F1414::run(($l3 + 2536) & 0xFFFFFFFF, $t491, $t492, $t493, $l11);
$t494 = __loadI6432U($l3 + 2536);
$l6 = ($t494 << (8 & 63)) | 1;
break 10;
} while (false);
$t495 = __loadF64($l3 + 272);
$l8 = $t495;
F1048::run(($l3 + 2536) & 0xFFFFFFFF, ($l0 + 24) & 0xFFFFFFFF);
do {
$t496 = __loadI328U($l3 + 2536);
$t497 = ($t496 === 1);
if ($t497) { break 1; }
$t498 = __loadI64($l3 + 2336);
F69::run($l0, $l5, $t498);
break 8;
} while (false);
$t499 = __loadF64($l3 + 2544);
$l9 = $t499;
F1048::run(($l3 + 2536) & 0xFFFFFFFF, ($l0 + 48) & 0xFFFFFFFF);
do {
$t500 = __loadI328U($l3 + 2536);
$t501 = ($t500 === 1);
if ($t501) { break 1; }
$t502 = __loadI64($l3 + 2336);
F69::run($l0, $l5, $t502);
break 8;
} while (false);
$t503 = __loadF64($l3 + 2544);
$l10 = $t503;
do {
do {
$t504 = ($l5 === 4);
if ($t504) { break 1; }
$t505 = __loadI64($l3 + 2336);
F69::run($l0, $l5, $t505);
$l5 = 4278190080;
break 2;
} while (false);
$t506 = F1110::run(($l0 + 72) & 0xFFFFFFFF);
$l5 = $t506;
$t507 = __loadI64($l3 + 2336);
F69::run($l0, 4, $t507);
$t508 = (($l5 & 255) !== 1);
if ($t508) { break 8; }
$l5 = ($l5 << (16 & 63)) & 4278190080;
} while (false);
F1548::run(($l3 + 240) & 0xFFFFFFFF, $l8, __fdiv($l9, (100.0)), __fdiv($l10, (100.0)));
$t509 = __loadF64($l3 + 240);
$t510 = F1049::run($t509 * (255.0));
$l0 = $t510;
$t511 = __loadF64($l3 + 248);
$t512 = F1049::run($t511 * (255.0));
$l7 = $t512;
$t513 = __loadF64($l3 + 256);
$t514 = F1049::run($t513 * (255.0));
$l6 = (((($l5 | (($t514 & 255) << (16 & 63))) | (($l7 & 255) << (8 & 63))) | ($l0 & 255)) << (8 & 63)) | 1;
break 9;
} while (false);
$t515 = __loadF64($l3 + 168);
$l8 = $t515;
F1048::run(($l3 + 2536) & 0xFFFFFFFF, ($l0 + 24) & 0xFFFFFFFF);
do {
$t516 = __loadI328U($l3 + 2536);
$t517 = ($t516 === 1);
if ($t517) { break 1; }
$t518 = __loadI64($l3 + 2384);
F69::run($l0, $l5, $t518);
break 7;
} while (false);
$t519 = __loadF64($l3 + 2544);
$l9 = $t519;
F1048::run(($l3 + 2536) & 0xFFFFFFFF, ($l0 + 48) & 0xFFFFFFFF);
do {
$t520 = __loadI328U($l3 + 2536);
$t521 = ($t520 === 1);
if ($t521) { break 1; }
$t522 = __loadI64($l3 + 2384);
F69::run($l0, $l5, $t522);
break 7;
} while (false);
$t523 = __loadF64($l3 + 2544);
$l10 = $t523;
do {
do {
$t524 = ($l5 !== 3);
if ($t524) { break 1; }
$t525 = __loadI64($l3 + 2384);
F69::run($l0, 3, $t525);
$l5 = 4278190080;
break 2;
} while (false);
$t526 = F1110::run(($l0 + 72) & 0xFFFFFFFF);
$l6 = $t526;
$t527 = __loadI64($l3 + 2384);
F69::run($l0, $l5, $t527);
$t528 = (($l6 & 255) !== 1);
if ($t528) { break 7; }
$l5 = ($l6 << (16 & 63)) & 4278190080;
} while (false);
F1546::run(($l3 + 136) & 0xFFFFFFFF, $l8, __fdiv($l9, (100.0)), __fdiv($l10, (100.0)));
$t529 = __loadF64($l3 + 136);
$t530 = F1049::run($t529 * (255.0));
$l0 = $t530;
$t531 = __loadF64($l3 + 144);
$t532 = F1049::run($t531 * (255.0));
$l7 = $t532;
$t533 = __loadF64($l3 + 152);
$t534 = F1049::run($t533 * (255.0));
$l6 = (((($l5 | (($t534 & 255) << (16 & 63))) | (($l7 & 255) << (8 & 63))) | ($l0 & 255)) << (8 & 63)) | 1;
break 8;
} while (false);
do {
$t535 = F1047::run(($l0 + 24) & 0xFFFFFFFF);
$l4 = $t535;
$t536 = (($l4 & 255) === 1);
if ($t536) { break 1; }
$t537 = __loadI64($l3 + 2432);
F69::run($l0, $l5, $t537);
break 6;
} while (false);
do {
$t538 = F1047::run(($l0 + 48) & 0xFFFFFFFF);
$l13 = $t538;
$t539 = (($l13 & 255) === 1);
if ($t539) { break 1; }
$t540 = __loadI64($l3 + 2432);
F69::run($l0, $l5, $t540);
break 6;
} while (false);
do {
do {
$t541 = ($l5 !== 3);
if ($t541) { break 1; }
$t542 = __loadI64($l3 + 2432);
F69::run($l0, 3, $t542);
$l5 = 4278190080;
break 2;
} while (false);
$t543 = F1110::run(($l0 + 72) & 0xFFFFFFFF);
$l14 = $t543;
$t544 = __loadI64($l3 + 2432);
F69::run($l0, $l5, $t544);
$t545 = (($l14 & 255) !== 1);
if ($t545) { break 6; }
$l5 = ($l14 << (16 & 63)) & 4278190080;
} while (false);
$l6 = $l6 | ((($l5 | (($l13 << (8 & 63)) & 16711680)) | ($l4 & 65280)) << (8 & 63));
break 7;
} while (false);
do {
$t546 = F1712::run(($l3 + 2464) & 0xFFFFFFFF, 2);
$l13 = $t546;
$t547 = (($l13 & 255) === 1);
if ($t547) { break 1; }
$t548 = ($l5 < 1);
if ($t548) { break 7; }
F61::run(($l3 + 2464) & 0xFFFFFFFF);
break 7;
} while (false);
do {
do {
do {
$t549 = F1712::run(($l3 + 2464) & 0xFFFFFFFF, 4);
$l15 = $t549;
$t550 = (($l15 & 255) !== 1);
if ($t550) { break 1; }
$t551 = F1712::run(($l3 + 2464) & 0xFFFFFFFF, 6);
$l14 = $t551;
$t552 = ($l5 >= 1);
if ($t552) { break 2; }
break 3;
} while (false);
$t553 = ($l5 < 1);
if ($t553) { break 8; }
F61::run(($l3 + 2464) & 0xFFFFFFFF);
break 8;
} while (false);
F61::run(($l3 + 2464) & 0xFFFFFFFF);
} while (false);
$t554 = (($l14 & 255) !== 1);
if ($t554) { break 6; }
$l6 = $l4 | ((((($l14 << (16 & 63)) & 4278190080) | (($l15 << (8 & 63)) & 16711680)) | ($l13 & 65280)) << (8 & 63));
break 6;
} while (false);
do {
do {
do {
$t555 = F1712::run(($l3 + 2464) & 0xFFFFFFFF, 2);
$l14 = $t555;
$t556 = (($l14 & 255) !== 1);
if ($t556) { break 1; }
$t557 = F1712::run(($l3 + 2464) & 0xFFFFFFFF, 4);
$l13 = $t557;
$t558 = ($l5 >= 1);
if ($t558) { break 2; }
break 3;
} while (false);
$t559 = ($l5 < 1);
if ($t559) { break 7; }
F61::run(($l3 + 2464) & 0xFFFFFFFF);
break 7;
} while (false);
F61::run(($l3 + 2464) & 0xFFFFFFFF);
} while (false);
$t560 = (($l13 & 255) !== 1);
if ($t560) { break 5; }
$l6 = (((((((((($l13 & 0xFFFFFFFF)) << (8 & 31)) & 0xFFFFFFFF) & 16711680) | ((($l14 & 0xFFFFFFFF)) & 65280)) | ((($l4 & 0xFFFFFFFF)) >> (8 & 31))) | 4278190080)) << (8 & 63)) | 1;
break 5;
} while (false);
do {
$t561 = __loadI328U((($l7 + 1) & 0xFFFFFFFF));
$t562 = F1591::run($t561);
$l4 = $t562;
$t563 = (($l4 & 255) === 1);
if ($t563) { break 1; }
$l6 = 0;
$t564 = ($l5 < 1);
if ($t564) { break 5; }
F61::run(($l3 + 2464) & 0xFFFFFFFF);
break 5;
} while (false);
do {
do {
do {
$l0 = (($l5 < -6917529027641081856)) ? (($l3 + 2464) & 0xFFFFFFFF) : $l0;
$t565 = __loadI328U((($l0 + 2) & 0xFFFFFFFF));
$t566 = F1591::run($t565);
$l13 = $t566;
$t567 = (($l13 & 255) !== 1);
if ($t567) { break 1; }
$t568 = __loadI328U((($l0 + 3) & 0xFFFFFFFF));
$l0 = $t568;
$t569 = ($l5 >= 1);
if ($t569) { break 2; }
break 3;
} while (false);
$l6 = 0;
$t570 = ($l5 < 1);
if ($t570) { break 6; }
F61::run(($l3 + 2464) & 0xFFFFFFFF);
break 6;
} while (false);
F61::run(($l3 + 2464) & 0xFFFFFFFF);
} while (false);
$t571 = F1591::run($l0);
$l5 = $t571;
$t572 = (($l5 & 255) !== 1);
if ($t572) { break 2; }
do {
do {
do {
do {
$l0 = __mul32((((__shru64($l6, 8)) & 0xFFFFFFFF)), 17);
$t573 = $l0 >> (8 & 31);
if ($t573) { break 1; }
$l7 = __mul32((((__shru64($l4, 8)) & 0xFFFFFFFF)), 17);
$t574 = $l7 >> (8 & 31);
if ($t574) { break 2; }
$l1 = __mul32((((__shru64($l13, 8)) & 0xFFFFFFFF)), 17);
$t575 = $l1 >> (8 & 31);
if ($t575) { break 3; }
$l2 = __mul32((((__shru64($l5, 8)) & 0xFFFFFFFF)), 17);
$t576 = $l2 >> (8 & 31);
if ($t576) { break 4; }
$l6 = (((((($l2 & 255) << (24 & 63)) | (($l1 & 255) << (16 & 63))) | (($l7 & 255) << (8 & 63))) | ($l0 & 255)) << (8 & 63)) | 1;
break 8;
} while (false);
F38::run(822750458, 196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(822750458, 199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(822750458, 202);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(822750458, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t577 = __loadI328U((($l7 + 1) & 0xFFFFFFFF));
$t578 = F1591::run($t577);
$l4 = $t578;
$t579 = (($l4 & 255) !== 1);
if ($t579) { break 1; }
$t580 = __loadI328U(((((($l5 < -6917529027641081856)) ? (($l3 + 2464) & 0xFFFFFFFF) : $l0) + 2) & 0xFFFFFFFF));
$l0 = $t580;
$t581 = ($l5 >= 1);
if ($t581) { break 2; }
break 3;
} while (false);
$l6 = 0;
$t582 = ($l5 < 1);
if ($t582) { break 5; }
F61::run(($l3 + 2464) & 0xFFFFFFFF);
break 5;
} while (false);
F61::run(($l3 + 2464) & 0xFFFFFFFF);
} while (false);
$t583 = F1591::run($l0);
$l5 = $t583;
$t584 = (($l5 & 255) === 1);
if ($t584) { break 2; }
} while (false);
$l6 = 0;
break 2;
} while (false);
do {
$l0 = __mul32((((__shru64($l6, 8)) & 0xFFFFFFFF)), 17);
$t585 = (($l0 >> (8 & 31)) === 0);
if ($t585) { break 1; }
F38::run(822750458, 151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = __mul32((((__shru64($l4, 8)) & 0xFFFFFFFF)), 17);
$t586 = $l7 >> (8 & 31);
if ($t586) { break 2; }
$l1 = __mul32((((__shru64($l5, 8)) & 0xFFFFFFFF)), 17);
$t587 = $l1 >> (8 & 31);
if ($t587) { break 3; }
$l6 = ((((($l1 & 255) << (16 & 63)) | (($l7 & 255) << (8 & 63))) | ($l0 & 255)) << (8 & 63)) | 1095216660481;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 2560) & 0xFFFFFFFF;
$s0 = $l6;
return $s0;
} while (false);
F38::run(822750458, 154);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(822750458, 157);
throw new \RuntimeException('wasm trap: unreachable');
}
}
