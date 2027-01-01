<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F238 {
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
$l2 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = 0;
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 2);
if ($t1) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t2;
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
__storeI64($l2 + 192, 0);
do {
do {
do {
do {
do {
do {
$t5 = ($l1 + 8) & 0xFFFFFFFF;
$l1 = (int)(($l4 < -6917529027641081856));
$l5 = ($l1) ? $t5 : $l5;
$l6 = ($l1) ? (((($l4 >> 56) & 255)) & 31) : $l3;
$t6 = F2605::run($l5, $l6, 0);
$l7 = $t6;
$t7 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
$l8 = ($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t8;
$l4 = __add64($l7, (((int)(($l9 === 45)))));
$t9 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
$t10 = __loadI328U((($l5 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = ($t10 + 4294967248) & 0xFFFFFFFF;
$l10 = $l1 & 255;
$t11 = ($l10 > 9);
if ($t11) { break 1; }
__storeI64($l2 + 280, $l1 & 255);
do {
do {
$t12 = ($l10 === 0);
if ($t12) { break 1; }
$t13 = F2606::run($l5, $l6, $l4, ($l2 + 280) & 0xFFFFFFFF);
$l3 = $t13;
break 2;
} while (false);
$l3 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
} while (false);
$l11 = 0;
do {
$t14 = !(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
$t15 = __loadI328U((($l5 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t16 = ($t15 !== 46);
if ($t16) { break 1; }
$l11 = (\is_int($v64 = $l3 - $l4) ? $v64 : __sub64($l3, $l4));
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t17;
do {
do {
do {
do {
$l13 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$t18 = !(($l13 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
$t19 = __ltu64(((\is_int($v64 = $l6 - $l13) ? $v64 : __sub64($l6, $l13))), 16);
if ($t19) { break 1; }
$l4 = 0;
$l1 = ($l5 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$l10 = ($t20 + 4294967248) & 0xFFFFFFFF;
if (($addr = $l1 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$l14 = ($t21 + 4294967248) & 0xFFFFFFFF;
if (($addr = $l1 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$l15 = ($t22 + 4294967248) & 0xFFFFFFFF;
if (($addr = $l1 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$l16 = ($t23 + 4294967248) & 0xFFFFFFFF;
if (($addr = $l1 + 4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l17 = ($t24 + 4294967248) & 0xFFFFFFFF;
if (($addr = $l1 + 5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$l18 = ($t25 + 4294967248) & 0xFFFFFFFF;
if (($addr = $l1 + 7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$l19 = ($t26 + 4294967248) & 0xFFFFFFFF;
if (($addr = $l1 + 6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$l20 = ($t27 + 4294967248) & 0xFFFFFFFF;
if (($addr = $l1 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$l21 = ($t28 + 4294967248) & 0xFFFFFFFF;
if (($addr = $l1 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$l22 = ($t29 + 4294967248) & 0xFFFFFFFF;
if (($addr = $l1 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$l23 = ($t30 + 4294967248) & 0xFFFFFFFF;
if (($addr = $l1 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$l24 = ($t31 + 4294967248) & 0xFFFFFFFF;
if (($addr = $l1 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
$l25 = ($t32 + 4294967248) & 0xFFFFFFFF;
if (($addr = $l1 + 9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$l26 = ($t33 + 4294967248) & 0xFFFFFFFF;
if (($addr = $l1 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t34 = \ord($__bloodpdfEngineM[$addr]);
$l27 = ($t34 + 4294967248) & 0xFFFFFFFF;
if (($addr = $l1 + 10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
$l28 = ($t35 + 4294967248) & 0xFFFFFFFF;
$l1 = __ctz32(((((((((int)((($l10 & 255) > 9))) | ((((int)((($l14 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l15 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l16 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((($l17 & 255) > 9))) | ((((int)((($l18 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l19 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l20 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((($l21 & 255) > 9))) | ((((int)((($l22 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l23 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l24 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((($l25 & 255) > 9))) | ((((int)((($l26 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l27 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l28 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535) | 65536));
$t36 = $l1;
if ($t36) { break 2; }
break 3;
} while (false);
F2607::run(($l2 + 24) & 0xFFFFFFFF, $l5, $l6, $l13, $l11, $l12);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t37;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t38;
break 3;
} while (false);
$l29 = 0;
$l30 = $l1;
$t39 = __ltu64(19, ((\is_int($v64 = $l11 + $l30) ? $v64 : __add64($l11, $l30))));
if ($t39) { break 2; }
$t40 = __loadI64((((($l1 << (3 & 31)) & 0xFFFFFFFF) + 1266432) & 0xFFFFFFFF));
$t41 = __loadI328U((($l1 + 1288096) & 0xFFFFFFFF));
$l31 = $t41;
$t42 = __loadI328U((($l1 + 1288097) & 0xFFFFFFFF));
$t43 = (((((((((((((((($l31) ? 0 : $l10) | ((($l31 === 1)) ? $l14 : 0)) | ((($l31 === 2)) ? $l16 : 0)) | ((($l31 === 3)) ? $l15 : 0)) | ((($l31 === 4)) ? $l17 : 0)) | ((($l31 === 5)) ? $l18 : 0)) | ((($l31 === 6)) ? $l20 : 0)) | ((($l31 === 7)) ? $l19 : 0)) | ((($l31 === 8)) ? $l25 : 0)) | ((($l31 === 9)) ? $l26 : 0)) | ((($l31 === 10)) ? $l28 : 0)) | ((($l31 === 11)) ? $l27 : 0)) | ((($l31 === 12)) ? $l21 : 0)) | ((($l31 === 13)) ? $l22 : 0)) | ((($l31 === 14)) ? $l24 : 0)) | ((($l31 === 15)) ? $l23 : 0);
$l31 = $t42;
$t44 = __loadI328U((($l1 + 1288098) & 0xFFFFFFFF));
$t45 = (((((((((((((((($l31) ? 0 : $l10) | ((($l31 === 1)) ? $l14 : 0)) | ((($l31 === 2)) ? $l16 : 0)) | ((($l31 === 3)) ? $l15 : 0)) | ((($l31 === 4)) ? $l17 : 0)) | ((($l31 === 5)) ? $l18 : 0)) | ((($l31 === 6)) ? $l20 : 0)) | ((($l31 === 7)) ? $l19 : 0)) | ((($l31 === 8)) ? $l25 : 0)) | ((($l31 === 9)) ? $l26 : 0)) | ((($l31 === 10)) ? $l28 : 0)) | ((($l31 === 11)) ? $l27 : 0)) | ((($l31 === 12)) ? $l21 : 0)) | ((($l31 === 13)) ? $l22 : 0)) | ((($l31 === 14)) ? $l24 : 0)) | ((($l31 === 15)) ? $l23 : 0);
$l31 = $t44;
$t46 = __loadI328U((($l1 + 1288099) & 0xFFFFFFFF));
$t47 = (((((((((((((((($l31) ? 0 : $l10) | ((($l31 === 1)) ? $l14 : 0)) | ((($l31 === 2)) ? $l16 : 0)) | ((($l31 === 3)) ? $l15 : 0)) | ((($l31 === 4)) ? $l17 : 0)) | ((($l31 === 5)) ? $l18 : 0)) | ((($l31 === 6)) ? $l20 : 0)) | ((($l31 === 7)) ? $l19 : 0)) | ((($l31 === 8)) ? $l25 : 0)) | ((($l31 === 9)) ? $l26 : 0)) | ((($l31 === 10)) ? $l28 : 0)) | ((($l31 === 11)) ? $l27 : 0)) | ((($l31 === 12)) ? $l21 : 0)) | ((($l31 === 13)) ? $l22 : 0)) | ((($l31 === 14)) ? $l24 : 0)) | ((($l31 === 15)) ? $l23 : 0);
$l31 = $t46;
$t48 = __loadI328U((($l1 + 1288100) & 0xFFFFFFFF));
$t49 = (((((((((((((((($l31) ? 0 : $l10) | ((($l31 === 1)) ? $l14 : 0)) | ((($l31 === 2)) ? $l16 : 0)) | ((($l31 === 3)) ? $l15 : 0)) | ((($l31 === 4)) ? $l17 : 0)) | ((($l31 === 5)) ? $l18 : 0)) | ((($l31 === 6)) ? $l20 : 0)) | ((($l31 === 7)) ? $l19 : 0)) | ((($l31 === 8)) ? $l25 : 0)) | ((($l31 === 9)) ? $l26 : 0)) | ((($l31 === 10)) ? $l28 : 0)) | ((($l31 === 11)) ? $l27 : 0)) | ((($l31 === 12)) ? $l21 : 0)) | ((($l31 === 13)) ? $l22 : 0)) | ((($l31 === 14)) ? $l24 : 0)) | ((($l31 === 15)) ? $l23 : 0);
$l31 = $t48;
$t50 = __loadI328U((($l1 + 1288101) & 0xFFFFFFFF));
$t51 = (((((((((((((((($l31) ? 0 : $l10) | ((($l31 === 1)) ? $l14 : 0)) | ((($l31 === 2)) ? $l16 : 0)) | ((($l31 === 3)) ? $l15 : 0)) | ((($l31 === 4)) ? $l17 : 0)) | ((($l31 === 5)) ? $l18 : 0)) | ((($l31 === 6)) ? $l20 : 0)) | ((($l31 === 7)) ? $l19 : 0)) | ((($l31 === 8)) ? $l25 : 0)) | ((($l31 === 9)) ? $l26 : 0)) | ((($l31 === 10)) ? $l28 : 0)) | ((($l31 === 11)) ? $l27 : 0)) | ((($l31 === 12)) ? $l21 : 0)) | ((($l31 === 13)) ? $l22 : 0)) | ((($l31 === 14)) ? $l24 : 0)) | ((($l31 === 15)) ? $l23 : 0);
$l31 = $t50;
$t52 = __loadI328U((($l1 + 1288102) & 0xFFFFFFFF));
$t53 = (((((((((((((((($l31) ? 0 : $l10) | ((($l31 === 1)) ? $l14 : 0)) | ((($l31 === 2)) ? $l16 : 0)) | ((($l31 === 3)) ? $l15 : 0)) | ((($l31 === 4)) ? $l17 : 0)) | ((($l31 === 5)) ? $l18 : 0)) | ((($l31 === 6)) ? $l20 : 0)) | ((($l31 === 7)) ? $l19 : 0)) | ((($l31 === 8)) ? $l25 : 0)) | ((($l31 === 9)) ? $l26 : 0)) | ((($l31 === 10)) ? $l28 : 0)) | ((($l31 === 11)) ? $l27 : 0)) | ((($l31 === 12)) ? $l21 : 0)) | ((($l31 === 13)) ? $l22 : 0)) | ((($l31 === 14)) ? $l24 : 0)) | ((($l31 === 15)) ? $l23 : 0);
$l31 = $t52;
$t54 = __loadI328U((($l1 + 1288103) & 0xFFFFFFFF));
$t55 = (((((((((((((((($l31) ? 0 : $l10) | ((($l31 === 1)) ? $l14 : 0)) | ((($l31 === 2)) ? $l16 : 0)) | ((($l31 === 3)) ? $l15 : 0)) | ((($l31 === 4)) ? $l17 : 0)) | ((($l31 === 5)) ? $l18 : 0)) | ((($l31 === 6)) ? $l20 : 0)) | ((($l31 === 7)) ? $l19 : 0)) | ((($l31 === 8)) ? $l25 : 0)) | ((($l31 === 9)) ? $l26 : 0)) | ((($l31 === 10)) ? $l28 : 0)) | ((($l31 === 11)) ? $l27 : 0)) | ((($l31 === 12)) ? $l21 : 0)) | ((($l31 === 13)) ? $l22 : 0)) | ((($l31 === 14)) ? $l24 : 0)) | ((($l31 === 15)) ? $l23 : 0);
$l31 = $t54;
$t56 = __loadI328U((($l1 + 1288104) & 0xFFFFFFFF));
$t57 = (((((((((((((((($l31) ? 0 : $l10) | ((($l31 === 1)) ? $l14 : 0)) | ((($l31 === 2)) ? $l16 : 0)) | ((($l31 === 3)) ? $l15 : 0)) | ((($l31 === 4)) ? $l17 : 0)) | ((($l31 === 5)) ? $l18 : 0)) | ((($l31 === 6)) ? $l20 : 0)) | ((($l31 === 7)) ? $l19 : 0)) | ((($l31 === 8)) ? $l25 : 0)) | ((($l31 === 9)) ? $l26 : 0)) | ((($l31 === 10)) ? $l28 : 0)) | ((($l31 === 11)) ? $l27 : 0)) | ((($l31 === 12)) ? $l21 : 0)) | ((($l31 === 13)) ? $l22 : 0)) | ((($l31 === 14)) ? $l24 : 0)) | ((($l31 === 15)) ? $l23 : 0);
$l31 = $t56;
$t58 = __loadI328U((($l1 + 1288105) & 0xFFFFFFFF));
$t59 = (((((((((((((((($l31) ? 0 : $l10) | ((($l31 === 1)) ? $l14 : 0)) | ((($l31 === 2)) ? $l16 : 0)) | ((($l31 === 3)) ? $l15 : 0)) | ((($l31 === 4)) ? $l17 : 0)) | ((($l31 === 5)) ? $l18 : 0)) | ((($l31 === 6)) ? $l20 : 0)) | ((($l31 === 7)) ? $l19 : 0)) | ((($l31 === 8)) ? $l25 : 0)) | ((($l31 === 9)) ? $l26 : 0)) | ((($l31 === 10)) ? $l28 : 0)) | ((($l31 === 11)) ? $l27 : 0)) | ((($l31 === 12)) ? $l21 : 0)) | ((($l31 === 13)) ? $l22 : 0)) | ((($l31 === 14)) ? $l24 : 0)) | ((($l31 === 15)) ? $l23 : 0);
$l31 = $t58;
$t60 = __loadI328U((($l1 + 1288106) & 0xFFFFFFFF));
$t61 = (((((((((((((((($l31) ? 0 : $l10) | ((($l31 === 1)) ? $l14 : 0)) | ((($l31 === 2)) ? $l16 : 0)) | ((($l31 === 3)) ? $l15 : 0)) | ((($l31 === 4)) ? $l17 : 0)) | ((($l31 === 5)) ? $l18 : 0)) | ((($l31 === 6)) ? $l20 : 0)) | ((($l31 === 7)) ? $l19 : 0)) | ((($l31 === 8)) ? $l25 : 0)) | ((($l31 === 9)) ? $l26 : 0)) | ((($l31 === 10)) ? $l28 : 0)) | ((($l31 === 11)) ? $l27 : 0)) | ((($l31 === 12)) ? $l21 : 0)) | ((($l31 === 13)) ? $l22 : 0)) | ((($l31 === 14)) ? $l24 : 0)) | ((($l31 === 15)) ? $l23 : 0);
$l31 = $t60;
$t62 = __loadI328U((($l1 + 1288107) & 0xFFFFFFFF));
$t63 = (((((((((((((((($l31) ? 0 : $l10) | ((($l31 === 1)) ? $l14 : 0)) | ((($l31 === 2)) ? $l16 : 0)) | ((($l31 === 3)) ? $l15 : 0)) | ((($l31 === 4)) ? $l17 : 0)) | ((($l31 === 5)) ? $l18 : 0)) | ((($l31 === 6)) ? $l20 : 0)) | ((($l31 === 7)) ? $l19 : 0)) | ((($l31 === 8)) ? $l25 : 0)) | ((($l31 === 9)) ? $l26 : 0)) | ((($l31 === 10)) ? $l28 : 0)) | ((($l31 === 11)) ? $l27 : 0)) | ((($l31 === 12)) ? $l21 : 0)) | ((($l31 === 13)) ? $l22 : 0)) | ((($l31 === 14)) ? $l24 : 0)) | ((($l31 === 15)) ? $l23 : 0);
$l31 = $t62;
$t64 = __loadI328U((($l1 + 1288108) & 0xFFFFFFFF));
$t65 = (((((((((((((((($l31) ? 0 : $l10) | ((($l31 === 1)) ? $l14 : 0)) | ((($l31 === 2)) ? $l16 : 0)) | ((($l31 === 3)) ? $l15 : 0)) | ((($l31 === 4)) ? $l17 : 0)) | ((($l31 === 5)) ? $l18 : 0)) | ((($l31 === 6)) ? $l20 : 0)) | ((($l31 === 7)) ? $l19 : 0)) | ((($l31 === 8)) ? $l25 : 0)) | ((($l31 === 9)) ? $l26 : 0)) | ((($l31 === 10)) ? $l28 : 0)) | ((($l31 === 11)) ? $l27 : 0)) | ((($l31 === 12)) ? $l21 : 0)) | ((($l31 === 13)) ? $l22 : 0)) | ((($l31 === 14)) ? $l24 : 0)) | ((($l31 === 15)) ? $l23 : 0);
$l31 = $t64;
$t66 = __loadI328U((($l1 + 1288109) & 0xFFFFFFFF));
$t67 = (((((((((((((((($l31) ? 0 : $l10) | ((($l31 === 1)) ? $l14 : 0)) | ((($l31 === 2)) ? $l16 : 0)) | ((($l31 === 3)) ? $l15 : 0)) | ((($l31 === 4)) ? $l17 : 0)) | ((($l31 === 5)) ? $l18 : 0)) | ((($l31 === 6)) ? $l20 : 0)) | ((($l31 === 7)) ? $l19 : 0)) | ((($l31 === 8)) ? $l25 : 0)) | ((($l31 === 9)) ? $l26 : 0)) | ((($l31 === 10)) ? $l28 : 0)) | ((($l31 === 11)) ? $l27 : 0)) | ((($l31 === 12)) ? $l21 : 0)) | ((($l31 === 13)) ? $l22 : 0)) | ((($l31 === 14)) ? $l24 : 0)) | ((($l31 === 15)) ? $l23 : 0);
$l31 = $t66;
$t68 = __loadI328U((($l1 + 1288110) & 0xFFFFFFFF));
$t69 = (((((((((((((((($l31) ? 0 : $l10) | ((($l31 === 1)) ? $l14 : 0)) | ((($l31 === 2)) ? $l16 : 0)) | ((($l31 === 3)) ? $l15 : 0)) | ((($l31 === 4)) ? $l17 : 0)) | ((($l31 === 5)) ? $l18 : 0)) | ((($l31 === 6)) ? $l20 : 0)) | ((($l31 === 7)) ? $l19 : 0)) | ((($l31 === 8)) ? $l25 : 0)) | ((($l31 === 9)) ? $l26 : 0)) | ((($l31 === 10)) ? $l28 : 0)) | ((($l31 === 11)) ? $l27 : 0)) | ((($l31 === 12)) ? $l21 : 0)) | ((($l31 === 13)) ? $l22 : 0)) | ((($l31 === 14)) ? $l24 : 0)) | ((($l31 === 15)) ? $l23 : 0);
$l31 = $t68;
$t70 = __loadI328U((($l1 + 1288111) & 0xFFFFFFFF));
$t71 = (((((((((((((((($l31) ? 0 : $l10) | ((($l31 === 1)) ? $l14 : 0)) | ((($l31 === 2)) ? $l16 : 0)) | ((($l31 === 3)) ? $l15 : 0)) | ((($l31 === 4)) ? $l17 : 0)) | ((($l31 === 5)) ? $l18 : 0)) | ((($l31 === 6)) ? $l20 : 0)) | ((($l31 === 7)) ? $l19 : 0)) | ((($l31 === 8)) ? $l25 : 0)) | ((($l31 === 9)) ? $l26 : 0)) | ((($l31 === 10)) ? $l28 : 0)) | ((($l31 === 11)) ? $l27 : 0)) | ((($l31 === 12)) ? $l21 : 0)) | ((($l31 === 13)) ? $l22 : 0)) | ((($l31 === 14)) ? $l24 : 0)) | ((($l31 === 15)) ? $l23 : 0);
$l31 = $t70;
$t72 = F2608::run($t43, $t45, $t47, $t49, $t51, $t53, $t55, $t57, $t59, $t61, $t63, $t65, $t67, $t69, $t71, (((((((((((((((($l31) ? 0 : $l10) | ((($l31 === 1)) ? $l14 : 0)) | ((($l31 === 2)) ? $l16 : 0)) | ((($l31 === 3)) ? $l15 : 0)) | ((($l31 === 4)) ? $l17 : 0)) | ((($l31 === 5)) ? $l18 : 0)) | ((($l31 === 6)) ? $l20 : 0)) | ((($l31 === 7)) ? $l19 : 0)) | ((($l31 === 8)) ? $l25 : 0)) | ((($l31 === 9)) ? $l26 : 0)) | ((($l31 === 10)) ? $l28 : 0)) | ((($l31 === 11)) ? $l27 : 0)) | ((($l31 === 12)) ? $l21 : 0)) | ((($l31 === 13)) ? $l22 : 0)) | ((($l31 === 14)) ? $l24 : 0)) | ((($l31 === 15)) ? $l23 : 0));
$l29 = __add64(((\is_int($v64 = $t40 * $l12) ? $v64 : __mul64($t40, $l12))), $t72);
do {
$t73 = ($l1 !== 16);
if ($t73) { break 1; }
$l4 = (\is_int($v64 = $l3 + 17) ? $v64 : __add64($l3, 17));
$t74 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t74) { break 1; }
$t75 = __loadI328U((($l5 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t76 = (((($t75 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t76) { break 1; }
F2607::run(($l2 + 40) & 0xFFFFFFFF, $l5, $l6, $l4, (\is_int($v64 = $l11 + 16) ? $v64 : __add64($l11, 16)), $l29);
do {
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t77;
$t78 = (((int)(($l4 === 0))) === 0);
if ($t78) { break 1; }
$l4 = 0;
break 3;
} while (false);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t79;
$l4 = (\is_int($v64 = $l4 + 16) ? $v64 : __add64($l4, 16));
break 3;
} while (false);
$l4 = $l30;
break 2;
} while (false);
$l29 = 0;
} while (false);
$t80 = ($l4 === 0);
if ($t80) { break 2; }
__storeI64($l2 + 280, $l29);
$l11 = (\is_int($v64 = 0 - $l4) ? $v64 : __sub64(0, $l4));
$l3 = (\is_int($v64 = $l4 + $l13) ? $v64 : __add64($l4, $l13));
} while (false);
do {
$t81 = !(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t81) { break 1; }
$t82 = __loadI328U((($l5 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t83 = (($t82 & 223) !== 69);
if ($t83) { break 1; }
$l4 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$t84 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t84) { break 2; }
$t85 = __loadI328U((($l5 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = $t85;
$l12 = ((($l14 + 4294967253) & 0xFFFFFFFF) & 253) ? $l4 : ((\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2)));
$l3 = ((($l6 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? $l12 : $l6;
$l29 = (\is_int($v64 = $l12 - $l3) ? $v64 : __sub64($l12, $l3));
$l1 = ($l5 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = 0;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t86 = (((\is_int($v64 = $l29 + $l4) ? $v64 : __add64($l29, $l4))) === 0);
if ($t86) { break 2; }
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t87 = \ord($__bloodpdfEngineM[$addr]);
$l10 = ($t87 + 4294967248) & 0xFFFFFFFF;
$t88 = (($l10 & 255) > 9);
if ($t88) { break 1; }
$t89 = ((3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t89) { break 5; }
$l13 = __add64(((\is_int($v64 = $l13 * 10) ? $v64 : __mul64($l13, 10))), ($l10 & 255));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 2;
} while (false);
break;
}
$l3 = (\is_int($v64 = $l12 + $l4) ? $v64 : __add64($l12, $l4));
} while (false);
$t90 = ($l3 === $l12);
if ($t90) { break 2; }
$l11 = __add64((((($l14 & 255) === 45)) ? ((\is_int($v64 = 0 - $l13) ? $v64 : __sub64(0, $l13))) : $l13), $l11);
} while (false);
$t91 = F2609::run($l5, $l6, $l3);
$t92 = (($t91 & 1) === 0);
if ($t92) { break 1; }
$l4 = (($l9 === 45)) ? (PHP_INT_MIN) : 0;
do {
do {
$t93 = ($l11 !== 0);
if ($t93) { break 1; }
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $l4 | (\unpack('q', \pack('e', (__u64tof($t94))))[1]);
break 2;
} while (false);
$t95 = (($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t95) { break 5; }
$t96 = (($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t96) { break 5; }
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2610::run(($l2 + 8) & 0xFFFFFFFF, $l8, (\is_int($v64 = $l3 - $l7) ? $v64 : __sub64($l3, $l7)), $t97, $l11, $l4);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t99 = ($t98 !== 0);
if ($t99) { break 2; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t100;
$t101 = !__ltu64(($l4 & 9223372036854775807), 9218868437227405312);
if ($t101) { break 2; }
} while (false);
$t102 = ($l3 !== 0);
if ($t102) { break 2; }
} while (false);
F2611::run(($l2 + 200) & 0xFFFFFFFF, $l5, $l6, ($l2 + 192) & 0xFFFFFFFF, $l7);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t103;
if (($addr = $l2 + 200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t104 = \ord($__bloodpdfEngineM[$addr]);
$t105 = $t104;
if ($t105) { break 2; }
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t106;
} while (false);
F176::run(($l2 + 200) & 0xFFFFFFFF, $l5, $l6, $l3);
if (($addr = $l2 + 200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t107 = \ord($__bloodpdfEngineM[$addr]);
$t108 = $t107;
if ($t108) { break 3; }
$l3 = 1;
break 5;
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 56) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 64);
break 3;
} while (false);
F48::run(754860147, 275);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t109;
__copy($__bloodpdfEngineM, ($l2 + 56) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 64);
} while (false);
__storeI64($l2 + 120, $l4);
__copy($__bloodpdfEngineM, ($l2 + 128) & 0xFFFFFFFF, ($l2 + 56) & 0xFFFFFFFF, 64);
F181::run(($l2 + 120) & 0xFFFFFFFF);
$l3 = 0;
$l4 = 0;
} while (false);
__storeI64($l0 + 8, $l4);
__storeI64($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 288) & 0xFFFFFFFF;
}
}
