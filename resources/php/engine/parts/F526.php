<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F526 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI32($l0 + 80);
$l4 = $t0;
do {
$t1 = __loadI64($l0 + 88);
$l5 = $t1;
$t2 = __loadI64($l0 + 96);
$l6 = $t2;
$t3 = __ltu64($l5, $l6);
if ($t3) { break 1; }
F180::run($l3, $l4, $l5, $l6, 32, 1457602763);
$t4 = __loadI32($l3);
$l4 = $t4;
$t5 = __loadI64($l3 + 8);
$l6 = $t5;
__storeI64($l0 + 80, 0);
__storeI64($l0 + 96, $l6);
__storeI32($l0 + 80, $l4);
} while (false);
__storeI64($l0 + 88, __add64($l5, 1));
$l0 = ($l4 + (((($l5 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t6 = __loadI64($l2 + 16);
__storeI64($l0 + 16, $t6);
$t7 = __loadI64($l2 + 8);
__storeI64($l0 + 8, $t7);
$t8 = __loadI64($l2);
__storeI64($l0, $t8);
__storeI32($l0 + 24, $l1);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
