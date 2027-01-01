<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1028 {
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
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F668::run(($l2 + 32) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$l4 = 0;
$l1 = 0;
$l5 = 0;
do {
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
$t2 = ($l6 === 0);
if ($t2) { break 1; }
F78::run(($l2 + 8) & 0xFFFFFFFF, 0, 0, 0, 4, $l6, 0, 3802495561);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t3;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t4;
} while (false);
__storeI64($l2 + 72, $l5);
__storeI64($l2 + 64, 0);
__storeI32($l2 + 60, 0);
__storeI32($l2 + 56, $l1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t5 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
do {
$l7 = ($l3 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = __loadI328S($l7);
$l1 = $t6;
$t7 = (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < __s32(0));
if ($t7) { break 1; }
F133::run(($l2 + 56) & 0xFFFFFFFF, $l1);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 4;
} while (false);
$t8 = (($l1 & 4294967264) !== 4294967232);
if ($t8) { break 2; }
$l5 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$t9 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t9) { break 2; }
do {
$t10 = __loadI328S((($l3 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = $t10;
$t11 = (($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) > __s32(4294967231));
if ($t11) { break 1; }
$l1 = $l1 & 31;
$t12 = ($l1 < 2);
if ($t12) { break 1; }
F133::run(($l2 + 56) & 0xFFFFFFFF, (($l1 << (6 & 31)) & 0xFFFFFFFF) | ($l7 & 63));
$l4 = (\is_int($v64 = $l4 + 2) ? $v64 : __add64($l4, 2));
continue 4;
} while (false);
F133::run(($l2 + 56) & 0xFFFFFFFF, 65533);
$l4 = $l5;
continue 3;
} while (false);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t13);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t14);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t15);
do {
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 === 0);
if ($t17) { break 1; }
F85::run($l3);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
return;
} while (false);
do {
$t18 = (($l1 & 4294967280) !== 4294967264);
if ($t18) { break 1; }
$l5 = (\is_int($v64 = $l4 + 2) ? $v64 : __add64($l4, 2));
$t19 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t19) { break 1; }
do {
$l8 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$t20 = __loadI328S((($l3 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = $t20;
$t21 = (($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) > __s32(4294967231));
if ($t21) { break 1; }
$t22 = __loadI328S((($l3 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t22;
$t23 = (($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) > __s32(4294967231));
if ($t23) { break 1; }
$t24 = (($l7 & 63) << (6 & 31)) & 0xFFFFFFFF;
$l7 = $l1 & 15;
$l1 = $t24 | (($l7 << (12 & 31)) & 0xFFFFFFFF);
$t25 = ($l1 < 2048);
if ($t25) { break 1; }
do {
$t26 = ($l1 < 55296);
if ($t26) { break 1; }
$t27 = ($l7 < 14);
if ($t27) { break 2; }
} while (false);
F133::run(($l2 + 56) & 0xFFFFFFFF, $l1 | ($l9 & 63));
$l4 = (\is_int($v64 = $l4 + 3) ? $v64 : __add64($l4, 3));
continue 3;
} while (false);
F133::run(($l2 + 56) & 0xFFFFFFFF, 65533);
$l4 = $l8;
continue 2;
} while (false);
do {
$t28 = (($l1 & 4294967288) !== 4294967280);
if ($t28) { break 1; }
$l5 = (\is_int($v64 = $l4 + 3) ? $v64 : __add64($l4, 3));
$t29 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t29) { break 1; }
do {
$l8 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$t30 = __loadI328S((($l3 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t30;
$t31 = (($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) > __s32(4294967231));
if ($t31) { break 1; }
$t32 = __loadI328S((($l7 + 2) & 0xFFFFFFFF));
$l7 = $t32;
$t33 = (($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) > __s32(4294967231));
if ($t33) { break 1; }
$t34 = __loadI328S((($l3 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l10 = $t34;
$t35 = (($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) > __s32(4294967231));
if ($t35) { break 1; }
$l1 = ((($l9 & 63) << (12 & 31)) & 0xFFFFFFFF) | ((($l1 & 7) << (18 & 31)) & 0xFFFFFFFF);
$t36 = ((($l1 + 4294901760) & 0xFFFFFFFF) > 1048575);
if ($t36) { break 1; }
F133::run(($l2 + 56) & 0xFFFFFFFF, (((($l7 & 63) << (6 & 31)) & 0xFFFFFFFF) | ($l10 & 63)) | $l1);
$l4 = (\is_int($v64 = $l4 + 4) ? $v64 : __add64($l4, 4));
continue 3;
} while (false);
F133::run(($l2 + 56) & 0xFFFFFFFF, 65533);
$l4 = $l8;
continue 2;
} while (false);
F133::run(($l2 + 56) & 0xFFFFFFFF, 65533);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 1;
}
}
}
