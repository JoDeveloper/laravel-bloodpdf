<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F957 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
$l8 = $l7;
$l9 = 0;
$l10 = 0.0;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = ($l9 & 0xFFFFFFFF);
$l12 = (($l11 * 104) & 0xFFFFFFFF);
$l13 = ($l3 + ((((((\is_int($v64 = $l5 + $l9) ? $v64 : __add64($l5, $l9))) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1;
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l7 === $l9);
if ($t3) { break 2; }
$t4 = !(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t4) { break 4; }
$t5 = __loadF64((((($l15 + $l12) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l16 = $t5;
do {
$t6 = (((int)(($l10 > (0.0)))) === 0);
if ($t6) { break 1; }
do {
$t7 = ($l14 !== 0);
if ($t7) { break 1; }
__storeI64($l6 + 24, 0);
__storeI64($l6 + 16, $l8);
__storeI32($l6 + 12, 0);
__storeI32($l6 + 8, $l15);
F474::run(($l6 + 8) & 0xFFFFFFFF, $l8, $l8, 2000757319);
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t8;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t9;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t10;
__storeI64($l2 + 48, $l14);
__storeI64($l2 + 40, $l8);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, $l15);
} while (false);
F112::run($l0, ($l15 + $l12) & 0xFFFFFFFF, 0.0, $l10);
} while (false);
$l17 = (\is_int($v64 = $l5 + $l9) ? $v64 : __add64($l5, $l9));
$t11 = (($l17 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t11) { break 5; }
do {
do {
$t12 = !(($l17 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t13;
$t14 = (((int)(($l18 <= (0.0001)))) === 0);
if ($t14) { break 2; }
} while (false);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l12 = ($l12 + 104) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l13 = ($l13 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t15 = !(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t15) { break 5; }
$l12 = (($l11 * 104) & 0xFFFFFFFF);
$t16 = __loadF64((((($l15 + $l12) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l19 = $l18 + $t16;
do {
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 !== 0);
if ($t18) { break 1; }
__storeI64($l6 + 24, 0);
__storeI64($l6 + 16, $l8);
__storeI32($l6 + 12, 0);
__storeI32($l6 + 8, $l15);
F474::run(($l6 + 8) & 0xFFFFFFFF, $l8, $l8, 2000757319);
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t19;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t20;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 48, $t21);
__storeI64($l2 + 40, $l17);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, $l15);
} while (false);
__storeF64((((($l15 + $l12) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF), $l19);
do {
do {
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t22;
$l13 = ($l11 + $l12) & 0xFFFFFFFF;
$l15 = ($l13 + 40) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t23;
$t24 = (((int)(($l17 === 0))) === 0);
if ($t24) { break 1; }
$l12 = 1298688;
break 2;
} while (false);
$l20 = ($l13 + 32) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t25;
$l21 = ($l13 + 48) & 0xFFFFFFFF;
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = ($t26 !== 0);
if ($t27) { break 1; }
__storeI64($l6 + 24, 0);
__storeI64($l6 + 16, $l17);
__storeI32($l6 + 12, 0);
__storeI32($l6 + 8, $l12);
F474::run(($l6 + 8) & 0xFFFFFFFF, $l17, $l17, 2000757319);
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t28;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t29;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t30);
__storeI64($l15, $l8);
__storeI32((($l13 + 36) & 0xFFFFFFFF), 0);
__storeI32($l20, $l12);
} while (false);
$l22 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l17 === 0);
if ($t31) { break 2; }
do {
$t32 = __loadI328U((($l12 + 103) & 0xFFFFFFFF));
$t33 = $t32 & 4;
if ($t33) { break 1; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t35 = __loadI32((($l12 + 84) & 0xFFFFFFFF));
$l13 = $t35;
$t36 = !(($l13 ^ \PHP_INT_MIN) < ($t34 ^ \PHP_INT_MIN));
if ($t36) { break 9; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t38 = __loadI328U((((($t37 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3058) & 0xFFFFFFFF));
F1806::run($l0, $l1, $l12, $t38, $l18);
} while (false);
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : __add64($l17, -1));
$l12 = ($l12 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l16 = ($l10 + $l16) + (0.5);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t39;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t40;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t41 = ($l8 === $l9);
if ($t41) { break 2; }
$t42 = !(($l8 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t42) { break 9; }
$l12 = __mul32((($l8 & 0xFFFFFFFF)), 104);
$t43 = __loadI64((((($l11 + $l12) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF));
$l17 = $t43;
do {
do {
$t44 = ($l23 === 0);
if ($t44) { break 1; }
$l14 = $l17;
break 2;
} while (false);
__storeI64($l6 + 24, 0);
__storeI64($l6 + 16, $l24);
__storeI32($l6 + 12, 0);
__storeI32($l6 + 8, $l11);
F474::run(($l6 + 8) & 0xFFFFFFFF, $l24, $l24, 2000757319);
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t45;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t46;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t47;
__storeI64($l2 + 48, $l23);
__storeI64($l2 + 40, $l24);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, $l11);
$t48 = __loadI64((((($l11 + $l12) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF));
$l14 = $t48;
} while (false);
$t49 = (($l14 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t49) { break 10; }
do {
do {
$t50 = (((int)(($l14 === 0))) === 0);
if ($t50) { break 1; }
$l12 = 1298688;
break 2;
} while (false);
$l13 = ($l11 + $l12) & 0xFFFFFFFF;
$l15 = ($l13 + 32) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t51;
$l20 = ($l13 + 48) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t53 = ($t52 !== 0);
if ($t53) { break 1; }
__storeI64($l6 + 24, 0);
__storeI64($l6 + 16, $l14);
__storeI32($l6 + 12, 0);
__storeI32($l6 + 8, $l12);
F474::run(($l6 + 8) & 0xFFFFFFFF, $l14, $l14, 2000757319);
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t54;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t55;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20, $t56);
__storeI64((($l13 + 40) & 0xFFFFFFFF), $l14);
__storeI32((($l13 + 36) & 0xFFFFFFFF), 0);
__storeI32($l15, $l12);
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t57 = ($l17 === 0);
if ($t57) { continue 2; }
do {
$t58 = __loadI328U((($l12 + 103) & 0xFFFFFFFF));
$t59 = $t58 & 4;
if ($t59) { break 1; }
$t60 = __loadF64((($l12 + 8) & 0xFFFFFFFF));
$t61 = __loadF64((($l12 + 24) & 0xFFFFFFFF));
$t62 = (((int)((($t60 + $t61) > $l16))) === 0);
if ($t62) { break 1; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t64 = __loadI32((($l12 + 84) & 0xFFFFFFFF));
$l13 = $t64;
$t65 = !(($l13 ^ \PHP_INT_MIN) < ($t63 ^ \PHP_INT_MIN));
if ($t65) { break 13; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t67 = __loadI328U((((($t66 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3058) & 0xFFFFFFFF));
F1806::run($l0, $l1, $l12, $t67, $l18);
} while (false);
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : __add64($l17, -1));
$l12 = ($l12 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$l10 = $l10 + $l18;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t68;
$l9 = $l22;
continue 2;
} while (false);
break;
}
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 24, $l10 + $t69);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
$s0 = $l10;
return $s0;
} while (false);
F48::run(1000378659, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1000378659, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1000378659, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1000378659, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1000378659, 115);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1000378659, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1000378659, 139);
throw new \RuntimeException('wasm trap: unreachable');
}
}
