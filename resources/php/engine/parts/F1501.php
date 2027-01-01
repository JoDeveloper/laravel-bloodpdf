<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1501 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0.0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l12 <= (0.001));
if ($t0) { break 1; }
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = F267::run($l3, 1, 2621328133);
$l15 = $t2;
do {
$t3 = (($l13 & 1) === 0);
if ($t3) { break 1; }
$l16 = ($l15 & 0xFFFFFFFF);
$l17 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l18 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l18 === $l17);
if ($t4) { break 3; }
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : __add64($l18, 1));
$l19 = 0.0;
$l20 = 0;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = ($l20 & 0xFFFFFFFF);
$l13 = ($l16 + $l21) & 0xFFFFFFFF;
$l21 = ($l2 + (($l21 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l3 === $l20);
if ($t5) { break 2; }
do {
do {
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = $t6;
if ($t7) { break 1; }
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t8;
$t9 = !(($l22 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t9) { break 6; }
$l23 = ($l22 & 0xFFFFFFFF);
$t10 = __loadI328U((($l6 + $l23) & 0xFFFFFFFF));
$t11 = $t10;
if ($t11) { break 2; }
$t12 = !(($l22 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t12) { break 7; }
$t13 = !(($l22 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t13) { break 8; }
$l24 = ($l23 << (3 & 31)) & 0xFFFFFFFF;
$t14 = __loadF64((($l0 + $l24) & 0xFFFFFFFF));
$t15 = __loadF64((($l4 + $l24) & 0xFFFFFFFF));
$t16 = (((int)(($t14 >= ($t15 + (-0.0001))))) === 0);
if ($t16) { break 2; }
__storeI328($l13, 1);
} while (false);
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l21 = ($l21 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$l25 = 1.0;
do {
$t17 = (($l14 & 1) === 0);
if ($t17) { break 1; }
$t18 = !(($l22 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t18) { break 7; }
do {
$t19 = __loadF64((($l10 + (($l23 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = $t19;
$t20 = ($l25 < (0.0001));
if ($t20) { break 1; }
$t21 = ($l25 != $l25);
if ($t21) { break 1; }
$t22 = ($l25 != (0.0001));
if ($t22) { break 2; }
} while (false);
$l25 = 0.0001;
} while (false);
$l19 = $l19 + $l25;
continue 2;
} while (false);
break;
}
$t23 = ($l19 <= (0.0));
if ($t23) { break 13; }
$t24 = ($l12 <= (0.001));
if ($t24) { break 13; }
$l26 = 0;
$l27 = 0.0;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = ($l20 & 0xFFFFFFFF);
$l13 = ($l16 + $l21) & 0xFFFFFFFF;
$l21 = ($l2 + (($l21 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l3 === $l20);
if ($t25) { break 2; }
do {
do {
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$t27 = $t26;
if ($t27) { break 1; }
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t28;
$l25 = 1.0;
do {
$t29 = (($l14 & 1) === 0);
if ($t29) { break 1; }
$t30 = !(($l22 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t30) { break 11; }
do {
$t31 = __loadF64((($l10 + (((($l22 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = $t31;
$t32 = ($l25 < (0.0001));
if ($t32) { break 1; }
$t33 = ($l25 != $l25);
if ($t33) { break 1; }
$t34 = ($l25 != (0.0001));
if ($t34) { break 2; }
} while (false);
$l25 = 0.0001;
} while (false);
$t35 = !(($l22 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t35) { break 11; }
$l23 = ($l22 & 0xFFFFFFFF);
$t36 = __loadI328U((($l6 + $l23) & 0xFFFFFFFF));
$t37 = $t36;
if ($t37) { break 1; }
$t38 = !(($l22 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t38) { break 12; }
$t39 = !(($l22 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t39) { break 13; }
$l23 = ($l23 << (3 & 31)) & 0xFFFFFFFF;
$l24 = ($l0 + $l23) & 0xFFFFFFFF;
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t40;
$t41 = __loadF64((($l4 + $l23) & 0xFFFFFFFF));
$t42 = ($l12 * (__fdiv($l25, $l19))) + $l28;
$l25 = $t41;
$t43 = ($t42 >= ($l25 + (-0.0001)));
if ($t43) { break 2; }
} while (false);
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l21 = ($l21 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
do {
$l28 = $l25 - $l28;
$t44 = (((int)(($l28 >= (0.0)))) === 0);
if ($t44) { break 1; }
$t45 = ($l28 != (0.0));
if ($t45) { break 2; }
} while (false);
$l28 = 0.0;
} while (false);
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
__storeF64($l24, $l25);
$l26 = 1;
__storeI328($l13, 1);
$l27 = $l27 + $l28;
continue 2;
} while (false);
break;
}
$t46 = $l26 & 1;
if ($t46) { break 9; }
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t47 = ($l3 === 0);
if ($t47) { break 2; }
do {
if (($addr = $l16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
$t49 = $t48;
if ($t49) { break 1; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t50;
$l25 = 1.0;
do {
$t51 = (($l14 & 1) === 0);
if ($t51) { break 1; }
$t52 = !(($l20 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t52) { break 14; }
do {
$t53 = __loadF64((($l10 + (((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = $t53;
$t54 = ($l25 < (0.0001));
if ($t54) { break 1; }
$t55 = ($l25 != $l25);
if ($t55) { break 1; }
$t56 = ($l25 != (0.0001));
if ($t56) { break 2; }
} while (false);
$l25 = 0.0001;
} while (false);
$t57 = !(($l20 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t57) { break 15; }
$l13 = ($l0 + (((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l13, ($l12 * (__fdiv($l25, $l19))) + $t58);
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F85::run($l15 & 4294967295);
break 14;
} while (false);
F48::run(1310664066, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 57);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 129);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 139);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = $l12 - $l27;
continue 2;
} while (false);
break;
}
F48::run(1310664066, 200);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 209);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l15 & 4294967295);
$t59 = (((int)(($l12 > (0.001)))) === 0);
if ($t59) { break 1; }
$l28 = 0.0;
$l20 = 0;
$l23 = $l14 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l2 + (((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t60 = ($l3 === $l20);
if ($t60) { break 2; }
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t61;
$t62 = !(($l22 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t62) { break 5; }
$l13 = ($l13 + 8) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$l21 = ($l22 & 0xFFFFFFFF);
$t63 = __loadI328U((($l8 + $l21) & 0xFFFFFFFF));
$t64 = $t63;
if ($t64) { continue 1; }
break;
}
$l25 = 1.0;
do {
$t65 = ($l23 === 0);
if ($t65) { break 1; }
$t66 = !(($l22 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t66) { break 6; }
do {
$t67 = __loadF64((($l10 + (($l21 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = $t67;
$t68 = ($l25 < (0.0001));
if ($t68) { break 1; }
$t69 = ($l25 != $l25);
if ($t69) { break 1; }
$t70 = ($l25 != (0.0001));
if ($t70) { break 2; }
} while (false);
$l25 = 0.0001;
} while (false);
$l28 = $l28 + $l25;
continue 2;
} while (false);
break;
}
$l19 = 0.0;
do {
do {
$t71 = ($l28 > (0.0));
if ($t71) { break 1; }
$l21 = $l14 & 1;
$l20 = $l3;
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t72 = ($l20 === 0);
if ($t72) { break 3; }
$l25 = 1.0;
do {
$t73 = ($l21 === 0);
if ($t73) { break 1; }
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t74;
$t75 = !(($l22 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t75) { break 11; }
do {
$t76 = __loadF64((($l10 + (((($l22 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = $t76;
$t77 = ($l25 < (0.0001));
if ($t77) { break 1; }
$t78 = ($l25 != $l25);
if ($t78) { break 1; }
$t79 = ($l25 != (0.0001));
if ($t79) { break 2; }
} while (false);
$l25 = 0.0001;
} while (false);
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
$l13 = ($l13 + 8) & 0xFFFFFFFF;
$l19 = $l19 + $l25;
continue 1;
}
} while (false);
$l21 = $l14 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t80 = ($l3 === 0);
if ($t80) { break 3; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t81;
$t82 = !(($l20 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t82) { break 6; }
do {
$l13 = ($l20 & 0xFFFFFFFF);
$t83 = __loadI328U((($l8 + $l13) & 0xFFFFFFFF));
$t84 = $t83;
if ($t84) { break 1; }
$l25 = 1.0;
do {
$t85 = ($l21 === 0);
if ($t85) { break 1; }
$t86 = !(($l20 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t86) { break 9; }
do {
$t87 = __loadF64((($l10 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = $t87;
$t88 = ($l25 < (0.0001));
if ($t88) { break 1; }
$t89 = ($l25 != $l25);
if ($t89) { break 1; }
$t90 = ($l25 != (0.0001));
if ($t90) { break 2; }
} while (false);
$l25 = 0.0001;
} while (false);
$t91 = !(($l20 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t91) { break 9; }
$l13 = ($l0 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l13, ($l12 * (__fdiv($l25, $l28))) + $t92);
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t93 = (((int)(($l19 > (0.0)))) === 0);
if ($t93) { break 1; }
$l21 = $l14 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t94 = ($l3 === 0);
if ($t94) { break 2; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t95;
$l25 = 1.0;
do {
$t96 = ($l21 === 0);
if ($t96) { break 1; }
$t97 = !(($l20 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t97) { break 10; }
do {
$t98 = __loadF64((($l10 + (((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = $t98;
$t99 = ($l25 < (0.0001));
if ($t99) { break 1; }
$t100 = ($l25 != $l25);
if ($t100) { break 1; }
$t101 = ($l25 != (0.0001));
if ($t101) { break 2; }
} while (false);
$l25 = 0.0001;
} while (false);
$t102 = !(($l20 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t102) { break 10; }
$l13 = ($l0 + (((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l13, ($l12 * (__fdiv($l25, $l19))) + $t103);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return;
} while (false);
F48::run(1310664066, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 251);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 269);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 277);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 313);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 333);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 342);
throw new \RuntimeException('wasm trap: unreachable');
}
}
