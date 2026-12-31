<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1003 {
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
$l26 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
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
$t4 = __loadI64($l1 + 80);
$l7 = $t4;
$t5 = ($l7 === 0);
if ($t5) { break 1; }
$l4 = 0;
do {
do {
do {
$t6 = __loadI32($l1 + 48);
$l8 = __rotl64((__mul64($l2, -3372029247567499371)), 32);
$t7 = __add64($l6, 4294967294);
$l6 = $l8 & (__add64($l6, -2));
$l9 = ($t6 + ((((($t7 & $l6) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t8 = __loadI328U($l9);
$l10 = $t8;
$l11 = (($l8 & 0xFFFFFFFF)) >> (25 & 31);
$t9 = __loadI328U($l9 + 1);
$l12 = $t9;
$t10 = __loadI328U($l9 + 2);
$l13 = $t10;
$t11 = __loadI328U($l9 + 3);
$l14 = $t11;
$t12 = __loadI328U($l9 + 4);
$l15 = $t12;
$t13 = __loadI328U($l9 + 5);
$l16 = $t13;
$t14 = __loadI328U($l9 + 6);
$l17 = $t14;
$t15 = __loadI328U($l9 + 7);
$l18 = $t15;
$t16 = __loadI328U($l9 + 8);
$l19 = $t16;
$t17 = __loadI328U($l9 + 9);
$l20 = $t17;
$t18 = __loadI328U($l9 + 10);
$l21 = $t18;
$t19 = __loadI328U($l9 + 11);
$l22 = $t19;
$t20 = __loadI328U($l9 + 12);
$l23 = $t20;
$t21 = __loadI328U($l9 + 13);
$l24 = $t21;
$t22 = __loadI328U($l9 + 14);
$l25 = $t22;
$t23 = __loadI328U($l9 + 15);
$l26 = $t23;
$t24 = F748::run((0 - ((int)(($l10 === $l11)))) & 0xFFFFFFFF, (0 - ((int)(($l12 === $l11)))) & 0xFFFFFFFF, (0 - ((int)(($l13 === $l11)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === $l11)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === $l11)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === $l11)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l11)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l11)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l11)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l11)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l11)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l11)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l11)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l11)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l11)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l11)))) & 0xFFFFFFFF);
$l9 = $t24;
$t25 = ($l9 === 0);
if ($t25) { break 1; }
$l6 = __add64(($l6 << (3 & 63)), ((__ctz32($l9))));
$t26 = !__ltu64($l6, $l7);
if ($t26) { break 4; }
$t27 = __loadI32($l1 + 72);
$t28 = __loadI32((($t27 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t28;
$l6 = $l9;
$t29 = !__ltu64($l6, $l5);
if ($t29) { break 2; }
$t30 = __loadI32($l1);
$t31 = __loadI32((($t30 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t32 = ($t31 === $l2);
if ($t32) { break 3; }
break 2;
} while (false);
$l4 = 0;
$t33 = F748::run((0 - ((int)(($l10 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l12 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l13 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === 128)))) & 0xFFFFFFFF);
$t34 = $t33;
if ($t34) { break 3; }
} while (false);
$t35 = F1393::run($l1, $l2, $l8);
$l6 = $t35;
} while (false);
$l4 = 0;
$t36 = __loadI64($l1 + 32);
$t37 = !__ltu64($l6, $t36);
if ($t37) { break 1; }
$t38 = __loadI32($l1 + 24);
$l1 = ($t38 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t39 = __loadI64($l1);
__storeI64($l3 + 8, $t39);
$t40 = __loadI64($l1 + 8);
__storeI64($l3 + 16, $t40);
$t41 = __loadI64($l1 + 16);
__storeI64($l3 + 24, $t41);
F683::run(($l3 + 8) & 0xFFFFFFFF);
$t42 = __loadI64($l3 + 24);
__storeI64($l0 + 24, $t42);
$t43 = __loadI64($l3 + 16);
__storeI64($l0 + 16, $t43);
$t44 = __loadI64($l3 + 8);
__storeI64($l0 + 8, $t44);
$l4 = 1;
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
