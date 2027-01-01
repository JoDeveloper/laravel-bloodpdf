<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2339 {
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
$l10 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
do {
do {
$l11 = (\is_int($v64 = $l3 - $l2) ? $v64 : __sub64($l3, $l2));
$t0 = (($l3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l12 = 0;
$l13 = 0;
do {
$t1 = ($l11 === 0);
if ($t1) { break 1; }
F78::run($l10, 0, 0, 0, 104, $l11, 0, 1065221737);
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t2;
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t3;
} while (false);
__storeI64($l10 + 248, $l13);
__storeI64($l10 + 240, 0);
__storeI32($l10 + 236, 0);
__storeI32($l10 + 232, $l12);
$l3 = ((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : $l2;
$l12 = __mul32((($l2 & 0xFFFFFFFF)), 104);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t4;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t5;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l3 === $l2);
if ($t7) { break 2; }
$t8 = !(($l2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t8) { break 4; }
F632::run(($l10 + 128) & 0xFFFFFFFF, 0, 0);
do {
$t9 = ($l13 !== 0);
if ($t9) { break 1; }
__storeI64($l10 + 40, 0);
__storeI64($l10 + 32, $l11);
__storeI32($l10 + 28, 0);
__storeI32($l10 + 24, $l14);
F474::run(($l10 + 24) & 0xFFFFFFFF, $l11, $l11, 1065221737);
if (($addr = $l10 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t10;
if (($addr = $l10 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t11;
if (($addr = $l10 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t12;
__storeI64($l1 + 16, $l13);
__storeI64($l1 + 8, $l11);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l14);
} while (false);
$l15 = ($l14 + $l12) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l10 + 24) & 0xFFFFFFFF, $l15, 104);
__copy($__bloodpdfEngineM, $l15, ($l10 + 128) & 0xFFFFFFFF, 104);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l12 = ($l12 + 104) & 0xFFFFFFFF;
F406::run(($l10 + 232) & 0xFFFFFFFF, ($l10 + 24) & 0xFFFFFFFF);
continue 1;
}
} while (false);
F330::run(($l0 + 2808) & 0xFFFFFFFF, ($l10 + 232) & 0xFFFFFFFF, ($l0 + 1304) & 0xFFFFFFFF, ($l0 + 2144) & 0xFFFFFFFF, ($l0 + 1896) & 0xFFFFFFFF, ($l0 + 2616) & 0xFFFFFFFF, $l6, $l7, $l8, $l9);
do {
if (($addr = $l0 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = (($t13 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
F2328::run($l0, $l4, $l5);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 256) & 0xFFFFFFFF;
return;
} while (false);
F45::run(532610868, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(532610868, 14);
throw new \RuntimeException('wasm trap: unreachable');
}
}
