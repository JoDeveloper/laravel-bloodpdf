<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1214 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = __loadI32($l0 + 3244);
$t1 = ($t0 === $l1);
if ($t1) { break 1; }
$l3 = ($l2 + 8) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = __loadI64($l0 + 3008);
$l4 = $t2;
$t3 = ($l4 === 0);
if ($t3) { break 2; }
$t4 = __loadI32($l0 + 3000);
$t5 = __loadI32((((($t4 + (((($l4 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$t6 = ($t5 <= $l1);
if ($t6) { break 2; }
$t7 = __loadI32($l0 + 3000);
$l5 = $t7;
$t8 = __loadI64($l0 + 3008);
$l4 = __add64($t8, -1);
$l6 = ($l5 + (((($l4 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t9 = __loadI64($l6);
__storeI64($l2 + 72, $t9);
$t10 = __loadI64($l6 + 8);
__storeI64($l2 + 80, $t10);
$t11 = __loadI64($l6 + 16);
__storeI64($l2 + 88, $t11);
$t12 = __loadI64($l6 + 24);
__storeI64($l2 + 96, $t12);
do {
do {
$t13 = __loadI64($l0 + 3016);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
__storeI64($l0 + 3008, $l4);
break 2;
} while (false);
__storeI64($l2 + 104, 0);
__storeI64($l2 + 120, 0);
__storeI64($l2 + 112, $l4);
__storeI32($l2 + 104, $l5);
F1215::run(($l2 + 104) & 0xFFFFFFFF, $l4, $l4, 3960308829);
$t15 = __loadI32($l2 + 104);
__storeI32($l0 + 3000, $t15);
$t16 = __loadI64($l2 + 112);
__storeI64($l0 + 3008, $t16);
$t17 = __loadI64($l2 + 120);
__storeI64($l0 + 3016, $t17);
F179::run(($l2 + 72) & 0xFFFFFFFF);
} while (false);
$t18 = __loadI64($l2 + 96);
__storeI64($l3 + 24, $t18);
$t19 = __loadI64($l2 + 88);
__storeI64($l3 + 16, $t19);
$t20 = __loadI64($l2 + 80);
__storeI64($l3 + 8, $t20);
$t21 = __loadI64($l2 + 72);
__storeI64($l3, $t21);
$t22 = __loadI64($l3);
__storeI64($l2 + 40, $t22);
$t23 = __loadI64($l3 + 8);
__storeI64($l2 + 48, $t23);
$t24 = __loadI64($l3 + 16);
__storeI64($l2 + 56, $t24);
$t25 = __loadI64($l3 + 24);
__storeI64($l2 + 64, $t25);
F61::run(($l2 + 40) & 0xFFFFFFFF);
continue 1;
}
} while (false);
__storeI32($l0 + 3244, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
}
}
