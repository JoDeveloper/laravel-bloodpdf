<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F764 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
if (($addr = $l0 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$t1 = ($l3 === 4294967295);
if ($t1) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
$l5 = $l3;
$t3 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
do {
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$l7 = 0;
break 2;
} while (false);
__storeI64($l2 + 136, 0);
__storeI64($l2 + 128, $l4);
__storeI32($l2 + 124, 0);
__storeI32($l2 + 120, $l6);
F148::run(($l2 + 120) & 0xFFFFFFFF, $l4, $l4, 1108228567);
if (($addr = $l2 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t7;
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t8;
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t9;
__storeI64($l1 + 16, $l8);
__storeI64($l1 + 8, $l4);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l6);
$l7 = (int)(($l8 === 0));
} while (false);
$l9 = ($l6 + ((($l3 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t10;
__storeI328($l9, 0);
$t11 = ($l10 === 0);
if ($t11) { break 1; }
if (($addr = $l9 + 108) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t12;
__copy($__bloodpdfEngineM, ($l2 + 21) & 0xFFFFFFFF, ($l9 + 8) & 0xFFFFFFFF, 99);
$t13 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t13) { break 2; }
do {
do {
$t14 = $l7;
if ($t14) { break 1; }
$l3 = ($l6 + ((($l3 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l2 + 136, 0);
__storeI64($l2 + 128, $l4);
__storeI32($l2 + 124, 0);
__storeI32($l2 + 120, $l6);
F148::run(($l2 + 120) & 0xFFFFFFFF, $l4, $l4, 1108228567);
if (($addr = $l2 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t15;
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t16;
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t17);
__storeI64($l1 + 8, $l4);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l9);
$l3 = ($l9 + ((($l3 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
F766::run($l3);
} while (false);
__storeI328($l3, 1);
__copy($__bloodpdfEngineM, ($l3 + 1) & 0xFFFFFFFF, ($l2 + 14) & 0xFFFFFFFF, 106);
__storeI32($l3 + 108, $l10);
__storeI328($l3 + 107, 1);
} while (false);
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t20;
$l3 = 0;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t21;
$l8 = $l5;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l5 === $l4);
if ($t22) { break 2; }
$t23 = !(($l4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t23) { break 4; }
do {
if (($addr = $l0 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t25 = ($t24 !== 0);
if ($t25) { break 1; }
__storeI64($l2 + 136, 0);
__storeI64($l2 + 128, $l8);
__storeI32($l2 + 124, 0);
__storeI32($l2 + 120, $l9);
F474::run(($l2 + 120) & 0xFFFFFFFF, $l8, $l8, 1108228567);
if (($addr = $l2 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t26;
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t27;
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 48, $t28);
__storeI64($l0 + 40, $l8);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l9);
} while (false);
F764::run(($l9 + $l3) & 0xFFFFFFFF, $l1);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 144) & 0xFFFFFFFF;
return;
} while (false);
F48::run(554114283, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(554114283, 47);
throw new \RuntimeException('wasm trap: unreachable');
}
}
