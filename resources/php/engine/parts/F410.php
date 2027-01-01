<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F410 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0.0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
do {
if (($addr = $l1 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
$t1 = (((int)(($l5 >= (0.0)))) === 0);
if ($t1) { break 1; }
__storeF64($l0 + 16, $l5);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 24, $t2);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 8, $t3);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0, $t4 + $t5);
return;
} while (false);
do {
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t6;
$t7 = ($l6 === 4294967295);
if ($t7) { break 1; }
$t8 = !(($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
$l3 = ($l3 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t9 = __loadI328U((($l3 + 112) & 0xFFFFFFFF));
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadI64((($l3 + 144) & 0xFFFFFFFF));
__storeI64($l0 + 24, $t11);
$t12 = __loadI64((($l3 + 136) & 0xFFFFFFFF));
__storeI64($l0 + 16, $t12);
$t13 = __loadI64((($l3 + 128) & 0xFFFFFFFF));
__storeI64($l0 + 8, $t13);
$t14 = __loadI64((($l3 + 120) & 0xFFFFFFFF));
__storeI64($l0, $t14);
return;
} while (false);
do {
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t16;
$t17 = !(($l3 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
if (($addr = $l2 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t18 + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t19;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $l7 + $t20;
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t21;
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t22;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $l9 + $t23;
$l11 = 0.0;
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t24;
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t25;
$l14 = 0.0;
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t26 - $l9) - $t27;
$l9 = $t28;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t29 - $l9) - $t30;
$t31 = (((int)(($l15 >= (0.0)))) === 0);
if ($t31) { break 1; }
$l14 = $l15;
$t32 = ($l15 != (0.0));
if ($t32) { break 1; }
$l14 = 0.0;
} while (false);
$l8 = $l5 + $l8;
$l9 = $l9 + $l10;
do {
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = ((($t33 - $l7) - $l12) - $l5) - $l13;
$t34 = (((int)(($l5 >= (0.0)))) === 0);
if ($t34) { break 1; }
$l11 = $l5;
$t35 = ($l5 != (0.0));
if ($t35) { break 1; }
$l11 = 0.0;
} while (false);
__storeF64($l0 + 24, $l11);
__storeF64($l0 + 16, $l14);
__storeF64($l0 + 8, $l8);
__storeF64($l0, $l9);
return;
} while (false);
F48::run(1834655755, 49);
throw new \RuntimeException('wasm trap: unreachable');
}
}
