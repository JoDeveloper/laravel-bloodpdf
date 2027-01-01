<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2359 {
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
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
do {
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
$t2 = ($l6 < 1);
if ($t2) { break 1; }
$l7 = (\is_int($v64 = $l5 + $l2) ? $v64 : __add64($l5, $l2));
$t3 = (($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
do {
$l8 = ($l2 & 0xFFFFFFFF);
$t4 = ($l8 === 0);
if ($t4) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($t5 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, $l8);
} while (false);
__storeI64($l0 + 8, $l7);
break 2;
} while (false);
__storeI64($l4 + 40, $l6);
__storeI64($l4 + 32, $l5);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 24, $t6);
F231::run($l4, (($l4 + 24) & 0xFFFFFFFF), $l1, $l2, $l3);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t7;
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t8;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t9;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t10);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, $l8);
__storeI32($l0, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
