<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2605 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l4 = 0;
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B3; }
$l3 = (namespace\__loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l3 > 32))) { goto B3; }
if ((($l3 === 10))) { goto B11; }
if ((($l3 !== 32))) { goto B10; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B3; }
if ((((namespace\__loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF))) <= 32))) { goto B10; }
goto B3;
B11:
$l4 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if (((($l1 ^ \PHP_INT_MIN) < (32 ^ \PHP_INT_MIN)))) { goto B26; }
if ((!namespace\__ltu64($l2, ((\is_int($v64 = $l1 + -32) ? $v64 : namespace\__add64($l1, -32)))))) { goto B26; }
$l3 = ($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t10 = namespace\__loadI328U($l3 + 16);
$t11 = namespace\__loadI328U($l3 + 17);
$t12 = namespace\__loadI328U($l3 + 19);
$t13 = namespace\__loadI328U($l3 + 18);
$t14 = namespace\__loadI328U($l3 + 20);
$t15 = namespace\__loadI328U($l3 + 21);
$t16 = namespace\__loadI328U($l3 + 23);
$t17 = namespace\__loadI328U($l3 + 22);
$t18 = namespace\__loadI328U($l3 + 28);
$t19 = namespace\__loadI328U($l3 + 29);
$t20 = namespace\__loadI328U($l3 + 31);
$t21 = namespace\__loadI328U($l3 + 30);
$t22 = namespace\__loadI328U($l3 + 24);
$t23 = namespace\__loadI328U($l3 + 25);
$t24 = namespace\__loadI328U($l3 + 27);
$t25 = namespace\__loadI328U($l3 + 26);
$t26 = namespace\__loadI328U($l3);
$t27 = namespace\__loadI328U($l3 + 1);
$t28 = namespace\__loadI328U($l3 + 3);
$t29 = namespace\__loadI328U($l3 + 2);
$t30 = namespace\__loadI328U($l3 + 4);
$t31 = namespace\__loadI328U($l3 + 5);
$t32 = namespace\__loadI328U($l3 + 6);
$t33 = namespace\__loadI328U($l3 + 7);
$t34 = namespace\__loadI328U($l3 + 12);
$t35 = namespace\__loadI328U($l3 + 13);
$t36 = namespace\__loadI328U($l3 + 14);
$t37 = namespace\__loadI328U($l3 + 15);
$t38 = namespace\__loadI328U($l3 + 8);
$t39 = namespace\__loadI328U($l3 + 9);
$t40 = namespace\__loadI328U($l3 + 11);
$t41 = namespace\__loadI328U($l3 + 10);
$l3 = ((((((((int)(($t10 === 32))) | ((((int)(($t11 === 32))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t12 === 32))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t13 === 32))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t14 === 32))) | ((((int)(($t15 === 32))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t16 === 32))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t17 === 32))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($t18 === 32))) | ((((int)(($t19 === 32))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t20 === 32))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t21 === 32))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t22 === 32))) | ((((int)(($t23 === 32))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t24 === 32))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t25 === 32))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) << (16 & 31)) & 0xFFFFFFFF) | ((((((((int)(($t26 === 32))) | ((((int)(($t27 === 32))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t28 === 32))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t29 === 32))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t30 === 32))) | ((((int)(($t31 === 32))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t32 === 32))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t33 === 32))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255) | (((((((int)(($t34 === 32))) | ((((int)(($t35 === 32))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t36 === 32))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t37 === 32))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t38 === 32))) | ((((int)(($t39 === 32))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t40 === 32))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t41 === 32))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535);
if ((($l3 === 4294967295))) { goto B25; }
$l2 = namespace\__add64($l4, ((namespace\__ctz32(($l3 ^ 4294967295)))));
if ((((namespace\__loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF))) <= 32))) { goto B10; }
goto B3;
B26:
$l2 = $l4;
goto B10;
B25:
$l2 = (\is_int($v64 = $l2 + 33) ? $v64 : namespace\__add64($l2, 33));
B10:
$l2 = (F2707::run($l0, $l1, $l2));
B3:
return $l2;
}
}
