<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F909 {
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
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0;
$l7 = ($__bloodpdfEngineG0 - 432) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
do {
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t0;
$t1 = !((1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l10 = ($l0 + 8) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2;
$l12 = $l11 - $l6;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t3;
$l14 = $l4 - $l13;
$l15 = $l6 + $l14;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t4;
$l17 = $l6 + ($l11 + $l16);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t5;
$l19 = ($l14 - $l18) - $l6;
do {
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t8;
$t9 = ($l20 <= (0.0001));
if ($t9) { break 2; }
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t10;
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t11;
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t12;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t13;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t14;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t15;
if (($addr = $l5 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t16;
$l11 = (($l16 > (0.0))) ? $l16 : (0.0);
$l16 = 1.0;
do {
if (($addr = $l5 + 143) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t17;
$t18 = ($l27 !== 1);
if ($t18) { break 1; }
F910::run(($l7 + 320) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 320) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$t20 = ($t19 !== 1);
if ($t20) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + 384) & 0xFFFFFFFF, ((($l7 + 320) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 48);
$l16 = 1.0;
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t22;
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t24;
$t25 = F911::run($t21 - $l14, $t23 - $l28);
$l29 = ($l20 - $l11) - $t25;
$t26 = ($l29 <= (0.0001));
if ($t26) { break 2; }
__storeF64($l7 + 368, $l17);
__storeF64($l7 + 352, $l12);
__storeF64($l7 + 336, $l17);
__storeF64($l7 + 320, $l12);
$l16 = $l13 - $l6;
__storeF64($l7 + 344, $l16);
__storeF64($l7 + 328, $l16);
$l6 = $l6 + ($l13 + $l18);
__storeF64($l7 + 376, $l6);
__storeF64($l7 + 360, $l6);
$l16 = 1.0;
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = ((($l7 + 320) & 0xFFFFFFFF) + (((($l30 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l30 === 4);
if ($t27) { break 2; }
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t29 = __loadF64((($l3 + 8) & 0xFFFFFFFF));
F912::run($l7, ($l7 + 384) & 0xFFFFFFFF, $t28, $t29);
$l3 = ($l3 + 16) & 0xFFFFFFFF;
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t32 = F911::run($t30 - $l14, $t31 - $l28);
$l6 = __fdiv(($t32 - $l11), $l29);
$t33 = ($l16 > $l6);
if ($t33) { continue 1; }
$t34 = ($l6 != $l6);
if ($t34) { continue 1; }
break;
}
$l16 = (($l16 == $l6)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1]) : $l6;
continue 2;
} while (false);
break;
}
$t35 = ($l16 < (64.0));
if ($t35) { break 2; }
$l16 = 64.0;
break 2;
} while (false);
$l16 = 1.0;
} while (false);
if (($addr = $l5 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F913::run(($l7 + 296) & 0xFFFFFFFF, $t36, $l9, $l27, $l20, $l16);
do {
if (($addr = $l7 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t37;
$t38 = ((1 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t38) { break 1; }
if (($addr = $l7 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t40 = ($t39 === 0);
if ($t40) { break 3; }
$t41 = __loadI6432U($l7 + 296);
F85::run($t41);
break 3;
} while (false);
if (($addr = $l7 + 296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t42;
$t43 = F897::run($l1, $l3, $l30, 0);
$l8 = $t43;
if (($addr = $l5 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t44;
__storeF64($l7 + 256, $l6);
if (($addr = $l5 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t45;
__storeF64($l7 + 248, $l18);
__storeF64($l7 + 264, $l11);
__storeF64($l7 + 288, $l11 + (($l20 - $l11) * $l16));
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 280, $l6 + ($l16 * ($t46 - $l6)));
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 272, $l18 + ($l16 * ($t47 - $l18)));
$t48 = F898::run($l1, 3, 0, ($l7 + 248) & 0xFFFFFFFF, 6, $l8);
$l5 = $t48;
if (($addr = $l2 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t49;
$t50 = F74::run(($l2 + 120) & 0xFFFFFFFF, 4, 3267729779);
__storeI32($t50, $l5);
__storeF64($l7 + 240, $l4 - $l21);
__storeF64($l7 + 232, $l22);
__storeF64($l7 + 224, -$l23);
__storeF64($l7 + 216, $l24);
__storeF64($l7 + 208, -$l25);
__storeF64($l7 + 200, $l26);
$l8 = 1;
__storeI328($l7 + 192, 1);
F894::run(($l7 + 168) & 0xFFFFFFFF, $l1, $l2, $l3, $l30, 3, ($l7 + 248) & 0xFFFFFFFF, 6, $l12, $l19, $l17, $l15, ($l7 + 192) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t52 = ($t51 === 0);
if ($t52) { break 1; }
F85::run($l3);
} while (false);
if (($addr = $l7 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t53;
__copy($__bloodpdfEngineM, $l10, ($l7 + 192) & 0xFFFFFFFF, 56);
__storeI64($l0 + 80, $l30);
__storeI32($l0 + 88, $l27);
if (($addr = $l7 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 64, $t54);
if (($addr = $l7 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 72, $t55);
break 2;
} while (false);
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t56;
if (($addr = $l5 + 137) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
$l28 = ($t57) ? ($l16 * $l6) : $l6;
$l22 = $l11 + $l28;
$l20 = $l22;
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t58;
if (($addr = $l5 + 138) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t59 = \ord($__bloodpdfEngineM[$addr]);
$l29 = ($t59) ? ($l18 * $l6) : $l6;
$l23 = $l13 + $l29;
$l21 = $l23;
do {
if (($addr = $l5 + 144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t60 = \ord($__bloodpdfEngineM[$addr]);
$t61 = $t60;
if ($t61) { break 1; }
if (($addr = $l5 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t62;
do {
do {
if (($addr = $l5 + 136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t63 = \ord($__bloodpdfEngineM[$addr]);
$t64 = ($t63 !== 1);
if ($t64) { break 1; }
$l6 = $l16 * $l6;
if (($addr = $l5 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $l18 * $t65;
break 2;
} while (false);
if (($addr = $l5 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t66;
} while (false);
$l21 = $l13 + $l14;
$l20 = $l11 + $l6;
} while (false);
do {
do {
if (($addr = $l5 + 142) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t67 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t67;
$t68 = ($l3 !== 4);
if ($t68) { break 1; }
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t69;
if (($addr = $l5 + 140) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t70 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t70;
$l11 = ($l3) ? ($l18 * $l6) : $l6;
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t71;
$l14 = $l16 * $l6;
if (($addr = $l5 + 139) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t72 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t72;
$l6 = ($l27) ? $l14 : $l6;
if (($addr = $l5 + 141) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t73 = \ord($__bloodpdfEngineM[$addr]);
$t74 = ($t73 === 0);
if ($t74) { break 2; }
$l6 = ($l27 & $l3) ? $l14 : $l6;
break 2;
} while (false);
$l13 = \abs($l28);
$l6 = $l13;
do {
$l14 = $l16 - $l28;
$l11 = \abs($l14);
$t75 = ($l13 < $l11);
if ($t75) { break 1; }
$l6 = $l13;
$t76 = ($l14 != $l14);
if ($t76) { break 1; }
$l6 = $l11;
$t77 = ($l13 != $l11);
if ($t77) { break 1; }
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
} while (false);
do {
$t78 = ($l13 > $l11);
if ($t78) { break 1; }
$t79 = ($l14 != $l14);
if ($t79) { break 1; }
do {
$t80 = ($l13 == $l11);
if ($t80) { break 1; }
$l13 = $l11;
break 2;
} while (false);
$l13 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) & (\unpack('q', \pack('e', $l13))[1]))))[1];
} while (false);
$l14 = \abs($l29);
$l11 = $l14;
do {
$l21 = $l18 - $l29;
$l20 = \abs($l21);
$t81 = ($l14 < $l20);
if ($t81) { break 1; }
$l11 = $l14;
$t82 = ($l21 != $l21);
if ($t82) { break 1; }
$l11 = $l20;
$t83 = ($l14 != $l20);
if ($t83) { break 1; }
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
} while (false);
do {
$t84 = ($l14 > $l20);
if ($t84) { break 1; }
$t85 = ($l21 != $l21);
if ($t85) { break 1; }
do {
$t86 = ($l14 == $l20);
if ($t86) { break 1; }
$l14 = $l20;
break 2;
} while (false);
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
} while (false);
do {
do {
do {
do {
do {
do {
if (($addr = $l5 + 141) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t87 = \ord($__bloodpdfEngineM[$addr]);
$t88 = ($t87 === 0);
if ($t88) { break 1; }
do {
do {
do {
do {
$t89 = $l3;
if ($t89 === 0) { break 2; } elseif ($t89 === 1) { break 3; } elseif ($t89 === 2) { break 4; } elseif ($t89 === 3) { break 1; } elseif ($t89 === 4) { break 1; } else { break 2; }
} while (false);
$t90 = F911::run($l13, $l14);
$l11 = $t90;
break 7;
} while (false);
$t91 = ($l6 < $l11);
if ($t91) { break 7; }
$t92 = ($l11 != $l11);
if ($t92) { break 7; }
$t93 = ($l6 != $l11);
if ($t93) { break 6; }
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
break 6;
} while (false);
$t94 = ($l13 > $l14);
if ($t94) { break 3; }
$t95 = ($l14 != $l14);
if ($t95) { break 3; }
do {
$t96 = ($l13 == $l14);
if ($t96) { break 1; }
$l11 = $l14;
$l6 = $l14;
break 8;
} while (false);
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l13))[1]))))[1];
break 5;
} while (false);
$t97 = F911::run($l6, $l11);
$l11 = $t97;
break 4;
} while (false);
$l21 = $l23;
$l20 = $l22;
do {
do {
do {
$t98 = $l3;
if ($t98 === 0) { break 9; } elseif ($t98 === 1) { break 2; } elseif ($t98 === 2) { break 1; } elseif ($t98 === 3) { break 3; } elseif ($t98 === 4) { break 3; } else { break 9; }
} while (false);
$l11 = $l11 * (1.4142135623730951);
$l6 = $l6 * (1.4142135623730951);
break 7;
} while (false);
$l11 = $l14;
break 3;
} while (false);
$l11 = $l14 * (1.4142135623730951);
$l6 = $l13 * (1.4142135623730951);
break 5;
} while (false);
$l11 = $l13;
} while (false);
$l6 = $l13;
break 3;
} while (false);
$l6 = $l11;
break 2;
} while (false);
$l11 = $l6;
} while (false);
$l21 = $l23;
$l20 = $l22;
} while (false);
do {
do {
if (($addr = $l5 + 136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t99 = \ord($__bloodpdfEngineM[$addr]);
$t100 = ($t99 !== 1);
if ($t100) { break 1; }
$l14 = $l16;
do {
$t101 = ($l16 > $l18);
if ($t101) { break 1; }
$l14 = $l16;
$t102 = ($l18 != $l18);
if ($t102) { break 1; }
$l14 = $l18;
$t103 = ($l16 != $l18);
if ($t103) { break 1; }
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
} while (false);
if (($addr = $l5 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $l14 * $t104;
break 2;
} while (false);
if (($addr = $l5 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t105;
} while (false);
$t106 = ($l6 <= (0.0001));
if ($t106) { break 1; }
$t107 = ($l11 <= (0.0001));
if ($t107) { break 1; }
$l14 = 1.0;
do {
if (($addr = $l5 + 143) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t108 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t108;
$t109 = ($l3 !== 1);
if ($t109) { break 1; }
do {
$l24 = \abs($l28);
$l16 = $l16 - $l28;
$l14 = \abs($l16);
$t110 = ($l24 > $l14);
if ($t110) { break 1; }
$t111 = ($l16 != $l16);
if ($t111) { break 1; }
do {
$t112 = ($l24 == $l14);
if ($t112) { break 1; }
$l24 = $l14;
break 2;
} while (false);
$l24 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l24))[1]))))[1];
} while (false);
do {
$l16 = \abs($l29);
$l18 = $l18 - $l29;
$l14 = \abs($l18);
$t113 = ($l16 > $l14);
if ($t113) { break 1; }
$t114 = ($l18 != $l18);
if ($t114) { break 1; }
do {
$t115 = ($l16 == $l14);
if ($t115) { break 1; }
$l16 = $l14;
break 2;
} while (false);
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
} while (false);
$l14 = 1.0;
$t116 = F911::run(__fdiv($l24, $l6), __fdiv($l16, $l11));
$l18 = $t116;
$t117 = ($l18 < (1.0));
if ($t117) { break 1; }
$t118 = ($l18 != $l18);
if ($t118) { break 1; }
$l14 = $l18;
$t119 = ($l18 != (1.0));
if ($t119) { break 1; }
$l14 = 1.0;
} while (false);
if (($addr = $l5 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F913::run(($l7 + 144) & 0xFFFFFFFF, $t120, $l9, $l3, $l6, $l14);
do {
if (($addr = $l7 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t121;
$t122 = ((1 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t122) { break 1; }
if (($addr = $l7 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t124 = ($t123 === 0);
if ($t124) { break 2; }
$t125 = __loadI6432U($l7 + 144);
F85::run($t125);
break 2;
} while (false);
$l16 = $l4 - $l21;
$l4 = $l4 - $l23;
do {
$l18 = __fdiv($l11, $l6);
$l3 = (int)(((\abs(($l18 + (-1.0)))) > (0.001)));
$t126 = ($l3 === 0);
if ($t126) { break 1; }
$l16 = $l4 + (__fdiv(($l16 - $l4), $l18));
} while (false);
if (($addr = $l7 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t127;
$t128 = F897::run($l1, $l5, $l30, 0);
$l8 = $t128;
__storeF64($l7 + 136, $l6 * $l14);
__storeF64($l7 + 120, $l22);
__storeF64($l7 + 104, $l16);
__storeF64($l7 + 96, $l20);
__storeF64($l7 + 112, (($l13 > (0.0))) ? $l13 : (0.0));
__storeF64($l7 + 128, $l4);
$t129 = F898::run($l1, 3, 0, ($l7 + 96) & 0xFFFFFFFF, 6, $l8);
$l8 = $t129;
if (($addr = $l2 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t130;
$t131 = F74::run(($l2 + 120) & 0xFFFFFFFF, 4, 3267729779);
__storeI32($t131, $l8);
__storeI64($l7 + 56, 0);
__storeI64($l7 + 48, 4607182418800017408);
__storeI328($l7 + 40, $l3);
__storeI64($l7 + 64, 0);
__storeF64($l7 + 88, $l4 * ((1.0) - $l18));
__storeI64($l7 + 80, 0);
__storeF64($l7 + 72, $l18);
F894::run(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l5, $l30, 3, ($l7 + 96) & 0xFFFFFFFF, 6, $l12, $l19, $l17, $l15, ($l7 + 40) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t133 = ($t132 === 0);
if ($t133) { break 1; }
F85::run($l5);
} while (false);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t134;
__copy($__bloodpdfEngineM, $l10, ($l7 + 40) & 0xFFFFFFFF, 56);
__storeI64($l0 + 80, $l30);
__storeI32($l0 + 88, $l27);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 64, $t135);
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 72, $t136);
$l8 = 1;
} while (false);
__storeI328($l0, $l8);
$__bloodpdfEngineG0 = ($l7 + 432) & 0xFFFFFFFF;
}
}
