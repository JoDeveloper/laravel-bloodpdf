<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1956 {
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
$l10 = 0.0;
do {
if (($addr = $l15 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t3 = $l3 - $l5;
$l3 = $t2;
if (($addr = $l16 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t5;
$l19 = (($t3 - $l3) - $l7) - $l18;
$t6 = (((int)(($l19 >= (0.0)))) === 0);
if ($t6) { break 1; }
$l10 = $l19;
$t7 = ($l19 != (0.0));
if ($t7) { break 1; }
$l10 = 0.0;
} while (false);
do {
do {
$t8 = (($l8 & 255) === 0);
if ($t8) { break 1; }
$t9 = __loadI328U((($l1 + 3037) & 0xFFFFFFFF));
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t10;
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t11;
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t12;
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t13;
$t14 = F1188::run($t9, $l9, $l12, $l11, $l19, $l20);
$l9 = $t14;
break 2;
} while (false);
$l9 = (($l12 > (0.001))) ? (__fdiv($l10, $l12)) : $l11;
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t15;
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t16;
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t17;
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t18;
} while (false);
$t19 = F510::run($l1, $l10, $l13, $l3, $l5, $l18, $l7);
$l13 = $t19;
$t20 = F1113::run($l1, $l9, $l14, $l12, $l11, $l19, $l20);
$l14 = $t20;
break 2;
} while (false);
do {
$t21 = (($l4 & 255) !== 1);
if ($t21) { break 1; }
$t22 = (($l6 & 255) !== 1);
if ($t22) { break 1; }
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t27 = F510::run($l1, $l5, $l13, $t23, $t24, $t25, $t26);
$l13 = $t27;
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t32 = F1113::run($l1, $l7, $l14, $t28, $t29, $t30, $t31);
$l14 = $t32;
break 2;
} while (false);
do {
$t33 = (($l4 & 255) !== 1);
if ($t33) { break 1; }
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t38 = F510::run($l1, $l5, $l13, $t34, $t35, $t36, $t37);
$l13 = $t38;
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t43 = F1113::run($l1, (($l12 > (0.001))) ? (__fdiv($l13, $l12)) : $l11, $l14, $t39, $t40, $t41, $t42);
$l14 = $t43;
break 2;
} while (false);
do {
$t44 = (($l6 & 255) !== 1);
if ($t44) { break 1; }
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t49 = F1113::run($l1, $l7, $l14, $t45, $t46, $t47, $t48);
$l14 = $t49;
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t54 = F510::run($l1, (($l12 > (0.001))) ? ($l12 * $l14) : $l10, $l13, $t50, $t51, $t52, $t53);
$l13 = $t54;
break 2;
} while (false);
F508::run(($l17 + 48) & 0xFFFFFFFF, ($l1 + 1496) & 0xFFFFFFFF, $l13);
$l3 = 0.0;
do {
if (($addr = $l17 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t56 = ($t55 !== 1);
if ($t56) { break 1; }
$t57 = __loadI328U((($l1 + 3037) & 0xFFFFFFFF));
if (($addr = $l17 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t63 = F509::run($t57, \unpack('e', \pack('q', $t58))[1], $t59, $t60, $t61, $t62);
$l3 = $t63;
} while (false);
F508::run(($l17 + 32) & 0xFFFFFFFF, ($l1 + 1520) & 0xFFFFFFFF, $l13);
$l5 = 1000000000.0;
do {
if (($addr = $l17 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t65 = ($t64 !== 1);
if ($t65) { break 1; }
$l5 = $l3;
$t66 = __loadI328U((($l1 + 3037) & 0xFFFFFFFF));
if (($addr = $l17 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t72 = F509::run($t66, \unpack('e', \pack('q', $t67))[1], $t68, $t69, $t70, $t71);
$l13 = $t72;
$t73 = ($l3 > $l13);
if ($t73) { break 1; }
$l5 = $l3;
$t74 = ($l13 != $l13);
if ($t74) { break 1; }
do {
$t75 = ($l3 == $l13);
if ($t75) { break 1; }
$l5 = $l13;
break 2;
} while (false);
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l13))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
} while (false);
F508::run(($l17 + 16) & 0xFFFFFFFF, ($l1 + 1544) & 0xFFFFFFFF, $l14);
$l13 = 0.0;
do {
if (($addr = $l17 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t77 = ($t76 !== 1);
if ($t77) { break 1; }
$t78 = __loadI328U((($l1 + 3037) & 0xFFFFFFFF));
if (($addr = $l17 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t84 = F1188::run($t78, \unpack('e', \pack('q', $t79))[1], $t80, $t81, $t82, $t83);
$l13 = $t84;
} while (false);
F508::run($l17, ($l1 + 1568) & 0xFFFFFFFF, $l14);
$l14 = 1000000000.0;
do {
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t86 = ($t85 !== 1);
if ($t86) { break 1; }
$l14 = $l13;
$t87 = __loadI328U((($l1 + 3037) & 0xFFFFFFFF));
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t93 = F1188::run($t87, \unpack('e', \pack('q', $t88))[1], $t89, $t90, $t91, $t92);
$l9 = $t93;
$t94 = ($l13 > $l9);
if ($t94) { break 1; }
$l14 = $l13;
$t95 = ($l9 != $l9);
if ($t95) { break 1; }
do {
$t96 = ($l13 == $l9);
if ($t96) { break 1; }
$l14 = $l9;
break 2;
} while (false);
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l9))[1]) & (\unpack('q', \pack('e', $l13))[1]))))[1];
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t97 = (((int)(($l12 > (0.001)))) === 0);
if ($t97) { break 1; }
do {
do {
do {
do {
do {
$l16 = (int)(($l10 > $l5));
$t98 = ($l16 === 0);
if ($t98) { break 1; }
$t99 = ($l11 > $l14);
if ($t99) { break 2; }
} while (false);
do {
$l15 = (int)(($l10 < $l3));
$t100 = ($l15 === 0);
if ($t100) { break 1; }
$t101 = ($l11 < $l13);
if ($t101) { break 3; }
} while (false);
$t102 = ($l16 === 0);
if ($t102) { break 3; }
$t103 = (((int)(($l11 < $l13))) === 0);
if ($t103) { break 3; }
break 9;
} while (false);
$l7 = 0.001;
$l9 = 0.001;
do {
$t104 = ($l10 < (0.001));
if ($t104) { break 1; }
$l9 = 0.001;
$t105 = ($l10 != $l10);
if ($t105) { break 1; }
$l9 = $l10;
$t106 = ($l10 != (0.001));
if ($t106) { break 1; }
$l9 = 0.001;
} while (false);
$l10 = __fdiv($l5, $l9);
do {
$t107 = ($l11 < (0.001));
if ($t107) { break 1; }
$t108 = ($l11 != $l11);
if ($t108) { break 1; }
$l7 = $l11;
$t109 = ($l11 != (0.001));
if ($t109) { break 1; }
$l7 = 0.001;
} while (false);
do {
$t110 = (((int)(($l10 <= (__fdiv($l14, $l7))))) === 0);
if ($t110) { break 1; }
$l11 = __fdiv($l5, $l12);
$t111 = ($l13 > $l11);
if ($t111) { break 9; }
$t112 = ($l11 != $l11);
if ($t112) { break 9; }
$t113 = ($l13 != $l11);
if ($t113) { break 10; }
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) & (\unpack('q', \pack('e', $l13))[1]))))[1];
break 10;
} while (false);
$l10 = $l12 * $l14;
$t114 = ($l3 > $l10);
if ($t114) { break 6; }
$t115 = ($l10 != $l10);
if ($t115) { break 6; }
$t116 = ($l3 != $l10);
if ($t116) { break 5; }
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
break 5;
} while (false);
$l7 = 0.001;
$l9 = 0.001;
do {
$t117 = ($l10 < (0.001));
if ($t117) { break 1; }
$l9 = 0.001;
$t118 = ($l10 != $l10);
if ($t118) { break 1; }
$l9 = $l10;
$t119 = ($l10 != (0.001));
if ($t119) { break 1; }
$l9 = 0.001;
} while (false);
$l10 = __fdiv($l3, $l9);
do {
$t120 = ($l11 < (0.001));
if ($t120) { break 1; }
$t121 = ($l11 != $l11);
if ($t121) { break 1; }
$l7 = $l11;
$t122 = ($l11 != (0.001));
if ($t122) { break 1; }
$l7 = 0.001;
} while (false);
do {
$t123 = (((int)(($l10 <= (__fdiv($l13, $l7))))) === 0);
if ($t123) { break 1; }
$l10 = $l12 * $l13;
$t124 = ($l5 < $l10);
if ($t124) { break 8; }
$t125 = ($l10 != $l10);
if ($t125) { break 8; }
$t126 = ($l5 != $l10);
if ($t126) { break 3; }
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) | (\unpack('q', \pack('e', $l5))[1]))))[1];
break 3;
} while (false);
$l11 = __fdiv($l3, $l12);
$t127 = ($l14 < $l11);
if ($t127) { break 5; }
$t128 = ($l11 != $l11);
if ($t128) { break 5; }
$t129 = ($l14 != $l11);
if ($t129) { break 6; }
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
break 6;
} while (false);
do {
$t130 = ($l15 === 0);
if ($t130) { break 1; }
$t131 = ($l11 > $l14);
if ($t131) { break 5; }
} while (false);
do {
$t132 = ($l16 === 0);
if ($t132) { break 1; }
$l11 = __fdiv($l5, $l12);
$t133 = ($l13 > $l11);
if ($t133) { break 7; }
$t134 = ($l11 != $l11);
if ($t134) { break 7; }
$t135 = ($l13 != $l11);
if ($t135) { break 8; }
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) & (\unpack('q', \pack('e', $l13))[1]))))[1];
break 8;
} while (false);
do {
$t136 = ($l15 === 0);
if ($t136) { break 1; }
$l11 = __fdiv($l3, $l12);
$t137 = ($l14 < $l11);
if ($t137) { break 5; }
$t138 = ($l11 != $l11);
if ($t138) { break 5; }
$t139 = ($l14 != $l11);
if ($t139) { break 6; }
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
break 6;
} while (false);
do {
$t140 = (((int)(($l11 > $l14))) === 0);
if ($t140) { break 1; }
$l10 = $l12 * $l14;
$t141 = ($l3 > $l10);
if ($t141) { break 5; }
$t142 = ($l10 != $l10);
if ($t142) { break 5; }
$t143 = ($l3 != $l10);
if ($t143) { break 4; }
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
break 4;
} while (false);
$t144 = (((int)(($l11 < $l13))) === 0);
if ($t144) { break 8; }
$l10 = $l12 * $l13;
$t145 = ($l5 < $l10);
if ($t145) { break 6; }
$t146 = ($l10 != $l10);
if ($t146) { break 6; }
$t147 = ($l5 != $l10);
if ($t147) { break 1; }
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) | (\unpack('q', \pack('e', $l5))[1]))))[1];
} while (false);
$l11 = $l13;
break 7;
} while (false);
$t148 = F372::run($l10, $l3, $l5);
$l10 = $t148;
$t149 = F372::run($l11, $l13, $l14);
$l11 = $t149;
break 6;
} while (false);
$l11 = $l14;
break 5;
} while (false);
$l11 = $l14;
} while (false);
$l10 = $l3;
break 3;
} while (false);
$l11 = $l13;
} while (false);
$l10 = $l5;
} while (false);
$l14 = 0.0;
$l13 = 0.0;
do {
$t150 = (((int)(($l10 >= (0.0)))) === 0);
if ($t150) { break 1; }
$l13 = $l10;
$t151 = ($l10 != (0.0));
if ($t151) { break 1; }
$l13 = 0.0;
} while (false);
$t152 = (((int)(($l11 >= (0.0)))) === 0);
if ($t152) { break 1; }
$l14 = 0.0;
$t153 = ($l11 == (0.0));
if ($t153) { break 1; }
$l14 = $l11;
} while (false);
__storeF64($l0 + 8, $l14);
__storeF64($l0, $l13);
$__bloodpdfEngineG0 = ($l17 + 64) & 0xFFFFFFFF;
}
}
