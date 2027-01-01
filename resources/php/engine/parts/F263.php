<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F263 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F265::run(($l4 + 12) & 0xFFFFFFFF, $l1, $l2, $l3);
$l3 = 1;
do {
do {
$t0 = __loadI328U($l4 + 12);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$l3 = ($l0 + 8) & 0xFFFFFFFF;
$t2 = __loadI64($l4 + 24);
__storeI64($l3 + 8, $t2);
$t3 = __loadI64($l4 + 16);
__storeI64($l3, $t3);
$l3 = 0;
break 2;
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1058597);
} while (false);
__storeI328($l0, $l3);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
