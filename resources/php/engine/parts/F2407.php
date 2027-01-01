<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2407 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
do {
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 !== 8192);
if ($t1) { break 1; }
if (($addr = $l0 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2;
$l3 = (\is_int($v64 = $l2 + $l1) ? $v64 : __add64($l2, $l1));
$t3 = (($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t3) { break 3; }
$t4 = (($l3 ^ \PHP_INT_MIN) < (65537 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
} while (false);
$t5 = F267::run(8192, 2, 24090971);
$l4 = ($t5 & 0xFFFFFFFF);
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = __loadI6432U($l0);
F85::run($t8);
} while (false);
__storeI64($l0 + 16, 8192);
__storeI64($l0 + 8, 8192);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l4);
$l2 = 1;
} while (false);
$l1 = (\is_int($v64 = $l2 + $l1) ? $v64 : __add64($l2, $l1));
$t9 = (($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t9) { break 2; }
__storeI64($l0 + 72, $l1);
$s0 = $l2;
return $s0;
} while (false);
F45::run(12045485, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(12045485, 33);
throw new \RuntimeException('wasm trap: unreachable');
}
}
