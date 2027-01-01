<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2298 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
__fill($__bloodpdfEngineM, $l0, 0, 48);
$t0 = __loadI64($l1 + 48);
__storeI64($l0 + 48, $t0);
$t1 = __loadI64($l1 + 56);
__storeI64($l0 + 56, $t1);
$t2 = __loadI64($l1 + 64);
__storeI64($l0 + 64, $t2);
$t3 = __loadI32($l1 + 89);
$l4 = $t3;
$t4 = __loadI3216U($l1 + 94);
$l5 = $t4;
$t5 = __loadI64($l1 + 76);
$l6 = $t5;
$t6 = __loadI328U($l1 + 93);
$l7 = $t6;
$t7 = __loadI328U($l1 + 88);
$l1 = $t7;
F287::run(($l0 + 48) & 0xFFFFFFFF);
__storeI328($l0 + 88, $l1);
__storeI32($l0 + 72, $l2);
__storeI328($l0 + 93, $l7);
__storeI64($l0 + 76, $l6);
__storeI3216($l0 + 94, $l5);
__storeI32($l0 + 89, $l4);
__storeI32($l0 + 84, ((($l3 & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF);
}
}
