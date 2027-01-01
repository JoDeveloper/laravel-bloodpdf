<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2634 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = (($l1 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = (((int)(($l2 === 0))) === 0);
if ($t1) { break 1; }
F2696::run($l3, (\is_int($v64 = $l1 + -1075) ? $v64 : __add64($l1, -1075)));
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t2;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t3;
break 2;
} while (false);
F2150::run(($l3 + 32) & 0xFFFFFFFF, $l1, (($l1 === 0)) ? $l2 : ($l2 | 4503599627370496));
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t5;
do {
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t6;
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
$l6 = (\is_int($v64 = $l2 + $l5) ? $v64 : __add64($l2, $l5));
$t8 = !__ltu64($l6, ($l2 << (1 & 63)));
if ($t8) { break 1; }
do {
$l2 = __add64($l4, (((int)((($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))))));
$l4 = __rotl64((__mul64($l2, -3689348814741910323)), 63);
$t9 = __ltu64(1844674407370955161, $l4);
if ($t9) { break 1; }
$l2 = __rotl64((__mul64($l2, -4078282918271054303)), 56);
$l7 = (int)((($l2 ^ \PHP_INT_MIN) < (184467440738 ^ \PHP_INT_MIN)));
F2697::run(($l3 + 16) & 0xFFFFFFFF, ($l7) ? $l2 : $l4, __add64((($l7) ? 9 : 2), $l1));
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t10;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t11;
break 3;
} while (false);
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
break 2;
} while (false);
$t12 = F2152::run($l5);
$l2 = __add64($t12, ((\is_int($v64 = $l4 * 10) ? $v64 : __mul64($l4, 10))));
} while (false);
__storeI64($l0, $l2);
__storeI64($l0 + 8, $l1);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}
