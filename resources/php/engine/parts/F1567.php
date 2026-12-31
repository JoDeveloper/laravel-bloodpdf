<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1567 {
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
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 832) & 0xFFFFFFFF;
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
$t5 = F1361::run($l2, $l9);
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
$l13 = $t10;
__copy($__bloodpdfEngineM, ($l5 + 160) & 0xFFFFFFFF, ($l13 + (__mul32($l12, 672))) & 0xFFFFFFFF, 672);
F1568::run(($l5 + 160) & 0xFFFFFFFF);
$l11 = ($l8 & 0xFFFFFFFF);
do {
$t11 = __loadI64($l3 + 16);
$l9 = $t11;
$t12 = __ltu64($l8, $l9);
if ($t12) { break 1; }
F180::run(($l5 + 40) & 0xFFFFFFFF, $l13, $l8, $l9, 672, 3836362177);
$t13 = __loadI32($l5 + 40);
$l13 = $t13;
$t14 = __loadI64($l5 + 48);
$l9 = $t14;
__storeI64($l3, 0);
__storeI64($l3 + 16, $l9);
__storeI32($l3, $l13);
} while (false);
__copy($__bloodpdfEngineM, ($l13 + (__mul32($l11, 672))) & 0xFFFFFFFF, ($l5 + 160) & 0xFFFFFFFF, 672);
__storeI64($l3 + 8, __add64($l8, 1));
} while (false);
$l9 = 0;
do {
do {
$t15 = ($l4 <= 127);
if ($t15) { break 1; }
$l8 = 0;
$l13 = 0;
break 2;
} while (false);
$l8 = 0;
$l13 = 0;
$t16 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$l10 = $t16;
$t17 = ($l10 === 0);
if ($t17) { break 1; }
$l12 = 0;
$l8 = 0;
F138::run(($l5 + 16) & 0xFFFFFFFF, 0, 0, 0, 104, $l10, 0, 3836362177);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t18 = __loadI32($l1 + 32);
$l14 = $t18;
$t19 = __loadI32($l5 + 16);
$l13 = $t19;
$t20 = __loadI64($l5 + 32);
$l9 = $t20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t21 = ($l10 !== $l8);
if ($t21) { break 1; }
$l8 = $l10;
break 3;
} while (false);
F1567::run(($l5 + 56) & 0xFFFFFFFF, ($l14 + $l12) & 0xFFFFFFFF, $l2, $l3, $l4);
do {
$t22 = __ltu64($l8, $l9);
if ($t22) { break 1; }
F68::run($l5, $l13, $l8, $l9, 104, 3836362177);
$t23 = __loadI32($l5);
$l13 = $t23;
$t24 = __loadI64($l5 + 8);
$l9 = $t24;
} while (false);
__copy($__bloodpdfEngineM, ($l13 + $l12) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF, 104);
$l8 = __add64($l8, 1);
$l12 = ($l12 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI32($l0 + 92, $l11);
$t25 = __loadI64($l1);
__storeI64($l0, $t25);
$t26 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t26);
$t27 = __loadI64($l1 + 16);
__storeI64($l0 + 16, $t27);
$t28 = __loadI64($l1 + 24);
__storeI64($l0 + 24, $t28);
$t29 = __loadI3216U($l1 + 102);
__storeI3216($l0 + 102, $t29);
$t30 = __loadI32($l1 + 88);
__storeI32($l0 + 88, $t30);
$t31 = __loadI64($l1 + 80);
__storeI64($l0 + 80, $t31);
$t32 = __loadF64($l1 + 72);
$l15 = $t32;
$t33 = __loadF64($l1 + 64);
$l16 = $t33;
$t34 = __loadF64($l1 + 56);
$l17 = $t34;
__storeI3216($l0 + 100, $l7);
__storeI32($l0 + 96, $l6);
__storeF64($l0 + 56, $l17);
__storeF64($l0 + 64, $l16);
__storeF64($l0 + 72, $l15);
__storeI32($l0 + 32, $l13);
__storeI32($l0 + 36, 0);
__storeI64($l0 + 40, $l8);
__storeI64($l0 + 48, $l9);
$__bloodpdfEngineG0 = ($l5 + 832) & 0xFFFFFFFF;
}
}
