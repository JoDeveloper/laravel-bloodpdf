<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1191 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = __loadI32($l0 + 3596);
$t1 = ($t0 === $l1);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 3288);
$l3 = $t2;
$l4 = ($l2 + 8) & 0xFFFFFFFF;
$t3 = __loadI32($l0 + 3272);
$l5 = $t3;
$t4 = __loadI64($l0 + 3280);
$l6 = $t4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l6 === 0);
if ($t5) { break 2; }
$t6 = __loadI32((((($l5 + (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$t7 = ($t6 <= $l1);
if ($t7) { break 2; }
$l6 = __add64($l6, -1);
$l7 = ($l5 + (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t8 = __loadI64($l7 + 24);
__storeI64($l2 + 96, $t8);
$t9 = __loadI64($l7 + 16);
__storeI64($l2 + 88, $t9);
$t10 = __loadI64($l7 + 8);
__storeI64($l2 + 80, $t10);
$t11 = __loadI64($l7);
__storeI64($l2 + 72, $t11);
do {
$t12 = ($l3 !== 0);
if ($t12) { break 1; }
__storeI64($l2 + 120, 0);
__storeI64($l2 + 112, $l6);
__storeI32($l2 + 108, 0);
__storeI32($l2 + 104, $l5);
F1368::run(($l2 + 104) & 0xFFFFFFFF, $l6, $l6, 1627311993);
$t13 = __loadI64($l2 + 112);
$l6 = $t13;
$t14 = __loadI32($l2 + 104);
$l5 = $t14;
$t15 = __loadI64($l2 + 120);
$l3 = $t15;
__storeI64($l0 + 3288, $l3);
__storeI32($l0 + 3276, 0);
__storeI32($l0 + 3272, $l5);
F73::run(($l2 + 72) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 3280, $l6);
$t16 = __loadI64($l2 + 72);
__storeI64($l4, $t16);
$t17 = __loadI64($l2 + 80);
__storeI64($l4 + 8, $t17);
$t18 = __loadI64($l2 + 88);
__storeI64($l4 + 16, $t18);
$t19 = __loadI64($l2 + 96);
__storeI64($l4 + 24, $t19);
$t20 = __loadI64($l4);
__storeI64($l2 + 40, $t20);
$t21 = __loadI64($l4 + 8);
__storeI64($l2 + 48, $t21);
$t22 = __loadI64($l4 + 16);
__storeI64($l2 + 56, $t22);
$t23 = __loadI64($l4 + 24);
__storeI64($l2 + 64, $t23);
F64::run(($l2 + 40) & 0xFFFFFFFF);
continue 1;
}
} while (false);
__storeI32($l0 + 3596, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
}
}
