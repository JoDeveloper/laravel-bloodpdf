<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2101 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI64($l1 + 16);
$l5 = $t0;
__storeI64($l4 + 16, $l5);
$t1 = __loadI64($l1 + 8);
__storeI64($l4 + 8, $t1);
$t2 = __loadI64($l1);
__storeI64($l4, $t2);
$l1 = ($l4 + 24) & 0xFFFFFFFF;
do {
do {
$t3 = ($l5 > 0);
if ($t3) { break 1; }
$t4 = ($l5 !== -5764607523034234880);
if ($t4) { break 2; }
} while (false);
F73::run($l4);
} while (false);
$t5 = __loadI64($l2 + 16);
__storeI64($l1 + 16, $t5);
$t6 = __loadI64($l2 + 8);
__storeI64($l1 + 8, $t6);
$t7 = __loadI64($l2);
__storeI64($l1, $t7);
do {
do {
$t8 = __loadI64($l4 + 40);
$l5 = $t8;
$t9 = ($l5 > 0);
if ($t9) { break 1; }
$t10 = ($l5 !== -5764607523034234880);
if ($t10) { break 2; }
} while (false);
F73::run($l1);
} while (false);
__storeI64($l4 + 48, 0);
__storeI328($l4 + 72, 1);
__storeI64($l4 + 56, 0);
__storeI32($l4 + 64, 0);
__storeI32($l4 + 68, $l3);
$t11 = F74::run($l0, 80, 2532400137);
__copy($__bloodpdfEngineM, $t11, $l4, 80);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
