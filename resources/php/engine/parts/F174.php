<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F174 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F648::run(($l2 + 24) & 0xFFFFFFFF);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F659::run(($l2 + 8) & 0xFFFFFFFF, $l1, 1, $t0, $t1);
do {
do {
do {
do {
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t2;
$t3 = !(($l1 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
$l3 = (\is_int($v64 = $l1 + 32) ? $v64 : __add64($l1, 32));
$t4 = (($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t5;
$l4 = ($l3 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l2 + 40) & 0xFFFFFFFF, $l4, 312);
__fill($__bloodpdfEngineM, $l4, 0, 312);
$l3 = (\is_int($v64 = $l1 + 40) ? $v64 : __add64($l1, 40));
$t6 = (($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t6) { break 3; }
$l4 = ($l1 & 0xFFFFFFFF);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t7;
$t8 = F652::run();
__storeI64((($l3 & 0xFFFFFFFF)), $t8);
__storeI328($l0, 1);
__storeI64($l4, ($l1 & -65536) | 2);
__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF, 312);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 352) & 0xFFFFFFFF;
return;
} while (false);
F45::run(729878857, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(24062195, 2);
throw new \RuntimeException('wasm trap: unreachable');
}
}
