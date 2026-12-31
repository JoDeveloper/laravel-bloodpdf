<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F410 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
__fill($__bloodpdfEngineM, $l0, 0, 168);
F68::run($l1, 0, 0, 0, 16, 4134087303);
$t0 = __loadI64($l1 + 8);
$l2 = $t0;
$t1 = __loadI32($l1);
$l3 = $t1;
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
__storeI64($l0 + 184, $l2);
__storeI64($l0 + 176, 1);
__storeI32($l0 + 172, 0);
__storeI32($l0 + 168, $l3);
__fill($__bloodpdfEngineM, ($l0 + 192) & 0xFFFFFFFF, 0, 51);
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
}
}
