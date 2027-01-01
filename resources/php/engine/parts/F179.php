<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F179 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F648::run(($l2 + 16) & 0xFFFFFFFF);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F659::run($l2, $l0, 2, $t0, $t1);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l0 = $t2;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t3;
F660::run((int)(((1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))));
do {
do {
$l4 = (\is_int($v64 = $l3 + 32) ? $v64 : __add64($l3, 32));
$t4 = (($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
__copy($__bloodpdfEngineM, ($l4 & 0xFFFFFFFF), $l1, 312);
$l3 = (\is_int($v64 = $l0 + 56) ? $v64 : __add64($l0, 56));
$t5 = (($l3 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
$l1 = ($l0 & 0xFFFFFFFF);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l0 = $t6;
do {
$t7 = __loadI64((($l3 & 0xFFFFFFFF)));
$t8 = ($t7 !== 4777280506600573010);
if ($t8) { break 1; }
__storeI64((($l1 + 40) & 0xFFFFFFFF), 0);
} while (false);
__storeI64($l1, ($l0 & -65536) | 1);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1423494907, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1363945515, 4);
throw new \RuntimeException('wasm trap: unreachable');
}
}
