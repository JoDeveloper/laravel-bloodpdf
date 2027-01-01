<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2470 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F1047::run(($l4 + 8) & 0xFFFFFFFF, $l2, $l3);
do {
$t0 = __loadI328U($l4 + 8);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI64($l4 + 32);
__storeI64($l0 + 16, $t2);
$t3 = __loadI64($l4 + 24);
__storeI64($l0 + 8, $t3);
$t4 = __loadI64($l4 + 16);
__storeI64($l0, $t4);
$t5 = __loadI64($l4 + 40);
__storeI64($l1, $t5);
$t6 = __loadI64($l4 + 48);
__storeI64($l1 + 8, $t6);
$t7 = __loadI64($l4 + 56);
__storeI64($l1 + 16, $t7);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
}
}
