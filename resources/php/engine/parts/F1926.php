<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1926 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI64($l1 + 8);
$l3 = $t0;
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 16);
$l4 = $t2;
$t3 = __loadI32($l1);
$l5 = $t3;
$l3 = __add64($l3, -1);
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l5 + (__mul32((($l3 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF, 624);
do {
$t4 = ($l4 !== 0);
if ($t4) { break 1; }
__storeI64($l2 + 648, 0);
__storeI64($l2 + 640, $l3);
__storeI32($l2 + 636, 0);
__storeI32($l2 + 632, $l5);
F335::run(($l2 + 632) & 0xFFFFFFFF, $l3, $l3, 1627311993);
$t5 = __loadI64($l2 + 640);
$l3 = $t5;
$t6 = __loadI32($l2 + 632);
$l5 = $t6;
$t7 = __loadI64($l2 + 648);
__storeI64($l1 + 16, $t7);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l5);
F1827::run(($l2 + 8) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
__storeI64($l1 + 8, $l3);
__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 624);
break 2;
} while (false);
__storeI328($l0, 1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 656) & 0xFFFFFFFF;
}
}
