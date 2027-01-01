<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2614 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$l4 = \unpack('q', \pack('e', $l2))[1];
$l5 = ((($l4 >> 52) & 4095)) & 2047;
$t0 = ($l5 !== 2047);
if ($t0) { break 1; }
do {
do {
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
$t3 = (($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$t4 = __ltu64(3, ((\is_int($v64 = $l5 - $l4) ? $v64 : __sub64($l5, $l4))));
if ($t4) { break 2; }
} while (false);
$t5 = F2778::run($l0, $l4);
$l4 = $t5;
break 2;
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32((($t6 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), 1819047278);
$l4 = (\is_int($v64 = $l4 + 4) ? $v64 : __add64($l4, 4));
} while (false);
__storeI64($l1, $l4);
break 2;
} while (false);
$l6 = 0;
do {
$l7 = $l4 & 4503599627370495;
$t7 = (($l5 | $l7) !== 0);
if ($t7) { break 1; }
$l8 = (int)(($l4 < 0));
F2779::run($l0, $l1, ($l8) ? 808333357 : 3157552, 0, 0, ($l8) ? 4 : 3);
break 2;
} while (false);
do {
$t8 = F2147::run($l5, $l7);
$l9 = $t8;
$t9 = ($l9 !== 0);
if ($t9) { break 1; }
F2634::run($l3, $l5, $l7);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t10;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t11;
} while (false);
F2635::run(($l3 + 16) & 0xFFFFFFFF, $l9);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t15;
F2153::run(($l3 + 16) & 0xFFFFFFFF, $t12, $t13, $t14, $l5, (\is_int($v64 = $l5 + $l6) ? $v64 : __add64($l5, $l6)), 4, 1);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t16;
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t17;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t18;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t19;
do {
$t20 = ($l4 > -1);
if ($t20) { break 1; }
$l9 = ($l9 << (8 & 63)) | ((($l5 >> 56) & 255));
$l5 = ($l5 << (8 & 63)) | ((($l6 >> 56) & 255));
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l6 = ($l6 << (8 & 63)) | 45;
} while (false);
F2779::run($l0, $l1, $l6, $l5, $l9, $l7);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
