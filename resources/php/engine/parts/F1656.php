<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1656 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l9 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
__storeI64($l9 + 24, $l4);
__storeI32($l9 + 12, $l2);
__storeI64($l9 + 16, $l3);
$l2 = (int)(($l4 < -6917529027641081856));
$l10 = ($l2) ? (((($l4 >> 56) & 255)) & 31) : $l3;
$l11 = ($l10 & 0xFFFFFFFF);
__storeI32($l9 + 8, $l1);
$l12 = ($l2) ? (($l9 + 8) & 0xFFFFFFFF) : $l1;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t0;
$l3 = 1;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1;
$l1 = $l14;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = !(($l3 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t2) { break 2; }
do {
$t3 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l15 = $t3;
$t4 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l15 < -6917529027641081856));
$t5 = ((($l2) ? (((($l15 >> 56) & 255)) & 31) : $t4) !== $l10);
if ($t5) { break 1; }
do {
$t6 = ($l10 === 0);
if ($t6) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t8 = F21::run(($l2) ? $l1 : $t7, $l12, $l11);
$t9 = $t8;
if ($t9) { break 2; }
} while (false);
do {
$t10 = ($l4 < 1);
if ($t10) { break 1; }
F64::run(($l9 + 8) & 0xFFFFFFFF);
} while (false);
do {
$l1 = ($l14 + (__mul32((($l3 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 < 1);
if ($t12) { break 1; }
F64::run($l1);
} while (false);
__storeI64($l1 + 16, $l8);
__storeI64($l1 + 8, $l7);
__storeI32($l1 + 4, $l6);
__storeI32($l1, $l5);
break 4;
} while (false);
$l3 = (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2));
$l1 = ($l1 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t13 = F74::run($l0, 24, 368105221);
$l1 = $t13;
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t14);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t15);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t16);
$t17 = F74::run($l0, 24, 368105221);
$l1 = $t17;
__storeI64($l1 + 16, $l8);
__storeI64($l1 + 8, $l7);
__storeI32($l1 + 4, $l6);
__storeI32($l1, $l5);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 32) & 0xFFFFFFFF;
}
}
