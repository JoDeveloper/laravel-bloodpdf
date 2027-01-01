<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F213 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 3392) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
do {
do {
$t0 = __loadI64($l4 + 16);
$l9 = $t0;
$t1 = __loadI64($l4 + 8);
$l10 = (int)(($l9 < -6917529027641081856));
$l11 = ($l10) ? ((__shru64($l9, 56)) & 31) : $t1;
$t2 = ($l11 !== 4);
if ($t2) { break 1; }
$t3 = ($l3 <= (0.0));
if ($t3) { break 3; }
$t4 = __loadI32($l4);
$t5 = __loadI32((($l10) ? $l4 : $t4));
$t6 = ($t5 !== 1701736302);
if ($t6) { break 2; }
break 3;
} while (false);
$t7 = ($l3 <= (0.0));
if ($t7) { break 2; }
$t8 = ($l11 !== 8);
if ($t8) { break 1; }
$t9 = __loadI32($l4);
$t10 = __loadI64(((($l9 < -6917529027641081856)) ? $l4 : $t9));
$l5 = (($t10 === 8390015286625923683)) ? ($l5 + (45.0)) : $l5;
} while (false);
do {
$t11 = ($l5 == (0.0));
if ($t11) { break 1; }
__storeI64($l8 + 3384, 0);
__storeI64($l8 + 3376, 21);
__storeI32($l8 + 3372, 0);
__storeI32($l8 + 3368, 1089931);
F210::run(($l8 + 1544) & 0xFFFFFFFF, $l5);
$t12 = __loadI64($l8 + 1560);
__storeI64($l8 + 3120, $t12);
$t13 = __loadI64($l8 + 1552);
__storeI64($l8 + 3112, $t13);
$t14 = __loadI64($l8 + 1544);
__storeI64($l8 + 3104, $t14);
F193::run(($l8 + 3104) & 0xFFFFFFFF, ($l8 + 3368) & 0xFFFFFFFF);
do {
$t15 = __loadI64($l8 + 3120);
$t16 = ($t15 < 1);
if ($t16) { break 1; }
F64::run(($l8 + 3104) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3368) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 1520) & 0xFFFFFFFF, $l1);
$t17 = __loadI64($l8 + 1536);
__storeI64($l8 + 3096, $t17);
$t18 = __loadI64($l8 + 1528);
__storeI64($l8 + 3088, $t18);
$t19 = __loadI64($l8 + 1520);
__storeI64($l8 + 3080, $t19);
F193::run(($l8 + 3080) & 0xFFFFFFFF, ($l8 + 3368) & 0xFFFFFFFF);
do {
$t20 = __loadI64($l8 + 3096);
$t21 = ($t20 < 1);
if ($t21) { break 1; }
F64::run(($l8 + 3080) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3368) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 1496) & 0xFFFFFFFF, $l2);
$t22 = __loadI64($l8 + 1512);
__storeI64($l8 + 3072, $t22);
$t23 = __loadI64($l8 + 1504);
__storeI64($l8 + 3064, $t23);
$t24 = __loadI64($l8 + 1496);
__storeI64($l8 + 3056, $t24);
F193::run(($l8 + 3056) & 0xFFFFFFFF, ($l8 + 3368) & 0xFFFFFFFF);
do {
$t25 = __loadI64($l8 + 3072);
$t26 = ($t25 < 1);
if ($t26) { break 1; }
F64::run(($l8 + 3056) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3368) & 0xFFFFFFFF, 1068311, 3, 4161075671);
F189::run($l0, ($l8 + 3368) & 0xFFFFFFFF);
$t27 = __loadI64($l8 + 3384);
$t28 = ($t27 < 1);
if ($t28) { break 1; }
F64::run(($l8 + 3368) & 0xFFFFFFFF);
} while (false);
$l12 = $l3 * (0.5);
do {
do {
do {
do {
$l11 = __add64($l11, -4);
$t29 = __ltu64(7, $l11);
if ($t29) { break 1; }
$t30 = __loadI32($l4);
$l10 = $t30;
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
$t31 = ($l11 & 0xFFFFFFFF);
if ($t31 === 0) { break 1; } elseif ($t31 === 1) { break 7; } elseif ($t31 === 2) { break 10; } elseif ($t31 === 3) { break 3; } elseif ($t31 === 4) { break 2; } elseif ($t31 === 5) { break 11; } elseif ($t31 === 6) { break 11; } elseif ($t31 === 7) { break 4; } else { break 1; }
} while (false);
$l10 = (($l9 < -6917529027641081856)) ? $l4 : $l10;
$t32 = __loadI32($l10);
$l4 = $t32;
$t33 = ($l4 === 1918989427);
if ($t33) { break 5; }
$t34 = ($l4 !== 1952671090);
if ($t34) { break 8; }
__storeI64($l8 + 3336, 0);
__storeI64($l8 + 3328, 9);
__storeI32($l8 + 3324, 0);
__storeI32($l8 + 3320, 1090376);
F210::run(($l8 + 728) & 0xFFFFFFFF, $l1 - $l12);
$t35 = __loadI64($l8 + 744);
$l9 = $t35;
__storeI64($l8 + 2976, $l9);
$t36 = __loadI64($l8 + 736);
__storeI64($l8 + 2968, $t36);
$t37 = __loadI64($l8 + 728);
__storeI64($l8 + 2960, $t37);
F193::run(($l8 + 2960) & 0xFFFFFFFF, ($l8 + 3320) & 0xFFFFFFFF);
do {
$t38 = ($l9 < 1);
if ($t38) { break 1; }
F64::run(($l8 + 2960) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3320) & 0xFFFFFFFF, 1090292, 5, 4161075671);
F210::run(($l8 + 704) & 0xFFFFFFFF, $l2 - $l12);
$t39 = __loadI64($l8 + 720);
$l9 = $t39;
__storeI64($l8 + 2952, $l9);
$t40 = __loadI64($l8 + 712);
__storeI64($l8 + 2944, $t40);
$t41 = __loadI64($l8 + 704);
__storeI64($l8 + 2936, $t41);
F193::run(($l8 + 2936) & 0xFFFFFFFF, ($l8 + 3320) & 0xFFFFFFFF);
do {
$t42 = ($l9 < 1);
if ($t42) { break 1; }
F64::run(($l8 + 2936) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3320) & 0xFFFFFFFF, 1090715, 9, 4161075671);
F210::run(($l8 + 680) & 0xFFFFFFFF, $l3);
$t43 = __loadI64($l8 + 696);
$l9 = $t43;
__storeI64($l8 + 2928, $l9);
$t44 = __loadI64($l8 + 688);
__storeI64($l8 + 2920, $t44);
$t45 = __loadI64($l8 + 680);
__storeI64($l8 + 2912, $t45);
F193::run(($l8 + 2912) & 0xFFFFFFFF, ($l8 + 3320) & 0xFFFFFFFF);
do {
$t46 = ($l9 < 1);
if ($t46) { break 1; }
F64::run(($l8 + 2912) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3320) & 0xFFFFFFFF, 1090402, 10, 4161075671);
F210::run(($l8 + 656) & 0xFFFFFFFF, $l3);
$t47 = __loadI64($l8 + 672);
$l9 = $t47;
__storeI64($l8 + 2904, $l9);
$t48 = __loadI64($l8 + 664);
__storeI64($l8 + 2896, $t48);
$t49 = __loadI64($l8 + 656);
__storeI64($l8 + 2888, $t49);
F193::run(($l8 + 2888) & 0xFFFFFFFF, ($l8 + 3320) & 0xFFFFFFFF);
do {
$t50 = ($l9 < 1);
if ($t50) { break 1; }
F64::run(($l8 + 2888) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3320) & 0xFFFFFFFF, 1091203, 1, 4161075671);
F189::run($l0, ($l8 + 3320) & 0xFFFFFFFF);
$t51 = __loadI64($l8 + 3336);
$t52 = ($t51 < 1);
if ($t52) { break 12; }
F64::run(($l8 + 3320) & 0xFFFFFFFF);
break 12;
} while (false);
$t53 = __loadI64(((($l9 < -6917529027641081856)) ? $l4 : $l10));
$l9 = $t53;
$t54 = ($l9 === 7308330019093836404);
if ($t54) { break 3; }
$t55 = ($l9 === 8390015286625923683);
if ($t55) { break 6; }
break 9;
} while (false);
$l4 = (($l9 < -6917529027641081856)) ? $l4 : $l10;
$t56 = __loadI6432U((($l4 + 3) & 0xFFFFFFFF));
$t57 = __loadI6432U($l4);
$t58 = ((($t56 << (32 & 63)) | $t57) !== 8390015290936878450);
if ($t58) { break 8; }
__storeI64($l8 + 3312, 0);
__storeI64($l8 + 3304, 17);
__storeI32($l8 + 3300, 0);
__storeI32($l8 + 3296, 1090449);
F210::run(($l8 + 1184) & 0xFFFFFFFF, $l1);
$t59 = __loadI64($l8 + 1200);
$l9 = $t59;
__storeI64($l8 + 2880, $l9);
$t60 = __loadI64($l8 + 1192);
__storeI64($l8 + 2872, $t60);
$t61 = __loadI64($l8 + 1184);
__storeI64($l8 + 2864, $t61);
F193::run(($l8 + 2864) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
do {
$t62 = ($l9 < 1);
if ($t62) { break 1; }
F64::run(($l8 + 2864) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3296) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 1160) & 0xFFFFFFFF, $l2 - $l12);
$t63 = __loadI64($l8 + 1176);
$l9 = $t63;
__storeI64($l8 + 2856, $l9);
$t64 = __loadI64($l8 + 1168);
__storeI64($l8 + 2848, $t64);
$t65 = __loadI64($l8 + 1160);
__storeI64($l8 + 2840, $t65);
F193::run(($l8 + 2840) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
do {
$t66 = ($l9 < 1);
if ($t66) { break 1; }
F64::run(($l8 + 2840) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3296) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 1136) & 0xFFFFFFFF, $l1 + $l12);
$t67 = __loadI64($l8 + 1152);
$l9 = $t67;
__storeI64($l8 + 2832, $l9);
$t68 = __loadI64($l8 + 1144);
__storeI64($l8 + 2824, $t68);
$t69 = __loadI64($l8 + 1136);
__storeI64($l8 + 2816, $t69);
F193::run(($l8 + 2816) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
do {
$t70 = ($l9 < 1);
if ($t70) { break 1; }
F64::run(($l8 + 2816) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3296) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 1112) & 0xFFFFFFFF, $l2);
$t71 = __loadI64($l8 + 1128);
$l9 = $t71;
__storeI64($l8 + 2808, $l9);
$t72 = __loadI64($l8 + 1120);
__storeI64($l8 + 2800, $t72);
$t73 = __loadI64($l8 + 1112);
__storeI64($l8 + 2792, $t73);
F193::run(($l8 + 2792) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
do {
$t74 = ($l9 < 1);
if ($t74) { break 1; }
F64::run(($l8 + 2792) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3296) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 1088) & 0xFFFFFFFF, $l1);
$t75 = __loadI64($l8 + 1104);
$l9 = $t75;
__storeI64($l8 + 2784, $l9);
$t76 = __loadI64($l8 + 1096);
__storeI64($l8 + 2776, $t76);
$t77 = __loadI64($l8 + 1088);
__storeI64($l8 + 2768, $t77);
F193::run(($l8 + 2768) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
do {
$t78 = ($l9 < 1);
if ($t78) { break 1; }
F64::run(($l8 + 2768) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3296) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 1064) & 0xFFFFFFFF, $l2 + $l12);
$t79 = __loadI64($l8 + 1080);
$l9 = $t79;
__storeI64($l8 + 2760, $l9);
$t80 = __loadI64($l8 + 1072);
__storeI64($l8 + 2752, $t80);
$t81 = __loadI64($l8 + 1064);
__storeI64($l8 + 2744, $t81);
F193::run(($l8 + 2744) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
do {
$t82 = ($l9 < 1);
if ($t82) { break 1; }
F64::run(($l8 + 2744) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3296) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 1040) & 0xFFFFFFFF, $l1 - $l12);
$t83 = __loadI64($l8 + 1056);
$l9 = $t83;
__storeI64($l8 + 2736, $l9);
$t84 = __loadI64($l8 + 1048);
__storeI64($l8 + 2728, $t84);
$t85 = __loadI64($l8 + 1040);
__storeI64($l8 + 2720, $t85);
F193::run(($l8 + 2720) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
do {
$t86 = ($l9 < 1);
if ($t86) { break 1; }
F64::run(($l8 + 2720) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3296) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 1016) & 0xFFFFFFFF, $l2);
$t87 = __loadI64($l8 + 1032);
$l9 = $t87;
__storeI64($l8 + 2712, $l9);
$t88 = __loadI64($l8 + 1024);
__storeI64($l8 + 2704, $t88);
$t89 = __loadI64($l8 + 1016);
__storeI64($l8 + 2696, $t89);
F193::run(($l8 + 2696) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
do {
$t90 = ($l9 < 1);
if ($t90) { break 1; }
F64::run(($l8 + 2696) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3296) & 0xFFFFFFFF, 1091203, 1, 4161075671);
F189::run($l0, ($l8 + 3296) & 0xFFFFFFFF);
$t91 = __loadI64($l8 + 3312);
$t92 = ($t91 < 1);
if ($t92) { break 10; }
F64::run(($l8 + 3296) & 0xFFFFFFFF);
break 10;
} while (false);
$t93 = F21::run((($l9 < -6917529027641081856)) ? $l4 : $l10, 1059812, 11);
$t94 = $t93;
if ($t94) { break 7; }
__storeI64($l8 + 3288, 0);
__storeI64($l8 + 3280, 9);
__storeI32($l8 + 3276, 0);
__storeI32($l8 + 3272, 1090376);
F210::run(($l8 + 1472) & 0xFFFFFFFF, $l1 - $l12);
$t95 = __loadI64($l8 + 1488);
$l9 = $t95;
__storeI64($l8 + 2688, $l9);
$t96 = __loadI64($l8 + 1480);
__storeI64($l8 + 2680, $t96);
$t97 = __loadI64($l8 + 1472);
__storeI64($l8 + 2672, $t97);
F193::run(($l8 + 2672) & 0xFFFFFFFF, ($l8 + 3272) & 0xFFFFFFFF);
do {
$t98 = ($l9 < 1);
if ($t98) { break 1; }
F64::run(($l8 + 2672) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3272) & 0xFFFFFFFF, 1090292, 5, 4161075671);
F210::run(($l8 + 1448) & 0xFFFFFFFF, $l2 - $l12);
$t99 = __loadI64($l8 + 1464);
$l9 = $t99;
__storeI64($l8 + 2664, $l9);
$t100 = __loadI64($l8 + 1456);
__storeI64($l8 + 2656, $t100);
$t101 = __loadI64($l8 + 1448);
__storeI64($l8 + 2648, $t101);
F193::run(($l8 + 2648) & 0xFFFFFFFF, ($l8 + 3272) & 0xFFFFFFFF);
do {
$t102 = ($l9 < 1);
if ($t102) { break 1; }
F64::run(($l8 + 2648) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3272) & 0xFFFFFFFF, 1090715, 9, 4161075671);
F210::run(($l8 + 1424) & 0xFFFFFFFF, $l3);
$t103 = __loadI64($l8 + 1440);
$l9 = $t103;
__storeI64($l8 + 2640, $l9);
$t104 = __loadI64($l8 + 1432);
__storeI64($l8 + 2632, $t104);
$t105 = __loadI64($l8 + 1424);
__storeI64($l8 + 2624, $t105);
F193::run(($l8 + 2624) & 0xFFFFFFFF, ($l8 + 3272) & 0xFFFFFFFF);
do {
$t106 = ($l9 < 1);
if ($t106) { break 1; }
F64::run(($l8 + 2624) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3272) & 0xFFFFFFFF, 1090402, 10, 4161075671);
F210::run(($l8 + 1400) & 0xFFFFFFFF, $l3);
$t107 = __loadI64($l8 + 1416);
$l9 = $t107;
__storeI64($l8 + 2616, $l9);
$t108 = __loadI64($l8 + 1408);
__storeI64($l8 + 2608, $t108);
$t109 = __loadI64($l8 + 1400);
__storeI64($l8 + 2600, $t109);
F193::run(($l8 + 2600) & 0xFFFFFFFF, ($l8 + 3272) & 0xFFFFFFFF);
do {
$t110 = ($l9 < 1);
if ($t110) { break 1; }
F64::run(($l8 + 2600) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3272) & 0xFFFFFFFF, 1090298, 6, 4161075671);
$l3 = $l3 * (0.2);
F210::run(($l8 + 1376) & 0xFFFFFFFF, $l3);
$t111 = __loadI64($l8 + 1392);
$l9 = $t111;
__storeI64($l8 + 2592, $l9);
$t112 = __loadI64($l8 + 1384);
__storeI64($l8 + 2584, $t112);
$t113 = __loadI64($l8 + 1376);
__storeI64($l8 + 2576, $t113);
F193::run(($l8 + 2576) & 0xFFFFFFFF, ($l8 + 3272) & 0xFFFFFFFF);
do {
$t114 = ($l9 < 1);
if ($t114) { break 1; }
F64::run(($l8 + 2576) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3272) & 0xFFFFFFFF, 1090235, 6, 4161075671);
F210::run(($l8 + 1352) & 0xFFFFFFFF, $l3);
$t115 = __loadI64($l8 + 1368);
$l9 = $t115;
__storeI64($l8 + 2568, $l9);
$t116 = __loadI64($l8 + 1360);
__storeI64($l8 + 2560, $t116);
$t117 = __loadI64($l8 + 1352);
__storeI64($l8 + 2552, $t117);
F193::run(($l8 + 2552) & 0xFFFFFFFF, ($l8 + 3272) & 0xFFFFFFFF);
do {
$t118 = ($l9 < 1);
if ($t118) { break 1; }
F64::run(($l8 + 2552) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3272) & 0xFFFFFFFF, 1091203, 1, 4161075671);
F189::run($l0, ($l8 + 3272) & 0xFFFFFFFF);
$t119 = __loadI64($l8 + 3288);
$t120 = ($t119 < 1);
if ($t120) { break 9; }
F64::run(($l8 + 3272) & 0xFFFFFFFF);
break 9;
} while (false);
__storeI64($l8 + 3264, 0);
__storeI64($l8 + 3256, 17);
__storeI32($l8 + 3252, 0);
__storeI32($l8 + 3248, 1090449);
F210::run(($l8 + 1328) & 0xFFFFFFFF, $l1);
$t121 = __loadI64($l8 + 1344);
$l9 = $t121;
__storeI64($l8 + 2544, $l9);
$t122 = __loadI64($l8 + 1336);
__storeI64($l8 + 2536, $t122);
$t123 = __loadI64($l8 + 1328);
__storeI64($l8 + 2528, $t123);
F193::run(($l8 + 2528) & 0xFFFFFFFF, ($l8 + 3248) & 0xFFFFFFFF);
do {
$t124 = ($l9 < 1);
if ($t124) { break 1; }
F64::run(($l8 + 2528) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3248) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 1304) & 0xFFFFFFFF, $l2 - $l12);
$t125 = __loadI64($l8 + 1320);
$l9 = $t125;
__storeI64($l8 + 2520, $l9);
$t126 = __loadI64($l8 + 1312);
__storeI64($l8 + 2512, $t126);
$t127 = __loadI64($l8 + 1304);
__storeI64($l8 + 2504, $t127);
F193::run(($l8 + 2504) & 0xFFFFFFFF, ($l8 + 3248) & 0xFFFFFFFF);
do {
$t128 = ($l9 < 1);
if ($t128) { break 1; }
F64::run(($l8 + 2504) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3248) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 1280) & 0xFFFFFFFF, $l1 + $l12);
$t129 = __loadI64($l8 + 1296);
$l9 = $t129;
__storeI64($l8 + 2496, $l9);
$t130 = __loadI64($l8 + 1288);
__storeI64($l8 + 2488, $t130);
$t131 = __loadI64($l8 + 1280);
__storeI64($l8 + 2480, $t131);
F193::run(($l8 + 2480) & 0xFFFFFFFF, ($l8 + 3248) & 0xFFFFFFFF);
do {
$t132 = ($l9 < 1);
if ($t132) { break 1; }
F64::run(($l8 + 2480) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3248) & 0xFFFFFFFF, 1093929, 1, 4161075671);
$l3 = $l2 + $l12;
F210::run(($l8 + 1256) & 0xFFFFFFFF, $l3);
$t133 = __loadI64($l8 + 1272);
$l9 = $t133;
__storeI64($l8 + 2472, $l9);
$t134 = __loadI64($l8 + 1264);
__storeI64($l8 + 2464, $t134);
$t135 = __loadI64($l8 + 1256);
__storeI64($l8 + 2456, $t135);
F193::run(($l8 + 2456) & 0xFFFFFFFF, ($l8 + 3248) & 0xFFFFFFFF);
do {
$t136 = ($l9 < 1);
if ($t136) { break 1; }
F64::run(($l8 + 2456) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3248) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 1232) & 0xFFFFFFFF, $l1 - $l12);
$t137 = __loadI64($l8 + 1248);
$l9 = $t137;
__storeI64($l8 + 2448, $l9);
$t138 = __loadI64($l8 + 1240);
__storeI64($l8 + 2440, $t138);
$t139 = __loadI64($l8 + 1232);
__storeI64($l8 + 2432, $t139);
F193::run(($l8 + 2432) & 0xFFFFFFFF, ($l8 + 3248) & 0xFFFFFFFF);
do {
$t140 = ($l9 < 1);
if ($t140) { break 1; }
F64::run(($l8 + 2432) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3248) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 1208) & 0xFFFFFFFF, $l3);
$t141 = __loadI64($l8 + 1224);
$l9 = $t141;
__storeI64($l8 + 2424, $l9);
$t142 = __loadI64($l8 + 1216);
__storeI64($l8 + 2416, $t142);
$t143 = __loadI64($l8 + 1208);
__storeI64($l8 + 2408, $t143);
F193::run(($l8 + 2408) & 0xFFFFFFFF, ($l8 + 3248) & 0xFFFFFFFF);
do {
$t144 = ($l9 < 1);
if ($t144) { break 1; }
F64::run(($l8 + 2408) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3248) & 0xFFFFFFFF, 1091203, 1, 4161075671);
F189::run($l0, ($l8 + 3248) & 0xFFFFFFFF);
$t145 = __loadI64($l8 + 3264);
$t146 = ($t145 < 1);
if ($t146) { break 8; }
F64::run(($l8 + 3248) & 0xFFFFFFFF);
break 8;
} while (false);
__storeI64($l8 + 3240, 0);
__storeI64($l8 + 3232, 2);
__storeI32($l8 + 3228, 0);
__storeI32($l8 + 3224, 1093157);
F210::run(($l8 + 632) & 0xFFFFFFFF, $l1 - $l12);
$t147 = __loadI64($l8 + 648);
__storeI64($l8 + 2400, $t147);
$t148 = __loadI64($l8 + 640);
__storeI64($l8 + 2392, $t148);
$t149 = __loadI64($l8 + 632);
__storeI64($l8 + 2384, $t149);
F193::run(($l8 + 2384) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t150 = __loadI64($l8 + 2400);
$t151 = ($t150 < 1);
if ($t151) { break 1; }
F64::run(($l8 + 2384) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3224) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 608) & 0xFFFFFFFF, $l2);
$t152 = __loadI64($l8 + 624);
__storeI64($l8 + 2376, $t152);
$t153 = __loadI64($l8 + 616);
__storeI64($l8 + 2368, $t153);
$t154 = __loadI64($l8 + 608);
__storeI64($l8 + 2360, $t154);
F193::run(($l8 + 2360) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t155 = __loadI64($l8 + 2376);
$t156 = ($t155 < 1);
if ($t156) { break 1; }
F64::run(($l8 + 2360) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3224) & 0xFFFFFFFF, 1093160, 3, 4161075671);
F210::run(($l8 + 584) & 0xFFFFFFFF, $l1 + $l12);
$t157 = __loadI64($l8 + 600);
__storeI64($l8 + 2352, $t157);
$t158 = __loadI64($l8 + 592);
__storeI64($l8 + 2344, $t158);
$t159 = __loadI64($l8 + 584);
__storeI64($l8 + 2336, $t159);
F193::run(($l8 + 2336) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t160 = __loadI64($l8 + 2352);
$t161 = ($t160 < 1);
if ($t161) { break 1; }
F64::run(($l8 + 2336) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3224) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 560) & 0xFFFFFFFF, $l2);
$t162 = __loadI64($l8 + 576);
$l9 = $t162;
__storeI64($l8 + 2328, $l9);
$t163 = __loadI64($l8 + 568);
__storeI64($l8 + 2320, $t163);
$t164 = __loadI64($l8 + 560);
__storeI64($l8 + 2312, $t164);
F193::run(($l8 + 2312) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t165 = ($l9 < 1);
if ($t165) { break 1; }
F64::run(($l8 + 2312) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3224) & 0xFFFFFFFF, 1093156, 3, 4161075671);
F210::run(($l8 + 536) & 0xFFFFFFFF, $l1);
$t166 = __loadI64($l8 + 552);
$l9 = $t166;
__storeI64($l8 + 2304, $l9);
$t167 = __loadI64($l8 + 544);
__storeI64($l8 + 2296, $t167);
$t168 = __loadI64($l8 + 536);
__storeI64($l8 + 2288, $t168);
F193::run(($l8 + 2288) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t169 = ($l9 < 1);
if ($t169) { break 1; }
F64::run(($l8 + 2288) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3224) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 512) & 0xFFFFFFFF, $l2 - $l12);
$t170 = __loadI64($l8 + 528);
$l9 = $t170;
__storeI64($l8 + 2280, $l9);
$t171 = __loadI64($l8 + 520);
__storeI64($l8 + 2272, $t171);
$t172 = __loadI64($l8 + 512);
__storeI64($l8 + 2264, $t172);
F193::run(($l8 + 2264) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t173 = ($l9 < 1);
if ($t173) { break 1; }
F64::run(($l8 + 2264) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3224) & 0xFFFFFFFF, 1093160, 3, 4161075671);
F210::run(($l8 + 488) & 0xFFFFFFFF, $l1);
$t174 = __loadI64($l8 + 504);
$l9 = $t174;
__storeI64($l8 + 2256, $l9);
$t175 = __loadI64($l8 + 496);
__storeI64($l8 + 2248, $t175);
$t176 = __loadI64($l8 + 488);
__storeI64($l8 + 2240, $t176);
F193::run(($l8 + 2240) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t177 = ($l9 < 1);
if ($t177) { break 1; }
F64::run(($l8 + 2240) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3224) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 464) & 0xFFFFFFFF, $l2 + $l12);
$t178 = __loadI64($l8 + 480);
$l9 = $t178;
__storeI64($l8 + 2232, $l9);
$t179 = __loadI64($l8 + 472);
__storeI64($l8 + 2224, $t179);
$t180 = __loadI64($l8 + 464);
__storeI64($l8 + 2216, $t180);
F193::run(($l8 + 2216) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t181 = ($l9 < 1);
if ($t181) { break 1; }
F64::run(($l8 + 2216) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3224) & 0xFFFFFFFF, 1093156, 3, 4161075671);
$l3 = $l12 * (0.707);
$l12 = $l1 - $l3;
F210::run(($l8 + 440) & 0xFFFFFFFF, $l12);
$t182 = __loadI64($l8 + 456);
$l9 = $t182;
__storeI64($l8 + 2208, $l9);
$t183 = __loadI64($l8 + 448);
__storeI64($l8 + 2200, $t183);
$t184 = __loadI64($l8 + 440);
__storeI64($l8 + 2192, $t184);
F193::run(($l8 + 2192) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t185 = ($l9 < 1);
if ($t185) { break 1; }
F64::run(($l8 + 2192) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3224) & 0xFFFFFFFF, 1093929, 1, 4161075671);
$l13 = $l2 - $l3;
F210::run(($l8 + 416) & 0xFFFFFFFF, $l13);
$t186 = __loadI64($l8 + 432);
$l9 = $t186;
__storeI64($l8 + 2184, $l9);
$t187 = __loadI64($l8 + 424);
__storeI64($l8 + 2176, $t187);
$t188 = __loadI64($l8 + 416);
__storeI64($l8 + 2168, $t188);
F193::run(($l8 + 2168) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t189 = ($l9 < 1);
if ($t189) { break 1; }
F64::run(($l8 + 2168) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3224) & 0xFFFFFFFF, 1093160, 3, 4161075671);
$l1 = $l1 + $l3;
F210::run(($l8 + 392) & 0xFFFFFFFF, $l1);
$t190 = __loadI64($l8 + 408);
$l9 = $t190;
__storeI64($l8 + 2160, $l9);
$t191 = __loadI64($l8 + 400);
__storeI64($l8 + 2152, $t191);
$t192 = __loadI64($l8 + 392);
__storeI64($l8 + 2144, $t192);
F193::run(($l8 + 2144) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t193 = ($l9 < 1);
if ($t193) { break 1; }
F64::run(($l8 + 2144) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3224) & 0xFFFFFFFF, 1093929, 1, 4161075671);
$l3 = $l2 + $l3;
F210::run(($l8 + 368) & 0xFFFFFFFF, $l3);
$t194 = __loadI64($l8 + 384);
$l9 = $t194;
__storeI64($l8 + 2136, $l9);
$t195 = __loadI64($l8 + 376);
__storeI64($l8 + 2128, $t195);
$t196 = __loadI64($l8 + 368);
__storeI64($l8 + 2120, $t196);
F193::run(($l8 + 2120) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t197 = ($l9 < 1);
if ($t197) { break 1; }
F64::run(($l8 + 2120) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3224) & 0xFFFFFFFF, 1093156, 3, 4161075671);
F210::run(($l8 + 344) & 0xFFFFFFFF, $l1);
$t198 = __loadI64($l8 + 360);
$l9 = $t198;
__storeI64($l8 + 2112, $l9);
$t199 = __loadI64($l8 + 352);
__storeI64($l8 + 2104, $t199);
$t200 = __loadI64($l8 + 344);
__storeI64($l8 + 2096, $t200);
F193::run(($l8 + 2096) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t201 = ($l9 < 1);
if ($t201) { break 1; }
F64::run(($l8 + 2096) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3224) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 320) & 0xFFFFFFFF, $l13);
$t202 = __loadI64($l8 + 336);
$l9 = $t202;
__storeI64($l8 + 2088, $l9);
$t203 = __loadI64($l8 + 328);
__storeI64($l8 + 2080, $t203);
$t204 = __loadI64($l8 + 320);
__storeI64($l8 + 2072, $t204);
F193::run(($l8 + 2072) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t205 = ($l9 < 1);
if ($t205) { break 1; }
F64::run(($l8 + 2072) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3224) & 0xFFFFFFFF, 1093160, 3, 4161075671);
F210::run(($l8 + 296) & 0xFFFFFFFF, $l12);
$t206 = __loadI64($l8 + 312);
$l9 = $t206;
__storeI64($l8 + 2064, $l9);
$t207 = __loadI64($l8 + 304);
__storeI64($l8 + 2056, $t207);
$t208 = __loadI64($l8 + 296);
__storeI64($l8 + 2048, $t208);
F193::run(($l8 + 2048) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t209 = ($l9 < 1);
if ($t209) { break 1; }
F64::run(($l8 + 2048) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3224) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 272) & 0xFFFFFFFF, $l3);
$t210 = __loadI64($l8 + 288);
$l9 = $t210;
__storeI64($l8 + 2040, $l9);
$t211 = __loadI64($l8 + 280);
__storeI64($l8 + 2032, $t211);
$t212 = __loadI64($l8 + 272);
__storeI64($l8 + 2024, $t212);
F193::run(($l8 + 2024) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t213 = ($l9 < 1);
if ($t213) { break 1; }
F64::run(($l8 + 2024) & 0xFFFFFFFF);
} while (false);
F2198::run($l0, ($l8 + 3224) & 0xFFFFFFFF, $l6, $l7);
$t214 = __loadI64($l8 + 3240);
$t215 = ($t214 < 1);
if ($t215) { break 8; }
F64::run(($l8 + 3224) & 0xFFFFFFFF);
break 8;
} while (false);
$l4 = (($l9 < -6917529027641081856)) ? $l4 : $l10;
$t216 = __loadI6432U((($l4 + 1) & 0xFFFFFFFF));
$t217 = __loadI6432U($l4);
$t218 = ((($t216 << (32 & 63)) | $t217) !== 8319115474037076579);
if ($t218) { break 4; }
} while (false);
__storeI64($l8 + 3216, 0);
__storeI64($l8 + 3208, 2);
__storeI32($l8 + 3204, 0);
__storeI32($l8 + 3200, 1093157);
F210::run(($l8 + 920) & 0xFFFFFFFF, $l1 - $l12);
$t219 = __loadI64($l8 + 936);
$l9 = $t219;
__storeI64($l8 + 2016, $l9);
$t220 = __loadI64($l8 + 928);
__storeI64($l8 + 2008, $t220);
$t221 = __loadI64($l8 + 920);
__storeI64($l8 + 2000, $t221);
F193::run(($l8 + 2000) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
do {
$t222 = ($l9 < 1);
if ($t222) { break 1; }
F64::run(($l8 + 2000) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3200) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 896) & 0xFFFFFFFF, $l2);
$t223 = __loadI64($l8 + 912);
$l9 = $t223;
__storeI64($l8 + 1992, $l9);
$t224 = __loadI64($l8 + 904);
__storeI64($l8 + 1984, $t224);
$t225 = __loadI64($l8 + 896);
__storeI64($l8 + 1976, $t225);
F193::run(($l8 + 1976) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
do {
$t226 = ($l9 < 1);
if ($t226) { break 1; }
F64::run(($l8 + 1976) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3200) & 0xFFFFFFFF, 1093160, 3, 4161075671);
F210::run(($l8 + 872) & 0xFFFFFFFF, $l1 + $l12);
$t227 = __loadI64($l8 + 888);
$l9 = $t227;
__storeI64($l8 + 1968, $l9);
$t228 = __loadI64($l8 + 880);
__storeI64($l8 + 1960, $t228);
$t229 = __loadI64($l8 + 872);
__storeI64($l8 + 1952, $t229);
F193::run(($l8 + 1952) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
do {
$t230 = ($l9 < 1);
if ($t230) { break 1; }
F64::run(($l8 + 1952) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3200) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 848) & 0xFFFFFFFF, $l2);
$t231 = __loadI64($l8 + 864);
$l9 = $t231;
__storeI64($l8 + 1944, $l9);
$t232 = __loadI64($l8 + 856);
__storeI64($l8 + 1936, $t232);
$t233 = __loadI64($l8 + 848);
__storeI64($l8 + 1928, $t233);
F193::run(($l8 + 1928) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
do {
$t234 = ($l9 < 1);
if ($t234) { break 1; }
F64::run(($l8 + 1928) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3200) & 0xFFFFFFFF, 1093156, 3, 4161075671);
F210::run(($l8 + 824) & 0xFFFFFFFF, $l1);
$t235 = __loadI64($l8 + 840);
$l9 = $t235;
__storeI64($l8 + 1920, $l9);
$t236 = __loadI64($l8 + 832);
__storeI64($l8 + 1912, $t236);
$t237 = __loadI64($l8 + 824);
__storeI64($l8 + 1904, $t237);
F193::run(($l8 + 1904) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
do {
$t238 = ($l9 < 1);
if ($t238) { break 1; }
F64::run(($l8 + 1904) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3200) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 800) & 0xFFFFFFFF, $l2 - $l12);
$t239 = __loadI64($l8 + 816);
$l9 = $t239;
__storeI64($l8 + 1896, $l9);
$t240 = __loadI64($l8 + 808);
__storeI64($l8 + 1888, $t240);
$t241 = __loadI64($l8 + 800);
__storeI64($l8 + 1880, $t241);
F193::run(($l8 + 1880) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
do {
$t242 = ($l9 < 1);
if ($t242) { break 1; }
F64::run(($l8 + 1880) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3200) & 0xFFFFFFFF, 1093160, 3, 4161075671);
F210::run(($l8 + 776) & 0xFFFFFFFF, $l1);
$t243 = __loadI64($l8 + 792);
$l9 = $t243;
__storeI64($l8 + 1872, $l9);
$t244 = __loadI64($l8 + 784);
__storeI64($l8 + 1864, $t244);
$t245 = __loadI64($l8 + 776);
__storeI64($l8 + 1856, $t245);
F193::run(($l8 + 1856) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
do {
$t246 = ($l9 < 1);
if ($t246) { break 1; }
F64::run(($l8 + 1856) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3200) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 752) & 0xFFFFFFFF, $l2 + $l12);
$t247 = __loadI64($l8 + 768);
$l9 = $t247;
__storeI64($l8 + 1848, $l9);
$t248 = __loadI64($l8 + 760);
__storeI64($l8 + 1840, $t248);
$t249 = __loadI64($l8 + 752);
__storeI64($l8 + 1832, $t249);
F193::run(($l8 + 1832) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
do {
$t250 = ($l9 < 1);
if ($t250) { break 1; }
F64::run(($l8 + 1832) & 0xFFFFFFFF);
} while (false);
F2198::run($l0, ($l8 + 3200) & 0xFFFFFFFF, $l6, $l7);
$t251 = __loadI64($l8 + 3216);
$t252 = ($t251 < 1);
if ($t252) { break 6; }
F64::run(($l8 + 3200) & 0xFFFFFFFF);
break 6;
} while (false);
do {
$t253 = __loadI32($l10);
$t254 = ($t253 === 1752392036);
if ($t254) { break 1; }
$t255 = __loadI32($l10);
$t256 = ($t255 !== 1701734764);
if ($t256) { break 3; }
__storeI64($l8 + 3168, 0);
__storeI64($l8 + 3160, 2);
__storeI32($l8 + 3156, 0);
__storeI32($l8 + 3152, 1093157);
F210::run(($l8 + 248) & 0xFFFFFFFF, $l1 - $l12);
$t257 = __loadI64($l8 + 264);
$l9 = $t257;
__storeI64($l8 + 1728, $l9);
$t258 = __loadI64($l8 + 256);
__storeI64($l8 + 1720, $t258);
$t259 = __loadI64($l8 + 248);
__storeI64($l8 + 1712, $t259);
F193::run(($l8 + 1712) & 0xFFFFFFFF, ($l8 + 3152) & 0xFFFFFFFF);
do {
$t260 = ($l9 < 1);
if ($t260) { break 1; }
F64::run(($l8 + 1712) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3152) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 224) & 0xFFFFFFFF, $l2);
$t261 = __loadI64($l8 + 240);
$l9 = $t261;
__storeI64($l8 + 1704, $l9);
$t262 = __loadI64($l8 + 232);
__storeI64($l8 + 1696, $t262);
$t263 = __loadI64($l8 + 224);
__storeI64($l8 + 1688, $t263);
F193::run(($l8 + 1688) & 0xFFFFFFFF, ($l8 + 3152) & 0xFFFFFFFF);
do {
$t264 = ($l9 < 1);
if ($t264) { break 1; }
F64::run(($l8 + 1688) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3152) & 0xFFFFFFFF, 1093160, 3, 4161075671);
F210::run(($l8 + 200) & 0xFFFFFFFF, $l1 + $l12);
$t265 = __loadI64($l8 + 216);
$l9 = $t265;
__storeI64($l8 + 1680, $l9);
$t266 = __loadI64($l8 + 208);
__storeI64($l8 + 1672, $t266);
$t267 = __loadI64($l8 + 200);
__storeI64($l8 + 1664, $t267);
F193::run(($l8 + 1664) & 0xFFFFFFFF, ($l8 + 3152) & 0xFFFFFFFF);
do {
$t268 = ($l9 < 1);
if ($t268) { break 1; }
F64::run(($l8 + 1664) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3152) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 176) & 0xFFFFFFFF, $l2);
$t269 = __loadI64($l8 + 192);
$l9 = $t269;
__storeI64($l8 + 1656, $l9);
$t270 = __loadI64($l8 + 184);
__storeI64($l8 + 1648, $t270);
$t271 = __loadI64($l8 + 176);
__storeI64($l8 + 1640, $t271);
F193::run(($l8 + 1640) & 0xFFFFFFFF, ($l8 + 3152) & 0xFFFFFFFF);
do {
$t272 = ($l9 < 1);
if ($t272) { break 1; }
F64::run(($l8 + 1640) & 0xFFFFFFFF);
} while (false);
F2198::run($l0, ($l8 + 3152) & 0xFFFFFFFF, $l6, $l7);
$t273 = __loadI64($l8 + 3168);
$t274 = ($t273 < 1);
if ($t274) { break 6; }
F64::run(($l8 + 3152) & 0xFFFFFFFF);
break 6;
} while (false);
__storeI64($l8 + 3192, 0);
__storeI64($l8 + 3184, 2);
__storeI32($l8 + 3180, 0);
__storeI32($l8 + 3176, 1093157);
F210::run(($l8 + 152) & 0xFFFFFFFF, $l1);
$t275 = __loadI64($l8 + 168);
$l9 = $t275;
__storeI64($l8 + 1824, $l9);
$t276 = __loadI64($l8 + 160);
__storeI64($l8 + 1816, $t276);
$t277 = __loadI64($l8 + 152);
__storeI64($l8 + 1808, $t277);
F193::run(($l8 + 1808) & 0xFFFFFFFF, ($l8 + 3176) & 0xFFFFFFFF);
do {
$t278 = ($l9 < 1);
if ($t278) { break 1; }
F64::run(($l8 + 1808) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3176) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 128) & 0xFFFFFFFF, $l2);
$t279 = __loadI64($l8 + 144);
$l9 = $t279;
__storeI64($l8 + 1800, $l9);
$t280 = __loadI64($l8 + 136);
__storeI64($l8 + 1792, $t280);
$t281 = __loadI64($l8 + 128);
__storeI64($l8 + 1784, $t281);
F193::run(($l8 + 1784) & 0xFFFFFFFF, ($l8 + 3176) & 0xFFFFFFFF);
do {
$t282 = ($l9 < 1);
if ($t282) { break 1; }
F64::run(($l8 + 1784) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3176) & 0xFFFFFFFF, 1093160, 3, 4161075671);
F210::run(($l8 + 104) & 0xFFFFFFFF, $l1 + $l12);
$t283 = __loadI64($l8 + 120);
$l9 = $t283;
__storeI64($l8 + 1776, $l9);
$t284 = __loadI64($l8 + 112);
__storeI64($l8 + 1768, $t284);
$t285 = __loadI64($l8 + 104);
__storeI64($l8 + 1760, $t285);
F193::run(($l8 + 1760) & 0xFFFFFFFF, ($l8 + 3176) & 0xFFFFFFFF);
do {
$t286 = ($l9 < 1);
if ($t286) { break 1; }
F64::run(($l8 + 1760) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3176) & 0xFFFFFFFF, 1093929, 1, 4161075671);
F210::run(($l8 + 80) & 0xFFFFFFFF, $l2);
$t287 = __loadI64($l8 + 96);
$l9 = $t287;
__storeI64($l8 + 1752, $l9);
$t288 = __loadI64($l8 + 88);
__storeI64($l8 + 1744, $t288);
$t289 = __loadI64($l8 + 80);
__storeI64($l8 + 1736, $t289);
F193::run(($l8 + 1736) & 0xFFFFFFFF, ($l8 + 3176) & 0xFFFFFFFF);
do {
$t290 = ($l9 < 1);
if ($t290) { break 1; }
F64::run(($l8 + 1736) & 0xFFFFFFFF);
} while (false);
F2198::run($l0, ($l8 + 3176) & 0xFFFFFFFF, $l6, $l7);
$t291 = __loadI64($l8 + 3192);
$t292 = ($t291 < 1);
if ($t292) { break 5; }
F64::run(($l8 + 3176) & 0xFFFFFFFF);
break 5;
} while (false);
$l4 = (($l9 < -6917529027641081856)) ? $l4 : $l10;
$t293 = __loadI6432U((($l4 + 2) & 0xFFFFFFFF));
$t294 = __loadI6432U($l4);
$t295 = ((($t293 << (32 & 63)) | $t294) === 7308325638261336419);
if ($t295) { break 2; }
} while (false);
__storeI64($l8 + 3144, 0);
__storeI64($l8 + 3136, 12);
__storeI32($l8 + 3132, 0);
__storeI32($l8 + 3128, 1090312);
F210::run(($l8 + 56) & 0xFFFFFFFF, $l1);
$t296 = __loadI64($l8 + 72);
$l9 = $t296;
__storeI64($l8 + 1632, $l9);
$t297 = __loadI64($l8 + 64);
__storeI64($l8 + 1624, $t297);
$t298 = __loadI64($l8 + 56);
__storeI64($l8 + 1616, $t298);
F193::run(($l8 + 1616) & 0xFFFFFFFF, ($l8 + 3128) & 0xFFFFFFFF);
do {
$t299 = ($l9 < 1);
if ($t299) { break 1; }
F64::run(($l8 + 1616) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3128) & 0xFFFFFFFF, 1090265, 6, 4161075671);
F210::run(($l8 + 32) & 0xFFFFFFFF, $l2);
$t300 = __loadI64($l8 + 48);
$l9 = $t300;
__storeI64($l8 + 1608, $l9);
$t301 = __loadI64($l8 + 40);
__storeI64($l8 + 1600, $t301);
$t302 = __loadI64($l8 + 32);
__storeI64($l8 + 1592, $t302);
F193::run(($l8 + 1592) & 0xFFFFFFFF, ($l8 + 3128) & 0xFFFFFFFF);
do {
$t303 = ($l9 < 1);
if ($t303) { break 1; }
F64::run(($l8 + 1592) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3128) & 0xFFFFFFFF, 1090537, 5, 4161075671);
F210::run(($l8 + 8) & 0xFFFFFFFF, $l12);
$t304 = __loadI64($l8 + 24);
$l9 = $t304;
__storeI64($l8 + 1584, $l9);
$t305 = __loadI64($l8 + 16);
__storeI64($l8 + 1576, $t305);
$t306 = __loadI64($l8 + 8);
__storeI64($l8 + 1568, $t306);
F193::run(($l8 + 1568) & 0xFFFFFFFF, ($l8 + 3128) & 0xFFFFFFFF);
do {
$t307 = ($l9 < 1);
if ($t307) { break 1; }
F64::run(($l8 + 1568) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3128) & 0xFFFFFFFF, 1091203, 1, 4161075671);
F189::run($l0, ($l8 + 3128) & 0xFFFFFFFF);
$t308 = __loadI64($l8 + 3144);
$t309 = ($t308 < 1);
if ($t309) { break 2; }
F64::run(($l8 + 3128) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l8 + 3360, 0);
__storeI64($l8 + 3352, 12);
__storeI32($l8 + 3348, 0);
__storeI32($l8 + 3344, 1090312);
F210::run(($l8 + 992) & 0xFFFFFFFF, $l1);
$t310 = __loadI64($l8 + 1008);
$l9 = $t310;
__storeI64($l8 + 3048, $l9);
$t311 = __loadI64($l8 + 1000);
__storeI64($l8 + 3040, $t311);
$t312 = __loadI64($l8 + 992);
__storeI64($l8 + 3032, $t312);
F193::run(($l8 + 3032) & 0xFFFFFFFF, ($l8 + 3344) & 0xFFFFFFFF);
do {
$t313 = ($l9 < 1);
if ($t313) { break 1; }
F64::run(($l8 + 3032) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3344) & 0xFFFFFFFF, 1090265, 6, 4161075671);
F210::run(($l8 + 968) & 0xFFFFFFFF, $l2);
$t314 = __loadI64($l8 + 984);
$l9 = $t314;
__storeI64($l8 + 3024, $l9);
$t315 = __loadI64($l8 + 976);
__storeI64($l8 + 3016, $t315);
$t316 = __loadI64($l8 + 968);
__storeI64($l8 + 3008, $t316);
F193::run(($l8 + 3008) & 0xFFFFFFFF, ($l8 + 3344) & 0xFFFFFFFF);
do {
$t317 = ($l9 < 1);
if ($t317) { break 1; }
F64::run(($l8 + 3008) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3344) & 0xFFFFFFFF, 1090537, 5, 4161075671);
F210::run(($l8 + 944) & 0xFFFFFFFF, $l12);
$t318 = __loadI64($l8 + 960);
$l9 = $t318;
__storeI64($l8 + 3000, $l9);
$t319 = __loadI64($l8 + 952);
__storeI64($l8 + 2992, $t319);
$t320 = __loadI64($l8 + 944);
__storeI64($l8 + 2984, $t320);
F193::run(($l8 + 2984) & 0xFFFFFFFF, ($l8 + 3344) & 0xFFFFFFFF);
do {
$t321 = ($l9 < 1);
if ($t321) { break 1; }
F64::run(($l8 + 2984) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 3344) & 0xFFFFFFFF, 1091203, 1, 4161075671);
F189::run($l0, ($l8 + 3344) & 0xFFFFFFFF);
$t322 = __loadI64($l8 + 3360);
$t323 = ($t322 < 1);
if ($t323) { break 1; }
F64::run(($l8 + 3344) & 0xFFFFFFFF);
} while (false);
F2197::run($l0, $l6, $l7);
} while (false);
$t324 = ($l5 == (0.0));
if ($t324) { break 1; }
F189::run($l0, 1231976);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 3392) & 0xFFFFFFFF;
}
}
