<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1011 {
public static function run($l0, $l1) {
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
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
__fill($__bloodpdfEngineM, ($l2 + 96) & 0xFFFFFFFF, 0, 40);
__fill($__bloodpdfEngineM, ($l2 + 56) & 0xFFFFFFFF, 0, 40);
F65::run(($l2 + 32) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 48);
$l4 = $t0;
__storeI64($l2 + 248, $l4);
$t1 = __loadI64($l2 + 40);
$l5 = $t1;
__storeI64($l2 + 240, $l5);
$t2 = __loadI64($l2 + 32);
__storeI64($l2 + 232, $t2);
F831::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
$t3 = __loadI64($l2 + 24);
$l6 = $t3;
__storeI64($l2 + 224, $l6);
$t4 = __loadI64($l2 + 16);
$l7 = $t4;
__storeI64($l2 + 216, $l7);
$t5 = __loadI32($l2 + 12);
__storeI32($l2 + 212, $t5);
$t6 = __loadI32($l2 + 8);
$l1 = $t6;
__storeI32($l2 + 208, $l1);
do {
$l8 = (int)(($l6 < -6917529027641081856));
$t7 = ((($l8) ? ((__shru64($l6, 56)) & 31) : $l7) !== 4);
if ($t7) { break 1; }
$t8 = __loadI32((($l8) ? (($l2 + 208) & 0xFFFFFFFF) : $l1));
$l3 = (int)(($t8 === 1869903201));
} while (false);
do {
$t9 = ($l6 < 1);
if ($t9) { break 1; }
F64::run(($l2 + 208) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t10 = $l3;
if ($t10) { break 1; }
$t11 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5) !== 0);
if ($t11) { break 2; }
} while (false);
$t12 = ($l4 < 1);
if ($t12) { break 2; }
F64::run(($l2 + 232) & 0xFFFFFFFF);
break 2;
} while (false);
F944::run(($l2 + 184) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF, 47);
do {
$t13 = ($l4 < 1);
if ($t13) { break 1; }
F64::run(($l2 + 232) & 0xFFFFFFFF);
} while (false);
do {
$t14 = __loadI64($l2 + 192);
$l6 = $t14;
$t15 = ($l6 !== 0);
if ($t15) { break 1; }
$t16 = __loadI32($l2 + 184);
$t17 = __loadI64($l2 + 200);
F347::run($t16, 0, $t17);
break 2;
} while (false);
__storeI64($l2 + 164, 0);
$l3 = 1097345;
__storeI32($l2 + 160, 1097345);
__storeI64($l2 + 172, 0);
$l1 = 0;
__storeI32($l2 + 180, 0);
__storeI64($l2 + 140, 0);
__storeI32($l2 + 136, 1097345);
__storeI64($l2 + 148, 0);
__storeI32($l2 + 156, 0);
$t18 = __loadI32($l2 + 184);
$l9 = $t18;
F1034::run(($l2 + 96) & 0xFFFFFFFF, $l9);
$t19 = __loadI328U($l2 + 128);
$l8 = $t19;
$l10 = ($l8) ? (($l2 + 136) & 0xFFFFFFFF) : (($l2 + 160) & 0xFFFFFFFF);
$t20 = __loadI64($l2 + 104);
__storeI64($l10, $t20);
$t21 = __loadI64($l2 + 112);
__storeI64($l10 + 8, $t21);
$t22 = __loadI64($l2 + 120);
__storeI64($l10 + 16, $t22);
$t23 = __loadI32($l2 + 96);
$l10 = ($l8) ? 0 : $t23;
$t24 = __loadI32($l2 + 132);
$l11 = $t24;
$l8 = ($l8) ? ((($l11 > 1)) ? $l11 : 1) : 1;
do {
do {
do {
$t25 = ($l6 === 1);
if ($t25) { break 1; }
F1034::run(($l2 + 56) & 0xFFFFFFFF, ($l9 + 24) & 0xFFFFFFFF);
$t26 = __loadI64($l2 + 200);
F347::run($l9, $l6, $t26);
$t27 = __loadI64($l2 + 80);
$l6 = $t27;
$t28 = __loadI64($l2 + 72);
$l4 = $t28;
$t29 = __loadI32($l2 + 68);
$l1 = $t29;
$t30 = __loadI32($l2 + 64);
$l3 = $t30;
do {
$t31 = __loadI328U($l2 + 88);
$t32 = $t31;
if ($t32) { break 1; }
$t33 = __loadI32($l2 + 56);
$l9 = $t33;
$t34 = (__s32($l10) < __s32(1));
if ($t34) { break 4; }
$t35 = (__s32($l9) <= __s32($l10));
if ($t35) { break 4; }
$t36 = __loadI64($l2 + 176);
$l7 = $t36;
$t37 = __loadI64($l2 + 168);
$t38 = (((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t37) !== 0);
if ($t38) { break 4; }
$l8 = ((((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $l4) === 0)) ? (($l9 - $l10) & 0xFFFFFFFF) : $l8;
break 4;
} while (false);
$t39 = __loadI32($l2 + 92);
$l8 = $t39;
$l9 = (int)(($l8 > 1));
do {
$t40 = __loadI64($l2 + 152);
$t41 = ($t40 < 1);
if ($t41) { break 1; }
F64::run(($l2 + 136) & 0xFFFFFFFF);
} while (false);
$l8 = ($l9) ? $l8 : 1;
__storeI64($l2 + 152, $l6);
__storeI64($l2 + 144, $l4);
__storeI32($l2 + 140, $l1);
__storeI32($l2 + 136, $l3);
$l3 = 1097345;
$l1 = 0;
break 2;
} while (false);
$t42 = __loadI64($l2 + 200);
F347::run($l9, 1, $t42);
} while (false);
$l6 = 0;
$l4 = 0;
$l9 = 0;
} while (false);
__storeI32($l0 + 80, $l9);
__storeI32($l0 + 76, $l8);
__storeI32($l0 + 72, $l10);
$t43 = __loadI64($l2 + 160);
__storeI64($l0, $t43);
$t44 = __loadI64($l2 + 168);
__storeI64($l0 + 8, $t44);
$t45 = __loadI64($l2 + 176);
__storeI64($l0 + 16, $t45);
__storeI64($l0 + 40, $l6);
__storeI64($l0 + 32, $l4);
__storeI32($l0 + 28, $l1);
__storeI32($l0 + 24, $l3);
$t46 = __loadI64($l2 + 136);
__storeI64($l0 + 48, $t46);
$t47 = __loadI64($l2 + 144);
__storeI64($l0 + 56, $t47);
$t48 = __loadI64($l2 + 152);
__storeI64($l0 + 64, $t48);
break 2;
} while (false);
F1527::run($l0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 256) & 0xFFFFFFFF;
}
}
