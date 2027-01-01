<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2623 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
do {
$t0 = (($l1 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = __ltu64(((\is_int($v64 = $l1 + -16) ? $v64 : __add64($l1, -16))), $l2);
if ($t1) { break 1; }
do {
$l3 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t2;
if (($addr = $l3 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = (((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((__s32((__s8_32($l4 & 255))) < __s32(32))));
$l4 = $t3;
if (($addr = $l3 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = $t4 | ((((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((__s32((__s8_32($l4 & 255))) < __s32(32))))) << (1 & 31)) & 0xFFFFFFFF);
$l4 = $t5;
if (($addr = $l3 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = (((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((__s32((__s8_32($l4 & 255))) < __s32(32))))) << (3 & 31)) & 0xFFFFFFFF;
$l4 = $t7;
if (($addr = $l3 + 4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = $t6 | ($t8 | ((((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((__s32((__s8_32($l4 & 255))) < __s32(32))))) << (2 & 31)) & 0xFFFFFFFF));
$l4 = $t9;
if (($addr = $l3 + 5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = (((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((__s32((__s8_32($l4 & 255))) < __s32(32))));
$l4 = $t11;
if (($addr = $l3 + 7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = $t12 | ((((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((__s32((__s8_32($l4 & 255))) < __s32(32))))) << (1 & 31)) & 0xFFFFFFFF);
$l4 = $t13;
if (($addr = $l3 + 6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = (((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((__s32((__s8_32($l4 & 255))) < __s32(32))))) << (3 & 31)) & 0xFFFFFFFF;
$l4 = $t15;
if (($addr = $l3 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = ($t10 | ((($t14 | ($t16 | ((((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((__s32((__s8_32($l4 & 255))) < __s32(32))))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) & 255;
$l4 = $t17;
if (($addr = $l3 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$t20 = (((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((__s32((__s8_32($l4 & 255))) < __s32(32))));
$l4 = $t19;
if (($addr = $l3 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$t22 = $t20 | ((((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((__s32((__s8_32($l4 & 255))) < __s32(32))))) << (1 & 31)) & 0xFFFFFFFF);
$l4 = $t21;
if (($addr = $l3 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$t24 = (((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((__s32((__s8_32($l4 & 255))) < __s32(32))))) << (3 & 31)) & 0xFFFFFFFF;
$l4 = $t23;
if (($addr = $l3 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$t26 = (($t22 | ($t24 | ((((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((__s32((__s8_32($l4 & 255))) < __s32(32))))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF;
$l4 = $t25;
if (($addr = $l3 + 9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$t28 = (((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((__s32((__s8_32($l4 & 255))) < __s32(32))));
$l4 = $t27;
if (($addr = $l3 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$t30 = $t28 | ((((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((__s32((__s8_32($l4 & 255))) < __s32(32))))) << (1 & 31)) & 0xFFFFFFFF);
$l4 = $t29;
if (($addr = $l3 + 10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t31;
$l3 = $t18 | ($t26 | ((($t30 | (((((((int)(($l4 === 34))) | ((int)(($l4 === 92)))) | ((int)((__s32((__s8_32($l4 & 255))) < __s32(32))))) << (3 & 31)) & 0xFFFFFFFF) | ((((((int)(($l3 === 34))) | ((int)(($l3 === 92)))) | ((int)((__s32((__s8_32($l3 & 255))) < __s32(32))))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$t32 = (($l3 & 65535) === 0);
if ($t32) { break 1; }
$s0 = __add64($l2, ((__ctz32($l3))));
return $s0;
} while (false);
$t33 = F2624::run($l0, $l1, (\is_int($v64 = $l2 + 16) ? $v64 : __add64($l2, 16)));
$s0 = $t33;
return $s0;
} while (false);
$t34 = F2624::run($l0, $l1, $l2);
return $t34;
}
}
