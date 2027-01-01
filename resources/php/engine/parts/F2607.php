<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2607 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
do {
do {
do {
$t0 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = __ltu64(((\is_int($v64 = $l2 - $l3) ? $v64 : __sub64($l2, $l3))), 8);
if ($t1) { break 1; }
$l6 = 0;
$t2 = __loadI64((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = $t2 ^ 3472328296227680304;
$l8 = __ctz64(((((\is_int($v64 = $l7 + 434041037028460038) ? $v64 : __add64($l7, 434041037028460038))) | $l7) & -1085102592571150096));
$t3 = (($l8 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t3) { break 3; }
$l9 = 0;
$l10 = (($l8 >> 3) & 2305843009213693951);
$t4 = __ltu64(19, ((\is_int($v64 = $l10 + $l4) ? $v64 : __add64($l10, $l4))));
if ($t4) { break 4; }
$t5 = __loadI64((((((($l10 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1266360) & 0xFFFFFFFF));
$t6 = F2631::run($l7 << ((__sub64(0, ($l8 & 56))) & 63));
$l9 = __add64(((\is_int($v64 = $t5 * $l5) ? $v64 : __mul64($t5, $l5))), $t6);
do {
$t7 = !(($l8 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
$l6 = $l10;
break 5;
} while (false);
$l6 = (\is_int($v64 = $l3 + 8) ? $v64 : __add64($l3, 8));
break 2;
} while (false);
$l9 = $l5;
$l6 = $l3;
} while (false);
$l2 = ((($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l2;
$l4 = (\is_int($v64 = $l4 - $l3) ? $v64 : __sub64($l4, $l3));
$l1 = ($l1 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t8 = ($l2 === $l6);
if ($t8) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$l11 = ($t9 + 4294967248) & 0xFFFFFFFF;
$t10 = (($l11 & 255) <= 9);
if ($t10) { break 2; }
$l2 = $l6;
} while (false);
$l6 = (\is_int($v64 = $l2 - $l3) ? $v64 : __sub64($l2, $l3));
break 4;
} while (false);
do {
$t11 = !__ltu64(18, ((\is_int($v64 = $l4 + $l6) ? $v64 : __add64($l4, $l6))));
if ($t11) { break 1; }
$l6 = 0;
break 3;
} while (false);
$l9 = __add64(((\is_int($v64 = $l9 * 10) ? $v64 : __mul64($l9, 10))), ($l11 & 255));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
$l9 = 0;
} while (false);
__storeI64($l0, $l6);
__storeI64($l0 + 8, $l9);
}
}
