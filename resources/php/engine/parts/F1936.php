<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1936 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 13232) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__fill($__bloodpdfEngineM, ($l6 + 3712) & 0xFFFFFFFF, 0, 56);
__fill($__bloodpdfEngineM, ($l6 + 3608) & 0xFFFFFFFF, 0, 56);
$l7 = ($l0 + 3272) & 0xFFFFFFFF;
if (($addr = $l0 + 3280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t0;
$l9 = ($l8 & 0xFFFFFFFF);
$l10 = ($l9 + 4294967295) & 0xFFFFFFFF;
if (($addr = $l0 + 3272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1;
$l9 = ((((($l9 << (5 & 31)) & 0xFFFFFFFF) + $l11) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
$l12 = $l8;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l12 === 0);
if ($t2) { break 2; }
do {
do {
$t3 = __loadI64((($l9 + 16) & 0xFFFFFFFF));
$l13 = $t3;
$t4 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l14 = (int)(($l13 < -6917529027641081856));
$t5 = ((($l14) ? (((($l13 >> 56) & 255)) & 31) : $t4) !== 8);
if ($t5) { break 1; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = __loadI64((($l14) ? $l9 : $t6));
$t8 = ($t7 === 7310590615319703398);
if ($t8) { break 2; }
} while (false);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l9 = ($l9 + 4294967264) & 0xFFFFFFFF;
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l9 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t9;
$l9 = ($l14 + 1) & 0xFFFFFFFF;
$t10 = (($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) < ($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14));
if ($t10) { break 4; }
do {
if (($addr = $l0 + 3288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 !== 0);
if ($t12) { break 1; }
__storeI64($l6 + 13168, 0);
__storeI64($l6 + 13160, $l8);
__storeI32($l6 + 13156, 0);
__storeI32($l6 + 13152, $l11);
F1400::run(($l6 + 13152) & 0xFFFFFFFF, $l8, $l8, 3114795723);
if (($addr = $l6 + 13152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t13;
if (($addr = $l6 + 13160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t14;
if (($addr = $l6 + 13168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3288, $t15);
__storeI64($l0 + 3280, $l12);
__storeI32($l0 + 3276, 0);
__storeI32($l0 + 3272, $l11);
} while (false);
__storeI32((((($l11 + (($l10 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF), $l9);
$l10 = ((($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) > __s32(1))) ? $l9 : 1;
break 2;
} while (false);
if (($addr = $l0 + 3628) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t16 + 1) & 0xFFFFFFFF;
$t17 = ($l9 === 0);
if ($t17) { break 2; }
__storeI32($l0 + 3628, $l9);
__storeI32($l6 + 13180, 0);
__storeI32($l6 + 13176, $l9);
__storeI64($l6 + 13168, 0);
__storeI64($l6 + 13160, 8);
__storeI32($l6 + 13156, 0);
__storeI32($l6 + 13152, 1057682);
F1723::run($l7, ($l6 + 13152) & 0xFFFFFFFF);
if (($addr = $l0 + 3628) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t18;
} while (false);
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = !(($l3 ^ \PHP_INT_MIN) < ($t19 ^ \PHP_INT_MIN));
if ($t20) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l6 + 10024) & 0xFFFFFFFF, ($t21 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l6 + 10024) & 0xFFFFFFFF);
if (($addr = $l6 + 13141) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t22;
if (($addr = $l6 + 13140) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t23;
F545::run(($l6 + 88) & 0xFFFFFFFF, ($l0 + 1128) & 0xFFFFFFFF, $l2);
F545::run(($l6 + 72) & 0xFFFFFFFF, ($l0 + 1256) & 0xFFFFFFFF, $l2);
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t25;
$l9 = ((($l12 & 255) === 0)) ? $l4 : ((((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF));
$t26 = !(($l9 ^ \PHP_INT_MIN) < ($t24 ^ \PHP_INT_MIN));
if ($t26) { break 1; }
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t27;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l6 + 6896) & 0xFFFFFFFF, ($t28 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l6 + 6896) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = ((($l12 & 255) === 0)) ? $l3 : ((((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF));
$t30 = !(($l16 ^ \PHP_INT_MIN) < ($t29 ^ \PHP_INT_MIN));
if ($t30) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l6 + 3768) & 0xFFFFFFFF, ($t31 + ((($l16 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l6 + 3768) & 0xFFFFFFFF);
if (($addr = $l6 + 9040) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 9048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t33;
F1937::run(($l6 + 3712) & 0xFFFFFFFF, $l0, (($l12 === 0)) ? 1298688 : $t32, $l12, $l2);
F865::run(($l6 + 6896) & 0xFFFFFFFF);
if (($addr = $l6 + 3720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t34;
__storeI64($l6 + 3720, 0);
__storeI64($l6 + 3688, $l12);
if (($addr = $l6 + 3728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t35;
__storeI64($l6 + 3728, 0);
__storeI64($l6 + 3696, $l12);
if (($addr = $l6 + 3736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t36;
__storeI64($l6 + 3736, 0);
__storeI64($l6 + 3704, $l12);
if (($addr = $l6 + 3744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 3664, $t37);
if (($addr = $l6 + 3752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 3672, $t38);
if (($addr = $l6 + 3760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 3680, $t39);
__storeI64($l6 + 3752, 0);
__storeI64($l6 + 3760, 0);
__storeI64($l6 + 3744, 0);
if (($addr = $l6 + 3713) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t40;
if (($addr = $l6 + 3712) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t41;
if (($addr = $l6 + 5912) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 5920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t43;
F1937::run(($l6 + 3608) & 0xFFFFFFFF, $l0, (($l12 === 0)) ? 1298688 : $t42, $l12, $l2);
F865::run(($l6 + 3768) & 0xFFFFFFFF);
if (($addr = $l6 + 3616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t44;
__storeI64($l6 + 3616, 0);
__storeI64($l6 + 3584, $l12);
if (($addr = $l6 + 3624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t45;
__storeI64($l6 + 3624, 0);
__storeI64($l6 + 3592, $l12);
if (($addr = $l6 + 3632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t46;
__storeI64($l6 + 3632, 0);
__storeI64($l6 + 3600, $l12);
if (($addr = $l6 + 3640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 3560, $t47);
if (($addr = $l6 + 3648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 3568, $t48);
if (($addr = $l6 + 3656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 3576, $t49);
__storeI64($l6 + 3648, 0);
__storeI64($l6 + 3656, 0);
__storeI64($l6 + 3640, 0);
do {
if (($addr = $l0 + 3624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t50;
if (($addr = $l0 + 3448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t51;
$l18 = ($l17 & 0xFFFFFFFF);
$l11 = ($l9 + $l18) & 0xFFFFFFFF;
$t52 = ($l11 < $l9);
if ($t52) { break 1; }
if (($addr = $l6 + 3609) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t53;
if (($addr = $l6 + 3608) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t54;
F632::run(($l6 + 104) & 0xFFFFFFFF, 0, $l3);
__storeI328($l6 + 321, $l14);
__storeI328($l6 + 320, $l15);
__storeI32($l6 + 308, $l10);
__storeI32($l6 + 304, $l11);
__storeI328($l6 + 323, $l9);
__storeI328($l6 + 322, $l4);
__storeI64($l6 + 312, -1);
if (($addr = $l6 + 3688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 208, $t55);
if (($addr = $l6 + 3696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 216, $t56);
if (($addr = $l6 + 3704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 224, $t57);
if (($addr = $l6 + 3664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 232, $t58);
if (($addr = $l6 + 3672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 240, $t59);
if (($addr = $l6 + 3680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 248, $t60);
__storeI328($l6 + 325, $l19);
__storeI328($l6 + 324, $l7);
if (($addr = $l6 + 3600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 272, $t61);
if (($addr = $l6 + 3592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 264, $t62);
if (($addr = $l6 + 3584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 256, $t63);
if (($addr = $l6 + 3560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 280, $t64);
if (($addr = $l6 + 3568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 288, $t65);
if (($addr = $l6 + 3576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 296, $t66);
$t67 = F68::run(($l0 + 3440) & 0xFFFFFFFF, 224, 2081889827);
__copy($__bloodpdfEngineM, $t67, ($l6 + 104) & 0xFFFFFFFF, 224);
__copy($__bloodpdfEngineM, ($l6 + 432) & 0xFFFFFFFF, ($l6 + 10024) & 0xFFFFFFFF, 3128);
F135::run(($l6 + 432) & 0xFFFFFFFF);
F865::run(($l6 + 10024) & 0xFFFFFFFF);
__storeI328($l6 + 3519, 0);
__storeI328($l6 + 3547, 0);
do {
if (($addr = $l6 + 3467) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t68 = \ord($__bloodpdfEngineM[$addr]);
$t69 = ($t68 !== 2);
if ($t69) { break 1; }
__storeI328($l6 + 3467, 0);
} while (false);
$t70 = F139::run($l0, ($l6 + 432) & 0xFFFFFFFF);
$l10 = $t70;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t71;
$l20 = $l2;
$t72 = !(($l20 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t72) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t73;
do {
if (($addr = $l0 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t75 = ($t74 !== 0);
if ($t75) { break 1; }
__storeI64($l6 + 13168, 0);
__storeI64($l6 + 13160, $l12);
__storeI32($l6 + 13156, 0);
__storeI32($l6 + 13152, $l9);
F527::run(($l6 + 13152) & 0xFFFFFFFF, $l12, $l12, 2081889827);
if (($addr = $l6 + 13152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t76;
if (($addr = $l6 + 13160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t77;
if (($addr = $l6 + 13168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1432, $t78);
__storeI64($l0 + 1424, $l12);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
$l9 = 4294967295;
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t79;
$t80 = !(($l20 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t80) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t82 = __loadI32((((($t81 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l9 = $t82;
} while (false);
$l4 = ($l0 + 1472) & 0xFFFFFFFF;
$l7 = 4294967295;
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
$t83 = ($l9 === 4294967295);
if ($t83) { break 1; }
$l12 = $l9;
$t84 = !(($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t84) { break 5; }
do {
do {
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = (($l9 * 28) & 0xFFFFFFFF);
$t86 = __loadI328U((((($t85 + $l14) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t87 = ($t86 + 4294967295) & 0xFFFFFFFF;
if ($t87 === 0) { break 2; } elseif ($t87 === 1) { break 1; } else { break 13; }
} while (false);
F471::run(($l6 + 24) & 0xFFFFFFFF, $l4, $l9);
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 13168, $t88);
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 13160, $t89);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 13152, $t90);
F65::run($l6, ($l6 + 13152) & 0xFFFFFFFF);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t91;
__storeI64($l6 + 13224, $l13);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t92;
__storeI64($l6 + 13216, $l8);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 13208, $t93);
do {
if (($addr = $l6 + 13168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t95 = ($t94 < 1);
if ($t95) { break 1; }
F64::run(($l6 + 13152) & 0xFFFFFFFF);
} while (false);
$l8 = (($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l8;
do {
$t96 = ($l13 < 1);
if ($t96) { break 1; }
F64::run(($l6 + 13208) & 0xFFFFFFFF);
} while (false);
$t97 = ($l8 === 0);
if ($t97) { break 12; }
break 4;
} while (false);
F873::run(($l6 + 48) & 0xFFFFFFFF, $l4, $l9);
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t98;
__storeI64($l6 + 13200, $l13);
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 13192, $t99);
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 13184, $t100);
$t101 = F1353::run(($l6 + 13184) & 0xFFFFFFFF);
$l10 = $t101;
do {
$t102 = ($l13 < 1);
if ($t102) { break 1; }
F64::run(($l6 + 13184) & 0xFFFFFFFF);
} while (false);
$t103 = $l10 & 1;
if ($t103) { break 11; }
$l10 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t105 = !(($l12 ^ \PHP_INT_MIN) < ($t104 ^ \PHP_INT_MIN));
if ($t105) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t107 = __loadI32((($t106 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t107;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t109 = !(($l10 ^ \PHP_INT_MIN) < ($t108 ^ \PHP_INT_MIN));
if ($t109) { break 6; }
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t111 = __loadI328U((((($t110 + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$l10 = $t111;
$t112 = ($l10 + 4294967278) & 0xFFFFFFFF;
if ($t112 === 0) { break 11; } elseif ($t112 === 1) { break 4; } elseif ($t112 === 2) { break 1; } else { break 3; }
} while (false);
$l9 = 4294967295;
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t113;
$t114 = !(($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t114) { continue 12; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t116 = __loadI32((((($t115 + $l14) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l9 = $t116;
continue 12;
} while (false);
$l9 = (($l7 === 4294967295)) ? $l2 : $l7;
break 3;
} while (false);
$t117 = ($l10 < 2);
if ($t117) { break 8; }
} while (false);
$l9 = $l2;
} while (false);
if (($addr = $l0 + 3668) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t118 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t118;
__storeI328($l0 + 3668, 1);
if (($addr = $l0 + 3648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t119;
__storeI32($l0 + 3648, $l11);
if (($addr = $l0 + 3644) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t120;
__storeI32($l0 + 3644, $l16);
if (($addr = $l0 + 3640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t121;
__storeI32($l0 + 3640, $l2);
if (($addr = $l0 + 3632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t122;
__storeI32($l0 + 3632, $l9);
$l21 = 1.0;
$l22 = 1.0;
do {
if (($addr = $l0 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t123 - $t124;
$t125 = ($l23 < (1.0));
if ($t125) { break 1; }
$l22 = 1.0;
$t126 = ($l23 != $l23);
if ($t126) { break 1; }
$l22 = $l23;
$t127 = ($l23 != (1.0));
if ($t127) { break 1; }
$l22 = 1.0;
} while (false);
do {
if (($addr = $l0 + 3048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t128;
$t129 = ($l23 < (1.0));
if ($t129) { break 1; }
$t130 = ($l23 != $l23);
if ($t130) { break 1; }
$l21 = $l23;
$t131 = ($l23 != (1.0));
if ($t131) { break 1; }
$l21 = 1.0;
} while (false);
F317::run(($l6 + 328) & 0xFFFFFFFF, $l0, $l1, $l2, $l22, $l21, $l5, 0, 0.0);
if (($addr = $l6 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t132;
do {
do {
if (($addr = $l6 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t133;
$t134 = ((\abs($l23)) > (0.001));
if ($t134) { break 1; }
$t135 = (((int)(((\abs($l22)) > (0.001)))) === 0);
if ($t135) { break 2; }
} while (false);
F112::run($l0, ($l6 + 328) & 0xFFFFFFFF, -$l23, -$l22);
} while (false);
do {
$t136 = (($l15 & 255) === 0);
if ($t136) { break 1; }
$l15 = ($l0 + 2000) & 0xFFFFFFFF;
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t138;
$t139 = F1938::run(($l6 + 328) & 0xFFFFFFFF, $l15, (($l12 === 0)) ? 1298688 : $t137, $l12, 0);
$l22 = $t139;
$t140 = (((int)(($l22 > (0.0)))) === 0);
if ($t140) { break 1; }
if (($addr = $l0 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t142;
$t143 = !(($l9 ^ \PHP_INT_MIN) < ($t141 ^ \PHP_INT_MIN));
if ($t143) { break 4; }
if (($addr = $l0 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t144 + ((($l9 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t147;
if (($addr = $l9 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t148;
$l22 = $t145 + (($t146 + ($l22 + $l23)) + $l21);
if (($addr = $l6 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t150 = (((int)(($l22 < $t149))) === 0);
if ($t150) { break 1; }
if (($addr = $l6 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t151;
do {
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t153;
$t154 = F1939::run(($l6 + 328) & 0xFFFFFFFF, $l15, ($l0 + 1752) & 0xFFFFFFFF, (($l12 === 0)) ? 1298688 : $t152, $l12, 0);
$l25 = $t154;
$t155 = (((int)(($l25 < (1000000000000000.0)))) === 0);
if ($t155) { break 1; }
$l23 = $l23 + ($l21 + $l24);
$t156 = (((int)(($l25 > ($l23 + (0.01))))) === 0);
if ($t156) { break 1; }
F529::run($l0, ($l6 + 328) & 0xFFFFFFFF, $l23 - $l25);
} while (false);
__storeF64($l6 + 344, $l22);
} while (false);
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t157;
$t158 = !(($l20 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t158) { break 4; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t159;
do {
if (($addr = $l0 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t161 = ($t160 !== 0);
if ($t161) { break 1; }
__storeI64($l6 + 13168, 0);
__storeI64($l6 + 13160, $l12);
__storeI32($l6 + 13156, 0);
__storeI32($l6 + 13152, $l9);
F527::run(($l6 + 13152) & 0xFFFFFFFF, $l12, $l12, 2081889827);
if (($addr = $l6 + 13152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t162;
if (($addr = $l6 + 13160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t163;
if (($addr = $l6 + 13168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1432, $t164);
__storeI64($l0 + 1424, $l12);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
__storeI32($l0 + 3648, $l14);
__storeI32($l0 + 3644, $l4);
__storeI32($l0 + 3640, $l7);
__storeI32($l0 + 3632, $l16);
__storeI328($l0 + 3668, $l10);
if (($addr = $l0 + 3448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t165;
$t166 = !(($l17 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t166) { break 5; }
if (($addr = $l0 + 3440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t167;
do {
if (($addr = $l0 + 3456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t169 = ($t168 !== 0);
if ($t169) { break 1; }
__storeI64($l6 + 13168, 0);
__storeI64($l6 + 13160, $l12);
__storeI32($l6 + 13156, 0);
__storeI32($l6 + 13152, $l9);
F130::run(($l6 + 13152) & 0xFFFFFFFF, $l12, $l12, 2081889827);
if (($addr = $l6 + 13152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t170;
if (($addr = $l6 + 13160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t171;
if (($addr = $l6 + 13168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3456, $t172);
__storeI64($l0 + 3448, $l12);
__storeI32($l0 + 3444, 0);
__storeI32($l0 + 3440, $l9);
} while (false);
$l9 = ($l9 + ((($l18 * 224) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t173 = __loadI32((($l9 + 32) & 0xFFFFFFFF));
$t174 = __loadI64((($l9 + 40) & 0xFFFFFFFF));
$t175 = __loadI64((($l9 + 48) & 0xFFFFFFFF));
F473::run($t173, $t174, $t175);
__copy($__bloodpdfEngineM, $l9, ($l6 + 328) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l6 + 13232) & 0xFFFFFFFF;
$s0 = $l11;
return $s0;
} while (false);
F48::run(496522081, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(496522081, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1040944913, 254);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1040944913, 334);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1040944913, 361);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = (($l7 === 4294967295)) ? $l9 : $l7;
} while (false);
$l9 = 4294967295;
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t176;
$t177 = !(($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t177) { continue 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t179 = __loadI32((((($t178 + $l14) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l9 = $t179;
continue 1;
}
} while (false);
F48::run(1040944913, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1040944913, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1040944913, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1040944913, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1040944913, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1557397861, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1557397861, 29);
throw new \RuntimeException('wasm trap: unreachable');
}
}
