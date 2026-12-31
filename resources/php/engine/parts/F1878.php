<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1878 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$l4 = $l1 & 255;
$t0 = ($l4 >= 14);
if ($t0) { break 1; }
$t1 = (((14351 >> ($l4 & 31)) & 1) === 0);
if ($t1) { break 1; }
$l1 = $l1 & 255;
$t2 = __loadI648U($l1 + 387504);
$l5 = $t2;
$t3 = __loadI32((($l1 << (2 & 31)) & 0xFFFFFFFF) + 387444);
$l1 = $t3;
$l6 = 0;
$l2 = 0;
break 2;
} while (false);
__storeI64($l3 + 84, 0);
__storeI32($l3 + 80, 309776);
__storeI64($l3 + 92, 0);
__storeI32($l3 + 100, 0);
F764::run(($l3 + 32) & 0xFFFFFFFF, $l1, $l2);
$t4 = __loadI64($l3 + 48);
$l6 = $t4;
__storeI64($l3 + 72, $l6);
$t5 = __loadI64($l3 + 40);
__storeI64($l3 + 64, $t5);
$t6 = __loadI64($l3 + 32);
__storeI64($l3 + 56, $t6);
F300::run(($l3 + 56) & 0xFFFFFFFF, ($l3 + 80) & 0xFFFFFFFF);
do {
$t7 = ($l6 < 1);
if ($t7) { break 1; }
F61::run(($l3 + 56) & 0xFFFFFFFF);
} while (false);
$t8 = __loadI64($l3 + 88);
$l7 = $t8;
do {
$t9 = __loadI64($l3 + 96);
$l6 = $t9;
$t10 = ($l6 < 1);
if ($t10) { break 1; }
$l5 = __add64($l7, 2);
$t11 = __ltu64($l6, $l5);
if ($t11) { break 1; }
$t12 = __loadI32($l3 + 80);
$l1 = $t12;
__storeI3216((($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), 8238);
$t13 = __loadI32($l3 + 84);
$l2 = $t13;
break 2;
} while (false);
__storeI64($l3 + 120, $l6);
__storeI64($l3 + 112, $l7);
$t14 = __loadI64($l3 + 80);
__storeI64($l3 + 104, $t14);
F301::run(($l3 + 8) & 0xFFFFFFFF, (($l3 + 104) & 0xFFFFFFFF), 306674, 2, 2528003497);
$t15 = __loadI64($l3 + 24);
$l6 = $t15;
$t16 = __loadI64($l3 + 16);
$l5 = $t16;
$t17 = __loadI32($l3 + 12);
$l2 = $t17;
$t18 = __loadI32($l3 + 8);
$l1 = $t18;
} while (false);
__storeI64($l0 + 16, $l6);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, $l2);
__storeI32($l0, $l1);
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
}
}
