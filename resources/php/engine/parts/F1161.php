<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1161 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ($l0 + 24) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (($t0 >> 13) & 2251799813685247);
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = (($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
F78::run($l2, 0, 0, 0, 2, (($l5 === 0)) ? 256 : 8192, 0, 3564409411);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
$t5 = F74::run($l3, 24, 3564409411);
$l7 = $t5;
__storeI64($l7 + 16, $l6);
__storeI64($l7 + 8, 0);
__storeI32($l7 + 4, 0);
__storeI6432($l7, $l5);
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t6;
} while (false);
do {
do {
$t7 = !(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t8;
$l7 = ($l4 & 0xFFFFFFFF);
do {
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 !== 0);
if ($t10) { break 1; }
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, $l5);
__storeI32($l2 + 28, 0);
__storeI32($l2 + 24, $l3);
F1314::run(($l2 + 24) & 0xFFFFFFFF, $l5, $l5, 3564409411);
if (($addr = $l2 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t11;
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t12;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t13);
__storeI64($l0 + 32, $l4);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l3);
} while (false);
F1315::run(($l3 + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1);
if (($addr = $l0 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (\is_int($v64 = $t14 + 1) ? $v64 : __add64($t14, 1));
$t15 = ($l4 === 0);
if ($t15) { break 2; }
__storeI64($l0 + 224, $l4);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1782204705, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1782204705, 34);
throw new \RuntimeException('wasm trap: unreachable');
}
}
