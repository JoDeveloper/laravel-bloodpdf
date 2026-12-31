<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1618 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l6 = ($__bloodpdfEngineG0 - 1296) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F687::run(($l6 + 1104) & 0xFFFFFFFF, $l3, 44);
do {
$t0 = __loadI64($l6 + 1112);
$l7 = $t0;
$t1 = ($l7 === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l2);
$t3 = __loadI64($l2 + 16);
$l8 = $t3;
$l3 = (int)(($l8 < -6917529027641081856));
$l9 = ($l3) ? $l2 : $t2;
do {
do {
do {
$t4 = __loadI64($l2 + 8);
$l10 = ($l3) ? ((__shru64($l8, 56)) & 31) : $t4;
$t5 = ($l10 === 16);
if ($t5) { break 1; }
$t6 = ($l10 !== 10);
if ($t6) { break 2; }
$t7 = F20::run($l9, 271642, 10);
$t8 = $t7;
if ($t8) { break 2; }
__storeI32($l1, 0);
break 3;
} while (false);
$t9 = F20::run($l9, 271255, 16);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
} while (false);
$t11 = __loadI64($l0 + 8);
$l11 = $t11;
$l2 = 432;
$t12 = __loadI32($l6 + 1104);
$l12 = $t12;
$l13 = __add64($l10, -15);
$l14 = 0;
$l8 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l11 === $l8);
if ($t13) { break 5; }
do {
do {
$t14 = __ltu64(4, $l13);
if ($t14) { break 1; }
$l3 = ($l12 + (__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
do {
$t15 = ($l13 & 0xFFFFFFFF);
if ($t15 === 0) { break 2; } elseif ($t15 === 1) { break 4; } elseif ($t15 === 2) { break 3; } elseif ($t15 === 3) { break 4; } elseif ($t15 === 4) { break 1; } else { break 2; }
} while (false);
$t16 = F20::run($l9, 267228, 19);
$t17 = $t16;
if ($t17) { break 3; }
F1619::run(($l6 + 264) & 0xFFFFFFFF, $l3, $l4);
$t18 = __loadI64($l0 + 8);
$l15 = $t18;
$t19 = !__ltu64($l8, $l15);
if ($t19) { break 4; }
$t20 = __loadI32($l0);
$l3 = $t20;
do {
$t21 = __loadI64($l0 + 16);
$t22 = ($t21 !== 0);
if ($t22) { break 1; }
__storeI64($l6 + 1176, 0);
__storeI64($l6 + 1192, 0);
__storeI64($l6 + 1184, $l15);
__storeI32($l6 + 1176, $l3);
F848::run(($l6 + 1176) & 0xFFFFFFFF, $l15, $l15, 4153662641);
$t23 = __loadI32($l6 + 1176);
$l3 = $t23;
__storeI32($l0, $l3);
$t24 = __loadI64($l6 + 1184);
__storeI64($l0 + 8, $t24);
$t25 = __loadI64($l6 + 1192);
__storeI64($l0 + 16, $t25);
} while (false);
__copy($__bloodpdfEngineM, ((($l3 + $l2) & 0xFFFFFFFF) + 4294967224) & 0xFFFFFFFF, ($l6 + 264) & 0xFFFFFFFF, 48);
break 3;
} while (false);
$t26 = F20::run($l9, 269707, 15);
$t27 = $t26;
if ($t27) { break 2; }
F1620::run(($l6 + 264) & 0xFFFFFFFF, $l3, $l4);
$t28 = __loadI64($l0 + 8);
$l15 = $t28;
$t29 = !__ltu64($l8, $l15);
if ($t29) { break 5; }
$t30 = __loadI32($l0);
$l3 = $t30;
do {
$t31 = __loadI64($l0 + 16);
$t32 = ($t31 !== 0);
if ($t32) { break 1; }
__storeI64($l6 + 1152, 0);
__storeI64($l6 + 1168, 0);
__storeI64($l6 + 1160, $l15);
__storeI32($l6 + 1152, $l3);
F848::run(($l6 + 1152) & 0xFFFFFFFF, $l15, $l15, 4153662641);
$t33 = __loadI32($l6 + 1152);
$l3 = $t33;
__storeI32($l0, $l3);
$t34 = __loadI64($l6 + 1160);
__storeI64($l0 + 8, $t34);
$t35 = __loadI64($l6 + 1168);
__storeI64($l0 + 16, $t35);
} while (false);
__copy($__bloodpdfEngineM, ((($l3 + $l2) & 0xFFFFFFFF) + 4294967168) & 0xFFFFFFFF, ($l6 + 264) & 0xFFFFFFFF, 56);
break 2;
} while (false);
$t36 = F20::run($l9, 265076, 17);
$t37 = $t36;
if ($t37) { break 1; }
F59::run(($l6 + 32) & 0xFFFFFFFF, $l3);
$t38 = __loadI64($l6 + 48);
$l15 = $t38;
__storeI64($l6 + 384, $l15);
$t39 = __loadI64($l6 + 40);
__storeI64($l6 + 376, $t39);
$t40 = __loadI64($l6 + 32);
__storeI64($l6 + 368, $t40);
F60::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 368) & 0xFFFFFFFF);
$t41 = __loadI64($l6 + 24);
$l16 = $t41;
$t42 = __loadI64($l6 + 16);
$l17 = $t42;
$t43 = __loadI32($l6 + 12);
$l3 = $t43;
$t44 = __loadI32($l6 + 8);
$l18 = $t44;
do {
$t45 = ($l15 < 1);
if ($t45) { break 1; }
F61::run(($l6 + 368) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 360, $l16);
__storeI64($l6 + 352, $l17);
__storeI32($l6 + 348, $l3);
__storeI32($l6 + 344, $l18);
$t46 = F1621::run(($l6 + 344) & 0xFFFFFFFF);
$l15 = $t46;
do {
$t47 = __loadI64($l6 + 360);
$t48 = ($t47 < 1);
if ($t48) { break 1; }
F61::run(($l6 + 344) & 0xFFFFFFFF);
} while (false);
$t49 = __loadI64($l0 + 8);
$l16 = $t49;
$t50 = !__ltu64($l8, $l16);
if ($t50) { break 5; }
$l15 = ((($l15 & 255) === 0)) ? 0 : (__shru64($l15, 8));
$t51 = __loadI32($l0);
$l3 = $t51;
do {
$t52 = __loadI64($l0 + 16);
$t53 = ($t52 !== 0);
if ($t53) { break 1; }
__storeI64($l6 + 1128, 0);
__storeI64($l6 + 1144, 0);
__storeI64($l6 + 1136, $l16);
__storeI32($l6 + 1128, $l3);
F848::run(($l6 + 1128) & 0xFFFFFFFF, $l16, $l16, 4153662641);
$t54 = __loadI32($l6 + 1128);
$l3 = $t54;
__storeI32($l0, $l3);
$t55 = __loadI64($l6 + 1136);
__storeI64($l0 + 8, $t55);
$t56 = __loadI64($l6 + 1144);
__storeI64($l0 + 16, $t56);
} while (false);
$l3 = ($l3 + $l2) & 0xFFFFFFFF;
$l18 = ($l15 & 0xFFFFFFFF);
__storeI3216($l3, $l18);
__storeI328((($l3 + 2) & 0xFFFFFFFF), $l18 >> (16 & 31));
} while (false);
$l14 = __add64($l14, 1);
$l14 = (($l14 === $l7)) ? 0 : $l14;
$l8 = __add64($l8, 1);
$l2 = ($l2 + 472) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F41::run(2076831320, 210);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2076831320, 223);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2076831320, 236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t57 = __loadI32($l0);
$l19 = $t57;
__storeI64($l0, 0);
$t58 = __loadI64($l0 + 8);
$l20 = $t58;
__storeI64($l0 + 8, 0);
$t59 = __loadI64($l0 + 16);
$l21 = $t59;
__storeI64($l0 + 16, 0);
$l22 = ($l6 + 1016) & 0xFFFFFFFF;
$l23 = ($l6 + 960) & 0xFFFFFFFF;
$l24 = ($l6 + 1044) & 0xFFFFFFFF;
$l25 = ($l6 + 1040) & 0xFFFFFFFF;
$l26 = (($l6 + 560) & 0xFFFFFFFF) | 4;
$l27 = (($l6 + 584) & 0xFFFFFFFF) | 4;
$l28 = ((($l6 + 632) & 0xFFFFFFFF) + 304) & 0xFFFFFFFF;
$l29 = ((($l6 + 632) & 0xFFFFFFFF) + 360) & 0xFFFFFFFF;
$l30 = ($l6 + 1076) & 0xFFFFFFFF;
$l12 = ($l6 + 1072) & 0xFFFFFFFF;
$l31 = (($l6 + 1200) & 0xFFFFFFFF);
$l32 = (($l6 + 1224) & 0xFFFFFFFF);
$l33 = (($l6 + 1248) & 0xFFFFFFFF);
$l34 = (($l6 + 1272) & 0xFFFFFFFF);
$l35 = ($l6 + 1103) & 0xFFFFFFFF;
$l36 = ($l6 + 1101) & 0xFFFFFFFF;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t60 = ($l40 === $l7);
if ($t60) { break 1; }
__storeI328($l28 + 16, 0);
__storeI64($l28 + 8, 0);
__storeI64($l28, 0);
__storeI64($l23, 0);
__storeI64($l23 + 8, 0);
__storeI328($l23 + 16, 0);
__storeI64($l29, 0);
__storeI64($l29 + 8, 0);
__storeI64($l22, 0);
__storeI64($l22 + 8, 0);
__storeI328($l6 + 1008, 2);
__storeI328($l6 + 984, 0);
__storeI328($l6 + 1032, 2);
__storeI328($l6 + 792, 0);
__storeI328($l6 + 872, 0);
__storeI328($l6 + 632, 0);
__storeI32($l6 + 1040, 309776);
__storeI648($l35, 0);
__storeI6416($l36, 0);
__storeI64($l24 + 15, 0);
__storeI64($l24 + 8, 0);
__storeI64($l24, 0);
__storeI64($l30, 0);
__storeI64($l30 + 8, 0);
__storeI32($l30 + 16, 0);
__storeI6432($l6 + 1097, 0);
__storeI3216($l6 + 1067, 1);
__storeI328($l6 + 1096, 0);
__storeI32($l6 + 1072, 309776);
$l8 = __add64($l39, 1);
$l2 = (int)(($l8 === $l20));
do {
$t61 = ($l10 !== 16);
if ($t61) { break 1; }
$t62 = F20::run($l9, 271255, 16);
$t63 = $t62;
if ($t63) { break 1; }
$t64 = ($l20 === 0);
if ($t64) { break 1; }
$l3 = ($l19 + (__mul32((($l39 & 0xFFFFFFFF)), 472))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l29, ($l3 + 360) & 0xFFFFFFFF, 48);
__copy($__bloodpdfEngineM, $l28, ($l3 + 304) & 0xFFFFFFFF, 56);
$t65 = __loadI328U((($l3 + 434) & 0xFFFFFFFF));
__storeI328((((($l6 + 632) & 0xFFFFFFFF) + 434) & 0xFFFFFFFF), $t65);
$t66 = __loadI3216U($l3 + 432);
__storeI3216($l6 + 1064, $t66);
} while (false);
$l39 = ($l2) ? 0 : $l8;
$l41 = __add64($l40, 1);
$t67 = __loadI32($l6 + 1104);
$l42 = ($l40 & 0xFFFFFFFF);
F687::run(($l6 + 608) & 0xFFFFFFFF, ($t67 + (__mul32($l42, 24))) & 0xFFFFFFFF, 47);
$l13 = 0;
__storeI64($l27, 0);
__storeI64($l27 + 8, 0);
__storeI32($l27 + 16, 0);
__storeI64($l26, 0);
__storeI64($l26 + 8, 0);
__storeI32($l26 + 16, 0);
__storeI32($l6 + 584, 309776);
__storeI32($l6 + 560, 309776);
$t68 = __loadI64($l6 + 616);
$l43 = $t68;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t69 = ($l16 === $l43);
if ($t69) { break 3; }
$t70 = __loadI32($l6 + 608);
F64::run(($l6 + 536) & 0xFFFFFFFF, ($t70 + (__mul32((($l16 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l44 = __add64($l16, 1);
$l3 = 0;
$t71 = __loadI64($l6 + 544);
$l45 = $t71;
$l8 = $l45;
$l11 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t72 = ($l8 !== 0);
if ($t72) { break 1; }
$t73 = __loadI32($l6 + 536);
$t74 = __loadI64($l6 + 552);
F69::run($t73, $l45, $t74);
$l16 = $l44;
continue 3;
} while (false);
$t75 = __loadI32($l6 + 536);
$l2 = ($t75 + $l3) & 0xFFFFFFFF;
F60::run(($l6 + 240) & 0xFFFFFFFF, $l2);
__storeI64($l6 + 504, 0);
__storeI64($l6 + 496, 4);
__storeI32($l6 + 492, 0);
__storeI32($l6 + 488, 302591);
$t76 = __loadI64($l6 + 256);
$l14 = $t76;
__storeI64($l6 + 528, $l14);
$t77 = __loadI64($l6 + 248);
__storeI64($l6 + 520, $t77);
$t78 = __loadI64($l6 + 240);
__storeI64($l6 + 512, $t78);
do {
do {
$t79 = F165::run(($l6 + 512) & 0xFFFFFFFF, ($l6 + 488) & 0xFFFFFFFF);
$t80 = (($t79 & 1) === 0);
if ($t80) { break 1; }
__storeI64($l6 + 480, 0);
__storeI64($l6 + 472, 1);
__storeI32($l6 + 468, 0);
__storeI32($l6 + 464, 302356);
$t81 = F76::run($l2, ($l6 + 464) & 0xFFFFFFFF);
$t82 = (($t81 & 1) === 0);
if ($t82) { break 1; }
do {
$t83 = ($l14 < 1);
if ($t83) { break 1; }
F61::run(($l6 + 512) & 0xFFFFFFFF);
} while (false);
do {
$t84 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l14 = $t84;
$t85 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l14 = (($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $t85;
$l13 = __add64($l14, -1);
$t86 = __ltu64($l14, $l13);
if ($t86) { break 1; }
F78::run(($l6 + 120) & 0xFFFFFFFF, $l2, 4, $l13);
$t87 = __loadI64($l6 + 136);
__storeI64($l6 + 456, $t87);
$t88 = __loadI64($l6 + 128);
__storeI64($l6 + 448, $t88);
$t89 = __loadI64($l6 + 120);
__storeI64($l6 + 440, $t89);
F59::run(($l6 + 96) & 0xFFFFFFFF, ($l6 + 440) & 0xFFFFFFFF);
$t90 = __loadI64($l6 + 112);
$l14 = $t90;
$t91 = __loadI64($l6 + 104);
$l13 = $t91;
$t92 = __loadI32($l6 + 100);
$l2 = $t92;
$t93 = __loadI32($l6 + 96);
$l18 = $t93;
do {
$t94 = __loadI64($l6 + 456);
$t95 = ($t94 < 1);
if ($t95) { break 1; }
F61::run(($l6 + 440) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 432, $l14);
__storeI64($l6 + 424, $l13);
__storeI32($l6 + 420, $l2);
__storeI32($l6 + 416, $l18);
F699::run(($l6 + 72) & 0xFFFFFFFF, ($l6 + 416) & 0xFFFFFFFF);
$t96 = __loadI64($l6 + 88);
$l13 = $t96;
$t97 = __loadI64($l6 + 80);
$l14 = $t97;
$t98 = __loadI32($l6 + 76);
$l2 = $t98;
$t99 = __loadI32($l6 + 72);
$l18 = $t99;
do {
$t100 = __loadI64($l6 + 432);
$t101 = ($t100 < 1);
if ($t101) { break 1; }
F61::run(($l6 + 416) & 0xFFFFFFFF);
} while (false);
do {
$t102 = ($l11 < 1);
if ($t102) { break 1; }
F61::run($l25);
} while (false);
__storeI64($l6 + 1056, $l13);
__storeI64($l6 + 1048, $l14);
__storeI32($l6 + 1044, $l2);
__storeI32($l6 + 1040, $l18);
$l11 = $l13;
break 3;
} while (false);
F38::run(2076831320, 115);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l6 + 408, 0);
__storeI64($l6 + 400, 9);
__storeI32($l6 + 396, 0);
__storeI32($l6 + 392, 302483);
do {
$t103 = F210::run(($l6 + 512) & 0xFFFFFFFF, ($l6 + 392) & 0xFFFFFFFF);
$t104 = (($t103 & 1) === 0);
if ($t104) { break 1; }
do {
$t105 = __loadI64($l6 + 528);
$t106 = ($t105 < 1);
if ($t106) { break 1; }
F61::run(($l6 + 512) & 0xFFFFFFFF);
} while (false);
$t107 = __loadI64($l2 + 16);
$l14 = $t107;
__storeI64($l6 + 336, $l14);
$t108 = __loadI64($l2 + 8);
__storeI64($l6 + 328, $t108);
$t109 = __loadI64($l2);
__storeI64($l6 + 320, $t109);
do {
do {
$t110 = ($l14 > 0);
if ($t110) { break 1; }
$t111 = ($l14 !== -5764607523034234880);
if ($t111) { break 2; }
} while (false);
F179::run(($l6 + 320) & 0xFFFFFFFF);
} while (false);
do {
$t112 = __loadI64($l6 + 1088);
$t113 = ($t112 < 1);
if ($t113) { break 1; }
F61::run($l12);
} while (false);
$t114 = __loadI64($l6 + 336);
__storeI64($l12 + 16, $t114);
$t115 = __loadI64($l6 + 328);
__storeI64($l12 + 8, $t115);
$t116 = __loadI64($l6 + 320);
__storeI64($l12, $t116);
break 2;
} while (false);
do {
$t117 = F1621::run(($l6 + 512) & 0xFFFFFFFF);
$l14 = $t117;
$t118 = (($l14 & 255) !== 1);
if ($t118) { break 1; }
$l2 = (($l14 & 0xFFFFFFFF)) >> (8 & 31);
do {
$t119 = __loadI64($l6 + 528);
$t120 = ($t119 < 1);
if ($t120) { break 1; }
F61::run(($l6 + 512) & 0xFFFFFFFF);
} while (false);
__storeI3216($l6 + 1064, $l2);
__storeI328((((($l6 + 632) & 0xFFFFFFFF) + 434) & 0xFFFFFFFF), $l2 >> (16 & 31));
break 2;
} while (false);
do {
do {
do {
$t121 = F67::run($l2, $l5);
$l14 = $t121;
$t122 = (($l14 & 255) === 1);
if ($t122) { break 1; }
$l18 = 1;
$t123 = __loadI64($l6 + 528);
$l14 = $t123;
$t124 = __loadI64($l6 + 520);
$l46 = (int)(($l14 < -6917529027641081856));
$t125 = ((($l46) ? ((__shru64($l14, 56)) & 31) : $t124) === 4);
if ($t125) { break 2; }
break 3;
} while (false);
$l2 = ((__shru64($l14, 8)) & 0xFFFFFFFF);
do {
$t126 = __loadI64($l6 + 528);
$t127 = ($t126 < 1);
if ($t127) { break 1; }
F61::run(($l6 + 512) & 0xFFFFFFFF);
} while (false);
__storeI32($l1, $l2);
break 3;
} while (false);
$t128 = __loadI32($l6 + 512);
$t129 = __loadI32((($l46) ? (($l6 + 512) & 0xFFFFFFFF) : $t128));
$l18 = (int)(($t129 !== 1701736302));
} while (false);
do {
$t130 = ($l14 < 1);
if ($t130) { break 1; }
F61::run(($l6 + 512) & 0xFFFFFFFF);
} while (false);
$t131 = ($l18 === 0);
if ($t131) { break 1; }
$t132 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l14 = $t132;
$t133 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l14 < -6917529027641081856));
$l15 = ($l18) ? ((__shru64($l14, 56)) & 31) : $t133;
$t134 = __loadI32($l2);
$l2 = ($l18) ? $l2 : $t134;
do {
do {
do {
$t135 = (((int)(($l16 === 0))) === 0);
if ($t135) { break 1; }
$t136 = __loadI64($l6 + 600);
$l17 = $t136;
$t137 = __loadI64($l6 + 592);
$l14 = $t137;
$t138 = ($l15 === 0);
if ($t138) { break 3; }
$t139 = __loadI32($l6 + 584);
$l18 = $t139;
$t140 = ($l18 === 0);
if ($t140) { break 2; }
$t141 = ($l17 < 1);
if ($t141) { break 2; }
$t142 = __ltu64($l17, $l14);
if ($t142) { break 2; }
$t143 = __ltu64((__sub64($l17, $l14)), $l15);
if ($t143) { break 2; }
do {
$l46 = ($l15 & 0xFFFFFFFF);
$t144 = ($l46 === 0);
if ($t144) { break 1; }
__copy($__bloodpdfEngineM, ($l18 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l2, $l46);
} while (false);
$l14 = __add64($l14, $l15);
__storeI64($l6 + 592, $l14);
break 3;
} while (false);
$t145 = __loadI64($l6 + 576);
$l17 = $t145;
$t146 = __loadI64($l6 + 568);
$l14 = $t146;
do {
$t147 = ($l15 === 0);
if ($t147) { break 1; }
do {
$t148 = __loadI32($l6 + 560);
$l18 = $t148;
$t149 = ($l18 === 0);
if ($t149) { break 1; }
$t150 = ($l17 < 1);
if ($t150) { break 1; }
$t151 = __ltu64($l17, $l14);
if ($t151) { break 1; }
$t152 = __ltu64((__sub64($l17, $l14)), $l15);
if ($t152) { break 1; }
do {
$l46 = ($l15 & 0xFFFFFFFF);
$t153 = ($l46 === 0);
if ($t153) { break 1; }
__copy($__bloodpdfEngineM, ($l18 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l2, $l46);
} while (false);
$l14 = __add64($l14, $l15);
__storeI64($l6 + 568, $l14);
break 2;
} while (false);
__storeI64($l6 + 1288, $l17);
__storeI64($l6 + 1280, $l14);
$t154 = __loadI32($l6 + 564);
__storeI32($l6 + 1276, $t154);
__storeI32($l6 + 1272, $l18);
F265::run(($l6 + 216) & 0xFFFFFFFF, $l34, $l2, $l15, 4153662641);
$t155 = __loadI64($l6 + 232);
$l17 = $t155;
__storeI64($l6 + 576, $l17);
$t156 = __loadI64($l6 + 224);
$l14 = $t156;
__storeI64($l6 + 568, $l14);
$t157 = __loadI64($l6 + 216);
__storeI64($l6 + 560, $t157);
} while (false);
do {
$t158 = ($l17 < 1);
if ($t158) { break 1; }
$t159 = !__ltu64($l14, $l17);
if ($t159) { break 1; }
$t160 = __loadI32($l6 + 560);
__storeI328((($t160 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
__storeI64($l6 + 568, __add64($l14, 1));
break 4;
} while (false);
__storeI64($l6 + 1264, $l17);
__storeI64($l6 + 1256, $l14);
$t161 = __loadI64($l6 + 560);
__storeI64($l6 + 1248, $t161);
F301::run(($l6 + 192) & 0xFFFFFFFF, $l33, 306681, 1, 4153662641);
$t162 = __loadI64($l6 + 208);
__storeI64($l6 + 576, $t162);
$t163 = __loadI64($l6 + 200);
__storeI64($l6 + 568, $t163);
$t164 = __loadI64($l6 + 192);
__storeI64($l6 + 560, $t164);
break 3;
} while (false);
__storeI64($l6 + 1240, $l17);
__storeI64($l6 + 1232, $l14);
$t165 = __loadI32($l6 + 588);
__storeI32($l6 + 1228, $t165);
__storeI32($l6 + 1224, $l18);
F265::run(($l6 + 168) & 0xFFFFFFFF, $l32, $l2, $l15, 4153662641);
$t166 = __loadI64($l6 + 184);
$l17 = $t166;
__storeI64($l6 + 600, $l17);
$t167 = __loadI64($l6 + 176);
$l14 = $t167;
__storeI64($l6 + 592, $l14);
$t168 = __loadI64($l6 + 168);
__storeI64($l6 + 584, $t168);
} while (false);
do {
$t169 = ($l17 < 1);
if ($t169) { break 1; }
$t170 = !__ltu64($l14, $l17);
if ($t170) { break 1; }
$t171 = __loadI32($l6 + 584);
__storeI328((($t171 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
__storeI64($l6 + 592, __add64($l14, 1));
break 2;
} while (false);
__storeI64($l6 + 1216, $l17);
__storeI64($l6 + 1208, $l14);
$t172 = __loadI64($l6 + 584);
__storeI64($l6 + 1200, $t172);
F301::run(($l6 + 144) & 0xFFFFFFFF, $l31, 306681, 1, 4153662641);
$t173 = __loadI64($l6 + 160);
__storeI64($l6 + 600, $t173);
$t174 = __loadI64($l6 + 152);
__storeI64($l6 + 592, $t174);
$t175 = __loadI64($l6 + 144);
__storeI64($l6 + 584, $t175);
} while (false);
$l8 = __add64($l8, -1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
F849::run($l19, $l20, $l21);
break 3;
} while (false);
$t176 = __loadI32($l6 + 608);
$t177 = __loadI64($l6 + 624);
F69::run($t176, $l43, $t177);
do {
do {
$t178 = __loadI64($l6 + 600);
$l8 = $t178;
$t179 = __loadI64($l6 + 592);
$t180 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t179) === 0);
if ($t180) { break 1; }
F1619::run(($l6 + 264) & 0xFFFFFFFF, ($l6 + 584) & 0xFFFFFFFF, $l4);
do {
$t181 = __loadI64($l6 + 600);
$t182 = ($t181 < 1);
if ($t182) { break 1; }
F61::run(($l6 + 584) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l29, ($l6 + 264) & 0xFFFFFFFF, 48);
break 2;
} while (false);
$t183 = ($l8 < 1);
if ($t183) { break 1; }
F61::run(($l6 + 584) & 0xFFFFFFFF);
} while (false);
do {
do {
$t184 = __loadI64($l6 + 576);
$l8 = $t184;
$t185 = __loadI64($l6 + 568);
$t186 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t185) === 0);
if ($t186) { break 1; }
F1620::run(($l6 + 264) & 0xFFFFFFFF, ($l6 + 560) & 0xFFFFFFFF, $l4);
do {
$t187 = __loadI64($l6 + 576);
$t188 = ($t187 < 1);
if ($t188) { break 1; }
F61::run(($l6 + 560) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l28, ($l6 + 264) & 0xFFFFFFFF, 56);
break 2;
} while (false);
$t189 = ($l8 < 1);
if ($t189) { break 1; }
F61::run(($l6 + 560) & 0xFFFFFFFF);
} while (false);
do {
$t190 = __ltu64($l40, $l38);
if ($t190) { break 1; }
F68::run(($l6 + 56) & 0xFFFFFFFF, $l37, $l40, $l38, 472, 4153662641);
$t191 = __loadI32($l6 + 56);
$l37 = $t191;
$t192 = __loadI64($l6 + 64);
$l38 = $t192;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l38);
__storeI32($l0, $l37);
} while (false);
__copy($__bloodpdfEngineM, ($l37 + (__mul32($l42, 472))) & 0xFFFFFFFF, ($l6 + 632) & 0xFFFFFFFF, 472);
__storeI64($l0 + 8, $l41);
$l40 = $l41;
continue 1;
}
} while (false);
$t193 = __loadI32($l6 + 1104);
$t194 = __loadI64($l6 + 1120);
F69::run($t193, $l7, $t194);
$__bloodpdfEngineG0 = ($l6 + 1296) & 0xFFFFFFFF;
}
}
