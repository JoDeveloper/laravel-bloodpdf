<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1541 {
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
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 688) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
do {
if (($addr = $l3 + 3057) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
if (($addr = $l3 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l5 = 44 >> ($t2 & 31);
} while (false);
do {
do {
if (($addr = $l3 + 3053) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t3;
$t4 = $l6;
if ($t4) { break 1; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
__storeI64($l4 + 496, $l7);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 488, $t6);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 480, $t7);
do {
$t8 = ($l7 > 0);
if ($t8) { break 1; }
$t9 = ($l7 !== -5764607523034234880);
if ($t9) { break 3; }
} while (false);
F73::run(($l4 + 480) & 0xFFFFFFFF);
break 2;
} while (false);
F924::run(($l4 + 96) & 0xFFFFFFFF, $l2, $l6, 1244976);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 496, $t10);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 488, $t11);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 480, $t12);
} while (false);
if (($addr = $l4 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 680, $t13);
if (($addr = $l4 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 672, $t14);
if (($addr = $l4 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 664, $t15);
do {
do {
do {
$t16 = (($l5 & 1) === 0);
if ($t16) { break 1; }
if (($addr = $l3 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t17;
F1350::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 664) & 0xFFFFFFFF, $l8);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t18;
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t19;
if (($addr = $l4 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t20;
if (($addr = $l4 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t21;
if (($addr = $l4 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = ($t22 >= 1);
if ($t23) { break 2; }
break 3;
} while (false);
if (($addr = $l3 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t24;
if (($addr = $l3 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1351::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 664) & 0xFFFFFFFF, $l8, $t25);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t26;
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t27;
if (($addr = $l4 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t28;
if (($addr = $l4 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t29;
if (($addr = $l4 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t31 = ($t30 < 1);
if ($t31) { break 2; }
} while (false);
F64::run(($l4 + 664) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 640, $l6);
__storeI32($l4 + 644, $l2);
__storeI64($l4 + 648, $l9);
__storeI64($l4 + 656, $l7);
do {
do {
$t32 = (((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l9) !== 0);
if ($t32) { break 1; }
do {
$t33 = ($l7 < 1);
if ($t33) { break 1; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 40);
break 2;
} while (false);
$t34 = F1369::run($l1, $l3);
$l10 = $t34;
do {
$t35 = (($l5 & 1) === 0);
if ($t35) { break 1; }
$t36 = F341::run(($l4 + 640) & 0xFFFFFFFF, 1233432);
$t37 = (($t36 & 1) === 0);
if ($t37) { break 1; }
if (($addr = $l3 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t38;
F1236::run(($l4 + 456) & 0xFFFFFFFF, ($l4 + 640) & 0xFFFFFFFF, 10);
do {
if (($addr = $l4 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t40 = ($t39 < 1);
if ($t40) { break 1; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
} while (false);
$l12 = 0.0;
$l13 = 0;
if (($addr = $l4 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t41;
if (($addr = $l4 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t42;
if (($addr = $l4 + 456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t43;
$l17 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t44 = ($l13 === $l15);
if ($t44) { break 1; }
$l5 = ($l16 + (__mul32((($l13 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t45;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t46;
$l19 = 0.0;
$l7 = 0;
break 2;
} while (false);
F344::run($l16, $l15, $l14);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l17);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
__storeF64($l0, ((($l8 & 255) === 2)) ? $l17 : $l12);
break 4;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = $l7;
$l2 = ($l20 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l7;
$t47 = ($l18 === $l9);
if ($t47) { break 2; }
$l7 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (((($t49 < -6917529027641081856)) ? $l5 : $t48) + $l2) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t50 = \ord($__bloodpdfEngineM[$addr]);
$t51 = ($t50 !== 9);
if ($t51) { continue 1; }
break;
}
do {
$t52 = !(($l20 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t52) { break 1; }
F521::run(($l4 + 24) & 0xFFFFFFFF, $l5, $l20, $l9, 1, 2881453821);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 632, $t53);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 624, $t54);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 616, $t55);
$t56 = F1624::run($l1, $l10, $l3, ($l4 + 616) & 0xFFFFFFFF);
$l21 = $t56;
$l19 = $l19 + $l21;
$t57 = ($l12 > $l21);
if ($t57) { break 1; }
$t58 = ($l21 != $l21);
if ($t58) { break 1; }
do {
$t59 = ($l12 == $l21);
if ($t59) { break 1; }
$l12 = $l21;
break 2;
} while (false);
$l12 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
} while (false);
$t60 = (((int)(($l11 > (0.001)))) === 0);
if ($t60) { continue 2; }
$l19 = $l11 * ((\floor((__fdiv(($l19 + (0.001)), $l11)))) + (1.0));
continue 2;
} while (false);
break;
}
do {
$t61 = !(($l20 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t61) { break 1; }
F521::run($l4, $l5, $l20, $l18, 1, 2881453821);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 608, $t62);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 600, $t63);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 592, $t64);
$t65 = F1624::run($l1, $l10, $l3, ($l4 + 592) & 0xFFFFFFFF);
$l21 = $t65;
$l19 = $l19 + $l21;
$t66 = ($l12 > $l21);
if ($t66) { break 1; }
$t67 = ($l21 != $l21);
if ($t67) { break 1; }
do {
$t68 = ($l12 == $l21);
if ($t68) { break 1; }
$l12 = $l21;
break 2;
} while (false);
$l12 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
} while (false);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$t69 = ($l17 > $l19);
if ($t69) { continue 1; }
$t70 = ($l19 != $l19);
if ($t70) { continue 1; }
$l17 = (($l17 == $l19)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l17))[1]))))[1]) : $l19;
continue 1;
}
} while (false);
do {
do {
do {
$t71 = (($l8 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t71 === 0) { break 1; } elseif ($t71 === 1) { break 2; } else { break 3; }
} while (false);
$t72 = F1624::run($l1, $l10, $l3, ($l4 + 640) & 0xFFFFFFFF);
$l19 = $t72;
do {
if (($addr = $l4 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t74 = ($t73 < 1);
if ($t74) { break 1; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
} while (false);
do {
$t75 = ($l10 < 14);
if ($t75) { break 1; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t77 = !__ltu64(((($l10 + 4294967282) & 0xFFFFFFFF)), $t76);
if ($t77) { break 1; }
$l19 = (($l19 <= (0.0))) ? $l19 : ((\ceil((($l19 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
} while (false);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l19);
__storeF64($l0, $l19);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
break 3;
} while (false);
F1236::run(($l4 + 568) & 0xFFFFFFFF, ($l4 + 640) & 0xFFFFFFFF, 10);
do {
if (($addr = $l4 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t79 = ($t78 < 1);
if ($t79) { break 1; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
} while (false);
$l12 = 0.0;
$l7 = 0;
if (($addr = $l4 + 568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t80;
if (($addr = $l4 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t81;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ($l2 + (__mul32((($l7 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t82 = ($l9 === $l7);
if ($t82) { break 2; }
$t83 = F1624::run($l1, $l10, $l3, $l5);
$l19 = $t83;
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$t84 = ($l12 > $l19);
if ($t84) { continue 1; }
$t85 = ($l19 != $l19);
if ($t85) { continue 1; }
break;
}
$l12 = (($l12 == $l19)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1]) : $l19;
continue 2;
} while (false);
break;
}
if (($addr = $l4 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l2, $l9, $t86);
do {
$t87 = ($l10 < 14);
if ($t87) { break 1; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t89 = !__ltu64(((($l10 + 4294967282) & 0xFFFFFFFF)), $t88);
if ($t89) { break 1; }
$l12 = (($l12 <= (0.0))) ? $l12 : ((\ceil((($l12 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
} while (false);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l12);
__storeF64($l0, $l12);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
break 2;
} while (false);
$l22 = -1.0;
$l15 = 0;
$l23 = 0;
$l24 = 0.0;
$l17 = 0.0;
$l12 = 0.0;
$l21 = 0.0;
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
if (($addr = $l4 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t90;
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l7 < -6917529027641081856));
$l9 = ($l5) ? (((($l7 >> 56) & 255)) & 31) : $t91;
$t92 = (($l9 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t92) { break 1; }
$t93 = F2346::run(($l4 + 640) & 0xFFFFFFFF, $l15, 10);
$l7 = $t93;
$t94 = (($l7 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t94) { break 4; }
$t95 = (($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t95) { break 4; }
if (($addr = $l4 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l5) ? (($l4 + 640) & 0xFFFFFFFF) : $t96;
do {
$t97 = ($l15 === $l9);
if ($t97) { break 1; }
$t98 = __loadI328S((($l5 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t99 = (($t98 >= 0x80000000 ? $t98 - 0x100000000 : $t98) <= __s32(4294967231));
if ($t99) { break 6; }
} while (false);
do {
$l25 = (int)(($l7 === $l9));
$t100 = $l25;
if ($t100) { break 1; }
$t101 = __loadI328S((($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t102 = (($t101 >= 0x80000000 ? $t101 - 0x100000000 : $t101) <= __s32(4294967231));
if ($t102) { break 7; }
} while (false);
__storeI64($l4 + 448, -5764607523034234880);
__storeI32($l4 + 436, 0);
$l18 = (\is_int($v64 = $l7 - $l15) ? $v64 : __sub64($l7, $l15));
__storeI64($l4 + 440, $l18);
$l5 = ($l5 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI32($l4 + 432, $l5);
$t103 = F1371::run($l1, $l10, ($l4 + 432) & 0xFFFFFFFF);
$l26 = $t103 & 1;
$t104 = ($l26 === 0);
if ($t104) { break 2; }
__storeI64($l4 + 400, -5764607523034234880);
__storeI64($l4 + 392, $l18);
__storeI32($l4 + 388, 0);
__storeI32($l4 + 384, $l5);
if (($addr = $l3 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t107 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t108 = \ord($__bloodpdfEngineM[$addr]);
$t109 = F1184::run($l1, $l10, ($l4 + 384) & 0xFFFFFFFF, $t105, $t106, $t107, $t108);
$l19 = $t109;
break 3;
} while (false);
do {
$t110 = ($l7 < 1);
if ($t110) { break 1; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
} while (false);
do {
$t111 = ($l10 < 14);
if ($t111) { break 1; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t113 = !__ltu64(((($l10 + 4294967282) & 0xFFFFFFFF)), $t112);
if ($t113) { break 1; }
$l21 = (($l21 <= (0.0))) ? $l21 : ((\ceil((($l21 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
} while (false);
__storeF64($l0 + 24, $l24);
__storeF64($l0 + 16, $l17);
__storeF64($l0 + 8, $l21);
__storeF64($l0, $l12);
__storeI328($l0 + 32, $l23 & 1);
break 9;
} while (false);
__storeI64($l4 + 424, -5764607523034234880);
__storeI64($l4 + 416, $l18);
__storeI32($l4 + 412, 0);
__storeI32($l4 + 408, $l5);
$t114 = F1624::run($l1, $l10, $l3, ($l4 + 408) & 0xFFFFFFFF);
$l19 = $t114;
} while (false);
$t115 = ($l21 > $l19);
if ($t115) { break 4; }
$t116 = ($l19 != $l19);
if ($t116) { break 4; }
$l11 = $l19;
$t117 = ($l21 != $l19);
if ($t117) { break 5; }
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l21))[1]))))[1];
break 5;
} while (false);
F48::run(1440726910, 290);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1440726910, 290);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1440726910, 290);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = $l21;
} while (false);
$l14 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$t118 = F1623::run($l5, $l18);
$l2 = $t118;
do {
do {
if (($addr = $l3 + 3067) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t119 = \ord($__bloodpdfEngineM[$addr]);
$t120 = $t119;
if ($t120) { break 1; }
if (($addr = $l3 + 3062) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t121 = \ord($__bloodpdfEngineM[$addr]);
$t122 = $t121;
if ($t122) { break 1; }
$l27 = 0;
$l28 = $l2 & 1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = $l27;
$t123 = (($l18 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t123) { break 6; }
__storeI64($l4 + 328, -5764607523034234880);
__storeI64($l4 + 320, $l18);
__storeI32($l4 + 316, 0);
__storeI32($l4 + 312, $l5);
$t124 = F2346::run(($l4 + 312) & 0xFFFFFFFF, $l7, 32);
$l9 = $t124;
$t125 = (($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t125) { break 4; }
$t126 = (($l18 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t126) { break 4; }
do {
$t127 = ($l7 === $l18);
if ($t127) { break 1; }
$t128 = __loadI328S((($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t129 = (($t128 >= 0x80000000 ? $t128 - 0x100000000 : $t128) <= __s32(4294967231));
if ($t129) { break 4; }
} while (false);
do {
$l2 = (int)(($l9 === $l18));
$t130 = $l2;
if ($t130) { break 1; }
$t131 = __loadI328S((($l5 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t132 = (($t131 >= 0x80000000 ? $t131 - 0x100000000 : $t131) <= __s32(4294967231));
if ($t132) { break 3; }
} while (false);
$l27 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$t133 = ($l9 === $l7);
if ($t133) { continue 1; }
$l29 = $l7 | $l15;
$l9 = (\is_int($v64 = $l9 - $l7) ? $v64 : __sub64($l9, $l7));
$l6 = ($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = 0;
$l30 = ($l2 & $l25) ^ 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t134 = !(($l13 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t134) { continue 2; }
$l7 = ($l28) ? $l9 : $l13;
$l8 = 0;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t135 = !(($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t135) { break 3; }
__storeI64($l4 + 304, -5764607523034234880);
__storeI64($l4 + 296, $l9);
__storeI32($l4 + 292, 0);
__storeI32($l4 + 288, $l6);
F158::run(($l4 + 536) & 0xFFFFFFFF, ($l4 + 288) & 0xFFFFFFFF, $l7);
if (($addr = $l4 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t136;
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l4 + 536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t137;
$t138 = ($l2 === 8212);
if ($t138) { break 1; }
$t139 = ($l2 !== 173);
if ($t139) { break 2; }
if (($addr = $l3 + 3064) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t140 = \ord($__bloodpdfEngineM[$addr]);
$t141 = $t140;
if ($t141) { break 2; }
$t142 = !(($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t142) { break 13; }
$l16 = 1;
$t143 = ($l22 < (0.0));
if ($t143) { break 3; }
$l2 = $l8;
$l31 = $l22;
break 12;
} while (false);
__storeI64($l4 + 280, -5764607523034234880);
__storeI64($l4 + 272, $l9);
__storeI32($l4 + 268, 0);
__storeI32($l4 + 264, $l6);
$t144 = F1349::run(($l4 + 264) & 0xFFFFFFFF, $l7, $l13);
$t145 = $t144 & 1;
if ($t145) { break 9; }
} while (false);
if (($addr = $l3 + 3063) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t146 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t146;
do {
do {
do {
do {
$t147 = ((($l2 + 4294963643) & 0xFFFFFFFF) < 4294967291);
if ($t147) { break 1; }
$t148 = $l16 & 1;
if ($t148) { break 1; }
$t149 = ($l8 === 3660);
if ($t149) { break 2; }
$t150 = (($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t150) { break 12; }
break 2;
} while (false);
$t151 = $l16 & 1;
if ($t151) { break 2; }
} while (false);
$t152 = F159::run($l2);
$t153 = $t152 & 1;
if ($t153) { break 2; }
break 5;
} while (false);
$t154 = ((($l2 + 4294955007) & 0xFFFFFFFF) < 2);
if ($t154) { break 1; }
$t155 = ($l2 !== 65292);
if ($t155) { break 4; }
} while (false);
do {
$t156 = !(($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t156) { break 1; }
$t157 = F162::run($l2);
$t158 = (($t157 & 1) === 0);
if ($t158) { break 9; }
} while (false);
$l20 = (\is_int($v64 = $l7 + $l20) ? $v64 : __add64($l7, $l20));
$t159 = (($l20 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t159) { break 5; }
$t160 = F160::run($l2);
$t161 = $t160 & 1;
if ($t161) { break 2; }
$t162 = !(($l20 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t162) { break 2; }
__storeI64($l4 + 256, -5764607523034234880);
__storeI64($l4 + 248, $l9);
__storeI32($l4 + 244, 0);
__storeI32($l4 + 240, $l6);
F158::run(($l4 + 520) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF, $l20);
if (($addr = $l4 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t163;
$t164 = ($l16 === 8288);
if ($t164) { break 2; }
$l7 = $l20;
$t165 = F162::run($l16);
$t166 = $t165 & 1;
if ($t166) { break 4; }
$l7 = $l20;
break 9;
} while (false);
$l2 = $l8;
if (($addr = $l3 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t169 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t170 = \ord($__bloodpdfEngineM[$addr]);
$t171 = F1184::run($l1, $l10, 1233312, $t167, $t168, $t169, $t170);
$l31 = $t171;
$l22 = $l31;
break 9;
} while (false);
$l7 = $l20;
break 2;
} while (false);
$l20 = (\is_int($v64 = $l7 + $l20) ? $v64 : __add64($l7, $l20));
$t172 = (($l20 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t172) { break 2; }
$l7 = $l20;
} while (false);
do {
do {
$t173 = ((($l2 + 4294959085) & 0xFFFFFFFF) < 2);
if ($t173) { break 1; }
$t174 = ($l2 === 45);
if ($t174) { break 2; }
$l8 = $l2;
$t175 = ($l2 !== 63);
if ($t175) { continue 4; }
} while (false);
__storeI64($l4 + 232, -5764607523034234880);
__storeI64($l4 + 224, $l9);
__storeI32($l4 + 220, 0);
__storeI32($l4 + 216, $l6);
$l8 = $l2;
$t176 = F1348::run(($l4 + 216) & 0xFFFFFFFF, $l7);
$t177 = (($t176 & 1) === 0);
if ($t177) { continue 3; }
break 6;
} while (false);
$l20 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$t178 = (($l7 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t178) { break 3; }
__storeI64($l4 + 208, -5764607523034234880);
__storeI64($l4 + 200, $l9);
__storeI32($l4 + 196, 0);
__storeI32($l4 + 192, $l6);
$l8 = 45;
$l2 = 45;
$t179 = F1370::run(($l4 + 192) & 0xFFFFFFFF, $l13, $l20);
$t180 = (($t179 & 1) === 0);
if ($t180) { continue 2; }
break 5;
} while (false);
break;
}
F45::run(1440726910, 551);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1440726910, 610);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = $l8;
} while (false);
do {
$t181 = (($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t181) { break 1; }
$l20 = 0;
break 5;
} while (false);
$l31 = 0.0;
$l16 = 0;
} while (false);
$l21 = $l19;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l20 = (\is_int($v64 = $l7 - $l13) ? $v64 : __sub64($l7, $l13));
$t182 = ($l20 === $l18);
if ($t182) { break 1; }
$l8 = ((int)((($l7 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) | ((int)((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))));
do {
$t183 = $l26;
if ($t183) { break 1; }
$t184 = $l8;
if ($t184) { break 8; }
$l2 = ($l6 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t185 = __loadI328S($l2);
$t186 = (($t185 >= 0x80000000 ? $t185 - 0x100000000 : $t185) <= __s32(4294967231));
if ($t186) { break 3; }
do {
$t187 = ($l7 === $l9);
if ($t187) { break 1; }
$t188 = __loadI328S((($l6 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t189 = (($t188 >= 0x80000000 ? $t188 - 0x100000000 : $t188) <= __s32(4294967231));
if ($t189) { break 5; }
} while (false);
__storeI64($l4 + 184, -5764607523034234880);
__storeI64($l4 + 176, $l20);
__storeI32($l4 + 172, 0);
__storeI32($l4 + 168, $l2);
$t190 = F1624::run($l1, $l10, $l3, ($l4 + 168) & 0xFFFFFFFF);
$l21 = $t190;
break 2;
} while (false);
$t191 = $l8;
if ($t191) { break 4; }
$l8 = ($l6 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t192 = __loadI328S($l8);
$t193 = (($t192 >= 0x80000000 ? $t192 - 0x100000000 : $t192) <= __s32(4294967231));
if ($t193) { break 5; }
do {
$t194 = ($l7 === $l9);
if ($t194) { break 1; }
$t195 = __loadI328S((($l6 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t196 = (($t195 >= 0x80000000 ? $t195 - 0x100000000 : $t195) <= __s32(4294967231));
if ($t196) { break 7; }
} while (false);
__storeI64($l4 + 160, -5764607523034234880);
__storeI64($l4 + 152, $l20);
__storeI32($l4 + 148, 0);
__storeI32($l4 + 144, $l8);
if (($addr = $l3 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t197;
if (($addr = $l3 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t199 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t200 = \ord($__bloodpdfEngineM[$addr]);
$t201 = F1184::run($l1, $l10, ($l4 + 144) & 0xFFFFFFFF, $l32, $t198, $t199, $t200);
$l21 = $t201;
$t202 = $l16;
if ($t202) { break 1; }
$t203 = ($l2 === 0);
if ($t203) { break 1; }
$t204 = !(($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t204) { break 1; }
__storeI64($l4 + 136, -5764607523034234880);
__storeI64($l4 + 128, $l9);
__storeI32($l4 + 124, 0);
__storeI32($l4 + 120, $l6);
F158::run(($l4 + 504) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF, $l7);
if (($addr = $l4 + 504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t206 = F94::run($l1, $l10, $l2, $t205, $l32);
$l21 = $l21 + $t206;
} while (false);
$l21 = $l31 + $l21;
$t207 = ($l12 > $l21);
if ($t207) { break 7; }
$t208 = ($l21 != $l21);
if ($t208) { break 7; }
$l31 = $l21;
$t209 = ($l12 != $l21);
if ($t209) { break 8; }
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
break 8;
} while (false);
F52::run(1440726910, 706);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1440726910, 706);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1440726910, 665);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1440726910, 665);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1440726910, 665);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1440726910, 706);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l31 = $l12;
} while (false);
$l17 = ((($l29 | $l13) === 0)) ? $l21 : $l17;
do {
$t210 = ((int)(($l7 !== $l9))) | $l30;
if ($t210) { break 1; }
if (($addr = $l4 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t211;
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = ((int)(($l13 === 0))) & ((int)(($l9 === ((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t212))));
do {
$t213 = ($l16 === 0);
if ($t213) { break 1; }
$l12 = $l31;
$l24 = $l21;
$l7 = $l9;
break 3;
} while (false);
$l20 = 0;
$l12 = $l31;
$l24 = $l21;
$l7 = $l9;
break 4;
} while (false);
$t214 = ($l16 === 0);
if ($t214) { break 2; }
$l12 = $l31;
} while (false);
$l20 = 2;
break 2;
} while (false);
$l20 = 0;
$l12 = $l31;
} while (false);
$l13 = (\is_int($v64 = $l7 + $l20) ? $v64 : __add64($l7, $l20));
$t215 = !(($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t215) { continue 1; }
break;
}
break;
}
F45::run(1440726910, 750);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1440726910, 403);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1440726910, 403);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1440726910, 403);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t216 = !(($l7 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t216) { break 5; }
__storeI64($l4 + 376, -5764607523034234880);
__storeI64($l4 + 368, $l18);
__storeI32($l4 + 364, 0);
__storeI32($l4 + 360, $l5);
F158::run(($l4 + 552) & 0xFFFFFFFF, ($l4 + 360) & 0xFFFFFFFF, $l7);
do {
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (\is_int($v64 = $l7 + $t217) ? $v64 : __add64($l7, $t217));
$t218 = (($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t218) { break 1; }
$t219 = (($l18 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t219) { break 3; }
$l2 = ($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t220 = __loadI328S($l2);
$t221 = (($t220 >= 0x80000000 ? $t220 - 0x100000000 : $t220) <= __s32(4294967231));
if ($t221) { break 4; }
do {
$t222 = ($l9 === $l18);
if ($t222) { break 1; }
$t223 = __loadI328S((($l5 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t224 = (($t223 >= 0x80000000 ? $t223 - 0x100000000 : $t223) <= __s32(4294967231));
if ($t224) { break 6; }
} while (false);
__storeI64($l4 + 352, -5764607523034234880);
__storeI32($l4 + 340, 0);
__storeI32($l4 + 336, $l2);
__storeI64($l4 + 344, (\is_int($v64 = $l9 - $l7) ? $v64 : __sub64($l9, $l7)));
$l7 = $l9;
$t225 = F1624::run($l1, $l10, $l3, ($l4 + 336) & 0xFFFFFFFF);
$l19 = $t225;
$t226 = ($l12 > $l19);
if ($t226) { continue 2; }
$l7 = $l9;
$t227 = ($l19 != $l19);
if ($t227) { continue 2; }
$l12 = (($l12 == $l19)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1]) : $l19;
$l7 = $l9;
continue 2;
} while (false);
break;
}
F45::run(1440726910, 375);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1440726910, 372);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1440726910, 372);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1440726910, 372);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = $l14;
$l21 = $l11;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 688) & 0xFFFFFFFF;
}
}
