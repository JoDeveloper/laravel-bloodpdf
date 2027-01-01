<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2247 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 5616) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI328U($l0);
$l3 = $t0;
__storeI328($l0, 0);
do {
$t1 = ($l3 === 0);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, ($l2 + 2816) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, 2800);
__storeI64($l2 + 5336, 0);
__storeI64($l2 + 5328, 0);
__storeI64($l2 + 5320, 0);
F338::run($l1, ($l0 + 2512) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l2 + 16) & 0xFFFFFFFF, ($l2 + 2816) & 0xFFFFFFFF, 2800);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, ($l0 + 1) & 0xFFFFFFFF, ($l2 + 9) & 0xFFFFFFFF, 2807);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 5616) & 0xFFFFFFFF;
}
}
