<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1947 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l7 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 24, $l3);
__storeI32($l7 + 20, 0);
__storeI32($l7 + 16, $l1);
$t0 = __loadI64($l5);
__storeI64($l7 + 40, $t0);
$t1 = __loadI64($l5 + 8);
__storeI64($l7 + 48, $t1);
$t2 = __loadI64($l5 + 16);
$l3 = $t2;
__storeI64($l7 + 56, $l3);
__storeI64($l7 + 32, 0);
do {
do {
$t3 = ($l3 > 0);
if ($t3) { break 1; }
$t4 = ($l3 !== -5764607523034234880);
if ($t4) { break 2; }
} while (false);
F179::run(($l7 + 40) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 64, 0);
__storeI328($l7 + 88, 1);
__storeI64($l7 + 72, 0);
__storeI32($l7 + 80, 0);
__storeI32($l7 + 84, $l6);
$t5 = __loadI32($l0);
$l5 = $t5;
do {
$t6 = __loadI64($l0 + 8);
$l3 = $t6;
$t7 = __loadI64($l0 + 16);
$l8 = $t7;
$t8 = __ltu64($l3, $l8);
if ($t8) { break 1; }
F68::run($l7, $l5, $l3, $l8, 80, 4239252167);
$t9 = __loadI32($l7);
$l5 = $t9;
$t10 = __loadI64($l7 + 8);
$l8 = $t10;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l8);
__storeI32($l0, $l5);
} while (false);
__copy($__bloodpdfEngineM, ($l5 + (__mul32((($l3 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF, ($l7 + 16) & 0xFFFFFFFF, 80);
__storeI64($l0 + 8, __add64($l3, 1));
$__bloodpdfEngineG0 = ($l7 + 96) & 0xFFFFFFFF;
}
}
