<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1672 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__copy($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, $l1, 104);
__fill($__bloodpdfEngineM, $l1, 0, 104);
$t0 = __loadI64($l1 + 104);
$l4 = $t0;
__storeI64($l1 + 104, 0);
$t1 = __loadI64($l1 + 112);
$l5 = $t1;
__storeI64($l1 + 112, 0);
$t2 = __loadI64($l1 + 120);
$l6 = $t2;
__storeI64($l1 + 120, 0);
$t3 = __loadI64($l1 + 128);
$l7 = $t3;
__storeI64($l1 + 128, 0);
$t4 = __loadI64($l1 + 136);
$l8 = $t4;
__storeI64($l1 + 136, 0);
$t5 = __loadI64($l1 + 144);
$l9 = $t5;
__storeI64($l1 + 144, 0);
__storeI64($l3 + 136, $l6);
__storeI64($l3 + 128, $l5);
__storeI64($l3 + 120, $l4);
__storeI64($l3 + 144, $l7);
__storeI64($l3 + 152, $l8);
__storeI64($l3 + 160, $l9);
$t6 = __loadI64($l1 + 152);
$l4 = $t6;
__storeI64($l1 + 152, 0);
__storeI64($l3 + 168, $l4);
$t7 = __loadI64($l1 + 160);
__storeI64($l3 + 176, $t7);
$t8 = __loadI64($l1 + 168);
__storeI64($l3 + 184, $t8);
__storeI64($l1 + 168, 0);
__storeI64($l1 + 160, 0);
__storeI3216($l3 + 192, 256);
__storeI32($l3 + 112, $l2);
__storeI328($l3, 0);
F1661::run($l0, $l3);
$__bloodpdfEngineG0 = ($l3 + 320) & 0xFFFFFFFF;
}
}
