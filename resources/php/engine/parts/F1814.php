<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1814 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l5 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI328($l5, 16);
$t0 = __loadI64($l1);
__storeI64($l5 + 8, $t0);
$t1 = __loadI64($l1 + 8);
__storeI64($l5 + 16, $t1);
$t2 = __loadI64($l1 + 16);
__storeI64($l5 + 24, $t2);
$t3 = __loadI64($l1 + 24);
__storeI64($l5 + 32, $t3);
__copy($__bloodpdfEngineM, ($l5 + 40) & 0xFFFFFFFF, $l2, 64);
__storeF64($l5 + 112, $l4);
__storeI32($l5 + 104, $l3);
F60::run($l0, $l5);
$__bloodpdfEngineG0 = ($l5 + 624) & 0xFFFFFFFF;
}
}
