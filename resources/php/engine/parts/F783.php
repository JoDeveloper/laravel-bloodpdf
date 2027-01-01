<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F783 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = (($l2 & 1) === 0);
if ($t0) { break 1; }
$t1 = $l3 & 1;
if ($t1) { break 2; }
} while (false);
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = F772::run($t2, $t3, $l2, $l3, ($l0 + 1304) & 0xFFFFFFFF, ($l0 + 2144) & 0xFFFFFFFF);
__storeI64($l1 + 84, $t4);
} while (false);
__storeF64($l1 + 24, $l4);
do {
do {
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t5;
$t6 = ($l2 === 4294967295);
if ($t6) { break 1; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t7;
$t8 = !(($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t9;
$t10 = __loadI328U((((($l7 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF));
$t11 = ($t10 === 0);
if ($t11) { break 1; }
if (($addr = $l0 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t13;
$t14 = !(($l3 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN));
if ($t14) { break 2; }
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t15 + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t16;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t17;
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t18;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t19;
$l12 = 0.0;
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t20;
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t21;
$l15 = 0.0;
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t23;
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t25;
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = ((($t22 - $l16) - $t24) - $l17) - $t26;
$t27 = (((int)(($l18 >= (0.0)))) === 0);
if ($t27) { break 1; }
$l15 = $l18;
$t28 = ($l18 != (0.0));
if ($t28) { break 1; }
$l15 = 0.0;
} while (false);
$l9 = $l8 + $l9;
$l11 = $l16 + $l11;
do {
$l4 = ((($l4 - $l8) - $l13) - $l10) - $l14;
$t29 = (((int)(($l4 >= (0.0)))) === 0);
if ($t29) { break 1; }
$l12 = $l4;
$t30 = ($l4 != (0.0));
if ($t30) { break 1; }
$l12 = 0.0;
} while (false);
$l4 = $l10 + $l9;
$l8 = $l17 + $l11;
do {
if (($addr = $l0 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = ($t31 !== 0);
if ($t32) { break 1; }
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, $l6);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, $l7);
F148::run(($l5 + 8) & 0xFFFFFFFF, $l6, $l6, 2085421369);
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t33;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t34;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2632, $t35);
__storeI64($l0 + 2624, $l6);
__storeI32($l0 + 2620, 0);
__storeI32($l0 + 2616, $l7);
} while (false);
$l1 = ($l7 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeF64((($l1 + 144) & 0xFFFFFFFF), $l12);
__storeF64((($l1 + 136) & 0xFFFFFFFF), $l15);
__storeF64((($l1 + 128) & 0xFFFFFFFF), $l4);
__storeF64((($l1 + 120) & 0xFFFFFFFF), $l8);
__storeI328((($l1 + 112) & 0xFFFFFFFF), 1);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1042710684, 57);
throw new \RuntimeException('wasm trap: unreachable');
}
}
