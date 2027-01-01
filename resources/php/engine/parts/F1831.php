<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1831 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 24, 0);
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
$l7 = 0;
do {
do {
$t0 = F2043::run($l1, $l2, $l3, $l4, $l5, 1.0, 0.0, 0.0, 1.0, 0, ($l6 + 8) & 0xFFFFFFFF);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$t2 = __loadI64($l6 + 24);
$t3 = ($t2 === 0);
if ($t3) { break 2; }
$t4 = __loadI6432U($l6 + 8);
F85::run($t4);
break 2;
} while (false);
$t5 = __loadI64($l6 + 24);
__storeI64($l0 + 24, $t5);
$t6 = __loadI64($l6 + 16);
__storeI64($l0 + 16, $t6);
$t7 = __loadI64($l6 + 8);
__storeI64($l0 + 8, $t7);
$l7 = 1;
} while (false);
__storeI328($l0, $l7);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
