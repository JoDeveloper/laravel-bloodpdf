<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1985 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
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
$l2 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F704::run(($l2 + 296) & 0xFFFFFFFF, $l1);
__storeI64($l2 + 288, 0);
__storeI64($l2 + 280, 0);
__storeI64($l2 + 272, 0);
$l3 = 4294967295;
if (($addr = $l2 + 296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l2 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$l6 = 0;
$l7 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l5;
$l1 = ($l4 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l10 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l9 === $l10);
if ($t2) { break 2; }
F670::run(($l2 + 80) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
__storeI64($l2 + 168, $l6);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t4;
__storeI64($l2 + 160, $l11);
if (($addr = $l2 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 156, $t5);
if (($addr = $l2 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t6;
__storeI32($l2 + 152, $l12);
$l13 = 0;
do {
$l14 = (int)(($l6 < -6917529027641081856));
$t7 = ((($l14) ? (((($l6 >> 56) & 255)) & 31) : $l11) !== 2);
if ($t7) { break 1; }
$t8 = __loadI3216U((($l14) ? (($l2 + 152) & 0xFFFFFFFF) : $l12));
$l13 = (int)(($t8 === 28265));
} while (false);
do {
$t9 = ($l6 < 1);
if ($t9) { break 1; }
F64::run(($l2 + 152) & 0xFFFFFFFF);
} while (false);
do {
$t10 = ($l13 === 0);
if ($t10) { break 1; }
$t11 = !__ltu64(((\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1))), $l5);
if ($t11) { break 1; }
F670::run(($l2 + 56) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
__storeI64($l2 + 240, 0);
__storeI64($l2 + 232, 66);
__storeI32($l2 + 224, 1086929);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t12;
__storeI64($l2 + 264, $l6);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 256, $t13);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 248, $t14);
__storeI32($l2 + 228, 0);
do {
do {
$t15 = F63::run(($l2 + 224) & 0xFFFFFFFF, ($l2 + 248) & 0xFFFFFFFF);
$l12 = $t15;
$t16 = (($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) < __s32(0));
if ($t16) { break 1; }
$t17 = ($l6 < 1);
if ($t17) { break 2; }
F64::run(($l2 + 248) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l2 + 216, 0);
__storeI64($l2 + 208, 78);
__storeI32($l2 + 204, 0);
__storeI32($l2 + 200, 1086996);
$t18 = F383::run(($l2 + 200) & 0xFFFFFFFF, ($l2 + 248) & 0xFFFFFFFF);
$l13 = $t18;
do {
$t19 = ($l6 < 1);
if ($t19) { break 1; }
F64::run(($l2 + 248) & 0xFFFFFFFF);
} while (false);
$t20 = (($l13 & 1) === 0);
if ($t20) { break 2; }
} while (false);
$l6 = (\is_int($v64 = $l10 + 2) ? $v64 : __add64($l10, 2));
$l8 = 1;
$l3 = $l12;
$l11 = (\is_int($v64 = $l10 + 3) ? $v64 : __add64($l10, 3));
$t21 = !(($l11 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t21) { continue 4; }
F670::run(($l2 + 32) & 0xFFFFFFFF, ($l4 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t22;
__storeI64($l2 + 144, $l11);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t23;
__storeI64($l2 + 136, $l9);
if (($addr = $l2 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 132, $t24);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t25;
__storeI32($l2 + 128, $l13);
$l1 = 0;
do {
$l14 = (int)(($l11 < -6917529027641081856));
$t26 = ((($l14) ? (((($l11 >> 56) & 255)) & 31) : $l9) !== 3);
if ($t26) { break 1; }
$t27 = F21::run(($l14) ? (($l2 + 128) & 0xFFFFFFFF) : $l13, 1057557, 3);
$l1 = (int)(($t27 === 0));
} while (false);
do {
$t28 = ($l11 < 1);
if ($t28) { break 1; }
F64::run(($l2 + 128) & 0xFFFFFFFF);
} while (false);
$l3 = $l12;
$t29 = ($l1 === 0);
if ($t29) { continue 4; }
F670::run(($l2 + 8) & 0xFFFFFFFF, ($l4 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t30;
__storeI64($l2 + 192, $l11);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 184, $t31);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 176, $t32);
$t33 = F63::run(1231176, ($l2 + 176) & 0xFFFFFFFF);
$l1 = $t33;
do {
$t34 = ($l11 < 1);
if ($t34) { break 1; }
F64::run(($l2 + 176) & 0xFFFFFFFF);
} while (false);
$l3 = $l12;
$t35 = (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < __s32(0));
if ($t35) { continue 4; }
$l6 = (\is_int($v64 = $l10 + 4) ? $v64 : __add64($l10, 4));
$l8 = 1;
$l7 = $l1;
$l3 = $l12;
continue 4;
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t36;
__storeI64($l2 + 120, $l6);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 112, $t37);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 104, $t38);
do {
do {
$t39 = ($l6 > 0);
if ($t39) { break 1; }
$t40 = ($l6 !== -5764607523034234880);
if ($t40) { break 2; }
} while (false);
F73::run(($l2 + 104) & 0xFFFFFFFF);
} while (false);
$t41 = F74::run(($l2 + 272) & 0xFFFFFFFF, 24, 519471659);
$l13 = $t41;
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 16, $t42);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 8, $t43);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13, $t44);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
continue 1;
}
} while (false);
break;
}
if (($addr = $l2 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l5, $t45);
__storeI328($l0 + 32, $l7);
__storeI32($l0 + 28, $l3);
__storeI328($l0 + 24, $l8 & 1);
if (($addr = $l2 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t46);
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t47);
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t48);
$__bloodpdfEngineG0 = ($l2 + 320) & 0xFFFFFFFF;
}
}
