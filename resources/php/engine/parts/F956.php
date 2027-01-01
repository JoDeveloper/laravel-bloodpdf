<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F956 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l8 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = F267::run($l2, 8, 2815587653);
$l9 = ($t1 & 0xFFFFFFFF);
$t2 = ($l5 <= (0.001));
if ($t2) { break 1; }
F78::run($l8, 0, 0, 0, 8, $l2, 0, 2815587653);
__storeI64($l8 + 32, 0);
__storeI32($l8 + 28, 0);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 40, $t3);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l8 + 24, $t4);
$l10 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l10 === 0);
if ($t5) { break 2; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F948::run(($l8 + 24) & 0xFFFFFFFF, $t6);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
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
$t7 = (($l6 & 255) !== 1);
if ($t7) { break 1; }
$t8 = ($l7 > (0.001));
if ($t8) { break 2; }
} while (false);
if (($addr = $l8 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t9;
if (($addr = $l8 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t10;
break 2;
} while (false);
$t11 = F267::run($l2, 8, 2815587653);
$l13 = $t11;
$l14 = ($l13 & 0xFFFFFFFF);
$l10 = 0;
if (($addr = $l8 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t12;
if (($addr = $l8 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t13;
$l15 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = ($l10 & 0xFFFFFFFF);
$l1 = ($l3 + ((($l16 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = ($l11 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l2 === $l10);
if ($t14) { break 2; }
$t15 = ($l4 === $l10);
if ($t15) { break 7; }
do {
do {
$t16 = __loadI328U((($l1 + 17) & 0xFFFFFFFF));
$t17 = $t16;
if ($t17) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
$t20 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l18 = $t20;
$t21 = (((int)(($l18 > (0.0)))) === 0);
if ($t21) { break 1; }
$t22 = !(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t22) { break 8; }
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = ($l7 * (__fdiv($l18, (100.0)))) - $t23;
$t24 = ($l18 > (0.001));
if ($t24) { break 2; }
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l17 = ($l17 + 8) & 0xFFFFFFFF;
$l16 = ($l16 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
__storeF64((($l14 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l18);
$l15 = $l15 + $l18;
continue 2;
} while (false);
break;
}
do {
$t25 = (((int)(($l15 > (0.001)))) === 0);
if ($t25) { break 1; }
$l18 = $l15;
do {
$t26 = ($l15 < $l5);
if ($t26) { break 1; }
$l18 = $l15;
$t27 = ($l5 != $l5);
if ($t27) { break 1; }
$l18 = $l5;
$t28 = ($l15 != $l5);
if ($t28) { break 1; }
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l15))[1]))))[1];
} while (false);
$l10 = 0;
$l1 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l2 === $l10);
if ($t29) { break 2; }
do {
$t30 = __loadF64((($l14 + $l1) & 0xFFFFFFFF));
$l7 = $t30;
$t31 = (((int)(($l7 > (0.001)))) === 0);
if ($t31) { break 1; }
$l17 = ($l9 + $l1) & 0xFFFFFFFF;
$l7 = $l18 * (__fdiv($l7, $l15));
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l17, $l7 + $t32);
$t33 = !(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t33) { break 6; }
$l17 = ($l11 + $l1) & 0xFFFFFFFF;
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l17, $l7 + $t34);
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F85::run($l13 & 4294967295);
$l5 = $l5 - $l18;
$t35 = (((int)(($l5 <= (0.001)))) === 0);
if ($t35) { break 2; }
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = (((int)(($t36 === 0))) === 0);
if ($t37) { break 8; }
break 9;
} while (false);
F85::run($l13 & 4294967295);
} while (false);
$l15 = 0.0;
$l13 = 0;
$l19 = (int)((($l6 & 255) === 0));
$l20 = 0;
$l21 = 0;
$l18 = 0.0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = ((($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l13 : $l12;
$l16 = ($l13 & 0xFFFFFFFF);
$l14 = ($l3 + ((($l16 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = ($l11 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l23 = $l16;
$l1 = $l14;
$l10 = $l13;
$t38 = ($l2 === $l10);
if ($t38) { break 2; }
$t39 = ($l4 === $l10);
if ($t39) { break 6; }
do {
$t40 = __loadI328U((($l1 + 17) & 0xFFFFFFFF));
$t41 = ($t40 !== 1);
if ($t41) { break 1; }
$t42 = ($l22 === $l10);
if ($t42) { break 6; }
$l13 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l14 = ($l1 + 24) & 0xFFFFFFFF;
$l16 = ($l23 + 1) & 0xFFFFFFFF;
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t43;
$l17 = ($l17 + 8) & 0xFFFFFFFF;
$t44 = ($l7 <= (0.001));
if ($t44) { continue 2; }
} while (false);
break;
}
$l13 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l17 = 0;
do {
if (($addr = $l1 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
$t46 = $t45;
if ($t46) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
$l17 = ((int)(($t47 === 0))) | $l19;
} while (false);
$t48 = !(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t48) { break 3; }
do {
$t49 = __loadF64((($l11 + (($l23 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t49;
$t50 = (((int)(($l7 > (0.001)))) === 0);
if ($t50) { break 1; }
$l18 = ($l17) ? ($l18 + $l7) : $l18;
$l15 = $l15 + $l7;
continue 3;
} while (false);
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$l21 = (\is_int($v64 = $l21 + $l17) ? $v64 : __add64($l21, $l17));
continue 2;
} while (false);
break;
}
$t51 = (((int)(($l18 > (0.001)))) === 0);
if ($t51) { break 7; }
$l13 = 0;
$l16 = $l6 & 255;
$l22 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = ($l13 & 0xFFFFFFFF);
$l1 = ($l3 + ((($l17 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = ($l11 + (($l17 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = $l13;
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t52 = ($l2 === $l10);
if ($t52) { break 2; }
$t53 = ($l4 === $l10);
if ($t53) { break 3; }
do {
do {
$t54 = __loadI328U((($l1 + 17) & 0xFFFFFFFF));
$t55 = ($t54 !== 1);
if ($t55) { break 1; }
$t56 = !(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t56) { break 6; }
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t58 = ($t57 <= (0.001));
if ($t58) { break 2; }
} while (false);
$t59 = __loadI328U((($l1 + 16) & 0xFFFFFFFF));
$t60 = $t59;
if ($t60) { break 1; }
do {
$t61 = ($l16 === 0);
if ($t61) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t62 = \ord($__bloodpdfEngineM[$addr]);
$t63 = $t62 & 255;
if ($t63) { break 2; }
} while (false);
$t64 = !(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t64) { break 6; }
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t66 = ($t65 > (0.001));
if ($t66) { break 10; }
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l17 = ($l17 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l10 = 0;
$l23 = $l6 & 255;
$t67 = F619::run($l5);
$l15 = $t67;
$l5 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = ($l10 & 0xFFFFFFFF);
$l1 = ($l3 + ((($l16 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = ($l11 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t68 = ($l2 === $l10);
if ($t68) { break 18; }
$t69 = ($l4 === $l10);
if ($t69) { break 8; }
do {
do {
do {
$t70 = __loadI328U((($l1 + 17) & 0xFFFFFFFF));
$l14 = $t70;
$t71 = ($l14 !== 1);
if ($t71) { break 1; }
$t72 = !(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t72) { break 9; }
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t74 = ($t73 <= (0.001));
if ($t74) { break 2; }
} while (false);
$t75 = __loadI328U((($l1 + 16) & 0xFFFFFFFF));
$t76 = $t75;
if ($t76) { break 1; }
do {
$t77 = ($l23 === 0);
if ($t77) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t78 = \ord($__bloodpdfEngineM[$addr]);
$t79 = $t78 & 255;
if ($t79) { break 2; }
} while (false);
$t80 = !(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t80) { break 9; }
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t81;
$t82 = ($l7 > (0.001));
if ($t82) { break 2; }
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l17 = ($l17 + 8) & 0xFFFFFFFF;
$l16 = ($l16 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
do {
$t83 = ($l10 !== $l22);
if ($t83) { break 1; }
$l7 = 0.0;
$t84 = (((int)(($l5 >= (0.0)))) === 0);
if ($t84) { break 2; }
$t85 = ($l5 == (0.0));
if ($t85) { break 2; }
$l7 = $l5;
break 2;
} while (false);
$t86 = F619::run($l15 * (__fdiv($l7, $l18)));
$l7 = $t86;
$l5 = $l5 - $l7;
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$t87 = $l14;
if ($t87) { continue 1; }
$l1 = ($l9 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l1, $l7 + $t88);
continue 1;
}
} while (false);
F48::run(1407793826, 253);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 258);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 283);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 308);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 333);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 303);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l22 = $l10;
continue 1;
}
} while (false);
F48::run(1407793826, 202);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 175);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$t89 = ($l21 === 0);
if ($t89) { break 1; }
$l7 = __fdiv($l5, (__u64tof($l21)));
$l10 = 0;
$l1 = 0;
$l17 = $l6 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t90 = ($l2 === $l10);
if ($t90) { break 1; }
$t91 = ($l4 !== $l10);
if ($t91) { break 2; }
F48::run(1407793826, 396);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t93 = (((int)(($t92 === 0))) === 0);
if ($t93) { break 9; }
break 10;
} while (false);
do {
$t94 = __loadI328U((($l3 + 17) & 0xFFFFFFFF));
$t95 = $t94;
if ($t95) { break 1; }
$t96 = __loadI328U((($l3 + 16) & 0xFFFFFFFF));
$t97 = $t96;
if ($t97) { break 1; }
do {
$t98 = ($l17 === 0);
if ($t98) { break 1; }
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t99 = \ord($__bloodpdfEngineM[$addr]);
$t100 = $t99 & 255;
if ($t100) { break 2; }
} while (false);
$t101 = !(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t101) { break 4; }
$t102 = __loadF64((($l11 + $l1) & 0xFFFFFFFF));
$t103 = (((int)(($t102 <= (0.001)))) === 0);
if ($t103) { break 1; }
$l16 = ($l9 + $l1) & 0xFFFFFFFF;
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l16, $l7 + $t104);
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t105 = (((int)(($l15 > (0.001)))) === 0);
if ($t105) { break 1; }
$l1 = ($l3 + 17) & 0xFFFFFFFF;
$l10 = 0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t106 = ($l2 === $l10);
if ($t106) { break 1; }
$t107 = ($l4 !== $l10);
if ($t107) { break 2; }
F48::run(1407793826, 448);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t109 = (((int)(($t108 === 0))) === 0);
if ($t109) { break 9; }
break 10;
} while (false);
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t110 = \ord($__bloodpdfEngineM[$addr]);
$t111 = $t110;
if ($t111) { break 1; }
$t112 = !(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t112) { break 5; }
$t113 = __loadF64((($l11 + $l17) & 0xFFFFFFFF));
$l7 = $t113;
$t114 = (((int)(($l7 > (0.001)))) === 0);
if ($t114) { break 1; }
$l3 = ($l9 + $l17) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l3, ($l5 * (__fdiv($l7, $l15))) + $t115);
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l17 = ($l17 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t116 = ($l20 === 0);
if ($t116) { break 4; }
$l1 = ($l3 + 17) & 0xFFFFFFFF;
$l7 = __fdiv($l5, (__u64tof($l20)));
$l10 = 0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t117 = ($l2 === $l10);
if ($t117) { break 1; }
$t118 = ($l4 !== $l10);
if ($t118) { break 2; }
F48::run(1407793826, 494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t120 = (((int)(($t119 === 0))) === 0);
if ($t120) { break 8; }
break 9;
} while (false);
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t121 = \ord($__bloodpdfEngineM[$addr]);
$t122 = $t121;
if ($t122) { break 1; }
$t123 = !(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t123) { break 5; }
$t124 = __loadF64((($l11 + $l17) & 0xFFFFFFFF));
$t125 = (((int)(($t124 <= (0.001)))) === 0);
if ($t125) { break 1; }
$l3 = ($l9 + $l17) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l3, $l7 + $t126);
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l17 = ($l17 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1407793826, 421);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 456);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 499);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t128 = (((int)(($t127 === 0))) === 0);
if ($t128) { break 2; }
break 3;
} while (false);
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t130 = ($t129 === 0);
if ($t130) { break 2; }
} while (false);
F85::run($l11);
} while (false);
__storeI64($l0 + 16, $l2);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l9);
$__bloodpdfEngineG0 = ($l8 + 48) & 0xFFFFFFFF;
}
}
