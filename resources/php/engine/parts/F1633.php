<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1633 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI6432U($l0);
F2373::run(($l4 + 8) & 0xFFFFFFFF, $t0, $l1, $l2, 40, 8, $l3);
$t1 = __loadI64($l4 + 8);
$l2 = $t1;
$t2 = __loadI64($l4 + 16);
$l1 = $t2;
$t3 = __loadI64($l4 + 24);
__storeI64($l0 + 16, $t3);
__storeI64($l0 + 8, $l1);
__storeI32($l0 + 4, 0);
__storeI6432($l0, $l2);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
