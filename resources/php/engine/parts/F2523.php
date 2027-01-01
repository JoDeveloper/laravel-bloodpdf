<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2523 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F1054::run($l0);
$t0 = __loadI328U($l2 + 93);
$l5 = $t0;
$l6 = (($l5) ? $l5 : 8);
do {
do {
do {
$t1 = __loadI328U($l2 + 88);
$t2 = $t1;
if ($t2) { break 1; }
F97::run(($l4 + 56) & 0xFFFFFFFF, 240);
$t3 = __loadI6432U($l2 + 76);
$t4 = __loadI6432U($l2 + 80);
F1366::run(($l4 + 56) & 0xFFFFFFFF, $t3, $t4);
F98::run(($l4 + 56) & 0xFFFFFFFF, 1092886, 13);
$t5 = __loadI328U($l2 + 89);
$l5 = $t5;
F2524::run(($l4 + 56) & 0xFFFFFFFF, $l5, $l3);
F1390::run(($l4 + 56) & 0xFFFFFFFF, 1245360, $l6);
do {
$t6 = ($l5 !== 2);
if ($t6) { break 1; }
$t7 = __loadI328U($l2 + 90);
$t8 = (($t7 & 1) === 0);
if ($t8) { break 1; }
F98::run(($l4 + 56) & 0xFFFFFFFF, 1060397, 26);
} while (false);
F98::run(($l4 + 56) & 0xFFFFFFFF, 1058960, 19);
$t9 = F2525::run($l0, $l1);
$l5 = $t9;
$t10 = __loadI32($l4 + 56);
$l1 = $t10;
$t11 = __loadI64($l4 + 64);
$l7 = $t11;
$t12 = __loadI32($l2);
$t13 = __loadI64($l2 + 8);
$l6 = $t13;
F2500::run($l0, $l5, (($l7 === 0)) ? 1298624 : $l1, $l7, (($l6 === 0)) ? 1298624 : $t12, $l6, 0);
$t14 = __loadI64($l4 + 72);
$t15 = (((int)(($t14 === 0))) === 0);
if ($t15) { break 2; }
break 3;
} while (false);
$l8 = 0;
do {
do {
$t16 = __loadI64((($l2 + 32) & 0xFFFFFFFF));
$l9 = $t16;
$t17 = ($l9 !== 0);
if ($t17) { break 1; }
$t18 = __loadI6432U($l2 + 80);
$l7 = $t18;
$t19 = __loadI6432U($l2 + 76);
$l10 = $t19;
break 2;
} while (false);
__storeI64($l4 + 48, 0);
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, 0);
$t20 = __loadI6432U($l2 + 76);
$l10 = $t20;
$t21 = __loadI6432U($l2 + 80);
$l7 = $t21;
F1366::run(($l4 + 32) & 0xFFFFFFFF, $l10, $l7);
F98::run(($l4 + 32) & 0xFFFFFFFF, 1087893, 44);
$t22 = __loadI328U($l2 + 92);
$l5 = $t22;
$t23 = __loadI328U($l0 + 865);
$l11 = $t23;
$t24 = F100::run(($l0 + 280) & 0xFFFFFFFF);
$l12 = $t24;
$t25 = __loadI32($l4 + 32);
$l13 = $t25;
$t26 = __loadI64($l4 + 40);
$l8 = $t26;
$t27 = __loadI32($l2 + 24);
F2526::run($l0, $l12, (($l8 === 0)) ? 1298624 : $l13, $l8, $t27, $l9, ($l5) ? 2 : $l11);
do {
$t28 = __loadI64($l4 + 48);
$t29 = ($t28 === 0);
if ($t29) { break 1; }
F85::run($l13);
} while (false);
$l8 = ($l12 << (32 & 63)) | 1;
} while (false);
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
F1366::run(($l4 + 8) & 0xFFFFFFFF, $l10, $l7);
F98::run(($l4 + 8) & 0xFFFFFFFF, 1092886, 13);
do {
do {
$t30 = __loadI64((($l2 + 56) & 0xFFFFFFFF));
$l7 = $t30;
$t31 = __ltu64(2, $l7);
if ($t31) { break 1; }
$t32 = __loadI328U($l2 + 89);
F2524::run(($l4 + 8) & 0xFFFFFFFF, $t32, $l3);
break 2;
} while (false);
F1390::run(($l4 + 8) & 0xFFFFFFFF, 1245192, __add64((__divu64($l7, 3)), -1));
F98::run(($l4 + 8) & 0xFFFFFFFF, 1068456, 2);
$t33 = __loadI32($l2 + 48);
$l5 = $t33;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = ($l7 === 0);
if ($t34) { break 2; }
$t35 = __loadI328U($l5);
F1760::run(($l4 + 8) & 0xFFFFFFFF, $t35);
$l7 = __add64($l7, -1);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F98::run(($l4 + 8) & 0xFFFFFFFF, 1060380, 2);
} while (false);
F1390::run(($l4 + 8) & 0xFFFFFFFF, 1245360, $l6);
do {
$t36 = __loadI328U($l2 + 94);
$t37 = ($t36 !== 15);
if ($t37) { break 1; }
$t38 = __loadI328U($l2 + 91);
$t39 = ($t38 !== 1);
if ($t39) { break 1; }
$t40 = __loadI328U($l2 + 95);
$l5 = $t40;
F1390::run(($l4 + 8) & 0xFFFFFFFF, 1246344, (($l5) ? $l5 : 3));
F1390::run(($l4 + 8) & 0xFFFFFFFF, 1245360, $l6);
F1390::run(($l4 + 8) & 0xFFFFFFFF, 1246176, $l10);
F98::run(($l4 + 8) & 0xFFFFFFFF, 1068089, 3);
} while (false);
do {
$t41 = __loadI328U($l2 + 90);
$t42 = ($t41 !== 1);
if ($t42) { break 1; }
$t43 = __loadI328U($l2 + 89);
$t44 = ($t43 !== 2);
if ($t44) { break 1; }
F98::run(($l4 + 8) & 0xFFFFFFFF, 1060397, 26);
} while (false);
do {
$t45 = (($l8 & 255) !== 1);
if ($t45) { break 1; }
F849::run(($l4 + 8) & 0xFFFFFFFF, 1247304, ((__shru64($l8, 32)) & 0xFFFFFFFF));
} while (false);
$t46 = __loadI328U($l2 + 91);
$l3 = $t46;
$t47 = __loadI328U($l0 + 865);
$l11 = $t47;
$t48 = F2525::run($l0, $l1);
$l5 = $t48;
$t49 = __loadI32($l4 + 8);
$l1 = $t49;
$t50 = __loadI64($l4 + 16);
$l7 = $t50;
$t51 = __loadI32($l2);
$t52 = __loadI64($l2 + 8);
$l6 = $t52;
F2526::run($l0, $l5, (($l7 === 0)) ? 1298624 : $l1, $l7, (($l6 === 0)) ? 1298624 : $t51, $l6, ($l3) ? 2 : $l11);
$t53 = __loadI64($l4 + 24);
$t54 = ($t53 === 0);
if ($t54) { break 2; }
} while (false);
F85::run($l1);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return $l5;
}
}
