<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1331 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
do {
do {
if (($addr = $l1 + 772) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t1 = (($l2 & 65535) < $t0);
if ($t1) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$l4 = $l2 & 65535;
$t2 = F714::run($l1, $l4);
$l2 = $t2;
do {
do {
$t3 = F714::run($l1, (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1)));
$l5 = $t3;
$t4 = ($l5 <= $l2);
if ($t4) { break 1; }
$l4 = $l5;
$l6 = $l2;
$t5 = __ltu64(((\is_int($v64 = $l4 - $l6) ? $v64 : __sub64($l4, $l6))), 10);
if ($t5) { break 1; }
do {
$t6 = __loadI6432U($l1 + 720);
$l7 = $t6;
$l8 = (\is_int($v64 = $l7 + $l4) ? $v64 : __add64($l7, $l4));
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t7;
$t8 = !(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 4;
} while (false);
do {
if (($addr = $l1 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = (($l9 === 0)) ? 1298688 : $t9;
$l4 = (\is_int($v64 = $l7 + $l6) ? $v64 : __add64($l7, $l6));
$t10 = F261::run($l2, $l9, $l4);
$t11 = (__s32((__s16_32($t10 & 65535))) < __s32(0));
if ($t11) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 4;
} while (false);
$l4 = (\is_int($v64 = $l4 + 10) ? $v64 : __add64($l4, 10));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = (\is_int($v64 = $l4 + 4) ? $v64 : __add64($l4, 4));
$t12 = (($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t12) { break 3; }
do {
$t13 = (($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t13) { break 1; }
$l6 = 2;
$t14 = F256::run($l2, $l9, $l4);
$l1 = $t14;
$t15 = F256::run($l2, $l9, (\is_int($v64 = $l4 + 2) ? $v64 : __add64($l4, 2)));
$l5 = $t15;
$t16 = F74::run(($l3 + 8) & 0xFFFFFFFF, 2, 3951619271);
__storeI3216($t16, $l5);
$l4 = __add64((($l1 & 1) ? 8 : 6), $l4);
do {
$t17 = $l1 & 8;
if ($t17) { break 1; }
$l6 = 4;
$t18 = $l1 & 64;
if ($t18) { break 1; }
$l6 = (($l1 >> (4 & 31)) & 8);
} while (false);
$l4 = (\is_int($v64 = $l4 + $l6) ? $v64 : __add64($l4, $l6));
$t19 = $l1 & 32;
if ($t19) { continue 2; }
} while (false);
break;
}
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t20);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t21);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t22);
break 3;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F45::run(1975809635, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
