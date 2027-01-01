<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2352 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI64($l0 + 8);
$l5 = $t0;
do {
do {
$t1 = __loadI64($l0 + 16);
$l6 = $t1;
$t2 = ($l6 < 1);
if ($t2) { break 1; }
$l7 = __add64($l5, $l2);
$t3 = __ltu64($l6, $l7);
if ($t3) { break 1; }
do {
$l8 = ($l2 & 0xFFFFFFFF);
$t4 = ($l8 === 0);
if ($t4) { break 1; }
$t5 = __loadI32($l0);
__copy($__bloodpdfEngineM, ($t5 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, $l8);
} while (false);
__storeI64($l0 + 8, $l7);
break 2;
} while (false);
__storeI64($l4 + 40, $l6);
__storeI64($l4 + 32, $l5);
$t6 = __loadI64($l0);
__storeI64($l4 + 24, $t6);
F234::run($l4, (($l4 + 24) & 0xFFFFFFFF), $l1, $l2, $l3);
$t7 = __loadI32($l4);
$l1 = $t7;
$t8 = __loadI32($l4 + 4);
$l8 = $t8;
$t9 = __loadI64($l4 + 8);
$l2 = $t9;
$t10 = __loadI64($l4 + 16);
__storeI64($l0 + 16, $t10);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, $l8);
__storeI32($l0, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
