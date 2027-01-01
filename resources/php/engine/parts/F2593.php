<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2593 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (\is_int($v64 = $l1 + -16) ? $v64 : __add64($l1, -16));
$l8 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = (($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 2; }
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
F2592::run(($l6 + 16) & 0xFFFFFFFF, $t1, $t2, $t3, $t4, $t5, $t6, $t7, $t8, $t9, $t10, $t11, $t12, $t13, $t14, $t15, $t16, $l3, $l4, $l5);
do {
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t17;
$l10 = ($l9 & 0xFFFFFFFF);
$t18 = (($l10 & 1) | (($l10 & 256) >> (7 & 31))) | ((((($l10 >> (16 & 31)) & 1) | (($l10 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l10 = (((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = $t18 | (((((((((($l9 >> 48) & 65535)) & 0xFFFFFFFF)) & 1) | (((((($l9 >> 55) & 511)) & 0xFFFFFFFF)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($l10 & 1) | (($l10 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF));
$l9 = $t19;
$l10 = ($l9 & 0xFFFFFFFF);
$t21 = (($l10 & 1) | (($l10 & 256) >> (7 & 31))) | ((((($l10 >> (16 & 31)) & 1) | (($l10 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l10 = (((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l10 = $t20 | ((($t21 | (((((((((($l9 >> 48) & 65535)) & 0xFFFFFFFF)) & 1) | (((((($l9 >> 55) & 511)) & 0xFFFFFFFF)) & 510)) << (6 & 31)) & 0xFFFFFFFF) | (((($l10 & 1) | (($l10 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF);
$t22 = (($l10 & 65535) === 0);
if ($t22) { break 1; }
$l1 = __add64($l2, ((__ctz32($l10))));
break 4;
} while (false);
$l8 = ($l8 + 16) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 16) ? $v64 : __add64($l2, 16));
continue 1;
}
} while (false);
$t23 = !(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t23) { break 1; }
$l8 = ($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t34 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
F2592::run($l6, $t24, $t25, $t26, $t27, $t28, $t29, $t30, $t31, $t32, $t33, $t34, $t35, $t36, $t37, $t38, $t39, $l3, $l4, $l5);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t40;
$l8 = ($l9 & 0xFFFFFFFF);
$t41 = (($l8 & 1) | (($l8 & 256) >> (7 & 31))) | ((((($l8 >> (16 & 31)) & 1) | (($l8 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l8 = (((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t43 = $t41 | (((((((((($l9 >> 48) & 65535)) & 0xFFFFFFFF)) & 1) | (((((($l9 >> 55) & 511)) & 0xFFFFFFFF)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($l8 & 1) | (($l8 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF));
$l9 = $t42;
$l8 = ($l9 & 0xFFFFFFFF);
$t44 = (($l8 & 1) | (($l8 & 256) >> (7 & 31))) | ((((($l8 >> (16 & 31)) & 1) | (($l8 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l8 = (((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l8 = ($t43 | ((($t44 | (((((((((($l9 >> 48) & 65535)) & 0xFFFFFFFF)) & 1) | (((((($l9 >> 55) & 511)) & 0xFFFFFFFF)) & 510)) << (6 & 31)) & 0xFFFFFFFF) | (((($l8 & 1) | (($l8 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)) & 65535;
$t45 = ($l8 === 0);
if ($t45) { break 1; }
$l8 = $l8 >> (((((\is_int($v64 = $l2 - $l7) ? $v64 : __sub64($l2, $l7))) & 0xFFFFFFFF)) & 31);
$t46 = ($l8 === 0);
if ($t46) { break 1; }
$l1 = __add64($l2, ((__ctz32($l8))));
} while (false);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
return $l1;
}
}
