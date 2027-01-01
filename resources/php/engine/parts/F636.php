<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F636 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 2928) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI328U($l0);
$l3 = $t0;
$l4 = 0;
__storeI328($l0, 0);
do {
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = __loadI328U($l0 + 8);
$l3 = $t2;
$l5 = ($l0 + 9) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 1953) & 0xFFFFFFFF, $l5, 975);
do {
$t3 = (($l3 & 255) === 0);
if ($t3) { break 1; }
__copy($__bloodpdfEngineM, ($l2 + 984) & 0xFFFFFFFF, ($l0 + 16) & 0xFFFFFFFF, 968);
$t4 = __loadI64($l1);
$l6 = $t4;
__storeI64($l1, 0);
$t5 = __loadI64($l1 + 8);
$l7 = $t5;
__storeI64($l1 + 8, 0);
$t6 = __loadI64($l1 + 16);
$l8 = $t6;
__storeI64($l1 + 16, 0);
__storeI64($l2 + 1872, $l8);
__storeI64($l2 + 1864, $l7);
__storeI64($l2 + 1856, $l6);
$t7 = __loadI32($l1);
$t8 = __loadI64($l1 + 8);
$t9 = __loadI64($l1 + 16);
F1596::run($t7, $t8, $t9);
$t10 = __loadI64($l0 + 904);
__storeI64($l1 + 16, $t10);
$t11 = __loadI64($l0 + 896);
__storeI64($l1 + 8, $t11);
$t12 = __loadI64($l0 + 888);
__storeI64($l1, $t12);
__copy($__bloodpdfEngineM, ($l2 + 16) & 0xFFFFFFFF, ($l2 + 984) & 0xFFFFFFFF, 968);
__copy($__bloodpdfEngineM, ($l2 + 1953) & 0xFFFFFFFF, ($l2 + 9) & 0xFFFFFFFF, 975);
$l4 = 1;
} while (false);
__storeI328($l0 + 8, $l4);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l5, ($l2 + 1953) & 0xFFFFFFFF, 975);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 2928) & 0xFFFFFFFF;
}
}
