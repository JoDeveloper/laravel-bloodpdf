<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F577 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l4 > 255);
if ($t0) { break 5; }
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$l6 = $l1 + (0.02);
$t2 = ($l5 <= $l6);
if ($t2) { break 5; }
do {
$t3 = (((int)(($l1 <= (0.02)))) === 0);
if ($t3) { break 1; }
$t4 = $l4;
if ($t4) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
do {
do {
do {
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
$t7 = !(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
if (($addr = $l2 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t8;
$l10 = 1;
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t9;
$t10 = F580::run($l11);
$t11 = $t10 & 1;
if ($t11) { break 10; }
$l12 = ($l9 + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l12 + 3084) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = ($t12 === 2);
if ($t13) { break 10; }
$l10 = 0;
do {
$t14 = $l11;
if ($t14 === 0) { break 1; } elseif ($t14 === 1) { break 11; } elseif ($t14 === 2) { break 11; } elseif ($t14 === 3) { break 11; } elseif ($t14 === 4) { break 1; } else { break 11; }
} while (false);
if (($addr = $l12 + 3085) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = $t15;
if ($t16) { break 9; }
do {
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t17;
if (($addr = $l0 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t18;
$t19 = !(($l10 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t19) { break 1; }
if (($addr = $l3 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t20;
$l10 = ($l14 + ((($l10 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l10 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t21 + $t22;
if (($addr = $l10 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t23;
if (($addr = $l10 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t24;
do {
$l8 = ($l0 + 40) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = ($t25 !== 0);
if ($t26) { break 1; }
do {
do {
if (($addr = $l0 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t28 = ($t27 === 0);
if ($t28) { break 1; }
do {
if (($addr = $l12 + 3050) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$t30 = ($t29 !== 1);
if ($t30) { break 1; }
if (($addr = $l12 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = $t31 * $t32;
break 3;
} while (false);
if (($addr = $l12 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = $t33;
break 2;
} while (false);
$t34 = F564::run($l12);
$l1 = ($t34 & 1) ? (0.0) : ($l17 + $l16);
} while (false);
$s0 = (int)((($l15 + $l1) > $l6));
return $s0;
} while (false);
$t35 = F603::run($l0, $l2);
$l18 = $t35;
do {
do {
do {
do {
$l19 = (int)(($l11 !== 4));
$t36 = $l19;
if ($t36) { break 1; }
$t37 = (($l18 & 1) === 0);
if ($t37) { break 2; }
} while (false);
$t38 = $l18 & 1;
if ($t38) { break 2; }
break 8;
} while (false);
$t39 = (($l17 + $l16) <= (0.0));
if ($t39) { break 2; }
break 5;
} while (false);
$t40 = F790::run($l0, $l2);
$t41 = $t40 & 1;
if ($t41) { break 5; }
} while (false);
$t42 = F564::run($l12);
$t43 = $t42 & 1;
if ($t43) { break 3; }
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t44;
$l21 = 0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t45;
$l23 = $l22;
$l24 = $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = $l24;
$l10 = ((__mul32((($l21 & 0xFFFFFFFF)), 104)) + 84) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t46 = ($l20 === $l21);
if ($t46) { break 2; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t47;
$l11 = ($l26 + $l10) & 0xFFFFFFFF;
$l27 = ($l10 + 104) & 0xFFFFFFFF;
$l10 = $l27;
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t49 = F791::run($t48, $l2);
$t50 = $t49 & 1;
if ($t50) { continue 1; }
break;
}
$l10 = ((($l26 + $l27) & 0xFFFFFFFF) + 4294967108) & 0xFFFFFFFF;
if (($addr = $l10 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t51;
$t52 = !(($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t52) { break 2; }
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t53 + $t54;
$t55 = ($l25 > $l28);
if ($t55) { break 3; }
$t56 = ($l28 != $l28);
if ($t56) { break 3; }
$l24 = $l28;
$t57 = ($l25 != $l28);
if ($t57) { break 4; }
$l24 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l25))[1]))))[1];
break 4;
} while (false);
$t58 = (((int)((($l25 - $l22) <= $l6))) === 0);
if ($t58) { break 7; }
$l10 = 1;
$t59 = (((int)(($l5 > (($l16 + ($l17 + ($l23 - $l22))) + (0.02))))) === 0);
if ($t59) { break 15; }
break 7;
} while (false);
F48::run(35298229, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l24 = $l25;
} while (false);
$t60 = __loadF64((((($l14 + ((($l11 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$l25 = $l28 + $t60;
$t61 = ($l23 > $l25);
if ($t61) { continue 1; }
$t62 = ($l25 != $l25);
if ($t62) { continue 1; }
$l23 = (($l23 == $l25)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1]) : $l25;
continue 1;
}
} while (false);
F48::run(35298229, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(35298229, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t63 = (($l18 & 1) === 0);
if ($t63) { break 2; }
} while (false);
$l26 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = $l15 + (0.02);
$t64 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l21 = $t64;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t65 = ($l21 === 0);
if ($t65) { break 7; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($t66 + $l8) & 0xFFFFFFFF;
$t67 = __loadF64((($l11 + 8) & 0xFFFFFFFF));
$l16 = $t67;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t68;
do {
$t69 = __loadI32((($l11 + 84) & 0xFFFFFFFF));
$t70 = F791::run($t69, $l2);
$t71 = $t70 & 1;
if ($t71) { break 1; }
$l16 = $l16 - $l17;
$t72 = (((int)(($l15 > $l6))) ^ 4294967295) & (((int)(($l16 <= $l5))) ^ 1);
if ($t72) { break 1; }
$l10 = 1;
$t73 = F577::run($l11, $l1 - $l16, $l2, $l3, $l26);
$t74 = $t73 & 1;
if ($t74) { break 9; }
} while (false);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l8 = ($l8 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l21 = 0;
$l10 = 84;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t75;
$l11 = (int)(!(($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)));
$t76 = $l11;
if ($t76) { break 2; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t78 = __loadI32((($t77 + $l10) & 0xFFFFFFFF));
$t79 = F791::run($t78, $l2);
$t80 = (($t79 & 1) === 0);
if ($t80) { break 2; }
$l10 = ($l10 + 104) & 0xFFFFFFFF;
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
continue 1;
}
} while (false);
$t81 = ($l21 === $l20);
if ($t81) { break 5; }
do {
do {
do {
$t82 = ($l19 === 0);
if ($t82) { break 1; }
do {
do {
$t83 = !(($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t83) { break 1; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t84;
$l8 = ($l21 & 0xFFFFFFFF);
$t85 = __loadI32((((($l10 + ((($l8 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF));
$l11 = $t85;
$t86 = (($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t86) { break 2; }
F48::run(35298229, 321);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(35298229, 327);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t87 = (((int)(($l15 <= $l6))) === 0);
if ($t87) { break 3; }
$t88 = __loadF64((($l14 + ((($l11 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l15 = ($l15 + $t88) + (0.02);
break 2;
} while (false);
$t89 = (((int)(($l15 <= $l6))) === 0);
if ($t89) { break 2; }
$t90 = $l11;
if ($t90) { break 4; }
$l8 = ($l21 & 0xFFFFFFFF);
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t91;
$l15 = 0.02;
} while (false);
$t92 = __loadF64((((($l10 + ((($l8 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t94 = (($t92 - $t93) > $l15);
if ($t94) { break 6; }
} while (false);
do {
do {
$t95 = F572::run($l0);
$t96 = (($t95 & 1) === 0);
if ($t96) { break 1; }
if (($addr = $l12 + 2996) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t97;
$l21 = ((($l10 > 1)) ? $l10 : 1);
$l21 = ((($l20 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? $l20 : $l21;
$l20 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$t98 = !(($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t98) { break 2; }
F45::run(35298229, 364);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t99 = !(($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t99) { break 4; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t100 + (__mul32((($l21 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if (($addr = $l8 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t101;
$t102 = !(($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t102) { break 5; }
$l10 = 0;
$t103 = __loadI328U((((($l9 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3087) & 0xFFFFFFFF));
$t104 = $t103;
if ($t104) { break 7; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = $l1 - ($t105 - $t106);
$l0 = $l8;
continue 2;
} while (false);
break;
}
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t107 + (__mul32((($l20 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$s0 = (int)(((($t108 + $t109) - $t110) > $l6));
return $s0;
} while (false);
F48::run(35298229, 342);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(35298229, 393);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(35298229, 399);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 0;
} while (false);
return $l10;
}
}
