<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2724 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$l2 = (\is_int($v64 = $l4 + $l2) ? $v64 : __add64($l4, $l2));
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
$t3 = (($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
__storeI64($l1 + 8, $l2);
break 2;
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $l5 << (1 & 63);
F78::run(($l3 + 8) & 0xFFFFFFFF, $t4, $l4, $l5, $l4, (($l5 < 1)) ? $l2 : (((($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : $l6), 1, 2244765095);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t6);
__storeI64($l1 + 8, $l2);
__storeI32($l1 + 4, 0);
__storeI6432($l1, $l5);
} while (false);
__storeI64($l0 + 8, $l2);
__storeI64($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
