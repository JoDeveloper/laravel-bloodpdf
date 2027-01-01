<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1925 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F1339::run(($l5 + 48) & 0xFFFFFFFF, $l0, $l1, $l2, $l3);
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
if (($addr = $l5 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F20::run($l5, $t2, 0, 3, 0);
do {
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 === 0);
if ($t4) { break 1; }
F45::run(1318246139, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t5;
$l3 = (\is_int($v64 = $l2 + 2) ? $v64 : __add64($l2, 2));
$t6 = (($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t6) { break 2; }
if (($addr = $l0 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = !(($l3 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN));
if ($t8) { break 3; }
if (($addr = $l0 + 1576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t9;
if (($addr = $l0 + 1472) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = __loadI32((($t10 + (((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t11;
$l6 = $l1 >> (8 & 31);
$l3 = (\is_int($v64 = $l2 - $l6) ? $v64 : __sub64($l2, $l6));
$l2 = ((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? 0 : $l3;
if (($addr = $l0 + 1568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($t12 + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = ($l1 & 255);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l3 === 0);
if ($t13) { break 7; }
$t14 = ($l2 === 0);
if ($t14) { break 5; }
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l5 + 120, $t15);
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 112, $t16);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 104, $t17);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 96, $t18);
$t19 = F74::run($l4, 28, 2636492279);
$l1 = $t19;
if (($addr = $l5 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l1 + 24, $t20);
if (($addr = $l5 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t21);
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t22);
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t23);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l0 = ($l0 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t24 = (($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t24) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t25;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l7 < -6917529027641081856));
$l7 = ($l6) ? (((($l7 >> 56) & 255)) & 31) : $t26;
$t27 = !(($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t27) { break 5; }
} while (false);
F48::run(1318246139, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1318246139, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1318246139, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1318246139, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l6) ? $l1 : $t28;
do {
$t29 = ($l2 === $l7);
if ($t29) { break 1; }
$t30 = __loadI328S((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t31 = (($t30 >= 0x80000000 ? $t30 - 0x100000000 : $t30) <= __s32(4294967231));
if ($t31) { break 3; }
} while (false);
do {
$t32 = ($l3 === $l7);
if ($t32) { break 1; }
$t33 = __loadI328S((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t34 = (($t33 >= 0x80000000 ? $t33 - 0x100000000 : $t33) <= __s32(4294967231));
if ($t34) { break 4; }
} while (false);
F642::run(($l5 + 24) & 0xFFFFFFFF, ($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l3 - $l2) ? $v64 : __sub64($l3, $l2)), 2636492279);
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t35;
__storeI64($l5 + 144, $l3);
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 136, $t36);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 128, $t37);
F1540::run(($l5 + 152) & 0xFFFFFFFF, $l0, ($l5 + 128) & 0xFFFFFFFF, 1, 1, 0);
do {
$t38 = ($l3 < 1);
if ($t38) { break 1; }
F64::run(($l5 + 128) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t39;
if (($addr = $l5 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t40;
$l0 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t41 = ($l3 === 0);
if ($t41) { break 2; }
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l5 + 88, $t42);
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 80, $t43);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 72, $t44);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 64, $t45);
$t46 = F74::run($l4, 28, 2636492279);
$l1 = $t46;
if (($addr = $l5 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l1 + 24, $t47);
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t48);
if (($addr = $l5 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t49);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t50);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l0 = ($l0 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l5 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t52 = ($t51 === 0);
if ($t52) { break 1; }
F85::run($l6);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 176) & 0xFFFFFFFF;
return;
} while (false);
F52::run(1318246139, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1318246139, 38);
throw new \RuntimeException('wasm trap: unreachable');
}
}
