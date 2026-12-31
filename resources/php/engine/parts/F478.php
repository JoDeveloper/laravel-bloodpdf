<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F478 {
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
$l6 = ($__bloodpdfEngineG0 - 2512) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = __loadI64($l0 + 8);
$l7 = $t0;
__fill($__bloodpdfEngineM, ($l6 + 1648) & 0xFFFFFFFF, 0, 128);
__storeI328($l6 + 1647, 0);
$l8 = $l2;
$l9 = 0;
do {
$t1 = __loadI64($l1 + 152);
$l10 = $t1;
$l11 = (int)(($l10 === 0));
$t2 = $l11;
if ($t2) { break 1; }
$t3 = F721::run($l10, 1, 1422330935);
$l9 = ($t3 & 0xFFFFFFFF);
$t4 = __loadI64($l1 + 152);
$l10 = $t4;
$l8 = (__ltu64($l2, $l10)) ? $l10 : $l2;
} while (false);
$l12 = ($l0 + 24) & 0xFFFFFFFF;
$l13 = ((($l6 + 2184) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ((($l6 + 2240) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l15 = ((($l6 + 2272) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l16 = ((($l6 + 2328) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = ((($l6 + 2384) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = (($l6 + 2304) & 0xFFFFFFFF) | 2;
$l19 = (($l6 + 2304) & 0xFFFFFFFF) | 1;
$l20 = ((($l6 + 1296) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = ((($l6 + 1216) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l22 = ((($l6 + 1560) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l23 = ($l6 + 1404) & 0xFFFFFFFF;
$l24 = ($l6 + 1400) & 0xFFFFFFFF;
$l25 = ($l6 + 1380) & 0xFFFFFFFF;
$l26 = ($l6 + 1376) & 0xFFFFFFFF;
$l27 = ((($l6 + 1328) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF;
$l28 = ((($l6 + 1328) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l29 = (($l6 + 1440) & 0xFFFFFFFF) | 4;
$l30 = 0;
$l31 = 0;
$l32 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l33 = $l2;
$t5 = ($l33 === $l8);
if ($t5) { break 1; }
$t6 = __loadI64($l1 + 152);
$l10 = $t6;
$t7 = __ltu64($l33, $l10);
if ($t7) { break 2; }
F41::run(711165467, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t8 = $l11;
if ($t8) { break 1; }
F70::run($l9);
} while (false);
F440::run(($l6 + 1648) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
$t9 = (($l32 & 1) === 0);
if ($t9) { break 1; }
__fill($__bloodpdfEngineM, ($l6 + 2384) & 0xFFFFFFFF, 0, 128);
$t10 = __loadI64($l0 + 8);
$l10 = $t10;
$l34 = ((__mul32((($l10 & 0xFFFFFFFF)), 112)) + 4294967184) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = !__ltu64($l7, $l10);
if ($t11) { break 2; }
$l10 = __add64($l10, -1);
$t12 = __loadI64($l0 + 8);
$l35 = $t12;
$t13 = !__ltu64($l10, $l35);
if ($t13) { break 4; }
$t14 = __loadI32($l0);
$l36 = $t14;
$l37 = ($l36 + $l34) & 0xFFFFFFFF;
$t15 = __loadI32((($l37 + 96) & 0xFFFFFFFF));
$l1 = $t15;
do {
do {
$t16 = __loadI64((($l37 + 16) & 0xFFFFFFFF));
$l33 = $t16;
$t17 = __loadI64((($l37 + 8) & 0xFFFFFFFF));
$l38 = (int)(($l33 < -6917529027641081856));
$t18 = ((($l38) ? ((__shru64($l33, 56)) & 31) : $t17) !== 2);
if ($t18) { break 1; }
$t19 = __loadI32($l37);
$t20 = __loadI3216U((($l38) ? $l37 : $t19));
$t21 = ($t20 !== 21076);
if ($t21) { break 1; }
F582::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 2384) & 0xFFFFFFFF, $l1);
$t22 = __loadI64($l6 + 8);
$l33 = $t22;
$l37 = ((((__shru64($l33, 32)) & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF;
do {
$l33 = $l33 & 255;
$t23 = ($l33 === 0);
if ($t23) { break 1; }
$t24 = ($l37 === 0);
if ($t24) { break 8; }
} while (false);
F584::run(($l6 + 2384) & 0xFFFFFFFF, $l1, (($l33 !== 0)) ? $l37 : 1);
break 2;
} while (false);
$t25 = __loadI32((($l37 + 100) & 0xFFFFFFFF));
$t26 = $t25;
if ($t26) { break 1; }
$t27 = !__ltu64($l1, $l35);
if ($t27) { break 7; }
$t28 = __loadI32((($l36 + (__mul32($l1, 112))) & 0xFFFFFFFF) + 96);
F582::run(($l6 + 24) & 0xFFFFFFFF, ($l6 + 2384) & 0xFFFFFFFF, $t28);
$t29 = __loadI64($l6 + 24);
$l33 = $t29;
$l37 = ((((__shru64($l33, 32)) & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF;
do {
$l33 = $l33 & 255;
$t30 = ($l33 === 0);
if ($t30) { break 1; }
$t31 = ($l37 === 0);
if ($t31) { break 9; }
} while (false);
$l37 = (($l33 !== 0)) ? $l37 : 1;
do {
$t32 = __loadI64($l0 + 16);
$t33 = ($t32 !== 0);
if ($t33) { break 1; }
__storeI64($l6 + 2328, 0);
__storeI64($l6 + 2344, 0);
__storeI64($l6 + 2336, $l35);
__storeI32($l6 + 2328, $l36);
F1828::run(($l6 + 2328) & 0xFFFFFFFF, $l35, $l35);
$t34 = __loadI32($l6 + 2328);
$l36 = $t34;
__storeI32($l0, $l36);
$t35 = __loadI64($l6 + 2336);
__storeI64($l0 + 8, $t35);
$t36 = __loadI64($l6 + 2344);
__storeI64($l0 + 16, $t36);
} while (false);
__storeI32((((($l36 + $l34) & 0xFFFFFFFF) + 100) & 0xFFFFFFFF), $l37);
} while (false);
$l34 = ($l34 + 4294967184) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F451::run(($l6 + 2384) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 2512) & 0xFFFFFFFF;
return;
} while (false);
F41::run(447605228, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(447605228, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(447605228, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(447605228, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t37 = __loadI32($l1 + 144);
$l34 = $t37;
$l39 = ($l33 & 0xFFFFFFFF);
$l36 = __mul32($l39, 28);
$l37 = ($l34 + $l36) & 0xFFFFFFFF;
$t38 = __loadI328U($l37 + 27);
$l40 = $t38;
$t39 = __loadI328U($l37 + 26);
$l38 = $t39;
$t40 = __loadI32($l37);
$l41 = $t40;
$t41 = __loadI3216U($l37 + 24);
$l42 = $t41;
do {
$t42 = __loadI64($l1 + 160);
$t43 = ($t42 !== 0);
if ($t43) { break 1; }
__storeI64($l6 + 1944, 0);
__storeI64($l6 + 1960, 0);
__storeI64($l6 + 1952, $l10);
__storeI32($l6 + 1944, $l34);
F583::run(($l6 + 1944) & 0xFFFFFFFF, $l10, $l10, 1422330935);
$t44 = __loadI32($l6 + 1944);
$l34 = $t44;
__storeI32($l1 + 144, $l34);
$t45 = __loadI64($l6 + 1952);
__storeI64($l1 + 152, $t45);
$t46 = __loadI64($l6 + 1960);
__storeI64($l1 + 160, $t46);
} while (false);
$l2 = __add64($l33, 1);
__storeI32((($l34 + $l36) & 0xFFFFFFFF) + 20, 0);
do {
$l37 = $l38 & 255;
$t47 = $l37;
if ($t47) { break 1; }
$t48 = __loadI32($l1 + 144);
$l37 = $t48;
do {
$t49 = __loadI64($l1 + 160);
$t50 = ($t49 !== 0);
if ($t50) { break 1; }
__storeI64($l6 + 1920, 0);
__storeI64($l6 + 1936, 0);
__storeI32($l6 + 1920, $l37);
$t51 = __loadI64($l1 + 152);
$l10 = $t51;
__storeI64($l6 + 1928, $l10);
F583::run(($l6 + 1920) & 0xFFFFFFFF, $l10, $l10, 1422330935);
$t52 = __loadI32($l6 + 1920);
$l37 = $t52;
__storeI32($l1 + 144, $l37);
$t53 = __loadI64($l6 + 1928);
__storeI64($l1 + 152, $t53);
$t54 = __loadI64($l6 + 1936);
__storeI64($l1 + 160, $t54);
} while (false);
__storeI32((($l37 + $l36) & 0xFFFFFFFF) + 20, 1);
continue 2;
} while (false);
$l35 = $l42;
$l10 = $l41;
$t55 = ($l37 === 3);
if ($t55) { continue 1; }
$t56 = !__ltu64($l10, $l33);
if ($t56) { continue 1; }
$t57 = __loadI32($l1 + 144);
$l34 = ($t57 + (__mul32($l41, 28))) & 0xFFFFFFFF;
$t58 = __loadI32($l34 + 20);
$l38 = $t58;
$t59 = ($l38 === 0);
if ($t59) { continue 1; }
$t60 = __loadI64($l0 + 8);
$l43 = $t60;
$l44 = $l38;
$t61 = !__ltu64($l44, $l43);
if ($t61) { continue 1; }
do {
$l45 = $l40 & 1;
$t62 = ($l45 === 0);
if ($t62) { break 1; }
$t63 = __loadI328U($l34 + 27);
$t64 = $t63;
if ($t64) { continue 2; }
} while (false);
$l46 = 0;
do {
$t65 = !__ltu64($l33, $l5);
if ($t65) { break 1; }
$t66 = __loadI6432U((($l4 + (($l39 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l46 = $t66;
} while (false);
do {
$t67 = __loadI64($l3 + 264);
$l47 = $t67;
$l48 = (int)(!__ltu64($l46, $l47));
$t68 = $l48;
if ($t68) { break 1; }
$t69 = __loadI32($l3 + 256);
$l34 = ($t69 + (__mul32((($l46 & 0xFFFFFFFF)), 2936))) & 0xFFFFFFFF;
$t70 = __loadI328U($l34 + 2851);
$t71 = ($t70 === 20);
if ($t71) { continue 2; }
$t72 = __loadI64($l34 + 2488);
$l49 = $t72;
$t73 = __loadI64($l34 + 2480);
$t74 = (((($l49 < -6917529027641081856)) ? ((__shru64($l49, 56)) & 31) : $t73) !== 0);
if ($t74) { continue 2; }
$t75 = __loadI328U($l34 + 2852);
$t76 = ($t75 !== 3);
if ($t76) { break 1; }
$l50 = 0;
__storeI64($l6 + 1184, 0);
__storeI64($l6 + 1176, 4);
$l51 = 0;
__storeI32($l6 + 1172, 0);
__storeI32($l6 + 1168, 270881);
F157::run(($l6 + 776) & 0xFFFFFFFF, $l1, $l39, ($l6 + 1168) & 0xFFFFFFFF);
$l34 = 309776;
$l49 = 0;
do {
$t77 = __loadI328U($l6 + 776);
$t78 = ($t77 !== 1);
if ($t78) { break 1; }
$t79 = __loadI64($l6 + 800);
$l49 = $t79;
$t80 = __loadI64($l6 + 792);
$l50 = $t80;
$t81 = __loadI32($l6 + 788);
$l51 = $t81;
$t82 = __loadI32($l6 + 784);
$l34 = $t82;
} while (false);
__storeI64($l6 + 1632, $l49);
__storeI64($l6 + 1624, $l50);
__storeI32($l6 + 1620, $l51);
__storeI32($l6 + 1616, $l34);
__storeI64($l6 + 1160, 0);
__storeI64($l6 + 1152, 6);
__storeI32($l6 + 1148, 0);
__storeI32($l6 + 1144, 266691);
do {
$t83 = F545::run($l1, $l39, ($l6 + 1144) & 0xFFFFFFFF);
$t84 = (($t83 & 1) === 0);
if ($t84) { break 1; }
$t85 = ($l49 < 1);
if ($t85) { continue 3; }
F61::run(($l6 + 1616) & 0xFFFFFFFF);
continue 3;
} while (false);
__storeI64($l6 + 1136, 0);
__storeI64($l6 + 1128, 6);
__storeI32($l6 + 1124, 0);
__storeI32($l6 + 1120, 266292);
do {
$t86 = F545::run($l1, $l39, ($l6 + 1120) & 0xFFFFFFFF);
$t87 = (($t86 & 1) === 0);
if ($t87) { break 1; }
$t88 = ($l49 < 1);
if ($t88) { continue 3; }
F61::run(($l6 + 1616) & 0xFFFFFFFF);
continue 3;
} while (false);
do {
do {
$l52 = (int)(($l49 < -6917529027641081856));
$l50 = ($l52) ? ((__shru64($l49, 56)) & 31) : $l50;
$t89 = ($l50 === 11);
if ($t89) { break 1; }
$l51 = 0;
$t90 = ($l50 !== 6);
if ($t90) { break 2; }
$t91 = F20::run(($l52) ? (($l6 + 1616) & 0xFFFFFFFF) : $l34, 266428, 6);
$t92 = $t91;
if ($t92) { break 2; }
$t93 = ($l49 < 1);
if ($t93) { continue 4; }
F61::run(($l6 + 1616) & 0xFFFFFFFF);
continue 4;
} while (false);
$t94 = F20::run(($l52) ? (($l6 + 1616) & 0xFFFFFFFF) : $l34, 267092, 11);
$l51 = (int)(($t94 === 0));
} while (false);
do {
$t95 = ($l49 < 1);
if ($t95) { break 1; }
F61::run(($l6 + 1616) & 0xFFFFFFFF);
} while (false);
$t96 = $l51;
if ($t96) { continue 2; }
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t97 = __loadI32($l0);
$l51 = $t97;
$l34 = ($l51 + (__mul32($l38, 112))) & 0xFFFFFFFF;
$t98 = __loadI64($l34 + 16);
$l49 = $t98;
$t99 = __loadI64($l34 + 8);
$l52 = (int)(($l49 < -6917529027641081856));
$t100 = ((($l52) ? ((__shru64($l49, 56)) & 31) : $t99) !== 3);
if ($t100) { break 1; }
$t101 = __loadI32($l34);
$t102 = F20::run(($l52) ? $l34 : $t101, 268388, 3);
$t103 = $t102;
if ($t103) { break 1; }
$l38 = ($l38 + 1) & 0xFFFFFFFF;
$t104 = ($l38 === 0);
if ($t104) { break 2; }
$l44 = $l38;
} while (false);
$t105 = !__ltu64($l44, $l43);
if ($t105) { break 2; }
$l53 = ($l51 + (__mul32($l38, 112))) & 0xFFFFFFFF;
$t106 = __loadI328U($l53 + 108);
$l54 = $t106;
do {
do {
$t107 = $l48;
if ($t107) { break 1; }
$t108 = __loadI32($l3 + 256);
$t109 = __loadI328U((($t108 + (__mul32((($l46 & 0xFFFFFFFF)), 2936))) & 0xFFFFFFFF) + 2857);
$l34 = $t109;
do {
$t110 = ($l37 === 2);
if ($t110) { break 1; }
$l55 = (int)(($l34 !== 0));
break 3;
} while (false);
$t111 = $l34;
if ($t111) { continue 10; }
break 9;
} while (false);
$l55 = 0;
$t112 = ($l37 === 2);
if ($t112) { break 8; }
} while (false);
$t113 = __loadI64($l1 + 224);
$t114 = !__ltu64($l35, $t113);
if ($t114) { break 3; }
$t115 = __loadI32($l1 + 216);
$l37 = ($t115 + (__mul32($l42, 24))) & 0xFFFFFFFF;
$t116 = __loadI32($l37);
$t117 = __loadI64($l37 + 16);
$l10 = $t117;
$l34 = (int)(($l10 < -6917529027641081856));
$l56 = ($l34) ? $l37 : $t116;
do {
$t118 = __loadI64($l37 + 8);
$l57 = ($l34) ? ((__shru64($l10, 56)) & 31) : $t118;
$t119 = ($l57 === 0);
if ($t119) { break 1; }
$t120 = __loadI328S($l56);
$t121 = (__s32($t120) <= __s32(4294967231));
if ($t121) { break 5; }
} while (false);
__storeI64($l6 + 1112, 0);
__storeI64($l6 + 1104, 11);
__storeI32($l6 + 1100, 0);
__storeI32($l6 + 1096, 267566);
F157::run(($l6 + 1560) & 0xFFFFFFFF, $l1, $l39, ($l6 + 1096) & 0xFFFFFFFF);
do {
$t122 = __loadI328U($l6 + 1560);
$t123 = ($t122 === 0);
if ($t123) { break 1; }
$t124 = __loadI64($l22 + 16);
__storeI64($l6 + 1608, $t124);
$t125 = __loadI64($l22 + 8);
__storeI64($l6 + 1600, $t125);
$t126 = __loadI64($l22);
__storeI64($l6 + 1592, $t126);
F59::run(($l6 + 592) & 0xFFFFFFFF, ($l6 + 1592) & 0xFFFFFFFF);
$t127 = __loadI64($l6 + 608);
$l10 = $t127;
$t128 = __loadI64($l6 + 600);
$l35 = $t128;
$t129 = __loadI32($l6 + 596);
$l37 = $t129;
$t130 = __loadI32($l6 + 592);
$l34 = $t130;
do {
$t131 = __loadI64($l6 + 1608);
$t132 = ($t131 < 1);
if ($t132) { break 1; }
F61::run(($l6 + 1592) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 1080, $l35);
__storeI32($l6 + 1076, $l37);
__storeI32($l6 + 1072, $l34);
__storeI64($l6 + 1064, 0);
__storeI64($l6 + 1056, 4);
__storeI32($l6 + 1052, 0);
__storeI32($l6 + 1048, 269902);
__storeI64($l6 + 1088, $l10);
$t133 = F674::run(($l6 + 1072) & 0xFFFFFFFF, ($l6 + 1048) & 0xFFFFFFFF);
$l37 = $t133;
do {
$t134 = ($l10 < 1);
if ($t134) { break 1; }
F61::run(($l6 + 1072) & 0xFFFFFFFF);
} while (false);
$t135 = $l37 & 1;
if ($t135) { continue 9; }
} while (false);
__storeI64($l6 + 1040, 0);
__storeI64($l6 + 1032, 4);
__storeI32($l6 + 1028, 0);
__storeI32($l6 + 1024, 269538);
F157::run(($l6 + 744) & 0xFFFFFFFF, $l1, $l39, ($l6 + 1024) & 0xFFFFFFFF);
$t136 = __loadI328U($l6 + 744);
$t137 = $t136;
if ($t137) { break 5; }
$l10 = 0;
__storeI64($l6 + 1016, 0);
__storeI64($l6 + 1008, 8);
$l37 = 0;
__storeI32($l6 + 1004, 0);
__storeI32($l6 + 1000, 269534);
F157::run(($l6 + 712) & 0xFFFFFFFF, $l1, $l39, ($l6 + 1000) & 0xFFFFFFFF);
$l34 = 309776;
$l35 = 0;
$t138 = __loadI328U($l6 + 712);
$t139 = ($t138 === 0);
if ($t139) { break 6; }
$t140 = __loadI64($l6 + 736);
$l35 = $t140;
$t141 = __loadI64($l6 + 728);
$l10 = $t141;
$t142 = __loadI32($l6 + 724);
$l37 = $t142;
$t143 = __loadI32($l6 + 720);
$l34 = $t143;
break 6;
} while (false);
F38::run(711165467, 192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(711165467, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(711165467, 318);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(711165467, 318);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t144 = __loadI64($l6 + 768);
$l35 = $t144;
$t145 = __loadI64($l6 + 760);
$l10 = $t145;
$t146 = __loadI32($l6 + 756);
$l37 = $t146;
$t147 = __loadI32($l6 + 752);
$l34 = $t147;
} while (false);
__storeI64($l6 + 992, $l35);
__storeI64($l6 + 984, $l10);
__storeI32($l6 + 980, $l37);
__storeI32($l6 + 976, $l34);
F59::run(($l6 + 568) & 0xFFFFFFFF, ($l6 + 976) & 0xFFFFFFFF);
$t148 = __loadI64($l6 + 584);
$l58 = $t148;
__storeI64($l6 + 1552, $l58);
$t149 = __loadI64($l6 + 576);
$l59 = $t149;
__storeI64($l6 + 1544, $l59);
$t150 = __loadI64($l6 + 568);
__storeI64($l6 + 1536, $t150);
do {
$t151 = __loadI64($l6 + 992);
$t152 = ($t151 < 1);
if ($t152) { break 1; }
F61::run(($l6 + 976) & 0xFFFFFFFF);
} while (false);
do {
$l60 = (int)(($l57 !== 4));
$t153 = $l60;
if ($t153) { break 1; }
$t154 = __loadI32($l56);
$t155 = ($t154 !== 1819112552);
if ($t155) { break 1; }
do {
$t156 = __loadI64($l0 + 40);
$t157 = ($t156 < 1);
if ($t157) { break 1; }
F61::run($l12);
} while (false);
$t158 = __loadI64($l6 + 1552);
__storeI64($l12 + 16, $t158);
$t159 = __loadI64($l6 + 1544);
__storeI64($l12 + 8, $t159);
$t160 = __loadI64($l6 + 1536);
__storeI64($l12, $t160);
$t161 = __loadI32($l1 + 144);
$l37 = $t161;
do {
$t162 = __loadI64($l1 + 160);
$t163 = ($t162 !== 0);
if ($t163) { break 1; }
__storeI64($l6 + 1848, 0);
__storeI64($l6 + 1864, 0);
__storeI32($l6 + 1848, $l37);
$t164 = __loadI64($l1 + 152);
$l10 = $t164;
__storeI64($l6 + 1856, $l10);
F583::run(($l6 + 1848) & 0xFFFFFFFF, $l10, $l10, 1422330935);
$t165 = __loadI32($l6 + 1848);
$l37 = $t165;
__storeI32($l1 + 144, $l37);
$t166 = __loadI64($l6 + 1856);
__storeI64($l1 + 152, $t166);
$t167 = __loadI64($l6 + 1864);
__storeI64($l1 + 160, $t167);
} while (false);
__storeI32((($l37 + $l36) & 0xFFFFFFFF) + 20, $l38);
continue 3;
} while (false);
F1325::run(($l6 + 544) & 0xFFFFFFFF, $l1, $l39, ($l6 + 1648) & 0xFFFFFFFF, ($l6 + 1647) & 0xFFFFFFFF);
$t168 = __loadI64($l6 + 560);
$l61 = $t168;
__storeI64($l6 + 1528, $l61);
$t169 = __loadI64($l6 + 552);
$l62 = $t169;
__storeI64($l6 + 1520, $l62);
$t170 = __loadI64($l6 + 544);
__storeI64($l6 + 1512, $t170);
$l10 = 0;
__storeI64($l6 + 2232, 0);
__storeI64($l6 + 2224, 4);
$l63 = 0;
__storeI32($l6 + 2220, 0);
__storeI32($l6 + 2216, 270881);
F157::run(($l6 + 2328) & 0xFFFFFFFF, $l1, $l39, ($l6 + 2216) & 0xFFFFFFFF);
$l64 = 1;
$l65 = 309776;
do {
do {
do {
$t171 = __loadI328U($l6 + 2328);
$t172 = ($t171 === 0);
if ($t172) { break 1; }
$t173 = __loadI64($l6 + 2352);
$l10 = $t173;
F648::run(($l6 + 2360) & 0xFFFFFFFF, $l16);
do {
$t174 = ($l10 < 1);
if ($t174) { break 1; }
F61::run($l16);
} while (false);
$l10 = 0;
$t175 = __loadI32($l6 + 2360);
$l42 = $t175;
$t176 = __loadI64($l6 + 2368);
$l35 = $t176;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t177 = !__ltu64($l10, $l35);
if ($t177) { break 16; }
$l37 = ($l42 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t178 = ($l35 !== $l10);
if ($t178) { break 1; }
$l49 = $l35;
$l10 = $l49;
break 2;
} while (false);
$t179 = __loadI328U($l37);
$l34 = $t179;
$t180 = ($l34 === 32);
if ($t180) { break 2; }
$t181 = ($l34 === 9);
if ($t181) { break 2; }
$t182 = ($l34 === 10);
if ($t182) { break 2; }
$t183 = ($l34 === 13);
if ($t183) { break 2; }
$l49 = $l10;
} while (false);
$l44 = (__ltu64($l35, $l49)) ? $l49 : $l35;
$l48 = ($l49 & 0xFFFFFFFF);
$l34 = ($l42 + $l48) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t184 = ($l44 !== $l10);
if ($t184) { break 1; }
$l10 = $l35;
break 5;
} while (false);
$t185 = __loadI328U($l34);
$l37 = $t185;
$t186 = ($l37 === 32);
if ($t186) { break 4; }
$t187 = ($l37 === 9);
if ($t187) { break 4; }
$t188 = ($l37 === 10);
if ($t188) { break 4; }
$t189 = ($l37 === 13);
if ($t189) { break 4; }
$l34 = ($l34 + 1) & 0xFFFFFFFF;
$l10 = __add64($l10, 1);
continue 1;
}
} while (false);
$l37 = ($l37 + 1) & 0xFFFFFFFF;
$l10 = __add64($l10, 1);
continue 1;
}
} while (false);
$t190 = !__ltu64($l49, $l10);
if ($t190) { continue 1; }
F1829::run(($l6 + 2384) & 0xFFFFFFFF, ($l42 + $l48) & 0xFFFFFFFF, __sub64($l10, $l49));
do {
do {
$t191 = __loadI328U($l6 + 2384);
$t192 = ($t191 === 0);
if ($t192) { break 1; }
$l44 = 0;
$l37 = 0;
$l34 = 309776;
$l49 = 0;
break 2;
} while (false);
$t193 = __loadI64($l6 + 2408);
$l49 = $t193;
$t194 = __loadI64($l6 + 2400);
$l44 = $t194;
$t195 = __loadI32($l6 + 2396);
$l37 = $t195;
$t196 = __loadI32($l6 + 2392);
$l34 = $t196;
} while (false);
__storeI64($l6 + 2168, $l44);
__storeI32($l6 + 2164, $l37);
__storeI32($l6 + 2160, $l34);
__storeI64($l6 + 2176, $l49);
F60::run(($l6 + 520) & 0xFFFFFFFF, ($l6 + 2160) & 0xFFFFFFFF);
$t197 = __loadI64($l6 + 536);
$l44 = $t197;
$t198 = __loadI64($l6 + 528);
$l50 = $t198;
$t199 = __loadI32($l6 + 524);
$l34 = $t199;
$t200 = __loadI32($l6 + 520);
$l37 = $t200;
do {
$t201 = ($l49 < 1);
if ($t201) { break 1; }
F61::run(($l6 + 2160) & 0xFFFFFFFF);
} while (false);
__storeI32($l6 + 2308, $l34);
__storeI64($l6 + 2320, $l44);
__storeI64($l6 + 2312, $l50);
__storeI32($l6 + 2304, $l37);
$l52 = 0;
do {
$l34 = (int)(($l44 < -6917529027641081856));
$l49 = __add64((($l34) ? ((__shru64($l44, 56)) & 31) : $l50), -3);
$t202 = __ltu64(14, $l49);
if ($t202) { break 1; }
$l48 = ($l34) ? (($l6 + 2304) & 0xFFFFFFFF) : $l37;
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
do {
do {
do {
do {
do {
do {
do {
$t203 = ($l49 & 0xFFFFFFFF);
if ($t203 === 0) { break 4; } elseif ($t203 === 1) { break 2; } elseif ($t203 === 2) { break 6; } elseif ($t203 === 3) { break 9; } elseif ($t203 === 4) { break 3; } elseif ($t203 === 5) { break 5; } elseif ($t203 === 6) { break 7; } elseif ($t203 === 7) { break 8; } elseif ($t203 === 8) { break 44; } elseif ($t203 === 9) { break 1; } elseif ($t203 === 10) { break 32; } elseif ($t203 === 11) { break 44; } elseif ($t203 === 12) { break 15; } elseif ($t203 === 13) { break 44; } elseif ($t203 === 14) { break 14; } else { break 4; }
} while (false);
do {
$t204 = __loadI328U($l48);
$l37 = $t204;
$t205 = ($l37 + 4294967197) & 0xFFFFFFFF;
if ($t205 === 0) { break 21; } elseif ($t205 === 1) { break 37; } else { break 1; }
} while (false);
$t206 = ($l37 !== 112);
if ($t206) { break 43; }
$t207 = F20::run($l48, 267276, 12);
$t208 = $t207;
if ($t208) { break 43; }
do {
$t209 = ($l44 < 1);
if ($t209) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t210 = __loadI64($l6 + 2376);
$t211 = (((int)(($t210 === 0))) === 0);
if ($t211) { break 10; }
break 58;
} while (false);
$t212 = __loadI32($l48);
$l37 = $t212;
$t213 = ($l37 === 1684632167);
if ($t213) { break 16; }
$t214 = ($l37 === 1701080931);
if ($t214) { break 25; }
$t215 = ($l37 === 1701736302);
if ($t215) { break 8; }
$t216 = ($l37 === 1702129518);
if ($t216) { break 33; }
$t217 = ($l37 === 1752457581);
if ($t217) { break 37; }
$t218 = ($l37 === 1802398060);
if ($t218) { break 38; }
$t219 = ($l37 === 1819043171);
if ($t219) { break 21; }
$t220 = ($l37 === 1836216166);
if ($t220) { break 32; }
$t221 = ($l37 === 1852399981);
if ($t221) { break 28; }
$t222 = ($l37 !== 1953720684);
if ($t222) { break 42; }
do {
$t223 = ($l44 < 1);
if ($t223) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$l34 = 273510;
$l35 = 1;
$l48 = 0;
$l10 = 0;
$l65 = 309776;
$t224 = __loadI64($l6 + 2376);
$t225 = ($t224 === 0);
if ($t225) { break 56; }
F70::run($l42);
break 56;
} while (false);
$t226 = __loadI6432U((($l48 + 3) & 0xFFFFFFFF));
$t227 = __loadI6432U($l48);
$l49 = ($t226 << (32 & 63)) | $t227;
$t228 = ($l49 === 7163382462128481639);
if ($t228) { break 38; }
$t229 = ($l49 === 7308325599707427425);
if ($t229) { break 26; }
$t230 = ($l49 === 7453010313246500200);
if ($t230) { break 9; }
$t231 = ($l49 !== 7957695015477600611);
if ($t231) { break 41; }
do {
$t232 = ($l44 < 1);
if ($t232) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$l34 = 267197;
$l35 = 7;
$l48 = 0;
$l10 = 0;
$l65 = 309776;
$t233 = __loadI64($l6 + 2376);
$t234 = ($t233 === 0);
if ($t234) { break 55; }
F70::run($l42);
break 55;
} while (false);
$t235 = __loadI648U((($l34) ? $l19 : (($l37 + 1) & 0xFFFFFFFF)));
$t236 = __loadI648U($l48);
$t237 = __loadI648U((($l34) ? $l18 : (($l37 + 2) & 0xFFFFFFFF)));
$l49 = (($t235 << (8 & 63)) | $t236) | ($t237 << (16 & 63));
$t238 = ($l49 === 6778217);
if ($t238) { break 9; }
$t239 = ($l49 !== 7827314);
if ($t239) { break 40; }
do {
$t240 = ($l44 < 1);
if ($t240) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$l34 = 273411;
$l35 = 2;
$l48 = 0;
$l10 = 0;
$l65 = 309776;
$t241 = __loadI64($l6 + 2376);
$t242 = ($t241 === 0);
if ($t242) { break 54; }
F70::run($l42);
break 54;
} while (false);
$t243 = __loadI64($l48);
$l49 = $t243;
$t244 = ($l49 === 7235440064755757684);
if ($t244) { break 14; }
$t245 = ($l49 === 7310590614127734628);
if ($t245) { break 31; }
$t246 = ($l49 === 7812730931141767783);
if ($t246) { break 19; }
$t247 = ($l49 === 7882834719056030060);
if ($t247) { break 11; }
$t248 = ($l49 !== 8103505641675911026);
if ($t248) { break 38; }
do {
$t249 = ($l44 < 1);
if ($t249) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$l34 = 263061;
$l35 = 5;
$l48 = 0;
$l10 = 0;
$l65 = 309776;
$t250 = __loadI64($l6 + 2376);
$t251 = ($t250 === 0);
if ($t251) { break 53; }
F70::run($l42);
break 53;
} while (false);
$t252 = __loadI6432U((($l34) ? $l19 : (($l37 + 1) & 0xFFFFFFFF)));
$t253 = __loadI6432U($l48);
$l49 = ($t252 << (32 & 63)) | $t253;
$t254 = ($l49 === 7308324465885208948);
if ($t254) { break 11; }
$t255 = ($l49 !== 8103505641910268519);
if ($t255) { break 38; }
do {
$t256 = ($l44 < 1);
if ($t256) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t257 = __loadI64($l6 + 2376);
$t258 = (((int)(($t257 === 0))) === 0);
if ($t258) { break 36; }
break 50;
} while (false);
$t259 = __loadI328U($l48);
$t260 = ($t259 + 4294967184) & 0xFFFFFFFF;
if ($t260 === 0) { break 21; } elseif ($t260 === 1) { break 37; } elseif ($t260 === 2) { break 15; } else { break 37; }
} while (false);
$t261 = __loadI328U($l48);
$l37 = $t261;
$t262 = ($l37 === 110);
if ($t262) { break 23; }
$t263 = ($l37 !== 98);
if ($t263) { break 36; }
$t264 = F20::run($l48, 270103, 10);
$t265 = $t264;
if ($t265) { break 36; }
do {
$t266 = ($l44 < 1);
if ($t266) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$l34 = 270137;
$l35 = 10;
$l48 = 0;
$l10 = 0;
$l65 = 309776;
$t267 = __loadI64($l6 + 2376);
$t268 = (((int)(($t267 === 0))) === 0);
if ($t268) { break 18; }
break 50;
} while (false);
$t269 = __loadI6432U((($l34) ? $l18 : (($l37 + 2) & 0xFFFFFFFF)));
$t270 = __loadI6432U($l48);
$l49 = ($t269 << (32 & 63)) | $t270;
$t271 = ($l49 === 7521981565495240051);
if ($t271) { break 24; }
$t272 = ($l49 !== 7957694959457887602);
if ($t272) { break 35; }
do {
$t273 = ($l44 < 1);
if ($t273) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t274 = __loadI64($l6 + 2376);
$t275 = ($t274 === 0);
if ($t275) { break 45; }
break 44;
} while (false);
do {
$t276 = ($l44 < 1);
if ($t276) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t277 = __loadI64($l6 + 2376);
$t278 = ($t277 === 0);
if ($t278) { break 49; }
} while (false);
F70::run($l42);
break 48;
} while (false);
do {
$t279 = ($l44 < 1);
if ($t279) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
do {
$t280 = __loadI64($l6 + 2376);
$t281 = ($t280 === 0);
if ($t281) { break 1; }
F70::run($l42);
} while (false);
__storeI64($l6 + 2256, 0);
__storeI64($l6 + 2248, 10);
__storeI32($l6 + 2244, 0);
__storeI32($l6 + 2240, 268349);
F157::run(($l6 + 2384) & 0xFFFFFFFF, $l1, $l39, ($l6 + 2240) & 0xFFFFFFFF);
do {
do {
do {
do {
$t282 = __loadI328U($l6 + 2384);
$t283 = ($t282 === 0);
if ($t283) { break 1; }
$t284 = __loadI64($l17 + 16);
__storeI64($l6 + 2288, $t284);
$t285 = __loadI64($l17 + 8);
__storeI64($l6 + 2280, $t285);
$t286 = __loadI64($l17);
__storeI64($l6 + 2272, $t286);
F59::run(($l6 + 496) & 0xFFFFFFFF, ($l6 + 2272) & 0xFFFFFFFF);
$t287 = __loadI64($l6 + 512);
$l35 = $t287;
__storeI64($l6 + 2200, $l35);
$t288 = __loadI64($l6 + 504);
__storeI64($l6 + 2192, $t288);
$t289 = __loadI64($l6 + 496);
__storeI64($l6 + 2184, $t289);
do {
$t290 = __loadI64($l6 + 2288);
$t291 = ($t290 < 1);
if ($t291) { break 1; }
F61::run(($l6 + 2272) & 0xFFFFFFFF);
} while (false);
F1255::run(($l6 + 480) & 0xFFFFFFFF, ($l6 + 2184) & 0xFFFFFFFF);
$t292 = __loadI64($l6 + 488);
$l10 = $t292;
$t293 = __loadI64($l6 + 480);
$l44 = $t293;
do {
$t294 = ($l35 < 1);
if ($t294) { break 1; }
F61::run(($l6 + 2184) & 0xFFFFFFFF);
} while (false);
$t295 = ($l44 !== 1);
if ($t295) { break 1; }
$t296 = ($l10 === 0);
if ($t296) { break 1; }
$l37 = (((((__ltu64($l10, 6)) ? $l10 : 6) & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$t297 = ($l57 !== 2);
if ($t297) { break 2; }
$t298 = __loadI6416U($l56);
$l10 = __rotl64((__add64($t298, -12648)), 56);
$t299 = __ltu64(5, $l10);
if ($t299) { break 2; }
$l37 = ($l10 & 0xFFFFFFFF);
} while (false);
$t300 = (($l37 & 255) <= 4);
if ($t300) { break 2; }
$l34 = 300952;
break 42;
} while (false);
$l37 = 1;
} while (false);
$t301 = __loadI32(((($l37 & 255) << (2 & 31)) & 0xFFFFFFFF) + 387372);
$l34 = $t301;
break 40;
} while (false);
do {
$t302 = ($l44 < 1);
if ($t302) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t303 = __loadI64($l6 + 2376);
$t304 = (((int)(($t303 === 0))) === 0);
if ($t304) { break 37; }
break 38;
} while (false);
$t305 = F20::run($l48, 264132, 17);
$t306 = $t305;
if ($t306) { break 30; }
do {
$t307 = ($l44 < 1);
if ($t307) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t308 = __loadI64($l6 + 2376);
$t309 = ($t308 === 0);
if ($t309) { break 37; }
break 36;
} while (false);
$t310 = F20::run($l48, 268067, 15);
$t311 = $t310;
if ($t311) { break 29; }
do {
$t312 = ($l44 < 1);
if ($t312) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t313 = __loadI64($l6 + 2376);
$t314 = ($t313 === 0);
if ($t314) { break 36; }
break 35;
} while (false);
do {
$t315 = ($l44 < 1);
if ($t315) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$l34 = 273653;
$l35 = 2;
$l48 = 0;
$l10 = 0;
$l65 = 309776;
$t316 = __loadI64($l6 + 2376);
$t317 = ($t316 === 0);
if ($t317) { break 42; }
F70::run($l42);
break 42;
} while (false);
do {
$t318 = ($l44 < 1);
if ($t318) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t319 = __loadI64($l6 + 2376);
$t320 = (((int)(($t319 === 0))) === 0);
if ($t320) { break 3; }
break 32;
} while (false);
do {
$t321 = ($l44 < 1);
if ($t321) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t322 = __loadI64($l6 + 2376);
$t323 = ($t322 === 0);
if ($t323) { break 31; }
break 2;
} while (false);
do {
$t324 = ($l44 < 1);
if ($t324) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t325 = __loadI64($l6 + 2376);
$t326 = ($t325 === 0);
if ($t326) { break 30; }
} while (false);
F70::run($l42);
break 29;
} while (false);
$t327 = F20::run($l48, 266554, 12);
$t328 = $t327;
if ($t328) { break 23; }
do {
$t329 = ($l44 < 1);
if ($t329) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$l34 = 273656;
$l35 = 2;
$l10 = 6;
$l64 = 0;
$l65 = 267360;
$t330 = __loadI64($l6 + 2376);
$t331 = ($t330 === 0);
if ($t331) { break 27; }
F70::run($l42);
break 27;
} while (false);
$t332 = __loadI64((($l34) ? $l19 : (($l37 + 1) & 0xFFFFFFFF)));
$t333 = ($t332 !== 8243105062447511407);
if ($t333) { break 22; }
do {
$t334 = ($l44 < 1);
if ($t334) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$l34 = 273656;
$l35 = 2;
$l10 = 3;
$l64 = 0;
$l65 = 263347;
$t335 = __loadI64($l6 + 2376);
$t336 = ($t335 === 0);
if ($t336) { break 26; }
F70::run($l42);
break 26;
} while (false);
do {
$t337 = ($l44 < 1);
if ($t337) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t338 = __loadI64($l6 + 2376);
$t339 = (((int)(($t338 === 0))) === 0);
if ($t339) { break 2; }
break 24;
} while (false);
do {
$t340 = ($l44 < 1);
if ($t340) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t341 = __loadI64($l6 + 2376);
$t342 = ($t341 === 0);
if ($t342) { break 23; }
} while (false);
F70::run($l42);
break 22;
} while (false);
F70::run($l42);
break 32;
} while (false);
do {
$t343 = ($l44 < 1);
if ($t343) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$l34 = 271322;
$l35 = 4;
$l48 = 0;
$l10 = 0;
$l65 = 309776;
$t344 = __loadI64($l6 + 2376);
$t345 = ($t344 === 0);
if ($t345) { break 31; }
F70::run($l42);
break 31;
} while (false);
$t346 = __loadI64((($l34) ? $l19 : (($l37 + 1) & 0xFFFFFFFF)));
$t347 = ($t346 !== 7525622121324704353);
if ($t347) { break 16; }
do {
$t348 = ($l44 < 1);
if ($t348) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$l34 = 273439;
$l35 = 1;
$l48 = 0;
$l10 = 0;
$l65 = 309776;
$t349 = __loadI64($l6 + 2376);
$t350 = ($t349 === 0);
if ($t350) { break 30; }
F70::run($l42);
break 30;
} while (false);
do {
$t351 = ($l44 < 1);
if ($t351) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$l34 = 263739;
$l35 = 3;
$l48 = 0;
$l10 = 0;
$l65 = 309776;
$t352 = __loadI64($l6 + 2376);
$t353 = ($t352 === 0);
if ($t353) { break 29; }
F70::run($l42);
break 29;
} while (false);
do {
$t354 = ($l44 < 1);
if ($t354) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t355 = __loadI64($l6 + 2376);
$t356 = (((int)(($t355 === 0))) === 0);
if ($t356) { break 23; }
break 24;
} while (false);
$t357 = F20::run($l48, 267317, 10);
$t358 = $t357;
if ($t358) { break 13; }
do {
$t359 = ($l44 < 1);
if ($t359) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t360 = __loadI64($l6 + 2376);
$t361 = (((int)(($t360 === 0))) === 0);
if ($t361) { break 22; }
break 23;
} while (false);
$t362 = F20::run($l48, 262986, 13);
$t363 = $t362;
if ($t363) { break 12; }
do {
$t364 = ($l44 < 1);
if ($t364) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t365 = __loadI64($l6 + 2376);
$t366 = (((int)(($t365 === 0))) === 0);
if ($t366) { break 21; }
break 22;
} while (false);
do {
$t367 = ($l44 < 1);
if ($t367) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t368 = __loadI64($l6 + 2376);
$t369 = (((int)(($t368 === 0))) === 0);
if ($t369) { break 20; }
break 21;
} while (false);
do {
$t370 = ($l44 < 1);
if ($t370) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t371 = __loadI64($l6 + 2376);
$t372 = (((int)(($t371 === 0))) === 0);
if ($t372) { break 19; }
break 20;
} while (false);
do {
$t373 = ($l44 < 1);
if ($t373) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t374 = __loadI64($l6 + 2376);
$t375 = (((int)(($t374 === 0))) === 0);
if ($t375) { break 3; }
break 11;
} while (false);
do {
$t376 = ($l44 < 1);
if ($t376) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t377 = __loadI64($l6 + 2376);
$t378 = ($t377 === 0);
if ($t378) { break 10; }
break 2;
} while (false);
$t379 = F20::run($l48, 270158, 12);
$t380 = $t379;
if ($t380) { break 7; }
do {
$t381 = ($l44 < 1);
if ($t381) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t382 = __loadI64($l6 + 2376);
$t383 = ($t382 === 0);
if ($t383) { break 9; }
} while (false);
F70::run($l42);
break 8;
} while (false);
do {
$t384 = ($l44 < 1);
if ($t384) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$l34 = 272425;
$l35 = 7;
$l48 = 0;
$l10 = 0;
$l65 = 309776;
$t385 = __loadI64($l6 + 2376);
$t386 = ($t385 === 0);
if ($t386) { break 19; }
F70::run($l42);
break 19;
} while (false);
do {
$t387 = ($l44 < 1);
if ($t387) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$l34 = 268581;
$l35 = 4;
$l48 = 0;
$l10 = 0;
$l65 = 309776;
$t388 = __loadI64($l6 + 2376);
$t389 = ($t388 === 0);
if ($t389) { break 18; }
F70::run($l42);
break 18;
} while (false);
do {
$t390 = ($l44 < 1);
if ($t390) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t391 = __loadI64($l6 + 2376);
$t392 = ($t391 === 0);
if ($t392) { break 15; }
} while (false);
F70::run($l42);
break 14;
} while (false);
$t393 = __loadI64($l48);
$l52 = (int)(($t393 === 8389754676633104228));
} while (false);
do {
$t394 = ($l44 < 1);
if ($t394) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
$t395 = ($l52 === 0);
if ($t395) { continue 1; }
break;
}
$l34 = 264160;
$l35 = 8;
$l48 = 0;
$l10 = 0;
$l65 = 309776;
$t396 = __loadI64($l6 + 2376);
$t397 = ($t396 === 0);
if ($t397) { break 13; }
F70::run($l42);
break 13;
} while (false);
$l34 = 270171;
break 9;
} while (false);
$l34 = 273805;
break 5;
} while (false);
$l48 = 0;
break 10;
} while (false);
$l34 = 271160;
$l35 = 5;
break 8;
} while (false);
F70::run($l42);
} while (false);
$l34 = 270346;
$l35 = 6;
break 6;
} while (false);
$l35 = 2;
break 5;
} while (false);
F70::run($l42);
} while (false);
$l34 = 264988;
} while (false);
$l35 = 4;
break 2;
} while (false);
$l34 = 263430;
$l35 = 3;
} while (false);
$l48 = 0;
$l10 = 0;
$l65 = 309776;
} while (false);
$l37 = 0;
break 5;
} while (false);
$l10 = 0;
$l64 = 1;
$l65 = 309776;
$l48 = 1;
break 3;
} while (false);
$l10 = 0;
$t398 = __loadI64($l6 + 2376);
$t399 = ($t398 === 0);
if ($t399) { break 1; }
$t400 = __loadI6432U($l6 + 2360);
F70::run($t400);
} while (false);
$l48 = 0;
} while (false);
$l37 = 1;
$l35 = 0;
$l34 = 309776;
} while (false);
__storeI64($l6 + 1504, 0);
__storeI64($l6 + 1496, $l35);
__storeI32($l6 + 1492, 0);
__storeI32($l6 + 1488, $l34);
__storeI64($l6 + 1480, 0);
__storeI64($l6 + 1472, $l10);
__storeI32($l6 + 1468, 0);
__storeI32($l6 + 1464, $l65);
do {
do {
do {
$l44 = (($l61 < -6917529027641081856)) ? ((__shru64($l61, 56)) & 31) : $l62;
$t401 = ($l44 !== 0);
if ($t401) { break 1; }
$t402 = ($l57 !== 1);
if ($t402) { break 2; }
do {
$t403 = __loadI328U($l56);
$t404 = ($t403 === 97);
if ($t404) { break 1; }
$l42 = 0;
$l63 = $l48;
break 4;
} while (false);
__storeI64($l6 + 968, 0);
__storeI64($l6 + 960, 4);
__storeI32($l6 + 956, 0);
__storeI32($l6 + 952, 269604);
$t405 = F1385::run($l1, $l39, ($l6 + 952) & 0xFFFFFFFF);
$l63 = $l48 & ($t405 ^ 1);
} while (false);
$l42 = (int)(($l57 === 5));
break 2;
} while (false);
$l63 = $l48;
$l42 = (int)(($l57 === 5));
$t406 = (($l42 & $l48) !== 1);
if ($t406) { break 1; }
do {
$t407 = F20::run($l56, 271143, 5);
$t408 = ($t407 === 0);
if ($t408) { break 1; }
$l42 = 1;
$l63 = 1;
break 2;
} while (false);
$l63 = 1;
__storeI328((($l9 + $l39) & 0xFFFFFFFF), 1);
$l42 = 1;
} while (false);
do {
$t409 = __loadI328U((($l9 + $l41) & 0xFFFFFFFF));
$l34 = $t409;
$t410 = (($l37 & $l34) !== 1);
if ($t410) { break 1; }
$l10 = __add64($l57, -2);
$t411 = __ltu64(3, $l10);
if ($t411) { break 1; }
do {
do {
do {
$t412 = ($l10 & 0xFFFFFFFF);
if ($t412 === 0) { break 2; } elseif ($t412 === 1) { break 4; } elseif ($t412 === 2) { break 4; } elseif ($t412 === 3) { break 1; } else { break 2; }
} while (false);
$t413 = __loadI6432U((($l56 + 1) & 0xFFFFFFFF));
$t414 = __loadI6432U($l56);
$l10 = ($t413 << (32 & 63)) | $t414;
$t415 = ($l10 === 7233173975518767220);
if ($t415) { break 2; }
$t416 = ($l10 === 8390047116561442420);
if ($t416) { break 2; }
$t417 = ($l10 === 8747238844642845300);
if ($t417) { break 2; }
break 3;
} while (false);
$t418 = __loadI6416U($l56);
$t419 = ($t418 !== 29300);
if ($t419) { break 2; }
} while (false);
__storeI328((($l9 + $l39) & 0xFFFFFFFF), 1);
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
$t420 = (($l55 | $l63) !== 1);
if ($t420) { break 1; }
$t421 = ($l57 !== 3);
if ($t421) { break 2; }
do {
$t422 = F20::run($l56, 269543, 3);
$t423 = ($t422 === 0);
if ($t423) { break 1; }
$t424 = F20::run($l56, 269322, 3);
$t425 = $t424;
if ($t425) { break 3; }
} while (false);
do {
$t426 = ($l61 < 1);
if ($t426) { break 1; }
F61::run(($l6 + 1512) & 0xFFFFFFFF);
} while (false);
$t427 = ($l58 < 1);
if ($t427) { continue 48; }
F61::run(($l6 + 1536) & 0xFFFFFFFF);
continue 48;
} while (false);
do {
do {
$t428 = ($l37 === 0);
if ($t428) { break 1; }
$t429 = !__ltu64($l46, $l47);
if ($t429) { break 2; }
$t430 = __loadI32($l3 + 256);
$t431 = __loadI328U((($t430 + (__mul32((($l46 & 0xFFFFFFFF)), 2936))) & 0xFFFFFFFF) + 2928);
$t432 = ($t431 !== 1);
if ($t432) { break 2; }
$l10 = 0;
__storeI64($l6 + 1456, 0);
$l35 = 4;
__storeI64($l6 + 1448, 4);
$l41 = 0;
__storeI32($l6 + 1444, 0);
$l37 = 270171;
break 37;
} while (false);
$t433 = __loadI64($l6 + 1496);
$l35 = $t433;
__storeI64($l6 + 1448, $l35);
$t434 = __loadI64($l6 + 1488);
__storeI64($l6 + 1440, $t434);
$t435 = __loadI64($l6 + 1504);
$l10 = $t435;
__storeI64($l6 + 1456, $l10);
$l49 = (($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $l35;
break 34;
} while (false);
$t436 = (($l34 & 1) === 0);
if ($t436) { break 2; }
$l10 = __add64($l57, -2);
$t437 = __ltu64(5, $l10);
if ($t437) { break 2; }
do {
do {
do {
$t438 = ($l10 & 0xFFFFFFFF);
if ($t438 === 0) { break 2; } elseif ($t438 === 1) { break 5; } elseif ($t438 === 2) { break 5; } elseif ($t438 === 3) { break 1; } elseif ($t438 === 4) { break 5; } elseif ($t438 === 5) { break 3; } else { break 2; }
} while (false);
$t439 = __loadI6432U((($l56 + 1) & 0xFFFFFFFF));
$t440 = __loadI6432U($l56);
$l10 = ($t439 << (32 & 63)) | $t440;
$t441 = ($l10 === 7233173975518767220);
if ($t441) { break 3; }
$t442 = ($l10 === 8390047116561442420);
if ($t442) { break 3; }
$t443 = ($l10 !== 8747238844642845300);
if ($t443) { break 11; }
break 3;
} while (false);
$t444 = __loadI3216U($l56);
$l37 = $t444;
$t445 = ($l37 === 25716);
if ($t445) { break 2; }
$t446 = ($l37 === 26740);
if ($t446) { break 2; }
$t447 = ($l37 !== 29300);
if ($t447) { break 4; }
break 2;
} while (false);
$t448 = __loadI6432U((($l56 + 3) & 0xFFFFFFFF));
$t449 = __loadI6432U($l56);
$t450 = ((($t448 << (32 & 63)) | $t449) !== 7957695015477600611);
if ($t450) { break 8; }
} while (false);
$l10 = 0;
__storeI64($l29, 0);
__storeI64($l29 + 8, 0);
__storeI32($l29 + 16, 0);
__storeI32($l6 + 1440, 309776);
break 33;
} while (false);
$l10 = __add64($l57, -1);
$t451 = __ltu64(9, $l10);
if ($t451) { break 27; }
$t452 = ($l10 & 0xFFFFFFFF);
if ($t452 === 0) { break 2; } elseif ($t452 === 1) { break 1; } elseif ($t452 === 2) { break 3; } elseif ($t452 === 3) { break 5; } elseif ($t452 === 4) { break 7; } elseif ($t452 === 5) { break 8; } elseif ($t452 === 6) { break 6; } elseif ($t452 === 7) { break 27; } elseif ($t452 === 8) { break 27; } elseif ($t452 === 9) { break 4; } else { break 2; }
} while (false);
$t453 = __loadI3216U($l56);
$l34 = $t453;
$t454 = ($l34 === 12648);
if ($t454) { break 11; }
$t455 = ($l34 === 12904);
if ($t455) { break 12; }
$t456 = ($l34 === 13160);
if ($t456) { break 13; }
$t457 = ($l34 === 13416);
if ($t457) { break 14; }
$t458 = ($l34 === 13672);
if ($t458) { break 15; }
$t459 = ($l34 === 13928);
if ($t459) { break 16; }
$t460 = ($l34 === 25716);
if ($t460) { break 23; }
$t461 = ($l34 === 26740);
if ($t461) { break 22; }
$t462 = ($l34 === 26988);
if ($t462) { break 19; }
$l35 = 1;
$l37 = 273510;
$t463 = ($l34 === 27759);
if ($t463) { break 29; }
$t464 = ($l34 === 27765);
if ($t464) { break 29; }
$t465 = ($l34 !== 29300);
if ($t465) { break 26; }
$l35 = 2;
$l37 = 273411;
break 29;
} while (false);
$l35 = 1;
$l37 = 273439;
$t466 = __loadI328U($l56);
$l34 = $t466;
$t467 = ($l34 + 4294967184) & 0xFFFFFFFF;
if ($t467 === 0) { break 28; } elseif ($t467 === 1) { break 16; } else { break 24; }
} while (false);
do {
$t468 = __loadI6416U($l56);
$t469 = __loadI648U((($l56 + 2) & 0xFFFFFFFF));
$l10 = $t468 | ($t469 << (16 & 63));
$t470 = ($l10 !== 6648432);
if ($t470) { break 1; }
$l35 = 1;
$l37 = 273439;
break 28;
} while (false);
$t471 = ($l10 === 7758190);
if ($t471) { break 8; }
$t472 = ($l10 === 7760228);
if ($t472) { break 6; }
$l35 = 6;
$l37 = 270346;
$t473 = F20::run($l56, 269543, 3);
$t474 = ($t473 === 0);
if ($t474) { break 27; }
$t475 = F20::run($l56, 269322, 3);
$t476 = $t475;
if ($t476) { break 24; }
break 27;
} while (false);
do {
do {
$t477 = __loadI328U($l56);
$t478 = ($t477 + 4294967198) & 0xFFFFFFFF;
if ($t478 === 0) { break 1; } elseif ($t478 === 1) { break 25; } elseif ($t478 === 2) { break 25; } elseif ($t478 === 3) { break 25; } elseif ($t478 === 4) { break 2; } else { break 25; }
} while (false);
$t479 = F20::run($l56, 270103, 10);
$t480 = $t479;
if ($t480) { break 24; }
$l35 = 10;
$l37 = 270137;
break 27;
} while (false);
$t481 = F20::run($l56, 267172, 10);
$t482 = $t481;
if ($t482) { break 23; }
break 25;
} while (false);
$t483 = __loadI32($l56);
$l37 = $t483;
$t484 = ($l37 !== 1701080931);
if ($t484) { break 5; }
$l35 = 4;
$l37 = 271322;
break 25;
} while (false);
$t485 = __loadI6432U((($l56 + 3) & 0xFFFFFFFF));
$t486 = __loadI6432U($l56);
$l10 = ($t485 << (32 & 63)) | $t486;
$t487 = ($l10 === 7308325599707427425);
if ($t487) { break 13; }
$t488 = ($l10 === 7957695015476749683);
if ($t488) { break 5; }
$t489 = ($l10 === 7957695015477600611);
if ($t489) { break 23; }
break 21;
} while (false);
$l35 = 5;
$t490 = __loadI6432U((($l56 + 1) & 0xFFFFFFFF));
$t491 = __loadI6432U($l56);
$l10 = ($t490 << (32 & 63)) | $t491;
$t492 = ($l10 === 7233173975518767220);
if ($t492) { break 14; }
$t493 = ($l10 === 7306080439828575073);
if ($t493) { break 4; }
do {
$t494 = ($l10 !== 7308324465885208948);
if ($t494) { break 1; }
$l37 = 271160;
break 24;
} while (false);
$t495 = ($l10 === 8390047116561442420);
if ($t495) { break 15; }
$t496 = ($l10 !== 8747238844642845300);
if ($t496) { break 20; }
$l37 = 263061;
break 23;
} while (false);
$t497 = __loadI6432U((($l56 + 2) & 0xFFFFFFFF));
$t498 = __loadI6432U($l56);
$l10 = ($t497 << (32 & 63)) | $t498;
$t499 = ($l10 === 7310034232387529062);
if ($t499) { break 1; }
$t500 = ($l10 === 8243105062430270824);
if ($t500) { break 1; }
$t501 = ($l10 !== 8243122715015212902);
if ($t501) { break 19; }
} while (false);
$l35 = 3;
$l37 = 263430;
break 21;
} while (false);
$t502 = ($l37 !== 1852399981);
if ($t502) { break 15; }
} while (false);
$l35 = 4;
$l37 = 264988;
break 19;
} while (false);
$l35 = 2;
$l37 = 301236;
break 18;
} while (false);
$l35 = 2;
$l37 = 301181;
break 17;
} while (false);
$l35 = 2;
$l37 = 301056;
break 16;
} while (false);
$l35 = 2;
$l37 = 301022;
break 15;
} while (false);
$l35 = 2;
$l37 = 301000;
break 14;
} while (false);
$l35 = 2;
$l37 = 300952;
break 13;
} while (false);
$l35 = 5;
$l37 = 270142;
break 12;
} while (false);
$l35 = 3;
$l37 = 263739;
break 11;
} while (false);
$l35 = 2;
$l37 = 273653;
break 10;
} while (false);
$l37 = 272210;
break 9;
} while (false);
$l37 = 263846;
break 8;
} while (false);
$l35 = 2;
$l37 = 273656;
break 7;
} while (false);
$l35 = 2;
$l37 = 273805;
break 6;
} while (false);
$t503 = __loadI32($l56);
$t504 = ($t503 !== 1752457581);
if ($t504) { break 2; }
$l35 = 7;
$l37 = 272425;
break 5;
} while (false);
$t505 = ($l34 === 97);
if ($t505) { break 2; }
} while (false);
$l35 = 0;
$l37 = 309776;
break 3;
} while (false);
__storeI32($l6 + 2388, 0);
__storeI32($l6 + 2384, 269604);
__storeI64($l6 + 2400, 0);
__storeI64($l6 + 2392, 4);
$t506 = F1385::run($l1, $l39, ($l6 + 2384) & 0xFFFFFFFF);
$l37 = $t506 & 1;
$l35 = ($l37) ? 4 : 0;
$l37 = ($l37) ? 268581 : 309776;
break 2;
} while (false);
$l35 = 7;
$l37 = 267197;
} while (false);
$l10 = 0;
__storeI64($l6 + 1456, 0);
__storeI64($l6 + 1448, $l35);
__storeI32($l6 + 1444, 0);
__storeI32($l6 + 1440, $l37);
$l49 = $l35;
} while (false);
$t507 = ($l49 === 0);
if ($t507) { break 1; }
$t508 = __loadI32($l6 + 1444);
$l41 = $t508;
$t509 = __loadI32($l6 + 1440);
$l37 = $t509;
break 3;
} while (false);
do {
$t510 = (($l44 | ((($l58 < -6917529027641081856)) ? ((__shru64($l58, 56)) & 31) : $l59)) !== 0);
if ($t510) { break 1; }
do {
$t511 = ($l10 < 1);
if ($t511) { break 1; }
F61::run(($l6 + 1440) & 0xFFFFFFFF);
} while (false);
do {
$t512 = ($l61 < 1);
if ($t512) { break 1; }
F61::run(($l6 + 1512) & 0xFFFFFFFF);
} while (false);
do {
$t513 = ($l58 < 1);
if ($t513) { break 1; }
F61::run(($l6 + 1536) & 0xFFFFFFFF);
} while (false);
$t514 = __loadI64($l1 + 152);
$l10 = $t514;
$t515 = !__ltu64($l33, $l10);
if ($t515) { break 4; }
$t516 = __loadI32($l1 + 144);
$l37 = $t516;
do {
$t517 = __loadI64($l1 + 160);
$t518 = ($t517 !== 0);
if ($t518) { break 1; }
__storeI64($l6 + 1824, 0);
__storeI64($l6 + 1840, 0);
__storeI64($l6 + 1832, $l10);
__storeI32($l6 + 1824, $l37);
F583::run(($l6 + 1824) & 0xFFFFFFFF, $l10, $l10, 1422330935);
$t519 = __loadI32($l6 + 1824);
$l37 = $t519;
__storeI32($l1 + 144, $l37);
$t520 = __loadI64($l6 + 1832);
__storeI64($l1 + 152, $t520);
$t521 = __loadI64($l6 + 1840);
__storeI64($l1 + 160, $t521);
} while (false);
__storeI32((($l37 + $l36) & 0xFFFFFFFF) + 20, $l38);
continue 14;
} while (false);
do {
do {
$t522 = $l60;
if ($t522) { break 1; }
$t523 = __loadI32($l56);
$t524 = ($t523 !== 2036625250);
if ($t524) { break 1; }
$l35 = 3;
$l37 = 263430;
break 2;
} while (false);
$l35 = 4;
$l37 = 267610;
} while (false);
do {
$t525 = ($l10 < 1);
if ($t525) { break 1; }
F61::run(($l6 + 1440) & 0xFFFFFFFF);
} while (false);
$l10 = 0;
__storeI64($l6 + 1456, 0);
__storeI64($l6 + 1448, $l35);
$l41 = 0;
__storeI32($l6 + 1444, 0);
} while (false);
__storeI32($l6 + 1440, $l37);
} while (false);
$l34 = 1;
do {
$t526 = $l54 & 1;
if ($t526) { break 1; }
do {
$t527 = ($l42 === 0);
if ($t527) { break 1; }
$t528 = F20::run($l56, 272204, 5);
$t529 = ($t528 === 0);
if ($t529) { break 2; }
$t530 = F20::run($l56, 263840, 5);
$t531 = ($t530 === 0);
if ($t531) { break 2; }
} while (false);
$l34 = 0;
} while (false);
__storeI32($l27 + 16, 0);
__storeI64($l27 + 8, 0);
__storeI64($l27, 0);
__storeI32($l25 + 16, 0);
__storeI64($l25 + 8, 0);
__storeI64($l25, 0);
__storeI64($l23, 0);
__storeI64($l23 + 8, 0);
__storeI32($l23 + 16, 0);
__storeI32($l6 + 1376, 309776);
__storeI32($l6 + 1352, 309776);
__storeI64($l6 + 1344, $l10);
__storeI64($l6 + 1336, $l35);
__storeI32($l6 + 1332, $l41);
__storeI32($l6 + 1328, $l37);
__storeI328($l6 + 1436, $l34);
__storeI64($l6 + 1428, 4294967297);
__storeI32($l6 + 1424, $l38);
__storeI32($l6 + 1400, 309776);
$t532 = __loadI64($l6 + 1536);
__storeI64($l26, $t532);
$t533 = __loadI64($l6 + 1544);
__storeI64($l26 + 8, $t533);
$t534 = __loadI64($l6 + 1552);
__storeI64($l26 + 16, $t534);
do {
$t535 = $l64;
if ($t535) { break 1; }
$t536 = __loadI64($l6 + 1480);
__storeI64($l24 + 16, $t536);
$t537 = __loadI64($l6 + 1472);
__storeI64($l24 + 8, $t537);
$t538 = __loadI64($l6 + 1464);
__storeI64($l24, $t538);
} while (false);
do {
do {
do {
$l34 = (int)(($l10 < -6917529027641081856));
$l10 = __add64((($l34) ? ((__shru64($l10, 56)) & 31) : $l35), -2);
$t539 = __ltu64(5, $l10);
if ($t539) { break 1; }
do {
do {
do {
$t540 = ($l10 & 0xFFFFFFFF);
if ($t540 === 0) { break 1; } elseif ($t540 === 1) { break 4; } elseif ($t540 === 2) { break 4; } elseif ($t540 === 3) { break 4; } elseif ($t540 === 4) { break 3; } elseif ($t540 === 5) { break 2; } else { break 1; }
} while (false);
do {
$l37 = ($l34) ? (($l6 + 1328) & 0xFFFFFFFF) : $l37;
$t541 = __loadI3216U($l37);
$t542 = ($t541 === 18516);
if ($t542) { break 1; }
$t543 = __loadI3216U($l37);
$t544 = ($t543 !== 17492);
if ($t544) { break 4; }
} while (false);
__storeI64($l6 + 2152, 0);
__storeI64($l6 + 2144, 7);
__storeI32($l6 + 2140, 0);
__storeI32($l6 + 2136, 267602);
F157::run(($l6 + 2384) & 0xFFFFFFFF, $l1, $l39, ($l6 + 2136) & 0xFFFFFFFF);
do {
$t545 = __loadI328U($l6 + 2384);
$t546 = ($t545 === 0);
if ($t546) { break 1; }
$t547 = __loadI64($l17 + 16);
__storeI64($l6 + 2376, $t547);
$t548 = __loadI64($l17 + 8);
__storeI64($l6 + 2368, $t548);
$t549 = __loadI64($l17);
__storeI64($l6 + 2360, $t549);
F59::run(($l6 + 360) & 0xFFFFFFFF, ($l6 + 2360) & 0xFFFFFFFF);
$t550 = __loadI64($l6 + 376);
$l49 = $t550;
__storeI64($l6 + 2128, $l49);
$t551 = __loadI64($l6 + 368);
__storeI64($l6 + 2120, $t551);
$t552 = __loadI64($l6 + 360);
__storeI64($l6 + 2112, $t552);
do {
$t553 = __loadI64($l6 + 2376);
$t554 = ($t553 < 1);
if ($t554) { break 1; }
F61::run(($l6 + 2360) & 0xFFFFFFFF);
} while (false);
F1255::run(($l6 + 344) & 0xFFFFFFFF, ($l6 + 2112) & 0xFFFFFFFF);
$t555 = __loadI64($l6 + 352);
$l10 = $t555;
$t556 = __loadI64($l6 + 344);
$l35 = $t556;
$t557 = ($l49 < 1);
if ($t557) { break 12; }
$l37 = ($l6 + 2112) & 0xFFFFFFFF;
break 11;
} while (false);
__storeI64($l6 + 2128, 0);
__storeI64($l6 + 2120, 12);
__storeI32($l6 + 2116, 0);
__storeI32($l6 + 2112, 267597);
F157::run(($l6 + 2328) & 0xFFFFFFFF, $l1, $l39, ($l6 + 2112) & 0xFFFFFFFF);
$t558 = __loadI328U($l6 + 2328);
$t559 = ($t558 === 0);
if ($t559) { break 12; }
$t560 = __loadI64($l16 + 16);
__storeI64($l6 + 2376, $t560);
$t561 = __loadI64($l16 + 8);
__storeI64($l6 + 2368, $t561);
$t562 = __loadI64($l16);
__storeI64($l6 + 2360, $t562);
F59::run(($l6 + 320) & 0xFFFFFFFF, ($l6 + 2360) & 0xFFFFFFFF);
$t563 = __loadI64($l6 + 336);
$l49 = $t563;
__storeI64($l6 + 2104, $l49);
$t564 = __loadI64($l6 + 328);
__storeI64($l6 + 2096, $t564);
$t565 = __loadI64($l6 + 320);
__storeI64($l6 + 2088, $t565);
$t566 = __loadI64($l6 + 2376);
$t567 = ($t566 >= 1);
if ($t567) { break 8; }
break 9;
} while (false);
$t568 = F20::run(($l34) ? (($l6 + 1328) & 0xFFFFFFFF) : $l37, 272425, 7);
$t569 = $t568;
if ($t569) { break 2; }
$t570 = ($l44 === 0);
if ($t570) { break 3; }
$t571 = __loadI64($l6 + 1528);
__storeI64($l28 + 16, $t571);
$t572 = __loadI64($l6 + 1520);
__storeI64($l28 + 8, $t572);
$t573 = __loadI64($l6 + 1512);
__storeI64($l28, $t573);
break 13;
} while (false);
$t574 = F20::run(($l34) ? (($l6 + 1328) & 0xFFFFFFFF) : $l37, 270346, 6);
$t575 = ($t574 === 0);
if ($t575) { break 11; }
} while (false);
$t576 = ($l44 === 0);
if ($t576) { break 2; }
$t577 = __loadI64($l6 + 1528);
__storeI64($l28 + 16, $t577);
$t578 = __loadI64($l6 + 1520);
__storeI64($l28 + 8, $t578);
$t579 = __loadI64($l6 + 1512);
__storeI64($l28, $t579);
break 11;
} while (false);
do {
$t580 = ($l61 < 1);
if ($t580) { break 1; }
F61::run(($l6 + 1512) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 872, 0);
__storeI64($l6 + 864, 7);
__storeI32($l6 + 860, 0);
__storeI32($l6 + 856, 263440);
F157::run(($l6 + 1216) & 0xFFFFFFFF, $l1, $l39, ($l6 + 856) & 0xFFFFFFFF);
$t581 = __loadI328U($l6 + 1216);
$t582 = ($t581 === 0);
if ($t582) { break 3; }
$t583 = __loadI64($l21 + 16);
__storeI64($l6 + 1264, $t583);
$t584 = __loadI64($l21 + 8);
__storeI64($l6 + 1256, $t584);
$t585 = __loadI64($l21);
__storeI64($l6 + 1248, $t585);
F59::run(($l6 + 456) & 0xFFFFFFFF, ($l6 + 1248) & 0xFFFFFFFF);
$t586 = __loadI64($l6 + 472);
$l10 = $t586;
__storeI64($l6 + 848, $l10);
$t587 = __loadI64($l6 + 464);
$l35 = $t587;
__storeI64($l6 + 840, $l35);
$t588 = __loadI64($l6 + 456);
__storeI64($l6 + 832, $t588);
$l35 = (($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $l35;
do {
$t589 = ($l10 < 1);
if ($t589) { break 1; }
F61::run(($l6 + 832) & 0xFFFFFFFF);
} while (false);
do {
$t590 = ($l35 === 0);
if ($t590) { break 1; }
F59::run(($l6 + 432) & 0xFFFFFFFF, ($l6 + 1248) & 0xFFFFFFFF);
$t591 = __loadI64($l6 + 448);
$l10 = $t591;
$t592 = __loadI64($l6 + 440);
$l35 = $t592;
$t593 = __loadI32($l6 + 436);
$l37 = $t593;
$t594 = __loadI32($l6 + 432);
$l34 = $t594;
do {
$t595 = __loadI64($l6 + 1264);
$t596 = ($t595 < 1);
if ($t596) { break 1; }
F61::run(($l6 + 1248) & 0xFFFFFFFF);
} while (false);
do {
$t597 = __loadI64($l6 + 1368);
$t598 = ($t597 < 1);
if ($t598) { break 1; }
F61::run($l28);
} while (false);
__storeI64($l6 + 1368, $l10);
__storeI64($l6 + 1360, $l35);
__storeI32($l6 + 1356, $l37);
__storeI32($l6 + 1352, $l34);
break 11;
} while (false);
$t599 = __loadI64($l6 + 1264);
$t600 = ($t599 < 1);
if ($t600) { break 3; }
F61::run(($l6 + 1248) & 0xFFFFFFFF);
break 3;
} while (false);
$t601 = ($l61 < 1);
if ($t601) { break 9; }
F61::run(($l6 + 1512) & 0xFFFFFFFF);
break 9;
} while (false);
F41::run(711165467, 530);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1190::run(($l6 + 408) & 0xFFFFFFFF, $l1, $l39);
__storeI32($l6 + 812, 0);
$t602 = __loadI64($l6 + 424);
__storeI64($l6 + 824, $t602);
$t603 = __loadI64($l6 + 416);
__storeI64($l6 + 816, $t603);
$t604 = __loadI32($l6 + 408);
__storeI32($l6 + 808, $t604);
F59::run(($l6 + 384) & 0xFFFFFFFF, ($l6 + 808) & 0xFFFFFFFF);
$t605 = __loadI64($l6 + 400);
$l10 = $t605;
__storeI64($l6 + 1208, $l10);
$t606 = __loadI64($l6 + 392);
$l35 = $t606;
__storeI64($l6 + 1200, $l35);
$t607 = __loadI64($l6 + 384);
__storeI64($l6 + 1192, $t607);
do {
$t608 = __loadI64($l6 + 824);
$t609 = ($t608 < 1);
if ($t609) { break 1; }
F61::run(($l6 + 808) & 0xFFFFFFFF);
} while (false);
do {
$t610 = (((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $l35) === 0);
if ($t610) { break 1; }
do {
$t611 = __loadI64($l6 + 1368);
$t612 = ($t611 < 1);
if ($t612) { break 1; }
F61::run($l28);
} while (false);
$t613 = __loadI64($l6 + 1208);
__storeI64($l28 + 16, $t613);
$t614 = __loadI64($l6 + 1200);
__storeI64($l28 + 8, $t614);
$t615 = __loadI64($l6 + 1192);
__storeI64($l28, $t615);
break 8;
} while (false);
$t616 = ($l10 < 1);
if ($t616) { break 7; }
F61::run(($l6 + 1192) & 0xFFFFFFFF);
break 7;
} while (false);
F61::run(($l6 + 2360) & 0xFFFFFFFF);
} while (false);
F1255::run(($l6 + 304) & 0xFFFFFFFF, ($l6 + 2088) & 0xFFFFFFFF);
$t617 = __loadI64($l6 + 312);
$l10 = $t617;
$t618 = __loadI64($l6 + 304);
$l35 = $t618;
$t619 = ($l49 < 1);
if ($t619) { break 2; }
$l37 = ($l6 + 2088) & 0xFFFFFFFF;
} while (false);
F61::run($l37);
} while (false);
$l10 = (__ltu64(1, $l10)) ? $l10 : 1;
__storeI32($l6 + 1432, (($l35 === 0)) ? 1 : ((((__ltu64($l10, 1000)) ? $l10 : 1000) & 0xFFFFFFFF)));
} while (false);
__storeI64($l6 + 2080, 0);
__storeI64($l6 + 2072, 7);
__storeI32($l6 + 2068, 0);
__storeI32($l6 + 2064, 267583);
F157::run(($l6 + 2272) & 0xFFFFFFFF, $l1, $l39, ($l6 + 2064) & 0xFFFFFFFF);
do {
do {
do {
do {
$t620 = __loadI328U($l6 + 2272);
$t621 = ($t620 === 0);
if ($t621) { break 1; }
$t622 = __loadI64($l15 + 16);
__storeI64($l6 + 2320, $t622);
$t623 = __loadI64($l15 + 8);
__storeI64($l6 + 2312, $t623);
$t624 = __loadI64($l15);
__storeI64($l6 + 2304, $t624);
F59::run(($l6 + 280) & 0xFFFFFFFF, ($l6 + 2304) & 0xFFFFFFFF);
$t625 = __loadI64($l6 + 296);
$l49 = $t625;
__storeI64($l6 + 2056, $l49);
$t626 = __loadI64($l6 + 288);
__storeI64($l6 + 2048, $t626);
$t627 = __loadI64($l6 + 280);
__storeI64($l6 + 2040, $t627);
do {
$t628 = __loadI64($l6 + 2320);
$t629 = ($t628 < 1);
if ($t629) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
F1255::run(($l6 + 264) & 0xFFFFFFFF, ($l6 + 2040) & 0xFFFFFFFF);
$t630 = __loadI64($l6 + 272);
$l10 = $t630;
$t631 = __loadI64($l6 + 264);
$l35 = $t631;
$t632 = ($l49 < 1);
if ($t632) { break 3; }
$l37 = ($l6 + 2040) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l6 + 2056, 0);
__storeI64($l6 + 2048, 12);
__storeI32($l6 + 2044, 0);
__storeI32($l6 + 2040, 267578);
F157::run(($l6 + 2240) & 0xFFFFFFFF, $l1, $l39, ($l6 + 2040) & 0xFFFFFFFF);
$t633 = __loadI328U($l6 + 2240);
$t634 = ($t633 === 0);
if ($t634) { break 3; }
$t635 = __loadI64($l14 + 16);
__storeI64($l6 + 2320, $t635);
$t636 = __loadI64($l14 + 8);
__storeI64($l6 + 2312, $t636);
$t637 = __loadI64($l14);
__storeI64($l6 + 2304, $t637);
F59::run(($l6 + 240) & 0xFFFFFFFF, ($l6 + 2304) & 0xFFFFFFFF);
$t638 = __loadI64($l6 + 256);
$l49 = $t638;
__storeI64($l6 + 2032, $l49);
$t639 = __loadI64($l6 + 248);
__storeI64($l6 + 2024, $t639);
$t640 = __loadI64($l6 + 240);
__storeI64($l6 + 2016, $t640);
do {
$t641 = __loadI64($l6 + 2320);
$t642 = ($t641 < 1);
if ($t642) { break 1; }
F61::run(($l6 + 2304) & 0xFFFFFFFF);
} while (false);
F1255::run(($l6 + 224) & 0xFFFFFFFF, ($l6 + 2016) & 0xFFFFFFFF);
$t643 = __loadI64($l6 + 232);
$l10 = $t643;
$t644 = __loadI64($l6 + 224);
$l35 = $t644;
$t645 = ($l49 < 1);
if ($t645) { break 2; }
$l37 = ($l6 + 2016) & 0xFFFFFFFF;
} while (false);
F61::run($l37);
} while (false);
__storeI32($l6 + 1428, (($l35 === 0)) ? 1 : ((((__ltu64($l10, 65534)) ? $l10 : 65534) & 0xFFFFFFFF)));
} while (false);
do {
$t646 = __loadI64($l6 + 1344);
$l10 = $t646;
$t647 = __loadI64($l6 + 1336);
$l37 = (int)(($l10 < -6917529027641081856));
$t648 = ((($l37) ? ((__shru64($l10, 56)) & 31) : $t647) !== 2);
if ($t648) { break 1; }
$t649 = __loadI32($l6 + 1328);
$t650 = __loadI3216U((($l37) ? (($l6 + 1328) & 0xFFFFFFFF) : $t649));
$t651 = ($t650 !== 18516);
if ($t651) { break 1; }
__storeI64($l6 + 2008, 0);
__storeI64($l6 + 2000, 5);
__storeI32($l6 + 1996, 0);
__storeI32($l6 + 1992, 270509);
F157::run(($l6 + 2184) & 0xFFFFFFFF, $l1, $l39, ($l6 + 1992) & 0xFFFFFFFF);
$t652 = __loadI328U($l6 + 2184);
$t653 = ($t652 === 0);
if ($t653) { break 1; }
$t654 = __loadI64($l13 + 16);
__storeI64($l6 + 2232, $t654);
$t655 = __loadI64($l13 + 8);
__storeI64($l6 + 2224, $t655);
$t656 = __loadI64($l13);
__storeI64($l6 + 2216, $t656);
F59::run(($l6 + 200) & 0xFFFFFFFF, ($l6 + 2216) & 0xFFFFFFFF);
$t657 = __loadI64($l6 + 216);
$l49 = $t657;
__storeI64($l6 + 1984, $l49);
$t658 = __loadI64($l6 + 208);
__storeI64($l6 + 1976, $t658);
$t659 = __loadI64($l6 + 200);
__storeI64($l6 + 1968, $t659);
do {
$t660 = __loadI64($l6 + 2232);
$t661 = ($t660 < 1);
if ($t661) { break 1; }
F61::run(($l6 + 2216) & 0xFFFFFFFF);
} while (false);
F60::run(($l6 + 176) & 0xFFFFFFFF, ($l6 + 1968) & 0xFFFFFFFF);
$t662 = __loadI64($l6 + 192);
$l10 = $t662;
$t663 = __loadI64($l6 + 184);
$l35 = $t663;
$t664 = __loadI32($l6 + 180);
$l34 = $t664;
$t665 = __loadI32($l6 + 176);
$l37 = $t665;
do {
$t666 = ($l49 < 1);
if ($t666) { break 1; }
F61::run(($l6 + 1968) & 0xFFFFFFFF);
} while (false);
__storeI32($l6 + 2164, $l34);
__storeI64($l6 + 2176, $l10);
__storeI64($l6 + 2168, $l35);
__storeI32($l6 + 2160, $l37);
$l34 = 0;
do {
do {
$l38 = (int)(($l10 < -6917529027641081856));
$l35 = __add64((($l38) ? ((__shru64($l10, 56)) & 31) : $l35), -3);
$t667 = __ltu64(5, $l35);
if ($t667) { break 1; }
$l37 = ($l38) ? (($l6 + 2160) & 0xFFFFFFFF) : $l37;
do {
do {
do {
do {
do {
$t668 = ($l35 & 0xFFFFFFFF);
if ($t668 === 0) { break 1; } elseif ($t668 === 1) { break 5; } elseif ($t668 === 2) { break 6; } elseif ($t668 === 3) { break 6; } elseif ($t668 === 4) { break 6; } elseif ($t668 === 5) { break 2; } else { break 1; }
} while (false);
$t669 = __loadI648U((($l37 + 1) & 0xFFFFFFFF));
$t670 = __loadI648U($l37);
$t671 = __loadI648U((($l37 + 2) & 0xFFFFFFFF));
$l35 = (($t669 << (8 & 63)) | $t670) | ($t671 << (16 & 63));
$t672 = ($l35 === 7106403);
if ($t672) { break 2; }
$t673 = ($l35 !== 7827314);
if ($t673) { break 5; }
$l35 = 3;
$l37 = 263347;
$t674 = ($l10 < 1);
if ($t674) { break 6; }
F61::run(($l6 + 2160) & 0xFFFFFFFF);
break 6;
} while (false);
$t675 = __loadI64($l37);
$l35 = $t675;
$t676 = ($l35 === 8103505641675190115);
if ($t676) { break 2; }
$t677 = ($l35 !== 8103505641675911026);
if ($t677) { break 4; }
$l35 = 3;
$l37 = 263347;
$t678 = ($l10 < 1);
if ($t678) { break 5; }
F61::run(($l6 + 2160) & 0xFFFFFFFF);
break 5;
} while (false);
$l35 = 6;
$l37 = 267360;
$t679 = ($l10 < 1);
if ($t679) { break 4; }
F61::run(($l6 + 2160) & 0xFFFFFFFF);
break 4;
} while (false);
$l35 = 6;
$l37 = 267360;
$t680 = ($l10 < 1);
if ($t680) { break 3; }
F61::run(($l6 + 2160) & 0xFFFFFFFF);
break 3;
} while (false);
$t681 = __loadI32($l37);
$l34 = (int)(($t681 === 1752461154));
} while (false);
do {
$t682 = ($l10 < 1);
if ($t682) { break 1; }
F61::run(($l6 + 2160) & 0xFFFFFFFF);
} while (false);
$l35 = ($l34) ? 4 : 0;
$l37 = ($l34) ? 268800 : 309776;
} while (false);
do {
$t683 = __loadI64($l6 + 1416);
$t684 = ($t683 < 1);
if ($t684) { break 1; }
F61::run($l24);
} while (false);
__storeI64($l6 + 1416, 0);
__storeI64($l6 + 1408, $l35);
__storeI32($l6 + 1404, 0);
__storeI32($l6 + 1400, $l37);
} while (false);
do {
do {
$t685 = __loadI64($l6 + 1344);
$l10 = $t685;
$t686 = __loadI64($l6 + 1336);
$l37 = (int)(($l10 < -6917529027641081856));
$t687 = ((($l37) ? ((__shru64($l10, 56)) & 31) : $t686) !== 2);
if ($t687) { break 1; }
$t688 = __loadI32($l6 + 1328);
$t689 = __loadI3216U((($l37) ? (($l6 + 1328) & 0xFFFFFFFF) : $t688));
$t690 = ($t689 !== 18516);
if ($t690) { break 1; }
$t691 = __loadI64($l6 + 1416);
$l10 = $t691;
$t692 = __loadI64($l6 + 1408);
$t693 = (((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $t692) !== 0);
if ($t693) { break 1; }
$t694 = __loadI32($l53 + 96);
$l37 = $t694;
$t695 = !__ltu64($l37, $l43);
if ($t695) { break 2; }
$l37 = ($l51 + (__mul32($l37, 112))) & 0xFFFFFFFF;
$t696 = __loadI64($l37 + 16);
$l35 = $t696;
$t697 = __loadI64($l37 + 8);
$l34 = (int)(($l35 < -6917529027641081856));
$t698 = ((($l34) ? ((__shru64($l35, 56)) & 31) : $t697) !== 5);
if ($t698) { break 1; }
$t699 = __loadI32($l37);
$t700 = F20::run(($l34) ? $l37 : $t699, 272210, 5);
$t701 = $t700;
if ($t701) { break 1; }
do {
$t702 = ($l10 < 1);
if ($t702) { break 1; }
F61::run($l24);
} while (false);
__storeI64($l6 + 1416, 0);
__storeI64($l6 + 1408, 6);
__storeI32($l6 + 1404, 0);
__storeI32($l6 + 1400, 267360);
} while (false);
$t703 = __loadI32($l6 + 1428);
$l32 = ((int)(($t703 === 0))) | $l32;
do {
$t704 = ($l44 === 0);
if ($t704) { break 1; }
do {
$t705 = __loadI64($l6 + 1368);
$t706 = ($t705 < 1);
if ($t706) { break 1; }
F61::run($l28);
} while (false);
$t707 = __loadI64($l6 + 1528);
__storeI64($l28 + 16, $t707);
$t708 = __loadI64($l6 + 1520);
__storeI64($l28 + 8, $t708);
$t709 = __loadI64($l6 + 1512);
__storeI64($l28, $t709);
break 4;
} while (false);
$t710 = ($l61 < 1);
if ($t710) { break 3; }
F61::run(($l6 + 1512) & 0xFFFFFFFF);
break 3;
} while (false);
F41::run(711165467, 649);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1326::run(($l6 + 1296) & 0xFFFFFFFF, $l1, $l39, $l40, ($l6 + 1512) & 0xFFFFFFFF);
do {
$t711 = ($l61 < 1);
if ($t711) { break 1; }
F61::run(($l6 + 1512) & 0xFFFFFFFF);
} while (false);
do {
do {
$t712 = __loadI328U($l6 + 1296);
$t713 = ($t712 === 0);
if ($t713) { break 1; }
$t714 = __loadI64($l20 + 16);
__storeI64($l6 + 1288, $t714);
$t715 = __loadI64($l20 + 8);
__storeI64($l6 + 1280, $t715);
$t716 = __loadI64($l20);
__storeI64($l6 + 1272, $t716);
$t717 = ($l45 === 0);
if ($t717) { break 2; }
F59::run(($l6 + 152) & 0xFFFFFFFF, ($l6 + 1272) & 0xFFFFFFFF);
$t718 = __loadI64($l6 + 168);
$l10 = $t718;
__storeI64($l6 + 944, $l10);
$t719 = __loadI64($l6 + 160);
$l35 = $t719;
__storeI64($l6 + 936, $l35);
$t720 = __loadI64($l6 + 152);
__storeI64($l6 + 928, $t720);
$l35 = (($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $l35;
do {
$t721 = ($l10 < 1);
if ($t721) { break 1; }
F61::run(($l6 + 928) & 0xFFFFFFFF);
} while (false);
$t722 = ($l35 !== 0);
if ($t722) { break 2; }
do {
$t723 = __loadI64($l6 + 1288);
$t724 = ($t723 < 1);
if ($t724) { break 1; }
F61::run(($l6 + 1272) & 0xFFFFFFFF);
} while (false);
F1190::run(($l6 + 128) & 0xFFFFFFFF, $l1, $l39);
__storeI32($l6 + 908, 0);
$t725 = __loadI64($l6 + 144);
__storeI64($l6 + 920, $t725);
$t726 = __loadI64($l6 + 136);
__storeI64($l6 + 912, $t726);
$t727 = __loadI32($l6 + 128);
__storeI32($l6 + 904, $t727);
F59::run(($l6 + 104) & 0xFFFFFFFF, ($l6 + 904) & 0xFFFFFFFF);
$t728 = __loadI64($l6 + 120);
$l10 = $t728;
__storeI64($l6 + 896, $l10);
$t729 = __loadI64($l6 + 112);
$l35 = $t729;
__storeI64($l6 + 888, $l35);
$t730 = __loadI64($l6 + 104);
__storeI64($l6 + 880, $t730);
do {
$t731 = __loadI64($l6 + 920);
$t732 = ($t731 < 1);
if ($t732) { break 1; }
F61::run(($l6 + 904) & 0xFFFFFFFF);
} while (false);
$l35 = (($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $l35;
do {
$t733 = ($l10 < 1);
if ($t733) { break 1; }
F61::run(($l6 + 880) & 0xFFFFFFFF);
} while (false);
do {
$t734 = ($l35 !== 0);
if ($t734) { break 1; }
F1830::run(($l6 + 1328) & 0xFFFFFFFF);
continue 6;
} while (false);
do {
$t735 = __loadI64($l6 + 1344);
$t736 = ($t735 < 1);
if ($t736) { break 1; }
F61::run(($l6 + 1328) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 1344, 0);
__storeI64($l6 + 1336, 4);
__storeI32($l6 + 1332, 0);
__storeI32($l6 + 1328, 267610);
break 3;
} while (false);
F1830::run(($l6 + 1328) & 0xFFFFFFFF);
continue 4;
} while (false);
$t737 = __loadI64($l6 + 1288);
__storeI64($l6 + 704, $t737);
$t738 = __loadI64($l6 + 1280);
__storeI64($l6 + 696, $t738);
$t739 = __loadI64($l6 + 1272);
__storeI64($l6 + 688, $t739);
do {
$t740 = __loadI64($l6 + 1368);
$t741 = ($t740 < 1);
if ($t741) { break 1; }
F61::run($l28);
} while (false);
$t742 = __loadI64($l6 + 704);
__storeI64($l28 + 16, $t742);
$t743 = __loadI64($l6 + 696);
__storeI64($l28 + 8, $t743);
$t744 = __loadI64($l6 + 688);
__storeI64($l28, $t744);
} while (false);
$l37 = 0;
do {
$t745 = __loadI64($l6 + 1344);
$l10 = $t745;
$t746 = __loadI64($l6 + 1336);
$l34 = (int)(($l10 < -6917529027641081856));
$t747 = ((($l34) ? ((__shru64($l10, 56)) & 31) : $t746) !== 2);
if ($t747) { break 1; }
$t748 = __loadI32($l6 + 1328);
$t749 = __loadI3216U((($l34) ? (($l6 + 1328) & 0xFFFFFFFF) : $t748));
$l37 = (int)(($t749 === 18764));
} while (false);
do {
$t750 = __loadI64($l1 + 152);
$l10 = $t750;
$t751 = !__ltu64($l33, $l10);
if ($t751) { break 1; }
$l34 = ($l43 & 0xFFFFFFFF);
$t752 = __loadI32($l1 + 144);
$l38 = $t752;
do {
$t753 = __loadI64($l1 + 160);
$t754 = ($t753 !== 0);
if ($t754) { break 1; }
__storeI64($l6 + 1800, 0);
__storeI64($l6 + 1816, 0);
__storeI64($l6 + 1808, $l10);
__storeI32($l6 + 1800, $l38);
F583::run(($l6 + 1800) & 0xFFFFFFFF, $l10, $l10, 1422330935);
$t755 = __loadI32($l6 + 1800);
$l38 = $t755;
__storeI32($l1 + 144, $l38);
$t756 = __loadI64($l6 + 1808);
__storeI64($l1 + 152, $t756);
$t757 = __loadI64($l6 + 1816);
__storeI64($l1 + 160, $t757);
} while (false);
__storeI32((($l38 + $l36) & 0xFFFFFFFF) + 20, $l34);
do {
$t758 = __loadI64($l0 + 16);
$l33 = $t758;
$t759 = __ltu64($l43, $l33);
if ($t759) { break 1; }
F68::run(($l6 + 88) & 0xFFFFFFFF, $l51, $l43, $l33, 112, 1422330935);
$t760 = __loadI32($l6 + 88);
$l51 = $t760;
$t761 = __loadI64($l6 + 96);
$l33 = $t761;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l33);
__storeI32($l0, $l51);
} while (false);
__copy($__bloodpdfEngineM, ($l51 + (__mul32($l34, 112))) & 0xFFFFFFFF, ($l6 + 1328) & 0xFFFFFFFF, 112);
$l10 = __add64($l43, 1);
__storeI64($l0 + 8, $l10);
$t762 = ($l37 === 0);
if ($t762) { continue 3; }
$t763 = __loadI32($l1 + 144);
$l38 = $t763;
$l37 = ($l10 & 0xFFFFFFFF);
do {
$t764 = __loadI64($l1 + 160);
$t765 = ($t764 !== 0);
if ($t765) { break 1; }
__storeI64($l6 + 1776, 0);
__storeI64($l6 + 1792, 0);
__storeI32($l6 + 1776, $l38);
$t766 = __loadI64($l1 + 152);
$l35 = $t766;
__storeI64($l6 + 1784, $l35);
F583::run(($l6 + 1776) & 0xFFFFFFFF, $l35, $l35, 1422330935);
$t767 = __loadI32($l6 + 1776);
$l38 = $t767;
__storeI32($l1 + 144, $l38);
$t768 = __loadI64($l6 + 1784);
__storeI64($l1 + 152, $t768);
$t769 = __loadI64($l6 + 1792);
__storeI64($l1 + 160, $t769);
} while (false);
__storeI32((($l38 + $l36) & 0xFFFFFFFF) + 20, $l37);
__storeI64($l6 + 664, 0);
__storeI64($l6 + 672, 0);
__storeI32($l6 + 680, 0);
__storeI64($l6 + 640, 0);
__storeI64($l6 + 648, 0);
__storeI32($l6 + 656, 0);
__storeI64($l6 + 616, 0);
__storeI64($l6 + 624, 0);
__storeI32($l6 + 632, 0);
do {
$t770 = __ltu64($l10, $l33);
if ($t770) { break 1; }
F68::run(($l6 + 72) & 0xFFFFFFFF, $l51, $l10, $l33, 112, 1422330935);
$t771 = __loadI32($l6 + 72);
$l51 = $t771;
$t772 = __loadI64($l6 + 80);
$l10 = $t772;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l10);
__storeI32($l0, $l51);
} while (false);
$l37 = ($l51 + (__mul32($l37, 112))) & 0xFFFFFFFF;
__storeI32($l37 + 24, 309776);
__storeI64($l37 + 16, 0);
__storeI64($l37 + 8, 3);
__storeI32($l37 + 4, 0);
__storeI32($l37, 268388);
$t773 = __loadI64($l6 + 664);
__storeI64($l37 + 28, $t773);
$t774 = __loadI64($l6 + 672);
__storeI64($l37 + 36, $t774);
$t775 = __loadI32($l6 + 680);
__storeI32($l37 + 44, $t775);
__storeI32($l37 + 48, 309776);
$t776 = __loadI64($l6 + 640);
__storeI64($l37 + 52, $t776);
$t777 = __loadI64($l6 + 648);
__storeI64($l37 + 60, $t777);
$t778 = __loadI32($l6 + 656);
__storeI32($l37 + 68, $t778);
__storeI32($l37 + 72, 309776);
$t779 = __loadI64($l6 + 616);
__storeI64($l37 + 76, $t779);
$t780 = __loadI64($l6 + 624);
__storeI64($l37 + 84, $t780);
$t781 = __loadI32($l6 + 632);
__storeI32($l37 + 92, $t781);
__storeI32($l37 + 96, $l34);
__storeI328($l37 + 108, $l54);
__storeI64($l37 + 100, 4294967297);
$t782 = __loadI32($l0);
$l37 = $t782;
do {
$l10 = __add64($l43, 2);
$t783 = __loadI64($l0 + 16);
$l33 = $t783;
$t784 = __ltu64($l10, $l33);
if ($t784) { break 1; }
F68::run(($l6 + 56) & 0xFFFFFFFF, $l37, $l10, $l33, 112, 1422330935);
$t785 = __loadI32($l6 + 56);
$l37 = $t785;
$t786 = __loadI64($l6 + 64);
$l33 = $t786;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l33);
__storeI32($l0, $l37);
} while (false);
$l37 = ($l37 + (__mul32((($l10 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
__storeI64($l37 + 28, 0);
__storeI32($l37 + 24, 309776);
__storeI64($l37 + 16, 0);
__storeI64($l37 + 8, 5);
__storeI32($l37 + 4, 0);
__storeI32($l37, 263067);
__storeI64($l37 + 36, 0);
__storeI32($l37 + 44, 0);
__storeI64($l37 + 52, 0);
__storeI32($l37 + 48, 309776);
__storeI64($l37 + 60, 0);
__storeI32($l37 + 68, 0);
__storeI64($l37 + 76, 0);
__storeI32($l37 + 72, 309776);
__storeI64($l37 + 84, 0);
__storeI32($l37 + 92, 0);
__storeI32($l37 + 96, $l34);
__storeI328($l37 + 108, $l54);
__storeI64($l37 + 100, 4294967297);
__storeI64($l0 + 8, __add64($l43, 3));
continue 3;
} while (false);
F41::run(711165467, 745);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l33 = 0;
do {
$t787 = !__ltu64($l10, $l5);
if ($t787) { break 1; }
$t788 = __loadI6432U((($l4 + (($l41 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l33 = $t788;
} while (false);
do {
$l34 = ($l43 & 0xFFFFFFFF);
$t789 = ($l31 !== (($l34 + 4294967295) & 0xFFFFFFFF));
if ($t789) { break 1; }
$t790 = __loadI32((($l51 + (__mul32($l31, 112))) & 0xFFFFFFFF) + 96);
$t791 = ($t790 !== $l38);
if ($t791) { break 1; }
$t792 = !__ltu64($l33, $l47);
if ($t792) { break 1; }
$t793 = !__ltu64($l30, $l47);
if ($t793) { break 1; }
$t794 = __loadI32($l3 + 256);
$l37 = $t794;
$l41 = ($l37 + (__mul32((($l30 & 0xFFFFFFFF)), 2936))) & 0xFFFFFFFF;
$t795 = __loadI328U($l41 + 2876);
$l37 = ($l37 + (__mul32((($l33 & 0xFFFFFFFF)), 2936))) & 0xFFFFFFFF;
$t796 = __loadI328U($l37 + 2876);
$t797 = ($t795 !== $t796);
if ($t797) { break 1; }
$t798 = __loadI328U($l41 + 2875);
$t799 = __loadI328U($l37 + 2875);
$t800 = ($t798 !== $t799);
if ($t800) { break 1; }
$t801 = __loadI328U($l41 + 2877);
$t802 = __loadI328U($l37 + 2877);
$t803 = ($t801 !== $t802);
if ($t803) { break 1; }
$t804 = F1029::run($l41);
$t805 = F1029::run($l37);
$t806 = ($t804 ^ $t805) & 1;
if ($t806) { break 1; }
$t807 = __loadI32($l1 + 144);
$l37 = $t807;
do {
$t808 = __loadI64($l1 + 160);
$t809 = ($t808 !== 0);
if ($t809) { break 1; }
__storeI64($l6 + 1872, 0);
__storeI64($l6 + 1888, 0);
__storeI32($l6 + 1872, $l37);
$t810 = __loadI64($l1 + 152);
$l10 = $t810;
__storeI64($l6 + 1880, $l10);
F583::run(($l6 + 1872) & 0xFFFFFFFF, $l10, $l10, 1422330935);
$t811 = __loadI32($l6 + 1872);
$l37 = $t811;
__storeI32($l1 + 144, $l37);
$t812 = __loadI64($l6 + 1880);
__storeI64($l1 + 152, $t812);
$t813 = __loadI64($l6 + 1888);
__storeI64($l1 + 160, $t813);
} while (false);
__storeI32((($l37 + $l36) & 0xFFFFFFFF) + 20, $l31);
continue 2;
} while (false);
$t814 = __loadI32($l1 + 144);
$l37 = $t814;
do {
$t815 = __loadI64($l1 + 160);
$t816 = ($t815 !== 0);
if ($t816) { break 1; }
__storeI64($l6 + 1896, 0);
__storeI64($l6 + 1912, 0);
__storeI32($l6 + 1896, $l37);
$t817 = __loadI64($l1 + 152);
$l10 = $t817;
__storeI64($l6 + 1904, $l10);
F583::run(($l6 + 1896) & 0xFFFFFFFF, $l10, $l10, 1422330935);
$t818 = __loadI32($l6 + 1896);
$l37 = $t818;
__storeI32($l1 + 144, $l37);
$t819 = __loadI64($l6 + 1904);
__storeI64($l1 + 152, $t819);
$t820 = __loadI64($l6 + 1912);
__storeI64($l1 + 160, $t820);
} while (false);
__storeI32((($l37 + $l36) & 0xFFFFFFFF) + 20, $l34);
do {
$t821 = __loadI64($l0 + 16);
$l10 = $t821;
$t822 = __ltu64($l43, $l10);
if ($t822) { break 1; }
F68::run(($l6 + 40) & 0xFFFFFFFF, $l51, $l43, $l10, 112, 1422330935);
$t823 = __loadI32($l6 + 40);
$l51 = $t823;
$t824 = __loadI64($l6 + 48);
$l10 = $t824;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l10);
__storeI32($l0, $l51);
} while (false);
$l37 = ($l51 + (__mul32($l34, 112))) & 0xFFFFFFFF;
__storeI64($l37 + 28, 0);
__storeI32($l37 + 24, 309776);
__storeI64($l37 + 16, 0);
__storeI64($l37 + 8, 4);
__storeI32($l37 + 4, 0);
__storeI32($l37, 267610);
__storeI64($l37 + 36, 0);
__storeI32($l37 + 44, 0);
__storeI64($l37 + 52, 0);
__storeI32($l37 + 48, 309776);
__storeI64($l37 + 60, 0);
__storeI32($l37 + 68, 0);
__storeI64($l37 + 76, 0);
__storeI32($l37 + 72, 309776);
__storeI64($l37 + 84, 0);
__storeI32($l37 + 92, 0);
__storeI32($l37 + 96, $l38);
__storeI328($l37 + 108, $l54);
__storeI64($l37 + 100, 4294967297);
__storeI64($l0 + 8, __add64($l43, 1));
$l30 = $l33;
$l31 = $l34;
continue 1;
}
}
}
