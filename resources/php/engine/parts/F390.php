<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F390 {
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
$l47 = 0.0;
$l48 = 0.0;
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
$l61 = 0.0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0.0;
$l69 = 0.0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0.0;
$l80 = 0.0;
$l81 = 0.0;
$l82 = 0.0;
$l83 = 0.0;
$l84 = 0.0;
$l85 = 0.0;
$l86 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 3280) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = __loadI328U($l0 + 5209);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 5192);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = __loadI64($l0 + 5152);
$l7 = $t4;
$t5 = __loadI64($l0 + 4760);
$l8 = $t5;
$l5 = (__ltu64($l8, $l5)) ? $l8 : $l5;
$l9 = (__ltu64($l5, $l7)) ? $l7 : $l5;
$l10 = ($l0 + 2528) & 0xFFFFFFFF;
$l11 = ($l0 + 3368) & 0xFFFFFFFF;
$l12 = ($l0 + 3296) & 0xFFFFFFFF;
$l13 = ($l0 + 3424) & 0xFFFFFFFF;
$l14 = ($l0 + 4200) & 0xFFFFFFFF;
$l15 = ($l0 + 4152) & 0xFFFFFFFF;
$l16 = ($l0 + 2521) & 0xFFFFFFFF;
$l17 = ($l0 + 3776) & 0xFFFFFFFF;
$l18 = ($l0 + 4304) & 0xFFFFFFFF;
$l19 = ($l0 + 5200) & 0xFFFFFFFF;
$l20 = ($l0 + 3032) & 0xFFFFFFFF;
$l21 = ($l0 + 4896) & 0xFFFFFFFF;
$l22 = ($l0 + 4728) & 0xFFFFFFFF;
$l23 = ($l0 + 3464) & 0xFFFFFFFF;
$l24 = ($l0 + 4056) & 0xFFFFFFFF;
$l25 = ($l0 + 4920) & 0xFFFFFFFF;
$l26 = ($l0 + 2520) & 0xFFFFFFFF;
$l27 = ((($l6 + 1158) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l28 = ((($l6 + 2712) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l29 = ((($l6 + 440) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l30 = ((($l6 + 440) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l31 = ($l6 + 1672) & 0xFFFFFFFF;
$l32 = ((($l6 + 2600) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l33 = ((($l6 + 2568) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l34 = ((($l6 + 2584) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l35 = ((($l6 + 2616) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l36 = ($l6 + 2486) & 0xFFFFFFFF;
$l37 = ((($l6 + 513) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l38 = ((($l6 + 273) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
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
$t6 = ($l7 === $l9);
if ($t6) { break 10; }
do {
$t7 = __loadI328U($l26);
$l39 = $t7;
$t8 = $l39;
if ($t8) { break 1; }
$t9 = __loadI64($l0 + 4928);
$l8 = $t9;
$t10 = __ltu64($l7, $l8);
if ($t10) { break 1; }
$t11 = __loadI32($l25);
$l40 = $t11;
do {
$l41 = __add64($l7, 1);
$t12 = __loadI64($l25 + 8);
$l5 = $t12;
$l42 = (__ltu64($l5, $l41)) ? $l41 : $l5;
$t13 = __loadI64($l25 + 16);
$l41 = $t13;
$t14 = !__ltu64($l41, $l42);
if ($t14) { break 1; }
$l43 = $l41 << (1 & 63);
F138::run(($l6 + 248) & 0xFFFFFFFF, $l40, $l5, $l41, 168, (($l41 < 1)) ? $l42 : ((__ltu64($l43, $l42)) ? $l42 : $l43), 0, 641618559);
$t15 = __loadI32($l6 + 248);
$l40 = $t15;
$t16 = __loadI64($l6 + 264);
$l41 = $t16;
__storeI64($l25 + 16, $l41);
__storeI64($l25 + 8, $l5);
__storeI32($l25, $l40);
} while (false);
do {
$t17 = ($l40 === 0);
if ($t17) { break 1; }
$t18 = !__ltu64($l8, $l5);
if ($t18) { break 1; }
do {
do {
$t19 = ($l41 === 0);
if ($t19) { break 1; }
$l40 = ($l40 + (__mul32((($l8 & 0xFFFFFFFF)), 168))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l8 === $l5);
if ($t20) { break 3; }
do {
$t21 = __loadI328U($l40);
$t22 = ($t21 !== 1);
if ($t22) { break 1; }
F1857::run($l40);
} while (false);
$l5 = __add64($l5, -1);
$l40 = ($l40 + 168) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t23 = ($l8 !== 0);
if ($t23) { break 1; }
__storeI64($l25 + 16, 0);
__storeI64($l25 + 8, 0);
__storeI64($l25, 0);
break 3;
} while (false);
__storeI64($l6 + 2712, 0);
__storeI64($l6 + 2728, 0);
__storeI64($l6 + 2720, $l8);
__storeI32($l6 + 2712, $l40);
F426::run(($l6 + 2712) & 0xFFFFFFFF, $l8, $l8, 641618559);
$t24 = __loadI32($l6 + 2712);
__storeI32($l25, $t24);
$t25 = __loadI64($l6 + 2720);
__storeI64($l25 + 8, $t25);
$t26 = __loadI64($l6 + 2728);
__storeI64($l25 + 16, $t26);
break 2;
} while (false);
__storeI64($l0 + 4928, $l8);
} while (false);
$t27 = __loadI64($l0 + 4928);
$l5 = $t27;
$l40 = __mul32((($l5 & 0xFFFFFFFF)), 168);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = __ltu64($l7, $l5);
if ($t28) { break 2; }
$t29 = __loadI32($l0 + 4920);
$l44 = $t29;
do {
$t30 = __loadI64($l0 + 4936);
$l8 = $t30;
$t31 = __ltu64($l5, $l8);
if ($t31) { break 1; }
F68::run(($l6 + 232) & 0xFFFFFFFF, $l44, $l5, $l8, 168, 1895740777);
$t32 = __loadI32($l6 + 232);
$l44 = $t32;
$t33 = __loadI64($l6 + 240);
$l8 = $t33;
__storeI64($l0 + 4920, 0);
__storeI64($l0 + 4936, $l8);
__storeI32($l0 + 4920, $l44);
} while (false);
__storeI328((($l44 + $l40) & 0xFFFFFFFF), 0);
$l5 = __add64($l5, 1);
__storeI64($l0 + 4928, $l5);
$l40 = ($l40 + 168) & 0xFFFFFFFF;
continue 1;
}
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
$t34 = __loadI64($l0 + 4760);
$l5 = $t34;
$t35 = !__ltu64($l7, $l5);
if ($t35) { break 1; }
$t36 = __loadI32($l0 + 4752);
$l40 = $t36;
$l45 = ($l7 & 0xFFFFFFFF);
$l46 = __mul32($l45, 896);
$l44 = ($l40 + $l46) & 0xFFFFFFFF;
$t37 = __loadF64($l44 + 472);
$l47 = $t37;
$t38 = __loadF64($l44 + 464);
$l48 = $t38;
do {
$t39 = __loadI64($l0 + 4768);
$t40 = ($t39 !== 0);
if ($t40) { break 1; }
__storeI64($l6 + 2344, 0);
__storeI64($l6 + 2360, 0);
__storeI64($l6 + 2352, $l5);
__storeI32($l6 + 2344, $l40);
F363::run(($l6 + 2344) & 0xFFFFFFFF, $l5, $l5, 1895740777);
$t41 = __loadI32($l6 + 2344);
$l40 = $t41;
__storeI32($l0 + 4752, $l40);
$t42 = __loadI64($l6 + 2352);
__storeI64($l0 + 4760, $t42);
$t43 = __loadI64($l6 + 2360);
__storeI64($l0 + 4768, $t43);
} while (false);
$l40 = ($l40 + $l46) & 0xFFFFFFFF;
$t44 = __loadI32($l40 + 596);
$l49 = $t44;
$t45 = __loadI32($l40 + 592);
$l50 = $t45;
__storeI64($l40 + 592, 0);
$t46 = __loadI64($l40 + 600);
$l51 = $t46;
__storeI64($l40 + 600, 0);
$t47 = __loadI64($l40 + 608);
$l52 = $t47;
__storeI64($l40 + 608, 0);
$t48 = __loadI64($l0 + 4760);
$l5 = $t48;
$t49 = !__ltu64($l7, $l5);
if ($t49) { break 2; }
$t50 = __loadI32($l0 + 4752);
$l40 = $t50;
do {
$t51 = __loadI64($l0 + 4768);
$t52 = ($t51 !== 0);
if ($t52) { break 1; }
__storeI64($l6 + 2320, 0);
__storeI64($l6 + 2336, 0);
__storeI64($l6 + 2328, $l5);
__storeI32($l6 + 2320, $l40);
F363::run(($l6 + 2320) & 0xFFFFFFFF, $l5, $l5, 1895740777);
$t53 = __loadI32($l6 + 2320);
$l40 = $t53;
__storeI32($l0 + 4752, $l40);
$t54 = __loadI64($l6 + 2328);
__storeI64($l0 + 4760, $t54);
$t55 = __loadI64($l6 + 2336);
__storeI64($l0 + 4768, $t55);
} while (false);
$l40 = ($l40 + $l46) & 0xFFFFFFFF;
$t56 = __loadI32($l40 + 784);
$l53 = $t56;
__storeI64($l40 + 784, 0);
$t57 = __loadI64($l40 + 792);
$l43 = $t57;
__storeI64($l40 + 792, 0);
$t58 = __loadI64($l40 + 800);
$l54 = $t58;
__storeI64($l40 + 800, 0);
do {
$t59 = ($l43 === 0);
if ($t59) { break 1; }
$l5 = $l43;
$l40 = $l53;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t60 = ($l5 === 0);
if ($t60) { break 2; }
do {
$t61 = __loadI64($l0 + 4272);
$t62 = __loadI32($l40);
$l55 = $t62;
$l8 = $l55;
$t63 = !__ltu64($l8, $t61);
if ($t63) { break 1; }
F844::run(($l6 + 2712) & 0xFFFFFFFF, $l24, $l8);
$t64 = __loadI3216U($l6 + 2742);
F845::run(($l6 + 2472) & 0xFFFFFFFF, $l24, $t64);
$t65 = __loadI3216U($l6 + 2482);
F1360::run(($l6 + 216) & 0xFFFFFFFF, $l24, $t65);
$t66 = __loadI3216U($l6 + 2480);
$t67 = __loadF32($l6 + 2472);
$t68 = __loadF32($l6 + 2720);
$t69 = __loadF64($l6 + 2712);
$t70 = __loadF64($l6 + 216);
$t71 = __loadF64($l6 + 224);
$t72 = __loadI3216U($l6 + 2484);
$t73 = F243::run($l3, $l24, $t66, ($l40 + 8) & 0xFFFFFFFF, $t67, $l36, $t68, $t69, $t70, $t71, $t72, 0, 0);
$l56 = $t73;
$t74 = __loadI64($l0 + 4272);
$l41 = $t74;
$t75 = !__ltu64($l8, $l41);
if ($t75) { break 1; }
$l42 = $l56;
$t76 = !__ltu64($l42, $l41);
if ($t76) { break 1; }
F844::run(($l6 + 2712) & 0xFFFFFFFF, $l24, $l42);
$l41 = __shru64($l8, 9);
$t77 = __loadI64($l0 + 4064);
$l42 = $t77;
$t78 = !__ltu64($l41, $l42);
if ($t78) { break 6; }
$l8 = $l8 & 511;
$t79 = __loadI32($l0 + 4056);
$l44 = $t79;
$t80 = __loadI32($l6 + 2728);
$l57 = $t80;
do {
$t81 = __loadI64($l0 + 4072);
$t82 = ($t81 !== 0);
if ($t82) { break 1; }
__storeI64($l6 + 2672, 0);
__storeI64($l6 + 2688, 0);
__storeI64($l6 + 2680, $l42);
__storeI32($l6 + 2672, $l44);
F226::run(($l6 + 2672) & 0xFFFFFFFF, $l42, $l42, 3830956009);
$t83 = __loadI32($l6 + 2672);
$l44 = $t83;
__storeI32($l24, $l44);
$t84 = __loadI64($l6 + 2680);
__storeI64($l24 + 8, $t84);
$t85 = __loadI64($l6 + 2688);
__storeI64($l24 + 16, $t85);
} while (false);
$l58 = __mul32((($l41 & 0xFFFFFFFF)), 24);
$l44 = ($l44 + $l58) & 0xFFFFFFFF;
$t86 = __loadI64($l44 + 8);
$l41 = $t86;
$t87 = !__ltu64($l8, $l41);
if ($t87) { break 7; }
$t88 = __loadI32($l44);
$l59 = $t88;
do {
$t89 = __loadI64($l44 + 16);
$t90 = ($t89 !== 0);
if ($t90) { break 1; }
__storeI64($l6 + 2632, 0);
__storeI64($l6 + 2648, 0);
__storeI64($l6 + 2640, $l41);
__storeI32($l6 + 2632, $l59);
F227::run(($l6 + 2632) & 0xFFFFFFFF, $l41, $l41, 3830956009);
$t91 = __loadI32($l6 + 2632);
$l59 = $t91;
__storeI32($l44, $l59);
$t92 = __loadI64($l6 + 2640);
__storeI64($l44 + 8, $t92);
$t93 = __loadI64($l6 + 2648);
__storeI64($l44 + 16, $t93);
} while (false);
$l60 = ((($l8 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
__storeI32((($l59 + $l60) & 0xFFFFFFFF) + 16, $l57);
$t94 = __loadI32($l24);
$l44 = ($t94 + $l58) & 0xFFFFFFFF;
$t95 = __loadI64($l44 + 8);
$l41 = $t95;
$t96 = !__ltu64($l8, $l41);
if ($t96) { break 8; }
$t97 = __loadI32($l44);
$l59 = $t97;
$t98 = __loadI3216U($l6 + 2740);
$l57 = $t98;
do {
$t99 = __loadI64($l44 + 16);
$t100 = ($t99 !== 0);
if ($t100) { break 1; }
__storeI64($l6 + 2536, 0);
__storeI64($l6 + 2552, 0);
__storeI64($l6 + 2544, $l41);
__storeI32($l6 + 2536, $l59);
F227::run(($l6 + 2536) & 0xFFFFFFFF, $l41, $l41, 3830956009);
$t101 = __loadI32($l6 + 2536);
$l59 = $t101;
__storeI32($l44, $l59);
$t102 = __loadI64($l6 + 2544);
__storeI64($l44 + 8, $t102);
$t103 = __loadI64($l6 + 2552);
__storeI64($l44 + 16, $t103);
} while (false);
__storeI3216((($l59 + $l60) & 0xFFFFFFFF) + 28, $l57);
$t104 = __loadI64($l44 + 8);
$l41 = $t104;
$t105 = !__ltu64($l8, $l41);
if ($t105) { break 9; }
$t106 = __loadI32($l44);
$l59 = $t106;
$t107 = __loadI32($l6 + 2732);
$l57 = $t107;
do {
$t108 = __loadI64($l44 + 16);
$t109 = ($t108 !== 0);
if ($t109) { break 1; }
__storeI64($l6 + 2504, 0);
__storeI64($l6 + 2520, 0);
__storeI64($l6 + 2512, $l41);
__storeI32($l6 + 2504, $l59);
F227::run(($l6 + 2504) & 0xFFFFFFFF, $l41, $l41, 3830956009);
$t110 = __loadI32($l6 + 2504);
$l59 = $t110;
__storeI32($l44, $l59);
$t111 = __loadI64($l6 + 2512);
__storeI64($l44 + 8, $t111);
$t112 = __loadI64($l6 + 2520);
__storeI64($l44 + 16, $t112);
} while (false);
__storeI32((($l59 + $l60) & 0xFFFFFFFF) + 20, $l57);
$t113 = __loadI64($l44 + 8);
$l41 = $t113;
$t114 = !__ltu64($l8, $l41);
if ($t114) { break 10; }
$t115 = __loadF32($l6 + 2724);
$l61 = $t115;
$t116 = __loadI32($l44);
$l59 = $t116;
do {
$t117 = __loadI64($l44 + 16);
$t118 = ($t117 !== 0);
if ($t118) { break 1; }
__storeI64($l6 + 2712, 0);
__storeI64($l6 + 2728, 0);
__storeI64($l6 + 2720, $l41);
__storeI32($l6 + 2712, $l59);
F227::run(($l6 + 2712) & 0xFFFFFFFF, $l41, $l41, 3830956009);
$t119 = __loadI32($l6 + 2712);
$l59 = $t119;
__storeI32($l44, $l59);
$t120 = __loadI64($l6 + 2720);
__storeI64($l44 + 8, $t120);
$t121 = __loadI64($l6 + 2728);
__storeI64($l44 + 16, $t121);
} while (false);
__storeF32((($l59 + $l60) & 0xFFFFFFFF) + 12, $l61);
$t122 = __loadI32($l0 + 4152);
$t123 = __loadI64($l0 + 4160);
$l8 = $t123;
F881::run(($l6 + 200) & 0xFFFFFFFF, (($l8 === 0)) ? 437376 : $t122, $l8, $l56);
do {
do {
$t124 = __loadI64($l6 + 200);
$l8 = $t124;
$t125 = (($l8 & 255) !== 1);
if ($t125) { break 1; }
$t126 = __loadI64($l6 + 208);
F1858::run($l15, $l55, ((__shru64($l8, 32)) & 0xFFFFFFFF), ($t126 & 0xFFFFFFFF));
break 2;
} while (false);
F1859::run($l15, $l55);
} while (false);
$t127 = __loadI32($l0 + 4200);
$t128 = __loadI64($l0 + 4208);
$l8 = $t128;
F881::run(($l6 + 184) & 0xFFFFFFFF, (($l8 === 0)) ? 437376 : $t127, $l8, $l56);
do {
$t129 = __loadI64($l6 + 184);
$l8 = $t129;
$t130 = (($l8 & 255) !== 1);
if ($t130) { break 1; }
$t131 = __loadI64($l6 + 192);
F1858::run($l14, $l55, ((__shru64($l8, 32)) & 0xFFFFFFFF), ($t131 & 0xFFFFFFFF));
break 2;
} while (false);
F1859::run($l14, $l55);
} while (false);
$l5 = __add64($l5, -1);
$l40 = ($l40 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F416::run($l53, $l43, $l54);
$t132 = __loadI64($l0 + 4760);
$l5 = $t132;
$t133 = !__ltu64($l7, $l5);
if ($t133) { break 8; }
$t134 = __loadI32($l0 + 4752);
$l40 = $t134;
do {
$t135 = __loadI64($l0 + 4768);
$t136 = ($t135 !== 0);
if ($t136) { break 1; }
__storeI64($l6 + 2296, 0);
__storeI64($l6 + 2312, 0);
__storeI64($l6 + 2304, $l5);
__storeI32($l6 + 2296, $l40);
F363::run(($l6 + 2296) & 0xFFFFFFFF, $l5, $l5, 1895740777);
$t137 = __loadI32($l6 + 2296);
$l40 = $t137;
__storeI32($l0 + 4752, $l40);
$t138 = __loadI64($l6 + 2304);
__storeI64($l0 + 4760, $t138);
$t139 = __loadI64($l6 + 2312);
__storeI64($l0 + 4768, $t139);
} while (false);
$l40 = ($l40 + $l46) & 0xFFFFFFFF;
$t140 = __loadI64($l40 + 736);
$l5 = $t140;
__storeI64($l40 + 736, 0);
$t141 = __loadI64($l40 + 744);
$l8 = $t141;
__storeI64($l40 + 744, 0);
$t142 = __loadI64($l40 + 752);
$l41 = $t142;
__storeI64($l40 + 752, 0);
__storeI64($l6 + 2024, $l41);
__storeI64($l6 + 2016, $l8);
__storeI64($l6 + 2008, $l5);
$t143 = __loadI64($l0 + 4760);
$l5 = $t143;
$t144 = !__ltu64($l7, $l5);
if ($t144) { break 9; }
$t145 = __loadI32($l0 + 4752);
$l40 = $t145;
do {
$t146 = __loadI64($l0 + 4768);
$t147 = ($t146 !== 0);
if ($t147) { break 1; }
__storeI64($l6 + 2272, 0);
__storeI64($l6 + 2288, 0);
__storeI64($l6 + 2280, $l5);
__storeI32($l6 + 2272, $l40);
F363::run(($l6 + 2272) & 0xFFFFFFFF, $l5, $l5, 1895740777);
$t148 = __loadI32($l6 + 2272);
$l40 = $t148;
__storeI32($l0 + 4752, $l40);
$t149 = __loadI64($l6 + 2280);
__storeI64($l0 + 4760, $t149);
$t150 = __loadI64($l6 + 2288);
__storeI64($l0 + 4768, $t150);
} while (false);
$l40 = ($l40 + $l46) & 0xFFFFFFFF;
$t151 = __loadI32($l40 + 760);
$l62 = $t151;
__storeI64($l40 + 760, 0);
$t152 = __loadI64($l40 + 768);
$l63 = $t152;
__storeI64($l40 + 768, 0);
$t153 = __loadI64($l40 + 776);
$l64 = $t153;
__storeI64($l40 + 776, 0);
$l55 = 0;
$l40 = 0;
do {
$t154 = __loadI64($l6 + 2016);
$l5 = $t154;
$l65 = (int)(($l5 === 0));
$t155 = $l65;
if ($t155) { break 1; }
$t156 = __loadI32($l6 + 2008);
$t157 = __loadI32($l0 + 4728);
$t158 = __loadI64($l0 + 4736);
$l8 = $t158;
$t159 = F369::run($t156, $l5, $l23, (($l8 === 0)) ? 437376 : $t157, $l8, 0);
$l40 = $t159;
} while (false);
do {
$t160 = __loadI32($l0 + 5184);
$l44 = $t160;
$t161 = ($l44 === 4294967295);
if ($t161) { break 1; }
$t162 = __loadI64($l0 + 3728);
$t163 = !__ltu64($l44, $t162);
if ($t163) { break 1; }
$t164 = __loadI32($l0 + 3720);
$t165 = F1800::run(($t164 + (__mul32($l44, 2936))) & 0xFFFFFFFF);
$l55 = $t165;
} while (false);
$l60 = 0;
do {
$t166 = $l39;
if ($t166) { break 1; }
$l60 = 1;
$t167 = __loadI328U($l0 + 5211);
$t168 = ($l40 | ($l55 | $t167)) & 1;
if ($t168) { break 1; }
$t169 = __loadI64($l0 + 4760);
$t170 = !__ltu64($l7, $t169);
if ($t170) { break 11; }
$t171 = __loadI32($l0 + 4752);
$l59 = ($t171 + $l46) & 0xFFFFFFFF;
$t172 = __loadI64($l59 + 328);
$l42 = $t172;
$l41 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t173 = ($l41 === $l42);
if ($t173) { break 2; }
$l43 = __add64($l41, 1);
$t174 = __loadI32($l59 + 320);
$l56 = ($t174 + (__mul32((($l41 & 0xFFFFFFFF)), 608))) & 0xFFFFFFFF;
$t175 = __loadI64($l56 + 304);
$l5 = __add64($t175, 1);
$l40 = 456;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l55 = ($l40 + 472) & 0xFFFFFFFF;
do {
$l5 = __add64($l5, -1);
$t176 = (((int)(($l5 === 0))) === 0);
if ($t176) { break 1; }
$l41 = $l43;
continue 3;
} while (false);
$t177 = __loadI32($l56 + 296);
$l44 = ($t177 + $l40) & 0xFFFFFFFF;
$l40 = $l55;
$t178 = __loadI64($l44);
$l8 = $t178;
$t179 = __loadI64((($l44 + 4294967288) & 0xFFFFFFFF));
$t180 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t179) === 0);
if ($t180) { continue 1; }
break;
}
break;
}
$t181 = __ltu64($l41, $l42);
if ($t181) { break 2; }
} while (false);
$t182 = __loadI32($l0 + 4728);
$t183 = __loadI64($l0 + 4736);
$l5 = $t183;
$t184 = F369::run((($l51 === 0)) ? 437376 : $l50, $l51, $l23, (($l5 === 0)) ? 437376 : $t182, $l5, 0);
$l60 = $t184;
} while (false);
F429::run($l21, 0);
$t185 = __loadI64($l0 + 4760);
$t186 = !__ltu64($l7, $t185);
if ($t186) { break 11; }
$t187 = __loadI64($l0 + 4736);
$l66 = $t187;
$t188 = __loadI64($l0 + 4272);
$l67 = $t188;
do {
$t189 = __loadI32($l0 + 4752);
$l44 = ($t189 + $l46) & 0xFFFFFFFF;
$t190 = __loadI328U($l44 + 892);
$t191 = $t190;
if ($t191) { break 1; }
$l40 = __mul32((($l51 & 0xFFFFFFFF)), 104);
$t192 = __loadI328U($l0 + 4048);
$l55 = ((int)(($l7 !== 0))) & $t192;
$t193 = __loadF64($l44 + 816);
$l68 = $t193;
$t194 = __loadF64($l44 + 808);
$l69 = $t194;
$l5 = $l2;
$l44 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t195 = ($l5 === 0);
if ($t195) { break 2; }
F232::run(($l6 + 2368) & 0xFFFFFFFF, $l44, $l24, $l22);
do {
$t196 = ($l55 === 0);
if ($t196) { break 1; }
F842::run(($l6 + 2368) & 0xFFFFFFFF, $l24);
} while (false);
F360::run(($l6 + 2368) & 0xFFFFFFFF, $l69, $l68, $l24, $l22);
do {
$t197 = __ltu64($l51, $l52);
if ($t197) { break 1; }
F68::run(($l6 + 168) & 0xFFFFFFFF, $l50, $l51, $l52, 104, 2727007945);
$l49 = 0;
$t198 = __loadI32($l6 + 168);
$l50 = $t198;
$t199 = __loadI64($l6 + 176);
$l52 = $t199;
} while (false);
__copy($__bloodpdfEngineM, ($l50 + $l40) & 0xFFFFFFFF, ($l6 + 2368) & 0xFFFFFFFF, 104);
$l5 = __add64($l5, -1);
$l44 = ($l44 + 104) & 0xFFFFFFFF;
$l40 = ($l40 + 104) & 0xFFFFFFFF;
$l51 = __add64($l51, 1);
continue 1;
}
} while (false);
$t200 = $l60 & 1;
if ($t200) { break 12; }
F531::run($l20, $l3);
$t201 = __loadI64($l0 + 4760);
$t202 = __ltu64($l7, $t201);
if ($t202) { break 13; }
F41::run(947870388, 331);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 72);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 98);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1915478004, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1915478004, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1915478004, 37);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1915478004, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1915478004, 57);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 174);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
$t203 = __loadI64($l0 + 4760);
$t204 = !__ltu64($l7, $t203);
if ($t204) { break 1; }
$t205 = __loadI32($l0 + 4752);
$t206 = __loadI32($l0 + 5184);
$t207 = __loadI32($l0 + 5188);
$t208 = __loadI32($l0 + 4728);
$t209 = __loadI64($l0 + 4736);
$l5 = $t209;
F1479::run($l21, ($t205 + $l46) & 0xFFFFFFFF, $l19, $t206, $t207, $l23, (($l5 === 0)) ? 437376 : $t208, $l5);
__storeI64($l6 + 2728, $l52);
__storeI64($l6 + 2720, $l51);
__storeI32($l6 + 2716, $l49);
__storeI32($l6 + 2712, $l50);
F590::run($l21, ($l6 + 2712) & 0xFFFFFFFF, $l23, $l18, $l24, $l22, $l3, $l4);
do {
do {
$t210 = ($l65 === 0);
if ($t210) { break 1; }
do {
$t211 = ($l64 === 0);
if ($t211) { break 1; }
F70::run($l62);
} while (false);
$t212 = __loadI32($l6 + 2008);
$t213 = __loadI64($l6 + 2024);
F142::run($t212, 0, $t213);
break 2;
} while (false);
$t214 = __loadI64($l0 + 4760);
$t215 = !__ltu64($l7, $t214);
if ($t215) { break 3; }
$t216 = __loadI32($l0 + 4752);
F1527::run($l21, ($t216 + $l46) & 0xFFFFFFFF, ($l6 + 2008) & 0xFFFFFFFF, (($l63 === 0)) ? 437376 : $l62, $l63, $l23, $l18, $l24, $l22, $l3);
$t217 = ($l64 === 0);
if ($t217) { break 1; }
F70::run($l62);
} while (false);
$t218 = __loadI64($l0 + 4760);
$t219 = !__ltu64($l7, $t218);
if ($t219) { break 3; }
F1860::run($l21);
__storeI64($l27, 0);
__storeI64($l27 + 8, 0);
__storeI64($l27 + 16, 0);
$t220 = __loadI64($l21);
$l5 = $t220;
__storeI64($l21, 0);
$t221 = __loadI64($l21 + 8);
$l8 = $t221;
__storeI64($l21 + 8, 0);
$t222 = __loadI64($l21 + 16);
$l41 = $t222;
__storeI64($l21 + 16, 0);
__storeI64($l6 + 1144, $l41);
__storeI64($l6 + 1136, $l8);
__storeI64($l6 + 1128, $l5);
$t223 = __loadI64($l0 + 4928);
$l5 = $t223;
$t224 = !__ltu64($l7, $l5);
if ($t224) { break 4; }
$t225 = __loadI32($l0 + 4920);
$l40 = $t225;
do {
$t226 = __loadI64($l0 + 4936);
$t227 = ($t226 !== 0);
if ($t227) { break 1; }
__storeI64($l6 + 2248, 0);
__storeI64($l6 + 2264, 0);
__storeI64($l6 + 2256, $l5);
__storeI32($l6 + 2248, $l40);
F426::run(($l6 + 2248) & 0xFFFFFFFF, $l5, $l5, 1895740777);
$t228 = __loadI32($l6 + 2248);
$l40 = $t228;
__storeI32($l25, $l40);
$t229 = __loadI64($l6 + 2256);
__storeI64($l25 + 8, $t229);
$t230 = __loadI64($l6 + 2264);
__storeI64($l25 + 16, $t230);
} while (false);
do {
$l40 = ($l40 + (__mul32($l45, 168))) & 0xFFFFFFFF;
$t231 = __loadI328U($l40);
$t232 = ($t231 !== 1);
if ($t232) { break 1; }
F1857::run($l40);
} while (false);
__storeI328($l40, 1);
$t233 = __loadI64($l6 + 1158);
__storeI64($l40 + 1, $t233);
$t234 = __loadI64($l6 + 1166);
__storeI64($l40 + 9, $t234);
$t235 = __loadI64($l6 + 1174);
__storeI64($l40 + 17, $t235);
$t236 = __loadI64($l6 + 1181);
__storeI64($l40 + 24, $t236);
__fill($__bloodpdfEngineM, ($l40 + 32) & 0xFFFFFFFF, 0, 48);
__storeI64($l40 + 152, 1);
__storeI64($l40 + 144, 0);
__storeI64($l40 + 104, 0);
__storeI64($l40 + 112, 0);
__storeI64($l40 + 120, 0);
__storeI3216($l40 + 164, 0);
__storeI328($l40 + 160, 0);
__storeF64($l40 + 136, $l47);
__storeF64($l40 + 128, $l48);
$t237 = __loadI64($l6 + 1144);
__storeI64($l40 + 96, $t237);
$t238 = __loadI64($l6 + 1136);
__storeI64($l40 + 88, $t238);
$t239 = __loadI64($l6 + 1128);
__storeI64($l40 + 80, $t239);
break 6;
} while (false);
F41::run(947870388, 241);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 277);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 306);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t240 = __loadI32($l0 + 4752);
$t241 = __loadI32($l0 + 5184);
$t242 = __loadI32($l0 + 5188);
$t243 = __loadI32($l0 + 4728);
$t244 = __loadI64($l0 + 4736);
$l5 = $t244;
F1479::run($l21, ($t240 + $l46) & 0xFFFFFFFF, $l19, $t241, $t242, $l23, (($l5 === 0)) ? 437376 : $t243, $l5);
do {
do {
do {
$t245 = __loadI32($l0 + 4728);
$t246 = __loadI64($l0 + 4736);
$l5 = $t246;
$t247 = F1256::run((($l51 === 0)) ? 437376 : $l50, $l51, $l23, (($l5 === 0)) ? 437376 : $t245, $l5, 0);
$t248 = $t247 & 1;
if ($t248) { break 1; }
$l70 = __add64($l51, -1);
$l42 = 0;
$l54 = $l51;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t249 = !__ltu64($l42, $l51);
if ($t249) { break 3; }
do {
do {
$t250 = !__ltu64($l42, $l54);
if ($t250) { break 1; }
$l71 = __mul32((($l42 & 0xFFFFFFFF)), 104);
$l44 = ($l50 + $l71) & 0xFFFFFFFF;
$t251 = F1861::run($l44, $l23);
$t252 = (($t251 & 1) === 0);
if ($t252) { break 2; }
$l5 = __add64($l54, -1);
$l40 = ($l44 + 104) & 0xFFFFFFFF;
$t253 = __loadF64($l44 + 8);
$l68 = $t253;
$l72 = $l42;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l73 = $l72;
$t254 = ($l70 !== $l73);
if ($t254) { break 1; }
$l73 = $l70;
$l72 = $l51;
break 3;
} while (false);
$t255 = ($l5 === $l73);
if ($t255) { break 3; }
$t256 = __loadF64((($l40 + 4294967216) & 0xFFFFFFFF));
$l69 = $t256;
do {
$t257 = F1861::run($l40, $l23);
$t258 = (($t257 & 1) === 0);
if ($t258) { break 1; }
$l69 = $l68 + $l69;
$l44 = ($l40 + 8) & 0xFFFFFFFF;
$l72 = __add64($l73, 1);
$l40 = ($l40 + 104) & 0xFFFFFFFF;
$t259 = __loadF64($l44);
$l68 = $t259;
$t260 = ($l68 >= ($l69 + (-0.01)));
if ($t260) { continue 2; }
break 3;
} while (false);
break;
}
$l72 = __add64($l73, 1);
} while (false);
do {
$t261 = __loadI64($l0 + 4904);
$t262 = ($t261 === 0);
if ($t262) { break 1; }
$t263 = __loadI328U($l0 + 5210);
F1021::run($l20, $l48, $l47, $l21, $t263);
} while (false);
$l74 = (__ltu64($l54, $l42)) ? $l42 : $l54;
$l75 = (__ltu64($l42, $l72)) ? $l72 : $l42;
$l43 = 0;
$l8 = $l42;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t264 = ($l8 !== $l75);
if ($t264) { break 1; }
$l76 = __sub64($l75, $l42);
$l77 = __sub64($l74, $l42);
$l55 = ((($l50 + $l71) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l41 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t265 = ($l41 !== $l43);
if ($t265) { break 1; }
$l5 = $l42;
break 3;
} while (false);
$l78 = __add64($l41, 1);
$l44 = __mul32((($l41 & 0xFFFFFFFF)), 104);
$l5 = $l76;
$l8 = $l77;
$l40 = $l55;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t266 = (((int)(($l5 === 0))) === 0);
if ($t266) { break 1; }
$l41 = $l78;
continue 3;
} while (false);
$t267 = ($l8 === 0);
if ($t267) { break 4; }
do {
$t268 = __loadI64((($l40 + 8) & 0xFFFFFFFF));
$t269 = !__ltu64($l41, $t268);
if ($t269) { break 1; }
$t270 = __loadI32($l40);
F1191::run($l0, ($t270 + $l44) & 0xFFFFFFFF, $l48, $l47, $l3);
} while (false);
$l5 = __add64($l5, -1);
$l8 = __add64($l8, -1);
$l40 = ($l40 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t271 = ($l5 === $l75);
if ($t271) { break 1; }
do {
$t272 = ($l5 === $l74);
if ($t272) { break 1; }
$l8 = __add64($l5, 1);
__fill($__bloodpdfEngineM, ($l6 + 2672) & 0xFFFFFFFF, 0, 37);
__fill($__bloodpdfEngineM, ($l6 + 2632) & 0xFFFFFFFF, 0, 37);
$l59 = ($l50 + (__mul32((($l5 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t273 = __loadI64($l59 + 40);
$l5 = $t273;
$l44 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t274 = ($l5 === 0);
if ($t274) { break 4; }
do {
$t275 = __loadI32($l59 + 32);
$l40 = ($t275 + $l44) & 0xFFFFFFFF;
$t276 = __loadF64((($l40 + 4294967228) & 0xFFFFFFFF));
$l68 = $t276;
$t277 = ($l68 <= (0.0));
if ($t277) { break 1; }
$t278 = __loadF64((($l40 + 4294967236) & 0xFFFFFFFF));
$l79 = $t278;
$t279 = ($l79 <= (0.0));
if ($t279) { break 1; }
do {
$t280 = __loadI64($l0 + 3728);
$t281 = __loadI32($l40);
$l55 = $t281;
$t282 = !__ltu64($l55, $t280);
if ($t282) { break 1; }
$t283 = __loadF64((($l40 + 4294967220) & 0xFFFFFFFF));
$l80 = $t283;
$t284 = __loadF64((($l40 + 4294967212) & 0xFFFFFFFF));
$l69 = $t284;
$t285 = __loadI32($l0 + 3720);
$l40 = ($t285 + (__mul32($l55, 2936))) & 0xFFFFFFFF;
F1241::run(($l6 + 2616) & 0xFFFFFFFF, ($l40 + 2520) & 0xFFFFFFFF);
F1241::run(($l6 + 2600) & 0xFFFFFFFF, ($l40 + 2536) & 0xFFFFFFFF);
F1241::run(($l6 + 2584) & 0xFFFFFFFF, ($l40 + 2552) & 0xFFFFFFFF);
F1241::run(($l6 + 2568) & 0xFFFFFFFF, ($l40 + 2568) & 0xFFFFFFFF);
$l56 = 0;
$l55 = 0;
do {
$t286 = __loadF64($l6 + 2616);
$l81 = $t286;
$l53 = (int)(($l81 > (0.0)));
$t287 = ($l53 === 0);
if ($t287) { break 1; }
$l55 = 0;
$t288 = __loadI328U($l6 + 2628);
$t289 = (($t288 & 255) !== 2);
if ($t289) { break 1; }
$t290 = __loadI328U($l6 + 2627);
$l55 = (int)(($t290 !== 0));
} while (false);
do {
$t291 = __loadF64($l6 + 2584);
$l82 = $t291;
$l49 = (int)(($l82 > (0.0)));
$t292 = ($l49 === 0);
if ($t292) { break 1; }
$t293 = __loadI328U($l6 + 2596);
$t294 = (($t293 & 255) !== 2);
if ($t294) { break 1; }
$t295 = __loadI328U($l6 + 2595);
$l56 = (int)(($t295 !== 0));
} while (false);
$l60 = 0;
$l40 = 0;
do {
$t296 = __loadF64($l6 + 2568);
$l83 = $t296;
$l57 = (int)(($l83 > (0.0)));
$t297 = ($l57 === 0);
if ($t297) { break 1; }
$l40 = 0;
$t298 = __loadI328U($l6 + 2580);
$t299 = (($t298 & 255) !== 2);
if ($t299) { break 1; }
$t300 = __loadI328U($l6 + 2579);
$l40 = (int)(($t300 !== 0));
} while (false);
do {
$t301 = __loadF64($l6 + 2600);
$l84 = $t301;
$l58 = (int)(($l84 > (0.0)));
$t302 = ($l58 === 0);
if ($t302) { break 1; }
$t303 = __loadI328U($l6 + 2612);
$t304 = (($t303 & 255) !== 2);
if ($t304) { break 1; }
$t305 = __loadI328U($l6 + 2611);
$l60 = (int)(($t305 !== 0));
} while (false);
do {
$t306 = ($l55 | $l56) | $l40;
if ($t306) { break 1; }
$t307 = ($l60 === 0);
if ($t307) { break 3; }
} while (false);
$l85 = $l69 - ($l83 * (0.5));
$l86 = \floor((((($l57) ? $l85 : $l69) * (1.3333333333333333)) + (0.5)));
$l68 = $l69 + $l68;
do {
do {
$t308 = ($l58 === 0);
if ($t308) { break 1; }
$l69 = $l84 + ((\floor(((($l68 - ($l84 * (0.5))) * (1.3333333333333333)) + (0.5)))) * (0.75));
break 2;
} while (false);
$l69 = (\floor((($l68 * (1.3333333333333333)) + (0.5)))) * (0.75);
} while (false);
$l86 = $l86 * (0.75);
do {
$t309 = ($l55 === 0);
if ($t309) { break 1; }
F1470::run($l20, ($l6 + 2672) & 0xFFFFFFFF, $l86, (\floor(((($l80 - ($l81 * (0.5))) * (1.3333333333333333)) + (0.5)))) * (0.75), $l69, $l81, $l35, $l47);
} while (false);
do {
$t310 = ($l56 === 0);
if ($t310) { break 1; }
F1470::run($l20, ($l6 + 2632) & 0xFFFFFFFF, $l86, (\floor((((($l80 + $l79) - ($l82 * (0.5))) * (1.3333333333333333)) + (0.5)))) * (0.75), $l69, $l82, $l34, $l47);
} while (false);
$t311 = (($l40 | $l60) !== 1);
if ($t311) { break 2; }
$l81 = (\floor((((($l53) ? ($l80 - ($l81 * (0.5))) : $l80) * (1.3333333333333333)) + (0.5)))) * (0.75);
$l69 = $l80 + $l79;
do {
do {
$t312 = ($l49 === 0);
if ($t312) { break 1; }
$l69 = $l82 + ((\floor(((($l69 - ($l82 * (0.5))) * (1.3333333333333333)) + (0.5)))) * (0.75));
break 2;
} while (false);
$l69 = (\floor((($l69 * (1.3333333333333333)) + (0.5)))) * (0.75);
} while (false);
$l69 = $l69 - $l81;
$t313 = ($l69 < (0.0));
if ($t313) { break 2; }
$t314 = !__ltu64(((\unpack('q', \pack('e', $l69))[1]) & 9223372036854775807), 9218868437227405313);
if ($t314) { break 2; }
$l55 = (int)(($l69 > (0.0)));
$l69 = ($l55) ? $l69 : (0.0);
do {
$t315 = (($l55 & $l40) !== 1);
if ($t315) { break 1; }
__storeF64($l6 + 2528, $l69);
__storeF64($l6 + 2520, $l83);
__storeF64($l6 + 2512, $l81);
__storeF64($l6 + 2504, (\floor((($l85 * (1.3333333333333333)) + (0.5)))) * (0.75));
F1460::run($l20, ($l6 + 2504) & 0xFFFFFFFF, $l33, $l47);
$l55 = 1;
} while (false);
$t316 = (($l60 & $l55) !== 1);
if ($t316) { break 2; }
__storeF64($l6 + 2496, $l69);
__storeF64($l6 + 2480, $l81);
__storeF64($l6 + 2488, $l84);
__storeF64($l6 + 2472, (\floor(((($l68 - ($l84 * (0.5))) * (1.3333333333333333)) + (0.5)))) * (0.75));
F1460::run($l20, ($l6 + 2472) & 0xFFFFFFFF, $l32, $l47);
break 2;
} while (false);
F41::run(2043122376, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = __add64($l5, -1);
$l44 = ($l44 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(2043122376, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l44 = ($l71 + 32) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t317 = !__ltu64($l73, $l42);
if ($t317) { break 1; }
$l42 = $l72;
continue 13;
} while (false);
do {
$t318 = !__ltu64($l42, $l54);
if ($t318) { break 1; }
do {
$t319 = ($l52 !== 0);
if ($t319) { break 1; }
__storeI64($l6 + 2224, 0);
__storeI64($l6 + 2240, 0);
__storeI64($l6 + 2232, $l54);
__storeI32($l6 + 2224, $l50);
F353::run(($l6 + 2224) & 0xFFFFFFFF, $l54, $l54, 1895740777);
$t320 = __loadI32($l6 + 2224);
$l50 = $t320;
$t321 = __loadI64($l6 + 2240);
$l52 = $t321;
$t322 = __loadI64($l6 + 2232);
$l54 = $t322;
} while (false);
$l40 = ($l50 + $l44) & 0xFFFFFFFF;
$t323 = __loadI32($l40);
$t324 = __loadI64($l40 + 8);
$t325 = __loadI64($l40 + 16);
F142::run($t323, $t324, $t325);
__storeI64($l40 + 16, 0);
__storeI64($l40 + 8, 0);
__storeI64($l40, 0);
$l42 = __add64($l42, 1);
$l44 = ($l44 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F41::run(947870388, 451);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1469::run($l20, ($l6 + 2672) & 0xFFFFFFFF, $l47);
F1469::run($l20, ($l6 + 2632) & 0xFFFFFFFF, $l47);
$l5 = $l8;
continue 1;
}
} while (false);
F41::run(2043122376, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t326 = ($l8 === $l74);
if ($t326) { break 1; }
$t327 = __loadI64($l0 + 3728);
$l56 = ($l50 + (__mul32((($l8 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t328 = __loadI32($l56 + 84);
$l40 = $t328;
$t329 = !__ltu64($l40, $t327);
if ($t329) { break 3; }
$t330 = __loadI64($l56 + 40);
$l5 = $t330;
$l44 = (int)(__ltu64($l43, $l5));
do {
$t331 = __loadI32($l0 + 3720);
$l40 = ($t331 + (__mul32($l40, 2936))) & 0xFFFFFFFF;
$t332 = __loadI328U((($l40 + 2843) & 0xFFFFFFFF));
$t333 = ($t332 === 0);
if ($t333) { break 1; }
F1240::run(($l6 + 2536) & 0xFFFFFFFF, $l56);
F1460::run($l20, ($l6 + 2536) & 0xFFFFFFFF, ($l40 + 2840) & 0xFFFFFFFF, $l47);
} while (false);
$l8 = __add64($l8, 1);
$l43 = ($l44) ? $l5 : $l43;
$l40 = 0;
__fill($__bloodpdfEngineM, ($l6 + 2712) & 0xFFFFFFFF, 0, 37);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t334 = ($l5 === 0);
if ($t334) { break 2; }
$t335 = __loadI64($l0 + 3728);
$t336 = __loadI32($l56 + 32);
$l55 = ($t336 + $l40) & 0xFFFFFFFF;
$t337 = __loadI32((($l55 + 84) & 0xFFFFFFFF));
$l44 = $t337;
$t338 = !__ltu64($l44, $t335);
if ($t338) { break 6; }
do {
$t339 = __loadI32($l0 + 3720);
$l44 = ($t339 + (__mul32($l44, 2936))) & 0xFFFFFFFF;
$t340 = __loadI328U((($l44 + 2843) & 0xFFFFFFFF));
$t341 = ($t340 === 0);
if ($t341) { break 1; }
F1240::run(($l6 + 2672) & 0xFFFFFFFF, $l55);
$t342 = __loadF64($l6 + 2672);
$l68 = $t342;
$t343 = __loadF64($l6 + 2680);
$t344 = __loadF64($l6 + 2688);
$t345 = __loadF64($l6 + 2696);
F1470::run($l20, ($l6 + 2712) & 0xFFFFFFFF, $l68, $t343, $l68 + $t344, $t345, ($l44 + 2840) & 0xFFFFFFFF, $l47);
} while (false);
$l5 = __add64($l5, -1);
$l40 = ($l40 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1469::run($l20, ($l6 + 2712) & 0xFFFFFFFF, $l47);
continue 2;
} while (false);
break;
}
F41::run(2043122376, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2043122376, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2043122376, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 405);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 375);
throw new \RuntimeException('wasm trap: unreachable');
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
$t346 = __loadI328U($l44 + 102);
$l60 = $t346;
$t347 = $l60;
if ($t347 === 0) { break 1; } elseif ($t347 === 1) { break 6; } elseif ($t347 === 2) { break 6; } elseif ($t347 === 3) { break 1; } elseif ($t347 === 4) { break 6; } elseif ($t347 === 5) { break 6; } elseif ($t347 === 6) { break 6; } elseif ($t347 === 7) { break 2; } elseif ($t347 === 8) { break 2; } elseif ($t347 === 9) { break 2; } elseif ($t347 === 10) { break 2; } else { break 6; }
} while (false);
$t348 = __loadI32((($l44 + 92) & 0xFFFFFFFF));
$t349 = __loadI32($l0 + 4728);
$t350 = __loadI64($l0 + 4736);
$l8 = $t350;
$l56 = (($l8 === 0)) ? 437376 : $t349;
$t351 = F1777::run($t348, $l56, $l8);
$t352 = $t351 & 1;
if ($t352) { break 5; }
$t353 = __loadI64($l0 + 3728);
$t354 = __loadI32($l44 + 84);
$l40 = $t354;
$t355 = !__ltu64($l40, $t353);
if ($t355) { break 2; }
$t356 = __loadI32($l0 + 3720);
$l40 = ($t356 + (__mul32($l40, 2936))) & 0xFFFFFFFF;
$t357 = F1862::run($l40);
$t358 = (($t357 & 1) === 0);
if ($t358) { break 5; }
$t359 = __loadI328U((($l40 + 2843) & 0xFFFFFFFF));
$t360 = $t359;
if ($t360) { break 5; }
$t361 = __loadF64($l40 + 2520);
$t362 = ($t361 > (0.0));
if ($t362) { break 5; }
$t363 = __loadF64($l40 + 2536);
$t364 = ($t363 > (0.0));
if ($t364) { break 5; }
$t365 = __loadF64($l40 + 2552);
$t366 = ($t365 > (0.0));
if ($t366) { break 5; }
$t367 = __loadF64($l40 + 2568);
$t368 = ($t367 > (0.0));
if ($t368) { break 5; }
$t369 = F268::run($l40);
$t370 = $t369 & 1;
if ($t370) { break 5; }
$t371 = __loadI64($l44 + 40);
$l5 = __add64($t371, 1);
$l55 = 102;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __add64($l5, -1);
$t372 = ($l5 === 0);
if ($t372) { break 7; }
do {
$t373 = __loadI32($l44 + 32);
$l40 = ($t373 + $l55) & 0xFFFFFFFF;
$t374 = __loadI328U($l40);
$t375 = ($t374 !== 3);
if ($t375) { break 1; }
$t376 = __loadI64((($l40 + 4294967234) & 0xFFFFFFFF));
$t377 = ($t376 !== 0);
if ($t377) { break 1; }
$t378 = __loadI32((($l40 + 4294967278) & 0xFFFFFFFF));
$t379 = __loadI32($l0 + 3768);
$t380 = ($t378 !== $t379);
if ($t380) { break 1; }
$l55 = ($l55 + 104) & 0xFFFFFFFF;
$t381 = __loadI32((($l40 + 4294967286) & 0xFFFFFFFF));
$t382 = F1777::run($t381, $l56, $l8);
$t383 = (($t382 & 1) === 0);
if ($t383) { continue 2; }
} while (false);
break;
}
$t384 = ((($l60 + 4294967289) & 0xFFFFFFFF) > 3);
if ($t384) { break 5; }
} while (false);
$l5 = __add64($l42, 1);
$l41 = $l42;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l43 = $l5;
$t385 = ($l51 !== $l43);
if ($t385) { break 1; }
$l41 = $l70;
$l43 = $l51;
break 3;
} while (false);
$t386 = !__ltu64($l43, $l54);
if ($t386) { break 4; }
$l8 = __add64($l41, 1);
do {
$t387 = __loadI328U((($l44 + 206) & 0xFFFFFFFF));
$t388 = (((($t387 + 4294967289) & 0xFFFFFFFF) & 255) <= 3);
if ($t388) { break 1; }
$l43 = $l8;
break 3;
} while (false);
$l5 = __add64($l43, 1);
$l41 = $l8;
$l44 = ($l44 + 104) & 0xFFFFFFFF;
$t389 = F1861::run($l44, $l23);
$t390 = (($t389 & 1) === 0);
if ($t390) { continue 1; }
break;
}
$l41 = __add64($l43, -1);
} while (false);
$l44 = 0;
$l5 = 0;
$l73 = 0;
$l55 = 0;
do {
$t391 = ($l43 === $l42);
if ($t391) { break 1; }
F138::run(($l6 + 144) & 0xFFFFFFFF, 0, 0, 0, 104, __sub64($l43, $l42), 0, 1895740777);
$t392 = __loadI32($l6 + 144);
$l55 = $t392;
$t393 = __loadI64($l6 + 160);
$l73 = $t393;
} while (false);
__storeI32($l6 + 1988, 0);
__storeI32($l6 + 1984, $l55);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = __add64($l42, $l5);
$t394 = __ltu64($l41, $l8);
if ($t394) { break 2; }
$t395 = !__ltu64($l8, $l54);
if ($t395) { break 5; }
__storeI64($l28, 0);
__storeI64($l28 + 8, 0);
__storeI64($l28 + 16, 0);
__storeI64($l6 + 2736, 0);
__storeI64($l6 + 2728, 0);
__storeI64($l6 + 2720, 0);
__storeI64($l6 + 2712, 0);
do {
$t396 = ($l52 !== 0);
if ($t396) { break 1; }
__storeI64($l6 + 2152, 0);
__storeI64($l6 + 2168, 0);
__storeI64($l6 + 2160, $l54);
__storeI32($l6 + 2152, $l50);
F353::run(($l6 + 2152) & 0xFFFFFFFF, $l54, $l54, 1895740777);
$t397 = __loadI32($l6 + 2152);
$l50 = $t397;
$t398 = __loadI64($l6 + 2168);
$l52 = $t398;
$t399 = __loadI64($l6 + 2160);
$l54 = $t399;
} while (false);
$l40 = ((($l50 + $l71) & 0xFFFFFFFF) + $l44) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l6 + 1024) & 0xFFFFFFFF, $l40, 104);
__copy($__bloodpdfEngineM, $l40, ($l6 + 2712) & 0xFFFFFFFF, 56);
__storeI64((($l40 + 96) & 0xFFFFFFFF), 0);
__storeI64((($l40 + 88) & 0xFFFFFFFF), -4294967296);
__storeI64((($l40 + 80) & 0xFFFFFFFF), 0);
__storeI64((($l40 + 72) & 0xFFFFFFFF), -4167731427214848790);
__storeI64((($l40 + 64) & 0xFFFFFFFF), 0);
__storeI64((($l40 + 56) & 0xFFFFFFFF), -4167731427214848790);
do {
$t400 = __ltu64($l5, $l73);
if ($t400) { break 1; }
F68::run(($l6 + 128) & 0xFFFFFFFF, $l55, $l5, $l73, 104, 1895740777);
__storeI64($l6 + 1984, 0);
$t401 = __loadI32($l6 + 128);
$l55 = $t401;
__storeI32($l6 + 1984, $l55);
$t402 = __loadI64($l6 + 136);
$l73 = $t402;
} while (false);
__copy($__bloodpdfEngineM, ($l55 + $l44) & 0xFFFFFFFF, ($l6 + 1024) & 0xFFFFFFFF, 104);
$l44 = ($l44 + 104) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
__storeI64($l6 + 1992, $l5);
__storeI64($l6 + 2000, $l73);
F590::run($l21, ($l6 + 1984) & 0xFFFFFFFF, $l23, $l18, $l24, $l22, $l3, $l4);
$l42 = $l43;
$t403 = __loadI64($l0 + 4904);
$t404 = __ltu64($t403, 64);
if ($t404) { continue 8; }
$t405 = __loadI328U($l0 + 5210);
F1021::run($l20, $l48, $l47, $l21, $t405);
$l42 = $l43;
continue 8;
} while (false);
F41::run(197464832, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 541);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 576);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l28, 0);
__storeI64($l28 + 8, 0);
__storeI64($l28 + 16, 0);
__storeI64($l6 + 2736, 0);
__storeI64($l6 + 2728, 0);
__storeI64($l6 + 2720, 0);
__storeI64($l6 + 2712, 0);
do {
$t406 = (((int)(($l52 === 0))) === 0);
if ($t406) { break 1; }
__storeI64($l6 + 2176, 0);
__storeI64($l6 + 2192, 0);
__storeI64($l6 + 2184, $l54);
__storeI32($l6 + 2176, $l50);
F353::run(($l6 + 2176) & 0xFFFFFFFF, $l54, $l54, 1895740777);
$t407 = __loadI32($l6 + 2176);
$l50 = $t407;
$t408 = __loadI64($l6 + 2192);
$l52 = $t408;
$t409 = __loadI64($l6 + 2184);
$l54 = $t409;
} while (false);
$l40 = ($l50 + $l71) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l6 + 1880) & 0xFFFFFFFF, $l40, 104);
__copy($__bloodpdfEngineM, $l40, ($l6 + 2712) & 0xFFFFFFFF, 56);
__storeI64($l40 + 96, 0);
__storeI64($l40 + 88, -4294967296);
__storeI64($l40 + 80, 0);
__storeI64($l40 + 72, -4167731427214848790);
__storeI64($l40 + 64, 0);
__storeI64($l40 + 56, -4167731427214848790);
F992::run($l21, ($l6 + 1880) & 0xFFFFFFFF, $l23, $l18, $l24, $l22, $l3);
$t410 = __loadI64($l0 + 4904);
$t411 = __ltu64($t410, 64);
if ($t411) { break 2; }
$t412 = __loadI328U($l0 + 5210);
F1021::run($l20, $l48, $l47, $l21, $t412);
break 2;
} while (false);
do {
$t413 = __loadI64($l0 + 4904);
$t414 = ($t413 === 0);
if ($t414) { break 1; }
$t415 = __loadI328U($l0 + 5210);
F1021::run($l20, $l48, $l47, $l21, $t415);
} while (false);
F1191::run($l0, $l44, $l48, $l47, $l3);
$t416 = __loadI64($l44 + 40);
$l8 = $t416;
$l5 = 0;
$l40 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t417 = ($l8 === $l5);
if ($t417) { break 2; }
$t418 = __loadI64($l44 + 40);
$t419 = !__ltu64($l5, $t418);
if ($t419) { break 4; }
$t420 = __loadI32($l44 + 32);
F1191::run($l0, ($t420 + $l40) & 0xFFFFFFFF, $l48, $l47, $l3);
$l40 = ($l40 + 104) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
do {
$t421 = ($l52 !== 0);
if ($t421) { break 1; }
__storeI64($l6 + 2200, 0);
__storeI64($l6 + 2216, 0);
__storeI64($l6 + 2208, $l54);
__storeI32($l6 + 2200, $l50);
F353::run(($l6 + 2200) & 0xFFFFFFFF, $l54, $l54, 1895740777);
$t422 = __loadI32($l6 + 2200);
$l50 = $t422;
$t423 = __loadI64($l6 + 2216);
$l52 = $t423;
$t424 = __loadI64($l6 + 2208);
$l54 = $t424;
} while (false);
$l40 = ($l50 + $l71) & 0xFFFFFFFF;
$t425 = __loadI32($l40 + 32);
$t426 = __loadI64($l40 + 40);
$t427 = __loadI64($l40 + 48);
F142::run($t425, $t426, $t427);
__storeI64($l40 + 48, 0);
__storeI64($l40 + 40, 0);
__storeI64($l40 + 32, 0);
} while (false);
$l42 = __add64($l42, 1);
continue 2;
} while (false);
break;
}
F41::run(947870388, 508);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l6 + 2728, $l52);
__storeI64($l6 + 2720, $l51);
__storeI32($l6 + 2716, $l49);
__storeI32($l6 + 2712, $l50);
F590::run($l21, ($l6 + 2712) & 0xFFFFFFFF, $l23, $l18, $l24, $l22, $l3, $l4);
break 2;
} while (false);
F142::run($l50, $l54, $l52);
} while (false);
do {
do {
$t428 = $l65;
if ($t428) { break 1; }
$t429 = __loadI64($l0 + 4760);
$t430 = !__ltu64($l7, $t429);
if ($t430) { break 4; }
$t431 = __loadI32($l0 + 4752);
F1527::run($l21, ($t431 + $l46) & 0xFFFFFFFF, ($l6 + 2008) & 0xFFFFFFFF, (($l63 === 0)) ? 437376 : $l62, $l63, $l23, $l18, $l24, $l22, $l3);
$t432 = ($l64 === 0);
if ($t432) { break 2; }
F70::run($l62);
break 2;
} while (false);
do {
$t433 = ($l64 === 0);
if ($t433) { break 1; }
F70::run($l62);
} while (false);
$t434 = __loadI32($l6 + 2008);
$t435 = __loadI64($l6 + 2024);
F142::run($t434, 0, $t435);
} while (false);
$t436 = __loadI64($l0 + 4760);
$t437 = !__ltu64($l7, $t436);
if ($t437) { break 4; }
F1860::run($l21);
$t438 = __loadI328U($l0 + 5210);
F1021::run($l20, $l48, $l47, $l21, $t438);
__storeI64($l6 + 1872, 0);
__storeI64($l6 + 1864, 0);
__storeI64($l6 + 1856, 0);
do {
do {
do {
do {
$t439 = ($l39 === 0);
if ($t439) { break 1; }
F427::run(0, 0, 0);
$t440 = __loadI64($l0 + 4760);
$t441 = !__ltu64($l7, $t440);
if ($t441) { break 9; }
$l40 = 1;
do {
$t442 = __loadI32($l0 + 4752);
$t443 = __loadI64((((($t442 + $l46) & 0xFFFFFFFF) + 328) & 0xFFFFFFFF));
$t444 = (((int)(($t443 === 0))) === 0);
if ($t444) { break 1; }
$t445 = F428::run($l17);
$l40 = $t445;
} while (false);
$l55 = $l40 & 1;
$t446 = __loadI64($l0 + 4880);
$l5 = __add64($t446, 1);
$l40 = 60;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __add64($l5, -1);
$t447 = ($l5 === 0);
if ($t447) { break 3; }
$t448 = __loadI32($l0 + 4872);
$l44 = ($t448 + $l40) & 0xFFFFFFFF;
$l40 = ($l40 + 64) & 0xFFFFFFFF;
$t449 = __loadI32($l44);
$t450 = ($t449 !== $l45);
if ($t450) { continue 1; }
break;
}
$l44 = 1;
break 3;
} while (false);
$t451 = __loadI64($l0 + 4760);
$t452 = __ltu64($l7, $t451);
if ($t452) { break 3; }
F41::run(947870388, 855);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t453 = __loadI328U($l0 + 5212);
$l44 = $t453;
} while (false);
$t454 = __loadI328U($l26);
$l40 = $t454;
__storeI328($l26, 0);
$t455 = ($l40 === 0);
if ($t455) { break 2; }
__copy($__bloodpdfEngineM, ($l6 + 1352) & 0xFFFFFFFF, $l10, 504);
$l40 = 1;
__storeI328($l6 + 1191, $l44 & 1);
__storeI328($l6 + 1190, $l55);
$t456 = __loadI328U($l0 + 5210);
$l57 = $t456;
__storeI328($l6 + 1189, $l57);
F99::run($l12, $l13);
do {
do {
$t457 = __loadI64($l0 + 3064);
$l8 = $t457;
$t458 = (((int)(($l8 === 0))) === 0);
if ($t458) { break 1; }
$l8 = 0;
$l55 = 0;
break 2;
} while (false);
$l5 = 0;
F138::run(($l6 + 104) & 0xFFFFFFFF, 0, 0, 0, 4, $l8, 0, 2908672745);
$t459 = __loadI32($l0 + 3056);
$l40 = $t459;
$l44 = 2;
$t460 = __loadI32($l6 + 104);
$l55 = $t460;
$t461 = __loadI64($l6 + 120);
$l41 = $t461;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t462 = ($l8 === $l5);
if ($t462) { break 2; }
$t463 = __loadI3216U((($l40 + 2) & 0xFFFFFFFF));
$l56 = $t463;
$t464 = __loadI3216U($l40);
$l60 = $t464;
do {
$t465 = __ltu64($l5, $l41);
if ($t465) { break 1; }
F68::run(($l6 + 88) & 0xFFFFFFFF, $l55, $l5, $l41, 4, 2908672745);
$t466 = __loadI32($l6 + 88);
$l55 = $t466;
$t467 = __loadI64($l6 + 96);
$l41 = $t467;
} while (false);
$l59 = ($l55 + $l44) & 0xFFFFFFFF;
__storeI3216($l59, $l56);
__storeI3216((($l59 + 4294967294) & 0xFFFFFFFF), $l60);
$l5 = __add64($l5, 1);
$l40 = ($l40 + 6) & 0xFFFFFFFF;
$l44 = ($l44 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l40 = (int)(($l41 === 0));
} while (false);
do {
$t468 = __loadI328U($l0 + 3180);
$t469 = ($t468 !== 1);
if ($t469) { break 1; }
$t470 = __loadI64($l20);
$l5 = $t470;
__storeI64($l20, 0);
$t471 = __loadI64($l20 + 8);
$l41 = $t471;
__storeI64($l20 + 8, 0);
$t472 = __loadI64($l20 + 16);
$l42 = $t472;
__storeI64($l20 + 16, 0);
__storeI64($l6 + 2728, $l42);
__storeI64($l6 + 2720, $l41);
__storeI64($l6 + 2712, $l5);
do {
$t473 = __loadI64($l6 + 1688);
$t474 = ($t473 === 0);
if ($t474) { break 1; }
$t475 = __loadI6432U($l6 + 1672);
F70::run($t475);
} while (false);
$t476 = __loadI64($l6 + 2728);
__storeI64($l31 + 16, $t476);
$t477 = __loadI64($l6 + 2720);
__storeI64($l31 + 8, $t477);
$t478 = __loadI64($l6 + 2712);
__storeI64($l31, $t478);
__storeI328($l6 + 1848, 1);
} while (false);
F120::run(($l6 + 72) & 0xFFFFFFFF, $l13);
$t479 = __loadI64($l6 + 80);
$l5 = $t479;
$t480 = __loadI32($l6 + 72);
$l44 = $t480;
do {
do {
do {
$t481 = (($l57 & 1) === 0);
if ($t481) { break 1; }
F1508::run($l44, $l5, 0, $l11);
$t482 = __loadI32($l0 + 3392);
$t483 = __loadI64($l0 + 3400);
$l5 = $t483;
$t484 = F1637::run(($l6 + 1352) & 0xFFFFFFFF, $l48, $l47, (($l5 === 0)) ? 437376 : $t482, $l5, (($l8 === 0)) ? 437376 : $l55, $l8, ($l6 + 1189) & 0xFFFFFFFF);
$l43 = $t484;
$t485 = ($l40 === 0);
if ($t485) { break 2; }
break 3;
} while (false);
$t486 = F1637::run(($l6 + 1352) & 0xFFFFFFFF, $l48, $l47, $l44, $l5, (($l8 === 0)) ? 437376 : $l55, $l8, ($l6 + 1189) & 0xFFFFFFFF);
$l43 = $t486;
$t487 = $l40;
if ($t487) { break 2; }
} while (false);
F70::run($l55);
} while (false);
__copy($__bloodpdfEngineM, $l37, ($l6 + 1352) & 0xFFFFFFFF, 504);
$l53 = ($l43 & 0xFFFFFFFF);
do {
$t488 = __loadI328U($l26);
$t489 = ($t488 !== 1);
if ($t489) { break 1; }
F396::run($l26);
} while (false);
__storeI328($l26, 1);
__copy($__bloodpdfEngineM, $l16, ($l6 + 513) & 0xFFFFFFFF, 511);
do {
$t490 = ($l53 === 0);
if ($t490) { break 1; }
$t491 = __loadI64($l0 + 4760);
$l52 = $t491;
$t492 = !__ltu64($l7, $l52);
if ($t492) { break 8; }
$t493 = __loadI32($l0 + 4752);
$l49 = $t493;
$l58 = ($l49 + $l46) & 0xFFFFFFFF;
$l50 = ($l58 + 568) & 0xFFFFFFFF;
$t494 = __loadI32($l58 + 568);
$t495 = __loadI64($l58 + 584);
$l5 = $t495;
$l40 = (int)(($l5 < -6917529027641081856));
$l59 = ($l40) ? $l50 : $t494;
$t496 = __loadI64($l58 + 576);
$l41 = ($l40) ? ((__shru64($l5, 56)) & 31) : $t496;
$l57 = ($l41 & 0xFFFFFFFF);
$l39 = ($l45 ^ 4294967295) & 1;
$l60 = (int)(($l7 === 0));
$t497 = __loadI32($l0 + 4968);
$l56 = $t497;
$t498 = __loadI64($l0 + 4976);
$l42 = $t498;
$l5 = 0;
$l44 = 0;
$t499 = __loadI328U($l58 + 892);
$l62 = $t499;
$l71 = $l62 & 255;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t500 = ($l42 === $l5);
if ($t500) { break 2; }
do {
$l40 = ($l56 + $l44) & 0xFFFFFFFF;
$t501 = __loadI64((($l40 + 16) & 0xFFFFFFFF));
$l8 = $t501;
$t502 = __loadI64((($l40 + 8) & 0xFFFFFFFF));
$l55 = (int)(($l8 < -6917529027641081856));
$t503 = ((($l55) ? ((__shru64($l8, 56)) & 31) : $t502) !== $l41);
if ($t503) { break 1; }
do {
$t504 = ($l41 === 0);
if ($t504) { break 1; }
$t505 = __loadI32($l40);
$t506 = F20::run(($l55) ? $l40 : $t505, $l59, $l57);
$t507 = $t506;
if ($t507) { break 2; }
} while (false);
$t508 = __loadI328U((($l40 + 24) & 0xFFFFFFFF));
$t509 = ($l60 ^ $t508) & 1;
if ($t509) { break 1; }
$t510 = __loadI328U((($l40 + 25) & 0xFFFFFFFF));
$t511 = (($l45 & 1) === $t510);
if ($t511) { break 1; }
$t512 = __loadI328U((($l40 + 26) & 0xFFFFFFFF));
$t513 = ($l71 === $t512);
if ($t513) { break 4; }
} while (false);
$l5 = __add64($l5, 1);
$l44 = ($l44 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t514 = __loadI64($l0 + 4952);
$l5 = $t514;
__copy($__bloodpdfEngineM, ($l6 + 2712) & 0xFFFFFFFF, $l58, 568);
F1863::run(($l6 + 2712) & 0xFFFFFFFF);
$t515 = __loadI32($l0 + 4944);
$l40 = $t515;
do {
$t516 = __loadI64($l0 + 4960);
$l8 = $t516;
$t517 = __ltu64($l5, $l8);
if ($t517) { break 1; }
F68::run(($l6 + 56) & 0xFFFFFFFF, $l40, $l5, $l8, 568, 3031297277);
$t518 = __loadI32($l6 + 56);
$l40 = $t518;
$t519 = __loadI64($l6 + 64);
$l8 = $t519;
__storeI64($l0 + 4944, 0);
__storeI64($l0 + 4960, $l8);
__storeI32($l0 + 4944, $l40);
} while (false);
__copy($__bloodpdfEngineM, ($l40 + (__mul32((($l5 & 0xFFFFFFFF)), 568))) & 0xFFFFFFFF, ($l6 + 2712) & 0xFFFFFFFF, 568);
__storeI64($l0 + 4952, __add64($l5, 1));
$t520 = __loadI64($l50 + 16);
$l8 = $t520;
__storeI64($l6 + 2688, $l8);
$t521 = __loadI64($l50);
__storeI64($l6 + 2672, $t521);
$t522 = __loadI64($l50 + 8);
__storeI64($l6 + 2680, $t522);
do {
do {
$t523 = ($l8 > 0);
if ($t523) { break 1; }
$t524 = ($l8 !== -5764607523034234880);
if ($t524) { break 2; }
} while (false);
F179::run(($l6 + 2672) & 0xFFFFFFFF);
} while (false);
__storeI328($l6 + 2698, $l62);
__storeI328($l6 + 2697, $l39);
__storeI328($l6 + 2696, $l60);
do {
$t525 = __loadI64($l0 + 4984);
$l8 = $t525;
$t526 = __ltu64($l42, $l8);
if ($t526) { break 1; }
F180::run(($l6 + 40) & 0xFFFFFFFF, $l56, $l42, $l8, 32, 3031297277);
$t527 = __loadI32($l6 + 40);
$l56 = $t527;
$t528 = __loadI64($l6 + 48);
$l8 = $t528;
__storeI64($l0 + 4968, 0);
__storeI64($l0 + 4984, $l8);
__storeI32($l0 + 4968, $l56);
} while (false);
$l40 = ($l56 + (((($l42 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t529 = __loadI64($l6 + 2696);
__storeI64($l40 + 24, $t529);
$t530 = __loadI64($l6 + 2688);
__storeI64($l40 + 16, $t530);
$t531 = __loadI64($l6 + 2680);
__storeI64($l40 + 8, $t531);
$t532 = __loadI64($l6 + 2672);
__storeI64($l40, $t532);
__storeI64($l0 + 4976, __add64($l42, 1));
$t533 = __loadI64($l0 + 4760);
$l52 = $t533;
$t534 = __loadI32($l0 + 4752);
$l49 = $t534;
} while (false);
$t535 = !__ltu64($l7, $l52);
if ($t535) { break 9; }
$l40 = ($l49 + $l46) & 0xFFFFFFFF;
$t536 = __loadF64($l40 + 864);
$l68 = $t536;
$t537 = __loadF64($l40 + 856);
$l69 = $t537;
$t538 = __loadF64($l40 + 832);
$l80 = $t538;
$t539 = __loadF64($l40 + 824);
$l79 = $t539;
do {
$t540 = __loadI64($l0 + 4768);
$t541 = ($t540 !== 0);
if ($t541) { break 1; }
__storeI64($l6 + 2128, 0);
__storeI64($l6 + 2144, 0);
__storeI64($l6 + 2136, $l52);
__storeI32($l6 + 2128, $l49);
F363::run(($l6 + 2128) & 0xFFFFFFFF, $l52, $l52, 1895740777);
$t542 = __loadI32($l6 + 2128);
$l49 = $t542;
__storeI32($l0 + 4752, $l49);
$t543 = __loadI64($l6 + 2136);
__storeI64($l0 + 4760, $t543);
$t544 = __loadI64($l6 + 2144);
__storeI64($l0 + 4768, $t544);
} while (false);
$l40 = ($l49 + $l46) & 0xFFFFFFFF;
$t545 = __loadI64($l40 + 632);
__storeI64($l6 + 456, $t545);
$t546 = __loadI64($l40 + 624);
__storeI64($l6 + 448, $t546);
$t547 = __loadI64($l40 + 616);
__storeI64($l6 + 440, $t547);
__storeI64($l40 + 616, 0);
__storeI64($l40 + 624, 0);
__storeI64($l40 + 632, 0);
$t548 = __loadI64($l0 + 4760);
$l8 = $t548;
$t549 = !__ltu64($l7, $l8);
if ($t549) { break 10; }
$t550 = __loadI32($l0 + 4752);
$l40 = $t550;
do {
$t551 = __loadI64($l0 + 4768);
$t552 = ($t551 !== 0);
if ($t552) { break 1; }
__storeI64($l6 + 2104, 0);
__storeI64($l6 + 2120, 0);
__storeI64($l6 + 2112, $l8);
__storeI32($l6 + 2104, $l40);
F363::run(($l6 + 2104) & 0xFFFFFFFF, $l8, $l8, 1895740777);
$t553 = __loadI32($l6 + 2104);
$l40 = $t553;
__storeI32($l0 + 4752, $l40);
$t554 = __loadI64($l6 + 2112);
__storeI64($l0 + 4760, $t554);
$t555 = __loadI64($l6 + 2120);
__storeI64($l0 + 4768, $t555);
} while (false);
$l40 = ($l40 + $l46) & 0xFFFFFFFF;
$t556 = __loadI64($l40 + 640);
$l8 = $t556;
__storeI64($l40 + 640, 0);
$t557 = __loadI64($l40 + 648);
$l41 = $t557;
__storeI64($l40 + 648, 0);
$t558 = __loadI64($l40 + 656);
$l42 = $t558;
__storeI64($l40 + 656, 0);
__storeI64($l30 + 16, $l42);
__storeI64($l30 + 8, $l41);
__storeI64($l30, $l8);
$t559 = __loadI64($l0 + 4760);
$l8 = $t559;
$t560 = !__ltu64($l7, $l8);
if ($t560) { break 11; }
$t561 = __loadI32($l0 + 4752);
$l40 = $t561;
do {
$t562 = __loadI64($l0 + 4768);
$t563 = ($t562 !== 0);
if ($t563) { break 1; }
__storeI64($l6 + 2080, 0);
__storeI64($l6 + 2096, 0);
__storeI64($l6 + 2088, $l8);
__storeI32($l6 + 2080, $l40);
F363::run(($l6 + 2080) & 0xFFFFFFFF, $l8, $l8, 1895740777);
$t564 = __loadI32($l6 + 2080);
$l40 = $t564;
__storeI32($l0 + 4752, $l40);
$t565 = __loadI64($l6 + 2088);
__storeI64($l0 + 4760, $t565);
$t566 = __loadI64($l6 + 2096);
__storeI64($l0 + 4768, $t566);
} while (false);
$l44 = ($l45 + 1) & 0xFFFFFFFF;
$l55 = ($l5 & 0xFFFFFFFF);
$l40 = ($l40 + $l46) & 0xFFFFFFFF;
$t567 = __loadI64($l40 + 664);
$l5 = $t567;
__storeI64($l40 + 664, 0);
$t568 = __loadI64($l40 + 672);
$l8 = $t568;
__storeI64($l40 + 672, 0);
$t569 = __loadI64($l40 + 680);
$l41 = $t569;
__storeI64($l40 + 680, 0);
__storeI64($l29 + 16, $l41);
__storeI64($l29 + 8, $l8);
__storeI64($l29, $l5);
$t570 = __loadI32($l0 + 4992);
$l40 = $t570;
do {
$t571 = __loadI64($l0 + 5000);
$l5 = $t571;
$t572 = __loadI64($l0 + 5008);
$l8 = $t572;
$t573 = __ltu64($l5, $l8);
if ($t573) { break 1; }
F68::run(($l6 + 24) & 0xFFFFFFFF, $l40, $l5, $l8, 136, 1895740777);
$t574 = __loadI32($l6 + 24);
$l40 = $t574;
$t575 = __loadI64($l6 + 32);
$l8 = $t575;
__storeI64($l0 + 4992, 0);
__storeI64($l0 + 5008, $l8);
__storeI32($l0 + 4992, $l40);
} while (false);
$l40 = ($l40 + (__mul32((($l5 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l40, ($l6 + 440) & 0xFFFFFFFF, 72);
__storeI3216($l40 + 128, $l55);
__storeI32($l40 + 124, $l44);
__storeI32($l40 + 120, $l53);
__storeF64($l40 + 112, $l68);
__storeF64($l40 + 104, $l69);
__storeF64($l40 + 96, $l80);
__storeF64($l40 + 88, $l79);
__storeF64($l40 + 80, $l47);
__storeF64($l40 + 72, $l48);
__storeI64($l0 + 5000, __add64($l5, 1));
} while (false);
do {
$l5 = __shru64($l43, 32);
$t576 = ($l5 === 0);
if ($t576) { break 1; }
$l44 = ($l5 & 0xFFFFFFFF);
$t577 = __loadI32($l0 + 5016);
$l40 = $t577;
do {
$t578 = __loadI64($l0 + 5024);
$l5 = $t578;
$t579 = __loadI64($l0 + 5032);
$l8 = $t579;
$t580 = __ltu64($l5, $l8);
if ($t580) { break 1; }
F68::run(($l6 + 8) & 0xFFFFFFFF, $l40, $l5, $l8, 16, 1895740777);
$t581 = __loadI32($l6 + 8);
$l40 = $t581;
$t582 = __loadI64($l6 + 16);
$l8 = $t582;
__storeI64($l0 + 5016, 0);
__storeI64($l0 + 5032, $l8);
__storeI32($l0 + 5016, $l40);
} while (false);
$l40 = ($l40 + (((($l5 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l40 + 12, $l44);
__storeI32($l40 + 8, $l45);
__storeF64($l40, $l47);
__storeI64($l0 + 5024, __add64($l5, 1));
} while (false);
$t583 = __loadI64($l0 + 4760);
$l5 = $t583;
$t584 = !__ltu64($l7, $l5);
if ($t584) { break 11; }
$t585 = __loadI32($l0 + 4752);
$l40 = $t585;
do {
$t586 = __loadI64($l0 + 4768);
$t587 = ($t586 !== 0);
if ($t587) { break 1; }
__storeI64($l6 + 2056, 0);
__storeI64($l6 + 2072, 0);
__storeI64($l6 + 2064, $l5);
__storeI32($l6 + 2056, $l40);
F363::run(($l6 + 2056) & 0xFFFFFFFF, $l5, $l5, 1895740777);
$t588 = __loadI32($l6 + 2056);
$l40 = $t588;
__storeI32($l0 + 4752, $l40);
$t589 = __loadI64($l6 + 2064);
__storeI64($l0 + 4760, $t589);
$t590 = __loadI64($l6 + 2072);
__storeI64($l0 + 4768, $t590);
} while (false);
$l40 = ($l40 + $l46) & 0xFFFFFFFF;
$t591 = __loadI32($l40 + 320);
$t592 = __loadI64($l40 + 328);
$t593 = __loadI64($l40 + 336);
F430::run($t591, $t592, $t593);
__storeI64($l40 + 336, 0);
__storeI64($l40 + 328, 0);
__storeI64($l40 + 320, 0);
break 2;
} while (false);
$l40 = 1;
do {
$t594 = __loadI32($l0 + 4752);
$t595 = __loadI64((((($t594 + $l46) & 0xFFFFFFFF) + 328) & 0xFFFFFFFF));
$t596 = (((int)(($t595 === 0))) === 0);
if ($t596) { break 1; }
$t597 = F428::run($l17);
$l40 = $t597;
} while (false);
$t598 = __loadI328U($l0 + 5210);
F1639::run(($l6 + 1192) & 0xFFFFFFFF, $l20, $l48, $l47, ($l6 + 1856) & 0xFFFFFFFF, $t598, $l40);
__copy($__bloodpdfEngineM, $l38, ($l6 + 1192) & 0xFFFFFFFF, 160);
$t599 = __loadI64($l0 + 4928);
$l5 = $t599;
$t600 = !__ltu64($l7, $l5);
if ($t600) { break 11; }
$t601 = __loadI32($l0 + 4920);
$l40 = $t601;
do {
$t602 = __loadI64($l0 + 4936);
$t603 = ($t602 !== 0);
if ($t603) { break 1; }
__storeI64($l6 + 2032, 0);
__storeI64($l6 + 2048, 0);
__storeI64($l6 + 2040, $l5);
__storeI32($l6 + 2032, $l40);
F426::run(($l6 + 2032) & 0xFFFFFFFF, $l5, $l5, 1895740777);
$t604 = __loadI32($l6 + 2032);
$l40 = $t604;
__storeI32($l25, $l40);
$t605 = __loadI64($l6 + 2040);
__storeI64($l25 + 8, $t605);
$t606 = __loadI64($l6 + 2048);
__storeI64($l25 + 16, $t606);
} while (false);
do {
$l40 = ($l40 + (__mul32($l45, 168))) & 0xFFFFFFFF;
$t607 = __loadI328U($l40);
$t608 = ($t607 !== 1);
if ($t608) { break 1; }
F1857::run($l40);
} while (false);
__storeI328($l40, 1);
__copy($__bloodpdfEngineM, ($l40 + 1) & 0xFFFFFFFF, ($l6 + 273) & 0xFFFFFFFF, 167);
} while (false);
F1841::run($l24, $l67);
F352::run($l22, $l66);
$l7 = __add64($l7, 1);
__storeI64($l0 + 5152, $l7);
continue 2;
} while (false);
break;
}
F41::run(947870388, 658);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 676);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 699);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 765);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 789);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 821);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 827);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 842);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(947870388, 881);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l6 + 3280) & 0xFFFFFFFF;
}
}
