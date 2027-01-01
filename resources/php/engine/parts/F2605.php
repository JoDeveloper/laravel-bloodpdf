<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2605 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
do {
$t0 = !(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l3 = $t1;
$t2 = ($l3 > 32);
if ($t2) { break 1; }
do {
do {
$t3 = ($l3 === 10);
if ($t3) { break 1; }
$t4 = ($l3 !== 32);
if ($t4) { break 2; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t5 = !(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t5) { break 3; }
$t6 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = ($t6 <= 32);
if ($t7) { break 2; }
break 3;
} while (false);
$l4 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
do {
do {
$t8 = (($l1 ^ \PHP_INT_MIN) < (32 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
$t9 = !__ltu64($l2, ((\is_int($v64 = $l1 + -32) ? $v64 : __add64($l1, -32))));
if ($t9) { break 1; }
$l3 = ($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 17) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 19) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 20) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 21) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 23) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 22) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 29) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 31) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 30) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 25) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t34 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
$l3 = ((((((((int)(($t10 === 32))) | ((((int)(($t11 === 32))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t12 === 32))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t13 === 32))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t14 === 32))) | ((((int)(($t15 === 32))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t16 === 32))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t17 === 32))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($t18 === 32))) | ((((int)(($t19 === 32))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t20 === 32))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t21 === 32))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t22 === 32))) | ((((int)(($t23 === 32))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t24 === 32))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t25 === 32))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) << (16 & 31)) & 0xFFFFFFFF) | ((((((((int)(($t26 === 32))) | ((((int)(($t27 === 32))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t28 === 32))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t29 === 32))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t30 === 32))) | ((((int)(($t31 === 32))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t32 === 32))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t33 === 32))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255) | (((((((int)(($t34 === 32))) | ((((int)(($t35 === 32))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t36 === 32))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t37 === 32))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t38 === 32))) | ((((int)(($t39 === 32))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t40 === 32))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t41 === 32))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535);
$t42 = ($l3 === 4294967295);
if ($t42) { break 2; }
$l2 = __add64($l4, ((__ctz32(($l3 ^ 4294967295)))));
$t43 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t44 = ($t43 <= 32);
if ($t44) { break 3; }
break 4;
} while (false);
$l2 = $l4;
break 2;
} while (false);
$l2 = (\is_int($v64 = $l2 + 33) ? $v64 : __add64($l2, 33));
} while (false);
$t45 = F2707::run($l0, $l1, $l2);
$l2 = $t45;
} while (false);
return $l2;
}
}
