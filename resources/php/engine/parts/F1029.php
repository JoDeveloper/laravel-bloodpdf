<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1029 {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l3 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F829::run(($l3 + 96) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l3 + 112);
$l4 = $t0;
__storeI64($l3 + 232, $l4);
$t1 = __loadI64($l3 + 104);
__storeI64($l3 + 224, $t1);
$t2 = __loadI64($l3 + 96);
__storeI64($l3 + 216, $t2);
$l5 = 0;
do {
$t3 = F66::run(($l3 + 216) & 0xFFFFFFFF, 1220136);
$t4 = $t3 & 1;
if ($t4) { break 1; }
F1027::run(($l3 + 80) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF, 1220064);
do {
$t5 = __loadI64($l3 + 80);
$t6 = ($t5 !== 0);
if ($t6) { break 1; }
$t7 = __loadI64($l3 + 88);
$l5 = $t7;
break 2;
} while (false);
$t8 = __loadI64($l1 + 16);
$l5 = $t8;
$t9 = __loadI64($l1 + 8);
$l5 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t9;
} while (false);
F67::run(($l3 + 56) & 0xFFFFFFFF, $l1, 0, $l5);
$t10 = __loadI64($l3 + 72);
$l6 = $t10;
__storeI64($l3 + 160, $l6);
$t11 = __loadI64($l3 + 64);
__storeI64($l3 + 152, $t11);
$t12 = __loadI64($l3 + 56);
__storeI64($l3 + 144, $t12);
F65::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 144) & 0xFFFFFFFF);
$t13 = __loadI64($l3 + 48);
$l7 = $t13;
$t14 = __loadI64($l3 + 40);
$l8 = $t14;
$t15 = __loadI32($l3 + 36);
$l9 = $t15;
$t16 = __loadI32($l3 + 32);
$l10 = $t16;
do {
$t17 = ($l6 < 1);
if ($t17) { break 1; }
F64::run(($l3 + 144) & 0xFFFFFFFF);
} while (false);
$l11 = ($l3 + 192) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t18 = __loadI64($l1 + 16);
$l6 = $t18;
$t19 = __loadI64($l1 + 8);
$l6 = (($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t19;
$t20 = !__ltu64($l5, $l6);
if ($t20) { break 1; }
$t21 = (((int)(($l5 === 0))) === 0);
if ($t21) { break 2; }
$t22 = F66::run(($l3 + 216) & 0xFFFFFFFF, 1220136);
$l12 = $t22;
do {
$t23 = ($l4 < 1);
if ($t23) { break 1; }
F64::run(($l3 + 216) & 0xFFFFFFFF);
} while (false);
$l4 = 3;
$t24 = (($l12 & 1) === 0);
if ($t24) { break 3; }
break 4;
} while (false);
do {
$t25 = ($l4 < 1);
if ($t25) { break 1; }
F64::run(($l3 + 216) & 0xFFFFFFFF);
} while (false);
__storeI328($l3 + 208, 2);
__storeI64($l3 + 176, 4632233691727265792);
__storeI64($l3 + 168, 0);
__storeI328($l3 + 184, 2);
__storeI64($l3 + 200, 4632233691727265792);
__storeI64($l3 + 192, 0);
break 4;
} while (false);
$t26 = ($l4 < 1);
if ($t26) { break 1; }
F64::run(($l3 + 216) & 0xFFFFFFFF);
} while (false);
$l4 = __add64($l5, 4);
} while (false);
F67::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l4, $l6);
$t27 = __loadI64($l3 + 24);
$l5 = $t27;
__storeI64($l3 + 136, $l5);
$t28 = __loadI64($l3 + 16);
__storeI64($l3 + 128, $t28);
$t29 = __loadI64($l3 + 8);
__storeI64($l3 + 120, $t29);
F1013::run(($l3 + 168) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, $l2, 50.0);
$t30 = ($l5 < 1);
if ($t30) { break 1; }
F64::run(($l3 + 120) & 0xFFFFFFFF);
} while (false);
__storeI32($l0, $l10);
$t31 = __loadI64($l3 + 168);
__storeI64($l0 + 24, $t31);
$t32 = __loadI64($l3 + 176);
__storeI64($l0 + 32, $t32);
$t33 = __loadI64($l3 + 184);
__storeI64($l0 + 40, $t33);
__storeI32($l0 + 4, $l9);
$t34 = __loadI64($l11);
__storeI64($l0 + 48, $t34);
$t35 = __loadI64($l11 + 8);
__storeI64($l0 + 56, $t35);
$t36 = __loadI64($l11 + 16);
__storeI64($l0 + 64, $t36);
__storeI64($l0 + 8, $l8);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l3 + 240) & 0xFFFFFFFF;
}
}
