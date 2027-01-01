<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2273 {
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
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l2 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
do {
do {
if (($addr = $l0 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$t1 = ($l3 === 0);
if ($t1) { break 1; }
if (($addr = $l0 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
do {
if (($addr = $l0 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 !== 0);
if ($t4) { break 1; }
__storeI64($l2 + 136, 0);
__storeI64($l2 + 128, $l3);
__storeI32($l2 + 124, 0);
__storeI32($l2 + 120, $l4);
F749::run(($l2 + 120) & 0xFFFFFFFF, $l3, $l3, 148654141);
if (($addr = $l2 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t6;
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2872, $t7);
__storeI64($l0 + 2864, $l3);
__storeI32($l0 + 2860, 0);
__storeI32($l0 + 2856, $l4);
} while (false);
if (($addr = $l4 + 2794) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
if (($addr = $l4 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t10;
$l5 = (\is_int($v64 = $l3 - $l1) ? $v64 : __sub64($l3, $l1));
$l3 = ((($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l6 = ($l4 + 1616) & 0xFFFFFFFF;
$l7 = ($l4 + 1592) & 0xFFFFFFFF;
$l8 = ($l4 + 1560) & 0xFFFFFFFF;
$l9 = ($l4 + 1512) & 0xFFFFFFFF;
$l10 = ($l4 + 976) & 0xFFFFFFFF;
$l0 = (((($l1 * 28) & 0xFFFFFFFF)) + 26) & 0xFFFFFFFF;
$l11 = ((($l2 + 120) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l12 = (($l2 + 72) & 0xFFFFFFFF) | 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l3 === 0);
if ($t11) { break 2; }
do {
if (($addr = $l4 + 1120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t13 = __loadI328U((($t12 + $l0) & 0xFFFFFFFF));
$t14 = ($t13 !== 1);
if ($t14) { break 1; }
F666::run(($l2 + 120) & 0xFFFFFFFF, $l10, $l1, 1234920);
if (($addr = $l2 + 120) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 168, $t17);
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 160, $t18);
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 152, $t19);
F65::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 152) & 0xFFFFFFFF);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t20;
__storeI64($l2 + 112, $l5);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t21;
__storeI64($l2 + 104, $l13);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 96, $t22);
do {
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = ($t23 < 1);
if ($t24) { break 1; }
F64::run(($l2 + 152) & 0xFFFFFFFF);
} while (false);
do {
$t25 = (((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l13) === 0);
if ($t25) { break 1; }
__storeI64($l12, 0);
__storeI64($l12 + 8, 0);
__storeI32($l12 + 16, 0);
__storeI32($l2 + 72, 1097352);
F470::run($l10, $l1, ($l2 + 72) & 0xFFFFFFFF, 0);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t26;
__storeI64($l2 + 64, $l13);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 56, $t27);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 48, $t28);
do {
do {
$t29 = ($l13 > 0);
if ($t29) { break 1; }
$t30 = ($l13 !== -5764607523034234880);
if ($t30) { break 2; }
} while (false);
F73::run(($l2 + 48) & 0xFFFFFFFF);
} while (false);
do {
$t31 = ($l5 < 1);
if ($t31) { break 1; }
F64::run(($l2 + 96) & 0xFFFFFFFF);
} while (false);
F65::run($l2, ($l2 + 72) & 0xFFFFFFFF);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t32;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t33;
if (($addr = $l2 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t34;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t35;
do {
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 < 1);
if ($t37) { break 1; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t38;
if (($addr = $l2 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t39;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t40;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t41;
__storeI64($l2 + 192, $l20);
__storeI64($l2 + 184, $l13);
__storeI32($l2 + 180, $l19);
__storeI32($l2 + 176, $l18);
$t42 = F833::run(($l2 + 176) & 0xFFFFFFFF);
$l5 = __rotl64((__mul64($t42, -3372029247567499371)), 32);
do {
if (($addr = $l4 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t43;
$t44 = (($l21 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t44) { break 1; }
if (($addr = $l4 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t45;
$t46 = ($l22 < 1);
if ($t46) { break 1; }
do {
$l23 = ((($l5 >> 25) & 549755813887)) & 127;
$l24 = ($l23 & 0xFFFFFFFF);
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t47;
$l26 = ((\is_int($v64 = $l21 + -2) ? $v64 : __add64($l21, -2))) & $l5;
$l27 = ($l25 + (((((((\is_int($v64 = $l21 + 4294967294) ? $v64 : __add64($l21, 4294967294))) & $l26) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l27) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t48;
$l29 = ($l28 & 0xFFFFFFFF);
$l30 = $l29 & 255;
$l31 = ($l29 & 65280) >> (8 & 31);
$l32 = $l29 >> (24 & 31);
$l33 = ($l29 >> (16 & 31)) & 255;
$l29 = (((($l28 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l34 = $l29 & 255;
$l35 = ($l29 & 65280) >> (8 & 31);
$l36 = (((($l28 >> 56) & 255)) & 0xFFFFFFFF);
$l37 = ((((($l28 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$t49 = __loadI64((($l27 + 8) & 0xFFFFFFFF));
$l28 = $t49;
$l29 = (((($l28 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l27 = $l29 & 255;
$l38 = ($l29 & 65280) >> (8 & 31);
$l39 = (((($l28 >> 56) & 255)) & 0xFFFFFFFF);
$l40 = ((((($l28 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$l29 = ($l28 & 0xFFFFFFFF);
$l41 = $l29 & 255;
$l42 = ($l29 & 65280) >> (8 & 31);
$l43 = $l29 >> (24 & 31);
$l29 = ($l29 >> (16 & 31)) & 255;
$l24 = ((((((int)(($l24 === $l30))) | ((((int)(($l24 === $l31))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l24 === $l32))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === $l33))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l24 === $l34))) | ((((int)(($l24 === $l35))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l24 === $l36))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === $l37))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l24 === $l27))) | ((((int)(($l24 === $l38))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l24 === $l39))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === $l40))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l24 === $l41))) | ((((int)(($l24 === $l42))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l24 === $l43))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === $l29))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
$t50 = ($l24 === 0);
if ($t50) { break 1; }
$t51 = $l24 & (($l24 + 4294967295) & 0xFFFFFFFF);
if ($t51) { break 2; }
$l28 = ($l26 << (3 & 63)) | ((__ctz32($l24)));
if (($addr = $l4 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t53 = !(($l28 ^ \PHP_INT_MIN) < ($t52 ^ \PHP_INT_MIN));
if ($t53) { break 8; }
if (($addr = $l4 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t56 = __loadI32((($t55 + (((($l28 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l24 = $t56;
$l28 = $l24;
$t57 = !(($l28 ^ \PHP_INT_MIN) < ($t54 ^ \PHP_INT_MIN));
if ($t57) { break 7; }
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t59 = __loadI32((($t58 + (($l24 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t60 = ($t59 !== (($l5 & 0xFFFFFFFF)));
if ($t60) { break 1; }
$t61 = F2296::run($l9, $l18, $l19, $l13, $l20, $l17, $l16, $l15, $l14, $l5, $l28);
break 4;
} while (false);
$l24 = (((((int)(($l30 === 128))) | ((((int)(($l31 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l32 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l33 === 128))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l34 === 128))) | ((((int)(($l35 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l36 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l37 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l27 === 128))) | ((((int)(($l38 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l39 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l40 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l41 === 128))) | ((((int)(($l42 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l43 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l29 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$t62 = (($l24 & 65535) === 0);
if ($t62) { break 1; }
__storeI64($l4 + 1584, (\is_int($v64 = $l22 + -1) ? $v64 : __add64($l22, -1)));
$l28 = ($l26 << (3 & 63)) | ((__ctz32($l24)));
$l22 = (($l28 >> 3) & 2305843009213693951);
$t63 = !(($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t63) { break 8; }
if (($addr = $l4 + 1600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t64;
$l24 = ((($l22 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t65 = __loadI64((($l25 + $l24) & 0xFFFFFFFF));
$l22 = $t65 ^ (($l23 | 128) << (($l28 << (3 & 63)) & 63));
do {
if (($addr = $l4 + 1528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t67 = ($t66 !== 0);
if ($t67) { break 1; }
__storeI64($l2 + 216, 0);
__storeI64($l2 + 208, $l21);
__storeI32($l2 + 204, 0);
__storeI32($l2 + 200, $l25);
F534::run(($l2 + 200) & 0xFFFFFFFF, $l21, $l21, 543884325);
if (($addr = $l2 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t68;
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t69;
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1528, $t70);
__storeI64($l4 + 1520, $l21);
__storeI32($l4 + 1516, 0);
__storeI32($l4 + 1512, $l25);
} while (false);
__storeI64((($l25 + $l24) & 0xFFFFFFFF), $l22);
if (($addr = $l4 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t71;
$t72 = !(($l28 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t72) { break 9; }
if (($addr = $l4 + 1536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t73;
do {
if (($addr = $l4 + 1552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t75 = ($t74 !== 0);
if ($t75) { break 1; }
__storeI64($l2 + 216, 0);
__storeI64($l2 + 208, $l21);
__storeI32($l2 + 204, 0);
__storeI32($l2 + 200, $l24);
F527::run(($l2 + 200) & 0xFFFFFFFF, $l21, $l21, 543884325);
if (($addr = $l2 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t76;
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t77;
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1552, $t78);
__storeI64($l4 + 1544, $l21);
__storeI32($l4 + 1540, 0);
__storeI32($l4 + 1536, $l24);
} while (false);
__storeI6432((($l24 + (((($l28 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l26);
$t79 = F74::run($l8, 4, 543884325);
__storeI6432($t79, $l5);
$t80 = F74::run($l7, 24, 543884325);
$l24 = $t80;
__storeI64($l24 + 16, $l20);
__storeI64($l24 + 8, $l13);
__storeI32($l24 + 4, $l19);
__storeI32($l24, $l18);
$t81 = F74::run($l6, 24, 543884325);
$l24 = $t81;
__storeI64($l24 + 16, $l14);
__storeI64($l24 + 8, $l15);
__storeI32($l24 + 4, $l16);
__storeI32($l24, $l17);
break 3;
} while (false);
$t82 = F2296::run($l9, $l18, $l19, $l13, $l20, $l17, $l16, $l15, $l14, $l5, -1);
break 2;
} while (false);
$t83 = ($l5 < 1);
if ($t83) { break 1; }
F64::run(($l2 + 96) & 0xFFFFFFFF);
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l0 = ($l0 + 28) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 224) & 0xFFFFFFFF;
return;
} while (false);
F48::run(685772678, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(685772678, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(271942162, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(271942162, 42);
throw new \RuntimeException('wasm trap: unreachable');
}
}
