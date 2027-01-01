<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1790 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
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
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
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
$l84 = 0;
$l85 = 0;
$l86 = 0;
$l87 = 0;
$l88 = 0;
$l89 = 0;
$l90 = 0;
$l91 = 0;
$l92 = 0;
$l93 = 0;
$l3 = ($__bloodpdfEngineG0 - 688) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
$t0 = __loadI64($l1 + 8);
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
__storeI64($l1 + 8, 0);
$t2 = __loadI32($l1);
$l5 = $t2;
__storeI64($l1, 0);
$t3 = __loadI64($l1 + 16);
$l6 = $t3;
__storeI64($l1 + 16, 0);
$l7 = ($l3 + 136) & 0xFFFFFFFF;
$l8 = ($l3 + 120) & 0xFFFFFFFF;
$l9 = ($l3 + 104) & 0xFFFFFFFF;
$l10 = ($l3 + 88) & 0xFFFFFFFF;
$l1 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l4 === 0);
if ($t4) { break 2; }
__copy($__bloodpdfEngineM, ($l3 + 56) & 0xFFFFFFFF, $l1, 96);
F1812::run(($l3 + 664) & 0xFFFFFFFF, $l10);
F1812::run(($l3 + 640) & 0xFFFFFFFF, $l9);
F1812::run(($l3 + 616) & 0xFFFFFFFF, $l8);
F1812::run(($l3 + 592) & 0xFFFFFFFF, $l7);
$t5 = __loadF64($l3 + 56);
$l11 = $t5;
$t6 = __loadF64($l3 + 72);
$l12 = $l11 + $t6;
$t7 = __loadF64($l3 + 592);
$l13 = $t7;
do {
do {
$t8 = __loadF64($l3 + 640);
$l14 = $t8;
$t9 = (((int)(($l14 > (0.0)))) === 0);
if ($t9) { break 1; }
$t10 = F1550::run($l12 + ($l14 * (-0.5)));
$l15 = $l14 + $t10;
break 2;
} while (false);
$t11 = F1550::run($l12);
$l15 = $t11;
} while (false);
$t12 = __loadF64($l3 + 64);
$l16 = $t12;
$t13 = __loadF64($l3 + 80);
$l17 = $l16 + $t13;
$t14 = __loadF64($l3 + 664);
$l18 = $t14;
do {
do {
$t15 = __loadF64($l3 + 616);
$l19 = $t15;
$t16 = (((int)(($l19 > (0.0)))) === 0);
if ($t16) { break 1; }
$l20 = $l19 * (0.5);
$l21 = $l17 - $l20;
$t17 = F1550::run($l21);
$l17 = $l19 + $t17;
break 2;
} while (false);
$l20 = $l19 * (0.5);
$l21 = $l17 - $l20;
$t18 = F1550::run($l17);
$l17 = $t18;
} while (false);
$l22 = $l18 * (0.5);
$l23 = $l16 - $l22;
$t19 = F1550::run((($l18 > (0.0))) ? $l23 : $l16);
$l16 = $t19;
$l24 = $l13 * (0.5);
$l25 = $l11 - $l24;
$t20 = F1550::run((($l13 > (0.0))) ? $l25 : $l11);
$l11 = $t20;
$t21 = F152::run(0.0, $l15 - $l11);
$l26 = $t21;
$t22 = F152::run(0.0, $l17 - $l16);
$l27 = $t22;
__storeF64($l3 + 272, $l18);
__storeF64($l3 + 264, $l26);
$t23 = F1550::run($l23);
$l18 = $t23;
__storeF64($l3 + 256, $l18);
__storeF64($l3 + 248, $l11);
$l18 = $l22 + $l18;
F2330::run($l0, ($l3 + 664) & 0xFFFFFFFF, ($l3 + 248) & 0xFFFFFFFF, $l11, $l18, $l15, $l18);
__storeF64($l3 + 240, $l19);
__storeF64($l3 + 232, $l26);
$t24 = F1550::run($l21);
$l18 = $t24;
__storeF64($l3 + 224, $l18);
__storeF64($l3 + 216, $l11);
$l18 = $l18 + $l20;
F2330::run($l0, ($l3 + 616) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF, $l11, $l18, $l15, $l18);
__storeF64($l3 + 208, $l27);
__storeF64($l3 + 200, $l13);
__storeF64($l3 + 192, $l16);
$t25 = F1550::run($l25);
$l11 = $t25;
__storeF64($l3 + 184, $l11);
$l11 = $l24 + $l11;
F2330::run($l0, ($l3 + 592) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF, $l11, $l16, $l11, $l17);
__storeF64($l3 + 176, $l27);
__storeF64($l3 + 168, $l14);
__storeF64($l3 + 160, $l16);
$l11 = $l14 * (0.5);
$t26 = F1550::run($l12 - $l11);
$l13 = $t26;
__storeF64($l3 + 152, $l13);
$l11 = $l13 + $l11;
F2330::run($l0, ($l3 + 640) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF, $l11, $l16, $l11, $l17);
$l4 = __add64($l4, -1);
$l1 = ($l1 + 96) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t27 = __loadI64(0 + 1298136);
$l28 = $t27;
$l4 = $l28 & 4294967295;
$l28 = ((($l4 === 4294967295)) ? 4294967295 : (__add64($l4, 1))) | ($l28 & -4294967296);
__storeI64(0 + 1298136, $l28);
do {
$t28 = ($l6 === 0);
if ($t28) { break 1; }
F85::run($l5);
$t29 = __loadI64(0 + 1298136);
$l28 = $t29;
} while (false);
__storeI64(0 + 1298136, ($l28 & -4294967296) | $l4);
} while (false);
do {
$t30 = __loadI64($l2 + 8);
$l29 = $t30;
$t31 = ($l29 === 0);
if ($t31) { break 1; }
$l30 = __add64($l29, -1);
$l31 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l32 = $l31;
$t32 = !__ltu64($l32, $l29);
if ($t32) { break 7; }
$t33 = __loadI32($l2);
$l33 = $t33;
$l34 = ($l32 & 0xFFFFFFFF);
$l35 = __mul32($l34, 120);
$l7 = $l35;
$l31 = $l32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t34 = ($l30 !== $l31);
if ($t34) { break 1; }
$l6 = $l30;
$l31 = $l29;
break 3;
} while (false);
$l9 = 0;
do {
$l1 = ($l33 + $l7) & 0xFFFFFFFF;
$t35 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l4 = $t35;
$t36 = __loadI64((($l1 + 128) & 0xFFFFFFFF));
$t37 = ($l4 !== $t36);
if ($t37) { break 1; }
$t38 = ($l4 === 0);
if ($t38) { break 1; }
$t39 = __loadI32($l1);
$l8 = $t39;
$t40 = __loadF64($l8);
$t41 = __loadI32((($l1 + 120) & 0xFFFFFFFF));
$l10 = $t41;
$t42 = __loadF64($l10);
$t43 = (((int)(((\abs(($t40 - $t42))) < (0.5)))) === 0);
if ($t43) { break 1; }
$l5 = ((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t44 = __loadF64((((($l8 + $l5) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$t45 = __loadF64((((($l10 + $l5) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$t46 = (((int)(((\abs(($t44 - $t45))) < (0.5)))) === 0);
if ($t46) { break 1; }
$l9 = 1;
} while (false);
$t47 = __loadF64((($l1 + 224) & 0xFFFFFFFF));
$t48 = __loadF64((($l1 + 112) & 0xFFFFFFFF));
$l16 = \abs(($t47 - $t48));
$l8 = 1;
do {
$t49 = __loadI328U((($l1 + 98) & 0xFFFFFFFF));
$t50 = ($t49 !== 1);
if ($t50) { break 1; }
$t51 = __loadI328U((($l1 + 218) & 0xFFFFFFFF));
$l8 = $t51;
} while (false);
$l31 = __add64($l31, 1);
do {
$t52 = (($l9 & ((int)(($l16 < (1.0))))) !== 1);
if ($t52) { break 1; }
$t53 = (($l8 & 1) === 0);
if ($t53) { break 1; }
$l7 = ($l7 + 120) & 0xFFFFFFFF;
$t54 = __loadI328U((($l1 + 99) & 0xFFFFFFFF));
$t55 = __loadI328U((($l1 + 219) & 0xFFFFFFFF));
$t56 = (($t54 & 255) === ($t55 & 255));
if ($t56) { continue 2; }
} while (false);
break;
}
$l6 = __add64($l31, -1);
} while (false);
$l36 = __sub64($l31, $l32);
$t57 = __ltu64($l31, $l36);
if ($t57) { break 6; }
$t58 = ($l36 === 0);
if ($t58) { continue 1; }
$l37 = ($l33 + (__mul32($l34, 120))) & 0xFFFFFFFF;
$t59 = __loadI64((($l37 + 8) & 0xFFFFFFFF));
$l38 = $t59;
$t60 = __ltu64($l38, 2);
if ($t60) { continue 1; }
$l39 = __add64($l36, 1);
$t61 = ($l39 === 0);
if ($t61) { break 5; }
$t62 = __loadI32($l37);
$l40 = (($l38 === 0)) ? 1298368 : $t62;
$l28 = __add64($l38, -1);
$t63 = __loadF64((($l40 + (((($l28 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t63;
$t64 = __loadF64($l40);
$l19 = $t64;
F78::run(($l3 + 32) & 0xFFFFFFFF, 0, 0, 0, 8, $l39, 0, 2304671213);
__storeI64($l3 + 192, 0);
__storeI32($l3 + 188, 0);
$t65 = __loadI64($l3 + 48);
__storeI64($l3 + 200, $t65);
$t66 = __loadI64($l3 + 32);
__storeI6432($l3 + 184, $t66);
$l1 = ((($l33 + $l35) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l4 = $l32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t67 = ($l31 === $l4);
if ($t67) { break 2; }
$t68 = ($l29 === $l4);
if ($t68) { break 6; }
$t69 = __loadF64($l1);
$l16 = $t69;
$t70 = F74::run(($l3 + 184) & 0xFFFFFFFF, 8, 2304671213);
__storeF64($t70, $l16);
$l4 = __add64($l4, 1);
$l1 = ($l1 + 120) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t71 = !__ltu64($l6, $l29);
if ($t71) { break 3; }
$l41 = ($l33 + (__mul32((($l6 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
$t72 = __loadF64($l41 + 112);
$l16 = $t72;
$t73 = F74::run(($l3 + 184) & 0xFFFFFFFF, 8, 2304671213);
__storeF64($t73, $l16);
F20::run(($l3 + 16) & 0xFFFFFFFF, $l39, 0, $l28, 0);
$t74 = __loadI64($l3 + 24);
$t75 = (((int)(($t74 === 0))) === 0);
if ($t75) { break 2; }
$l42 = 0;
do {
$t76 = __loadI64($l3 + 16);
$l4 = $t76;
$l43 = (int)(($l4 === 0));
$t77 = $l43;
if ($t77) { break 1; }
$t78 = F295::run($l4, 24, 2304671213);
$l42 = ($t78 & 0xFFFFFFFF);
$l1 = $l42;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI64($l1 + 7, 0);
__storeI64($l1, 0);
__storeI32((($l1 + 16) & 0xFFFFFFFF), 4294967295);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l4 = __add64($l4, -1);
$t79 = ($l4 !== 0);
if ($t79) { continue 1; }
break;
}
} while (false);
F20::run($l3, $l36, 0, $l38, 0);
do {
$t80 = __loadI64($l3 + 8);
$t81 = (((int)(($t80 === 0))) === 0);
if ($t81) { break 1; }
$l1 = 0;
$l44 = 0;
do {
$t82 = __loadI64($l3);
$l4 = $t82;
$l45 = (int)(($l4 === 0));
$t83 = $l45;
if ($t83) { break 1; }
$t84 = F295::run($l4, 24, 2304671213);
$l44 = ($t84 & 0xFFFFFFFF);
$l7 = $l44;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI64($l7 + 7, 0);
__storeI64($l7, 0);
__storeI32((($l7 + 16) & 0xFFFFFFFF), 4294967295);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l4 = __add64($l4, -1);
$t85 = ($l4 !== 0);
if ($t85) { continue 1; }
break;
}
} while (false);
$l46 = ($l38 & 0xFFFFFFFF);
$l47 = ($l46 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l42 + (__mul32((__mul32((((($l31 & 0xFFFFFFFF)) - $l34) & 0xFFFFFFFF), $l47)), 24))) & 0xFFFFFFFF;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t86 = ($l28 !== $l4);
if ($t86) { break 1; }
$l48 = __mul32($l46, 24);
$l49 = ($l48 + 4294967272) & 0xFFFFFFFF;
$l50 = ($l42 + $l48) & 0xFFFFFFFF;
$l6 = 1;
break 3;
} while (false);
do {
$t87 = __loadI64($l37 + 32);
$t88 = !__ltu64($l4, $t87);
if ($t88) { break 1; }
$t89 = __loadI32($l37 + 24);
$l7 = ($t89 + $l1) & 0xFFFFFFFF;
$t90 = __loadI64($l7);
$l6 = $t90;
$t91 = __loadI64($l7 + 8);
$l39 = $t91;
$l8 = ($l42 + $l1) & 0xFFFFFFFF;
$t92 = __loadI64($l7 + 16);
__storeI64($l8 + 16, $t92);
__storeI64($l8 + 8, $l39);
__storeI64($l8, $l6);
} while (false);
do {
$t93 = __loadI64($l41 + 56);
$t94 = !__ltu64($l4, $t93);
if ($t94) { break 1; }
$t95 = __loadI32($l41 + 48);
$l7 = ($t95 + $l1) & 0xFFFFFFFF;
$t96 = __loadI64($l7);
$l6 = $t96;
$t97 = __loadI64($l7 + 8);
$l39 = $t97;
$l8 = ($l9 + $l1) & 0xFFFFFFFF;
$t98 = __loadI64($l7 + 16);
__storeI64($l8 + 16, $t98);
__storeI64($l8 + 8, $l39);
__storeI64($l8, $l6);
} while (false);
$l4 = __add64($l4, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t99 = ($l6 !== $l36);
if ($t99) { break 1; }
$l51 = 0;
$l8 = $l44;
break 2;
} while (false);
$l52 = ($l33 + (__mul32((((__add64($l6, $l32)) & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
$l53 = ($l52 + 4294967224) & 0xFFFFFFFF;
$l54 = ($l52 + 4294967232) & 0xFFFFFFFF;
$l4 = 0;
$l1 = 4294967272;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t100 = ($l28 === $l4);
if ($t100) { break 3; }
$l10 = 4294967295;
$l5 = 0;
$l16 = 0.0;
$l11 = 0.0;
$l9 = 0;
$l8 = 0;
$l34 = 0;
$l35 = 0;
$l55 = 4294967295;
do {
$t101 = __loadI64($l54);
$t102 = !__ltu64($l4, $t101);
if ($t102) { break 1; }
$t103 = __loadI32($l53);
$l7 = ($t103 + $l1) & 0xFFFFFFFF;
$t104 = __loadI32((($l7 + 44) & 0xFFFFFFFF));
$l56 = $t104;
$t105 = __loadI32((($l7 + 40) & 0xFFFFFFFF));
$l55 = $t105;
$t106 = __loadI328U((($l7 + 39) & 0xFFFFFFFF));
$l57 = $t106;
$t107 = __loadI328U((($l7 + 38) & 0xFFFFFFFF));
$l35 = $t107;
$t108 = __loadI328U((($l7 + 37) & 0xFFFFFFFF));
$l34 = $t108;
$t109 = __loadI328U((($l7 + 36) & 0xFFFFFFFF));
$l8 = $t109;
$t110 = __loadI32((($l7 + 32) & 0xFFFFFFFF));
$l9 = $t110;
$t111 = __loadF64((($l7 + 24) & 0xFFFFFFFF));
$l11 = $t111;
} while (false);
__storeI32($l3 + 172, $l56);
__storeI32($l3 + 168, $l55);
__storeI328($l3 + 167, $l57);
__storeI328($l3 + 166, $l35);
__storeI328($l3 + 165, $l34);
__storeI328($l3 + 164, $l8);
__storeI32($l3 + 160, $l9);
__storeF64($l3 + 152, $l11);
$l9 = 0;
$l34 = 0;
$l35 = 0;
do {
$t112 = __loadI64((($l52 + 32) & 0xFFFFFFFF));
$t113 = !__ltu64($l4, $t112);
if ($t113) { break 1; }
$t114 = __loadI32((($l52 + 24) & 0xFFFFFFFF));
$l7 = ($t114 + $l1) & 0xFFFFFFFF;
$t115 = __loadI32((($l7 + 44) & 0xFFFFFFFF));
$l58 = $t115;
$t116 = __loadI32((($l7 + 40) & 0xFFFFFFFF));
$l10 = $t116;
$t117 = __loadI328U((($l7 + 39) & 0xFFFFFFFF));
$l59 = $t117;
$t118 = __loadI328U((($l7 + 38) & 0xFFFFFFFF));
$l35 = $t118;
$t119 = __loadI328U((($l7 + 37) & 0xFFFFFFFF));
$l34 = $t119;
$t120 = __loadI328U((($l7 + 36) & 0xFFFFFFFF));
$l9 = $t120;
$t121 = __loadI32((($l7 + 32) & 0xFFFFFFFF));
$l5 = $t121;
$t122 = __loadF64((($l7 + 24) & 0xFFFFFFFF));
$l16 = $t122;
} while (false);
__storeI32($l3 + 684, $l58);
__storeI32($l3 + 680, $l10);
__storeI328($l3 + 679, $l59);
__storeI328($l3 + 678, $l35);
__storeI328($l3 + 677, $l34);
__storeI328($l3 + 676, $l9);
__storeI32($l3 + 672, $l5);
__storeF64($l3 + 664, $l16);
do {
do {
$t123 = (($l8 & 255) !== 1);
if ($t123) { break 1; }
$l7 = ($l3 + 152) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t124 = (($l9 & 255) !== 1);
if ($t124) { break 1; }
$l7 = ($l3 + 664) & 0xFFFFFFFF;
break 2;
} while (false);
$t125 = F2493::run(($l3 + 664) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF);
$l7 = ((__s32($t125) > __s32(0))) ? (($l3 + 664) & 0xFFFFFFFF) : (($l3 + 152) & 0xFFFFFFFF);
} while (false);
$l8 = ($l50 + $l1) & 0xFFFFFFFF;
$t126 = __loadI64($l7 + 16);
__storeI64($l8 + 16, $t126);
$t127 = __loadI64($l7 + 8);
__storeI64($l8 + 8, $t127);
$t128 = __loadI64($l7);
__storeI64($l8, $t128);
$l4 = __add64($l4, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t129 = ($l51 === $l36);
if ($t129) { break 1; }
$l1 = ($l33 + (__mul32((((__add64($l51, $l32)) & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
$t130 = __loadI64((($l1 + 80) & 0xFFFFFFFF));
$l6 = $t130;
$l4 = (__ltu64($l6, $l38)) ? $l6 : $l38;
$t131 = __loadI32((($l1 + 72) & 0xFFFFFFFF));
$l1 = (($l6 === 0)) ? 1298368 : $t131;
$l7 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t132 = ($l4 === 0);
if ($t132) { break 3; }
$t133 = __loadI64($l1);
$l6 = $t133;
$t134 = __loadI64($l1 + 8);
$l39 = $t134;
$t135 = __loadI64($l1 + 16);
__storeI64($l7 + 16, $t135);
__storeI64($l7 + 8, $l39);
__storeI64($l7, $l6);
$l4 = __add64($l4, -1);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l54 = ($l42 + 4294967272) & 0xFFFFFFFF;
$l60 = ($l36 & 0xFFFFFFFF);
$t136 = __loadI328U($l41 + 97);
$l33 = $t136;
$t137 = __loadI328U($l37 + 96);
$l53 = $t137;
$l39 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t138 = !__ltu64($l36, $l39);
if ($t138) { break 1; }
$l37 = ($l44 + 4294967272) & 0xFFFFFFFF;
$l39 = 0;
$l8 = 0;
break 2;
} while (false);
$l61 = __mul64($l39, $l38);
$l51 = __add64($l39, 1);
$l32 = __mul64((__add64($l39, 4294967295)), $l38);
$l62 = __mul64($l39, $l28);
$l63 = __add64($l62, 4294967295);
$l64 = ((int)(($l39 === $l36))) & $l33;
$l9 = (int)(($l39 === 0));
$l48 = $l9 & $l53;
$l4 = 0;
$l65 = ((($l39 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l54 + (__mul32((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l4;
$t139 = ($l28 === $l6);
if ($t139) { break 4; }
$l4 = __add64($l6, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$t140 = F2494::run($l1);
$t141 = (($t140 & 1) === 0);
if ($t141) { continue 1; }
break;
}
$t142 = __loadI328U($l1 + 12);
$l49 = $t142;
$t143 = __loadI32($l1 + 8);
$l66 = $t143;
$l10 = 4294967295;
$l5 = 0;
$l16 = 0.0;
$t144 = __loadF64($l1);
$t145 = F1517::run($t144);
$l11 = $t145;
do {
do {
$t146 = (((int)(($l6 === 0))) === 0);
if ($t146) { break 1; }
$l34 = 0;
$l13 = 0.0;
$l35 = 0;
$l55 = 0;
$l52 = 0;
$l50 = 4294967295;
break 2;
} while (false);
$l7 = ($l42 + (__mul32((((__add64($l63, $l6)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t147 = __loadI32($l7 + 20);
$l67 = $t147;
$t148 = __loadI32($l7 + 16);
$l50 = $t148;
$t149 = __loadI328U($l7 + 15);
$l68 = $t149;
$t150 = __loadI328U($l7 + 14);
$l52 = $t150;
$t151 = __loadI328U($l7 + 13);
$l55 = $t151;
$t152 = __loadI328U($l7 + 12);
$l35 = $t152;
$t153 = __loadI32($l7 + 8);
$l34 = $t153;
$t154 = __loadF64($l7);
$l13 = $t154;
} while (false);
__storeI32($l3 + 660, $l67);
__storeI32($l3 + 656, $l50);
__storeI328($l3 + 655, $l68);
__storeI328($l3 + 654, $l52);
__storeI328($l3 + 653, $l55);
__storeI328($l3 + 652, $l35);
__storeI32($l3 + 648, $l34);
__storeF64($l3 + 640, $l13);
do {
do {
$t155 = ($l9 === 0);
if ($t155) { break 1; }
$l34 = 0;
$l35 = 0;
$l55 = 0;
break 2;
} while (false);
$l7 = ($l44 + (__mul32((((__add64($l6, $l32)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t156 = __loadI32($l7 + 20);
$l69 = $t156;
$t157 = __loadI32($l7 + 16);
$l10 = $t157;
$t158 = __loadI328U($l7 + 15);
$l70 = $t158;
$t159 = __loadI328U($l7 + 14);
$l5 = $t159;
$t160 = __loadI328U($l7 + 13);
$l34 = $t160;
$t161 = __loadI328U($l7 + 12);
$l35 = $t161;
$t162 = __loadI32($l7 + 8);
$l55 = $t162;
$t163 = __loadF64($l7);
$l16 = $t163;
} while (false);
__storeI32($l3 + 636, $l69);
__storeI32($l3 + 632, $l10);
__storeI328($l3 + 631, $l70);
__storeI328($l3 + 630, $l5);
__storeI328($l3 + 629, $l34);
__storeI328($l3 + 628, $l35);
__storeI32($l3 + 624, $l55);
__storeF64($l3 + 616, $l16);
$l16 = 0.0;
$l10 = 0;
$l5 = 4294967295;
$l34 = 4294967295;
$l35 = 0;
$l55 = 0;
$l52 = 0;
$l50 = 0;
$l13 = 0.0;
do {
$l37 = (int)(!__ltu64($l39, $l36));
$t164 = $l37;
if ($t164) { break 1; }
$l7 = ($l44 + (__mul32((((__add64($l6, $l61)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t165 = __loadI32($l7 + 20);
$l71 = $t165;
$t166 = __loadI32($l7 + 16);
$l34 = $t166;
$t167 = __loadI328U($l7 + 15);
$l72 = $t167;
$t168 = __loadI328U($l7 + 14);
$l35 = $t168;
$t169 = __loadI328U($l7 + 13);
$l55 = $t169;
$t170 = __loadI328U($l7 + 12);
$l52 = $t170;
$t171 = __loadI32($l7 + 8);
$l50 = $t171;
$t172 = __loadF64($l7);
$l13 = $t172;
} while (false);
__storeI32($l3 + 612, $l71);
__storeI32($l3 + 608, $l34);
__storeI328($l3 + 607, $l72);
__storeI328($l3 + 606, $l35);
__storeI328($l3 + 605, $l55);
__storeI328($l3 + 604, $l52);
__storeI32($l3 + 600, $l50);
__storeF64($l3 + 592, $l13);
F2495::run(($l3 + 576) & 0xFFFFFFFF, ($l3 + 640) & 0xFFFFFFFF, $l1, ($l3 + 616) & 0xFFFFFFFF, ($l3 + 592) & 0xFFFFFFFF, 1, 0, 0);
$t173 = __loadF64($l3 + 584);
$l13 = $t173;
$t174 = __loadI328U($l3 + 576);
$l52 = $t174;
do {
do {
$t175 = __ltu64($l4, $l28);
if ($t175) { break 1; }
$l34 = 0;
$l35 = 0;
$l55 = 0;
break 2;
} while (false);
$l7 = ($l42 + (__mul32((((__add64($l4, $l62)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t176 = __loadI32($l7 + 20);
$l73 = $t176;
$t177 = __loadI32($l7 + 16);
$l5 = $t177;
$t178 = __loadI328U($l7 + 15);
$l74 = $t178;
$t179 = __loadI328U($l7 + 14);
$l10 = $t179;
$t180 = __loadI328U($l7 + 13);
$l34 = $t180;
$t181 = __loadI328U($l7 + 12);
$l35 = $t181;
$t182 = __loadI32($l7 + 8);
$l55 = $t182;
$t183 = __loadF64($l7);
$l16 = $t183;
} while (false);
__storeI32($l3 + 572, $l73);
__storeI32($l3 + 568, $l5);
__storeI328($l3 + 567, $l74);
__storeI328($l3 + 566, $l10);
__storeI328($l3 + 565, $l34);
__storeI328($l3 + 564, $l35);
__storeI32($l3 + 560, $l55);
__storeF64($l3 + 552, $l16);
$l16 = 0.0;
$l10 = 0;
$l5 = 4294967295;
do {
do {
$t184 = ($l9 === 0);
if ($t184) { break 1; }
$l34 = 4294967295;
$l35 = 0;
$l55 = 0;
$l50 = 0;
$l41 = 0;
$l14 = 0.0;
break 2;
} while (false);
$l7 = ($l44 + (__mul32((((__add64($l4, $l32)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t185 = __loadI32($l7 + 20);
$l75 = $t185;
$t186 = __loadI32($l7 + 16);
$l34 = $t186;
$t187 = __loadI328U($l7 + 15);
$l76 = $t187;
$t188 = __loadI328U($l7 + 14);
$l35 = $t188;
$t189 = __loadI328U($l7 + 13);
$l55 = $t189;
$t190 = __loadI328U($l7 + 12);
$l50 = $t190;
$t191 = __loadI32($l7 + 8);
$l41 = $t191;
$t192 = __loadF64($l7);
$l14 = $t192;
} while (false);
__storeI32($l3 + 548, $l75);
__storeI32($l3 + 544, $l34);
__storeI328($l3 + 543, $l76);
__storeI328($l3 + 542, $l35);
__storeI328($l3 + 541, $l55);
__storeI328($l3 + 540, $l50);
__storeI32($l3 + 536, $l41);
__storeF64($l3 + 528, $l14);
$l34 = 0;
$l35 = 0;
$l55 = 0;
do {
$t193 = $l37;
if ($t193) { break 1; }
$l7 = ($l44 + (__mul32((((__add64($l4, $l61)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t194 = __loadI32($l7 + 20);
$l77 = $t194;
$t195 = __loadI32($l7 + 16);
$l5 = $t195;
$t196 = __loadI328U($l7 + 15);
$l78 = $t196;
$t197 = __loadI328U($l7 + 14);
$l10 = $t197;
$t198 = __loadI328U($l7 + 13);
$l34 = $t198;
$t199 = __loadI328U($l7 + 12);
$l35 = $t199;
$t200 = __loadI32($l7 + 8);
$l55 = $t200;
$t201 = __loadF64($l7);
$l16 = $t201;
} while (false);
__storeI32($l3 + 524, $l77);
__storeI32($l3 + 520, $l5);
__storeI328($l3 + 519, $l78);
__storeI328($l3 + 518, $l10);
__storeI328($l3 + 517, $l34);
__storeI328($l3 + 516, $l35);
__storeI32($l3 + 512, $l55);
__storeF64($l3 + 504, $l16);
F2495::run(($l3 + 488) & 0xFFFFFFFF, $l1, ($l3 + 552) & 0xFFFFFFFF, ($l3 + 528) & 0xFFFFFFFF, ($l3 + 504) & 0xFFFFFFFF, 1, 1, 0);
$t202 = __loadF64($l3 + 496);
$l14 = $t202;
$t203 = __loadI328U($l3 + 488);
$l1 = $t203;
do {
do {
$t204 = (((int)(($l13 > (0.0)))) === 0);
if ($t204) { break 1; }
$t205 = __loadF64((($l40 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t205 + ($l13 * (-0.5));
break 2;
} while (false);
$t206 = __loadF64((($l40 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t206;
} while (false);
$t207 = F1550::run($l16);
$l16 = $t207;
do {
do {
$t208 = (((int)(($l14 > (0.0)))) === 0);
if ($t208) { break 1; }
$t209 = __loadF64((($l40 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t209 + ($l14 * (-0.5));
break 2;
} while (false);
$t210 = __loadF64((($l40 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t210;
} while (false);
$l18 = $l13 + $l16;
$l7 = $l52 & 1;
$t211 = F1550::run($l15);
$l13 = $t211;
$l14 = $l14 + $l13;
$l1 = $l1 & 1;
$l10 = (int)(($l19 > $l17));
$l15 = ($l10) ? (($l7) ? $l18 : $l16) : (($l1) ? $l14 : $l13);
$l16 = ($l10) ? (($l1) ? $l13 : $l14) : (($l7) ? $l16 : $l18);
$t212 = ($l15 <= ($l16 + (0.001)));
if ($t212) { continue 1; }
do {
do {
do {
$t213 = __loadI64($l3 + 192);
$t214 = !__ltu64($l39, $t213);
if ($t214) { break 1; }
$l14 = $l11 * (0.5);
$l1 = (int)(($l11 > (1.0)));
$t215 = $l48 & $l1;
if ($t215) { break 2; }
$t216 = __loadI32($l3 + 184);
$l7 = $t216;
$t217 = __loadF64((($l7 + $l65) & 0xFFFFFFFF));
$t218 = F1550::run($t217 - $l14);
$l13 = $t218;
$t219 = (($l64 & $l1) === 0);
if ($t219) { break 3; }
$t220 = F1550::run($l14);
$t221 = F152::run(0.75, $t220);
$l11 = $t221;
$t222 = __loadF64((($l7 + (($l60 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t223 = F1550::run($t222);
$l13 = $t223 - $l11;
break 3;
} while (false);
F48::run(1152335606, 495);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t224 = F1550::run($l14);
$t225 = F152::run(0.75, $t224);
$l11 = $t225;
$t226 = __loadI32($l3 + 184);
$t227 = __loadF64($t226);
$t228 = F1550::run($t227);
$l13 = $t228;
} while (false);
__storeI3216($l3 + 485, 0);
__storeI328($l3 + 484, $l49);
__storeI32($l3 + 480, $l66);
__storeF64($l3 + 472, $l11);
__storeF64($l3 + 272, $l11);
__storeF64($l3 + 248, $l16);
__storeF64($l3 + 264, $l15 - $l16);
__storeF64($l3 + 256, $l13);
$l11 = $l13 + ($l11 * (0.5));
F2330::run($l0, ($l3 + 472) & 0xFFFFFFFF, ($l3 + 248) & 0xFFFFFFFF, $l16, $l11, $l15, $l11);
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t229 = ($l39 === $l36);
if ($t229) { break 1; }
$l32 = __add64($l39, 1);
$l79 = __mul64($l32, $l38);
$l80 = __mul64($l39, $l28);
$l61 = __add64($l80, 4294967295);
$l63 = __mul64((__add64($l39, 4294967295)), $l38);
$l41 = (int)(($l39 === 0));
$l9 = $l41 & $l53;
$l81 = __mul64($l32, $l28);
$l62 = __add64($l81, 4294967295);
$l10 = ((int)(($l32 === $l36))) & $l33;
$l64 = ($l32 & 0xFFFFFFFF);
$l66 = ($l39 & 0xFFFFFFFF);
$l6 = 0;
break 2;
} while (false);
do {
$t230 = $l45;
if ($t230) { break 1; }
F85::run($l44);
} while (false);
do {
$t231 = $l43;
if ($t231) { break 1; }
F85::run($l42);
} while (false);
$t232 = __loadI64($l3 + 200);
$t233 = ($t232 === 0);
if ($t233) { continue 10; }
$t234 = __loadI6432U($l3 + 184);
F85::run($t234);
continue 10;
} while (false);
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l37 + (__mul32((($l8 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = $l6;
$t235 = ($l38 === $l4);
if ($t235) { break 8; }
$l6 = __add64($l4, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$t236 = F2494::run($l1);
$t237 = (($t236 & 1) === 0);
if ($t237) { continue 1; }
break;
}
$t238 = __loadI32($l1 + 8);
$l7 = $t238;
$t239 = __loadI328U($l1 + 12);
$l34 = $t239;
$t240 = __loadF64($l1);
$l16 = $t240;
$l5 = 0;
__storeI3216($l3 + 469, 0);
__storeI328($l3 + 468, $l34);
__storeI32($l3 + 464, $l7);
$t241 = F1517::run($l16);
$l14 = $t241;
__storeF64($l3 + 456, $l14);
$l16 = 0.0;
$l34 = 4294967295;
do {
do {
$t242 = ($l41 === 0);
if ($t242) { break 1; }
$l35 = 4294967295;
$l55 = 0;
$l52 = 0;
$l50 = 0;
$l54 = 0;
$l11 = 0.0;
break 2;
} while (false);
$l7 = ($l44 + (__mul32((((__add64($l4, $l63)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t243 = __loadI32($l7 + 20);
$l82 = $t243;
$t244 = __loadI32($l7 + 16);
$l35 = $t244;
$t245 = __loadI328U($l7 + 15);
$l83 = $t245;
$t246 = __loadI328U($l7 + 14);
$l55 = $t246;
$t247 = __loadI328U($l7 + 13);
$l52 = $t247;
$t248 = __loadI328U($l7 + 12);
$l50 = $t248;
$t249 = __loadI32($l7 + 8);
$l54 = $t249;
$t250 = __loadF64($l7);
$l11 = $t250;
} while (false);
__storeI32($l3 + 452, $l82);
__storeI32($l3 + 448, $l35);
__storeI328($l3 + 447, $l83);
__storeI328($l3 + 446, $l55);
__storeI328($l3 + 445, $l52);
__storeI328($l3 + 444, $l50);
__storeI32($l3 + 440, $l54);
__storeF64($l3 + 432, $l11);
do {
do {
$l48 = (int)(($l4 === 0));
$t251 = ($l48 === 0);
if ($t251) { break 1; }
$l35 = 0;
$l55 = 0;
$l52 = 0;
break 2;
} while (false);
$l7 = ($l42 + (__mul32((((__add64($l61, $l4)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t252 = __loadI32($l7 + 20);
$l84 = $t252;
$t253 = __loadI32($l7 + 16);
$l34 = $t253;
$t254 = __loadI328U($l7 + 15);
$l85 = $t254;
$t255 = __loadI328U($l7 + 14);
$l5 = $t255;
$t256 = __loadI328U($l7 + 13);
$l35 = $t256;
$t257 = __loadI328U($l7 + 12);
$l55 = $t257;
$t258 = __loadI32($l7 + 8);
$l52 = $t258;
$t259 = __loadF64($l7);
$l16 = $t259;
} while (false);
__storeI32($l3 + 428, $l84);
__storeI32($l3 + 424, $l34);
__storeI328($l3 + 423, $l85);
__storeI328($l3 + 422, $l5);
__storeI328($l3 + 421, $l35);
__storeI328($l3 + 420, $l55);
__storeI32($l3 + 416, $l52);
__storeF64($l3 + 408, $l16);
$l16 = 0.0;
$l5 = 0;
$l34 = 4294967295;
$l35 = 4294967295;
$l55 = 0;
$l52 = 0;
$l50 = 0;
$l54 = 0;
$l11 = 0.0;
do {
$l49 = (int)(!__ltu64($l4, $l28));
$t260 = $l49;
if ($t260) { break 1; }
$l7 = ($l42 + (__mul32((((__add64($l4, $l80)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t261 = __loadI32($l7 + 20);
$l86 = $t261;
$t262 = __loadI32($l7 + 16);
$l35 = $t262;
$t263 = __loadI328U($l7 + 15);
$l87 = $t263;
$t264 = __loadI328U($l7 + 14);
$l55 = $t264;
$t265 = __loadI328U($l7 + 13);
$l52 = $t265;
$t266 = __loadI328U($l7 + 12);
$l50 = $t266;
$t267 = __loadI32($l7 + 8);
$l54 = $t267;
$t268 = __loadF64($l7);
$l11 = $t268;
} while (false);
__storeI32($l3 + 404, $l86);
__storeI32($l3 + 400, $l35);
__storeI328($l3 + 399, $l87);
__storeI328($l3 + 398, $l55);
__storeI328($l3 + 397, $l52);
__storeI328($l3 + 396, $l50);
__storeI32($l3 + 392, $l54);
__storeF64($l3 + 384, $l11);
F2495::run(($l3 + 368) & 0xFFFFFFFF, ($l3 + 408) & 0xFFFFFFFF, ($l3 + 384) & 0xFFFFFFFF, ($l3 + 432) & 0xFFFFFFFF, $l1, 0, 0, $l9);
$t269 = __loadF64($l3 + 376);
$l11 = $t269;
$t270 = __loadI328U($l3 + 368);
$l65 = $t270;
do {
do {
$t271 = __ltu64($l32, $l36);
if ($t271) { break 1; }
$l35 = 0;
$l55 = 0;
$l52 = 0;
break 2;
} while (false);
$l7 = ($l44 + (__mul32((((__add64($l4, $l79)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t272 = __loadI32($l7 + 20);
$l88 = $t272;
$t273 = __loadI32($l7 + 16);
$l34 = $t273;
$t274 = __loadI328U($l7 + 15);
$l89 = $t274;
$t275 = __loadI328U($l7 + 14);
$l5 = $t275;
$t276 = __loadI328U($l7 + 13);
$l35 = $t276;
$t277 = __loadI328U($l7 + 12);
$l55 = $t277;
$t278 = __loadI32($l7 + 8);
$l52 = $t278;
$t279 = __loadF64($l7);
$l16 = $t279;
} while (false);
__storeI32($l3 + 364, $l88);
__storeI32($l3 + 360, $l34);
__storeI328($l3 + 359, $l89);
__storeI328($l3 + 358, $l5);
__storeI328($l3 + 357, $l35);
__storeI328($l3 + 356, $l55);
__storeI32($l3 + 352, $l52);
__storeF64($l3 + 344, $l16);
$l16 = 0.0;
$l5 = 0;
$l34 = 4294967295;
do {
do {
$t280 = ($l48 === 0);
if ($t280) { break 1; }
$l35 = 4294967295;
$l55 = 0;
$l52 = 0;
$l50 = 0;
$l54 = 0;
$l13 = 0.0;
break 2;
} while (false);
$l7 = ($l42 + (__mul32((((__add64($l62, $l4)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t281 = __loadI32($l7 + 20);
$l90 = $t281;
$t282 = __loadI32($l7 + 16);
$l35 = $t282;
$t283 = __loadI328U($l7 + 15);
$l91 = $t283;
$t284 = __loadI328U($l7 + 14);
$l55 = $t284;
$t285 = __loadI328U($l7 + 13);
$l52 = $t285;
$t286 = __loadI328U($l7 + 12);
$l50 = $t286;
$t287 = __loadI32($l7 + 8);
$l54 = $t287;
$t288 = __loadF64($l7);
$l13 = $t288;
} while (false);
__storeI32($l3 + 340, $l90);
__storeI32($l3 + 336, $l35);
__storeI328($l3 + 335, $l91);
__storeI328($l3 + 334, $l55);
__storeI328($l3 + 333, $l52);
__storeI328($l3 + 332, $l50);
__storeI32($l3 + 328, $l54);
__storeF64($l3 + 320, $l13);
$l35 = 0;
$l55 = 0;
$l52 = 0;
do {
$t289 = $l49;
if ($t289) { break 1; }
$l7 = ($l42 + (__mul32((((__add64($l4, $l81)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t290 = __loadI32($l7 + 20);
$l92 = $t290;
$t291 = __loadI32($l7 + 16);
$l34 = $t291;
$t292 = __loadI328U($l7 + 15);
$l93 = $t292;
$t293 = __loadI328U($l7 + 14);
$l5 = $t293;
$t294 = __loadI328U($l7 + 13);
$l35 = $t294;
$t295 = __loadI328U($l7 + 12);
$l55 = $t295;
$t296 = __loadI32($l7 + 8);
$l52 = $t296;
$t297 = __loadF64($l7);
$l16 = $t297;
} while (false);
__storeI32($l3 + 316, $l92);
__storeI32($l3 + 312, $l34);
__storeI328($l3 + 311, $l93);
__storeI328($l3 + 310, $l5);
__storeI328($l3 + 309, $l35);
__storeI328($l3 + 308, $l55);
__storeI32($l3 + 304, $l52);
__storeF64($l3 + 296, $l16);
F2495::run(($l3 + 280) & 0xFFFFFFFF, ($l3 + 320) & 0xFFFFFFFF, ($l3 + 296) & 0xFFFFFFFF, $l1, ($l3 + 344) & 0xFFFFFFFF, 0, 1, $l10);
$t298 = __loadF64($l3 + 288);
$l13 = $t298;
$t299 = __loadI328U($l3 + 280);
$l7 = $t299;
do {
do {
do {
$t300 = ($l9 === 0);
if ($t300) { break 1; }
$t301 = __loadI64($l3 + 192);
$l51 = $t301;
$t302 = ($l51 === 0);
if ($t302) { break 3; }
$t303 = __loadI32($l3 + 184);
$l1 = $t303;
$t304 = __loadF64($l1);
$t305 = F1550::run($t304);
$l16 = $t305;
break 2;
} while (false);
$t306 = __loadI64($l3 + 192);
$l51 = $t306;
do {
do {
$t307 = (((int)(($l11 > (0.0)))) === 0);
if ($t307) { break 1; }
$t308 = !__ltu64($l39, $l51);
if ($t308) { break 6; }
$t309 = __loadI32($l3 + 184);
$l1 = $t309;
$t310 = __loadF64((($l1 + (($l66 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t310 + ($l11 * (-0.5));
break 2;
} while (false);
$t311 = !__ltu64($l39, $l51);
if ($t311) { break 6; }
$t312 = __loadI32($l3 + 184);
$l1 = $t312;
$t313 = __loadF64((($l1 + (($l66 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t313;
} while (false);
$t314 = F1550::run($l16);
$l16 = $t314;
$l16 = ($l65 & 1) ? $l16 : ($l11 + $l16);
} while (false);
do {
do {
$t315 = ($l10 === 0);
if ($t315) { break 1; }
$t316 = !__ltu64($l36, $l51);
if ($t316) { break 7; }
$t317 = __loadF64((($l1 + (($l60 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t318 = F1550::run($t317);
$l11 = $t318;
break 2;
} while (false);
do {
do {
$t319 = (((int)(($l13 > (0.0)))) === 0);
if ($t319) { break 1; }
$t320 = !__ltu64($l32, $l51);
if ($t320) { break 9; }
$t321 = __loadF64((($l1 + (($l64 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t321 + ($l13 * (-0.5));
break 2;
} while (false);
$t322 = !__ltu64($l32, $l51);
if ($t322) { break 9; }
$t323 = __loadF64((($l1 + (($l64 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t323;
} while (false);
$t324 = F1550::run($l11);
$l11 = $t324;
$l11 = ($l7 & 1) ? ($l13 + $l11) : $l11;
} while (false);
$t325 = ($l11 <= ($l16 + (0.001)));
if ($t325) { continue 2; }
$t326 = __loadF64((($l40 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t326;
__storeF64($l3 + 240, $l11 - $l16);
__storeF64($l3 + 232, $l14);
__storeF64($l3 + 224, $l16);
$l14 = $l14 * (0.5);
$t327 = F1550::run($l13 - $l14);
$l13 = $t327;
__storeF64($l3 + 216, $l13);
$l13 = $l14 + $l13;
F2330::run($l0, ($l3 + 456) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF, $l13, $l16, $l13, $l11);
continue 2;
} while (false);
break;
}
F48::run(1152335606, 739);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1152335606, 749);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1152335606, 756);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1152335606, 769);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1152335606, 779);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1152335606, 788);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l8 + $l46) & 0xFFFFFFFF;
$l39 = $l32;
continue 1;
}
} while (false);
$l8 = ($l8 + $l47) & 0xFFFFFFFF;
$l39 = $l51;
continue 1;
}
} while (false);
$l8 = ($l8 + $l48) & 0xFFFFFFFF;
$l51 = __add64($l51, 1);
continue 1;
}
} while (false);
$l50 = ($l50 + $l49) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 1;
}
} while (false);
break;
}
F45::run(1152335606, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1152335606, 72);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1152335606, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1152335606, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1152335606, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1152335606, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t328 = __loadI32($l2);
$t329 = __loadI64($l2 + 8);
$t330 = __loadI64($l2 + 16);
F1791::run($t328, $t329, $t330);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 688) & 0xFFFFFFFF;
}
}
