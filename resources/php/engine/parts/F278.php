<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F278 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l8 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__storeI64($l8 + 88, 0);
__storeI64($l8 + 80, 0);
__storeI64($l8 + 72, 0);
do {
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = (($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$t2 = !__ltu64($l4, ((\is_int($v64 = $l3 + 10) ? $v64 : __add64($l3, 10))));
if ($t2) { break 2; }
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$t3 = F256::run($l1, $l2, (\is_int($v64 = $l3 + 4) ? $v64 : __add64($l3, 4)));
$l9 = $t3;
$t4 = F256::run($l1, $l2, (\is_int($v64 = $l3 + 6) ? $v64 : __add64($l3, 6)));
$l10 = $t4;
do {
do {
do {
$l11 = __add64($l3, ($l9 & 65535));
$l12 = (\is_int($v64 = $l11 + 2) ? $v64 : __add64($l11, 2));
$t5 = (($l4 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$l13 = __add64($l3, ($l10 & 65535));
$l14 = (\is_int($v64 = $l13 + 2) ? $v64 : __add64($l13, 2));
$t6 = (($l4 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
$l3 = 0;
do {
$t7 = F256::run($l1, $l2, $l11);
$l15 = $t7;
$l16 = $l15 & 65535;
$t8 = __ltu64($l4, (__add64(((\is_int($v64 = $l16 * 6) ? $v64 : __mul64($l16, 6))), $l12)));
if ($t8) { break 1; }
$l3 = (\is_int($v64 = $l11 + 6) ? $v64 : __add64($l11, 6));
$l12 = 0;
$l17 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l16 === 0);
if ($t9) { break 2; }
$t10 = F255::run($l1, $l2, (\is_int($v64 = $l3 + -4) ? $v64 : __add64($l3, -4)));
$l9 = $t10;
$t11 = F256::run($l1, $l2, $l3);
$l18 = __add64($l11, ($t11 & 65535));
$l10 = (int)(($l9 === $l5));
$l17 = ($l10) ? $l18 : $l17;
$l12 = ($l10) ? $l12 : ((($l9 !== 1145457748)) ? $l12 : $l18);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l3 = (\is_int($v64 = $l3 + 6) ? $v64 : __add64($l3, 6));
continue 1;
}
} while (false);
$l3 = (($l17 === 0)) ? $l12 : $l17;
} while (false);
do {
$t12 = F256::run($l1, $l2, $l13);
$l10 = $t12;
$l16 = $l10 & 65535;
$t13 = !__ltu64($l4, (__add64(((\is_int($v64 = $l16 * 6) ? $v64 : __mul64($l16, 6))), $l14)));
if ($t13) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 5;
} while (false);
__storeI64($l8 + 64, 0);
__storeI64($l8 + 56, 0);
__storeI64($l8 + 48, 0);
do {
do {
do {
$t14 = ($l3 === 0);
if ($t14) { break 1; }
$t15 = !__ltu64($l4, ((\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2))));
if ($t15) { break 2; }
} while (false);
$t16 = $l15 & 65535;
if ($t16) { break 2; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l16 === $l3);
if ($t17) { break 3; }
$t18 = F74::run(($l8 + 48) & 0xFFFFFFFF, 2, 1708200981);
__storeI6416($t18, $l3);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
$t19 = F256::run($l1, $l2, $l3);
$l9 = $t19;
$t20 = (($l9 & 65535) === 0);
if ($t20) { break 1; }
$l16 = __add64($l3, ($l9 & 65535));
$l3 = (\is_int($v64 = $l16 + 6) ? $v64 : __add64($l16, 6));
$t21 = (($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t21) { break 1; }
$t22 = F256::run($l1, $l2, (\is_int($v64 = $l16 + 4) ? $v64 : __add64($l16, 4)));
$l16 = $t22 & 65535;
$t23 = __ltu64($l4, (__add64(($l16 << (1 & 63)), $l3)));
if ($t23) { break 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l16 === 0);
if ($t24) { break 2; }
$t25 = F256::run($l1, $l2, $l3);
$l9 = $t25;
$t26 = F74::run(($l8 + 48) & 0xFFFFFFFF, 2, 1708200981);
__storeI3216($t26, $l9);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l3 = (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2));
continue 1;
}
} while (false);
$l18 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l11 = (\is_int($v64 = $l13 + 6) ? $v64 : __add64($l13, 6));
$l7 = (\is_int($v64 = $l13 + 4) ? $v64 : __add64($l13, 4));
$l12 = 0;
if (($addr = $l8 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t27;
if (($addr = $l8 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t28;
$l20 = $l10 & 65535;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l12 === $l17);
if ($t29) { break 2; }
$l9 = ($l12 & 0xFFFFFFFF);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$t30 = __loadI3216U((($l19 + (($l9 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t30;
$t31 = ($l9 >= $l20);
if ($t31) { continue 1; }
$l16 = (\is_int($v64 = $l9 * 6) ? $v64 : __mul64($l9, 6));
$t32 = F255::run($l1, $l2, (\is_int($v64 = $l16 + $l14) ? $v64 : __add64($l16, $l14)));
$l15 = $t32;
$l3 = $l18;
$l9 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ($l9 + 4) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$t33 = ($l3 === 0);
if ($t33) { continue 2; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t34;
$l9 = $l10;
$t35 = ($l15 !== $l5);
if ($t35) { continue 1; }
break;
}
$t36 = F256::run($l1, $l2, (\is_int($v64 = $l11 + $l16) ? $v64 : __add64($l11, $l16)));
$l16 = $t36 & 65535;
$l3 = (\is_int($v64 = $l7 + $l16) ? $v64 : __add64($l7, $l16));
$t37 = (($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t37) { continue 1; }
$t38 = F256::run($l1, $l2, (\is_int($v64 = $l14 + $l16) ? $v64 : __add64($l14, $l16)));
$l16 = $t38 & 65535;
$t39 = __ltu64($l4, (__add64(($l16 << (1 & 63)), $l3)));
if ($t39) { continue 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = ($l16 === 0);
if ($t40) { continue 2; }
$t41 = F256::run($l1, $l2, $l3);
$l9 = $t41;
$t42 = F74::run(($l8 + 72) & 0xFFFFFFFF, 2, 1708200981);
__storeI3216($t42, $l9);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l3 = (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2));
continue 1;
}
break;
}
} while (false);
do {
if (($addr = $l8 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t44 = ($t43 === 0);
if ($t44) { break 1; }
F85::run($l19);
} while (false);
do {
if (($addr = $l8 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t45;
$t46 = (($l16 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t46) { break 1; }
F78::run($l8, 0, 0, 0, 8, $l16, 0, 1708200981);
__storeI64($l8 + 32, 0);
__storeI32($l8 + 28, 0);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 40, $t47);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l8 + 24, $t48);
$l3 = $l16;
if (($addr = $l8 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t49;
$l9 = $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t50 = ($l3 === 0);
if ($t50) { break 2; }
$t51 = __loadI6416U($l9);
$l2 = $t51;
$t52 = F74::run(($l8 + 24) & 0xFFFFFFFF, 8, 1708200981);
__storeI64($t52, $l2);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l8 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t53;
if (($addr = $l8 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t54;
F273::run($l15, $l2);
$t55 = ($l2 === 0);
if ($t55) { break 3; }
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6416($l1, $t56);
$l12 = 1;
$l3 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l15 + (((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l19 = ($l1 + (((($l12 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ($l19 + 4294967294) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t57 = ($l2 === $l3);
if ($t57) { break 2; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
if (($addr = $l9) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l10 = $t58;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t60 = ($l10 === $t59);
if ($t60) { continue 1; }
break;
}
$t61 = ($l12 === $l16);
if ($t61) { break 6; }
__storeI3216($l19, $l10);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
continue 2;
} while (false);
break;
}
do {
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t63 = ($t62 === 0);
if ($t63) { break 1; }
F85::run($l15);
} while (false);
$t64 = !(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t64) { break 1; }
__storeI64($l8 + 80, $l12);
} while (false);
if (($addr = $l8 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t65);
if (($addr = $l8 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t66);
if (($addr = $l8 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t67);
break 4;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 3;
} while (false);
F48::run(854100490, 356);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(854100490, 380);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l8 + 96) & 0xFFFFFFFF;
}
}
