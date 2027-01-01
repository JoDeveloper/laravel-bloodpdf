<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F666 {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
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
$t5 = __loadI32((($l2 + 16) & 0xFFFFFFFF));
$l5 = $t5;
$t6 = $l5;
if ($t6) { break 2; }
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t7;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t8;
$l9 = ($l8 & 0xFFFFFFFF);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($l7) ? $l3 : $t9;
$t10 = __loadI32((($l2 + 12) & 0xFFFFFFFF));
$l3 = $t10;
$l2 = (($l3 * 12) & 0xFFFFFFFF);
$l11 = $l3;
$l6 = $l5;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l6 === 0);
if ($t11) { break 2; }
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = !(($l11 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN));
if ($t13) { break 2; }
do {
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t15 + $l2) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t16;
$t17 = !(($l3 ^ \PHP_INT_MIN) < ($t14 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
if (($addr = $l1 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t18 + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t19;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l12 < -6917529027641081856));
$t21 = ((($l7) ? (((($l12 >> 56) & 255)) & 31) : $t20) !== $l8);
if ($t21) { break 1; }
do {
$t22 = ($l8 === 0);
if ($t22) { break 1; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t24 = F21::run(($l7) ? $l3 : $t23, $l10, $l9);
$t25 = $t24;
if ($t25) { break 2; }
} while (false);
do {
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t26;
$t27 = $l2;
if ($t27) { break 1; }
__storeI64($l0 + 12, 0);
__storeI32($l0 + 8, 1097352);
__storeI328($l0, 1);
__storeI64($l0 + 20, 0);
__storeI32($l0 + 28, 0);
break 7;
} while (false);
do {
$l12 = $l2;
if (($addr = $l5 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t28;
$l11 = (\is_int($v64 = $l12 + $l2) ? $v64 : __add64($l12, $l2));
if (($addr = $l1 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t29;
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l6 < -6917529027641081856));
$l6 = ($l3) ? (((($l6 >> 56) & 255)) & 31) : $t30;
$t31 = (($l6 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t31) { break 1; }
if (($addr = $l1 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($l3) ? (($l1 + 192) & 0xFFFFFFFF) : $t32;
$l1 = ($l3 + $l2) & 0xFFFFFFFF;
$t33 = __loadI328S($l1);
$t34 = (($t33 >= 0x80000000 ? $t33 - 0x100000000 : $t33) <= __s32(4294967231));
if ($t34) { break 5; }
do {
$t35 = ($l11 === $l6);
if ($t35) { break 1; }
$t36 = __loadI328S((($l3 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t37 = (($t36 >= 0x80000000 ? $t36 - 0x100000000 : $t36) <= __s32(4294967231));
if ($t37) { break 7; }
} while (false);
F642::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l12, 3033430771);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t38;
if (($addr = $l4 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t39;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t40;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t41);
__storeI64($l0 + 16, $l6);
__storeI32($l0 + 12, $l2);
__storeI32($l0 + 8, $l1);
__storeI328($l0, 1);
break 7;
} while (false);
__storeI64($l0 + 12, 0);
__storeI32($l0 + 8, 1097352);
__storeI328($l0, 1);
__storeI64($l0 + 20, 0);
__storeI32($l0 + 28, 0);
break 6;
} while (false);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l2 = ($l2 + 12) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
continue 1;
}
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
F52::run(1516715385, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1516715385, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
