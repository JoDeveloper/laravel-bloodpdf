<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1809 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F64::run(($l4 + 88) & 0xFFFFFFFF, $l2);
$t0 = __loadI32($l4 + 88);
$l2 = $t0;
do {
do {
$t1 = __loadI64($l4 + 96);
$l5 = $t1;
$t2 = (((int)(($l5 === 0))) === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l4 + 104);
F69::run($l2, 0, $t3);
break 2;
} while (false);
F82::run(($l4 + 56) & 0xFFFFFFFF, $l2, $l3);
do {
do {
do {
do {
$t4 = __loadI328U($l4 + 56);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
$t6 = __loadI64($l4 + 80);
__storeI64($l0 + 16, $t6);
$t7 = __loadI64($l4 + 72);
__storeI64($l0 + 8, $t7);
$t8 = __loadI64($l4 + 64);
__storeI64($l0, $t8);
$l0 = ($l4 + 64) & 0xFFFFFFFF;
$t9 = ($l5 === 1);
if ($t9) { break 2; }
F82::run($l4, ($l2 + 24) & 0xFFFFFFFF, $l3);
$t10 = __loadI64($l4 + 104);
F69::run($l2, $l5, $t10);
$t11 = __loadI328U($l4);
$t12 = $t11;
if ($t12) { break 3; }
$t13 = __loadI64($l0 + 16);
__storeI64($l4 + 48, $t13);
$t14 = __loadI64($l0 + 8);
__storeI64($l4 + 40, $t14);
$t15 = __loadI64($l0);
__storeI64($l4 + 32, $t15);
break 4;
} while (false);
$t16 = __loadI64($l4 + 104);
F69::run($l2, $l5, $t16);
break 4;
} while (false);
$t17 = __loadI64($l4 + 104);
F69::run($l2, 1, $t17);
$t18 = __loadI64($l0 + 16);
__storeI64($l4 + 48, $t18);
$t19 = __loadI64($l0 + 8);
__storeI64($l4 + 40, $t19);
$t20 = __loadI64($l0);
__storeI64($l4 + 32, $t20);
break 2;
} while (false);
$t21 = __loadI64($l4 + 24);
__storeI64($l4 + 48, $t21);
$t22 = __loadI64($l4 + 16);
__storeI64($l4 + 40, $t22);
$t23 = __loadI64($l4 + 8);
__storeI64($l4 + 32, $t23);
} while (false);
$t24 = __loadI64($l4 + 48);
__storeI64($l1 + 16, $t24);
$t25 = __loadI64($l4 + 40);
__storeI64($l1 + 8, $t25);
$t26 = __loadI64($l4 + 32);
__storeI64($l1, $t26);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
}
}
