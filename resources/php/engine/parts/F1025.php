<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1025 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__fill($__bloodpdfEngineM, $l3, 0, 48);
F1054::run($l3, $l1, $l2);
$t0 = __loadI32($l3 + 24);
$t1 = __loadI64($l3 + 32);
$t2 = __loadI64($l3 + 40);
F1024::run($t0, $t1, $t2);
$t3 = __loadI64($l3 + 16);
__storeI64($l0 + 16, $t3);
$t4 = __loadI64($l3 + 8);
__storeI64($l0 + 8, $t4);
$t5 = __loadI64($l3);
__storeI64($l0, $t5);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
