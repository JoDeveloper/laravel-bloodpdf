<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1336 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l4 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
$t0 = __loadF64($l2 + 16);
$l6 = $t0;
$t1 = ($l6 >= (0.0));
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, $l5, $l1, 312);
$l7 = 1;
break 2;
} while (false);
do {
do {
do {
$t2 = __loadI64($l1 + 200);
$t3 = ($t2 !== 0);
if ($t3) { break 1; }
$t4 = __loadI328U($l1 + 300);
$t5 = $t4 & 1;
if ($t5) { break 1; }
$t6 = __loadI64($l1 + 8);
$t7 = ($t6 !== 0);
if ($t7) { break 1; }
$t8 = __loadI64($l1 + 32);
$t9 = ($t8 !== 0);
if ($t9) { break 1; }
$t10 = __loadI328U($l1 + 298);
$t11 = $t10 & 1;
if ($t11) { break 1; }
$t12 = __loadI328U($l1 + 303);
$t13 = $t12 & 1;
if ($t13) { break 1; }
$t14 = __loadF64($l1 + 272);
$t15 = ($t14 == (0.0));
if ($t15) { break 2; }
} while (false);
$t16 = __loadF64($l1 + 232);
$l8 = $t16;
$t17 = __loadF64($l1 + 264);
$l9 = $l8 + $t17;
$l10 = 1;
break 2;
} while (false);
$t18 = __loadF64($l1 + 232);
$l8 = $t18;
$t19 = __loadF64($l1 + 264);
$l9 = $t19;
$t20 = __loadI328U($l1 + 288);
$l10 = $t20 | ((int)(($l9 > (0.0))));
$l9 = ($l10) ? ($l8 + $l9) : (0.0);
} while (false);
$t21 = __loadI32($l1 + 280);
F1302::run(($l4 + 176) & 0xFFFFFFFF, $l3, $t21);
$l11 = __fdiv($l8, (1000.0));
$t22 = __loadI3216S($l4 + 206);
$t23 = F152::run($l11 * ((float)__s32($t22)), $l8);
$l12 = $t23;
$t24 = __loadI3216S($l4 + 202);
$t25 = F152::run($l11 * (-((float)__s32($t24))), $l8 * (0.5));
$l13 = $t25;
$l7 = 1;
do {
$t26 = __loadF64($l1 + 216);
$l14 = $t26;
$t27 = __loadI3216S($l4 + 200);
$t28 = F152::run($l11 * (-((float)__s32($t27))), 0.0);
$l15 = ($l14 - $t28) - $l9;
$t29 = __loadF64($l1 + 224);
$l16 = $t29;
$l12 = ($l16 - $l12) - $l9;
$t30 = __loadI3216S($l4 + 204);
$t31 = F152::run($l11 * ((float)__s32($t30)), $l8);
$t32 = __loadF64($l1 + 256);
$t33 = F152::run(0.0, $t32);
$l8 = $l9 + ($t31 + ($l14 + $t33));
$l9 = $l9 + ($l13 + $l16);
$t34 = F1337::run($l2, $l15, $l12, $l8, $l9);
$t35 = (($t34 & 1) === 0);
if ($t35) { break 1; }
__copy($__bloodpdfEngineM, $l5, $l1, 312);
break 2;
} while (false);
do {
$t36 = F1338::run($l2, $l15, $l12, $l8, $l9);
$t37 = (($t36 & 1) === 0);
if ($t37) { break 1; }
do {
do {
$t38 = $l10;
if ($t38) { break 1; }
$t39 = __loadI32($l1 + 280);
$l7 = $t39;
$t40 = ($l7 < 14);
if ($t40) { break 1; }
$t41 = __loadI64($l1 + 152);
$l17 = $t41;
$t42 = ($l17 === 0);
if ($t42) { break 1; }
$t43 = __loadI64($l3 + 32);
$t44 = __ltu64(((($l7 + 4294967282) & 0xFFFFFFFF)), $t43);
if ($t44) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, $l5, $l1, 312);
$l7 = 1;
break 3;
} while (false);
$l18 = ($l1 + 144) & 0xFFFFFFFF;
__storeI64($l4 + 280, 0);
__storeI64($l4 + 288, 0);
__storeI64($l4 + 296, 0);
__storeI64($l4 + 272, 0);
$l19 = ($l1 + 120) & 0xFFFFFFFF;
$t45 = __loadI32($l1 + 120);
$t46 = __loadI64($l1 + 136);
$l20 = $t46;
$l7 = (int)(($l20 < -6917529027641081856));
__storeI32($l4 + 256, ($l7) ? $l19 : $t45);
$t47 = __loadI64($l1 + 128);
__storeI64($l4 + 264, ($l7) ? ((__shru64($l20, 56)) & 31) : $t47);
$t48 = __loadF64($l1 + 232);
$l8 = $t48;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t49 = F658::run(($l4 + 256) & 0xFFFFFFFF);
$l7 = $t49;
$t50 = ($l7 === 1114112);
if ($t50) { break 2; }
$t51 = F74::run(($l4 + 280) & 0xFFFFFFFF, 4, 2846310129);
__storeI32($t51, $l7);
continue 1;
}
} while (false);
$t52 = __loadF64($l1 + 248);
$l9 = $t52;
$t53 = __loadI64($l4 + 288);
$l21 = $t53;
$l7 = 0;
$l22 = 0;
F78::run(($l4 + 80) & 0xFFFFFFFF, 0, 0, 0, 8, __add64($l17, 1), 0, 2846310129);
__storeI64($l4 + 240, 0);
__storeI32($l4 + 236, 0);
$t54 = __loadI64($l4 + 96);
__storeI64($l4 + 248, $t54);
$t55 = __loadI64($l4 + 80);
__storeI6432($l4 + 232, $t55);
$l23 = (int)(($l21 === $l17));
$l24 = ($l23 & ((int)(($l9 != (0.0))))) & ((int)(($l8 > (0.0))));
$l25 = ($l1 + 168) & 0xFFFFFFFF;
$l9 = __fdiv($l8, (1000.0));
$t56 = __loadF64($l2 + 8);
$l26 = $t56;
$t57 = __loadF64($l2 + 24);
$l27 = $l26 + $t57;
$t58 = __loadF64($l2);
$l16 = $t58;
$l15 = $l16 + $l6;
$t59 = __loadF64($l1 + 216);
$l8 = $t59;
$l10 = 0;
$t60 = __loadI32($l4 + 280);
$l28 = $t60;
$l29 = $l28;
$l30 = 0;
$l31 = $l17;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = $l22;
$t61 = ($l17 === $l20);
if ($t61) { break 2; }
$t62 = __loadI64($l1 + 152);
$t63 = !__ltu64($l20, $t62);
if ($t63) { break 3; }
$t64 = __loadI32($l1 + 280);
$t65 = __loadI32($l1 + 144);
$t66 = __loadI3216U((($t65 + $l7) & 0xFFFFFFFF));
F1339::run(($l4 + 176) & 0xFFFFFFFF, $l3, $t64, $t66);
do {
$t67 = __loadI328U($l4 + 176);
$t68 = ($t67 !== 1);
if ($t68) { break 1; }
$t69 = __loadF64($l4 + 216);
$l6 = $t69;
$t70 = __loadF64($l4 + 208);
$l12 = $t70;
$t71 = __loadF64($l4 + 200);
$l13 = $t71;
$t72 = __loadF64($l4 + 192);
$l14 = $t72;
$t73 = __loadF64($l4 + 184);
$l11 = $t73;
$t74 = __loadI328U($l4 + 224);
$l32 = $t74;
$t75 = F74::run(($l4 + 232) & 0xFFFFFFFF, 8, 2846310129);
__storeF64($t75, $l8);
do {
do {
$t76 = $l32 & 1;
if ($t76) { break 1; }
$t77 = (((int)(($l8 >= $l16))) === 0);
if ($t77) { break 2; }
$t78 = (((int)(($l8 <= $l15))) === 0);
if ($t78) { break 2; }
$t79 = __loadF64($l1 + 224);
$l6 = $t79;
$t80 = (((int)(($l6 >= $l26))) === 0);
if ($t80) { break 2; }
$t81 = (((int)(($l6 <= $l27))) === 0);
if ($t81) { break 2; }
$l31 = (($l31 === $l17)) ? $l20 : $l31;
$l30 = $l20;
break 2;
} while (false);
$t82 = __loadF64($l1 + 224);
$t83 = $l8 + ($l9 * $l14);
$l14 = $t82;
$t84 = F1338::run($l2, $t83, $l14 - ($l9 * $l6), $l8 + ($l9 * $l12), $l14 - ($l9 * $l13));
$l32 = $t84 & 1;
$l31 = ($l32) ? ((($l31 === $l17)) ? $l20 : $l31) : $l31;
$l30 = ($l32) ? $l20 : $l30;
} while (false);
$t85 = __loadF64($l1 + 240);
$l8 = ($l8 + ($l9 * $l11)) + $t85;
do {
$l22 = __add64($l20, 1);
$t86 = !__ltu64($l22, $l17);
if ($t86) { break 1; }
do {
$t87 = __loadI64($l1 + 176);
$t88 = !__ltu64($l20, $t87);
if ($t88) { break 1; }
$t89 = __loadI32($l25);
$t90 = __loadF64((($t89 + $l10) & 0xFFFFFFFF));
$l8 = $l8 + ($l9 * $t90);
} while (false);
$t91 = ($l24 === 0);
if ($t91) { break 1; }
$t92 = __loadI32($l29);
$t93 = ($t92 !== 32);
if ($t93) { break 1; }
$t94 = __loadF64($l1 + 248);
$l8 = $l8 + $t94;
} while (false);
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l29 = ($l29 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t95 = __loadI64($l4 + 248);
$t96 = ($t95 === 0);
if ($t96) { break 1; }
$t97 = __loadI6432U($l4 + 232);
F85::run($t97);
} while (false);
do {
$t98 = __loadI64($l4 + 296);
$t99 = ($t98 === 0);
if ($t99) { break 1; }
F85::run($l28);
} while (false);
__copy($__bloodpdfEngineM, $l5, $l1, 312);
$l7 = 1;
break 8;
} while (false);
$t100 = F74::run(($l4 + 232) & 0xFFFFFFFF, 8, 2846310129);
__storeF64($t100, $l8);
do {
$t101 = ($l31 !== $l17);
if ($t101) { break 1; }
do {
$t102 = __loadI64($l4 + 248);
$t103 = ($t102 === 0);
if ($t103) { break 1; }
$t104 = __loadI6432U($l4 + 232);
F85::run($t104);
} while (false);
$t105 = __loadI64($l4 + 296);
$t106 = ($t105 === 0);
if ($t106) { break 7; }
F85::run($l28);
break 7;
} while (false);
$l22 = __add64($l30, 1);
do {
$t107 = ($l31 !== 0);
if ($t107) { break 1; }
$t108 = ($l22 !== $l17);
if ($t108) { break 1; }
do {
$t109 = __loadI64($l4 + 248);
$t110 = ($t109 === 0);
if ($t110) { break 1; }
$t111 = __loadI6432U($l4 + 232);
F85::run($t111);
} while (false);
do {
$t112 = __loadI64($l4 + 296);
$t113 = ($t112 === 0);
if ($t113) { break 1; }
F85::run($l28);
} while (false);
__copy($__bloodpdfEngineM, $l5, $l1, 312);
$l7 = 1;
break 8;
} while (false);
do {
$t114 = $l23;
if ($t114) { break 1; }
$t115 = __loadI64($l1 + 136);
$l20 = $t115;
$t116 = __loadI64($l1 + 128);
$t117 = (((($l20 < -6917529027641081856)) ? ((__shru64($l20, 56)) & 31) : $t116) === 0);
if ($t117) { break 1; }
do {
$t118 = __loadI64($l4 + 248);
$t119 = ($t118 === 0);
if ($t119) { break 1; }
$t120 = __loadI6432U($l4 + 232);
F85::run($t120);
} while (false);
do {
$t121 = __loadI64($l4 + 296);
$t122 = ($t121 === 0);
if ($t122) { break 1; }
F85::run($l28);
} while (false);
__copy($__bloodpdfEngineM, $l5, $l1, 312);
$l7 = 1;
break 8;
} while (false);
$l20 = __sub64($l22, $l31);
$t123 = __ltu64($l22, $l20);
if ($t123) { break 2; }
$l33 = 0;
$l2 = 0;
$l7 = 0;
$l34 = 0;
do {
$t124 = ($l20 === 0);
if ($t124) { break 1; }
F78::run(($l4 + 56) & 0xFFFFFFFF, 0, 0, 0, 2, $l20, 0, 2846310129);
$t125 = __loadI32($l4 + 56);
$l7 = $t125;
$t126 = __loadI64($l4 + 72);
$l34 = $t126;
} while (false);
__storeI64($l4 + 168, $l34);
__storeI64($l4 + 160, 0);
__storeI32($l4 + 156, 0);
__storeI32($l4 + 152, $l7);
__storeI64($l4 + 128, 0);
__storeI64($l4 + 136, 0);
__storeI64($l4 + 144, 0);
do {
$t127 = ($l22 === $l31);
if ($t127) { break 1; }
F78::run(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 4, $l20, 0, 2846310129);
$t128 = __loadI32($l4 + 32);
$l2 = $t128;
$t129 = __loadI64($l4 + 48);
$l33 = $t129;
} while (false);
__storeI64($l4 + 120, $l33);
__storeI64($l4 + 112, 0);
__storeI32($l4 + 108, 0);
__storeI32($l4 + 104, $l2);
$l29 = ($l31 & 0xFFFFFFFF);
$l2 = ($l29 << (1 & 31)) & 0xFFFFFFFF;
$l7 = ($l29 << (3 & 31)) & 0xFFFFFFFF;
$l3 = ($l28 + (($l29 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l20 = $l31;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t130 = __ltu64($l30, $l20);
if ($t130) { break 1; }
$t131 = __loadI64($l1 + 152);
$t132 = __ltu64($l20, $t131);
if ($t132) { break 2; }
F48::run(1423155064, 337);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t133 = __loadI64($l4 + 296);
$t134 = ($t133 === 0);
if ($t134) { break 1; }
F85::run($l28);
} while (false);
$t135 = __loadI64($l4 + 240);
$l20 = $t135;
$t136 = !__ltu64($l31, $l20);
if ($t136) { break 8; }
$t137 = __loadI32($l4 + 232);
$l2 = $t137;
$t138 = __loadF64((($l2 + (($l29 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t138;
__storeF64($l1 + 216, $l8);
$t139 = !__ltu64($l22, $l20);
if ($t139) { break 9; }
$t140 = __loadF64((($l2 + (((($l22 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t140;
do {
$t141 = __loadI64($l4 + 248);
$t142 = ($t141 === 0);
if ($t142) { break 1; }
F85::run($l2);
} while (false);
__storeF64($l1 + 256, $l9 - $l8);
do {
$t143 = __loadI64($l1 + 160);
$t144 = ($t143 === 0);
if ($t144) { break 1; }
$t145 = __loadI6432U($l18);
F85::run($t145);
} while (false);
$t146 = __loadI64($l4 + 168);
__storeI64($l18 + 16, $t146);
$t147 = __loadI64($l4 + 160);
__storeI64($l18 + 8, $t147);
$t148 = __loadI64($l4 + 152);
__storeI64($l18, $t148);
do {
$t149 = __loadI64($l1 + 184);
$t150 = ($t149 === 0);
if ($t150) { break 1; }
$t151 = __loadI6432U($l25);
F85::run($t151);
} while (false);
$t152 = __loadI64($l4 + 144);
__storeI64($l25 + 16, $t152);
$t153 = __loadI64($l4 + 136);
__storeI64($l25 + 8, $t153);
$t154 = __loadI64($l4 + 128);
__storeI64($l25, $t154);
$t155 = ($l21 !== $l17);
if ($t155) { break 3; }
$t156 = __loadI32($l4 + 104);
$l7 = $t156;
$t157 = __loadI64($l4 + 112);
F978::run(($l4 + 8) & 0xFFFFFFFF, $l7, $t157);
$t158 = __loadI64($l4 + 24);
$l20 = $t158;
$t159 = __loadI64($l4 + 16);
$l17 = $t159;
$t160 = __loadI32($l4 + 8);
$l2 = $t160;
do {
$t161 = __loadI64($l4 + 120);
$t162 = ($t161 === 0);
if ($t162) { break 1; }
F85::run($l7);
} while (false);
do {
$t163 = __loadI64($l1 + 136);
$t164 = ($t163 < 1);
if ($t164) { break 1; }
F64::run($l19);
} while (false);
__storeI64($l1 + 136, $l20);
__storeI64($l1 + 128, $l17);
__storeI32($l1 + 124, 0);
__storeI32($l1 + 120, $l2);
break 4;
} while (false);
$t165 = __loadI32($l1 + 144);
$t166 = __loadI3216U((($t165 + $l2) & 0xFFFFFFFF));
$l10 = $t166;
$t167 = F74::run(($l4 + 152) & 0xFFFFFFFF, 2, 2846310129);
__storeI3216($t167, $l10);
do {
$t168 = __loadI64($l1 + 176);
$t169 = !__ltu64($l20, $t168);
if ($t169) { break 1; }
$t170 = __loadI32($l25);
$t171 = __loadF64((($t170 + $l7) & 0xFFFFFFFF));
$l8 = $t171;
$t172 = F74::run(($l4 + 128) & 0xFFFFFFFF, 8, 2846310129);
__storeF64($t172, $l8);
} while (false);
do {
$t173 = ($l21 !== $l17);
if ($t173) { break 1; }
$t174 = !__ltu64($l20, $l17);
if ($t174) { break 7; }
$t175 = __loadI32($l3);
$l10 = $t175;
$t176 = F74::run(($l4 + 104) & 0xFFFFFFFF, 4, 2846310129);
__storeI32($t176, $l10);
} while (false);
$l20 = __add64($l20, 1);
$l2 = ($l2 + 2) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t177 = __loadI64($l4 + 120);
$t178 = ($t177 === 0);
if ($t178) { break 1; }
$t179 = __loadI6432U($l4 + 104);
F85::run($t179);
} while (false);
__copy($__bloodpdfEngineM, $l5, $l1, 312);
$l7 = 1;
break 7;
} while (false);
F48::run(1423155064, 161);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1423155064, 314);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1423155064, 358);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1423155064, 365);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1423155064, 372);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F126::run($l1);
$l7 = 0;
} while (false);
__storeI328($l0, $l7);
$__bloodpdfEngineG0 = ($l4 + 304) & 0xFFFFFFFF;
}
}
