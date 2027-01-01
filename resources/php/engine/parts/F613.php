<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F613 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l9 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t1;
$t2 = !(($l10 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l0 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t4;
$t5 = !(($l11 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($t6 + ((($l11 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l11 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t7;
if (($addr = $l11 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t8;
$l14 = 0.0;
do {
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t9 + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t10 = __loadI328U((($l15 + 3085) & 0xFFFFFFFF));
$l10 = $t10 & 1;
$t11 = ($l10 === 0);
if ($t11) { break 1; }
if (($addr = $l11 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t12 + $t13;
} while (false);
$l12 = ($l10) ? ($l13 + $l12) : (0.0);
$l5 = ($l5 - $l4) + (($l8 & 1) ? (0.0) : $l12);
$t14 = (((int)(($l5 > (0.0)))) === 0);
if ($t14) { break 6; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $l3;
$t16 = !(($l16 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN));
if ($t16) { break 3; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($t17 + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l11 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t18;
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t19;
$l10 = ($l0 + 2144) & 0xFFFFFFFF;
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t21;
F410::run(($l9 + 320) & 0xFFFFFFFF, $l1, $l10, (($l18 === 0)) ? 1298688 : $t20, $l18);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 304, $t22);
$l2 = $l2 + $l17;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 288, $l2 + $t23);
$l4 = $l4 + $l13;
__storeF64($l9 + 296, $l4);
$l13 = $l14 + $l4;
if (($addr = $l9 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $l2 + $t24;
__storeF64($l9 + 312, $l5);
$l4 = 0.0;
do {
$l14 = ($l5 - $l14) - $l12;
$t25 = (((int)(($l14 >= (0.0)))) === 0);
if ($t25) { break 1; }
$l4 = $l14;
$t26 = ($l14 != (0.0));
if ($t26) { break 1; }
$l4 = 0.0;
} while (false);
$l19 = ($l0 + 1304) & 0xFFFFFFFF;
$l20 = ($l0 + 2616) & 0xFFFFFFFF;
__storeF64($l9 + 280, $l4);
if (($addr = $l9 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 272, $t27);
__storeF64($l9 + 264, $l13);
__storeF64($l9 + 256, $l2);
$t28 = __loadI328U((($l15 + 3038) & 0xFFFFFFFF));
$t29 = ($t28 !== 1);
if ($t29) { break 5; }
$t30 = __loadI64((($l11 + 600) & 0xFFFFFFFF));
$t31 = !(($l6 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN));
if ($t31) { break 5; }
F611::run(($l9 + 232) & 0xFFFFFFFF, $l0, $l3, $l6);
F596::run(($l9 + 128) & 0xFFFFFFFF, $l1, ($l9 + 288) & 0xFFFFFFFF, ($l9 + 256) & 0xFFFFFFFF, $l7, $l8, ($l9 + 232) & 0xFFFFFFFF, $l19, $l10, $l20);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t32;
$t33 = !(($l16 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t33) { break 4; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t34;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = ($t35 !== 0);
if ($t36) { break 1; }
__storeI64($l9 + 336, 0);
__storeI64($l9 + 328, $l6);
__storeI32($l9 + 324, 0);
__storeI32($l9 + 320, $l1);
F559::run(($l9 + 320) & 0xFFFFFFFF, $l6, $l6, 1654303175);
if (($addr = $l9 + 320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t37;
if (($addr = $l9 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t38;
if (($addr = $l9 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t39);
__storeI64($l0 + 2648, $l6);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l1);
} while (false);
F406::run(((($l1 + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l9 + 128) & 0xFFFFFFFF);
break 6;
} while (false);
F48::run(827151587, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(827151587, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(827151587, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(827151587, 163);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l9 + 120, 0);
__storeI64($l9 + 112, 0);
__storeI64($l9 + 104, 0);
F596::run($l9, $l1, ($l9 + 288) & 0xFFFFFFFF, ($l9 + 256) & 0xFFFFFFFF, $l7, $l8, ($l9 + 104) & 0xFFFFFFFF, $l19, $l10, $l20);
if (($addr = $l9 + 103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l9 + 103, $t40 & 191);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t41;
$t42 = !(($l16 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t42) { break 2; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t43;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t45 = ($t44 !== 0);
if ($t45) { break 1; }
__storeI64($l9 + 336, 0);
__storeI64($l9 + 328, $l18);
__storeI32($l9 + 324, 0);
__storeI32($l9 + 320, $l1);
F559::run(($l9 + 320) & 0xFFFFFFFF, $l18, $l18, 1654303175);
if (($addr = $l9 + 320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t46;
if (($addr = $l9 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t47;
if (($addr = $l9 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t48);
__storeI64($l0 + 2648, $l16);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l1);
} while (false);
F762::run(((($l1 + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l6, $l9);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 352) & 0xFFFFFFFF;
return;
} while (false);
F48::run(827151587, 195);
throw new \RuntimeException('wasm trap: unreachable');
}
}
