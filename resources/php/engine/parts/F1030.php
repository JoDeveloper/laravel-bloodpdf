<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1030 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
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
$t0 = ($l1 > 127);
if ($t0) { break 1; }
$t1 = F74::run($l0, 1, 3107494405);
__storeI328($t1, $l1);
break 2;
} while (false);
do {
do {
do {
do {
do {
$t2 = ($l1 > 2047);
if ($t2) { break 1; }
F2724::run(($l2 + 8) & 0xFFFFFFFF, $l0, 2);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t3;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
$t5 = (($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
F48::run(1553747202, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = ($l1 > 1114111);
if ($t6) { break 2; }
$t7 = (($l1 & 2095104) === 55296);
if ($t7) { break 2; }
$t8 = ($l1 >= 65536);
if ($t8) { break 4; }
F2724::run(($l2 + 40) & 0xFFFFFFFF, $l0, 3);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t9;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t10;
$t11 = (($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t11) { break 3; }
F48::run(1553747202, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l1 >> (6 & 31)) | 4294967232;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t12;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t13;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 !== 0);
if ($t15) { break 1; }
__storeI64($l2 + 88, 0);
__storeI64($l2 + 80, $l4);
__storeI32($l2 + 76, 0);
__storeI32($l2 + 72, $l6);
F1955::run(($l2 + 72) & 0xFFFFFFFF, $l4, $l4, 3107494405);
if (($addr = $l2 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t16;
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t17;
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t18);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l6);
} while (false);
__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$t19 = !(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t19) { break 5; }
__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), ($l1 & 63) | 128);
$t20 = !(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t20) { break 4; }
__storeI64($l0 + 8, $l7);
break 4;
} while (false);
F2724::run(($l2 + 24) & 0xFFFFFFFF, $l0, 3);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t21;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t22;
$t23 = !(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t23) { break 5; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t24;
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t25;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = ($t26 !== 0);
if ($t27) { break 1; }
__storeI64($l2 + 88, 0);
__storeI64($l2 + 80, $l4);
__storeI32($l2 + 76, 0);
__storeI32($l2 + 72, $l1);
F1955::run(($l2 + 72) & 0xFFFFFFFF, $l4, $l4, 3107494405);
if (($addr = $l2 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t28;
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t29;
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t30);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l1);
} while (false);
__storeI328((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), 239);
$l8 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$t31 = !(($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t31) { break 6; }
__storeI328((($l1 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), 191);
$l3 = (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2));
$t32 = !(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t32) { break 7; }
__storeI328((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), 189);
$t33 = !(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t33) { break 3; }
__storeI64($l0 + 8, $l7);
break 3;
} while (false);
$l5 = ($l1 >> (12 & 31)) | 4294967264;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t34;
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t35;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 !== 0);
if ($t37) { break 1; }
__storeI64($l2 + 88, 0);
__storeI64($l2 + 80, $l4);
__storeI32($l2 + 76, 0);
__storeI32($l2 + 72, $l6);
F1955::run(($l2 + 72) & 0xFFFFFFFF, $l4, $l4, 3107494405);
if (($addr = $l2 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t38;
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t39;
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t40);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l6);
} while (false);
__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l8 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$t41 = !(($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t41) { break 7; }
__storeI328((($l6 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l1 >> (6 & 31)) & 63) | 128);
$l3 = (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2));
$t42 = !(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t42) { break 8; }
__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), ($l1 & 63) | 128);
$t43 = !(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t43) { break 2; }
__storeI64($l0 + 8, $l7);
break 2;
} while (false);
F2724::run(($l2 + 56) & 0xFFFFFFFF, $l0, 4);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t44;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t45;
$t46 = !(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t46) { break 8; }
$l5 = ($l1 >> (18 & 31)) | 4294967280;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t47;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t48;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = ($t49 !== 0);
if ($t50) { break 1; }
__storeI64($l2 + 88, 0);
__storeI64($l2 + 80, $l4);
__storeI32($l2 + 76, 0);
__storeI32($l2 + 72, $l6);
F1955::run(($l2 + 72) & 0xFFFFFFFF, $l4, $l4, 3107494405);
if (($addr = $l2 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t51;
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t52;
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t53);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l6);
} while (false);
__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l8 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$t54 = !(($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t54) { break 9; }
__storeI328((($l6 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l1 >> (12 & 31)) & 63) | 128);
$l8 = (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2));
$t55 = !(($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t55) { break 10; }
__storeI328((($l6 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l1 >> (6 & 31)) & 63) | 128);
$l3 = (\is_int($v64 = $l3 + 3) ? $v64 : __add64($l3, 3));
$t56 = !(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t56) { break 11; }
__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), ($l1 & 63) | 128);
$t57 = !(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t57) { break 1; }
__storeI64($l0 + 8, $l7);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1553747202, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1553747202, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1553747202, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1553747202, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1553747202, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1553747202, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1553747202, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1553747202, 159);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1553747202, 173);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1553747202, 187);
throw new \RuntimeException('wasm trap: unreachable');
}
}
