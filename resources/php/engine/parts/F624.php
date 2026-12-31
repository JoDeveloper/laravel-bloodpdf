<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F624 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$t0 = __loadI32($l0);
$l2 = $t0;
do {
$t1 = __loadI64($l0 + 8);
$l3 = $t1;
$t2 = __loadI64($l0 + 16);
$l4 = $t2;
$t3 = __ltu64($l3, $l4);
if ($t3) { break 1; }
F68::run($l1, $l2, $l3, $l4, 8, 459745563);
$t4 = __loadI32($l1);
$l2 = $t4;
$t5 = __loadI64($l1 + 8);
$l4 = $t5;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l4);
__storeI32($l0, $l2);
} while (false);
__storeI64($l0 + 8, __add64($l3, 1));
__storeI64((($l2 + (((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
}
}
