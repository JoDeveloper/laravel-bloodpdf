<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1433 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l12 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
if (($addr = $l9 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t0;
$t1 = ($l13 === 0);
if ($t1) { break 1; }
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t2;
$t3 = ($l14 <= (0.0));
if ($t3) { break 1; }
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t4;
$t5 = ($l15 <= (0.0));
if ($t5) { break 1; }
do {
$l16 = $l4 & 1;
$t6 = $l16;
if ($t6) { break 1; }
$t7 = (((int)(($l10 <= (0.25)))) === 0);
if ($t7) { break 1; }
F1432::run($l0, $l1, $l2, $l3, $l5, $l7, $l9, $l11);
break 2;
} while (false);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t8;
do {
do {
$t9 = ($l16 === 0);
if ($t9) { break 1; }
$l18 = $l17;
do {
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t10;
$t11 = ($l17 < $l19);
if ($t11) { break 1; }
$l18 = $l17;
$t12 = ($l19 != $l19);
if ($t12) { break 1; }
$l18 = $l19;
$t13 = ($l17 != $l19);
if ($t13) { break 1; }
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) | (\unpack('q', \pack('e', $l17))[1]))))[1];
} while (false);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t14;
$l21 = $l20;
do {
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t15;
$t16 = ($l20 < $l22);
if ($t16) { break 1; }
$l21 = $l20;
$t17 = ($l22 != $l22);
if ($t17) { break 1; }
$l21 = $l22;
$t18 = ($l20 != $l22);
if ($t18) { break 1; }
$l21 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) | (\unpack('q', \pack('e', $l20))[1]))))[1];
} while (false);
do {
$l14 = $l14 + $l17;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $l19 + $t19;
$t20 = ($l14 > $l17);
if ($t20) { break 1; }
$t21 = ($l17 != $l17);
if ($t21) { break 1; }
do {
$t22 = ($l14 == $l17);
if ($t22) { break 1; }
$l14 = $l17;
break 2;
} while (false);
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
} while (false);
$l19 = $l15 + $l20;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $l22 + $t23;
$t24 = ($l19 > $l17);
if ($t24) { break 2; }
$t25 = ($l17 != $l17);
if ($t25) { break 2; }
do {
$t26 = ($l19 == $l17);
if ($t26) { break 1; }
$l19 = $l17;
break 3;
} while (false);
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
break 2;
} while (false);
$l14 = $l14 + $l17;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t27;
$l19 = $l15 + $l21;
$l18 = $l17;
} while (false);
$l15 = (\ceil(($l10 * (3.0)))) + (1.0);
$l22 = $l14 + $l15;
$l18 = $l18 - $l15;
$l14 = 0.0;
$l17 = 0.0;
do {
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t29 = (((int)(((\abs(($t28 + (-1.0)))) < (1.0E-5)))) === 0);
if ($t29) { break 1; }
$l14 = 0.0;
$l17 = 0.0;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t31 = (((int)(((\abs(($t30 + (-1.0)))) < (1.0E-5)))) === 0);
if ($t31) { break 1; }
$l14 = 0.0;
$l17 = 0.0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t33 = (((int)(((\abs($t32)) < (1.0E-5)))) === 0);
if ($t33) { break 1; }
$l14 = 0.0;
$l17 = 0.0;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t35 = (((int)(((\abs($t34)) < (1.0E-5)))) === 0);
if ($t35) { break 1; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t36;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = -$t37;
} while (false);
$l23 = ((\floor((__fdiv(($l18 + $l14), (0.48))))) * (0.48)) - $l14;
$l24 = (((\ceil((__fdiv(($l22 + $l14), (0.48))))) * (0.48)) - $l14) - $l23;
$t38 = ($l24 <= (0.0));
if ($t38) { break 1; }
$l25 = ((\floor((__fdiv((($l21 - $l15) + $l17), (0.48))))) * (0.48)) - $l17;
$l26 = (((\ceil((__fdiv((($l19 + $l15) + $l17), (0.48))))) * (0.48)) - $l17) - $l25;
$t39 = ($l26 <= (0.0));
if ($t39) { break 1; }
$l14 = $l24;
do {
$t40 = ($l24 > $l26);
if ($t40) { break 1; }
$l14 = $l24;
$t41 = ($l26 != $l26);
if ($t41) { break 1; }
$l14 = $l26;
$t42 = ($l24 != $l26);
if ($t42) { break 1; }
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l24))[1]))))[1];
} while (false);
$l15 = ((($l24 * $l26) <= (60000.0))) ? (1200.0) : (512.0);
$l17 = 1.0;
do {
$t43 = ($l14 < (1.0));
if ($t43) { break 1; }
$t44 = ($l14 != $l14);
if ($t44) { break 1; }
$l17 = $l14;
$t45 = ($l14 != (1.0));
if ($t45) { break 1; }
$l17 = 1.0;
} while (false);
$l14 = 4.166666666666667;
do {
$l17 = __fdiv($l15, $l17);
$t46 = ($l17 > (4.166666666666667));
if ($t46) { break 1; }
$l14 = $l17;
$t47 = ($l17 != (4.166666666666667));
if ($t47) { break 1; }
$l14 = 4.166666666666667;
} while (false);
$t48 = F372::run($l14, 0.5, 4.166666666666667);
$l14 = $t48;
$l27 = __sat_u64((\floor((($l24 * $l14) + (0.5)))));
$l28 = (((2 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))) ? $l27 : 2;
$t49 = ($l28 === 0);
if ($t49) { break 1; }
$l27 = __sat_u64((\floor((($l26 * $l14) + (0.5)))));
$l29 = (((2 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))) ? $l27 : 2;
$l30 = __fdiv((__u64tof($l29)), $l26);
$l31 = __fdiv((__u64tof($l28)), $l24);
$l18 = 0.0;
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t50;
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t51;
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t52;
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t53;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t54;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t55;
$l21 = 0.0;
$l19 = 0.0;
$l22 = 0.0;
$l20 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
do {
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t56;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l39 = $t57;
$l6 = ((int)(($l38 > (0.0)))) & ((int)(($l39 > (0.0))));
$t58 = ($l6 !== 1);
if ($t58) { break 1; }
F1465::run(($l12 + 24) & 0xFFFFFFFF, $l7, $l38, $l39, $l31, $l30);
if (($addr = $l12 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t59;
if (($addr = $l12 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t60;
if (($addr = $l12 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t61;
if (($addr = $l12 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t62;
if (($addr = $l12 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t63;
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t64;
if (($addr = $l12 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l36 = $t65;
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t66;
} while (false);
F20::run($l12, $l28, 0, $l29, 0);
do {
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t68 = (((int)(($t67 === 0))) === 0);
if ($t68) { break 1; }
$l40 = $l14 - $l25;
$l41 = $l17 - $l23;
$l42 = $l15 - $l25;
$l43 = $l32 - $l23;
$l17 = ($l38 + $l17) - $l23;
$l15 = ($l15 + $l33) - $l25;
$l33 = ($l32 + $l34) - $l23;
$l14 = ($l39 + $l14) - $l25;
do {
do {
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l44 = $t69;
$l45 = (int)(($l44 === 0));
$t70 = ($l45 === 0);
if ($t70) { break 1; }
$l46 = 0;
$l7 = 1298688;
break 2;
} while (false);
$t71 = F267::run($l44, 8, 988435191);
$l46 = ($t71 & 0xFFFFFFFF);
$l7 = $l46;
} while (false);
$l32 = $l30 * $l40;
$l38 = $l31 * $l41;
$l40 = $l30 * $l42;
$l41 = $l31 * $l43;
$l39 = $l31 * $l17;
$l42 = $l30 * $l15;
$l43 = $l31 * $l33;
$l33 = $l30 * $l14;
$l16 = ($l28 & 0xFFFFFFFF);
$l47 = ($l16 << (3 & 31)) & 0xFFFFFFFF;
$l48 = 0;
$l8 = $l4 & 1;
$l4 = $l46;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t72 = ($l48 === $l29);
if ($t72) { break 1; }
$l17 = (__u64tof($l48)) + (0.5);
$l27 = 0;
$l5 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t73 = ($l28 === $l27);
if ($t73) { break 3; }
$l14 = (__u64tof($l27)) + (0.5);
do {
do {
do {
$t74 = ($l8 === 0);
if ($t74) { break 1; }
$t75 = F1472::run($l14, $l17, $l41, $l40, $l43, $l42, 0.0, 0.0, 0.0, 0.0, 0.0, 0.0, 0.0, 0.0);
$l15 = $t75;
$t76 = (((int)(($l15 > (0.0)))) === 0);
if ($t76) { break 3; }
$l34 = 0.0;
do {
$t77 = ($l6 === 0);
if ($t77) { break 1; }
$t78 = F1472::run($l14, $l17, $l38, $l32, $l39, $l33, $l37, $l36, $l35, $l20, $l22, $l19, $l21, $l18);
$l34 = $t78;
} while (false);
$l14 = $l15 * ((1.0) - $l34);
break 2;
} while (false);
$t79 = F1472::run($l14, $l17, $l38, $l32, $l39, $l33, $l37, $l36, $l35, $l20, $l22, $l19, $l21, $l18);
$l14 = $t79;
} while (false);
__storeF64($l5, $l14);
} while (false);
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l49 = 0;
__storeI64($l12 + 120, 0);
__storeI64($l12 + 128, 0);
__storeI64($l12 + 136, 0);
__storeI64($l12 + 144, 0);
__storeI64($l12 + 88, 0);
__storeI64($l12 + 96, 0);
__storeI64($l12 + 104, 0);
__storeI64($l12 + 112, 0);
$l14 = $l10 * $l31;
do {
do {
$t80 = ($l45 === 0);
if ($t80) { break 1; }
$l50 = 0;
break 2;
} while (false);
$t81 = F267::run($l44, 8, 629624715);
$l50 = ($t81 & 0xFFFFFFFF);
} while (false);
$l17 = $l10 * $l30;
$l51 = ((($l28 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l29 : $l28;
$t82 = F267::run($l51, 8, 629624715);
$l52 = $t82;
$t83 = F267::run($l51, 8, 629624715);
$l53 = $t83;
$t84 = F267::run($l51, 8, 629624715);
$l54 = $t84;
F1473::run(($l12 + 120) & 0xFFFFFFFF, $l14);
if (($addr = $l12 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l55 = $t85;
if (($addr = $l12 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t86;
$l57 = (($l56 === 0)) ? 1298688 : $l55;
$l58 = ($l16 << (3 & 31)) & 0xFFFFFFFF;
$l6 = ($l52 & 0xFFFFFFFF);
$l4 = ($l53 & 0xFFFFFFFF);
$l59 = ($l54 & 0xFFFFFFFF);
if (($addr = $l12 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t87;
if (($addr = $l12 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l61 = $t88;
$l47 = $l50;
$l62 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t89 = ($l62 === $l29);
if ($t89) { break 1; }
$l62 = (\is_int($v64 = $l62 + 1) ? $v64 : __add64($l62, 1));
$l5 = 0;
$l27 = $l28;
$l48 = $l49;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t90 = ($l27 === 0);
if ($t90) { break 3; }
$t91 = !(($l48 ^ \PHP_INT_MIN) < ($l44 ^ \PHP_INT_MIN));
if ($t91) { break 5; }
$t92 = __loadF64((($l7 + $l5) & 0xFFFFFFFF));
__storeF64((($l6 + $l5) & 0xFFFFFFFF), $t92);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l48 = (\is_int($v64 = $l48 + 1) ? $v64 : __add64($l48, 1));
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t93 = ($l61 === 0);
if ($t93) { break 1; }
F85::run($l55);
} while (false);
F1473::run(($l12 + 88) & 0xFFFFFFFF, $l17);
if (($addr = $l12 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t94;
if (($addr = $l12 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t95;
if (($addr = $l12 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l62 = $t96;
if (($addr = $l12 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l63 = $t97;
$l55 = 0;
do {
$t98 = $l45;
if ($t98) { break 1; }
$t99 = F267::run($l44, 1, 629624715);
$l55 = ($t99 & 0xFFFFFFFF);
} while (false);
$l57 = (($l62 === 0)) ? 1298688 : $l63;
$l7 = ($l16 << (3 & 31)) & 0xFFFFFFFF;
$l48 = 0;
$l47 = $l55;
$l58 = $l50;
break 2;
} while (false);
F1474::run($l6, $l51, $l4, $l51, $l59, $l51, $l28, $l14, $l57, $l56, $l60);
$l27 = $l28;
$l5 = $l47;
$l8 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t100 = ($l27 === 0);
if ($t100) { break 4; }
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l5, $t101);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t102 = ($l48 === $l28);
if ($t102) { break 1; }
$l27 = $l29;
$l5 = $l58;
$l8 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t103 = ($l27 === 0);
if ($t103) { break 3; }
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8, $t104);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l5 = ($l5 + $l7) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t105 = ($l56 === 0);
if ($t105) { break 1; }
F85::run($l63);
} while (false);
F85::run($l54 & 4294967295);
F85::run($l53 & 4294967295);
F85::run($l52 & 4294967295);
$t106 = $l45;
if ($t106) { break 2; }
F85::run($l50);
F85::run($l46);
$l7 = $l55;
break 3;
} while (false);
F1474::run($l6, $l51, $l4, $l51, $l59, $l51, $l29, $l17, $l57, $l62, $l49);
$l27 = $l29;
$l5 = $l4;
$l8 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t107 = ($l27 === 0);
if ($t107) { break 4; }
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t109 = F372::run(($t108 * (255.0)) + (0.5), 0.0, 255.0);
$l14 = \floor($t109);
__storeI328($l8, (($l14 != $l14)) ? 0 : (__sat_u32((__fmin((__fmax($l14, (0.0))), (255.0))))));
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l8 = ($l8 + $l16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l7 = 1298688;
} while (false);
F1119::run($l3, $l2);
$l48 = -3750763034362895579;
$l51 = -8925532866252464924;
$l27 = $l44;
$l5 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t110 = ($l27 === 0);
if ($t110) { break 2; }
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$t111 = __loadI648U($l5);
$l62 = $t111;
$l48 = __mul64(($l48 ^ $l62), 1099511628211);
$l51 = __mul64((($l51 ^ $l62) ^ 165), 1099511628211);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l9 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t112 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t112;
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t113 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t113;
if (($addr = $l9 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t114 = \ord($__bloodpdfEngineM[$addr]);
$l47 = $t114;
$l58 = ((($l16 << (8 & 31)) & 0xFFFFFFFF) | (($l4 << (16 & 31)) & 0xFFFFFFFF)) | $l47;
$l59 = ($l0 + 152) & 0xFFFFFFFF;
if (($addr = $l0 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t115;
if (($addr = $l0 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l62 = $t116;
$l6 = 0;
$l27 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ($l8 + (__mul32((($l27 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t117 = ($l62 === $l27);
if ($t117) { break 3; }
do {
do {
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t119 = ($t118 !== $l28);
if ($t119) { break 1; }
$t120 = __loadI64((($l5 + 8) & 0xFFFFFFFF));
$t121 = ($t120 !== $l29);
if ($t121) { break 1; }
$t122 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$t123 = ($t122 !== $l48);
if ($t123) { break 1; }
$t124 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$t125 = ($t124 === $l51);
if ($t125) { break 2; }
} while (false);
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
$l5 = ($l5 + 48) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
if (($addr = $l5 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t126;
if (($addr = $l5 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t128 = ($t127 !== $l58);
if ($t128) { continue 1; }
break;
}
if (($addr = $l5 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t129;
$t130 = $l8;
if ($t130) { break 2; }
} while (false);
do {
$t131 = $l6;
if ($t131) { break 1; }
F97::run(($l12 + 120) & 0xFFFFFFFF, 180);
F1398::run(($l12 + 120) & 0xFFFFFFFF, $l28, $l29);
if (($addr = $l0 + 204) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t132 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t132;
F98::run(($l12 + 120) & 0xFFFFFFFF, ($l5) ? 1087905 : 1057354, ($l5) ? 44 : 62);
if (($addr = $l12 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t133;
if (($addr = $l12 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t134;
$t135 = F1124::run($l0, (($l27 === 0)) ? 1298688 : $l5, $l27, $l7, $l44, 1);
$l6 = $t135;
if (($addr = $l12 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t137 = ($t136 === 0);
if ($t137) { break 1; }
F85::run($l5);
} while (false);
__storeI328($l12 + 159, $l47);
__storeI328($l12 + 158, $l16);
__storeI328($l12 + 157, $l4);
F97::run(($l12 + 88) & 0xFFFFFFFF, 160);
F1398::run(($l12 + 88) & 0xFFFFFFFF, 1, 1);
F904::run(($l12 + 88) & 0xFFFFFFFF, 1228216, $l6);
if (($addr = $l12 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t138;
if (($addr = $l12 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t139;
$t140 = F1124::run($l0, (($l27 === 0)) ? 1298688 : $l5, $l27, ($l12 + 157) & 0xFFFFFFFF, 3, 0);
$l8 = $t140;
do {
if (($addr = $l12 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t142 = ($t141 === 0);
if ($t142) { break 1; }
F85::run($l5);
} while (false);
if (($addr = $l0 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t144 = ((511 ^ \PHP_INT_MIN) < ($t143 ^ \PHP_INT_MIN));
if ($t144) { break 1; }
$t145 = F74::run($l59, 48, 1876720647);
$l5 = $t145;
__storeI32($l5 + 40, $l8);
__storeI32($l5 + 36, $l6);
__storeI32($l5 + 32, $l58);
__storeI64($l5 + 24, $l51);
__storeI64($l5 + 16, $l48);
__storeI64($l5 + 8, $l29);
__storeI64($l5, $l28);
} while (false);
$l6 = ($l1 + 168) & 0xFFFFFFFF;
if (($addr = $l1 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t146;
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t147;
$l27 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t148 = ($l48 === $l27);
if ($t148) { break 2; }
do {
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t150 = ($t149 !== $l8);
if ($t150) { break 1; }
$l48 = $l27;
break 4;
} while (false);
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
continue 1;
}
} while (false);
$t151 = F74::run($l6, 4, 1876720647);
__storeI32($t151, $l8);
} while (false);
F98::run($l2, 1094001, 2);
do {
$t152 = ($l13 === 255);
if ($t152) { break 1; }
$l14 = __fdiv(((float)$l13), (255.0));
$t153 = F896::run($l0, $l1, $l14, $l14);
F1426::run($l2, $t153);
} while (false);
F729::run($l2, $l24);
F98::run($l2, 1093887, 5);
F729::run($l2, $l26);
F99::run($l2, 32);
F729::run($l2, $l23);
F99::run($l2, 32);
F729::run($l2, ($l11 - $l25) - $l26);
F98::run($l2, 1055375, 7);
F726::run($l2, $l48);
F98::run($l2, 1094834, 6);
F721::run($l3);
__fill($__bloodpdfEngineM, $l3, 0, 59);
$t154 = $l45;
if ($t154) { break 9; }
F85::run($l55);
break 9;
} while (false);
$l47 = ($l47 + 1) & 0xFFFFFFFF;
$l58 = ($l58 + 8) & 0xFFFFFFFF;
$l48 = (\is_int($v64 = $l48 + 1) ? $v64 : __add64($l48, 1));
continue 1;
}
} while (false);
F48::run(314812357, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l47 = ($l47 + $l58) & 0xFFFFFFFF;
$l49 = (\is_int($v64 = $l49 + $l28) ? $v64 : __add64($l49, $l28));
$l7 = ($l7 + $l58) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = ($l4 + $l47) & 0xFFFFFFFF;
$l48 = (\is_int($v64 = $l48 + 1) ? $v64 : __add64($l48, 1));
continue 1;
}
} while (false);
F45::run(494217595, 212);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l12 + 160) & 0xFFFFFFFF;
}
}
