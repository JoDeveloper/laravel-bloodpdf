<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2296 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l11 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
__storeI64($l11 + 56, $l4);
__storeI64($l11 + 48, $l3);
__storeI32($l11 + 44, $l2);
__storeI32($l11 + 40, $l1);
do {
do {
do {
do {
do {
if (($addr = $l0 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t0;
$t1 = !(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l0 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = F835::run(($t2 + (__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, ($l11 + 40) & 0xFFFFFFFF);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 1; }
$t5 = ($l4 < 1);
if ($t5) { break 2; }
F64::run(($l11 + 40) & 0xFFFFFFFF);
break 2;
} while (false);
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = !(($t6 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
F1694::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9);
$l10 = 0;
break 4;
} while (false);
if (($addr = $l0 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F837::run(($l11 + 8) & 0xFFFFFFFF, $l0, $t8, $l12, ($l11 + 40) & 0xFFFFFFFF, $l9);
if (($addr = $l11 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t9;
if (($addr = $l11 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = $t10;
if ($t11) { break 2; }
do {
$t12 = ($l4 < 1);
if ($t12) { break 1; }
F64::run(($l11 + 40) & 0xFFFFFFFF);
} while (false);
$l10 = $l13;
} while (false);
if (($addr = $l0 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t13;
$t14 = !(($l10 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t14) { break 3; }
if (($addr = $l0 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t15;
do {
if (($addr = $l0 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 !== 0);
if ($t17) { break 1; }
__storeI64($l11 + 24, 0);
__storeI64($l11 + 16, $l4);
__storeI32($l11 + 12, 0);
__storeI32($l11 + 8, $l2);
F1304::run(($l11 + 8) & 0xFFFFFFFF, $l4, $l4, 1816380519);
if (($addr = $l11 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t18;
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t19;
if (($addr = $l11 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 120, $t20);
__storeI64($l0 + 112, $l4);
__storeI32($l0 + 108, 0);
__storeI32($l0 + 104, $l2);
} while (false);
do {
$l0 = ($l2 + (__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = ($t21 < 1);
if ($t22) { break 1; }
F64::run($l0);
} while (false);
__storeI64($l0 + 16, $l8);
__storeI64($l0 + 8, $l7);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l5);
break 2;
} while (false);
if (($addr = $l11 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$t26 = F1695::run($l0, $t23, $l13, $t24, $t25, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8);
$l10 = $t26;
} while (false);
$__bloodpdfEngineG0 = ($l11 + 64) & 0xFFFFFFFF;
$s0 = $l10;
return $s0;
} while (false);
F48::run(908190259, 53);
throw new \RuntimeException('wasm trap: unreachable');
}
}
