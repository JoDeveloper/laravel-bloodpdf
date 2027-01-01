<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1015 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__fill($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, 0, 72);
do {
do {
do {
if (($addr = $l1 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (\is_int($v64 = $l4 - $t1) ? $v64 : __sub64($l4, $t1));
$t2 = (($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l1 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (\is_int($v64 = $l4 - $t4) ? $v64 : __sub64($l4, $t4));
$t5 = (($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
if (($addr = $l1 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t6;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (\is_int($v64 = $l4 - $t7) ? $v64 : __sub64($l4, $t7));
$t8 = (($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t8) { break 3; }
F1013::run(($l1 + 3176) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, $l5, 1);
F1013::run(($l1 + 3200) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF, $l6, 1);
F1012::run(($l1 + 3152) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF, $l7, 1);
__copy($__bloodpdfEngineM, $l0, ($l3 + 8) & 0xFFFFFFFF, 72);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
return;
} while (false);
F45::run(585999172, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(585999172, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(585999172, 19);
throw new \RuntimeException('wasm trap: unreachable');
}
}
