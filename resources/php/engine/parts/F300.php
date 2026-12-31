<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F300 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = __loadI64($l0 + 16);
$l3 = $t0;
$t1 = __loadI64($l0 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l3 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t1;
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = __loadI32($l0);
$l0 = ($l4) ? $l0 : $t3;
$t4 = __loadI64($l1 + 8);
$l5 = $t4;
$t5 = __loadI64($l1 + 16);
$l6 = $t5;
do {
$t6 = __loadI32($l1);
$l4 = $t6;
$t7 = ($l4 === 0);
if ($t7) { break 1; }
$t8 = ($l6 < 1);
if ($t8) { break 1; }
$t9 = __ltu64($l6, $l5);
if ($t9) { break 1; }
$t10 = __ltu64((__sub64($l6, $l5)), $l3);
if ($t10) { break 1; }
do {
$l7 = ($l3 & 0xFFFFFFFF);
$t11 = ($l7 === 0);
if ($t11) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l0, $l7);
} while (false);
__storeI64($l1 + 8, __add64($l5, $l3));
break 2;
} while (false);
__storeI64($l2 + 40, $l6);
__storeI64($l2 + 32, $l5);
__storeI32($l2 + 24, $l4);
$t12 = __loadI32($l1 + 4);
__storeI32($l2 + 28, $t12);
F265::run($l2, (($l2 + 24) & 0xFFFFFFFF), $l0, $l3, 3891090141);
$t13 = __loadI32($l2);
$l0 = $t13;
$t14 = __loadI32($l2 + 4);
$l4 = $t14;
$t15 = __loadI64($l2 + 8);
$l3 = $t15;
$t16 = __loadI64($l2 + 16);
__storeI64($l1 + 16, $t16);
__storeI64($l1 + 8, $l3);
__storeI32($l1 + 4, $l4);
__storeI32($l1, $l0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
