<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2239 {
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
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$l4 = (int)(($l3 === 0));
$l5 = ($l4) ? 1298688 : $t0;
do {
do {
do {
$t2 = ($l4 === 0);
if ($t2) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l7 = ((($l3 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN))) ? $l3 : 4;
$l4 = ((((($l3 & 0xFFFFFFFF)) + $l5) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t3 = ($l7 === $l6);
if ($t3) { break 1; }
$t4 = __loadI328S($l4);
$t5 = (($t4 >= 0x80000000 ? $t4 - 0x100000000 : $t4) <= __s32(4294967231));
if ($t5) { break 2; }
$l7 = $l6;
} while (false);
$t6 = !(($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t6) { break 4; }
$l6 = __add64($l3, ($l7 ^ -1));
$t7 = __loadI328S((($l5 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l4 = $t7;
$t8 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) > __s32(4294967295));
if ($t8) { break 4; }
$l8 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l7 = 2;
do {
$t9 = (($l4 & 4294967264) === 4294967232);
if ($t9) { break 1; }
$l7 = ((($l4 & 4294967280) === 4294967264)) ? 3 : (((($l4 & 4294967288) === 4294967280)) ? 4 : 1);
} while (false);
$t10 = !(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t10) { break 4; }
break 3;
} while (false);
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
$t11 = !(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
$l9 = ($l0 + 680) & 0xFFFFFFFF;
$l4 = ($l5 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = ($l6 === $l3);
if ($t12) { break 2; }
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t13;
$t14 = F74::run($l9, 1, 4218998185);
__storeI328($t14, $l5);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l1 + 8, $l6);
} while (false);
F264::run(($l2 + 8) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t15;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t16;
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t17;
do {
if (($addr = $l0 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F64::run(($l0 + 656) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 752, 0);
__storeI32($l0 + 660, 0);
__storeI32($l0 + 656, $l4);
__storeI64($l0 + 664, $l3);
__storeI64($l0 + 672, $l6);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
