<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1375 {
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
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l0 + 8);
$l3 = $t0;
$l4 = __mul32((($l3 & 0xFFFFFFFF)), 80);
$t1 = __loadI64($l0 + 16);
$l5 = $t1;
$l6 = ((($l2 + 24) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$t2 = __loadI64($l1 + 88);
$l7 = $t2;
$l8 = 0;
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l7 === 0);
if ($t3) { break 2; }
$t4 = __loadI32($l1 + 80);
__copy($__bloodpdfEngineM, ($l2 + 24) & 0xFFFFFFFF, ($t4 + $l8) & 0xFFFFFFFF, 56);
F1614::run(($l2 + 24) & 0xFFFFFFFF);
$t5 = __loadI328U($l2 + 72);
$l10 = $t5;
$l11 = ($l10) ? 4 : 2;
$l12 = 0;
$l13 = ($l10) ? 6 : 0;
do {
$t6 = __loadI328U($l1 + 136);
$l14 = $t6;
$t7 = $l14;
if ($t7) { break 1; }
$t8 = __loadI32($l1 + 132);
$l12 = $t8;
do {
$t9 = $l10;
if ($t9) { break 1; }
$l12 = ($l12) ? $l12 : 4294967295;
break 2;
} while (false);
$l12 = ($l12) ? ($l12 ^ 4294967295) : 0;
} while (false);
$l11 = ($l14) ? $l13 : $l11;
$t10 = __loadI32($l0);
$l10 = $t10;
$t11 = __loadI32($l1 + 128);
$l13 = $t11;
$t12 = __loadI32($l1 + 72);
$l14 = $t12;
$t13 = __loadI32($l1 + 68);
$l15 = $t13;
$t14 = __loadI32($l1 + 64);
$l16 = $t14;
do {
$t15 = __ltu64($l3, $l5);
if ($t15) { break 1; }
F68::run(($l2 + 8) & 0xFFFFFFFF, $l10, $l3, $l5, 80, 3650444213);
$t16 = __loadI32($l2 + 8);
$l10 = $t16;
$t17 = __loadI64($l2 + 16);
$l5 = $t17;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l5);
__storeI32($l0, $l10);
} while (false);
$l10 = ($l10 + $l4) & 0xFFFFFFFF;
$t18 = __loadI64($l2 + 40);
__storeI64($l10 + 16, $t18);
$t19 = __loadI64($l2 + 32);
__storeI64($l10 + 8, $t19);
$t20 = __loadI64($l2 + 24);
__storeI64($l10, $t20);
$t21 = __loadI64($l6);
$l17 = $t21;
__storeI64($l6, 0);
$t22 = __loadI64($l6 + 8);
$l18 = $t22;
__storeI64($l6 + 8, 0);
$t23 = __loadI64($l6 + 16);
$l19 = $t23;
__storeI64($l6 + 16, 0);
__storeI64((($l10 + 24) & 0xFFFFFFFF), $l17);
__storeI64((($l10 + 32) & 0xFFFFFFFF), $l18);
__storeI64((($l10 + 40) & 0xFFFFFFFF), $l19);
__storeI64($l2 + 24, 0);
__storeI64($l2 + 32, 0);
__storeI64($l2 + 40, 0);
__storeI328((($l10 + 72) & 0xFFFFFFFF), $l11);
__storeI32((($l10 + 68) & 0xFFFFFFFF), $l9);
__storeI32((($l10 + 64) & 0xFFFFFFFF), $l13);
__storeI32((($l10 + 60) & 0xFFFFFFFF), $l14);
__storeI32((($l10 + 56) & 0xFFFFFFFF), $l15);
__storeI32((($l10 + 52) & 0xFFFFFFFF), $l16);
__storeI32((($l10 + 48) & 0xFFFFFFFF), $l12);
$l3 = __add64($l3, 1);
__storeI64($l0 + 8, $l3);
$l7 = __add64($l7, -1);
$l8 = ($l8 + 56) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
}
}
