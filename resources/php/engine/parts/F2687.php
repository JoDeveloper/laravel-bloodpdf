<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2687 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l12 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
__storeI64($l12 + 24, $l9);
__storeI64($l12 + 16, $l8);
__storeI32($l12 + 8, $l7);
do {
do {
$t0 = ($l3 !== 0);
if ($t0) { break 1; }
$t1 = F2676::run($l0, $l1, $l2, $l4, ($l12 + 8) & 0xFFFFFFFF, $l11);
$l3 = $t1;
$t2 = (((int)(($l3 === 0))) === 0);
if ($t2) { break 1; }
if (($addr = $l12 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2681::run($t3, $t4, $t5);
$l1 = 0;
break 2;
} while (false);
do {
$t6 = F2605::run($l0, $l1, $l3);
$l3 = $t6;
$t7 = !(($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
do {
$t8 = __loadI328U((($l0 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = $t8;
$t9 = ($l7 === 125);
if ($t9) { break 1; }
$t10 = ($l7 !== 44);
if ($t10) { break 2; }
if (($addr = $l12 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = F2686::run($l0, $l1, (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1)), $l4, $l5, $l6, $t11, $t12, $t13, $l10, $l11);
$l1 = $t14;
break 3;
} while (false);
if (($addr = $l12 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2685::run($l5, $l6, $t15, $t16, $t17, $l10);
$l1 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
break 2;
} while (false);
if (($addr = $l12 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2681::run($t18, $t19, $t20);
__storeI328($l11 + 24, 5);
$l1 = 0;
__storeI64($l11 + 8, 0);
__storeI64($l11, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l12 + 32) & 0xFFFFFFFF;
return $l1;
}
}
