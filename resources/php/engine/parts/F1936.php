<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1936 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 432) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
__storeI64($l4 + 424, 0);
__storeI64($l4 + 416, 0);
__storeI64($l4 + 408, 0);
$l6 = 0;
__fill($__bloodpdfEngineM, ($l4 + 80) & 0xFFFFFFFF, 0, 328);
__storeI32($l4 + 40, 0);
__storeI328($l4 + 48, 0);
__storeI328($l4 + 44, 0);
__storeI64($l4 + 32, 0);
F1065::run($l4, $l1, $l2, $l3, 437376, 0, 4294967295, ($l4 + 80) & 0xFFFFFFFF, ($l4 + 408) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF, 0);
do {
$t0 = __loadI328U($l4 + 48);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
F1066::run(($l4 + 48) & 0xFFFFFFFF);
} while (false);
F1179::run(($l4 + 80) & 0xFFFFFFFF);
F69::run(0, 0, 0);
$l2 = 309776;
$l3 = 0;
do {
$t2 = __loadI328U($l4);
$t3 = (($t2 & 1) === 0);
if ($t3) { break 1; }
$t4 = __loadI32($l4 + 8);
$l2 = $t4;
$t5 = __loadI32($l4 + 12);
$l6 = $t5;
$t6 = __loadI64($l4 + 16);
$l5 = $t6;
$t7 = __loadI64($l4 + 24);
$l3 = $t7;
} while (false);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l2);
$__bloodpdfEngineG0 = ($l4 + 432) & 0xFFFFFFFF;
}
}
