<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2259 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 6176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI328U($l1);
$l3 = $t0;
__storeI328($l1, 0);
do {
do {
$t1 = ($l3 === 0);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, ($l2 + 3376) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 2800);
F313::run(($l2 + 4352) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l2 + 2816) & 0xFFFFFFFF, ($l1 + 984) & 0xFFFFFFFF, 280);
$t2 = __loadI64($l2 + 5920);
__storeI64($l2 + 3112, $t2);
$t3 = __loadI64($l2 + 5912);
__storeI64($l2 + 3104, $t3);
$t4 = __loadI64($l2 + 5904);
__storeI64($l2 + 3096, $t4);
__storeI64($l2 + 5904, 0);
__storeI64($l2 + 5912, 0);
__storeI64($l2 + 5920, 0);
$l3 = ($l2 + 4632) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 3120) & 0xFFFFFFFF, $l3, 128);
__fill($__bloodpdfEngineM, $l3, 0, 128);
$l3 = ($l2 + 4760) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 3248) & 0xFFFFFFFF, $l3, 128);
__fill($__bloodpdfEngineM, $l3, 0, 128);
__copy($__bloodpdfEngineM, ($l2 + 16) & 0xFFFFFFFF, ($l2 + 3376) & 0xFFFFFFFF, 2800);
__storeI328($l1, 1);
__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l2 + 9) & 0xFFFFFFFF, 2807);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, ($l2 + 2816) & 0xFFFFFFFF, 560);
break 2;
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 6176) & 0xFFFFFFFF;
}
}
