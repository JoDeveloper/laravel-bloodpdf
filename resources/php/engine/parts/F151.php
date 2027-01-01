<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F151 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F497::run(($l4 + 8) & 0xFFFFFFFF, $l0, $l1);
do {
$t0 = (($l2 & 1) === 0);
if ($t0) { break 1; }
__storeI64($l4 + 2759, 0);
__storeI64($l4 + 2752, 0);
__storeI64($l4 + 1768, 0);
__storeI64($l4 + 1776, 0);
__storeI328($l4 + 1784, 1);
__storeI3216($l4 + 822, 0);
__storeI3216($l4 + 816, 0);
__storeI32($l4 + 812, 0);
__storeI32($l4 + 800, 0);
__storeI64($l4 + 792, 0);
__storeI64($l4 + 768, 0);
} while (false);
do {
$t1 = (($l3 & 1) === 0);
if ($t1) { break 1; }
__storeI64($l4 + 2727, 0);
__storeI64($l4 + 2720, 0);
__storeI64($l4 + 1720, 0);
__storeI64($l4 + 1728, 0);
__storeI328($l4 + 1736, 1);
__storeI32($l4 + 818, 0);
__storeI64($l4 + 804, 0);
__storeI64($l4 + 776, 0);
__storeI64($l4 + 784, 0);
} while (false);
$t2 = F139::run($l0, ($l4 + 8) & 0xFFFFFFFF);
$l0 = $t2;
$__bloodpdfEngineG0 = ($l4 + 3136) & 0xFFFFFFFF;
return $l0;
}
}
