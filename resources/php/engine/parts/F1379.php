<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1379 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l11 = ($__bloodpdfEngineG0 - 1680) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
do {
do {
$t0 = __loadI32($l0 + 3256);
$l12 = $t0;
$t1 = ($l12 >= 128);
if ($t1) { break 1; }
__storeI32($l0 + 3256, ($l12 + 1) & 0xFFFFFFFF);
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
do {
do {
do {
do {
do {
$t2 = __loadI64($l0 + 1512);
$l13 = $l3;
$t3 = !__ltu64($l13, $t2);
if ($t3) { break 1; }
$l12 = ($l0 + 1360) & 0xFFFFFFFF;
do {
do {
$t4 = __loadI32($l0 + 1504);
$l14 = ($t4 + (__mul32($l3, 28))) & 0xFFFFFFFF;
$t5 = __loadI328U($l14 + 26);
$l15 = $t5;
$t6 = ($l15 + 4294967294) & 0xFFFFFFFF;
if ($t6 === 0) { break 1; } elseif ($t6 === 1) { break 28; } else { break 2; }
} while (false);
$t7 = __loadI32($l14 + 20);
$l8 = $t7;
F1225::run(($l11 + 304) & 0xFFFFFFFF, $l12, $l3);
$t8 = __loadI64($l11 + 320);
$l16 = $t8;
__storeI64($l11 + 1584, $l16);
$t9 = __loadI64($l11 + 312);
__storeI64($l11 + 1576, $t9);
$t10 = __loadI64($l11 + 304);
__storeI64($l11 + 1568, $t10);
F1132::run(($l11 + 896) & 0xFFFFFFFF, $l0, $l1, $l4);
$t11 = __loadI64($l0 + 264);
$t12 = !__ltu64($l4, $t11);
if ($t12) { break 3; }
$t13 = __loadI32($l0 + 256);
$t14 = __loadF64($l11 + 896);
$t15 = __loadF64($l11 + 904);
$t16 = __loadF64($l11 + 912);
$t17 = __loadF64($l11 + 920);
F1133::run($l2, $l1, ($l11 + 1568) & 0xFFFFFFFF, ($t13 + (__mul32($l4, 2936))) & 0xFFFFFFFF, $l4, $l8, $l9, 0, 0, $t14, $t15, $t16, $t17, $l10);
$t18 = ($l16 < 1);
if ($t18) { break 27; }
F61::run(($l11 + 1568) & 0xFFFFFFFF);
break 27;
} while (false);
$t19 = __loadI328U($l14 + 27);
$l14 = $t19;
F189::run(($l11 + 280) & 0xFFFFFFFF, $l12, $l3);
$t20 = __loadI64($l11 + 296);
$l16 = $t20;
__storeI64($l11 + 888, $l16);
$t21 = __loadI64($l11 + 288);
$l17 = $t21;
__storeI64($l11 + 880, $l17);
$t22 = __loadI32($l11 + 284);
__storeI32($l11 + 876, $t22);
$t23 = __loadI32($l11 + 280);
$l18 = $t23;
__storeI32($l11 + 872, $l18);
do {
do {
$t24 = ($l15 !== 1);
if ($t24) { break 1; }
$t25 = F980::run(($l11 + 872) & 0xFFFFFFFF);
$t26 = (($t25 & 1) === 0);
if ($t26) { break 2; }
} while (false);
$t27 = ($l16 < 1);
if ($t27) { break 27; }
F61::run(($l11 + 872) & 0xFFFFFFFF);
break 27;
} while (false);
$l15 = 0;
do {
$t28 = __loadI64($l0 + 1344);
$t29 = !__ltu64($l13, $t28);
if ($t29) { break 1; }
$t30 = __loadI32($l0 + 1336);
$t31 = __loadI32((($t30 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t31;
} while (false);
$t32 = __loadI64($l0 + 264);
$l19 = $t32;
$l20 = $l15;
$t33 = !__ltu64($l20, $l19);
if ($t33) { break 3; }
do {
do {
do {
$t34 = __loadI32($l0 + 256);
$l21 = $t34;
$l22 = ($l21 + (__mul32($l15, 2936))) & 0xFFFFFFFF;
$t35 = __loadI328U($l22 + 2851);
$l23 = $t35;
$t36 = ($l23 + 4294967277) & 0xFFFFFFFF;
if ($t36 === 0) { break 2; } elseif ($t36 === 1) { break 1; } else { break 3; }
} while (false);
$t37 = ($l16 < 1);
if ($t37) { break 28; }
F61::run(($l11 + 872) & 0xFFFFFFFF);
break 28;
} while (false);
do {
$t38 = ($l16 < 1);
if ($t38) { break 1; }
F61::run(($l11 + 872) & 0xFFFFFFFF);
} while (false);
F938::run(($l11 + 256) & 0xFFFFFFFF, $l12, $l3, $l9);
$t39 = __loadI64($l11 + 272);
__storeI64($l11 + 1584, $t39);
$t40 = __loadI64($l11 + 264);
__storeI64($l11 + 1576, $t40);
$t41 = __loadI64($l11 + 256);
__storeI64($l11 + 1568, $t41);
$t42 = __loadI64($l0 + 264);
$t43 = !__ltu64($l20, $t42);
if ($t43) { break 5; }
$t44 = __loadI32($l0 + 256);
$t45 = F1380::run($l0, ($t44 + (__mul32($l15, 2936))) & 0xFFFFFFFF, $l3);
$l22 = $t45;
F145::run(($l11 + 240) & 0xFFFFFFFF, $l0, $l3);
do {
$t46 = __loadI648U($l11 + 240);
$t47 = ($t46 === 0);
if ($t47) { break 1; }
F1279::run($l0, $l1, $l2, $l3, $l15, 1, $l5, $l6, $l7, $l8, ($l11 + 1568) & 0xFFFFFFFF, $l10);
} while (false);
F1132::run(($l11 + 896) & 0xFFFFFFFF, $l0, $l1, $l4);
$l4 = 4294967295;
do {
$t48 = __loadI64($l0 + 1512);
$l16 = $t48;
$t49 = !__ltu64($l13, $l16);
if ($t49) { break 1; }
$t50 = __loadI32($l0 + 1504);
$t51 = __loadI32((($t50 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 4);
$l4 = $t51;
} while (false);
$t52 = __loadF64($l11 + 920);
$l24 = $t52;
$t53 = __loadF64($l11 + 912);
$l25 = $t53;
$t54 = __loadF64($l11 + 904);
$l26 = $t54;
$t55 = __loadF64($l11 + 896);
$l27 = $t55;
$l18 = __mul32($l15, 2936);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t56 = ($l4 === 4294967295);
if ($t56) { break 2; }
$l13 = $l4;
$t57 = !__ltu64($l13, $l16);
if ($t57) { break 8; }
do {
do {
$t58 = __loadI32($l0 + 1504);
$l14 = __mul32($l4, 28);
$l9 = ($t58 + $l14) & 0xFFFFFFFF;
$t59 = __loadI328U($l9 + 26);
$t60 = ($t59 !== 2);
if ($t60) { break 1; }
$t61 = __loadI32($l9 + 20);
$l9 = $t61;
F1225::run(($l11 + 216) & 0xFFFFFFFF, $l12, $l4);
$t62 = __loadI64($l11 + 232);
__storeI64($l11 + 1448, $t62);
$t63 = __loadI64($l11 + 224);
__storeI64($l11 + 1440, $t63);
$t64 = __loadI64($l11 + 216);
__storeI64($l11 + 1432, $t64);
$t65 = __loadI64($l0 + 264);
$t66 = !__ltu64($l20, $t65);
if ($t66) { break 11; }
$t67 = __loadI32($l0 + 256);
F1133::run($l2, $l1, ($l11 + 1432) & 0xFFFFFFFF, ($t67 + $l18) & 0xFFFFFFFF, $l15, $l9, ($l11 + 1568) & 0xFFFFFFFF, 0, 0, $l27, $l26, $l25, $l24, $l10);
$t68 = __loadI64($l11 + 1448);
$t69 = ($t68 < 1);
if ($t69) { break 2; }
F61::run(($l11 + 1432) & 0xFFFFFFFF);
break 2;
} while (false);
F1379::run($l0, $l1, $l2, $l4, $l15, $l5, $l6, $l7, $l8, ($l11 + 1568) & 0xFFFFFFFF, $l10);
} while (false);
$l4 = 4294967295;
$t70 = __loadI64($l0 + 1512);
$l16 = $t70;
$t71 = !__ltu64($l13, $l16);
if ($t71) { continue 1; }
$t72 = __loadI32($l0 + 1504);
$t73 = __loadI32((($t72 + $l14) & 0xFFFFFFFF) + 8);
$l4 = $t73;
continue 1;
}
} while (false);
F146::run(($l11 + 200) & 0xFFFFFFFF, $l0, $l3);
do {
do {
do {
$t74 = __loadI648U($l11 + 200);
$t75 = ($t74 === 0);
if ($t75) { break 1; }
F1279::run($l0, $l1, $l2, $l3, $l15, 0, $l5, $l6, $l7, $l8, ($l11 + 1568) & 0xFFFFFFFF, $l10);
$t76 = __loadI64($l11 + 1584);
$t77 = ($t76 >= 1);
if ($t77) { break 2; }
break 3;
} while (false);
$t78 = __loadI64($l11 + 1584);
$t79 = ($t78 < 1);
if ($t79) { break 2; }
} while (false);
F61::run(($l11 + 1568) & 0xFFFFFFFF);
} while (false);
F1214::run($l0, $l22);
break 27;
} while (false);
do {
do {
do {
$t80 = __loadI328U($l22 + 2852);
$t81 = ($t80 + 4294967294) & 0xFFFFFFFF;
if ($t81 === 0) { break 2; } elseif ($t81 === 1) { break 1; } else { break 3; }
} while (false);
do {
$t82 = ($l16 < 1);
if ($t82) { break 1; }
F61::run(($l11 + 872) & 0xFFFFFFFF);
} while (false);
$l4 = ((($l11 + 464) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l1 = 0;
do {
$t83 = __loadI64($l0 + 2960);
$l16 = $t83;
$t84 = ($l16 === 0);
if ($t84) { break 1; }
$t85 = __loadI32($l0 + 2952);
$t86 = __loadI32((((($t85 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l1 = $t86;
} while (false);
$t87 = __loadI64($l9 + 16);
__storeI64($l4 + 16, $t87);
$t88 = __loadI64($l9);
__storeI64($l4, $t88);
$t89 = __loadI64($l9 + 8);
__storeI64($l4 + 8, $t89);
__storeI328($l11 + 464, 0);
do {
do {
$t90 = __loadI64($l11 + 520);
$l16 = $t90;
$t91 = ($l16 > 0);
if ($t91) { break 1; }
$t92 = ($l16 !== -5764607523034234880);
if ($t92) { break 2; }
} while (false);
F179::run($l4);
} while (false);
__storeI32($l11 + 584, $l3);
__storeI32($l11 + 588, 0);
__storeI3216($l11 + 596, 0);
__storeI32($l11 + 528, 309776);
__fill($__bloodpdfEngineM, ($l11 + 532) & 0xFFFFFFFF, 0, 52);
__storeI32($l11 + 592, $l1);
$t93 = __loadI32($l0 + 2928);
$l3 = $t93;
do {
$t94 = __loadI64($l0 + 2936);
$l16 = $t94;
$t95 = __loadI64($l0 + 2944);
$l13 = $t95;
$t96 = __ltu64($l16, $l13);
if ($t96) { break 1; }
F68::run(($l11 + 168) & 0xFFFFFFFF, $l3, $l16, $l13, 136, 3654861445);
$t97 = __loadI32($l11 + 168);
$l3 = $t97;
$t98 = __loadI64($l11 + 176);
$l13 = $t98;
__storeI64($l0 + 2928, 0);
__storeI64($l0 + 2944, $l13);
__storeI32($l0 + 2928, $l3);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + (__mul32((($l16 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l11 + 464) & 0xFFFFFFFF, 136);
__storeI64($l0 + 2936, __add64($l16, 1));
break 28;
} while (false);
do {
$t99 = ($l16 < 1);
if ($t99) { break 1; }
F61::run(($l11 + 872) & 0xFFFFFFFF);
} while (false);
$l4 = ((($l11 + 328) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l1 = 0;
do {
$t100 = __loadI64($l0 + 2960);
$l16 = $t100;
$t101 = ($l16 === 0);
if ($t101) { break 1; }
$t102 = __loadI32($l0 + 2952);
$t103 = __loadI32((((($t102 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l1 = $t103;
} while (false);
$t104 = __loadI64($l9 + 16);
__storeI64($l4 + 16, $t104);
$t105 = __loadI64($l9);
__storeI64($l4, $t105);
$t106 = __loadI64($l9 + 8);
__storeI64($l4 + 8, $t106);
__storeI328($l11 + 328, 0);
do {
do {
$t107 = __loadI64($l11 + 384);
$l16 = $t107;
$t108 = ($l16 > 0);
if ($t108) { break 1; }
$t109 = ($l16 !== -5764607523034234880);
if ($t109) { break 2; }
} while (false);
F179::run($l4);
} while (false);
__storeI32($l11 + 448, $l3);
__storeI32($l11 + 452, 0);
__storeI3216($l11 + 460, 0);
__storeI32($l11 + 392, 309776);
__fill($__bloodpdfEngineM, ($l11 + 396) & 0xFFFFFFFF, 0, 52);
__storeI32($l11 + 456, $l1);
$t110 = __loadI32($l0 + 2904);
$l3 = $t110;
do {
$t111 = __loadI64($l0 + 2912);
$l16 = $t111;
$t112 = __loadI64($l0 + 2920);
$l13 = $t112;
$t113 = __ltu64($l16, $l13);
if ($t113) { break 1; }
F68::run(($l11 + 184) & 0xFFFFFFFF, $l3, $l16, $l13, 136, 3654861445);
$t114 = __loadI32($l11 + 184);
$l3 = $t114;
$t115 = __loadI64($l11 + 192);
$l13 = $t115;
__storeI64($l0 + 2904, 0);
__storeI64($l0 + 2920, $l13);
__storeI32($l0 + 2904, $l3);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + (__mul32((($l16 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l11 + 328) & 0xFFFFFFFF, 136);
__storeI64($l0 + 2912, __add64($l16, 1));
break 27;
} while (false);
do {
$t116 = __loadI328U($l22 + 2928);
$t117 = ($t116 !== 1);
if ($t117) { break 1; }
$t118 = __loadI328U($l0 + 3294);
$t119 = $t118;
if ($t119) { break 1; }
do {
$t120 = ($l16 < 1);
if ($t120) { break 1; }
F61::run(($l11 + 872) & 0xFFFFFFFF);
} while (false);
F1381::run($l0, $l1, $l2, $l3, $l15, $l4, $l5, $l9, $l10);
break 27;
} while (false);
do {
$t121 = __loadI64((($l22 + 2488) & 0xFFFFFFFF));
$l28 = $t121;
$t122 = __loadI64((($l22 + 2480) & 0xFFFFFFFF));
$t123 = (((($l28 < -6917529027641081856)) ? ((__shru64($l28, 56)) & 31) : $t122) === 0);
if ($t123) { break 1; }
$t124 = __loadI328U($l0 + 3295);
$t125 = $t124;
if ($t125) { break 1; }
do {
$t126 = ($l16 < 1);
if ($t126) { break 1; }
F61::run(($l11 + 872) & 0xFFFFFFFF);
} while (false);
$t127 = F1382::run($l0, $l1, $l3, $l15, $l9);
$l10 = $t127;
$t128 = __loadI64($l0 + 264);
$t129 = !__ltu64($l4, $t128);
if ($t129) { break 8; }
$t130 = __loadI32($l0 + 256);
$l3 = ($t130 + (__mul32($l4, 2936))) & 0xFFFFFFFF;
$t131 = __loadI32($l3 + 1848);
$t132 = __loadI64((($l3 + 1856) & 0xFFFFFFFF));
$t133 = __loadI3216U($l3 + 2828);
$t134 = __loadI328U($l3 + 2865);
$t135 = F158::run($l1, $t131, $t132, $t133, $t134, 100.0);
$l4 = $t135;
$t136 = __loadI64($l2 + 8);
$l16 = $t136;
__storeI64($l11 + 1580, 0);
__storeI32($l11 + 1576, 309776);
__storeI328($l11 + 1568, 0);
__storeI64($l11 + 1588, 0);
__storeI32($l11 + 1596, 0);
F1124::run(($l11 + 896) & 0xFFFFFFFF, $l3);
F1141::run($l2, ($l11 + 1568) & 0xFFFFFFFF, ($l11 + 896) & 0xFFFFFFFF, $l4, 0.0, 0.0, 0.0, 0.0, $l9);
$t137 = __loadI64($l2 + 8);
$l13 = $t137;
$t138 = !__ltu64($l16, $l13);
if ($t138) { break 9; }
$t139 = __loadI32($l2);
$l3 = $t139;
do {
$t140 = __loadI64($l2 + 16);
$t141 = ($t140 !== 0);
if ($t141) { break 1; }
__storeI64($l11 + 1568, 0);
__storeI64($l11 + 1584, 0);
__storeI64($l11 + 1576, $l13);
__storeI32($l11 + 1568, $l3);
F1137::run(($l11 + 1568) & 0xFFFFFFFF, $l13, $l13, 3654861445);
$t142 = __loadI32($l11 + 1568);
$l3 = $t142;
__storeI32($l2, $l3);
$t143 = __loadI64($l11 + 1576);
__storeI64($l2 + 8, $t143);
$t144 = __loadI64($l11 + 1584);
__storeI64($l2 + 16, $t144);
} while (false);
__storeI32((($l3 + (__mul32((($l16 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF) + 296, $l10);
break 27;
} while (false);
do {
$t145 = __loadI328U($l22 + 2901);
$l22 = $t145;
$t146 = ($l22 === 0);
if ($t146) { break 1; }
do {
$t147 = ($l16 < 1);
if ($t147) { break 1; }
F61::run(($l11 + 872) & 0xFFFFFFFF);
$t148 = __loadI64($l0 + 264);
$l19 = $t148;
$t149 = __loadI32($l0 + 256);
$l21 = $t149;
} while (false);
$t150 = !__ltu64($l20, $l19);
if ($t150) { break 10; }
$t151 = !__ltu64($l4, $l19);
if ($t151) { break 11; }
$t152 = __loadI328U((($l21 + (__mul32($l15, 2936))) & 0xFFFFFFFF) + 2902);
$l10 = $t152;
$l4 = ($l21 + (__mul32($l4, 2936))) & 0xFFFFFFFF;
$t153 = __loadI32($l4 + 1848);
$t154 = __loadI64((($l4 + 1856) & 0xFFFFFFFF));
$t155 = __loadI3216U($l4 + 2828);
$t156 = __loadI328U($l4 + 2865);
$t157 = F158::run($l1, $t153, $t154, $t155, $t156, 100.0);
$l12 = $t157;
$l1 = ($l11 + 1584) & 0xFFFFFFFF;
$t158 = __loadI64($l9 + 16);
__storeI64($l1 + 16, $t158);
$t159 = __loadI64($l9 + 8);
__storeI64($l1 + 8, $t159);
$t160 = __loadI64($l9);
__storeI64($l1, $t160);
do {
do {
$t161 = __loadI64($l11 + 1600);
$l16 = $t161;
$t162 = ($l16 > 0);
if ($t162) { break 1; }
$t163 = ($l16 !== -5764607523034234880);
if ($t163) { break 2; }
} while (false);
F179::run($l1);
} while (false);
__storeI328($l11 + 1581, $l10);
__storeI328($l11 + 1580, $l22);
__storeI32($l11 + 1576, $l3);
__storeI328($l11 + 1568, 9);
F1124::run(($l11 + 896) & 0xFFFFFFFF, $l4);
F1141::run($l2, ($l11 + 1568) & 0xFFFFFFFF, ($l11 + 896) & 0xFFFFFFFF, $l12, 0.0, 0.0, 0.0, 0.0, $l9);
break 27;
} while (false);
F938::run(($l11 + 144) & 0xFFFFFFFF, $l12, $l3, $l9);
$t164 = __loadI64($l11 + 160);
__storeI64($l11 + 864, $t164);
$t165 = __loadI64($l11 + 152);
__storeI64($l11 + 856, $t165);
$t166 = __loadI64($l11 + 144);
__storeI64($l11 + 848, $t166);
do {
$l9 = (int)(($l16 < -6917529027641081856));
$l17 = __add64((($l9) ? ((__shru64($l16, 56)) & 31) : $l17), -2);
$t167 = __ltu64(1, $l17);
if ($t167) { break 1; }
$l9 = ($l9) ? (($l11 + 872) & 0xFFFFFFFF) : $l18;
do {
do {
$t168 = ($l17 & 0xFFFFFFFF);
if ($t168 === 0) { break 1; } elseif ($t168 === 1) { break 2; } else { break 1; }
} while (false);
$t169 = __loadI3216U($l9);
$t170 = ($t169 !== 29282);
if ($t170) { break 2; }
do {
$t171 = ($l16 < 1);
if ($t171) { break 1; }
F61::run(($l11 + 872) & 0xFFFFFFFF);
} while (false);
$t172 = __loadI64($l0 + 264);
$t173 = !__ltu64($l20, $t172);
if ($t173) { break 13; }
$t174 = __loadI32($l0 + 256);
F1383::run($l2, $l1, ($t174 + (__mul32($l15, 2936))) & 0xFFFFFFFF, ($l11 + 848) & 0xFFFFFFFF, 1);
do {
$t175 = __loadI64($l11 + 864);
$t176 = ($t175 < 1);
if ($t176) { break 1; }
F61::run(($l11 + 848) & 0xFFFFFFFF);
} while (false);
__storeI328($l10, 1);
break 28;
} while (false);
$t177 = F20::run($l9, 266728, 3);
$t178 = $t177;
if ($t178) { break 1; }
do {
$t179 = ($l16 < 1);
if ($t179) { break 1; }
F61::run(($l11 + 872) & 0xFFFFFFFF);
} while (false);
$t180 = __loadI64($l0 + 264);
$t181 = !__ltu64($l20, $t180);
if ($t181) { break 13; }
$t182 = __loadI32($l0 + 256);
F1383::run($l2, $l1, ($t182 + (__mul32($l15, 2936))) & 0xFFFFFFFF, ($l11 + 848) & 0xFFFFFFFF, 0);
$t183 = __loadI64($l11 + 864);
$t184 = ($t183 < 1);
if ($t184) { break 27; }
F61::run(($l11 + 848) & 0xFFFFFFFF);
break 27;
} while (false);
$t185 = F981::run(($l11 + 872) & 0xFFFFFFFF, $l14);
$l9 = $t185;
do {
$t186 = ($l16 < 1);
if ($t186) { break 1; }
F61::run(($l11 + 872) & 0xFFFFFFFF);
} while (false);
do {
do {
$t187 = $l9 & 1;
if ($t187) { break 1; }
$t188 = ($l23 > 9);
if ($t188) { break 2; }
$t189 = ((((1 << ($l23 & 31)) & 0xFFFFFFFF) & 680) === 0);
if ($t189) { break 2; }
} while (false);
__fill($__bloodpdfEngineM, ($l11 + 1568) & 0xFFFFFFFF, 0, 112);
__storeI64($l11 + 1392, 0);
__storeI64($l11 + 1384, 4);
__storeI32($l11 + 1380, 0);
__storeI32($l11 + 1376, 269153);
do {
do {
$t190 = F545::run($l12, $l3, ($l11 + 1376) & 0xFFFFFFFF);
$t191 = (($t190 & 1) === 0);
if ($t191) { break 1; }
F1384::run(($l11 + 1568) & 0xFFFFFFFF, $l0, $l1, $l3, $l5, $l6, ($l11 + 848) & 0xFFFFFFFF, 0, 0.0);
$t192 = __loadF64($l11 + 1672);
$l6 = $t192;
break 2;
} while (false);
F188::run(($l11 + 1568) & 0xFFFFFFFF, $l0, $l1, $l3, $l5, $l6, ($l11 + 848) & 0xFFFFFFFF);
__storeI64($l11 + 1672, -4616189618054758400);
$l6 = -1.0;
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 1464) & 0xFFFFFFFF, ($l11 + 1568) & 0xFFFFFFFF, 104);
$l9 = 0;
__fill($__bloodpdfEngineM, ($l11 + 1568) & 0xFFFFFFFF, 0, 104);
$t193 = __loadI32($l11 + 1552);
$l18 = ($l0 + 1880) & 0xFFFFFFFF;
F233::run(($l11 + 1432) & 0xFFFFFFFF, $t193, $l18);
do {
$t194 = __loadI64($l0 + 1344);
$t195 = !__ltu64($l13, $t194);
if ($t195) { break 1; }
$t196 = __loadI32($l0 + 1336);
$t197 = __loadI32((($t196 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t197;
} while (false);
$t198 = __loadI64($l0 + 264);
$t199 = !__ltu64($l9, $t198);
if ($t199) { break 14; }
$t200 = __loadF64($l11 + 1432);
$l25 = $t200;
$t201 = __loadF64($l11 + 1488);
$l24 = $t201;
$t202 = __loadF64($l11 + 1456);
$l27 = $t202;
$t203 = __loadF64($l11 + 1480);
$l29 = $t203;
$t204 = __loadF64($l11 + 1448);
$l30 = $t204;
$t205 = __loadF64($l11 + 1440);
$l31 = $t205;
$t206 = __loadI32($l0 + 256);
$l14 = $t206;
F1132::run(($l11 + 1400) & 0xFFFFFFFF, $l0, $l1, $l4);
$l4 = ($l14 + (__mul32($l9, 2936))) & 0xFFFFFFFF;
$t207 = __loadI32($l4 + 1848);
$t208 = __loadI64((($l4 + 1856) & 0xFFFFFFFF));
$t209 = __loadI3216U($l4 + 2828);
$t210 = __loadI328U($l4 + 2865);
$t211 = __loadF64($l4 + 2784);
$t212 = F158::run($l1, $t207, $t208, $t209, $t210, $t211);
$l9 = $t212;
$t213 = F159::run($l1, $l9, $l4);
$l32 = $t213;
__storeI64($l11 + 1368, 0);
__storeI64($l11 + 1360, 5);
$l1 = 0;
__storeI32($l11 + 1356, 0);
__storeI32($l11 + 1352, 263538);
$l14 = 0;
do {
$t214 = F545::run($l12, $l3, ($l11 + 1352) & 0xFFFFFFFF);
$t215 = (($t214 & 1) === 0);
if ($t215) { break 1; }
__storeI64($l11 + 1344, 0);
$l16 = 4;
__storeI64($l11 + 1336, 4);
$l14 = 0;
__storeI32($l11 + 1332, 0);
__storeI32($l11 + 1328, 270504);
F157::run(($l11 + 1200) & 0xFFFFFFFF, $l12, $l3, ($l11 + 1328) & 0xFFFFFFFF);
$l15 = 263469;
$l13 = 0;
do {
$t216 = __loadI328U($l11 + 1200);
$t217 = ($t216 !== 1);
if ($t217) { break 1; }
$t218 = __loadI64($l11 + 1224);
$l13 = $t218;
$t219 = __loadI64($l11 + 1216);
$l16 = $t219;
$t220 = __loadI32($l11 + 1212);
$l14 = $t220;
$t221 = __loadI32($l11 + 1208);
$l15 = $t221;
} while (false);
__storeI64($l11 + 1312, $l16);
__storeI32($l11 + 1308, $l14);
__storeI32($l11 + 1304, $l15);
__storeI64($l11 + 1320, $l13);
F60::run(($l11 + 48) & 0xFFFFFFFF, ($l11 + 1304) & 0xFFFFFFFF);
$t222 = __loadI64($l11 + 64);
$l16 = $t222;
$t223 = __loadI64($l11 + 56);
$l20 = $t223;
$t224 = __loadI32($l11 + 52);
$l14 = $t224;
$t225 = __loadI32($l11 + 48);
$l15 = $t225;
do {
$t226 = ($l13 < 1);
if ($t226) { break 1; }
F61::run(($l11 + 1304) & 0xFFFFFFFF);
} while (false);
__storeI32($l11 + 1204, $l14);
__storeI32($l11 + 1200, $l15);
__storeI64($l11 + 1216, $l16);
__storeI64($l11 + 1208, $l20);
$l14 = 0;
do {
do {
$l13 = __add64(((($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $l20), -5);
$t227 = __ltu64(3, $l13);
if ($t227) { break 1; }
do {
do {
$t228 = ($l13 & 0xFFFFFFFF);
if ($t228 === 0) { break 2; } elseif ($t228 === 1) { break 3; } elseif ($t228 === 2) { break 3; } elseif ($t228 === 3) { break 1; } else { break 2; }
} while (false);
$t229 = __loadI64(((($l16 < -6917529027641081856)) ? (($l11 + 1200) & 0xFFFFFFFF) : $l15));
$t230 = ($t229 !== 8678263220334848099);
if ($t230) { break 2; }
$l14 = 1;
$t231 = ($l16 >= 1);
if ($t231) { break 3; }
break 4;
} while (false);
$t232 = F20::run((($l16 < -6917529027641081856)) ? (($l11 + 1200) & 0xFFFFFFFF) : $l15, 267086, 5);
$l14 = (int)(($t232 === 0));
} while (false);
$t233 = ($l16 < 1);
if ($t233) { break 2; }
} while (false);
F61::run(($l11 + 1200) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 1296, 0);
__storeI64($l11 + 1288, 6);
__storeI32($l11 + 1284, 0);
__storeI32($l11 + 1280, 264973);
do {
$t234 = F545::run($l12, $l3, ($l11 + 1280) & 0xFFFFFFFF);
$t235 = (($t234 & 1) === 0);
if ($t235) { break 1; }
__storeI64($l11 + 1272, 0);
__storeI64($l11 + 1264, 8);
__storeI32($l11 + 1260, 0);
__storeI32($l11 + 1256, 270872);
$l1 = 1;
$t236 = F1385::run($l12, $l3, ($l11 + 1256) & 0xFFFFFFFF);
$t237 = $t236 & 1;
if ($t237) { break 1; }
__storeI64($l11 + 1248, 0);
__storeI64($l11 + 1240, 4);
__storeI32($l11 + 1236, 0);
__storeI32($l11 + 1232, 269859);
$t238 = F1386::run($l12, $l3, ($l11 + 1232) & 0xFFFFFFFF, 0);
$l1 = (int)(($t238 > 1));
} while (false);
$l26 = $l24 + $l25;
$l12 = 0;
do {
$t239 = __loadI328U($l4 + 2854);
$t240 = $t239;
if ($t240) { break 1; }
$t241 = __loadI328U($l4 + 2855);
$t242 = $t241;
if ($t242) { break 1; }
$t243 = __loadI328U($l4 + 2856);
$l12 = (int)(($t243 === 0));
} while (false);
$l27 = $l29 + $l27;
$l3 = ($l11 + 1024) & 0xFFFFFFFF;
$l24 = $l26 + $l30;
do {
$t244 = (((int)(($l6 >= (0.0)))) === 0);
if ($t244) { break 1; }
$l6 = $l6 + $l25;
break 27;
} while (false);
do {
do {
do {
$t245 = __loadI328U($l11 + 1566);
$l15 = $t245;
$t246 = $l12 & ((int)(($l15 === 6)));
if ($t246) { break 1; }
$t247 = ($l15 === 2);
if ($t247) { break 2; }
$t248 = __loadI328U($l4 + 2851);
$l15 = $t248;
$t249 = ($l15 === 5);
if ($t249) { break 2; }
$t250 = $l12 & ((int)(($l15 === 7)));
if ($t250) { break 3; }
break 26;
} while (false);
$t251 = __loadI64($l0 + 2816);
$t252 = __loadI32($l0 + 256);
$t253 = __loadI64($l0 + 264);
$l16 = $t253;
F1387::run(($l11 + 16) & 0xFFFFFFFF, ($l11 + 1464) & 0xFFFFFFFF, ($l0 + 1632) & 0xFFFFFFFF, $t251, (($l16 === 0)) ? 437376 : $t252, $l16, 0);
$l6 = $l24;
$t254 = __loadI64($l11 + 16);
$t255 = ($t254 !== 1);
if ($t255) { break 28; }
$t256 = __loadI64($l11 + 24);
$t257 = __loadF64($l11 + 1472);
$l6 = $l25 + ((\unpack('e', \pack('q', $t256))[1]) - $t257);
break 28;
} while (false);
$t258 = ($l12 === 0);
if ($t258) { break 24; }
} while (false);
$t259 = $l1;
if ($t259) { break 24; }
$t260 = __loadI64($l0 + 2816);
$t261 = __loadI32($l0 + 256);
$t262 = __loadI64($l0 + 264);
$l16 = $t262;
F978::run(($l11 + 32) & 0xFFFFFFFF, ($l11 + 1464) & 0xFFFFFFFF, $l18, ($l0 + 1632) & 0xFFFFFFFF, $t260, (($l16 === 0)) ? 437376 : $t261, $l16, 0);
$l6 = $l24;
$t263 = __loadI64($l11 + 32);
$t264 = ($t263 !== 1);
if ($t264) { break 26; }
$t265 = __loadI64($l11 + 40);
$t266 = __loadF64($l11 + 1472);
$l6 = $l25 + ((\unpack('e', \pack('q', $t265))[1]) - $t266);
break 26;
} while (false);
$t267 = __loadI64($l0 + 264);
$t268 = !__ltu64($l20, $t267);
if ($t268) { break 14; }
$t269 = __loadI32($l0 + 256);
$l9 = __mul32($l15, 2936);
$t270 = F1380::run($l0, ($t269 + $l9) & 0xFFFFFFFF, $l3);
$l23 = $t270;
$t271 = __loadI64($l0 + 264);
$t272 = !__ltu64($l20, $t271);
if ($t272) { break 15; }
$t273 = __loadI64($l2 + 8);
$l17 = $t273;
$l22 = 0;
do {
$t274 = __loadI32($l0 + 256);
$t275 = F269::run(($t274 + $l9) & 0xFFFFFFFF);
$t276 = (($t275 & 1) === 0);
if ($t276) { break 1; }
$t277 = F1388::run($l0, $l3, 0);
$l22 = $t277;
$t278 = __loadI64($l0 + 264);
$t279 = !__ltu64($l20, $t278);
if ($t279) { break 17; }
} while (false);
do {
$t280 = __loadI32($l0 + 256);
$t281 = F248::run(($t280 + (__mul32($l15, 2936))) & 0xFFFFFFFF, $l5);
$l33 = $l22 | $t281;
$t282 = (($l33 & 1) === 0);
if ($t282) { break 1; }
F1131::run(($l11 + 608) & 0xFFFFFFFF, $l0, $l1, $l2, $l15, $l4, $l5, ($l11 + 848) & 0xFFFFFFFF);
$t283 = __loadI32($l11 + 832);
$l21 = $t283;
} while (false);
do {
$t284 = (($l22 & 1) === 0);
if ($t284) { break 1; }
$t285 = __loadI32($l0 + 2952);
$l9 = $t285;
do {
$t286 = __loadI64($l0 + 2960);
$l16 = $t286;
$t287 = __loadI64($l0 + 2968);
$l19 = $t287;
$t288 = __ltu64($l16, $l19);
if ($t288) { break 1; }
F68::run(($l11 + 128) & 0xFFFFFFFF, $l9, $l16, $l19, 4, 3654861445);
$t289 = __loadI32($l11 + 128);
$l9 = $t289;
$t290 = __loadI64($l11 + 136);
$l19 = $t290;
__storeI64($l0 + 2952, 0);
__storeI64($l0 + 2968, $l19);
__storeI32($l0 + 2952, $l9);
} while (false);
__storeI32((($l9 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l21);
__storeI64($l0 + 2960, __add64($l16, 1));
} while (false);
$t291 = __loadI64($l0 + 264);
$t292 = !__ltu64($l20, $t291);
if ($t292) { break 17; }
__storeI64($l11 + 1436, 0);
__storeI32($l11 + 1432, 309776);
__storeI64($l11 + 1444, 0);
__storeI32($l11 + 1452, 0);
do {
$t293 = __loadI32($l0 + 256);
$l9 = ($t293 + (__mul32($l15, 2936))) & 0xFFFFFFFF;
$t294 = __loadI328U($l9 + 2919);
$l18 = $t294;
$t295 = ($l18 === 0);
if ($t295) { break 1; }
$t296 = __loadI328U($l9 + 2917);
$l34 = $t296;
$t297 = __loadI328U($l9 + 2918);
$l35 = $t297;
$l36 = 262210;
$l16 = 3;
$l14 = 262214;
do {
do {
do {
do {
do {
do {
$t298 = ($l18 + 4294967295) & 0xFFFFFFFF;
if ($t298 === 0) { break 4; } elseif ($t298 === 1) { break 1; } elseif ($t298 === 2) { break 2; } elseif ($t298 === 3) { break 3; } elseif ($t298 === 4) { break 6; } else { break 4; }
} while (false);
$l14 = ($l35 & 1) ? 262214 : (($l34 & 255) ? 262218 : 262226);
break 5;
} while (false);
$l14 = ($l34 & 255) ? 262166 : 262180;
break 3;
} while (false);
$l14 = $l34 & 255;
$l14 = ($l35 & 1) ? (($l14) ? 262156 : 262170) : (($l14) ? 262163 : 262177);
$l36 = 262207;
$l16 = 6;
break 3;
} while (false);
$l14 = ($l34 & 255) ? 262195 : 262203;
} while (false);
$l36 = 262187;
} while (false);
__storeI64($l11 + 1416, 0);
__storeI64($l11 + 1408, $l16);
__storeI32($l11 + 1404, 0);
__storeI32($l11 + 1400, $l14);
__storeI64($l11 + 1216, 0);
__storeI64($l11 + 1208, $l16);
__storeI32($l11 + 1204, 0);
__storeI32($l11 + 1200, $l36);
F1389::run($l2, $l1, $l9, ($l11 + 1400) & 0xFFFFFFFF);
$t299 = __loadI64($l11 + 1216);
__storeI64($l11 + 1448, $t299);
$t300 = __loadI64($l11 + 1208);
__storeI64($l11 + 1440, $t300);
$t301 = __loadI64($l11 + 1200);
__storeI64($l11 + 1432, $t301);
} while (false);
F145::run(($l11 + 112) & 0xFFFFFFFF, $l0, $l3);
do {
$t302 = __loadI648U($l11 + 112);
$t303 = ($t302 === 0);
if ($t303) { break 1; }
F1279::run($l0, $l1, $l2, $l3, $l15, 1, $l5, $l6, $l7, $l8, ($l11 + 848) & 0xFFFFFFFF, $l10);
} while (false);
F1132::run(($l11 + 1568) & 0xFFFFFFFF, $l0, $l1, $l4);
$l4 = 4294967295;
do {
$t304 = __loadI64($l0 + 1512);
$l16 = $t304;
$t305 = !__ltu64($l13, $l16);
if ($t305) { break 1; }
$t306 = __loadI32($l0 + 1504);
$t307 = __loadI32((($t306 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 4);
$l4 = $t307;
} while (false);
$l36 = ($l11 + 836) & 0xFFFFFFFF;
$t308 = __loadF64($l11 + 1592);
$l24 = $t308;
$t309 = __loadF64($l11 + 1584);
$l25 = $t309;
$t310 = __loadF64($l11 + 1576);
$l26 = $t310;
$t311 = __loadF64($l11 + 1568);
$l27 = $t311;
$l18 = __mul32($l15, 2936);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t312 = ($l4 === 4294967295);
if ($t312) { break 2; }
$l13 = $l4;
$t313 = !__ltu64($l13, $l16);
if ($t313) { break 20; }
do {
do {
$t314 = __loadI32($l0 + 1504);
$l14 = __mul32($l4, 28);
$l9 = ($t314 + $l14) & 0xFFFFFFFF;
$t315 = __loadI328U($l9 + 26);
$t316 = ($t315 !== 2);
if ($t316) { break 1; }
$t317 = __loadI32($l9 + 20);
$l9 = $t317;
F1225::run(($l11 + 88) & 0xFFFFFFFF, $l12, $l4);
$t318 = __loadI64($l11 + 104);
__storeI64($l11 + 1392, $t318);
$t319 = __loadI64($l11 + 96);
__storeI64($l11 + 1384, $t319);
$t320 = __loadI64($l11 + 88);
__storeI64($l11 + 1376, $t320);
$t321 = __loadI64($l0 + 264);
$t322 = !__ltu64($l20, $t321);
if ($t322) { break 23; }
$t323 = __loadI32($l0 + 256);
F1133::run($l2, $l1, ($l11 + 1376) & 0xFFFFFFFF, ($t323 + $l18) & 0xFFFFFFFF, $l15, $l9, ($l11 + 848) & 0xFFFFFFFF, 0, 0, $l27, $l26, $l25, $l24, $l10);
$t324 = __loadI64($l11 + 1392);
$t325 = ($t324 < 1);
if ($t325) { break 2; }
F61::run(($l11 + 1376) & 0xFFFFFFFF);
break 2;
} while (false);
F1379::run($l0, $l1, $l2, $l4, $l15, $l5, $l6, $l7, $l8, ($l11 + 848) & 0xFFFFFFFF, $l10);
} while (false);
$l4 = 4294967295;
$t326 = __loadI64($l0 + 1512);
$l16 = $t326;
$t327 = !__ltu64($l13, $l16);
if ($t327) { continue 1; }
$t328 = __loadI32($l0 + 1504);
$t329 = __loadI32((($t328 + $l14) & 0xFFFFFFFF) + 8);
$l4 = $t329;
continue 1;
}
} while (false);
F146::run(($l11 + 72) & 0xFFFFFFFF, $l0, $l3);
do {
do {
do {
$t330 = __loadI648U($l11 + 72);
$t331 = ($t330 === 0);
if ($t331) { break 1; }
F1279::run($l0, $l1, $l2, $l3, $l15, 0, $l5, $l6, $l7, $l8, ($l11 + 848) & 0xFFFFFFFF, $l10);
$t332 = __loadI64($l11 + 864);
$t333 = ($t332 >= 1);
if ($t333) { break 2; }
break 3;
} while (false);
$t334 = __loadI64($l11 + 864);
$t335 = ($t334 < 1);
if ($t335) { break 2; }
} while (false);
F61::run(($l11 + 848) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t336 = __loadI64($l11 + 1448);
$l16 = $t336;
$t337 = __loadI64($l11 + 1440);
$t338 = (((($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $t337) === 0);
if ($t338) { break 1; }
$t339 = __loadI64($l0 + 264);
$t340 = !__ltu64($l20, $t339);
if ($t340) { break 23; }
$t341 = __loadI32($l0 + 256);
F1389::run($l2, $l1, ($t341 + (__mul32($l15, 2936))) & 0xFFFFFFFF, ($l11 + 1432) & 0xFFFFFFFF);
$t342 = ($l16 >= 1);
if ($t342) { break 2; }
break 3;
} while (false);
$t343 = ($l16 < 1);
if ($t343) { break 2; }
} while (false);
F61::run(($l11 + 1432) & 0xFFFFFFFF);
} while (false);
do {
$t344 = (($l33 & 1) === 0);
if ($t344) { break 1; }
__copy($__bloodpdfEngineM, ($l11 + 896) & 0xFFFFFFFF, ($l11 + 608) & 0xFFFFFFFF, 224);
__storeI32($l11 + 1120, $l21);
$t345 = __loadI64($l36);
__storeI64($l11 + 1124, $t345);
$t346 = __loadI32($l36 + 8);
__storeI32($l11 + 1132, $t346);
F1135::run($l2, ($l11 + 896) & 0xFFFFFFFF);
F61::run(($l11 + 968) & 0xFFFFFFFF);
$t347 = (($l22 & 1) === 0);
if ($t347) { break 1; }
$t348 = F1390::run(($l0 + 2952) & 0xFFFFFFFF);
} while (false);
$t349 = __loadI64($l0 + 264);
$t350 = !__ltu64($l20, $t349);
if ($t350) { break 21; }
$t351 = __loadI32($l0 + 256);
F1280::run($l2, $l17, ($t351 + (__mul32($l15, 2936))) & 0xFFFFFFFF, $l5, $l7, $l8);
F1214::run($l0, $l23);
break 26;
} while (false);
F41::run(1827430722, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1827430722, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1827430722, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1827430722, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1827430722, 165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1827430722, 186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1827430722, 370);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1827430722, 402);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1827430722, 426);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1827430722, 435);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1827430722, 486);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1827430722, 509);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1353416569, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1827430722, 563);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1827430722, 576);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1827430722, 591);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1827430722, 627);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1827430722, 709);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1827430722, 730);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1827430722, 793);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1827430722, 824);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t352 = ($l1 === 0);
if ($t352) { break 2; }
} while (false);
$l6 = 0.0;
$l25 = $l26 + (-2.25);
$t353 = ($l25 < (0.0));
if ($t353) { break 2; }
$t354 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l25))[1]) & 9223372036854775807));
if ($t354) { break 2; }
$l6 = (($l25 > (0.0))) ? $l25 : (0.0);
break 2;
} while (false);
$l6 = ($l14) ? $l26 : $l24;
} while (false);
$l25 = $l27 + $l31;
$t355 = __loadI64($l2 + 8);
$l16 = $t355;
$t356 = F1140::run(($l11 + 1464) & 0xFFFFFFFF);
$l1 = $t356;
__storeI328($l11 + 968, 8);
__storeI32($l11 + 976, $l1);
__storeF64($l11 + 984, $l6);
F1124::run(($l11 + 896) & 0xFFFFFFFF, $l4);
$t357 = __loadI64($l11 + 864);
__storeI64($l3 + 16, $t357);
$t358 = __loadI64($l11 + 848);
__storeI64($l3, $t358);
$t359 = __loadI64($l11 + 856);
__storeI64($l3 + 8, $t359);
$l26 = $l24 - $l6;
$t360 = __loadF64($l11 + 1424);
$l27 = $t360;
$t361 = __loadF64($l11 + 1416);
$l29 = $t361;
$t362 = __loadF64($l11 + 1408);
$l30 = $t362;
$t363 = __loadF64($l11 + 1400);
$l31 = $t363;
do {
do {
$t364 = __loadI64($l11 + 1040);
$l13 = $t364;
$t365 = ($l13 > 0);
if ($t365) { break 1; }
$t366 = ($l13 !== -5764607523034234880);
if ($t366) { break 2; }
} while (false);
F179::run($l3);
} while (false);
__storeF64($l11 + 1088, $l31);
__storeI32($l11 + 1176, $l9);
__storeI64($l11 + 1168, -1);
__storeI328($l11 + 1196, 0);
__storeF64($l11 + 1080, $l32);
__storeF64($l11 + 1072, $l24);
__storeF64($l11 + 1064, $l26);
__storeF64($l11 + 1056, $l6);
__storeF64($l11 + 1048, $l25);
__storeF64($l11 + 1096, $l30);
__storeF64($l11 + 1104, $l29);
__storeF64($l11 + 1112, $l27);
__fill($__bloodpdfEngineM, ($l11 + 1120) & 0xFFFFFFFF, 0, 48);
__storeI64($l11 + 1188, -1);
__storeI64($l11 + 1180, -4294967296);
$t367 = __loadI32($l2);
$l3 = $t367;
do {
$t368 = __loadI64($l2 + 16);
$l13 = $t368;
$t369 = __ltu64($l16, $l13);
if ($t369) { break 1; }
F68::run($l11, $l3, $l16, $l13, 304, 2706833139);
$t370 = __loadI32($l11);
$l3 = $t370;
$t371 = __loadI64($l11 + 8);
$l13 = $t371;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l13);
__storeI32($l2, $l3);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + (__mul32((($l16 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF, ($l11 + 896) & 0xFFFFFFFF, 304);
__storeI64($l2 + 8, __add64($l16, 1));
F1280::run($l2, $l16, $l4, $l5, $l7, $l8);
do {
$t372 = __loadI64($l11 + 864);
$t373 = ($t372 < 1);
if ($t373) { break 1; }
F61::run(($l11 + 848) & 0xFFFFFFFF);
} while (false);
__storeI328($l10, 1);
} while (false);
$t374 = __loadI32($l0 + 3256);
$l3 = $t374;
$l4 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t375 = ($l4 > $l3);
if ($t375) { break 2; }
__storeI32($l0 + 3256, $l4);
} while (false);
$__bloodpdfEngineG0 = ($l11 + 1680) & 0xFFFFFFFF;
return;
} while (false);
F38::run(1822462048, 31);
throw new \RuntimeException('wasm trap: unreachable');
}
}
