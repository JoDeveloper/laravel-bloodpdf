<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2132 {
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
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l5 = ($__bloodpdfEngineG0 - 1584) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F65::run(($l5 + 824) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l5 + 840);
$l6 = $t0;
__storeI64($l5 + 928, $l6);
$t1 = __loadI64($l5 + 832);
__storeI64($l5 + 920, $t1);
$t2 = __loadI64($l5 + 824);
__storeI64($l5 + 912, $t2);
F829::run(($l5 + 800) & 0xFFFFFFFF, ($l5 + 912) & 0xFFFFFFFF);
$t3 = __loadI64($l5 + 816);
$l7 = $t3;
$t4 = __loadI64($l5 + 808);
$l8 = $t4;
$t5 = __loadI32($l5 + 804);
$l9 = $t5;
$t6 = __loadI32($l5 + 800);
$l1 = $t6;
do {
$t7 = ($l6 < 1);
if ($t7) { break 1; }
F64::run(($l5 + 912) & 0xFFFFFFFF);
} while (false);
__storeI32($l5 + 1164, $l9);
__storeI32($l5 + 1160, $l1);
__storeI64($l5 + 1176, $l7);
__storeI64($l5 + 1168, $l8);
do {
do {
do {
$l9 = (int)(($l7 < -6917529027641081856));
$l8 = ($l9) ? ((__shru64($l7, 56)) & 31) : $l8;
$t8 = ($l8 === 12);
if ($t8) { break 1; }
$t9 = ($l8 !== 0);
if ($t9) { break 2; }
do {
$t10 = ($l7 < 1);
if ($t10) { break 1; }
F64::run(($l5 + 1160) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
$t11 = F21::run(($l9) ? (($l5 + 1160) & 0xFFFFFFFF) : $l1, 1053324, 12);
$t12 = $t11;
if ($t12) { break 1; }
do {
$t13 = ($l7 < 1);
if ($t13) { break 1; }
F64::run(($l5 + 1160) & 0xFFFFFFFF);
} while (false);
do {
$t14 = __loadI328U($l2);
$t15 = ($t14 !== 1);
if ($t15) { break 1; }
__storeI328($l0 + 40, 1);
__storeI328($l0, 1);
$t16 = __loadI32($l2 + 1);
$l1 = $t16;
__storeF64($l0 + 32, __fdiv(((float)($l1 >> (24 & 31))), (255.0)));
__storeF64($l0 + 8, __fdiv(((float)($l1 & 255)), (255.0)));
__storeF64($l0 + 24, __fdiv(((float)(($l1 >> (16 & 31)) & 255)), (255.0)));
__storeF64($l0 + 16, __fdiv(((float)(($l1 >> (8 & 31)) & 255)), (255.0)));
break 3;
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
$l9 = ($l0 + 8) & 0xFFFFFFFF;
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
$t17 = F66::run(($l5 + 1160) & 0xFFFFFFFF, 1240104);
$t18 = (($t17 & 1) === 0);
if ($t18) { break 1; }
F67::run($l5, ($l5 + 1160) & 0xFFFFFFFF, 1, $l8);
$t19 = __loadI64($l5 + 16);
$l7 = $t19;
$t20 = __loadI64($l5 + 8);
$l8 = $t20;
$t21 = __loadI32($l5 + 4);
$l2 = $t21;
$t22 = __loadI32($l5);
$l1 = $t22;
do {
$t23 = __loadI64($l5 + 1176);
$t24 = ($t23 < 1);
if ($t24) { break 1; }
F64::run(($l5 + 1160) & 0xFFFFFFFF);
} while (false);
__storeI32($l5 + 1140, $l2);
__storeI32($l5 + 1136, $l1);
__storeI64($l5 + 1152, $l7);
__storeI64($l5 + 1144, $l8);
do {
$l2 = (int)(($l7 < -6917529027641081856));
$l8 = ($l2) ? ((__shru64($l7, 56)) & 31) : $l8;
$t25 = __ltu64(1, (__add64($l8, -3)));
if ($t25) { break 1; }
do {
$t26 = __loadI328U((($l2) ? (($l5 + 1136) & 0xFFFFFFFF) : $l1));
$t27 = F2061::run($t26);
$l6 = $t27;
$t28 = (($l6 & 255) !== 1);
if ($t28) { break 1; }
do {
$l2 = (($l7 < -6917529027641081856)) ? (($l5 + 1136) & 0xFFFFFFFF) : $l1;
$t29 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$t30 = F2061::run($t29);
$l10 = $t30;
$t31 = (($l10 & 255) !== 1);
if ($t31) { break 1; }
do {
$t32 = __loadI328U((($l2 + 2) & 0xFFFFFFFF));
$t33 = F2061::run($t32);
$l11 = $t33;
$t34 = (($l11 & 255) !== 1);
if ($t34) { break 1; }
do {
do {
$t35 = ($l8 !== 4);
if ($t35) { break 1; }
$t36 = __loadI328U(((((($l7 < -6917529027641081856)) ? (($l5 + 1136) & 0xFFFFFFFF) : $l1) + 3) & 0xFFFFFFFF));
$l1 = $t36;
do {
$t37 = ($l7 < 1);
if ($t37) { break 1; }
F64::run(($l5 + 1136) & 0xFFFFFFFF);
} while (false);
$t38 = F2061::run($l1);
$l7 = $t38;
$t39 = (($l7 & 255) !== 1);
if ($t39) { break 8; }
$l1 = __mul32((((__shru64($l7, 8)) & 0xFFFFFFFF)), 17);
$t40 = (($l1 >> (8 & 31)) === 0);
if ($t40) { break 2; }
F45::run(470176938, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 255;
$t41 = ($l7 < 1);
if ($t41) { break 1; }
F64::run(($l5 + 1136) & 0xFFFFFFFF);
} while (false);
$l2 = __mul32((((__shru64($l6, 8)) & 0xFFFFFFFF)), 17);
$t42 = $l2 >> (8 & 31);
if ($t42) { break 7; }
$l4 = __mul32((((__shru64($l10, 8)) & 0xFFFFFFFF)), 17);
$t43 = $l4 >> (8 & 31);
if ($t43) { break 8; }
$l3 = __mul32((((__shru64($l11, 8)) & 0xFFFFFFFF)), 17);
$t44 = $l3 >> (8 & 31);
if ($t44) { break 9; }
__storeI328($l5 + 911, $l1);
__storeI328($l5 + 910, $l3);
__storeI328($l5 + 909, $l4);
__storeI328($l5 + 908, $l2);
F2130::run($l9, ($l5 + 908) & 0xFFFFFFFF);
__storeI328($l0, 1);
break 26;
} while (false);
do {
$t45 = ($l7 < 1);
if ($t45) { break 1; }
F64::run(($l5 + 1136) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 25;
} while (false);
do {
$t46 = ($l7 < 1);
if ($t46) { break 1; }
F64::run(($l5 + 1136) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 24;
} while (false);
do {
$t47 = ($l7 < 1);
if ($t47) { break 1; }
F64::run(($l5 + 1136) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 23;
} while (false);
do {
$l6 = __add64($l8, -6);
$t48 = __ltu64(2, $l6);
if ($t48) { break 1; }
do {
$t49 = ($l6 & 0xFFFFFFFF);
if ($t49 === 0) { break 1; } elseif ($t49 === 1) { break 2; } elseif ($t49 === 2) { break 1; } else { break 1; }
} while (false);
$t50 = F2133::run(($l5 + 1136) & 0xFFFFFFFF, 0);
$l6 = $t50;
$t51 = (($l6 & 255) === 1);
if ($t51) { break 20; }
do {
$t52 = ($l7 < 1);
if ($t52) { break 1; }
F64::run(($l5 + 1136) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 23;
} while (false);
$t53 = ($l7 >= 1);
if ($t53) { break 20; }
break 21;
} while (false);
do {
$t54 = F830::run(($l5 + 1160) & 0xFFFFFFFF, 1244048);
$t55 = (($t54 & 1) === 0);
if ($t55) { break 1; }
F1027::run(($l5 + 784) & 0xFFFFFFFF, ($l5 + 1160) & 0xFFFFFFFF, 1235704);
$t56 = __loadI64($l5 + 784);
$t57 = (((int)(($t56 === 0))) === 0);
if ($t57) { break 1; }
$t58 = __loadI64($l5 + 792);
$l8 = $t58;
F67::run(($l5 + 760) & 0xFFFFFFFF, ($l5 + 1160) & 0xFFFFFFFF, 0, $l8);
$t59 = __loadI64($l5 + 776);
$l7 = $t59;
__storeI64($l5 + 1128, $l7);
$t60 = __loadI64($l5 + 768);
__storeI64($l5 + 1120, $t60);
$t61 = __loadI64($l5 + 760);
__storeI64($l5 + 1112, $t61);
$t62 = F63::run(1230568, ($l5 + 1112) & 0xFFFFFFFF);
$l1 = $t62;
do {
$t63 = ($l7 < 1);
if ($t63) { break 1; }
F64::run(($l5 + 1112) & 0xFFFFFFFF);
} while (false);
$t64 = (__s32($l1) <= __s32(4294967295));
if ($t64) { break 1; }
$l7 = __add64($l8, 1);
$t65 = ($l7 === 0);
if ($t65) { break 6; }
$t66 = __loadI64($l5 + 1176);
$l8 = $t66;
$t67 = __loadI64($l5 + 1168);
$l8 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t67;
$l6 = __add64($l8, -1);
$t68 = __ltu64($l8, $l6);
if ($t68) { break 7; }
F67::run(($l5 + 736) & 0xFFFFFFFF, ($l5 + 1160) & 0xFFFFFFFF, $l7, $l6);
$t69 = __loadI64($l5 + 752);
__storeI64($l5 + 1104, $t69);
$t70 = __loadI64($l5 + 744);
__storeI64($l5 + 1096, $t70);
$t71 = __loadI64($l5 + 736);
__storeI64($l5 + 1088, $t71);
do {
$t72 = __loadI64($l5 + 1176);
$t73 = ($t72 < 1);
if ($t73) { break 1; }
F64::run(($l5 + 1160) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t74 = $l1;
if ($t74 === 0) { break 1; } elseif ($t74 === 1) { break 2; } else { break 3; }
} while (false);
do {
$t75 = ($l4 < 16);
if ($t75) { break 1; }
do {
$t76 = __loadI64($l5 + 1104);
$t77 = ($t76 < 1);
if ($t77) { break 1; }
F64::run(($l5 + 1088) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 25;
} while (false);
F998::run($l0, ($l5 + 1088) & 0xFFFFFFFF, $l2, $l3, ($l4 + 1) & 0xFFFFFFFF);
$t78 = __loadI64($l5 + 1104);
$t79 = ($t78 < 1);
if ($t79) { break 24; }
F64::run(($l5 + 1088) & 0xFFFFFFFF);
break 24;
} while (false);
do {
$t80 = ($l4 < 16);
if ($t80) { break 1; }
do {
$t81 = __loadI64($l5 + 1104);
$t82 = ($t81 < 1);
if ($t82) { break 1; }
F64::run(($l5 + 1088) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 24;
} while (false);
F970::run(($l5 + 872) & 0xFFFFFFFF, ($l5 + 1088) & 0xFFFFFFFF, 44);
do {
$t83 = __loadI64($l5 + 1104);
$t84 = ($t83 < 1);
if ($t84) { break 1; }
F64::run(($l5 + 1088) & 0xFFFFFFFF);
} while (false);
$t85 = __loadI64($l5 + 888);
$l7 = $t85;
$t86 = __loadI32($l5 + 872);
$l1 = $t86;
do {
$t87 = __loadI64($l5 + 880);
$l8 = $t87;
$t88 = ($l8 === 2);
if ($t88) { break 1; }
F347::run($l1, $l8, $l7);
__storeI328($l0, 0);
break 24;
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
F2132::run(($l5 + 1320) & 0xFFFFFFFF, $l1, $l2, $l3, $l4);
$t89 = __loadI328U($l5 + 1320);
$t90 = ($t89 === 1);
if ($t90) { break 19; }
F347::run($l1, 2, $l7);
__storeI328($l0, 0);
break 23;
} while (false);
F65::run(($l5 + 712) & 0xFFFFFFFF, ($l5 + 1088) & 0xFFFFFFFF);
$t91 = __loadI64($l5 + 728);
$l7 = $t91;
$t92 = __loadI64($l5 + 720);
$l8 = $t92;
$t93 = __loadI32($l5 + 716);
$l12 = $t93;
$t94 = __loadI32($l5 + 712);
$l3 = $t94;
do {
$t95 = __loadI64($l5 + 1104);
$t96 = ($t95 < 1);
if ($t96) { break 1; }
F64::run(($l5 + 1088) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 1000, $l7);
__storeI64($l5 + 992, $l8);
__storeI32($l5 + 988, $l12);
__storeI32($l5 + 984, $l3);
do {
$t97 = F66::run(($l5 + 984) & 0xFFFFFFFF, 1230520);
$t98 = (($t97 & 1) === 0);
if ($t98) { break 1; }
$l12 = (int)(($l7 < -6917529027641081856));
$t99 = __ltu64((($l12) ? ((__shru64($l7, 56)) & 31) : $l8), 5);
if ($t99) { break 1; }
$t100 = __loadI648U((($l12) ? ((($l5 + 984) & 0xFFFFFFFF) | 4) : (($l3 + 4) & 0xFFFFFFFF)));
$l7 = $t100;
$t101 = __ltu64(32, $l7);
if ($t101) { break 1; }
$t102 = (((((__shru64(4294981120, $l7)) & 0xFFFFFFFF)) & 1) === 0);
if ($t102) { break 1; }
__fill($__bloodpdfEngineM, ($l5 + 1320) & 0xFFFFFFFF, 0, 72);
$t103 = ($l4 > 15);
if ($t103) { break 17; }
F65::run(($l5 + 592) & 0xFFFFFFFF, ($l5 + 984) & 0xFFFFFFFF);
$t104 = __loadI64($l5 + 608);
$l7 = $t104;
__storeI64($l5 + 1576, $l7);
$t105 = __loadI64($l5 + 600);
$l8 = $t105;
__storeI64($l5 + 1568, $l8);
$t106 = __loadI32($l5 + 596);
__storeI32($l5 + 1564, $t106);
$t107 = __loadI32($l5 + 592);
$l3 = $t107;
__storeI32($l5 + 1560, $l3);
do {
do {
$t108 = F66::run(($l5 + 1560) & 0xFFFFFFFF, 1230520);
$t109 = (($t108 & 1) === 0);
if ($t109) { break 1; }
$l12 = (int)(($l7 < -6917529027641081856));
$l8 = ($l12) ? ((__shru64($l7, 56)) & 31) : $l8;
$t110 = __ltu64($l8, 5);
if ($t110) { break 1; }
$t111 = __loadI648U((($l12) ? ((($l5 + 1560) & 0xFFFFFFFF) | 4) : (($l3 + 4) & 0xFFFFFFFF)));
$l6 = $t111;
$t112 = __ltu64(32, $l6);
if ($t112) { break 1; }
$t113 = (((__shru64(4294981120, $l6)) & 0xFFFFFFFF)) & 1;
if ($t113) { break 2; }
} while (false);
$t114 = ($l7 < 1);
if ($t114) { break 18; }
F64::run(($l5 + 1560) & 0xFFFFFFFF);
break 18;
} while (false);
F67::run(($l5 + 568) & 0xFFFFFFFF, ($l5 + 1560) & 0xFFFFFFFF, 4, $l8);
$t115 = __loadI64($l5 + 584);
$l7 = $t115;
__storeI64($l5 + 1456, $l7);
$t116 = __loadI64($l5 + 576);
__storeI64($l5 + 1448, $t116);
$t117 = __loadI64($l5 + 568);
__storeI64($l5 + 1440, $t117);
do {
$t118 = __loadI64($l5 + 1576);
$t119 = ($t118 < 1);
if ($t119) { break 1; }
F64::run(($l5 + 1560) & 0xFFFFFFFF);
} while (false);
F65::run(($l5 + 544) & 0xFFFFFFFF, ($l5 + 1440) & 0xFFFFFFFF);
$t120 = __loadI64($l5 + 560);
$l8 = $t120;
__storeI64($l5 + 1552, $l8);
$t121 = __loadI64($l5 + 552);
__storeI64($l5 + 1544, $t121);
$t122 = __loadI64($l5 + 544);
__storeI64($l5 + 1536, $t122);
do {
$t123 = ($l7 < 1);
if ($t123) { break 1; }
F64::run(($l5 + 1440) & 0xFFFFFFFF);
} while (false);
F970::run(($l5 + 1512) & 0xFFFFFFFF, ($l5 + 1536) & 0xFFFFFFFF, 47);
do {
$t124 = ($l8 < 1);
if ($t124) { break 1; }
F64::run(($l5 + 1536) & 0xFFFFFFFF);
} while (false);
$t125 = __loadI32($l5 + 1512);
$l13 = $t125;
do {
$t126 = __loadI64($l5 + 1520);
$l10 = $t126;
$t127 = __ltu64(-3, (__add64($l10, -3)));
if ($t127) { break 1; }
$t128 = __loadI64($l5 + 1528);
F347::run($l13, $l10, $t128);
break 18;
} while (false);
F879::run(($l5 + 1416) & 0xFFFFFFFF, $l13);
$t129 = __loadI64($l5 + 1432);
$l11 = $t129;
$t130 = __loadI32($l5 + 1416);
$l14 = $t130;
do {
$t131 = __loadI64($l5 + 1424);
$l6 = $t131;
$t132 = __ltu64(3, $l6);
if ($t132) { break 1; }
F347::run($l14, $l6, $l11);
$t133 = __loadI64($l5 + 1528);
F347::run($l13, $l10, $t133);
break 18;
} while (false);
$l3 = 0;
$t134 = F2134::run($l14, $l2, 0, ($l4 + 1) & 0xFFFFFFFF);
$l7 = $t134;
$t135 = (($l7 & 255) === 1);
if ($t135) { break 15; }
F347::run($l14, $l6, $l11);
$t136 = __loadI64($l5 + 1528);
F347::run($l13, $l10, $t136);
break 16;
} while (false);
do {
$t137 = ($l1 < 6);
if ($t137) { break 1; }
do {
$t138 = F2135::run(($l5 + 984) & 0xFFFFFFFF);
$t139 = (($t138 & 1) === 0);
if ($t139) { break 1; }
do {
$t140 = __loadI64($l5 + 1000);
$t141 = ($t140 < 1);
if ($t141) { break 1; }
F64::run(($l5 + 984) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 24;
} while (false);
$t142 = ($l1 !== 11);
if ($t142) { break 1; }
F2136::run($l0, ($l5 + 984) & 0xFFFFFFFF);
$t143 = __loadI64($l5 + 1000);
$t144 = ($t143 < 1);
if ($t144) { break 23; }
F64::run(($l5 + 984) & 0xFFFFFFFF);
break 23;
} while (false);
F2137::run(($l5 + 848) & 0xFFFFFFFF, ($l5 + 984) & 0xFFFFFFFF);
do {
$t145 = __loadI64($l5 + 1000);
$t146 = ($t145 < 1);
if ($t146) { break 1; }
F64::run(($l5 + 984) & 0xFFFFFFFF);
} while (false);
$t147 = __loadI64($l5 + 864);
$l8 = $t147;
$t148 = __loadI32($l5 + 848);
$l2 = $t148;
$t149 = __loadI64($l5 + 856);
$l7 = $t149;
$t150 = __ltu64($l7, 3);
if ($t150) { break 8; }
$t151 = ((int)(($l1 > 5))) & ((int)(__ltu64(4, $l7)));
if ($t151) { break 8; }
do {
$t152 = ($l1 <= 6);
if ($t152) { break 1; }
$l15 = 1.0;
do {
$t153 = ($l7 !== 4);
if ($t153) { break 1; }
F2138::run(($l5 + 616) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF);
$t154 = __loadI64($l5 + 616);
$t155 = ($t154 !== 1);
if ($t155) { break 11; }
$t156 = __loadI64($l5 + 624);
$l15 = \unpack('e', \pack('q', $t156))[1];
} while (false);
F2139::run($l0, ($l1 + 4294967289) & 0xFFFFFFFF, $l2, ($l2 + 24) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF, $l15);
F347::run($l2, $l7, $l8);
break 23;
} while (false);
$l4 = 255;
do {
$t157 = __ltu64($l7, 4);
if ($t157) { break 1; }
F2138::run(($l5 + 696) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF);
$t158 = __loadI64($l5 + 696);
$t159 = ($t158 !== 1);
if ($t159) { break 11; }
$t160 = __loadI64($l5 + 704);
$t161 = F1636::run((\unpack('e', \pack('q', $t160))[1]) * (255.0));
$l4 = $t161;
} while (false);
do {
$t162 = ($l1 > 3);
if ($t162) { break 1; }
do {
$t163 = F2140::run($l2);
$l6 = $t163;
$t164 = (($l6 & 255) !== 1);
if ($t164) { break 1; }
do {
$t165 = F2140::run(($l2 + 24) & 0xFFFFFFFF);
$l10 = $t165;
$t166 = (($l10 & 255) === 1);
if ($t166) { break 1; }
F347::run($l2, $l7, $l8);
__storeI328($l0, 0);
break 25;
} while (false);
$t167 = F2140::run(($l2 + 48) & 0xFFFFFFFF);
$l11 = $t167;
F347::run($l2, $l7, $l8);
$t168 = (($l11 & 255) !== 1);
if ($t168) { break 15; }
__storeI328($l5 + 903, $l4);
__storeI328($l5 + 901, ((__shru64($l10, 8)) & 0xFFFFFFFF));
__storeI328($l5 + 900, ((__shru64($l6, 8)) & 0xFFFFFFFF));
__storeI648($l5 + 902, __shru64($l11, 8));
F2130::run($l9, ($l5 + 900) & 0xFFFFFFFF);
__storeI328($l0, 1);
break 24;
} while (false);
F347::run($l2, $l7, $l8);
__storeI328($l0, 0);
break 23;
} while (false);
F828::run(($l5 + 680) & 0xFFFFFFFF, $l2);
$t169 = __loadI64($l5 + 680);
$t170 = ($t169 === 1);
if ($t170) { break 12; }
F347::run($l2, $l7, $l8);
__storeI328($l0, 0);
break 22;
} while (false);
$t171 = __loadI32($l5 + 1160);
$t172 = __loadI64($l5 + 1176);
$l7 = $t172;
$l9 = (int)(($l7 < -6917529027641081856));
$l1 = ($l9) ? (($l5 + 1160) & 0xFFFFFFFF) : $t171;
do {
do {
do {
$t173 = __loadI64($l5 + 1168);
$l7 = ($l9) ? ((__shru64($l7, 56)) & 31) : $t173;
$t174 = ($l7 !== 11);
if ($t174) { break 1; }
$t175 = F21::run($l1, 1051181, 11);
$t176 = $t175;
if ($t176) { break 2; }
$l7 = 1;
break 3;
} while (false);
$t177 = !__ltu64((__add64($l7, -21)), -18);
if ($t177) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$t178 = __loadI328U($l1);
$t179 = ((((($t178 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t179) { break 1; }
$t180 = F830::run(($l5 + 1160) & 0xFFFFFFFF, 1244048);
$t181 = $t180 & 1;
if ($t181) { break 1; }
$l7 = 0;
__storeI64($l5 + 1336, 0);
__storeI64($l5 + 1328, 1471);
__storeI32($l5 + 1320, 1077010);
__storeI32($l5 + 1324, 0);
$t182 = F63::run(($l5 + 1320) & 0xFFFFFFFF, ($l5 + 1160) & 0xFFFFFFFF);
$l1 = $t182;
$t183 = (__s32($l1) < __s32(0));
if ($t183) { break 1; }
$t184 = ($l1 >= 148);
if ($t184) { break 11; }
$l1 = __mul32($l1, 3);
$t185 = __loadI648U((($l1 + 1230642) & 0xFFFFFFFF));
$t186 = __loadI648U((($l1 + 1230641) & 0xFFFFFFFF));
$t187 = __loadI648U((($l1 + 1230640) & 0xFFFFFFFF));
$l7 = (((($t185 << (16 & 63)) | ($t186 << (8 & 63))) | $t187) << (8 & 63)) | 1095216660481;
} while (false);
do {
$t188 = __loadI64($l5 + 1176);
$t189 = ($t188 < 1);
if ($t189) { break 1; }
F64::run(($l5 + 1160) & 0xFFFFFFFF);
} while (false);
do {
do {
$t190 = (($l7 & 255) === 1);
if ($t190) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l16 = __fdiv((__u64tof((__shru64($l7, 32)))), (255.0));
$l1 = ($l7 & 0xFFFFFFFF);
$l17 = __fdiv(((float)($l1 >> (24 & 31))), (255.0));
$l18 = __fdiv(((float)(($l1 >> (16 & 31)) & 255)), (255.0));
$l15 = __fdiv(((float)(($l1 >> (8 & 31)) & 255)), (255.0));
$l1 = 1;
} while (false);
__storeI328($l0 + 40, 1);
__storeF64($l0 + 32, $l16);
__storeF64($l0 + 24, $l17);
__storeF64($l0 + 16, $l18);
__storeF64($l0 + 8, $l15);
__storeI328($l0, $l1);
break 21;
} while (false);
__storeI328($l0, 0);
break 20;
} while (false);
F45::run(470176938, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(470176938, 90);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(470176938, 93);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(470176938, 180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(470176938, 183);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F347::run($l2, $l7, $l8);
__storeI328($l0, 0);
break 14;
} while (false);
F347::run($l2, 4, $l8);
__storeI328($l0, 0);
break 13;
} while (false);
F347::run($l2, $l7, $l8);
__storeI328($l0, 0);
break 12;
} while (false);
F48::run(559384866, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t191 = __loadF64($l5 + 688);
$l15 = $t191;
F831::run(($l5 + 960) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
do {
$t192 = __loadI328U($l5 + 960);
$t193 = ($t192 === 1);
if ($t193) { break 1; }
F347::run($l2, $l7, $l8);
__storeI328($l0, 0);
break 11;
} while (false);
$t194 = __loadF64($l5 + 968);
$l18 = $t194;
F831::run(($l5 + 936) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF);
F347::run($l2, $l7, $l8);
do {
$t195 = __loadI328U($l5 + 936);
$t196 = ($t195 === 1);
if ($t196) { break 1; }
__storeI328($l0, 0);
break 11;
} while (false);
$t197 = __loadF64($l5 + 944);
$l17 = __fdiv($t197, (100.0));
$l18 = __fdiv($l18, (100.0));
do {
do {
$t198 = ($l1 === 6);
if ($t198) { break 1; }
F1958::run(($l5 + 656) & 0xFFFFFFFF, $l15, $l18, $l17);
$t199 = __loadF64($l5 + 672);
$l15 = $t199;
$t200 = __loadF64($l5 + 664);
$l18 = $t200;
$t201 = __loadF64($l5 + 656);
$l17 = $t201;
break 2;
} while (false);
F1960::run(($l5 + 632) & 0xFFFFFFFF, $l15, $l18, $l17);
$t202 = __loadF64($l5 + 648);
$l15 = $t202;
$t203 = __loadF64($l5 + 640);
$l18 = $t203;
$t204 = __loadF64($l5 + 632);
$l17 = $t204;
} while (false);
$t205 = F1636::run($l17 * (255.0));
$l1 = $t205;
$t206 = F1636::run($l18 * (255.0));
$l2 = $t206;
__storeI328($l5 + 899, $l4);
$t207 = F1636::run($l15 * (255.0));
__storeI328($l5 + 898, $t207);
__storeI328($l5 + 897, $l2);
__storeI328($l5 + 896, $l1);
F2130::run($l9, ($l5 + 896) & 0xFFFFFFFF);
__storeI328($l0, 1);
break 10;
} while (false);
__storeI328($l0, 0);
break 9;
} while (false);
$l2 = ((__shru64($l7, 8)) & 0xFFFFFFFF);
__storeI64($l5 + 1504, 0);
__storeI64($l5 + 1496, 0);
__storeI64($l5 + 1488, 0);
$l4 = ($l14 + 24) & 0xFFFFFFFF;
$l7 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t208 = ($l6 === $l7);
if ($t208) { break 2; }
$t209 = __loadI64($l4 + 16);
$l8 = $t209;
__storeI64($l5 + 1408, $l8);
$t210 = __loadI64($l4 + 8);
__storeI64($l5 + 1400, $t210);
$t211 = __loadI64($l4);
__storeI64($l5 + 1392, $t211);
do {
do {
$t212 = ($l8 > 0);
if ($t212) { break 1; }
$t213 = ($l8 !== -5764607523034234880);
if ($t213) { break 2; }
} while (false);
F73::run(($l5 + 1392) & 0xFFFFFFFF);
} while (false);
$t214 = F74::run(($l5 + 1488) & 0xFFFFFFFF, 24, 545016983);
$l12 = $t214;
$t215 = __loadI64($l5 + 1408);
__storeI64($l12 + 16, $t215);
$t216 = __loadI64($l5 + 1400);
__storeI64($l12 + 8, $t216);
$t217 = __loadI64($l5 + 1392);
__storeI64($l12, $t217);
$l7 = __add64($l7, 1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F347::run($l14, $l6, $l11);
do {
do {
do {
$t218 = ($l10 === 2);
if ($t218) { break 1; }
$t219 = __loadI64($l5 + 1528);
F347::run($l13, $l10, $t219);
$l4 = 0;
break 2;
} while (false);
F65::run(($l5 + 520) & 0xFFFFFFFF, ($l13 + 24) & 0xFFFFFFFF);
$t220 = __loadI64($l5 + 536);
$l7 = $t220;
__storeI64($l5 + 1480, $l7);
$t221 = __loadI64($l5 + 528);
$l8 = $t221;
__storeI64($l5 + 1472, $l8);
$t222 = __loadI64($l5 + 520);
__storeI64($l5 + 1464, $t222);
$t223 = __loadI64($l5 + 1528);
F347::run($l13, 2, $t223);
$t224 = (((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $l8) === 0);
if ($t224) { break 2; }
$t225 = __loadI64($l5 + 1480);
__storeI64($l5 + 1207, $t225);
$t226 = __loadI64($l5 + 1472);
__storeI64($l5 + 1199, $t226);
$t227 = __loadI64($l5 + 1464);
__storeI64($l5 + 1191, $t227);
$l4 = 1;
} while (false);
$t228 = __loadI64($l5 + 1504);
__storeI64($l5 + 1276, $t228);
$t229 = __loadI64($l5 + 1496);
__storeI64($l5 + 1268, $t229);
$t230 = __loadI64($l5 + 1488);
__storeI64($l5 + 1260, $t230);
$t231 = __loadI64($l5 + 1184);
__storeI64($l5 + 1288, $t231);
$t232 = __loadI64($l5 + 1192);
__storeI64($l5 + 1296, $t232);
$t233 = __loadI64($l5 + 1200);
__storeI64($l5 + 1304, $t233);
$t234 = __loadI64($l5 + 1207);
__storeI64($l5 + 1311, $t234);
$l3 = 1;
break 4;
} while (false);
do {
$t235 = ($l7 < 1);
if ($t235) { break 1; }
F64::run(($l5 + 1464) & 0xFFFFFFFF);
} while (false);
$t236 = __loadI32($l5 + 1488);
$t237 = __loadI64($l5 + 1496);
$t238 = __loadI64($l5 + 1504);
F347::run($t236, $t237, $t238);
} while (false);
break 2;
} while (false);
$l3 = 0;
} while (false);
__storeI32($l5 + 1328, $l2);
__storeI328($l5 + 1320, $l3);
$t239 = __loadI64($l5 + 1256);
__storeI64($l5 + 1332, $t239);
$t240 = __loadI64($l5 + 1264);
__storeI64($l5 + 1340, $t240);
$t241 = __loadI64($l5 + 1272);
__storeI64($l5 + 1348, $t241);
$t242 = __loadI32($l5 + 1280);
__storeI32($l5 + 1356, $t242);
__storeI328($l5 + 1360, $l4);
$t243 = __loadI64($l5 + 1311);
__storeI64($l5 + 1384, $t243);
$t244 = __loadI64($l5 + 1304);
__storeI64($l5 + 1377, $t244);
$t245 = __loadI64($l5 + 1296);
__storeI64($l5 + 1369, $t245);
$t246 = __loadI64($l5 + 1288);
__storeI64($l5 + 1361, $t246);
__copy($__bloodpdfEngineM, ($l5 + 1184) & 0xFFFFFFFF, ($l5 + 1320) & 0xFFFFFFFF, 72);
F2141::run(($l5 + 1184) & 0xFFFFFFFF, ($l5 + 1320) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t247 = __loadI328U($l5 + 1184);
$t248 = ($t247 === 0);
if ($t248) { break 1; }
$l2 = ($l5 + 1360) & 0xFFFFFFFF;
$t249 = __loadI64($l2 + 8);
$l8 = $t249;
__storeI64($l2 + 8, 0);
$t250 = __loadI64($l2 + 16);
$l6 = $t250;
__storeI64($l2 + 16, 0);
$t251 = __loadI64($l2 + 24);
$l10 = $t251;
__storeI64($l2 + 24, 0);
$t252 = __loadI64($l2);
$l11 = $t252;
__storeI64($l2, 0);
$t253 = __loadI32($l5 + 1336);
$l2 = $t253;
__storeI64($l5 + 1336, 0);
$t254 = __loadI64($l5 + 1344);
$l7 = $t254;
__storeI64($l5 + 1344, 0);
$t255 = __loadI64($l5 + 1352);
$l19 = $t255;
__storeI64($l5 + 1352, 0);
__storeI64($l5 + 1288, $l11);
__storeI64($l5 + 1296, $l8);
__storeI64($l5 + 1304, $l6);
__storeI64($l5 + 1312, $l10);
$t256 = __loadI328U($l5 + 1331);
$l15 = __fdiv(((float)$t256), (255.0));
$t257 = __loadI328U($l5 + 1328);
$l16 = (float)$t257;
$l20 = __fdiv($l16, (255.0));
$t258 = F1618::run($l20);
$l21 = $t258;
$t259 = __loadI328U($l5 + 1329);
$l17 = (float)$t259;
$l22 = __fdiv($l17, (255.0));
$t260 = F1618::run($l22);
$l23 = $t260;
$t261 = __loadI328U($l5 + 1330);
$l18 = (float)$t261;
$l24 = __fdiv($l18, (255.0));
$t262 = F1618::run($l24);
$l25 = $t262;
do {
$l4 = (($l1 < 4)) ? 0 : ((($l1 < 6)) ? 1 : (($l1 + 4294967292) & 0xFFFFFFFF));
$l1 = $l4 & 255;
$t263 = ($l1 !== 7);
if ($t263) { break 1; }
do {
$t264 = ($l7 === 4);
if ($t264) { break 1; }
do {
$t265 = __loadI328U($l5 + 1288);
$t266 = ($t265 !== 1);
if ($t266) { break 1; }
F972::run(($l5 + 1288) & 0xFFFFFFFF);
} while (false);
F347::run($l2, $l7, $l19);
__storeI328($l0, 0);
break 11;
} while (false);
__storeI64($l5 + 1504, 0);
__storeI64($l5 + 1496, 78);
__storeI32($l5 + 1492, 0);
__storeI32($l5 + 1488, 1087013);
do {
$t267 = F63::run(($l5 + 1488) & 0xFFFFFFFF, $l2);
$l1 = $t267;
$t268 = (__s32($l1) > __s32(4294967295));
if ($t268) { break 1; }
do {
$t269 = __loadI328U($l5 + 1288);
$t270 = ($t269 !== 1);
if ($t270) { break 1; }
F972::run(($l5 + 1288) & 0xFFFFFFFF);
} while (false);
F347::run($l2, 4, $l19);
__storeI328($l0, 0);
break 11;
} while (false);
F1964::run(($l5 + 216) & 0xFFFFFFFF, $l21, $l23, $l25);
$l9 = 1049815;
$l4 = 1050092;
$l3 = 1050355;
$t271 = __loadF64($l5 + 232);
$l18 = $t271;
$t272 = __loadF64($l5 + 224);
$l17 = $t272;
$t273 = __loadF64($l5 + 216);
$l16 = $t273;
do {
do {
do {
do {
do {
do {
$t274 = $l1;
if ($t274 === 0) { break 14; } elseif ($t274 === 1) { break 1; } elseif ($t274 === 2) { break 2; } elseif ($t274 === 3) { break 3; } elseif ($t274 === 4) { break 4; } elseif ($t274 === 5) { break 5; } elseif ($t274 === 6) { break 15; } elseif ($t274 === 7) { break 15; } else { break 6; }
} while (false);
$l20 = $l21;
$l22 = $l23;
$l24 = $l25;
break 13;
} while (false);
$t275 = F1623::run((($l16 * (2.493496911941425)) + ($l17 * (-0.9313836179191239))) + ($l18 * (-0.40271078445071684)));
$l20 = $t275;
$t276 = F1623::run(($l18 * (0.023624685841943577)) + (($l17 * (1.7626640603183463)) + ($l16 * (-0.8294889695615747))));
$l22 = $t276;
$t277 = F1623::run(($l18 * (0.9568845240076872)) + (($l16 * (0.03584583024378447)) + ($l17 * (-0.07617238926804182))));
$l24 = $t277;
break 12;
} while (false);
$l23 = ($l16 * (0.013444280632031142)) + ($l17 * (-0.11836239223101838));
$l25 = $l18 * (1.0151749943912054);
$l21 = ($l18 * (0.04155505740717561)) + (($l17 * (1.8759675015077206)) + ($l16 * (-0.9692436362808798)));
$l18 = (($l16 * (2.0415879038107465)) + ($l17 * (-0.5650069742788596))) + ($l18 * (-0.34473135077832956));
$t278 = (((int)(($l18 < (0.0)))) === 0);
if ($t278) { break 9; }
$t279 = F1619::run(-$l18, 0.4547069271758437);
$l20 = -$t279;
break 10;
} while (false);
F1966::run(($l5 + 192) & 0xFFFFFFFF, $l16, $l17, $l18);
$t280 = __loadF64($l5 + 192);
$l17 = $t280;
$t281 = __loadF64($l5 + 200);
$l16 = $t281;
$t282 = __loadF64($l5 + 208);
$l18 = $t282;
$t283 = F2142::run((($l17 * (1.3457989731028281)) + ($l16 * (-0.25558010007997534))) + ($l18 * (-0.05110628506753401)));
$l20 = $t283;
$t284 = F2142::run(($l18 * (0.02053603239147973)) + (($l16 * (1.5082327413132781)) + ($l17 * (-0.5446224939028347))));
$l22 = $t284;
$t285 = F2142::run($l18 * (1.2119675456389454));
$l24 = $t285;
break 10;
} while (false);
$t286 = F2143::run((($l16 * (1.7166511879712674)) + ($l17 * (-0.35567078377639233))) + ($l18 * (-0.25336628137365974)));
$l20 = $t286;
$t287 = F2143::run(($l18 * (0.01576854581391113)) + (($l17 * (1.6164812366349395)) + ($l16 * (-0.6666843518324892))));
$l22 = $t287;
$t288 = F2143::run(($l18 * (0.9421031212354738)) + (($l16 * (0.017639857445310783)) + ($l17 * (-0.042770613257808524))));
$l24 = $t288;
break 9;
} while (false);
F1966::run(($l5 + 168) & 0xFFFFFFFF, $l16, $l17, $l18);
$t289 = __loadF64($l5 + 184);
$l18 = $t289;
$t290 = __loadF64($l5 + 176);
$l17 = $t290;
$t291 = __loadF64($l5 + 168);
$l16 = $t291;
break 9;
} while (false);
do {
do {
$t292 = ($l1 > 6);
if ($t292) { break 1; }
$t293 = ($l7 === 3);
if ($t293) { break 2; }
} while (false);
do {
$t294 = __loadI328U($l5 + 1288);
$t295 = ($t294 !== 1);
if ($t295) { break 1; }
F972::run(($l5 + 1288) & 0xFFFFFFFF);
} while (false);
F347::run($l2, $l7, $l19);
__storeI328($l0, 0);
break 10;
} while (false);
$l3 = 1054021;
$l13 = 1060046;
$l12 = 1056996;
do {
do {
do {
do {
$l1 = $l4 & 255;
$t296 = $l1;
if ($t296 === 0) { break 8; } elseif ($t296 === 1) { break 2; } elseif ($t296 === 2) { break 3; } elseif ($t296 === 3) { break 1; } elseif ($t296 === 4) { break 1; } else { break 4; }
} while (false);
F1620::run(($l5 + 496) & 0xFFFFFFFF, $l21, $l23, $l25);
$l3 = 1055805;
$t297 = __loadF64($l5 + 512);
$l18 = $t297;
$t298 = __loadF64($l5 + 504);
$l17 = $t298;
$t299 = __loadF64($l5 + 496);
$l16 = $t299;
do {
$t300 = ($l1 !== 3);
if ($t300) { break 1; }
$l12 = 1060230;
break 8;
} while (false);
$t301 = F855::run($l17, $l18);
$l21 = $t301;
$l13 = 1056709;
$l12 = 1060006;
$t302 = F1635::run($l18, $l17);
$t303 = F22::run(__fdiv(($t302 * (180.0)), (3.141592653589793)), 360.0);
$l18 = $t303;
$t304 = (((int)(($l18 < (0.0)))) === 0);
if ($t304) { break 6; }
$l18 = $l18 + (360.0);
$t305 = ($l18 != (360.0));
if ($t305) { break 6; }
$l18 = 0.0;
break 6;
} while (false);
F1956::run(($l5 + 448) & 0xFFFFFFFF, $l20, $l22, $l24);
$t306 = __loadF64($l5 + 464);
$l18 = $t306 * (100.0);
$t307 = __loadF64($l5 + 456);
$l17 = $t307 * (100.0);
$l3 = 1056709;
$l13 = 1055805;
$l12 = 1053216;
$t308 = __loadF64($l5 + 448);
$l16 = $t308;
break 6;
} while (false);
F1959::run(($l5 + 472) & 0xFFFFFFFF, $l20, $l22, $l24);
$t309 = __loadF64($l5 + 488);
$l18 = $t309 * (100.0);
$t310 = __loadF64($l5 + 480);
$l17 = $t310 * (100.0);
$l3 = 1056709;
$l12 = 1050481;
$t311 = __loadF64($l5 + 472);
$l16 = $t311;
break 5;
} while (false);
F1961::run(($l5 + 424) & 0xFFFFFFFF, $l21, $l23, $l25);
$l3 = 1055805;
$t312 = __loadF64($l5 + 440);
$l18 = $t312;
$t313 = __loadF64($l5 + 432);
$l21 = $t313;
$t314 = __loadF64($l5 + 424);
$l16 = $t314;
$t315 = ($l1 !== 5);
if ($t315) { break 2; }
$l12 = 1060230;
$l17 = $l21;
break 4;
} while (false);
__storeI328($l0, 0);
$t316 = __loadI328U($l5 + 1320);
$t317 = ($t316 !== 1);
if ($t317) { break 8; }
F2144::run(($l5 + 1320) & 0xFFFFFFFF);
break 8;
} while (false);
$t318 = F855::run($l21, $l18);
$l17 = $t318;
$l13 = 1056709;
$l12 = 1060006;
$t319 = F1635::run($l18, $l21);
$t320 = F22::run(__fdiv(($t319 * (180.0)), (3.141592653589793)), 360.0);
$l18 = $t320;
$t321 = (((int)(($l18 < (0.0)))) === 0);
if ($t321) { break 2; }
$l18 = $l18 + (360.0);
$t322 = ($l18 != (360.0));
if ($t322) { break 2; }
$l18 = 0.0;
break 2;
} while (false);
$l17 = $l21;
} while (false);
F75::run(($l5 + 408) & 0xFFFFFFFF, 0, 3, 0, 24, 297781247);
$t323 = __loadI64($l5 + 416);
$l7 = $t323;
$t324 = __loadI32($l5 + 408);
$l1 = $t324;
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 1);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l3);
__storeI64((($l1 + 88) & 0xFFFFFFFF), 0);
__storeI64((($l1 + 80) & 0xFFFFFFFF), 5);
__storeI32((($l1 + 76) & 0xFFFFFFFF), 0);
__storeI32((($l1 + 72) & 0xFFFFFFFF), 1060163);
__storeI64((($l1 + 64) & 0xFFFFFFFF), 0);
__storeI64((($l1 + 56) & 0xFFFFFFFF), 1);
__storeI32((($l1 + 52) & 0xFFFFFFFF), 0);
__storeI32((($l1 + 48) & 0xFFFFFFFF), $l13);
__storeI64((($l1 + 40) & 0xFFFFFFFF), 0);
__storeI64((($l1 + 32) & 0xFFFFFFFF), 1);
__storeI32((($l1 + 28) & 0xFFFFFFFF), 0);
__storeI32((($l1 + 24) & 0xFFFFFFFF), $l12);
F75::run(($l5 + 392) & 0xFFFFFFFF, 0, 3, 0, 8, 297781247);
$t325 = __loadI64($l5 + 392);
$l8 = $t325;
$l3 = ($l8 & 0xFFFFFFFF);
__storeF64($l3, $l16);
__storeF64((($l3 + 24) & 0xFFFFFFFF), $l15);
__storeF64((($l3 + 16) & 0xFFFFFFFF), $l18);
__storeF64((($l3 + 8) & 0xFFFFFFFF), $l17);
F2145::run(($l5 + 368) & 0xFFFFFFFF, $l2, $l1, $l3);
$t326 = __loadI64($l5 + 384);
__storeI64($l5 + 1272, $t326);
$t327 = __loadI64($l5 + 376);
__storeI64($l5 + 1264, $t327);
$t328 = __loadI64($l5 + 368);
__storeI64($l5 + 1256, $t328);
F2145::run(($l5 + 344) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, $l1, $l3);
$t329 = __loadI64($l5 + 360);
__storeI64($l5 + 1576, $t329);
$t330 = __loadI64($l5 + 352);
__storeI64($l5 + 1568, $t330);
$t331 = __loadI64($l5 + 344);
__storeI64($l5 + 1560, $t331);
F2145::run(($l5 + 320) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
$t332 = __loadI64($l5 + 336);
__storeI64($l5 + 1552, $t332);
$t333 = __loadI64($l5 + 328);
__storeI64($l5 + 1544, $t333);
$t334 = __loadI64($l5 + 320);
__storeI64($l5 + 1536, $t334);
F347::run($l2, 3, $l19);
F2146::run(($l5 + 304) & 0xFFFFFFFF, ($l5 + 1288) & 0xFFFFFFFF, $l15, $l1, $l3);
$t335 = __loadI64($l5 + 312);
$l10 = $t335;
$t336 = __loadI64($l5 + 304);
$l6 = $t336;
F85::run($l8 & 4294967295);
F347::run($l1, 4, $l7);
do {
$t337 = __loadI328U($l5 + 1288);
$t338 = ($t337 !== 1);
if ($t338) { break 1; }
F972::run(($l5 + 1288) & 0xFFFFFFFF);
} while (false);
do {
do {
$t339 = ($l6 !== 1);
if ($t339) { break 1; }
$l15 = \unpack('e', \pack('q', $l10))[1];
do {
$l1 = $l4 & 255;
$t340 = ($l1 <= 2);
if ($t340) { break 1; }
F2139::run($l0, ($l4 + 4294967293) & 0xFFFFFFFF, ($l5 + 1256) & 0xFFFFFFFF, ($l5 + 1560) & 0xFFFFFFFF, ($l5 + 1536) & 0xFFFFFFFF, $l15);
do {
$t341 = __loadI64($l5 + 1552);
$t342 = ($t341 < 1);
if ($t342) { break 1; }
F64::run(($l5 + 1536) & 0xFFFFFFFF);
} while (false);
do {
$t343 = __loadI64($l5 + 1576);
$t344 = ($t343 < 1);
if ($t344) { break 1; }
F64::run(($l5 + 1560) & 0xFFFFFFFF);
} while (false);
$t345 = __loadI64($l5 + 1272);
$t346 = ($t345 < 1);
if ($t346) { break 8; }
F64::run(($l5 + 1256) & 0xFFFFFFFF);
break 8;
} while (false);
$t347 = F1636::run($l15 * (255.0));
$l2 = $t347;
do {
$t348 = $l1;
if ($t348) { break 1; }
$t349 = F2140::run(($l5 + 1256) & 0xFFFFFFFF);
$l7 = $t349;
do {
$t350 = __loadI64($l5 + 1272);
$t351 = ($t350 < 1);
if ($t351) { break 1; }
F64::run(($l5 + 1256) & 0xFFFFFFFF);
} while (false);
do {
$t352 = (($l7 & 255) !== 1);
if ($t352) { break 1; }
$t353 = F2140::run(($l5 + 1560) & 0xFFFFFFFF);
$l8 = $t353;
do {
$t354 = __loadI64($l5 + 1576);
$t355 = ($t354 < 1);
if ($t355) { break 1; }
F64::run(($l5 + 1560) & 0xFFFFFFFF);
} while (false);
do {
$t356 = (($l8 & 255) !== 1);
if ($t356) { break 1; }
$t357 = F2140::run(($l5 + 1536) & 0xFFFFFFFF);
$l6 = $t357;
do {
$t358 = __loadI64($l5 + 1552);
$t359 = ($t358 < 1);
if ($t359) { break 1; }
F64::run(($l5 + 1536) & 0xFFFFFFFF);
} while (false);
do {
$t360 = (($l6 & 255) !== 1);
if ($t360) { break 1; }
__storeI328($l5 + 1515, $l2);
__storeI328($l5 + 1513, ((__shru64($l8, 8)) & 0xFFFFFFFF));
__storeI328($l5 + 1512, ((__shru64($l7, 8)) & 0xFFFFFFFF));
__storeI648($l5 + 1514, __shru64($l6, 8));
F2130::run($l9, ($l5 + 1512) & 0xFFFFFFFF);
__storeI328($l0, 1);
break 11;
} while (false);
__storeI328($l0, 0);
break 10;
} while (false);
do {
$t361 = __loadI64($l5 + 1552);
$t362 = ($t361 < 1);
if ($t362) { break 1; }
F64::run(($l5 + 1536) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 9;
} while (false);
do {
$t363 = __loadI64($l5 + 1552);
$t364 = ($t363 < 1);
if ($t364) { break 1; }
F64::run(($l5 + 1536) & 0xFFFFFFFF);
} while (false);
do {
$t365 = __loadI64($l5 + 1576);
$t366 = ($t365 < 1);
if ($t366) { break 1; }
F64::run(($l5 + 1560) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 8;
} while (false);
F828::run(($l5 + 288) & 0xFFFFFFFF, ($l5 + 1256) & 0xFFFFFFFF);
$t367 = __loadI64($l5 + 296);
$l8 = $t367;
$t368 = __loadI64($l5 + 288);
$l7 = $t368;
do {
$t369 = __loadI64($l5 + 1272);
$t370 = ($t369 < 1);
if ($t370) { break 1; }
F64::run(($l5 + 1256) & 0xFFFFFFFF);
} while (false);
do {
$t371 = ($l7 !== 1);
if ($t371) { break 1; }
F831::run(($l5 + 1512) & 0xFFFFFFFF, ($l5 + 1560) & 0xFFFFFFFF);
do {
$t372 = __loadI64($l5 + 1576);
$t373 = ($t372 < 1);
if ($t373) { break 1; }
F64::run(($l5 + 1560) & 0xFFFFFFFF);
} while (false);
do {
$t374 = __loadI328U($l5 + 1512);
$t375 = ($t374 !== 1);
if ($t375) { break 1; }
$t376 = __loadF64($l5 + 1520);
$l15 = $t376;
F831::run(($l5 + 1512) & 0xFFFFFFFF, ($l5 + 1536) & 0xFFFFFFFF);
do {
$t377 = __loadI64($l5 + 1552);
$t378 = ($t377 < 1);
if ($t378) { break 1; }
F64::run(($l5 + 1536) & 0xFFFFFFFF);
} while (false);
do {
$t379 = __loadI328U($l5 + 1512);
$t380 = ($t379 !== 1);
if ($t380) { break 1; }
$l18 = \unpack('e', \pack('q', $l8))[1];
$t381 = __loadF64($l5 + 1520);
$l17 = __fdiv($t381, (100.0));
$l15 = __fdiv($l15, (100.0));
do {
$t382 = (($l4 & 255) === 1);
if ($t382) { break 1; }
F1960::run(($l5 + 264) & 0xFFFFFFFF, $l18, $l15, $l17);
$t383 = __loadF64($l5 + 280);
$l15 = $t383;
$t384 = __loadF64($l5 + 272);
$l18 = $t384;
$t385 = __loadF64($l5 + 264);
$l17 = $t385;
break 6;
} while (false);
F1958::run(($l5 + 240) & 0xFFFFFFFF, $l18, $l15, $l17);
$t386 = __loadF64($l5 + 256);
$l15 = $t386;
$t387 = __loadF64($l5 + 248);
$l18 = $t387;
$t388 = __loadF64($l5 + 240);
$l17 = $t388;
break 5;
} while (false);
__storeI328($l0, 0);
break 9;
} while (false);
do {
$t389 = __loadI64($l5 + 1552);
$t390 = ($t389 < 1);
if ($t390) { break 1; }
F64::run(($l5 + 1536) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 8;
} while (false);
do {
$t391 = __loadI64($l5 + 1552);
$t392 = ($t391 < 1);
if ($t392) { break 1; }
F64::run(($l5 + 1536) & 0xFFFFFFFF);
} while (false);
do {
$t393 = __loadI64($l5 + 1576);
$t394 = ($t393 < 1);
if ($t394) { break 1; }
F64::run(($l5 + 1560) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 7;
} while (false);
do {
$t395 = __loadI64($l5 + 1552);
$t396 = ($t395 < 1);
if ($t396) { break 1; }
F64::run(($l5 + 1536) & 0xFFFFFFFF);
} while (false);
do {
$t397 = __loadI64($l5 + 1576);
$t398 = ($t397 < 1);
if ($t398) { break 1; }
F64::run(($l5 + 1560) & 0xFFFFFFFF);
} while (false);
do {
$t399 = __loadI64($l5 + 1272);
$t400 = ($t399 < 1);
if ($t400) { break 1; }
F64::run(($l5 + 1256) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 6;
} while (false);
$t401 = F1636::run($l17 * (255.0));
$l1 = $t401;
$t402 = F1636::run($l18 * (255.0));
$l4 = $t402;
__storeI328($l5 + 1515, $l2);
$t403 = F1636::run($l15 * (255.0));
__storeI328($l5 + 1514, $t403);
__storeI328($l5 + 1513, $l4);
__storeI328($l5 + 1512, $l1);
F2130::run($l9, ($l5 + 1512) & 0xFFFFFFFF);
__storeI328($l0, 1);
break 5;
} while (false);
$t404 = F1619::run($l18, 0.4547069271758437);
$l20 = $t404;
} while (false);
$l18 = $l25 + $l23;
do {
do {
$t405 = (((int)(($l21 < (0.0)))) === 0);
if ($t405) { break 1; }
$t406 = F1619::run(-$l21, 0.4547069271758437);
$l22 = -$t406;
break 2;
} while (false);
$t407 = F1619::run($l21, 0.4547069271758437);
$l22 = $t407;
} while (false);
do {
$t408 = (((int)(($l18 < (0.0)))) === 0);
if ($t408) { break 1; }
$t409 = F1619::run(-$l18, 0.4547069271758437);
$l24 = -$t409;
break 2;
} while (false);
$t410 = F1619::run($l18, 0.4547069271758437);
$l24 = $t410;
} while (false);
$l9 = 1060046;
$l4 = 1056996;
$l3 = 1054021;
$l18 = $l24;
$l17 = $l22;
$l16 = $l20;
} while (false);
F75::run(($l5 + 152) & 0xFFFFFFFF, 0, 3, 0, 24, 297781247);
$t411 = __loadI64($l5 + 160);
$l7 = $t411;
$t412 = __loadI32($l5 + 152);
$l1 = $t412;
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 1);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l3);
__storeI64((($l1 + 88) & 0xFFFFFFFF), 0);
__storeI64((($l1 + 80) & 0xFFFFFFFF), 5);
__storeI32((($l1 + 76) & 0xFFFFFFFF), 0);
__storeI32((($l1 + 72) & 0xFFFFFFFF), 1060163);
__storeI64((($l1 + 64) & 0xFFFFFFFF), 0);
__storeI64((($l1 + 56) & 0xFFFFFFFF), 1);
__storeI32((($l1 + 52) & 0xFFFFFFFF), 0);
__storeI32((($l1 + 48) & 0xFFFFFFFF), $l9);
__storeI64((($l1 + 40) & 0xFFFFFFFF), 0);
__storeI64((($l1 + 32) & 0xFFFFFFFF), 1);
__storeI32((($l1 + 28) & 0xFFFFFFFF), 0);
__storeI32((($l1 + 24) & 0xFFFFFFFF), $l4);
F75::run(($l5 + 136) & 0xFFFFFFFF, 0, 3, 0, 8, 297781247);
$t413 = __loadI64($l5 + 136);
$l8 = $t413;
$l9 = ($l8 & 0xFFFFFFFF);
__storeF64($l9, $l16);
__storeF64((($l9 + 24) & 0xFFFFFFFF), $l15);
__storeF64((($l9 + 16) & 0xFFFFFFFF), $l18);
__storeF64((($l9 + 8) & 0xFFFFFFFF), $l17);
F2145::run(($l5 + 112) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, $l1, $l9);
$t414 = __loadI64($l5 + 128);
$l6 = $t414;
__storeI64($l5 + 1272, $l6);
$t415 = __loadI64($l5 + 120);
__storeI64($l5 + 1264, $t415);
$t416 = __loadI64($l5 + 112);
__storeI64($l5 + 1256, $t416);
F2145::run(($l5 + 88) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF, $l1, $l9);
$t417 = __loadI64($l5 + 104);
$l10 = $t417;
__storeI64($l5 + 1576, $l10);
$t418 = __loadI64($l5 + 96);
__storeI64($l5 + 1568, $t418);
$t419 = __loadI64($l5 + 88);
__storeI64($l5 + 1560, $t419);
F2145::run(($l5 + 64) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF, $l1, $l9);
$t420 = __loadI64($l5 + 80);
$l11 = $t420;
__storeI64($l5 + 1552, $l11);
$t421 = __loadI64($l5 + 72);
__storeI64($l5 + 1544, $t421);
$t422 = __loadI64($l5 + 64);
__storeI64($l5 + 1536, $t422);
F2146::run(($l5 + 48) & 0xFFFFFFFF, ($l5 + 1288) & 0xFFFFFFFF, $l15, $l1, $l9);
$t423 = __loadI64($l5 + 56);
$l26 = $t423;
$t424 = __loadI64($l5 + 48);
$l27 = $t424;
F85::run($l8 & 4294967295);
F347::run($l1, 4, $l7);
do {
$t425 = __loadI328U($l5 + 1288);
$t426 = ($t425 !== 1);
if ($t426) { break 1; }
F972::run(($l5 + 1288) & 0xFFFFFFFF);
} while (false);
do {
$t427 = ($l27 !== 1);
if ($t427) { break 1; }
__storeI64($l5 + 1516, 0);
__storeI32($l5 + 1512, 1097374);
__storeI64($l5 + 1524, 0);
__storeI32($l5 + 1532, 0);
F193::run($l2, ($l5 + 1512) & 0xFFFFFFFF);
F347::run($l2, 4, $l19);
F188::run(($l5 + 1512) & 0xFFFFFFFF, 1093929, 1, 297781247);
F193::run(($l5 + 1256) & 0xFFFFFFFF, ($l5 + 1512) & 0xFFFFFFFF);
do {
$t428 = ($l6 < 1);
if ($t428) { break 1; }
F64::run(($l5 + 1256) & 0xFFFFFFFF);
} while (false);
F188::run(($l5 + 1512) & 0xFFFFFFFF, 1093929, 1, 297781247);
F193::run(($l5 + 1560) & 0xFFFFFFFF, ($l5 + 1512) & 0xFFFFFFFF);
do {
$t429 = ($l10 < 1);
if ($t429) { break 1; }
F64::run(($l5 + 1560) & 0xFFFFFFFF);
} while (false);
$l15 = \unpack('e', \pack('q', $l26))[1];
F188::run(($l5 + 1512) & 0xFFFFFFFF, 1093929, 1, 297781247);
F193::run(($l5 + 1536) & 0xFFFFFFFF, ($l5 + 1512) & 0xFFFFFFFF);
do {
$t430 = ($l11 < 1);
if ($t430) { break 1; }
F64::run(($l5 + 1536) & 0xFFFFFFFF);
} while (false);
F188::run(($l5 + 1512) & 0xFFFFFFFF, 1093918, 3, 297781247);
F2107::run(($l5 + 24) & 0xFFFFFFFF, $l15);
$t431 = __loadI64($l5 + 40);
$l7 = $t431;
__storeI64($l5 + 1480, $l7);
$t432 = __loadI64($l5 + 32);
__storeI64($l5 + 1472, $t432);
$t433 = __loadI64($l5 + 24);
__storeI64($l5 + 1464, $t433);
F193::run(($l5 + 1464) & 0xFFFFFFFF, ($l5 + 1512) & 0xFFFFFFFF);
do {
$t434 = ($l7 < 1);
if ($t434) { break 1; }
F64::run(($l5 + 1464) & 0xFFFFFFFF);
} while (false);
F2136::run($l0, ($l5 + 1512) & 0xFFFFFFFF);
$t435 = __loadI64($l5 + 1528);
$t436 = ($t435 < 1);
if ($t436) { break 2; }
F64::run(($l5 + 1512) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t437 = ($l11 < 1);
if ($t437) { break 1; }
F64::run(($l5 + 1536) & 0xFFFFFFFF);
} while (false);
do {
$t438 = ($l10 < 1);
if ($t438) { break 1; }
F64::run(($l5 + 1560) & 0xFFFFFFFF);
} while (false);
do {
$t439 = ($l6 < 1);
if ($t439) { break 1; }
F64::run(($l5 + 1256) & 0xFFFFFFFF);
} while (false);
F347::run($l2, 4, $l19);
__storeI328($l0, 0);
} while (false);
$t440 = __loadI64($l5 + 1000);
$t441 = ($t440 < 1);
if ($t441) { break 5; }
F64::run(($l5 + 984) & 0xFFFFFFFF);
break 5;
} while (false);
$l12 = ($l5 + 1328) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l5 + 1048) & 0xFFFFFFFF, $l12, 40);
F2132::run(($l5 + 1320) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l2, $l3, $l4);
F347::run($l1, 2, $l7);
do {
$t442 = __loadI328U($l5 + 1320);
$t443 = ($t442 !== 1);
if ($t443) { break 1; }
__copy($__bloodpdfEngineM, ($l5 + 1008) & 0xFFFFFFFF, $l12, 40);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l9, ($l3 & 1) ? (($l5 + 1008) & 0xFFFFFFFF) : (($l5 + 1048) & 0xFFFFFFFF), 40);
break 5;
} while (false);
__storeI328($l0, 0);
break 4;
} while (false);
do {
$t444 = F2133::run(($l5 + 1136) & 0xFFFFFFFF, 2);
$l10 = $t444;
$t445 = (($l10 & 255) === 1);
if ($t445) { break 1; }
do {
$t446 = ($l7 < 1);
if ($t446) { break 1; }
F64::run(($l5 + 1136) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 4;
} while (false);
do {
do {
do {
do {
do {
$t447 = F2133::run(($l5 + 1136) & 0xFFFFFFFF, 4);
$l11 = $t447;
$t448 = (($l11 & 255) !== 1);
if ($t448) { break 1; }
$t449 = ($l8 === 8);
if ($t449) { break 3; }
break 2;
} while (false);
do {
$t450 = ($l7 < 1);
if ($t450) { break 1; }
F64::run(($l5 + 1136) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 7;
} while (false);
$l1 = 255;
$t451 = ($l7 < 1);
if ($t451) { break 2; }
F64::run(($l5 + 1136) & 0xFFFFFFFF);
break 2;
} while (false);
$t452 = F2133::run(($l5 + 1136) & 0xFFFFFFFF, 6);
$l8 = $t452;
do {
$t453 = ($l7 < 1);
if ($t453) { break 1; }
F64::run(($l5 + 1136) & 0xFFFFFFFF);
} while (false);
$t454 = (($l8 & 255) !== 1);
if ($t454) { break 2; }
$l1 = ((__shru64($l8, 8)) & 0xFFFFFFFF);
} while (false);
__storeI328($l5 + 907, $l1);
__storeI328($l5 + 906, ((__shru64($l11, 8)) & 0xFFFFFFFF));
__storeI328($l5 + 905, ((__shru64($l10, 8)) & 0xFFFFFFFF));
__storeI328($l5 + 904, ((__shru64($l6, 8)) & 0xFFFFFFFF));
F2130::run($l9, ($l5 + 904) & 0xFFFFFFFF);
__storeI328($l0, 1);
break 4;
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
F64::run(($l5 + 1136) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 1584) & 0xFFFFFFFF;
}
}
