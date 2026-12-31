<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1412 {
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
$l2 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 80, 0);
__storeI64($l2 + 72, 1);
__storeI32($l2 + 68, 0);
__storeI32($l2 + 64, 301644);
do {
do {
$t0 = F210::run($l1, ($l2 + 64) & 0xFFFFFFFF);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
F687::run($l0, $l1, 44);
break 2;
} while (false);
F687::run(($l2 + 136) & 0xFFFFFFFF, $l1, 47);
$t2 = __loadI32($l2 + 136);
$l3 = $t2;
do {
do {
$t3 = __loadI64($l2 + 144);
$l4 = $t3;
$t4 = ($l4 === 0);
if ($t4) { break 1; }
F64::run(($l2 + 112) & 0xFFFFFFFF, $l3);
$l5 = 0;
$t5 = __loadI64($l2 + 128);
$l6 = $t5;
$t6 = __loadI32($l2 + 112);
$l7 = $t6;
$t7 = __loadI64($l2 + 120);
$l8 = $t7;
$l1 = 0;
$l9 = 0;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l8 === $l9);
if ($t8) { break 2; }
$l11 = ($l7 + $l1) & 0xFFFFFFFF;
$t9 = __loadI64($l11 + 16);
__storeI64($l2 + 104, $t9);
$t10 = __loadI64($l11 + 8);
__storeI64($l2 + 96, $t10);
$t11 = __loadI64($l11);
__storeI64($l2 + 88, $t11);
do {
$t12 = ($l6 !== 0);
if ($t12) { break 1; }
do {
$t13 = __loadI64($l2 + 104);
$l12 = $t13;
$t14 = ($l12 > 0);
if ($t14) { break 1; }
$t15 = ($l12 !== -5764607523034234880);
if ($t15) { break 2; }
} while (false);
F179::run(($l2 + 88) & 0xFFFFFFFF);
} while (false);
do {
$t16 = __ltu64($l9, $l10);
if ($t16) { break 1; }
F68::run(($l2 + 24) & 0xFFFFFFFF, $l5, $l9, $l10, 24, 2464895189);
$t17 = __loadI32($l2 + 24);
$l5 = $t17;
$t18 = __loadI64($l2 + 32);
$l10 = $t18;
} while (false);
$l11 = ($l5 + $l1) & 0xFFFFFFFF;
$t19 = __loadI64($l2 + 104);
__storeI64($l11 + 16, $t19);
$t20 = __loadI64($l2 + 96);
__storeI64($l11 + 8, $t20);
$t21 = __loadI64($l2 + 88);
__storeI64($l11, $t21);
$l9 = __add64($l9, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t22 = __loadI64(0 + 437080);
$l9 = $t22;
$l12 = $l9 & 4294967295;
__storeI64(0 + 437080, ((($l12 === 4294967295)) ? 4294967295 : (__add64($l12, 1))) | ($l9 & -4294967296));
F69::run($l7, ($l7) ? ((($l6 === 0)) ? $l8 : 0) : $l8, $l6);
__storeI6432(0 + 437080, $l9);
do {
$t23 = ($l4 === 1);
if ($t23) { break 1; }
$t24 = __loadI64((($l3 + 40) & 0xFFFFFFFF));
$l9 = $t24;
__storeI64($l2 + 56, $l9);
$t25 = __loadI64((($l3 + 32) & 0xFFFFFFFF));
__storeI64($l2 + 48, $t25);
$t26 = __loadI64((($l3 + 24) & 0xFFFFFFFF));
__storeI64($l2 + 40, $t26);
do {
do {
$t27 = ($l9 > 0);
if ($t27) { break 1; }
$t28 = ($l9 !== -5764607523034234880);
if ($t28) { break 2; }
} while (false);
F179::run(($l2 + 40) & 0xFFFFFFFF);
} while (false);
$t29 = __loadI64($l2 + 152);
F69::run($l3, $l4, $t29);
do {
$t30 = __ltu64($l8, $l10);
if ($t30) { break 1; }
F68::run(($l2 + 8) & 0xFFFFFFFF, $l5, $l8, $l10, 24, 2464895189);
$t31 = __loadI32($l2 + 8);
$l5 = $t31;
$t32 = __loadI64($l2 + 16);
$l10 = $t32;
} while (false);
$l1 = ($l5 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t33 = __loadI64($l2 + 56);
__storeI64($l1 + 16, $t33);
$t34 = __loadI64($l2 + 48);
__storeI64($l1 + 8, $t34);
$t35 = __loadI64($l2 + 40);
__storeI64($l1, $t35);
$l8 = __add64($l8, 1);
break 3;
} while (false);
$t36 = __loadI64($l2 + 152);
F69::run($l3, 1, $t36);
break 2;
} while (false);
$l8 = 0;
$t37 = __loadI64($l2 + 152);
F69::run($l3, 0, $t37);
$l5 = 0;
$l10 = 0;
} while (false);
__storeI64($l0 + 16, $l10);
__storeI64($l0 + 8, $l8);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l5);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 160) & 0xFFFFFFFF;
}
}
