<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1663 {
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
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ($l2 + 32) & 0xFFFFFFFF;
$t0 = __loadI64($l1 + 88);
$l4 = $t0;
$l5 = 0;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l4 === 0);
if ($t1) { break 2; }
$t2 = __loadI32($l1 + 80);
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($t2 + $l5) & 0xFFFFFFFF, 56);
F1643::run(($l2 + 8) & 0xFFFFFFFF);
$l7 = 0;
$t3 = __loadI328U($l2 + 56);
$l8 = $t3;
$t4 = __loadI328U($l1 + 136);
$l9 = $t4;
$l10 = ($l9) ? (($l8) ? 6 : 0) : (($l8) ? 4 : 2);
do {
$t5 = $l9;
if ($t5) { break 1; }
$t6 = __loadI32($l1 + 132);
$l7 = $t6;
do {
$t7 = $l8;
if ($t7) { break 1; }
$l7 = ($l7) ? $l7 : 4294967295;
break 2;
} while (false);
$l7 = ($l7) ? ($l7 ^ 4294967295) : 0;
} while (false);
$t8 = __loadI64($l1 + 64);
$l11 = $t8;
$t9 = __loadI32($l1 + 72);
$l9 = $t9;
$t10 = __loadI32($l1 + 128);
$l12 = $t10;
$t11 = F283::run($l0, 80, 3650444213);
$l8 = $t11;
__storeI328($l8 + 72, $l10);
$t12 = __loadI64($l2 + 24);
__storeI64($l8 + 16, $t12);
$t13 = __loadI64($l2 + 16);
__storeI64($l8 + 8, $t13);
$t14 = __loadI64($l2 + 8);
__storeI64($l8, $t14);
$t15 = __loadI64($l3);
$l13 = $t15;
__storeI64($l3, 0);
__storeI64($l8 + 24, $l13);
$t16 = __loadI64($l3 + 8);
$l13 = $t16;
__storeI64($l3 + 8, 0);
__storeI64($l8 + 32, $l13);
$t17 = __loadI64($l3 + 16);
$l13 = $t17;
__storeI64($l3 + 16, 0);
__storeI64($l8 + 40, $l13);
__storeI64($l2 + 8, 0);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 24, 0);
__storeI32($l8 + 68, $l6);
__storeI32($l8 + 64, $l12);
__storeI32($l8 + 60, $l9);
__storeI64($l8 + 52, $l11);
__storeI32($l8 + 48, $l7);
$t18 = __loadI64($l0 + 8);
__storeI64($l0 + 8, __add64($t18, 1));
$l4 = __add64($l4, -1);
$l5 = ($l5 + 56) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
}
}
