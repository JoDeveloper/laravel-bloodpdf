<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2179 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l9 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$t0 = __loadI328U((($l4 + 109) & 0xFFFFFFFF));
$l10 = $t0;
$t1 = __loadI32((($l4 + 104) & 0xFFFFFFFF));
$l11 = $t1;
$t2 = __loadF64($l4 + 432);
$l12 = $t2;
$t3 = __loadI32($l4 + 474);
$l13 = $t3;
$t4 = __loadI32((($l4 + 72) & 0xFFFFFFFF));
$t5 = __loadI328U((($l4 + 77) & 0xFFFFFFFF));
$l14 = ($t5) ? $l13 : $t4;
$t6 = __loadF64($l4 + 424);
$l15 = $l7 * $t6;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 1097345;
do {
$t7 = __loadI64((($l4 + 64) & 0xFFFFFFFF));
$l20 = $t7;
$t8 = __loadI64((($l4 + 56) & 0xFFFFFFFF));
$l21 = (int)((((($l20 < -6917529027641081856)) ? ((__shru64($l20, 56)) & 31) : $t8) === 0));
$t9 = $l21;
if ($t9) { break 1; }
$t10 = ($l15 <= (0.0));
if ($t10) { break 1; }
$t11 = __loadI64($l4 + 64);
$l17 = $t11;
__storeI64($l9 + 376, $l17);
$t12 = __loadI64($l4 + 56);
__storeI64($l9 + 368, $t12);
$t13 = __loadI64($l4 + 48);
__storeI64($l9 + 360, $t13);
do {
do {
$t14 = ($l17 > 0);
if ($t14) { break 1; }
$t15 = ($l17 !== -5764607523034234880);
if ($t15) { break 2; }
} while (false);
F73::run(($l9 + 360) & 0xFFFFFFFF);
} while (false);
do {
do {
$t16 = F1517::run($l1, $l2, 1, ($l9 + 360) & 0xFFFFFFFF);
$t17 = (($t16 & 255) !== 1);
if ($t17) { break 1; }
$t18 = __loadI64($l9 + 376);
$l17 = $t18;
break 2;
} while (false);
$t19 = F1517::run($l1, $l2, 4, ($l9 + 360) & 0xFFFFFFFF);
$l16 = $t19;
$t20 = __loadI64($l9 + 376);
$l17 = $t20;
$t21 = (($l16 & 255) === 1);
if ($t21) { break 1; }
$l16 = 0;
$l18 = 0;
$l19 = 1097345;
do {
$t22 = ($l17 < 1);
if ($t22) { break 1; }
F64::run(($l9 + 360) & 0xFFFFFFFF);
} while (false);
$l17 = 0;
break 2;
} while (false);
$t23 = __loadI64($l9 + 368);
$l16 = $t23;
$t24 = __loadI32($l9 + 364);
$l18 = $t24;
$t25 = __loadI32($l9 + 360);
$l19 = $t25;
} while (false);
$l10 = ($l10) ? $l13 : $l11;
$l11 = $l14 >> (24 & 31);
__storeI32($l9 + 336, $l19);
__storeI32($l9 + 340, $l18);
__storeI64($l9 + 344, $l16);
__storeI64($l9 + 352, $l17);
do {
do {
$t26 = __loadI328U($l4 + 76);
$t27 = $t26;
if ($t27) { break 1; }
$l18 = 1;
$t28 = (((($l17 < -6917529027641081856)) ? ((__shru64($l17, 56)) & 31) : $l16) !== 0);
if ($t28) { break 2; }
$t29 = $l21;
if ($t29) { break 2; }
} while (false);
$l18 = ((int)(($l11 === 0))) | (((int)(($l15 > (0.0)))) ^ 1);
} while (false);
$l2 = $l10 >> (24 & 31);
$l7 = $l7 * $l12;
$l19 = 1;
do {
$t30 = __loadI328U($l4 + 108);
$t31 = ($t30 !== 1);
if ($t31) { break 1; }
$t32 = ($l2 === 0);
if ($t32) { break 1; }
$t33 = (((int)(($l7 > (0.0)))) === 0);
if ($t33) { break 1; }
$t34 = __loadF64($l4 + 400);
$t35 = (((int)(($t34 > (0.0)))) === 0);
if ($t35) { break 1; }
$l19 = 0;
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
$t36 = __loadI64($l3 + 16);
$l20 = $t36;
$t37 = __loadI64($l3 + 8);
$t38 = (((($l20 < -6917529027641081856)) ? ((__shru64($l20, 56)) & 31) : $t37) === 0);
if ($t38) { break 1; }
$t39 = __loadF64($l4 + 440);
$l12 = $t39;
$t40 = ($l12 <= (0.0));
if ($t40) { break 1; }
$l1 = 0;
$l22 = 0;
do {
$t41 = (($l18 & $l19) === 0);
if ($t41) { break 1; }
$l22 = (int)((((($l17 < -6917529027641081856)) ? ((__shru64($l17, 56)) & 31) : $l16) === 0));
} while (false);
$t42 = __loadI32($l4 + 136);
$t43 = __loadI64((($l4 + 144) & 0xFFFFFFFF));
$t44 = __loadI3216U($l4 + 472);
$t45 = __loadI328U($l4 + 482);
$t46 = F1102::run($l8, $t42, $t43, $t44, $t45, 100.0);
$l21 = $t46;
do {
$t47 = $l18;
if ($t47) { break 1; }
$t48 = F2011::run($l15 * ((float)$l11));
$l1 = (($t48 << (24 & 31)) & 0xFFFFFFFF) | ($l14 & 16777215);
} while (false);
__storeI32($l9 + 332, $l1);
$l1 = 0;
$l23 = 0;
do {
$t49 = $l19;
if ($t49) { break 1; }
$t50 = F2011::run($l7 * ((float)$l2));
$l23 = (($t50 << (24 & 31)) & 0xFFFFFFFF) | ($l10 & 16777215);
$l1 = 1;
} while (false);
$l7 = 0.0;
$t51 = F63::run(1244040, ($l4 + 184) & 0xFFFFFFFF);
$t52 = $t51;
if ($t52 === 0) { break 4; } elseif ($t52 === 1) { break 5; } elseif ($t52 === 2) { break 6; } elseif ($t52 === 3) { break 2; } elseif ($t52 === 4) { break 2; } elseif ($t52 === 5) { break 3; } elseif ($t52 === 6) { break 3; } elseif ($t52 === 7) { break 3; } elseif ($t52 === 8) { break 7; } else { break 8; }
} while (false);
$l7 = 0.0;
$l4 = 0;
$t53 = ($l17 < 1);
if ($t53) { break 8; }
F64::run(($l9 + 336) & 0xFFFFFFFF);
break 8;
} while (false);
$t54 = F117::run($l8, $l21, $l12);
$l7 = $t54;
break 6;
} while (false);
$t55 = F118::run($l8, $l21, $l12);
$l7 = $t55;
break 5;
} while (false);
$t56 = F1690::run($l8, $l21, $l12);
$l7 = $t56 * (0.5);
break 4;
} while (false);
$t57 = F117::run($l8, $l21, $l12);
$t58 = F118::run($l8, $l21, $l12);
$l7 = ($t57 + $t58) * (0.5);
break 3;
} while (false);
$t59 = F117::run($l8, $l21, $l12);
$l7 = $t59 * (0.8);
break 2;
} while (false);
$t60 = F117::run($l8, $l21, $l12);
$l7 = $t60 * (0.5);
} while (false);
do {
do {
$t61 = __loadF64($l4 + 8);
$t62 = (((int)(((\abs($t61)) < (1.0E-5)))) === 0);
if ($t62) { break 1; }
$t63 = __loadF64($l4 + 16);
$t64 = (((int)(((\abs($t63)) < (1.0E-5)))) === 0);
if ($t64) { break 1; }
$t65 = __loadF64($l4);
$l24 = $t65;
$t66 = (((int)(($l24 > (0.0)))) === 0);
if ($t66) { break 1; }
$t67 = __loadF64($l4 + 24);
$t68 = (((int)(((\abs(($l24 - $t67))) < (1.0E-5)))) === 0);
if ($t68) { break 1; }
$l25 = $l6 + $l7;
F857::run($l9, $l4, $l5, $l25);
$l26 = 1;
$l27 = 0;
$t69 = __loadF64($l9 + 8);
$l7 = $t69;
$t70 = __loadF64($l9);
$l28 = $t70;
break 2;
} while (false);
$l26 = 0;
$l27 = 1;
$l24 = 1.0;
$l28 = $l5;
$l25 = $l6 + $l7;
$l7 = $l25;
} while (false);
do {
$l6 = $l12 * $l24;
$t71 = (((int)(($l6 <= (0.05)))) === 0);
if ($t71) { break 1; }
$l7 = 0.0;
$l4 = 0;
$t72 = ($l17 < 1);
if ($t72) { break 2; }
F64::run(($l9 + 336) & 0xFFFFFFFF);
break 2;
} while (false);
$t73 = __loadF64($l4 + 448);
$l29 = $t73;
$t74 = __loadF64($l4 + 456);
$l30 = $t74;
$t75 = __loadI328U($l4 + 483);
$t76 = __loadI328U($l4 + 484);
F1168::run(($l9 + 16) & 0xFFFFFFFF, $l8, $l21, $l3, $l6, ($l9 + 332) & 0xFFFFFFFF, $l28, $l7, $l24 * $l29, $l24 * $l30, $t75, $t76);
$t77 = __loadF64($l9 + 272);
$l31 = $t77;
$l32 = 0.0;
do {
do {
$t78 = ($l29 < (0.0));
if ($t78) { break 1; }
$l33 = $l31;
$t79 = (((int)(($l30 < (0.0)))) === 0);
if ($t79) { break 2; }
} while (false);
$l17 = 0;
__storeI64($l9 + 440, 0);
__storeI64($l9 + 448, 0);
__storeI64($l9 + 456, 0);
$l34 = 0;
$l35 = 0;
do {
$t80 = __loadI64($l9 + 168);
$l36 = $t80;
$t81 = ($l36 !== 0);
if ($t81) { break 1; }
__storeI64($l9 + 432, 0);
$t82 = __loadI32($l9 + 136);
$t83 = __loadI64($l9 + 152);
$l16 = $t83;
$l3 = (int)(($l16 < -6917529027641081856));
__storeI32($l9 + 416, ($l3) ? (($l9 + 136) & 0xFFFFFFFF) : $t82);
$t84 = __loadI64($l9 + 144);
__storeI64($l9 + 424, ($l3) ? ((__shru64($l16, 56)) & 31) : $t84);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t85 = F659::run(($l9 + 416) & 0xFFFFFFFF);
$l3 = $t85;
$t86 = ($l3 === 1114112);
if ($t86) { break 2; }
$t87 = F74::run(($l9 + 440) & 0xFFFFFFFF, 4, 579217643);
__storeI32($t87, $l3);
continue 1;
}
} while (false);
$t88 = __loadI32($l9 + 440);
$l34 = $t88;
$t89 = __loadI64($l9 + 168);
$l36 = $t89;
$t90 = __loadI64($l9 + 448);
$l35 = $t90;
} while (false);
$l37 = __add64($l36, $l35);
$t91 = __loadI32($l8 + 24);
$l38 = $t91;
$t92 = __loadI64($l8 + 32);
$l39 = $t92;
$l18 = 0;
$l3 = $l34;
$l10 = 0;
$l33 = 0.0;
$l32 = 0.0;
$l7 = 0.0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t93 = ($l37 === $l17);
if ($t93) { break 1; }
$t94 = __loadI64($l9 + 168);
$t95 = ($t94 === 0);
if ($t95) { break 2; }
$t96 = __ltu64($l17, $l36);
if ($t96) { break 3; }
F48::run(289608821, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t97 = __loadI64($l9 + 456);
$t98 = ($t97 === 0);
if ($t98) { break 9; }
F85::run($l34);
break 9;
} while (false);
$t99 = !__ltu64($l17, $l35);
if ($t99) { break 4; }
$t100 = __loadI32($l9 + 296);
$t101 = __loadI32($l3);
$t102 = __loadF64($l9 + 248);
$l29 = $t102;
$t103 = F1278::run($l8, $t100, $t101, $l29, 1, 0);
$l6 = $t103;
$l2 = $l3;
break 2;
} while (false);
$t104 = __loadI32($l9 + 296);
$l2 = $t104;
$t105 = __loadI32($l9 + 160);
$l21 = ($t105 + $l18) & 0xFFFFFFFF;
$t106 = __loadI3216U($l21);
F1349::run(($l9 + 360) & 0xFFFFFFFF, $l8, $l2, $t106);
$l20 = $l2;
$l16 = __add64($l20, -14);
$t107 = __ltu64($l20, $l16);
if ($t107) { break 6; }
$t108 = !__ltu64($l16, $l39);
if ($t108) { break 4; }
$l2 = ($l38 + (__mul32((($l16 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
$t109 = __loadI64((($l2 + 1216) & 0xFFFFFFFF));
$t110 = __loadI3216U($l21);
$l21 = $t110;
$t111 = !__ltu64($l21, $t109);
if ($t111) { break 5; }
$t112 = __loadF64($l9 + 368);
$t113 = __loadI328U($l9 + 360);
$t114 = __loadF64($l9 + 248);
$l29 = $t114;
$l6 = __fdiv((((($t113 === 1)) ? $t112 : (0.0)) * $l29), (1000.0));
$t115 = __loadI32((($l2 + 1208) & 0xFFFFFFFF));
$l2 = ($t115 + (($l21 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
} while (false);
do {
$t116 = __loadI32($l2);
$l2 = (int)(($t116 === 32));
$t117 = $l2;
if ($t117) { break 1; }
$t118 = F157::run($l32, $l7);
$l32 = $t118;
$t119 = F152::run($l33, $l7 + $l6);
$l33 = $t119;
} while (false);
$l28 = 0.0;
do {
$t120 = __loadI64($l9 + 192);
$t121 = !__ltu64($l17, $t120);
if ($t121) { break 1; }
$t122 = __loadI32($l9 + 184);
$t123 = __loadF64((($t122 + $l10) & 0xFFFFFFFF));
$l28 = __fdiv(($l29 * $t123), (1000.0));
} while (false);
$t124 = __loadF64($l9 + 256);
$t125 = __loadF64($l9 + 264);
$l7 = $l7 + ((($l6 + $l28) + $t124) + (($l2) ? $t125 : (0.0)));
$l17 = __add64($l17, 1);
$l18 = ($l18 + 2) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(289608821, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(289608821, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(289608821, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(289608821, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l17 = ($l23 << (8 & 63)) | $l1;
do {
do {
$t126 = __loadI328U($l4 + 488);
$l3 = $t126;
$t127 = (($l27 & $l3) === 1);
if ($t127) { break 1; }
$l28 = ($l3) ? (0.75) : $l24;
break 2;
} while (false);
$t128 = F2013::run($l4);
$t129 = F152::run(1.0E-6, $t128);
$l28 = __fdiv((0.75), $t129);
} while (false);
$l3 = ($l0 + 320) & 0xFFFFFFFF;
$l18 = ($l0 + 8) & 0xFFFFFFFF;
$l7 = __fdiv($l31, $l24);
__storeI6432($l9 + 304, $l17);
__storeI648((($l9 + 308) & 0xFFFFFFFF), __shru64($l17, 32));
$l6 = 0.0;
do {
$t130 = $l19;
if ($t130) { break 1; }
$t131 = __loadF64($l4 + 400);
$l6 = $l28 * $t131;
} while (false);
__storeF64($l9 + 280, $l6);
$t132 = __loadI328U($l4 + 480);
__storeI328($l9 + 317, $t132);
$t133 = __loadI328U($l4 + 489);
__storeI328($l9 + 318, $t133);
__copy($__bloodpdfEngineM, $l18, ($l9 + 16) & 0xFFFFFFFF, 312);
__copy($__bloodpdfEngineM, $l3, $l4, 48);
__storeI328($l0 + 464, $l26);
__storeI32($l0 + 456, $l13);
__storeF64($l0 + 432, $l7);
__storeF64($l0 + 424, $l25);
__storeF64($l0 + 416, $l5);
__storeF64($l0 + 408, $l24);
__storeF64($l0 + 440, $l12);
__storeF64($l0 + 400, __fdiv($l33, $l24));
__storeF64($l0 + 392, __fdiv($l32, $l24));
__storeI32($l0 + 460, ($l11) ? $l14 : 4278190080);
__storeI328($l0 + 465, $l22);
__storeF64($l0 + 448, $l15);
$t134 = __loadI64($l9 + 336);
__storeI64($l0 + 368, $t134);
$t135 = __loadI64($l9 + 344);
__storeI64($l0 + 376, $t135);
$t136 = __loadI64($l9 + 352);
__storeI64($l0 + 384, $t136);
$l4 = 1;
} while (false);
__storeF64($l0 + 472, $l7);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l9 + 464) & 0xFFFFFFFF;
}
}
