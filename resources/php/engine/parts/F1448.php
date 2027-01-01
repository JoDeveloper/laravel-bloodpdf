<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1448 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1579::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l2, 1, 1);
$t0 = __loadI32($l3 + 12);
$l2 = $t0;
$t1 = __loadI64($l3 + 16);
$l4 = $t1;
$t2 = __loadI64($l3 + 24);
$l5 = $t2;
$t3 = __loadI32($l3 + 8);
__storeI32($l0, $t3);
__storeI64($l0 + 16, $l5);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, $l2);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
