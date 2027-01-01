<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F854 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0;
$l7 = ($__bloodpdfEngineG0 - 432) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
do {
$t0 = __loadI64($l5 + 64);
$l9 = $t0;
$t1 = !__ltu64(1, $l9);
if ($t1) { break 1; }
$l10 = ($l0 + 8) & 0xFFFFFFFF;
$t2 = __loadF64($l3);
$l11 = $t2;
$l12 = $l11 - $l6;
$t3 = __loadF64($l3 + 8);
$l13 = $t3;
$l14 = $l4 - $l13;
$l15 = $l6 + $l14;
$t4 = __loadF64($l3 + 16);
$l16 = $t4;
$l17 = $l6 + ($l11 + $l16);
$t5 = __loadF64($l3 + 24);
$l18 = $t5;
$l19 = ($l14 - $l18) - $l6;
do {
$t6 = __loadI328U($l5);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = __loadF64($l5 + 96);
$l20 = $t8;
$t9 = ($l20 <= (0.0001));
if ($t9) { break 2; }
$t10 = __loadF64($l5 + 48);
$l21 = $t10;
$t11 = __loadF64($l5 + 40);
$l22 = $t11;
$t12 = __loadF64($l5 + 32);
$l23 = $t12;
$t13 = __loadF64($l5 + 24);
$l24 = $t13;
$t14 = __loadF64($l5 + 16);
$l25 = $t14;
$t15 = __loadF64($l5 + 8);
$l26 = $t15;
$t16 = __loadF64($l5 + 128);
$l11 = $t16;
$l11 = (($l11 > (0.0))) ? $l11 : (0.0);
$l27 = 1.0;
do {
$t17 = __loadI328U($l5 + 143);
$l28 = $t17;
$t18 = ($l28 !== 1);
if ($t18) { break 1; }
F855::run(($l7 + 320) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
do {
$t19 = __loadI328U($l7 + 320);
$t20 = ($t19 !== 1);
if ($t20) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + 384) & 0xFFFFFFFF, ((($l7 + 320) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 48);
$l27 = 1.0;
$t21 = __loadF64($l5 + 80);
$t22 = __loadF64($l5 + 112);
$l16 = $t22;
$t23 = __loadF64($l5 + 88);
$t24 = __loadF64($l5 + 120);
$l14 = $t24;
$t25 = F856::run($t21 - $l16, $t23 - $l14);
$l29 = ($l20 - $l11) - $t25;
$t26 = ($l29 <= (0.0001));
if ($t26) { break 2; }
__storeF64($l7 + 368, $l17);
__storeF64($l7 + 352, $l12);
__storeF64($l7 + 336, $l17);
__storeF64($l7 + 320, $l12);
$l27 = $l13 - $l6;
__storeF64($l7 + 344, $l27);
__storeF64($l7 + 328, $l27);
$l6 = $l6 + ($l13 + $l18);
__storeF64($l7 + 376, $l6);
__storeF64($l7 + 360, $l6);
$l6 = 1.0;
$l3 = ($l7 + 320) & 0xFFFFFFFF;
$l30 = 4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l30 === 0);
if ($t27) { break 2; }
$t28 = __loadF64($l3);
$t29 = __loadF64((($l3 + 8) & 0xFFFFFFFF));
F857::run($l7, ($l7 + 384) & 0xFFFFFFFF, $t28, $t29);
$l30 = __add64($l30, -1);
$l3 = ($l3 + 16) & 0xFFFFFFFF;
$t30 = __loadF64($l7);
$t31 = __loadF64($l7 + 8);
$t32 = F856::run($t30 - $l16, $t31 - $l14);
$t33 = F152::run($l6, __fdiv(($t32 - $l11), $l29));
$l6 = $t33;
continue 1;
}
} while (false);
$t34 = F157::run($l6, 64.0);
$l27 = $t34;
break 2;
} while (false);
$l27 = 1.0;
} while (false);
$t35 = __loadI32($l5 + 56);
F858::run(($l7 + 296) & 0xFFFFFFFF, $t35, $l9, $l28, $l20, $l27);
do {
$t36 = __loadI64($l7 + 304);
$l30 = $t36;
$t37 = __ltu64(1, $l30);
if ($t37) { break 1; }
$t38 = __loadI64($l7 + 312);
$t39 = ($t38 === 0);
if ($t39) { break 3; }
$t40 = __loadI6432U($l7 + 296);
F85::run($t40);
break 3;
} while (false);
$t41 = __loadI32($l7 + 296);
$l3 = $t41;
$t42 = F842::run($l1, $l3, $l30, 0);
$l8 = $t42;
$t43 = __loadF64($l5 + 120);
$l6 = $t43;
__storeF64($l7 + 256, $l6);
$t44 = __loadF64($l5 + 112);
$l16 = $t44;
__storeF64($l7 + 248, $l16);
__storeF64($l7 + 264, $l11);
__storeF64($l7 + 288, $l11 + (($l20 - $l11) * $l27));
$t45 = __loadF64($l5 + 88);
__storeF64($l7 + 280, $l6 + ($l27 * ($t45 - $l6)));
$t46 = __loadF64($l5 + 80);
__storeF64($l7 + 272, $l16 + ($l27 * ($t46 - $l16)));
$t47 = F843::run($l1, 3, 0, ($l7 + 248) & 0xFFFFFFFF, 6, $l8);
$l5 = $t47;
$t48 = __loadI32($l2 + 128);
$l28 = $t48;
$t49 = F74::run(($l2 + 120) & 0xFFFFFFFF, 4, 3267729779);
__storeI32($t49, $l5);
__storeF64($l7 + 240, $l4 - $l21);
__storeF64($l7 + 232, $l22);
__storeF64($l7 + 224, -$l23);
__storeF64($l7 + 216, $l24);
__storeF64($l7 + 208, -$l25);
__storeF64($l7 + 200, $l26);
$l8 = 1;
__storeI328($l7 + 192, 1);
F839::run(($l7 + 168) & 0xFFFFFFFF, $l1, $l2, $l3, $l30, 3, ($l7 + 248) & 0xFFFFFFFF, 6, $l12, $l19, $l17, $l15, ($l7 + 192) & 0xFFFFFFFF);
do {
$t50 = __loadI64($l7 + 312);
$t51 = ($t50 === 0);
if ($t51) { break 1; }
F85::run($l3);
} while (false);
$t52 = __loadI64($l7 + 168);
$l30 = $t52;
__copy($__bloodpdfEngineM, $l10, ($l7 + 192) & 0xFFFFFFFF, 56);
__storeI64($l0 + 80, $l30);
__storeI32($l0 + 88, $l28);
$t53 = __loadI64($l7 + 176);
__storeI64($l0 + 64, $t53);
$t54 = __loadI64($l7 + 184);
__storeI64($l0 + 72, $t54);
break 2;
} while (false);
$t55 = __loadF64($l5 + 80);
$l6 = $t55;
$t56 = __loadI328U($l5 + 137);
$l20 = ($t56) ? ($l16 * $l6) : $l6;
$l21 = $l11 + $l20;
$l14 = $l21;
$t57 = __loadF64($l5 + 88);
$l6 = $t57;
$t58 = __loadI328U($l5 + 138);
$l27 = ($t58) ? ($l18 * $l6) : $l6;
$l22 = $l13 + $l27;
$l29 = $l22;
do {
$t59 = __loadI328U($l5 + 144);
$t60 = $t59;
if ($t60) { break 1; }
$t61 = __loadF64($l5 + 112);
$l6 = $t61;
do {
do {
$t62 = __loadI328U($l5 + 136);
$t63 = ($t62 !== 1);
if ($t63) { break 1; }
$l6 = $l16 * $l6;
$t64 = __loadF64($l5 + 120);
$l14 = $l18 * $t64;
break 2;
} while (false);
$t65 = __loadF64($l5 + 120);
$l14 = $t65;
} while (false);
$l29 = $l13 + $l14;
$l14 = $l11 + $l6;
} while (false);
do {
do {
$t66 = __loadI328U($l5 + 142);
$l3 = $t66;
$t67 = ($l3 !== 4);
if ($t67) { break 1; }
$t68 = __loadF64($l5 + 104);
$l6 = $t68;
$t69 = __loadI328U($l5 + 140);
$l3 = $t69;
$l11 = ($l3) ? ($l18 * $l6) : $l6;
$t70 = __loadF64($l5 + 96);
$l6 = $t70;
$l13 = $l16 * $l6;
$t71 = __loadI328U($l5 + 139);
$l28 = $t71;
$l6 = ($l28) ? $l13 : $l6;
$t72 = __loadI328U($l5 + 141);
$t73 = ($t72 === 0);
if ($t73) { break 2; }
$l6 = ($l28 & $l3) ? $l13 : $l6;
break 2;
} while (false);
$l11 = \abs($l20);
$l14 = \abs(($l16 - $l20));
$t74 = F157::run($l11, $l14);
$l6 = $t74;
$t75 = F152::run($l11, $l14);
$l13 = $t75;
$l14 = \abs($l27);
$l29 = \abs(($l18 - $l27));
$t76 = F157::run($l14, $l29);
$l11 = $t76;
$t77 = F152::run($l14, $l29);
$l23 = $t77;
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
$t78 = __loadI328U($l5 + 141);
$t79 = $t78;
if ($t79) { break 1; }
$l29 = $l22;
$l14 = $l21;
$t80 = $l3;
if ($t80 === 0) { break 11; } elseif ($t80 === 1) { break 3; } elseif ($t80 === 2) { break 2; } elseif ($t80 === 3) { break 4; } elseif ($t80 === 4) { break 4; } else { break 11; }
} while (false);
$t81 = $l3;
if ($t81 === 0) { break 6; } elseif ($t81 === 1) { break 5; } elseif ($t81 === 2) { break 4; } elseif ($t81 === 3) { break 7; } elseif ($t81 === 4) { break 7; } else { break 6; }
} while (false);
$l11 = $l11 * (1.4142135623730951);
$l6 = $l6 * (1.4142135623730951);
break 8;
} while (false);
$l11 = $l23;
$l6 = $l13;
break 7;
} while (false);
$l11 = $l23 * (1.4142135623730951);
$l6 = $l13 * (1.4142135623730951);
break 6;
} while (false);
$t82 = F856::run($l6, $l11);
$l11 = $t82;
break 4;
} while (false);
$t83 = F152::run($l13, $l23);
$l11 = $t83;
break 3;
} while (false);
$t84 = F157::run($l6, $l11);
$l11 = $t84;
break 2;
} while (false);
$t85 = F856::run($l13, $l23);
$l11 = $t85;
} while (false);
$l6 = $l11;
} while (false);
$l29 = $l22;
$l14 = $l21;
} while (false);
do {
do {
$t86 = __loadI328U($l5 + 136);
$t87 = ($t86 !== 1);
if ($t87) { break 1; }
$t88 = F152::run($l16, $l18);
$t89 = __loadF64($l5 + 128);
$l13 = $t88 * $t89;
break 2;
} while (false);
$t90 = __loadF64($l5 + 128);
$l13 = $t90;
} while (false);
$t91 = ($l6 <= (0.0001));
if ($t91) { break 1; }
$t92 = ($l11 <= (0.0001));
if ($t92) { break 1; }
$l23 = 1.0;
do {
$t93 = __loadI328U($l5 + 143);
$l3 = $t93;
$t94 = ($l3 !== 1);
if ($t94) { break 1; }
$t95 = F152::run(\abs($l20), \abs(($l16 - $l20)));
$t96 = F152::run(\abs($l27), \abs(($l18 - $l27)));
$t97 = F856::run(__fdiv($t95, $l6), __fdiv($t96, $l11));
$t98 = F152::run(1.0, $t97);
$l23 = $t98;
} while (false);
$t99 = __loadI32($l5 + 56);
F858::run(($l7 + 144) & 0xFFFFFFFF, $t99, $l9, $l3, $l6, $l23);
do {
$t100 = __loadI64($l7 + 152);
$l30 = $t100;
$t101 = __ltu64(1, $l30);
if ($t101) { break 1; }
$t102 = __loadI64($l7 + 160);
$t103 = ($t102 === 0);
if ($t103) { break 2; }
$t104 = __loadI6432U($l7 + 144);
F85::run($t104);
break 2;
} while (false);
$l16 = $l4 - $l29;
$l4 = $l4 - $l22;
do {
$l11 = __fdiv($l11, $l6);
$l3 = (int)(((\abs(($l11 + (-1.0)))) > (0.001)));
$t105 = ($l3 === 0);
if ($t105) { break 1; }
$l16 = $l4 + (__fdiv(($l16 - $l4), $l11));
} while (false);
$t106 = __loadI32($l7 + 144);
$l5 = $t106;
$t107 = F842::run($l1, $l5, $l30, 0);
$l8 = $t107;
__storeF64($l7 + 136, $l6 * $l23);
__storeF64($l7 + 120, $l21);
__storeF64($l7 + 104, $l16);
__storeF64($l7 + 96, $l14);
__storeF64($l7 + 112, (($l13 > (0.0))) ? $l13 : (0.0));
__storeF64($l7 + 128, $l4);
$t108 = F843::run($l1, 3, 0, ($l7 + 96) & 0xFFFFFFFF, 6, $l8);
$l8 = $t108;
$t109 = __loadI32($l2 + 128);
$l28 = $t109;
$t110 = F74::run(($l2 + 120) & 0xFFFFFFFF, 4, 3267729779);
__storeI32($t110, $l8);
__storeI64($l7 + 56, 0);
__storeI64($l7 + 48, 4607182418800017408);
__storeI328($l7 + 40, $l3);
__storeI64($l7 + 64, 0);
__storeF64($l7 + 88, $l4 * ((1.0) - $l11));
__storeI64($l7 + 80, 0);
__storeF64($l7 + 72, $l11);
F839::run(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l5, $l30, 3, ($l7 + 96) & 0xFFFFFFFF, 6, $l12, $l19, $l17, $l15, ($l7 + 40) & 0xFFFFFFFF);
do {
$t111 = __loadI64($l7 + 160);
$t112 = ($t111 === 0);
if ($t112) { break 1; }
F85::run($l5);
} while (false);
$t113 = __loadI64($l7 + 16);
$l30 = $t113;
__copy($__bloodpdfEngineM, $l10, ($l7 + 40) & 0xFFFFFFFF, 56);
__storeI64($l0 + 80, $l30);
__storeI32($l0 + 88, $l28);
$t114 = __loadI64($l7 + 24);
__storeI64($l0 + 64, $t114);
$t115 = __loadI64($l7 + 32);
__storeI64($l0 + 72, $t115);
$l8 = 1;
} while (false);
__storeI328($l0, $l8);
$__bloodpdfEngineG0 = ($l7 + 432) & 0xFFFFFFFF;
}
}
