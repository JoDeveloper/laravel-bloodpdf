<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1802 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 67);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, 291921);
do {
$t0 = F58::run(($l2 + 8) & 0xFFFFFFFF, $l0);
$l0 = $t0;
$t1 = ($l0 > 8);
if ($t1) { break 1; }
$t2 = __loadI328U($l0 + 387310);
$l1 = $t2;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
}
}
