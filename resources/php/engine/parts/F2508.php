<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2508 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
if (($addr = $l0 + 64) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = __loadF64((($l0 + ((($t0 << (3 & 31)) & 0xFFFFFFFF) & 8)) & 0xFFFFFFFF));
$l2 = $t1;
do {
do {
do {
if (($addr = $l0 + 65) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t4;
$l4 = (\is_int($v64 = $l3 - $l1) ? $v64 : __sub64($l3, $l1));
$t5 = (($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
$l1 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$t6 = (($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t6) { break 3; }
} while (false);
do {
do {
if (($addr = $l0 + 67) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = $t7;
if ($t8) { break 1; }
$l5 = 0.0;
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 !== 1);
if ($t10) { break 2; }
} while (false);
$l5 = 0.5;
} while (false);
$t11 = F2509::run($l0);
$s0 = $l2 + ($t11 * ($l5 + (__u64tof($l1))));
return $s0;
} while (false);
F45::run(539931615, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(539931615, 12);
throw new \RuntimeException('wasm trap: unreachable');
}
}
