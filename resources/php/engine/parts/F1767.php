<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1767 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__fill($__bloodpdfEngineM, ($l3 + 24) & 0xFFFFFFFF, 0, 48);
__storeI328($l3 + 72, 1);
$t0 = __loadF64($l1 + 32);
$l4 = $t0;
$t1 = __loadF64($l1 + 40);
$l5 = ($l2 * (0.38)) + ($l4 + $t1);
$t2 = F54::run($l2 * (1.18), ($l2 * (0.54)) + ($l5 * (0.22)));
$l6 = $t2;
F1768::run(($l3 + 24) & 0xFFFFFFFF, $l1, ($l2 * (0.08)) + $l6, 0.0);
$l7 = $l2 * (0.04);
$l4 = ($l2 * (-0.24)) - $l4;
__storeF64($l3 + 64, $l7 + ($l4 + $l5));
__storeF64($l3 + 56, $l7 - $l4);
$t3 = __loadF64($l3 + 48);
$l7 = ($l2 * (0.11)) + $t3;
__storeF64($l3 + 48, $l7);
$t4 = __loadI32($l3 + 24);
$l1 = $t4;
do {
$t5 = __loadI64($l3 + 32);
$l8 = $t5;
$t6 = __loadI64($l3 + 40);
$l9 = $t6;
$t7 = __ltu64($l8, $l9);
if ($t7) { break 1; }
F68::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l8, $l9, 72, 3826916285);
__storeI64($l3 + 24, 0);
$t8 = __loadI32($l3 + 8);
$l1 = $t8;
__storeI32($l3 + 24, $l1);
$t9 = __loadI64($l3 + 16);
__storeI64($l3 + 40, $t9);
} while (false);
$l1 = ($l1 + (__mul32((($l8 & 0xFFFFFFFF)), 72))) & 0xFFFFFFFF;
__storeI64($l1 + 4, 0);
__storeI32($l1, 309776);
__storeI64($l1 + 12, 0);
__storeI64($l1 + 20, 0);
__storeI32($l1 + 28, 0);
__storeI328($l1 + 64, 1);
__storeF64($l1 + 56, $l5);
__storeF64($l1 + 48, $l6);
__storeF64($l1 + 40, $l2);
__storeF64($l1 + 32, $l4);
__storeI64($l3 + 32, __add64($l8, 1));
$l5 = $l6 * (0.92);
F1769::run(($l3 + 24) & 0xFFFFFFFF, $l5, ($l2 * (0.0325)) + $l4, $l7 - $l5, $l2 * (0.065));
__copy($__bloodpdfEngineM, $l0, ($l3 + 24) & 0xFFFFFFFF, 56);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
