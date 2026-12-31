<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1106 {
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
$l14 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 1;
do {
do {
$t0 = __loadI64((($l1 + 3228) & 0xFFFFFFFF));
$t1 = __loadI32((($l1 + 3236) & 0xFFFFFFFF));
$t2 = F1105::run($t0, $t1, $l2);
$l5 = $t2;
$t3 = (($l5 & 255) !== 1);
if ($t3) { break 1; }
F68::run($l3, 0, 0, 0, 4, 212958163);
$t4 = __loadI64($l3 + 8);
$l6 = $t4;
$t5 = __loadI32($l3);
$l7 = $t5;
__storeI6432($l7, __shru64($l5, 32));
break 2;
} while (false);
$t6 = __loadI64($l2 + 16);
$l4 = $t6;
$t7 = __loadI64($l2 + 8);
$l8 = (int)(($l4 < -6917529027641081856));
$l9 = ($l8) ? ((__shru64($l4, 56)) & 31) : $t7;
$l10 = ($l9 & 0xFFFFFFFF);
$t8 = __loadI32($l2);
$l11 = ($l8) ? $l2 : $t8;
$t9 = __loadI64($l1 + 3008);
$l12 = $t9;
$l6 = 0;
$l7 = 0;
$l13 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ((($l4 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = ($l12 === $l4);
if ($t10) { break 2; }
do {
do {
$t11 = __loadI32($l1 + 3000);
$l8 = ($t11 + $l2) & 0xFFFFFFFF;
$t12 = __loadI64((($l8 + 16) & 0xFFFFFFFF));
$l5 = $t12;
$t13 = __loadI64((($l8 + 8) & 0xFFFFFFFF));
$l14 = (int)(($l5 < -6917529027641081856));
$t14 = ((($l14) ? ((__shru64($l5, 56)) & 31) : $t13) !== $l9);
if ($t14) { break 1; }
$t15 = ($l9 === 0);
if ($t15) { break 2; }
$t16 = __loadI32($l8);
$t17 = F20::run(($l14) ? $l8 : $t16, $l11, $l10);
$t18 = ($t17 === 0);
if ($t18) { break 2; }
} while (false);
$l4 = __add64($l4, 1);
$l2 = ($l2 + 32) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l4 = __add64($l4, 1);
$t19 = __loadI32($l8 + 24);
$l2 = $t19;
do {
$t20 = __ltu64($l13, $l6);
if ($t20) { break 1; }
F68::run(($l3 + 32) & 0xFFFFFFFF, $l7, $l13, $l6, 4, 212958163);
$t21 = __loadI32($l3 + 32);
$l7 = $t21;
$t22 = __loadI64($l3 + 40);
$l6 = $t22;
} while (false);
__storeI32((($l7 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
$l13 = __add64($l13, 1);
continue 2;
} while (false);
break;
}
do {
$t23 = ($l13 === 0);
if ($t23) { break 1; }
$l4 = $l13;
break 2;
} while (false);
do {
$t24 = ($l6 !== 0);
if ($t24) { break 1; }
F68::run(($l3 + 16) & 0xFFFFFFFF, $l7, 0, 0, 4, 212958163);
$t25 = __loadI32($l3 + 16);
$l7 = $t25;
$t26 = __loadI64($l3 + 24);
$l6 = $t26;
} while (false);
__storeI32($l7, 0);
$l4 = 1;
} while (false);
__storeI64($l0 + 16, $l6);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l7);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
