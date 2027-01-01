<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F719 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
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
$l19 = 0.0;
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
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0.0;
$l48 = 0;
$l49 = 0.0;
$l50 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 5968) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__fill($__bloodpdfEngineM, ($l8 + 5744) & 0xFFFFFFFF, 0, 224);
__fill($__bloodpdfEngineM, ($l8 + 1336) & 0xFFFFFFFF, 0, 224);
$l9 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
$t0 = __loadF64($l2 + 24);
$l10 = $l3 + (0.05);
$t1 = (((int)((($l4 + $t0) <= $l10))) === 0);
if ($t1) { break 1; }
$t2 = F575::run($l2, ($l1 + 4992) & 0xFFFFFFFF, ($l1 + 6376) & 0xFFFFFFFF);
$t3 = $t2 & 1;
if ($t3) { break 1; }
__copy($__bloodpdfEngineM, $l9, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
__storeI328($l0 + 112, 0);
__storeI328($l0, 1);
break 2;
} while (false);
$t4 = F720::run($l1, $l2);
$l11 = $t4;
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
$t5 = __loadI64($l1 + 5256);
$t6 = __loadI32($l2 + 84);
$l12 = $t6;
$l13 = $l12;
$t7 = !__ltu64($l13, $t5);
if ($t7) { break 1; }
$l14 = ($l0 + 120) & 0xFFFFFFFF;
do {
do {
$t8 = ($l7 > 23);
if ($t8) { break 1; }
$t9 = ($l11 === 0);
if ($t9) { break 1; }
$t10 = __loadI32($l1 + 5248);
$l15 = ($t10 + (__mul32($l12, 3128))) & 0xFFFFFFFF;
$t11 = __loadI328U((($l15 + 3084) & 0xFFFFFFFF));
$l16 = $t11;
$t12 = __loadI328U($l2 + 102);
$t13 = F582::run($t12);
$t14 = $t13 & 1;
if ($t14) { break 1; }
$t15 = (($l16 & 255) !== 2);
if ($t15) { break 2; }
$t16 = ($l7 === 0);
if ($t16) { break 2; }
$t17 = $l5 & 1;
if ($t17) { break 2; }
break 12;
} while (false);
$t18 = (($l5 & 1) === 0);
if ($t18) { break 11; }
__copy($__bloodpdfEngineM, $l9, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
__storeI328($l0 + 112, 0);
__storeI328($l0, 1);
break 12;
} while (false);
$l17 = ($l2 + 32) & 0xFFFFFFFF;
do {
do {
$t19 = __loadI64($l2 + 40);
$t20 = !__ltu64($l11, $t19);
if ($t20) { break 1; }
$l18 = ($l0 + 112) & 0xFFFFFFFF;
F721::run(($l8 + 5496) & 0xFFFFFFFF, $l17, $l11);
$t21 = __loadF64($l2 + 24);
$l19 = $t21;
$t22 = __loadF64($l2 + 8);
$l10 = $t22;
__copy($__bloodpdfEngineM, ($l8 + 24) & 0xFFFFFFFF, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
F719::run(($l8 + 5744) & 0xFFFFFFFF, $l1, ($l8 + 24) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l7);
__copy($__bloodpdfEngineM, ($l8 + 5632) & 0xFFFFFFFF, ($l8 + 5744) & 0xFFFFFFFF, 112);
__copy($__bloodpdfEngineM, ($l8 + 5520) & 0xFFFFFFFF, ((($l8 + 5744) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF, 112);
$l20 = ($l1 + 6304) & 0xFFFFFFFF;
$l21 = ($l1 + 5584) & 0xFFFFFFFF;
$l4 = $l3 + $l10;
$l19 = $l10 + $l19;
$l22 = ((($l8 + 5520) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ((($l8 + 5632) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l16 = (($l8 + 5632) & 0xFFFFFFFF) | 1;
$l23 = ((($l8 + 353) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l15 = ((($l8 + 5288) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l24 = (($l8 + 5520) & 0xFFFFFFFF) | 1;
$l25 = ((($l8 + 242) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l26 = ((($l8 + 5184) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l11 = 0;
$t23 = __loadI328U($l8 + 5520);
$l12 = $t23;
$t24 = __loadI32($l8 + 5496);
$l17 = $t24;
$t25 = __loadI64($l8 + 5504);
$l13 = $t25;
$t26 = __loadI328U($l8 + 5632);
$l9 = $t26;
$l6 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l17 + (__mul32((($l11 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l13 === $l11);
if ($t27) { break 4; }
__copy($__bloodpdfEngineM, ($l8 + 5392) & 0xFFFFFFFF, $l2, 104);
$t28 = __loadI64($l1 + 5256);
$t29 = __loadI32($l8 + 5476);
$l7 = $t29;
$t30 = !__ltu64($l7, $t28);
if ($t30) { break 7; }
$l5 = 0;
do {
$t31 = __loadI32($l1 + 5248);
$l7 = ($t31 + (__mul32($l7, 3128))) & 0xFFFFFFFF;
$t32 = __loadI328U((($l7 + 1368) & 0xFFFFFFFF));
$t33 = $t32;
if ($t33) { break 1; }
$t34 = __loadI328U((($l7 + 1416) & 0xFFFFFFFF));
$l5 = (int)(($t34 !== 0));
} while (false);
$l27 = __add64($l11, 1);
do {
do {
$t35 = $l9 & 255;
if ($t35) { break 1; }
$t36 = (($l12 & 255) === 0);
if ($t36) { break 2; }
__copy($__bloodpdfEngineM, ($l8 + 5184) & 0xFFFFFFFF, $l22, 104);
break 5;
} while (false);
do {
$t37 = (($l12 & 255) === 0);
if ($t37) { break 1; }
$t38 = __loadF64($l8 + 5400);
$t39 = $l5 | (((int)(($t38 < $l4))) ^ 1);
if ($t39) { break 4; }
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 5288) & 0xFFFFFFFF, $l14, 104);
__copy($__bloodpdfEngineM, ($l8 + 24) & 0xFFFFFFFF, $l2, 104);
F409::run($l15, ($l8 + 24) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l23, ($l8 + 5288) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, $l16, ($l8 + 353) & 0xFFFFFFFF, 111);
$l11 = __add64($l11, 1);
$l2 = ($l2 + 104) & 0xFFFFFFFF;
$l6 = 1;
$l9 = 1;
continue 2;
} while (false);
break;
}
$t40 = __loadI32($l8 + 5424);
$t41 = __loadI64($l8 + 5432);
$t42 = __loadI64($l8 + 5440);
F476::run($t40, $t41, $t42);
$l12 = 0;
$l11 = $l27;
continue 4;
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 5184) & 0xFFFFFFFF, $l22, 104);
$t43 = __loadF64($l8 + 5192);
$l28 = $t43;
do {
do {
$t44 = ($l5 === 0);
if ($t44) { break 1; }
$t45 = __loadF64($l8 + 5208);
$l28 = ($l28 + $t45) - $l19;
break 2;
} while (false);
$l28 = ($l28 - $l10) - $l3;
} while (false);
F558::run(($l8 + 5392) & 0xFFFFFFFF, 0.0, $l28, $l21, $l20);
} while (false);
F409::run($l26, ($l8 + 5392) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l25, ($l8 + 5184) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, $l24, ($l8 + 242) & 0xFFFFFFFF, 111);
$l12 = 1;
$l11 = $l27;
continue 2;
} while (false);
break;
}
$t46 = __loadI64(0 + 1298136);
$l11 = $t46;
$l27 = $l11 & 4294967295;
__storeI64(0 + 1298136, ((($l27 === 4294967295)) ? 4294967295 : (__add64($l27, 1))) | ($l11 & -4294967296));
__storeI328($l8 + 5520, $l12);
__storeI328($l8 + 5632, $l6);
$t47 = __loadI64($l8 + 5512);
$l27 = $t47;
F154::run($l17, ($l17) ? ((($l27 === 0)) ? $l13 : 0) : $l13, $l27);
__storeI6432(0 + 1298136, $l11);
__copy($__bloodpdfEngineM, $l0, ($l8 + 5632) & 0xFFFFFFFF, 112);
__copy($__bloodpdfEngineM, $l18, ($l8 + 5520) & 0xFFFFFFFF, 112);
break 13;
} while (false);
do {
$t48 = __loadI64($l1 + 5968);
$t49 = __loadI32($l2 + 88);
$l16 = $t49;
$t50 = !__ltu64($l16, $t48);
if ($t50) { break 1; }
$l23 = ($l1 + 4992) & 0xFFFFFFFF;
$t51 = __loadI32($l1 + 5960);
$l16 = ($t51 + (__mul32($l16, 96))) & 0xFFFFFFFF;
$t52 = __loadF64($l16 + 64);
$l29 = $t52;
$t53 = __loadF64($l16 + 32);
$l30 = $t53;
$t54 = __loadI328U((($l15 + 3085) & 0xFFFFFFFF));
$l18 = $t54;
$t55 = __loadF64($l16 + 80);
$l19 = $t55;
$t56 = __loadF64($l16 + 48);
$l28 = $t56;
$l31 = ($l1 + 5832) & 0xFFFFFFFF;
$t57 = __loadI32($l1 + 6304);
$t58 = __loadI64($l1 + 6312);
$l27 = $t58;
F413::run(($l8 + 5152) & 0xFFFFFFFF, $l2, $l31, (($l27 === 0)) ? 1298368 : $t57, $l27);
$l32 = $l28 + $l19;
$l33 = ($l18) ? $l32 : (0.0);
$l4 = $l4 + ($l32 - $l33);
$l24 = ($l1 + 6304) & 0xFFFFFFFF;
$t59 = F574::run($l2);
$l16 = $t59;
do {
do {
do {
do {
$t60 = (($l6 & 1) === 0);
if ($t60) { break 1; }
$t61 = $l16 & 1;
if ($t61) { break 1; }
$t62 = $l18;
if ($t62) { break 1; }
$t63 = ($l4 != (0.0));
if ($t63) { break 1; }
$t64 = __loadI64($l1 + 5256);
$t65 = !__ltu64($l13, $t64);
if ($t65) { break 4; }
$t66 = __loadI32($l1 + 5248);
$t67 = __loadI328U((((($t66 + (__mul32($l12, 3128))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t68 = ($t67 !== 1);
if ($t68) { break 1; }
$l11 = __add64($l11, -1);
$t69 = __loadI64($l2 + 40);
$t70 = !__ltu64($l11, $t69);
if ($t70) { break 3; }
$t71 = __loadI64($l1 + 5968);
$t72 = __loadI32($l2 + 32);
$l15 = ($t72 + (__mul32((($l11 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t73 = __loadI32($l15 + 88);
$l25 = $t73;
$t74 = !__ltu64($l25, $t71);
if ($t74) { break 2; }
$t75 = __loadF64($l15 + 8);
$t76 = __loadF64($l15 + 24);
$t77 = __loadF64($l2 + 8);
$l19 = $t77;
$l28 = ($t75 + $t76) - $l19;
$t78 = (((int)(($l28 <= $l10))) === 0);
if ($t78) { break 1; }
$t79 = __loadI32($l1 + 5960);
$t80 = __loadF64((((($t79 + (__mul32($l25, 96))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$l10 = $t80;
$t81 = (((int)(($l10 > (0.0)))) === 0);
if ($t81) { break 1; }
$t82 = __loadF64($l2 + 24);
$t83 = $l28 + $l10;
$l10 = $t82;
$t84 = (((int)(((\abs(($t83 - $l10))) < (0.05)))) === 0);
if ($t84) { break 1; }
__storeF64($l8 + 504, $l19);
$t85 = __loadF64($l8 + 5168);
__storeF64($l8 + 480, $t85);
__storeF64($l8 + 472, $l19);
$t86 = __loadF64($l8 + 5152);
__storeF64($l8 + 464, $t86);
$l4 = $l10 - $l3;
__storeF64($l8 + 520, $l4);
$t87 = __loadF64($l2 + 16);
__storeF64($l8 + 512, $t87);
$t88 = __loadF64($l2);
__storeF64($l8 + 496, $t88);
__storeF64($l8 + 488, $l4);
__storeI64($l8 + 40, 0);
__storeI64($l8 + 32, 0);
__storeI64($l8 + 24, 0);
F598::run(($l8 + 5048) & 0xFFFFFFFF, $l2, ($l8 + 496) & 0xFFFFFFFF, ($l8 + 464) & 0xFFFFFFFF, 0, 1, ($l8 + 24) & 0xFFFFFFFF, $l23, $l31, $l24);
F722::run($l1, $l2, 1, 0, $l3);
__copy($__bloodpdfEngineM, $l9, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
__storeI328($l0 + 112, 1);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l14, ($l8 + 5048) & 0xFFFFFFFF, 104);
break 17;
} while (false);
$l34 = $l30 + $l29;
$l35 = $l3 - $l33;
$t89 = __loadI32($l2 + 36);
$l15 = $t89;
$t90 = __loadI32($l2 + 32);
$l22 = $t90;
__storeI64($l17, 0);
$t91 = __loadI64($l2 + 40);
$l27 = $t91;
__storeI64($l17 + 8, 0);
$t92 = __loadI64($l2 + 48);
$l36 = $t92;
__storeI64($l17 + 16, 0);
__storeI64($l8 + 5024, 0);
__storeI64($l8 + 5032, 0);
__storeI64($l8 + 5040, 0);
__storeI64($l8 + 5000, 0);
__storeI64($l8 + 5008, 0);
__storeI64($l8 + 5016, 0);
$t93 = $l16 & 1;
if ($t93) { break 7; }
do {
$l37 = __add64($l27, -1);
$t94 = !__ltu64($l27, $l37);
if ($t94) { break 1; }
F45::run(1931096953, 570);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t95 = __loadF64($l2 + 8);
$l10 = $t95;
$t96 = __loadF64($l2 + 24);
$t97 = __loadF64((((($l22 + (__mul32((($l37 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$t98 = __loadF64((((($l22 + (__mul32((($l27 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 4294967216) & 0xFFFFFFFF));
$t99 = F152::run(0.0, (($l10 + $t96) - $l32) - ($t97 + $t98));
$l38 = $t99;
$l39 = $l4 + $l38;
$l20 = ($l7 + 1) & 0xFFFFFFFF;
$l40 = ($l1 + 5584) & 0xFFFFFFFF;
$l41 = $l35 + (0.05);
$l26 = ($l1 + 6376) & 0xFFFFFFFF;
$l42 = $l34 + $l10;
$l43 = ((($l8 + 1225) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l44 = ((($l8 + 24) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l21 = ($l8 + 1449) & 0xFFFFFFFF;
$l45 = ((($l8 + 1336) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l46 = (($l8 + 1336) & 0xFFFFFFFF) | 1;
$t100 = __loadF64($l2 + 8);
$l47 = $t100;
$l7 = $l22;
$l13 = 0;
$l12 = 0;
$l25 = 0;
$l48 = 0;
$l49 = 0.0;
$l10 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$l11 = $l13;
$t101 = ($l27 === $l11);
if ($t101) { break 1; }
__copy($__bloodpdfEngineM, ($l8 + 4688) & 0xFFFFFFFF, $l7, 104);
do {
$t102 = ($l36 !== 0);
if ($t102) { break 1; }
F332::run(($l8 + 4688) & 0xFFFFFFFF);
} while (false);
$l13 = __add64($l11, 1);
__copy($__bloodpdfEngineM, ($l8 + 4792) & 0xFFFFFFFF, ($l8 + 4688) & 0xFFFFFFFF, 104);
do {
$t103 = (($l12 & 1) === 0);
if ($t103) { break 1; }
F409::run(($l8 + 5000) & 0xFFFFFFFF, ($l8 + 4688) & 0xFFFFFFFF);
break 5;
} while (false);
$t104 = __loadI64($l1 + 5256);
$t105 = __loadI32($l8 + 4876);
$l12 = $t105;
$t106 = !__ltu64($l12, $t104);
if ($t106) { break 2; }
$t107 = __loadI32($l1 + 5248);
$l16 = ($t107 + (__mul32($l12, 3128))) & 0xFFFFFFFF;
do {
$t108 = __loadI64($l8 + 5032);
$l15 = (int)(($t108 === 0));
$t109 = $l15;
if ($t109) { break 1; }
$t110 = __loadI328U($l16 + 3082);
$t111 = F419::run($t110);
$t112 = (($t111 & 1) === 0);
if ($t112) { break 1; }
F500::run(($l8 + 1560) & 0xFFFFFFFF, $l23, $l12);
__storeI328($l8 + 4642, 0);
$t113 = F139::run($l23, ($l8 + 1560) & 0xFFFFFFFF);
__storeI32($l8 + 4876, $t113);
F409::run(($l8 + 5000) & 0xFFFFFFFF, ($l8 + 4792) & 0xFFFFFFFF);
$l12 = 1;
$l25 = 1;
break 7;
} while (false);
$l28 = (($l37 === $l11)) ? $l39 : (0.0);
$t114 = __loadI328U($l16 + 3083);
$t115 = F419::run($t114);
$l12 = $t115;
$t116 = __loadF64($l8 + 4800);
$l29 = $t116;
$l30 = $l29 - $l42;
$l4 = $l10 + $l30;
$t117 = __loadF64($l8 + 4816);
$l19 = $t117;
$t118 = F575::run(($l8 + 4688) & 0xFFFFFFFF, $l23, $l26);
$t119 = $t118 & 1;
if ($t119) { break 3; }
$l50 = $l19 + $l4;
$t120 = (((int)((($l28 + $l50) <= $l41))) === 0);
if ($t120) { break 3; }
do {
$l4 = ($l30 + ($l10 + $l47)) - $l29;
$t121 = (((int)(((\abs($l4)) > (0.001)))) === 0);
if ($t121) { break 1; }
F558::run(($l8 + 4792) & 0xFFFFFFFF, 0.0, $l4, $l40, $l24);
} while (false);
$l42 = $l29 + $l19;
$l12 = $l12 & ((int)(__ltu64($l13, $l27)));
$l25 = $l12 | $l25;
F409::run(($l8 + 5024) & 0xFFFFFFFF, ($l8 + 4792) & 0xFFFFFFFF);
$l10 = $l50;
break 6;
} while (false);
$t122 = __loadI64(0 + 1298136);
$l11 = $t122;
$l13 = $l11 & 4294967295;
__storeI64(0 + 1298136, ((($l13 === 4294967295)) ? 4294967295 : (__add64($l13, 1))) | ($l11 & -4294967296));
F154::run($l22, ($l22) ? ((($l36 === 0)) ? $l27 : 0) : $l27, $l36);
__storeI6432(0 + 1298136, $l11);
$l12 = $l48 | ($l25 ^ 1);
break 14;
} while (false);
F48::run(1931096953, 603);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = $l5 & $l15;
do {
$l50 = $l35 - $l4;
$t123 = ($l50 > (0.5));
if ($t123) { break 1; }
$t124 = $l12;
if ($t124) { break 1; }
F409::run(($l8 + 5000) & 0xFFFFFFFF, ($l8 + 4688) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 136) & 0xFFFFFFFF, ($l8 + 4688) & 0xFFFFFFFF, 104);
F719::run(($l8 + 1336) & 0xFFFFFFFF, $l1, ($l8 + 136) & 0xFFFFFFFF, $l50, $l28, $l12, $l6 | ((int)(__ltu64($l13, $l27))), $l20);
$t125 = __loadI328U($l8 + 1336);
$l12 = $t125;
__copy($__bloodpdfEngineM, ($l8 + 24) & 0xFFFFFFFF, $l46, 111);
__fill($__bloodpdfEngineM, ($l8 + 1336) & 0xFFFFFFFF, 0, 112);
$t126 = __loadI328U($l8 + 1448);
$l16 = $t126;
__copy($__bloodpdfEngineM, ($l8 + 1225) & 0xFFFFFFFF, $l21, 111);
__fill($__bloodpdfEngineM, $l45, 0, 112);
do {
do {
do {
$t127 = ($l12 === 0);
if ($t127) { break 1; }
__copy($__bloodpdfEngineM, ($l8 + 1120) & 0xFFFFFFFF, $l44, 104);
do {
$t128 = __loadF64($l8 + 1128);
$l10 = ($l30 + ($l10 + $l47)) - $t128;
$t129 = (((int)(((\abs($l10)) > (0.001)))) === 0);
if ($t129) { break 1; }
F558::run(($l8 + 1120) & 0xFFFFFFFF, 0.0, $l10, $l40, $l24);
} while (false);
$t130 = __loadF64($l8 + 1144);
$l10 = $l4 + $t130;
F409::run(($l8 + 5024) & 0xFFFFFFFF, ($l8 + 1120) & 0xFFFFFFFF);
$t131 = (($l16 & 255) === 0);
if ($t131) { break 2; }
__copy($__bloodpdfEngineM, ($l8 + 1016) & 0xFFFFFFFF, $l43, 104);
$l49 = $l29 + $l19;
F409::run(($l8 + 5000) & 0xFFFFFFFF, ($l8 + 1016) & 0xFFFFFFFF);
$l12 = 1;
$l48 = 1;
break 6;
} while (false);
$t132 = $l16 & 255;
if ($t132) { break 2; }
break 4;
} while (false);
$l42 = $l29 + $l19;
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 912) & 0xFFFFFFFF, $l43, 104);
F409::run(($l8 + 5000) & 0xFFFFFFFF, ($l8 + 912) & 0xFFFFFFFF);
} while (false);
$l12 = 1;
break 2;
} while (false);
$l12 = 0;
} while (false);
$l7 = ($l7 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1931096953, 316);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1931096953, 297);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1931096953, 290);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1931096953, 213);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l8 + 5520, $l12);
__storeI328($l8 + 5632, $l6);
F48::run(1931096953, 113);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1931096953, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t133 = __loadI64($l1 + 5256);
$t134 = !__ltu64($l13, $t133);
if ($t134) { break 2; }
do {
$t135 = __loadI32($l1 + 5248);
$l7 = ($t135 + (__mul32($l12, 3128))) & 0xFFFFFFFF;
$t136 = __loadI32((($l7 + 2996) & 0xFFFFFFFF));
$l12 = $t136;
$t137 = __loadI32((($l7 + 3000) & 0xFFFFFFFF));
$l7 = $t137;
$t138 = F594::run((($l27 === 0)) ? 1298368 : $l22, $l27, $l34, $l4, $l35, 0.05, 0.0, 0, ((($l12 > 1)) ? $l12 : 1), ((($l7 > 1)) ? $l7 : 1), $l5, 0);
$l13 = $t138;
$t139 = ($l13 >= 0);
if ($t139) { break 1; }
F154::run(0, 0, 0);
F154::run(0, 0, 0);
$t140 = __loadI32($l2 + 32);
$t141 = __loadI64($l2 + 40);
$t142 = __loadI64($l2 + 48);
F154::run($t140, $t141, $t142);
__storeI64($l2 + 48, $l36);
__storeI64($l2 + 40, $l27);
__storeI32($l2 + 36, $l15);
__storeI32($l2 + 32, $l22);
__storeI328($l0, 0);
__copy($__bloodpdfEngineM, $l14, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
__storeI328($l0 + 112, 1);
break 10;
} while (false);
do {
$t143 = __ltu64($l13, $l27);
if ($t143) { break 1; }
F154::run(0, 0, 0);
F154::run(0, 0, 0);
$t144 = __loadI32($l2 + 32);
$t145 = __loadI64($l2 + 40);
$t146 = __loadI64($l2 + 48);
F154::run($t144, $t145, $t146);
__storeI64($l2 + 48, $l36);
__storeI64($l2 + 40, $l27);
__storeI32($l2 + 36, $l15);
__storeI32($l2 + 32, $l22);
__copy($__bloodpdfEngineM, $l9, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
__storeI328($l0 + 112, 0);
__storeI328($l0, 1);
break 10;
} while (false);
$l7 = $l22;
$l11 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t147 = ($l27 === $l11);
if ($t147) { break 2; }
__copy($__bloodpdfEngineM, ($l8 + 4896) & 0xFFFFFFFF, $l7, 104);
do {
$t148 = ($l36 !== 0);
if ($t148) { break 1; }
F332::run(($l8 + 4896) & 0xFFFFFFFF);
} while (false);
F409::run((__ltu64($l11, $l13)) ? (($l8 + 5024) & 0xFFFFFFFF) : (($l8 + 5000) & 0xFFFFFFFF), ($l8 + 4896) & 0xFFFFFFFF);
$l11 = __add64($l11, 1);
$l7 = ($l7 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t149 = __loadI64(0 + 1298136);
$l11 = $t149;
$l37 = $l11 & 4294967295;
__storeI64(0 + 1298136, ((($l37 === 4294967295)) ? 4294967295 : (__add64($l37, 1))) | ($l11 & -4294967296));
F154::run($l22, ($l22) ? ((($l36 === 0)) ? $l27 : 0) : $l27, $l36);
__storeI6432(0 + 1298136, $l11);
$l11 = __add64($l13, -1);
$t150 = __ltu64($l13, $l11);
if ($t150) { break 3; }
$t151 = __loadI64($l8 + 5032);
$t152 = !__ltu64($l11, $t151);
if ($t152) { break 4; }
$l49 = 0.0;
$t153 = __loadI32($l8 + 5024);
$l7 = $t153;
$t154 = __loadF64((((($l7 + (__mul32((($l11 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$t155 = __loadF64((((($l7 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 4294967216) & 0xFFFFFFFF));
$t156 = __loadF64($l2 + 8);
$t157 = F152::run(0.0, ($t154 + $t155) - ($l34 + $t156));
$l10 = $l34 + $t157;
$l48 = 0;
$l12 = 1;
$l38 = 0.0;
} while (false);
do {
$t158 = __loadI64($l8 + 5008);
$l13 = $t158;
$t159 = ($l13 !== 0);
if ($t159) { break 1; }
$t160 = __loadI32($l8 + 5000);
$t161 = __loadI64($l8 + 5016);
F154::run($t160, 0, $t161);
$t162 = __loadI32($l2 + 32);
$t163 = __loadI64($l2 + 40);
$t164 = __loadI64($l2 + 48);
F154::run($t162, $t163, $t164);
$t165 = __loadI64($l8 + 5040);
__storeI64($l17 + 16, $t165);
$t166 = __loadI64($l8 + 5032);
__storeI64($l17 + 8, $t166);
$t167 = __loadI64($l8 + 5024);
__storeI64($l17, $t167);
__copy($__bloodpdfEngineM, $l9, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
__storeI328($l0 + 112, 0);
__storeI328($l0, 1);
break 9;
} while (false);
do {
$t168 = __loadI64($l8 + 5032);
$l27 = $t168;
$t169 = ($l27 !== 0);
if ($t169) { break 1; }
$t170 = __loadI32($l8 + 5024);
$t171 = __loadI64($l8 + 5040);
F154::run($t170, 0, $t171);
$t172 = __loadI32($l2 + 32);
$t173 = __loadI64($l2 + 40);
$t174 = __loadI64($l2 + 48);
F154::run($t172, $t173, $t174);
__storeI328($l0, 0);
$t175 = __loadI64($l8 + 5016);
__storeI64($l17 + 16, $t175);
$t176 = __loadI64($l8 + 5008);
__storeI64($l17 + 8, $t176);
$t177 = __loadI64($l8 + 5000);
__storeI64($l17, $t177);
__copy($__bloodpdfEngineM, $l14, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
__storeI328($l0 + 112, 1);
break 9;
} while (false);
do {
$t178 = __loadI328U($l2 + 102);
$t179 = ($t178 !== 6);
if ($t179) { break 1; }
$t180 = $l5 & 1;
if ($t180) { break 1; }
$l11 = __add64($l27, 1);
$t181 = __loadI32($l8 + 5024);
$l7 = ($t181 + 102) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = __add64($l11, -1);
$t182 = ($l11 === 0);
if ($t182) { break 2; }
$t183 = __loadI328U($l7);
$l5 = $t183;
$l7 = ($l7 + 104) & 0xFFFFFFFF;
$t184 = ($l5 + 4294967288) & 0xFFFFFFFF;
if ($t184 === 0) { break 3; } elseif ($t184 === 1) { continue 1; } elseif ($t184 === 2) { break 3; } else { continue 1; }
}
} while (false);
F78::run($l8, 0, 0, 0, 104, __add64($l13, $l27), 0, 3862193907);
__storeI64($l8 + 896, 0);
__storeI32($l8 + 892, 0);
$t185 = __loadI64($l8 + 16);
__storeI64($l8 + 904, $t185);
$t186 = __loadI64($l8);
__storeI6432($l8 + 888, $t186);
F592::run(($l8 + 888) & 0xFFFFFFFF, ($l8 + 5024) & 0xFFFFFFFF);
F592::run(($l8 + 888) & 0xFFFFFFFF, ($l8 + 5000) & 0xFFFFFFFF);
$t187 = __loadI32($l2 + 32);
$t188 = __loadI64($l2 + 40);
$t189 = __loadI64($l2 + 48);
F154::run($t187, $t188, $t189);
__storeI328($l0, 0);
$t190 = __loadI64($l8 + 904);
__storeI64($l17 + 16, $t190);
$t191 = __loadI64($l8 + 896);
__storeI64($l17 + 8, $t191);
$t192 = __loadI64($l8 + 888);
__storeI64($l17, $t192);
__copy($__bloodpdfEngineM, $l14, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
__storeI328($l0 + 112, 1);
break 9;
} while (false);
do {
$t193 = ($l18 === 0);
if ($t193) { break 1; }
$t194 = F152::run($l32 + $l10, $l3);
$l10 = $t194;
} while (false);
$t195 = __loadF64($l2 + 16);
__storeF64($l8 + 872, $t195);
$t196 = __loadF64($l2 + 8);
$l4 = $t196;
__storeF64($l8 + 864, $l4);
$t197 = __loadF64($l2);
__storeF64($l8 + 856, $t197);
__storeF64($l8 + 880, $l10);
$l3 = 0.0;
$t198 = F152::run(0.0, ($l10 - $l34) - $l33);
__storeF64($l8 + 848, $t198);
__storeF64($l8 + 832, $l34 + $l4);
$t199 = __loadF64($l8 + 5168);
$l28 = $t199;
__storeF64($l8 + 840, $l28);
$t200 = __loadF64($l8 + 5152);
$l29 = $t200;
__storeF64($l8 + 824, $l29);
F598::run(($l8 + 720) & 0xFFFFFFFF, $l2, ($l8 + 856) & 0xFFFFFFFF, ($l8 + 824) & 0xFFFFFFFF, 1, 0, ($l8 + 5024) & 0xFFFFFFFF, $l23, $l31, $l24);
$t201 = __loadI32($l2 + 96);
__storeI32($l8 + 816, $t201);
$t202 = __loadI3216U($l2 + 100);
__storeI3216($l8 + 820, $t202);
do {
$t203 = __loadI32($l2 + 92);
$l7 = $t203;
$t204 = ($l7 === 4294967295);
if ($t204) { break 1; }
$t205 = __loadI64($l1 + 6312);
$l11 = $t205;
$t206 = !__ltu64($l7, $l11);
if ($t206) { break 1; }
$t207 = __loadI32($l24);
$l5 = $t207;
$t208 = __loadI64((((($l5 + (__mul32($l7, 696))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF));
$t209 = ($t208 === 0);
if ($t209) { break 1; }
do {
$t210 = __loadI64($l1 + 6320);
$t211 = ($t210 !== 0);
if ($t211) { break 1; }
__storeI64($l8 + 40, 0);
__storeI64($l8 + 32, $l11);
__storeI32($l8 + 28, 0);
__storeI32($l8 + 24, $l5);
F148::run(($l8 + 24) & 0xFFFFFFFF, $l11, $l11, 3862193907);
$t212 = __loadI32($l8 + 24);
$l5 = $t212;
$t213 = __loadI64($l8 + 32);
$l11 = $t213;
$t214 = __loadI64($l8 + 40);
__storeI64($l1 + 6320, $t214);
__storeI64($l1 + 6312, $l11);
__storeI32($l1 + 6308, 0);
__storeI32($l1 + 6304, $l5);
} while (false);
$l7 = ($l5 + (__mul32($l7, 696))) & 0xFFFFFFFF;
$l5 = ($l7 + 240) & 0xFFFFFFFF;
$t215 = __loadI64($l5);
$l11 = $t215;
__storeI64($l5, 0);
$l5 = ($l7 + 248) & 0xFFFFFFFF;
$t216 = __loadI64($l5);
$l27 = $t216;
__storeI64($l5, 0);
$l7 = ($l7 + 256) & 0xFFFFFFFF;
$t217 = __loadI64($l7);
$l36 = $t217;
__storeI64($l7, 0);
__storeI64($l8 + 712, $l36);
__storeI64($l8 + 704, $l27);
__storeI64($l8 + 696, $l11);
$t218 = F147::run(($l8 + 720) & 0xFFFFFFFF, $l24);
$l11 = $t218;
$t219 = __loadI64($l1 + 6312);
$l27 = $t219;
$t220 = !__ltu64($l11, $l27);
if ($t220) { break 5; }
$t221 = __loadI32($l1 + 6304);
$l7 = $t221;
do {
$t222 = __loadI64($l1 + 6320);
$t223 = ($t222 !== 0);
if ($t223) { break 1; }
__storeI64($l8 + 40, 0);
__storeI64($l8 + 32, $l27);
__storeI32($l8 + 28, 0);
__storeI32($l8 + 24, $l7);
F148::run(($l8 + 24) & 0xFFFFFFFF, $l27, $l27, 3862193907);
$t224 = __loadI32($l8 + 24);
$l7 = $t224;
$t225 = __loadI64($l8 + 32);
$l27 = $t225;
$t226 = __loadI64($l8 + 40);
__storeI64($l1 + 6320, $t226);
__storeI64($l1 + 6312, $l27);
__storeI32($l1 + 6308, 0);
__storeI32($l1 + 6304, $l7);
} while (false);
$l7 = ($l7 + (__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l5 = ($l7 + 240) & 0xFFFFFFFF;
$t227 = __loadI32($l5);
$l6 = ($l7 + 248) & 0xFFFFFFFF;
$t228 = __loadI64($l6);
$l7 = ($l7 + 256) & 0xFFFFFFFF;
$t229 = __loadI64($l7);
F352::run($t227, $t228, $t229);
$t230 = __loadI64($l8 + 712);
__storeI64($l7, $t230);
$t231 = __loadI64($l8 + 704);
__storeI64($l6, $t231);
$t232 = __loadI64($l8 + 696);
__storeI64($l5, $t232);
} while (false);
$t233 = __loadF64($l2 + 8);
$l4 = $t233;
$t234 = __loadI32($l8 + 5000);
$l5 = $t234;
do {
$t235 = $l12 & 1;
if ($t235) { break 1; }
$t236 = __loadI64($l1 + 5968);
$t237 = __loadI32($l5 + 88);
$l7 = $t237;
$t238 = !__ltu64($l7, $t236);
if ($t238) { break 6; }
$t239 = __loadI32($l1 + 5960);
$t240 = __loadF64((($t239 + (__mul32($l7, 96))) & 0xFFFFFFFF));
$t241 = F152::run(0.0, $t240);
$l3 = $t241;
} while (false);
$l30 = ($l18) ? $l34 : (0.0);
$l19 = $l30 + $l4;
$t242 = __loadF64($l5 + 8);
$l10 = ($l19 + $l3) - $t242;
$l4 = $l10;
do {
$t243 = (($l48 & 1) === 0);
if ($t243) { break 1; }
$t244 = __loadF64($l5 + 24);
$l4 = ($l19 + $t244) - $l49;
} while (false);
$l7 = ($l1 + 5584) & 0xFFFFFFFF;
$l11 = 0;
$l1 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t245 = ($l13 === $l11);
if ($t245) { break 2; }
do {
$l3 = (($l11 === 0)) ? $l10 : $l4;
$t246 = (((int)(((\abs($l3)) > (0.001)))) === 0);
if ($t246) { break 1; }
$t247 = !__ltu64($l11, $l13);
if ($t247) { break 9; }
F558::run($l1, 0.0, $l3, $l7, $l24);
} while (false);
$l11 = __add64($l11, 1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l1 = ($l5 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t248 = __loadF64((($l1 + 4294967216) & 0xFFFFFFFF));
$l3 = $t248;
$t249 = __loadF64((($l1 + 4294967200) & 0xFFFFFFFF));
$l4 = $t249;
__storeF64($l8 + 648, $l28);
__storeF64($l8 + 640, $l19);
__storeF64($l8 + 632, $l29);
$t250 = __loadF64($l2 + 16);
__storeF64($l8 + 680, $t250);
$t251 = __loadF64($l2 + 8);
__storeF64($l8 + 672, $t251);
$t252 = __loadF64($l2);
__storeF64($l8 + 664, $t252);
$t253 = F152::run(0.0, ($l4 + $l3) - $l19);
$l3 = $l38 + $t253;
__storeF64($l8 + 656, $l3);
__storeF64($l8 + 688, $l32 + ($l30 + $l3));
F598::run(($l8 + 528) & 0xFFFFFFFF, $l2, ($l8 + 664) & 0xFFFFFFFF, ($l8 + 632) & 0xFFFFFFFF, 0, 1, ($l8 + 5000) & 0xFFFFFFFF, $l23, $l31, $l24);
$t254 = __loadI32($l2 + 32);
$t255 = __loadI64($l2 + 40);
$t256 = __loadI64($l2 + 48);
F154::run($t254, $t255, $t256);
__storeI64($l17 + 16, 0);
__storeI64($l17 + 8, 0);
__storeI64($l17, 0);
__copy($__bloodpdfEngineM, $l9, ($l8 + 720) & 0xFFFFFFFF, 104);
__storeI328($l0 + 112, 1);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l14, ($l8 + 528) & 0xFFFFFFFF, 104);
break 8;
} while (false);
F48::run(1931096953, 427);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1931096953, 527);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1931096953, 523);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1931096953, 1070);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1931096953, 1094);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1931096953, 1149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, 0);
__copy($__bloodpdfEngineM, $l14, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
__storeI328($l0 + 112, 1);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 5968) & 0xFFFFFFFF;
}
}
