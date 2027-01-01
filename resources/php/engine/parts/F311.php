<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F311 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = __loadI64($l1);
__storeI64($l0, $t0);
$t1 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t1);
$t2 = __loadI64($l1 + 16);
__storeI64($l0 + 16, $t2);
$t3 = __loadI3216U($l1 + 88);
$l3 = $t3;
$t4 = __loadI64($l1 + 76);
$l4 = $t4;
$t5 = __loadI328U($l1 + 93);
$l5 = $t5;
F287::run($l0);
$t6 = __loadI64($l1 + 40);
__storeI64($l0 + 40, $t6);
$t7 = __loadI64($l1 + 32);
__storeI64($l0 + 32, $t7);
$t8 = __loadI64($l1 + 24);
__storeI64($l0 + 24, $t8);
F287::run(($l0 + 24) & 0xFFFFFFFF);
$t9 = __loadI64($l1 + 48);
__storeI64($l0 + 48, $t9);
$t10 = __loadI64($l1 + 56);
__storeI64($l0 + 56, $t10);
$t11 = __loadI64($l1 + 64);
__storeI64($l0 + 64, $t11);
$t12 = __loadI3216U($l1 + 90);
$l6 = $t12;
$t13 = __loadI328U($l1 + 92);
$l7 = $t13;
$t14 = __loadI3216U($l1 + 94);
$l8 = $t14;
F287::run(($l0 + 48) & 0xFFFFFFFF);
__storeI32($l0 + 72, $l2);
__storeI328($l0 + 93, $l5);
__storeI64($l0 + 76, $l4);
__storeI3216($l0 + 94, $l8);
__storeI328($l0 + 92, $l7);
__storeI3216($l0 + 90, $l6);
__storeI3216($l0 + 88, $l3);
$t15 = __loadI32($l1 + 84);
__storeI32($l0 + 84, $t15);
}
}
