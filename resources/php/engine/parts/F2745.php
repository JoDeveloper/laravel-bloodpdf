<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2745 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$l3 = (\is_int($v64 = $l1 + 342) ? $v64 : __add64($l1, 342));
$t0 = (($l3 ^ \PHP_INT_MIN) < (651 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l0 = (($l1 < -342)) ? 0 : 9218868437227405312;
break 2;
} while (false);
$t1 = __loadI64((((((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1282304) & 0xFFFFFFFF));
$l4 = __clz64($l0);
$l0 = $l0 << ($l4 & 63);
F20::run($l2, $t1, 0, $l0, 0);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
do {
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
$t4 = (($l6 & 511) !== 511);
if ($t4) { break 1; }
$t5 = F2725::run($l0, $l3);
$l0 = $t5;
$l5 = (\is_int($v64 = $l0 + $l5) ? $v64 : __add64($l0, $l5));
$l6 = __add64((((int)((($l5 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN))))), $l6);
$l0 = -1;
$t6 = ($l5 !== -1);
if ($t6) { break 1; }
$l5 = -1;
$t7 = (($l6 & 511) === 511);
if ($t7) { break 2; }
} while (false);
$l0 = -1;
$t8 = __sub64(((__add64(((\is_int($v64 = $l1 * 217706) ? $v64 : __mul64($l1, 217706))), 71106560)) >> (16 & 63)), $l4);
$l1 = (($l6 >> 63) & 1);
$l3 = (\is_int($v64 = $t8 + $l1) ? $v64 : __add64($t8, $l1));
$t9 = ((2045 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
$l4 = __shru64($l6, ((\is_int($v64 = $l1 + 9) ? $v64 : __add64($l1, 9))));
do {
$t10 = ((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
$t11 = (($l4 & 3) !== 1);
if ($t11) { break 1; }
$l0 = -1;
$t12 = (((__add64((512 << ($l1 & 63)), -1)) & $l6) === 0);
if ($t12) { break 2; }
} while (false);
$l0 = __add64((__shru64(((\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1))), 1)), ($l3 << (52 & 63)));
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}
}
