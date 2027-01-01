<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F688 {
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
$l3 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
__storeI64($l3 + 136, 0);
__storeI64($l3 + 128, 0);
__storeI64($l3 + 120, 0);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? (((($l5 >> 56) & 255)) & 31) : $t1;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l6) ? $l1 : $t2;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = (($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t3) { break 2; }
do {
do {
$t4 = F1684::run($l1, $l4, $l2, 0);
$l5 = $t4;
$t5 = (($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$l6 = ($l4 & 0xFFFFFFFF);
do {
$t6 = ($l7 === $l4);
if ($t6) { break 1; }
$t7 = __loadI328S((($l8 + $l6) & 0xFFFFFFFF));
$t8 = (($t7 >= 0x80000000 ? $t7 - 0x100000000 : $t7) <= __s32(4294967231));
if ($t8) { break 6; }
} while (false);
__storeI64($l3 + 88, -5764607523034234880);
__storeI32($l3 + 76, 0);
__storeI64($l3 + 80, (\is_int($v64 = $l7 - $l4) ? $v64 : __sub64($l7, $l4)));
__storeI32($l3 + 72, ($l8 + $l6) & 0xFFFFFFFF);
F65::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t9;
__storeI64($l3 + 112, $l4);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t10;
__storeI64($l3 + 104, $l5);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 96, $t11);
if (($addr = $l3 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = ((((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5) | $t12) === 0);
if ($t13) { break 2; }
$t14 = F74::run(($l3 + 120) & 0xFFFFFFFF, 24, 2361527943);
$l6 = $t14;
if (($addr = $l3 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t15);
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t16);
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t17);
break 4;
} while (false);
$t18 = (($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t18) { break 5; }
$l6 = ($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t19 = __loadI328S($l6);
$t20 = (($t19 >= 0x80000000 ? $t19 - 0x100000000 : $t19) <= __s32(4294967231));
if ($t20) { break 6; }
$t21 = __loadI328S((($l8 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t22 = (($t21 >= 0x80000000 ? $t21 - 0x100000000 : $t21) <= __s32(4294967231));
if ($t22) { break 7; }
__storeI64($l3 + 64, -5764607523034234880);
__storeI32($l3 + 52, 0);
__storeI32($l3 + 48, $l6);
__storeI64($l3 + 56, (\is_int($v64 = $l5 - $l4) ? $v64 : __sub64($l5, $l4)));
F65::run($l3, ($l3 + 48) & 0xFFFFFFFF);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t23;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t24;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t25;
$t26 = F74::run(($l3 + 120) & 0xFFFFFFFF, 24, 2361527943);
$l6 = $t26;
__storeI64($l6 + 16, $l10);
__storeI64($l6 + 8, $l9);
__storeI64($l6, $l4);
$l4 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 2;
} while (false);
break;
}
$t27 = ($l4 < 1);
if ($t27) { break 1; }
F64::run(($l3 + 96) & 0xFFFFFFFF);
} while (false);
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t28);
if (($addr = $l3 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t29);
if (($addr = $l3 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t30);
$__bloodpdfEngineG0 = ($l3 + 144) & 0xFFFFFFFF;
return;
} while (false);
F52::run(1180763971, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1180763971, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1180763971, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1180763971, 28);
throw new \RuntimeException('wasm trap: unreachable');
}
}
