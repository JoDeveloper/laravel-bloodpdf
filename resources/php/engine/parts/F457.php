<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F457 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l6 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = __loadI64($l1 + 16);
$l7 = $t0;
$t1 = __loadI64($l1 + 8);
$l8 = (int)(($l7 < -6917529027641081856));
$l9 = ($l8) ? ((__shru64($l7, 56)) & 31) : $t1;
$l10 = ($l9 & 0xFFFFFFFF);
$t2 = __loadI32($l1);
$l11 = ($l8) ? $l1 : $t2;
$l12 = 0;
$t3 = __loadI64($l0 + 8);
$l13 = $t3;
$l7 = $l13;
$t4 = __loadI32($l0);
$l14 = $t4;
$l8 = $l14;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l7 === 0);
if ($t5) { break 2; }
do {
do {
$t6 = __loadI64((($l8 + 16) & 0xFFFFFFFF));
$l15 = $t6;
$t7 = __loadI64((($l8 + 8) & 0xFFFFFFFF));
$l16 = (int)(($l15 < -6917529027641081856));
$t8 = ((($l16) ? ((__shru64($l15, 56)) & 31) : $t7) !== $l9);
if ($t8) { break 1; }
$t9 = ($l9 === 0);
if ($t9) { break 2; }
$t10 = __loadI32($l8);
$t11 = F20::run(($l16) ? $l8 : $t10, $l11, $l10);
$t12 = ($t11 === 0);
if ($t12) { break 2; }
} while (false);
$l7 = __add64($l7, -1);
$l8 = ($l8 + 48) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t13 = __loadI64($l0 + 16);
$t14 = ($t13 !== 0);
if ($t14) { break 1; }
__storeI64($l6 + 72, 0);
__storeI64($l6 + 88, 0);
__storeI64($l6 + 80, $l13);
__storeI32($l6 + 72, $l14);
F969::run(($l6 + 72) & 0xFFFFFFFF, $l13, $l13);
$t15 = __loadI32($l6 + 72);
$l14 = $t15;
__storeI32($l0, $l14);
$t16 = __loadI64($l6 + 80);
__storeI64($l0 + 8, $t16);
$t17 = __loadI64($l6 + 88);
__storeI64($l0 + 16, $t17);
} while (false);
do {
$l8 = ($l14 + (__mul32($l12, 48))) & 0xFFFFFFFF;
$t18 = __loadI64($l8 + 40);
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F61::run(($l8 + 24) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 40, $l5);
__storeI64($l8 + 32, $l4);
__storeI32($l8 + 28, $l3);
__storeI32($l8 + 24, $l2);
break 2;
} while (false);
$t20 = __loadI64($l1 + 16);
$l7 = $t20;
__storeI64($l6 + 40, $l7);
$t21 = __loadI64($l1 + 8);
__storeI64($l6 + 32, $t21);
$t22 = __loadI64($l1);
__storeI64($l6 + 24, $t22);
do {
do {
$t23 = ($l7 > 0);
if ($t23) { break 1; }
$t24 = ($l7 !== -5764607523034234880);
if ($t24) { break 2; }
} while (false);
F179::run(($l6 + 24) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 64, $l5);
__storeI64($l6 + 56, $l4);
__storeI32($l6 + 52, $l3);
__storeI32($l6 + 48, $l2);
do {
$t25 = __loadI64($l0 + 16);
$l7 = $t25;
$t26 = __ltu64($l13, $l7);
if ($t26) { break 1; }
F68::run(($l6 + 8) & 0xFFFFFFFF, $l14, $l13, $l7, 48, 2648196095);
$t27 = __loadI32($l6 + 8);
$l14 = $t27;
$t28 = __loadI64($l6 + 16);
$l7 = $t28;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l7);
__storeI32($l0, $l14);
} while (false);
__copy($__bloodpdfEngineM, ($l14 + (__mul32((($l13 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF, 48);
__storeI64($l0 + 8, __add64($l13, 1));
} while (false);
$__bloodpdfEngineG0 = ($l6 + 96) & 0xFFFFFFFF;
}
}
