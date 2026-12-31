<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1504 {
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
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l6 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
__fill($__bloodpdfEngineM, ($l6 + 208) & 0xFFFFFFFF, 0, 48);
do {
$t0 = __loadI32($l0 + 3256);
$l8 = $t0;
$t1 = ($l8 >= 128);
if ($t1) { break 1; }
__storeI32($l0 + 3256, ($l8 + 1) & 0xFFFFFFFF);
do {
$t2 = __loadI64($l0 + 1344);
$l9 = $l3;
$t3 = !__ltu64($l9, $t2);
if ($t3) { break 1; }
$t4 = __loadI32($l0 + 1336);
$t5 = __loadI32((($t4 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t5;
} while (false);
do {
$t6 = __loadI64($l0 + 264);
$l10 = $l7;
$t7 = !__ltu64($l10, $t6);
if ($t7) { break 1; }
$t8 = __loadI32($l0 + 256);
$l8 = ($t8 + (__mul32($l7, 2936))) & 0xFFFFFFFF;
$t9 = F1380::run($l0, $l8, $l3);
$l11 = $t9;
$l12 = ($l0 + 1360) & 0xFFFFFFFF;
F938::run(($l6 + 88) & 0xFFFFFFFF, $l12, $l3, $l5);
$t10 = __loadI64($l6 + 104);
__storeI64($l6 + 328, $t10);
$t11 = __loadI64($l6 + 96);
__storeI64($l6 + 320, $t11);
$t12 = __loadI64($l6 + 88);
__storeI64($l6 + 312, $t12);
$t13 = F1029::run($l8);
$l13 = $t13;
__storeI32($l6 + 308, $l7);
__storeI328($l6 + 306, 0);
__storeI328($l6 + 307, $l13 & 1);
$t14 = __loadI64($l2 + 296);
$l14 = $t14;
F145::run(($l6 + 72) & 0xFFFFFFFF, $l0, $l3);
$l15 = ($l2 + 288) & 0xFFFFFFFF;
do {
do {
do {
$t15 = __loadI648U($l6 + 72);
$t16 = ($t15 !== 0);
if ($t16) { break 1; }
$l16 = $l4;
break 2;
} while (false);
$l17 = -1.0;
do {
$t17 = __loadI328U($l2 + 192);
$t18 = ($t17 !== 1);
if ($t18) { break 1; }
$t19 = __loadF64($l2 + 152);
$l17 = $t19;
} while (false);
$t20 = __loadI64($l0 + 264);
$l16 = $l4;
$t21 = !__ltu64($l16, $t20);
if ($t21) { break 2; }
$t22 = __loadF64($l2 + 160);
$t23 = __loadF64($l2 + 152);
$t24 = __loadI32($l0 + 256);
$t25 = __loadI328U((($t24 + (__mul32($l4, 2936))) & 0xFFFFFFFF) + 2917);
F1279::run($l0, $l1, $l15, $l3, $l7, 1, $t22, $t23, $l17, $t25, ($l6 + 312) & 0xFFFFFFFF, ($l2 + 649) & 0xFFFFFFFF);
} while (false);
$l8 = 4294967295;
do {
$t26 = __loadI64($l0 + 1512);
$l18 = $t26;
$t27 = !__ltu64($l9, $l18);
if ($t27) { break 1; }
$t28 = __loadI32($l0 + 1504);
$t29 = __loadI32((($t28 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 4);
$l8 = $t29;
} while (false);
$l19 = ($l2 + 264) & 0xFFFFFFFF;
$l20 = ($l2 + 112) & 0xFFFFFFFF;
$l21 = ($l2 + 160) & 0xFFFFFFFF;
$l22 = ($l2 + 649) & 0xFFFFFFFF;
$l23 = ($l6 + 232) & 0xFFFFFFFF;
$l24 = __mul32($l4, 2936);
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
do {
do {
$t30 = ($l8 === 4294967295);
if ($t30) { break 1; }
$l9 = $l8;
$t31 = !__ltu64($l9, $l18);
if ($t31) { break 2; }
do {
$t32 = __loadI32($l0 + 1504);
$l5 = __mul32($l8, 28);
$t33 = __loadI328U((($t32 + $l5) & 0xFFFFFFFF) + 26);
$l28 = $t33;
$t34 = ($l28 !== 2);
if ($t34) { break 1; }
$t35 = __loadI64($l0 + 264);
$t36 = !__ltu64($l16, $t35);
if ($t36) { break 4; }
$t37 = __loadI32($l0 + 256);
F1139::run(($l6 + 112) & 0xFFFFFFFF, $l1, ($t37 + $l24) & 0xFFFFFFFF);
$t38 = __loadF64($l6 + 136);
$l17 = $t38;
$t39 = __loadF64($l6 + 128);
$l29 = $t39;
$t40 = __loadF64($l6 + 120);
$l30 = $t40;
$t41 = __loadF64($l6 + 112);
$l31 = $t41;
F1225::run(($l6 + 24) & 0xFFFFFFFF, $l12, $l8);
$t42 = __loadI64($l0 + 264);
$t43 = !__ltu64($l27, $t42);
if ($t43) { break 5; }
$t44 = __loadI64($l0 + 1512);
$t45 = !__ltu64($l9, $t44);
if ($t45) { break 6; }
$t46 = __loadI64($l6 + 32);
$l18 = $t46;
$t47 = __loadI32($l6 + 28);
$l8 = $t47;
$t48 = __loadI32($l6 + 24);
$l28 = $t48;
$t49 = __loadI32($l0 + 1504);
$t50 = __loadI32((($t49 + $l5) & 0xFFFFFFFF) + 20);
$l32 = $t50;
$t51 = __loadI64($l6 + 40);
__storeI64($l6 + 176, $t51);
__storeI64($l6 + 168, $l18);
__storeI32($l6 + 164, $l8);
__storeI32($l6 + 160, $l28);
$t52 = __loadI32($l0 + 256);
F1133::run($l15, $l1, ($l6 + 160) & 0xFFFFFFFF, ($t52 + (__mul32($l26, 2936))) & 0xFFFFFFFF, $l26, $l32, ($l6 + 312) & 0xFFFFFFFF, $l25, 0, $l31, $l30, $l29, $l17, $l22);
$t53 = __loadI64($l6 + 176);
$t54 = ($t53 < 1);
if ($t54) { break 31; }
$l8 = ($l6 + 160) & 0xFFFFFFFF;
break 30;
} while (false);
F189::run(($l6 + 48) & 0xFFFFFFFF, $l12, $l8);
$t55 = __loadI64($l6 + 64);
$l18 = $t55;
__storeI64($l6 + 296, $l18);
$t56 = __loadI64($l6 + 56);
$l33 = $t56;
__storeI64($l6 + 288, $l33);
$t57 = __loadI32($l6 + 52);
__storeI32($l6 + 284, $t57);
$t58 = __loadI32($l6 + 48);
$l32 = $t58;
__storeI32($l6 + 280, $l32);
do {
do {
$t59 = ($l28 !== 1);
if ($t59) { break 1; }
$t60 = F980::run(($l6 + 280) & 0xFFFFFFFF);
$t61 = (($t60 & 1) === 0);
if ($t61) { break 2; }
} while (false);
$t62 = ($l18 < 1);
if ($t62) { break 31; }
$l8 = ($l6 + 280) & 0xFFFFFFFF;
break 30;
} while (false);
$l28 = 0;
do {
$t63 = __loadI64($l0 + 1344);
$t64 = !__ltu64($l9, $t63);
if ($t64) { break 1; }
$t65 = __loadI32($l0 + 1336);
$t66 = __loadI32((($t65 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l28 = $t66;
} while (false);
$t67 = __loadI64($l0 + 264);
$t68 = !__ltu64($l28, $t67);
if ($t68) { break 6; }
do {
do {
$t69 = __loadI32($l0 + 256);
$l28 = ($t69 + (__mul32($l28, 2936))) & 0xFFFFFFFF;
$t70 = __loadI328U($l28 + 2851);
$l34 = $t70;
$t71 = ($l34 === 20);
if ($t71) { break 1; }
$t72 = __loadI328U($l28 + 2852);
$t73 = __loadI328U($l28 + 2901);
$t74 = __loadI328U($l28 + 2902);
$t75 = F1497::run($l0, $l1, $l2, $l8, $t72, $t73, $t74, $l4, ($l6 + 312) & 0xFFFFFFFF);
$t76 = (($t75 & 1) === 0);
if ($t76) { break 2; }
} while (false);
$t77 = ($l18 < 1);
if ($t77) { break 31; }
$l8 = ($l6 + 280) & 0xFFFFFFFF;
break 30;
} while (false);
do {
$t78 = F982::run($l34);
$t79 = $t78 & 1;
if ($t79) { break 1; }
$l28 = (int)(($l18 < -6917529027641081856));
$l27 = __add64((($l28) ? ((__shru64($l18, 56)) & 31) : $l33), -2);
$t80 = __ltu64(1, $l27);
if ($t80) { break 11; }
$l28 = ($l28) ? (($l6 + 280) & 0xFFFFFFFF) : $l32;
do {
do {
$t81 = ($l27 & 0xFFFFFFFF);
if ($t81 === 0) { break 2; } elseif ($t81 === 1) { break 1; } else { break 2; }
} while (false);
$t82 = F20::run($l28, 266728, 3);
$t83 = ($t82 === 0);
if ($t83) { break 2; }
break 12;
} while (false);
$t84 = __loadI3216U($l28);
$t85 = ($t84 !== 29282);
if ($t85) { break 11; }
} while (false);
$t86 = $l34;
if ($t86 === 0) { break 12; } elseif ($t86 === 1) { break 13; } elseif ($t86 === 2) { break 11; } else { break 13; }
} while (false);
$l17 = -1.0;
do {
$t87 = __loadI328U($l2 + 192);
$t88 = ($t87 !== 1);
if ($t88) { break 1; }
$t89 = __loadF64($l2 + 152);
$l17 = $t89;
} while (false);
$t90 = __loadI64($l0 + 264);
$t91 = !__ltu64($l16, $t90);
if ($t91) { break 6; }
$t92 = __loadI32($l0 + 256);
$t93 = __loadI328U((($t92 + (__mul32($l4, 2936))) & 0xFFFFFFFF) + 2917);
$l8 = $t93;
F146::run(($l6 + 8) & 0xFFFFFFFF, $l0, $l3);
do {
do {
do {
$t94 = __loadI648U($l6 + 8);
$t95 = ($t94 === 0);
if ($t95) { break 1; }
$t96 = __loadF64($l2 + 160);
$t97 = __loadF64($l2 + 152);
F1279::run($l0, $l1, $l15, $l3, $l7, 0, $t96, $t97, $l17, (int)((($l8 & 255) !== 0)), ($l6 + 312) & 0xFFFFFFFF, $l22);
$t98 = __loadI64($l6 + 328);
$t99 = ($t98 >= 1);
if ($t99) { break 2; }
break 3;
} while (false);
$t100 = __loadI64($l6 + 328);
$t101 = ($t100 < 1);
if ($t101) { break 2; }
} while (false);
F61::run(($l6 + 312) & 0xFFFFFFFF);
} while (false);
$t102 = __loadI64($l0 + 264);
$t103 = !__ltu64($l10, $t102);
if ($t103) { break 7; }
$t104 = __loadI32($l0 + 256);
$t105 = __loadF64($l21);
F1280::run($l15, $l14, ($t104 + (__mul32($l7, 2936))) & 0xFFFFFFFF, $t105, $l17, (int)((($l8 & 255) !== 0)));
F1214::run($l0, $l11);
$t106 = __loadI32($l0 + 3256);
$l8 = $t106;
$l5 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t107 = ($l5 > $l8);
if ($t107) { break 8; }
__storeI32($l0 + 3256, $l5);
break 34;
} while (false);
F41::run(225391964, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(225391964, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(225391964, 143);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(225391964, 151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(225391964, 195);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(225391964, 555);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(225391964, 594);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(225391964, 612);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t108 = F193::run(($l6 + 280) & 0xFFFFFFFF);
$l28 = $t108;
$t109 = ($l34 === 0);
if ($t109) { break 2; }
$t110 = (($l28 & 1) === 0);
if ($t110) { break 2; }
$t111 = ($l34 !== 2);
if ($t111) { break 3; }
} while (false);
$l28 = (int)(($l18 < -6917529027641081856));
$l27 = __add64((($l28) ? ((__shru64($l18, 56)) & 31) : $l33), -2);
$t112 = __ltu64(1, $l27);
if ($t112) { break 10; }
$l28 = ($l28) ? (($l6 + 280) & 0xFFFFFFFF) : $l32;
$t113 = ($l27 & 0xFFFFFFFF);
if ($t113 === 0) { break 3; } elseif ($t113 === 1) { break 4; } else { break 3; }
} while (false);
do {
$t114 = ($l18 < 1);
if ($t114) { break 1; }
F61::run(($l6 + 280) & 0xFFFFFFFF);
} while (false);
$l17 = -1.0;
do {
$t115 = __loadI328U($l2 + 192);
$t116 = ($t115 !== 1);
if ($t116) { break 1; }
$t117 = __loadF64($l2 + 152);
$l17 = $t117;
} while (false);
$t118 = __loadI64($l0 + 264);
$l18 = $t118;
$t119 = !__ltu64($l16, $l18);
if ($t119) { break 6; }
$t120 = !__ltu64($l10, $l18);
if ($t120) { break 7; }
$t121 = __loadI32($l0 + 256);
$l28 = $t121;
$t122 = __loadF64($l2 + 160);
$t123 = __loadI328U((($l28 + $l24) & 0xFFFFFFFF) + 2917);
F1280::run($l15, $l14, ($l28 + (__mul32($l7, 2936))) & 0xFFFFFFFF, $t122, $l17, $t123);
F1673::run($l0, $l15, $l14, $l26, $l25);
F1494::run($l0, $l1, $l2, $l4);
F1028::run($l0, $l7, $l13, ($l6 + 308) & 0xFFFFFFFF, ($l6 + 307) & 0xFFFFFFFF, ($l6 + 306) & 0xFFFFFFFF);
$l28 = 1;
do {
$t124 = __loadI328U($l2 + 636);
$t125 = $t124;
if ($t125) { break 1; }
$t126 = __loadI328U($l2 + 195);
$l28 = $t126;
} while (false);
$l26 = $l21;
do {
$t127 = __loadI64($l2 + 168);
$t128 = __ltu64($t127, 2);
if ($t128) { break 1; }
$l26 = 0;
do {
$t129 = __loadI64($l0 + 1344);
$t130 = !__ltu64($l9, $t129);
if ($t130) { break 1; }
$t131 = __loadI32($l0 + 1336);
$t132 = __loadI32((($t131 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l26 = $t132;
} while (false);
$t133 = __loadI64($l0 + 264);
$t134 = !__ltu64($l26, $t133);
if ($t134) { break 9; }
$t135 = __loadI32($l0 + 256);
$t136 = __loadI328U((($t135 + (__mul32($l26, 2936))) & 0xFFFFFFFF) + 2909);
$l26 = ($t136) ? $l20 : $l21;
} while (false);
__storeI64($l6 + 256, 0);
__storeI64($l6 + 264, 0);
__storeI64($l6 + 272, 0);
$t137 = __loadF64($l2 + 552);
$l17 = $t137;
$t138 = __loadI64($l2 + 320);
$l18 = $t138;
$t139 = (((int)(($l18 === 0))) === 0);
if ($t139) { break 4; }
$t140 = __loadF64($l26);
$l29 = $t140;
$l30 = 0.0;
break 5;
} while (false);
$t141 = ($l18 < 1);
if ($t141) { break 13; }
break 12;
} while (false);
$t142 = __loadI3216U($l28);
$t143 = ($t142 === 29282);
if ($t143) { break 10; }
break 7;
} while (false);
$t144 = F20::run($l28, 266728, 3);
$t145 = $t144;
if ($t145) { break 6; }
$t146 = ($l18 >= 1);
if ($t146) { break 10; }
break 11;
} while (false);
$t147 = __loadF64($l2 + 128);
$t148 = __loadF64($l2 + 160);
$t149 = __loadI328U($l2 + 637);
$t150 = __loadF64($l2 + 440);
$t151 = __loadF64($l2 + 448);
$t152 = __loadI32($l2 + 312);
F1498::run(($l6 + 208) & 0xFFFFFFFF, $l0, $l8, $l34, $t147, $t148, $l17, $t149, $t150, $t151, $l28, $t152, $l18);
$t153 = __loadI64($l23);
$l18 = $t153;
__storeI64($l23, 0);
$t154 = __loadI64($l23 + 8);
$l27 = $t154;
__storeI64($l23 + 8, 0);
$t155 = __loadI64($l23 + 16);
$l33 = $t155;
__storeI64($l23 + 16, 0);
__storeI64($l6 + 184, $l18);
__storeI64($l6 + 192, $l27);
__storeI64($l6 + 200, $l33);
__storeI64($l6 + 256, $l18);
__storeI64($l6 + 264, $l27);
__storeI64($l6 + 272, $l33);
$t156 = __loadF64($l6 + 224);
$l17 = $t156;
$t157 = __loadF64($l6 + 216);
$l30 = $t157;
$t158 = __loadF64($l6 + 208);
$l29 = $t158;
} while (false);
__storeI64($l6 + 144, 0);
__storeI64($l6 + 152, 0);
$t159 = __loadF64($l2 + 152);
F139::run($l0, $l1, $l8, $l29, $t159, ($l6 + 312) & 0xFFFFFFFF, 0, 0.0, ($l6 + 144) & 0xFFFFFFFF, ($l6 + 256) & 0xFFFFFFFF, $l19);
F1492::run($l0, $l1, $l2, $l8, $l34, $l28, $l30, $l17, $l29);
break 5;
} while (false);
F41::run(225391964, 377);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(225391964, 390);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(225391964, 436);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t160 = __loadI64($l0 + 1512);
$t161 = !__ltu64($l9, $t160);
if ($t161) { break 2; }
$t162 = __loadI32($l0 + 1504);
$t163 = __loadI328U((($t162 + $l5) & 0xFFFFFFFF) + 27);
$t164 = F981::run(($l6 + 280) & 0xFFFFFFFF, $t163);
$l28 = $t164;
do {
$t165 = ($l18 < 1);
if ($t165) { break 1; }
F61::run(($l6 + 280) & 0xFFFFFFFF);
} while (false);
$t166 = $l28 & 1;
if ($t166) { break 5; }
$t167 = F979::run($l0, $l8, 0);
$t168 = (($t167 & 1) === 0);
if ($t168) { break 5; }
F1673::run($l0, $l15, $l14, $l26, $l25);
F1504::run($l0, $l1, $l2, $l8, $l4, ($l6 + 312) & 0xFFFFFFFF);
F1028::run($l0, $l7, $l13, ($l6 + 308) & 0xFFFFFFFF, ($l6 + 307) & 0xFFFFFFFF, ($l6 + 306) & 0xFFFFFFFF);
} while (false);
$t169 = __loadI64($l2 + 296);
$l14 = $t169;
break 5;
} while (false);
F41::run(225391964, 281);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t170 = ($l18 < 1);
if ($t170) { break 2; }
} while (false);
F61::run(($l6 + 280) & 0xFFFFFFFF);
} while (false);
$l17 = -1.0;
do {
$t171 = __loadI328U($l2 + 192);
$t172 = ($t171 === 0);
if ($t172) { break 1; }
$t173 = __loadF64($l2 + 152);
$l17 = $t173;
} while (false);
$t174 = __loadI64($l0 + 264);
$t175 = !__ltu64($l16, $t174);
if ($t175) { break 2; }
$t176 = __loadF64($l2 + 160);
$t177 = __loadF64($l2 + 152);
$t178 = __loadI32($l0 + 256);
$t179 = __loadI328U((($t178 + $l24) & 0xFFFFFFFF) + 2917);
F1379::run($l0, $l1, $l15, $l8, $l26, $t176, $t177, $l17, $t179, ($l6 + 312) & 0xFFFFFFFF, $l22);
} while (false);
$l8 = 4294967295;
do {
$t180 = __loadI64($l0 + 1512);
$l18 = $t180;
$t181 = !__ltu64($l9, $l18);
if ($t181) { break 1; }
$t182 = __loadI32($l0 + 1504);
$t183 = __loadI32((($t182 + $l5) & 0xFFFFFFFF) + 8);
$l8 = $t183;
} while (false);
$t184 = __loadI328U($l6 + 307);
$l25 = $t184;
$t185 = __loadI32($l6 + 308);
$l26 = $t185;
continue 5;
} while (false);
F41::run(225391964, 331);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F61::run($l8);
} while (false);
$l8 = 4294967295;
$t186 = __loadI64($l0 + 1512);
$l18 = $t186;
$t187 = !__ltu64($l9, $l18);
if ($t187) { continue 1; }
$t188 = __loadI32($l0 + 1504);
$t189 = __loadI32((($t188 + $l5) & 0xFFFFFFFF) + 8);
$l8 = $t189;
continue 1;
}
break;
}
} while (false);
F41::run(225391964, 72);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(225391964, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l6 + 336) & 0xFFFFFFFF;
}
}
