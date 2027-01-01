<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1482 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l6 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
$l8 = $l3 & 255;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l1 + (((($l7 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l15 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t0 = ($l2 === $l15);
if ($t0) { break 1; }
$t1 = __loadI328U((($l14 + 55) & 0xFFFFFFFF));
$l16 = $t1;
$t2 = __loadI328U((($l14 + 51) & 0xFFFFFFFF));
$l17 = $t2;
$t3 = __loadI328U((($l14 + 50) & 0xFFFFFFFF));
$l18 = $t3;
$t4 = __loadF64((($l14 + 40) & 0xFFFFFFFF));
$l19 = $t4;
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t5;
$l21 = 0.0;
do {
do {
do {
do {
do {
do {
$t6 = __loadI328U((($l14 + 48) & 0xFFFFFFFF));
$t7 = ($t6 + 4294967295) & 0xFFFFFFFF;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 3; } elseif ($t7 === 2) { break 1; } elseif ($t7 === 3) { break 12; } elseif ($t7 === 4) { break 4; } elseif ($t7 === 5) { break 12; } elseif ($t7 === 6) { break 12; } elseif ($t7 === 7) { break 5; } else { break 12; }
} while (false);
$t8 = $l8;
if ($t8) { break 9; }
$l21 = 0.0;
$t9 = (((int)(($l20 >= (0.0)))) === 0);
if ($t9) { break 11; }
$l21 = $l20;
$t10 = ($l20 == (0.0));
if ($t10) { break 10; }
break 11;
} while (false);
$t11 = F619::run($l20);
$l21 = $t11;
break 10;
} while (false);
$l21 = 0.0;
$t12 = ($l8 === 0);
if ($t12) { break 9; }
$l21 = (__fdiv($l20, (100.0))) * $l4;
break 9;
} while (false);
$t13 = __loadI328U((($l14 + 54) & 0xFFFFFFFF));
$l22 = $t13;
$t14 = __loadF64((($l14 + 24) & 0xFFFFFFFF));
$l21 = $t14;
$t15 = __loadF64((($l14 + 8) & 0xFFFFFFFF));
$l20 = $t15;
$t16 = __loadF64((($l14 + 16) & 0xFFFFFFFF));
$t17 = __loadF64((($l14 + 32) & 0xFFFFFFFF));
F1508::run(($l6 + 16) & 0xFFFFFFFF, $l16, $t16, $t17, $l3, $l4);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 !== 1);
if ($t19) { break 2; }
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = \unpack('e', \pack('q', $t20))[1];
break 8;
} while (false);
$t21 = (($l16 & 255) !== 3);
if ($t21) { break 4; }
$t22 = ($l8 === 0);
if ($t22) { break 3; }
$l21 = 0.0;
$l20 = $l20 + ((__fdiv($l19, (100.0))) * $l4);
$t23 = (((int)(($l20 >= (0.0)))) === 0);
if ($t23) { break 7; }
$l21 = $l20;
$t24 = ($l20 == (0.0));
if ($t24) { break 6; }
break 7;
} while (false);
F1508::run($l6, $l22, $l20, $l21, $l3, $l4);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = (($t26 === 1)) ? $t25 : (0.0);
break 6;
} while (false);
$l23 = 1;
do {
$t27 = ($l9 === 0);
if ($t27) { break 1; }
$l23 = 1;
$t28 = (($l3 & 255) === 0);
if ($t28) { break 1; }
$l20 = 0.0;
do {
$l21 = $l5 + (($l4 - $l12) - ($l5 * (__u64tof((__sub64(((\is_int($v64 = $l2 + $l11) ? $v64 : __add64($l2, $l11))), $l7))))));
$t29 = (((int)(($l21 >= (0.0)))) === 0);
if ($t29) { break 1; }
$l20 = $l21;
$t30 = ($l21 != (0.0));
if ($t30) { break 1; }
$l20 = 0.0;
} while (false);
$l12 = 1.0;
do {
$l21 = $l10 + ($l5 * (__u64tof($l9)));
$t31 = ($l21 < (1.0));
if ($t31) { break 1; }
$t32 = ($l21 != $l21);
if ($t32) { break 1; }
$l12 = $l21;
$t33 = ($l21 != (1.0));
if ($t33) { break 1; }
$l12 = 1.0;
} while (false);
$l15 = __sat_u64((__fdiv(($l20 + (0.001)), $l12)));
$l15 = (((1 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : 1;
$l23 = ((($l15 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN))) ? $l15 : 64;
} while (false);
$l9 = 0;
__storeI64($l6 + 136, 0);
__storeI64($l6 + 128, 0);
__storeI64($l6 + 120, 0);
__storeI64($l6 + 96, 0);
__storeI64($l6 + 104, 0);
__storeI64($l6 + 112, 0);
$l8 = ($l1 + 51) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ((($l2 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : $l2;
$l18 = ((($l9 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF;
$l14 = ($l8 + $l18) & 0xFFFFFFFF;
$l17 = ($l1 + $l18) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t34 = ($l15 === $l9);
if ($t34) { break 1; }
$t35 = __loadI328U((($l17 + 51) & 0xFFFFFFFF));
$l18 = $t35;
do {
do {
$t36 = __loadI328U((($l17 + 50) & 0xFFFFFFFF));
$t37 = $t36 & 1;
if ($t37) { break 1; }
$t38 = (($l18 & 1) === 0);
if ($t38) { break 2; }
} while (false);
$l16 = $l18 | $l16;
$l7 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t39 = ($l2 !== $l7);
if ($t39) { break 1; }
$l7 = $l2;
break 7;
} while (false);
do {
$t40 = __loadI328U((($l14 + 4294967295) & 0xFFFFFFFF));
$t41 = $t40;
if ($t41) { break 1; }
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
$t43 = ($t42 !== 1);
if ($t43) { break 7; }
} while (false);
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
continue 1;
}
} while (false);
if (($addr = $l6 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t45 = !((255 ^ \PHP_INT_MIN) < ($t44 ^ \PHP_INT_MIN));
if ($t45) { break 2; }
} while (false);
if (($addr = $l6 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t46);
if (($addr = $l6 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t47);
if (($addr = $l6 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t48);
if (($addr = $l6 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t49);
if (($addr = $l6 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 32, $t50);
if (($addr = $l6 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t51);
__storeI328($l0 + 48, $l16 & 1);
$__bloodpdfEngineG0 = ($l6 + 144) & 0xFFFFFFFF;
return;
} while (false);
F1872::run(($l6 + 120) & 0xFFFFFFFF, $l17);
F962::run(($l6 + 96) & 0xFFFFFFFF, 0);
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l17 = ($l17 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l11 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t52 = ($l11 === $l23);
if ($t52) { break 2; }
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
if (($addr = $l6 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t53;
$t54 = ((255 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t54) { break 2; }
$l14 = $l17;
$l15 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t55 = !(($l15 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t55) { continue 2; }
$t56 = ((255 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t56) { continue 2; }
__copy($__bloodpdfEngineM, ($l6 + 32) & 0xFFFFFFFF, $l14, 64);
__storeI3216($l6 + 82, 0);
F1872::run(($l6 + 120) & 0xFFFFFFFF, ($l6 + 32) & 0xFFFFFFFF);
F962::run(($l6 + 96) & 0xFFFFFFFF, $l18);
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
if (($addr = $l6 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t57;
continue 1;
}
break;
}
} while (false);
$l9 = $l7;
continue 1;
}
} while (false);
$l21 = 0.0;
$t58 = (((int)(($l20 >= (0.0)))) === 0);
if ($t58) { break 4; }
$l21 = $l20;
$t59 = ($l20 != (0.0));
if ($t59) { break 4; }
break 3;
} while (false);
$t60 = __loadI328U((($l14 + 56) & 0xFFFFFFFF));
$l16 = $t60 & 1;
$l21 = ($l16) ? (0.0) : $l20;
$t61 = ($l16 === 0);
if ($t61) { break 3; }
$t62 = ($l8 === 0);
if ($t62) { break 3; }
$l21 = (__fdiv($l20, (100.0))) * $l4;
break 3;
} while (false);
$l21 = 0.0;
$l20 = $l20 + ((__fdiv($l19, (100.0))) * $l4);
$t63 = (((int)(($l20 >= (0.0)))) === 0);
if ($t63) { break 2; }
$l21 = $l20;
$t64 = ($l20 != (0.0));
if ($t64) { break 2; }
} while (false);
$l21 = 0.0;
} while (false);
do {
do {
$t65 = $l18 & 1;
if ($t65) { break 1; }
$t66 = (($l17 & 1) === 0);
if ($t66) { break 2; }
} while (false);
$l7 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l10 = $l10 + $l21;
$l11 = $l13;
continue 3;
} while (false);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l12 = $l12 + $l21;
continue 1;
}
break;
}
}
}
