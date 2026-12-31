<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F658 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l0 + 24);
$l3 = $t0;
do {
do {
do {
$t1 = __loadI64($l0 + 8);
$l4 = $t1;
$t2 = __ltu64($l4, 2);
if ($t2) { break 1; }
$t3 = !__ltu64((__add64($l4, -2)), $l3);
if ($t3) { break 2; }
} while (false);
F921::run(($l2 + 32) & 0xFFFFFFFF, $l0);
$t4 = __loadI32($l2 + 32);
$t5 = __loadI64($l2 + 40);
$t6 = __loadI64($l2 + 48);
F2167::run(($l2 + 8) & 0xFFFFFFFF, $t4, $t5, $t6, $l3, $l1);
$t7 = __loadI64($l2 + 24);
$l4 = $t7;
$t8 = __loadI64($l2 + 16);
$l5 = $t8;
$t9 = __loadI32($l2 + 8);
$l1 = $t9;
do {
$t10 = __loadI64($l0 + 16);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$t12 = __loadI6432U($l0);
F70::run($t12);
} while (false);
__storeI64($l0 + 16, $l4);
__storeI64($l0 + 8, $l5);
__storeI32($l0, $l1);
break 2;
} while (false);
$t13 = __loadI32($l0);
$l6 = $t13;
do {
$t14 = __loadI64($l0 + 16);
$t15 = ($t14 !== 0);
if ($t15) { break 1; }
$t16 = __loadI64($l0 + 8);
$l4 = $t16;
__storeI64($l2 + 56, 0);
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, $l4);
__storeI32($l2 + 56, $l6);
F1638::run(($l2 + 56) & 0xFFFFFFFF, $l4, $l4, 1664586969);
$t17 = __loadI32($l2 + 56);
$l6 = $t17;
__storeI32($l0, $l6);
$t18 = __loadI64($l2 + 64);
__storeI64($l0 + 8, $t18);
$t19 = __loadI64($l2 + 72);
__storeI64($l0 + 16, $t19);
} while (false);
__storeI3216((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
} while (false);
__storeI64($l0 + 24, __add64($l3, 2));
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
}
}
