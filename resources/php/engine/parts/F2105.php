<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2105 {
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
$l2 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 24) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 40);
$l3 = $t0;
__storeI64($l2 + 136, $l3);
$t1 = __loadI64($l2 + 32);
$l4 = $t1;
__storeI64($l2 + 128, $l4);
$t2 = __loadI32($l2 + 28);
__storeI32($l2 + 124, $t2);
$t3 = __loadI32($l2 + 24);
$l1 = $t3;
__storeI32($l2 + 120, $l1);
$l5 = (int)(($l3 < -6917529027641081856));
$l6 = ($l5) ? (($l2 + 120) & 0xFFFFFFFF) : $l1;
do {
do {
$l7 = ($l5) ? ((__shru64($l3, 56)) & 31) : $l4;
$t4 = (((int)(($l7 === 0))) === 0);
if ($t4) { break 1; }
$l8 = 0;
break 2;
} while (false);
$t5 = __loadI328U($l6);
$l8 = ((int)(($t5 === 43)));
} while (false);
$l9 = (__ltu64($l8, $l7)) ? $l7 : $l8;
$l1 = ($l6 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = $l8;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = $l4;
$t6 = ($l9 === $l10);
if ($t6) { break 2; }
$l4 = __add64($l10, 1);
$t7 = __loadI328U($l1);
$l5 = $t7;
$l11 = ($l1 + 1) & 0xFFFFFFFF;
$l1 = $l11;
$t8 = (((($l5 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t8) { continue 1; }
break;
}
$t9 = ($l10 === $l8);
if ($t9) { break 2; }
$t10 = (($l5 & 255) === 46);
if ($t10) { break 3; }
$l9 = $l10;
$l12 = $l10;
break 4;
} while (false);
$l12 = $l9;
$t11 = __ltu64($l8, $l7);
if ($t11) { break 3; }
} while (false);
$l4 = 0;
$l1 = 0;
$l5 = 1097374;
do {
$t12 = ($l3 < 1);
if ($t12) { break 1; }
F64::run(($l2 + 120) & 0xFFFFFFFF);
$l4 = 0;
} while (false);
$l10 = 0;
break 3;
} while (false);
$l12 = (__ltu64($l4, $l7)) ? $l7 : $l4;
$l9 = __add64($l10, 1);
$l4 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t13 = !__ltu64($l4, $l7);
if ($t13) { break 1; }
$t14 = __loadI328U($l11);
$t15 = (((($t14 + 4294967248) & 0xFFFFFFFF) & 255) <= 9);
if ($t15) { break 2; }
$l12 = $l4;
} while (false);
$l9 = (__ltu64($l9, $l12)) ? $l12 : $l10;
break 3;
} while (false);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 1;
}
} while (false);
F67::run($l2, ($l2 + 120) & 0xFFFFFFFF, $l8, $l9);
$t16 = __loadI64($l2 + 16);
__storeI64($l2 + 112, $t16);
$t17 = __loadI64($l2 + 8);
__storeI64($l2 + 104, $t17);
$t18 = __loadI64($l2);
__storeI64($l2 + 96, $t18);
do {
do {
do {
do {
$t19 = !__ltu64($l12, $l7);
if ($t19) { break 1; }
$t20 = __loadI328U((($l6 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = $t20;
do {
$t21 = ($l3 < 1);
if ($t21) { break 1; }
F64::run(($l2 + 120) & 0xFFFFFFFF);
} while (false);
$t22 = (($l1 & 255) === 37);
if ($t22) { break 2; }
break 3;
} while (false);
$t23 = ($l3 < 1);
if ($t23) { break 2; }
F64::run(($l2 + 120) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l2 + 76, 0);
__storeI32($l2 + 72, 1097374);
__storeI64($l2 + 84, 0);
__storeI32($l2 + 92, 0);
F193::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF);
do {
$t24 = __loadI64($l2 + 112);
$t25 = ($t24 < 1);
if ($t25) { break 1; }
F64::run(($l2 + 96) & 0xFFFFFFFF);
} while (false);
F188::run(($l2 + 72) & 0xFFFFFFFF, 1090108, 1, 1807571641);
$l5 = ($l2 + 72) & 0xFFFFFFFF;
$t26 = __loadI64($l2 + 88);
$l10 = $t26;
$t27 = __loadI64($l2 + 80);
$l4 = $t27;
$t28 = __loadI32($l2 + 76);
$l1 = $t28;
break 2;
} while (false);
__storeI64($l2 + 52, 0);
__storeI32($l2 + 48, 1097374);
__storeI64($l2 + 60, 0);
__storeI32($l2 + 68, 0);
F193::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF);
do {
$t29 = __loadI64($l2 + 112);
$t30 = ($t29 < 1);
if ($t30) { break 1; }
F64::run(($l2 + 96) & 0xFFFFFFFF);
} while (false);
F188::run(($l2 + 48) & 0xFFFFFFFF, 1050208, 2, 1807571641);
$l5 = ($l2 + 48) & 0xFFFFFFFF;
$t31 = __loadI64($l2 + 64);
$l10 = $t31;
$t32 = __loadI64($l2 + 56);
$l4 = $t32;
$t33 = __loadI32($l2 + 52);
$l1 = $t33;
} while (false);
$t34 = __loadI32($l5);
$l5 = $t34;
} while (false);
__storeI32($l0, $l5);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l10);
$__bloodpdfEngineG0 = ($l2 + 144) & 0xFFFFFFFF;
}
}
