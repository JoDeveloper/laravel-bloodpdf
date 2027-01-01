<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F176 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
do {
$t0 = F2605::run($l1, $l2, $l3);
$l3 = $t0;
$t1 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
__storeI328($l0 + 8, 0);
__storeI64($l4 + 8, $l3);
$t2 = F2625::run($l1, $l2, ($l4 + 8) & 0xFFFFFFFF);
$l1 = $t2;
__storeI64($l0 + 56, 0);
__storeI64($l0 + 48, 20);
__storeI32($l0 + 44, 0);
__storeI32($l0 + 40, 1050593);
__storeI64($l0 + 64, $l3);
__storeI328($l0 + 72, $l1 & 255);
$l5 = 1;
} while (false);
__storeI328($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
}
}
