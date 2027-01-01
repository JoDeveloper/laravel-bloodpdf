<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2667 {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = ($l2 + 4294967294) & 0xFFFFFFFF;
$l5 = ($l0 + 4294967292) & 0xFFFFFFFF;
$l6 = ($l2 + 1) & 0xFFFFFFFF;
$l7 = 320;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$l8 = 0;
$l9 = ($l5 + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l0 = $l9;
$l10 = $l1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1 = ($l10 !== 0);
if ($t1) { break 1; }
$l10 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l10 === 1);
if ($t2) { break 4; }
$t3 = !(($l1 ^ \PHP_INT_MIN) < (41 ^ \PHP_INT_MIN));
if ($t3) { break 9; }
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t4;
$l9 = ($l9 + 4294967292) & 0xFFFFFFFF;
$t5 = ($l0 === 0);
if ($t5) { continue 1; }
break 5;
}
} while (false);
$t6 = !(($l1 ^ \PHP_INT_MIN) < (41 ^ \PHP_INT_MIN));
if ($t6) { break 6; }
$t7 = __loadI6432U($l0);
$l8 = ($l8 << (32 & 63)) | $t7;
$l11 = __divu64($l8, 1000000000);
__storeI6432($l0, $l11);
$l8 = __add64(((\is_int($v64 = $l11 * -1000000000) ? $v64 : __mul64($l11, -1000000000))), $l8);
$l0 = ($l0 + 4294967292) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
continue 1;
}
} while (false);
$l10 = 0;
$t8 = (($l8 ^ \PHP_INT_MIN) < (100000000 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
} while (false);
$l11 = (\is_int($v64 = $l7 + -9) ? $v64 : __add64($l7, -9));
$t9 = !(($l11 ^ \PHP_INT_MIN) < (352 ^ \PHP_INT_MIN));
if ($t9) { break 5; }
$l1 = __divu64($l8, 100000000);
__storeI328((($l2 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF), ((($l1 & 0xFFFFFFFF)) + 48) & 0xFFFFFFFF);
$t10 = ($l7 >= 353);
if ($t10) { break 6; }
$t11 = F2151::run(((__add64(((\is_int($v64 = $l1 * 4194967296) ? $v64 : __mul64($l1, 4194967296))), $l8)) & 0xFFFFFFFF));
__storeI64((((($l2 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF), $t11);
$l7 = $l11;
$l1 = $l10;
continue 9;
} while (false);
do {
$t12 = F2616::run($l8);
$l11 = $t12;
$l10 = (\is_int($v64 = $l7 - $l11) ? $v64 : __sub64($l7, $l11));
$t13 = ((332 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t13) { break 1; }
do {
$t14 = ((99 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
do {
$t15 = ((9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t15) { break 1; }
__storeI328((($l2 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l8 & 0xFFFFFFFF)) | 48);
break 10;
} while (false);
$t16 = __loadI3216U((((((($l8 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF) + 1276688) & 0xFFFFFFFF));
__storeI3216((($l2 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t16);
break 9;
} while (false);
F2628::run($l3, ($l8 & 0xFFFFFFFF), $l11);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2670::run($l2, $l10, $t17, $l11);
break 8;
} while (false);
do {
$t18 = ((99 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
do {
$t19 = ((9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t19) { break 1; }
$l1 = 0;
$l7 = $l10;
$t20 = ((351 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t20) { continue 10; }
__storeI328((($l2 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l8 & 0xFFFFFFFF)) | 48);
$l7 = $l10;
continue 10;
} while (false);
$l1 = 0;
$l7 = $l10;
$t21 = ((351 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t21) { continue 9; }
$l0 = ($l10 & 0xFFFFFFFF);
$l9 = ((($l8 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
$t22 = __loadI328U((($l9 + 1276688) & 0xFFFFFFFF));
__storeI328((($l2 + $l0) & 0xFFFFFFFF), $t22);
$l7 = 351;
$t23 = ($l10 === 351);
if ($t23) { continue 9; }
$t24 = __loadI328U((($l9 + 1276689) & 0xFFFFFFFF));
__storeI328((($l6 + $l0) & 0xFFFFFFFF), $t24);
$l7 = $l10;
continue 9;
} while (false);
$l1 = (\is_int($v64 = 352 - $l10) ? $v64 : __sub64(352, $l10));
do {
$l0 = (int)(((351 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)));
$t25 = $l0;
if ($t25) { break 1; }
$t26 = (($l1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t26) { break 1; }
F2628::run($l3, ($l8 & 0xFFFFFFFF), $l11);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2670::run($l2, $l10, $t27, $l11);
break 8;
} while (false);
$t28 = $l0;
if ($t28) { break 7; }
do {
$t29 = !(($l1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t29) { break 1; }
$t30 = ((343 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t30) { break 7; }
} while (false);
$l0 = ($l4 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t31 = ((9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t31) { break 1; }
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$t32 = !(($l11 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t32) { break 9; }
__storeI328((($l2 + ((((\is_int($v64 = $l11 + $l10) ? $v64 : __add64($l11, $l10))) & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l8 & 0xFFFFFFFF)) | 48);
break 9;
} while (false);
$l7 = __divu64($l8, 100);
$l12 = (__add64(((\is_int($v64 = $l7 * -100) ? $v64 : __mul64($l7, -100))), $l8)) << (1 & 63);
do {
$l13 = (\is_int($v64 = $l11 + -2) ? $v64 : __add64($l11, -2));
$t33 = !(($l13 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t33) { break 1; }
$t34 = __loadI328U((((($l12 & 0xFFFFFFFF)) + 1276688) & 0xFFFFFFFF));
__storeI328($l0, $t34);
} while (false);
do {
$t35 = !__ltu64(((\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1))), $l1);
if ($t35) { break 1; }
$t36 = __loadI328U((((($l12 & 0xFFFFFFFF)) + 1276689) & 0xFFFFFFFF));
__storeI328((($l0 + 1) & 0xFFFFFFFF), $t36);
} while (false);
$l0 = ($l0 + 4294967294) & 0xFFFFFFFF;
$l9 = (int)(((99 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)));
$l8 = $l7;
$l11 = $l13;
$t37 = ($l9 === 0);
if ($t37) { break 8; }
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
} while (false);
F48::run(28269510, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(28269510, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(28269510, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(28269510, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t38 = __loadI64(((((((((\is_int($v64 = $l11 - $l1) ? $v64 : __sub64($l11, $l1))) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1266432) & 0xFFFFFFFF));
$t39 = F2151::run(((__divu64($l8, $t38)) & 0xFFFFFFFF));
$l8 = __shru64($t39, ((\is_int($v64 = $l1 * 56) ? $v64 : __mul64($l1, 56))));
do {
$t40 = ((349 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t40) { break 1; }
F2670::run($l2, $l10, $l8, $l1);
break 2;
} while (false);
do {
$t41 = ($l10 === 350);
if ($t41) { break 1; }
__storeI648($l2 + 351, $l8);
break 2;
} while (false);
__storeI6416($l2 + 350, $l8);
} while (false);
$l1 = 0;
$l7 = $l10;
continue 1;
}
return $s0;
}
}
