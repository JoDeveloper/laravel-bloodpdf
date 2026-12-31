<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1165 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 1808) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
$t0 = ($l6 <= (0.0));
if ($t0) { break 1; }
$t1 = __loadI328U($l5 + 3);
$l10 = $t1;
$t2 = (($l10 & 255) === 0);
if ($t2) { break 1; }
$t3 = (($l7 & 255) === 0);
if ($t3) { break 1; }
$t4 = (($l7 & 255) === 1);
if ($t4) { break 1; }
$t5 = __loadF64($l3 + 16);
$l11 = $t5;
$t6 = ($l11 <= (0.0));
if ($t6) { break 1; }
$t7 = __loadF64($l3 + 24);
$l12 = $t7;
$t8 = ($l12 <= (0.0));
if ($t8) { break 1; }
__storeI64($l9 + 1640, 0);
__storeI64($l9 + 1632, 2);
__storeI32($l9 + 1628, 0);
__storeI32($l9 + 1624, 306764);
F89::run($l2, ($l9 + 1624) & 0xFFFFFFFF);
F1159::run($l0, $l1, $l2, $l10);
F971::run(($l9 + 1744) & 0xFFFFFFFF, $l4, $l11, $l12);
do {
do {
do {
do {
do {
do {
do {
do {
$l4 = $l7 & 255;
$t9 = $l4;
if ($t9 === 0) { break 3; } elseif ($t9 === 1) { break 3; } elseif ($t9 === 2) { break 3; } elseif ($t9 === 3) { break 3; } elseif ($t9 === 4) { break 3; } elseif ($t9 === 5) { break 4; } elseif ($t9 === 6) { break 1; } elseif ($t9 === 7) { break 1; } elseif ($t9 === 8) { break 2; } elseif ($t9 === 9) { break 2; } else { break 3; }
} while (false);
F1160::run(($l9 + 1676) & 0xFFFFFFFF, $l5);
F1161::run(($l9 + 1672) & 0xFFFFFFFF, $l5);
$t10 = __loadI32($l9 + 1676);
$l7 = $t10;
$t11 = __loadI32($l9 + 1672);
$l5 = $t11;
$l4 = (int)(($l4 === 6));
__storeI32($l9 + 1668, ($l4) ? $l7 : $l5);
__storeI32($l9 + 1664, ($l4) ? $l5 : $l7);
$l13 = $l6 * (0.25);
F1931::run(($l9 + 1344) & 0xFFFFFFFF, $l3, $l13);
F1932::run(($l9 + 1280) & 0xFFFFFFFF, ($l9 + 1744) & 0xFFFFFFFF, $l13);
$l6 = $l6 * (0.5);
F1933::run($l2, ($l9 + 1344) & 0xFFFFFFFF, ($l9 + 1280) & 0xFFFFFFFF, $l6, ($l9 + 1668) & 0xFFFFFFFF, ($l9 + 1664) & 0xFFFFFFFF, $l8);
$l13 = -$l13;
F1931::run(($l9 + 1248) & 0xFFFFFFFF, $l3, $l13);
F1932::run(($l9 + 1184) & 0xFFFFFFFF, ($l9 + 1744) & 0xFFFFFFFF, $l13);
F1933::run($l2, ($l9 + 1248) & 0xFFFFFFFF, ($l9 + 1184) & 0xFFFFFFFF, $l6, ($l9 + 1664) & 0xFFFFFFFF, ($l9 + 1668) & 0xFFFFFFFF, $l8);
break 7;
} while (false);
F1160::run(($l9 + 1660) & 0xFFFFFFFF, $l5);
F1161::run(($l9 + 1656) & 0xFFFFFFFF, $l5);
$t12 = __loadI32($l9 + 1660);
$l7 = $t12;
$t13 = __loadI32($l9 + 1656);
$l5 = $t13;
$l4 = (int)(($l4 === 8));
__storeI32($l9 + 1652, ($l4) ? $l7 : $l5);
__storeI32($l9 + 1648, ($l4) ? $l5 : $l7);
F1933::run($l2, $l3, ($l9 + 1744) & 0xFFFFFFFF, $l6, ($l9 + 1652) & 0xFFFFFFFF, ($l9 + 1648) & 0xFFFFFFFF, $l8);
break 6;
} while (false);
F1162::run($l2, $l5, $l6);
do {
do {
$l5 = ((int)(($l6 > (1.5)))) & ((int)(($l4 === 4)));
$t14 = $l5;
if ($t14) { break 1; }
$l4 = (int)(($l6 >= (2.25)));
$t15 = ($l4 === 0);
if ($t15) { break 5; }
$t16 = (($l7 & 255) === 3);
if ($t16) { break 2; }
break 5;
} while (false);
do {
$t17 = F1042::run(($l9 + 1744) & 0xFFFFFFFF);
$t18 = $t17 & 1;
if ($t18) { break 1; }
$l4 = (int)(($l6 >= (2.25)));
break 5;
} while (false);
$l14 = 1.0;
$l15 = 1.0;
do {
$l13 = $l6 + $l6;
$l6 = \floor(((__fdiv($l11, $l13)) + (0.5)));
$t19 = ($l6 < (1.0));
if ($t19) { break 1; }
$l15 = 1.0;
$l16 = \unpack('q', \pack('e', $l6))[1];
$t20 = __ltu64(9218868437227405312, ($l16 & 9223372036854775807));
if ($t20) { break 1; }
$l15 = (($l6 > (1.0))) ? $l6 : (\unpack('e', \pack('q', ($l16 & 4607182418800017408)))[1]);
} while (false);
do {
$l6 = \floor(((__fdiv($l12, $l13)) + (0.5)));
$t21 = ($l6 < (1.0));
if ($t21) { break 1; }
$l16 = \unpack('q', \pack('e', $l6))[1];
$t22 = __ltu64(9218868437227405312, ($l16 & 9223372036854775807));
if ($t22) { break 1; }
$l14 = (($l6 > (1.0))) ? $l6 : (\unpack('e', \pack('q', ($l16 & 4607182418800017408)))[1]);
} while (false);
$t23 = __loadF64($l3 + 8);
$l6 = $t23;
$t24 = __loadF64($l3);
$l17 = $t24;
__storeI64($l9 + 1168, 11);
__storeI32($l9 + 1164, 0);
__storeI32($l9 + 1160, 307254);
__storeI64($l9 + 1176, 0);
F89::run($l2, ($l9 + 1160) & 0xFFFFFFFF);
$l18 = __add64((__sat_u64($l15)), 1);
$t25 = ($l18 === 0);
if ($t25) { break 3; }
$l13 = $l8 - $l6;
$l19 = $l11 + $l17;
$l8 = $l8 - ($l12 + $l6);
$l20 = __sat_u64($l14);
$l16 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l18 === $l16);
if ($t26) { break 2; }
$l6 = $l17 + (__fdiv(($l11 * (__u64tof($l16))), $l15));
F109::run($l2, $l6, $l13);
__storeI64($l9 + 1152, 0);
__storeI64($l9 + 1144, 3);
__storeI32($l9 + 1140, 0);
__storeI32($l9 + 1136, 304987);
F89::run($l2, ($l9 + 1136) & 0xFFFFFFFF);
F109::run($l2, $l6, $l13);
__storeI64($l9 + 1128, 0);
__storeI64($l9 + 1120, 3);
__storeI32($l9 + 1116, 0);
__storeI32($l9 + 1112, 306809);
F89::run($l2, ($l9 + 1112) & 0xFFFFFFFF);
F109::run($l2, $l6, $l8);
__storeI64($l9 + 1104, 0);
__storeI64($l9 + 1096, 3);
__storeI32($l9 + 1092, 0);
__storeI32($l9 + 1088, 304987);
F89::run($l2, ($l9 + 1088) & 0xFFFFFFFF);
F109::run($l2, $l6, $l8);
__storeI64($l9 + 1080, 0);
__storeI64($l9 + 1072, 3);
__storeI32($l9 + 1068, 0);
__storeI32($l9 + 1064, 306809);
F89::run($l2, ($l9 + 1064) & 0xFFFFFFFF);
$l16 = __add64($l16, 1);
continue 1;
}
} while (false);
do {
$t27 = __ltu64($l20, 2);
if ($t27) { break 1; }
$l16 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = ($l20 === $l16);
if ($t28) { break 2; }
$l6 = $l13 - (__fdiv(($l12 * (__u64tof($l16))), $l14));
F109::run($l2, $l17, $l6);
__storeI64($l9 + 1056, 0);
__storeI64($l9 + 1048, 3);
__storeI32($l9 + 1044, 0);
__storeI32($l9 + 1040, 304987);
F89::run($l2, ($l9 + 1040) & 0xFFFFFFFF);
F109::run($l2, $l17, $l6);
__storeI64($l9 + 1032, 0);
__storeI64($l9 + 1024, 3);
__storeI32($l9 + 1020, 0);
__storeI32($l9 + 1016, 306809);
F89::run($l2, ($l9 + 1016) & 0xFFFFFFFF);
F109::run($l2, $l19, $l6);
__storeI64($l9 + 1008, 0);
__storeI64($l9 + 1000, 3);
__storeI32($l9 + 996, 0);
__storeI32($l9 + 992, 304987);
F89::run($l2, ($l9 + 992) & 0xFFFFFFFF);
F109::run($l2, $l19, $l6);
__storeI64($l9 + 984, 0);
__storeI64($l9 + 976, 3);
__storeI32($l9 + 972, 0);
__storeI32($l9 + 968, 306809);
F89::run($l2, ($l9 + 968) & 0xFFFFFFFF);
$l16 = __add64($l16, 1);
continue 1;
}
} while (false);
__storeI64($l9 + 960, 0);
__storeI64($l9 + 952, 2);
__storeI32($l9 + 948, 0);
__storeI32($l9 + 944, 307303);
F89::run($l2, ($l9 + 944) & 0xFFFFFFFF);
break 6;
} while (false);
$l4 = 1;
$t29 = F1042::run(($l9 + 1744) & 0xFFFFFFFF);
$t30 = (($t29 & 1) === 0);
if ($t30) { break 3; }
$t31 = __loadF64($l3 + 8);
$l21 = $t31;
$l22 = $l12 + $l21;
$l13 = $l6 * (0.5);
$l23 = $l22 - $l13;
$l17 = $l8 - ($l21 - $l13);
$l12 = $l8 - ($l13 + $l22);
$l24 = $l17 - $l12;
$l25 = 2.0;
$l26 = $l13 + $l21;
$l19 = 2.0;
do {
$t32 = __loadF64($l3);
$l14 = $t32;
$l27 = $l11 + $l14;
$l11 = $l13 + $l27;
$l15 = $l14 - $l13;
$l28 = $l11 - $l15;
$l29 = $l6 * (3.0);
$l30 = \floor(((__fdiv(($l6 + $l28), $l29)) + (0.5)));
$t33 = ($l30 < (2.0));
if ($t33) { break 1; }
$l19 = 2.0;
$l16 = \unpack('q', \pack('e', $l30))[1];
$t34 = __ltu64(9218868437227405312, ($l16 & 9223372036854775807));
if ($t34) { break 1; }
$l19 = (($l30 > (2.0))) ? $l30 : (\unpack('e', \pack('q', ($l16 & 4611686018427387904)))[1]);
} while (false);
$l30 = $l27 - $l13;
$l23 = $l8 - $l23;
$l21 = $l8 - $l21;
$l13 = $l13 + $l14;
$l22 = $l8 - $l22;
$l8 = $l8 - $l26;
do {
$l6 = \floor(((__fdiv(($l6 + $l24), $l29)) + (0.5)));
$t35 = ($l6 < (2.0));
if ($t35) { break 1; }
$l16 = \unpack('q', \pack('e', $l6))[1];
$t36 = __ltu64(9218868437227405312, ($l16 & 9223372036854775807));
if ($t36) { break 1; }
$l25 = (($l6 > (2.0))) ? $l6 : (\unpack('e', \pack('q', ($l16 & 4611686018427387904)))[1]);
} while (false);
__storeI64($l9 + 936, 0);
__storeI64($l9 + 928, 2);
__storeI32($l9 + 924, 0);
__storeI32($l9 + 920, 306764);
F89::run($l2, ($l9 + 920) & 0xFFFFFFFF);
F109::run($l2, $l15, $l17);
__storeI64($l9 + 912, 0);
__storeI64($l9 + 904, 3);
__storeI32($l9 + 900, 0);
__storeI32($l9 + 896, 304987);
F89::run($l2, ($l9 + 896) & 0xFFFFFFFF);
F109::run($l2, $l11, $l17);
__storeI64($l9 + 888, 0);
__storeI64($l9 + 880, 3);
__storeI32($l9 + 876, 0);
__storeI32($l9 + 872, 305007);
F89::run($l2, ($l9 + 872) & 0xFFFFFFFF);
F109::run($l2, $l30, $l8);
__storeI64($l9 + 864, 0);
__storeI64($l9 + 856, 3);
__storeI32($l9 + 852, 0);
__storeI32($l9 + 848, 305007);
F89::run($l2, ($l9 + 848) & 0xFFFFFFFF);
F109::run($l2, $l13, $l8);
__storeI64($l9 + 840, 0);
__storeI64($l9 + 832, 9);
__storeI32($l9 + 828, 0);
__storeI32($l9 + 824, 306767);
F89::run($l2, ($l9 + 824) & 0xFFFFFFFF);
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, 5);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, 273278);
F89::run($l2, ($l9 + 800) & 0xFFFFFFFF);
$l6 = __fdiv($l28, (($l19 + $l19) + ($l19 + (-1.0))));
$l19 = $l6 + $l6;
F94::run($l2, $l19);
F88::run($l2, 32);
F94::run($l2, $l6);
__storeI64($l9 + 792, 0);
__storeI64($l9 + 784, 6);
__storeI32($l9 + 780, 0);
__storeI32($l9 + 776, 307270);
F89::run($l2, ($l9 + 776) & 0xFFFFFFFF);
F1163::run($l2, $l15, $l21, $l11, $l21);
__storeI64($l9 + 768, 0);
__storeI64($l9 + 760, 2);
__storeI32($l9 + 756, 0);
__storeI32($l9 + 752, 307322);
F89::run($l2, ($l9 + 752) & 0xFFFFFFFF);
__storeI64($l9 + 744, 0);
__storeI64($l9 + 736, 2);
__storeI32($l9 + 732, 0);
__storeI32($l9 + 728, 306764);
F89::run($l2, ($l9 + 728) & 0xFFFFFFFF);
F109::run($l2, $l15, $l12);
__storeI64($l9 + 720, 0);
__storeI64($l9 + 712, 3);
__storeI32($l9 + 708, 0);
__storeI32($l9 + 704, 304987);
F89::run($l2, ($l9 + 704) & 0xFFFFFFFF);
F109::run($l2, $l11, $l12);
__storeI64($l9 + 696, 0);
__storeI64($l9 + 688, 3);
__storeI32($l9 + 684, 0);
__storeI32($l9 + 680, 305007);
F89::run($l2, ($l9 + 680) & 0xFFFFFFFF);
F109::run($l2, $l30, $l23);
__storeI64($l9 + 672, 0);
__storeI64($l9 + 664, 3);
__storeI32($l9 + 660, 0);
__storeI32($l9 + 656, 305007);
F89::run($l2, ($l9 + 656) & 0xFFFFFFFF);
F109::run($l2, $l13, $l23);
__storeI64($l9 + 648, 0);
__storeI64($l9 + 640, 9);
__storeI32($l9 + 636, 0);
__storeI32($l9 + 632, 306767);
F89::run($l2, ($l9 + 632) & 0xFFFFFFFF);
__storeI64($l9 + 624, 0);
__storeI64($l9 + 616, 5);
__storeI32($l9 + 612, 0);
__storeI32($l9 + 608, 273278);
F89::run($l2, ($l9 + 608) & 0xFFFFFFFF);
F94::run($l2, $l19);
F88::run($l2, 32);
F94::run($l2, $l6);
__storeI64($l9 + 600, 0);
__storeI64($l9 + 592, 6);
__storeI32($l9 + 588, 0);
__storeI32($l9 + 584, 307270);
F89::run($l2, ($l9 + 584) & 0xFFFFFFFF);
F1163::run($l2, $l15, $l22, $l11, $l22);
__storeI64($l9 + 576, 0);
__storeI64($l9 + 568, 2);
__storeI32($l9 + 564, 0);
__storeI32($l9 + 560, 307322);
F89::run($l2, ($l9 + 560) & 0xFFFFFFFF);
__storeI64($l9 + 552, 0);
__storeI64($l9 + 544, 2);
__storeI32($l9 + 540, 0);
__storeI32($l9 + 536, 306764);
F89::run($l2, ($l9 + 536) & 0xFFFFFFFF);
F109::run($l2, $l15, $l17);
__storeI64($l9 + 528, 0);
__storeI64($l9 + 520, 3);
__storeI32($l9 + 516, 0);
__storeI32($l9 + 512, 304987);
F89::run($l2, ($l9 + 512) & 0xFFFFFFFF);
F109::run($l2, $l13, $l8);
__storeI64($l9 + 504, 0);
__storeI64($l9 + 496, 3);
__storeI32($l9 + 492, 0);
__storeI32($l9 + 488, 305007);
F89::run($l2, ($l9 + 488) & 0xFFFFFFFF);
F109::run($l2, $l13, $l23);
__storeI64($l9 + 480, 0);
__storeI64($l9 + 472, 3);
__storeI32($l9 + 468, 0);
__storeI32($l9 + 464, 305007);
F89::run($l2, ($l9 + 464) & 0xFFFFFFFF);
F109::run($l2, $l15, $l12);
__storeI64($l9 + 456, 0);
__storeI64($l9 + 448, 9);
__storeI32($l9 + 444, 0);
__storeI32($l9 + 440, 306767);
F89::run($l2, ($l9 + 440) & 0xFFFFFFFF);
__storeI64($l9 + 432, 0);
__storeI64($l9 + 424, 5);
__storeI32($l9 + 420, 0);
__storeI32($l9 + 416, 273278);
F89::run($l2, ($l9 + 416) & 0xFFFFFFFF);
$l6 = __fdiv($l24, (($l25 + $l25) + ($l25 + (-1.0))));
$l13 = $l6 + $l6;
F94::run($l2, $l13);
F88::run($l2, 32);
F94::run($l2, $l6);
__storeI64($l9 + 408, 0);
__storeI64($l9 + 400, 6);
__storeI32($l9 + 396, 0);
__storeI32($l9 + 392, 307270);
F89::run($l2, ($l9 + 392) & 0xFFFFFFFF);
F1163::run($l2, $l14, $l17, $l14, $l12);
__storeI64($l9 + 384, 0);
__storeI64($l9 + 376, 2);
__storeI32($l9 + 372, 0);
__storeI32($l9 + 368, 307322);
F89::run($l2, ($l9 + 368) & 0xFFFFFFFF);
__storeI64($l9 + 360, 0);
__storeI64($l9 + 352, 2);
__storeI32($l9 + 348, 0);
__storeI32($l9 + 344, 306764);
F89::run($l2, ($l9 + 344) & 0xFFFFFFFF);
F109::run($l2, $l11, $l17);
__storeI64($l9 + 336, 0);
__storeI64($l9 + 328, 3);
__storeI32($l9 + 324, 0);
__storeI32($l9 + 320, 304987);
F89::run($l2, ($l9 + 320) & 0xFFFFFFFF);
F109::run($l2, $l11, $l12);
__storeI64($l9 + 312, 0);
__storeI64($l9 + 304, 3);
__storeI32($l9 + 300, 0);
__storeI32($l9 + 296, 305007);
F89::run($l2, ($l9 + 296) & 0xFFFFFFFF);
F109::run($l2, $l30, $l23);
__storeI64($l9 + 288, 0);
__storeI64($l9 + 280, 3);
__storeI32($l9 + 276, 0);
__storeI32($l9 + 272, 305007);
F89::run($l2, ($l9 + 272) & 0xFFFFFFFF);
F109::run($l2, $l30, $l8);
__storeI64($l9 + 264, 0);
__storeI64($l9 + 256, 9);
__storeI32($l9 + 252, 0);
__storeI32($l9 + 248, 306767);
F89::run($l2, ($l9 + 248) & 0xFFFFFFFF);
__storeI64($l9 + 240, 0);
__storeI64($l9 + 232, 5);
__storeI32($l9 + 228, 0);
__storeI32($l9 + 224, 273278);
F89::run($l2, ($l9 + 224) & 0xFFFFFFFF);
F94::run($l2, $l13);
F88::run($l2, 32);
F94::run($l2, $l6);
__storeI64($l9 + 216, 0);
__storeI64($l9 + 208, 6);
__storeI32($l9 + 204, 0);
__storeI32($l9 + 200, 307270);
F89::run($l2, ($l9 + 200) & 0xFFFFFFFF);
F1163::run($l2, $l27, $l17, $l27, $l12);
__storeI64($l9 + 192, 0);
__storeI64($l9 + 184, 2);
__storeI32($l9 + 180, 0);
__storeI32($l9 + 176, 307322);
F89::run($l2, ($l9 + 176) & 0xFFFFFFFF);
break 5;
} while (false);
$t37 = (((int)(($l6 < (1.5)))) === 0);
if ($t37) { break 3; }
F1162::run($l2, $l5, $l6);
__storeI64($l9 + 1616, 0);
__storeI64($l9 + 1608, 7);
__storeI32($l9 + 1604, 0);
__storeI32($l9 + 1600, 307269);
F89::run($l2, ($l9 + 1600) & 0xFFFFFFFF);
F1167::run($l2, $l3, ($l9 + 1744) & 0xFFFFFFFF, $l8);
__storeI64($l9 + 1592, 0);
__storeI64($l9 + 1584, 2);
__storeI32($l9 + 1580, 0);
__storeI32($l9 + 1576, 307303);
F89::run($l2, ($l9 + 1576) & 0xFFFFFFFF);
break 4;
} while (false);
F38::run(733209589, 304);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t38 = F1042::run(($l9 + 1744) & 0xFFFFFFFF);
$t39 = $t38 & 1;
if ($t39) { break 1; }
$l1 = (int)((($l7 & 255) === 3));
$t40 = ((($l4 & $l1) | $l5) !== 1);
if ($t40) { break 1; }
$t41 = __loadF64($l9 + 1744);
$l13 = $t41;
$t42 = __loadF64($l9 + 1752);
$l17 = $t42;
$l15 = ($l11 - $l13) - $l17;
$t43 = __loadF64($l9 + 1768);
$t44 = (($l15 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l15))[1]) & 9223372036854775807))) ? (0.0) : $l15) : (0.0);
$l15 = $t43;
$t45 = __loadF64($l9 + 1760);
$t46 = $l11 - $l15;
$l11 = $t45;
$l19 = $t46 - $l11;
$t47 = __loadF32($l9 + 1776);
$l31 = $t47;
$t48 = $t44 + ((($l19 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l19))[1]) & 9223372036854775807))) ? (0.0) : $l19) : (0.0));
$l19 = (($l31 < (0.0))) ? $l13 : $l31;
$t49 = __loadF32($l9 + 1788);
$l31 = $t49;
$l14 = (($l31 < (0.0))) ? $l15 : $l31;
$l30 = ($l12 - $l19) - $l14;
$t50 = __loadF32($l9 + 1780);
$l31 = $t50;
$t51 = $t48 + ((($l30 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l30))[1]) & 9223372036854775807))) ? (0.0) : $l30) : (0.0));
$l30 = (($l31 < (0.0))) ? $l17 : $l31;
$t52 = __loadF32($l9 + 1784);
$l31 = $t52;
$t53 = $l12 - $l30;
$l12 = (($l31 < (0.0))) ? $l11 : $l31;
$l23 = $t53 - $l12;
$l13 = ($l19 * $l19) + ($l13 * $l13);
$t54 = ($t51 + ((($l23 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l23))[1]) & 9223372036854775807))) ? (0.0) : $l23) : (0.0))) + ((sqrt(($l13 + $l13))) * (0.7853981633974483));
$l13 = ($l30 * $l30) + ($l17 * $l17);
$t55 = $t54 + ((sqrt(($l13 + $l13))) * (0.7853981633974483));
$l13 = ($l12 * $l12) + ($l11 * $l11);
$t56 = $t55 + ((sqrt(($l13 + $l13))) * (0.7853981633974483));
$l13 = ($l14 * $l14) + ($l15 * $l15);
$l13 = $t56 + ((sqrt(($l13 + $l13))) * (0.7853981633974483));
do {
do {
$t57 = $l1;
if ($t57) { break 1; }
$l17 = 4.0;
do {
$l6 = \floor(((__fdiv($l13, ($l6 + $l6))) + (0.5)));
$t58 = ($l6 < (4.0));
if ($t58) { break 1; }
$l16 = \unpack('q', \pack('e', $l6))[1];
$t59 = __ltu64(9218868437227405312, ($l16 & 9223372036854775807));
if ($t59) { break 1; }
$l17 = (($l6 > (4.0))) ? $l6 : (\unpack('e', \pack('q', ($l16 & 4616189618054758400)))[1]);
} while (false);
__storeI64($l9 + 120, 0);
__storeI64($l9 + 112, 7);
__storeI32($l9 + 108, 0);
__storeI32($l9 + 104, 306342);
F89::run($l2, ($l9 + 104) & 0xFFFFFFFF);
$l6 = __fdiv($l13, $l17);
$l7 = ($l9 + 80) & 0xFFFFFFFF;
break 2;
} while (false);
$l17 = 12.0;
do {
$l6 = \floor(((__fdiv($l13, ($l6 * (3.0)))) + (0.5)));
$t60 = ($l6 < (4.0));
if ($t60) { break 1; }
$l16 = \unpack('q', \pack('e', $l6))[1];
$t61 = __ltu64(9218868437227405312, ($l16 & 9223372036854775807));
if ($t61) { break 1; }
$l17 = ((($l6 > (4.0))) ? $l6 : (\unpack('e', \pack('q', ($l16 & 4616189618054758400)))[1])) * (3.0);
} while (false);
__storeI64($l9 + 168, 0);
__storeI64($l9 + 160, 5);
__storeI32($l9 + 156, 0);
__storeI32($l9 + 152, 273278);
F89::run($l2, ($l9 + 152) & 0xFFFFFFFF);
$l6 = __fdiv($l13, $l17);
F94::run($l2, $l6 + $l6);
F88::run($l2, 32);
$l7 = ($l9 + 128) & 0xFFFFFFFF;
} while (false);
F94::run($l2, $l6);
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 6);
__storeI32($l7 + 4, 0);
__storeI32($l7, 307270);
F89::run($l2, $l7);
F1167::run($l2, $l3, ($l9 + 1744) & 0xFFFFFFFF, $l8);
__storeI64($l9 + 72, 0);
__storeI64($l9 + 64, 2);
__storeI32($l9 + 60, 0);
__storeI32($l9 + 56, 307303);
F89::run($l2, ($l9 + 56) & 0xFFFFFFFF);
break 3;
} while (false);
F1164::run($l2, $l7, $l6);
F1167::run($l2, $l3, ($l9 + 1744) & 0xFFFFFFFF, $l8);
__storeI64($l9 + 48, 0);
__storeI64($l9 + 40, 2);
__storeI32($l9 + 36, 0);
__storeI32($l9 + 32, 307303);
F89::run($l2, ($l9 + 32) & 0xFFFFFFFF);
break 2;
} while (false);
$l13 = 0.75;
do {
$l17 = \floor((__fdiv(((\floor((($l6 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0))));
$t62 = ($l17 < (1.0));
if ($t62) { break 1; }
$l16 = \unpack('q', \pack('e', $l17))[1];
$t63 = __ltu64(9218868437227405312, ($l16 & 9223372036854775807));
if ($t63) { break 1; }
$l13 = ((($l17 > (1.0))) ? $l17 : (\unpack('e', \pack('q', ($l16 & 4607182418800017408)))[1])) * (0.75);
} while (false);
$l6 = ($l6 - $l13) * (0.5);
F1931::run(($l9 + 1712) & 0xFFFFFFFF, $l3, $l6);
$l17 = -$l6;
F1931::run(($l9 + 1680) & 0xFFFFFFFF, $l3, $l17);
F1162::run($l2, $l5, $l13);
__storeI64($l9 + 1568, 0);
__storeI64($l9 + 1560, 7);
__storeI32($l9 + 1556, 0);
__storeI32($l9 + 1552, 307269);
F89::run($l2, ($l9 + 1552) & 0xFFFFFFFF);
F1932::run(($l9 + 1488) & 0xFFFFFFFF, ($l9 + 1744) & 0xFFFFFFFF, $l6);
F1167::run($l2, ($l9 + 1712) & 0xFFFFFFFF, ($l9 + 1488) & 0xFFFFFFFF, $l8);
__storeI64($l9 + 1480, 0);
__storeI64($l9 + 1472, 2);
__storeI32($l9 + 1468, 0);
__storeI32($l9 + 1464, 307303);
F89::run($l2, ($l9 + 1464) & 0xFFFFFFFF);
$t64 = __loadF64($l9 + 1696);
$t65 = (((int)(($t64 > (0.0)))) === 0);
if ($t65) { break 1; }
$t66 = __loadF64($l9 + 1704);
$t67 = (((int)(($t66 > (0.0)))) === 0);
if ($t67) { break 1; }
F1932::run(($l9 + 1400) & 0xFFFFFFFF, ($l9 + 1744) & 0xFFFFFFFF, $l17);
F1167::run($l2, ($l9 + 1680) & 0xFFFFFFFF, ($l9 + 1400) & 0xFFFFFFFF, $l8);
__storeI64($l9 + 1392, 0);
__storeI64($l9 + 1384, 2);
__storeI32($l9 + 1380, 0);
__storeI32($l9 + 1376, 307303);
F89::run($l2, ($l9 + 1376) & 0xFFFFFFFF);
} while (false);
__storeI64($l9 + 24, 0);
__storeI64($l9 + 16, 2);
__storeI32($l9 + 12, 0);
__storeI32($l9 + 8, 307322);
F89::run($l2, ($l9 + 8) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 1808) & 0xFFFFFFFF;
}
}
