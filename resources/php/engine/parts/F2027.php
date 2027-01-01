<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2027 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI6432U($l0);
F2335::run(($l3 + 8) & 0xFFFFFFFF, $t0, $l1, $l2, 56, 8, 1889472459);
$t1 = __loadI64($l3 + 8);
$l2 = $t1;
$t2 = __loadI64($l3 + 16);
$l1 = $t2;
$t3 = __loadI64($l3 + 24);
__storeI64($l0 + 16, $t3);
__storeI64($l0 + 8, $l1);
__storeI32($l0 + 4, 0);
__storeI6432($l0, $l2);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
