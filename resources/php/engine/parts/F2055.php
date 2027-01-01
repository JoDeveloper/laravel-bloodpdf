<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2055 {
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
$l3 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = ($l2 <= 15);
if ($t0) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
F65::run(($l3 + 8) & 0xFFFFFFFF, $l1);
$t1 = __loadI64($l3 + 24);
$l4 = $t1;
__storeI64($l3 + 184, $l4);
$t2 = __loadI64($l3 + 16);
$l5 = $t2;
__storeI64($l3 + 176, $l5);
$t3 = __loadI64($l3 + 8);
__storeI64($l3 + 168, $t3);
do {
$t4 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5) !== 0);
if ($t4) { break 1; }
do {
$t5 = ($l4 < 1);
if ($t5) { break 1; }
F64::run(($l3 + 168) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
__storeI64($l3 + 160, 0);
__storeI64($l3 + 152, 0);
__storeI64($l3 + 144, 0);
F970::run(($l3 + 120) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF, 44);
do {
$t6 = ($l4 < 1);
if ($t6) { break 1; }
F64::run(($l3 + 168) & 0xFFFFFFFF);
} while (false);
$t7 = __loadI32($l3 + 120);
$l6 = $t7;
do {
$t8 = __loadI64($l3 + 128);
$l5 = $t8;
$t9 = ($l5 !== 0);
if ($t9) { break 1; }
$t10 = __loadI64($l3 + 136);
F347::run($l6, 0, $t10);
F2062::run(0, 0, 0);
__storeI328($l0, 0);
break 2;
} while (false);
$l1 = ($l2 + 1) & 0xFFFFFFFF;
$l7 = ($l3 + 40) & 0xFFFFFFFF;
$t11 = __loadI64($l3 + 136);
$l8 = $t11;
$l4 = $l5;
$l2 = $l6;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = ($l4 === 0);
if ($t12) { break 2; }
F1725::run(($l3 + 32) & 0xFFFFFFFF, $l2, $l1);
$t13 = __loadI328U($l3 + 32);
$t14 = ($t13 === 0);
if ($t14) { break 4; }
$t15 = __loadI328U($l3 + 116);
$t16 = $t15;
if ($t16) { break 3; }
$t17 = F74::run(($l3 + 144) & 0xFFFFFFFF, 80, 2577038087);
__copy($__bloodpdfEngineM, $t17, $l7, 80);
$l4 = __add64($l4, -1);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F347::run($l6, $l5, $l8);
__storeI328($l0, 1);
$t18 = __loadI64($l3 + 144);
__storeI64($l0 + 8, $t18);
$t19 = __loadI64($l3 + 152);
__storeI64($l0 + 16, $t19);
$t20 = __loadI64($l3 + 160);
__storeI64($l0 + 24, $t20);
break 3;
} while (false);
F2059::run($l7);
F347::run($l6, $l5, $l8);
$t21 = __loadI32($l3 + 144);
$t22 = __loadI64($l3 + 152);
$t23 = __loadI64($l3 + 160);
F2062::run($t21, $t22, $t23);
__storeI328($l0, 0);
break 2;
} while (false);
F347::run($l6, $l5, $l8);
$t24 = __loadI32($l3 + 144);
$t25 = __loadI64($l3 + 152);
$t26 = __loadI64($l3 + 160);
F2062::run($t24, $t25, $t26);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 192) & 0xFFFFFFFF;
}
}
