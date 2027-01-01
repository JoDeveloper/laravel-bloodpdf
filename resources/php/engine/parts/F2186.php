<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2186 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$l1 = (\is_int($v64 = $l3 + $l1) ? $v64 : __add64($l3, $l1));
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
$t3 = !(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$t4 = __loadI6432U($l0);
$l5 = $l4 << (1 & 63);
F78::run(($l2 + 8) & 0xFFFFFFFF, $t4, $l3, $l4, 56, (($l4 < 1)) ? $l1 : (((($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l1 : $l5), 0, 1164100693);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t5;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t6);
__storeI32($l0 + 4, 0);
__storeI6432($l0, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
