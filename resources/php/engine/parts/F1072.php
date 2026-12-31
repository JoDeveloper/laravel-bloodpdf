<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1072 {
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
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0.0;
$l14 = ($__bloodpdfEngineG0 - 11616) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
do {
do {
$t0 = __loadI64($l2 + 8);
$l15 = $t0;
$t1 = ($l15 !== 0);
if ($t1) { break 1; }
$l12 = 0;
break 2;
} while (false);
$l16 = ($l14 + 1024) & 0xFFFFFFFF;
$l17 = __divu64($l15, 3);
$l18 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2 = __ltu64($l18, $l17);
if ($t2) { break 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l18 === 0);
if ($t3) { break 4; }
$l19 = (__ltu64($l15, $l18)) ? $l18 : $l15;
$l20 = __mul32((($l18 & 0xFFFFFFFF)), 80);
$l21 = 0;
$l22 = 0;
$l23 = $l18;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t4 = ($l23 === $l19);
if ($t4) { break 1; }
$l24 = __sub64($l23, $l18);
$t5 = __loadI64($l2 + 8);
$l17 = $t5;
$t6 = !__ltu64($l24, $l17);
if ($t6) { break 2; }
$t7 = !__ltu64($l23, $l17);
if ($t7) { break 3; }
$t8 = __loadI32($l2);
$l25 = $t8;
$l26 = __mul32((($l23 & 0xFFFFFFFF)), 80);
$t9 = F1073::run(($l25 + (__mul32((($l24 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF, ($l25 + $l26) & 0xFFFFFFFF);
$t10 = (($t9 & 1) === 0);
if ($t10) { break 7; }
do {
$t11 = __loadI64($l2 + 16);
$t12 = ($t11 !== 0);
if ($t12) { break 1; }
__storeI64($l14 + 8200, 0);
__storeI64($l14 + 8216, 0);
__storeI64($l14 + 8208, $l17);
__storeI32($l14 + 8200, $l25);
F1074::run(($l14 + 8200) & 0xFFFFFFFF, $l17, $l17);
$t13 = __loadI32($l14 + 8200);
$l25 = $t13;
__storeI32($l2, $l25);
$t14 = __loadI64($l14 + 8208);
__storeI64($l2 + 8, $t14);
$t15 = __loadI64($l14 + 8216);
__storeI64($l2 + 16, $t15);
} while (false);
$l25 = ($l25 + $l26) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l14 + 8048) & 0xFFFFFFFF, $l25, 80);
__storeI64($l25 + 4, 0);
__storeI32($l25, 309776);
__storeI64($l25 + 12, 0);
__storeI32($l25 + 20, 0);
__storeI32($l25 + 24, 309776);
__fill($__bloodpdfEngineM, ($l25 + 28) & 0xFFFFFFFF, 0, 45);
$l26 = $l22;
$l17 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = __loadI64($l2 + 8);
$l24 = $t16;
do {
$l27 = __add64($l18, $l17);
$t17 = !__ltu64($l27, $l18);
if ($t17) { break 1; }
$t18 = __loadI32($l2);
$l28 = $t18;
break 8;
} while (false);
$t19 = !__ltu64($l17, $l24);
if ($t19) { break 5; }
$t20 = __loadI32($l2);
$l28 = $t20;
$t21 = F1073::run(($l28 + $l26) & 0xFFFFFFFF, ($l14 + 8048) & 0xFFFFFFFF);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 7; }
do {
$t23 = __loadI64($l2 + 16);
$t24 = ($t23 !== 0);
if ($t24) { break 1; }
__storeI64($l14 + 8176, 0);
__storeI64($l14 + 8192, 0);
__storeI64($l14 + 8184, $l24);
__storeI32($l14 + 8176, $l28);
F1074::run(($l14 + 8176) & 0xFFFFFFFF, $l24, $l24);
$t25 = __loadI64($l14 + 8184);
$l24 = $t25;
__storeI64($l2 + 8, $l24);
$t26 = __loadI32($l14 + 8176);
$l28 = $t26;
__storeI32($l2, $l28);
$t27 = __loadI64($l14 + 8192);
__storeI64($l2 + 16, $t27);
} while (false);
$l25 = ($l28 + $l26) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l14 + 7968) & 0xFFFFFFFF, $l25, 80);
__storeI64((($l25 + 4) & 0xFFFFFFFF), 0);
__storeI32($l25, 309776);
__storeI64((($l25 + 12) & 0xFFFFFFFF), 0);
__storeI32((($l25 + 20) & 0xFFFFFFFF), 0);
__storeI32((($l25 + 24) & 0xFFFFFFFF), 309776);
__fill($__bloodpdfEngineM, ($l25 + 28) & 0xFFFFFFFF, 0, 45);
$t28 = !__ltu64($l27, $l24);
if ($t28) { break 6; }
do {
$t29 = __loadI64($l2 + 16);
$t30 = ($t29 !== 0);
if ($t30) { break 1; }
__storeI64($l14 + 8152, 0);
__storeI64($l14 + 8168, 0);
__storeI64($l14 + 8160, $l24);
__storeI32($l14 + 8152, $l28);
F1074::run(($l14 + 8152) & 0xFFFFFFFF, $l24, $l24);
$t31 = __loadI32($l14 + 8152);
$l28 = $t31;
__storeI32($l2, $l28);
$t32 = __loadI64($l14 + 8160);
__storeI64($l2 + 8, $t32);
$t33 = __loadI64($l14 + 8168);
__storeI64($l2 + 16, $t33);
} while (false);
$l25 = ((($l28 + $l20) & 0xFFFFFFFF) + $l26) & 0xFFFFFFFF;
F1075::run($l25);
__copy($__bloodpdfEngineM, $l25, ($l14 + 7968) & 0xFFFFFFFF, 80);
$l26 = ($l26 - $l20) & 0xFFFFFFFF;
$l17 = __sub64($l17, $l18);
continue 1;
}
} while (false);
$l18 = __divu64($l18, 3);
continue 9;
} while (false);
F41::run(438312298, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(438312298, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(438312298, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(438312298, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t34 = !__ltu64($l27, $l24);
if ($t34) { break 3; }
do {
$t35 = __loadI64($l2 + 16);
$t36 = ($t35 !== 0);
if ($t36) { break 1; }
__storeI64($l14 + 8128, 0);
__storeI64($l14 + 8144, 0);
__storeI64($l14 + 8136, $l24);
__storeI32($l14 + 8128, $l28);
F1074::run(($l14 + 8128) & 0xFFFFFFFF, $l24, $l24);
$t37 = __loadI32($l14 + 8128);
$l28 = $t37;
__storeI32($l2, $l28);
$t38 = __loadI64($l14 + 8136);
__storeI64($l2 + 8, $t38);
$t39 = __loadI64($l14 + 8144);
__storeI64($l2 + 16, $t39);
} while (false);
$l25 = ($l28 + (__mul32((($l27 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF;
F1075::run($l25);
__copy($__bloodpdfEngineM, $l25, ($l14 + 8048) & 0xFFFFFFFF, 80);
} while (false);
$l23 = __add64($l23, 1);
$l22 = ($l22 + 80) & 0xFFFFFFFF;
$l21 = __add64($l21, 1);
continue 1;
}
} while (false);
break;
}
F41::run(438312298, 117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = __add64((__mul64($l18, 3)), 1);
continue 1;
}
} while (false);
do {
do {
$t40 = __loadI64($l3 + 152);
$l29 = $t40;
$t41 = !__ltu64($l4, $l29);
if ($t41) { break 1; }
$t42 = __loadI32($l2);
$l22 = $t42;
$t43 = __loadI64($l2 + 8);
$l24 = $t43;
$t44 = __loadI32($l3 + 144);
$l30 = $t44;
$l31 = ($l30 + (__mul32($l4, 28))) & 0xFFFFFFFF;
$t45 = __loadI328U($l31 + 27);
$t46 = ($t45 !== 1);
if ($t46) { break 2; }
$l17 = $l24;
$l25 = $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t47 = ($l17 === 0);
if ($t47) { break 3; }
__storeI64($l14 + 1008, 0);
__storeI64($l14 + 1000, 97);
__storeI32($l14 + 996, 0);
__storeI32($l14 + 992, 283750);
do {
do {
do {
do {
do {
$t48 = F58::run(($l14 + 992) & 0xFFFFFFFF, $l25);
$l26 = $t48;
$t49 = (__s32($l26) <= __s32(4294967295));
if ($t49) { break 1; }
$t50 = ($l26 >= 32);
if ($t50) { break 2; }
$l26 = (1 << ($l26 & 31)) & 0xFFFFFFFF;
break 4;
} while (false);
$t51 = __loadI64((($l25 + 16) & 0xFFFFFFFF));
$l18 = $t51;
$t52 = __loadI64((($l25 + 8) & 0xFFFFFFFF));
$l26 = (int)(($l18 < -6917529027641081856));
$l18 = ($l26) ? ((__shru64($l18, 56)) & 31) : $t52;
$t53 = ($l18 === 4);
if ($t53) { break 2; }
$t54 = ($l18 !== 12);
if ($t54) { break 4; }
$t55 = __loadI32($l25);
$t56 = F20::run(($l26) ? $l25 : $t55, 264290, 12);
$t57 = $t56;
if ($t57) { break 4; }
$l26 = 64;
break 3;
} while (false);
F40::run(438312298, 154);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t58 = __loadI32($l25);
$t59 = __loadI32((($l26) ? $l25 : $t58));
$t60 = ($t59 !== 1953394534);
if ($t60) { break 2; }
$l26 = 121;
} while (false);
__storeI64($l14 + 984, 0);
__storeI64($l14 + 976, 7);
__storeI32($l14 + 972, 0);
__storeI32($l14 + 968, 264307);
do {
do {
do {
$l28 = ($l25 + 24) & 0xFFFFFFFF;
$t61 = F674::run($l28, ($l14 + 968) & 0xFFFFFFFF);
$t62 = $t61 & 1;
if ($t62) { break 1; }
__storeI64($l14 + 960, 0);
__storeI64($l14 + 952, 5);
__storeI32($l14 + 948, 0);
__storeI32($l14 + 944, 264785);
$t63 = F674::run($l28, ($l14 + 944) & 0xFFFFFFFF);
$t64 = (($t63 & 1) === 0);
if ($t64) { break 2; }
} while (false);
$t65 = __loadI328U($l0 + 2932);
$l26 = $t65 & ($l26 ^ 4294967295);
break 2;
} while (false);
$t66 = __loadI328U($l0 + 2932);
$l26 = $t66 | $l26;
} while (false);
__storeI328($l0 + 2932, $l26);
} while (false);
$l17 = __add64($l17, -1);
$l25 = ($l25 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(438312298, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l14 + 7960, 0);
__storeI64($l14 + 7952, 0);
__storeI64($l14 + 7944, 0);
$l17 = 0;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = ($l22 + (__mul32((($l17 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t67 = ($l24 === $l17);
if ($t67) { break 2; }
__storeI64($l14 + 936, 0);
__storeI64($l14 + 928, 2);
__storeI32($l14 + 924, 0);
__storeI32($l14 + 920, 301596);
do {
do {
$t68 = F165::run($l25, ($l14 + 920) & 0xFFFFFFFF);
$t69 = $t68 & 1;
if ($t69) { break 1; }
$l26 = ($l25 + 24) & 0xFFFFFFFF;
F59::run(($l14 + 432) & 0xFFFFFFFF, $l26);
__storeI64($l14 + 888, 0);
__storeI64($l14 + 880, 6);
__storeI32($l14 + 876, 0);
__storeI32($l14 + 872, 263679);
$t70 = __loadI64($l14 + 448);
$l18 = $t70;
__storeI64($l14 + 912, $l18);
$t71 = __loadI64($l14 + 440);
__storeI64($l14 + 904, $t71);
$t72 = __loadI64($l14 + 432);
__storeI64($l14 + 896, $t72);
$t73 = F674::run(($l14 + 896) & 0xFFFFFFFF, ($l14 + 872) & 0xFFFFFFFF);
$l28 = $t73;
do {
$t74 = ($l18 < 1);
if ($t74) { break 1; }
F61::run(($l14 + 896) & 0xFFFFFFFF);
} while (false);
do {
$t75 = $l28 & 1;
if ($t75) { break 1; }
$t76 = F1060::run($l26);
$t77 = (($t76 & 1) === 0);
if ($t77) { break 3; }
} while (false);
$l17 = __add64($l17, 1);
F59::run(($l14 + 408) & 0xFFFFFFFF, $l26);
__storeI64($l14 + 840, 0);
__storeI64($l14 + 832, 6);
__storeI32($l14 + 828, 0);
__storeI32($l14 + 824, 263679);
$t78 = __loadI64($l14 + 424);
$l18 = $t78;
__storeI64($l14 + 864, $l18);
$t79 = __loadI64($l14 + 416);
__storeI64($l14 + 856, $t79);
$t80 = __loadI64($l14 + 408);
__storeI64($l14 + 848, $t80);
$t81 = F674::run(($l14 + 848) & 0xFFFFFFFF, ($l14 + 824) & 0xFFFFFFFF);
$l25 = $t81;
do {
$t82 = ($l18 < 1);
if ($t82) { break 1; }
F61::run(($l14 + 848) & 0xFFFFFFFF);
} while (false);
$l20 = $l25 | $l20;
continue 5;
} while (false);
$t83 = __loadI64($l25 + 16);
$l18 = $t83;
__storeI64($l14 + 624, $l18);
$t84 = __loadI64($l25 + 8);
__storeI64($l14 + 616, $t84);
$t85 = __loadI64($l25);
__storeI64($l14 + 608, $t85);
do {
do {
$t86 = ($l18 > 0);
if ($t86) { break 1; }
$t87 = ($l18 !== -5764607523034234880);
if ($t87) { break 2; }
} while (false);
F179::run(($l14 + 608) & 0xFFFFFFFF);
} while (false);
$t88 = __loadI64((($l25 + 40) & 0xFFFFFFFF));
$l18 = $t88;
__storeI64($l14 + 600, $l18);
$t89 = __loadI64((($l25 + 32) & 0xFFFFFFFF));
__storeI64($l14 + 592, $t89);
$t90 = __loadI64((($l25 + 24) & 0xFFFFFFFF));
__storeI64($l14 + 584, $t90);
do {
do {
$t91 = ($l18 > 0);
if ($t91) { break 1; }
$t92 = ($l18 !== -5764607523034234880);
if ($t92) { break 2; }
} while (false);
F179::run(($l14 + 584) & 0xFFFFFFFF);
$t93 = __loadI64($l14 + 600);
$l18 = $t93;
} while (false);
$t94 = __loadI32($l14 + 608);
$t95 = __loadI32($l14 + 612);
$t96 = __loadI64($l14 + 616);
$t97 = __loadI64($l14 + 624);
$t98 = __loadI32($l14 + 584);
$t99 = __loadI32($l14 + 588);
$t100 = __loadI64($l14 + 592);
F1076::run(($l14 + 7944) & 0xFFFFFFFF, $t94, $t95, $t96, $t97, $t98, $t99, $t100, $l18);
} while (false);
$l17 = __add64($l17, 1);
$l25 = ($l25 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
$t101 = __loadI32($l14 + 7944);
$l26 = $t101;
do {
do {
$t102 = __loadI64($l14 + 7952);
$l21 = $t102;
$t103 = (((int)(($l21 === 0))) === 0);
if ($t103) { break 1; }
$t104 = __loadI64($l14 + 7960);
$l23 = $t104;
$l18 = 0;
break 2;
} while (false);
F1058::run($l5, $l4, $l26, $l21);
$l32 = ($l5 + 128) & 0xFFFFFFFF;
$l33 = ((($l14 + 7624) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l22 = ((($l14 + 7816) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l34 = ((($l14 + 7712) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l17 = $l21;
$l26 = 0;
$l35 = 0;
$l28 = 0;
$l23 = 0;
$l18 = 0;
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$l27 = $l24 | 1;
$t105 = !__ltu64($l27, $l17);
if ($t105) { break 1; }
$t106 = __loadI32($l14 + 7944);
$l36 = $t106;
$l25 = ($l36 + (__mul32((($l24 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t107 = __loadI64($l25);
__storeI64($l14 + 560, $t107);
$t108 = __loadI64($l25 + 8);
__storeI64($l14 + 568, $t108);
$t109 = __loadI64($l25 + 16);
$l17 = $t109;
__storeI64($l14 + 576, $l17);
do {
do {
$t110 = ($l17 > 0);
if ($t110) { break 1; }
$t111 = ($l17 !== -5764607523034234880);
if ($t111) { break 2; }
} while (false);
F179::run(($l14 + 560) & 0xFFFFFFFF);
} while (false);
$t112 = __loadI64($l14 + 576);
$l17 = $t112;
__storeI64($l14 + 7936, $l17);
$t113 = __loadI64($l14 + 568);
$l19 = $t113;
__storeI64($l14 + 7928, $l19);
$t114 = __loadI64($l14 + 560);
$l15 = $t114;
__storeI64($l14 + 7920, $l15);
__storeI64($l14 + 536, $l15);
__storeI64($l14 + 544, $l19);
__storeI64($l14 + 552, $l17);
do {
do {
$t115 = ($l17 > 0);
if ($t115) { break 1; }
$t116 = ($l17 !== -5764607523034234880);
if ($t116) { break 2; }
} while (false);
F179::run(($l14 + 536) & 0xFFFFFFFF);
} while (false);
F68::run(($l14 + 256) & 0xFFFFFFFF, 0, 0, 0, 24, 876624597);
$t117 = __loadI64($l14 + 264);
$l17 = $t117;
$t118 = __loadI32($l14 + 256);
$l25 = $t118;
$t119 = __loadI64($l14 + 544);
__storeI64($l25 + 8, $t119);
$t120 = __loadI64($l14 + 536);
__storeI64($l25, $t120);
$t121 = __loadI64($l14 + 552);
__storeI64($l25 + 16, $t121);
__storeI64($l14 + 7904, 1);
__storeI32($l14 + 7900, 0);
__storeI328($l14 + 7864, 0);
__storeI64($l14 + 7912, $l17);
__storeI32($l14 + 7896, $l25);
__storeI328($l14 + 7860, 0);
__storeI32($l14 + 7856, 0);
__storeI64($l14 + 7848, 0);
F1065::run(($l14 + 7816) & 0xFFFFFFFF, ($l36 + (__mul32((($l27 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, 437376, 0, $l30, $l29, $l4, $l5, ($l14 + 7896) & 0xFFFFFFFF, ($l14 + 7864) & 0xFFFFFFFF, ($l14 + 7848) & 0xFFFFFFFF, 0);
do {
$t122 = __loadI328U($l14 + 7864);
$t123 = ($t122 !== 1);
if ($t123) { break 1; }
F1066::run(($l14 + 7864) & 0xFFFFFFFF);
} while (false);
F69::run($l25, 1, $l17);
$t124 = __loadI328U($l14 + 7816);
$t125 = (($t124 & 1) === 0);
if ($t125) { break 4; }
$t126 = __loadI64($l22 + 16);
__storeI64($l14 + 7808, $t126);
$t127 = __loadI64($l22 + 8);
__storeI64($l14 + 7800, $t127);
$t128 = __loadI64($l22);
__storeI64($l14 + 7792, $t128);
F1068::run(($l14 + 7624) & 0xFFFFFFFF, $l32, ($l14 + 560) & 0xFFFFFFFF);
$t129 = __loadI328U($l14 + 7624);
$t130 = ($t129 === 0);
if ($t130) { break 5; }
__copy($__bloodpdfEngineM, ($l14 + 7712) & 0xFFFFFFFF, $l33, 80);
F59::run(($l14 + 232) & 0xFFFFFFFF, $l34);
$t131 = __loadI64($l14 + 248);
__storeI64($l14 + 8360, $t131);
$t132 = __loadI64($l14 + 240);
__storeI64($l14 + 8352, $t132);
$t133 = __loadI64($l14 + 232);
__storeI64($l14 + 8344, $t133);
F699::run(($l14 + 208) & 0xFFFFFFFF, ($l14 + 8344) & 0xFFFFFFFF);
$t134 = __loadI64($l14 + 224);
__storeI64($l14 + 8336, $t134);
$t135 = __loadI64($l14 + 216);
__storeI64($l14 + 8328, $t135);
$t136 = __loadI64($l14 + 208);
__storeI64($l14 + 8320, $t136);
do {
$t137 = __loadI64($l14 + 8360);
$t138 = ($t137 < 1);
if ($t138) { break 1; }
F61::run(($l14 + 8344) & 0xFFFFFFFF);
} while (false);
F59::run(($l14 + 184) & 0xFFFFFFFF, ($l14 + 8320) & 0xFFFFFFFF);
$t139 = __loadI64($l14 + 200);
$l17 = $t139;
$t140 = __loadI64($l14 + 192);
$l27 = $t140;
$t141 = __loadI32($l14 + 188);
$l36 = $t141;
$t142 = __loadI32($l14 + 184);
$l25 = $t142;
do {
$t143 = __loadI64($l14 + 8336);
$t144 = ($t143 < 1);
if ($t144) { break 1; }
F61::run(($l14 + 8320) & 0xFFFFFFFF);
} while (false);
__storeI32($l14 + 8684, $l36);
__storeI32($l14 + 8680, $l25);
__storeI64($l14 + 8696, $l17);
__storeI64($l14 + 8688, $l27);
do {
do {
do {
$l36 = (int)(($l17 < -6917529027641081856));
$l27 = ($l36) ? ((__shru64($l17, 56)) & 31) : $l27;
$t145 = __ltu64(1, $l27);
if ($t145) { break 1; }
do {
$t146 = ($l27 & 0xFFFFFFFF);
if ($t146 === 0) { break 3; } elseif ($t146 === 1) { break 1; } else { break 3; }
} while (false);
$t147 = __loadI328U((($l36) ? (($l14 + 8680) & 0xFFFFFFFF) : $l25));
$t148 = ($t147 === 42);
if ($t148) { break 2; }
} while (false);
F687::run(($l14 + 8600) & 0xFFFFFFFF, ($l14 + 8680) & 0xFFFFFFFF, 124);
do {
$t149 = __loadI64($l14 + 8696);
$t150 = ($t149 < 1);
if ($t150) { break 1; }
F61::run(($l14 + 8680) & 0xFFFFFFFF);
} while (false);
$l19 = 0;
$t151 = __loadI64($l14 + 8616);
$l37 = $t151;
$t152 = __loadI64($l14 + 8608);
$l15 = $t152;
$t153 = __loadI32($l14 + 8600);
$l36 = $t153;
break 2;
} while (false);
$l25 = 1;
$t154 = ($l17 < 1);
if ($t154) { break 4; }
F61::run(($l14 + 8680) & 0xFFFFFFFF);
break 4;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t155 = ($l19 === $l15);
if ($t155) { break 1; }
F59::run(($l14 + 160) & 0xFFFFFFFF, ($l36 + (__mul32((($l19 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
__storeI64($l14 + 8312, 0);
__storeI32($l14 + 8300, 0);
__storeI32($l14 + 8296, 301660);
$t156 = __loadI64($l14 + 176);
$l17 = $t156;
__storeI64($l14 + 8536, $l17);
$t157 = __loadI64($l14 + 168);
$l27 = $t157;
__storeI64($l14 + 8528, $l27);
$t158 = __loadI64($l14 + 160);
__storeI64($l14 + 8520, $t158);
__storeI64($l14 + 8304, 1);
$l19 = __add64($l19, 1);
do {
do {
$t159 = F76::run(($l14 + 8520) & 0xFFFFFFFF, ($l14 + 8296) & 0xFFFFFFFF);
$t160 = (($t159 & 1) === 0);
if ($t160) { break 1; }
$l17 = (($l17 < -6917529027641081856)) ? ((__shru64($l17, 56)) & 31) : $l27;
$l27 = __add64($l17, -1);
$t161 = __ltu64($l17, $l27);
if ($t161) { break 4; }
F78::run(($l14 + 88) & 0xFFFFFFFF, ($l14 + 8520) & 0xFFFFFFFF, 0, $l27);
$t162 = __loadI64($l14 + 104);
$l17 = $t162;
$t163 = __loadI64($l14 + 96);
$l27 = $t163;
$t164 = __loadI32($l14 + 92);
$l25 = $t164;
$t165 = __loadI32($l14 + 88);
$l38 = $t165;
do {
$t166 = __loadI64($l14 + 8536);
$t167 = ($t166 < 1);
if ($t167) { break 1; }
F61::run(($l14 + 8520) & 0xFFFFFFFF);
} while (false);
__storeI64($l14 + 8288, $l17);
__storeI64($l14 + 8280, $l27);
__storeI32($l14 + 8276, $l25);
__storeI32($l14 + 8272, $l38);
F59::run(($l14 + 64) & 0xFFFFFFFF, ($l14 + 8272) & 0xFFFFFFFF);
$t168 = __loadI64($l14 + 80);
$l17 = $t168;
$t169 = __loadI64($l14 + 72);
$l27 = $t169;
$t170 = __loadI32($l14 + 68);
$l25 = $t170;
$t171 = __loadI32($l14 + 64);
$l38 = $t171;
do {
$t172 = __loadI64($l14 + 8288);
$t173 = ($t172 < 1);
if ($t173) { break 1; }
F61::run(($l14 + 8272) & 0xFFFFFFFF);
} while (false);
__storeI64($l14 + 8456, $l17);
__storeI64($l14 + 8448, $l27);
__storeI32($l14 + 8444, $l25);
__storeI32($l14 + 8440, $l38);
F64::run(($l14 + 8416) & 0xFFFFFFFF, ($l14 + 7792) & 0xFFFFFFFF);
$t174 = __loadI32($l14 + 8416);
$l38 = $t174;
$t175 = __loadI64($l14 + 8424);
$l27 = $t175;
$t176 = ($l27 === 0);
if ($t176) { break 2; }
$l25 = ($l38 + 4294967272) & 0xFFFFFFFF;
$l17 = -1;
$t177 = __loadI64($l14 + 8432);
$l39 = $t177;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = __add64($l17, 1);
$t178 = ($l27 === $l17);
if ($t178) { break 2; }
$l25 = ($l25 + 24) & 0xFFFFFFFF;
$t179 = F1077::run(($l14 + 8440) & 0xFFFFFFFF, $l25, $l8, $l9);
$t180 = $t179 & 1;
if ($t180) { continue 1; }
break;
}
F69::run($l38, $l27, $l39);
$l25 = ($l14 + 8440) & 0xFFFFFFFF;
$t181 = __loadI64($l14 + 8456);
$t182 = ($t181 < 1);
if ($t182) { continue 11; }
break 7;
} while (false);
F69::run($l38, $l27, $l39);
$t183 = __loadI64($l14 + 8456);
$t184 = ($t183 < 1);
if ($t184) { break 12; }
F61::run(($l14 + 8440) & 0xFFFFFFFF);
break 12;
} while (false);
__storeI64($l14 + 8264, 0);
__storeI64($l14 + 8256, 1);
__storeI32($l14 + 8252, 0);
__storeI32($l14 + 8248, 302862);
$t185 = F76::run(($l14 + 8520) & 0xFFFFFFFF, ($l14 + 8248) & 0xFFFFFFFF);
$t186 = $t185 & 1;
if ($t186) { break 4; }
$t187 = F1077::run(($l14 + 8520) & 0xFFFFFFFF, ($l14 + 7792) & 0xFFFFFFFF, $l8, $l9);
$l25 = $t187;
$t188 = __loadI64($l14 + 8536);
$t189 = ($t188 >= 1);
if ($t189) { break 7; }
break 8;
} while (false);
$t190 = __loadI64($l14 + 8432);
F69::run($l38, 0, $t190);
$l25 = ($l14 + 8440) & 0xFFFFFFFF;
$t191 = __loadI64($l14 + 8456);
$t192 = ($t191 < 1);
if ($t192) { continue 8; }
break 4;
} while (false);
F69::run($l36, $l15, $l37);
$l25 = 0;
break 10;
} while (false);
F38::run(846447083, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l17 = (($l17 < -6917529027641081856)) ? ((__shru64($l17, 56)) & 31) : $l27;
$l27 = __add64($l17, -1);
$t193 = __ltu64($l17, $l27);
if ($t193) { break 2; }
F78::run(($l14 + 136) & 0xFFFFFFFF, ($l14 + 8520) & 0xFFFFFFFF, 0, $l27);
$t194 = __loadI64($l14 + 152);
$l17 = $t194;
$t195 = __loadI64($l14 + 144);
$l27 = $t195;
$t196 = __loadI32($l14 + 140);
$l25 = $t196;
$t197 = __loadI32($l14 + 136);
$l38 = $t197;
do {
$t198 = __loadI64($l14 + 8536);
$t199 = ($t198 < 1);
if ($t199) { break 1; }
F61::run(($l14 + 8520) & 0xFFFFFFFF);
} while (false);
__storeI64($l14 + 8240, $l17);
__storeI64($l14 + 8232, $l27);
__storeI32($l14 + 8228, $l25);
__storeI32($l14 + 8224, $l38);
F59::run(($l14 + 112) & 0xFFFFFFFF, ($l14 + 8224) & 0xFFFFFFFF);
$t200 = __loadI64($l14 + 128);
$l17 = $t200;
$t201 = __loadI64($l14 + 120);
$l27 = $t201;
$t202 = __loadI32($l14 + 116);
$l25 = $t202;
$t203 = __loadI32($l14 + 112);
$l38 = $t203;
do {
$t204 = __loadI64($l14 + 8240);
$t205 = ($t204 < 1);
if ($t205) { break 1; }
F61::run(($l14 + 8224) & 0xFFFFFFFF);
} while (false);
__storeI64($l14 + 8408, $l17);
__storeI64($l14 + 8400, $l27);
__storeI32($l14 + 8396, $l25);
__storeI32($l14 + 8392, $l38);
F687::run(($l14 + 8368) & 0xFFFFFFFF, ($l14 + 7792) & 0xFFFFFFFF, 44);
$t206 = __loadI32($l14 + 8368);
$l38 = $t206;
do {
$t207 = __loadI64($l14 + 8376);
$l27 = $t207;
$t208 = (((int)(($l27 === 0))) === 0);
if ($t208) { break 1; }
$t209 = __loadI64($l14 + 8384);
F69::run($l38, 0, $t209);
$l25 = ($l14 + 8392) & 0xFFFFFFFF;
$t210 = __loadI64($l14 + 8408);
$t211 = ($t210 >= 1);
if ($t211) { break 2; }
continue 6;
} while (false);
$l25 = ($l38 + 4294967272) & 0xFFFFFFFF;
$l17 = -1;
$t212 = __loadI64($l14 + 8384);
$l39 = $t212;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = __add64($l17, 1);
$t213 = ($l27 === $l17);
if ($t213) { break 2; }
$l25 = ($l25 + 24) & 0xFFFFFFFF;
$t214 = F1077::run(($l14 + 8392) & 0xFFFFFFFF, $l25, $l8, $l9);
$t215 = $t214 & 1;
if ($t215) { continue 1; }
break;
}
F69::run($l38, $l27, $l39);
$l25 = ($l14 + 8392) & 0xFFFFFFFF;
$t216 = __loadI64($l14 + 8408);
$t217 = ($t216 < 1);
if ($t217) { continue 6; }
break 2;
} while (false);
F69::run($l38, $l27, $l39);
$t218 = __loadI64($l14 + 8408);
$t219 = ($t218 < 1);
if ($t219) { break 7; }
F61::run(($l14 + 8392) & 0xFFFFFFFF);
break 7;
} while (false);
F61::run($l25);
continue 4;
} while (false);
F38::run(846447083, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F61::run(($l14 + 8520) & 0xFFFFFFFF);
} while (false);
$t220 = (($l25 & 1) === 0);
if ($t220) { continue 1; }
break 3;
}
} while (false);
F69::run(0, 0, 0);
$t221 = __loadI32($l14 + 7944);
$t222 = __loadI64($l14 + 7960);
F69::run($t221, $l17, $t222);
F1058::run($l5, $l4, (($l18 === 0)) ? 437376 : $l28, $l18);
break 8;
} while (false);
F69::run($l36, $l15, $l37);
$l25 = 1;
} while (false);
F1070::run(($l14 + 7712) & 0xFFFFFFFF);
$t223 = $l25;
if ($t223) { break 2; }
$t224 = __loadI64($l14 + 7808);
$t225 = ($t224 < 1);
if ($t225) { break 1; }
F61::run(($l14 + 7792) & 0xFFFFFFFF);
} while (false);
F1068::run(($l14 + 7512) & 0xFFFFFFFF, $l32, ($l14 + 7920) & 0xFFFFFFFF);
$t226 = __loadI328U($l14 + 7512);
$t227 = ($t226 === 0);
if ($t227) { break 2; }
F1078::run(($l14 + 7512) & 0xFFFFFFFF);
$t228 = __loadI64($l14 + 7936);
$t229 = ($t228 < 1);
if ($t229) { break 3; }
F61::run(($l14 + 7920) & 0xFFFFFFFF);
break 3;
} while (false);
$t230 = __loadI64($l14 + 7808);
__storeI64($l14 + 7616, $t230);
$t231 = __loadI64($l14 + 7800);
__storeI64($l14 + 7608, $t231);
$t232 = __loadI64($l14 + 7792);
__storeI64($l14 + 7600, $t232);
do {
$t233 = __ltu64($l18, $l23);
if ($t233) { break 1; }
F68::run(($l14 + 16) & 0xFFFFFFFF, $l28, $l18, $l23, 24, 876624597);
$t234 = __loadI64($l14 + 24);
$l23 = $t234;
$t235 = __loadI32($l14 + 16);
$l26 = $t235;
$l35 = $l26;
$l28 = $l26;
} while (false);
$t236 = __loadI64($l14 + 7920);
$l17 = $t236;
$t237 = __loadI64($l14 + 7928);
$l27 = $t237;
$l25 = ($l28 + (__mul32((($l18 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t238 = __loadI64($l14 + 7936);
__storeI64($l25 + 16, $t238);
__storeI64($l25 + 8, $l27);
__storeI64($l25, $l17);
do {
$l17 = __add64($l18, 1);
$t239 = __ltu64($l17, $l23);
if ($t239) { break 1; }
F68::run($l14, $l35, $l17, $l23, 24, 876624597);
$t240 = __loadI64($l14 + 8);
$l23 = $t240;
$t241 = __loadI32($l14);
$l26 = $t241;
$l35 = $l26;
} while (false);
$t242 = __loadI64($l14 + 7600);
$l27 = $t242;
$t243 = __loadI64($l14 + 7608);
$l19 = $t243;
$l25 = ($l35 + (__mul32((($l17 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t244 = __loadI64($l14 + 7616);
__storeI64($l25 + 16, $t244);
__storeI64($l25 + 8, $l19);
__storeI64($l25, $l27);
$l18 = __add64($l18, 2);
$l28 = $l35;
break 2;
} while (false);
do {
$t245 = __ltu64($l18, $l23);
if ($t245) { break 1; }
F68::run(($l14 + 48) & 0xFFFFFFFF, $l28, $l18, $l23, 24, 876624597);
$t246 = __loadI64($l14 + 56);
$l23 = $t246;
$t247 = __loadI32($l14 + 48);
$l26 = $t247;
$l35 = $l26;
$l28 = $l26;
} while (false);
$t248 = __loadI64($l14 + 7920);
$l17 = $t248;
$t249 = __loadI64($l14 + 7928);
$l27 = $t249;
$l25 = ($l28 + (__mul32((($l18 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t250 = __loadI64($l14 + 7936);
__storeI64($l25 + 16, $t250);
__storeI64($l25 + 8, $l27);
__storeI64($l25, $l17);
do {
$l17 = __add64($l18, 1);
$t251 = __ltu64($l17, $l23);
if ($t251) { break 1; }
F68::run(($l14 + 32) & 0xFFFFFFFF, $l28, $l17, $l23, 24, 876624597);
$t252 = __loadI64($l14 + 40);
$l23 = $t252;
$t253 = __loadI32($l14 + 32);
$l26 = $t253;
$l35 = $l26;
$l28 = $l26;
} while (false);
$l25 = ($l28 + (__mul32((($l17 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l25 + 16, 0);
__storeI64($l25 + 8, 19);
__storeI32($l25 + 4, 0);
__storeI32($l25, 272635);
$l18 = __add64($l18, 2);
} while (false);
$l24 = __add64($l24, 2);
$t254 = __loadI64($l14 + 7952);
$l17 = $t254;
continue 1;
}
} while (false);
F69::run($l26, $l18, $l23);
do {
do {
$t255 = $l13 & 1;
if ($t255) { break 1; }
$t256 = __loadI64($l2 + 8);
$l17 = $t256;
break 2;
} while (false);
$t257 = __loadI64($l2 + 8);
$l17 = $t257;
$t258 = __loadI328U($l31 + 27);
$t259 = ($t258 !== 1);
if ($t259) { break 1; }
$t260 = __loadI32($l2);
$l28 = ($t260 + 4294967216) & 0xFFFFFFFF;
$t261 = __loadI64($l12 + 16);
$l23 = $t261;
$t262 = __loadI64($l12 + 8);
$l24 = $t262;
$l26 = ((($l14 + 456) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l13 = ($l14 + 512) & 0xFFFFFFFF;
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = ($l28 + (__mul32((($l18 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t263 = ($l17 === $l18);
if ($t263) { break 3; }
__storeI64($l14 + 816, 0);
__storeI64($l14 + 808, 393);
__storeI32($l14 + 804, 0);
__storeI32($l14 + 800, 291132);
$l18 = __add64($l18, 1);
$l25 = ($l25 + 80) & 0xFFFFFFFF;
$t264 = F1018::run(($l14 + 800) & 0xFFFFFFFF, $l25);
$t265 = (($t264 & 1) === 0);
if ($t265) { continue 1; }
break;
}
do {
do {
$l22 = ($l25 + 24) & 0xFFFFFFFF;
$t266 = F1060::run($l22);
$t267 = $t266 & 1;
if ($t267) { break 1; }
$t268 = __loadI64($l22 + 16);
$l27 = $t268;
__storeI64($l14 + 7504, $l27);
$t269 = __loadI64($l22 + 8);
__storeI64($l14 + 7496, $t269);
$t270 = __loadI64($l22);
__storeI64($l14 + 7488, $t270);
do {
$t271 = ($l27 > 0);
if ($t271) { break 1; }
$t272 = ($l27 !== -5764607523034234880);
if ($t272) { break 3; }
} while (false);
F179::run(($l14 + 7488) & 0xFFFFFFFF);
break 2;
} while (false);
F1062::run(($l14 + 504) & 0xFFFFFFFF, $l22, $l3, $l4, $l5);
do {
$t273 = __loadI328U($l14 + 504);
$t274 = $t273;
if ($t274) { break 1; }
__storeI64($l14 + 7504, 0);
__storeI64($l14 + 7496, 5);
__storeI32($l14 + 7492, 0);
__storeI32($l14 + 7488, 264785);
break 2;
} while (false);
$t275 = __loadI64($l13 + 16);
__storeI64($l14 + 7504, $t275);
$t276 = __loadI64($l13 + 8);
__storeI64($l14 + 7496, $t276);
$t277 = __loadI64($l13);
__storeI64($l14 + 7488, $t277);
} while (false);
$t278 = __loadI64($l25 + 16);
$l27 = $t278;
__storeI64($l14 + 472, $l27);
$t279 = __loadI64($l25 + 8);
__storeI64($l14 + 464, $t279);
$t280 = __loadI64($l25);
__storeI64($l14 + 456, $t280);
do {
do {
$t281 = ($l27 > 0);
if ($t281) { break 1; }
$t282 = ($l27 !== -5764607523034234880);
if ($t282) { break 2; }
} while (false);
F179::run(($l14 + 456) & 0xFFFFFFFF);
} while (false);
$t283 = __loadI64($l14 + 7504);
__storeI64($l26 + 16, $t283);
$t284 = __loadI64($l14 + 7496);
__storeI64($l26 + 8, $t284);
$t285 = __loadI64($l14 + 7488);
__storeI64($l26, $t285);
$t286 = __loadI32($l12);
$l25 = $t286;
do {
$t287 = __ltu64($l24, $l23);
if ($t287) { break 1; }
F68::run(($l14 + 392) & 0xFFFFFFFF, $l25, $l24, $l23, 48, 876624597);
$t288 = __loadI32($l14 + 392);
$l25 = $t288;
$t289 = __loadI64($l14 + 400);
$l23 = $t289;
__storeI64($l12, 0);
__storeI64($l12 + 16, $l23);
__storeI32($l12, $l25);
} while (false);
__copy($__bloodpdfEngineM, ($l25 + (__mul32((($l24 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF, ($l14 + 456) & 0xFFFFFFFF, 48);
$l24 = __add64($l24, 1);
__storeI64($l12 + 8, $l24);
continue 1;
}
} while (false);
do {
do {
do {
$t290 = (($l20 & 1) === 0);
if ($t290) { break 1; }
$t291 = __loadI32($l2);
$l26 = $t291;
break 2;
} while (false);
$l28 = ($l14 + 7440) & 0xFFFFFFFF;
$l18 = $l17;
$t292 = __loadI32($l2);
$l26 = $t292;
$l25 = $l26;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t293 = ($l18 === 0);
if ($t293) { break 2; }
__storeI64($l14 + 792, 0);
__storeI64($l14 + 784, 2);
__storeI32($l14 + 780, 0);
__storeI32($l14 + 776, 301596);
do {
$t294 = F165::run($l25, ($l14 + 776) & 0xFFFFFFFF);
$t295 = $t294 & 1;
if ($t295) { break 1; }
$l2 = ($l25 + 24) & 0xFFFFFFFF;
$t296 = F1060::run($l2);
$t297 = (($t296 & 1) === 0);
if ($t297) { break 1; }
F1062::run(($l14 + 7432) & 0xFFFFFFFF, $l2, $l3, $l4, $l5);
$t298 = __loadI328U($l14 + 7432);
$t299 = ($t298 === 0);
if ($t299) { break 1; }
$t300 = __loadI64($l28 + 16);
__storeI64($l14 + 7480, $t300);
$t301 = __loadI64($l28 + 8);
__storeI64($l14 + 7472, $t301);
$t302 = __loadI64($l28);
__storeI64($l14 + 7464, $t302);
F59::run(($l14 + 368) & 0xFFFFFFFF, ($l14 + 7464) & 0xFFFFFFFF);
$t303 = __loadI64($l14 + 384);
$l24 = $t303;
$t304 = __loadI64($l14 + 376);
$l27 = $t304;
$t305 = __loadI32($l14 + 372);
$l2 = $t305;
$t306 = __loadI32($l14 + 368);
$l20 = $t306;
do {
$t307 = __loadI64($l14 + 7480);
$t308 = ($t307 < 1);
if ($t308) { break 1; }
F61::run(($l14 + 7464) & 0xFFFFFFFF);
} while (false);
__storeI64($l14 + 760, $l27);
__storeI32($l14 + 756, $l2);
__storeI32($l14 + 752, $l20);
__storeI64($l14 + 744, 0);
__storeI64($l14 + 736, 6);
__storeI32($l14 + 732, 0);
__storeI32($l14 + 728, 263679);
__storeI64($l14 + 768, $l24);
$t309 = F674::run(($l14 + 752) & 0xFFFFFFFF, ($l14 + 728) & 0xFFFFFFFF);
$l2 = $t309;
do {
$t310 = ($l24 < 1);
if ($t310) { break 1; }
F61::run(($l14 + 752) & 0xFFFFFFFF);
} while (false);
$t311 = $l2 & 1;
if ($t311) { break 4; }
} while (false);
$l18 = __add64($l18, -1);
$l25 = ($l25 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t312 = __loadF64($l1 + 2632);
$l40 = $t312;
$l41 = $l40 * (0.5);
$t313 = __loadI328U($l1 + 2866);
$l36 = $t313;
$l30 = 0;
break 2;
} while (false);
F1063::run(($l14 + 8680) & 0xFFFFFFFF, $l1);
__storeI64($l14 + 8664, 0);
__storeF64($l14 + 8656, $l7);
__storeF64($l14 + 8624, $l9);
__storeF64($l14 + 8616, $l8);
__storeF64($l14 + 8608, $l6);
__storeI64($l14 + 8672, 0);
$t314 = __loadF64($l1 + 2632);
$l40 = $t314;
__storeF64($l14 + 8632, $l40);
__storeF64($l14 + 8600, $l40);
$l41 = $l40 * (0.5);
__storeF64($l14 + 8640, $l41);
$t315 = __loadF64($l1 + 2640);
$l42 = $t315;
$t316 = __loadI328U($l1 + 2866);
$l36 = $t316;
$l42 = ($l36) ? ($l40 * $l42) : $l42;
__storeF64($l14 + 8648, $l42);
$l18 = $l17;
$l2 = (($l17 === 0)) ? 437376 : $l26;
$l25 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t317 = ($l18 === 0);
if ($t317) { break 2; }
do {
do {
$t318 = __loadI328U((($l25 + 72) & 0xFFFFFFFF));
$l28 = $t318;
$t319 = ($l28 === 6);
if ($t319) { break 1; }
$t320 = $l28;
if ($t320) { break 2; }
} while (false);
do {
do {
$t321 = __loadI64((($l25 + 16) & 0xFFFFFFFF));
$l24 = $t321;
$t322 = __loadI64((($l25 + 8) & 0xFFFFFFFF));
$l28 = (int)(($l24 < -6917529027641081856));
$t323 = ((($l28) ? ((__shru64($l24, 56)) & 31) : $t322) !== 4);
if ($t323) { break 1; }
$t324 = __loadI32($l25);
$t325 = __loadI32((($l28) ? $l25 : $t324));
$t326 = ($t325 === 1953394534);
if ($t326) { break 2; }
} while (false);
$t327 = F1079::run($l25);
$t328 = (($t327 & 1) === 0);
if ($t328) { break 2; }
} while (false);
$t329 = F1061::run(($l14 + 8680) & 0xFFFFFFFF, $l1, $l25, ($l25 + 24) & 0xFFFFFFFF, ($l14 + 8600) & 0xFFFFFFFF);
} while (false);
$l18 = __add64($l18, -1);
$l25 = ($l25 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t330 = __loadI32($l14 + 10528);
$t331 = __loadI64($l14 + 10536);
$l18 = $t331;
$t332 = F1080::run((($l18 === 0)) ? 437376 : $t330, $l18);
$l25 = $t332;
__storeI64($l14 + 8584, 0);
__storeF64($l14 + 8576, $l7);
__storeF64($l14 + 8544, $l9);
__storeF64($l14 + 8536, $l8);
__storeF64($l14 + 8528, $l6);
__storeI64($l14 + 8592, 0);
$t333 = __loadF64($l14 + 11312);
$l43 = $t333;
__storeF64($l14 + 8520, $l43);
__storeF64($l14 + 8552, $l40);
__storeF64($l14 + 8568, $l42);
$l44 = ($l25 & 1) ? (0.6) : (0.5);
__storeF64($l14 + 8560, $l43 * $l44);
$l18 = $l17;
$l25 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t334 = ($l18 === 0);
if ($t334) { break 2; }
do {
do {
$t335 = __loadI328U((($l25 + 72) & 0xFFFFFFFF));
$l28 = $t335;
$t336 = ($l28 === 6);
if ($t336) { break 1; }
$t337 = $l28;
if ($t337) { break 2; }
} while (false);
$t338 = __loadI64((($l25 + 16) & 0xFFFFFFFF));
$l24 = $t338;
$t339 = __loadI64((($l25 + 8) & 0xFFFFFFFF));
$l28 = (int)(($l24 < -6917529027641081856));
$t340 = ((($l28) ? ((__shru64($l24, 56)) & 31) : $t339) !== 11);
if ($t340) { break 1; }
$t341 = __loadI32($l25);
$t342 = F20::run(($l28) ? $l25 : $t341, 264653, 11);
$t343 = $t342;
if ($t343) { break 1; }
__storeI64($l14 + 8432, 0);
__storeI64($l14 + 8424, 11);
__storeI32($l14 + 8420, 0);
__storeI32($l14 + 8416, 264653);
$t344 = F1061::run(($l14 + 8680) & 0xFFFFFFFF, $l1, ($l14 + 8416) & 0xFFFFFFFF, ($l25 + 24) & 0xFFFFFFFF, ($l14 + 8520) & 0xFFFFFFFF);
$t345 = __loadI64($l14 + 8432);
$t346 = ($t345 < 1);
if ($t346) { break 1; }
F61::run(($l14 + 8416) & 0xFFFFFFFF);
} while (false);
$l18 = __add64($l18, -1);
$l25 = ($l25 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l14 + 8504, 0);
__storeF64($l14 + 8496, $l7);
__storeF64($l14 + 8472, $l40);
__storeF64($l14 + 8464, $l9);
__storeF64($l14 + 8456, $l8);
__storeF64($l14 + 8448, $l6);
$t347 = __loadF64($l14 + 11312);
$l42 = $t347;
__storeF64($l14 + 8440, $l42);
__storeI64($l14 + 8512, 0);
__storeF64($l14 + 8480, $l44 * $l42);
$t348 = __loadF64($l14 + 11320);
$l43 = $t348;
$t349 = __loadI328U($l14 + 11546);
__storeF64($l14 + 8488, ($t349) ? ($l42 * $l43) : $l43);
$l18 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t350 = ($l18 === 0);
if ($t350) { break 2; }
do {
do {
$t351 = __loadI328U((($l2 + 72) & 0xFFFFFFFF));
$l25 = $t351;
$t352 = ($l25 === 6);
if ($t352) { break 1; }
$t353 = $l25;
if ($t353) { break 2; }
} while (false);
__storeI64($l14 + 8408, 0);
__storeI64($l14 + 8400, 2);
__storeI32($l14 + 8396, 0);
__storeI32($l14 + 8392, 301596);
$t354 = F165::run($l2, ($l14 + 8392) & 0xFFFFFFFF);
$t355 = $t354 & 1;
if ($t355) { break 1; }
$t356 = F1079::run($l2);
$t357 = $t356 & 1;
if ($t357) { break 1; }
do {
$t358 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l24 = $t358;
$t359 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l25 = (int)(($l24 < -6917529027641081856));
$t360 = ((($l25) ? ((__shru64($l24, 56)) & 31) : $t359) !== 11);
if ($t360) { break 1; }
$t361 = __loadI32($l2);
$t362 = F20::run(($l25) ? $l2 : $t361, 264653, 11);
$t363 = ($t362 === 0);
if ($t363) { break 2; }
} while (false);
$t364 = F1061::run(($l14 + 8680) & 0xFFFFFFFF, $l1, $l2, ($l2 + 24) & 0xFFFFFFFF, ($l14 + 8440) & 0xFFFFFFFF);
} while (false);
$l18 = __add64($l18, -1);
$l2 = ($l2 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, $l16, ($l14 + 8680) & 0xFFFFFFFF, 2936);
$l30 = 1;
} while (false);
$l12 = (int)(($l21 !== 0));
__storeI328($l14 + 1016, $l30);
__copy($__bloodpdfEngineM, ($l14 + 4488) & 0xFFFFFFFF, ($l14 + 1016) & 0xFFFFFFFF, 2944);
__storeF64($l14 + 4480, $l11);
__storeF64($l14 + 4472, $l10);
__storeF64($l14 + 4464, $l7);
__storeF64($l14 + 4448, $l41);
__storeF64($l14 + 4440, $l40);
__storeF64($l14 + 4432, $l9);
__storeF64($l14 + 4424, $l8);
__storeF64($l14 + 4416, $l6);
__storeF64($l14 + 4408, $l40);
$t365 = __loadF64($l1 + 2640);
$l42 = $t365;
$l41 = $l40 * $l42;
__storeF64($l14 + 4456, ($l36 & 1) ? $l41 : $l42);
$l28 = ($l0 + 1848) & 0xFFFFFFFF;
$l13 = ((($l14 + 8680) & 0xFFFFFFFF) + 1848) & 0xFFFFFFFF;
$l22 = ((($l14 + 4376) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = $l17;
$l25 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t366 = ($l18 === 0);
if ($t366) { break 1; }
do {
do {
$t367 = __loadI64((($l25 + 16) & 0xFFFFFFFF));
$l24 = $t367;
$t368 = __loadI64((($l25 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l24 < -6917529027641081856));
$l24 = __add64((($l2) ? ((__shru64($l24, 56)) & 31) : $t368), -3);
$t369 = __ltu64(1, $l24);
if ($t369) { break 1; }
do {
do {
$t370 = ($l24 & 0xFFFFFFFF);
if ($t370 === 0) { break 2; } elseif ($t370 === 1) { break 1; } else { break 2; }
} while (false);
$t371 = __loadI32($l25);
$t372 = __loadI32((($l2) ? $l25 : $t371));
$t373 = ($t372 !== 1953394534);
if ($t373) { break 2; }
break 3;
} while (false);
$t374 = __loadI32($l25);
$t375 = F20::run(($l2) ? $l25 : $t374, 268339, 3);
$t376 = ($t375 === 0);
if ($t376) { break 4; }
} while (false);
$t377 = F1079::run($l25);
$t378 = (($t377 & 1) === 0);
if ($t378) { break 4; }
} while (false);
F1059::run($l0, $l1, ($l14 + 1016) & 0xFFFFFFFF, $l25, ($l25 + 24) & 0xFFFFFFFF, $l3, $l4, $l5, ($l14 + 4408) & 0xFFFFFFFF);
break 3;
} while (false);
$t379 = __loadI32($l0 + 1848);
$t380 = __loadI64($l0 + 1856);
$l18 = $t380;
$t381 = F1080::run((($l18 === 0)) ? 437376 : $t379, $l18);
$l25 = $t381;
__storeF64($l14 + 4320, $l11);
__storeF64($l14 + 4312, $l10);
__storeF64($l14 + 4304, $l7);
__storeF64($l14 + 4272, $l9);
__storeF64($l14 + 4264, $l8);
__storeF64($l14 + 4256, $l6);
$t382 = __loadF64($l0 + 2632);
$l43 = $t382;
__storeF64($l14 + 4248, $l43);
__storeF64($l14 + 4280, $l40);
__storeF64($l14 + 4296, ($l36 & 1) ? $l41 : $l42);
$l44 = ($l25 & 1) ? (0.6) : (0.5);
__storeF64($l14 + 4288, $l43 * $l44);
$l13 = ((($l14 + 4192) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t383 = __loadI328U($l14 + 7363);
$l32 = $t383;
$t384 = __loadI328U($l14 + 7362);
$l31 = $t384;
$t385 = __loadF64($l14 + 7136);
$l43 = $t385;
$t386 = __loadI328U($l14 + 4488);
$l30 = $t386;
$l16 = $l30 & 255;
$l18 = $l17;
$l25 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t387 = ($l18 === 0);
if ($t387) { break 1; }
$t388 = __loadI64((($l25 + 16) & 0xFFFFFFFF));
$l24 = $t388;
$t389 = __loadI64((($l25 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l24 < -6917529027641081856));
$l24 = ($l2) ? ((__shru64($l24, 56)) & 31) : $t389;
$l27 = __add64($l24, -3);
$t390 = !__ltu64(1, $l27);
if ($t390) { break 2; }
$t391 = ($l24 !== 11);
if ($t391) { break 3; }
$t392 = __loadI32($l25);
$t393 = F20::run(($l2) ? $l25 : $t392, 264653, 11);
$t394 = $t393;
if ($t394) { break 3; }
F1059::run($l0, $l1, ($l14 + 4488) & 0xFFFFFFFF, $l25, ($l25 + 24) & 0xFFFFFFFF, $l3, $l4, $l5, ($l14 + 4248) & 0xFFFFFFFF);
break 3;
} while (false);
__storeF64($l14 + 4136, $l11);
__storeF64($l14 + 4128, $l10);
__storeF64($l14 + 4120, $l7);
__storeF64($l14 + 4096, $l40);
__storeF64($l14 + 4088, $l9);
__storeF64($l14 + 4080, $l8);
__storeF64($l14 + 4072, $l6);
__storeI64($l14 + 4040, 0);
__storeI64($l14 + 4048, 0);
__storeI64($l14 + 4056, 0);
$t395 = __loadF64($l0 + 2632);
$l9 = $t395;
__storeF64($l14 + 4064, $l9);
__storeF64($l14 + 4104, $l44 * $l9);
$t396 = __loadF64($l0 + 2640);
$l8 = $t396;
$t397 = __loadI328U($l0 + 2866);
__storeF64($l14 + 4112, ($t397) ? ($l9 * $l8) : $l8);
$l22 = ((($l14 + 3984) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t398 = ($l17 !== 0);
if ($t398) { break 1; }
do {
$t399 = (($l30 & 255) !== 1);
if ($t399) { break 1; }
F1081::run(($l14 + 4488) & 0xFFFFFFFF);
} while (false);
$l17 = 1;
$t400 = __loadI64($l14 + 4048);
$l18 = $t400;
$t401 = __loadI32($l14 + 4040);
$l26 = $t401;
$l25 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t402 = !__ltu64($l17, $l18);
if ($t402) { break 3; }
$t403 = F1061::run($l0, $l1, $l25, ($l25 + 24) & 0xFFFFFFFF, ($l14 + 4064) & 0xFFFFFFFF);
$l17 = __add64($l17, 2);
$l25 = ($l25 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l14 + 672, 0);
__storeI64($l14 + 664, 2);
__storeI32($l14 + 660, 0);
__storeI32($l14 + 656, 301596);
$t404 = F165::run($l26, ($l14 + 656) & 0xFFFFFFFF);
$t405 = $t404 & 1;
if ($t405) { break 3; }
$t406 = F1079::run($l26);
$t407 = $t406 & 1;
if ($t407) { break 3; }
do {
$l2 = ($l26 + 16) & 0xFFFFFFFF;
$t408 = __loadI64($l2);
$l18 = $t408;
$l20 = ($l26 + 8) & 0xFFFFFFFF;
$t409 = __loadI64($l20);
$l25 = (int)(($l18 < -6917529027641081856));
$l18 = ($l25) ? ((__shru64($l18, 56)) & 31) : $t409;
$t410 = ($l18 === 3);
if ($t410) { break 1; }
$t411 = ($l18 !== 11);
if ($t411) { break 3; }
$t412 = __loadI32($l26);
$t413 = F20::run(($l25) ? $l26 : $t412, 264653, 11);
$t414 = ($t413 === 0);
if ($t414) { break 4; }
break 3;
} while (false);
$t415 = __loadI32($l26);
$t416 = F20::run(($l25) ? $l26 : $t415, 268339, 3);
$t417 = $t416;
if ($t417) { break 2; }
$t418 = __loadI32($l14 + 4040);
$t419 = __loadI64($l14 + 4048);
$t420 = __loadI64($l14 + 4056);
F69::run($t418, $t419, $t420);
__storeI64($l14 + 4056, 0);
__storeI64($l14 + 4048, 0);
__storeI64($l14 + 4040, 0);
$t421 = __loadI64($l28);
__storeI64($l14 + 4016, $t421);
$t422 = __loadI64($l28 + 8);
__storeI64($l14 + 4024, $t422);
$t423 = __loadI64($l28 + 16);
__storeI64($l14 + 4032, $t423);
$t424 = __loadF64($l0 + 2632);
$l9 = $t424;
F601::run(($l14 + 4016) & 0xFFFFFFFF);
$t425 = __loadF64($l0 + 2640);
$l8 = $t425;
$t426 = __loadI3216U($l0 + 2866);
$l25 = $t426;
$t427 = __loadI32($l0 + 2844);
$l2 = $t427;
F1059::run($l0, $l1, ($l14 + 4488) & 0xFFFFFFFF, $l26, ($l26 + 24) & 0xFFFFFFFF, $l3, $l4, $l5, ($l14 + 4064) & 0xFFFFFFFF);
__storeF64($l0 + 2632, $l9);
$t428 = __loadI32($l0 + 1848);
$t429 = __loadI64($l0 + 1856);
$t430 = __loadI64($l0 + 1864);
F69::run($t428, $t429, $t430);
__storeI32($l0 + 2844, $l2);
__storeI3216($l0 + 2866, $l25);
__storeF64($l0 + 2640, $l8);
$t431 = __loadI64($l14 + 4032);
__storeI64($l28 + 16, $t431);
$t432 = __loadI64($l14 + 4024);
__storeI64($l28 + 8, $t432);
$t433 = __loadI64($l14 + 4016);
__storeI64($l28, $t433);
break 3;
} while (false);
$t434 = __loadI64($l14 + 4056);
F69::run($l26, $l18, $t434);
F1082::run($l0);
break 10;
} while (false);
do {
do {
$l25 = ($l26 + 24) & 0xFFFFFFFF;
$t435 = F1060::run($l25);
$t436 = $t435 & 1;
if ($t436) { break 1; }
$t437 = F1083::run(($l14 + 4040) & 0xFFFFFFFF, $l26, $l25);
$t438 = $t437 & 1;
if ($t438) { break 3; }
break 2;
} while (false);
F1062::run(($l14 + 3984) & 0xFFFFFFFF, $l25, $l3, $l4, $l5);
do {
do {
do {
$t439 = __loadI328U($l14 + 3984);
$t440 = ($t439 === 0);
if ($t440) { break 1; }
$t441 = __loadI64($l14 + 4008);
$l18 = $t441;
$t442 = F1083::run(($l14 + 4040) & 0xFFFFFFFF, $l26, $l22);
$l13 = $t442;
$t443 = ($l18 >= 1);
if ($t443) { break 2; }
break 3;
} while (false);
__storeI64($l14 + 648, 0);
__storeI64($l14 + 640, 5);
__storeI32($l14 + 636, 0);
__storeI32($l14 + 632, 264785);
$t444 = F1061::run($l0, $l1, $l26, ($l14 + 632) & 0xFFFFFFFF, ($l14 + 4064) & 0xFFFFFFFF);
$t445 = __loadI64($l14 + 648);
$t446 = ($t445 < 1);
if ($t446) { break 4; }
F61::run(($l14 + 632) & 0xFFFFFFFF);
break 4;
} while (false);
F61::run($l22);
} while (false);
$t447 = $l13 & 1;
if ($t447) { break 2; }
} while (false);
do {
do {
$t448 = __loadI64($l2);
$l18 = $t448;
$t449 = __loadI64($l20);
$l2 = (int)(($l18 < -6917529027641081856));
$t450 = ((($l2) ? ((__shru64($l18, 56)) & 31) : $t449) !== 4);
if ($t450) { break 1; }
$t451 = __loadI32($l26);
$t452 = __loadI32((($l2) ? $l26 : $t451));
$t453 = ($t452 === 1953394534);
if ($t453) { break 2; }
} while (false);
F1059::run($l0, $l1, ($l14 + 4488) & 0xFFFFFFFF, $l26, $l25, $l3, $l4, $l5, ($l14 + 4064) & 0xFFFFFFFF);
break 2;
} while (false);
$t454 = __loadI64($l28);
__storeI64($l14 + 3960, $t454);
$t455 = __loadI64($l28 + 8);
__storeI64($l14 + 3968, $t455);
$t456 = __loadI64($l28 + 16);
__storeI64($l14 + 3976, $t456);
$t457 = __loadF64($l0 + 2632);
$l9 = $t457;
F601::run(($l14 + 3960) & 0xFFFFFFFF);
$t458 = __loadF64($l0 + 2640);
$l8 = $t458;
$t459 = __loadI3216U($l0 + 2866);
$l2 = $t459;
F1059::run($l0, $l1, ($l14 + 4488) & 0xFFFFFFFF, $l26, $l25, $l3, $l4, $l5, ($l14 + 4064) & 0xFFFFFFFF);
__storeF64($l0 + 2632, $l9);
$t460 = __loadI32($l0 + 1848);
$t461 = __loadI64($l0 + 1856);
$t462 = __loadI64($l0 + 1864);
F69::run($t460, $t461, $t462);
__storeI3216($l0 + 2866, $l2);
__storeF64($l0 + 2640, $l8);
$t463 = __loadI64($l14 + 3976);
__storeI64($l28 + 16, $t463);
$t464 = __loadI64($l14 + 3968);
__storeI64($l28 + 8, $t464);
$t465 = __loadI64($l14 + 3960);
__storeI64($l28, $t465);
} while (false);
$l17 = __add64($l17, -1);
$l26 = ($l26 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t466 = ($l27 & 0xFFFFFFFF);
if ($t466 === 0) { break 1; } elseif ($t466 === 1) { break 2; } else { break 1; }
} while (false);
$t467 = __loadI32($l25);
$t468 = F20::run(($l2) ? $l25 : $t467, 268339, 3);
$t469 = $t468;
if ($t469) { break 2; }
F1062::run(($l14 + 4192) & 0xFFFFFFFF, ($l25 + 24) & 0xFFFFFFFF, $l3, $l4, $l5);
$l20 = 0;
do {
do {
$t470 = __loadI328U($l14 + 4192);
$t471 = $t470 & 1;
if ($t471) { break 1; }
$l24 = 0;
$l27 = 5;
$l2 = 264785;
$l22 = 0;
break 2;
} while (false);
$t472 = __loadI64($l13 + 16);
__storeI64($l14 + 4184, $t472);
$t473 = __loadI64($l13 + 8);
__storeI64($l14 + 4176, $t473);
$t474 = __loadI64($l13);
__storeI64($l14 + 4168, $t474);
F59::run(($l14 + 296) & 0xFFFFFFFF, ($l14 + 4168) & 0xFFFFFFFF);
$t475 = __loadI64($l14 + 312);
$l23 = $t475;
$t476 = __loadI64($l14 + 304);
$l24 = $t476;
$t477 = __loadI32($l14 + 300);
$l2 = $t477;
$t478 = __loadI32($l14 + 296);
$l22 = $t478;
do {
$t479 = __loadI64($l14 + 4184);
$t480 = ($t479 < 1);
if ($t480) { break 1; }
F61::run(($l14 + 4168) & 0xFFFFFFFF);
} while (false);
__storeI64($l14 + 688, $l24);
__storeI32($l14 + 684, $l2);
__storeI32($l14 + 680, $l22);
__storeI64($l14 + 696, $l23);
F60::run(($l14 + 272) & 0xFFFFFFFF, ($l14 + 680) & 0xFFFFFFFF);
$t481 = __loadI64($l14 + 288);
$l24 = $t481;
$t482 = __loadI64($l14 + 280);
$l27 = $t482;
$t483 = __loadI32($l14 + 276);
$l22 = $t483;
$t484 = __loadI32($l14 + 272);
$l2 = $t484;
$t485 = ($l23 < 1);
if ($t485) { break 1; }
F61::run(($l14 + 680) & 0xFFFFFFFF);
} while (false);
__storeI32($l14 + 4148, $l22);
__storeI32($l14 + 4144, $l2);
__storeI64($l14 + 4160, $l24);
__storeI64($l14 + 4152, $l27);
do {
$l22 = (int)(($l24 < -6917529027641081856));
$l27 = __add64((($l22) ? ((__shru64($l24, 56)) & 31) : $l27), -5);
$t486 = __ltu64(2, $l27);
if ($t486) { break 1; }
do {
do {
do {
do {
$t487 = ($l27 & 0xFFFFFFFF);
if ($t487 === 0) { break 3; } elseif ($t487 === 1) { break 2; } elseif ($t487 === 2) { break 1; } else { break 3; }
} while (false);
do {
$l2 = ($l22) ? (($l14 + 4144) & 0xFFFFFFFF) : $l2;
$t488 = F20::run($l2, 268444, 7);
$t489 = ($t488 === 0);
if ($t489) { break 1; }
$t490 = F20::run($l2, 264307, 7);
$t491 = $t490;
if ($t491) { break 5; }
break 4;
} while (false);
do {
$t492 = ($l24 < 1);
if ($t492) { break 1; }
F61::run(($l14 + 4144) & 0xFFFFFFFF);
} while (false);
__storeI3216($l0 + 2866, 257);
__storeI64($l0 + 2640, 4608533498688228557);
break 6;
} while (false);
$t493 = F20::run(($l22) ? (($l14 + 4144) & 0xFFFFFFFF) : $l2, 263679, 6);
$l20 = (int)(($t493 === 0));
break 3;
} while (false);
$t494 = F20::run(($l22) ? (($l14 + 4144) & 0xFFFFFFFF) : $l2, 264785, 5);
$t495 = $t494;
if ($t495) { break 2; }
} while (false);
do {
$t496 = ($l24 < 1);
if ($t496) { break 1; }
F61::run(($l14 + 4144) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 2866, $l36);
__storeF64($l0 + 2640, $l42);
$t497 = __loadI328U($l1 + 2867);
__storeI328($l0 + 2867, $t497);
break 3;
} while (false);
do {
$t498 = ($l24 < 1);
if ($t498) { break 1; }
F61::run(($l14 + 4144) & 0xFFFFFFFF);
} while (false);
$t499 = ($l20 === 0);
if ($t499) { break 2; }
do {
$t500 = ($l16 === 0);
if ($t500) { break 1; }
__storeI328($l0 + 2867, $l32);
__storeI328($l0 + 2866, $l31);
__storeF64($l0 + 2640, $l43);
break 3;
} while (false);
__storeI328($l0 + 2866, $l36);
__storeF64($l0 + 2640, $l42);
$t501 = __loadI328U($l1 + 2867);
__storeI328($l0 + 2867, $t501);
break 2;
} while (false);
$t502 = __loadI32($l25);
$t503 = __loadI32((($l2) ? $l25 : $t502));
$t504 = ($t503 !== 1953394534);
if ($t504) { break 1; }
$t505 = __loadI64($l28);
__storeI64($l14 + 4224, $t505);
$t506 = __loadI64($l28 + 8);
__storeI64($l14 + 4232, $t506);
$t507 = __loadI64($l28 + 16);
__storeI64($l14 + 4240, $t507);
$t508 = __loadF64($l0 + 2632);
$l41 = $t508;
F601::run(($l14 + 4224) & 0xFFFFFFFF);
$t509 = __loadI3216U($l0 + 2828);
$l2 = $t509;
$t510 = __loadI328U($l0 + 2865);
$l20 = $t510;
$t511 = __loadI328U($l0 + 2915);
$l22 = $t511;
F1059::run($l0, $l1, ($l14 + 4488) & 0xFFFFFFFF, $l25, ($l25 + 24) & 0xFFFFFFFF, $l3, $l4, $l5, ($l14 + 4248) & 0xFFFFFFFF);
__storeF64($l0 + 2632, $l41);
$t512 = __loadI32($l0 + 1848);
$t513 = __loadI64($l0 + 1856);
$t514 = __loadI64($l0 + 1864);
F69::run($t512, $t513, $t514);
__storeI328($l0 + 2915, $l22);
__storeI328($l0 + 2865, $l20);
__storeI3216($l0 + 2828, $l2);
$t515 = __loadI64($l14 + 4240);
__storeI64($l28 + 16, $t515);
$t516 = __loadI64($l14 + 4232);
__storeI64($l28 + 8, $t516);
$t517 = __loadI64($l14 + 4224);
__storeI64($l28, $t517);
} while (false);
$l18 = __add64($l18, -1);
$l25 = ($l25 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1062::run(($l14 + 4376) & 0xFFFFFFFF, ($l25 + 24) & 0xFFFFFFFF, $l3, $l4, $l5);
do {
do {
$t518 = __loadI328U($l14 + 4376);
$t519 = $t518 & 1;
if ($t519) { break 1; }
$l24 = 0;
$l27 = 5;
$l20 = 0;
$l2 = 264785;
break 2;
} while (false);
$t520 = __loadI64($l22 + 16);
__storeI64($l14 + 4368, $t520);
$t521 = __loadI64($l22 + 8);
__storeI64($l14 + 4360, $t521);
$t522 = __loadI64($l22);
__storeI64($l14 + 4352, $t522);
F59::run(($l14 + 344) & 0xFFFFFFFF, ($l14 + 4352) & 0xFFFFFFFF);
$t523 = __loadI64($l14 + 360);
$l23 = $t523;
$t524 = __loadI64($l14 + 352);
$l24 = $t524;
$t525 = __loadI32($l14 + 348);
$l2 = $t525;
$t526 = __loadI32($l14 + 344);
$l20 = $t526;
do {
$t527 = __loadI64($l14 + 4368);
$t528 = ($t527 < 1);
if ($t528) { break 1; }
F61::run(($l14 + 4352) & 0xFFFFFFFF);
} while (false);
__storeI64($l14 + 712, $l24);
__storeI32($l14 + 708, $l2);
__storeI32($l14 + 704, $l20);
__storeI64($l14 + 720, $l23);
F60::run(($l14 + 320) & 0xFFFFFFFF, ($l14 + 704) & 0xFFFFFFFF);
$t529 = __loadI64($l14 + 336);
$l24 = $t529;
$t530 = __loadI64($l14 + 328);
$l27 = $t530;
$t531 = __loadI32($l14 + 324);
$l20 = $t531;
$t532 = __loadI32($l14 + 320);
$l2 = $t532;
$t533 = ($l23 < 1);
if ($t533) { break 1; }
F61::run(($l14 + 704) & 0xFFFFFFFF);
} while (false);
__storeI32($l14 + 4332, $l20);
__storeI64($l14 + 4344, $l24);
__storeI64($l14 + 4336, $l27);
__storeI32($l14 + 4328, $l2);
do {
do {
do {
do {
do {
$l20 = (int)(($l24 < -6917529027641081856));
$l27 = __add64((($l20) ? ((__shru64($l24, 56)) & 31) : $l27), -5);
$t534 = __ltu64(2, $l27);
if ($t534) { break 1; }
$l2 = ($l20) ? (($l14 + 4328) & 0xFFFFFFFF) : $l2;
do {
do {
do {
$t535 = ($l27 & 0xFFFFFFFF);
if ($t535 === 0) { break 3; } elseif ($t535 === 1) { break 2; } elseif ($t535 === 2) { break 1; } else { break 3; }
} while (false);
do {
$t536 = __loadI6432U((($l2 + 3) & 0xFFFFFFFF));
$t537 = __loadI6432U($l2);
$l27 = ($t536 << (32 & 63)) | $t537;
$t538 = ($l27 === 7809639177727340137);
if ($t538) { break 1; }
$t539 = ($l27 !== 8388361560772865641);
if ($t539) { break 4; }
} while (false);
do {
$t540 = F20::run($l2, 268444, 7);
$t541 = ($t540 === 0);
if ($t541) { break 1; }
$t542 = F20::run($l2, 264307, 7);
$t543 = $t542;
if ($t543) { break 6; }
__copy($__bloodpdfEngineM, ($l14 + 8680) & 0xFFFFFFFF, $l1, 2936);
F167::run(($l14 + 8680) & 0xFFFFFFFF);
break 8;
} while (false);
F181::run(($l14 + 8680) & 0xFFFFFFFF);
break 7;
} while (false);
$t544 = __loadI6432U((($l2 + 2) & 0xFFFFFFFF));
$t545 = __loadI6432U($l2);
$t546 = ((($t544 << (32 & 63)) | $t545) === 8390880614927459698);
if ($t546) { break 3; }
break 2;
} while (false);
$t547 = __loadI6432U((($l2 + 1) & 0xFFFFFFFF));
$t548 = __loadI6432U($l2);
$t549 = ((($t547 << (32 & 63)) | $t548) === 8387236799033077365);
if ($t549) { break 3; }
} while (false);
$t550 = ($l24 < 1);
if ($t550) { break 5; }
F61::run(($l14 + 4328) & 0xFFFFFFFF);
break 5;
} while (false);
$t551 = F20::run($l2, 263679, 6);
$t552 = ($t551 === 0);
if ($t552) { break 2; }
} while (false);
F1063::run(($l14 + 8680) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
do {
$t553 = $l30;
if ($t553) { break 1; }
F1063::run(($l14 + 8680) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l14 + 8680) & 0xFFFFFFFF, $l16, 2936);
F167::run(($l14 + 8680) & 0xFFFFFFFF);
} while (false);
$t554 = __loadF64($l14 + 11312);
__storeF64($l0 + 2632, $t554);
$t555 = __loadI64($l13);
__storeI64($l14 + 8600, $t555);
$t556 = __loadI64($l13 + 8);
__storeI64($l14 + 8608, $t556);
$t557 = __loadI64($l13 + 16);
__storeI64($l14 + 8616, $t557);
F601::run(($l14 + 8600) & 0xFFFFFFFF);
$t558 = __loadI32($l0 + 1848);
$t559 = __loadI64($l0 + 1856);
$t560 = __loadI64($l0 + 1864);
F69::run($t558, $t559, $t560);
$t561 = __loadI64($l14 + 8616);
__storeI64($l28 + 16, $t561);
$t562 = __loadI64($l14 + 8608);
__storeI64($l28 + 8, $t562);
$t563 = __loadI64($l14 + 8600);
__storeI64($l28, $t563);
$t564 = __loadI32($l14 + 11524);
__storeI32($l0 + 2844, $t564);
$t565 = __loadF64($l14 + 11320);
__storeF64($l0 + 2640, $t565);
$t566 = __loadI328U($l14 + 11546);
__storeI328($l0 + 2866, $t566);
$t567 = __loadI328U($l14 + 11547);
$l2 = $t567;
F918::run(($l14 + 8680) & 0xFFFFFFFF);
__storeI328($l0 + 2867, $l2);
$t568 = ($l24 < 1);
if ($t568) { break 1; }
F61::run(($l14 + 4328) & 0xFFFFFFFF);
} while (false);
$l18 = __add64($l18, -1);
$l25 = ($l25 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l14 + 11616) & 0xFFFFFFFF;
return $l12;
}
}
