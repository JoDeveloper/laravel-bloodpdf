<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1999 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 12, 0);
__storeI32($l2 + 8, 1097345);
__storeI64($l2 + 20, 0);
__storeI32($l2 + 28, 0);
F2037::run(($l2 + 8) & 0xFFFFFFFF, __s32($l1));
$t0 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t0);
$t1 = __loadI64($l2 + 16);
__storeI64($l0 + 8, $t1);
$t2 = __loadI64($l2 + 8);
__storeI64($l0, $t2);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
