<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2456 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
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
$l29 = 0;
$l9 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
$l10 = ($l0 + (((($l6 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t0 = __loadI3216U((($l10 + 752) & 0xFFFFFFFF));
$l11 = $t0;
$t1 = __loadI3216U((($l10 + 754) & 0xFFFFFFFF));
$l10 = $t1;
$t2 = ($l11 >= $l10);
if ($t2) { break 1; }
if (($addr = $l0 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t3;
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t4;
$l14 = $l10;
$l15 = $l11;
$t5 = F2347::run($l13, (\is_int($v64 = $l14 - $l15) ? $v64 : __sub64($l14, $l15)));
$l16 = $t5;
__storeI32($l9 + 28, $l16);
$l6 = (((($l13 ^ \PHP_INT_MIN) < (512 ^ \PHP_INT_MIN))) ? $l13 : 512) << (3 & 63);
$l17 = (((64 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : 64;
$l10 = (int)(($l12 !== 0));
$l18 = (int)(($l12 === 0));
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t6;
$l20 = $l7 & 255;
$l21 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = ($l19 + 27) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l23 = $l15;
$t7 = ($l23 === $l14);
if ($t7) { break 4; }
$t8 = ($l16 === 0);
if ($t8) { break 4; }
$l15 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
$l24 = 1 << ($l23 & 63);
do {
$t9 = $l18;
if ($t9) { break 1; }
do {
$t10 = (($l10 & 1) === 0);
if ($t10) { break 1; }
$l6 = 0;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = ($l6 & 0xFFFFFFFF);
$l10 = ($l22 + ((($l11 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = $l11;
$l26 = $l6;
$t11 = ($l13 === $l26);
if ($t11) { break 2; }
do {
$t12 = ($l20 === 0);
if ($t12) { break 1; }
$l6 = (\is_int($v64 = $l26 + 1) ? $v64 : __add64($l26, 1));
$l11 = ($l25 + 1) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t13;
$l10 = ($l10 + 28) & 0xFFFFFFFF;
$t14 = ($l27 !== $l20);
if ($t14) { continue 2; }
} while (false);
break;
}
$l6 = (\is_int($v64 = $l26 + 1) ? $v64 : __add64($l26, 1));
do {
$t15 = __loadI3216U((((($l19 + ((($l25 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
$l10 = $t15;
$t16 = (($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
$l21 = -1;
break 4;
} while (false);
if (($addr = $l0 + 616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t18 = __loadI64((($t17 + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l21 = $t18 | $l21;
continue 2;
} while (false);
break;
}
$t19 = ($l21 === 0);
if ($t19) { break 6; }
} while (false);
$l10 = 0;
$t20 = (($l21 & $l24) === 0);
if ($t20) { continue 2; }
} while (false);
if (($addr = $l0 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = !(($l23 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN));
if ($t22) { break 3; }
if (($addr = $l0 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t25 = __loadI3216U((($t24 + (((($l23 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t25;
$t26 = !(($l11 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN));
if ($t26) { continue 1; }
if (($addr = $l0 + 568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t28 = __loadI32((($t27 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = $t28;
$l27 = $l25 >> (16 & 31);
$l25 = $l25 & 65535;
$t29 = ($l27 >= $l25);
if ($t29) { continue 1; }
break;
}
do {
$l6 = $l27;
$l26 = (\is_int($v64 = $l6 * 5) ? $v64 : __mul64($l6, 5));
if (($addr = $l0 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t31 = !(($l26 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN));
if ($t31) { break 1; }
if (($addr = $l0 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t33 = __loadI32((($t32 + (((($l26 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l28 = ($l18 | ((int)(($t33 > 83886079)))) | ((int)(__ltu64(1, ((\is_int($v64 = $l25 - $l6) ? $v64 : __sub64($l25, $l6))))));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t34;
do {
$t35 = $l16;
if ($t35) { break 1; }
$l16 = 0;
continue 4;
} while (false);
$l26 = ((($l13 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l13;
$l27 = ((__mul32((($l6 & 0xFFFFFFFF)), 28)) + 20) & 0xFFFFFFFF;
$l25 = ($l27 + $l19) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = ($l26 === $l6);
if ($t36) { continue 4; }
do {
do {
$t37 = ($l20 === 0);
if ($t37) { break 1; }
$t38 = __loadI328U((($l25 + 7) & 0xFFFFFFFF));
$t39 = ($t38 !== $l20);
if ($t39) { break 2; }
} while (false);
do {
$t40 = $l18;
if ($t40) { break 1; }
if (($addr = $l25) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l22 = $t41;
$t42 = !(($l22 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t42) { break 1; }
if (($addr = $l0 + 616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t44 = __loadI64((($t43 + (($l22 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t45 = (($t44 & $l24) === 0);
if ($t45) { break 2; }
} while (false);
F1906::run(($l9 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l11, $l6, $l7, 0, $l17, ($l9 + 28) & 0xFFFFFFFF, $l8);
do {
do {
do {
do {
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t47 = ($t46 !== 1);
if ($t47) { break 1; }
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t48;
$t49 = ($l28 === 0);
if ($t49) { break 2; }
$l10 = ((int)(($l12 !== 0))) | $l10;
break 3;
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
break 3;
} while (false);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t50;
$l23 = ((($l29 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN))) ? $l29 : $l26;
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = ($t51 + $l27) & 0xFFFFFFFF;
$l26 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t52 = !(($l26 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t52) { break 2; }
$l13 = -1;
do {
if (($addr = $l25) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l27 = $t53;
$t54 = !(($l27 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t54) { break 1; }
if (($addr = $l0 + 616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t56 = __loadI64((($t55 + (($l27 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t56 | $l21;
} while (false);
$l26 = (\is_int($v64 = $l26 + 1) ? $v64 : __add64($l26, 1));
$l25 = ($l25 + 28) & 0xFFFFFFFF;
$l21 = $l13;
continue 1;
}
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l6 = ((($l6 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l29 : $l6;
} while (false);
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t57;
if (($addr = $l9 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t58;
continue 3;
} while (false);
$l27 = ($l27 + 28) & 0xFFFFFFFF;
$l25 = ($l25 + 28) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
break;
}
} while (false);
break;
}
F48::run(1526019093, 178);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1526019093, 133);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l9 + 32) & 0xFFFFFFFF;
}
}
