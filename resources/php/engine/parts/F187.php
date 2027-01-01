<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F187 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$t2 = ($l4 === 0);
if ($t2) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
$l7 = (\is_int($v64 = $l6 + $l4) ? $v64 : __add64($l6, $l4));
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
$t6 = !(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
$l9 = $l8 << (1 & 63);
F78::run($l2, $l5, $l6, $l8, $l6, (($l8 < 1)) ? $l7 : (((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l9), 1, 255158485);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t8;
__storeI64($l0 + 16, $l8);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l5);
} while (false);
__storeI64($l0 + 8, $l7);
$t9 = __ltu64(4294967295, (($l6 | $l4) | $l7));
if ($t9) { break 2; }
$t10 = (($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t10) { break 2; }
$l9 = (($l8 === 0)) ? $l7 : $l8;
$t11 = (($l9 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t11) { break 2; }
$t12 = __ltu64(((\is_int($v64 = $l9 - $l4) ? $v64 : __sub64($l9, $l4))), $l6);
if ($t12) { break 2; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t13;
do {
$t14 = ($l8 !== 0);
if ($t14) { break 1; }
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, $l7);
__storeI32($l2 + 28, 0);
__storeI32($l2 + 24, $l5);
F1955::run(($l2 + 24) & 0xFFFFFFFF, $l7, $l7, 255158485);
if (($addr = $l2 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t15;
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t16;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t17);
__storeI64($l0 + 8, $l7);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l5);
} while (false);
$l0 = ($l4 & 0xFFFFFFFF);
$t18 = ($l0 === 0);
if ($t18) { break 1; }
__copy($__bloodpdfEngineM, ($l5 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF, (($l3 < -6917529027641081856)) ? $l1 : $l10, $l0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
F48::run(127579242, 25);
throw new \RuntimeException('wasm trap: unreachable');
}
}
