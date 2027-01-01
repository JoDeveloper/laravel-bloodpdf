<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F950 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = F63::run(1227752, $l1);
$l1 = $t0;
$t1 = ($l1 > 18);
if ($t1) { break 1; }
$t2 = __loadI32((($l1 << (2 & 31)) & 0xFFFFFFFF) + 1227776);
$l1 = ($l0 + $t2) & 0xFFFFFFFF;
$t3 = __loadI64($l2 + 16);
__storeI64($l1 + 16, $t3);
$t4 = __loadI64($l2 + 8);
__storeI64($l1 + 8, $t4);
$t5 = __loadI64($l2);
__storeI64($l1, $t5);
} while (false);
}
}
