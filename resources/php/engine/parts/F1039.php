<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1039 {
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
__fill($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, 0, 40);
F1058::run(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 32);
$l3 = $t0;
$t1 = __loadI64($l2 + 24);
$l4 = $t1;
$t2 = __loadI64($l2 + 16);
$l5 = $t2;
do {
do {
$t3 = __loadI328U($l2 + 40);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = __loadI32($l2 + 44);
$l1 = $t5;
__storeI32($l0 + 80, 0);
do {
$t6 = __loadI64($l0 + 40);
$t7 = ($t6 < 1);
if ($t7) { break 1; }
F64::run(($l0 + 24) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 28, 0);
__storeI32($l0 + 24, 1097374);
__storeI64($l0 + 36, 0);
__storeI32($l0 + 44, 0);
__storeI32($l0 + 76, (($l1 > 1)) ? $l1 : 1);
do {
$t8 = __loadI64($l0 + 64);
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run(($l0 + 48) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 64, $l3);
__storeI64($l0 + 56, $l4);
__storeI64($l0 + 48, $l5);
break 2;
} while (false);
$t10 = __loadI32($l2 + 8);
$l1 = $t10;
__storeI32($l0 + 80, $l1);
$l6 = __shru64($l3, 56);
do {
$t11 = __loadI64($l0 + 40);
$t12 = ($t11 < 1);
if ($t12) { break 1; }
F64::run(($l0 + 24) & 0xFFFFFFFF);
} while (false);
$l7 = (int)(($l3 < -6917529027641081856));
$l6 = $l6 & 31;
__storeI64($l0 + 40, $l3);
__storeI64($l0 + 32, $l4);
__storeI64($l0 + 24, $l5);
do {
$t13 = __loadI64($l0 + 64);
$t14 = ($t13 < 1);
if ($t14) { break 1; }
F64::run(($l0 + 48) & 0xFFFFFFFF);
} while (false);
$l3 = ($l7) ? $l6 : $l4;
__storeI64($l0 + 52, 0);
__storeI32($l0 + 48, 1097374);
__storeI64($l0 + 60, 0);
__storeI32($l0 + 68, 0);
do {
do {
do {
$t15 = $l1;
if ($t15) { break 1; }
$t16 = ($l3 === 0);
if ($t16) { break 2; }
} while (false);
$t17 = __loadI32($l0 + 72);
$l7 = $t17;
$t18 = (__s32($l7) < __s32(1));
if ($t18) { break 2; }
$t19 = (__s32($l1) <= __s32($l7));
if ($t19) { break 2; }
$t20 = __loadI64($l0 + 16);
$l4 = $t20;
$t21 = __loadI64($l0 + 8);
$t22 = (($l3 | ((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t21)) !== 0);
if ($t22) { break 2; }
__storeI32($l0 + 76, ($l1 - $l7) & 0xFFFFFFFF);
break 3;
} while (false);
__storeI32($l0 + 76, 1);
break 2;
} while (false);
__storeI32($l0 + 76, 1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
