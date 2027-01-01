<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1134 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
F1136::run(($l9 + 40) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, 1, 1);
$t0 = __loadI32($l9 + 128);
F111::run(($l9 + 8) & 0xFFFFFFFF, $t0, ($l1 + 2000) & 0xFFFFFFFF);
$t1 = __loadF64($l9 + 16);
$l8 = $t1;
$t2 = __loadF64($l9 + 32);
$l7 = $t2;
$t3 = __loadF64($l9 + 56);
$l10 = $t3;
$t4 = __loadF64($l9 + 24);
$l11 = $t4;
$t5 = __loadF64($l9 + 8);
$l12 = $t5;
$t6 = __loadF64($l9 + 64);
$l13 = $t6;
__copy($__bloodpdfEngineM, $l0, ($l9 + 40) & 0xFFFFFFFF, 104);
$t7 = __loadI64($l9 + 32);
__storeI64($l0 + 128, $t7);
$t8 = __loadI64($l9 + 24);
__storeI64($l0 + 120, $t8);
$t9 = __loadI64($l9 + 16);
__storeI64($l0 + 112, $t9);
$t10 = __loadI64($l9 + 8);
__storeI64($l0 + 104, $t10);
__storeF64($l0 + 144, $l11 + ($l13 + $l12));
__storeF64($l0 + 136, $l8 + ($l10 + $l7));
$__bloodpdfEngineG0 = ($l9 + 144) & 0xFFFFFFFF;
}
}
