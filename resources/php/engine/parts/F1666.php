<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1666 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, $l36, $l37, $l38, $l39, $l40, $l41, $l42) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l55 = 0;
$l56 = 0;
$l57 = 0.0;
$l58 = 0.0;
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
$l82 = 0;
$l83 = 0;
$l84 = 0.0;
$l85 = 0.0;
$l86 = 0.0;
$l87 = 0.0;
$l43 = ($__bloodpdfEngineG0 - 34976) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l43;
__fill($__bloodpdfEngineM, ($l43 + 28536) & 0xFFFFFFFF, 0, 56);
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
$l44 = $t0;
$l45 = $l4;
$t1 = !__ltu64($l45, $l44);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 152);
$l46 = $t2;
$l47 = $l3;
$t3 = !__ltu64($l47, $l46);
if ($t3) { break 2; }
$l48 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$t4 = __loadI32($l13);
$l49 = $t4;
$l50 = 1;
$t5 = __loadI32($l0 + 144);
$l51 = $t5;
$l52 = ($l51 + (__mul32($l3, 28))) & 0xFFFFFFFF;
$t6 = __loadI3216U($l52 + 24);
$l53 = $t6;
do {
do {
$t7 = __loadI328U($l52 + 27);
$l54 = $t7;
$t8 = $l54 & 1;
if ($t8) { break 1; }
$t9 = __loadI3216U($l1 + 228);
$t10 = ($l53 === $t9);
if ($t10) { break 2; }
} while (false);
$t11 = __loadI32($l0 + 276);
$l50 = (int)(($l3 === $t11));
} while (false);
$l55 = ($l49 + $l48) & 0xFFFFFFFF;
$l56 = $l53;
$l57 = $l11;
$l58 = $l10;
do {
$t12 = ($l7 === 0);
if ($t12) { break 1; }
$l59 = __add64($l7, 1);
$l48 = ($l6 + (__mul32((($l7 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$t13 = __loadF64((($l48 + 4294967264) & 0xFFFFFFFF));
$l58 = $t13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l59 = __add64($l59, -1);
$t14 = ($l59 >= 1);
if ($t14) { break 1; }
$l57 = $l11;
break 3;
} while (false);
$l60 = ($l48 + 4294967292) & 0xFFFFFFFF;
$l61 = ($l48 + 4294967240) & 0xFFFFFFFF;
$l48 = $l61;
$t15 = __loadI328U($l60);
$t16 = ($t15 !== 1);
if ($t16) { continue 1; }
break;
}
$t17 = __loadF64($l61 + 32);
$l57 = $t17;
} while (false);
$t18 = __loadI32($l55);
$l62 = $t18;
$t19 = __loadI32($l52 + 16);
$l60 = $t19;
$t20 = __loadI32($l52 + 12);
$l61 = $t20;
do {
$t21 = __loadI64($l0 + 224);
$l63 = $t21;
$t22 = !__ltu64($l56, $l63);
if ($t22) { break 1; }
$t23 = __loadI32($l0 + 216);
$l48 = ($t23 + (__mul32($l53, 24))) & 0xFFFFFFFF;
$t24 = __loadI64($l48 + 16);
$l59 = $t24;
$t25 = __loadI64($l48 + 8);
$l64 = __add64(((($l59 < -6917529027641081856)) ? ((__shru64($l59, 56)) & 31) : $t25), -5);
$t26 = __ltu64(1, $l64);
if ($t26) { break 1; }
do {
do {
$t27 = ($l64 & 0xFFFFFFFF);
if ($t27 === 0) { break 1; } elseif ($t27 === 1) { break 2; } else { break 1; }
} while (false);
$t28 = __loadI32($l48);
$t29 = F21::run((($l59 < -6917529027641081856)) ? $l48 : $t28, 1050608, 5);
$t30 = $t29;
if ($t30) { break 2; }
break 14;
} while (false);
$t31 = __loadI32($l48);
$t32 = F21::run((($l59 < -6917529027641081856)) ? $l48 : $t31, 1054423, 6);
$t33 = ($t32 === 0);
if ($t33) { break 13; }
} while (false);
$l65 = 0;
$l66 = 4294967295;
$l67 = 0;
$t34 = __loadI328U($l2 + 460);
$t35 = ($t34 !== 1);
if ($t35) { break 13; }
$t36 = ($l7 !== 0);
if ($t36) { break 13; }
$t37 = ($l50 | $l54) & 1;
if ($t37) { break 13; }
$l67 = 0;
$t38 = __loadI3216U($l1 + 230);
$t39 = ($l53 === $t38);
if ($t39) { break 11; }
$l48 = 1;
do {
$t40 = __loadI328U($l1 + 236);
$t41 = ($t40 !== 1);
if ($t41) { break 1; }
$l48 = 0;
$t42 = __loadI3216U($l1 + 232);
$t43 = ($l53 === $t42);
if ($t43) { break 1; }
$t44 = __loadI3216U($l1 + 234);
$l48 = (int)(($l53 !== $t44));
} while (false);
$l65 = 0;
$t45 = ($l4 === $l3);
if ($t45) { break 13; }
$t46 = ($l4 === 4294967295);
if ($t46) { break 13; }
$t47 = ($l48 === 0);
if ($t47) { break 13; }
$t48 = !__ltu64($l45, $l46);
if ($t48) { break 3; }
$l65 = 0;
$l66 = 4294967295;
$l48 = ($l51 + (__mul32($l4, 28))) & 0xFFFFFFFF;
$t49 = __loadI328U($l48 + 27);
$t50 = $t49 & 1;
if ($t50) { break 13; }
$t51 = __loadI32($l48 + 16);
$t52 = $t51;
if ($t52) { break 13; }
$t53 = __loadI3216U($l48 + 24);
$l55 = $t53;
$t54 = __loadI32($l48);
$l48 = $t54;
$l65 = 0;
$l67 = 0;
$l59 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
do {
do {
$t55 = $l60;
if ($t55 === 0) { break 2; } elseif ($t55 === 1) { break 1; } else { break 16; }
} while (false);
$l66 = 4294967295;
$t56 = __loadI32($l1 + 220);
$l60 = $t56;
$t57 = ($l60 === 4294967295);
if ($t57) { break 12; }
$t58 = __loadI64($l0 + 176);
$t59 = !__ltu64($l61, $t58);
if ($t59) { break 12; }
$t60 = __loadI32($l0 + 168);
$l61 = ($t60 + (__mul32($l61, 12))) & 0xFFFFFFFF;
$t61 = __loadI32($l61);
$t62 = ($t61 !== $l60);
if ($t62) { break 12; }
$t63 = __loadI6432U($l61 + 4);
$l59 = $t63;
$t64 = __loadI6432U($l61 + 8);
$l64 = __add64($l59, $t64);
$t65 = __loadI64($l0 + 208);
$t66 = $l59;
$l59 = $t65;
$t67 = __loadI64($l0 + 200);
$l60 = (int)(__ltu64(((($l59 < -6917529027641081856)) ? ((__shru64($l59, 56)) & 31) : $t67), $l64));
$l59 = ($l60) ? 0 : $t66;
$l67 = ($l60) ? 0 : $l64;
} while (false);
$l65 = 0;
do {
$t68 = __loadI328U($l2 + 456);
$t69 = ($t68 !== 1);
if ($t69) { break 1; }
$l60 = 0;
$l61 = 0;
do {
$t70 = __loadI64($l1 + 8);
$l64 = $t70;
$t71 = !__ltu64($l47, $l64);
if ($t71) { break 1; }
$t72 = __loadI32($l1);
$t73 = __loadI32((($t72 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l61 = $t73;
} while (false);
do {
$t74 = !__ltu64($l45, $l64);
if ($t74) { break 1; }
$t75 = __loadI32($l1);
$t76 = __loadI32((($t75 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l60 = $t76;
} while (false);
$l65 = ((($l60 << (1 & 31)) & 0xFFFFFFFF) & 2) | ($l61 & 1);
$t77 = __loadI328U($l2 + 461);
$t78 = ($t77 !== 1);
if ($t78) { break 1; }
$l61 = (($l61 === 1)) ? ($l65 | 4) : $l65;
$l65 = (($l60 === 1)) ? ($l61 | 8) : $l61;
} while (false);
$t79 = __ltu64($l67, $l59);
if ($t79) { break 4; }
$t80 = __loadI64($l0 + 208);
$l45 = $t80;
$t81 = __loadI64($l0 + 200);
$l60 = (int)(($l45 < -6917529027641081856));
$l45 = ($l60) ? ((__shru64($l45, 56)) & 31) : $t81;
$t82 = __ltu64($l45, $l67);
if ($t82) { break 4; }
$t83 = __loadI32($l0 + 192);
$l60 = ($l60) ? (($l0 + 192) & 0xFFFFFFFF) : $t83;
do {
$t84 = ($l59 === $l45);
if ($t84) { break 1; }
$t85 = __loadI328S((($l60 + (($l59 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t86 = (__s32($t85) <= __s32(4294967231));
if ($t86) { break 6; }
} while (false);
do {
$t87 = ($l67 === $l45);
if ($t87) { break 1; }
$t88 = __loadI328S((($l60 + (($l67 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t89 = (__s32($t88) <= __s32(4294967231));
if ($t89) { break 7; }
} while (false);
$l64 = __sub64($l67, $l59);
$l45 = __mul64(((__mul64(((($l56 << (24 & 63)) | $l65) ^ (__mul64(((__mul64(((__mul64(($l62 ^ -3750763034362895579), 1099511628211)) ^ $l48), 1099511628211)) ^ $l5), 1099511628211))), 1099511628211)) ^ $l64), 1099511628211);
$l61 = ($l60 + (($l59 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
$l4 = (int)(($l67 === $l59));
$t90 = $l4;
if ($t90) { break 1; }
$t91 = __loadI648U($l61);
$t92 = __loadI648U((((($l61 + (($l64 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l45 = __mul64(((__mul64(($l45 ^ $t91), 1099511628211)) ^ $t92), 1099511628211);
} while (false);
$l70 = $l45 & 63;
$t93 = __loadI64($l24 + 8);
$t94 = !__ltu64($l70, $t93);
if ($t94) { break 7; }
$l71 = 1;
$t95 = __loadI32($l24);
$t96 = __loadI32((($t95 + (((($l70 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l60 = $t96;
$t97 = ($l60 === 4294967295);
if ($t97) { break 10; }
$t98 = __loadI64($l25 + 8);
$t99 = !__ltu64($l60, $t98);
if ($t99) { break 8; }
$t100 = __loadI32($l25);
$l60 = ($t100 + (__mul32($l60, 48))) & 0xFFFFFFFF;
$t101 = __loadI32($l60 + 24);
$t102 = ($t101 !== $l62);
if ($t102) { break 10; }
$t103 = __loadI32($l60 + 28);
$t104 = ($t103 !== $l48);
if ($t104) { break 10; }
$t105 = __loadI32($l60 + 32);
$t106 = ($t105 !== $l5);
if ($t106) { break 10; }
$t107 = __loadI3216U($l60 + 40);
$t108 = ($t107 !== $l53);
if ($t108) { break 10; }
$t109 = __loadI3216U($l60 + 42);
$t110 = ($t109 !== ($l55 & 65535));
if ($t110) { break 10; }
$t111 = __loadI328U($l60 + 44);
$t112 = ($t111 !== $l65);
if ($t112) { break 10; }
$t113 = __loadI64($l60 + 16);
$l45 = $t113;
$t114 = __loadI64($l60 + 8);
$l72 = (int)(($l45 < -6917529027641081856));
$t115 = ((($l72) ? ((__shru64($l45, 56)) & 31) : $t114) !== $l64);
if ($t115) { break 10; }
do {
$t116 = $l4;
if ($t116) { break 1; }
$l68 = $l59;
$l69 = $l55;
$l66 = $l48;
$t117 = __loadI32($l60);
$t118 = F21::run(($l72) ? $l60 : $t117, $l61, ($l64 & 0xFFFFFFFF));
$t119 = $t118;
if ($t119) { break 15; }
} while (false);
$t120 = !__ltu64($l47, $l44);
if ($t120) { break 9; }
$t121 = __loadI32($l60 + 36);
$l2 = $t121;
do {
$t122 = __loadI64($l13 + 16);
$t123 = ($t122 !== 0);
if ($t123) { break 1; }
__storeI64($l43 + 376, 0);
__storeI64($l43 + 368, $l44);
__storeI32($l43 + 364, 0);
__storeI32($l43 + 360, $l49);
F530::run(($l43 + 360) & 0xFFFFFFFF, $l44, $l44, 1011364563);
$t124 = __loadI32($l43 + 360);
$l49 = $t124;
$t125 = __loadI64($l43 + 368);
$l59 = $t125;
$t126 = __loadI64($l43 + 376);
__storeI64($l13 + 16, $t126);
__storeI64($l13 + 8, $l59);
__storeI32($l13 + 4, 0);
__storeI32($l13, $l49);
} while (false);
__storeI32((($l49 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
$l61 = 0;
break 15;
} while (false);
F48::run(505682281, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 171);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 335);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 335);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 335);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 357);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 365);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 406);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l68 = $l59;
$l69 = $l55;
$l66 = $l48;
break 4;
} while (false);
$l65 = 0;
break 2;
} while (false);
$l65 = 0;
$l66 = 4294967295;
$l67 = 0;
} while (false);
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
} while (false);
do {
$t127 = __loadI64($l26 + 8);
$t128 = ($t127 === 0);
if ($t128) { break 1; }
__storeI64($l26 + 8, 0);
} while (false);
do {
$t129 = __loadI64($l27 + 8);
$t130 = ($t129 === 0);
if ($t130) { break 1; }
__storeI64($l27 + 8, 0);
} while (false);
do {
$t131 = __loadI64($l28 + 8);
$t132 = ($t131 === 0);
if ($t132) { break 1; }
__storeI64($l28 + 8, 0);
} while (false);
do {
$t133 = __loadI64($l29 + 8);
$t134 = ($t133 === 0);
if ($t134) { break 1; }
__storeI64($l29 + 8, 0);
} while (false);
do {
$t135 = __loadI64($l30 + 8);
$t136 = ($t135 === 0);
if ($t136) { break 1; }
__storeI64($l30 + 8, 0);
} while (false);
do {
$t137 = __loadI64($l31 + 8);
$t138 = ($t137 === 0);
if ($t138) { break 1; }
__storeI64($l31 + 8, 0);
} while (false);
do {
$t139 = __loadI64($l32 + 8);
$t140 = ($t139 === 0);
if ($t140) { break 1; }
__storeI64($l32 + 8, 0);
} while (false);
do {
$t141 = __loadI64($l33 + 8);
$t142 = ($t141 === 0);
if ($t142) { break 1; }
__storeI64($l33 + 8, 0);
} while (false);
__storeI328($l43 + 34927, 0);
$t143 = __loadI32($l1 + 216);
F1568::run(($l43 + 360) & 0xFFFFFFFF, $l0, $l3, $t143);
do {
do {
do {
do {
do {
do {
$t144 = __loadI328U($l43 + 360);
$t145 = ($t144 !== 1);
if ($t145) { break 1; }
$t146 = __loadI64($l43 + 376);
$l59 = $t146;
$t147 = __loadI64($l43 + 368);
$l45 = $t147;
$t148 = !__ltu64($l45, $l59);
if ($t148) { break 1; }
$t149 = __loadI64($l0 + 208);
$l64 = $t149;
$t150 = __loadI64($l0 + 200);
$l48 = (int)(($l64 < -6917529027641081856));
$l64 = ($l48) ? ((__shru64($l64, 56)) & 31) : $t150;
$t151 = __ltu64($l64, $l59);
if ($t151) { break 5; }
$t152 = __loadI32($l0 + 192);
$l60 = ($l48) ? (($l0 + 192) & 0xFFFFFFFF) : $t152;
$l48 = ($l60 + (($l45 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t153 = __loadI328S($l48);
$t154 = (__s32($t153) <= __s32(4294967231));
if ($t154) { break 4; }
do {
$t155 = ($l59 === $l64);
if ($t155) { break 1; }
$t156 = __loadI328S((($l60 + (($l59 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t157 = (__s32($t156) <= __s32(4294967231));
if ($t157) { break 4; }
} while (false);
__storeI64($l43 + 288, -5764607523034234880);
__storeI32($l43 + 276, 0);
__storeI32($l43 + 272, $l48);
__storeI64($l43 + 280, __sub64($l59, $l45));
$t158 = F381::run($l2, ($l43 + 272) & 0xFFFFFFFF);
$l59 = $t158;
$t159 = (($l59 & 255) !== 1);
if ($t159) { break 1; }
$l59 = __shru64($l59, 32);
$t160 = __loadI64($l2 + 416);
$t161 = !__ltu64($l59, $t160);
if ($t161) { break 2; }
$t162 = __loadI32($l2 + 408);
$l48 = ($t162 + (__mul32((($l59 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t163 = __loadI32($l48);
$t164 = __loadI64((($l48 + 8) & 0xFFFFFFFF));
$l59 = $t164;
F2338::run((($l59 === 0)) ? 1298624 : $t163, $l59, $l0, $l1, $l2, $l3, $l6, $l7, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, ($l43 + 34927) & 0xFFFFFFFF);
} while (false);
$t165 = __loadI32($l1 + 220);
F1568::run(($l43 + 360) & 0xFFFFFFFF, $l0, $l3, $t165);
$t166 = __loadI328U($l43 + 360);
$t167 = ($t166 !== 1);
if ($t167) { break 5; }
$t168 = __loadI64($l43 + 376);
$l64 = $t168;
$t169 = __loadI64($l43 + 368);
$l73 = $t169;
$l72 = ($l2 + 128) & 0xFFFFFFFF;
$l60 = ($l0 + 192) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t170 = !__ltu64($l73, $l64);
if ($t170) { break 6; }
$l48 = ($l73 & 0xFFFFFFFF);
$l59 = $l73;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t171 = ($l64 === $l59);
if ($t171) { break 7; }
do {
$t172 = __loadI64($l0 + 208);
$l45 = $t172;
$t173 = __loadI64($l0 + 200);
$l61 = (int)(($l45 < -6917529027641081856));
$l74 = ($l61) ? ((__shru64($l45, 56)) & 31) : $t173;
$t174 = !__ltu64($l59, $l74);
if ($t174) { break 1; }
do {
do {
$t175 = __loadI32($l60);
$l55 = ($l61) ? $l60 : $t175;
$l4 = ($l55 + $l48) & 0xFFFFFFFF;
$t176 = __loadI328U($l4);
$l61 = $t176;
$t177 = ($l61 > 32);
if ($t177) { break 1; }
$t178 = (((__shru64(4294981120, $l61)) & 0xFFFFFFFF)) & 1;
if ($t178) { break 2; }
} while (false);
$l73 = (__ltu64($l59, $l64)) ? $l64 : $l59;
$l48 = $l4;
$l45 = $l59;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t179 = !__ltu64($l45, $l64);
if ($t179) { break 1; }
$t180 = !__ltu64($l45, $l74);
if ($t180) { break 2; }
$t181 = __loadI648U($l48);
$l75 = $t181;
$t182 = __ltu64(32, $l75);
if ($t182) { break 3; }
$t183 = (((((__shru64(4294981120, $l75)) & 0xFFFFFFFF)) & 1) === 0);
if ($t183) { break 3; }
$l73 = $l45;
} while (false);
$t184 = __ltu64($l73, $l59);
if ($t184) { break 4; }
$t185 = __ltu64($l74, $l73);
if ($t185) { break 4; }
$t186 = (__s32((__s8_32($l61 & 255))) <= __s32(4294967231));
if ($t186) { break 5; }
do {
$t187 = ($l73 === $l74);
if ($t187) { break 1; }
$t188 = __loadI328S((($l55 + (($l73 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t189 = (__s32($t188) <= __s32(4294967231));
if ($t189) { break 7; }
} while (false);
__storeI64($l43 + 264, -5764607523034234880);
__storeI32($l43 + 252, 0);
__storeI32($l43 + 248, $l4);
__storeI64($l43 + 256, __sub64($l73, $l59));
$t190 = F381::run($l72, ($l43 + 248) & 0xFFFFFFFF);
$l59 = $t190;
$t191 = (($l59 & 255) !== 1);
if ($t191) { continue 11; }
$l59 = __shru64($l59, 32);
$t192 = __loadI64($l2 + 416);
$t193 = __ltu64($l59, $t192);
if ($t193) { break 7; }
F48::run(505682281, 573);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 546);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l48 = ($l48 + 1) & 0xFFFFFFFF;
$l45 = __add64($l45, 1);
continue 1;
}
} while (false);
F48::run(505682281, 560);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 560);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 560);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t194 = __loadI32($l2 + 408);
$l48 = ($t194 + (__mul32((($l59 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t195 = __loadI32($l48);
$t196 = __loadI64((($l48 + 8) & 0xFFFFFFFF));
$l59 = $t196;
F2338::run((($l59 === 0)) ? 1298624 : $t195, $l59, $l0, $l1, $l2, $l3, $l6, $l7, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, ($l43 + 34927) & 0xFFFFFFFF);
continue 4;
} while (false);
$l48 = ($l48 + 1) & 0xFFFFFFFF;
$l59 = __add64($l59, 1);
continue 2;
} while (false);
break;
}
break;
}
F48::run(505682281, 515);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 470);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 458);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 458);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 458);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$t197 = $l54 & 1;
if ($t197) { break 1; }
$t198 = __loadI64($l1 + 152);
$t199 = !__ltu64($l56, $t198);
if ($t199) { break 3; }
$t200 = __loadI32($l1 + 144);
$t201 = __loadI32((($t200 + (($l53 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l48 = $t201;
$t202 = ($l48 === 4294967295);
if ($t202) { break 3; }
$t203 = __loadI64($l2 + 416);
$t204 = __ltu64($l48, $t203);
if ($t204) { break 2; }
F48::run(505682281, 622);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t205 = __ltu64($l56, $l63);
if ($t205) { break 1; }
F48::run(505682281, 645);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t206 = __loadI32($l0 + 216);
F831::run(($l43 + 176) & 0xFFFFFFFF, ($t206 + (__mul32($l53, 24))) & 0xFFFFFFFF);
$t207 = __loadI64($l43 + 192);
$l45 = $t207;
__storeI64($l43 + 34912, $l45);
$t208 = __loadI64($l43 + 184);
__storeI64($l43 + 34904, $t208);
$t209 = __loadI64($l43 + 176);
__storeI64($l43 + 34896, $t209);
$t210 = F381::run(($l2 + 256) & 0xFFFFFFFF, ($l43 + 34896) & 0xFFFFFFFF);
$l59 = $t210;
do {
$t211 = ($l45 < 1);
if ($t211) { break 1; }
F64::run(($l43 + 34896) & 0xFFFFFFFF);
} while (false);
$t212 = (($l59 & 255) !== 1);
if ($t212) { break 2; }
$l59 = __shru64($l59, 32);
$t213 = __loadI64($l2 + 416);
$t214 = !__ltu64($l59, $t213);
if ($t214) { break 3; }
$l48 = ($l59 & 0xFFFFFFFF);
} while (false);
$t215 = __loadI32($l2 + 408);
$l48 = ($t215 + (__mul32($l48, 24))) & 0xFFFFFFFF;
$t216 = __loadI32($l48);
$t217 = __loadI64((($l48 + 8) & 0xFFFFFFFF));
$l59 = $t217;
F2338::run((($l59 === 0)) ? 1298624 : $t216, $l59, $l0, $l1, $l2, $l3, $l6, $l7, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, ($l43 + 34927) & 0xFFFFFFFF);
} while (false);
do {
$t218 = __loadI64((($l2 + 440) & 0xFFFFFFFF));
$l59 = $t218;
$t219 = ($l59 === 0);
if ($t219) { break 1; }
$t220 = __loadI32($l2 + 432);
F2338::run($t220, $l59, $l0, $l1, $l2, $l3, $l6, $l7, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, ($l43 + 34927) & 0xFFFFFFFF);
} while (false);
$t221 = __loadI32($l1 + 224);
F1568::run(($l43 + 34872) & 0xFFFFFFFF, $l0, $l3, $t221);
do {
$t222 = __loadI64($l43 + 34888);
$l56 = $t222;
$t223 = __loadI328U($l43 + 34872);
$l72 = $t223;
$l75 = ($l72) ? $l56 : 0;
$t224 = __loadI64($l43 + 34880);
$l76 = $t224;
$l74 = ($l72) ? $l76 : 0;
$t225 = __ltu64($l75, $l74);
if ($t225) { break 1; }
$t226 = __loadI64($l0 + 208);
$l59 = $t226;
$t227 = __loadI64($l0 + 200);
$l48 = (int)(($l59 < -6917529027641081856));
$l73 = ($l48) ? ((__shru64($l59, 56)) & 31) : $t227;
$t228 = !__ltu64($l73, $l75);
if ($t228) { break 3; }
} while (false);
F48::run(505682281, 717);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 659);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t229 = __loadI32($l0 + 192);
$l6 = ($l48) ? (($l0 + 192) & 0xFFFFFFFF) : $t229;
do {
do {
do {
do {
do {
$t230 = ($l74 === $l73);
if ($t230) { break 1; }
$t231 = __loadI328S((($l6 + (($l74 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t232 = (__s32($t231) <= __s32(4294967231));
if ($t232) { break 2; }
} while (false);
do {
do {
$t233 = ($l75 === $l73);
if ($t233) { break 1; }
$t234 = __loadI328S((($l6 + (($l75 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t235 = (__s32($t234) <= __s32(4294967231));
if ($t235) { break 2; }
} while (false);
do {
$t236 = __loadI328U($l43 + 34927);
$l77 = $t236;
$t237 = $l77;
if ($t237) { break 1; }
$t238 = __loadI32($l2 + 384);
$l48 = $t238;
$t239 = __loadI64((($l2 + 392) & 0xFFFFFFFF));
$l59 = $t239;
F2339::run($l48, $l59, $l27);
F2339::run($l48, $l59, $l28);
} while (false);
$t240 = __loadI32($l52);
$l4 = $t240;
$t241 = __loadI3216U($l52 + 24);
$l55 = $t241;
$t242 = __loadI32($l52 + 16);
$l60 = $t242;
$t243 = ($l60 === 0);
if ($t243) { break 3; }
$t244 = __loadI32($l52 + 12);
$l61 = $t244;
$l48 = __mul32($l61, 12);
$l59 = $l60;
$l45 = $l61;
$t245 = __loadI328U($l52 + 27);
$l61 = $t245 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t246 = ($l59 === 0);
if ($t246) { break 4; }
$t247 = __loadI64($l0 + 176);
$t248 = !__ltu64($l45, $t247);
if ($t248) { break 4; }
$t249 = __loadI32($l0 + 168);
$t250 = __loadI32((($t249 + $l48) & 0xFFFFFFFF));
$l60 = $t250;
$l64 = $l60;
do {
do {
$t251 = ($l61 === 0);
if ($t251) { break 1; }
$t252 = !__ltu64($l64, $l63);
if ($t252) { break 2; }
$t253 = __loadI32($l0 + 216);
F831::run(($l43 + 152) & 0xFFFFFFFF, ($t253 + (__mul32($l60, 24))) & 0xFFFFFFFF);
__storeI64($l43 + 34968, 0);
__storeI64($l43 + 34960, 118);
__storeI32($l43 + 34956, 0);
__storeI32($l43 + 34952, 1085400);
$t254 = __loadI64($l43 + 168);
$l64 = $t254;
__storeI64($l43 + 376, $l64);
$t255 = __loadI64($l43 + 160);
$l78 = $t255;
__storeI64($l43 + 368, $l78);
$t256 = __loadI32($l43 + 156);
__storeI32($l43 + 364, $t256);
$t257 = __loadI32($l43 + 152);
$l60 = $t257;
__storeI32($l43 + 360, $l60);
do {
$t258 = F386::run(($l43 + 34952) & 0xFFFFFFFF, ($l43 + 360) & 0xFFFFFFFF);
$t259 = (($t258 & 1) === 0);
if ($t259) { break 1; }
$l79 = 1;
$t260 = ($l64 < 1);
if ($t260) { break 9; }
F64::run(($l43 + 360) & 0xFFFFFFFF);
break 9;
} while (false);
__storeI64($l43 + 34944, 0);
__storeI64($l43 + 34936, 400);
__storeI32($l43 + 34932, 0);
__storeI32($l43 + 34928, 1074350);
do {
$t261 = F386::run(($l43 + 34928) & 0xFFFFFFFF, ($l43 + 360) & 0xFFFFFFFF);
$t262 = (($t261 & 1) === 0);
if ($t262) { break 1; }
$l79 = 1;
$t263 = ($l64 < 1);
if ($t263) { break 9; }
F64::run(($l43 + 360) & 0xFFFFFFFF);
break 9;
} while (false);
do {
do {
do {
do {
$t264 = F486::run($l0, $l3, 1248264);
$t265 = (($t264 & 1) === 0);
if ($t265) { break 1; }
$l80 = 0;
$l79 = (int)(($l64 < -6917529027641081856));
$l78 = __add64((($l79) ? ((__shru64($l64, 56)) & 31) : $l78), -5);
$t266 = __ltu64(1, $l78);
if ($t266) { break 4; }
$l60 = ($l79) ? (($l43 + 360) & 0xFFFFFFFF) : $l60;
$t267 = ($l78 & 0xFFFFFFFF);
if ($t267 === 0) { break 2; } elseif ($t267 === 1) { break 3; } else { break 2; }
} while (false);
$t268 = ($l64 < 1);
if ($t268) { break 5; }
F64::run(($l43 + 360) & 0xFFFFFFFF);
break 5;
} while (false);
$t269 = F21::run($l60, 1056482, 5);
$t270 = $t269;
if ($t270) { break 2; }
$l79 = 1;
$t271 = ($l64 < 1);
if ($t271) { break 10; }
F64::run(($l43 + 360) & 0xFFFFFFFF);
break 10;
} while (false);
$t272 = F21::run($l60, 1051721, 6);
$l80 = (int)(($t272 === 0));
} while (false);
do {
$t273 = ($l64 < 1);
if ($t273) { break 1; }
F64::run(($l43 + 360) & 0xFFFFFFFF);
} while (false);
$t274 = ($l80 === 0);
if ($t274) { break 2; }
break 7;
} while (false);
$t275 = __loadI64($l1 + 128);
$t276 = !__ltu64($l64, $t275);
if ($t276) { break 1; }
$t277 = __loadI32($l1 + 120);
$t278 = __loadI328U((($t277 + $l60) & 0xFFFFFFFF));
$t279 = $t278;
if ($t279) { break 6; }
} while (false);
$l59 = __add64($l59, -1);
$l48 = ($l48 + 12) & 0xFFFFFFFF;
$l45 = __add64($l45, 1);
continue 1;
}
} while (false);
F52::run(505682281, 717);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 717);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t280 = __loadI3216U($l1 + 230);
$t281 = ($l55 === $t280);
if ($t281) { break 1; }
$l79 = 1;
$t282 = F2101::run($l0, $l3);
$t283 = $t282 & 1;
if ($t283) { break 2; }
do {
do {
do {
do {
$t284 = __loadI328U($l1 + 236);
$t285 = ($t284 !== 1);
if ($t285) { break 1; }
$t286 = !__ltu64($l55, $l63);
if ($t286) { break 2; }
$t287 = __loadI32($l0 + 216);
$l81 = $t287;
do {
$t288 = __loadI3216U($l1 + 232);
$l82 = (int)(($l55 === $t288));
$t289 = $l82;
if ($t289) { break 1; }
$t290 = __loadI3216U($l1 + 234);
$t291 = ($l55 === $t290);
if ($t291) { break 1; }
$l48 = ($l81 + (__mul32($l55, 24))) & 0xFFFFFFFF;
$t292 = __loadI64($l48 + 16);
$l59 = $t292;
$t293 = __loadI64($l48 + 8);
$l60 = (int)(($l59 < -6917529027641081856));
$l59 = __add64((($l60) ? ((__shru64($l59, 56)) & 31) : $t293), -2);
$t294 = __ltu64(3, $l59);
if ($t294) { break 2; }
$t295 = __loadI32($l48);
$l48 = ($l60) ? $l48 : $t295;
do {
do {
$t296 = ($l59 & 0xFFFFFFFF);
if ($t296 === 0) { break 1; } elseif ($t296 === 1) { break 4; } elseif ($t296 === 2) { break 4; } elseif ($t296 === 3) { break 2; } else { break 1; }
} while (false);
$t297 = __loadI6416U($l48);
$t298 = ($t297 === 29300);
if ($t298) { break 2; }
break 3;
} while (false);
$t299 = __loadI6432U((($l48 + 1) & 0xFFFFFFFF));
$t300 = __loadI6432U($l48);
$l59 = ($t299 << (32 & 63)) | $t300;
$t301 = ($l59 === 7233173975518767220);
if ($t301) { break 1; }
$t302 = ($l59 === 8747238844642845300);
if ($t302) { break 1; }
$t303 = ($l59 !== 8390047116561442420);
if ($t303) { break 2; }
} while (false);
$l61 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l60 = $l4;
$t304 = ($l60 === 4294967295);
if ($t304) { break 2; }
$t305 = ($l61 > 3);
if ($t305) { break 2; }
$t306 = !__ltu64($l60, $l46);
if ($t306) { break 4; }
$l48 = ($l51 + (__mul32($l60, 28))) & 0xFFFFFFFF;
$t307 = __loadI328U($l48 + 26);
$t308 = ($t307 !== 1);
if ($t308) { break 2; }
$t309 = __loadI3216U($l48 + 24);
$l80 = $t309;
$t310 = !__ltu64($l80, $l63);
if ($t310) { break 5; }
$t311 = __loadI32($l48 + 16);
$l83 = $t311;
$t312 = __loadI32($l48);
$l4 = $t312;
$l48 = ($l81 + (__mul32($l80, 24))) & 0xFFFFFFFF;
$t313 = __loadI32($l48);
$t314 = __loadI64($l48 + 16);
$l59 = $t314;
$l79 = (int)(($l59 < -6917529027641081856));
$l80 = ($l79) ? $l48 : $t313;
$t315 = __loadI64($l48 + 8);
$l59 = ($l79) ? ((__shru64($l59, 56)) & 31) : $t315;
do {
do {
do {
do {
do {
$t316 = $l82;
if ($t316) { break 1; }
$t317 = __loadI3216U($l1 + 234);
$t318 = ($l55 !== $t317);
if ($t318) { break 2; }
} while (false);
$l45 = __add64($l59, -2);
$t319 = __ltu64(3, $l45);
if ($t319) { break 3; }
do {
do {
do {
$t320 = ($l45 & 0xFFFFFFFF);
if ($t320 === 0) { break 1; } elseif ($t320 === 1) { break 6; } elseif ($t320 === 2) { break 6; } elseif ($t320 === 3) { break 2; } else { break 1; }
} while (false);
$t321 = __loadI6416U($l80);
$t322 = ($t321 === 29300);
if ($t322) { break 2; }
break 5;
} while (false);
$t323 = __loadI6432U((($l80 + 1) & 0xFFFFFFFF));
$t324 = __loadI6432U($l80);
$l45 = ($t323 << (32 & 63)) | $t324;
$t325 = ($l45 === 7233173975518767220);
if ($t325) { break 1; }
$t326 = ($l45 === 8747238844642845300);
if ($t326) { break 1; }
$t327 = ($l45 !== 8390047116561442420);
if ($t327) { break 3; }
} while (false);
$t328 = ($l83 === 0);
if ($t328) { break 1; }
$l79 = 1;
$t329 = F1334::run($l0, $l60, 1234912);
$t330 = $t329 & 1;
if ($t330) { break 11; }
} while (false);
$t331 = ($l59 !== 5);
if ($t331) { break 2; }
} while (false);
$t332 = F21::run($l80, 1058726, 5);
$t333 = ($t332 === 0);
if ($t333) { break 2; }
} while (false);
$l61 = ($l61 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t334 = ($l83 === 0);
if ($t334) { break 1; }
$l79 = 1;
$t335 = F1334::run($l0, $l60, 1234816);
$t336 = $t335 & 1;
if ($t336) { break 6; }
$l79 = 1;
$t337 = F1334::run($l0, $l60, 1241032);
$t338 = $t337 & 1;
if ($t338) { break 6; }
$l79 = 1;
$t339 = F1334::run($l0, $l60, 1234792);
$t340 = $t339 & 1;
if ($t340) { break 6; }
} while (false);
$l79 = 0;
break 5;
} while (false);
F48::run(414118551, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(414118551, 180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(414118551, 195);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l79 = 1;
} while (false);
$l64 = __sub64($l75, $l74);
$l83 = ($l6 + (($l74 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l51 = 0;
$l1 = 0;
do {
$t341 = ($l7 !== 0);
if ($t341) { break 1; }
__storeI64($l43 + 240, -5764607523034234880);
__storeI64($l43 + 232, $l64);
$l51 = 0;
__storeI32($l43 + 228, 0);
__storeI32($l43 + 224, $l83);
do {
$t342 = F344::run(($l43 + 224) & 0xFFFFFFFF, 1240624);
$t343 = ($l79 | $t342) & 1;
if ($t343) { break 1; }
$t344 = __loadI64($l27 + 8);
$t345 = ($t344 !== 0);
if ($t345) { break 1; }
$t346 = __loadI64($l28 + 8);
$t347 = ($t346 !== 0);
if ($t347) { break 1; }
$t348 = __loadI64($l29 + 8);
$t349 = ($t348 !== 0);
if ($t349) { break 1; }
$l1 = 0;
$t350 = __loadI64($l30 + 8);
$t351 = ($t350 !== 0);
if ($t351) { break 2; }
$l51 = 0;
$l1 = 0;
$t352 = __loadI64($l31 + 8);
$t353 = (($l77 | ($l54 & 1)) | ((int)(($t352 !== 0)))) | $l50;
if ($t353) { break 2; }
$t354 = __loadI64($l26 + 8);
$l7 = $t354;
$l59 = $l7 ^ (__mul64(((__mul64(($l62 ^ -3750763034362895579), 1099511628211)) ^ $l5), 1099511628211));
$l45 = $l7;
$t355 = __loadI32($l26);
$l77 = (($l7 === 0)) ? 1298624 : $t355;
$l48 = $l77;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l59 = __mul64($l59, 1099511628211);
do {
$t356 = ($l45 !== 0);
if ($t356) { break 1; }
$l45 = $l75;
$l48 = $l83;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t357 = ($l74 === $l45);
if ($t357) { break 2; }
$l45 = __add64($l45, -1);
$t358 = __loadI648U($l48);
$l59 = __mul64(($l59 ^ $t358), 1099511628211);
$l48 = ($l48 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l51 = (((__shru64($l59, 32)) ^ $l59) & 0xFFFFFFFF);
F548::run(($l43 + 136) & 0xFFFFFFFF, $l22, $l51);
$t359 = __loadI64($l43 + 136);
$l59 = $t359;
$l48 = ((($l59 & 255) === 0)) ? 4294967295 : (((__shru64($l59, 32)) & 0xFFFFFFFF));
$l45 = __add64($l7, 1);
$l81 = ($l64 & 0xFFFFFFFF);
$t360 = __loadI32($l23 + 8);
$l1 = $t360;
$t361 = __loadI32($l23);
$l80 = $t361;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t362 = ($l48 !== 4294967295);
if ($t362) { break 1; }
$l1 = 1;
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
$t363 = ($l48 >= $l1);
if ($t363) { break 1; }
$l55 = ($l80 + (($l48 << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t364 = __loadI32($l55 + 48);
$t365 = ($t364 !== $l62);
if ($t365) { break 8; }
$t366 = __loadI32($l55 + 52);
$t367 = ($t366 !== $l5);
if ($t367) { break 8; }
$t368 = __loadI64((($l55 + 8) & 0xFFFFFFFF));
$l59 = $t368;
$t369 = ($l59 !== $l7);
if ($t369) { break 8; }
$t370 = __loadI32($l55);
$l48 = (($l59 === 0)) ? 1298624 : $t370;
$l59 = $l45;
$l60 = $l77;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l59 = __add64($l59, -1);
$t371 = ($l59 === 0);
if ($t371) { break 2; }
$t372 = __loadI32($l60);
$l61 = $t372;
$t373 = __loadI32($l48);
$l4 = $t373;
$l48 = ($l48 + 4) & 0xFFFFFFFF;
$l60 = ($l60 + 4) & 0xFFFFFFFF;
$t374 = ($l4 === $l61);
if ($t374) { continue 1; }
break 10;
}
} while (false);
$t375 = __loadI64((($l55 + 40) & 0xFFFFFFFF));
$l59 = $t375;
$t376 = __loadI64((($l55 + 32) & 0xFFFFFFFF));
$l48 = (int)(($l59 < -6917529027641081856));
$t377 = ((($l48) ? ((__shru64($l59, 56)) & 31) : $t376) !== $l64);
if ($t377) { break 8; }
do {
$t378 = ($l75 === $l74);
if ($t378) { break 1; }
$l60 = ($l55 + 24) & 0xFFFFFFFF;
$t379 = __loadI32($l60);
$t380 = F21::run(($l48) ? $l60 : $t379, $l83, $l81);
$t381 = $t380;
if ($t381) { break 9; }
} while (false);
$t382 = !__ltu64($l47, $l44);
if ($t382) { break 2; }
$t383 = __loadI32((($l55 + 56) & 0xFFFFFFFF));
$l2 = $t383;
do {
$t384 = __loadI64($l13 + 16);
$t385 = ($t384 !== 0);
if ($t385) { break 1; }
__storeI64($l43 + 376, 0);
__storeI64($l43 + 368, $l44);
__storeI32($l43 + 364, 0);
__storeI32($l43 + 360, $l49);
F530::run(($l43 + 360) & 0xFFFFFFFF, $l44, $l44, 1011364563);
$t386 = __loadI32($l43 + 360);
$l49 = $t386;
$t387 = __loadI64($l43 + 368);
$l59 = $t387;
$t388 = __loadI64($l43 + 376);
__storeI64($l13 + 16, $t388);
__storeI64($l13 + 8, $l59);
__storeI32($l13 + 4, 0);
__storeI32($l13, $l49);
} while (false);
__storeI32((($l49 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
$l61 = 0;
$t389 = ($l71 === 0);
if ($t389) { break 14; }
$t390 = __ltu64($l67, $l68);
if ($t390) { break 3; }
$t391 = __ltu64($l73, $l67);
if ($t391) { break 3; }
do {
$t392 = ($l68 === $l73);
if ($t392) { break 1; }
$t393 = __loadI328S((($l6 + (($l68 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t394 = (__s32($t393) <= __s32(4294967231));
if ($t394) { break 5; }
} while (false);
do {
$t395 = ($l67 === $l73);
if ($t395) { break 1; }
$t396 = __loadI328S((($l6 + (($l67 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t397 = (__s32($t396) <= __s32(4294967231));
if ($t397) { break 6; }
} while (false);
F645::run(($l43 + 112) & 0xFFFFFFFF, ($l6 + (($l68 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l67, $l68), 1011364563);
$t398 = __loadI64($l24 + 8);
$l64 = $t398;
$t399 = !__ltu64($l70, $l64);
if ($t399) { break 6; }
$t400 = __loadI32((($l55 + 56) & 0xFFFFFFFF));
$l48 = $t400;
$t401 = __loadI64($l43 + 128);
$l59 = $t401;
$t402 = __loadI64($l43 + 120);
$l45 = $t402;
$t403 = __loadI32($l43 + 116);
$l60 = $t403;
$t404 = __loadI32($l43 + 112);
$l34 = $t404;
do {
$t405 = __loadI32($l24);
$l0 = $t405;
$l4 = ($l70 & 0xFFFFFFFF);
$t406 = __loadI32((($l0 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t406;
$t407 = ($l2 !== 4294967295);
if ($t407) { break 1; }
$t408 = __loadI32($l25 + 8);
$l35 = $t408;
$t409 = F74::run($l25, 48, 1011364563);
$l2 = $t409;
__storeI328($l2 + 44, $l65);
__storeI3216($l2 + 42, $l69);
__storeI3216($l2 + 40, $l53);
__storeI32($l2 + 36, $l48);
__storeI32($l2 + 32, $l5);
__storeI32($l2 + 28, $l66);
__storeI32($l2 + 24, $l62);
__storeI64($l2 + 16, $l59);
__storeI64($l2 + 8, $l45);
__storeI32($l2 + 4, $l60);
__storeI32($l2, $l34);
do {
$t410 = __loadI64($l24 + 16);
$t411 = (((int)(($t410 === 0))) === 0);
if ($t411) { break 1; }
__storeI64($l43 + 376, 0);
__storeI64($l43 + 368, $l64);
__storeI32($l43 + 364, 0);
__storeI32($l43 + 360, $l0);
F530::run(($l43 + 360) & 0xFFFFFFFF, $l64, $l64, 1011364563);
$t412 = __loadI32($l43 + 360);
$l0 = $t412;
$t413 = __loadI64($l43 + 368);
$l59 = $t413;
$t414 = __loadI64($l43 + 376);
__storeI64($l24 + 16, $t414);
__storeI64($l24 + 8, $l59);
__storeI32($l24 + 4, 0);
__storeI32($l24, $l0);
} while (false);
__storeI32((($l0 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l35);
break 15;
} while (false);
$t415 = __loadI64($l25 + 8);
$l64 = $t415;
$t416 = !__ltu64($l2, $l64);
if ($t416) { break 7; }
$t417 = __loadI32($l25);
$l0 = $t417;
do {
$t418 = __loadI64($l25 + 16);
$t419 = ($t418 !== 0);
if ($t419) { break 1; }
__storeI64($l43 + 376, 0);
__storeI64($l43 + 368, $l64);
__storeI32($l43 + 364, 0);
__storeI32($l43 + 360, $l0);
F2340::run(($l43 + 360) & 0xFFFFFFFF, $l64, $l64);
$t420 = __loadI32($l43 + 360);
$l0 = $t420;
$t421 = __loadI64($l43 + 368);
$l64 = $t421;
$t422 = __loadI64($l43 + 376);
__storeI64($l25 + 16, $t422);
__storeI64($l25 + 8, $l64);
__storeI32($l25 + 4, 0);
__storeI32($l25, $l0);
} while (false);
$l2 = ($l0 + (__mul32($l2, 48))) & 0xFFFFFFFF;
F64::run($l2);
__storeI328($l2 + 44, $l65);
__storeI3216($l2 + 42, $l69);
__storeI3216($l2 + 40, $l53);
__storeI32($l2 + 36, $l48);
__storeI32($l2 + 32, $l5);
__storeI32($l2 + 28, $l66);
__storeI32($l2 + 24, $l62);
__storeI64($l2 + 16, $l59);
__storeI64($l2 + 8, $l45);
__storeI32($l2 + 4, $l60);
__storeI32($l2, $l34);
break 14;
} while (false);
F48::run(505682281, 817);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 843);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 854);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 854);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 854);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 875);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 882);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t423 = __loadI32((($l55 + 60) & 0xFFFFFFFF));
$l48 = $t423;
continue 1;
}
} while (false);
$l45 = __add64($l45, -1);
$t424 = __loadI6432U($l48);
$l59 = $l59 ^ $t424;
$l48 = ($l48 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l1 = 0;
} while (false);
F2341::run($l34);
F2341::run($l35);
F2341::run($l36);
F2341::run($l37);
F2341::run($l38);
F2341::run($l39);
F2341::run($l40);
F2341::run($l41);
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
$t425 = __loadI64($l12 + 264);
$t426 = !__ltu64($l62, $t425);
if ($t426) { break 1; }
$t427 = __loadI32($l12 + 256);
__copy($__bloodpdfEngineM, ($l43 + 31744) & 0xFFFFFFFF, ($t427 + (__mul32($l62, 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l43 + 31744) & 0xFFFFFFFF);
F966::run(($l43 + 28616) & 0xFFFFFFFF, ($l43 + 31744) & 0xFFFFFFFF);
do {
$t428 = ($l79 === 0);
if ($t428) { break 1; }
F2100::run($l0, $l3, ($l43 + 28616) & 0xFFFFFFFF, $l34);
} while (false);
$t429 = __loadI32($l26);
$l48 = $t429;
$t430 = __loadI64($l26 + 8);
$l59 = $t430;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t431 = ($l59 === 0);
if ($t431) { break 2; }
$t432 = __loadI64($l2 + 392);
$t433 = __loadI32($l48);
$l60 = $t433;
$t434 = !__ltu64($l60, $t432);
if ($t434) { break 4; }
$t435 = __loadI32($l2 + 384);
F1663::run($l34, ($t435 + (__mul32($l60, 144))) & 0xFFFFFFFF);
$l59 = __add64($l59, -1);
$l48 = ($l48 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t436 = __loadI32($l27);
$l48 = $t436;
$t437 = __loadI64($l27 + 8);
$l59 = $t437;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t438 = ($l59 === 0);
if ($t438) { break 2; }
$t439 = __loadI64($l2 + 392);
$t440 = __loadI32($l48);
$l60 = $t440;
$t441 = !__ltu64($l60, $t439);
if ($t441) { break 5; }
$t442 = __loadI32($l2 + 384);
F1663::run($l35, ($t442 + (__mul32($l60, 144))) & 0xFFFFFFFF);
$l59 = __add64($l59, -1);
$l48 = ($l48 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t443 = __loadI32($l28);
$l48 = $t443;
$t444 = __loadI64($l28 + 8);
$l59 = $t444;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t445 = ($l59 === 0);
if ($t445) { break 2; }
$t446 = __loadI64($l2 + 392);
$t447 = __loadI32($l48);
$l60 = $t447;
$t448 = !__ltu64($l60, $t446);
if ($t448) { break 6; }
$t449 = __loadI32($l2 + 384);
F1663::run($l36, ($t449 + (__mul32($l60, 144))) & 0xFFFFFFFF);
$l59 = __add64($l59, -1);
$l48 = ($l48 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t450 = __loadI32($l29);
$l48 = $t450;
$t451 = __loadI64($l29 + 8);
$l59 = $t451;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t452 = ($l59 === 0);
if ($t452) { break 2; }
$t453 = __loadI64($l2 + 392);
$t454 = __loadI32($l48);
$l60 = $t454;
$t455 = !__ltu64($l60, $t453);
if ($t455) { break 7; }
$t456 = __loadI32($l2 + 384);
F1663::run($l37, ($t456 + (__mul32($l60, 144))) & 0xFFFFFFFF);
$l59 = __add64($l59, -1);
$l48 = ($l48 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t457 = __loadI32($l30);
$l48 = $t457;
$t458 = __loadI64($l30 + 8);
$l59 = $t458;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t459 = ($l59 === 0);
if ($t459) { break 2; }
$t460 = __loadI64($l2 + 392);
$t461 = __loadI32($l48);
$l60 = $t461;
$t462 = !__ltu64($l60, $t460);
if ($t462) { break 8; }
$t463 = __loadI32($l2 + 384);
F1663::run($l38, ($t463 + (__mul32($l60, 144))) & 0xFFFFFFFF);
$l59 = __add64($l59, -1);
$l48 = ($l48 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t464 = __loadI32($l31);
$l48 = $t464;
$t465 = __loadI64($l31 + 8);
$l59 = $t465;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t466 = ($l59 === 0);
if ($t466) { break 2; }
$t467 = __loadI64($l2 + 392);
$t468 = __loadI32($l48);
$l60 = $t468;
$t469 = !__ltu64($l60, $t467);
if ($t469) { break 9; }
$t470 = __loadI32($l2 + 384);
F1663::run($l39, ($t470 + (__mul32($l60, 144))) & 0xFFFFFFFF);
$l59 = __add64($l59, -1);
$l48 = ($l48 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t471 = ($l72 !== 1);
if ($t471) { break 1; }
$t472 = !__ltu64($l76, $l56);
if ($t472) { break 1; }
$t473 = __ltu64($l73, $l56);
if ($t473) { break 9; }
$l48 = ($l6 + (($l76 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t474 = __loadI328S($l48);
$t475 = (__s32($t474) <= __s32(4294967231));
if ($t475) { break 10; }
do {
$t476 = ($l56 === $l73);
if ($t476) { break 1; }
$t477 = __loadI328S((($l6 + (($l56 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t478 = (__s32($t477) <= __s32(4294967231));
if ($t478) { break 12; }
} while (false);
__storeI64($l43 + 216, -5764607523034234880);
__storeI32($l43 + 204, 0);
__storeI32($l43 + 200, $l48);
__storeI64($l43 + 208, __sub64($l56, $l76));
F2300::run(($l43 + 28592) & 0xFFFFFFFF, ($l43 + 200) & 0xFFFFFFFF);
$l60 = ($l43 + 28560) & 0xFFFFFFFF;
$t479 = __loadI64($l43 + 28600);
$l74 = $t479;
$l59 = $l74;
$t480 = __loadI32($l43 + 28592);
$l27 = $t480;
$l61 = $l27;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t481 = ($l59 === 0);
if ($t481) { break 2; }
__copy($__bloodpdfEngineM, ($l43 + 28536) & 0xFFFFFFFF, $l61, 56);
F1643::run(($l43 + 28536) & 0xFFFFFFFF);
$t482 = __loadI328U($l43 + 28584);
$l55 = $t482;
$t483 = F283::run($l34, 80, 1011364563);
$l48 = $t483;
__storeI328($l48 + 72, ($l55) ? 5 : 3);
$t484 = __loadI64($l43 + 28552);
__storeI64($l48 + 16, $t484);
$t485 = __loadI64($l43 + 28544);
__storeI64($l48 + 8, $t485);
$t486 = __loadI64($l43 + 28536);
__storeI64($l48, $t486);
$t487 = __loadI64($l60);
$l45 = $t487;
__storeI64($l60, 0);
__storeI64($l48 + 24, $l45);
$t488 = __loadI64($l60 + 8);
$l45 = $t488;
__storeI64($l60 + 8, 0);
__storeI64($l48 + 32, $l45);
$t489 = __loadI64($l60 + 16);
$l45 = $t489;
__storeI64($l60 + 16, 0);
__storeI64($l48 + 40, $l45);
__storeI64($l43 + 28536, 0);
__storeI64($l43 + 28544, 0);
__storeI64($l43 + 28552, 0);
__storeI32($l48 + 64, 0);
__storeI64($l48 + 56, 0);
__storeI64($l48 + 48, 0);
__storeI32($l48 + 68, $l4);
$t490 = __loadI64($l34 + 8);
__storeI64($l34 + 8, __add64($t490, 1));
$l59 = __add64($l59, -1);
$l61 = ($l61 + 56) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t491 = __loadI64($l43 + 28608);
F254::run($l27, $l74, $t491);
} while (false);
__copy($__bloodpdfEngineM, ($l43 + 25408) & 0xFFFFFFFF, ($l43 + 28616) & 0xFFFFFFFF, 3128);
__storeI64($l43 + 25400, 0);
__storeI64($l43 + 25392, 0);
__storeI64($l43 + 25384, 0);
$t492 = __loadF64($l8);
$l84 = $t492;
$t493 = __loadF64($l9);
$l85 = $t493;
$t494 = F1665::run(($l43 + 25408) & 0xFFFFFFFF, ($l43 + 31744) & 0xFFFFFFFF, $l34, $l0, $l3, $l21, $l84, $l85, $l10, $l11, $l58, $l57, ($l43 + 25384) & 0xFFFFFFFF, $l54, $l42);
$l61 = $t494;
do {
do {
$t495 = __loadI64($l43 + 25392);
$t496 = ($t495 === 0);
if ($t496) { break 1; }
F708::run($l12, $l3, ($l43 + 25384) & 0xFFFFFFFF);
break 2;
} while (false);
$t497 = __loadI32($l43 + 25384);
$t498 = __loadI64($l43 + 25400);
F326::run($t497, 0, $t498);
} while (false);
do {
$t499 = ($l50 === 0);
if ($t499) { break 1; }
do {
do {
$t500 = __loadI328U($l43 + 28458);
$t501 = ($t500 !== 1);
if ($t501) { break 1; }
$t502 = __loadF64($l43 + 28216);
$l86 = $t502;
$t503 = __loadF64($l43 + 28224);
$l87 = $l86 * $t503;
break 2;
} while (false);
$t504 = __loadF64($l43 + 28216);
$l86 = $t504;
$t505 = __loadF64($l43 + 28224);
$l87 = $t505;
} while (false);
do {
$t506 = ($l87 != $l85);
if ($t506) { break 1; }
$t507 = ($l86 == $l84);
if ($t507) { break 2; }
} while (false);
__storeF64($l9, $l87);
__storeF64($l8, $l86);
F625::run($l22);
__fill($__bloodpdfEngineM, $l22, 0, 128);
$t508 = __loadI32($l23);
$t509 = __loadI64($l23 + 8);
$t510 = __loadI64($l23 + 16);
F1750::run($t508, $t509, $t510);
__storeI64($l23 + 16, 0);
__storeI64($l23 + 8, 0);
__storeI64($l23, 0);
$t511 = __loadI64($l24 + 8);
$l45 = $t511;
$t512 = __loadI32($l24);
$l60 = $t512;
$l48 = 0;
$l59 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t513 = ($l59 === 64);
if ($t513) { break 2; }
$t514 = !__ltu64($l59, $l45);
if ($t514) { break 14; }
do {
$t515 = __loadI64($l24 + 16);
$t516 = ($t515 !== 0);
if ($t516) { break 1; }
__storeI64($l43 + 376, 0);
__storeI64($l43 + 368, $l45);
__storeI32($l43 + 364, 0);
__storeI32($l43 + 360, $l60);
F530::run(($l43 + 360) & 0xFFFFFFFF, $l45, $l45, 1011364563);
$t517 = __loadI32($l43 + 360);
$l60 = $t517;
$t518 = __loadI64($l43 + 368);
$l45 = $t518;
$t519 = __loadI64($l43 + 376);
__storeI64($l24 + 16, $t519);
__storeI64($l24 + 8, $l45);
__storeI32($l24 + 4, 0);
__storeI32($l24, $l60);
} while (false);
__storeI32((($l60 + $l48) & 0xFFFFFFFF), 4294967295);
$l59 = __add64($l59, 1);
$l48 = ($l48 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F171::run($l25);
} while (false);
$t520 = F1976::run(($l43 + 31744) & 0xFFFFFFFF, $l62, ($l43 + 25408) & 0xFFFFFFFF);
__storeI32($l43 + 28396, $t520);
__copy($__bloodpdfEngineM, ($l43 + 360) & 0xFFFFFFFF, ($l43 + 25408) & 0xFFFFFFFF, 3128);
$t521 = F139::run($l12, ($l43 + 360) & 0xFFFFFFFF);
$l34 = $t521;
$t522 = __loadI64($l13 + 8);
$l59 = $t522;
$t523 = !__ltu64($l47, $l59);
if ($t523) { break 12; }
$t524 = __loadI32($l13);
$l48 = $t524;
do {
$t525 = __loadI64($l13 + 16);
$t526 = ($t525 !== 0);
if ($t526) { break 1; }
__storeI64($l43 + 376, 0);
__storeI64($l43 + 368, $l59);
__storeI32($l43 + 364, 0);
__storeI32($l43 + 360, $l48);
F530::run(($l43 + 360) & 0xFFFFFFFF, $l59, $l59, 1011364563);
$t527 = __loadI32($l43 + 360);
$l48 = $t527;
$t528 = __loadI64($l43 + 368);
$l59 = $t528;
$t529 = __loadI64($l43 + 376);
__storeI64($l13 + 16, $t529);
__storeI64($l13 + 8, $l59);
__storeI32($l13 + 4, 0);
__storeI32($l13, $l48);
} while (false);
__storeI32((($l48 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l34);
do {
$t530 = __loadI64($l35 + 8);
$t531 = ($t530 === 0);
if ($t531) { break 1; }
$t532 = __loadI64($l12 + 264);
$t533 = !__ltu64($l34, $t532);
if ($t533) { break 14; }
$t534 = __loadI32($l12 + 256);
$l48 = ($t534 + (__mul32($l34, 3128))) & 0xFFFFFFFF;
F966::run(($l43 + 22256) & 0xFFFFFFFF, $l48);
$t535 = __loadF64($l8);
$t536 = __loadF64($l9);
F2342::run(($l43 + 22256) & 0xFFFFFFFF, $l48, $l35, $l0, $l3, $l21, $t535, $t536, $l10, $l11, $l58, $l57, $l42);
do {
$t537 = __loadI328U($l43 + 25342);
$t538 = ($t537 !== 1);
if ($t538) { break 1; }
$t539 = F1976::run($l48, $l34, ($l43 + 22256) & 0xFFFFFFFF);
__storeI32($l43 + 25244, $t539);
__copy($__bloodpdfEngineM, ($l43 + 360) & 0xFFFFFFFF, ($l43 + 22256) & 0xFFFFFFFF, 3128);
$t540 = F139::run($l12, ($l43 + 360) & 0xFFFFFFFF);
F294::run($l14, $l3, $t540);
break 2;
} while (false);
F807::run(($l43 + 22256) & 0xFFFFFFFF);
} while (false);
do {
$t541 = __loadI64($l36 + 8);
$t542 = ($t541 === 0);
if ($t542) { break 1; }
$t543 = __loadI64($l12 + 264);
$t544 = !__ltu64($l34, $t543);
if ($t544) { break 15; }
$t545 = __loadI32($l12 + 256);
$l48 = ($t545 + (__mul32($l34, 3128))) & 0xFFFFFFFF;
F966::run(($l43 + 19128) & 0xFFFFFFFF, $l48);
$t546 = __loadF64($l8);
$t547 = __loadF64($l9);
F2342::run(($l43 + 19128) & 0xFFFFFFFF, $l48, $l36, $l0, $l3, $l21, $t546, $t547, $l10, $l11, $l58, $l57, $l42);
do {
$t548 = __loadI328U($l43 + 22214);
$t549 = ($t548 !== 1);
if ($t549) { break 1; }
$t550 = F1976::run($l48, $l34, ($l43 + 19128) & 0xFFFFFFFF);
__storeI32($l43 + 22116, $t550);
__copy($__bloodpdfEngineM, ($l43 + 360) & 0xFFFFFFFF, ($l43 + 19128) & 0xFFFFFFFF, 3128);
$t551 = F139::run($l12, ($l43 + 360) & 0xFFFFFFFF);
F294::run($l15, $l3, $t551);
break 2;
} while (false);
F807::run(($l43 + 19128) & 0xFFFFFFFF);
} while (false);
do {
$t552 = __loadI64($l37 + 8);
$t553 = ($t552 === 0);
if ($t553) { break 1; }
$t554 = __loadI64($l12 + 264);
$t555 = !__ltu64($l34, $t554);
if ($t555) { break 16; }
$t556 = __loadI32($l12 + 256);
$l48 = ($t556 + (__mul32($l34, 3128))) & 0xFFFFFFFF;
F966::run(($l43 + 16000) & 0xFFFFFFFF, $l48);
$t557 = __loadF64($l8);
$t558 = __loadF64($l9);
F2342::run(($l43 + 16000) & 0xFFFFFFFF, $l48, $l37, $l0, $l3, $l21, $t557, $t558, $l10, $l11, $l58, $l57, $l42);
__copy($__bloodpdfEngineM, ($l43 + 360) & 0xFFFFFFFF, ($l43 + 16000) & 0xFFFFFFFF, 3128);
$t559 = F139::run($l12, ($l43 + 360) & 0xFFFFFFFF);
F294::run($l16, $l3, $t559);
} while (false);
do {
$t560 = __loadI64($l38 + 8);
$t561 = ($t560 === 0);
if ($t561) { break 1; }
$t562 = __loadI64($l12 + 264);
$t563 = !__ltu64($l34, $t562);
if ($t563) { break 17; }
$t564 = __loadI32($l12 + 256);
$l48 = ($t564 + (__mul32($l34, 3128))) & 0xFFFFFFFF;
F966::run(($l43 + 12872) & 0xFFFFFFFF, $l48);
$t565 = __loadF64($l8);
$t566 = __loadF64($l9);
F2342::run(($l43 + 12872) & 0xFFFFFFFF, $l48, $l38, $l0, $l3, $l21, $t565, $t566, $l10, $l11, $l58, $l57, $l42);
$t567 = F1976::run($l48, $l34, ($l43 + 12872) & 0xFFFFFFFF);
__storeI32($l43 + 15860, $t567);
__copy($__bloodpdfEngineM, ($l43 + 360) & 0xFFFFFFFF, ($l43 + 12872) & 0xFFFFFFFF, 3128);
$t568 = F139::run($l12, ($l43 + 360) & 0xFFFFFFFF);
F294::run($l17, $l3, $t568);
} while (false);
do {
$t569 = __loadI64($l39 + 8);
$t570 = ($t569 === 0);
if ($t570) { break 1; }
F548::run(($l43 + 96) & 0xFFFFFFFF, $l17, $l3);
$t571 = __loadI64($l12 + 264);
$t572 = __loadI64($l43 + 96);
$l59 = $t572;
$l48 = ((($l59 & 255) === 0)) ? $l34 : (((__shru64($l59, 32)) & 0xFFFFFFFF));
$t573 = !__ltu64($l48, $t571);
if ($t573) { break 18; }
$t574 = __loadI32($l12 + 256);
$l60 = ($t574 + (__mul32($l48, 3128))) & 0xFFFFFFFF;
F966::run(($l43 + 9744) & 0xFFFFFFFF, $l60);
$t575 = __loadF64($l8);
$t576 = __loadF64($l9);
F2342::run(($l43 + 9744) & 0xFFFFFFFF, $l60, $l39, $l0, $l3, $l21, $t575, $t576, $l10, $l11, $l58, $l57, $l42);
$l4 = 4294967295;
do {
$t577 = __loadI328U($l43 + 12831);
$t578 = $t577;
if ($t578) { break 1; }
$t579 = F1976::run($l60, $l48, ($l43 + 9744) & 0xFFFFFFFF);
$l4 = $t579;
} while (false);
__storeI32($l43 + 12732, $l4);
__copy($__bloodpdfEngineM, ($l43 + 360) & 0xFFFFFFFF, ($l43 + 9744) & 0xFFFFFFFF, 3128);
$t580 = F139::run($l12, ($l43 + 360) & 0xFFFFFFFF);
F294::run($l18, $l3, $t580);
} while (false);
$t581 = __loadI64($l12 + 264);
$l45 = $l34;
$t582 = !__ltu64($l45, $t581);
if ($t582) { break 18; }
$t583 = __loadI32($l12 + 256);
$t584 = __loadI328U((((($t583 + (__mul32($l34, 3128))) & 0xFFFFFFFF) + 3115) & 0xFFFFFFFF));
$t585 = ($t584 !== 1);
if ($t585) { break 19; }
$t586 = __loadI32($l32);
$l48 = $t586;
$t587 = __loadI64($l32 + 8);
$l59 = $t587;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t588 = ($l59 === 0);
if ($t588) { break 2; }
$t589 = __loadI64($l2 + 392);
$t590 = __loadI32($l48);
$l60 = $t590;
$t591 = !__ltu64($l60, $t589);
if ($t591) { break 22; }
$t592 = __loadI32($l2 + 384);
F1663::run($l40, ($t592 + (__mul32($l60, 144))) & 0xFFFFFFFF);
$l59 = __add64($l59, -1);
$l48 = ($l48 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F966::run(($l43 + 6616) & 0xFFFFFFFF, ($l43 + 31744) & 0xFFFFFFFF);
F75::run(($l43 + 80) & 0xFFFFFFFF, 0, 0, 0, 112, 1011364563);
$t593 = __loadI64($l43 + 88);
$l59 = $t593;
$t594 = __loadI32($l43 + 80);
$l48 = $t594;
__storeI328($l48 + 32, 4);
__storeI64($l48 + 24, 0);
__storeI64($l48 + 16, 8);
__storeI32($l48 + 12, 0);
__storeI32($l48 + 8, 1057682);
__storeI328($l48, 5);
$t595 = __loadI32($l43 + 8760);
$t596 = __loadI64($l43 + 8768);
$t597 = __loadI64($l43 + 8776);
F820::run($t595, $t596, $t597);
__storeI328($l43 + 9702, 1);
__storeI64($l43 + 8776, $l59);
__storeI64($l43 + 8768, 1);
__storeI32($l43 + 8764, 0);
__storeI32($l43 + 8760, $l48);
__storeI328($l43 + 9674, 7);
__storeI3216($l43 + 9666, 0);
__storeI64($l43 + 9432, 0);
$t598 = __loadF64($l43 + 34552);
__storeF64($l43 + 9424, $t598 * (0.75));
do {
$t599 = __loadI64($l40 + 8);
$t600 = ($t599 === 0);
if ($t600) { break 1; }
$t601 = __loadI32($l52);
$l48 = $t601;
$t602 = __loadF64($l8);
$t603 = __loadF64($l9);
F2342::run(($l43 + 6616) & 0xFFFFFFFF, ($l43 + 31744) & 0xFFFFFFFF, $l40, $l0, (($l48 === 4294967295)) ? $l3 : $l48, $l21, $t602, $t603, $l10, $l11, $l58, $l57, $l42);
} while (false);
F807::run(($l43 + 31744) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l43 + 360) & 0xFFFFFFFF, ($l43 + 6616) & 0xFFFFFFFF, 3128);
$t604 = F139::run($l12, ($l43 + 360) & 0xFFFFFFFF);
F294::run($l19, $l3, $t604);
$t605 = __loadI32($l33);
$l48 = $t605;
$t606 = __loadI64($l33 + 8);
$l59 = $t606;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t607 = ($l59 === 0);
if ($t607) { break 2; }
$t608 = __loadI64($l2 + 392);
$t609 = __loadI32($l48);
$l60 = $t609;
$t610 = !__ltu64($l60, $t608);
if ($t610) { break 23; }
$t611 = __loadI32($l2 + 384);
F1663::run($l41, ($t611 + (__mul32($l60, 144))) & 0xFFFFFFFF);
$l59 = __add64($l59, -1);
$l48 = ($l48 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t612 = __loadI64($l12 + 264);
$t613 = !__ltu64($l45, $t612);
if ($t613) { break 22; }
$t614 = __loadI32($l12 + 256);
$l48 = ($t614 + (__mul32($l34, 3128))) & 0xFFFFFFFF;
F966::run(($l43 + 3488) & 0xFFFFFFFF, $l48);
F75::run(($l43 + 64) & 0xFFFFFFFF, 0, 1, 0, 112, 1011364563);
$t615 = __loadI64($l43 + 72);
$l59 = $t615;
$t616 = __loadI32($l43 + 64);
$l2 = $t616;
__storeI328($l2 + 32, 4);
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 8);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, 1057682);
__storeI328($l2, 5);
__storeI64((($l2 + 136) & 0xFFFFFFFF), 0);
__storeI64((($l2 + 128) & 0xFFFFFFFF), 2);
__storeI32((($l2 + 124) & 0xFFFFFFFF), 0);
__storeI32((($l2 + 120) & 0xFFFFFFFF), 1093893);
__storeI328((($l2 + 112) & 0xFFFFFFFF), 0);
$t617 = __loadI32($l43 + 5632);
$t618 = __loadI64($l43 + 5640);
$t619 = __loadI64($l43 + 5648);
F820::run($t617, $t618, $t619);
__storeI328($l43 + 6574, 1);
__storeI64($l43 + 5648, $l59);
__storeI64($l43 + 5640, 2);
__storeI32($l43 + 5636, 0);
__storeI32($l43 + 5632, $l2);
do {
$t620 = __loadI64($l41 + 8);
$t621 = ($t620 === 0);
if ($t621) { break 1; }
$t622 = __loadF64($l8);
$t623 = __loadF64($l9);
F2342::run(($l43 + 3488) & 0xFFFFFFFF, $l48, $l41, $l0, $l3, $l21, $t622, $t623, $l10, $l11, $l58, $l57, $l42);
} while (false);
__copy($__bloodpdfEngineM, ($l43 + 360) & 0xFFFFFFFF, ($l43 + 3488) & 0xFFFFFFFF, 3128);
$t624 = F139::run($l12, ($l43 + 360) & 0xFFFFFFFF);
F294::run($l20, $l3, $t624);
break 23;
} while (false);
F48::run(505682281, 941);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 963);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 976);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 989);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1002);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1015);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1028);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1045);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 1045);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 1045);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1171);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1181);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1291);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1330);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1386);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1441);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F807::run(($l43 + 31744) & 0xFFFFFFFF);
break 4;
} while (false);
F48::run(505682281, 1452);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1548);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1558);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t625 = ($l1 === 0);
if ($t625) { break 1; }
do {
do {
do {
do {
do {
do {
$t626 = __loadI64($l12 + 264);
$t627 = !__ltu64($l45, $t626);
if ($t627) { break 1; }
$t628 = __loadI32($l12 + 256);
$t629 = __loadI328U((((($t628 + (__mul32($l34, 3128))) & 0xFFFFFFFF) + 3115) & 0xFFFFFFFF));
$t630 = $t629;
if ($t630) { break 7; }
F548::run(($l43 + 48) & 0xFFFFFFFF, $l22, $l51);
$t631 = __loadI32($l23 + 8);
$l2 = $t631;
$t632 = __loadI64($l43 + 48);
$l59 = $t632;
F645::run(($l43 + 24) & 0xFFFFFFFF, $l83, $l64, 1011364563);
$t633 = __loadI64($l43 + 40);
__storeI64($l43 + 336, $t633);
$t634 = __loadI64($l43 + 32);
__storeI64($l43 + 328, $t634);
$t635 = __loadI64($l43 + 24);
__storeI64($l43 + 320, $t635);
$t636 = __loadI64($l26);
__storeI64($l43 + 296, $t636);
$t637 = __loadI64($l26 + 8);
__storeI64($l43 + 304, $t637);
$t638 = __loadI64($l26 + 16);
__storeI64($l43 + 312, $t638);
F503::run(($l43 + 296) & 0xFFFFFFFF);
__storeI32($l43 + 356, ((($l59 & 255) === 0)) ? 4294967295 : (((__shru64($l59, 32)) & 0xFFFFFFFF)));
__storeI32($l43 + 352, $l34);
__storeI32($l43 + 348, $l5);
__storeI32($l43 + 344, $l62);
$t639 = F68::run($l23, 64, 1011364563);
__copy($__bloodpdfEngineM, $t639, ($l43 + 296) & 0xFFFFFFFF, 64);
F294::run($l22, $l51, $l2);
$t640 = ($l71 === 0);
if ($t640) { break 7; }
$t641 = __ltu64($l67, $l68);
if ($t641) { break 2; }
$t642 = __ltu64($l73, $l67);
if ($t642) { break 2; }
do {
$t643 = ($l68 === $l73);
if ($t643) { break 1; }
$t644 = __loadI328S((($l6 + (($l68 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t645 = (__s32($t644) <= __s32(4294967231));
if ($t645) { break 4; }
} while (false);
do {
$t646 = ($l67 === $l73);
if ($t646) { break 1; }
$t647 = __loadI328S((($l6 + (($l67 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t648 = (__s32($t647) <= __s32(4294967231));
if ($t648) { break 5; }
} while (false);
F645::run($l43, ($l6 + (($l68 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l67, $l68), 1011364563);
$t649 = __loadI64($l24 + 8);
$l64 = $t649;
$t650 = !__ltu64($l70, $l64);
if ($t650) { break 5; }
$t651 = __loadI64($l43 + 16);
$l59 = $t651;
$t652 = __loadI64($l43 + 8);
$l45 = $t652;
$t653 = __loadI32($l43 + 4);
$l48 = $t653;
$t654 = __loadI32($l43);
$l60 = $t654;
do {
$t655 = __loadI32($l24);
$l0 = $t655;
$l4 = ($l70 & 0xFFFFFFFF);
$t656 = __loadI32((($l0 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t656;
$t657 = ($l2 !== 4294967295);
if ($t657) { break 1; }
$t658 = __loadI32($l25 + 8);
$l35 = $t658;
$t659 = F74::run($l25, 48, 1011364563);
$l2 = $t659;
__storeI328($l2 + 44, $l65);
__storeI3216($l2 + 42, $l69);
__storeI3216($l2 + 40, $l53);
__storeI32($l2 + 36, $l34);
__storeI32($l2 + 32, $l5);
__storeI32($l2 + 28, $l66);
__storeI32($l2 + 24, $l62);
__storeI64($l2 + 16, $l59);
__storeI64($l2 + 8, $l45);
__storeI32($l2 + 4, $l48);
__storeI32($l2, $l60);
do {
$t660 = __loadI64($l24 + 16);
$t661 = (((int)(($t660 === 0))) === 0);
if ($t661) { break 1; }
__storeI64($l43 + 376, 0);
__storeI64($l43 + 368, $l64);
__storeI32($l43 + 364, 0);
__storeI32($l43 + 360, $l0);
F530::run(($l43 + 360) & 0xFFFFFFFF, $l64, $l64, 1011364563);
$t662 = __loadI32($l43 + 360);
$l0 = $t662;
$t663 = __loadI64($l43 + 368);
$l59 = $t663;
$t664 = __loadI64($l43 + 376);
__storeI64($l24 + 16, $t664);
__storeI64($l24 + 8, $l59);
__storeI32($l24 + 4, 0);
__storeI32($l24, $l0);
} while (false);
__storeI32((($l0 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l35);
break 8;
} while (false);
$t665 = __loadI64($l25 + 8);
$l64 = $t665;
$t666 = !__ltu64($l2, $l64);
if ($t666) { break 6; }
$t667 = __loadI32($l25);
$l0 = $t667;
do {
$t668 = __loadI64($l25 + 16);
$t669 = ($t668 !== 0);
if ($t669) { break 1; }
__storeI64($l43 + 376, 0);
__storeI64($l43 + 368, $l64);
__storeI32($l43 + 364, 0);
__storeI32($l43 + 360, $l0);
F2340::run(($l43 + 360) & 0xFFFFFFFF, $l64, $l64);
$t670 = __loadI32($l43 + 360);
$l0 = $t670;
$t671 = __loadI64($l43 + 368);
$l64 = $t671;
$t672 = __loadI64($l43 + 376);
__storeI64($l25 + 16, $t672);
__storeI64($l25 + 8, $l64);
__storeI32($l25 + 4, 0);
__storeI32($l25, $l0);
} while (false);
$l2 = ($l0 + (__mul32($l2, 48))) & 0xFFFFFFFF;
F64::run($l2);
__storeI328($l2 + 44, $l65);
__storeI3216($l2 + 42, $l69);
__storeI3216($l2 + 40, $l53);
__storeI32($l2 + 36, $l34);
__storeI32($l2 + 32, $l5);
__storeI32($l2 + 28, $l66);
__storeI32($l2 + 24, $l62);
__storeI64($l2 + 16, $l59);
__storeI64($l2 + 8, $l45);
__storeI32($l2 + 4, $l48);
__storeI32($l2, $l60);
break 7;
} while (false);
F48::run(505682281, 1614);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1649);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 1649);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 1649);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1667);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1674);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l43 + 34976) & 0xFFFFFFFF;
return $l61;
}
}
