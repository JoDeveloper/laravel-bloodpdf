<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F765 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI32($l0);
$l3 = $t0;
do {
$t1 = __loadI64($l0 + 8);
$l4 = $t1;
$t2 = __loadI64($l0 + 16);
$l5 = $t2;
$t3 = __ltu64($l4, $l5);
if ($t3) { break 1; }
F180::run($l2, $l3, $l4, $l5, 32, 1726337547);
$t4 = __loadI32($l2);
$l3 = $t4;
$t5 = __loadI64($l2 + 8);
$l5 = $t5;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l5);
__storeI32($l0, $l3);
} while (false);
__storeI64($l0 + 8, __add64($l4, 1));
$l0 = ($l3 + (((($l4 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t6 = __loadI64($l1 + 24);
__storeI64($l0 + 24, $t6);
$t7 = __loadI64($l1 + 16);
__storeI64($l0 + 16, $t7);
$t8 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t8);
$t9 = __loadI64($l1);
__storeI64($l0, $t9);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
