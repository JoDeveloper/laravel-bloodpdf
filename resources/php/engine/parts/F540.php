<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F540 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = F74::run(($l0 + 48) & 0xFFFFFFFF, 4, 2689783887);
__storeI32($t0, $l2);
do {
do {
do {
if (($addr = $l0 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
$l4 = $l4 | ((int)((($l7 & 9223372036854775807) === 0)));
$t2 = $l4 & 1;
if ($t2) { break 1; }
__storeI64($l0 + 72, (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1)));
$l7 = $l1;
$l8 = (($l7 >> 3) & 2305843009213693951);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
$t4 = !(($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
$l10 = $l7 << (3 & 63);
$l3 = ((($l2 >> (25 & 31))) << ($l10 & 63)) | ($l3 & ((255 << ($l10 & 63)) ^ -1));
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t5;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 !== 0);
if ($t7) { break 1; }
__storeI64($l6 + 24, 0);
__storeI64($l6 + 16, $l9);
__storeI32($l6 + 12, 0);
__storeI32($l6 + 8, $l2);
F534::run(($l6 + 8) & 0xFFFFFFFF, $l9, $l9, 2689783887);
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t8;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t9;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t10);
__storeI64($l0 + 8, $l10);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
__storeI64((($l2 + (((($l8 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t11;
$t12 = !(($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t12) { break 3; }
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t13;
$l11 = ($l5 & 0xFFFFFFFF);
do {
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 !== 0);
if ($t15) { break 1; }
__storeI64($l6 + 24, 0);
__storeI64($l6 + 16, $l3);
__storeI32($l6 + 12, 0);
__storeI32($l6 + 8, $l2);
F527::run(($l6 + 8) & 0xFFFFFFFF, $l3, $l3, 2689783887);
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t16;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t17;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t18);
__storeI64($l0 + 32, $l7);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l2);
} while (false);
__storeI32((($l2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l11);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
F48::run(1344891943, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1344891943, 56);
throw new \RuntimeException('wasm trap: unreachable');
}
}
