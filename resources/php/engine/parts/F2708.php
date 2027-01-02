<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2708 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (\is_int($v64 = $l1 + -16) ? $v64 : namespace\__add64($l1, -16));
$l8 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B25; }
$t1 = namespace\__loadI328U($l8);
$t2 = namespace\__loadI328U($l8 + 1);
$t3 = namespace\__loadI328U($l8 + 2);
$t4 = namespace\__loadI328U($l8 + 3);
$t5 = namespace\__loadI328U($l8 + 4);
$t6 = namespace\__loadI328U($l8 + 5);
$t7 = namespace\__loadI328U($l8 + 6);
$t8 = namespace\__loadI328U($l8 + 7);
$t9 = namespace\__loadI328U($l8 + 8);
$t10 = namespace\__loadI328U($l8 + 9);
$t11 = namespace\__loadI328U($l8 + 10);
$t12 = namespace\__loadI328U($l8 + 11);
$t13 = namespace\__loadI328U($l8 + 12);
$t14 = namespace\__loadI328U($l8 + 13);
$t15 = namespace\__loadI328U($l8 + 14);
$t16 = namespace\__loadI328U($l8 + 15);
F2707::run(($l6 + 16) & 0xFFFFFFFF, $t1, $t2, $t3, $t4, $t5, $t6, $t7, $t8, $t9, $t10, $t11, $t12, $t13, $t14, $t15, $t16, $l3, $l4, $l5);
$l9 = (namespace\__loadI64($l6 + 16));
$l10 = ($l9 & 0xFFFFFFFF);
$l11 = $l10 & 1;
$l12 = ($l10 >> (8 & 31)) & 1;
$l13 = ($l10 >> (16 & 31)) & 1;
$l14 = ($l10 >> (24 & 31)) & 1;
$l15 = ((((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF)) & 1;
$l16 = ((((($l9 >> 40) & 16777215)) & 0xFFFFFFFF)) & 1;
$l17 = ((((($l9 >> 48) & 65535)) & 0xFFFFFFFF)) & 1;
$l18 = ((((($l9 >> 56) & 255)) & 0xFFFFFFFF)) & 1;
$l9 = (namespace\__loadI64($l6 + 24));
$l10 = ($l9 & 0xFFFFFFFF);
$l19 = $l10 & 1;
$l20 = ($l10 >> (8 & 31)) & 1;
$l21 = ($l10 >> (16 & 31)) & 1;
$l10 = ($l10 >> (24 & 31)) & 1;
$l22 = ((((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF)) & 1;
$l23 = ((((($l9 >> 40) & 16777215)) & 0xFFFFFFFF)) & 1;
$l24 = ((((($l9 >> 48) & 65535)) & 0xFFFFFFFF)) & 1;
$l25 = ((((($l9 >> 56) & 255)) & 0xFFFFFFFF)) & 1;
if ((((F2686::run($l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l10, $l22, $l23, $l24, $l25)) === 0))) { goto B47; }
$t21 = namespace\f584((0 - $l11) & 0xFFFFFFFF, (0 - $l12) & 0xFFFFFFFF, (0 - $l13) & 0xFFFFFFFF, (0 - $l14) & 0xFFFFFFFF, (0 - $l15) & 0xFFFFFFFF, (0 - $l16) & 0xFFFFFFFF, (0 - $l17) & 0xFFFFFFFF, (0 - $l18) & 0xFFFFFFFF, (0 - $l19) & 0xFFFFFFFF, (0 - $l20) & 0xFFFFFFFF, (0 - $l21) & 0xFFFFFFFF, (0 - $l10) & 0xFFFFFFFF, (0 - $l22) & 0xFFFFFFFF, (0 - $l23) & 0xFFFFFFFF, (0 - $l24) & 0xFFFFFFFF, (0 - $l25) & 0xFFFFFFFF);
$l1 = namespace\__add64($l2, ((namespace\__ctz32($t21))));
goto B24;
B47:
$l8 = ($l8 + 16) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 16) ? $v64 : namespace\__add64($l2, 16));
continue 1;
}
B25:
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B24; }
$l8 = ($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t23 = namespace\__loadI328U($l8);
$t24 = namespace\__loadI328U($l8 + 1);
$t25 = namespace\__loadI328U($l8 + 2);
$t26 = namespace\__loadI328U($l8 + 3);
$t27 = namespace\__loadI328U($l8 + 4);
$t28 = namespace\__loadI328U($l8 + 5);
$t29 = namespace\__loadI328U($l8 + 6);
$t30 = namespace\__loadI328U($l8 + 7);
$t31 = namespace\__loadI328U($l8 + 8);
$t32 = namespace\__loadI328U($l8 + 9);
$t33 = namespace\__loadI328U($l8 + 10);
$t34 = namespace\__loadI328U($l8 + 11);
$t35 = namespace\__loadI328U($l8 + 12);
$t36 = namespace\__loadI328U($l8 + 13);
$t37 = namespace\__loadI328U($l8 + 14);
$t38 = namespace\__loadI328U($l8 + 15);
F2707::run($l6, $t23, $t24, $t25, $t26, $t27, $t28, $t29, $t30, $t31, $t32, $t33, $t34, $t35, $t36, $t37, $t38, $l3, $l4, $l5);
$l9 = (namespace\__loadI64($l6));
$l8 = ($l9 & 0xFFFFFFFF);
$l10 = $l8 & 1;
$l5 = ($l8 >> (8 & 31)) & 1;
$l4 = ($l8 >> (16 & 31)) & 1;
$l3 = ($l8 >> (24 & 31)) & 1;
$l11 = ((((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF)) & 1;
$l12 = ((((($l9 >> 40) & 16777215)) & 0xFFFFFFFF)) & 1;
$l13 = ((((($l9 >> 48) & 65535)) & 0xFFFFFFFF)) & 1;
$l14 = ((((($l9 >> 56) & 255)) & 0xFFFFFFFF)) & 1;
$l9 = (namespace\__loadI64($l6 + 8));
$l8 = ($l9 & 0xFFFFFFFF);
$l15 = $l8 & 1;
$l16 = ($l8 >> (8 & 31)) & 1;
$l17 = ($l8 >> (16 & 31)) & 1;
$l8 = ($l8 >> (24 & 31)) & 1;
$l18 = ((((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF)) & 1;
$l19 = ((((($l9 >> 40) & 16777215)) & 0xFFFFFFFF)) & 1;
$l20 = ((((($l9 >> 48) & 65535)) & 0xFFFFFFFF)) & 1;
$l21 = ((((($l9 >> 56) & 255)) & 0xFFFFFFFF)) & 1;
if ((((F2686::run($l10, $l5, $l4, $l3, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l8, $l18, $l19, $l20, $l21)) === 0))) { goto B24; }
$l8 = (namespace\f584((0 - $l10) & 0xFFFFFFFF, (0 - $l5) & 0xFFFFFFFF, (0 - $l4) & 0xFFFFFFFF, (0 - $l3) & 0xFFFFFFFF, (0 - $l11) & 0xFFFFFFFF, (0 - $l12) & 0xFFFFFFFF, (0 - $l13) & 0xFFFFFFFF, (0 - $l14) & 0xFFFFFFFF, (0 - $l15) & 0xFFFFFFFF, (0 - $l16) & 0xFFFFFFFF, (0 - $l17) & 0xFFFFFFFF, (0 - $l8) & 0xFFFFFFFF, (0 - $l18) & 0xFFFFFFFF, (0 - $l19) & 0xFFFFFFFF, (0 - $l20) & 0xFFFFFFFF, (0 - $l21) & 0xFFFFFFFF)) >> (((((\is_int($v64 = $l2 - $l7) ? $v64 : namespace\__sub64($l2, $l7))) & 0xFFFFFFFF)) & 31);
if ((($l8 === 0))) { goto B24; }
$l1 = namespace\__add64($l2, ((namespace\__ctz32($l8))));
B24:
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
return $l1;
}
}
