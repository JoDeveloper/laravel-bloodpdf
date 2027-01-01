<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F208 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 12, 0);
__storeI32($l2 + 8, 1097352);
__storeI64($l2 + 20, 0);
__storeI32($l2 + 28, 0);
$l3 = \unpack('q', \pack('e', $l1))[1];
$l4 = $l3 & 4503599627370495;
do {
do {
$l5 = ((($l3 >> 52) & 4095)) & 2047;
$t0 = ($l5 !== 2047);
if ($t0) { break 1; }
F2144::run(($l2 + 8) & 0xFFFFFFFF, (((($l3 >> 63) & 1)) & 0xFFFFFFFF), $l4);
break 2;
} while (false);
$l6 = (int)(($l5 === 0));
$l7 = ($l6) ? $l4 : ($l4 | 4503599627370496);
$l8 = (\is_int($v64 = $l7 * 625) ? $v64 : __mul64($l7, 625));
do {
do {
do {
do {
$l4 = ($l6) ? -1074 : ((\is_int($v64 = $l5 + -1075) ? $v64 : __add64($l5, -1075)));
$t1 = ($l4 > -5);
if ($t1) { break 1; }
$t2 = (($l4 ^ \PHP_INT_MIN) < (-67 ^ \PHP_INT_MIN));
if ($t2) { break 3; }
$l4 = __add64((__shru64($l8, ((\is_int($v64 = -4 - $l4) ? $v64 : __sub64(-4, $l4))))), ((__shru64($l8, ((\is_int($v64 = -5 - $l4) ? $v64 : __sub64(-5, $l4))))) & 1));
break 2;
} while (false);
do {
do {
do {
$t3 = ($l4 < 60);
if ($t3) { break 1; }
$t4 = ($l7 === 0);
if ($t4) { break 5; }
break 2;
} while (false);
$l5 = (\is_int($v64 = $l4 + 4) ? $v64 : __add64($l4, 4));
$t5 = ($l5 === 0);
if ($t5) { break 2; }
$t6 = ((__shru64($l8, ((\is_int($v64 = 60 - $l4) ? $v64 : __sub64(60, $l4))))) === 0);
if ($t6) { break 2; }
} while (false);
F2362::run(($l2 + 8) & 0xFFFFFFFF, (((($l3 >> 63) & 1)) & 0xFFFFFFFF), $l7, $l4);
break 5;
} while (false);
$l4 = $l8 << ($l5 & 63);
} while (false);
$t7 = ($l4 !== 0);
if ($t7) { break 2; }
} while (false);
do {
$t8 = ($l3 > -1);
if ($t8) { break 1; }
F2359::run(($l2 + 8) & 0xFFFFFFFF, 1088484, 2, 1921421463);
break 3;
} while (false);
F2359::run(($l2 + 8) & 0xFFFFFFFF, 1088553, 1, 1921421463);
break 2;
} while (false);
do {
$t9 = (($l4 ^ \PHP_INT_MIN) < (10000000000000000 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
$l5 = __divu64($l4, 10000000000000000);
$t10 = F2363::run(($l5 & 0xFFFFFFFF));
$l6 = $t10;
$l8 = __divu64($l4, 100000000);
$t11 = F2149::run(((__add64(((\is_int($v64 = $l5 * 4194967296) ? $v64 : __mul64($l5, 4194967296))), $l8)) & 0xFFFFFFFF));
$l7 = $t11 | 3472328296227680304;
$l5 = ((__ctz32($l6)) & 24);
$l9 = (\is_int($v64 = 32 - $l5) ? $v64 : __sub64(32, $l5));
$l10 = $l5 | 32;
$t12 = ($l7 << ($l9 & 63)) | (__shru64((($l6 | 808464432)), $l5));
$l6 = ((__add64(((\is_int($v64 = $l8 * 4194967296) ? $v64 : __mul64($l8, 4194967296))), $l4)) & 0xFFFFFFFF);
$t13 = F2149::run($l6);
$l4 = $t13;
$l8 = $l4 | 3472328296227680304;
$l4 = __shru64((__clz64($l4)), 3);
$l4 = ($l6) ? (((($l4 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN))) ? $l4 : 4) : 4;
F2364::run(($l2 + 32) & 0xFFFFFFFF, $t12, __add64((__shru64($l7, $l10)), ($l8 << ($l9 & 63))), __shru64($l8, $l10), __sub64(20, (__add64(((($l5 >> 3) & 2305843009213693951)), $l4))), (\is_int($v64 = 4 - $l4) ? $v64 : __sub64(4, $l4)));
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t14;
$l6 = (int)(($l3 < 0));
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t15;
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($l6) ? (($l4 << (8 & 63)) | 45) : $l4;
$t18 = ($l6) ? (($l5 << (8 & 63)) | ((($l4 >> 56) & 255))) : $l5;
$l4 = $t16;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2154::run(($l2 + 8) & 0xFFFFFFFF, $t17, $t18, ($l6) ? (($l4 << (8 & 63)) | ((($l5 >> 56) & 255))) : $l4, __add64($t19, ((($l3 >> 63) & 1))));
break 2;
} while (false);
do {
do {
$t20 = ((99999999 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t20) { break 1; }
$t21 = F2149::run(($l4 & 0xFFFFFFFF));
$l5 = $t21;
$l4 = (__ctz64($l5)) & 56;
$l8 = __shru64(($l5 | 3472328296227680304), $l4);
$l5 = __shru64((__clz64($l5)), 3);
$l7 = 0;
$l9 = 8;
break 2;
} while (false);
$l8 = __divu64($l4, 100000000);
$t22 = F2149::run(($l8 & 0xFFFFFFFF));
$l5 = $t22;
$l6 = ((__add64(((\is_int($v64 = $l8 * 4194967296) ? $v64 : __mul64($l8, 4194967296))), $l4)) & 0xFFFFFFFF);
$t23 = F2149::run($l6);
$l9 = $t23;
$l7 = $l9 | 3472328296227680304;
$l4 = (__ctz64($l5)) & 56;
$l8 = (($l7 << (8 & 63)) << (($l4 ^ 56) & 63)) | (__shru64(($l5 | 3472328296227680304), $l4));
$l7 = __shru64($l7, $l4);
do {
do {
$t24 = ($l6 === 0);
if ($t24) { break 1; }
$l5 = __shru64((__clz64($l9)), 3);
break 2;
} while (false);
$l5 = __add64((__shru64((__clz64($l5)), 3)), 8);
} while (false);
$l9 = 16;
} while (false);
$t25 = (($l4 >> 3) & 2305843009213693951);
$l4 = ((($l5 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN))) ? $l5 : 4;
F2364::run(($l2 + 32) & 0xFFFFFFFF, $l8, $l7, 0, __sub64($l9, ((\is_int($v64 = $t25 + $l4) ? $v64 : __add64($t25, $l4)))), (\is_int($v64 = 4 - $l4) ? $v64 : __sub64(4, $l4)));
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t26;
$l6 = (int)(($l3 < 0));
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t27;
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($l6) ? (($l4 << (8 & 63)) | 45) : $l4;
$t30 = ($l6) ? (($l5 << (8 & 63)) | ((($l4 >> 56) & 255))) : $l5;
$l4 = $t28;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2154::run(($l2 + 8) & 0xFFFFFFFF, $t29, $t30, ($l6) ? (($l4 << (8 & 63)) | ((($l5 >> 56) & 255))) : $l4, __add64($t31, ((($l3 >> 63) & 1))));
} while (false);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t32);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t33);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t34);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
}
}
