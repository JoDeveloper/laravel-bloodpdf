<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1745 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l10 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = __add64($l1, 1);
$l12 = ($l0 + 4294967272) & 0xFFFFFFFF;
$l13 = $l3 & 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l11 = __add64($l11, -1);
$t0 = (((int)(($l11 === 0))) === 0);
if ($t0) { break 1; }
$l13 = 2;
break 3;
} while (false);
$l12 = ($l12 + 24) & 0xFFFFFFFF;
$t1 = F302::run($l12, $l2);
$t2 = (($t1 & 1) === 0);
if ($t2) { continue 1; }
break;
}
__storeI64($l10 + 120, 0);
__storeI64($l10 + 112, 0);
__storeI64($l10 + 104, 0);
$l14 = ($l9 + 1) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l1 === 0);
if ($t3) { break 2; }
do {
do {
$t4 = F302::run($l0, $l2);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
$t6 = __loadI32($l10 + 104);
$l9 = $t6;
$t7 = __loadI64($l10 + 112);
$l11 = $t7;
F642::run(($l10 + 32) & 0xFFFFFFFF, (($l11 === 0)) ? 1298624 : $l9, $l11);
$t8 = __loadI64($l10 + 48);
__storeI64($l10 + 96, $t8);
$t9 = __loadI64($l10 + 40);
__storeI64($l10 + 88, $t9);
$t10 = __loadI64($l10 + 32);
__storeI64($l10 + 80, $t10);
$t11 = F1744::run(($l10 + 80) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l8, $l14);
$l12 = $t11;
do {
$t12 = __loadI64($l10 + 96);
$t13 = ($t12 < 1);
if ($t13) { break 1; }
F64::run(($l10 + 80) & 0xFFFFFFFF);
} while (false);
$t14 = __loadI64($l10 + 120);
$l11 = $t14;
do {
$t15 = ($l3 ^ $l12) & 1;
if ($t15) { break 1; }
$t16 = ($l11 === 0);
if ($t16) { break 6; }
F85::run($l9);
break 6;
} while (false);
do {
$t17 = ($l11 === 0);
if ($t17) { break 1; }
F85::run($l9);
} while (false);
__storeI64($l10 + 120, 0);
__storeI64($l10 + 112, 0);
__storeI64($l10 + 104, 0);
break 2;
} while (false);
do {
$t18 = __loadI64($l10 + 112);
$t19 = ($t18 === 0);
if ($t19) { break 1; }
F99::run(($l10 + 104) & 0xFFFFFFFF, 32);
} while (false);
$t20 = __loadI32($l0);
$t21 = __loadI64((($l0 + 16) & 0xFFFFFFFF));
$l11 = $t21;
$l12 = (int)(($l11 < -6917529027641081856));
$t22 = __loadI64((($l0 + 8) & 0xFFFFFFFF));
F98::run(($l10 + 104) & 0xFFFFFFFF, ($l12) ? $l0 : $t20, ($l12) ? ((__shru64($l11, 56)) & 31) : $t22);
} while (false);
$l1 = __add64($l1, -1);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t23 = __loadI32($l10 + 104);
$l0 = $t23;
$t24 = __loadI64($l10 + 112);
$l11 = $t24;
F642::run(($l10 + 8) & 0xFFFFFFFF, (($l11 === 0)) ? 1298624 : $l0, $l11);
$t25 = __loadI64($l10 + 24);
$l11 = $t25;
__storeI64($l10 + 72, $l11);
$t26 = __loadI64($l10 + 16);
__storeI64($l10 + 64, $t26);
$t27 = __loadI64($l10 + 8);
__storeI64($l10 + 56, $t27);
do {
$t28 = __loadI64($l10 + 120);
$t29 = ($t28 === 0);
if ($t29) { break 1; }
F85::run($l0);
} while (false);
$t30 = F1744::run(($l10 + 56) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l8, $l14);
$l0 = $t30;
do {
$t31 = ($l11 < 1);
if ($t31) { break 1; }
F64::run(($l10 + 56) & 0xFFFFFFFF);
} while (false);
$l13 = $l0 & 1;
} while (false);
$__bloodpdfEngineG0 = ($l10 + 128) & 0xFFFFFFFF;
return $l13;
}
}
