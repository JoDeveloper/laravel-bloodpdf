<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F832 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l14 = 0.0;
__storeI328($l12, 0);
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t0;
__storeI32($l9, $l12);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1;
__storeF64($l10, $l14);
do {
do {
do {
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = !(($l12 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
__storeI64($l13, 0);
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = __loadI64((((($t4 + ((($l12 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
__storeI64($l11, $t5);
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t7;
$t8 = !(($l12 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
do {
do {
do {
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t10 = __loadI328U((((($t9 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF));
$t11 = ($t10 !== 1);
if ($t11) { break 1; }
if (($addr = $l0 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t13;
$t14 = !(($l12 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN));
if ($t14) { break 6; }
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t15 + ((($l12 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l12 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $l5 + ($t16 + ($l14 + $t17));
break 2;
} while (false);
$t18 = (((int)(($l8 > (0.0)))) === 0);
if ($t18) { break 2; }
$t19 = (((int)(($l6 > (0.0)))) === 0);
if ($t19) { break 2; }
$t20 = (($l7 & 255) === 0);
if ($t20) { break 2; }
$l8 = $l8 + $l14;
} while (false);
__storeF64($l0 + 3144, $l8);
} while (false);
do {
$t21 = (((int)(($l6 > (0.0)))) === 0);
if ($t21) { break 1; }
F820::run($l0, $l2, $l3, $l4, $l5, 0, 0);
} while (false);
return;
} while (false);
F48::run(1552042955, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1552042955, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1552042955, 34);
throw new \RuntimeException('wasm trap: unreachable');
}
}
