<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1423 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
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
$l14 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
$l15 = 0;
$l16 = 0;
do {
$t0 = (($l10 & 255) > 8);
if ($t0) { break 1; }
$t1 = __loadI64($l13 + 8);
$l17 = $t1;
$t2 = !__ltu64($l8, $l17);
if ($t2) { break 1; }
$t3 = __loadI32($l12);
$l18 = $t3;
$t4 = ($l18 === 0);
if ($t4) { break 1; }
do {
$l9 = $l9 & 255;
$t5 = ($l9 === 0);
if ($t5) { break 1; }
$l15 = 0;
$l16 = 0;
$t6 = __loadI32($l13);
$t7 = __loadI328U((($t6 + (__mul32((($l8 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF) + 18);
$t8 = ($t7 !== $l9);
if ($t8) { break 2; }
} while (false);
$l15 = 0;
$l16 = 0;
$t9 = __loadI64($l1 + 504);
$t10 = !__ltu64(($l7 & 65535), $t9);
if ($t10) { break 1; }
$l15 = 0;
$l16 = 0;
$t11 = __loadI32($l1 + 496);
$t12 = __loadI32((($t11 + ((($l7 & 65535) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t12;
$l9 = $l7 >> (16 & 31);
$l19 = $l7 & 65535;
$t13 = ($l9 >= $l19);
if ($t13) { break 1; }
do {
do {
do {
do {
do {
do {
do {
$l20 = $l9;
$l21 = __mul64($l20, 5);
$t14 = __loadI64($l1 + 480);
$l22 = $t14;
$t15 = !__ltu64($l21, $l22);
if ($t15) { break 1; }
do {
$l23 = __add64($l21, 4);
$t16 = !__ltu64($l23, $l22);
if ($t16) { break 1; }
$l15 = 0;
$l16 = 0;
$t17 = __loadI32($l1 + 472);
$l7 = $t17;
$t18 = __loadI32((($l7 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l24 = $t18;
$t19 = __loadI32((($l7 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = $t19;
$t20 = __loadI32($l13);
$l26 = $t20;
$l27 = ($l8 & 0xFFFFFFFF);
$l9 = ($l26 + (__mul32($l27, 20))) & 0xFFFFFFFF;
$l28 = ($l9 + 12) & 0xFFFFFFFF;
$t21 = __loadI3216U($l28);
$t22 = __loadI328U((($l9 + 14) & 0xFFFFFFFF));
$t23 = F1668::run($l1, $l2, $l3, $l5, $l6, $l24, $l25, $t21, $t22);
$t24 = $t23 & 1;
if ($t24) { break 9; }
$l29 = $l19;
$l16 = __add64($l8, 1);
$t25 = __loadI3216U($l28);
$l30 = $t25;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l20 === $l29);
if ($t26) { break 9; }
$t27 = ($l18 === 0);
if ($t27) { break 8; }
do {
do {
do {
do {
do {
do {
$l21 = __mul64($l20, 5);
$l23 = __add64($l21, 1);
$t28 = !__ltu64($l23, $l22);
if ($t28) { break 1; }
$l20 = __add64($l20, 1);
$t29 = __loadI32((($l7 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t29;
$l19 = $l9 >> (16 & 31);
$l28 = $l30 & 65535;
$t30 = ($l28 > ($l9 & 65535));
if ($t30) { continue 7; }
$t31 = ($l28 < $l19);
if ($t31) { continue 7; }
$l18 = ($l18 + 4294967295) & 0xFFFFFFFF;
__storeI32($l12, $l18);
do {
$l23 = __add64($l21, 2);
$t32 = !__ltu64($l23, $l22);
if ($t32) { break 1; }
do {
$l31 = __add64($l21, 3);
$t33 = !__ltu64($l31, $l22);
if ($t33) { break 1; }
$t34 = __loadI32((($l7 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t34;
$l19 = $l9 >> (16 & 31);
$t35 = __loadI6432U((($l7 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = $t35;
$t36 = __loadI6432U((($l7 + (((($l31 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l21 = $t36;
do {
do {
do {
$l9 = $l9 >> (24 & 31);
$t37 = ($l9 + 4294967295) & 0xFFFFFFFF;
if ($t37 === 0) { break 1; } elseif ($t37 === 1) { break 3; } else { break 2; }
} while (false);
$t38 = F739::run($l2, $l3, $l21, $l4, $l30);
$l21 = $t38;
$t39 = (($l21 & 255) !== 1);
if ($t39) { continue 11; }
$l21 = __shru64($l21, 32);
$t40 = (($l19 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t40 === 0) { break 14; } elseif ($t40 === 1) { break 10; } else { continue 11; }
} while (false);
do {
$t41 = ($l9 !== 4);
if ($t41) { break 1; }
$t42 = (($l19 & 255) === 1);
if ($t42) { break 9; }
} while (false);
$t43 = ((($l9 + 4294967291) & 0xFFFFFFFF) >= 2);
if ($t43) { continue 10; }
$l28 = $l19 & 255;
$t44 = ($l28 !== 3);
if ($t44) { break 5; }
$l21 = __add64($l23, 2);
$l31 = 0;
$l9 = (int)(($l9 === 6));
$t45 = $l9;
if ($t45) { break 6; }
$l32 = 0;
break 7;
} while (false);
$t46 = (($l19 & 255) !== 1);
if ($t46) { continue 9; }
$t47 = F739::run($l2, $l3, $l21, $l4, $l30);
$l21 = $t47;
$t48 = (($l21 & 255) !== 1);
if ($t48) { continue 9; }
$l21 = __shru64($l21, 32);
$t49 = F724::run($l2, $l3, __add64($l23, 4));
$t50 = !__ltu64($l21, ($t49 & 65535));
if ($t50) { continue 9; }
$l21 = __add64($l23, ($l21 << (1 & 63)));
$t51 = __ltu64($l4, (__add64($l21, 8)));
if ($t51) { continue 9; }
$t52 = F724::run($l2, $l3, __add64($l21, 6));
$l21 = __add64(($t52 & 65535), $l23);
$l23 = __add64($l21, 2);
$t53 = __ltu64($l4, $l23);
if ($t53) { continue 9; }
$t54 = F724::run($l2, $l3, $l21);
$l9 = $t54;
$l21 = $l9 & 65535;
$t55 = (((($l9 + 4294967263) & 0xFFFFFFFF) & 65535) < 65504);
if ($t55) { continue 9; }
$l31 = __add64((__add64($l21, $l17)), -1);
$t56 = __ltu64($l11, $l31);
if ($t56) { continue 9; }
$t57 = __ltu64($l4, (__add64(($l21 << (1 & 63)), $l23)));
if ($t57) { continue 9; }
do {
$t58 = !__ltu64($l8, $l17);
if ($t58) { break 1; }
$l12 = ($l26 + (__mul32($l27, 20))) & 0xFFFFFFFF;
$t59 = __loadI328U($l12 + 18);
$l30 = $t59;
$t60 = __loadI328U($l12 + 15);
$l24 = $t60;
$t61 = __loadI328U($l12 + 14);
$l25 = $t61;
$t62 = __loadI32($l12);
$l28 = $t62;
$l12 = 0;
$l16 = 0;
$l20 = 0;
$l10 = 0;
do {
$t63 = ($l31 === 0);
if ($t63) { break 1; }
F138::run(($l14 + 88) & 0xFFFFFFFF, 0, 0, 0, 20, $l31, 0, 2767634143);
$t64 = __loadI32($l14 + 88);
$l10 = $t64;
$t65 = __loadI64($l14 + 104);
$l20 = $t65;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t66 = ($l8 !== $l16);
if ($t66) { break 1; }
$l33 = (($l28 === 3635)) ? 57344 : 0;
$l18 = __mul32($l27, 20);
$l16 = 0;
$l15 = $l8;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t67 = ($l16 !== $l21);
if ($t67) { break 1; }
$l15 = __add64($l8, 1);
$l12 = ((((__mul32($l27, 20)) + $l26) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = __add64($l16, $l15);
$l3 = __add64($l22, -1);
$t68 = !__ltu64($l15, $l17);
if ($t68) { break 4; }
$t69 = __loadI32($l12 + 16);
__storeI32($l14 + 128, $t69);
$t70 = __loadI64($l12 + 8);
__storeI64($l14 + 120, $t70);
$t71 = __loadI64($l12);
__storeI64($l14 + 112, $t71);
do {
$t72 = __ltu64($l3, $l20);
if ($t72) { break 1; }
$t73 = ($l22 === 0);
if ($t73) { break 7; }
F68::run(($l14 + 40) & 0xFFFFFFFF, $l10, $l3, $l20, 20, 2767634143);
$t74 = __loadI32($l14 + 40);
$l10 = $t74;
$t75 = __loadI64($l14 + 48);
$l20 = $t75;
} while (false);
$l1 = ($l10 + $l18) & 0xFFFFFFFF;
$t76 = __loadI32($l14 + 128);
__storeI32($l1 + 16, $t76);
$t77 = __loadI64($l14 + 120);
__storeI64($l1 + 8, $t77);
$t78 = __loadI64($l14 + 112);
__storeI64($l1, $t78);
$l18 = ($l18 + 20) & 0xFFFFFFFF;
$l15 = __add64($l15, 1);
$l12 = ($l12 + 20) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t79 = F724::run($l2, $l3, __add64(($l16 << (1 & 63)), $l23));
$l7 = $t79;
$l9 = $l25;
do {
$t80 = ($l5 === 0);
if ($t80) { break 1; }
$t81 = F1505::run($l1, $l2, $l3, $l5, $l6, $l7);
$l9 = (int)((($t81 & 65535) === 3));
} while (false);
do {
$t82 = __ltu64($l15, $l20);
if ($t82) { break 1; }
$t83 = ($l15 === -1);
if ($t83) { break 4; }
F68::run(($l14 + 56) & 0xFFFFFFFF, $l10, $l15, $l20, 20, 2767634143);
$t84 = __loadI32($l14 + 56);
$l10 = $t84;
$t85 = __loadI64($l14 + 64);
$l20 = $t85;
} while (false);
$l12 = ($l10 + (__mul32((($l15 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
__storeI328($l12 + 18, $l30);
__storeI3216($l12 + 16, 0);
$l19 = (int)(($l16 === 0));
__storeI328($l12 + 15, $l19 & $l24);
__storeI328($l12 + 14, $l9 & 1);
__storeI3216($l12 + 12, $l7);
__storeI64($l12 + 4, 0);
__storeI32($l12, ($l19) ? $l28 : $l33);
$l18 = ($l18 + 20) & 0xFFFFFFFF;
$l15 = __add64($l15, 1);
$l16 = __add64($l16, 1);
continue 1;
}
} while (false);
do {
$t86 = __loadI64($l13 + 16);
$t87 = ($t86 === 0);
if ($t87) { break 1; }
F70::run($l26);
} while (false);
__storeI64($l13 + 16, $l20);
__storeI64($l13 + 8, $l3);
__storeI32($l13 + 4, 0);
__storeI32($l13, $l10);
$l16 = __add64($l8, $l21);
break 19;
} while (false);
F44::run(1383817071, 452);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1383817071, 476);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = ($l26 + $l12) & 0xFFFFFFFF;
$t88 = __loadI32($l18 + 16);
__storeI32($l14 + 152, $t88);
$t89 = __loadI64($l18 + 8);
__storeI64($l14 + 144, $t89);
$t90 = __loadI64($l18);
__storeI64($l14 + 136, $t90);
do {
$t91 = __ltu64($l16, $l20);
if ($t91) { break 1; }
F68::run(($l14 + 72) & 0xFFFFFFFF, $l10, $l16, $l20, 20, 2767634143);
$t92 = __loadI32($l14 + 72);
$l10 = $t92;
$t93 = __loadI64($l14 + 80);
$l20 = $t93;
} while (false);
$l18 = ($l10 + $l12) & 0xFFFFFFFF;
$t94 = __loadI32($l14 + 152);
__storeI32($l18 + 16, $t94);
$t95 = __loadI64($l14 + 144);
__storeI64($l18 + 8, $t95);
$t96 = __loadI64($l14 + 136);
__storeI64($l18, $t96);
$l16 = __add64($l16, 1);
$l12 = ($l12 + 20) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(1383817071, 390);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1383817071, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1383817071, 171);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1383817071, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t97 = (((($l19 + 4294967295) & 0xFFFFFFFF) & 255) >= 2);
if ($t97) { continue 5; }
$t98 = F739::run($l2, $l3, $l21, $l4, $l30);
$l21 = $t98;
$t99 = (($l21 & 255) !== 1);
if ($t99) { continue 5; }
do {
do {
$t100 = ($l28 === 1);
if ($t100) { break 1; }
do {
$t101 = ($l9 === 6);
if ($t101) { break 1; }
$l31 = __add64($l23, 8);
$t102 = __ltu64($l4, $l31);
if ($t102) { continue 8; }
$t103 = F724::run($l2, $l3, __add64($l23, 4));
$l33 = $t103;
$t104 = F724::run($l2, $l3, __add64($l23, 6));
$l28 = $t104;
$l34 = __add64(($l33 & 65535), $l23);
$t105 = F1667::run($l2, $l3, $l34, $l4, $l30);
$l21 = $t105 & 65535;
$l35 = 0;
$l36 = 0;
break 3;
} while (false);
$l31 = __add64($l23, 12);
$t106 = __ltu64($l4, $l31);
if ($t106) { continue 7; }
$t107 = F724::run($l2, $l3, __add64($l23, 6));
$l33 = $t107;
$t108 = F724::run($l2, $l3, __add64($l23, 4));
$l35 = __add64(($t108 & 65535), $l23);
$t109 = F724::run($l2, $l3, __add64($l23, 8));
$l36 = __add64(($t109 & 65535), $l23);
$t110 = F724::run($l2, $l3, __add64($l23, 10));
$l28 = $t110;
$l34 = __add64(($l33 & 65535), $l23);
$t111 = F1667::run($l2, $l3, $l34, $l4, $l30);
$l21 = $t111 & 65535;
break 2;
} while (false);
$l21 = __shru64($l21, 32);
$l31 = __add64($l23, 6);
$l35 = 0;
$t112 = F724::run($l2, $l3, __add64($l23, 4));
$l28 = $t112;
$l34 = 0;
$l36 = 0;
} while (false);
$t113 = !__ltu64($l21, ($l28 & 65535));
if ($t113) { continue 5; }
$l21 = __add64($l31, ($l21 << (1 & 63)));
$t114 = __ltu64($l4, (__add64($l21, 2)));
if ($t114) { continue 5; }
$t115 = F724::run($l2, $l3, $l21);
$l28 = $t115;
$t116 = (($l28 & 65535) === 0);
if ($t116) { continue 5; }
$l37 = __add64(($l28 & 65535), $l23);
$l21 = __add64($l37, 2);
$t117 = __ltu64($l4, $l21);
if ($t117) { continue 5; }
$t118 = F724::run($l2, $l3, $l37);
$l38 = $t118 & 65535;
$t119 = __ltu64($l4, (__add64(($l38 << (1 & 63)), $l21)));
if ($t119) { continue 5; }
$l33 = (($l17 === 0)) ? 437376 : $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t120 = ($l38 === 0);
if ($t120) { continue 6; }
$t121 = ($l18 === 0);
if ($t121) { break 13; }
$l18 = ($l18 + 4294967295) & 0xFFFFFFFF;
__storeI32($l12, $l18);
$t122 = F724::run($l2, $l3, $l21);
$l31 = __add64($l37, ($t122 & 65535));
$l32 = 0;
do {
do {
do {
do {
$t123 = ($l9 === 6);
if ($t123) { break 1; }
$l39 = 0;
break 2;
} while (false);
$l32 = __add64($l31, 2);
$t124 = __ltu64($l4, $l32);
if ($t124) { break 2; }
$t125 = F724::run($l2, $l3, $l31);
$l39 = $t125 & 65535;
$l31 = __add64(($l39 << (1 & 63)), $l32);
} while (false);
$l40 = __add64($l31, 2);
$t126 = __ltu64($l4, $l40);
if ($t126) { break 1; }
$t127 = F724::run($l2, $l3, $l31);
$l28 = $t127;
$t128 = (($l28 & 65535) === 0);
if ($t128) { break 1; }
$l41 = $l28 & 65535;
do {
do {
$t129 = ($l9 === 6);
if ($t129) { break 1; }
$l42 = __add64($l31, 4);
$t130 = __ltu64($l4, $l42);
if ($t130) { break 3; }
$l43 = __add64($l40, ($l41 << (1 & 63)));
$l44 = 0;
$t131 = F724::run($l2, $l3, $l40);
$l28 = $t131;
$l31 = 0;
break 2;
} while (false);
$l43 = __add64(($l41 << (1 & 63)), $l31);
$l31 = __add64($l43, 2);
$t132 = __ltu64($l4, $l31);
if ($t132) { break 2; }
$t133 = F724::run($l2, $l3, $l43);
$l44 = $t133 & 65535;
$l42 = __add64(($l44 << (1 & 63)), $l31);
$l43 = __add64($l42, 2);
$t134 = __ltu64($l4, $l43);
if ($t134) { break 2; }
$t135 = F724::run($l2, $l3, $l42);
$l28 = $t135;
$l42 = $l40;
} while (false);
$l40 = $l28 & 65535;
$t136 = __ltu64($l4, (__add64(($l40 << (2 & 63)), $l43)));
if ($t136) { break 1; }
F1669::run(($l14 + 224) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l24, $l25, $l33, $l17, $l8, $l19, $l23, $l35, $l34, $l36, $l32, $l39, $l42, __add64($l41, -1), $l31, $l44);
$t137 = __loadI328U($l14 + 224);
$t138 = ($t137 === 1);
if ($t138) { break 2; }
} while (false);
$l38 = __add64($l38, -1);
$l21 = __add64($l21, 2);
continue 2;
} while (false);
break;
}
$t139 = __loadI64($l14 + 296);
$l16 = $t139;
__copy($__bloodpdfEngineM, ($l14 + 160) & 0xFFFFFFFF, ($l14 + 232) & 0xFFFFFFFF, 64);
$l15 = 1;
$t140 = F1670::run($l1, $l2, $l3, $l4, $l5, $l6, $l43, $l40, ($l14 + 160) & 0xFFFFFFFF, $l16, $l10, $l11, $l12, $l13);
$l16 = $t140;
break 14;
} while (false);
$l31 = __add64($l23, 4);
$t141 = __ltu64($l4, $l31);
if ($t141) { continue 4; }
$t142 = F724::run($l2, $l3, $l21);
$l32 = $t142 & 65535;
$l21 = __add64(($l32 << (1 & 63)), $l31);
} while (false);
$l38 = __add64($l21, 2);
$t143 = __ltu64($l4, $l38);
if ($t143) { continue 3; }
$t144 = F724::run($l2, $l3, $l21);
$l34 = $t144 & 65535;
do {
do {
$t145 = $l9;
if ($t145) { break 1; }
$l35 = __add64($l21, 4);
$t146 = __ltu64($l4, $l35);
if ($t146) { continue 5; }
$l36 = __add64(($l34 << (1 & 63)), $l35);
$l37 = 0;
$t147 = F724::run($l2, $l3, $l38);
$l9 = $t147;
$l21 = 0;
break 2;
} while (false);
$l35 = __add64(($l34 << (1 & 63)), $l38);
$l21 = __add64($l35, 2);
$t148 = __ltu64($l4, $l21);
if ($t148) { continue 4; }
$t149 = F724::run($l2, $l3, $l35);
$l37 = $t149 & 65535;
$l35 = __add64(($l37 << (1 & 63)), $l21);
$l36 = __add64($l35, 2);
$t150 = __ltu64($l4, $l36);
if ($t150) { continue 4; }
$t151 = F724::run($l2, $l3, $l35);
$l9 = $t151;
$l35 = $l38;
} while (false);
$l38 = $l9 & 65535;
$t152 = __ltu64($l4, (__add64(($l38 << (2 & 63)), $l36)));
if ($t152) { continue 3; }
F1669::run(($l14 + 368) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l24, $l25, (($l17 === 0)) ? 437376 : $l26, $l17, $l8, 3, $l23, 0, 0, 0, $l31, $l32, $l35, $l34, $l21, $l37);
$t153 = __loadI328U($l14 + 368);
$t154 = ($t153 !== 1);
if ($t154) { continue 3; }
$t155 = __loadI64($l14 + 440);
$l16 = $t155;
__copy($__bloodpdfEngineM, ($l14 + 304) & 0xFFFFFFFF, ($l14 + 376) & 0xFFFFFFFF, 64);
$l15 = 1;
$t156 = F1670::run($l1, $l2, $l3, $l4, $l5, $l6, $l36, $l38, ($l14 + 304) & 0xFFFFFFFF, $l16, $l10, $l11, $l12, $l13);
$l16 = $t156;
break 12;
} while (false);
$t157 = F739::run($l2, $l3, $l21, $l4, $l30);
$l21 = $t157;
$t158 = (($l21 & 255) !== 1);
if ($t158) { continue 2; }
$l21 = __shru64($l21, 32);
$t159 = F724::run($l2, $l3, __add64($l23, 4));
$t160 = !__ltu64($l21, ($t159 & 65535));
if ($t160) { continue 2; }
$l21 = __add64($l23, ($l21 << (1 & 63)));
$t161 = __ltu64($l4, (__add64($l21, 8)));
if ($t161) { continue 2; }
$t162 = F724::run($l2, $l3, __add64($l21, 6));
$l38 = __add64(($t162 & 65535), $l23);
$l35 = __add64($l38, 2);
$t163 = __ltu64($l4, $l35);
if ($t163) { continue 2; }
$t164 = F724::run($l2, $l3, $l38);
$l34 = $t164 & 65535;
$t165 = __ltu64($l4, (__add64(($l34 << (1 & 63)), $l35)));
if ($t165) { continue 2; }
$l21 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l23 = __add64($l35, ($l21 << (1 & 63)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t166 = ($l34 === $l21);
if ($t166) { continue 9; }
$t167 = ($l18 === 0);
if ($t167) { break 16; }
$l18 = ($l18 + 4294967295) & 0xFFFFFFFF;
__storeI32($l12, $l18);
do {
do {
$t168 = F724::run($l2, $l3, $l23);
$l31 = __add64($l38, ($t168 & 65535));
$l32 = __add64($l31, 4);
$t169 = __ltu64($l4, $l32);
if ($t169) { break 1; }
$t170 = F724::run($l2, $l3, $l31);
$l19 = $t170;
$l31 = __add64($l31, 2);
$t171 = F724::run($l2, $l3, $l31);
$l9 = $t171;
$t172 = (($l9 & 65535) < 2);
if ($t172) { break 1; }
$l36 = $l9 & 65535;
$t173 = !__ltu64($l4, (__add64($l31, ($l36 << (1 & 63)))));
if ($t173) { break 2; }
} while (false);
$l21 = __add64($l21, 1);
$l23 = __add64($l23, 2);
continue 2;
} while (false);
break;
}
$l21 = __add64($l21, 1);
$l36 = __add64($l36, -1);
$l33 = 0;
$l31 = 0;
$l18 = 0;
$l23 = $l16;
$l37 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t174 = ($l36 === $l31);
if ($t174) { break 2; }
$t175 = __loadI32($l13);
$l26 = $t175;
$t176 = __loadI64($l13 + 8);
$l17 = $t176;
F1671::run(($l14 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l5, $l6, $l24, $l25, (($l17 === 0)) ? 437376 : $l26, $l17, $l23);
$t177 = __loadI64($l14 + 24);
$t178 = ($t177 !== 1);
if ($t178) { break 3; }
$t179 = __loadI64($l14 + 32);
$l23 = $t179;
$t180 = F724::run($l2, $l3, $l32);
$l28 = $t180;
do {
$t181 = !__ltu64($l23, $l17);
if ($t181) { break 1; }
$t182 = __loadI3216U((($l26 + (__mul32((($l23 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF) + 12);
$t183 = ($t182 !== ($l28 & 65535));
if ($t183) { break 4; }
do {
$t184 = __ltu64($l31, $l37);
if ($t184) { break 1; }
F68::run(($l14 + 8) & 0xFFFFFFFF, $l33, $l31, $l37, 8, 2767634143);
$t185 = __loadI32($l14 + 8);
$l33 = $t185;
$t186 = __loadI64($l14 + 16);
$l37 = $t186;
} while (false);
__storeI64((($l33 + $l18) & 0xFFFFFFFF), $l23);
$l31 = __add64($l31, 1);
$l18 = ($l18 + 8) & 0xFFFFFFFF;
$l32 = __add64($l32, 2);
$l23 = __add64($l23, 1);
continue 2;
} while (false);
break;
}
F41::run(1383817071, 670);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t187 = __loadI64($l13 + 8);
$l23 = $t187;
$t188 = !__ltu64($l8, $l23);
if ($t188) { break 4; }
$t189 = __loadI32($l13);
$l28 = $t189;
$l12 = ($l28 + (__mul32($l27, 20))) & 0xFFFFFFFF;
__storeI3216($l12 + 12, $l19);
do {
$t190 = ($l5 === 0);
if ($t190) { break 1; }
$t191 = F1505::run($l1, $l2, $l3, $l5, $l6, $l19);
__storeI328($l12 + 14, (int)((($t191 & 65535) === 3)));
} while (false);
$t192 = ($l36 !== 1);
if ($t192) { break 8; }
$t193 = __loadI64($l33);
$l15 = $t193;
$t194 = !__ltu64($l15, $l23);
if ($t194) { break 5; }
$l18 = ($l28 + (__mul32((($l15 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
$t195 = __loadI328U($l18 + 14);
$t196 = $t195;
if ($t196) { break 8; }
$t197 = __loadI32($l18);
$l18 = $t197;
$t198 = __loadI32($l12);
$l10 = $t198;
$t199 = ($l10 === 1604);
if ($t199) { break 2; }
break 6;
} while (false);
do {
$t200 = ($l37 === 0);
if ($t200) { break 1; }
F70::run($l33);
} while (false);
$t201 = __loadI32($l12);
$l18 = $t201;
continue 2;
} while (false);
break;
}
$t202 = F1510::run($l18, 0);
$l15 = $t202;
$t203 = (($l15 & 255) !== 1);
if ($t203) { break 3; }
$l18 = ((__shru64($l15, 32)) & 0xFFFFFFFF);
break 4;
} while (false);
F41::run(1383817071, 697);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1383817071, 728);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t204 = ((($l10 + 4294967295) & 0xFFFFFFFF) > 32766);
if ($t204) { break 2; }
$t205 = ((($l18 + 4294967295) & 0xFFFFFFFF) >= 32767);
if ($t205) { break 2; }
$l18 = ($l18 | (($l10 << (15 & 31)) & 0xFFFFFFFF)) | 2147483648;
} while (false);
__storeI32($l12, $l18);
} while (false);
$t206 = __loadI64((((($l33 + ((($l9 & 65535) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF));
$l3 = $t206;
$l2 = 0;
$l15 = $l16;
$l20 = $l16;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = (__ltu64($l23, $l15)) ? $l15 : $l23;
$l1 = __mul32((($l20 & 0xFFFFFFFF)), 20);
$l7 = __mul32((($l15 & 0xFFFFFFFF)), 20);
$l19 = ($l33 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l12 = $l28;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t207 = ($l21 === $l15);
if ($t207) { break 1; }
$l8 = __add64($l15, 1);
$t208 = __ltu64($l3, $l15);
if ($t208) { break 2; }
$t209 = !__ltu64($l4, $l36);
if ($t209) { break 3; }
$t210 = __loadI64($l19);
$t211 = ($l15 !== $t210);
if ($t211) { break 3; }
do {
$l18 = ($l28 + (__mul32((($l15 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
$t212 = __loadI328U($l18 + 14);
$t213 = ($t212 !== 1);
if ($t213) { break 1; }
$t214 = __loadI32($l18);
$l10 = $t214;
$t215 = ((($l10 + 4294965744) & 0xFFFFFFFF) > 751);
if ($t215) { break 1; }
$t216 = __loadI3216U($l18 + 14);
$l1 = $t216;
$l12 = ($l28 + (__mul32((($l20 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
$t217 = __loadI3216U($l18 + 18);
__storeI3216($l12 + 18, $t217);
__storeI328($l12 + 17, $l2);
__storeI328($l12 + 16, 1);
__storeI3216($l12 + 14, $l1);
__storeI3216($l12 + 12, 65535);
__storeI64($l12 + 4, 0);
__storeI32($l12, $l10);
$l20 = __add64($l20, 1);
} while (false);
$t218 = ($l4 === 255);
if ($t218) { break 6; }
$l4 = __add64($l4, 1);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l15 = $l8;
continue 7;
} while (false);
do {
$t219 = ($l37 === 0);
if ($t219) { break 1; }
F70::run($l33);
} while (false);
$t220 = __loadI32($l13);
$t221 = ($t220 === 0);
if ($t221) { break 13; }
$t222 = __loadI64($l13 + 8);
$t223 = !__ltu64($l20, $t222);
if ($t223) { break 13; }
__storeI64($l13 + 8, $l20);
break 13;
} while (false);
$l18 = ($l12 + $l7) & 0xFFFFFFFF;
$t224 = __loadI64($l18);
$l15 = $t224;
$t225 = __loadI64($l18 + 8);
$l22 = $t225;
$l10 = ($l12 + $l1) & 0xFFFFFFFF;
$t226 = __loadI32($l18 + 16);
__storeI32($l10 + 16, $t226);
__storeI64($l10 + 8, $l22);
__storeI64($l10, $l15);
break 2;
} while (false);
$l10 = ($l12 + $l7) & 0xFFFFFFFF;
$t227 = __loadI64($l10);
$l15 = $t227;
$t228 = __loadI64($l10 + 8);
$l22 = $t228;
$t229 = __loadI328U($l10 + 16);
$l9 = $t229;
$l18 = ($l12 + $l1) & 0xFFFFFFFF;
__storeI328((($l18 + 17) & 0xFFFFFFFF), $l2);
$t230 = __loadI3216U((($l10 + 18) & 0xFFFFFFFF));
$l10 = $t230;
__storeI328($l18 + 16, $l9);
__storeI64($l18 + 8, $l22);
__storeI64($l18, $l15);
__storeI3216((($l18 + 18) & 0xFFFFFFFF), $l10);
} while (false);
$l12 = ($l12 + 20) & 0xFFFFFFFF;
$l20 = __add64($l20, 1);
$l15 = $l8;
continue 1;
}
} while (false);
break;
}
F38::run(1383817071, 886);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t231 = F724::run($l2, $l3, __add64($l23, 4));
$t232 = !__ltu64($l21, ($t231 & 65535));
if ($t232) { continue 1; }
$l21 = __add64($l23, ($l21 << (1 & 63)));
$t233 = __ltu64($l4, (__add64($l21, 8)));
if ($t233) { continue 1; }
break;
}
$t234 = F724::run($l2, $l3, __add64($l21, 6));
$l13 = $t234;
break 4;
} while (false);
F41::run(1383817071, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1383817071, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t235 = F724::run($l2, $l3, __add64($l23, 4));
$l13 = ($t235 + $l30) & 0xFFFFFFFF;
} while (false);
$t236 = !__ltu64($l8, $l17);
if ($t236) { break 2; }
$l12 = ($l26 + (__mul32($l27, 20))) & 0xFFFFFFFF;
__storeI3216($l12 + 12, $l13);
$t237 = ($l5 === 0);
if ($t237) { break 1; }
$t238 = F1505::run($l1, $l2, $l3, $l5, $l6, $l13);
__storeI328($l12 + 14, (int)((($t238 & 65535) === 3)));
} while (false);
$l15 = 1;
break 4;
} while (false);
F41::run(1383817071, 259);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = 0;
} while (false);
$l16 = 0;
} while (false);
__storeI64($l0, $l15);
__storeI64($l0 + 8, $l16);
$__bloodpdfEngineG0 = ($l14 + 448) & 0xFFFFFFFF;
}
}
