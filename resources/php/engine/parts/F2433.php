<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2433 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 848) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadI32($l1 + 96);
$l6 = $t0;
do {
$t1 = __loadI3216U($l1 + 100);
$l7 = $t1;
$t2 = ($l7 === 0);
if ($t2) { break 1; }
$l8 = $l7;
$l9 = $l6;
$t3 = __loadI64($l2 + 216);
$l10 = $t3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l8 === 0);
if ($t4) { break 2; }
$t5 = F1110::run($l2, $l9);
$l8 = __add64($l8, -1);
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
$l6 = ($l10 & 0xFFFFFFFF);
} while (false);
$l11 = 4294967295;
do {
$t6 = __loadI32($l1 + 92);
$l12 = $t6;
$t7 = ($l12 === 4294967295);
if ($t7) { break 1; }
$t8 = __loadI64($l3 + 8);
$l8 = $t8;
$t9 = !__ltu64($l12, $l8);
if ($t9) { break 1; }
$t10 = __loadI32($l3);
__copy($__bloodpdfEngineM, ($l5 + 128) & 0xFFFFFFFF, ($t10 + (__mul32($l12, 696))) & 0xFFFFFFFF, 696);
F597::run(($l5 + 128) & 0xFFFFFFFF);
$t11 = F74::run($l3, 696, 3836362177);
__copy($__bloodpdfEngineM, $t11, ($l5 + 128) & 0xFFFFFFFF, 696);
$l11 = ($l8 & 0xFFFFFFFF);
} while (false);
$l12 = 0;
$l9 = 0;
do {
do {
$t12 = ($l4 <= 255);
if ($t12) { break 1; }
$l10 = 0;
$l13 = 0;
break 2;
} while (false);
$l12 = 0;
$l10 = 0;
$l13 = 0;
$t13 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$l8 = $t13;
$t14 = ($l8 === 0);
if ($t14) { break 1; }
F78::run($l5, 0, 0, 0, 104, $l8, 0, 3836362177);
__storeI64($l5 + 832, 0);
__storeI32($l5 + 828, 0);
$t15 = __loadI64($l5 + 16);
__storeI64($l5 + 840, $t15);
$t16 = __loadI64($l5);
__storeI6432($l5 + 824, $t16);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t17 = __loadI32($l1 + 32);
$l12 = $t17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l8 === 0);
if ($t18) { break 2; }
F2433::run(($l5 + 24) & 0xFFFFFFFF, $l12, $l2, $l3, $l4);
$l8 = __add64($l8, -1);
$l12 = ($l12 + 104) & 0xFFFFFFFF;
F114::run(($l5 + 824) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t19 = __loadI64($l5 + 840);
$l9 = $t19;
$t20 = __loadI64($l5 + 832);
$l10 = $t20;
$t21 = __loadI32($l5 + 828);
$l12 = $t21;
$t22 = __loadI32($l5 + 824);
$l13 = $t22;
} while (false);
__storeI32($l0 + 92, $l11);
$t23 = __loadI64($l1);
__storeI64($l0, $t23);
$t24 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t24);
$t25 = __loadI64($l1 + 16);
__storeI64($l0 + 16, $t25);
$t26 = __loadI64($l1 + 24);
__storeI64($l0 + 24, $t26);
$t27 = __loadI3216U($l1 + 102);
__storeI3216($l0 + 102, $t27);
$t28 = __loadI32($l1 + 88);
__storeI32($l0 + 88, $t28);
$t29 = __loadI64($l1 + 80);
__storeI64($l0 + 80, $t29);
$t30 = __loadF64($l1 + 72);
$l14 = $t30;
$t31 = __loadF64($l1 + 64);
$l15 = $t31;
$t32 = __loadF64($l1 + 56);
$l16 = $t32;
__storeI3216($l0 + 100, $l7);
__storeI32($l0 + 96, $l6);
__storeF64($l0 + 56, $l16);
__storeF64($l0 + 64, $l15);
__storeF64($l0 + 72, $l14);
__storeI32($l0 + 32, $l13);
__storeI32($l0 + 36, $l12);
__storeI64($l0 + 40, $l10);
__storeI64($l0 + 48, $l9);
$__bloodpdfEngineG0 = ($l5 + 848) & 0xFFFFFFFF;
}
}
