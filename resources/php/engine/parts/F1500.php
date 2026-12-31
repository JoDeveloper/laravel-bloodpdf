<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1500 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
__storeI64($l1 + 48, 0);
__storeI64($l1 + 40, 0);
__storeI64($l1 + 32, 0);
__storeI64($l1 + 24, 0);
__storeI64($l1 + 56, 0);
__storeI64($l1 + 64, 0);
__storeI64($l1 + 72, 0);
$t0 = __loadI32($l0);
$l2 = $t0;
do {
$t1 = __loadI64($l0 + 8);
$l3 = $t1;
$t2 = __loadI64($l0 + 16);
$l4 = $t2;
$t3 = __ltu64($l3, $l4);
if ($t3) { break 1; }
F68::run(($l1 + 8) & 0xFFFFFFFF, $l2, $l3, $l4, 104, 3372892543);
$t4 = __loadI32($l1 + 8);
$l2 = $t4;
$t5 = __loadI64($l1 + 16);
$l4 = $t5;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l4);
__storeI32($l0, $l2);
} while (false);
$l2 = ($l2 + (__mul32((($l3 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l2, ($l1 + 24) & 0xFFFFFFFF, 56);
__storeI64($l2 + 96, 0);
__storeI64($l2 + 88, -4294967296);
__storeI64($l2 + 80, 0);
__storeI64($l2 + 72, -4167731427214848790);
__storeI64($l2 + 64, 0);
__storeI64($l2 + 56, -4167731427214848790);
__storeI64($l0 + 8, __add64($l3, 1));
$__bloodpdfEngineG0 = ($l1 + 80) & 0xFFFFFFFF;
}
}
