<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F552 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l20 = 0.0;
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
$l32 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 1104) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__fill($__bloodpdfEngineM, ($l5 + 432) & 0xFFFFFFFF, 0, 224);
do {
if (($addr = $l0 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = ($l2 === 0);
if ($t2) { break 1; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $l3;
$t4 = !(($l6 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = (($l3 * 920) & 0xFFFFFFFF);
$l3 = ($t5 + $l7) & 0xFFFFFFFF;
if (($addr = $l3 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F804::run(($l5 + 928) & 0xFFFFFFFF, $l3, $t6, $t7);
$l8 = ($l0 + 3048) & 0xFFFFFFFF;
$l9 = ($l0 + 2144) & 0xFFFFFFFF;
$l10 = ((($l5 + 432) & 0xFFFFFFFF) + 176) & 0xFFFFFFFF;
$l11 = ((($l5 + 432) & 0xFFFFFFFF) + 152) & 0xFFFFFFFF;
$l12 = ((($l5 + 432) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF;
$l13 = ((($l5 + 432) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l14 = ($l5 + 160) & 0xFFFFFFFF;
$l15 = ((($l5 + 48) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l16 = ((($l5 + 704) & 0xFFFFFFFF) + 176) & 0xFFFFFFFF;
$l17 = ((($l5 + 704) & 0xFFFFFFFF) + 152) & 0xFFFFFFFF;
$l18 = ((($l5 + 704) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF;
$l19 = ((($l5 + 704) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$t8 = F805::run(($l5 + 928) & 0xFFFFFFFF);
$l20 = $t8;
$l21 = $l4 & 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l2 === 0);
if ($t9) { break 3; }
do {
do {
if (($addr = $l0 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t10;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t11;
$l23 = $l3;
$t12 = !(($l23 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
if (($addr = $l0 + 3024) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t13;
$l4 = (($l3 * 232) & 0xFFFFFFFF);
$l25 = ($l24 + $l4) & 0xFFFFFFFF;
if (($addr = $l25) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
do {
do {
do {
do {
do {
do {
do {
do {
$t16 = $l21;
if ($t16) { break 1; }
if (($addr = $l0 + 3240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = ($t17 + 1) & 0xFFFFFFFF;
$t18 = ($l26 === 0);
if ($t18) { break 2; }
__storeI32($l0 + 3240, $l26);
do {
do {
if (($addr = $l0 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = ($t19 === 0);
if ($t20) { break 1; }
$l27 = 0;
__storeI328($l25, 0);
break 2;
} while (false);
__storeI64($l5 + 1096, 0);
__storeI64($l5 + 1088, $l22);
__storeI32($l5 + 1084, 0);
__storeI32($l5 + 1080, $l24);
F806::run(($l5 + 1080) & 0xFFFFFFFF, $l22, $l22);
if (($addr = $l5 + 1080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t21;
if (($addr = $l5 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t22;
if (($addr = $l5 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t23;
__storeI64($l0 + 3040, $l28);
__storeI64($l0 + 3032, $l22);
__storeI32($l0 + 3028, 0);
__storeI32($l0 + 3024, $l24);
$l25 = ($l24 + $l4) & 0xFFFFFFFF;
if (($addr = $l25) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t24;
__storeI328($l25, 0);
$t25 = ($l27 === 0);
if ($t25) { break 2; }
$l27 = (int)(($l28 === 0));
} while (false);
__copy($__bloodpdfEngineM, ($l5 + 704) & 0xFFFFFFFF, ((($l24 + $l4) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 224);
do {
if (($addr = $l5 + 908) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t27 = ($l26 === $t26);
if ($t27) { break 1; }
do {
if (($addr = $l5 + 924) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$t29 = ($t28 !== 1);
if ($t29) { break 1; }
if (($addr = $l5 + 912) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t31 = ($t30 === 4294967295);
if ($t31) { break 1; }
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t32;
__storeI64($l5 + 696, $l28);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 688, $t33);
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 680, $t34);
do {
do {
$t35 = ($l28 > 0);
if ($t35) { break 1; }
$t36 = ($l28 !== -5764607523034234880);
if ($t36) { break 2; }
} while (false);
F73::run(($l5 + 680) & 0xFFFFFFFF);
if (($addr = $l5 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t37;
} while (false);
if (($addr = $l5 + 922) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
F807::run(($l5 + 24) & 0xFFFFFFFF, $t38, $l26);
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t39;
__storeI64($l5 + 424, $l29);
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t40;
__storeI64($l5 + 416, $l30);
if (($addr = $l5 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t41;
__storeI32($l5 + 412, $l31);
if (($addr = $l5 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t42;
__storeI32($l5 + 408, $l25);
do {
do {
if (($addr = $l5 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t44 = ((int)(($l28 !== (PHP_INT_MIN)))) & ((int)((($l28 | $t43) !== 0)));
if ($t44) { break 1; }
$t45 = __ltu64(-6917529027641081857, $l29);
if ($t45) { break 1; }
__storeI64($l5 + 696, $l29);
__storeI64($l5 + 688, $l30);
__storeI32($l5 + 684, $l31);
__storeI32($l5 + 680, $l25);
break 2;
} while (false);
$l31 = (int)(($l29 < -6917529027641081856));
F92::run(($l5 + 680) & 0xFFFFFFFF, ($l31) ? (($l5 + 408) & 0xFFFFFFFF) : $l25, ($l31) ? (((($l29 >> 56) & 255)) & 31) : $l30, 1530653211);
$t46 = ($l29 < 1);
if ($t46) { break 1; }
if (($addr = $l5 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t48 = ($t47 < 1);
if ($t48) { break 1; }
F64::run(($l5 + 408) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 832) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t50;
$l25 = (int)(($l28 < -6917529027641081856));
if (($addr = $l5 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F92::run(($l5 + 680) & 0xFFFFFFFF, ($l25) ? $l18 : $t49, ($l25) ? (((($l28 >> 56) & 255)) & 31) : $t51, 1530653211);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t52;
$t53 = !(($l6 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t53) { break 5; }
if (($addr = $l5 + 912) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t54;
if (($addr = $l5 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15, $t55);
if (($addr = $l5 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 8, $t56);
if (($addr = $l5 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t57);
__storeI32($l5 + 48, $l25);
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t58;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t60 = ($t59 !== 0);
if ($t60) { break 1; }
__storeI64($l5 + 1096, 0);
__storeI64($l5 + 1088, $l28);
__storeI32($l5 + 1084, 0);
__storeI32($l5 + 1080, $l25);
F559::run(($l5 + 1080) & 0xFFFFFFFF, $l28, $l28, 1530653211);
if (($addr = $l5 + 1080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t61;
if (($addr = $l5 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t62;
if (($addr = $l5 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t63);
__storeI64($l0 + 2648, $l28);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l25);
} while (false);
F808::run(((($l25 + $l7) & 0xFFFFFFFF) + 784) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l5 + 925) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t64 = \ord($__bloodpdfEngineM[$addr]);
$t65 = ($t64 !== 1);
if ($t65) { break 1; }
if (($addr = $l5 + 916) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t67 = ($t66 === 4294967295);
if ($t67) { break 1; }
if (($addr = $l17 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t68;
__storeI64($l5 + 672, $l28);
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 664, $t69);
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 656, $t70);
do {
do {
$t71 = ($l28 > 0);
if ($t71) { break 1; }
$t72 = ($l28 !== -5764607523034234880);
if ($t72) { break 2; }
} while (false);
F73::run(($l5 + 656) & 0xFFFFFFFF);
if (($addr = $l5 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t73;
} while (false);
if (($addr = $l5 + 923) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t74 = \ord($__bloodpdfEngineM[$addr]);
F807::run($l5, $t74, $l26);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t75;
__storeI64($l5 + 400, $l29);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t76;
__storeI64($l5 + 392, $l30);
if (($addr = $l5 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t77;
__storeI32($l5 + 388, $l31);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t78;
__storeI32($l5 + 384, $l25);
do {
do {
if (($addr = $l5 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t80 = ((int)(($l28 !== (PHP_INT_MIN)))) & ((int)((($l28 | $t79) !== 0)));
if ($t80) { break 1; }
$t81 = __ltu64(-6917529027641081857, $l29);
if ($t81) { break 1; }
__storeI64($l5 + 672, $l29);
__storeI64($l5 + 664, $l30);
__storeI32($l5 + 660, $l31);
__storeI32($l5 + 656, $l25);
break 2;
} while (false);
$l31 = (int)(($l29 < -6917529027641081856));
F92::run(($l5 + 656) & 0xFFFFFFFF, ($l31) ? (($l5 + 384) & 0xFFFFFFFF) : $l25, ($l31) ? (((($l29 >> 56) & 255)) & 31) : $l30, 1530653211);
$t82 = ($l29 < 1);
if ($t82) { break 1; }
if (($addr = $l5 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t84 = ($t83 < 1);
if ($t84) { break 1; }
F64::run(($l5 + 384) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 880) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t86;
$l25 = (int)(($l28 < -6917529027641081856));
if (($addr = $l5 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F92::run(($l5 + 656) & 0xFFFFFFFF, ($l25) ? $l16 : $t85, ($l25) ? (((($l28 >> 56) & 255)) & 31) : $t87, 1530653211);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t88;
$t89 = !(($l6 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t89) { break 6; }
if (($addr = $l5 + 916) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t90;
if (($addr = $l5 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15, $t91);
if (($addr = $l5 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 8, $t92);
if (($addr = $l5 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t93);
__storeI32($l5 + 48, $l25);
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t94;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t96 = ($t95 !== 0);
if ($t96) { break 1; }
__storeI64($l5 + 1096, 0);
__storeI64($l5 + 1088, $l28);
__storeI32($l5 + 1084, 0);
__storeI32($l5 + 1080, $l25);
F559::run(($l5 + 1080) & 0xFFFFFFFF, $l28, $l28, 1530653211);
if (($addr = $l5 + 1080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t97;
if (($addr = $l5 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t98;
if (($addr = $l5 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t99);
__storeI64($l0 + 2648, $l28);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l25);
} while (false);
F808::run(((($l25 + $l7) & 0xFFFFFFFF) + 784) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF);
} while (false);
__storeI32($l5 + 908, $l26);
} while (false);
__copy($__bloodpdfEngineM, $l14, ($l5 + 704) & 0xFFFFFFFF, 224);
$t100 = !(($l23 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t100) { break 5; }
do {
$t101 = ($l27 === 0);
if ($t101) { break 1; }
__storeI64($l5 + 1096, 0);
__storeI64($l5 + 1088, $l22);
__storeI32($l5 + 1084, 0);
__storeI32($l5 + 1080, $l24);
F806::run(($l5 + 1080) & 0xFFFFFFFF, $l22, $l22);
if (($addr = $l5 + 1080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t102;
if (($addr = $l5 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t103;
if (($addr = $l5 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3040, $t104);
__storeI64($l0 + 3032, $l22);
__storeI32($l0 + 3028, 0);
__storeI32($l0 + 3024, $l24);
} while (false);
do {
$l24 = ($l24 + $l4) & 0xFFFFFFFF;
if (($addr = $l24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t105 = \ord($__bloodpdfEngineM[$addr]);
$t106 = ($t105 !== 1);
if ($t106) { break 1; }
F809::run($l24);
} while (false);
__storeI328($l24, 1);
__copy($__bloodpdfEngineM, ($l24 + 1) & 0xFFFFFFFF, ($l5 + 153) & 0xFFFFFFFF, 231);
if (($addr = $l0 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t107;
} while (false);
$t108 = !(($l23 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t108) { break 5; }
do {
do {
if (($addr = $l0 + 3024) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t109;
$l24 = ($l26 + $l4) & 0xFFFFFFFF;
if (($addr = $l24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t110 = \ord($__bloodpdfEngineM[$addr]);
$t111 = $t110;
if ($t111) { break 1; }
$l32 = 0.0;
break 2;
} while (false);
$t112 = F810::run(($l24 + 8) & 0xFFFFFFFF, $l9);
$l32 = $t112;
} while (false);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t113;
$t114 = !(($l6 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t114) { break 6; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t115;
$l24 = ($l25 + $l7) & 0xFFFFFFFF;
$t116 = __loadF64((($l24 + 896) & 0xFFFFFFFF));
$l32 = $l32 + $t116;
do {
if (($addr = $l5 + 992) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t117 = \ord($__bloodpdfEngineM[$addr]);
$t118 = ($t117 !== 1);
if ($t118) { break 1; }
$t119 = __loadI64((($l24 + 744) & 0xFFFFFFFF));
$t120 = ($t119 === 0);
if ($t120) { break 1; }
if (($addr = $l5 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t122 = (((int)(($l32 > ($t121 + (0.5))))) === 0);
if ($t122) { break 1; }
$t123 = F74::run($l8, 4, 1530653211);
__storeI32($t123, $l3);
break 9;
} while (false);
do {
if (($addr = $l0 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t125 = ($t124 !== 0);
if ($t125) { break 1; }
__storeI64($l5 + 1096, 0);
__storeI64($l5 + 1088, $l22);
__storeI32($l5 + 1084, 0);
__storeI32($l5 + 1080, $l26);
F806::run(($l5 + 1080) & 0xFFFFFFFF, $l22, $l22);
if (($addr = $l5 + 1080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t126;
if (($addr = $l5 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t127;
if (($addr = $l5 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3040, $t128);
__storeI64($l0 + 3032, $l22);
__storeI32($l0 + 3028, 0);
__storeI32($l0 + 3024, $l26);
} while (false);
$l3 = ($l26 + $l4) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t129 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t129;
__storeI328($l3, 0);
$t130 = ($l4 === 0);
if ($t130) { break 8; }
__copy($__bloodpdfEngineM, ($l5 + 432) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, 224);
do {
if (($addr = $l5 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t132 = ($t131 < 1);
if ($t132) { break 1; }
F64::run($l13);
} while (false);
__storeI64($l13 + 16, 0);
__storeI64($l13 + 8, 0);
__storeI64($l13, 0);
do {
if (($addr = $l5 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t134 = ($t133 < 1);
if ($t134) { break 1; }
F64::run($l12);
} while (false);
__storeI64($l12 + 16, 0);
__storeI64($l12 + 8, 0);
__storeI64($l12, 0);
do {
if (($addr = $l5 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t136 = ($t135 < 1);
if ($t136) { break 1; }
F64::run($l11);
} while (false);
__storeI64($l11 + 16, 0);
__storeI64($l11 + 8, 0);
__storeI64($l11, 0);
if (($addr = $l5 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t138 = ($t137 < 1);
if ($t138) { break 7; }
F64::run($l10);
break 7;
} while (false);
F45::run(765326605, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(765326605, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(765326605, 166);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(765326605, 178);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(765326605, 190);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(765326605, 201);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10, 0);
$t139 = __loadI32((($l24 + 912) & 0xFFFFFFFF));
$l4 = ($t139 + 1) & 0xFFFFFFFF;
$t140 = ($l4 === 0);
if ($t140) { break 2; }
$l24 = 0;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t142 = ($t141 !== 0);
if ($t142) { break 1; }
__storeI64($l5 + 1096, 0);
__storeI64($l5 + 1088, $l23);
__storeI32($l5 + 1084, 0);
__storeI32($l5 + 1080, $l25);
F559::run(($l5 + 1080) & 0xFFFFFFFF, $l23, $l23, 1530653211);
if (($addr = $l5 + 1080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t143;
if (($addr = $l5 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t144;
if (($addr = $l5 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t145;
__storeI64($l0 + 2656, $l22);
__storeI64($l0 + 2648, $l23);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l25);
$l24 = (int)(($l22 === 0));
} while (false);
$l3 = ($l25 + $l7) & 0xFFFFFFFF;
__storeF64((($l3 + 896) & 0xFFFFFFFF), $l32);
__storeI32((($l3 + 912) & 0xFFFFFFFF), $l4);
__storeF64((($l3 + 888) & 0xFFFFFFFF), $l20 + $l32);
if (($addr = $l5 + 648) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t146 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t146;
$t147 = F74::run(($l3 + 760) & 0xFFFFFFFF, 1, 2263002861);
__storeI328($t147, $l4);
$t148 = !(($l6 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t148) { break 4; }
__copy($__bloodpdfEngineM, ($l5 + 48) & 0xFFFFFFFF, ($l5 + 432) & 0xFFFFFFFF, 104);
__fill($__bloodpdfEngineM, ($l5 + 432) & 0xFFFFFFFF, 0, 104);
do {
$t149 = ($l24 === 0);
if ($t149) { break 1; }
__storeI64($l5 + 1096, 0);
__storeI64($l5 + 1088, $l23);
__storeI32($l5 + 1084, 0);
__storeI32($l5 + 1080, $l25);
F559::run(($l5 + 1080) & 0xFFFFFFFF, $l23, $l23, 1530653211);
if (($addr = $l5 + 1080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t150;
if (($addr = $l5 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t151;
if (($addr = $l5 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t152);
__storeI64($l0 + 2648, $l22);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l25);
} while (false);
$t153 = F74::run(((($l25 + $l7) & 0xFFFFFFFF) + 736) & 0xFFFFFFFF, 104, 2263002861);
__copy($__bloodpdfEngineM, $t153, ($l5 + 48) & 0xFFFFFFFF, 104);
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F45::run(765326605, 247);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(765326605, 287);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 1104) & 0xFFFFFFFF;
}
}
