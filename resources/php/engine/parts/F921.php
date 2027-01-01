<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F921 {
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
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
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
$l75 = 0.0;
$l76 = 0.0;
$l77 = 0.0;
$l78 = 0.0;
$l43 = ($__bloodpdfEngineG0 - 34928) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l43;
__fill($__bloodpdfEngineM, ($l43 + 28488) & 0xFFFFFFFF, 0, 56);
do {
do {
$t0 = __loadI64($l13 + 8);
$l44 = $t0;
$t1 = !__ltu64($l4, $l44);
if ($t1) { break 1; }
do {
$t2 = __loadI64($l0 + 152);
$l45 = $t2;
$l46 = $l3;
$t3 = !__ltu64($l46, $l45);
if ($t3) { break 1; }
$l47 = 1;
$t4 = __loadI32($l0 + 144);
$l48 = $t4;
$l49 = ($l48 + (__mul32($l3, 28))) & 0xFFFFFFFF;
$t5 = __loadI3216U($l49 + 24);
$l50 = $t5;
do {
do {
$t6 = __loadI328U($l49 + 27);
$l51 = $t6;
$t7 = $l51 & 1;
if ($t7) { break 1; }
$t8 = __loadI3216U($l1 + 228);
$t9 = ($l50 === $t8);
if ($t9) { break 2; }
} while (false);
$t10 = __loadI32($l0 + 276);
$l47 = (int)(($l3 === $t10));
} while (false);
$l52 = $l11;
$l53 = $l10;
do {
$t11 = ($l7 === 0);
if ($t11) { break 1; }
$l54 = __add64($l7, 1);
$l55 = ($l6 + (__mul32((($l7 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$t12 = __loadF64((($l55 + 4294967264) & 0xFFFFFFFF));
$l53 = $t12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l54 = __add64($l54, -1);
$t13 = ($l54 >= 1);
if ($t13) { break 1; }
$l52 = $l11;
break 3;
} while (false);
$l56 = ($l55 + 4294967292) & 0xFFFFFFFF;
$l57 = ($l55 + 4294967240) & 0xFFFFFFFF;
$l55 = $l57;
$t14 = __loadI328U($l56);
$t15 = ($t14 !== 1);
if ($t15) { continue 1; }
break;
}
$t16 = __loadF64($l57 + 32);
$l52 = $t16;
} while (false);
do {
$t17 = __loadI64($l26 + 8);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
__storeI64($l26 + 8, 0);
} while (false);
do {
$t19 = __loadI64($l27 + 8);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
__storeI64($l27 + 8, 0);
} while (false);
do {
$t21 = __loadI64($l28 + 8);
$t22 = ($t21 === 0);
if ($t22) { break 1; }
__storeI64($l28 + 8, 0);
} while (false);
do {
$t23 = __loadI64($l29 + 8);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
__storeI64($l29 + 8, 0);
} while (false);
do {
$t25 = __loadI64($l30 + 8);
$t26 = ($t25 === 0);
if ($t26) { break 1; }
__storeI64($l30 + 8, 0);
} while (false);
do {
$t27 = __loadI64($l31 + 8);
$t28 = ($t27 === 0);
if ($t28) { break 1; }
__storeI64($l31 + 8, 0);
} while (false);
$l55 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$t29 = __loadI32($l13);
$l58 = $t29;
do {
$t30 = __loadI64($l32 + 8);
$t31 = ($t30 === 0);
if ($t31) { break 1; }
__storeI64($l32 + 8, 0);
} while (false);
$l55 = ($l58 + $l55) & 0xFFFFFFFF;
do {
$t32 = __loadI64($l33 + 8);
$t33 = ($t32 === 0);
if ($t33) { break 1; }
__storeI64($l33 + 8, 0);
} while (false);
$t34 = __loadI32($l55);
$l59 = $t34;
__storeI328($l43 + 34879, 0);
$t35 = __loadI32($l1 + 216);
F922::run(($l43 + 312) & 0xFFFFFFFF, $l0, $l3, $t35);
do {
do {
do {
do {
do {
$t36 = __loadI328U($l43 + 312);
$t37 = ($t36 !== 1);
if ($t37) { break 1; }
$t38 = __loadI64($l43 + 328);
$l54 = $t38;
$t39 = __loadI64($l43 + 320);
$l60 = $t39;
$t40 = !__ltu64($l60, $l54);
if ($t40) { break 1; }
$t41 = __loadI64($l0 + 208);
$l61 = $t41;
$t42 = __loadI64($l0 + 200);
$l55 = (int)(($l61 < -6917529027641081856));
$l61 = ($l55) ? ((__shru64($l61, 56)) & 31) : $t42;
$t43 = __ltu64($l61, $l54);
if ($t43) { break 5; }
$t44 = __loadI32($l0 + 192);
$l56 = ($l55) ? (($l0 + 192) & 0xFFFFFFFF) : $t44;
$l55 = ($l56 + (($l60 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t45 = __loadI328S($l55);
$t46 = (__s32($t45) <= __s32(4294967231));
if ($t46) { break 4; }
do {
$t47 = ($l54 === $l61);
if ($t47) { break 1; }
$t48 = __loadI328S((($l56 + (($l54 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t49 = (__s32($t48) <= __s32(4294967231));
if ($t49) { break 4; }
} while (false);
__storeI64($l43 + 240, -5764607523034234880);
__storeI32($l43 + 228, 0);
__storeI32($l43 + 224, $l55);
__storeI64($l43 + 232, __sub64($l54, $l60));
$t50 = F381::run($l2, ($l43 + 224) & 0xFFFFFFFF);
$l54 = $t50;
$t51 = (($l54 & 255) !== 1);
if ($t51) { break 1; }
$l54 = __shru64($l54, 32);
$t52 = __loadI64($l2 + 416);
$t53 = !__ltu64($l54, $t52);
if ($t53) { break 2; }
$t54 = __loadI32($l2 + 408);
$l55 = ($t54 + (__mul32((($l54 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t55 = __loadI32($l55);
$t56 = __loadI64((($l55 + 8) & 0xFFFFFFFF));
$l54 = $t56;
F923::run((($l54 === 0)) ? 1298368 : $t55, $l54, $l0, $l1, $l2, $l3, $l6, $l7, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, ($l43 + 34879) & 0xFFFFFFFF);
} while (false);
$t57 = __loadI32($l1 + 220);
F922::run(($l43 + 312) & 0xFFFFFFFF, $l0, $l3, $t57);
$t58 = __loadI328U($l43 + 312);
$t59 = ($t58 !== 1);
if ($t59) { break 7; }
$t60 = __loadI64($l43 + 328);
$l61 = $t60;
$t61 = __loadI64($l43 + 320);
$l62 = $t61;
$l63 = ($l2 + 128) & 0xFFFFFFFF;
$l56 = ($l0 + 192) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t62 = !__ltu64($l62, $l61);
if ($t62) { break 8; }
$l55 = ($l62 & 0xFFFFFFFF);
$l54 = $l62;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t63 = ($l61 === $l54);
if ($t63) { break 9; }
do {
$t64 = __loadI64($l0 + 208);
$l60 = $t64;
$t65 = __loadI64($l0 + 200);
$l57 = (int)(($l60 < -6917529027641081856));
$l64 = ($l57) ? ((__shru64($l60, 56)) & 31) : $t65;
$t66 = !__ltu64($l54, $l64);
if ($t66) { break 1; }
do {
do {
$t67 = __loadI32($l56);
$l65 = ($l57) ? $l56 : $t67;
$l4 = ($l65 + $l55) & 0xFFFFFFFF;
$t68 = __loadI328U($l4);
$l57 = $t68;
$t69 = ($l57 > 32);
if ($t69) { break 1; }
$t70 = (((__shru64(4294981120, $l57)) & 0xFFFFFFFF)) & 1;
if ($t70) { break 2; }
} while (false);
$l62 = (__ltu64($l54, $l61)) ? $l61 : $l54;
$l55 = $l4;
$l60 = $l54;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t71 = !__ltu64($l60, $l61);
if ($t71) { break 1; }
$t72 = !__ltu64($l60, $l64);
if ($t72) { break 2; }
$t73 = __loadI648U($l55);
$l66 = $t73;
$t74 = __ltu64(32, $l66);
if ($t74) { break 3; }
$t75 = (((((__shru64(4294981120, $l66)) & 0xFFFFFFFF)) & 1) === 0);
if ($t75) { break 3; }
$l62 = $l60;
} while (false);
$t76 = __ltu64($l62, $l54);
if ($t76) { break 4; }
$t77 = __ltu64($l64, $l62);
if ($t77) { break 4; }
$t78 = (__s32((__s8_32($l57 & 255))) <= __s32(4294967231));
if ($t78) { break 5; }
do {
$t79 = ($l62 === $l64);
if ($t79) { break 1; }
$t80 = __loadI328S((($l65 + (($l62 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t81 = (__s32($t80) <= __s32(4294967231));
if ($t81) { break 7; }
} while (false);
__storeI64($l43 + 216, -5764607523034234880);
__storeI32($l43 + 204, 0);
__storeI32($l43 + 200, $l4);
__storeI64($l43 + 208, __sub64($l62, $l54));
$t82 = F381::run($l63, ($l43 + 200) & 0xFFFFFFFF);
$l54 = $t82;
$t83 = (($l54 & 255) !== 1);
if ($t83) { continue 11; }
$l54 = __shru64($l54, 32);
$t84 = __loadI64($l2 + 416);
$t85 = __ltu64($l54, $t84);
if ($t85) { break 7; }
F48::run(505682281, 546);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 519);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l55 = ($l55 + 1) & 0xFFFFFFFF;
$l60 = __add64($l60, 1);
continue 1;
}
} while (false);
F48::run(505682281, 533);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 533);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 533);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t86 = __loadI32($l2 + 408);
$l55 = ($t86 + (__mul32((($l54 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t87 = __loadI32($l55);
$t88 = __loadI64((($l55 + 8) & 0xFFFFFFFF));
$l54 = $t88;
F923::run((($l54 === 0)) ? 1298368 : $t87, $l54, $l0, $l1, $l2, $l3, $l6, $l7, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, ($l43 + 34879) & 0xFFFFFFFF);
continue 4;
} while (false);
$l55 = ($l55 + 1) & 0xFFFFFFFF;
$l54 = __add64($l54, 1);
continue 2;
} while (false);
break;
}
break;
}
F48::run(505682281, 488);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 443);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 431);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 431);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 431);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l54 = $l50;
do {
do {
do {
do {
do {
$t89 = $l51 & 1;
if ($t89) { break 1; }
$t90 = __loadI64($l1 + 152);
$t91 = !__ltu64($l54, $t90);
if ($t91) { break 3; }
$t92 = __loadI32($l1 + 144);
$t93 = __loadI32((($t92 + (($l50 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l55 = $t93;
$t94 = ($l55 === 4294967295);
if ($t94) { break 3; }
$t95 = __loadI64($l2 + 416);
$t96 = __ltu64($l55, $t95);
if ($t96) { break 2; }
F48::run(505682281, 595);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t97 = __loadI64($l0 + 224);
$t98 = __ltu64($l54, $t97);
if ($t98) { break 1; }
F48::run(505682281, 618);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t99 = __loadI32($l0 + 216);
F829::run(($l43 + 128) & 0xFFFFFFFF, ($t99 + (__mul32($l50, 24))) & 0xFFFFFFFF);
$t100 = __loadI64($l43 + 144);
$l60 = $t100;
__storeI64($l43 + 34864, $l60);
$t101 = __loadI64($l43 + 136);
__storeI64($l43 + 34856, $t101);
$t102 = __loadI64($l43 + 128);
__storeI64($l43 + 34848, $t102);
$t103 = F381::run(($l2 + 256) & 0xFFFFFFFF, ($l43 + 34848) & 0xFFFFFFFF);
$l54 = $t103;
do {
$t104 = ($l60 < 1);
if ($t104) { break 1; }
F64::run(($l43 + 34848) & 0xFFFFFFFF);
} while (false);
$t105 = (($l54 & 255) !== 1);
if ($t105) { break 2; }
$l54 = __shru64($l54, 32);
$t106 = __loadI64($l2 + 416);
$t107 = !__ltu64($l54, $t106);
if ($t107) { break 3; }
$l55 = ($l54 & 0xFFFFFFFF);
} while (false);
$t108 = __loadI32($l2 + 408);
$l55 = ($t108 + (__mul32($l55, 24))) & 0xFFFFFFFF;
$t109 = __loadI32($l55);
$t110 = __loadI64((($l55 + 8) & 0xFFFFFFFF));
$l54 = $t110;
F923::run((($l54 === 0)) ? 1298368 : $t109, $l54, $l0, $l1, $l2, $l3, $l6, $l7, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, ($l43 + 34879) & 0xFFFFFFFF);
} while (false);
do {
$t111 = __loadI64((($l2 + 440) & 0xFFFFFFFF));
$l54 = $t111;
$t112 = ($l54 === 0);
if ($t112) { break 1; }
$t113 = __loadI32($l2 + 432);
F923::run($t113, $l54, $l0, $l1, $l2, $l3, $l6, $l7, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, ($l43 + 34879) & 0xFFFFFFFF);
} while (false);
$t114 = __loadI32($l1 + 224);
F922::run(($l43 + 34824) & 0xFFFFFFFF, $l0, $l3, $t114);
do {
$t115 = __loadI64($l43 + 34840);
$l67 = $t115;
$t116 = __loadI328U($l43 + 34824);
$l6 = $t116;
$l66 = ($l6) ? $l67 : 0;
$t117 = __loadI64($l43 + 34832);
$l68 = $t117;
$l64 = ($l6) ? $l68 : 0;
$t118 = __ltu64($l66, $l64);
if ($t118) { break 1; }
$t119 = __loadI64($l0 + 208);
$l54 = $t119;
$t120 = __loadI64($l0 + 200);
$l55 = (int)(($l54 < -6917529027641081856));
$l62 = ($l55) ? ((__shru64($l54, 56)) & 31) : $t120;
$t121 = !__ltu64($l62, $l66);
if ($t121) { break 3; }
} while (false);
F48::run(505682281, 690);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 632);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t122 = __loadI32($l0 + 192);
$l50 = ($l55) ? (($l0 + 192) & 0xFFFFFFFF) : $t122;
do {
do {
do {
do {
do {
$t123 = ($l64 === $l62);
if ($t123) { break 1; }
$t124 = __loadI328S((($l50 + (($l64 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t125 = (__s32($t124) <= __s32(4294967231));
if ($t125) { break 2; }
} while (false);
do {
do {
$t126 = ($l66 === $l62);
if ($t126) { break 1; }
$t127 = __loadI328S((($l50 + (($l66 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t128 = (__s32($t127) <= __s32(4294967231));
if ($t128) { break 2; }
} while (false);
do {
$t129 = __loadI328U($l43 + 34879);
$l69 = $t129;
$t130 = $l69;
if ($t130) { break 1; }
$t131 = __loadI32($l2 + 384);
$l55 = $t131;
$t132 = __loadI64((($l2 + 392) & 0xFFFFFFFF));
$l54 = $t132;
F924::run($l55, $l54, $l27);
F924::run($l55, $l54, $l28);
} while (false);
$t133 = __loadI32($l49);
$l4 = $t133;
$t134 = __loadI3216U($l49 + 24);
$l65 = $t134;
$t135 = __loadI32($l49 + 16);
$l56 = $t135;
$t136 = ($l56 === 0);
if ($t136) { break 3; }
$t137 = __loadI32($l49 + 12);
$l57 = $t137;
$l55 = __mul32($l57, 12);
$l54 = $l56;
$l60 = $l57;
$t138 = __loadI328U($l49 + 27);
$l57 = $t138 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t139 = ($l54 === 0);
if ($t139) { break 4; }
$t140 = __loadI64($l0 + 176);
$t141 = !__ltu64($l60, $t140);
if ($t141) { break 4; }
$t142 = __loadI32($l0 + 168);
$t143 = __loadI32((($t142 + $l55) & 0xFFFFFFFF));
$l56 = $t143;
$l61 = $l56;
do {
do {
$t144 = ($l57 === 0);
if ($t144) { break 1; }
$t145 = __loadI64($l0 + 224);
$t146 = !__ltu64($l61, $t145);
if ($t146) { break 2; }
$t147 = __loadI32($l0 + 216);
F829::run(($l43 + 104) & 0xFFFFFFFF, ($t147 + (__mul32($l56, 24))) & 0xFFFFFFFF);
__storeI64($l43 + 34920, 0);
__storeI64($l43 + 34912, 118);
__storeI32($l43 + 34908, 0);
__storeI32($l43 + 34904, 1085429);
$t148 = __loadI64($l43 + 120);
$l61 = $t148;
__storeI64($l43 + 328, $l61);
$t149 = __loadI64($l43 + 112);
$l70 = $t149;
__storeI64($l43 + 320, $l70);
$t150 = __loadI32($l43 + 108);
__storeI32($l43 + 316, $t150);
$t151 = __loadI32($l43 + 104);
$l56 = $t151;
__storeI32($l43 + 312, $l56);
do {
$t152 = F386::run(($l43 + 34904) & 0xFFFFFFFF, ($l43 + 312) & 0xFFFFFFFF);
$t153 = (($t152 & 1) === 0);
if ($t153) { break 1; }
$l71 = 1;
$t154 = ($l61 < 1);
if ($t154) { break 9; }
F64::run(($l43 + 312) & 0xFFFFFFFF);
break 9;
} while (false);
__storeI64($l43 + 34896, 0);
__storeI64($l43 + 34888, 400);
__storeI32($l43 + 34884, 0);
__storeI32($l43 + 34880, 1074379);
do {
$t155 = F386::run(($l43 + 34880) & 0xFFFFFFFF, ($l43 + 312) & 0xFFFFFFFF);
$t156 = (($t155 & 1) === 0);
if ($t156) { break 1; }
$l71 = 1;
$t157 = ($l61 < 1);
if ($t157) { break 9; }
F64::run(($l43 + 312) & 0xFFFFFFFF);
break 9;
} while (false);
do {
do {
do {
do {
$t158 = F486::run($l0, $l3, 1248032);
$t159 = (($t158 & 1) === 0);
if ($t159) { break 1; }
$l63 = 0;
$l71 = (int)(($l61 < -6917529027641081856));
$l70 = __add64((($l71) ? ((__shru64($l61, 56)) & 31) : $l70), -5);
$t160 = __ltu64(1, $l70);
if ($t160) { break 4; }
$l56 = ($l71) ? (($l43 + 312) & 0xFFFFFFFF) : $l56;
$t161 = ($l70 & 0xFFFFFFFF);
if ($t161 === 0) { break 2; } elseif ($t161 === 1) { break 3; } else { break 2; }
} while (false);
$t162 = ($l61 < 1);
if ($t162) { break 5; }
F64::run(($l43 + 312) & 0xFFFFFFFF);
break 5;
} while (false);
$t163 = F21::run($l56, 1056482, 5);
$t164 = $t163;
if ($t164) { break 2; }
$l71 = 1;
$t165 = ($l61 < 1);
if ($t165) { break 10; }
F64::run(($l43 + 312) & 0xFFFFFFFF);
break 10;
} while (false);
$t166 = F21::run($l56, 1051721, 6);
$l63 = (int)(($t166 === 0));
} while (false);
do {
$t167 = ($l61 < 1);
if ($t167) { break 1; }
F64::run(($l43 + 312) & 0xFFFFFFFF);
} while (false);
$t168 = ($l63 === 0);
if ($t168) { break 2; }
break 7;
} while (false);
$t169 = __loadI64($l1 + 128);
$t170 = !__ltu64($l61, $t169);
if ($t170) { break 1; }
$t171 = __loadI32($l1 + 120);
$t172 = __loadI328U((($t171 + $l56) & 0xFFFFFFFF));
$t173 = $t172;
if ($t173) { break 6; }
} while (false);
$l54 = __add64($l54, -1);
$l55 = ($l55 + 12) & 0xFFFFFFFF;
$l60 = __add64($l60, 1);
continue 1;
}
} while (false);
F52::run(505682281, 690);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 690);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t174 = __loadI3216U($l1 + 230);
$t175 = ($l65 === $t174);
if ($t175) { break 1; }
$l71 = 1;
$t176 = F925::run($l0, $l3);
$t177 = $t176 & 1;
if ($t177) { break 2; }
do {
do {
do {
do {
$t178 = __loadI328U($l1 + 236);
$t179 = ($t178 !== 1);
if ($t179) { break 1; }
$t180 = __loadI64($l0 + 224);
$l61 = $t180;
$t181 = !__ltu64($l65, $l61);
if ($t181) { break 2; }
$t182 = __loadI32($l0 + 216);
$l72 = $t182;
do {
$t183 = __loadI3216U($l1 + 232);
$l73 = (int)(($l65 === $t183));
$t184 = $l73;
if ($t184) { break 1; }
$t185 = __loadI3216U($l1 + 234);
$t186 = ($l65 === $t185);
if ($t186) { break 1; }
$l55 = ($l72 + (__mul32($l65, 24))) & 0xFFFFFFFF;
$t187 = __loadI64($l55 + 16);
$l54 = $t187;
$t188 = __loadI64($l55 + 8);
$l56 = (int)(($l54 < -6917529027641081856));
$l54 = __add64((($l56) ? ((__shru64($l54, 56)) & 31) : $t188), -2);
$t189 = __ltu64(3, $l54);
if ($t189) { break 2; }
$t190 = __loadI32($l55);
$l55 = ($l56) ? $l55 : $t190;
do {
do {
$t191 = ($l54 & 0xFFFFFFFF);
if ($t191 === 0) { break 1; } elseif ($t191 === 1) { break 4; } elseif ($t191 === 2) { break 4; } elseif ($t191 === 3) { break 2; } else { break 1; }
} while (false);
$t192 = __loadI6416U($l55);
$t193 = ($t192 === 29300);
if ($t193) { break 2; }
break 3;
} while (false);
$t194 = __loadI6432U((($l55 + 1) & 0xFFFFFFFF));
$t195 = __loadI6432U($l55);
$l54 = ($t194 << (32 & 63)) | $t195;
$t196 = ($l54 === 7233173975518767220);
if ($t196) { break 1; }
$t197 = ($l54 === 8747238844642845300);
if ($t197) { break 1; }
$t198 = ($l54 !== 8390047116561442420);
if ($t198) { break 2; }
} while (false);
$l57 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l56 = $l4;
$t199 = ($l56 === 4294967295);
if ($t199) { break 2; }
$t200 = ($l57 > 3);
if ($t200) { break 2; }
$t201 = !__ltu64($l56, $l45);
if ($t201) { break 4; }
$l55 = ($l48 + (__mul32($l56, 28))) & 0xFFFFFFFF;
$t202 = __loadI328U($l55 + 26);
$t203 = ($t202 !== 1);
if ($t203) { break 2; }
$t204 = __loadI3216U($l55 + 24);
$l63 = $t204;
$t205 = !__ltu64($l63, $l61);
if ($t205) { break 5; }
$t206 = __loadI32($l55 + 16);
$l74 = $t206;
$t207 = __loadI32($l55);
$l4 = $t207;
$l55 = ($l72 + (__mul32($l63, 24))) & 0xFFFFFFFF;
$t208 = __loadI32($l55);
$t209 = __loadI64($l55 + 16);
$l54 = $t209;
$l71 = (int)(($l54 < -6917529027641081856));
$l63 = ($l71) ? $l55 : $t208;
$t210 = __loadI64($l55 + 8);
$l54 = ($l71) ? ((__shru64($l54, 56)) & 31) : $t210;
do {
do {
do {
do {
do {
$t211 = $l73;
if ($t211) { break 1; }
$t212 = __loadI3216U($l1 + 234);
$t213 = ($l65 !== $t212);
if ($t213) { break 2; }
} while (false);
$l60 = __add64($l54, -2);
$t214 = __ltu64(3, $l60);
if ($t214) { break 3; }
do {
do {
do {
$t215 = ($l60 & 0xFFFFFFFF);
if ($t215 === 0) { break 1; } elseif ($t215 === 1) { break 6; } elseif ($t215 === 2) { break 6; } elseif ($t215 === 3) { break 2; } else { break 1; }
} while (false);
$t216 = __loadI6416U($l63);
$t217 = ($t216 === 29300);
if ($t217) { break 2; }
break 5;
} while (false);
$t218 = __loadI6432U((($l63 + 1) & 0xFFFFFFFF));
$t219 = __loadI6432U($l63);
$l60 = ($t218 << (32 & 63)) | $t219;
$t220 = ($l60 === 7233173975518767220);
if ($t220) { break 1; }
$t221 = ($l60 === 8747238844642845300);
if ($t221) { break 1; }
$t222 = ($l60 !== 8390047116561442420);
if ($t222) { break 3; }
} while (false);
$t223 = ($l74 === 0);
if ($t223) { break 1; }
$l71 = 1;
$t224 = F926::run($l0, $l56, 1229568);
$t225 = $t224 & 1;
if ($t225) { break 11; }
} while (false);
$t226 = ($l54 !== 5);
if ($t226) { break 2; }
} while (false);
$t227 = F21::run($l63, 1058726, 5);
$t228 = ($t227 === 0);
if ($t228) { break 2; }
} while (false);
$l57 = ($l57 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t229 = ($l74 === 0);
if ($t229) { break 1; }
$l71 = 1;
$t230 = F926::run($l0, $l56, 1228992);
$t231 = $t230 & 1;
if ($t231) { break 6; }
$l71 = 1;
$t232 = F926::run($l0, $l56, 1240776);
$t233 = $t232 & 1;
if ($t233) { break 6; }
$l71 = 1;
$t234 = F926::run($l0, $l56, 1228872);
$t235 = $t234 & 1;
if ($t235) { break 6; }
} while (false);
$l71 = 0;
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
$l71 = 1;
} while (false);
$l61 = __sub64($l66, $l64);
$l74 = ($l50 + (($l64 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l48 = 0;
$l1 = 0;
do {
do {
$t236 = ($l7 !== 0);
if ($t236) { break 1; }
__storeI64($l43 + 192, -5764607523034234880);
__storeI64($l43 + 184, $l61);
$l48 = 0;
__storeI32($l43 + 180, 0);
__storeI32($l43 + 176, $l74);
do {
$t237 = F344::run(($l43 + 176) & 0xFFFFFFFF, 1240368);
$t238 = ($l71 | $t237) & 1;
if ($t238) { break 1; }
$t239 = __loadI64($l27 + 8);
$t240 = ($t239 !== 0);
if ($t240) { break 1; }
$t241 = __loadI64($l28 + 8);
$t242 = ($t241 !== 0);
if ($t242) { break 1; }
$t243 = __loadI64($l29 + 8);
$t244 = ($t243 !== 0);
if ($t244) { break 1; }
$l1 = 0;
$t245 = __loadI64($l30 + 8);
$t246 = ($t245 !== 0);
if ($t246) { break 2; }
$l48 = 0;
$l1 = 0;
$t247 = __loadI64($l31 + 8);
$t248 = (($l69 | ($l51 & 1)) | ((int)(($t247 !== 0)))) | $l47;
if ($t248) { break 2; }
$t249 = __loadI64($l26 + 8);
$l7 = $t249;
$l54 = $l7 ^ (__mul64(((__mul64(($l59 ^ -3750763034362895579), 1099511628211)) ^ $l5), 1099511628211));
$l60 = $l7;
$t250 = __loadI32($l26);
$l69 = (($l7 === 0)) ? 1298368 : $t250;
$l55 = $l69;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l54 = __mul64($l54, 1099511628211);
do {
$t251 = ($l60 !== 0);
if ($t251) { break 1; }
$l60 = $l66;
$l55 = $l74;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t252 = ($l64 === $l60);
if ($t252) { break 2; }
$l60 = __add64($l60, -1);
$t253 = __loadI648U($l55);
$l54 = __mul64(($l54 ^ $t253), 1099511628211);
$l55 = ($l55 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l48 = (((__shru64($l54, 32)) ^ $l54) & 0xFFFFFFFF);
F547::run(($l43 + 88) & 0xFFFFFFFF, $l22, $l48);
$t254 = __loadI64($l43 + 88);
$l54 = $t254;
$l55 = ((($l54 & 255) === 0)) ? 4294967295 : (((__shru64($l54, 32)) & 0xFFFFFFFF));
$l60 = __add64($l7, 1);
$l72 = ($l61 & 0xFFFFFFFF);
$t255 = __loadI32($l23 + 8);
$l1 = $t255;
$t256 = __loadI32($l23);
$l63 = $t256;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t257 = ($l55 !== 4294967295);
if ($t257) { break 1; }
$l1 = 1;
break 6;
} while (false);
do {
do {
do {
$t258 = ($l55 >= $l1);
if ($t258) { break 1; }
$l65 = ($l63 + (($l55 << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t259 = __loadI32($l65 + 48);
$t260 = ($t259 !== $l59);
if ($t260) { break 3; }
$t261 = __loadI32($l65 + 52);
$t262 = ($t261 !== $l5);
if ($t262) { break 3; }
$t263 = __loadI64((($l65 + 8) & 0xFFFFFFFF));
$l54 = $t263;
$t264 = ($l54 !== $l7);
if ($t264) { break 3; }
$t265 = __loadI32($l65);
$l55 = (($l54 === 0)) ? 1298368 : $t265;
$l54 = $l60;
$l56 = $l69;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l54 = __add64($l54, -1);
$t266 = ($l54 === 0);
if ($t266) { break 2; }
$t267 = __loadI32($l56);
$l57 = $t267;
$t268 = __loadI32($l55);
$l4 = $t268;
$l55 = ($l55 + 4) & 0xFFFFFFFF;
$l56 = ($l56 + 4) & 0xFFFFFFFF;
$t269 = ($l4 === $l57);
if ($t269) { continue 1; }
break 5;
}
} while (false);
$t270 = __loadI64((($l65 + 40) & 0xFFFFFFFF));
$l54 = $t270;
$t271 = __loadI64((($l65 + 32) & 0xFFFFFFFF));
$l55 = (int)(($l54 < -6917529027641081856));
$t272 = ((($l55) ? ((__shru64($l54, 56)) & 31) : $t271) !== $l61);
if ($t272) { break 3; }
do {
$t273 = ($l66 === $l64);
if ($t273) { break 1; }
$l56 = ($l65 + 24) & 0xFFFFFFFF;
$t274 = __loadI32($l56);
$t275 = F21::run(($l55) ? $l56 : $t274, $l74, $l72);
$t276 = $t275;
if ($t276) { break 4; }
} while (false);
$t277 = !__ltu64($l46, $l44);
if ($t277) { break 2; }
$t278 = __loadI32((($l65 + 56) & 0xFFFFFFFF));
$l2 = $t278;
do {
$t279 = __loadI64($l13 + 16);
$t280 = ($t279 !== 0);
if ($t280) { break 1; }
__storeI64($l43 + 328, 0);
__storeI64($l43 + 320, $l44);
__storeI32($l43 + 316, 0);
__storeI32($l43 + 312, $l58);
F528::run(($l43 + 312) & 0xFFFFFFFF, $l44, $l44, 1011364563);
$t281 = __loadI32($l43 + 312);
$l58 = $t281;
$t282 = __loadI64($l43 + 320);
$l54 = $t282;
$t283 = __loadI64($l43 + 328);
__storeI64($l13 + 16, $t283);
__storeI64($l13 + 8, $l54);
__storeI32($l13 + 4, 0);
__storeI32($l13, $l58);
} while (false);
__storeI32((($l58 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
$l57 = 0;
break 9;
} while (false);
F48::run(505682281, 790);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 816);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t284 = __loadI32((($l65 + 60) & 0xFFFFFFFF));
$l55 = $t284;
continue 1;
}
} while (false);
$l60 = __add64($l60, -1);
$t285 = __loadI6432U($l55);
$l54 = $l54 ^ $t285;
$l55 = ($l55 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l1 = 0;
} while (false);
F927::run($l34);
F927::run($l35);
F927::run($l36);
F927::run($l37);
F927::run($l38);
F927::run($l39);
F927::run($l40);
F927::run($l41);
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
$t286 = __loadI64($l12 + 264);
$t287 = !__ltu64($l59, $t286);
if ($t287) { break 1; }
$t288 = __loadI32($l12 + 256);
__copy($__bloodpdfEngineM, ($l43 + 31696) & 0xFFFFFFFF, ($t288 + (__mul32($l59, 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l43 + 31696) & 0xFFFFFFFF);
F928::run(($l43 + 28568) & 0xFFFFFFFF, ($l43 + 31696) & 0xFFFFFFFF);
do {
$t289 = ($l71 === 0);
if ($t289) { break 1; }
F929::run($l0, $l3, ($l43 + 28568) & 0xFFFFFFFF, $l34);
} while (false);
$t290 = __loadI32($l26);
$l55 = $t290;
$t291 = __loadI64($l26 + 8);
$l54 = $t291;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t292 = ($l54 === 0);
if ($t292) { break 2; }
$t293 = __loadI64($l2 + 392);
$t294 = __loadI32($l55);
$l56 = $t294;
$t295 = !__ltu64($l56, $t293);
if ($t295) { break 4; }
$t296 = __loadI32($l2 + 384);
F930::run($l34, ($t296 + (__mul32($l56, 144))) & 0xFFFFFFFF);
$l54 = __add64($l54, -1);
$l55 = ($l55 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t297 = __loadI32($l27);
$l55 = $t297;
$t298 = __loadI64($l27 + 8);
$l54 = $t298;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t299 = ($l54 === 0);
if ($t299) { break 2; }
$t300 = __loadI64($l2 + 392);
$t301 = __loadI32($l55);
$l56 = $t301;
$t302 = !__ltu64($l56, $t300);
if ($t302) { break 5; }
$t303 = __loadI32($l2 + 384);
F930::run($l35, ($t303 + (__mul32($l56, 144))) & 0xFFFFFFFF);
$l54 = __add64($l54, -1);
$l55 = ($l55 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t304 = __loadI32($l28);
$l55 = $t304;
$t305 = __loadI64($l28 + 8);
$l54 = $t305;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t306 = ($l54 === 0);
if ($t306) { break 2; }
$t307 = __loadI64($l2 + 392);
$t308 = __loadI32($l55);
$l56 = $t308;
$t309 = !__ltu64($l56, $t307);
if ($t309) { break 6; }
$t310 = __loadI32($l2 + 384);
F930::run($l36, ($t310 + (__mul32($l56, 144))) & 0xFFFFFFFF);
$l54 = __add64($l54, -1);
$l55 = ($l55 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t311 = __loadI32($l29);
$l55 = $t311;
$t312 = __loadI64($l29 + 8);
$l54 = $t312;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t313 = ($l54 === 0);
if ($t313) { break 2; }
$t314 = __loadI64($l2 + 392);
$t315 = __loadI32($l55);
$l56 = $t315;
$t316 = !__ltu64($l56, $t314);
if ($t316) { break 7; }
$t317 = __loadI32($l2 + 384);
F930::run($l37, ($t317 + (__mul32($l56, 144))) & 0xFFFFFFFF);
$l54 = __add64($l54, -1);
$l55 = ($l55 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t318 = __loadI32($l30);
$l55 = $t318;
$t319 = __loadI64($l30 + 8);
$l54 = $t319;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t320 = ($l54 === 0);
if ($t320) { break 2; }
$t321 = __loadI64($l2 + 392);
$t322 = __loadI32($l55);
$l56 = $t322;
$t323 = !__ltu64($l56, $t321);
if ($t323) { break 8; }
$t324 = __loadI32($l2 + 384);
F930::run($l38, ($t324 + (__mul32($l56, 144))) & 0xFFFFFFFF);
$l54 = __add64($l54, -1);
$l55 = ($l55 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t325 = __loadI32($l31);
$l55 = $t325;
$t326 = __loadI64($l31 + 8);
$l54 = $t326;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t327 = ($l54 === 0);
if ($t327) { break 2; }
$t328 = __loadI64($l2 + 392);
$t329 = __loadI32($l55);
$l56 = $t329;
$t330 = !__ltu64($l56, $t328);
if ($t330) { break 9; }
$t331 = __loadI32($l2 + 384);
F930::run($l39, ($t331 + (__mul32($l56, 144))) & 0xFFFFFFFF);
$l54 = __add64($l54, -1);
$l55 = ($l55 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t332 = ($l6 !== 1);
if ($t332) { break 1; }
$t333 = !__ltu64($l68, $l67);
if ($t333) { break 1; }
$t334 = __ltu64($l62, $l67);
if ($t334) { break 9; }
$l55 = ($l50 + (($l68 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t335 = __loadI328S($l55);
$t336 = (__s32($t335) <= __s32(4294967231));
if ($t336) { break 10; }
do {
$t337 = ($l67 === $l62);
if ($t337) { break 1; }
$t338 = __loadI328S((($l50 + (($l67 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t339 = (__s32($t338) <= __s32(4294967231));
if ($t339) { break 12; }
} while (false);
__storeI64($l43 + 168, -5764607523034234880);
__storeI32($l43 + 156, 0);
__storeI32($l43 + 152, $l55);
__storeI64($l43 + 160, __sub64($l67, $l68));
F931::run(($l43 + 28544) & 0xFFFFFFFF, ($l43 + 152) & 0xFFFFFFFF);
$l56 = ($l43 + 28512) & 0xFFFFFFFF;
$t340 = __loadI64($l43 + 28552);
$l64 = $t340;
$l54 = $l64;
$t341 = __loadI32($l43 + 28544);
$l27 = $t341;
$l57 = $l27;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t342 = ($l54 === 0);
if ($t342) { break 2; }
__copy($__bloodpdfEngineM, ($l43 + 28488) & 0xFFFFFFFF, $l57, 56);
F932::run(($l43 + 28488) & 0xFFFFFFFF);
$t343 = __loadI328U($l43 + 28536);
$l65 = $t343;
$t344 = F283::run($l34, 80, 1011364563);
$l55 = $t344;
__storeI328($l55 + 72, ($l65) ? 5 : 3);
$t345 = __loadI64($l43 + 28504);
__storeI64($l55 + 16, $t345);
$t346 = __loadI64($l43 + 28496);
__storeI64($l55 + 8, $t346);
$t347 = __loadI64($l43 + 28488);
__storeI64($l55, $t347);
$t348 = __loadI64($l56);
$l60 = $t348;
__storeI64($l56, 0);
__storeI64($l55 + 24, $l60);
$t349 = __loadI64($l56 + 8);
$l60 = $t349;
__storeI64($l56 + 8, 0);
__storeI64($l55 + 32, $l60);
$t350 = __loadI64($l56 + 16);
$l60 = $t350;
__storeI64($l56 + 16, 0);
__storeI64($l55 + 40, $l60);
__storeI64($l43 + 28488, 0);
__storeI64($l43 + 28496, 0);
__storeI64($l43 + 28504, 0);
__storeI32($l55 + 64, 0);
__storeI64($l55 + 56, 0);
__storeI64($l55 + 48, 0);
__storeI32($l55 + 68, $l4);
$t351 = __loadI64($l34 + 8);
__storeI64($l34 + 8, __add64($t351, 1));
$l54 = __add64($l54, -1);
$l57 = ($l57 + 56) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t352 = __loadI64($l43 + 28560);
F254::run($l27, $l64, $t352);
} while (false);
__copy($__bloodpdfEngineM, ($l43 + 25360) & 0xFFFFFFFF, ($l43 + 28568) & 0xFFFFFFFF, 3128);
__storeI64($l43 + 25352, 0);
__storeI64($l43 + 25344, 0);
__storeI64($l43 + 25336, 0);
$t353 = __loadF64($l8);
$l75 = $t353;
$t354 = __loadF64($l9);
$l76 = $t354;
$t355 = F933::run(($l43 + 25360) & 0xFFFFFFFF, ($l43 + 31696) & 0xFFFFFFFF, $l34, $l0, $l3, $l21, $l75, $l76, $l10, $l11, $l53, $l52, ($l43 + 25336) & 0xFFFFFFFF, $l51, $l42);
$l57 = $t355;
do {
do {
$t356 = __loadI64($l43 + 25344);
$t357 = ($t356 === 0);
if ($t357) { break 1; }
F706::run($l12, $l3, ($l43 + 25336) & 0xFFFFFFFF);
break 2;
} while (false);
$t358 = __loadI32($l43 + 25336);
$t359 = __loadI64($l43 + 25352);
F326::run($t358, 0, $t359);
} while (false);
do {
$t360 = ($l47 === 0);
if ($t360) { break 1; }
do {
do {
$t361 = __loadI328U($l43 + 28410);
$t362 = ($t361 !== 1);
if ($t362) { break 1; }
$t363 = __loadF64($l43 + 28168);
$l77 = $t363;
$t364 = __loadF64($l43 + 28176);
$l78 = $l77 * $t364;
break 2;
} while (false);
$t365 = __loadF64($l43 + 28168);
$l77 = $t365;
$t366 = __loadF64($l43 + 28176);
$l78 = $t366;
} while (false);
do {
$t367 = ($l78 != $l76);
if ($t367) { break 1; }
$t368 = ($l77 == $l75);
if ($t368) { break 2; }
} while (false);
__storeF64($l9, $l78);
__storeF64($l8, $l77);
F624::run($l22);
__fill($__bloodpdfEngineM, $l22, 0, 128);
$t369 = __loadI32($l23);
$t370 = __loadI64($l23 + 8);
$t371 = __loadI64($l23 + 16);
F934::run($t369, $t370, $t371);
__storeI64($l23 + 16, 0);
__storeI64($l23 + 8, 0);
__storeI64($l23, 0);
$t372 = __loadI64($l24 + 8);
$l60 = $t372;
$t373 = __loadI32($l24);
$l56 = $t373;
$l55 = 0;
$l54 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t374 = ($l54 === 64);
if ($t374) { break 2; }
$t375 = !__ltu64($l54, $l60);
if ($t375) { break 14; }
do {
$t376 = __loadI64($l24 + 16);
$t377 = ($t376 !== 0);
if ($t377) { break 1; }
__storeI64($l43 + 328, 0);
__storeI64($l43 + 320, $l60);
__storeI32($l43 + 316, 0);
__storeI32($l43 + 312, $l56);
F528::run(($l43 + 312) & 0xFFFFFFFF, $l60, $l60, 1011364563);
$t378 = __loadI32($l43 + 312);
$l56 = $t378;
$t379 = __loadI64($l43 + 320);
$l60 = $t379;
$t380 = __loadI64($l43 + 328);
__storeI64($l24 + 16, $t380);
__storeI64($l24 + 8, $l60);
__storeI32($l24 + 4, 0);
__storeI32($l24, $l56);
} while (false);
__storeI32((($l56 + $l55) & 0xFFFFFFFF), 4294967295);
$l54 = __add64($l54, 1);
$l55 = ($l55 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F171::run($l25);
$t381 = __loadI64($l13 + 8);
$l44 = $t381;
$t382 = __loadI32($l13);
$l58 = $t382;
} while (false);
$t383 = F935::run(($l43 + 31696) & 0xFFFFFFFF, $l59, ($l43 + 25360) & 0xFFFFFFFF);
__storeI32($l43 + 28348, $t383);
__copy($__bloodpdfEngineM, ($l43 + 312) & 0xFFFFFFFF, ($l43 + 25360) & 0xFFFFFFFF, 3128);
$t384 = F139::run($l12, ($l43 + 312) & 0xFFFFFFFF);
$l34 = $t384;
$t385 = !__ltu64($l46, $l44);
if ($t385) { break 12; }
do {
$t386 = __loadI64($l13 + 16);
$t387 = ($t386 !== 0);
if ($t387) { break 1; }
__storeI64($l43 + 328, 0);
__storeI64($l43 + 320, $l44);
__storeI32($l43 + 316, 0);
__storeI32($l43 + 312, $l58);
F528::run(($l43 + 312) & 0xFFFFFFFF, $l44, $l44, 1011364563);
$t388 = __loadI32($l43 + 312);
$l58 = $t388;
$t389 = __loadI64($l43 + 320);
$l54 = $t389;
$t390 = __loadI64($l43 + 328);
__storeI64($l13 + 16, $t390);
__storeI64($l13 + 8, $l54);
__storeI32($l13 + 4, 0);
__storeI32($l13, $l58);
} while (false);
__storeI32((($l58 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l34);
do {
$t391 = __loadI64($l35 + 8);
$t392 = ($t391 === 0);
if ($t392) { break 1; }
$t393 = __loadI64($l12 + 264);
$t394 = !__ltu64($l34, $t393);
if ($t394) { break 14; }
$t395 = __loadI32($l12 + 256);
$l55 = ($t395 + (__mul32($l34, 3128))) & 0xFFFFFFFF;
F928::run(($l43 + 22208) & 0xFFFFFFFF, $l55);
$t396 = __loadF64($l8);
$t397 = __loadF64($l9);
F936::run(($l43 + 22208) & 0xFFFFFFFF, $l55, $l35, $l0, $l3, $l21, $t396, $t397, $l10, $l11, $l53, $l52, $l42);
do {
$t398 = __loadI328U($l43 + 25294);
$t399 = ($t398 !== 1);
if ($t399) { break 1; }
$t400 = F935::run($l55, $l34, ($l43 + 22208) & 0xFFFFFFFF);
__storeI32($l43 + 25196, $t400);
__copy($__bloodpdfEngineM, ($l43 + 312) & 0xFFFFFFFF, ($l43 + 22208) & 0xFFFFFFFF, 3128);
$t401 = F139::run($l12, ($l43 + 312) & 0xFFFFFFFF);
F294::run($l14, $l3, $t401);
break 2;
} while (false);
F805::run(($l43 + 22208) & 0xFFFFFFFF);
} while (false);
do {
$t402 = __loadI64($l36 + 8);
$t403 = ($t402 === 0);
if ($t403) { break 1; }
$t404 = __loadI64($l12 + 264);
$t405 = !__ltu64($l34, $t404);
if ($t405) { break 15; }
$t406 = __loadI32($l12 + 256);
$l55 = ($t406 + (__mul32($l34, 3128))) & 0xFFFFFFFF;
F928::run(($l43 + 19080) & 0xFFFFFFFF, $l55);
$t407 = __loadF64($l8);
$t408 = __loadF64($l9);
F936::run(($l43 + 19080) & 0xFFFFFFFF, $l55, $l36, $l0, $l3, $l21, $t407, $t408, $l10, $l11, $l53, $l52, $l42);
do {
$t409 = __loadI328U($l43 + 22166);
$t410 = ($t409 !== 1);
if ($t410) { break 1; }
$t411 = F935::run($l55, $l34, ($l43 + 19080) & 0xFFFFFFFF);
__storeI32($l43 + 22068, $t411);
__copy($__bloodpdfEngineM, ($l43 + 312) & 0xFFFFFFFF, ($l43 + 19080) & 0xFFFFFFFF, 3128);
$t412 = F139::run($l12, ($l43 + 312) & 0xFFFFFFFF);
F294::run($l15, $l3, $t412);
break 2;
} while (false);
F805::run(($l43 + 19080) & 0xFFFFFFFF);
} while (false);
do {
$t413 = __loadI64($l37 + 8);
$t414 = ($t413 === 0);
if ($t414) { break 1; }
$t415 = __loadI64($l12 + 264);
$t416 = !__ltu64($l34, $t415);
if ($t416) { break 16; }
$t417 = __loadI32($l12 + 256);
$l55 = ($t417 + (__mul32($l34, 3128))) & 0xFFFFFFFF;
F928::run(($l43 + 15952) & 0xFFFFFFFF, $l55);
$t418 = __loadF64($l8);
$t419 = __loadF64($l9);
F936::run(($l43 + 15952) & 0xFFFFFFFF, $l55, $l37, $l0, $l3, $l21, $t418, $t419, $l10, $l11, $l53, $l52, $l42);
__copy($__bloodpdfEngineM, ($l43 + 312) & 0xFFFFFFFF, ($l43 + 15952) & 0xFFFFFFFF, 3128);
$t420 = F139::run($l12, ($l43 + 312) & 0xFFFFFFFF);
F294::run($l16, $l3, $t420);
} while (false);
do {
$t421 = __loadI64($l38 + 8);
$t422 = ($t421 === 0);
if ($t422) { break 1; }
$t423 = __loadI64($l12 + 264);
$t424 = !__ltu64($l34, $t423);
if ($t424) { break 17; }
$t425 = __loadI32($l12 + 256);
$l55 = ($t425 + (__mul32($l34, 3128))) & 0xFFFFFFFF;
F928::run(($l43 + 12824) & 0xFFFFFFFF, $l55);
$t426 = __loadF64($l8);
$t427 = __loadF64($l9);
F936::run(($l43 + 12824) & 0xFFFFFFFF, $l55, $l38, $l0, $l3, $l21, $t426, $t427, $l10, $l11, $l53, $l52, $l42);
$t428 = F935::run($l55, $l34, ($l43 + 12824) & 0xFFFFFFFF);
__storeI32($l43 + 15812, $t428);
__copy($__bloodpdfEngineM, ($l43 + 312) & 0xFFFFFFFF, ($l43 + 12824) & 0xFFFFFFFF, 3128);
$t429 = F139::run($l12, ($l43 + 312) & 0xFFFFFFFF);
F294::run($l17, $l3, $t429);
} while (false);
do {
$t430 = __loadI64($l39 + 8);
$t431 = ($t430 === 0);
if ($t431) { break 1; }
F547::run(($l43 + 72) & 0xFFFFFFFF, $l17, $l3);
$t432 = __loadI64($l12 + 264);
$t433 = __loadI64($l43 + 72);
$l54 = $t433;
$l55 = ((($l54 & 255) === 0)) ? $l34 : (((__shru64($l54, 32)) & 0xFFFFFFFF));
$t434 = !__ltu64($l55, $t432);
if ($t434) { break 18; }
$t435 = __loadI32($l12 + 256);
$l56 = ($t435 + (__mul32($l55, 3128))) & 0xFFFFFFFF;
F928::run(($l43 + 9696) & 0xFFFFFFFF, $l56);
$t436 = __loadF64($l8);
$t437 = __loadF64($l9);
F936::run(($l43 + 9696) & 0xFFFFFFFF, $l56, $l39, $l0, $l3, $l21, $t436, $t437, $l10, $l11, $l53, $l52, $l42);
$l4 = 4294967295;
do {
$t438 = __loadI328U($l43 + 12783);
$t439 = $t438;
if ($t439) { break 1; }
$t440 = F935::run($l56, $l55, ($l43 + 9696) & 0xFFFFFFFF);
$l4 = $t440;
} while (false);
__storeI32($l43 + 12684, $l4);
__copy($__bloodpdfEngineM, ($l43 + 312) & 0xFFFFFFFF, ($l43 + 9696) & 0xFFFFFFFF, 3128);
$t441 = F139::run($l12, ($l43 + 312) & 0xFFFFFFFF);
F294::run($l18, $l3, $t441);
} while (false);
$t442 = __loadI64($l12 + 264);
$l60 = $l34;
$t443 = !__ltu64($l60, $t442);
if ($t443) { break 18; }
$t444 = __loadI32($l12 + 256);
$t445 = __loadI328U((((($t444 + (__mul32($l34, 3128))) & 0xFFFFFFFF) + 3115) & 0xFFFFFFFF));
$t446 = ($t445 !== 1);
if ($t446) { break 19; }
$t447 = __loadI32($l32);
$l55 = $t447;
$t448 = __loadI64($l32 + 8);
$l54 = $t448;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t449 = ($l54 === 0);
if ($t449) { break 2; }
$t450 = __loadI64($l2 + 392);
$t451 = __loadI32($l55);
$l56 = $t451;
$t452 = !__ltu64($l56, $t450);
if ($t452) { break 22; }
$t453 = __loadI32($l2 + 384);
F930::run($l40, ($t453 + (__mul32($l56, 144))) & 0xFFFFFFFF);
$l54 = __add64($l54, -1);
$l55 = ($l55 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F928::run(($l43 + 6568) & 0xFFFFFFFF, ($l43 + 31696) & 0xFFFFFFFF);
F75::run(($l43 + 56) & 0xFFFFFFFF, 0, 0, 0, 112, 1011364563);
$t454 = __loadI64($l43 + 64);
$l54 = $t454;
$t455 = __loadI32($l43 + 56);
$l55 = $t455;
__storeI328($l55 + 32, 4);
__storeI64($l55 + 24, 0);
__storeI64($l55 + 16, 8);
__storeI32($l55 + 12, 0);
__storeI32($l55 + 8, 1057682);
__storeI328($l55, 5);
$t456 = __loadI32($l43 + 8712);
$t457 = __loadI64($l43 + 8720);
$t458 = __loadI64($l43 + 8728);
F818::run($t456, $t457, $t458);
__storeI328($l43 + 9654, 1);
__storeI64($l43 + 8728, $l54);
__storeI64($l43 + 8720, 1);
__storeI32($l43 + 8716, 0);
__storeI32($l43 + 8712, $l55);
__storeI328($l43 + 9626, 7);
__storeI3216($l43 + 9618, 0);
__storeI64($l43 + 9384, 0);
$t459 = __loadF64($l43 + 34504);
__storeF64($l43 + 9376, $t459 * (0.75));
do {
$t460 = __loadI64($l40 + 8);
$t461 = ($t460 === 0);
if ($t461) { break 1; }
$t462 = __loadI32($l49);
$l55 = $t462;
$t463 = __loadF64($l8);
$t464 = __loadF64($l9);
F936::run(($l43 + 6568) & 0xFFFFFFFF, ($l43 + 31696) & 0xFFFFFFFF, $l40, $l0, (($l55 === 4294967295)) ? $l3 : $l55, $l21, $t463, $t464, $l10, $l11, $l53, $l52, $l42);
} while (false);
F805::run(($l43 + 31696) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l43 + 312) & 0xFFFFFFFF, ($l43 + 6568) & 0xFFFFFFFF, 3128);
$t465 = F139::run($l12, ($l43 + 312) & 0xFFFFFFFF);
F294::run($l19, $l3, $t465);
$t466 = __loadI32($l33);
$l55 = $t466;
$t467 = __loadI64($l33 + 8);
$l54 = $t467;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t468 = ($l54 === 0);
if ($t468) { break 2; }
$t469 = __loadI64($l2 + 392);
$t470 = __loadI32($l55);
$l56 = $t470;
$t471 = !__ltu64($l56, $t469);
if ($t471) { break 23; }
$t472 = __loadI32($l2 + 384);
F930::run($l41, ($t472 + (__mul32($l56, 144))) & 0xFFFFFFFF);
$l54 = __add64($l54, -1);
$l55 = ($l55 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t473 = __loadI64($l12 + 264);
$t474 = !__ltu64($l60, $t473);
if ($t474) { break 22; }
$t475 = __loadI32($l12 + 256);
$l55 = ($t475 + (__mul32($l34, 3128))) & 0xFFFFFFFF;
F928::run(($l43 + 3440) & 0xFFFFFFFF, $l55);
F75::run(($l43 + 40) & 0xFFFFFFFF, 0, 1, 0, 112, 1011364563);
$t476 = __loadI64($l43 + 48);
$l54 = $t476;
$t477 = __loadI32($l43 + 40);
$l2 = $t477;
__storeI328($l2 + 32, 4);
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 8);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, 1057682);
__storeI328($l2, 5);
__storeI64((($l2 + 136) & 0xFFFFFFFF), 0);
__storeI64((($l2 + 128) & 0xFFFFFFFF), 2);
__storeI32((($l2 + 124) & 0xFFFFFFFF), 0);
__storeI32((($l2 + 120) & 0xFFFFFFFF), 1093922);
__storeI328((($l2 + 112) & 0xFFFFFFFF), 0);
$t478 = __loadI32($l43 + 5584);
$t479 = __loadI64($l43 + 5592);
$t480 = __loadI64($l43 + 5600);
F818::run($t478, $t479, $t480);
__storeI328($l43 + 6526, 1);
__storeI64($l43 + 5600, $l54);
__storeI64($l43 + 5592, 2);
__storeI32($l43 + 5588, 0);
__storeI32($l43 + 5584, $l2);
do {
$t481 = __loadI64($l41 + 8);
$t482 = ($t481 === 0);
if ($t482) { break 1; }
$t483 = __loadF64($l8);
$t484 = __loadF64($l9);
F936::run(($l43 + 3440) & 0xFFFFFFFF, $l55, $l41, $l0, $l3, $l21, $t483, $t484, $l10, $l11, $l53, $l52, $l42);
} while (false);
__copy($__bloodpdfEngineM, ($l43 + 312) & 0xFFFFFFFF, ($l43 + 3440) & 0xFFFFFFFF, 3128);
$t485 = F139::run($l12, ($l43 + 312) & 0xFFFFFFFF);
F294::run($l20, $l3, $t485);
break 23;
} while (false);
F48::run(505682281, 914);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 936);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 949);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 962);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 975);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 988);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1001);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1018);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 1018);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 1018);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1154);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1209);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1264);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1303);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1359);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1414);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F805::run(($l43 + 31696) & 0xFFFFFFFF);
break 4;
} while (false);
F48::run(505682281, 1425);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1521);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1531);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t486 = ($l1 === 0);
if ($t486) { break 1; }
do {
$t487 = __loadI64($l12 + 264);
$t488 = !__ltu64($l60, $t487);
if ($t488) { break 1; }
$t489 = __loadI32($l12 + 256);
$t490 = __loadI328U((((($t489 + (__mul32($l34, 3128))) & 0xFFFFFFFF) + 3115) & 0xFFFFFFFF));
$t491 = $t490;
if ($t491) { break 2; }
F547::run(($l43 + 24) & 0xFFFFFFFF, $l22, $l48);
$t492 = __loadI32($l23 + 8);
$l2 = $t492;
$t493 = __loadI64($l43 + 24);
$l54 = $t493;
F644::run($l43, $l74, $l61, 1011364563);
$t494 = __loadI64($l43 + 16);
__storeI64($l43 + 288, $t494);
$t495 = __loadI64($l43 + 8);
__storeI64($l43 + 280, $t495);
$t496 = __loadI64($l43);
__storeI64($l43 + 272, $t496);
$t497 = __loadI64($l26);
__storeI64($l43 + 248, $t497);
$t498 = __loadI64($l26 + 8);
__storeI64($l43 + 256, $t498);
$t499 = __loadI64($l26 + 16);
__storeI64($l43 + 264, $t499);
F503::run(($l43 + 248) & 0xFFFFFFFF);
__storeI32($l43 + 308, ((($l54 & 255) === 0)) ? 4294967295 : (((__shru64($l54, 32)) & 0xFFFFFFFF)));
__storeI32($l43 + 304, $l34);
__storeI32($l43 + 300, $l5);
__storeI32($l43 + 296, $l59);
$t500 = F68::run($l23, 64, 1011364563);
__copy($__bloodpdfEngineM, $t500, ($l43 + 248) & 0xFFFFFFFF, 64);
F294::run($l22, $l48, $l2);
break 2;
} while (false);
F48::run(505682281, 1587);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l43 + 34928) & 0xFFFFFFFF;
return $l57;
}
}
