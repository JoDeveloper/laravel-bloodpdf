<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1548 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 512) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$t0 = __loadI328U((($l2 + 3027) & 0xFFFFFFFF));
$l12 = $t0;
if (($addr = $l2 + 176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t1;
if (($addr = $l2 + 600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t2;
$l15 = 0;
do {
$t3 = ($l7 === 4294967295);
if ($t3) { break 1; }
$t4 = !(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$t5 = __loadI64((((($l9 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 200) & 0xFFFFFFFF));
$l15 = (int)(($t5 !== 0));
} while (false);
do {
do {
do {
$l16 = $l14 | $l13;
$t6 = ($l12 | $l16) & 255;
if ($t6) { break 1; }
$t7 = ($l15 === 0);
if ($t7) { break 2; }
} while (false);
$l17 = ($l2 + 184) & 0xFFFFFFFF;
$l18 = ($l2 + 608) & 0xFFFFFFFF;
$l19 = ($l9 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l20 = ((($l11 + 160) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l21 = ($l11 + 64) & 0xFFFFFFFF;
$l22 = ((($l11 + 224) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t8;
$l24 = 0;
$l25 = (int)(($l6 === 4294967295));
$l26 = $l12 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l23 === 0);
if ($t9) { break 2; }
do {
do {
do {
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t10 + $l24) & 0xFFFFFFFF;
$t11 = __loadI328U((($l12 + 102) & 0xFFFFFFFF));
$t12 = ($t11 + 4294967286) & 0xFFFFFFFF;
if ($t12 === 0) { break 1; } elseif ($t12 === 1) { break 2; } else { break 3; }
} while (false);
F1548::run($l0, $l12, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10);
break 2;
} while (false);
$t13 = __loadI328U((($l12 + 103) & 0xFFFFFFFF));
$t14 = $t13 & 4;
if ($t14) { break 1; }
if (($addr = $l8 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = __loadI32((($l12 + 84) & 0xFFFFFFFF));
$l27 = $t16;
$t17 = !(($l27 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN));
if ($t17) { break 4; }
if (($addr = $l8 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = ($t18 + ((($l27 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l27 + 3041) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$t20 = $t19;
if ($t20) { break 1; }
do {
$t21 = $l25;
if ($t21) { break 1; }
$t22 = __loadI32((($l12 + 92) & 0xFFFFFFFF));
$l28 = $t22;
$t23 = ($l28 === 4294967295);
if ($t23) { break 2; }
$t24 = !(($l28 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t24) { break 2; }
$l28 = ($l9 + ((($l28 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l28 + 672) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t26 = ($t25 <= $l5);
if ($t26) { break 2; }
if (($addr = $l28 + 668) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t28 = ($t27 >= $l6);
if ($t28) { break 2; }
} while (false);
F1549::run(($l11 + 480) & 0xFFFFFFFF, $l12);
if (($addr = $l11 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t29;
$t30 = ($l29 <= (0.0));
if ($t30) { break 1; }
if (($addr = $l11 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t31;
$t32 = ($l30 <= (0.0));
if ($t32) { break 1; }
if (($addr = $l27 + 3079) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t33;
F1550::run(($l11 + 416) & 0xFFFFFFFF, ($l27 + 760) & 0xFFFFFFFF, $l29, $l30);
if (($addr = $l11 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 408, $t34);
if (($addr = $l11 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 400, $t35);
if (($addr = $l11 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 392, $t36);
if (($addr = $l11 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 384, $t37);
__copy($__bloodpdfEngineM, ($l11 + 320) & 0xFFFFFFFF, ($l11 + 416) & 0xFFFFFFFF, 64);
$t38 = F1419::run(($l11 + 416) & 0xFFFFFFFF);
$l28 = $t38;
do {
$t39 = $l12;
if ($t39) { break 1; }
$t40 = $l28 & 1;
if ($t40) { break 1; }
$t41 = F1551::run(($l27 + 2696) & 0xFFFFFFFF);
$l29 = $t41;
$t42 = F1551::run(($l27 + 2728) & 0xFFFFFFFF);
$l30 = $t42;
$t43 = F1551::run(($l27 + 2744) & 0xFFFFFFFF);
$l31 = $t43;
$t44 = F1551::run(($l27 + 2712) & 0xFFFFFFFF);
$l32 = $t44;
__storeF64($l11 + 312, $l31);
__storeF64($l11 + 304, $l30);
__storeF64($l11 + 296, $l32);
__storeF64($l11 + 288, $l29);
F1552::run(($l11 + 384) & 0xFFFFFFFF, ($l11 + 480) & 0xFFFFFFFF, ($l11 + 288) & 0xFFFFFFFF);
F1402::run(($l11 + 320) & 0xFFFFFFFF, ($l11 + 416) & 0xFFFFFFFF, ($l11 + 288) & 0xFFFFFFFF);
} while (false);
do {
$t45 = ($l26 === 0);
if ($t45) { break 1; }
if (($addr = $l2 + 3024) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1553::run($l0, ($l11 + 384) & 0xFFFFFFFF, ($l11 + 320) & 0xFFFFFFFF, $t46);
} while (false);
do {
$t47 = (($l16 & 255) === 0);
if ($t47) { break 1; }
F974::run($l0, ($l11 + 384) & 0xFFFFFFFF, ($l11 + 320) & 0xFFFFFFFF);
do {
$t48 = (($l14 & 255) === 0);
if ($t48) { break 1; }
__storeI64($l22, 0);
__storeI64($l22 + 8, 0);
__storeI64($l11 + 248, 0);
__storeI64($l11 + 240, 0);
__storeI64($l11 + 232, 0);
__storeI64($l11 + 224, 0);
__copy($__bloodpdfEngineM, ($l11 + 8) & 0xFFFFFFFF, $l18, 72);
F1554::run(($l11 + 8) & 0xFFFFFFFF);
__storeI64($l11 + 264, -4647714812233515008);
__storeI64($l11 + 256, -4647714812233515008);
F1555::run($l0, $l3, ($l11 + 224) & 0xFFFFFFFF, ($l11 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t49 = (($l13 & 255) === 0);
if ($t49) { break 1; }
__storeI64($l20, 0);
__storeI64($l20 + 8, 0);
__storeI64($l11 + 184, 0);
__storeI64($l11 + 176, 0);
__storeI64($l11 + 168, 0);
__storeI64($l11 + 160, 0);
__copy($__bloodpdfEngineM, ($l11 + 8) & 0xFFFFFFFF, $l17, 152);
F1554::run($l21);
__storeI64($l11 + 200, -4647714812233515008);
__storeI64($l11 + 192, -4647714812233515008);
F1556::run($l0, $l3, ($l11 + 160) & 0xFFFFFFFF, ($l11 + 8) & 0xFFFFFFFF);
} while (false);
F1409::run($l0);
} while (false);
$t50 = ($l15 === 0);
if ($t50) { break 1; }
F1543::run($l0, $l19, $l4, ($l11 + 384) & 0xFFFFFFFF, ($l11 + 320) & 0xFFFFFFFF, $l2);
} while (false);
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : __add64($l23, -1));
$l24 = ($l24 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l11 + 512) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1918862942, 98);
throw new \RuntimeException('wasm trap: unreachable');
}
}
