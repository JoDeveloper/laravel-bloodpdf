<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1505 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l7 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
$t0 = !(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
do {
$t1 = (((int)(($l6 === 0))) === 0);
if ($t1) { break 1; }
__storeI328($l0, 0);
return;
} while (false);
$t2 = (int)(($l1 < $l2));
$l2 = (\is_int($v64 = $l1 - $l2) ? $v64 : __sub64($l1, $l2));
$t3 = ($t2 !== ((int)(($l2 < 0))));
if ($t3) { break 2; }
F1871::run($l7, $l2, $l4, $l5, $l6);
__storeI328($l0, 1);
return;
} while (false);
do {
$l2 = (\is_int($v64 = $l1 - $l2) ? $v64 : __sub64($l1, $l2));
$t4 = !(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l7, ($l3 + (((($l2 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, 64);
return;
} while (false);
do {
$t5 = ($l6 === 0);
if ($t5) { break 1; }
__copy($__bloodpdfEngineM, $l7, ($l5 + (((((__remu64(((\is_int($v64 = $l2 - $l4) ? $v64 : __sub64($l2, $l4))), $l6)) & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, 64);
__storeI328($l0, 1);
return;
} while (false);
__storeI328($l0, 0);
return;
} while (false);
F45::run(901771476, 15);
throw new \RuntimeException('wasm trap: unreachable');
}
}
