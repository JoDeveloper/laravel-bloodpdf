<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1378 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ($l1 & 65280) >> (8 & 31);
$t0 = __loadI32($l0);
$l4 = $t0;
do {
$t1 = __loadI64($l0 + 8);
$l5 = $t1;
$t2 = __loadI64($l0 + 16);
$l6 = $t2;
$t3 = __ltu64($l5, $l6);
if ($t3) { break 1; }
F68::run(($l2 + 16) & 0xFFFFFFFF, $l4, $l5, $l6, 1, 471937995);
$t4 = __loadI32($l2 + 16);
$l4 = $t4;
$t5 = __loadI64($l2 + 24);
$l6 = $t5;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l6);
__storeI32($l0, $l4);
} while (false);
__storeI328((($l4 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l3);
do {
$l7 = __add64($l5, 1);
$t6 = __ltu64($l7, $l6);
if ($t6) { break 1; }
F68::run($l2, $l4, $l7, $l6, 1, 471937995);
$t7 = __loadI32($l2);
$l4 = $t7;
$t8 = __loadI64($l2 + 8);
$l6 = $t8;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l6);
__storeI32($l0, $l4);
} while (false);
__storeI328((($l4 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
__storeI64($l0 + 8, __add64($l5, 2));
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
