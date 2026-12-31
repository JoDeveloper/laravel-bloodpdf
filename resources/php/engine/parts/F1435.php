<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1435 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l6 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 160, 16384);
__storeI32($l6 + 168, 1024);
F1764::run(($l6 + 104) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, 0, ($l6 + 160) & 0xFFFFFFFF);
$l2 = ($l6 + 104) & 0xFFFFFFFF;
do {
$t0 = __loadI328U($l6 + 152);
$t1 = ($t0 === 1);
if ($t1) { break 1; }
$t2 = __loadI32($l6 + 104);
$t3 = __loadI64($l6 + 112);
$t4 = __loadI64($l6 + 120);
F1436::run($t2, $t3, $t4);
__storeI64($l6 + 40, 0);
__storeI64($l6 + 32, 5);
__storeI32($l6 + 28, 0);
__storeI32($l6 + 24, 263448);
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 9);
__storeI32($l6 + 4, 0);
__storeI32($l6, 272687);
F1765::run(($l6 + 48) & 0xFFFFFFFF, $l3, $l4, ($l6 + 24) & 0xFFFFFFFF, $l6, $l5, 0);
__storeI328($l6 + 96, 0);
$l2 = ($l6 + 48) & 0xFFFFFFFF;
} while (false);
__copy($__bloodpdfEngineM, $l0, $l2, 56);
$__bloodpdfEngineG0 = ($l6 + 176) & 0xFFFFFFFF;
}
}
