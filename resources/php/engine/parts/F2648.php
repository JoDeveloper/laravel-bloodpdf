<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2648 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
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
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = (($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
F2652::run(($l4 + 32) & 0xFFFFFFFF, $l2, $l3);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = !(($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
$t4 = !(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$l7 = (\is_int($v64 = $l1 - $l3) ? $v64 : __sub64($l1, $l3));
$l8 = (\is_int($v64 = $l7 + -127) ? $v64 : __add64($l7, -127));
$l9 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l10 = (\is_int($v64 = $l1 - $l9) ? $v64 : __sub64($l1, $l9));
$l11 = (\is_int($v64 = $l3 + -4) ? $v64 : __add64($l3, -4));
$t5 = __loadI32((($l2 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l12 = $t5;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t6;
$l14 = 0;
$l15 = 0;
$t7 = __loadI328U((($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l16 = $t7;
$l17 = $l16;
$t8 = __loadI328U((($l2 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l18 = $t8;
$l19 = $l18;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = __ltu64($l1, ((\is_int($v64 = $l5 + $l9) ? $v64 : __add64($l5, $l9))));
if ($t9) { break 2; }
do {
$t10 = (($l10 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
$l20 = ($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l21 = ($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
$t11 = !(($l7 ^ \PHP_INT_MIN) < (127 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
$l22 = 0;
break 6;
} while (false);
$l22 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = (($l8 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t12) { break 5; }
F2653::run(($l4 + 8) & 0xFFFFFFFF, $l20, $l9, $l21, $l9, $l22, $l9, $l19, $l17);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t13;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t14;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t15;
$t16 = (($l23 | $l24) === 0);
if ($t16) { break 5; }
$l2 = (int)(($l23 === 0));
$l25 = ($l2) ? 0 : $l24;
$l23 = ($l2) ? $l24 : $l23;
$l26 = (\is_int($v64 = $l22 + 64) ? $v64 : __add64($l22, 64));
$l27 = ($l2) ? $l26 : $l22;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l23 === 0);
if ($t17) { break 2; }
do {
$l24 = __add64((__ctz64($l23)), $l27);
$t18 = (($l7 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
$t19 = __loadI32((($l0 + ((((\is_int($v64 = $l24 + $l11) ? $v64 : __add64($l24, $l11))) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l28 = $t19 ^ $l12;
$t20 = __loadI32((($l0 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l2 = $t20;
$l29 = $l2 ^ $l13;
$t21 = (($l28 | $l29) === 0);
if ($t21) { break 11; }
do {
$t22 = ((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
$t23 = __ltu64(511, ((\is_int($v64 = $l24 - $l15) ? $v64 : __sub64($l24, $l15))));
if ($t23) { break 1; }
do {
do {
$t24 = ($l2 === $l13);
if ($t24) { break 1; }
$l15 = ((__ctz32($l29)) >> (3 & 31));
break 2;
} while (false);
$l15 = __add64($l11, (((__ctz32($l28)) >> (3 & 31))));
} while (false);
$t25 = !(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t25) { break 1; }
do {
do {
$t26 = ((3 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t26) { break 1; }
$l2 = $l13 >> ((((($l15 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) & 31);
break 2;
} while (false);
$l2 = $l12 >> (((((((\is_int($v64 = $l15 - $l11) ? $v64 : __sub64($l15, $l11))) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) & 31);
} while (false);
do {
do {
$l28 = $l2 & 255;
$t27 = (($l19 & 255) !== $l28);
if ($t27) { break 1; }
$l5 = $l15;
break 2;
} while (false);
$l28 = (int)((($l17 & 255) === $l28));
$l6 = ($l28) ? $l15 : $l5;
$l17 = ($l28) ? $l17 : $l19;
$l19 = ($l28) ? $l19 : $l2;
$l5 = ($l28) ? $l5 : $l15;
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l15 = (\is_int($v64 = $l24 + 1) ? $v64 : __add64($l24, 1));
continue 7;
} while (false);
$l15 = $l24;
} while (false);
$l23 = ((\is_int($v64 = $l23 + -1) ? $v64 : __add64($l23, -1))) & $l23;
$t28 = ($l23 !== 0);
if ($t28) { continue 1; }
$l2 = (int)(($l25 === 0));
$l27 = $l26;
$l23 = $l25;
$l25 = 0;
$t29 = ($l2 === 0);
if ($t29) { continue 1; }
break;
}
} while (false);
$l22 = (\is_int($v64 = $l22 + 128) ? $v64 : __add64($l22, 128));
continue 1;
}
} while (false);
break;
}
F48::run(1444250577, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1444250577, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = $l17;
$l18 = $l19;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t30 = __ltu64(((\is_int($v64 = $l9 - $l22) ? $v64 : __sub64($l9, $l22))), 32);
if ($t30) { break 1; }
F2654::run(($l4 + 48) & 0xFFFFFFFF, $l20, $l9, $l21, $l9, $l22, $l18, $l16);
if (($addr = $l4 + 64) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 65) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 67) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 66) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t34 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 68) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 69) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 71) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 70) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 76) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 77) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 79) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 78) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 72) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t43 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 73) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 75) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 74) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 49) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 51) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t49 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 50) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t50 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 52) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t51 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 53) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t52 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 55) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 54) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 60) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t55 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 61) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t56 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 63) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 62) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t58 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t59 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 57) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t60 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 59) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t61 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 58) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t62 = \ord($__bloodpdfEngineM[$addr]);
$l23 = ((((((((((($t31 & 1) | (($t32 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t33 << (3 & 31)) & 0xFFFFFFFF) | ((($t34 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) | (((((($t35 & 1) | (($t36 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t37 << (3 & 31)) & 0xFFFFFFFF) | ((($t38 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) & 255) | ((((((($t39 & 1) | (($t40 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t41 << (3 & 31)) & 0xFFFFFFFF) | ((($t42 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((($t43 & 1) | (($t44 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t45 << (3 & 31)) & 0xFFFFFFFF) | ((($t46 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) << (8 & 31)) & 0xFFFFFFFF)))) & 65535) << (16 & 63)) | (((((((((($t47 & 1) | (($t48 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t49 << (3 & 31)) & 0xFFFFFFFF) | ((($t50 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) | (((((($t51 & 1) | (($t52 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t53 << (3 & 31)) & 0xFFFFFFFF) | ((($t54 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) & 255) | ((((((($t55 & 1) | (($t56 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t57 << (3 & 31)) & 0xFFFFFFFF) | ((($t58 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((($t59 & 1) | (($t60 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t61 << (3 & 31)) & 0xFFFFFFFF) | ((($t62 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) << (8 & 31)) & 0xFFFFFFFF)))) & 65535);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t63 = ($l23 === 0);
if ($t63) { break 3; }
do {
$l24 = __add64((__ctz64($l23)), $l22);
$t64 = (($l7 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t64) { break 1; }
$t65 = __loadI32((($l0 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t66 = ($t65 !== $l13);
if ($t66) { break 1; }
$t67 = __loadI32((($l0 + ((((\is_int($v64 = $l24 + $l11) ? $v64 : __add64($l24, $l11))) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t68 = ($t67 === $l12);
if ($t68) { break 7; }
} while (false);
$l23 = ((\is_int($v64 = $l23 + -1) ? $v64 : __add64($l23, -1))) & $l23;
continue 1;
}
} while (false);
$t69 = F2647::run($l0, $l1, $l22, $l11, $l13, $l12);
$l24 = $t69;
break 4;
} while (false);
$l22 = (\is_int($v64 = $l22 + 32) ? $v64 : __add64($l22, 32));
continue 1;
}
} while (false);
$l24 = $l1;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return $l24;
}
}
