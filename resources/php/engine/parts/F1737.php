<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1737 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = (($l4 & 1) === 0);
if ($t0) { break 1; }
F880::run(($l5 + 48) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
break 2;
} while (false);
F881::run(($l5 + 64) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
} while (false);
$l4 = 0;
do {
$t3 = (($l6 & 255) !== 1);
if ($t3) { break 1; }
do {
$l6 = (($l6 >> 32) & 4294967295);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = (($l6 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
F48::run(1871516466, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t6 + (__mul32((($l6 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
if (($addr = $l7 + 3086) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
if (($addr = $l7 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = ($t9 === 20);
if ($t10) { break 1; }
if (($addr = $l7 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = (($t11 & 6) === 2);
if ($t12) { break 1; }
$l4 = ($l0 + 8) & 0xFFFFFFFF;
if (($addr = $l7 + 2144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 2152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t14;
F879::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l7, (($l6 === 0)) ? 1298688 : $t13, $l6, $l3);
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t15;
__storeI64($l5 + 120, $l6);
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 112, $t16);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 104, $t17);
if (($addr = $l7 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
F1488::run($l5, ($l5 + 104) & 0xFFFFFFFF, $t18);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t19;
__storeI64($l5 + 96, $l8);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 88, $t20);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 80, $t21);
do {
$t22 = ($l6 < 1);
if ($t22) { break 1; }
F64::run(($l5 + 104) & 0xFFFFFFFF);
} while (false);
F1618::run($l4, $l2, $l7, ($l5 + 80) & 0xFFFFFFFF);
$l4 = 1;
$t23 = ($l8 < 1);
if ($t23) { break 1; }
F64::run(($l5 + 80) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l5 + 128) & 0xFFFFFFFF;
}
}
