<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1001 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, 193);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, 282876);
do {
$t0 = F58::run(($l3 + 8) & 0xFFFFFFFF, $l1);
$l1 = $t0;
$t1 = ($l1 > 18);
if ($t1) { break 1; }
$t2 = __loadI3216U((($l1 << (1 & 31)) & 0xFFFFFFFF) + 387152);
$l1 = ($l0 + $t2) & 0xFFFFFFFF;
$t3 = __loadI64($l2 + 16);
__storeI64($l1 + 16, $t3);
$t4 = __loadI64($l2 + 8);
__storeI64($l1 + 8, $t4);
$t5 = __loadI64($l2);
__storeI64($l1, $t5);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
