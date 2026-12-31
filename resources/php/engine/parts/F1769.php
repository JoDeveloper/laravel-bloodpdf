<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1769 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadI32($l0);
$l6 = $t0;
do {
$t1 = __loadI64($l0 + 8);
$l7 = $t1;
$t2 = __loadI64($l0 + 16);
$l8 = $t2;
$t3 = __ltu64($l7, $l8);
if ($t3) { break 1; }
F68::run($l5, $l6, $l7, $l8, 72, 2305838011);
$t4 = __loadI32($l5);
$l6 = $t4;
$t5 = __loadI64($l5 + 8);
$l8 = $t5;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l8);
__storeI32($l0, $l6);
} while (false);
__storeI64($l0 + 8, __add64($l7, 1));
$l0 = ($l6 + (__mul32((($l7 & 0xFFFFFFFF)), 72))) & 0xFFFFFFFF;
__storeI64($l0 + 4, 0);
__storeI32($l0, 309776);
__storeI64($l0 + 12, 0);
__storeI32($l0 + 20, 0);
__storeI328($l0 + 64, 0);
__storeI64($l0 + 56, 0);
__storeF64($l0 + 48, $l3);
__storeF64($l0 + 40, $l4);
__storeF64($l0 + 32, $l2);
__storeF64($l0 + 24, $l1);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
}
}
