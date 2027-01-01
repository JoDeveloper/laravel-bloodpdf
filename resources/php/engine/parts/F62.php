<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F62 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 120) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 136);
$l3 = $t0;
__storeI64($l2 + 232, $l3);
$t1 = __loadI64($l2 + 128);
$l4 = $t1;
__storeI64($l2 + 224, $l4);
$t2 = __loadI32($l2 + 124);
$l1 = $t2;
__storeI32($l2 + 220, $l1);
$t3 = __loadI32($l2 + 120);
$l5 = $t3;
__storeI32($l2 + 216, $l5);
$l6 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $l4;
do {
do {
$t4 = F66::run(($l2 + 216) & 0xFFFFFFFF, 1216224);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
F67::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 5, $l6);
$t6 = __loadI64($l2 + 40);
$l6 = $t6;
__storeI64($l2 + 208, $l6);
$t7 = __loadI64($l2 + 32);
__storeI64($l2 + 200, $t7);
$t8 = __loadI64($l2 + 24);
__storeI64($l2 + 192, $t8);
do {
$t9 = __loadI64($l2 + 232);
$t10 = ($t9 < 1);
if ($t10) { break 1; }
F64::run(($l2 + 216) & 0xFFFFFFFF);
} while (false);
F65::run($l2, ($l2 + 192) & 0xFFFFFFFF);
$t11 = __loadI64($l2 + 16);
$l3 = $t11;
$t12 = __loadI64($l2 + 8);
$l4 = $t12;
$t13 = __loadI32($l2 + 4);
$l1 = $t13;
$t14 = __loadI32($l2);
$l5 = $t14;
$t15 = ($l6 < 1);
if ($t15) { break 2; }
F64::run(($l2 + 192) & 0xFFFFFFFF);
break 2;
} while (false);
$t16 = __ltu64($l6, 7);
if ($t16) { break 1; }
$t17 = F66::run(($l2 + 216) & 0xFFFFFFFF, 1216200);
$t18 = (($t17 & 1) === 0);
if ($t18) { break 1; }
F67::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 2, 7);
$t19 = __loadI64($l2 + 112);
$l3 = $t19;
__storeI64($l2 + 160, $l3);
$t20 = __loadI64($l2 + 104);
$l4 = $t20;
__storeI64($l2 + 152, $l4);
$t21 = __loadI32($l2 + 100);
__storeI32($l2 + 148, $t21);
$t22 = __loadI32($l2 + 96);
$l5 = $t22;
__storeI32($l2 + 144, $l5);
$l1 = 0;
do {
$l7 = (int)(($l3 < -6917529027641081856));
$t23 = ((($l7) ? ((__shru64($l3, 56)) & 31) : $l4) !== 5);
if ($t23) { break 1; }
$t24 = F21::run(($l7) ? (($l2 + 144) & 0xFFFFFFFF) : $l5, 1092852, 5);
$l1 = (int)(($t24 === 0));
} while (false);
do {
$t25 = ($l3 < 1);
if ($t25) { break 1; }
F64::run(($l2 + 144) & 0xFFFFFFFF);
} while (false);
$t26 = __loadI64($l2 + 232);
$l3 = $t26;
$t27 = __loadI64($l2 + 224);
$l4 = $t27;
do {
$t28 = $l1;
if ($t28) { break 1; }
$t29 = __loadI32($l2 + 220);
$l1 = $t29;
$t30 = __loadI32($l2 + 216);
$l5 = $t30;
break 2;
} while (false);
F67::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 7, (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $l4);
$t31 = __loadI64($l2 + 88);
$l6 = $t31;
__storeI64($l2 + 184, $l6);
$t32 = __loadI64($l2 + 80);
__storeI64($l2 + 176, $t32);
$t33 = __loadI64($l2 + 72);
__storeI64($l2 + 168, $t33);
do {
$t34 = __loadI64($l2 + 232);
$t35 = ($t34 < 1);
if ($t35) { break 1; }
F64::run(($l2 + 216) & 0xFFFFFFFF);
} while (false);
F65::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 168) & 0xFFFFFFFF);
$t36 = __loadI64($l2 + 64);
$l3 = $t36;
$t37 = __loadI64($l2 + 56);
$l4 = $t37;
$t38 = __loadI32($l2 + 52);
$l1 = $t38;
$t39 = __loadI32($l2 + 48);
$l5 = $t39;
$t40 = ($l6 < 1);
if ($t40) { break 1; }
F64::run(($l2 + 168) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, $l1);
__storeI32($l0, $l5);
$__bloodpdfEngineG0 = ($l2 + 240) & 0xFFFFFFFF;
}
}
