<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1246 {
public static function run($l0, $l1, $l2) {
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
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
$t0 = !(($l2 ^ \PHP_INT_MIN) < (17 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = ($l2 === 0);
if ($t1) { break 3; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
$l6 = (\is_int($v64 = $l5 + $l2) ? $v64 : __add64($l5, $l2));
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
$t5 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$l8 = $l7 << (1 & 63);
F78::run($l3, $l4, $l5, $l7, $l5, ((($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l8, 1, 1947486837);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t6;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t7);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l4);
} while (false);
__storeI64($l0 + 8, $l6);
$l0 = ($l4 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = ($l2 & 0xFFFFFFFF);
$t8 = (($l2 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t9);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$t10 = __loadI64((($l1 + $l4) & 0xFFFFFFFF));
__storeI64((($l0 + $l4) & 0xFFFFFFFF), $t10);
break 3;
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t11;
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t12;
$l6 = (\is_int($v64 = $l5 + $l2) ? $v64 : __add64($l5, $l2));
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t13;
$t14 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
$l8 = $l7 << (1 & 63);
F78::run(($l3 + 24) & 0xFFFFFFFF, $l4, $l5, $l7, $l5, ((($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l8, 1, 1947486837);
if (($addr = $l3 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t15;
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t16;
__storeI64($l0 + 16, $l7);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l4);
} while (false);
__storeI64($l0 + 8, $l6);
$t17 = __ltu64(4294967295, ($l6 | $l5));
if ($t17) { break 3; }
$t18 = (($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t18) { break 3; }
$t19 = __ltu64(((\is_int($v64 = $l7 - $l2) ? $v64 : __sub64($l7, $l2))), $l5);
if ($t19) { break 3; }
$l0 = ($l2 & 0xFFFFFFFF);
$t20 = ($l0 === 0);
if ($t20) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, $l0);
break 2;
} while (false);
do {
$t21 = (($l2 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t21) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0, $t22);
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$t23 = __loadI32((($l1 + $l4) & 0xFFFFFFFF));
__storeI32((($l0 + $l4) & 0xFFFFFFFF), $t23);
break 2;
} while (false);
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t24 = __loadI328U((($l1 + $l4) & 0xFFFFFFFF));
$l9 = $t24;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t25;
do {
$t26 = ($l2 !== 3);
if ($t26) { break 1; }
__storeI328($l0, $l10);
$t27 = __loadI328U((($l1 + 1) & 0xFFFFFFFF));
__storeI328((($l0 + 1) & 0xFFFFFFFF), $t27);
__storeI328((($l0 + $l4) & 0xFFFFFFFF), $l9);
break 2;
} while (false);
__storeI328($l0, $l10);
__storeI328((($l0 + $l4) & 0xFFFFFFFF), $l9);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return;
} while (false);
F48::run(973743418, 55);
throw new \RuntimeException('wasm trap: unreachable');
}
}
