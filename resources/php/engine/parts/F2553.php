<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2553 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t2;
$t3 = (($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t3) { break 2; }
$t4 = __ltu64(((\is_int($v64 = $l6 - $l3) ? $v64 : __sub64($l6, $l3))), $l2);
if ($t4) { break 2; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
$l6 = (\is_int($v64 = $l8 + $l3) ? $v64 : __add64($l8, $l3));
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t7;
$t8 = !(($l9 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
$l10 = $l9 << (1 & 63);
F78::run($l4, $l7, $l8, $l9, $l8, (($l9 < 1)) ? $l6 : (((($l10 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l10), 1, 540636657);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t9;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t10;
__storeI64($l0 + 16, $l9);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l7);
} while (false);
__storeI64($l0 + 8, $l6);
$t11 = __ltu64(4294967295, (((($l2 | ((\is_int($v64 = $l3 + $l2) ? $v64 : __add64($l3, $l2)))) | $l3) | $l8) | $l6));
if ($t11) { break 3; }
$t12 = (($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t12) { break 3; }
$l10 = (($l9 === 0)) ? $l6 : $l9;
$t13 = (($l10 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t13) { break 3; }
$t14 = __ltu64(((\is_int($v64 = $l10 - $l3) ? $v64 : __sub64($l10, $l3))), $l8);
if ($t14) { break 3; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t15;
do {
$t16 = ($l9 !== 0);
if ($t16) { break 1; }
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, $l6);
__storeI32($l4 + 28, 0);
__storeI32($l4 + 24, $l7);
F1955::run(($l4 + 24) & 0xFFFFFFFF, $l6, $l6, 540636657);
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t17;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t18;
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t19);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l7);
} while (false);
$l0 = ($l3 & 0xFFFFFFFF);
$t20 = ($l0 === 0);
if ($t20) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF, (((($l5 < -6917529027641081856)) ? $l1 : $l11) + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l0);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return;
} while (false);
F48::run(270318328, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(270318328, 35);
throw new \RuntimeException('wasm trap: unreachable');
}
}
