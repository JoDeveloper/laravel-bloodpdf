<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F243 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l29 = 0.0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0.0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0.0;
$l52 = 0;
$l53 = 0.0;
$l54 = 0;
$l55 = 0;
$l56 = 0.0;
$l57 = 0.0;
$l58 = 0.0;
$l59 = 0.0;
$l60 = 0.0;
$l13 = ($__bloodpdfEngineG0 - 1024) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
__storeI64($l13 + 536, 0);
__storeI64($l13 + 544, 0);
__storeI64($l13 + 552, 0);
$t0 = __loadI32($l1 + 232);
$l14 = $t0;
$t1 = __loadI64($l1 + 224);
$l15 = $t1;
do {
do {
do {
$t2 = ($l2 <= 13);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 32);
$l16 = ($l2 + 4294967282) & 0xFFFFFFFF;
$l17 = $l16;
$t4 = !__ltu64($l17, $t3);
if ($t4) { break 1; }
do {
$t5 = ($l4 <= (0.0));
if ($t5) { break 1; }
$l4 = (__fdiv((\floor((($l4 * (133.33333333333334)) + (1.0E-6)))), (100.0))) * (0.75);
} while (false);
$l18 = 0;
do {
$l19 = ((int)(($l8 == (0.0)))) & ((int)((($l11 & 255) !== 1)));
$t6 = ($l19 !== 1);
if ($t6) { break 1; }
$t7 = __loadI32($l0 + 24);
$t8 = __loadI64((((($t7 + (__mul32($l16, 1384))) & 0xFFFFFFFF) + 264) & 0xFFFFFFFF));
$l18 = (int)(($t8 !== 0));
} while (false);
$t9 = __loadI64($l3 + 16);
$l20 = $t9;
$t10 = __loadI64($l3 + 8);
$l21 = (($l20 < -6917529027641081856)) ? ((__shru64($l20, 56)) & 31) : $t10;
$t11 = __loadI32($l0 + 24);
$t12 = __loadI328U((($t11 + (__mul32($l16, 1384))) & 0xFFFFFFFF) + 708);
$l22 = $t12;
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
$t13 = ((int)(($l9 != (0.0)))) | ($l19 ^ 1);
if ($t13) { break 1; }
$t14 = ($l21 === 0);
if ($t14) { break 1; }
$l23 = __shru64($l15, 13);
$t15 = __loadI64($l1 + 32);
$t16 = !__ltu64($l23, $t15);
if ($t16) { break 1; }
$t17 = __ltu64(8192, (__add64(($l15 & 8191), $l21)));
if ($t17) { break 1; }
$t18 = __loadI32($l3);
$l24 = (($l20 < -6917529027641081856)) ? $l3 : $t18;
$l25 = ($l24 + 4294967295) & 0xFFFFFFFF;
$l26 = __mul32($l16, 1384);
$l27 = $l21;
$l28 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t19 = ($l27 !== 0);
if ($t19) { break 1; }
$l29 = 0.0;
$l11 = __mul32($l16, 1384);
$l30 = __mul32((($l23 & 0xFFFFFFFF)), 24);
$l27 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l27 === 0);
if ($t20) { break 4; }
$t21 = __loadI64($l1 + 32);
$l20 = $t21;
$t22 = !__ltu64($l23, $l20);
if ($t22) { break 11; }
$t23 = __loadI64($l0 + 32);
$t24 = !__ltu64($l17, $t23);
if ($t24) { break 10; }
$t25 = __loadI32($l0 + 24);
$l25 = ($t25 + $l11) & 0xFFFFFFFF;
$t26 = __loadI64($l25 + 1176);
$t27 = __loadI328U($l24);
$l19 = $t27;
$l28 = $l19;
$t28 = !__ltu64($l28, $t26);
if ($t28) { break 9; }
$t29 = __loadI32($l1 + 24);
$l31 = $t29;
$t30 = __loadI32($l25 + 1168);
$l19 = ($l19 << (1 & 31)) & 0xFFFFFFFF;
$t31 = __loadI3216U((($t30 + $l19) & 0xFFFFFFFF));
$l25 = $t31;
do {
$t32 = __loadI64($l1 + 40);
$t33 = ($t32 !== 0);
if ($t33) { break 1; }
__storeI64($l13 + 920, 0);
__storeI64($l13 + 936, 0);
__storeI64($l13 + 928, $l20);
__storeI32($l13 + 920, $l31);
F1284::run(($l13 + 920) & 0xFFFFFFFF, $l20, $l20, 4178815051);
$t34 = __loadI32($l13 + 920);
$l31 = $t34;
__storeI32($l1 + 24, $l31);
$t35 = __loadI64($l13 + 928);
__storeI64($l1 + 32, $t35);
$t36 = __loadI64($l13 + 936);
__storeI64($l1 + 40, $t36);
} while (false);
F1285::run(($l31 + $l30) & 0xFFFFFFFF, $l25);
$t37 = __loadI64($l0 + 32);
$t38 = !__ltu64($l17, $t37);
if ($t38) { break 8; }
$t39 = __loadI32($l0 + 24);
$l31 = ($t39 + $l11) & 0xFFFFFFFF;
$t40 = __loadI64($l31 + 336);
$t41 = !__ltu64($l28, $t40);
if ($t41) { break 7; }
$l27 = __add64($l27, -1);
$l24 = ($l24 + 1) & 0xFFFFFFFF;
$t42 = __loadI32($l31 + 328);
$t43 = __loadI3216U((($t42 + $l19) & 0xFFFFFFFF));
$l29 = $l29 + ($l8 + ($l4 * (__fdiv(((float)$t43), (1000.0)))));
continue 1;
}
} while (false);
$l32 = ($l25 + 1) & 0xFFFFFFFF;
$t44 = __loadI328U($l32);
$l31 = $t44;
$t45 = (((($l31 + 4294967169) & 0xFFFFFFFF) & 255) < 161);
if ($t45) { break 3; }
$t46 = __loadI64($l0 + 32);
$t47 = !__ltu64($l17, $t46);
if ($t47) { break 14; }
$t48 = __loadI32($l0 + 24);
$l30 = ($t48 + $l26) & 0xFFFFFFFF;
$t49 = __loadI64($l30 + 1176);
$t50 = !__ltu64($l31, $t49);
if ($t50) { break 13; }
$t51 = __loadI32($l30 + 1168);
$t52 = __loadI3216U((($t51 + (($l31 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t53 = ($t52 === 0);
if ($t53) { break 3; }
do {
$l33 = __add64($l28, 1);
$t54 = (($l18 & ((int)(__ltu64($l33, $l21)))) !== 1);
if ($t54) { break 1; }
$t55 = F927::run($l30, $l31);
$t56 = $t55 & 1;
if ($t56) { break 4; }
} while (false);
do {
$t57 = ($l28 === 0);
if ($t57) { break 1; }
$t58 = (($l22 & 1) === 0);
if ($t58) { break 1; }
$t59 = __loadI328U($l25);
$l25 = ($t59 + 4294967264) & 0xFFFFFFFF;
$t60 = (($l25 & 255) !== $l25);
if ($t60) { break 13; }
$t61 = __loadI64($l0 + 32);
$t62 = !__ltu64($l17, $t61);
if ($t62) { break 12; }
$l28 = __add64((__mul64(($l25 & 255), 95)), (((($l31 + 4294967264) & 0xFFFFFFFF)) & 255));
$t63 = __loadI32($l0 + 24);
$l31 = ($t63 + $l26) & 0xFFFFFFFF;
$t64 = __loadI64($l31 + 1224);
$t65 = !__ltu64($l28, $t64);
if ($t65) { break 11; }
$t66 = __loadI32($l31 + 1216);
$t67 = __loadI3216U((($t66 + (((($l28 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t68 = $t67;
if ($t68) { break 4; }
} while (false);
$l27 = __add64($l27, -1);
$l25 = $l32;
$l28 = $l33;
continue 1;
}
} while (false);
$l27 = __add64($l15, $l21);
$t69 = __ltu64($l27, $l15);
if ($t69) { break 2; }
__storeI64($l1 + 224, $l27);
break 15;
} while (false);
$t70 = F923::run($l3);
$t71 = (($t70 & 1) === 0);
if ($t71) { break 12; }
do {
$t72 = __loadI64($l0 + 32);
$l27 = $t72;
$t73 = !__ltu64($l17, $l27);
if ($t73) { break 1; }
$t74 = __loadI32($l0 + 24);
$l11 = $t74;
do {
$t75 = __loadI64($l0 + 40);
$t76 = ($t75 !== 0);
if ($t76) { break 1; }
__storeI64($l13 + 896, 0);
__storeI64($l13 + 912, 0);
__storeI64($l13 + 904, $l27);
__storeI32($l13 + 896, $l11);
F237::run(($l13 + 896) & 0xFFFFFFFF, $l27, $l27, 4178815051);
$t77 = __loadI32($l13 + 896);
$l11 = $t77;
__storeI32($l0 + 24, $l11);
$t78 = __loadI64($l13 + 904);
__storeI64($l0 + 32, $t78);
$t79 = __loadI64($l13 + 912);
__storeI64($l0 + 40, $t79);
} while (false);
F1286::run(($l13 + 512) & 0xFFFFFFFF, ($l11 + (__mul32($l16, 1384))) & 0xFFFFFFFF, $l3, $l19);
$l34 = 0.0;
$t80 = __loadI64($l13 + 520);
$l23 = $t80;
$l35 = 0.0;
do {
$t81 = (((int)(($l4 > (0.0)))) === 0);
if ($t81) { break 1; }
$l35 = __fdiv(($l9 * (1000.0)), $l4);
$l34 = __fdiv(($l8 * (1000.0)), $l4);
} while (false);
$l36 = 0;
$l11 = 0;
do {
$t82 = ($l23 === 0);
if ($t82) { break 1; }
F138::run(($l13 + 256) & 0xFFFFFFFF, 0, 0, 0, 4, $l23, 0, 4178815051);
$t83 = __loadI32($l13 + 256);
$l11 = $t83;
$t84 = __loadI64($l13 + 272);
$l36 = $t84;
} while (false);
__storeI64($l13 + 504, $l36);
__storeI64($l13 + 496, 0);
__storeI32($l13 + 492, 0);
__storeI32($l13 + 488, $l11);
__storeI328($l13 + 487, 0);
$l37 = -(__f32($l34));
$l32 = __mul32($l16, 1384);
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l28 = 0;
$l18 = 0;
$l20 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l26 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0.0;
$l29 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l52 = $l26 & $l22;
$l53 = 0.0;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = (__ltu64($l23, $l43)) ? $l43 : $l23;
$t85 = __loadI64($l13 + 552);
$l54 = $t85;
$t86 = __loadI64($l13 + 544);
$l33 = $t86;
$l27 = $l43;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t87 = __loadI32($l13 + 512);
$l55 = $t87;
$l25 = ($l27 & 0xFFFFFFFF);
$l24 = ($l55 + (__mul32($l25, 20))) & 0xFFFFFFFF;
$l31 = ($l24 + 34) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l24;
$t88 = ($l21 === $l27);
if ($t88) { break 2; }
$l27 = __add64($l27, 1);
$t89 = __loadI328U((($l11 + 14) & 0xFFFFFFFF));
$t90 = ($t89 === 0);
if ($t90) { break 4; }
do {
$l19 = ($l11 + 12) & 0xFFFFFFFF;
$t91 = __loadI3216U($l19);
$t92 = $t91;
if ($t92) { break 1; }
$t93 = __loadI32($l11);
F1283::run($l0, $t93);
} while (false);
do {
$t94 = __loadI32($l11);
$l24 = $t94;
$t95 = ($l24 === 0);
if ($t95) { break 1; }
$t96 = ($l24 === 57344);
if ($t96) { break 1; }
$t97 = __loadI64($l0 + 32);
$l43 = $t97;
$t98 = !__ltu64($l17, $l43);
if ($t98) { break 14; }
$t99 = __loadI32($l0 + 24);
$l30 = $t99;
do {
$t100 = __loadI64($l0 + 40);
$t101 = ($t100 !== 0);
if ($t101) { break 1; }
__storeI64($l13 + 872, 0);
__storeI64($l13 + 888, 0);
__storeI64($l13 + 880, $l43);
__storeI32($l13 + 872, $l30);
F237::run(($l13 + 872) & 0xFFFFFFFF, $l43, $l43, 4178815051);
$t102 = __loadI32($l13 + 872);
$l30 = $t102;
__storeI32($l0 + 24, $l30);
$t103 = __loadI64($l13 + 880);
__storeI64($l0 + 32, $t103);
$t104 = __loadI64($l13 + 888);
__storeI64($l0 + 40, $t104);
} while (false);
$t105 = F240::run(($l30 + $l32) & 0xFFFFFFFF, 65535, $l24, 65535);
F1287::run($l1, $t105);
$t106 = __loadI32($l13 + 488);
$l24 = $t106;
do {
$t107 = __ltu64($l20, $l36);
if ($t107) { break 1; }
F68::run(($l13 + 96) & 0xFFFFFFFF, $l24, $l20, $l36, 4, 4178815051);
__storeI64($l13 + 488, 0);
$t108 = __loadI32($l13 + 96);
$l24 = $t108;
__storeI32($l13 + 488, $l24);
$t109 = __loadI64($l13 + 104);
$l36 = $t109;
} while (false);
__storeF32((($l24 + (((($l20 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l37);
$l20 = __add64($l20, 1);
$t110 = ($l34 == (0.0));
if ($t110) { break 1; }
$l18 = 1;
} while (false);
$l31 = ($l31 + 20) & 0xFFFFFFFF;
$l24 = ($l11 + 20) & 0xFFFFFFFF;
$l25 = ($l25 + 1) & 0xFFFFFFFF;
$t111 = __loadI3216U($l19);
$l19 = $t111;
$t112 = ($l19 === 65535);
if ($t112) { continue 1; }
break;
}
$t113 = __loadI64($l0 + 32);
$l43 = $t113;
$t114 = !__ltu64($l17, $l43);
if ($t114) { break 11; }
$t115 = __loadI32($l0 + 24);
$l31 = $t115;
do {
$t116 = __loadI64($l0 + 40);
$t117 = ($t116 !== 0);
if ($t117) { break 1; }
__storeI64($l13 + 848, 0);
__storeI64($l13 + 864, 0);
__storeI64($l13 + 856, $l43);
__storeI32($l13 + 848, $l31);
F237::run(($l13 + 848) & 0xFFFFFFFF, $l43, $l43, 4178815051);
$t118 = __loadI32($l13 + 848);
$l31 = $t118;
__storeI32($l0 + 24, $l31);
$t119 = __loadI64($l13 + 856);
__storeI64($l0 + 32, $t119);
$t120 = __loadI64($l13 + 864);
__storeI64($l0 + 40, $t120);
} while (false);
$t121 = F240::run(($l31 + $l32) & 0xFFFFFFFF, $l19, 0, 65535);
$l24 = $t121;
$t122 = __loadF32($l11 + 4);
$l56 = __f32(($l4 * (__fdiv(($l51 + $t122), (1000.0)))));
$t123 = __loadI32($l13 + 536);
$l31 = $t123;
do {
$t124 = __ltu64($l33, $l54);
if ($t124) { break 1; }
F68::run(($l13 + 80) & 0xFFFFFFFF, $l31, $l33, $l54, 4, 4178815051);
__storeI64($l13 + 536, 0);
$t125 = __loadI32($l13 + 80);
$l31 = $t125;
__storeI32($l13 + 536, $l31);
$t126 = __loadI64($l13 + 88);
$l54 = $t126;
} while (false);
__storeF32((($l31 + (((($l33 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l56);
$t127 = __loadF32($l11 + 8);
$l56 = __f32(($l4 * (__fdiv($t127, (1000.0)))));
do {
$l43 = __add64($l33, 1);
$t128 = __ltu64($l43, $l54);
if ($t128) { break 1; }
F68::run(($l13 + 64) & 0xFFFFFFFF, $l31, $l43, $l54, 4, 4178815051);
__storeI64($l13 + 536, 0);
$t129 = __loadI32($l13 + 64);
$l31 = $t129;
__storeI32($l13 + 536, $l31);
$t130 = __loadI64($l13 + 72);
$l54 = $t130;
} while (false);
__storeF32((($l31 + (((($l43 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l56);
$l56 = __f32((float)($l24 & 65535));
do {
$l43 = __add64($l33, 2);
$t131 = __ltu64($l43, $l54);
if ($t131) { break 1; }
F68::run(($l13 + 48) & 0xFFFFFFFF, $l31, $l43, $l54, 4, 4178815051);
__storeI64($l13 + 536, 0);
$t132 = __loadI32($l13 + 48);
$l31 = $t132;
__storeI32($l13 + 536, $l31);
$t133 = __loadI64($l13 + 56);
$l54 = $t133;
} while (false);
__storeF32((($l31 + (((($l43 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l56);
$l33 = __add64($l33, 3);
continue 2;
} while (false);
break;
}
__storeI64($l13 + 504, $l36);
__storeI64($l13 + 496, $l20);
__storeI328($l13 + 487, $l18);
__storeI64($l13 + 552, $l54);
__storeI64($l13 + 544, $l33);
do {
$t134 = __loadI64($l13 + 528);
$t135 = ($t134 === 0);
if ($t135) { break 1; }
$t136 = __loadI6432U($l13 + 512);
F70::run($t136);
} while (false);
$t137 = (($l26 & 1) === 0);
if ($t137) { break 11; }
$t138 = __loadI64($l0 + 32);
$l27 = $t138;
$t139 = !__ltu64($l17, $l27);
if ($t139) { break 6; }
$l31 = (($l41 === 0)) ? 437376 : $l38;
$t140 = __loadI32($l0 + 24);
$l11 = $t140;
do {
$t141 = __loadI64($l0 + 40);
$t142 = ($t141 !== 0);
if ($t142) { break 1; }
__storeI64($l13 + 752, 0);
__storeI64($l13 + 768, 0);
__storeI64($l13 + 760, $l27);
__storeI32($l13 + 752, $l11);
F237::run(($l13 + 752) & 0xFFFFFFFF, $l27, $l27, 4178815051);
$t143 = __loadI32($l13 + 752);
$l11 = $t143;
__storeI32($l0 + 24, $l11);
$t144 = __loadI64($l13 + 760);
__storeI64($l0 + 32, $t144);
$t145 = __loadI64($l13 + 768);
__storeI64($l0 + 40, $t145);
} while (false);
$t146 = F1288::run(($l11 + (__mul32($l16, 1384))) & 0xFFFFFFFF, $l1, ($l13 + 488) & 0xFFFFFFFF, $l48, $l47, $l46, $l45, $l44, $l53, $l31, $l41, 0.0, $l34, $l35, ($l13 + 487) & 0xFFFFFFFF);
$t147 = (((int)(($l40 === 0))) === 0);
if ($t147) { break 12; }
break 13;
} while (false);
__storeI64($l13 + 552, $l54);
__storeI64($l13 + 544, $l33);
$l57 = 0.0;
do {
$t148 = (($l52 & 1) === 0);
if ($t148) { break 1; }
do {
$t149 = (__s32((__s8_32($l49 & 255))) > __s32(4294967295));
if ($t149) { break 1; }
$t150 = __loadI328S($l11 + 18);
$t151 = (__s32($t150) >= __s32(0));
if ($t151) { break 1; }
$t152 = __loadI64($l0 + 32);
$t153 = !__ltu64($l17, $t152);
if ($t153) { break 9; }
$t154 = __loadI32($l0 + 24);
$t155 = __loadI3216U($l11 + 12);
$t156 = F223::run(($t154 + $l32) & 0xFFFFFFFF, $t155, $l50);
$l57 = $t156;
break 2;
} while (false);
$t157 = __loadI64($l0 + 32);
$t158 = !__ltu64($l17, $t157);
if ($t158) { break 7; }
$t159 = __loadI32($l0 + 24);
$t160 = __loadI3216U($l11 + 12);
$t161 = F223::run(($t159 + $l32) & 0xFFFFFFFF, $l50, $t160);
$l57 = $t161;
} while (false);
$l43 = (__ltu64($l27, $l23)) ? $l23 : $l27;
$l21 = $l27;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t162 = !__ltu64($l21, $l23);
if ($t162) { break 1; }
$t163 = __loadI328U($l31);
$t164 = ($t163 === 1);
if ($t164) { break 2; }
$l43 = $l21;
} while (false);
$t165 = __loadI64($l0 + 32);
$t166 = !__ltu64($l17, $t165);
if ($t166) { break 3; }
$t167 = __loadI328S($l11 + 18);
$l31 = $t167;
$t168 = __loadI32($l0 + 24);
$t169 = __loadI3216U($l11 + 12);
$t170 = F738::run(($t168 + $l32) & 0xFFFFFFFF, $t169);
$l19 = $t170 & 65535;
$l58 = (float)$l19;
do {
do {
do {
$t171 = __loadI32($l11);
$l24 = $t171;
$t172 = ($l24 === 0);
if ($t172) { break 1; }
$t173 = ($l24 === 57344);
if ($t173) { break 1; }
__storeI64($l13 + 504, $l36);
__storeI64($l13 + 496, $l20);
__storeI328($l13 + 487, $l18);
$t174 = $l26 & 1;
if ($t174) { break 2; }
$l20 = $l41;
$l53 = $l57;
break 3;
} while (false);
$l51 = $l51 + $l57;
do {
$t175 = __loadI3216U($l11 + 12);
$l11 = $t175;
$t176 = ($l11 === 65535);
if ($t176) { break 1; }
$t177 = __loadI64($l0 + 32);
$l21 = $t177;
$t178 = !__ltu64($l17, $l21);
if ($t178) { break 8; }
$t179 = __loadI32($l0 + 24);
$l24 = $t179;
do {
$t180 = __loadI64($l0 + 40);
$t181 = ($t180 !== 0);
if ($t181) { break 1; }
__storeI64($l13 + 824, 0);
__storeI64($l13 + 840, 0);
__storeI64($l13 + 832, $l21);
__storeI32($l13 + 824, $l24);
F237::run(($l13 + 824) & 0xFFFFFFFF, $l21, $l21, 4178815051);
$t182 = __loadI32($l13 + 824);
$l24 = $t182;
__storeI32($l0 + 24, $l24);
$t183 = __loadI64($l13 + 832);
__storeI64($l0 + 32, $t183);
$t184 = __loadI64($l13 + 840);
__storeI64($l0 + 40, $t184);
} while (false);
$l56 = __f32(($l4 * (__fdiv($l51, (1000.0)))));
$t185 = F240::run(($l24 + $l32) & 0xFFFFFFFF, $l11, 0, 65535);
$l24 = $t185;
$t186 = __loadI32($l13 + 536);
$l11 = $t186;
do {
$t187 = __ltu64($l33, $l54);
if ($t187) { break 1; }
F68::run(($l13 + 240) & 0xFFFFFFFF, $l11, $l33, $l54, 4, 4178815051);
__storeI64($l13 + 536, 0);
$t188 = __loadI32($l13 + 240);
$l11 = $t188;
__storeI32($l13 + 536, $l11);
$t189 = __loadI64($l13 + 248);
$l54 = $t189;
__storeI64($l13 + 552, $l54);
} while (false);
__storeF32((($l11 + (((($l33 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l56);
do {
$l21 = __add64($l33, 1);
$t190 = __ltu64($l21, $l54);
if ($t190) { break 1; }
F68::run(($l13 + 224) & 0xFFFFFFFF, $l11, $l21, $l54, 4, 4178815051);
__storeI64($l13 + 536, 0);
$t191 = __loadI32($l13 + 224);
$l11 = $t191;
__storeI32($l13 + 536, $l11);
$t192 = __loadI64($l13 + 232);
$l54 = $t192;
__storeI64($l13 + 552, $l54);
} while (false);
__storeI32((($l11 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
$l56 = __f32((float)($l24 & 65535));
do {
$l21 = __add64($l33, 2);
$t193 = __ltu64($l21, $l54);
if ($t193) { break 1; }
F68::run(($l13 + 208) & 0xFFFFFFFF, $l11, $l21, $l54, 4, 4178815051);
__storeI64($l13 + 536, 0);
$t194 = __loadI32($l13 + 208);
$l11 = $t194;
__storeI32($l13 + 536, $l11);
$t195 = __loadI64($l13 + 216);
__storeI64($l13 + 552, $t195);
} while (false);
__storeF32((($l11 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l56);
__storeI64($l13 + 544, __add64($l33, 3));
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t196 = (__s32($l31) > __s32(4294967295));
if ($t196) { break 1; }
$l21 = $l43;
break 2;
} while (false);
$t197 = (($l26 & 1) === 0);
if ($t197) { break 4; }
$l21 = $l27;
break 2;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t198 = __loadI32($l13 + 512);
$l24 = $t198;
$l11 = ((($l24 + (__mul32((($l21 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF) + 4294967276) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t199 = !__ltu64($l27, $l21);
if ($t199) { break 4; }
$l21 = __add64($l21, -1);
do {
do {
$t200 = __loadI32($l11);
$l31 = $t200;
$t201 = ($l31 === 57344);
if ($t201) { break 1; }
$t202 = $l31;
if ($t202) { break 2; }
} while (false);
$l11 = ($l11 + 4294967276) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t203 = __ltu64($l28, $l42);
if ($t203) { break 1; }
F68::run(($l13 + 160) & 0xFFFFFFFF, $l39, $l28, $l42, 4, 4178815051);
$t204 = __loadI32($l13 + 160);
$l39 = $t204;
$t205 = __loadI64($l13 + 168);
$l42 = $t205;
} while (false);
__storeI32((($l39 + (((($l28 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l31);
$l28 = __add64($l28, 1);
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l33 = (__ltu64($l43, $l21)) ? $l21 : $l43;
$t206 = __loadI32($l13 + 512);
$l24 = $t206;
$l11 = ($l24 + (__mul32((($l21 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t207 = ($l33 === $l21);
if ($t207) { break 3; }
$l21 = __add64($l21, 1);
do {
do {
$t208 = __loadI32($l11);
$l31 = $t208;
$t209 = ($l31 === 57344);
if ($t209) { break 1; }
$t210 = $l31;
if ($t210) { break 2; }
} while (false);
$l11 = ($l11 + 20) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t211 = __ltu64($l41, $l40);
if ($t211) { break 1; }
F68::run(($l13 + 192) & 0xFFFFFFFF, $l38, $l41, $l40, 4, 4178815051);
$t212 = __loadI32($l13 + 192);
$l38 = $t212;
$t213 = __loadI64($l13 + 200);
$l40 = $t213;
} while (false);
__storeI32((($l38 + (((($l41 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l31);
$l41 = __add64($l41, 1);
continue 1;
}
} while (false);
$t214 = __loadI64($l13 + 520);
$l21 = $t214;
F1289::run($l0, $l17, (($l21 === 0)) ? 437376 : $l24, $l21, $l27, $l43, $l51, $l58, $l4, ($l13 + 536) & 0xFFFFFFFF);
$t215 = (($l26 & 1) === 0);
if ($t215) { break 2; }
$l53 = $l53 + ($l34 + ($l57 + $l58));
break 3;
} while (false);
$t216 = __loadI32($l13 + 512);
$l24 = $t216;
$t217 = __loadI64($l13 + 520);
$l21 = $t217;
F1289::run($l0, $l17, (($l21 === 0)) ? 437376 : $l24, $l21, $l27, $l43, $l51, $l58, $l4, ($l13 + 536) & 0xFFFFFFFF);
} while (false);
$t218 = ($l19 === 0);
if ($t218) { break 1; }
$t219 = F1217::run($l58);
$l59 = $t219;
$t220 = __loadI64($l0 + 32);
$l27 = $t220;
$t221 = !__ltu64($l17, $l27);
if ($t221) { break 9; }
$l31 = (($l59 != $l59)) ? 0 : (__sat_u32((__fmin((__fmax($l59, (0.0))), (65535.0)))));
$t222 = __loadI32($l0 + 24);
$l11 = $t222;
do {
$t223 = __loadI64($l0 + 40);
$t224 = ($t223 !== 0);
if ($t224) { break 1; }
__storeI64($l13 + 800, 0);
__storeI64($l13 + 816, 0);
__storeI64($l13 + 808, $l27);
__storeI32($l13 + 800, $l11);
F237::run(($l13 + 800) & 0xFFFFFFFF, $l27, $l27, 4178815051);
$t225 = __loadI32($l13 + 800);
$l11 = $t225;
__storeI32($l0 + 24, $l11);
$t226 = __loadI64($l13 + 808);
__storeI64($l0 + 32, $t226);
$t227 = __loadI64($l13 + 816);
__storeI64($l0 + 40, $t227);
} while (false);
$t228 = F240::run(($l11 + $l32) & 0xFFFFFFFF, 65535, 0, $l31);
F1287::run($l1, $t228);
$t229 = __loadI32($l13 + 488);
$l11 = $t229;
do {
$t230 = __ltu64($l20, $l36);
if ($t230) { break 1; }
F68::run(($l13 + 176) & 0xFFFFFFFF, $l11, $l20, $l36, 4, 4178815051);
__storeI64($l13 + 488, 0);
$t231 = __loadI32($l13 + 176);
$l11 = $t231;
__storeI32($l13 + 488, $l11);
$t232 = __loadI64($l13 + 184);
$l36 = $t232;
} while (false);
__storeI32((($l11 + (((($l20 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
$l20 = __add64($l20, 1);
} while (false);
$l51 = $l51 + ($l34 + $l58);
$l29 = ($l29 + ($l4 * (__fdiv($l57, (1000.0))))) + ($l8 + ($l4 * (__fdiv($l58, (1000.0)))));
$l11 = ($l24 + (__mul32($l25, 20))) & 0xFFFFFFFF;
$t233 = __loadI328U($l11 + 18);
$l49 = $t233;
$t234 = __loadI3216U($l11 + 12);
$l50 = $t234;
$l52 = $l22;
continue 6;
} while (false);
$l60 = (float)__s32($l44);
$l59 = $l53 + $l60;
$l24 = 0;
do {
do {
$t235 = (((((int)(($l57 == (0.0)))) | $l46) & 1) === 0);
if ($t235) { break 1; }
$l60 = $l57;
break 2;
} while (false);
$t236 = F1217::run($l59 + $l57);
$t237 = __loadI328U($l11 + 15);
$l24 = ((int)(((((__sat_s32($t236)) + 4294901762) & 0xFFFFFFFF) < 4294901763))) | $t237;
$l19 = $l24 & 1;
$l53 = ($l19) ? $l53 : ($l53 + $l57);
$l59 = $l53 + $l60;
$l60 = ($l19) ? $l57 : (0.0);
$l24 = $l24 ^ 1;
} while (false);
$t238 = __loadI64($l0 + 32);
$l21 = $t238;
$t239 = !__ltu64($l17, $l21);
if ($t239) { break 8; }
$l30 = (($l41 === 0)) ? 437376 : $l38;
$t240 = __loadI32($l0 + 24);
$l19 = $t240;
do {
$t241 = __loadI64($l0 + 40);
$t242 = ($t241 !== 0);
if ($t242) { break 1; }
__storeI64($l13 + 776, 0);
__storeI64($l13 + 792, 0);
__storeI64($l13 + 784, $l21);
__storeI32($l13 + 776, $l19);
F237::run(($l13 + 776) & 0xFFFFFFFF, $l21, $l21, 4178815051);
$t243 = __loadI32($l13 + 776);
$l19 = $t243;
__storeI32($l0 + 24, $l19);
$t244 = __loadI64($l13 + 784);
__storeI64($l0 + 32, $t244);
$t245 = __loadI64($l13 + 792);
__storeI64($l0 + 40, $t245);
} while (false);
$l20 = ($l38) ? 0 : $l41;
$t246 = F1288::run(($l19 + $l32) & 0xFFFFFFFF, $l1, ($l13 + 488) & 0xFFFFFFFF, $l48, $l47, $l46, $l45, $l44, $l53, $l30, $l41, $l60, $l34, $l35, ($l13 + 487) & 0xFFFFFFFF);
$l53 = $t246;
$l53 = ($l24 & 1) ? ($l53 - ($l59 - $l57)) : ($l57 + ($l53 - $l59));
$t247 = __loadI32($l11);
$l24 = $t247;
$t248 = __loadI328U($l13 + 487);
$l18 = $t248;
} while (false);
$l57 = $l4 * (__fdiv($l57, (1000.0)));
do {
do {
$t249 = __loadI3216U($l11 + 12);
$l48 = $t249;
$t250 = ($l48 === 0);
if ($t250) { break 1; }
$l47 = $l24;
break 2;
} while (false);
F1283::run($l0, $l24);
$t251 = __loadI32($l11);
$l47 = $t251;
$t252 = __loadI3216U($l11 + 12);
$l48 = $t252;
} while (false);
$l51 = $l51 + $l53;
$l29 = $l29 + $l57;
$t253 = __loadI328U($l11 + 15);
$l46 = $t253;
$l19 = ($l46 ^ 1) | ((int)(($l43 !== $l23)));
do {
do {
$l30 = (int)((__s32($l31) < __s32(0)));
$t254 = $l30;
if ($t254) { break 1; }
$l21 = $l27;
break 2;
} while (false);
$l11 = ((($l20 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l21 = $l28;
$l31 = $l39;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t255 = ($l21 === 0);
if ($t255) { break 2; }
$t256 = __loadI32($l31);
$l24 = $t256;
do {
$t257 = __ltu64($l20, $l40);
if ($t257) { break 1; }
F68::run(($l13 + 128) & 0xFFFFFFFF, $l38, $l20, $l40, 4, 4178815051);
$t258 = __loadI32($l13 + 128);
$l38 = $t258;
$t259 = __loadI64($l13 + 136);
$l40 = $t259;
} while (false);
__storeI32((($l38 + $l11) & 0xFFFFFFFF), $l24);
$l21 = __add64($l21, -1);
$l31 = ($l31 + 4) & 0xFFFFFFFF;
$l11 = ($l11 + 4) & 0xFFFFFFFF;
$l20 = __add64($l20, 1);
continue 1;
}
} while (false);
$l28 = ($l39) ? 0 : $l28;
$l21 = $l43;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t260 = __loadI32($l13 + 512);
$l55 = $t260;
$l11 = ((($l55 + (__mul32((($l21 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF) + 4294967276) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t261 = !__ltu64($l27, $l21);
if ($t261) { break 19; }
$l21 = __add64($l21, -1);
do {
do {
$t262 = __loadI32($l11);
$l31 = $t262;
$t263 = ($l31 === 57344);
if ($t263) { break 1; }
$t264 = $l31;
if ($t264) { break 2; }
} while (false);
$l11 = ($l11 + 4294967276) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t265 = __ltu64($l20, $l40);
if ($t265) { break 1; }
F68::run(($l13 + 112) & 0xFFFFFFFF, $l38, $l20, $l40, 4, 4178815051);
$t266 = __loadI32($l13 + 112);
$l38 = $t266;
$t267 = __loadI64($l13 + 120);
$l40 = $t267;
} while (false);
__storeI32((($l38 + (((($l20 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l31);
$l20 = __add64($l20, 1);
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l33 = (__ltu64($l21, $l43)) ? $l43 : $l21;
$l11 = ($l55 + (__mul32((($l21 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t268 = ($l33 === $l21);
if ($t268) { break 18; }
$l21 = __add64($l21, 1);
do {
do {
$t269 = __loadI32($l11);
$l31 = $t269;
$t270 = ($l31 === 57344);
if ($t270) { break 1; }
$t271 = $l31;
if ($t271) { break 2; }
} while (false);
$l11 = ($l11 + 20) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t272 = __ltu64($l20, $l40);
if ($t272) { break 1; }
F68::run(($l13 + 144) & 0xFFFFFFFF, $l38, $l20, $l40, 4, 4178815051);
$t273 = __loadI32($l13 + 144);
$l38 = $t273;
$t274 = __loadI64($l13 + 152);
$l40 = $t274;
} while (false);
__storeI32((($l38 + (((($l20 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l31);
$l20 = __add64($l20, 1);
$t275 = __loadI32($l13 + 512);
$l55 = $t275;
continue 1;
}
} while (false);
$l31 = ($l31 + 20) & 0xFFFFFFFF;
$l21 = __add64($l21, 1);
continue 1;
}
} while (false);
break;
}
F41::run(2089407525, 538);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 587);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 714);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 820);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1086);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 491);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 480);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 407);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 373);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t276 = ($l40 === 0);
if ($t276) { break 2; }
} while (false);
F70::run($l38);
} while (false);
$t277 = __loadI64($l13 + 496);
$l27 = $t277;
$l11 = ((($l27 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t278 = __loadI328U($l13 + 487);
$l24 = $t278;
$t279 = __loadI64($l13 + 504);
$l21 = $t279;
$l30 = __mul32($l16, 1384);
$l31 = $l39;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t280 = ($l28 === 0);
if ($t280) { break 1; }
$t281 = __loadI64($l0 + 32);
$l20 = $t281;
$t282 = __ltu64($l17, $l20);
if ($t282) { break 2; }
F41::run(2089407525, 1112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t283 = ($l42 === 0);
if ($t283) { break 1; }
F70::run($l39);
} while (false);
$t284 = (($l24 & 1) === 0);
if ($t284) { break 3; }
$t285 = __loadI32($l13 + 488);
$l11 = $t285;
$l0 = $l11;
break 4;
} while (false);
$t286 = __loadI32($l0 + 24);
$l25 = $t286;
$t287 = __loadI32($l31);
$l19 = $t287;
do {
$t288 = __loadI64($l0 + 40);
$t289 = ($t288 !== 0);
if ($t289) { break 1; }
__storeI64($l13 + 728, 0);
__storeI64($l13 + 744, 0);
__storeI64($l13 + 736, $l20);
__storeI32($l13 + 728, $l25);
F237::run(($l13 + 728) & 0xFFFFFFFF, $l20, $l20, 4178815051);
$t290 = __loadI32($l13 + 728);
$l25 = $t290;
__storeI32($l0 + 24, $l25);
$t291 = __loadI64($l13 + 736);
__storeI64($l0 + 32, $t291);
$t292 = __loadI64($l13 + 744);
__storeI64($l0 + 40, $t292);
} while (false);
$t293 = F240::run(($l25 + $l30) & 0xFFFFFFFF, 65535, $l19, 65535);
F1287::run($l1, $t293);
$t294 = __loadI32($l13 + 488);
$l25 = $t294;
do {
$t295 = __ltu64($l27, $l21);
if ($t295) { break 1; }
F68::run(($l13 + 32) & 0xFFFFFFFF, $l25, $l27, $l21, 4, 4178815051);
__storeI64($l13 + 488, 0);
$t296 = __loadI32($l13 + 32);
$l25 = $t296;
__storeI32($l13 + 488, $l25);
$t297 = __loadI64($l13 + 40);
$l21 = $t297;
} while (false);
__storeF32((($l25 + $l11) & 0xFFFFFFFF), $l37);
$l24 = (($l34 != (0.0))) ? 1 : $l24;
$l28 = __add64($l28, -1);
$l31 = ($l31 + 4) & 0xFFFFFFFF;
$l11 = ($l11 + 4) & 0xFFFFFFFF;
$l27 = __add64($l27, 1);
continue 1;
}
} while (false);
$t298 = ($l21 === 0);
if ($t298) { break 3; }
$t299 = __loadI32($l13 + 488);
$l11 = $t299;
break 2;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t300 = ($l27 === 0);
if ($t300) { break 2; }
$t301 = __loadF32($l0);
F1290::run($l1, $t301);
$l27 = __add64($l27, -1);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t302 = ($l21 === 0);
if ($t302) { break 2; }
} while (false);
F70::run($l11);
} while (false);
$l31 = (int)(($l33 !== 0));
$l25 = (int)(($l54 === 0));
$l9 = 0.0;
break 18;
} while (false);
$l41 = $l20;
$l45 = $l30 & $l19;
$l44 = __sat_s32($l58);
$t303 = __loadI64($l13 + 520);
$l21 = $t303;
F1289::run($l0, $l17, (($l21 === 0)) ? 437376 : $l55, $l21, $l27, $l43, $l51, $l58, $l4, ($l13 + 536) & 0xFFFFFFFF);
$l57 = $l34 + $l58;
$l11 = ($l55 + (__mul32($l25, 20))) & 0xFFFFFFFF;
$t304 = __loadI328U($l11 + 15);
$l31 = $t304;
$l51 = $l51 + (($l31) ? ($l35 + $l57) : $l57);
$l29 = $l29 + (($l8 + ($l4 * (__fdiv($l58, (1000.0))))) + (($l31) ? $l9 : (0.0)));
$t305 = __loadI328U($l11 + 18);
$l49 = $t305;
$t306 = __loadI3216U($l11 + 12);
$l50 = $t306;
$l26 = 1;
$t307 = __loadI64($l13 + 504);
$l36 = $t307;
$t308 = __loadI64($l13 + 496);
$l20 = $t308;
continue 1;
}
} while (false);
F41::run(2089407525, 264);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2089407525, 243);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 229);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 235);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 214);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 219);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 213);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 190);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2089407525, 175);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t309 = __loadI64($l0 + 32);
$l27 = $t309;
$t310 = !__ltu64($l17, $l27);
if ($t310) { break 1; }
$l11 = ((int)(($l8 != (0.0)))) | ((int)((($l11 & 255) === 1)));
$l19 = (int)(($l4 > (0.0)));
$t311 = __loadI32($l3);
$l30 = $t311;
$l34 = \floor((($l4 * (85.33333333333333)) + (1.0E-9)));
$t312 = __loadI32($l0 + 24);
$l31 = $t312;
do {
$t313 = __loadI64($l0 + 40);
$t314 = ($t313 !== 0);
if ($t314) { break 1; }
__storeI64($l13 + 704, 0);
__storeI64($l13 + 720, 0);
__storeI64($l13 + 712, $l27);
__storeI32($l13 + 704, $l31);
F237::run(($l13 + 704) & 0xFFFFFFFF, $l27, $l27, 4178815051);
$t315 = __loadI32($l13 + 704);
$l31 = $t315;
__storeI32($l0 + 24, $l31);
$t316 = __loadI64($l13 + 712);
__storeI64($l0 + 32, $t316);
$t317 = __loadI64($l13 + 720);
__storeI64($l0 + 40, $t317);
} while (false);
$l26 = $l19 & $l11;
$l57 = $l34 * (0.01171875);
do {
do {
do {
$t318 = ($l4 <= (0.0));
if ($t318) { break 1; }
$l11 = ($l31 + (__mul32($l16, 1384))) & 0xFFFFFFFF;
$t319 = __loadF64($l11 + 888);
$t320 = __loadI328U($l11 + 896);
$t321 = (((((int)(($t319 != $l4))) | ($l26 ^ $t320)) & 1) === 0);
if ($t321) { break 1; }
$l52 = ($l11 + 840) & 0xFFFFFFFF;
$l24 = 0;
$l27 = 0;
F138::run(($l13 + 352) & 0xFFFFFFFF, 0, 0, 0, 8, 95, 0, 2746584727);
$t322 = __loadI64($l13 + 368);
$l33 = $t322;
$t323 = __loadI32($l13 + 352);
$l32 = $t323;
F138::run(($l13 + 328) & 0xFFFFFFFF, 0, 0, 0, 4, 95, 0, 2746584727);
$l31 = 64;
$t324 = __loadI32($l13 + 328);
$l55 = $t324;
$t325 = __loadI64($l13 + 344);
$l23 = $t325;
$l25 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t326 = ($l27 === 95);
if ($t326) { break 2; }
$l28 = __add64($l27, 32);
$t327 = __loadI64($l11 + 336);
$t328 = !__ltu64($l28, $t327);
if ($t328) { break 5; }
$t329 = __loadI32($l11 + 328);
$t330 = __loadI3216U((($t329 + $l31) & 0xFFFFFFFF));
$l29 = (float)$t330;
do {
do {
$t331 = ($l26 === 0);
if ($t331) { break 1; }
$t332 = __loadI64($l11 + 312);
$t333 = !__ltu64($l28, $t332);
if ($t333) { break 6; }
$t334 = __loadI32($l11 + 304);
$t335 = __loadI3216U((($t334 + $l31) & 0xFFFFFFFF));
$t336 = F221::run($l11, $t335, $l57);
$l34 = $t336;
break 2;
} while (false);
$l34 = $l4 * (__fdiv($l29, (1000.0)));
} while (false);
do {
$t337 = __ltu64($l27, $l33);
if ($t337) { break 1; }
F68::run(($l13 + 312) & 0xFFFFFFFF, $l32, $l27, $l33, 8, 2746584727);
$t338 = __loadI32($l13 + 312);
$l32 = $t338;
$t339 = __loadI64($l13 + 320);
$l33 = $t339;
} while (false);
__storeF64((($l32 + $l24) & 0xFFFFFFFF), $l34);
$l37 = __f32(((__fdiv(($l34 * (1000.0)), $l4)) - $l29));
do {
$t340 = __ltu64($l27, $l23);
if ($t340) { break 1; }
F68::run(($l13 + 296) & 0xFFFFFFFF, $l55, $l27, $l23, 4, 2746584727);
$t341 = __loadI32($l13 + 296);
$l55 = $t341;
$t342 = __loadI64($l13 + 304);
$l23 = $t342;
} while (false);
__storeF32((($l55 + $l25) & 0xFFFFFFFF), $l37);
$l27 = __add64($l27, 1);
$l31 = ($l31 + 2) & 0xFFFFFFFF;
$l24 = ($l24 + 8) & 0xFFFFFFFF;
$l25 = ($l25 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1291::run($l52);
__storeI328($l11 + 896, $l26);
__storeF64($l11 + 888, $l4);
__storeI64($l11 + 880, $l23);
__storeI64($l11 + 872, 95);
__storeI32($l11 + 868, 0);
__storeI32($l11 + 864, $l55);
__storeI64($l11 + 856, $l33);
__storeI64($l11 + 848, 95);
__storeI32($l11 + 844, 0);
__storeI32($l11 + 840, $l32);
} while (false);
do {
do {
$t343 = (((int)(($l4 > (0.0)))) === 0);
if ($t343) { break 1; }
$t344 = (($l22 & 1) === 0);
if ($t344) { break 1; }
$t345 = __loadI64($l0 + 32);
$t346 = !__ltu64($l17, $t345);
if ($t346) { break 2; }
$t347 = __loadI32($l0 + 24);
$t348 = __loadI64((((($t347 + (__mul32($l16, 1384))) & 0xFFFFFFFF) + 1224) & 0xFFFFFFFF));
$l19 = (int)(($t348 !== 0));
} while (false);
$l25 = (($l20 < -6917529027641081856)) ? $l3 : $l30;
$l19 = $l19 ^ 1;
$l32 = __mul32($l16, 1384);
$l46 = $l26 ^ 4294967295;
$l33 = 0;
$l16 = 0;
$l52 = 0;
$l39 = 0;
$l27 = 0;
$l29 = 0.0;
$l24 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t349 = __ltu64($l27, $l21);
if ($t349) { break 1; }
$l31 = 0;
$l9 = 0.0;
$l25 = 1;
$l33 = 0;
break 13;
} while (false);
$t350 = __loadI328U((($l25 + (($l27 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l11 = $t350;
$l28 = $l11;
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
$l30 = ($l11 + 4294967264) & 0xFFFFFFFF;
$l31 = $l30 & 255;
$t351 = $l19 | ((int)(($l31 > 94)));
if ($t351) { break 1; }
$t352 = ((int)(($l9 != (0.0)))) & ((int)(($l11 === 32)));
if ($t352) { break 2; }
$l49 = $l52 & 255;
$t353 = $l16 & ((int)(($l49 === 0)));
if ($t353) { break 2; }
do {
$t354 = __loadI64($l0 + 32);
$t355 = !__ltu64($l17, $t354);
if ($t355) { break 1; }
do {
$t356 = __loadI32($l0 + 24);
$l55 = ($t356 + $l32) & 0xFFFFFFFF;
$t357 = __loadI64($l55 + 1176);
$t358 = !__ltu64($l28, $t357);
if ($t358) { break 1; }
$l23 = $l30 & 255;
$t359 = __loadI32($l55 + 1168);
$t360 = __loadI3216U((($t359 + (($l11 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l38 = $t360;
$l30 = 0;
do {
do {
do {
$t361 = ((($l16 & $l22) & 1) === 0);
if ($t361) { break 1; }
$l30 = ($l49 + 4294967264) & 0xFFFFFFFF;
$t362 = (($l30 & 255) !== $l30);
if ($t362) { break 3; }
$l20 = __add64((__mul64(($l30 & 255), 95)), $l23);
$t363 = __loadI64($l55 + 1224);
$t364 = !__ltu64($l20, $t363);
if ($t364) { break 2; }
$t365 = __loadI32($l55 + 1216);
$t366 = __loadI3216U((($t365 + (((($l20 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l30 = $t366;
} while (false);
$t367 = (($l38 & 65535) === 0);
if ($t367) { break 6; }
$l49 = $l30 & 65535;
$t368 = ($l49 === 32768);
if ($t368) { break 6; }
do {
$t369 = ($l18 === 0);
if ($t369) { break 1; }
$t370 = F927::run($l55, $l11);
$t371 = $t370 & 1;
if ($t371) { break 7; }
} while (false);
$t372 = (($l46 & ((int)(($l49 === 0)))) | $l24) & 1;
if ($t372) { break 16; }
$l20 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t373 = (((int)(($l20 === 0))) === 0);
if ($t373) { break 1; }
$l24 = 1;
break 18;
} while (false);
F1290::run($l1, 0.0);
$l20 = __add64($l20, -1);
continue 1;
}
} while (false);
F41::run(2089407525, 1278);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2089407525, 1284);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1268);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1258);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t374 = ($l31 < 95);
if ($t374) { break 1; }
F238::run(($l13 + 464) & 0xFFFFFFFF, $l3, $l27);
$t375 = __loadI64($l13 + 472);
$l27 = $t375;
$t376 = __loadI32($l13 + 464);
$l11 = $t376;
$t377 = F186::run($l11);
$t378 = $t377 & 1;
if ($t378) { continue 12; }
$t379 = __loadI64($l0 + 32);
$t380 = __ltu64($l17, $t379);
if ($t380) { break 2; }
F41::run(2089407525, 1462);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l13 + 464, $l11);
$l27 = __add64($l27, 1);
__storeI64($l13 + 472, $l27);
$t381 = __loadI64($l0 + 32);
$t382 = !__ltu64($l17, $t381);
if ($t382) { break 4; }
$t383 = __loadI32($l0 + 24);
$l38 = ($t383 + $l32) & 0xFFFFFFFF;
$t384 = __loadI64($l38 + 312);
$t385 = !__ltu64($l28, $t384);
if ($t385) { break 7; }
$l55 = 1;
$t386 = __loadI32($l38 + 304);
$t387 = __loadI3216U((($t386 + (($l11 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l30 = $t387;
$t388 = $l18 & ((int)(__ltu64($l27, $l21)));
if ($t388) { break 2; }
$l49 = $l11;
$l31 = $l11;
break 9;
} while (false);
$l31 = 0;
$t389 = __loadI32($l0 + 24);
$t390 = F183::run(($t389 + $l32) & 0xFFFFFFFF, $l11);
$l30 = $t390;
$t391 = $l18 & ((int)(__ltu64($l27, $l21)));
if ($t391) { break 2; }
break 7;
} while (false);
$l55 = 1;
$l31 = $l11;
$l49 = $l11;
$t392 = F927::run($l38, $l11);
$t393 = (($t392 & 1) === 0);
if ($t393) { break 7; }
} while (false);
F238::run(($l13 + 968) & 0xFFFFFFFF, $l3, $l27);
$t394 = __loadI64($l0 + 32);
$t395 = !__ltu64($l17, $t394);
if ($t395) { break 2; }
$t396 = __loadI64($l13 + 976);
$l20 = $t396;
$t397 = __loadI32($l0 + 24);
$t398 = __loadI32($l13 + 968);
$l49 = $t398;
$t399 = F183::run(($t397 + $l32) & 0xFFFFFFFF, $l49);
$l55 = $t399;
$t400 = __loadI64($l0 + 32);
$t401 = !__ltu64($l17, $t400);
if ($t401) { break 3; }
$t402 = __loadI32($l0 + 24);
$l38 = ($t402 + $l32) & 0xFFFFFFFF;
$t403 = __loadI32($l38 + 256);
$t404 = __loadI64($l38 + 264);
$l28 = $t404;
F928::run(($l13 + 280) & 0xFFFFFFFF, (($l28 === 0)) ? 437376 : $t403, $l28, (($l30 << (16 & 31)) & 0xFFFFFFFF) | ($l55 & 65535));
$t405 = __loadI64($l13 + 280);
$t406 = (($t405 & 255) !== 1);
if ($t406) { break 5; }
$t407 = __loadI64($l13 + 288);
$l30 = ($t407 & 0xFFFFFFFF);
$l55 = 0;
$t408 = F1292::run($l11, $l49);
$l49 = $t408;
$l27 = $l20;
$l31 = 0;
break 6;
} while (false);
F41::run(2089407525, 1448);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1505);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1518);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1448);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l55 = 1;
$l49 = $l11;
} while (false);
do {
$l38 = $l30 & 65535;
$t409 = $l38;
if ($t409) { break 1; }
F1283::run($l0, $l11);
} while (false);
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
$t410 = ((($l16 & $l22) & 1) === 0);
if ($t410) { break 1; }
$t411 = __loadI64($l0 + 32);
$l28 = $t411;
$t412 = !__ltu64($l17, $l28);
if ($t412) { break 2; }
$t413 = __loadI32($l0 + 24);
$l16 = $t413;
do {
$t414 = __loadI64($l0 + 40);
$t415 = ($t414 !== 0);
if ($t415) { break 1; }
__storeI64($l13 + 680, 0);
__storeI64($l13 + 696, 0);
__storeI64($l13 + 688, $l28);
__storeI32($l13 + 680, $l16);
F237::run(($l13 + 680) & 0xFFFFFFFF, $l28, $l28, 4178815051);
$t416 = __loadI32($l13 + 680);
$l16 = $t416;
__storeI32($l0 + 24, $l16);
$t417 = __loadI64($l13 + 688);
__storeI64($l0 + 32, $t417);
$t418 = __loadI64($l13 + 696);
__storeI64($l0 + 40, $t418);
} while (false);
$l16 = ($l16 + $l32) & 0xFFFFFFFF;
do {
do {
$l52 = $l52 & 255;
$t419 = ($l52 === 0);
if ($t419) { break 1; }
$t420 = ($l31 === 0);
if ($t420) { break 1; }
$t421 = __loadI64($l16 + 1224);
$l28 = $t421;
$t422 = ($l28 === 0);
if ($t422) { break 1; }
$l52 = ($l52 + 4294967264) & 0xFFFFFFFF;
$t423 = (($l52 & 255) !== $l52);
if ($t423) { break 5; }
$l50 = ($l31 + 4294967264) & 0xFFFFFFFF;
$t424 = (($l50 & 255) !== $l50);
if ($t424) { break 6; }
$l20 = __add64((__mul64(($l52 & 255), 95)), ($l50 & 255));
$t425 = !__ltu64($l20, $l28);
if ($t425) { break 7; }
do {
$t426 = __loadI32($l16 + 1216);
$l50 = ((($l20 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
$t427 = __loadI3216U((($t426 + $l50) & 0xFFFFFFFF));
$l52 = $t427;
$t428 = ($l52 !== 32768);
if ($t428) { break 1; }
$t429 = F224::run($l16, $l39, $l30);
$l52 = $t429;
$l52 = (($l52 === 4294934528)) ? 0 : $l52;
$t430 = __loadI32($l16 + 1216);
$l39 = $t430;
do {
$t431 = __loadI64($l16 + 1232);
$t432 = ($t431 !== 0);
if ($t432) { break 1; }
__storeI64($l13 + 968, 0);
__storeI64($l13 + 984, 0);
__storeI32($l13 + 968, $l39);
$t433 = __loadI64($l16 + 1224);
$l28 = $t433;
__storeI64($l13 + 976, $l28);
F1293::run(($l13 + 968) & 0xFFFFFFFF, $l28, $l28);
$t434 = __loadI32($l13 + 968);
$l39 = $t434;
__storeI32($l16 + 1216, $l39);
$t435 = __loadI64($l13 + 976);
__storeI64($l16 + 1224, $t435);
$t436 = __loadI64($l13 + 984);
__storeI64($l16 + 1232, $t436);
} while (false);
__storeI3216((($l39 + $l50) & 0xFFFFFFFF), $l52);
} while (false);
$t437 = (($l52 & 65535) === 0);
if ($t437) { break 3; }
$t438 = __loadI3216U($l16 + 692);
$l34 = __fdiv((((float)__s32((__s16_32($l52 & 65535)))) * (1000.0)), ((float)$t438));
break 2;
} while (false);
do {
$t439 = __loadI64($l16 + 1248);
$l28 = $t439;
$t440 = ($l28 !== 0);
if ($t440) { break 1; }
$t441 = F223::run($l16, $l39, $l30);
$l34 = $t441;
break 2;
} while (false);
$l20 = (__add64((__mul64($l39, 97)), $l30)) & 255;
$t442 = !__ltu64($l20, $l28);
if ($t442) { break 7; }
$l44 = ((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
do {
do {
do {
$l50 = (($l39 << (16 & 31)) & 0xFFFFFFFF) | $l38;
$t443 = ($l50 === 0);
if ($t443) { break 1; }
$t444 = __loadI32($l16 + 1240);
$l52 = ($t444 + $l44) & 0xFFFFFFFF;
$t445 = __loadI32($l52);
$t446 = ($t445 === $l50);
if ($t446) { break 2; }
} while (false);
$t447 = F224::run($l16, $l39, $l30);
$l52 = $t447;
$t448 = __loadI32($l16 + 1240);
$l39 = $t448;
do {
$t449 = __loadI64($l16 + 1256);
$t450 = ($t449 !== 0);
if ($t450) { break 1; }
__storeI64($l13 + 944, 0);
__storeI64($l13 + 960, 0);
__storeI32($l13 + 944, $l39);
$t451 = __loadI64($l16 + 1248);
$l28 = $t451;
__storeI64($l13 + 952, $l28);
F1294::run(($l13 + 944) & 0xFFFFFFFF, $l28, $l28);
$t452 = __loadI32($l13 + 944);
$l39 = $t452;
__storeI32($l16 + 1240, $l39);
$t453 = __loadI64($l13 + 952);
__storeI64($l16 + 1248, $t453);
$t454 = __loadI64($l13 + 960);
__storeI64($l16 + 1256, $t454);
} while (false);
$l39 = ($l39 + $l44) & 0xFFFFFFFF;
__storeI32($l39 + 4, $l52);
__storeI32($l39, $l50);
break 2;
} while (false);
$t455 = __loadI32($l52 + 4);
$l52 = $t455;
} while (false);
$t456 = ($l52 === 0);
if ($t456) { break 2; }
$t457 = __loadI3216U($l16 + 692);
$l34 = __fdiv((((float)__s32($l52)) * (1000.0)), ((float)$t457));
} while (false);
$t458 = ($l34 == (0.0));
if ($t458) { break 1; }
do {
$t459 = $l24 & 1;
if ($t459) { break 1; }
$l28 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t460 = ($l28 === 0);
if ($t460) { break 2; }
F1290::run($l1, 0.0);
$l28 = __add64($l28, -1);
continue 1;
}
} while (false);
$t461 = __loadI64($l1 + 232);
$l20 = $t461;
$l28 = __add64($l20, -1);
$t462 = __ltu64($l20, $l28);
if ($t462) { break 7; }
$t463 = F1192::run($l1, $l28);
F1295::run($l1, $l28, __f32($t463 + (__f32($l34))));
$l29 = $l29 + ($l4 * (__fdiv($l34, (1000.0))));
$l24 = 1;
} while (false);
do {
do {
do {
$t464 = ($l31 === 0);
if ($t464) { break 1; }
$t465 = $l38;
if ($t465) { break 2; }
} while (false);
$t466 = __loadI64($l0 + 32);
$l28 = $t466;
$t467 = !__ltu64($l17, $l28);
if ($t467) { break 9; }
$t468 = __loadI32($l0 + 24);
$l16 = $t468;
do {
$t469 = __loadI64($l0 + 40);
$t470 = ($t469 !== 0);
if ($t470) { break 1; }
__storeI64($l13 + 656, 0);
__storeI64($l13 + 672, 0);
__storeI64($l13 + 664, $l28);
__storeI32($l13 + 656, $l16);
F237::run(($l13 + 656) & 0xFFFFFFFF, $l28, $l28, 4178815051);
$t471 = __loadI32($l13 + 656);
$l16 = $t471;
__storeI32($l0 + 24, $l16);
$t472 = __loadI64($l13 + 664);
__storeI64($l0 + 32, $t472);
$t473 = __loadI64($l13 + 672);
__storeI64($l0 + 40, $t473);
} while (false);
$t474 = F239::run(($l16 + $l32) & 0xFFFFFFFF, $l30, $l49);
$l16 = $t474;
break 2;
} while (false);
$t475 = __loadI64($l0 + 32);
$l20 = $t475;
$t476 = !__ltu64($l17, $l20);
if ($t476) { break 9; }
$t477 = __loadI32($l0 + 24);
$l52 = $t477;
$l16 = ($l52 + $l32) & 0xFFFFFFFF;
$t478 = __loadI64($l16 + 1176);
$l28 = $l31;
$t479 = !__ltu64($l28, $t478);
if ($t479) { break 10; }
$t480 = __loadI32($l16 + 1168);
$l39 = ($l31 << (1 & 31)) & 0xFFFFFFFF;
$t481 = __loadI3216U((($t480 + $l39) & 0xFFFFFFFF));
$l16 = $t481;
$t482 = $l16;
if ($t482) { break 1; }
do {
$t483 = __loadI64($l0 + 40);
$t484 = (((int)(($t483 === 0))) === 0);
if ($t484) { break 1; }
__storeI64($l13 + 632, 0);
__storeI64($l13 + 648, 0);
__storeI64($l13 + 640, $l20);
__storeI32($l13 + 632, $l52);
F237::run(($l13 + 632) & 0xFFFFFFFF, $l20, $l20, 4178815051);
$t485 = __loadI32($l13 + 632);
$l52 = $t485;
__storeI32($l0 + 24, $l52);
$t486 = __loadI64($l13 + 640);
__storeI64($l0 + 32, $t486);
$t487 = __loadI64($l13 + 648);
__storeI64($l0 + 40, $t487);
} while (false);
do {
$t488 = F239::run(($l52 + $l32) & 0xFFFFFFFF, $l30, $l49);
$l16 = $t488;
$t489 = $l16 & 65535;
if ($t489) { break 1; }
$l16 = 0;
break 2;
} while (false);
$t490 = __loadI64($l0 + 32);
$l20 = $t490;
$t491 = !__ltu64($l17, $l20);
if ($t491) { break 11; }
$t492 = __loadI32($l0 + 24);
$l52 = $t492;
do {
$t493 = __loadI64($l0 + 40);
$t494 = ($t493 !== 0);
if ($t494) { break 1; }
__storeI64($l13 + 608, 0);
__storeI64($l13 + 624, 0);
__storeI64($l13 + 616, $l20);
__storeI32($l13 + 608, $l52);
F237::run(($l13 + 608) & 0xFFFFFFFF, $l20, $l20, 4178815051);
$t495 = __loadI32($l13 + 608);
$l52 = $t495;
__storeI32($l0 + 24, $l52);
$t496 = __loadI64($l13 + 616);
__storeI64($l0 + 32, $t496);
$t497 = __loadI64($l13 + 624);
__storeI64($l0 + 40, $t497);
} while (false);
$l52 = ($l52 + $l32) & 0xFFFFFFFF;
$t498 = __loadI64($l52 + 1176);
$l20 = $t498;
$t499 = !__ltu64($l28, $l20);
if ($t499) { break 12; }
$t500 = __loadI32($l52 + 1168);
$l38 = $t500;
do {
$t501 = __loadI64($l52 + 1184);
$t502 = ($t501 !== 0);
if ($t502) { break 1; }
__storeI64($l13 + 584, 0);
__storeI64($l13 + 600, 0);
__storeI64($l13 + 592, $l20);
__storeI32($l13 + 584, $l38);
F1145::run(($l13 + 584) & 0xFFFFFFFF, $l20, $l20, 4178815051);
$t503 = __loadI32($l13 + 584);
$l38 = $t503;
__storeI32($l52 + 1168, $l38);
$t504 = __loadI64($l13 + 592);
__storeI64($l52 + 1176, $t504);
$t505 = __loadI64($l13 + 600);
__storeI64($l52 + 1184, $t505);
} while (false);
__storeI3216((($l38 + $l39) & 0xFFFFFFFF), $l16);
} while (false);
F1287::run($l1, $l16);
$l33 = __add64($l33, 1);
$t506 = ($l33 === 0);
if ($t506) { break 12; }
do {
$l52 = $l24 & 1;
$t507 = ($l52 === 0);
if ($t507) { break 1; }
F1290::run($l1, 0.0);
} while (false);
$t508 = __loadI64($l0 + 32);
$l28 = $t508;
do {
do {
$t509 = ($l31 === 0);
if ($t509) { break 1; }
$t510 = !__ltu64($l17, $l28);
if ($t510) { break 15; }
$t511 = __loadI32($l0 + 24);
$l16 = ($t511 + $l32) & 0xFFFFFFFF;
$t512 = __loadI64($l16 + 336);
$t513 = !__ltu64($l31, $t512);
if ($t513) { break 16; }
$t514 = __loadI32($l16 + 328);
$t515 = __loadI3216U((($t514 + (($l31 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t515;
break 2;
} while (false);
$t516 = !__ltu64($l17, $l28);
if ($t516) { break 16; }
$t517 = __loadI32($l0 + 24);
$t518 = F738::run(($t517 + $l32) & 0xFFFFFFFF, $l30);
$l16 = $t518;
} while (false);
$l34 = ($l55) ? ((($l11 === 32)) ? $l9 : (0.0)) : (0.0);
do {
do {
do {
$t519 = ($l26 === 0);
if ($t519) { break 1; }
$t520 = __loadI64($l0 + 32);
$t521 = !__ltu64($l17, $t520);
if ($t521) { break 19; }
$l51 = (float)($l16 & 65535);
$t522 = __loadI32($l0 + 24);
$t523 = F221::run(($t522 + $l32) & 0xFFFFFFFF, $l30, $l57);
$l58 = $t523;
break 2;
} while (false);
$l51 = (float)($l16 & 65535);
$l58 = $l4 * (__fdiv($l51, (1000.0)));
$t524 = (((int)(($l4 > (0.0)))) === 0);
if ($t524) { break 2; }
$t525 = ($l34 == (0.0));
if ($t525) { break 2; }
} while (false);
do {
$t526 = $l52;
if ($t526) { break 1; }
$l28 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t527 = ($l28 === 0);
if ($t527) { break 2; }
F1290::run($l1, 0.0);
$l28 = __add64($l28, -1);
continue 1;
}
} while (false);
$t528 = __loadI64($l1 + 232);
$l28 = $t528;
$l20 = __add64($l28, -1);
$t529 = __ltu64($l28, $l20);
if ($t529) { break 18; }
F1295::run($l1, $l20, __f32(((__fdiv((($l34 + $l58) * (1000.0)), $l4)) - $l51)));
$l24 = 1;
} while (false);
$l29 = $l29 + ($l34 + ($l8 + $l58));
$l16 = 1;
$l52 = $l31;
$l39 = $l30;
continue 19;
} while (false);
F41::run(2089407525, 1564);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1914018926, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1914018926, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1914018926, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1914018926, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2089407525, 1591);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1669);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1627);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1627);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1654);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1653);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2089407525, 1678);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1692);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1692);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1706);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1726);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2089407525, 1774);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t530 = ($l49 === 0);
if ($t530) { break 1; }
$t531 = __loadI64($l1 + 232);
$l36 = $t531;
$l20 = __add64($l36, -1);
$t532 = __ltu64($l36, $l20);
if ($t532) { break 2; }
$t533 = __loadI3216U($l55 + 692);
$l16 = $t533;
$t534 = F1192::run($l1, $l20);
$l34 = __fdiv((((float)__s32((__s16_32($l30 & 65535)))) * (1000.0)), ((float)$l16));
F1295::run($l1, $l20, __f32($t534 + (__f32($l34))));
$l29 = $l29 + ($l4 * (__fdiv($l34, (1000.0))));
} while (false);
F1287::run($l1, $l38);
$l33 = __add64($l33, 1);
$t535 = ($l33 === 0);
if ($t535) { break 3; }
do {
$t536 = (($l24 & 1) === 0);
if ($t536) { break 1; }
$l37 = 0.0;
do {
$t537 = ($l26 === 0);
if ($t537) { break 1; }
$t538 = __loadI64($l55 + 872);
$t539 = !__ltu64($l23, $t538);
if ($t539) { break 6; }
$t540 = __loadI32($l55 + 864);
$t541 = __loadF32((($t540 + (($l31 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l37 = $t541;
} while (false);
F1290::run($l1, $l37);
} while (false);
$t542 = __loadI64($l55 + 848);
$t543 = !__ltu64($l23, $t542);
if ($t543) { break 5; }
$t544 = __loadI64($l55 + 312);
$t545 = !__ltu64($l28, $t544);
if ($t545) { break 6; }
$l27 = __add64($l27, 1);
$t546 = __loadI32($l55 + 840);
$t547 = __loadF64((($t546 + (($l31 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l29 = $l29 + ($l8 + $t547);
$l16 = 1;
$t548 = __loadI32($l55 + 304);
$t549 = __loadI3216U((($t548 + (($l11 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l39 = $t549;
$l52 = $l11;
continue 2;
} while (false);
break;
}
F38::run(2089407525, 1342);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2089407525, 1371);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1380);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1400);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1214);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1373292363, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1373292363, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2089407525, 1202);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t550 = __loadI64($l0 + 8);
$l27 = $t550;
$l11 = (($l2 < 14)) ? $l2 : 0;
$t551 = __ltu64($l11, $l27);
if ($t551) { break 1; }
F41::run(2089407525, 1813);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t552 = __loadI32($l0);
$l31 = $t552;
do {
$t553 = __loadI64($l0 + 16);
$t554 = ($t553 !== 0);
if ($t554) { break 1; }
__storeI64($l13 + 560, 0);
__storeI64($l13 + 576, 0);
__storeI64($l13 + 568, $l27);
__storeI32($l13 + 560, $l31);
F1143::run(($l13 + 560) & 0xFFFFFFFF, $l27, $l27, 4178815051);
$t555 = __loadI32($l13 + 560);
$l31 = $t555;
__storeI32($l0, $l31);
$t556 = __loadI64($l13 + 568);
__storeI64($l0 + 8, $t556);
$t557 = __loadI64($l13 + 576);
__storeI64($l0 + 16, $t557);
} while (false);
$l25 = 1;
__storeI328((($l31 + $l11) & 0xFFFFFFFF), 1);
$l29 = 0.0;
do {
$t558 = ($l9 != (0.0));
if ($t558) { break 1; }
F930::run(($l13 + 392) & 0xFFFFFFFF, $l11, $l3, $l4, $l8);
$t559 = __loadI64($l13 + 392);
$t560 = ($t559 !== 1);
if ($t560) { break 1; }
$l31 = 0;
$l33 = 0;
$t561 = __loadF64($l13 + 400);
$l29 = $t561;
$l24 = 0;
break 3;
} while (false);
$t562 = __loadI64($l3 + 16);
$l27 = $t562;
$t563 = __loadI64($l3 + 8);
$l28 = (($l27 < -6917529027641081856)) ? ((__shru64($l27, 56)) & 31) : $t563;
$l31 = (((($l11 + 4294967295) & 0xFFFFFFFF) < 13)) ? $l11 : 0;
$t564 = __loadI64($l0 + 32);
$l24 = ((int)(($l11 > 11))) | ((int)(($t564 === 0)));
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t565 = !__ltu64($l27, $l28);
if ($t565) { break 2; }
F238::run(($l13 + 968) & 0xFFFFFFFF, $l3, $l27);
$t566 = __loadI64($l13 + 976);
$l27 = $t566;
$t567 = __loadI32($l13 + 968);
$l11 = $t567;
$t568 = F186::run($l11);
$t569 = $t568 & 1;
if ($t569) { continue 1; }
do {
$t570 = $l24 | ((int)(($l11 < 128)));
if ($t570) { break 1; }
F1296::run(($l13 + 376) & 0xFFFFFFFF, $l11);
$t571 = __loadI648U($l13 + 376);
$t572 = ($t571 !== 0);
if ($t572) { break 1; }
F1283::run($l0, $l11);
} while (false);
$t573 = F931::run($l31, $l11);
$l34 = $l29 + ($l8 + ($l4 * (__fdiv(((float)($t573 & 65535)), (1000.0)))));
$l29 = (($l11 === 32)) ? ($l9 + $l34) : $l34;
continue 1;
}
} while (false);
$l31 = 0;
$l25 = 1;
$l33 = 0;
$l24 = 0;
} while (false);
do {
do {
$t574 = __loadI64($l1 + 224);
$l27 = $t574;
$l28 = __sub64($l27, ($l15 & 4294967295));
$t575 = __ltu64($l27, $l28);
if ($t575) { break 1; }
$t576 = F1297::run($l1, $l8, $l9);
$l0 = $l10 & 1;
$t577 = F1211::run($l1, __f32($l4), $l5, $l2, $t576, ($l31) ? ($l0 | 12) : $l0, 0.0, $l12);
__storeI3216($l13 + 462, $t577);
__storeI6416($l13 + 460, $l28);
__storeI32($l13 + 452, ($l24 & 1) ? $l14 : 4294967295);
__storeI32($l13 + 448, ($l15 & 0xFFFFFFFF));
__storeF32($l13 + 444, __f32($l29));
__storeF32($l13 + 440, __f32($l6));
__storeF64($l13 + 432, $l7);
__storeI32($l13 + 456, 0);
$t578 = F1298::run($l1, ($l13 + 432) & 0xFFFFFFFF);
$l24 = $t578;
do {
do {
$t579 = ($l2 < 14);
if ($t579) { break 1; }
$t580 = __loadI328U($l1 + 242);
$t581 = (($t580 & 1) === 0);
if ($t581) { break 2; }
} while (false);
$t582 = __loadI64($l3 + 16);
$l27 = $t582;
$t583 = __loadI64($l3 + 8);
$l0 = (int)(($l27 < -6917529027641081856));
$l28 = ($l0) ? ((__shru64($l27, 56)) & 31) : $t583;
$l27 = $l28;
$t584 = __loadI32($l3);
$l19 = ($l0) ? $l3 : $t584;
$l0 = $l19;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t585 = ($l27 === 0);
if ($t585) { break 2; }
$l27 = __add64($l27, -1);
$t586 = __loadI328U($l0);
$l11 = $t586;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t587 = ($l11 <= 193);
if ($t587) { continue 1; }
break;
}
F520::run(($l13 + 992) & 0xFFFFFFFF, $l28);
$t588 = __loadI328S($l19);
$t589 = (__s32($t588) <= __s32(4294967231));
if ($t589) { break 6; }
__storeI64($l13 + 984, 0);
__storeI64($l13 + 976, $l28);
__storeI32($l13 + 968, $l19);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t590 = F112::run(($l13 + 968) & 0xFFFFFFFF);
$l0 = $t590;
$t591 = ($l0 === 1114112);
if ($t591) { break 3; }
$t592 = F186::run($l0);
$t593 = $t592 & 1;
if ($t593) { continue 1; }
F1299::run(($l13 + 992) & 0xFFFFFFFF, $l0);
continue 1;
}
} while (false);
$t594 = __loadI64($l3 + 16);
$l27 = $t594;
__storeI64($l13 + 984, $l27);
$t595 = __loadI64($l3 + 8);
__storeI64($l13 + 976, $t595);
$t596 = __loadI64($l3);
__storeI64($l13 + 968, $t596);
do {
do {
$t597 = ($l27 > 0);
if ($t597) { break 1; }
$t598 = ($l27 !== -5764607523034234880);
if ($t598) { break 2; }
} while (false);
F179::run(($l13 + 968) & 0xFFFFFFFF);
$t599 = __loadI64($l13 + 984);
$l27 = $t599;
} while (false);
$t600 = __loadI64($l13 + 976);
$l28 = $t600;
$t601 = __loadI32($l13 + 972);
$l0 = $t601;
$t602 = __loadI32($l13 + 968);
$l3 = $t602;
break 2;
} while (false);
F567::run(($l13 + 8) & 0xFFFFFFFF, ($l13 + 992) & 0xFFFFFFFF);
$t603 = __loadI64($l13 + 24);
$l27 = $t603;
$t604 = __loadI64($l13 + 16);
$l28 = $t604;
$t605 = __loadI32($l13 + 12);
$l0 = $t605;
$t606 = __loadI32($l13 + 8);
$l3 = $t606;
} while (false);
__storeI32($l13 + 408, $l3);
__storeI32($l13 + 412, $l0);
__storeI64($l13 + 416, $l28);
__storeI64($l13 + 424, $l27);
F244::run($l1, $l24, ($l13 + 408) & 0xFFFFFFFF);
$t607 = ($l27 < 1);
if ($t607) { break 1; }
F61::run(($l13 + 408) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t608 = ($l31 === 0);
if ($t608) { break 1; }
$t609 = __loadI32($l13 + 536);
$l0 = $t609;
F1300::run($l1, $l24, (($l33 === 0)) ? 437376 : $l0, $l33);
$t610 = ($l25 === 0);
if ($t610) { break 2; }
break 3;
} while (false);
$t611 = $l25;
if ($t611) { break 2; }
$t612 = __loadI32($l13 + 536);
$l0 = $t612;
} while (false);
F70::run($l0);
} while (false);
$__bloodpdfEngineG0 = ($l13 + 1024) & 0xFFFFFFFF;
$s0 = $l24;
return $s0;
} while (false);
F38::run(2089407525, 1919);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(390029829, 30);
throw new \RuntimeException('wasm trap: unreachable');
}
}
