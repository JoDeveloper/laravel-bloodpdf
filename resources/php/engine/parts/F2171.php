<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2171 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 80, 0);
__storeI64($l5 + 72, 0);
__storeI64($l5 + 64, 0);
__storeI64($l5 + 56, 0);
F1857::run(($l5 + 56) & 0xFFFFFFFF, $l1, $l2, $l3);
do {
do {
$t0 = __loadI328U($l5 + 56);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadI64($l4 + 16);
$l6 = $t2;
__storeI64($l5 + 152, $l6);
$t3 = __loadI64($l4 + 8);
__storeI64($l5 + 144, $t3);
$t4 = __loadI64($l4);
__storeI64($l5 + 136, $t4);
do {
$t5 = ($l6 > 0);
if ($t5) { break 1; }
$t6 = ($l6 !== -5764607523034234880);
if ($t6) { break 3; }
} while (false);
F73::run(($l5 + 136) & 0xFFFFFFFF);
break 2;
} while (false);
$t7 = __loadI64($l5 + 80);
__storeI64($l5 + 152, $t7);
$t8 = __loadI64($l5 + 72);
__storeI64($l5 + 144, $t8);
$t9 = __loadI64($l5 + 64);
__storeI64($l5 + 136, $t9);
} while (false);
$t10 = __loadI64($l5 + 152);
__storeI64($l5 + 128, $t10);
$t11 = __loadI64($l5 + 144);
__storeI64($l5 + 120, $t11);
$t12 = __loadI64($l5 + 136);
__storeI64($l5 + 112, $t12);
F65::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 112) & 0xFFFFFFFF);
$t13 = __loadI64($l5 + 48);
$l6 = $t13;
__storeI64($l5 + 104, $l6);
$t14 = __loadI64($l5 + 40);
__storeI64($l5 + 96, $t14);
$t15 = __loadI64($l5 + 32);
__storeI64($l5 + 88, $t15);
do {
$t16 = __loadI64($l5 + 128);
$t17 = ($t16 < 1);
if ($t17) { break 1; }
F64::run(($l5 + 112) & 0xFFFFFFFF);
} while (false);
F1701::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 88) & 0xFFFFFFFF);
$t18 = __loadI64($l5 + 24);
$l7 = $t18;
$t19 = __loadI64($l5 + 16);
$l8 = $t19;
$t20 = __loadI32($l5 + 8);
$l4 = $t20;
do {
$t21 = ($l6 < 1);
if ($t21) { break 1; }
F64::run(($l5 + 88) & 0xFFFFFFFF);
} while (false);
__storeI32($l0, $l4);
__storeI64($l0 + 8, $l8);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l5 + 160) & 0xFFFFFFFF;
}
}
