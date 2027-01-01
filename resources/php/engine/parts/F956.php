<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F956 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l1 + 16);
__storeI64($l2 + 24, $t0);
$t1 = __loadI64($l1 + 8);
__storeI64($l2 + 16, $t1);
$t2 = __loadI64($l1);
__storeI64($l2 + 8, $t2);
F957::run(($l2 + 8) & 0xFFFFFFFF);
$t3 = __loadI32($l0 + 3272);
$t4 = __loadI64($l0 + 3280);
$t5 = __loadI64($l0 + 3288);
F324::run($t3, $t4, $t5);
$t6 = __loadI64($l2 + 24);
__storeI64($l0 + 3288, $t6);
$t7 = __loadI64($l2 + 16);
__storeI64($l0 + 3280, $t7);
$t8 = __loadI64($l2 + 8);
__storeI64($l0 + 3272, $t8);
$t9 = __loadI32($l1 + 68);
__storeI32($l0 + 3596, $t9);
$t10 = __loadI64($l1 + 72);
__storeI64($l0 + 3600, $t10);
$t11 = __loadI32($l1 + 64);
__storeI32($l0 + 3628, $t11);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
