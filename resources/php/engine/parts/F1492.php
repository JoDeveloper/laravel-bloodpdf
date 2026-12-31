<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1492 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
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
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 2160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
$t0 = __loadF64($l2 + 552);
$l10 = $t0;
$l11 = (int)(($l7 > ($l10 + (0.0001))));
$t1 = ($l11 === 0);
if ($t1) { break 1; }
__storeF64($l2 + 552, $l7);
} while (false);
do {
$t2 = __loadI64($l2 + 272);
$l12 = $t2;
$t3 = ($l12 === 0);
if ($t3) { break 1; }
$l13 = __add64($l12, -1);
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
$t4 = __loadI328U($l0 + 3291);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
$l14 = ($l0 + 2808) & 0xFFFFFFFF;
$l15 = ($l13 & 0xFFFFFFFF);
$t6 = __loadI32($l2 + 264);
$l16 = $t6;
do {
$t7 = __loadI64($l2 + 280);
$t8 = ($t7 !== 0);
if ($t8) { break 1; }
__storeI64($l9 + 672, 0);
__storeI64($l9 + 688, 0);
__storeI64($l9 + 680, $l12);
__storeI32($l9 + 672, $l16);
F353::run(($l9 + 672) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$t9 = __loadI32($l9 + 672);
$l16 = $t9;
__storeI32($l2 + 264, $l16);
$t10 = __loadI64($l9 + 680);
__storeI64($l2 + 272, $t10);
$t11 = __loadI64($l9 + 688);
__storeI64($l2 + 280, $t11);
} while (false);
$t12 = F254::run(($l16 + (__mul32($l15, 104))) & 0xFFFFFFFF, $l14);
$l12 = $t12;
$t13 = __loadI64($l0 + 2816);
$l17 = $t13;
$t14 = !__ltu64($l12, $l17);
if ($t14) { break 2; }
$t15 = __loadI32($l0 + 2808);
$l16 = $t15;
do {
$t16 = __loadI64($l0 + 2824);
$t17 = ($t16 !== 0);
if ($t17) { break 1; }
__storeI64($l9 + 648, 0);
__storeI64($l9 + 664, 0);
__storeI64($l9 + 656, $l17);
__storeI32($l9 + 648, $l16);
F255::run(($l9 + 648) & 0xFFFFFFFF, $l17, $l17, 3952801013);
$t18 = __loadI32($l9 + 648);
$l16 = $t18;
__storeI32($l14, $l16);
$t19 = __loadI64($l9 + 656);
__storeI64($l14 + 8, $t19);
$t20 = __loadI64($l9 + 664);
__storeI64($l14 + 16, $t20);
} while (false);
$l15 = ($l12 & 0xFFFFFFFF);
$l16 = ($l16 + (__mul32($l15, 672))) & 0xFFFFFFFF;
__storeI3216($l16 + 625, 0);
__storeI32($l16 + 628, $l3);
__storeI328($l16 + 624, 1);
__storeI328((($l16 + 627) & 0xFFFFFFFF), 0);
F1874::run(($l9 + 1440) & 0xFFFFFFFF, $l0, $l3);
$t21 = __loadI328U($l9 + 1440);
$t22 = ($t21 !== 1);
if ($t22) { break 5; }
do {
$t23 = __loadI64($l0 + 2816);
$l17 = $t23;
$t24 = !__ltu64($l12, $l17);
if ($t24) { break 1; }
$t25 = __loadF64($l9 + 1448);
$l7 = $t25;
$t26 = __loadI32($l0 + 2808);
$l16 = $t26;
do {
$t27 = __loadI64($l0 + 2824);
$t28 = ($t27 !== 0);
if ($t28) { break 1; }
__storeI64($l9 + 624, 0);
__storeI64($l9 + 640, 0);
__storeI64($l9 + 632, $l17);
__storeI32($l9 + 624, $l16);
F255::run(($l9 + 624) & 0xFFFFFFFF, $l17, $l17, 3952801013);
$t29 = __loadI32($l9 + 624);
$l16 = $t29;
__storeI32($l14, $l16);
$t30 = __loadI64($l9 + 632);
__storeI64($l14 + 8, $t30);
$t31 = __loadI64($l9 + 640);
__storeI64($l14 + 16, $t31);
} while (false);
$l16 = ($l16 + (__mul32($l15, 672))) & 0xFFFFFFFF;
break 5;
} while (false);
F41::run(1976400506, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1874::run(($l9 + 1440) & 0xFFFFFFFF, $l0, $l3);
$t32 = __loadI328U($l9 + 1440);
$t33 = ($t32 !== 1);
if ($t33) { break 4; }
$t34 = __loadI64($l2 + 272);
$l12 = $t34;
$t35 = __ltu64($l13, $l12);
if ($t35) { break 2; }
F41::run(1976400506, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1976400506, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t36 = __loadF64($l9 + 1448);
$l7 = $t36;
$t37 = __loadI32($l2 + 264);
$l14 = $t37;
$l16 = ($l0 + 2808) & 0xFFFFFFFF;
$l15 = ($l13 & 0xFFFFFFFF);
do {
$t38 = __loadI64($l2 + 280);
$t39 = ($t38 !== 0);
if ($t39) { break 1; }
__storeI64($l9 + 600, 0);
__storeI64($l9 + 616, 0);
__storeI64($l9 + 608, $l12);
__storeI32($l9 + 600, $l14);
F353::run(($l9 + 600) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$t40 = __loadI32($l9 + 600);
$l14 = $t40;
__storeI32($l2 + 264, $l14);
$t41 = __loadI64($l9 + 608);
__storeI64($l2 + 272, $t41);
$t42 = __loadI64($l9 + 616);
__storeI64($l2 + 280, $t42);
} while (false);
$t43 = F254::run(($l14 + (__mul32($l15, 104))) & 0xFFFFFFFF, $l16);
$l12 = $t43;
$t44 = __loadI64($l0 + 2816);
$l17 = $t44;
$t45 = !__ltu64($l12, $l17);
if ($t45) { break 3; }
$t46 = __loadI32($l0 + 2808);
$l14 = $t46;
do {
$t47 = __loadI64($l0 + 2824);
$t48 = ($t47 !== 0);
if ($t48) { break 1; }
__storeI64($l9 + 576, 0);
__storeI64($l9 + 592, 0);
__storeI64($l9 + 584, $l17);
__storeI32($l9 + 576, $l14);
F255::run(($l9 + 576) & 0xFFFFFFFF, $l17, $l17, 3952801013);
$t49 = __loadI32($l9 + 576);
$l14 = $t49;
__storeI32($l16, $l14);
$t50 = __loadI64($l9 + 584);
__storeI64($l16 + 8, $t50);
$t51 = __loadI64($l9 + 592);
__storeI64($l16 + 16, $t51);
} while (false);
$l16 = ($l14 + (__mul32((($l12 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
} while (false);
__storeF64($l16 + 616, $l7);
} while (false);
do {
$t52 = (($l4 & 255) === 18);
if ($t52) { break 1; }
$l18 = $l3;
break 14;
} while (false);
$t53 = __loadI64($l2 + 272);
$l12 = $t53;
$t54 = !__ltu64($l13, $l12);
if ($t54) { break 2; }
$t55 = __loadI32($l2 + 264);
$l19 = $t55;
$t56 = __loadI32($l2 + 616);
$l14 = $t56;
do {
$t57 = __loadI64($l2 + 280);
$t58 = ($t57 !== 0);
if ($t58) { break 1; }
__storeI64($l9 + 552, 0);
__storeI64($l9 + 568, 0);
__storeI64($l9 + 560, $l12);
__storeI32($l9 + 552, $l19);
F353::run(($l9 + 552) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$t59 = __loadI32($l9 + 552);
$l19 = $t59;
__storeI32($l2 + 264, $l19);
$t60 = __loadI64($l9 + 560);
__storeI64($l2 + 272, $t60);
$t61 = __loadI64($l9 + 568);
__storeI64($l2 + 280, $t61);
} while (false);
$l16 = 0;
do {
$t62 = __loadI64($l0 + 1344);
$l18 = $l3;
$t63 = !__ltu64($l18, $t62);
if ($t63) { break 1; }
$t64 = __loadI32($l0 + 1336);
$t65 = __loadI32((($t64 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t65;
} while (false);
$t66 = __loadI64($l0 + 264);
$t67 = !__ltu64($l16, $t66);
if ($t67) { break 3; }
$t68 = __loadI328U($l2 + 642);
$l20 = $t68;
__storeI64($l9 + 784, 0);
__storeI64($l9 + 776, 5);
__storeI32($l9 + 772, 0);
__storeI32($l9 + 768, 270031);
$t69 = __loadI32($l0 + 256);
$l15 = $t69;
do {
$t70 = F1407::run(($l0 + 1360) & 0xFFFFFFFF, $l3, ($l9 + 768) & 0xFFFFFFFF);
$l12 = $t70;
$t71 = (($l12 & 255) !== 1);
if ($t71) { break 1; }
__storeI6432($l2 + 620, __shru64($l12, 32));
} while (false);
$t72 = __loadI32($l2 + 620);
$l21 = $t72;
$t73 = (int)((__s32($l14) < __s32(0)));
$l14 = ($l21 + $l14) & 0xFFFFFFFF;
$t74 = ($t73 !== ((int)((__s32($l14) < __s32($l21)))));
if ($t74) { break 4; }
$l15 = ($l15 + (__mul32($l16, 2936))) & 0xFFFFFFFF;
$t75 = __loadI328U($l15 + 2884);
$l22 = $t75;
__storeI32($l2 + 620, $l14);
$t76 = __loadI328U($l15 + 2885);
$t77 = $t76;
if ($t77) { break 13; }
F582::run(($l9 + 264) & 0xFFFFFFFF, ($l0 + 568) & 0xFFFFFFFF, $l3);
$t78 = __loadI64($l0 + 264);
$t79 = __loadI64($l9 + 264);
$l12 = $t79;
$l16 = ((($l12 & 255) === 0)) ? $l16 : (((__shru64($l12, 32)) & 0xFFFFFFFF));
$t80 = !__ltu64($l16, $t78);
if ($t80) { break 5; }
$t81 = __loadI32($l0 + 256);
$l14 = ($t81 + (__mul32($l16, 2936))) & 0xFFFFFFFF;
$t82 = __loadI328U($l14 + 2900);
$l23 = $t82;
$t83 = __loadI32($l14 + 1848);
$t84 = __loadI64((($l14 + 1856) & 0xFFFFFFFF));
$t85 = __loadI3216U($l14 + 2828);
$t86 = __loadI328U($l14 + 2865);
$t87 = F158::run($l1, $t83, $t84, $t85, $t86, 100.0);
$l24 = $t87;
$t88 = __loadI32($l14 + 2844);
$l25 = $t88;
__storeI32($l9 + 2132, $l25);
$t89 = __loadI328U($l14 + 2916);
$l26 = $t89;
$t90 = __loadF64($l14 + 2632);
$l7 = $t90;
$t91 = __loadI328U($l15 + 2917);
$l27 = $t91;
$l19 = ($l19 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t92 = __loadI32($l0 + 2808);
$t93 = __loadI64($l0 + 2816);
$l12 = $t93;
F175::run(($l9 + 2096) & 0xFFFFFFFF, $l19, ($l0 + 1880) & 0xFFFFFFFF, (($l12 === 0)) ? 437376 : $t92, $l12);
$t94 = F235::run($l1, $l24, $l7);
$l28 = $t94;
$t95 = F236::run($l1, $l24, $l7);
$l29 = -$t95;
$t96 = F159::run($l1, $l24, $l14);
$l30 = $t96;
$l16 = 0;
do {
$t97 = ($l24 < 14);
if ($t97) { break 1; }
$t98 = __loadI64($l1 + 32);
$l16 = (int)(__ltu64(((($l24 + 4294967282) & 0xFFFFFFFF)), $t98));
} while (false);
F229::run(($l9 + 248) & 0xFFFFFFFF, $l16, $l30, $l28, $l29);
$t99 = __loadF64($l9 + 248);
$l29 = $t99;
$l16 = ($l0 + 1632) & 0xFFFFFFFF;
$t100 = __loadI64($l0 + 2816);
$t101 = __loadI32($l0 + 256);
$t102 = __loadI64($l0 + 264);
$l12 = $t102;
F1387::run(($l9 + 232) & 0xFFFFFFFF, $l19, $l16, $t100, (($l12 === 0)) ? 437376 : $t101, $l12, 0);
$t103 = __loadI64($l15 + 1912);
$l12 = $t103;
__storeI64($l9 + 2088, $l12);
$t104 = __loadI64($l15 + 1896);
__storeI64($l9 + 2072, $t104);
$t105 = __loadI64($l15 + 1904);
__storeI64($l9 + 2080, $t105);
$t106 = __loadF64($l9 + 2104);
$l31 = $t106;
$l29 = $l28 + ($l29 + $l31);
$t107 = __loadI64($l9 + 232);
$l32 = (int)(($t107 === 0));
$t108 = __loadF64($l9 + 240);
$l30 = $t108;
do {
do {
$t109 = ($l12 > 0);
if ($t109) { break 1; }
$t110 = ($l12 !== -5764607523034234880);
if ($t110) { break 2; }
} while (false);
F179::run(($l9 + 2072) & 0xFFFFFFFF);
} while (false);
$l29 = ($l32) ? $l29 : $l30;
do {
do {
do {
do {
$t111 = $l23 & 1;
if ($t111) { break 1; }
$l23 = ($l0 + 2808) & 0xFFFFFFFF;
$t112 = __loadI64($l9 + 2088);
$l12 = $t112;
$t113 = __loadI64($l9 + 2080);
$t114 = (((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $t113) === 0);
if ($t114) { break 2; }
$t115 = __loadF64($l9 + 2112);
F1875::run(($l9 + 2024) & 0xFFFFFFFF, $l0, $l1, ($l9 + 2072) & 0xFFFFFFFF, $l7, $l25, (int)((($l27 & 255) !== 0)), $t115, $l29 - $l31, 0);
do {
$t116 = __loadI64($l9 + 2088);
$t117 = ($t116 < 1);
if ($t117) { break 1; }
F61::run(($l9 + 2072) & 0xFFFFFFFF);
} while (false);
$t118 = __loadI328U($l9 + 2024);
$t119 = ($t118 === 0);
if ($t119) { break 3; }
$t120 = __loadI64($l9 + 2048);
$l17 = $t120;
$t121 = __loadI64($l9 + 2040);
$l33 = $t121;
$t122 = __loadI32($l9 + 2032);
$l24 = $t122;
$t123 = F254::run($l19, $l23);
$l34 = $t123;
$l15 = __mul32((($l34 & 0xFFFFFFFF)), 672);
$l12 = $l33;
$l16 = $l24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t124 = ($l12 === 0);
if ($t124) { break 16; }
__copy($__bloodpdfEngineM, ($l9 + 1440) & 0xFFFFFFFF, $l16, 584);
do {
$t125 = ($l17 !== 0);
if ($t125) { break 1; }
F456::run(($l9 + 1440) & 0xFFFFFFFF);
} while (false);
$t126 = __loadI64($l0 + 2816);
$l35 = $t126;
$t127 = !__ltu64($l34, $l35);
if ($t127) { break 11; }
$t128 = __loadI32($l0 + 2808);
$l14 = $t128;
do {
$t129 = __loadI64($l0 + 2824);
$t130 = ($t129 !== 0);
if ($t130) { break 1; }
__storeI64($l9 + 864, 0);
__storeI64($l9 + 880, 0);
__storeI64($l9 + 872, $l35);
__storeI32($l9 + 864, $l14);
F255::run(($l9 + 864) & 0xFFFFFFFF, $l35, $l35, 2057787771);
$t131 = __loadI32($l9 + 864);
$l14 = $t131;
__storeI32($l23, $l14);
$t132 = __loadI64($l9 + 872);
__storeI64($l23 + 8, $t132);
$t133 = __loadI64($l9 + 880);
__storeI64($l23 + 16, $t133);
} while (false);
F1876::run(((($l14 + $l15) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, ($l9 + 1440) & 0xFFFFFFFF);
$l12 = __add64($l12, -1);
$l16 = ($l16 + 584) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t134 = __loadI64($l9 + 2088);
$t135 = ($t134 < 1);
if ($t135) { break 1; }
F61::run(($l9 + 2072) & 0xFFFFFFFF);
} while (false);
$t136 = __loadI32($l14 + 2040);
$t137 = __loadI64($l14 + 2048);
$l12 = $t137;
F1113::run(($l9 + 184) & 0xFFFFFFFF, $l0, $l14, (($l12 === 0)) ? 437376 : $t136, $l12, $l3);
$t138 = __loadI64($l9 + 200);
$l12 = $t138;
__storeI64($l9 + 832, $l12);
$t139 = __loadI64($l9 + 192);
__storeI64($l9 + 824, $t139);
$t140 = __loadI64($l9 + 184);
__storeI64($l9 + 816, $t140);
break 3;
} while (false);
$t141 = ($l12 < 1);
if ($t141) { break 1; }
F61::run(($l9 + 2072) & 0xFFFFFFFF);
} while (false);
do {
$l22 = ((($l20 & 255) === 14)) ? $l22 : ((($l22 !== 4)) ? $l22 : $l20);
$t142 = (((($l22 + 4294967295) & 0xFFFFFFFF) & 255) > 2);
if ($t142) { break 1; }
$l36 = $l7 * (1.3333333333333333);
$l30 = 0.75;
do {
$l28 = \floor((($l28 * (1.3333333333333333)) + (0.5)));
$l7 = \floor(((__fdiv($l28, (3.0))) + (0.5)));
$t143 = ($l7 < (1.0));
if ($t143) { break 1; }
$l30 = 0.75;
$l12 = \unpack('q', \pack('e', $l7))[1];
$t144 = __ltu64(9218868437227405312, ($l12 & 9223372036854775807));
if ($t144) { break 1; }
$l30 = ((($l7 > (1.0))) ? $l7 : (\unpack('e', \pack('q', ($l12 & 4607182418800017408)))[1])) * (0.75);
} while (false);
$l16 = ($l9 + 1448) & 0xFFFFFFFF;
$l36 = (\floor(((($l36 * (0.625)) + (7.0)) + (0.5)))) * (0.75);
$t145 = __loadF64($l9 + 2112);
$l7 = $l30 * (0.5);
$l36 = ($l27 & 255) ? (($l36 + $t145) - $l7) : ($l7 - $l36);
$l28 = $l7 + (($l29 - $l31) - ((\floor((($l28 * (0.45)) + (0.5)))) * (0.75)));
$t146 = F254::run($l19, $l23);
$l12 = $t146;
do {
do {
do {
$t147 = (($l22 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t147 === 0) { break 1; } elseif ($t147 === 1) { break 2; } else { break 3; }
} while (false);
__storeI328($l9 + 1264, 0);
__storeI328($l9 + 864, 0);
__storeI328($l9 + 1184, 0);
__storeI328($l9 + 1024, 0);
$l14 = ($l9 + 1344) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, $l14, 0, 48);
__storeI64($l9 + 1416, 4607182418800017408);
__storeI64($l9 + 1408, 4607182418800017408);
__storeI64($l9 + 1400, 0);
__storeI64($l9 + 1392, 4607182418800017408);
__storeI64($l9 + 1429, 0);
__storeI64($l9 + 1424, 0);
__storeI328($l9 + 1437, 0);
F1877::run($l14, $l36, $l28, $l7);
__storeI32($l9 + 1425, $l25);
__storeI328($l9 + 1424, 1);
$t148 = __loadI64($l0 + 2816);
$l17 = $t148;
$t149 = !__ltu64($l12, $l17);
if ($t149) { break 11; }
__copy($__bloodpdfEngineM, $l16, ($l9 + 864) & 0xFFFFFFFF, 576);
__storeI328($l9 + 1440, 22);
$l14 = ($l12 & 0xFFFFFFFF);
$t150 = __loadI32($l0 + 2808);
$l16 = $t150;
do {
$t151 = __loadI64($l0 + 2824);
$t152 = ($t151 !== 0);
if ($t152) { break 1; }
__storeI64($l9 + 2136, 0);
__storeI64($l9 + 2152, 0);
__storeI64($l9 + 2144, $l17);
__storeI32($l9 + 2136, $l16);
F255::run(($l9 + 2136) & 0xFFFFFFFF, $l17, $l17, 2057787771);
$t153 = __loadI32($l9 + 2136);
$l16 = $t153;
__storeI32($l23, $l16);
$t154 = __loadI64($l9 + 2144);
__storeI64($l23 + 8, $t154);
$t155 = __loadI64($l9 + 2152);
__storeI64($l23 + 16, $t155);
} while (false);
F1876::run(((($l16 + (__mul32($l14, 672))) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, ($l9 + 1440) & 0xFFFFFFFF);
break 17;
} while (false);
__storeI328($l9 + 1264, 0);
__storeI328($l9 + 864, 0);
__storeI328($l9 + 1184, 0);
__storeI328($l9 + 1024, 0);
$l14 = ($l9 + 1344) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, $l14, 0, 48);
__storeI64($l9 + 1416, 4607182418800017408);
__storeI64($l9 + 1408, 4607182418800017408);
__storeI64($l9 + 1400, 0);
__storeI64($l9 + 1392, 4607182418800017408);
__storeI64($l9 + 1429, 0);
__storeI64($l9 + 1424, 0);
__storeI328($l9 + 1437, 0);
$l29 = 0.5;
do {
$l7 = $l7 + (-0.375);
$t156 = ($l7 < (0.5));
if ($t156) { break 1; }
$l17 = \unpack('q', \pack('e', $l7))[1];
$t157 = __ltu64(9218868437227405312, ($l17 & 9223372036854775807));
if ($t157) { break 1; }
$l29 = (($l7 > (0.5))) ? $l7 : (\unpack('e', \pack('q', ($l17 & 4602678819172646912)))[1]);
} while (false);
F1877::run($l14, $l36, $l28, $l29);
__storeI32($l9 + 1430, $l25);
__storeI328($l9 + 1429, 1);
__storeI64($l9 + 1392, 4604930618986332160);
$t158 = __loadI64($l0 + 2816);
$l17 = $t158;
$t159 = !__ltu64($l12, $l17);
if ($t159) { break 11; }
__copy($__bloodpdfEngineM, $l16, ($l9 + 864) & 0xFFFFFFFF, 576);
__storeI328($l9 + 1440, 22);
$l14 = ($l12 & 0xFFFFFFFF);
$t160 = __loadI32($l0 + 2808);
$l16 = $t160;
do {
$t161 = __loadI64($l0 + 2824);
$t162 = ($t161 !== 0);
if ($t162) { break 1; }
__storeI64($l9 + 2136, 0);
__storeI64($l9 + 2152, 0);
__storeI64($l9 + 2144, $l17);
__storeI32($l9 + 2136, $l16);
F255::run(($l9 + 2136) & 0xFFFFFFFF, $l17, $l17, 2057787771);
$t163 = __loadI32($l9 + 2136);
$l16 = $t163;
__storeI32($l23, $l16);
$t164 = __loadI64($l9 + 2144);
__storeI64($l23 + 8, $t164);
$t165 = __loadI64($l9 + 2152);
__storeI64($l23 + 16, $t165);
} while (false);
F1876::run(((($l16 + (__mul32($l14, 672))) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, ($l9 + 1440) & 0xFFFFFFFF);
break 16;
} while (false);
$t166 = __loadI64($l0 + 2816);
$l17 = $t166;
$t167 = __ltu64($l12, $l17);
if ($t167) { break 14; }
F41::run(1028893885, 374);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t168 = (($l22 & 255) !== 13);
if ($t168) { break 1; }
$t169 = __loadI64($l15 + 1888);
$l12 = $t169;
__storeI64($l9 + 832, $l12);
$t170 = __loadI64($l15 + 1880);
__storeI64($l9 + 824, $t170);
$t171 = __loadI64($l15 + 1872);
__storeI64($l9 + 816, $t171);
do {
$t172 = ($l12 > 0);
if ($t172) { break 1; }
$t173 = ($l12 !== -5764607523034234880);
if ($t173) { break 3; }
} while (false);
F179::run(($l9 + 816) & 0xFFFFFFFF);
$t174 = __loadI64($l9 + 832);
$l12 = $t174;
break 2;
} while (false);
F1878::run(($l9 + 208) & 0xFFFFFFFF, $l22, $l21);
$t175 = __loadI64($l9 + 224);
$l12 = $t175;
__storeI64($l9 + 832, $l12);
$t176 = __loadI64($l9 + 216);
__storeI64($l9 + 824, $t176);
$t177 = __loadI64($l9 + 208);
__storeI64($l9 + 816, $t177);
} while (false);
$t178 = __loadI64($l9 + 832);
__storeI64($l9 + 1456, $t178);
$t179 = __loadI64($l9 + 824);
$l17 = $t179;
__storeI64($l9 + 1448, $l17);
$t180 = __loadI64($l9 + 816);
__storeI64($l9 + 1440, $t180);
do {
do {
do {
$t181 = (((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $l17) === 0);
if ($t181) { break 1; }
$l15 = ($l9 + 816) & 0xFFFFFFFF;
do {
$t182 = (($l27 & 255) === 0);
if ($t182) { break 1; }
__storeI64($l9 + 760, 0);
__storeI64($l9 + 752, 2);
__storeI32($l9 + 748, 0);
__storeI32($l9 + 744, 306674);
$t183 = F76::run(($l9 + 816) & 0xFFFFFFFF, ($l9 + 744) & 0xFFFFFFFF);
$t184 = (($t183 & 1) === 0);
if ($t184) { break 1; }
$t185 = __loadI64($l9 + 1456);
$l12 = $t185;
$l17 = __shru64($l12, 56);
$t186 = __loadI64($l9 + 1448);
$l34 = $t186;
$l21 = (int)(($l12 < -6917529027641081856));
$t187 = __ltu64((($l21) ? ($l17 & 30) : $l34), 2);
if ($t187) { break 1; }
__storeI32($l9 + 700, 0);
__storeI64($l9 + 712, (($l12 === 0)) ? 0 : -5764607523034234880);
$t188 = __loadI32($l9 + 1440);
__storeI32($l9 + 696, ($l21) ? (($l9 + 1440) & 0xFFFFFFFF) : $t188);
$l12 = ($l21) ? ($l17 & 31) : $l34;
__storeI64($l9 + 704, $l12);
F308::run(($l9 + 160) & 0xFFFFFFFF, ($l9 + 696) & 0xFFFFFFFF, 0, __add64($l12, -2), 1, 2057787771);
__storeI64($l9 + 2152, 0);
__storeI32($l9 + 2140, 0);
__storeI32($l9 + 2136, 301522);
$t189 = __loadI64($l9 + 176);
__storeI64($l9 + 880, $t189);
$t190 = __loadI64($l9 + 168);
__storeI64($l9 + 872, $t190);
$t191 = __loadI64($l9 + 160);
__storeI64($l9 + 864, $t191);
__storeI64($l9 + 2144, 1);
F300::run(($l9 + 864) & 0xFFFFFFFF, ($l9 + 2136) & 0xFFFFFFFF);
$l15 = ($l9 + 2136) & 0xFFFFFFFF;
$t192 = __loadI64($l9 + 1456);
$t193 = ($t192 < 1);
if ($t193) { break 1; }
F61::run(($l9 + 1440) & 0xFFFFFFFF);
} while (false);
$t194 = __loadI64($l15 + 16);
$l12 = $t194;
__storeI64($l9 + 808, $l12);
$t195 = __loadI64($l15 + 8);
$l17 = $t195;
__storeI64($l9 + 800, $l17);
$t196 = __loadI64($l15);
$l34 = $t196;
__storeI64($l9 + 792, $l34);
__storeI64($l9 + 840, $l34);
__storeI64($l9 + 848, $l17);
__storeI64($l9 + 856, $l12);
$l15 = $l24;
do {
$t197 = F1219::run($l1, $l24, ($l9 + 840) & 0xFFFFFFFF);
$t198 = $t197 & 1;
if ($t198) { break 1; }
F238::run(($l9 + 720) & 0xFFFFFFFF, ($l9 + 792) & 0xFFFFFFFF, 0);
$t199 = __loadI32($l14 + 1848);
$t200 = __loadI64((($l14 + 1856) & 0xFFFFFFFF));
$t201 = __loadI3216U($l14 + 2828);
$t202 = __loadI328U($l14 + 2865);
$t203 = __loadI32($l9 + 720);
$t204 = F1146::run($l1, $l24, $t199, $t200, $t201, $t202, $t203);
$l15 = $t204;
} while (false);
$t205 = F160::run($l1, $l15, ($l9 + 840) & 0xFFFFFFFF, $l7, 0.0, $l26);
$l28 = $t205;
$t206 = (($l27 & 255) === 0);
if ($t206) { break 2; }
__storeI64($l9 + 736, 0);
__storeI64($l9 + 728, 1);
__storeI32($l9 + 724, 0);
__storeI32($l9 + 720, 306681);
$t207 = F160::run($l1, $l24, ($l9 + 720) & 0xFFFFFFFF, $l7, 0.0, 0);
$t208 = __loadF64($l9 + 2096);
$t209 = __loadF64($l9 + 2112);
$l28 = $t207 + ($t208 + $t209);
break 3;
} while (false);
$t210 = __loadI64($l9 + 1456);
$t211 = ($t210 < 1);
if ($t211) { break 15; }
F61::run(($l9 + 1440) & 0xFFFFFFFF);
break 15;
} while (false);
$t212 = __loadF64($l9 + 2096);
$l28 = $t212 - $l28;
} while (false);
$t213 = __loadI3216U($l19 + 100);
$l14 = $t213;
$l12 = $l14 & 65535;
$t214 = __loadI6432U($l19 + 96);
$l17 = $t214;
$t215 = __loadI64($l0 + 1848);
$l34 = $t215;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t216 = ($l12 === 0);
if ($t216) { break 2; }
$t217 = F1361::run($l16, $l17);
$l12 = __add64($l12, -1);
$l17 = __add64($l17, 1);
continue 1;
}
} while (false);
$t218 = F243::run($l1, $l16, $l15, ($l9 + 840) & 0xFFFFFFFF, $l7, ($l9 + 2132) & 0xFFFFFFFF, $l28, $l29, 0.0, 0.0, 1, $l26, 0);
$l15 = $t218;
do {
$t219 = __loadI64($l9 + 856);
$t220 = ($t219 < 1);
if ($t220) { break 1; }
F61::run(($l9 + 840) & 0xFFFFFFFF);
} while (false);
$t221 = __loadI64($l0 + 1512);
$t222 = !__ltu64($l18, $t221);
if ($t222) { break 9; }
$t223 = __loadI32($l0 + 1504);
$t224 = __loadI32((($t223 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 20);
F225::run($l16, $l15, $t224);
__storeI32($l19 + 96, ($l34 & 0xFFFFFFFF));
$l16 = (($l14 & 65535) + 1) & 0xFFFFFFFF;
$t225 = (($l16 & 65535) !== $l16);
if ($t225) { break 10; }
__storeI3216($l19 + 100, $l16);
break 13;
} while (false);
F41::run(1976400506, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1976400506, 98);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1028893885, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1028893885, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1028893885, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1028893885, 191);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1028893885, 326);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1028893885, 365);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1028893885, 537);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1028893885, 551);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t226 = __loadI64(0 + 437080);
$l12 = $t226;
$l34 = $l12 & 4294967295;
__storeI64(0 + 437080, ((($l34 === 4294967295)) ? 4294967295 : (__add64($l34, 1))) | ($l12 & -4294967296));
F420::run($l24, ($l24) ? ((($l17 === 0)) ? $l33 : 0) : $l33, $l17);
__storeI6432(0 + 437080, $l12);
break 2;
} while (false);
$l16 = ($l9 + 1480) & 0xFFFFFFFF;
__storeI64($l16, 0);
__storeI64($l16 + 8, 0);
__storeI64($l16 + 16, 0);
__storeI64($l16 + 24, 0);
__storeI64($l9 + 1520, -4647714812233515008);
__storeI64($l9 + 1512, -4647714812233515008);
__storeF64($l9 + 1472, $l30);
__storeF64($l9 + 1464, $l30);
__storeI64($l9 + 1528, 0);
__storeI64($l9 + 1536, 0);
__storeI32($l9 + 1544, $l25);
__storeI328($l9 + 1440, 15);
__storeF64($l9 + 1456, $l28 - $l7);
__storeF64($l9 + 1448, $l36 - $l7);
$t227 = __loadI32($l0 + 2808);
$l16 = $t227;
$l14 = ($l12 & 0xFFFFFFFF);
do {
$t228 = __loadI64($l0 + 2824);
$t229 = ($t228 !== 0);
if ($t229) { break 1; }
__storeI64($l9 + 864, 0);
__storeI64($l9 + 880, 0);
__storeI64($l9 + 872, $l17);
__storeI32($l9 + 864, $l16);
F255::run(($l9 + 864) & 0xFFFFFFFF, $l17, $l17, 2057787771);
$t230 = __loadI32($l9 + 864);
$l16 = $t230;
__storeI32($l23, $l16);
$t231 = __loadI64($l9 + 872);
__storeI64($l23 + 8, $t231);
$t232 = __loadI64($l9 + 880);
__storeI64($l23 + 16, $t232);
} while (false);
F1876::run(((($l16 + (__mul32($l14, 672))) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, ($l9 + 1440) & 0xFFFFFFFF);
} while (false);
$l19 = 0;
do {
$t233 = __loadI64($l0 + 1344);
$l34 = $t233;
$t234 = !__ltu64($l18, $l34);
if ($t234) { break 1; }
$t235 = __loadI32($l0 + 1336);
$t236 = __loadI32((($t235 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l19 = $t236;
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
$t237 = __loadI64($l0 + 264);
$l18 = $t237;
$t238 = !__ltu64($l19, $l18);
if ($t238) { break 1; }
$t239 = __loadI64($l2 + 272);
$l35 = $t239;
$t240 = !__ltu64($l13, $l35);
if ($t240) { break 2; }
$t241 = __loadI64($l0 + 2016);
$t242 = __loadI32($l2 + 264);
$l20 = $t242;
$l22 = ($l13 & 0xFFFFFFFF);
$l15 = ($l20 + (__mul32($l22, 104))) & 0xFFFFFFFF;
$t243 = __loadI32($l15 + 88);
$l16 = $t243;
$t244 = !__ltu64($l16, $t241);
if ($t244) { break 3; }
$t245 = __loadI32($l0 + 256);
$l24 = $t245;
$t246 = __loadI32($l0 + 2008);
$l16 = ($t246 + (__mul32($l16, 96))) & 0xFFFFFFFF;
$t247 = __loadF64($l16 + 80);
$l37 = $t247;
$t248 = __loadF64($l16 + 64);
$l38 = $t248;
$t249 = __loadF64($l16 + 48);
$l39 = $t249;
$t250 = __loadF64($l16 + 32);
$l40 = $t250;
$t251 = __loadF64($l16 + 24);
$l31 = $t251;
$t252 = __loadF64($l16 + 16);
$l28 = $t252;
$t253 = __loadF64($l16 + 8);
$l30 = $t253;
$t254 = __loadF64($l16);
$l7 = $t254;
do {
do {
$t255 = __loadI328U($l2 + 638);
$t256 = ($t255 !== 1);
if ($t256) { break 1; }
$t257 = __loadF64($l2 + 480);
$l41 = $t257;
$t258 = __loadF64($l2 + 472);
$l42 = $t258;
$t259 = __loadF64($l2 + 464);
$l29 = $t259;
$t260 = __loadF64($l2 + 456);
$l36 = $t260;
break 2;
} while (false);
F1427::run(($l9 + 144) & 0xFFFFFFFF, $l7);
$t261 = __loadF64($l9 + 152);
$l29 = $t261;
$t262 = __loadF64($l9 + 144);
$l36 = $t262;
F1427::run(($l9 + 128) & 0xFFFFFFFF, $l28);
$t263 = __loadF64($l9 + 136);
$l41 = $t263;
$t264 = __loadF64($l9 + 128);
$l42 = $t264;
} while (false);
__storeI328($l2 + 638, 0);
do {
do {
$t265 = __loadI328U($l2 + 640);
$t266 = ($t265 === 0);
if ($t266) { break 1; }
$t267 = __loadI328U($l2 + 641);
$l16 = $t267;
break 2;
} while (false);
$l21 = ($l18 & 0xFFFFFFFF);
$t268 = __loadI64($l15 + 40);
$l17 = $t268;
$l12 = 0;
$l16 = 84;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t269 = ($l17 !== $l12);
if ($t269) { break 1; }
$l12 = $l17;
break 3;
} while (false);
$t270 = __loadI32($l15 + 32);
$t271 = __loadI32((($t270 + $l16) & 0xFFFFFFFF));
$l14 = $t271;
$t272 = ($l14 >= $l21);
if ($t272) { break 7; }
$l16 = ($l16 + 104) & 0xFFFFFFFF;
$l12 = __add64($l12, 1);
$t273 = __loadI328U((($l24 + (__mul32($l14, 2936))) & 0xFFFFFFFF) + 2901);
$t274 = $t273;
if ($t274) { continue 1; }
break;
}
$l12 = __add64($l12, -1);
} while (false);
$l16 = (int)(!__ltu64($l12, $l17));
} while (false);
$l27 = 0;
__storeI328($l2 + 640, 0);
do {
do {
$l21 = ($l24 + (__mul32($l19, 2936))) & 0xFFFFFFFF;
$t275 = __loadI328U((($l21 + 1360) & 0xFFFFFFFF));
$t276 = $t275;
if ($t276) { break 1; }
$l14 = 1;
break 2;
} while (false);
$t277 = __loadF64($l2 + 152);
F197::run(($l9 + 112) & 0xFFFFFFFF, ($l21 + 1344) & 0xFFFFFFFF, $t277);
$t278 = __loadI64($l9 + 112);
$t279 = __loadF64($l9 + 120);
$l14 = ((int)(($t278 !== 1))) | ((int)(($t279 <= (0.0001))));
} while (false);
do {
$t280 = $l11;
if ($t280) { break 1; }
$t281 = __loadF64($l15 + 24);
$t282 = ((((((((int)(($l40 == (0.0)))) & ((int)(($l39 == (0.0))))) & ((int)(($t281 <= (0.0001))))) & ((int)(($l38 == (0.0))))) & ((int)(($l37 == (0.0))))) & $l16) !== 1);
if ($t282) { break 1; }
$t283 = __loadI3216U($l15 + 100);
$t284 = $t283;
if ($t284) { break 1; }
$t285 = $l4 & 255;
if ($t285) { break 1; }
$l27 = 0;
$t286 = __loadI328U($l21 + 2854);
$t287 = ($l14 ^ 1) | ((int)(($t286 !== 0)));
if ($t287) { break 1; }
$t288 = __loadF64($l2 + 152);
$t289 = F934::run(($l21 + 1416) & 0xFFFFFFFF, $t288);
$t290 = (((int)(($t289 <= (0.0)))) === 0);
if ($t290) { break 1; }
$l27 = 1;
} while (false);
$l16 = 0;
do {
$t291 = __loadI32($l2 + 608);
$l14 = $t291;
$t292 = !__ltu64($l14, $l34);
if ($t292) { break 1; }
$t293 = __loadI32($l0 + 1336);
$t294 = __loadI32((($t293 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t294;
} while (false);
$t295 = !__ltu64($l16, $l18);
if ($t295) { break 5; }
$l16 = ($l24 + (__mul32($l16, 2936))) & 0xFFFFFFFF;
do {
$t296 = ($l8 > (0.0));
if ($t296) { break 1; }
$t297 = __loadF64($l2 + 160);
$l8 = $t297;
} while (false);
$t298 = __loadI328U($l16 + 2917);
$l14 = $t298;
do {
$t299 = __loadI328U($l16 + 2870);
$l24 = $t299;
$t300 = ($l24 === 0);
if ($t300) { break 1; }
$t301 = __loadI64($l2 + 320);
$t302 = ($t301 !== 0);
if ($t302) { break 1; }
$t303 = __loadF64($l15 + 16);
$l29 = $t303;
do {
do {
$t304 = ($l24 !== 1);
if ($t304) { break 1; }
$t305 = __loadF64($l2 + 160);
$t306 = __loadF64($l2 + 544);
$l6 = (($t305 - $t306) - $l30) - $l29;
break 2;
} while (false);
$t307 = __loadF64($l2 + 544);
$l6 = $l31 + $t307;
} while (false);
$t308 = __loadF64($l15 + 24);
$l36 = $t308;
$t309 = __loadF64($l15 + 8);
$l8 = $t309;
$t310 = __loadF64($l15);
$l10 = $t310;
do {
$t311 = (($l14 & 255) === 0);
if ($t311) { break 1; }
$t312 = __loadI328U($l2 + 192);
$t313 = ($t312 !== 1);
if ($t313) { break 1; }
$t314 = __loadF64($l2 + 152);
$l7 = ($t314 - $l28) - $l36;
} while (false);
$t315 = __loadF64($l2 + 136);
$l8 = ($l7 + $t315) - $l8;
$t316 = __loadF64($l2 + 128);
$l6 = ($l6 + $t316) - $l10;
do {
$t317 = __loadI64($l2 + 280);
$t318 = ($t317 !== 0);
if ($t318) { break 1; }
__storeI64($l9 + 528, 0);
__storeI64($l9 + 544, 0);
__storeI64($l9 + 536, $l35);
__storeI32($l9 + 528, $l20);
F353::run(($l9 + 528) & 0xFFFFFFFF, $l35, $l35, 3952801013);
$t319 = __loadI32($l9 + 528);
$l20 = $t319;
__storeI32($l2 + 264, $l20);
$t320 = __loadI64($l9 + 536);
__storeI64($l2 + 272, $t320);
$t321 = __loadI64($l9 + 544);
__storeI64($l2 + 280, $t321);
} while (false);
F171::run($l0, ($l20 + (__mul32($l22, 104))) & 0xFFFFFFFF, $l6, $l8);
$t322 = __loadI64($l2 + 528);
$t323 = __loadI64($l2 + 536);
F1501::run($l0, $t322, $t323, $l6, $l8);
$l8 = -1.0;
do {
$t324 = __loadI328U($l2 + 192);
$t325 = ($t324 !== 1);
if ($t325) { break 1; }
$t326 = __loadF64($l2 + 152);
$l8 = $t326;
} while (false);
$t327 = __loadI64($l2 + 272);
$l12 = $t327;
$t328 = !__ltu64($l13, $l12);
if ($t328) { break 7; }
$t329 = __loadI32($l2 + 264);
$l16 = $t329;
$t330 = __loadF64($l2 + 160);
$l6 = $t330;
do {
$t331 = __loadI64($l2 + 280);
$t332 = ($t331 !== 0);
if ($t332) { break 1; }
__storeI64($l9 + 504, 0);
__storeI64($l9 + 520, 0);
__storeI64($l9 + 512, $l12);
__storeI32($l9 + 504, $l16);
F353::run(($l9 + 504) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$t333 = __loadI32($l9 + 504);
$l16 = $t333;
__storeI32($l2 + 264, $l16);
$t334 = __loadI64($l9 + 512);
__storeI64($l2 + 272, $t334);
$t335 = __loadI64($l9 + 520);
__storeI64($l2 + 280, $t335);
} while (false);
F932::run($l0, ($l16 + (__mul32($l22, 104))) & 0xFFFFFFFF, $l6, $l8, (int)((($l14 & 255) !== 0)));
$t336 = __loadF64($l2 + 544);
__storeF64($l2 + 544, ($l30 + ($l31 + $l29)) + $t336);
$t337 = __loadF64($l2 + 136);
$l8 = $t337;
$t338 = __loadF64($l2 + 552);
$l6 = $t338;
__storeI328($l2 + 639, 1);
$t339 = F55::run($l6, $l28 + ($l36 + ($l7 + $l8)));
__storeF64($l2 + 552, $t339);
__storeI3216($l2 + 636, 257);
__storeI64($l2 + 440, 0);
__storeI64($l2 + 448, 0);
break 11;
} while (false);
do {
$t340 = ($l27 === 0);
if ($t340) { break 1; }
F1428::run(($l9 + 48) & 0xFFFFFFFF, $l36, $l29, $l42, $l41);
$t341 = __loadF64($l2 + 128);
$l7 = $l6 + $t341;
do {
do {
$t342 = (($l14 & 255) === 0);
if ($t342) { break 1; }
$t343 = __loadF64($l15 + 16);
$l7 = (($l8 + $l7) - $l30) - $t343;
break 2;
} while (false);
$l7 = $l31 + $l7;
} while (false);
$t344 = __loadF64($l9 + 56);
$l6 = $t344;
$t345 = __loadF64($l9 + 48);
$l28 = $t345;
$t346 = __loadF64($l15);
$l8 = $t346;
do {
do {
$t347 = __loadI64((($l15 + 40) & 0xFFFFFFFF));
$t348 = (((int)(($t347 === 0))) === 0);
if ($t348) { break 1; }
$l29 = 0.0;
break 2;
} while (false);
do {
$t349 = __loadI328U($l2 + 637);
$t350 = ($t349 !== 1);
if ($t350) { break 1; }
$t351 = __loadF64($l2 + 440);
$t352 = __loadF64($l2 + 448);
F1428::run(($l9 + 32) & 0xFFFFFFFF, $t351, $t352, $l28, $l6);
$t353 = __loadF64($l9 + 32);
$t354 = __loadF64($l9 + 40);
$l29 = $t353 + $t354;
break 2;
} while (false);
$l29 = ($l5 & 1) ? ($l28 + $l6) : (0.0);
} while (false);
$l7 = $l7 - $l8;
$t355 = __loadF64($l2 + 552);
$t356 = __loadF64($l15 + 8);
$l8 = ($l29 + $t355) - $t356;
do {
$t357 = __loadI64($l2 + 280);
$t358 = ($t357 !== 0);
if ($t358) { break 1; }
__storeI64($l9 + 480, 0);
__storeI64($l9 + 496, 0);
__storeI64($l9 + 488, $l35);
__storeI32($l9 + 480, $l20);
F353::run(($l9 + 480) & 0xFFFFFFFF, $l35, $l35, 3952801013);
$t359 = __loadI32($l9 + 480);
$l20 = $t359;
__storeI32($l2 + 264, $l20);
$t360 = __loadI64($l9 + 488);
__storeI64($l2 + 272, $t360);
$t361 = __loadI64($l9 + 496);
__storeI64($l2 + 280, $t361);
} while (false);
F171::run($l0, ($l20 + (__mul32($l22, 104))) & 0xFFFFFFFF, $l7, $l8);
$t362 = __loadI64($l2 + 528);
$t363 = __loadI64($l2 + 536);
F1501::run($l0, $t362, $t363, $l7, $l8);
$l7 = -1.0;
do {
$t364 = __loadI328U($l2 + 192);
$t365 = ($t364 !== 1);
if ($t365) { break 1; }
$t366 = __loadF64($l2 + 152);
$l7 = $t366;
} while (false);
$t367 = __loadI64($l2 + 272);
$l12 = $t367;
$t368 = !__ltu64($l13, $l12);
if ($t368) { break 8; }
$t369 = __loadI32($l2 + 264);
$l16 = $t369;
$t370 = __loadF64($l2 + 160);
$l8 = $t370;
do {
$t371 = __loadI64($l2 + 280);
$t372 = ($t371 !== 0);
if ($t372) { break 1; }
__storeI64($l9 + 456, 0);
__storeI64($l9 + 472, 0);
__storeI64($l9 + 464, $l12);
__storeI32($l9 + 456, $l16);
F353::run(($l9 + 456) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$t373 = __loadI32($l9 + 456);
$l16 = $t373;
__storeI32($l2 + 264, $l16);
$t374 = __loadI64($l9 + 464);
__storeI64($l2 + 272, $t374);
$t375 = __loadI64($l9 + 472);
__storeI64($l2 + 280, $t375);
} while (false);
F932::run($l0, ($l16 + (__mul32($l22, 104))) & 0xFFFFFFFF, $l8, $l7, (int)((($l14 & 255) !== 0)));
do {
$t376 = __loadI328U($l2 + 637);
$t377 = ($t376 !== 1);
if ($t377) { break 1; }
$t378 = __loadF64($l2 + 440);
$t379 = __loadF64($l2 + 448);
F1428::run($l9, $t378, $t379, $l28, $l6);
$t380 = __loadF64($l9);
$l7 = $t380;
$t381 = __loadF64($l9 + 8);
__storeF64($l2 + 448, $t381);
__storeF64($l2 + 440, $l7);
break 12;
} while (false);
do {
$t382 = $l5 & 1;
if ($t382) { break 1; }
$t383 = __loadF64($l2 + 408);
$t384 = __loadF64($l2 + 416);
F1428::run(($l9 + 16) & 0xFFFFFFFF, $t383, $t384, $l28, $l6);
$t385 = __loadF64($l9 + 16);
$l7 = $t385;
$t386 = __loadF64($l9 + 24);
__storeF64($l2 + 416, $t386);
__storeF64($l2 + 408, $l7);
break 12;
} while (false);
__storeI328($l2 + 637, 1);
__storeF64($l2 + 448, $l6);
__storeF64($l2 + 440, $l28);
break 11;
} while (false);
$t387 = __loadI328U($l2 + 637);
$t388 = $t387;
if ($t388) { break 8; }
do {
$t389 = (($l5 & 1) === 0);
if ($t389) { break 1; }
$l7 = $l36 + $l29;
break 10;
} while (false);
do {
do {
$t390 = ($l11 === 0);
if ($t390) { break 1; }
$t391 = __loadF64($l2 + 552);
$t392 = F55::run($t391, $l10 + ($l36 + $l29));
__storeF64($l2 + 552, $t392);
break 2;
} while (false);
$t393 = __loadF64($l2 + 408);
$t394 = __loadF64($l2 + 416);
F1428::run(($l9 + 96) & 0xFFFFFFFF, $t393, $t394, $l36, $l29);
$t395 = __loadF64($l9 + 96);
$l7 = $t395;
$t396 = __loadF64($l9 + 104);
__storeF64($l2 + 416, $t396);
__storeF64($l2 + 408, $l7);
} while (false);
$l7 = 0.0;
break 9;
} while (false);
F41::run(1976400506, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1976400506, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1976400506, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(361187192, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1976400506, 267);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1976400506, 395);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1976400506, 555);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t397 = __loadF64($l2 + 440);
$t398 = __loadF64($l2 + 448);
F1428::run(($l9 + 80) & 0xFFFFFFFF, $t397, $t398, $l36, $l29);
$t399 = __loadF64($l9 + 80);
$t400 = __loadF64($l9 + 88);
$l7 = $t399 + $t400;
} while (false);
$t401 = __loadF64($l2 + 552);
__storeF64($l2 + 552, $l7 + $t401);
$l38 = 0.0;
do {
$t402 = __loadI328U($l16 + 2868);
$t403 = ($t402 !== 6);
if ($t403) { break 1; }
$l38 = 0.0;
$t404 = __loadI328U((($l21 + 1552) & 0xFFFFFFFF));
$t405 = ($t404 === 0);
if ($t405) { break 1; }
$l38 = 0.0;
$t406 = __loadI328U((($l21 + 1504) & 0xFFFFFFFF));
$t407 = ($t406 === 0);
if ($t407) { break 1; }
$t408 = __loadF64($l2 + 160);
$l7 = $t408;
$t409 = __loadF64($l15 + 16);
$l28 = $l30 + ($l31 + $t409);
$l38 = (($l7 > ($l28 + (0.001)))) ? (($l7 - $l28) * (0.5)) : (0.0);
} while (false);
$t410 = __loadF64($l2 + 128);
$l7 = $l6 + $t410;
do {
do {
$l19 = ((int)((($l14 & 255) !== 0))) & ((int)(($l38 == (0.0))));
$t411 = $l19;
if ($t411) { break 1; }
$l43 = $l38 + ($l31 + $l7);
break 2;
} while (false);
$t412 = __loadF64($l15 + 16);
$l43 = (($l8 + $l7) - $l30) - $t412;
} while (false);
do {
$t413 = __loadI64($l2 + 320);
$t414 = ($t413 === 0);
if ($t414) { break 1; }
do {
$t415 = F1818::run($l0, $l3, $l4);
$t416 = $t415 & 1;
if ($t416) { break 1; }
$t417 = __loadI64($l2 + 272);
$l35 = $t417;
$t418 = __loadI32($l2 + 264);
$l20 = $t418;
break 2;
} while (false);
do {
do {
$t419 = __loadI64($l2 + 272);
$l35 = $t419;
$t420 = !__ltu64($l13, $l35);
if ($t420) { break 1; }
$t421 = __loadI32($l2 + 264);
$l20 = $t421;
$l16 = ($l20 + (__mul32($l22, 104))) & 0xFFFFFFFF;
$t422 = __loadF64($l16 + 24);
$l7 = $t422;
$l12 = \unpack('q', \pack('e', $l7))[1];
$l39 = (($l7 < (0.01))) ? (0.01) : ((__ltu64(9218868437227405312, ($l12 & 9223372036854775807))) ? (0.01) : ((($l7 > (0.01))) ? $l7 : (\unpack('e', \pack('q', ($l12 & 4576918229304087675)))[1])));
$t423 = __loadF64($l16 + 16);
$l44 = ($t423 + ((($l31 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l31))[1]) & 9223372036854775807))) ? (0.0) : $l31) : (0.0))) + ((($l30 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l30))[1]) & 9223372036854775807))) ? (0.0) : $l30) : (0.0));
$t424 = __loadF64($l2 + 128);
$l36 = $t424;
$l40 = $l36 + (0.001);
$l6 = $l6 + $l36;
$l10 = $l8 + $l6;
$l24 = 0;
$l16 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t425 = ($l16 === 0);
if ($t425) { break 3; }
$t426 = __loadI32($l2 + 312);
$t427 = __loadI64($l2 + 320);
$l12 = $t427;
$l15 = (($l12 === 0)) ? 437376 : $t426;
$t428 = __loadF64($l2 + 160);
$l37 = $t428;
$t429 = __loadF64($l2 + 552);
$l7 = $t429;
$l29 = $l39 + $l7;
F966::run(($l9 + 64) & 0xFFFFFFFF, $l15, $l12, $l36, $l37, $l7, $l29);
$t430 = __loadF64($l9 + 72);
$l10 = $t430;
$t431 = __loadF64($l9 + 64);
$l6 = $t431;
$l28 = $l10 - $l6;
do {
do {
$t432 = (((int)(($l6 <= $l40))) === 0);
if ($t432) { break 1; }
$t433 = ($l10 >= (($l36 + $l37) + (-0.001)));
if ($t433) { break 5; }
$t434 = (((int)((($l28 + (0.5)) >= $l44))) === 0);
if ($t434) { break 2; }
break 5;
} while (false);
$t435 = (($l28 + (0.5)) >= $l44);
if ($t435) { break 4; }
} while (false);
$t436 = F1718::run($l15, $l12, $l7, $l29);
$l28 = $t436;
$t437 = ($l28 <= ($l7 + (0.001)));
if ($t437) { break 3; }
__storeF64($l2 + 552, $l28);
$l16 = ($l16 + 4294967295) & 0xFFFFFFFF;
$l24 = 1;
continue 1;
}
} while (false);
F41::run(1976400506, 724);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t438 = (($l24 & 1) === 0);
if ($t438) { break 1; }
do {
do {
do {
do {
do {
$t439 = __loadI328U((($l21 + 1336) & 0xFFFFFFFF));
$t440 = ($t439 === 0);
if ($t440) { break 1; }
$t441 = __loadI328U((($l21 + 1552) & 0xFFFFFFFF));
$t442 = ($t441 === 0);
if ($t442) { break 1; }
$t443 = __loadI328U((($l21 + 1504) & 0xFFFFFFFF));
$t444 = $t443;
if ($t444) { break 2; }
} while (false);
$l7 = $l10 - $l6;
$t445 = (((int)(((\abs(($l7 - $l8))) > (0.5)))) === 0);
if ($t445) { break 1; }
$t446 = __loadF64($l2 + 152);
F170::run(($l9 + 280) & 0xFFFFFFFF, $l0, $l1, $l3, $l7, $t446, ($l2 + 240) & 0xFFFFFFFF, 0, 0.0);
$t447 = __loadI64($l0 + 2016);
$t448 = __loadI32($l9 + 368);
$l16 = $t448;
$t449 = !__ltu64($l16, $t447);
if ($t449) { break 2; }
$t450 = __loadI64($l2 + 272);
$l12 = $t450;
$t451 = !__ltu64($l13, $l12);
if ($t451) { break 3; }
$t452 = __loadI32($l0 + 2008);
$l16 = ($t452 + (__mul32($l16, 96))) & 0xFFFFFFFF;
$t453 = __loadF64($l16 + 24);
$l31 = $t453;
$t454 = __loadF64($l16 + 8);
$l30 = $t454;
$t455 = __loadI32($l2 + 264);
$l16 = $t455;
do {
$t456 = __loadI64($l2 + 280);
$t457 = ($t456 !== 0);
if ($t457) { break 1; }
__storeI64($l9 + 432, 0);
__storeI64($l9 + 448, 0);
__storeI64($l9 + 440, $l12);
__storeI32($l9 + 432, $l16);
F353::run(($l9 + 432) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$t458 = __loadI32($l9 + 432);
$l16 = $t458;
__storeI32($l2 + 264, $l16);
$t459 = __loadI64($l9 + 440);
__storeI64($l2 + 272, $t459);
$t460 = __loadI64($l9 + 448);
__storeI64($l2 + 280, $t460);
} while (false);
$l16 = ($l16 + (__mul32($l22, 104))) & 0xFFFFFFFF;
$t461 = __loadI32((($l16 + 32) & 0xFFFFFFFF));
$t462 = __loadI64((($l16 + 40) & 0xFFFFFFFF));
$t463 = __loadI64((($l16 + 48) & 0xFFFFFFFF));
F141::run($t461, $t462, $t463);
__copy($__bloodpdfEngineM, $l16, ($l9 + 280) & 0xFFFFFFFF, 104);
$t464 = __loadI64($l2 + 272);
$l35 = $t464;
} while (false);
$t465 = !__ltu64($l13, $l35);
if ($t465) { break 3; }
$t466 = __loadI32($l2 + 264);
$l20 = $t466;
$t467 = __loadF64((($l20 + (__mul32($l22, 104))) & 0xFFFFFFFF) + 16);
$l43 = ($l19) ? (($l10 - $l30) - $t467) : ($l38 + ($l6 + $l31));
break 4;
} while (false);
F41::run(1976400506, 904);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1976400506, 922);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1976400506, 931);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t468 = !__ltu64($l13, $l35);
if ($t468) { break 1; }
$t469 = __loadF64($l2 + 552);
$l16 = __mul32($l22, 104);
$l15 = ($l20 + $l16) & 0xFFFFFFFF;
$t470 = __loadF64($l15 + 8);
$l7 = $t469 - $t470;
$t471 = __loadF64($l15);
$l8 = $l43 - $t471;
do {
$t472 = __loadI64($l2 + 280);
$t473 = ($t472 !== 0);
if ($t473) { break 1; }
__storeI64($l9 + 408, 0);
__storeI64($l9 + 424, 0);
__storeI64($l9 + 416, $l35);
__storeI32($l9 + 408, $l20);
F353::run(($l9 + 408) & 0xFFFFFFFF, $l35, $l35, 3952801013);
$t474 = __loadI32($l9 + 408);
$l20 = $t474;
__storeI32($l2 + 264, $l20);
$t475 = __loadI64($l9 + 416);
__storeI64($l2 + 272, $t475);
$t476 = __loadI64($l9 + 424);
__storeI64($l2 + 280, $t476);
} while (false);
F171::run($l0, ($l20 + $l16) & 0xFFFFFFFF, $l8, $l7);
$t477 = __loadI64($l2 + 528);
$t478 = __loadI64($l2 + 536);
F1501::run($l0, $t477, $t478, $l8, $l7);
$l7 = -1.0;
do {
$t479 = __loadI328U($l2 + 192);
$t480 = ($t479 !== 1);
if ($t480) { break 1; }
$t481 = __loadF64($l2 + 152);
$l7 = $t481;
} while (false);
$t482 = __loadI64($l2 + 272);
$l12 = $t482;
$t483 = !__ltu64($l13, $l12);
if ($t483) { break 2; }
$t484 = __loadI32($l2 + 264);
$l16 = $t484;
$t485 = __loadF64($l2 + 160);
$l8 = $t485;
do {
$t486 = __loadI64($l2 + 280);
$t487 = ($t486 !== 0);
if ($t487) { break 1; }
__storeI64($l9 + 384, 0);
__storeI64($l9 + 400, 0);
__storeI64($l9 + 392, $l12);
__storeI32($l9 + 384, $l16);
F353::run(($l9 + 384) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$t488 = __loadI32($l9 + 384);
$l16 = $t488;
__storeI32($l2 + 264, $l16);
$t489 = __loadI64($l9 + 392);
__storeI64($l2 + 272, $t489);
$t490 = __loadI64($l9 + 400);
__storeI64($l2 + 280, $t490);
} while (false);
$l15 = __mul32($l22, 104);
F932::run($l0, ($l16 + $l15) & 0xFFFFFFFF, $l8, $l7, (int)((($l14 & 255) !== 0)));
$t491 = __loadI64($l2 + 272);
$t492 = !__ltu64($l13, $t491);
if ($t492) { break 3; }
$t493 = __loadI32($l2 + 264);
$t494 = __loadF64((($t493 + $l15) & 0xFFFFFFFF) + 24);
$l7 = $t494;
__storeI328($l2 + 639, 1);
__storeI3216($l2 + 636, 257);
__storeF64($l2 + 448, $l41);
__storeF64($l2 + 440, $l42);
$t495 = __loadF64($l2 + 552);
__storeF64($l2 + 552, $l7 + $t495);
break 4;
} while (false);
F41::run(1976400506, 960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1976400506, 1008);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1976400506, 1020);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l9 + 2160) & 0xFFFFFFFF;
}
}
