<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F207 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
__storeI64($l1 + 12, 0);
__storeI32($l1 + 8, 1097374);
__storeI64($l1 + 20, 0);
__storeI32($l1 + 28, 0);
F2035::run(($l1 + 8) & 0xFFFFFFFF, 90);
__storeI328($l0, 2);
$t0 = __loadI64($l1 + 24);
__storeI64($l0 + 24, $t0);
$t1 = __loadI64($l1 + 16);
__storeI64($l0 + 16, $t1);
$t2 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t2);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
