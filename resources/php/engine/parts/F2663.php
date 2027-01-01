<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2663 {
public static function run($l0, $l1, $l2) {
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
$l3 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 1;
do {
do {
$t0 = (((int)(($l2 === 0))) === 0);
if ($t0) { break 1; }
$l5 = 0;
break 2;
} while (false);
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t1;
$l7 = (($l6 === 45)) ? (PHP_INT_MIN) : 0;
$l6 = ($l6 + 4294967253) & 0xFFFFFFFF;
$l8 = $l6 & 4294967293;
do {
do {
do {
do {
do {
do {
do {
$l9 = ((int)((($l6 & 253) === 0)));
$l5 = (\is_int($v64 = $l2 - $l9) ? $v64 : __sub64($l2, $l9));
$t2 = (($l5 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
do {
$l6 = ($l1 + ((int)((($l8 & 255) === 0)))) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3 ^ 808464432;
$l10 = ((($l8 + 101058054) & 0xFFFFFFFF) | $l8) & 4042322160;
$t4 = $l10;
if ($t4) { break 1; }
do {
$t5 = ($l5 !== 16);
if ($t5) { break 1; }
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t6 ^ 48;
if (($addr = $l6 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t7 ^ 48;
if (($addr = $l6 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t8 ^ 48;
if (($addr = $l6 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t9 ^ 48;
if (($addr = $l6 + 4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t10 ^ 48;
if (($addr = $l6 + 5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t11 ^ 48;
if (($addr = $l6 + 7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t12 ^ 48;
if (($addr = $l6 + 6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t13 ^ 48;
if (($addr = $l6 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t14 ^ 48;
if (($addr = $l6 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t15 ^ 48;
if (($addr = $l6 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t16 ^ 48;
if (($addr = $l6 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t17 ^ 48;
if (($addr = $l6 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t18 ^ 48;
if (($addr = $l6 + 9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t19 ^ 48;
if (($addr = $l6 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t20 ^ 48;
if (($addr = $l6 + 10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t21 ^ 48;
$t22 = ((((((int)((($l8 & 255) > 9))) | ((((int)((($l10 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l11 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l12 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((($l13 & 255) > 9))) | ((((int)((($l14 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l15 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l16 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((($l17 & 255) > 9))) | ((((int)((($l18 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l19 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l20 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((($l21 & 255) > 9))) | ((((int)((($l22 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l23 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l6 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
if ($t22) { break 1; }
$t23 = F2608::run($l8, $l10, $l12, $l11, $l13, $l14, $l16, $l15, $l21, $l22, $l6, $l23, $l17, $l18, $l20, $l19);
$l5 = $l7 | (\unpack('q', \pack('e', (__u64tof($t23))))[1]);
break 4;
} while (false);
F2740::run($l3, $l1, $l2, $l9, 0, 0);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t24;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t25;
break 9;
} while (false);
do {
$l10 = __ctz32($l10);
$l6 = $l10 & 24;
$t26 = ($l6 === 0);
if ($t26) { break 1; }
$l9 = __add64((($l10 >> (3 & 31))), $l9);
$l24 = ((__mul32((((__mul32((($l8 << (((32 - $l6) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF), 2561)) >> (8 & 31)) & 16711935), 6553601)) >> (16 & 31));
$t27 = ((($l8 >> ($l6 & 31)) & 255) !== 30);
if ($t27) { break 7; }
do {
$l5 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l25 = (\is_int($v64 = $l2 - $l5) ? $v64 : __sub64($l2, $l5));
$t28 = ((15 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t28) { break 1; }
do {
$l8 = ((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$l6 = ($l25 & 0xFFFFFFFF);
$t30 = __loadI328U((($l6 + 1287880) & 0xFFFFFFFF));
$l10 = ($t29 ^ 48) & $t30;
if (($addr = $l8 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$t32 = __loadI328U((($l6 + 1287881) & 0xFFFFFFFF));
$l11 = ($t31 ^ 48) & $t32;
if (($addr = $l8 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$t34 = __loadI328U((($l6 + 1287883) & 0xFFFFFFFF));
$l12 = ($t33 ^ 48) & $t34;
if (($addr = $l8 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
$t36 = __loadI328U((($l6 + 1287882) & 0xFFFFFFFF));
$l13 = ($t35 ^ 48) & $t36;
if (($addr = $l8 + 4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
$t38 = __loadI328U((($l6 + 1287884) & 0xFFFFFFFF));
$l14 = ($t37 ^ 48) & $t38;
if (($addr = $l8 + 5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
$t40 = __loadI328U((($l6 + 1287885) & 0xFFFFFFFF));
$l15 = ($t39 ^ 48) & $t40;
if (($addr = $l8 + 7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
$t42 = __loadI328U((($l6 + 1287887) & 0xFFFFFFFF));
$l16 = ($t41 ^ 48) & $t42;
if (($addr = $l8 + 6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t43 = \ord($__bloodpdfEngineM[$addr]);
$t44 = __loadI328U((($l6 + 1287886) & 0xFFFFFFFF));
$l17 = ($t43 ^ 48) & $t44;
if (($addr = $l8 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
$t46 = __loadI328U((($l6 + 1287892) & 0xFFFFFFFF));
$l18 = ($t45 ^ 48) & $t46;
if (($addr = $l8 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
$t48 = __loadI328U((($l6 + 1287893) & 0xFFFFFFFF));
$l19 = ($t47 ^ 48) & $t48;
if (($addr = $l8 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t49 = \ord($__bloodpdfEngineM[$addr]);
$t50 = __loadI328U((($l6 + 1287895) & 0xFFFFFFFF));
$l20 = ($t49 ^ 48) & $t50;
if (($addr = $l8 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t51 = \ord($__bloodpdfEngineM[$addr]);
$t52 = __loadI328U((($l6 + 1287894) & 0xFFFFFFFF));
$l21 = ($t51 ^ 48) & $t52;
if (($addr = $l8 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
$t54 = __loadI328U((($l6 + 1287888) & 0xFFFFFFFF));
$l22 = ($t53 ^ 48) & $t54;
if (($addr = $l8 + 9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t55 = \ord($__bloodpdfEngineM[$addr]);
$t56 = __loadI328U((($l6 + 1287889) & 0xFFFFFFFF));
$l23 = ($t55 ^ 48) & $t56;
if (($addr = $l8 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
$t58 = __loadI328U((($l6 + 1287891) & 0xFFFFFFFF));
$l26 = ($t57 ^ 48) & $t58;
if (($addr = $l8 + 10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t59 = \ord($__bloodpdfEngineM[$addr]);
$t60 = __loadI328U((($l6 + 1287890) & 0xFFFFFFFF));
$l8 = ($t59 ^ 48) & $t60;
$t61 = ((((((((int)((($l10 & 255) > 9))) | ((((int)((($l11 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l12 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l13 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((($l14 & 255) > 9))) | ((((int)((($l15 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l16 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l17 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((($l18 & 255) > 9))) | ((((int)((($l19 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l20 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l21 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((($l22 & 255) > 9))) | ((((int)((($l23 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l26 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l8 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535) === 0);
if ($t61) { break 1; }
F2740::run(($l3 + 48) & 0xFFFFFFFF, $l1, $l2, $l9, $l24, 1);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t62;
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t63;
break 11;
} while (false);
$t64 = __loadI64((((($l6 << (3 & 31)) & 0xFFFFFFFF) + 1288312) & 0xFFFFFFFF));
$t65 = F2608::run($l10, $l11, $l13, $l12, $l14, $l15, $l17, $l16, $l22, $l23, $l8, $l26, $l18, $l19, $l21, $l20);
F2610::run(($l3 + 32) & 0xFFFFFFFF, $l1, $l2, __add64(((\is_int($v64 = $t64 * $l24) ? $v64 : __mul64($t64, $l24))), $t65), (\is_int($v64 = 0 - $l25) ? $v64 : __sub64(0, $l25)), $l7);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t66;
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t67;
break 10;
} while (false);
do {
do {
$l6 = ($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t68 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t68 ^ 48;
if (($addr = $l6 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t69 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t69 ^ 48;
if (($addr = $l6 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t70 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t70 ^ 48;
if (($addr = $l6 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t71 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t71 ^ 48;
if (($addr = $l6 + 4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t72 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t72 ^ 48;
if (($addr = $l6 + 5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t73 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t73 ^ 48;
if (($addr = $l6 + 7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t74 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t74 ^ 48;
if (($addr = $l6 + 6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t75 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t75 ^ 48;
if (($addr = $l6 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t76 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t76 ^ 48;
if (($addr = $l6 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t77 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t77 ^ 48;
if (($addr = $l6 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t78 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t78 ^ 48;
if (($addr = $l6 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t79 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t79 ^ 48;
if (($addr = $l6 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t80 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t80 ^ 48;
if (($addr = $l6 + 9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t81 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t81 ^ 48;
if (($addr = $l6 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t82 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t82 ^ 48;
if (($addr = $l6 + 10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t83 = \ord($__bloodpdfEngineM[$addr]);
$l26 = $t83 ^ 48;
$l6 = (((((int)((($l8 & 255) > 9))) | ((((int)((($l10 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l11 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l12 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((($l13 & 255) > 9))) | ((((int)((($l14 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l15 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l16 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((($l17 & 255) > 9))) | ((((int)((($l18 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l19 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l20 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((($l21 & 255) > 9))) | ((((int)((($l22 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l23 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l26 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$t84 = $l6 & 65535;
if ($t84) { break 1; }
$t85 = F2608::run($l8, $l10, $l12, $l11, $l13, $l14, $l16, $l15, $l21, $l22, $l26, $l23, $l17, $l18, $l20, $l19);
$l24 = __add64($t85, ((\is_int($v64 = $l24 * 10000000000000000) ? $v64 : __mul64($l24, 10000000000000000))));
$l25 = (\is_int($v64 = $l9 + 17) ? $v64 : __add64($l9, 17));
$t86 = (($l25 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t86) { break 2; }
break 7;
} while (false);
$l6 = __ctz32($l6);
$l9 = $l6;
do {
$t87 = ($l6 === 0);
if ($t87) { break 1; }
$t88 = __loadI328U((($l6 + 1288096) & 0xFFFFFFFF));
$l27 = $t88;
$t89 = __loadI328U((($l6 + 1288097) & 0xFFFFFFFF));
$t90 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t89;
$t91 = __loadI328U((($l6 + 1288098) & 0xFFFFFFFF));
$t92 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t91;
$t93 = __loadI328U((($l6 + 1288099) & 0xFFFFFFFF));
$t94 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t93;
$t95 = __loadI328U((($l6 + 1288100) & 0xFFFFFFFF));
$t96 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t95;
$t97 = __loadI328U((($l6 + 1288101) & 0xFFFFFFFF));
$t98 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t97;
$t99 = __loadI328U((($l6 + 1288102) & 0xFFFFFFFF));
$t100 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t99;
$t101 = __loadI328U((($l6 + 1288103) & 0xFFFFFFFF));
$t102 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t101;
$t103 = __loadI328U((($l6 + 1288104) & 0xFFFFFFFF));
$t104 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t103;
$t105 = __loadI328U((($l6 + 1288105) & 0xFFFFFFFF));
$t106 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t105;
$t107 = __loadI328U((($l6 + 1288106) & 0xFFFFFFFF));
$t108 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t107;
$t109 = __loadI328U((($l6 + 1288107) & 0xFFFFFFFF));
$t110 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t109;
$t111 = __loadI328U((($l6 + 1288108) & 0xFFFFFFFF));
$t112 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t111;
$t113 = __loadI328U((($l6 + 1288109) & 0xFFFFFFFF));
$t114 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t113;
$t115 = __loadI328U((($l6 + 1288110) & 0xFFFFFFFF));
$t116 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t115;
$t117 = __loadI328U((($l6 + 1288111) & 0xFFFFFFFF));
$t118 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t117;
$t119 = F2608::run($t90, $t92, $t94, $t96, $t98, $t100, $t102, $t104, $t106, $t108, $t110, $t112, $t114, $t116, $t118, (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0));
$t120 = __loadI64((((($l6 << (3 & 31)) & 0xFFFFFFFF) + 1288312) & 0xFFFFFFFF));
$l24 = __add64($t119, ((\is_int($v64 = $t120 * $l24) ? $v64 : __mul64($t120, $l24))));
} while (false);
$l9 = (\is_int($v64 = $l5 + $l9) ? $v64 : __add64($l5, $l9));
break 7;
} while (false);
do {
$t121 = ($l24 !== 0);
if ($t121) { break 1; }
F2741::run(($l3 + 64) & 0xFFFFFFFF, $l1, $l2, $l25, 0, -16, 1);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t122;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t123;
break 10;
} while (false);
do {
$t124 = ((999999999999999999 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t124) { break 1; }
$t125 = __loadI328U((($l1 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = ($t125 + 4294967248) & 0xFFFFFFFF;
$t126 = (($l6 & 255) > 9);
if ($t126) { break 1; }
$l24 = __add64(((\is_int($v64 = $l24 * 10) ? $v64 : __mul64($l24, 10))), ($l6 & 255));
$l25 = (\is_int($v64 = $l9 + 18) ? $v64 : __add64($l9, 18));
$t127 = !(($l25 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t127) { break 1; }
$t128 = ((999999999999999999 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t128) { break 1; }
$t129 = __loadI328U((($l1 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = ($t129 + 4294967248) & 0xFFFFFFFF;
$t130 = (($l6 & 255) > 9);
if ($t130) { break 1; }
$l24 = __add64(((\is_int($v64 = $l24 * 10) ? $v64 : __mul64($l24, 10))), ($l6 & 255));
$l25 = (\is_int($v64 = $l9 + 19) ? $v64 : __add64($l9, 19));
} while (false);
$t131 = !(($l25 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t131) { break 5; }
$t132 = __loadI328U((($l1 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t133 = (((($t132 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t133) { break 5; }
F2741::run(($l3 + 80) & 0xFFFFFFFF, $l1, $l2, $l25, $l24, (\is_int($v64 = $l5 - $l25) ? $v64 : __sub64($l5, $l25)), 1);
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t134;
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t135;
break 9;
} while (false);
F2727::run(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t136;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t137;
break 8;
} while (false);
do {
do {
do {
do {
do {
do {
$t138 = ((7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t138) { break 1; }
$t139 = !((3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t139) { break 2; }
$t140 = __loadI32((($l1 + ((int)((($l8 & 255) === 0)))) & 0xFFFFFFFF));
$l28 = (\is_int($v64 = 8 - $l5) ? $v64 : __sub64(8, $l5));
$t141 = __loadI32((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l24 = (((($t140 ^ 808464432)) << (($l28 << (3 & 63)) & 63)) & 4294967295) | ((($t141 ^ 808464432)) << (32 & 63));
$l25 = (((\is_int($v64 = $l24 + 434041037028460038) ? $v64 : __add64($l24, 434041037028460038))) | $l24) & -1085102592571150096;
$t142 = (((int)(($l25 === 0))) === 0);
if ($t142) { break 3; }
$t143 = F2631::run($l24);
$l5 = $l7 | (\unpack('q', \pack('e', (__u64tof($t143))))[1]);
break 7;
} while (false);
do {
$t144 = __loadI64((($l1 + ((int)((($l8 & 255) === 0)))) & 0xFFFFFFFF));
$l24 = $t144 ^ 3472328296227680304;
$l25 = (((\is_int($v64 = $l24 + 434041037028460038) ? $v64 : __add64($l24, 434041037028460038))) | $l24) & -1085102592571150096;
$t145 = ($l25 === 0);
if ($t145) { break 1; }
$l29 = __ctz64($l25);
$l30 = (($l29 >> 3) & 2305843009213693951);
do {
$l28 = $l29 & 56;
$t146 = (((__shru64($l24, $l28)) & 255) !== 30);
if ($t146) { break 1; }
$t147 = ($l24 & ((-1 << ($l28 & 63)) ^ -1)) << (8 & 63);
$l28 = -256 << ($l28 & 63);
$l24 = $t147 | ($l28 & $l24);
do {
do {
do {
$l25 = $l28 & $l25;
$t148 = (((int)(($l25 === 0))) === 0);
if ($t148) { break 1; }
$t149 = F2631::run($l24);
$l24 = $t149;
$t150 = ($l5 !== 8);
if ($t150) { break 2; }
$t151 = __loadF64(((((((($l30 & 0xFFFFFFFF)) ^ 7) << (3 & 31)) & 0xFFFFFFFF) + 1288128) & 0xFFFFFFFF));
$l5 = $l7 | (\unpack('q', \pack('e', (__fdiv((__u64tof($l24)), $t151))))[1]);
break 11;
} while (false);
$l5 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
$l28 = __ctz64($l25);
$l25 = (($l28 >> 3) & 2305843009213693951);
$t152 = (($l5 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t152) { break 2; }
$t153 = !(($l29 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t153) { break 2; }
F2727::run(($l3 + 144) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l3 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t154;
if (($addr = $l3 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t155;
break 16;
} while (false);
$l5 = __add64((($l8 & 255) ? 1 : 2), $l30);
F2742::run(($l3 + 312) & 0xFFFFFFFF, $l1, $l2, $l9 | 8, $l2, $l24);
if (($addr = $l3 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t156;
do {
if (($addr = $l3 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t157;
$t158 = ($l9 !== $l2);
if ($t158) { break 1; }
$t159 = __loadF64((((((((((\is_int($v64 = $l2 - $l5) ? $v64 : __sub64($l2, $l5))) & 0xFFFFFFFF)) & 15) << (3 & 31)) & 0xFFFFFFFF) + 1288128) & 0xFFFFFFFF));
$l5 = $l7 | (\unpack('q', \pack('e', (__fdiv(((float)$l24), $t159))))[1]);
break 10;
} while (false);
$l5 = (\is_int($v64 = $l5 - $l9) ? $v64 : __sub64($l5, $l9));
break 14;
} while (false);
$l5 = (\is_int($v64 = $l5 - $l25) ? $v64 : __sub64($l5, $l25));
$l9 = (\is_int($v64 = $l25 + $l9) ? $v64 : __add64($l25, $l9));
$t160 = F2631::run($l24 << ((__sub64(0, ($l28 & 56))) & 63));
$l24 = $t160;
break 13;
} while (false);
$t161 = (($l29 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t161) { break 8; }
$l9 = (\is_int($v64 = $l30 + $l9) ? $v64 : __add64($l30, $l9));
$l5 = 0;
$t162 = F2631::run($l24 << (((\is_int($v64 = 64 - $l28) ? $v64 : __sub64(64, $l28))) & 63));
$l24 = $t162;
break 12;
} while (false);
$t163 = F2631::run($l24);
$l24 = $t163;
$t164 = ($l5 === 8);
if ($t164) { break 3; }
F2742::run(($l3 + 288) & 0xFFFFFFFF, $l1, $l2, $l9 | 8, $l2, $l24);
if (($addr = $l3 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t165;
if (($addr = $l3 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t166;
do {
if (($addr = $l3 + 304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t167 = \ord($__bloodpdfEngineM[$addr]);
$t168 = ($t167 !== 1);
if ($t168) { break 1; }
F2740::run(($l3 + 128) & 0xFFFFFFFF, $l1, $l2, $l9, $l24, 1);
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t169;
if (($addr = $l3 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t170;
break 13;
} while (false);
$t171 = ($l9 !== $l2);
if ($t171) { break 10; }
$l5 = $l7 | (\unpack('q', \pack('e', ((float)$l24)))[1]);
break 6;
} while (false);
$l4 = 1;
$l5 = 1;
$t172 = !(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t172) { break 11; }
do {
$l8 = $l8 & 255;
$t173 = __loadI328U((($l1 + ((int)(($l8 === 0)))) & 0xFFFFFFFF));
$l6 = ($t173 + 4294967248) & 0xFFFFFFFF;
$t174 = (($l6 & 255) < 10);
if ($t174) { break 1; }
F2727::run(($l3 + 208) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l3 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t175;
if (($addr = $l3 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t176;
break 12;
} while (false);
$l5 = $l6 & 255;
$l4 = ($l8) ? 1 : 2;
$t177 = !(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t177) { break 4; }
do {
$t178 = __loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l8 = $t178;
$l10 = ($l8 + 4294967248) & 0xFFFFFFFF;
$t179 = (($l10 & 255) > 9);
if ($t179) { break 1; }
$l5 = __add64(((\is_int($v64 = $l5 * 10) ? $v64 : __mul64($l5, 10))), ($l10 & 255));
$l4 = $l9 | 2;
$t180 = !(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t180) { break 5; }
do {
$t181 = __loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = $t181;
$l8 = ($l6 + 4294967248) & 0xFFFFFFFF;
$t182 = (($l8 & 255) > 9);
if ($t182) { break 1; }
$l5 = __add64(((\is_int($v64 = $l5 * 10) ? $v64 : __mul64($l5, 10))), ($l8 & 255));
break 6;
} while (false);
$t183 = (($l6 & 255) === 46);
if ($t183) { break 5; }
F2727::run(($l3 + 224) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l3 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t184;
if (($addr = $l3 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t185;
break 12;
} while (false);
do {
do {
$t186 = (($l8 & 255) === 46);
if ($t186) { break 1; }
$t187 = (($l8 & 223) === 69);
if ($t187) { break 2; }
break 5;
} while (false);
$l4 = $l9 | 2;
$t188 = !(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t188) { break 5; }
do {
$t189 = __loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = ($t189 + 4294967248) & 0xFFFFFFFF;
$t190 = (($l6 & 255) < 10);
if ($t190) { break 1; }
F2727::run(($l3 + 240) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l3 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t191;
if (($addr = $l3 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t192;
break 13;
} while (false);
$l5 = $l7 | (\unpack('q', \pack('e', (__fdiv((__u64tof((__add64(((\is_int($v64 = $l5 * 10) ? $v64 : __mul64($l5, 10))), ($l6 & 255))))), (10.0)))))[1]);
break 6;
} while (false);
$l5 = $l9 | 2;
$t193 = !(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t193) { break 3; }
do {
$t194 = __loadI328U((($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l8 = (($t194 + 4294967248) & 0xFFFFFFFF) & 255;
$t195 = ($l8 < 10);
if ($t195) { break 1; }
F2727::run(($l3 + 256) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l3 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t196;
if (($addr = $l3 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t197;
break 12;
} while (false);
$t198 = __loadF64((((($l8 << (3 & 31)) & 0xFFFFFFFF) + 1288128) & 0xFFFFFFFF));
$l5 = $l7 | (\unpack('q', \pack('e', ($t198 * ((float)($l6 & 255)))))[1]);
break 5;
} while (false);
$l30 = $l5 | -8;
$l29 = __ctz64($l25);
$l5 = (($l29 >> 3) & 2305843009213693951);
do {
$l29 = $l29 & 56;
$t199 = (((__shru64($l24, $l29)) & 255) !== 30);
if ($t199) { break 1; }
$t200 = ($l24 & ((-1 << ($l29 & 63)) ^ -1)) << (8 & 63);
$l29 = -256 << ($l29 & 63);
$l24 = $t200 | ($l29 & $l24);
do {
$l25 = $l29 & $l25;
$t201 = (((int)(($l25 === 0))) === 0);
if ($t201) { break 1; }
$t202 = F2631::run($l24);
$t203 = __loadF64(((((((($l5 & 0xFFFFFFFF)) ^ 7) << (3 & 31)) & 0xFFFFFFFF) + 1288128) & 0xFFFFFFFF));
$l5 = $l7 | (\unpack('q', \pack('e', (__fdiv((__u64tof($t202)), $t203))))[1]);
break 6;
} while (false);
do {
$l29 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l31 = __ctz64($l25);
$l25 = (($l31 >> 3) & 2305843009213693951);
$t204 = (($l29 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t204) { break 1; }
$t205 = (($l28 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t205) { break 1; }
F2727::run(($l3 + 176) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l3 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t206;
if (($addr = $l3 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t207;
break 12;
} while (false);
$l5 = (\is_int($v64 = $l29 - $l25) ? $v64 : __sub64($l29, $l25));
$l9 = __add64(((\is_int($v64 = $l30 + $l9) ? $v64 : __add64($l30, $l9))), $l25);
$t208 = F2631::run($l24 << ((__sub64(0, ($l31 & 56))) & 63));
$l24 = $t208;
break 10;
} while (false);
do {
$t209 = (($l28 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t209) { break 1; }
F2727::run(($l3 + 192) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l3 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t210;
if (($addr = $l3 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t211;
break 11;
} while (false);
$l9 = __add64(((\is_int($v64 = $l30 + $l9) ? $v64 : __add64($l30, $l9))), $l5);
$l5 = 0;
$t212 = F2631::run($l24 << (((\is_int($v64 = 64 - $l29) ? $v64 : __sub64(64, $l29))) & 63));
$l24 = $t212;
break 9;
} while (false);
$l5 = $l7 | (\unpack('q', \pack('e', (__u64tof($l24))))[1]);
break 3;
} while (false);
F2727::run(($l3 + 272) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l3 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t213;
if (($addr = $l3 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t214;
break 8;
} while (false);
$l5 = $l7 | (\unpack('q', \pack('e', (__u64tof($l5))))[1]);
} while (false);
$l4 = 0;
break 6;
} while (false);
F2727::run(($l3 + 160) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l3 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t215;
if (($addr = $l3 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t216;
break 5;
} while (false);
$l9 = $l25;
} while (false);
$l5 = (\is_int($v64 = $l5 - $l9) ? $v64 : __sub64($l5, $l9));
break 2;
} while (false);
$l5 = 0;
} while (false);
do {
$t217 = !(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t217) { break 1; }
F2743::run(($l3 + 112) & 0xFFFFFFFF, $l1, $l2, $l9, $l5);
if (($addr = $l3 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t218;
if (($addr = $l3 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t220 = ($t219 !== 0);
if ($t220) { break 2; }
} while (false);
F2610::run(($l3 + 96) & 0xFFFFFFFF, $l1, $l2, $l24, $l5, $l7);
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t221;
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t222;
} while (false);
__storeI64($l0, $l4);
__storeI64($l0 + 8, $l5);
$__bloodpdfEngineG0 = ($l3 + 336) & 0xFFFFFFFF;
}
}
