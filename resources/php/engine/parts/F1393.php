<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1393 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0.0;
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
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l12 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
$t0 = __loadI328U($l9 + 3);
$l13 = $t0;
$t1 = ($l13 === 0);
if ($t1) { break 1; }
$t2 = __loadF64($l5 + 16);
$l14 = $t2;
$t3 = ($l14 <= (0.0));
if ($t3) { break 1; }
$t4 = __loadF64($l5 + 24);
$l15 = $t4;
$t5 = ($l15 <= (0.0));
if ($t5) { break 1; }
do {
$l16 = $l4 & 1;
$t6 = $l16;
if ($t6) { break 1; }
$t7 = (((int)(($l10 <= (0.25)))) === 0);
if ($t7) { break 1; }
F1392::run($l0, $l1, $l2, $l3, $l5, $l7, $l9, $l11);
break 2;
} while (false);
$t8 = __loadF64($l5);
$l17 = $t8;
do {
do {
$t9 = ($l16 === 0);
if ($t9) { break 1; }
$t10 = __loadF64($l8);
$l18 = $t10;
$t11 = F157::run($l17, $l18);
$l19 = $t11;
$t12 = __loadF64($l5 + 8);
$l20 = $t12;
$t13 = __loadF64($l8 + 8);
$l21 = $t13;
$t14 = F157::run($l20, $l21);
$l22 = $t14;
$t15 = __loadF64($l8 + 16);
$t16 = F152::run($l14 + $l17, $l18 + $t15);
$l14 = $t16;
$t17 = __loadF64($l8 + 24);
$t18 = F152::run($l15 + $l20, $l21 + $t17);
$l20 = $t18;
break 2;
} while (false);
$l14 = $l14 + $l17;
$t19 = __loadF64($l5 + 8);
$l22 = $t19;
$l20 = $l15 + $l22;
$l19 = $l17;
} while (false);
$l17 = (\ceil(($l10 * (3.0)))) + (1.0);
$l18 = $l14 + $l17;
$l19 = $l19 - $l17;
$l14 = 0.0;
$l15 = 0.0;
do {
$t20 = __loadF64($l1);
$t21 = (((int)(((\abs(($t20 + (-1.0)))) < (1.0E-5)))) === 0);
if ($t21) { break 1; }
$l14 = 0.0;
$l15 = 0.0;
$t22 = __loadF64($l1 + 24);
$t23 = (((int)(((\abs(($t22 + (-1.0)))) < (1.0E-5)))) === 0);
if ($t23) { break 1; }
$l14 = 0.0;
$l15 = 0.0;
$t24 = __loadF64($l1 + 8);
$t25 = (((int)(((\abs($t24)) < (1.0E-5)))) === 0);
if ($t25) { break 1; }
$l14 = 0.0;
$l15 = 0.0;
$t26 = __loadF64($l1 + 16);
$t27 = (((int)(((\abs($t26)) < (1.0E-5)))) === 0);
if ($t27) { break 1; }
$t28 = __loadF64($l1 + 32);
$l14 = $t28;
$t29 = __loadF64($l1 + 40);
$l15 = -$t29;
} while (false);
$l23 = ((\floor((__fdiv(($l19 + $l14), (0.48))))) * (0.48)) - $l14;
$l24 = (((\ceil((__fdiv(($l18 + $l14), (0.48))))) * (0.48)) - $l14) - $l23;
$t30 = ($l24 <= (0.0));
if ($t30) { break 1; }
$l25 = ((\floor((__fdiv((($l22 - $l17) + $l15), (0.48))))) * (0.48)) - $l15;
$l26 = (((\ceil((__fdiv((($l20 + $l17) + $l15), (0.48))))) * (0.48)) - $l15) - $l25;
$t31 = ($l26 <= (0.0));
if ($t31) { break 1; }
$t32 = F152::run($l24, $l26);
$t33 = F152::run(1.0, $t32);
$t34 = F157::run(4.166666666666667, __fdiv((((($l24 * $l26) <= (60000.0))) ? (1200.0) : (512.0)), $t33));
$t35 = F375::run($t34, 0.5, 4.166666666666667);
$l14 = $t35;
$l27 = __sat_u64((\floor((($l24 * $l14) + (0.5)))));
$l28 = (__ltu64(2, $l27)) ? $l27 : 2;
$t36 = ($l28 === 0);
if ($t36) { break 1; }
$l27 = __sat_u64((\floor((($l26 * $l14) + (0.5)))));
$l29 = (__ltu64(2, $l27)) ? $l27 : 2;
$l30 = __fdiv((__u64tof($l29)), $l26);
$l31 = __fdiv((__u64tof($l28)), $l24);
$l19 = 0.0;
$t37 = __loadF64($l6 + 8);
$l14 = $t37;
$t38 = __loadF64($l6);
$l15 = $t38;
$t39 = __loadF64($l8 + 8);
$l17 = $t39;
$t40 = __loadF64($l8);
$l32 = $t40;
$t41 = __loadF64($l8 + 24);
$l33 = $t41;
$t42 = __loadF64($l8 + 16);
$l34 = $t42;
$l18 = 0.0;
$l22 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
do {
$t43 = __loadF64($l6 + 16);
$l38 = $t43;
$t44 = __loadF64($l6 + 24);
$l39 = $t44;
$l6 = ((int)(($l38 > (0.0)))) & ((int)(($l39 > (0.0))));
$t45 = ($l6 !== 1);
if ($t45) { break 1; }
F1425::run(($l12 + 24) & 0xFFFFFFFF, $l7, $l38, $l39, $l31, $l30);
$t46 = __loadF64($l12 + 80);
$l19 = $t46;
$t47 = __loadF64($l12 + 72);
$l18 = $t47;
$t48 = __loadF64($l12 + 64);
$l22 = $t48;
$t49 = __loadF64($l12 + 56);
$l20 = $t49;
$t50 = __loadF64($l12 + 48);
$l21 = $t50;
$t51 = __loadF64($l12 + 40);
$l35 = $t51;
$t52 = __loadF64($l12 + 32);
$l36 = $t52;
$t53 = __loadF64($l12 + 24);
$l37 = $t53;
} while (false);
F20::run($l12, $l28, 0, $l29, 0);
do {
$t54 = __loadI64($l12 + 8);
$t55 = (((int)(($t54 === 0))) === 0);
if ($t55) { break 1; }
$l40 = $l14 - $l25;
$l41 = $l15 - $l23;
$l42 = $l17 - $l25;
$l43 = $l32 - $l23;
$l15 = ($l38 + $l15) - $l23;
$l17 = ($l17 + $l33) - $l25;
$l33 = ($l32 + $l34) - $l23;
$l14 = ($l39 + $l14) - $l25;
do {
do {
$t56 = __loadI64($l12);
$l44 = $t56;
$l45 = (int)(($l44 === 0));
$t57 = ($l45 === 0);
if ($t57) { break 1; }
$l46 = 0;
$l7 = 1298368;
break 2;
} while (false);
$t58 = F270::run($l44, 8, 988435191);
$l46 = ($t58 & 0xFFFFFFFF);
$l7 = $l46;
} while (false);
$l32 = $l30 * $l40;
$l38 = $l31 * $l41;
$l40 = $l30 * $l42;
$l41 = $l31 * $l43;
$l39 = $l31 * $l15;
$l42 = $l30 * $l17;
$l43 = $l31 * $l33;
$l33 = $l30 * $l14;
$l16 = ($l28 & 0xFFFFFFFF);
$l47 = ($l16 << (3 & 31)) & 0xFFFFFFFF;
$l48 = 0;
$l8 = $l4 & 1;
$l4 = $l46;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t59 = ($l48 === $l29);
if ($t59) { break 1; }
$l15 = (__u64tof($l48)) + (0.5);
$l27 = 0;
$l5 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t60 = ($l28 === $l27);
if ($t60) { break 3; }
$l14 = (__u64tof($l27)) + (0.5);
do {
do {
do {
$t61 = ($l8 === 0);
if ($t61) { break 1; }
$t62 = F1432::run($l14, $l15, $l41, $l40, $l43, $l42, 0.0, 0.0, 0.0, 0.0, 0.0, 0.0, 0.0, 0.0);
$l17 = $t62;
$t63 = (((int)(($l17 > (0.0)))) === 0);
if ($t63) { break 3; }
$l34 = 0.0;
do {
$t64 = ($l6 === 0);
if ($t64) { break 1; }
$t65 = F1432::run($l14, $l15, $l38, $l32, $l39, $l33, $l37, $l36, $l35, $l21, $l20, $l22, $l18, $l19);
$l34 = $t65;
} while (false);
$l14 = $l17 * ((1.0) - $l34);
break 2;
} while (false);
$t66 = F1432::run($l14, $l15, $l38, $l32, $l39, $l33, $l37, $l36, $l35, $l21, $l20, $l22, $l18, $l19);
$l14 = $t66;
} while (false);
__storeF64($l5, $l14);
} while (false);
$l27 = __add64($l27, 1);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l49 = 0;
__storeI64($l12 + 120, 0);
__storeI64($l12 + 128, 0);
__storeI64($l12 + 136, 0);
__storeI64($l12 + 144, 0);
__storeI64($l12 + 88, 0);
__storeI64($l12 + 96, 0);
__storeI64($l12 + 104, 0);
__storeI64($l12 + 112, 0);
$l14 = $l10 * $l31;
do {
do {
$t67 = ($l45 === 0);
if ($t67) { break 1; }
$l50 = 0;
break 2;
} while (false);
$t68 = F270::run($l44, 8, 629624715);
$l50 = ($t68 & 0xFFFFFFFF);
} while (false);
$l15 = $l10 * $l30;
$l51 = (__ltu64($l28, $l29)) ? $l29 : $l28;
$t69 = F270::run($l51, 8, 629624715);
$l52 = $t69;
$t70 = F270::run($l51, 8, 629624715);
$l53 = $t70;
$t71 = F270::run($l51, 8, 629624715);
$l54 = $t71;
F1433::run(($l12 + 120) & 0xFFFFFFFF, $l14);
$t72 = __loadI32($l12 + 120);
$l55 = $t72;
$t73 = __loadI64($l12 + 128);
$l56 = $t73;
$l57 = (($l56 === 0)) ? 1298368 : $l55;
$l58 = ($l16 << (3 & 31)) & 0xFFFFFFFF;
$l6 = ($l52 & 0xFFFFFFFF);
$l4 = ($l53 & 0xFFFFFFFF);
$l59 = ($l54 & 0xFFFFFFFF);
$t74 = __loadI64($l12 + 144);
$l60 = $t74;
$t75 = __loadI64($l12 + 136);
$l61 = $t75;
$l47 = $l50;
$l62 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t76 = ($l62 === $l29);
if ($t76) { break 1; }
$l62 = __add64($l62, 1);
$l5 = 0;
$l27 = $l28;
$l48 = $l49;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t77 = ($l27 === 0);
if ($t77) { break 3; }
$t78 = !__ltu64($l48, $l44);
if ($t78) { break 5; }
$t79 = __loadF64((($l7 + $l5) & 0xFFFFFFFF));
__storeF64((($l6 + $l5) & 0xFFFFFFFF), $t79);
$l27 = __add64($l27, -1);
$l48 = __add64($l48, 1);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t80 = ($l61 === 0);
if ($t80) { break 1; }
F85::run($l55);
} while (false);
F1433::run(($l12 + 88) & 0xFFFFFFFF, $l15);
$t81 = __loadI64($l12 + 112);
$l49 = $t81;
$t82 = __loadI64($l12 + 104);
$l56 = $t82;
$t83 = __loadI64($l12 + 96);
$l62 = $t83;
$t84 = __loadI32($l12 + 88);
$l63 = $t84;
$l55 = 0;
do {
$t85 = $l45;
if ($t85) { break 1; }
$t86 = F270::run($l44, 1, 629624715);
$l55 = ($t86 & 0xFFFFFFFF);
} while (false);
$l57 = (($l62 === 0)) ? 1298368 : $l63;
$l7 = ($l16 << (3 & 31)) & 0xFFFFFFFF;
$l48 = 0;
$l47 = $l55;
$l58 = $l50;
break 2;
} while (false);
F1434::run($l6, $l51, $l4, $l51, $l59, $l51, $l28, $l14, $l57, $l56, $l60);
$l27 = $l28;
$l5 = $l47;
$l8 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t87 = ($l27 === 0);
if ($t87) { break 4; }
$t88 = __loadF64($l8);
__storeF64($l5, $t88);
$l27 = __add64($l27, -1);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t89 = ($l48 === $l28);
if ($t89) { break 1; }
$l27 = $l29;
$l5 = $l58;
$l8 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t90 = ($l27 === 0);
if ($t90) { break 3; }
$t91 = __loadF64($l5);
__storeF64($l8, $t91);
$l27 = __add64($l27, -1);
$l5 = ($l5 + $l7) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t92 = ($l56 === 0);
if ($t92) { break 1; }
F85::run($l63);
} while (false);
F85::run($l54 & 4294967295);
F85::run($l53 & 4294967295);
F85::run($l52 & 4294967295);
$t93 = $l45;
if ($t93) { break 2; }
F85::run($l50);
F85::run($l46);
$l7 = $l55;
break 3;
} while (false);
F1434::run($l6, $l51, $l4, $l51, $l59, $l51, $l29, $l15, $l57, $l62, $l49);
$l27 = $l29;
$l5 = $l4;
$l8 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t94 = ($l27 === 0);
if ($t94) { break 4; }
$t95 = __loadF64($l5);
$t96 = F375::run(($t95 * (255.0)) + (0.5), 0.0, 255.0);
$l14 = \floor($t96);
__storeI328($l8, (($l14 != $l14)) ? 0 : (__sat_u32((__fmin((__fmax($l14, (0.0))), (255.0))))));
$l27 = __add64($l27, -1);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l8 = ($l8 + $l16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l7 = 1298368;
} while (false);
F1072::run($l3, $l2);
$l48 = -3750763034362895579;
$l51 = -8925532866252464924;
$l27 = $l44;
$l5 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t97 = ($l27 === 0);
if ($t97) { break 2; }
$l27 = __add64($l27, -1);
$t98 = __loadI648U($l5);
$l62 = $t98;
$l48 = __mul64(($l48 ^ $l62), 1099511628211);
$l51 = __mul64((($l51 ^ $l62) ^ 165), 1099511628211);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t99 = __loadI328U($l9 + 1);
$l16 = $t99;
$t100 = __loadI328U($l9);
$l4 = $t100;
$t101 = __loadI328U($l9 + 2);
$l47 = $t101;
$l58 = ((($l16 << (8 & 31)) & 0xFFFFFFFF) | (($l4 << (16 & 31)) & 0xFFFFFFFF)) | $l47;
$l59 = ($l0 + 152) & 0xFFFFFFFF;
$t102 = __loadI32($l0 + 152);
$l8 = $t102;
$t103 = __loadI64($l0 + 160);
$l62 = $t103;
$l6 = 0;
$l27 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ($l8 + (__mul32((($l27 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t104 = ($l62 === $l27);
if ($t104) { break 3; }
do {
do {
$t105 = __loadI64($l5);
$t106 = ($t105 !== $l28);
if ($t106) { break 1; }
$t107 = __loadI64((($l5 + 8) & 0xFFFFFFFF));
$t108 = ($t107 !== $l29);
if ($t108) { break 1; }
$t109 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$t110 = ($t109 !== $l48);
if ($t110) { break 1; }
$t111 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$t112 = ($t111 === $l51);
if ($t112) { break 2; }
} while (false);
$l27 = __add64($l27, 1);
$l5 = ($l5 + 48) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l27 = __add64($l27, 1);
$t113 = __loadI32($l5 + 36);
$l6 = $t113;
$t114 = __loadI32($l5 + 32);
$t115 = ($t114 !== $l58);
if ($t115) { continue 1; }
break;
}
$t116 = __loadI32($l5 + 40);
$l8 = $t116;
$t117 = $l8;
if ($t117) { break 2; }
} while (false);
do {
$t118 = $l6;
if ($t118) { break 1; }
F97::run(($l12 + 120) & 0xFFFFFFFF, 180);
F1358::run(($l12 + 120) & 0xFFFFFFFF, $l28, $l29);
$t119 = __loadI328U($l0 + 204);
$l5 = $t119;
F98::run(($l12 + 120) & 0xFFFFFFFF, ($l5) ? 1087922 : 1057354, ($l5) ? 44 : 62);
$t120 = __loadI32($l12 + 120);
$l5 = $t120;
$t121 = __loadI64($l12 + 128);
$l27 = $t121;
$t122 = F1077::run($l0, (($l27 === 0)) ? 1298368 : $l5, $l27, $l7, $l44, 1);
$l6 = $t122;
$t123 = __loadI64($l12 + 136);
$t124 = ($t123 === 0);
if ($t124) { break 1; }
F85::run($l5);
} while (false);
__storeI328($l12 + 159, $l47);
__storeI328($l12 + 158, $l16);
__storeI328($l12 + 157, $l4);
F97::run(($l12 + 88) & 0xFFFFFFFF, 160);
F1358::run(($l12 + 88) & 0xFFFFFFFF, 1, 1);
F848::run(($l12 + 88) & 0xFFFFFFFF, 1227632, $l6);
$t125 = __loadI32($l12 + 88);
$l5 = $t125;
$t126 = __loadI64($l12 + 96);
$l27 = $t126;
$t127 = F1077::run($l0, (($l27 === 0)) ? 1298368 : $l5, $l27, ($l12 + 157) & 0xFFFFFFFF, 3, 0);
$l8 = $t127;
do {
$t128 = __loadI64($l12 + 104);
$t129 = ($t128 === 0);
if ($t129) { break 1; }
F85::run($l5);
} while (false);
$t130 = __loadI64($l0 + 160);
$t131 = __ltu64(511, $t130);
if ($t131) { break 1; }
$t132 = F74::run($l59, 48, 1876720647);
$l5 = $t132;
__storeI32($l5 + 40, $l8);
__storeI32($l5 + 36, $l6);
__storeI32($l5 + 32, $l58);
__storeI64($l5 + 24, $l51);
__storeI64($l5 + 16, $l48);
__storeI64($l5 + 8, $l29);
__storeI64($l5, $l28);
} while (false);
$l6 = ($l1 + 168) & 0xFFFFFFFF;
$t133 = __loadI32($l1 + 168);
$l5 = $t133;
$t134 = __loadI64($l1 + 176);
$l48 = $t134;
$l27 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t135 = ($l48 === $l27);
if ($t135) { break 2; }
do {
$t136 = __loadI32($l5);
$t137 = ($t136 !== $l8);
if ($t137) { break 1; }
$l48 = $l27;
break 4;
} while (false);
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l27 = __add64($l27, 1);
continue 1;
}
} while (false);
$t138 = F74::run($l6, 4, 1876720647);
__storeI32($t138, $l8);
} while (false);
F98::run($l2, 1094018, 2);
do {
$t139 = ($l13 === 255);
if ($t139) { break 1; }
$l14 = __fdiv(((float)$l13), (255.0));
$t140 = F840::run($l0, $l1, $l14, $l14);
F1386::run($l2, $t140);
} while (false);
F668::run($l2, $l24);
F98::run($l2, 1093904, 5);
F668::run($l2, $l26);
F99::run($l2, 32);
F668::run($l2, $l23);
F99::run($l2, 32);
F668::run($l2, ($l11 - $l25) - $l26);
F98::run($l2, 1055375, 7);
F665::run($l2, $l48);
F98::run($l2, 1094856, 6);
F660::run($l3);
__fill($__bloodpdfEngineM, $l3, 0, 59);
$t141 = $l45;
if ($t141) { break 9; }
F85::run($l55);
break 9;
} while (false);
$l47 = ($l47 + 1) & 0xFFFFFFFF;
$l58 = ($l58 + 8) & 0xFFFFFFFF;
$l48 = __add64($l48, 1);
continue 1;
}
} while (false);
F48::run(314812357, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l47 = ($l47 + $l58) & 0xFFFFFFFF;
$l49 = __add64($l49, $l28);
$l7 = ($l7 + $l58) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = ($l4 + $l47) & 0xFFFFFFFF;
$l48 = __add64($l48, 1);
continue 1;
}
} while (false);
F45::run(494217595, 212);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l12 + 160) & 0xFFFFFFFF;
}
}
