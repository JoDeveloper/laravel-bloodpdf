<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2779 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = 2;
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B8; }
$t1 = namespace\__loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = namespace\__add64($l3, (((int)(($t1 === 45)))));
if (((($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B11; }
$l6 = 1;
goto B8;
B11:
$l8 = (namespace\__loadI328U((($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((((($l8 + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B8; }
$l3 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
if (((($l8 & 255) === 48))) { goto B24; }
if ((namespace\__ltu64(15, ((\is_int($v64 = $l2 - $l3) ? $v64 : namespace\__sub64($l2, $l3)))))) { goto B27; }
F2829::run(($l4 + 48) & 0xFFFFFFFF, $l1, $l2, $l3);
$l5 = (namespace\__loadI64($l4 + 56));
$l6 = (namespace\__loadI64($l4 + 48));
goto B8;
B27:
$l8 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t9 = namespace\__loadI328U($l8);
$t10 = namespace\__loadI328U($l8 + 1);
$t11 = namespace\__loadI328U($l8 + 2);
$t12 = namespace\__loadI328U($l8 + 3);
$t13 = namespace\__loadI328U($l8 + 4);
$t14 = namespace\__loadI328U($l8 + 5);
$t15 = namespace\__loadI328U($l8 + 6);
$t16 = namespace\__loadI328U($l8 + 7);
$t17 = namespace\__loadI328U($l8 + 8);
$t18 = namespace\__loadI328U($l8 + 9);
$t19 = namespace\__loadI328U($l8 + 10);
$t20 = namespace\__loadI328U($l8 + 11);
$t21 = namespace\__loadI328U($l8 + 12);
$t22 = namespace\__loadI328U($l8 + 13);
$t23 = namespace\__loadI328U($l8 + 14);
$t24 = namespace\__loadI328U($l8 + 15);
$l8 = (namespace\f584((0 - ((int)((((($t9 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t10 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t11 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t12 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t13 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t14 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t15 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t16 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t17 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t18 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t19 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t20 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t21 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t22 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t23 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t24 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF));
if ((($l8 === 0))) { goto B37; }
$l3 = namespace\__add64($l3, ((namespace\__ctz32($l8))));
goto B24;
B37:
$l3 = (\is_int($v64 = $l7 + 17) ? $v64 : namespace\__add64($l7, 17));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B62; }
$l3 = ((((((namespace\__loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF) & 255) < 10)) ? ((\is_int($v64 = $l7 + 18) ? $v64 : namespace\__add64($l7, 18))) : $l3;
B62:
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B69; }
$t30 = namespace\__loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l3 = namespace\__add64($l3, (((int)((((($t30 + 4294967248) & 0xFFFFFFFF) & 255) < 10)))));
B69:
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B24; }
if (((((((namespace\__loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B24; }
F2829::run(($l4 + 64) & 0xFFFFFFFF, $l1, $l2, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)));
$l5 = (namespace\__loadI64($l4 + 72));
$l6 = (namespace\__loadI64($l4 + 64));
goto B8;
B24:
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B87; }
if ((((namespace\__loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 46))) { goto B87; }
$l7 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if ((namespace\__ltu64(15, ((\is_int($v64 = $l2 - $l7) ? $v64 : namespace\__sub64($l2, $l7)))))) { goto B93; }
F2830::run($l4, $l1, $l2, $l7, 0);
$l5 = (namespace\__loadI64($l4 + 8));
$l6 = (namespace\__loadI64($l4));
goto B8;
B93:
$l8 = ($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t42 = namespace\__loadI328U($l8);
$t43 = namespace\__loadI328U($l8 + 1);
$t44 = namespace\__loadI328U($l8 + 2);
$t45 = namespace\__loadI328U($l8 + 3);
$t46 = namespace\__loadI328U($l8 + 4);
$t47 = namespace\__loadI328U($l8 + 5);
$t48 = namespace\__loadI328U($l8 + 6);
$t49 = namespace\__loadI328U($l8 + 7);
$t50 = namespace\__loadI328U($l8 + 8);
$t51 = namespace\__loadI328U($l8 + 9);
$t52 = namespace\__loadI328U($l8 + 10);
$t53 = namespace\__loadI328U($l8 + 11);
$t54 = namespace\__loadI328U($l8 + 12);
$t55 = namespace\__loadI328U($l8 + 13);
$t56 = namespace\__loadI328U($l8 + 14);
$t57 = namespace\__loadI328U($l8 + 15);
$l8 = (namespace\f584((0 - ((int)((((($t42 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t43 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t44 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t45 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t46 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t47 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t48 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t49 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t50 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t51 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t52 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t53 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t54 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t55 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t56 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t57 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF));
if (($l8)) { goto B104; }
F2830::run(($l4 + 16) & 0xFFFFFFFF, $l1, $l2, (\is_int($v64 = $l3 + 17) ? $v64 : namespace\__add64($l3, 17)), 1);
$l5 = (namespace\__loadI64($l4 + 24));
$l6 = (namespace\__loadI64($l4 + 16));
goto B8;
B104:
if (($l8 & 1)) { goto B8; }
$l3 = namespace\__add64($l7, ((namespace\__ctz32($l8))));
B87:
$l6 = 0;
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B138; }
if (((((namespace\__loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF))) & 223) !== 69))) { goto B138; }
F2831::run(($l4 + 32) & 0xFFFFFFFF, $l1, $l2, $l3);
$l5 = (namespace\__loadI64($l4 + 40));
$l6 = (namespace\__loadI64($l4 + 32));
goto B8;
B138:
$l5 = $l3;
B8:
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
