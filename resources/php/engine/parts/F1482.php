<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1482 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l3 = 0;
do {
do {
$t0 = __loadI64($l1 + 8);
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$t2 = __loadI64((($l1 + 56) & 0xFFFFFFFF));
$l5 = $t2;
$t3 = __ltu64($l5, 2);
if ($t3) { break 1; }
$t4 = __loadI64($l1 + 80);
$l6 = $t4;
$t5 = ($l6 === 0);
if ($t5) { break 1; }
do {
do {
do {
$t6 = __loadI32($l1 + 48);
$l7 = __rotl64((__mul64($l2, -3372029247567499371)), 32);
$t7 = __add64($l5, 4294967294);
$l5 = $l7 & (__add64($l5, -2));
$l8 = ($t6 + ((((($t7 & $l5) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t8 = __loadI328U($l8);
$l9 = $t8;
$l10 = (($l7 & 0xFFFFFFFF)) >> (25 & 31);
$t9 = __loadI328U($l8 + 1);
$l11 = $t9;
$t10 = __loadI328U($l8 + 2);
$l12 = $t10;
$t11 = __loadI328U($l8 + 3);
$l13 = $t11;
$t12 = __loadI328U($l8 + 4);
$l14 = $t12;
$t13 = __loadI328U($l8 + 5);
$l15 = $t13;
$t14 = __loadI328U($l8 + 6);
$l16 = $t14;
$t15 = __loadI328U($l8 + 7);
$l17 = $t15;
$t16 = __loadI328U($l8 + 8);
$l18 = $t16;
$t17 = __loadI328U($l8 + 9);
$l19 = $t17;
$t18 = __loadI328U($l8 + 10);
$l20 = $t18;
$t19 = __loadI328U($l8 + 11);
$l21 = $t19;
$t20 = __loadI328U($l8 + 12);
$l22 = $t20;
$t21 = __loadI328U($l8 + 13);
$l23 = $t21;
$t22 = __loadI328U($l8 + 14);
$l24 = $t22;
$t23 = __loadI328U($l8 + 15);
$l25 = $t23;
$t24 = F748::run((0 - ((int)(($l9 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l11 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l12 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l13 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l10)))) & 0xFFFFFFFF);
$l8 = $t24;
$t25 = ($l8 === 0);
if ($t25) { break 1; }
$l5 = __add64(($l5 << (3 & 63)), ((__ctz32($l8))));
$t26 = !__ltu64($l5, $l6);
if ($t26) { break 4; }
$t27 = __loadI32($l1 + 72);
$t28 = __loadI32((($t27 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t28;
$l5 = $l8;
$t29 = !__ltu64($l5, $l4);
if ($t29) { break 2; }
$t30 = __loadI32($l1);
$t31 = __loadI32((($t30 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t32 = ($t31 !== $l2);
if ($t32) { break 2; }
break 3;
} while (false);
$t33 = F748::run((0 - ((int)(($l9 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l11 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l12 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l13 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === 128)))) & 0xFFFFFFFF);
$t34 = $t33;
if ($t34) { break 3; }
} while (false);
$t35 = F1483::run($l1, $l2, $l7);
$l5 = $t35;
} while (false);
$l4 = 0;
$t36 = __loadI64($l1 + 32);
$t37 = !__ltu64($l5, $t36);
if ($t37) { break 2; }
$t38 = __loadI32($l1 + 24);
$t39 = __loadI64((($t38 + (((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t39;
$l3 = 1;
break 2;
} while (false);
$l4 = 0;
} while (false);
__storeI64($l0 + 8, $l4);
__storeI64($l0, $l3);
}
}
