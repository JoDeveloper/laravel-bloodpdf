<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F331 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l6 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = ($l5 >= 256);
if ($t0) { break 1; }
do {
$t1 = __loadI32($l0 + 92);
$l7 = $t1;
$t2 = ($l7 === 4294967295);
if ($t2) { break 1; }
$t3 = !__ltu64($l7, $l2);
if ($t3) { break 1; }
$l7 = ($l1 + (__mul32($l7, 696))) & 0xFFFFFFFF;
$t4 = __loadI64((($l7 + 272) & 0xFFFFFFFF));
$t5 = __loadI64((($l7 + 280) & 0xFFFFFFFF));
$t6 = F343::run($l0, $t4, $t5);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
$l7 = ($l7 + 264) & 0xFFFFFFFF;
$t8 = F66::run($l7, 1240360);
$t9 = $t8 & 1;
if ($t9) { break 1; }
$l8 = ($l6 + 32) & 0xFFFFFFFF;
$t10 = __loadI64($l7 + 16);
__storeI64($l8 + 16, $t10);
$t11 = __loadI64($l7);
__storeI64($l8, $t11);
$t12 = __loadI64($l7 + 8);
__storeI64($l8 + 8, $t12);
$t13 = __loadI64($l0 + 24);
__storeI64($l6 + 24, $t13);
$t14 = __loadI64($l0 + 16);
__storeI64($l6 + 16, $t14);
$t15 = __loadI64($l0 + 8);
__storeI64($l6 + 8, $t15);
$t16 = __loadI64($l0);
__storeI64($l6, $t16);
do {
do {
$t17 = __loadI64($l6 + 48);
$l9 = $t17;
$t18 = ($l9 > 0);
if ($t18) { break 1; }
$t19 = ($l9 !== -5764607523034234880);
if ($t19) { break 2; }
} while (false);
F73::run($l8);
} while (false);
__storeI32($l6 + 60, $l3);
__storeI32($l6 + 56, 0);
$t20 = F68::run($l4, 64, 1235903021);
__copy($__bloodpdfEngineM, $t20, $l6, 64);
} while (false);
$l7 = ($l5 + 1) & 0xFFFFFFFF;
$t21 = __loadI64($l0 + 40);
$l9 = $t21;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l9 === 0);
if ($t22) { break 2; }
$t23 = __loadI32($l0 + 32);
F331::run(($t23 + $l5) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l7);
$l9 = __add64($l9, -1);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 64) & 0xFFFFFFFF;
}
}
