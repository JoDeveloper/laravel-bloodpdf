<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F623 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
$t0 = ((\abs($l1)) <= (0.5));
if ($t0) { break 1; }
$t1 = ($l4 > 31);
if ($t1) { break 1; }
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
$t4 = !(($l6 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
if (($addr = $l2 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t5 + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = __loadI328U((($l6 + 1464) & 0xFFFFFFFF));
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = $t6 | $t7;
if ($t8) { break 1; }
if (($addr = $l6 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = (($t9 & 6) === 2);
if ($t10) { break 1; }
if (($addr = $l6 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = $t11;
if ($t12) { break 1; }
$l7 = 0.0;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t13;
$l1 = $l1 + $l8;
$t14 = (((int)(($l1 >= (0.0)))) === 0);
if ($t14) { break 1; }
$l7 = $l1;
$t15 = ($l1 != (0.0));
if ($t15) { break 1; }
$l7 = 0.0;
} while (false);
__storeF64($l0 + 16, $l7);
$l1 = $l7 - $l8;
do {
if (($addr = $l0 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t16;
$t17 = ($l6 === 4294967295);
if ($t17) { break 1; }
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t18;
$t19 = !(($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t19) { break 1; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t20;
$l11 = ($l10 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t21 = __loadI328U((($l11 + 112) & 0xFFFFFFFF));
$t22 = ($t21 !== 1);
if ($t22) { break 1; }
$l12 = ($l11 + 144) & 0xFFFFFFFF;
$l13 = ($l11 + 128) & 0xFFFFFFFF;
$l14 = ($l11 + 120) & 0xFFFFFFFF;
$l7 = 0.0;
do {
$t23 = __loadF64((($l11 + 136) & 0xFFFFFFFF));
$l8 = $l1 + $t23;
$t24 = (((int)(($l8 >= (0.0)))) === 0);
if ($t24) { break 1; }
$l7 = $l8;
$t25 = ($l8 != (0.0));
if ($t25) { break 1; }
$l7 = 0.0;
} while (false);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t26;
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t27;
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t28;
do {
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t30 = ($t29 !== 0);
if ($t30) { break 1; }
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, $l9);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, $l10);
F148::run(($l5 + 8) & 0xFFFFFFFF, $l9, $l9, 2492784401);
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t31;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t32;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t33);
__storeI64($l3 + 8, $l9);
__storeI32($l3 + 4, 0);
__storeI32($l3, $l10);
} while (false);
$l6 = ($l10 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeF64((($l6 + 144) & 0xFFFFFFFF), $l8);
__storeF64((($l6 + 136) & 0xFFFFFFFF), $l7);
__storeF64((($l6 + 128) & 0xFFFFFFFF), $l15);
__storeF64((($l6 + 120) & 0xFFFFFFFF), $l16);
__storeI328((($l6 + 112) & 0xFFFFFFFF), 1);
} while (false);
$l11 = ($l4 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t34;
$l4 = 0;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t35;
$l18 = $l17;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = ($l17 === $l9);
if ($t36) { break 2; }
$t37 = !(($l9 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t37) { break 4; }
do {
if (($addr = $l0 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t39 = ($t38 !== 0);
if ($t39) { break 1; }
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, $l18);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, $l6);
F474::run(($l5 + 8) & 0xFFFFFFFF, $l18, $l18, 2492784401);
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t40;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t41;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 48, $t42);
__storeI64($l0 + 40, $l18);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l6);
} while (false);
F623::run(($l6 + $l4) & 0xFFFFFFFF, $l1, $l2, $l3, $l11);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1246392200, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1246392200, 125);
throw new \RuntimeException('wasm trap: unreachable');
}
}
