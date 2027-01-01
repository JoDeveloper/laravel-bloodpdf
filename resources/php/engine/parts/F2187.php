<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2187 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 96, 0);
__storeI64($l5 + 88, 0);
__storeI64($l5 + 80, 0);
__storeI64($l5 + 72, 0);
$l6 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
$t0 = __loadI64($l4 + 16);
$l7 = $t0;
$t1 = __loadI64($l4 + 8);
$t2 = (((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t1) === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l4 + 16);
__storeI64($l6 + 16, $t3);
$t4 = __loadI64($l4 + 8);
__storeI64($l6 + 8, $t4);
$t5 = __loadI64($l4);
__storeI64($l6, $t5);
do {
do {
$t6 = __loadI64($l0 + 24);
$l7 = $t6;
$t7 = ($l7 > 0);
if ($t7) { break 1; }
$t8 = ($l7 !== -5764607523034234880);
if ($t8) { break 2; }
} while (false);
F73::run($l6);
} while (false);
__storeI328($l0, 1);
break 2;
} while (false);
F673::run(($l5 + 152) & 0xFFFFFFFF, $l1, $l2, 1232816);
do {
do {
do {
$t9 = __loadI328U($l5 + 152);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadI64($l5 + 176);
__storeI64($l5 + 200, $t11);
$t12 = __loadI64($l5 + 168);
__storeI64($l5 + 192, $t12);
$t13 = __loadI64($l5 + 160);
__storeI64($l5 + 184, $t13);
F65::run(($l5 + 48) & 0xFFFFFFFF, ($l5 + 184) & 0xFFFFFFFF);
$t14 = __loadI64($l5 + 64);
$l7 = $t14;
__storeI64($l5 + 144, $l7);
$t15 = __loadI64($l5 + 56);
$l8 = $t15;
__storeI64($l5 + 136, $l8);
$t16 = __loadI64($l5 + 48);
__storeI64($l5 + 128, $t16);
$l8 = (($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $l8;
$t17 = ($l7 >= 1);
if ($t17) { break 2; }
break 3;
} while (false);
do {
$t18 = (($l3 & 1) === 0);
if ($t18) { break 1; }
$l6 = 4294967295;
do {
$t19 = __loadI64($l1 + 152);
$l7 = $t19;
$t20 = !__ltu64($l2, $l7);
if ($t20) { break 1; }
$t21 = __loadI32($l1 + 144);
$t22 = __loadI32((((($t21 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l6 = $t22;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = $l6;
$t23 = ($l4 === 4294967295);
if ($t23) { break 2; }
do {
$t24 = F486::run($l1, $l4, 1247592);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 1; }
F817::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l4);
__storeI32($l5 + 108, 0);
$t26 = __loadI64($l5 + 40);
$l7 = $t26;
__storeI64($l5 + 120, $l7);
$t27 = __loadI64($l5 + 32);
__storeI64($l5 + 112, $t27);
$t28 = __loadI32($l5 + 24);
__storeI32($l5 + 104, $t28);
F65::run($l5, ($l5 + 104) & 0xFFFFFFFF);
$t29 = __loadI32($l5);
$l4 = $t29;
$t30 = __loadI32($l5 + 4);
$l6 = $t30;
$t31 = __loadI64($l5 + 8);
$l8 = $t31;
$t32 = __loadI64($l5 + 16);
__storeI64($l0 + 24, $t32);
__storeI64($l0 + 16, $l8);
__storeI32($l0 + 12, $l6);
__storeI32($l0 + 8, $l4);
do {
$t33 = ($l7 < 1);
if ($t33) { break 1; }
F64::run(($l5 + 104) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 1);
break 6;
} while (false);
$l6 = 4294967295;
$t34 = !__ltu64($l4, $l7);
if ($t34) { continue 1; }
$t35 = __loadI32($l1 + 144);
$t36 = __loadI32((((($t35 + (__mul32($l4, 28))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l6 = $t36;
continue 1;
}
} while (false);
F673::run(($l5 + 72) & 0xFFFFFFFF, $l1, $l2, 1247592);
do {
do {
$t37 = __loadI328U($l5 + 72);
$t38 = $t37;
if ($t38) { break 1; }
$l7 = 0;
$l4 = 0;
$l6 = 1097345;
$l8 = 0;
break 2;
} while (false);
$t39 = __loadI64($l5 + 96);
$l8 = $t39;
$t40 = __loadI64($l5 + 88);
$l7 = $t40;
$t41 = __loadI32($l5 + 84);
$l4 = $t41;
$t42 = __loadI32($l5 + 80);
$l6 = $t42;
} while (false);
__storeI64($l0 + 24, $l8);
__storeI64($l0 + 16, $l7);
__storeI32($l0 + 12, $l4);
__storeI32($l0 + 8, $l6);
__storeI328($l0, 1);
break 3;
} while (false);
F64::run(($l5 + 128) & 0xFFFFFFFF);
} while (false);
do {
$t43 = (((int)(($l8 === 0))) === 0);
if ($t43) { break 1; }
do {
$t44 = __loadI64($l5 + 200);
$t45 = ($t44 < 1);
if ($t45) { break 1; }
F64::run(($l5 + 184) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
$t46 = __loadI64($l5 + 200);
__storeI64($l6 + 16, $t46);
$t47 = __loadI64($l5 + 192);
__storeI64($l6 + 8, $t47);
$t48 = __loadI64($l5 + 184);
__storeI64($l6, $t48);
__storeI328($l0, 1);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 208) & 0xFFFFFFFF;
}
}
