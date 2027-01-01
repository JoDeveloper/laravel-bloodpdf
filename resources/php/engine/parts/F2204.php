<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2204 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 5696) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
__fill($__bloodpdfEngineM, ($l10 + 2152) & 0xFFFFFFFF, 0, 480);
do {
$t0 = ($l7 > 16);
if ($t0) { break 1; }
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1;
$t2 = !(($l1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l5 + 336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t3;
$t4 = ($l12 >= 65536);
if ($t4) { break 1; }
$l13 = ($l5 + 336) & 0xFFFFFFFF;
__storeI32($l13, ($l12 + 1) & 0xFFFFFFFF);
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t5;
$l12 = ($l14 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l12 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
if (($addr = $l12 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t8;
F873::run(($l10 + 624) & 0xFFFFFFFF, $l0, $l1);
if (($addr = $l10 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t9;
__storeI64($l10 + 1656, $l16);
if (($addr = $l10 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 1648, $t10);
if (($addr = $l10 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 1640, $t11);
F1744::run(($l10 + 600) & 0xFFFFFFFF, ($l10 + 1640) & 0xFFFFFFFF);
if (($addr = $l10 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t12;
if (($addr = $l10 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t13;
if (($addr = $l10 + 600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t14;
do {
$t15 = ($l16 < 1);
if ($t15) { break 1; }
F64::run(($l10 + 1640) & 0xFFFFFFFF);
} while (false);
__storeI64($l10 + 4912, $l17);
__storeI64($l10 + 4904, $l18);
__storeI32($l10 + 4900, 0);
__storeI32($l10 + 4896, $l12);
do {
do {
$t16 = F383::run(1231672, ($l10 + 4896) & 0xFFFFFFFF);
$t17 = $t16 & 1;
if ($t17) { break 1; }
$t18 = F1897::run($l0, $l1);
$t19 = $t18 & 1;
if ($t19) { break 2; }
} while (false);
$t20 = ($l17 < 1);
if ($t20) { break 2; }
F64::run(($l10 + 4896) & 0xFFFFFFFF);
break 2;
} while (false);
F2205::run(($l10 + 768) & 0xFFFFFFFF, $l2);
__copy($__bloodpdfEngineM, ($l10 + 4400) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF, 496);
$l19 = 0;
F1979::run(($l10 + 4400) & 0xFFFFFFFF, $l0, $l1, $l3, $l4, $l6, 0);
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
do {
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l10 + 4886) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$t22 = $t21;
if ($t22) { break 1; }
if (($addr = $l10 + 4816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t24 = (((int)(($t23 > (0.0)))) === 0);
if ($t24) { break 1; }
$l20 = 0;
$l19 = 0;
do {
do {
if (($addr = $l10 + 4624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t25;
if (($addr = $l10 + 4616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = (((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t26) === 0);
if ($t27) { break 1; }
$l19 = 0;
if (($addr = $l10 + 4891) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$t29 = $t28 & 1;
if ($t29) { break 1; }
$l19 = 0;
$t30 = F1564::run($l0, $l5, 2, ($l10 + 4608) & 0xFFFFFFFF);
$l16 = $t30;
$t31 = (($l16 & 255) !== 1);
if ($t31) { break 1; }
$l21 = (($l16 >> 32) & 4294967295);
$l22 = ($l21 & 0xFFFFFFFF);
F2206::run(($l10 + 576) & 0xFFFFFFFF, $l0, $l22, 1231840, 1239712);
$l19 = 0;
__storeI32($l10 + 748, 0);
if (($addr = $l10 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t32;
__storeI64($l10 + 760, $l16);
if (($addr = $l10 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t33;
__storeI64($l10 + 752, $l23);
if (($addr = $l10 + 576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t34;
__storeI32($l10 + 744, $l24);
do {
$l25 = (int)(($l16 < -6917529027641081856));
$t35 = ((($l25) ? (((($l16 >> 56) & 255)) & 31) : $l23) !== 17);
if ($t35) { break 1; }
$t36 = F21::run(($l25) ? (($l10 + 744) & 0xFFFFFFFF) : $l24, 1050228, 17);
$l19 = (int)(($t36 === 0));
} while (false);
do {
$t37 = ($l16 < 1);
if ($t37) { break 1; }
F64::run(($l10 + 744) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 4352) & 0xFFFFFFFF, ($l10 + 4400) & 0xFFFFFFFF, 48);
$l26 = $l4;
$l27 = $l3;
do {
$t38 = ($l19 === 0);
if ($t38) { break 1; }
$l19 = 0;
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1915::run(($l10 + 4320) & 0xFFFFFFFF, $l0, $l1, ($l10 + 4896) & 0xFFFFFFFF, $l3, $l4, $t39, $l5, 0);
if (($addr = $l10 + 4336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t40;
$t41 = ($l26 <= (1.0E-9));
if ($t41) { break 4; }
if (($addr = $l10 + 4344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t42;
$t43 = ($l27 <= (1.0E-9));
if ($t43) { break 4; }
__storeI64($l10 + 1600, 0);
__storeF64($l10 + 1592, $l26);
__storeI64($l10 + 1608, 0);
if (($addr = $l10 + 4328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l10 + 1632, $t44);
if (($addr = $l10 + 4320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l10 + 1624, $t45);
__storeF64($l10 + 1616, $l27);
F1429::run(($l10 + 4352) & 0xFFFFFFFF, ($l10 + 4400) & 0xFFFFFFFF, ($l10 + 1592) & 0xFFFFFFFF);
$l26 = 1.0;
$l27 = 1.0;
} while (false);
$l16 = 0;
__storeI64($l10 + 4312, 0);
__storeI64($l10 + 4304, 0);
__storeI64($l10 + 4296, 0);
do {
do {
$t46 = (($l21 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t46) { break 1; }
$l19 = 1298688;
$l28 = 0;
$l22 = 0;
break 2;
} while (false);
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t47;
F1895::run(($l10 + 5640) & 0xFFFFFFFF, $l0, $l22, 1225736);
do {
do {
do {
do {
if (($addr = $l10 + 5640) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
$t49 = ($t48 === 0);
if ($t49) { break 1; }
if (($addr = $l10 + 5664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 5688, $t50);
if (($addr = $l10 + 5656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 5680, $t51);
if (($addr = $l10 + 5648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 5672, $t52);
F1891::run(($l10 + 5160) & 0xFFFFFFFF, ($l10 + 5672) & 0xFFFFFFFF);
if (($addr = $l10 + 5688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = ($t53 >= 1);
if ($t54) { break 2; }
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 5256) & 0xFFFFFFFF, ($l10 + 4352) & 0xFFFFFFFF, 48);
break 3;
} while (false);
F64::run(($l10 + 5672) & 0xFFFFFFFF);
} while (false);
F1429::run(($l10 + 5256) & 0xFFFFFFFF, ($l10 + 4352) & 0xFFFFFFFF, ($l10 + 5160) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 768) & 0xFFFFFFFF, ($l10 + 5256) & 0xFFFFFFFF, 48);
$l19 = ((($l14 + ((($l22 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l30 = ((($l10 + 5472) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l25 = ((($l10 + 5504) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l31 = ((($l10 + 5560) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l32 = ((($l10 + 5016) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l28 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l19) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t55;
$t56 = ($l19 === 4294967295);
if ($t56) { break 2; }
$t57 = !(($l19 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t57) { break 18; }
do {
$l22 = ($l14 + ((($l19 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t58 = __loadI328U((($l22 + 26) & 0xFFFFFFFF));
$t59 = ($t58 !== 1);
if ($t59) { break 1; }
$t60 = F1894::run($l0, $l19, $l6);
$t61 = $t60 & 1;
if ($t61) { break 1; }
$t62 = F1897::run($l0, $l19);
$t63 = (($t62 & 1) === 0);
if ($t63) { break 1; }
F873::run(($l10 + 552) & 0xFFFFFFFF, $l0, $l19);
if (($addr = $l10 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t64;
__storeI64($l10 + 5152, $l21);
if (($addr = $l10 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 5144, $t65);
if (($addr = $l10 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 5136, $t66);
F1744::run(($l10 + 528) & 0xFFFFFFFF, ($l10 + 5136) & 0xFFFFFFFF);
if (($addr = $l10 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t67;
if (($addr = $l10 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t68;
if (($addr = $l10 + 528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t69;
do {
$t70 = ($l21 < 1);
if ($t70) { break 1; }
F64::run(($l10 + 5136) & 0xFFFFFFFF);
} while (false);
__storeI64($l10 + 5632, $l16);
__storeI64($l10 + 5624, $l23);
__storeI32($l10 + 5620, 0);
__storeI32($l10 + 5616, $l24);
F1895::run(($l10 + 5560) & 0xFFFFFFFF, $l0, $l19, 1225608);
do {
if (($addr = $l10 + 5560) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t71 = \ord($__bloodpdfEngineM[$addr]);
$t72 = ($t71 === 0);
if ($t72) { break 1; }
if (($addr = $l31 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 5608, $t73);
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 5600, $t74);
if (($addr = $l31) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 5592, $t75);
F65::run(($l10 + 504) & 0xFFFFFFFF, ($l10 + 5592) & 0xFFFFFFFF);
if (($addr = $l10 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t76;
if (($addr = $l10 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t77;
if (($addr = $l10 + 508) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t78;
if (($addr = $l10 + 504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t79;
do {
if (($addr = $l10 + 5608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t81 = ($t80 < 1);
if ($t81) { break 1; }
F64::run(($l10 + 5592) & 0xFFFFFFFF);
} while (false);
__storeI64($l10 + 5120, $l21);
__storeI32($l10 + 5116, $l34);
__storeI32($l10 + 5112, $l35);
__storeI64($l10 + 5128, $l33);
F1744::run(($l10 + 480) & 0xFFFFFFFF, ($l10 + 5112) & 0xFFFFFFFF);
__storeI32($l10 + 4972, 0);
if (($addr = $l10 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t82;
__storeI64($l10 + 4984, $l21);
if (($addr = $l10 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t83;
__storeI64($l10 + 4976, $l36);
if (($addr = $l10 + 480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t84;
__storeI32($l10 + 4968, $l34);
do {
$t85 = ($l33 < 1);
if ($t85) { break 1; }
F64::run(($l10 + 5112) & 0xFFFFFFFF);
} while (false);
do {
$l35 = (int)(($l21 < -6917529027641081856));
$t86 = ((($l35) ? (((($l21 >> 56) & 255)) & 31) : $l36) !== 7);
if ($t86) { break 1; }
$t87 = F21::run(($l35) ? (($l10 + 4968) & 0xFFFFFFFF) : $l34, 1059842, 7);
$l28 = ($t87) ? $l28 : 1;
} while (false);
$t88 = ($l21 < 1);
if ($t88) { break 1; }
F64::run(($l10 + 4968) & 0xFFFFFFFF);
} while (false);
F1895::run(($l10 + 5504) & 0xFFFFFFFF, $l0, $l19, 1225736);
do {
do {
if (($addr = $l10 + 5504) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t89 = \ord($__bloodpdfEngineM[$addr]);
$t90 = ($t89 === 0);
if ($t90) { break 1; }
if (($addr = $l25 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 5552, $t91);
if (($addr = $l25 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 5544, $t92);
if (($addr = $l25) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 5536, $t93);
F1891::run(($l10 + 4920) & 0xFFFFFFFF, ($l10 + 5536) & 0xFFFFFFFF);
do {
if (($addr = $l10 + 5552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t95 = ($t94 < 1);
if ($t95) { break 1; }
F64::run(($l10 + 5536) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 5064) & 0xFFFFFFFF, ($l10 + 4920) & 0xFFFFFFFF, 48);
F1429::run(($l10 + 5208) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF, ($l10 + 5064) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 5208) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF, 48);
} while (false);
do {
do {
$l34 = (int)(($l16 < -6917529027641081856));
$t96 = ((($l34) ? (((($l16 >> 56) & 255)) & 31) : $l23) !== 3);
if ($t96) { break 1; }
$t97 = F21::run(($l34) ? (($l10 + 5616) & 0xFFFFFFFF) : $l24, 1057758, 3);
$t98 = $t97;
if ($t98) { break 1; }
do {
$t99 = ($l16 < 1);
if ($t99) { break 1; }
F64::run(($l10 + 5616) & 0xFFFFFFFF);
} while (false);
F1918::run(($l10 + 5472) & 0xFFFFFFFF, $l0, $l19);
if (($addr = $l10 + 5472) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t100 = \ord($__bloodpdfEngineM[$addr]);
$t101 = ($t100 === 0);
if ($t101) { break 3; }
if (($addr = $l10 + 5496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t102;
$t103 = F1564::run($l0, $l5, 0, $l30);
$l16 = $t103;
do {
$t104 = ($l23 < 1);
if ($t104) { break 1; }
F64::run($l30);
} while (false);
$t105 = (($l16 & 255) !== 1);
if ($t105) { break 3; }
$t106 = F1892::run($l0, $l19, 1243920, $l27, $l29);
$l37 = $t106;
$t107 = F1892::run($l0, $l19, 1243992, $l26, $l29);
$l38 = $t107;
__storeI64($l32 + 8, 0);
__storeI64($l32, 0);
__storeF64($l10 + 5056, $l38);
__storeF64($l10 + 5048, $l37);
__storeI64($l10 + 5040, 4607182418800017408);
__storeI64($l10 + 5016, 4607182418800017408);
F1429::run(($l10 + 5424) & 0xFFFFFFFF, ($l10 + 5208) & 0xFFFFFFFF, ($l10 + 5016) & 0xFFFFFFFF);
$l16 = (($l16 >> 32) & 4294967295);
$t108 = !(($l16 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t108) { break 3; }
$l19 = ($l16 & 0xFFFFFFFF);
$t109 = F1894::run($l0, $l19, $l6);
$t110 = $t109 & 1;
if ($t110) { break 3; }
$t111 = F1897::run($l0, $l19);
$t112 = (($t111 & 1) === 0);
if ($t112) { break 3; }
F873::run(($l10 + 456) & 0xFFFFFFFF, $l0, $l19);
if (($addr = $l10 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t113;
__storeI64($l10 + 5008, $l23);
if (($addr = $l10 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 5000, $t114);
if (($addr = $l10 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 4992, $t115);
F1744::run(($l10 + 432) & 0xFFFFFFFF, ($l10 + 4992) & 0xFFFFFFFF);
if (($addr = $l10 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t116;
if (($addr = $l10 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t117;
if (($addr = $l10 + 432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t118;
do {
$t119 = ($l23 < 1);
if ($t119) { break 1; }
F64::run(($l10 + 4992) & 0xFFFFFFFF);
} while (false);
__storeI64($l10 + 5408, $l21);
__storeI32($l10 + 5404, 0);
__storeI32($l10 + 5400, $l24);
__storeI64($l10 + 5416, $l16);
F1898::run(($l10 + 5376) & 0xFFFFFFFF, $l0, $l19, ($l10 + 5400) & 0xFFFFFFFF, $l27, $l26, $l29);
do {
$t120 = ($l16 < 1);
if ($t120) { break 1; }
F64::run(($l10 + 5400) & 0xFFFFFFFF);
} while (false);
if (($addr = $l10 + 5376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t121;
if (($addr = $l10 + 5384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t122;
F1567::run(($l10 + 5352) & 0xFFFFFFFF, (($l16 === 0)) ? 1298688 : $l19, $l16, ($l10 + 5424) & 0xFFFFFFFF);
do {
if (($addr = $l10 + 5392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t124 = ($t123 === 0);
if ($t124) { break 1; }
F85::run($l19);
} while (false);
if (($addr = $l10 + 5352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t125;
if (($addr = $l10 + 5360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t126;
F1901::run(($l10 + 4296) & 0xFFFFFFFF, (($l16 === 0)) ? 1298688 : $l19, $l16);
if (($addr = $l10 + 5368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t128 = (((int)(($t127 === 0))) === 0);
if ($t128) { break 2; }
break 3;
} while (false);
F1898::run(($l10 + 5328) & 0xFFFFFFFF, $l0, $l19, ($l10 + 5616) & 0xFFFFFFFF, $l27, $l26, $l29);
do {
$t129 = ($l16 < 1);
if ($t129) { break 1; }
F64::run(($l10 + 5616) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l10 + 5336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t130;
$t131 = ($l16 === 0);
if ($t131) { break 1; }
if (($addr = $l10 + 5328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t132;
F1567::run(($l10 + 5304) & 0xFFFFFFFF, $l19, $l16, ($l10 + 5208) & 0xFFFFFFFF);
do {
if (($addr = $l10 + 5344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t134 = ($t133 === 0);
if ($t134) { break 1; }
F85::run($l19);
} while (false);
if (($addr = $l10 + 5304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t135;
if (($addr = $l10 + 5312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t136;
F1901::run(($l10 + 4296) & 0xFFFFFFFF, (($l16 === 0)) ? 1298688 : $l19, $l16);
if (($addr = $l10 + 5320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t138 = (((int)(($t137 === 0))) === 0);
if ($t138) { break 2; }
break 3;
} while (false);
if (($addr = $l10 + 5344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t140 = ($t139 === 0);
if ($t140) { break 2; }
if (($addr = $l10 + 5328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t141;
} while (false);
F85::run($l19);
} while (false);
$l19 = ($l22 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l10 + 4296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t142;
if (($addr = $l10 + 4304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t143;
$l19 = (($l16 === 0)) ? 1298688 : $l22;
} while (false);
F1916::run(($l10 + 4264) & 0xFFFFFFFF, $l19, $l16);
$t144 = ($l16 === 0);
if ($t144) { break 2; }
if (($addr = $l10 + 4280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t146 = ($t145 <= (1.0E-9));
if ($t146) { break 2; }
if (($addr = $l10 + 4288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t148 = ($t147 <= (1.0E-9));
if ($t148) { break 2; }
F1842::run($l9, ($l10 + 4296) & 0xFFFFFFFF, $l28);
$l19 = 1;
} while (false);
do {
$t149 = ($l7 > 11);
if ($t149) { break 1; }
if (($addr = $l10 + 4648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t150;
if (($addr = $l10 + 4640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t152 = (((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t151) === 0);
if ($t152) { break 1; }
if (($addr = $l10 + 4891) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t153 = \ord($__bloodpdfEngineM[$addr]);
$t154 = $t153 & 1;
if ($t154) { break 1; }
$t155 = F2207::run($l0, $l1, ($l10 + 4896) & 0xFFFFFFFF, $l2, ($l10 + 4400) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l7, $l8, $l9);
$l20 = $t155 & 255;
$t156 = ($l20 === 2);
if ($t156) { break 3; }
} while (false);
$t157 = F383::run(1231864, ($l10 + 4896) & 0xFFFFFFFF);
$t158 = (($t157 & 1) === 0);
if ($t158) { break 3; }
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t159;
do {
if (($addr = $l10 + 4816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t160;
$t161 = (((int)(($l26 < (1.0)))) === 0);
if ($t161) { break 1; }
F1833::run($l9, $l26);
} while (false);
$l2 = 0;
do {
$l14 = (int)(($l17 < -6917529027641081856));
$t162 = ((($l14) ? (((($l17 >> 56) & 255)) & 31) : $l18) !== 6);
if ($t162) { break 1; }
$t163 = F21::run(($l14) ? (($l10 + 4896) & 0xFFFFFFFF) : $l12, 1056569, 6);
$l2 = (int)(($t163 === 0));
} while (false);
do {
$t164 = ($l17 < 1);
if ($t164) { break 1; }
F64::run(($l10 + 4896) & 0xFFFFFFFF);
} while (false);
$t165 = ($l2 === 0);
if ($t165) { break 4; }
$t166 = F1917::run($l0, $l1, $l13);
F2204::run($l0, $t166, ($l10 + 4400) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, ($l7 + 1) & 0xFFFFFFFF, $l8, $l9);
break 5;
} while (false);
$l19 = 0;
if (($addr = $l10 + 4312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t168 = ($t167 === 0);
if ($t168) { break 1; }
F85::run($l22);
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
do {
$t169 = ($l17 < 1);
if ($t169) { break 1; }
F64::run(($l10 + 4896) & 0xFFFFFFFF);
} while (false);
$t170 = ($l19 === 0);
if ($t170) { break 25; }
break 24;
} while (false);
$l2 = (int)(($l17 < -6917529027641081856));
$l22 = ($l2) ? (($l10 + 4896) & 0xFFFFFFFF) : $l12;
$l21 = ($l2) ? (((($l17 >> 56) & 255)) & 31) : $l18;
$t171 = ($l21 !== 3);
if ($t171) { break 9; }
$t172 = F21::run($l22, 1056717, 3);
$t173 = ($t172 === 0);
if ($t173) { break 3; }
$t174 = F21::run($l22, 1057758, 3);
$t175 = $t174;
if ($t175) { break 4; }
do {
$t176 = ($l17 < 1);
if ($t176) { break 1; }
F64::run(($l10 + 4896) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 340) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t177;
$t178 = ($l12 >= 4096);
if ($t178) { break 5; }
__storeI32($l5 + 340, ($l12 + 1) & 0xFFFFFFFF);
F1918::run(($l10 + 3664) & 0xFFFFFFFF, $l0, $l1);
if (($addr = $l10 + 3664) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t179 = \ord($__bloodpdfEngineM[$addr]);
$t180 = ($t179 === 0);
if ($t180) { break 14; }
if (($addr = $l10 + 3688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t181;
$l12 = ($l10 + 3672) & 0xFFFFFFFF;
$t182 = F1564::run($l0, $l5, 0, $l12);
$l17 = $t182;
do {
$t183 = ($l18 < 1);
if ($t183) { break 1; }
F64::run($l12);
} while (false);
$t184 = (($l17 & 255) !== 1);
if ($t184) { break 15; }
$l17 = (($l17 >> 32) & 4294967295);
$t185 = !(($l17 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t185) { break 16; }
$l12 = ($l17 & 0xFFFFFFFF);
$t186 = F1897::run($l0, $l12);
$t187 = (($t186 & 1) === 0);
if ($t187) { break 17; }
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t188;
do {
if (($addr = $l10 + 4816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t189;
$t190 = (((int)(($l26 < (1.0)))) === 0);
if ($t190) { break 1; }
F1833::run($l9, $l26);
} while (false);
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t192 = F1892::run($l0, $l1, 1243920, $l3, $t191);
$l27 = $t192;
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t194 = F1892::run($l0, $l1, 1243992, $l4, $t193);
$l29 = $t194;
F2205::run(($l10 + 3168) & 0xFFFFFFFF, ($l10 + 4400) & 0xFFFFFFFF);
if (($addr = $l6 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI328($l10 + 3646, (int)((($l17 ^ \PHP_INT_MIN) < ($t195 ^ \PHP_INT_MIN))));
F873::run(($l10 + 120) & 0xFFFFFFFF, $l0, $l12);
if (($addr = $l10 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t196;
__storeI64($l10 + 1504, $l18);
if (($addr = $l10 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 1496, $t197);
if (($addr = $l10 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 1488, $t198);
F1744::run(($l10 + 96) & 0xFFFFFFFF, ($l10 + 1488) & 0xFFFFFFFF);
if (($addr = $l10 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t199;
if (($addr = $l10 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t200;
if (($addr = $l10 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t201;
do {
$t202 = ($l18 < 1);
if ($t202) { break 1; }
F64::run(($l10 + 1488) & 0xFFFFFFFF);
} while (false);
$l14 = 0;
__storeI32($l10 + 3148, 0);
__storeI32($l10 + 3144, $l2);
__storeI64($l10 + 3160, $l11);
__storeI64($l10 + 3152, $l17);
do {
$l13 = (int)(($l11 < -6917529027641081856));
$t203 = ((($l13) ? (((($l11 >> 56) & 255)) & 31) : $l17) !== 6);
if ($t203) { break 1; }
$t204 = F21::run(($l13) ? (($l10 + 3144) & 0xFFFFFFFF) : $l2, 1055564, 6);
$l14 = (int)(($t204 === 0));
} while (false);
do {
$t205 = ($l11 < 1);
if ($t205) { break 1; }
F64::run(($l10 + 3144) & 0xFFFFFFFF);
} while (false);
$t206 = ($l14 === 0);
if ($t206) { break 6; }
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1893::run(($l10 + 80) & 0xFFFFFFFF, $l0, $l1, 1246992, $l3, $t207);
if (($addr = $l10 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t209 = ($t208 !== 1);
if ($t209) { break 7; }
$l2 = 0;
if (($addr = $l10 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t210;
break 8;
} while (false);
F2200::run($l0, $l1, ($l10 + 4400) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, ($l7 + 1) & 0xFFFFFFFF, $l8, $l9);
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
$t211 = (((int)(($l26 < (1.0)))) === 0);
if ($t211) { break 20; }
F2202::run($l9, $l11);
break 20;
} while (false);
do {
$t212 = ($l17 < 1);
if ($t212) { break 1; }
F64::run(($l10 + 4896) & 0xFFFFFFFF);
} while (false);
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t214 = F1892::run($l0, $l1, 1243920, $l3, $t213);
$l27 = $t214;
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t216 = F1892::run($l0, $l1, 1243992, $l4, $t215);
$l29 = $t216;
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1893::run(($l10 + 16) & 0xFFFFFFFF, $l0, $l1, 1246992, $l3, $t217);
if (($addr = $l10 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t218;
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t219;
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1893::run($l10, $l0, $l1, 1240312, $l4, $t220);
$l3 = (($l11 === 0)) ? $l3 : $l26;
$t221 = (((int)(($l3 > (0.0)))) === 0);
if ($t221) { break 9; }
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (($t223 === 0)) ? $l4 : $t222;
$t224 = (((int)(($l4 > (0.0)))) === 0);
if ($t224) { break 10; }
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t225;
do {
if (($addr = $l10 + 4816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t226;
$t227 = (((int)(($l26 < (1.0)))) === 0);
if ($t227) { break 1; }
F1833::run($l9, $l26);
} while (false);
do {
if (($addr = $l10 + 4887) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t228 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t228;
$t229 = $l12;
if ($t229) { break 1; }
F2208::run(($l10 + 720) & 0xFFFFFFFF, $l27, $l29, $l3, $l4, ($l10 + 4400) & 0xFFFFFFFF);
F1842::run($l9, ($l10 + 720) & 0xFFFFFFFF, 0);
} while (false);
F2205::run(($l10 + 3768) & 0xFFFFFFFF, ($l10 + 4400) & 0xFFFFFFFF);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
F1978::run(($l10 + 768) & 0xFFFFFFFF, $l0, $l1);
do {
do {
do {
do {
if (($addr = $l10 + 768) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t230 = \ord($__bloodpdfEngineM[$addr]);
$t231 = ($t230 !== 1);
if ($t231) { break 1; }
if (($addr = $l10 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t232;
if (($addr = $l10 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t233;
if (($addr = $l10 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l39 = $t234;
if (($addr = $l10 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l40 = $t235;
F1895::run(($l10 + 768) & 0xFFFFFFFF, $l0, $l1, 1232080);
if (($addr = $l10 + 768) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t236 = \ord($__bloodpdfEngineM[$addr]);
$t237 = $t236;
if ($t237) { break 2; }
$l17 = 0;
$l18 = 13;
$l2 = 0;
$l14 = 1052020;
break 3;
} while (false);
do {
do {
$t238 = ($l27 != (0.0));
if ($t238) { break 1; }
$t239 = ($l29 == (0.0));
if ($t239) { break 2; }
} while (false);
__storeI64($l10 + 1520, 0);
__storeI64($l10 + 1512, 4607182418800017408);
__storeI64($l10 + 1528, 0);
__storeF64($l10 + 1552, $l29);
__storeF64($l10 + 1544, $l27);
__storeI64($l10 + 1536, 4607182418800017408);
F1429::run(($l10 + 768) & 0xFFFFFFFF, ($l10 + 3768) & 0xFFFFFFFF, ($l10 + 1512) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l10 + 3768) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF, 48);
} while (false);
$l37 = $l4;
$l38 = $l3;
break 3;
} while (false);
if (($addr = $l10 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t240;
if (($addr = $l10 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t241;
if (($addr = $l10 + 780) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t242;
if (($addr = $l10 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t243;
} while (false);
__storeI64($l10 + 3752, $l18);
__storeI32($l10 + 3748, $l2);
__storeI32($l10 + 3744, $l14);
__storeF64($l10 + 1584, $l4);
__storeF64($l10 + 1576, $l3);
__storeF64($l10 + 1568, $l29);
__storeF64($l10 + 1560, $l27);
__storeI64($l10 + 3760, $l17);
F2198::run(($l10 + 3696) & 0xFFFFFFFF, $l40, $l39, $l38, $l37, ($l10 + 1560) & 0xFFFFFFFF, ($l10 + 3744) & 0xFFFFFFFF);
do {
$t244 = ($l17 < 1);
if ($t244) { break 1; }
F64::run(($l10 + 3744) & 0xFFFFFFFF);
} while (false);
F1429::run(($l10 + 768) & 0xFFFFFFFF, ($l10 + 3768) & 0xFFFFFFFF, ($l10 + 3696) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l10 + 3768) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF, 48);
} while (false);
F2200::run($l0, $l1, ($l10 + 3768) & 0xFFFFFFFF, $l38, $l37, $l5, $l6, ($l7 + 1) & 0xFFFFFFFF, $l8, $l9);
F1569::run(($l10 + 3768) & 0xFFFFFFFF);
do {
$t245 = $l12;
if ($t245) { break 1; }
F1409::run($l9);
} while (false);
$t246 = (((int)(($l26 < (1.0)))) === 0);
if ($t246) { break 19; }
F2202::run($l9, $l11);
break 19;
} while (false);
if (($addr = $l10 + 4891) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t247 = \ord($__bloodpdfEngineM[$addr]);
$t248 = ($t247 === 0);
if ($t248) { break 16; }
break 6;
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
break 17;
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
do {
do {
$t249 = ($l27 != (0.0));
if ($t249) { break 1; }
$t250 = ($l29 == (0.0));
if ($t250) { break 2; }
} while (false);
__storeI64($l10 + 1368, 0);
__storeI64($l10 + 1360, 4607182418800017408);
__storeI64($l10 + 1376, 0);
__storeF64($l10 + 1400, $l29);
__storeF64($l10 + 1392, $l27);
__storeI64($l10 + 1384, 4607182418800017408);
F1429::run(($l10 + 768) & 0xFFFFFFFF, ($l10 + 3168) & 0xFFFFFFFF, ($l10 + 1360) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l10 + 3168) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF, 48);
} while (false);
F2204::run($l0, $l12, ($l10 + 3168) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, ($l7 + 1) & 0xFFFFFFFF, $l8, $l9);
F1569::run(($l10 + 3168) & 0xFFFFFFFF);
break 15;
} while (false);
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1893::run(($l10 + 64) & 0xFFFFFFFF, $l0, $l12, 1246992, $l3, $t251);
if (($addr = $l10 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($t252 === 0));
if (($addr = $l10 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t253;
} while (false);
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1893::run(($l10 + 48) & 0xFFFFFFFF, $l0, $l1, 1240312, $l4, $t254);
do {
do {
if (($addr = $l10 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t256 = ($t255 !== 1);
if ($t256) { break 1; }
if (($addr = $l10 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t257;
$l39 = \unpack('e', \pack('q', $l11))[1];
$l37 = ($l2) ? $l3 : $l39;
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
$l1 = 0;
$l40 = \unpack('e', \pack('q', $l17))[1];
$l38 = $l40;
break 2;
} while (false);
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t258;
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
F1893::run(($l10 + 32) & 0xFFFFFFFF, $l0, $l12, 1240312, $l4, $l37);
$l39 = \unpack('e', \pack('q', $l11))[1];
$l37 = ($l2) ? $l3 : $l39;
if (($addr = $l10 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l40 = $t259;
$t260 = __loadI648U($l10 + 32);
$l1 = (int)(($t260 === 0));
$l38 = ($l1) ? $l4 : $l40;
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 3096) & 0xFFFFFFFF, ($l10 + 3168) & 0xFFFFFFFF, 48);
F1978::run(($l10 + 768) & 0xFFFFFFFF, $l0, $l12);
do {
do {
do {
do {
if (($addr = $l10 + 768) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t261 = \ord($__bloodpdfEngineM[$addr]);
$t262 = ($t261 !== 1);
if ($t262) { break 1; }
if (($addr = $l10 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t263;
if (($addr = $l10 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t264;
if (($addr = $l10 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t265;
if (($addr = $l10 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l42 = $t266;
F1895::run(($l10 + 768) & 0xFFFFFFFF, $l0, $l12, 1232080);
$l38 = ($l1) ? $l4 : $l40;
$l37 = ($l2) ? $l3 : $l39;
if (($addr = $l10 + 768) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t267 = \ord($__bloodpdfEngineM[$addr]);
$t268 = $t267;
if ($t268) { break 2; }
$l11 = 0;
$l17 = 13;
$l1 = 0;
$l2 = 1052020;
break 3;
} while (false);
do {
$t269 = ($l27 != (0.0));
if ($t269) { break 1; }
$t270 = ($l29 == (0.0));
if ($t270) { break 4; }
} while (false);
__storeI64($l10 + 1416, 0);
__storeI64($l10 + 1408, 4607182418800017408);
__storeI64($l10 + 1424, 0);
__storeF64($l10 + 1448, $l29);
__storeF64($l10 + 1440, $l27);
__storeI64($l10 + 1432, 4607182418800017408);
F1429::run(($l10 + 768) & 0xFFFFFFFF, ($l10 + 3168) & 0xFFFFFFFF, ($l10 + 1408) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l10 + 3168) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF, 48);
break 3;
} while (false);
if (($addr = $l10 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t271;
if (($addr = $l10 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t272;
if (($addr = $l10 + 780) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t273;
if (($addr = $l10 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t274;
} while (false);
__storeI64($l10 + 3080, $l17);
__storeI32($l10 + 3076, $l1);
__storeI32($l10 + 3072, $l2);
__storeF64($l10 + 1480, $l38);
__storeF64($l10 + 1472, $l37);
__storeF64($l10 + 1464, $l29);
__storeF64($l10 + 1456, $l27);
__storeI64($l10 + 3088, $l11);
F2198::run(($l10 + 3024) & 0xFFFFFFFF, $l42, $l41, $l3, $l4, ($l10 + 1456) & 0xFFFFFFFF, ($l10 + 3072) & 0xFFFFFFFF);
do {
$t275 = ($l11 < 1);
if ($t275) { break 1; }
F64::run(($l10 + 3072) & 0xFFFFFFFF);
} while (false);
F1429::run(($l10 + 768) & 0xFFFFFFFF, ($l10 + 3168) & 0xFFFFFFFF, ($l10 + 3024) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l10 + 3168) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF, 48);
} while (false);
F1979::run(($l10 + 3168) & 0xFFFFFFFF, $l0, $l12, $l3, $l4, $l6, 0);
if (($addr = $l10 + 3654) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t276 = \ord($__bloodpdfEngineM[$addr]);
$t277 = $t276;
if ($t277) { break 10; }
if (($addr = $l10 + 3584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t279 = (((int)(($t278 > (0.0)))) === 0);
if ($t279) { break 11; }
do {
if (($addr = $l10 + 3655) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t280 = \ord($__bloodpdfEngineM[$addr]);
$t281 = $t280;
if ($t281) { break 1; }
$t282 = (((int)(($l37 > (0.0)))) === 0);
if ($t282) { break 1; }
$t283 = (((int)(($l38 > (0.0)))) === 0);
if ($t283) { break 1; }
F2208::run(($l10 + 696) & 0xFFFFFFFF, $l27, $l29, $l37, $l38, ($l10 + 3096) & 0xFFFFFFFF);
F1842::run($l9, ($l10 + 696) & 0xFFFFFFFF, 0);
F2200::run($l0, $l12, ($l10 + 3168) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, ($l7 + 1) & 0xFFFFFFFF, $l8, $l9);
F1569::run(($l10 + 3168) & 0xFFFFFFFF);
F1409::run($l9);
break 14;
} while (false);
F2200::run($l0, $l12, ($l10 + 3168) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, ($l7 + 1) & 0xFFFFFFFF, $l8, $l9);
F1569::run(($l10 + 3168) & 0xFFFFFFFF);
break 13;
} while (false);
if (($addr = $l10 + 4891) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t284 = \ord($__bloodpdfEngineM[$addr]);
$t285 = ($t284 === 0);
if ($t285) { break 11; }
$t286 = ($l21 !== 4);
if ($t286) { break 1; }
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t288 = ($t287 === 1954047348);
if ($t288) { break 11; }
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
$t289 = ($l17 < 1);
if ($t289) { break 12; }
F64::run(($l10 + 4896) & 0xFFFFFFFF);
break 12;
} while (false);
F48::run(2006229410, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
break 10;
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
break 9;
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
break 8;
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
break 7;
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
break 6;
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
break 5;
} while (false);
F1569::run(($l10 + 3168) & 0xFFFFFFFF);
break 3;
} while (false);
F1569::run(($l10 + 3168) & 0xFFFFFFFF);
break 2;
} while (false);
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
$t290 = F383::run(1231816, ($l10 + 4896) & 0xFFFFFFFF);
$t291 = (($t290 & 1) === 0);
if ($t291) { break 1; }
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1898::run(($l10 + 3000) & 0xFFFFFFFF, $l0, $l1, ($l10 + 4896) & 0xFFFFFFFF, $l3, $l4, $t292);
$t293 = F383::run(1232296, ($l10 + 4896) & 0xFFFFFFFF);
$t294 = (($t293 & 1) === 0);
if ($t294) { break 2; }
do {
if (($addr = $l10 + 4696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t295;
if (($addr = $l10 + 4688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t297 = (((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t296) !== 0);
if ($t297) { break 1; }
if (($addr = $l10 + 4720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t298;
if (($addr = $l10 + 4712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t300 = (((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t299) !== 0);
if ($t300) { break 1; }
if (($addr = $l10 + 4744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t301;
if (($addr = $l10 + 4736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t303 = (((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t302) === 0);
if ($t303) { break 3; }
} while (false);
if (($addr = $l10 + 3016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 2992, $t304);
if (($addr = $l10 + 3008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 2984, $t305);
if (($addr = $l10 + 3000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 2976, $t306);
F2209::run(($l10 + 2976) & 0xFFFFFFFF);
$l31 = 1;
break 3;
} while (false);
$l12 = 0;
$l18 = (\is_int($v64 = $l21 + -4) ? $v64 : __add64($l21, -4));
$t307 = ((1 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t307) { break 9; }
$t308 = ($l18 & 0xFFFFFFFF);
if ($t308 === 0) { break 3; } elseif ($t308 === 1) { break 4; } else { break 3; }
} while (false);
__storeI64($l10 + 2992, 0);
__storeI64($l10 + 2984, 0);
__storeI64($l10 + 2976, 0);
$l31 = 0;
} while (false);
do {
do {
if (($addr = $l10 + 4672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t309;
if (($addr = $l10 + 4664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t311 = (((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t310) === 0);
if ($t311) { break 1; }
$t312 = F1564::run($l0, $l5, 6, ($l10 + 4656) & 0xFFFFFFFF);
$l18 = $t312;
$t313 = (($l18 & 255) !== 1);
if ($t313) { break 1; }
$l12 = 4294967295;
do {
$l18 = (($l18 >> 32) & 4294967295);
$t314 = !(($l18 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t314) { break 1; }
$t315 = __loadI32((((($l14 + (__mul32((($l18 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l12 = $t315;
} while (false);
$l25 = ((($l10 + 2920) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l27 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t316 = ($l12 === 4294967295);
if ($t316) { break 2; }
$t317 = !(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t317) { break 7; }
do {
$l2 = ($l14 + ((($l12 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t318 = __loadI328U((($l2 + 26) & 0xFFFFFFFF));
$t319 = ($t318 !== 1);
if ($t319) { break 1; }
F873::run(($l10 + 184) & 0xFFFFFFFF, $l0, $l12);
if (($addr = $l10 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t320 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t320;
__storeI64($l10 + 1352, $l16);
if (($addr = $l10 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 1344, $t321);
if (($addr = $l10 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 1336, $t322);
F1744::run(($l10 + 160) & 0xFFFFFFFF, ($l10 + 1336) & 0xFFFFFFFF);
__storeI32($l10 + 676, 0);
if (($addr = $l10 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t323;
__storeI64($l10 + 688, $l18);
if (($addr = $l10 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t324;
__storeI64($l10 + 680, $l23);
if (($addr = $l10 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t325 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t325;
__storeI32($l10 + 672, $l15);
do {
$t326 = ($l16 < 1);
if ($t326) { break 1; }
F64::run(($l10 + 1336) & 0xFFFFFFFF);
} while (false);
$l13 = 0;
do {
$l24 = (int)(($l18 < -6917529027641081856));
$t327 = ((($l24) ? (((($l18 >> 56) & 255)) & 31) : $l23) !== 14);
if ($t327) { break 1; }
$t328 = F21::run(($l24) ? (($l10 + 672) & 0xFFFFFFFF) : $l15, 1053218, 14);
$l13 = (int)(($t328 === 0));
} while (false);
do {
$t329 = ($l18 < 1);
if ($t329) { break 1; }
F64::run(($l10 + 672) & 0xFFFFFFFF);
} while (false);
$t330 = ($l13 === 0);
if ($t330) { break 1; }
F1895::run(($l10 + 2920) & 0xFFFFFFFF, $l0, $l12, 1231888);
if (($addr = $l10 + 2920) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t331 = \ord($__bloodpdfEngineM[$addr]);
$t332 = ($t331 === 0);
if ($t332) { break 1; }
if (($addr = $l25 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 2968, $t333);
if (($addr = $l25 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 2960, $t334);
if (($addr = $l25) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 2952, $t335);
$t336 = F2043::run(($l10 + 2952) & 0xFFFFFFFF, 0.0);
$l26 = $t336;
do {
if (($addr = $l10 + 2968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t338 = ($t337 < 1);
if ($t338) { break 1; }
F64::run(($l10 + 2952) & 0xFFFFFFFF);
} while (false);
$t339 = ($l27 > $l26);
if ($t339) { break 1; }
$t340 = ($l26 != $l26);
if ($t340) { break 1; }
do {
$t341 = ($l27 == $l26);
if ($t341) { break 1; }
$l27 = $l26;
break 2;
} while (false);
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
} while (false);
$t342 = __loadI32((($l2 + 8) & 0xFFFFFFFF));
$l12 = $t342;
continue 1;
}
} while (false);
$t343 = ($l27 > (0.1));
if ($t343) { break 2; }
} while (false);
$t344 = ($l21 === 4);
if ($t344) { break 9; }
break 10;
} while (false);
$t345 = ($l21 !== 4);
if ($t345) { break 9; }
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t347 = ($t346 !== 1952671090);
if ($t347) { break 8; }
if (($addr = $l10 + 4476) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t348 = \ord($__bloodpdfEngineM[$addr]);
$t349 = (($t348 & 1) === 0);
if ($t349) { break 8; }
if (($addr = $l10 + 4508) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t350 = \ord($__bloodpdfEngineM[$addr]);
$t351 = $t350 & 1;
if ($t351) { break 8; }
do {
$t352 = ($l17 < 1);
if ($t352) { break 1; }
F64::run(($l10 + 4896) & 0xFFFFFFFF);
} while (false);
if (($addr = $l10 + 3000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t353;
if (($addr = $l10 + 3008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t354;
$l12 = (($l11 === 0)) ? 1298688 : $l2;
F1916::run(($l10 + 2888) & 0xFFFFFFFF, $l12, $l11);
F1567::run(($l10 + 2864) & 0xFFFFFFFF, $l12, $l11, ($l10 + 4400) & 0xFFFFFFFF);
do {
if (($addr = $l10 + 3016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t356 = ($t355 === 0);
if ($t356) { break 1; }
F85::run($l2);
} while (false);
if (($addr = $l10 + 2864) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t357;
if (($addr = $l10 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t358;
F1916::run(($l10 + 2832) & 0xFFFFFFFF, (($l11 === 0)) ? 1298688 : $l12, $l11);
do {
if (($addr = $l10 + 2880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t360 = ($t359 === 0);
if ($t360) { break 1; }
F85::run($l12);
} while (false);
$t361 = F2046::run(($l10 + 4400) & 0xFFFFFFFF);
$l4 = $t361;
if (($addr = $l10 + 4816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 4477) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t363 = \ord($__bloodpdfEngineM[$addr]);
$t364 = __loadI32((((($l10 + 4400) & 0xFFFFFFFF) + (($t363 & 1) ? 474 : 72)) & 0xFFFFFFFF));
$l12 = $t364;
if (($addr = $l10 + 4824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t366 = F2044::run(($t362 * ((float)($l12 >> (24 & 31)))) * $t365);
__storeI328($l10 + 2831, $t366);
__storeI328($l10 + 2830, $l12 >> (16 & 31));
__storeI328($l10 + 2829, $l12 >> (8 & 31));
__storeI328($l10 + 2828, $l12);
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t367 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1893::run(($l10 + 144) & 0xFFFFFFFF, $l0, $l1, 1232128, $l3, $t367);
__storeI64($l10 + 2808, 0);
__storeI64($l10 + 2800, -4647714812233515008);
__storeI64($l10 + 2792, -4647714812233515008);
__storeI64($l10 + 2816, 0);
if (($addr = $l10 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t369 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $l4 * ((($t369 === 0)) ? (0.0) : $t368);
__storeF64($l10 + 2784, $l3);
__storeF64($l10 + 2776, $l3);
__storeF64($l10 + 2768, $l3);
__storeF64($l10 + 2760, $l3);
F2210::run($l9, ($l10 + 2832) & 0xFFFFFFFF, ($l10 + 2760) & 0xFFFFFFFF, ($l10 + 2828) & 0xFFFFFFFF, $l27 * $l4);
break 11;
} while (false);
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = (int)(($t370 === 1954047348));
break 6;
} while (false);
$t371 = F21::run($l22, 1058916, 5);
$t372 = $t371;
if ($t372) { break 5; }
do {
$t373 = ($l17 < 1);
if ($t373) { break 1; }
F64::run(($l10 + 4896) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l5 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t375 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t376 = F532::run($l5, $t374, $t375, $l1);
$l11 = $t376;
if (($addr = $l5 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t378 = !(($l11 ^ \PHP_INT_MIN) < ($t377 ^ \PHP_INT_MIN));
if ($t378) { break 1; }
if (($addr = $l5 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t379 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l5 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t380;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t381;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t382;
__storeI64($l10 + 5232, 0);
__storeI64($l10 + 5224, 0);
__storeI64($l10 + 5216, 0);
__storeI64($l10 + 5208, 0);
do {
if (($addr = $l10 + 4885) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t383 = \ord($__bloodpdfEngineM[$addr]);
$t384 = ($t383 !== 1);
if ($t384) { break 1; }
if (($addr = $l10 + 4816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t385;
$t386 = ($l37 <= (0.0));
if ($t386) { break 1; }
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t387 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t387;
$t388 = F1892::run($l0, $l1, 1243920, $l3, $l29);
$l38 = $t388;
$t389 = F1892::run($l0, $l1, 1243992, $l4, $l29);
$l39 = $t389;
F1893::run(($l10 + 368) & 0xFFFFFFFF, $l0, $l1, 1246992, $l3, $l29);
if (($addr = $l10 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t390;
if (($addr = $l10 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t391;
F1893::run(($l10 + 352) & 0xFFFFFFFF, $l0, $l1, 1240312, $l4, $l29);
if (($addr = $l10 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t392 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t392;
if (($addr = $l10 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t393 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t393;
do {
do {
$t394 = ($l17 !== 0);
if ($t394) { break 1; }
$l3 = __fdiv(($l27 * ((($l11 === 0)) ? $l26 : (\unpack('e', \pack('q', $l18))[1]))), $l26);
break 2;
} while (false);
$l3 = \unpack('e', \pack('q', $l16))[1];
} while (false);
do {
do {
$t395 = ($l11 !== 0);
if ($t395) { break 1; }
$l4 = __fdiv(($l26 * $l3), $l27);
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', $l18))[1];
} while (false);
$t396 = ($l3 <= (0.0));
if ($t396) { break 1; }
$t397 = ($l4 <= (0.0));
if ($t397) { break 1; }
__storeF64($l10 + 5448, $l4);
__storeF64($l10 + 5440, $l3);
__storeF64($l10 + 5432, $l39);
__storeF64($l10 + 5424, $l38);
F1895::run(($l10 + 5208) & 0xFFFFFFFF, $l0, $l1, 1232080);
do {
do {
if (($addr = $l10 + 5208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t398 = \ord($__bloodpdfEngineM[$addr]);
$t399 = $t398;
if ($t399) { break 1; }
$l11 = 0;
$l17 = 13;
$l0 = 0;
$l1 = 1052020;
break 2;
} while (false);
if (($addr = $l10 + 5232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t400 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t400;
if (($addr = $l10 + 5224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t401 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t401;
if (($addr = $l10 + 5220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t402 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t402;
if (($addr = $l10 + 5216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t403 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t403;
} while (false);
__storeI64($l10 + 5176, $l11);
__storeI64($l10 + 5168, $l17);
__storeI32($l10 + 5164, $l0);
__storeI32($l10 + 5160, $l1);
F2198::run(($l10 + 768) & 0xFFFFFFFF, 0.0, 0.0, $l27, $l26, ($l10 + 5424) & 0xFFFFFFFF, ($l10 + 5160) & 0xFFFFFFFF);
if (($addr = $l10 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t404 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l10 + 5264, $t404);
if (($addr = $l10 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t405 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l10 + 5256, $t405);
if (($addr = $l10 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t406 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l10 + 5280, $l26 * $t406);
if (($addr = $l10 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l10 + 5272, $l27 * $t407);
do {
$t408 = (((int)(($l37 < (1.0)))) === 0);
if ($t408) { break 1; }
F1833::run($l9, $l37);
} while (false);
F1407::run($l9, ($l10 + 4400) & 0xFFFFFFFF);
F1744::run(($l10 + 328) & 0xFFFFFFFF, ($l10 + 5160) & 0xFFFFFFFF);
__storeI32($l10 + 5068, 0);
if (($addr = $l10 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t409 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t409;
__storeI64($l10 + 5080, $l11);
if (($addr = $l10 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 5072, $t410);
if (($addr = $l10 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t411 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l10 + 5064, $t411);
do {
if (($addr = $l10 + 5176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t412 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t413 = ($t412 < 1);
if ($t413) { break 1; }
F64::run(($l10 + 5160) & 0xFFFFFFFF);
} while (false);
$t414 = F341::run(($l10 + 5064) & 0xFFFFFFFF, 1231768);
$l0 = $t414;
do {
$t415 = ($l11 < 1);
if ($t415) { break 1; }
F64::run(($l10 + 5064) & 0xFFFFFFFF);
} while (false);
do {
$t416 = (($l0 & 1) === 0);
if ($t416) { break 1; }
__fill($__bloodpdfEngineM, ($l10 + 768) & 0xFFFFFFFF, 0, 64);
__storeI64($l10 + 808, -4647714812233515008);
__storeI64($l10 + 800, -4647714812233515008);
F2061::run($l9, ($l10 + 5424) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF);
} while (false);
F1865::run($l9, $l7, ($l10 + 5256) & 0xFFFFFFFF);
F1409::run($l9);
$t417 = (((int)(($l37 < (1.0)))) === 0);
if ($t417) { break 1; }
F1839::run($l9);
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
break 12;
} while (false);
if (($addr = $l10 + 4885) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t418 = \ord($__bloodpdfEngineM[$addr]);
$t419 = ($t418 !== 1);
if ($t419) { break 2; }
$l7 = ($l5 + 128) & 0xFFFFFFFF;
F545::run(($l10 + 416) & 0xFFFFFFFF, $l7, $l1);
$t420 = __loadI648U($l10 + 416);
$t421 = (((int)(($t420 === 0))) === 0);
if ($t421) { break 3; }
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t422 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1893::run(($l10 + 400) & 0xFFFFFFFF, $l0, $l1, 1246992, $l3, $t422);
do {
if (($addr = $l10 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t423 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t424 = ($t423 === 0);
if ($t424) { break 1; }
if (($addr = $l10 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t425 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t426 = (((int)(($t425 > (0.0)))) === 0);
if ($t426) { break 5; }
} while (false);
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t427;
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
F1893::run(($l10 + 384) & 0xFFFFFFFF, $l0, $l1, 1240312, $l4, $l3);
do {
if (($addr = $l10 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t429 = ($t428 === 0);
if ($t429) { break 1; }
if (($addr = $l10 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t430 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t431 = (((int)(($t430 > (0.0)))) === 0);
if ($t431) { break 12; }
} while (false);
F291::run($l7, $l1, 1);
F666::run(($l10 + 768) & 0xFFFFFFFF, $l0, $l1, 1232176);
do {
do {
if (($addr = $l10 + 768) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t432 = \ord($__bloodpdfEngineM[$addr]);
$t433 = $t432;
if ($t433) { break 1; }
F666::run(($l10 + 768) & 0xFFFFFFFF, $l0, $l1, 1232320);
if (($addr = $l10 + 768) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t434 = \ord($__bloodpdfEngineM[$addr]);
$t435 = $t434;
if ($t435) { break 1; }
$l11 = 0;
$l7 = 0;
$l12 = 1097352;
$l17 = 0;
break 2;
} while (false);
if (($addr = $l10 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t436;
if (($addr = $l10 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t437;
if (($addr = $l10 + 780) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t438 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t438;
if (($addr = $l10 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t439 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t439;
} while (false);
$t440 = F68::run(($l5 + 256) & 0xFFFFFFFF, 32, 1057053569);
$l0 = $t440;
__storeI64($l0 + 24, $l17);
__storeI64($l0 + 16, $l11);
__storeI32($l0 + 12, $l7);
__storeI32($l0 + 8, $l12);
__storeI32($l0, $l1);
break 11;
} while (false);
F48::run(528526784, 903);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
break 9;
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
break 8;
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
break 7;
} while (false);
do {
$t441 = ($l17 < 1);
if ($t441) { break 1; }
F64::run(($l10 + 4896) & 0xFFFFFFFF);
} while (false);
do {
do {
$t442 = ($l12 === 0);
if ($t442) { break 1; }
do {
if (($addr = $l10 + 4885) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t443 = \ord($__bloodpdfEngineM[$addr]);
$t444 = ($t443 === 0);
if ($t444) { break 1; }
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t445 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t445;
do {
if (($addr = $l10 + 4816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t446;
$l12 = (int)(($l26 < (1.0)));
$t447 = ($l12 === 0);
if ($t447) { break 1; }
F1833::run($l9, $l26);
} while (false);
$l38 = ($l12) ? (1.0) : $l26;
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t448 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t449 = F1892::run($l0, $l1, 1243920, $l3, $t448);
$l27 = $t449;
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t450 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t451 = F1892::run($l0, $l1, 1243992, $l4, $t450);
$l29 = $t451;
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t452 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t453 = F1892::run($l0, $l1, 1243944, $l3, $t452);
$l39 = $t453;
if (($addr = $l10 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t455 = F1892::run($l0, $l1, 1244016, $l4, $t454);
$l37 = $t455;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t456 = ($l15 === 4294967295);
if ($t456) { break 4; }
do {
$t457 = !(($l15 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t457) { break 1; }
do {
$l12 = ($l14 + ((($l15 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t458 = __loadI328U((($l12 + 26) & 0xFFFFFFFF));
$t459 = ($t458 !== 1);
if ($t459) { break 1; }
F873::run(($l10 + 304) & 0xFFFFFFFF, $l0, $l15);
if (($addr = $l10 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t460;
__storeI64($l10 + 1328, $l18);
if (($addr = $l10 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 1320, $t461);
if (($addr = $l10 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t462 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 1312, $t462);
F1744::run(($l10 + 280) & 0xFFFFFFFF, ($l10 + 1312) & 0xFFFFFFFF);
__storeI32($l10 + 652, 0);
if (($addr = $l10 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t463 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t463;
__storeI64($l10 + 664, $l17);
if (($addr = $l10 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t464 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t464;
__storeI64($l10 + 656, $l16);
if (($addr = $l10 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t465 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t465;
__storeI32($l10 + 648, $l13);
do {
$t466 = ($l18 < 1);
if ($t466) { break 1; }
F64::run(($l10 + 1312) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
do {
$l22 = (int)(($l17 < -6917529027641081856));
$t467 = ((($l22) ? (((($l17 >> 56) & 255)) & 31) : $l16) !== 5);
if ($t467) { break 1; }
$t468 = F21::run(($l22) ? (($l10 + 648) & 0xFFFFFFFF) : $l13, 1054911, 5);
$l2 = (int)(($t468 === 0));
} while (false);
do {
$t469 = ($l17 < 1);
if ($t469) { break 1; }
F64::run(($l10 + 648) & 0xFFFFFFFF);
} while (false);
$t470 = $l2;
if ($t470) { break 6; }
} while (false);
$t471 = __loadI32((($l12 + 8) & 0xFFFFFFFF));
$l15 = $t471;
continue 2;
} while (false);
break;
}
F48::run(528526784, 1206);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
break 8;
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
break 7;
} while (false);
__storeI64($l10 + 2752, 0);
__storeI64($l10 + 2744, 0);
__storeI64($l10 + 2736, 0);
__storeI64($l10 + 2712, 0);
__storeI64($l10 + 2720, 0);
__storeI64($l10 + 2728, 0);
if (($addr = $l10 + 4560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 2680, $t472);
if (($addr = $l10 + 4568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t473 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 2688, $t473);
if (($addr = $l10 + 4576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t474 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t474;
__storeI64($l10 + 2696, $l11);
$l27 = $l27 + $l39;
__storeF64($l10 + 2704, $l27);
do {
do {
$t475 = ($l11 > 0);
if ($t475) { break 1; }
$t476 = ($l11 !== -5764607523034234880);
if ($t476) { break 2; }
} while (false);
F73::run(($l10 + 2680) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t477 = ($l15 !== 4294967295);
if ($t477) { break 1; }
__storeI64($l10 + 2672, 0);
__storeI64($l10 + 2664, 0);
__storeI64($l10 + 2656, 0);
F2211::run($l0, $l1, 0, ($l10 + 2656) & 0xFFFFFFFF);
F264::run(($l10 + 256) & 0xFFFFFFFF, ($l10 + 2656) & 0xFFFFFFFF);
__storeI32($l10 + 1292, 0);
if (($addr = $l10 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t478 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t478;
__storeI64($l10 + 1304, $l11);
if (($addr = $l10 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 1296, $t479);
if (($addr = $l10 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l10 + 1288, $t480);
F2212::run(($l10 + 232) & 0xFFFFFFFF, ($l10 + 1288) & 0xFFFFFFFF);
if (($addr = $l10 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t481;
__storeI64($l10 + 1280, $l17);
if (($addr = $l10 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t482 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 1272, $t482);
if (($addr = $l10 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t483 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 1264, $t483);
do {
$t484 = ($l11 < 1);
if ($t484) { break 1; }
F64::run(($l10 + 1288) & 0xFFFFFFFF);
} while (false);
F65::run(($l10 + 208) & 0xFFFFFFFF, ($l10 + 1264) & 0xFFFFFFFF);
if (($addr = $l10 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t485 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t485;
__storeI64($l10 + 2648, $l11);
if (($addr = $l10 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 2640, $t486);
if (($addr = $l10 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t487 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 2632, $t487);
do {
$t488 = ($l17 < 1);
if ($t488) { break 1; }
F64::run(($l10 + 1264) & 0xFFFFFFFF);
} while (false);
F2213::run(($l10 + 2152) & 0xFFFFFFFF, $l0, $l5, ($l10 + 2632) & 0xFFFFFFFF, ($l10 + 4400) & 0xFFFFFFFF, $l27, $l29 + $l37, $l38, $l8);
do {
$t489 = ($l11 < 1);
if ($t489) { break 1; }
F64::run(($l10 + 2632) & 0xFFFFFFFF);
} while (false);
if (($addr = $l10 + 2152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t490 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t490;
__copy($__bloodpdfEngineM, ($l10 + 768) & 0xFFFFFFFF, (($l10 + 2152) & 0xFFFFFFFF) | 1, 471);
do {
do {
$t491 = ($l1 === 0);
if ($t491) { break 1; }
__copy($__bloodpdfEngineM, ($l10 + 1688) & 0xFFFFFFFF, ($l10 + 775) & 0xFFFFFFFF, 464);
F2214::run(($l10 + 2736) & 0xFFFFFFFF, ($l10 + 1688) & 0xFFFFFFFF, ($l10 + 4400) & 0xFFFFFFFF);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
break 2;
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
} while (false);
F2215::run(($l10 + 2736) & 0xFFFFFFFF, ($l10 + 2680) & 0xFFFFFFFF, $l27, ($l10 + 2712) & 0xFFFFFFFF);
if (($addr = $l10 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t492 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t493 = ($t492 < 1);
if ($t493) { break 3; }
break 2;
} while (false);
__storeF64($l10 + 1680, $l27);
__storeI328($l10 + 1671, 0);
__storeI328($l10 + 1670, 0);
__storeF64($l10 + 1672, $l29 + $l37);
F2216::run($l0, $l1, ($l10 + 4400) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l38, 0, ($l10 + 1680) & 0xFFFFFFFF, ($l10 + 1672) & 0xFFFFFFFF, ($l10 + 1671) & 0xFFFFFFFF, ($l10 + 1670) & 0xFFFFFFFF, ($l10 + 2736) & 0xFFFFFFFF, ($l10 + 2680) & 0xFFFFFFFF, ($l10 + 2704) & 0xFFFFFFFF, $l8, ($l10 + 2712) & 0xFFFFFFFF);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
if (($addr = $l10 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t494 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2215::run(($l10 + 2736) & 0xFFFFFFFF, ($l10 + 2680) & 0xFFFFFFFF, $t494, ($l10 + 2712) & 0xFFFFFFFF);
if (($addr = $l10 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t495 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t496 = ($t495 < 1);
if ($t496) { break 2; }
} while (false);
F64::run(($l10 + 2680) & 0xFFFFFFFF);
} while (false);
if (($addr = $l10 + 2736) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t497 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 2744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t498 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 2752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t499 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1573::run($t497, $t498, $t499);
F1558::run($l0, $l5, $l6, $l3, $l4, $l7, $l8, ($l10 + 2712) & 0xFFFFFFFF, $l9);
$t500 = (((int)(($l26 < (1.0)))) === 0);
if ($t500) { break 6; }
F2202::run($l9, $l23);
break 6;
} while (false);
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t501 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = (int)(($t501 !== 1701734764));
break 2;
} while (false);
$l1 = 1;
} while (false);
do {
$t502 = ($l17 < 1);
if ($t502) { break 1; }
F64::run(($l10 + 4896) & 0xFFFFFFFF);
} while (false);
F2045::run($l0, ($l10 + 3000) & 0xFFFFFFFF, ($l10 + 4400) & 0xFFFFFFFF, $l5, $l6, $l3, $l4, $l1, $l7, $l8, $l9);
if (($addr = $l10 + 3016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t503 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t504 = ($t503 === 0);
if ($t504) { break 1; }
$t505 = __loadI6432U($l10 + 3000);
F85::run($t505);
} while (false);
do {
do {
$t506 = ($l31 === 0);
if ($t506) { break 1; }
if (($addr = $l10 + 2984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t507 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t507;
if (($addr = $l10 + 2976) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t508 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t508;
$l17 = 0;
do {
if (($addr = $l10 + 4696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t509 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t509;
if (($addr = $l10 + 4688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t510 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t511 = (((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t510) !== 0);
if ($t511) { break 1; }
if (($addr = $l10 + 4720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t512 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t512;
if (($addr = $l10 + 4712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t513 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t514 = (((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t513) !== 0);
if ($t514) { break 1; }
if (($addr = $l10 + 4744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t515 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t515;
if (($addr = $l10 + 4736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t516 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t517 = (((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t516) === 0);
if ($t517) { break 3; }
} while (false);
$l1 = (($l11 === 0)) ? 1298688 : $l24;
$l22 = ($l10 + 4680) & 0xFFFFFFFF;
__storeI64($l10 + 768, 0);
__storeI64($l10 + 776, 0);
__storeI64($l10 + 784, 0);
$l12 = 0;
$l29 = 0.0;
$l37 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t518 = ($l11 === 0);
if ($t518) { break 1; }
do {
do {
do {
do {
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t519 = \ord($__bloodpdfEngineM[$addr]);
$t520 = $t519;
if ($t520 === 0) { break 3; } elseif ($t520 === 1) { break 1; } elseif ($t520 === 2) { break 2; } elseif ($t520 === 3) { break 4; } else { break 3; }
} while (false);
$t521 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l26 = $t521;
$t522 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l27 = $t522;
do {
$t523 = $l12 & 1;
if ($t523) { break 1; }
F1108::run(($l10 + 768) & 0xFFFFFFFF, $l27, $l26, 0.0, 0, 0.0, 0);
if (($addr = $l10 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t524 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t524;
$l17 = (\is_int($v64 = $l18 + -1) ? $v64 : __add64($l18, -1));
$t525 = (($l18 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t525) { break 7; }
$l12 = 1;
$l29 = $l26;
$l37 = $l27;
break 9;
} while (false);
$l38 = 0.0;
do {
$l4 = $l27 - $l4;
$l3 = $l26 - $l3;
$l12 = (int)(((($l4 * $l4) + ($l3 * $l3)) > (1.0E-12)));
$t526 = ($l12 === 0);
if ($t526) { break 1; }
$t527 = F1675::run($l3, $l4);
$l38 = $t527;
if (($addr = $l10 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t528 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t528;
$t529 = ($l18 === 0);
if ($t529) { break 1; }
if (($addr = $l10 + 768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t530 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t530 + (__mul32((($l18 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeI328((($l2 + 4294967289) & 0xFFFFFFFF), 1);
__storeF64((($l2 + 4294967280) & 0xFFFFFFFF), $l38);
} while (false);
F1108::run(($l10 + 768) & 0xFFFFFFFF, $l27, $l26, $l38, $l12, 0.0, 0);
$l12 = 1;
break 8;
} while (false);
$t531 = (($l12 & 1) === 0);
if ($t531) { break 3; }
$t532 = __loadF64((($l1 + 40) & 0xFFFFFFFF));
$l26 = $t532;
$l41 = $l26 - $l4;
$t533 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l42 = $t533;
$t534 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$l43 = $t534;
$l38 = $l26 - $l43;
$t535 = __loadF64((($l1 + 48) & 0xFFFFFFFF));
$l27 = $t535;
$t536 = __loadF64((($l1 + 32) & 0xFFFFFFFF));
$l44 = $t536;
$l39 = $l27 - $l44;
$l12 = (int)(((($l39 * $l39) + ($l38 * $l38)) <= (1.0E-12)));
$l38 = ($l12) ? ($l26 - $l42) : $l38;
$t537 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l45 = $t537;
$t538 = $l38;
$t539 = $l38 * $l38;
$l38 = ($l12) ? ($l27 - $l45) : $l39;
$l12 = (int)((($t539 + ($l38 * $l38)) <= (1.0E-12)));
$l39 = ($l12) ? $l41 : $t538;
$l46 = $l27 - $l3;
$l40 = ($l12) ? $l46 : $l38;
$l47 = ($l39 * $l39) + ($l40 * $l40);
do {
$t540 = $l43 - $l4;
$l4 = $l42 - $l4;
$l38 = $l45 - $l3;
$l12 = (int)(((($l38 * $l38) + ($l4 * $l4)) <= (1.0E-12)));
$l4 = ($l12) ? $t540 : $l4;
$l3 = ($l12) ? ($l44 - $l3) : $l38;
$l12 = (int)(((($l4 * $l4) + ($l3 * $l3)) <= (1.0E-12)));
$l4 = ($l12) ? $l41 : $l4;
$l3 = ($l12) ? $l46 : $l3;
$t541 = (((int)(((($l4 * $l4) + ($l3 * $l3)) > (1.0E-12)))) === 0);
if ($t541) { break 1; }
if (($addr = $l10 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t542 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t542;
$t543 = ($l18 === 0);
if ($t543) { break 1; }
if (($addr = $l10 + 768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t544 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t544 + (__mul32((($l18 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeI328((($l12 + 4294967289) & 0xFFFFFFFF), 1);
$t545 = F1675::run($l3, $l4);
__storeF64((($l12 + 4294967280) & 0xFFFFFFFF), $t545);
} while (false);
$l3 = 0.0;
do {
$l12 = (int)(($l47 > (1.0E-12)));
$t546 = ($l12 === 0);
if ($t546) { break 1; }
$t547 = F1675::run($l40, $l39);
$l3 = $t547;
} while (false);
F1108::run(($l10 + 768) & 0xFFFFFFFF, $l26, $l27, $l3, $l12, 0.0, 0);
$l12 = 1;
$l3 = $l27;
$l4 = $l26;
break 10;
} while (false);
$t548 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l37 = $t548;
$t549 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l29 = $t549;
F1108::run(($l10 + 768) & 0xFFFFFFFF, $l37, $l29, 0.0, 0, 0.0, 0);
if (($addr = $l10 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t550 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t550;
$l17 = (\is_int($v64 = $l18 + -1) ? $v64 : __add64($l18, -1));
$t551 = !(($l18 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t551) { break 7; }
F45::run(1051863799, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t552 = $l12 & 1;
if ($t552) { break 4; }
} while (false);
$l12 = 0;
break 7;
} while (false);
$l11 = 0;
__storeI64($l10 + 5440, 0);
__storeI64($l10 + 5432, 0);
__storeI64($l10 + 5424, 0);
if (($addr = $l10 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t553 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t553;
$l18 = (\is_int($v64 = $l17 + -1) ? $v64 : __add64($l17, -1));
if (($addr = $l10 + 768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t554 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t554;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t555 = ($l17 === $l11);
if ($t555) { break 1; }
$l1 = ($l15 + $l12) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t556 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t556;
$t557 = __loadI328U((($l1 + 33) & 0xFFFFFFFF));
$l2 = $t557;
$t558 = __loadI328U((($l1 + 32) & 0xFFFFFFFF));
$l14 = $t558;
$t559 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$l4 = $t559;
$t560 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l3 = $t560;
$t561 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l27 = $t561;
$l13 = (($l11 === 0)) ? 0 : ((($l18 === $l11)) ? 2 : 1);
$t562 = $l13;
if ($t562 === 0) { break 4; } elseif ($t562 === 1) { break 2; } elseif ($t562 === 2) { break 3; } else { break 2; }
} while (false);
do {
if (($addr = $l10 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t563 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t564 = ($t563 === 0);
if ($t564) { break 1; }
F85::run($l15);
} while (false);
if (($addr = $l10 + 5440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t565 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t565;
if (($addr = $l10 + 5432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t566 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t566;
$l13 = ($l10 + 4728) & 0xFFFFFFFF;
$l15 = ($l10 + 4704) & 0xFFFFFFFF;
if (($addr = $l10 + 5424) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t567 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t567;
$l1 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t568 = ($l17 === 0);
if ($t568) { break 1; }
$t569 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l3 = $t569;
$t570 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l4 = $t570;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t571 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t571;
$t572 = __loadI328U((($l1 + 24) & 0xFFFFFFFF));
$l12 = $t572;
$t573 = $l12;
if ($t573) { break 2; }
__storeI32($l10 + 772, 0);
if (($addr = $l10 + 4696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t574 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t574;
$l2 = (int)(($l18 === 0));
$l11 = ($l2) ? 0 : -5764607523034234880;
__storeI64($l10 + 784, $l11);
if (($addr = $l10 + 4680) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t575 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = (int)(($l18 < -6917529027641081856));
__storeI32($l10 + 768, ($l14) ? $l22 : $t575);
if (($addr = $l10 + 4688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t576 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = ($l14) ? (((($l18 >> 56) & 255)) & 31) : $t576;
__storeI64($l10 + 776, $l18);
$t577 = ($l2 === 0);
if ($t577) { break 3; }
break 4;
} while (false);
$t578 = ($l16 === 0);
if ($t578) { break 18; }
F85::run($l25);
break 18;
} while (false);
do {
$t579 = ($l12 !== 2);
if ($t579) { break 1; }
__storeI32($l10 + 772, 0);
if (($addr = $l10 + 4744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t580 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t580;
$l2 = (int)(($l18 === 0));
$l11 = ($l2) ? 0 : -5764607523034234880;
__storeI64($l10 + 784, $l11);
if (($addr = $l10 + 4728) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t581 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = (int)(($l18 < -6917529027641081856));
__storeI32($l10 + 768, ($l14) ? $l13 : $t581);
if (($addr = $l10 + 4736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t582 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = ($l14) ? (((($l18 >> 56) & 255)) & 31) : $t582;
__storeI64($l10 + 776, $l18);
$t583 = ($l2 === 0);
if ($t583) { break 2; }
break 3;
} while (false);
__storeI32($l10 + 772, 0);
if (($addr = $l10 + 4720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t584 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t584;
$l2 = (int)(($l18 === 0));
$l11 = ($l2) ? 0 : -5764607523034234880;
__storeI64($l10 + 784, $l11);
if (($addr = $l10 + 4704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t585 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = (int)(($l18 < -6917529027641081856));
__storeI32($l10 + 768, ($l14) ? $l15 : $t585);
if (($addr = $l10 + 4712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t586 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = ($l14) ? (((($l18 >> 56) & 255)) & 31) : $t586;
__storeI64($l10 + 776, $l18);
$t587 = $l2;
if ($t587) { break 2; }
} while (false);
F73::run(($l10 + 768) & 0xFFFFFFFF);
if (($addr = $l10 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t588 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t588;
if (($addr = $l10 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t589 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t589;
} while (false);
do {
do {
$t590 = (((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l18) === 0);
if ($t590) { break 1; }
$t591 = F1564::run($l0, $l5, 3, ($l10 + 768) & 0xFFFFFFFF);
$l18 = $t591;
do {
$t592 = ($l11 < 1);
if ($t592) { break 1; }
F64::run(($l10 + 768) & 0xFFFFFFFF);
} while (false);
$t593 = (($l18 & 255) !== 1);
if ($t593) { break 2; }
F2217::run($l0, (((($l18 >> 32) & 4294967295)) & 0xFFFFFFFF), $l26, $l4, $l3, (int)(($l12 === 0)), ($l10 + 4400) & 0xFFFFFFFF, $l5, $l6, $l7, $l8, $l9);
break 2;
} while (false);
$t594 = ($l11 < 1);
if ($t594) { break 1; }
F64::run(($l10 + 768) & 0xFFFFFFFF);
} while (false);
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : __add64($l17, -1));
$l1 = ($l1 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$l1 = $l14 & 1;
$t595 = ($l1 === 0);
if ($t595) { break 1; }
$t596 = $l2 & 1;
if ($t596) { break 2; }
} while (false);
$l3 = ($l1) ? $l3 : (($l2 & 1) ? $l4 : (0.0));
break 4;
} while (false);
do {
$t597 = F218::run($l3);
$t598 = F218::run($l4);
$l29 = $t597 + $t598;
$t599 = F219::run($l3);
$t600 = F219::run($l4);
$l4 = $t599 + $t600;
$t601 = (((int)(((($l29 * $l29) + ($l4 * $l4)) > (1.0E-12)))) === 0);
if ($t601) { break 1; }
$t602 = F1675::run($l4, $l29);
$l3 = $t602;
break 4;
} while (false);
$l3 = $l3 + (1.5707963267948966);
break 3;
} while (false);
$l3 = ($l14 & 1) ? $l3 : (($l2 & 1) ? $l4 : (0.0));
break 2;
} while (false);
$l3 = ($l2 & 1) ? $l4 : (($l14 & 1) ? $l3 : (0.0));
} while (false);
$t603 = F68::run(($l10 + 5424) & 0xFFFFFFFF, 32, 2103727599);
$l1 = $t603;
__storeI328($l1 + 24, $l13);
__storeF64($l1 + 16, $l3);
__storeF64($l1 + 8, $l27);
__storeF64($l1, $l26);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l12 = ($l12 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F45::run(1051863799, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = 1;
if (($addr = $l10 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t604 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t604;
$t605 = !(($l17 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t605) { break 4; }
$l3 = $l29 - $l3;
$l4 = $l37 - $l4;
$t606 = (((int)(((($l3 * $l3) + ($l4 * $l4)) > (1.0E-12)))) === 0);
if ($t606) { break 3; }
$l12 = 1;
if (($addr = $l10 + 768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t607 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t607;
$l14 = ($l2 + (__mul32((($l18 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeI328((($l14 + 4294967289) & 0xFFFFFFFF), 1);
$t608 = F1675::run($l3, $l4);
$l3 = $t608;
__storeF64((($l14 + 4294967280) & 0xFFFFFFFF), $l3);
$l2 = ($l2 + (__mul32((($l17 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t609 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 33) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t610 = \ord($__bloodpdfEngineM[$addr]);
F1108::run(($l10 + 768) & 0xFFFFFFFF, $l37, $l29, $l3, 1, $t609, $t610);
break 3;
} while (false);
$l3 = $l26;
$l4 = $l27;
break 3;
} while (false);
$l12 = 1;
} while (false);
$l3 = $l29;
$l4 = $l37;
} while (false);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l10 + 2992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t611 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t612 = ($t611 === 0);
if ($t612) { break 1; }
$t613 = __loadI6432U($l10 + 2976);
F85::run($t613);
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
break 3;
} while (false);
do {
if (($addr = $l10 + 2992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t614 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t615 = ($t614 === 0);
if ($t615) { break 1; }
F85::run($l24);
} while (false);
F1569::run(($l10 + 4400) & 0xFFFFFFFF);
break 2;
} while (false);
$t616 = (((int)(($l26 < (1.0)))) === 0);
if ($t616) { break 1; }
F2202::run($l9, $l16);
} while (false);
do {
$t617 = (($l20 & 1) === 0);
if ($t617) { break 1; }
F1860::run($l9);
} while (false);
$t618 = ($l19 === 0);
if ($t618) { break 2; }
} while (false);
F1409::run($l9);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 5696) & 0xFFFFFFFF;
}
}
