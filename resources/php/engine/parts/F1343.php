<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1343 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI64($l0 + 16);
$l4 = $t0;
$t1 = __loadI64($l0 + 8);
$l5 = $t1;
do {
do {
do {
do {
do {
do {
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = ($l4 < 1);
if ($t3) { break 2; }
$l2 = __add64($l5, 3);
$t4 = __ltu64($l4, $l2);
if ($t4) { break 2; }
__storeI64($l0 + 8, $l2);
$t5 = __loadI32($l0);
$l0 = ($t5 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = __loadI3216U(0 + 273441);
__storeI3216($l0, $t6);
$t7 = __loadI328U(0 + 273443);
__storeI328($l0 + 2, $t7);
break 6;
} while (false);
$t8 = $l1 & 1;
if ($t8) { break 2; }
$t9 = ($l4 > 0);
if ($t9) { break 3; }
break 4;
} while (false);
__storeI64($l3 + 136, $l4);
__storeI64($l3 + 128, $l5);
$t10 = __loadI64($l0);
__storeI64($l3 + 120, $t10);
F301::run(($l3 + 48) & 0xFFFFFFFF, (($l3 + 120) & 0xFFFFFFFF), 273441, 3, 1031835801);
$t11 = __loadI32($l3 + 48);
$l1 = $t11;
$t12 = __loadI32($l3 + 52);
$l6 = $t12;
$t13 = __loadI64($l3 + 56);
$l4 = $t13;
$t14 = __loadI64($l3 + 64);
__storeI64($l0 + 16, $t14);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l1);
break 4;
} while (false);
do {
$t15 = ($l4 < 1);
if ($t15) { break 1; }
$l2 = __add64($l5, 4);
$t16 = __ltu64($l4, $l2);
if ($t16) { break 1; }
__storeI64($l0 + 8, $l2);
$t17 = __loadI32($l0);
__storeI32((($t17 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), 1718511917);
break 4;
} while (false);
__storeI64($l3 + 88, $l4);
__storeI64($l3 + 80, $l5);
$t18 = __loadI64($l0);
__storeI64($l3 + 72, $t18);
F301::run($l3, (($l3 + 72) & 0xFFFFFFFF), 269551, 4, 1031835801);
$t19 = __loadI32($l3);
$l1 = $t19;
$t20 = __loadI32($l3 + 4);
$l6 = $t20;
$t21 = __loadI64($l3 + 8);
$l4 = $t21;
$t22 = __loadI64($l3 + 16);
__storeI64($l0 + 16, $t22);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l1);
break 3;
} while (false);
$l2 = __add64($l5, 3);
$t23 = __ltu64($l4, $l2);
if ($t23) { break 1; }
__storeI64($l0 + 8, $l2);
$t24 = __loadI32($l0);
$l0 = ($t24 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t25 = __loadI3216U(0 + 269552);
__storeI3216($l0, $t25);
$t26 = __loadI328U(0 + 269554);
__storeI328($l0 + 2, $t26);
break 2;
} while (false);
__storeI64($l3 + 112, $l4);
__storeI64($l3 + 104, $l5);
$t27 = __loadI64($l0);
__storeI64($l3 + 96, $t27);
F301::run(($l3 + 24) & 0xFFFFFFFF, (($l3 + 96) & 0xFFFFFFFF), 269552, 3, 1031835801);
$t28 = __loadI32($l3 + 24);
$l1 = $t28;
$t29 = __loadI32($l3 + 28);
$l6 = $t29;
$t30 = __loadI64($l3 + 32);
$l4 = $t30;
$t31 = __loadI64($l3 + 40);
__storeI64($l0 + 16, $t31);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 144) & 0xFFFFFFFF;
}
}
