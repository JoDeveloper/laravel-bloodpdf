<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1009 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F62::run(($l1 + 8) & 0xFFFFFFFF, $l0);
__storeI64($l1 + 48, 0);
__storeI64($l1 + 40, 104);
__storeI32($l1 + 36, 0);
__storeI32($l1 + 32, 1068711);
$t0 = __loadI64($l1 + 24);
$l2 = $t0;
__storeI64($l1 + 72, $l2);
$t1 = __loadI64($l1 + 16);
__storeI64($l1 + 64, $t1);
$t2 = __loadI64($l1 + 8);
__storeI64($l1 + 56, $t2);
$t3 = F63::run(($l1 + 32) & 0xFFFFFFFF, ($l1 + 56) & 0xFFFFFFFF);
$l0 = $t3;
do {
$t4 = ($l2 < 1);
if ($t4) { break 1; }
F64::run(($l1 + 56) & 0xFFFFFFFF);
} while (false);
$l3 = 10;
do {
$t5 = ($l0 > 11);
if ($t5) { break 1; }
$t6 = __loadI328U($l0 + 1220312);
$l3 = $t6;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l3;
}
}
