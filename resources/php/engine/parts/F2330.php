<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2330 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = (($l1 & 1) === 0);
if ($t0) { break 1; }
__storeI64($l4 + 220, 0);
__storeI32($l4 + 216, 1097345);
__storeI64($l4 + 228, 0);
__storeI32($l4 + 236, 0);
F210::run(($l4 + 24) & 0xFFFFFFFF, $l3);
$t1 = __loadI64($l4 + 40);
$l5 = $t1;
__storeI64($l4 + 184, $l5);
$t2 = __loadI64($l4 + 32);
__storeI64($l4 + 176, $t2);
$t3 = __loadI64($l4 + 24);
__storeI64($l4 + 168, $t3);
F193::run(($l4 + 168) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
do {
$t4 = ($l5 < 1);
if ($t4) { break 1; }
F64::run(($l4 + 168) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 216) & 0xFFFFFFFF, 1093900, 1, 1122630775);
F210::run($l4, $l2);
$t5 = __loadI64($l4 + 16);
$l5 = $t5;
__storeI64($l4 + 160, $l5);
$t6 = __loadI64($l4 + 8);
__storeI64($l4 + 152, $t6);
$t7 = __loadI64($l4);
__storeI64($l4 + 144, $t7);
F193::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
do {
$t8 = ($l5 < 1);
if ($t8) { break 1; }
F64::run(($l4 + 144) & 0xFFFFFFFF);
} while (false);
$l1 = ($l4 + 216) & 0xFFFFFFFF;
$t9 = __loadI64($l4 + 232);
$l5 = $t9;
$t10 = __loadI64($l4 + 224);
$l6 = $t10;
$t11 = __loadI32($l4 + 220);
$l7 = $t11;
break 2;
} while (false);
__storeI64($l4 + 196, 0);
__storeI32($l4 + 192, 1097345);
__storeI64($l4 + 204, 0);
__storeI32($l4 + 212, 0);
F210::run(($l4 + 72) & 0xFFFFFFFF, $l2);
$t12 = __loadI64($l4 + 88);
$l5 = $t12;
__storeI64($l4 + 136, $l5);
$t13 = __loadI64($l4 + 80);
__storeI64($l4 + 128, $t13);
$t14 = __loadI64($l4 + 72);
__storeI64($l4 + 120, $t14);
F193::run(($l4 + 120) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF);
do {
$t15 = ($l5 < 1);
if ($t15) { break 1; }
F64::run(($l4 + 120) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 192) & 0xFFFFFFFF, 1093900, 1, 1122630775);
F210::run(($l4 + 48) & 0xFFFFFFFF, $l3);
$t16 = __loadI64($l4 + 64);
$l5 = $t16;
__storeI64($l4 + 112, $l5);
$t17 = __loadI64($l4 + 56);
__storeI64($l4 + 104, $t17);
$t18 = __loadI64($l4 + 48);
__storeI64($l4 + 96, $t18);
F193::run(($l4 + 96) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF);
do {
$t19 = ($l5 < 1);
if ($t19) { break 1; }
F64::run(($l4 + 96) & 0xFFFFFFFF);
} while (false);
$l1 = ($l4 + 192) & 0xFFFFFFFF;
$t20 = __loadI64($l4 + 208);
$l5 = $t20;
$t21 = __loadI64($l4 + 200);
$l6 = $t21;
$t22 = __loadI32($l4 + 196);
$l7 = $t22;
} while (false);
__storeI64($l0 + 16, $l5);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, $l7);
$t23 = __loadI32($l1);
__storeI32($l0, $t23);
$__bloodpdfEngineG0 = ($l4 + 240) & 0xFFFFFFFF;
}
}
