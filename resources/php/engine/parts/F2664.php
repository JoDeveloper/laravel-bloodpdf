<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2664 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = 2;
do {
$t0 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
do {
$t1 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = __add64($l3, (((int)(($t1 === 45)))));
$t2 = (($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l6 = 1;
break 2;
} while (false);
$t3 = __loadI328U((($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l8 = $t3;
$t4 = (((($l8 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t4) { break 1; }
$l3 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
do {
$t5 = (($l8 & 255) === 48);
if ($t5) { break 1; }
do {
$t6 = __ltu64(15, ((\is_int($v64 = $l2 - $l3) ? $v64 : __sub64($l2, $l3))));
if ($t6) { break 1; }
F2714::run(($l4 + 48) & 0xFFFFFFFF, $l1, $l2, $l3);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
break 3;
} while (false);
do {
$l8 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l8 = (((((int)((((($t9 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) | ((((int)((((($t10 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((((($t11 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((((($t12 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((((($t13 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) | ((((int)((((($t14 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((((($t15 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((((($t16 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((((($t17 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) | ((((int)((((($t18 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((((($t19 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((((($t20 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((((($t21 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) | ((((int)((((($t22 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((((($t23 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((((($t24 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$t25 = (($l8 & 65535) === 0);
if ($t25) { break 1; }
$l3 = __add64($l3, ((__ctz32($l8))));
break 2;
} while (false);
do {
$l3 = (\is_int($v64 = $l7 + 17) ? $v64 : __add64($l7, 17));
$t26 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t26) { break 1; }
$t27 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l3 = ((((($t27 + 4294967248) & 0xFFFFFFFF) & 255) < 10)) ? ((\is_int($v64 = $l7 + 18) ? $v64 : __add64($l7, 18))) : $l3;
} while (false);
do {
$t28 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t28) { break 1; }
$t29 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l3 = __add64($l3, (((int)((((($t29 + 4294967248) & 0xFFFFFFFF) & 255) < 10)))));
} while (false);
$t30 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t30) { break 1; }
$t31 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t32 = (((($t31 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t32) { break 1; }
F2714::run(($l4 + 64) & 0xFFFFFFFF, $l1, $l2, (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1)));
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t33;
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t34;
break 2;
} while (false);
do {
$t35 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t35) { break 1; }
$t36 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t37 = ($t36 !== 46);
if ($t37) { break 1; }
do {
$l7 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$t38 = __ltu64(15, ((\is_int($v64 = $l2 - $l7) ? $v64 : __sub64($l2, $l7))));
if ($t38) { break 1; }
F2715::run($l4, $l1, $l2, $l7, 0);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t39;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t40;
break 3;
} while (false);
do {
$l8 = ($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t43 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t49 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t50 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t51 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t52 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t55 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t56 = \ord($__bloodpdfEngineM[$addr]);
$l8 = ((((((int)((((($t41 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) | ((((int)((((($t42 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((((($t43 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((((($t44 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((((($t45 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) | ((((int)((((($t46 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((((($t47 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((((($t48 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((((($t49 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) | ((((int)((((($t50 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((((($t51 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((((($t52 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((((($t53 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) | ((((int)((((($t54 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((((($t55 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((((($t56 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
$t57 = $l8;
if ($t57) { break 1; }
F2715::run(($l4 + 16) & 0xFFFFFFFF, $l1, $l2, (\is_int($v64 = $l3 + 17) ? $v64 : __add64($l3, 17)), 1);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t58;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t59;
break 3;
} while (false);
$t60 = $l8 & 1;
if ($t60) { break 2; }
$l3 = __add64($l7, ((__ctz32($l8))));
} while (false);
$l6 = 0;
do {
$t61 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t61) { break 1; }
$t62 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t63 = (($t62 & 223) !== 69);
if ($t63) { break 1; }
F2716::run(($l4 + 32) & 0xFFFFFFFF, $l1, $l2, $l3);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t64;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t65;
break 2;
} while (false);
$l5 = $l3;
} while (false);
__storeI64($l0 + 8, $l5);
__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
