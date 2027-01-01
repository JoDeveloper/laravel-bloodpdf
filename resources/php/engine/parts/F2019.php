<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2019 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l10 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
F2022::run($l10, $l0, $l1, $l2);
do {
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t0;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t1;
$t2 = !(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t3;
$l14 = ((($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l13;
$l0 = ($l4 + (((($l13 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t4 = ($l14 === $l13);
if ($t4) { break 1; }
if (($addr = $l0) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t6 = $t5;
if ($t6) { break 2; }
$l14 = $l13;
} while (false);
$l5 = ((($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? $l12 : $l2;
$l4 = ($l12 & 0xFFFFFFFF);
$l0 = ($l1 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l8 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t7;
$l13 = $l11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l12 === $l13);
if ($t8) { break 2; }
$t9 = ($l12 === $l5);
if ($t9) { break 5; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F133::run($l8, $t10);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l0 = ($l0 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l13 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$t11 = ($l13 === 0);
if ($t11) { break 4; }
do {
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = !(($t12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t13) { break 1; }
__storeI64($l7, (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1)));
} while (false);
$t14 = !(($l12 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t14) { break 5; }
__storeI32($l10 + 40, 65537);
__storeI3216($l10 + 44, 257);
__storeI6432($l10 + 28, $l3);
__storeI32($l10 + 36, (((\is_int($v64 = $l11 - $l12) ? $v64 : __sub64($l11, $l12))) & 0xFFFFFFFF));
__storeI32($l10 + 32, $l15);
$t15 = __loadI32((($l1 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l0 = $t15;
__storeI32($l10 + 20, ((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < __s32(4294967295))) ? ($l0 & 1073741823) : $l0);
__storeI6432($l10 + 24, $l14);
F1903::run($l9, ($l10 + 20) & 0xFFFFFFFF);
__storeI64($l6, (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1)));
break 6;
} while (false);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
__storeI64($l6, $l13);
$l0 = ($l0 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1505498557, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1505498557, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1505498557, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l10 + 48) & 0xFFFFFFFF;
}
}
