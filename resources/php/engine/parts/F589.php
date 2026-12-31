<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F589 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = ($l5 >= 128);
if ($t0) { break 1; }
do {
$t1 = __loadI32($l0 + 92);
$l7 = $t1;
$t2 = ($l7 === 4294967295);
if ($t2) { break 1; }
$t3 = !__ltu64($l7, $l2);
if ($t3) { break 1; }
$l7 = ($l1 + (__mul32($l7, 672))) & 0xFFFFFFFF;
$t4 = __loadI64((($l7 + 272) & 0xFFFFFFFF));
$t5 = __loadI64((($l7 + 280) & 0xFFFFFFFF));
$t6 = F594::run($l0, $t4, $t5);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
__storeI64($l6 + 104, 0);
__storeI64($l6 + 96, 1);
__storeI32($l6 + 92, 0);
__storeI32($l6 + 88, 302862);
$l7 = ($l7 + 264) & 0xFFFFFFFF;
$t8 = F165::run($l7, ($l6 + 88) & 0xFFFFFFFF);
$t9 = $t8 & 1;
if ($t9) { break 1; }
$l8 = ($l6 + 56) & 0xFFFFFFFF;
$t10 = __loadI64($l7 + 16);
__storeI64($l8 + 16, $t10);
$t11 = __loadI64($l7);
__storeI64($l8, $t11);
$t12 = __loadI64($l7 + 8);
__storeI64($l8 + 8, $t12);
$t13 = __loadI64($l0 + 24);
__storeI64($l6 + 48, $t13);
$t14 = __loadI64($l0 + 16);
__storeI64($l6 + 40, $t14);
$t15 = __loadI64($l0 + 8);
__storeI64($l6 + 32, $t15);
$t16 = __loadI64($l0);
__storeI64($l6 + 24, $t16);
do {
do {
$t17 = __loadI64($l6 + 72);
$l9 = $t17;
$t18 = ($l9 > 0);
if ($t18) { break 1; }
$t19 = ($l9 !== -5764607523034234880);
if ($t19) { break 2; }
} while (false);
F179::run($l8);
} while (false);
__storeI32($l6 + 84, $l3);
__storeI32($l6 + 80, 0);
$t20 = __loadI32($l4);
$l7 = $t20;
do {
$t21 = __loadI64($l4 + 8);
$l9 = $t21;
$t22 = __loadI64($l4 + 16);
$l10 = $t22;
$t23 = __ltu64($l9, $l10);
if ($t23) { break 1; }
F180::run(($l6 + 8) & 0xFFFFFFFF, $l7, $l9, $l10, 64, 1235903021);
$t24 = __loadI32($l6 + 8);
$l7 = $t24;
$t25 = __loadI64($l6 + 16);
$l10 = $t25;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l10);
__storeI32($l4, $l7);
} while (false);
__copy($__bloodpdfEngineM, ($l7 + (((($l9 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF, 64);
__storeI64($l4 + 8, __add64($l9, 1));
} while (false);
$l7 = ($l5 + 1) & 0xFFFFFFFF;
$t26 = __loadI64($l0 + 40);
$l9 = $t26;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l9 === 0);
if ($t27) { break 2; }
$t28 = __loadI32($l0 + 32);
F589::run(($t28 + $l5) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l7);
$l9 = __add64($l9, -1);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 112) & 0xFFFFFFFF;
}
}
