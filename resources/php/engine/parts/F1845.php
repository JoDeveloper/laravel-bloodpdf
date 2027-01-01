<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1845 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__fill($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, 0, 48);
__storeI328($l3 + 56, 1);
$t0 = __loadF64($l1 + 32);
$l4 = $t0;
$t1 = __loadF64($l1 + 40);
$l5 = ($l2 * (0.38)) + ($l4 + $t1);
$t2 = F157::run($l2 * (1.18), ($l2 * (0.54)) + ($l5 * (0.22)));
$l6 = $t2;
F1844::run(($l3 + 8) & 0xFFFFFFFF, $l1, ($l2 * (0.08)) + $l6, 0.0);
$l7 = $l2 * (0.04);
$l4 = ($l2 * (-0.24)) - $l4;
__storeF64($l3 + 48, $l7 + ($l4 + $l5));
__storeF64($l3 + 40, $l7 - $l4);
$t3 = __loadF64($l3 + 32);
__storeF64($l3 + 32, ($l2 * (0.11)) + $t3);
$t4 = F74::run(($l3 + 8) & 0xFFFFFFFF, 72, 3826916285);
$l1 = $t4;
__storeI64($l1 + 4, 0);
__storeI32($l1, 1097345);
__storeI64($l1 + 12, 0);
__storeI64($l1 + 20, 0);
__storeI32($l1 + 28, 0);
__storeI328($l1 + 64, 1);
__storeF64($l1 + 56, $l5);
__storeF64($l1 + 48, $l6);
__storeF64($l1 + 40, $l2);
__storeF64($l1 + 32, $l4);
$l5 = $l6 * (0.92);
$t5 = __loadF64($l3 + 32);
F1846::run(($l3 + 8) & 0xFFFFFFFF, $l5, ($l2 * (0.0325)) + $l4, $t5 - $l5, $l2 * (0.065));
__copy($__bloodpdfEngineM, $l0, ($l3 + 8) & 0xFFFFFFFF, 56);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}
