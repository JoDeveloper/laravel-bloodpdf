<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1920 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l17 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
do {
do {
$t0 = (($l2 & 255) !== 1);
if ($t0) { break 1; }
$t1 = __loadF64($l15 + 24);
$l5 = $t1;
$t2 = __loadF64($l15 + 8);
$l7 = $t2;
$t3 = __loadF64($l16 + 24);
$l10 = $t3;
$t4 = __loadF64($l16 + 8);
$l18 = $t4;
$t5 = F152::run(0.0, ((($l3 - $l5) - $l7) - $l10) - $l18);
$l3 = $t5;
do {
do {
$t6 = (($l8 & 255) === 0);
if ($t6) { break 1; }
$t7 = __loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$t8 = __loadF64($l15);
$l12 = $t8;
$t9 = __loadF64($l15 + 16);
$l11 = $t9;
$t10 = __loadF64($l16);
$l19 = $t10;
$t11 = __loadF64($l16 + 16);
$l20 = $t11;
$t12 = F1141::run($t7, $l9, $l12, $l11, $l19, $l20);
$l9 = $t12;
break 2;
} while (false);
$l9 = (($l12 > (0.001))) ? (__fdiv($l3, $l12)) : $l11;
$t13 = __loadF64($l16 + 16);
$l20 = $t13;
$t14 = __loadF64($l16);
$l19 = $t14;
$t15 = __loadF64($l15 + 16);
$l11 = $t15;
$t16 = __loadF64($l15);
$l12 = $t16;
} while (false);
$t17 = F513::run($l1, $l3, $l13, $l7, $l5, $l18, $l10);
$l13 = $t17;
$t18 = F1066::run($l1, $l9, $l14, $l12, $l11, $l19, $l20);
$l14 = $t18;
break 2;
} while (false);
do {
$t19 = (($l4 & 255) !== 1);
if ($t19) { break 1; }
$t20 = (($l6 & 255) !== 1);
if ($t20) { break 1; }
$t21 = __loadF64($l15 + 8);
$t22 = __loadF64($l15 + 24);
$t23 = __loadF64($l16 + 8);
$t24 = __loadF64($l16 + 24);
$t25 = F513::run($l1, $l5, $l13, $t21, $t22, $t23, $t24);
$l13 = $t25;
$t26 = __loadF64($l15);
$t27 = __loadF64($l15 + 16);
$t28 = __loadF64($l16);
$t29 = __loadF64($l16 + 16);
$t30 = F1066::run($l1, $l7, $l14, $t26, $t27, $t28, $t29);
$l14 = $t30;
break 2;
} while (false);
do {
$t31 = (($l4 & 255) !== 1);
if ($t31) { break 1; }
$t32 = __loadF64($l15 + 8);
$t33 = __loadF64($l15 + 24);
$t34 = __loadF64($l16 + 8);
$t35 = __loadF64($l16 + 24);
$t36 = F513::run($l1, $l5, $l13, $t32, $t33, $t34, $t35);
$l13 = $t36;
$t37 = __loadF64($l15);
$t38 = __loadF64($l15 + 16);
$t39 = __loadF64($l16);
$t40 = __loadF64($l16 + 16);
$t41 = F1066::run($l1, (($l12 > (0.001))) ? (__fdiv($l13, $l12)) : $l11, $l14, $t37, $t38, $t39, $t40);
$l14 = $t41;
break 2;
} while (false);
do {
$t42 = (($l6 & 255) !== 1);
if ($t42) { break 1; }
$t43 = __loadF64($l15);
$t44 = __loadF64($l15 + 16);
$t45 = __loadF64($l16);
$t46 = __loadF64($l16 + 16);
$t47 = F1066::run($l1, $l7, $l14, $t43, $t44, $t45, $t46);
$l14 = $t47;
$t48 = __loadF64($l15 + 8);
$t49 = __loadF64($l15 + 24);
$t50 = __loadF64($l16 + 8);
$t51 = __loadF64($l16 + 24);
$t52 = F513::run($l1, (($l12 > (0.001))) ? ($l12 * $l14) : $l10, $l13, $t48, $t49, $t50, $t51);
$l13 = $t52;
break 2;
} while (false);
F511::run(($l17 + 48) & 0xFFFFFFFF, ($l1 + 1496) & 0xFFFFFFFF, $l13);
$l3 = 0.0;
do {
$t53 = __loadI64($l17 + 48);
$t54 = ($t53 !== 1);
if ($t54) { break 1; }
$t55 = __loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$t56 = __loadI64($l17 + 56);
$t57 = __loadF64($l15 + 8);
$t58 = __loadF64($l15 + 24);
$t59 = __loadF64($l16 + 8);
$t60 = __loadF64($l16 + 24);
$t61 = F512::run($t55, \unpack('e', \pack('q', $t56))[1], $t57, $t58, $t59, $t60);
$l3 = $t61;
} while (false);
F511::run(($l17 + 32) & 0xFFFFFFFF, ($l1 + 1520) & 0xFFFFFFFF, $l13);
$l5 = 1000000000.0;
do {
$t62 = __loadI64($l17 + 32);
$t63 = ($t62 !== 1);
if ($t63) { break 1; }
$t64 = __loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$t65 = __loadI64($l17 + 40);
$t66 = __loadF64($l15 + 8);
$t67 = __loadF64($l15 + 24);
$t68 = __loadF64($l16 + 8);
$t69 = __loadF64($l16 + 24);
$t70 = F512::run($t64, \unpack('e', \pack('q', $t65))[1], $t66, $t67, $t68, $t69);
$t71 = F152::run($l3, $t70);
$l5 = $t71;
} while (false);
F511::run(($l17 + 16) & 0xFFFFFFFF, ($l1 + 1544) & 0xFFFFFFFF, $l14);
$l13 = 0.0;
do {
$t72 = __loadI64($l17 + 16);
$t73 = ($t72 !== 1);
if ($t73) { break 1; }
$t74 = __loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$t75 = __loadI64($l17 + 24);
$t76 = __loadF64($l15);
$t77 = __loadF64($l15 + 16);
$t78 = __loadF64($l16);
$t79 = __loadF64($l16 + 16);
$t80 = F1141::run($t74, \unpack('e', \pack('q', $t75))[1], $t76, $t77, $t78, $t79);
$l13 = $t80;
} while (false);
F511::run($l17, ($l1 + 1568) & 0xFFFFFFFF, $l14);
$l14 = 1000000000.0;
do {
$t81 = __loadI64($l17);
$t82 = ($t81 !== 1);
if ($t82) { break 1; }
$t83 = __loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$t84 = __loadI64($l17 + 8);
$t85 = __loadF64($l15);
$t86 = __loadF64($l15 + 16);
$t87 = __loadF64($l16);
$t88 = __loadF64($l16 + 16);
$t89 = F1141::run($t83, \unpack('e', \pack('q', $t84))[1], $t85, $t86, $t87, $t88);
$t90 = F152::run($l13, $t89);
$l14 = $t90;
} while (false);
do {
do {
$t91 = (((int)(($l12 > (0.001)))) === 0);
if ($t91) { break 1; }
do {
do {
do {
do {
do {
$l16 = (int)(($l10 > $l5));
$t92 = ($l16 === 0);
if ($t92) { break 1; }
$t93 = ($l11 > $l14);
if ($t93) { break 2; }
} while (false);
do {
$l15 = (int)(($l10 < $l3));
$t94 = ($l15 === 0);
if ($t94) { break 1; }
$t95 = ($l11 < $l13);
if ($t95) { break 3; }
} while (false);
$t96 = ($l16 === 0);
if ($t96) { break 3; }
$t97 = (((int)(($l11 < $l13))) === 0);
if ($t97) { break 3; }
$l11 = $l13;
$l10 = $l5;
break 6;
} while (false);
do {
$t98 = F152::run(0.001, $l10);
$t99 = F152::run(0.001, $l11);
$t100 = (((int)(((__fdiv($l5, $t98)) <= (__fdiv($l14, $t99))))) === 0);
if ($t100) { break 1; }
$t101 = F152::run($l13, __fdiv($l5, $l12));
$l11 = $t101;
$l10 = $l5;
break 6;
} while (false);
$t102 = F152::run($l3, $l12 * $l14);
$l10 = $t102;
$l11 = $l14;
break 5;
} while (false);
do {
$t103 = F152::run(0.001, $l10);
$t104 = F152::run(0.001, $l11);
$t105 = (((int)(((__fdiv($l3, $t103)) <= (__fdiv($l13, $t104))))) === 0);
if ($t105) { break 1; }
$t106 = F157::run($l5, $l12 * $l13);
$l10 = $t106;
break 3;
} while (false);
$t107 = F157::run($l14, __fdiv($l3, $l12));
$l11 = $t107;
$l10 = $l3;
break 4;
} while (false);
do {
$t108 = ($l15 === 0);
if ($t108) { break 1; }
$t109 = (((int)(($l11 > $l14))) === 0);
if ($t109) { break 1; }
$l11 = $l14;
$l10 = $l3;
break 4;
} while (false);
do {
$t110 = ($l16 === 0);
if ($t110) { break 1; }
$t111 = F152::run($l13, __fdiv($l5, $l12));
$l11 = $t111;
$l10 = $l5;
break 4;
} while (false);
do {
$t112 = ($l15 === 0);
if ($t112) { break 1; }
$t113 = F157::run($l14, __fdiv($l3, $l12));
$l11 = $t113;
$l10 = $l3;
break 4;
} while (false);
do {
$t114 = (((int)(($l11 > $l14))) === 0);
if ($t114) { break 1; }
$t115 = F152::run($l3, $l12 * $l14);
$l10 = $t115;
$l11 = $l14;
break 4;
} while (false);
$t116 = (((int)(($l11 < $l13))) === 0);
if ($t116) { break 3; }
$t117 = F157::run($l5, $l12 * $l13);
$l10 = $t117;
} while (false);
$l11 = $l13;
break 2;
} while (false);
$t118 = F375::run($l10, $l3, $l5);
$l10 = $t118;
$t119 = F375::run($l11, $l13, $l14);
$l11 = $t119;
} while (false);
$t120 = F152::run(0.0, $l10);
$l13 = $t120;
$t121 = F152::run(0.0, $l11);
$l14 = $t121;
} while (false);
__storeF64($l0 + 8, $l14);
__storeF64($l0, $l13);
$__bloodpdfEngineG0 = ($l17 + 64) & 0xFFFFFFFF;
}
}
