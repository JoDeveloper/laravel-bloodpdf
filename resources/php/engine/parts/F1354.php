<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1354 {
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
$l14 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 1904) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F670::run(($l2 + 1624) & 0xFFFFFFFF, $l1);
$l3 = 0;
$l4 = 26;
$t0 = __loadI64($l2 + 1776);
$l5 = $t0;
$l6 = 0;
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l5 === $l7);
if ($t1) { break 2; }
do {
do {
$t2 = __loadI32($l2 + 1768);
$t3 = __loadI328U((($t2 + $l4) & 0xFFFFFFFF));
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
F816::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 1624) & 0xFFFFFFFF, $l6);
$t5 = __loadI64($l2 + 72);
$l8 = $t5;
__storeI64($l2 + 1616, $l8);
$t6 = __loadI64($l2 + 64);
__storeI64($l2 + 1608, $t6);
$t7 = __loadI64($l2 + 56);
__storeI64($l2 + 1600, $t7);
F1706::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 1600) & 0xFFFFFFFF);
__storeI32($l2 + 84, 0);
$t8 = __loadI64($l2 + 48);
$l9 = $t8;
__storeI64($l2 + 96, $l9);
$t9 = __loadI64($l2 + 40);
$l10 = $t9;
__storeI64($l2 + 88, $l10);
$t10 = __loadI32($l2 + 32);
$l11 = $t10;
__storeI32($l2 + 80, $l11);
do {
$t11 = ($l8 < 1);
if ($t11) { break 1; }
F64::run(($l2 + 1600) & 0xFFFFFFFF);
} while (false);
$l12 = 0;
do {
$l13 = (int)(($l9 < -6917529027641081856));
$t12 = ((($l13) ? ((__shru64($l9, 56)) & 31) : $l10) !== 3);
if ($t12) { break 1; }
$t13 = F21::run(($l13) ? (($l2 + 80) & 0xFFFFFFFF) : $l11, 1056717, 3);
$l12 = (int)(($t13 === 0));
} while (false);
do {
$t14 = ($l9 < 1);
if ($t14) { break 1; }
F64::run(($l2 + 80) & 0xFFFFFFFF);
} while (false);
$t15 = $l12;
if ($t15) { break 2; }
} while (false);
$l7 = __add64($l7, 1);
$l4 = ($l4 + 28) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
__storeI32($l2 + 1900, $l6);
F1706::run(($l2 + 8) & 0xFFFFFFFF, $l1);
__storeI32($l2 + 1580, 0);
$t16 = __loadI64($l2 + 24);
$l9 = $t16;
__storeI64($l2 + 1592, $l9);
$t17 = __loadI64($l2 + 16);
__storeI64($l2 + 1584, $t17);
$t18 = __loadI32($l2 + 8);
__storeI32($l2 + 1576, $t18);
$l7 = $l7 << (32 & 63);
$t19 = F344::run(($l2 + 1576) & 0xFFFFFFFF, 1227752);
$l4 = $t19;
do {
$t20 = ($l9 < 1);
if ($t20) { break 1; }
F64::run(($l2 + 1576) & 0xFFFFFFFF);
} while (false);
$l3 = $l7 | 1;
$t21 = (($l4 & 1) === 0);
if ($t21) { break 1; }
F1356::run(($l2 + 104) & 0xFFFFFFFF, ($l2 + 1624) & 0xFFFFFFFF, 0.0, 0.0);
$t22 = F1707::run(($l2 + 1624) & 0xFFFFFFFF, $l6, ($l2 + 104) & 0xFFFFFFFF, 1);
$l14 = $t22;
F341::run(($l2 + 104) & 0xFFFFFFFF);
__storeF64($l2 + 1888, $l14);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l2 + 1624) & 0xFFFFFFFF, 280);
__storeI64($l0 + 280, $l3);
$__bloodpdfEngineG0 = ($l2 + 1904) & 0xFFFFFFFF;
}
}
