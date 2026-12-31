<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F147 {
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
$l6 = ($__bloodpdfEngineG0 - 752) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = ($l1 + 1360) & 0xFFFFFFFF;
$l8 = ((($l6 + 504) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t0 = __loadI32($l1 + 3248);
$l9 = $t0;
$l10 = 309776;
$l11 = (($l6 + 728) & 0xFFFFFFFF);
$l12 = (($l6 + 704) & 0xFFFFFFFF);
$l13 = (($l6 + 680) & 0xFFFFFFFF);
$l14 = (($l6 + 632) & 0xFFFFFFFF);
$l15 = (($l6 + 656) & 0xFFFFFFFF);
$l16 = (($l6 + 608) & 0xFFFFFFFF);
$l17 = (($l6 + 584) & 0xFFFFFFFF);
$l18 = (($l6 + 560) & 0xFFFFFFFF);
$l19 = ($l1 + 3228) & 0xFFFFFFFF;
$l20 = ($l1 + 3236) & 0xFFFFFFFF;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = $l24;
$l26 = $l23;
$l27 = $l22;
$l28 = $l10;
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
$t1 = ($l21 === $l4);
if ($t1) { break 1; }
$l29 = ($l21 & 0xFFFFFFFF);
$l30 = __add64($l21, 1);
$l21 = $l30;
$l10 = $l28;
$l22 = $l27;
$l23 = $l26;
$l24 = $l25;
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
$l31 = ($l3 + (__mul32($l29, 112))) & 0xFFFFFFFF;
$t2 = __loadI328U($l31);
$t3 = $t2;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 4; } elseif ($t3 === 2) { break 4; } elseif ($t3 === 3) { break 2; } elseif ($t3 === 4) { continue 21; } elseif ($t3 === 5) { break 5; } elseif ($t3 === 6) { break 3; } elseif ($t3 === 7) { break 6; } elseif ($t3 === 8) { break 7; } elseif ($t3 === 9) { break 8; } elseif ($t3 === 10) { break 9; } elseif ($t3 === 11) { continue 21; } elseif ($t3 === 12) { continue 21; } elseif ($t3 === 13) { continue 21; } elseif ($t3 === 14) { continue 21; } elseif ($t3 === 15) { continue 21; } else { break 1; }
} while (false);
$t4 = __loadI32($l31 + 8);
$t5 = __loadI64($l31 + 24);
$l32 = $t5;
$l29 = (int)(($l32 < -6917529027641081856));
$l33 = ($l29) ? (($l31 + 8) & 0xFFFFFFFF) : $t4;
$l21 = $l30;
$l10 = $l28;
$l22 = $l27;
$l23 = $l26;
$l24 = $l25;
$t6 = __loadI64($l31 + 16);
$l32 = ($l29) ? ((__shru64($l32, 56)) & 31) : $t6;
$t7 = ($l32 === 0);
if ($t7) { continue 20; }
do {
$t8 = ($l28 === 0);
if ($t8) { break 1; }
$t9 = ($l25 < 1);
if ($t9) { break 1; }
$t10 = __ltu64($l25, $l26);
if ($t10) { break 1; }
$t11 = __ltu64((__sub64($l25, $l26)), $l32);
if ($t11) { break 1; }
do {
$l10 = ($l32 & 0xFFFFFFFF);
$t12 = ($l10 === 0);
if ($t12) { break 1; }
__copy($__bloodpdfEngineM, ($l28 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l33, $l10);
} while (false);
$l23 = __add64($l32, $l26);
break 16;
} while (false);
__storeI64($l6 + 744, $l25);
__storeI64($l6 + 736, $l26);
__storeI32($l6 + 732, $l27);
__storeI32($l6 + 728, $l28);
F265::run($l6, $l11, $l33, $l32, 4138039365);
$t13 = __loadI64($l6 + 16);
$l24 = $t13;
$t14 = __loadI64($l6 + 8);
$l23 = $t14;
$t15 = __loadI32($l6 + 4);
$l22 = $t15;
$t16 = __loadI32($l6);
$l10 = $t16;
$l21 = $l30;
continue 20;
} while (false);
F157::run(($l6 + 504) & 0xFFFFFFFF, $l7, $l5, ($l31 + 8) & 0xFFFFFFFF);
$l21 = $l30;
$l10 = $l28;
$l22 = $l27;
$l23 = $l26;
$l24 = $l25;
$t17 = __loadI328U($l6 + 504);
$t18 = ($t17 === 0);
if ($t18) { continue 19; }
$t19 = __loadI64($l8 + 16);
$l23 = $t19;
__storeI64($l6 + 552, $l23);
$t20 = __loadI64($l8 + 8);
$l24 = $t20;
__storeI64($l6 + 544, $l24);
$t21 = __loadI64($l8);
$l21 = $t21;
__storeI64($l6 + 536, $l21);
$l10 = (int)(($l23 < -6917529027641081856));
$l23 = ($l10) ? ((__shru64($l23, 56)) & 31) : $l24;
$t22 = (((int)(($l23 === 0))) === 0);
if ($t22) { break 17; }
$l10 = $l28;
$l22 = $l27;
$l23 = $l26;
$l24 = $l25;
break 18;
} while (false);
$t23 = __loadI328U($l31 + 56);
$l33 = $t23;
F1106::run(($l6 + 480) & 0xFFFFFFFF, $l1, ($l31 + 8) & 0xFFFFFFFF);
$l34 = ($l31 + 32) & 0xFFFFFFFF;
$l21 = 0;
$l29 = 0;
$t24 = __loadI64($l6 + 488);
$l32 = $t24;
$l10 = $l28;
$l22 = $l27;
$l23 = $l26;
$l24 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t25 = ($l32 === $l21);
if ($t25) { break 1; }
$t26 = ($l21 === 0);
if ($t26) { break 3; }
$t27 = __loadI64($l31 + 48);
$l25 = $t27;
$t28 = __loadI64($l31 + 40);
$l28 = (int)(($l25 < -6917529027641081856));
$l25 = ($l28) ? ((__shru64($l25, 56)) & 31) : $t28;
$t29 = ($l25 === 0);
if ($t29) { break 3; }
$t30 = __loadI32($l31 + 32);
$l28 = ($l28) ? $l34 : $t30;
$t31 = ($l10 === 0);
if ($t31) { break 2; }
$t32 = ($l24 < 1);
if ($t32) { break 2; }
$t33 = __ltu64($l24, $l23);
if ($t33) { break 2; }
$t34 = __ltu64((__sub64($l24, $l23)), $l25);
if ($t34) { break 2; }
do {
$l27 = ($l25 & 0xFFFFFFFF);
$t35 = ($l27 === 0);
if ($t35) { break 1; }
__copy($__bloodpdfEngineM, ($l10 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l28, $l27);
} while (false);
$l23 = __add64($l25, $l23);
break 3;
} while (false);
$l21 = $l30;
$t36 = __loadI64($l6 + 496);
$t37 = ($t36 === 0);
if ($t37) { continue 21; }
$t38 = __loadI6432U($l6 + 480);
F70::run($t38);
$l21 = $l30;
continue 21;
} while (false);
__storeI64($l6 + 672, $l24);
__storeI64($l6 + 664, $l23);
__storeI32($l6 + 660, $l22);
__storeI32($l6 + 656, $l10);
F265::run(($l6 + 144) & 0xFFFFFFFF, $l15, $l28, $l25, 4138039365);
$t39 = __loadI64($l6 + 160);
$l24 = $t39;
$t40 = __loadI64($l6 + 152);
$l23 = $t40;
$t41 = __loadI32($l6 + 148);
$l22 = $t41;
$t42 = __loadI32($l6 + 144);
$l10 = $t42;
} while (false);
$t43 = __loadI32($l6 + 480);
$t44 = __loadI32((($t43 + $l29) & 0xFFFFFFFF));
F764::run(($l6 + 120) & 0xFFFFFFFF, $l33, $t44);
$t45 = __loadI64($l6 + 136);
$l25 = $t45;
__storeI64($l6 + 424, $l25);
$t46 = __loadI64($l6 + 128);
$l26 = $t46;
__storeI64($l6 + 416, $l26);
$t47 = __loadI32($l6 + 124);
$l27 = $t47;
__storeI32($l6 + 412, $l27);
$t48 = __loadI32($l6 + 120);
$l28 = $t48;
__storeI32($l6 + 408, $l28);
do {
do {
$t49 = ((int)(($l24 !== (PHP_INT_MIN)))) & ((int)((($l24 | $l23) !== 0)));
if ($t49) { break 1; }
$t50 = !__ltu64($l25, -6917529027641081856);
if ($t50) { break 1; }
$l10 = $l28;
$l22 = $l27;
$l23 = $l26;
$l24 = $l25;
break 2;
} while (false);
do {
$l27 = (int)(($l25 < -6917529027641081856));
$l26 = ($l27) ? ((__shru64($l25, 56)) & 31) : $l26;
$t51 = ($l26 === 0);
if ($t51) { break 1; }
$l28 = ($l27) ? (($l6 + 408) & 0xFFFFFFFF) : $l28;
do {
$t52 = ($l10 === 0);
if ($t52) { break 1; }
$t53 = ($l24 < 1);
if ($t53) { break 1; }
$t54 = __ltu64($l24, $l23);
if ($t54) { break 1; }
$t55 = __ltu64((__sub64($l24, $l23)), $l26);
if ($t55) { break 1; }
do {
$l27 = ($l26 & 0xFFFFFFFF);
$t56 = ($l27 === 0);
if ($t56) { break 1; }
__copy($__bloodpdfEngineM, ($l10 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l28, $l27);
} while (false);
$l23 = __add64($l26, $l23);
break 2;
} while (false);
__storeI64($l6 + 648, $l24);
__storeI64($l6 + 640, $l23);
__storeI32($l6 + 636, $l22);
__storeI32($l6 + 632, $l10);
F265::run(($l6 + 96) & 0xFFFFFFFF, $l14, $l28, $l26, 4138039365);
$t57 = __loadI64($l6 + 112);
$l24 = $t57;
$t58 = __loadI64($l6 + 104);
$l23 = $t58;
$t59 = __loadI32($l6 + 100);
$l22 = $t59;
$t60 = __loadI32($l6 + 96);
$l10 = $t60;
} while (false);
$t61 = ($l25 < 1);
if ($t61) { break 1; }
$t62 = __loadI64($l6 + 424);
$t63 = ($t62 < 1);
if ($t63) { break 1; }
F61::run(($l6 + 408) & 0xFFFFFFFF);
} while (false);
$l21 = __add64($l21, 1);
$l29 = ($l29 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1114::run(($l6 + 312) & 0xFFFFFFFF, $l31);
$t64 = __loadI64($l6 + 328);
$l23 = $t64;
__storeI64($l6 + 472, $l23);
$t65 = __loadI64($l6 + 320);
__storeI64($l6 + 464, $t65);
$t66 = __loadI64($l6 + 312);
__storeI64($l6 + 456, $t66);
$t67 = __loadI64($l19);
$t68 = __loadI32($l20);
$t69 = F1105::run($t67, $t68, ($l6 + 456) & 0xFFFFFFFF);
$l32 = $t69;
do {
$t70 = ($l23 < 1);
if ($t70) { break 1; }
F61::run(($l6 + 456) & 0xFFFFFFFF);
} while (false);
$l21 = $l30;
$l10 = $l28;
$l22 = $l27;
$l23 = $l26;
$l24 = $l25;
$t71 = (($l32 & 255) !== 1);
if ($t71) { continue 17; }
F1119::run(($l6 + 288) & 0xFFFFFFFF, ((__shru64($l32, 32)) & 0xFFFFFFFF));
$t72 = __loadI64($l6 + 304);
$l32 = $t72;
__storeI64($l6 + 352, $l32);
$t73 = __loadI64($l6 + 296);
$l23 = $t73;
__storeI64($l6 + 344, $l23);
$t74 = __loadI32($l6 + 292);
$l22 = $t74;
__storeI32($l6 + 340, $l22);
$t75 = __loadI32($l6 + 288);
$l10 = $t75;
__storeI32($l6 + 336, $l10);
$t76 = ((int)(($l25 !== (PHP_INT_MIN)))) & ((int)((($l25 | $l26) !== 0)));
if ($t76) { break 8; }
$l21 = $l30;
$l24 = $l32;
$t77 = __ltu64($l32, -6917529027641081856);
if ($t77) { continue 17; }
break 8;
} while (false);
$t78 = __loadI328U($l31 + 32);
$t79 = F1104::run($l1, ($l31 + 8) & 0xFFFFFFFF);
F764::run(($l6 + 72) & 0xFFFFFFFF, $t78, $t79);
$t80 = __loadI64($l6 + 88);
$l32 = $t80;
__storeI64($l6 + 448, $l32);
$t81 = __loadI64($l6 + 80);
$l23 = $t81;
__storeI64($l6 + 440, $l23);
$t82 = __loadI32($l6 + 76);
$l22 = $t82;
__storeI32($l6 + 436, $l22);
$t83 = __loadI32($l6 + 72);
$l10 = $t83;
__storeI32($l6 + 432, $l10);
$t84 = ((int)(($l25 !== (PHP_INT_MIN)))) & ((int)((($l25 | $l26) !== 0)));
if ($t84) { break 13; }
$l21 = $l30;
$l24 = $l32;
$t85 = __ltu64($l32, -6917529027641081856);
if ($t85) { continue 16; }
break 13;
} while (false);
F1120::run(($l6 + 192) & 0xFFFFFFFF, $l2, $l9, 1);
$t86 = __loadI64($l6 + 208);
$l24 = $t86;
__storeI64($l6 + 400, $l24);
$t87 = __loadI64($l6 + 200);
$l23 = $t87;
__storeI64($l6 + 392, $l23);
$t88 = __loadI32($l6 + 196);
$l29 = $t88;
__storeI32($l6 + 388, $l29);
$t89 = __loadI32($l6 + 192);
$l10 = $t89;
__storeI32($l6 + 384, $l10);
$t90 = ((int)(($l25 !== (PHP_INT_MIN)))) & ((int)((($l25 | $l26) !== 0)));
if ($t90) { break 8; }
$t91 = !__ltu64($l24, -6917529027641081856);
if ($t91) { break 8; }
$l28 = $l10;
$l27 = $l29;
$l25 = $l24;
break 9;
} while (false);
$l9 = ($l9 - ((int)(($l9 !== 0)))) & 0xFFFFFFFF;
F1120::run(($l6 + 240) & 0xFFFFFFFF, $l2, $l9, 0);
$t92 = __loadI64($l6 + 256);
$l32 = $t92;
__storeI64($l6 + 376, $l32);
$t93 = __loadI64($l6 + 248);
$l23 = $t93;
__storeI64($l6 + 368, $l23);
$t94 = __loadI32($l6 + 244);
$l22 = $t94;
__storeI32($l6 + 364, $l22);
$t95 = __loadI32($l6 + 240);
$l10 = $t95;
__storeI32($l6 + 360, $l10);
$t96 = ((int)(($l25 !== (PHP_INT_MIN)))) & ((int)((($l25 | $l26) !== 0)));
if ($t96) { break 6; }
$l21 = $l30;
$l24 = $l32;
$t97 = __ltu64($l32, -6917529027641081856);
if ($t97) { continue 14; }
break 6;
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t98 = $l9;
if ($t98) { break 2; }
F38::run(2069019682, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l9 - ((int)(($l9 !== 0)))) & 0xFFFFFFFF;
} while (false);
$l21 = $l30;
$l10 = $l28;
$l22 = $l27;
$l23 = $l26;
$l24 = $l25;
continue 11;
} while (false);
__storeI64($l0 + 16, $l25);
__storeI64($l0 + 8, $l26);
__storeI32($l0 + 4, $l27);
__storeI32($l0, $l28);
$__bloodpdfEngineG0 = ($l6 + 752) & 0xFFFFFFFF;
return;
} while (false);
do {
do {
$l29 = (int)(($l32 < -6917529027641081856));
$l23 = ($l29) ? ((__shru64($l32, 56)) & 31) : $l23;
$t99 = (((int)(($l23 === 0))) === 0);
if ($t99) { break 1; }
$l10 = $l28;
$l22 = $l27;
$l23 = $l26;
$l24 = $l25;
break 2;
} while (false);
$l10 = ($l29) ? (($l6 + 336) & 0xFFFFFFFF) : $l10;
do {
$t100 = ($l28 === 0);
if ($t100) { break 1; }
$t101 = ($l25 < 1);
if ($t101) { break 1; }
$t102 = __ltu64($l25, $l26);
if ($t102) { break 1; }
$t103 = __ltu64((__sub64($l25, $l26)), $l23);
if ($t103) { break 1; }
do {
$l29 = ($l23 & 0xFFFFFFFF);
$t104 = ($l29 === 0);
if ($t104) { break 1; }
__copy($__bloodpdfEngineM, ($l28 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l10, $l29);
} while (false);
$l23 = __add64($l23, $l26);
$l10 = $l28;
$l22 = $l27;
$l24 = $l25;
break 2;
} while (false);
__storeI64($l6 + 576, $l25);
__storeI64($l6 + 568, $l26);
__storeI32($l6 + 564, $l27);
__storeI32($l6 + 560, $l28);
F265::run(($l6 + 264) & 0xFFFFFFFF, $l18, $l10, $l23, 4138039365);
$t105 = __loadI64($l6 + 280);
$l24 = $t105;
$t106 = __loadI64($l6 + 272);
$l23 = $t106;
$t107 = __loadI32($l6 + 268);
$l22 = $t107;
$t108 = __loadI32($l6 + 264);
$l10 = $t108;
} while (false);
$l21 = $l30;
$t109 = ($l32 < 1);
if ($t109) { continue 9; }
$l21 = $l30;
$t110 = __loadI64($l6 + 352);
$t111 = ($t110 < 1);
if ($t111) { continue 9; }
F61::run(($l6 + 336) & 0xFFFFFFFF);
$l21 = $l30;
continue 9;
} while (false);
do {
do {
$l29 = (int)(($l32 < -6917529027641081856));
$l23 = ($l29) ? ((__shru64($l32, 56)) & 31) : $l23;
$t112 = (((int)(($l23 === 0))) === 0);
if ($t112) { break 1; }
$l10 = $l28;
$l22 = $l27;
$l23 = $l26;
$l24 = $l25;
break 2;
} while (false);
$l10 = ($l29) ? (($l6 + 360) & 0xFFFFFFFF) : $l10;
do {
$t113 = ($l28 === 0);
if ($t113) { break 1; }
$t114 = ($l25 < 1);
if ($t114) { break 1; }
$t115 = __ltu64($l25, $l26);
if ($t115) { break 1; }
$t116 = __ltu64((__sub64($l25, $l26)), $l23);
if ($t116) { break 1; }
do {
$l29 = ($l23 & 0xFFFFFFFF);
$t117 = ($l29 === 0);
if ($t117) { break 1; }
__copy($__bloodpdfEngineM, ($l28 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l10, $l29);
} while (false);
$l23 = __add64($l23, $l26);
$l10 = $l28;
$l22 = $l27;
$l24 = $l25;
break 2;
} while (false);
__storeI64($l6 + 600, $l25);
__storeI64($l6 + 592, $l26);
__storeI32($l6 + 588, $l27);
__storeI32($l6 + 584, $l28);
F265::run(($l6 + 216) & 0xFFFFFFFF, $l17, $l10, $l23, 4138039365);
$t118 = __loadI64($l6 + 232);
$l24 = $t118;
$t119 = __loadI64($l6 + 224);
$l23 = $t119;
$t120 = __loadI32($l6 + 220);
$l22 = $t120;
$t121 = __loadI32($l6 + 216);
$l10 = $t121;
} while (false);
$l21 = $l30;
$t122 = ($l32 < 1);
if ($t122) { continue 8; }
$l21 = $l30;
$t123 = __loadI64($l6 + 376);
$t124 = ($t123 < 1);
if ($t124) { continue 8; }
F61::run(($l6 + 360) & 0xFFFFFFFF);
$l21 = $l30;
continue 8;
} while (false);
do {
do {
$l29 = (int)(($l24 < -6917529027641081856));
$l23 = ($l29) ? ((__shru64($l24, 56)) & 31) : $l23;
$t125 = (((int)(($l23 === 0))) === 0);
if ($t125) { break 1; }
$l23 = $l26;
break 2;
} while (false);
$l10 = ($l29) ? (($l6 + 384) & 0xFFFFFFFF) : $l10;
do {
$t126 = ($l28 === 0);
if ($t126) { break 1; }
$t127 = ($l25 < 1);
if ($t127) { break 1; }
$t128 = __ltu64($l25, $l26);
if ($t128) { break 1; }
$t129 = __ltu64((__sub64($l25, $l26)), $l23);
if ($t129) { break 1; }
do {
$l29 = ($l23 & 0xFFFFFFFF);
$t130 = ($l29 === 0);
if ($t130) { break 1; }
__copy($__bloodpdfEngineM, ($l28 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l10, $l29);
} while (false);
$l23 = __add64($l23, $l26);
break 2;
} while (false);
__storeI64($l6 + 624, $l25);
__storeI64($l6 + 616, $l26);
__storeI32($l6 + 612, $l27);
__storeI32($l6 + 608, $l28);
F265::run(($l6 + 168) & 0xFFFFFFFF, $l16, $l10, $l23, 4138039365);
$t131 = __loadI64($l6 + 184);
$l25 = $t131;
$t132 = __loadI64($l6 + 176);
$l23 = $t132;
$t133 = __loadI32($l6 + 172);
$l27 = $t133;
$t134 = __loadI32($l6 + 168);
$l28 = $t134;
} while (false);
$t135 = ($l24 < 1);
if ($t135) { break 1; }
$t136 = __loadI64($l6 + 400);
$t137 = ($t136 < 1);
if ($t137) { break 1; }
F61::run(($l6 + 384) & 0xFFFFFFFF);
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t138 = ($l9 === 0);
if ($t138) { break 2; }
} while (false);
$l21 = $l30;
$l10 = $l28;
$l22 = $l27;
$l24 = $l25;
continue 5;
} while (false);
F38::run(2069019682, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$l29 = (int)(($l32 < -6917529027641081856));
$l23 = ($l29) ? ((__shru64($l32, 56)) & 31) : $l23;
$t139 = (((int)(($l23 === 0))) === 0);
if ($t139) { break 1; }
$l10 = $l28;
$l22 = $l27;
$l23 = $l26;
$l24 = $l25;
break 2;
} while (false);
$l10 = ($l29) ? (($l6 + 432) & 0xFFFFFFFF) : $l10;
do {
$t140 = ($l28 === 0);
if ($t140) { break 1; }
$t141 = ($l25 < 1);
if ($t141) { break 1; }
$t142 = __ltu64($l25, $l26);
if ($t142) { break 1; }
$t143 = __ltu64((__sub64($l25, $l26)), $l23);
if ($t143) { break 1; }
do {
$l29 = ($l23 & 0xFFFFFFFF);
$t144 = ($l29 === 0);
if ($t144) { break 1; }
__copy($__bloodpdfEngineM, ($l28 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l10, $l29);
} while (false);
$l23 = __add64($l23, $l26);
$l10 = $l28;
$l22 = $l27;
$l24 = $l25;
break 2;
} while (false);
__storeI64($l6 + 696, $l25);
__storeI64($l6 + 688, $l26);
__storeI32($l6 + 684, $l27);
__storeI32($l6 + 680, $l28);
F265::run(($l6 + 48) & 0xFFFFFFFF, $l13, $l10, $l23, 4138039365);
$t145 = __loadI64($l6 + 64);
$l24 = $t145;
$t146 = __loadI64($l6 + 56);
$l23 = $t146;
$t147 = __loadI32($l6 + 52);
$l22 = $t147;
$t148 = __loadI32($l6 + 48);
$l10 = $t148;
} while (false);
$l21 = $l30;
$t149 = ($l32 < 1);
if ($t149) { continue 3; }
$l21 = $l30;
$t150 = __loadI64($l6 + 448);
$t151 = ($t150 < 1);
if ($t151) { continue 3; }
F61::run(($l6 + 432) & 0xFFFFFFFF);
$l21 = $l30;
continue 3;
} while (false);
$l10 = ($l10) ? (($l6 + 536) & 0xFFFFFFFF) : (($l21 & 0xFFFFFFFF));
do {
$t152 = ($l28 === 0);
if ($t152) { break 1; }
$t153 = ($l25 < 1);
if ($t153) { break 1; }
$t154 = __ltu64($l25, $l26);
if ($t154) { break 1; }
$t155 = __ltu64((__sub64($l25, $l26)), $l23);
if ($t155) { break 1; }
do {
$l29 = ($l23 & 0xFFFFFFFF);
$t156 = ($l29 === 0);
if ($t156) { break 1; }
__copy($__bloodpdfEngineM, ($l28 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l10, $l29);
} while (false);
$l23 = __add64($l23, $l26);
$l10 = $l28;
$l22 = $l27;
$l24 = $l25;
break 2;
} while (false);
__storeI64($l6 + 720, $l25);
__storeI64($l6 + 712, $l26);
__storeI32($l6 + 708, $l27);
__storeI32($l6 + 704, $l28);
F265::run(($l6 + 24) & 0xFFFFFFFF, $l12, $l10, $l23, 4138039365);
$t157 = __loadI64($l6 + 40);
$l24 = $t157;
$t158 = __loadI64($l6 + 32);
$l23 = $t158;
$t159 = __loadI32($l6 + 28);
$l22 = $t159;
$t160 = __loadI32($l6 + 24);
$l10 = $t160;
} while (false);
$l21 = $l30;
$t161 = __loadI64($l6 + 552);
$t162 = ($t161 < 1);
if ($t162) { continue 1; }
F61::run(($l6 + 536) & 0xFFFFFFFF);
$l21 = $l30;
continue 1;
}
}
}
