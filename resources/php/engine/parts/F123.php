<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F123 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
do {
do {
$l5 = $l1;
$l6 = (\is_int($v64 = $l5 + -14) ? $v64 : __add64($l5, -14));
$t0 = (($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = !(($l6 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN));
if ($t2) { break 2; }
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = F276::run(($t3 + (__mul32((($l6 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF, $l2);
$l0 = $t4;
do {
$t5 = ($l3 <= (0.0));
if ($t5) { break 1; }
$l3 = (__fdiv((\floor((($l3 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
} while (false);
$s0 = $l4 + (__fdiv(($l3 * ((float)($l0 & 65535))), (1000.0)));
return $s0;
} while (false);
F45::run(1831882056, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1831882056, 2);
throw new \RuntimeException('wasm trap: unreachable');
}
}
