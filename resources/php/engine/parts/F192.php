<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F192 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F2315::run(($l2 + 96) & 0xFFFFFFFF, $l1, 1247808, 1233352);
$t0 = __loadI64($l2 + 112);
$l3 = $t0;
__storeI64($l2 + 136, $l3);
$t1 = __loadI64($l2 + 104);
__storeI64($l2 + 128, $t1);
$t2 = __loadI64($l2 + 96);
__storeI64($l2 + 120, $t2);
F2315::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, 1247544, 1234528);
$t3 = __loadI64($l2 + 88);
$l4 = $t3;
$t4 = __loadI64($l2 + 80);
$l5 = $t4;
$t5 = __loadI32($l2 + 76);
$l1 = $t5;
$t6 = __loadI32($l2 + 72);
$l6 = $t6;
do {
$t7 = ($l3 < 1);
if ($t7) { break 1; }
F64::run(($l2 + 120) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 136, $l4);
__storeI64($l2 + 128, $l5);
__storeI32($l2 + 124, $l1);
__storeI32($l2 + 120, $l6);
F2315::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, 1234096, 1234408);
$t8 = __loadI64($l2 + 64);
$l3 = $t8;
$t9 = __loadI64($l2 + 56);
$l4 = $t9;
$t10 = __loadI32($l2 + 52);
$l1 = $t10;
$t11 = __loadI32($l2 + 48);
$l6 = $t11;
do {
$t12 = __loadI64($l2 + 136);
$t13 = ($t12 < 1);
if ($t13) { break 1; }
F64::run(($l2 + 120) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 136, $l3);
__storeI64($l2 + 128, $l4);
__storeI32($l2 + 124, $l1);
__storeI32($l2 + 120, $l6);
F2315::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, 1235224, 1234192);
$t14 = __loadI64($l2 + 40);
$l3 = $t14;
$t15 = __loadI64($l2 + 32);
$l4 = $t15;
$t16 = __loadI32($l2 + 28);
$l1 = $t16;
$t17 = __loadI32($l2 + 24);
$l6 = $t17;
do {
$t18 = __loadI64($l2 + 136);
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F64::run(($l2 + 120) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 136, $l3);
__storeI64($l2 + 128, $l4);
__storeI32($l2 + 124, $l1);
__storeI32($l2 + 120, $l6);
F2315::run($l2, ($l2 + 120) & 0xFFFFFFFF, 1235656, 1234240);
$t20 = __loadI64($l2 + 16);
$l3 = $t20;
$t21 = __loadI64($l2 + 8);
$l4 = $t21;
$t22 = __loadI32($l2 + 4);
$l1 = $t22;
$t23 = __loadI32($l2);
$l6 = $t23;
do {
$t24 = __loadI64($l2 + 136);
$t25 = ($t24 < 1);
if ($t25) { break 1; }
F64::run(($l2 + 120) & 0xFFFFFFFF);
} while (false);
__storeI32($l0, $l6);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l3);
$__bloodpdfEngineG0 = ($l2 + 144) & 0xFFFFFFFF;
}
}
