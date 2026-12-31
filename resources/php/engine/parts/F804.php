<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F804 {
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
$l2 = ($__bloodpdfEngineG0 - 1360) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F59::run(($l2 + 448) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 464);
$l3 = $t0;
__storeI64($l2 + 1088, $l3);
$t1 = __loadI64($l2 + 456);
__storeI64($l2 + 1080, $t1);
$t2 = __loadI64($l2 + 448);
__storeI64($l2 + 1072, $t2);
F800::run(($l2 + 424) & 0xFFFFFFFF, ($l2 + 1072) & 0xFFFFFFFF);
$t3 = __loadI64($l2 + 440);
$l4 = $t3;
$t4 = __loadI64($l2 + 432);
$l5 = $t4;
$t5 = __loadI32($l2 + 428);
$l6 = $t5;
$t6 = __loadI32($l2 + 424);
$l7 = $t6;
do {
$t7 = ($l3 < 1);
if ($t7) { break 1; }
F61::run(($l2 + 1072) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 1292, $l6);
__storeI32($l2 + 1288, $l7);
__storeI64($l2 + 1304, $l4);
__storeI64($l2 + 1296, $l5);
do {
do {
$l3 = (__shru64($l4, 56)) & 31;
$t8 = (((($l4 < -6917529027641081856)) ? $l3 : $l5) !== 0);
if ($t8) { break 1; }
do {
$t9 = ($l4 < 1);
if ($t9) { break 1; }
F61::run(($l2 + 1288) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 18);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 270005);
__storeI328($l0, 1);
break 2;
} while (false);
$t10 = __loadI64($l2 + 1304);
$l8 = $t10;
__storeI64($l2 + 1280, $l8);
$t11 = __loadI64($l2 + 1296);
__storeI64($l2 + 1272, $t11);
$t12 = __loadI64($l2 + 1288);
__storeI64($l2 + 1264, $t12);
do {
do {
$t13 = ($l8 > 0);
if ($t13) { break 1; }
$t14 = ($l8 !== -5764607523034234880);
if ($t14) { break 2; }
} while (false);
F179::run(($l2 + 1264) & 0xFFFFFFFF);
$t15 = __loadI64($l2 + 1304);
$l4 = $t15;
$l3 = (__shru64($l4, 56)) & 31;
$t16 = __loadI64($l2 + 1296);
$l5 = $t16;
} while (false);
do {
do {
$l6 = (int)(($l4 < -6917529027641081856));
$l3 = ($l6) ? $l3 : $l5;
$t17 = !__ltu64(2, $l3);
if ($t17) { break 1; }
__storeI64($l2 + 936, $l3);
__storeI32($l2 + 932, 0);
__storeI64($l2 + 944, (($l4 === 0)) ? 0 : -5764607523034234880);
$t18 = __loadI32($l2 + 1288);
__storeI32($l2 + 928, ($l6) ? (($l2 + 1288) & 0xFFFFFFFF) : $t18);
F308::run(($l2 + 400) & 0xFFFFFFFF, ($l2 + 928) & 0xFFFFFFFF, __add64($l3, -2), $l3, 1, 1305392637);
$t19 = __loadI64($l2 + 416);
$l3 = $t19;
__storeI64($l2 + 920, $l3);
$t20 = __loadI64($l2 + 408);
$l4 = $t20;
__storeI64($l2 + 912, $l4);
$t21 = __loadI32($l2 + 404);
__storeI32($l2 + 908, $t21);
$t22 = __loadI32($l2 + 400);
$l6 = $t22;
__storeI32($l2 + 904, $l6);
do {
$t23 = (((($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $l4) === 2);
if ($t23) { break 1; }
$t24 = __loadI64($l2 + 1304);
$l4 = $t24;
$t25 = __loadI64($l2 + 1296);
$l5 = $t25;
break 2;
} while (false);
$t26 = __loadI64($l2 + 1304);
$l4 = $t26;
$t27 = __loadI64($l2 + 1296);
$l5 = $t27;
$t28 = __loadI3216U(((($l3 < -6917529027641081856)) ? (($l2 + 904) & 0xFFFFFFFF) : $l6));
$t29 = ($t28 !== 28013);
if ($t29) { break 1; }
__storeI32($l2 + 884, 0);
__storeI64($l2 + 896, (($l4 === 0)) ? 0 : -5764607523034234880);
$t30 = __loadI32($l2 + 1288);
$l6 = (int)(($l4 < -6917529027641081856));
__storeI32($l2 + 880, ($l6) ? (($l2 + 1288) & 0xFFFFFFFF) : $t30);
$l4 = ($l6) ? ((__shru64($l4, 56)) & 31) : $l5;
__storeI64($l2 + 888, $l4);
F308::run(($l2 + 88) & 0xFFFFFFFF, ($l2 + 880) & 0xFFFFFFFF, 0, __add64($l4, -2), 1, 1305392637);
$t31 = __loadI64($l2 + 104);
__storeI64($l2 + 1064, $t31);
$t32 = __loadI64($l2 + 96);
__storeI64($l2 + 1056, $t32);
$t33 = __loadI64($l2 + 88);
__storeI64($l2 + 1048, $t33);
F59::run(($l2 + 64) & 0xFFFFFFFF, ($l2 + 1048) & 0xFFFFFFFF);
$t34 = __loadI64($l2 + 80);
$l5 = $t34;
__storeI64($l2 + 1256, $l5);
$t35 = __loadI64($l2 + 72);
__storeI64($l2 + 1248, $t35);
$t36 = __loadI64($l2 + 64);
__storeI64($l2 + 1240, $t36);
do {
$t37 = __loadI64($l2 + 1304);
$t38 = ($t37 < 1);
if ($t38) { break 1; }
F61::run(($l2 + 1288) & 0xFFFFFFFF);
} while (false);
$t39 = __loadI64($l2 + 1256);
$l4 = $t39;
__storeI64($l2 + 872, $l4);
$t40 = __loadI64($l2 + 1248);
__storeI64($l2 + 864, $t40);
$t41 = __loadI64($l2 + 1240);
__storeI64($l2 + 856, $t41);
do {
do {
$t42 = ($l4 > 0);
if ($t42) { break 1; }
$t43 = ($l4 !== -5764607523034234880);
if ($t43) { break 2; }
} while (false);
F179::run(($l2 + 856) & 0xFFFFFFFF);
} while (false);
do {
$t44 = ($l5 < 1);
if ($t44) { break 1; }
F61::run(($l2 + 1240) & 0xFFFFFFFF);
} while (false);
do {
$t45 = __loadI64($l2 + 1280);
$t46 = ($t45 < 1);
if ($t46) { break 1; }
F61::run(($l2 + 1264) & 0xFFFFFFFF);
} while (false);
$t47 = __loadI64($l2 + 872);
__storeI64($l2 + 1280, $t47);
$t48 = __loadI64($l2 + 864);
__storeI64($l2 + 1272, $t48);
$t49 = __loadI64($l2 + 856);
__storeI64($l2 + 1264, $t49);
$l9 = 2.834645669291339;
break 2;
} while (false);
do {
$l3 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5;
$t50 = !__ltu64(2, $l3);
if ($t50) { break 1; }
__storeI64($l2 + 840, $l3);
__storeI32($l2 + 836, 0);
__storeI64($l2 + 848, (($l4 === 0)) ? 0 : -5764607523034234880);
$t51 = __loadI32($l2 + 1288);
__storeI32($l2 + 832, (($l4 < -6917529027641081856)) ? (($l2 + 1288) & 0xFFFFFFFF) : $t51);
F308::run(($l2 + 376) & 0xFFFFFFFF, ($l2 + 832) & 0xFFFFFFFF, __add64($l3, -2), $l3, 1, 1305392637);
$t52 = __loadI64($l2 + 392);
$l4 = $t52;
__storeI64($l2 + 824, $l4);
$t53 = __loadI64($l2 + 384);
$l5 = $t53;
__storeI64($l2 + 816, $l5);
$t54 = __loadI32($l2 + 380);
__storeI32($l2 + 812, $t54);
$t55 = __loadI32($l2 + 376);
$l6 = $t55;
__storeI32($l2 + 808, $l6);
do {
$l7 = (int)(($l4 < -6917529027641081856));
$t56 = ((($l7) ? ((__shru64($l4, 56)) & 31) : $l5) === 2);
if ($t56) { break 1; }
$t57 = __loadI64($l2 + 1304);
$l4 = $t57;
$t58 = __loadI64($l2 + 1296);
$l5 = $t58;
break 2;
} while (false);
$t59 = __loadI64($l2 + 1304);
$l4 = $t59;
$t60 = __loadI64($l2 + 1296);
$l5 = $t60;
$t61 = __loadI3216U((($l7) ? (($l2 + 808) & 0xFFFFFFFF) : $l6));
$t62 = ($t61 !== 28003);
if ($t62) { break 1; }
__storeI32($l2 + 788, 0);
__storeI64($l2 + 800, (($l4 === 0)) ? 0 : -5764607523034234880);
$t63 = __loadI32($l2 + 1288);
$l6 = (int)(($l4 < -6917529027641081856));
__storeI32($l2 + 784, ($l6) ? (($l2 + 1288) & 0xFFFFFFFF) : $t63);
$l4 = ($l6) ? ((__shru64($l4, 56)) & 31) : $l5;
__storeI64($l2 + 792, $l4);
F308::run(($l2 + 136) & 0xFFFFFFFF, ($l2 + 784) & 0xFFFFFFFF, 0, __add64($l4, -2), 1, 1305392637);
$t64 = __loadI64($l2 + 152);
__storeI64($l2 + 1040, $t64);
$t65 = __loadI64($l2 + 144);
__storeI64($l2 + 1032, $t65);
$t66 = __loadI64($l2 + 136);
__storeI64($l2 + 1024, $t66);
F59::run(($l2 + 112) & 0xFFFFFFFF, ($l2 + 1024) & 0xFFFFFFFF);
$t67 = __loadI64($l2 + 128);
$l5 = $t67;
__storeI64($l2 + 1232, $l5);
$t68 = __loadI64($l2 + 120);
__storeI64($l2 + 1224, $t68);
$t69 = __loadI64($l2 + 112);
__storeI64($l2 + 1216, $t69);
do {
$t70 = __loadI64($l2 + 1304);
$t71 = ($t70 < 1);
if ($t71) { break 1; }
F61::run(($l2 + 1288) & 0xFFFFFFFF);
} while (false);
$t72 = __loadI64($l2 + 1232);
$l4 = $t72;
__storeI64($l2 + 776, $l4);
$t73 = __loadI64($l2 + 1224);
__storeI64($l2 + 768, $t73);
$t74 = __loadI64($l2 + 1216);
__storeI64($l2 + 760, $t74);
do {
do {
$t75 = ($l4 > 0);
if ($t75) { break 1; }
$t76 = ($l4 !== -5764607523034234880);
if ($t76) { break 2; }
} while (false);
F179::run(($l2 + 760) & 0xFFFFFFFF);
} while (false);
do {
$t77 = ($l5 < 1);
if ($t77) { break 1; }
F61::run(($l2 + 1216) & 0xFFFFFFFF);
} while (false);
do {
$t78 = __loadI64($l2 + 1280);
$t79 = ($t78 < 1);
if ($t79) { break 1; }
F61::run(($l2 + 1264) & 0xFFFFFFFF);
} while (false);
$t80 = __loadI64($l2 + 776);
__storeI64($l2 + 1280, $t80);
$t81 = __loadI64($l2 + 768);
__storeI64($l2 + 1272, $t81);
$t82 = __loadI64($l2 + 760);
__storeI64($l2 + 1264, $t82);
$l9 = 28.346456692913385;
break 2;
} while (false);
do {
$l6 = (int)(($l4 < -6917529027641081856));
$l3 = ($l6) ? ((__shru64($l4, 56)) & 31) : $l5;
$t83 = !__ltu64(2, $l3);
if ($t83) { break 1; }
__storeI64($l2 + 744, $l3);
__storeI32($l2 + 740, 0);
__storeI64($l2 + 752, (($l4 === 0)) ? 0 : -5764607523034234880);
$t84 = __loadI32($l2 + 1288);
__storeI32($l2 + 736, ($l6) ? (($l2 + 1288) & 0xFFFFFFFF) : $t84);
F308::run(($l2 + 352) & 0xFFFFFFFF, ($l2 + 736) & 0xFFFFFFFF, __add64($l3, -2), $l3, 1, 1305392637);
$t85 = __loadI64($l2 + 368);
$l3 = $t85;
__storeI64($l2 + 728, $l3);
$t86 = __loadI64($l2 + 360);
$l4 = $t86;
__storeI64($l2 + 720, $l4);
$t87 = __loadI32($l2 + 356);
__storeI32($l2 + 716, $t87);
$t88 = __loadI32($l2 + 352);
$l6 = $t88;
__storeI32($l2 + 712, $l6);
do {
$t89 = (((($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $l4) === 2);
if ($t89) { break 1; }
$t90 = __loadI64($l2 + 1304);
$l4 = $t90;
$t91 = __loadI64($l2 + 1296);
$l5 = $t91;
break 2;
} while (false);
$t92 = __loadI64($l2 + 1304);
$l4 = $t92;
$t93 = __loadI64($l2 + 1296);
$l5 = $t93;
$t94 = __loadI3216U(((($l3 < -6917529027641081856)) ? (($l2 + 712) & 0xFFFFFFFF) : $l6));
$t95 = ($t94 !== 28265);
if ($t95) { break 1; }
__storeI32($l2 + 692, 0);
__storeI64($l2 + 704, (($l4 === 0)) ? 0 : -5764607523034234880);
$t96 = __loadI32($l2 + 1288);
$l6 = (int)(($l4 < -6917529027641081856));
__storeI32($l2 + 688, ($l6) ? (($l2 + 1288) & 0xFFFFFFFF) : $t96);
$l4 = ($l6) ? ((__shru64($l4, 56)) & 31) : $l5;
__storeI64($l2 + 696, $l4);
F308::run(($l2 + 184) & 0xFFFFFFFF, ($l2 + 688) & 0xFFFFFFFF, 0, __add64($l4, -2), 1, 1305392637);
$t97 = __loadI64($l2 + 200);
__storeI64($l2 + 1016, $t97);
$t98 = __loadI64($l2 + 192);
__storeI64($l2 + 1008, $t98);
$t99 = __loadI64($l2 + 184);
__storeI64($l2 + 1000, $t99);
F59::run(($l2 + 160) & 0xFFFFFFFF, ($l2 + 1000) & 0xFFFFFFFF);
$t100 = __loadI64($l2 + 176);
$l5 = $t100;
__storeI64($l2 + 1208, $l5);
$t101 = __loadI64($l2 + 168);
__storeI64($l2 + 1200, $t101);
$t102 = __loadI64($l2 + 160);
__storeI64($l2 + 1192, $t102);
do {
$t103 = __loadI64($l2 + 1304);
$t104 = ($t103 < 1);
if ($t104) { break 1; }
F61::run(($l2 + 1288) & 0xFFFFFFFF);
} while (false);
$t105 = __loadI64($l2 + 1208);
$l4 = $t105;
__storeI64($l2 + 680, $l4);
$t106 = __loadI64($l2 + 1200);
__storeI64($l2 + 672, $t106);
$t107 = __loadI64($l2 + 1192);
__storeI64($l2 + 664, $t107);
do {
do {
$t108 = ($l4 > 0);
if ($t108) { break 1; }
$t109 = ($l4 !== -5764607523034234880);
if ($t109) { break 2; }
} while (false);
F179::run(($l2 + 664) & 0xFFFFFFFF);
} while (false);
do {
$t110 = ($l5 < 1);
if ($t110) { break 1; }
F61::run(($l2 + 1192) & 0xFFFFFFFF);
} while (false);
do {
$t111 = __loadI64($l2 + 1280);
$t112 = ($t111 < 1);
if ($t112) { break 1; }
F61::run(($l2 + 1264) & 0xFFFFFFFF);
} while (false);
$t113 = __loadI64($l2 + 680);
__storeI64($l2 + 1280, $t113);
$t114 = __loadI64($l2 + 672);
__storeI64($l2 + 1272, $t114);
$t115 = __loadI64($l2 + 664);
__storeI64($l2 + 1264, $t115);
$l9 = 72.0;
break 2;
} while (false);
do {
$l3 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5;
$t116 = !__ltu64(2, $l3);
if ($t116) { break 1; }
__storeI64($l2 + 648, $l3);
__storeI32($l2 + 644, 0);
__storeI64($l2 + 656, (($l4 === 0)) ? 0 : -5764607523034234880);
$t117 = __loadI32($l2 + 1288);
__storeI32($l2 + 640, (($l4 < -6917529027641081856)) ? (($l2 + 1288) & 0xFFFFFFFF) : $t117);
F308::run(($l2 + 328) & 0xFFFFFFFF, ($l2 + 640) & 0xFFFFFFFF, __add64($l3, -2), $l3, 1, 1305392637);
$t118 = __loadI32($l2 + 328);
$l6 = $t118;
__storeI32($l2 + 616, $l6);
do {
$t119 = __loadI64($l2 + 344);
$l4 = $t119;
$t120 = __loadI64($l2 + 336);
$l7 = (int)(($l4 < -6917529027641081856));
$t121 = ((($l7) ? ((__shru64($l4, 56)) & 31) : $t120) === 2);
if ($t121) { break 1; }
$t122 = __loadI64($l2 + 1304);
$l4 = $t122;
$t123 = __loadI64($l2 + 1296);
$l5 = $t123;
break 2;
} while (false);
$t124 = __loadI64($l2 + 1304);
$l4 = $t124;
$t125 = __loadI64($l2 + 1296);
$l5 = $t125;
$t126 = __loadI3216U((($l7) ? (($l2 + 616) & 0xFFFFFFFF) : $l6));
$t127 = ($t126 !== 29808);
if ($t127) { break 1; }
__storeI32($l2 + 596, 0);
__storeI64($l2 + 608, (($l4 === 0)) ? 0 : -5764607523034234880);
$t128 = __loadI32($l2 + 1288);
$l6 = (int)(($l4 < -6917529027641081856));
__storeI32($l2 + 592, ($l6) ? (($l2 + 1288) & 0xFFFFFFFF) : $t128);
$l4 = ($l6) ? ((__shru64($l4, 56)) & 31) : $l5;
__storeI64($l2 + 600, $l4);
F308::run(($l2 + 232) & 0xFFFFFFFF, ($l2 + 592) & 0xFFFFFFFF, 0, __add64($l4, -2), 1, 1305392637);
$t129 = __loadI64($l2 + 248);
__storeI64($l2 + 992, $t129);
$t130 = __loadI64($l2 + 240);
__storeI64($l2 + 984, $t130);
$t131 = __loadI64($l2 + 232);
__storeI64($l2 + 976, $t131);
F59::run(($l2 + 208) & 0xFFFFFFFF, ($l2 + 976) & 0xFFFFFFFF);
$t132 = __loadI64($l2 + 224);
$l5 = $t132;
__storeI64($l2 + 1184, $l5);
$t133 = __loadI64($l2 + 216);
__storeI64($l2 + 1176, $t133);
$t134 = __loadI64($l2 + 208);
__storeI64($l2 + 1168, $t134);
do {
$t135 = __loadI64($l2 + 1304);
$t136 = ($t135 < 1);
if ($t136) { break 1; }
F61::run(($l2 + 1288) & 0xFFFFFFFF);
} while (false);
$t137 = __loadI64($l2 + 1184);
$l4 = $t137;
__storeI64($l2 + 584, $l4);
$t138 = __loadI64($l2 + 1176);
__storeI64($l2 + 576, $t138);
$t139 = __loadI64($l2 + 1168);
__storeI64($l2 + 568, $t139);
do {
do {
$t140 = ($l4 > 0);
if ($t140) { break 1; }
$t141 = ($l4 !== -5764607523034234880);
if ($t141) { break 2; }
} while (false);
F179::run(($l2 + 568) & 0xFFFFFFFF);
} while (false);
do {
$t142 = ($l5 < 1);
if ($t142) { break 1; }
F61::run(($l2 + 1168) & 0xFFFFFFFF);
} while (false);
do {
$t143 = __loadI64($l2 + 1280);
$t144 = ($t143 < 1);
if ($t144) { break 1; }
F61::run(($l2 + 1264) & 0xFFFFFFFF);
} while (false);
$t145 = __loadI64($l2 + 584);
__storeI64($l2 + 1280, $t145);
$t146 = __loadI64($l2 + 576);
__storeI64($l2 + 1272, $t146);
$t147 = __loadI64($l2 + 568);
__storeI64($l2 + 1264, $t147);
$l9 = 1.0;
break 2;
} while (false);
do {
do {
$l6 = (int)(($l4 < -6917529027641081856));
$l5 = ($l6) ? ((__shru64($l4, 56)) & 31) : $l5;
$t148 = !__ltu64(2, $l5);
if ($t148) { break 1; }
__storeI64($l2 + 552, $l5);
__storeI32($l2 + 548, 0);
__storeI64($l2 + 560, (($l4 === 0)) ? 0 : -5764607523034234880);
$t149 = __loadI32($l2 + 1288);
__storeI32($l2 + 544, ($l6) ? (($l2 + 1288) & 0xFFFFFFFF) : $t149);
F308::run(($l2 + 304) & 0xFFFFFFFF, ($l2 + 544) & 0xFFFFFFFF, __add64($l5, -2), $l5, 1, 1305392637);
$t150 = __loadI32($l2 + 304);
$l6 = $t150;
__storeI32($l2 + 520, $l6);
$t151 = __loadI64($l2 + 320);
$l4 = $t151;
$t152 = __loadI64($l2 + 312);
$t153 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t152) !== 2);
if ($t153) { break 2; }
$t154 = __loadI3216U(((($l4 < -6917529027641081856)) ? (($l2 + 520) & 0xFFFFFFFF) : $l6));
$t155 = ($t154 !== 30832);
if ($t155) { break 2; }
__storeI32($l2 + 500, 0);
$t156 = __loadI64($l2 + 1304);
$l4 = $t156;
__storeI64($l2 + 512, (($l4 === 0)) ? 0 : -5764607523034234880);
$t157 = __loadI32($l2 + 1288);
$l6 = (int)(($l4 < -6917529027641081856));
__storeI32($l2 + 496, ($l6) ? (($l2 + 1288) & 0xFFFFFFFF) : $t157);
$t158 = __loadI64($l2 + 1296);
$l4 = ($l6) ? ((__shru64($l4, 56)) & 31) : $t158;
__storeI64($l2 + 504, $l4);
F308::run(($l2 + 280) & 0xFFFFFFFF, ($l2 + 496) & 0xFFFFFFFF, 0, __add64($l4, -2), 1, 1305392637);
$t159 = __loadI64($l2 + 296);
__storeI64($l2 + 968, $t159);
$t160 = __loadI64($l2 + 288);
__storeI64($l2 + 960, $t160);
$t161 = __loadI64($l2 + 280);
__storeI64($l2 + 952, $t161);
F59::run(($l2 + 256) & 0xFFFFFFFF, ($l2 + 952) & 0xFFFFFFFF);
$t162 = __loadI64($l2 + 272);
$l5 = $t162;
__storeI64($l2 + 1160, $l5);
$t163 = __loadI64($l2 + 264);
__storeI64($l2 + 1152, $t163);
$t164 = __loadI64($l2 + 256);
__storeI64($l2 + 1144, $t164);
do {
$t165 = __loadI64($l2 + 1304);
$t166 = ($t165 < 1);
if ($t166) { break 1; }
F61::run(($l2 + 1288) & 0xFFFFFFFF);
} while (false);
$t167 = __loadI64($l2 + 1160);
$l4 = $t167;
__storeI64($l2 + 488, $l4);
$t168 = __loadI64($l2 + 1152);
__storeI64($l2 + 480, $t168);
$t169 = __loadI64($l2 + 1144);
__storeI64($l2 + 472, $t169);
do {
do {
$t170 = ($l4 > 0);
if ($t170) { break 1; }
$t171 = ($l4 !== -5764607523034234880);
if ($t171) { break 2; }
} while (false);
F179::run(($l2 + 472) & 0xFFFFFFFF);
} while (false);
do {
$t172 = ($l5 < 1);
if ($t172) { break 1; }
F61::run(($l2 + 1144) & 0xFFFFFFFF);
} while (false);
do {
$t173 = __loadI64($l2 + 1280);
$t174 = ($t173 < 1);
if ($t174) { break 1; }
F61::run(($l2 + 1264) & 0xFFFFFFFF);
} while (false);
$t175 = __loadI64($l2 + 488);
__storeI64($l2 + 1280, $t175);
$t176 = __loadI64($l2 + 480);
__storeI64($l2 + 1272, $t176);
$t177 = __loadI64($l2 + 472);
__storeI64($l2 + 1264, $t177);
$l9 = 0.75;
break 3;
} while (false);
$l9 = 1.0;
$t178 = ($l4 < 1);
if ($t178) { break 2; }
F61::run(($l2 + 1288) & 0xFFFFFFFF);
break 2;
} while (false);
$l9 = 1.0;
$t179 = __loadI64($l2 + 1304);
$t180 = ($t179 < 1);
if ($t180) { break 1; }
F61::run(($l2 + 1288) & 0xFFFFFFFF);
} while (false);
$l6 = ($l0 + 8) & 0xFFFFFFFF;
F807::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 1264) & 0xFFFFFFFF);
do {
do {
do {
do {
$t181 = __loadI64($l2 + 48);
$t182 = ($t181 !== 0);
if ($t182) { break 1; }
$t183 = __loadI64($l2 + 56);
$l10 = \unpack('e', \pack('q', $t183))[1];
do {
$t184 = __loadI64($l2 + 1280);
$t185 = ($t184 < 1);
if ($t185) { break 1; }
F61::run(($l2 + 1264) & 0xFFFFFFFF);
} while (false);
do {
$l9 = $l9 * $l10;
$t186 = ($l9 < (0.0));
if ($t186) { break 1; }
$l10 = \abs($l9);
$t187 = ($l10 == (INF));
if ($t187) { break 1; }
$t188 = __ltu64((\unpack('q', \pack('e', $l10))[1]), 9218868437227405313);
if ($t188) { break 5; }
} while (false);
__storeI64($l2 + 1112, 0);
__storeI64($l2 + 1104, 22);
__storeI32($l2 + 1100, 0);
__storeI32($l2 + 1096, 302796);
F300::run($l1, ($l2 + 1096) & 0xFFFFFFFF);
$t189 = __loadI64($l2 + 1104);
$l4 = $t189;
$t190 = __loadI64($l2 + 1112);
$l5 = $t190;
$t191 = ($l5 < 1);
if ($t191) { break 2; }
$t192 = !__ltu64($l4, $l5);
if ($t192) { break 2; }
$t193 = __loadI32($l2 + 1096);
__storeI328((($t193 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), 39);
$l4 = __add64($l4, 1);
break 3;
} while (false);
do {
$t194 = __loadI64($l2 + 1280);
$t195 = ($t194 < 1);
if ($t195) { break 1; }
F61::run(($l2 + 1264) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1136, 0);
__storeI64($l2 + 1128, 22);
__storeI32($l2 + 1124, 0);
__storeI32($l2 + 1120, 302796);
F300::run($l1, ($l2 + 1120) & 0xFFFFFFFF);
$t196 = __loadI64($l2 + 1128);
$l4 = $t196;
do {
do {
$t197 = __loadI64($l2 + 1136);
$l5 = $t197;
$t198 = ($l5 < 1);
if ($t198) { break 1; }
$t199 = !__ltu64($l4, $l5);
if ($t199) { break 1; }
$t200 = __loadI32($l2 + 1120);
__storeI328((($t200 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), 39);
$l4 = __add64($l4, 1);
break 2;
} while (false);
__storeI64($l2 + 1352, $l5);
__storeI64($l2 + 1344, $l4);
$t201 = __loadI64($l2 + 1120);
__storeI64($l2 + 1336, $t201);
F301::run(($l2 + 24) & 0xFFFFFFFF, (($l2 + 1336) & 0xFFFFFFFF), 302830, 1, 1305392637);
$t202 = __loadI64($l2 + 40);
__storeI64($l2 + 1136, $t202);
$t203 = __loadI64($l2 + 24);
__storeI64($l2 + 1120, $t203);
$t204 = __loadI64($l2 + 32);
$l4 = $t204;
} while (false);
$t205 = __loadI64($l2 + 1120);
__storeI64($l6, $t205);
__storeI64($l6 + 8, $l4);
$t206 = __loadI64($l2 + 1136);
__storeI64($l6 + 16, $t206);
__storeI328($l0, 1);
__storeI64($l2 + 1128, $l4);
break 4;
} while (false);
__storeI64($l2 + 1328, $l5);
__storeI64($l2 + 1320, $l4);
$t207 = __loadI64($l2 + 1096);
__storeI64($l2 + 1312, $t207);
F301::run($l2, (($l2 + 1312) & 0xFFFFFFFF), 302830, 1, 1305392637);
$t208 = __loadI64($l2 + 16);
__storeI64($l2 + 1112, $t208);
$t209 = __loadI64($l2);
__storeI64($l2 + 1096, $t209);
$t210 = __loadI64($l2 + 8);
$l4 = $t210;
} while (false);
$t211 = __loadI64($l2 + 1096);
__storeI64($l6, $t211);
__storeI64($l6 + 8, $l4);
$t212 = __loadI64($l2 + 1112);
__storeI64($l6 + 16, $t212);
__storeI328($l0, 1);
__storeI64($l2 + 1104, $l4);
break 2;
} while (false);
__storeF64($l0 + 8, $l9);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 1360) & 0xFFFFFFFF;
}
}
