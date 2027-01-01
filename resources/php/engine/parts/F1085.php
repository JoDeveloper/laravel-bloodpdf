<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1085 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
$t0 = __loadI328U($l0 + 21);
$t1 = ($t0 === 1);
if ($t1) { break 1; }
F526::run($l3, $l1);
$t2 = __loadI328U($l3 + 12);
$l1 = $t2;
$t3 = ($l1 === 0);
if ($t3) { break 1; }
do {
do {
$t4 = __loadI328U($l0 + 20);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = __loadI64($l3 + 8);
__storeI64($l0 + 8, $t6);
$t7 = __loadI64($l3);
__storeI64($l0, $t7);
__storeI328($l0 + 20, 1);
break 2;
} while (false);
$t8 = __loadI328U($l0 + 12);
$l4 = $t8;
$t9 = ($l4 === 1);
if ($t9) { break 2; }
do {
$t10 = ($l1 !== 1);
if ($t10) { break 1; }
$t11 = __loadI64($l3 + 8);
__storeI64($l0 + 8, $t11);
$t12 = __loadI64($l3);
__storeI64($l0, $t12);
break 2;
} while (false);
do {
$t13 = __loadF64($l3);
$l5 = $t13;
$t14 = __loadF64($l0);
$l6 = $t14;
$t15 = (((int)(($l5 > ($l6 + (0.0001))))) === 0);
if ($t15) { break 1; }
$t16 = __loadI64($l3 + 8);
__storeI64($l0 + 8, $t16);
$t17 = __loadI64($l3);
__storeI64($l0, $t17);
break 2;
} while (false);
$t18 = (($l5 + (0.0001)) < $l6);
if ($t18) { break 2; }
$t19 = __loadI32((($l1 << (2 & 31)) & 0xFFFFFFFF) + 1244368);
$t20 = __loadI32((($l4 << (2 & 31)) & 0xFFFFFFFF) + 1244368);
$t21 = ($t19 <= $t20);
if ($t21) { break 2; }
$t22 = __loadI64($l3 + 8);
__storeI64($l0 + 8, $t22);
$t23 = __loadI64($l3);
__storeI64($l0, $t23);
} while (false);
__storeI32($l0 + 16, $l2);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
