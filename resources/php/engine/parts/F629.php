<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F629 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI64($l1 + 16);
$l4 = $t0;
__storeI64($l3 + 104, $l4);
$t1 = __loadI64($l1 + 8);
__storeI64($l3 + 96, $t1);
$t2 = __loadI64($l1);
__storeI64($l3 + 88, $t2);
do {
do {
$t3 = ($l4 > 0);
if ($t3) { break 1; }
$t4 = ($l4 !== -5764607523034234880);
if ($t4) { break 2; }
} while (false);
F179::run(($l3 + 88) & 0xFFFFFFFF);
} while (false);
$t5 = __loadI32($l0);
$l1 = $t5;
do {
$t6 = __loadI64($l0 + 8);
$l4 = $t6;
$t7 = __loadI64($l0 + 16);
$l5 = $t7;
$t8 = __ltu64($l4, $l5);
if ($t8) { break 1; }
F68::run(($l3 + 16) & 0xFFFFFFFF, $l1, $l4, $l5, 24, 124518313);
$t9 = __loadI32($l3 + 16);
$l1 = $t9;
$t10 = __loadI64($l3 + 24);
$l5 = $t10;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l5);
__storeI32($l0, $l1);
} while (false);
__storeI64($l0 + 8, __add64($l4, 1));
$l1 = ($l1 + (__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t11 = __loadI64($l3 + 104);
__storeI64($l1 + 16, $t11);
$t12 = __loadI64($l3 + 96);
__storeI64($l1 + 8, $t12);
$t13 = __loadI64($l3 + 88);
__storeI64($l1, $t13);
__copy($__bloodpdfEngineM, ($l3 + 32) & 0xFFFFFFFF, $l2, 56);
do {
$t14 = __loadI328U($l3 + 32);
$t15 = ($t14 < 2);
if ($t15) { break 1; }
F304::run(($l3 + 32) & 0xFFFFFFFF);
} while (false);
$t16 = __loadI32($l0 + 24);
$l1 = $t16;
do {
$t17 = __loadI64($l0 + 32);
$l4 = $t17;
$t18 = __loadI64($l0 + 40);
$l5 = $t18;
$t19 = __ltu64($l4, $l5);
if ($t19) { break 1; }
F68::run($l3, $l1, $l4, $l5, 56, 124518313);
$t20 = __loadI32($l3);
$l1 = $t20;
$t21 = __loadI64($l3 + 8);
$l5 = $t21;
__storeI64($l0 + 24, 0);
__storeI64($l0 + 40, $l5);
__storeI32($l0 + 24, $l1);
} while (false);
__copy($__bloodpdfEngineM, ($l1 + (__mul32((($l4 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF, 56);
__storeI64($l0 + 32, __add64($l4, 1));
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
}
}
