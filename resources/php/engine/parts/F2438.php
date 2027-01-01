<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2438 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
$t0 = __loadI64($l1 + 8);
$l6 = $t0;
$t1 = ($l6 === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l1);
F2446::run(($l5 + 40) & 0xFFFFFFFF, $l0, $t2, $l6, 0, $l2, $l3);
__storeI64($l1 + 8, 0);
do {
$t3 = __loadI64($l5 + 48);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
__storeI648((($l5 + 31) & 0xFFFFFFFF), 0);
__storeI6416((($l5 + 29) & 0xFFFFFFFF), 0);
__storeI6432($l5 + 25, 0);
__storeI32($l5 + 32, 0);
__storeI328($l5 + 24, 0);
__storeI3216($l5 + 36, 8);
$t5 = __loadI64($l5 + 40);
__storeI64($l5, $t5);
$t6 = __loadI64($l5 + 48);
__storeI64($l5 + 8, $t6);
$t7 = __loadI64($l5 + 56);
__storeI64($l5 + 16, $t7);
F2439::run($l4, $l5);
break 2;
} while (false);
$t8 = __loadI32($l5 + 40);
$t9 = __loadI64($l5 + 56);
F1084::run($t8, 0, $t9);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
}
}
