<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1499 {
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
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
$l5 = ($l1 + 16) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === $l4);
if ($t0) { break 2; }
do {
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = (($t1 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
F813::run(($l3 + 8) & 0xFFFFFFFF, $l4);
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l5 = ($l5 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
$l6 = (((1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : 1;
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
$l8 = $l7;
$l4 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t5 = ($l4 === $l6);
if ($t5) { break 1; }
$t6 = __loadI64((($l7 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t6;
$t7 = !(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t7) { break 2; }
$l10 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$t8 = __loadI64((((($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$l11 = $t8;
$l5 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t9 = (((int)(($l4 === 0))) === 0);
if ($t9) { break 1; }
$l4 = 0;
break 6;
} while (false);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t10;
$t11 = !(($l12 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t11) { break 4; }
$t12 = __loadI64((((($l1 + (__mul32((($l12 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$t13 = !(($l11 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN));
if ($t13) { break 5; }
__storeI64((($l5 + 8) & 0xFFFFFFFF), $l12);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t14);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t15);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t16);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(648502060, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(648502060, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64((($l7 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l4 = $l10;
continue 1;
}
}
}
