<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F391 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 928) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
do {
$t0 = __loadI64($l1 + 8);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 16);
$l3 = $t2;
$t3 = __loadI32($l1);
$l4 = $t3;
$t4 = __loadI64($l1 + 8);
$l5 = __add64($t4, -1);
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l4 + (__mul32((($l5 & 0xFFFFFFFF)), 896))) & 0xFFFFFFFF, 896);
$t5 = ($l3 === 0);
if ($t5) { break 2; }
__storeI64($l1 + 8, $l5);
break 3;
} while (false);
__storeI328($l0, 1);
break 3;
} while (false);
__storeI64($l2 + 904, 0);
__storeI64($l2 + 920, 0);
__storeI64($l2 + 912, $l5);
__storeI32($l2 + 904, $l4);
F363::run(($l2 + 904) & 0xFFFFFFFF, $l5, $l5, 1762250593);
$t6 = __loadI32($l2 + 904);
__storeI32($l1, $t6);
$t7 = __loadI64($l2 + 912);
__storeI64($l1 + 8, $t7);
$t8 = __loadI64($l2 + 920);
__storeI64($l1 + 16, $t8);
F415::run(($l2 + 8) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 896);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 928) & 0xFFFFFFFF;
}
}
