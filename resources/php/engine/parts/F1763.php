<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1763 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = __loadF64($l1 + 16);
$t1 = ($t0 <= (0.0));
if ($t1) { break 1; }
$t2 = __loadF64($l1 + 24);
$t3 = ($t2 <= (0.0));
if ($t3) { break 1; }
$t4 = __loadI328U($l5 + 3);
$t5 = (($t4 & 255) === 0);
if ($t5) { break 1; }
do {
do {
$t6 = __loadF64($l3 + 16);
$t7 = ($t6 <= (0.0));
if ($t7) { break 1; }
$t8 = __loadF64($l3 + 24);
$t9 = (((int)(($t8 <= (0.0)))) === 0);
if ($t9) { break 2; }
} while (false);
$t10 = __loadI32($l0);
$l3 = $t10;
do {
$t11 = __loadI64($l0 + 8);
$l7 = $t11;
$t12 = __loadI64($l0 + 16);
$l8 = $t12;
$t13 = __ltu64($l7, $l8);
if ($t13) { break 1; }
F68::run($l6, $l3, $l7, $l8, 584, 1863948707);
$t14 = __loadI32($l6);
$l3 = $t14;
$t15 = __loadI64($l6 + 8);
$l8 = $t15;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l8);
__storeI32($l0, $l3);
} while (false);
$l3 = ($l3 + (__mul32((($l7 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$t16 = __loadI64($l1 + 24);
__storeI64($l3 + 32, $t16);
$t17 = __loadI64($l1 + 16);
__storeI64($l3 + 24, $t17);
$t18 = __loadI64($l1 + 8);
__storeI64($l3 + 16, $t18);
$t19 = __loadI64($l1);
__storeI64($l3 + 8, $t19);
__copy($__bloodpdfEngineM, ($l3 + 40) & 0xFFFFFFFF, $l2, 64);
__storeI328($l3, 15);
__storeI64($l0 + 8, __add64($l7, 1));
$t20 = __loadI32($l5);
__storeI32($l3 + 104, $t20);
break 2;
} while (false);
$l9 = (($l6 + 56) & 0xFFFFFFFF) | 4;
F138::run(($l6 + 32) & 0xFFFFFFFF, 0, 0, 0, 56, 24, 0, 1863948707);
__storeI64($l6 + 64, 0);
__storeI32($l6 + 60, 0);
$t21 = __loadI64($l6 + 48);
__storeI64($l6 + 72, $t21);
$t22 = __loadI64($l6 + 32);
__storeI6432($l6 + 56, $t22);
F1601::run(($l6 + 56) & 0xFFFFFFFF, $l1, $l2);
F1601::run(($l6 + 56) & 0xFFFFFFFF, $l3, $l4);
$t23 = __loadI32($l0);
$l1 = $t23;
$t24 = __loadI32($l5);
$l3 = $t24;
$t25 = __loadI64($l6 + 72);
$l8 = $t25;
$t26 = __loadI32($l6 + 56);
$l5 = $t26;
do {
$t27 = __loadI64($l0 + 8);
$l7 = $t27;
$t28 = __loadI64($l0 + 16);
$l10 = $t28;
$t29 = __ltu64($l7, $l10);
if ($t29) { break 1; }
F68::run(($l6 + 16) & 0xFFFFFFFF, $l1, $l7, $l10, 584, 1863948707);
$t30 = __loadI32($l6 + 16);
$l1 = $t30;
$t31 = __loadI64($l6 + 24);
$l10 = $t31;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l10);
__storeI32($l0, $l1);
} while (false);
$l1 = ($l1 + (__mul32((($l7 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI64($l1 + 560, 4607182418800017408);
__storeI64($l1 + 552, 4607182418800017408);
__storeI64($l1 + 544, 0);
__storeI64($l1 + 536, 4607182418800017408);
__storeI32($l1 + 488, $l5);
__storeI328($l1 + 408, 0);
__storeI328($l1 + 328, 0);
__storeI328($l1 + 168, 0);
__storeI328($l1 + 8, 0);
__storeI328($l1, 22);
$t32 = __loadI64($l9);
__storeI64($l1 + 492, $t32);
$t33 = __loadI32($l9 + 8);
__storeI32($l1 + 500, $t33);
__storeI64($l1 + 512, 0);
__storeI64($l1 + 504, $l8);
__storeI64($l1 + 520, 0);
__storeI64($l1 + 528, 0);
__storeI32($l1 + 569, $l3);
__storeI328($l1 + 568, 1);
__storeI32($l1 + 573, 0);
__storeI328($l1 + 577, 0);
__storeI64($l0 + 8, __add64($l7, 1));
__storeI32($l1 + 578, 1);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 80) & 0xFFFFFFFF;
}
}
