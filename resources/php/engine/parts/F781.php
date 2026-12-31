<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F781 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0.0;
$l37 = 0;
$l38 = 0;
$l39 = 0.0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0.0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0;
$l54 = 0.0;
$l55 = 0;
$l56 = 0.0;
$l57 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 832) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$t0 = __loadI328U($l1);
$l8 = $t0;
__storeI328($l1, 0);
do {
$t1 = ($l8 === 0);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + 88) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
__storeI64($l7 + 120, 0);
__storeI64($l7 + 128, 0);
__storeI64($l7 + 136, 0);
do {
do {
$t2 = __loadI64($l0 + 3728);
$t3 = __loadI32($l7 + 172);
$l8 = $t3;
$t4 = !__ltu64($l8, $t2);
if ($t4) { break 1; }
do {
$t5 = __loadI64($l0 + 4440);
$t6 = __loadI32($l7 + 176);
$l9 = $t6;
$t7 = __ltu64($l9, $t5);
if ($t7) { break 1; }
F41::run(1174255896, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = __loadI64($l1 + 48);
$l10 = $t8;
$t9 = __loadI32($l1 + 40);
$l11 = $t9;
$t10 = __loadI32($l0 + 3720);
$l8 = ($t10 + (__mul32($l8, 2936))) & 0xFFFFFFFF;
$t11 = __loadI32($l8 + 2816);
$l12 = $t11;
$l13 = (($l12 > 1)) ? $l12 : 1;
$t12 = __loadI32($l8 + 2812);
$l12 = $t12;
$l14 = (($l12 > 1)) ? $l12 : 1;
$t13 = __loadI328U($l8 + 2899);
$l15 = $t13;
$t14 = __loadI32($l0 + 4432);
$l8 = ($t14 + (__mul32($l9, 96))) & 0xFFFFFFFF;
$t15 = __loadF64($l8 + 64);
$l16 = $t15;
$t16 = __loadF64($l8 + 32);
$l17 = $t16;
$t17 = __loadF64($l8 + 80);
$l18 = $t17;
$t18 = __loadF64($l8 + 48);
$l19 = $t18;
$l20 = ($l0 + 4304) & 0xFFFFFFFF;
$t19 = __loadI32($l0 + 4728);
$t20 = __loadI64($l0 + 4736);
$l21 = $t20;
F175::run(($l7 + 680) & 0xFFFFFFFF, ($l7 + 88) & 0xFFFFFFFF, $l20, (($l21 === 0)) ? 437376 : $t19, $l21);
$l19 = $l19 + $l18;
$l22 = $l17 + $l16;
$l21 = 0;
$l8 = 0;
$l23 = 0;
$l24 = 0;
do {
$l25 = (int)(($l10 === 0));
$t21 = $l25;
if ($t21) { break 1; }
F138::run(($l7 + 64) & 0xFFFFFFFF, 0, 0, 0, 8, $l10, 0, 2348511793);
$t22 = __loadI32($l7 + 64);
$l23 = $t22;
$t23 = __loadI64($l7 + 80);
$l24 = $t23;
} while (false);
$l26 = ($l0 + 3464) & 0xFFFFFFFF;
$l12 = ($l1 + 40) & 0xFFFFFFFF;
$l27 = $l13;
$l28 = $l14;
$l29 = ($l0 + 4728) & 0xFFFFFFFF;
$l1 = ($l11 + 24) & 0xFFFFFFFF;
$l17 = $l22 + $l19;
$t24 = __loadF64($l7 + 688);
$l18 = $t24;
break 2;
} while (false);
F41::run(1174255896, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l10 === $l21);
if ($t25) { break 2; }
$l9 = ($l1 + 4294967280) & 0xFFFFFFFF;
$t26 = __loadF64($l9);
$l16 = $t26 - $l18;
$l16 = (($l16 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l16))[1]) & 9223372036854775807))) ? (0.0) : $l16) : (0.0);
do {
$t27 = __ltu64($l21, $l24);
if ($t27) { break 1; }
F68::run(($l7 + 48) & 0xFFFFFFFF, $l23, $l21, $l24, 8, 2348511793);
$t28 = __loadI32($l7 + 48);
$l23 = $t28;
$t29 = __loadI64($l7 + 56);
$l24 = $t29;
} while (false);
__storeF64((($l23 + $l8) & 0xFFFFFFFF), $l16);
$l21 = __add64($l21, 1);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t30 = __loadF64($l1);
$l30 = $t30;
$t31 = __loadF64($l9);
$l18 = $l30 + $t31;
$l17 = ($l17 + $l16) + $l30;
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F783::run(($l7 + 656) & 0xFFFFFFFF, $l12);
$t32 = __loadF64($l7 + 112);
$l16 = $t32;
$l31 = (($l16 > ($l17 + (0.5)))) ? $l16 : (($l25) ? ((($l16 > (0.5))) ? $l16 : (0.0)) : (0.0));
$l32 = __sub64(0, $l10);
$l33 = ($l0 + 4056) & 0xFFFFFFFF;
$l34 = ($l7 + 392) & 0xFFFFFFFF;
$t33 = __loadI32($l0 + 5168);
$l35 = $t33;
$t34 = F55::run($l16, $l17);
$l36 = $t34;
$t35 = __loadI32($l7 + 656);
$l14 = $t35;
$t36 = __loadI64($l7 + 672);
$l37 = $t36;
$t37 = __loadI64($l7 + 664);
$l38 = $t37;
$l39 = 0.0;
$l40 = 0;
$l41 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l42 = (int)(__ltu64($l40, $l10));
$t38 = $l42;
if ($t38) { break 1; }
$t39 = (((int)(($l31 > (0.5)))) === 0);
if ($t39) { break 3; }
} while (false);
$l9 = $l15 & 1;
$l43 = $l41 & 1;
$l44 = ($l43) ? $l22 : (($l9) ? $l22 : (0.0));
$l13 = $l25 & $l41;
$l1 = ($l40 & 0xFFFFFFFF);
$l11 = ($l23 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l21 = __sub64($l38, $l40);
$l45 = (__ltu64($l38, $l21)) ? 0 : $l21;
$l21 = __sub64($l10, $l40);
$l46 = (__ltu64($l10, $l21)) ? 0 : $l21;
$l47 = __add64($l46, $l40);
$l48 = __add64($l32, $l40);
$l49 = __add64($l32, ((__ltu64($l40, $l10)) ? $l40 : $l10));
$l50 = ($l14 + (__mul32($l1, 112))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t40 = F350::run($l0);
$l51 = $t40;
$l52 = $l51 + (0.5);
$t41 = (($l13 & ((int)(($l44 > $l52)))) === 0);
if ($t41) { break 1; }
$t42 = __loadI328U($l0 + 5205);
$t43 = ($t42 === 0);
if ($t43) { break 2; }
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
$t44 = __loadI64($l0 + 4760);
$t45 = __loadI32($l0 + 5168);
$l1 = $t45;
$t46 = !__ltu64($l1, $t44);
if ($t46) { break 1; }
$t47 = __loadI32($l0 + 4752);
$l12 = ($t47 + (__mul32($l1, 896))) & 0xFFFFFFFF;
$t48 = __loadI64($l12 + 744);
$l53 = $t48;
$t49 = __loadF64($l12 + 880);
$l16 = $t49;
$l21 = 0;
$l1 = $l50;
$l8 = $l11;
$t50 = __loadF64($l12 + 872);
$l54 = $t50;
$l18 = $l54;
$l17 = $l44;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t51 = (((int)(((__add64($l49, $l21)) === 0))) === 0);
if ($t51) { break 1; }
$l1 = 0;
$l55 = $l47;
$l21 = $l46;
break 3;
} while (false);
$t52 = ($l45 === $l21);
if ($t52) { break 4; }
do {
do {
$t53 = __loadI328U($l1);
$t54 = $t53;
if ($t54) { break 1; }
$l30 = 0.0;
break 2;
} while (false);
$t55 = __loadF64((($l1 + 32) & 0xFFFFFFFF));
$l30 = $t55;
} while (false);
$t56 = __loadF64($l8);
$l56 = $t56;
F779::run(($l7 + 624) & 0xFFFFFFFF, $l0, $l1, $l18, $l16, $l53);
do {
$l16 = ($l9) ? $l19 : (0.0);
$l53 = __add64((__add64($l48, $l21)), 1);
$l17 = $l17 + ($l30 + $l56);
$t57 = __loadF64($l7 + 624);
$l18 = $t57;
$t58 = ((($l53 !== 0)) ? $l16 : ((($l31 <= $l52)) ? $l19 : $l16)) + $l17;
$l16 = $l51 - ($l18 - $l54);
$l16 = (($l16 < (0.0))) ? (0.5) : ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l16))[1]) & 9223372036854775807))) ? (0.5) : (((($l16 > (0.0))) ? $l16 : (0.0)) + (0.5)));
$t59 = (((int)(($t58 <= $l16))) === 0);
if ($t59) { break 1; }
$t60 = __loadI64($l7 + 640);
$l53 = $t60;
$t61 = __loadF64($l7 + 632);
$l16 = $t61;
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l21 = __add64($l21, 1);
continue 2;
} while (false);
break;
}
$l55 = __add64($l40, $l21);
$l1 = ((((int)(($l53 === 0))) & ($l15 ^ 4294967295)) & ((int)(($l19 > (0.0))))) & ((int)(($l17 <= $l16)));
} while (false);
do {
$t62 = !__ltu64($l21, $l28);
if ($t62) { break 1; }
$t63 = !__ltu64($l55, $l10);
if ($t63) { break 1; }
$t64 = __loadI328U($l0 + 5205);
$t65 = $t64;
if ($t65) { break 1; }
$t66 = $l1 & ((int)(($l21 !== 0)));
if ($t66) { break 1; }
$t67 = $l42;
if ($t67) { break 11; }
F41::run(1174255896, 385);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t68 = !__ltu64($l40, $l10);
if ($t68) { break 1; }
$t69 = ($l21 !== 0);
if ($t69) { break 1; }
$t70 = __loadI328U($l0 + 5205);
$t71 = ($t70 !== 1);
if ($t71) { break 11; }
$t72 = __loadF64($l11);
$t73 = ($t72 > (0.0));
if ($t73) { break 11; }
$l21 = 1;
} while (false);
$l49 = __add64($l40, $l21);
$t74 = __ltu64($l49, $l40);
if ($t74) { break 3; }
$l53 = __sub64($l10, $l49);
$t75 = __ltu64($l10, $l53);
if ($t75) { break 4; }
do {
$t76 = ($l53 === 0);
if ($t76) { break 1; }
$t77 = !__ltu64($l53, $l27);
if ($t77) { break 1; }
$t78 = !__ltu64($l28, $l21);
if ($t78) { break 1; }
$l53 = __sub64($l27, $l53);
$l49 = __sub64($l21, $l53);
$l49 = (__ltu64($l28, $l49)) ? $l49 : $l28;
$l21 = (__ltu64($l53, $l21)) ? ((__ltu64($l49, $l21)) ? $l49 : $l21) : $l28;
$l49 = __add64($l21, $l40);
} while (false);
$l1 = 0;
$l13 = 0;
do {
$l42 = (int)(__ltu64($l49, $l10));
$t79 = $l42;
if ($t79) { break 1; }
$l13 = 1;
$t80 = ($l31 <= $l52);
if ($t80) { break 1; }
$t81 = F377::run($l0);
$t82 = ($t81 < (1.0));
if ($t82) { break 1; }
$t83 = __loadI32($l0 + 5168);
$l8 = $t83;
$l12 = ($l8 - $l35) & 0xFFFFFFFF;
$t84 = ($l12 > $l8);
if ($t84) { break 6; }
$l13 = (int)(($l12 > 9999));
} while (false);
$l16 = ($l9) ? $l19 : (0.0);
$t85 = __loadI32($l0 + 5168);
$l50 = $t85;
$t86 = F358::run($l0);
$l17 = $t86;
$t87 = F359::run($l0);
$t88 = __loadF64($l0 + 5112);
$l30 = $t87 + $t88;
$l45 = 0;
$l48 = 0;
do {
$t89 = ($l21 === 0);
if ($t89) { break 1; }
F138::run(($l7 + 24) & 0xFFFFFFFF, 0, 0, 0, 104, $l21, 0, 2348511793);
$t90 = __loadI32($l7 + 24);
$l1 = $t90;
$t91 = __loadI64($l7 + 40);
$l48 = $t91;
} while (false);
$l56 = ($l13) ? $l19 : $l16;
$l16 = $l2 + $l17;
__storeI64($l7 + 616, $l48);
__storeI64($l7 + 608, 0);
__storeI32($l7 + 604, 0);
__storeI32($l7 + 600, $l1);
$l17 = 0.0;
$l52 = $l44 + $l30;
$l18 = $l52;
$l53 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = ((__add64($l40, $l53)) & 0xFFFFFFFF);
$l1 = __mul32($l8, 112);
$l12 = ($l8 + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t92 = ($l21 === $l53);
if ($t92) { break 3; }
$t93 = !__ltu64((__add64($l40, $l53)), $l38);
if ($t93) { break 9; }
do {
$t94 = ($l37 !== 0);
if ($t94) { break 1; }
__storeI64($l7 + 808, 0);
__storeI64($l7 + 824, 0);
__storeI64($l7 + 816, $l38);
__storeI32($l7 + 808, $l14);
F788::run(($l7 + 808) & 0xFFFFFFFF, $l38, $l38, 2348511793);
__storeI64($l7 + 656, 0);
$t95 = __loadI32($l7 + 808);
$l14 = $t95;
__storeI32($l7 + 656, $l14);
$t96 = __loadI64($l7 + 824);
$l37 = $t96;
$t97 = __loadI64($l7 + 816);
$l38 = $t97;
} while (false);
$l53 = __add64($l53, 1);
$l8 = ($l14 + $l1) & 0xFFFFFFFF;
$t98 = __loadI328U($l8);
$l11 = $t98;
__copy($__bloodpdfEngineM, ($l7 + 385) & 0xFFFFFFFF, ($l8 + 1) & 0xFFFFFFFF, 111);
__storeI328($l8, 0);
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$t99 = ($l11 === 0);
if ($t99) { continue 1; }
break;
}
__copy($__bloodpdfEngineM, ($l7 + 496) & 0xFFFFFFFF, $l34, 104);
do {
$t100 = !__ltu64((__add64((__add64($l40, $l53)), -1)), $l10);
if ($t100) { break 1; }
$t101 = __loadF64((($l23 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l54 = $t101;
$l57 = $l18 + $l54;
$t102 = __loadF64($l7 + 504);
F360::run(($l7 + 496) & 0xFFFFFFFF, $l16, $l57 - $t102, $l33, $l29);
F361::run($l0, ($l7 + 496) & 0xFFFFFFFF, $l50);
$l17 = $l17 + $l54;
$t103 = __loadF64($l7 + 520);
$l18 = $t103;
$t104 = __loadI32($l7 + 600);
$l1 = $t104;
do {
$t105 = __ltu64($l45, $l48);
if ($t105) { break 1; }
F68::run(($l7 + 8) & 0xFFFFFFFF, $l1, $l45, $l48, 104, 2348511793);
__storeI64($l7 + 600, 0);
$t106 = __loadI32($l7 + 8);
$l1 = $t106;
__storeI32($l7 + 600, $l1);
$t107 = __loadI64($l7 + 16);
$l48 = $t107;
__storeI64($l7 + 616, $l48);
} while (false);
$l17 = $l17 + $l18;
$l18 = $l57 + $l18;
__copy($__bloodpdfEngineM, ($l1 + (__mul32((($l45 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l7 + 496) & 0xFFFFFFFF, 104);
$l45 = __add64($l45, 1);
__storeI64($l7 + 608, $l45);
continue 2;
} while (false);
break;
}
F41::run(1174255896, 541);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = $l56 + ($l44 + $l17);
$l18 = ($l13) ? $l18 : ((($l51 > $l18)) ? $l51 : $l18);
do {
$t108 = (((int)(($l31 > (0.5)))) === 0);
if ($t108) { break 1; }
$t109 = F54::run($l31, $l51);
$t110 = F55::run($l18, $t109);
$l18 = $t110;
$l31 = ($l13) ? (0.0) : ($l31 - $l18);
} while (false);
__storeF64($l7 + 376, $l18);
$t111 = __loadF64($l7 + 104);
__storeF64($l7 + 368, $t111);
__storeF64($l7 + 360, $l30);
__storeF64($l7 + 344, $l17);
$t112 = __loadF64($l7 + 696);
__storeF64($l7 + 336, $t112);
__storeF64($l7 + 328, $l52);
$t113 = __loadF64($l7 + 88);
__storeF64($l7 + 352, $l16 + $t113);
$t114 = __loadF64($l7 + 680);
__storeF64($l7 + 320, $l16 + $t114);
do {
$t115 = ($l43 === 0);
if ($t115) { break 1; }
F379::run($l0, ($l7 + 88) & 0xFFFFFFFF, $l50, $l30);
} while (false);
F789::run(($l7 + 216) & 0xFFFFFFFF, ($l7 + 88) & 0xFFFFFFFF, ($l7 + 352) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, $l41, $l13, ($l7 + 600) & 0xFFFFFFFF, $l26, $l20, $l29);
do {
$t116 = $l9;
if ($t116) { break 1; }
$t117 = $l41 & $l13;
if ($t117) { break 1; }
$t118 = F254::run(($l7 + 216) & 0xFFFFFFFF, $l29);
$l21 = $t118;
$t119 = __loadI64($l0 + 4736);
$l53 = $t119;
$t120 = !__ltu64($l21, $l53);
if ($t120) { break 8; }
$l1 = ($l41 ^ 4294967295) & 1;
$l9 = ($l13) ? $l1 : ($l1 | 2);
$t121 = __loadI32($l0 + 4728);
$l8 = $t121;
do {
$t122 = __loadI64($l0 + 4744);
$t123 = ($t122 !== 0);
if ($t123) { break 1; }
__storeI64($l7 + 784, 0);
__storeI64($l7 + 800, 0);
__storeI64($l7 + 792, $l53);
__storeI32($l7 + 784, $l8);
F255::run(($l7 + 784) & 0xFFFFFFFF, $l53, $l53, 2348511793);
$t124 = __loadI32($l7 + 784);
$l8 = $t124;
__storeI32($l29, $l8);
$t125 = __loadI64($l7 + 792);
__storeI64($l29 + 8, $t125);
$t126 = __loadI64($l7 + 800);
__storeI64($l29 + 16, $t126);
} while (false);
$l1 = __mul32((($l21 & 0xFFFFFFFF)), 672);
__storeF64((($l8 + $l1) & 0xFFFFFFFF) + 576, $l39);
$t127 = __loadI32($l29);
__storeF64((($t127 + $l1) & 0xFFFFFFFF) + 584, $l36);
$t128 = __loadI32($l29);
__storeI328((($t128 + $l1) & 0xFFFFFFFF) + 670, $l9);
} while (false);
do {
$t129 = ($l43 === 0);
if ($t129) { break 1; }
do {
$t130 = __loadI3216U($l7 + 188);
$l1 = $t130;
$t131 = ($l1 === 0);
if ($t131) { break 1; }
$l21 = $l1;
$t132 = __loadF64($l7 + 96);
$l17 = $l30 - $t132;
$t133 = __loadI32($l7 + 184);
$l8 = $t133;
$l53 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t134 = ($l21 === 0);
if ($t134) { break 2; }
F362::run($l33, $l53, $l16, $l17);
$l21 = __add64($l21, -1);
$l53 = __add64($l53, 1);
continue 1;
}
} while (false);
__storeI3216($l7 + 316, $l1);
__storeI32($l7 + 312, $l8);
} while (false);
$t135 = __loadI32($l7 + 180);
$l1 = $t135;
$t136 = ($l1 === 4294967295);
if ($t136) { break 1; }
$t137 = __loadI64($l0 + 4736);
$l21 = $t137;
$t138 = !__ltu64($l1, $l21);
if ($t138) { break 1; }
$t139 = __loadI32($l29);
$l8 = $t139;
$l1 = __mul32($l1, 672);
$t140 = __loadI64((((($l8 + $l1) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF));
$t141 = ($t140 === 0);
if ($t141) { break 1; }
do {
$t142 = __loadI64($l0 + 4744);
$t143 = ($t142 !== 0);
if ($t143) { break 1; }
__storeI64($l7 + 760, 0);
__storeI64($l7 + 776, 0);
__storeI64($l7 + 768, $l21);
__storeI32($l7 + 760, $l8);
F255::run(($l7 + 760) & 0xFFFFFFFF, $l21, $l21, 2348511793);
$t144 = __loadI32($l7 + 760);
$l8 = $t144;
__storeI32($l29, $l8);
$t145 = __loadI64($l7 + 768);
__storeI64($l29 + 8, $t145);
$t146 = __loadI64($l7 + 776);
__storeI64($l29 + 16, $t146);
} while (false);
$l1 = ($l8 + $l1) & 0xFFFFFFFF;
$t147 = __loadI64($l1 + 240);
$l21 = $t147;
__storeI64($l1 + 240, 0);
$t148 = __loadI64($l1 + 248);
$l53 = $t148;
__storeI64($l1 + 248, 0);
$t149 = __loadI64($l1 + 256);
$l45 = $t149;
__storeI64($l1 + 256, 0);
__storeI64($l7 + 208, $l45);
__storeI64($l7 + 200, $l53);
__storeI64($l7 + 192, $l21);
$t150 = F254::run(($l7 + 216) & 0xFFFFFFFF, $l29);
$l21 = $t150;
$t151 = __loadI64($l0 + 4736);
$l53 = $t151;
$t152 = !__ltu64($l21, $l53);
if ($t152) { break 9; }
$t153 = __loadI32($l0 + 4728);
$l1 = $t153;
do {
$t154 = __loadI64($l0 + 4744);
$t155 = ($t154 !== 0);
if ($t155) { break 1; }
__storeI64($l7 + 736, 0);
__storeI64($l7 + 752, 0);
__storeI64($l7 + 744, $l53);
__storeI32($l7 + 736, $l1);
F255::run(($l7 + 736) & 0xFFFFFFFF, $l53, $l53, 2348511793);
$t156 = __loadI32($l7 + 736);
$l1 = $t156;
__storeI32($l29, $l1);
$t157 = __loadI64($l7 + 744);
__storeI64($l29 + 8, $t157);
$t158 = __loadI64($l7 + 752);
__storeI64($l29 + 16, $t158);
} while (false);
$l1 = ($l1 + (__mul32((($l21 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
$t159 = __loadI32($l1 + 240);
$t160 = __loadI64($l1 + 248);
$t161 = __loadI64($l1 + 256);
F420::run($t159, $t160, $t161);
$t162 = __loadI64($l7 + 208);
__storeI64($l1 + 256, $t162);
$t163 = __loadI64($l7 + 200);
__storeI64($l1 + 248, $t163);
$t164 = __loadI64($l7 + 192);
__storeI64($l1 + 240, $t164);
} while (false);
$t165 = __loadI64($l0 + 4760);
$l21 = $t165;
$t166 = !__ltu64($l50, $l21);
if ($t166) { break 9; }
$t167 = __loadI32($l0 + 4752);
$l1 = $t167;
do {
$t168 = __loadI64($l0 + 4768);
$t169 = ($t168 !== 0);
if ($t169) { break 1; }
__storeI64($l7 + 712, 0);
__storeI64($l7 + 728, 0);
__storeI64($l7 + 720, $l21);
__storeI32($l7 + 712, $l1);
F363::run(($l7 + 712) & 0xFFFFFFFF, $l21, $l21, 2348511793);
$t170 = __loadI32($l7 + 712);
$l1 = $t170;
__storeI32($l0 + 4752, $l1);
$t171 = __loadI64($l7 + 720);
__storeI64($l0 + 4760, $t171);
$t172 = __loadI64($l7 + 728);
__storeI64($l0 + 4768, $t172);
} while (false);
$l39 = $l39 + $l18;
F272::run(((($l1 + (__mul32($l50, 896))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l7 + 216) & 0xFFFFFFFF);
$l41 = 0;
__storeI328($l0 + 5205, 0);
$t173 = __loadF64($l0 + 5112);
__storeF64($l0 + 5112, $l18 + $t173);
do {
$t174 = $l42;
if ($t174) { break 1; }
$l40 = $l49;
$t175 = (((int)(($l31 > (0.5)))) === 0);
if ($t175) { continue 14; }
} while (false);
do {
$t176 = !__ltu64($l49, $l10);
if ($t176) { break 1; }
__storeI64((($l23 + (((($l49 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
} while (false);
F388::run($l0);
$t177 = __loadI6432U($l0 + 5168);
F390::run($l0, $l3, $l4, $l5, $l6, $t177);
$l40 = $l49;
continue 13;
} while (false);
F41::run(1174255896, 211);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1174255896, 254);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1174255896, 430);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1174255896, 428);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1174255896, 489);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1174255896, 531);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1174255896, 706);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1174255896, 811);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1174255896, 823);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l11, 0);
} while (false);
F388::run($l0);
continue 1;
}
break;
}
} while (false);
$t178 = __loadI32($l7 + 656);
F795::run($t178, $l38, $l37);
do {
$t179 = ($l24 === 0);
if ($t179) { break 1; }
F70::run($l23);
} while (false);
F141::run(0, 0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 832) & 0xFFFFFFFF;
}
}
