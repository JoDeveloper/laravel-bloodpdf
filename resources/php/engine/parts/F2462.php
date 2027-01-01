<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2462 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F65::run(($l1 + 24) & 0xFFFFFFFF, $l0);
$t0 = __loadI64($l1 + 40);
$l2 = $t0;
__storeI64($l1 + 88, $l2);
$t1 = __loadI64($l1 + 32);
__storeI64($l1 + 80, $t1);
$t2 = __loadI64($l1 + 24);
__storeI64($l1 + 72, $t2);
F1706::run($l1, ($l1 + 72) & 0xFFFFFFFF);
__storeI32($l1 + 52, 0);
$t3 = __loadI64($l1 + 16);
$l3 = $t3;
__storeI64($l1 + 64, $l3);
$t4 = __loadI64($l1 + 8);
__storeI64($l1 + 56, $t4);
$t5 = __loadI32($l1);
__storeI32($l1 + 48, $t5);
do {
$t6 = ($l2 < 1);
if ($t6) { break 1; }
F64::run(($l1 + 72) & 0xFFFFFFFF);
} while (false);
$t7 = F386::run(1240408, ($l1 + 48) & 0xFFFFFFFF);
$l0 = $t7;
do {
$t8 = ($l3 < 1);
if ($t8) { break 1; }
F64::run(($l1 + 48) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 96) & 0xFFFFFFFF;
return $l0;
}
}
