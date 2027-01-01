<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2780 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 24, $l4);
__storeI64($l6 + 16, $l3);
__storeI64($l6 + 8, $l2);
do {
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$t2 = (($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l5 = (\is_int($v64 = $l4 + $l5) ? $v64 : __add64($l4, $l5));
$l4 = ((($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? -1 : $l5;
break 2;
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (\is_int($v64 = $l3 - $l4) ? $v64 : __sub64($l3, $l4));
F2599::run($t3, $t4, $l4, ($l6 + 8) & 0xFFFFFFFF, 24, 0, ((($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l5 : $l3);
$l4 = (\is_int($v64 = $l4 + $l5) ? $v64 : __add64($l4, $l5));
} while (false);
__storeI64($l1, $l4);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
