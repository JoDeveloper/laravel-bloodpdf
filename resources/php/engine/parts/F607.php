<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F607 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 4320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI328U($l1);
$l3 = $t0;
__storeI328($l1, 0);
do {
do {
$t1 = ($l3 === 0);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, ($l2 + 2440) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 1880);
F437::run(($l2 + 3416) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l2 + 1888) & 0xFFFFFFFF, ($l1 + 984) & 0xFFFFFFFF, 272);
$t2 = __loadI64($l2 + 4208);
__storeI64($l2 + 2176, $t2);
$t3 = __loadI64($l2 + 4200);
__storeI64($l2 + 2168, $t3);
$t4 = __loadI64($l2 + 4192);
__storeI64($l2 + 2160, $t4);
__storeI64($l2 + 4192, 0);
__storeI64($l2 + 4200, 0);
__storeI64($l2 + 4208, 0);
$l3 = ($l2 + 3688) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 2184) & 0xFFFFFFFF, $l3, 128);
__fill($__bloodpdfEngineM, $l3, 0, 128);
$l3 = ($l2 + 3816) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 2312) & 0xFFFFFFFF, $l3, 128);
__fill($__bloodpdfEngineM, $l3, 0, 128);
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 2440) & 0xFFFFFFFF, 1880);
__storeI328($l1, 1);
__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l2 + 1) & 0xFFFFFFFF, 1887);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, ($l2 + 1888) & 0xFFFFFFFF, 552);
break 2;
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 4320) & 0xFFFFFFFF;
}
}
