<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1450 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 800) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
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
do {
do {
do {
do {
do {
$t0 = __loadI64((($l4 + 56) & 0xFFFFFFFF));
$l10 = $t0;
$t1 = ($l10 === 0);
if ($t1) { break 1; }
if (($addr = $l1 + 274) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2 & 1;
if ($t3) { break 1; }
do {
if (($addr = $l1 + 268) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t4;
$t5 = ($l11 === 0);
if ($t5) { break 1; }
if (($addr = $l1 + 275) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = $t6 & 1;
if ($t7) { break 2; }
} while (false);
$l12 = 0;
__storeI64($l9 + 680, 0);
__storeI64($l9 + 672, 0);
__storeI64($l9 + 664, 0);
__storeI64($l9 + 656, 0);
do {
do {
$t8 = ($l11 === 0);
if ($t8) { break 1; }
$l8 = ($l0 + 128) & 0xFFFFFFFF;
if (($addr = $l4 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t9;
$l6 = ($l13 + 48) & 0xFFFFFFFF;
if (($addr = $l4 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t10;
if (($addr = $l0 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t11;
if (($addr = $l0 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t12;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = $l12;
$t13 = ($l17 === $l16);
if ($t13) { break 2; }
$l12 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
$l18 = ($l17 & 0xFFFFFFFF);
$l19 = ($l15 + ((($l18 * 40) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t14 = __loadI32((($l19 + 32) & 0xFFFFFFFF));
$t15 = ($t14 !== $l14);
if ($t15) { continue 1; }
$l20 = 0;
$l7 = $l10;
$l11 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l7 === 0);
if ($t16) { break 2; }
if (($addr = $l19) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t18 = __loadI64((($l19 + 8) & 0xFFFFFFFF));
$l21 = $t18;
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t20 = F2487::run((($l21 === 0)) ? 1298688 : $t17, $l21, $t19);
$l20 = __add64($l20, (((int)((($t20 & 255) === 0)))));
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l11 = ($l11 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t21 = __loadI64((($l19 + 8) & 0xFFFFFFFF));
$l7 = $t21;
$l20 = (\is_int($v64 = $l7 + $l20) ? $v64 : __add64($l7, $l20));
$t22 = (($l20 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t22) { break 7; }
$t23 = !(($l20 ^ \PHP_INT_MIN) < (255 ^ \PHP_INT_MIN));
if ($t23) { continue 1; }
break 3;
}
} while (false);
$t24 = F100::run($l0);
$l19 = $t24;
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t25;
$t26 = F74::run(($l1 + 192) & 0xFFFFFFFF, 4, 613034541);
__storeI32($t26, $l19);
if (($addr = $l0 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t27;
$t28 = F74::run($l8, 40, 613034541);
$l11 = $t28;
__storeI64($l11 + 16, 0);
__storeI64($l11 + 8, 0);
__storeI64($l11, 0);
__storeI32($l11 + 36, $l19);
__storeI32($l11 + 32, $l14);
__storeI64($l11 + 24, $l7);
$l18 = ($l17 & 0xFFFFFFFF);
} while (false);
F97::run(($l9 + 752) & 0xFFFFFFFF, $l10);
$l19 = (($l18 * 40) & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l10 === 0);
if ($t29) { break 2; }
if (($addr = $l0 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t31 = !(($l17 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN));
if ($t31) { break 7; }
do {
do {
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($t32 + $l19) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t34;
$t35 = __loadI32((($l13 + 48) & 0xFFFFFFFF));
$l14 = $t35;
$t36 = F2487::run((($l7 === 0)) ? 1298688 : $t33, $l7, $l14);
$l20 = $t36;
$t37 = (($l20 & 255) === 1);
if ($t37) { break 1; }
$t38 = F2488::run($l0, $l13);
$l15 = $t38;
if (($addr = $l0 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t39;
$t40 = !(($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t40) { break 10; }
$l11 = ((($l7 & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF;
$t41 = __loadI32((($l13 + 72) & 0xFFFFFFFF));
$l6 = $t41;
$t42 = __loadI32((($l13 + 68) & 0xFFFFFFFF));
$l22 = $t42;
$t43 = __loadI32((($l13 + 64) & 0xFFFFFFFF));
$l23 = $t43;
$t44 = __loadI32((($l13 + 60) & 0xFFFFFFFF));
$l24 = $t44;
$t45 = __loadI32((($l13 + 56) & 0xFFFFFFFF));
$l25 = $t45;
$t46 = __loadI32((($l13 + 52) & 0xFFFFFFFF));
$l26 = $t46;
$t47 = __loadI64((($l13 + 40) & 0xFFFFFFFF));
$l7 = $t47;
__storeI64($l9 + 704, $l7);
$t48 = __loadI64((($l13 + 32) & 0xFFFFFFFF));
__storeI64($l9 + 696, $t48);
$t49 = __loadI64((($l13 + 24) & 0xFFFFFFFF));
__storeI64($l9 + 688, $t49);
do {
do {
$t50 = ($l7 > 0);
if ($t50) { break 1; }
$t51 = ($l7 !== -5764607523034234880);
if ($t51) { break 2; }
} while (false);
F73::run(($l9 + 688) & 0xFFFFFFFF);
} while (false);
__storeI328($l9 + 744, $l11);
__storeI32($l9 + 712, $l14);
__storeI32($l9 + 740, $l6);
__storeI32($l9 + 736, $l22);
__storeI32($l9 + 732, $l23);
__storeI32($l9 + 728, $l24);
__storeI32($l9 + 724, $l25);
__storeI32($l9 + 720, $l26);
__storeI32($l9 + 716, $l15);
if (($addr = $l0 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t52;
do {
if (($addr = $l0 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = ($t53 !== 0);
if ($t54) { break 1; }
__storeI64($l9 + 792, 0);
__storeI64($l9 + 784, $l20);
__storeI32($l9 + 780, 0);
__storeI32($l9 + 776, $l14);
F2489::run(($l9 + 776) & 0xFFFFFFFF, $l20, $l20);
if (($addr = $l9 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t55;
if (($addr = $l9 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t56;
if (($addr = $l9 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 144, $t57);
__storeI64($l0 + 136, $l7);
__storeI32($l0 + 132, 0);
__storeI32($l0 + 128, $l14);
} while (false);
$t58 = F68::run(($l14 + $l19) & 0xFFFFFFFF, 64, 2263002861);
__copy($__bloodpdfEngineM, $t58, ($l9 + 688) & 0xFFFFFFFF, 64);
break 2;
} while (false);
$l11 = (((($l20 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
} while (false);
$t59 = F74::run(($l9 + 752) & 0xFFFFFFFF, 1, 613034541);
__storeI328($t59, $l11);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l13 = ($l13 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l0 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t61 = !(($l17 ^ \PHP_INT_MIN) < ($t60 ^ \PHP_INT_MIN));
if ($t61) { break 7; }
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t63 = __loadI64((((($t62 + ((($l18 * 40) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l7 = $t63;
if (($addr = $l9 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t64;
if (($addr = $l9 + 752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t65;
if (($addr = $l9 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = (int)(($t66 === 0));
break 2;
} while (false);
if (($addr = $l4 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t67;
F282::run(($l9 + 8) & 0xFFFFFFFF, 64, $l10, 3271776333);
__storeI64($l9 + 784, 0);
__storeI32($l9 + 780, 0);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 792, $t68);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l9 + 776, $t69);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t70 = ($l10 === 0);
if ($t70) { break 2; }
$t71 = F2488::run($l0, $l11);
$l19 = $t71;
$t72 = __loadI64((($l11 + 40) & 0xFFFFFFFF));
$l7 = $t72;
__storeI64($l9 + 704, $l7);
$t73 = __loadI64((($l11 + 24) & 0xFFFFFFFF));
__storeI64($l9 + 688, $t73);
$t74 = __loadI64((($l11 + 32) & 0xFFFFFFFF));
__storeI64($l9 + 696, $t74);
$t75 = __loadI32((($l11 + 72) & 0xFFFFFFFF));
$l13 = $t75;
$t76 = __loadI32((($l11 + 68) & 0xFFFFFFFF));
$l14 = $t76;
$t77 = __loadI32((($l11 + 64) & 0xFFFFFFFF));
$l8 = $t77;
$t78 = __loadI32((($l11 + 60) & 0xFFFFFFFF));
$l15 = $t78;
$t79 = __loadI32((($l11 + 56) & 0xFFFFFFFF));
$l6 = $t79;
$t80 = __loadI32((($l11 + 52) & 0xFFFFFFFF));
$l22 = $t80;
$t81 = __loadI328U((($l11 + 76) & 0xFFFFFFFF));
$l23 = $t81;
$t82 = __loadI32((($l11 + 48) & 0xFFFFFFFF));
$l24 = $t82;
do {
do {
$t83 = ($l7 > 0);
if ($t83) { break 1; }
$t84 = ($l7 !== -5764607523034234880);
if ($t84) { break 2; }
} while (false);
F73::run(($l9 + 688) & 0xFFFFFFFF);
} while (false);
__storeI328($l9 + 744, $l23);
__storeI32($l9 + 712, $l24);
__storeI32($l9 + 740, $l13);
__storeI32($l9 + 736, $l14);
__storeI32($l9 + 732, $l8);
__storeI32($l9 + 728, $l15);
__storeI32($l9 + 724, $l6);
__storeI32($l9 + 720, $l22);
__storeI32($l9 + 716, $l19);
$t85 = F68::run(($l9 + 776) & 0xFFFFFFFF, 64, 3271776333);
__copy($__bloodpdfEngineM, $t85, ($l9 + 688) & 0xFFFFFFFF, 64);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l11 = ($l11 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l22 = 1;
if (($addr = $l9 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t86;
if (($addr = $l9 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t87;
F2490::run(($l9 + 752) & 0xFFFFFFFF, $l0, (($l7 === 0)) ? 1298688 : $l11, $l7, 1);
if (($addr = $l9 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2491::run($l11, $l7, $t88);
$t89 = F903::run($l0, ($l9 + 752) & 0xFFFFFFFF);
$l11 = $t89;
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t90;
$t91 = F74::run(($l1 + 192) & 0xFFFFFFFF, 4, 2195142141);
__storeI32($t91, $l11);
$l8 = 0;
$l21 = 0;
} while (false);
F1119::run($l3, $l2);
F98::run($l2, 1094001, 2);
$t92 = __loadI328U((($l4 + 296) & 0xFFFFFFFF));
F1434::run($l0, $l1, $l2, $t92);
$l11 = ($l4 + 293) & 0xFFFFFFFF;
if (($addr = $l4 + 299) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t93 = \ord($__bloodpdfEngineM[$addr]);
$t94 = $t93;
if ($t94) { break 6; }
$l15 = 0;
if (($addr = $l4 + 298) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t95 = \ord($__bloodpdfEngineM[$addr]);
$t96 = ($t95 !== 1);
if ($t96) { break 11; }
$t97 = __loadI64((($l4 + 136) & 0xFFFFFFFF));
$l20 = $t97;
$t98 = __loadI64((($l4 + 128) & 0xFFFFFFFF));
$t99 = (((($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $t98) === 0);
if ($t99) { break 11; }
F2492::run($l2, ($l4 + 120) & 0xFFFFFFFF);
break 10;
} while (false);
$l23 = ($l4 + 293) & 0xFFFFFFFF;
$l13 = 0;
$t100 = __loadI328U((($l4 + 296) & 0xFFFFFFFF));
$l11 = $t100;
$l14 = (int)(($l11 !== 0));
do {
do {
if (($addr = $l4 + 288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t101 = \ord($__bloodpdfEngineM[$addr]);
$t102 = $t101;
if ($t102) { break 1; }
$l15 = 0;
$l22 = $l11;
if (($addr = $l4 + 303) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t103 = \ord($__bloodpdfEngineM[$addr]);
$t104 = (($l14 & $t103) !== 1);
if ($t104) { break 2; }
if (($addr = $l23) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t105;
$l22 = $l13 >> (24 & 31);
$l15 = 1;
break 2;
} while (false);
$t106 = __loadI6432U($l4 + 288);
$l20 = $t106;
$l19 = (($l20 & 0xFFFFFFFF)) & 255;
$l15 = (int)(($l19 === 1));
$t107 = __loadI648U((($l4 + 292) & 0xFFFFFFFF));
$l13 = ((__shru64(($l20 | ($t107 << (32 & 63))), 8)) & 0xFFFFFFFF);
$t108 = $l19;
if ($t108) { break 7; }
$l22 = $l11;
} while (false);
$l25 = 1;
do {
if (($addr = $l4 + 303) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t109 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t109;
$t110 = (($l14 & $l19) !== 1);
if ($t110) { break 1; }
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t111 * (0.03125);
break 9;
} while (false);
$l27 = 0.0;
$t112 = $l19 & 1;
if ($t112) { break 8; }
break 7;
} while (false);
F45::run(306517270, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(306517270, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(306517270, 140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(306517270, 166);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F98::run($l2, 1094932, 39);
break 4;
} while (false);
if (($addr = $l4 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t113;
$l22 = $l11;
} while (false);
if (($addr = $l4 + 301) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t114 = \ord($__bloodpdfEngineM[$addr]);
$l25 = $t114;
} while (false);
if (($addr = $l4 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t115;
do {
$t116 = __loadI64((($l4 + 136) & 0xFFFFFFFF));
$l20 = $t116;
$t117 = __loadI64((($l4 + 128) & 0xFFFFFFFF));
$l20 = (($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $t117;
$t118 = ($l20 !== 0);
if ($t118) { break 1; }
$t119 = __loadI64((($l4 + 152) & 0xFFFFFFFF));
$t120 = ($t119 === 0);
if ($t120) { break 4; }
} while (false);
do {
$l19 = ($l15 & ((int)(($l13 > 16777215)))) & ((int)(($l27 > (0.0))));
if (($addr = $l4 + 302) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t121 = \ord($__bloodpdfEngineM[$addr]);
$t122 = (($l19 & ($l14 & $t121)) !== 1);
if ($t122) { break 1; }
__copy($__bloodpdfEngineM, ($l9 + 344) & 0xFFFFFFFF, $l4, 312);
F1424::run(($l9 + 344) & 0xFFFFFFFF);
__storeI328($l9 + 646, 0);
__storeI32($l9 + 637, 0);
F1450::run($l0, $l1, $l2, $l3, ($l9 + 344) & 0xFFFFFFFF, $l5, $l6, $l7, $l8);
F125::run(($l9 + 344) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l9 + 32) & 0xFFFFFFFF, $l4, 312);
F1424::run(($l9 + 32) & 0xFFFFFFFF);
__storeI32($l9 + 321, 0);
__storeI328($l9 + 320, 0);
__storeI328($l9 + 334, 0);
__storeI64($l9 + 296, 0);
F1450::run($l0, $l1, $l2, $l3, ($l9 + 32) & 0xFFFFFFFF, $l5, $l6, $l7, $l8);
F125::run(($l9 + 32) & 0xFFFFFFFF);
break 4;
} while (false);
$l29 = 1.0;
$l30 = 1.0;
do {
$t123 = ($l11 === 0);
if ($t123) { break 1; }
$l30 = __fdiv(((float)$l22), (255.0));
} while (false);
$l24 = 1;
do {
$t124 = (($l15 & $l19) !== 1);
if ($t124) { break 1; }
$l29 = __fdiv(((float)($l13 >> (24 & 31))), (255.0));
} while (false);
$l14 = $l19 ^ 1;
$l15 = (int)(($l11 === 0));
do {
do {
$t125 = ($l11 === 0);
if ($t125) { break 1; }
$t126 = ($l22 !== 255);
if ($t126) { break 2; }
} while (false);
$l24 = $l19 & ((int)(($l29 < (0.999))));
} while (false);
$l22 = $l15 & $l14;
$l31 = \abs($l28);
$l14 = 1;
do {
if (($addr = $l4 + 299) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t127 = \ord($__bloodpdfEngineM[$addr]);
$l32 = $t127;
$t128 = $l32;
if ($t128) { break 1; }
if (($addr = $l4 + 298) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t129 = \ord($__bloodpdfEngineM[$addr]);
$l14 = ((int)(($l20 !== 0))) & $t129;
} while (false);
$l15 = $l22 | $l24;
$l26 = (int)(($l31 > (0.0001)));
$l18 = ($l19 | $l15) | $l26;
do {
do {
$l15 = ($l19 | ($l15 | $l14)) | $l26;
$t130 = ($l15 !== 1);
if ($t130) { break 1; }
F1119::run($l3, $l2);
do {
$t131 = ($l18 === 0);
if ($t131) { break 1; }
F98::run($l2, 1094001, 2);
} while (false);
do {
$t132 = ($l24 === 0);
if ($t132) { break 1; }
$t133 = F896::run($l0, $l1, $l30, $l29);
F1426::run($l2, $t133);
} while (false);
do {
$t134 = ($l14 === 0);
if ($t134) { break 1; }
do {
$t135 = ($l32 === 0);
if ($t135) { break 1; }
F98::run($l2, 1094932, 39);
break 2;
} while (false);
F2492::run($l2, ($l4 + 120) & 0xFFFFFFFF);
} while (false);
do {
$t136 = ($l11 === 0);
if ($t136) { break 1; }
F1442::run($l2, $l23);
} while (false);
do {
$t137 = ($l19 === 0);
if ($t137) { break 1; }
__storeI32($l9 + 28, $l13);
F1445::run($l2, ($l9 + 28) & 0xFFFFFFFF);
F729::run($l2, $l27);
F98::run($l2, 1093922, 3);
$t138 = __loadI32((($l25 << (2 & 31)) & 0xFFFFFFFF) + 1244432);
F98::run($l2, $t138, 4);
} while (false);
if (($addr = $l4 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t139;
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t140;
F2493::run($l2, 1244136, $l13, $l29);
do {
$t141 = ($l22 === 0);
if ($t141) { break 1; }
F98::run($l2, 1093974, 5);
break 3;
} while (false);
$t142 = ($l19 === 0);
if ($t142) { break 2; }
F98::run($l2, ($l11) ? 1093980 : 1093986, 5);
break 2;
} while (false);
F1471::run($l3, $l2, $l23);
if (($addr = $l4 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t143;
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t144;
F2225::run($l3, $l2, $l13, $l29);
} while (false);
do {
if (($addr = $l1 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t145 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 273) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t146 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t145 & ($t146 ^ 1);
$t147 = (($l22 & 1) === 0);
if ($t147) { break 1; }
if (($addr = $l4 + 284) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1415::run($l1, $l2, $t148);
} while (false);
do {
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t149;
$t150 = ($l27 == (0.0));
if ($t150) { break 1; }
F1456::run($l2, $l27);
F98::run($l2, 1094806, 4);
} while (false);
do {
do {
do {
do {
$t151 = ($l8 === 0);
if ($t151) { break 1; }
$t152 = ($l13 < 14);
if ($t152) { break 3; }
$t153 = ($l13 < $l8);
if ($t153) { break 2; }
break 3;
} while (false);
$t154 = F1416::run($l6, $l7, $l13);
$t155 = (($t154 & 1) === 0);
if ($t155) { break 2; }
} while (false);
$l11 = 1;
$t156 = __loadI64((($l4 + 152) & 0xFFFFFFFF));
$t157 = ($t156 !== 0);
if ($t157) { break 2; }
} while (false);
$l11 = 0;
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t158;
$t159 = ($l30 == (0.0));
if ($t159) { break 1; }
F729::run($l2, $l30);
F98::run($l2, 1093917, 4);
} while (false);
do {
do {
$t160 = ($l15 === 0);
if ($t160) { break 1; }
do {
do {
$t161 = (((int)(($l31 > (0.0001)))) === 0);
if ($t161) { break 1; }
F98::run($l2, 1093849, 4);
F729::run($l2, $l28);
F98::run($l2, 1093628, 3);
break 2;
} while (false);
F98::run($l2, 1093623, 8);
} while (false);
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t162;
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t163;
F729::run($l2, $l31);
F99::run($l2, 32);
F729::run($l2, $l5 - $l28);
F98::run($l2, 1094062, 4);
break 2;
} while (false);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t164;
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t165;
F2226::run($l3, $l2, $l31, $l5 - $l28);
} while (false);
F1469::run($l2, $l4, $l11, 0);
do {
$t166 = ($l27 == (0.0));
if ($t166) { break 1; }
F98::run($l2, 1094805, 5);
} while (false);
do {
do {
do {
$t167 = $l11;
if ($t167) { break 1; }
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t169 = ($t168 == (0.0));
if ($t169) { break 3; }
$l11 = 1093916;
break 2;
} while (false);
if (($addr = $l4 + 300) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t170 = \ord($__bloodpdfEngineM[$addr]);
$t171 = ($t170 !== 1);
if ($t171) { break 2; }
$t172 = __loadI64((($l4 + 200) & 0xFFFFFFFF));
$l7 = $t172;
$t173 = ($l7 === 0);
if ($t173) { break 2; }
$l11 = 0;
do {
$t174 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$t175 = ($t174 === 0);
if ($t175) { break 1; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $t176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t177 = \ord($__bloodpdfEngineM[$addr]);
$t178 = ($t177 !== 1);
if ($t178) { break 1; }
F98::run($l2, 1093974, 5);
$l11 = 1;
} while (false);
$l27 = $l5 - $l28;
do {
do {
$t179 = ($l15 === 0);
if ($t179) { break 1; }
F1470::run($l2, $l4, $l27);
break 2;
} while (false);
if (($addr = $l4 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1478::run($l3, $l2, $t180, $l7, $l31, $l27);
} while (false);
$t181 = ($l11 === 0);
if ($t181) { break 2; }
$l11 = 1093995;
} while (false);
F98::run($l2, $l11, 5);
} while (false);
do {
$t182 = (($l22 & 1) === 0);
if ($t182) { break 1; }
F98::run($l2, 1094912, 4);
} while (false);
do {
$t183 = ($l15 === 0);
if ($t183) { break 1; }
do {
$t184 = ($l19 === 0);
if ($t184) { break 1; }
F98::run($l2, 1093995, 5);
} while (false);
F98::run($l2, 1094815, 3);
do {
$t185 = ($l14 === 0);
if ($t185) { break 1; }
F98::run($l2, 1094912, 4);
} while (false);
do {
$t186 = ($l18 === 0);
if ($t186) { break 1; }
F98::run($l2, 1094861, 2);
break 2;
} while (false);
__storeI3216($l3 + 52, 257);
__storeI32($l3 + 48, $l13);
__storeF64($l3 + 24, $l29);
if (($addr = $l4 + 293) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t187 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l3 + 56, $t187);
if (($addr = $l4 + 294) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l3 + 57, $t188);
} while (false);
$t189 = __loadI64((($l4 + 32) & 0xFFFFFFFF));
$l7 = $t189;
$t190 = ($l7 === 0);
if ($t190) { break 3; }
do {
if (($addr = $l1 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t191 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 273) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t192 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t191 & ($t192 ^ 1);
$t193 = (($l19 & 1) === 0);
if ($t193) { break 1; }
F98::run($l3, 1094917, 14);
} while (false);
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t194;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t195 = ($l7 === 0);
if ($t195) { break 2; }
F1449::run($l0, $l1, $l3, $l11, $l5);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l11 = ($l11 + 616) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t196 = (($l19 & 1) === 0);
if ($t196) { break 1; }
F98::run($l3, 1094912, 4);
} while (false);
if (($addr = $l3 + 54) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t197 = \ord($__bloodpdfEngineM[$addr]);
$t198 = $t197;
if ($t198) { break 3; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t200;
$l11 = (int)(($l7 === 0));
F212::run($l2, ($l11) ? 1298688 : $t199, $l7);
$t201 = $l11;
if ($t201) { break 3; }
__storeI64($l3 + 8, 0);
break 3;
} while (false);
$l15 = 1;
} while (false);
F1442::run($l2, $l11);
F1445::run($l2, $l11);
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t202;
F2493::run($l2, 1244256, $l7, $l31);
do {
if (($addr = $l1 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t203 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 273) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t204 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t203 & ($t204 ^ 1);
$t205 = (($l23 & 1) === 0);
if ($t205) { break 1; }
if (($addr = $l4 + 284) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1415::run($l1, $l2, $t206);
} while (false);
do {
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t207;
$t208 = ($l33 == (0.0));
if ($t208) { break 1; }
F1456::run($l2, $l33);
F98::run($l2, 1094806, 4);
} while (false);
F98::run($l2, 1093623, 8);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t209;
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $l5 - $t210;
F1444::run($l2, $l29, $l30, 1244208);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t211;
F1600::run(($l9 + 656) & 0xFFFFFFFF, $l4, $l7);
if (($addr = $l9 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t212;
if (($addr = $l9 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t213;
if (($addr = $l9 + 664) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t214;
if (($addr = $l9 + 656) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t215 = \ord($__bloodpdfEngineM[$addr]);
$l0 = $t215;
if (($addr = $l4 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t216;
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t217;
$t218 = F1616::run((($l17 === 0)) ? 1298688 : $l11, $l17);
$l19 = $t218;
do {
do {
if (($addr = $l4 + 300) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t219 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t219;
$t220 = $l6;
if ($t220) { break 1; }
$t221 = __loadI64((($l4 + 200) & 0xFFFFFFFF));
$l12 = $t221;
$t222 = ($l12 === 0);
if ($t222) { break 1; }
$l35 = 0.0;
do {
$l3 = $l0 & 1;
$t223 = ($l3 === 0);
if ($t223) { break 1; }
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = __fdiv(($t224 * (1000.0)), $l31);
} while (false);
$l1 = (($l21 === 0)) ? 1298688 : $l8;
$l0 = 0;
$l20 = 0;
$l13 = 0;
$l19 = 0;
$l27 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t225 = ($l7 === $l20);
if ($t225) { break 1; }
$l5 = 0.0;
do {
$t226 = !(($l20 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t226) { break 1; }
if (($addr = $l4 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t228 = __loadF32((($t227 + $l13) & 0xFFFFFFFF));
$l5 = __fdiv(($l31 * $t228), (1000.0));
} while (false);
$t229 = (((int)(((\abs(($l5 - $l27))) > (0.001)))) === 0);
if ($t229) { break 2; }
do {
$t230 = (($l0 & 1) === 0);
if ($t230) { break 1; }
F98::run($l2, 1094878, 5);
} while (false);
F729::run($l2, $l5);
F98::run($l2, 1093932, 4);
$l27 = $l5;
break 3;
} while (false);
do {
$t231 = ($l34 === 0);
if ($t231) { break 1; }
F85::run($l14);
} while (false);
do {
$t232 = (($l0 & 1) === 0);
if ($t232) { break 1; }
F98::run($l2, 1094878, 5);
} while (false);
$t233 = (((int)(((\abs($l27)) > (0.001)))) === 0);
if ($t233) { break 7; }
F98::run($l2, 1093931, 5);
break 7;
} while (false);
$t234 = $l0 & 1;
if ($t234) { break 2; }
} while (false);
F98::run($l2, 1068337, 2);
break 2;
} while (false);
F99::run($l2, 60);
} while (false);
if (($addr = $l4 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t236 = __loadI328U((($t235 + $l19) & 0xFFFFFFFF));
$t237 = F2494::run($t236, $l1, $l21);
F1793::run($l2, $t237);
F99::run($l2, 62);
do {
$l10 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$t238 = !(($l10 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t238) { break 1; }
$l28 = 0.0;
$l5 = 0.0;
do {
$t239 = !(($l20 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t239) { break 1; }
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t240;
} while (false);
do {
$t241 = ($l3 === 0);
if ($t241) { break 1; }
$t242 = !(($l20 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t242) { break 7; }
$t243 = __loadI328U((($l14 + $l19) & 0xFFFFFFFF));
$l28 = ($t243) ? $l35 : (0.0);
} while (false);
$l5 = $l5 + $l28;
$t244 = (((int)(((\abs($l5)) > (0.001)))) === 0);
if ($t244) { break 1; }
F99::run($l2, 32);
F729::run($l2, -$l5);
F99::run($l2, 32);
} while (false);
$l13 = ($l13 + 4) & 0xFFFFFFFF;
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$l0 = 1;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l20 = $l10;
continue 1;
}
} while (false);
do {
do {
do {
do {
$t245 = $l19 & 1;
if ($t245) { break 1; }
$t246 = $l0 & 1;
if ($t246) { break 2; }
do {
$t247 = ($l34 === 0);
if ($t247) { break 1; }
F85::run($l14);
} while (false);
F99::run($l2, 60);
$l19 = (($l21 === 0)) ? 1298688 : $l8;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t248 = ($l7 === 0);
if ($t248) { break 5; }
if (($addr = $l4 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t250 = __loadI328U((($t249 + $l11) & 0xFFFFFFFF));
$t251 = F2494::run($t250, $l19, $l21);
F1793::run($l2, $t251);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l28 = 0.0;
$t252 = (($l0 & 1) === 0);
if ($t252) { break 2; }
} while (false);
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = __fdiv(($t253 * (1000.0)), $l31);
} while (false);
F98::run($l2, 1068337, 2);
$l13 = (($l21 === 0)) ? 1298688 : $l8;
$l20 = 0;
$l19 = 0;
$l0 = $l0 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t254 = ($l7 !== $l20);
if ($t254) { break 1; }
do {
$t255 = ($l34 === 0);
if ($t255) { break 1; }
F85::run($l14);
} while (false);
F98::run($l2, 1094870, 6);
break 4;
} while (false);
if (($addr = $l4 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t257 = __loadI328U((($t256 + $l19) & 0xFFFFFFFF));
$t258 = F2494::run($t257, $l13, $l21);
F1793::run($l2, $t258);
do {
$l10 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$t259 = !(($l10 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t259) { break 1; }
$l27 = 0.0;
$l5 = 0.0;
do {
$t260 = !(($l20 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t260) { break 1; }
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t261;
} while (false);
do {
$t262 = ($l0 === 0);
if ($t262) { break 1; }
$t263 = !(($l20 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t263) { break 8; }
$t264 = __loadI328U((($l14 + $l19) & 0xFFFFFFFF));
$l27 = ($t264) ? $l28 : (0.0);
} while (false);
$l5 = $l5 + $l27;
$t265 = (((int)(((\abs($l5)) > (0.001)))) === 0);
if ($t265) { break 1; }
F98::run($l2, 1093514, 2);
F729::run($l2, -$l5);
F98::run($l2, 1068468, 2);
} while (false);
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l20 = $l10;
continue 1;
}
} while (false);
F98::run($l2, 1094119, 5);
} while (false);
do {
$t266 = ($l33 == (0.0));
if ($t266) { break 1; }
F98::run($l2, 1094805, 5);
} while (false);
do {
$t267 = ($l6 === 0);
if ($t267) { break 1; }
$t268 = __loadI64((($l4 + 200) & 0xFFFFFFFF));
$l16 = $t268;
$t269 = ($l16 === 0);
if ($t269) { break 1; }
$t270 = __loadI64((($l4 + 104) & 0xFFFFFFFF));
$l7 = $t270;
$t271 = ($l7 === 0);
if ($t271) { break 1; }
$l0 = (($l21 === 0)) ? 1298688 : $l8;
$l34 = (\is_int($v64 = $l7 * 3) ? $v64 : __mul64($l7, 3));
$l19 = 0;
$l11 = 4;
$t272 = F1477::run($l29);
$l17 = $t272;
$t273 = F1477::run($l30);
$l12 = $t273;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t274 = !__ltu64(((\is_int($v64 = $l7 + 2) ? $v64 : __add64($l7, 2))), $l16);
if ($t274) { break 2; }
$t275 = ($l34 === $l7);
if ($t275) { break 2; }
if (($addr = $l4 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t276 + $l11) & 0xFFFFFFFF;
$t277 = __loadF32((($l13 + 4294967292) & 0xFFFFFFFF));
$t278 = F1477::run($l29 + $t277);
$l20 = $t278;
$t279 = __loadF32($l13);
$t280 = F1477::run($l30 + $t279);
$l10 = $t280;
$t281 = (int)(($l20 < $l17));
$l17 = (\is_int($v64 = $l20 - $l17) ? $v64 : __sub64($l20, $l17));
$t282 = ($t281 !== ((int)(($l17 < 0))));
if ($t282) { break 6; }
F2066::run($l2, $l17);
F99::run($l2, 32);
$l17 = (\is_int($v64 = $l10 - $l12) ? $v64 : __sub64($l10, $l12));
$t283 = (((int)(($l10 < $l12))) !== ((int)(($l17 < 0))));
if ($t283) { break 7; }
F2066::run($l2, $l17);
F98::run($l2, 1068327, 4);
if (($addr = $l4 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t285 = __loadI328U((($t284 + $l19) & 0xFFFFFFFF));
$t286 = F2494::run($t285, $l0, $l21);
F1793::run($l2, $t286);
F98::run($l2, 1094114, 4);
$l11 = ($l11 + 12) & 0xFFFFFFFF;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 3) ? $v64 : __add64($l7, 3));
$l12 = $l10;
$l17 = $l20;
continue 1;
}
} while (false);
do {
$t287 = $l22;
if ($t287) { break 1; }
F85::run($l8);
} while (false);
do {
$t288 = (($l23 & 1) === 0);
if ($t288) { break 1; }
F98::run($l2, 1094912, 4);
} while (false);
F98::run($l2, 1094815, 3);
do {
$t289 = ($l15 === 0);
if ($t289) { break 1; }
F98::run($l2, 1094912, 4);
} while (false);
F98::run($l2, 1094861, 2);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 800) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1097571070, 271);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1097571070, 371);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1097571070, 499);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1097571070, 507);
throw new \RuntimeException('wasm trap: unreachable');
}
}
