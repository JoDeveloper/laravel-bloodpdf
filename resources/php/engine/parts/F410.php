<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F410 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l8 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__storeI328($l8, 1);
__copy($__bloodpdfEngineM, ($l8 + 8) & 0xFFFFFFFF, $l1, 104);
F612::run($l0, $l8, $l2, 0, $l3, $l4, $l5, $l6, $l7);
do {
$t0 = __loadI328U($l8);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
F573::run($l8);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 112) & 0xFFFFFFFF;
}
}
