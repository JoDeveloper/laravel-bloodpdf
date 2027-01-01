<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F482 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F184::run(($l5 + 232) & 0xFFFFFFFF, $l3, 1245240);
F249::run(($l5 + 72) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF, $l4);
$t0 = __loadI64($l5 + 88);
$l6 = $t0;
__storeI64($l5 + 224, $l6);
$t1 = __loadI64($l5 + 80);
__storeI64($l5 + 216, $t1);
$t2 = __loadI64($l5 + 72);
__storeI64($l5 + 208, $t2);
do {
$t3 = __loadI328U($l5 + 232);
$t4 = ($t3 < 2);
if ($t4) { break 1; }
F180::run(($l5 + 232) & 0xFFFFFFFF);
} while (false);
F192::run(($l5 + 48) & 0xFFFFFFFF, ($l5 + 208) & 0xFFFFFFFF);
$t5 = __loadI64($l5 + 64);
$l7 = $t5;
__storeI64($l5 + 376, $l7);
$t6 = __loadI64($l5 + 56);
__storeI64($l5 + 368, $t6);
$t7 = __loadI64($l5 + 48);
__storeI64($l5 + 360, $t7);
do {
$t8 = ($l6 < 1);
if ($t8) { break 1; }
F64::run(($l5 + 208) & 0xFFFFFFFF);
} while (false);
F184::run(($l5 + 152) & 0xFFFFFFFF, $l3, 1246968);
$t9 = F197::run(($l5 + 152) & 0xFFFFFFFF, 2.0);
$l8 = $t9;
do {
$t10 = __loadI328U($l5 + 152);
$t11 = ($t10 < 2);
if ($t11) { break 1; }
F180::run(($l5 + 152) & 0xFFFFFFFF);
} while (false);
F210::run(($l5 + 24) & 0xFFFFFFFF, $l8);
$t12 = __loadI64($l5 + 40);
$l6 = $t12;
__storeI64($l5 + 352, $l6);
$t13 = __loadI64($l5 + 32);
__storeI64($l5 + 344, $t13);
$t14 = __loadI64($l5 + 24);
__storeI64($l5 + 336, $t14);
F184::run(($l5 + 96) & 0xFFFFFFFF, $l3, 1233952);
$t15 = F197::run(($l5 + 96) & 0xFFFFFFFF, 1.0);
$l8 = $t15;
do {
$t16 = __loadI328U($l5 + 96);
$t17 = ($t16 < 2);
if ($t17) { break 1; }
F180::run(($l5 + 96) & 0xFFFFFFFF);
} while (false);
F210::run($l5, $l8);
$t18 = __loadI64($l5 + 16);
$l9 = $t18;
__storeI64($l5 + 328, $l9);
$t19 = __loadI64($l5 + 8);
__storeI64($l5 + 320, $t19);
$t20 = __loadI64($l5);
__storeI64($l5 + 312, $t20);
F189::run($l0, 1234504);
F214::run($l0, (($l2 === 0)) ? 1298624 : $l1, $l2);
__storeI64($l5 + 304, 0);
__storeI64($l5 + 296, 22);
__storeI32($l5 + 292, 0);
__storeI32($l5 + 288, 1090761);
F193::run(($l5 + 360) & 0xFFFFFFFF, ($l5 + 288) & 0xFFFFFFFF);
do {
$t21 = ($l7 < 1);
if ($t21) { break 1; }
F64::run(($l5 + 360) & 0xFFFFFFFF);
} while (false);
F188::run(($l5 + 288) & 0xFFFFFFFF, 1090597, 16, 3808460527);
F193::run(($l5 + 336) & 0xFFFFFFFF, ($l5 + 288) & 0xFFFFFFFF);
do {
$t22 = ($l6 < 1);
if ($t22) { break 1; }
F64::run(($l5 + 336) & 0xFFFFFFFF);
} while (false);
F188::run(($l5 + 288) & 0xFFFFFFFF, 1090176, 18, 3808460527);
F193::run(($l5 + 312) & 0xFFFFFFFF, ($l5 + 288) & 0xFFFFFFFF);
do {
$t23 = ($l9 < 1);
if ($t23) { break 1; }
F64::run(($l5 + 312) & 0xFFFFFFFF);
} while (false);
F188::run(($l5 + 288) & 0xFFFFFFFF, 1091174, 1, 3808460527);
F189::run($l0, ($l5 + 288) & 0xFFFFFFFF);
do {
$t24 = __loadI64($l5 + 304);
$t25 = ($t24 < 1);
if ($t25) { break 1; }
F64::run(($l5 + 288) & 0xFFFFFFFF);
} while (false);
F483::run($l0, $l3);
F189::run($l0, 1244808);
$__bloodpdfEngineG0 = ($l5 + 384) & 0xFFFFFFFF;
}
}
