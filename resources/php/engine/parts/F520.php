<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F520 {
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
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$t1 = !(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t4 + (__mul32((($l1 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t3;
$l5 = $t5;
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = !__ltu64(((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t7), $t6);
if ($t8) { break 2; }
} while (false);
F65::run(($l3 + 56) & 0xFFFFFFFF, $l2);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t9;
__storeI64($l3 + 168, $l7);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t10;
__storeI64($l3 + 160, $l5);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 152, $t11);
do {
do {
$l5 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l5;
$t12 = (((int)(($l5 === 0))) === 0);
if ($t12) { break 1; }
$t13 = ($l7 < 1);
if ($t13) { break 3; }
break 2;
} while (false);
do {
$t14 = (($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t15;
$t16 = (($l1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
$t17 = __loadI6432U($l0);
$l8 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
$l9 = $l7 << (1 & 63);
F78::run(($l3 + 32) & 0xFFFFFFFF, $t17, $l4, $l7, 48, ((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l9, 0, 1164100693);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t18;
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t19);
__storeI32($l0 + 4, 0);
__storeI6432($l0, $l7);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = (($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t20) { break 2; }
$t21 = F74::run($l0, 48, 2047026429);
$l2 = $t21;
__storeI64($l2 + 4, 0);
__storeI32($l2, 1097352);
__storeI64($l2 + 12, 0);
__storeI32($l2 + 20, 0);
__storeI64($l2 + 28, 0);
__storeI32($l2 + 24, 1097352);
__storeI64($l2 + 36, 0);
__storeI32($l2 + 44, 0);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t22;
continue 1;
}
} while (false);
do {
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t23 + (__mul32((($l1 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t24 = __loadI64((($l6 + 40) & 0xFFFFFFFF));
$l4 = $t24;
$t25 = __loadI64((($l6 + 32) & 0xFFFFFFFF));
$t26 = !__ltu64(((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t25), $l5);
if ($t26) { break 1; }
if (($addr = $l3 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t27;
__storeI64($l3 + 120, $l1);
if (($addr = $l3 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 112, $t28);
if (($addr = $l3 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 104, $t29);
do {
do {
$t30 = ($l1 > 0);
if ($t30) { break 1; }
$t31 = ($l1 !== -5764607523034234880);
if ($t31) { break 2; }
} while (false);
F73::run(($l3 + 104) & 0xFFFFFFFF);
$t32 = __loadI64((($l6 + 40) & 0xFFFFFFFF));
$l4 = $t32;
} while (false);
$l2 = ($l6 + 24) & 0xFFFFFFFF;
do {
$t33 = ($l4 < 1);
if ($t33) { break 1; }
F64::run($l2);
} while (false);
if (($addr = $l3 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t34);
if (($addr = $l3 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t35);
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t36);
} while (false);
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t37 = !(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t37) { break 1; }
if (($addr = $l3 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (($t39 < -6917529027641081856)) ? (($l3 + 152) & 0xFFFFFFFF) : $t38;
$l2 = ($l10 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t40 = ($l5 !== $l4);
if ($t40) { break 1; }
$l4 = $l5;
break 4;
} while (false);
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
$l0 = ($t41 + 4294967287) & 0xFFFFFFFF;
$t42 = ($l0 > 23);
if ($t42) { break 3; }
$t43 = ((((1 << ($l0 & 31)) & 0xFFFFFFFF) & 8388627) === 0);
if ($t43) { break 3; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 1;
}
} while (false);
if (($addr = $l3 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t45 = ($t44 >= 1);
if ($t45) { break 3; }
break 4;
} while (false);
$l7 = ((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l4;
$l2 = ($l10 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t46 = ($l7 !== $l1);
if ($t46) { break 1; }
$l1 = $l7;
break 3;
} while (false);
do {
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
$l0 = ($t47 + 4294967287) & 0xFFFFFFFF;
$t48 = ($l0 > 23);
if ($t48) { break 1; }
$t49 = ((1 << ($l0 & 31)) & 0xFFFFFFFF) & 8388627;
if ($t49) { break 3; }
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
continue 1;
}
} while (false);
$t50 = !(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t50) { continue 1; }
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t51;
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t53 = !__ltu64(((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t52), ((\is_int($v64 = $l1 - $l4) ? $v64 : __sub64($l1, $l4))));
if ($t53) { continue 1; }
F521::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF, $l4, $l1, 0, 2047026429);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t54;
__storeI64($l3 + 128, $l7);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t55;
__storeI64($l3 + 144, $l4);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t56;
__storeI64($l3 + 136, $l8);
__storeI64($l3 + 96, $l4);
__storeI64($l3 + 80, $l7);
__storeI64($l3 + 88, $l8);
do {
do {
$t57 = ($l4 > 0);
if ($t57) { break 1; }
$t58 = ($l4 !== -5764607523034234880);
if ($t58) { break 2; }
} while (false);
F73::run(($l3 + 80) & 0xFFFFFFFF);
} while (false);
do {
$t59 = ($l4 < 1);
if ($t59) { break 1; }
F64::run(($l3 + 128) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t61 = ($t60 < 1);
if ($t61) { break 1; }
F64::run($l6);
} while (false);
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t62);
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t63);
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t64);
continue 1;
}
} while (false);
F64::run(($l3 + 152) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
}
}
