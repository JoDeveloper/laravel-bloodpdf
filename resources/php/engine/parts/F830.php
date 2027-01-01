<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F830 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
$l7 = ($l6 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = __loadI328U((($l7 + 3084) & 0xFFFFFFFF));
$l5 = $t4;
$t5 = F781::run($l0, $l1);
$l8 = $t5;
$t6 = ($l3 > 7);
if ($t6) { break 3; }
$t7 = ($l8 === 0);
if ($t7) { break 3; }
if (($addr = $l1 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t8;
$t9 = F580::run($l9);
$t10 = $t9 & 1;
if ($t10) { break 3; }
do {
$t11 = (($l5 & 255) !== 2);
if ($t11) { break 1; }
$t12 = (($l2 & 1) === 0);
if ($t12) { break 7; }
} while (false);
if (($addr = $l0 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t13;
if (($addr = $l1 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t14;
$l11 = $l5;
$t15 = (($l9 & 255) !== 6);
if ($t15) { break 2; }
do {
$t16 = !(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t17;
$l5 = ($l12 + ((($l5 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t18 + $t19;
$l14 = ($l3 + 1) & 0xFFFFFFFF;
$l9 = ($l4 & 0xFFFFFFFF);
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t20;
$l15 = 0.0;
$l2 = 0;
$l3 = 0;
$l16 = 0.0;
$l17 = 0.0;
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
$t21 = ($l8 === 0);
if ($t21) { break 1; }
do {
do {
do {
do {
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t22 + $l3) & 0xFFFFFFFF;
$t23 = __loadI328U((($l5 + 102) & 0xFFFFFFFF));
$t24 = ($t23 + 4294967289) & 0xFFFFFFFF;
if ($t24 === 0) { break 1; } elseif ($t24 === 1) { break 2; } elseif ($t24 === 2) { break 12; } elseif ($t24 === 3) { break 3; } else { break 4; }
} while (false);
$t25 = __loadF64((($l5 + 24) & 0xFFFFFFFF));
$l16 = $l16 + $t25;
break 11;
} while (false);
$t26 = $l2 & 1;
if ($t26) { break 9; }
do {
$t27 = __loadI64((($l5 + 40) & 0xFFFFFFFF));
$t28 = (((int)(($t27 === 0))) === 0);
if ($t28) { break 1; }
$l2 = 0;
break 11;
} while (false);
$t29 = __loadI32((($l5 + 32) & 0xFFFFFFFF));
$l5 = $t29;
$t30 = F823::run($l5);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 8; }
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 !== 1);
if ($t33) { break 8; }
if (($addr = $l5 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t34;
$t35 = __loadI64((($l7 + 40) & 0xFFFFFFFF));
$t36 = ($t35 === 0);
if ($t36) { break 8; }
$l2 = 1;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t37;
$t38 = F830::run($l0, $l7, 1, $l14);
$l18 = $t38;
$t39 = ($l15 < $l18);
if ($t39) { break 10; }
$t40 = ($l18 != $l18);
if ($t40) { break 10; }
do {
$t41 = ($l15 == $l18);
if ($t41) { break 1; }
$l15 = $l18;
break 11;
} while (false);
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | (\unpack('q', \pack('e', $l15))[1]))))[1];
break 10;
} while (false);
$t42 = $l2 & 1;
if ($t42) { break 8; }
$t43 = F823::run($l5);
$t44 = (($t43 & 1) === 0);
if ($t44) { break 6; }
$t45 = __loadI64((($l5 + 40) & 0xFFFFFFFF));
$t46 = ($t45 !== 1);
if ($t46) { break 6; }
$t47 = __loadI32((($l5 + 32) & 0xFFFFFFFF));
$l7 = $t47;
$t48 = __loadI64((($l7 + 40) & 0xFFFFFFFF));
$t49 = ($t48 === 0);
if ($t49) { break 6; }
$l2 = 1;
$t50 = __loadF64((($l5 + 24) & 0xFFFFFFFF));
$l15 = $t50;
$t51 = F830::run($l0, $l7, 1, $l14);
$l18 = $t51;
$t52 = ($l15 < $l18);
if ($t52) { break 9; }
$t53 = ($l18 != $l18);
if ($t53) { break 9; }
do {
$t54 = ($l15 == $l18);
if ($t54) { break 1; }
$l15 = $l18;
break 10;
} while (false);
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | (\unpack('q', \pack('e', $l15))[1]))))[1];
break 9;
} while (false);
$t55 = __loadI32((($l5 + 84) & 0xFFFFFFFF));
$l7 = $t55;
$t56 = ($l7 >= $l9);
if ($t56) { break 2; }
$t57 = __loadI328U((((($l6 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3094) & 0xFFFFFFFF));
$t58 = $t57;
if ($t58) { break 8; }
$t59 = __loadI32((($l5 + 88) & 0xFFFFFFFF));
$l7 = $t59;
$t60 = !(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t60) { break 3; }
$l7 = ($l12 + ((($l7 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t62 = __loadF64((($l5 + 24) & 0xFFFFFFFF));
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = (($l17 + $t61) + $t62) + $t63;
break 8;
} while (false);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t64;
$l16 = $l15 + ($l16 + ($l13 + $l17));
$t65 = (((int)(($l16 > (0.0)))) === 0);
if ($t65) { break 14; }
$t66 = ($l16 < $l18);
if ($t66) { break 3; }
$t67 = ($l18 != $l18);
if ($t67) { break 3; }
$t68 = ($l16 != $l18);
if ($t68) { break 14; }
$s0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
return $s0;
} while (false);
F48::run(1915250503, 216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1915250503, 226);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$s0 = $l16;
return $s0;
} while (false);
$t69 = __loadF64((($l5 + 24) & 0xFFFFFFFF));
$l15 = $t69;
break 2;
} while (false);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t70;
} while (false);
$l2 = 1;
} while (false);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1915250503, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1915250503, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$t71 = !(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t71) { break 1; }
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t72;
$l5 = ($l6 + ((($l5 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t73 + $t74;
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t77 = __loadI328U((($l7 + 3085) & 0xFFFFFFFF));
$l18 = $l16 + (($t77) ? ($t75 + $t76) : (0.0));
do {
$t78 = F624::run($l1, $l8);
$t79 = (($t78 & 1) === 0);
if ($t79) { break 1; }
$t80 = __loadI32((($l7 + 2996) & 0xFFFFFFFF));
$l3 = $t80;
$l4 = ((($l3 > 1)) ? $l3 : 1);
$t81 = !(($l4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t81) { break 6; }
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t82;
$l16 = 0.0;
$l3 = 24;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t83 = ($l4 === 0);
if ($t83) { break 2; }
$t84 = ($l8 === 0);
if ($t84) { break 5; }
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t86 = __loadF64((($t85 + $l3) & 0xFFFFFFFF));
$l16 = $l16 + $t86;
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$s0 = $l18 + $l16;
return $s0;
} while (false);
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t88 = ($t87 === 0);
if ($t88) { break 3; }
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t89;
do {
do {
$t90 = (($l2 & 1) === 0);
if ($t90) { break 1; }
if (($addr = $l5 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t91;
$t92 = !(($l1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t92) { break 6; }
$t93 = __loadF64((($l6 + ((($l1 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l16 = $t93;
break 2;
} while (false);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t94 - ($l16 + $t95);
} while (false);
$t96 = F830::run($l0, $l5, 0, ($l3 + 1) & 0xFFFFFFFF);
$s0 = ($l18 + $l16) + $t96;
return $s0;
} while (false);
F48::run(1915250503, 272);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1915250503, 345);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1915250503, 357);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1915250503, 364);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t97 = (($l2 & 1) === 0);
if ($t97) { break 4; }
break 2;
} while (false);
$t98 = (($l2 & 1) === 0);
if ($t98) { break 3; }
$t99 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$t100 = ($t99 === 0);
if ($t100) { break 3; }
} while (false);
$t101 = F829::run($l0, $l1);
$l18 = $t101;
} while (false);
$s0 = $l18;
return $s0;
} while (false);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
return $t102;
}
}
