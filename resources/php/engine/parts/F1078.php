<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1078 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F65::run(($l3 + 32) & 0xFFFFFFFF, $l1);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
__storeI64($l3 + 72, $l4);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 64, $t1);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 56, $t2);
F670::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
if (($addr = $l3 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
do {
$t7 = ($l4 < 1);
if ($t7) { break 1; }
F64::run(($l3 + 56) & 0xFFFFFFFF);
} while (false);
__storeI32($l3 + 140, $l7);
__storeI32($l3 + 136, $l8);
__storeI64($l3 + 152, $l5);
__storeI64($l3 + 144, $l6);
$l7 = 0;
do {
do {
do {
do {
do {
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6;
$l4 = (\is_int($v64 = $l6 + -12) ? $v64 : __add64($l6, -12));
$t8 = !((1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
$t9 = ($l6 === 0);
if ($t9) { break 2; }
break 4;
} while (false);
do {
$t10 = ($l4 & 0xFFFFFFFF);
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 3; } else { break 1; }
} while (false);
$t11 = F21::run((($l5 < -6917529027641081856)) ? (($l3 + 136) & 0xFFFFFFFF) : $l8, 1059012, 12);
$t12 = $t11;
if ($t12) { break 3; }
} while (false);
do {
$t13 = ($l5 < 1);
if ($t13) { break 1; }
F64::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
$l8 = 1;
__storeI328($l0 + 8, 1);
break 3;
} while (false);
$t14 = F21::run((($l5 < -6917529027641081856)) ? (($l3 + 136) & 0xFFFFFFFF) : $l8, 1059025, 13);
$l7 = (int)(($t14 === 0));
} while (false);
do {
$t15 = ($l5 < 1);
if ($t15) { break 1; }
F64::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
do {
$t16 = ($l7 === 0);
if ($t16) { break 1; }
__storeI328($l0 + 8, 2);
$l8 = 1;
break 2;
} while (false);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1079::run(($l3 + 80) & 0xFFFFFFFF, $l1, $t17, $t18, $t19, $t20);
$l8 = 1;
do {
if (($addr = $l3 + 80) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$t22 = ($t21 !== 1);
if ($t22) { break 1; }
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t23;
__storeI64($l3 + 128, $l5);
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t24;
__storeI64($l3 + 120, $l6);
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t25;
__storeI64($l3 + 112, $l4);
__storeI328($l0 + 8, 0);
__storeI64($l0 + 16, $l4);
__storeI64($l0 + 24, $l6);
__storeI64($l0 + 32, $l5);
break 2;
} while (false);
$l8 = 0;
} while (false);
__storeI328($l0, $l8);
$__bloodpdfEngineG0 = ($l3 + 160) & 0xFFFFFFFF;
}
}
