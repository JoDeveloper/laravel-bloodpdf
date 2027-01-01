<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2137 {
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
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = F2135::run($l1);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
F970::run($l0, $l1, 44);
break 2;
} while (false);
__storeI64($l2 + 120, 0);
__storeI64($l2 + 112, 0);
__storeI64($l2 + 104, 0);
F970::run(($l2 + 80) & 0xFFFFFFFF, $l1, 47);
$t2 = __loadI32($l2 + 80);
$l3 = $t2;
do {
do {
$t3 = __loadI64($l2 + 88);
$l4 = $t3;
$t4 = ($l4 === 0);
if ($t4) { break 1; }
F879::run(($l2 + 56) & 0xFFFFFFFF, $l3);
$t5 = __loadI64($l2 + 64);
$l5 = $t5;
$l6 = $l5;
$t6 = __loadI32($l2 + 56);
$l7 = $t6;
$l1 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l6 === 0);
if ($t7) { break 2; }
$t8 = __loadI64($l1 + 16);
__storeI64($l2 + 48, $t8);
$t9 = __loadI64($l1 + 8);
__storeI64($l2 + 40, $t9);
$t10 = __loadI64($l1);
__storeI64($l2 + 32, $t10);
$t11 = F74::run(($l2 + 104) & 0xFFFFFFFF, 24, 2464895189);
$l8 = $t11;
$t12 = __loadI64($l2 + 48);
__storeI64($l8 + 16, $t12);
$t13 = __loadI64($l2 + 40);
__storeI64($l8 + 8, $t13);
$t14 = __loadI64($l2 + 32);
__storeI64($l8, $t14);
$l6 = __add64($l6, -1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t15 = __loadI64(0 + 1298136);
$l6 = $t15;
$l9 = $l6 & 4294967295;
__storeI64(0 + 1298136, ((($l9 === 4294967295)) ? 4294967295 : (__add64($l9, 1))) | ($l6 & -4294967296));
$t16 = __loadI64($l2 + 72);
$l9 = $t16;
F347::run($l7, ($l7) ? ((($l9 === 0)) ? $l5 : 0) : $l5, $l9);
__storeI6432(0 + 1298136, $l6);
do {
$t17 = ($l4 === 1);
if ($t17) { break 1; }
$t18 = __loadI64((($l3 + 40) & 0xFFFFFFFF));
$l6 = $t18;
__storeI64($l2 + 24, $l6);
$t19 = __loadI64((($l3 + 32) & 0xFFFFFFFF));
__storeI64($l2 + 16, $t19);
$t20 = __loadI64((($l3 + 24) & 0xFFFFFFFF));
__storeI64($l2 + 8, $t20);
do {
do {
$t21 = ($l6 > 0);
if ($t21) { break 1; }
$t22 = ($l6 !== -5764607523034234880);
if ($t22) { break 2; }
} while (false);
F73::run(($l2 + 8) & 0xFFFFFFFF);
} while (false);
$t23 = __loadI64($l2 + 96);
F347::run($l3, $l4, $t23);
$t24 = F74::run(($l2 + 104) & 0xFFFFFFFF, 24, 2464895189);
$l1 = $t24;
$t25 = __loadI64($l2 + 24);
__storeI64($l1 + 16, $t25);
$t26 = __loadI64($l2 + 16);
__storeI64($l1 + 8, $t26);
$t27 = __loadI64($l2 + 8);
__storeI64($l1, $t27);
break 3;
} while (false);
$t28 = __loadI64($l2 + 96);
F347::run($l3, 1, $t28);
break 2;
} while (false);
$t29 = __loadI64($l2 + 96);
F347::run($l3, 0, $t29);
} while (false);
$t30 = __loadI64($l2 + 120);
__storeI64($l0 + 16, $t30);
$t31 = __loadI64($l2 + 112);
__storeI64($l0 + 8, $t31);
$t32 = __loadI64($l2 + 104);
__storeI64($l0, $t32);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
}
}
