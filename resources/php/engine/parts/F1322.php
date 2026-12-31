<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1322 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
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
F138::run(($l4 + 104) & 0xFFFFFFFF, $l5, $l6, $l8, 4, (($l8 < 1)) ? $l7 : ((__ltu64($l9, $l7)) ? $l7 : $l9), 0, 3233599285);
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
$t8 = __loadI32($l0 + 24);
$l5 = $t8;
do {
$t9 = __loadI64($l0 + 32);
$l6 = $t9;
$l7 = (__ltu64(13, $l6)) ? $l6 : 13;
$t10 = __loadI64($l0 + 40);
$l8 = $t10;
$t11 = !__ltu64($l8, $l7);
if ($t11) { break 1; }
$l9 = $l8 << (1 & 63);
F138::run(($l4 + 80) & 0xFFFFFFFF, $l5, $l6, $l8, 24, (($l8 < 1)) ? $l7 : ((__ltu64($l9, $l7)) ? $l7 : $l9), 0, 3233599285);
$t12 = __loadI32($l4 + 80);
$l5 = $t12;
$t13 = __loadI64($l4 + 96);
__storeI64($l0 + 40, $t13);
__storeI64($l0 + 32, $l6);
__storeI32($l0 + 24, $l5);
} while (false);
do {
$t14 = ($l5 === 0);
if ($t14) { break 1; }
$t15 = ($l6 === 0);
if ($t15) { break 1; }
__storeI64($l0 + 32, 0);
} while (false);
$t16 = __loadI32($l0 + 96);
$l5 = $t16;
do {
$t17 = __loadI64($l0 + 104);
$l6 = $t17;
$l7 = (__ltu64(13, $l6)) ? $l6 : 13;
$t18 = __loadI64($l0 + 112);
$l8 = $t18;
$t19 = !__ltu64($l8, $l7);
if ($t19) { break 1; }
$l9 = $l8 << (1 & 63);
F138::run(($l4 + 56) & 0xFFFFFFFF, $l5, $l6, $l8, 4, (($l8 < 1)) ? $l7 : ((__ltu64($l9, $l7)) ? $l7 : $l9), 0, 3233599285);
$t20 = __loadI32($l4 + 56);
$l5 = $t20;
$t21 = __loadI64($l4 + 72);
__storeI64($l0 + 112, $t21);
__storeI64($l0 + 104, $l6);
__storeI32($l0 + 96, $l5);
} while (false);
do {
$t22 = ($l5 === 0);
if ($t22) { break 1; }
$t23 = ($l6 === 0);
if ($t23) { break 1; }
__storeI64($l0 + 104, 0);
} while (false);
$t24 = __loadI32($l0);
$l5 = $t24;
do {
$t25 = __loadI64($l0 + 8);
$l6 = $t25;
$t26 = __loadI64($l0 + 16);
$l7 = $t26;
$t27 = __ltu64($l6, $l7);
if ($t27) { break 1; }
F68::run(($l4 + 40) & 0xFFFFFFFF, $l5, $l6, $l7, 4, 3233599285);
$t28 = __loadI32($l4 + 40);
$l5 = $t28;
$t29 = __loadI64($l4 + 48);
$l7 = $t29;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l7);
__storeI32($l0, $l5);
} while (false);
__storeI64($l0 + 8, __add64($l6, 1));
__storeI32((($l5 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l1);
$t30 = __loadI32($l0 + 24);
$l5 = $t30;
do {
$t31 = __loadI64($l0 + 32);
$l6 = $t31;
$t32 = __loadI64($l0 + 40);
$l7 = $t32;
$t33 = __ltu64($l6, $l7);
if ($t33) { break 1; }
F68::run(($l4 + 24) & 0xFFFFFFFF, $l5, $l6, $l7, 24, 3233599285);
$t34 = __loadI32($l4 + 24);
$l5 = $t34;
$t35 = __loadI64($l4 + 32);
$l7 = $t35;
__storeI64($l0 + 24, 0);
__storeI64($l0 + 40, $l7);
__storeI32($l0 + 24, $l5);
} while (false);
__storeI64($l0 + 32, __add64($l6, 1));
$l5 = ($l5 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t36 = __loadI64($l2 + 16);
__storeI64($l5 + 16, $t36);
$t37 = __loadI64($l2 + 8);
__storeI64($l5 + 8, $t37);
$t38 = __loadI64($l2);
__storeI64($l5, $t38);
$t39 = __loadI32($l0 + 96);
$l2 = $t39;
$l5 = ($l3 & 0xFFFFFFFF);
do {
$t40 = __loadI64($l0 + 104);
$l6 = $t40;
$t41 = __loadI64($l0 + 112);
$l7 = $t41;
$t42 = __ltu64($l6, $l7);
if ($t42) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l2, $l6, $l7, 4, 3233599285);
$t43 = __loadI32($l4 + 8);
$l2 = $t43;
$t44 = __loadI64($l4 + 16);
$l7 = $t44;
__storeI64($l0 + 96, 0);
__storeI64($l0 + 112, $l7);
__storeI32($l0 + 96, $l2);
} while (false);
__storeI64($l0 + 104, __add64($l6, 1));
__storeI32((($l2 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l5);
$t45 = F720::run(2, 8, 3233599285);
$l2 = ($t45 & 0xFFFFFFFF);
__storeI64($l2, ((__shru64($l3, 25)) & 127) | -9187201950435737600);
__storeI64($l2 + 8, -9187201950435737472);
do {
$t46 = __loadI64($l0 + 64);
$t47 = ($t46 === 0);
if ($t47) { break 1; }
$t48 = __loadI6432U($l0 + 48);
F70::run($t48);
} while (false);
__storeI64($l0 + 64, 2);
__storeI64($l0 + 56, 2);
__storeI32($l0 + 52, 0);
__storeI32($l0 + 48, $l2);
$t49 = F721::run(16, 4, 3233599285);
$l6 = $t49;
do {
$t50 = __loadI64($l0 + 88);
$t51 = ($t50 === 0);
if ($t51) { break 1; }
$t52 = __loadI6432U($l0 + 72);
F70::run($t52);
} while (false);
__storeI64($l0 + 120, 11);
__storeI64($l0 + 88, 16);
__storeI64($l0 + 80, 16);
__storeI32($l0 + 76, 0);
__storeI6432($l0 + 72, $l6);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
}
}
