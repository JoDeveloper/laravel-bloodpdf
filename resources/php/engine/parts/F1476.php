<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1476 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI328($l4 + 31, 1);
F1477::run($l4, $l1, $l2, $l3, ($l4 + 31) & 0xFFFFFFFF);
$t0 = __loadI32($l4 + 4);
$l3 = $t0;
$t1 = __loadI64($l4 + 8);
$l5 = $t1;
$t2 = __loadI64($l4 + 16);
$l6 = $t2;
$t3 = __loadI32($l4);
__storeI32($l0, $t3);
__storeI64($l0 + 16, $l6);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, $l3);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
