<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2439 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 848) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (($addr = $l1 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
do {
if (($addr = $l1 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
$t2 = ($l7 === 0);
if ($t2) { break 1; }
$l8 = $l7;
$l9 = $l6;
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l8 === 0);
if ($t4) { break 2; }
$t5 = F1157::run($l2, $l9);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
continue 1;
}
} while (false);
$l6 = ($l10 & 0xFFFFFFFF);
} while (false);
$l11 = 4294967295;
do {
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t6;
$t7 = ($l12 === 4294967295);
if ($t7) { break 1; }
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t8;
$t9 = !(($l12 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l5 + 128) & 0xFFFFFFFF, ($t10 + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF, 696);
F595::run(($l5 + 128) & 0xFFFFFFFF);
$t11 = F74::run($l3, 696, 3836362177);
__copy($__bloodpdfEngineM, $t11, ($l5 + 128) & 0xFFFFFFFF, 696);
$l11 = ($l8 & 0xFFFFFFFF);
} while (false);
$l12 = 0;
$l9 = 0;
do {
do {
$t12 = ($l4 <= 255);
if ($t12) { break 1; }
$l10 = 0;
$l13 = 0;
break 2;
} while (false);
$l12 = 0;
$l10 = 0;
$l13 = 0;
$t13 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$l8 = $t13;
$t14 = ($l8 === 0);
if ($t14) { break 1; }
F78::run($l5, 0, 0, 0, 104, $l8, 0, 3836362177);
__storeI64($l5 + 832, 0);
__storeI32($l5 + 828, 0);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 840, $t15);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l5 + 824, $t16);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l8 === 0);
if ($t18) { break 2; }
F2439::run(($l5 + 24) & 0xFFFFFFFF, $l12, $l2, $l3, $l4);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l12 = ($l12 + 104) & 0xFFFFFFFF;
F113::run(($l5 + 824) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
continue 1;
}
} while (false);
if (($addr = $l5 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t19;
if (($addr = $l5 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t20;
if (($addr = $l5 + 828) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t21;
if (($addr = $l5 + 824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t22;
} while (false);
__storeI32($l0 + 92, $l11);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t23);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t24);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t25);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t26);
if (($addr = $l1 + 102) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l0 + 102, $t27);
if (($addr = $l1 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 88, $t28);
if (($addr = $l1 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 80, $t29);
if (($addr = $l1 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t30;
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t31;
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t32;
__storeI3216($l0 + 100, $l7);
__storeI32($l0 + 96, $l6);
__storeF64($l0 + 56, $l16);
__storeF64($l0 + 64, $l15);
__storeF64($l0 + 72, $l14);
__storeI32($l0 + 32, $l13);
__storeI32($l0 + 36, $l12);
__storeI64($l0 + 40, $l10);
__storeI64($l0 + 48, $l9);
$__bloodpdfEngineG0 = ($l5 + 848) & 0xFFFFFFFF;
}
}
