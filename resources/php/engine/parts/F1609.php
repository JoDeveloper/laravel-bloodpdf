<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1609 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 3328) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__fill($__bloodpdfEngineM, ($l7 + 200) & 0xFFFFFFFF, 0, 3128);
F928::run(($l7 + 200) & 0xFFFFFFFF, $l3);
__storeI64($l7 + 144, 0);
__storeI64($l7 + 136, 4618441417868443648);
__storeF64($l7 + 120, $l6);
__storeF64($l7 + 112, $l5);
__storeF64($l7 + 104, $l4);
__storeI64($l7 + 152, 0);
__storeI64($l7 + 176, 0);
__storeI64($l7 + 168, 4624971637328130867);
__storeI64($l7 + 160, 4624971637328130867);
__storeI64($l7 + 184, 0);
__storeI328($l7 + 192, 0);
__storeI64($l7 + 72, 0);
__storeI64($l7 + 80, 0);
__storeI64($l7 + 88, 0);
$t0 = __loadF64($l3 + 2808);
$l6 = $t0;
__storeF64($l7 + 128, $l6);
__storeF64($l7 + 96, $l6);
$l8 = ($l1 + 4294967286) & 0xFFFFFFFF;
__storeI328($l7 + 3258, ((($l8 & 255) < 6)) ? (((__shru64(4410948453121, (($l8 & 255) << (3 & 63)))) & 0xFFFFFFFF)) : 3);
$l8 = ($l1 + 4294967295) & 0xFFFFFFFF;
__storeI328($l7 + 3252, ((($l8 & 255) < 8)) ? (((__shru64(144396667364442368, (($l8 & 255) << (3 & 63)))) & 0xFFFFFFFF)) : 1);
$t1 = __loadI32($l2);
$t2 = __loadI64($l2 + 8);
$l9 = $t2;
F1610::run(($l7 + 200) & 0xFFFFFFFF, $l3, (($l9 === 0)) ? 1298368 : $t1, $l9, ($l7 + 96) & 0xFFFFFFFF, ($l7 + 72) & 0xFFFFFFFF);
$l3 = ($l7 + 1480) & 0xFFFFFFFF;
do {
$t3 = __loadI64($l7 + 1496);
$t4 = ($t3 < 1);
if ($t4) { break 1; }
F64::run($l3);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l7 + 1504) & 0xFFFFFFFF;
do {
$t5 = __loadI64($l7 + 1520);
$t6 = ($t5 < 1);
if ($t6) { break 1; }
F64::run($l3);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$t7 = __loadI32($l7 + 1528);
$t8 = __loadI64($l7 + 1536);
$t9 = __loadI64($l7 + 1544);
F876::run($t7, $t8, $t9);
__storeI64($l7 + 1544, 0);
__storeI64($l7 + 1536, 0);
__storeI64($l7 + 1528, 0);
$l3 = ($l7 + 536) & 0xFFFFFFFF;
do {
$t10 = __loadI328U($l7 + 536);
$t11 = ($t10 !== 1);
if ($t11) { break 1; }
F864::run($l3);
} while (false);
__fill($__bloodpdfEngineM, $l3, 0, 88);
$l3 = ($l7 + 800) & 0xFFFFFFFF;
do {
$t12 = __loadI328U($l7 + 800);
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
F136::run($l3);
} while (false);
__fill($__bloodpdfEngineM, $l3, 0, 80);
$l3 = ($l7 + 1984) & 0xFFFFFFFF;
do {
$t14 = __loadI64($l7 + 2000);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = __loadI6432U($l7 + 1984);
F85::run($t16);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l7 + 2008) & 0xFFFFFFFF;
do {
$t17 = __loadI64($l7 + 2024);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
$t19 = __loadI6432U($l7 + 2008);
F85::run($t19);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l7 + 2032) & 0xFFFFFFFF;
do {
$t20 = __loadI64($l7 + 2048);
$t21 = ($t20 === 0);
if ($t21) { break 1; }
$t22 = __loadI6432U($l7 + 2032);
F85::run($t22);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l7 + 2056) & 0xFFFFFFFF;
do {
$t23 = __loadI64($l7 + 2072);
$t24 = ($t23 < 1);
if ($t24) { break 1; }
F64::run($l3);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l7 + 2080) & 0xFFFFFFFF;
do {
$t25 = __loadI64($l7 + 2096);
$t26 = ($t25 < 1);
if ($t26) { break 1; }
F64::run($l3);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l7 + 2104) & 0xFFFFFFFF;
do {
$t27 = __loadI64($l7 + 2120);
$t28 = ($t27 === 0);
if ($t28) { break 1; }
$t29 = __loadI6432U($l7 + 2104);
F85::run($t29);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l7 + 2128) & 0xFFFFFFFF;
do {
$t30 = __loadI64($l7 + 2144);
$t31 = ($t30 === 0);
if ($t31) { break 1; }
$t32 = __loadI6432U($l7 + 2128);
F85::run($t32);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l7 + 2176) & 0xFFFFFFFF;
do {
$t33 = __loadI64($l7 + 2192);
$t34 = ($t33 < 1);
if ($t34) { break 1; }
F64::run($l3);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l7 + 2200) & 0xFFFFFFFF;
do {
$t35 = __loadI64($l7 + 2216);
$t36 = ($t35 < 1);
if ($t36) { break 1; }
F64::run($l3);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l7 + 2248) & 0xFFFFFFFF;
do {
$t37 = __loadI64($l7 + 2264);
$t38 = ($t37 === 0);
if ($t38) { break 1; }
$t39 = __loadI6432U($l7 + 2248);
F85::run($t39);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l7 + 2272) & 0xFFFFFFFF;
do {
$t40 = __loadI64($l7 + 2288);
$t41 = ($t40 === 0);
if ($t41) { break 1; }
$t42 = __loadI6432U($l7 + 2272);
F85::run($t42);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$t43 = __loadI32($l7 + 2296);
$t44 = __loadI64($l7 + 2304);
$t45 = __loadI64($l7 + 2312);
F1024::run($t43, $t44, $t45);
__storeI64($l7 + 2312, 0);
__storeI64($l7 + 2304, 0);
__storeI64($l7 + 2296, 0);
$t46 = __loadI32($l7 + 2320);
$t47 = __loadI64($l7 + 2328);
$t48 = __loadI64($l7 + 2336);
F1024::run($t46, $t47, $t48);
__storeI64($l7 + 2336, 0);
__storeI64($l7 + 2328, 0);
__storeI64($l7 + 2320, 0);
do {
$t49 = __loadI328U($l7 + 200);
$t50 = (((($t49 + 4294967291) & 0xFFFFFFFF) & 255) > 1);
if ($t50) { break 1; }
F1049::run(($l7 + 200) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l7 + 200) & 0xFFFFFFFF, 0, 176);
$t51 = __loadI32($l7 + 2368);
$t52 = __loadI64($l7 + 2376);
$t53 = __loadI64($l7 + 2384);
F1024::run($t51, $t52, $t53);
__storeI64($l7 + 2384, 0);
__storeI64($l7 + 2376, 0);
__storeI64($l7 + 2368, 0);
$l3 = ($l7 + 2392) & 0xFFFFFFFF;
do {
$t54 = __loadI64($l7 + 2408);
$t55 = ($t54 < 1);
if ($t55) { break 1; }
F64::run($l3);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l7 + 2416) & 0xFFFFFFFF;
do {
$t56 = __loadI64($l7 + 2432);
$t57 = ($t56 === 0);
if ($t57) { break 1; }
$t58 = __loadI6432U($l7 + 2416);
F85::run($t58);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l7 + 2440) & 0xFFFFFFFF;
do {
$t59 = __loadI64($l7 + 2456);
$t60 = ($t59 === 0);
if ($t60) { break 1; }
$t61 = __loadI6432U($l7 + 2440);
F85::run($t61);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l7 + 2512) & 0xFFFFFFFF;
do {
$t62 = __loadI64($l7 + 2528);
$t63 = ($t62 < 1);
if ($t63) { break 1; }
F64::run($l3);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l7 + 2536) & 0xFFFFFFFF;
do {
$t64 = __loadI64($l7 + 2552);
$t65 = ($t64 < 1);
if ($t65) { break 1; }
F64::run($l3);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$t66 = __loadI32($l7 + 2560);
$t67 = __loadI64($l7 + 2568);
$t68 = __loadI64($l7 + 2576);
F1028::run($t66, $t67, $t68);
__storeI64($l7 + 2576, 0);
__storeI64($l7 + 2568, 0);
__storeI64($l7 + 2560, 0);
$t69 = __loadI32($l7 + 2584);
$t70 = __loadI64($l7 + 2592);
$t71 = __loadI64($l7 + 2600);
F1048::run($t69, $t70, $t71);
__storeI64($l7 + 2600, 0);
__storeI64($l7 + 2592, 0);
__storeI64($l7 + 2584, 0);
$t72 = __loadI32($l7 + 2608);
$t73 = __loadI64($l7 + 2616);
$t74 = __loadI64($l7 + 2624);
F1048::run($t72, $t73, $t74);
__storeI64($l7 + 2624, 0);
__storeI64($l7 + 2616, 0);
__storeI64($l7 + 2608, 0);
$t75 = __loadI32($l7 + 2632);
$t76 = __loadI64($l7 + 2640);
$t77 = __loadI64($l7 + 2648);
F1048::run($t75, $t76, $t77);
__storeI64($l7 + 2648, 0);
__storeI64($l7 + 2640, 0);
__storeI64($l7 + 2632, 0);
$t78 = __loadI32($l7 + 2656);
$t79 = __loadI64($l7 + 2664);
$t80 = __loadI64($l7 + 2672);
F347::run($t78, $t79, $t80);
__storeI64($l7 + 2672, 0);
__storeI64($l7 + 2664, 0);
__storeI64($l7 + 2656, 0);
$l3 = ($l7 + 2680) & 0xFFFFFFFF;
do {
$t81 = __loadI64($l7 + 2696);
$t82 = ($t81 < 1);
if ($t82) { break 1; }
F64::run($l3);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l7 + 376) & 0xFFFFFFFF;
do {
$t83 = __loadI328U($l7 + 376);
$t84 = ($t83 !== 1);
if ($t84) { break 1; }
F137::run($l3);
} while (false);
__fill($__bloodpdfEngineM, $l3, 0, 160);
$l3 = ($l7 + 1216) & 0xFFFFFFFF;
do {
$t85 = __loadI328U($l7 + 1216);
$t86 = ($t85 !== 1);
if ($t86) { break 1; }
F501::run($l3);
} while (false);
__fill($__bloodpdfEngineM, $l3, 0, 64);
$l3 = ($l7 + 2704) & 0xFFFFFFFF;
do {
$t87 = __loadI64($l7 + 2720);
$t88 = ($t87 < 1);
if ($t88) { break 1; }
F64::run($l3);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$t89 = __loadI32($l7 + 2728);
$t90 = __loadI64($l7 + 2736);
$t91 = __loadI64($l7 + 2744);
F138::run($t89, $t90, $t91);
__storeI64($l7 + 2744, 0);
__storeI64($l7 + 2736, 0);
__storeI64($l7 + 2728, 0);
$l3 = ($l7 + 2776) & 0xFFFFFFFF;
do {
$t92 = __loadI64($l7 + 2792);
$t93 = ($t92 < 1);
if ($t93) { break 1; }
F64::run($l3);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$t94 = __loadI32($l7 + 2800);
$t95 = __loadI64($l7 + 2808);
$t96 = __loadI64($l7 + 2816);
F818::run($t94, $t95, $t96);
__storeI64($l7 + 2816, 0);
__storeI64($l7 + 2808, 0);
__storeI64($l7 + 2800, 0);
$l3 = ($l7 + 2824) & 0xFFFFFFFF;
do {
$t97 = __loadI64($l7 + 2840);
$t98 = ($t97 < 1);
if ($t98) { break 1; }
F64::run($l3);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l7 + 880) & 0xFFFFFFFF;
do {
$t99 = __loadI328U($l7 + 880);
$t100 = ($t99 !== 1);
if ($t100) { break 1; }
F136::run($l3);
} while (false);
__fill($__bloodpdfEngineM, $l3, 0, 80);
$l3 = ($l7 + 2848) & 0xFFFFFFFF;
do {
$t101 = __loadI64($l7 + 2864);
$t102 = ($t101 === 0);
if ($t102) { break 1; }
$t103 = __loadI6432U($l7 + 2848);
F85::run($t103);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$t104 = __loadI32($l7 + 2872);
$t105 = __loadI64($l7 + 2880);
$t106 = __loadI64($l7 + 2888);
F943::run($t104, $t105, $t106);
__storeI64($l7 + 2888, 0);
__storeI64($l7 + 2880, 0);
__storeI64($l7 + 2872, 0);
$l3 = ($l7 + 2152) & 0xFFFFFFFF;
do {
do {
$t107 = __loadI64($l7 + 2160);
$t108 = (((int)(($t107 === 0))) === 0);
if ($t108) { break 1; }
__storeI64($l7 + 64, 0);
__storeI64($l7 + 56, 5);
__storeI32($l7 + 52, 0);
__storeI32($l7 + 48, 1057026);
break 2;
} while (false);
$t109 = __loadI32($l7 + 2152);
$l8 = $t109;
$t110 = __loadI64($l8);
__storeI64($l7 + 48, $t110);
$t111 = __loadI64($l8 + 8);
__storeI64($l7 + 56, $t111);
$t112 = __loadI64($l8 + 16);
$l9 = $t112;
__storeI64($l7 + 64, $l9);
do {
$t113 = ($l9 > 0);
if ($t113) { break 1; }
$t114 = ($l9 !== -5764607523034234880);
if ($t114) { break 2; }
} while (false);
F73::run(($l7 + 48) & 0xFFFFFFFF);
} while (false);
$t115 = __loadI64($l3);
$l9 = $t115;
__storeI64($l3, 0);
$t116 = __loadI64($l3 + 8);
$l10 = $t116;
__storeI64($l3 + 8, 0);
$t117 = __loadI64($l3 + 16);
$l11 = $t117;
__storeI64($l3 + 16, 0);
$t118 = __loadI64($l7 + 2360);
__storeI64($l7 + 40, $t118);
$t119 = __loadI64($l7 + 2352);
__storeI64($l7 + 32, $t119);
$t120 = __loadI64($l7 + 2344);
__storeI64($l7 + 24, $t120);
__storeI64($l7 + 2344, 0);
__storeI64($l7 + 2352, 0);
__storeI64($l7 + 2360, 0);
__storeI64($l7, $l9);
__storeI64($l7 + 8, $l10);
__storeI64($l7 + 16, $l11);
$t121 = __loadI32($l7 + 3228);
$l8 = $t121;
$t122 = __loadI328U($l7 + 3253);
$l12 = $t122;
$t123 = __loadI328U($l7 + 3255);
$l13 = $t123;
$t124 = __loadF64($l7 + 3032);
$l6 = $t124;
$t125 = __loadF64($l7 + 3024);
$l5 = $t125;
$t126 = __loadI328U($l7 + 3303);
$l14 = $t126;
$t127 = __loadI328U($l7 + 3302);
$l15 = $t127;
$t128 = __loadI328U($l7 + 3251);
$l16 = $t128;
$t129 = __loadI328U($l7 + 3250);
$l17 = $t129;
$t130 = __loadF64($l7 + 3016);
$l4 = $t130;
$t131 = __loadI328U($l7 + 3249);
$l18 = $t131;
$t132 = __loadI3216U($l7 + 3212);
$l19 = $t132;
$t133 = __loadF64($l7 + 3008);
$l20 = $t133;
do {
do {
do {
$t134 = __loadI328U($l7 + 3252);
$l3 = $t134;
$t135 = ($l3 + 4294967292) & 0xFFFFFFFF;
if ($t135 === 0) { break 1; } elseif ($t135 === 1) { break 2; } else { break 3; }
} while (false);
$t136 = __loadI328U($l7 + 3304);
$l3 = ($t136) ? 2 : 0;
break 2;
} while (false);
$t137 = __loadI328U($l7 + 3304);
$l3 = ($t137) ? 0 : 2;
} while (false);
$t138 = __loadI64($l7 + 2896);
__storeI64($l0 + 488, $t138);
$t139 = __loadI64($l7 + 2904);
__storeI64($l0 + 496, $t139);
$t140 = __loadI64($l7 + 2928);
__storeI64($l0 + 504, $t140);
$t141 = __loadI64($l7 + 2936);
__storeI64($l0 + 512, $t141);
$t142 = __loadI64($l7 + 2944);
__storeI64($l0 + 520, $t142);
$t143 = __loadI64($l7 + 2952);
__storeI64($l0 + 528, $t143);
$t144 = __loadI64($l7 + 2912);
__storeI64($l0 + 536, $t144);
$t145 = __loadI64($l7 + 2920);
__storeI64($l0 + 544, $t145);
$t146 = __loadI64($l7 + 1664);
__storeI64($l0 + 336, $t146);
$t147 = __loadI64($l7 + 1656);
__storeI64($l0 + 328, $t147);
$t148 = __loadI64($l7 + 1648);
__storeI64($l0 + 320, $t148);
$t149 = __loadI328U($l7 + 3258);
$l21 = $t149;
$t150 = __loadI64($l7 + 1688);
__storeI64($l0 + 360, $t150);
$t151 = __loadI64($l7 + 1680);
__storeI64($l0 + 352, $t151);
$t152 = __loadI64($l7 + 1672);
__storeI64($l0 + 344, $t152);
$t153 = __loadI64($l7 + 1696);
__storeI64($l0 + 368, $t153);
$t154 = __loadI64($l7 + 1704);
__storeI64($l0 + 376, $t154);
$t155 = __loadI64($l7 + 1712);
__storeI64($l0 + 384, $t155);
$t156 = __loadI64($l7 + 1720);
__storeI64($l0 + 392, $t156);
$t157 = __loadI64($l7 + 1728);
__storeI64($l0 + 400, $t157);
$t158 = __loadI64($l7 + 1736);
__storeI64($l0 + 408, $t158);
$t159 = __loadI64($l7 + 1760);
__storeI64($l0 + 432, $t159);
$t160 = __loadI64($l7 + 1752);
__storeI64($l0 + 424, $t160);
$t161 = __loadI64($l7 + 1744);
__storeI64($l0 + 416, $t161);
$t162 = __loadI64($l7 + 1784);
__storeI64($l0 + 456, $t162);
$t163 = __loadI64($l7 + 1776);
__storeI64($l0 + 448, $t163);
$t164 = __loadI64($l7 + 1768);
__storeI64($l0 + 440, $t164);
$t165 = __loadI64($l7 + 1792);
__storeI64($l0, $t165);
$t166 = __loadI64($l7 + 1800);
__storeI64($l0 + 8, $t166);
$t167 = __loadI64($l7 + 1808);
__storeI64($l0 + 16, $t167);
$t168 = __loadI328U($l7 + 3237);
$l22 = $t168;
$t169 = __loadI64($l7 + 1832);
__storeI64($l0 + 40, $t169);
$t170 = __loadI64($l7 + 1824);
__storeI64($l0 + 32, $t170);
$t171 = __loadI64($l7 + 1816);
__storeI64($l0 + 24, $t171);
$t172 = __loadI64($l7 + 1856);
__storeI64($l0 + 64, $t172);
$t173 = __loadI64($l7 + 1848);
__storeI64($l0 + 56, $t173);
$t174 = __loadI64($l7 + 1840);
__storeI64($l0 + 48, $t174);
$t175 = __loadI64($l7 + 1880);
__storeI64($l0 + 88, $t175);
$t176 = __loadI64($l7 + 1872);
__storeI64($l0 + 80, $t176);
$t177 = __loadI64($l7 + 1864);
__storeI64($l0 + 72, $t177);
$t178 = __loadF64($l7 + 1888);
$l23 = $t178;
$t179 = __loadF64($l7 + 1912);
$l24 = $t179;
$t180 = __loadF64($l7 + 1936);
$l25 = $t180;
$t181 = __loadF64($l7 + 1960);
__storeF64($l0 + 184, $t181);
__storeF64($l0 + 176, $l25);
__storeF64($l0 + 168, $l24);
__storeF64($l0 + 160, $l23);
$t182 = __loadF64($l7 + 1896);
$l23 = $t182;
$t183 = __loadF64($l7 + 1920);
$l24 = $t183;
$t184 = __loadF64($l7 + 1944);
$l25 = $t184;
$t185 = __loadF64($l7 + 1968);
__storeF64($l0 + 216, $t185);
__storeF64($l0 + 208, $l25);
__storeF64($l0 + 200, $l24);
__storeF64($l0 + 192, $l23);
$t186 = __loadI32($l7 + 3224);
__storeI32($l0 + 590, $t186);
$t187 = __loadI64($l7 + 88);
__storeI64($l0 + 312, $t187);
$t188 = __loadI64($l7 + 80);
__storeI64($l0 + 304, $t188);
$t189 = __loadI64($l7 + 72);
__storeI64($l0 + 296, $t189);
__copy($__bloodpdfEngineM, ($l0 + 96) & 0xFFFFFFFF, ($l7 + 960) & 0xFFFFFFFF, 64);
__storeI328($l0 + 594, $l1);
$t190 = __loadI64($l7 + 24);
__storeI64($l0 + 224, $t190);
$t191 = __loadI64($l7 + 32);
__storeI64($l0 + 232, $t191);
$t192 = __loadI64($l7 + 40);
__storeI64($l0 + 240, $t192);
$t193 = __loadI64($l2);
__storeI64($l0 + 248, $t193);
$t194 = __loadI64($l2 + 8);
__storeI64($l0 + 256, $t194);
$t195 = __loadI64($l2 + 16);
__storeI64($l0 + 264, $t195);
$t196 = __loadI64($l7 + 48);
__storeI64($l0 + 272, $t196);
$t197 = __loadI64($l7 + 56);
__storeI64($l0 + 280, $t197);
$t198 = __loadI64($l7 + 64);
__storeI64($l0 + 288, $t198);
__storeI328($l0 + 595, $l18);
__storeI3216($l0 + 584, $l19);
__storeF64($l0 + 552, $l20);
__storeI32($l0 + 586, $l8);
__storeI328($l0 + 598, $l22);
__storeI328($l0 + 597, $l21);
__storeI328($l0 + 596, $l3);
__storeI328($l0 + 600, $l14);
__storeI328($l0 + 599, $l15);
__storeF64($l0 + 560, $l4);
__storeI328($l0 + 602, $l16);
__storeI328($l0 + 601, $l17);
$t199 = __loadI64($l7);
__storeI64($l0 + 464, $t199);
$t200 = __loadI64($l7 + 8);
__storeI64($l0 + 472, $t200);
$t201 = __loadI64($l7 + 16);
__storeI64($l0 + 480, $t201);
__storeI328($l0 + 604, $l12);
__storeI328($l0 + 603, $l13);
__storeF64($l0 + 576, $l6);
__storeF64($l0 + 568, $l5);
F805::run(($l7 + 200) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l7 + 3328) & 0xFFFFFFFF;
}
}
