<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1630 {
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
$l2 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = ($l1 < 0);
if ($t0) { break 1; }
F316::run($l0, $l1);
break 2;
} while (false);
do {
do {
$l3 = __sub64(0, $l1);
$t1 = __ltu64($l3, 100);
if ($t1) { break 1; }
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l4 === 24);
if ($t2) { break 3; }
__storeI328((((($l2 + 88) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF), 0);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t3 = __ltu64($l3, 10);
if ($t3) { break 1; }
$l1 = __mul64($l1, -3);
F2061::run($l0, 300594, 270, __add64($l1, -30), __add64($l1, -27));
break 3;
} while (false);
$l1 = $l3 << (1 & 63);
F2061::run($l0, 300865, 20, $l1, __add64($l1, 2));
break 2;
} while (false);
$t4 = __loadI64($l2 + 104);
__storeI64($l2 + 128, $t4);
$t5 = __loadI64($l2 + 96);
__storeI64($l2 + 120, $t5);
$t6 = __loadI64($l2 + 88);
__storeI64($l2 + 112, $t6);
$t7 = F2038::run($l3);
$l1 = $t7;
do {
do {
$t8 = !__ltu64(99999999, $l3);
if ($t8) { break 1; }
F2062::run(($l2 + 48) & 0xFFFFFFFF, $l3, $l1);
$t9 = __loadI64($l2 + 56);
$l3 = $t9;
__storeI64($l2 + 128, __shru64($l3, 56));
$t10 = __loadI64($l2 + 48);
$t11 = $l3 << (8 & 63);
$l3 = $t10;
$l5 = $t11 | (__shru64($l3, 56));
break 2;
} while (false);
$t12 = F2039::run(($l3 & 0xFFFFFFFF));
$l3 = __shru64($t12, (__mul64($l1, 56)));
$l5 = __shru64($l3, 56);
} while (false);
__storeI64($l2 + 120, $l5);
__storeI64($l2 + 112, ($l3 << (8 & 63)) | 45);
F1443::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 112) & 0xFFFFFFFF, __add64($l1, 1), 2145488621);
$t13 = __loadI64($l2 + 40);
$l1 = $t13;
__storeI64($l2 + 80, $l1);
$t14 = __loadI64($l2 + 32);
$l6 = $t14;
__storeI64($l2 + 72, $l6);
$t15 = __loadI32($l2 + 28);
$l7 = $t15;
__storeI32($l2 + 68, $l7);
$t16 = __loadI32($l2 + 24);
$l4 = $t16;
__storeI32($l2 + 64, $l4);
do {
$t17 = __loadI64($l0 + 16);
$l3 = $t17;
$t18 = __loadI64($l0 + 8);
$l5 = $t18;
$t19 = ((int)(($l3 !== (PHP_INT_MIN)))) & ((int)((($l3 | $l5) !== 0)));
if ($t19) { break 1; }
$t20 = __ltu64(-6917529027641081857, $l1);
if ($t20) { break 1; }
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, $l7);
__storeI32($l0, $l4);
break 2;
} while (false);
do {
$l7 = (int)(($l1 < -6917529027641081856));
$l6 = ($l7) ? ((__shru64($l1, 56)) & 31) : $l6;
$t21 = ($l6 === 0);
if ($t21) { break 1; }
$l7 = ($l7) ? (($l2 + 64) & 0xFFFFFFFF) : $l4;
$t22 = __loadI32($l0);
$l4 = $t22;
do {
$t23 = __ltu64($l3, $l5);
if ($t23) { break 1; }
$t24 = __ltu64((__sub64($l3, $l5)), $l6);
if ($t24) { break 1; }
$t25 = ($l3 < 1);
if ($t25) { break 1; }
$t26 = ($l4 === 0);
if ($t26) { break 1; }
do {
$l8 = ($l6 & 0xFFFFFFFF);
$t27 = ($l8 === 0);
if ($t27) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l7, $l8);
} while (false);
__storeI64($l0 + 8, __add64($l5, $l6));
break 2;
} while (false);
__storeI64($l2 + 152, $l3);
__storeI64($l2 + 144, $l5);
__storeI32($l2 + 136, $l4);
$t28 = __loadI32($l0 + 4);
__storeI32($l2 + 140, $t28);
F265::run($l2, (($l2 + 136) & 0xFFFFFFFF), $l7, $l6, 2145488621);
$t29 = __loadI32($l2);
$l4 = $t29;
$t30 = __loadI32($l2 + 4);
$l7 = $t30;
$t31 = __loadI64($l2 + 8);
$l3 = $t31;
$t32 = __loadI64($l2 + 16);
__storeI64($l0 + 16, $t32);
__storeI64($l0 + 8, $l3);
__storeI32($l0 + 4, $l7);
__storeI32($l0, $l4);
} while (false);
$t33 = ($l1 < 1);
if ($t33) { break 1; }
$t34 = __loadI64($l2 + 80);
$t35 = ($t34 < 1);
if ($t35) { break 1; }
F61::run(($l2 + 64) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 160) & 0xFFFFFFFF;
}
}
