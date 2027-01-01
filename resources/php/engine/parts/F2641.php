<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2641 {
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
$l4 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
do {
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1;
$t2 = (($l6 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t4;
$t5 = !(($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l9 < -6917529027641081856));
$l11 = ($l10) ? (((($l9 >> 56) & 255)) & 31) : $t7;
$t8 = !(($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
__storeI64($l4 + 120, $l5);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 112, $t10);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 104, $t11);
do {
do {
$t12 = ($l5 > 0);
if ($t12) { break 1; }
$t13 = ($l5 !== -5764607523034234880);
if ($t13) { break 2; }
} while (false);
F73::run(($l4 + 104) & 0xFFFFFFFF);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t14;
} while (false);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t15;
if (($addr = $l4 + 108) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t16;
if (($addr = $l4 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t17;
break 7;
} while (false);
do {
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($l10) ? $l1 : $t18;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = (($l5 < -6917529027641081856)) ? $l2 : $t19;
$t20 = F2645::run($l10, $l11, $l2, $l6, 0);
$l12 = $t20;
$t21 = ($l12 !== $l11);
if ($t21) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t22;
__storeI64($l4 + 96, $l5);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 88, $t23);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 80, $t24);
do {
do {
$t25 = ($l5 > 0);
if ($t25) { break 1; }
$t26 = ($l5 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F73::run(($l4 + 80) & 0xFFFFFFFF);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t27;
} while (false);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t28;
if (($addr = $l4 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t29;
if (($addr = $l4 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t30;
break 7;
} while (false);
__storeI64($l4 + 152, 0);
__storeI64($l4 + 160, 0);
__storeI64($l4 + 168, 0);
$t31 = ((23 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t31) { break 4; }
$t32 = !(($l11 ^ \PHP_INT_MIN) < (24 ^ \PHP_INT_MIN));
if ($t32) { break 4; }
$l9 = (\is_int($v64 = $l12 + $l8) ? $v64 : __add64($l12, $l8));
$t33 = ((23 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t33) { break 4; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t34;
__storeI64($l4 + 144, 0);
__storeI64($l4 + 136, 0);
__storeI64($l4 + 128, 0);
F2643::run(($l4 + 128) & 0xFFFFFFFF, 0, $l10, $l11, 0, $l12);
$l13 = (($l7 < -6917529027641081856)) ? $l3 : $l13;
F2643::run(($l4 + 128) & 0xFFFFFFFF, $l12, $l13, $l8, 0, $l8);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l5 = (\is_int($v64 = $l12 + $l6) ? $v64 : __add64($l12, $l6));
$t35 = F2645::run($l10, $l11, $l2, $l6, $l5);
$l12 = $t35;
$l7 = (\is_int($v64 = $l12 - $l5) ? $v64 : __sub64($l12, $l5));
$t36 = __ltu64(((\is_int($v64 = 23 - $l9) ? $v64 : __sub64(23, $l9))), $l7);
if ($t36) { break 1; }
F2643::run(($l4 + 128) & 0xFFFFFFFF, $l9, $l10, $l11, $l5, $l7);
$l9 = (\is_int($v64 = $l7 + $l9) ? $v64 : __add64($l7, $l9));
$t37 = ($l12 === $l11);
if ($t37) { break 4; }
$t38 = !__ltu64(((\is_int($v64 = 23 - $l9) ? $v64 : __sub64(23, $l9))), $l8);
if ($t38) { break 2; }
$l5 = $l12;
} while (false);
F97::run(($l4 + 56) & 0xFFFFFFFF, (\is_int($v64 = $l11 + $l8) ? $v64 : __add64($l11, $l8)));
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 168, $t39);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 160, $t40);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 152, $t41);
$t42 = !(($l9 ^ \PHP_INT_MIN) < (25 ^ \PHP_INT_MIN));
if ($t42) { break 6; }
F212::run(($l4 + 152) & 0xFFFFFFFF, ($l4 + 128) & 0xFFFFFFFF, $l9);
break 8;
} while (false);
F2643::run(($l4 + 128) & 0xFFFFFFFF, $l9, $l13, $l8, 0, $l8);
$l9 = (\is_int($v64 = $l9 + $l8) ? $v64 : __add64($l9, $l8));
continue 1;
}
} while (false);
$t43 = !(($l9 ^ \PHP_INT_MIN) < (25 ^ \PHP_INT_MIN));
if ($t43) { break 2; }
F642::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 128) & 0xFFFFFFFF, $l9, 890112709);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t44;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t45;
if (($addr = $l4 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t46;
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t47;
break 6;
} while (false);
F49::run(445056354);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(445056354, 170);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(445056354, 183);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F97::run(($l4 + 32) & 0xFFFFFFFF, $l11);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 168, $t48);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 160, $t49);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 152, $t50);
F2553::run(($l4 + 152) & 0xFFFFFFFF, $l1, 0, $l12);
F187::run(($l4 + 152) & 0xFFFFFFFF, $l3);
$l5 = (\is_int($v64 = $l12 + $l6) ? $v64 : __add64($l12, $l6));
} while (false);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t51 = F2645::run($l10, $l11, $l2, $l6, $l5);
$l9 = $t51;
$t52 = ($l9 !== $l11);
if ($t52) { break 1; }
F2553::run(($l4 + 152) & 0xFFFFFFFF, $l1, $l5, (\is_int($v64 = $l11 - $l5) ? $v64 : __sub64($l11, $l5)));
if (($addr = $l4 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t53;
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t54;
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t55;
$t56 = ($l9 === 0);
if ($t56) { break 3; }
$l3 = $l1;
break 4;
} while (false);
F2553::run(($l4 + 152) & 0xFFFFFFFF, $l1, $l5, (\is_int($v64 = $l9 - $l5) ? $v64 : __sub64($l9, $l5)));
F187::run(($l4 + 152) & 0xFFFFFFFF, $l3);
$l5 = (\is_int($v64 = $l9 + $l6) ? $v64 : __add64($l9, $l6));
continue 1;
}
} while (false);
$l10 = (int)(($l5 === 0));
$l3 = 0;
$l5 = 0;
$t57 = $l10;
if ($t57) { break 1; }
F85::run($l1);
} while (false);
$l1 = 0;
} while (false);
__storeI32($l0, $l3);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l9);
__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l4 + 176) & 0xFFFFFFFF;
}
}
