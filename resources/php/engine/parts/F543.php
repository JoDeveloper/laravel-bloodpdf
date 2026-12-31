<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F543 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 5712) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI328U($l0);
$l3 = $t0;
__storeI328($l0, 0);
do {
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$l3 = ($l0 + 1) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 3832) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, 1880);
$t2 = __loadI328U($l2 + 3832);
$l4 = $t2;
__storeI328($l2 + 3832, 0);
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
__copy($__bloodpdfEngineM, ($l2 + 2864) & 0xFFFFFFFF, ($l0 + 16) & 0xFFFFFFFF, 968);
$t4 = __loadI64($l1);
$l5 = $t4;
__storeI64($l1, 0);
$t5 = __loadI64($l1 + 8);
$l6 = $t5;
__storeI64($l1 + 8, 0);
$t6 = __loadI64($l1 + 16);
$l7 = $t6;
__storeI64($l1 + 16, 0);
__storeI64($l2 + 3752, $l7);
__storeI64($l2 + 3744, $l6);
__storeI64($l2 + 3736, $l5);
$t7 = __loadI32($l1);
$t8 = __loadI64($l1 + 8);
$t9 = __loadI64($l1 + 16);
F1640::run($t7, $t8, $t9);
$t10 = __loadI64($l0 + 904);
__storeI64($l1 + 16, $t10);
$t11 = __loadI64($l0 + 896);
__storeI64($l1 + 8, $t11);
$t12 = __loadI64($l0 + 888);
__storeI64($l1, $t12);
__copy($__bloodpdfEngineM, ($l2 + 1896) & 0xFFFFFFFF, ($l2 + 2864) & 0xFFFFFFFF, 968);
__storeI328($l2 + 3832, 1);
__copy($__bloodpdfEngineM, (($l2 + 3832) & 0xFFFFFFFF) | 1, ($l2 + 1889) & 0xFFFFFFFF, 975);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 9) & 0xFFFFFFFF, ($l2 + 3832) & 0xFFFFFFFF, 1880);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l3, ($l2 + 2) & 0xFFFFFFFF, 1887);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 5712) & 0xFFFFFFFF;
}
}
