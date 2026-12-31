<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1974 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 672) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$t0 = __loadI64($l0 + 16);
$l8 = $t0;
$t1 = __loadI64($l0 + 8);
$l9 = $t1;
$t2 = __loadI32($l0);
$l10 = $t2;
do {
do {
$t3 = __loadI328U($l1 + 40);
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
$t5 = __loadI32($l1 + 44);
$l1 = $t5;
do {
$t6 = __ltu64($l9, $l8);
if ($t6) { break 1; }
F68::run(($l7 + 8) & 0xFFFFFFFF, $l10, $l9, $l8, 584, 2174169721);
$t7 = __loadI32($l7 + 8);
$l10 = $t7;
$t8 = __loadI64($l7 + 16);
$l8 = $t8;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l8);
__storeI32($l0, $l10);
} while (false);
$l2 = ($l10 + (__mul32((($l9 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeF64($l2 + 40, $l6);
__storeF64($l2 + 32, $l5);
__storeF64($l2 + 24, $l4);
__storeF64($l2 + 16, $l3);
__storeI32($l2 + 8, $l1);
__storeI328($l2, 24);
break 2;
} while (false);
do {
$t9 = __ltu64($l9, $l8);
if ($t9) { break 1; }
F68::run(($l7 + 72) & 0xFFFFFFFF, $l10, $l9, $l8, 584, 2174169721);
$t10 = __loadI32($l7 + 72);
$l10 = $t10;
$t11 = __loadI64($l7 + 80);
$l8 = $t11;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l8);
__storeI32($l0, $l10);
} while (false);
$l11 = ($l9 & 0xFFFFFFFF);
__storeI328((($l10 + (__mul32($l11, 584))) & 0xFFFFFFFF), 2);
$t12 = __loadF64($l2 + 8);
$t13 = __loadF64($l2 + 24);
$l12 = $t12 + $t13;
$l13 = \floor((($l4 * (1.3333333333333333)) + (0.5)));
$l14 = (\floor((($l3 * (1.3333333333333333)) + (0.5)))) * (0.75);
do {
do {
$t14 = __loadF64($l2);
$t15 = __loadF64($l2 + 16);
$t16 = $l3 + $l5;
$l3 = $t14 + $t15;
$t17 = (((int)(((\abs(($t16 - $l3))) < (0.01)))) === 0);
if ($t17) { break 1; }
$l3 = ((\floor((($l3 * (1.3333333333333333)) + (0.5)))) * (0.75)) - $l14;
break 2;
} while (false);
$l3 = (\floor((($l5 * (1.3333333333333333)) + (0.5)))) * (0.75);
} while (false);
$l15 = __add64($l9, 1);
$l13 = $l13 * (0.75);
do {
do {
$t18 = (((int)(((\abs((($l4 + $l6) - $l12))) < (0.01)))) === 0);
if ($t18) { break 1; }
$l4 = ((\floor((($l12 * (1.3333333333333333)) + (0.5)))) * (0.75)) - $l13;
break 2;
} while (false);
$l4 = (\floor((($l6 * (1.3333333333333333)) + (0.5)))) * (0.75);
} while (false);
$l12 = (($l4 > (0.0))) ? (__fdiv($l4, $l6)) : (1.0);
$t19 = __loadF64($l1 + 24);
$l16 = $t19;
$t20 = __loadF64($l1 + 32);
$l17 = $t20;
$t21 = F54::run(__fdiv($l5, $l16), __fdiv($l6, $l17));
$l4 = $t21;
$l18 = $l12 * $l4;
$l3 = (($l3 > (0.0))) ? (__fdiv($l3, $l5)) : (1.0);
$l19 = $l3 * $l4;
$l6 = $l13 + ($l12 * (($l6 - ($l17 * $l4)) * (0.5)));
$l5 = $l14 + ($l3 * (($l5 - ($l16 * $l4)) * (0.5)));
do {
$t22 = __ltu64($l15, $l8);
if ($t22) { break 1; }
F68::run(($l7 + 56) & 0xFFFFFFFF, $l10, $l15, $l8, 584, 2174169721);
$t23 = __loadI32($l7 + 56);
$l10 = $t23;
$t24 = __loadI64($l7 + 64);
$l8 = $t24;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l8);
__storeI32($l0, $l10);
} while (false);
$l2 = ($l10 + (__mul32((($l15 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI64($l2 + 16, 0);
__storeF64($l2 + 8, $l19);
__storeI328($l2, 11);
__storeI64($l2 + 24, 0);
__storeF64($l2 + 48, $l6);
__storeF64($l2 + 40, $l5);
__storeF64($l2 + 32, $l18);
$l9 = __add64($l9, 2);
$l2 = ((__mul32($l11, 584)) + 1168) & 0xFFFFFFFF;
$t25 = __loadI32($l1);
$l10 = $t25;
$t26 = __loadI64($l0 + 16);
$l15 = $t26;
$t27 = __loadI64($l1 + 8);
$l8 = $t27;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = ($l8 === 0);
if ($t28) { break 2; }
__copy($__bloodpdfEngineM, ($l7 + 88) & 0xFFFFFFFF, $l10, 584);
F456::run(($l7 + 88) & 0xFFFFFFFF);
$t29 = __loadI32($l0);
$l1 = $t29;
do {
$t30 = __ltu64($l9, $l15);
if ($t30) { break 1; }
F68::run(($l7 + 40) & 0xFFFFFFFF, $l1, $l9, $l15, 584, 2174169721);
$t31 = __loadI32($l7 + 40);
$l1 = $t31;
$t32 = __loadI64($l7 + 48);
$l15 = $t32;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l15);
__storeI32($l0, $l1);
} while (false);
__copy($__bloodpdfEngineM, ($l1 + $l2) & 0xFFFFFFFF, ($l7 + 88) & 0xFFFFFFFF, 584);
$l9 = __add64($l9, 1);
__storeI64($l0 + 8, $l9);
$l8 = __add64($l8, -1);
$l10 = ($l10 + 584) & 0xFFFFFFFF;
$l2 = ($l2 + 584) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t33 = __loadI32($l0);
$l2 = $t33;
do {
$t34 = __ltu64($l9, $l15);
if ($t34) { break 1; }
F68::run(($l7 + 24) & 0xFFFFFFFF, $l2, $l9, $l15, 584, 2174169721);
$t35 = __loadI32($l7 + 24);
$l2 = $t35;
$t36 = __loadI64($l7 + 32);
$l8 = $t36;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l8);
__storeI32($l0, $l2);
} while (false);
__storeI328((($l2 + (__mul32((($l9 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 3);
} while (false);
__storeI64($l0 + 8, __add64($l9, 1));
$__bloodpdfEngineG0 = ($l7 + 672) & 0xFFFFFFFF;
}
}
