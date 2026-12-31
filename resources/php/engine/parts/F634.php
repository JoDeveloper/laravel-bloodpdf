<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F634 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l1 = ($__bloodpdfEngineG0 - 608) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
__storeI64($l1 + 544, 0);
__storeI64($l1 + 536, 5);
__storeI32($l1 + 532, 0);
__storeI32($l1 + 528, 270866);
F297::run(($l1 + 552) & 0xFFFFFFFF, $l0, ($l1 + 528) & 0xFFFFFFFF);
do {
do {
do {
do {
$t0 = __loadI328U($l1 + 552);
$l0 = $t0;
$t1 = ($l0 !== 5);
if ($t1) { break 1; }
__storeI64($l1 + 520, 0);
__storeI64($l1 + 512, 4);
__storeI32($l1 + 508, 0);
__storeI32($l1 + 504, 263330);
F297::run(($l1 + 448) & 0xFFFFFFFF, ($l1 + 552) & 0xFFFFFFFF, ($l1 + 504) & 0xFFFFFFFF);
$t2 = __loadI328U($l1 + 448);
$l0 = $t2;
$t3 = __loadI328U($l1 + 456);
$l2 = ((int)(($l0 !== 1))) | $t3;
do {
$t4 = ($l0 < 2);
if ($t4) { break 1; }
F292::run(($l1 + 448) & 0xFFFFFFFF);
} while (false);
$t5 = (($l2 & 1) === 0);
if ($t5) { break 2; }
__storeI64($l1 + 440, 0);
__storeI64($l1 + 432, 9);
__storeI32($l1 + 428, 0);
__storeI32($l1 + 424, 270796);
F297::run(($l1 + 368) & 0xFFFFFFFF, ($l1 + 552) & 0xFFFFFFFF, ($l1 + 424) & 0xFFFFFFFF);
__storeI64($l1 + 360, 0);
__storeI64($l1 + 352, 8);
__storeI32($l1 + 348, 0);
__storeI32($l1 + 344, 269864);
F297::run(($l1 + 288) & 0xFFFFFFFF, ($l1 + 368) & 0xFFFFFFFF, ($l1 + 344) & 0xFFFFFFFF);
do {
$t6 = __loadI328U($l1 + 368);
$t7 = ($t6 < 2);
if ($t7) { break 1; }
F292::run(($l1 + 368) & 0xFFFFFFFF);
} while (false);
$t8 = F302::run(($l1 + 288) & 0xFFFFFFFF, 18.0);
$l3 = $t8;
do {
$t9 = __loadI328U($l1 + 288);
$t10 = ($t9 < 2);
if ($t10) { break 1; }
F292::run(($l1 + 288) & 0xFFFFFFFF);
} while (false);
__storeI64($l1 + 280, 0);
__storeI64($l1 + 272, 7);
__storeI32($l1 + 268, 0);
__storeI32($l1 + 264, 263454);
F297::run(($l1 + 208) & 0xFFFFFFFF, ($l1 + 552) & 0xFFFFFFFF, ($l1 + 264) & 0xFFFFFFFF);
F314::run($l1, ($l1 + 208) & 0xFFFFFFFF, 309776, 0, 0, 0);
$t11 = __loadI64($l1 + 16);
$l4 = $t11;
__storeI64($l1 + 200, $l4);
$t12 = __loadI64($l1 + 8);
$l5 = $t12;
__storeI64($l1 + 192, $l5);
$t13 = __loadI64($l1);
__storeI64($l1 + 184, $t13);
do {
$t14 = __loadI328U($l1 + 208);
$t15 = ($t14 < 2);
if ($t15) { break 1; }
F292::run(($l1 + 208) & 0xFFFFFFFF);
} while (false);
$l5 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5;
do {
$t16 = ($l4 < 1);
if ($t16) { break 1; }
F61::run(($l1 + 184) & 0xFFFFFFFF);
} while (false);
$l3 = $l3 + (12.0);
$t17 = ($l5 === 0);
if ($t17) { break 3; }
__storeI64($l1 + 176, 0);
__storeI64($l1 + 168, 12);
__storeI32($l1 + 164, 0);
__storeI32($l1 + 160, 270793);
F297::run(($l1 + 104) & 0xFFFFFFFF, ($l1 + 552) & 0xFFFFFFFF, ($l1 + 160) & 0xFFFFFFFF);
F292::run(($l1 + 552) & 0xFFFFFFFF);
__storeI64($l1 + 96, 0);
__storeI64($l1 + 88, 8);
__storeI32($l1 + 84, 0);
__storeI32($l1 + 80, 269864);
F297::run(($l1 + 24) & 0xFFFFFFFF, ($l1 + 104) & 0xFFFFFFFF, ($l1 + 80) & 0xFFFFFFFF);
do {
$t18 = __loadI328U($l1 + 104);
$t19 = ($t18 < 2);
if ($t19) { break 1; }
F292::run(($l1 + 104) & 0xFFFFFFFF);
} while (false);
$t20 = F302::run(($l1 + 24) & 0xFFFFFFFF, 12.0);
$l6 = $t20;
do {
$t21 = __loadI328U($l1 + 24);
$t22 = ($t21 < 2);
if ($t22) { break 1; }
F292::run(($l1 + 24) & 0xFFFFFFFF);
} while (false);
$l3 = $l3 + ($l6 + (6.0));
break 4;
} while (false);
$l3 = 0.0;
$t23 = ($l0 < 2);
if ($t23) { break 3; }
} while (false);
F292::run(($l1 + 552) & 0xFFFFFFFF);
$l3 = 0.0;
break 2;
} while (false);
F292::run(($l1 + 552) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 608) & 0xFFFFFFFF;
return $l3;
}
}
