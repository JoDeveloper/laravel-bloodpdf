<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2151 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l11 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
__storeI64($l11 + 72, 0);
__storeI64($l11 + 64, 0);
__storeI64($l11 + 56, 0);
$l12 = (__ltu64($l5, 8)) ? $l5 : 8;
F285::run(($l11 + 56) & 0xFFFFFFFF, $l12);
$t0 = __loadI64($l11 + 64);
$l5 = $t0;
$l13 = __mul32((($l5 & 0xFFFFFFFF)), 24);
$t1 = __loadI64($l11 + 72);
$l14 = $t1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l12 === 0);
if ($t2) { break 2; }
$t3 = __loadI64($l4 + 16);
$l15 = $t3;
__storeI64($l11 + 48, $l15);
$t4 = __loadI64($l4 + 8);
__storeI64($l11 + 40, $t4);
$t5 = __loadI64($l4);
__storeI64($l11 + 32, $t5);
do {
do {
$t6 = ($l15 > 0);
if ($t6) { break 1; }
$t7 = ($l15 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F179::run(($l11 + 32) & 0xFFFFFFFF);
} while (false);
$t8 = __loadI32($l11 + 56);
$l16 = $t8;
do {
$t9 = __ltu64($l5, $l14);
if ($t9) { break 1; }
F68::run(($l11 + 16) & 0xFFFFFFFF, $l16, $l5, $l14, 24, 3165060921);
__storeI64($l11 + 56, 0);
$t10 = __loadI32($l11 + 16);
$l16 = $t10;
__storeI32($l11 + 56, $l16);
$t11 = __loadI64($l11 + 24);
$l14 = $t11;
} while (false);
$l16 = ($l16 + $l13) & 0xFFFFFFFF;
$t12 = __loadI64($l11 + 48);
__storeI64($l16 + 16, $t12);
$t13 = __loadI64($l11 + 40);
__storeI64($l16 + 8, $t13);
$t14 = __loadI64($l11 + 32);
__storeI64($l16, $t14);
$l12 = __add64($l12, -1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l13 = ($l13 + 24) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
__storeI32($l11 + 112, $l6);
$t15 = __loadI32($l11 + 56);
$l4 = $t15;
__storeI64($l11 + 152, $l14);
__storeI64($l11 + 144, $l5);
__storeI32($l11 + 136, $l4);
__storeI64($l11 + 120, $l7);
__storeI64($l11 + 128, $l8);
do {
do {
$t16 = F2144::run($l0, $l1, $l2, $l3, ($l11 + 136) & 0xFFFFFFFF, ($l11 + 112) & 0xFFFFFFFF, $l10);
$l5 = $t16;
$t17 = ($l5 !== 0);
if ($t17) { break 1; }
$t18 = __loadI32($l11 + 112);
$t19 = __loadI64($l11 + 120);
$t20 = __loadI64($l11 + 128);
F2091::run($t18, $t19, $t20);
$t21 = __loadI32($l11 + 136);
$t22 = __loadI64($l11 + 144);
$t23 = __loadI64($l11 + 152);
F2092::run($t21, $t22, $t23);
break 2;
} while (false);
$t24 = __loadI64($l11 + 152);
__storeI64($l11 + 104, $t24);
$t25 = __loadI64($l11 + 144);
__storeI64($l11 + 96, $t25);
$t26 = __loadI64($l11 + 136);
__storeI64($l11 + 88, $t26);
$t27 = __loadI32($l9);
$l4 = $t27;
do {
$t28 = __loadI64($l9 + 8);
$l12 = $t28;
$t29 = __loadI64($l9 + 16);
$l15 = $t29;
$t30 = __ltu64($l12, $l15);
if ($t30) { break 1; }
F68::run($l11, $l4, $l12, $l15, 56, 1583044579);
$t31 = __loadI32($l11);
$l4 = $t31;
$t32 = __loadI64($l11 + 8);
$l15 = $t32;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l15);
__storeI32($l9, $l4);
} while (false);
__storeI64($l9 + 8, __add64($l12, 1));
$l4 = ($l4 + (__mul32((($l12 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI328($l4, 5);
$t33 = __loadI64($l11 + 81);
__storeI64($l4 + 1, $t33);
$t34 = __loadI64($l11 + 89);
__storeI64($l4 + 9, $t34);
$t35 = __loadI64($l11 + 97);
__storeI64($l4 + 17, $t35);
$t36 = __loadI64($l11 + 104);
__storeI64($l4 + 24, $t36);
$t37 = __loadI64($l11 + 112);
__storeI64($l4 + 32, $t37);
$t38 = __loadI64($l11 + 120);
__storeI64($l4 + 40, $t38);
$t39 = __loadI64($l11 + 128);
__storeI64($l4 + 48, $t39);
} while (false);
$__bloodpdfEngineG0 = ($l11 + 160) & 0xFFFFFFFF;
return $l5;
}
}
