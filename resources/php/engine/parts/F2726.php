<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2726 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
do {
$t0 = !(($l5 ^ \PHP_INT_MIN) < (10000 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l6 = $l6 | 9218868437227405312;
break 2;
} while (false);
$t1 = !((-54 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l8 = __add64((__sub64(((($l3 >> 63) & 1)), $l5)), 9);
$l5 = __shru64($l3, $l8);
$l8 = (-1 << ($l8 & 63)) ^ -1;
$l3 = $l3 & $l8;
do {
do {
$t2 = ((1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$t3 = ($l3 !== 0);
if ($t3) { break 1; }
$t4 = (($l5 & 3) === 1);
if ($t4) { break 2; }
} while (false);
do {
$t5 = (($l4 ^ \PHP_INT_MIN) < (-2 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$t6 = ($l3 === $l8);
if ($t6) { break 2; }
} while (false);
$l6 = (__shru64(((\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1))), 1)) | $l6;
break 2;
} while (false);
F2727::run($l7, $l1, $l2);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t7;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t8;
break 2;
} while (false);
$l5 = 0;
} while (false);
__storeI64($l0, $l5);
__storeI64($l0 + 8, $l6);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
}
}
