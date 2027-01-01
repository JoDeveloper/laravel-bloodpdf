<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F827 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F97::run(($l4 + 8) & 0xFFFFFFFF, 20);
F98::run(($l4 + 8) & 0xFFFFFFFF, 1093084, 4);
F656::run(($l4 + 8) & 0xFFFFFFFF, 0);
F260::run(($l4 + 8) & 0xFFFFFFFF, $l1);
F260::run(($l4 + 8) & 0xFFFFFFFF, $l2);
F260::run(($l4 + 8) & 0xFFFFFFFF, $l3);
$t0 = __loadI64($l4 + 24);
__storeI64($l0 + 16, $t0);
$t1 = __loadI64($l4 + 16);
__storeI64($l0 + 8, $t1);
$t2 = __loadI64($l4 + 8);
__storeI64($l0, $t2);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
