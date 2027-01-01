<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F824 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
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
$l5 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l1 = ($l1 + 141) & 0xFFFFFFFF;
$t0 = F408::run($l0);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t0 + $t1) - $l4;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l2 === 0);
if ($t2) { break 2; }
do {
$t3 = __loadI64((($l1 + 4294967259) & 0xFFFFFFFF));
$t4 = !(($l3 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$l7 = ($l1 + 4294967295) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = $t5;
if ($t6) { break 1; }
do {
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t7;
$t8 = __loadI32((($l1 + 4294967291) & 0xFFFFFFFF));
$l9 = $t8;
$l10 = $l9;
$t9 = !(($l10 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
$t10 = __loadI64((($l1 + 4294967275) & 0xFFFFFFFF));
$l11 = $t10;
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t11;
$l9 = (($l9 * 920) & 0xFFFFFFFF);
$l13 = ($l12 + $l9) & 0xFFFFFFFF;
$t12 = __loadI64((($l13 + 600) & 0xFFFFFFFF));
$l14 = $t12;
$t13 = !(($l11 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t13) { break 1; }
$t14 = __loadI64((($l1 + 4294967283) & 0xFFFFFFFF));
$l15 = $t14;
$t15 = __loadI32((($l13 + 592) & 0xFFFFFFFF));
$l16 = $t15;
$l13 = __mul32((($l11 & 0xFFFFFFFF)), 104);
$l17 = ($l16 + $l13) & 0xFFFFFFFF;
$t16 = __loadI64((($l17 + 40) & 0xFFFFFFFF));
$t17 = !(($l15 ^ \PHP_INT_MIN) < ($t16 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
do {
do {
$t18 = __loadI32((($l17 + 32) & 0xFFFFFFFF));
$l17 = __mul32((($l15 & 0xFFFFFFFF)), 104);
$t19 = __loadF64((((($t18 + $l17) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l4 = $l6 - $t19;
$t20 = (((int)(($l4 >= (0.0)))) === 0);
if ($t20) { break 1; }
$t21 = ($l4 != (0.0));
if ($t21) { break 2; }
} while (false);
$l4 = 0.0;
} while (false);
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t22;
F632::run(($l5 + 8) & 0xFFFFFFFF, 11, 0);
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = ($t23 !== 0);
if ($t24) { break 1; }
__storeI64($l5 + 232, 0);
__storeI64($l5 + 224, $l8);
__storeI32($l5 + 220, 0);
__storeI32($l5 + 216, $l12);
F559::run(($l5 + 216) & 0xFFFFFFFF, $l8, $l8, 39660645);
if (($addr = $l5 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t25;
if (($addr = $l5 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t26;
if (($addr = $l5 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t27);
__storeI64($l0 + 2648, $l8);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l12);
$l16 = ($l12 + $l9) & 0xFFFFFFFF;
$t28 = __loadI64((($l16 + 600) & 0xFFFFFFFF));
$l14 = $t28;
$t29 = __loadI32((($l16 + 592) & 0xFFFFFFFF));
$l16 = $t29;
} while (false);
$t30 = !(($l11 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t30) { break 5; }
do {
$l12 = ($l12 + $l9) & 0xFFFFFFFF;
$l19 = ($l12 + 608) & 0xFFFFFFFF;
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = ($t31 !== 0);
if ($t32) { break 1; }
__storeI64($l5 + 232, 0);
__storeI64($l5 + 224, $l14);
__storeI32($l5 + 220, 0);
__storeI32($l5 + 216, $l16);
F474::run(($l5 + 216) & 0xFFFFFFFF, $l14, $l14, 39660645);
if (($addr = $l5 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t33;
if (($addr = $l5 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t34;
if (($addr = $l5 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19, $t35);
__storeI64((($l12 + 600) & 0xFFFFFFFF), $l8);
__storeI32((($l12 + 596) & 0xFFFFFFFF), 0);
__storeI32((($l12 + 592) & 0xFFFFFFFF), $l16);
} while (false);
$l12 = ($l16 + $l13) & 0xFFFFFFFF;
$l19 = ($l12 + 40) & 0xFFFFFFFF;
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t36;
$t37 = !(($l15 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t37) { break 6; }
$l20 = ($l12 + 32) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t38;
do {
$l21 = ($l12 + 48) & 0xFFFFFFFF;
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t40 = ($t39 !== 0);
if ($t40) { break 1; }
__storeI64($l5 + 232, 0);
__storeI64($l5 + 224, $l8);
__storeI32($l5 + 220, 0);
__storeI32($l5 + 216, $l16);
F474::run(($l5 + 216) & 0xFFFFFFFF, $l8, $l8, 39660645);
if (($addr = $l5 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t41;
if (($addr = $l5 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t42;
if (($addr = $l5 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t43);
__storeI64($l19, $l8);
__storeI32((($l12 + 36) & 0xFFFFFFFF), 0);
__storeI32($l20, $l16);
} while (false);
$l12 = ($l16 + $l17) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l5 + 112) & 0xFFFFFFFF, $l12, 104);
__copy($__bloodpdfEngineM, $l12, ($l5 + 8) & 0xFFFFFFFF, 104);
F783::run($l0, ($l5 + 112) & 0xFFFFFFFF, $l18, 0, $l4);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t44;
$t45 = !(($l10 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t45) { break 7; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t46;
$t47 = __loadI64((((($l12 + $l9) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$l10 = $t47;
$t48 = !(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t48) { break 8; }
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = ($t49 !== 0);
if ($t50) { break 1; }
__storeI64($l5 + 232, 0);
__storeI64($l5 + 224, $l8);
__storeI32($l5 + 220, 0);
__storeI32($l5 + 216, $l12);
F559::run(($l5 + 216) & 0xFFFFFFFF, $l8, $l8, 39660645);
if (($addr = $l5 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t51;
if (($addr = $l5 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t52;
if (($addr = $l5 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t53);
__storeI64($l0 + 2648, $l10);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l12);
$t54 = __loadI64((((($l12 + $l9) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$l10 = $t54;
} while (false);
$t55 = !(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t55) { break 9; }
$l12 = ($l12 + $l9) & 0xFFFFFFFF;
$l16 = ($l12 + 592) & 0xFFFFFFFF;
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t56;
do {
$l18 = ($l12 + 608) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t58 = ($t57 !== 0);
if ($t58) { break 1; }
__storeI64($l5 + 232, 0);
__storeI64($l5 + 224, $l10);
__storeI32($l5 + 220, 0);
__storeI32($l5 + 216, $l9);
F474::run(($l5 + 216) & 0xFFFFFFFF, $l10, $l10, 39660645);
if (($addr = $l5 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t59;
if (($addr = $l5 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t60;
if (($addr = $l5 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18, $t61);
__storeI64((($l12 + 600) & 0xFFFFFFFF), $l10);
__storeI32((($l12 + 596) & 0xFFFFFFFF), 0);
__storeI32($l16, $l9);
} while (false);
$l9 = ($l9 + $l13) & 0xFFFFFFFF;
$l12 = ($l9 + 40) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t62;
$t63 = !(($l15 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t63) { break 10; }
$l16 = ($l9 + 32) & 0xFFFFFFFF;
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t64;
do {
$l18 = ($l9 + 48) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t66 = ($t65 !== 0);
if ($t66) { break 1; }
__storeI64($l5 + 232, 0);
__storeI64($l5 + 224, $l10);
__storeI32($l5 + 220, 0);
__storeI32($l5 + 216, $l13);
F474::run(($l5 + 216) & 0xFFFFFFFF, $l10, $l10, 39660645);
if (($addr = $l5 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t67;
if (($addr = $l5 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t68;
if (($addr = $l5 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18, $t69);
__storeI64($l12, $l10);
__storeI32((($l9 + 36) & 0xFFFFFFFF), 0);
__storeI32($l16, $l13);
} while (false);
$l9 = ($l13 + $l17) & 0xFFFFFFFF;
$t70 = __loadI32((($l9 + 32) & 0xFFFFFFFF));
$t71 = __loadI64((($l9 + 40) & 0xFFFFFFFF));
$t72 = __loadI64((($l9 + 48) & 0xFFFFFFFF));
F473::run($t70, $t71, $t72);
__copy($__bloodpdfEngineM, $l9, ($l5 + 112) & 0xFFFFFFFF, 104);
} while (false);
__storeI328($l1, 0);
__storeI328($l7, 1);
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 144) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 240) & 0xFFFFFFFF;
return;
} while (false);
F48::run(19830322, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(19830322, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(19830322, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(19830322, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(19830322, 117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(19830322, 117);
throw new \RuntimeException('wasm trap: unreachable');
}
}
