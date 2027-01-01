<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F224 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F210::run($l2, $l1);
$t0 = __loadI64($l2 + 16);
$l3 = $t0;
__storeI64($l2 + 40, $l3);
$t1 = __loadI64($l2 + 8);
__storeI64($l2 + 32, $t1);
$t2 = __loadI64($l2);
__storeI64($l2 + 24, $t2);
F189::run($l0, ($l2 + 24) & 0xFFFFFFFF);
do {
$t3 = ($l3 < 1);
if ($t3) { break 1; }
F64::run(($l2 + 24) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
