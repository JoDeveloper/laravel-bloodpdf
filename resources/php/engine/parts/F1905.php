<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1905 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l5 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 140, 0);
__storeI32($l5 + 136, 1097345);
__storeI64($l5 + 148, 0);
$l6 = 0;
__storeI32($l5 + 156, 0);
__storeI64($l5 + 116, 0);
__storeI32($l5 + 112, 1097345);
__storeI64($l5 + 124, 0);
__storeI32($l5 + 132, 0);
$l7 = ($l1 + 1472) & 0xFFFFFFFF;
$l8 = ((($l5 + 32) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l9 = 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
do {
do {
do {
$t1 = __loadI328U($l2);
$t2 = $t1;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 9; } elseif ($t2 === 2) { break 9; } elseif ($t2 === 3) { break 3; } elseif ($t2 === 4) { break 9; } elseif ($t2 === 5) { break 1; } else { break 9; }
} while (false);
$l10 = ($l2 + 8) & 0xFFFFFFFF;
$t3 = __loadI328U((($l2 + 32) & 0xFFFFFFFF));
$l11 = $t3;
$l6 = $l6 & 1;
$t4 = ($l6 === 0);
if ($t4) { break 6; }
break 7;
} while (false);
$l10 = ($l2 + 8) & 0xFFFFFFFF;
$t5 = __loadI32($l10);
$t6 = __loadI64((($l2 + 24) & 0xFFFFFFFF));
$l12 = $t6;
$l11 = (int)(($l12 < -6917529027641081856));
$l10 = ($l11) ? $l10 : $t5;
$t7 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l12 = ($l11) ? ((__shru64($l12, 56)) & 31) : $t7;
$t8 = (($l6 & 1) === 0);
if ($t8) { break 4; }
F92::run(($l5 + 112) & 0xFFFFFFFF, $l10, $l12, 1581813555);
$l6 = 1;
break 7;
} while (false);
F673::run(($l5 + 32) & 0xFFFFFFFF, $l7, $l4, ($l2 + 8) & 0xFFFFFFFF);
$t9 = __loadI328U($l5 + 32);
$t10 = $t9;
if ($t10) { break 2; }
break 6;
} while (false);
__storeI328($l0 + 1, $l9);
$t11 = __loadI64($l5 + 136);
__storeI64($l0 + 8, $t11);
$t12 = __loadI64($l5 + 144);
__storeI64($l0 + 16, $t12);
$t13 = __loadI64($l5 + 152);
__storeI64($l0 + 24, $t13);
$t14 = __loadI64($l5 + 112);
__storeI64($l0 + 32, $t14);
$t15 = __loadI64($l5 + 120);
__storeI64($l0 + 40, $t15);
$t16 = __loadI64($l5 + 128);
__storeI64($l0 + 48, $t16);
__storeI328($l0, $l6 & 1);
$__bloodpdfEngineG0 = ($l5 + 160) & 0xFFFFFFFF;
return;
} while (false);
$t17 = __loadI64($l8 + 16);
$l12 = $t17;
__storeI64($l5 + 80, $l12);
$t18 = __loadI64($l8 + 8);
$l13 = $t18;
__storeI64($l5 + 72, $l13);
$t19 = __loadI64($l8);
$l14 = $t19;
__storeI64($l5 + 64, $l14);
$l10 = (int)(($l12 < -6917529027641081856));
$l12 = ($l10) ? ((__shru64($l12, 56)) & 31) : $l13;
$l10 = ($l10) ? (($l5 + 64) & 0xFFFFFFFF) : (($l14 & 0xFFFFFFFF));
do {
$t20 = $l6 & 1;
if ($t20) { break 1; }
F92::run(($l5 + 136) & 0xFFFFFFFF, $l10, $l12, 1581813555);
$l6 = 0;
$t21 = __loadI64($l5 + 80);
$t22 = ($t21 < 1);
if ($t22) { break 5; }
F64::run(($l5 + 64) & 0xFFFFFFFF);
break 5;
} while (false);
F92::run(($l5 + 112) & 0xFFFFFFFF, $l10, $l12, 1581813555);
$l6 = 1;
$t23 = __loadI64($l5 + 80);
$t24 = ($t23 < 1);
if ($t24) { break 4; }
F64::run(($l5 + 64) & 0xFFFFFFFF);
break 4;
} while (false);
F92::run(($l5 + 136) & 0xFFFFFFFF, $l10, $l12, 1581813555);
$l6 = 0;
break 3;
} while (false);
$t25 = __loadI64((($l2 + 24) & 0xFFFFFFFF));
$l12 = $t25;
$t26 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l15 = (int)(($l12 < -6917529027641081856));
$t27 = ((($l15) ? ((__shru64($l12, 56)) & 31) : $t26) !== 8);
if ($t27) { break 1; }
$t28 = __loadI32($l10);
$t29 = __loadI64((($l15) ? $l10 : $t28));
$t30 = ($t29 !== 7310590615319703398);
if ($t30) { break 1; }
$l6 = 1;
$l9 = $l11;
break 2;
} while (false);
$t31 = F1899::run($l1, $l10);
F748::run(($l5 + 8) & 0xFFFFFFFF, $l11, $t31);
$t32 = __loadI64($l5 + 24);
$l12 = $t32;
__storeI64($l5 + 104, $l12);
$t33 = __loadI64($l5 + 16);
$l13 = $t33;
__storeI64($l5 + 96, $l13);
$t34 = __loadI32($l5 + 12);
__storeI32($l5 + 92, $t34);
$t35 = __loadI32($l5 + 8);
$l10 = $t35;
__storeI32($l5 + 88, $l10);
$l11 = (int)(($l12 < -6917529027641081856));
$l12 = ($l11) ? ((__shru64($l12, 56)) & 31) : $l13;
$l10 = ($l11) ? (($l5 + 88) & 0xFFFFFFFF) : $l10;
do {
$t36 = ($l6 === 0);
if ($t36) { break 1; }
F92::run(($l5 + 112) & 0xFFFFFFFF, $l10, $l12, 1581813555);
$l6 = 1;
$t37 = __loadI64($l5 + 104);
$t38 = ($t37 < 1);
if ($t38) { break 2; }
F64::run(($l5 + 88) & 0xFFFFFFFF);
break 2;
} while (false);
F92::run(($l5 + 136) & 0xFFFFFFFF, $l10, $l12, 1581813555);
$l6 = 0;
$t39 = __loadI64($l5 + 104);
$t40 = ($t39 < 1);
if ($t40) { break 1; }
F64::run(($l5 + 88) & 0xFFFFFFFF);
} while (false);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 112) & 0xFFFFFFFF;
continue 1;
}
}
}
