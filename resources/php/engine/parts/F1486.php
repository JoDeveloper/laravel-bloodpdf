<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1486 {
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
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l8 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
__storeI64($l8 + 160, 0);
__storeI64($l8 + 152, 0);
__storeI64($l8 + 144, 0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t0 = ($l9 === $l2);
if ($t0) { break 1; }
$l10 = ($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l12 === $l11);
if ($t2) { break 3; }
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F65::run($l8, ($t3 + (__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t4;
__storeI64($l8 + 136, $l13);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t5;
__storeI64($l8 + 128, $l14);
if (($addr = $l8 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 124, $t6);
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t7;
__storeI32($l8 + 120, $l15);
$l16 = (int)(($l13 < -6917529027641081856));
$l17 = ($l16) ? (((($l13 >> 56) & 255)) & 31) : $l14;
$l18 = ($l17 & 0xFFFFFFFF);
$l19 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
do {
do {
do {
$t8 = ((1 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
do {
$t9 = $l18;
if ($t9 === 0) { break 3; } elseif ($t9 === 1) { break 1; } else { break 3; }
} while (false);
$t10 = __loadI328U((($l16) ? (($l8 + 120) & 0xFFFFFFFF) : $l15));
$t11 = ($t10 === 46);
if ($t11) { break 2; }
} while (false);
$t12 = F66::run(($l8 + 120) & 0xFFFFFFFF, 1244040);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 2; }
} while (false);
$l12 = $l19;
$t14 = ($l13 < 1);
if ($t14) { continue 2; }
F64::run(($l8 + 120) & 0xFFFFFFFF);
$l12 = $l19;
continue 2;
} while (false);
$l20 = ($l16) ? (($l8 + 120) & 0xFFFFFFFF) : $l15;
if (($addr = $l8 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t15;
if (($addr = $l8 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t16;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l13 === 0);
if ($t17) { break 2; }
do {
do {
$t18 = __loadI64((($l15 + 16) & 0xFFFFFFFF));
$l14 = $t18;
$t19 = __loadI64((($l15 + 8) & 0xFFFFFFFF));
$l16 = (int)(($l14 < -6917529027641081856));
$t20 = ((($l16) ? (((($l14 >> 56) & 255)) & 31) : $t19) !== $l17);
if ($t20) { break 1; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t22 = F21::run(($l16) ? $l15 : $t21, $l20, $l18);
$t23 = ($t22 === 0);
if ($t23) { break 2; }
} while (false);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l15 = ($l15 + 56) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l15 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t24;
if (($addr = $l15 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t25;
if (($addr = $l15 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t26;
if (($addr = $l15 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t27;
F64::run($l15);
if (($addr = $l8 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t28);
if (($addr = $l8 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 8, $t29);
if (($addr = $l8 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15, $t30);
__storeI64($l15 + 48, ((($l21 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? $l12 : $l21);
__storeI64($l15 + 40, ((($l12 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN))) ? $l12 : $l17);
__storeI64($l15 + 32, ((($l14 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : $l14);
__storeI64($l15 + 24, ((($l9 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l9 : $l13);
$l12 = $l19;
continue 2;
} while (false);
$t31 = F74::run(($l8 + 144) & 0xFFFFFFFF, 56, 47610947);
$l15 = $t31;
__storeI64($l15 + 48, $l12);
__storeI64($l15 + 40, $l12);
__storeI64($l15 + 32, $l9);
__storeI64($l15 + 24, $l9);
if (($addr = $l8 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t32);
if (($addr = $l8 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 8, $t33);
if (($addr = $l8 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15, $t34);
$l12 = $l19;
continue 1;
}
} while (false);
do {
if (($addr = $l8 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t35;
$t36 = ($l13 === 0);
if ($t36) { break 1; }
do {
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t37;
$l17 = ((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l3;
$t38 = (($l17 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t38) { break 1; }
F2481::run($l6, __add64(((\is_int($v64 = $l17 - $l14) ? $v64 : __sub64($l17, $l14))), 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t39;
$t40 = (($l17 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t40) { break 2; }
$t41 = F74::run($l6, 24, 47610947);
$l15 = $t41;
__storeI64($l15 + 16, 0);
__storeI64($l15 + 8, 0);
__storeI64($l15, 0);
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
$l12 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$t42 = ($l12 === 0);
if ($t42) { break 1; }
do {
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t43;
$t44 = !(($l17 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t44) { break 1; }
F2481::run($l7, (\is_int($v64 = $l12 - $l17) ? $v64 : __sub64($l12, $l17)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t45;
$t46 = !(($l17 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t46) { break 2; }
$t47 = F74::run($l7, 24, 47610947);
$l15 = $t47;
__storeI64($l15 + 16, 0);
__storeI64($l15 + 8, 0);
__storeI64($l15, 0);
continue 1;
}
} while (false);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t48;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t49;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t50;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t51;
$l10 = (($l8 + 24) & 0xFFFFFFFF) | 4;
$l20 = (($l8 + 48) & 0xFFFFFFFF) | 4;
$l18 = (($l8 + 72) & 0xFFFFFFFF) | 4;
$l16 = (($l8 + 96) & 0xFFFFFFFF) | 4;
if (($addr = $l8 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t52;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t53 = ($l13 === 0);
if ($t53) { break 7; }
$t54 = __loadI64((($l15 + 48) & 0xFFFFFFFF));
$l12 = $t54;
$t55 = __loadI64((($l15 + 32) & 0xFFFFFFFF));
$l11 = $t55;
$t56 = __loadI64((($l15 + 24) & 0xFFFFFFFF));
$l19 = $t56;
do {
$t57 = __loadI64((($l15 + 40) & 0xFFFFFFFF));
$l9 = $t57;
$t58 = !(($l9 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t58) { break 1; }
__storeI64($l16, 0);
__storeI64($l16 + 8, 0);
__storeI32($l16 + 16, 0);
__storeI32($l8 + 96, 1097352);
F191::run($l15, ($l8 + 96) & 0xFFFFFFFF);
F186::run(($l8 + 96) & 0xFFFFFFFF, 1050811, 6, 47610947);
$l23 = ($l9 & 0xFFFFFFFF);
if (($addr = $l8 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t59;
if (($addr = $l8 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t60;
if (($addr = $l8 + 100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t61;
if (($addr = $l8 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t62;
do {
$t63 = ($l21 !== 0);
if ($t63) { break 1; }
__storeI64($l8 + 184, 0);
__storeI64($l8 + 176, $l14);
__storeI32($l8 + 172, 0);
__storeI32($l8 + 168, $l1);
F2482::run(($l8 + 168) & 0xFFFFFFFF, $l14, $l14);
if (($addr = $l8 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t64;
if (($addr = $l8 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t65;
if (($addr = $l8 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t66;
__storeI64($l6 + 16, $l21);
__storeI64($l6 + 8, $l14);
__storeI32($l6 + 4, 0);
__storeI32($l6, $l1);
} while (false);
F2162::run(($l1 + ((($l23 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l25, $l24, $l4, $l9);
} while (false);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$t67 = ($l12 === 0);
if ($t67) { break 3; }
do {
$t68 = !(($l12 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t68) { break 1; }
__storeI64($l18, 0);
__storeI64($l18 + 8, 0);
__storeI32($l18 + 16, 0);
__storeI32($l8 + 72, 1097352);
F191::run($l15, ($l8 + 72) & 0xFFFFFFFF);
F186::run(($l8 + 72) & 0xFFFFFFFF, 1059338, 4, 47610947);
$t69 = !(($l12 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t69) { break 5; }
$l23 = ($l12 & 0xFFFFFFFF);
if (($addr = $l8 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t70;
if (($addr = $l8 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t71;
if (($addr = $l8 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t72;
if (($addr = $l8 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t73;
do {
$t74 = ($l21 !== 0);
if ($t74) { break 1; }
__storeI64($l8 + 184, 0);
__storeI64($l8 + 176, $l14);
__storeI32($l8 + 172, 0);
__storeI32($l8 + 168, $l1);
F2482::run(($l8 + 168) & 0xFFFFFFFF, $l14, $l14);
if (($addr = $l8 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t75;
if (($addr = $l8 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t76;
if (($addr = $l8 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t77;
__storeI64($l6 + 16, $l21);
__storeI64($l6 + 8, $l14);
__storeI32($l6 + 4, 0);
__storeI32($l6, $l1);
} while (false);
F2162::run(($l1 + ((($l23 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l25, $l24, $l9, $l12);
} while (false);
do {
$t78 = !(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t78) { break 1; }
__storeI64($l20, 0);
__storeI64($l20 + 8, 0);
__storeI32($l20 + 16, 0);
__storeI32($l8 + 48, 1097352);
F191::run($l15, ($l8 + 48) & 0xFFFFFFFF);
F186::run(($l8 + 48) & 0xFFFFFFFF, 1050811, 6, 47610947);
$l23 = ($l19 & 0xFFFFFFFF);
if (($addr = $l8 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t79;
if (($addr = $l8 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t80;
if (($addr = $l8 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t81;
if (($addr = $l8 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t82;
do {
$t83 = ($l2 !== 0);
if ($t83) { break 1; }
__storeI64($l8 + 184, 0);
__storeI64($l8 + 176, $l17);
__storeI32($l8 + 172, 0);
__storeI32($l8 + 168, $l22);
F2482::run(($l8 + 168) & 0xFFFFFFFF, $l17, $l17);
if (($addr = $l8 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t84;
if (($addr = $l8 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t85;
if (($addr = $l8 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t86;
__storeI64($l7 + 16, $l2);
__storeI64($l7 + 8, $l17);
__storeI32($l7 + 4, 0);
__storeI32($l7, $l22);
} while (false);
F2162::run(($l22 + ((($l23 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l25, $l24, $l19, $l12);
} while (false);
$l12 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$t87 = ($l12 === 0);
if ($t87) { break 5; }
do {
$t88 = !(($l12 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t88) { break 1; }
__storeI64($l10, 0);
__storeI64($l10 + 8, 0);
__storeI32($l10 + 16, 0);
__storeI32($l8 + 24, 1097352);
F191::run($l15, ($l8 + 24) & 0xFFFFFFFF);
F186::run(($l8 + 24) & 0xFFFFFFFF, 1059338, 4, 47610947);
$t89 = !(($l12 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t89) { break 7; }
$l23 = ($l12 & 0xFFFFFFFF);
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t90;
if (($addr = $l8 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t91;
if (($addr = $l8 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t92;
if (($addr = $l8 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t93;
do {
$t94 = ($l2 !== 0);
if ($t94) { break 1; }
__storeI64($l8 + 184, 0);
__storeI64($l8 + 176, $l17);
__storeI32($l8 + 172, 0);
__storeI32($l8 + 168, $l22);
F2482::run(($l8 + 168) & 0xFFFFFFFF, $l17, $l17);
if (($addr = $l8 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t95;
if (($addr = $l8 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t96;
if (($addr = $l8 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t97;
__storeI64($l7 + 16, $l2);
__storeI64($l7 + 8, $l17);
__storeI32($l7 + 4, 0);
__storeI32($l7, $l22);
} while (false);
F2162::run(($l22 + ((($l23 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l25, $l24, $l19, $l12);
} while (false);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l15 = ($l15 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F45::run(23805473, 131);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(23805473, 192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(23805473, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(23805473, 236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(23805473, 241);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l8 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t98);
if (($addr = $l8 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t99);
if (($addr = $l8 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t100);
$__bloodpdfEngineG0 = ($l8 + 192) & 0xFFFFFFFF;
return;
} while (false);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
continue 1;
}
}
}
