<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1122 {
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
$l6 = ($__bloodpdfEngineG0 - 640) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = ($l1 + 1360) & 0xFFFFFFFF;
$l8 = ((($l6 + 416) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t0 = __loadI32($l1 + 3248);
$l9 = $t0;
$l10 = 309776;
$l11 = (($l6 + 616) & 0xFFFFFFFF);
$l12 = (($l6 + 592) & 0xFFFFFFFF);
$l13 = (($l6 + 568) & 0xFFFFFFFF);
$l14 = (($l6 + 520) & 0xFFFFFFFF);
$l15 = (($l6 + 544) & 0xFFFFFFFF);
$l16 = (($l6 + 496) & 0xFFFFFFFF);
$l17 = (($l6 + 472) & 0xFFFFFFFF);
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = $l21;
$l23 = $l20;
$l24 = $l19;
$l25 = $l10;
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
$t1 = ($l18 === $l4);
if ($t1) { break 1; }
$l26 = ($l18 & 0xFFFFFFFF);
$l18 = __add64($l18, 1);
$l10 = $l25;
$l19 = $l24;
$l20 = $l23;
$l21 = $l22;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l26 = ($l3 + (__mul32($l26, 112))) & 0xFFFFFFFF;
$t2 = __loadI328U($l26);
$t3 = $t2;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { continue 21; } elseif ($t3 === 2) { continue 21; } elseif ($t3 === 3) { break 2; } elseif ($t3 === 4) { continue 21; } elseif ($t3 === 5) { break 4; } elseif ($t3 === 6) { break 3; } elseif ($t3 === 7) { break 5; } elseif ($t3 === 8) { break 6; } elseif ($t3 === 9) { break 7; } elseif ($t3 === 10) { break 8; } else { continue 21; }
} while (false);
$t4 = __loadI32($l26 + 8);
$t5 = __loadI64($l26 + 24);
$l27 = $t5;
$l28 = (int)(($l27 < -6917529027641081856));
$l29 = ($l28) ? (($l26 + 8) & 0xFFFFFFFF) : $t4;
$l10 = $l25;
$l19 = $l24;
$l20 = $l23;
$l21 = $l22;
$t6 = __loadI64($l26 + 16);
$l27 = ($l28) ? ((__shru64($l27, 56)) & 31) : $t6;
$t7 = ($l27 === 0);
if ($t7) { continue 20; }
do {
$t8 = ($l25 === 0);
if ($t8) { break 1; }
$t9 = ($l22 < 1);
if ($t9) { break 1; }
$t10 = __ltu64($l22, $l23);
if ($t10) { break 1; }
$t11 = __ltu64((__sub64($l22, $l23)), $l27);
if ($t11) { break 1; }
do {
$l10 = ($l27 & 0xFFFFFFFF);
$t12 = ($l10 === 0);
if ($t12) { break 1; }
__copy($__bloodpdfEngineM, ($l25 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l29, $l10);
} while (false);
$l20 = __add64($l27, $l23);
break 14;
} while (false);
__storeI64($l6 + 632, $l22);
__storeI64($l6 + 624, $l23);
__storeI32($l6 + 620, $l24);
__storeI32($l6 + 616, $l25);
F265::run(($l6 + 8) & 0xFFFFFFFF, $l11, $l29, $l27, 1853334577);
$t13 = __loadI64($l6 + 24);
$l21 = $t13;
$t14 = __loadI64($l6 + 16);
$l20 = $t14;
$t15 = __loadI32($l6 + 12);
$l19 = $t15;
$t16 = __loadI32($l6 + 8);
$l10 = $t16;
continue 20;
} while (false);
F157::run(($l6 + 416) & 0xFFFFFFFF, $l7, $l5, ($l26 + 8) & 0xFFFFFFFF);
$l10 = $l25;
$l19 = $l24;
$l20 = $l23;
$l21 = $l22;
$t17 = __loadI328U($l6 + 416);
$t18 = ($t17 === 0);
if ($t18) { continue 19; }
$t19 = __loadI64($l8 + 16);
$l20 = $t19;
__storeI64($l6 + 464, $l20);
$t20 = __loadI64($l8 + 8);
$l21 = $t20;
__storeI64($l6 + 456, $l21);
$t21 = __loadI64($l8);
$l27 = $t21;
__storeI64($l6 + 448, $l27);
$l10 = (int)(($l20 < -6917529027641081856));
$l20 = ($l10) ? ((__shru64($l20, 56)) & 31) : $l21;
$t22 = (((int)(($l20 === 0))) === 0);
if ($t22) { break 17; }
$l10 = $l25;
$l19 = $l24;
$l20 = $l23;
$l21 = $l22;
break 18;
} while (false);
$t23 = __loadI328U($l26 + 56);
$l29 = $t23;
F1118::run(($l6 + 368) & 0xFFFFFFFF, $l7, $l1, $l5, ($l26 + 8) & 0xFFFFFFFF);
$l30 = ($l26 + 32) & 0xFFFFFFFF;
$l27 = 0;
$l28 = 0;
$t24 = __loadI64($l6 + 376);
$l31 = $t24;
$l10 = $l25;
$l19 = $l24;
$l20 = $l23;
$l21 = $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t25 = ($l31 === $l27);
if ($t25) { break 1; }
$t26 = ($l27 === 0);
if ($t26) { break 3; }
$t27 = __loadI64($l26 + 48);
$l22 = $t27;
$t28 = __loadI64($l26 + 40);
$l25 = (int)(($l22 < -6917529027641081856));
$l22 = ($l25) ? ((__shru64($l22, 56)) & 31) : $t28;
$t29 = ($l22 === 0);
if ($t29) { break 3; }
$t30 = __loadI32($l26 + 32);
$l25 = ($l25) ? $l30 : $t30;
$t31 = ($l10 === 0);
if ($t31) { break 2; }
$t32 = ($l21 < 1);
if ($t32) { break 2; }
$t33 = __ltu64($l21, $l20);
if ($t33) { break 2; }
$t34 = __ltu64((__sub64($l21, $l20)), $l22);
if ($t34) { break 2; }
do {
$l24 = ($l22 & 0xFFFFFFFF);
$t35 = ($l24 === 0);
if ($t35) { break 1; }
__copy($__bloodpdfEngineM, ($l10 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l25, $l24);
} while (false);
$l20 = __add64($l22, $l20);
break 3;
} while (false);
$t36 = __loadI64($l6 + 384);
$t37 = ($t36 === 0);
if ($t37) { continue 21; }
$t38 = __loadI6432U($l6 + 368);
F70::run($t38);
continue 21;
} while (false);
__storeI64($l6 + 560, $l21);
__storeI64($l6 + 552, $l20);
__storeI32($l6 + 548, $l19);
__storeI32($l6 + 544, $l10);
F265::run(($l6 + 152) & 0xFFFFFFFF, $l15, $l25, $l22, 1853334577);
$t39 = __loadI64($l6 + 168);
$l21 = $t39;
$t40 = __loadI64($l6 + 160);
$l20 = $t40;
$t41 = __loadI32($l6 + 156);
$l19 = $t41;
$t42 = __loadI32($l6 + 152);
$l10 = $t42;
} while (false);
$t43 = __loadI32($l6 + 368);
$t44 = __loadI32((($t43 + $l28) & 0xFFFFFFFF));
F764::run(($l6 + 128) & 0xFFFFFFFF, $l29, $t44);
$t45 = __loadI64($l6 + 144);
$l22 = $t45;
__storeI64($l6 + 336, $l22);
$t46 = __loadI64($l6 + 136);
$l23 = $t46;
__storeI64($l6 + 328, $l23);
$t47 = __loadI32($l6 + 132);
$l24 = $t47;
__storeI32($l6 + 324, $l24);
$t48 = __loadI32($l6 + 128);
$l25 = $t48;
__storeI32($l6 + 320, $l25);
do {
do {
$t49 = ((int)(($l21 !== (PHP_INT_MIN)))) & ((int)((($l21 | $l20) !== 0)));
if ($t49) { break 1; }
$t50 = !__ltu64($l22, -6917529027641081856);
if ($t50) { break 1; }
$l10 = $l25;
$l19 = $l24;
$l20 = $l23;
$l21 = $l22;
break 2;
} while (false);
do {
$l24 = (int)(($l22 < -6917529027641081856));
$l23 = ($l24) ? ((__shru64($l22, 56)) & 31) : $l23;
$t51 = ($l23 === 0);
if ($t51) { break 1; }
$l25 = ($l24) ? (($l6 + 320) & 0xFFFFFFFF) : $l25;
do {
$t52 = ($l10 === 0);
if ($t52) { break 1; }
$t53 = ($l21 < 1);
if ($t53) { break 1; }
$t54 = __ltu64($l21, $l20);
if ($t54) { break 1; }
$t55 = __ltu64((__sub64($l21, $l20)), $l23);
if ($t55) { break 1; }
do {
$l24 = ($l23 & 0xFFFFFFFF);
$t56 = ($l24 === 0);
if ($t56) { break 1; }
__copy($__bloodpdfEngineM, ($l10 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l25, $l24);
} while (false);
$l20 = __add64($l23, $l20);
break 2;
} while (false);
__storeI64($l6 + 536, $l21);
__storeI64($l6 + 528, $l20);
__storeI32($l6 + 524, $l19);
__storeI32($l6 + 520, $l10);
F265::run(($l6 + 104) & 0xFFFFFFFF, $l14, $l25, $l23, 1853334577);
$t57 = __loadI64($l6 + 120);
$l21 = $t57;
$t58 = __loadI64($l6 + 112);
$l20 = $t58;
$t59 = __loadI32($l6 + 108);
$l19 = $t59;
$t60 = __loadI32($l6 + 104);
$l10 = $t60;
} while (false);
$t61 = ($l22 < 1);
if ($t61) { break 1; }
$t62 = __loadI64($l6 + 336);
$t63 = ($t62 < 1);
if ($t63) { break 1; }
F61::run(($l6 + 320) & 0xFFFFFFFF);
} while (false);
$l27 = __add64($l27, 1);
$l28 = ($l28 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t64 = __loadI328U($l26 + 32);
$l10 = $t64;
F1118::run(($l6 + 392) & 0xFFFFFFFF, $l7, $l1, $l5, ($l26 + 8) & 0xFFFFFFFF);
$t65 = __loadI64($l6 + 400);
$l20 = $t65;
$t66 = ($l20 === 0);
if ($t66) { break 12; }
$t67 = __loadI32($l6 + 392);
$l26 = $t67;
$t68 = __loadI32((((($l26 + (((($l20 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l19 = $t68;
$t69 = __loadI64($l6 + 408);
$t70 = (((int)(($t69 === 0))) === 0);
if ($t70) { break 13; }
break 14;
} while (false);
F1120::run(($l6 + 200) & 0xFFFFFFFF, $l2, $l9, 1);
$t71 = __loadI64($l6 + 216);
$l21 = $t71;
__storeI64($l6 + 312, $l21);
$t72 = __loadI64($l6 + 208);
$l20 = $t72;
__storeI64($l6 + 304, $l20);
$t73 = __loadI32($l6 + 204);
$l19 = $t73;
__storeI32($l6 + 300, $l19);
$t74 = __loadI32($l6 + 200);
$l10 = $t74;
__storeI32($l6 + 296, $l10);
$t75 = ((int)(($l22 !== (PHP_INT_MIN)))) & ((int)((($l22 | $l23) !== 0)));
if ($t75) { break 7; }
$t76 = !__ltu64($l21, -6917529027641081856);
if ($t76) { break 7; }
$l25 = $l10;
$l24 = $l19;
$l22 = $l21;
break 8;
} while (false);
$l9 = ($l9 - ((int)(($l9 !== 0)))) & 0xFFFFFFFF;
F1120::run(($l6 + 248) & 0xFFFFFFFF, $l2, $l9, 0);
$t77 = __loadI64($l6 + 264);
$l27 = $t77;
__storeI64($l6 + 288, $l27);
$t78 = __loadI64($l6 + 256);
$l20 = $t78;
__storeI64($l6 + 280, $l20);
$t79 = __loadI32($l6 + 252);
$l19 = $t79;
__storeI32($l6 + 276, $l19);
$t80 = __loadI32($l6 + 248);
$l10 = $t80;
__storeI32($l6 + 272, $l10);
$t81 = ((int)(($l22 !== (PHP_INT_MIN)))) & ((int)((($l22 | $l23) !== 0)));
if ($t81) { break 5; }
$l21 = $l27;
$t82 = __ltu64($l27, -6917529027641081856);
if ($t82) { continue 15; }
break 5;
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t83 = $l9;
if ($t83) { break 2; }
F38::run(926667288, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l9 - ((int)(($l9 !== 0)))) & 0xFFFFFFFF;
} while (false);
$l10 = $l25;
$l19 = $l24;
$l20 = $l23;
$l21 = $l22;
continue 12;
} while (false);
__storeI64($l0 + 16, $l22);
__storeI64($l0 + 8, $l23);
__storeI32($l0 + 4, $l24);
__storeI32($l0, $l25);
$__bloodpdfEngineG0 = ($l6 + 640) & 0xFFFFFFFF;
return;
} while (false);
do {
do {
$l19 = (int)(($l27 < -6917529027641081856));
$l20 = ($l19) ? ((__shru64($l27, 56)) & 31) : $l20;
$t84 = (((int)(($l20 === 0))) === 0);
if ($t84) { break 1; }
$l10 = $l25;
$l19 = $l24;
$l20 = $l23;
$l21 = $l22;
break 2;
} while (false);
$l10 = ($l19) ? (($l6 + 272) & 0xFFFFFFFF) : $l10;
do {
$t85 = ($l25 === 0);
if ($t85) { break 1; }
$t86 = ($l22 < 1);
if ($t86) { break 1; }
$t87 = __ltu64($l22, $l23);
if ($t87) { break 1; }
$t88 = __ltu64((__sub64($l22, $l23)), $l20);
if ($t88) { break 1; }
do {
$l19 = ($l20 & 0xFFFFFFFF);
$t89 = ($l19 === 0);
if ($t89) { break 1; }
__copy($__bloodpdfEngineM, ($l25 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l10, $l19);
} while (false);
$l20 = __add64($l20, $l23);
$l10 = $l25;
$l19 = $l24;
$l21 = $l22;
break 2;
} while (false);
__storeI64($l6 + 488, $l22);
__storeI64($l6 + 480, $l23);
__storeI32($l6 + 476, $l24);
__storeI32($l6 + 472, $l25);
F265::run(($l6 + 224) & 0xFFFFFFFF, $l17, $l10, $l20, 1853334577);
$t90 = __loadI64($l6 + 240);
$l21 = $t90;
$t91 = __loadI64($l6 + 232);
$l20 = $t91;
$t92 = __loadI32($l6 + 228);
$l19 = $t92;
$t93 = __loadI32($l6 + 224);
$l10 = $t93;
} while (false);
$t94 = ($l27 < 1);
if ($t94) { continue 10; }
$t95 = __loadI64($l6 + 288);
$t96 = ($t95 < 1);
if ($t96) { continue 10; }
F61::run(($l6 + 272) & 0xFFFFFFFF);
continue 10;
} while (false);
do {
do {
$l19 = (int)(($l21 < -6917529027641081856));
$l20 = ($l19) ? ((__shru64($l21, 56)) & 31) : $l20;
$t97 = (((int)(($l20 === 0))) === 0);
if ($t97) { break 1; }
$l20 = $l23;
break 2;
} while (false);
$l10 = ($l19) ? (($l6 + 296) & 0xFFFFFFFF) : $l10;
do {
$t98 = ($l25 === 0);
if ($t98) { break 1; }
$t99 = ($l22 < 1);
if ($t99) { break 1; }
$t100 = __ltu64($l22, $l23);
if ($t100) { break 1; }
$t101 = __ltu64((__sub64($l22, $l23)), $l20);
if ($t101) { break 1; }
do {
$l19 = ($l20 & 0xFFFFFFFF);
$t102 = ($l19 === 0);
if ($t102) { break 1; }
__copy($__bloodpdfEngineM, ($l25 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l10, $l19);
} while (false);
$l20 = __add64($l20, $l23);
break 2;
} while (false);
__storeI64($l6 + 512, $l22);
__storeI64($l6 + 504, $l23);
__storeI32($l6 + 500, $l24);
__storeI32($l6 + 496, $l25);
F265::run(($l6 + 176) & 0xFFFFFFFF, $l16, $l10, $l20, 1853334577);
$t103 = __loadI64($l6 + 192);
$l22 = $t103;
$t104 = __loadI64($l6 + 184);
$l20 = $t104;
$t105 = __loadI32($l6 + 180);
$l24 = $t105;
$t106 = __loadI32($l6 + 176);
$l25 = $t106;
} while (false);
$t107 = ($l21 < 1);
if ($t107) { break 1; }
$t108 = __loadI64($l6 + 312);
$t109 = ($t108 < 1);
if ($t109) { break 1; }
F61::run(($l6 + 296) & 0xFFFFFFFF);
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t110 = ($l9 === 0);
if ($t110) { break 2; }
} while (false);
$l10 = $l25;
$l19 = $l24;
$l21 = $l22;
continue 7;
} while (false);
F38::run(926667288, 90);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l19 = 0;
$t111 = __loadI64($l6 + 408);
$t112 = ($t111 === 0);
if ($t112) { break 2; }
$t113 = __loadI32($l6 + 392);
$l26 = $t113;
} while (false);
F70::run($l26);
} while (false);
F764::run(($l6 + 80) & 0xFFFFFFFF, $l10, $l19);
$t114 = __loadI64($l6 + 96);
$l27 = $t114;
__storeI64($l6 + 360, $l27);
$t115 = __loadI64($l6 + 88);
$l20 = $t115;
__storeI64($l6 + 352, $l20);
$t116 = __loadI32($l6 + 84);
$l19 = $t116;
__storeI32($l6 + 348, $l19);
$t117 = __loadI32($l6 + 80);
$l10 = $t117;
__storeI32($l6 + 344, $l10);
do {
$t118 = ((int)(($l22 !== (PHP_INT_MIN)))) & ((int)((($l22 | $l23) !== 0)));
if ($t118) { break 1; }
$l21 = $l27;
$t119 = __ltu64($l27, -6917529027641081856);
if ($t119) { continue 4; }
} while (false);
do {
do {
$l19 = (int)(($l27 < -6917529027641081856));
$l20 = ($l19) ? ((__shru64($l27, 56)) & 31) : $l20;
$t120 = (((int)(($l20 === 0))) === 0);
if ($t120) { break 1; }
$l10 = $l25;
$l19 = $l24;
$l20 = $l23;
$l21 = $l22;
break 2;
} while (false);
$l10 = ($l19) ? (($l6 + 344) & 0xFFFFFFFF) : $l10;
do {
$t121 = ($l25 === 0);
if ($t121) { break 1; }
$t122 = ($l22 < 1);
if ($t122) { break 1; }
$t123 = __ltu64($l22, $l23);
if ($t123) { break 1; }
$t124 = __ltu64((__sub64($l22, $l23)), $l20);
if ($t124) { break 1; }
do {
$l19 = ($l20 & 0xFFFFFFFF);
$t125 = ($l19 === 0);
if ($t125) { break 1; }
__copy($__bloodpdfEngineM, ($l25 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l10, $l19);
} while (false);
$l20 = __add64($l20, $l23);
$l10 = $l25;
$l19 = $l24;
$l21 = $l22;
break 2;
} while (false);
__storeI64($l6 + 584, $l22);
__storeI64($l6 + 576, $l23);
__storeI32($l6 + 572, $l24);
__storeI32($l6 + 568, $l25);
F265::run(($l6 + 56) & 0xFFFFFFFF, $l13, $l10, $l20, 1853334577);
$t126 = __loadI64($l6 + 72);
$l21 = $t126;
$t127 = __loadI64($l6 + 64);
$l20 = $t127;
$t128 = __loadI32($l6 + 60);
$l19 = $t128;
$t129 = __loadI32($l6 + 56);
$l10 = $t129;
} while (false);
$t130 = ($l27 < 1);
if ($t130) { continue 3; }
$t131 = __loadI64($l6 + 360);
$t132 = ($t131 < 1);
if ($t132) { continue 3; }
F61::run(($l6 + 344) & 0xFFFFFFFF);
continue 3;
} while (false);
$l10 = ($l10) ? (($l6 + 448) & 0xFFFFFFFF) : (($l27 & 0xFFFFFFFF));
do {
$t133 = ($l25 === 0);
if ($t133) { break 1; }
$t134 = ($l22 < 1);
if ($t134) { break 1; }
$t135 = __ltu64($l22, $l23);
if ($t135) { break 1; }
$t136 = __ltu64((__sub64($l22, $l23)), $l20);
if ($t136) { break 1; }
do {
$l19 = ($l20 & 0xFFFFFFFF);
$t137 = ($l19 === 0);
if ($t137) { break 1; }
__copy($__bloodpdfEngineM, ($l25 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l10, $l19);
} while (false);
$l20 = __add64($l20, $l23);
$l10 = $l25;
$l19 = $l24;
$l21 = $l22;
break 2;
} while (false);
__storeI64($l6 + 608, $l22);
__storeI64($l6 + 600, $l23);
__storeI32($l6 + 596, $l24);
__storeI32($l6 + 592, $l25);
F265::run(($l6 + 32) & 0xFFFFFFFF, $l12, $l10, $l20, 1853334577);
$t138 = __loadI64($l6 + 48);
$l21 = $t138;
$t139 = __loadI64($l6 + 40);
$l20 = $t139;
$t140 = __loadI32($l6 + 36);
$l19 = $t140;
$t141 = __loadI32($l6 + 32);
$l10 = $t141;
} while (false);
$t142 = __loadI64($l6 + 464);
$t143 = ($t142 < 1);
if ($t143) { continue 1; }
F61::run(($l6 + 448) & 0xFFFFFFFF);
continue 1;
}
}
}
