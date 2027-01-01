<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F472 {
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
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 8);
$l5 = $t1;
$t2 = __loadI64($l0 + 16);
$l6 = $t2;
do {
$t3 = __loadI32($l0);
$l7 = $t3;
$t4 = ($l7 === 0);
if ($t4) { break 1; }
$t5 = ($l6 < 1);
if ($t5) { break 1; }
$t6 = __ltu64($l6, $l5);
if ($t6) { break 1; }
$t7 = __ltu64((__sub64($l6, $l5)), $l2);
if ($t7) { break 1; }
do {
$l8 = ($l2 & 0xFFFFFFFF);
$t8 = ($l8 === 0);
if ($t8) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, $l8);
} while (false);
__storeI64($l0 + 8, __add64($l5, $l2));
break 2;
} while (false);
__storeI64($l4 + 40, $l6);
__storeI64($l4 + 32, $l5);
__storeI32($l4 + 24, $l7);
$t9 = __loadI32($l0 + 4);
__storeI32($l4 + 28, $t9);
F93::run($l4, (($l4 + 24) & 0xFFFFFFFF), $l1, $l2, $l3);
$t10 = __loadI32($l4);
$l1 = $t10;
$t11 = __loadI32($l4 + 4);
$l7 = $t11;
$t12 = __loadI64($l4 + 8);
$l2 = $t12;
$t13 = __loadI64($l4 + 16);
__storeI64($l0 + 16, $t13);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, $l7);
__storeI32($l0, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
