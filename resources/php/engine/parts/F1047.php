<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1047 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F879::run(($l3 + 8) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l3 + 24);
$l4 = $t0;
$t1 = __loadI32($l3 + 8);
$l1 = $t1;
do {
do {
do {
do {
$t2 = __loadI64($l3 + 16);
$l5 = $t2;
$t3 = (((int)(($l5 === 0))) === 0);
if ($t3) { break 1; }
F347::run($l1, 0, $l4);
break 2;
} while (false);
F834::run(($l3 + 80) & 0xFFFFFFFF, $l1, $l2);
$t4 = __loadI328U($l3 + 80);
$t5 = ($t4 === 1);
if ($t5) { break 2; }
F347::run($l1, $l5, $l4);
} while (false);
$l1 = 0;
break 2;
} while (false);
$l6 = ($l0 + 8) & 0xFFFFFFFF;
$t6 = __loadI64($l3 + 104);
__storeI64($l3 + 72, $t6);
$t7 = __loadI64($l3 + 96);
__storeI64($l3 + 64, $t7);
$t8 = __loadI64($l3 + 88);
__storeI64($l3 + 56, $t8);
do {
do {
$t9 = ($l5 === 1);
if ($t9) { break 1; }
F834::run(($l3 + 80) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l2);
F347::run($l1, $l5, $l4);
do {
$t10 = __loadI328U($l3 + 80);
$t11 = $t10;
if ($t11) { break 1; }
$t12 = __loadI64($l3 + 72);
__storeI64($l3 + 48, $t12);
$t13 = __loadI64($l3 + 64);
__storeI64($l3 + 40, $t13);
$t14 = __loadI64($l3 + 56);
__storeI64($l3 + 32, $t14);
break 3;
} while (false);
$t15 = __loadI64($l3 + 104);
__storeI64($l3 + 48, $t15);
$t16 = __loadI64($l3 + 96);
__storeI64($l3 + 40, $t16);
$t17 = __loadI64($l3 + 88);
__storeI64($l3 + 32, $t17);
break 2;
} while (false);
F347::run($l1, 1, $l4);
$t18 = __loadI64($l3 + 72);
__storeI64($l3 + 48, $t18);
$t19 = __loadI64($l3 + 64);
__storeI64($l3 + 40, $t19);
$t20 = __loadI64($l3 + 56);
__storeI64($l3 + 32, $t20);
} while (false);
$t21 = __loadI64($l3 + 72);
__storeI64($l6 + 16, $t21);
$t22 = __loadI64($l3 + 64);
__storeI64($l6 + 8, $t22);
$t23 = __loadI64($l3 + 56);
__storeI64($l6, $t23);
$t24 = __loadI64($l3 + 32);
__storeI64($l0 + 32, $t24);
$t25 = __loadI64($l3 + 40);
__storeI64($l0 + 40, $t25);
$t26 = __loadI64($l3 + 48);
__storeI64($l0 + 48, $t26);
$l1 = 1;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
}
}
