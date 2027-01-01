<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2593 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (\is_int($v64 = $l1 + -16) ? $v64 : namespace\__add64($l1, -16));
$l8 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B10; }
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
F2592::run(($l6 + 16) & 0xFFFFFFFF, $t1, $t2, $t3, $t4, $t5, $t6, $t7, $t8, $t9, $t10, $t11, $t12, $t13, $t14, $t15, $t16, $l3, $l4, $l5);
$l9 = (namespace\__loadI64($l6 + 16));
$l10 = ($l9 & 0xFFFFFFFF);
$t18 = (($l10 & 1) | (($l10 & 256) >> (7 & 31))) | ((((($l10 >> (16 & 31)) & 1) | (($l10 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l10 = (((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF);
$t19 = namespace\__loadI64($l6 + 24);
$t20 = $t18 | (((((((((($l9 >> 48) & 65535)) & 0xFFFFFFFF)) & 1) | (((((($l9 >> 55) & 511)) & 0xFFFFFFFF)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($l10 & 1) | (($l10 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF));
$l9 = $t19;
$l10 = ($l9 & 0xFFFFFFFF);
$t21 = (($l10 & 1) | (($l10 & 256) >> (7 & 31))) | ((((($l10 >> (16 & 31)) & 1) | (($l10 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l10 = (((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l10 = $t20 | ((($t21 | (((((((((($l9 >> 48) & 65535)) & 0xFFFFFFFF)) & 1) | (((((($l9 >> 55) & 511)) & 0xFFFFFFFF)) & 510)) << (6 & 31)) & 0xFFFFFFFF) | (((($l10 & 1) | (($l10 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF);
if (((($l10 & 65535) === 0))) { goto B32; }
$l1 = namespace\__add64($l2, ((namespace\__ctz32($l10))));
goto B9;
B32:
$l8 = ($l8 + 16) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 16) ? $v64 : namespace\__add64($l2, 16));
continue 1;
}
B10:
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B9; }
$l8 = ($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t24 = namespace\__loadI328U($l8);
$t25 = namespace\__loadI328U($l8 + 1);
$t26 = namespace\__loadI328U($l8 + 2);
$t27 = namespace\__loadI328U($l8 + 3);
$t28 = namespace\__loadI328U($l8 + 4);
$t29 = namespace\__loadI328U($l8 + 5);
$t30 = namespace\__loadI328U($l8 + 6);
$t31 = namespace\__loadI328U($l8 + 7);
$t32 = namespace\__loadI328U($l8 + 8);
$t33 = namespace\__loadI328U($l8 + 9);
$t34 = namespace\__loadI328U($l8 + 10);
$t35 = namespace\__loadI328U($l8 + 11);
$t36 = namespace\__loadI328U($l8 + 12);
$t37 = namespace\__loadI328U($l8 + 13);
$t38 = namespace\__loadI328U($l8 + 14);
$t39 = namespace\__loadI328U($l8 + 15);
F2592::run($l6, $t24, $t25, $t26, $t27, $t28, $t29, $t30, $t31, $t32, $t33, $t34, $t35, $t36, $t37, $t38, $t39, $l3, $l4, $l5);
$l9 = (namespace\__loadI64($l6));
$l8 = ($l9 & 0xFFFFFFFF);
$t41 = (($l8 & 1) | (($l8 & 256) >> (7 & 31))) | ((((($l8 >> (16 & 31)) & 1) | (($l8 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l8 = (((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF);
$t42 = namespace\__loadI64($l6 + 8);
$t43 = $t41 | (((((((((($l9 >> 48) & 65535)) & 0xFFFFFFFF)) & 1) | (((((($l9 >> 55) & 511)) & 0xFFFFFFFF)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($l8 & 1) | (($l8 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF));
$l9 = $t42;
$l8 = ($l9 & 0xFFFFFFFF);
$t44 = (($l8 & 1) | (($l8 & 256) >> (7 & 31))) | ((((($l8 >> (16 & 31)) & 1) | (($l8 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l8 = (((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l8 = ($t43 | ((($t44 | (((((((((($l9 >> 48) & 65535)) & 0xFFFFFFFF)) & 1) | (((((($l9 >> 55) & 511)) & 0xFFFFFFFF)) & 510)) << (6 & 31)) & 0xFFFFFFFF) | (((($l8 & 1) | (($l8 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)) & 65535;
if ((($l8 === 0))) { goto B9; }
$l8 = $l8 >> (((((\is_int($v64 = $l2 - $l7) ? $v64 : namespace\__sub64($l2, $l7))) & 0xFFFFFFFF)) & 31);
if ((($l8 === 0))) { goto B9; }
$l1 = namespace\__add64($l2, ((namespace\__ctz32($l8))));
B9:
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
return $l1;
}
}
