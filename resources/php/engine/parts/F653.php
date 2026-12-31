<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F653 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F520::run(($l4 + 32) & 0xFFFFFFFF, 20);
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, 4);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, 305851);
F89::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
F122::run(($l4 + 32) & 0xFFFFFFFF, 0);
F657::run(($l4 + 32) & 0xFFFFFFFF, $l1);
F657::run(($l4 + 32) & 0xFFFFFFFF, $l2);
F657::run(($l4 + 32) & 0xFFFFFFFF, $l3);
$t0 = __loadI32($l4 + 32);
$l1 = $t0;
__storeI32($l0, $l1);
$t1 = __loadI64($l4 + 48);
__storeI64($l0 + 16, $t1);
$t2 = __loadI64($l4 + 56);
$l5 = $t2;
$t3 = __loadI64($l4 + 40);
$l6 = $t3;
__storeI64($l0 + 8, ($l1) ? ((__ltu64($l5, $l6)) ? $l5 : $l6) : $l6);
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
}
}
