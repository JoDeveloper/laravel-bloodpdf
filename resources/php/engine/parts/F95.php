<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F95 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = F511::run($l0);
$l3 = $t0;
$t1 = __loadI32($l0 + 80);
$l4 = $t1;
do {
$t2 = __loadI64($l0 + 88);
$l5 = $t2;
$t3 = __loadI64($l0 + 96);
$l6 = $t3;
$t4 = __ltu64($l5, $l6);
if ($t4) { break 1; }
F180::run($l2, $l4, $l5, $l6, 32, 3696236135);
$t5 = __loadI32($l2);
$l4 = $t5;
$t6 = __loadI64($l2 + 8);
$l6 = $t6;
__storeI64($l0 + 80, 0);
__storeI64($l0 + 96, $l6);
__storeI32($l0 + 80, $l4);
} while (false);
__storeI64($l0 + 88, __add64($l5, 1));
$l0 = ($l4 + (((($l5 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t7 = __loadI64($l1 + 16);
__storeI64($l0 + 16, $t7);
$t8 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t8);
$t9 = __loadI64($l1);
__storeI64($l0, $t9);
__storeI32($l0 + 24, $l3);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
}
}
