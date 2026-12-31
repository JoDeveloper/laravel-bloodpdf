<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1181 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, $l36, $l37, $l38, $l39, $l40, $l41) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0;
$l80 = 0;
$l81 = 0;
$l82 = 0.0;
$l83 = 0.0;
$l84 = 0;
$l85 = 0.0;
$l86 = 0.0;
$l42 = ($__bloodpdfEngineG0 - 33440) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l42;
__fill($__bloodpdfEngineM, ($l42 + 27096) & 0xFFFFFFFF, 0, 56);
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
$t0 = __loadI64($l13 + 8);
$l43 = $t0;
$l44 = $l4;
$t1 = !__ltu64($l44, $l43);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 152);
$l45 = $t2;
$l46 = $l3;
$t3 = !__ltu64($l46, $l45);
if ($t3) { break 2; }
$l47 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$t4 = __loadI32($l13);
$l48 = $t4;
$t5 = __loadI32($l0 + 144);
$l49 = $t5;
$l50 = ($l49 + (__mul32($l3, 28))) & 0xFFFFFFFF;
$t6 = __loadI3216U($l50 + 24);
$l51 = $t6;
$l52 = 0;
do {
$t7 = __loadI328U($l50 + 27);
$l53 = $t7;
$t8 = $l53 & 1;
if ($t8) { break 1; }
$t9 = __loadI3216U($l1 + 228);
$l52 = (int)(($l51 === $t9));
} while (false);
$l54 = ($l48 + $l47) & 0xFFFFFFFF;
$l55 = $l11;
$l56 = $l10;
do {
$t10 = ($l7 === 0);
if ($t10) { break 1; }
$l57 = __add64($l7, 1);
$l47 = ($l6 + (__mul32((($l7 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t11 = __loadF64((($l47 + 4294967272) & 0xFFFFFFFF));
$l56 = $t11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l57 = __add64($l57, -1);
$t12 = ($l57 >= 1);
if ($t12) { break 1; }
$l55 = $l11;
break 3;
} while (false);
$l58 = ($l47 + 4294967292) & 0xFFFFFFFF;
$l59 = ($l47 + 4294967248) & 0xFFFFFFFF;
$l47 = $l59;
$t13 = __loadI328U($l58);
$t14 = ($t13 !== 1);
if ($t14) { continue 1; }
break;
}
$t15 = __loadF64($l59 + 32);
$l55 = $t15;
} while (false);
$t16 = __loadI32($l54);
$l60 = $t16;
$l61 = 0;
$l62 = 4294967295;
$l63 = 0;
$t17 = __loadI328U($l2 + 460);
$t18 = ($t17 !== 1);
if ($t18) { break 13; }
$t19 = ($l7 !== 0);
if ($t19) { break 13; }
$t20 = ($l52 | $l53) & 1;
if ($t20) { break 13; }
$l63 = 0;
$t21 = __loadI3216U($l1 + 230);
$t22 = ($l51 === $t21);
if ($t22) { break 12; }
$l47 = 1;
do {
$t23 = __loadI328U($l1 + 236);
$t24 = ($t23 !== 1);
if ($t24) { break 1; }
$l47 = 0;
$t25 = __loadI3216U($l1 + 232);
$t26 = ($l51 === $t25);
if ($t26) { break 1; }
$t27 = __loadI3216U($l1 + 234);
$l47 = (int)(($l51 !== $t27));
} while (false);
$l61 = 0;
$t28 = ($l4 === $l3);
if ($t28) { break 13; }
$t29 = ($l4 === 4294967295);
if ($t29) { break 13; }
$t30 = ($l47 === 0);
if ($t30) { break 13; }
$t31 = !__ltu64($l44, $l45);
if ($t31) { break 3; }
$l61 = 0;
$l62 = 4294967295;
$l47 = ($l49 + (__mul32($l4, 28))) & 0xFFFFFFFF;
$t32 = __loadI328U($l47 + 27);
$t33 = $t32 & 1;
if ($t33) { break 13; }
$t34 = __loadI32($l47 + 16);
$t35 = $t34;
if ($t35) { break 13; }
$t36 = __loadI3216U($l47 + 24);
$l58 = $t36;
$t37 = __loadI32($l47);
$l47 = $t37;
$l61 = 0;
$l63 = 0;
$l57 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
do {
do {
$t38 = __loadI32($l50 + 16);
$t39 = $t38;
if ($t39 === 0) { break 2; } elseif ($t39 === 1) { break 1; } else { break 16; }
} while (false);
$l62 = 4294967295;
$t40 = __loadI32($l1 + 220);
$l59 = $t40;
$t41 = ($l59 === 4294967295);
if ($t41) { break 13; }
$t42 = __loadI64($l0 + 176);
$t43 = __loadI32($l50 + 12);
$l54 = $t43;
$t44 = !__ltu64($l54, $t42);
if ($t44) { break 5; }
$t45 = __loadI32($l0 + 168);
$l54 = ($t45 + (__mul32($l54, 12))) & 0xFFFFFFFF;
$t46 = __loadI32($l54);
$t47 = ($t46 !== $l59);
if ($t47) { break 13; }
$t48 = __loadI6432U($l54 + 4);
$l57 = $t48;
$t49 = __loadI6432U($l54 + 8);
$l68 = __add64($l57, $t49);
$t50 = __loadI64($l0 + 208);
$t51 = $l57;
$l57 = $t50;
$t52 = __loadI64($l0 + 200);
$l59 = (int)(__ltu64(((($l57 < -6917529027641081856)) ? ((__shru64($l57, 56)) & 31) : $t52), $l68));
$l57 = ($l59) ? 0 : $t51;
$l63 = ($l59) ? 0 : $l68;
} while (false);
$l61 = 0;
do {
$t53 = __loadI328U($l2 + 456);
$t54 = ($t53 !== 1);
if ($t54) { break 1; }
$l59 = 0;
$l54 = 0;
do {
$t55 = __loadI64($l1 + 8);
$l68 = $t55;
$t56 = !__ltu64($l46, $l68);
if ($t56) { break 1; }
$t57 = __loadI32($l1);
$t58 = __loadI32((($t57 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l54 = $t58;
} while (false);
do {
$t59 = !__ltu64($l44, $l68);
if ($t59) { break 1; }
$t60 = __loadI32($l1);
$t61 = __loadI32((($t60 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l59 = $t61;
} while (false);
$l61 = ((($l59 << (1 & 31)) & 0xFFFFFFFF) & 2) | ($l54 & 1);
$t62 = __loadI328U($l2 + 461);
$t63 = ($t62 !== 1);
if ($t63) { break 1; }
$l4 = (($l54 === 1)) ? ($l61 | 4) : $l61;
$l61 = (($l59 === 1)) ? ($l4 | 8) : $l4;
} while (false);
$t64 = __ltu64($l63, $l57);
if ($t64) { break 5; }
$t65 = __loadI64($l0 + 208);
$l44 = $t65;
$t66 = __loadI64($l0 + 200);
$l59 = (int)(($l44 < -6917529027641081856));
$l44 = ($l59) ? ((__shru64($l44, 56)) & 31) : $t66;
$t67 = __ltu64($l44, $l63);
if ($t67) { break 5; }
$t68 = __loadI32($l0 + 192);
$l59 = ($l59) ? (($l0 + 192) & 0xFFFFFFFF) : $t68;
do {
$t69 = ($l57 === $l44);
if ($t69) { break 1; }
$t70 = __loadI328S((($l59 + (($l57 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t71 = (__s32($t70) <= __s32(4294967231));
if ($t71) { break 7; }
} while (false);
do {
$t72 = ($l63 === $l44);
if ($t72) { break 1; }
$t73 = __loadI328S((($l59 + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t74 = (__s32($t73) <= __s32(4294967231));
if ($t74) { break 8; }
} while (false);
$l68 = __sub64($l63, $l57);
$l44 = __mul64(($l68 ^ (__mul64(((__mul64(((__mul64(((__mul64(($l60 ^ -3750763034362895579), 1099511628211)) ^ $l47), 1099511628211)) ^ $l5), 1099511628211)) ^ $l61), 1099511628211))), 1099511628211);
$l4 = ($l59 + (($l57 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
$l54 = (int)(($l63 === $l57));
$t75 = $l54;
if ($t75) { break 1; }
$t76 = __loadI648U($l4);
$t77 = __loadI648U((((($l4 + (($l68 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l44 = __mul64(((__mul64(($l44 ^ $t76), 1099511628211)) ^ $t77), 1099511628211);
} while (false);
$l66 = $l44 & 63;
$t78 = __loadI64($l24 + 8);
$t79 = !__ltu64($l66, $t78);
if ($t79) { break 8; }
$l67 = 1;
$t80 = __loadI32($l24);
$t81 = __loadI32((($t80 + (((($l66 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l59 = $t81;
$t82 = ($l59 === 4294967295);
if ($t82) { break 11; }
$t83 = __loadI64($l25 + 8);
$t84 = !__ltu64($l59, $t83);
if ($t84) { break 9; }
$t85 = __loadI32($l25);
$l59 = ($t85 + (__mul32($l59, 48))) & 0xFFFFFFFF;
$t86 = __loadI32($l59 + 24);
$t87 = ($t86 !== $l60);
if ($t87) { break 11; }
$t88 = __loadI32($l59 + 28);
$t89 = ($t88 !== $l47);
if ($t89) { break 11; }
$t90 = __loadI32($l59 + 32);
$t91 = ($t90 !== $l5);
if ($t91) { break 11; }
$t92 = __loadI3216U($l59 + 40);
$t93 = ($t92 !== $l51);
if ($t93) { break 11; }
$t94 = __loadI3216U($l59 + 42);
$t95 = ($t94 !== ($l58 & 65535));
if ($t95) { break 11; }
$t96 = __loadI328U($l59 + 44);
$t97 = ($t96 !== $l61);
if ($t97) { break 11; }
$t98 = __loadI64($l59 + 16);
$l44 = $t98;
$t99 = __loadI64($l59 + 8);
$l69 = (int)(($l44 < -6917529027641081856));
$t100 = ((($l69) ? ((__shru64($l44, 56)) & 31) : $t99) !== $l68);
if ($t100) { break 11; }
do {
$t101 = $l54;
if ($t101) { break 1; }
$l64 = $l57;
$l65 = $l58;
$l62 = $l47;
$t102 = __loadI32($l59);
$t103 = F20::run(($l69) ? $l59 : $t102, $l4, ($l68 & 0xFFFFFFFF));
$t104 = $t103;
if ($t104) { break 15; }
} while (false);
$t105 = !__ltu64($l46, $l43);
if ($t105) { break 10; }
$t106 = __loadI32($l59 + 36);
$l2 = $t106;
do {
$t107 = __loadI64($l13 + 16);
$t108 = ($t107 !== 0);
if ($t108) { break 1; }
__storeI64($l42 + 33272, 0);
__storeI64($l42 + 33288, 0);
__storeI64($l42 + 33280, $l43);
__storeI32($l42 + 33272, $l48);
F169::run(($l42 + 33272) & 0xFFFFFFFF, $l43, $l43, 1011364563);
$t109 = __loadI32($l42 + 33272);
$l48 = $t109;
__storeI32($l13, $l48);
$t110 = __loadI64($l42 + 33280);
__storeI64($l13 + 8, $t110);
$t111 = __loadI64($l42 + 33288);
__storeI64($l13 + 16, $t111);
} while (false);
__storeI32((($l48 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
$l59 = 0;
break 15;
} while (false);
F41::run(505682281, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 139);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 171);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(505682281, 295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(505682281, 295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 317);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 325);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 366);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l64 = $l57;
$l65 = $l58;
$l62 = $l47;
break 3;
} while (false);
$l61 = 0;
} while (false);
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
} while (false);
do {
$t112 = __loadI32($l26);
$t113 = ($t112 === 0);
if ($t113) { break 1; }
$t114 = __loadI64($l26 + 8);
$t115 = ($t114 === 0);
if ($t115) { break 1; }
__storeI64($l26 + 8, 0);
} while (false);
do {
$t116 = __loadI32($l27);
$t117 = ($t116 === 0);
if ($t117) { break 1; }
$t118 = __loadI64($l27 + 8);
$t119 = ($t118 === 0);
if ($t119) { break 1; }
__storeI64($l27 + 8, 0);
} while (false);
do {
$t120 = __loadI32($l28);
$t121 = ($t120 === 0);
if ($t121) { break 1; }
$t122 = __loadI64($l28 + 8);
$t123 = ($t122 === 0);
if ($t123) { break 1; }
__storeI64($l28 + 8, 0);
} while (false);
do {
$t124 = __loadI32($l29);
$t125 = ($t124 === 0);
if ($t125) { break 1; }
$t126 = __loadI64($l29 + 8);
$t127 = ($t126 === 0);
if ($t127) { break 1; }
__storeI64($l29 + 8, 0);
} while (false);
do {
$t128 = __loadI32($l30);
$t129 = ($t128 === 0);
if ($t129) { break 1; }
$t130 = __loadI64($l30 + 8);
$t131 = ($t130 === 0);
if ($t131) { break 1; }
__storeI64($l30 + 8, 0);
} while (false);
do {
$t132 = __loadI32($l31);
$t133 = ($t132 === 0);
if ($t133) { break 1; }
$t134 = __loadI64($l31 + 8);
$t135 = ($t134 === 0);
if ($t135) { break 1; }
__storeI64($l31 + 8, 0);
} while (false);
do {
$t136 = __loadI32($l32);
$t137 = ($t136 === 0);
if ($t137) { break 1; }
$t138 = __loadI64($l32 + 8);
$t139 = ($t138 === 0);
if ($t139) { break 1; }
__storeI64($l32 + 8, 0);
} while (false);
do {
$t140 = __loadI32($l33);
$t141 = ($t140 === 0);
if ($t141) { break 1; }
$t142 = __loadI64($l33 + 8);
$t143 = ($t142 === 0);
if ($t143) { break 1; }
__storeI64($l33 + 8, 0);
} while (false);
__storeI328($l42 + 33103, 0);
$t144 = __loadI32($l1 + 216);
F1271::run(($l42 + 456) & 0xFFFFFFFF, $l0, $l3, $t144);
do {
do {
do {
do {
do {
do {
$t145 = __loadI328U($l42 + 456);
$t146 = ($t145 !== 1);
if ($t146) { break 1; }
$t147 = __loadI64($l42 + 472);
$l57 = $t147;
$t148 = __loadI64($l42 + 464);
$l44 = $t148;
$t149 = !__ltu64($l44, $l57);
if ($t149) { break 1; }
$t150 = __loadI64($l0 + 208);
$l68 = $t150;
$t151 = __loadI64($l0 + 200);
$l47 = (int)(($l68 < -6917529027641081856));
$l68 = ($l47) ? ((__shru64($l68, 56)) & 31) : $t151;
$t152 = __ltu64($l68, $l57);
if ($t152) { break 5; }
$t153 = __loadI32($l0 + 192);
$l58 = ($l47) ? (($l0 + 192) & 0xFFFFFFFF) : $t153;
$l47 = ($l58 + (($l44 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t154 = __loadI328S($l47);
$t155 = (__s32($t154) <= __s32(4294967231));
if ($t155) { break 4; }
do {
$t156 = ($l57 === $l68);
if ($t156) { break 1; }
$t157 = __loadI328S((($l58 + (($l57 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t158 = (__s32($t157) <= __s32(4294967231));
if ($t158) { break 4; }
} while (false);
__storeI64($l42 + 384, -5764607523034234880);
__storeI32($l42 + 372, 0);
__storeI32($l42 + 368, $l47);
__storeI64($l42 + 376, __sub64($l57, $l44));
$t159 = F492::run($l2, ($l42 + 368) & 0xFFFFFFFF);
$l57 = $t159;
$t160 = (($l57 & 255) !== 1);
if ($t160) { break 1; }
$l57 = __shru64($l57, 32);
$t161 = __loadI64($l2 + 416);
$t162 = !__ltu64($l57, $t161);
if ($t162) { break 2; }
$t163 = __loadI32($l2 + 408);
$l47 = ($t163 + (__mul32((($l57 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t164 = __loadI32($l47);
$t165 = __loadI64((($l47 + 8) & 0xFFFFFFFF));
$l57 = $t165;
F1898::run((($l57 === 0)) ? 437376 : $t164, $l57, $l0, $l1, $l2, $l3, $l6, $l7, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, ($l42 + 33103) & 0xFFFFFFFF);
} while (false);
$t166 = __loadI32($l1 + 220);
F1271::run(($l42 + 456) & 0xFFFFFFFF, $l0, $l3, $t166);
$t167 = __loadI328U($l42 + 456);
$t168 = ($t167 !== 1);
if ($t168) { break 5; }
$t169 = __loadI64($l42 + 472);
$l68 = $t169;
$t170 = __loadI64($l42 + 464);
$l70 = $t170;
$l69 = ($l2 + 128) & 0xFFFFFFFF;
$l58 = ($l0 + 192) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t171 = !__ltu64($l70, $l68);
if ($t171) { break 6; }
$l47 = ($l70 & 0xFFFFFFFF);
$l57 = $l70;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t172 = ($l68 === $l57);
if ($t172) { break 7; }
do {
$t173 = __loadI64($l0 + 208);
$l44 = $t173;
$t174 = __loadI64($l0 + 200);
$l59 = (int)(($l44 < -6917529027641081856));
$l71 = ($l59) ? ((__shru64($l44, 56)) & 31) : $t174;
$t175 = !__ltu64($l57, $l71);
if ($t175) { break 1; }
do {
do {
$t176 = __loadI32($l58);
$l54 = ($l59) ? $l58 : $t176;
$l4 = ($l54 + $l47) & 0xFFFFFFFF;
$t177 = __loadI328U($l4);
$l59 = $t177;
$t178 = ($l59 > 32);
if ($t178) { break 1; }
$t179 = (((__shru64(4294981120, $l59)) & 0xFFFFFFFF)) & 1;
if ($t179) { break 2; }
} while (false);
$l70 = (__ltu64($l57, $l68)) ? $l68 : $l57;
$l47 = $l4;
$l44 = $l57;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t180 = !__ltu64($l44, $l68);
if ($t180) { break 1; }
$t181 = !__ltu64($l44, $l71);
if ($t181) { break 2; }
$t182 = __loadI648U($l47);
$l72 = $t182;
$t183 = __ltu64(32, $l72);
if ($t183) { break 3; }
$t184 = (((((__shru64(4294981120, $l72)) & 0xFFFFFFFF)) & 1) === 0);
if ($t184) { break 3; }
$l70 = $l44;
} while (false);
$t185 = __ltu64($l70, $l57);
if ($t185) { break 4; }
$t186 = __ltu64($l71, $l70);
if ($t186) { break 4; }
$t187 = (__s32((__s8_32($l59 & 255))) <= __s32(4294967231));
if ($t187) { break 5; }
do {
$t188 = ($l70 === $l71);
if ($t188) { break 1; }
$t189 = __loadI328S((($l54 + (($l70 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t190 = (__s32($t189) <= __s32(4294967231));
if ($t190) { break 7; }
} while (false);
__storeI64($l42 + 360, -5764607523034234880);
__storeI32($l42 + 348, 0);
__storeI32($l42 + 344, $l4);
__storeI64($l42 + 352, __sub64($l70, $l57));
$t191 = F492::run($l69, ($l42 + 344) & 0xFFFFFFFF);
$l57 = $t191;
$t192 = (($l57 & 255) !== 1);
if ($t192) { continue 11; }
$l57 = __shru64($l57, 32);
$t193 = __loadI64($l2 + 416);
$t194 = __ltu64($l57, $t193);
if ($t194) { break 7; }
F41::run(505682281, 533);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 506);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l47 = ($l47 + 1) & 0xFFFFFFFF;
$l44 = __add64($l44, 1);
continue 1;
}
} while (false);
F41::run(505682281, 520);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(505682281, 520);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(505682281, 520);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t195 = __loadI32($l2 + 408);
$l47 = ($t195 + (__mul32((($l57 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t196 = __loadI32($l47);
$t197 = __loadI64((($l47 + 8) & 0xFFFFFFFF));
$l57 = $t197;
F1898::run((($l57 === 0)) ? 437376 : $t196, $l57, $l0, $l1, $l2, $l3, $l6, $l7, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, ($l42 + 33103) & 0xFFFFFFFF);
continue 4;
} while (false);
$l47 = ($l47 + 1) & 0xFFFFFFFF;
$l57 = __add64($l57, 1);
continue 2;
} while (false);
break;
}
break;
}
F41::run(505682281, 475);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 430);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(505682281, 418);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(505682281, 418);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 418);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l57 = $l51;
do {
do {
do {
do {
do {
$t198 = $l53 & 1;
if ($t198) { break 1; }
$t199 = __loadI64($l1 + 152);
$t200 = !__ltu64($l57, $t199);
if ($t200) { break 3; }
$t201 = __loadI32($l1 + 144);
$t202 = __loadI32((($t201 + (($l51 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l47 = $t202;
$t203 = ($l47 === 4294967295);
if ($t203) { break 3; }
$t204 = __loadI64($l2 + 416);
$t205 = __ltu64($l47, $t204);
if ($t205) { break 2; }
F41::run(505682281, 582);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t206 = __loadI64($l0 + 224);
$t207 = __ltu64($l57, $t206);
if ($t207) { break 1; }
F41::run(505682281, 605);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t208 = __loadI32($l0 + 216);
F60::run(($l42 + 272) & 0xFFFFFFFF, ($t208 + (__mul32($l51, 24))) & 0xFFFFFFFF);
$t209 = __loadI64($l42 + 288);
$l44 = $t209;
__storeI64($l42 + 33088, $l44);
$t210 = __loadI64($l42 + 280);
__storeI64($l42 + 33080, $t210);
$t211 = __loadI64($l42 + 272);
__storeI64($l42 + 33072, $t211);
$t212 = F492::run(($l2 + 256) & 0xFFFFFFFF, ($l42 + 33072) & 0xFFFFFFFF);
$l57 = $t212;
do {
$t213 = ($l44 < 1);
if ($t213) { break 1; }
F61::run(($l42 + 33072) & 0xFFFFFFFF);
} while (false);
$t214 = (($l57 & 255) !== 1);
if ($t214) { break 2; }
$l57 = __shru64($l57, 32);
$t215 = __loadI64($l2 + 416);
$t216 = !__ltu64($l57, $t215);
if ($t216) { break 3; }
$l47 = ($l57 & 0xFFFFFFFF);
} while (false);
$t217 = __loadI32($l2 + 408);
$l47 = ($t217 + (__mul32($l47, 24))) & 0xFFFFFFFF;
$t218 = __loadI32($l47);
$t219 = __loadI64((($l47 + 8) & 0xFFFFFFFF));
$l57 = $t219;
F1898::run((($l57 === 0)) ? 437376 : $t218, $l57, $l0, $l1, $l2, $l3, $l6, $l7, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, ($l42 + 33103) & 0xFFFFFFFF);
} while (false);
do {
$t220 = __loadI64((($l2 + 440) & 0xFFFFFFFF));
$l57 = $t220;
$t221 = ($l57 === 0);
if ($t221) { break 1; }
$t222 = __loadI32($l2 + 432);
F1898::run($t222, $l57, $l0, $l1, $l2, $l3, $l6, $l7, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, ($l42 + 33103) & 0xFFFFFFFF);
} while (false);
$t223 = __loadI32($l1 + 224);
F1271::run(($l42 + 33048) & 0xFFFFFFFF, $l0, $l3, $t223);
do {
$t224 = __loadI64($l42 + 33064);
$l70 = $t224;
$t225 = __loadI328U($l42 + 33048);
$l69 = $t225;
$l72 = ($l69) ? $l70 : 0;
$t226 = __loadI64($l42 + 33056);
$l73 = $t226;
$l71 = ($l69) ? $l73 : 0;
$t227 = __ltu64($l72, $l71);
if ($t227) { break 1; }
$t228 = __loadI64($l0 + 208);
$l57 = $t228;
$t229 = __loadI64($l0 + 200);
$l47 = (int)(($l57 < -6917529027641081856));
$l74 = ($l47) ? ((__shru64($l57, 56)) & 31) : $t229;
$t230 = !__ltu64($l74, $l72);
if ($t230) { break 3; }
} while (false);
F41::run(505682281, 677);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 619);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t231 = __loadI32($l0 + 192);
$l6 = ($l47) ? (($l0 + 192) & 0xFFFFFFFF) : $t231;
do {
do {
do {
do {
do {
$t232 = ($l71 === $l74);
if ($t232) { break 1; }
$t233 = __loadI328S((($l6 + (($l71 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t234 = (__s32($t233) <= __s32(4294967231));
if ($t234) { break 2; }
} while (false);
do {
do {
$t235 = ($l72 === $l74);
if ($t235) { break 1; }
$t236 = __loadI328S((($l6 + (($l72 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t237 = (__s32($t236) <= __s32(4294967231));
if ($t237) { break 2; }
} while (false);
do {
$t238 = __loadI328U($l42 + 33103);
$l75 = $t238;
$t239 = $l75;
if ($t239) { break 1; }
$t240 = __loadI32($l2 + 384);
$l47 = $t240;
$t241 = __loadI64((($l2 + 392) & 0xFFFFFFFF));
$l57 = $t241;
F1899::run($l47, $l57, $l27);
F1899::run($l47, $l57, $l28);
} while (false);
$t242 = __loadI32($l50);
$l4 = $t242;
$t243 = __loadI3216U($l50 + 24);
$l76 = $t243;
$t244 = __loadI32($l50 + 16);
$l58 = $t244;
$t245 = ($l58 === 0);
if ($t245) { break 3; }
$t246 = __loadI32($l50 + 12);
$l59 = $t246;
$l47 = __mul32($l59, 12);
$l57 = $l58;
$l44 = $l59;
$t247 = __loadI328U($l50 + 27);
$l59 = $t247 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t248 = ($l57 === 0);
if ($t248) { break 4; }
$t249 = __loadI64($l0 + 176);
$t250 = !__ltu64($l44, $t249);
if ($t250) { break 4; }
$t251 = __loadI32($l0 + 168);
$t252 = __loadI32((($t251 + $l47) & 0xFFFFFFFF));
$l58 = $t252;
$l68 = $l58;
do {
do {
$t253 = ($l59 === 0);
if ($t253) { break 1; }
$t254 = __loadI64($l0 + 224);
$t255 = !__ltu64($l68, $t254);
if ($t255) { break 2; }
$t256 = __loadI32($l0 + 216);
F60::run(($l42 + 248) & 0xFFFFFFFF, ($t256 + (__mul32($l58, 24))) & 0xFFFFFFFF);
__storeI64($l42 + 33432, 0);
__storeI64($l42 + 33424, 489);
__storeI32($l42 + 33420, 0);
__storeI32($l42 + 33416, 291036);
$t257 = __loadI64($l42 + 264);
$l68 = $t257;
__storeI64($l42 + 472, $l68);
$t258 = __loadI64($l42 + 256);
$l77 = $t258;
__storeI64($l42 + 464, $l77);
$t259 = __loadI32($l42 + 252);
__storeI32($l42 + 460, $t259);
$t260 = __loadI32($l42 + 248);
$l58 = $t260;
__storeI32($l42 + 456, $l58);
do {
$t261 = F1018::run(($l42 + 33416) & 0xFFFFFFFF, ($l42 + 456) & 0xFFFFFFFF);
$t262 = (($t261 & 1) === 0);
if ($t262) { break 1; }
$l78 = 1;
$t263 = ($l68 < 1);
if ($t263) { break 9; }
F61::run(($l42 + 456) & 0xFFFFFFFF);
break 9;
} while (false);
__storeI64($l42 + 33408, 0);
__storeI64($l42 + 33400, 3);
__storeI32($l42 + 33396, 0);
__storeI32($l42 + 33392, 269322);
do {
do {
do {
do {
$t264 = F545::run($l0, $l3, ($l42 + 33392) & 0xFFFFFFFF);
$t265 = (($t264 & 1) === 0);
if ($t265) { break 1; }
$l54 = 0;
$l50 = (int)(($l68 < -6917529027641081856));
$l77 = __add64((($l50) ? ((__shru64($l68, 56)) & 31) : $l77), -5);
$t266 = __ltu64(1, $l77);
if ($t266) { break 4; }
$l58 = ($l50) ? (($l42 + 456) & 0xFFFFFFFF) : $l58;
$t267 = ($l77 & 0xFFFFFFFF);
if ($t267 === 0) { break 2; } elseif ($t267 === 1) { break 3; } else { break 2; }
} while (false);
$t268 = ($l68 < 1);
if ($t268) { break 5; }
F61::run(($l42 + 456) & 0xFFFFFFFF);
break 5;
} while (false);
$t269 = F20::run($l58, 269094, 5);
$t270 = $t269;
if ($t270) { break 2; }
$l78 = 1;
$t271 = ($l68 < 1);
if ($t271) { break 10; }
F61::run(($l42 + 456) & 0xFFFFFFFF);
break 10;
} while (false);
$t272 = F20::run($l58, 264658, 6);
$l54 = (int)(($t272 === 0));
} while (false);
do {
$t273 = ($l68 < 1);
if ($t273) { break 1; }
F61::run(($l42 + 456) & 0xFFFFFFFF);
} while (false);
$t274 = ($l54 === 0);
if ($t274) { break 2; }
break 7;
} while (false);
$t275 = __loadI64($l1 + 128);
$t276 = !__ltu64($l68, $t275);
if ($t276) { break 1; }
$t277 = __loadI32($l1 + 120);
$t278 = __loadI328U((($t277 + $l58) & 0xFFFFFFFF));
$t279 = $t278;
if ($t279) { break 6; }
} while (false);
$l57 = __add64($l57, -1);
$l47 = ($l47 + 12) & 0xFFFFFFFF;
$l44 = __add64($l44, 1);
continue 1;
}
} while (false);
F46::run(505682281, 677);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(505682281, 677);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t280 = __loadI3216U($l1 + 230);
$t281 = ($l76 === $t280);
if ($t281) { break 1; }
$l78 = 1;
$t282 = F1900::run($l0, $l3);
$t283 = $t282 & 1;
if ($t283) { break 2; }
do {
do {
do {
do {
do {
do {
$t284 = __loadI328U($l1 + 236);
$t285 = ($t284 !== 1);
if ($t285) { break 1; }
$t286 = __loadI64($l0 + 224);
$l68 = $t286;
$t287 = !__ltu64($l76, $l68);
if ($t287) { break 2; }
$t288 = __loadI32($l0 + 216);
$l79 = $t288;
$l47 = ($l79 + (__mul32($l76, 24))) & 0xFFFFFFFF;
$t289 = __loadI32($l47);
$t290 = __loadI64($l47 + 16);
$l57 = $t290;
$l58 = (int)(($l57 < -6917529027641081856));
$l59 = ($l58) ? $l47 : $t289;
do {
$t291 = __loadI64($l47 + 8);
$l57 = ($l58) ? ((__shru64($l57, 56)) & 31) : $t291;
$t292 = ($l57 === 0);
if ($t292) { break 1; }
$t293 = __loadI328S($l59);
$t294 = (__s32($t293) <= __s32(4294967231));
if ($t294) { break 4; }
} while (false);
do {
$t295 = __loadI3216U($l1 + 232);
$l80 = (int)(($l76 === $t295));
$t296 = $l80;
if ($t296) { break 1; }
$t297 = __loadI3216U($l1 + 234);
$t298 = ($l76 === $t297);
if ($t298) { break 1; }
$l57 = __add64($l57, -2);
$t299 = __ltu64(3, $l57);
if ($t299) { break 2; }
do {
do {
$t300 = ($l57 & 0xFFFFFFFF);
if ($t300 === 0) { break 1; } elseif ($t300 === 1) { break 4; } elseif ($t300 === 2) { break 4; } elseif ($t300 === 3) { break 2; } else { break 1; }
} while (false);
$t301 = __loadI6416U($l59);
$t302 = ($t301 === 29300);
if ($t302) { break 2; }
break 3;
} while (false);
$t303 = __loadI6432U((($l59 + 1) & 0xFFFFFFFF));
$t304 = __loadI6432U($l59);
$l57 = ($t303 << (32 & 63)) | $t304;
$t305 = ($l57 === 7233173975518767220);
if ($t305) { break 1; }
$t306 = ($l57 === 8747238844642845300);
if ($t306) { break 1; }
$t307 = ($l57 !== 8390047116561442420);
if ($t307) { break 2; }
} while (false);
$l59 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l58 = $l4;
$t308 = ($l58 === 4294967295);
if ($t308) { break 2; }
$t309 = ($l59 > 3);
if ($t309) { break 2; }
$t310 = !__ltu64($l58, $l45);
if ($t310) { break 5; }
$l47 = ($l49 + (__mul32($l58, 28))) & 0xFFFFFFFF;
$t311 = __loadI328U($l47 + 26);
$t312 = ($t311 !== 1);
if ($t312) { break 2; }
$t313 = __loadI3216U($l47 + 24);
$l54 = $t313;
$t314 = !__ltu64($l54, $l68);
if ($t314) { break 6; }
$t315 = __loadI32($l47 + 16);
$l81 = $t315;
$t316 = __loadI32($l47);
$l4 = $t316;
$l47 = ($l79 + (__mul32($l54, 24))) & 0xFFFFFFFF;
$t317 = __loadI32($l47);
$t318 = __loadI64($l47 + 16);
$l57 = $t318;
$l50 = (int)(($l57 < -6917529027641081856));
$l54 = ($l50) ? $l47 : $t317;
do {
$t319 = __loadI64($l47 + 8);
$l57 = ($l50) ? ((__shru64($l57, 56)) & 31) : $t319;
$t320 = ($l57 === 0);
if ($t320) { break 1; }
$t321 = __loadI328S($l54);
$t322 = (__s32($t321) <= __s32(4294967231));
if ($t322) { break 8; }
} while (false);
do {
do {
do {
do {
do {
$t323 = $l80;
if ($t323) { break 1; }
$t324 = __loadI3216U($l1 + 234);
$t325 = ($l76 !== $t324);
if ($t325) { break 2; }
} while (false);
$l44 = __add64($l57, -2);
$t326 = __ltu64(3, $l44);
if ($t326) { break 3; }
do {
do {
do {
$t327 = ($l44 & 0xFFFFFFFF);
if ($t327 === 0) { break 1; } elseif ($t327 === 1) { break 6; } elseif ($t327 === 2) { break 6; } elseif ($t327 === 3) { break 2; } else { break 1; }
} while (false);
$t328 = __loadI6416U($l54);
$t329 = ($t328 === 29300);
if ($t329) { break 2; }
break 5;
} while (false);
$t330 = __loadI6432U((($l54 + 1) & 0xFFFFFFFF));
$t331 = __loadI6432U($l54);
$l44 = ($t330 << (32 & 63)) | $t331;
$t332 = ($l44 === 7233173975518767220);
if ($t332) { break 1; }
$t333 = ($l44 === 8747238844642845300);
if ($t333) { break 1; }
$t334 = ($l44 !== 8390047116561442420);
if ($t334) { break 3; }
} while (false);
$t335 = ($l81 === 0);
if ($t335) { break 1; }
__storeI64($l42 + 33384, 0);
__storeI64($l42 + 33376, 6);
__storeI32($l42 + 33372, 0);
__storeI32($l42 + 33368, 267499);
$l78 = 1;
$t336 = F1385::run($l0, $l58, ($l42 + 33368) & 0xFFFFFFFF);
$t337 = $t336 & 1;
if ($t337) { break 13; }
} while (false);
$t338 = ($l57 !== 5);
if ($t338) { break 2; }
} while (false);
$t339 = F20::run($l54, 271143, 5);
$t340 = ($t339 === 0);
if ($t340) { break 2; }
} while (false);
$l59 = ($l59 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t341 = ($l81 === 0);
if ($t341) { break 1; }
__storeI64($l42 + 33360, 0);
__storeI64($l42 + 33352, 11);
__storeI32($l42 + 33348, 0);
__storeI32($l42 + 33344, 269464);
$l78 = 1;
$t342 = F1385::run($l0, $l58, ($l42 + 33344) & 0xFFFFFFFF);
$t343 = $t342 & 1;
if ($t343) { break 8; }
__storeI64($l42 + 33336, 0);
__storeI64($l42 + 33328, 6);
__storeI32($l42 + 33324, 0);
__storeI32($l42 + 33320, 266528);
$l78 = 1;
$t344 = F1385::run($l0, $l58, ($l42 + 33320) & 0xFFFFFFFF);
$t345 = $t344 & 1;
if ($t345) { break 8; }
__storeI64($l42 + 33312, 0);
__storeI64($l42 + 33304, 5);
__storeI32($l42 + 33300, 0);
__storeI32($l42 + 33296, 265819);
$l78 = 1;
$t346 = F1385::run($l0, $l58, ($l42 + 33296) & 0xFFFFFFFF);
$t347 = $t346 & 1;
if ($t347) { break 8; }
} while (false);
$l78 = 0;
break 7;
} while (false);
F41::run(414118551, 121);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(414118551, 121);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(414118551, 176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(414118551, 191);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(414118551, 191);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l78 = 1;
} while (false);
$l77 = __sub64($l72, $l71);
$l49 = ($l6 + (($l71 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l76 = 0;
$l50 = 0;
do {
$t348 = ($l7 !== 0);
if ($t348) { break 1; }
__storeI64($l42 + 3408, 0);
__storeI64($l42 + 3400, 2);
$l76 = 0;
__storeI32($l42 + 3396, 0);
__storeI32($l42 + 3392, 301596);
__storeI64($l42 + 336, -5764607523034234880);
__storeI64($l42 + 328, $l77);
__storeI32($l42 + 324, 0);
__storeI32($l42 + 320, $l49);
do {
$t349 = F210::run(($l42 + 320) & 0xFFFFFFFF, ($l42 + 3392) & 0xFFFFFFFF);
$t350 = ($l78 | $t349) & 1;
if ($t350) { break 1; }
$t351 = __loadI64($l27 + 8);
$t352 = ($t351 !== 0);
if ($t352) { break 1; }
$t353 = __loadI64($l28 + 8);
$t354 = ($t353 !== 0);
if ($t354) { break 1; }
$t355 = __loadI64($l29 + 8);
$t356 = ($t355 !== 0);
if ($t356) { break 1; }
$l50 = 0;
$t357 = __loadI64($l30 + 8);
$t358 = ($t357 !== 0);
if ($t358) { break 2; }
$l76 = 0;
$l50 = 0;
$t359 = __loadI64($l31 + 8);
$t360 = (($l75 | ($l53 & 1)) | ((int)(($t359 !== 0)))) | $l52;
if ($t360) { break 2; }
$t361 = __loadI64($l26 + 8);
$l68 = $t361;
$l57 = (__mul64(((__mul64(($l60 ^ -3750763034362895579), 1099511628211)) ^ $l5), 1099511628211)) ^ $l68;
$l44 = $l68;
$t362 = __loadI32($l26);
$l81 = (($l68 === 0)) ? 437376 : $t362;
$l47 = $l81;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l57 = __mul64($l57, 1099511628211);
do {
$t363 = ($l44 !== 0);
if ($t363) { break 1; }
$l44 = $l72;
$l47 = $l49;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t364 = ($l71 === $l44);
if ($t364) { break 2; }
$l44 = __add64($l44, -1);
$t365 = __loadI648U($l47);
$l57 = __mul64(($l57 ^ $t365), 1099511628211);
$l47 = ($l47 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l76 = (((__shru64($l57, 32)) ^ $l57) & 0xFFFFFFFF);
F582::run(($l42 + 232) & 0xFFFFFFFF, $l22, $l76);
$t366 = __loadI64($l42 + 232);
$l57 = $t366;
$l47 = ((($l57 & 255) === 0)) ? 4294967295 : (((__shru64($l57, 32)) & 0xFFFFFFFF));
$l44 = __add64($l68, 1);
$l79 = ($l77 & 0xFFFFFFFF);
$t367 = __loadI32($l23 + 8);
$l54 = $t367;
$t368 = __loadI32($l23);
$l50 = $t368;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t369 = ($l47 !== 4294967295);
if ($t369) { break 1; }
$l50 = 1;
break 6;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t370 = ($l47 >= $l54);
if ($t370) { break 1; }
$l1 = ($l50 + (($l47 << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t371 = __loadI32($l1 + 48);
$t372 = ($t371 !== $l60);
if ($t372) { break 8; }
$t373 = __loadI32($l1 + 52);
$t374 = ($t373 !== $l5);
if ($t374) { break 8; }
$t375 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l57 = $t375;
$t376 = ($l57 !== $l68);
if ($t376) { break 8; }
$t377 = __loadI32($l1);
$l47 = (($l57 === 0)) ? 437376 : $t377;
$l57 = $l44;
$l58 = $l81;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l57 = __add64($l57, -1);
$t378 = ($l57 === 0);
if ($t378) { break 2; }
$t379 = __loadI32($l58);
$l59 = $t379;
$t380 = __loadI32($l47);
$l4 = $t380;
$l47 = ($l47 + 4) & 0xFFFFFFFF;
$l58 = ($l58 + 4) & 0xFFFFFFFF;
$t381 = ($l4 === $l59);
if ($t381) { continue 1; }
break 10;
}
} while (false);
$t382 = __loadI64($l1 + 40);
$l57 = $t382;
$t383 = __loadI64($l1 + 32);
$l47 = (int)(($l57 < -6917529027641081856));
$t384 = ((($l47) ? ((__shru64($l57, 56)) & 31) : $t383) !== $l77);
if ($t384) { break 8; }
do {
$t385 = ($l72 === $l71);
if ($t385) { break 1; }
$t386 = __loadI32($l1 + 24);
$t387 = F20::run(($l47) ? (($l1 + 24) & 0xFFFFFFFF) : $t386, $l49, $l79);
$t388 = $t387;
if ($t388) { break 9; }
} while (false);
$t389 = !__ltu64($l46, $l43);
if ($t389) { break 2; }
$t390 = __loadI32($l1 + 56);
$l2 = $t390;
do {
$t391 = __loadI64($l13 + 16);
$t392 = ($t391 !== 0);
if ($t392) { break 1; }
__storeI64($l42 + 33248, 0);
__storeI64($l42 + 33264, 0);
__storeI64($l42 + 33256, $l43);
__storeI32($l42 + 33248, $l48);
F169::run(($l42 + 33248) & 0xFFFFFFFF, $l43, $l43, 1011364563);
$t393 = __loadI32($l42 + 33248);
$l48 = $t393;
__storeI32($l13, $l48);
$t394 = __loadI64($l42 + 33256);
__storeI64($l13 + 8, $t394);
$t395 = __loadI64($l42 + 33264);
__storeI64($l13 + 16, $t395);
} while (false);
__storeI32((($l48 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
$l59 = 0;
$t396 = ($l67 === 0);
if ($t396) { break 14; }
$t397 = __ltu64($l63, $l64);
if ($t397) { break 3; }
$t398 = __ltu64($l74, $l63);
if ($t398) { break 3; }
do {
$t399 = ($l64 === $l74);
if ($t399) { break 1; }
$t400 = __loadI328S((($l6 + (($l64 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t401 = (__s32($t400) <= __s32(4294967231));
if ($t401) { break 5; }
} while (false);
do {
$t402 = ($l63 === $l74);
if ($t402) { break 1; }
$t403 = __loadI328S((($l6 + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t404 = (__s32($t403) <= __s32(4294967231));
if ($t404) { break 6; }
} while (false);
F1901::run(($l42 + 208) & 0xFFFFFFFF, ($l6 + (($l64 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l63, $l64));
$t405 = __loadI64($l24 + 8);
$l71 = $t405;
$t406 = !__ltu64($l66, $l71);
if ($t406) { break 6; }
$t407 = __loadI32($l1 + 56);
$l47 = $t407;
$t408 = __loadI64($l42 + 224);
$l57 = $t408;
$t409 = __loadI64($l42 + 216);
$l44 = $t409;
$t410 = __loadI32($l42 + 212);
$l58 = $t410;
$t411 = __loadI32($l42 + 208);
$l0 = $t411;
do {
$t412 = __loadI32($l24);
$l34 = $t412;
$l4 = ($l66 & 0xFFFFFFFF);
$t413 = __loadI32((($l34 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t413;
$t414 = ($l2 !== 4294967295);
if ($t414) { break 1; }
$t415 = __loadI32($l25);
$l2 = $t415;
$t416 = __loadI64($l25 + 8);
$l68 = $t416;
$l1 = ($l68 & 0xFFFFFFFF);
do {
$t417 = __loadI64($l25 + 16);
$l72 = $t417;
$t418 = __ltu64($l68, $l72);
if ($t418) { break 1; }
F68::run(($l42 + 192) & 0xFFFFFFFF, $l2, $l68, $l72, 48, 1011364563);
$t419 = __loadI32($l42 + 192);
$l2 = $t419;
$t420 = __loadI64($l42 + 200);
$l72 = $t420;
__storeI64($l25, 0);
__storeI64($l25 + 16, $l72);
__storeI32($l25, $l2);
} while (false);
__storeI64($l25 + 8, __add64($l68, 1));
$l2 = ($l2 + (__mul32($l1, 48))) & 0xFFFFFFFF;
__storeI328($l2 + 44, $l61);
__storeI3216($l2 + 42, $l65);
__storeI3216($l2 + 40, $l51);
__storeI32($l2 + 36, $l47);
__storeI32($l2 + 32, $l5);
__storeI32($l2 + 28, $l62);
__storeI32($l2 + 24, $l60);
__storeI64($l2 + 16, $l57);
__storeI64($l2 + 8, $l44);
__storeI32($l2 + 4, $l58);
__storeI32($l2, $l0);
do {
$t421 = __loadI64($l24 + 16);
$t422 = ($t421 !== 0);
if ($t422) { break 1; }
__storeI64($l42 + 33224, 0);
__storeI64($l42 + 33240, 0);
__storeI64($l42 + 33232, $l71);
__storeI32($l42 + 33224, $l34);
F169::run(($l42 + 33224) & 0xFFFFFFFF, $l71, $l71, 1011364563);
$t423 = __loadI32($l42 + 33224);
$l34 = $t423;
__storeI32($l24, $l34);
$t424 = __loadI64($l42 + 33232);
__storeI64($l24 + 8, $t424);
$t425 = __loadI64($l42 + 33240);
__storeI64($l24 + 16, $t425);
} while (false);
__storeI32((($l34 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l1);
break 15;
} while (false);
$t426 = __loadI64($l25 + 8);
$l68 = $t426;
$t427 = !__ltu64($l2, $l68);
if ($t427) { break 7; }
$t428 = __loadI32($l25);
$l34 = $t428;
do {
$t429 = __loadI64($l25 + 16);
$t430 = ($t429 !== 0);
if ($t430) { break 1; }
__storeI64($l42 + 33200, 0);
__storeI64($l42 + 33216, 0);
__storeI64($l42 + 33208, $l68);
__storeI32($l42 + 33200, $l34);
F1902::run(($l42 + 33200) & 0xFFFFFFFF, $l68, $l68);
$t431 = __loadI32($l42 + 33200);
$l34 = $t431;
__storeI32($l25, $l34);
$t432 = __loadI64($l42 + 33208);
__storeI64($l25 + 8, $t432);
$t433 = __loadI64($l42 + 33216);
__storeI64($l25 + 16, $t433);
} while (false);
$l2 = ($l34 + (__mul32($l2, 48))) & 0xFFFFFFFF;
F61::run($l2);
__storeI328($l2 + 44, $l61);
__storeI3216($l2 + 42, $l65);
__storeI3216($l2 + 40, $l51);
__storeI32($l2 + 36, $l47);
__storeI32($l2 + 32, $l5);
__storeI32($l2 + 28, $l62);
__storeI32($l2 + 24, $l60);
__storeI64($l2 + 16, $l57);
__storeI64($l2 + 8, $l44);
__storeI32($l2 + 4, $l58);
__storeI32($l2, $l0);
break 14;
} while (false);
F41::run(505682281, 777);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 803);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 814);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(505682281, 814);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(505682281, 814);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 835);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 842);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t434 = __loadI32($l1 + 60);
$l47 = $t434;
continue 1;
}
} while (false);
$l44 = __add64($l44, -1);
$t435 = __loadI6432U($l47);
$l57 = $l57 ^ $t435;
$l47 = ($l47 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l50 = 0;
} while (false);
F1903::run($l34);
F1903::run($l35);
F1903::run($l36);
F1903::run($l37);
F1903::run($l38);
F1903::run($l39);
F1903::run($l40);
F1903::run($l41);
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
do {
do {
do {
do {
do {
do {
do {
$t436 = __loadI64($l12 + 264);
$t437 = !__ltu64($l60, $t436);
if ($t437) { break 1; }
$t438 = __loadI32($l12 + 256);
__copy($__bloodpdfEngineM, ($l42 + 30112) & 0xFFFFFFFF, ($t438 + (__mul32($l60, 2936))) & 0xFFFFFFFF, 2936);
F167::run(($l42 + 30112) & 0xFFFFFFFF);
F1063::run(($l42 + 27176) & 0xFFFFFFFF, ($l42 + 30112) & 0xFFFFFFFF);
do {
$t439 = ($l78 === 0);
if ($t439) { break 1; }
F1904::run($l0, $l3, ($l42 + 27176) & 0xFFFFFFFF, $l34);
} while (false);
$t440 = __loadI32($l26);
$l47 = $t440;
$t441 = __loadI64($l26 + 8);
$l57 = $t441;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t442 = ($l57 === 0);
if ($t442) { break 2; }
$t443 = __loadI64($l2 + 392);
$t444 = __loadI32($l47);
$l58 = $t444;
$t445 = !__ltu64($l58, $t443);
if ($t445) { break 4; }
$t446 = __loadI32($l2 + 384);
F1375::run($l34, ($t446 + (__mul32($l58, 144))) & 0xFFFFFFFF);
$l57 = __add64($l57, -1);
$l47 = ($l47 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t447 = __loadI32($l27);
$l47 = $t447;
$t448 = __loadI64($l27 + 8);
$l57 = $t448;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t449 = ($l57 === 0);
if ($t449) { break 2; }
$t450 = __loadI64($l2 + 392);
$t451 = __loadI32($l47);
$l58 = $t451;
$t452 = !__ltu64($l58, $t450);
if ($t452) { break 5; }
$t453 = __loadI32($l2 + 384);
F1375::run($l35, ($t453 + (__mul32($l58, 144))) & 0xFFFFFFFF);
$l57 = __add64($l57, -1);
$l47 = ($l47 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t454 = __loadI32($l28);
$l47 = $t454;
$t455 = __loadI64($l28 + 8);
$l57 = $t455;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t456 = ($l57 === 0);
if ($t456) { break 2; }
$t457 = __loadI64($l2 + 392);
$t458 = __loadI32($l47);
$l58 = $t458;
$t459 = !__ltu64($l58, $t457);
if ($t459) { break 6; }
$t460 = __loadI32($l2 + 384);
F1375::run($l36, ($t460 + (__mul32($l58, 144))) & 0xFFFFFFFF);
$l57 = __add64($l57, -1);
$l47 = ($l47 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t461 = __loadI32($l29);
$l47 = $t461;
$t462 = __loadI64($l29 + 8);
$l57 = $t462;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t463 = ($l57 === 0);
if ($t463) { break 2; }
$t464 = __loadI64($l2 + 392);
$t465 = __loadI32($l47);
$l58 = $t465;
$t466 = !__ltu64($l58, $t464);
if ($t466) { break 7; }
$t467 = __loadI32($l2 + 384);
F1375::run($l37, ($t467 + (__mul32($l58, 144))) & 0xFFFFFFFF);
$l57 = __add64($l57, -1);
$l47 = ($l47 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t468 = __loadI32($l30);
$l47 = $t468;
$t469 = __loadI64($l30 + 8);
$l57 = $t469;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t470 = ($l57 === 0);
if ($t470) { break 2; }
$t471 = __loadI64($l2 + 392);
$t472 = __loadI32($l47);
$l58 = $t472;
$t473 = !__ltu64($l58, $t471);
if ($t473) { break 8; }
$t474 = __loadI32($l2 + 384);
F1375::run($l38, ($t474 + (__mul32($l58, 144))) & 0xFFFFFFFF);
$l57 = __add64($l57, -1);
$l47 = ($l47 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t475 = __loadI32($l31);
$l47 = $t475;
$t476 = __loadI64($l31 + 8);
$l57 = $t476;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t477 = ($l57 === 0);
if ($t477) { break 2; }
$t478 = __loadI64($l2 + 392);
$t479 = __loadI32($l47);
$l58 = $t479;
$t480 = !__ltu64($l58, $t478);
if ($t480) { break 9; }
$t481 = __loadI32($l2 + 384);
F1375::run($l39, ($t481 + (__mul32($l58, 144))) & 0xFFFFFFFF);
$l57 = __add64($l57, -1);
$l47 = ($l47 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t482 = ($l69 !== 1);
if ($t482) { break 1; }
$t483 = !__ltu64($l73, $l70);
if ($t483) { break 1; }
$t484 = __ltu64($l74, $l70);
if ($t484) { break 9; }
$l47 = ($l6 + (($l73 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t485 = __loadI328S($l47);
$t486 = (__s32($t485) <= __s32(4294967231));
if ($t486) { break 10; }
do {
$t487 = ($l70 === $l74);
if ($t487) { break 1; }
$t488 = __loadI328S((($l6 + (($l70 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t489 = (__s32($t488) <= __s32(4294967231));
if ($t489) { break 12; }
} while (false);
__storeI64($l42 + 312, -5764607523034234880);
__storeI32($l42 + 300, 0);
__storeI32($l42 + 296, $l47);
__storeI64($l42 + 304, __sub64($l70, $l73));
F698::run(($l42 + 27152) & 0xFFFFFFFF, ($l42 + 296) & 0xFFFFFFFF);
$t490 = __loadI64($l34 + 8);
$l73 = $t490;
$l59 = __mul32((($l73 & 0xFFFFFFFF)), 80);
$l58 = ((($l42 + 27096) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$t491 = __loadI64($l34 + 16);
$l70 = $t491;
$t492 = __loadI64($l42 + 27160);
$l7 = $t492;
$t493 = __loadI32($l42 + 27152);
$l27 = $t493;
$l4 = $l27;
$l1 = 0;
$l57 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t494 = ($l7 === $l57);
if ($t494) { break 2; }
__copy($__bloodpdfEngineM, ($l42 + 27096) & 0xFFFFFFFF, $l4, 56);
F1614::run(($l42 + 27096) & 0xFFFFFFFF);
$t495 = __loadI328U($l42 + 27144);
$l54 = ($t495) ? 5 : 3;
$t496 = __loadI32($l34);
$l47 = $t496;
do {
$l44 = __add64($l73, $l57);
$t497 = __ltu64($l44, $l70);
if ($t497) { break 1; }
F68::run(($l42 + 176) & 0xFFFFFFFF, $l47, $l44, $l70, 80, 1011364563);
$t498 = __loadI32($l42 + 176);
$l47 = $t498;
$t499 = __loadI64($l42 + 184);
$l70 = $t499;
__storeI64($l34, 0);
__storeI64($l34 + 16, $l70);
__storeI32($l34, $l47);
} while (false);
$l47 = ($l47 + $l59) & 0xFFFFFFFF;
$t500 = __loadI64($l42 + 27112);
__storeI64($l47 + 16, $t500);
$t501 = __loadI64($l42 + 27104);
__storeI64($l47 + 8, $t501);
$t502 = __loadI64($l42 + 27096);
__storeI64($l47, $t502);
$t503 = __loadI64($l58);
$l68 = $t503;
__storeI64($l58, 0);
$t504 = __loadI64($l58 + 8);
$l71 = $t504;
__storeI64($l58 + 8, 0);
$t505 = __loadI64($l58 + 16);
$l72 = $t505;
__storeI64($l58 + 16, 0);
__storeI64((($l47 + 24) & 0xFFFFFFFF), $l68);
__storeI64((($l47 + 32) & 0xFFFFFFFF), $l71);
__storeI64((($l47 + 40) & 0xFFFFFFFF), $l72);
__storeI64($l42 + 27096, 0);
__storeI64($l42 + 27104, 0);
__storeI64($l42 + 27112, 0);
__storeI328((($l47 + 72) & 0xFFFFFFFF), $l54);
__storeI32((($l47 + 64) & 0xFFFFFFFF), 0);
__storeI64((($l47 + 56) & 0xFFFFFFFF), 0);
__storeI64((($l47 + 48) & 0xFFFFFFFF), 0);
__storeI32((($l47 + 68) & 0xFFFFFFFF), $l1);
__storeI64($l34 + 8, __add64($l44, 1));
$l57 = __add64($l57, 1);
$l4 = ($l4 + 56) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l59 = ($l59 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t506 = __loadI64($l42 + 27168);
F431::run($l27, $l7, $t506);
} while (false);
__copy($__bloodpdfEngineM, ($l42 + 24160) & 0xFFFFFFFF, ($l42 + 27176) & 0xFFFFFFFF, 2936);
__storeI64($l42 + 24152, 0);
__storeI64($l42 + 24144, 0);
__storeI64($l42 + 24136, 0);
$t507 = __loadF64($l8);
$l82 = $t507;
$t508 = __loadF64($l9);
$l83 = $t508;
$t509 = F1072::run(($l42 + 24160) & 0xFFFFFFFF, ($l42 + 30112) & 0xFFFFFFFF, $l34, $l0, $l3, $l21, $l82, $l83, $l10, $l11, $l56, $l55, ($l42 + 24136) & 0xFFFFFFFF, $l53);
$l59 = $t509;
do {
do {
$t510 = __loadI64($l42 + 24144);
$t511 = ($t510 === 0);
if ($t511) { break 1; }
$l57 = __rotl64((__mul64($l46, -3372029247567499371)), 32);
do {
$t512 = __loadI64($l12 + 56);
$l44 = $t512;
$t513 = __ltu64($l44, 2);
if ($t513) { break 1; }
$t514 = __loadI64($l12 + 120);
$l68 = $t514;
$t515 = ($l68 < 1);
if ($t515) { break 1; }
do {
$t516 = __loadI32($l12 + 48);
$l34 = $t516;
$l71 = (__add64($l44, -2)) & $l57;
$l47 = ($l34 + ((((((__add64($l44, 4294967294)) & $l71) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t517 = __loadI328U($l47);
$l4 = $t517;
$l72 = __shru64($l57, 25);
$l58 = (($l72 & 0xFFFFFFFF)) & 127;
$t518 = __loadI328U($l47 + 1);
$l1 = $t518;
$t519 = __loadI328U($l47 + 2);
$l54 = $t519;
$t520 = __loadI328U($l47 + 3);
$l27 = $t520;
$t521 = __loadI328U($l47 + 4);
$l28 = $t521;
$t522 = __loadI328U($l47 + 5);
$l29 = $t522;
$t523 = __loadI328U($l47 + 6);
$l30 = $t523;
$t524 = __loadI328U($l47 + 7);
$l31 = $t524;
$t525 = __loadI328U($l47 + 8);
$l53 = $t525;
$t526 = __loadI328U($l47 + 9);
$l69 = $t526;
$t527 = __loadI328U($l47 + 10);
$l78 = $t527;
$t528 = __loadI328U($l47 + 11);
$l81 = $t528;
$t529 = __loadI328U($l47 + 12);
$l79 = $t529;
$t530 = __loadI328U($l47 + 13);
$l80 = $t530;
$t531 = __loadI328U($l47 + 14);
$l75 = $t531;
$t532 = __loadI328U($l47 + 15);
$l84 = $t532;
$t533 = F748::run((0 - ((int)(($l4 === $l58)))) & 0xFFFFFFFF, (0 - ((int)(($l1 === $l58)))) & 0xFFFFFFFF, (0 - ((int)(($l54 === $l58)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l58)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === $l58)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === $l58)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === $l58)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === $l58)))) & 0xFFFFFFFF, (0 - ((int)(($l53 === $l58)))) & 0xFFFFFFFF, (0 - ((int)(($l69 === $l58)))) & 0xFFFFFFFF, (0 - ((int)(($l78 === $l58)))) & 0xFFFFFFFF, (0 - ((int)(($l81 === $l58)))) & 0xFFFFFFFF, (0 - ((int)(($l79 === $l58)))) & 0xFFFFFFFF, (0 - ((int)(($l80 === $l58)))) & 0xFFFFFFFF, (0 - ((int)(($l75 === $l58)))) & 0xFFFFFFFF, (0 - ((int)(($l84 === $l58)))) & 0xFFFFFFFF);
$l47 = $t533;
$t534 = ($l47 === 0);
if ($t534) { break 1; }
do {
$t535 = (($l47 & (($l47 + 4294967295) & 0xFFFFFFFF)) === 0);
if ($t535) { break 1; }
$t536 = F1905::run($l12, $l3, ($l42 + 24136) & 0xFFFFFFFF, $l57);
break 5;
} while (false);
$l7 = ($l71 << (3 & 63)) | (((__ctz32($l47)) & 15));
$t537 = __loadI64($l12 + 80);
$t538 = !__ltu64($l7, $t537);
if ($t538) { break 15; }
$t539 = __loadI64($l12 + 104);
$t540 = __loadI32($l12 + 72);
$t541 = __loadI32((($t540 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l47 = $t541;
$t542 = !__ltu64($l47, $t539);
if ($t542) { break 16; }
$t543 = __loadI32($l12 + 96);
$t544 = __loadI32((($t543 + (($l47 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t545 = ($t544 !== (($l57 & 0xFFFFFFFF)));
if ($t545) { break 1; }
$t546 = F1905::run($l12, $l3, ($l42 + 24136) & 0xFFFFFFFF, $l57);
break 4;
} while (false);
$t547 = F748::run((0 - ((int)(($l4 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l1 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l54 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l53 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l69 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l78 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l81 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l79 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l80 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l75 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l84 === 128)))) & 0xFFFFFFFF);
$l47 = $t547;
$t548 = ($l47 === 0);
if ($t548) { break 1; }
__storeI64($l12 + 120, __add64($l68, -1));
$l68 = ($l71 << (3 & 63)) | (((__ctz32($l47)) & 15));
$l7 = __shru64($l68, 3);
$t549 = !__ltu64($l7, $l44);
if ($t549) { break 16; }
$t550 = __loadI64($l12 + 8);
$l71 = $t550;
$l47 = ((($l7 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t551 = __loadI64((($l34 + $l47) & 0xFFFFFFFF));
$l72 = ((($l72 & 127) | 128) << (($l68 << (3 & 63)) & 63)) ^ $t551;
do {
$t552 = __loadI64($l12 + 64);
$t553 = ($t552 !== 0);
if ($t553) { break 1; }
__storeI64($l42 + 456, 0);
__storeI64($l42 + 472, 0);
__storeI64($l42 + 464, $l44);
__storeI32($l42 + 456, $l34);
F529::run(($l42 + 456) & 0xFFFFFFFF, $l44, $l44, 2697455763);
$t554 = __loadI32($l42 + 456);
$l34 = $t554;
__storeI32($l12 + 48, $l34);
$t555 = __loadI64($l42 + 464);
__storeI64($l12 + 56, $t555);
$t556 = __loadI64($l42 + 472);
__storeI64($l12 + 64, $t556);
} while (false);
__storeI64((($l34 + $l47) & 0xFFFFFFFF), $l72);
$t557 = __loadI64($l12 + 80);
$l44 = $t557;
$t558 = !__ltu64($l68, $l44);
if ($t558) { break 17; }
$t559 = __loadI32($l12 + 72);
$l58 = $t559;
$l47 = ($l71 & 0xFFFFFFFF);
do {
$t560 = __loadI64($l12 + 88);
$t561 = ($t560 !== 0);
if ($t561) { break 1; }
__storeI64($l42 + 33416, 0);
__storeI64($l42 + 33432, 0);
__storeI64($l42 + 33424, $l44);
__storeI32($l42 + 33416, $l58);
F169::run(($l42 + 33416) & 0xFFFFFFFF, $l44, $l44, 2697455763);
$t562 = __loadI32($l42 + 33416);
$l58 = $t562;
__storeI32($l12 + 72, $l58);
$t563 = __loadI64($l42 + 33424);
__storeI64($l12 + 80, $t563);
$t564 = __loadI64($l42 + 33432);
__storeI64($l12 + 88, $t564);
} while (false);
__storeI32((($l58 + (((($l68 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l47);
$t565 = __loadI32($l12 + 96);
$l58 = $t565;
$l34 = ($l57 & 0xFFFFFFFF);
do {
$t566 = __loadI64($l12 + 104);
$l57 = $t566;
$t567 = __loadI64($l12 + 112);
$l44 = $t567;
$t568 = __ltu64($l57, $l44);
if ($t568) { break 1; }
F68::run(($l42 + 160) & 0xFFFFFFFF, $l58, $l57, $l44, 4, 2697455763);
$t569 = __loadI32($l42 + 160);
$l58 = $t569;
$t570 = __loadI64($l42 + 168);
$l44 = $t570;
__storeI64($l12 + 96, 0);
__storeI64($l12 + 112, $l44);
__storeI32($l12 + 96, $l58);
} while (false);
__storeI64($l12 + 104, __add64($l57, 1));
__storeI32((($l58 + (((($l57 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l34);
$t571 = __loadI32($l12);
$l58 = $t571;
do {
$t572 = __loadI64($l12 + 16);
$l57 = $t572;
$t573 = __ltu64($l71, $l57);
if ($t573) { break 1; }
F68::run(($l42 + 144) & 0xFFFFFFFF, $l58, $l71, $l57, 4, 2697455763);
$t574 = __loadI32($l42 + 144);
$l58 = $t574;
$t575 = __loadI64($l42 + 152);
$l57 = $t575;
__storeI64($l12, 0);
__storeI64($l12 + 16, $l57);
__storeI32($l12, $l58);
} while (false);
__storeI64($l12 + 8, __add64($l71, 1));
__storeI32((($l58 + (($l47 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
$t576 = __loadI32($l12 + 24);
$l47 = $t576;
do {
$t577 = __loadI64($l12 + 32);
$l57 = $t577;
$t578 = __loadI64($l12 + 40);
$l44 = $t578;
$t579 = __ltu64($l57, $l44);
if ($t579) { break 1; }
F68::run(($l42 + 128) & 0xFFFFFFFF, $l47, $l57, $l44, 24, 2697455763);
$t580 = __loadI32($l42 + 128);
$l47 = $t580;
$t581 = __loadI64($l42 + 136);
$l44 = $t581;
__storeI64($l12 + 24, 0);
__storeI64($l12 + 40, $l44);
__storeI32($l12 + 24, $l47);
} while (false);
$l47 = ($l47 + (__mul32((($l57 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t582 = __loadI64($l42 + 24152);
__storeI64($l47 + 16, $t582);
$t583 = __loadI64($l42 + 24144);
__storeI64($l47 + 8, $t583);
$t584 = __loadI64($l42 + 24136);
__storeI64($l47, $t584);
__storeI64($l12 + 32, __add64($l57, 1));
break 3;
} while (false);
$t585 = F1905::run($l12, $l3, ($l42 + 24136) & 0xFFFFFFFF, $l57);
break 2;
} while (false);
$t586 = __loadI32($l42 + 24136);
$t587 = __loadI64($l42 + 24152);
F417::run($t586, 0, $t587);
} while (false);
do {
$t588 = ($l52 === 0);
if ($t588) { break 1; }
do {
do {
$t589 = __loadI328U($l42 + 27026);
$t590 = ($t589 !== 1);
if ($t590) { break 1; }
$t591 = __loadF64($l42 + 26792);
$l85 = $t591;
$t592 = __loadF64($l42 + 26800);
$l86 = $l85 * $t592;
break 2;
} while (false);
$t593 = __loadF64($l42 + 26792);
$l85 = $t593;
$t594 = __loadF64($l42 + 26800);
$l86 = $t594;
} while (false);
do {
$t595 = ($l86 != $l83);
if ($t595) { break 1; }
$t596 = ($l85 == $l82);
if ($t596) { break 2; }
} while (false);
__storeF64($l9, $l86);
__storeF64($l8, $l85);
F451::run($l22);
$l47 = 0;
__fill($__bloodpdfEngineM, $l22, 0, 128);
$t597 = __loadI32($l23);
$t598 = __loadI64($l23 + 8);
$t599 = __loadI64($l23 + 16);
F1178::run($t597, $t598, $t599);
__storeI64($l23 + 16, 0);
__storeI64($l23 + 8, 0);
__storeI64($l23, 0);
$l57 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t600 = ($l57 === 64);
if ($t600) { break 2; }
$t601 = __loadI64($l24 + 8);
$l44 = $t601;
$t602 = !__ltu64($l57, $l44);
if ($t602) { break 18; }
$t603 = __loadI32($l24);
$l58 = $t603;
do {
$t604 = __loadI64($l24 + 16);
$t605 = ($t604 !== 0);
if ($t605) { break 1; }
__storeI64($l42 + 33176, 0);
__storeI64($l42 + 33192, 0);
__storeI64($l42 + 33184, $l44);
__storeI32($l42 + 33176, $l58);
F169::run(($l42 + 33176) & 0xFFFFFFFF, $l44, $l44, 1011364563);
$t606 = __loadI32($l42 + 33176);
$l58 = $t606;
__storeI32($l24, $l58);
$t607 = __loadI64($l42 + 33184);
__storeI64($l24 + 8, $t607);
$t608 = __loadI64($l42 + 33192);
__storeI64($l24 + 16, $t608);
} while (false);
__storeI32((($l58 + $l47) & 0xFFFFFFFF), 4294967295);
$l57 = __add64($l57, 1);
$l47 = ($l47 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F281::run($l25);
$l83 = $l86;
$l82 = $l85;
} while (false);
$t609 = F1799::run(($l42 + 30112) & 0xFFFFFFFF, $l60, ($l42 + 24160) & 0xFFFFFFFF);
__storeI32($l42 + 26964, $t609);
__copy($__bloodpdfEngineM, ($l42 + 456) & 0xFFFFFFFF, ($l42 + 24160) & 0xFFFFFFFF, 2936);
$t610 = F168::run($l12, ($l42 + 456) & 0xFFFFFFFF);
$l34 = $t610;
$t611 = !__ltu64($l46, $l43);
if ($t611) { break 16; }
do {
$t612 = __loadI64($l13 + 16);
$t613 = ($t612 !== 0);
if ($t613) { break 1; }
__storeI64($l42 + 33152, 0);
__storeI64($l42 + 33168, 0);
__storeI64($l42 + 33160, $l43);
__storeI32($l42 + 33152, $l48);
F169::run(($l42 + 33152) & 0xFFFFFFFF, $l43, $l43, 1011364563);
$t614 = __loadI32($l42 + 33152);
$l48 = $t614;
__storeI32($l13, $l48);
$t615 = __loadI64($l42 + 33160);
__storeI64($l13 + 8, $t615);
$t616 = __loadI64($l42 + 33168);
__storeI64($l13 + 16, $t616);
} while (false);
__storeI32((($l48 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l34);
do {
$t617 = __loadI64($l35 + 8);
$t618 = ($t617 === 0);
if ($t618) { break 1; }
$t619 = __loadI64($l12 + 264);
$l57 = $l34;
$t620 = !__ltu64($l57, $t619);
if ($t620) { break 18; }
$t621 = __loadI32($l12 + 256);
$l47 = __mul32($l34, 2936);
F1063::run(($l42 + 21200) & 0xFFFFFFFF, ($t621 + $l47) & 0xFFFFFFFF);
__storeI64($l42 + 21192, 0);
__storeI64($l42 + 21184, 0);
__storeI64($l42 + 21176, 0);
$t622 = __loadI64($l12 + 264);
$t623 = !__ltu64($l57, $t622);
if ($t623) { break 19; }
$t624 = __loadI32($l12 + 256);
$t625 = F1072::run(($l42 + 21200) & 0xFFFFFFFF, ($t624 + $l47) & 0xFFFFFFFF, $l35, $l0, $l3, $l21, $l82, $l83, $l10, $l11, $l56, $l55, ($l42 + 21176) & 0xFFFFFFFF, 0);
$t626 = __loadI32($l42 + 21176);
$t627 = __loadI64($l42 + 21184);
$t628 = __loadI64($l42 + 21192);
F417::run($t626, $t627, $t628);
do {
$t629 = __loadI328U($l42 + 24100);
$t630 = ($t629 !== 1);
if ($t630) { break 1; }
$t631 = __loadI64($l12 + 264);
$t632 = !__ltu64($l57, $t631);
if ($t632) { break 21; }
$t633 = __loadI32($l12 + 256);
$t634 = F1799::run(($t633 + (__mul32($l34, 2936))) & 0xFFFFFFFF, $l34, ($l42 + 21200) & 0xFFFFFFFF);
__storeI32($l42 + 24004, $t634);
__copy($__bloodpdfEngineM, ($l42 + 456) & 0xFFFFFFFF, ($l42 + 21200) & 0xFFFFFFFF, 2936);
$t635 = F168::run($l12, ($l42 + 456) & 0xFFFFFFFF);
F584::run($l14, $l3, $t635);
break 2;
} while (false);
F918::run(($l42 + 21200) & 0xFFFFFFFF);
} while (false);
do {
$t636 = __loadI64($l36 + 8);
$t637 = ($t636 === 0);
if ($t637) { break 1; }
$t638 = __loadI64($l12 + 264);
$l57 = $l34;
$t639 = !__ltu64($l57, $t638);
if ($t639) { break 21; }
$t640 = __loadI32($l12 + 256);
$l47 = __mul32($l34, 2936);
F1063::run(($l42 + 18240) & 0xFFFFFFFF, ($t640 + $l47) & 0xFFFFFFFF);
__storeI64($l42 + 18232, 0);
__storeI64($l42 + 18224, 0);
__storeI64($l42 + 18216, 0);
$t641 = __loadI64($l12 + 264);
$t642 = !__ltu64($l57, $t641);
if ($t642) { break 22; }
$t643 = __loadI32($l12 + 256);
$t644 = F1072::run(($l42 + 18240) & 0xFFFFFFFF, ($t643 + $l47) & 0xFFFFFFFF, $l36, $l0, $l3, $l21, $l82, $l83, $l10, $l11, $l56, $l55, ($l42 + 18216) & 0xFFFFFFFF, 0);
$t645 = __loadI32($l42 + 18216);
$t646 = __loadI64($l42 + 18224);
$t647 = __loadI64($l42 + 18232);
F417::run($t645, $t646, $t647);
do {
$t648 = __loadI328U($l42 + 21140);
$t649 = ($t648 !== 1);
if ($t649) { break 1; }
$t650 = __loadI64($l12 + 264);
$t651 = !__ltu64($l57, $t650);
if ($t651) { break 24; }
$t652 = __loadI32($l12 + 256);
$t653 = F1799::run(($t652 + (__mul32($l34, 2936))) & 0xFFFFFFFF, $l34, ($l42 + 18240) & 0xFFFFFFFF);
__storeI32($l42 + 21044, $t653);
__copy($__bloodpdfEngineM, ($l42 + 456) & 0xFFFFFFFF, ($l42 + 18240) & 0xFFFFFFFF, 2936);
$t654 = F168::run($l12, ($l42 + 456) & 0xFFFFFFFF);
F584::run($l15, $l3, $t654);
break 2;
} while (false);
F918::run(($l42 + 18240) & 0xFFFFFFFF);
} while (false);
do {
$t655 = __loadI64($l37 + 8);
$t656 = ($t655 === 0);
if ($t656) { break 1; }
$t657 = __loadI64($l12 + 264);
$l57 = $l34;
$t658 = !__ltu64($l57, $t657);
if ($t658) { break 24; }
$t659 = __loadI32($l12 + 256);
$l47 = __mul32($l34, 2936);
F1063::run(($l42 + 15280) & 0xFFFFFFFF, ($t659 + $l47) & 0xFFFFFFFF);
__storeI64($l42 + 15272, 0);
__storeI64($l42 + 15264, 0);
__storeI64($l42 + 15256, 0);
$t660 = __loadI64($l12 + 264);
$t661 = !__ltu64($l57, $t660);
if ($t661) { break 25; }
$t662 = __loadI32($l12 + 256);
$t663 = F1072::run(($l42 + 15280) & 0xFFFFFFFF, ($t662 + $l47) & 0xFFFFFFFF, $l37, $l0, $l3, $l21, $l82, $l83, $l10, $l11, $l56, $l55, ($l42 + 15256) & 0xFFFFFFFF, 0);
$t664 = __loadI32($l42 + 15256);
$t665 = __loadI64($l42 + 15264);
$t666 = __loadI64($l42 + 15272);
F417::run($t664, $t665, $t666);
__copy($__bloodpdfEngineM, ($l42 + 456) & 0xFFFFFFFF, ($l42 + 15280) & 0xFFFFFFFF, 2936);
$t667 = F168::run($l12, ($l42 + 456) & 0xFFFFFFFF);
F584::run($l16, $l3, $t667);
} while (false);
$l44 = $l34;
do {
$t668 = __loadI64($l38 + 8);
$t669 = ($t668 === 0);
if ($t669) { break 1; }
$t670 = __loadI64($l12 + 264);
$t671 = !__ltu64($l44, $t670);
if ($t671) { break 26; }
$t672 = __loadI32($l12 + 256);
$l47 = __mul32($l34, 2936);
F1063::run(($l42 + 12320) & 0xFFFFFFFF, ($t672 + $l47) & 0xFFFFFFFF);
__storeI64($l42 + 12312, 0);
__storeI64($l42 + 12304, 0);
__storeI64($l42 + 12296, 0);
$t673 = __loadI64($l12 + 264);
$t674 = !__ltu64($l44, $t673);
if ($t674) { break 27; }
$t675 = __loadI32($l12 + 256);
$t676 = F1072::run(($l42 + 12320) & 0xFFFFFFFF, ($t675 + $l47) & 0xFFFFFFFF, $l38, $l0, $l3, $l21, $l82, $l83, $l10, $l11, $l56, $l55, ($l42 + 12296) & 0xFFFFFFFF, 0);
$t677 = __loadI32($l42 + 12296);
$t678 = __loadI64($l42 + 12304);
$t679 = __loadI64($l42 + 12312);
F417::run($t677, $t678, $t679);
$t680 = __loadI64($l12 + 264);
$t681 = !__ltu64($l44, $t680);
if ($t681) { break 28; }
$t682 = __loadI32($l12 + 256);
$t683 = F1799::run(($t682 + (__mul32($l34, 2936))) & 0xFFFFFFFF, $l34, ($l42 + 12320) & 0xFFFFFFFF);
__storeI32($l42 + 15124, $t683);
__copy($__bloodpdfEngineM, ($l42 + 456) & 0xFFFFFFFF, ($l42 + 12320) & 0xFFFFFFFF, 2936);
$t684 = F168::run($l12, ($l42 + 456) & 0xFFFFFFFF);
F584::run($l17, $l3, $t684);
} while (false);
do {
$t685 = __loadI64($l39 + 8);
$t686 = ($t685 === 0);
if ($t686) { break 1; }
$t687 = __loadI64($l12 + 264);
$t688 = !__ltu64($l44, $t687);
if ($t688) { break 29; }
$t689 = __loadI32($l12 + 256);
$l47 = __mul32($l34, 2936);
F1063::run(($l42 + 9360) & 0xFFFFFFFF, ($t689 + $l47) & 0xFFFFFFFF);
__storeI64($l42 + 9352, 0);
__storeI64($l42 + 9344, 0);
__storeI64($l42 + 9336, 0);
$t690 = __loadI64($l12 + 264);
$t691 = !__ltu64($l44, $t690);
if ($t691) { break 30; }
$t692 = __loadI32($l12 + 256);
$t693 = F1072::run(($l42 + 9360) & 0xFFFFFFFF, ($t692 + $l47) & 0xFFFFFFFF, $l39, $l0, $l3, $l21, $l82, $l83, $l10, $l11, $l56, $l55, ($l42 + 9336) & 0xFFFFFFFF, 0);
$t694 = __loadI32($l42 + 9336);
$t695 = __loadI64($l42 + 9344);
$t696 = __loadI64($l42 + 9352);
F417::run($t694, $t695, $t696);
$t697 = __loadI64($l12 + 264);
$t698 = !__ltu64($l44, $t697);
if ($t698) { break 31; }
$t699 = __loadI32($l12 + 256);
$t700 = F1799::run(($t699 + (__mul32($l34, 2936))) & 0xFFFFFFFF, $l34, ($l42 + 9360) & 0xFFFFFFFF);
__storeI32($l42 + 12164, $t700);
__copy($__bloodpdfEngineM, ($l42 + 456) & 0xFFFFFFFF, ($l42 + 9360) & 0xFFFFFFFF, 2936);
$t701 = F168::run($l12, ($l42 + 456) & 0xFFFFFFFF);
F584::run($l18, $l3, $t701);
} while (false);
$t702 = __loadI64($l12 + 264);
$t703 = !__ltu64($l44, $t702);
if ($t703) { break 31; }
$t704 = __loadI32($l12 + 256);
$t705 = __loadI328U((($t704 + (__mul32($l34, 2936))) & 0xFFFFFFFF) + 2928);
$t706 = ($t705 !== 1);
if ($t706) { break 32; }
$t707 = __loadI32($l32);
$l47 = $t707;
$t708 = __loadI64($l32 + 8);
$l57 = $t708;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t709 = ($l57 === 0);
if ($t709) { break 2; }
$t710 = __loadI64($l2 + 392);
$t711 = __loadI32($l47);
$l58 = $t711;
$t712 = !__ltu64($l58, $t710);
if ($t712) { break 35; }
$t713 = __loadI32($l2 + 384);
F1375::run($l40, ($t713 + (__mul32($l58, 144))) & 0xFFFFFFFF);
$l57 = __add64($l57, -1);
$l47 = ($l47 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1063::run(($l42 + 6400) & 0xFFFFFFFF, ($l42 + 30112) & 0xFFFFFFFF);
F68::run(($l42 + 112) & 0xFFFFFFFF, 0, 0, 0, 112, 1011364563);
$t714 = __loadI64($l42 + 120);
$l57 = $t714;
$t715 = __loadI32($l42 + 112);
$l47 = $t715;
__storeI328($l47 + 32, 4);
__storeI64($l47 + 24, 0);
__storeI64($l47 + 16, 8);
__storeI32($l47 + 12, 0);
__storeI32($l47 + 8, 270162);
__storeI328($l47, 5);
$t716 = __loadI32($l42 + 8440);
$t717 = __loadI64($l42 + 8448);
$t718 = __loadI64($l42 + 8456);
F1134::run($t716, $t717, $t718);
__storeI328($l42 + 9300, 1);
__storeI64($l42 + 8456, $l57);
__storeI64($l42 + 8448, 1);
__storeI32($l42 + 8444, 0);
__storeI32($l42 + 8440, $l47);
__storeI328($l42 + 9274, 7);
__storeI3216($l42 + 9266, 0);
__storeI64($l42 + 9040, 0);
$t719 = __loadF64($l42 + 32744);
__storeF64($l42 + 9032, $t719 * (0.75));
do {
$t720 = __loadI64($l40 + 8);
$t721 = ($t720 === 0);
if ($t721) { break 1; }
__storeI64($l42 + 6392, 0);
__storeI64($l42 + 6384, 0);
__storeI64($l42 + 6376, 0);
$t722 = F1072::run(($l42 + 6400) & 0xFFFFFFFF, ($l42 + 30112) & 0xFFFFFFFF, $l40, $l0, $l3, $l21, $l82, $l83, $l10, $l11, $l56, $l55, ($l42 + 6376) & 0xFFFFFFFF, 0);
$t723 = __loadI32($l42 + 6376);
$t724 = __loadI64($l42 + 6384);
$t725 = __loadI64($l42 + 6392);
F417::run($t723, $t724, $t725);
} while (false);
F918::run(($l42 + 30112) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l42 + 456) & 0xFFFFFFFF, ($l42 + 6400) & 0xFFFFFFFF, 2936);
$t726 = F168::run($l12, ($l42 + 456) & 0xFFFFFFFF);
F584::run($l19, $l3, $t726);
$t727 = __loadI32($l33);
$l47 = $t727;
$t728 = __loadI64($l33 + 8);
$l57 = $t728;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t729 = ($l57 === 0);
if ($t729) { break 2; }
$t730 = __loadI64($l2 + 392);
$t731 = __loadI32($l47);
$l58 = $t731;
$t732 = !__ltu64($l58, $t730);
if ($t732) { break 36; }
$t733 = __loadI32($l2 + 384);
F1375::run($l41, ($t733 + (__mul32($l58, 144))) & 0xFFFFFFFF);
$l57 = __add64($l57, -1);
$l47 = ($l47 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t734 = __loadI64($l12 + 264);
$t735 = !__ltu64($l44, $t734);
if ($t735) { break 35; }
$t736 = __loadI32($l12 + 256);
F1063::run(($l42 + 3440) & 0xFFFFFFFF, ($t736 + (__mul32($l34, 2936))) & 0xFFFFFFFF);
F68::run(($l42 + 96) & 0xFFFFFFFF, 0, 1, 0, 112, 1011364563);
$t737 = __loadI64($l42 + 104);
$l57 = $t737;
$t738 = __loadI32($l42 + 96);
$l2 = $t738;
__storeI328($l2 + 32, 4);
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 8);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, 270162);
__storeI328($l2, 5);
__storeI64((($l2 + 136) & 0xFFFFFFFF), 0);
__storeI64((($l2 + 128) & 0xFFFFFFFF), 2);
__storeI32((($l2 + 124) & 0xFFFFFFFF), 0);
__storeI32((($l2 + 120) & 0xFFFFFFFF), 306674);
__storeI328((($l2 + 112) & 0xFFFFFFFF), 0);
$t739 = __loadI32($l42 + 5480);
$t740 = __loadI64($l42 + 5488);
$t741 = __loadI64($l42 + 5496);
F1134::run($t739, $t740, $t741);
__storeI328($l42 + 6340, 1);
__storeI64($l42 + 5496, $l57);
__storeI64($l42 + 5488, 2);
__storeI32($l42 + 5484, 0);
__storeI32($l42 + 5480, $l2);
do {
$t742 = __loadI64($l41 + 8);
$t743 = ($t742 === 0);
if ($t743) { break 1; }
__storeI64($l42 + 3432, 0);
__storeI64($l42 + 3424, 0);
__storeI64($l42 + 3416, 0);
$t744 = __loadI64($l12 + 264);
$t745 = !__ltu64($l44, $t744);
if ($t745) { break 37; }
$t746 = __loadI32($l12 + 256);
$t747 = F1072::run(($l42 + 3440) & 0xFFFFFFFF, ($t746 + (__mul32($l34, 2936))) & 0xFFFFFFFF, $l41, $l0, $l3, $l21, $l82, $l83, $l10, $l11, $l56, $l55, ($l42 + 3416) & 0xFFFFFFFF, 0);
$t748 = __loadI32($l42 + 3416);
$t749 = __loadI64($l42 + 3424);
$t750 = __loadI64($l42 + 3432);
F417::run($t748, $t749, $t750);
} while (false);
__copy($__bloodpdfEngineM, ($l42 + 456) & 0xFFFFFFFF, ($l42 + 3440) & 0xFFFFFFFF, 2936);
$t751 = F168::run($l12, ($l42 + 456) & 0xFFFFFFFF);
F584::run($l20, $l3, $t751);
break 37;
} while (false);
F41::run(505682281, 901);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 923);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 936);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 949);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 962);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 975);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 988);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1005);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(505682281, 1005);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(505682281, 1005);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1053981741, 60);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1053981741, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1348727881, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1348727881, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1108);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1198);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1209);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1234);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1256);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1267);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1298);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1309);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1331);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1363);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1385);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1402);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F918::run(($l42 + 30112) & 0xFFFFFFFF);
break 5;
} while (false);
F41::run(505682281, 1413);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1497);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1507);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1536);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t752 = ($l50 === 0);
if ($t752) { break 1; }
do {
do {
do {
do {
do {
do {
$t753 = __loadI64($l12 + 264);
$t754 = !__ltu64($l44, $t753);
if ($t754) { break 1; }
$t755 = __loadI32($l12 + 256);
$t756 = __loadI328U((($t755 + (__mul32($l34, 2936))) & 0xFFFFFFFF) + 2928);
$t757 = $t756;
if ($t757) { break 7; }
F582::run(($l42 + 80) & 0xFFFFFFFF, $l22, $l76);
$t758 = __loadI64($l23 + 8);
$l57 = $t758;
$t759 = __loadI64($l42 + 80);
$l44 = $t759;
F1901::run(($l42 + 56) & 0xFFFFFFFF, $l49, $l77);
$t760 = __loadI64($l42 + 72);
__storeI64($l42 + 432, $t760);
$t761 = __loadI64($l42 + 64);
__storeI64($l42 + 424, $t761);
$t762 = __loadI64($l42 + 56);
__storeI64($l42 + 416, $t762);
$t763 = __loadI64($l26);
__storeI64($l42 + 392, $t763);
$t764 = __loadI64($l26 + 8);
__storeI64($l42 + 400, $t764);
$t765 = __loadI64($l26 + 16);
__storeI64($l42 + 408, $t765);
F853::run(($l42 + 392) & 0xFFFFFFFF);
__storeI32($l42 + 452, ((($l44 & 255) === 0)) ? 4294967295 : (((__shru64($l44, 32)) & 0xFFFFFFFF)));
__storeI32($l42 + 448, $l34);
__storeI32($l42 + 444, $l5);
__storeI32($l42 + 440, $l60);
$l2 = ($l57 & 0xFFFFFFFF);
$t766 = __loadI32($l23);
$l47 = $t766;
do {
$t767 = __loadI64($l23 + 16);
$l44 = $t767;
$t768 = __ltu64($l57, $l44);
if ($t768) { break 1; }
F180::run(($l42 + 40) & 0xFFFFFFFF, $l47, $l57, $l44, 64, 1011364563);
$t769 = __loadI32($l42 + 40);
$l47 = $t769;
$t770 = __loadI64($l42 + 48);
$l44 = $t770;
__storeI64($l23, 0);
__storeI64($l23 + 16, $l44);
__storeI32($l23, $l47);
} while (false);
__copy($__bloodpdfEngineM, ($l47 + (($l2 << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l42 + 392) & 0xFFFFFFFF, 64);
__storeI64($l23 + 8, __add64($l57, 1));
F584::run($l22, $l76, $l2);
$t771 = ($l67 === 0);
if ($t771) { break 7; }
$t772 = __ltu64($l63, $l64);
if ($t772) { break 2; }
$t773 = __ltu64($l74, $l63);
if ($t773) { break 2; }
do {
$t774 = ($l64 === $l74);
if ($t774) { break 1; }
$t775 = __loadI328S((($l6 + (($l64 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t776 = (__s32($t775) <= __s32(4294967231));
if ($t776) { break 4; }
} while (false);
do {
$t777 = ($l63 === $l74);
if ($t777) { break 1; }
$t778 = __loadI328S((($l6 + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t779 = (__s32($t778) <= __s32(4294967231));
if ($t779) { break 5; }
} while (false);
F1901::run(($l42 + 16) & 0xFFFFFFFF, ($l6 + (($l64 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l63, $l64));
$t780 = __loadI64($l24 + 8);
$l71 = $t780;
$t781 = !__ltu64($l66, $l71);
if ($t781) { break 5; }
$t782 = __loadI64($l42 + 32);
$l57 = $t782;
$t783 = __loadI64($l42 + 24);
$l44 = $t783;
$t784 = __loadI32($l42 + 20);
$l47 = $t784;
$t785 = __loadI32($l42 + 16);
$l58 = $t785;
do {
$t786 = __loadI32($l24);
$l0 = $t786;
$l4 = ($l66 & 0xFFFFFFFF);
$t787 = __loadI32((($l0 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t787;
$t788 = ($l2 !== 4294967295);
if ($t788) { break 1; }
$t789 = __loadI32($l25);
$l2 = $t789;
$t790 = __loadI64($l25 + 8);
$l68 = $t790;
$l1 = ($l68 & 0xFFFFFFFF);
do {
$t791 = __loadI64($l25 + 16);
$l72 = $t791;
$t792 = __ltu64($l68, $l72);
if ($t792) { break 1; }
F68::run($l42, $l2, $l68, $l72, 48, 1011364563);
$t793 = __loadI32($l42);
$l2 = $t793;
$t794 = __loadI64($l42 + 8);
$l72 = $t794;
__storeI64($l25, 0);
__storeI64($l25 + 16, $l72);
__storeI32($l25, $l2);
} while (false);
__storeI64($l25 + 8, __add64($l68, 1));
$l2 = ($l2 + (__mul32($l1, 48))) & 0xFFFFFFFF;
__storeI328($l2 + 44, $l61);
__storeI3216($l2 + 42, $l65);
__storeI3216($l2 + 40, $l51);
__storeI32($l2 + 36, $l34);
__storeI32($l2 + 32, $l5);
__storeI32($l2 + 28, $l62);
__storeI32($l2 + 24, $l60);
__storeI64($l2 + 16, $l57);
__storeI64($l2 + 8, $l44);
__storeI32($l2 + 4, $l47);
__storeI32($l2, $l58);
do {
$t795 = __loadI64($l24 + 16);
$t796 = ($t795 !== 0);
if ($t796) { break 1; }
__storeI64($l42 + 33128, 0);
__storeI64($l42 + 33144, 0);
__storeI64($l42 + 33136, $l71);
__storeI32($l42 + 33128, $l0);
F169::run(($l42 + 33128) & 0xFFFFFFFF, $l71, $l71, 1011364563);
$t797 = __loadI32($l42 + 33128);
$l0 = $t797;
__storeI32($l24, $l0);
$t798 = __loadI64($l42 + 33136);
__storeI64($l24 + 8, $t798);
$t799 = __loadI64($l42 + 33144);
__storeI64($l24 + 16, $t799);
} while (false);
__storeI32((($l0 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l1);
break 8;
} while (false);
$t800 = __loadI64($l25 + 8);
$l68 = $t800;
$t801 = !__ltu64($l2, $l68);
if ($t801) { break 6; }
$t802 = __loadI32($l25);
$l0 = $t802;
do {
$t803 = __loadI64($l25 + 16);
$t804 = ($t803 !== 0);
if ($t804) { break 1; }
__storeI64($l42 + 33104, 0);
__storeI64($l42 + 33120, 0);
__storeI64($l42 + 33112, $l68);
__storeI32($l42 + 33104, $l0);
F1902::run(($l42 + 33104) & 0xFFFFFFFF, $l68, $l68);
$t805 = __loadI32($l42 + 33104);
$l0 = $t805;
__storeI32($l25, $l0);
$t806 = __loadI64($l42 + 33112);
__storeI64($l25 + 8, $t806);
$t807 = __loadI64($l42 + 33120);
__storeI64($l25 + 16, $t807);
} while (false);
$l2 = ($l0 + (__mul32($l2, 48))) & 0xFFFFFFFF;
F61::run($l2);
__storeI328($l2 + 44, $l61);
__storeI3216($l2 + 42, $l65);
__storeI3216($l2 + 40, $l51);
__storeI32($l2 + 36, $l34);
__storeI32($l2 + 32, $l5);
__storeI32($l2 + 28, $l62);
__storeI32($l2 + 24, $l60);
__storeI64($l2 + 16, $l57);
__storeI64($l2 + 8, $l44);
__storeI32($l2 + 4, $l47);
__storeI32($l2, $l58);
break 7;
} while (false);
F41::run(505682281, 1568);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1603);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(505682281, 1603);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(505682281, 1603);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1621);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(505682281, 1628);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l42 + 33440) & 0xFFFFFFFF;
return $l59;
}
}
