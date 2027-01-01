<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1710 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI328($l3, 9);
__storeI328($l3 + 8, $l1 & 1);
$t0 = __loadI64($l2);
__storeI64($l3 + 16, $t0);
$t1 = __loadI64($l2 + 8);
__storeI64($l3 + 24, $t1);
$t2 = __loadI64($l2 + 16);
__storeI64($l3 + 32, $t2);
F60::run($l0, $l3);
$__bloodpdfEngineG0 = ($l3 + 624) & 0xFFFFFFFF;
}
}
