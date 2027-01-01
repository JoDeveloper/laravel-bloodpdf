<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1895 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
do {
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t2 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t3 = __loadI328U((($l2 + 26) & 0xFFFFFFFF));
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
if (($addr = $l2 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
$t6 = ($l6 === 0);
if ($t6) { break 1; }
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t7;
$l2 = (($l7 * 12) & 0xFFFFFFFF);
$l8 = $l6;
$l9 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l8 === 0);
if ($t8) { break 2; }
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = !(($l9 ^ \PHP_INT_MIN) < ($t9 ^ \PHP_INT_MIN));
if ($t10) { break 2; }
do {
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t13 = __loadI32((($t12 + $l2) & 0xFFFFFFFF));
$l6 = $t13;
$t14 = !(($l6 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
if (($addr = $l1 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t16 = F299::run(($t15 + ((($l6 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l3);
$t17 = (($t16 & 1) === 0);
if ($t17) { break 1; }
F2042::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l9);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t18;
if (($addr = $l4 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t19;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t20;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t21);
__storeI64($l0 + 16, $l8);
__storeI32($l0 + 12, $l2);
__storeI32($l0 + 8, $l1);
$l5 = 1;
break 3;
} while (false);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l2 = ($l2 + 12) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
continue 1;
}
} while (false);
__storeI328($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
