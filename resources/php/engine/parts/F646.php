<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F646 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 1264) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 400) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 416);
$l3 = $t0;
__storeI64($l2 + 1040, $l3);
$t1 = __loadI64($l2 + 408);
__storeI64($l2 + 1032, $t1);
$t2 = __loadI64($l2 + 400);
__storeI64($l2 + 1024, $t2);
F643::run(($l2 + 376) & 0xFFFFFFFF, ($l2 + 1024) & 0xFFFFFFFF);
$t3 = __loadI64($l2 + 392);
$l4 = $t3;
$t4 = __loadI64($l2 + 384);
$l5 = $t4;
$t5 = __loadI32($l2 + 380);
$l6 = $t5;
$t6 = __loadI32($l2 + 376);
$l7 = $t6;
do {
$t7 = ($l3 < 1);
if ($t7) { break 1; }
F64::run(($l2 + 1024) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 1244, $l6);
__storeI32($l2 + 1240, $l7);
__storeI64($l2 + 1256, $l4);
__storeI64($l2 + 1248, $l5);
do {
do {
$l8 = (__shru64($l4, 56)) & 31;
$t8 = (((($l4 < -6917529027641081856)) ? $l8 : $l5) !== 0);
if ($t8) { break 1; }
do {
$t9 = ($l4 < 1);
if ($t9) { break 1; }
F64::run(($l2 + 1240) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 18);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1057525);
__storeI328($l0, 1);
break 2;
} while (false);
$t10 = __loadI64($l2 + 1256);
$l3 = $t10;
__storeI64($l2 + 1232, $l3);
$t11 = __loadI64($l2 + 1248);
__storeI64($l2 + 1224, $t11);
$t12 = __loadI64($l2 + 1240);
__storeI64($l2 + 1216, $t12);
do {
do {
$t13 = ($l3 > 0);
if ($t13) { break 1; }
$t14 = ($l3 !== -5764607523034234880);
if ($t14) { break 2; }
} while (false);
F73::run(($l2 + 1216) & 0xFFFFFFFF);
$t15 = __loadI64($l2 + 1256);
$l4 = $t15;
$l8 = (__shru64($l4, 56)) & 31;
$t16 = __loadI64($l2 + 1248);
$l5 = $t16;
} while (false);
do {
do {
$l6 = (int)(($l4 < -6917529027641081856));
$l3 = ($l6) ? $l8 : $l5;
$t17 = !__ltu64(2, $l3);
if ($t17) { break 1; }
__storeI64($l2 + 888, $l3);
__storeI32($l2 + 884, 0);
__storeI64($l2 + 896, (($l4 === 0)) ? 0 : -5764607523034234880);
$t18 = __loadI32($l2 + 1240);
__storeI32($l2 + 880, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t18);
F524::run(($l2 + 352) & 0xFFFFFFFF, ($l2 + 880) & 0xFFFFFFFF, __add64($l3, -2), $l3, 1, 1305392637);
$t19 = __loadI64($l2 + 368);
$l3 = $t19;
__storeI64($l2 + 872, $l3);
$t20 = __loadI64($l2 + 360);
$l4 = $t20;
__storeI64($l2 + 864, $l4);
$t21 = __loadI32($l2 + 356);
__storeI32($l2 + 860, $t21);
$t22 = __loadI32($l2 + 352);
$l6 = $t22;
__storeI32($l2 + 856, $l6);
do {
$t23 = (((($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $l4) === 2);
if ($t23) { break 1; }
$t24 = __loadI64($l2 + 1256);
$l4 = $t24;
$t25 = __loadI64($l2 + 1248);
$l5 = $t25;
break 2;
} while (false);
$t26 = __loadI64($l2 + 1256);
$l4 = $t26;
$t27 = __loadI64($l2 + 1248);
$l5 = $t27;
$t28 = __loadI3216U(((($l3 < -6917529027641081856)) ? (($l2 + 856) & 0xFFFFFFFF) : $l6));
$t29 = ($t28 !== 28013);
if ($t29) { break 1; }
__storeI32($l2 + 836, 0);
__storeI64($l2 + 848, (($l4 === 0)) ? 0 : -5764607523034234880);
$t30 = __loadI32($l2 + 1240);
$l6 = (int)(($l4 < -6917529027641081856));
__storeI32($l2 + 832, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t30);
$l4 = ($l6) ? ((__shru64($l4, 56)) & 31) : $l5;
__storeI64($l2 + 840, $l4);
F524::run(($l2 + 40) & 0xFFFFFFFF, ($l2 + 832) & 0xFFFFFFFF, 0, __add64($l4, -2), 1, 1305392637);
$t31 = __loadI64($l2 + 56);
__storeI64($l2 + 1016, $t31);
$t32 = __loadI64($l2 + 48);
__storeI64($l2 + 1008, $t32);
$t33 = __loadI64($l2 + 40);
__storeI64($l2 + 1000, $t33);
F65::run(($l2 + 16) & 0xFFFFFFFF, ($l2 + 1000) & 0xFFFFFFFF);
$t34 = __loadI64($l2 + 32);
$l5 = $t34;
__storeI64($l2 + 1208, $l5);
$t35 = __loadI64($l2 + 24);
__storeI64($l2 + 1200, $t35);
$t36 = __loadI64($l2 + 16);
__storeI64($l2 + 1192, $t36);
do {
$t37 = __loadI64($l2 + 1256);
$t38 = ($t37 < 1);
if ($t38) { break 1; }
F64::run(($l2 + 1240) & 0xFFFFFFFF);
} while (false);
$t39 = __loadI64($l2 + 1208);
$l4 = $t39;
__storeI64($l2 + 824, $l4);
$t40 = __loadI64($l2 + 1200);
__storeI64($l2 + 816, $t40);
$t41 = __loadI64($l2 + 1192);
__storeI64($l2 + 808, $t41);
do {
do {
$t42 = ($l4 > 0);
if ($t42) { break 1; }
$t43 = ($l4 !== -5764607523034234880);
if ($t43) { break 2; }
} while (false);
F73::run(($l2 + 808) & 0xFFFFFFFF);
} while (false);
do {
$t44 = ($l5 < 1);
if ($t44) { break 1; }
F64::run(($l2 + 1192) & 0xFFFFFFFF);
} while (false);
do {
$t45 = __loadI64($l2 + 1232);
$t46 = ($t45 < 1);
if ($t46) { break 1; }
F64::run(($l2 + 1216) & 0xFFFFFFFF);
} while (false);
$t47 = __loadI64($l2 + 824);
__storeI64($l2 + 1232, $t47);
$t48 = __loadI64($l2 + 816);
__storeI64($l2 + 1224, $t48);
$t49 = __loadI64($l2 + 808);
__storeI64($l2 + 1216, $t49);
$l9 = 2.834645669291339;
break 2;
} while (false);
do {
$l3 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5;
$t50 = !__ltu64(2, $l3);
if ($t50) { break 1; }
__storeI64($l2 + 792, $l3);
__storeI32($l2 + 788, 0);
__storeI64($l2 + 800, (($l4 === 0)) ? 0 : -5764607523034234880);
$t51 = __loadI32($l2 + 1240);
__storeI32($l2 + 784, (($l4 < -6917529027641081856)) ? (($l2 + 1240) & 0xFFFFFFFF) : $t51);
F524::run(($l2 + 328) & 0xFFFFFFFF, ($l2 + 784) & 0xFFFFFFFF, __add64($l3, -2), $l3, 1, 1305392637);
$t52 = __loadI64($l2 + 344);
$l4 = $t52;
__storeI64($l2 + 776, $l4);
$t53 = __loadI64($l2 + 336);
$l5 = $t53;
__storeI64($l2 + 768, $l5);
$t54 = __loadI32($l2 + 332);
__storeI32($l2 + 764, $t54);
$t55 = __loadI32($l2 + 328);
$l6 = $t55;
__storeI32($l2 + 760, $l6);
do {
$l7 = (int)(($l4 < -6917529027641081856));
$t56 = ((($l7) ? ((__shru64($l4, 56)) & 31) : $l5) === 2);
if ($t56) { break 1; }
$t57 = __loadI64($l2 + 1256);
$l4 = $t57;
$t58 = __loadI64($l2 + 1248);
$l5 = $t58;
break 2;
} while (false);
$t59 = __loadI64($l2 + 1256);
$l4 = $t59;
$t60 = __loadI64($l2 + 1248);
$l5 = $t60;
$t61 = __loadI3216U((($l7) ? (($l2 + 760) & 0xFFFFFFFF) : $l6));
$t62 = ($t61 !== 28003);
if ($t62) { break 1; }
__storeI32($l2 + 740, 0);
__storeI64($l2 + 752, (($l4 === 0)) ? 0 : -5764607523034234880);
$t63 = __loadI32($l2 + 1240);
$l6 = (int)(($l4 < -6917529027641081856));
__storeI32($l2 + 736, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t63);
$l4 = ($l6) ? ((__shru64($l4, 56)) & 31) : $l5;
__storeI64($l2 + 744, $l4);
F524::run(($l2 + 88) & 0xFFFFFFFF, ($l2 + 736) & 0xFFFFFFFF, 0, __add64($l4, -2), 1, 1305392637);
$t64 = __loadI64($l2 + 104);
__storeI64($l2 + 992, $t64);
$t65 = __loadI64($l2 + 96);
__storeI64($l2 + 984, $t65);
$t66 = __loadI64($l2 + 88);
__storeI64($l2 + 976, $t66);
F65::run(($l2 + 64) & 0xFFFFFFFF, ($l2 + 976) & 0xFFFFFFFF);
$t67 = __loadI64($l2 + 80);
$l5 = $t67;
__storeI64($l2 + 1184, $l5);
$t68 = __loadI64($l2 + 72);
__storeI64($l2 + 1176, $t68);
$t69 = __loadI64($l2 + 64);
__storeI64($l2 + 1168, $t69);
do {
$t70 = __loadI64($l2 + 1256);
$t71 = ($t70 < 1);
if ($t71) { break 1; }
F64::run(($l2 + 1240) & 0xFFFFFFFF);
} while (false);
$t72 = __loadI64($l2 + 1184);
$l4 = $t72;
__storeI64($l2 + 728, $l4);
$t73 = __loadI64($l2 + 1176);
__storeI64($l2 + 720, $t73);
$t74 = __loadI64($l2 + 1168);
__storeI64($l2 + 712, $t74);
do {
do {
$t75 = ($l4 > 0);
if ($t75) { break 1; }
$t76 = ($l4 !== -5764607523034234880);
if ($t76) { break 2; }
} while (false);
F73::run(($l2 + 712) & 0xFFFFFFFF);
} while (false);
do {
$t77 = ($l5 < 1);
if ($t77) { break 1; }
F64::run(($l2 + 1168) & 0xFFFFFFFF);
} while (false);
do {
$t78 = __loadI64($l2 + 1232);
$t79 = ($t78 < 1);
if ($t79) { break 1; }
F64::run(($l2 + 1216) & 0xFFFFFFFF);
} while (false);
$t80 = __loadI64($l2 + 728);
__storeI64($l2 + 1232, $t80);
$t81 = __loadI64($l2 + 720);
__storeI64($l2 + 1224, $t81);
$t82 = __loadI64($l2 + 712);
__storeI64($l2 + 1216, $t82);
$l9 = 28.346456692913385;
break 2;
} while (false);
do {
$l6 = (int)(($l4 < -6917529027641081856));
$l3 = ($l6) ? ((__shru64($l4, 56)) & 31) : $l5;
$t83 = !__ltu64(2, $l3);
if ($t83) { break 1; }
__storeI64($l2 + 696, $l3);
__storeI32($l2 + 692, 0);
__storeI64($l2 + 704, (($l4 === 0)) ? 0 : -5764607523034234880);
$t84 = __loadI32($l2 + 1240);
__storeI32($l2 + 688, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t84);
F524::run(($l2 + 304) & 0xFFFFFFFF, ($l2 + 688) & 0xFFFFFFFF, __add64($l3, -2), $l3, 1, 1305392637);
$t85 = __loadI32($l2 + 304);
$l6 = $t85;
__storeI32($l2 + 664, $l6);
do {
$t86 = __loadI64($l2 + 320);
$l3 = $t86;
$t87 = __loadI64($l2 + 312);
$t88 = (((($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t87) === 2);
if ($t88) { break 1; }
$t89 = __loadI64($l2 + 1256);
$l4 = $t89;
$t90 = __loadI64($l2 + 1248);
$l5 = $t90;
break 2;
} while (false);
$t91 = __loadI64($l2 + 1256);
$l4 = $t91;
$t92 = __loadI64($l2 + 1248);
$l5 = $t92;
$t93 = __loadI3216U(((($l3 < -6917529027641081856)) ? (($l2 + 664) & 0xFFFFFFFF) : $l6));
$t94 = ($t93 !== 28265);
if ($t94) { break 1; }
__storeI32($l2 + 644, 0);
__storeI64($l2 + 656, (($l4 === 0)) ? 0 : -5764607523034234880);
$t95 = __loadI32($l2 + 1240);
$l6 = (int)(($l4 < -6917529027641081856));
__storeI32($l2 + 640, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t95);
$l4 = ($l6) ? ((__shru64($l4, 56)) & 31) : $l5;
__storeI64($l2 + 648, $l4);
F524::run(($l2 + 136) & 0xFFFFFFFF, ($l2 + 640) & 0xFFFFFFFF, 0, __add64($l4, -2), 1, 1305392637);
$t96 = __loadI64($l2 + 152);
__storeI64($l2 + 968, $t96);
$t97 = __loadI64($l2 + 144);
__storeI64($l2 + 960, $t97);
$t98 = __loadI64($l2 + 136);
__storeI64($l2 + 952, $t98);
F65::run(($l2 + 112) & 0xFFFFFFFF, ($l2 + 952) & 0xFFFFFFFF);
$t99 = __loadI64($l2 + 128);
$l5 = $t99;
__storeI64($l2 + 1160, $l5);
$t100 = __loadI64($l2 + 120);
__storeI64($l2 + 1152, $t100);
$t101 = __loadI64($l2 + 112);
__storeI64($l2 + 1144, $t101);
do {
$t102 = __loadI64($l2 + 1256);
$t103 = ($t102 < 1);
if ($t103) { break 1; }
F64::run(($l2 + 1240) & 0xFFFFFFFF);
} while (false);
$t104 = __loadI64($l2 + 1160);
$l4 = $t104;
__storeI64($l2 + 632, $l4);
$t105 = __loadI64($l2 + 1152);
__storeI64($l2 + 624, $t105);
$t106 = __loadI64($l2 + 1144);
__storeI64($l2 + 616, $t106);
do {
do {
$t107 = ($l4 > 0);
if ($t107) { break 1; }
$t108 = ($l4 !== -5764607523034234880);
if ($t108) { break 2; }
} while (false);
F73::run(($l2 + 616) & 0xFFFFFFFF);
} while (false);
do {
$t109 = ($l5 < 1);
if ($t109) { break 1; }
F64::run(($l2 + 1144) & 0xFFFFFFFF);
} while (false);
do {
$t110 = __loadI64($l2 + 1232);
$t111 = ($t110 < 1);
if ($t111) { break 1; }
F64::run(($l2 + 1216) & 0xFFFFFFFF);
} while (false);
$t112 = __loadI64($l2 + 632);
__storeI64($l2 + 1232, $t112);
$t113 = __loadI64($l2 + 624);
__storeI64($l2 + 1224, $t113);
$t114 = __loadI64($l2 + 616);
__storeI64($l2 + 1216, $t114);
$l9 = 72.0;
break 2;
} while (false);
do {
$l3 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5;
$t115 = !__ltu64(2, $l3);
if ($t115) { break 1; }
__storeI64($l2 + 600, $l3);
__storeI32($l2 + 596, 0);
__storeI64($l2 + 608, (($l4 === 0)) ? 0 : -5764607523034234880);
$t116 = __loadI32($l2 + 1240);
__storeI32($l2 + 592, (($l4 < -6917529027641081856)) ? (($l2 + 1240) & 0xFFFFFFFF) : $t116);
F524::run(($l2 + 280) & 0xFFFFFFFF, ($l2 + 592) & 0xFFFFFFFF, __add64($l3, -2), $l3, 1, 1305392637);
$t117 = __loadI32($l2 + 280);
$l6 = $t117;
__storeI32($l2 + 568, $l6);
do {
$t118 = __loadI64($l2 + 296);
$l4 = $t118;
$t119 = __loadI64($l2 + 288);
$l7 = (int)(($l4 < -6917529027641081856));
$t120 = ((($l7) ? ((__shru64($l4, 56)) & 31) : $t119) === 2);
if ($t120) { break 1; }
$t121 = __loadI64($l2 + 1256);
$l4 = $t121;
$t122 = __loadI64($l2 + 1248);
$l5 = $t122;
break 2;
} while (false);
$t123 = __loadI64($l2 + 1256);
$l4 = $t123;
$t124 = __loadI64($l2 + 1248);
$l5 = $t124;
$t125 = __loadI3216U((($l7) ? (($l2 + 568) & 0xFFFFFFFF) : $l6));
$t126 = ($t125 !== 29808);
if ($t126) { break 1; }
__storeI32($l2 + 548, 0);
__storeI64($l2 + 560, (($l4 === 0)) ? 0 : -5764607523034234880);
$t127 = __loadI32($l2 + 1240);
$l6 = (int)(($l4 < -6917529027641081856));
__storeI32($l2 + 544, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t127);
$l4 = ($l6) ? ((__shru64($l4, 56)) & 31) : $l5;
__storeI64($l2 + 552, $l4);
F524::run(($l2 + 184) & 0xFFFFFFFF, ($l2 + 544) & 0xFFFFFFFF, 0, __add64($l4, -2), 1, 1305392637);
$t128 = __loadI64($l2 + 200);
__storeI64($l2 + 944, $t128);
$t129 = __loadI64($l2 + 192);
__storeI64($l2 + 936, $t129);
$t130 = __loadI64($l2 + 184);
__storeI64($l2 + 928, $t130);
F65::run(($l2 + 160) & 0xFFFFFFFF, ($l2 + 928) & 0xFFFFFFFF);
$t131 = __loadI64($l2 + 176);
$l5 = $t131;
__storeI64($l2 + 1136, $l5);
$t132 = __loadI64($l2 + 168);
__storeI64($l2 + 1128, $t132);
$t133 = __loadI64($l2 + 160);
__storeI64($l2 + 1120, $t133);
do {
$t134 = __loadI64($l2 + 1256);
$t135 = ($t134 < 1);
if ($t135) { break 1; }
F64::run(($l2 + 1240) & 0xFFFFFFFF);
} while (false);
$t136 = __loadI64($l2 + 1136);
$l4 = $t136;
__storeI64($l2 + 536, $l4);
$t137 = __loadI64($l2 + 1128);
__storeI64($l2 + 528, $t137);
$t138 = __loadI64($l2 + 1120);
__storeI64($l2 + 520, $t138);
do {
do {
$t139 = ($l4 > 0);
if ($t139) { break 1; }
$t140 = ($l4 !== -5764607523034234880);
if ($t140) { break 2; }
} while (false);
F73::run(($l2 + 520) & 0xFFFFFFFF);
} while (false);
do {
$t141 = ($l5 < 1);
if ($t141) { break 1; }
F64::run(($l2 + 1120) & 0xFFFFFFFF);
} while (false);
do {
$t142 = __loadI64($l2 + 1232);
$t143 = ($t142 < 1);
if ($t143) { break 1; }
F64::run(($l2 + 1216) & 0xFFFFFFFF);
} while (false);
$t144 = __loadI64($l2 + 536);
__storeI64($l2 + 1232, $t144);
$t145 = __loadI64($l2 + 528);
__storeI64($l2 + 1224, $t145);
$t146 = __loadI64($l2 + 520);
__storeI64($l2 + 1216, $t146);
$l9 = 1.0;
break 2;
} while (false);
do {
do {
$l6 = (int)(($l4 < -6917529027641081856));
$l5 = ($l6) ? ((__shru64($l4, 56)) & 31) : $l5;
$t147 = !__ltu64(2, $l5);
if ($t147) { break 1; }
__storeI64($l2 + 504, $l5);
__storeI32($l2 + 500, 0);
__storeI64($l2 + 512, (($l4 === 0)) ? 0 : -5764607523034234880);
$t148 = __loadI32($l2 + 1240);
__storeI32($l2 + 496, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t148);
F524::run(($l2 + 256) & 0xFFFFFFFF, ($l2 + 496) & 0xFFFFFFFF, __add64($l5, -2), $l5, 1, 1305392637);
$t149 = __loadI32($l2 + 256);
$l6 = $t149;
__storeI32($l2 + 472, $l6);
$t150 = __loadI64($l2 + 272);
$l4 = $t150;
$t151 = __loadI64($l2 + 264);
$t152 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t151) !== 2);
if ($t152) { break 2; }
$t153 = __loadI3216U(((($l4 < -6917529027641081856)) ? (($l2 + 472) & 0xFFFFFFFF) : $l6));
$t154 = ($t153 !== 30832);
if ($t154) { break 2; }
__storeI32($l2 + 452, 0);
$t155 = __loadI64($l2 + 1256);
$l4 = $t155;
__storeI64($l2 + 464, (($l4 === 0)) ? 0 : -5764607523034234880);
$t156 = __loadI32($l2 + 1240);
$l6 = (int)(($l4 < -6917529027641081856));
__storeI32($l2 + 448, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t156);
$t157 = __loadI64($l2 + 1248);
$l4 = ($l6) ? ((__shru64($l4, 56)) & 31) : $t157;
__storeI64($l2 + 456, $l4);
F524::run(($l2 + 232) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, 0, __add64($l4, -2), 1, 1305392637);
$t158 = __loadI64($l2 + 248);
__storeI64($l2 + 920, $t158);
$t159 = __loadI64($l2 + 240);
__storeI64($l2 + 912, $t159);
$t160 = __loadI64($l2 + 232);
__storeI64($l2 + 904, $t160);
F65::run(($l2 + 208) & 0xFFFFFFFF, ($l2 + 904) & 0xFFFFFFFF);
$t161 = __loadI64($l2 + 224);
$l5 = $t161;
__storeI64($l2 + 1112, $l5);
$t162 = __loadI64($l2 + 216);
__storeI64($l2 + 1104, $t162);
$t163 = __loadI64($l2 + 208);
__storeI64($l2 + 1096, $t163);
do {
$t164 = __loadI64($l2 + 1256);
$t165 = ($t164 < 1);
if ($t165) { break 1; }
F64::run(($l2 + 1240) & 0xFFFFFFFF);
} while (false);
$t166 = __loadI64($l2 + 1112);
$l4 = $t166;
__storeI64($l2 + 440, $l4);
$t167 = __loadI64($l2 + 1104);
__storeI64($l2 + 432, $t167);
$t168 = __loadI64($l2 + 1096);
__storeI64($l2 + 424, $t168);
do {
do {
$t169 = ($l4 > 0);
if ($t169) { break 1; }
$t170 = ($l4 !== -5764607523034234880);
if ($t170) { break 2; }
} while (false);
F73::run(($l2 + 424) & 0xFFFFFFFF);
} while (false);
do {
$t171 = ($l5 < 1);
if ($t171) { break 1; }
F64::run(($l2 + 1096) & 0xFFFFFFFF);
} while (false);
do {
$t172 = __loadI64($l2 + 1232);
$t173 = ($t172 < 1);
if ($t173) { break 1; }
F64::run(($l2 + 1216) & 0xFFFFFFFF);
} while (false);
$t174 = __loadI64($l2 + 440);
__storeI64($l2 + 1232, $t174);
$t175 = __loadI64($l2 + 432);
__storeI64($l2 + 1224, $t175);
$t176 = __loadI64($l2 + 424);
__storeI64($l2 + 1216, $t176);
$l9 = 0.75;
break 3;
} while (false);
$l9 = 1.0;
$t177 = ($l4 < 1);
if ($t177) { break 2; }
F64::run(($l2 + 1240) & 0xFFFFFFFF);
break 2;
} while (false);
$l9 = 1.0;
$t178 = __loadI64($l2 + 1256);
$t179 = ($t178 < 1);
if ($t179) { break 1; }
F64::run(($l2 + 1240) & 0xFFFFFFFF);
} while (false);
$l6 = ($l0 + 8) & 0xFFFFFFFF;
F649::run($l2, ($l2 + 1216) & 0xFFFFFFFF);
do {
do {
$t180 = __loadI64($l2);
$t181 = ($t180 !== 0);
if ($t181) { break 1; }
$t182 = __loadI64($l2 + 8);
$l10 = \unpack('e', \pack('q', $t182))[1];
do {
$t183 = __loadI64($l2 + 1232);
$t184 = ($t183 < 1);
if ($t184) { break 1; }
F64::run(($l2 + 1216) & 0xFFFFFFFF);
} while (false);
do {
$l9 = $l9 * $l10;
$t185 = ($l9 < (0.0));
if ($t185) { break 1; }
$l10 = \abs($l9);
$t186 = __ltu64(9218868437227405312, (\unpack('q', \pack('e', $l10))[1]));
if ($t186) { break 1; }
$t187 = ($l10 != (INF));
if ($t187) { break 3; }
} while (false);
__storeI64($l2 + 1064, 0);
__storeI64($l2 + 1056, 22);
__storeI32($l2 + 1052, 0);
__storeI32($l2 + 1048, 1090028);
F193::run($l1, ($l2 + 1048) & 0xFFFFFFFF);
F188::run(($l2 + 1048) & 0xFFFFFFFF, 1090062, 1, 1305392637);
__storeI328($l0, 1);
$t188 = __loadI64($l2 + 1064);
__storeI64($l6 + 16, $t188);
$t189 = __loadI64($l2 + 1056);
__storeI64($l6 + 8, $t189);
$t190 = __loadI64($l2 + 1048);
__storeI64($l6, $t190);
break 3;
} while (false);
do {
$t191 = __loadI64($l2 + 1232);
$t192 = ($t191 < 1);
if ($t192) { break 1; }
F64::run(($l2 + 1216) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1088, 0);
__storeI64($l2 + 1080, 22);
__storeI32($l2 + 1076, 0);
__storeI32($l2 + 1072, 1090028);
F193::run($l1, ($l2 + 1072) & 0xFFFFFFFF);
F188::run(($l2 + 1072) & 0xFFFFFFFF, 1090062, 1, 1305392637);
__storeI328($l0, 1);
$t193 = __loadI64($l2 + 1088);
__storeI64($l6 + 16, $t193);
$t194 = __loadI64($l2 + 1080);
__storeI64($l6 + 8, $t194);
$t195 = __loadI64($l2 + 1072);
__storeI64($l6, $t195);
break 2;
} while (false);
__storeF64($l0 + 8, $l9);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 1264) & 0xFFFFFFFF;
}
}
