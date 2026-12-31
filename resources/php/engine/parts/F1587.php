<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1587 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l3 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = ($l2 <= 15);
if ($t0) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
F59::run(($l3 + 24) & 0xFFFFFFFF, $l1);
$t1 = __loadI64($l3 + 40);
$l4 = $t1;
__storeI64($l3 + 264, $l4);
$t2 = __loadI64($l3 + 32);
$l5 = $t2;
__storeI64($l3 + 256, $l5);
$t3 = __loadI64($l3 + 24);
__storeI64($l3 + 248, $t3);
do {
$t4 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5) !== 0);
if ($t4) { break 1; }
do {
$t5 = ($l4 < 1);
if ($t5) { break 1; }
F61::run(($l3 + 248) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
F687::run(($l3 + 224) & 0xFFFFFFFF, ($l3 + 248) & 0xFFFFFFFF, 44);
do {
$t6 = ($l4 < 1);
if ($t6) { break 1; }
F61::run(($l3 + 248) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
$t7 = __loadI32($l3 + 224);
$l7 = $t7;
do {
$t8 = __loadI64($l3 + 232);
$l5 = $t8;
$t9 = ($l5 !== 0);
if ($t9) { break 1; }
$t10 = __loadI64($l3 + 240);
F69::run($l7, 0, $t10);
F1592::run(0, 0, 0);
__storeI328($l0, 0);
break 2;
} while (false);
$l8 = ($l2 + 1) & 0xFFFFFFFF;
$l9 = ($l3 + 221) & 0xFFFFFFFF;
$l10 = ($l3 + 144) & 0xFFFFFFFF;
$l11 = 77;
$t11 = __loadI64($l3 + 240);
$l12 = $t11;
$l1 = $l7;
$l13 = 0;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = ($l5 === $l4);
if ($t12) { break 2; }
F1266::run(($l3 + 136) & 0xFFFFFFFF, $l1, $l8);
do {
$t13 = __loadI328U($l3 + 136);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 56) & 0xFFFFFFFF, $l10, 76);
$t15 = __loadI3216U($l9);
__storeI3216($l3 + 52, $t15);
$t16 = __loadI328U($l9 + 2);
__storeI328($l3 + 54, $t16);
do {
$t17 = __loadI328U($l3 + 220);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
F1589::run($l10);
F69::run($l7, $l5, $l12);
F1592::run($l13, $l4, $l6);
__storeI328($l0, 0);
break 5;
} while (false);
do {
$t19 = __ltu64($l4, $l6);
if ($t19) { break 1; }
F68::run(($l3 + 8) & 0xFFFFFFFF, $l13, $l4, $l6, 80, 2577038087);
$t20 = __loadI32($l3 + 8);
$l13 = $t20;
$t21 = __loadI64($l3 + 16);
$l6 = $t21;
} while (false);
$l2 = ($l13 + $l11) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 4294967219) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF, 76);
__storeI328((($l2 + 4294967295) & 0xFFFFFFFF), 0);
$t22 = __loadI3216U($l3 + 52);
__storeI3216($l2, $t22);
$t23 = __loadI328U($l3 + 54);
__storeI328($l2 + 2, $t23);
$l4 = __add64($l4, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l11 = ($l11 + 80) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F69::run($l7, $l5, $l12);
F1592::run($l13, $l4, $l6);
__storeI328($l0, 0);
break 2;
} while (false);
F69::run($l7, $l5, $l12);
__storeI64($l0 + 24, $l6);
__storeI64($l0 + 16, $l5);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, $l13);
__storeI328($l0, 1);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 272) & 0xFFFFFFFF;
}
}
