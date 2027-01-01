<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1855 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F1857::run(($l6 + 24) & 0xFFFFFFFF, $l1, $l2, $l3);
do {
do {
$t0 = __loadI328U($l6 + 24);
$t1 = $t0;
if ($t1) { break 1; }
$l7 = 0;
$l8 = 0;
break 2;
} while (false);
$t2 = __loadI64($l6 + 48);
__storeI64($l6 + 72, $t2);
$t3 = __loadI64($l6 + 40);
__storeI64($l6 + 64, $t3);
$t4 = __loadI64($l6 + 32);
__storeI64($l6 + 56, $t4);
$t5 = __loadF64($l1 + 264);
F1945::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 56) & 0xFFFFFFFF, $l4, $l5, $t5);
$t6 = __loadI64($l6 + 16);
$l8 = $t6;
$t7 = __loadI64($l6 + 8);
$l7 = $t7;
$t8 = __loadI64($l6 + 72);
$t9 = ($t8 <= 0);
if ($t9) { break 1; }
F64::run(($l6 + 56) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 8, $l8);
__storeI64($l0, $l7);
$__bloodpdfEngineG0 = ($l6 + 80) & 0xFFFFFFFF;
}
}
