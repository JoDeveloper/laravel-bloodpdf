<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F780 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0.0;
$l39 = 0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 5968) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__fill($__bloodpdfEngineM, ($l8 + 5744) & 0xFFFFFFFF, 0, 224);
__fill($__bloodpdfEngineM, ($l8 + 1336) & 0xFFFFFFFF, 0, 224);
$l9 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $l3 + (0.05);
$t1 = (((int)((($l4 + $t0) <= $l10))) === 0);
if ($t1) { break 1; }
$t2 = F573::run($l2, ($l1 + 1304) & 0xFFFFFFFF, ($l1 + 2688) & 0xFFFFFFFF);
$t3 = $t2 & 1;
if ($t3) { break 1; }
__copy($__bloodpdfEngineM, $l9, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
__storeI328($l0 + 112, 0);
__storeI328($l0, 1);
break 2;
} while (false);
$t4 = F781::run($l1, $l2);
$l11 = $t4;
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
if (($addr = $l1 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t6;
$l13 = $l12;
$t7 = !(($l13 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
$l14 = ($l0 + 120) & 0xFFFFFFFF;
do {
do {
$t8 = ($l7 > 23);
if ($t8) { break 1; }
$t9 = ($l11 === 0);
if ($t9) { break 1; }
if (($addr = $l1 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t10 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t11 = __loadI328U((($l15 + 3084) & 0xFFFFFFFF));
$l16 = $t11;
if (($addr = $l2 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = F580::run($t12);
$t14 = $t13 & 1;
if ($t14) { break 1; }
$t15 = (($l16 & 255) !== 2);
if ($t15) { break 2; }
$t16 = ($l7 === 0);
if ($t16) { break 2; }
$t17 = $l5 & 1;
if ($t17) { break 2; }
break 12;
} while (false);
$t18 = (($l5 & 1) === 0);
if ($t18) { break 11; }
__copy($__bloodpdfEngineM, $l9, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
__storeI328($l0 + 112, 0);
__storeI328($l0, 1);
break 12;
} while (false);
$l17 = ($l2 + 32) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = !(($l11 ^ \PHP_INT_MIN) < ($t19 ^ \PHP_INT_MIN));
if ($t20) { break 1; }
$l18 = ($l0 + 112) & 0xFFFFFFFF;
F782::run(($l8 + 5496) & 0xFFFFFFFF, $l17, $l11);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t21;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t22;
__copy($__bloodpdfEngineM, ($l8 + 24) & 0xFFFFFFFF, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
F780::run(($l8 + 5744) & 0xFFFFFFFF, $l1, ($l8 + 24) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l7);
__copy($__bloodpdfEngineM, ($l8 + 5632) & 0xFFFFFFFF, ($l8 + 5744) & 0xFFFFFFFF, 112);
__copy($__bloodpdfEngineM, ($l8 + 5520) & 0xFFFFFFFF, ((($l8 + 5744) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF, 112);
$l20 = ($l1 + 2616) & 0xFFFFFFFF;
$l21 = ($l1 + 1896) & 0xFFFFFFFF;
$l4 = $l3 + $l10;
$l19 = $l10 + $l19;
$l22 = ((($l8 + 5520) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ((($l8 + 5632) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l16 = (($l8 + 5632) & 0xFFFFFFFF) | 1;
$l23 = ((($l8 + 353) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l15 = ((($l8 + 5288) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l24 = (($l8 + 5520) & 0xFFFFFFFF) | 1;
$l25 = ((($l8 + 242) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l26 = ((($l8 + 5184) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l11 = 0;
if (($addr = $l8 + 5520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t23;
if (($addr = $l8 + 5496) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t24;
if (($addr = $l8 + 5504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t25;
if (($addr = $l8 + 5632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t26;
$l6 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l17 + (__mul32((($l11 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l13 === $l11);
if ($t27) { break 4; }
__copy($__bloodpdfEngineM, ($l8 + 5392) & 0xFFFFFFFF, $l2, 104);
if (($addr = $l1 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 5476) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t29;
$t30 = !(($l7 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN));
if ($t30) { break 8; }
$l5 = 0;
do {
if (($addr = $l1 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t31 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t32 = __loadI328U((($l7 + 1368) & 0xFFFFFFFF));
$t33 = $t32;
if ($t33) { break 1; }
$t34 = __loadI328U((($l7 + 1416) & 0xFFFFFFFF));
$l5 = (int)(($t34 !== 0));
} while (false);
$l27 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
do {
do {
$t35 = $l9 & 255;
if ($t35) { break 1; }
$t36 = (($l12 & 255) === 0);
if ($t36) { break 2; }
__copy($__bloodpdfEngineM, ($l8 + 5184) & 0xFFFFFFFF, $l22, 104);
break 5;
} while (false);
do {
$t37 = (($l12 & 255) === 0);
if ($t37) { break 1; }
if (($addr = $l8 + 5400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t39 = $l5 | (((int)(($t38 < $l4))) ^ 1);
if ($t39) { break 4; }
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 5288) & 0xFFFFFFFF, $l14, 104);
__copy($__bloodpdfEngineM, ($l8 + 24) & 0xFFFFFFFF, $l2, 104);
F406::run($l15, ($l8 + 24) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l23, ($l8 + 5288) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, $l16, ($l8 + 353) & 0xFFFFFFFF, 111);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l2 = ($l2 + 104) & 0xFFFFFFFF;
$l6 = 1;
$l9 = 1;
continue 2;
} while (false);
break;
}
if (($addr = $l8 + 5424) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 5432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 5440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t40, $t41, $t42);
$l12 = 0;
$l11 = $l27;
continue 4;
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 5184) & 0xFFFFFFFF, $l22, 104);
if (($addr = $l8 + 5192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t43;
do {
do {
$t44 = ($l5 === 0);
if ($t44) { break 1; }
if (($addr = $l8 + 5208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = ($l28 + $t45) - $l19;
break 2;
} while (false);
$l28 = ($l28 - $l10) - $l3;
} while (false);
F556::run(($l8 + 5392) & 0xFFFFFFFF, 0.0, $l28, $l21, $l20);
} while (false);
F406::run($l26, ($l8 + 5392) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l25, ($l8 + 5184) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, $l24, ($l8 + 242) & 0xFFFFFFFF, 111);
$l12 = 1;
$l11 = $l27;
continue 2;
} while (false);
break;
}
$t46 = __loadI64(0 + 1298456);
$l11 = $t46;
$l27 = $l11 & 4294967295;
__storeI64(0 + 1298456, ((($l27 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1)))) | ($l11 & -4294967296));
__storeI328($l8 + 5520, $l12);
__storeI328($l8 + 5632, $l6);
if (($addr = $l8 + 5512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t47;
F153::run($l17, ($l17) ? ((($l27 === 0)) ? $l13 : 0) : $l13, $l27);
__storeI6432(0 + 1298456, $l11);
__copy($__bloodpdfEngineM, $l0, ($l8 + 5632) & 0xFFFFFFFF, 112);
__copy($__bloodpdfEngineM, $l18, ($l8 + 5520) & 0xFFFFFFFF, 112);
break 12;
} while (false);
if (($addr = $l1 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t49;
$t50 = !(($l16 ^ \PHP_INT_MIN) < ($t48 ^ \PHP_INT_MIN));
if ($t50) { break 3; }
$l23 = ($l1 + 1304) & 0xFFFFFFFF;
if (($addr = $l1 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = ($t51 + ((($l16 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l16 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t52;
if (($addr = $l16 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t53;
$t54 = __loadI328U((($l15 + 3085) & 0xFFFFFFFF));
$l18 = $t54;
if (($addr = $l16 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t55;
if (($addr = $l16 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t56;
$l31 = ($l1 + 2144) & 0xFFFFFFFF;
if (($addr = $l1 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t58;
F410::run(($l8 + 5152) & 0xFFFFFFFF, $l2, $l31, (($l27 === 0)) ? 1298688 : $t57, $l27);
$l32 = $l28 + $l19;
$l33 = ($l18) ? $l32 : (0.0);
$l4 = $l4 + ($l32 - $l33);
$l24 = ($l1 + 2616) & 0xFFFFFFFF;
$t59 = F572::run($l2);
$l16 = $t59;
do {
$t60 = (($l6 & 1) === 0);
if ($t60) { break 1; }
$t61 = $l16 & 1;
if ($t61) { break 1; }
$t62 = $l18;
if ($t62) { break 1; }
$t63 = ($l4 != (0.0));
if ($t63) { break 1; }
if (($addr = $l1 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t65 = !(($l13 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN));
if ($t65) { break 5; }
if (($addr = $l1 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t67 = __loadI328U((((($t66 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t68 = ($t67 !== 1);
if ($t68) { break 1; }
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t70 = !(($l11 ^ \PHP_INT_MIN) < ($t69 ^ \PHP_INT_MIN));
if ($t70) { break 6; }
if (($addr = $l1 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t72 + (__mul32((($l11 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if (($addr = $l15 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t73;
$t74 = !(($l25 ^ \PHP_INT_MIN) < ($t71 ^ \PHP_INT_MIN));
if ($t74) { break 7; }
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t77;
$l28 = ($t75 + $t76) - $l19;
$t78 = (((int)(($l28 <= $l10))) === 0);
if ($t78) { break 1; }
if (($addr = $l1 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t80 = __loadF64((((($t79 + ((($l25 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$l10 = $t80;
$t81 = (((int)(($l10 > (0.0)))) === 0);
if ($t81) { break 1; }
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t83 = $l28 + $l10;
$l10 = $t82;
$t84 = (((int)(((\abs(($t83 - $l10))) < (0.05)))) === 0);
if ($t84) { break 1; }
__storeF64($l8 + 504, $l19);
if (($addr = $l8 + 5168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 480, $t85);
__storeF64($l8 + 472, $l19);
if (($addr = $l8 + 5152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 464, $t86);
$l4 = $l10 - $l3;
__storeF64($l8 + 520, $l4);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 512, $t87);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 496, $t88);
__storeF64($l8 + 488, $l4);
__storeI64($l8 + 40, 0);
__storeI64($l8 + 32, 0);
__storeI64($l8 + 24, 0);
F596::run(($l8 + 5048) & 0xFFFFFFFF, $l2, ($l8 + 496) & 0xFFFFFFFF, ($l8 + 464) & 0xFFFFFFFF, 0, 1, ($l8 + 24) & 0xFFFFFFFF, $l23, $l31, $l24);
F783::run($l1, $l2, 1, 0, $l3);
__copy($__bloodpdfEngineM, $l9, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
__storeI328($l0 + 112, 1);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l14, ($l8 + 5048) & 0xFFFFFFFF, 104);
break 12;
} while (false);
$l34 = $l30 + $l29;
$l35 = $l3 - $l33;
if (($addr = $l2 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t89;
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t90;
__storeI64($l17, 0);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t91;
__storeI64($l17 + 8, 0);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t92;
__storeI64($l17 + 16, 0);
__storeI64($l8 + 5024, 0);
__storeI64($l8 + 5032, 0);
__storeI64($l8 + 5040, 0);
__storeI64($l8 + 5000, 0);
__storeI64($l8 + 5008, 0);
__storeI64($l8 + 5016, 0);
$t93 = $l16 & 1;
if ($t93) { break 7; }
$l11 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$t94 = !(($l27 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t94) { break 8; }
F45::run(1931096953, 570);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1931096953, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l8 + 5520, $l12);
__storeI328($l8 + 5632, $l6);
F48::run(1931096953, 113);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1931096953, 213);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1931096953, 290);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1931096953, 297);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1931096953, 316);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
if (($addr = $l1 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t96 = !(($l13 ^ \PHP_INT_MIN) < ($t95 ^ \PHP_INT_MIN));
if ($t96) { break 1; }
do {
if (($addr = $l1 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t97 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t98 = __loadI32((($l7 + 2996) & 0xFFFFFFFF));
$l12 = $t98;
$t99 = __loadI32((($l7 + 3000) & 0xFFFFFFFF));
$l7 = $t99;
$t100 = F592::run((($l27 === 0)) ? 1298688 : $l22, $l27, $l34, $l4, $l35, 0.05, 0.0, 0, ((($l12 > 1)) ? $l12 : 1), ((($l7 > 1)) ? $l7 : 1), $l5, 0);
$l13 = $t100;
$t101 = ($l13 >= 0);
if ($t101) { break 1; }
F153::run(0, 0, 0);
F153::run(0, 0, 0);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t102, $t103, $t104);
__storeI64($l2 + 48, $l36);
__storeI64($l2 + 40, $l27);
__storeI32($l2 + 36, $l15);
__storeI32($l2 + 32, $l22);
__storeI328($l0, 0);
__copy($__bloodpdfEngineM, $l14, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
__storeI328($l0 + 112, 1);
break 8;
} while (false);
do {
$t105 = (($l13 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t105) { break 1; }
F153::run(0, 0, 0);
F153::run(0, 0, 0);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t106, $t107, $t108);
__storeI64($l2 + 48, $l36);
__storeI64($l2 + 40, $l27);
__storeI32($l2 + 36, $l15);
__storeI32($l2 + 32, $l22);
__copy($__bloodpdfEngineM, $l9, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
__storeI328($l0 + 112, 0);
__storeI328($l0, 1);
break 8;
} while (false);
$l7 = $l22;
$l11 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t109 = ($l27 === $l11);
if ($t109) { break 2; }
__copy($__bloodpdfEngineM, ($l8 + 4896) & 0xFFFFFFFF, $l7, 104);
do {
$t110 = ($l36 !== 0);
if ($t110) { break 1; }
F329::run(($l8 + 4896) & 0xFFFFFFFF);
} while (false);
F406::run(((($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? (($l8 + 5024) & 0xFFFFFFFF) : (($l8 + 5000) & 0xFFFFFFFF), ($l8 + 4896) & 0xFFFFFFFF);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l7 = ($l7 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t111 = __loadI64(0 + 1298456);
$l11 = $t111;
$l37 = $l11 & 4294967295;
__storeI64(0 + 1298456, ((($l37 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l37 + 1) ? $v64 : __add64($l37, 1)))) | ($l11 & -4294967296));
F153::run($l22, ($l22) ? ((($l36 === 0)) ? $l27 : 0) : $l27, $l36);
__storeI6432(0 + 1298456, $l11);
$l11 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$t112 = (($l13 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t112) { break 2; }
if (($addr = $l8 + 5032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t114 = !(($l11 ^ \PHP_INT_MIN) < ($t113 ^ \PHP_INT_MIN));
if ($t114) { break 3; }
$l38 = 0.0;
$l4 = 0.0;
do {
if (($addr = $l8 + 5024) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t115;
$t116 = __loadF64((((($l7 + (__mul32((($l11 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$t117 = __loadF64((((($l7 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 4294967216) & 0xFFFFFFFF));
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t116 + $t117) - ($l34 + $t118);
$t119 = (((int)(($l10 >= (0.0)))) === 0);
if ($t119) { break 1; }
$l4 = $l10;
$t120 = ($l10 != (0.0));
if ($t120) { break 1; }
$l4 = 0.0;
} while (false);
$l10 = $l34 + $l4;
$l39 = 0;
$l12 = 1;
$l40 = 0.0;
break 5;
} while (false);
F48::run(1931096953, 427);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1931096953, 527);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1931096953, 523);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l40 = 0.0;
do {
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t121;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t123 = __loadF64((((($l22 + (__mul32((($l11 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$t124 = __loadF64((((($l22 + (__mul32((($l27 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 4294967216) & 0xFFFFFFFF));
$l19 = (($l10 + $t122) - $l32) - ($t123 + $t124);
$t125 = (((int)(($l19 >= (0.0)))) === 0);
if ($t125) { break 1; }
$l40 = $l19;
$t126 = ($l19 != (0.0));
if ($t126) { break 1; }
$l40 = 0.0;
} while (false);
$l41 = $l34 + $l10;
$l37 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l20 = ($l7 + 1) & 0xFFFFFFFF;
$l42 = ($l1 + 1896) & 0xFFFFFFFF;
$l43 = $l35 + (0.05);
$l26 = ($l1 + 2688) & 0xFFFFFFFF;
$l44 = $l4 + $l40;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t127;
$l46 = ((($l8 + 1225) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l47 = ((($l8 + 24) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l21 = ($l8 + 1449) & 0xFFFFFFFF;
$l48 = ((($l8 + 1336) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l49 = (($l8 + 1336) & 0xFFFFFFFF) | 1;
$l7 = $l22;
$l13 = 0;
$l12 = 0;
$l25 = 0;
$l39 = 0;
$l38 = 0.0;
$l10 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$l11 = $l13;
$t128 = ($l27 === $l11);
if ($t128) { break 1; }
__copy($__bloodpdfEngineM, ($l8 + 4688) & 0xFFFFFFFF, $l7, 104);
do {
$t129 = ($l36 !== 0);
if ($t129) { break 1; }
F329::run(($l8 + 4688) & 0xFFFFFFFF);
} while (false);
$l13 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
__copy($__bloodpdfEngineM, ($l8 + 4792) & 0xFFFFFFFF, ($l8 + 4688) & 0xFFFFFFFF, 104);
do {
$t130 = (($l12 & 1) === 0);
if ($t130) { break 1; }
F406::run(($l8 + 5000) & 0xFFFFFFFF, ($l8 + 4688) & 0xFFFFFFFF);
break 5;
} while (false);
if (($addr = $l1 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 4876) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t132;
$t133 = !(($l12 ^ \PHP_INT_MIN) < ($t131 ^ \PHP_INT_MIN));
if ($t133) { break 2; }
if (($addr = $l1 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = ($t134 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
if (($addr = $l8 + 5032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = (int)(($t135 === 0));
$t136 = $l15;
if ($t136) { break 1; }
if (($addr = $l16 + 3082) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t137 = \ord($__bloodpdfEngineM[$addr]);
$t138 = F416::run($t137);
$t139 = (($t138 & 1) === 0);
if ($t139) { break 1; }
F497::run(($l8 + 1560) & 0xFFFFFFFF, $l23, $l12);
__storeI328($l8 + 4642, 0);
$t140 = F139::run($l23, ($l8 + 1560) & 0xFFFFFFFF);
__storeI32($l8 + 4876, $t140);
F406::run(($l8 + 5000) & 0xFFFFFFFF, ($l8 + 4792) & 0xFFFFFFFF);
$l12 = 1;
$l25 = 1;
break 7;
} while (false);
$l28 = (($l37 === $l11)) ? $l44 : (0.0);
if (($addr = $l16 + 3083) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t141 = \ord($__bloodpdfEngineM[$addr]);
$t142 = F416::run($t141);
$l12 = $t142;
if (($addr = $l8 + 4800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t143;
$l30 = $l29 - $l41;
$l4 = $l10 + $l30;
if (($addr = $l8 + 4816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t144;
$t145 = F573::run(($l8 + 4688) & 0xFFFFFFFF, $l23, $l26);
$t146 = $t145 & 1;
if ($t146) { break 3; }
$l50 = $l19 + $l4;
$t147 = (((int)((($l28 + $l50) <= $l43))) === 0);
if ($t147) { break 3; }
do {
$l4 = ($l30 + ($l10 + $l45)) - $l29;
$t148 = (((int)(((\abs($l4)) > (0.001)))) === 0);
if ($t148) { break 1; }
F556::run(($l8 + 4792) & 0xFFFFFFFF, 0.0, $l4, $l42, $l24);
} while (false);
$l41 = $l29 + $l19;
$l12 = $l12 & ((int)((($l13 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))));
$l25 = $l12 | $l25;
F406::run(($l8 + 5024) & 0xFFFFFFFF, ($l8 + 4792) & 0xFFFFFFFF);
$l10 = $l50;
break 6;
} while (false);
$t149 = __loadI64(0 + 1298456);
$l11 = $t149;
$l13 = $l11 & 4294967295;
__storeI64(0 + 1298456, ((($l13 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1)))) | ($l11 & -4294967296));
F153::run($l22, ($l22) ? ((($l36 === 0)) ? $l27 : 0) : $l27, $l36);
__storeI6432(0 + 1298456, $l11);
$l12 = $l39 | ($l25 ^ 1);
break 7;
} while (false);
F48::run(1931096953, 603);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = $l5 & $l15;
do {
$l50 = $l35 - $l4;
$t150 = ($l50 > (0.5));
if ($t150) { break 1; }
$t151 = $l12;
if ($t151) { break 1; }
F406::run(($l8 + 5000) & 0xFFFFFFFF, ($l8 + 4688) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 136) & 0xFFFFFFFF, ($l8 + 4688) & 0xFFFFFFFF, 104);
F780::run(($l8 + 1336) & 0xFFFFFFFF, $l1, ($l8 + 136) & 0xFFFFFFFF, $l50, $l28, $l12, $l6 | ((int)((($l13 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))), $l20);
if (($addr = $l8 + 1336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t152 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t152;
__copy($__bloodpdfEngineM, ($l8 + 24) & 0xFFFFFFFF, $l49, 111);
__fill($__bloodpdfEngineM, ($l8 + 1336) & 0xFFFFFFFF, 0, 112);
if (($addr = $l8 + 1448) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t153 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t153;
__copy($__bloodpdfEngineM, ($l8 + 1225) & 0xFFFFFFFF, $l21, 111);
__fill($__bloodpdfEngineM, $l48, 0, 112);
do {
do {
do {
$t154 = ($l12 === 0);
if ($t154) { break 1; }
__copy($__bloodpdfEngineM, ($l8 + 1120) & 0xFFFFFFFF, $l47, 104);
do {
if (($addr = $l8 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = ($l30 + ($l10 + $l45)) - $t155;
$t156 = (((int)(((\abs($l10)) > (0.001)))) === 0);
if ($t156) { break 1; }
F556::run(($l8 + 1120) & 0xFFFFFFFF, 0.0, $l10, $l42, $l24);
} while (false);
if (($addr = $l8 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $l4 + $t157;
F406::run(($l8 + 5024) & 0xFFFFFFFF, ($l8 + 1120) & 0xFFFFFFFF);
$t158 = (($l16 & 255) === 0);
if ($t158) { break 2; }
__copy($__bloodpdfEngineM, ($l8 + 1016) & 0xFFFFFFFF, $l46, 104);
$l38 = $l29 + $l19;
F406::run(($l8 + 5000) & 0xFFFFFFFF, ($l8 + 1016) & 0xFFFFFFFF);
$l12 = 1;
$l39 = 1;
break 6;
} while (false);
$t159 = $l16 & 255;
if ($t159) { break 2; }
break 4;
} while (false);
$l41 = $l29 + $l19;
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 912) & 0xFFFFFFFF, $l46, 104);
F406::run(($l8 + 5000) & 0xFFFFFFFF, ($l8 + 912) & 0xFFFFFFFF);
} while (false);
$l12 = 1;
break 2;
} while (false);
$l12 = 0;
} while (false);
$l7 = ($l7 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l8 + 5008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t160;
$t161 = ($l13 !== 0);
if ($t161) { break 1; }
if (($addr = $l8 + 5000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 5016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t162, 0, $t163);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t164, $t165, $t166);
if (($addr = $l8 + 5040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 16, $t167);
if (($addr = $l8 + 5032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 8, $t168);
if (($addr = $l8 + 5024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17, $t169);
__copy($__bloodpdfEngineM, $l9, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
__storeI328($l0 + 112, 0);
__storeI328($l0, 1);
break 3;
} while (false);
do {
if (($addr = $l8 + 5032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t170;
$t171 = ($l27 !== 0);
if ($t171) { break 1; }
if (($addr = $l8 + 5024) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 5040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t172, 0, $t173);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t174, $t175, $t176);
__storeI328($l0, 0);
if (($addr = $l8 + 5016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 16, $t177);
if (($addr = $l8 + 5008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 8, $t178);
if (($addr = $l8 + 5000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17, $t179);
__copy($__bloodpdfEngineM, $l14, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
__storeI328($l0 + 112, 1);
break 3;
} while (false);
do {
if (($addr = $l2 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t180 = \ord($__bloodpdfEngineM[$addr]);
$t181 = ($t180 !== 6);
if ($t181) { break 1; }
$t182 = $l5 & 1;
if ($t182) { break 1; }
$l11 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
if (($addr = $l8 + 5024) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t183 + 102) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$t184 = ($l11 === 0);
if ($t184) { break 2; }
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t185 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t185;
$l7 = ($l7 + 104) & 0xFFFFFFFF;
$t186 = ($l5 + 4294967288) & 0xFFFFFFFF;
if ($t186 === 0) { break 3; } elseif ($t186 === 1) { continue 1; } elseif ($t186 === 2) { break 3; } else { continue 1; }
}
} while (false);
F78::run($l8, 0, 0, 0, 104, (\is_int($v64 = $l13 + $l27) ? $v64 : __add64($l13, $l27)), 0, 3862193907);
__storeI64($l8 + 896, 0);
__storeI32($l8 + 892, 0);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 904, $t187);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l8 + 888, $t188);
F590::run(($l8 + 888) & 0xFFFFFFFF, ($l8 + 5024) & 0xFFFFFFFF);
F590::run(($l8 + 888) & 0xFFFFFFFF, ($l8 + 5000) & 0xFFFFFFFF);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t189, $t190, $t191);
__storeI328($l0, 0);
if (($addr = $l8 + 904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 16, $t192);
if (($addr = $l8 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 8, $t193);
if (($addr = $l8 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17, $t194);
__copy($__bloodpdfEngineM, $l14, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
__storeI328($l0 + 112, 1);
break 3;
} while (false);
do {
$t195 = ($l18 === 0);
if ($t195) { break 1; }
$l10 = $l32 + $l10;
$t196 = ($l10 > $l3);
if ($t196) { break 1; }
$t197 = ($l3 != $l3);
if ($t197) { break 1; }
do {
$t198 = ($l10 == $l3);
if ($t198) { break 1; }
$l10 = $l3;
break 2;
} while (false);
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 872, $t199);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t200;
__storeF64($l8 + 864, $l3);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 856, $t201);
$l4 = $l34 + $l3;
__storeF64($l8 + 880, $l10);
$l3 = 0.0;
do {
$l10 = ($l10 - $l34) - $l33;
$t202 = (((int)(($l10 >= (0.0)))) === 0);
if ($t202) { break 1; }
$l3 = $l10;
$t203 = ($l10 != (0.0));
if ($t203) { break 1; }
$l3 = 0.0;
} while (false);
__storeF64($l8 + 848, $l3);
if (($addr = $l8 + 5168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t204;
__storeF64($l8 + 840, $l28);
__storeF64($l8 + 832, $l4);
if (($addr = $l8 + 5152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t205;
__storeF64($l8 + 824, $l29);
F596::run(($l8 + 720) & 0xFFFFFFFF, $l2, ($l8 + 856) & 0xFFFFFFFF, ($l8 + 824) & 0xFFFFFFFF, 1, 0, ($l8 + 5024) & 0xFFFFFFFF, $l23, $l31, $l24);
if (($addr = $l2 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 816, $t206);
if (($addr = $l2 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l8 + 820, $t207);
do {
do {
do {
do {
if (($addr = $l2 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t208;
$t209 = ($l7 === 4294967295);
if ($t209) { break 1; }
if (($addr = $l1 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t210;
$t211 = !(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t211) { break 1; }
if (($addr = $l24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t212;
$t213 = __loadI64((((($l5 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF));
$t214 = ($t213 === 0);
if ($t214) { break 1; }
do {
if (($addr = $l1 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t216 = ($t215 !== 0);
if ($t216) { break 1; }
__storeI64($l8 + 40, 0);
__storeI64($l8 + 32, $l11);
__storeI32($l8 + 28, 0);
__storeI32($l8 + 24, $l5);
F148::run(($l8 + 24) & 0xFFFFFFFF, $l11, $l11, 3862193907);
if (($addr = $l8 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t217;
if (($addr = $l8 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t218;
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 2632, $t219);
__storeI64($l1 + 2624, $l11);
__storeI32($l1 + 2620, 0);
__storeI32($l1 + 2616, $l5);
} while (false);
$l7 = ($l5 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = ($l7 + 240) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t220;
__storeI64($l5, 0);
$l5 = ($l7 + 248) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t221;
__storeI64($l5, 0);
$l7 = ($l7 + 256) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t222;
__storeI64($l7, 0);
__storeI64($l8 + 712, $l36);
__storeI64($l8 + 704, $l27);
__storeI64($l8 + 696, $l11);
$t223 = F147::run(($l8 + 720) & 0xFFFFFFFF, $l24);
$l11 = $t223;
if (($addr = $l1 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t224;
$t225 = !(($l11 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t225) { break 2; }
if (($addr = $l1 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t226;
do {
if (($addr = $l1 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t228 = ($t227 !== 0);
if ($t228) { break 1; }
__storeI64($l8 + 40, 0);
__storeI64($l8 + 32, $l27);
__storeI32($l8 + 28, 0);
__storeI32($l8 + 24, $l7);
F148::run(($l8 + 24) & 0xFFFFFFFF, $l27, $l27, 3862193907);
if (($addr = $l8 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t229;
if (($addr = $l8 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t230;
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 2632, $t231);
__storeI64($l1 + 2624, $l27);
__storeI32($l1 + 2620, 0);
__storeI32($l1 + 2616, $l7);
} while (false);
$l7 = ($l7 + (__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l5 = ($l7 + 240) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l7 + 248) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l7 + 256) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($t232, $t233, $t234);
if (($addr = $l8 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t235);
if (($addr = $l8 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t236);
if (($addr = $l8 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5, $t237);
} while (false);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t238;
$l3 = 0.0;
if (($addr = $l8 + 5000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t239;
do {
$t240 = $l12 & 1;
if ($t240) { break 1; }
if (($addr = $l1 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t242;
$t243 = !(($l7 ^ \PHP_INT_MIN) < ($t241 ^ \PHP_INT_MIN));
if ($t243) { break 3; }
$l3 = 0.0;
if (($addr = $l1 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t245 = __loadF64((($t244 + ((($l7 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l10 = $t245;
$t246 = (((int)(($l10 >= (0.0)))) === 0);
if ($t246) { break 1; }
$l3 = $l10;
$t247 = ($l10 != (0.0));
if ($t247) { break 1; }
$l3 = 0.0;
} while (false);
$l30 = ($l18) ? $l34 : (0.0);
$l19 = $l30 + $l4;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = ($l19 + $l3) - $t248;
$l4 = $l10;
do {
$t249 = (($l39 & 1) === 0);
if ($t249) { break 1; }
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l19 + $t250) - $l38;
} while (false);
$l7 = ($l1 + 1896) & 0xFFFFFFFF;
$l11 = 0;
$l1 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t251 = ($l13 === $l11);
if ($t251) { break 2; }
do {
$l3 = (($l11 === 0)) ? $l10 : $l4;
$t252 = (((int)(((\abs($l3)) > (0.001)))) === 0);
if ($t252) { break 1; }
$t253 = !(($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t253) { break 6; }
F556::run($l1, 0.0, $l3, $l7, $l24);
} while (false);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l3 = 0.0;
do {
$l1 = ($l5 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t254 = __loadF64((($l1 + 4294967200) & 0xFFFFFFFF));
$t255 = __loadF64((($l1 + 4294967216) & 0xFFFFFFFF));
$l4 = ($t254 + $t255) - $l19;
$t256 = (((int)(($l4 >= (0.0)))) === 0);
if ($t256) { break 1; }
$l3 = $l4;
$t257 = ($l4 != (0.0));
if ($t257) { break 1; }
$l3 = 0.0;
} while (false);
__storeF64($l8 + 648, $l28);
__storeF64($l8 + 640, $l19);
__storeF64($l8 + 632, $l29);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 680, $t258);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 672, $t259);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 664, $t260);
$l3 = $l40 + $l3;
__storeF64($l8 + 656, $l3);
__storeF64($l8 + 688, $l32 + ($l30 + $l3));
F596::run(($l8 + 528) & 0xFFFFFFFF, $l2, ($l8 + 664) & 0xFFFFFFFF, ($l8 + 632) & 0xFFFFFFFF, 0, 1, ($l8 + 5000) & 0xFFFFFFFF, $l23, $l31, $l24);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t261, $t262, $t263);
__storeI64($l17 + 16, 0);
__storeI64($l17 + 8, 0);
__storeI64($l17, 0);
__copy($__bloodpdfEngineM, $l9, ($l8 + 720) & 0xFFFFFFFF, 104);
__storeI328($l0 + 112, 1);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l14, ($l8 + 528) & 0xFFFFFFFF, 104);
break 5;
} while (false);
F48::run(1931096953, 1070);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1931096953, 1094);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1931096953, 1149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, 0);
__copy($__bloodpdfEngineM, $l14, $l2, 104);
__fill($__bloodpdfEngineM, $l2, 0, 104);
__storeI328($l0 + 112, 1);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 5968) & 0xFFFFFFFF;
}
}
