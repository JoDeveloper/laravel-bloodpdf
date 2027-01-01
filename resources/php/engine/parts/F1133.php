<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1133 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l3 = 1;
do {
do {
if (($addr = $l0 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l0 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($t2 + (__mul32((($l1 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$t3 = __loadI64((($l0 + 88) & 0xFFFFFFFF));
$l1 = $t3;
$t4 = !(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$t5 = __loadI32((($l0 + 80) & 0xFFFFFFFF));
$t6 = F1141::run($t5, $l1, $l2);
$l1 = $t6;
$l3 = (\is_int($v64 = $l1 - $l2) ? $v64 : __sub64($l1, $l2));
$t7 = (($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t7) { break 2; }
} while (false);
$s0 = $l3;
return $s0;
} while (false);
F45::run(1559070336, 19);
throw new \RuntimeException('wasm trap: unreachable');
}
}
