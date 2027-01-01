<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1869 {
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
$l45 = 0;
$l46 = 0;
$l14 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
$l15 = 0;
$l16 = 0;
do {
$t0 = (($l10 & 255) > 8);
if ($t0) { break 1; }
$l15 = 0;
do {
$t1 = __loadI64($l13 + 8);
$l17 = $t1;
$t2 = !__ltu64($l8, $l17);
if ($t2) { break 1; }
$l16 = 0;
$t3 = __loadI32($l12);
$l18 = $t3;
$t4 = ($l18 === 0);
if ($t4) { break 2; }
do {
$l9 = $l9 & 255;
$t5 = ($l9 === 0);
if ($t5) { break 1; }
$l15 = 0;
$l16 = 0;
$t6 = __loadI32($l13);
$t7 = __loadI328U((((($t6 + (__mul32((($l8 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t8 = ($t7 !== $l9);
if ($t8) { break 3; }
} while (false);
$l15 = 0;
$l16 = 0;
$t9 = __loadI64($l1 + 576);
$t10 = !__ltu64(($l7 & 65535), $t9);
if ($t10) { break 2; }
$l15 = 0;
$l16 = 0;
$t11 = __loadI32($l1 + 568);
$t12 = __loadI32((($t11 + ((($l7 & 65535) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t12;
$l9 = $l7 >> (16 & 31);
$l19 = $l7 & 65535;
$t13 = ($l9 >= $l19);
if ($t13) { break 2; }
do {
do {
do {
$l20 = $l9;
$l21 = __mul64($l20, 5);
$t14 = __loadI64($l1 + 552);
$l22 = $t14;
$t15 = !__ltu64($l21, $l22);
if ($t15) { break 1; }
do {
$l23 = __add64($l21, 4);
$t16 = !__ltu64($l23, $l22);
if ($t16) { break 1; }
$l15 = 0;
$l16 = 0;
$t17 = __loadI32($l1 + 544);
$l7 = $t17;
$t18 = __loadI32((($l7 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l24 = $t18;
$t19 = __loadI32((($l7 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = $t19;
$t20 = __loadI32($l13);
$l26 = $t20;
$l27 = ($l8 & 0xFFFFFFFF);
$l28 = ($l26 + (__mul32($l27, 28))) & 0xFFFFFFFF;
$l9 = ($l28 + 20) & 0xFFFFFFFF;
$t21 = __loadI3216U($l9);
$t22 = __loadI328U((($l28 + 22) & 0xFFFFFFFF));
$t23 = F1870::run($l1, $l2, $l3, $l5, $l6, $l24, $l25, $t21, $t22);
$t24 = $t23 & 1;
if ($t24) { break 6; }
$l29 = $l19;
$l30 = __add64($l17, -1);
$l16 = __add64($l8, 1);
$t25 = __loadI3216U($l9);
$l31 = $t25;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l20 === $l29);
if ($t26) { break 6; }
$t27 = ($l18 === 0);
if ($t27) { break 5; }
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
$l32 = $l31 & 65535;
$t30 = ($l32 > ($l9 & 65535));
if ($t30) { continue 7; }
$t31 = ($l32 < $l19);
if ($t31) { continue 7; }
$l18 = ($l18 + 4294967295) & 0xFFFFFFFF;
__storeI32($l12, $l18);
$l23 = __add64($l21, 2);
$t32 = !__ltu64($l23, $l22);
if ($t32) { break 2; }
$l33 = __add64($l21, 3);
$t33 = !__ltu64($l33, $l22);
if ($t33) { break 3; }
$t34 = __loadI32((($l7 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t34;
$l19 = $l9 >> (16 & 31);
$t35 = __loadI6432U((($l7 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = $t35;
$t36 = __loadI6432U((($l7 + (((($l33 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l21 = $t36;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l9 = $l9 >> (24 & 31);
$t37 = ($l9 !== 1);
if ($t37) { break 1; }
$t38 = F280::run($l2, $l3, $l21, $l4, $l31);
$l21 = $t38;
$t39 = (($l21 & 255) !== 1);
if ($t39) { continue 16; }
$l21 = __shru64($l21, 32);
$t40 = (($l19 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t40 === 0) { break 2; } elseif ($t40 === 1) { break 3; } else { continue 16; }
} while (false);
do {
$t41 = ($l9 !== 2);
if ($t41) { break 1; }
$t42 = (($l19 & 255) === 1);
if ($t42) { break 5; }
} while (false);
do {
$t43 = ($l9 !== 4);
if ($t43) { break 1; }
$t44 = (($l19 & 255) === 1);
if ($t44) { break 6; }
} while (false);
$t45 = ((($l9 + 4294967291) & 0xFFFFFFFF) >= 2);
if ($t45) { continue 15; }
$l32 = $l19 & 255;
$t46 = ($l32 !== 3);
if ($t46) { break 8; }
$l21 = __add64($l23, 2);
$l33 = 0;
$l9 = (int)(($l9 === 6));
$t47 = $l9;
if ($t47) { break 6; }
$l34 = 0;
break 7;
} while (false);
$t48 = F264::run($l2, $l3, __add64($l23, 4));
$l10 = ($t48 + $l31) & 0xFFFFFFFF;
break 2;
} while (false);
$t49 = F259::run($l2, $l3, __add64($l23, 4));
$t50 = !__ltu64($l21, ($t49 & 65535));
if ($t50) { continue 13; }
$l21 = __add64($l23, ($l21 << (1 & 63)));
$t51 = __ltu64($l4, (__add64($l21, 8)));
if ($t51) { continue 13; }
$t52 = F259::run($l2, $l3, __add64($l21, 6));
$l10 = $t52;
} while (false);
__storeI3216((($l28 + 20) & 0xFFFFFFFF), $l10);
$t53 = ($l5 === 0);
if ($t53) { break 15; }
$t54 = F1871::run($l1, $l2, $l3, $l5, $l6, $l10);
__storeI328((($l28 + 22) & 0xFFFFFFFF), (int)((($t54 & 65535) === 3)));
break 15;
} while (false);
$t55 = F280::run($l2, $l3, $l21, $l4, $l31);
$l21 = $t55;
$t56 = (($l21 & 255) !== 1);
if ($t56) { continue 11; }
$l21 = __shru64($l21, 32);
$t57 = F259::run($l2, $l3, __add64($l23, 4));
$t58 = __ltu64($l21, ($t57 & 65535));
if ($t58) { break 10; }
continue 11;
} while (false);
$t59 = F280::run($l2, $l3, $l21, $l4, $l31);
$l21 = $t59;
$t60 = (($l21 & 255) !== 1);
if ($t60) { continue 10; }
$l21 = __shru64($l21, 32);
$t61 = F259::run($l2, $l3, __add64($l23, 4));
$t62 = __ltu64($l21, ($t61 & 65535));
if ($t62) { break 8; }
continue 10;
} while (false);
$l33 = __add64($l23, 4);
$t63 = __ltu64($l4, $l33);
if ($t63) { continue 9; }
$t64 = F259::run($l2, $l3, $l21);
$l34 = $t64 & 65535;
$l21 = __add64(($l34 << (1 & 63)), $l33);
} while (false);
$l35 = __add64($l21, 2);
$t65 = __ltu64($l4, $l35);
if ($t65) { continue 8; }
$t66 = F259::run($l2, $l3, $l21);
$l36 = $t66 & 65535;
do {
do {
$t67 = $l9;
if ($t67) { break 1; }
$l37 = __add64($l21, 4);
$t68 = __ltu64($l4, $l37);
if ($t68) { continue 10; }
$l38 = __add64(($l36 << (1 & 63)), $l37);
$l39 = 0;
$t69 = F259::run($l2, $l3, $l35);
$l9 = $t69;
$l21 = 0;
break 2;
} while (false);
$l37 = __add64(($l36 << (1 & 63)), $l35);
$l21 = __add64($l37, 2);
$t70 = __ltu64($l4, $l21);
if ($t70) { continue 9; }
$t71 = F259::run($l2, $l3, $l37);
$l39 = $t71 & 65535;
$l37 = __add64(($l39 << (1 & 63)), $l21);
$l38 = __add64($l37, 2);
$t72 = __ltu64($l4, $l38);
if ($t72) { continue 9; }
$t73 = F259::run($l2, $l3, $l37);
$l9 = $t73;
$l37 = $l35;
} while (false);
$l35 = $l9 & 65535;
$t74 = __ltu64($l4, (__add64(($l35 << (2 & 63)), $l38)));
if ($t74) { continue 8; }
F1872::run(($l14 + 320) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l24, $l25, $l26, $l17, $l8, 3, $l23, 0, 0, 0, $l33, $l34, $l37, $l36, $l21, $l39);
$t75 = __loadI328U($l14 + 320);
$t76 = ($t75 !== 1);
if ($t76) { continue 8; }
$t77 = __loadI64($l14 + 392);
$l16 = $t77;
__copy($__bloodpdfEngineM, ($l14 + 256) & 0xFFFFFFFF, ($l14 + 328) & 0xFFFFFFFF, 64);
$l15 = 1;
$t78 = F1873::run($l1, $l2, $l3, $l4, $l5, $l6, $l38, $l35, ($l14 + 256) & 0xFFFFFFFF, $l16, $l10, $l11, $l12, $l13);
$l16 = $t78;
break 14;
} while (false);
$t79 = (((($l19 + 4294967295) & 0xFFFFFFFF) & 255) >= 2);
if ($t79) { continue 7; }
$t80 = F280::run($l2, $l3, $l21, $l4, $l31);
$l21 = $t80;
$t81 = (($l21 & 255) !== 1);
if ($t81) { continue 7; }
do {
$t82 = ($l32 === 1);
if ($t82) { break 1; }
do {
$t83 = ($l9 === 6);
if ($t83) { break 1; }
$l33 = __add64($l23, 8);
$t84 = __ltu64($l4, $l33);
if ($t84) { continue 9; }
$t85 = F259::run($l2, $l3, __add64($l23, 4));
$l40 = $t85;
$t86 = F259::run($l2, $l3, __add64($l23, 6));
$l32 = $t86;
$l36 = __add64(($l40 & 65535), $l23);
$t87 = F1868::run($l2, $l3, $l36, $l4, $l31);
$l21 = $t87 & 65535;
$l37 = 0;
$l38 = 0;
break 6;
} while (false);
$l33 = __add64($l23, 12);
$t88 = __ltu64($l4, $l33);
if ($t88) { continue 8; }
$t89 = F259::run($l2, $l3, __add64($l23, 6));
$l40 = $t89;
$t90 = F259::run($l2, $l3, __add64($l23, 4));
$l37 = __add64(($t90 & 65535), $l23);
$t91 = F259::run($l2, $l3, __add64($l23, 8));
$l38 = __add64(($t91 & 65535), $l23);
$t92 = F259::run($l2, $l3, __add64($l23, 10));
$l32 = $t92;
$l36 = __add64(($l40 & 65535), $l23);
$t93 = F1868::run($l2, $l3, $l36, $l4, $l31);
$l21 = $t93 & 65535;
break 5;
} while (false);
$l21 = __shru64($l21, 32);
$l33 = __add64($l23, 6);
$l37 = 0;
$t94 = F259::run($l2, $l3, __add64($l23, 4));
$l32 = $t94;
$l36 = 0;
$l38 = 0;
break 4;
} while (false);
F48::run(1383817071, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1383817071, 171);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1383817071, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t95 = !__ltu64($l21, ($l32 & 65535));
if ($t95) { continue 3; }
$l21 = __add64($l33, ($l21 << (1 & 63)));
$t96 = __ltu64($l4, (__add64($l21, 2)));
if ($t96) { continue 3; }
$t97 = F259::run($l2, $l3, $l21);
$l32 = $t97;
$t98 = (($l32 & 65535) === 0);
if ($t98) { continue 3; }
$l39 = __add64(($l32 & 65535), $l23);
$l21 = __add64($l39, 2);
$t99 = __ltu64($l4, $l21);
if ($t99) { continue 3; }
$t100 = F259::run($l2, $l3, $l39);
$l35 = $t100 & 65535;
$t101 = __ltu64($l4, (__add64(($l35 << (1 & 63)), $l21)));
if ($t101) { continue 3; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t102 = ($l35 === 0);
if ($t102) { continue 4; }
$t103 = ($l18 === 0);
if ($t103) { break 8; }
$l18 = ($l18 + 4294967295) & 0xFFFFFFFF;
__storeI32($l12, $l18);
$t104 = F259::run($l2, $l3, $l21);
$l33 = __add64($l39, ($t104 & 65535));
$l34 = 0;
do {
do {
do {
do {
$t105 = ($l9 === 6);
if ($t105) { break 1; }
$l41 = 0;
break 2;
} while (false);
$l34 = __add64($l33, 2);
$t106 = __ltu64($l4, $l34);
if ($t106) { break 2; }
$t107 = F259::run($l2, $l3, $l33);
$l41 = $t107 & 65535;
$l33 = __add64(($l41 << (1 & 63)), $l34);
} while (false);
$l42 = __add64($l33, 2);
$t108 = __ltu64($l4, $l42);
if ($t108) { break 1; }
$t109 = F259::run($l2, $l3, $l33);
$l32 = $t109;
$t110 = (($l32 & 65535) === 0);
if ($t110) { break 1; }
$l43 = $l32 & 65535;
do {
do {
$t111 = ($l9 === 6);
if ($t111) { break 1; }
$l44 = __add64($l33, 4);
$t112 = __ltu64($l4, $l44);
if ($t112) { break 3; }
$l45 = __add64($l42, ($l43 << (1 & 63)));
$l46 = 0;
$t113 = F259::run($l2, $l3, $l42);
$l32 = $t113;
$l33 = 0;
break 2;
} while (false);
$l45 = __add64(($l43 << (1 & 63)), $l33);
$l33 = __add64($l45, 2);
$t114 = __ltu64($l4, $l33);
if ($t114) { break 2; }
$t115 = F259::run($l2, $l3, $l45);
$l46 = $t115 & 65535;
$l44 = __add64(($l46 << (1 & 63)), $l33);
$l45 = __add64($l44, 2);
$t116 = __ltu64($l4, $l45);
if ($t116) { break 2; }
$t117 = F259::run($l2, $l3, $l44);
$l32 = $t117;
$l44 = $l42;
} while (false);
$l42 = $l32 & 65535;
$t118 = __ltu64($l4, (__add64(($l42 << (2 & 63)), $l45)));
if ($t118) { break 1; }
F1872::run(($l14 + 176) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l24, $l25, $l26, $l17, $l8, $l19, $l23, $l37, $l36, $l38, $l34, $l41, $l44, __add64($l43, -1), $l33, $l46);
$t119 = __loadI328U($l14 + 176);
$t120 = ($t119 === 1);
if ($t120) { break 2; }
} while (false);
$l35 = __add64($l35, -1);
$l21 = __add64($l21, 2);
continue 2;
} while (false);
break;
}
$t121 = __loadI64($l14 + 248);
$l16 = $t121;
__copy($__bloodpdfEngineM, ($l14 + 112) & 0xFFFFFFFF, ($l14 + 184) & 0xFFFFFFFF, 64);
$l15 = 1;
$t122 = F1873::run($l1, $l2, $l3, $l4, $l5, $l6, $l45, $l42, ($l14 + 112) & 0xFFFFFFFF, $l16, $l10, $l11, $l12, $l13);
$l16 = $t122;
break 9;
} while (false);
$l21 = __add64($l23, ($l21 << (1 & 63)));
$t123 = __ltu64($l4, (__add64($l21, 8)));
if ($t123) { continue 2; }
$t124 = F259::run($l2, $l3, __add64($l21, 6));
$l34 = __add64(($t124 & 65535), $l23);
$l36 = __add64($l34, 2);
$t125 = __ltu64($l4, $l36);
if ($t125) { continue 2; }
$t126 = F259::run($l2, $l3, $l34);
$l37 = $t126 & 65535;
$t127 = __ltu64($l4, (__add64(($l37 << (1 & 63)), $l36)));
if ($t127) { continue 2; }
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t128 = ($l21 === $l37);
if ($t128) { continue 3; }
$t129 = ($l18 === 0);
if ($t129) { break 7; }
$l18 = ($l18 + 4294967295) & 0xFFFFFFFF;
__storeI32($l12, $l18);
$l23 = $l21 << (1 & 63);
$l35 = __add64($l21, 1);
$l21 = $l35;
$t130 = F259::run($l2, $l3, __add64($l23, $l36));
$l33 = __add64($l34, ($t130 & 65535));
$l23 = __add64($l33, 4);
$t131 = __ltu64($l4, $l23);
if ($t131) { continue 1; }
$t132 = F259::run($l2, $l3, $l33);
$l19 = $t132;
$l38 = __add64($l33, 2);
$t133 = F259::run($l2, $l3, $l38);
$l9 = $t133;
$l33 = $l9 & 65535;
$l21 = $l35;
$t134 = (($l9 & 65535) < 2);
if ($t134) { continue 1; }
$l21 = $l35;
$t135 = __ltu64($l4, (__add64($l38, ($l33 << (1 & 63)))));
if ($t135) { continue 1; }
__storeI64($l14 + 416, 0);
__storeI64($l14 + 408, 0);
__storeI64($l14 + 400, 0);
$l33 = __add64($l33, -1);
$l21 = $l16;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t136 = ($l33 === 0);
if ($t136) { break 3; }
F1874::run(($l14 + 32) & 0xFFFFFFFF, $l1, $l2, $l3, $l5, $l6, $l24, $l25, $l26, $l17, $l21);
$t137 = __loadI64($l14 + 32);
$t138 = ($t137 !== 1);
if ($t138) { break 2; }
$t139 = __loadI64($l14 + 40);
$l21 = $t139;
$t140 = F259::run($l2, $l3, $l23);
$l9 = $t140;
do {
$t141 = !__ltu64($l21, $l17);
if ($t141) { break 1; }
$t142 = __loadI3216U((((($l26 + (__mul32((($l21 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
$t143 = ($t142 !== ($l9 & 65535));
if ($t143) { break 3; }
$t144 = F74::run(($l14 + 400) & 0xFFFFFFFF, 8, 2767634143);
__storeI64($t144, $l21);
$l33 = __add64($l33, -1);
$l23 = __add64($l23, 2);
$l21 = __add64($l21, 1);
continue 2;
} while (false);
break;
}
F48::run(1383817071, 679);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l21 = $l35;
$t145 = __loadI64($l14 + 416);
$t146 = ($t145 === 0);
if ($t146) { continue 2; }
$t147 = __loadI6432U($l14 + 400);
F85::run($t147);
$l21 = $l35;
continue 2;
} while (false);
break;
}
__storeI3216((($l28 + 20) & 0xFFFFFFFF), $l19);
$t148 = __loadI64($l14 + 408);
$l11 = $t148;
$l15 = $l11;
$t149 = __loadI32($l14 + 400);
$l32 = $t149;
$l10 = $l32;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t150 = ($l15 === 0);
if ($t150) { break 2; }
$t151 = __loadI64($l10);
$l8 = $t151;
$t152 = !__ltu64($l8, $l17);
if ($t152) { break 3; }
$l12 = ($l28 + 12) & 0xFFFFFFFF;
$t153 = __loadI32((((($l26 + (__mul32((($l8 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF));
$t154 = __loadI32($l12);
__storeI32($l12, $t153 | $t154);
$l15 = __add64($l15, -1);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t155 = ($l5 === 0);
if ($t155) { break 1; }
$t156 = F1871::run($l1, $l2, $l3, $l5, $l6, $l19);
__storeI328((($l28 + 22) & 0xFFFFFFFF), (int)((($t156 & 65535) === 3)));
} while (false);
$t157 = ($l11 !== 1);
if ($t157) { break 5; }
$t158 = __loadI64($l32);
$l15 = $t158;
$t159 = !__ltu64($l15, $l17);
if ($t159) { break 2; }
$l10 = ($l26 + (__mul32((($l15 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t160 = __loadI328U($l10 + 22);
$t161 = $t160;
if ($t161) { break 5; }
$t162 = __loadI32($l10);
$l10 = $t162;
$t163 = __loadI32($l28);
$l12 = $t163;
$t164 = ($l12 !== 1604);
if ($t164) { break 3; }
$t165 = F1875::run($l10, 0);
$l15 = $t165;
$t166 = (($l15 & 255) !== 1);
if ($t166) { break 3; }
$l10 = ((__shru64($l15, 32)) & 0xFFFFFFFF);
break 4;
} while (false);
F48::run(1383817071, 726);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1383817071, 757);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t167 = ((($l12 + 4294967295) & 0xFFFFFFFF) > 32766);
if ($t167) { break 2; }
$t168 = ((($l10 + 4294967295) & 0xFFFFFFFF) >= 32767);
if ($t168) { break 2; }
$l10 = ((($l12 << (15 & 31)) & 0xFFFFFFFF) | $l10) | 2147483648;
} while (false);
__storeI32($l28, $l10);
} while (false);
do {
$l15 = __add64($l11, -1);
$t169 = __ltu64($l11, $l15);
if ($t169) { break 1; }
$t170 = __loadI64((($l32 + (((($l15 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t170;
$l18 = 0;
$l15 = $l16;
$l8 = $l16;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = (__ltu64($l17, $l15)) ? $l15 : $l17;
$l2 = __mul32((($l8 & 0xFFFFFFFF)), 28);
$l7 = __mul32((($l15 & 0xFFFFFFFF)), 28);
$l19 = ($l32 + (((($l21 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t171 = ($l20 === $l15);
if ($t171) { break 1; }
$l3 = __add64($l15, 1);
$t172 = __ltu64($l4, $l15);
if ($t172) { break 2; }
$t173 = !__ltu64($l21, $l11);
if ($t173) { break 3; }
$t174 = __loadI64($l19);
$t175 = ($l15 !== $t174);
if ($t175) { break 3; }
do {
$l12 = ($l26 + (__mul32((($l15 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t176 = __loadI328U($l12 + 22);
$t177 = ($t176 !== 1);
if ($t177) { break 1; }
$t178 = __loadI32($l12);
$l1 = $t178;
$t179 = ((($l1 + 4294965744) & 0xFFFFFFFF) > 751);
if ($t179) { break 1; }
$t180 = __loadI64($l12 + 12);
$l15 = $t180;
$t181 = __loadI3216U($l12 + 22);
$l2 = $t181;
$l10 = ($l26 + (__mul32((($l8 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t182 = __loadI328U($l12 + 27);
__storeI328($l10 + 27, $t182);
__storeI328($l10 + 26, $l18);
$t183 = __loadI328U($l12 + 25);
__storeI328($l10 + 25, $t183);
__storeI328($l10 + 24, 1);
__storeI3216($l10 + 22, $l2);
__storeI3216($l10 + 20, 65535);
__storeI64($l10 + 12, $l15);
__storeI64($l10 + 4, 0);
__storeI32($l10, $l1);
$l8 = __add64($l8, 1);
} while (false);
$t184 = ($l21 === 255);
if ($t184) { break 4; }
$l21 = __add64($l21, 1);
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l15 = $l3;
continue 7;
} while (false);
do {
$t185 = __loadI64($l14 + 416);
$t186 = ($t185 === 0);
if ($t186) { break 1; }
F85::run($l32);
} while (false);
$t187 = !__ltu64($l8, $l17);
if ($t187) { break 12; }
__storeI64($l13 + 8, $l8);
break 12;
} while (false);
$l12 = ($l10 + $l7) & 0xFFFFFFFF;
$t188 = __loadI64($l12);
$l15 = $t188;
$t189 = __loadI64($l12 + 8);
$l5 = $t189;
$t190 = __loadI64($l12 + 16);
$l6 = $t190;
$l1 = ($l10 + $l2) & 0xFFFFFFFF;
$t191 = __loadI32($l12 + 24);
__storeI32($l1 + 24, $t191);
__storeI64($l1 + 16, $l6);
__storeI64($l1 + 8, $l5);
__storeI64($l1, $l15);
break 3;
} while (false);
$l1 = ($l10 + $l7) & 0xFFFFFFFF;
$t192 = __loadI64($l1);
$l15 = $t192;
$t193 = __loadI64($l1 + 8);
$l5 = $t193;
$t194 = __loadI64($l1 + 16);
$l6 = $t194;
$t195 = __loadI3216U($l1 + 24);
$l9 = $t195;
$l12 = ($l10 + $l2) & 0xFFFFFFFF;
__storeI328((($l12 + 26) & 0xFFFFFFFF), $l18);
$t196 = __loadI328U((($l1 + 27) & 0xFFFFFFFF));
$l1 = $t196;
__storeI3216($l12 + 24, $l9);
__storeI64($l12 + 16, $l6);
__storeI64($l12 + 8, $l5);
__storeI64($l12, $l15);
__storeI328((($l12 + 27) & 0xFFFFFFFF), $l1);
break 2;
} while (false);
F45::run(1383817071, 915);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = ($l10 + 28) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
$l15 = $l3;
continue 1;
}
break;
}
} while (false);
F45::run(1383817071, 827);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l21 = __add64($l23, ($l21 << (1 & 63)));
$t197 = __ltu64($l4, (__add64($l21, 8)));
if ($t197) { continue 1; }
$t198 = F259::run($l2, $l3, __add64($l21, 6));
$l21 = __add64(($t198 & 65535), $l23);
$l23 = __add64($l21, 2);
$t199 = __ltu64($l4, $l23);
if ($t199) { continue 1; }
$t200 = F259::run($l2, $l3, $l21);
$l9 = $t200;
$l21 = $l9 & 65535;
$t201 = (((($l9 + 4294967263) & 0xFFFFFFFF) & 65535) < 65504);
if ($t201) { continue 1; }
$l33 = __add64($l30, $l21);
$t202 = __ltu64($l11, $l33);
if ($t202) { continue 1; }
$t203 = __ltu64($l4, (__add64(($l21 << (1 & 63)), $l23)));
if ($t203) { continue 1; }
break;
}
$t204 = __loadI328U((($l28 + 22) & 0xFFFFFFFF));
$l18 = $t204;
$t205 = __loadI328U($l28 + 27);
$l19 = $t205;
$t206 = __loadI328U($l28 + 23);
$l32 = $t206;
$t207 = __loadI32($l28 + 16);
$l31 = $t207;
$t208 = __loadI32($l28 + 12);
$l24 = $t208;
$t209 = __loadI32($l28);
$l9 = $t209;
$l10 = 0;
$l16 = 0;
do {
$t210 = ($l33 === 0);
if ($t210) { break 1; }
F78::run(($l14 + 8) & 0xFFFFFFFF, 0, 0, 0, 28, $l33, 0, 2767634143);
$t211 = __loadI32($l14 + 8);
$l10 = $t211;
$t212 = __loadI64($l14 + 24);
$l16 = $t212;
} while (false);
__storeI64($l14 + 440, $l16);
__storeI64($l14 + 432, 0);
__storeI32($l14 + 428, 0);
__storeI32($l14 + 424, $l10);
$l16 = $l8;
$l10 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t213 = ($l16 !== 0);
if ($t213) { break 1; }
$l28 = (($l9 === 3635)) ? 57344 : 0;
$l15 = $l21 << (1 & 63);
$l16 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t214 = ($l15 !== $l16);
if ($t214) { break 1; }
$l16 = __add64($l8, 1);
$l10 = ((((__mul32($l27, 28)) + $l26) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t215 = !__ltu64($l16, $l17);
if ($t215) { break 4; }
$t216 = __loadI32($l10 + 24);
__storeI32($l14 + 72, $t216);
$t217 = __loadI64($l10 + 16);
__storeI64($l14 + 64, $t217);
$t218 = __loadI64($l10 + 8);
__storeI64($l14 + 56, $t218);
$t219 = __loadI64($l10);
__storeI64($l14 + 48, $t219);
$t220 = F74::run(($l14 + 424) & 0xFFFFFFFF, 28, 2767634143);
$l12 = $t220;
$t221 = __loadI32($l14 + 72);
__storeI32($l12 + 24, $t221);
$t222 = __loadI64($l14 + 64);
__storeI64($l12 + 16, $t222);
$t223 = __loadI64($l14 + 56);
__storeI64($l12 + 8, $t223);
$t224 = __loadI64($l14 + 48);
__storeI64($l12, $t224);
$l16 = __add64($l16, 1);
$l10 = ($l10 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t225 = F259::run($l2, $l3, __add64($l23, $l16));
$l12 = $t225;
$l7 = $l18;
do {
$t226 = ($l5 === 0);
if ($t226) { break 1; }
$t227 = F1871::run($l1, $l2, $l3, $l5, $l6, $l12);
$l7 = (int)((($t227 & 65535) === 3));
} while (false);
$t228 = F74::run(($l14 + 424) & 0xFFFFFFFF, 28, 2767634143);
$l10 = $t228;
__storeI328($l10 + 27, $l19);
__storeI328($l10 + 26, 0);
__storeI3216($l10 + 24, 0);
__storeI328($l10 + 22, $l7 & 1);
__storeI3216($l10 + 20, $l12);
__storeI32($l10 + 16, $l31);
__storeI64($l10 + 4, 0);
$l12 = (int)(($l16 === 0));
__storeI328($l10 + 23, $l12 & $l32);
__storeI32($l10 + 12, ($l12) ? $l24 : 0);
__storeI32($l10, ($l12) ? $l9 : $l28);
$l16 = __add64($l16, 2);
continue 1;
}
} while (false);
do {
$t229 = __loadI64($l13 + 16);
$t230 = ($t229 === 0);
if ($t230) { break 1; }
F85::run($l26);
} while (false);
$t231 = __loadI64($l14 + 440);
__storeI64($l13 + 16, $t231);
$t232 = __loadI64($l14 + 432);
__storeI64($l13 + 8, $t232);
$t233 = __loadI64($l14 + 424);
__storeI64($l13, $t233);
$l16 = __add64($l8, $l21);
break 5;
} while (false);
$t234 = __loadI32($l10 + 24);
__storeI32($l14 + 104, $t234);
$t235 = __loadI64($l10 + 16);
__storeI64($l14 + 96, $t235);
$t236 = __loadI64($l10 + 8);
__storeI64($l14 + 88, $t236);
$t237 = __loadI64($l10);
__storeI64($l14 + 80, $t237);
$t238 = F74::run(($l14 + 424) & 0xFFFFFFFF, 28, 2767634143);
$l12 = $t238;
$t239 = __loadI32($l14 + 104);
__storeI32($l12 + 24, $t239);
$t240 = __loadI64($l14 + 96);
__storeI64($l12 + 16, $t240);
$t241 = __loadI64($l14 + 88);
__storeI64($l12 + 8, $t241);
$t242 = __loadI64($l14 + 80);
__storeI64($l12, $t242);
$l16 = __add64($l16, -1);
$l10 = ($l10 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1383817071, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1383817071, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = 1;
break 3;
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
