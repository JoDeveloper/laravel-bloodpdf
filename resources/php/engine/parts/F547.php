<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F547 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, $l36, $l37, $l38, $l39) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l57 = 0.0;
$l58 = 0.0;
$l59 = 0;
$l60 = 0.0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l40 = ($__bloodpdfEngineG0 - 1424) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l40;
$l41 = 0;
__storeI64($l40 + 1136, 0);
__storeI64($l40 + 1128, 0);
__storeI64($l40 + 1120, 0);
__storeI64($l40 + 1112, 0);
$t0 = __loadI32($l3);
$l42 = $t0;
$t1 = __loadI64($l3 + 8);
$l43 = $t1;
$l44 = ($l40 + 432) & 0xFFFFFFFF;
$l45 = ($l40 + 680) & 0xFFFFFFFF;
$l46 = ($l40 + 752) & 0xFFFFFFFF;
$l47 = ($l40 + 736) & 0xFFFFFFFF;
$l48 = ($l40 + 720) & 0xFFFFFFFF;
$l49 = ($l40 + 704) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2 = ($l41 !== $l43);
if ($t2) { break 1; }
$l50 = 1;
break 3;
} while (false);
$l51 = __add64($l41, 1);
$l50 = ($l42 + (((($l41 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t3 = __loadI64($l50 + 8);
$l52 = __add64($t3, 1);
$l53 = 22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l54 = ($l53 + 28) & 0xFFFFFFFF;
do {
$l52 = __add64($l52, -1);
$t4 = (((int)(($l52 === 0))) === 0);
if ($t4) { break 1; }
$l41 = $l51;
continue 3;
} while (false);
$t5 = __loadI32($l50);
$l55 = ($t5 + $l53) & 0xFFFFFFFF;
$l53 = $l54;
$t6 = __loadI3216U($l55);
$t7 = ($t6 < 2);
if ($t7) { continue 1; }
break;
}
break;
}
$l50 = (int)(!__ltu64($l41, $l43));
} while (false);
do {
do {
do {
do {
do {
$l56 = (int)(($l5 === 0));
$t8 = ($l56 === 0);
if ($t8) { break 1; }
$l57 = 0.0;
break 2;
} while (false);
$l53 = $l4;
do {
$t9 = (($l22 & 1) === 0);
if ($t9) { break 1; }
$l52 = __add64($l7, -1);
$t10 = __ltu64($l7, $l52);
if ($t10) { break 4; }
$t11 = !__ltu64($l52, $l5);
if ($t11) { break 3; }
$l53 = ($l4 + (((($l52 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
} while (false);
$t12 = __loadF64($l53);
$l57 = $t12;
} while (false);
do {
$t13 = __loadI328U($l3 + 37);
$t14 = ($t13 !== 1);
if ($t14) { break 1; }
$l41 = 0;
$l4 = 0;
do {
$t15 = ($l43 === 0);
if ($t15) { break 1; }
F138::run(($l40 + 16) & 0xFFFFFFFF, 0, 0, 0, 104, $l43, 0, 378967519);
$t16 = __loadI32($l40 + 16);
$l4 = $t16;
$t17 = __loadI64($l40 + 32);
$l41 = $t17;
} while (false);
$l54 = ($l42 + 24) & 0xFFFFFFFF;
$l55 = 0;
$l52 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t18 = ($l43 !== $l52);
if ($t18) { break 1; }
$t19 = __loadI32($l3);
$t20 = __loadI64($l3 + 8);
$t21 = __loadI64($l3 + 16);
F1571::run($t19, $t20, $t21);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
__storeI328($l0 + 103, 0);
__storeI64($l0 + 88, -4294967296);
__storeI32($l0 + 80, 0);
__storeI64($l0 + 56, -4167731427214848790);
__storeI3216($l0 + 100, 0);
__storeI32($l0 + 96, 0);
__storeI64($l0 + 24, 0);
__storeF64($l0 + 16, $l34);
__storeI64($l0 + 8, 0);
__storeF64($l0, $l57);
__storeI64($l0 + 64, 0);
__storeI64($l0 + 72, -4167731427214848790);
$t22 = __loadI328U($l3 + 36);
__storeI328($l0 + 102, $t22);
$t23 = __loadI32($l3 + 32);
__storeI32($l0 + 84, $t23);
__storeI64($l0 + 48, $l41);
__storeI64($l0 + 40, $l43);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l4);
break 6;
} while (false);
$l50 = 0;
do {
$t24 = __loadI32($l54);
$l53 = $t24;
$t25 = ($l53 === 4294967295);
if ($t25) { break 1; }
$t26 = __loadI64($l1 + 1344);
$t27 = !__ltu64($l53, $t26);
if ($t27) { break 1; }
$t28 = __loadI32($l1 + 1336);
$t29 = __loadI32((($t28 + (($l53 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l50 = $t29;
} while (false);
do {
$t30 = __ltu64($l52, $l41);
if ($t30) { break 1; }
F68::run($l40, $l4, $l52, $l41, 104, 378967519);
$t31 = __loadI32($l40);
$l4 = $t31;
$t32 = __loadI64($l40 + 8);
$l41 = $t32;
} while (false);
$l53 = ($l4 + $l55) & 0xFFFFFFFF;
__storeF64($l53, $l57);
__storeI64((($l53 + 24) & 0xFFFFFFFF), 0);
__storeF64((($l53 + 16) & 0xFFFFFFFF), $l34);
__storeI64((($l53 + 8) & 0xFFFFFFFF), 0);
__storeI64((($l53 + 32) & 0xFFFFFFFF), 0);
__storeI64((($l53 + 40) & 0xFFFFFFFF), 0);
__storeI64((($l53 + 48) & 0xFFFFFFFF), 0);
__storeI64((($l53 + 96) & 0xFFFFFFFF), 2814749767106560);
__storeI64((($l53 + 88) & 0xFFFFFFFF), -4294967296);
__storeI32((($l53 + 84) & 0xFFFFFFFF), $l50);
__storeI32((($l53 + 80) & 0xFFFFFFFF), 0);
__storeI64((($l53 + 72) & 0xFFFFFFFF), -4167731427214848790);
__storeI64((($l53 + 64) & 0xFFFFFFFF), 0);
__storeI64((($l53 + 56) & 0xFFFFFFFF), -4167731427214848790);
$l52 = __add64($l52, 1);
$l54 = ($l54 + 32) & 0xFFFFFFFF;
$l55 = ($l55 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
do {
$t33 = (($l23 & 1) === 0);
if ($t33) { break 1; }
$t34 = __loadI328U($l3 + 36);
$t35 = (($l50 & (((int)(($t34 === 8))) & ((int)(__ltu64(127, $l43))))) !== 1);
if ($t35) { break 1; }
$l53 = ($l42 + 24) & 0xFFFFFFFF;
$l52 = $l43;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = ($l52 === 0);
if ($t36) { break 2; }
do {
$t37 = __loadI32($l53);
$l55 = $t37;
$t38 = ($l55 === 4294967295);
if ($t38) { break 1; }
$l54 = 0;
do {
$t39 = __loadI64($l1 + 1344);
$t40 = !__ltu64($l55, $t39);
if ($t40) { break 1; }
$t41 = __loadI32($l1 + 1336);
$t42 = __loadI32((($t41 + (($l55 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l54 = $t42;
} while (false);
$t43 = __loadI64($l1 + 264);
$t44 = !__ltu64($l54, $t43);
if ($t44) { break 6; }
$t45 = __loadI32($l1 + 256);
$l54 = ($t45 + (__mul32($l54, 2936))) & 0xFFFFFFFF;
$t46 = __loadI328U($l54 + 2897);
$t47 = ($t46 === 2);
if ($t47) { break 4; }
$t48 = __loadI328U($l54 + 2896);
$t49 = ($t48 === 2);
if ($t49) { break 4; }
} while (false);
$l52 = __add64($l52, -1);
$l53 = ($l53 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t50 = __loadI64($l1 + 264);
$t51 = __loadI32($l3 + 32);
$l2 = $t51;
$t52 = !__ltu64($l2, $t50);
if ($t52) { break 2; }
$t53 = __loadI32($l1 + 256);
$t54 = __loadI32((($t53 + (__mul32($l2, 2936))) & 0xFFFFFFFF) + 2840);
$l37 = $t54;
$l53 = 0;
$l52 = 0;
$l41 = 0;
$l50 = 0;
do {
$t55 = $l56;
if ($t55) { break 1; }
F138::run(($l40 + 232) & 0xFFFFFFFF, 0, 0, 0, 8, $l5, 0, 378967519);
$t56 = __loadI32($l40 + 232);
$l50 = $t56;
$t57 = __loadI64($l40 + 248);
$l41 = $t57;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t58 = ($l5 === $l52);
if ($t58) { break 2; }
$t59 = __loadF64((($l4 + $l53) & 0xFFFFFFFF));
$l58 = $t59;
do {
$t60 = __ltu64($l52, $l41);
if ($t60) { break 1; }
F68::run(($l40 + 216) & 0xFFFFFFFF, $l50, $l52, $l41, 8, 378967519);
$t61 = __loadI32($l40 + 216);
$l50 = $t61;
$t62 = __loadI64($l40 + 224);
$l41 = $t62;
} while (false);
__storeF64((($l50 + $l53) & 0xFFFFFFFF), $l58);
$l52 = __add64($l52, 1);
$l53 = ($l53 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l53 = 0;
$l52 = 0;
$l51 = 0;
$l42 = 0;
do {
$t63 = ($l7 === 0);
if ($t63) { break 1; }
F138::run(($l40 + 192) & 0xFFFFFFFF, 0, 0, 0, 8, $l7, 0, 378967519);
$t64 = __loadI32($l40 + 192);
$l42 = $t64;
$t65 = __loadI64($l40 + 208);
$l51 = $t65;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t66 = ($l7 === $l52);
if ($t66) { break 2; }
$t67 = __loadF64((($l6 + $l53) & 0xFFFFFFFF));
$l58 = $t67;
do {
$t68 = __ltu64($l52, $l51);
if ($t68) { break 1; }
F68::run(($l40 + 176) & 0xFFFFFFFF, $l42, $l52, $l51, 8, 378967519);
$t69 = __loadI32($l40 + 176);
$l42 = $t69;
$t70 = __loadI64($l40 + 184);
$l51 = $t70;
} while (false);
__storeF64((($l42 + $l53) & 0xFFFFFFFF), $l58);
$l52 = __add64($l52, 1);
$l53 = ($l53 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l53 = 0;
$l52 = 0;
$l38 = 0;
$l4 = 0;
do {
$t71 = ($l13 === 0);
if ($t71) { break 1; }
F138::run(($l40 + 152) & 0xFFFFFFFF, 0, 0, 0, 4, $l13, 0, 378967519);
$t72 = __loadI32($l40 + 152);
$l4 = $t72;
$t73 = __loadI64($l40 + 168);
$l38 = $t73;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t74 = ($l13 === $l52);
if ($t74) { break 2; }
$t75 = __loadI32((($l12 + $l53) & 0xFFFFFFFF));
$l54 = $t75;
do {
$t76 = __ltu64($l52, $l38);
if ($t76) { break 1; }
F68::run(($l40 + 136) & 0xFFFFFFFF, $l4, $l52, $l38, 4, 378967519);
$t77 = __loadI32($l40 + 136);
$l4 = $t77;
$t78 = __loadI64($l40 + 144);
$l38 = $t78;
} while (false);
__storeI32((($l4 + $l53) & 0xFFFFFFFF), $l54);
$l52 = __add64($l52, 1);
$l53 = ($l53 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l53 = 0;
$l52 = 0;
$l15 = 0;
$l6 = 0;
do {
$t79 = ($l27 === 0);
if ($t79) { break 1; }
F138::run(($l40 + 112) & 0xFFFFFFFF, 0, 0, 0, 16, $l27, 0, 378967519);
$t80 = __loadI32($l40 + 112);
$l6 = $t80;
$t81 = __loadI64($l40 + 128);
$l15 = $t81;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t82 = ($l27 === $l52);
if ($t82) { break 2; }
do {
$t83 = __ltu64($l52, $l15);
if ($t83) { break 1; }
F68::run(($l40 + 96) & 0xFFFFFFFF, $l6, $l52, $l15, 16, 378967519);
$t84 = __loadI32($l40 + 96);
$l6 = $t84;
$t85 = __loadI64($l40 + 104);
$l15 = $t85;
} while (false);
$l54 = ($l6 + $l53) & 0xFFFFFFFF;
$l55 = ($l26 + $l53) & 0xFFFFFFFF;
$t86 = __loadI64($l55 + 8);
__storeI64($l54 + 8, $t86);
$t87 = __loadI64($l55);
__storeI64($l54, $t87);
$l52 = __add64($l52, 1);
$l53 = ($l53 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l53 = 0;
$l52 = 0;
$l11 = 0;
$l26 = 0;
do {
$t88 = ($l29 === 0);
if ($t88) { break 1; }
F138::run(($l40 + 72) & 0xFFFFFFFF, 0, 0, 0, 16, $l29, 0, 378967519);
$t89 = __loadI32($l40 + 72);
$l26 = $t89;
$t90 = __loadI64($l40 + 88);
$l11 = $t90;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t91 = ($l29 === $l52);
if ($t91) { break 2; }
do {
$t92 = __ltu64($l52, $l11);
if ($t92) { break 1; }
F68::run(($l40 + 56) & 0xFFFFFFFF, $l26, $l52, $l11, 16, 378967519);
$t93 = __loadI32($l40 + 56);
$l26 = $t93;
$t94 = __loadI64($l40 + 64);
$l11 = $t94;
} while (false);
$l54 = ($l26 + $l53) & 0xFFFFFFFF;
$l55 = ($l28 + $l53) & 0xFFFFFFFF;
$t95 = __loadI64($l55 + 8);
__storeI64($l54 + 8, $t95);
$t96 = __loadI64($l55);
__storeI64($l54, $t96);
$l52 = __add64($l52, 1);
$l53 = ($l53 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t97 = __loadI64($l3);
$l52 = $t97;
__storeI64($l3, 0);
$t98 = __loadI64($l3 + 8);
$l9 = $t98;
__storeI64($l3 + 8, 0);
$t99 = __loadI64($l3 + 16);
$l59 = $t99;
__storeI64($l3 + 16, 0);
$t100 = __loadI64($l30);
__storeI64($l49, $t100);
$t101 = __loadI64($l30 + 8);
__storeI64($l49 + 8, $t101);
$t102 = __loadI64($l31);
__storeI64($l48, $t102);
$t103 = __loadI64($l31 + 8);
__storeI64($l48 + 8, $t103);
__storeI64($l40 + 536, $l52);
__storeI64($l40 + 544, $l9);
__storeI64($l40 + 552, $l59);
$t104 = __loadI64($l1 + 3080);
$l9 = $t104;
$t105 = __loadI64($l32 + 8);
__storeI64($l47 + 8, $t105);
$t106 = __loadI64($l32);
__storeI64($l47, $t106);
$t107 = __loadI64($l33 + 8);
__storeI64($l46 + 8, $t107);
$t108 = __loadI64($l33);
__storeI64($l46, $t108);
$t109 = __loadI64($l36 + 16);
__storeI64($l45 + 16, $t109);
$t110 = __loadI64($l36 + 8);
__storeI64($l45 + 8, $t110);
$t111 = __loadI64($l36);
__storeI64($l45, $t111);
do {
do {
$t112 = __loadI64($l40 + 696);
$l59 = $t112;
$t113 = ($l59 > 0);
if ($t113) { break 1; }
$l52 = $l9;
$t114 = ($l59 !== -5764607523034234880);
if ($t114) { break 2; }
} while (false);
F179::run($l45);
$t115 = __loadI64($l1 + 3080);
$l52 = $t115;
} while (false);
$l54 = ($l9 & 0xFFFFFFFF);
__storeF64($l40 + 784, $l20);
__storeF64($l40 + 776, $l19);
__storeI64($l40 + 624, $l38);
__storeI64($l40 + 616, $l13);
__storeI32($l40 + 612, 0);
__storeI32($l40 + 608, $l4);
__storeI64($l40 + 600, $l51);
__storeI64($l40 + 592, $l7);
__storeI32($l40 + 588, 0);
__storeI32($l40 + 584, $l42);
__storeI64($l40 + 576, $l41);
__storeI64($l40 + 568, $l5);
__storeI32($l40 + 564, 0);
__storeI32($l40 + 560, $l50);
__storeI64($l40 + 768, 0);
__storeI32($l40 + 816, $l37);
__storeF64($l40 + 808, $l57);
__storeF64($l40 + 800, $l35);
__storeF64($l40 + 792, $l34);
__storeI64($l40 + 672, $l11);
__storeI64($l40 + 664, $l29);
__storeI32($l40 + 660, 0);
__storeI32($l40 + 656, $l26);
__storeI64($l40 + 648, $l15);
__storeI64($l40 + 640, $l27);
__storeI32($l40 + 636, 0);
__storeI32($l40 + 632, $l6);
__storeI328($l40 + 820, $l21 & 1);
__storeI328($l40 + 821, $l22 & 1);
__storeI328($l40 + 822, $l24 & 1);
__storeI328($l40 + 823, $l25 & 1);
$t116 = __loadI32($l1 + 3072);
$l53 = $t116;
do {
$t117 = __loadI64($l1 + 3088);
$l41 = $t117;
$t118 = __ltu64($l52, $l41);
if ($t118) { break 1; }
F180::run(($l40 + 40) & 0xFFFFFFFF, $l53, $l52, $l41, 288, 378967519);
$t119 = __loadI32($l40 + 40);
$l53 = $t119;
$t120 = __loadI64($l40 + 48);
$l41 = $t120;
__storeI64($l1 + 3072, 0);
__storeI64($l1 + 3088, $l41);
__storeI32($l1 + 3072, $l53);
} while (false);
__copy($__bloodpdfEngineM, ($l53 + (__mul32((($l52 & 0xFFFFFFFF)), 288))) & 0xFFFFFFFF, ($l40 + 536) & 0xFFFFFFFF, 288);
__storeI32($l0 + 84, $l2);
__storeI32($l0 + 80, 0);
__storeI64($l0 + 88, -4294967296);
__storeI64($l0 + 32, 0);
__storeF64($l0 + 24, __u64tof((__mul64($l43, 20))));
__storeF64($l0 + 16, $l34);
__storeI64($l0 + 8, 0);
__storeF64($l0, $l57);
__storeI64($l1 + 3080, __add64($l52, 1));
__storeI64($l0 + 40, 0);
__storeI64($l0 + 48, 0);
__storeI32($l0 + 100, 17301504);
__storeI32($l0 + 96, $l54);
__storeI64($l0 + 72, -4167731427214848790);
__storeI64($l0 + 64, 0);
__storeI64($l0 + 56, -4167731427214848790);
break 6;
} while (false);
__storeI64($l40 + 1368, 0);
__storeI64($l40 + 1360, 0);
__storeI64($l40 + 1352, 0);
do {
do {
$t121 = ($l50 === 0);
if ($t121) { break 1; }
$l53 = 0;
$l52 = 0;
$l59 = 0;
$l50 = 0;
do {
$t122 = ($l43 === 0);
if ($t122) { break 1; }
F138::run(($l40 + 272) & 0xFFFFFFFF, 0, 0, 0, 104, $l43, 0, 378967519);
$t123 = __loadI32($l40 + 272);
$l50 = $t123;
$t124 = __loadI64($l40 + 288);
$l59 = $t124;
} while (false);
$l54 = ($l42 + 28) & 0xFFFFFFFF;
$l58 = 0.0;
$l41 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t125 = ($l43 !== $l52);
if ($t125) { break 1; }
do {
$t126 = __loadI64($l40 + 1368);
$t127 = ($t126 === 0);
if ($t127) { break 1; }
$t128 = __loadI6432U($l40 + 1352);
F70::run($t128);
} while (false);
$t129 = __loadI32($l3);
$t130 = __loadI64($l3 + 8);
$t131 = __loadI64($l3 + 16);
F1571::run($t129, $t130, $t131);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$t132 = (((int)(($l41 === 0))) === 0);
if ($t132) { break 3; }
$l60 = 0.0;
break 4;
} while (false);
$l51 = __add64($l38, $l52);
$t133 = __ltu64($l51, $l38);
if ($t133) { break 5; }
$t134 = __loadI328U($l54);
$l55 = $t134;
F345::run(($l40 + 1248) & 0xFFFFFFFF, $l1, $l2, $l42, $l43, $l52, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l13, $l14, $l15, $l18, $l19, $l21, $l22, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, $l36, $l57, $l58, ($l40 + 1352) & 0xFFFFFFFF, $l37, $l51, $l39);
$t135 = __loadF64($l40 + 1272);
$l60 = $t135;
do {
$t136 = __ltu64($l52, $l59);
if ($t136) { break 1; }
F68::run(($l40 + 256) & 0xFFFFFFFF, $l50, $l52, $l59, 104, 378967519);
$t137 = __loadI32($l40 + 256);
$l50 = $t137;
$t138 = __loadI64($l40 + 264);
$l59 = $t138;
} while (false);
__copy($__bloodpdfEngineM, ($l50 + $l53) & 0xFFFFFFFF, ($l40 + 1248) & 0xFFFFFFFF, 104);
$l58 = ($l55 & 1) ? $l58 : ($l20 + ($l58 + $l60));
$l52 = __add64($l52, 1);
$l54 = ($l54 + 32) & 0xFFFFFFFF;
$l53 = ($l53 + 104) & 0xFFFFFFFF;
$l41 = __add64($l41, ((($l55 ^ 4294967295)) & 1));
continue 1;
}
} while (false);
$l60 = 0.0;
$l58 = $l58 - $l20;
$t139 = ($l58 < (0.0));
if ($t139) { break 1; }
$t140 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l58))[1]) & 9223372036854775807));
if ($t140) { break 1; }
$l60 = (($l58 > (0.0))) ? $l58 : (0.0);
} while (false);
__storeI328($l40 + 1247, 0);
__storeI64($l40 + 1232, -4294967296);
__storeI32($l40 + 1224, 0);
__storeI64($l40 + 1200, -4167731427214848790);
__storeI3216($l40 + 1244, 0);
__storeI32($l40 + 1240, 0);
__storeF64($l40 + 1168, $l60);
__storeF64($l40 + 1160, $l34);
__storeI64($l40 + 1152, 0);
__storeF64($l40 + 1144, $l57);
__storeI64($l40 + 1216, -4167731427214848790);
__storeI64($l40 + 1208, 0);
__storeI64($l40 + 1192, $l59);
__storeI64($l40 + 1184, $l43);
__storeI32($l40 + 1180, 0);
__storeI32($l40 + 1176, $l50);
$t141 = __loadI328U($l3 + 36);
__storeI328($l40 + 1246, $t141);
$t142 = __loadI32($l3 + 32);
$l53 = $t142;
__storeI32($l40 + 1228, $l53);
$t143 = __loadI328U($l3 + 24);
F1940::run($l1, $l2, ($l40 + 1144) & 0xFFFFFFFF, $t143, $l53, 0, $l16, $l17, $l20);
do {
$t144 = __loadI648U($l3 + 24);
$t145 = ($t144 !== 1);
if ($t145) { break 1; }
F960::run($l1, $l2, ($l40 + 1144) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l40 + 1144) & 0xFFFFFFFF, 104);
break 7;
} while (false);
$t146 = F721::run($l43, 8, 378967519);
$l61 = $t146;
$t147 = F721::run($l43, 1, 378967519);
$l62 = $t147;
$t148 = F721::run($l43, 1, 378967519);
$l63 = $t148;
F138::run(($l40 + 400) & 0xFFFFFFFF, 0, 0, 0, 24, $l43, 0, 378967519);
$t149 = __loadI64($l40 + 416);
$l64 = $t149;
$t150 = __loadI32($l40 + 400);
$l47 = $t150;
F138::run(($l40 + 376) & 0xFFFFFFFF, 0, 0, 0, 104, $l43, 0, 378967519);
$l46 = ($l61 & 0xFFFFFFFF);
$l56 = ($l62 & 0xFFFFFFFF);
$l48 = ($l63 & 0xFFFFFFFF);
$t151 = __loadI32($l40 + 376);
$l49 = $t151;
$t152 = __loadI64($l40 + 392);
$l65 = $t152;
$l13 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t153 = ($l43 !== $l13);
if ($t153) { break 1; }
do {
$t154 = __loadI64($l40 + 1368);
$t155 = ($t154 === 0);
if ($t155) { break 1; }
$t156 = __loadI6432U($l40 + 1352);
F70::run($t156);
} while (false);
$l27 = __sub64(0, $l43);
$l50 = 0;
$l52 = $l43;
$l15 = 0;
$l66 = 0;
$l67 = 0;
break 3;
} while (false);
$l59 = __add64($l13, 1);
do {
$l23 = ($l13 & 0xFFFFFFFF);
$l55 = ($l42 + (($l23 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t157 = __loadI328U($l55 + 28);
$t158 = ($t157 !== 1);
if ($t158) { break 1; }
__storeI64((($l46 + (($l23 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
do {
$t159 = __ltu64($l13, $l64);
if ($t159) { break 1; }
F68::run(($l40 + 344) & 0xFFFFFFFF, $l47, $l13, $l64, 24, 378967519);
$t160 = __loadI32($l40 + 344);
$l47 = $t160;
$t161 = __loadI64($l40 + 352);
$l64 = $t161;
} while (false);
$l53 = ($l47 + (__mul32($l23, 24))) & 0xFFFFFFFF;
__storeI64($l53 + 16, 0);
__storeI64($l53 + 8, 0);
__storeI64($l53, 0);
$l13 = $l59;
continue 2;
} while (false);
$l52 = __add64($l38, $l13);
$t162 = __ltu64($l52, $l38);
if ($t162) { break 5; }
F1519::run(($l40 + 1112) & 0xFFFFFFFF, $l1, $l2, $l42, $l43, $l13, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l14, $l15, $l18, $l19, $l21, $l22, 1, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l35, $l36, ($l40 + 1352) & 0xFFFFFFFF, $l37, $l52, $l39);
$t163 = __loadF64($l40 + 1136);
__storeF64((($l46 + (($l23 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t163);
$t164 = __loadI64($l40 + 1128);
__storeI64($l40 + 1104, $t164);
$t165 = __loadI64($l40 + 1120);
__storeI64($l40 + 1096, $t165);
$t166 = __loadI64($l40 + 1112);
__storeI64($l40 + 1088, $t166);
__storeI64($l40 + 1112, 0);
__storeI64($l40 + 1120, 0);
__storeI64($l40 + 1128, 0);
do {
$t167 = __loadI32($l55 + 24);
$l54 = $t167;
$t168 = ($l54 === 4294967295);
if ($t168) { break 1; }
$l53 = 0;
do {
$t169 = __loadI64($l1 + 1344);
$t170 = !__ltu64($l54, $t169);
if ($t170) { break 1; }
$t171 = __loadI32($l1 + 1336);
$t172 = __loadI32((($t171 + (($l54 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l53 = $t172;
} while (false);
$t173 = __loadI64($l1 + 264);
$t174 = !__ltu64($l53, $t173);
if ($t174) { break 5; }
$t175 = __loadI32($l1 + 256);
$t176 = __loadI328U((($t175 + (__mul32($l53, 2936))) & 0xFFFFFFFF) + 1360);
$t177 = ($t176 !== 1);
if ($t177) { break 1; }
__storeI328((($l56 + $l23) & 0xFFFFFFFF), 1);
} while (false);
$l12 = ($l48 + $l23) & 0xFFFFFFFF;
$l45 = ($l56 + $l23) & 0xFFFFFFFF;
$l41 = __sub64($l43, $l13);
$t178 = __loadI64($l55 + 8);
$l52 = $t178;
$l53 = 25;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t179 = ($l52 === 0);
if ($t179) { break 2; }
do {
do {
$t180 = __loadI32($l55);
$l54 = ($t180 + $l53) & 0xFFFFFFFF;
$t181 = __loadI6416U((($l54 + 4294967293) & 0xFFFFFFFF));
$l51 = $t181;
$t182 = __ltu64(((__ltu64($l41, $l51)) ? $l41 : $l51), 2);
if ($t182) { break 1; }
__storeI328($l12, 1);
break 2;
} while (false);
$t183 = __loadI328U($l54);
$t184 = $t183 & 1;
if ($t184) { break 1; }
$l50 = 0;
do {
$t185 = __loadI64($l1 + 1344);
$t186 = __loadI32((($l54 + 4294967271) & 0xFFFFFFFF));
$l54 = $t186;
$t187 = !__ltu64($l54, $t185);
if ($t187) { break 1; }
$t188 = __loadI32($l1 + 1336);
$t189 = __loadI32((($t188 + (($l54 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l50 = $t189;
} while (false);
$t190 = __loadI64($l1 + 264);
$t191 = !__ltu64($l50, $t190);
if ($t191) { break 6; }
$t192 = __loadI32($l1 + 256);
$t193 = __loadI328U((($t192 + (__mul32($l50, 2936))) & 0xFFFFFFFF) + 1360);
$t194 = ($t193 !== 1);
if ($t194) { break 1; }
__storeI328($l45, 1);
} while (false);
$l52 = __add64($l52, -1);
$l53 = ($l53 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t195 = __ltu64($l13, $l64);
if ($t195) { break 1; }
F68::run(($l40 + 360) & 0xFFFFFFFF, $l47, $l13, $l64, 24, 378967519);
$t196 = __loadI32($l40 + 360);
$l47 = $t196;
$t197 = __loadI64($l40 + 368);
$l64 = $t197;
} while (false);
$l53 = ($l47 + (__mul32($l23, 24))) & 0xFFFFFFFF;
$t198 = __loadI64($l40 + 1104);
__storeI64($l53 + 16, $t198);
$t199 = __loadI64($l40 + 1096);
__storeI64($l53 + 8, $t199);
$t200 = __loadI64($l40 + 1088);
__storeI64($l53, $t200);
$l13 = $l59;
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l41 = __add64($l15, -1);
$l53 = ($l15 & 0xFFFFFFFF);
$l55 = ($l53 + 4294967295) & 0xFFFFFFFF;
$l51 = __sub64(0, ((__ltu64($l15, $l52)) ? $l52 : $l15));
$l54 = ((($l42 + (($l53 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l53 = $l54;
do {
$l52 = $l41;
$t201 = ((__add64($l27, $l52)) !== -1);
if ($t201) { break 1; }
$l15 = (__ltu64(1, $l66)) ? $l66 : 1;
$l54 = $l50;
$l52 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t202 = ($l52 !== $l15);
if ($t202) { break 1; }
$l28 = ($l48 + 1) & 0xFFFFFFFF;
$l26 = ($l46 + 8) & 0xFFFFFFFF;
$t203 = __loadI32($l3);
$l32 = $t203;
$l42 = ($l32 + 28) & 0xFFFFFFFF;
$l31 = ($l32 + 4294967292) & 0xFFFFFFFF;
$l33 = ($l32 + 60) & 0xFFFFFFFF;
$t204 = __loadI64($l3 + 8);
$l15 = $t204;
$l9 = 0;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t205 = ($l9 === $l66);
if ($t205) { break 1; }
$l53 = ($l50 + (((($l9 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t206 = __loadI64($l53);
$l13 = $t206;
$t207 = __loadI64($l53 + 8);
$l27 = $t207;
$l51 = (__ltu64($l27, $l13)) ? $l13 : $l27;
$l9 = __add64($l9, 1);
$t208 = __loadF64($l53 + 24);
$l60 = $t208;
$l58 = 0.0;
$l11 = 0;
$l41 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l29 = (__ltu64($l15, $l41)) ? $l41 : $l15;
$l53 = ($l41 & 0xFFFFFFFF);
$l54 = ($l53 + 4294967295) & 0xFFFFFFFF;
$l53 = ($l42 + (($l53 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l52 = $l41;
$t209 = ($l51 === $l52);
if ($t209) { break 6; }
$t210 = ($l29 === $l52);
if ($t210) { break 5; }
$l54 = ($l54 + 1) & 0xFFFFFFFF;
$l41 = __add64($l52, 1);
$t211 = __loadI328U($l53);
$l55 = $t211;
$l53 = ($l53 + 32) & 0xFFFFFFFF;
$t212 = $l55;
if ($t212) { continue 1; }
break;
}
$t213 = !__ltu64($l52, $l43);
if ($t213) { break 3; }
$l11 = __add64($l11, 1);
$t214 = __loadF64((($l46 + (($l54 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l58 = $l58 + $t214;
continue 1;
}
} while (false);
do {
$t215 = ($l67 === 0);
if ($t215) { break 1; }
F70::run($l50);
} while (false);
F70::run($l63 & 4294967295);
F70::run($l62 & 4294967295);
$l31 = ($l32 + 28) & 0xFFFFFFFF;
$l24 = ($l37 + 8) & 0xFFFFFFFF;
$l25 = ($l1 + 2808) & 0xFFFFFFFF;
$l58 = 0.0;
$l52 = 0;
$l63 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l41 = (__ltu64($l15, $l52)) ? $l52 : $l15;
$l28 = ($l52 & 0xFFFFFFFF);
$l50 = __mul32($l28, 104);
$l54 = ($l47 + (__mul32($l28, 24))) & 0xFFFFFFFF;
$l55 = ($l32 + (($l28 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l33 = ($l46 + (($l28 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t216 = ($l43 === $l52);
if ($t216) { break 1; }
$t217 = __loadI64($l54 + 16);
__storeI64($l40 + 1080, $t217);
$t218 = __loadI64($l54 + 8);
__storeI64($l40 + 1072, $t218);
$t219 = __loadI64($l54);
__storeI64($l40 + 1064, $t219);
do {
$t220 = ($l64 !== 0);
if ($t220) { break 1; }
F1957::run(($l40 + 1064) & 0xFFFFFFFF);
} while (false);
$t221 = ($l41 !== $l52);
if ($t221) { break 2; }
F41::run(189483759, 1079);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F70::run($l61 & 4294967295);
$t222 = __loadI32($l3);
$t223 = __loadI64($l3 + 8);
$t224 = __loadI64($l3 + 16);
F1571::run($t222, $t223, $t224);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$t225 = __loadI64(0 + 437080);
$l52 = $t225;
$l41 = $l52 & 4294967295;
__storeI64(0 + 437080, ((($l41 === 4294967295)) ? 4294967295 : (__add64($l41, 1))) | ($l52 & -4294967296));
F1958::run($l47, (($l64 === 0)) ? $l43 : (($l47) ? 0 : $l43), $l64);
__storeI6432(0 + 437080, $l52);
$t226 = (((int)(($l63 === 0))) === 0);
if ($t226) { break 3; }
$l60 = 0.0;
break 4;
} while (false);
$l42 = 0;
do {
$t227 = __loadI32((($l55 + 24) & 0xFFFFFFFF));
$l53 = $t227;
$t228 = ($l53 === 4294967295);
if ($t228) { break 1; }
$t229 = __loadI64($l1 + 1344);
$t230 = !__ltu64($l53, $t229);
if ($t230) { break 1; }
$t231 = __loadI32($l1 + 1336);
$t232 = __loadI32((($t231 + (($l53 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l42 = $t232;
} while (false);
$l13 = __add64($l52, 1);
$t233 = __loadI64($l40 + 1080);
$l27 = $t233;
$t234 = __loadI64($l40 + 1072);
$l51 = $t234;
$t235 = __loadI32($l40 + 1064);
$l26 = $t235;
do {
$t236 = __loadI328U((($l55 + 28) & 0xFFFFFFFF));
$t237 = ($t236 !== 1);
if ($t237) { break 1; }
F142::run($l26, $l51, $l27);
do {
$t238 = __ltu64($l52, $l65);
if ($t238) { break 1; }
F68::run(($l40 + 296) & 0xFFFFFFFF, $l49, $l52, $l65, 104, 378967519);
$t239 = __loadI32($l40 + 296);
$l49 = $t239;
$t240 = __loadI64($l40 + 304);
$l65 = $t240;
} while (false);
$l53 = ($l49 + $l50) & 0xFFFFFFFF;
__storeF64($l53, $l57);
__storeI64((($l53 + 24) & 0xFFFFFFFF), 0);
__storeF64((($l53 + 16) & 0xFFFFFFFF), $l34);
__storeF64((($l53 + 8) & 0xFFFFFFFF), $l58);
__storeI64((($l53 + 32) & 0xFFFFFFFF), 0);
__storeI64((($l53 + 40) & 0xFFFFFFFF), 0);
__storeI64((($l53 + 48) & 0xFFFFFFFF), 0);
__storeI64((($l53 + 96) & 0xFFFFFFFF), 2814749767106560);
__storeI64((($l53 + 88) & 0xFFFFFFFF), -4294967296);
__storeI32((($l53 + 84) & 0xFFFFFFFF), $l42);
__storeI32((($l53 + 80) & 0xFFFFFFFF), 0);
__storeI64((($l53 + 72) & 0xFFFFFFFF), -4167731427214848790);
__storeI64((($l53 + 64) & 0xFFFFFFFF), 0);
__storeI64((($l53 + 56) & 0xFFFFFFFF), -4167731427214848790);
$l54 = ($l54 + 24) & 0xFFFFFFFF;
$l55 = ($l55 + 32) & 0xFFFFFFFF;
$l33 = ($l33 + 8) & 0xFFFFFFFF;
$l50 = ($l50 + 104) & 0xFFFFFFFF;
$l28 = ($l28 + 1) & 0xFFFFFFFF;
$l52 = $l13;
continue 2;
} while (false);
break;
}
$t241 = __loadI32($l40 + 1068);
$l30 = $t241;
$t242 = __loadF64($l33);
$l35 = $t242;
$l29 = 0;
$l59 = $l51;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = (__ltu64($l29, $l59)) ? $l59 : $l29;
$l53 = ($l29 & 0xFFFFFFFF);
$l54 = ($l53 + 4294967295) & 0xFFFFFFFF;
$l53 = ((($l26 + (__mul32($l53, 104))) & 0xFFFFFFFF) + 103) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l41 = $l29;
$t243 = ($l51 === $l41);
if ($t243) { break 2; }
$t244 = ($l11 === $l41);
if ($t244) { break 6; }
$l54 = ($l54 + 1) & 0xFFFFFFFF;
$l29 = __add64($l41, 1);
$t245 = __loadI328U($l53);
$l50 = $t245;
$l53 = ($l53 + 104) & 0xFFFFFFFF;
$t246 = $l50 & 4;
if ($t246) { continue 1; }
break;
}
$t247 = __loadI64($l55 + 8);
$t248 = !__ltu64($l41, $t247);
if ($t248) { break 6; }
$t249 = __loadI32($l55);
$l53 = ($t249 + (__mul32($l54, 28))) & 0xFFFFFFFF;
$t250 = __loadI64($l53 + 16);
__storeI64($l40 + 1048, $t250);
$t251 = __loadI64($l53);
__storeI64($l40 + 1032, $t251);
$t252 = __loadI64($l53 + 8);
__storeI64($l40 + 1040, $t252);
$t253 = __loadI32($l53 + 24);
__storeI32($l40 + 1056, $t253);
$t254 = __loadI6416U($l40 + 1054);
$l41 = __add64($l52, $t254);
$l66 = (__ltu64($l43, $l41)) ? $l43 : $l41;
$l62 = 0;
$l60 = 0.0;
$l41 = $l52;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = (__ltu64($l66, $l41)) ? $l41 : $l66;
$l9 = (__ltu64($l15, $l41)) ? $l41 : $l15;
$l53 = ($l41 & 0xFFFFFFFF);
$l50 = ($l53 + 4294967295) & 0xFFFFFFFF;
$l53 = ($l31 + (($l53 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t255 = ($l11 === $l41);
if ($t255) { break 2; }
$t256 = ($l9 === $l41);
if ($t256) { break 10; }
$l50 = ($l50 + 1) & 0xFFFFFFFF;
$l41 = __add64($l41, 1);
$t257 = __loadI328U($l53);
$l33 = $t257;
$l53 = ($l53 + 32) & 0xFFFFFFFF;
$t258 = $l33;
if ($t258) { continue 1; }
break;
}
$l62 = __add64($l62, 1);
$t259 = __loadF64((($l46 + (($l50 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l60 = $l60 + $t259;
continue 2;
} while (false);
break;
}
$l60 = (__ltu64(1, $l62)) ? ($l60 + ($l20 * (__u64tof((__add64($l62, -1)))))) : $l60;
do {
$t260 = ($l27 !== 0);
if ($t260) { break 1; }
__storeI64($l40 + 1400, 0);
__storeI64($l40 + 1416, 0);
__storeI64($l40 + 1408, $l59);
__storeI32($l40 + 1400, $l26);
F353::run(($l40 + 1400) & 0xFFFFFFFF, $l59, $l59, 378967519);
$l30 = 0;
$t261 = __loadI32($l40 + 1400);
$l26 = $t261;
$t262 = __loadI64($l40 + 1416);
$l27 = $t262;
$t263 = __loadI64($l40 + 1408);
$l59 = $t263;
} while (false);
F1959::run($l1, $l2, ($l26 + (__mul32($l54, 104))) & 0xFFFFFFFF, ($l40 + 1032) & 0xFFFFFFFF, $l7, $l4, $l5, $l22, $l60, $l58);
continue 2;
} while (false);
break;
}
__storeI64($l40 + 976, $l27);
__storeI64($l40 + 968, $l59);
__storeI32($l40 + 964, $l30);
__storeI32($l40 + 960, $l26);
__storeI64($l40 + 1024, 2814749767106560);
__storeI64($l40 + 1016, -4294967296);
__storeI32($l40 + 1012, $l42);
__storeI32($l40 + 1008, 0);
__storeI64($l40 + 1000, -4167731427214848790);
__storeI64($l40 + 992, 0);
__storeI64($l40 + 984, -4167731427214848790);
__storeF64($l40 + 952, $l35);
__storeF64($l40 + 944, $l34);
__storeF64($l40 + 936, $l58);
__storeF64($l40 + 928, $l57);
$t264 = __loadI328U($l37);
$t265 = $t264;
if ($t265) { break 6; }
break 7;
} while (false);
$l60 = 0.0;
$l58 = $l58 - $l20;
$t266 = ($l58 < (0.0));
if ($t266) { break 1; }
$t267 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l58))[1]) & 9223372036854775807));
if ($t267) { break 1; }
$l60 = (($l58 > (0.0))) ? $l58 : (0.0);
} while (false);
__storeI328($l40 + 927, 0);
__storeI64($l40 + 912, -4294967296);
__storeI32($l40 + 904, 0);
__storeI64($l40 + 880, -4167731427214848790);
__storeI3216($l40 + 924, 0);
__storeI32($l40 + 920, 0);
__storeF64($l40 + 848, $l60);
__storeF64($l40 + 840, $l34);
__storeI64($l40 + 832, 0);
__storeF64($l40 + 824, $l57);
__storeI64($l40 + 896, -4167731427214848790);
__storeI64($l40 + 888, 0);
__storeI64($l40 + 872, $l65);
__storeI64($l40 + 864, $l43);
__storeI32($l40 + 860, 0);
__storeI32($l40 + 856, $l49);
$t268 = __loadI328U($l3 + 36);
__storeI328($l40 + 926, $t268);
$t269 = __loadI32($l3 + 32);
$l53 = $t269;
__storeI32($l40 + 908, $l53);
$t270 = __loadI328U($l3 + 24);
$t271 = __loadI328U($l3 + 37);
F1940::run($l1, $l2, ($l40 + 824) & 0xFFFFFFFF, $t270, $l53, $t271, $l16, $l17, $l20);
do {
$t272 = __loadI648U($l3 + 24);
$t273 = ($t272 !== 1);
if ($t273) { break 1; }
F960::run($l1, $l2, ($l40 + 824) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l40 + 824) & 0xFFFFFFFF, 104);
break 40;
} while (false);
F41::run(189483759, 1135);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 1144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 1166);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t274 = F254::run(($l40 + 928) & 0xFFFFFFFF, $l25);
$l41 = $t274;
do {
$l51 = __add64($l38, $l52);
$t275 = !__ltu64($l51, $l38);
if ($t275) { break 1; }
F38::run(189483759, 1243);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1960::run($l44, $l24, $l51, $l4, $l5, $l6, $l7, $l22);
__storeI328($l40 + 424, 1);
$t276 = __loadI64($l1 + 2816);
$l51 = $t276;
$t277 = !__ltu64($l41, $l51);
if ($t277) { break 2; }
$t278 = __loadI32($l1 + 2808);
$l53 = $t278;
do {
$t279 = __loadI64($l1 + 2824);
$t280 = ($t279 !== 0);
if ($t280) { break 1; }
__storeI64($l40 + 1376, 0);
__storeI64($l40 + 1392, 0);
__storeI64($l40 + 1384, $l51);
__storeI32($l40 + 1376, $l53);
F255::run(($l40 + 1376) & 0xFFFFFFFF, $l51, $l51, 378967519);
$t281 = __loadI32($l40 + 1376);
$l53 = $t281;
__storeI32($l25, $l53);
$t282 = __loadI64($l40 + 1384);
__storeI64($l25 + 8, $t282);
$t283 = __loadI64($l40 + 1392);
__storeI64($l25 + 16, $t283);
} while (false);
do {
$l53 = ($l53 + (__mul32((($l41 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
$t284 = __loadI328U($l53);
$t285 = ($t284 !== 1);
if ($t285) { break 1; }
F856::run($l53);
} while (false);
__copy($__bloodpdfEngineM, $l53, ($l40 + 424) & 0xFFFFFFFF, 112);
} while (false);
do {
$t286 = __loadI32($l55 + 24);
$l53 = $t286;
$t287 = ($l53 === 4294967295);
if ($t287) { break 1; }
F959::run($l1, ($l40 + 928) & 0xFFFFFFFF, $l53, $l36);
F960::run($l1, $l2, ($l40 + 928) & 0xFFFFFFFF);
} while (false);
do {
$t288 = __ltu64($l52, $l65);
if ($t288) { break 1; }
F68::run(($l40 + 312) & 0xFFFFFFFF, $l49, $l52, $l65, 104, 378967519);
$t289 = __loadI32($l40 + 312);
$l49 = $t289;
$t290 = __loadI64($l40 + 320);
$l65 = $t290;
} while (false);
__copy($__bloodpdfEngineM, ($l49 + (__mul32($l28, 104))) & 0xFFFFFFFF, ($l40 + 928) & 0xFFFFFFFF, 104);
$l63 = __add64($l63, 1);
$l58 = $l20 + ($l58 + $l35);
$l52 = $l13;
continue 2;
} while (false);
break;
}
F41::run(189483759, 1234);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 802);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 792);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l58 = (__ltu64(1, $l11)) ? ($l58 + ($l20 * (__u64tof((__add64($l11, -1)))))) : $l58;
$t291 = ($l60 <= ($l58 + (0.001)));
if ($t291) { continue 1; }
$t292 = !__ltu64($l13, $l27);
if ($t292) { continue 1; }
$l60 = $l60 - $l58;
$l59 = 0;
$l41 = __add64($l13, 1);
$l29 = $l41;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = (__ltu64($l15, $l29)) ? $l29 : $l15;
$l53 = ($l29 & 0xFFFFFFFF);
$l54 = ($l53 + 4294967295) & 0xFFFFFFFF;
$l53 = ($l42 + (($l53 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l52 = $l29;
$t293 = ($l27 === $l52);
if ($t293) { break 2; }
$t294 = ($l11 === $l52);
if ($t294) { break 4; }
$l54 = ($l54 + 1) & 0xFFFFFFFF;
$l29 = __add64($l52, 1);
$t295 = __loadI328U($l53);
$l55 = $t295;
$l53 = ($l53 + 32) & 0xFFFFFFFF;
$t296 = $l55;
if ($t296) { continue 1; }
break;
}
$t297 = !__ltu64($l52, $l43);
if ($t297) { break 5; }
$t298 = __loadI648U((($l48 + $l54) & 0xFFFFFFFF));
$l59 = __add64($l59, $t298);
continue 2;
} while (false);
break;
}
do {
do {
$t299 = ($l59 !== 0);
if ($t299) { break 1; }
$l35 = 0.0;
$l19 = 0.0;
$l52 = $l13;
break 2;
} while (false);
$l55 = ($l13 & 0xFFFFFFFF);
$l54 = ($l28 + $l55) & 0xFFFFFFFF;
$l58 = __fdiv($l60, (__u64tof($l59)));
$l53 = ($l33 + (($l55 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l55 = ($l26 + (($l55 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t300 = ($l27 === $l41);
if ($t300) { continue 4; }
$t301 = !__ltu64($l41, $l15);
if ($t301) { break 6; }
do {
$t302 = __loadI328U($l53);
$t303 = $t302;
if ($t303) { break 1; }
$t304 = !__ltu64($l41, $l43);
if ($t304) { break 8; }
$t305 = __loadI328U($l54);
$t306 = ($t305 !== 1);
if ($t306) { break 1; }
$t307 = __loadF64($l55);
__storeF64($l55, $l58 + $t307);
} while (false);
$l41 = __add64($l41, 1);
$l53 = ($l53 + 32) & 0xFFFFFFFF;
$l54 = ($l54 + 1) & 0xFFFFFFFF;
$l55 = ($l55 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l29 = (__ltu64($l15, $l52)) ? $l52 : $l15;
$l55 = ($l52 & 0xFFFFFFFF);
$l53 = ($l42 + (($l55 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l54 = ($l46 + (($l55 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t308 = ($l51 === $l52);
if ($t308) { break 2; }
$t309 = ($l29 === $l52);
if ($t309) { break 9; }
$l41 = __add64($l52, 1);
do {
do {
$t310 = __loadI328U($l53);
$t311 = $t310;
if ($t311) { break 1; }
$t312 = !__ltu64($l52, $l43);
if ($t312) { break 12; }
$t313 = __loadF64($l54);
$l58 = $t313;
$t314 = ($l58 > (0.001));
if ($t314) { break 2; }
} while (false);
$l53 = ($l53 + 32) & 0xFFFFFFFF;
$l54 = ($l54 + 8) & 0xFFFFFFFF;
$l55 = ($l55 + 1) & 0xFFFFFFFF;
$l52 = $l41;
continue 2;
} while (false);
break;
}
$t315 = __loadI328U((($l56 + $l55) & 0xFFFFFFFF));
$l35 = ($t315) ? $l35 : ($l35 + $l58);
$l19 = $l19 + $l58;
$l52 = $l41;
continue 2;
} while (false);
break;
}
do {
$t316 = (((int)(($l35 > (0.001)))) === 0);
if ($t316) { break 1; }
$l52 = (__ltu64($l15, $l13)) ? $l13 : $l15;
$l55 = ($l13 & 0xFFFFFFFF);
$l54 = ($l56 + $l55) & 0xFFFFFFFF;
$l53 = ($l42 + (($l55 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l55 = ($l46 + (($l55 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t317 = ($l51 === $l13);
if ($t317) { continue 4; }
$t318 = ($l52 === $l13);
if ($t318) { break 10; }
do {
$t319 = __loadI328U($l53);
$t320 = $t319;
if ($t320) { break 1; }
$t321 = !__ltu64($l13, $l43);
if ($t321) { break 12; }
$t322 = __loadI328U($l54);
$t323 = $t322;
if ($t323) { break 1; }
$t324 = __loadF64($l55);
$l58 = $t324;
$t325 = (((int)(($l58 > (0.001)))) === 0);
if ($t325) { break 1; }
__storeF64($l55, $l58 + ($l60 * (__fdiv($l58, $l35))));
} while (false);
$l13 = __add64($l13, 1);
$l53 = ($l53 + 32) & 0xFFFFFFFF;
$l54 = ($l54 + 1) & 0xFFFFFFFF;
$l55 = ($l55 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t326 = (((int)(($l19 <= (0.001)))) === 0);
if ($t326) { break 1; }
$l53 = ($l31 + (((($l27 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l27 = __add64($l27, -1);
$t327 = __ltu64($l13, $l27);
if ($t327) { break 1; }
$l27 = $l13;
break 3;
} while (false);
$t328 = !__ltu64($l27, $l15);
if ($t328) { break 13; }
$t329 = __loadI328U($l53);
$l54 = $t329;
$l53 = ($l53 + 4294967264) & 0xFFFFFFFF;
$t330 = $l54;
if ($t330) { continue 1; }
break;
}
} while (false);
$t331 = !__ltu64($l27, $l15);
if ($t331) { break 12; }
$l53 = ($l27 & 0xFFFFFFFF);
$t332 = __loadI328U((($l32 + (($l53 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28);
$t333 = $t332;
if ($t333) { continue 3; }
$t334 = !__ltu64($l27, $l43);
if ($t334) { break 13; }
$l53 = ($l46 + (($l53 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t335 = __loadF64($l53);
__storeF64($l53, $l60 + $t335);
continue 3;
} while (false);
$l52 = (__ltu64($l15, $l13)) ? $l13 : $l15;
$l54 = ($l13 & 0xFFFFFFFF);
$l53 = ($l42 + (($l54 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l54 = ($l46 + (($l54 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t336 = ($l51 === $l13);
if ($t336) { continue 3; }
$t337 = ($l52 === $l13);
if ($t337) { break 14; }
do {
$t338 = __loadI328U($l53);
$t339 = $t338;
if ($t339) { break 1; }
$t340 = !__ltu64($l13, $l43);
if ($t340) { break 16; }
$t341 = __loadF64($l54);
$l58 = $t341;
$t342 = (((int)(($l58 > (0.001)))) === 0);
if ($t342) { break 1; }
__storeF64($l54, $l58 + ($l60 * (__fdiv($l58, $l19))));
} while (false);
$l13 = __add64($l13, 1);
$l53 = ($l53 + 32) & 0xFFFFFFFF;
$l54 = ($l54 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
F41::run(189483759, 853);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 858);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 885);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 890);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 915);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 924);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 961);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 967);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 1006);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 1022);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 1032);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 1043);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 1049);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l27 = __add64($l52, 1);
$l53 = ($l50 + (((($l52 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t343 = __loadF64($l53 + 24);
$l58 = $t343;
$t344 = __loadI64($l53 + 16);
$l29 = $t344;
$t345 = __loadI64($l53 + 8);
$l41 = $t345;
$t346 = __loadI64($l53);
$l13 = $t346;
$l53 = $l54;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t347 = (((int)(($l52 === 0))) === 0);
if ($t347) { break 1; }
$l52 = 0;
break 3;
} while (false);
do {
$t348 = __loadI64((($l53 + 8) & 0xFFFFFFFF));
$l51 = $t348;
$t349 = __ltu64($l41, $l51);
if ($t349) { break 1; }
$t350 = ($l51 !== $l41);
if ($t350) { break 3; }
$t351 = __loadI64((($l53 + 16) & 0xFFFFFFFF));
$t352 = !__ltu64($l29, $t351);
if ($t352) { break 3; }
} while (false);
$t353 = __loadI64($l53);
__storeI64((($l53 + 32) & 0xFFFFFFFF), $t353);
$t354 = __loadI64($l53 + 8);
__storeI64((($l53 + 40) & 0xFFFFFFFF), $t354);
$t355 = __loadI64($l53 + 16);
__storeI64((($l53 + 48) & 0xFFFFFFFF), $t355);
$t356 = __loadI64($l53 + 24);
__storeI64((($l53 + 56) & 0xFFFFFFFF), $t356);
$l52 = __add64($l52, -1);
$l53 = ($l53 + 4294967264) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l53 = ($l50 + (((($l52 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l53 + 24, $l58);
__storeI64($l53 + 16, $l29);
__storeI64($l53 + 8, $l41);
__storeI64($l53, $l13);
$l54 = ($l54 + 32) & 0xFFFFFFFF;
$l52 = $l27;
continue 1;
}
} while (false);
$t357 = ((__add64($l51, $l52)) === -1);
if ($t357) { break 2; }
$l54 = ($l53 + 32) & 0xFFFFFFFF;
$l55 = ($l55 + 1) & 0xFFFFFFFF;
$l41 = __add64($l52, 1);
$t358 = __loadI328U($l53);
$t359 = $t358;
if ($t359) { continue 1; }
break;
}
$l15 = __add64($l52, 2);
$l51 = __sub64($l43, $l41);
$l42 = ($l47 + (__mul32($l55, 24))) & 0xFFFFFFFF;
$l55 = ($l53 + 4294967268) & 0xFFFFFFFF;
$t360 = __loadI64($l55 + 8);
$l13 = $t360;
$l52 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l54 = ($l52 & 0xFFFFFFFF);
$l53 = ((__mul32($l54, 28)) + 22) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t361 = ($l13 === $l52);
if ($t361) { break 5; }
do {
do {
$t362 = __loadI32($l55);
$t363 = __loadI6416U((($t362 + $l53) & 0xFFFFFFFF));
$l29 = $t363;
$l29 = (__ltu64($l51, $l29)) ? $l51 : $l29;
$t364 = __ltu64($l29, 2);
if ($t364) { break 1; }
$t365 = __loadI64($l42 + 8);
$t366 = __ltu64($l52, $t365);
if ($t366) { break 2; }
} while (false);
$l52 = __add64($l52, 1);
$l53 = ($l53 + 28) & 0xFFFFFFFF;
$l54 = ($l54 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t367 = __loadI32($l42);
$t368 = __loadF64((($t367 + (__mul32($l54, 104))) & 0xFFFFFFFF) + 24);
$l58 = $t368;
do {
$t369 = __ltu64($l66, $l67);
if ($t369) { break 1; }
$t370 = ($l66 === -1);
if ($t370) { break 4; }
F180::run(($l40 + 328) & 0xFFFFFFFF, $l50, $l66, $l67, 32, 378967519);
$t371 = __loadI32($l40 + 328);
$l50 = $t371;
$t372 = __loadI64($l40 + 336);
$l67 = $t372;
} while (false);
$l52 = __add64($l52, 1);
$l53 = ($l50 + (((($l66 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l53 + 24, $l58);
__storeI64($l53 + 16, $l29);
__storeI64($l53 + 8, __add64($l29, $l41));
__storeI64($l53, $l41);
$l66 = __add64($l66, 1);
continue 1;
}
} while (false);
F41::run(189483759, 650);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(189483759, 689);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t373 = __loadI32($l3);
$l42 = $t373;
$t374 = __loadI64($l3 + 8);
$l52 = $t374;
continue 1;
}
} while (false);
F41::run(189483759, 616);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 560);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(189483759, 544);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(189483759, 387);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189483759, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(189483759, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l40 + 1424) & 0xFFFFFFFF;
}
}
