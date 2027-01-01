<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1051 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadF64($l2);
$t1 = __loadF64($l2 + 8);
$t2 = __loadF64($l2 + 16);
$t3 = __loadF64($l2 + 24);
F2043::run($l3, $l1, $t0, $t1, $t2, $t3);
$t4 = __loadI64($l3);
$l4 = $t4;
$t5 = __loadI64($l3 + 8);
__storeI64($l0 + 8, $t5);
__storeI64($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
