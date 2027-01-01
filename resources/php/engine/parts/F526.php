<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F526 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = ($l0 + 24) & 0xFFFFFFFF;
do {
$t0 = __loadI328U($l1 + 273);
$l5 = $t0;
$t1 = (((($l5 + 4294967295) & 0xFFFFFFFF) & 255) > 2);
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 8);
$l6 = $t2;
$t3 = ($l6 === 0);
if ($t3) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, 106);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, 1092958);
F187::run(($l3 + 8) & 0xFFFFFFFF, $l6);
F188::run(($l3 + 8) & 0xFFFFFFFF, 1089547, 15, 3635275457);
$t4 = F74::run($l2, 24, 3635275457);
$l2 = $t4;
$t5 = __loadI64($l3 + 24);
__storeI64($l2 + 16, $t5);
$t6 = __loadI64($l3 + 16);
__storeI64($l2 + 8, $t6);
$t7 = __loadI64($l3 + 8);
__storeI64($l2, $t7);
} while (false);
$l2 = ($l0 + 48) & 0xFFFFFFFF;
$t8 = __loadI64($l1 + 40);
__storeI64($l4 + 16, $t8);
$t9 = __loadI64($l1 + 16);
__storeI64($l0 + 16, $t9);
$t10 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t10);
$t11 = __loadI64($l1);
__storeI64($l0, $t11);
__storeI64($l1, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1 + 16, 0);
$t12 = __loadI64($l1 + 24);
__storeI64($l4, $t12);
$t13 = __loadI64($l1 + 32);
__storeI64($l4 + 8, $t13);
do {
do {
$t14 = __loadI64($l0 + 40);
$l6 = $t14;
$t15 = ($l6 > 0);
if ($t15) { break 1; }
$t16 = ($l6 !== -5764607523034234880);
if ($t16) { break 2; }
} while (false);
F73::run($l4);
} while (false);
$t17 = __loadI64($l1 + 64);
__storeI64($l2 + 16, $t17);
$t18 = __loadI64($l1 + 56);
__storeI64($l2 + 8, $t18);
$t19 = __loadI64($l1 + 48);
__storeI64($l2, $t19);
do {
do {
$t20 = __loadI64($l0 + 64);
$l6 = $t20;
$t21 = ($l6 > 0);
if ($t21) { break 1; }
$t22 = ($l6 !== -5764607523034234880);
if ($t22) { break 2; }
} while (false);
F73::run($l2);
} while (false);
__storeI328($l0 + 72, $l5);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
