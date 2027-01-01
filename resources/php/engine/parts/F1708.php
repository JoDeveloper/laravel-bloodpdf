<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1708 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l3 = ($__bloodpdfEngineG0 - 672) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__fill($__bloodpdfEngineM, ($l3 + 416) & 0xFFFFFFFF, 0, 184);
do {
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$t1 = (((int)(($l4 === 0))) === 0);
if ($t1) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1715::run($t2, $t3, $t4);
break 2;
} while (false);
$l5 = 0;
F78::run(($l3 + 32) & 0xFFFFFFFF, 0, 0, 0, 8, $l4, 0, 2681115361);
__storeI64($l3 + 632, 0);
__storeI32($l3 + 628, 0);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 640, $t5);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l3 + 624, $t6);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t7 = ($l4 !== $l5);
if ($t7) { break 1; }
if (($addr = $l3 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
$l7 = (((1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : 1;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t9;
if (($addr = $l3 + 624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t10;
$l10 = $l9;
$l5 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t11 = ($l5 === $l4);
if ($t11) { break 1; }
$t12 = ($l5 === $l7);
if ($t12) { break 2; }
$l11 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$t13 = __loadI64((($l9 + (((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t13;
$t14 = __loadI32((($l8 + (__mul32((($l12 & 0xFFFFFFFF)), 184))) & 0xFFFFFFFF));
$l13 = $t14;
$l14 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t15 = (((int)(($l5 === 0))) === 0);
if ($t15) { break 1; }
$l5 = 0;
break 6;
} while (false);
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t16;
$t17 = __loadI32((($l8 + (__mul32((($l15 & 0xFFFFFFFF)), 184))) & 0xFFFFFFFF));
$t18 = (($t17 >= 0x80000000 ? $t17 - 0x100000000 : $t17) <= ($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13));
if ($t18) { break 5; }
__storeI64((($l14 + 8) & 0xFFFFFFFF), $l15);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l14 = ($l14 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F78::run(($l3 + 8) & 0xFFFFFFFF, 0, 0, 0, 184, $l4, 0, 2681115361);
__storeI64($l3 + 608, 0);
__storeI32($l3 + 604, 0);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 616, $t19);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l3 + 600, $t20);
$l13 = ((($l3 + 416) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t21;
$l5 = $l4;
$l14 = $l8;
$l15 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l5 === 0);
if ($t22) { break 2; }
__copy($__bloodpdfEngineM, ($l3 + 416) & 0xFFFFFFFF, $l14, 184);
do {
$t23 = ($l11 !== 0);
if ($t23) { break 1; }
F1719::run(($l3 + 416) & 0xFFFFFFFF);
} while (false);
$t24 = F280::run(($l3 + 600) & 0xFFFFFFFF, 184, 2681115361);
$l10 = $t24;
__copy($__bloodpdfEngineM, ($l10 + 8) & 0xFFFFFFFF, $l13, 176);
__fill($__bloodpdfEngineM, $l13, 0, 176);
__storeI328($l10, 1);
if (($addr = $l3 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = (\is_int($v64 = $t25 + 1) ? $v64 : __add64($t25, 1));
__storeI64($l3 + 608, $l15);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l14 = ($l14 + 184) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t26 = __loadI64(0 + 1298456);
$l5 = $t26;
$l12 = $l5 & 4294967295;
__storeI64(0 + 1298456, ((($l12 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1)))) | ($l5 & -4294967296));
F1715::run($l8, ($l8) ? ((($l11 === 0)) ? $l4 : 0) : $l4, $l11);
__storeI6432(0 + 1298456, $l5);
$l12 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l14 = ((((((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + $l9) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l9 = ($l3 + 64) & 0xFFFFFFFF;
if (($addr = $l3 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t27;
if (($addr = $l3 + 600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t29 = ($l4 === 0);
if ($t29) { break 1; }
$t30 = (($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t30) { break 2; }
F48::run(1340557680, 94);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1713::run($l10, $l15, $l11);
if (($addr = $l3 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = ($t31 === 0);
if ($t32) { break 9; }
$t33 = __loadI6432U($l3 + 624);
F85::run($t33);
break 9;
} while (false);
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t34;
$t35 = !(($l5 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t35) { break 3; }
$l8 = ($l5 & 0xFFFFFFFF);
do {
$t36 = ($l11 !== 0);
if ($t36) { break 1; }
__storeI64($l3 + 664, 0);
__storeI64($l3 + 656, $l15);
__storeI32($l3 + 652, 0);
__storeI32($l3 + 648, $l10);
F1710::run(($l3 + 648) & 0xFFFFFFFF, $l15, $l15, 2681115361);
if (($addr = $l3 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t37;
if (($addr = $l3 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t38;
if (($addr = $l3 + 648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t39;
} while (false);
$l8 = ($l10 + ((($l8 * 184) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t40;
__copy($__bloodpdfEngineM, ($l3 + 57) & 0xFFFFFFFF, ($l8 + 1) & 0xFFFFFFFF, 183);
__storeI328($l8, 0);
do {
$t41 = ($l13 === 0);
if ($t41) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 240) & 0xFFFFFFFF, $l9, 176);
F1712::run($l0, ($l3 + 240) & 0xFFFFFFFF, $l2);
} while (false);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l14 = ($l14 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1340557680, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1340557680, 106);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64((($l9 + (((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l12);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l5 = $l11;
continue 1;
}
} while (false);
$t42 = F74::run(($l3 + 624) & 0xFFFFFFFF, 8, 2681115361);
__storeI64($t42, $l5);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 672) & 0xFFFFFFFF;
}
}
