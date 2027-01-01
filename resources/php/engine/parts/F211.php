<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F211 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 3392) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
do {
do {
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t0;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l9 < -6917529027641081856));
$l11 = ($l10) ? (((($l9 >> 56) & 255)) & 31) : $t1;
$t2 = ($l11 !== 4);
if ($t2) { break 1; }
$t3 = ($l3 <= (0.0));
if ($t3) { break 3; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = __loadI32((($l10) ? $l4 : $t4));
$t6 = ($t5 !== 1701736302);
if ($t6) { break 2; }
break 3;
} while (false);
$t7 = ($l3 <= (0.0));
if ($t7) { break 2; }
$t8 = ($l11 !== 8);
if ($t8) { break 1; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t10 = __loadI64(((($l9 < -6917529027641081856)) ? $l4 : $t9));
$l5 = (($t10 === 8390015286625923683)) ? ($l5 + (45.0)) : $l5;
} while (false);
do {
$t11 = ($l5 == (0.0));
if ($t11) { break 1; }
__storeI64($l8 + 3384, 0);
__storeI64($l8 + 3376, 21);
__storeI32($l8 + 3372, 0);
__storeI32($l8 + 3368, 1089914);
F208::run(($l8 + 1544) & 0xFFFFFFFF, $l5);
if (($addr = $l8 + 1560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 3120, $t12);
if (($addr = $l8 + 1552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 3112, $t13);
if (($addr = $l8 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 3104, $t14);
F191::run(($l8 + 3104) & 0xFFFFFFFF, ($l8 + 3368) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 3120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = ($t15 < 1);
if ($t16) { break 1; }
F64::run(($l8 + 3104) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3368) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 1520) & 0xFFFFFFFF, $l1);
if (($addr = $l8 + 1536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 3096, $t17);
if (($addr = $l8 + 1528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 3088, $t18);
if (($addr = $l8 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 3080, $t19);
F191::run(($l8 + 3080) & 0xFFFFFFFF, ($l8 + 3368) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 < 1);
if ($t21) { break 1; }
F64::run(($l8 + 3080) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3368) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 1496) & 0xFFFFFFFF, $l2);
if (($addr = $l8 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 3072, $t22);
if (($addr = $l8 + 1504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 3064, $t23);
if (($addr = $l8 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 3056, $t24);
F191::run(($l8 + 3056) & 0xFFFFFFFF, ($l8 + 3368) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 3072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = ($t25 < 1);
if ($t26) { break 1; }
F64::run(($l8 + 3056) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3368) & 0xFFFFFFFF, 1068323, 3, 4161075671);
F187::run($l0, ($l8 + 3368) & 0xFFFFFFFF);
if (($addr = $l8 + 3384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t28 = ($t27 < 1);
if ($t28) { break 1; }
F64::run(($l8 + 3368) & 0xFFFFFFFF);
} while (false);
$l12 = $l3 * (0.5);
do {
do {
do {
do {
$l11 = (\is_int($v64 = $l11 + -4) ? $v64 : __add64($l11, -4));
$t29 = ((7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t29) { break 1; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t30;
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
$t31 = ($l11 & 0xFFFFFFFF);
if ($t31 === 0) { break 1; } elseif ($t31 === 1) { break 7; } elseif ($t31 === 2) { break 10; } elseif ($t31 === 3) { break 3; } elseif ($t31 === 4) { break 2; } elseif ($t31 === 5) { break 11; } elseif ($t31 === 6) { break 11; } elseif ($t31 === 7) { break 4; } else { break 1; }
} while (false);
$l10 = (($l9 < -6917529027641081856)) ? $l4 : $l10;
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t32;
$t33 = ($l4 === 1918989427);
if ($t33) { break 5; }
$t34 = ($l4 !== 1952671090);
if ($t34) { break 8; }
__storeI64($l8 + 3336, 0);
__storeI64($l8 + 3328, 9);
__storeI32($l8 + 3324, 0);
__storeI32($l8 + 3320, 1090359);
F208::run(($l8 + 728) & 0xFFFFFFFF, $l1 - $l12);
if (($addr = $l8 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t35;
__storeI64($l8 + 2976, $l9);
if (($addr = $l8 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2968, $t36);
if (($addr = $l8 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2960, $t37);
F191::run(($l8 + 2960) & 0xFFFFFFFF, ($l8 + 3320) & 0xFFFFFFFF);
do {
$t38 = ($l9 < 1);
if ($t38) { break 1; }
F64::run(($l8 + 2960) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3320) & 0xFFFFFFFF, 1090275, 5, 4161075671);
F208::run(($l8 + 704) & 0xFFFFFFFF, $l2 - $l12);
if (($addr = $l8 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t39;
__storeI64($l8 + 2952, $l9);
if (($addr = $l8 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2944, $t40);
if (($addr = $l8 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2936, $t41);
F191::run(($l8 + 2936) & 0xFFFFFFFF, ($l8 + 3320) & 0xFFFFFFFF);
do {
$t42 = ($l9 < 1);
if ($t42) { break 1; }
F64::run(($l8 + 2936) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3320) & 0xFFFFFFFF, 1090698, 9, 4161075671);
F208::run(($l8 + 680) & 0xFFFFFFFF, $l3);
if (($addr = $l8 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t43;
__storeI64($l8 + 2928, $l9);
if (($addr = $l8 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2920, $t44);
if (($addr = $l8 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2912, $t45);
F191::run(($l8 + 2912) & 0xFFFFFFFF, ($l8 + 3320) & 0xFFFFFFFF);
do {
$t46 = ($l9 < 1);
if ($t46) { break 1; }
F64::run(($l8 + 2912) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3320) & 0xFFFFFFFF, 1090385, 10, 4161075671);
F208::run(($l8 + 656) & 0xFFFFFFFF, $l3);
if (($addr = $l8 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t47;
__storeI64($l8 + 2904, $l9);
if (($addr = $l8 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2896, $t48);
if (($addr = $l8 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2888, $t49);
F191::run(($l8 + 2888) & 0xFFFFFFFF, ($l8 + 3320) & 0xFFFFFFFF);
do {
$t50 = ($l9 < 1);
if ($t50) { break 1; }
F64::run(($l8 + 2888) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3320) & 0xFFFFFFFF, 1091186, 1, 4161075671);
F187::run($l0, ($l8 + 3320) & 0xFFFFFFFF);
if (($addr = $l8 + 3336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t52 = ($t51 < 1);
if ($t52) { break 12; }
F64::run(($l8 + 3320) & 0xFFFFFFFF);
break 12;
} while (false);
$t53 = __loadI64(((($l9 < -6917529027641081856)) ? $l4 : $l10));
$l9 = $t53;
$t54 = ($l9 === 7308330019093836404);
if ($t54) { break 3; }
$t55 = ($l9 === 8390015286625923683);
if ($t55) { break 6; }
break 9;
} while (false);
$l4 = (($l9 < -6917529027641081856)) ? $l4 : $l10;
$t56 = __loadI6432U((($l4 + 3) & 0xFFFFFFFF));
$t57 = __loadI6432U($l4);
$t58 = ((($t56 << (32 & 63)) | $t57) !== 8390015290936878450);
if ($t58) { break 8; }
__storeI64($l8 + 3312, 0);
__storeI64($l8 + 3304, 17);
__storeI32($l8 + 3300, 0);
__storeI32($l8 + 3296, 1090432);
F208::run(($l8 + 1184) & 0xFFFFFFFF, $l1);
if (($addr = $l8 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t59;
__storeI64($l8 + 2880, $l9);
if (($addr = $l8 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2872, $t60);
if (($addr = $l8 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2864, $t61);
F191::run(($l8 + 2864) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
do {
$t62 = ($l9 < 1);
if ($t62) { break 1; }
F64::run(($l8 + 2864) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3296) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 1160) & 0xFFFFFFFF, $l2 - $l12);
if (($addr = $l8 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t63;
__storeI64($l8 + 2856, $l9);
if (($addr = $l8 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2848, $t64);
if (($addr = $l8 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2840, $t65);
F191::run(($l8 + 2840) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
do {
$t66 = ($l9 < 1);
if ($t66) { break 1; }
F64::run(($l8 + 2840) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3296) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 1136) & 0xFFFFFFFF, $l1 + $l12);
if (($addr = $l8 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t67;
__storeI64($l8 + 2832, $l9);
if (($addr = $l8 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2824, $t68);
if (($addr = $l8 + 1136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2816, $t69);
F191::run(($l8 + 2816) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
do {
$t70 = ($l9 < 1);
if ($t70) { break 1; }
F64::run(($l8 + 2816) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3296) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 1112) & 0xFFFFFFFF, $l2);
if (($addr = $l8 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t71;
__storeI64($l8 + 2808, $l9);
if (($addr = $l8 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2800, $t72);
if (($addr = $l8 + 1112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2792, $t73);
F191::run(($l8 + 2792) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
do {
$t74 = ($l9 < 1);
if ($t74) { break 1; }
F64::run(($l8 + 2792) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3296) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 1088) & 0xFFFFFFFF, $l1);
if (($addr = $l8 + 1104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t75;
__storeI64($l8 + 2784, $l9);
if (($addr = $l8 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2776, $t76);
if (($addr = $l8 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2768, $t77);
F191::run(($l8 + 2768) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
do {
$t78 = ($l9 < 1);
if ($t78) { break 1; }
F64::run(($l8 + 2768) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3296) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 1064) & 0xFFFFFFFF, $l2 + $l12);
if (($addr = $l8 + 1080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t79;
__storeI64($l8 + 2760, $l9);
if (($addr = $l8 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2752, $t80);
if (($addr = $l8 + 1064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2744, $t81);
F191::run(($l8 + 2744) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
do {
$t82 = ($l9 < 1);
if ($t82) { break 1; }
F64::run(($l8 + 2744) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3296) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 1040) & 0xFFFFFFFF, $l1 - $l12);
if (($addr = $l8 + 1056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t83;
__storeI64($l8 + 2736, $l9);
if (($addr = $l8 + 1048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2728, $t84);
if (($addr = $l8 + 1040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2720, $t85);
F191::run(($l8 + 2720) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
do {
$t86 = ($l9 < 1);
if ($t86) { break 1; }
F64::run(($l8 + 2720) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3296) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 1016) & 0xFFFFFFFF, $l2);
if (($addr = $l8 + 1032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t87;
__storeI64($l8 + 2712, $l9);
if (($addr = $l8 + 1024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2704, $t88);
if (($addr = $l8 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2696, $t89);
F191::run(($l8 + 2696) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
do {
$t90 = ($l9 < 1);
if ($t90) { break 1; }
F64::run(($l8 + 2696) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3296) & 0xFFFFFFFF, 1091186, 1, 4161075671);
F187::run($l0, ($l8 + 3296) & 0xFFFFFFFF);
if (($addr = $l8 + 3312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t92 = ($t91 < 1);
if ($t92) { break 10; }
F64::run(($l8 + 3296) & 0xFFFFFFFF);
break 10;
} while (false);
$t93 = F21::run((($l9 < -6917529027641081856)) ? $l4 : $l10, 1059812, 11);
$t94 = $t93;
if ($t94) { break 7; }
__storeI64($l8 + 3288, 0);
__storeI64($l8 + 3280, 9);
__storeI32($l8 + 3276, 0);
__storeI32($l8 + 3272, 1090359);
F208::run(($l8 + 1472) & 0xFFFFFFFF, $l1 - $l12);
if (($addr = $l8 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t95;
__storeI64($l8 + 2688, $l9);
if (($addr = $l8 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2680, $t96);
if (($addr = $l8 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2672, $t97);
F191::run(($l8 + 2672) & 0xFFFFFFFF, ($l8 + 3272) & 0xFFFFFFFF);
do {
$t98 = ($l9 < 1);
if ($t98) { break 1; }
F64::run(($l8 + 2672) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3272) & 0xFFFFFFFF, 1090275, 5, 4161075671);
F208::run(($l8 + 1448) & 0xFFFFFFFF, $l2 - $l12);
if (($addr = $l8 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t99;
__storeI64($l8 + 2664, $l9);
if (($addr = $l8 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2656, $t100);
if (($addr = $l8 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2648, $t101);
F191::run(($l8 + 2648) & 0xFFFFFFFF, ($l8 + 3272) & 0xFFFFFFFF);
do {
$t102 = ($l9 < 1);
if ($t102) { break 1; }
F64::run(($l8 + 2648) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3272) & 0xFFFFFFFF, 1090698, 9, 4161075671);
F208::run(($l8 + 1424) & 0xFFFFFFFF, $l3);
if (($addr = $l8 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t103;
__storeI64($l8 + 2640, $l9);
if (($addr = $l8 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2632, $t104);
if (($addr = $l8 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2624, $t105);
F191::run(($l8 + 2624) & 0xFFFFFFFF, ($l8 + 3272) & 0xFFFFFFFF);
do {
$t106 = ($l9 < 1);
if ($t106) { break 1; }
F64::run(($l8 + 2624) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3272) & 0xFFFFFFFF, 1090385, 10, 4161075671);
F208::run(($l8 + 1400) & 0xFFFFFFFF, $l3);
if (($addr = $l8 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t107;
__storeI64($l8 + 2616, $l9);
if (($addr = $l8 + 1408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2608, $t108);
if (($addr = $l8 + 1400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2600, $t109);
F191::run(($l8 + 2600) & 0xFFFFFFFF, ($l8 + 3272) & 0xFFFFFFFF);
do {
$t110 = ($l9 < 1);
if ($t110) { break 1; }
F64::run(($l8 + 2600) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3272) & 0xFFFFFFFF, 1090281, 6, 4161075671);
$l3 = $l3 * (0.2);
F208::run(($l8 + 1376) & 0xFFFFFFFF, $l3);
if (($addr = $l8 + 1392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t111;
__storeI64($l8 + 2592, $l9);
if (($addr = $l8 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2584, $t112);
if (($addr = $l8 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2576, $t113);
F191::run(($l8 + 2576) & 0xFFFFFFFF, ($l8 + 3272) & 0xFFFFFFFF);
do {
$t114 = ($l9 < 1);
if ($t114) { break 1; }
F64::run(($l8 + 2576) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3272) & 0xFFFFFFFF, 1090218, 6, 4161075671);
F208::run(($l8 + 1352) & 0xFFFFFFFF, $l3);
if (($addr = $l8 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t115;
__storeI64($l8 + 2568, $l9);
if (($addr = $l8 + 1360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2560, $t116);
if (($addr = $l8 + 1352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2552, $t117);
F191::run(($l8 + 2552) & 0xFFFFFFFF, ($l8 + 3272) & 0xFFFFFFFF);
do {
$t118 = ($l9 < 1);
if ($t118) { break 1; }
F64::run(($l8 + 2552) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3272) & 0xFFFFFFFF, 1091186, 1, 4161075671);
F187::run($l0, ($l8 + 3272) & 0xFFFFFFFF);
if (($addr = $l8 + 3288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t120 = ($t119 < 1);
if ($t120) { break 9; }
F64::run(($l8 + 3272) & 0xFFFFFFFF);
break 9;
} while (false);
__storeI64($l8 + 3264, 0);
__storeI64($l8 + 3256, 17);
__storeI32($l8 + 3252, 0);
__storeI32($l8 + 3248, 1090432);
F208::run(($l8 + 1328) & 0xFFFFFFFF, $l1);
if (($addr = $l8 + 1344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t121;
__storeI64($l8 + 2544, $l9);
if (($addr = $l8 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2536, $t122);
if (($addr = $l8 + 1328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2528, $t123);
F191::run(($l8 + 2528) & 0xFFFFFFFF, ($l8 + 3248) & 0xFFFFFFFF);
do {
$t124 = ($l9 < 1);
if ($t124) { break 1; }
F64::run(($l8 + 2528) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3248) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 1304) & 0xFFFFFFFF, $l2 - $l12);
if (($addr = $l8 + 1320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t125;
__storeI64($l8 + 2520, $l9);
if (($addr = $l8 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2512, $t126);
if (($addr = $l8 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2504, $t127);
F191::run(($l8 + 2504) & 0xFFFFFFFF, ($l8 + 3248) & 0xFFFFFFFF);
do {
$t128 = ($l9 < 1);
if ($t128) { break 1; }
F64::run(($l8 + 2504) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3248) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 1280) & 0xFFFFFFFF, $l1 + $l12);
if (($addr = $l8 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t129;
__storeI64($l8 + 2496, $l9);
if (($addr = $l8 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2488, $t130);
if (($addr = $l8 + 1280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2480, $t131);
F191::run(($l8 + 2480) & 0xFFFFFFFF, ($l8 + 3248) & 0xFFFFFFFF);
do {
$t132 = ($l9 < 1);
if ($t132) { break 1; }
F64::run(($l8 + 2480) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3248) & 0xFFFFFFFF, 1093912, 1, 4161075671);
$l3 = $l2 + $l12;
F208::run(($l8 + 1256) & 0xFFFFFFFF, $l3);
if (($addr = $l8 + 1272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t133;
__storeI64($l8 + 2472, $l9);
if (($addr = $l8 + 1264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2464, $t134);
if (($addr = $l8 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2456, $t135);
F191::run(($l8 + 2456) & 0xFFFFFFFF, ($l8 + 3248) & 0xFFFFFFFF);
do {
$t136 = ($l9 < 1);
if ($t136) { break 1; }
F64::run(($l8 + 2456) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3248) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 1232) & 0xFFFFFFFF, $l1 - $l12);
if (($addr = $l8 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t137;
__storeI64($l8 + 2448, $l9);
if (($addr = $l8 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2440, $t138);
if (($addr = $l8 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2432, $t139);
F191::run(($l8 + 2432) & 0xFFFFFFFF, ($l8 + 3248) & 0xFFFFFFFF);
do {
$t140 = ($l9 < 1);
if ($t140) { break 1; }
F64::run(($l8 + 2432) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3248) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 1208) & 0xFFFFFFFF, $l3);
if (($addr = $l8 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t141;
__storeI64($l8 + 2424, $l9);
if (($addr = $l8 + 1216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2416, $t142);
if (($addr = $l8 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2408, $t143);
F191::run(($l8 + 2408) & 0xFFFFFFFF, ($l8 + 3248) & 0xFFFFFFFF);
do {
$t144 = ($l9 < 1);
if ($t144) { break 1; }
F64::run(($l8 + 2408) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3248) & 0xFFFFFFFF, 1091186, 1, 4161075671);
F187::run($l0, ($l8 + 3248) & 0xFFFFFFFF);
if (($addr = $l8 + 3264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t146 = ($t145 < 1);
if ($t146) { break 8; }
F64::run(($l8 + 3248) & 0xFFFFFFFF);
break 8;
} while (false);
__storeI64($l8 + 3240, 0);
__storeI64($l8 + 3232, 2);
__storeI32($l8 + 3228, 0);
__storeI32($l8 + 3224, 1093140);
F208::run(($l8 + 632) & 0xFFFFFFFF, $l1 - $l12);
if (($addr = $l8 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2400, $t147);
if (($addr = $l8 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2392, $t148);
if (($addr = $l8 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2384, $t149);
F191::run(($l8 + 2384) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 2400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t151 = ($t150 < 1);
if ($t151) { break 1; }
F64::run(($l8 + 2384) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3224) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 608) & 0xFFFFFFFF, $l2);
if (($addr = $l8 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2376, $t152);
if (($addr = $l8 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2368, $t153);
if (($addr = $l8 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2360, $t154);
F191::run(($l8 + 2360) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 2376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t156 = ($t155 < 1);
if ($t156) { break 1; }
F64::run(($l8 + 2360) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3224) & 0xFFFFFFFF, 1093143, 3, 4161075671);
F208::run(($l8 + 584) & 0xFFFFFFFF, $l1 + $l12);
if (($addr = $l8 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2352, $t157);
if (($addr = $l8 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2344, $t158);
if (($addr = $l8 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2336, $t159);
F191::run(($l8 + 2336) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t161 = ($t160 < 1);
if ($t161) { break 1; }
F64::run(($l8 + 2336) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3224) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 560) & 0xFFFFFFFF, $l2);
if (($addr = $l8 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t162;
__storeI64($l8 + 2328, $l9);
if (($addr = $l8 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2320, $t163);
if (($addr = $l8 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2312, $t164);
F191::run(($l8 + 2312) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t165 = ($l9 < 1);
if ($t165) { break 1; }
F64::run(($l8 + 2312) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3224) & 0xFFFFFFFF, 1093139, 3, 4161075671);
F208::run(($l8 + 536) & 0xFFFFFFFF, $l1);
if (($addr = $l8 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t166;
__storeI64($l8 + 2304, $l9);
if (($addr = $l8 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2296, $t167);
if (($addr = $l8 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2288, $t168);
F191::run(($l8 + 2288) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t169 = ($l9 < 1);
if ($t169) { break 1; }
F64::run(($l8 + 2288) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3224) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 512) & 0xFFFFFFFF, $l2 - $l12);
if (($addr = $l8 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t170;
__storeI64($l8 + 2280, $l9);
if (($addr = $l8 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2272, $t171);
if (($addr = $l8 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2264, $t172);
F191::run(($l8 + 2264) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t173 = ($l9 < 1);
if ($t173) { break 1; }
F64::run(($l8 + 2264) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3224) & 0xFFFFFFFF, 1093143, 3, 4161075671);
F208::run(($l8 + 488) & 0xFFFFFFFF, $l1);
if (($addr = $l8 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t174;
__storeI64($l8 + 2256, $l9);
if (($addr = $l8 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2248, $t175);
if (($addr = $l8 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2240, $t176);
F191::run(($l8 + 2240) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t177 = ($l9 < 1);
if ($t177) { break 1; }
F64::run(($l8 + 2240) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3224) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 464) & 0xFFFFFFFF, $l2 + $l12);
if (($addr = $l8 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t178;
__storeI64($l8 + 2232, $l9);
if (($addr = $l8 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2224, $t179);
if (($addr = $l8 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2216, $t180);
F191::run(($l8 + 2216) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t181 = ($l9 < 1);
if ($t181) { break 1; }
F64::run(($l8 + 2216) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3224) & 0xFFFFFFFF, 1093139, 3, 4161075671);
$l3 = $l12 * (0.707);
$l12 = $l1 - $l3;
F208::run(($l8 + 440) & 0xFFFFFFFF, $l12);
if (($addr = $l8 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t182;
__storeI64($l8 + 2208, $l9);
if (($addr = $l8 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2200, $t183);
if (($addr = $l8 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2192, $t184);
F191::run(($l8 + 2192) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t185 = ($l9 < 1);
if ($t185) { break 1; }
F64::run(($l8 + 2192) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3224) & 0xFFFFFFFF, 1093912, 1, 4161075671);
$l13 = $l2 - $l3;
F208::run(($l8 + 416) & 0xFFFFFFFF, $l13);
if (($addr = $l8 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t186;
__storeI64($l8 + 2184, $l9);
if (($addr = $l8 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2176, $t187);
if (($addr = $l8 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2168, $t188);
F191::run(($l8 + 2168) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t189 = ($l9 < 1);
if ($t189) { break 1; }
F64::run(($l8 + 2168) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3224) & 0xFFFFFFFF, 1093143, 3, 4161075671);
$l1 = $l1 + $l3;
F208::run(($l8 + 392) & 0xFFFFFFFF, $l1);
if (($addr = $l8 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t190;
__storeI64($l8 + 2160, $l9);
if (($addr = $l8 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2152, $t191);
if (($addr = $l8 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2144, $t192);
F191::run(($l8 + 2144) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t193 = ($l9 < 1);
if ($t193) { break 1; }
F64::run(($l8 + 2144) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3224) & 0xFFFFFFFF, 1093912, 1, 4161075671);
$l3 = $l2 + $l3;
F208::run(($l8 + 368) & 0xFFFFFFFF, $l3);
if (($addr = $l8 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t194;
__storeI64($l8 + 2136, $l9);
if (($addr = $l8 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2128, $t195);
if (($addr = $l8 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2120, $t196);
F191::run(($l8 + 2120) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t197 = ($l9 < 1);
if ($t197) { break 1; }
F64::run(($l8 + 2120) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3224) & 0xFFFFFFFF, 1093139, 3, 4161075671);
F208::run(($l8 + 344) & 0xFFFFFFFF, $l1);
if (($addr = $l8 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t198;
__storeI64($l8 + 2112, $l9);
if (($addr = $l8 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2104, $t199);
if (($addr = $l8 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2096, $t200);
F191::run(($l8 + 2096) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t201 = ($l9 < 1);
if ($t201) { break 1; }
F64::run(($l8 + 2096) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3224) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 320) & 0xFFFFFFFF, $l13);
if (($addr = $l8 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t202;
__storeI64($l8 + 2088, $l9);
if (($addr = $l8 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2080, $t203);
if (($addr = $l8 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2072, $t204);
F191::run(($l8 + 2072) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t205 = ($l9 < 1);
if ($t205) { break 1; }
F64::run(($l8 + 2072) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3224) & 0xFFFFFFFF, 1093143, 3, 4161075671);
F208::run(($l8 + 296) & 0xFFFFFFFF, $l12);
if (($addr = $l8 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t206;
__storeI64($l8 + 2064, $l9);
if (($addr = $l8 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2056, $t207);
if (($addr = $l8 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2048, $t208);
F191::run(($l8 + 2048) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t209 = ($l9 < 1);
if ($t209) { break 1; }
F64::run(($l8 + 2048) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3224) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 272) & 0xFFFFFFFF, $l3);
if (($addr = $l8 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t210;
__storeI64($l8 + 2040, $l9);
if (($addr = $l8 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2032, $t211);
if (($addr = $l8 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2024, $t212);
F191::run(($l8 + 2024) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
do {
$t213 = ($l9 < 1);
if ($t213) { break 1; }
F64::run(($l8 + 2024) & 0xFFFFFFFF);
} while (false);
F2232::run($l0, ($l8 + 3224) & 0xFFFFFFFF, $l6, $l7);
if (($addr = $l8 + 3240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t215 = ($t214 < 1);
if ($t215) { break 8; }
F64::run(($l8 + 3224) & 0xFFFFFFFF);
break 8;
} while (false);
$l4 = (($l9 < -6917529027641081856)) ? $l4 : $l10;
$t216 = __loadI6432U((($l4 + 1) & 0xFFFFFFFF));
$t217 = __loadI6432U($l4);
$t218 = ((($t216 << (32 & 63)) | $t217) !== 8319115474037076579);
if ($t218) { break 4; }
} while (false);
__storeI64($l8 + 3216, 0);
__storeI64($l8 + 3208, 2);
__storeI32($l8 + 3204, 0);
__storeI32($l8 + 3200, 1093140);
F208::run(($l8 + 920) & 0xFFFFFFFF, $l1 - $l12);
if (($addr = $l8 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t219;
__storeI64($l8 + 2016, $l9);
if (($addr = $l8 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2008, $t220);
if (($addr = $l8 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2000, $t221);
F191::run(($l8 + 2000) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
do {
$t222 = ($l9 < 1);
if ($t222) { break 1; }
F64::run(($l8 + 2000) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3200) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 896) & 0xFFFFFFFF, $l2);
if (($addr = $l8 + 912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t223;
__storeI64($l8 + 1992, $l9);
if (($addr = $l8 + 904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1984, $t224);
if (($addr = $l8 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1976, $t225);
F191::run(($l8 + 1976) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
do {
$t226 = ($l9 < 1);
if ($t226) { break 1; }
F64::run(($l8 + 1976) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3200) & 0xFFFFFFFF, 1093143, 3, 4161075671);
F208::run(($l8 + 872) & 0xFFFFFFFF, $l1 + $l12);
if (($addr = $l8 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t227;
__storeI64($l8 + 1968, $l9);
if (($addr = $l8 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1960, $t228);
if (($addr = $l8 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1952, $t229);
F191::run(($l8 + 1952) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
do {
$t230 = ($l9 < 1);
if ($t230) { break 1; }
F64::run(($l8 + 1952) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3200) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 848) & 0xFFFFFFFF, $l2);
if (($addr = $l8 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t231;
__storeI64($l8 + 1944, $l9);
if (($addr = $l8 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1936, $t232);
if (($addr = $l8 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1928, $t233);
F191::run(($l8 + 1928) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
do {
$t234 = ($l9 < 1);
if ($t234) { break 1; }
F64::run(($l8 + 1928) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3200) & 0xFFFFFFFF, 1093139, 3, 4161075671);
F208::run(($l8 + 824) & 0xFFFFFFFF, $l1);
if (($addr = $l8 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t235;
__storeI64($l8 + 1920, $l9);
if (($addr = $l8 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1912, $t236);
if (($addr = $l8 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1904, $t237);
F191::run(($l8 + 1904) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
do {
$t238 = ($l9 < 1);
if ($t238) { break 1; }
F64::run(($l8 + 1904) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3200) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 800) & 0xFFFFFFFF, $l2 - $l12);
if (($addr = $l8 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t239;
__storeI64($l8 + 1896, $l9);
if (($addr = $l8 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1888, $t240);
if (($addr = $l8 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1880, $t241);
F191::run(($l8 + 1880) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
do {
$t242 = ($l9 < 1);
if ($t242) { break 1; }
F64::run(($l8 + 1880) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3200) & 0xFFFFFFFF, 1093143, 3, 4161075671);
F208::run(($l8 + 776) & 0xFFFFFFFF, $l1);
if (($addr = $l8 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t243;
__storeI64($l8 + 1872, $l9);
if (($addr = $l8 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1864, $t244);
if (($addr = $l8 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1856, $t245);
F191::run(($l8 + 1856) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
do {
$t246 = ($l9 < 1);
if ($t246) { break 1; }
F64::run(($l8 + 1856) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3200) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 752) & 0xFFFFFFFF, $l2 + $l12);
if (($addr = $l8 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t247;
__storeI64($l8 + 1848, $l9);
if (($addr = $l8 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1840, $t248);
if (($addr = $l8 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1832, $t249);
F191::run(($l8 + 1832) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
do {
$t250 = ($l9 < 1);
if ($t250) { break 1; }
F64::run(($l8 + 1832) & 0xFFFFFFFF);
} while (false);
F2232::run($l0, ($l8 + 3200) & 0xFFFFFFFF, $l6, $l7);
if (($addr = $l8 + 3216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t252 = ($t251 < 1);
if ($t252) { break 6; }
F64::run(($l8 + 3200) & 0xFFFFFFFF);
break 6;
} while (false);
do {
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t254 = ($t253 === 1752392036);
if ($t254) { break 1; }
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t256 = ($t255 !== 1701734764);
if ($t256) { break 3; }
__storeI64($l8 + 3168, 0);
__storeI64($l8 + 3160, 2);
__storeI32($l8 + 3156, 0);
__storeI32($l8 + 3152, 1093140);
F208::run(($l8 + 248) & 0xFFFFFFFF, $l1 - $l12);
if (($addr = $l8 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t257;
__storeI64($l8 + 1728, $l9);
if (($addr = $l8 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1720, $t258);
if (($addr = $l8 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1712, $t259);
F191::run(($l8 + 1712) & 0xFFFFFFFF, ($l8 + 3152) & 0xFFFFFFFF);
do {
$t260 = ($l9 < 1);
if ($t260) { break 1; }
F64::run(($l8 + 1712) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3152) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 224) & 0xFFFFFFFF, $l2);
if (($addr = $l8 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t261;
__storeI64($l8 + 1704, $l9);
if (($addr = $l8 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1696, $t262);
if (($addr = $l8 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1688, $t263);
F191::run(($l8 + 1688) & 0xFFFFFFFF, ($l8 + 3152) & 0xFFFFFFFF);
do {
$t264 = ($l9 < 1);
if ($t264) { break 1; }
F64::run(($l8 + 1688) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3152) & 0xFFFFFFFF, 1093143, 3, 4161075671);
F208::run(($l8 + 200) & 0xFFFFFFFF, $l1 + $l12);
if (($addr = $l8 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t265;
__storeI64($l8 + 1680, $l9);
if (($addr = $l8 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1672, $t266);
if (($addr = $l8 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1664, $t267);
F191::run(($l8 + 1664) & 0xFFFFFFFF, ($l8 + 3152) & 0xFFFFFFFF);
do {
$t268 = ($l9 < 1);
if ($t268) { break 1; }
F64::run(($l8 + 1664) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3152) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 176) & 0xFFFFFFFF, $l2);
if (($addr = $l8 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t269;
__storeI64($l8 + 1656, $l9);
if (($addr = $l8 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1648, $t270);
if (($addr = $l8 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1640, $t271);
F191::run(($l8 + 1640) & 0xFFFFFFFF, ($l8 + 3152) & 0xFFFFFFFF);
do {
$t272 = ($l9 < 1);
if ($t272) { break 1; }
F64::run(($l8 + 1640) & 0xFFFFFFFF);
} while (false);
F2232::run($l0, ($l8 + 3152) & 0xFFFFFFFF, $l6, $l7);
if (($addr = $l8 + 3168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t274 = ($t273 < 1);
if ($t274) { break 6; }
F64::run(($l8 + 3152) & 0xFFFFFFFF);
break 6;
} while (false);
__storeI64($l8 + 3192, 0);
__storeI64($l8 + 3184, 2);
__storeI32($l8 + 3180, 0);
__storeI32($l8 + 3176, 1093140);
F208::run(($l8 + 152) & 0xFFFFFFFF, $l1);
if (($addr = $l8 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t275;
__storeI64($l8 + 1824, $l9);
if (($addr = $l8 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1816, $t276);
if (($addr = $l8 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1808, $t277);
F191::run(($l8 + 1808) & 0xFFFFFFFF, ($l8 + 3176) & 0xFFFFFFFF);
do {
$t278 = ($l9 < 1);
if ($t278) { break 1; }
F64::run(($l8 + 1808) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3176) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 128) & 0xFFFFFFFF, $l2);
if (($addr = $l8 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t279;
__storeI64($l8 + 1800, $l9);
if (($addr = $l8 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1792, $t280);
if (($addr = $l8 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1784, $t281);
F191::run(($l8 + 1784) & 0xFFFFFFFF, ($l8 + 3176) & 0xFFFFFFFF);
do {
$t282 = ($l9 < 1);
if ($t282) { break 1; }
F64::run(($l8 + 1784) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3176) & 0xFFFFFFFF, 1093143, 3, 4161075671);
F208::run(($l8 + 104) & 0xFFFFFFFF, $l1 + $l12);
if (($addr = $l8 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t283;
__storeI64($l8 + 1776, $l9);
if (($addr = $l8 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1768, $t284);
if (($addr = $l8 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1760, $t285);
F191::run(($l8 + 1760) & 0xFFFFFFFF, ($l8 + 3176) & 0xFFFFFFFF);
do {
$t286 = ($l9 < 1);
if ($t286) { break 1; }
F64::run(($l8 + 1760) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3176) & 0xFFFFFFFF, 1093912, 1, 4161075671);
F208::run(($l8 + 80) & 0xFFFFFFFF, $l2);
if (($addr = $l8 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t287;
__storeI64($l8 + 1752, $l9);
if (($addr = $l8 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1744, $t288);
if (($addr = $l8 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1736, $t289);
F191::run(($l8 + 1736) & 0xFFFFFFFF, ($l8 + 3176) & 0xFFFFFFFF);
do {
$t290 = ($l9 < 1);
if ($t290) { break 1; }
F64::run(($l8 + 1736) & 0xFFFFFFFF);
} while (false);
F2232::run($l0, ($l8 + 3176) & 0xFFFFFFFF, $l6, $l7);
if (($addr = $l8 + 3192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t292 = ($t291 < 1);
if ($t292) { break 5; }
F64::run(($l8 + 3176) & 0xFFFFFFFF);
break 5;
} while (false);
$l4 = (($l9 < -6917529027641081856)) ? $l4 : $l10;
$t293 = __loadI6432U((($l4 + 2) & 0xFFFFFFFF));
$t294 = __loadI6432U($l4);
$t295 = ((($t293 << (32 & 63)) | $t294) === 7308325638261336419);
if ($t295) { break 2; }
} while (false);
__storeI64($l8 + 3144, 0);
__storeI64($l8 + 3136, 12);
__storeI32($l8 + 3132, 0);
__storeI32($l8 + 3128, 1090295);
F208::run(($l8 + 56) & 0xFFFFFFFF, $l1);
if (($addr = $l8 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t296;
__storeI64($l8 + 1632, $l9);
if (($addr = $l8 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1624, $t297);
if (($addr = $l8 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1616, $t298);
F191::run(($l8 + 1616) & 0xFFFFFFFF, ($l8 + 3128) & 0xFFFFFFFF);
do {
$t299 = ($l9 < 1);
if ($t299) { break 1; }
F64::run(($l8 + 1616) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3128) & 0xFFFFFFFF, 1090248, 6, 4161075671);
F208::run(($l8 + 32) & 0xFFFFFFFF, $l2);
if (($addr = $l8 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t300;
__storeI64($l8 + 1608, $l9);
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1600, $t301);
if (($addr = $l8 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1592, $t302);
F191::run(($l8 + 1592) & 0xFFFFFFFF, ($l8 + 3128) & 0xFFFFFFFF);
do {
$t303 = ($l9 < 1);
if ($t303) { break 1; }
F64::run(($l8 + 1592) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3128) & 0xFFFFFFFF, 1090520, 5, 4161075671);
F208::run(($l8 + 8) & 0xFFFFFFFF, $l12);
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t304;
__storeI64($l8 + 1584, $l9);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1576, $t305);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 1568, $t306);
F191::run(($l8 + 1568) & 0xFFFFFFFF, ($l8 + 3128) & 0xFFFFFFFF);
do {
$t307 = ($l9 < 1);
if ($t307) { break 1; }
F64::run(($l8 + 1568) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3128) & 0xFFFFFFFF, 1091186, 1, 4161075671);
F187::run($l0, ($l8 + 3128) & 0xFFFFFFFF);
if (($addr = $l8 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t308 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t309 = ($t308 < 1);
if ($t309) { break 2; }
F64::run(($l8 + 3128) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l8 + 3360, 0);
__storeI64($l8 + 3352, 12);
__storeI32($l8 + 3348, 0);
__storeI32($l8 + 3344, 1090295);
F208::run(($l8 + 992) & 0xFFFFFFFF, $l1);
if (($addr = $l8 + 1008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t310;
__storeI64($l8 + 3048, $l9);
if (($addr = $l8 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 3040, $t311);
if (($addr = $l8 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 3032, $t312);
F191::run(($l8 + 3032) & 0xFFFFFFFF, ($l8 + 3344) & 0xFFFFFFFF);
do {
$t313 = ($l9 < 1);
if ($t313) { break 1; }
F64::run(($l8 + 3032) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3344) & 0xFFFFFFFF, 1090248, 6, 4161075671);
F208::run(($l8 + 968) & 0xFFFFFFFF, $l2);
if (($addr = $l8 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t314 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t314;
__storeI64($l8 + 3024, $l9);
if (($addr = $l8 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 3016, $t315);
if (($addr = $l8 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 3008, $t316);
F191::run(($l8 + 3008) & 0xFFFFFFFF, ($l8 + 3344) & 0xFFFFFFFF);
do {
$t317 = ($l9 < 1);
if ($t317) { break 1; }
F64::run(($l8 + 3008) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3344) & 0xFFFFFFFF, 1090520, 5, 4161075671);
F208::run(($l8 + 944) & 0xFFFFFFFF, $l12);
if (($addr = $l8 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t318;
__storeI64($l8 + 3000, $l9);
if (($addr = $l8 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t319 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2992, $t319);
if (($addr = $l8 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t320 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 2984, $t320);
F191::run(($l8 + 2984) & 0xFFFFFFFF, ($l8 + 3344) & 0xFFFFFFFF);
do {
$t321 = ($l9 < 1);
if ($t321) { break 1; }
F64::run(($l8 + 2984) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 3344) & 0xFFFFFFFF, 1091186, 1, 4161075671);
F187::run($l0, ($l8 + 3344) & 0xFFFFFFFF);
if (($addr = $l8 + 3360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t323 = ($t322 < 1);
if ($t323) { break 1; }
F64::run(($l8 + 3344) & 0xFFFFFFFF);
} while (false);
F2231::run($l0, $l6, $l7);
} while (false);
$t324 = ($l5 == (0.0));
if ($t324) { break 1; }
F187::run($l0, 1232584);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 3392) & 0xFFFFFFFF;
}
}
