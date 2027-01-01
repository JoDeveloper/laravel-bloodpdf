<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F212 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
$t0 = __loadI328U($l2);
$t1 = ($t0 === 5);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, $l0, $l1, 56);
$t2 = __loadI328U($l0);
$t3 = ($t2 < 2);
if ($t3) { break 3; }
break 2;
} while (false);
do {
$t4 = __loadI328U($l1);
$t5 = ($t4 === 5);
if ($t5) { break 1; }
__copy($__bloodpdfEngineM, $l0, $l2, 56);
$t6 = __loadI328U($l0);
$t7 = ($t6 >= 2);
if ($t7) { break 2; }
break 3;
} while (false);
__fill($__bloodpdfEngineM, ($l3 + 64) & 0xFFFFFFFF, 0, 48);
F246::run(($l3 + 64) & 0xFFFFFFFF, $l1, $l2);
__storeI328($l3 + 8, 0);
F246::run(($l3 + 64) & 0xFFFFFFFF, $l2, ($l3 + 8) & 0xFFFFFFFF);
__storeI328($l0, 5);
$t8 = __loadI64($l3 + 80);
__storeI64($l0 + 24, $t8);
$t9 = __loadI64($l3 + 72);
__storeI64($l0 + 16, $t9);
$t10 = __loadI64($l3 + 64);
__storeI64($l0 + 8, $t10);
$t11 = __loadI64($l3 + 88);
__storeI64($l0 + 32, $t11);
$t12 = __loadI64($l3 + 96);
__storeI64($l0 + 40, $t12);
$t13 = __loadI64($l3 + 104);
__storeI64($l0 + 48, $t13);
break 2;
} while (false);
F247::run($l0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
}
}
