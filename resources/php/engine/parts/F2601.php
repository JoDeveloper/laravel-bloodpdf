<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2601 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if (((($l2 ^ \PHP_INT_MIN) < (32 ^ \PHP_INT_MIN)))) { goto B4; }
if (((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B4; }
$l1 = (\is_int($v64 = $l2 + -32) ? $v64 : namespace\__add64($l2, -32));
$l0 = ($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t2 = namespace\__loadI328U($l0);
$t3 = namespace\__loadI328U($l0 + 1);
$t4 = namespace\__loadI328U($l0 + 2);
$t5 = namespace\__loadI328U($l0 + 3);
$t6 = namespace\__loadI328U($l0 + 4);
$t7 = namespace\__loadI328U($l0 + 5);
$t8 = namespace\__loadI328U($l0 + 6);
$t9 = namespace\__loadI328U($l0 + 7);
$t10 = namespace\__loadI328U($l0 + 8);
$t11 = namespace\__loadI328U($l0 + 9);
$t12 = namespace\__loadI328U($l0 + 10);
$t13 = namespace\__loadI328U($l0 + 11);
$t14 = namespace\__loadI328U($l0 + 12);
$t15 = namespace\__loadI328U($l0 + 13);
$t16 = namespace\__loadI328U($l0 + 14);
$t17 = namespace\__loadI328U($l0 + 15);
$t18 = namespace\__loadI328U($l0 + 16);
$t19 = namespace\__loadI328U($l0 + 17);
$t20 = namespace\__loadI328U($l0 + 18);
$t21 = namespace\__loadI328U($l0 + 19);
$t22 = namespace\__loadI328U($l0 + 20);
$t23 = namespace\__loadI328U($l0 + 21);
$t24 = namespace\__loadI328U($l0 + 22);
$t25 = namespace\__loadI328U($l0 + 23);
$t26 = namespace\__loadI328U($l0 + 24);
$t27 = namespace\__loadI328U($l0 + 25);
$t28 = namespace\__loadI328U($l0 + 26);
$t29 = namespace\__loadI328U($l0 + 27);
$t30 = namespace\__loadI328U($l0 + 28);
$t31 = namespace\__loadI328U($l0 + 29);
$t32 = namespace\__loadI328U($l0 + 30);
$t33 = namespace\__loadI328U($l0 + 31);
F2602::run($l6, $t2, $t3, $t4, $t5, $t6, $t7, $t8, $t9, $t10, $t11, $t12, $t13, $t14, $t15, $t16, $t17, $t18, $t19, $t20, $t21, $t22, $t23, $t24, $t25, $t26, $t27, $t28, $t29, $t30, $t31, $t32, $t33, $l3, $l4, $l5);
$t34 = namespace\__loadI328U($l6 + 16);
$t35 = namespace\__loadI328U($l6 + 17);
$t36 = namespace\__loadI328U($l6 + 19);
$t37 = namespace\__loadI328U($l6 + 18);
$t38 = namespace\__loadI328U($l6 + 20);
$t39 = namespace\__loadI328U($l6 + 21);
$t40 = namespace\__loadI328U($l6 + 23);
$t41 = namespace\__loadI328U($l6 + 22);
$t42 = namespace\__loadI328U($l6 + 28);
$t43 = namespace\__loadI328U($l6 + 29);
$t44 = namespace\__loadI328U($l6 + 31);
$t45 = namespace\__loadI328U($l6 + 30);
$t46 = namespace\__loadI328U($l6 + 24);
$t47 = namespace\__loadI328U($l6 + 25);
$t48 = namespace\__loadI328U($l6 + 27);
$t49 = namespace\__loadI328U($l6 + 26);
$t50 = namespace\__loadI328U($l6);
$t51 = namespace\__loadI328U($l6 + 1);
$t52 = namespace\__loadI328U($l6 + 3);
$t53 = namespace\__loadI328U($l6 + 2);
$t54 = namespace\__loadI328U($l6 + 4);
$t55 = namespace\__loadI328U($l6 + 5);
$t56 = namespace\__loadI328U($l6 + 7);
$t57 = namespace\__loadI328U($l6 + 6);
$t58 = namespace\__loadI328U($l6 + 12);
$t59 = namespace\__loadI328U($l6 + 13);
$t60 = namespace\__loadI328U($l6 + 15);
$t61 = namespace\__loadI328U($l6 + 14);
$t62 = namespace\__loadI328U($l6 + 8);
$t63 = namespace\__loadI328U($l6 + 9);
$t64 = namespace\__loadI328U($l6 + 11);
$t65 = namespace\__loadI328U($l6 + 10);
$l0 = (((((((((($t34 & 1) | (($t35 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t36 << (3 & 31)) & 0xFFFFFFFF) | ((($t37 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) | (((((($t38 & 1) | (($t39 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t40 << (3 & 31)) & 0xFFFFFFFF) | ((($t41 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) & 255) | ((((((($t42 & 1) | (($t43 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t44 << (3 & 31)) & 0xFFFFFFFF) | ((($t45 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((($t46 & 1) | (($t47 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t48 << (3 & 31)) & 0xFFFFFFFF) | ((($t49 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) << (8 & 31)) & 0xFFFFFFFF))) << (16 & 31)) & 0xFFFFFFFF) | ((((((((($t50 & 1) | (($t51 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t52 << (3 & 31)) & 0xFFFFFFFF) | ((($t53 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) | (((((($t54 & 1) | (($t55 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t56 << (3 & 31)) & 0xFFFFFFFF) | ((($t57 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) & 255) | ((((((($t58 & 1) | (($t59 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t60 << (3 & 31)) & 0xFFFFFFFF) | ((($t61 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((($t62 & 1) | (($t63 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t64 << (3 & 31)) & 0xFFFFFFFF) | ((($t65 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) << (8 & 31)) & 0xFFFFFFFF))) & 65535);
if ((($l0 === 0))) { goto B4; }
$l2 = namespace\__add64($l1, ((namespace\__ctz32($l0))));
B4:
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
return $l2;
}
}
