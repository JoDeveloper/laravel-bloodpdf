<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1528 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l11 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = 0;
__storeI64($l11 + 104, 0);
__storeI64($l11 + 96, 0);
__storeI64($l11 + 88, 0);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l6 === $l12);
if ($t0) { break 2; }
$l13 = (\is_int($v64 = $l5 + $l12) ? $v64 : __add64($l5, $l12));
$t1 = (($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t1) { break 3; }
do {
$t2 = !(($l13 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$t3 = !(($l13 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t3) { break 5; }
$t4 = __loadI328U((($l3 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t5 = $t4;
if ($t5) { break 1; }
F813::run(($l11 + 88) & 0xFFFFFFFF, $l13);
} while (false);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
continue 1;
}
} while (false);
__storeI64($l11 + 80, 0);
__storeI64($l11 + 72, 0);
__storeI64($l11 + 64, 0);
if (($addr = $l11 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t6;
$l6 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l9 = ($l9 - $l10) * (0.5);
$l14 = ($l11 + 49) & 0xFFFFFFFF;
$l15 = ($l11 + 24) & 0xFFFFFFFF;
if (($addr = $l11 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t7;
$l3 = $l16;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t8 = ($l13 === $l12);
if ($t8) { break 1; }
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
$t10 = (($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t10) { break 2; }
F48::run(1823055849, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l11 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 === 0);
if ($t12) { break 1; }
F85::run($l16);
} while (false);
if (($addr = $l11 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t13);
if (($addr = $l11 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t14);
if (($addr = $l11 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t15);
$__bloodpdfEngineG0 = ($l11 + 112) & 0xFFFFFFFF;
return;
} while (false);
do {
do {
$t16 = __loadF64((($l1 + (((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t16;
$l17 = (int)(($l12 === 0));
$l10 = ($l17) ? ($l10 - $l7) : $l10;
$l10 = (($l6 === $l12)) ? ($l10 - $l8) : $l10;
$l10 = ($l17) ? $l10 : ($l9 + $l10);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$l10 = ((($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? ($l9 + $l10) : $l10;
$t17 = (((int)(($l10 >= (0.0)))) === 0);
if ($t17) { break 1; }
$t18 = ($l10 != (0.0));
if ($t18) { break 2; }
} while (false);
$l10 = 0.0;
} while (false);
__storeI64($l15, 0);
__storeI64($l15 + 8, 0);
__storeI64($l15 + 16, 0);
__storeI32($l14, 0);
__storeI328($l14 + 4, 0);
__storeF64($l11 + 16, $l10);
__storeF64($l11 + 8, $l10);
__storeF64($l11, $l10);
__storeI328($l11 + 48, 1);
__storeI328($l11 + 56, 0);
__storeI3216($l11 + 54, 257);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
F1872::run(($l11 + 64) & 0xFFFFFFFF, $l11);
$l12 = $l12;
continue 1;
}
} while (false);
F45::run(1823055849, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1823055849, 17);
throw new \RuntimeException('wasm trap: unreachable');
}
}
