<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1521 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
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
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l15 = ($__bloodpdfEngineG0 - 2224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l15;
__storeI64($l15 + 1168, 0);
__storeI64($l15 + 1160, 0);
__storeI64($l15 + 1152, 0);
__storeI64($l15 + 1128, 0);
__storeI64($l15 + 1136, 0);
__storeI64($l15 + 1144, 0);
do {
do {
$t0 = __loadF64($l2 + 16);
$l16 = $t0;
$t1 = ($l16 <= (1.0E-9));
if ($t1) { break 1; }
$t2 = __loadF64($l2 + 24);
$l17 = $t2;
$t3 = ($l17 <= (1.0E-9));
if ($t3) { break 1; }
do {
$t4 = ($l11 > 15);
if ($t4) { break 1; }
$t5 = __loadI64($l6 + 312);
$t6 = __ltu64(3, $t5);
if ($t6) { break 1; }
$l18 = ($l6 + 304) & 0xFFFFFFFF;
$l19 = 0;
F75::run(($l15 + 320) & 0xFFFFFFFF, 0, 0, 0, 4, 1205552715);
$t7 = __loadI64($l15 + 328);
$l20 = $t7;
$t8 = __loadI32($l15 + 320);
$l21 = $t8;
__storeI32($l21, $l1);
__storeI64($l15 + 2208, 1);
__storeI32($l15 + 2204, 0);
__storeI64($l15 + 2216, $l20);
__storeI32($l15 + 2200, $l21);
$l22 = ($l15 + 2176) & 0xFFFFFFFF;
$l23 = $l1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l19 === 8);
if ($t9) { break 2; }
F1885::run(($l15 + 2168) & 0xFFFFFFFF, $l0, $l23);
$t10 = __loadI328U($l15 + 2168);
$t11 = ($t10 === 0);
if ($t11) { break 2; }
$t12 = __loadI64($l15 + 2192);
$l24 = $t12;
$t13 = F1517::run($l0, $l6, 4, $l22);
$l20 = $t13;
do {
$t14 = ($l24 < 1);
if ($t14) { break 1; }
F64::run($l22);
} while (false);
$t15 = (($l20 & 255) !== 1);
if ($t15) { break 2; }
$l19 = __add64($l19, 1);
$l23 = ((__shru64($l20, 32)) & 0xFFFFFFFF);
$l20 = -1;
$t16 = __loadI64($l15 + 2208);
$l24 = $t16;
$t17 = __loadI32($l15 + 2200);
$l25 = $t17;
$l21 = $l25;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = __add64($l20, 1);
$t18 = ($l24 === $l20);
if ($t18) { break 2; }
$t19 = __loadI32($l21);
$l26 = $t19;
$l21 = ($l21 + 4) & 0xFFFFFFFF;
$t20 = ($l26 !== $l23);
if ($t20) { continue 1; }
break 5;
}
} while (false);
$t21 = F74::run(($l15 + 2200) & 0xFFFFFFFF, 4, 1205552715);
__storeI32($t21, $l23);
continue 1;
}
} while (false);
$t22 = __loadI32($l15 + 2200);
$l25 = $t22;
$t23 = __loadI64($l15 + 2208);
$l24 = $t23;
} while (false);
__storeI328($l15 + 2128, 0);
$l22 = (($l24 === 0)) ? 1298624 : $l25;
$l20 = 0;
$l26 = 4294967295;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = ($l25 + (((($l20 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l24 === $l20);
if ($t24) { break 2; }
$t25 = __loadI32($l21);
$l23 = $t25;
do {
$t26 = __loadI328U($l15 + 2128);
$t27 = $t26;
if ($t27) { break 1; }
F1945::run(($l15 + 2128) & 0xFFFFFFFF, $l0, $l23);
} while (false);
$l20 = __add64($l20, 1);
$l21 = ($l21 + 4) & 0xFFFFFFFF;
$t28 = ($l26 !== 4294967295);
if ($t28) { continue 1; }
break;
}
$l21 = 4294967295;
do {
$t29 = __loadI64($l0 + 152);
$l19 = $t29;
$t30 = !__ltu64($l23, $l19);
if ($t30) { break 1; }
$t31 = __loadI32($l0 + 144);
$t32 = __loadI32((((($t31 + (__mul32($l23, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l21 = $t32;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = 4294967295;
$t33 = ($l21 === 4294967295);
if ($t33) { continue 3; }
$t34 = !__ltu64($l21, $l19);
if ($t34) { break 4; }
do {
$t35 = __loadI32($l0 + 144);
$l21 = ($t35 + (__mul32($l21, 28))) & 0xFFFFFFFF;
$t36 = __loadI328U((($l21 + 26) & 0xFFFFFFFF));
$t37 = ($t36 !== 1);
if ($t37) { break 1; }
$l26 = $l23;
continue 4;
} while (false);
$t38 = __loadI32((($l21 + 8) & 0xFFFFFFFF));
$l21 = $t38;
continue 1;
}
} while (false);
break;
}
do {
$t39 = ($l26 !== 4294967295);
if ($t39) { break 1; }
do {
$t40 = __loadI64($l15 + 2216);
$t41 = ($t40 === 0);
if ($t41) { break 1; }
F85::run($l25);
} while (false);
$l21 = 1;
$t42 = __loadI64($l4 + 16);
$t43 = ($t42 === 0);
if ($t43) { break 7; }
$t44 = __loadI6432U($l4);
F85::run($t44);
break 7;
} while (false);
$t45 = __loadI64($l6 + 312);
$l27 = $t45;
$l20 = __add64($l27, 1);
$t46 = __loadI32($l6 + 304);
$l21 = $t46;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = __add64($l20, -1);
$t47 = ($l20 === 0);
if ($t47) { break 2; }
$t48 = __loadI32($l21);
$l23 = $t48;
$l21 = ($l21 + 4) & 0xFFFFFFFF;
$t49 = ($l23 !== $l26);
if ($t49) { continue 1; }
break;
}
do {
$t50 = __loadI64($l15 + 2216);
$t51 = ($t50 === 0);
if ($t51) { break 1; }
F85::run($l25);
} while (false);
$l21 = 1;
$t52 = __loadI64($l4 + 16);
$t53 = ($t52 === 0);
if ($t53) { break 7; }
$t54 = __loadI6432U($l4);
F85::run($t54);
break 7;
} while (false);
F2188::run(($l15 + 296) & 0xFFFFFFFF, $l0, $l22, $l24, 1231640);
$t55 = __loadI64($l15 + 312);
__storeI64($l15 + 1312, $t55);
$t56 = __loadI64($l15 + 304);
__storeI64($l15 + 1304, $t56);
$t57 = __loadI64($l15 + 296);
__storeI64($l15 + 1296, $t57);
F65::run(($l15 + 272) & 0xFFFFFFFF, ($l15 + 1296) & 0xFFFFFFFF);
$t58 = __loadI64($l15 + 288);
$l19 = $t58;
__storeI64($l15 + 1288, $l19);
$t59 = __loadI64($l15 + 280);
__storeI64($l15 + 1280, $t59);
$t60 = __loadI64($l15 + 272);
__storeI64($l15 + 1272, $t60);
do {
$t61 = __loadI64($l15 + 1312);
$t62 = ($t61 < 1);
if ($t62) { break 1; }
F64::run(($l15 + 1296) & 0xFFFFFFFF);
} while (false);
F1706::run(($l15 + 248) & 0xFFFFFFFF, ($l15 + 1272) & 0xFFFFFFFF);
$l21 = 0;
__storeI32($l15 + 908, 0);
$t63 = __loadI64($l15 + 264);
$l20 = $t63;
__storeI64($l15 + 920, $l20);
$t64 = __loadI64($l15 + 256);
$l28 = $t64;
__storeI64($l15 + 912, $l28);
$t65 = __loadI32($l15 + 248);
$l23 = $t65;
__storeI32($l15 + 904, $l23);
do {
$t66 = ($l19 < 1);
if ($t66) { break 1; }
F64::run(($l15 + 1272) & 0xFFFFFFFF);
} while (false);
do {
$l29 = (int)(($l20 < -6917529027641081856));
$t67 = ((($l29) ? ((__shru64($l20, 56)) & 31) : $l28) !== 14);
if ($t67) { break 1; }
$t68 = F21::run(($l29) ? (($l15 + 904) & 0xFFFFFFFF) : $l23, 1057747, 14);
$l21 = (int)(($t68 === 0));
} while (false);
do {
$t69 = ($l20 < 1);
if ($t69) { break 1; }
F64::run(($l15 + 904) & 0xFFFFFFFF);
} while (false);
$t70 = __loadF64($l0 + 264);
$l30 = $t70;
$t71 = __loadF64($l5 + 440);
$l31 = $t71;
F2188::run(($l15 + 224) & 0xFFFFFFFF, $l0, $l22, $l24, 1243896);
$t72 = __loadI64($l15 + 240);
__storeI64($l15 + 1264, $t72);
$t73 = __loadI64($l15 + 232);
__storeI64($l15 + 1256, $t73);
$t74 = __loadI64($l15 + 224);
__storeI64($l15 + 1248, $t74);
$t75 = __loadF64($l2);
$t76 = F2189::run(($l15 + 1248) & 0xFFFFFFFF, $l21, $l8, $t75, $l16, $l31, $l30);
$l32 = $t76;
do {
$t77 = __loadI64($l15 + 1264);
$t78 = ($t77 < 1);
if ($t78) { break 1; }
F64::run(($l15 + 1248) & 0xFFFFFFFF);
} while (false);
F2188::run(($l15 + 200) & 0xFFFFFFFF, $l0, $l22, $l24, 1243968);
$t79 = __loadI64($l15 + 216);
__storeI64($l15 + 1240, $t79);
$t80 = __loadI64($l15 + 208);
__storeI64($l15 + 1232, $t80);
$t81 = __loadI64($l15 + 200);
__storeI64($l15 + 1224, $t81);
$t82 = __loadF64($l2 + 8);
$t83 = F2189::run(($l15 + 1224) & 0xFFFFFFFF, $l21, $l9, $t82, $l17, $l31, $l30);
$l33 = $t83;
do {
$t84 = __loadI64($l15 + 1240);
$t85 = ($t84 < 1);
if ($t85) { break 1; }
F64::run(($l15 + 1224) & 0xFFFFFFFF);
} while (false);
F2188::run(($l15 + 176) & 0xFFFFFFFF, $l0, $l22, $l24, 1246968);
$t86 = __loadI64($l15 + 192);
__storeI64($l15 + 1216, $t86);
$t87 = __loadI64($l15 + 184);
__storeI64($l15 + 1208, $t87);
$t88 = __loadI64($l15 + 176);
__storeI64($l15 + 1200, $t88);
$t89 = F2189::run(($l15 + 1200) & 0xFFFFFFFF, $l21, $l8, 0.0, $l16, $l31, $l30);
$l8 = $t89;
do {
$t90 = __loadI64($l15 + 1216);
$t91 = ($t90 < 1);
if ($t91) { break 1; }
F64::run(($l15 + 1200) & 0xFFFFFFFF);
} while (false);
F2188::run(($l15 + 152) & 0xFFFFFFFF, $l0, $l22, $l24, 1240288);
$t92 = __loadI64($l15 + 168);
__storeI64($l15 + 1192, $t92);
$t93 = __loadI64($l15 + 160);
__storeI64($l15 + 1184, $t93);
$t94 = __loadI64($l15 + 152);
__storeI64($l15 + 1176, $t94);
$t95 = F2189::run(($l15 + 1176) & 0xFFFFFFFF, $l21, $l9, 0.0, $l17, $l31, $l30);
$l9 = $t95;
do {
$t96 = __loadI64($l15 + 1192);
$t97 = ($t96 < 1);
if ($t97) { break 1; }
F64::run(($l15 + 1176) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t98 = ($l8 <= (1.0E-6));
if ($t98) { break 1; }
$t99 = ($l9 <= (1.0E-6));
if ($t99) { break 1; }
F2188::run(($l15 + 128) & 0xFFFFFFFF, $l0, $l22, $l24, 1231592);
$t100 = __loadI64($l15 + 144);
$l20 = $t100;
__storeI64($l15 + 2120, $l20);
$t101 = __loadI64($l15 + 136);
$l19 = $t101;
__storeI64($l15 + 2112, $l19);
$t102 = __loadI64($l15 + 128);
__storeI64($l15 + 2104, $t102);
$l28 = (__shru64($l20, 56)) & 31;
$t103 = (((($l20 < -6917529027641081856)) ? $l28 : $l19) === 0);
if ($t103) { break 2; }
F1855::run(($l15 + 2056) & 0xFFFFFFFF, ($l15 + 2104) & 0xFFFFFFFF);
$t104 = __loadI64($l15 + 2120);
$l20 = $t104;
$l28 = (__shru64($l20, 56)) & 31;
$t105 = __loadI64($l15 + 2112);
$l19 = $t105;
break 3;
} while (false);
do {
$t106 = __loadI64($l15 + 2216);
$t107 = ($t106 === 0);
if ($t107) { break 1; }
F85::run($l25);
} while (false);
$l21 = 1;
$t108 = __loadI64($l4 + 16);
$t109 = ($t108 === 0);
if ($t109) { break 8; }
$t110 = __loadI6432U($l4);
F85::run($t110);
break 8;
} while (false);
__fill($__bloodpdfEngineM, ($l15 + 2064) & 0xFFFFFFFF, 0, 40);
__storeI64($l15 + 2080, 4607182418800017408);
__storeI64($l15 + 2056, 4607182418800017408);
} while (false);
$t111 = __loadI64($l3 + 24);
__storeI64($l15 + 2048, $t111);
$t112 = __loadI64($l3 + 16);
__storeI64($l15 + 2040, $t112);
$t113 = __loadI64($l3 + 8);
__storeI64($l15 + 2032, $t113);
$t114 = __loadI64($l3);
__storeI64($l15 + 2024, $t114);
$l19 = (($l20 < -6917529027641081856)) ? $l28 : $l19;
do {
$t115 = ($l20 < 1);
if ($t115) { break 1; }
F64::run(($l15 + 2104) & 0xFFFFFFFF);
} while (false);
$l28 = 0;
do {
do {
$t116 = ($l19 === 0);
if ($t116) { break 1; }
F855::run(($l15 + 336) & 0xFFFFFFFF, ($l15 + 2056) & 0xFFFFFFFF);
$t117 = __loadI328U($l15 + 336);
$t118 = ($t117 !== 1);
if ($t118) { break 1; }
__copy($__bloodpdfEngineM, ($l15 + 1976) & 0xFFFFFFFF, ($l15 + 344) & 0xFFFFFFFF, 48);
$t119 = __loadF64($l3);
$t120 = __loadF64($l3 + 8);
$t121 = __loadF64($l3 + 16);
$t122 = __loadF64($l3 + 24);
F1516::run(($l15 + 1152) & 0xFFFFFFFF, $t119, $t120, $t121, $t122, 0.0, 0.0);
$t123 = __loadI32($l15 + 1152);
$l21 = $t123;
$t124 = __loadI64($l15 + 1160);
$l20 = $t124;
F1520::run(($l15 + 1128) & 0xFFFFFFFF, (($l20 === 0)) ? 1298624 : $l21, $l20, ($l15 + 1976) & 0xFFFFFFFF);
$t125 = __loadI32($l15 + 1128);
$l2 = $t125;
$t126 = __loadI64($l15 + 1136);
$l20 = $t126;
F1883::run(($l15 + 2024) & 0xFFFFFFFF, (($l20 === 0)) ? 1298624 : $l2, $l20);
$l34 = $l21;
$l28 = $l2;
break 2;
} while (false);
$l34 = 0;
} while (false);
$t127 = __loadF64($l15 + 2040);
$l30 = $t127;
$t128 = __loadF64($l15 + 2048);
$l35 = $t128;
$t129 = __loadF64($l15 + 2032);
$l36 = $t129;
do {
do {
$t130 = __loadF64($l15 + 2024);
$l31 = $t130;
$l37 = \floor((__fdiv(($l31 - $l32), $l8)));
$t131 = F2190::run($l37);
$t132 = (($t131 & 1) === 0);
if ($t132) { break 1; }
$l30 = \ceil((__fdiv((($l31 + $l30) - $l32), $l8)));
$t133 = F2190::run($l30);
$t134 = (($t133 & 1) === 0);
if ($t134) { break 1; }
$l31 = \floor((__fdiv(($l36 - $l33), $l9)));
$t135 = F2190::run($l31);
$t136 = (($t135 & 1) === 0);
if ($t136) { break 1; }
$l36 = \ceil((__fdiv((($l36 + $l35) - $l33), $l9)));
$t137 = F2190::run($l36);
$t138 = $t137 & 1;
if ($t138) { break 2; }
} while (false);
do {
$t139 = __loadI64($l15 + 2216);
$t140 = ($t139 === 0);
if ($t140) { break 1; }
F85::run($l25);
} while (false);
do {
$t141 = __loadI64($l4 + 16);
$t142 = ($t141 === 0);
if ($t142) { break 1; }
$t143 = __loadI6432U($l4);
F85::run($t143);
} while (false);
do {
$t144 = __loadI64($l15 + 1168);
$t145 = ($t144 === 0);
if ($t145) { break 1; }
F85::run($l34);
} while (false);
$l21 = 0;
$t146 = __loadI64($l15 + 1144);
$t147 = ($t146 === 0);
if ($t147) { break 7; }
break 4;
} while (false);
do {
do {
do {
$l35 = $l30 - $l37;
$t148 = ($l35 <= (0.0));
if ($t148) { break 1; }
$l38 = $l36 - $l31;
$t149 = ($l38 <= (0.0));
if ($t149) { break 1; }
$t150 = (($l35 * $l38) > $l14);
if ($t150) { break 1; }
$t151 = __loadI328U($l15 + 2128);
$t152 = ($t151 !== 1);
if ($t152) { break 2; }
$t153 = __loadF64($l15 + 2160);
$l14 = $t153;
$t154 = __loadF64($l15 + 2152);
$l17 = $t154;
$t155 = __loadF64($l15 + 2144);
$l16 = $t155;
$t156 = __loadF64($l15 + 2136);
$l35 = $t156;
__storeI64($l15 + 1104, 0);
__storeI64($l15 + 1096, 0);
__storeF64($l15 + 1120, $l9);
__storeF64($l15 + 1112, $l8);
F2188::run(($l15 + 32) & 0xFFFFFFFF, $l0, $l22, $l24, 1231472);
$t157 = __loadI64($l15 + 48);
__storeI64($l15 + 1088, $t157);
$t158 = __loadI64($l15 + 40);
__storeI64($l15 + 1080, $t158);
$t159 = __loadI64($l15 + 32);
__storeI64($l15 + 1072, $t159);
do {
$t160 = __loadI64($l15 + 2216);
$t161 = ($t160 === 0);
if ($t161) { break 1; }
F85::run($l25);
} while (false);
F2164::run(($l15 + 1912) & 0xFFFFFFFF, $l35, $l16, $l17, $l14, ($l15 + 1096) & 0xFFFFFFFF, ($l15 + 1072) & 0xFFFFFFFF);
do {
$t162 = __loadI64($l15 + 1088);
$t163 = ($t162 < 1);
if ($t163) { break 1; }
F64::run(($l15 + 1072) & 0xFFFFFFFF);
} while (false);
__storeF64($l15 + 1968, $l14);
__storeF64($l15 + 1960, $l17);
break 3;
} while (false);
do {
$t164 = __loadI64($l15 + 2216);
$t165 = ($t164 === 0);
if ($t165) { break 1; }
F85::run($l25);
} while (false);
do {
$t166 = __loadI64($l4 + 16);
$t167 = ($t166 === 0);
if ($t167) { break 1; }
$t168 = __loadI6432U($l4);
F85::run($t168);
} while (false);
do {
$t169 = __loadI64($l15 + 1168);
$t170 = ($t169 === 0);
if ($t170) { break 1; }
F85::run($l34);
} while (false);
$l21 = 0;
$t171 = __loadI64($l15 + 1144);
$t172 = ($t171 === 0);
if ($t172) { break 8; }
break 5;
} while (false);
F2188::run(($l15 + 104) & 0xFFFFFFFF, $l0, $l22, $l24, 1231136);
$t173 = __loadI64($l15 + 120);
__storeI64($l15 + 1064, $t173);
$t174 = __loadI64($l15 + 112);
__storeI64($l15 + 1056, $t174);
$t175 = __loadI64($l15 + 104);
__storeI64($l15 + 1048, $t175);
do {
$t176 = __loadI64($l15 + 2216);
$t177 = ($t176 === 0);
if ($t177) { break 1; }
F85::run($l25);
} while (false);
F65::run(($l15 + 80) & 0xFFFFFFFF, ($l15 + 1048) & 0xFFFFFFFF);
$t178 = __loadI64($l15 + 96);
$l24 = $t178;
__storeI64($l15 + 1040, $l24);
$t179 = __loadI64($l15 + 88);
__storeI64($l15 + 1032, $t179);
$t180 = __loadI64($l15 + 80);
__storeI64($l15 + 1024, $t180);
do {
$t181 = __loadI64($l15 + 1064);
$t182 = ($t181 < 1);
if ($t182) { break 1; }
F64::run(($l15 + 1048) & 0xFFFFFFFF);
} while (false);
F1706::run(($l15 + 56) & 0xFFFFFFFF, ($l15 + 1024) & 0xFFFFFFFF);
$l21 = 0;
__storeI32($l15 + 884, 0);
$t183 = __loadI64($l15 + 72);
$l20 = $t183;
__storeI64($l15 + 896, $l20);
$t184 = __loadI64($l15 + 64);
$l19 = $t184;
__storeI64($l15 + 888, $l19);
$t185 = __loadI32($l15 + 56);
$l2 = $t185;
__storeI32($l15 + 880, $l2);
do {
$t186 = ($l24 < 1);
if ($t186) { break 1; }
F64::run(($l15 + 1024) & 0xFFFFFFFF);
} while (false);
do {
$l23 = (int)(($l20 < -6917529027641081856));
$t187 = ((($l23) ? ((__shru64($l20, 56)) & 31) : $l19) !== 17);
if ($t187) { break 1; }
$t188 = F21::run(($l23) ? (($l15 + 880) & 0xFFFFFFFF) : $l2, 1050228, 17);
$l21 = (int)(($t188 === 0));
} while (false);
do {
$t189 = ($l20 < 1);
if ($t189) { break 1; }
F64::run(($l15 + 880) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l15 + 1920) & 0xFFFFFFFF, 0, 40);
do {
$t190 = ($l21 === 0);
if ($t190) { break 1; }
__storeI64($l15 + 1968, 4607182418800017408);
__storeI64($l15 + 1960, 4607182418800017408);
__storeF64($l15 + 1936, $l17);
__storeF64($l15 + 1912, $l16);
$l14 = 1.0;
$l17 = 1.0;
break 2;
} while (false);
__storeF64($l15 + 1968, $l9);
__storeF64($l15 + 1960, $l8);
__storeI64($l15 + 1936, 4607182418800017408);
__storeI64($l15 + 1912, 4607182418800017408);
$l14 = $l9;
$l17 = $l8;
} while (false);
F2172::run(($l15 + 8) & 0xFFFFFFFF, $l0, $l1, 1231352, 1231616);
__storeI32($l15 + 860, 0);
$t191 = __loadI64($l15 + 24);
$l20 = $t191;
__storeI64($l15 + 872, $l20);
$t192 = __loadI64($l15 + 16);
$l24 = $t192;
__storeI64($l15 + 864, $l24);
$t193 = __loadI32($l15 + 8);
$l21 = $t193;
__storeI32($l15 + 856, $l21);
$l23 = 1;
do {
$l2 = (int)(($l20 < -6917529027641081856));
$t194 = ((($l2) ? ((__shru64($l20, 56)) & 31) : $l24) !== 7);
if ($t194) { break 1; }
$t195 = F21::run(($l2) ? (($l15 + 856) & 0xFFFFFFFF) : $l21, 1058541, 7);
$l23 = (int)(($t195 !== 0));
} while (false);
do {
$t196 = ($l20 < 1);
if ($t196) { break 1; }
F64::run(($l15 + 856) & 0xFFFFFFFF);
} while (false);
do {
$t197 = (((int)(($l10 < (0.999)))) === 0);
if ($t197) { break 1; }
F1797::run($l13, $l10);
} while (false);
$t198 = __loadI328U($l5 + 481);
F1806::run($l13, $l4, $t198);
F1397::run(($l15 + 1864) & 0xFFFFFFFF, $l5, ($l15 + 2056) & 0xFFFFFFFF);
$t199 = F74::run($l18, 4, 1205552715);
__storeI32($t199, $l26);
$t200 = __loadI32($l6 + 344);
$l1 = $t200;
$t201 = __loadI32($l6 + 336);
$l3 = $t201;
$l21 = $l3;
do {
$l4 = (int)(($l27 !== 0));
$t202 = $l4;
if ($t202) { break 1; }
$t203 = __loadI32($l6 + 348);
$l21 = $t203;
__storeI32($l6 + 336, $l21);
$t204 = __loadI32($l6 + 352);
__storeI32($l6 + 344, $t204);
} while (false);
$l39 = __sat_s64($l36);
$l24 = __sat_s64($l31);
$l19 = __sat_s64($l30);
$l40 = __sat_s64($l37);
$t205 = __loadI32($l6 + 340);
$l25 = $t205;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l2 = ($l15 + 984) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t206 = ($l24 >= $l39);
if ($t206) { break 2; }
$t207 = ($l21 > 65535);
if ($t207) { break 2; }
$l16 = $l33 + ($l9 * ((float)$l24));
$l20 = $l40;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t208 = ($l20 >= $l19);
if ($t208) { break 2; }
$t209 = ($l21 > 65535);
if ($t209) { break 2; }
do {
$t210 = $l4;
if ($t210) { break 1; }
__storeI32($l6 + 340, 0);
} while (false);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
__storeF64($l15 + 1016, $l16);
__storeI64($l15 + 1000, 4607182418800017408);
__storeI64($l15 + 976, 4607182418800017408);
__storeF64($l15 + 1008, $l32 + ($l8 * ((float)$l20)));
F1397::run(($l15 + 1816) & 0xFFFFFFFF, ($l15 + 1864) & 0xFFFFFFFF, ($l15 + 976) & 0xFFFFFFFF);
do {
do {
$t211 = ($l23 === 0);
if ($t211) { break 1; }
$t212 = __loadI64($l13 + 8);
$l41 = $t212;
F2174::run(($l15 + 832) & 0xFFFFFFFF, 0.0, 0.0, $l8, $l9, ($l15 + 1816) & 0xFFFFFFFF);
F1806::run($l13, ($l15 + 832) & 0xFFFFFFFF, 0);
F1397::run(($l15 + 336) & 0xFFFFFFFF, ($l15 + 1816) & 0xFFFFFFFF, ($l15 + 1912) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l15 + 928) & 0xFFFFFFFF, ($l15 + 336) & 0xFFFFFFFF, 48);
$t213 = __loadI32($l5 + 474);
F1519::run(($l15 + 336) & 0xFFFFFFFF, ($l15 + 928) & 0xFFFFFFFF, $t213);
__copy($__bloodpdfEngineM, ($l15 + 1320) & 0xFFFFFFFF, ($l15 + 336) & 0xFFFFFFFF, 496);
F2166::run($l0, $l26, ($l15 + 1320) & 0xFFFFFFFF, $l17, $l14, $l6, $l7, $l11, $l12, $l13);
F1522::run(($l15 + 1320) & 0xFFFFFFFF);
F2191::run($l13, $l41, ($l15 + 1816) & 0xFFFFFFFF, $l8, $l9);
break 2;
} while (false);
F1397::run(($l15 + 336) & 0xFFFFFFFF, ($l15 + 1816) & 0xFFFFFFFF, ($l15 + 1912) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l15 + 928) & 0xFFFFFFFF, ($l15 + 336) & 0xFFFFFFFF, 48);
$t214 = __loadI32($l5 + 474);
F1519::run(($l15 + 336) & 0xFFFFFFFF, ($l15 + 928) & 0xFFFFFFFF, $t214);
__copy($__bloodpdfEngineM, ($l15 + 1320) & 0xFFFFFFFF, ($l15 + 336) & 0xFFFFFFFF, 496);
F2166::run($l0, $l26, ($l15 + 1320) & 0xFFFFFFFF, $l17, $l14, $l6, $l7, $l11, $l12, $l13);
F1522::run(($l15 + 1320) & 0xFFFFFFFF);
} while (false);
$l20 = __add64($l20, 1);
$t215 = __loadI32($l6 + 336);
$l21 = $t215;
continue 1;
}
} while (false);
$l24 = __add64($l24, 1);
continue 1;
}
} while (false);
$t216 = __loadI64($l6 + 312);
$l20 = $t216;
$l24 = __add64($l20, -1);
$t217 = __ltu64($l20, $l24);
if ($t217) { break 2; }
do {
$t218 = !__ltu64($l24, $l20);
if ($t218) { break 1; }
__storeI64($l6 + 312, $l24);
} while (false);
do {
$t219 = ($l27 !== 0);
if ($t219) { break 1; }
__storeI32($l6 + 348, $l21);
__storeI32($l6 + 336, $l3);
__storeI32($l6 + 340, $l25);
$t220 = __loadI32($l6 + 344);
$l2 = $t220;
__storeI32($l6 + 344, $l1);
__storeI32($l6 + 352, $l2);
} while (false);
F1377::run($l13);
do {
$t221 = (((int)(($l10 < (0.999)))) === 0);
if ($t221) { break 1; }
F1803::run($l13);
} while (false);
do {
$t222 = __loadI64($l15 + 1168);
$t223 = ($t222 === 0);
if ($t223) { break 1; }
F85::run($l34);
} while (false);
$l21 = (int)(($l21 < 65536));
$t224 = __loadI64($l15 + 1144);
$t225 = ($t224 === 0);
if ($t225) { break 6; }
break 3;
} while (false);
F48::run(1861320752, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(602776357, 583);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l28);
break 3;
} while (false);
$l21 = 0;
$t226 = __loadI64($l4 + 16);
$t227 = ($t226 === 0);
if ($t227) { break 2; }
$t228 = __loadI6432U($l4);
F85::run($t228);
break 2;
} while (false);
$l21 = 1;
$t229 = __loadI64($l4 + 16);
$t230 = ($t229 === 0);
if ($t230) { break 1; }
$t231 = __loadI6432U($l4);
F85::run($t231);
} while (false);
$__bloodpdfEngineG0 = ($l15 + 2224) & 0xFFFFFFFF;
return $l21;
}
}
