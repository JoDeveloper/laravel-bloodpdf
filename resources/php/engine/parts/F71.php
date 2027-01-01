<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F71 {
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
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI64($l1 + 16);
$l4 = $t0;
$t1 = __loadI64($l1 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t1;
$l7 = ($l6 & 0xFFFFFFFF);
$t2 = __loadI32($l1);
$l8 = ($l5) ? $l1 : $t2;
$l9 = 0;
$t3 = __loadI64($l0 + 8);
$l10 = $t3;
$l4 = $l10;
$t4 = __loadI32($l0);
$l11 = $t4;
$l5 = $l11;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l4 === 0);
if ($t5) { break 2; }
do {
do {
$t6 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l12 = $t6;
$t7 = __loadI64((($l5 + 8) & 0xFFFFFFFF));
$l13 = (int)(($l12 < -6917529027641081856));
$t8 = ((($l13) ? ((__shru64($l12, 56)) & 31) : $t7) !== $l6);
if ($t8) { break 1; }
$t9 = ($l6 === 0);
if ($t9) { break 2; }
$t10 = __loadI32($l5);
$t11 = F21::run(($l13) ? $l5 : $t10, $l8, $l7);
$t12 = ($t11 === 0);
if ($t12) { break 2; }
} while (false);
$l4 = __add64($l4, -1);
$l5 = ($l5 + 32) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t13 = __loadI64($l0 + 16);
$t14 = ($t13 !== 0);
if ($t14) { break 1; }
__storeI64($l3 + 56, 0);
__storeI64($l3 + 48, $l10);
__storeI32($l3 + 44, 0);
__storeI32($l3 + 40, $l11);
F72::run(($l3 + 40) & 0xFFFFFFFF, $l10, $l10);
$t15 = __loadI32($l3 + 40);
$l11 = $t15;
$t16 = __loadI64($l3 + 48);
$l4 = $t16;
$t17 = __loadI64($l3 + 56);
__storeI64($l0 + 16, $t17);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l11);
} while (false);
__storeI32((((($l11 + (($l9 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF), $l2);
break 2;
} while (false);
$t18 = __loadI64($l1 + 16);
$l4 = $t18;
__storeI64($l3 + 24, $l4);
$t19 = __loadI64($l1 + 8);
__storeI64($l3 + 16, $t19);
$t20 = __loadI64($l1);
__storeI64($l3 + 8, $t20);
do {
do {
$t21 = ($l4 > 0);
if ($t21) { break 1; }
$t22 = ($l4 !== -5764607523034234880);
if ($t22) { break 2; }
} while (false);
F73::run(($l3 + 8) & 0xFFFFFFFF);
} while (false);
__storeI32($l3 + 32, $l2);
$t23 = F68::run($l0, 32, 3975276861);
$l5 = $t23;
$t24 = __loadI64($l3 + 32);
__storeI64($l5 + 24, $t24);
$t25 = __loadI64($l3 + 24);
__storeI64($l5 + 16, $t25);
$t26 = __loadI64($l3 + 16);
__storeI64($l5 + 8, $t26);
$t27 = __loadI64($l3 + 8);
__storeI64($l5, $t27);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}
