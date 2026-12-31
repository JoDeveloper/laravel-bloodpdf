<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F347 {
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
$l14 = 0;
$l2 = ($__bloodpdfEngineG0 - 1776) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI328U($l0);
$l3 = $t0;
$l4 = 0;
__storeI328($l0, 0);
do {
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$l5 = ($l0 + 1736) & 0xFFFFFFFF;
$l6 = ($l0 + 1) & 0xFFFFFFFF;
$t2 = __loadI64($l0 + 1752);
$l7 = $t2;
$t3 = __loadI64($l0 + 1744);
$l8 = $t3;
$t4 = __loadI32($l0 + 1736);
$l9 = $t4;
$t5 = __loadI64($l1 + 8);
$l10 = $t5;
$l11 = __mul32((($l10 & 0xFFFFFFFF)), 24);
$t6 = __loadI64($l1 + 16);
$l12 = $t6;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l8 === $l13);
if ($t7) { break 2; }
$l3 = ($l9 + $l4) & 0xFFFFFFFF;
$t8 = __loadI64($l3 + 16);
__storeI64($l2 + 1768, $t8);
$t9 = __loadI64($l3 + 8);
__storeI64($l2 + 1760, $t9);
$t10 = __loadI64($l3);
__storeI64($l2 + 1752, $t10);
do {
$t11 = ($l7 !== 0);
if ($t11) { break 1; }
do {
$t12 = __loadI64($l2 + 1768);
$l14 = $t12;
$t13 = ($l14 > 0);
if ($t13) { break 1; }
$t14 = ($l14 !== -5764607523034234880);
if ($t14) { break 2; }
} while (false);
F179::run(($l2 + 1752) & 0xFFFFFFFF);
} while (false);
$t15 = __loadI32($l1);
$l3 = $t15;
do {
$l14 = __add64($l10, $l13);
$t16 = __ltu64($l14, $l12);
if ($t16) { break 1; }
F68::run($l2, $l3, $l14, $l12, 24, 501931381);
$t17 = __loadI32($l2);
$l3 = $t17;
$t18 = __loadI64($l2 + 8);
$l12 = $t18;
__storeI64($l1, 0);
__storeI64($l1 + 16, $l12);
__storeI32($l1, $l3);
} while (false);
$l3 = ((($l3 + $l11) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF;
$t19 = __loadI64($l2 + 1768);
__storeI64($l3 + 16, $t19);
$t20 = __loadI64($l2 + 1760);
__storeI64($l3 + 8, $t20);
$t21 = __loadI64($l2 + 1752);
__storeI64($l3, $t21);
__storeI64($l1 + 8, __add64($l14, 1));
$l13 = __add64($l13, 1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t22 = __loadI64(0 + 437080);
$l13 = $t22;
$l14 = $l13 & 4294967295;
__storeI64(0 + 437080, ((($l14 === 4294967295)) ? 4294967295 : (__add64($l14, 1))) | ($l13 & -4294967296));
F69::run($l9, ($l9) ? ((($l7 === 0)) ? $l8 : 0) : $l8, $l7);
__storeI6432(0 + 437080, $l13);
__copy($__bloodpdfEngineM, ($l2 + 24) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, 1728);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l6, ($l2 + 17) & 0xFFFFFFFF, 1735);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 1776) & 0xFFFFFFFF;
}
}
