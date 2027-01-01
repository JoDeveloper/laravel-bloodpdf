<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2089 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
__fill($__bloodpdfEngineM, ($l6 + 176) & 0xFFFFFFFF, 0, 48);
do {
$t0 = __loadI32($l0 + 3608);
$l8 = $t0;
$t1 = ($l8 >= 256);
if ($t1) { break 1; }
__storeI32($l0 + 3608, ($l8 + 1) & 0xFFFFFFFF);
do {
$t2 = __loadI64($l0 + 1424);
$l9 = $l3;
$t3 = !__ltu64($l9, $t2);
if ($t3) { break 1; }
$t4 = __loadI32($l0 + 1416);
$t5 = __loadI32((($t4 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t5;
} while (false);
do {
$t6 = __loadI64($l0 + 264);
$l10 = $l7;
$t7 = !__ltu64($l10, $t6);
if ($t7) { break 1; }
$t8 = __loadI32($l0 + 256);
$l8 = ($t8 + (__mul32($l7, 3128))) & 0xFFFFFFFF;
$t9 = F1174::run($l0, $l8, $l3);
$l11 = $t9;
$l12 = ($l0 + 1472) & 0xFFFFFFFF;
F884::run(($l6 + 88) & 0xFFFFFFFF, $l12, $l3, $l5);
$t10 = __loadI64($l6 + 104);
__storeI64($l6 + 328, $t10);
$t11 = __loadI64($l6 + 96);
__storeI64($l6 + 320, $t11);
$t12 = __loadI64($l6 + 88);
__storeI64($l6 + 312, $t12);
$t13 = F1131::run($l8);
$l13 = $t13;
__storeI32($l6 + 308, $l7);
__storeI328($l6 + 306, 0);
__storeI328($l6 + 307, $l13 & 1);
$t14 = __loadI64($l2 + 296);
$l14 = $t14;
F824::run(($l6 + 72) & 0xFFFFFFFF, $l0, $l3);
$l15 = ($l2 + 288) & 0xFFFFFFFF;
$l16 = $l4;
do {
do {
$t15 = __loadI648U($l6 + 72);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
$t17 = __loadI64($l0 + 264);
$t18 = !__ltu64($l16, $t17);
if ($t18) { break 2; }
$t19 = __loadF64($l2 + 160);
$t20 = __loadF64($l2 + 152);
$l17 = $t20;
$t21 = __loadI328U($l2 + 192);
$t22 = __loadI32($l0 + 256);
$t23 = __loadI328U((((($t22 + (__mul32($l4, 3128))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
F1325::run($l0, $l1, $l15, $l3, $l7, 1, $t19, $l17, ($t21) ? $l17 : (-1.0), $t23, ($l6 + 312) & 0xFFFFFFFF, ($l2 + 700) & 0xFFFFFFFF);
} while (false);
$l8 = 4294967295;
do {
$t24 = __loadI64($l0 + 1624);
$l18 = $t24;
$t25 = !__ltu64($l9, $l18);
if ($t25) { break 1; }
$t26 = __loadI32($l0 + 1616);
$t27 = __loadI32((((($t26 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l8 = $t27;
} while (false);
$l19 = ($l2 + 264) & 0xFFFFFFFF;
$l20 = ($l2 + 584) & 0xFFFFFFFF;
$l21 = ($l2 + 160) & 0xFFFFFFFF;
$l22 = ($l2 + 700) & 0xFFFFFFFF;
$l23 = ($l6 + 200) & 0xFFFFFFFF;
$l24 = __mul32($l4, 3128);
$l25 = $l13;
$l26 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l27 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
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
do {
do {
$t28 = ($l8 === 4294967295);
if ($t28) { break 1; }
$l9 = $l8;
$t29 = !__ltu64($l9, $l18);
if ($t29) { break 2; }
do {
$t30 = __loadI32($l0 + 1616);
$l5 = __mul32($l8, 28);
$t31 = __loadI328U((((($t30 + $l5) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$l28 = $t31;
$t32 = ($l28 !== 2);
if ($t32) { break 1; }
$t33 = __loadI64($l0 + 264);
$t34 = !__ltu64($l16, $t33);
if ($t34) { break 4; }
$t35 = __loadI32($l0 + 256);
F1114::run(($l6 + 272) & 0xFFFFFFFF, $l1, ($t35 + $l24) & 0xFFFFFFFF);
F474::run(($l6 + 24) & 0xFFFFFFFF, $l12, $l8);
$t36 = __loadI64($l0 + 264);
$t37 = !__ltu64($l27, $t36);
if ($t37) { break 5; }
$t38 = __loadI64($l0 + 1624);
$t39 = !__ltu64($l9, $t38);
if ($t39) { break 6; }
$t40 = __loadI64($l6 + 32);
$l18 = $t40;
$t41 = __loadI32($l6 + 28);
$l8 = $t41;
$t42 = __loadI32($l6 + 24);
$l28 = $t42;
$t43 = __loadI32($l0 + 1616);
$t44 = __loadI32((((($t43 + $l5) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
$l29 = $t44;
$t45 = __loadI64($l6 + 40);
__storeI64($l6 + 144, $t45);
__storeI64($l6 + 136, $l18);
__storeI32($l6 + 132, $l8);
__storeI32($l6 + 128, $l28);
$t46 = __loadI32($l0 + 256);
F1115::run($l15, $l1, ($l6 + 128) & 0xFFFFFFFF, ($t46 + (__mul32($l26, 3128))) & 0xFFFFFFFF, $l26, $l29, ($l6 + 312) & 0xFFFFFFFF, $l25, 0, ($l6 + 272) & 0xFFFFFFFF, $l22);
$t47 = __loadI64($l6 + 144);
$t48 = ($t47 < 1);
if ($t48) { break 29; }
$l8 = ($l6 + 128) & 0xFFFFFFFF;
break 28;
} while (false);
F816::run(($l6 + 48) & 0xFFFFFFFF, $l12, $l8);
$t49 = __loadI64($l6 + 64);
$l18 = $t49;
__storeI64($l6 + 264, $l18);
$t50 = __loadI64($l6 + 56);
$l30 = $t50;
__storeI64($l6 + 256, $l30);
$t51 = __loadI32($l6 + 52);
__storeI32($l6 + 252, $t51);
$t52 = __loadI32($l6 + 48);
$l29 = $t52;
__storeI32($l6 + 248, $l29);
do {
do {
$t53 = ($l28 !== 1);
if ($t53) { break 1; }
$t54 = F1183::run(($l6 + 248) & 0xFFFFFFFF);
$t55 = (($t54 & 1) === 0);
if ($t55) { break 2; }
} while (false);
$t56 = ($l18 < 1);
if ($t56) { break 29; }
$l8 = ($l6 + 248) & 0xFFFFFFFF;
break 28;
} while (false);
F2084::run($l0, $l8, 1);
$l28 = 0;
do {
$t57 = __loadI64($l0 + 1424);
$t58 = !__ltu64($l9, $t57);
if ($t58) { break 1; }
$t59 = __loadI32($l0 + 1416);
$t60 = __loadI32((($t59 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l28 = $t60;
} while (false);
$t61 = __loadI64($l0 + 264);
$t62 = !__ltu64($l28, $t61);
if ($t62) { break 6; }
do {
do {
$t63 = __loadI32($l0 + 256);
$l28 = ($t63 + (__mul32($l28, 3128))) & 0xFFFFFFFF;
$t64 = __loadI328U($l28 + 3035);
$l31 = $t64;
$t65 = ($l31 === 20);
if ($t65) { break 1; }
$t66 = __loadI328U($l28 + 3036);
$t67 = __loadI328U($l28 + 3087);
$t68 = __loadI328U($l28 + 3088);
$t69 = F2085::run($l0, $l1, $l2, $l8, $t66, $t67, $t68, $l4, ($l6 + 312) & 0xFFFFFFFF);
$t70 = (($t69 & 1) === 0);
if ($t70) { break 2; }
} while (false);
$t71 = ($l18 < 1);
if ($t71) { break 29; }
$l8 = ($l6 + 248) & 0xFFFFFFFF;
break 28;
} while (false);
do {
$t72 = F1132::run($l31);
$t73 = $t72 & 1;
if ($t73) { break 1; }
$l28 = (int)(($l18 < -6917529027641081856));
$l27 = __add64((($l28) ? ((__shru64($l18, 56)) & 31) : $l30), -2);
$t74 = __ltu64(1, $l27);
if ($t74) { break 11; }
$l28 = ($l28) ? (($l6 + 248) & 0xFFFFFFFF) : $l29;
do {
do {
$t75 = ($l27 & 0xFFFFFFFF);
if ($t75 === 0) { break 2; } elseif ($t75 === 1) { break 1; } else { break 2; }
} while (false);
$t76 = F21::run($l28, 1053963, 3);
$t77 = ($t76 === 0);
if ($t77) { break 2; }
break 12;
} while (false);
$t78 = __loadI3216U($l28);
$t79 = ($t78 !== 29282);
if ($t79) { break 11; }
} while (false);
$t80 = $l31;
if ($t80 === 0) { break 12; } elseif ($t80 === 1) { break 13; } elseif ($t80 === 2) { break 11; } else { break 13; }
} while (false);
$t81 = __loadI64($l0 + 264);
$t82 = !__ltu64($l16, $t81);
if ($t82) { break 6; }
$t83 = __loadF64($l2 + 152);
$l32 = $t83;
$t84 = __loadI328U($l2 + 192);
$l17 = ($t84) ? $l32 : (-1.0);
$t85 = __loadI32($l0 + 256);
$t86 = __loadI328U((((($t85 + (__mul32($l4, 3128))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$l8 = $t86;
F825::run(($l6 + 8) & 0xFFFFFFFF, $l0, $l3);
do {
do {
do {
$t87 = __loadI648U($l6 + 8);
$t88 = ($t87 === 0);
if ($t88) { break 1; }
$t89 = __loadF64($l21);
F1325::run($l0, $l1, $l15, $l3, $l7, 0, $t89, $l32, $l17, (int)((($l8 & 255) !== 0)), ($l6 + 312) & 0xFFFFFFFF, $l22);
$t90 = __loadI64($l6 + 328);
$t91 = ($t90 >= 1);
if ($t91) { break 2; }
break 3;
} while (false);
$t92 = __loadI64($l6 + 328);
$t93 = ($t92 < 1);
if ($t93) { break 2; }
} while (false);
F64::run(($l6 + 312) & 0xFFFFFFFF);
} while (false);
$t94 = __loadI64($l0 + 264);
$t95 = !__ltu64($l10, $t94);
if ($t95) { break 7; }
$t96 = __loadI32($l0 + 256);
$t97 = __loadF64($l21);
F1333::run($l15, $l14, ($t96 + (__mul32($l7, 3128))) & 0xFFFFFFFF, $t97, $l17, (int)((($l8 & 255) !== 0)));
F1191::run($l0, $l11);
$t98 = __loadI32($l0 + 3608);
$l8 = $t98;
$l5 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t99 = ($l5 > $l8);
if ($t99) { break 8; }
__storeI32($l0 + 3608, $l5);
break 32;
} while (false);
F48::run(225391964, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 143);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 569);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 608);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(225391964, 626);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t100 = F1158::run(($l6 + 248) & 0xFFFFFFFF);
$l28 = $t100;
$t101 = ($l31 === 0);
if ($t101) { break 2; }
$t102 = (($l28 & 1) === 0);
if ($t102) { break 2; }
$t103 = ($l31 !== 2);
if ($t103) { break 3; }
} while (false);
$l28 = (int)(($l18 < -6917529027641081856));
$l27 = __add64((($l28) ? ((__shru64($l18, 56)) & 31) : $l30), -2);
$t104 = __ltu64(1, $l27);
if ($t104) { break 11; }
$l28 = ($l28) ? (($l6 + 248) & 0xFFFFFFFF) : $l29;
$t105 = ($l27 & 0xFFFFFFFF);
if ($t105 === 0) { break 3; } elseif ($t105 === 1) { break 4; } else { break 3; }
} while (false);
do {
$t106 = ($l18 < 1);
if ($t106) { break 1; }
F64::run(($l6 + 248) & 0xFFFFFFFF);
} while (false);
$t107 = __loadI64($l0 + 264);
$l18 = $t107;
$t108 = !__ltu64($l16, $l18);
if ($t108) { break 6; }
$t109 = !__ltu64($l10, $l18);
if ($t109) { break 7; }
$t110 = __loadI32($l0 + 256);
$l28 = $t110;
$t111 = __loadF64($l2 + 160);
$t112 = __loadF64($l2 + 152);
$t113 = __loadI328U($l2 + 192);
$t114 = __loadI328U((((($l28 + $l24) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
F1333::run($l15, $l14, ($l28 + (__mul32($l7, 3128))) & 0xFFFFFFFF, $t111, ($t113) ? $t112 : (-1.0), $t114);
F2374::run($l0, $l15, $l14, $l26, $l25);
F1099::run($l0, $l1, $l2, $l4);
F2375::run($l0, $l7, $l13, ($l6 + 308) & 0xFFFFFFFF, ($l6 + 307) & 0xFFFFFFFF, ($l6 + 306) & 0xFFFFFFFF);
$t115 = __loadI328U($l2 + 680);
$l28 = $t115;
$t116 = __loadI328U($l2 + 195);
$l26 = $t116;
$l29 = $l21;
do {
$t117 = __loadF64($l2 + 584);
$t118 = (((int)(($t117 > (0.0)))) === 0);
if ($t118) { break 1; }
$l29 = 0;
do {
$t119 = __loadI64($l0 + 1424);
$t120 = !__ltu64($l9, $t119);
if ($t120) { break 1; }
$t121 = __loadI32($l0 + 1416);
$t122 = __loadI32((($t121 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l29 = $t122;
} while (false);
$t123 = __loadI64($l0 + 264);
$t124 = !__ltu64($l29, $t123);
if ($t124) { break 9; }
$t125 = __loadI32($l0 + 256);
$t126 = __loadI328U((((($t125 + (__mul32($l29, 3128))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF));
$l29 = ($t126) ? $l20 : $l21;
} while (false);
$l28 = $l28 | $l26;
__storeI64($l6 + 224, 0);
__storeI64($l6 + 232, 0);
__storeI64($l6 + 240, 0);
$t127 = __loadF64($l2 + 576);
$l17 = $t127;
$t128 = __loadI64($l2 + 320);
$l18 = $t128;
$t129 = (((int)(($l18 === 0))) === 0);
if ($t129) { break 4; }
$t130 = __loadF64($l29);
$l32 = $t130;
$l33 = 0.0;
break 5;
} while (false);
$t131 = ($l18 < 1);
if ($t131) { break 12; }
break 11;
} while (false);
$t132 = __loadI3216U($l28);
$t133 = ($t132 === 29282);
if ($t133) { break 9; }
break 8;
} while (false);
$t134 = F21::run($l28, 1053963, 3);
$t135 = $t134;
if ($t135) { break 7; }
$t136 = ($l18 >= 1);
if ($t136) { break 9; }
break 10;
} while (false);
$t137 = __loadI64($l0 + 264);
$t138 = !__ltu64($l16, $t137);
if ($t138) { break 5; }
$t139 = __loadF64($l2 + 128);
$t140 = __loadF64($l2 + 160);
$t141 = __loadI328U($l2 + 681);
$t142 = __loadF64($l2 + 464);
$t143 = __loadF64($l2 + 472);
$t144 = __loadI32($l0 + 256);
$t145 = __loadI328U((((($t144 + $l24) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$t146 = __loadI32($l2 + 312);
F1151::run(($l6 + 176) & 0xFFFFFFFF, $l0, $l8, $l31, $t139, $t140, $l17, $t141, $t142, $t143, $l28, $t145, $t146, $l18);
$t147 = __loadI64($l23);
$l18 = $t147;
__storeI64($l23, 0);
$t148 = __loadI64($l23 + 8);
$l27 = $t148;
__storeI64($l23 + 8, 0);
$t149 = __loadI64($l23 + 16);
$l30 = $t149;
__storeI64($l23 + 16, 0);
__storeI64($l6 + 152, $l18);
__storeI64($l6 + 160, $l27);
__storeI64($l6 + 168, $l30);
__storeI64($l6 + 224, $l18);
__storeI64($l6 + 232, $l27);
__storeI64($l6 + 240, $l30);
$t150 = __loadF64($l6 + 192);
$l17 = $t150;
$t151 = __loadF64($l6 + 184);
$l33 = $t151;
$t152 = __loadF64($l6 + 176);
$l32 = $t152;
} while (false);
__storeI64($l6 + 112, 0);
__storeI64($l6 + 120, 0);
$t153 = __loadF64($l2 + 152);
F2038::run($l0, $l1, $l8, $l32, $t153, ($l6 + 312) & 0xFFFFFFFF, 0, 0.0, ($l6 + 112) & 0xFFFFFFFF, ($l6 + 224) & 0xFFFFFFFF, $l19);
F2080::run($l0, $l1, $l2, $l8, $l31, $l28, $l33, $l17, $l32);
$t154 = __loadI64($l2 + 296);
$l14 = $t154;
break 9;
} while (false);
F48::run(225391964, 381);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 394);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 439);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 474);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t155 = __loadI64($l0 + 1624);
$t156 = !__ltu64($l9, $t155);
if ($t156) { break 1; }
$t157 = __loadI32($l0 + 1616);
$t158 = __loadI328U((((($t157 + $l5) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t159 = F1095::run(($l6 + 248) & 0xFFFFFFFF, $t158);
$l28 = $t159;
do {
$t160 = ($l18 < 1);
if ($t160) { break 1; }
F64::run(($l6 + 248) & 0xFFFFFFFF);
} while (false);
$t161 = $l28 & 1;
if ($t161) { break 4; }
$t162 = F2088::run($l0, $l8, 0);
$t163 = (($t162 & 1) === 0);
if ($t163) { break 4; }
F2374::run($l0, $l15, $l14, $l26, $l25);
F2089::run($l0, $l1, $l2, $l8, $l4, ($l6 + 312) & 0xFFFFFFFF);
F2375::run($l0, $l7, $l13, ($l6 + 308) & 0xFFFFFFFF, ($l6 + 307) & 0xFFFFFFFF, ($l6 + 306) & 0xFFFFFFFF);
$t164 = __loadI64($l2 + 296);
$l14 = $t164;
break 5;
} while (false);
F48::run(225391964, 285);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t165 = ($l18 < 1);
if ($t165) { break 2; }
} while (false);
F64::run(($l6 + 248) & 0xFFFFFFFF);
} while (false);
do {
$t166 = __loadI64($l0 + 264);
$t167 = __ltu64($l16, $t166);
if ($t167) { break 1; }
F48::run(225391964, 335);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t168 = __loadF64($l2 + 160);
$t169 = __loadF64($l2 + 152);
$l17 = $t169;
$t170 = __loadI328U($l2 + 192);
$t171 = __loadI32($l0 + 256);
$t172 = __loadI328U((((($t171 + $l24) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
F1324::run($l0, $l1, $l15, $l8, $l26, $t168, $l17, ($t170) ? $l17 : (-1.0), $t172, ($l6 + 312) & 0xFFFFFFFF, $l22);
} while (false);
$l8 = 4294967295;
do {
$t173 = __loadI64($l0 + 1624);
$l18 = $t173;
$t174 = !__ltu64($l9, $l18);
if ($t174) { break 1; }
$t175 = __loadI32($l0 + 1616);
$t176 = __loadI32((((($t175 + $l5) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l8 = $t176;
} while (false);
$t177 = __loadI328U($l6 + 307);
$l25 = $t177;
$t178 = __loadI32($l6 + 308);
$l26 = $t178;
continue 4;
} while (false);
F64::run($l8);
} while (false);
$l8 = 4294967295;
$t179 = __loadI64($l0 + 1624);
$l18 = $t179;
$t180 = !__ltu64($l9, $l18);
if ($t180) { continue 1; }
$t181 = __loadI32($l0 + 1616);
$t182 = __loadI32((((($t181 + $l5) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l8 = $t182;
continue 1;
}
break;
}
} while (false);
F48::run(225391964, 72);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(225391964, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l6 + 336) & 0xFFFFFFFF;
}
}
