<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F68 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
if ($l0 >= 0 && $l0 <= $__bloodpdfEngineN - 24 && $l1 >= 0 && $l1 <= 0x7FFFFFFF) {
    [, $ptr, $len, $cap] = \unpack('P3', $__bloodpdfEngineM, $l0);
    if ($len >= 0 && $len < $cap && $cap <= 0xFFFFFFFF) {
        __storeI32($l0 + 8, $len + 1);
        return (($ptr & 0xFFFFFFFF) + $len * $l1) & 0xFFFFFFFF;
    }
}
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
$t3 = (($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
F69::run($l3, $l4, $l5, $l6, $l1, $l2);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t5;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l2);
__storeI32($l0, $l4);
} while (false);
__storeI64($l0 + 8, (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1)));
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return ($l4 + ((((\is_int($v64 = $l5 * $l1) ? $v64 : __mul64($l5, $l1))) & 0xFFFFFFFF))) & 0xFFFFFFFF;
}
}
