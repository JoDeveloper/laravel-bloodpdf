<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1822 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l7 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI328($l7, 17);
$t0 = __loadI64($l1);
__storeI64($l7 + 8, $t0);
$t1 = __loadI64($l1 + 8);
__storeI64($l7 + 16, $t1);
$t2 = __loadI64($l1 + 16);
__storeI64($l7 + 24, $t2);
$t3 = __loadI64($l1 + 24);
__storeI64($l7 + 32, $t3);
$t4 = __loadI64($l2);
__storeI64($l7 + 40, $t4);
$t5 = __loadI64($l2 + 8);
__storeI64($l7 + 48, $t5);
$t6 = __loadI64($l2 + 16);
__storeI64($l7 + 56, $t6);
$t7 = __loadI64($l2 + 24);
__storeI64($l7 + 64, $t7);
__copy($__bloodpdfEngineM, ($l7 + 72) & 0xFFFFFFFF, $l3, 64);
__storeF64($l7 + 176, $l6);
__storeI32($l7 + 168, $l5);
$t8 = __loadI64($l4 + 24);
__storeI64($l7 + 160, $t8);
$t9 = __loadI64($l4 + 16);
__storeI64($l7 + 152, $t9);
$t10 = __loadI64($l4 + 8);
__storeI64($l7 + 144, $t10);
$t11 = __loadI64($l4);
__storeI64($l7 + 136, $t11);
F60::run($l0, $l7);
$__bloodpdfEngineG0 = ($l7 + 624) & 0xFFFFFFFF;
}
}
