<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F719 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
__storeI64($l1 + 72, 0);
__storeI64($l1 + 64, 5);
__storeI32($l1 + 60, 0);
__storeI32($l1 + 56, 269579);
$l2 = 1;
do {
do {
$t0 = F210::run($l0, ($l1 + 56) & 0xFFFFFFFF);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
__storeI64($l1 + 48, 0);
__storeI64($l1 + 40, 4);
__storeI32($l1 + 36, 0);
__storeI32($l1 + 32, 265600);
$t2 = F210::run($l0, ($l1 + 32) & 0xFFFFFFFF);
$t3 = (($t2 & 1) === 0);
if ($t3) { break 2; }
} while (false);
__storeI64($l1 + 24, 0);
__storeI64($l1 + 16, 41);
__storeI32($l1 + 12, 0);
__storeI32($l1 + 8, 299825);
$t4 = F1916::run($l0, ($l1 + 8) & 0xFFFFFFFF);
$l2 = $t4;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
}
}
