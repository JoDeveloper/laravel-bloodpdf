<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F469 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
do {
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
$t4 = ($l7 === 0);
if ($t4) { break 1; }
$t5 = ($l6 < 1);
if ($t5) { break 1; }
$t6 = (($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
$t7 = __ltu64(((\is_int($v64 = $l6 - $l5) ? $v64 : __sub64($l6, $l5))), $l2);
if ($t7) { break 1; }
do {
$l8 = ($l2 & 0xFFFFFFFF);
$t8 = ($l8 === 0);
if ($t8) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, $l8);
} while (false);
__storeI64($l0 + 8, (\is_int($v64 = $l5 + $l2) ? $v64 : __add64($l5, $l2)));
break 2;
} while (false);
__storeI64($l4 + 40, $l6);
__storeI64($l4 + 32, $l5);
__storeI32($l4 + 24, $l7);
if (($addr = $l0 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 28, $t9);
F93::run($l4, (($l4 + 24) & 0xFFFFFFFF), $l1, $l2, $l3);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t10;
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t11;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t12;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t13);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, $l7);
__storeI32($l0, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
