<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1907 {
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
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI32($l0);
$l5 = $t0;
do {
$t1 = __loadI64($l0 + 8);
$l6 = $t1;
$l7 = (__ltu64(13, $l6)) ? $l6 : 13;
$t2 = __loadI64($l0 + 16);
$l8 = $t2;
$t3 = !__ltu64($l8, $l7);
if ($t3) { break 1; }
$l9 = $l8 << (1 & 63);
F138::run(($l4 + 104) & 0xFFFFFFFF, $l5, $l6, $l8, 4, (($l8 < 1)) ? $l7 : ((__ltu64($l9, $l7)) ? $l7 : $l9), 0, 2857257263);
$t4 = __loadI32($l4 + 104);
$l5 = $t4;
$t5 = __loadI64($l4 + 120);
__storeI64($l0 + 16, $t5);
__storeI64($l0 + 8, $l6);
__storeI32($l0, $l5);
} while (false);
do {
$t6 = ($l5 === 0);
if ($t6) { break 1; }
$t7 = ($l6 === 0);
if ($t7) { break 1; }
__storeI64($l0 + 8, 0);
} while (false);
$l10 = ($l0 + 24) & 0xFFFFFFFF;
$t8 = __loadI32($l0 + 24);
$l5 = $t8;
do {
$t9 = __loadI64($l0 + 32);
$l6 = $t9;
$l8 = (__ltu64(13, $l6)) ? $l6 : 13;
$t10 = __loadI64($l0 + 40);
$l7 = $t10;
$t11 = !__ltu64($l7, $l8);
if ($t11) { break 1; }
$l9 = $l7 << (1 & 63);
F138::run(($l4 + 80) & 0xFFFFFFFF, $l5, $l6, $l7, 24, (($l7 < 1)) ? $l8 : ((__ltu64($l9, $l8)) ? $l8 : $l9), 0, 2857257263);
$t12 = __loadI32($l4 + 80);
$l5 = $t12;
$t13 = __loadI64($l4 + 96);
$l7 = $t13;
__storeI64($l10 + 16, $l7);
__storeI64($l10 + 8, $l6);
__storeI32($l10, $l5);
} while (false);
do {
$t14 = ($l5 === 0);
if ($t14) { break 1; }
$t15 = ($l6 === 0);
if ($t15) { break 1; }
do {
$t16 = ($l7 === 0);
if ($t16) { break 1; }
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l6 === 0);
if ($t17) { break 2; }
$t18 = __loadI32($l5);
$t19 = __loadI64($l5 + 8);
$t20 = __loadI64($l5 + 16);
F417::run($t18, $t19, $t20);
$l6 = __add64($l6, -1);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 32, 0);
break 2;
} while (false);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10, 0);
} while (false);
$t21 = __loadI32($l0 + 96);
$l5 = $t21;
do {
$t22 = __loadI64($l0 + 104);
$l6 = $t22;
$l7 = (__ltu64(13, $l6)) ? $l6 : 13;
$t23 = __loadI64($l0 + 112);
$l8 = $t23;
$t24 = !__ltu64($l8, $l7);
if ($t24) { break 1; }
$l9 = $l8 << (1 & 63);
F138::run(($l4 + 56) & 0xFFFFFFFF, $l5, $l6, $l8, 4, (($l8 < 1)) ? $l7 : ((__ltu64($l9, $l7)) ? $l7 : $l9), 0, 2857257263);
$t25 = __loadI32($l4 + 56);
$l5 = $t25;
$t26 = __loadI64($l4 + 72);
__storeI64($l0 + 112, $t26);
__storeI64($l0 + 104, $l6);
__storeI32($l0 + 96, $l5);
} while (false);
do {
$t27 = ($l5 === 0);
if ($t27) { break 1; }
$t28 = ($l6 === 0);
if ($t28) { break 1; }
__storeI64($l0 + 104, 0);
} while (false);
$t29 = __loadI32($l0);
$l5 = $t29;
do {
$t30 = __loadI64($l0 + 8);
$l6 = $t30;
$t31 = __loadI64($l0 + 16);
$l7 = $t31;
$t32 = __ltu64($l6, $l7);
if ($t32) { break 1; }
F68::run(($l4 + 40) & 0xFFFFFFFF, $l5, $l6, $l7, 4, 2857257263);
$t33 = __loadI32($l4 + 40);
$l5 = $t33;
$t34 = __loadI64($l4 + 48);
$l7 = $t34;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l7);
__storeI32($l0, $l5);
} while (false);
__storeI64($l0 + 8, __add64($l6, 1));
__storeI32((($l5 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l1);
$t35 = __loadI32($l0 + 24);
$l5 = $t35;
do {
$t36 = __loadI64($l0 + 32);
$l6 = $t36;
$t37 = __loadI64($l0 + 40);
$l7 = $t37;
$t38 = __ltu64($l6, $l7);
if ($t38) { break 1; }
F68::run(($l4 + 24) & 0xFFFFFFFF, $l5, $l6, $l7, 24, 2857257263);
$t39 = __loadI32($l4 + 24);
$l5 = $t39;
$t40 = __loadI64($l4 + 32);
$l7 = $t40;
__storeI64($l0 + 24, 0);
__storeI64($l0 + 40, $l7);
__storeI32($l0 + 24, $l5);
} while (false);
__storeI64($l0 + 32, __add64($l6, 1));
$l5 = ($l5 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t41 = __loadI64($l2 + 16);
__storeI64($l5 + 16, $t41);
$t42 = __loadI64($l2 + 8);
__storeI64($l5 + 8, $t42);
$t43 = __loadI64($l2);
__storeI64($l5, $t43);
$t44 = __loadI32($l0 + 96);
$l5 = $t44;
$l2 = ($l3 & 0xFFFFFFFF);
do {
$t45 = __loadI64($l0 + 104);
$l6 = $t45;
$t46 = __loadI64($l0 + 112);
$l7 = $t46;
$t47 = __ltu64($l6, $l7);
if ($t47) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l6, $l7, 4, 2857257263);
$t48 = __loadI32($l4 + 8);
$l5 = $t48;
$t49 = __loadI64($l4 + 16);
$l7 = $t49;
__storeI64($l0 + 96, 0);
__storeI64($l0 + 112, $l7);
__storeI32($l0 + 96, $l5);
} while (false);
__storeI64($l0 + 104, __add64($l6, 1));
__storeI32((($l5 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
$t50 = F720::run(2, 8, 2857257263);
$l5 = ($t50 & 0xFFFFFFFF);
__storeI64($l5, ((__shru64($l3, 25)) & 127) | -9187201950435737600);
__storeI64($l5 + 8, -9187201950435737472);
do {
$t51 = __loadI64($l0 + 64);
$t52 = ($t51 === 0);
if ($t52) { break 1; }
$t53 = __loadI6432U($l0 + 48);
F70::run($t53);
} while (false);
__storeI64($l0 + 64, 2);
__storeI64($l0 + 56, 2);
__storeI32($l0 + 52, 0);
__storeI32($l0 + 48, $l5);
$t54 = F721::run(16, 4, 2857257263);
$l6 = $t54;
do {
$t55 = __loadI64($l0 + 88);
$t56 = ($t55 === 0);
if ($t56) { break 1; }
$t57 = __loadI6432U($l0 + 72);
F70::run($t57);
} while (false);
__storeI64($l0 + 120, 11);
__storeI64($l0 + 88, 16);
__storeI64($l0 + 80, 16);
__storeI32($l0 + 76, 0);
__storeI6432($l0 + 72, $l6);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
}
}
