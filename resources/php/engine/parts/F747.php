<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F747 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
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
$l2 = -1;
do {
$t0 = __loadI64($l0 + 8);
$l3 = $t0;
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = __loadI64((($l0 + 56) & 0xFFFFFFFF));
$l4 = $t2;
$t3 = __ltu64($l4, 2);
if ($t3) { break 1; }
$t4 = __loadI64($l0 + 80);
$l5 = $t4;
$t5 = ($l5 === 0);
if ($t5) { break 1; }
do {
do {
$t6 = __loadI32($l0 + 48);
$l6 = __rotl64((__mul64($l1, -3372029247567499371)), 32);
$t7 = __add64($l4, 4294967294);
$l4 = $l6 & (__add64($l4, -2));
$l7 = ($t6 + ((((($t7 & $l4) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t8 = __loadI328U($l7);
$l8 = $t8;
$l9 = (($l6 & 0xFFFFFFFF)) >> (25 & 31);
$t9 = __loadI328U($l7 + 1);
$l10 = $t9;
$t10 = __loadI328U($l7 + 2);
$l11 = $t10;
$t11 = __loadI328U($l7 + 3);
$l12 = $t11;
$t12 = __loadI328U($l7 + 4);
$l13 = $t12;
$t13 = __loadI328U($l7 + 5);
$l14 = $t13;
$t14 = __loadI328U($l7 + 6);
$l15 = $t14;
$t15 = __loadI328U($l7 + 7);
$l16 = $t15;
$t16 = __loadI328U($l7 + 8);
$l17 = $t16;
$t17 = __loadI328U($l7 + 9);
$l18 = $t17;
$t18 = __loadI328U($l7 + 10);
$l19 = $t18;
$t19 = __loadI328U($l7 + 11);
$l20 = $t19;
$t20 = __loadI328U($l7 + 12);
$l21 = $t20;
$t21 = __loadI328U($l7 + 13);
$l22 = $t21;
$t22 = __loadI328U($l7 + 14);
$l23 = $t22;
$t23 = __loadI328U($l7 + 15);
$l24 = $t23;
$t24 = F748::run((0 - ((int)(($l8 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l10 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l11 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l12 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l13 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l9)))) & 0xFFFFFFFF);
$l7 = $t24;
$t25 = ($l7 === 0);
if ($t25) { break 1; }
$l4 = __add64(($l4 << (3 & 63)), ((__ctz32($l7))));
$t26 = !__ltu64($l4, $l5);
if ($t26) { break 3; }
$t27 = __loadI32($l0 + 72);
$t28 = __loadI32((($t27 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t28;
$l2 = $l7;
$t29 = !__ltu64($l2, $l3);
if ($t29) { break 2; }
$t30 = __loadI32($l0);
$t31 = __loadI32((($t30 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t32 = ($t31 === $l1);
if ($t32) { break 3; }
break 2;
} while (false);
$t33 = F748::run((0 - ((int)(($l8 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l10 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l11 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l12 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l13 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === 128)))) & 0xFFFFFFFF);
$t34 = $t33;
if ($t34) { break 2; }
} while (false);
$t35 = F749::run($l0, $l1, $l6);
$l2 = $t35;
} while (false);
return $l2;
}
}
