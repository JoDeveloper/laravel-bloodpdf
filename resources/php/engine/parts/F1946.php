<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1946 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l10 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$t0 = __loadI32($l0);
$l11 = $t0;
do {
$t1 = __loadI64($l0 + 8);
$l12 = $t1;
$t2 = __loadI64($l0 + 16);
$l13 = $t2;
$t3 = __ltu64($l12, $l13);
if ($t3) { break 1; }
F68::run($l10, $l11, $l12, $l13, 80, 922349941);
$t4 = __loadI32($l10);
$l11 = $t4;
$t5 = __loadI64($l10 + 8);
$l13 = $t5;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l13);
__storeI32($l0, $l11);
} while (false);
__storeI64($l0 + 8, __add64($l12, 1));
$l0 = ($l11 + (__mul32((($l12 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF;
__storeI328($l0 + 72, 1);
__storeI64($l0 + 40, 0);
__storeI64($l0 + 32, $l7);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l5);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, $l3);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l1);
__storeI64($l0 + 48, 0);
__storeI64($l0 + 56, 0);
__storeI32($l0 + 64, 0);
__storeI32($l0 + 68, $l9);
$__bloodpdfEngineG0 = ($l10 + 16) & 0xFFFFFFFF;
}
}
