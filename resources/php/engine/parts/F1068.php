<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1068 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
$t0 = __loadI64($l1 + 8);
$l5 = $t0;
$t1 = ($l5 === 0);
if ($t1) { break 1; }
$t2 = __loadI64((($l1 + 56) & 0xFFFFFFFF));
$l6 = $t2;
$t3 = __ltu64($l6, 2);
if ($t3) { break 1; }
$l4 = 0;
do {
do {
do {
$t4 = __loadI32($l1 + 48);
$t5 = F892::run($l2);
$l7 = __rotl64((__mul64($t5, -3372029247567499371)), 32);
$t6 = __add64($l6, 4294967294);
$l6 = $l7 & (__add64($l6, -2));
$l8 = ($t4 + ((((($t6 & $l6) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t7 = __loadI328U($l8);
$l9 = $t7;
$l10 = (($l7 & 0xFFFFFFFF)) >> (25 & 31);
$t8 = __loadI328U($l8 + 1);
$l11 = $t8;
$t9 = __loadI328U($l8 + 2);
$l12 = $t9;
$t10 = __loadI328U($l8 + 3);
$l13 = $t10;
$t11 = __loadI328U($l8 + 4);
$l14 = $t11;
$t12 = __loadI328U($l8 + 5);
$l15 = $t12;
$t13 = __loadI328U($l8 + 6);
$l16 = $t13;
$t14 = __loadI328U($l8 + 7);
$l17 = $t14;
$t15 = __loadI328U($l8 + 8);
$l18 = $t15;
$t16 = __loadI328U($l8 + 9);
$l19 = $t16;
$t17 = __loadI328U($l8 + 10);
$l20 = $t17;
$t18 = __loadI328U($l8 + 11);
$l21 = $t18;
$t19 = __loadI328U($l8 + 12);
$l22 = $t19;
$t20 = __loadI328U($l8 + 13);
$l23 = $t20;
$t21 = __loadI328U($l8 + 14);
$l24 = $t21;
$t22 = __loadI328U($l8 + 15);
$l25 = $t22;
$t23 = F748::run((0 - ((int)(($l9 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l11 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l12 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l13 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l10)))) & 0xFFFFFFFF);
$l8 = $t23;
$t24 = ($l8 === 0);
if ($t24) { break 1; }
$l6 = __add64(($l6 << (3 & 63)), ((__ctz32($l8))));
$t25 = __loadI64($l1 + 80);
$t26 = !__ltu64($l6, $t25);
if ($t26) { break 4; }
$t27 = __loadI32($l1 + 72);
$t28 = __loadI32((($t27 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t28;
$l6 = $l8;
$t29 = !__ltu64($l6, $l5);
if ($t29) { break 2; }
$t30 = __loadI32($l1);
$t31 = F895::run(($t30 + (__mul32($l8, 24))) & 0xFFFFFFFF, $l2);
$t32 = $t31 & 1;
if ($t32) { break 3; }
break 2;
} while (false);
$l4 = 0;
$t33 = F748::run((0 - ((int)(($l9 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l11 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l12 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l13 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === 128)))) & 0xFFFFFFFF);
$t34 = $t33;
if ($t34) { break 3; }
} while (false);
$t35 = F1071::run($l1, $l2, $l7);
$l6 = $t35;
} while (false);
$l4 = 0;
$t36 = __loadI64($l1 + 32);
$t37 = !__ltu64($l6, $t36);
if ($t37) { break 1; }
$t38 = __loadI32($l1 + 24);
__copy($__bloodpdfEngineM, $l3, ($t38 + (__mul32((($l6 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF, 80);
F686::run($l3);
__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, $l3, 80);
$l4 = 1;
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
