<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1738 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 3248) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l1 + 1472) & 0xFFFFFFFF;
F482::run(($l4 + 56) & 0xFFFFFFFF, $l5, $l3);
do {
do {
do {
do {
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
$t1 = (($l6 & 255) !== 1);
if ($t1) { break 1; }
$l7 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (($l6 >> 32) & 4294967295);
$t3 = !(($l6 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = __loadI32((($t4 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t5;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = (($l7 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN));
if ($t7) { break 2; }
F48::run(1931978698, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 === 0);
if ($t9) { break 2; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t10;
break 3;
} while (false);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t11 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
break 2;
} while (false);
F48::run(1931978698, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 120) & 0xFFFFFFFF, $l1, 3128);
F135::run(($l4 + 120) & 0xFFFFFFFF);
F471::run(($l4 + 32) & 0xFFFFFFFF, $l5, $l3);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t12;
__storeI64($l4 + 112, $l6);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 104, $t13);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 96, $t14);
if (($addr = $l4 + 3175) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
F1488::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF, $t15);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t16;
__storeI64($l4 + 88, $l8);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 80, $t17);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 72, $t18);
do {
$t19 = ($l6 < 1);
if ($t19) { break 1; }
F64::run(($l4 + 96) & 0xFFFFFFFF);
} while (false);
F1541::run($l0, $l2, ($l4 + 72) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF);
do {
$t20 = ($l8 < 1);
if ($t20) { break 1; }
F64::run(($l4 + 72) & 0xFFFFFFFF);
} while (false);
F865::run(($l4 + 120) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l4 + 3248) & 0xFFFFFFFF;
}
}
