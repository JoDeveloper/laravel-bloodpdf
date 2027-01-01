<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2177 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1310::run(($l2 + 8) & 0xFFFFFFFF, $l1, 0, 8.0);
$t0 = __loadI32($l2 + 12);
$l1 = $t0;
$t1 = __loadI64($l2 + 16);
$l3 = $t1;
$t2 = __loadI64($l2 + 24);
$l4 = $t2;
$t3 = __loadI32($l2 + 8);
__storeI32($l0, $t3);
__storeI64($l0 + 16, $l4);
__storeI64($l0 + 8, $l3);
__storeI32($l0 + 4, $l1);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
