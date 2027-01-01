<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1388 {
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
$l4 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 168, 0);
__storeI64($l4 + 160, 0);
__storeI64($l4 + 152, 0);
if (($addr = $l1 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
$l6 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l5 === 0);
if ($t1) { break 2; }
if (($addr = $l1 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F65::run(($l4 + 32) & 0xFFFFFFFF, ($t2 + $l6) & 0xFFFFFFFF);
__storeI64($l4 + 96, -5764607523034234880);
__storeI32($l4 + 84, 0);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
__storeI64($l4 + 144, $l7);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t4;
__storeI64($l4 + 136, $l8);
if (($addr = $l4 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 132, $t5);
if (($addr = $l4 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
__storeI32($l4 + 128, $l9);
$l10 = (int)(($l7 < -6917529027641081856));
$l9 = ($l10) ? (($l4 + 128) & 0xFFFFFFFF) : $l9;
__storeI32($l4 + 80, $l9);
$l7 = ($l10) ? (((($l7 >> 56) & 255)) & 31) : $l8;
__storeI64($l4 + 88, $l7);
$l8 = $l7;
do {
$t7 = F66::run(($l4 + 80) & 0xFFFFFFFF, 1248240);
$l10 = $t7 & 1;
$t8 = ($l10 === 0);
if ($t8) { break 1; }
__storeI64($l4 + 72, -5764607523034234880);
__storeI64($l4 + 64, $l7);
__storeI32($l4 + 60, 0);
__storeI32($l4 + 56, $l9);
$l8 = $l7;
$t9 = F887::run(($l4 + 56) & 0xFFFFFFFF, 1247808);
$t10 = (($t9 & 1) === 0);
if ($t10) { break 1; }
$l8 = (\is_int($v64 = $l7 + -3) ? $v64 : __add64($l7, -3));
$t11 = (($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t11) { break 4; }
} while (false);
$l11 = ($l10) ? 9 : 0;
$t12 = (($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t12) { break 4; }
$t13 = (($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t13) { break 4; }
do {
$t14 = ($l11 === $l7);
if ($t14) { break 1; }
$t15 = __loadI328S((($l9 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t16 = (($t15 >= 0x80000000 ? $t15 - 0x100000000 : $t15) <= __s32(4294967231));
if ($t16) { break 6; }
} while (false);
do {
$t17 = ($l8 === $l7);
if ($t17) { break 1; }
$t18 = __loadI328S((($l9 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t19 = (($t18 >= 0x80000000 ? $t18 - 0x100000000 : $t18) <= __s32(4294967231));
if ($t19) { break 7; }
} while (false);
F98::run(($l4 + 152) & 0xFFFFFFFF, ($l9 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l11) ? $v64 : __sub64($l8, $l11)));
do {
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 < 1);
if ($t21) { break 1; }
F64::run(($l4 + 128) & 0xFFFFFFFF);
} while (false);
F98::run(($l4 + 152) & 0xFFFFFFFF, 1097342, 1);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = ($t22 !== 0);
if ($t23) { break 1; }
$t24 = F1393::run(($l1 + 192) & 0xFFFFFFFF);
$t25 = $t24 & 1;
if ($t25) { break 1; }
do {
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = ($t26 === 0);
if ($t27) { break 1; }
$t28 = __loadI6432U($l4 + 152);
F85::run($t28);
} while (false);
F311::run($l0);
break 6;
} while (false);
F264::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 152) & 0xFFFFFFFF);
__storeI32($l4 + 108, 0);
__storeI64($l4 + 344, 0);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t29;
__storeI64($l4 + 120, $l7);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 112, $t30);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 104, $t31);
F353::run(($l4 + 176) & 0xFFFFFFFF, ($l4 + 104) & 0xFFFFFFFF, 0, 595.28, 841.89);
do {
$t32 = ($l7 < 1);
if ($t32) { break 1; }
F64::run(($l4 + 104) & 0xFFFFFFFF);
} while (false);
F735::run($l0, $l1, ($l4 + 176) & 0xFFFFFFFF, $l2, $l3);
F359::run(($l4 + 176) & 0xFFFFFFFF);
break 5;
} while (false);
F45::run(1112295791, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1112295791, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1112295791, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1112295791, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 352) & 0xFFFFFFFF;
}
}
