<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1526 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
do {
do {
do {
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (\is_int($v64 = $l5 - $t1) ? $v64 : __sub64($l5, $t1));
$t2 = (($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
F1013::run($l1, ($l0 + 3176) & 0xFFFFFFFF, $l6, $l4);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (\is_int($v64 = $l5 - $t4) ? $v64 : __sub64($l5, $t4));
$t5 = (($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
F1013::run(($l1 + 24) & 0xFFFFFFFF, ($l0 + 3200) & 0xFFFFFFFF, $l6, $l4);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t6;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (\is_int($v64 = $l5 - $t7) ? $v64 : __sub64($l5, $t7));
$t8 = (($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t8) { break 3; }
F1012::run(($l1 + 48) & 0xFFFFFFFF, ($l0 + 3152) & 0xFFFFFFFF, $l6, $l4);
return;
} while (false);
F45::run(1688183247, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1688183247, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1688183247, 28);
throw new \RuntimeException('wasm trap: unreachable');
}
}
