<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F267 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 2944) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F365::run(($l4 + 8) & 0xFFFFFFFF, $l0, $l1);
do {
$t0 = (($l2 & 1) === 0);
if ($t0) { break 1; }
__storeI64($l4 + 2583, 0);
__storeI64($l4 + 2576, 0);
__storeI64($l4 + 1640, 0);
__storeI64($l4 + 1648, 0);
__storeI328($l4 + 1656, 1);
__storeI64($l4 + 536, 0);
__storeI64($l4 + 512, 0);
} while (false);
do {
$t1 = (($l3 & 1) === 0);
if ($t1) { break 1; }
__storeI64($l4 + 2551, 0);
__storeI64($l4 + 2544, 0);
__storeI64($l4 + 1592, 0);
__storeI64($l4 + 1600, 0);
__storeI328($l4 + 1608, 1);
__storeI64($l4 + 520, 0);
__storeI64($l4 + 528, 0);
} while (false);
$t2 = F168::run($l0, ($l4 + 8) & 0xFFFFFFFF);
$l0 = $t2;
$__bloodpdfEngineG0 = ($l4 + 2944) & 0xFFFFFFFF;
return $l0;
}
}
