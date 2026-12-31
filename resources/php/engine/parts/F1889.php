<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1889 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l4 = ($__bloodpdfEngineG0 - 2976) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
do {
$t0 = ($l3 > 15);
if ($t0) { break 1; }
F59::run(($l4 + 1784) & 0xFFFFFFFF, $l1);
__storeI64($l4 + 2816, 0);
__storeI64($l4 + 2808, 4);
$l5 = 0;
__storeI32($l4 + 2804, 0);
__storeI32($l4 + 2800, 267818);
$t1 = __loadI64($l4 + 1800);
$l6 = $t1;
__storeI64($l4 + 2968, $l6);
$t2 = __loadI64($l4 + 1792);
$l7 = $t2;
__storeI64($l4 + 2960, $l7);
$t3 = __loadI32($l4 + 1788);
__storeI32($l4 + 2956, $t3);
$t4 = __loadI32($l4 + 1784);
$l1 = $t4;
__storeI32($l4 + 2952, $l1);
do {
do {
$t5 = F165::run(($l4 + 2952) & 0xFFFFFFFF, ($l4 + 2800) & 0xFFFFFFFF);
$t6 = (($t5 & 1) === 0);
if ($t6) { break 1; }
$l8 = (int)(($l6 < -6917529027641081856));
$l7 = ($l8) ? ((__shru64($l6, 56)) & 31) : $l7;
$t7 = __ltu64($l7, 5);
if ($t7) { break 1; }
$t8 = __loadI648U((($l8) ? ((($l4 + 2952) & 0xFFFFFFFF) | 4) : (($l1 + 4) & 0xFFFFFFFF)));
$l9 = $t8;
$t9 = __ltu64(32, $l9);
if ($t9) { break 1; }
$t10 = (((__shru64(4294981120, $l9)) & 0xFFFFFFFF)) & 1;
if ($t10) { break 2; }
} while (false);
$t11 = ($l6 < 1);
if ($t11) { break 2; }
F61::run(($l4 + 2952) & 0xFFFFFFFF);
break 2;
} while (false);
F78::run(($l4 + 1760) & 0xFFFFFFFF, ($l4 + 2952) & 0xFFFFFFFF, 4, $l7);
$t12 = __loadI64($l4 + 1776);
$l6 = $t12;
__storeI64($l4 + 2792, $l6);
$t13 = __loadI64($l4 + 1768);
__storeI64($l4 + 2784, $t13);
$t14 = __loadI64($l4 + 1760);
__storeI64($l4 + 2776, $t14);
do {
$t15 = __loadI64($l4 + 2968);
$t16 = ($t15 < 1);
if ($t16) { break 1; }
F61::run(($l4 + 2952) & 0xFFFFFFFF);
} while (false);
F59::run(($l4 + 1736) & 0xFFFFFFFF, ($l4 + 2776) & 0xFFFFFFFF);
$t17 = __loadI64($l4 + 1752);
$l7 = $t17;
__storeI64($l4 + 2944, $l7);
$t18 = __loadI64($l4 + 1744);
__storeI64($l4 + 2936, $t18);
$t19 = __loadI64($l4 + 1736);
__storeI64($l4 + 2928, $t19);
do {
$t20 = ($l6 < 1);
if ($t20) { break 1; }
F61::run(($l4 + 2776) & 0xFFFFFFFF);
} while (false);
F687::run(($l4 + 2904) & 0xFFFFFFFF, ($l4 + 2928) & 0xFFFFFFFF, 47);
do {
$t21 = ($l7 < 1);
if ($t21) { break 1; }
F61::run(($l4 + 2928) & 0xFFFFFFFF);
} while (false);
$t22 = __loadI32($l4 + 2904);
$l1 = $t22;
do {
$t23 = __loadI64($l4 + 2912);
$l6 = $t23;
$t24 = __ltu64(-3, (__add64($l6, -3)));
if ($t24) { break 1; }
$t25 = __loadI64($l4 + 2920);
F69::run($l1, $l6, $t25);
break 2;
} while (false);
F64::run(($l4 + 2880) & 0xFFFFFFFF, $l1);
$t26 = __loadI32($l4 + 2880);
$l8 = $t26;
do {
$t27 = __loadI64($l4 + 2888);
$l7 = $t27;
$t28 = __ltu64(3, $l7);
if ($t28) { break 1; }
$t29 = __loadI64($l4 + 2896);
F69::run($l8, $l7, $t29);
$t30 = __loadI64($l4 + 2920);
F69::run($l1, $l6, $t30);
break 2;
} while (false);
do {
$t31 = F1556::run($l8, $l2, ($l3 + 1) & 0xFFFFFFFF);
$l9 = $t31;
$t32 = (($l9 & 255) === 1);
if ($t32) { break 1; }
$t33 = __loadI64($l4 + 2896);
F69::run($l8, $l7, $t33);
$t34 = __loadI64($l4 + 2920);
F69::run($l1, $l6, $t34);
break 2;
} while (false);
$l10 = ((__shru64($l9, 8)) & 0xFFFFFFFF);
$l2 = ($l8 + 24) & 0xFFFFFFFF;
$l9 = __add64($l7, -1);
$l5 = 0;
$l1 = 0;
$l11 = 0;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = ($l9 === $l6);
if ($t35) { break 2; }
$l3 = ($l2 + $l5) & 0xFFFFFFFF;
$t36 = __loadI64($l3 + 16);
$l7 = $t36;
__storeI64($l4 + 2768, $l7);
$t37 = __loadI64($l3 + 8);
__storeI64($l4 + 2760, $t37);
$t38 = __loadI64($l3);
__storeI64($l4 + 2752, $t38);
do {
do {
$t39 = ($l7 > 0);
if ($t39) { break 1; }
$t40 = ($l7 !== -5764607523034234880);
if ($t40) { break 2; }
} while (false);
F179::run(($l4 + 2752) & 0xFFFFFFFF);
} while (false);
do {
$t41 = __ltu64($l6, $l11);
if ($t41) { break 1; }
F68::run(($l4 + 1720) & 0xFFFFFFFF, $l1, $l6, $l11, 24, 545016983);
$t42 = __loadI32($l4 + 1720);
$l1 = $t42;
$t43 = __loadI64($l4 + 1728);
$l11 = $t43;
} while (false);
$l3 = ($l1 + $l5) & 0xFFFFFFFF;
$t44 = __loadI64($l4 + 2768);
__storeI64($l3 + 16, $t44);
$t45 = __loadI64($l4 + 2760);
__storeI64($l3 + 8, $t45);
$t46 = __loadI64($l4 + 2752);
__storeI64($l3, $t46);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 1;
}
} while (false);
$t47 = __loadI32($l4 + 2880);
$t48 = __loadI64($l4 + 2888);
$t49 = __loadI64($l4 + 2896);
F69::run($t47, $t48, $t49);
$t50 = __loadI32($l4 + 2904);
$l5 = $t50;
do {
do {
do {
$t51 = __loadI64($l4 + 2912);
$l6 = $t51;
$t52 = ($l6 === 2);
if ($t52) { break 1; }
$t53 = __loadI64($l4 + 2920);
F69::run($l5, $l6, $t53);
$l5 = 0;
break 2;
} while (false);
F59::run(($l4 + 1696) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
$t54 = __loadI64($l4 + 1712);
$l6 = $t54;
__storeI64($l4 + 2872, $l6);
$t55 = __loadI64($l4 + 1704);
$l7 = $t55;
__storeI64($l4 + 2864, $l7);
$t56 = __loadI64($l4 + 1696);
__storeI64($l4 + 2856, $t56);
$t57 = __loadI64($l4 + 2920);
F69::run($l5, 2, $t57);
$t58 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $l7) === 0);
if ($t58) { break 2; }
$t59 = __loadI64($l4 + 2872);
__storeI64($l4 + 2847, $t59);
$t60 = __loadI64($l4 + 2864);
__storeI64($l4 + 2839, $t60);
$t61 = __loadI64($l4 + 2856);
__storeI64($l4 + 2831, $t61);
$l5 = 1;
} while (false);
__storeI328($l4 + 2624, $l5);
__storeI64($l4 + 2616, $l11);
__storeI64($l4 + 2608, $l9);
__storeI32($l4 + 2604, 0);
__storeI32($l4 + 2600, $l1);
__storeI32($l4 + 2592, $l10);
$t62 = __loadI64($l4 + 2824);
__storeI64($l4 + 2625, $t62);
$t63 = __loadI64($l4 + 2832);
__storeI64($l4 + 2633, $t63);
$t64 = __loadI64($l4 + 2840);
__storeI64($l4 + 2641, $t64);
$t65 = __loadI64($l4 + 2847);
__storeI64($l4 + 2648, $t65);
$l5 = 1;
break 2;
} while (false);
do {
$t66 = ($l6 < 1);
if ($t66) { break 1; }
F61::run(($l4 + 2856) & 0xFFFFFFFF);
} while (false);
F69::run($l1, $l9, $l11);
$l5 = 0;
} while (false);
__storeI328($l4 + 2584, $l5);
__copy($__bloodpdfEngineM, ($l4 + 1808) & 0xFFFFFFFF, ($l4 + 2584) & 0xFFFFFFFF, 72);
F1890::run(($l4 + 1808) & 0xFFFFFFFF, ($l4 + 2584) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
do {
do {
$t67 = __loadI328U($l4 + 1808);
$t68 = ($t67 === 0);
if ($t68) { break 1; }
$t69 = __loadI32($l4 + 2600);
$l5 = $t69;
__storeI64($l4 + 2600, 0);
$t70 = __loadI64($l4 + 2608);
$l6 = $t70;
__storeI64($l4 + 2608, 0);
$t71 = __loadI64($l4 + 2616);
$l7 = $t71;
__storeI64($l4 + 2616, 0);
$t72 = __loadI64($l4 + 2624);
__storeI64($l4 + 2552, $t72);
$t73 = __loadI64($l4 + 2632);
__storeI64($l4 + 2560, $t73);
$t74 = __loadI64($l4 + 2640);
__storeI64($l4 + 2568, $t74);
$t75 = __loadI64($l4 + 2648);
__storeI64($l4 + 2576, $t75);
__storeI64($l4 + 2632, 0);
__storeI64($l4 + 2640, 0);
__storeI64($l4 + 2648, 0);
__storeI64($l4 + 2624, 0);
$t76 = __loadI328U($l4 + 2595);
$l12 = __fdiv(((float)$t76), (255.0));
$t77 = __loadI328U($l4 + 2594);
$l13 = (float)$t77;
$l14 = __fdiv($l13, (255.0));
$t78 = __loadI328U($l4 + 2593);
$l15 = (float)$t78;
$l16 = __fdiv($l15, (255.0));
$t79 = __loadI328U($l4 + 2592);
$l17 = (float)$t79;
$l18 = __fdiv($l17, (255.0));
$t80 = (($l0 & 255) !== 7);
if ($t80) { break 3; }
$t81 = ($l6 === 4);
if ($t81) { break 2; }
$t82 = __loadI328U($l4 + 2552);
$t83 = ($t82 !== 1);
if ($t83) { break 6; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
break 6;
} while (false);
$l6 = 0;
$t84 = __loadI328U($l4 + 2584);
$t85 = ($t84 !== 1);
if ($t85) { break 7; }
F1891::run(($l4 + 2584) & 0xFFFFFFFF);
break 7;
} while (false);
__storeI64($l4 + 2424, 0);
__storeI64($l4 + 2416, 78);
__storeI32($l4 + 2412, 0);
__storeI32($l4 + 2408, 299952);
do {
$t86 = F58::run(($l4 + 2408) & 0xFFFFFFFF, $l5);
$l3 = $t86;
$t87 = (__s32($l3) > __s32(4294967295));
if ($t87) { break 1; }
do {
$t88 = __loadI328U($l4 + 2552);
$t89 = ($t88 !== 1);
if ($t89) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
F69::run($l5, 4, $l7);
break 6;
} while (false);
$l0 = 272341;
$l1 = 269549;
$l2 = 266781;
do {
do {
do {
$t90 = $l3;
if ($t90 === 0) { break 3; } elseif ($t90 === 1) { break 1; } else { break 2; }
} while (false);
$t91 = F1415::run($l18);
$l18 = $t91;
$t92 = F1415::run($l16);
$l16 = $t92;
$t93 = F1415::run($l14);
$l14 = $t93;
break 2;
} while (false);
do {
$t94 = (($l3 & 2147483646) !== 6);
if ($t94) { break 1; }
$t95 = F1415::run($l18);
$t96 = F1415::run($l16);
$t97 = F1415::run($l14);
F1554::run(($l4 + 240) & 0xFFFFFFFF, $t95, $t96, $t97);
$l0 = 262892;
$l1 = 263119;
$l2 = 263293;
$t98 = __loadF64($l4 + 256);
$l14 = $t98;
$t99 = __loadF64($l4 + 248);
$l16 = $t99;
$t100 = __loadF64($l4 + 240);
$l18 = $t100;
break 2;
} while (false);
do {
$t101 = ($l3 !== 8);
if ($t101) { break 1; }
$t102 = F1415::run($l18);
$t103 = F1415::run($l16);
$t104 = F1415::run($l14);
F1554::run(($l4 + 288) & 0xFFFFFFFF, $t102, $t103, $t104);
$t105 = __loadF64($l4 + 288);
$t106 = __loadF64($l4 + 296);
$t107 = __loadF64($l4 + 304);
F1561::run(($l4 + 264) & 0xFFFFFFFF, $t105, $t106, $t107);
$l0 = 262892;
$l1 = 263119;
$l2 = 263293;
$t108 = __loadF64($l4 + 280);
$l14 = $t108;
$t109 = __loadF64($l4 + 272);
$l16 = $t109;
$t110 = __loadF64($l4 + 264);
$l18 = $t110;
break 2;
} while (false);
$t111 = ($l3 <= 5);
if ($t111) { break 1; }
$l0 = 262892;
$l1 = 263119;
$l2 = 263293;
} while (false);
F68::run(($l4 + 224) & 0xFFFFFFFF, 0, 3, 0, 24, 297781247);
$t112 = __loadI64($l4 + 232);
$l6 = $t112;
$t113 = __loadI32($l4 + 224);
$l3 = $t113;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 1);
__storeI32($l3 + 4, 0);
__storeI32($l3, $l2);
__storeI64((($l3 + 88) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 80) & 0xFFFFFFFF), 5);
__storeI32((($l3 + 76) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 72) & 0xFFFFFFFF), 272458);
__storeI64((($l3 + 64) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 56) & 0xFFFFFFFF), 1);
__storeI32((($l3 + 52) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 48) & 0xFFFFFFFF), $l0);
__storeI64((($l3 + 40) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 32) & 0xFFFFFFFF), 1);
__storeI32((($l3 + 28) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 24) & 0xFFFFFFFF), $l1);
F68::run(($l4 + 208) & 0xFFFFFFFF, 0, 3, 0, 8, 297781247);
$t114 = __loadI64($l4 + 208);
$l9 = $t114;
$l0 = ($l9 & 0xFFFFFFFF);
__storeF64($l0, $l18);
__storeF64((($l0 + 24) & 0xFFFFFFFF), $l12);
__storeF64((($l0 + 16) & 0xFFFFFFFF), $l14);
__storeF64((($l0 + 8) & 0xFFFFFFFF), $l16);
F1045::run(($l4 + 184) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, $l3, $l0);
$t115 = __loadI64($l4 + 200);
$l11 = $t115;
__storeI64($l4 + 2544, $l11);
$t116 = __loadI64($l4 + 192);
__storeI64($l4 + 2536, $t116);
$t117 = __loadI64($l4 + 184);
__storeI64($l4 + 2528, $t117);
F1045::run(($l4 + 160) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF, $l3, $l0);
$t118 = __loadI64($l4 + 176);
$l19 = $t118;
__storeI64($l4 + 2520, $l19);
$t119 = __loadI64($l4 + 168);
__storeI64($l4 + 2512, $t119);
$t120 = __loadI64($l4 + 160);
__storeI64($l4 + 2504, $t120);
F1045::run(($l4 + 136) & 0xFFFFFFFF, ($l5 + 72) & 0xFFFFFFFF, $l3, $l0);
$t121 = __loadI64($l4 + 152);
$l20 = $t121;
__storeI64($l4 + 2496, $l20);
$t122 = __loadI64($l4 + 144);
__storeI64($l4 + 2488, $t122);
$t123 = __loadI64($l4 + 136);
__storeI64($l4 + 2480, $t123);
F1044::run(($l4 + 120) & 0xFFFFFFFF, ($l4 + 2552) & 0xFFFFFFFF, $l12, $l3, $l0);
$t124 = __loadI64($l4 + 128);
$l21 = $t124;
$t125 = __loadI64($l4 + 120);
$l22 = $t125;
F70::run($l9 & 4294967295);
F69::run($l3, 4, $l6);
do {
$t126 = __loadI328U($l4 + 2552);
$t127 = ($t126 !== 1);
if ($t127) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
do {
$t128 = ($l22 !== 1);
if ($t128) { break 1; }
__storeI64($l4 + 2460, 0);
__storeI32($l4 + 2456, 309776);
__storeI64($l4 + 2468, 0);
__storeI32($l4 + 2476, 0);
F300::run($l5, ($l4 + 2456) & 0xFFFFFFFF);
F69::run($l5, 4, $l7);
$t129 = __loadI64($l4 + 2464);
$l6 = $t129;
$t130 = __loadI64($l4 + 2472);
$l7 = $t130;
$t131 = ($l7 < 1);
if ($t131) { break 3; }
$t132 = !__ltu64($l6, $l7);
if ($t132) { break 3; }
$t133 = __loadI32($l4 + 2456);
__storeI328((($t133 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l6 = __add64($l6, 1);
break 4;
} while (false);
do {
$t134 = ($l20 < 1);
if ($t134) { break 1; }
F61::run(($l4 + 2480) & 0xFFFFFFFF);
} while (false);
do {
$t135 = ($l19 < 1);
if ($t135) { break 1; }
F61::run(($l4 + 2504) & 0xFFFFFFFF);
} while (false);
do {
$t136 = ($l11 < 1);
if ($t136) { break 1; }
F61::run(($l4 + 2528) & 0xFFFFFFFF);
} while (false);
F69::run($l5, 4, $l7);
break 5;
} while (false);
do {
$t137 = ($l6 === 3);
if ($t137) { break 1; }
$t138 = __loadI328U($l4 + 2552);
$t139 = ($t138 !== 1);
if ($t139) { break 4; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
break 4;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t140 = $l0 & 255;
if ($t140 === 0) { break 1; } elseif ($t140 === 1) { break 2; } elseif ($t140 === 2) { break 3; } elseif ($t140 === 3) { break 4; } elseif ($t140 === 4) { break 5; } elseif ($t140 === 5) { break 6; } elseif ($t140 === 6) { break 7; } else { break 1; }
} while (false);
F68::run(($l4 + 416) & 0xFFFFFFFF, 0, 3, 0, 24, 297781247);
$t141 = __loadI64($l4 + 424);
$l11 = $t141;
$t142 = __loadI32($l4 + 416);
$l3 = $t142;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 1);
__storeI32($l3 + 4, 0);
__storeI32($l3, 266781);
__storeI64((($l3 + 88) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 80) & 0xFFFFFFFF), 5);
__storeI32((($l3 + 76) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 72) & 0xFFFFFFFF), 272458);
__storeI64((($l3 + 64) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 56) & 0xFFFFFFFF), 1);
__storeI32((($l3 + 52) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 48) & 0xFFFFFFFF), 272341);
__storeI64((($l3 + 40) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 32) & 0xFFFFFFFF), 1);
__storeI32((($l3 + 28) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 24) & 0xFFFFFFFF), 269549);
F68::run(($l4 + 400) & 0xFFFFFFFF, 0, 3, 0, 8, 297781247);
$t143 = __loadI64($l4 + 400);
$l9 = $t143;
$l0 = ($l9 & 0xFFFFFFFF);
__storeF64($l0, $l17);
__storeF64((($l0 + 24) & 0xFFFFFFFF), $l12);
__storeF64((($l0 + 16) & 0xFFFFFFFF), $l13);
__storeF64((($l0 + 8) & 0xFFFFFFFF), $l15);
F1045::run(($l4 + 376) & 0xFFFFFFFF, $l5, $l3, $l0);
$t144 = __loadI64($l4 + 392);
$l19 = $t144;
__storeI64($l4 + 2376, $l19);
$t145 = __loadI64($l4 + 384);
__storeI64($l4 + 2368, $t145);
$t146 = __loadI64($l4 + 376);
__storeI64($l4 + 2360, $t146);
$t147 = F1047::run(($l4 + 2360) & 0xFFFFFFFF);
$l6 = $t147;
do {
$t148 = ($l19 < 1);
if ($t148) { break 1; }
F61::run(($l4 + 2360) & 0xFFFFFFFF);
} while (false);
do {
$t149 = (($l6 & 255) !== 1);
if ($t149) { break 1; }
F1045::run(($l4 + 352) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, $l3, $l0);
$t150 = __loadI64($l4 + 368);
$l20 = $t150;
__storeI64($l4 + 2352, $l20);
$t151 = __loadI64($l4 + 360);
__storeI64($l4 + 2344, $t151);
$t152 = __loadI64($l4 + 352);
__storeI64($l4 + 2336, $t152);
$t153 = F1047::run(($l4 + 2336) & 0xFFFFFFFF);
$l19 = $t153;
do {
$t154 = ($l20 < 1);
if ($t154) { break 1; }
F61::run(($l4 + 2336) & 0xFFFFFFFF);
} while (false);
do {
$t155 = (($l19 & 255) !== 1);
if ($t155) { break 1; }
F1045::run(($l4 + 328) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF, $l3, $l0);
$t156 = __loadI64($l4 + 344);
$l20 = $t156;
__storeI64($l4 + 2328, $l20);
$t157 = __loadI64($l4 + 336);
__storeI64($l4 + 2320, $t157);
$t158 = __loadI64($l4 + 328);
__storeI64($l4 + 2312, $t158);
F69::run($l5, 3, $l7);
$t159 = F1047::run(($l4 + 2312) & 0xFFFFFFFF);
$l7 = $t159;
do {
$t160 = ($l20 < 1);
if ($t160) { break 1; }
F61::run(($l4 + 2312) & 0xFFFFFFFF);
} while (false);
do {
$t161 = (($l7 & 255) !== 1);
if ($t161) { break 1; }
F1044::run(($l4 + 312) & 0xFFFFFFFF, ($l4 + 2552) & 0xFFFFFFFF, $l12, $l3, $l0);
$t162 = __loadI64($l4 + 320);
$l22 = $t162;
$t163 = __loadI64($l4 + 312);
$l20 = $t163;
F70::run($l9 & 4294967295);
F69::run($l3, 4, $l11);
do {
$t164 = __loadI328U($l4 + 2552);
$t165 = ($t164 !== 1);
if ($t165) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
$t166 = ($l20 !== 1);
if ($t166) { break 13; }
$t167 = F1049::run((\unpack('e', \pack('q', $l22))[1]) * (255.0));
$l6 = $l6 | ((((($t167 & 255) << (24 & 63)) | (($l7 << (8 & 63)) & 16711680)) | ($l19 & 65280)) << (8 & 63));
break 14;
} while (false);
F70::run($l9 & 4294967295);
F69::run($l3, 4, $l11);
$l6 = 0;
$t168 = __loadI328U($l4 + 2552);
$t169 = ($t168 !== 1);
if ($t169) { break 13; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
break 13;
} while (false);
F70::run($l9 & 4294967295);
F69::run($l3, 4, $l11);
do {
$t170 = __loadI328U($l4 + 2552);
$t171 = ($t170 !== 1);
if ($t171) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
F69::run($l5, 3, $l7);
break 11;
} while (false);
F70::run($l9 & 4294967295);
F69::run($l3, 4, $l11);
do {
$t172 = __loadI328U($l4 + 2552);
$t173 = ($t172 !== 1);
if ($t173) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
F69::run($l5, 3, $l7);
break 10;
} while (false);
F1559::run(($l4 + 592) & 0xFFFFFFFF, $l18, $l16, $l14);
$t174 = __loadF64($l4 + 600);
$l14 = $t174;
$t175 = __loadF64($l4 + 608);
$l16 = $t175;
$t176 = __loadF64($l4 + 592);
$l18 = $t176;
F68::run(($l4 + 576) & 0xFFFFFFFF, 0, 3, 0, 24, 297781247);
$t177 = __loadI64($l4 + 584);
$l9 = $t177;
$t178 = __loadI32($l4 + 576);
$l3 = $t178;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 1);
__storeI32($l3 + 4, 0);
__storeI32($l3, 269314);
__storeI64((($l3 + 88) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 80) & 0xFFFFFFFF), 5);
__storeI32((($l3 + 76) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 72) & 0xFFFFFFFF), 272458);
__storeI64((($l3 + 64) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 56) & 0xFFFFFFFF), 1);
__storeI32((($l3 + 52) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 48) & 0xFFFFFFFF), 268463);
__storeI64((($l3 + 40) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 32) & 0xFFFFFFFF), 1);
__storeI32((($l3 + 28) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 24) & 0xFFFFFFFF), 266001);
F68::run(($l4 + 560) & 0xFFFFFFFF, 0, 3, 0, 8, 297781247);
$t179 = __loadI64($l4 + 560);
$l6 = $t179;
$l0 = ($l6 & 0xFFFFFFFF);
__storeF64($l0, $l18);
__storeF64((($l0 + 24) & 0xFFFFFFFF), $l12);
__storeF64((($l0 + 16) & 0xFFFFFFFF), $l16 * (100.0));
__storeF64((($l0 + 8) & 0xFFFFFFFF), $l14 * (100.0));
F1045::run(($l4 + 536) & 0xFFFFFFFF, $l5, $l3, $l0);
$t180 = __loadI64($l4 + 552);
$l11 = $t180;
__storeI64($l4 + 2304, $l11);
$t181 = __loadI64($l4 + 544);
__storeI64($l4 + 2296, $t181);
$t182 = __loadI64($l4 + 536);
__storeI64($l4 + 2288, $t182);
F81::run(($l4 + 520) & 0xFFFFFFFF, ($l4 + 2288) & 0xFFFFFFFF);
$t183 = __loadI64($l4 + 528);
$l20 = $t183;
$t184 = __loadI64($l4 + 520);
$l19 = $t184;
do {
$t185 = ($l11 < 1);
if ($t185) { break 1; }
F61::run(($l4 + 2288) & 0xFFFFFFFF);
} while (false);
do {
$t186 = ($l19 !== 1);
if ($t186) { break 1; }
F1045::run(($l4 + 496) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, $l3, $l0);
$t187 = __loadI64($l4 + 512);
$l11 = $t187;
__storeI64($l4 + 2280, $l11);
$t188 = __loadI64($l4 + 504);
__storeI64($l4 + 2272, $t188);
$t189 = __loadI64($l4 + 496);
__storeI64($l4 + 2264, $t189);
F1048::run(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 2264) & 0xFFFFFFFF);
do {
$t190 = ($l11 < 1);
if ($t190) { break 1; }
F61::run(($l4 + 2264) & 0xFFFFFFFF);
} while (false);
do {
$t191 = __loadI328U($l4 + 2824);
$t192 = ($t191 !== 1);
if ($t192) { break 1; }
$t193 = __loadF64($l4 + 2832);
$l14 = $t193;
F1045::run(($l4 + 472) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF, $l3, $l0);
$t194 = __loadI64($l4 + 488);
$l11 = $t194;
__storeI64($l4 + 2256, $l11);
$t195 = __loadI64($l4 + 480);
__storeI64($l4 + 2248, $t195);
$t196 = __loadI64($l4 + 472);
__storeI64($l4 + 2240, $t196);
F69::run($l5, 3, $l7);
F1048::run(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 2240) & 0xFFFFFFFF);
do {
$t197 = ($l11 < 1);
if ($t197) { break 1; }
F61::run(($l4 + 2240) & 0xFFFFFFFF);
} while (false);
do {
$t198 = __loadI328U($l4 + 2824);
$t199 = ($t198 !== 1);
if ($t199) { break 1; }
$t200 = __loadF64($l4 + 2832);
$l16 = $t200;
F1044::run(($l4 + 456) & 0xFFFFFFFF, ($l4 + 2552) & 0xFFFFFFFF, $l12, $l3, $l0);
$t201 = __loadI64($l4 + 464);
$l11 = $t201;
$t202 = __loadI64($l4 + 456);
$l7 = $t202;
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
do {
$t203 = __loadI328U($l4 + 2552);
$t204 = ($t203 !== 1);
if ($t204) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
$t205 = ($l7 !== 1);
if ($t205) { break 12; }
F1546::run(($l4 + 432) & 0xFFFFFFFF, \unpack('e', \pack('q', $l20))[1], __fdiv($l14, (100.0)), __fdiv($l16, (100.0)));
$t206 = __loadF64($l4 + 432);
$t207 = F1049::run($t206 * (255.0));
$l5 = $t207;
$t208 = __loadF64($l4 + 440);
$t209 = F1049::run($t208 * (255.0));
$l3 = $t209;
$t210 = __loadF64($l4 + 448);
$t211 = F1049::run($t210 * (255.0));
$l0 = $t211;
$t212 = F1049::run((\unpack('e', \pack('q', $l11))[1]) * (255.0));
$l6 = (((((($t212 & 255) << (24 & 63)) | (($l0 & 255) << (16 & 63))) | (($l3 & 255) << (8 & 63))) | ($l5 & 255)) << (8 & 63)) | 1;
break 13;
} while (false);
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
$l6 = 0;
$t213 = __loadI328U($l4 + 2552);
$t214 = ($t213 !== 1);
if ($t214) { break 12; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
break 12;
} while (false);
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
do {
$t215 = __loadI328U($l4 + 2552);
$t216 = ($t215 !== 1);
if ($t216) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
F69::run($l5, 3, $l7);
break 10;
} while (false);
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
do {
$t217 = __loadI328U($l4 + 2552);
$t218 = ($t217 !== 1);
if ($t218) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
F69::run($l5, 3, $l7);
break 9;
} while (false);
F1560::run(($l4 + 776) & 0xFFFFFFFF, $l18, $l16, $l14);
$t219 = __loadF64($l4 + 784);
$l14 = $t219;
$t220 = __loadF64($l4 + 792);
$l16 = $t220;
$t221 = __loadF64($l4 + 776);
$l18 = $t221;
F68::run(($l4 + 760) & 0xFFFFFFFF, 0, 3, 0, 24, 297781247);
$t222 = __loadI64($l4 + 768);
$l9 = $t222;
$t223 = __loadI32($l4 + 760);
$l3 = $t223;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 1);
__storeI32($l3 + 4, 0);
__storeI32($l3, 269314);
__storeI64((($l3 + 88) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 80) & 0xFFFFFFFF), 5);
__storeI32((($l3 + 76) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 72) & 0xFFFFFFFF), 272458);
__storeI64((($l3 + 64) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 56) & 0xFFFFFFFF), 1);
__storeI32((($l3 + 52) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 48) & 0xFFFFFFFF), 272341);
__storeI64((($l3 + 40) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 32) & 0xFFFFFFFF), 1);
__storeI32((($l3 + 28) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 24) & 0xFFFFFFFF), 263419);
F68::run(($l4 + 744) & 0xFFFFFFFF, 0, 3, 0, 8, 297781247);
$t224 = __loadI64($l4 + 744);
$l6 = $t224;
$l0 = ($l6 & 0xFFFFFFFF);
__storeF64($l0, $l18);
__storeF64((($l0 + 24) & 0xFFFFFFFF), $l12);
__storeF64((($l0 + 16) & 0xFFFFFFFF), $l16 * (100.0));
__storeF64((($l0 + 8) & 0xFFFFFFFF), $l14 * (100.0));
F1045::run(($l4 + 720) & 0xFFFFFFFF, $l5, $l3, $l0);
$t225 = __loadI64($l4 + 736);
$l11 = $t225;
__storeI64($l4 + 2232, $l11);
$t226 = __loadI64($l4 + 728);
__storeI64($l4 + 2224, $t226);
$t227 = __loadI64($l4 + 720);
__storeI64($l4 + 2216, $t227);
F81::run(($l4 + 704) & 0xFFFFFFFF, ($l4 + 2216) & 0xFFFFFFFF);
$t228 = __loadI64($l4 + 712);
$l20 = $t228;
$t229 = __loadI64($l4 + 704);
$l19 = $t229;
do {
$t230 = ($l11 < 1);
if ($t230) { break 1; }
F61::run(($l4 + 2216) & 0xFFFFFFFF);
} while (false);
do {
$t231 = ($l19 !== 1);
if ($t231) { break 1; }
F1045::run(($l4 + 680) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, $l3, $l0);
$t232 = __loadI64($l4 + 696);
$l11 = $t232;
__storeI64($l4 + 2208, $l11);
$t233 = __loadI64($l4 + 688);
__storeI64($l4 + 2200, $t233);
$t234 = __loadI64($l4 + 680);
__storeI64($l4 + 2192, $t234);
F1048::run(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 2192) & 0xFFFFFFFF);
do {
$t235 = ($l11 < 1);
if ($t235) { break 1; }
F61::run(($l4 + 2192) & 0xFFFFFFFF);
} while (false);
do {
$t236 = __loadI328U($l4 + 2824);
$t237 = ($t236 !== 1);
if ($t237) { break 1; }
$t238 = __loadF64($l4 + 2832);
$l14 = $t238;
F1045::run(($l4 + 656) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF, $l3, $l0);
$t239 = __loadI64($l4 + 672);
$l11 = $t239;
__storeI64($l4 + 2184, $l11);
$t240 = __loadI64($l4 + 664);
__storeI64($l4 + 2176, $t240);
$t241 = __loadI64($l4 + 656);
__storeI64($l4 + 2168, $t241);
F69::run($l5, 3, $l7);
F1048::run(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 2168) & 0xFFFFFFFF);
do {
$t242 = ($l11 < 1);
if ($t242) { break 1; }
F61::run(($l4 + 2168) & 0xFFFFFFFF);
} while (false);
do {
$t243 = __loadI328U($l4 + 2824);
$t244 = ($t243 !== 1);
if ($t244) { break 1; }
$t245 = __loadF64($l4 + 2832);
$l16 = $t245;
F1044::run(($l4 + 640) & 0xFFFFFFFF, ($l4 + 2552) & 0xFFFFFFFF, $l12, $l3, $l0);
$t246 = __loadI64($l4 + 648);
$l11 = $t246;
$t247 = __loadI64($l4 + 640);
$l7 = $t247;
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
do {
$t248 = __loadI328U($l4 + 2552);
$t249 = ($t248 !== 1);
if ($t249) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
$t250 = ($l7 !== 1);
if ($t250) { break 11; }
F1548::run(($l4 + 616) & 0xFFFFFFFF, \unpack('e', \pack('q', $l20))[1], __fdiv($l14, (100.0)), __fdiv($l16, (100.0)));
$t251 = __loadF64($l4 + 616);
$t252 = F1049::run($t251 * (255.0));
$l5 = $t252;
$t253 = __loadF64($l4 + 624);
$t254 = F1049::run($t253 * (255.0));
$l3 = $t254;
$t255 = __loadF64($l4 + 632);
$t256 = F1049::run($t255 * (255.0));
$l0 = $t256;
$t257 = F1049::run((\unpack('e', \pack('q', $l11))[1]) * (255.0));
$l6 = (((((($t257 & 255) << (24 & 63)) | (($l0 & 255) << (16 & 63))) | (($l3 & 255) << (8 & 63))) | ($l5 & 255)) << (8 & 63)) | 1;
break 12;
} while (false);
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
$l6 = 0;
$t258 = __loadI328U($l4 + 2552);
$t259 = ($t258 !== 1);
if ($t259) { break 11; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
break 11;
} while (false);
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
do {
$t260 = __loadI328U($l4 + 2552);
$t261 = ($t260 !== 1);
if ($t261) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
F69::run($l5, 3, $l7);
break 9;
} while (false);
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
do {
$t262 = __loadI328U($l4 + 2552);
$t263 = ($t262 !== 1);
if ($t263) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
F69::run($l5, 3, $l7);
break 8;
} while (false);
$t264 = F1415::run($l18);
$t265 = F1415::run($l16);
$t266 = F1415::run($l14);
F1552::run(($l4 + 944) & 0xFFFFFFFF, $t264, $t265, $t266);
$t267 = __loadF64($l4 + 952);
$l14 = $t267;
$t268 = __loadF64($l4 + 960);
$l16 = $t268;
$t269 = __loadF64($l4 + 944);
$l18 = $t269;
F68::run(($l4 + 928) & 0xFFFFFFFF, 0, 3, 0, 24, 297781247);
$t270 = __loadI64($l4 + 936);
$l9 = $t270;
$t271 = __loadI32($l4 + 928);
$l3 = $t271;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 1);
__storeI32($l3 + 4, 0);
__storeI32($l3, 268463);
__storeI64((($l3 + 88) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 80) & 0xFFFFFFFF), 5);
__storeI32((($l3 + 76) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 72) & 0xFFFFFFFF), 272458);
__storeI64((($l3 + 64) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 56) & 0xFFFFFFFF), 1);
__storeI32((($l3 + 52) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 48) & 0xFFFFFFFF), 272341);
__storeI64((($l3 + 40) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 32) & 0xFFFFFFFF), 1);
__storeI32((($l3 + 28) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 24) & 0xFFFFFFFF), 272543);
F68::run(($l4 + 912) & 0xFFFFFFFF, 0, 3, 0, 8, 297781247);
$t272 = __loadI64($l4 + 912);
$l6 = $t272;
$l0 = ($l6 & 0xFFFFFFFF);
__storeF64($l0, $l18);
__storeF64((($l0 + 24) & 0xFFFFFFFF), $l12);
__storeF64((($l0 + 16) & 0xFFFFFFFF), $l16);
__storeF64((($l0 + 8) & 0xFFFFFFFF), $l14);
F1045::run(($l4 + 888) & 0xFFFFFFFF, $l5, $l3, $l0);
$t273 = __loadI64($l4 + 904);
$l11 = $t273;
__storeI64($l4 + 2160, $l11);
$t274 = __loadI64($l4 + 896);
__storeI64($l4 + 2152, $t274);
$t275 = __loadI64($l4 + 888);
__storeI64($l4 + 2144, $t275);
F1048::run(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 2144) & 0xFFFFFFFF);
do {
$t276 = ($l11 < 1);
if ($t276) { break 1; }
F61::run(($l4 + 2144) & 0xFFFFFFFF);
} while (false);
do {
$t277 = __loadI328U($l4 + 2824);
$t278 = ($t277 !== 1);
if ($t278) { break 1; }
$t279 = __loadI328U($l4 + 2840);
$l1 = $t279;
$t280 = __loadF64($l4 + 2832);
$l14 = $t280;
F1045::run(($l4 + 864) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, $l3, $l0);
$t281 = __loadI64($l4 + 880);
$l11 = $t281;
__storeI64($l4 + 2136, $l11);
$t282 = __loadI64($l4 + 872);
__storeI64($l4 + 2128, $t282);
$t283 = __loadI64($l4 + 864);
__storeI64($l4 + 2120, $t283);
F1048::run(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 2120) & 0xFFFFFFFF);
do {
$t284 = ($l11 < 1);
if ($t284) { break 1; }
F61::run(($l4 + 2120) & 0xFFFFFFFF);
} while (false);
do {
$t285 = __loadI328U($l4 + 2824);
$t286 = ($t285 !== 1);
if ($t286) { break 1; }
$t287 = __loadI328U($l4 + 2840);
$l2 = $t287;
$t288 = __loadF64($l4 + 2832);
$l16 = $t288;
F1045::run(($l4 + 840) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF, $l3, $l0);
$t289 = __loadI64($l4 + 856);
$l11 = $t289;
__storeI64($l4 + 2112, $l11);
$t290 = __loadI64($l4 + 848);
__storeI64($l4 + 2104, $t290);
$t291 = __loadI64($l4 + 840);
__storeI64($l4 + 2096, $t291);
F69::run($l5, 3, $l7);
F1048::run(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 2096) & 0xFFFFFFFF);
do {
$t292 = ($l11 < 1);
if ($t292) { break 1; }
F61::run(($l4 + 2096) & 0xFFFFFFFF);
} while (false);
do {
$t293 = __loadI328U($l4 + 2824);
$t294 = ($t293 !== 1);
if ($t294) { break 1; }
$t295 = __loadI328U($l4 + 2840);
$l5 = $t295;
$t296 = __loadF64($l4 + 2832);
$l18 = $t296;
F1044::run(($l4 + 824) & 0xFFFFFFFF, ($l4 + 2552) & 0xFFFFFFFF, $l12, $l3, $l0);
$t297 = __loadI64($l4 + 832);
$l11 = $t297;
$t298 = __loadI64($l4 + 824);
$l7 = $t298;
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
do {
$t299 = __loadI328U($l4 + 2552);
$t300 = ($t299 !== 1);
if ($t300) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
$t301 = ($l7 !== 1);
if ($t301) { break 10; }
$l12 = ($l1 & 1) ? (__fdiv($l14, (100.0))) : $l14;
$l14 = (($l12 > (1.0))) ? (1.0) : $l12;
$l3 = (int)(($l12 < (0.0)));
do {
$t302 = (($l2 & 1) === 0);
if ($t302) { break 1; }
$l16 = __fdiv(($l16 * (0.4)), (100.0));
} while (false);
$l12 = \unpack('e', \pack('q', $l11))[1];
$l14 = ($l3) ? (0.0) : $l14;
do {
$t303 = (($l5 & 1) === 0);
if ($t303) { break 1; }
$l18 = __fdiv(($l18 * (0.4)), (100.0));
} while (false);
F1557::run(($l4 + 800) & 0xFFFFFFFF, $l14, $l16, $l18);
$t304 = __loadF64($l4 + 800);
$t305 = __loadF64($l4 + 808);
$t306 = __loadF64($l4 + 816);
F1414::run(($l4 + 2824) & 0xFFFFFFFF, $t304, $t305, $t306, $l12);
$t307 = __loadI6432U($l4 + 2824);
$l6 = ($t307 << (8 & 63)) | 1;
break 11;
} while (false);
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
$l6 = 0;
$t308 = __loadI328U($l4 + 2552);
$t309 = ($t308 !== 1);
if ($t309) { break 10; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
break 10;
} while (false);
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
do {
$t310 = __loadI328U($l4 + 2552);
$t311 = ($t310 !== 1);
if ($t311) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
F69::run($l5, 3, $l7);
break 8;
} while (false);
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
do {
$t312 = __loadI328U($l4 + 2552);
$t313 = ($t312 !== 1);
if ($t313) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
F69::run($l5, 3, $l7);
break 7;
} while (false);
$t314 = F1415::run($l18);
$t315 = F1415::run($l16);
$t316 = F1415::run($l14);
F1552::run(($l4 + 1128) & 0xFFFFFFFF, $t314, $t315, $t316);
$t317 = __loadF64($l4 + 1128);
$l14 = $t317;
$t318 = __loadF64($l4 + 1136);
$l16 = $t318;
$t319 = __loadF64($l4 + 1144);
$l18 = $t319;
$t320 = F1169::run($l16, $l18);
$l13 = $t320;
$t321 = F1403::run($l18, $l16);
$l16 = $t321;
F68::run(($l4 + 1112) & 0xFFFFFFFF, 0, 3, 0, 24, 297781247);
$t322 = __loadI64($l4 + 1120);
$l9 = $t322;
$t323 = __loadI32($l4 + 1112);
$l3 = $t323;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 1);
__storeI32($l3 + 4, 0);
__storeI32($l3, 268463);
__storeI64((($l3 + 88) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 80) & 0xFFFFFFFF), 5);
__storeI32((($l3 + 76) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 72) & 0xFFFFFFFF), 272458);
__storeI64((($l3 + 64) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 56) & 0xFFFFFFFF), 1);
__storeI32((($l3 + 52) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 48) & 0xFFFFFFFF), 269314);
__storeI64((($l3 + 40) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 32) & 0xFFFFFFFF), 1);
__storeI32((($l3 + 28) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 24) & 0xFFFFFFFF), 272301);
F68::run(($l4 + 1096) & 0xFFFFFFFF, 0, 3, 0, 8, 297781247);
$t324 = __loadI64($l4 + 1096);
$l6 = $t324;
$l0 = ($l6 & 0xFFFFFFFF);
__storeF64($l0, $l14);
__storeF64((($l0 + 24) & 0xFFFFFFFF), $l12);
$t325 = F21::run(__fdiv(($l16 * (180.0)), (3.141592653589793)), 360.0);
$l14 = $t325;
__storeF64((($l0 + 16) & 0xFFFFFFFF), (($l14 < (0.0))) ? ($l14 + (360.0)) : $l14);
__storeF64((($l0 + 8) & 0xFFFFFFFF), $l13);
F1045::run(($l4 + 1072) & 0xFFFFFFFF, $l5, $l3, $l0);
$t326 = __loadI64($l4 + 1088);
$l11 = $t326;
__storeI64($l4 + 2088, $l11);
$t327 = __loadI64($l4 + 1080);
__storeI64($l4 + 2080, $t327);
$t328 = __loadI64($l4 + 1072);
__storeI64($l4 + 2072, $t328);
F1048::run(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 2072) & 0xFFFFFFFF);
do {
$t329 = ($l11 < 1);
if ($t329) { break 1; }
F61::run(($l4 + 2072) & 0xFFFFFFFF);
} while (false);
do {
$t330 = __loadI328U($l4 + 2824);
$t331 = ($t330 !== 1);
if ($t331) { break 1; }
$t332 = __loadI328U($l4 + 2840);
$l1 = $t332;
$t333 = __loadF64($l4 + 2832);
$l14 = $t333;
F1045::run(($l4 + 1048) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, $l3, $l0);
$t334 = __loadI64($l4 + 1064);
$l11 = $t334;
__storeI64($l4 + 2064, $l11);
$t335 = __loadI64($l4 + 1056);
__storeI64($l4 + 2056, $t335);
$t336 = __loadI64($l4 + 1048);
__storeI64($l4 + 2048, $t336);
F1048::run(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 2048) & 0xFFFFFFFF);
do {
$t337 = ($l11 < 1);
if ($t337) { break 1; }
F61::run(($l4 + 2048) & 0xFFFFFFFF);
} while (false);
do {
$t338 = __loadI328U($l4 + 2824);
$t339 = ($t338 !== 1);
if ($t339) { break 1; }
$t340 = __loadI328U($l4 + 2840);
$l2 = $t340;
$t341 = __loadF64($l4 + 2832);
$l16 = $t341;
F1045::run(($l4 + 1024) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF, $l3, $l0);
$t342 = __loadI64($l4 + 1040);
$l11 = $t342;
__storeI64($l4 + 2040, $l11);
$t343 = __loadI64($l4 + 1032);
__storeI64($l4 + 2032, $t343);
$t344 = __loadI64($l4 + 1024);
__storeI64($l4 + 2024, $t344);
F69::run($l5, 3, $l7);
F81::run(($l4 + 1008) & 0xFFFFFFFF, ($l4 + 2024) & 0xFFFFFFFF);
$t345 = __loadI64($l4 + 1016);
$l19 = $t345;
$t346 = __loadI64($l4 + 1008);
$l7 = $t346;
do {
$t347 = ($l11 < 1);
if ($t347) { break 1; }
F61::run(($l4 + 2024) & 0xFFFFFFFF);
} while (false);
do {
$t348 = ($l7 !== 1);
if ($t348) { break 1; }
F1044::run(($l4 + 992) & 0xFFFFFFFF, ($l4 + 2552) & 0xFFFFFFFF, $l12, $l3, $l0);
$t349 = __loadI64($l4 + 1000);
$l11 = $t349;
$t350 = __loadI64($l4 + 992);
$l7 = $t350;
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
do {
$t351 = __loadI328U($l4 + 2552);
$t352 = ($t351 !== 1);
if ($t352) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
$t353 = ($l7 !== 1);
if ($t353) { break 9; }
$l18 = \unpack('e', \pack('q', $l19))[1];
$l13 = \unpack('e', \pack('q', $l11))[1];
$l12 = ($l1 & 1) ? (__fdiv($l14, (100.0))) : $l14;
$l12 = (($l12 < (0.0))) ? (0.0) : ((($l12 > (1.0))) ? (1.0) : $l12);
do {
$t354 = (($l2 & 1) === 0);
if ($t354) { break 1; }
$l16 = __fdiv(($l16 * (0.4)), (100.0));
} while (false);
$l14 = (($l16 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l16))[1]) & 9223372036854775807))) ? (0.0) : $l16) : (0.0);
$l16 = __fdiv(($l18 * (3.141592653589793)), (180.0));
$t355 = F323::run($l16);
$t356 = F332::run($l16);
F1557::run(($l4 + 968) & 0xFFFFFFFF, $l12, $l14 * $t355, $l14 * $t356);
$t357 = __loadF64($l4 + 968);
$t358 = __loadF64($l4 + 976);
$t359 = __loadF64($l4 + 984);
F1414::run(($l4 + 2824) & 0xFFFFFFFF, $t357, $t358, $t359, $l13);
$t360 = __loadI6432U($l4 + 2824);
$l6 = ($t360 << (8 & 63)) | 1;
break 10;
} while (false);
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
$l6 = 0;
$t361 = __loadI328U($l4 + 2552);
$t362 = ($t361 !== 1);
if ($t362) { break 9; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
break 9;
} while (false);
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
do {
$t363 = __loadI328U($l4 + 2552);
$t364 = ($t363 !== 1);
if ($t364) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
F69::run($l5, 3, $l7);
break 7;
} while (false);
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
do {
$t365 = __loadI328U($l4 + 2552);
$t366 = ($t365 !== 1);
if ($t366) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
F69::run($l5, 3, $l7);
break 6;
} while (false);
$t367 = F1415::run($l18);
$t368 = F1415::run($l16);
$t369 = F1415::run($l14);
F1554::run(($l4 + 1392) & 0xFFFFFFFF, $t367, $t368, $t369);
$t370 = __loadF64($l4 + 1392);
$t371 = __loadF64($l4 + 1400);
$t372 = __loadF64($l4 + 1408);
F1561::run(($l4 + 1368) & 0xFFFFFFFF, $t370, $t371, $t372);
$t373 = __loadF64($l4 + 1368);
$t374 = __loadF64($l4 + 1376);
$t375 = __loadF64($l4 + 1384);
F1562::run(($l4 + 1344) & 0xFFFFFFFF, $t373, $t374, $t375);
$t376 = __loadF64($l4 + 1352);
$l14 = $t376;
$t377 = __loadF64($l4 + 1360);
$l16 = $t377;
$t378 = __loadF64($l4 + 1344);
$l18 = $t378;
F68::run(($l4 + 1328) & 0xFFFFFFFF, 0, 3, 0, 24, 297781247);
$t379 = __loadI64($l4 + 1336);
$l9 = $t379;
$t380 = __loadI32($l4 + 1328);
$l3 = $t380;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 1);
__storeI32($l3 + 4, 0);
__storeI32($l3, 268463);
__storeI64((($l3 + 88) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 80) & 0xFFFFFFFF), 5);
__storeI32((($l3 + 76) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 72) & 0xFFFFFFFF), 272458);
__storeI64((($l3 + 64) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 56) & 0xFFFFFFFF), 1);
__storeI32((($l3 + 52) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 48) & 0xFFFFFFFF), 272341);
__storeI64((($l3 + 40) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 32) & 0xFFFFFFFF), 1);
__storeI32((($l3 + 28) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 24) & 0xFFFFFFFF), 272543);
F68::run(($l4 + 1312) & 0xFFFFFFFF, 0, 3, 0, 8, 297781247);
$t381 = __loadI64($l4 + 1312);
$l6 = $t381;
$l0 = ($l6 & 0xFFFFFFFF);
__storeF64($l0, $l18);
__storeF64((($l0 + 24) & 0xFFFFFFFF), $l12);
__storeF64((($l0 + 16) & 0xFFFFFFFF), $l16);
__storeF64((($l0 + 8) & 0xFFFFFFFF), $l14);
F1045::run(($l4 + 1288) & 0xFFFFFFFF, $l5, $l3, $l0);
$t382 = __loadI64($l4 + 1304);
$l11 = $t382;
__storeI64($l4 + 2016, $l11);
$t383 = __loadI64($l4 + 1296);
__storeI64($l4 + 2008, $t383);
$t384 = __loadI64($l4 + 1288);
__storeI64($l4 + 2000, $t384);
F1048::run(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 2000) & 0xFFFFFFFF);
do {
$t385 = ($l11 < 1);
if ($t385) { break 1; }
F61::run(($l4 + 2000) & 0xFFFFFFFF);
} while (false);
do {
$t386 = __loadI328U($l4 + 2824);
$t387 = ($t386 !== 1);
if ($t387) { break 1; }
$t388 = __loadF64($l4 + 2832);
$l14 = $t388;
F1045::run(($l4 + 1264) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, $l3, $l0);
$t389 = __loadI64($l4 + 1280);
$l11 = $t389;
__storeI64($l4 + 1992, $l11);
$t390 = __loadI64($l4 + 1272);
__storeI64($l4 + 1984, $t390);
$t391 = __loadI64($l4 + 1264);
__storeI64($l4 + 1976, $t391);
F1048::run(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 1976) & 0xFFFFFFFF);
do {
$t392 = ($l11 < 1);
if ($t392) { break 1; }
F61::run(($l4 + 1976) & 0xFFFFFFFF);
} while (false);
do {
$t393 = __loadI328U($l4 + 2824);
$t394 = ($t393 !== 1);
if ($t394) { break 1; }
$t395 = __loadI328U($l4 + 2840);
$l1 = $t395;
$t396 = __loadF64($l4 + 2832);
$l16 = $t396;
F1045::run(($l4 + 1240) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF, $l3, $l0);
$t397 = __loadI64($l4 + 1256);
$l11 = $t397;
__storeI64($l4 + 1968, $l11);
$t398 = __loadI64($l4 + 1248);
__storeI64($l4 + 1960, $t398);
$t399 = __loadI64($l4 + 1240);
__storeI64($l4 + 1952, $t399);
F69::run($l5, 3, $l7);
F1048::run(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 1952) & 0xFFFFFFFF);
do {
$t400 = ($l11 < 1);
if ($t400) { break 1; }
F61::run(($l4 + 1952) & 0xFFFFFFFF);
} while (false);
do {
$t401 = __loadI328U($l4 + 2824);
$t402 = ($t401 !== 1);
if ($t402) { break 1; }
$t403 = __loadI328U($l4 + 2840);
$l5 = $t403;
$t404 = __loadF64($l4 + 2832);
$l18 = $t404;
F1044::run(($l4 + 1224) & 0xFFFFFFFF, ($l4 + 2552) & 0xFFFFFFFF, $l12, $l3, $l0);
$t405 = __loadI64($l4 + 1232);
$l11 = $t405;
$t406 = __loadI64($l4 + 1224);
$l7 = $t406;
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
do {
$t407 = __loadI328U($l4 + 2552);
$t408 = ($t407 !== 1);
if ($t408) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
$t409 = ($l7 !== 1);
if ($t409) { break 8; }
F1550::run(($l4 + 1200) & 0xFFFFFFFF, (($l14 < (0.0))) ? (0.0) : ((($l14 > (100.0))) ? (100.0) : $l14), ($l1 & 1) ? ($l16 * (1.25)) : $l16, ($l5 & 1) ? ($l18 * (1.25)) : $l18);
$t410 = __loadF64($l4 + 1200);
$t411 = __loadF64($l4 + 1208);
$t412 = __loadF64($l4 + 1216);
F1417::run(($l4 + 1176) & 0xFFFFFFFF, $t410, $t411, $t412);
$t413 = __loadF64($l4 + 1176);
$t414 = __loadF64($l4 + 1184);
$t415 = __loadF64($l4 + 1192);
F1413::run(($l4 + 1152) & 0xFFFFFFFF, $t413, $t414, $t415);
$t416 = __loadF64($l4 + 1152);
$t417 = __loadF64($l4 + 1160);
$t418 = __loadF64($l4 + 1168);
F1414::run(($l4 + 2824) & 0xFFFFFFFF, $t416, $t417, $t418, \unpack('e', \pack('q', $l11))[1]);
$t419 = __loadI6432U($l4 + 2824);
$l6 = ($t419 << (8 & 63)) | 1;
break 9;
} while (false);
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
$l6 = 0;
$t420 = __loadI328U($l4 + 2552);
$t421 = ($t420 !== 1);
if ($t421) { break 8; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
break 8;
} while (false);
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
do {
$t422 = __loadI328U($l4 + 2552);
$t423 = ($t422 !== 1);
if ($t423) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
F69::run($l5, 3, $l7);
break 6;
} while (false);
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
do {
$t424 = __loadI328U($l4 + 2552);
$t425 = ($t424 !== 1);
if ($t425) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
F69::run($l5, 3, $l7);
break 5;
} while (false);
$t426 = F1415::run($l18);
$t427 = F1415::run($l16);
$t428 = F1415::run($l14);
F1554::run(($l4 + 1672) & 0xFFFFFFFF, $t426, $t427, $t428);
$t429 = __loadF64($l4 + 1672);
$t430 = __loadF64($l4 + 1680);
$t431 = __loadF64($l4 + 1688);
F1561::run(($l4 + 1648) & 0xFFFFFFFF, $t429, $t430, $t431);
$t432 = __loadF64($l4 + 1648);
$t433 = __loadF64($l4 + 1656);
$t434 = __loadF64($l4 + 1664);
F1562::run(($l4 + 1624) & 0xFFFFFFFF, $t432, $t433, $t434);
$t435 = __loadF64($l4 + 1624);
$l14 = $t435;
$t436 = __loadF64($l4 + 1632);
$l16 = $t436;
$t437 = __loadF64($l4 + 1640);
$l18 = $t437;
$t438 = F1169::run($l16, $l18);
$l13 = $t438;
$t439 = F1403::run($l18, $l16);
$l16 = $t439;
F68::run(($l4 + 1608) & 0xFFFFFFFF, 0, 3, 0, 24, 297781247);
$t440 = __loadI64($l4 + 1616);
$l9 = $t440;
$t441 = __loadI32($l4 + 1608);
$l3 = $t441;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 1);
__storeI32($l3 + 4, 0);
__storeI32($l3, 268463);
__storeI64((($l3 + 88) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 80) & 0xFFFFFFFF), 5);
__storeI32((($l3 + 76) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 72) & 0xFFFFFFFF), 272458);
__storeI64((($l3 + 64) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 56) & 0xFFFFFFFF), 1);
__storeI32((($l3 + 52) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 48) & 0xFFFFFFFF), 269314);
__storeI64((($l3 + 40) & 0xFFFFFFFF), 0);
__storeI64((($l3 + 32) & 0xFFFFFFFF), 1);
__storeI32((($l3 + 28) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 24) & 0xFFFFFFFF), 272301);
F68::run(($l4 + 1592) & 0xFFFFFFFF, 0, 3, 0, 8, 297781247);
$t442 = __loadI64($l4 + 1592);
$l6 = $t442;
$l0 = ($l6 & 0xFFFFFFFF);
__storeF64($l0, $l14);
__storeF64((($l0 + 24) & 0xFFFFFFFF), $l12);
$t443 = F21::run(__fdiv(($l16 * (180.0)), (3.141592653589793)), 360.0);
$l14 = $t443;
__storeF64((($l0 + 16) & 0xFFFFFFFF), (($l14 < (0.0))) ? ($l14 + (360.0)) : $l14);
__storeF64((($l0 + 8) & 0xFFFFFFFF), $l13);
F1045::run(($l4 + 1568) & 0xFFFFFFFF, $l5, $l3, $l0);
$t444 = __loadI64($l4 + 1584);
$l11 = $t444;
__storeI64($l4 + 1944, $l11);
$t445 = __loadI64($l4 + 1576);
__storeI64($l4 + 1936, $t445);
$t446 = __loadI64($l4 + 1568);
__storeI64($l4 + 1928, $t446);
F1048::run(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 1928) & 0xFFFFFFFF);
do {
$t447 = ($l11 < 1);
if ($t447) { break 1; }
F61::run(($l4 + 1928) & 0xFFFFFFFF);
} while (false);
do {
$t448 = __loadI328U($l4 + 2824);
$t449 = ($t448 !== 1);
if ($t449) { break 1; }
$t450 = __loadF64($l4 + 2832);
$l14 = $t450;
F1045::run(($l4 + 1544) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, $l3, $l0);
$t451 = __loadI64($l4 + 1560);
$l11 = $t451;
__storeI64($l4 + 1920, $l11);
$t452 = __loadI64($l4 + 1552);
__storeI64($l4 + 1912, $t452);
$t453 = __loadI64($l4 + 1544);
__storeI64($l4 + 1904, $t453);
F1048::run(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 1904) & 0xFFFFFFFF);
do {
$t454 = ($l11 < 1);
if ($t454) { break 1; }
F61::run(($l4 + 1904) & 0xFFFFFFFF);
} while (false);
do {
$t455 = __loadI328U($l4 + 2824);
$t456 = ($t455 !== 1);
if ($t456) { break 1; }
$t457 = __loadI328U($l4 + 2840);
$l1 = $t457;
$t458 = __loadF64($l4 + 2832);
$l16 = $t458;
F1045::run(($l4 + 1520) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF, $l3, $l0);
$t459 = __loadI64($l4 + 1536);
$l11 = $t459;
__storeI64($l4 + 1896, $l11);
$t460 = __loadI64($l4 + 1528);
__storeI64($l4 + 1888, $t460);
$t461 = __loadI64($l4 + 1520);
__storeI64($l4 + 1880, $t461);
F69::run($l5, 3, $l7);
F81::run(($l4 + 1504) & 0xFFFFFFFF, ($l4 + 1880) & 0xFFFFFFFF);
$t462 = __loadI64($l4 + 1512);
$l19 = $t462;
$t463 = __loadI64($l4 + 1504);
$l7 = $t463;
do {
$t464 = ($l11 < 1);
if ($t464) { break 1; }
F61::run(($l4 + 1880) & 0xFFFFFFFF);
} while (false);
do {
$t465 = ($l7 !== 1);
if ($t465) { break 1; }
F1044::run(($l4 + 1488) & 0xFFFFFFFF, ($l4 + 2552) & 0xFFFFFFFF, $l12, $l3, $l0);
$t466 = __loadI64($l4 + 1496);
$l11 = $t466;
$t467 = __loadI64($l4 + 1488);
$l7 = $t467;
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
do {
$t468 = __loadI328U($l4 + 2552);
$t469 = ($t468 !== 1);
if ($t469) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
$t470 = ($l7 !== 1);
if ($t470) { break 7; }
$l12 = ($l1 & 1) ? ($l16 * (1.5)) : $l16;
$l12 = (($l12 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l12))[1]) & 9223372036854775807))) ? (0.0) : $l12) : (0.0);
$t471 = (($l14 < (0.0))) ? (0.0) : ((($l14 > (100.0))) ? (100.0) : $l14);
$l14 = __fdiv(((\unpack('e', \pack('q', $l19))[1]) * (3.141592653589793)), (180.0));
$t472 = F323::run($l14);
$t473 = F332::run($l14);
F1550::run(($l4 + 1464) & 0xFFFFFFFF, $t471, $l12 * $t472, $l12 * $t473);
$t474 = __loadF64($l4 + 1464);
$t475 = __loadF64($l4 + 1472);
$t476 = __loadF64($l4 + 1480);
F1417::run(($l4 + 1440) & 0xFFFFFFFF, $t474, $t475, $t476);
$t477 = __loadF64($l4 + 1440);
$t478 = __loadF64($l4 + 1448);
$t479 = __loadF64($l4 + 1456);
F1413::run(($l4 + 1416) & 0xFFFFFFFF, $t477, $t478, $t479);
$t480 = __loadF64($l4 + 1416);
$t481 = __loadF64($l4 + 1424);
$t482 = __loadF64($l4 + 1432);
F1414::run(($l4 + 2824) & 0xFFFFFFFF, $t480, $t481, $t482, \unpack('e', \pack('q', $l11))[1]);
$t483 = __loadI6432U($l4 + 2824);
$l6 = ($t483 << (8 & 63)) | 1;
break 8;
} while (false);
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
$l6 = 0;
$t484 = __loadI328U($l4 + 2552);
$t485 = ($t484 !== 1);
if ($t485) { break 7; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
break 7;
} while (false);
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
do {
$t486 = __loadI328U($l4 + 2552);
$t487 = ($t486 !== 1);
if ($t487) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
F69::run($l5, 3, $l7);
break 5;
} while (false);
F70::run($l6 & 4294967295);
F69::run($l3, 4, $l9);
do {
$t488 = __loadI328U($l4 + 2552);
$t489 = ($t488 !== 1);
if ($t489) { break 1; }
F1066::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
F69::run($l5, 3, $l7);
break 4;
} while (false);
__storeI64($l4 + 2744, $l7);
__storeI64($l4 + 2736, $l6);
$t490 = __loadI64($l4 + 2456);
__storeI64($l4 + 2728, $t490);
F301::run(($l4 + 96) & 0xFFFFFFFF, (($l4 + 2728) & 0xFFFFFFFF), 306681, 1, 297781247);
$t491 = __loadI64($l4 + 112);
__storeI64($l4 + 2472, $t491);
$t492 = __loadI64($l4 + 96);
__storeI64($l4 + 2456, $t492);
$t493 = __loadI64($l4 + 104);
$l6 = $t493;
} while (false);
__storeI64($l4 + 2464, $l6);
F300::run(($l4 + 2528) & 0xFFFFFFFF, ($l4 + 2456) & 0xFFFFFFFF);
do {
$t494 = ($l11 < 1);
if ($t494) { break 1; }
F61::run(($l4 + 2528) & 0xFFFFFFFF);
} while (false);
$t495 = __loadI64($l4 + 2464);
$l6 = $t495;
do {
do {
$t496 = __loadI64($l4 + 2472);
$l7 = $t496;
$t497 = ($l7 < 1);
if ($t497) { break 1; }
$t498 = !__ltu64($l6, $l7);
if ($t498) { break 1; }
$t499 = __loadI32($l4 + 2456);
__storeI328((($t499 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l6 = __add64($l6, 1);
break 2;
} while (false);
__storeI64($l4 + 2720, $l7);
__storeI64($l4 + 2712, $l6);
$t500 = __loadI64($l4 + 2456);
__storeI64($l4 + 2704, $t500);
F301::run(($l4 + 72) & 0xFFFFFFFF, (($l4 + 2704) & 0xFFFFFFFF), 306681, 1, 297781247);
$t501 = __loadI64($l4 + 88);
__storeI64($l4 + 2472, $t501);
$t502 = __loadI64($l4 + 72);
__storeI64($l4 + 2456, $t502);
$t503 = __loadI64($l4 + 80);
$l6 = $t503;
} while (false);
__storeI64($l4 + 2464, $l6);
F300::run(($l4 + 2504) & 0xFFFFFFFF, ($l4 + 2456) & 0xFFFFFFFF);
do {
$t504 = ($l19 < 1);
if ($t504) { break 1; }
F61::run(($l4 + 2504) & 0xFFFFFFFF);
} while (false);
$t505 = __loadI64($l4 + 2464);
$l6 = $t505;
do {
do {
$t506 = __loadI64($l4 + 2472);
$l7 = $t506;
$t507 = ($l7 < 1);
if ($t507) { break 1; }
$t508 = !__ltu64($l6, $l7);
if ($t508) { break 1; }
$t509 = __loadI32($l4 + 2456);
__storeI328((($t509 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l6 = __add64($l6, 1);
break 2;
} while (false);
__storeI64($l4 + 2696, $l7);
__storeI64($l4 + 2688, $l6);
$t510 = __loadI64($l4 + 2456);
__storeI64($l4 + 2680, $t510);
F301::run(($l4 + 48) & 0xFFFFFFFF, (($l4 + 2680) & 0xFFFFFFFF), 306681, 1, 297781247);
$t511 = __loadI64($l4 + 64);
__storeI64($l4 + 2472, $t511);
$t512 = __loadI64($l4 + 48);
__storeI64($l4 + 2456, $t512);
$t513 = __loadI64($l4 + 56);
$l6 = $t513;
} while (false);
__storeI64($l4 + 2464, $l6);
F300::run(($l4 + 2480) & 0xFFFFFFFF, ($l4 + 2456) & 0xFFFFFFFF);
do {
$t514 = ($l20 < 1);
if ($t514) { break 1; }
F61::run(($l4 + 2480) & 0xFFFFFFFF);
} while (false);
$l12 = \unpack('e', \pack('q', $l21))[1];
$t515 = __loadI64($l4 + 2464);
$l6 = $t515;
do {
do {
$t516 = __loadI64($l4 + 2472);
$l7 = $t516;
$t517 = ($l7 < 1);
if ($t517) { break 1; }
$l9 = __add64($l6, 3);
$t518 = __ltu64($l7, $l9);
if ($t518) { break 1; }
$t519 = __loadI32($l4 + 2456);
$l5 = ($t519 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t520 = __loadI3216U(0 + 306670);
__storeI3216($l5, $t520);
$t521 = __loadI328U(0 + 306672);
__storeI328($l5 + 2, $t521);
__storeI64($l4 + 2464, $l9);
break 2;
} while (false);
__storeI64($l4 + 2672, $l7);
__storeI64($l4 + 2664, $l6);
$t522 = __loadI64($l4 + 2456);
__storeI64($l4 + 2656, $t522);
F301::run(($l4 + 24) & 0xFFFFFFFF, (($l4 + 2656) & 0xFFFFFFFF), 306670, 3, 297781247);
$t523 = __loadI64($l4 + 40);
__storeI64($l4 + 2472, $t523);
$t524 = __loadI64($l4 + 32);
__storeI64($l4 + 2464, $t524);
$t525 = __loadI64($l4 + 24);
__storeI64($l4 + 2456, $t525);
} while (false);
F1627::run($l4, $l12);
$t526 = __loadI64($l4 + 16);
$l6 = $t526;
__storeI64($l4 + 2400, $l6);
$t527 = __loadI64($l4 + 8);
__storeI64($l4 + 2392, $t527);
$t528 = __loadI64($l4);
__storeI64($l4 + 2384, $t528);
F300::run(($l4 + 2384) & 0xFFFFFFFF, ($l4 + 2456) & 0xFFFFFFFF);
do {
$t529 = ($l6 < 1);
if ($t529) { break 1; }
F61::run(($l4 + 2384) & 0xFFFFFFFF);
} while (false);
$t530 = __loadI64($l4 + 2472);
__storeI64($l4 + 2448, $t530);
$t531 = __loadI64($l4 + 2464);
__storeI64($l4 + 2440, $t531);
$t532 = __loadI64($l4 + 2456);
__storeI64($l4 + 2432, $t532);
$t533 = F1411::run(($l4 + 2432) & 0xFFFFFFFF);
$l6 = $t533;
$t534 = __loadI64($l4 + 2448);
$t535 = ($t534 < 1);
if ($t535) { break 3; }
F61::run(($l4 + 2432) & 0xFFFFFFFF);
break 3;
} while (false);
F69::run($l5, $l6, $l7);
} while (false);
$l6 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 2976) & 0xFFFFFFFF;
return $l6;
}
}
