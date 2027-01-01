<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1148 {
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
$l6 = ($__bloodpdfEngineG0 - 3936) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 548, 0);
__storeI32($l6 + 544, 1097374);
__storeI64($l6 + 556, 0);
__storeI32($l6 + 564, 0);
$l7 = ($l1 + 2304) & 0xFFFFFFFF;
$l8 = ($l1 + 2432) & 0xFFFFFFFF;
$l9 = ($l1 + 2560) & 0xFFFFFFFF;
$l10 = ($l1 + 1472) & 0xFFFFFFFF;
$l11 = (($l6 + 3888) & 0xFFFFFFFF) | 4;
$l12 = ($l6 + 480) & 0xFFFFFFFF;
$l13 = (($l6 + 3792) & 0xFFFFFFFF) | 4;
$l14 = (($l6 + 592) & 0xFFFFFFFF) | 4;
$l15 = (($l6 + 640) & 0xFFFFFFFF) | 4;
$l16 = (($l6 + 616) & 0xFFFFFFFF) | 4;
$l17 = ($l6 + 3864) & 0xFFFFFFFF;
$l18 = ($l6 + 456) & 0xFFFFFFFF;
$l19 = ($l6 + 432) & 0xFFFFFFFF;
$l20 = ($l6 + 408) & 0xFFFFFFFF;
$l21 = 0;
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
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l21 === $l4);
if ($t0) { break 1; }
$l22 = ($l21 & 0xFFFFFFFF);
do {
$t1 = __loadI328U($l1 + 3669);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
F1988::run(($l6 + 352) & 0xFFFFFFFF, ($l3 + (__mul32($l22, 112))) & 0xFFFFFFFF);
$t3 = __loadI64($l6 + 368);
$l23 = $t3;
__storeI64($l6 + 528, $l23);
$t4 = __loadI64($l6 + 360);
$l24 = $t4;
__storeI64($l6 + 520, $l24);
$t5 = __loadI64($l6 + 352);
__storeI64($l6 + 512, $t5);
$l24 = (($l23 < -6917529027641081856)) ? ((__shru64($l23, 56)) & 31) : $l24;
do {
$t6 = ($l23 < 1);
if ($t6) { break 1; }
F64::run(($l6 + 512) & 0xFFFFFFFF);
} while (false);
$t7 = ($l24 === 0);
if ($t7) { break 1; }
__storeI328($l1 + 3670, 1);
} while (false);
$l21 = __add64($l21, 1);
do {
$l22 = ($l3 + (__mul32($l22, 112))) & 0xFFFFFFFF;
$t8 = __loadI328U($l22);
$t9 = (((($t8 + 4294967284) & 0xFFFFFFFF) & 255) > 2);
if ($t9) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 664) & 0xFFFFFFFF, $l22, 112);
F820::run(($l6 + 664) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l6 + 400) & 0xFFFFFFFF, ($l6 + 664) & 0xFFFFFFFF, 112);
__storeI328($l1 + 3664, 1);
do {
do {
do {
$t10 = __loadI328U($l6 + 400);
$t11 = ($t10 + 4294967284) & 0xFFFFFFFF;
if ($t11 === 0) { break 1; } elseif ($t11 === 1) { break 2; } elseif ($t11 === 2) { break 3; } else { break 10; }
} while (false);
$t12 = __loadI328U($l6 + 480);
$l22 = $t12;
F1989::run(($l6 + 56) & 0xFFFFFFFF, $l10, $l5, $l20, $l19);
$t13 = __loadI64($l6 + 72);
$l24 = $t13;
__storeI64($l6 + 680, $l24);
$t14 = __loadI64($l6 + 64);
$l23 = $t14;
__storeI64($l6 + 672, $l23);
$t15 = __loadI64($l6 + 56);
__storeI64($l6 + 664, $t15);
$t16 = (((($l24 < -6917529027641081856)) ? ((__shru64($l24, 56)) & 31) : $l23) === 0);
if ($t16) { break 17; }
do {
$t17 = F302::run($l18, 1227856);
$t18 = (($t17 & 1) === 0);
if ($t18) { break 1; }
$t19 = F381::run($l7, ($l6 + 664) & 0xFFFFFFFF);
$l23 = $t19;
$l25 = ((__shru64($l23, 32)) & 0xFFFFFFFF);
do {
$t20 = ($l24 < 1);
if ($t20) { break 1; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
} while (false);
F746::run(($l6 + 8) & 0xFFFFFFFF, $l22, ((($l23 & 255) === 0)) ? 0 : $l25);
$t21 = __loadI64($l6 + 24);
$l24 = $t21;
$t22 = __loadI64($l6 + 16);
$l23 = $t22;
$t23 = __loadI32($l6 + 12);
$l22 = $t23;
$t24 = __loadI32($l6 + 8);
$l25 = $t24;
break 21;
} while (false);
F1990::run($l1);
$t25 = F381::run($l9, ($l6 + 664) & 0xFFFFFFFF);
$l23 = $t25;
do {
$t26 = ($l24 < 1);
if ($t26) { break 1; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
} while (false);
$t27 = (($l23 & 255) !== 1);
if ($t27) { break 9; }
F1991::run(($l6 + 3912) & 0xFFFFFFFF, $l10, $l1, ((__shru64($l23, 32)) & 0xFFFFFFFF), $l18);
do {
do {
do {
$t28 = __loadI64($l6 + 3920);
$l23 = $t28;
$t29 = ($l23 === 0);
if ($t29) { break 1; }
$t30 = __loadI32($l6 + 3912);
$l26 = $t30;
$t31 = __loadI32((((($l26 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l25 = $t31;
$t32 = __loadI64($l6 + 3928);
$t33 = (((int)(($t32 === 0))) === 0);
if ($t33) { break 2; }
break 3;
} while (false);
$l25 = 0;
$t34 = __loadI64($l6 + 3928);
$t35 = ($t34 === 0);
if ($t35) { break 2; }
$t36 = __loadI32($l6 + 3912);
$l26 = $t36;
} while (false);
F85::run($l26);
} while (false);
F746::run(($l6 + 32) & 0xFFFFFFFF, $l22, $l25);
$t37 = __loadI64($l6 + 48);
$l24 = $t37;
$t38 = __loadI64($l6 + 40);
$l23 = $t38;
$t39 = __loadI32($l6 + 36);
$l22 = $t39;
$t40 = __loadI32($l6 + 32);
$l25 = $t40;
break 20;
} while (false);
$t41 = __loadI328U($l6 + 504);
$l22 = $t41;
F1989::run(($l6 + 128) & 0xFFFFFFFF, $l10, $l5, $l20, $l19);
$t42 = __loadI64($l6 + 144);
$l24 = $t42;
__storeI64($l6 + 680, $l24);
$t43 = __loadI64($l6 + 136);
$l23 = $t43;
__storeI64($l6 + 672, $l23);
$t44 = __loadI64($l6 + 128);
__storeI64($l6 + 664, $t44);
$t45 = (((($l24 < -6917529027641081856)) ? ((__shru64($l24, 56)) & 31) : $l23) === 0);
if ($t45) { break 15; }
do {
$t46 = F302::run($l18, 1227856);
$t47 = (($t46 & 1) === 0);
if ($t47) { break 1; }
$t48 = F381::run($l7, ($l6 + 664) & 0xFFFFFFFF);
$l23 = $t48;
$l25 = ((__shru64($l23, 32)) & 0xFFFFFFFF);
do {
$t49 = ($l24 < 1);
if ($t49) { break 1; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
} while (false);
F746::run(($l6 + 80) & 0xFFFFFFFF, $l22, ((($l23 & 255) === 0)) ? 0 : $l25);
$t50 = __loadI64($l6 + 96);
$l24 = $t50;
$t51 = __loadI64($l6 + 88);
$l23 = $t51;
$t52 = __loadI32($l6 + 84);
$l22 = $t52;
$t53 = __loadI32($l6 + 80);
$l25 = $t53;
break 20;
} while (false);
F1990::run($l1);
$t54 = F381::run($l9, ($l6 + 664) & 0xFFFFFFFF);
$l23 = $t54;
do {
$t55 = ($l24 < 1);
if ($t55) { break 1; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
} while (false);
$t56 = (($l23 & 255) !== 1);
if ($t56) { break 8; }
F1991::run(($l6 + 3912) & 0xFFFFFFFF, $l10, $l1, ((__shru64($l23, 32)) & 0xFFFFFFFF), $l18);
$l23 = 0;
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
__storeI32($l11 + 16, 0);
__storeI32($l6 + 3888, 1097374);
$t57 = __loadI64($l6 + 3920);
$l27 = $t57;
$t58 = __loadI32($l6 + 3912);
$l28 = $t58;
$l25 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t59 = ($l27 === $l23);
if ($t59) { break 1; }
do {
$t60 = ($l23 === 0);
if ($t60) { break 1; }
$t61 = __loadI32($l6 + 480);
$t62 = __loadI64($l6 + 496);
$l24 = $t62;
$l26 = (int)(($l24 < -6917529027641081856));
$t63 = __loadI64($l6 + 488);
F92::run(($l6 + 3888) & 0xFFFFFFFF, ($l26) ? $l12 : $t61, ($l26) ? ((__shru64($l24, 56)) & 31) : $t63, 2494144429);
} while (false);
$t64 = __loadI32($l25);
F746::run(($l6 + 104) & 0xFFFFFFFF, $l22, $t64);
$t65 = __loadI64($l6 + 120);
$l24 = $t65;
__storeI64($l6 + 3832, $l24);
$t66 = __loadI64($l6 + 112);
$l29 = $t66;
__storeI64($l6 + 3824, $l29);
$t67 = __loadI32($l6 + 108);
$l30 = $t67;
__storeI32($l6 + 3820, $l30);
$t68 = __loadI32($l6 + 104);
$l26 = $t68;
__storeI32($l6 + 3816, $l26);
$t69 = __loadI64($l6 + 3904);
$l31 = $t69;
$t70 = __loadI64($l6 + 3896);
$t71 = ((int)(($l31 !== (PHP_INT_MIN)))) & ((int)((($l31 | $t70) !== 0)));
if ($t71) { break 2; }
$t72 = __ltu64(-6917529027641081857, $l24);
if ($t72) { break 2; }
__storeI64($l6 + 3904, $l24);
__storeI64($l6 + 3896, $l29);
__storeI32($l6 + 3892, $l30);
__storeI32($l6 + 3888, $l26);
break 3;
} while (false);
do {
$t73 = __loadI64($l6 + 3928);
$t74 = ($t73 === 0);
if ($t74) { break 1; }
F85::run($l28);
} while (false);
$t75 = __loadI64($l6 + 3904);
$l24 = $t75;
$t76 = __loadI64($l6 + 3896);
$l23 = $t76;
$t77 = __loadI32($l6 + 3892);
$l22 = $t77;
$t78 = __loadI32($l6 + 3888);
$l25 = $t78;
break 22;
} while (false);
$l30 = (int)(($l24 < -6917529027641081856));
F92::run(($l6 + 3888) & 0xFFFFFFFF, ($l30) ? (($l6 + 3816) & 0xFFFFFFFF) : $l26, ($l30) ? ((__shru64($l24, 56)) & 31) : $l29, 2494144429);
$t79 = ($l24 < 1);
if ($t79) { break 1; }
$t80 = __loadI64($l6 + 3832);
$t81 = ($t80 < 1);
if ($t81) { break 1; }
F64::run(($l6 + 3816) & 0xFFFFFFFF);
} while (false);
$l23 = __add64($l23, 1);
$l25 = ($l25 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t82 = __loadI328U($l6 + 456);
$l22 = $t82;
F1989::run(($l6 + 328) & 0xFFFFFFFF, $l10, $l5, $l20, $l19);
$t83 = __loadI64($l6 + 344);
$l24 = $t83;
__storeI64($l6 + 3928, $l24);
$t84 = __loadI64($l6 + 336);
$l23 = $t84;
__storeI64($l6 + 3920, $l23);
$t85 = __loadI64($l6 + 328);
__storeI64($l6 + 3912, $t85);
$t86 = (((($l24 < -6917529027641081856)) ? ((__shru64($l24, 56)) & 31) : $l23) === 0);
if ($t86) { break 13; }
F1990::run($l1);
$t87 = F381::run($l9, ($l6 + 3912) & 0xFFFFFFFF);
$l23 = $t87;
$t88 = (($l23 & 255) !== 1);
if ($t88) { break 3; }
$l23 = __shru64($l23, 32);
do {
$t89 = ($l24 < 1);
if ($t89) { break 1; }
F64::run(($l6 + 3912) & 0xFFFFFFFF);
} while (false);
$l25 = ($l23 & 0xFFFFFFFF);
do {
$t90 = $l22;
if ($t90 === 0) { break 5; } elseif ($t90 === 1) { break 1; } elseif ($t90 === 2) { break 7; } elseif ($t90 === 3) { break 6; } else { break 5; }
} while (false);
F822::run(($l6 + 200) & 0xFFFFFFFF, $l1, $l25);
$t91 = __loadI64($l6 + 200);
$l23 = $t91;
$t92 = (($l23 & 255) === 1);
if ($t92) { break 9; }
break 7;
} while (false);
$t93 = __loadI32($l1 + 3600);
__storeI32($l6 + 540, $t93);
F824::run($l1, $l2, $l22, $l5, 0, 1, ($l6 + 540) & 0xFFFFFFFF, ($l6 + 544) & 0xFFFFFFFF);
$t94 = __loadI32($l6 + 540);
__storeI32($l1 + 3600, $t94);
continue 18;
} while (false);
$t95 = __loadI64($l6 + 560);
__storeI64($l0 + 16, $t95);
$t96 = __loadI64($l6 + 552);
__storeI64($l0 + 8, $t96);
$t97 = __loadI64($l6 + 544);
__storeI64($l0, $t97);
$__bloodpdfEngineG0 = ($l6 + 3936) & 0xFFFFFFFF;
return;
} while (false);
do {
$t98 = __loadI32($l1 + 2512);
$t99 = __loadI64($l1 + 2520);
$t100 = F532::run($l8, $t98, $t99, ($l6 + 3912) & 0xFFFFFFFF);
$l23 = $t100;
$t101 = __loadI64($l1 + 2544);
$l25 = (int)(!__ltu64($l23, $t101));
$t102 = $l25;
if ($t102) { break 1; }
$t103 = __loadI32($l1 + 2536);
$l26 = ($t103 + (__mul32((($l23 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t104 = __loadI64($l26);
__storeI64($l6 + 664, $t104);
$t105 = __loadI64($l26 + 8);
__storeI64($l6 + 672, $t105);
$t106 = __loadI64($l26 + 16);
$l23 = $t106;
__storeI64($l6 + 680, $l23);
do {
do {
$t107 = ($l23 > 0);
if ($t107) { break 1; }
$t108 = ($l23 !== -5764607523034234880);
if ($t108) { break 2; }
} while (false);
F73::run(($l6 + 664) & 0xFFFFFFFF);
} while (false);
$t109 = __loadI64($l6 + 680);
__storeI64($l17 + 16, $t109);
$t110 = __loadI64($l6 + 672);
__storeI64($l17 + 8, $t110);
$t111 = __loadI64($l6 + 664);
__storeI64($l17, $t111);
} while (false);
$t112 = ($l24 >= 1);
if ($t112) { break 8; }
break 9;
} while (false);
__storeI64($l13, 0);
__storeI64($l13 + 8, 0);
__storeI32($l13 + 16, 0);
__storeI32($l6 + 3792, 1097374);
F473::run($l10, $l25, ($l6 + 3792) & 0xFFFFFFFF, 0);
F65::run(($l6 + 152) & 0xFFFFFFFF, ($l6 + 3792) & 0xFFFFFFFF);
$t113 = __loadI64($l6 + 168);
__storeI64($l6 + 608, $t113);
$t114 = __loadI64($l6 + 160);
__storeI64($l6 + 600, $t114);
$t115 = __loadI64($l6 + 152);
__storeI64($l6 + 592, $t115);
$t116 = __loadI64($l6 + 3808);
$t117 = ($t116 < 1);
if ($t117) { break 6; }
F64::run(($l6 + 3792) & 0xFFFFFFFF);
break 6;
} while (false);
__storeI64($l15, 0);
__storeI64($l15 + 8, 0);
__storeI32($l15 + 16, 0);
__storeI32($l6 + 640, 1097374);
F473::run($l10, $l25, ($l6 + 640) & 0xFFFFFFFF, 0);
F65::run(($l6 + 280) & 0xFFFFFFFF, ($l6 + 640) & 0xFFFFFFFF);
$t118 = __loadI64($l6 + 296);
$l23 = $t118;
$t119 = __loadI64($l6 + 288);
$l24 = $t119;
$t120 = __loadI32($l6 + 284);
$l25 = $t120;
$t121 = __loadI32($l6 + 280);
$l22 = $t121;
do {
$t122 = __loadI64($l6 + 656);
$t123 = ($t122 < 1);
if ($t123) { break 1; }
F64::run(($l6 + 640) & 0xFFFFFFFF);
} while (false);
__storeI32($l6 + 668, $l25);
__storeI32($l6 + 664, $l22);
__storeI64($l6 + 680, $l23);
__storeI64($l6 + 672, $l24);
do {
do {
$l25 = (int)(($l23 < -6917529027641081856));
$l24 = ($l25) ? ((__shru64($l23, 56)) & 31) : $l24;
$t124 = ($l24 === 0);
if ($t124) { break 1; }
F160::run(($l6 + 3840) & 0xFFFFFFFF, ($l6 + 664) & 0xFFFFFFFF, 0);
__storeI32($l6 + 572, 0);
__storeI64($l6 + 584, (($l23 === 0)) ? 0 : -5764607523034234880);
__storeI32($l6 + 568, ($l25) ? (($l6 + 664) & 0xFFFFFFFF) : $l22);
__storeI64($l6 + 576, $l24);
$t125 = __loadI64($l6 + 3848);
$l23 = $t125;
$t126 = !__ltu64($l24, $l23);
if ($t126) { break 2; }
F48::run(1247072214, 277);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t127 = ($l23 < 1);
if ($t127) { break 3; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
break 3;
} while (false);
F531::run(($l6 + 256) & 0xFFFFFFFF, ($l6 + 568) & 0xFFFFFFFF, 0, $l23, 0, 2494144429);
$t128 = __loadI64($l6 + 256);
$l24 = $t128;
__storeI64($l6 + 3816, $l24);
$t129 = __loadI64($l6 + 272);
$l23 = $t129;
__storeI64($l6 + 3832, $l23);
$t130 = __loadI64($l6 + 264);
$l29 = $t130;
__storeI64($l6 + 3824, $l29);
__storeI64($l6 + 608, $l23);
__storeI64($l6 + 592, $l24);
__storeI64($l6 + 600, $l29);
do {
do {
$t131 = ($l23 > 0);
if ($t131) { break 1; }
$t132 = ($l23 !== -5764607523034234880);
if ($t132) { break 2; }
} while (false);
F73::run(($l6 + 592) & 0xFFFFFFFF);
} while (false);
do {
$t133 = ($l23 < 1);
if ($t133) { break 1; }
F64::run(($l6 + 3816) & 0xFFFFFFFF);
} while (false);
$t134 = __loadI64($l6 + 680);
$t135 = ($t134 < 1);
if ($t135) { break 5; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
break 5;
} while (false);
F823::run(($l6 + 240) & 0xFFFFFFFF, $l1, $l25);
$t136 = __loadI64($l6 + 240);
$l23 = $t136;
$t137 = (($l23 & 255) !== 1);
if ($t137) { break 1; }
$l23 = __shru64($l23, 32);
$t138 = __loadI64($l1 + 264);
$t139 = __ltu64($l23, $t138);
if ($t139) { break 2; }
F48::run(1247072214, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l14, 0);
__storeI64($l14 + 8, 0);
__storeI32($l14 + 16, 0);
__storeI32($l6 + 592, 1097374);
break 3;
} while (false);
$t140 = __loadI32($l1 + 256);
__copy($__bloodpdfEngineM, ($l6 + 664) & 0xFFFFFFFF, ($t140 + (__mul32((($l23 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l6 + 664) & 0xFFFFFFFF);
$t141 = __loadI32($l6 + 2808);
$t142 = __loadI64($l6 + 2816);
$l23 = $t142;
F1992::run(($l6 + 216) & 0xFFFFFFFF, $l1, ($l6 + 664) & 0xFFFFFFFF, (($l23 === 0)) ? 1298368 : $t141, $l23, $l25);
$t143 = __loadI64($l6 + 232);
__storeI64($l6 + 608, $t143);
$t144 = __loadI64($l6 + 224);
__storeI64($l6 + 600, $t144);
$t145 = __loadI64($l6 + 216);
__storeI64($l6 + 592, $t145);
F805::run(($l6 + 664) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$l23 = __shru64($l23, 32);
$t146 = __loadI64($l1 + 264);
$t147 = __ltu64($l23, $t146);
if ($t147) { break 1; }
F48::run(1247072214, 217);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t148 = __loadI32($l1 + 256);
__copy($__bloodpdfEngineM, ($l6 + 664) & 0xFFFFFFFF, ($t148 + (__mul32((($l23 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l6 + 664) & 0xFFFFFFFF);
$t149 = __loadI32($l6 + 2808);
$t150 = __loadI64($l6 + 2816);
$l23 = $t150;
F1992::run(($l6 + 176) & 0xFFFFFFFF, $l1, ($l6 + 664) & 0xFFFFFFFF, (($l23 === 0)) ? 1298368 : $t149, $l23, $l25);
$t151 = __loadI64($l6 + 192);
__storeI64($l6 + 608, $t151);
$t152 = __loadI64($l6 + 184);
__storeI64($l6 + 600, $t152);
$t153 = __loadI64($l6 + 176);
__storeI64($l6 + 592, $t153);
F805::run(($l6 + 664) & 0xFFFFFFFF);
} while (false);
$t154 = __loadI64($l6 + 608);
$l24 = $t154;
$t155 = __loadI64($l6 + 600);
$l23 = $t155;
$t156 = __loadI32($l6 + 596);
$l22 = $t156;
$t157 = __loadI32($l6 + 592);
$l25 = $t157;
break 8;
} while (false);
F64::run(($l6 + 3912) & 0xFFFFFFFF);
} while (false);
do {
$t158 = ($l25 === 0);
if ($t158) { break 1; }
$l23 = 0;
$l22 = 0;
$l25 = 1097374;
break 6;
} while (false);
$t159 = __loadI64($l17 + 16);
__storeI64($l6 + 680, $t159);
$t160 = __loadI64($l17 + 8);
__storeI64($l6 + 672, $t160);
$t161 = __loadI64($l17);
__storeI64($l6 + 664, $t161);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t162 = $l22;
if ($t162 === 0) { break 2; } elseif ($t162 === 1) { break 3; } elseif ($t162 === 2) { break 3; } elseif ($t162 === 3) { break 1; } else { break 3; }
} while (false);
$t163 = __loadI64($l6 + 680);
$l23 = $t163;
$t164 = __loadI64($l6 + 672);
$t165 = (((($l23 < -6917529027641081856)) ? ((__shru64($l23, 56)) & 31) : $t164) === 0);
if ($t165) { break 6; }
F160::run(($l6 + 3840) & 0xFFFFFFFF, ($l6 + 664) & 0xFFFFFFFF, 0);
__storeI32($l6 + 572, 0);
$t166 = __loadI64($l6 + 680);
$l23 = $t166;
__storeI64($l6 + 584, (($l23 === 0)) ? 0 : -5764607523034234880);
$t167 = __loadI32($l6 + 664);
$l22 = (int)(($l23 < -6917529027641081856));
__storeI32($l6 + 568, ($l22) ? (($l6 + 664) & 0xFFFFFFFF) : $t167);
$t168 = __loadI64($l6 + 672);
$l23 = ($l22) ? ((__shru64($l23, 56)) & 31) : $t168;
__storeI64($l6 + 576, $l23);
$t169 = __loadI64($l6 + 3848);
$l24 = $t169;
$t170 = !__ltu64($l23, $l24);
if ($t170) { break 5; }
F48::run(1247072214, 186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t171 = __loadI64($l17 + 16);
$l23 = $t171;
__storeI64($l6 + 632, $l23);
$t172 = __loadI64($l17 + 8);
__storeI64($l6 + 624, $t172);
$t173 = __loadI64($l17);
__storeI64($l6 + 616, $t173);
$t174 = ($l23 > 0);
if ($t174) { break 2; }
$t175 = ($l23 === -5764607523034234880);
if ($t175) { break 2; }
break 3;
} while (false);
$t176 = __loadI64($l6 + 680);
$t177 = ($t176 < 1);
if ($t177) { break 5; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
break 5;
} while (false);
F73::run(($l6 + 616) & 0xFFFFFFFF);
} while (false);
$t178 = __loadI64($l6 + 680);
$t179 = ($t178 < 1);
if ($t179) { break 4; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
break 4;
} while (false);
F531::run(($l6 + 304) & 0xFFFFFFFF, ($l6 + 568) & 0xFFFFFFFF, 0, $l24, 0, 2494144429);
$t180 = __loadI64($l6 + 304);
$l24 = $t180;
__storeI64($l6 + 3816, $l24);
$t181 = __loadI64($l6 + 320);
$l23 = $t181;
__storeI64($l6 + 3832, $l23);
$t182 = __loadI64($l6 + 312);
$l29 = $t182;
__storeI64($l6 + 3824, $l29);
__storeI64($l6 + 632, $l23);
__storeI64($l6 + 616, $l24);
__storeI64($l6 + 624, $l29);
do {
do {
$t183 = ($l23 > 0);
if ($t183) { break 1; }
$t184 = ($l23 !== -5764607523034234880);
if ($t184) { break 2; }
} while (false);
F73::run(($l6 + 616) & 0xFFFFFFFF);
} while (false);
do {
$t185 = ($l23 < 1);
if ($t185) { break 1; }
F64::run(($l6 + 3816) & 0xFFFFFFFF);
} while (false);
$t186 = __loadI64($l6 + 680);
$t187 = ($t186 < 1);
if ($t187) { break 3; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
break 3;
} while (false);
$t188 = ($l23 < 1);
if ($t188) { break 1; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
} while (false);
__storeI64($l16, 0);
__storeI64($l16 + 8, 0);
__storeI32($l16 + 16, 0);
__storeI32($l6 + 616, 1097374);
} while (false);
$t189 = __loadI64($l6 + 632);
$l24 = $t189;
$t190 = __loadI64($l6 + 624);
$l23 = $t190;
$t191 = __loadI32($l6 + 620);
$l22 = $t191;
$t192 = __loadI32($l6 + 616);
$l25 = $t192;
break 6;
} while (false);
$l23 = 0;
$l22 = 0;
$l25 = 1097374;
$t193 = ($l24 < 1);
if ($t193) { break 4; }
F64::run(($l6 + 3912) & 0xFFFFFFFF);
break 3;
} while (false);
$l23 = 0;
$l22 = 0;
$l25 = 1097374;
$t194 = ($l24 < 1);
if ($t194) { break 3; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
break 2;
} while (false);
$l23 = 0;
$l22 = 0;
$l25 = 1097374;
$t195 = ($l24 < 1);
if ($t195) { break 2; }
F64::run(($l6 + 664) & 0xFFFFFFFF);
} while (false);
$l23 = 0;
} while (false);
$l24 = 0;
} while (false);
__storeI64($l6 + 392, $l24);
__storeI64($l6 + 384, $l23);
__storeI32($l6 + 380, $l22);
__storeI32($l6 + 376, $l25);
F1993::run(($l6 + 400) & 0xFFFFFFFF);
$t196 = __loadI64($l6 + 392);
$l23 = $t196;
do {
$t197 = __loadI64($l6 + 560);
$l24 = $t197;
$t198 = __loadI64($l6 + 552);
$t199 = ((int)(($l24 !== (PHP_INT_MIN)))) & ((int)((($l24 | $t198) !== 0)));
if ($t199) { break 1; }
$t200 = __ltu64(-6917529027641081857, $l23);
if ($t200) { break 1; }
__storeI64($l6 + 560, $l23);
$t201 = __loadI64($l6 + 384);
__storeI64($l6 + 552, $t201);
$t202 = __loadI64($l6 + 376);
__storeI64($l6 + 544, $t202);
continue 2;
} while (false);
$t203 = __loadI32($l6 + 376);
$l22 = (int)(($l23 < -6917529027641081856));
$t204 = __loadI64($l6 + 384);
F92::run(($l6 + 544) & 0xFFFFFFFF, ($l22) ? (($l6 + 376) & 0xFFFFFFFF) : $t203, ($l22) ? ((__shru64($l23, 56)) & 31) : $t204, 814413237);
$t205 = ($l23 < 1);
if ($t205) { continue 1; }
$t206 = __loadI64($l6 + 392);
$t207 = ($t206 < 1);
if ($t207) { continue 1; }
F64::run(($l6 + 376) & 0xFFFFFFFF);
continue 1;
}
}
}
