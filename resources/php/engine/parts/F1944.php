<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1944 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI64($l1 + 16);
$l5 = $t0;
__storeI64($l4 + 32, $l5);
$t1 = __loadI64($l1 + 8);
__storeI64($l4 + 24, $t1);
$t2 = __loadI64($l1);
__storeI64($l4 + 16, $t2);
$l1 = ($l4 + 40) & 0xFFFFFFFF;
do {
do {
$t3 = ($l5 > 0);
if ($t3) { break 1; }
$t4 = ($l5 !== -5764607523034234880);
if ($t4) { break 2; }
} while (false);
F179::run(($l4 + 16) & 0xFFFFFFFF);
} while (false);
$t5 = __loadI64($l2 + 16);
__storeI64($l1 + 16, $t5);
$t6 = __loadI64($l2 + 8);
__storeI64($l1 + 8, $t6);
$t7 = __loadI64($l2);
__storeI64($l1, $t7);
do {
do {
$t8 = __loadI64($l4 + 56);
$l5 = $t8;
$t9 = ($l5 > 0);
if ($t9) { break 1; }
$t10 = ($l5 !== -5764607523034234880);
if ($t10) { break 2; }
} while (false);
F179::run($l1);
} while (false);
__storeI64($l4 + 64, 0);
__storeI328($l4 + 88, 1);
__storeI64($l4 + 72, 0);
__storeI32($l4 + 80, 0);
__storeI32($l4 + 84, $l3);
$t11 = __loadI32($l0);
$l1 = $t11;
do {
$t12 = __loadI64($l0 + 8);
$l5 = $t12;
$t13 = __loadI64($l0 + 16);
$l6 = $t13;
$t14 = __ltu64($l5, $l6);
if ($t14) { break 1; }
F68::run($l4, $l1, $l5, $l6, 80, 2532400137);
$t15 = __loadI32($l4);
$l1 = $t15;
$t16 = __loadI64($l4 + 8);
$l6 = $t16;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l6);
__storeI32($l0, $l1);
} while (false);
__copy($__bloodpdfEngineM, ($l1 + (__mul32((($l5 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF, 80);
__storeI64($l0 + 8, __add64($l5, 1));
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
