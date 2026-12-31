<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1452 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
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
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0.0;
$l58 = 0.0;
$l59 = 0.0;
$l60 = 0.0;
$l61 = 0.0;
$l62 = 0.0;
$l63 = 0.0;
$l64 = 0.0;
$l65 = 0.0;
$l66 = 0.0;
$l67 = 0.0;
$l68 = 0.0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l11 = ($__bloodpdfEngineG0 - 4896) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
do {
$t0 = __loadI64($l1 + 8);
$l12 = $t0;
$t1 = ($l12 === 0);
if ($t1) { break 1; }
$t2 = __loadI328U($l2 + 452);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
$t4 = __loadF64($l2 + 392);
$l13 = $t4;
$t5 = ($l13 <= (0.0));
if ($t5) { break 1; }
$t6 = __loadI32($l1);
$l1 = $t6;
F1448::run(($l11 + 2464) & 0xFFFFFFFF, $l1, $l12);
F1400::run(($l11 + 2440) & 0xFFFFFFFF, $l1, $l12, $l2);
$t7 = __loadI32($l11 + 2440);
$l14 = $t7;
$t8 = __loadI64($l11 + 2448);
$l12 = $t8;
F1448::run(($l11 + 2408) & 0xFFFFFFFF, (($l12 === 0)) ? 437376 : $l14, $l12);
$t9 = __loadI32($l2 + 442);
$l15 = $t9;
$l16 = 1;
$l17 = 0;
$l18 = 0;
do {
$l1 = $l7 & 1;
$t10 = ($l1 === 0);
if ($t10) { break 1; }
$l16 = 1;
$l17 = 0;
do {
$t11 = __loadI328U($l2 + 76);
$t12 = ($t11 !== 1);
if ($t12) { break 1; }
$t13 = __loadI32($l2 + 72);
$t14 = __loadI328U($l2 + 77);
$l7 = ($t14) ? $l15 : $t13;
$t15 = ($l7 < 16777216);
if ($t15) { break 1; }
$l17 = 0;
$l18 = 0;
$t16 = __loadF64($l2 + 400);
$t17 = (((int)(($t16 > (0.0)))) === 0);
if ($t17) { break 2; }
$l17 = 1;
$l16 = 0;
$l18 = $l7;
break 2;
} while (false);
$l18 = 0;
} while (false);
$t18 = __loadI328U($l2 + 109);
$l7 = $t18;
$t19 = __loadI32($l2 + 104);
$l19 = $t19;
do {
do {
$t20 = ($l1 === 0);
if ($t20) { break 1; }
$l1 = ($l2 + 48) & 0xFFFFFFFF;
do {
do {
do {
$t21 = __loadF64($l2 + 400);
$l20 = $t21;
$t22 = (((int)(($l20 > (0.0)))) === 0);
if ($t22) { break 1; }
F1401::run(($l11 + 2328) & 0xFFFFFFFF, $l0, $l3, $l4, $l1, ($l11 + 2464) & 0xFFFFFFFF, $l2, $l5, $l6, $l15);
$t23 = __loadI328U($l11 + 2328);
$l21 = $t23;
$t24 = $l21;
if ($t24) { break 2; }
$t25 = __loadF64($l11 + 2408);
$t26 = __loadF64($l11 + 2416);
F1770::run(($l11 + 2168) & 0xFFFFFFFF, $l0, $l3, $l4, $l1, ($l11 + 2464) & 0xFFFFFFFF, $t25, $t26, $l2, $l5, $l6, $l15);
$t27 = __loadI328U($l11 + 2168);
$l22 = (int)(($t27 === 0));
$l21 = 0;
break 3;
} while (false);
$l21 = 0;
__storeI328($l11 + 2328, 0);
} while (false);
__storeI328($l11 + 2168, 0);
$l22 = 1;
} while (false);
$l12 = 0;
$t28 = ($l16 ^ 1) | ((int)(($l21 !== 0)));
if ($t28) { break 2; }
$t29 = ($l22 === 0);
if ($t29) { break 2; }
$l21 = 0;
$t30 = __loadI64($l2 + 64);
$l23 = $t30;
$t31 = __loadI64($l2 + 56);
$t32 = (((($l23 < -6917529027641081856)) ? ((__shru64($l23, 56)) & 31) : $t31) === 0);
if ($t32) { break 2; }
$t33 = (((int)(($l20 > (0.0)))) === 0);
if ($t33) { break 2; }
$t34 = F1339::run($l0, $l3, $l1);
$l12 = $t34;
break 2;
} while (false);
$l21 = 0;
__storeI328($l11 + 2168, 0);
__storeI328($l11 + 2328, 0);
$l12 = 0;
} while (false);
$l24 = 0.75;
do {
$t35 = __loadI328U($l2 + 455);
$t36 = $t35;
if ($t36) { break 1; }
$t37 = F1236::run($l2);
$l24 = $t37;
} while (false);
$t38 = __loadF64($l2 + 376);
$l25 = $l24 * $t38;
$t39 = __loadF64($l2 + 408);
$l20 = $t39;
$l1 = 0;
do {
do {
$t40 = __loadI328U($l2 + 108);
$t41 = ($t40 === 1);
if ($t41) { break 1; }
$l26 = 0;
break 2;
} while (false);
$l26 = 0;
$l7 = ($l7) ? $l15 : $l19;
$t42 = ($l7 < 16777216);
if ($t42) { break 1; }
$l1 = ((int)(($l20 > (0.0)))) & ((int)(($l25 > (0.0))));
$l26 = ($l1) ? $l7 : 0;
} while (false);
$l22 = ($l12 & 0xFFFFFFFF);
do {
do {
do {
do {
$l27 = (((int)(($l20 > (0.0)))) ^ 1) | (((int)(($l25 > (0.0)))) ^ 1);
$t43 = $l27;
if ($t43) { break 1; }
$l7 = ($l2 + 80) & 0xFFFFFFFF;
F1401::run(($l11 + 2088) & 0xFFFFFFFF, $l0, $l3, $l4, $l7, ($l11 + 2464) & 0xFFFFFFFF, $l2, $l5, $l6, $l15);
$t44 = __loadI328U($l11 + 2088);
$t45 = ($t44 === 0);
if ($t45) { break 2; }
break 3;
} while (false);
__storeI328($l11 + 2088, 0);
break 2;
} while (false);
$t46 = __loadF64($l11 + 2408);
$t47 = __loadF64($l11 + 2416);
F1770::run(($l11 + 1928) & 0xFFFFFFFF, $l0, $l3, $l4, $l7, ($l11 + 2464) & 0xFFFFFFFF, $t46, $t47, $l2, $l5, $l6, $l15);
$l27 = 1;
break 2;
} while (false);
__storeI328($l11 + 1928, 0);
} while (false);
$l19 = 1;
$l7 = 0;
$t48 = __loadI328U($l11 + 2168);
$l15 = ((((int)(($l21 !== 0))) | ($l16 ^ 1)) | ((int)(($t48 !== 0)))) | ((int)((($l22 & 255) !== 0)));
do {
$t49 = $l1;
if ($t49) { break 1; }
$t50 = ($l27 === 0);
if ($t50) { break 1; }
$t51 = __loadI328U($l11 + 1928);
$l19 = $t51;
$t52 = $l15 | $l19;
if ($t52) { break 1; }
$t53 = __loadI64($l11 + 2456);
$t54 = ($t53 === 0);
if ($t54) { break 2; }
F70::run($l14);
break 2;
} while (false);
$l28 = $l18 << (8 & 63);
$l29 = $l17;
$l30 = __shru64($l12, 32);
$l31 = $l26 << (8 & 63);
$l32 = $l1;
$l33 = $l13 * $l20;
$l15 = (((int)(($l13 < (1.0)))) & $l15) & $l19;
$t55 = __loadF64($l2 + 400);
$l34 = $t55;
$l35 = $l13 * $l34;
$l12 = 0;
$l36 = 0;
do {
$t56 = __loadI64($l2 + 120);
$l23 = $t56;
$t57 = ($l23 === 0);
if ($t57) { break 1; }
F138::run(($l11 + 512) & 0xFFFFFFFF, 0, 0, 0, 8, $l23, 0, 2534058697);
$t58 = __loadI32($l11 + 512);
$l7 = $t58;
$t59 = __loadI64($l11 + 528);
$l36 = $t59;
} while (false);
$l17 = ($l11 + 1512) & 0xFFFFFFFF;
$l18 = ($l11 + 1752) & 0xFFFFFFFF;
$l26 = ($l11 + 1856) & 0xFFFFFFFF;
$l16 = ($l11 + 1832) & 0xFFFFFFFF;
$l29 = $l28 | $l29;
$l27 = ($l30 & 0xFFFFFFFF);
$l28 = $l31 | $l32;
$l33 = ($l15) ? $l20 : $l33;
$l34 = ($l15) ? $l34 : $l35;
$l1 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t60 = ($l23 === $l12);
if ($t60) { break 2; }
$t61 = __loadI32($l2 + 112);
$t62 = __loadF64((($t61 + $l1) & 0xFFFFFFFF));
$l20 = $l24 * $t62;
do {
$t63 = __ltu64($l12, $l36);
if ($t63) { break 1; }
F68::run(($l11 + 496) & 0xFFFFFFFF, $l7, $l12, $l36, 8, 2534058697);
$t64 = __loadI32($l11 + 496);
$l7 = $t64;
$t65 = __loadI64($l11 + 504);
$l36 = $t65;
} while (false);
__storeF64((($l7 + $l1) & 0xFFFFFFFF), $l20);
$l12 = __add64($l12, 1);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t66 = ($l15 === 0);
if ($t66) { break 1; }
$t67 = __loadI32($l10);
$l1 = $t67;
do {
$t68 = __loadI64($l10 + 8);
$l12 = $t68;
$t69 = __loadI64($l10 + 16);
$l30 = $t69;
$t70 = __ltu64($l12, $l30);
if ($t70) { break 1; }
F68::run(($l11 + 480) & 0xFFFFFFFF, $l1, $l12, $l30, 584, 2534058697);
$t71 = __loadI32($l11 + 480);
$l1 = $t71;
$t72 = __loadI64($l11 + 488);
$l30 = $t72;
__storeI64($l10, 0);
__storeI64($l10 + 16, $l30);
__storeI32($l10, $l1);
} while (false);
$l1 = ($l1 + (__mul32((($l12 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeF64($l1 + 8, $l13);
__storeI328($l1, 5);
__storeI64($l10 + 8, __add64($l12, 1));
} while (false);
do {
do {
do {
do {
do {
$t73 = (($l22 & 255) !== 1);
if ($t73) { break 1; }
do {
$t74 = __loadI328U($l11 + 2168);
$t75 = ($t74 !== 1);
if ($t75) { break 1; }
F250::run(($l11 + 2168) & 0xFFFFFFFF);
} while (false);
do {
$t76 = ($l21 !== 1);
if ($t76) { break 1; }
F249::run(($l11 + 2328) & 0xFFFFFFFF);
} while (false);
do {
$t77 = __loadI328U($l2 + 456);
$l22 = $t77;
$t78 = (($l19 & $l22) === 0);
if ($t78) { break 1; }
$t79 = __loadI64($l11 + 2440);
__storeI64($l16, $t79);
$t80 = __loadI64($l11 + 2448);
__storeI64($l16 + 8, $t80);
$t81 = __loadI64($l11 + 2456);
__storeI64($l16 + 16, $t81);
__storeI328($l11 + 1672, 0);
__storeI328($l11 + 1352, 0);
$t82 = __loadF64($l2 + 384);
$l20 = $t82;
F123::run($l16);
__storeI64($l11 + 1872, $l36);
__storeI64($l11 + 1864, $l23);
__storeI32($l11 + 1860, 0);
__storeI32($l11 + 1856, $l7);
$t83 = __loadI328U($l2 + 448);
$l1 = $t83;
$t84 = __loadI328U($l2 + 447);
$l21 = $t84;
$t85 = __loadI328U($l2 + 449);
$l16 = $t85;
F124::run($l26);
__copy($__bloodpdfEngineM, $l18, ($l11 + 2088) & 0xFFFFFFFF, 80);
do {
$t86 = __loadI328U($l11 + 1752);
$t87 = ($t86 !== 1);
if ($t87) { break 1; }
F125::run($l18);
} while (false);
$l20 = $l24 * $l20;
__copy($__bloodpdfEngineM, $l17, ($l11 + 1928) & 0xFFFFFFFF, 160);
do {
$t88 = __loadI328U($l11 + 1512);
$t89 = ($t88 !== 1);
if ($t89) { break 1; }
F126::run($l17);
} while (false);
__storeI6432($l11 + 1917, $l28);
__storeI648((($l11 + 1921) & 0xFFFFFFFF), __shru64($l28, 32));
__storeI328($l11 + 1922, $l16);
__storeI32($l11 + 1913, 0);
__storeI328($l11 + 1912, 0);
__storeI328($l11 + 1924, $l1);
__storeI328($l11 + 1923, $l21);
__storeF64($l11 + 1880, $l25);
__storeI328($l11 + 1925, 0);
__storeF64($l11 + 1904, $l33);
__storeI64($l11 + 1896, 0);
__storeF64($l11 + 1888, $l20);
__storeI328($l11 + 1344, 22);
$t90 = __loadI32($l10);
$l1 = $t90;
do {
$t91 = __loadI64($l10 + 8);
$l12 = $t91;
$t92 = __loadI64($l10 + 16);
$l29 = $t92;
$t93 = __ltu64($l12, $l29);
if ($t93) { break 1; }
F68::run(($l11 + 448) & 0xFFFFFFFF, $l1, $l12, $l29, 584, 2534058697);
$t94 = __loadI32($l11 + 448);
$l1 = $t94;
$t95 = __loadI64($l11 + 456);
$l29 = $t95;
__storeI64($l10, 0);
__storeI64($l10 + 16, $l29);
__storeI32($l10, $l1);
} while (false);
__copy($__bloodpdfEngineM, ($l1 + (__mul32((($l12 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF, ($l11 + 1344) & 0xFFFFFFFF, 584);
__storeI64($l10 + 8, __add64($l12, 1));
} while (false);
$t96 = __loadF64($l11 + 2480);
$l20 = $t96;
$t97 = ($l20 <= (1.0E-9));
if ($t97) { break 4; }
$t98 = ($l8 > 3);
if ($t98) { break 4; }
$t99 = __loadF64($l11 + 2488);
$l13 = $t99;
$t100 = ($l13 <= (1.0E-9));
if ($t100) { break 4; }
$l37 = ($l11 + 2528) & 0xFFFFFFFF;
F68::run(($l11 + 432) & 0xFFFFFFFF, 0, 0, 0, 4, 1205552715);
$t101 = __loadI64($l11 + 440);
$l38 = $t101;
$t102 = __loadI32($l11 + 432);
$l39 = $t102;
__storeI32($l39, $l27);
$l17 = ($l11 + 4872) & 0xFFFFFFFF;
$l30 = 2;
$l16 = $l27;
$l29 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l40 = 9;
$t103 = ($l29 === 9);
if ($t103) { break 4; }
F1340::run(($l11 + 4864) & 0xFFFFFFFF, $l0, $l16);
$t104 = __loadI328U($l11 + 4864);
$t105 = ($t104 === 0);
if ($t105) { break 3; }
$t106 = __loadI64($l11 + 4888);
$l31 = $t106;
$t107 = F1339::run($l0, $l3, $l17);
$l12 = $t107;
do {
$t108 = ($l31 < 1);
if ($t108) { break 1; }
F61::run($l17);
} while (false);
$t109 = (($l12 & 255) !== 1);
if ($t109) { break 3; }
$l16 = ((__shru64($l12, 32)) & 0xFFFFFFFF);
$l12 = $l30;
$l1 = $l39;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = __add64($l12, -1);
$t110 = ($l12 === 0);
if ($t110) { break 2; }
$t111 = __loadI32($l1);
$l21 = $t111;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$t112 = ($l21 === $l16);
if ($t112) { break 5; }
continue 1;
}
} while (false);
do {
$t113 = __ltu64($l29, $l38);
if ($t113) { break 1; }
F68::run(($l11 + 416) & 0xFFFFFFFF, $l39, $l29, $l38, 4, 1205552715);
$t114 = __loadI32($l11 + 416);
$l39 = $t114;
$t115 = __loadI64($l11 + 424);
$l38 = $t115;
} while (false);
__storeI32((($l39 + (((($l29 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16);
$l30 = __add64($l30, 1);
$l29 = __add64($l29, 1);
continue 1;
}
} while (false);
$t116 = __loadI328U($l2 + 456);
$l0 = $t116;
$t117 = __loadI328U($l2 + 448);
$l3 = $t117;
$t118 = __loadI328U($l2 + 447);
$l4 = $t118;
$t119 = __loadI328U($l2 + 449);
$l8 = $t119;
$t120 = __loadF64($l2 + 384);
$l20 = $t120;
__copy($__bloodpdfEngineM, ($l11 + 706) & 0xFFFFFFFF, ($l11 + 2168) & 0xFFFFFFFF, 160);
__copy($__bloodpdfEngineM, ($l11 + 536) & 0xFFFFFFFF, ($l11 + 1928) & 0xFFFFFFFF, 160);
$l20 = $l24 * $l20;
$t121 = __loadI32($l10);
$l1 = $t121;
do {
$t122 = __loadI64($l10 + 8);
$l12 = $t122;
$t123 = __loadI64($l10 + 16);
$l30 = $t123;
$t124 = __ltu64($l12, $l30);
if ($t124) { break 1; }
F68::run(($l11 + 464) & 0xFFFFFFFF, $l1, $l12, $l30, 584, 2534058697);
$t125 = __loadI32($l11 + 464);
$l1 = $t125;
$t126 = __loadI64($l11 + 472);
$l30 = $t126;
__storeI64($l10, 0);
__storeI64($l10 + 16, $l30);
__storeI32($l10, $l1);
} while (false);
$l1 = ($l1 + (__mul32((($l12 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l1, 22);
__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l11 + 699) & 0xFFFFFFFF, 167);
__copy($__bloodpdfEngineM, ($l1 + 168) & 0xFFFFFFFF, ($l11 + 536) & 0xFFFFFFFF, 160);
__copy($__bloodpdfEngineM, ($l1 + 328) & 0xFFFFFFFF, ($l11 + 2328) & 0xFFFFFFFF, 80);
__copy($__bloodpdfEngineM, ($l1 + 408) & 0xFFFFFFFF, ($l11 + 2088) & 0xFFFFFFFF, 80);
__storeI648((($l1 + 577) & 0xFFFFFFFF), __shru64($l28, 32));
__storeI6432($l1 + 573, $l28);
__storeI648((($l1 + 572) & 0xFFFFFFFF), __shru64($l29, 32));
__storeI6432($l1 + 568, $l29);
__storeI328($l1 + 581, $l0);
__storeI328($l1 + 580, $l3);
__storeI328($l1 + 579, $l4);
__storeI328($l1 + 578, $l8);
__storeF64($l1 + 560, $l33);
__storeF64($l1 + 552, $l34);
__storeF64($l1 + 544, $l20);
__storeF64($l1 + 536, $l25);
__storeI64($l1 + 528, $l36);
__storeI64($l1 + 520, $l23);
__storeI32($l1 + 516, 0);
__storeI32($l1 + 512, $l7);
$t127 = __loadI64($l11 + 2456);
__storeI64($l1 + 504, $t127);
$t128 = __loadI64($l11 + 2448);
__storeI64($l1 + 496, $t128);
$t129 = __loadI64($l11 + 2440);
__storeI64($l1 + 488, $t129);
__storeI64($l10 + 8, __add64($l12, 1));
break 4;
} while (false);
$l40 = $l29;
} while (false);
__storeI64($l11 + 4856, 0);
__storeI64($l11 + 4848, 17);
__storeI32($l11 + 4844, 0);
__storeI32($l11 + 4840, 263210);
__storeI64($l11 + 4832, 0);
$l41 = 14;
__storeI64($l11 + 4824, 14);
__storeI32($l11 + 4820, 0);
$l42 = 270232;
__storeI32($l11 + 4816, 270232);
__storeI64($l11 + 4808, 0);
__storeI64($l11 + 4800, 1);
__storeI32($l11 + 4796, 0);
__storeI32($l11 + 4792, 301448);
__storeI64($l11 + 4784, 0);
__storeI64($l11 + 4776, 1);
__storeI32($l11 + 4772, 0);
__storeI32($l11 + 4768, 301448);
__storeI64($l11 + 4760, 0);
__storeI64($l11 + 4752, 1);
__storeI32($l11 + 4748, 0);
__storeI32($l11 + 4744, 301448);
__storeI64($l11 + 4736, 0);
__storeI64($l11 + 4728, 1);
__storeI32($l11 + 4724, 0);
__storeI32($l11 + 4720, 301448);
__storeI32($l11 + 4716, 0);
__storeI32($l11 + 4696, 309776);
__storeI64($l11 + 4708, 0);
__storeI64($l11 + 4700, 0);
__storeI64($l11 + 4688, 0);
__storeI64($l11 + 4680, 13);
__storeI32($l11 + 4676, 0);
__storeI32($l11 + 4672, 264946);
$l43 = ($l39 + 4294967292) & 0xFFFFFFFF;
$l16 = ((($l11 + 4368) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = ((($l11 + 4400) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = ((($l11 + 4432) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l26 = ((($l11 + 4464) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ((($l11 + 4496) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l44 = ((($l11 + 4528) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l45 = ((($l11 + 4560) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l46 = ((($l11 + 4616) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l29 = 0;
$l32 = 0;
$l30 = $l40;
$l47 = 1;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = __sub64(0, $l30);
$l21 = ($l43 + (((($l30 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l52 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l12 = __add64($l12, 1);
$t130 = ($l12 !== 1);
if ($t130) { break 1; }
$l12 = __add64($l40, 1);
$t131 = __loadI64($l0 + 152);
$l30 = $t131;
$l16 = ($l30 & 0xFFFFFFFF);
$l1 = $l39;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l12 = __add64($l12, -1);
$t132 = ($l12 === 0);
if ($t132) { break 1; }
$t133 = __loadI32($l1);
$l21 = $t133;
$t134 = ($l21 < $l16);
if ($t134) { break 2; }
F41::run(602776357, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t135 = ($l38 === 0);
if ($t135) { break 3; }
F70::run($l39);
break 3;
} while (false);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$t136 = __loadI32($l0 + 144);
$l17 = $t136;
$t137 = __loadI32((($l17 + (__mul32($l21, 28))) & 0xFFFFFFFF) + 4);
$t138 = ($t137 === 4294967295);
if ($t138) { continue 1; }
break;
}
do {
$t139 = ($l38 === 0);
if ($t139) { break 1; }
F70::run($l39);
} while (false);
$t140 = ($l49 & $l48) & 1;
if ($t140) { break 2; }
} while (false);
do {
$t141 = __loadI64($l11 + 4688);
$t142 = ($t141 < 1);
if ($t142) { break 1; }
F61::run(($l11 + 4672) & 0xFFFFFFFF);
} while (false);
do {
$t143 = __loadI64($l11 + 4712);
$t144 = ($t143 < 1);
if ($t144) { break 1; }
F61::run(($l11 + 4696) & 0xFFFFFFFF);
} while (false);
do {
$t145 = __loadI64($l11 + 4736);
$t146 = ($t145 < 1);
if ($t146) { break 1; }
F61::run(($l11 + 4720) & 0xFFFFFFFF);
} while (false);
do {
$t147 = __loadI64($l11 + 4760);
$t148 = ($t147 < 1);
if ($t148) { break 1; }
F61::run(($l11 + 4744) & 0xFFFFFFFF);
} while (false);
do {
$t149 = __loadI64($l11 + 4784);
$t150 = ($t149 < 1);
if ($t150) { break 1; }
F61::run(($l11 + 4768) & 0xFFFFFFFF);
} while (false);
do {
$t151 = __loadI64($l11 + 4808);
$t152 = ($t151 < 1);
if ($t152) { break 1; }
F61::run(($l11 + 4792) & 0xFFFFFFFF);
} while (false);
do {
$t153 = ($l32 < 1);
if ($t153) { break 1; }
F61::run(($l11 + 4816) & 0xFFFFFFFF);
} while (false);
$t154 = ($l29 < 1);
if ($t154) { break 5; }
F61::run(($l11 + 4840) & 0xFFFFFFFF);
break 5;
} while (false);
$l1 = 0;
do {
$t155 = __loadI64($l11 + 4848);
$l18 = (int)(($l29 < -6917529027641081856));
$t156 = ((($l18) ? ((__shru64($l29, 56)) & 31) : $t155) !== 14);
if ($t156) { break 1; }
$t157 = __loadI32($l11 + 4840);
$t158 = F20::run(($l18) ? (($l11 + 4840) & 0xFFFFFFFF) : $t157, 270232, 14);
$l1 = (int)(($t158 === 0));
} while (false);
do {
$t159 = ($l29 < 1);
if ($t159) { break 1; }
F61::run(($l11 + 4840) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t160 = ($l1 === 0);
if ($t160) { break 1; }
do {
do {
$t161 = (($l51 & 1) === 0);
if ($t161) { break 1; }
$t162 = __loadF64($l2 + 416);
F1012::run(($l11 + 304) & 0xFFFFFFFF, ($l11 + 4792) & 0xFFFFFFFF, $l5, $t162);
$t163 = __loadI64($l11 + 312);
$l12 = $t163;
$t164 = __loadI64($l11 + 304);
$l29 = $t164;
do {
$t165 = __loadI64($l11 + 4808);
$t166 = ($t165 < 1);
if ($t166) { break 1; }
F61::run(($l11 + 4792) & 0xFFFFFFFF);
} while (false);
$l53 = (($l29 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l12))[1]);
break 2;
} while (false);
$l53 = 0.0;
$t167 = __loadI64($l11 + 4808);
$t168 = ($t167 < 1);
if ($t168) { break 1; }
F61::run(($l11 + 4792) & 0xFFFFFFFF);
} while (false);
$t169 = (($l50 & 1) === 0);
if ($t169) { break 2; }
$t170 = __loadF64($l2 + 416);
F1012::run(($l11 + 288) & 0xFFFFFFFF, ($l11 + 4768) & 0xFFFFFFFF, $l6, $t170);
$t171 = __loadI64($l11 + 296);
$l12 = $t171;
$t172 = __loadI64($l11 + 288);
$l29 = $t172;
do {
$t173 = __loadI64($l11 + 4784);
$t174 = ($t173 < 1);
if ($t174) { break 1; }
F61::run(($l11 + 4768) & 0xFFFFFFFF);
} while (false);
$l54 = (($l29 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l12))[1]);
break 3;
} while (false);
do {
do {
do {
$t175 = $l51 & 1;
if ($t175) { break 1; }
$l6 = 0.0;
$t176 = __loadI64($l11 + 4808);
$t177 = ($t176 >= 1);
if ($t177) { break 2; }
break 3;
} while (false);
$t178 = F1402::run(($l11 + 4792) & 0xFFFFFFFF, 0.0);
$l6 = $t178;
$t179 = __loadI64($l11 + 4808);
$t180 = ($t179 < 1);
if ($t180) { break 2; }
} while (false);
F61::run(($l11 + 4792) & 0xFFFFFFFF);
} while (false);
$t181 = __loadF64($l11 + 2464);
$l5 = $t181;
$t182 = (($l50 & 1) === 0);
if ($t182) { break 3; }
$t183 = F1402::run(($l11 + 4768) & 0xFFFFFFFF, 0.0);
$l55 = $t183;
$t184 = __loadI64($l11 + 4784);
$t185 = ($t184 >= 1);
if ($t185) { break 4; }
break 5;
} while (false);
$l54 = 0.0;
$t186 = __loadI64($l11 + 4784);
$t187 = ($t186 < 1);
if ($t187) { break 1; }
F61::run(($l11 + 4768) & 0xFFFFFFFF);
} while (false);
$t188 = __loadF64($l2 + 416);
$l55 = $t188;
F1012::run(($l11 + 272) & 0xFFFFFFFF, ($l11 + 4744) & 0xFFFFFFFF, $l5, $l55);
$t189 = __loadI64($l11 + 280);
$l12 = $t189;
$t190 = __loadI64($l11 + 272);
$l29 = $t190;
do {
$t191 = __loadI64($l11 + 4760);
$t192 = ($t191 < 1);
if ($t192) { break 1; }
F61::run(($l11 + 4744) & 0xFFFFFFFF);
} while (false);
F1012::run(($l11 + 256) & 0xFFFFFFFF, ($l11 + 4720) & 0xFFFFFFFF, $l6, $l55);
$l1 = (int)(($l29 === 0));
$l6 = \unpack('e', \pack('q', $l12))[1];
$t193 = __loadI64($l11 + 264);
$l12 = $t193;
$t194 = __loadI64($l11 + 256);
$l29 = $t194;
do {
$t195 = __loadI64($l11 + 4736);
$t196 = ($t195 < 1);
if ($t196) { break 1; }
F61::run(($l11 + 4720) & 0xFFFFFFFF);
} while (false);
$l6 = ($l1) ? (0.0) : $l6;
$l5 = (($l29 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l12))[1]);
break 4;
} while (false);
$l55 = 0.0;
$t197 = __loadI64($l11 + 4784);
$t198 = ($t197 < 1);
if ($t198) { break 2; }
} while (false);
F61::run(($l11 + 4768) & 0xFFFFFFFF);
} while (false);
$t199 = __loadF64($l11 + 2472);
$l56 = $t199;
$t200 = F1402::run(($l11 + 4744) & 0xFFFFFFFF, 0.0);
$l57 = $t200;
do {
$t201 = __loadI64($l11 + 4760);
$t202 = ($t201 < 1);
if ($t202) { break 1; }
F61::run(($l11 + 4744) & 0xFFFFFFFF);
} while (false);
$l6 = $l20 * $l6;
$l55 = $l13 * $l55;
$t203 = F1402::run(($l11 + 4720) & 0xFFFFFFFF, 0.0);
$l58 = $t203;
do {
$t204 = __loadI64($l11 + 4736);
$t205 = ($t204 < 1);
if ($t205) { break 1; }
F61::run(($l11 + 4720) & 0xFFFFFFFF);
} while (false);
$l53 = $l5 + $l6;
$l54 = $l56 + $l55;
$l6 = $l20 * $l57;
$l5 = $l13 * $l58;
} while (false);
do {
do {
$t206 = ($l6 <= (1.0E-6));
if ($t206) { break 1; }
$t207 = (((int)(($l5 <= (1.0E-6)))) === 0);
if ($t207) { break 2; }
} while (false);
do {
$t208 = __loadI64($l11 + 4688);
$t209 = ($t208 < 1);
if ($t209) { break 1; }
F61::run(($l11 + 4672) & 0xFFFFFFFF);
} while (false);
do {
$t210 = __loadI64($l11 + 4712);
$t211 = ($t210 < 1);
if ($t211) { break 1; }
F61::run(($l11 + 4696) & 0xFFFFFFFF);
} while (false);
$t212 = ($l32 < 1);
if ($t212) { break 5; }
F61::run(($l11 + 4816) & 0xFFFFFFFF);
break 5;
} while (false);
do {
do {
$t213 = __loadI64($l11 + 4712);
$l12 = $t213;
$l29 = (__shru64($l12, 56)) & 31;
$t214 = __loadI64($l11 + 4704);
$l31 = $t214;
$t215 = (((($l12 < -6917529027641081856)) ? $l29 : $l31) === 0);
if ($t215) { break 1; }
F1019::run(($l11 + 3576) & 0xFFFFFFFF, ($l11 + 4696) & 0xFFFFFFFF);
$t216 = __loadI64($l11 + 4712);
$l12 = $t216;
$l29 = (__shru64($l12, 56)) & 31;
$t217 = __loadI64($l11 + 4704);
$l31 = $t217;
break 2;
} while (false);
__storeI64($l11 + 3584, 0);
__storeI64($l11 + 3576, 4607182418800017408);
__storeI64($l11 + 3592, 0);
__storeI64($l11 + 3608, 0);
__storeI64($l11 + 3600, 4607182418800017408);
__storeI64($l11 + 3616, 0);
} while (false);
$l29 = (($l12 < -6917529027641081856)) ? $l29 : $l31;
$t218 = __loadF64($l11 + 2472);
$l56 = $t218;
$t219 = __loadF64($l11 + 2464);
$l55 = $t219;
$t220 = __loadF64($l11 + 3616);
$l59 = $t220;
$t221 = __loadF64($l11 + 3608);
$l60 = $t221;
$t222 = __loadF64($l11 + 3600);
$l58 = $t222;
$t223 = __loadF64($l11 + 3592);
$l61 = $t223;
$t224 = __loadF64($l11 + 3584);
$l62 = $t224;
$t225 = __loadF64($l11 + 3576);
$l63 = $t225;
do {
$t226 = ($l12 < 1);
if ($t226) { break 1; }
F61::run(($l11 + 4696) & 0xFFFFFFFF);
} while (false);
$l64 = $l13 + $l56;
$l57 = $l20 + $l55;
do {
$t227 = ($l29 === 0);
if ($t227) { break 1; }
$l65 = ($l63 * $l58) - ($l62 * $l61);
$t228 = ((\abs($l65)) < (1.0E-12));
if ($t228) { break 1; }
$l65 = __fdiv((1.0), $l65);
__storeF64($l11 + 4344, $l63 * $l65);
__storeF64($l11 + 4336, $l65 * (-$l61));
__storeF64($l11 + 4328, $l65 * (-$l62));
__storeF64($l11 + 4320, $l58 * $l65);
__storeF64($l11 + 4360, $l65 * (($l62 * $l60) - ($l63 * $l59)));
__storeF64($l11 + 4352, $l65 * (($l61 * $l59) - ($l58 * $l60)));
F1341::run(($l11 + 240) & 0xFFFFFFFF, ($l11 + 4320) & 0xFFFFFFFF, $l55, $l56);
F1341::run(($l11 + 224) & 0xFFFFFFFF, ($l11 + 4320) & 0xFFFFFFFF, $l57, $l56);
F1341::run(($l11 + 208) & 0xFFFFFFFF, ($l11 + 4320) & 0xFFFFFFFF, $l55, $l64);
F1341::run(($l11 + 192) & 0xFFFFFFFF, ($l11 + 4320) & 0xFFFFFFFF, $l57, $l64);
$t229 = __loadF64($l11 + 240);
$l56 = $t229;
$t230 = __loadF64($l11 + 224);
$l57 = $t230;
$t231 = F54::run($l56, $l57);
$t232 = __loadF64($l11 + 208);
$l58 = $t232;
$t233 = __loadF64($l11 + 192);
$l61 = $t233;
$t234 = F54::run($l58, $l61);
$t235 = F54::run($t231, $t234);
$l55 = $t235;
$t236 = F55::run($l56, $l57);
$t237 = F55::run($l58, $l61);
$t238 = F55::run($t236, $t237);
$l57 = $t238;
$t239 = __loadF64($l11 + 248);
$l58 = $t239;
$t240 = __loadF64($l11 + 232);
$l61 = $t240;
$t241 = F54::run($l58, $l61);
$t242 = __loadF64($l11 + 216);
$l62 = $t242;
$t243 = __loadF64($l11 + 200);
$l63 = $t243;
$t244 = F54::run($l62, $l63);
$t245 = F54::run($t241, $t244);
$l56 = $t245;
$t246 = F55::run($l58, $l61);
$t247 = F55::run($l62, $l63);
$t248 = F55::run($t246, $t247);
$l64 = $t248;
} while (false);
do {
do {
$l58 = \floor((__fdiv(($l55 - $l53), $l6)));
$l55 = \abs($l58);
$t249 = ($l55 == (INF));
if ($t249) { break 1; }
$t250 = __ltu64(9218868437227405312, (\unpack('q', \pack('e', $l55))[1]));
if ($t250) { break 1; }
$l61 = \ceil((__fdiv(($l57 - $l53), $l6)));
$l57 = \abs($l61);
$t251 = ($l57 == (INF));
if ($t251) { break 1; }
$t252 = __ltu64(9218868437227405312, (\unpack('q', \pack('e', $l57))[1]));
if ($t252) { break 1; }
$l62 = \floor((__fdiv(($l56 - $l54), $l5)));
$l56 = \abs($l62);
$t253 = ($l56 == (INF));
if ($t253) { break 1; }
$t254 = __ltu64(9218868437227405312, (\unpack('q', \pack('e', $l56))[1]));
if ($t254) { break 1; }
$l64 = \ceil((__fdiv(($l64 - $l54), $l5)));
$l63 = \abs($l64);
$t255 = __ltu64(9218868437227405312, (\unpack('q', \pack('e', $l63))[1]));
if ($t255) { break 1; }
$t256 = ($l63 == (INF));
if ($t256) { break 1; }
$t257 = ($l55 > (1000000000000000.0));
if ($t257) { break 1; }
$t258 = ($l57 > (1000000000000000.0));
if ($t258) { break 1; }
$t259 = ($l56 > (1000000000000000.0));
if ($t259) { break 1; }
$t260 = ($l63 > (1000000000000000.0));
if ($t260) { break 1; }
do {
$l55 = $l61 - $l58;
$t261 = ($l55 > (4096.0));
if ($t261) { break 1; }
$t262 = ($l55 <= (0.0));
if ($t262) { break 1; }
$l56 = $l64 - $l62;
$t263 = ($l56 <= (0.0));
if ($t263) { break 1; }
$t264 = ($l56 > (4096.0));
if ($t264) { break 1; }
$t265 = (((int)((($l56 * $l55) > (4096.0)))) === 0);
if ($t265) { break 3; }
} while (false);
do {
$t266 = __loadI64($l11 + 4688);
$t267 = ($t266 < 1);
if ($t267) { break 1; }
F61::run(($l11 + 4672) & 0xFFFFFFFF);
} while (false);
$t268 = ($l32 < 1);
if ($t268) { break 6; }
F61::run(($l11 + 4816) & 0xFFFFFFFF);
break 6;
} while (false);
do {
$t269 = __loadI64($l11 + 4688);
$t270 = ($t269 < 1);
if ($t270) { break 1; }
F61::run(($l11 + 4672) & 0xFFFFFFFF);
} while (false);
$t271 = ($l32 < 1);
if ($t271) { break 5; }
F61::run(($l11 + 4816) & 0xFFFFFFFF);
break 5;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$l12 = __sat_s64($l61);
$l38 = __sat_s64($l58);
$l52 = __sub64($l12, $l38);
$t272 = (((int)(($l12 < $l38))) !== ((int)(($l52 < 0))));
if ($t272) { break 1; }
$l31 = __sat_s64($l64);
$l29 = __sat_s64($l62);
$l40 = __sub64($l31, $l29);
$t273 = (((int)(($l31 < $l29))) !== ((int)(($l40 < 0))));
if ($t273) { break 2; }
do {
do {
$t274 = __ltu64((__add64($l52, -4097)), -4096);
if ($t274) { break 1; }
$t275 = __ltu64((__add64($l40, -4097)), -4096);
if ($t275) { break 1; }
$t276 = ((__mul64($l52, $l40)) < 4097);
if ($t276) { break 2; }
} while (false);
do {
$t277 = __loadI64($l11 + 4688);
$t278 = ($t277 < 1);
if ($t278) { break 1; }
F61::run(($l11 + 4672) & 0xFFFFFFFF);
} while (false);
$t279 = ($l32 < 1);
if ($t279) { break 12; }
F61::run(($l11 + 4816) & 0xFFFFFFFF);
break 12;
} while (false);
do {
$t280 = $l47 & 1;
if ($t280) { break 1; }
do {
$t281 = ($l32 < 1);
if ($t281) { break 1; }
F61::run(($l11 + 4816) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 3312, 0);
__storeI64($l11 + 3304, 0);
__storeF64($l11 + 3328, $l5);
__storeF64($l11 + 3320, $l6);
F1329::run(($l11 + 4256) & 0xFFFFFFFF, $l68, $l67, $l35, $l66, ($l11 + 3304) & 0xFFFFFFFF, ($l11 + 4672) & 0xFFFFFFFF);
$t282 = __loadI64($l11 + 4688);
$t283 = ($t282 >= 1);
if ($t283) { break 4; }
break 5;
} while (false);
do {
$t284 = __loadI64($l11 + 4688);
$t285 = ($t284 < 1);
if ($t285) { break 1; }
F61::run(($l11 + 4672) & 0xFFFFFFFF);
} while (false);
$l26 = 0;
$l1 = (int)(($l32 < -6917529027641081856));
$t286 = ((($l1) ? ((__shru64($l32, 56)) & 31) : $l41) === 17);
if ($t286) { break 5; }
break 6;
} while (false);
F38::run(602776357, 620);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(602776357, 624);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F61::run(($l11 + 4672) & 0xFFFFFFFF);
} while (false);
__storeF64($l11 + 4312, $l66);
__storeF64($l11 + 4304, $l35);
break 3;
} while (false);
$t287 = F20::run(($l1) ? (($l11 + 4816) & 0xFFFFFFFF) : $l42, 263210, 17);
$l26 = (int)(($t287 === 0));
} while (false);
do {
$t288 = ($l32 < 1);
if ($t288) { break 1; }
F61::run(($l11 + 4816) & 0xFFFFFFFF);
} while (false);
$l1 = ($l11 + 4288) & 0xFFFFFFFF;
$l18 = ($l11 + 4264) & 0xFFFFFFFF;
do {
$t289 = ($l26 === 0);
if ($t289) { break 1; }
__storeI64($l18, 0);
__storeI64($l18 + 8, 0);
__storeI64($l1, 0);
__storeI64($l1 + 8, 0);
__storeF64($l11 + 4256, $l20);
__storeF64($l11 + 4280, $l13);
__storeI64($l11 + 4312, 4607182418800017408);
__storeI64($l11 + 4304, 4607182418800017408);
$l66 = 1.0;
$l35 = 1.0;
break 2;
} while (false);
__storeI64($l18, 0);
__storeI64($l18 + 8, 0);
__storeI64($l1, 0);
__storeI64($l1 + 8, 0);
__storeI64($l11 + 4256, 4607182418800017408);
__storeI64($l11 + 4280, 4607182418800017408);
__storeF64($l11 + 4312, $l5);
__storeF64($l11 + 4304, $l6);
$l66 = $l5;
$l35 = $l6;
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 4208) & 0xFFFFFFFF, ($l11 + 4256) & 0xFFFFFFFF, 48);
$l52 = 0;
__storeI64($l11 + 3296, 0);
__storeI64($l11 + 3288, 8);
__storeI32($l11 + 3284, 0);
__storeI32($l11 + 3280, 263305);
F1005::run(($l11 + 3128) & 0xFFFFFFFF, $l0, $l27, ($l11 + 3280) & 0xFFFFFFFF);
do {
do {
$t290 = __loadI328U($l11 + 3128);
$t291 = ($t290 === 1);
if ($t291) { break 1; }
$l32 = 6;
$l1 = 267571;
$l18 = 0;
break 2;
} while (false);
$t292 = __loadI64($l11 + 3152);
$l52 = $t292;
$t293 = __loadI64($l11 + 3144);
$l32 = $t293;
$t294 = __loadI32($l11 + 3140);
$l18 = $t294;
$t295 = __loadI32($l11 + 3136);
$l1 = $t295;
} while (false);
__storeI64($l11 + 3264, $l32);
__storeI32($l11 + 3260, $l18);
__storeI32($l11 + 3256, $l1);
__storeI64($l11 + 3272, $l52);
F1006::run(($l11 + 168) & 0xFFFFFFFF, ($l11 + 3256) & 0xFFFFFFFF);
__storeI32($l11 + 3108, 0);
$t296 = __loadI64($l11 + 184);
$l32 = $t296;
__storeI64($l11 + 3120, $l32);
$t297 = __loadI64($l11 + 176);
$l41 = $t297;
__storeI64($l11 + 3112, $l41);
$t298 = __loadI32($l11 + 168);
$l1 = $t298;
__storeI32($l11 + 3104, $l1);
do {
$t299 = ($l52 < 1);
if ($t299) { break 1; }
F61::run(($l11 + 3256) & 0xFFFFFFFF);
} while (false);
$l26 = 1;
do {
$l18 = (int)(($l32 < -6917529027641081856));
$t300 = ((($l18) ? ((__shru64($l32, 56)) & 31) : $l41) !== 7);
if ($t300) { break 1; }
$t301 = F20::run(($l18) ? (($l11 + 3104) & 0xFFFFFFFF) : $l1, 270958, 7);
$l26 = (int)(($t301 !== 0));
} while (false);
do {
$t302 = ($l32 < 1);
if ($t302) { break 1; }
F61::run(($l11 + 3104) & 0xFFFFFFFF);
} while (false);
do {
do {
$t303 = ($l34 < (0.999));
if ($t303) { break 1; }
$t304 = __loadI64($l10 + 8);
$l32 = $t304;
break 2;
} while (false);
$t305 = __loadI32($l10);
$l1 = $t305;
do {
$t306 = __loadI64($l10 + 8);
$l32 = $t306;
$t307 = __loadI64($l10 + 16);
$l52 = $t307;
$t308 = __ltu64($l32, $l52);
if ($t308) { break 1; }
F68::run(($l11 + 152) & 0xFFFFFFFF, $l1, $l32, $l52, 584, 1205552715);
$t309 = __loadI32($l11 + 152);
$l1 = $t309;
$t310 = __loadI64($l11 + 160);
$l52 = $t310;
__storeI64($l10, 0);
__storeI64($l10 + 16, $l52);
__storeI32($l10, $l1);
} while (false);
$l1 = ($l1 + (__mul32((($l32 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeF64($l1 + 8, $l34);
__storeI328($l1, 5);
$l32 = __add64($l32, 1);
} while (false);
$t311 = __loadI32($l10);
$l1 = $t311;
do {
$t312 = __loadI64($l10 + 16);
$l52 = $t312;
$t313 = __ltu64($l32, $l52);
if ($t313) { break 1; }
F68::run(($l11 + 136) & 0xFFFFFFFF, $l1, $l32, $l52, 584, 1205552715);
$t314 = __loadI32($l11 + 136);
$l1 = $t314;
$t315 = __loadI64($l11 + 144);
$l52 = $t315;
__storeI64($l10, 0);
__storeI64($l10 + 16, $l52);
__storeI32($l10, $l1);
} while (false);
__storeI328((($l1 + (__mul32((($l32 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 2);
$t316 = __loadI64($l11 + 2440);
__storeI64($l37, $t316);
$t317 = __loadI64($l11 + 2448);
__storeI64($l37 + 8, $t317);
$t318 = __loadI64($l11 + 2456);
__storeI64($l37 + 16, $t318);
__storeI64($l10 + 8, __add64($l32, 1));
F123::run($l37);
__storeI328($l11 + 2520, 13);
$t319 = __loadI328U($l2 + 449);
__storeI328($l11 + 2552, $t319);
$t320 = __loadI32($l10);
$l1 = $t320;
do {
$t321 = __loadI64($l10 + 8);
$l32 = $t321;
$t322 = __loadI64($l10 + 16);
$l52 = $t322;
$t323 = __ltu64($l32, $l52);
if ($t323) { break 1; }
F68::run(($l11 + 120) & 0xFFFFFFFF, $l1, $l32, $l52, 584, 1205552715);
$t324 = __loadI32($l11 + 120);
$l1 = $t324;
$t325 = __loadI64($l11 + 128);
$l52 = $t325;
__storeI64($l10, 0);
__storeI64($l10 + 16, $l52);
__storeI32($l10, $l1);
} while (false);
__copy($__bloodpdfEngineM, ($l1 + (__mul32((($l32 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF, ($l11 + 2520) & 0xFFFFFFFF, 584);
__storeI64($l10 + 8, __add64($l32, 1));
F1020::run(($l11 + 4160) & 0xFFFFFFFF, $l2, ($l11 + 3576) & 0xFFFFFFFF);
$l69 = (($l29 > $l31)) ? $l29 : $l31;
$l32 = (($l38 > $l12)) ? $l38 : $l12;
$l18 = ($l8 + 1) & 0xFFFFFFFF;
$l40 = $l21;
$l27 = ($l11 + 3216) & 0xFFFFFFFF;
$l41 = 0;
$l14 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t326 = ($l29 === $l69);
if ($t326) { break 2; }
$t327 = __loadI32($l3 + 896);
$t328 = ($t327 > 65535);
if ($t328) { break 2; }
$l20 = $l54 + ($l5 * ((float)$l29));
$l12 = $l38;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t329 = ($l12 === $l32);
if ($t329) { break 2; }
$t330 = __loadI32($l3 + 896);
$t331 = ($t330 > 65535);
if ($t331) { break 2; }
__storeI64($l27 + 8, 0);
__storeI64($l27, 0);
__storeF64($l11 + 3248, $l20);
__storeI64($l11 + 3232, 4607182418800017408);
__storeI64($l11 + 3208, 4607182418800017408);
__storeF64($l11 + 3240, $l53 + ($l6 * ((float)$l12)));
F1020::run(($l11 + 4112) & 0xFFFFFFFF, ($l11 + 4160) & 0xFFFFFFFF, ($l11 + 3208) & 0xFFFFFFFF);
do {
$t332 = ($l26 === 0);
if ($t332) { break 1; }
F1399::run(($l11 + 2496) & 0xFFFFFFFF, 0.0, 0.0, $l6, $l5, 0.0, 0.0);
do {
$t333 = ($l41 === 0);
if ($t333) { break 1; }
F70::run($l14);
} while (false);
$t334 = __loadI64($l11 + 2512);
$l41 = $t334;
$t335 = __loadI32($l11 + 2496);
$l14 = $t335;
$t336 = __loadI64($l11 + 2504);
$l31 = $t336;
F1400::run(($l11 + 4088) & 0xFFFFFFFF, (($l31 === 0)) ? 437376 : $l14, $l31, ($l11 + 4112) & 0xFFFFFFFF);
$t337 = __loadI32($l10);
$l1 = $t337;
do {
$t338 = __loadI64($l10 + 8);
$l31 = $t338;
$t339 = __loadI64($l10 + 16);
$l52 = $t339;
$t340 = __ltu64($l31, $l52);
if ($t340) { break 1; }
F68::run(($l11 + 104) & 0xFFFFFFFF, $l1, $l31, $l52, 584, 1205552715);
$t341 = __loadI32($l11 + 104);
$l1 = $t341;
$t342 = __loadI64($l11 + 112);
$l52 = $t342;
__storeI64($l10, 0);
__storeI64($l10 + 16, $l52);
__storeI32($l10, $l1);
} while (false);
__storeI328((($l1 + (__mul32((($l31 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 2);
$l52 = __add64($l31, 1);
__storeI64($l10 + 8, $l52);
$t343 = __loadI32($l10);
$l1 = $t343;
do {
$t344 = __loadI64($l10 + 16);
$l70 = $t344;
$t345 = __ltu64($l52, $l70);
if ($t345) { break 1; }
F68::run(($l11 + 88) & 0xFFFFFFFF, $l1, $l52, $l70, 584, 1205552715);
$t346 = __loadI32($l11 + 88);
$l1 = $t346;
$t347 = __loadI64($l11 + 96);
$l70 = $t347;
__storeI64($l10, 0);
__storeI64($l10 + 16, $l70);
__storeI32($l10, $l1);
} while (false);
$l1 = ($l1 + (__mul32((($l52 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$t348 = __loadI64($l11 + 4088);
__storeI64($l1 + 8, $t348);
__storeI328($l1, 13);
$t349 = __loadI64($l11 + 4096);
__storeI64($l1 + 16, $t349);
$t350 = __loadI64($l11 + 4104);
__storeI64($l1 + 24, $t350);
__storeI328($l1 + 32, 0);
__storeI64($l10 + 8, __add64($l31, 2));
} while (false);
F1020::run(($l11 + 3160) & 0xFFFFFFFF, ($l11 + 4112) & 0xFFFFFFFF, ($l11 + 4208) & 0xFFFFFFFF);
$t351 = __loadI32($l2 + 442);
F1332::run(($l11 + 3624) & 0xFFFFFFFF, ($l11 + 3160) & 0xFFFFFFFF, $t351);
$t352 = !__ltu64($l40, $l30);
if ($t352) { break 5; }
$l8 = 4;
$l1 = $l21;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t353 = __loadI32((((($l17 + (__mul32($l1, 28))) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF));
$l1 = $t353;
$t354 = ($l1 === 4294967295);
if ($t354) { break 2; }
F1335::run($l0, $l1, ($l11 + 3624) & 0xFFFFFFFF, $l35, $l66, $l3, $l4, $l18, $l9, $l10);
$l8 = 8;
$t355 = ($l1 < $l16);
if ($t355) { continue 1; }
break;
}
F41::run(602776357, 830);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1333::run(($l11 + 3624) & 0xFFFFFFFF);
do {
$t356 = ($l26 === 0);
if ($t356) { break 1; }
$t357 = __loadI32($l10);
$l1 = $t357;
do {
$t358 = __loadI64($l10 + 8);
$l31 = $t358;
$t359 = __loadI64($l10 + 16);
$l52 = $t359;
$t360 = __ltu64($l31, $l52);
if ($t360) { break 1; }
F68::run(($l11 + 72) & 0xFFFFFFFF, $l1, $l31, $l52, 584, 1205552715);
$t361 = __loadI32($l11 + 72);
$l1 = $t361;
$t362 = __loadI64($l11 + 80);
$l52 = $t362;
__storeI64($l10, 0);
__storeI64($l10 + 16, $l52);
__storeI32($l10, $l1);
} while (false);
__storeI328((($l1 + (__mul32((($l31 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 3);
__storeI64($l10 + 8, __add64($l31, 1));
} while (false);
$l12 = __add64($l12, 1);
continue 1;
}
} while (false);
$l29 = __add64($l29, 1);
continue 1;
}
} while (false);
$t363 = __loadI32($l10);
$l1 = $t363;
do {
$t364 = __loadI64($l10 + 8);
$l12 = $t364;
$t365 = __loadI64($l10 + 16);
$l29 = $t365;
$t366 = __ltu64($l12, $l29);
if ($t366) { break 1; }
F68::run(($l11 + 56) & 0xFFFFFFFF, $l1, $l12, $l29, 584, 1205552715);
$t367 = __loadI32($l11 + 56);
$l1 = $t367;
$t368 = __loadI64($l11 + 64);
$l29 = $t368;
__storeI64($l10, 0);
__storeI64($l10 + 16, $l29);
__storeI32($l10, $l1);
} while (false);
__storeI328((($l1 + (__mul32((($l12 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 3);
$l29 = __add64($l12, 1);
__storeI64($l10 + 8, $l29);
do {
$t369 = (((int)(($l34 < (0.999)))) === 0);
if ($t369) { break 1; }
$t370 = __loadI32($l10);
$l1 = $t370;
do {
$t371 = __loadI64($l10 + 16);
$l30 = $t371;
$t372 = __ltu64($l29, $l30);
if ($t372) { break 1; }
F68::run(($l11 + 40) & 0xFFFFFFFF, $l1, $l29, $l30, 584, 1205552715);
$t373 = __loadI32($l11 + 40);
$l1 = $t373;
$t374 = __loadI64($l11 + 48);
$l30 = $t374;
__storeI64($l10, 0);
__storeI64($l10 + 16, $l30);
__storeI32($l10, $l1);
} while (false);
__storeI328((($l1 + (__mul32((($l29 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 6);
__storeI64($l10 + 8, __add64($l12, 2));
} while (false);
$t375 = ($l41 === 0);
if ($t375) { break 5; }
F70::run($l14);
break 5;
} while (false);
F41::run(602776357, 802);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t376 = __loadI32($l21);
$l1 = $t376;
__storeI64($l11 + 3568, 0);
__storeI64($l11 + 3560, 12);
__storeI32($l11 + 3556, 0);
__storeI32($l11 + 3552, 265351);
F1005::run(($l11 + 4616) & 0xFFFFFFFF, $l0, $l1, ($l11 + 3552) & 0xFFFFFFFF);
do {
$t377 = __loadI328U($l11 + 4616);
$t378 = ($t377 === 0);
if ($t378) { break 1; }
$t379 = __loadI64($l46 + 16);
__storeI64($l11 + 4664, $t379);
$t380 = __loadI64($l46 + 8);
__storeI64($l11 + 4656, $t380);
$t381 = __loadI64($l46);
__storeI64($l11 + 4648, $t381);
F59::run(($l11 + 392) & 0xFFFFFFFF, ($l11 + 4648) & 0xFFFFFFFF);
$t382 = __loadI64($l11 + 408);
$l30 = $t382;
$t383 = __loadI64($l11 + 400);
$l29 = $t383;
$t384 = __loadI32($l11 + 396);
$l71 = $t384;
$t385 = __loadI32($l11 + 392);
$l72 = $t385;
do {
$t386 = __loadI64($l11 + 4664);
$t387 = ($t386 < 1);
if ($t387) { break 1; }
F61::run(($l11 + 4648) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 3536, $l29);
__storeI32($l11 + 3532, $l71);
__storeI32($l11 + 3528, $l72);
__storeI64($l11 + 3544, $l30);
F1006::run(($l11 + 368) & 0xFFFFFFFF, ($l11 + 3528) & 0xFFFFFFFF);
$t388 = __loadI64($l11 + 384);
$l29 = $t388;
$t389 = __loadI64($l11 + 376);
$l31 = $t389;
$t390 = __loadI32($l11 + 368);
$l71 = $t390;
do {
$t391 = ($l30 < 1);
if ($t391) { break 1; }
F61::run(($l11 + 3528) & 0xFFFFFFFF);
} while (false);
do {
$t392 = ($l52 < 1);
if ($t392) { break 1; }
F61::run(($l11 + 4840) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 4856, $l29);
__storeI64($l11 + 4848, $l31);
__storeI32($l11 + 4844, 0);
__storeI32($l11 + 4840, $l71);
$l52 = $l29;
} while (false);
__storeI64($l11 + 3520, 0);
__storeI64($l11 + 3512, 19);
__storeI32($l11 + 3508, 0);
__storeI32($l11 + 3504, 265288);
F1005::run(($l11 + 4560) & 0xFFFFFFFF, $l0, $l1, ($l11 + 3504) & 0xFFFFFFFF);
do {
$t393 = __loadI328U($l11 + 4560);
$t394 = ($t393 === 0);
if ($t394) { break 1; }
$t395 = __loadI64($l45 + 16);
__storeI64($l11 + 4608, $t395);
$t396 = __loadI64($l45 + 8);
__storeI64($l11 + 4600, $t396);
$t397 = __loadI64($l45);
__storeI64($l11 + 4592, $t397);
F59::run(($l11 + 344) & 0xFFFFFFFF, ($l11 + 4592) & 0xFFFFFFFF);
$t398 = __loadI64($l11 + 360);
$l30 = $t398;
$t399 = __loadI64($l11 + 352);
$l31 = $t399;
$t400 = __loadI32($l11 + 348);
$l42 = $t400;
$t401 = __loadI32($l11 + 344);
$l71 = $t401;
do {
$t402 = __loadI64($l11 + 4608);
$t403 = ($t402 < 1);
if ($t403) { break 1; }
F61::run(($l11 + 4592) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 3488, $l31);
__storeI32($l11 + 3484, $l42);
__storeI32($l11 + 3480, $l71);
__storeI64($l11 + 3496, $l30);
F1006::run(($l11 + 320) & 0xFFFFFFFF, ($l11 + 3480) & 0xFFFFFFFF);
$t404 = __loadI64($l11 + 336);
$l31 = $t404;
$t405 = __loadI64($l11 + 328);
$l41 = $t405;
$t406 = __loadI32($l11 + 320);
$l42 = $t406;
do {
$t407 = ($l30 < 1);
if ($t407) { break 1; }
F61::run(($l11 + 3480) & 0xFFFFFFFF);
} while (false);
do {
$t408 = ($l32 < 1);
if ($t408) { break 1; }
F61::run(($l11 + 4816) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 4832, $l31);
__storeI64($l11 + 4824, $l41);
__storeI32($l11 + 4820, 0);
__storeI32($l11 + 4816, $l42);
$l32 = $l31;
} while (false);
__storeI64($l11 + 3472, 0);
__storeI64($l11 + 3464, 1);
__storeI32($l11 + 3460, 0);
__storeI32($l11 + 3456, 263293);
F1005::run(($l11 + 4528) & 0xFFFFFFFF, $l0, $l1, ($l11 + 3456) & 0xFFFFFFFF);
do {
$t409 = __loadI328U($l11 + 4528);
$t410 = ($t409 === 0);
if ($t410) { break 1; }
do {
$t411 = __loadI64($l11 + 4808);
$t412 = ($t411 < 1);
if ($t412) { break 1; }
F61::run(($l11 + 4792) & 0xFFFFFFFF);
} while (false);
$t413 = __loadI64($l44 + 16);
__storeI64($l11 + 4808, $t413);
$t414 = __loadI64($l44 + 8);
__storeI64($l11 + 4800, $t414);
$t415 = __loadI64($l44);
__storeI64($l11 + 4792, $t415);
$l51 = 1;
} while (false);
__storeI64($l11 + 3448, 0);
__storeI64($l11 + 3440, 1);
__storeI32($l11 + 3436, 0);
__storeI32($l11 + 3432, 263119);
F1005::run(($l11 + 4496) & 0xFFFFFFFF, $l0, $l1, ($l11 + 3432) & 0xFFFFFFFF);
do {
$t416 = __loadI328U($l11 + 4496);
$t417 = ($t416 === 0);
if ($t417) { break 1; }
do {
$t418 = __loadI64($l11 + 4784);
$t419 = ($t418 < 1);
if ($t419) { break 1; }
F61::run(($l11 + 4768) & 0xFFFFFFFF);
} while (false);
$t420 = __loadI64($l14 + 16);
__storeI64($l11 + 4784, $t420);
$t421 = __loadI64($l14 + 8);
__storeI64($l11 + 4776, $t421);
$t422 = __loadI64($l14);
__storeI64($l11 + 4768, $t422);
$l50 = 1;
} while (false);
__storeI64($l11 + 3424, 0);
__storeI64($l11 + 3416, 5);
__storeI32($l11 + 3412, 0);
__storeI32($l11 + 3408, 269094);
F1005::run(($l11 + 4464) & 0xFFFFFFFF, $l0, $l1, ($l11 + 3408) & 0xFFFFFFFF);
do {
$t423 = __loadI328U($l11 + 4464);
$t424 = ($t423 === 0);
if ($t424) { break 1; }
do {
$t425 = __loadI64($l11 + 4760);
$t426 = ($t425 < 1);
if ($t426) { break 1; }
F61::run(($l11 + 4744) & 0xFFFFFFFF);
} while (false);
$t427 = __loadI64($l26 + 16);
__storeI64($l11 + 4760, $t427);
$t428 = __loadI64($l26 + 8);
__storeI64($l11 + 4752, $t428);
$t429 = __loadI64($l26);
__storeI64($l11 + 4744, $t429);
$l49 = 1;
} while (false);
__storeI64($l11 + 3400, 0);
__storeI64($l11 + 3392, 6);
__storeI32($l11 + 3388, 0);
__storeI32($l11 + 3384, 264658);
F1005::run(($l11 + 4432) & 0xFFFFFFFF, $l0, $l1, ($l11 + 3384) & 0xFFFFFFFF);
do {
$t430 = __loadI328U($l11 + 4432);
$t431 = ($t430 === 0);
if ($t431) { break 1; }
do {
$t432 = __loadI64($l11 + 4736);
$t433 = ($t432 < 1);
if ($t433) { break 1; }
F61::run(($l11 + 4720) & 0xFFFFFFFF);
} while (false);
$t434 = __loadI64($l18 + 16);
__storeI64($l11 + 4736, $t434);
$t435 = __loadI64($l18 + 8);
__storeI64($l11 + 4728, $t435);
$t436 = __loadI64($l18);
__storeI64($l11 + 4720, $t436);
$l48 = 1;
} while (false);
__storeI64($l11 + 3376, 0);
__storeI64($l11 + 3368, 16);
__storeI32($l11 + 3364, 0);
__storeI32($l11 + 3360, 267753);
F1005::run(($l11 + 4400) & 0xFFFFFFFF, $l0, $l1, ($l11 + 3360) & 0xFFFFFFFF);
do {
$t437 = __loadI328U($l11 + 4400);
$t438 = ($t437 === 0);
if ($t438) { break 1; }
do {
$t439 = __loadI64($l11 + 4712);
$t440 = ($t439 < 1);
if ($t440) { break 1; }
F61::run(($l11 + 4696) & 0xFFFFFFFF);
} while (false);
$t441 = __loadI64($l17 + 16);
__storeI64($l11 + 4712, $t441);
$t442 = __loadI64($l17 + 8);
__storeI64($l11 + 4704, $t442);
$t443 = __loadI64($l17);
__storeI64($l11 + 4696, $t443);
} while (false);
__storeI64($l11 + 3352, 0);
__storeI64($l11 + 3344, 19);
__storeI32($l11 + 3340, 0);
__storeI32($l11 + 3336, 267066);
F1005::run(($l11 + 4368) & 0xFFFFFFFF, $l0, $l1, ($l11 + 3336) & 0xFFFFFFFF);
do {
$t444 = __loadI328U($l11 + 4368);
$t445 = ($t444 === 0);
if ($t445) { break 1; }
do {
$t446 = __loadI64($l11 + 4688);
$t447 = ($t446 < 1);
if ($t447) { break 1; }
F61::run(($l11 + 4672) & 0xFFFFFFFF);
} while (false);
$t448 = __loadI64($l16 + 16);
__storeI64($l11 + 4688, $t448);
$t449 = __loadI64($l16 + 8);
__storeI64($l11 + 4680, $t449);
$t450 = __loadI64($l16);
__storeI64($l11 + 4672, $t450);
} while (false);
$l21 = ($l21 + 4294967292) & 0xFFFFFFFF;
F1328::run(($l11 + 3624) & 0xFFFFFFFF, $l0, $l1);
$t451 = __loadI328U($l11 + 3624);
$t452 = ($t451 !== 1);
if ($t452) { continue 1; }
break;
}
$t453 = __loadF64($l11 + 3656);
$l66 = $t453;
$t454 = __loadF64($l11 + 3648);
$l35 = $t454;
$t455 = __loadF64($l11 + 3640);
$l67 = $t455;
$t456 = __loadF64($l11 + 3632);
$l68 = $t456;
$l30 = __sub64(0, $l12);
$l47 = 0;
continue 1;
}
} while (false);
do {
do {
$t457 = $l22 & 1;
if ($t457) { break 1; }
$t458 = ($l19 === 0);
if ($t458) { break 2; }
$t459 = __loadI328U($l2 + 448);
$l0 = $t459;
$t460 = __loadI328U($l2 + 447);
$l3 = $t460;
$t461 = __loadI328U($l2 + 449);
$l4 = $t461;
$t462 = __loadF64($l2 + 384);
$l20 = $t462;
__copy($__bloodpdfEngineM, ($l11 + 945) & 0xFFFFFFFF, ($l11 + 2088) & 0xFFFFFFFF, 80);
__copy($__bloodpdfEngineM, ((($l11 + 1025) & 0xFFFFFFFF) + 159) & 0xFFFFFFFF, ($l11 + 1928) & 0xFFFFFFFF, 160);
$l20 = $l24 * $l20;
$t463 = __loadI32($l10);
$l1 = $t463;
do {
$t464 = __loadI64($l10 + 8);
$l12 = $t464;
$t465 = __loadI64($l10 + 16);
$l29 = $t465;
$t466 = __ltu64($l12, $l29);
if ($t466) { break 1; }
F68::run(($l11 + 24) & 0xFFFFFFFF, $l1, $l12, $l29, 584, 2534058697);
$t467 = __loadI32($l11 + 24);
$l1 = $t467;
$t468 = __loadI64($l11 + 32);
$l29 = $t468;
__storeI64($l10, 0);
__storeI64($l10 + 16, $l29);
__storeI32($l10, $l1);
} while (false);
$l1 = ($l1 + (__mul32((($l12 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l1 + 8, 0);
__storeI328($l1, 22);
__copy($__bloodpdfEngineM, ($l1 + 9) & 0xFFFFFFFF, ($l11 + 1025) & 0xFFFFFFFF, 319);
__storeI328($l1 + 328, 0);
__copy($__bloodpdfEngineM, ($l1 + 329) & 0xFFFFFFFF, ($l11 + 866) & 0xFFFFFFFF, 159);
__storeI648((($l1 + 577) & 0xFFFFFFFF), __shru64($l28, 32));
__storeI6432($l1 + 573, $l28);
__storeI328($l1 + 581, 0);
__storeI328($l1 + 580, $l0);
__storeI328($l1 + 579, $l3);
__storeI328($l1 + 578, $l4);
__storeI32($l1 + 569, 0);
__storeI328($l1 + 568, 0);
__storeF64($l1 + 560, $l33);
__storeI64($l1 + 552, 0);
__storeF64($l1 + 544, $l20);
__storeF64($l1 + 536, $l25);
__storeI64($l1 + 528, $l36);
__storeI64($l1 + 520, $l23);
__storeI32($l1 + 516, 0);
__storeI32($l1 + 512, $l7);
$t469 = __loadI64($l11 + 2456);
__storeI64($l1 + 504, $t469);
$t470 = __loadI64($l11 + 2448);
__storeI64($l1 + 496, $t470);
$t471 = __loadI64($l11 + 2440);
__storeI64($l1 + 488, $t471);
__storeI64($l10 + 8, __add64($l12, 1));
break 3;
} while (false);
do {
$t472 = ($l36 === 0);
if ($t472) { break 1; }
F70::run($l7);
} while (false);
do {
$t473 = __loadI328U($l11 + 1928);
$t474 = ($t473 !== 1);
if ($t474) { break 1; }
F250::run(($l11 + 1928) & 0xFFFFFFFF);
} while (false);
do {
$t475 = __loadI328U($l11 + 2088);
$t476 = ($t475 !== 1);
if ($t476) { break 1; }
F249::run(($l11 + 2088) & 0xFFFFFFFF);
} while (false);
$t477 = __loadI64($l11 + 2456);
$t478 = ($t477 === 0);
if ($t478) { break 2; }
$t479 = __loadI6432U($l11 + 2440);
F70::run($t479);
break 2;
} while (false);
do {
$t480 = ($l36 === 0);
if ($t480) { break 1; }
F70::run($l7);
} while (false);
do {
$t481 = __loadI328U($l11 + 1928);
$t482 = ($t481 !== 1);
if ($t482) { break 1; }
F250::run(($l11 + 1928) & 0xFFFFFFFF);
} while (false);
do {
$t483 = __loadI328U($l11 + 2088);
$t484 = ($t483 !== 1);
if ($t484) { break 1; }
F249::run(($l11 + 2088) & 0xFFFFFFFF);
} while (false);
$t485 = __loadI64($l11 + 2456);
$t486 = ($t485 === 0);
if ($t486) { break 2; }
$t487 = __loadI6432U($l11 + 2440);
F70::run($t487);
break 2;
} while (false);
$t488 = ($l15 === 0);
if ($t488) { break 1; }
$t489 = __loadI32($l10);
$l1 = $t489;
do {
$t490 = __loadI64($l10 + 8);
$l12 = $t490;
$t491 = __loadI64($l10 + 16);
$l23 = $t491;
$t492 = __ltu64($l12, $l23);
if ($t492) { break 1; }
F68::run(($l11 + 8) & 0xFFFFFFFF, $l1, $l12, $l23, 584, 2534058697);
$t493 = __loadI32($l11 + 8);
$l1 = $t493;
$t494 = __loadI64($l11 + 16);
$l23 = $t494;
__storeI64($l10, 0);
__storeI64($l10 + 16, $l23);
__storeI32($l10, $l1);
} while (false);
__storeI328((($l1 + (__mul32((($l12 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 6);
__storeI64($l10 + 8, __add64($l12, 1));
} while (false);
$__bloodpdfEngineG0 = ($l11 + 4896) & 0xFFFFFFFF;
}
}
