<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2382 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F20::run(($l4 + 32) & 0xFFFFFFFF, $l3, 0, 3, 0);
do {
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = (((int)(($t0 === 0))) === 0);
if ($t1) { break 1; }
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F97::run(($l4 + 56) & 0xFFFFFFFF, $t2);
$l5 = (\is_int($v64 = $l2 - $l3) ? $v64 : __sub64($l2, $l3));
$l5 = ((($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l6 = ($l1 + (((((($l2 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) - (((((((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l3 : $l2) & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = !(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t3) { break 2; }
do {
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t4;
$t5 = ($l1 <= 127);
if ($t5) { break 1; }
do {
$t6 = ($l1 > 2047);
if ($t6) { break 1; }
F99::run(($l4 + 56) & 0xFFFFFFFF, ($l1 >> (6 & 31)) | 4294967232);
$l1 = ($l1 & 63) | 4294967168;
break 2;
} while (false);
do {
$t7 = ($l1 > 65535);
if ($t7) { break 1; }
F99::run(($l4 + 56) & 0xFFFFFFFF, ($l1 >> (12 & 31)) | 4294967264);
F99::run(($l4 + 56) & 0xFFFFFFFF, (($l1 >> (6 & 31)) & 63) | 4294967168);
$l1 = ($l1 & 63) | 4294967168;
break 2;
} while (false);
F99::run(($l4 + 56) & 0xFFFFFFFF, ($l1 >> (18 & 31)) | 4294967280);
F99::run(($l4 + 56) & 0xFFFFFFFF, (($l1 >> (12 & 31)) & 63) | 4294967168);
F99::run(($l4 + 56) & 0xFFFFFFFF, (($l1 >> (6 & 31)) & 63) | 4294967168);
$l1 = ($l1 & 63) | 4294967168;
} while (false);
F99::run(($l4 + 56) & 0xFFFFFFFF, $l1);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l6 = ($l6 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l4 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t8;
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
F639::run(($l4 + 8) & 0xFFFFFFFF, (($l5 === 0)) ? 1298688 : $l7, $l5);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t10;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t11;
if (($addr = $l4 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t12;
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t13;
do {
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 === 0);
if ($t15) { break 1; }
F85::run($l7);
} while (false);
__storeI32($l0, $l6);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l2);
__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1820125667, 14);
throw new \RuntimeException('wasm trap: unreachable');
}
}
