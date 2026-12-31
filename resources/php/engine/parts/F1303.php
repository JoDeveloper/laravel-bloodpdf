<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1303 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI32($l0 + 952);
$l5 = $t0;
do {
$t1 = __loadI64($l0 + 960);
$l6 = $t1;
$t2 = __loadI64($l0 + 968);
$l7 = $t2;
$t3 = __ltu64($l6, $l7);
if ($t3) { break 1; }
F68::run(($l4 + 48) & 0xFFFFFFFF, $l5, $l6, $l7, 2, 885984611);
$t4 = __loadI32($l4 + 48);
$l5 = $t4;
$t5 = __loadI64($l4 + 56);
$l7 = $t5;
__storeI64($l0 + 952, 0);
__storeI64($l0 + 968, $l7);
__storeI32($l0 + 952, $l5);
} while (false);
__storeI64($l0 + 960, __add64($l6, 1));
$l8 = ($l6 & 0xFFFFFFFF);
__storeI3216((($l5 + (($l8 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l1);
$t6 = __loadI32($l0 + 976);
$l5 = $t6;
do {
$t7 = __loadI64($l0 + 984);
$l6 = $t7;
$t8 = __loadI64($l0 + 992);
$l7 = $t8;
$t9 = __ltu64($l6, $l7);
if ($t9) { break 1; }
F68::run(($l4 + 32) & 0xFFFFFFFF, $l5, $l6, $l7, 2, 885984611);
$t10 = __loadI32($l4 + 32);
$l5 = $t10;
$t11 = __loadI64($l4 + 40);
$l7 = $t11;
__storeI64($l0 + 976, 0);
__storeI64($l0 + 992, $l7);
__storeI32($l0 + 976, $l5);
} while (false);
__storeI64($l0 + 984, __add64($l6, 1));
__storeI3216((($l5 + (((($l6 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
do {
$t12 = ((($l3 + 4294840320) & 0xFFFFFFFF) > 2815);
if ($t12) { break 1; }
__storeI328($l0 + 1374, 1);
} while (false);
$t13 = __loadI32($l0 + 1000);
$l5 = $t13;
do {
$t14 = __loadI64($l0 + 1008);
$l6 = $t14;
$t15 = __loadI64($l0 + 1016);
$l7 = $t15;
$t16 = __ltu64($l6, $l7);
if ($t16) { break 1; }
F68::run(($l4 + 16) & 0xFFFFFFFF, $l5, $l6, $l7, 4, 885984611);
$t17 = __loadI32($l4 + 16);
$l5 = $t17;
$t18 = __loadI64($l4 + 24);
$l7 = $t18;
__storeI64($l0 + 1000, 0);
__storeI64($l0 + 1016, $l7);
__storeI32($l0 + 1000, $l5);
} while (false);
__storeI64($l0 + 1008, __add64($l6, 1));
__storeI32((($l5 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
$t19 = __loadI32($l0 + 1144);
$l3 = $t19;
do {
$t20 = __loadI64($l0 + 1152);
$l6 = $t20;
$t21 = __loadI64($l0 + 1160);
$l7 = $t21;
$t22 = __ltu64($l6, $l7);
if ($t22) { break 1; }
F68::run($l4, $l3, $l6, $l7, 1, 885984611);
$t23 = __loadI32($l4);
$l3 = $t23;
$t24 = __loadI64($l4 + 8);
$l7 = $t24;
__storeI64($l0 + 1144, 0);
__storeI64($l0 + 1160, $l7);
__storeI32($l0 + 1144, $l3);
} while (false);
__storeI64($l0 + 1152, __add64($l6, 1));
__storeI328((($l3 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
return $l8;
}
}
