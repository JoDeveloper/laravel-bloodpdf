<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2007 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F1861::run(($l4 + 8) & 0xFFFFFFFF, $l0, $l1, $l2);
do {
$t0 = __loadI328U($l4 + 8);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l4 + 32);
__storeI64($l4 + 56, $t2);
$t3 = __loadI64($l4 + 24);
__storeI64($l4 + 48, $t3);
$t4 = __loadI64($l4 + 16);
__storeI64($l4 + 40, $t4);
$t5 = F2008::run(($l4 + 40) & 0xFFFFFFFF, $l3);
$l3 = $t5;
$t6 = __loadI64($l4 + 56);
$t7 = ($t6 <= 0);
if ($t7) { break 1; }
F64::run(($l4 + 40) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
return $l3;
}
}
