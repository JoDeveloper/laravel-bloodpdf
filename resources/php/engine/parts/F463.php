<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F463 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = ($l0 + 24) & 0xFFFFFFFF;
do {
$t0 = __loadI328U($l1 + 273);
$l5 = $t0;
$t1 = (((($l5 + 4294967295) & 0xFFFFFFFF) & 255) > 2);
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 8);
$l6 = $t2;
$t3 = ($l6 === 0);
if ($t3) { break 1; }
__storeI64($l3 + 64, 0);
__storeI64($l3 + 56, 106);
__storeI32($l3 + 52, 0);
__storeI32($l3 + 48, 305696);
F316::run(($l3 + 48) & 0xFFFFFFFF, $l6);
$t4 = __loadI64($l3 + 56);
$l6 = $t4;
do {
do {
$t5 = __loadI64($l3 + 64);
$l7 = $t5;
$t6 = ($l7 < 1);
if ($t6) { break 1; }
$l8 = __add64($l6, 15);
$t7 = __ltu64($l7, $l8);
if ($t7) { break 1; }
$t8 = __loadI32($l3 + 48);
$l9 = ($t8 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t9 = __loadI64(0 + 302229);
__storeI64($l9, $t9);
$t10 = __loadI64(0 + 302236);
__storeI64($l9 + 7, $t10);
__storeI64($l3 + 56, $l8);
break 2;
} while (false);
__storeI64($l3 + 88, $l7);
__storeI64($l3 + 80, $l6);
$t11 = __loadI64($l3 + 48);
__storeI64($l3 + 72, $t11);
F301::run(($l3 + 24) & 0xFFFFFFFF, (($l3 + 72) & 0xFFFFFFFF), 302229, 15, 3635275457);
$t12 = __loadI64($l3 + 40);
__storeI64($l3 + 64, $t12);
$t13 = __loadI64($l3 + 32);
__storeI64($l3 + 56, $t13);
$t14 = __loadI64($l3 + 24);
__storeI64($l3 + 48, $t14);
} while (false);
$t15 = __loadI32($l2);
$l9 = $t15;
do {
$t16 = __loadI64($l2 + 8);
$l6 = $t16;
$t17 = __loadI64($l2 + 16);
$l7 = $t17;
$t18 = __ltu64($l6, $l7);
if ($t18) { break 1; }
F68::run(($l3 + 8) & 0xFFFFFFFF, $l9, $l6, $l7, 24, 3635275457);
$t19 = __loadI32($l3 + 8);
$l9 = $t19;
$t20 = __loadI64($l3 + 16);
$l7 = $t20;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l7);
__storeI32($l2, $l9);
} while (false);
__storeI64($l2 + 8, __add64($l6, 1));
$l2 = ($l9 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t21 = __loadI64($l3 + 64);
__storeI64($l2 + 16, $t21);
$t22 = __loadI64($l3 + 56);
__storeI64($l2 + 8, $t22);
$t23 = __loadI64($l3 + 48);
__storeI64($l2, $t23);
} while (false);
$l2 = ($l0 + 48) & 0xFFFFFFFF;
$t24 = __loadI64($l1 + 40);
__storeI64($l4 + 16, $t24);
$t25 = __loadI64($l1 + 16);
__storeI64($l0 + 16, $t25);
$t26 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t26);
$t27 = __loadI64($l1);
__storeI64($l0, $t27);
__storeI64($l1, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1 + 16, 0);
$t28 = __loadI64($l1 + 24);
__storeI64($l4, $t28);
$t29 = __loadI64($l1 + 32);
__storeI64($l4 + 8, $t29);
do {
do {
$t30 = __loadI64($l0 + 40);
$l6 = $t30;
$t31 = ($l6 > 0);
if ($t31) { break 1; }
$t32 = ($l6 !== -5764607523034234880);
if ($t32) { break 2; }
} while (false);
F179::run($l4);
} while (false);
$t33 = __loadI64($l1 + 64);
__storeI64($l2 + 16, $t33);
$t34 = __loadI64($l1 + 56);
__storeI64($l2 + 8, $t34);
$t35 = __loadI64($l1 + 48);
__storeI64($l2, $t35);
do {
do {
$t36 = __loadI64($l0 + 64);
$l6 = $t36;
$t37 = ($l6 > 0);
if ($t37) { break 1; }
$t38 = ($l6 !== -5764607523034234880);
if ($t38) { break 2; }
} while (false);
F179::run($l2);
} while (false);
__storeI328($l0 + 72, $l5);
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
}
}
