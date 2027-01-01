<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F604 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
do {
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
do {
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
$l7 = ($l6 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 3084) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 !== 2);
if ($t5) { break 1; }
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$s0 = $t6;
return $s0;
} while (false);
do {
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t8;
$t9 = !(($l5 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
if (($addr = $l2 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t10 + ((($l5 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t11;
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t12;
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t13;
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t14;
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t15;
$t16 = ($l12 !== 6);
if ($t16) { break 3; }
$t17 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l13 = $t17;
$t18 = ($l13 === 0);
if ($t18) { break 3; }
if (($addr = $l7 + 3079) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$l14 = ($t19) ? (0.0) : ($l11 + $l9);
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __mul32((($l15 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l13 === $l15);
if ($t20) { break 5; }
do {
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t21;
$l17 = ($l16 + $l5) & 0xFFFFFFFF;
$t22 = __loadI328U((($l17 + 102) & 0xFFFFFFFF));
$l18 = $t22;
$t23 = ($l18 + 4294967289) & 0xFFFFFFFF;
if ($t23 === 0) { break 3; } elseif ($t23 === 1) { break 2; } elseif ($t23 === 2) { break 9; } elseif ($t23 === 3) { break 6; } else { break 1; }
} while (false);
$t24 = $l18;
if ($t24) { break 8; }
$l17 = ($l16 + $l5) & 0xFFFFFFFF;
$t25 = __loadI32((($l17 + 84) & 0xFFFFFFFF));
$l19 = $t25;
$t26 = !(($l19 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t26) { break 3; }
$l19 = ($l6 + ((($l19 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t27 = __loadI328U((($l19 + 3035) & 0xFFFFFFFF));
$t28 = ($t27 !== 17);
if ($t28) { break 4; }
$t29 = __loadI328U((($l19 + 3094) & 0xFFFFFFFF));
$t30 = ($t29 === 0);
if ($t30) { break 2; }
break 4;
} while (false);
do {
$t31 = __loadI64((($l17 + 40) & 0xFFFFFFFF));
$t32 = ($t31 === 0);
if ($t32) { break 1; }
if (($addr = $l17 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t33;
break 6;
} while (false);
$t34 = __loadI328U((($l17 + 103) & 0xFFFFFFFF));
$t35 = ($t34 !== 1);
if ($t35) { break 3; }
$l20 = 20.0;
break 6;
} while (false);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
if (($addr = $l17 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $l14 + $t36;
continue 8;
} while (false);
F48::run(961735950, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t37 = ($l18 !== 10);
if ($t37) { break 4; }
} while (false);
$l5 = ($l16 + $l5) & 0xFFFFFFFF;
} while (false);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t38;
} while (false);
$l14 = $l14 + $l20;
$t39 = (((int)(($l14 > (0.0)))) === 0);
if ($t39) { break 6; }
do {
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t40;
$t41 = ($l9 < $l3);
if ($t41) { break 1; }
$t42 = ($l3 != $l3);
if ($t42) { break 1; }
do {
$t43 = ($l9 == $l3);
if ($t43) { break 1; }
$l9 = $l3;
break 2;
} while (false);
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
} while (false);
$t44 = ($l14 < $l9);
if ($t44) { break 7; }
$t45 = ($l9 != $l9);
if ($t45) { break 7; }
do {
$t46 = ($l14 == $l9);
if ($t46) { break 1; }
$s0 = $l9;
return $s0;
} while (false);
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l9))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
break 7;
} while (false);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
F48::run(961735950, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(961735950, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t47;
$t48 = ($l14 <= $l3);
if ($t48) { break 1; }
do {
do {
do {
do {
$t49 = F572::run($l0);
$t50 = $t49 & 1;
if ($t50) { break 1; }
$t51 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$t52 = (((int)(($t51 === 0))) === 0);
if ($t52) { break 2; }
break 3;
} while (false);
$t53 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l15 = $t53;
$t54 = ($l15 === 0);
if ($t54) { break 2; }
if (($addr = $l7 + 2996) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t55;
$l13 = ((($l5 > 1)) ? $l5 : 1);
$l15 = ((($l15 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l15 : $l13;
$l14 = $l11 + $l9;
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($t56 + 24) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t57 = ($l15 === 0);
if ($t57) { break 2; }
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $l14 + $t58;
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t59 = ($l14 < $l3);
if ($t59) { break 4; }
$t60 = ($l3 != $l3);
if ($t60) { break 4; }
$t61 = ($l14 != $l3);
if ($t61) { break 3; }
$s0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
return $s0;
} while (false);
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t62;
do {
do {
$t63 = (($l12 & 14) !== 4);
if ($t63) { break 1; }
$t64 = F604::run($l0, $l1, $l2, $l3);
$l14 = $t64;
break 2;
} while (false);
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t65;
} while (false);
$l14 = ($l11 + $l9) + $l14;
$t66 = ($l14 < $l3);
if ($t66) { break 3; }
$t67 = ($l3 != $l3);
if ($t67) { break 3; }
$t68 = ($l14 != $l3);
if ($t68) { break 2; }
$s0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
return $s0;
} while (false);
do {
$t69 = $l12;
if ($t69) { break 1; }
$t70 = F168::run($l7);
$t71 = $t70 & 1;
if ($t71) { break 1; }
$t72 = __loadI64((($l7 + 1936) & 0xFFFFFFFF));
$t73 = ($t72 !== 0);
if ($t73) { break 1; }
$t74 = F546::run($l7);
$t75 = $t74 & 1;
if ($t75) { break 1; }
if (($addr = $l7 + 3038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t76 = \ord($__bloodpdfEngineM[$addr]);
$t77 = $t76;
if ($t77) { break 1; }
if (($addr = $l7 + 2792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t79 = ($t78 < (0.999));
if ($t79) { break 1; }
do {
if (($addr = $l0 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t81 = $t80;
if ($t81) { break 1; }
$l3 = $l11 + $l9;
$l3 = (($l3 > (0.0))) ? $l3 : (0.0);
$t82 = ($l14 < $l3);
if ($t82) { break 4; }
$t83 = ($l3 != $l3);
if ($t83) { break 4; }
do {
$t84 = ($l14 == $l3);
if ($t84) { break 1; }
$s0 = $l3;
return $s0;
} while (false);
$s0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
return $s0;
} while (false);
do {
do {
if (($addr = $l7 + 3050) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t85 = \ord($__bloodpdfEngineM[$addr]);
$t86 = ($t85 !== 1);
if ($t86) { break 1; }
if (($addr = $l7 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t87 * $t88;
break 2;
} while (false);
if (($addr = $l7 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t89;
} while (false);
$l9 = ($l11 + $l9) + $l20;
$t90 = (((int)(($l14 > (($l8 + ($l10 + $l9)) + (0.5))))) === 0);
if ($t90) { break 1; }
$t91 = ($l14 < $l9);
if ($t91) { break 3; }
$t92 = ($l9 != $l9);
if ($t92) { break 3; }
do {
$t93 = ($l14 == $l9);
if ($t93) { break 1; }
$s0 = $l9;
return $s0;
} while (false);
$s0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l9))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
return $s0;
} while (false);
$t94 = ($l14 < $l3);
if ($t94) { break 2; }
$t95 = ($l3 != $l3);
if ($t95) { break 2; }
$t96 = ($l14 != $l3);
if ($t96) { break 1; }
$s0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
return $s0;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
return $l14;
}
}
