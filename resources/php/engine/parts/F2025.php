<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2025 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI328($l3, 12);
$t0 = __loadI64($l1);
__storeI64($l3 + 8, $t0);
$t1 = __loadI64($l1 + 8);
__storeI64($l3 + 16, $t1);
$t2 = __loadI64($l1 + 16);
__storeI64($l3 + 24, $t2);
$t3 = __loadI64($l1 + 24);
__storeI64($l3 + 32, $t3);
__copy($__bloodpdfEngineM, ($l3 + 40) & 0xFFFFFFFF, $l2, 64);
F60::run($l0, $l3);
$__bloodpdfEngineG0 = ($l3 + 624) & 0xFFFFFFFF;
}
}
