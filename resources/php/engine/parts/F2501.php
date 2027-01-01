<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2501 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F184::run(($l7 + 312) & 0xFFFFFFFF, $l2, 1245968);
$t0 = __loadI328U($l7 + 320);
$t1 = __loadI328U($l7 + 312);
$l8 = $t1;
$l9 = (($l8 === 1)) ? $t0 : 2;
$l9 = ((int)((($l9 & 255) === 2))) | $l9;
do {
$t2 = ($l8 < 2);
if ($t2) { break 1; }
F180::run(($l7 + 312) & 0xFFFFFFFF);
} while (false);
do {
$t3 = (($l9 & 1) === 0);
if ($t3) { break 1; }
F184::run(($l7 + 392) & 0xFFFFFFFF, $l2, 1247024);
F184::run(($l7 + 256) & 0xFFFFFFFF, ($l7 + 392) & 0xFFFFFFFF, 1245968);
$t4 = __loadI328U($l7 + 264);
$t5 = __loadI328U($l7 + 256);
$l2 = $t5;
$l8 = (($l2 === 1)) ? $t4 : 2;
$l8 = ((int)((($l8 & 255) === 2))) | $l8;
do {
$t6 = ($l2 < 2);
if ($t6) { break 1; }
F180::run(($l7 + 256) & 0xFFFFFFFF);
} while (false);
do {
do {
$t7 = $l8 & 1;
if ($t7) { break 1; }
$t8 = __loadI328U($l7 + 392);
$t9 = ($t8 < 2);
if ($t9) { break 3; }
break 2;
} while (false);
F184::run(($l7 + 200) & 0xFFFFFFFF, ($l7 + 392) & 0xFFFFFFFF, 1246040);
F225::run(($l7 + 8) & 0xFFFFFFFF, ($l7 + 200) & 0xFFFFFFFF, 1244696, $l4, $l4, 1244696);
$t10 = __loadI64($l7 + 24);
__storeI64($l7 + 384, $t10);
$t11 = __loadI64($l7 + 16);
__storeI64($l7 + 376, $t11);
$t12 = __loadI64($l7 + 8);
__storeI64($l7 + 368, $t12);
do {
$t13 = __loadI328U($l7 + 200);
$t14 = ($t13 < 2);
if ($t14) { break 1; }
F180::run(($l7 + 200) & 0xFFFFFFFF);
} while (false);
F184::run(($l7 + 144) & 0xFFFFFFFF, ($l7 + 392) & 0xFFFFFFFF, 1244960);
$t15 = F197::run(($l7 + 144) & 0xFFFFFFFF, 8.0);
$l10 = $t15;
do {
$t16 = __loadI328U($l7 + 144);
$t17 = ($t16 < 2);
if ($t17) { break 1; }
F180::run(($l7 + 144) & 0xFFFFFFFF);
} while (false);
F184::run(($l7 + 32) & 0xFFFFFFFF, ($l7 + 392) & 0xFFFFFFFF, 1245560);
F184::run(($l7 + 88) & 0xFFFFFFFF, $l3, 1245560);
$t18 = F197::run(($l7 + 88) & 0xFFFFFFFF, 12.0);
$l11 = $t18;
do {
$t19 = __loadI328U($l7 + 88);
$t20 = ($t19 < 2);
if ($t20) { break 1; }
F180::run(($l7 + 88) & 0xFFFFFFFF);
} while (false);
$t21 = F197::run(($l7 + 32) & 0xFFFFFFFF, $l11);
$l11 = $t21;
do {
$t22 = __loadI328U($l7 + 32);
$t23 = ($t22 < 2);
if ($t23) { break 1; }
F180::run(($l7 + 32) & 0xFFFFFFFF);
} while (false);
do {
$t24 = (($l6 & 1) === 0);
if ($t24) { break 1; }
$t25 = __loadF64($l1 + 8);
$t26 = __loadF64($l1 + 24);
F206::run($l0, ($l7 + 368) & 0xFFFFFFFF, $l5, ($l11 * (0.5)) + ($l10 + ($t25 + $t26)), 1246880, ($l7 + 392) & 0xFFFFFFFF, $l3, 12.0, 1247240);
do {
$t27 = __loadI64($l7 + 384);
$t28 = ($t27 < 1);
if ($t28) { break 1; }
F64::run(($l7 + 368) & 0xFFFFFFFF);
} while (false);
$t29 = __loadI328U($l7 + 392);
$t30 = ($t29 >= 2);
if ($t30) { break 2; }
break 3;
} while (false);
$t31 = __loadF64($l1);
F206::run($l0, ($l7 + 368) & 0xFFFFFFFF, $t31 - $l10, $l5, 1244312, ($l7 + 392) & 0xFFFFFFFF, $l3, 12.0, 1247240);
do {
$t32 = __loadI64($l7 + 384);
$t33 = ($t32 < 1);
if ($t33) { break 1; }
F64::run(($l7 + 368) & 0xFFFFFFFF);
} while (false);
$t34 = __loadI328U($l7 + 392);
$t35 = ($t34 < 2);
if ($t35) { break 2; }
} while (false);
F180::run(($l7 + 392) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 448) & 0xFFFFFFFF;
}
}
