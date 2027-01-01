<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F673 {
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
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 104, 0);
__storeI64($l3 + 96, 0);
__storeI64($l3 + 88, 0);
F75::run(($l3 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, 969747469);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l3 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
__storeI32($l5, $l2);
$l6 = 1;
__storeI64($l3 + 72, 1);
$l7 = 0;
__storeI32($l3 + 68, 0);
__storeI64($l3 + 40, 0);
__storeI64($l3 + 48, 0);
__storeI64($l3 + 56, 0);
__storeI64($l3 + 80, $l4);
__storeI32($l3 + 64, $l5);
$l8 = ($l1 + 192) & 0xFFFFFFFF;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
if (($addr = $l3 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ((($t2 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t3;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t4 = ($l4 === -1);
if ($t4) { break 1; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t5;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t6;
$t7 = !(($l5 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t7) { break 3; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t8;
$l5 = ($l11 + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = $t9;
if ($t10 === 0) { break 5; } elseif ($t10 === 1) { break 5; } elseif ($t10 === 2) { break 2; } else { break 3; }
} while (false);
__storeI64($l3 + 72, $l10);
do {
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 === 0);
if ($t12) { break 1; }
F85::run($l7);
} while (false);
do {
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI6432U($l3 + 64);
F85::run($t15);
} while (false);
F264::run($l3, ($l3 + 88) & 0xFFFFFFFF);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t16;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t17;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0, $t18);
__storeI64($l0 + 16, $l6);
__storeI64($l0 + 8, $l4);
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
return;
} while (false);
if (($addr = $l5 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t19;
$t20 = ($l11 === 0);
if ($t20) { break 1; }
$l12 = $l11;
if (($addr = $l5 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t21;
$l13 = (\is_int($v64 = $l12 + $l5) ? $v64 : __add64($l12, $l5));
if (($addr = $l1 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t22;
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = (int)(($l10 < -6917529027641081856));
$l10 = ($l11) ? (((($l10 >> 56) & 255)) & 31) : $t23;
$t24 = (($l10 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t24) { break 1; }
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($l11) ? $l8 : $t25;
$l5 = ($l11 + $l5) & 0xFFFFFFFF;
$t26 = __loadI328S($l5);
$t27 = (($t26 >= 0x80000000 ? $t26 - 0x100000000 : $t26) <= __s32(4294967231));
if ($t27) { break 4; }
do {
$t28 = ($l13 === $l10);
if ($t28) { break 1; }
$t29 = __loadI328S((($l11 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t30 = (($t29 >= 0x80000000 ? $t29 - 0x100000000 : $t29) <= __s32(4294967231));
if ($t30) { break 6; }
} while (false);
F98::run(($l3 + 88) & 0xFFFFFFFF, $l5, $l12);
} while (false);
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l10 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l6 = $l10;
continue 1;
}
} while (false);
if (($addr = $l5 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t31;
__storeI64($l3 + 72, $l4);
do {
$t32 = ($l9 === 0);
if ($t32) { break 1; }
__storeI64($l3 + 48, 0);
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t33 = ($l2 === 4294967295);
if ($t33) { break 2; }
$t34 = F74::run(($l3 + 40) & 0xFFFFFFFF, 4, 969747469);
__storeI32($t34, $l2);
$t35 = !(($l2 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t35) { break 5; }
$t36 = __loadI32((((($l11 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l2 = $t36;
continue 1;
}
} while (false);
if (($addr = $l3 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t37;
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t38;
$l2 = ((($l7 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l4 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = ($l4 === 0);
if ($t39) { break 5; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t40;
$t41 = F74::run(($l3 + 64) & 0xFFFFFFFF, 4, 969747469);
__storeI32($t41, $l5);
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
continue 1;
}
} while (false);
__storeI64($l3 + 72, $l4);
F52::run(484873734, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l3 + 72, $l4);
F52::run(484873734, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(484873734, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t42;
continue 1;
}
}
}
