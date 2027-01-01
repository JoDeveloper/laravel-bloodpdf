<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1733 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l10 = 1;
do {
do {
if (($addr = $l0 + 1464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
if (($addr = $l0 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t8 = F509::run($t2, $t3, $t4, $t5, $t6, $t7);
$l5 = $t8;
break 2;
} while (false);
$l10 = (int)((($l4 & 255) === 1));
} while (false);
$l11 = 1;
do {
do {
if (($addr = $l0 + 1488) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = ($t9 !== 1);
if ($t10) { break 1; }
$t11 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
if (($addr = $l0 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t17 = F1188::run($t11, $t12, $t13, $t14, $t15, $t16);
$l7 = $t17;
break 2;
} while (false);
$l11 = (int)(($l6 !== 0));
} while (false);
$l12 = 0.0;
do {
if (($addr = $l0 + 1512) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
$t20 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
if (($addr = $l0 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t26 = F509::run($t20, $t21, $t22, $t23, $t24, $t25);
$l12 = $t26;
} while (false);
$l13 = 1000000000.0;
do {
if (($addr = $l0 + 1536) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$t28 = ($t27 !== 1);
if ($t28) { break 1; }
$l13 = $l12;
$t29 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
if (($addr = $l0 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t35 = F509::run($t29, $t30, $t31, $t32, $t33, $t34);
$l14 = $t35;
$t36 = ($l12 > $l14);
if ($t36) { break 1; }
$l13 = $l12;
$t37 = ($l14 != $l14);
if ($t37) { break 1; }
do {
$t38 = ($l12 == $l14);
if ($t38) { break 1; }
$l13 = $l14;
break 2;
} while (false);
$l13 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
} while (false);
$l14 = 0.0;
do {
if (($addr = $l0 + 1560) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
$t40 = ($t39 !== 1);
if ($t40) { break 1; }
$t41 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
if (($addr = $l0 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t47 = F1188::run($t41, $t42, $t43, $t44, $t45, $t46);
$l14 = $t47;
} while (false);
$l15 = 1000000000.0;
do {
if (($addr = $l0 + 1584) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
$t49 = ($t48 !== 1);
if ($t49) { break 1; }
$l15 = $l14;
$t50 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t56 = F1188::run($t50, $t51, $t52, $t53, $t54, $t55);
$l16 = $t56;
$t57 = ($l14 > $l16);
if ($t57) { break 1; }
$l15 = $l14;
$t58 = ($l16 != $l16);
if ($t58) { break 1; }
do {
$t59 = ($l14 == $l16);
if ($t59) { break 1; }
$l15 = $l16;
break 2;
} while (false);
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
} while (false);
do {
do {
$t60 = ($l10 === 0);
if ($t60) { break 1; }
$t61 = F372::run($l5, $l12, $l13);
$l5 = $t61;
break 2;
} while (false);
do {
$t62 = ($l11 === 0);
if ($t62) { break 1; }
$t63 = F372::run($l7, $l14, $l15);
$t64 = F372::run((($l3 > (0.001))) ? ($l3 * $t63) : $l1, $l12, $l13);
$l5 = $t64;
break 2;
} while (false);
do {
do {
do {
$t65 = (((int)(($l3 > (0.001)))) === 0);
if ($t65) { break 1; }
do {
do {
do {
do {
$l0 = (int)(($l1 > $l13));
$t66 = ($l0 === 0);
if ($t66) { break 1; }
$t67 = ($l2 > $l15);
if ($t67) { break 2; }
} while (false);
do {
$l9 = (int)(($l1 < $l12));
$t68 = ($l9 === 0);
if ($t68) { break 1; }
$t69 = ($l2 < $l14);
if ($t69) { break 3; }
} while (false);
$t70 = ($l0 === 0);
if ($t70) { break 3; }
$t71 = (((int)(($l2 < $l14))) === 0);
if ($t71) { break 3; }
break 6;
} while (false);
$l7 = 0.001;
$l14 = 0.001;
do {
$t72 = ($l1 < (0.001));
if ($t72) { break 1; }
$l14 = 0.001;
$t73 = ($l1 != $l1);
if ($t73) { break 1; }
$l14 = $l1;
$t74 = ($l1 != (0.001));
if ($t74) { break 1; }
$l14 = 0.001;
} while (false);
$l14 = __fdiv($l13, $l14);
do {
$t75 = ($l2 < (0.001));
if ($t75) { break 1; }
$t76 = ($l2 != $l2);
if ($t76) { break 1; }
$l7 = $l2;
$t77 = ($l2 != (0.001));
if ($t77) { break 1; }
$l7 = 0.001;
} while (false);
$l5 = $l13;
$t78 = ($l14 <= (__fdiv($l15, $l7)));
if ($t78) { break 6; }
$l5 = $l3 * $l15;
$t79 = ($l12 > $l5);
if ($t79) { break 4; }
$t80 = ($l5 != $l5);
if ($t80) { break 4; }
$t81 = ($l12 != $l5);
if ($t81) { break 6; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
break 6;
} while (false);
$l15 = 0.001;
$l5 = 0.001;
do {
$t82 = ($l1 < (0.001));
if ($t82) { break 1; }
$l5 = 0.001;
$t83 = ($l1 != $l1);
if ($t83) { break 1; }
$l5 = $l1;
$t84 = ($l1 != (0.001));
if ($t84) { break 1; }
$l5 = 0.001;
} while (false);
$l1 = __fdiv($l12, $l5);
do {
$t85 = ($l2 < (0.001));
if ($t85) { break 1; }
$t86 = ($l2 != $l2);
if ($t86) { break 1; }
$l15 = $l2;
$t87 = ($l2 != (0.001));
if ($t87) { break 1; }
$l15 = 0.001;
} while (false);
$l5 = $l12;
$t88 = (((int)(($l1 <= (__fdiv($l14, $l15))))) === 0);
if ($t88) { break 5; }
$l5 = $l3 * $l14;
$t89 = ($l13 < $l5);
if ($t89) { break 4; }
$t90 = ($l5 != $l5);
if ($t90) { break 4; }
$t91 = ($l13 != $l5);
if ($t91) { break 5; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
break 5;
} while (false);
$l5 = ($l0) ? $l13 : $l12;
$l8 = (int)(($l2 > $l15));
$l5 = ($l9) ? (($l8) ? $l12 : $l5) : $l5;
$t92 = $l9;
if ($t92) { break 4; }
$t93 = $l0;
if ($t93) { break 4; }
do {
$t94 = ($l8 === 0);
if ($t94) { break 1; }
$l5 = $l3 * $l15;
$t95 = ($l12 > $l5);
if ($t95) { break 3; }
$t96 = ($l5 != $l5);
if ($t96) { break 3; }
$t97 = ($l12 != $l5);
if ($t97) { break 5; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
break 5;
} while (false);
$l5 = $l1;
$t98 = (((int)(($l2 < $l14))) === 0);
if ($t98) { break 4; }
$l5 = $l3 * $l14;
$t99 = ($l13 < $l5);
if ($t99) { break 3; }
$t100 = ($l5 != $l5);
if ($t100) { break 3; }
$t101 = ($l13 != $l5);
if ($t101) { break 4; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
break 4;
} while (false);
$t102 = F372::run($l1, $l12, $l13);
$l5 = $t102;
break 3;
} while (false);
$l5 = $l12;
break 2;
} while (false);
$l5 = $l13;
} while (false);
$l12 = 0.0;
do {
$t103 = (((int)(($l5 >= (0.0)))) === 0);
if ($t103) { break 1; }
$l12 = $l5;
$t104 = ($l5 != (0.0));
if ($t104) { break 1; }
$l12 = 0.0;
} while (false);
return $l12;
}
}
