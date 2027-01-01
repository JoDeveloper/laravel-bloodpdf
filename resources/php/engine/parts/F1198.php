<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1198 {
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
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 3216) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
__storeI64($l4 + 1600, 0);
__storeI64($l4 + 1592, 0);
__storeI64($l4 + 1584, 0);
__storeI64($l4 + 1576, 0);
__storeI64($l4 + 1544, 0);
__storeI64($l4 + 1552, 0);
__storeI64($l4 + 1560, 0);
__storeI64($l4 + 1568, 0);
do {
do {
$t0 = __loadI64($l1 + 152);
$t1 = __ltu64($l2, $t0);
if ($t1) { break 1; }
__storeI3216($l0 + 1504, 0);
__storeI64($l0 + 1488, 4637616900656857088);
__storeI64($l0 + 1480, 4642120500284227584);
__storeI328($l0, 0);
__storeI328($l0 + 1506, 0);
__storeI64($l0 + 1496, 4611686018427387904);
break 2;
} while (false);
F1861::run(($l4 + 1576) & 0xFFFFFFFF, $l1, $l2, 1246968);
$l6 = 0;
$l7 = 1097345;
$l8 = 1097345;
$l9 = 0;
$l10 = 0;
do {
$t2 = __loadI328U($l4 + 1576);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = __loadI64($l4 + 1600);
$l10 = $t4;
$t5 = __loadI64($l4 + 1592);
$l5 = $t5;
$t6 = __loadI32($l4 + 1588);
$l9 = $t6;
$t7 = __loadI32($l4 + 1584);
$l8 = $t7;
} while (false);
__storeI64($l4 + 3208, $l10);
__storeI64($l4 + 3200, $l5);
__storeI32($l4 + 3196, $l9);
__storeI32($l4 + 3192, $l8);
F1861::run(($l4 + 1544) & 0xFFFFFFFF, $l1, $l2, 1240288);
$l5 = 0;
$l10 = 0;
do {
$t8 = __loadI328U($l4 + 1544);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$t10 = __loadI64($l4 + 1568);
$l10 = $t10;
$t11 = __loadI64($l4 + 1560);
$l5 = $t11;
$t12 = __loadI32($l4 + 1556);
$l6 = $t12;
$t13 = __loadI32($l4 + 1552);
$l7 = $t13;
} while (false);
__storeI64($l4 + 3184, $l10);
__storeI64($l4 + 3176, $l5);
__storeI32($l4 + 3172, $l6);
__storeI32($l4 + 3168, $l7);
__storeI64($l4 + 3148, 0);
__storeI32($l4 + 3144, 1097345);
__storeI64($l4 + 3156, 0);
__storeI32($l4 + 3164, 0);
F193::run(($l4 + 3192) & 0xFFFFFFFF, ($l4 + 3144) & 0xFFFFFFFF);
F188::run(($l4 + 3144) & 0xFFFFFFFF, 1093900, 1, 4114901801);
F193::run(($l4 + 3168) & 0xFFFFFFFF, ($l4 + 3144) & 0xFFFFFFFF);
F1706::run(($l4 + 40) & 0xFFFFFFFF, ($l4 + 3144) & 0xFFFFFFFF);
__storeI32($l4 + 3124, 0);
$t14 = __loadI64($l4 + 56);
$l5 = $t14;
__storeI64($l4 + 3136, $l5);
$t15 = __loadI64($l4 + 48);
__storeI64($l4 + 3128, $t15);
$t16 = __loadI32($l4 + 40);
__storeI32($l4 + 3120, $t16);
do {
$t17 = __loadI64($l4 + 3160);
$t18 = ($t17 < 1);
if ($t18) { break 1; }
F64::run(($l4 + 3144) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
$t19 = F344::run(($l4 + 3120) & 0xFFFFFFFF, 1226992);
$t20 = (($t19 & 1) === 0);
if ($t20) { break 1; }
$t21 = ($l5 < 1);
if ($t21) { break 2; }
F64::run(($l4 + 3120) & 0xFFFFFFFF);
break 2;
} while (false);
$t22 = F344::run(($l4 + 3120) & 0xFFFFFFFF, 1227064);
$l6 = $t22;
do {
$t23 = ($l5 < 1);
if ($t23) { break 1; }
F64::run(($l4 + 3120) & 0xFFFFFFFF);
} while (false);
$t24 = $l6 & 1;
if ($t24) { break 1; }
$l11 = 16.0;
break 2;
} while (false);
do {
do {
$t25 = (($l3 & 1) === 0);
if ($t25) { break 1; }
F1356::run(($l4 + 1648) & 0xFFFFFFFF, $l1, 0.0, 0.0);
break 2;
} while (false);
F314::run(($l4 + 1648) & 0xFFFFFFFF);
} while (false);
$t26 = F1707::run($l1, $l2, ($l4 + 1648) & 0xFFFFFFFF, $l3);
$l11 = $t26;
do {
do {
do {
$t27 = (($l3 & 1) === 0);
if ($t27) { break 1; }
$t28 = __loadI64($l1 + 248);
$l5 = __add64($t28, 1);
$l6 = 4294967272;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __add64($l5, -1);
$t29 = ($l5 === 0);
if ($t29) { break 3; }
$t30 = __loadI32($l1 + 240);
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$t31 = F1943::run(($t30 + $l6) & 0xFFFFFFFF);
$t32 = (($t31 & 1) === 0);
if ($t32) { continue 1; }
break 4;
}
} while (false);
F341::run(($l4 + 1648) & 0xFFFFFFFF);
break 3;
} while (false);
$l6 = 1;
$t33 = F1943::run(($l1 + 192) & 0xFFFFFFFF);
$t34 = (($t33 & 1) === 0);
if ($t34) { break 3; }
} while (false);
F341::run(($l4 + 1648) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 72) & 0xFFFFFFFF, ($l4 + 1648) & 0xFFFFFFFF, 1472);
} while (false);
$t35 = __loadF64($l1 + 264);
$l12 = $t35;
F1944::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 3192) & 0xFFFFFFFF, $l11, $l12);
$t36 = __loadI64($l4 + 32);
$l13 = $t36;
$t37 = __loadI64($l4 + 24);
$l5 = $t37;
do {
$t38 = __loadI64($l4 + 3208);
$t39 = ($t38 < 1);
if ($t39) { break 1; }
F64::run(($l4 + 3192) & 0xFFFFFFFF);
} while (false);
F1944::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 3168) & 0xFFFFFFFF, $l11, $l12);
$t40 = __loadI64($l4 + 16);
$l14 = $t40;
$t41 = __loadI64($l4 + 8);
$l10 = $t41;
do {
$t42 = __loadI64($l4 + 3184);
$t43 = ($t42 < 1);
if ($t43) { break 1; }
F64::run(($l4 + 3168) & 0xFFFFFFFF);
} while (false);
F1945::run(($l4 + 1608) & 0xFFFFFFFF, $l1, $l2);
$l2 = (int)(($l10 !== 0));
$l7 = (int)(($l5 !== 0));
$l11 = \unpack('e', \pack('q', $l14))[1];
$t44 = __loadI328U($l4 + 1608);
$l1 = $t44;
$l15 = \unpack('e', \pack('q', $l13))[1];
$l12 = $l15;
do {
do {
do {
do {
do {
do {
$t45 = ($l5 === 1);
if ($t45) { break 1; }
$l12 = 225.0;
$t46 = (($l1 & 255) === 0);
if ($t46) { break 1; }
$t47 = ($l10 !== 1);
if ($t47) { break 1; }
$t48 = __loadF64($l4 + 1632);
$t49 = __loadF64($l4 + 1640);
$l12 = (__fdiv($t48, $t49)) * $l11;
break 2;
} while (false);
$t50 = ($l10 === 1);
if ($t50) { break 1; }
$t51 = (($l1 & 255) === 0);
if ($t51) { break 2; }
$t52 = __loadF64($l4 + 1640);
$t53 = __loadF64($l4 + 1632);
$l11 = __fdiv($t52, $t53);
do {
$t54 = ($l5 !== 1);
if ($t54) { break 1; }
$l11 = $l11 * $l15;
break 2;
} while (false);
$l11 = $l11 * (225.0);
} while (false);
do {
$t55 = ($l5 === 0);
if ($t55) { break 1; }
$t56 = ($l10 !== 0);
if ($t56) { break 3; }
} while (false);
$t57 = (($l1 & 255) === 0);
if ($t57) { break 3; }
$t58 = __loadF64($l4 + 1632);
$t59 = __loadF64($l4 + 1640);
$l15 = __fdiv($t58, $t59);
break 4;
} while (false);
$l11 = 112.5;
$t60 = ($l5 === 0);
if ($t60) { break 2; }
$t61 = ($l10 === 0);
if ($t61) { break 2; }
} while (false);
$l15 = (($l11 > (0.0))) ? (__fdiv($l12, $l11)) : (1.0);
break 2;
} while (false);
$l15 = 0.0;
$t62 = $l3 & 1;
if ($t62) { break 1; }
$l15 = (($l11 > (0.0))) ? (__fdiv($l12, $l11)) : (2.0);
} while (false);
__storeI328($l0 + 1505, $l2);
__storeI328($l0 + 1504, $l7);
__storeF64($l0 + 1488, $l11);
__storeF64($l0 + 1480, $l12);
__storeI328($l0 + 1506, $l1);
__storeF64($l0 + 1496, $l15);
__storeI328($l0, $l6);
__copy($__bloodpdfEngineM, ($l0 + 1) & 0xFFFFFFFF, ($l4 + 65) & 0xFFFFFFFF, 1479);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 3216) & 0xFFFFFFFF;
}
}
