<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F328 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l6 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = ($l5 >= 256);
if ($t0) { break 1; }
do {
if (($addr = $l0 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
$t2 = ($l7 === 4294967295);
if ($t2) { break 1; }
$t3 = !(($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$l7 = ($l1 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = __loadI64((($l7 + 272) & 0xFFFFFFFF));
$t5 = __loadI64((($l7 + 280) & 0xFFFFFFFF));
$t6 = F340::run($l0, $t4, $t5);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
$l7 = ($l7 + 264) & 0xFFFFFFFF;
$t8 = F66::run($l7, 1240384);
$t9 = $t8 & 1;
if ($t9) { break 1; }
$l8 = ($l6 + 32) & 0xFFFFFFFF;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t10);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t11);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t12);
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 24, $t13);
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t14);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t15);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t16);
do {
do {
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t17;
$t18 = ($l9 > 0);
if ($t18) { break 1; }
$t19 = ($l9 !== -5764607523034234880);
if ($t19) { break 2; }
} while (false);
F73::run($l8);
} while (false);
__storeI32($l6 + 60, $l3);
__storeI32($l6 + 56, 0);
$t20 = F68::run($l4, 64, 1235903021);
__copy($__bloodpdfEngineM, $t20, $l6, 64);
} while (false);
$l7 = ($l5 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t21;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l9 === 0);
if ($t22) { break 2; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F328::run(($t23 + $l5) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l7);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 64) & 0xFFFFFFFF;
}
}
