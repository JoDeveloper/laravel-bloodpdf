<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F652 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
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
$l24 = 0;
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
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l3 = ($__bloodpdfEngineG0 - 1680) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 936, 0);
__storeI64($l3 + 928, 0);
__storeI64($l3 + 920, 0);
$l4 = ($l3 + 748) & 0xFFFFFFFF;
$t0 = __loadI64($l1 + 8);
$l5 = $t0;
$l6 = ((($l3 + 200) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF;
$l7 = ($l3 + 528) & 0xFFFFFFFF;
$l8 = ((($l3 + 584) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF;
$l9 = 0;
$l10 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l10 === 14);
if ($t1) { break 2; }
$t2 = ($l5 === $l10);
if ($t2) { break 3; }
do {
$t3 = __loadI32($l1);
$t4 = __loadI328U((($t3 + $l9) & 0xFFFFFFFF));
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
do {
do {
$l11 = (((($l9 + 4294967295) & 0xFFFFFFFF) < 13)) ? $l9 : 0;
$l12 = $l11 & 255;
$t6 = ($l12 <= 12);
if ($t6) { break 1; }
$l13 = 1052497;
$l14 = 12;
break 2;
} while (false);
$t7 = __loadI32((($l12 << (2 & 31)) & 0xFFFFFFFF) + 1217976);
$l13 = $t7;
$t8 = __loadI64((($l12 << (3 & 31)) & 0xFFFFFFFF) + 1217872);
$l14 = $t8;
} while (false);
F653::run(($l3 + 584) & 0xFFFFFFFF, $l11);
__fill($__bloodpdfEngineM, $l8, 0, 72);
__storeI64($l4, 0);
__storeI64($l4 + 8, 0);
__storeI32($l4 + 16, 0);
__storeI328($l3 + 772, 0);
__storeI32($l3 + 768, $l9);
__storeI64($l3 + 640, 0);
__storeI64($l3 + 632, $l14);
__storeI32($l3 + 628, 0);
__storeI32($l3 + 624, $l13);
__storeI32($l3 + 744, 1097345);
__storeI64($l3 + 664, 0);
__storeI64($l3 + 656, $l14);
__storeI32($l3 + 652, 0);
__storeI32($l3 + 648, $l13);
$t9 = F68::run(($l3 + 920) & 0xFFFFFFFF, 192, 491623999);
__copy($__bloodpdfEngineM, $t9, ($l3 + 584) & 0xFFFFFFFF, 192);
} while (false);
$l10 = __add64($l10, 1);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l15 = ((($l3 + 392) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l16 = ((($l3 + 392) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF;
$l17 = ($l3 + 460) & 0xFFFFFFFF;
$l18 = ((($l3 + 392) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l19 = (($l3 + 776) & 0xFFFFFFFF) | 4;
$t10 = __loadI64($l1 + 32);
$l20 = $t10;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t11 = ($l10 === $l20);
if ($t11) { break 1; }
$l9 = ($l10 & 0xFFFFFFFF);
$l21 = __add64($l10, 1);
$l10 = $l21;
$t12 = __loadI32($l1 + 24);
$l22 = ($t12 + (__mul32($l9, 1624))) & 0xFFFFFFFF;
$t13 = __loadI328U($l22 + 1616);
$t14 = ($t13 !== 1);
if ($t14) { continue 6; }
do {
$t15 = __loadI64($l22 + 1168);
$l14 = $t15;
$t16 = !__ltu64((__add64($l14, -65536)), -65535);
if ($t16) { break 1; }
$l4 = 1050946;
$l13 = 0;
$l10 = 26;
$l14 = 0;
break 5;
} while (false);
$t17 = __loadI32($l22 + 1304);
$l12 = $t17;
$t18 = __loadI64($l22 + 1312);
$l23 = $t18;
$l24 = (int)(($l23 === 0));
$l4 = ($l24) ? 1298624 : $l12;
$t19 = __loadI32($l22 + 1160);
$l9 = (($l14 === 0)) ? 1298624 : $t19;
$l25 = ($l22 + 792) & 0xFFFFFFFF;
$t20 = __loadI32($l22 + 1184);
$l11 = $t20;
$t21 = __loadI64($l22 + 1192);
$l5 = $t21;
$l26 = 0;
__storeI64($l3 + 1368, 0);
__storeI64($l3 + 1376, 0);
__storeI64($l3 + 1384, 0);
$t22 = __loadI32($l22 + 64);
$l13 = $t22;
$t23 = __loadI64($l22 + 72);
$l27 = $t23;
$t24 = __loadI32($l22 + 40);
$l28 = $t24;
$t25 = __loadI64($l22 + 48);
$l29 = $t25;
$l30 = $l14 << (2 & 63);
F97::run(($l3 + 1344) & 0xFFFFFFFF, __add64($l30, 4));
$l31 = (($l29 === 0)) ? 1298624 : $l28;
$l32 = (($l27 === 0)) ? 1298624 : $l13;
$l10 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l9 + (((($l10 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l33 = ($l26 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l14 === $l10);
if ($t26) { break 2; }
F260::run(($l3 + 1344) & 0xFFFFFFFF, $l33);
do {
do {
$t27 = __loadI3216U($l13);
$l8 = $t27;
$t28 = ($l8 === 65535);
if ($t28) { break 1; }
$t29 = __loadI3216U($l22 + 772);
$t30 = ($l8 >= $t29);
if ($t30) { break 1; }
$l34 = $l8;
$t31 = F654::run($l22, $l34);
$l8 = $t31;
$t32 = F654::run($l22, __add64($l34, 1));
$l35 = $t32;
$t33 = ($l35 <= $l8);
if ($t33) { break 1; }
$t34 = __loadI6432U($l22 + 720);
$l34 = $t34;
$l36 = $l35;
$t35 = !__ltu64($l29, (__add64($l34, $l36)));
if ($t35) { break 2; }
} while (false);
$l10 = __add64($l10, 1);
$l13 = ($l13 + 2) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l37 = $l8;
$l38 = __add64($l34, $l37);
$l39 = __sub64($l36, $l37);
F214::run(($l3 + 1368) & 0xFFFFFFFF, ($l31 + (($l38 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l39);
do {
$t36 = __ltu64($l39, 10);
if ($t36) { break 1; }
$t37 = F264::run($l31, $l29, $l38);
$t38 = (__s32((__s16_32($t37 & 65535))) > __s32(4294967295));
if ($t38) { break 1; }
$l40 = __add64($l38, 2);
$l34 = 10;
$t39 = __loadI64($l3 + 1376);
$l41 = $t39;
$t40 = __loadI32($l3 + 1368);
$l8 = $t40;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l36 = __add64($l34, 4);
$t41 = __ltu64($l36, $l34);
if ($t41) { break 7; }
$t42 = __ltu64($l39, $l36);
if ($t42) { break 2; }
$t43 = F259::run($l31, $l29, __add64($l34, $l38));
$l13 = $t43;
$t44 = F259::run($l31, $l29, __add64($l40, $l34));
F548::run(($l3 + 184) & 0xFFFFFFFF, $l25, $t44 & 65535);
$l36 = __add64($l26, $l34);
$t45 = __ltu64($l36, $l26);
if ($t45) { break 6; }
$l37 = __add64($l36, 2);
$t46 = __ltu64($l37, $l36);
if ($t46) { break 5; }
$t47 = __loadI64($l3 + 184);
$l36 = $t47;
F655::run($l8, $l41, $l37, ((($l36 & 255) === 1)) ? (((__shru64($l36, 32)) & 0xFFFFFFFF)) : 0);
$l34 = __add64((($l13 & 1) ? 8 : 6), $l34);
do {
do {
$t48 = (($l13 & 8) === 0);
if ($t48) { break 1; }
$l36 = 2;
break 2;
} while (false);
do {
$t49 = (($l13 & 64) === 0);
if ($t49) { break 1; }
$l36 = 4;
break 2;
} while (false);
$l36 = (($l13 >> (4 & 31)) & 8);
} while (false);
$l34 = __add64($l34, $l36);
$t50 = $l13 & 32;
if ($t50) { continue 1; }
break;
}
} while (false);
$l10 = __add64($l10, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t51 = __loadI64($l3 + 1376);
$l26 = $t51;
$t52 = (($l26 & 3) === 0);
if ($t52) { continue 3; }
F99::run(($l3 + 1368) & 0xFFFFFFFF, 0);
continue 1;
}
} while (false);
break;
}
F260::run(($l3 + 1344) & 0xFFFFFFFF, $l33);
do {
$t53 = ($l26 !== 0);
if ($t53) { break 1; }
F656::run(($l3 + 1368) & 0xFFFFFFFF, 0);
} while (false);
F97::run(($l3 + 1320) & 0xFFFFFFFF, $l30);
$t54 = __loadI6416U($l22 + 768);
$l36 = $t54;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t55 = ($l14 === $l10);
if ($t55) { break 2; }
$t56 = __loadI3216U($l9);
$l13 = $t56;
do {
do {
$t57 = !__ltu64($l10, $l5);
if ($t57) { break 1; }
$t58 = __loadI6416U($l11);
$l34 = $t58;
$t59 = ($l34 === 65535);
if ($t59) { break 1; }
$l33 = ((__divu64((__add64((__mul64($l34, $l36)), 500)), 1000)) & 0xFFFFFFFF);
break 2;
} while (false);
$t60 = F278::run($l22, $l13);
$l33 = $t60;
} while (false);
$l8 = 0;
do {
$l35 = $l13 & 65535;
$t61 = ($l35 === 65535);
if ($t61) { break 1; }
$t62 = __loadI3216U($l22 + 772);
$t63 = ($l35 >= $t62);
if ($t63) { break 1; }
$l34 = $l13 & 65535;
$t64 = __loadI6432U($l22 + 704);
$l26 = $t64;
do {
do {
$t65 = __loadI3216U($l22 + 774);
$l13 = $t65;
$t66 = ($l35 >= ($l13 & 65535));
if ($t66) { break 1; }
$l34 = __add64(($l34 << (2 & 63)), $l26);
$t67 = __ltu64($l29, (__add64($l34, 4)));
if ($t67) { break 3; }
$l34 = __add64($l34, 2);
break 2;
} while (false);
$l30 = $l13 & 65535;
$l34 = __add64((__add64(((__sub64($l34, $l30)) << (1 & 63)), ($l30 << (2 & 63)))), $l26);
$t68 = __ltu64($l29, (__add64($l34, 2)));
if ($t68) { break 2; }
} while (false);
$t69 = F264::run($l28, $l29, $l34);
$l8 = $t69;
} while (false);
F261::run(($l3 + 1320) & 0xFFFFFFFF, $l33);
F261::run(($l3 + 1320) & 0xFFFFFFFF, $l8);
$l10 = __add64($l10, 1);
$l9 = ($l9 + 2) & 0xFFFFFFFF;
$l11 = ($l11 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F263::run(($l3 + 1576) & 0xFFFFFFFF, $l32, $l27, 1751474532);
do {
do {
do {
$t70 = __loadI328U($l3 + 1576);
$t71 = $t70;
if ($t71) { break 1; }
$t72 = __loadI32($l3 + 1592);
$l9 = $t72;
F97::run(($l3 + 1296) & 0xFFFFFFFF, 54);
$t73 = __ltu64($l29, (__add64($l9, 54)));
if ($t73) { break 3; }
F214::run(($l3 + 1296) & 0xFFFFFFFF, ($l28 + $l9) & 0xFFFFFFFF, 54);
$t74 = __loadI32($l3 + 1296);
$l9 = $t74;
$t75 = __loadI64($l3 + 1304);
$l10 = $t75;
F657::run($l9, $l10, 8, 0);
F655::run($l9, $l10, 50, 1);
F655::run($l9, $l10, 52, 0);
F263::run(($l3 + 1576) & 0xFFFFFFFF, $l32, $l27, 1751672161);
$t76 = __loadI328U($l3 + 1576);
$t77 = ($t76 === 0);
if ($t77) { break 2; }
$t78 = __loadI64($l3 + 1600);
$l14 = $t78;
$t79 = __loadI64($l3 + 1592);
$l10 = $t79;
$t80 = __loadI32($l3 + 1588);
$l13 = $t80;
$t81 = __loadI32($l3 + 1584);
$l4 = $t81;
do {
$t82 = __loadI64($l3 + 1312);
$t83 = ($t82 === 0);
if ($t83) { break 1; }
F85::run($l9);
} while (false);
do {
$t84 = __loadI64($l3 + 1336);
$t85 = ($t84 === 0);
if ($t85) { break 1; }
$t86 = __loadI6432U($l3 + 1320);
F85::run($t86);
} while (false);
do {
$t87 = __loadI64($l3 + 1360);
$t88 = ($t87 === 0);
if ($t88) { break 1; }
$t89 = __loadI6432U($l3 + 1344);
F85::run($t89);
} while (false);
$t90 = __loadI64($l3 + 1384);
$t91 = (((int)(($t90 === 0))) === 0);
if ($t91) { break 9; }
break 10;
} while (false);
$t92 = __loadI64($l3 + 1600);
$l14 = $t92;
$t93 = __loadI64($l3 + 1592);
$l10 = $t93;
$t94 = __loadI32($l3 + 1588);
$l13 = $t94;
$t95 = __loadI32($l3 + 1584);
$l4 = $t95;
do {
$t96 = __loadI64($l3 + 1336);
$t97 = ($t96 === 0);
if ($t97) { break 1; }
$t98 = __loadI6432U($l3 + 1320);
F85::run($t98);
} while (false);
do {
$t99 = __loadI64($l3 + 1360);
$t100 = ($t99 === 0);
if ($t100) { break 1; }
$t101 = __loadI6432U($l3 + 1344);
F85::run($t101);
} while (false);
$t102 = __loadI64($l3 + 1384);
$t103 = ($t102 === 0);
if ($t103) { break 9; }
break 8;
} while (false);
$t104 = __loadI32($l3 + 1592);
$l13 = $t104;
F97::run(($l3 + 1272) & 0xFFFFFFFF, 36);
do {
$t105 = __ltu64($l29, (__add64($l13, 36)));
if ($t105) { break 1; }
F214::run(($l3 + 1272) & 0xFFFFFFFF, ($l28 + $l13) & 0xFFFFFFFF, 36);
$t106 = __loadI32($l3 + 1272);
$l11 = $t106;
$t107 = __loadI64($l3 + 1280);
$l13 = ($l14 & 0xFFFFFFFF);
F655::run($l11, $t107, 34, $l13);
F263::run(($l3 + 1576) & 0xFFFFFFFF, $l32, $l27, 1835104368);
$t108 = __loadI328U($l3 + 1576);
$t109 = $t108;
if ($t109) { break 7; }
$t110 = __loadI32($l3 + 1592);
$l9 = $t110;
$t111 = __loadI6432U($l3 + 1596);
$l10 = $t111;
F97::run(($l3 + 1248) & 0xFFFFFFFF, $l10);
do {
$t112 = __ltu64($l29, (__add64($l10, $l9)));
if ($t112) { break 1; }
F214::run(($l3 + 1248) & 0xFFFFFFFF, ($l28 + $l9) & 0xFFFFFFFF, $l10);
$t113 = __loadI32($l3 + 1248);
$t114 = __loadI64($l3 + 1256);
F655::run($t113, $t114, 4, $l13);
$t115 = __loadI64($l3 + 1312);
__storeI64($l3 + 1152, $t115);
$t116 = __loadI64($l3 + 1304);
__storeI64($l3 + 1144, $t116);
$t117 = __loadI64($l3 + 1296);
__storeI64($l3 + 1136, $t117);
$t118 = __loadI64($l3 + 1272);
__storeI64($l3 + 1112, $t118);
$t119 = __loadI64($l3 + 1280);
__storeI64($l3 + 1120, $t119);
$t120 = __loadI64($l3 + 1288);
__storeI64($l3 + 1128, $t120);
$t121 = __loadI64($l3 + 1248);
__storeI64($l3 + 1088, $t121);
$t122 = __loadI64($l3 + 1256);
__storeI64($l3 + 1096, $t122);
$t123 = __loadI64($l3 + 1264);
__storeI64($l3 + 1104, $t123);
$t124 = __loadI64($l3 + 1336);
__storeI64($l3 + 1080, $t124);
$t125 = __loadI64($l3 + 1328);
__storeI64($l3 + 1072, $t125);
$t126 = __loadI64($l3 + 1320);
__storeI64($l3 + 1064, $t126);
$t127 = __loadI64($l3 + 1344);
__storeI64($l3 + 1040, $t127);
$t128 = __loadI64($l3 + 1352);
__storeI64($l3 + 1048, $t128);
$t129 = __loadI64($l3 + 1360);
__storeI64($l3 + 1056, $t129);
$t130 = __loadI64($l3 + 1368);
__storeI64($l3 + 1016, $t130);
$t131 = __loadI64($l3 + 1376);
__storeI64($l3 + 1024, $t131);
$t132 = __loadI64($l3 + 1384);
__storeI64($l3 + 1032, $t132);
$l10 = 0;
$l9 = 0;
$l14 = 0;
do {
$t133 = $l24;
if ($t133) { break 1; }
F78::run(($l3 + 160) & 0xFFFFFFFF, 0, 0, 0, 8, $l23, 0, 2344548699);
$t134 = __loadI32($l3 + 160);
$l9 = $t134;
$t135 = __loadI64($l3 + 176);
$l14 = $t135;
} while (false);
__storeI64($l3 + 1592, $l14);
__storeI64($l3 + 1584, 0);
__storeI32($l3 + 1580, 0);
__storeI32($l3 + 1576, $l9);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t136 = ($l23 === $l10);
if ($t136) { break 2; }
do {
$t137 = __loadI32($l4);
$l9 = $t137;
$t138 = ($l9 > 1114111);
if ($t138) { break 1; }
$t139 = F74::run(($l3 + 1576) & 0xFFFFFFFF, 8, 2344548699);
__storeI64($t139, ($l9 << (32 & 63)) | $l10);
} while (false);
$l10 = __add64($l10, 1);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t140 = __loadI32($l3 + 1576);
$l8 = $t140;
$t141 = __loadI64($l3 + 1584);
$l26 = $t141;
F276::run($l8, $l26);
$l5 = 0;
__storeI64($l3 + 1560, 0);
__storeI64($l3 + 1552, 0);
__storeI64($l3 + 1544, 0);
$l24 = 0;
$l14 = 0;
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l36 = (__ltu64($l26, $l14)) ? $l14 : $l26;
$l9 = ($l8 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l42 = ($l5 & 0xFFFFFFFF);
$l11 = ((($l24 + (($l42 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l10 = $l14;
$t142 = ($l26 === $l10);
if ($t142) { break 1; }
$t143 = ($l36 !== $l10);
if ($t143) { break 2; }
F48::run(1172274349, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t144 = __loadI64($l3 + 1592);
$t145 = ($t144 === 0);
if ($t145) { break 1; }
F85::run($l8);
} while (false);
$l14 = 0;
__storeI64($l3 + 1528, 0);
__storeI64($l3 + 1520, 0);
__storeI64($l3 + 1512, 0);
__storeI64($l3 + 1608, 0);
__storeI64($l3 + 1616, 0);
__storeI64($l3 + 1624, 0);
__storeI64($l3 + 1488, 0);
__storeI64($l3 + 1496, 0);
__storeI64($l3 + 1504, 0);
$l25 = ($l24 + 12) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t146 = !__ltu64($l14, $l34);
if ($t146) { break 2; }
do {
$t147 = !__ltu64($l14, $l5);
if ($t147) { break 1; }
$l10 = __add64($l14, 1);
$l4 = ((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l9 = ($l25 + $l4) & 0xFFFFFFFF;
$l4 = ($l24 + $l4) & 0xFFFFFFFF;
$t148 = __loadI3216U($l4 + 4);
$l33 = $t148;
$l13 = $l33;
$t149 = __loadI32($l4);
$l8 = $t149;
$l4 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t150 = ($l34 !== $l10);
if ($t150) { break 1; }
$l14 = $l34;
break 2;
} while (false);
$t151 = ($l5 === $l10);
if ($t151) { break 2; }
$l11 = (($l4 & 65535) + 1) & 0xFFFFFFFF;
$l12 = $l11 & 65535;
$t152 = ($l12 !== $l11);
if ($t152) { break 3; }
$l14 = __add64($l14, 1);
$t153 = __loadI3216U((($l9 + 4294967292) & 0xFFFFFFFF));
$t154 = ($l12 !== $t153);
if ($t154) { break 1; }
$l11 = (($l13 & 65535) + 1) & 0xFFFFFFFF;
$l12 = $l11 & 65535;
$t155 = ($l12 !== $l11);
if ($t155) { break 4; }
$t156 = __loadI3216U($l9);
$t157 = ($t156 === $l12);
if ($t157) { break 5; }
$l14 = $l10;
} while (false);
$t158 = F74::run(($l3 + 1512) & 0xFFFFFFFF, 2, 2344548699);
__storeI3216($t158, $l8);
$t159 = F74::run(($l3 + 1608) & 0xFFFFFFFF, 2, 2344548699);
__storeI3216($t159, $l4);
$t160 = F74::run(($l3 + 1488) & 0xFFFFFFFF, 2, 2344548699);
__storeI3216($t160, ($l33 - $l8) & 0xFFFFFFFF);
continue 7;
} while (false);
F48::run(1172274349, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1172274349, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1172274349, 138);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l10 = __add64($l10, 1);
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
F48::run(1172274349, 98);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t161 = F74::run(($l3 + 1512) & 0xFFFFFFFF, 2, 2344548699);
__storeI3216($t161, 65535);
$t162 = F74::run(($l3 + 1608) & 0xFFFFFFFF, 2, 2344548699);
__storeI3216($t162, 65535);
$t163 = F74::run(($l3 + 1488) & 0xFFFFFFFF, 2, 2344548699);
__storeI3216($t163, 1);
$t164 = __loadI64($l3 + 1520);
$l10 = $t164;
$l11 = ($l10 & 0xFFFFFFFF);
$l13 = ($l11 << (1 & 31)) & 0xFFFFFFFF;
$l14 = $l13 & 65534;
$l9 = 2;
$l4 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t165 = __ltu64($l14, (($l9 & 65535) << (1 & 63)));
if ($t165) { break 2; }
$l4 = (($l4 & 65535) + 1) & 0xFFFFFFFF;
$t166 = (($l4 & 65535) !== $l4);
if ($t166) { break 3; }
$l9 = ($l9 << (1 & 31)) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l3 + 1480, 0);
__storeI64($l3 + 1472, 0);
__storeI64($l3 + 1464, 0);
F658::run(($l3 + 1464) & 0xFFFFFFFF, 1024);
F261::run(($l3 + 1464) & 0xFFFFFFFF, ((($l11 << (3 & 31)) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF);
F658::run(($l3 + 1464) & 0xFFFFFFFF, 0);
F261::run(($l3 + 1464) & 0xFFFFFFFF, $l13);
F261::run(($l3 + 1464) & 0xFFFFFFFF, $l9);
F261::run(($l3 + 1464) & 0xFFFFFFFF, $l4);
$l4 = (($l13 & 65535) - ($l9 & 65535)) & 0xFFFFFFFF;
$t167 = (($l4 & 65535) !== $l4);
if ($t167) { break 2; }
$l14 = 0;
$t168 = __loadI64($l3 + 1616);
$l26 = $t168;
$t169 = __loadI32($l3 + 1608);
$l13 = $t169;
$l9 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F261::run(($l3 + 1464) & 0xFFFFFFFF, $l4);
do {
do {
$t170 = ($l10 === $l14);
if ($t170) { break 1; }
$t171 = ($l26 !== $l14);
if ($t171) { break 2; }
F48::run(1172274349, 260);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t172 = __loadI64($l3 + 1624);
$t173 = ($t172 === 0);
if ($t173) { break 5; }
F85::run($l13);
break 5;
} while (false);
$l14 = __add64($l14, 1);
$t174 = __loadI3216U($l9);
$l4 = $t174;
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F45::run(1172274349, 218);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1172274349, 252);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
$l14 = $l10;
$t175 = __loadI32($l3 + 1512);
$l13 = $t175;
$l9 = $l13;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F261::run(($l3 + 1464) & 0xFFFFFFFF, $l4);
$t176 = ($l14 === 0);
if ($t176) { break 2; }
$l14 = __add64($l14, -1);
$t177 = __loadI3216U($l9);
$l4 = $t177;
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t178 = __loadI64($l3 + 1528);
$t179 = ($t178 === 0);
if ($t179) { break 1; }
F85::run($l13);
} while (false);
$l14 = 0;
$t180 = __loadI64($l3 + 1496);
$l26 = $t180;
$t181 = __loadI32($l3 + 1488);
$l4 = $t181;
$l9 = $l4;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t182 = ($l10 === $l14);
if ($t182) { break 1; }
$t183 = ($l26 !== $l14);
if ($t183) { break 2; }
F48::run(1172274349, 279);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t184 = __loadI64($l3 + 1504);
$t185 = ($t184 === 0);
if ($t185) { break 1; }
F85::run($l4);
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t186 = ($l10 === 0);
if ($t186) { break 2; }
F658::run(($l3 + 1464) & 0xFFFFFFFF, 0);
$l10 = __add64($l10, -1);
continue 1;
}
} while (false);
$t187 = __loadI64($l3 + 1480);
$l36 = $t187;
$t188 = __loadI64($l3 + 1472);
$l23 = $t188;
$t189 = __loadI32($l3 + 1464);
$l43 = $t189;
$l44 = (int)(!__ltu64($l34, $l5));
$t190 = $l44;
if ($t190) { break 6; }
$l10 = 0;
__storeI64($l3 + 1456, 0);
__storeI64($l3 + 1448, 0);
__storeI64($l3 + 1440, 0);
$l26 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t191 = !__ltu64($l10, $l5);
if ($t191) { break 6; }
$l9 = ($l10 & 0xFFFFFFFF);
$t192 = ($l42 + ($l9 ^ 4294967295)) & 0xFFFFFFFF;
$l9 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$l4 = ($l24 + $l9) & 0xFFFFFFFF;
$t193 = __loadI32($l4);
$l12 = $t193;
$l45 = ($t192 + $l12) & 0xFFFFFFFF;
$l34 = __add64($l10, 1);
$l9 = ($l25 + $l9) & 0xFFFFFFFF;
$t194 = __loadI3216U($l4 + 4);
$l33 = $t194;
$l4 = 0;
$l35 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l14 = $l34;
$t195 = ($l5 !== $l14);
if ($t195) { break 1; }
$l8 = $l45;
$l14 = $l5;
break 3;
} while (false);
$l8 = ($l12 + $l4) & 0xFFFFFFFF;
$l13 = ($l8 + 1) & 0xFFFFFFFF;
$t196 = ($l13 === 0);
if ($t196) { break 6; }
$l10 = __add64($l10, 1);
do {
$t197 = __loadI32((($l9 + 4294967292) & 0xFFFFFFFF));
$t198 = ($t197 === $l13);
if ($t198) { break 1; }
$l8 = $l35;
$l14 = $l10;
break 3;
} while (false);
$l34 = __add64($l14, 1);
$t199 = __loadI3216U($l9);
$l11 = $t199;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l35 = $l13;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t200 = ($l11 === (($l33 + $l4) & 0xFFFFFFFF));
if ($t200) { continue 1; }
break;
}
} while (false);
F260::run(($l3 + 1440) & 0xFFFFFFFF, $l12);
F260::run(($l3 + 1440) & 0xFFFFFFFF, $l8);
F260::run(($l3 + 1440) & 0xFFFFFFFF, $l33);
$l26 = __add64($l26, 1);
$t201 = ($l26 === 0);
if ($t201) { break 5; }
$l10 = $l14;
continue 1;
}
} while (false);
$t202 = __loadI3216U($l9);
F261::run(($l3 + 1464) & 0xFFFFFFFF, $t202);
$l9 = ($l9 + 2) & 0xFFFFFFFF;
$l14 = __add64($l14, 1);
continue 1;
}
} while (false);
F45::run(1172274349, 341);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1172274349, 383);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t203 = __loadI64($l3 + 1560);
$t204 = ($t203 === 0);
if ($t204) { break 1; }
F85::run($l24);
} while (false);
__storeI64($l3 + 1432, 0);
__storeI64($l3 + 1424, 0);
__storeI64($l3 + 1416, 0);
F658::run(($l3 + 1416) & 0xFFFFFFFF, 3072);
F658::run(($l3 + 1416) & 0xFFFFFFFF, 0);
F20::run(($l3 + 144) & 0xFFFFFFFF, $l26, 0, 12, 0);
do {
do {
$t205 = __loadI64($l3 + 152);
$t206 = (((int)(($t205 === 0))) === 0);
if ($t206) { break 1; }
$t207 = __loadI64($l3 + 144);
$l10 = $t207;
$l14 = __add64($l10, 16);
$t208 = __ltu64($l14, $l10);
if ($t208) { break 2; }
F260::run(($l3 + 1416) & 0xFFFFFFFF, ($l14 & 0xFFFFFFFF));
F656::run(($l3 + 1416) & 0xFFFFFFFF, 0);
F260::run(($l3 + 1416) & 0xFFFFFFFF, ($l26 & 0xFFFFFFFF));
$t209 = __loadI32($l3 + 1440);
$l9 = $t209;
$t210 = __loadI64($l3 + 1448);
$l10 = $t210;
F214::run(($l3 + 1416) & 0xFFFFFFFF, (($l10 === 0)) ? 1298624 : $l9, $l10);
do {
$t211 = __loadI64($l3 + 1456);
$t212 = ($t211 === 0);
if ($t212) { break 1; }
F85::run($l9);
} while (false);
$t213 = __loadI64($l3 + 1432);
$l4 = (int)(($t213 === 0));
$l9 = 2;
$t214 = __loadI64($l3 + 1424);
$l10 = $t214;
$t215 = __loadI32($l3 + 1416);
$l13 = $t215;
break 4;
} while (false);
F45::run(1172274349, 403);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1172274349, 401);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 1;
$l13 = 0;
$l10 = 0;
do {
$t216 = __loadI64($l3 + 1560);
$t217 = ($t216 === 0);
if ($t217) { break 1; }
F85::run($l24);
$l4 = 1;
} while (false);
$l9 = 1;
} while (false);
__storeI64($l3 + 1408, 0);
__storeI64($l3 + 1400, 0);
__storeI64($l3 + 1392, 0);
F658::run(($l3 + 1392) & 0xFFFFFFFF, 0);
F261::run(($l3 + 1392) & 0xFFFFFFFF, $l9);
F658::run(($l3 + 1392) & 0xFFFFFFFF, 768);
F658::run(($l3 + 1392) & 0xFFFFFFFF, 256);
$l9 = (($l9 << (3 & 31)) & 0xFFFFFFFF) | 4;
F260::run(($l3 + 1392) & 0xFFFFFFFF, $l9);
do {
do {
do {
do {
do {
do {
$t218 = $l44;
if ($t218) { break 1; }
F658::run(($l3 + 1392) & 0xFFFFFFFF, 768);
F658::run(($l3 + 1392) & 0xFFFFFFFF, 2560);
$l11 = ($l9 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t219 = ($l11 < $l9);
if ($t219) { break 2; }
F260::run(($l3 + 1392) & 0xFFFFFFFF, $l11);
} while (false);
F214::run(($l3 + 1392) & 0xFFFFFFFF, (($l23 === 0)) ? 1298624 : $l43, $l23);
do {
$t220 = ($l36 === 0);
if ($t220) { break 1; }
F85::run($l43);
} while (false);
do {
$t221 = $l44;
if ($t221) { break 1; }
F214::run(($l3 + 1392) & 0xFFFFFFFF, (($l10 === 0)) ? 1298624 : $l13, $l10);
} while (false);
do {
$t222 = $l4;
if ($t222) { break 1; }
F85::run($l13);
} while (false);
$t223 = __loadI64($l3 + 1408);
__storeI64($l3 + 1008, $t223);
$t224 = __loadI64($l3 + 1400);
__storeI64($l3 + 1000, $t224);
$t225 = __loadI64($l3 + 1392);
__storeI64($l3 + 992, $t225);
do {
do {
$t226 = __loadI64((($l22 + 104) & 0xFFFFFFFF));
$l10 = $t226;
$t227 = __loadI64((($l22 + 96) & 0xFFFFFFFF));
$t228 = (((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $t227) === 0);
if ($t228) { break 1; }
$t229 = __loadI64($l22 + 104);
$l10 = $t229;
__storeI64($l3 + 1592, $l10);
$t230 = __loadI64($l22 + 96);
__storeI64($l3 + 1584, $t230);
$t231 = __loadI64($l22 + 88);
__storeI64($l3 + 1576, $t231);
do {
$t232 = ($l10 > 0);
if ($t232) { break 1; }
$t233 = ($l10 !== -5764607523034234880);
if ($t233) { break 3; }
} while (false);
F73::run(($l3 + 1576) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l3 + 1592, 0);
__storeI64($l3 + 1584, 8);
__storeI32($l3 + 1580, 0);
__storeI32($l3 + 1576, 1061501);
} while (false);
do {
do {
$t234 = __loadI64((($l22 + 128) & 0xFFFFFFFF));
$l10 = $t234;
$t235 = __loadI64((($l22 + 120) & 0xFFFFFFFF));
$t236 = (((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $t235) === 0);
if ($t236) { break 1; }
$l9 = ($l22 + 112) & 0xFFFFFFFF;
$t237 = __loadI64($l9 + 16);
$l10 = $t237;
__storeI64($l3 + 1560, $l10);
$t238 = __loadI64($l9 + 8);
__storeI64($l3 + 1552, $t238);
$t239 = __loadI64($l9);
__storeI64($l3 + 1544, $t239);
do {
$t240 = ($l10 > 0);
if ($t240) { break 1; }
$t241 = ($l10 !== -5764607523034234880);
if ($t241) { break 3; }
} while (false);
F73::run(($l3 + 1544) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l3 + 1560, 0);
__storeI64($l3 + 1552, 15);
__storeI32($l3 + 1548, 0);
__storeI32($l3 + 1544, 1051997);
} while (false);
__storeI64($l3 + 1528, 0);
__storeI64($l3 + 1520, 0);
__storeI64($l3 + 1512, 0);
F75::run(($l3 + 128) & 0xFFFFFFFF, 0, 3, 0, 2, 820831263);
$t242 = __loadI64($l3 + 128);
$l26 = $t242;
$l12 = ($l26 & 0xFFFFFFFF);
__storeI64($l12, 1688867040264193);
$t243 = __loadI64($l3 + 1592);
$l10 = $t243;
__storeI64($l3 + 1432, $l10);
$t244 = __loadI64($l3 + 1576);
__storeI64($l3 + 1416, $t244);
$t245 = __loadI64($l3 + 1584);
__storeI64($l3 + 1424, $t245);
do {
do {
$t246 = ($l10 > 0);
if ($t246) { break 1; }
$t247 = ($l10 !== -5764607523034234880);
if ($t247) { break 2; }
} while (false);
F73::run(($l3 + 1416) & 0xFFFFFFFF);
} while (false);
$l14 = 0;
F75::run(($l3 + 112) & 0xFFFFFFFF, 0, 3, 0, 24, 820831263);
$t248 = __loadI64($l3 + 120);
$l34 = $t248;
$t249 = __loadI32($l3 + 112);
$l13 = $t249;
$t250 = __loadI64($l3 + 1432);
__storeI64($l13 + 16, $t250);
$t251 = __loadI64($l3 + 1424);
__storeI64($l13 + 8, $t251);
$t252 = __loadI64($l3 + 1416);
__storeI64($l13, $t252);
__storeI64((($l13 + 40) & 0xFFFFFFFF), 0);
__storeI64((($l13 + 32) & 0xFFFFFFFF), 7);
__storeI32((($l13 + 28) & 0xFFFFFFFF), 0);
__storeI32((($l13 + 24) & 0xFFFFFFFF), 1053981);
$t253 = __loadI64($l3 + 1576);
__storeI64((($l13 + 48) & 0xFFFFFFFF), $t253);
$t254 = __loadI64($l3 + 1584);
__storeI64((($l13 + 56) & 0xFFFFFFFF), $t254);
$t255 = __loadI64($l3 + 1592);
__storeI64((($l13 + 64) & 0xFFFFFFFF), $t255);
$t256 = __loadI64($l3 + 1544);
__storeI64((($l13 + 72) & 0xFFFFFFFF), $t256);
$t257 = __loadI64($l3 + 1552);
__storeI64((($l13 + 80) & 0xFFFFFFFF), $t257);
$t258 = __loadI64($l3 + 1560);
__storeI64((($l13 + 88) & 0xFFFFFFFF), $t258);
__storeI64($l3 + 1624, 0);
__storeI64($l3 + 1616, 0);
__storeI64($l3 + 1608, 0);
__storeI64($l3 + 1504, 0);
__storeI64($l3 + 1496, 0);
__storeI64($l3 + 1488, 0);
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t259 = ($l10 === 4);
if ($t259) { break 2; }
__storeI64($l3 + 1480, 0);
$l9 = ($l13 + (__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t260 = __loadI32($l9);
$t261 = __loadI64($l9 + 16);
$l5 = $t261;
$l4 = (int)(($l5 < -6917529027641081856));
__storeI32($l3 + 1464, ($l4) ? $l9 : $t260);
$t262 = __loadI64($l9 + 8);
__storeI64($l3 + 1472, ($l4) ? ((__shru64($l5, 56)) & 31) : $t262);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t263 = F659::run(($l3 + 1464) & 0xFFFFFFFF);
$l9 = $t263;
$t264 = ($l9 === 1114112);
if ($t264) { break 2; }
$t265 = ($l9 > 65535);
if ($t265) { continue 1; }
F261::run(($l3 + 1512) & 0xFFFFFFFF, $l9);
continue 1;
}
} while (false);
$t266 = F74::run(($l3 + 1608) & 0xFFFFFFFF, 2, 820831263);
$l9 = ($l14 & 0xFFFFFFFF);
__storeI3216($t266, $l9);
$t267 = __loadI64($l3 + 1520);
$l14 = $t267;
$l9 = (((($l14 & 0xFFFFFFFF)) & 65535) - ($l9 & 65535)) & 0xFFFFFFFF;
$t268 = (($l9 & 65535) !== $l9);
if ($t268) { break 4; }
$t269 = F74::run(($l3 + 1488) & 0xFFFFFFFF, 2, 820831263);
__storeI3216($t269, $l9);
$l10 = __add64($l10, 1);
continue 1;
}
} while (false);
F347::run($l13, 4, $l34);
$l10 = 0;
__storeI64($l3 + 1440, 0);
__storeI64($l3 + 1448, 0);
__storeI64($l3 + 1456, 0);
$t270 = __loadI64($l3 + 1528);
$l23 = $t270;
$t271 = __loadI32($l3 + 1512);
$l8 = $t271;
$l9 = 0;
F658::run(($l3 + 1440) & 0xFFFFFFFF, 0);
F658::run(($l3 + 1440) & 0xFFFFFFFF, 1024);
$l4 = 54;
$t272 = __loadI32($l3 + 1608);
$l11 = $t272;
$t273 = __loadI64($l3 + 1616);
$l34 = $t273;
$t274 = __loadI32($l3 + 1488);
$l13 = $t274;
$t275 = __loadI64($l3 + 1496);
$l5 = $t275;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F261::run(($l3 + 1440) & 0xFFFFFFFF, $l4);
do {
do {
$t276 = ($l10 === 4);
if ($t276) { break 1; }
F658::run(($l3 + 1440) & 0xFFFFFFFF, 768);
F658::run(($l3 + 1440) & 0xFFFFFFFF, 256);
F658::run(($l3 + 1440) & 0xFFFFFFFF, 2308);
$t277 = __loadI3216U((($l12 + $l9) & 0xFFFFFFFF));
F261::run(($l3 + 1440) & 0xFFFFFFFF, $t277);
$t278 = ($l5 !== $l10);
if ($t278) { break 2; }
F48::run(410415631, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t279 = __loadI64($l3 + 1504);
$t280 = ($t279 === 0);
if ($t280) { break 1; }
F85::run($l13);
} while (false);
do {
$t281 = __loadI64($l3 + 1624);
$t282 = ($t281 === 0);
if ($t282) { break 1; }
F85::run($l11);
} while (false);
F85::run($l26 & 4294967295);
F214::run(($l3 + 1440) & 0xFFFFFFFF, (($l14 === 0)) ? 1298624 : $l8, $l14);
do {
$t283 = ($l23 === 0);
if ($t283) { break 1; }
F85::run($l8);
} while (false);
$t284 = __loadI64($l3 + 1456);
__storeI64($l3 + 984, $t284);
$t285 = __loadI64($l3 + 1448);
__storeI64($l3 + 976, $t285);
$t286 = __loadI64($l3 + 1440);
__storeI64($l3 + 968, $t286);
__storeI64($l3 + 1576, 0);
__storeI64($l3 + 1584, 0);
__storeI64($l3 + 1592, 0);
F656::run(($l3 + 1576) & 0xFFFFFFFF, 768);
F265::run(($l3 + 1512) & 0xFFFFFFFF, $l32, $l27, 1886352244);
$t287 = __loadI328U($l3 + 1512);
$t288 = ($t287 === 1);
if ($t288) { break 3; }
break 7;
} while (false);
$t289 = __loadI3216U((($l13 + $l9) & 0xFFFFFFFF));
F261::run(($l3 + 1440) & 0xFFFFFFFF, $t289);
$t290 = ($l34 === $l10);
if ($t290) { break 5; }
$l10 = __add64($l10, 1);
$t291 = __loadI3216U((($l11 + $l9) & 0xFFFFFFFF));
$l4 = $t291;
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t292 = __loadI32($l3 + 1528);
$t293 = ($t292 < 32);
if ($t293) { break 4; }
$t294 = __loadI32($l3 + 1524);
$l9 = $t294;
$t295 = __ltu64($l29, (__add64($l9, 32)));
if ($t295) { break 4; }
F214::run(($l3 + 1576) & 0xFFFFFFFF, ((($l28 + $l9) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 28);
$l9 = ($l3 + 1544) & 0xFFFFFFFF;
break 5;
} while (false);
F45::run(1172274349, 461);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(410415631, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(410415631, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t296 = (((int)(($l10 === 0))) === 0);
if ($t296) { break 1; }
$l9 = ($l3 + 1544) & 0xFFFFFFFF;
break 3;
} while (false);
F99::run(($l3 + 1576) & 0xFFFFFFFF, 0);
$l10 = __add64($l10, -1);
continue 1;
}
} while (false);
$t297 = __loadI64($l3 + 1592);
$l10 = $t297;
__storeI64($l9 + 16, $l10);
$t298 = __loadI64($l3 + 1584);
$l14 = $t298;
__storeI64($l9 + 8, $l14);
$t299 = __loadI64($l3 + 1576);
$l5 = $t299;
__storeI64($l9, $l5);
__storeI64($l3 + 944, $l5);
__storeI64($l3 + 952, $l14);
__storeI64($l3 + 960, $l10);
F69::run(($l3 + 96) & 0xFFFFFFFF, 0, 8, 0, 32, 113519515);
$t300 = __loadI64($l3 + 104);
$l10 = $t300;
$t301 = __loadI32($l3 + 96);
$l9 = $t301;
$t302 = __loadI64($l3 + 1152);
__storeI64($l9 + 16, $t302);
$t303 = __loadI64($l3 + 1144);
__storeI64($l9 + 8, $t303);
$t304 = __loadI64($l3 + 1136);
__storeI64($l9, $t304);
__storeI32($l9 + 24, 1751474532);
$t305 = __loadI64($l3 + 1112);
__storeI64((($l9 + 32) & 0xFFFFFFFF), $t305);
$t306 = __loadI64($l3 + 1120);
__storeI64((($l9 + 40) & 0xFFFFFFFF), $t306);
$t307 = __loadI64($l3 + 1128);
__storeI64((($l9 + 48) & 0xFFFFFFFF), $t307);
__storeI32((($l9 + 56) & 0xFFFFFFFF), 1751672161);
$t308 = __loadI64($l3 + 1088);
__storeI64((($l9 + 64) & 0xFFFFFFFF), $t308);
$t309 = __loadI64($l3 + 1096);
__storeI64((($l9 + 72) & 0xFFFFFFFF), $t309);
$t310 = __loadI64($l3 + 1104);
__storeI64((($l9 + 80) & 0xFFFFFFFF), $t310);
__storeI32((($l9 + 88) & 0xFFFFFFFF), 1835104368);
__storeI32((($l9 + 120) & 0xFFFFFFFF), 1752003704);
__storeI32((($l9 + 152) & 0xFFFFFFFF), 1819239265);
$t311 = __loadI64($l3 + 1080);
__storeI64((($l9 + 112) & 0xFFFFFFFF), $t311);
$t312 = __loadI64($l3 + 1072);
__storeI64((($l9 + 104) & 0xFFFFFFFF), $t312);
$t313 = __loadI64($l3 + 1064);
__storeI64((($l9 + 96) & 0xFFFFFFFF), $t313);
$t314 = __loadI64($l3 + 1056);
__storeI64((($l9 + 144) & 0xFFFFFFFF), $t314);
$t315 = __loadI64($l3 + 1048);
__storeI64((($l9 + 136) & 0xFFFFFFFF), $t315);
$t316 = __loadI64($l3 + 1040);
__storeI64((($l9 + 128) & 0xFFFFFFFF), $t316);
$t317 = __loadI64($l3 + 1032);
__storeI64((($l9 + 176) & 0xFFFFFFFF), $t317);
$t318 = __loadI64($l3 + 1024);
__storeI64((($l9 + 168) & 0xFFFFFFFF), $t318);
$t319 = __loadI64($l3 + 1016);
__storeI64((($l9 + 160) & 0xFFFFFFFF), $t319);
__storeI32((($l9 + 184) & 0xFFFFFFFF), 1735162214);
$t320 = __loadI64($l3 + 1008);
__storeI64((($l9 + 208) & 0xFFFFFFFF), $t320);
$t321 = __loadI64($l3 + 1000);
__storeI64((($l9 + 200) & 0xFFFFFFFF), $t321);
$t322 = __loadI64($l3 + 992);
__storeI64((($l9 + 192) & 0xFFFFFFFF), $t322);
__storeI32((($l9 + 216) & 0xFFFFFFFF), 1668112752);
$t323 = __loadI64($l3 + 984);
__storeI64((($l9 + 240) & 0xFFFFFFFF), $t323);
$t324 = __loadI64($l3 + 976);
__storeI64((($l9 + 232) & 0xFFFFFFFF), $t324);
$t325 = __loadI64($l3 + 968);
__storeI64((($l9 + 224) & 0xFFFFFFFF), $t325);
__storeI32((($l9 + 248) & 0xFFFFFFFF), 1851878757);
$t326 = __loadI64($l3 + 960);
__storeI64((($l9 + 272) & 0xFFFFFFFF), $t326);
$t327 = __loadI64($l3 + 952);
__storeI64((($l9 + 264) & 0xFFFFFFFF), $t327);
$t328 = __loadI64($l3 + 944);
__storeI64((($l9 + 256) & 0xFFFFFFFF), $t328);
__storeI32((($l9 + 280) & 0xFFFFFFFF), 1886352244);
__storeI64($l3 + 1240, $l10);
__storeI64($l3 + 1232, 9);
__storeI32($l3 + 1228, 0);
__storeI32($l3 + 1224, $l9);
__storeI32($l3 + 1220, 1886545264);
__storeI64($l3 + 1212, 7449362185239684973);
__storeI64($l3 + 1204, 7167043539125350194);
$l9 = ($l3 + 1204) & 0xFFFFFFFF;
$l10 = 5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t329 = ($l10 === 0);
if ($t329) { break 2; }
$t330 = __loadI32($l9);
$l4 = $t330;
F265::run(($l3 + 1184) & 0xFFFFFFFF, $l32, $l27, $l4);
do {
$t331 = __loadI328U($l3 + 1184);
$t332 = ($t331 !== 1);
if ($t332) { break 1; }
$t333 = __loadI6432U($l3 + 1200);
$l14 = $t333;
$t334 = ($l14 === 0);
if ($t334) { break 1; }
$t335 = __loadI32($l3 + 1196);
$l13 = $t335;
$t336 = __ltu64($l29, (__add64($l14, $l13)));
if ($t336) { break 1; }
F97::run(($l3 + 1160) & 0xFFFFFFFF, $l14);
F214::run(($l3 + 1160) & 0xFFFFFFFF, ($l31 + $l13) & 0xFFFFFFFF, $l14);
$t337 = F68::run(($l3 + 1224) & 0xFFFFFFFF, 32, 113519515);
$l13 = $t337;
__storeI32($l13 + 24, $l4);
$t338 = __loadI64($l3 + 1176);
__storeI64($l13 + 16, $t338);
$t339 = __loadI64($l3 + 1168);
__storeI64($l13 + 8, $t339);
$t340 = __loadI64($l3 + 1160);
__storeI64($l13, $t340);
} while (false);
$l10 = __add64($l10, -1);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l10 = 1;
$t341 = __loadI64($l3 + 1232);
$l14 = $t341;
$l29 = (__ltu64(1, $l14)) ? $l14 : 1;
$l33 = 0;
$l23 = -1;
$t342 = __loadI32($l3 + 1228);
$l35 = $t342;
$t343 = __loadI64($l3 + 1240);
$l34 = $t343;
$t344 = __loadI32($l3 + 1224);
$l13 = $t344;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t345 = ($l10 === $l29);
if ($t345) { break 2; }
$l36 = __add64($l10, 1);
$l5 = $l23;
$l4 = $l33;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t346 = ($l5 === 0);
if ($t346) { break 2; }
$l26 = __add64($l10, -1);
$t347 = !__ltu64($l26, $l14);
if ($t347) { break 8; }
$t348 = !__ltu64($l10, $l14);
if ($t348) { break 7; }
$l9 = ($l13 + $l4) & 0xFFFFFFFF;
$t349 = __loadI32((($l9 + 24) & 0xFFFFFFFF));
$t350 = __loadI32((($l9 + 56) & 0xFFFFFFFF));
$t351 = ($t349 <= $t350);
if ($t351) { break 2; }
do {
$t352 = ($l34 !== 0);
if ($t352) { break 1; }
__storeI64($l3 + 1624, 0);
__storeI64($l3 + 1616, $l14);
$l35 = 0;
__storeI32($l3 + 1612, 0);
__storeI32($l3 + 1608, $l13);
F660::run(($l3 + 1608) & 0xFFFFFFFF, $l14, $l14);
$t353 = __loadI64($l3 + 1624);
$l34 = $t353;
$t354 = __loadI64($l3 + 1616);
$l14 = $t354;
$t355 = __loadI32($l3 + 1608);
$l13 = $t355;
} while (false);
$l9 = ($l13 + $l4) & 0xFFFFFFFF;
$t356 = __loadI64($l9 + 24);
__storeI64($l3 + 1600, $t356);
$t357 = __loadI64($l9 + 16);
__storeI64($l3 + 1592, $t357);
$t358 = __loadI64($l9 + 8);
__storeI64($l3 + 1584, $t358);
$t359 = __loadI64($l9);
__storeI64($l3 + 1576, $t359);
__storeI64($l9, 0);
__storeI64($l9 + 8, 0);
__storeI64($l9 + 16, 0);
__storeI32($l9 + 24, 0);
$t360 = !__ltu64($l10, $l14);
if ($t360) { break 6; }
do {
$t361 = ($l34 !== 0);
if ($t361) { break 1; }
__storeI64($l3 + 1624, 0);
__storeI64($l3 + 1616, $l14);
$l35 = 0;
__storeI32($l3 + 1612, 0);
__storeI32($l3 + 1608, $l13);
F660::run(($l3 + 1608) & 0xFFFFFFFF, $l14, $l14);
$t362 = __loadI64($l3 + 1624);
$l34 = $t362;
$t363 = __loadI64($l3 + 1616);
$l14 = $t363;
$t364 = __loadI32($l3 + 1608);
$l13 = $t364;
} while (false);
$l9 = ($l13 + $l4) & 0xFFFFFFFF;
$l11 = ($l9 + 56) & 0xFFFFFFFF;
$t365 = __loadI64($l11);
__storeI64($l3 + 1568, $t365);
$l12 = ($l9 + 48) & 0xFFFFFFFF;
$t366 = __loadI64($l12);
__storeI64($l3 + 1560, $t366);
$l8 = ($l9 + 40) & 0xFFFFFFFF;
$t367 = __loadI64($l8);
__storeI64($l3 + 1552, $t367);
$l9 = ($l9 + 32) & 0xFFFFFFFF;
$t368 = __loadI64($l9);
__storeI64($l3 + 1544, $t368);
$t369 = __loadI64($l3 + 1576);
__storeI64($l9, $t369);
$t370 = __loadI64($l3 + 1584);
__storeI64($l8, $t370);
$t371 = __loadI64($l3 + 1592);
__storeI64($l12, $t371);
$t372 = __loadI64($l3 + 1600);
__storeI64($l11, $t372);
$t373 = !__ltu64($l26, $l14);
if ($t373) { break 5; }
do {
$t374 = ($l34 !== 0);
if ($t374) { break 1; }
__storeI64($l3 + 1624, 0);
__storeI64($l3 + 1616, $l14);
$l35 = 0;
__storeI32($l3 + 1612, 0);
__storeI32($l3 + 1608, $l13);
F660::run(($l3 + 1608) & 0xFFFFFFFF, $l14, $l14);
$t375 = __loadI64($l3 + 1624);
$l34 = $t375;
$t376 = __loadI64($l3 + 1616);
$l14 = $t376;
$t377 = __loadI32($l3 + 1608);
$l13 = $t377;
} while (false);
$l9 = ($l13 + $l4) & 0xFFFFFFFF;
$t378 = __loadI64($l9 + 24);
__storeI64($l3 + 1536, $t378);
$t379 = __loadI64($l9 + 16);
__storeI64($l3 + 1528, $t379);
$t380 = __loadI64($l9 + 8);
__storeI64($l3 + 1520, $t380);
$t381 = __loadI64($l9);
__storeI64($l3 + 1512, $t381);
$t382 = __loadI64($l3 + 1544);
__storeI64($l9, $t382);
$t383 = __loadI64($l3 + 1552);
__storeI64($l9 + 8, $t383);
$t384 = __loadI64($l3 + 1560);
__storeI64($l9 + 16, $t384);
$t385 = __loadI64($l3 + 1568);
__storeI64($l9 + 24, $t385);
$l5 = __add64($l5, 1);
$l4 = ($l4 + 4294967264) & 0xFFFFFFFF;
F661::run(($l3 + 1512) & 0xFFFFFFFF);
$l10 = $l26;
continue 1;
}
} while (false);
__storeI64($l3 + 1232, $l14);
__storeI32($l3 + 1228, $l35);
__storeI32($l3 + 1224, $l13);
__storeI64($l3 + 1240, $l34);
$l23 = __add64($l23, -1);
$l33 = ($l33 + 32) & 0xFFFFFFFF;
$l10 = $l36;
continue 1;
}
} while (false);
$l10 = $l14 << (4 & 63);
$l9 = 16;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t386 = __ltu64($l10, (($l9 & 65535) << (1 & 63)));
if ($t386) { break 2; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l9 = ($l9 << (1 & 31)) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l23 = 0;
__storeI64($l3 + 1624, 0);
__storeI64($l3 + 1616, 0);
__storeI64($l3 + 1608, 0);
F656::run(($l3 + 1608) & 0xFFFFFFFF, 256);
F261::run(($l3 + 1608) & 0xFFFFFFFF, ($l14 & 0xFFFFFFFF));
F261::run(($l3 + 1608) & 0xFFFFFFFF, $l9);
F261::run(($l3 + 1608) & 0xFFFFFFFF, $l4);
F261::run(($l3 + 1608) & 0xFFFFFFFF, ((($l10 & 0xFFFFFFFF)) - $l9) & 0xFFFFFFFF);
$l10 = $l10 | 12;
$l5 = $l14;
$l9 = $l13;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t387 = ($l5 !== 0);
if ($t387) { break 1; }
$l10 = 0;
break 3;
} while (false);
$t388 = __loadI32($l9);
$l4 = ($l9 + 8) & 0xFFFFFFFF;
$t389 = __loadI64($l4);
$l26 = $t389;
$t390 = F662::run((($l26 === 0)) ? 1298624 : $t388, $l26);
$l11 = $t390;
$t391 = __loadI64($l4);
$l26 = $t391;
$t392 = __loadI32((($l9 + 24) & 0xFFFFFFFF));
$l4 = $t392;
F260::run(($l3 + 1608) & 0xFFFFFFFF, $l4);
F260::run(($l3 + 1608) & 0xFFFFFFFF, $l11);
F260::run(($l3 + 1608) & 0xFFFFFFFF, ($l10 & 0xFFFFFFFF));
F260::run(($l3 + 1608) & 0xFFFFFFFF, ($l26 & 0xFFFFFFFF));
$l23 = (($l4 === 1751474532)) ? $l10 : $l23;
$l5 = __add64($l5, -1);
$l9 = ($l9 + 32) & 0xFFFFFFFF;
$l10 = __add64(((__add64($l26, 3)) & 562949953421308), $l10);
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t393 = ($l10 === $l14);
if ($t393) { break 1; }
$l9 = ($l13 + (((($l10 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t394 = __loadI32($l9);
$t395 = __loadI64($l9 + 8);
$l5 = $t395;
F214::run(($l3 + 1608) & 0xFFFFFFFF, (($l5 === 0)) ? 1298624 : $t394, $l5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t396 = __loadI328U($l3 + 1616);
$t397 = (($t396 & 3) === 0);
if ($t397) { break 3; }
F99::run(($l3 + 1608) & 0xFFFFFFFF, 0);
continue 1;
}
} while (false);
$t398 = __loadI64($l3 + 1616);
$l10 = $t398;
do {
do {
$t399 = ($l23 !== 0);
if ($t399) { break 1; }
$t400 = __loadI32($l3 + 1608);
$l9 = $t400;
break 2;
} while (false);
$t401 = __loadI32($l3 + 1608);
$l9 = $t401;
$t402 = __ltu64($l10, (__add64($l23, 12)));
if ($t402) { break 1; }
$t403 = F662::run((($l10 === 0)) ? 1298624 : $l9, $l10);
F657::run($l9, $l10, __add64($l23, 8), (2981146554 - $t403) & 0xFFFFFFFF);
} while (false);
$t404 = __loadI32($l3 + 1612);
$l4 = $t404;
$t405 = __loadI64($l3 + 1624);
$l5 = $t405;
F663::run($l13, $l14, $l34);
__storeI64($l3 + 888, $l5);
__storeI64($l3 + 880, $l10);
__storeI32($l3 + 876, $l4);
__storeI32($l3 + 872, $l9);
break 21;
} while (false);
$l10 = __add64($l10, 1);
continue 1;
}
} while (false);
F48::run(409347378, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(409347378, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(409347378, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(409347378, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t406 = __loadI6432U($l9);
$l14 = $t406;
$t407 = !__ltu64($l14, $l23);
if ($t407) { break 2; }
$l13 = ($l12 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t408 = __loadI32($l13);
$l4 = $t408;
do {
$t409 = ($l5 === 0);
if ($t409) { break 1; }
$l14 = __add64($l10, 1);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$t410 = __loadI32($l11);
$t411 = ($t410 === $l4);
if ($t411) { continue 2; }
} while (false);
break;
}
$l14 = __add64($l10, 1);
$t412 = F74::run(($l3 + 1544) & 0xFFFFFFFF, 8, 2344548699);
$t413 = __loadI64($l13);
__storeI64($t412, $t413);
$l34 = __add64($l34, (((int)(($l4 < 65535)))));
$t414 = __loadI32($l3 + 1544);
$l24 = $t414;
$t415 = __loadI64($l3 + 1552);
$l5 = $t415;
continue 2;
} while (false);
break;
}
F48::run(1172274349, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(56759757, 215);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(56759757, 181);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(56759757, 144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(819165120, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(819165120, 131);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(819165120, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t416 = (($l2 & 1) === 0);
if ($t416) { break 1; }
$t417 = __loadI64($l3 + 928);
$t418 = ($t417 !== 0);
if ($t418) { break 1; }
F653::run(($l3 + 200) & 0xFFFFFFFF, 0);
__storeI32($l3 + 384, 0);
__fill($__bloodpdfEngineM, $l6, 0, 72);
__storeI328($l3 + 388, 0);
__storeI64($l3 + 256, 0);
__storeI64($l3 + 248, 9);
__storeI32($l3 + 244, 0);
__storeI32($l3 + 240, 1060198);
__storeI64($l3 + 364, 0);
__storeI32($l3 + 360, 1097345);
__storeI64($l3 + 280, 0);
__storeI64($l3 + 272, 9);
__storeI32($l3 + 268, 0);
__storeI32($l3 + 264, 1060198);
__storeI64($l3 + 372, 0);
__storeI32($l3 + 380, 0);
$t419 = F68::run(($l3 + 920) & 0xFFFFFFFF, 192, 491623999);
__copy($__bloodpdfEngineM, $t419, ($l3 + 200) & 0xFFFFFFFF, 192);
} while (false);
$t420 = __loadI64($l3 + 936);
__storeI64($l0 + 16, $t420);
$t421 = __loadI64($l3 + 928);
__storeI64($l0 + 8, $t421);
$t422 = __loadI64($l3 + 920);
__storeI64($l0, $t422);
$__bloodpdfEngineG0 = ($l3 + 1680) & 0xFFFFFFFF;
return;
} while (false);
$t423 = __loadI64($l3 + 1600);
$l14 = $t423;
$t424 = __loadI64($l3 + 1592);
$l10 = $t424;
$t425 = __loadI32($l3 + 1588);
$l13 = $t425;
$t426 = __loadI32($l3 + 1584);
$l4 = $t426;
do {
$t427 = __loadI64($l3 + 1288);
$t428 = ($t427 === 0);
if ($t428) { break 1; }
F85::run($l11);
} while (false);
do {
$t429 = __loadI64($l3 + 1312);
$t430 = ($t429 === 0);
if ($t430) { break 1; }
F85::run($l9);
} while (false);
do {
$t431 = __loadI64($l3 + 1336);
$t432 = ($t431 === 0);
if ($t432) { break 1; }
$t433 = __loadI6432U($l3 + 1320);
F85::run($t433);
} while (false);
do {
$t434 = __loadI64($l3 + 1360);
$t435 = ($t434 === 0);
if ($t435) { break 1; }
$t436 = __loadI6432U($l3 + 1344);
F85::run($t436);
} while (false);
$t437 = __loadI64($l3 + 1384);
$t438 = ($t437 === 0);
if ($t438) { break 2; }
} while (false);
$t439 = __loadI6432U($l3 + 1368);
F85::run($t439);
} while (false);
__storeI64($l3 + 912, $l14);
__storeI64($l3 + 904, $l10);
__storeI32($l3 + 900, $l13);
__storeI32($l3 + 896, $l4);
F64::run(($l3 + 896) & 0xFFFFFFFF);
$t440 = __loadI64($l22 + 56);
__storeI64($l3 + 888, $t440);
$t441 = __loadI64($l22 + 48);
__storeI64($l3 + 880, $t441);
$t442 = __loadI64($l22 + 40);
__storeI64($l3 + 872, $t442);
F287::run(($l3 + 872) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
$l10 = 0;
$l14 = 0;
$l4 = 0;
$l5 = 0;
do {
$t443 = __loadI64($l22 + 1168);
$l34 = $t443;
$t444 = ($l34 === 0);
if ($t444) { break 1; }
F78::run(($l3 + 72) & 0xFFFFFFFF, 0, 0, 0, 4, $l34, 0, 491623999);
$t445 = __loadI64($l22 + 1168);
$l14 = $t445;
$t446 = __loadI32($l3 + 72);
$l4 = $t446;
$t447 = __loadI64($l3 + 88);
$l5 = $t447;
} while (false);
$l11 = ($l22 + 1304) & 0xFFFFFFFF;
__storeI64($l3 + 864, $l5);
__storeI64($l3 + 856, 0);
__storeI32($l3 + 852, 0);
__storeI32($l3 + 848, $l4);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t448 = ($l14 === $l10);
if ($t448) { break 2; }
$t449 = __loadI64($l22 + 1192);
$t450 = !__ltu64($l10, $t449);
if ($t450) { break 3; }
do {
$t451 = __loadI32($l22 + 1184);
$t452 = __loadI3216U((($t451 + $l9) & 0xFFFFFFFF));
$l4 = $t452;
$t453 = ($l4 !== 65535);
if ($t453) { break 1; }
$t454 = __loadI32($l22 + 1160);
$t455 = __loadI3216U((($t454 + $l9) & 0xFFFFFFFF));
$t456 = F279::run($l22, $t455);
$l4 = $t456;
} while (false);
$t457 = F74::run(($l3 + 848) & 0xFFFFFFFF, 4, 491623999);
$l13 = $t457;
__storeI3216($l13 + 2, $l4);
__storeI3216($l13, ($l10 & 0xFFFFFFFF));
$l10 = __add64($l10, 1);
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t458 = __loadI64((($l22 + 128) & 0xFFFFFFFF));
$l10 = $t458;
$t459 = __loadI64((($l22 + 120) & 0xFFFFFFFF));
$l9 = ($l22 + (((((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $t459) === 0)) ? 1136 : 112)) & 0xFFFFFFFF;
$t460 = __loadI64($l9 + 16);
$l10 = $t460;
$t461 = __loadI64($l9 + 8);
$l4 = (int)(($l10 < -6917529027641081856));
$l10 = ($l4) ? ((__shru64($l10, 56)) & 31) : $t461;
F97::run(($l3 + 1656) & 0xFFFFFFFF, $l10);
$t462 = __loadI32($l9);
$l4 = ($l4) ? $l9 : $t462;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t463 = ($l10 === 0);
if ($t463) { break 2; }
do {
do {
$t464 = __loadI328U($l4);
$l9 = $t464;
$t465 = (((($l9 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t465) { break 1; }
$t466 = ((((($l9 & 4294967263) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t466) { break 1; }
$l13 = $l9 & 255;
$t467 = ($l13 === 95);
if ($t467) { break 1; }
$t468 = ($l13 !== 45);
if ($t468) { break 2; }
} while (false);
F99::run(($l3 + 1656) & 0xFFFFFFFF, $l9);
} while (false);
$l10 = __add64($l10, -1);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F267::run(($l3 + 48) & 0xFFFFFFFF, ($l3 + 1656) & 0xFFFFFFFF);
__storeI32($l3 + 1580, 0);
$t469 = __loadI64($l3 + 64);
$l10 = $t469;
__storeI64($l3 + 1592, $l10);
$t470 = __loadI64($l3 + 56);
$l14 = $t470;
__storeI64($l3 + 1584, $l14);
$t471 = __loadI32($l3 + 48);
$l9 = $t471;
__storeI32($l3 + 1576, $l9);
do {
$t472 = (((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $l14) !== 0);
if ($t472) { break 1; }
$l4 = (int)(($l10 < 1));
$l9 = 1051125;
$l14 = 13;
$l10 = 0;
$t473 = $l4;
if ($t473) { break 1; }
F64::run(($l3 + 1576) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 840, $l10);
__storeI64($l3 + 832, $l14);
__storeI32($l3 + 828, 0);
__storeI32($l3 + 824, $l9);
$t474 = __loadI32($l22 + 1600);
$l9 = $t474;
$t475 = __loadI32($l22 + 1168);
$l4 = $t475;
$l10 = 6;
F97::run(($l3 + 1632) & 0xFFFFFFFF, 6);
$l9 = ((__mul32($l9, 2654435761)) ^ (__mul32($l4, 40503))) ^ 1513888638;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t476 = ($l10 === 0);
if ($t476) { break 2; }
$l4 = __divu($l9, 26);
F99::run(($l3 + 1632) & 0xFFFFFFFF, ((((__mul32($l4, 230)) + $l9) & 0xFFFFFFFF) + 65) & 0xFFFFFFFF);
$l9 = ($l4 ^ ($l9 >> (5 & 31))) ^ 2654435769;
$l10 = __add64($l10, -1);
continue 1;
}
} while (false);
F267::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 1632) & 0xFFFFFFFF);
$t477 = __loadI32($l3 + 24);
$l9 = $t477;
$t478 = __loadI64($l3 + 32);
$l10 = $t478;
$t479 = __loadI64($l3 + 40);
$l14 = $t479;
__storeI64($l19, 0);
__storeI64($l19 + 8, 0);
__storeI32($l19 + 16, 0);
__storeI32($l3 + 804, 0);
__storeI32($l3 + 776, 1097345);
__storeI64($l3 + 816, $l14);
__storeI64($l3 + 808, $l10);
__storeI32($l3 + 800, $l9);
F193::run(($l3 + 800) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF);
do {
$t480 = __loadI64($l3 + 816);
$t481 = ($t480 < 1);
if ($t481) { break 1; }
F64::run(($l3 + 800) & 0xFFFFFFFF);
} while (false);
F188::run(($l3 + 776) & 0xFFFFFFFF, 1088766, 1, 491623999);
F193::run(($l3 + 824) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF);
do {
$t482 = __loadI64($l3 + 840);
$t483 = ($t482 < 1);
if ($t483) { break 1; }
F64::run(($l3 + 824) & 0xFFFFFFFF);
} while (false);
$t484 = __loadI32($l22 + 1304);
$t485 = __loadI64($l22 + 1312);
$l10 = $t485;
$t486 = __loadI32($l22 + 1328);
$t487 = __loadI64($l22 + 1336);
$l14 = $t487;
F664::run($l3, (($l10 === 0)) ? 1298624 : $t484, $l10, (($l14 === 0)) ? 1298624 : $t486, $l14);
$t488 = __loadI32($l22 + 1600);
$l9 = $t488;
$t489 = __loadI32($l3);
$l4 = $t489;
$t490 = __loadI64($l3 + 8);
$l10 = $t490;
$t491 = __loadI64($l3 + 16);
$l14 = $t491;
__copy($__bloodpdfEngineM, ($l3 + 392) & 0xFFFFFFFF, $l22, 40);
$t492 = __loadI64($l11 + 16);
__storeI64($l7 + 16, $t492);
$t493 = __loadI64($l11 + 8);
__storeI64($l7 + 8, $t493);
$t494 = __loadI64($l11);
__storeI64($l7, $t494);
F665::run($l7);
__storeI64($l17, 0);
__storeI64($l17 + 8, 0);
__storeI32($l17 + 16, 0);
$t495 = __loadI64($l3 + 776);
__storeI64($l18, $t495);
$t496 = __loadI64($l3 + 784);
__storeI64($l18 + 8, $t496);
$t497 = __loadI64($l3 + 792);
__storeI64($l18 + 16, $t497);
$t498 = __loadI64($l3 + 872);
__storeI64($l16, $t498);
$t499 = __loadI64($l3 + 880);
__storeI64($l16 + 8, $t499);
$t500 = __loadI64($l3 + 888);
__storeI64($l16 + 16, $t500);
__storeI32($l3 + 576, $l9);
__storeI328($l3 + 580, 1);
__storeI32($l3 + 456, 1097345);
$t501 = __loadI64($l3 + 864);
__storeI64($l15 + 16, $t501);
$t502 = __loadI64($l3 + 856);
__storeI64($l15 + 8, $t502);
$t503 = __loadI64($l3 + 848);
__storeI64($l15, $t503);
__storeI64($l3 + 568, $l14);
__storeI64($l3 + 560, $l10);
__storeI32($l3 + 556, 0);
__storeI32($l3 + 552, $l4);
$t504 = F68::run(($l3 + 920) & 0xFFFFFFFF, 192, 491623999);
__copy($__bloodpdfEngineM, $t504, ($l3 + 392) & 0xFFFFFFFF, 192);
$l10 = $l21;
continue 2;
} while (false);
break;
}
F48::run(245811999, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(245811999, 7);
throw new \RuntimeException('wasm trap: unreachable');
}
}
