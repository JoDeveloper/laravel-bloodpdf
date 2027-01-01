<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1516 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI328($l4, 20);
$t0 = __loadI64($l1);
__storeI64($l4 + 8, $t0);
$t1 = __loadI64($l1 + 8);
__storeI64($l4 + 16, $t1);
$t2 = __loadI64($l1 + 16);
__storeI64($l4 + 24, $t2);
$t3 = __loadI64($l1 + 24);
__storeI64($l4 + 32, $t3);
__copy($__bloodpdfEngineM, ($l4 + 40) & 0xFFFFFFFF, $l2, 64);
__copy($__bloodpdfEngineM, ($l4 + 104) & 0xFFFFFFFF, $l3, 152);
F60::run($l0, $l4);
$__bloodpdfEngineG0 = ($l4 + 624) & 0xFFFFFFFF;
}
}
