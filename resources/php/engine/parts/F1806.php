<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1806 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
$t0 = ($l4 <= (0.0));
if ($t0) { break 1; }
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
$t3 = !(($l6 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = __loadI328U((((($t4 + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t6 = (($t5 & 28) === 4);
if ($t6) { break 2; }
$l7 = $l4;
do {
do {
do {
$t7 = (($l3 & 255) + 4294967293) & 0xFFFFFFFF;
if ($t7 === 0) { break 1; } elseif ($t7 === 1) { break 3; } else { break 2; }
} while (false);
$l7 = $l4 * (0.5);
break 2;
} while (false);
$l7 = 0.0;
} while (false);
do {
if (($addr = $l0 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t9;
$t10 = !(($l3 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
$l8 = 0.0;
do {
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $l4 + $t11;
if (($addr = $l0 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t12 + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t13;
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = ($l9 - $l10) - $t14;
$t15 = (((int)(($l11 >= (0.0)))) === 0);
if ($t15) { break 1; }
$l8 = $l11;
$t16 = ($l11 != (0.0));
if ($t16) { break 1; }
$l8 = 0.0;
} while (false);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t17;
do {
do {
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t18;
$t19 = (((int)(($l12 === 0))) === 0);
if ($t19) { break 1; }
$l3 = 1298688;
break 2;
} while (false);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t20;
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = ($t21 !== 0);
if ($t22) { break 1; }
__storeI64($l5 + 56, 0);
__storeI64($l5 + 48, $l12);
__storeI32($l5 + 44, 0);
__storeI32($l5 + 40, $l3);
F474::run(($l5 + 40) & 0xFFFFFFFF, $l12, $l12, 3825989153);
if (($addr = $l5 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t23;
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t24;
if (($addr = $l5 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 48, $t25);
__storeI64($l2 + 40, $l13);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, $l3);
} while (false);
$l14 = $l10 + $l11;
$l15 = $l4 * (0.5);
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
$t26 = ($l12 === 0);
if ($t26) { break 1; }
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t28 = __loadI32((($l3 + 84) & 0xFFFFFFFF));
$l6 = $t28;
$t29 = !(($l6 ^ \PHP_INT_MIN) < ($t27 ^ \PHP_INT_MIN));
if ($t29) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t30 + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t31 = __loadI328U((($l6 + 3036) & 0xFFFFFFFF));
$t32 = (($t31 & 6) !== 2);
if ($t32) { break 1; }
$t33 = __loadI328U((($l6 + 1368) & 0xFFFFFFFF));
$l16 = $t33;
$t34 = ($l16 === 2);
if ($t34) { break 6; }
do {
$t35 = ($l16 !== 3);
if ($t35) { break 1; }
$t36 = __loadF64((($l6 + 1360) & 0xFFFFFFFF));
$t37 = ($t36 != (0.0));
if ($t37) { break 7; }
} while (false);
$l17 = 1;
do {
$l18 = ($l6 + 1416) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t38;
$t39 = ($l19 === 2);
if ($t39) { break 1; }
do {
$t40 = ($l19 !== 3);
if ($t40) { break 1; }
$t41 = __loadF64((($l6 + 1408) & 0xFFFFFFFF));
$t42 = ($t41 != (0.0));
if ($t42) { break 2; }
} while (false);
$t43 = __loadI328U((($l6 + 1488) & 0xFFFFFFFF));
$l19 = $t43;
$t44 = ($l19 === 2);
if ($t44) { break 1; }
do {
$t45 = ($l19 !== 3);
if ($t45) { break 1; }
$t46 = __loadF64((($l6 + 1480) & 0xFFFFFFFF));
$t47 = ($t46 != (0.0));
if ($t47) { break 2; }
} while (false);
$t48 = __loadI328U((($l6 + 1560) & 0xFFFFFFFF));
$l19 = $t48;
$t49 = ($l19 === 2);
if ($t49) { break 1; }
do {
$t50 = ($l19 !== 3);
if ($t50) { break 1; }
$t51 = __loadF64((($l6 + 1552) & 0xFFFFFFFF));
$t52 = ($t51 != (0.0));
if ($t52) { break 2; }
} while (false);
$t53 = __loadI328U((($l6 + 1584) & 0xFFFFFFFF));
$l19 = $t53;
$t54 = ($l19 === 2);
if ($t54) { break 1; }
$t55 = __loadF64((($l6 + 1576) & 0xFFFFFFFF));
$l17 = ((int)(($l19 === 3))) & ((int)(($t55 != (0.0))));
} while (false);
$t56 = $l16;
if ($t56) { break 5; }
if (($addr = $l18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
$t58 = $t57;
if ($t58) { break 5; }
do {
$t59 = ($l17 === 0);
if ($t59) { break 1; }
if (($addr = $l0 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t61 = __loadI32((($l3 + 88) & 0xFFFFFFFF));
$l16 = $t61;
$t62 = !(($l16 ^ \PHP_INT_MIN) < ($t60 ^ \PHP_INT_MIN));
if ($t62) { break 4; }
if (($addr = $l0 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = ($t63 + ((($l16 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l16 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t64;
if (($addr = $l16 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t65;
if (($addr = $l16 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t66;
if (($addr = $l16 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t67;
$l10 = (($l11 + $l20) + $l21) + $l22;
do {
do {
do {
$t68 = __loadI328U((($l6 + 1488) & 0xFFFFFFFF));
$t69 = ($t68 === 0);
if ($t69) { break 1; }
F508::run(($l5 + 24) & 0xFFFFFFFF, ($l6 + 1472) & 0xFFFFFFFF, $l8);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t71 = ($t70 !== 1);
if ($t71) { break 2; }
$t72 = __loadI328U((($l6 + 3037) & 0xFFFFFFFF));
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t74 = F1188::run($t72, \unpack('e', \pack('q', $t73))[1], $l11, $l20, $l21, $l22);
$t75 = F1113::run($l6, $t74, $l8, $l11, $l20, $l21, $l22);
$l10 = $l10 + $t75;
$t76 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
$l23 = $t76;
break 3;
} while (false);
do {
do {
$t77 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
$l23 = $t77;
$l24 = $l23 - $l10;
$t78 = (((int)(($l24 >= (0.0)))) === 0);
if ($t78) { break 1; }
$t79 = ($l24 != (0.0));
if ($t79) { break 2; }
} while (false);
$l24 = 0.0;
} while (false);
$t80 = F1113::run($l6, $l24, $l8, $l11, $l20, $l21, $l22);
$l10 = $l10 + $t80;
break 2;
} while (false);
$t81 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
$l23 = $t81;
$l10 = $l23;
} while (false);
$t82 = (((int)(((\abs(($l10 - $l23))) > (0.01)))) === 0);
if ($t82) { break 1; }
F1518::run($l0, $l1, $l3, $l10);
} while (false);
$t83 = (((int)(($l7 > (0.0)))) === 0);
if ($t83) { break 13; }
break 4;
} while (false);
$t84 = ($l7 > (0.0));
if ($t84) { break 3; }
break 12;
} while (false);
do {
$t85 = (((int)(($l7 > (0.0)))) === 0);
if ($t85) { break 1; }
$l3 = ($l0 + 1752) & 0xFFFFFFFF;
$t86 = __loadI6416U($l2 + 100);
$l12 = $t86;
$t87 = __loadI6432U($l2 + 96);
$l13 = $t87;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t88 = ($l12 === 0);
if ($t88) { break 2; }
F627::run($l3, $l13, 0.0, $l7);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
continue 1;
}
} while (false);
__storeF64($l2 + 24, $l9);
F961::run($l0, $l1, $l2);
break 15;
} while (false);
F48::run(1912994576, 151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F112::run($l0, $l3, 0.0, $l7);
break 9;
} while (false);
$t89 = ($l17 === 0);
if ($t89) { break 2; }
} while (false);
$l25 = (int)(($l16 === 0));
if (($addr = $l0 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t91 = __loadI32((($l3 + 88) & 0xFFFFFFFF));
$l16 = $t91;
$t92 = !(($l16 ^ \PHP_INT_MIN) < ($t90 ^ \PHP_INT_MIN));
if ($t92) { break 2; }
$l17 = ($l6 + 1352) & 0xFFFFFFFF;
if (($addr = $l0 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = ($t93 + ((($l16 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t95 = __loadI328U((($l6 + 1656) & 0xFFFFFFFF));
$l18 = $t95;
$l20 = ($l18) ? $t94 : (0.0);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t97 = __loadI328U((($l6 + 1608) & 0xFFFFFFFF));
$l19 = $t97;
$l21 = ($l19) ? $t96 : (0.0);
if (($addr = $l16 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t98;
if (($addr = $l16 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t99;
if (($addr = $l16 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t100;
if (($addr = $l16 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t101;
$l10 = (($l11 + $l22) + $l23) + $l24;
do {
$t102 = __loadI328U((($l6 + 1488) & 0xFFFFFFFF));
$t103 = ($t102 === 0);
if ($t103) { break 1; }
F508::run(($l5 + 8) & 0xFFFFFFFF, ($l6 + 1472) & 0xFFFFFFFF, $l8);
do {
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t105 = ($t104 !== 1);
if ($t105) { break 1; }
$t106 = __loadI328U((($l6 + 3037) & 0xFFFFFFFF));
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t108 = F1188::run($t106, \unpack('e', \pack('q', $t107))[1], $l11, $l22, $l23, $l24);
$t109 = F1113::run($l6, $t108, $l8, $l11, $l22, $l23, $l24);
$l10 = $l10 + $t109;
break 8;
} while (false);
$t110 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
$l10 = $t110;
break 7;
} while (false);
$t111 = $l25;
if ($t111) { break 5; }
$t112 = __loadI328U((($l6 + 1416) & 0xFFFFFFFF));
$t113 = ($t112 === 0);
if ($t113) { break 5; }
do {
do {
$t114 = F252::run($l17, $l8);
$t115 = F252::run(($l6 + 1400) & 0xFFFFFFFF, $l8);
$l26 = (((($l8 - $t114) - $t115) - $l21) - $l20) - $l10;
$t116 = (((int)(($l26 >= (0.0)))) === 0);
if ($t116) { break 1; }
$t117 = ($l26 != (0.0));
if ($t117) { break 2; }
} while (false);
$l26 = 0.0;
} while (false);
$t118 = F1113::run($l6, $l26, $l8, $l11, $l22, $l23, $l24);
$l10 = $l10 + $t118;
break 6;
} while (false);
if (($addr = $l18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t119 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t119;
$t120 = ($l16 === 0);
if ($t120) { break 2; }
$t121 = (($l17 & 255) === 0);
if ($t121) { break 6; }
do {
$t122 = __loadI328U((($l6 + 1488) & 0xFFFFFFFF));
$t123 = $t122;
if ($t123) { break 1; }
$t124 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
F1518::run($l0, $l1, $l3, $l4 + $t124);
break 7;
} while (false);
$t125 = __loadI328U((($l6 + 1608) & 0xFFFFFFFF));
$t126 = $t125;
if ($t126) { break 6; }
$t127 = __loadI328U((($l6 + 1656) & 0xFFFFFFFF));
$t128 = $t127;
if ($t128) { break 3; }
F112::run($l0, $l3, 0.0, $l15);
break 6;
} while (false);
F48::run(1912994576, 252);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t129 = (($l17 & 255) === 0);
if ($t129) { break 4; }
} while (false);
F112::run($l0, $l3, 0.0, $l4);
break 3;
} while (false);
do {
do {
$t130 = __loadI328U((($l6 + 1560) & 0xFFFFFFFF));
$l16 = $t130;
$t131 = ($l16 === 2);
if ($t131) { break 1; }
do {
$t132 = ($l16 !== 3);
if ($t132) { break 1; }
$t133 = __loadF64((($l6 + 1552) & 0xFFFFFFFF));
$t134 = ($t133 != (0.0));
if ($t134) { break 2; }
} while (false);
$t135 = __loadI328U((($l6 + 1584) & 0xFFFFFFFF));
$l16 = $t135;
$t136 = ($l16 === 2);
if ($t136) { break 1; }
$t137 = ($l16 !== 3);
if ($t137) { break 2; }
$t138 = __loadF64((($l6 + 1576) & 0xFFFFFFFF));
$t139 = ($t138 == (0.0));
if ($t139) { break 2; }
} while (false);
do {
do {
$t140 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
$l26 = $t140 - $l10;
$t141 = (((int)(($l26 >= (0.0)))) === 0);
if ($t141) { break 1; }
$t142 = ($l26 != (0.0));
if ($t142) { break 2; }
} while (false);
$l26 = 0.0;
} while (false);
$t143 = F1113::run($l6, $l26, $l8, $l11, $l22, $l23, $l24);
$l10 = $l10 + $t143;
break 2;
} while (false);
$t144 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
$l10 = $t144;
} while (false);
do {
$l16 = ($l3 + 24) & 0xFFFFFFFF;
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t145;
$t146 = (((int)(((\abs(($l10 - $l11))) > (0.01)))) === 0);
if ($t146) { break 1; }
F1518::run($l0, $l1, $l3, $l10);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t147;
} while (false);
if (($addr = $l6 + 3074) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t148 = \ord($__bloodpdfEngineM[$addr]);
$t149 = F1116::run($l17, ($l6 + 1400) & 0xFFFFFFFF, (int)(($l19 === 0)), (int)(($l18 === 0)), $l21, $l20, $l14, $l8, $l11, 0, 0.0, 0.0, $t148);
$t150 = __loadF64((($l3 + 8) & 0xFFFFFFFF));
$l10 = $t149 - $t150;
$t151 = (((int)(((\abs($l10)) > (0.001)))) === 0);
if ($t151) { break 1; }
F112::run($l0, $l3, 0.0, $l10);
} while (false);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1912994576, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1912994576, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
}
}
