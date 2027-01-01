<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1236 {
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
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, 0);
__storeI64($l3 + 56, 0);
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
$l6 = $l2 & 255;
$l5 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l4 & 0xFFFFFFFF);
$l1 = ($l8 + $l9) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = $l5;
$t3 = ($l7 === $l10);
if ($t3) { break 2; }
$l5 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t4;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t5 = ($l2 !== $l6);
if ($t5) { continue 1; }
break;
}
$t6 = (($l10 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t6) { break 3; }
$l1 = ($l8 + $l9) & 0xFFFFFFFF;
$t7 = __loadI328S($l1);
$t8 = (($t7 >= 0x80000000 ? $t7 - 0x100000000 : $t7) <= __s32(4294967231));
if ($t8) { break 4; }
F642::run(($l3 + 32) & 0xFFFFFFFF, $l1, (\is_int($v64 = $l10 - $l4) ? $v64 : __sub64($l10, $l4)), 3756483485);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t9;
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t10;
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t11;
$t12 = F74::run(($l3 + 56) & 0xFFFFFFFF, 24, 3756483485);
$l1 = $t12;
__storeI64($l1 + 16, $l11);
__storeI64($l1 + 8, $l4);
__storeI64($l1, $l10);
$l4 = $l5;
continue 2;
} while (false);
break;
}
$t13 = (($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t13) { break 3; }
do {
$t14 = ($l7 === $l4);
if ($t14) { break 1; }
$t15 = __loadI328S((($l8 + $l9) & 0xFFFFFFFF));
$t16 = (($t15 >= 0x80000000 ? $t15 - 0x100000000 : $t15) <= __s32(4294967231));
if ($t16) { break 5; }
} while (false);
F642::run(($l3 + 8) & 0xFFFFFFFF, ($l8 + $l9) & 0xFFFFFFFF, (\is_int($v64 = $l7 - $l4) ? $v64 : __sub64($l7, $l4)), 3756483485);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t17;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t18;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t19;
$t20 = F74::run(($l3 + 56) & 0xFFFFFFFF, 24, 3756483485);
$l1 = $t20;
__storeI64($l1 + 16, $l7);
__storeI64($l1 + 8, $l10);
__storeI64($l1, $l5);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t21);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t22);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t23);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1878241742, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1878241742, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1878241742, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1878241742, 34);
throw new \RuntimeException('wasm trap: unreachable');
}
}
