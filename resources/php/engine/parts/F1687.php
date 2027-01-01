<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1687 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F673::run($l5, ($l1 + 1472) & 0xFFFFFFFF, $l3, 1232816);
do {
do {
do {
$t0 = __loadI328U($l5);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$l1 = ($l5 + 8) & 0xFFFFFFFF;
$t2 = __loadI64($l5 + 24);
$l6 = $t2;
$t3 = __loadI64($l5 + 16);
$t4 = (((int)((((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t3) === 0))) === 0);
if ($t4) { break 2; }
do {
$t5 = ($l6 < 1);
if ($t5) { break 1; }
F64::run($l1);
} while (false);
__storeI64($l0, 0);
__storeI32($l0 + 48, 0);
__storeI64($l0 + 8, 0);
__storeI328($l0 + 16, 0);
break 3;
} while (false);
__storeI32($l0 + 48, 0);
__storeI64($l0 + 8, 4622945017495814144);
__storeI64($l0, 4622945017495814144);
__storeI328($l0 + 16, 0);
break 2;
} while (false);
$t6 = __loadI32($l4 + 1952);
$t7 = __loadI64((($l4 + 1960) & 0xFFFFFFFF));
$t8 = __loadI3216U($l4 + 3012);
$t9 = __loadI328U($l4 + 3049);
$t10 = __loadF64($l4 + 2960);
$t11 = F1102::run($l2, $t6, $t7, $t8, $t9, $t10);
$l3 = $t11;
$t12 = F1103::run($l2, $l3, $l4);
$l7 = $t12;
$t13 = __loadF64($l4 + 2808);
$t14 = __loadF64($l4 + 2824);
$t15 = __loadI328U($l4 + 3102);
$t16 = __loadI328U($l4 + 3103);
$t17 = F1113::run($l2, $l3, $l1, $t13, $t14, $t15, $t16);
$l8 = $t17;
__storeI328($l0 + 16, 1);
__storeI32($l0 + 48, $l3);
__storeF64($l0 + 8, $l7);
__storeF64($l0, $l8);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
$t18 = __loadI64($l1 + 16);
__storeI64($l0 + 16, $t18);
$t19 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t19);
$t20 = __loadI64($l1);
__storeI64($l0, $t20);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
