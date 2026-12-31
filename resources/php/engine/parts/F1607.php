<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1607 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
$t0 = __loadF64($l2 + 16);
$l7 = $t0;
$t1 = ($l7 <= (0.0));
if ($t1) { break 1; }
$t2 = __loadF64($l2 + 24);
$l8 = $t2;
$t3 = (((int)(($l8 <= (0.0)))) === 0);
if ($t3) { break 2; }
} while (false);
$t4 = __loadI64($l1 + 24);
__storeI64($l6 + 96, $t4);
$t5 = __loadI64($l1 + 16);
__storeI64($l6 + 88, $t5);
$t6 = __loadI64($l1 + 8);
__storeI64($l6 + 80, $t6);
$t7 = __loadI64($l1);
__storeI64($l6 + 72, $t7);
$t8 = __loadI32($l0);
$l1 = $t8;
do {
$t9 = __loadI64($l0 + 8);
$l9 = $t9;
$t10 = __loadI64($l0 + 16);
$l10 = $t10;
$t11 = __ltu64($l9, $l10);
if ($t11) { break 1; }
F68::run(($l6 + 8) & 0xFFFFFFFF, $l1, $l9, $l10, 584, 2594604257);
$t12 = __loadI32($l6 + 8);
$l1 = $t12;
$t13 = __loadI64($l6 + 16);
$l10 = $t13;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l10);
__storeI32($l0, $l1);
} while (false);
$l1 = ($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l1, 15);
__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l6 + 65) & 0xFFFFFFFF, 39);
__storeI64($l1 + 80, -4647714812233515008);
__storeI64($l1 + 72, -4647714812233515008);
__storeI64($l1 + 64, 0);
__storeI64($l1 + 56, 0);
__storeI64($l1 + 48, 0);
__storeI64($l1 + 40, 0);
__storeI64($l1 + 88, 0);
__storeI64($l1 + 96, 0);
__storeI32($l1 + 104, $l5);
__storeI64($l0 + 8, __add64($l9, 1));
break 2;
} while (false);
$l11 = (($l6 + 232) & 0xFFFFFFFF) | 4;
F138::run(($l6 + 40) & 0xFFFFFFFF, 0, 0, 0, 56, 18, 0, 2594604257);
__storeI64($l6 + 208, -4647714812233515008);
__storeI64($l6 + 200, -4647714812233515008);
__storeI64($l6 + 240, 0);
__storeI32($l6 + 236, 0);
__storeI64($l6 + 168, 0);
__storeI64($l6 + 176, 0);
__storeI64($l6 + 184, 0);
__storeI64($l6 + 192, 0);
__storeI64($l6 + 216, 0);
__storeI64($l6 + 224, 0);
$t14 = __loadI64($l6 + 56);
__storeI64($l6 + 248, $t14);
$t15 = __loadI64($l6 + 40);
__storeI6432($l6 + 232, $t15);
F1601::run(($l6 + 232) & 0xFFFFFFFF, $l4, ($l6 + 168) & 0xFFFFFFFF);
F970::run(($l6 + 104) & 0xFFFFFFFF, $l3, $l7, $l8);
F1601::run(($l6 + 232) & 0xFFFFFFFF, $l2, ($l6 + 104) & 0xFFFFFFFF);
$t16 = __loadI32($l0);
$l1 = $t16;
$t17 = __loadI64($l6 + 248);
$l10 = $t17;
$t18 = __loadI32($l6 + 232);
$l2 = $t18;
do {
$t19 = __loadI64($l0 + 8);
$l9 = $t19;
$t20 = __loadI64($l0 + 16);
$l12 = $t20;
$t21 = __ltu64($l9, $l12);
if ($t21) { break 1; }
F68::run(($l6 + 24) & 0xFFFFFFFF, $l1, $l9, $l12, 584, 2594604257);
$t22 = __loadI32($l6 + 24);
$l1 = $t22;
$t23 = __loadI64($l6 + 32);
$l12 = $t23;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l12);
__storeI32($l0, $l1);
} while (false);
$l1 = ($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI64($l1 + 560, 4607182418800017408);
__storeI64($l1 + 552, 4607182418800017408);
__storeI64($l1 + 544, 0);
__storeI64($l1 + 536, 4607182418800017408);
__storeI32($l1 + 488, $l2);
__storeI328($l1 + 408, 0);
__storeI328($l1 + 328, 0);
__storeI328($l1 + 168, 0);
__storeI328($l1 + 8, 0);
__storeI328($l1, 22);
$t24 = __loadI64($l11);
__storeI64($l1 + 492, $t24);
$t25 = __loadI32($l11 + 8);
__storeI32($l1 + 500, $t25);
__storeI64($l1 + 512, 0);
__storeI64($l1 + 504, $l10);
__storeI64($l1 + 520, 0);
__storeI64($l1 + 528, 0);
__storeI32($l1 + 569, $l5);
__storeI328($l1 + 568, 1);
__storeI32($l1 + 573, 0);
__storeI328($l1 + 577, 0);
__storeI64($l0 + 8, __add64($l9, 1));
__storeI32($l1 + 578, 1);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 256) & 0xFFFFFFFF;
}
}
