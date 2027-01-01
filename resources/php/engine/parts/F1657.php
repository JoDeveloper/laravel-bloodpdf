<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1657 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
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
$l21 = 0.0;
$l22 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F704::run(($l3 + 32) & 0xFFFFFFFF, $l1);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l3 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
do {
do {
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
$t3 = ((2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
F344::run($l5, $l6, $l4);
F1063::run(($l3 + 176) & 0xFFFFFFFF, $l1, $l2, 0.0);
if (($addr = $l3 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t4);
if (($addr = $l3 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t5);
if (($addr = $l3 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t6);
if (($addr = $l3 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t7);
if (($addr = $l3 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 32, $t8);
if (($addr = $l3 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t9);
break 2;
} while (false);
__storeI64($l3 + 128, 0);
__storeI328($l3 + 144, 2);
__storeI64($l3 + 136, 0);
__storeI328($l3 + 168, 2);
__storeI64($l3 + 152, 0);
__storeI64($l3 + 160, 0);
$l7 = ($l5 + 24) & 0xFFFFFFFF;
$l8 = ($l3 + 89) & 0xFFFFFFFF;
$l9 = ($l5 + 40) & 0xFFFFFFFF;
$l10 = ($l5 + 32) & 0xFFFFFFFF;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t10 = !(($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
$l1 = 24;
F670::run(($l3 + 8) & 0xFFFFFFFF, ($l5 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t11;
__storeI64($l3 + 120, $l12);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t12;
__storeI64($l3 + 112, $l13);
if (($addr = $l3 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 108, $t13);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t14;
__storeI32($l3 + 104, $l14);
$l15 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l16 = 0;
$l17 = (int)(($l12 < -6917529027641081856));
$l13 = ($l17) ? (((($l12 >> 56) & 255)) & 31) : $l13;
$l18 = (\is_int($v64 = $l13 + -4) ? $v64 : __add64($l13, -4));
$t15 = ((2 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t15) { break 4; }
do {
$t16 = ($l18 & 0xFFFFFFFF);
if ($t16 === 0) { break 1; } elseif ($t16 === 1) { break 3; } elseif ($t16 === 2) { break 4; } else { break 1; }
} while (false);
$t17 = __loadI32((($l17) ? (($l3 + 104) & 0xFFFFFFFF) : $l14));
$t18 = ($t17 !== 1952867692);
if ($t18) { break 4; }
$l1 = 0;
$l16 = 0;
break 4;
} while (false);
F344::run($l5, $l6, $l4);
__copy($__bloodpdfEngineM, $l0, ($l3 + 128) & 0xFFFFFFFF, 48);
break 12;
} while (false);
$t19 = F21::run(($l17) ? (($l3 + 104) & 0xFFFFFFFF) : $l14, 1051657, 5);
$t20 = $t19;
if ($t20) { break 2; }
$l16 = 1;
$l1 = 0;
break 2;
} while (false);
$l1 = 24;
$l19 = ($l17) ? (($l3 + 104) & 0xFFFFFFFF) : $l14;
$t21 = F21::run($l19, 1053570, 6);
$l20 = $t21;
do {
$t22 = ($l11 !== 0);
if ($t22) { break 1; }
$t23 = $l20;
if ($t23) { break 1; }
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t24;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = (int)(($l18 < -6917529027641081856));
$l18 = __add64((($l20) ? (((($l18 >> 56) & 255)) & 31) : $t25), -3);
$t26 = ((3 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t26) { break 1; }
do {
do {
do {
$t27 = ($l18 & 0xFFFFFFFF);
if ($t27 === 0) { break 1; } elseif ($t27 === 1) { break 4; } elseif ($t27 === 2) { break 4; } elseif ($t27 === 3) { break 2; } else { break 1; }
} while (false);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t29 = F21::run(($l20) ? $l7 : $t28, 1054172, 3);
$t30 = $t29;
if ($t30) { break 3; }
break 2;
} while (false);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t32 = F21::run(($l20) ? $l7 : $t31, 1055137, 6);
$t33 = $t32;
if ($t33) { break 2; }
} while (false);
$l1 = 0;
} while (false);
$t34 = F21::run($l19, 1055137, 6);
$l16 = (int)(($t34 === 0));
$t35 = (($l15 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t35) { break 2; }
break 4;
} while (false);
$t36 = !(($l15 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t36) { break 4; }
$t37 = ($l13 !== 6);
if ($t37) { break 2; }
} while (false);
$l19 = ($l17) ? (($l3 + 104) & 0xFFFFFFFF) : $l14;
$t38 = F21::run($l19, 1053570, 6);
$t39 = ($t38 === 0);
if ($t39) { break 2; }
} while (false);
F891::run(($l3 + 64) & 0xFFFFFFFF, ($l5 + (__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l2);
if (($addr = $l3 + 64) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
$t41 = ($t40 !== 1);
if ($t41) { break 2; }
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 96, $t42);
if (($addr = $l8 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 99, $t43);
$l15 = (\is_int($v64 = $l11 + 2) ? $v64 : __add64($l11, 2));
if (($addr = $l3 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t44;
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t45;
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t46;
break 3;
} while (false);
$l21 = 0.0;
$l20 = 1;
$l22 = 0.0;
break 3;
} while (false);
$l21 = 0.0;
$l20 = 1;
$l22 = 0.0;
} while (false);
$l19 = 0;
do {
$t47 = ($l13 === 6);
if ($t47) { break 1; }
$l11 = $l15;
break 3;
} while (false);
$l19 = ($l17) ? (($l3 + 104) & 0xFFFFFFFF) : $l14;
} while (false);
$l11 = $l15;
$t48 = F21::run($l19, 1053570, 6);
$l19 = (int)(($t48 === 0));
} while (false);
do {
$t49 = ($l12 < 1);
if ($t49) { break 1; }
F64::run(($l3 + 104) & 0xFFFFFFFF);
} while (false);
do {
do {
$t50 = ($l19 === 0);
if ($t50) { break 1; }
$l22 = 0.0;
$l21 = 50.0;
$l20 = 2;
break 2;
} while (false);
do {
$t51 = ($l16 === 0);
if ($t51) { break 1; }
$l21 = (100.0) - $l21;
$l22 = -$l22;
$l20 = 3;
break 2;
} while (false);
if (($addr = $l3 + 99) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 59, $t52);
if (($addr = $l3 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 56, $t53);
} while (false);
$l1 = ((($l3 + 128) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
__storeI328($l1 + 16, $l20);
__storeF64($l1 + 8, $l21);
__storeF64($l1, $l22);
if (($addr = $l3 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l1 + 17, $t54);
if (($addr = $l3 + 59) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l1 + 20, $t55);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 224) & 0xFFFFFFFF;
}
}
