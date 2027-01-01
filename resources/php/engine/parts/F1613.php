<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1613 {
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
$l6 = ($__bloodpdfEngineG0 - 960) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F970::run(($l6 + 272) & 0xFFFFFFFF, $l3, 44);
$t0 = __loadI64($l6 + 288);
$l7 = $t0;
$t1 = __loadI32($l6 + 272);
$l8 = $t1;
do {
$t2 = __loadI64($l6 + 280);
$l9 = $t2;
$t3 = ($l9 === 0);
if ($t3) { break 1; }
$t4 = __loadI32($l2);
$t5 = __loadI64($l2 + 16);
$l10 = $t5;
$l3 = (int)(($l10 < -6917529027641081856));
$l11 = ($l3) ? $l2 : $t4;
do {
do {
do {
$t6 = __loadI64($l2 + 8);
$l12 = ($l3) ? ((__shru64($l10, 56)) & 31) : $t6;
$t7 = ($l12 === 16);
if ($t7) { break 1; }
$t8 = ($l12 !== 10);
if ($t8) { break 2; }
$t9 = F21::run($l11, 1059304, 10);
$t10 = $t9;
if ($t10) { break 2; }
__storeI32($l1, 0);
break 3;
} while (false);
$t11 = F21::run($l11, 1058892, 16);
$t12 = ($t11 === 0);
if ($t12) { break 2; }
} while (false);
$t13 = __loadI64($l0 + 16);
$l13 = $t13;
$t14 = __loadI32($l0);
$l2 = $t14;
$l14 = __add64($l12, -15);
$t15 = __loadI64($l0 + 8);
$l15 = $t15;
$l16 = $l15;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l15 === $l10);
if ($t16) { break 3; }
$l17 = __add64($l10, 1);
do {
$t17 = __ltu64(4, $l14);
if ($t17) { break 1; }
do {
do {
do {
do {
do {
do {
do {
$t18 = ($l14 & 0xFFFFFFFF);
if ($t18 === 0) { break 3; } elseif ($t18 === 1) { break 8; } elseif ($t18 === 2) { break 2; } elseif ($t18 === 3) { break 8; } elseif ($t18 === 4) { break 1; } else { break 3; }
} while (false);
$t19 = F21::run($l11, 1054512, 19);
$t20 = $t19;
if ($t20) { break 7; }
F1616::run(($l6 + 144) & 0xFFFFFFFF, ($l8 + (__mul32((((__remu64($l10, $l9)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l4);
$t21 = !__ltu64($l10, $l16);
if ($t21) { break 4; }
do {
$t22 = ($l13 !== 0);
if ($t22) { break 1; }
__storeI64($l6 + 952, 0);
__storeI64($l6 + 944, $l16);
__storeI32($l6 + 940, 0);
__storeI32($l6 + 936, $l2);
F383::run(($l6 + 936) & 0xFFFFFFFF, $l16, $l16, 4153662641);
$t23 = __loadI32($l6 + 936);
$l2 = $t23;
$t24 = __loadI64($l6 + 944);
$l16 = $t24;
$t25 = __loadI64($l6 + 952);
$l13 = $t25;
__storeI64($l0 + 16, $l13);
__storeI64($l0 + 8, $l16);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
__copy($__bloodpdfEngineM, ((($l2 + (__mul32((($l10 & 0xFFFFFFFF)), 472))) & 0xFFFFFFFF) + 360) & 0xFFFFFFFF, ($l6 + 144) & 0xFFFFFFFF, 48);
break 7;
} while (false);
$t26 = F21::run($l11, 1052172, 17);
$t27 = ($t26 === 0);
if ($t27) { break 2; }
break 6;
} while (false);
$t28 = F21::run($l11, 1057159, 15);
$t29 = $t28;
if ($t29) { break 5; }
F1014::run(($l6 + 144) & 0xFFFFFFFF, ($l8 + (__mul32((((__remu64($l10, $l9)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l4);
$t30 = !__ltu64($l10, $l16);
if ($t30) { break 3; }
do {
$t31 = ($l13 !== 0);
if ($t31) { break 1; }
__storeI64($l6 + 952, 0);
__storeI64($l6 + 944, $l16);
__storeI32($l6 + 940, 0);
__storeI32($l6 + 936, $l2);
F383::run(($l6 + 936) & 0xFFFFFFFF, $l16, $l16, 4153662641);
$t32 = __loadI32($l6 + 936);
$l2 = $t32;
$t33 = __loadI64($l6 + 944);
$l16 = $t33;
$t34 = __loadI64($l6 + 952);
$l13 = $t34;
__storeI64($l0 + 16, $l13);
__storeI64($l0 + 8, $l16);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
__copy($__bloodpdfEngineM, ((($l2 + (__mul32((($l10 & 0xFFFFFFFF)), 472))) & 0xFFFFFFFF) + 304) & 0xFFFFFFFF, ($l6 + 144) & 0xFFFFFFFF, 56);
break 5;
} while (false);
F65::run(($l6 + 24) & 0xFFFFFFFF, ($l8 + (__mul32((((__remu64($l10, $l9)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t35 = __loadI64($l6 + 40);
$l18 = $t35;
__storeI64($l6 + 336, $l18);
$t36 = __loadI64($l6 + 32);
__storeI64($l6 + 328, $t36);
$t37 = __loadI64($l6 + 24);
__storeI64($l6 + 320, $t37);
F829::run($l6, ($l6 + 320) & 0xFFFFFFFF);
$t38 = __loadI64($l6 + 16);
$l19 = $t38;
$t39 = __loadI64($l6 + 8);
$l20 = $t39;
$t40 = __loadI32($l6 + 4);
$l3 = $t40;
$t41 = __loadI32($l6);
$l21 = $t41;
do {
$t42 = ($l18 < 1);
if ($t42) { break 1; }
F64::run(($l6 + 320) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 312, $l19);
__storeI64($l6 + 304, $l20);
__storeI32($l6 + 300, $l3);
__storeI32($l6 + 296, $l21);
$t43 = F1007::run(($l6 + 296) & 0xFFFFFFFF);
$l18 = $t43;
do {
$t44 = __loadI64($l6 + 312);
$t45 = ($t44 < 1);
if ($t45) { break 1; }
F64::run(($l6 + 296) & 0xFFFFFFFF);
} while (false);
$t46 = !__ltu64($l10, $l16);
if ($t46) { break 3; }
$l18 = ((($l18 & 255) === 0)) ? 0 : (__shru64($l18, 8));
do {
$t47 = ($l13 !== 0);
if ($t47) { break 1; }
__storeI64($l6 + 952, 0);
__storeI64($l6 + 944, $l16);
__storeI32($l6 + 940, 0);
__storeI32($l6 + 936, $l2);
F383::run(($l6 + 936) & 0xFFFFFFFF, $l16, $l16, 4153662641);
$t48 = __loadI32($l6 + 936);
$l2 = $t48;
$t49 = __loadI64($l6 + 944);
$l16 = $t49;
$t50 = __loadI64($l6 + 952);
$l13 = $t50;
__storeI64($l0 + 16, $l13);
__storeI64($l0 + 8, $l16);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
$l3 = ($l2 + (__mul32((($l10 & 0xFFFFFFFF)), 472))) & 0xFFFFFFFF;
$l21 = ($l18 & 0xFFFFFFFF);
__storeI328((($l3 + 434) & 0xFFFFFFFF), $l21 >> (16 & 31));
__storeI3216((($l3 + 432) & 0xFFFFFFFF), $l21);
break 4;
} while (false);
F48::run(2076831320, 210);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2076831320, 223);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2076831320, 236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l17;
continue 1;
}
} while (false);
$t51 = __loadI32($l0);
$l22 = $t51;
__storeI64($l0, 0);
$t52 = __loadI64($l0 + 8);
$l23 = $t52;
__storeI64($l0 + 8, 0);
$t53 = __loadI64($l0 + 16);
$l24 = $t53;
__storeI64($l0 + 16, 0);
$l25 = ($l6 + 848) & 0xFFFFFFFF;
$l26 = ($l6 + 792) & 0xFFFFFFFF;
$l27 = ($l6 + 876) & 0xFFFFFFFF;
$l28 = ($l6 + 872) & 0xFFFFFFFF;
$l29 = (($l6 + 416) & 0xFFFFFFFF) | 4;
$l30 = (($l6 + 440) & 0xFFFFFFFF) | 4;
$l31 = ((($l6 + 464) & 0xFFFFFFFF) + 304) & 0xFFFFFFFF;
$l32 = ((($l6 + 464) & 0xFFFFFFFF) + 360) & 0xFFFFFFFF;
$l33 = ($l6 + 908) & 0xFFFFFFFF;
$l21 = ($l6 + 904) & 0xFFFFFFFF;
$l34 = ($l6 + 935) & 0xFFFFFFFF;
$l35 = ($l6 + 933) & 0xFFFFFFFF;
$l36 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t54 = ($l10 === $l9);
if ($t54) { break 1; }
__storeI328($l31 + 16, 0);
__storeI64($l31 + 8, 0);
__storeI64($l31, 0);
__storeI64($l26, 0);
__storeI64($l26 + 8, 0);
__storeI328($l26 + 16, 0);
__storeI64($l32, 0);
__storeI64($l32 + 8, 0);
__storeI64($l25, 0);
__storeI64($l25 + 8, 0);
__storeI328($l6 + 840, 2);
__storeI328($l6 + 816, 0);
__storeI328($l6 + 864, 2);
__storeI328($l6 + 624, 0);
__storeI328($l6 + 704, 0);
__storeI328($l6 + 464, 0);
__storeI32($l6 + 872, 1097374);
__storeI648($l34, 0);
__storeI6416($l35, 0);
__storeI64($l27 + 15, 0);
__storeI64($l27 + 8, 0);
__storeI64($l27, 0);
__storeI64($l33, 0);
__storeI64($l33 + 8, 0);
__storeI32($l33 + 16, 0);
__storeI6432($l6 + 929, 0);
__storeI3216($l6 + 899, 1);
__storeI328($l6 + 928, 0);
__storeI32($l6 + 904, 1097374);
$l17 = __add64($l36, 1);
$l2 = (int)(($l17 === $l23));
do {
$t55 = ($l12 !== 16);
if ($t55) { break 1; }
$t56 = F21::run($l11, 1058892, 16);
$t57 = $t56;
if ($t57) { break 1; }
$t58 = ($l23 === 0);
if ($t58) { break 1; }
$l3 = ($l22 + (__mul32((($l36 & 0xFFFFFFFF)), 472))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l32, ($l3 + 360) & 0xFFFFFFFF, 48);
__copy($__bloodpdfEngineM, $l31, ($l3 + 304) & 0xFFFFFFFF, 56);
$t59 = __loadI328U((($l3 + 434) & 0xFFFFFFFF));
__storeI328((((($l6 + 464) & 0xFFFFFFFF) + 434) & 0xFFFFFFFF), $t59);
$t60 = __loadI3216U($l3 + 432);
__storeI3216($l6 + 896, $t60);
} while (false);
$l36 = ($l2) ? 0 : $l17;
$l37 = __add64($l10, 1);
F970::run(($l6 + 248) & 0xFFFFFFFF, ($l8 + (__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, 47);
$l17 = 0;
__storeI64($l30, 0);
__storeI64($l30 + 8, 0);
__storeI32($l30 + 16, 0);
__storeI64($l29, 0);
__storeI64($l29 + 8, 0);
__storeI32($l29 + 16, 0);
__storeI32($l6 + 440, 1097374);
__storeI32($l6 + 416, 1097374);
$t61 = __loadI64($l6 + 264);
$l38 = $t61;
$t62 = __loadI64($l6 + 256);
$l19 = $t62;
$t63 = __loadI32($l6 + 248);
$l39 = $t63;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t64 = ($l15 === $l19);
if ($t64) { break 3; }
F879::run(($l6 + 224) & 0xFFFFFFFF, ($l39 + (__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l13 = __add64($l15, 1);
$l10 = 0;
$t65 = __loadI64($l6 + 240);
$l18 = $t65;
$t66 = __loadI64($l6 + 232);
$l14 = $t66;
$t67 = __loadI32($l6 + 224);
$l40 = $t67;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = $l17;
$l3 = __mul32((($l10 & 0xFFFFFFFF)), 24);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t68 = ($l14 === $l10);
if ($t68) { break 1; }
$l2 = ($l40 + $l3) & 0xFFFFFFFF;
F829::run(($l6 + 120) & 0xFFFFFFFF, $l2);
$t69 = __loadI64($l6 + 136);
$l17 = $t69;
__storeI64($l6 + 408, $l17);
$t70 = __loadI64($l6 + 128);
__storeI64($l6 + 400, $t70);
$t71 = __loadI64($l6 + 120);
__storeI64($l6 + 392, $t71);
$t72 = F66::run(($l6 + 392) & 0xFFFFFFFF, 1239576);
$t73 = (($t72 & 1) === 0);
if ($t73) { break 3; }
$t74 = F830::run($l2, 1244048);
$t75 = (($t74 & 1) === 0);
if ($t75) { break 3; }
do {
$t76 = ($l17 < 1);
if ($t76) { break 1; }
F64::run(($l6 + 392) & 0xFFFFFFFF);
} while (false);
$t77 = __loadI64($l2 + 16);
$l17 = $t77;
$t78 = __loadI64($l2 + 8);
$l17 = (($l17 < -6917529027641081856)) ? ((__shru64($l17, 56)) & 31) : $t78;
$l20 = __add64($l17, -1);
$t79 = __ltu64($l17, $l20);
if ($t79) { break 2; }
F67::run(($l6 + 96) & 0xFFFFFFFF, $l2, 4, $l20);
$t80 = __loadI64($l6 + 112);
__storeI64($l6 + 384, $t80);
$t81 = __loadI64($l6 + 104);
__storeI64($l6 + 376, $t81);
$t82 = __loadI64($l6 + 96);
__storeI64($l6 + 368, $t82);
F65::run(($l6 + 72) & 0xFFFFFFFF, ($l6 + 368) & 0xFFFFFFFF);
$t83 = __loadI64($l6 + 88);
$l17 = $t83;
$t84 = __loadI64($l6 + 80);
$l20 = $t84;
$t85 = __loadI32($l6 + 76);
$l2 = $t85;
$t86 = __loadI32($l6 + 72);
$l3 = $t86;
do {
$t87 = __loadI64($l6 + 384);
$t88 = ($t87 < 1);
if ($t88) { break 1; }
F64::run(($l6 + 368) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 360, $l17);
__storeI64($l6 + 352, $l20);
__storeI32($l6 + 348, $l2);
__storeI32($l6 + 344, $l3);
F1617::run(($l6 + 48) & 0xFFFFFFFF, ($l6 + 344) & 0xFFFFFFFF);
$t89 = __loadI64($l6 + 64);
$l17 = $t89;
$t90 = __loadI64($l6 + 56);
$l20 = $t90;
$t91 = __loadI32($l6 + 52);
$l2 = $t91;
$t92 = __loadI32($l6 + 48);
$l3 = $t92;
do {
$t93 = __loadI64($l6 + 360);
$t94 = ($t93 < 1);
if ($t94) { break 1; }
F64::run(($l6 + 344) & 0xFFFFFFFF);
} while (false);
do {
$t95 = ($l16 < 1);
if ($t95) { break 1; }
F64::run($l28);
} while (false);
$l10 = __add64($l10, 1);
__storeI64($l6 + 888, $l17);
__storeI64($l6 + 880, $l20);
__storeI32($l6 + 876, $l2);
__storeI32($l6 + 872, $l3);
continue 5;
} while (false);
F347::run($l40, $l14, $l18);
$l17 = $l16;
$l15 = $l13;
continue 5;
} while (false);
F45::run(2076831320, 115);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t96 = F344::run(($l6 + 392) & 0xFFFFFFFF, 1221024);
$t97 = (($t96 & 1) === 0);
if ($t97) { break 1; }
do {
$t98 = __loadI64($l6 + 408);
$t99 = ($t98 < 1);
if ($t99) { break 1; }
F64::run(($l6 + 392) & 0xFFFFFFFF);
} while (false);
$t100 = __loadI64($l2 + 16);
$l17 = $t100;
__storeI64($l6 + 216, $l17);
$t101 = __loadI64($l2 + 8);
__storeI64($l6 + 208, $t101);
$t102 = __loadI64($l2);
__storeI64($l6 + 200, $t102);
do {
do {
$t103 = ($l17 > 0);
if ($t103) { break 1; }
$t104 = ($l17 !== -5764607523034234880);
if ($t104) { break 2; }
} while (false);
F73::run(($l6 + 200) & 0xFFFFFFFF);
} while (false);
do {
$t105 = __loadI64($l6 + 920);
$t106 = ($t105 < 1);
if ($t106) { break 1; }
F64::run($l21);
} while (false);
$t107 = __loadI64($l6 + 216);
__storeI64($l21 + 16, $t107);
$t108 = __loadI64($l6 + 208);
__storeI64($l21 + 8, $t108);
$t109 = __loadI64($l6 + 200);
__storeI64($l21, $t109);
break 2;
} while (false);
do {
$t110 = F1007::run(($l6 + 392) & 0xFFFFFFFF);
$l17 = $t110;
$t111 = (($l17 & 255) !== 1);
if ($t111) { break 1; }
$l2 = (($l17 & 0xFFFFFFFF)) >> (8 & 31);
do {
$t112 = __loadI64($l6 + 408);
$t113 = ($t112 < 1);
if ($t113) { break 1; }
F64::run(($l6 + 392) & 0xFFFFFFFF);
} while (false);
__storeI3216($l6 + 896, $l2);
__storeI328((((($l6 + 464) & 0xFFFFFFFF) + 434) & 0xFFFFFFFF), $l2 >> (16 & 31));
break 2;
} while (false);
do {
do {
do {
$t114 = F1044::run($l2, $l5);
$l17 = $t114;
$t115 = (($l17 & 255) === 1);
if ($t115) { break 1; }
$l41 = 1;
$t116 = __loadI64($l6 + 408);
$l17 = $t116;
$t117 = __loadI64($l6 + 400);
$l42 = (int)(($l17 < -6917529027641081856));
$t118 = ((($l42) ? ((__shru64($l17, 56)) & 31) : $t117) === 4);
if ($t118) { break 2; }
break 3;
} while (false);
$l2 = ((__shru64($l17, 8)) & 0xFFFFFFFF);
do {
$t119 = __loadI64($l6 + 408);
$t120 = ($t119 < 1);
if ($t120) { break 1; }
F64::run(($l6 + 392) & 0xFFFFFFFF);
} while (false);
__storeI32($l1, $l2);
break 3;
} while (false);
$t121 = __loadI32($l6 + 392);
$t122 = __loadI32((($l42) ? (($l6 + 392) & 0xFFFFFFFF) : $t121));
$l41 = (int)(($t122 !== 1701736302));
} while (false);
do {
$t123 = ($l17 < 1);
if ($t123) { break 1; }
F64::run(($l6 + 392) & 0xFFFFFFFF);
} while (false);
$t124 = ($l41 === 0);
if ($t124) { break 1; }
$t125 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l17 = $t125;
$t126 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l41 = (int)(($l17 < -6917529027641081856));
$l17 = ($l41) ? ((__shru64($l17, 56)) & 31) : $t126;
$t127 = __loadI32($l2);
$l2 = ($l41) ? $l2 : $t127;
do {
$t128 = ($l15 !== 0);
if ($t128) { break 1; }
F92::run(($l6 + 440) & 0xFFFFFFFF, $l2, $l17, 4153662641);
F188::run(($l6 + 440) & 0xFFFFFFFF, 1093929, 1, 4153662641);
break 2;
} while (false);
F92::run(($l6 + 416) & 0xFFFFFFFF, $l2, $l17, 4153662641);
F188::run(($l6 + 416) & 0xFFFFFFFF, 1093929, 1, 4153662641);
} while (false);
$l10 = __add64($l10, 1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
break;
}
break;
}
} while (false);
F385::run($l22, $l23, $l24);
break 3;
} while (false);
F347::run($l39, $l19, $l38);
do {
do {
$t129 = __loadI64($l6 + 456);
$l10 = $t129;
$t130 = __loadI64($l6 + 448);
$t131 = (((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $t130) === 0);
if ($t131) { break 1; }
F1616::run(($l6 + 144) & 0xFFFFFFFF, ($l6 + 440) & 0xFFFFFFFF, $l4);
do {
$t132 = __loadI64($l6 + 456);
$t133 = ($t132 < 1);
if ($t133) { break 1; }
F64::run(($l6 + 440) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l32, ($l6 + 144) & 0xFFFFFFFF, 48);
break 2;
} while (false);
$t134 = ($l10 < 1);
if ($t134) { break 1; }
F64::run(($l6 + 440) & 0xFFFFFFFF);
} while (false);
do {
do {
$t135 = __loadI64($l6 + 432);
$l10 = $t135;
$t136 = __loadI64($l6 + 424);
$t137 = (((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $t136) === 0);
if ($t137) { break 1; }
F1014::run(($l6 + 144) & 0xFFFFFFFF, ($l6 + 416) & 0xFFFFFFFF, $l4);
do {
$t138 = __loadI64($l6 + 432);
$t139 = ($t138 < 1);
if ($t139) { break 1; }
F64::run(($l6 + 416) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l31, ($l6 + 144) & 0xFFFFFFFF, 56);
break 2;
} while (false);
$t140 = ($l10 < 1);
if ($t140) { break 1; }
F64::run(($l6 + 416) & 0xFFFFFFFF);
} while (false);
$t141 = F74::run($l0, 472, 4153662641);
__copy($__bloodpdfEngineM, $t141, ($l6 + 464) & 0xFFFFFFFF, 472);
$l10 = $l37;
continue 1;
}
} while (false);
F347::run($l8, $l9, $l7);
$__bloodpdfEngineG0 = ($l6 + 960) & 0xFFFFFFFF;
}
}
