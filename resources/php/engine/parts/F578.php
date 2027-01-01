<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F578 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI328U($l1);
$l4 = $t0;
__storeI328($l1, 0);
do {
$t1 = ($l4 === 0);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
F616::run($l0, ($l3 + 8) & 0xFFFFFFFF, $l2);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
}
}
