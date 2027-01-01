<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2629 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l4 = 0;
if (((($l1 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN)))) { goto B3; }
if ((namespace\__ltu64(((\is_int($v64 = $l1 + -16) ? $v64 : namespace\__add64($l1, -16))), $l2))) { goto B3; }
$l3 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (namespace\__loadI328U($l3));
$t3 = namespace\__loadI328U($l3 + 1);
$t4 = (((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((namespace\__s32((namespace\__s8_32($l4 & 255))) < namespace\__s32(32))));
$l4 = $t3;
$t5 = namespace\__loadI328U($l3 + 3);
$t6 = $t4 | ((((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((namespace\__s32((namespace\__s8_32($l4 & 255))) < namespace\__s32(32))))) << (1 & 31)) & 0xFFFFFFFF);
$l4 = $t5;
$t7 = namespace\__loadI328U($l3 + 2);
$t8 = (((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((namespace\__s32((namespace\__s8_32($l4 & 255))) < namespace\__s32(32))))) << (3 & 31)) & 0xFFFFFFFF;
$l4 = $t7;
$t9 = namespace\__loadI328U($l3 + 4);
$t10 = $t6 | ($t8 | ((((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((namespace\__s32((namespace\__s8_32($l4 & 255))) < namespace\__s32(32))))) << (2 & 31)) & 0xFFFFFFFF));
$l4 = $t9;
$t11 = namespace\__loadI328U($l3 + 5);
$t12 = (((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((namespace\__s32((namespace\__s8_32($l4 & 255))) < namespace\__s32(32))));
$l4 = $t11;
$t13 = namespace\__loadI328U($l3 + 7);
$t14 = $t12 | ((((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((namespace\__s32((namespace\__s8_32($l4 & 255))) < namespace\__s32(32))))) << (1 & 31)) & 0xFFFFFFFF);
$l4 = $t13;
$t15 = namespace\__loadI328U($l3 + 6);
$t16 = (((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((namespace\__s32((namespace\__s8_32($l4 & 255))) < namespace\__s32(32))))) << (3 & 31)) & 0xFFFFFFFF;
$l4 = $t15;
$t17 = namespace\__loadI328U($l3 + 12);
$t18 = ($t10 | ((($t14 | ($t16 | ((((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((namespace\__s32((namespace\__s8_32($l4 & 255))) < namespace\__s32(32))))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) & 255;
$l4 = $t17;
$t19 = namespace\__loadI328U($l3 + 13);
$t20 = (((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((namespace\__s32((namespace\__s8_32($l4 & 255))) < namespace\__s32(32))));
$l4 = $t19;
$t21 = namespace\__loadI328U($l3 + 15);
$t22 = $t20 | ((((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((namespace\__s32((namespace\__s8_32($l4 & 255))) < namespace\__s32(32))))) << (1 & 31)) & 0xFFFFFFFF);
$l4 = $t21;
$t23 = namespace\__loadI328U($l3 + 14);
$t24 = (((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((namespace\__s32((namespace\__s8_32($l4 & 255))) < namespace\__s32(32))))) << (3 & 31)) & 0xFFFFFFFF;
$l4 = $t23;
$t25 = namespace\__loadI328U($l3 + 8);
$t26 = (($t22 | ($t24 | ((((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((namespace\__s32((namespace\__s8_32($l4 & 255))) < namespace\__s32(32))))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF;
$l4 = $t25;
$t27 = namespace\__loadI328U($l3 + 9);
$t28 = (((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((namespace\__s32((namespace\__s8_32($l4 & 255))) < namespace\__s32(32))));
$l4 = $t27;
$t29 = namespace\__loadI328U($l3 + 11);
$t30 = $t28 | ((((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((namespace\__s32((namespace\__s8_32($l4 & 255))) < namespace\__s32(32))))) << (1 & 31)) & 0xFFFFFFFF);
$l4 = $t29;
$l3 = (namespace\__loadI328U($l3 + 10));
$l3 = $t18 | ($t26 | ((($t30 | (((((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((namespace\__s32((namespace\__s8_32($l4 & 255))) < namespace\__s32(32))))) << (3 & 31)) & 0xFFFFFFFF) | ((((((int)(($l3 === 34))) | ((int)(($l3 === 92)))) | ((int)((namespace\__s32((namespace\__s8_32($l3 & 255))) < namespace\__s32(32))))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
if (((($l3 & 65535) === 0))) { goto B8; }
$s0 = namespace\__add64($l2, ((namespace\__ctz32($l3))));
return $s0;
B8:
$s0 = (F2630::run($l0, $l1, (\is_int($v64 = $l2 + 16) ? $v64 : namespace\__add64($l2, 16))));
return $s0;
B3:
return (F2630::run($l0, $l1, $l2));
}
}
