<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1179 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 688) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
do {
$t0 = __loadI328U($l3 + 3057);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI328U($l3 + 3055);
$l5 = 44 >> ($t2 & 31);
} while (false);
do {
do {
$t3 = __loadI328U($l3 + 3053);
$l6 = $t3;
$t4 = $l6;
if ($t4) { break 1; }
$t5 = __loadI64($l2 + 16);
$l7 = $t5;
__storeI64($l4 + 496, $l7);
$t6 = __loadI64($l2 + 8);
__storeI64($l4 + 488, $t6);
$t7 = __loadI64($l2);
__storeI64($l4 + 480, $t7);
do {
$t8 = ($l7 > 0);
if ($t8) { break 1; }
$t9 = ($l7 !== -5764607523034234880);
if ($t9) { break 3; }
} while (false);
F73::run(($l4 + 480) & 0xFFFFFFFF);
break 2;
} while (false);
F869::run(($l4 + 96) & 0xFFFFFFFF, $l2, $l6, 1244952);
$t10 = __loadI64($l4 + 112);
__storeI64($l4 + 496, $t10);
$t11 = __loadI64($l4 + 104);
__storeI64($l4 + 488, $t11);
$t12 = __loadI64($l4 + 96);
__storeI64($l4 + 480, $t12);
} while (false);
$t13 = __loadI64($l4 + 496);
__storeI64($l4 + 680, $t13);
$t14 = __loadI64($l4 + 488);
__storeI64($l4 + 672, $t14);
$t15 = __loadI64($l4 + 480);
__storeI64($l4 + 664, $t15);
do {
do {
do {
$t16 = (($l5 & 1) === 0);
if ($t16) { break 1; }
$t17 = __loadI328U($l3 + 3055);
$l8 = $t17;
F1322::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 664) & 0xFFFFFFFF, $l8);
$t18 = __loadI64($l4 + 64);
$l7 = $t18;
$t19 = __loadI64($l4 + 56);
$l9 = $t19;
$t20 = __loadI32($l4 + 52);
$l2 = $t20;
$t21 = __loadI32($l4 + 48);
$l6 = $t21;
$t22 = __loadI64($l4 + 680);
$t23 = ($t22 >= 1);
if ($t23) { break 2; }
break 3;
} while (false);
$t24 = __loadI328U($l3 + 3055);
$l8 = $t24;
$t25 = __loadF64($l3 + 2848);
F1323::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 664) & 0xFFFFFFFF, $l8, $t25);
$t26 = __loadI64($l4 + 88);
$l7 = $t26;
$t27 = __loadI64($l4 + 80);
$l9 = $t27;
$t28 = __loadI32($l4 + 76);
$l2 = $t28;
$t29 = __loadI32($l4 + 72);
$l6 = $t29;
$t30 = __loadI64($l4 + 680);
$t31 = ($t30 < 1);
if ($t31) { break 2; }
} while (false);
F64::run(($l4 + 664) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 640, $l6);
__storeI32($l4 + 644, $l2);
__storeI64($l4 + 648, $l9);
__storeI64($l4 + 656, $l7);
do {
do {
$t32 = (((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $l9) !== 0);
if ($t32) { break 1; }
do {
$t33 = ($l7 < 1);
if ($t33) { break 1; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 40);
break 2;
} while (false);
$t34 = F1205::run($l1, $l3);
$l10 = $t34;
do {
$t35 = (($l5 & 1) === 0);
if ($t35) { break 1; }
$t36 = F344::run(($l4 + 640) & 0xFFFFFFFF, 1235008);
$t37 = (($t36 & 1) === 0);
if ($t37) { break 1; }
$t38 = __loadF64($l3 + 2848);
$l11 = $t38;
F1207::run(($l4 + 456) & 0xFFFFFFFF, ($l4 + 640) & 0xFFFFFFFF, 10);
do {
$t39 = __loadI64($l4 + 656);
$t40 = ($t39 < 1);
if ($t40) { break 1; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
} while (false);
$l12 = 0.0;
$l13 = 0;
$t41 = __loadI64($l4 + 472);
$l14 = $t41;
$t42 = __loadI64($l4 + 464);
$l15 = $t42;
$t43 = __loadI32($l4 + 456);
$l16 = $t43;
$l17 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t44 = ($l13 === $l15);
if ($t44) { break 1; }
$l5 = ($l16 + (__mul32((($l13 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t45 = __loadI64($l5 + 16);
$l7 = $t45;
$t46 = __loadI64($l5 + 8);
$l18 = (($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t46;
$l19 = 0.0;
$l7 = 0;
break 2;
} while (false);
F347::run($l16, $l15, $l14);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l17);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
__storeF64($l0, ((($l8 & 255) === 2)) ? $l17 : $l12);
break 4;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = $l7;
$l2 = ($l20 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l7;
$t47 = ($l18 === $l9);
if ($t47) { break 2; }
$l7 = __add64($l9, 1);
$t48 = __loadI32($l5);
$t49 = __loadI64($l5 + 16);
$l6 = (((($t49 < -6917529027641081856)) ? $l5 : $t48) + $l2) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t50 = __loadI328U($l6);
$t51 = ($t50 !== 9);
if ($t51) { continue 1; }
break;
}
do {
$t52 = !__ltu64($l20, $l9);
if ($t52) { break 1; }
F524::run(($l4 + 24) & 0xFFFFFFFF, $l5, $l20, $l9, 1, 2881453821);
$t53 = __loadI64($l4 + 40);
__storeI64($l4 + 632, $t53);
$t54 = __loadI64($l4 + 32);
__storeI64($l4 + 624, $t54);
$t55 = __loadI64($l4 + 24);
__storeI64($l4 + 616, $t55);
$t56 = F1587::run($l1, $l10, $l3, ($l4 + 616) & 0xFFFFFFFF);
$l21 = $t56;
$l19 = $l19 + $l21;
$t57 = F152::run($l12, $l21);
$l12 = $t57;
} while (false);
$t58 = (((int)(($l11 > (0.001)))) === 0);
if ($t58) { continue 2; }
$l19 = $l11 * ((\floor((__fdiv(($l19 + (0.001)), $l11)))) + (1.0));
continue 2;
} while (false);
break;
}
do {
$t59 = !__ltu64($l20, $l18);
if ($t59) { break 1; }
F524::run($l4, $l5, $l20, $l18, 1, 2881453821);
$t60 = __loadI64($l4 + 16);
__storeI64($l4 + 608, $t60);
$t61 = __loadI64($l4 + 8);
__storeI64($l4 + 600, $t61);
$t62 = __loadI64($l4);
__storeI64($l4 + 592, $t62);
$t63 = F1587::run($l1, $l10, $l3, ($l4 + 592) & 0xFFFFFFFF);
$l21 = $t63;
$l19 = $l19 + $l21;
$t64 = F152::run($l12, $l21);
$l12 = $t64;
} while (false);
$l13 = __add64($l13, 1);
$t65 = F152::run($l17, $l19);
$l17 = $t65;
continue 1;
}
} while (false);
do {
do {
do {
$t66 = (($l8 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t66 === 0) { break 1; } elseif ($t66 === 1) { break 2; } else { break 3; }
} while (false);
$t67 = F1587::run($l1, $l10, $l3, ($l4 + 640) & 0xFFFFFFFF);
$l19 = $t67;
do {
$t68 = __loadI64($l4 + 656);
$t69 = ($t68 < 1);
if ($t69) { break 1; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
} while (false);
do {
$t70 = ($l10 < 14);
if ($t70) { break 1; }
$t71 = __loadI64($l1 + 32);
$t72 = !__ltu64(((($l10 + 4294967282) & 0xFFFFFFFF)), $t71);
if ($t72) { break 1; }
$l19 = (($l19 <= (0.0))) ? $l19 : ((\ceil((($l19 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
} while (false);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l19);
__storeF64($l0, $l19);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
break 3;
} while (false);
F1207::run(($l4 + 568) & 0xFFFFFFFF, ($l4 + 640) & 0xFFFFFFFF, 10);
do {
$t73 = __loadI64($l4 + 656);
$t74 = ($t73 < 1);
if ($t74) { break 1; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
} while (false);
$l19 = 0.0;
$t75 = __loadI64($l4 + 576);
$l9 = $t75;
$l7 = $l9;
$t76 = __loadI32($l4 + 568);
$l2 = $t76;
$l5 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t77 = ($l7 === 0);
if ($t77) { break 2; }
$l7 = __add64($l7, -1);
$t78 = F1587::run($l1, $l10, $l3, $l5);
$t79 = F152::run($l19, $t78);
$l19 = $t79;
$l5 = ($l5 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t80 = __loadI64($l4 + 584);
F347::run($l2, $l9, $t80);
do {
$t81 = ($l10 < 14);
if ($t81) { break 1; }
$t82 = __loadI64($l1 + 32);
$t83 = !__ltu64(((($l10 + 4294967282) & 0xFFFFFFFF)), $t82);
if ($t83) { break 1; }
$l19 = (($l19 <= (0.0))) ? $l19 : ((\ceil((($l19 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
} while (false);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l19);
__storeF64($l0, $l19);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
break 2;
} while (false);
$l22 = -1.0;
$l15 = 0;
$l23 = 0;
$l24 = 0.0;
$l21 = 0.0;
$l19 = 0.0;
$l12 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
$t84 = __loadI64($l4 + 656);
$l7 = $t84;
$t85 = __loadI64($l4 + 648);
$l5 = (int)(($l7 < -6917529027641081856));
$l9 = ($l5) ? ((__shru64($l7, 56)) & 31) : $t85;
$t86 = __ltu64($l9, $l15);
if ($t86) { break 1; }
$t87 = F2370::run(($l4 + 640) & 0xFFFFFFFF, $l15, 10);
$l7 = $t87;
$t88 = __ltu64($l7, $l15);
if ($t88) { break 6; }
$t89 = __ltu64($l9, $l7);
if ($t89) { break 6; }
$t90 = __loadI32($l4 + 640);
$l5 = ($l5) ? (($l4 + 640) & 0xFFFFFFFF) : $t90;
do {
$t91 = ($l15 === $l9);
if ($t91) { break 1; }
$t92 = __loadI328S((($l5 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t93 = (__s32($t92) <= __s32(4294967231));
if ($t93) { break 6; }
} while (false);
do {
$l25 = (int)(($l7 === $l9));
$t94 = $l25;
if ($t94) { break 1; }
$t95 = __loadI328S((($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t96 = (__s32($t95) <= __s32(4294967231));
if ($t96) { break 5; }
} while (false);
__storeI64($l4 + 448, -5764607523034234880);
__storeI32($l4 + 436, 0);
$l18 = __sub64($l7, $l15);
__storeI64($l4 + 440, $l18);
$l5 = ($l5 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI32($l4 + 432, $l5);
$t97 = F1340::run($l1, $l10, ($l4 + 432) & 0xFFFFFFFF);
$l26 = $t97 & 1;
$t98 = ($l26 === 0);
if ($t98) { break 2; }
__storeI64($l4 + 400, -5764607523034234880);
__storeI64($l4 + 392, $l18);
__storeI32($l4 + 388, 0);
__storeI32($l4 + 384, $l5);
$t99 = __loadF64($l3 + 2808);
$t100 = __loadF64($l3 + 2824);
$t101 = __loadI328U($l3 + 3102);
$t102 = __loadI328U($l3 + 3103);
$t103 = F1113::run($l1, $l10, ($l4 + 384) & 0xFFFFFFFF, $t99, $t100, $t101, $t102);
$l17 = $t103;
break 3;
} while (false);
do {
$t104 = ($l7 < 1);
if ($t104) { break 1; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
} while (false);
do {
$t105 = ($l10 < 14);
if ($t105) { break 1; }
$t106 = __loadI64($l1 + 32);
$t107 = !__ltu64(((($l10 + 4294967282) & 0xFFFFFFFF)), $t106);
if ($t107) { break 1; }
$l12 = (($l12 <= (0.0))) ? $l12 : ((\ceil((($l12 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
} while (false);
__storeF64($l0 + 24, $l24);
__storeF64($l0 + 16, $l21);
__storeF64($l0 + 8, $l12);
__storeF64($l0, $l19);
__storeI328($l0 + 32, $l23 & 1);
break 9;
} while (false);
__storeI64($l4 + 424, -5764607523034234880);
__storeI64($l4 + 416, $l18);
__storeI32($l4 + 412, 0);
__storeI32($l4 + 408, $l5);
$t108 = F1587::run($l1, $l10, $l3, ($l4 + 408) & 0xFFFFFFFF);
$l17 = $t108;
} while (false);
$l14 = __add64($l7, 1);
$t109 = F152::run($l12, $l17);
$l12 = $t109;
$t110 = F1586::run($l5, $l18);
$l2 = $t110;
$t111 = __loadI328U($l3 + 3067);
$t112 = $t111;
if ($t112) { break 4; }
$t113 = __loadI328U($l3 + 3062);
$t114 = $t113;
if ($t114) { break 4; }
$l27 = 0;
$l28 = $l2 & 1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = $l27;
$t115 = __ltu64($l18, $l7);
if ($t115) { break 9; }
__storeI64($l4 + 328, -5764607523034234880);
__storeI64($l4 + 320, $l18);
__storeI32($l4 + 316, 0);
__storeI32($l4 + 312, $l5);
$t116 = F2370::run(($l4 + 312) & 0xFFFFFFFF, $l7, 32);
$l9 = $t116;
$t117 = __ltu64($l9, $l7);
if ($t117) { break 4; }
$t118 = __ltu64($l18, $l9);
if ($t118) { break 4; }
do {
$t119 = ($l7 === $l18);
if ($t119) { break 1; }
$t120 = __loadI328S((($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t121 = (__s32($t120) <= __s32(4294967231));
if ($t121) { break 4; }
} while (false);
do {
$l2 = (int)(($l9 === $l18));
$t122 = $l2;
if ($t122) { break 1; }
$t123 = __loadI328S((($l5 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t124 = (__s32($t123) <= __s32(4294967231));
if ($t124) { break 3; }
} while (false);
$l27 = __add64($l9, 1);
$t125 = ($l9 === $l7);
if ($t125) { continue 1; }
$l29 = $l7 | $l15;
$l9 = __sub64($l9, $l7);
$l6 = ($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = 0;
$l30 = ($l2 & $l25) ^ 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t126 = !__ltu64($l13, $l9);
if ($t126) { continue 2; }
$l7 = ($l28) ? $l9 : $l13;
$l8 = 0;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t127 = !__ltu64($l7, $l9);
if ($t127) { break 3; }
__storeI64($l4 + 304, -5764607523034234880);
__storeI64($l4 + 296, $l9);
__storeI32($l4 + 292, 0);
__storeI32($l4 + 288, $l6);
F160::run(($l4 + 536) & 0xFFFFFFFF, ($l4 + 288) & 0xFFFFFFFF, $l7);
$t128 = __loadI64($l4 + 544);
$l20 = $t128;
do {
do {
do {
do {
do {
do {
do {
$t129 = __loadI32($l4 + 536);
$l2 = $t129;
$t130 = ($l2 === 8212);
if ($t130) { break 1; }
$t131 = ($l2 !== 173);
if ($t131) { break 2; }
$t132 = __loadI328U($l3 + 3064);
$t133 = $t132;
if ($t133) { break 2; }
$t134 = !__ltu64($l13, $l7);
if ($t134) { break 13; }
$l16 = 1;
$t135 = ($l22 < (0.0));
if ($t135) { break 3; }
$l2 = $l8;
$l31 = $l22;
break 12;
} while (false);
__storeI64($l4 + 280, -5764607523034234880);
__storeI64($l4 + 272, $l9);
__storeI32($l4 + 268, 0);
__storeI32($l4 + 264, $l6);
$t136 = F1321::run(($l4 + 264) & 0xFFFFFFFF, $l7, $l13);
$t137 = $t136 & 1;
if ($t137) { break 9; }
} while (false);
$t138 = __loadI328U($l3 + 3063);
$l16 = $t138;
do {
do {
do {
do {
$t139 = ((($l2 + 4294963643) & 0xFFFFFFFF) < 4294967291);
if ($t139) { break 1; }
$t140 = $l16 & 1;
if ($t140) { break 1; }
$t141 = ($l8 === 3660);
if ($t141) { break 2; }
$t142 = __ltu64($l13, $l7);
if ($t142) { break 12; }
break 2;
} while (false);
$t143 = $l16 & 1;
if ($t143) { break 2; }
} while (false);
$t144 = F161::run($l2);
$t145 = $t144 & 1;
if ($t145) { break 2; }
break 5;
} while (false);
$t146 = ((($l2 + 4294955007) & 0xFFFFFFFF) < 2);
if ($t146) { break 1; }
$t147 = ($l2 !== 65292);
if ($t147) { break 4; }
} while (false);
do {
$t148 = !__ltu64($l13, $l7);
if ($t148) { break 1; }
$t149 = F164::run($l2);
$t150 = (($t149 & 1) === 0);
if ($t150) { break 9; }
} while (false);
$l20 = __add64($l7, $l20);
$t151 = __ltu64($l20, $l7);
if ($t151) { break 5; }
$t152 = F162::run($l2);
$t153 = $t152 & 1;
if ($t153) { break 2; }
$t154 = !__ltu64($l20, $l9);
if ($t154) { break 2; }
__storeI64($l4 + 256, -5764607523034234880);
__storeI64($l4 + 248, $l9);
__storeI32($l4 + 244, 0);
__storeI32($l4 + 240, $l6);
F160::run(($l4 + 520) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF, $l20);
$t155 = __loadI32($l4 + 520);
$l16 = $t155;
$t156 = ($l16 === 8288);
if ($t156) { break 2; }
$l7 = $l20;
$t157 = F164::run($l16);
$t158 = $t157 & 1;
if ($t158) { break 4; }
$l7 = $l20;
break 9;
} while (false);
$l2 = $l8;
$t159 = __loadF64($l3 + 2808);
$t160 = __loadF64($l3 + 2824);
$t161 = __loadI328U($l3 + 3102);
$t162 = __loadI328U($l3 + 3103);
$t163 = F1113::run($l1, $l10, 1235032, $t159, $t160, $t161, $t162);
$l31 = $t163;
$l22 = $l31;
break 9;
} while (false);
$l7 = $l20;
break 2;
} while (false);
$l20 = __add64($l7, $l20);
$t164 = __ltu64($l20, $l7);
if ($t164) { break 2; }
$l7 = $l20;
} while (false);
do {
do {
$t165 = ((($l2 + 4294959085) & 0xFFFFFFFF) < 2);
if ($t165) { break 1; }
$t166 = ($l2 === 45);
if ($t166) { break 2; }
$l8 = $l2;
$t167 = ($l2 !== 63);
if ($t167) { continue 4; }
} while (false);
__storeI64($l4 + 232, -5764607523034234880);
__storeI64($l4 + 224, $l9);
__storeI32($l4 + 220, 0);
__storeI32($l4 + 216, $l6);
$l8 = $l2;
$t168 = F1320::run(($l4 + 216) & 0xFFFFFFFF, $l7);
$t169 = (($t168 & 1) === 0);
if ($t169) { continue 3; }
break 6;
} while (false);
$l20 = __add64($l7, -1);
$t170 = __ltu64($l7, $l20);
if ($t170) { break 3; }
__storeI64($l4 + 208, -5764607523034234880);
__storeI64($l4 + 200, $l9);
__storeI32($l4 + 196, 0);
__storeI32($l4 + 192, $l6);
$l8 = 45;
$l2 = 45;
$t171 = F1339::run(($l4 + 192) & 0xFFFFFFFF, $l13, $l20);
$t172 = (($t171 & 1) === 0);
if ($t172) { continue 2; }
break 5;
} while (false);
break;
}
F45::run(1440726910, 551);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1440726910, 610);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = $l8;
} while (false);
$t173 = !__ltu64($l13, $l7);
if ($t173) { break 9; }
$l31 = 0.0;
$l16 = 0;
} while (false);
$l11 = $l17;
do {
$l20 = __sub64($l7, $l13);
$t174 = ($l20 === $l18);
if ($t174) { break 1; }
$l8 = ((int)(__ltu64($l7, $l13))) | ((int)(__ltu64($l9, $l7)));
do {
$t175 = $l26;
if ($t175) { break 1; }
$t176 = $l8;
if ($t176) { break 9; }
$l2 = ($l6 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t177 = __loadI328S($l2);
$t178 = (__s32($t177) <= __s32(4294967231));
if ($t178) { break 4; }
do {
$t179 = ($l7 === $l9);
if ($t179) { break 1; }
$t180 = __loadI328S((($l6 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t181 = (__s32($t180) <= __s32(4294967231));
if ($t181) { break 6; }
} while (false);
__storeI64($l4 + 184, -5764607523034234880);
__storeI64($l4 + 176, $l20);
__storeI32($l4 + 172, 0);
__storeI32($l4 + 168, $l2);
$t182 = F1587::run($l1, $l10, $l3, ($l4 + 168) & 0xFFFFFFFF);
$l11 = $t182;
break 2;
} while (false);
$t183 = $l8;
if ($t183) { break 5; }
$l8 = ($l6 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t184 = __loadI328S($l8);
$t185 = (__s32($t184) <= __s32(4294967231));
if ($t185) { break 6; }
do {
$t186 = ($l7 === $l9);
if ($t186) { break 1; }
$t187 = __loadI328S((($l6 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t188 = (__s32($t187) <= __s32(4294967231));
if ($t188) { break 8; }
} while (false);
__storeI64($l4 + 160, -5764607523034234880);
__storeI64($l4 + 152, $l20);
__storeI32($l4 + 148, 0);
__storeI32($l4 + 144, $l8);
$t189 = __loadF64($l3 + 2808);
$l32 = $t189;
$t190 = __loadF64($l3 + 2824);
$t191 = __loadI328U($l3 + 3102);
$t192 = __loadI328U($l3 + 3103);
$t193 = F1113::run($l1, $l10, ($l4 + 144) & 0xFFFFFFFF, $l32, $t190, $t191, $t192);
$l11 = $t193;
$t194 = $l16;
if ($t194) { break 1; }
$t195 = ($l2 === 0);
if ($t195) { break 1; }
$t196 = !__ltu64($l7, $l9);
if ($t196) { break 1; }
__storeI64($l4 + 136, -5764607523034234880);
__storeI64($l4 + 128, $l9);
__storeI32($l4 + 124, 0);
__storeI32($l4 + 120, $l6);
F160::run(($l4 + 504) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF, $l7);
$t197 = __loadI32($l4 + 504);
$t198 = F94::run($l1, $l10, $l2, $t197, $l32);
$l11 = $l11 + $t198;
} while (false);
$l11 = $l31 + $l11;
$l21 = ((($l29 | $l13) === 0)) ? $l11 : $l21;
$t199 = F152::run($l19, $l11);
$l19 = $t199;
do {
$t200 = ((int)(($l7 !== $l9))) | $l30;
if ($t200) { break 1; }
$t201 = __loadI64($l4 + 656);
$l7 = $t201;
$t202 = __loadI64($l4 + 648);
$l23 = ((int)(($l13 === 0))) & ((int)(($l9 === ((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t202))));
do {
$t203 = ($l16 === 0);
if ($t203) { break 1; }
$l24 = $l11;
$l7 = $l9;
break 3;
} while (false);
$l20 = 0;
$l24 = $l11;
$l7 = $l9;
break 10;
} while (false);
$t204 = ($l16 === 0);
if ($t204) { break 8; }
} while (false);
$l20 = 2;
break 8;
} while (false);
F52::run(1440726910, 706);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1440726910, 706);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1440726910, 665);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1440726910, 665);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1440726910, 665);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1440726910, 706);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l20 = 0;
} while (false);
$l13 = __add64($l7, $l20);
$t205 = !__ltu64($l13, $l7);
if ($t205) { continue 1; }
break;
}
break;
}
F45::run(1440726910, 750);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1440726910, 403);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1440726910, 403);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1440726910, 403);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1440726910, 290);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1440726910, 290);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1440726910, 290);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t206 = !__ltu64($l7, $l18);
if ($t206) { break 5; }
__storeI64($l4 + 376, -5764607523034234880);
__storeI64($l4 + 368, $l18);
__storeI32($l4 + 364, 0);
__storeI32($l4 + 360, $l5);
F160::run(($l4 + 552) & 0xFFFFFFFF, ($l4 + 360) & 0xFFFFFFFF, $l7);
do {
$t207 = __loadI64($l4 + 560);
$l9 = __add64($l7, $t207);
$t208 = __ltu64($l9, $l7);
if ($t208) { break 1; }
$t209 = __ltu64($l18, $l9);
if ($t209) { break 3; }
$l2 = ($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t210 = __loadI328S($l2);
$t211 = (__s32($t210) <= __s32(4294967231));
if ($t211) { break 4; }
do {
$t212 = ($l9 === $l18);
if ($t212) { break 1; }
$t213 = __loadI328S((($l5 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t214 = (__s32($t213) <= __s32(4294967231));
if ($t214) { break 6; }
} while (false);
__storeI64($l4 + 352, -5764607523034234880);
__storeI32($l4 + 340, 0);
__storeI32($l4 + 336, $l2);
__storeI64($l4 + 344, __sub64($l9, $l7));
$t215 = F1587::run($l1, $l10, $l3, ($l4 + 336) & 0xFFFFFFFF);
$t216 = F152::run($l19, $t215);
$l19 = $t216;
$l7 = $l9;
continue 2;
} while (false);
break;
}
F45::run(1440726910, 375);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1440726910, 372);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1440726910, 372);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1440726910, 372);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = $l14;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 688) & 0xFFFFFFFF;
}
}
