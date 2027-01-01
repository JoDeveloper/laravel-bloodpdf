<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2142 {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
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
do {
$l5 = ((($l3 >> 52) & 4095)) & 2047;
$t0 = ($l5 === 0);
if ($t0) { break 1; }
$t1 = ($l5 !== 2047);
if ($t1) { break 2; }
F2144::run(($l2 + 8) & 0xFFFFFFFF, (((($l3 >> 63) & 1)) & 0xFFFFFFFF), $l4);
break 3;
} while (false);
do {
$t2 = ($l4 !== 0);
if ($t2) { break 1; }
F2145::run(($l2 + 8) & 0xFFFFFFFF, (((($l3 >> 63) & 1)) & 0xFFFFFFFF));
break 3;
} while (false);
F2146::run(($l2 + 8) & 0xFFFFFFFF, (((($l3 >> 63) & 1)) & 0xFFFFFFFF), 0, $l4);
break 2;
} while (false);
do {
do {
do {
do {
$t3 = F2147::run($l5, $l4);
$l6 = $t3;
$t4 = ($l6 === 0);
if ($t4) { break 1; }
$t5 = !((99999999 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
F2148::run(($l2 + 8) & 0xFFFFFFFF, (((($l3 >> 63) & 1)) & 0xFFFFFFFF), $l6, 0);
break 5;
} while (false);
$t6 = ($l4 !== 0);
if ($t6) { break 2; }
$t7 = ($l5 === 1);
if ($t7) { break 2; }
F2146::run(($l2 + 8) & 0xFFFFFFFF, (((($l3 >> 63) & 1)) & 0xFFFFFFFF), $l5, 0);
break 4;
} while (false);
$t8 = F2149::run(($l6 & 0xFFFFFFFF));
$l5 = $t8;
$l4 = (__ctz64($l5)) & 56;
$l5 = __shru64(($l5 | 3472328296227680304), $l4);
$l6 = (($l4 >> 3) & 2305843009213693951);
do {
do {
$t9 = (((int)(($l4 === 0))) === 0);
if ($t9) { break 1; }
$l4 = 12334;
break 2;
} while (false);
$l4 = ((\is_int($v64 = 0 - $l4) ? $v64 : __sub64(0, $l4))) & 56;
$l5 = ((3472328296227680304 << ($l4 & 63)) | $l5) ^ (30 << ($l4 & 63));
$l4 = 48;
} while (false);
$l7 = (\is_int($v64 = 10 - $l6) ? $v64 : __sub64(10, $l6));
$l6 = 0;
break 2;
} while (false);
F2150::run(($l2 + 32) & 0xFFFFFFFF, $l5, $l4 | 4503599627370496);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t11;
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t12;
$l7 = (\is_int($v64 = $l5 + $l8) ? $v64 : __add64($l5, $l8));
$l4 = __add64($t10, (((int)((($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))))));
$l6 = __divu64($l4, 100000000);
$l9 = ((__add64(((\is_int($v64 = $l6 * 4194967296) ? $v64 : __mul64($l6, 4194967296))), $l4)) & 0xFFFFFFFF);
$l10 = ($l6 & 0xFFFFFFFF);
$t13 = F2149::run($l10);
$l11 = $t13;
$l4 = $l11 | 3472328296227680304;
$l12 = (int)(($l10 < 10000000));
$l6 = ($l12) ? 16 : 17;
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = (\is_int($v64 = $l6 + $t14) ? $v64 : __add64($l6, $t14));
do {
do {
$t15 = !__ltu64($l7, ($l5 << (1 & 63)));
if ($t15) { break 1; }
do {
do {
$t16 = ($l9 === 0);
if ($t16) { break 1; }
$t17 = F2149::run($l9);
$l5 = $t17;
$l6 = (__clz64($l5)) & 56;
$l7 = $l5 | 3472328296227680304;
$l5 = (__shru64(-1, $l6)) & $l7;
$l10 = (int)(($l10 < 10000000));
$l5 = ($l10) ? ((($l5 >> 8) & 72057594037927935)) : $l5;
$l4 = ($l10) ? (($l7 << (56 & 63)) | ((($l4 >> 8) & 72057594037927935))) : $l4;
$l6 = __sub64((($l10) ? 15 : 16), ((($l6 >> 3) & 2305843009213693951)));
break 2;
} while (false);
$l5 = 0;
$l6 = __clz64($l11);
$t18 = $l4 << (($l6 & 56) & 63);
$l6 = (__add64(((($l10 < 10000000)) ? 8 : 0), $l6)) & 56;
$l4 = __shru64($t18, $l6);
$l6 = __sub64(8, ((($l6 >> 3) & 2305843009213693951)));
} while (false);
$l7 = 0;
break 2;
} while (false);
$t19 = F2151::run($l9);
$l5 = $t19;
$t20 = F2152::run($l8);
$l8 = $t20 | 48;
$l7 = ($l12) ? 0 : $l8;
$l4 = ($l12) ? (($l5 << (56 & 63)) | ((($l4 >> 8) & 72057594037927935))) : $l4;
$l5 = ($l12) ? (($l8 << (56 & 63)) | ((($l5 >> 8) & 72057594037927935))) : $l5;
} while (false);
F2153::run(($l2 + 32) & 0xFFFFFFFF, $l4, $l5, $l7, $l6, $l13, 3, 0);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t21;
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t22;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t23;
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t24;
} while (false);
$l10 = (int)(($l3 < 0));
F2154::run(($l2 + 8) & 0xFFFFFFFF, ($l10) ? (($l5 << (8 & 63)) | 45) : $l5, ($l10) ? (($l4 << (8 & 63)) | ((($l5 >> 56) & 255))) : $l4, ($l10) ? (($l6 << (8 & 63)) | ((($l4 >> 56) & 255))) : $l6, __add64($l7, ((($l3 >> 63) & 1))));
} while (false);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t25);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t26);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t27);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
}
}
