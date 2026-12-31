<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1288 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l15 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l15;
$l16 = (float)__s32($l7);
$l17 = 65535;
do {
$t0 = ($l8 == (0.0));
if ($t0) { break 1; }
$t1 = F1217::run($l8 + $l16);
$l17 = __sat_s32($t1);
$l17 = (($l17 === $l7)) ? 4294967295 : ((((($l17 + 4294901762) & 0xFFFFFFFF) < 4294901763)) ? 4294967295 : $l17);
} while (false);
$l8 = $l11 + (($l5 & 1) ? $l13 : (0.0));
$t2 = F240::run($l0, $l3, $l4, $l17);
$l5 = $t2;
do {
do {
do {
do {
$t3 = (($l6 & 1) === 0);
if ($t3) { break 1; }
$t4 = __loadI64($l2 + 8);
$l18 = $t4;
$l7 = ((($l18 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t5 = __loadI64($l2 + 16);
$l19 = $t5;
$l20 = -(__f32($l12));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l10 === 0);
if ($t6) { break 3; }
$t7 = __loadI32($l9);
$t8 = F240::run($l0, 65535, $t7, 65535);
F1287::run($l1, $t8);
$t9 = __loadI32($l2);
$l6 = $t9;
do {
$t10 = __ltu64($l18, $l19);
if ($t10) { break 1; }
F68::run(($l15 + 16) & 0xFFFFFFFF, $l6, $l18, $l19, 4, 358178789);
$t11 = __loadI32($l15 + 16);
$l6 = $t11;
$t12 = __loadI64($l15 + 24);
$l19 = $t12;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l19);
__storeI32($l2, $l6);
} while (false);
$l18 = __add64($l18, 1);
__storeI64($l2 + 8, $l18);
__storeF32((($l6 + $l7) & 0xFFFFFFFF), $l20);
do {
$t13 = ($l12 == (0.0));
if ($t13) { break 1; }
__storeI328($l14, 1);
} while (false);
$l10 = __add64($l10, -1);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1287::run($l1, $l5);
$t14 = __loadI32($l2);
$l6 = $t14;
do {
$t15 = __loadI64($l2 + 8);
$l21 = $t15;
$t16 = __loadI64($l2 + 16);
$l19 = $t16;
$t17 = __ltu64($l21, $l19);
if ($t17) { break 1; }
F68::run(($l15 + 48) & 0xFFFFFFFF, $l6, $l21, $l19, 4, 358178789);
$t18 = __loadI32($l15 + 48);
$l6 = $t18;
$t19 = __loadI64($l15 + 56);
$l19 = $t19;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l19);
__storeI32($l2, $l6);
} while (false);
$l18 = __add64($l21, 1);
__storeI64($l2 + 8, $l18);
$l7 = ((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
__storeI32((($l6 + $l7) & 0xFFFFFFFF), 0);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l20 = -(__f32($l12));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l10 === 0);
if ($t20) { break 3; }
$t21 = __loadI32($l9);
$t22 = F240::run($l0, 65535, $t21, 65535);
F1287::run($l1, $t22);
do {
$t23 = __ltu64($l18, $l19);
if ($t23) { break 1; }
F68::run(($l15 + 32) & 0xFFFFFFFF, $l6, $l18, $l19, 4, 358178789);
$t24 = __loadI32($l15 + 32);
$l6 = $t24;
$t25 = __loadI64($l15 + 40);
$l19 = $t25;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l19);
__storeI32($l2, $l6);
} while (false);
__storeF32((($l6 + $l7) & 0xFFFFFFFF), $l20);
$l18 = __add64($l18, 1);
__storeI64($l2 + 8, $l18);
do {
$t26 = ($l12 == (0.0));
if ($t26) { break 1; }
__storeI328($l14, 1);
} while (false);
$l10 = __add64($l10, -1);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1287::run($l1, $l5);
$l20 = __f32($l8);
$t27 = __loadI32($l2);
$l9 = $t27;
do {
$t28 = __ltu64($l18, $l19);
if ($t28) { break 1; }
F68::run($l15, $l9, $l18, $l19, 4, 358178789);
$t29 = __loadI32($l15);
$l9 = $t29;
$t30 = __loadI64($l15 + 8);
$l10 = $t30;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l10);
__storeI32($l2, $l9);
} while (false);
__storeI64($l2 + 8, __add64($l18, 1));
__storeF32((($l9 + (((($l18 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l20);
break 2;
} while (false);
$t31 = ($l8 == (0.0));
if ($t31) { break 1; }
$l9 = ((($l6 + (((($l18 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t32 = __loadF32($l9);
__storeF32($l9, __f32(($l8 + $t32)));
} while (false);
do {
$t33 = ($l8 == (0.0));
if ($t33) { break 1; }
__storeI328($l14, 1);
} while (false);
$__bloodpdfEngineG0 = ($l15 + 64) & 0xFFFFFFFF;
$l9 = $l17 & 65535;
return (($l9 === 65535)) ? $l16 : ((float)$l9);
}
}
