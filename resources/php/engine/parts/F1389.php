<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1389 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI64($l3 + 16);
$l5 = $t0;
__storeI64($l4 + 24, $l5);
$t1 = __loadI64($l3 + 8);
__storeI64($l4 + 16, $t1);
$t2 = __loadI64($l3);
__storeI64($l4 + 8, $t2);
do {
do {
$t3 = ($l5 > 0);
if ($t3) { break 1; }
$t4 = ($l5 !== -5764607523034234880);
if ($t4) { break 2; }
} while (false);
F179::run(($l4 + 8) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 60, 0);
__storeI32($l4 + 56, 309776);
__storeI328($l4, 0);
__storeI64($l4 + 68, 0);
__storeI32($l4 + 76, 0);
F1445::run($l0, $l1, $l2, $l4, ($l4 + 56) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
