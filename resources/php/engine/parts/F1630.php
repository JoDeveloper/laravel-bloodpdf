<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1630 {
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
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = (((int)(($l1 === 0))) === 0);
if ($t0) { break 1; }
F99::run($l0, 48);
break 2;
} while (false);
$l3 = $l1;
do {
$t1 = ($l1 > -1);
if ($t1) { break 1; }
$t2 = ($l1 === (PHP_INT_MIN));
if ($t2) { break 3; }
$l3 = (\is_int($v64 = 0 - $l1) ? $v64 : __sub64(0, $l1));
} while (false);
do {
do {
$t3 = ((4294967295 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$l4 = (__divu((($l3 & 0xFFFFFFFF)), 1000));
break 2;
} while (false);
$l4 = __divu64($l3, 1000);
} while (false);
$l5 = __sub64($l3, ((\is_int($v64 = $l4 * 1000) ? $v64 : __mul64($l4, 1000))));
$t4 = (($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t4) { break 3; }
$l6 = ($l5 & 0xFFFFFFFF);
do {
$t5 = ((999999 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$l3 = 0;
$l5 = 0;
do {
$t6 = ($l6 === 0);
if ($t6) { break 1; }
$l7 = __remu($l6, 10);
$l3 = (($l7) ? ($l7 | 48) : 0);
do {
do {
$l8 = __remu((__divu($l6, 10)), 10);
$t7 = $l7 | $l8;
if ($t7) { break 1; }
$l9 = ((int)(($l7 !== 0)));
break 2;
} while (false);
$l9 = ($l7) ? 2 : 1;
$l3 = ($l3 << (8 & 63)) | (($l8 | 48));
} while (false);
$l5 = ((((((__divu($l6, 100)) + 48) & 0xFFFFFFFF)) << (8 & 63)) | ($l3 << (16 & 63))) | 46;
$l3 = (\is_int($v64 = $l9 + 2) ? $v64 : __add64($l9, 2));
} while (false);
$l7 = ($l4 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$t8 = ($l3 === 0);
if ($t8) { break 6; }
$l8 = __divu($l7, 10);
$l5 = ($l5 << (8 & 63)) | (((((__mul32($l8, 4294967286)) + $l7) & 0xFFFFFFFF) | 48));
$l6 = (int)(($l7 > 9));
$l7 = $l8;
$t9 = $l6;
if ($t9) { continue 1; }
break;
}
do {
$t10 = ($l1 > -1);
if ($t10) { break 1; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$t11 = ($l3 === 0);
if ($t11) { break 7; }
$l5 = ($l5 << (8 & 63)) | 45;
} while (false);
F1628::run($l0, $l5);
$l4 = (\is_int($v64 = 8 - $l3) ? $v64 : __sub64(8, $l3));
$t12 = !(($l4 ^ \PHP_INT_MIN) < (9 ^ \PHP_INT_MIN));
if ($t12) { break 7; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t13;
$l4 = (\is_int($v64 = $l3 - $l4) ? $v64 : __sub64($l3, $l4));
$t14 = (($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t14) { break 8; }
$t15 = !(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t15) { break 2; }
__storeI64($l0 + 8, $l4);
break 2;
} while (false);
__storeI32($l2 + 24, 0);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
do {
do {
$t16 = ($l4 === 0);
if ($t16) { break 1; }
$l3 = 12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = (($l4 ^ \PHP_INT_MIN) < (4294967296 ^ \PHP_INT_MIN));
if ($t17) { break 2; }
$l5 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$t18 = (($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t18) { break 12; }
$l9 = __divu64($l4, 10);
__storeI328((($l2 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), (((__add64(((\is_int($v64 = $l9 * 246) ? $v64 : __mul64($l9, 246))), $l4)) & 0xFFFFFFFF)) | 48);
$l3 = $l5;
$l4 = $l9;
continue 1;
}
} while (false);
$l7 = ($l4 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l7 === 0);
if ($t19) { break 3; }
$l4 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$t20 = (($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t20) { break 12; }
$l8 = __divu($l7, 10);
__storeI328((($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), ((((($l8 * 246) & 0xFFFFFFFF)) + $l7) & 0xFFFFFFFF) | 48);
$l3 = $l4;
$l7 = $l8;
continue 1;
}
} while (false);
__storeI328($l2 + 11, 48);
$l3 = 11;
} while (false);
do {
do {
$t21 = ($l1 <= -1);
if ($t21) { break 1; }
$l4 = $l3;
break 2;
} while (false);
$l4 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$t22 = (($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t22) { break 11; }
__storeI328((($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), 45);
} while (false);
do {
do {
$t23 = $l6;
if ($t23) { break 1; }
$l5 = -12;
break 2;
} while (false);
__storeI328($l2 + 12, 46);
__storeI328($l2 + 13, ((__divu($l6, 100)) + 48) & 0xFFFFFFFF);
do {
$l7 = __divu($l6, 10);
$l8 = __remu($l7, 10);
$l7 = ((__mul32($l7, 4294967286)) + $l6) & 0xFFFFFFFF;
$t24 = $l8 | $l7;
if ($t24) { break 1; }
$l5 = -14;
break 2;
} while (false);
__storeI328($l2 + 14, $l8 | 48);
do {
$t25 = $l7;
if ($t25) { break 1; }
$l5 = -15;
break 2;
} while (false);
__storeI328($l2 + 15, $l7 | 48);
$l5 = -16;
} while (false);
F212::run($l0, ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, 16);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t26;
$l4 = __add64((__sub64($l3, ((\is_int($v64 = $l4 + $l5) ? $v64 : __add64($l4, $l5))))), -16);
$t27 = (($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t27) { break 11; }
$t28 = !(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t28) { break 1; }
__storeI64($l0 + 8, $l4);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F45::run(2138061954, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2138061954, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2138061954, 154);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2138061954, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2138061954, 196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2138061954, 193);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2138061954, 234);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2138061954, 266);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2138061954, 292);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2138061954, 397);
throw new \RuntimeException('wasm trap: unreachable');
}
}
