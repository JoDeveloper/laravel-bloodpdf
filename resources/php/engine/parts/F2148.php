<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2148 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l7 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 88, 0);
__storeI64($l7 + 80, 0);
__storeI64($l7 + 72, 0);
__storeI64($l7 + 48, 0);
__storeI64($l7 + 56, 0);
__storeI64($l7 + 64, 0);
do {
$t0 = ($l4 === 0);
if ($t0) { break 1; }
$l8 = __add64($l2, 1);
$t1 = !__ltu64($l8, $l1);
if ($t1) { break 1; }
do {
$t2 = __loadI328U((($l0 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t3 = ($t2 === 125);
if ($t3) { break 1; }
$t4 = F2051::run($l0, $l1, $l8);
$l8 = $t4;
} while (false);
$t5 = !__ltu64($l8, $l1);
if ($t5) { break 1; }
$t6 = __loadI328U((($l0 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = ($t6 === 125);
if ($t7) { break 1; }
$l8 = __sub64($l1, $l2);
$l8 = (__ltu64(1541, $l8)) ? 256 : ((__divu(((($l8 & 0xFFFFFFFF)) & 65535), 6)));
$t8 = ($l8 === 0);
if ($t8) { break 1; }
$l4 = (__ltu64($l8, $l4)) ? $l8 : $l4;
F285::run(($l7 + 72) & 0xFFFFFFFF, $l4);
F1845::run(($l7 + 48) & 0xFFFFFFFF, $l4);
} while (false);
do {
do {
$t9 = F2090::run($l0, $l1, $l2, $l3, ($l7 + 72) & 0xFFFFFFFF, ($l7 + 48) & 0xFFFFFFFF, $l6);
$l1 = $t9;
$t10 = (((int)(($l1 === 0))) === 0);
if ($t10) { break 1; }
$t11 = __loadI32($l7 + 48);
$t12 = __loadI64($l7 + 56);
$t13 = __loadI64($l7 + 64);
F2091::run($t11, $t12, $t13);
$t14 = __loadI32($l7 + 72);
$t15 = __loadI64($l7 + 80);
$t16 = __loadI64($l7 + 88);
F2092::run($t14, $t15, $t16);
break 2;
} while (false);
$t17 = __loadI64($l7 + 88);
__storeI64($l7 + 40, $t17);
$t18 = __loadI64($l7 + 80);
__storeI64($l7 + 32, $t18);
$t19 = __loadI64($l7 + 72);
__storeI64($l7 + 24, $t19);
$t20 = __loadI32($l5);
$l0 = $t20;
do {
$t21 = __loadI64($l5 + 8);
$l2 = $t21;
$t22 = __loadI64($l5 + 16);
$l4 = $t22;
$t23 = __ltu64($l2, $l4);
if ($t23) { break 1; }
F68::run($l7, $l0, $l2, $l4, 56, 1482472315);
$t24 = __loadI32($l7);
$l0 = $t24;
$t25 = __loadI64($l7 + 8);
$l4 = $t25;
__storeI64($l5, 0);
__storeI64($l5 + 16, $l4);
__storeI32($l5, $l0);
} while (false);
__storeI64($l5 + 8, __add64($l2, 1));
$l5 = ($l0 + (__mul32((($l2 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI328($l5, 5);
$t26 = __loadI64($l7 + 17);
__storeI64($l5 + 1, $t26);
$t27 = __loadI64($l7 + 25);
__storeI64($l5 + 9, $t27);
$t28 = __loadI64($l7 + 33);
__storeI64($l5 + 17, $t28);
$t29 = __loadI64($l7 + 40);
__storeI64($l5 + 24, $t29);
$t30 = __loadI64($l7 + 48);
__storeI64($l5 + 32, $t30);
$t31 = __loadI64($l7 + 56);
__storeI64($l5 + 40, $t31);
$t32 = __loadI64($l7 + 64);
__storeI64($l5 + 48, $t32);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 96) & 0xFFFFFFFF;
return $l1;
}
}
