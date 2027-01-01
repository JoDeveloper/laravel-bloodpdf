<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2610 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
do {
$l7 = (\is_int($v64 = $l4 + 342) ? $v64 : __add64($l4, 342));
$t1 = (($l7 ^ \PHP_INT_MIN) < (651 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l5 = (($l4 < -342)) ? $l5 : ($l5 | 9218868437227405312);
break 2;
} while (false);
$t2 = __loadI64((((((($l7 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1282304) & 0xFFFFFFFF));
$l8 = __clz64($l3);
$l9 = $l3 << ($l8 & 63);
F20::run(($l6 + 48) & 0xFFFFFFFF, $t2, 0, $l9, 0);
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t3;
do {
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t4;
$t5 = (($l3 & 511) !== 511);
if ($t5) { break 1; }
$t6 = F2725::run($l9, $l7);
$l9 = $t6;
$l7 = (\is_int($v64 = $l9 + $l10) ? $v64 : __add64($l9, $l10));
$l3 = __add64((((int)((($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))))), $l3);
$l10 = -1;
do {
$t7 = ($l7 === -1);
if ($t7) { break 1; }
$l10 = $l7;
break 2;
} while (false);
$t8 = (($l3 & 511) === 511);
if ($t8) { break 3; }
} while (false);
do {
$l7 = (($l3 >> 63) & 1);
$l8 = __add64((__sub64(((__add64(((\is_int($v64 = $l4 * 217706) ? $v64 : __mul64($l4, 217706))), 71106560)) >> (16 & 63)), $l8)), $l7);
$t9 = (($l8 ^ \PHP_INT_MIN) < (2046 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
F2726::run(($l6 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l10, $l8, $l5);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t10;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t11;
break 4;
} while (false);
$l4 = __shru64($l3, ((\is_int($v64 = $l7 + 9) ? $v64 : __add64($l7, 9))));
do {
$t12 = ($l10 !== 0);
if ($t12) { break 1; }
$t13 = (($l4 & 3) !== 1);
if ($t13) { break 1; }
$t14 = (((__add64((512 << ($l7 & 63)), -1)) & $l3) !== 0);
if ($t14) { break 1; }
F2727::run(($l6 + 32) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t15;
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t16;
break 4;
} while (false);
$l5 = (__add64((__shru64(((\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1))), 1)), ($l8 << (52 & 63)))) | $l5;
} while (false);
$l3 = 0;
break 2;
} while (false);
F2727::run($l6, $l1, $l2);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t17;
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t18;
} while (false);
__storeI64($l0, $l3);
__storeI64($l0 + 8, $l5);
$__bloodpdfEngineG0 = ($l6 + 64) & 0xFFFFFFFF;
}
}
