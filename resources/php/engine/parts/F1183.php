<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1183 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l7 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$t0 = __loadI32($l0);
$l8 = $t0;
do {
$t1 = __loadI64($l0 + 8);
$l9 = $t1;
$l10 = (__ltu64(13, $l9)) ? $l9 : 13;
$t2 = __loadI64($l0 + 16);
$l11 = $t2;
$t3 = !__ltu64($l11, $l10);
if ($t3) { break 1; }
$l12 = $l11 << (1 & 63);
F138::run(($l7 + 104) & 0xFFFFFFFF, $l8, $l9, $l11, 24, (($l11 < 1)) ? $l10 : ((__ltu64($l12, $l10)) ? $l10 : $l12), 0, 1651536703);
$t4 = __loadI32($l7 + 104);
$l8 = $t4;
$t5 = __loadI64($l7 + 120);
__storeI64($l0 + 16, $t5);
__storeI64($l0 + 8, $l9);
__storeI32($l0, $l8);
} while (false);
do {
$t6 = ($l8 === 0);
if ($t6) { break 1; }
$t7 = ($l9 === 0);
if ($t7) { break 1; }
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l9 === 0);
if ($t8) { break 2; }
do {
$t9 = __loadI64((($l8 + 16) & 0xFFFFFFFF));
$t10 = ($t9 < 1);
if ($t10) { break 1; }
F61::run($l8);
} while (false);
$l9 = __add64($l9, -1);
$l8 = ($l8 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 8, 0);
} while (false);
$t11 = __loadI32($l0 + 24);
$l8 = $t11;
do {
$t12 = __loadI64($l0 + 32);
$l9 = $t12;
$l10 = (__ltu64(13, $l9)) ? $l9 : 13;
$t13 = __loadI64($l0 + 40);
$l11 = $t13;
$t14 = !__ltu64($l11, $l10);
if ($t14) { break 1; }
$l12 = $l11 << (1 & 63);
F138::run(($l7 + 80) & 0xFFFFFFFF, $l8, $l9, $l11, 80, (($l11 < 1)) ? $l10 : ((__ltu64($l12, $l10)) ? $l10 : $l12), 0, 1651536703);
$t15 = __loadI32($l7 + 80);
$l8 = $t15;
$t16 = __loadI64($l7 + 96);
__storeI64($l0 + 40, $t16);
__storeI64($l0 + 32, $l9);
__storeI32($l0 + 24, $l8);
} while (false);
do {
$t17 = ($l8 === 0);
if ($t17) { break 1; }
$t18 = ($l9 === 0);
if ($t18) { break 1; }
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l9 === 0);
if ($t19) { break 2; }
$l9 = __add64($l9, -1);
F1070::run($l8);
$l8 = ($l8 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 32, 0);
} while (false);
$t20 = __loadI32($l0 + 96);
$l8 = $t20;
do {
$t21 = __loadI64($l0 + 104);
$l9 = $t21;
$l10 = (__ltu64(13, $l9)) ? $l9 : 13;
$t22 = __loadI64($l0 + 112);
$l11 = $t22;
$t23 = !__ltu64($l11, $l10);
if ($t23) { break 1; }
$l12 = $l11 << (1 & 63);
F138::run(($l7 + 56) & 0xFFFFFFFF, $l8, $l9, $l11, 4, (($l11 < 1)) ? $l10 : ((__ltu64($l12, $l10)) ? $l10 : $l12), 0, 1651536703);
$t24 = __loadI32($l7 + 56);
$l8 = $t24;
$t25 = __loadI64($l7 + 72);
__storeI64($l0 + 112, $t25);
__storeI64($l0 + 104, $l9);
__storeI32($l0 + 96, $l8);
} while (false);
do {
$t26 = ($l8 === 0);
if ($t26) { break 1; }
$t27 = ($l9 === 0);
if ($t27) { break 1; }
__storeI64($l0 + 104, 0);
} while (false);
$t28 = __loadI32($l0);
$l8 = $t28;
do {
$t29 = __loadI64($l0 + 8);
$l9 = $t29;
$t30 = __loadI64($l0 + 16);
$l10 = $t30;
$t31 = __ltu64($l9, $l10);
if ($t31) { break 1; }
F68::run(($l7 + 40) & 0xFFFFFFFF, $l8, $l9, $l10, 24, 1651536703);
$t32 = __loadI32($l7 + 40);
$l8 = $t32;
$t33 = __loadI64($l7 + 48);
$l10 = $t33;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l10);
__storeI32($l0, $l8);
} while (false);
__storeI64($l0 + 8, __add64($l9, 1));
$l8 = ($l8 + (__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l8 + 16, $l4);
__storeI64($l8 + 8, $l3);
__storeI32($l8 + 4, $l2);
__storeI32($l8, $l1);
$t34 = __loadI32($l0 + 24);
$l8 = $t34;
do {
$t35 = __loadI64($l0 + 32);
$l9 = $t35;
$t36 = __loadI64($l0 + 40);
$l4 = $t36;
$t37 = __ltu64($l9, $l4);
if ($t37) { break 1; }
F68::run(($l7 + 24) & 0xFFFFFFFF, $l8, $l9, $l4, 80, 1651536703);
$t38 = __loadI32($l7 + 24);
$l8 = $t38;
$t39 = __loadI64($l7 + 32);
$l4 = $t39;
__storeI64($l0 + 24, 0);
__storeI64($l0 + 40, $l4);
__storeI32($l0 + 24, $l8);
} while (false);
__copy($__bloodpdfEngineM, ($l8 + (__mul32((($l9 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF, $l5, 80);
__storeI64($l0 + 32, __add64($l9, 1));
$l2 = ($l6 & 0xFFFFFFFF);
$t40 = __loadI32($l0 + 96);
$l8 = $t40;
do {
$t41 = __loadI64($l0 + 104);
$l9 = $t41;
$t42 = __loadI64($l0 + 112);
$l4 = $t42;
$t43 = __ltu64($l9, $l4);
if ($t43) { break 1; }
F68::run(($l7 + 8) & 0xFFFFFFFF, $l8, $l9, $l4, 4, 1651536703);
$t44 = __loadI32($l7 + 8);
$l8 = $t44;
$t45 = __loadI64($l7 + 16);
$l4 = $t45;
__storeI64($l0 + 96, 0);
__storeI64($l0 + 112, $l4);
__storeI32($l0 + 96, $l8);
} while (false);
__storeI64($l0 + 104, __add64($l9, 1));
__storeI32((($l8 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
$t46 = F720::run(2, 8, 1651536703);
$l8 = ($t46 & 0xFFFFFFFF);
__storeI64($l8, ((__shru64($l6, 25)) & 127) | -9187201950435737600);
__storeI64($l8 + 8, -9187201950435737472);
do {
$t47 = __loadI64($l0 + 64);
$t48 = ($t47 === 0);
if ($t48) { break 1; }
$t49 = __loadI6432U($l0 + 48);
F70::run($t49);
} while (false);
__storeI64($l0 + 64, 2);
__storeI64($l0 + 56, 2);
__storeI32($l0 + 52, 0);
__storeI32($l0 + 48, $l8);
$t50 = F721::run(16, 4, 1651536703);
$l9 = $t50;
do {
$t51 = __loadI64($l0 + 88);
$t52 = ($t51 === 0);
if ($t52) { break 1; }
$t53 = __loadI6432U($l0 + 72);
F70::run($t53);
} while (false);
__storeI64($l0 + 120, 11);
__storeI64($l0 + 88, 16);
__storeI64($l0 + 80, 16);
__storeI32($l0 + 76, 0);
__storeI6432($l0 + 72, $l9);
$__bloodpdfEngineG0 = ($l7 + 128) & 0xFFFFFFFF;
}
}
