<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2606 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
$l4 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t0 = !(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = __loadI328U((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = ($t1 + 4294967248) & 0xFFFFFFFF;
$t2 = (($l5 & 255) > 9);
if ($t2) { break 1; }
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = __add64(((\is_int($v64 = $t3 * 10) ? $v64 : __mul64($t3, 10))), ($l5 & 255));
__storeI64($l3, $l6);
$l4 = (\is_int($v64 = $l2 + 2) ? $v64 : __add64($l2, 2));
$t4 = !(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$t5 = __loadI328U((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = ($t5 + 4294967248) & 0xFFFFFFFF;
$t6 = (($l5 & 255) > 9);
if ($t6) { break 1; }
$l6 = __add64(((\is_int($v64 = $l6 * 10) ? $v64 : __mul64($l6, 10))), ($l5 & 255));
__storeI64($l3, $l6);
$l4 = (\is_int($v64 = $l2 + 3) ? $v64 : __add64($l2, 3));
$t7 = !(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
$t8 = __loadI328U((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t9 = (((($t8 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t9) { break 1; }
$l7 = (\is_int($v64 = $l2 + 12) ? $v64 : __add64($l2, 12));
$l8 = (\is_int($v64 = $l1 + -8) ? $v64 : __add64($l1, -8));
$l0 = ((((($l2 & 0xFFFFFFFF)) + $l0) & 0xFFFFFFFF) + 3) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t10 = (($l1 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
$t11 = (($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
$t12 = (($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t12) { break 2; }
} while (false);
$l2 = (\is_int($v64 = $l2 + 19) ? $v64 : __add64($l2, 19));
$l1 = ((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l1 : $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = !(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t13) { break 4; }
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$l5 = ($t14 + 4294967248) & 0xFFFFFFFF;
$t15 = (($l5 & 255) > 9);
if ($t15) { break 4; }
$l6 = __add64(((\is_int($v64 = $l6 * 10) ? $v64 : __mul64($l6, 10))), ($l5 & 255));
__storeI64($l3, $l6);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 1;
}
} while (false);
do {
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t16 ^ 3472328296227680304;
$l10 = (((\is_int($v64 = $l9 + 434041037028460038) ? $v64 : __add64($l9, 434041037028460038))) | $l9) & -1085102592571150096;
$t17 = ($l10 === 0);
if ($t17) { break 1; }
$l1 = __ctz64($l10);
$t18 = (($l1 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t18) { break 3; }
$l2 = (($l1 >> 3) & 2305843009213693951);
$t19 = __loadI64((((((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1266360) & 0xFFFFFFFF));
$t20 = F2631::run($l9 << ((__sub64(64, ($l1 & 56))) & 63));
__storeI64($l3, __add64(((\is_int($v64 = $t19 * $l6) ? $v64 : __mul64($t19, $l6))), $t20));
$l4 = (\is_int($v64 = $l2 + $l4) ? $v64 : __add64($l2, $l4));
break 3;
} while (false);
$t21 = F2631::run($l9);
$l6 = __add64(((\is_int($v64 = $l6 * 100000000) ? $v64 : __mul64($l6, 100000000))), $t21);
__storeI64($l3, $l6);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 8) ? $v64 : __add64($l4, 8));
continue 1;
}
} while (false);
return $l4;
}
}
