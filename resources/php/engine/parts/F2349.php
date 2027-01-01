<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2349 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
do {
$t0 = ($l6 === 0);
if ($t0) { break 1; }
F2558::run($l6);
} while (false);
do {
$t1 = !(($l2 ^ \PHP_INT_MIN) < (281474976710656 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l2 = (((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : 1;
$t2 = F2559::run($l2, $l4, $l5, $l6);
$l5 = $t2;
do {
$l6 = (($l1 === 0)) ? 0 : (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l3 : $l2);
$t3 = ($l6 === 0);
if ($t3) { break 1; }
$l7 = (((\is_int($v64 = $l6 * $l4) ? $v64 : __mul64($l6, $l4))) & 0xFFFFFFFF);
$t4 = ($l7 === 0);
if ($t4) { break 1; }
__copy($__bloodpdfEngineM, ($l5 & 0xFFFFFFFF), ($l1 & 0xFFFFFFFF), $l7);
} while (false);
__storeI64($l0 + 16, $l2);
__storeI64($l0 + 8, $l6);
__storeI64($l0, $l5);
return;
} while (false);
F24::run(7, $l6);
throw new \RuntimeException('wasm trap: unreachable');
}
}
