<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F761 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
if (($addr = $l0 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l3 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l4 = (($l3 >> 9) & 36028797018963967);
$l5 = (int)(($l1 === 0));
F1960::run($l0, ($l5) ? 0 : ((\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1))));
do {
$t2 = $l5;
if ($t2) { break 1; }
$l3 = __sub64($l1, ($l3 & -512));
$t3 = (($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t3) { break 3; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
$t5 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t5) { break 4; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t6;
$l7 = ($l4 & 0xFFFFFFFF);
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t7 !== 0);
if ($t8) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l6);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l5);
F106::run(($l2 + 8) & 0xFFFFFFFF, $l6, $l6, 3597915761);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t10;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t11);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l5);
} while (false);
$l5 = ((($l5 + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = !(($l3 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN));
if ($t13) { break 1; }
__storeI64($l5, $l3);
} while (false);
__storeI64($l0 + 216, $l1);
if (($addr = $l0 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t14;
$l4 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
if (($addr = $l0 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ((((__mul32((($l3 & 0xFFFFFFFF)), 12)) + $t15) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
$l7 = ($l1 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l4 === -1);
if ($t16) { break 2; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 < $l7);
if ($t18) { break 2; }
__storeI64($l0 + 104, $l4);
$l5 = ($l5 + 4294967284) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
continue 1;
}
} while (false);
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t19;
$l4 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ((((__mul32((($l1 & 0xFFFFFFFF)), 12)) + $t20) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l4 === -1);
if ($t21) { break 2; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t23 = ($t22 < $l7);
if ($t23) { break 2; }
__storeI64($l0 + 152, $l4);
$l5 = ($l5 + 4294967284) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1798957880, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1798957880, 40);
throw new \RuntimeException('wasm trap: unreachable');
}
}
