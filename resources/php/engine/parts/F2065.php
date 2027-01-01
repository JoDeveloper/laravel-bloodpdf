<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2065 {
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
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$l1 = (\is_int($v64 = $l3 + $l1) ? $v64 : __add64($l3, $l1));
$t2 = (($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t2) { break 2; }
$l1 = ((($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l1 : $l3;
$t3 = ($l1 === 0);
if ($t3) { break 1; }
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
$t5 = !(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $l4 << (1 & 63);
F78::run(($l2 + 8) & 0xFFFFFFFF, $t6, $l3, $l4, $l3, (($l4 < 1)) ? $l1 : (((($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l1 : $l5), 1, 4035389749);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t7;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t8);
__storeI32($l0 + 4, 0);
__storeI6432($l0, $l1);
} while (false);
__storeI64($l0 + 8, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F45::run(2017694874, 10);
throw new \RuntimeException('wasm trap: unreachable');
}
}
