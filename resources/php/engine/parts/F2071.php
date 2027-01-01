<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2071 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = ($l1 < 0);
if ($t0) { break 1; }
F185::run($l0, $l1);
break 2;
} while (false);
do {
$l3 = (\is_int($v64 = 0 - $l1) ? $v64 : __sub64(0, $l1));
$t1 = ((99 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
$t2 = ((9 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l1 = $l3 << (1 & 63);
F2615::run($l0, 1087884, 20, $l1, (\is_int($v64 = $l1 + 2) ? $v64 : __add64($l1, 2)));
break 3;
} while (false);
$l1 = (\is_int($v64 = $l1 * -3) ? $v64 : __mul64($l1, -3));
F2615::run($l0, 1087608, 270, (\is_int($v64 = $l1 + -30) ? $v64 : __add64($l1, -30)), (\is_int($v64 = $l1 + -27) ? $v64 : __add64($l1, -27)));
break 2;
} while (false);
__storeI64($l2 + 88, 0);
$t3 = F2616::run($l3);
$l1 = $t3;
do {
do {
$t4 = (($l3 ^ \PHP_INT_MIN) < (100000000 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
F2617::run(($l2 + 32) & 0xFFFFFFFF, $l3, $l1);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t5;
__storeI64($l2 + 88, (($l3 >> 56) & 255));
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = $l3 << (8 & 63);
$l3 = $t6;
$l4 = $t7 | ((($l3 >> 56) & 255));
break 2;
} while (false);
$t8 = F2151::run(($l3 & 0xFFFFFFFF));
$l3 = __shru64($t8, ((\is_int($v64 = $l1 * 56) ? $v64 : __mul64($l1, 56))));
$l4 = (($l3 >> 56) & 255);
} while (false);
__storeI64($l2 + 80, $l4);
__storeI64($l2 + 72, ($l3 << (8 & 63)) | 45);
F642::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF, (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1)), 2145488621);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t9;
__storeI64($l2 + 64, $l1);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t10;
__storeI64($l2 + 56, $l3);
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t11;
__storeI32($l2 + 52, $l5);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t12;
__storeI32($l2 + 48, $l6);
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t13;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ((int)(($l4 !== (PHP_INT_MIN)))) & ((int)((($l4 | $t14) !== 0)));
if ($t15) { break 1; }
$t16 = __ltu64(-6917529027641081857, $l1);
if ($t16) { break 1; }
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l3);
__storeI32($l0 + 4, $l5);
__storeI32($l0, $l6);
break 2;
} while (false);
$l5 = (int)(($l1 < -6917529027641081856));
F469::run($l0, ($l5) ? (($l2 + 48) & 0xFFFFFFFF) : $l6, ($l5) ? (((($l1 >> 56) & 255)) & 31) : $l3, 2145488621);
$t17 = ($l1 < 1);
if ($t17) { break 1; }
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F64::run(($l2 + 48) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
}
}
