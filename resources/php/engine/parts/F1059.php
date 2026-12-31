<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1059 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l9 = ($__bloodpdfEngineG0 - 9184) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
do {
do {
do {
$t0 = F1060::run($l4);
$l10 = $t0;
$t1 = $l10 & 1;
if ($t1) { break 1; }
F59::run(($l9 + 72) & 0xFFFFFFFF, $l4);
__storeI64($l9 + 3152, 0);
__storeI64($l9 + 3144, 6);
__storeI32($l9 + 3140, 0);
__storeI32($l9 + 3136, 263679);
$t2 = __loadI64($l9 + 88);
$l11 = $t2;
__storeI64($l9 + 3176, $l11);
$t3 = __loadI64($l9 + 80);
__storeI64($l9 + 3168, $t3);
$t4 = __loadI64($l9 + 72);
__storeI64($l9 + 3160, $t4);
$t5 = F674::run(($l9 + 3160) & 0xFFFFFFFF, ($l9 + 3136) & 0xFFFFFFFF);
$l7 = $t5;
do {
$t6 = ($l11 < 1);
if ($t6) { break 1; }
F61::run(($l9 + 3160) & 0xFFFFFFFF);
} while (false);
do {
$t7 = $l7 & 1;
if ($t7) { break 1; }
$t8 = F1061::run($l0, $l1, $l3, $l4, $l8);
break 6;
} while (false);
$l7 = ($l9 + 9136) & 0xFFFFFFFF;
$t9 = __loadI64($l4 + 16);
__storeI64($l7 + 16, $t9);
$t10 = __loadI64($l4 + 8);
__storeI64($l7 + 8, $t10);
$t11 = __loadI64($l4);
__storeI64($l7, $t11);
$t12 = __loadI64($l9 + 9152);
$l11 = $t12;
$t13 = ($l11 > 0);
if ($t13) { break 2; }
$t14 = ($l11 === -5764607523034234880);
if ($t14) { break 2; }
break 3;
} while (false);
F1062::run(($l9 + 9128) & 0xFFFFFFFF, $l4, $l5, $l6, $l7);
$t15 = __loadI64($l9 + 9129);
__storeI64($l9 + 96, $t15);
$t16 = __loadI64($l9 + 9137);
__storeI64($l9 + 104, $t16);
$t17 = __loadI64($l9 + 9145);
__storeI64($l9 + 112, $t17);
$t18 = __loadI64($l9 + 9152);
__storeI64($l9 + 119, $t18);
$t19 = __loadI328U($l9 + 9128);
$t20 = $t19;
if ($t20) { break 3; }
__storeI64($l9 + 3128, 0);
__storeI64($l9 + 3120, 5);
__storeI32($l9 + 3116, 0);
__storeI32($l9 + 3112, 264785);
$t21 = F1061::run($l0, $l1, $l3, ($l9 + 3112) & 0xFFFFFFFF, $l8);
break 4;
} while (false);
F179::run($l7);
} while (false);
$t22 = __loadI64($l9 + 9152);
__storeI64($l9 + 119, $t22);
$t23 = __loadI64($l9 + 9145);
__storeI64($l9 + 112, $t23);
$t24 = __loadI64($l9 + 9137);
__storeI64($l9 + 104, $t24);
$t25 = __loadI64($l9 + 9129);
__storeI64($l9 + 96, $t25);
} while (false);
$t26 = __loadI64($l9 + 119);
__storeI64($l9 + 9120, $t26);
$t27 = __loadI64($l9 + 111);
__storeI64($l9 + 9112, $t27);
$t28 = __loadI64($l9 + 103);
__storeI64($l9 + 9104, $t28);
F59::run(($l9 + 48) & 0xFFFFFFFF, ($l9 + 9104) & 0xFFFFFFFF);
$t29 = __loadI64($l9 + 64);
$l12 = $t29;
__storeI64($l9 + 3104, $l12);
$t30 = __loadI64($l9 + 56);
__storeI64($l9 + 3096, $t30);
$t31 = __loadI64($l9 + 48);
__storeI64($l9 + 3088, $t31);
F60::run(($l9 + 24) & 0xFFFFFFFF, ($l9 + 3088) & 0xFFFFFFFF);
$t32 = __loadI64($l9 + 40);
$l11 = $t32;
$t33 = __loadI64($l9 + 32);
$l13 = $t33;
$t34 = __loadI32($l9 + 28);
$l7 = $t34;
$t35 = __loadI32($l9 + 24);
$l4 = $t35;
do {
$t36 = ($l12 < 1);
if ($t36) { break 1; }
F61::run(($l9 + 3088) & 0xFFFFFFFF);
} while (false);
__storeI32($l9 + 9084, $l7);
__storeI32($l9 + 9080, $l4);
__storeI64($l9 + 9096, $l11);
__storeI64($l9 + 9088, $l13);
$l7 = 0;
do {
$l6 = (int)(($l11 < -6917529027641081856));
$t37 = ((($l6) ? ((__shru64($l11, 56)) & 31) : $l13) !== 6);
if ($t37) { break 1; }
$t38 = F20::run(($l6) ? (($l9 + 9080) & 0xFFFFFFFF) : $l4, 263679, 6);
$l7 = (int)(($t38 === 0));
} while (false);
do {
$t39 = ($l11 < 1);
if ($t39) { break 1; }
F61::run(($l9 + 9080) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t40 = ($l7 === 0);
if ($t40) { break 1; }
do {
$t41 = __loadI64($l9 + 9120);
$t42 = ($t41 < 1);
if ($t42) { break 1; }
F61::run(($l9 + 9104) & 0xFFFFFFFF);
} while (false);
do {
do {
$t43 = __loadI328U($l2);
$t44 = $t43;
if ($t44) { break 1; }
F1063::run(($l9 + 3184) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 3184) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 2936);
F167::run(($l9 + 3184) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 6144) & 0xFFFFFFFF, ($l9 + 3184) & 0xFFFFFFFF, 2936);
$t45 = __loadI328U($l0 + 2917);
$t46 = __loadI328U($l0 + 2870);
F1050::run($l9, $l3, $t45, $t46);
$t47 = __loadI64($l9 + 16);
$l11 = $t47;
__storeI64($l9 + 6136, $l11);
$t48 = __loadI64($l9 + 8);
$l13 = $t48;
__storeI64($l9 + 6128, $l13);
$t49 = __loadI32($l9 + 4);
__storeI32($l9 + 6124, $t49);
$t50 = __loadI32($l9);
$l4 = $t50;
__storeI32($l9 + 6120, $l4);
do {
$l3 = (int)(($l11 < -6917529027641081856));
$t51 = ((($l3) ? ((__shru64($l11, 56)) & 31) : $l13) !== 3);
if ($t51) { break 1; }
$t52 = F20::run(($l3) ? (($l9 + 6120) & 0xFFFFFFFF) : $l4, 268339, 3);
$t53 = $t52;
if ($t53) { break 1; }
do {
$t54 = ($l11 < 1);
if ($t54) { break 1; }
F61::run(($l9 + 6120) & 0xFFFFFFFF);
} while (false);
$t55 = __loadI3216U($l0 + 2917);
$l4 = $t55;
$t56 = __loadI328U($l0 + 2919);
$l3 = $t56;
__copy($__bloodpdfEngineM, ($l9 + 128) & 0xFFFFFFFF, ($l9 + 3184) & 0xFFFFFFFF, 2936);
F167::run(($l9 + 128) & 0xFFFFFFFF);
F918::run(($l9 + 3184) & 0xFFFFFFFF);
F918::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l9 + 128) & 0xFFFFFFFF, 2936);
__storeI328($l0 + 2919, $l3);
__storeI3216($l0 + 2917, $l4);
break 5;
} while (false);
__storeI64($l9 + 9176, 0);
__storeI64($l9 + 9168, 2898);
__storeI32($l9 + 9160, 294762);
__storeI32($l9 + 9164, 0);
do {
$t57 = F58::run(($l9 + 9160) & 0xFFFFFFFF, ($l9 + 6120) & 0xFFFFFFFF);
$l4 = $t57;
$t58 = (__s32($l4) < __s32(0));
if ($t58) { break 1; }
F1064::run($l0, ($l9 + 6144) & 0xFFFFFFFF, $l4);
} while (false);
$t59 = ($l11 >= 1);
if ($t59) { break 2; }
break 3;
} while (false);
$t60 = F1061::run($l0, $l1, $l3, ($l9 + 9104) & 0xFFFFFFFF, $l8);
$l4 = $t60;
do {
$t61 = __loadI64($l9 + 9120);
$t62 = ($t61 < 1);
if ($t62) { break 1; }
F61::run(($l9 + 9104) & 0xFFFFFFFF);
} while (false);
$t63 = ((($l10 & ($l4 ^ 4294967295)) & 1) === 0);
if ($t63) { break 3; }
__storeI64($l9 + 3080, 0);
__storeI64($l9 + 3072, 5);
__storeI32($l9 + 3068, 0);
__storeI32($l9 + 3064, 264785);
$t64 = F1061::run($l0, $l1, $l3, ($l9 + 3064) & 0xFFFFFFFF, $l8);
break 3;
} while (false);
F61::run(($l9 + 6120) & 0xFFFFFFFF);
} while (false);
F918::run(($l9 + 6144) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 9184) & 0xFFFFFFFF;
}
}
