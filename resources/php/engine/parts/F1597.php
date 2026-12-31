<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1597 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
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
$l44 = 0.0;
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
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0.0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0.0;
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
$l2 = ($__bloodpdfEngineG0 - 720) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = __loadI64($l1 + 8);
$l3 = $t0;
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$l4 = __add64($l3, -1);
$t2 = __loadI32($l1);
$l5 = $t2;
$l6 = ($l5 + 104) & 0xFFFFFFFF;
$l7 = 0;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = $l7;
$t3 = !__ltu64($l8, $l3);
if ($t3) { break 8; }
$l9 = ($l8 & 0xFFFFFFFF);
$l10 = __mul32($l9, 120);
$l11 = ($l5 + $l10) & 0xFFFFFFFF;
$l7 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t4 = ($l4 !== $l7);
if ($t4) { break 1; }
$l7 = $l3;
break 3;
} while (false);
$l12 = 0;
do {
$t5 = __loadI64((($l11 + 8) & 0xFFFFFFFF));
$l13 = $t5;
$t6 = __loadI64((($l11 + 128) & 0xFFFFFFFF));
$t7 = ($l13 !== $t6);
if ($t7) { break 1; }
$t8 = ($l13 === 0);
if ($t8) { break 1; }
$t9 = __loadI32($l11);
$l14 = $t9;
$t10 = __loadF64($l14);
$t11 = __loadI32((($l11 + 120) & 0xFFFFFFFF));
$l15 = $t11;
$t12 = __loadF64($l15);
$t13 = (((int)(((\abs(($t10 - $t12))) < (0.5)))) === 0);
if ($t13) { break 1; }
$l16 = ((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t14 = __loadF64((((($l14 + $l16) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$t15 = __loadF64((((($l15 + $l16) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$t16 = (((int)(((\abs(($t14 - $t15))) < (0.5)))) === 0);
if ($t16) { break 1; }
$l12 = 1;
} while (false);
$l7 = __add64($l7, 1);
$t17 = ($l12 === 0);
if ($t17) { break 2; }
$l12 = ($l11 + 112) & 0xFFFFFFFF;
$l14 = ($l11 + 224) & 0xFFFFFFFF;
$l11 = ($l11 + 120) & 0xFFFFFFFF;
$t18 = __loadF64($l14);
$t19 = __loadF64($l12);
$t20 = ((\abs(($t18 - $t19))) < (1.0));
if ($t20) { continue 1; }
break;
}
} while (false);
$l17 = __sub64($l7, $l8);
$t21 = __ltu64($l7, $l17);
if ($t21) { break 7; }
$t22 = ($l17 === 0);
if ($t22) { continue 1; }
$l18 = ($l5 + $l10) & 0xFFFFFFFF;
$t23 = __loadI64((($l18 + 8) & 0xFFFFFFFF));
$l19 = $t23;
$t24 = __ltu64($l19, 2);
if ($t24) { continue 1; }
$l20 = __add64($l17, 1);
$t25 = ($l20 === 0);
if ($t25) { break 6; }
$t26 = __loadI32($l18);
$l21 = (($l19 === 0)) ? 437376 : $t26;
$l22 = __add64($l19, -1);
$t27 = __loadF64((($l21 + (((($l22 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = $t27;
$t28 = __loadF64($l21);
$l24 = $t28;
$l11 = 0;
$l13 = 0;
F138::run(($l2 + 72) & 0xFFFFFFFF, 0, 0, 0, 8, $l20, 0, 2304671213);
$l25 = __sub64($l3, $l8);
$l26 = (__ltu64($l3, $l25)) ? 0 : $l25;
$l12 = ($l6 + $l10) & 0xFFFFFFFF;
$t29 = __loadI32($l2 + 72);
$l27 = $t29;
$t30 = __loadI64($l2 + 88);
$l25 = $t30;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l17 === $l13);
if ($t31) { break 2; }
$t32 = ($l26 === $l13);
if ($t32) { break 7; }
$t33 = __loadF64($l12);
$l28 = $t33;
do {
$t34 = __ltu64($l13, $l25);
if ($t34) { break 1; }
F68::run(($l2 + 56) & 0xFFFFFFFF, $l27, $l13, $l25, 8, 2304671213);
$t35 = __loadI32($l2 + 56);
$l27 = $t35;
$t36 = __loadI64($l2 + 64);
$l25 = $t36;
} while (false);
__storeF64((($l27 + $l11) & 0xFFFFFFFF), $l28);
$l13 = __add64($l13, 1);
$l12 = ($l12 + 120) & 0xFFFFFFFF;
$l11 = ($l11 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l13 = __add64($l7, -1);
$t37 = !__ltu64($l13, $l3);
if ($t37) { break 4; }
$l29 = ($l5 + (__mul32((($l13 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
$t38 = __loadF64($l29 + 112);
$l28 = $t38;
$l30 = 0;
do {
$t39 = __ltu64($l17, $l25);
if ($t39) { break 1; }
$t40 = ($l17 === -1);
if ($t40) { break 4; }
F68::run(($l2 + 40) & 0xFFFFFFFF, $l27, $l17, $l25, 8, 2304671213);
$t41 = __loadI64($l2 + 48);
$l30 = (int)(($t41 === 0));
$t42 = __loadI32($l2 + 40);
$l27 = $t42;
} while (false);
$l31 = ($l27 + (((($l17 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l31, $l28);
F19::run(($l2 + 16) & 0xFFFFFFFF, $l20, 0, $l22, 0);
$t43 = __loadI64($l2 + 24);
$t44 = (((int)(($t43 === 0))) === 0);
if ($t44) { break 2; }
$l32 = 0;
do {
$t45 = __loadI64($l2 + 16);
$l13 = $t45;
$l33 = (int)(($l13 === 0));
$t46 = $l33;
if ($t46) { break 1; }
$t47 = F720::run($l13, 24, 2304671213);
$l32 = ($t47 & 0xFFFFFFFF);
$l11 = $l32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI64($l11 + 7, 0);
__storeI64($l11, 0);
__storeI32((($l11 + 16) & 0xFFFFFFFF), 4294967295);
$l11 = ($l11 + 24) & 0xFFFFFFFF;
$l13 = __add64($l13, -1);
$t48 = ($l13 !== 0);
if ($t48) { continue 1; }
break;
}
} while (false);
F19::run($l2, $l17, 0, $l19, 0);
do {
$t49 = __loadI64($l2 + 8);
$t50 = (((int)(($t49 === 0))) === 0);
if ($t50) { break 1; }
$l11 = 0;
$l34 = 0;
do {
$t51 = __loadI64($l2);
$l13 = $t51;
$l35 = (int)(($l13 === 0));
$t52 = $l35;
if ($t52) { break 1; }
$t53 = F720::run($l13, 24, 2304671213);
$l34 = ($t53 & 0xFFFFFFFF);
$l12 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI64($l12 + 7, 0);
__storeI64($l12, 0);
__storeI32((($l12 + 16) & 0xFFFFFFFF), 4294967295);
$l12 = ($l12 + 24) & 0xFFFFFFFF;
$l13 = __add64($l13, -1);
$t54 = ($l13 !== 0);
if ($t54) { continue 1; }
break;
}
} while (false);
$l36 = ($l19 & 0xFFFFFFFF);
$l37 = ($l36 + 4294967295) & 0xFFFFFFFF;
$l15 = ($l32 + (__mul32((__mul32((((($l7 & 0xFFFFFFFF)) - $l9) & 0xFFFFFFFF), $l37)), 24))) & 0xFFFFFFFF;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t55 = ($l22 !== $l13);
if ($t55) { break 1; }
$l38 = __mul32($l36, 24);
$l39 = ($l38 + 4294967272) & 0xFFFFFFFF;
$l40 = ($l32 + $l38) & 0xFFFFFFFF;
$l25 = 1;
break 3;
} while (false);
do {
$t56 = __loadI64($l18 + 32);
$t57 = !__ltu64($l13, $t56);
if ($t57) { break 1; }
$t58 = __loadI32($l18 + 24);
$l12 = ($t58 + $l11) & 0xFFFFFFFF;
$t59 = __loadI64($l12 + 16);
$l25 = $t59;
$t60 = __loadI64($l12 + 8);
$l26 = $t60;
$l14 = ($l32 + $l11) & 0xFFFFFFFF;
$t61 = __loadI64($l12);
__storeI64($l14, $t61);
__storeI64($l14 + 8, $l26);
__storeI64($l14 + 16, $l25);
} while (false);
do {
$t62 = __loadI64($l29 + 56);
$t63 = !__ltu64($l13, $t62);
if ($t63) { break 1; }
$t64 = __loadI32($l29 + 48);
$l12 = ($t64 + $l11) & 0xFFFFFFFF;
$t65 = __loadI64($l12 + 16);
$l25 = $t65;
$t66 = __loadI64($l12 + 8);
$l26 = $t66;
$l14 = ($l15 + $l11) & 0xFFFFFFFF;
$t67 = __loadI64($l12);
__storeI64($l14, $t67);
__storeI64($l14 + 8, $l26);
__storeI64($l14 + 16, $l25);
} while (false);
$l13 = __add64($l13, 1);
$l11 = ($l11 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t68 = ($l25 !== $l17);
if ($t68) { break 1; }
$l20 = 0;
$l14 = $l34;
break 2;
} while (false);
$l41 = ($l5 + (__mul32((((__add64($l25, $l8)) & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
$l42 = ($l41 + 4294967224) & 0xFFFFFFFF;
$l43 = ($l41 + 4294967232) & 0xFFFFFFFF;
$l13 = 0;
$l11 = 4294967272;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t69 = ($l22 === $l13);
if ($t69) { break 3; }
$l16 = 4294967295;
$l10 = 0;
$l28 = 0.0;
$l44 = 0.0;
$l15 = 0;
$l14 = 0;
$l9 = 0;
$l45 = 0;
$l46 = 4294967295;
do {
$t70 = __loadI64($l43);
$t71 = !__ltu64($l13, $t70);
if ($t71) { break 1; }
$t72 = __loadI32($l42);
$l12 = ($t72 + $l11) & 0xFFFFFFFF;
$t73 = __loadI32((($l12 + 44) & 0xFFFFFFFF));
$l47 = $t73;
$t74 = __loadI32((($l12 + 40) & 0xFFFFFFFF));
$l46 = $t74;
$t75 = __loadI328U((($l12 + 39) & 0xFFFFFFFF));
$l48 = $t75;
$t76 = __loadI328U((($l12 + 38) & 0xFFFFFFFF));
$l45 = $t76;
$t77 = __loadI328U((($l12 + 37) & 0xFFFFFFFF));
$l9 = $t77;
$t78 = __loadI328U((($l12 + 36) & 0xFFFFFFFF));
$l14 = $t78;
$t79 = __loadI32((($l12 + 32) & 0xFFFFFFFF));
$l15 = $t79;
$t80 = __loadF64((($l12 + 24) & 0xFFFFFFFF));
$l44 = $t80;
} while (false);
__storeI32($l2 + 716, $l47);
__storeI32($l2 + 712, $l46);
__storeI328($l2 + 711, $l48);
__storeI328($l2 + 710, $l45);
__storeI328($l2 + 709, $l9);
__storeI328($l2 + 708, $l14);
__storeI32($l2 + 704, $l15);
__storeF64($l2 + 696, $l44);
$l15 = 0;
$l9 = 0;
$l45 = 0;
do {
$t81 = __loadI64($l41 + 32);
$t82 = !__ltu64($l13, $t81);
if ($t82) { break 1; }
$t83 = __loadI32($l41 + 24);
$l12 = ($t83 + $l11) & 0xFFFFFFFF;
$t84 = __loadI32((($l12 + 44) & 0xFFFFFFFF));
$l49 = $t84;
$t85 = __loadI32((($l12 + 40) & 0xFFFFFFFF));
$l16 = $t85;
$t86 = __loadI328U((($l12 + 39) & 0xFFFFFFFF));
$l50 = $t86;
$t87 = __loadI328U((($l12 + 38) & 0xFFFFFFFF));
$l45 = $t87;
$t88 = __loadI328U((($l12 + 37) & 0xFFFFFFFF));
$l9 = $t88;
$t89 = __loadI328U((($l12 + 36) & 0xFFFFFFFF));
$l15 = $t89;
$t90 = __loadI32((($l12 + 32) & 0xFFFFFFFF));
$l10 = $t90;
$t91 = __loadF64((($l12 + 24) & 0xFFFFFFFF));
$l28 = $t91;
} while (false);
__storeI32($l2 + 692, $l49);
__storeI32($l2 + 688, $l16);
__storeI328($l2 + 687, $l50);
__storeI328($l2 + 686, $l45);
__storeI328($l2 + 685, $l9);
__storeI328($l2 + 684, $l15);
__storeI32($l2 + 680, $l10);
__storeF64($l2 + 672, $l28);
do {
do {
$t92 = (($l14 & 255) !== 1);
if ($t92) { break 1; }
$l12 = ($l2 + 696) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t93 = (($l15 & 255) !== 1);
if ($t93) { break 1; }
$l12 = ($l2 + 672) & 0xFFFFFFFF;
break 2;
} while (false);
$t94 = F1611::run(($l2 + 672) & 0xFFFFFFFF, ($l2 + 696) & 0xFFFFFFFF);
$l12 = ((__s32($t94) > __s32(0))) ? (($l2 + 672) & 0xFFFFFFFF) : (($l2 + 696) & 0xFFFFFFFF);
} while (false);
$l14 = ($l40 + $l11) & 0xFFFFFFFF;
$t95 = __loadI64($l12 + 16);
__storeI64($l14 + 16, $t95);
$t96 = __loadI64($l12 + 8);
__storeI64($l14 + 8, $t96);
$t97 = __loadI64($l12);
__storeI64($l14, $t97);
$l13 = __add64($l13, 1);
$l11 = ($l11 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t98 = ($l20 === $l17);
if ($t98) { break 1; }
$l11 = ($l5 + (__mul32((((__add64($l20, $l8)) & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
$t99 = __loadI64($l11 + 80);
$l25 = $t99;
$l13 = (__ltu64($l25, $l19)) ? $l25 : $l19;
$t100 = __loadI32($l11 + 72);
$l11 = (($l25 === 0)) ? 437376 : $t100;
$l12 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t101 = ($l13 === 0);
if ($t101) { break 3; }
$t102 = __loadI64($l11);
$l25 = $t102;
$t103 = __loadI64($l11 + 8);
$l26 = $t103;
$t104 = __loadI64($l11 + 16);
__storeI64($l12 + 16, $t104);
__storeI64($l12 + 8, $l26);
__storeI64($l12, $l25);
$l13 = __add64($l13, -1);
$l12 = ($l12 + 24) & 0xFFFFFFFF;
$l11 = ($l11 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l41 = ($l32 + 4294967272) & 0xFFFFFFFF;
$t105 = __loadI328U($l29 + 97);
$l43 = $t105;
$t106 = __loadI328U($l18 + 96);
$l42 = $t106;
$l26 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t107 = !__ltu64($l17, $l26);
if ($t107) { break 1; }
$l18 = ($l34 + 4294967272) & 0xFFFFFFFF;
$l13 = 0;
$l12 = 0;
break 2;
} while (false);
$l20 = __mul64($l26, $l19);
$l8 = __mul64((__add64($l26, 4294967295)), $l19);
$l51 = __mul64($l26, $l22);
$l52 = __add64($l51, 4294967295);
$l53 = ((int)(($l26 === $l17))) & $l43;
$l14 = (int)(($l26 === 0));
$l38 = $l14 & $l42;
$l54 = ($l27 + (((($l26 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = ($l41 + (__mul32((($l12 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = $l13;
$t108 = ($l22 === $l25);
if ($t108) { break 4; }
$t109 = __loadI64((($l11 + 40) & 0xFFFFFFFF));
__storeI64($l2 + 664, $t109);
$t110 = __loadI64((($l11 + 32) & 0xFFFFFFFF));
__storeI64($l2 + 656, $t110);
$l11 = ($l11 + 24) & 0xFFFFFFFF;
$t111 = __loadI64($l11);
__storeI64($l2 + 648, $t111);
$l13 = __add64($l25, 1);
$t112 = F1610::run($l11);
$t113 = (($t112 & 1) === 0);
if ($t113) { continue 1; }
break;
}
$l15 = 4294967295;
$l16 = 0;
$l28 = 0.0;
$t114 = __loadF64($l2 + 648);
$t115 = F963::run($t114);
$l55 = $t115;
do {
do {
$t116 = (((int)(($l25 === 0))) === 0);
if ($t116) { break 1; }
$l10 = 0;
$l44 = 0.0;
$l9 = 0;
$l45 = 0;
$l46 = 0;
$l40 = 4294967295;
break 2;
} while (false);
$l11 = ($l32 + (__mul32((((__add64($l52, $l25)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t117 = __loadI32($l11 + 20);
$l56 = $t117;
$t118 = __loadI32($l11 + 16);
$l40 = $t118;
$t119 = __loadI328U($l11 + 15);
$l57 = $t119;
$t120 = __loadI328U($l11 + 14);
$l46 = $t120;
$t121 = __loadI328U($l11 + 13);
$l45 = $t121;
$t122 = __loadI328U($l11 + 12);
$l9 = $t122;
$t123 = __loadI32($l11 + 8);
$l10 = $t123;
$t124 = __loadF64($l11);
$l44 = $t124;
} while (false);
$t125 = __loadI32($l2 + 656);
$l39 = $t125;
$t126 = __loadI328U($l2 + 660);
$l58 = $t126;
__storeI32($l2 + 644, $l56);
__storeI32($l2 + 640, $l40);
__storeI328($l2 + 639, $l57);
__storeI328($l2 + 638, $l46);
__storeI328($l2 + 637, $l45);
__storeI328($l2 + 636, $l9);
__storeI32($l2 + 632, $l10);
__storeF64($l2 + 624, $l44);
do {
do {
$t127 = ($l14 === 0);
if ($t127) { break 1; }
$l10 = 0;
$l9 = 0;
$l45 = 0;
break 2;
} while (false);
$l11 = ($l34 + (__mul32((((__add64($l25, $l8)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t128 = __loadI32($l11 + 20);
$l59 = $t128;
$t129 = __loadI32($l11 + 16);
$l15 = $t129;
$t130 = __loadI328U($l11 + 15);
$l60 = $t130;
$t131 = __loadI328U($l11 + 14);
$l16 = $t131;
$t132 = __loadI328U($l11 + 13);
$l10 = $t132;
$t133 = __loadI328U($l11 + 12);
$l9 = $t133;
$t134 = __loadI32($l11 + 8);
$l45 = $t134;
$t135 = __loadF64($l11);
$l28 = $t135;
} while (false);
__storeI32($l2 + 620, $l59);
__storeI32($l2 + 616, $l15);
__storeI328($l2 + 615, $l60);
__storeI328($l2 + 614, $l16);
__storeI328($l2 + 613, $l10);
__storeI328($l2 + 612, $l9);
__storeI32($l2 + 608, $l45);
__storeF64($l2 + 600, $l28);
$l28 = 0.0;
do {
do {
$l40 = (int)(!__ltu64($l26, $l17));
$t136 = ($l40 === 0);
if ($t136) { break 1; }
$l15 = 0;
$l16 = 4294967295;
$l10 = 0;
$l9 = 0;
$l45 = 0;
$l44 = 0.0;
break 2;
} while (false);
$l11 = ($l34 + (__mul32((((__add64($l25, $l20)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t137 = __loadI32($l11 + 20);
$l61 = $t137;
$t138 = __loadI32($l11 + 16);
$l16 = $t138;
$t139 = __loadI328U($l11 + 15);
$l62 = $t139;
$t140 = __loadI328U($l11 + 14);
$l15 = $t140;
$t141 = __loadI328U($l11 + 13);
$l10 = $t141;
$t142 = __loadI328U($l11 + 12);
$l9 = $t142;
$t143 = __loadI32($l11 + 8);
$l45 = $t143;
$t144 = __loadF64($l11);
$l44 = $t144;
} while (false);
__storeI32($l2 + 596, $l61);
__storeI32($l2 + 592, $l16);
__storeI328($l2 + 591, $l62);
__storeI328($l2 + 590, $l15);
__storeI328($l2 + 589, $l10);
__storeI328($l2 + 588, $l9);
__storeI32($l2 + 584, $l45);
__storeF64($l2 + 576, $l44);
$t145 = F1611::run(($l2 + 624) & 0xFFFFFFFF, ($l2 + 648) & 0xFFFFFFFF);
$l18 = $t145;
$l11 = (($l18 === 1)) ? (($l2 + 624) & 0xFFFFFFFF) : (($l2 + 648) & 0xFFFFFFFF);
$t146 = __loadI64($l11 + 16);
__storeI64($l2 + 568, $t146);
$t147 = __loadI64($l11 + 8);
__storeI64($l2 + 560, $t147);
$t148 = __loadI64($l11);
__storeI64($l2 + 552, $t148);
$t149 = F1611::run(($l2 + 600) & 0xFFFFFFFF, ($l2 + 576) & 0xFFFFFFFF);
$l11 = (($t149 === 1)) ? (($l2 + 600) & 0xFFFFFFFF) : (($l2 + 576) & 0xFFFFFFFF);
$t150 = __loadI64($l11 + 16);
__storeI64($l2 + 248, $t150);
$t151 = __loadI64($l11 + 8);
__storeI64($l2 + 240, $t151);
$t152 = __loadI64($l11);
__storeI64($l2 + 232, $t152);
do {
$t153 = F1610::run($l11);
$t154 = (($t153 & 1) === 0);
if ($t154) { break 1; }
$t155 = __loadF64($l2 + 232);
$t156 = F963::run($t155);
$l28 = $t156;
} while (false);
$t157 = F1611::run(($l2 + 552) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
$l29 = $t157;
$l44 = 0.0;
$l15 = 0;
$l16 = 4294967295;
$l10 = 0;
$l9 = 0;
$l45 = 0;
$l46 = 0;
$l63 = 0.0;
do {
$t158 = !__ltu64($l13, $l22);
if ($t158) { break 1; }
$l11 = ($l32 + (__mul32((((__add64($l13, $l51)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t159 = __loadI32($l11 + 20);
$l64 = $t159;
$t160 = __loadI32($l11 + 16);
$l16 = $t160;
$t161 = __loadI328U($l11 + 15);
$l65 = $t161;
$t162 = __loadI328U($l11 + 14);
$l10 = $t162;
$t163 = __loadI328U($l11 + 13);
$l9 = $t163;
$t164 = __loadI328U($l11 + 12);
$l45 = $t164;
$t165 = __loadI32($l11 + 8);
$l46 = $t165;
$t166 = __loadF64($l11);
$l63 = $t166;
} while (false);
__storeI32($l2 + 548, $l64);
__storeI32($l2 + 544, $l16);
__storeI328($l2 + 543, $l65);
__storeI328($l2 + 542, $l10);
__storeI328($l2 + 541, $l9);
__storeI328($l2 + 540, $l45);
__storeI32($l2 + 536, $l46);
__storeF64($l2 + 528, $l63);
do {
do {
$t167 = ($l14 === 0);
if ($t167) { break 1; }
$l16 = 4294967295;
$l10 = 0;
$l9 = 0;
$l45 = 0;
break 2;
} while (false);
$l11 = ($l34 + (__mul32((((__add64($l13, $l8)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t168 = __loadI32($l11 + 20);
$l66 = $t168;
$t169 = __loadI32($l11 + 16);
$l16 = $t169;
$t170 = __loadI328U($l11 + 15);
$l67 = $t170;
$t171 = __loadI328U($l11 + 14);
$l15 = $t171;
$t172 = __loadI328U($l11 + 13);
$l10 = $t172;
$t173 = __loadI328U($l11 + 12);
$l9 = $t173;
$t174 = __loadI32($l11 + 8);
$l45 = $t174;
$t175 = __loadF64($l11);
$l44 = $t175;
} while (false);
__storeI32($l2 + 524, $l66);
__storeI32($l2 + 520, $l16);
__storeI328($l2 + 519, $l67);
__storeI328($l2 + 518, $l15);
__storeI328($l2 + 517, $l10);
__storeI328($l2 + 516, $l9);
__storeI32($l2 + 512, $l45);
__storeF64($l2 + 504, $l44);
$l44 = 0.0;
do {
do {
$t176 = ($l40 === 0);
if ($t176) { break 1; }
$l15 = 0;
$l16 = 4294967295;
$l10 = 0;
$l9 = 0;
$l45 = 0;
$l63 = 0.0;
break 2;
} while (false);
$l11 = ($l34 + (__mul32((((__add64($l13, $l20)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t177 = __loadI32($l11 + 20);
$l68 = $t177;
$t178 = __loadI32($l11 + 16);
$l16 = $t178;
$t179 = __loadI328U($l11 + 15);
$l69 = $t179;
$t180 = __loadI328U($l11 + 14);
$l15 = $t180;
$t181 = __loadI328U($l11 + 13);
$l10 = $t181;
$t182 = __loadI328U($l11 + 12);
$l9 = $t182;
$t183 = __loadI32($l11 + 8);
$l45 = $t183;
$t184 = __loadF64($l11);
$l63 = $t184;
} while (false);
$l46 = (int)(($l29 !== 4294967295));
$l40 = (int)(($l18 !== 1));
__storeI32($l2 + 500, $l68);
__storeI32($l2 + 496, $l16);
__storeI328($l2 + 495, $l69);
__storeI328($l2 + 494, $l15);
__storeI328($l2 + 493, $l10);
__storeI328($l2 + 492, $l9);
__storeI32($l2 + 488, $l45);
__storeF64($l2 + 480, $l63);
$t185 = F1611::run(($l2 + 648) & 0xFFFFFFFF, ($l2 + 528) & 0xFFFFFFFF);
$l15 = $t185;
$l11 = (($l15 === 1)) ? (($l2 + 648) & 0xFFFFFFFF) : (($l2 + 528) & 0xFFFFFFFF);
$t186 = __loadI64($l11 + 16);
__storeI64($l2 + 472, $t186);
$t187 = __loadI64($l11 + 8);
__storeI64($l2 + 464, $t187);
$t188 = __loadI64($l11);
__storeI64($l2 + 456, $t188);
$t189 = F1611::run(($l2 + 504) & 0xFFFFFFFF, ($l2 + 480) & 0xFFFFFFFF);
$l11 = (($t189 === 1)) ? (($l2 + 504) & 0xFFFFFFFF) : (($l2 + 480) & 0xFFFFFFFF);
$t190 = __loadI64($l11 + 16);
__storeI64($l2 + 224, $t190);
$t191 = __loadI64($l11 + 8);
__storeI64($l2 + 216, $t191);
$t192 = __loadI64($l11);
__storeI64($l2 + 208, $t192);
do {
$t193 = F1610::run($l11);
$t194 = (($t193 & 1) === 0);
if ($t194) { break 1; }
$t195 = __loadF64($l2 + 208);
$t196 = F963::run($t195);
$l44 = $t196;
} while (false);
$l11 = $l40 & $l46;
$t197 = F1611::run(($l2 + 456) & 0xFFFFFFFF, ($l2 + 208) & 0xFFFFFFFF);
$l15 = ((int)(($l15 !== 4294967295))) & ((int)(($t197 !== 4294967295)));
do {
do {
$t198 = ($l24 > $l23);
if ($t198) { break 1; }
do {
do {
$t199 = (((int)(($l28 > (0.0)))) === 0);
if ($t199) { break 1; }
$t200 = __loadF64((($l21 + (((($l25 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l63 = $t200 + ($l28 * (-0.5));
break 2;
} while (false);
$t201 = __loadF64((($l21 + (((($l25 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l63 = $t201;
} while (false);
$l70 = (\floor((($l63 * (1.3333333333333333)) + (0.5)))) * (0.75);
do {
do {
$t202 = (((int)(($l44 > (0.0)))) === 0);
if ($t202) { break 1; }
$t203 = __loadF64((($l21 + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l63 = $t203 + ($l44 * (-0.5));
break 2;
} while (false);
$t204 = __loadF64((($l21 + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l63 = $t204;
} while (false);
$l63 = (\floor((($l63 * (1.3333333333333333)) + (0.5)))) * (0.75);
$l63 = ($l15) ? ($l44 + $l63) : $l63;
$l44 = ($l11) ? $l70 : ($l28 + $l70);
break 2;
} while (false);
do {
do {
$t205 = ($l28 > (0.0));
if ($t205) { break 1; }
$t206 = __loadF64((($l21 + (((($l25 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l63 = $t206;
break 2;
} while (false);
$t207 = __loadF64((($l21 + (((($l25 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l63 = $t207 + ($l28 * (-0.5));
} while (false);
$l63 = (\floor((($l63 * (1.3333333333333333)) + (0.5)))) * (0.75);
do {
do {
$t208 = (((int)(($l44 > (0.0)))) === 0);
if ($t208) { break 1; }
$t209 = __loadF64((($l21 + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l70 = $t209 + ($l44 * (-0.5));
break 2;
} while (false);
$t210 = __loadF64((($l21 + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l70 = $t210;
} while (false);
$l70 = (\floor((($l70 * (1.3333333333333333)) + (0.5)))) * (0.75);
$l44 = ($l15) ? $l70 : ($l44 + $l70);
$l63 = ($l11) ? ($l28 + $l63) : $l63;
} while (false);
$t211 = ($l63 <= ($l44 + (0.001)));
if ($t211) { continue 1; }
$l28 = $l55 * (0.5);
do {
do {
$t212 = ($l38 === 0);
if ($t212) { break 1; }
$l55 = 0.75;
do {
$l28 = (\floor((($l28 * (1.3333333333333333)) + (0.5)))) * (0.75);
$t213 = ($l28 < (0.75));
if ($t213) { break 1; }
$l25 = \unpack('q', \pack('e', $l28))[1];
$t214 = __ltu64(9218868437227405312, ($l25 & 9223372036854775807));
if ($t214) { break 1; }
$l55 = (($l28 > (0.75))) ? $l28 : (\unpack('e', \pack('q', ($l25 & 4604930618986332160)))[1]);
} while (false);
$t215 = __loadF64($l27);
$l28 = (\floor((($t215 * (1.3333333333333333)) + (0.5)))) * (0.75);
break 2;
} while (false);
do {
$t216 = $l53;
if ($t216) { break 1; }
$t217 = __loadF64($l54);
$l28 = (\floor(((($t217 - $l28) * (1.3333333333333333)) + (0.5)))) * (0.75);
break 2;
} while (false);
$l55 = 0.75;
do {
$l28 = (\floor((($l28 * (1.3333333333333333)) + (0.5)))) * (0.75);
$t218 = ($l28 < (0.75));
if ($t218) { break 1; }
$l25 = \unpack('q', \pack('e', $l28))[1];
$t219 = __ltu64(9218868437227405312, ($l25 & 9223372036854775807));
if ($t219) { break 1; }
$l55 = (($l28 > (0.75))) ? $l28 : (\unpack('e', \pack('q', ($l25 & 4604930618986332160)))[1]);
} while (false);
$t220 = __loadF64($l31);
$l28 = ((\floor((($t220 * (1.3333333333333333)) + (0.5)))) * (0.75)) - $l55;
} while (false);
__storeI3216($l2 + 453, 0);
__storeI328($l2 + 452, $l58);
__storeI32($l2 + 448, $l39);
__storeF64($l2 + 440, $l55);
__storeF64($l2 + 152, $l55);
__storeF64($l2 + 128, $l44);
__storeF64($l2 + 144, $l63 - $l44);
__storeF64($l2 + 136, $l28);
$l28 = $l28 + ($l55 * (0.5));
F1526::run($l0, ($l2 + 440) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF, $l44, $l28, $l63, $l28);
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t221 = ($l13 === $l17);
if ($t221) { break 1; }
$l26 = __add64($l13, 1);
$l51 = __mul64($l26, $l19);
$l71 = __mul64($l13, $l22);
$l8 = __add64($l71, 4294967295);
$l20 = __mul64((__add64($l13, 4294967295)), $l19);
$l29 = (int)(($l13 === 0));
$l14 = $l29 & $l42;
$l58 = ($l27 + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l72 = __mul64($l26, $l22);
$l52 = __add64($l72, 4294967295);
$l15 = ((int)(($l26 === $l17))) & $l43;
$l53 = ($l27 + (((($l26 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l25 = 0;
break 2;
} while (false);
do {
$t222 = $l35;
if ($t222) { break 1; }
F70::run($l34);
} while (false);
do {
$t223 = $l33;
if ($t223) { break 1; }
F70::run($l32);
} while (false);
$t224 = $l30;
if ($t224) { continue 10; }
F70::run($l27);
continue 10;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = ($l18 + (__mul32((($l12 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = $l25;
$t225 = ($l19 === $l13);
if ($t225) { break 2; }
$t226 = __loadI64((($l11 + 40) & 0xFFFFFFFF));
__storeI64($l2 + 432, $t226);
$t227 = __loadI64((($l11 + 32) & 0xFFFFFFFF));
__storeI64($l2 + 424, $t227);
$l11 = ($l11 + 24) & 0xFFFFFFFF;
$t228 = __loadI64($l11);
__storeI64($l2 + 416, $t228);
$l25 = __add64($l13, 1);
$t229 = F1610::run($l11);
$t230 = (($t229 & 1) === 0);
if ($t230) { continue 1; }
break;
}
$l16 = 0;
$t231 = __loadF64($l2 + 416);
$l28 = $t231;
__storeI3216($l2 + 413, 0);
$t232 = F963::run($l28);
$l63 = $t232;
__storeF64($l2 + 400, $l63);
$t233 = __loadI328U($l2 + 428);
__storeI328($l2 + 412, $t233);
$t234 = __loadI32($l2 + 424);
__storeI32($l2 + 408, $t234);
$l28 = 0.0;
$l10 = 4294967295;
do {
do {
$t235 = ($l29 === 0);
if ($t235) { break 1; }
$l9 = 4294967295;
$l45 = 0;
$l46 = 0;
$l41 = 0;
$l40 = 0;
$l44 = 0.0;
break 2;
} while (false);
$l11 = ($l34 + (__mul32((((__add64($l13, $l20)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t236 = __loadI32($l11 + 20);
$l73 = $t236;
$t237 = __loadI32($l11 + 16);
$l9 = $t237;
$t238 = __loadI328U($l11 + 15);
$l74 = $t238;
$t239 = __loadI328U($l11 + 14);
$l45 = $t239;
$t240 = __loadI328U($l11 + 13);
$l46 = $t240;
$t241 = __loadI328U($l11 + 12);
$l41 = $t241;
$t242 = __loadI32($l11 + 8);
$l40 = $t242;
$t243 = __loadF64($l11);
$l44 = $t243;
} while (false);
__storeI32($l2 + 396, $l73);
__storeI32($l2 + 392, $l9);
__storeI328($l2 + 391, $l74);
__storeI328($l2 + 390, $l45);
__storeI328($l2 + 389, $l46);
__storeI328($l2 + 388, $l41);
__storeI32($l2 + 384, $l40);
__storeF64($l2 + 376, $l44);
do {
do {
$l38 = (int)(($l13 === 0));
$t244 = ($l38 === 0);
if ($t244) { break 1; }
$l9 = 0;
$l45 = 0;
$l46 = 0;
break 2;
} while (false);
$l11 = ($l32 + (__mul32((((__add64($l8, $l13)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t245 = __loadI32($l11 + 20);
$l75 = $t245;
$t246 = __loadI32($l11 + 16);
$l10 = $t246;
$t247 = __loadI328U($l11 + 15);
$l76 = $t247;
$t248 = __loadI328U($l11 + 14);
$l16 = $t248;
$t249 = __loadI328U($l11 + 13);
$l9 = $t249;
$t250 = __loadI328U($l11 + 12);
$l45 = $t250;
$t251 = __loadI32($l11 + 8);
$l46 = $t251;
$t252 = __loadF64($l11);
$l28 = $t252;
} while (false);
__storeI32($l2 + 372, $l75);
__storeI32($l2 + 368, $l10);
__storeI328($l2 + 367, $l76);
__storeI328($l2 + 366, $l16);
__storeI328($l2 + 365, $l9);
__storeI328($l2 + 364, $l45);
__storeI32($l2 + 360, $l46);
__storeF64($l2 + 352, $l28);
$l44 = 0.0;
do {
do {
$l39 = (int)(!__ltu64($l13, $l22));
$t253 = ($l39 === 0);
if ($t253) { break 1; }
$l16 = 0;
$l10 = 4294967295;
$l9 = 0;
$l45 = 0;
$l46 = 0;
$l28 = 0.0;
break 2;
} while (false);
$l11 = ($l32 + (__mul32((((__add64($l13, $l71)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t254 = __loadI32($l11 + 20);
$l77 = $t254;
$t255 = __loadI32($l11 + 16);
$l10 = $t255;
$t256 = __loadI328U($l11 + 15);
$l78 = $t256;
$t257 = __loadI328U($l11 + 14);
$l16 = $t257;
$t258 = __loadI328U($l11 + 13);
$l9 = $t258;
$t259 = __loadI328U($l11 + 12);
$l45 = $t259;
$t260 = __loadI32($l11 + 8);
$l46 = $t260;
$t261 = __loadF64($l11);
$l28 = $t261;
} while (false);
__storeI32($l2 + 348, $l77);
__storeI32($l2 + 344, $l10);
__storeI328($l2 + 343, $l78);
__storeI328($l2 + 342, $l16);
__storeI328($l2 + 341, $l9);
__storeI328($l2 + 340, $l45);
__storeI32($l2 + 336, $l46);
__storeF64($l2 + 328, $l28);
$t262 = F1611::run(($l2 + 352) & 0xFFFFFFFF, ($l2 + 328) & 0xFFFFFFFF);
$l11 = (($t262 === 1)) ? (($l2 + 352) & 0xFFFFFFFF) : (($l2 + 328) & 0xFFFFFFFF);
$t263 = __loadI64($l11 + 16);
__storeI64($l2 + 200, $t263);
$t264 = __loadI64($l11 + 8);
__storeI64($l2 + 192, $t264);
$t265 = __loadI64($l11);
$l79 = $t265;
__storeI64($l2 + 184, $l79);
do {
$t266 = $l14;
if ($t266) { break 1; }
$t267 = F1610::run(($l2 + 184) & 0xFFFFFFFF);
$t268 = (($t267 & 1) === 0);
if ($t268) { break 1; }
$t269 = F963::run(\unpack('e', \pack('q', $l79))[1]);
$l44 = $t269;
} while (false);
$t270 = F1611::run(($l2 + 376) & 0xFFFFFFFF, ($l2 + 416) & 0xFFFFFFFF);
$l54 = $t270;
$t271 = F1611::run(($l2 + 184) & 0xFFFFFFFF, (($l54 === 1)) ? (($l2 + 376) & 0xFFFFFFFF) : (($l2 + 416) & 0xFFFFFFFF));
$l37 = $t271;
$l28 = 0.0;
$l16 = 0;
$l10 = 4294967295;
$l9 = 4294967295;
$l45 = 0;
$l46 = 0;
$l41 = 0;
$l40 = 0;
$l55 = 0.0;
do {
$t272 = !__ltu64($l26, $l17);
if ($t272) { break 1; }
$l11 = ($l34 + (__mul32((((__add64($l13, $l51)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t273 = __loadI32($l11 + 20);
$l80 = $t273;
$t274 = __loadI32($l11 + 16);
$l9 = $t274;
$t275 = __loadI328U($l11 + 15);
$l81 = $t275;
$t276 = __loadI328U($l11 + 14);
$l45 = $t276;
$t277 = __loadI328U($l11 + 13);
$l46 = $t277;
$t278 = __loadI328U($l11 + 12);
$l41 = $t278;
$t279 = __loadI32($l11 + 8);
$l40 = $t279;
$t280 = __loadF64($l11);
$l55 = $t280;
} while (false);
__storeI32($l2 + 324, $l80);
__storeI32($l2 + 320, $l9);
__storeI328($l2 + 319, $l81);
__storeI328($l2 + 318, $l45);
__storeI328($l2 + 317, $l46);
__storeI328($l2 + 316, $l41);
__storeI32($l2 + 312, $l40);
__storeF64($l2 + 304, $l55);
do {
do {
$t281 = ($l38 === 0);
if ($t281) { break 1; }
$l9 = 0;
$l45 = 0;
$l46 = 0;
break 2;
} while (false);
$l11 = ($l32 + (__mul32((((__add64($l52, $l13)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t282 = __loadI32($l11 + 20);
$l82 = $t282;
$t283 = __loadI32($l11 + 16);
$l10 = $t283;
$t284 = __loadI328U($l11 + 15);
$l83 = $t284;
$t285 = __loadI328U($l11 + 14);
$l16 = $t285;
$t286 = __loadI328U($l11 + 13);
$l9 = $t286;
$t287 = __loadI328U($l11 + 12);
$l45 = $t287;
$t288 = __loadI32($l11 + 8);
$l46 = $t288;
$t289 = __loadF64($l11);
$l28 = $t289;
} while (false);
__storeI32($l2 + 300, $l82);
__storeI32($l2 + 296, $l10);
__storeI328($l2 + 295, $l83);
__storeI328($l2 + 294, $l16);
__storeI328($l2 + 293, $l9);
__storeI328($l2 + 292, $l45);
__storeI32($l2 + 288, $l46);
__storeF64($l2 + 280, $l28);
$l55 = 0.0;
do {
do {
$t290 = ($l39 === 0);
if ($t290) { break 1; }
$l16 = 0;
$l10 = 4294967295;
$l9 = 0;
$l45 = 0;
$l46 = 0;
$l28 = 0.0;
break 2;
} while (false);
$l11 = ($l32 + (__mul32((((__add64($l13, $l72)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t291 = __loadI32($l11 + 20);
$l84 = $t291;
$t292 = __loadI32($l11 + 16);
$l10 = $t292;
$t293 = __loadI328U($l11 + 15);
$l85 = $t293;
$t294 = __loadI328U($l11 + 14);
$l16 = $t294;
$t295 = __loadI328U($l11 + 13);
$l9 = $t295;
$t296 = __loadI328U($l11 + 12);
$l45 = $t296;
$t297 = __loadI32($l11 + 8);
$l46 = $t297;
$t298 = __loadF64($l11);
$l28 = $t298;
} while (false);
__storeI32($l2 + 276, $l84);
__storeI32($l2 + 272, $l10);
__storeI328($l2 + 271, $l85);
__storeI328($l2 + 270, $l16);
__storeI328($l2 + 269, $l9);
__storeI328($l2 + 268, $l45);
__storeI32($l2 + 264, $l46);
__storeF64($l2 + 256, $l28);
$t299 = F1611::run(($l2 + 280) & 0xFFFFFFFF, ($l2 + 256) & 0xFFFFFFFF);
$l11 = (($t299 === 1)) ? (($l2 + 280) & 0xFFFFFFFF) : (($l2 + 256) & 0xFFFFFFFF);
$t300 = __loadI64($l11 + 16);
__storeI64($l2 + 176, $t300);
$t301 = __loadI64($l11 + 8);
__storeI64($l2 + 168, $t301);
$t302 = __loadI64($l11);
$l79 = $t302;
__storeI64($l2 + 160, $l79);
do {
$t303 = $l15;
if ($t303) { break 1; }
$t304 = F1610::run(($l2 + 160) & 0xFFFFFFFF);
$t305 = (($t304 & 1) === 0);
if ($t305) { break 1; }
$t306 = F963::run(\unpack('e', \pack('q', $l79))[1]);
$l55 = $t306;
} while (false);
$t307 = F1611::run(($l2 + 416) & 0xFFFFFFFF, ($l2 + 304) & 0xFFFFFFFF);
$l11 = $t307;
$t308 = F1611::run(($l2 + 160) & 0xFFFFFFFF, (($l11 === 1)) ? (($l2 + 416) & 0xFFFFFFFF) : (($l2 + 304) & 0xFFFFFFFF));
$l16 = $t308;
do {
do {
$t309 = ($l14 === 0);
if ($t309) { break 1; }
$t310 = __loadF64($l27);
$l28 = (\floor((($t310 * (1.3333333333333333)) + (0.5)))) * (0.75);
break 2;
} while (false);
$l10 = ((int)(($l54 !== 1))) & ((int)(($l37 !== 1)));
do {
do {
$t311 = ($l44 > (0.0));
if ($t311) { break 1; }
$t312 = __loadF64($l58);
$l28 = $t312;
break 2;
} while (false);
$t313 = __loadF64($l58);
$l28 = $t313 + ($l44 * (-0.5));
} while (false);
$l28 = (\floor((($l28 * (1.3333333333333333)) + (0.5)))) * (0.75);
$l28 = ($l10) ? $l28 : ($l44 + $l28);
} while (false);
do {
do {
$t314 = ($l15 === 0);
if ($t314) { break 1; }
$t315 = __loadF64($l31);
$l44 = (\floor((($t315 * (1.3333333333333333)) + (0.5)))) * (0.75);
break 2;
} while (false);
$l11 = ((int)(($l11 !== 4294967295))) & ((int)(($l16 !== 1)));
do {
do {
$t316 = ($l55 > (0.0));
if ($t316) { break 1; }
$t317 = __loadF64($l53);
$l44 = $t317;
break 2;
} while (false);
$t318 = __loadF64($l53);
$l44 = $t318 + ($l55 * (-0.5));
} while (false);
$l44 = (\floor((($l44 * (1.3333333333333333)) + (0.5)))) * (0.75);
$l44 = ($l11) ? ($l55 + $l44) : $l44;
} while (false);
$t319 = ($l44 <= ($l28 + (0.001)));
if ($t319) { continue 2; }
__storeF64($l2 + 104, $l28);
__storeF64($l2 + 120, $l44 - $l28);
__storeF64($l2 + 112, $l63);
$t320 = __loadF64((($l21 + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l55 = $l63 * (0.5);
$l63 = (\floor(((($t320 - $l55) * (1.3333333333333333)) + (0.5)))) * (0.75);
__storeF64($l2 + 96, $l63);
$l55 = $l55 + $l63;
F1526::run($l0, ($l2 + 400) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF, $l55, $l28, $l55, $l44);
continue 2;
} while (false);
break;
}
$l12 = ($l12 + $l36) & 0xFFFFFFFF;
$l13 = $l26;
continue 1;
}
} while (false);
$l12 = ($l12 + $l37) & 0xFFFFFFFF;
$l26 = __add64($l26, 1);
continue 1;
}
} while (false);
$l14 = ($l14 + $l38) & 0xFFFFFFFF;
$l20 = __add64($l20, 1);
continue 1;
}
} while (false);
$l40 = ($l40 + $l39) & 0xFFFFFFFF;
$l25 = __add64($l25, 1);
continue 1;
}
} while (false);
break;
}
F38::run(1152335606, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1152335606, 72);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1152335606, 62);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1152335606, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1152335606, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1152335606, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1152335606, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t321 = __loadI32($l1);
$t322 = __loadI64($l1 + 8);
$t323 = __loadI64($l1 + 16);
F1598::run($t321, $t322, $t323);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 720) & 0xFFFFFFFF;
}
}
