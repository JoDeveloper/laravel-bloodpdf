<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2744 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (\is_int($v64 = $l2 + -8) ? $v64 : __add64($l2, -8));
$l8 = (\is_int($v64 = $l4 + -8) ? $v64 : __add64($l4, -8));
$l9 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = (($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t0) { break 2; }
$t1 = ((99999999999 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t1) { break 2; }
$t2 = (($l2 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t2) { break 4; }
$t3 = (($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t3) { break 4; }
do {
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t4;
$l11 = $l10 ^ 3472328296227680304;
$l12 = (((\is_int($v64 = $l11 + 434041037028460038) ? $v64 : __add64($l11, 434041037028460038))) | $l11) & -1085102592571150096;
$t5 = ($l12 !== 0);
if ($t5) { break 1; }
$l12 = 0;
do {
do {
$t6 = ($l5 !== 0);
if ($t6) { break 1; }
$t7 = ($l10 === 3472328296227680304);
if ($t7) { break 2; }
} while (false);
$t8 = F2631::run($l11);
$l12 = __add64($t8, ((\is_int($v64 = $l5 * 100000000) ? $v64 : __mul64($l5, 100000000))));
} while (false);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 8) ? $v64 : __add64($l3, 8));
$l5 = $l12;
continue 2;
} while (false);
break;
}
$l10 = 0;
do {
$l12 = __ctz64($l12);
$t9 = (($l12 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
$l2 = (($l12 >> 3) & 2305843009213693951);
$t10 = __loadI64((((((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1287912) & 0xFFFFFFFF));
$l10 = $l12 & 56;
$t11 = F2631::run($l11 << (((\is_int($v64 = 64 - $l10) ? $v64 : __sub64(64, $l10))) & 63));
$l5 = __add64(((\is_int($v64 = $t10 * $l5) ? $v64 : __mul64($t10, $l5))), $t11);
$l3 = (\is_int($v64 = $l2 + $l3) ? $v64 : __add64($l2, $l3));
} while (false);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l5);
__storeI328($l0, 0);
__storeI328($l0 + 24, (int)((((__shru64($l11, $l10)) & 255) === 30)));
break 2;
} while (false);
do {
$t12 = !(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
do {
$l11 = (\is_int($v64 = $l4 - $l3) ? $v64 : __sub64($l4, $l3));
$t13 = !(($l11 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t13) { break 1; }
$t14 = __loadI64((((((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1276888) & 0xFFFFFFFF));
$t15 = !(($l5 ^ \PHP_INT_MIN) < ($t14 ^ \PHP_INT_MIN));
if ($t15) { break 1; }
F2742::run(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5);
__storeI328($l0, 0);
if (($addr = $l6 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 24, $t16);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t17);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t18);
break 3;
} while (false);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t19 = (($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t19) { break 1; }
$l3 = $l4;
$l9 = 0;
break 4;
} while (false);
$t20 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t20) { break 7; }
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t21;
$l1 = ($l13 + 4294967248) & 0xFFFFFFFF;
$t22 = (($l1 & 255) > 9);
if ($t22) { break 2; }
do {
$t23 = !__ltu64($l5, 1000000000000000000);
if ($t23) { break 1; }
$l5 = __add64(((\is_int($v64 = $l5 * 10) ? $v64 : __mul64($l5, 10))), ($l1 & 255));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 2;
} while (false);
break;
}
__storeI328($l0 + 24, 0);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l5);
__storeI328($l0, 1);
break 4;
} while (false);
$l9 = (int)((($l13 & 255) === 46));
} while (false);
__storeI328($l0 + 24, $l9);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l5);
__storeI328($l0, 0);
break 2;
} while (false);
__storeI328($l0 + 24, 0);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l5);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(265761589, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(265761589, 156);
throw new \RuntimeException('wasm trap: unreachable');
}
}
