<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2570 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = ((4096 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
do {
do {
do {
do {
$t1 = !(($l0 ^ \PHP_INT_MIN) < (25 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l0 = 0;
break 2;
} while (false);
do {
$t2 = !(($l0 ^ \PHP_INT_MIN) < (57 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l0 = 1;
break 2;
} while (false);
$l1 = ((((($l0 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF) >> (5 & 31)) & 127;
$t3 = __loadI328U((($l1 + 1249284) & 0xFFFFFFFF));
$l2 = $t3;
$t4 = $l1;
if ($t4) { break 2; }
$l0 = $l2;
} while (false);
$l0 = 32 << ($l0 & 63);
break 2;
} while (false);
$t5 = __loadI6416U((((($l2 << (1 & 31)) & 0xFFFFFFFF) + 1249412) & 0xFFFFFFFF));
$l0 = $t5;
} while (false);
$l3 = (\is_int($v64 = $l0 + -8) ? $v64 : __add64($l0, -8));
$t6 = (($l0 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t6) { break 2; }
$s0 = $l3;
return $s0;
} while (false);
$s0 = (((140737488355328 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN))) ? 281474976710655 : (1 << ((__sub64(64, (__clz64(((\is_int($v64 = $l0 + -1) ? $v64 : __add64($l0, -1))))))) & 63));
return $s0;
} while (false);
F45::run(941960023, 10);
throw new \RuntimeException('wasm trap: unreachable');
}
}
