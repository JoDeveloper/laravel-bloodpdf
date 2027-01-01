<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F782 {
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
$l3 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 232, 0);
__storeI64($l3 + 224, 0);
__storeI64($l3 + 216, 0);
do {
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$t1 = !(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l5 = __mul32((($l2 & 0xFFFFFFFF)), 104);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
$l8 = $l4;
$l9 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l4 === $l9);
if ($t4) { break 2; }
$t5 = !(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t5) { break 4; }
F632::run(($l3 + 112) & 0xFFFFFFFF, 0, 0);
do {
$t6 = ($l7 !== 0);
if ($t6) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l8);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l6);
F474::run(($l3 + 8) & 0xFFFFFFFF, $l8, $l8, 3296440923);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t7;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t8;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t9;
__storeI64($l1 + 16, $l7);
__storeI64($l1 + 8, $l8);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l6);
} while (false);
$l10 = ($l6 + $l5) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, $l10, 104);
__copy($__bloodpdfEngineM, $l10, ($l3 + 112) & 0xFFFFFFFF, 104);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
F406::run(($l3 + 216) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
continue 1;
}
} while (false);
F472::run($l1, $l2);
} while (false);
if (($addr = $l3 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t10);
if (($addr = $l3 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t11);
if (($addr = $l3 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t12);
$__bloodpdfEngineG0 = ($l3 + 240) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1648220461, 18);
throw new \RuntimeException('wasm trap: unreachable');
}
}
