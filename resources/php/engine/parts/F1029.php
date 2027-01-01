<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1029 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F62::run($l1, $l0);
$t0 = __loadI64($l1 + 16);
$l2 = $t0;
__storeI64($l1 + 40, $l2);
$t1 = __loadI64($l1 + 8);
__storeI64($l1 + 32, $t1);
$t2 = __loadI64($l1);
__storeI64($l1 + 24, $t2);
$t3 = F63::run(1224880, ($l1 + 24) & 0xFFFFFFFF);
$l0 = $t3;
do {
$t4 = ($l2 < 1);
if ($t4) { break 1; }
F64::run(($l1 + 24) & 0xFFFFFFFF);
} while (false);
$l3 = 8;
do {
$t5 = ($l0 > 11);
if ($t5) { break 1; }
$t6 = __loadI328U($l0 + 1225186);
$l3 = $t6;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
return $l3;
}
}
