<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F204 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 496) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F184::run(($l7 + 360) & 0xFFFFFFFF, $l1, 1245968);
$t0 = __loadI328U($l7 + 368);
$t1 = __loadI328U($l7 + 360);
$l8 = $t1;
$l9 = (($l8 === 1)) ? $t0 : 2;
$l9 = ((int)((($l9 & 255) === 2))) | $l9;
do {
$t2 = ($l8 < 2);
if ($t2) { break 1; }
F180::run(($l7 + 360) & 0xFFFFFFFF);
} while (false);
do {
$t3 = (($l9 & 1) === 0);
if ($t3) { break 1; }
F184::run(($l7 + 440) & 0xFFFFFFFF, $l1, 1247024);
F184::run(($l7 + 304) & 0xFFFFFFFF, ($l7 + 440) & 0xFFFFFFFF, 1245968);
$t4 = __loadI328U($l7 + 312);
$t5 = __loadI328U($l7 + 304);
$l1 = $t5;
$l8 = (($l1 === 1)) ? $t4 : 2;
$l8 = ((int)((($l8 & 255) === 2))) | $l8;
do {
$t6 = ($l1 < 2);
if ($t6) { break 1; }
F180::run(($l7 + 304) & 0xFFFFFFFF);
} while (false);
do {
do {
$t7 = $l8 & 1;
if ($t7) { break 1; }
$t8 = __loadI328U($l7 + 440);
$t9 = ($t8 < 2);
if ($t9) { break 3; }
break 2;
} while (false);
F184::run(($l7 + 248) & 0xFFFFFFFF, ($l7 + 440) & 0xFFFFFFFF, 1246040);
F210::run(($l7 + 32) & 0xFFFFFFFF, $l3);
$t10 = __loadI64($l7 + 48);
$l10 = $t10;
__storeI64($l7 + 240, $l10);
$t11 = __loadI64($l7 + 40);
__storeI64($l7 + 232, $t11);
$t12 = __loadI64($l7 + 32);
__storeI64($l7 + 224, $t12);
F225::run(($l7 + 8) & 0xFFFFFFFF, ($l7 + 248) & 0xFFFFFFFF, 1244696, 1244696, ($l7 + 224) & 0xFFFFFFFF, 1244696);
$t13 = __loadI64($l7 + 24);
__storeI64($l7 + 432, $t13);
$t14 = __loadI64($l7 + 16);
__storeI64($l7 + 424, $t14);
$t15 = __loadI64($l7 + 8);
__storeI64($l7 + 416, $t15);
do {
$t16 = __loadI328U($l7 + 248);
$t17 = ($t16 < 2);
if ($t17) { break 1; }
F180::run(($l7 + 248) & 0xFFFFFFFF);
} while (false);
do {
$t18 = ($l10 < 1);
if ($t18) { break 1; }
F64::run(($l7 + 224) & 0xFFFFFFFF);
} while (false);
F184::run(($l7 + 112) & 0xFFFFFFFF, ($l7 + 440) & 0xFFFFFFFF, 1245560);
F184::run(($l7 + 168) & 0xFFFFFFFF, $l2, 1245560);
$t19 = F197::run(($l7 + 168) & 0xFFFFFFFF, 12.0);
$l3 = $t19;
do {
$t20 = __loadI328U($l7 + 168);
$t21 = ($t20 < 2);
if ($t21) { break 1; }
F180::run(($l7 + 168) & 0xFFFFFFFF);
} while (false);
$t22 = F197::run(($l7 + 112) & 0xFFFFFFFF, $l3);
$l3 = $t22;
do {
$t23 = __loadI328U($l7 + 112);
$t24 = ($t23 < 2);
if ($t24) { break 1; }
F180::run(($l7 + 112) & 0xFFFFFFFF);
} while (false);
F184::run(($l7 + 56) & 0xFFFFFFFF, ($l7 + 440) & 0xFFFFFFFF, 1244960);
$t25 = F197::run(($l7 + 56) & 0xFFFFFFFF, 8.0);
$l11 = $t25;
do {
$t26 = __loadI328U($l7 + 56);
$t27 = ($t26 < 2);
if ($t27) { break 1; }
F180::run(($l7 + 56) & 0xFFFFFFFF);
} while (false);
do {
$t28 = (($l6 & 1) === 0);
if ($t28) { break 1; }
F206::run($l0, ($l7 + 416) & 0xFFFFFFFF, $l4, ($l3 * (0.5)) + ($l5 + $l11), 1246880, ($l7 + 440) & 0xFFFFFFFF, $l2, $l3, 1247240);
do {
$t29 = __loadI64($l7 + 432);
$t30 = ($t29 < 1);
if ($t30) { break 1; }
F64::run(($l7 + 416) & 0xFFFFFFFF);
} while (false);
$t31 = __loadI328U($l7 + 440);
$t32 = ($t31 >= 2);
if ($t32) { break 2; }
break 3;
} while (false);
F206::run($l0, ($l7 + 416) & 0xFFFFFFFF, $l4 - $l11, $l5, 1244312, ($l7 + 440) & 0xFFFFFFFF, $l2, $l3, 1247240);
do {
$t33 = __loadI64($l7 + 432);
$t34 = ($t33 < 1);
if ($t34) { break 1; }
F64::run(($l7 + 416) & 0xFFFFFFFF);
} while (false);
$t35 = __loadI328U($l7 + 440);
$t36 = ($t35 < 2);
if ($t36) { break 2; }
} while (false);
F180::run(($l7 + 440) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 496) & 0xFFFFFFFF;
}
}
