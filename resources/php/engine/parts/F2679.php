<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2679 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 72, 0);
__storeI64($l6 + 64, 0);
__storeI64($l6 + 56, 0);
$l1 = (__ltu64($l1, 8)) ? $l1 : 8;
F808::run(($l6 + 56) & 0xFFFFFFFF, $l1);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
$t1 = __loadI64($l0 + 16);
$l7 = $t1;
__storeI64($l6 + 48, $l7);
$t2 = __loadI64($l0 + 8);
__storeI64($l6 + 40, $t2);
$t3 = __loadI64($l0);
__storeI64($l6 + 32, $t3);
do {
do {
$t4 = ($l7 > 0);
if ($t4) { break 1; }
$t5 = ($l7 !== -5764607523034234880);
if ($t5) { break 2; }
} while (false);
F73::run(($l6 + 32) & 0xFFFFFFFF);
} while (false);
$t6 = F74::run(($l6 + 56) & 0xFFFFFFFF, 24, 3084062311);
$l8 = $t6;
$t7 = __loadI64($l6 + 48);
__storeI64($l8 + 16, $t7);
$t8 = __loadI64($l6 + 40);
__storeI64($l8 + 8, $t8);
$t9 = __loadI64($l6 + 32);
__storeI64($l8, $t9);
$l1 = __add64($l1, -1);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t10 = __loadI64($l6 + 72);
__storeI64($l6 + 24, $t10);
$t11 = __loadI64($l6 + 64);
__storeI64($l6 + 16, $t11);
$t12 = __loadI64($l6 + 56);
__storeI64($l6 + 8, $t12);
$t13 = F74::run($l5, 56, 3084062311);
$l0 = $t13;
__storeI328($l0, 5);
__storeI64($l0 + 48, $l4);
__storeI64($l0 + 40, $l3);
__storeI32($l0 + 32, $l2);
$t14 = __loadI64($l6 + 1);
__storeI64($l0 + 1, $t14);
$t15 = __loadI64($l6 + 9);
__storeI64($l0 + 9, $t15);
$t16 = __loadI64($l6 + 17);
__storeI64($l0 + 17, $t16);
$t17 = __loadI64($l6 + 24);
__storeI64($l0 + 24, $t17);
$__bloodpdfEngineG0 = ($l6 + 80) & 0xFFFFFFFF;
}
}
