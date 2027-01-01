<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F212 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
$l6 = (\is_int($v64 = $l5 + $l2) ? $v64 : __add64($l5, $l2));
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
$t4 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$l8 = $l7 << (1 & 63);
F78::run(($l3 + 8) & 0xFFFFFFFF, $l4, $l5, $l7, $l5, ((($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l8, 1, 1657584233);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
__storeI64($l0 + 16, $l7);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l4);
} while (false);
__storeI64($l0 + 8, $l6);
$t7 = __ltu64(4294967295, ($l6 | $l5));
if ($t7) { break 2; }
$t8 = (($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
$t9 = __ltu64(((\is_int($v64 = $l7 - $l2) ? $v64 : __sub64($l7, $l2))), $l5);
if ($t9) { break 2; }
$l0 = ($l2 & 0xFFFFFFFF);
$t10 = ($l0 === 0);
if ($t10) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, $l0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(828792116, 28);
throw new \RuntimeException('wasm trap: unreachable');
}
}
