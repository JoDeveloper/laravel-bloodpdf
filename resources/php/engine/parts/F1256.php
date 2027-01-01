<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1256 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$l2 = 0;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l3) ? $l1 : $t2;
$l1 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t3 = ($l4 !== $l2);
if ($t3) { break 1; }
$l2 = $l4;
break 3;
} while (false);
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 > 32);
if ($t5) { break 2; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
continue 1;
}
} while (false);
$l6 = ((($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l4 : $l2;
$l1 = ((((($l4 & 0xFFFFFFFF)) + $l5) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = !(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t6) { break 2; }
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t7;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t8 = ($l3 < 33);
if ($t8) { continue 1; }
break;
}
$l6 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
} while (false);
do {
$l4 = (\is_int($v64 = $l6 - $l2) ? $v64 : __sub64($l6, $l2));
$t9 = (($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
do {
$t10 = (($l4 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
$l4 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$t11 = __loadI328U((($l5 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = $t11;
do {
do {
$l3 = ($l5 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t12;
$t13 = ($l7 !== 34);
if ($t13) { break 1; }
$t14 = (($l1 & 255) === 34);
if ($t14) { break 2; }
break 3;
} while (false);
$t15 = ($l7 !== 39);
if ($t15) { break 2; }
$t16 = (($l1 & 255) !== 39);
if ($t16) { break 2; }
} while (false);
$l8 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l8 = ((($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l8;
$l1 = ($l3 + 1) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t17 = (($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
$l2 = $l8;
break 3;
} while (false);
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t18;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t19 = ($l3 < 33);
if ($t19) { continue 1; }
break;
}
} while (false);
$l4 = ((($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l2 : $l4;
$l1 = ((((($l6 & 0xFFFFFFFF)) + $l5) & 0xFFFFFFFF) + 4294967294) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$t20 = (($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t20) { break 1; }
$l6 = $l4;
break 3;
} while (false);
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t21;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t22 = ($l3 < 33);
if ($t22) { continue 1; }
break;
}
} while (false);
__storeI64($l0 + 8, $l6);
__storeI64($l0, $l2);
return;
} while (false);
F45::run(361094063, 50);
throw new \RuntimeException('wasm trap: unreachable');
}
}
