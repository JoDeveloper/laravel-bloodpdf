<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1248 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l11 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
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
$t0 = $l1 & 255;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } elseif ($t0 === 2) { break 3; } elseif ($t0 === 3) { break 4; } elseif ($t0 === 4) { break 6; } else { break 5; }
} while (false);
F2034::run(($l11 + 8) & 0xFFFFFFFF, $l10);
$l9 = (\is_int($v64 = $l8 + $l4) ? $v64 : __add64($l8, $l4));
$t1 = (($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t1) { break 6; }
$t2 = (($l3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t2) { break 6; }
if (($addr = $l11 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1637::run($t3, $t4, ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l8);
$l12 = 0;
break 21;
} while (false);
$l6 = (\is_int($v64 = $l3 - $l4) ? $v64 : __sub64($l3, $l4));
$l3 = ((($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? 0 : $l6;
$l13 = (\is_int($v64 = 0 - $l9) ? $v64 : __sub64(0, $l9));
$l12 = 0;
$l14 = (0 - (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t5;
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t6;
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t7;
$l1 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l8 === $l4);
if ($t8) { break 21; }
$l2 = 0;
do {
$t9 = (($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
$t10 = !__ltu64(((\is_int($v64 = $l13 + $l4) ? $v64 : __add64($l13, $l4))), $l6);
if ($t10) { break 8; }
$t11 = __loadI328U((((($l17 + $l14) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF));
$l2 = $t11;
} while (false);
$t12 = ($l3 === $l4);
if ($t12) { break 8; }
$t13 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t13) { break 9; }
$t14 = __loadI328U((($l15 + $l1) & 0xFFFFFFFF));
$l2 = ($t14 + $l2) & 0xFFFFFFFF;
do {
$t15 = ($l16 !== 0);
if ($t15) { break 1; }
__storeI64($l11 + 40, 0);
__storeI64($l11 + 32, $l6);
__storeI32($l11 + 28, 0);
__storeI32($l11 + 24, $l17);
F1955::run(($l11 + 24) & 0xFFFFFFFF, $l6, $l6, 759633081);
if (($addr = $l11 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t16;
if (($addr = $l11 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t17;
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t18;
__storeI64($l10 + 16, $l16);
__storeI64($l10 + 8, $l6);
__storeI32($l10 + 4, 0);
__storeI32($l10, $l17);
} while (false);
__storeI328((($l17 + $l1) & 0xFFFFFFFF), $l2);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = (\is_int($v64 = $l3 - $l4) ? $v64 : __sub64($l3, $l4));
$l3 = ((($l3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? 0 : $l9;
$l14 = ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t19;
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t20;
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t21;
$l12 = 0;
$l15 = $l7 & 1;
$l1 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l8 === $l4);
if ($t22) { break 20; }
$l2 = 0;
do {
$t23 = ($l15 === 0);
if ($t23) { break 1; }
$t24 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t24) { break 10; }
$t25 = __loadI328U((($l5 + $l1) & 0xFFFFFFFF));
$l2 = $t25;
} while (false);
$t26 = ($l3 === $l4);
if ($t26) { break 10; }
$t27 = !(($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t27) { break 11; }
$t28 = __loadI328U((($l14 + $l1) & 0xFFFFFFFF));
$l2 = ($t28 + $l2) & 0xFFFFFFFF;
do {
$t29 = ($l16 !== 0);
if ($t29) { break 1; }
__storeI64($l11 + 40, 0);
__storeI64($l11 + 32, $l9);
__storeI32($l11 + 28, 0);
__storeI32($l11 + 24, $l17);
F1955::run(($l11 + 24) & 0xFFFFFFFF, $l9, $l9, 759633081);
if (($addr = $l11 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t30;
if (($addr = $l11 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t31;
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t32;
__storeI64($l10 + 16, $l16);
__storeI64($l10 + 8, $l9);
__storeI32($l10 + 4, 0);
__storeI32($l10, $l17);
} while (false);
__storeI328((($l17 + $l1) & 0xFFFFFFFF), $l2);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l16 = (\is_int($v64 = $l3 - $l4) ? $v64 : __sub64($l3, $l4));
$l16 = ((($l3 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? 0 : $l16;
$l18 = (\is_int($v64 = 0 - $l9) ? $v64 : __sub64(0, $l9));
$l12 = 0;
$l19 = (0 - (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l20 = ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t33;
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t34;
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t35;
$l14 = $l7 & 1;
$l1 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = ($l8 === $l4);
if ($t36) { break 19; }
$l17 = 0;
$l2 = 0;
do {
$t37 = (($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t37) { break 1; }
$t38 = !__ltu64(((\is_int($v64 = $l18 + $l4) ? $v64 : __add64($l18, $l4))), $l3);
if ($t38) { break 12; }
$t39 = __loadI328U((((($l15 + $l19) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF));
$l2 = $t39;
} while (false);
do {
$t40 = ($l14 === 0);
if ($t40) { break 1; }
$t41 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t41) { break 13; }
$t42 = __loadI328U((($l5 + $l1) & 0xFFFFFFFF));
$l17 = $t42;
} while (false);
$t43 = ($l16 === $l4);
if ($t43) { break 13; }
$t44 = !(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t44) { break 14; }
$t45 = __loadI328U((($l20 + $l1) & 0xFFFFFFFF));
$l2 = ($t45 + ((($l17 + $l2) & 0xFFFFFFFF) >> (1 & 31))) & 0xFFFFFFFF;
do {
$t46 = ($l13 !== 0);
if ($t46) { break 1; }
__storeI64($l11 + 40, 0);
__storeI64($l11 + 32, $l3);
__storeI32($l11 + 28, 0);
__storeI32($l11 + 24, $l15);
F1955::run(($l11 + 24) & 0xFFFFFFFF, $l3, $l3, 759633081);
if (($addr = $l11 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t47;
if (($addr = $l11 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t48;
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t49;
__storeI64($l10 + 16, $l13);
__storeI64($l10 + 8, $l3);
__storeI32($l10 + 4, 0);
__storeI32($l10, $l15);
} while (false);
__storeI328((($l15 + $l1) & 0xFFFFFFFF), $l2);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 32);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1057991);
$l12 = 1;
break 17;
} while (false);
$l16 = (\is_int($v64 = $l3 - $l4) ? $v64 : __sub64($l3, $l4));
$l16 = ((($l3 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? 0 : $l16;
$l18 = (\is_int($v64 = 0 - $l9) ? $v64 : __sub64(0, $l9));
$l1 = ($l9 & 0xFFFFFFFF);
$l21 = ($l5 - $l1) & 0xFFFFFFFF;
$l12 = 0;
$l22 = (0 - $l1) & 0xFFFFFFFF;
$l23 = ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t50;
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t51;
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t52;
$l25 = $l7 & 1;
$l1 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t53 = ($l8 === $l4);
if ($t53) { break 17; }
$l17 = 0;
$l2 = 0;
do {
$l14 = (int)((($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)));
$t54 = $l14;
if ($t54) { break 1; }
$t55 = !__ltu64(((\is_int($v64 = $l18 + $l4) ? $v64 : __add64($l18, $l4))), $l3);
if ($t55) { break 14; }
$t56 = __loadI328U((((($l24 + $l22) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF));
$l2 = $t56;
} while (false);
do {
do {
$t57 = $l25;
if ($t57) { break 1; }
$l15 = 0;
break 2;
} while (false);
$t58 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t58) { break 15; }
$t59 = __loadI328U((($l5 + $l1) & 0xFFFFFFFF));
$l15 = $t59;
$t60 = $l14;
if ($t60) { break 1; }
$t61 = __loadI328U((($l21 + $l1) & 0xFFFFFFFF));
$l17 = $t61;
} while (false);
$t62 = ($l16 === $l4);
if ($t62) { break 15; }
$t63 = !(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t63) { break 16; }
$t64 = __loadI328U((($l23 + $l1) & 0xFFFFFFFF));
$l20 = $l15 & 255;
$l19 = $l2 & 255;
$l7 = $l17 & 255;
$l14 = ((($l20 + $l19) & 0xFFFFFFFF) - $l7) & 0xFFFFFFFF;
$l20 = ($l14 - $l20) & 0xFFFFFFFF;
$t65 = $l20;
$l20 = (($l20 >= 0x80000000 ? $l20 - 0x100000000 : $l20) >> (31 & 31)) & 0xFFFFFFFF;
$l20 = (($t65 ^ $l20) - $l20) & 0xFFFFFFFF;
$l7 = ($l14 - $l7) & 0xFFFFFFFF;
$t66 = $l7;
$l7 = (($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) >> (31 & 31)) & 0xFFFFFFFF;
$l7 = (($t66 ^ $l7) - $l7) & 0xFFFFFFFF;
$l17 = (($l20 > $l7)) ? $l17 : $l15;
$l15 = ($l14 - $l19) & 0xFFFFFFFF;
$t67 = $l15;
$l15 = (($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) >> (31 & 31)) & 0xFFFFFFFF;
$l15 = (($t67 ^ $l15) - $l15) & 0xFFFFFFFF;
$l2 = ($t64 + ((($l15 > $l20)) ? $l17 : ((($l15 > $l7)) ? $l17 : $l2))) & 0xFFFFFFFF;
do {
$t68 = ($l13 !== 0);
if ($t68) { break 1; }
__storeI64($l11 + 40, 0);
__storeI64($l11 + 32, $l3);
__storeI32($l11 + 28, 0);
__storeI32($l11 + 24, $l24);
F1955::run(($l11 + 24) & 0xFFFFFFFF, $l3, $l3, 759633081);
if (($addr = $l11 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t69;
if (($addr = $l11 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t70;
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t71;
__storeI64($l10 + 16, $l13);
__storeI64($l10 + 8, $l3);
__storeI32($l10 + 4, 0);
__storeI32($l10, $l24);
} while (false);
__storeI328((($l24 + $l1) & 0xFFFFFFFF), $l2);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(379816540, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(379816540, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(379816540, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(379816540, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(379816540, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(379816540, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(379816540, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(379816540, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(379816540, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(379816540, 108);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(379816540, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(379816540, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(379816540, 135);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(379816540, 157);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(379816540, 152);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, $l12);
$__bloodpdfEngineG0 = ($l11 + 48) & 0xFFFFFFFF;
}
}
