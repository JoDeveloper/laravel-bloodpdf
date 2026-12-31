<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1528 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
__storeI64($l1 + 88, 0);
__storeI64($l1 + 80, 7);
__storeI32($l1 + 76, 0);
__storeI32($l1 + 72, 262917);
$l2 = 1;
do {
$t0 = F210::run($l0, ($l1 + 72) & 0xFFFFFFFF);
$t1 = $t0 & 1;
if ($t1) { break 1; }
__storeI64($l1 + 64, 0);
__storeI64($l1 + 56, 8);
__storeI32($l1 + 52, 0);
__storeI32($l1 + 48, 264238);
$l2 = 1;
$t2 = F210::run($l0, ($l1 + 48) & 0xFFFFFFFF);
$t3 = $t2 & 1;
if ($t3) { break 1; }
__storeI64($l1 + 40, 0);
__storeI64($l1 + 32, 8);
__storeI32($l1 + 28, 0);
__storeI32($l1 + 24, 264247);
$l2 = 1;
$t4 = F210::run($l0, ($l1 + 24) & 0xFFFFFFFF);
$t5 = $t4 & 1;
if ($t5) { break 1; }
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 9);
__storeI32($l1 + 4, 0);
__storeI32($l1, 269316);
$t6 = F210::run($l0, $l1);
$l2 = $t6;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 96) & 0xFFFFFFFF;
return $l2;
}
}
