<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1795 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l6 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI328($l6, 18);
$t0 = __loadI64($l1);
__storeI64($l6 + 8, $t0);
$t1 = __loadI64($l1 + 8);
__storeI64($l6 + 16, $t1);
$t2 = __loadI64($l1 + 16);
__storeI64($l6 + 24, $t2);
$t3 = __loadI64($l1 + 24);
__storeI64($l6 + 32, $t3);
__copy($__bloodpdfEngineM, ($l6 + 40) & 0xFFFFFFFF, $l2, 64);
__storeI328($l6 + 120, $l5);
__storeF64($l6 + 112, $l4);
__storeI32($l6 + 104, $l3);
F60::run($l0, $l6);
$__bloodpdfEngineG0 = ($l6 + 624) & 0xFFFFFFFF;
}
}
