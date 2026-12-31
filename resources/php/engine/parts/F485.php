<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F485 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l7 = ($__bloodpdfEngineG0 - 2064) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F585::run(($l7 + 128) & 0xFFFFFFFF);
do {
$t0 = F428::run($l1);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 184);
$l8 = $t2;
__storeI64($l7 + 72, $l8);
$t3 = __loadI64($l1 + 176);
__storeI64($l7 + 64, $t3);
$t4 = __loadI64($l1 + 168);
__storeI64($l7 + 56, $t4);
do {
do {
$t5 = ($l8 > 0);
if ($t5) { break 1; }
$t6 = ($l8 !== -5764607523034234880);
if ($t6) { break 2; }
} while (false);
F179::run(($l7 + 56) & 0xFFFFFFFF);
} while (false);
$l9 = ($l7 + 1888) & 0xFFFFFFFF;
do {
$t7 = __loadI64($l7 + 1904);
$t8 = ($t7 < 1);
if ($t8) { break 1; }
F61::run($l9);
} while (false);
$t9 = __loadI64($l7 + 72);
__storeI64($l9 + 16, $t9);
$t10 = __loadI64($l7 + 64);
__storeI64($l9 + 8, $t10);
$t11 = __loadI64($l7 + 56);
__storeI64($l9, $t11);
$t12 = __loadI64($l1 + 192);
__storeI64($l7 + 32, $t12);
$t13 = __loadI64($l1 + 200);
__storeI64($l7 + 40, $t13);
$t14 = __loadI64($l1 + 208);
$l8 = $t14;
__storeI64($l7 + 48, $l8);
do {
do {
$t15 = ($l8 > 0);
if ($t15) { break 1; }
$t16 = ($l8 !== -5764607523034234880);
if ($t16) { break 2; }
} while (false);
F179::run(($l7 + 32) & 0xFFFFFFFF);
} while (false);
$l1 = ($l7 + 1912) & 0xFFFFFFFF;
do {
$t17 = __loadI64($l7 + 1928);
$t18 = ($t17 < 1);
if ($t18) { break 1; }
F61::run($l1);
} while (false);
$t19 = __loadI64($l7 + 48);
__storeI64($l1 + 16, $t19);
$t20 = __loadI64($l7 + 40);
__storeI64($l1 + 8, $t20);
$t21 = __loadI64($l7 + 32);
__storeI64($l1, $t21);
$t22 = __loadI64($l2);
__storeI64($l7 + 8, $t22);
$t23 = __loadI64($l2 + 8);
__storeI64($l7 + 16, $t23);
$t24 = __loadI64($l2 + 16);
$l8 = $t24;
__storeI64($l7 + 24, $l8);
do {
do {
$t25 = ($l8 > 0);
if ($t25) { break 1; }
$t26 = ($l8 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F179::run(($l7 + 8) & 0xFFFFFFFF);
} while (false);
$l1 = ($l7 + 1936) & 0xFFFFFFFF;
do {
$t27 = __loadI64($l7 + 1952);
$t28 = ($t27 < 1);
if ($t28) { break 1; }
F61::run($l1);
} while (false);
$t29 = __loadI64($l7 + 24);
__storeI64($l1 + 16, $t29);
$t30 = __loadI64($l7 + 16);
__storeI64($l1 + 8, $t30);
$t31 = __loadI64($l7 + 8);
__storeI64($l1, $t31);
F566::run(($l7 + 128) & 0xFFFFFFFF, $l3, $l4, 1, $l6);
__storeI64($l7 + 120, 0);
__storeI64($l7 + 112, 0);
__storeI64($l7 + 104, 0);
__storeI64($l7 + 80, 0);
__storeI64($l7 + 88, 0);
__storeI64($l7 + 96, 0);
F587::run(($l7 + 128) & 0xFFFFFFFF, 0, $l4, $l5, 0, ($l7 + 104) & 0xFFFFFFFF, ($l7 + 80) & 0xFFFFFFFF, $l6);
$t32 = __loadI32($l7 + 80);
$t33 = __loadI64($l7 + 88);
$t34 = __loadI64($l7 + 96);
F401::run($t32, $t33, $t34);
$t35 = __loadI32($l7 + 104);
$t36 = __loadI64($l7 + 112);
$t37 = __loadI64($l7 + 120);
F420::run($t35, $t36, $t37);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l7 + 128) & 0xFFFFFFFF, 1936);
$__bloodpdfEngineG0 = ($l7 + 2064) & 0xFFFFFFFF;
}
}
