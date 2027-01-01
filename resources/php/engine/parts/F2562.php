<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2562 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l8 = 0;
do {
do {
do {
$l7 = (int)(($l0 === 0));
$t0 = $l7;
if ($t0) { break 1; }
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = ((16 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$t3 = __ltu64(4294967295, (($l3 | $l1) | $l4));
if ($t3) { break 1; }
F2557::run($l6);
$t4 = !(($l0 ^ \PHP_INT_MIN) < (4294967296 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
$l4 = (\is_int($v64 = $l4 * $l3) ? $v64 : __mul64($l4, $l3));
$t5 = ($l0 & 0xFFFFFFFF);
$l0 = (\is_int($v64 = $l4 + 8) ? $v64 : __add64($l4, 8));
$t6 = F19::run($t5, (((2147483647 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN))) ? 4294967295 : (($l0 & 0xFFFFFFFF)));
$l7 = $t6;
$t7 = ($l7 === 0);
if ($t7) { break 3; }
$t8 = __loadI64(0 + 1297128);
__storeI64(0 + 1297128, (\is_int($v64 = $t8 + $l0) ? $v64 : __add64($t8, $l0)));
__storeI64((($l7 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
$s0 = $l7;
return $s0;
} while (false);
$t9 = F2559::run($l3, $l4, $l5, $l6);
$l5 = $t9;
do {
$t10 = $l7;
if ($t10) { break 1; }
do {
$l3 = (\is_int($v64 = $l4 * $l3) ? $v64 : __mul64($l4, $l3));
$l3 = ((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l2 : $l3;
$l4 = (\is_int($v64 = $l4 * $l1) ? $v64 : __mul64($l4, $l1));
$l7 = (int)(($l1 === 0));
$l4 = ($l7) ? $l3 : (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l3 : $l4);
$t11 = ($l4 === 0);
if ($t11) { break 1; }
$l8 = ($l4 & 0xFFFFFFFF);
$t12 = ($l8 === 0);
if ($t12) { break 1; }
__copy($__bloodpdfEngineM, ($l5 & 0xFFFFFFFF), ($l0 & 0xFFFFFFFF), $l8);
} while (false);
$t13 = $l7;
if ($t13) { break 1; }
F16::run(($l0 & 0xFFFFFFFF));
} while (false);
$s0 = $l5;
return $s0;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F24::run(7, $l6);
throw new \RuntimeException('wasm trap: unreachable');
}
}
