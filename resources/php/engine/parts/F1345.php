<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1345 {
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
__storeI32($l2 + 220, $t2);
$t3 = __loadI32($l2 + 120);
$l5 = $t3;
__storeI32($l2 + 216, $l5);
do {
do {
$l4 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $l4;
$t4 = ($l4 !== 0);
if ($t4) { break 1; }
do {
$t5 = ($l3 < 1);
if ($t5) { break 1; }
F64::run(($l2 + 216) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 4, 0);
__storeI32($l0, 1097345);
__storeI64($l0 + 12, 0);
__storeI32($l0 + 20, 0);
__storeI64($l0 + 28, 0);
__storeI32($l0 + 24, 1097345);
__storeI64($l0 + 36, 0);
__storeI32($l0 + 44, 0);
break 2;
} while (false);
$l1 = ($l0 + 24) & 0xFFFFFFFF;
do {
$t6 = F66::run(($l2 + 216) & 0xFFFFFFFF, 1235704);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
$t8 = __loadI64($l2 + 232);
__storeI64($l1 + 16, $t8);
$t9 = __loadI64($l2 + 224);
__storeI64($l1 + 8, $t9);
$t10 = __loadI64($l2 + 216);
__storeI64($l1, $t10);
__storeI64($l0 + 4, 0);
__storeI32($l0, 1097345);
__storeI64($l0 + 12, 0);
__storeI32($l0 + 20, 0);
break 2;
} while (false);
F831::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF);
$t11 = __loadI64($l2 + 112);
$l6 = $t11;
__storeI64($l2 + 208, $l6);
$t12 = __loadI64($l2 + 104);
__storeI64($l2 + 200, $t12);
$t13 = __loadI64($l2 + 96);
__storeI64($l2 + 192, $t13);
do {
do {
do {
$t14 = F66::run(($l2 + 192) & 0xFFFFFFFF, 1226968);
$t15 = (($t14 & 1) === 0);
if ($t15) { break 1; }
$t16 = ($l6 < 1);
if ($t16) { break 2; }
F64::run(($l2 + 192) & 0xFFFFFFFF);
break 2;
} while (false);
$t17 = F66::run(($l2 + 192) & 0xFFFFFFFF, 1227208);
$l7 = $t17;
do {
$t18 = ($l6 < 1);
if ($t18) { break 1; }
F64::run(($l2 + 192) & 0xFFFFFFFF);
} while (false);
$t19 = (($l7 & 1) === 0);
if ($t19) { break 2; }
} while (false);
$t20 = __loadI64($l2 + 232);
__storeI64($l1 + 16, $t20);
$t21 = __loadI64($l2 + 224);
__storeI64($l1 + 8, $t21);
$t22 = __loadI64($l2 + 216);
__storeI64($l1, $t22);
__storeI64($l0 + 4, 0);
__storeI32($l0, 1097345);
__storeI64($l0 + 12, 0);
__storeI32($l0 + 20, 0);
break 2;
} while (false);
$l1 = (($l3 < -6917529027641081856)) ? (($l2 + 216) & 0xFFFFFFFF) : $l5;
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t23 = ($l4 !== $l3);
if ($t23) { break 1; }
$l3 = $l4;
break 3;
} while (false);
$t24 = __loadI328U($l1);
$l5 = $t24;
$t25 = ((int)(($l5 < 33))) & (((__shru64(4294981120, $l5)) & 0xFFFFFFFF));
if ($t25) { break 2; }
$t26 = ($l5 === 40);
if ($t26) { break 2; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l3 = __add64($l3, 1);
continue 1;
}
} while (false);
F67::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 0, $l3);
$t27 = __loadI64($l2 + 88);
$l6 = $t27;
__storeI64($l2 + 184, $l6);
$t28 = __loadI64($l2 + 80);
__storeI64($l2 + 176, $t28);
$t29 = __loadI64($l2 + 72);
__storeI64($l2 + 168, $t29);
F65::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 168) & 0xFFFFFFFF);
$t30 = __loadI64($l2 + 64);
$l8 = $t30;
$t31 = __loadI64($l2 + 56);
$l9 = $t31;
$t32 = __loadI32($l2 + 52);
$l1 = $t32;
$t33 = __loadI32($l2 + 48);
$l5 = $t33;
do {
$t34 = ($l6 < 1);
if ($t34) { break 1; }
F64::run(($l2 + 168) & 0xFFFFFFFF);
} while (false);
F67::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, $l3, $l4);
$t35 = __loadI64($l2 + 40);
$l3 = $t35;
__storeI64($l2 + 160, $l3);
$t36 = __loadI64($l2 + 32);
__storeI64($l2 + 152, $t36);
$t37 = __loadI64($l2 + 24);
__storeI64($l2 + 144, $t37);
do {
$t38 = __loadI64($l2 + 232);
$t39 = ($t38 < 1);
if ($t39) { break 1; }
F64::run(($l2 + 216) & 0xFFFFFFFF);
} while (false);
F65::run($l2, ($l2 + 144) & 0xFFFFFFFF);
$t40 = __loadI64($l2 + 16);
$l4 = $t40;
$t41 = __loadI64($l2 + 8);
$l6 = $t41;
$t42 = __loadI32($l2 + 4);
$l7 = $t42;
$t43 = __loadI32($l2);
$l10 = $t43;
do {
$t44 = ($l3 < 1);
if ($t44) { break 1; }
F64::run(($l2 + 144) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 40, $l4);
__storeI64($l0 + 32, $l6);
__storeI32($l0 + 28, $l7);
__storeI32($l0 + 24, $l10);
__storeI64($l0 + 16, $l8);
__storeI64($l0 + 8, $l9);
__storeI32($l0 + 4, $l1);
__storeI32($l0, $l5);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 240) & 0xFFFFFFFF;
}
}
