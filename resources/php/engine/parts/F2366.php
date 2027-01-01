<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2366 {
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
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 3104) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (($l4 + 2208) & 0xFFFFFFFF) | 1;
$l6 = $l3 & 1;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = F184::run($l2);
$l8 = $t0;
do {
do {
$t1 = ((4095 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$t2 = !(($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
F193::run(($l4 + 2232) & 0xFFFFFFFF, $l2, $l7);
F182::run(($l4 + 1744) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1234056);
if (($addr = $l4 + 1752) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 1744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t4;
$l9 = (($l3 === 1)) ? $t3 : 2;
$l9 = ((int)((($l9 & 255) === 2))) | $l9;
do {
$t5 = ($l3 < 2);
if ($t5) { break 1; }
F178::run(($l4 + 1744) & 0xFFFFFFFF);
} while (false);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
do {
do {
$t6 = (($l9 & 1) === 0);
if ($t6) { break 1; }
F182::run(($l4 + 1688) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1234248);
if (($addr = $l4 + 1688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t7;
if (($addr = $l4 + 1696) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l9 = ((int)(($l3 === 1))) & $t8;
do {
$t9 = ($l3 < 2);
if ($t9) { break 1; }
F178::run(($l4 + 1688) & 0xFFFFFFFF);
} while (false);
$t10 = ($l6 === $l9);
if ($t10) { break 2; }
} while (false);
if (($addr = $l4 + 2232) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = ($t11 < 2);
if ($t12) { continue 4; }
break 3;
} while (false);
F182::run(($l4 + 1632) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1246128);
F189::run(($l4 + 744) & 0xFFFFFFFF, ($l4 + 1632) & 0xFFFFFFFF, 1058128, 0, 4, 0);
if (($addr = $l4 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t13;
if (($addr = $l4 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t14;
if (($addr = $l4 + 748) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t15;
if (($addr = $l4 + 744) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t16;
do {
if (($addr = $l4 + 1632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = ($t17 < 2);
if ($t18) { break 1; }
F178::run(($l4 + 1632) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2224, $l8);
__storeI64($l4 + 2216, $l10);
__storeI32($l4 + 2212, $l9);
__storeI32($l4 + 2208, $l3);
F182::run(($l4 + 1576) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1233984);
$t19 = F195::run(($l4 + 1576) & 0xFFFFFFFF, 0.0);
$l11 = $t19;
do {
if (($addr = $l4 + 1576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$t21 = ($t20 < 2);
if ($t21) { break 1; }
F178::run(($l4 + 1576) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t22;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t23;
F182::run(($l4 + 1520) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1233504);
$t24 = F195::run(($l4 + 1520) & 0xFFFFFFFF, 0.0);
$l14 = $t24;
do {
if (($addr = $l4 + 1520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$t26 = ($t25 < 2);
if ($t26) { break 1; }
F178::run(($l4 + 1520) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t27;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t28;
F182::run(($l4 + 1464) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1234464);
$t29 = F195::run(($l4 + 1464) & 0xFFFFFFFF, 1.0);
$l17 = $t29;
do {
if (($addr = $l4 + 1464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$t31 = ($t30 < 2);
if ($t31) { break 1; }
F178::run(($l4 + 1464) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 1408) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1233744);
$t32 = F195::run(($l4 + 1408) & 0xFFFFFFFF, 1.0);
$l18 = $t32;
do {
if (($addr = $l4 + 1408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$t34 = ($t33 < 2);
if ($t34) { break 1; }
F178::run(($l4 + 1408) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 1352) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1234896);
F189::run(($l4 + 720) & 0xFFFFFFFF, ($l4 + 1352) & 0xFFFFFFFF, 1087992, 0, 7, 0);
if (($addr = $l4 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t35;
if (($addr = $l4 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t36;
if (($addr = $l4 + 724) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t37;
if (($addr = $l4 + 720) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t38;
do {
if (($addr = $l4 + 1352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
$t40 = ($t39 < 2);
if ($t40) { break 1; }
F178::run(($l4 + 1352) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1344, $l19);
__storeI64($l4 + 1336, $l20);
__storeI32($l4 + 1332, $l9);
__storeI32($l4 + 1328, $l21);
F190::run(($l4 + 696) & 0xFFFFFFFF, ($l4 + 1328) & 0xFFFFFFFF);
if (($addr = $l4 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t41;
if (($addr = $l4 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t42;
if (($addr = $l4 + 700) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t43;
if (($addr = $l4 + 696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t44;
do {
if (($addr = $l4 + 1344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t46 = ($t45 < 1);
if ($t46) { break 1; }
F64::run(($l4 + 1328) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2200, $l19);
__storeI64($l4 + 2192, $l20);
__storeI32($l4 + 2188, $l9);
__storeI32($l4 + 2184, $l21);
F182::run(($l4 + 1272) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1233888);
$t47 = F195::run(($l4 + 1272) & 0xFFFFFFFF, 2.0);
$l22 = $t47;
do {
if (($addr = $l4 + 1272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
$t49 = ($t48 < 2);
if ($t49) { break 1; }
F178::run(($l4 + 1272) & 0xFFFFFFFF);
} while (false);
F208::run(($l4 + 672) & 0xFFFFFFFF, $l22);
if (($addr = $l4 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t50;
__storeI64($l4 + 2176, $l19);
if (($addr = $l4 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2168, $t51);
if (($addr = $l4 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2160, $t52);
do {
do {
do {
do {
do {
$l9 = (int)(($l8 < -6917529027641081856));
$l10 = __add64((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l10), -3);
$t53 = ((2 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t53) { break 1; }
$l22 = $l12 + ($l11 * $l13);
$l11 = $l15 + (((1.0) - $l14) * $l16);
$l14 = $l12 + ($l13 * $l17);
$l17 = $l15 + ($l16 * ((1.0) - $l18));
$l21 = ($l9) ? (($l4 + 2208) & 0xFFFFFFFF) : $l3;
do {
do {
do {
do {
$t54 = ($l10 & 0xFFFFFFFF);
if ($t54 === 0) { break 2; } elseif ($t54 === 1) { break 4; } elseif ($t54 === 2) { break 1; } else { break 2; }
} while (false);
$t55 = __loadI6432U((($l9) ? $l5 : (($l3 + 1) & 0xFFFFFFFF)));
$t56 = __loadI6432U($l21);
$l10 = ($t55 << (32 & 63)) | $t56;
$t57 = ($l10 === 7810757299196289388);
if ($t57) { break 7; }
$t58 = ($l10 !== 8389759083152502640);
if ($t58) { break 4; }
F182::run(($l4 + 984) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1240048);
F189::run(($l4 + 648) & 0xFFFFFFFF, ($l4 + 984) & 0xFFFFFFFF, 1057036, 0, 7, 0);
if (($addr = $l4 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t59;
if (($addr = $l4 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t60;
if (($addr = $l4 + 652) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t61;
if (($addr = $l4 + 648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t62;
do {
if (($addr = $l4 + 984) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t63 = \ord($__bloodpdfEngineM[$addr]);
$t64 = ($t63 < 2);
if ($t64) { break 1; }
F178::run(($l4 + 984) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 976, $l10);
__storeI64($l4 + 968, $l19);
__storeI32($l4 + 964, $l3);
__storeI32($l4 + 960, $l9);
F190::run(($l4 + 624) & 0xFFFFFFFF, ($l4 + 960) & 0xFFFFFFFF);
if (($addr = $l4 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t65;
if (($addr = $l4 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t66;
if (($addr = $l4 + 628) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t67;
if (($addr = $l4 + 624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t68;
do {
if (($addr = $l4 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t70 = ($t69 < 1);
if ($t70) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1960, $l10);
__storeI64($l4 + 1952, $l19);
__storeI32($l4 + 1948, $l3);
__storeI32($l4 + 1944, $l9);
F182::run(($l4 + 904) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1234944);
$t71 = F195::run(($l4 + 904) & 0xFFFFFFFF, 10.0);
$l18 = $t71;
do {
if (($addr = $l4 + 904) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t72 = \ord($__bloodpdfEngineM[$addr]);
$t73 = ($t72 < 2);
if ($t73) { break 1; }
F178::run(($l4 + 904) & 0xFFFFFFFF);
} while (false);
F208::run(($l4 + 600) & 0xFFFFFFFF, $l18);
if (($addr = $l4 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1936, $t74);
if (($addr = $l4 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1928, $t75);
if (($addr = $l4 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1920, $t76);
F208::run(($l4 + 576) & 0xFFFFFFFF, ($l22 + $l14) * (0.5));
if (($addr = $l4 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1912, $t77);
if (($addr = $l4 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1904, $t78);
if (($addr = $l4 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1896, $t79);
F208::run(($l4 + 552) & 0xFFFFFFFF, ($l11 + $l17) * (0.5));
if (($addr = $l4 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1888, $t80);
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1880, $t81);
if (($addr = $l4 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1872, $t82);
F182::run(($l4 + 848) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1233648);
$t83 = F195::run(($l4 + 848) & 0xFFFFFFFF, 0.0);
$l18 = $t83;
do {
if (($addr = $l4 + 848) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t84 = \ord($__bloodpdfEngineM[$addr]);
$t85 = ($t84 < 2);
if ($t85) { break 1; }
F178::run(($l4 + 848) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1864, 0);
__storeI64($l4 + 1856, 12);
__storeI32($l4 + 1852, 0);
__storeI32($l4 + 1848, 1090295);
F191::run(($l4 + 1896) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
F186::run(($l4 + 1848) & 0xFFFFFFFF, 1090248, 6, 850124173);
F191::run(($l4 + 1872) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
F186::run(($l4 + 1848) & 0xFFFFFFFF, 1090520, 5, 850124173);
F191::run(($l4 + 1920) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t87 = ($t86 < 1);
if ($t87) { break 1; }
F64::run(($l4 + 1920) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 1848) & 0xFFFFFFFF, 1090600, 8, 850124173);
F191::run(($l4 + 1944) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t89 = ($t88 < 1);
if ($t89) { break 1; }
F64::run(($l4 + 1944) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 1848) & 0xFFFFFFFF, 1091186, 1, 850124173);
F187::run($l0, ($l4 + 1848) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t91 = ($t90 < 1);
if ($t91) { break 1; }
F64::run(($l4 + 1848) & 0xFFFFFFFF);
} while (false);
$t92 = ($l18 == (0.0));
if ($t92) { break 2; }
__storeI64($l4 + 1840, 0);
__storeI64($l4 + 1832, 19);
__storeI32($l4 + 1828, 0);
__storeI32($l4 + 1824, 1089916);
F208::run(($l4 + 528) & 0xFFFFFFFF, $l18);
if (($addr = $l4 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 840, $t93);
if (($addr = $l4 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 832, $t94);
if (($addr = $l4 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 824, $t95);
F191::run(($l4 + 824) & 0xFFFFFFFF, ($l4 + 1824) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t97 = ($t96 < 1);
if ($t97) { break 1; }
F64::run(($l4 + 824) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 1824) & 0xFFFFFFFF, 1093912, 1, 850124173);
F191::run(($l4 + 1896) & 0xFFFFFFFF, ($l4 + 1824) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t99 = ($t98 < 1);
if ($t99) { break 1; }
F64::run(($l4 + 1896) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 1824) & 0xFFFFFFFF, 1093912, 1, 850124173);
F191::run(($l4 + 1872) & 0xFFFFFFFF, ($l4 + 1824) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t101 = ($t100 < 1);
if ($t101) { break 1; }
F64::run(($l4 + 1872) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 1824) & 0xFFFFFFFF, 1091185, 2, 850124173);
F187::run($l0, ($l4 + 1824) & 0xFFFFFFFF);
if (($addr = $l4 + 1840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t103 = ($t102 < 1);
if ($t103) { break 7; }
$l3 = ($l4 + 1824) & 0xFFFFFFFF;
break 6;
} while (false);
$t104 = __loadI648U((($l9) ? $l5 : (($l3 + 1) & 0xFFFFFFFF)));
$t105 = __loadI648U($l21);
$t106 = __loadI648U((($l21 + 2) & 0xFFFFFFFF));
$t107 = (((($t104 << (8 & 63)) | $t105) | ($t106 << (16 & 63))) !== 7892834);
if ($t107) { break 3; }
F182::run(($l4 + 1120) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1240048);
F189::run(($l4 + 408) & 0xFFFFFFFF, ($l4 + 1120) & 0xFFFFFFFF, 1058055, 0, 4, 0);
if (($addr = $l4 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t108;
if (($addr = $l4 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t109;
if (($addr = $l4 + 412) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t110;
if (($addr = $l4 + 408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t111;
do {
if (($addr = $l4 + 1120) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t112 = \ord($__bloodpdfEngineM[$addr]);
$t113 = ($t112 < 2);
if ($t113) { break 1; }
F178::run(($l4 + 1120) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1112, $l10);
__storeI64($l4 + 1104, $l19);
__storeI32($l4 + 1100, $l3);
__storeI32($l4 + 1096, $l9);
F190::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 1096) & 0xFFFFFFFF);
if (($addr = $l4 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t114;
if (($addr = $l4 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t115;
if (($addr = $l4 + 388) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t116;
if (($addr = $l4 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t117;
do {
if (($addr = $l4 + 1112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t119 = ($t118 < 1);
if ($t119) { break 1; }
F64::run(($l4 + 1096) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2128, $l10);
__storeI64($l4 + 2120, $l19);
__storeI32($l4 + 2116, $l3);
__storeI32($l4 + 2112, $l9);
$l18 = $l22;
do {
$t120 = ($l22 < $l14);
if ($t120) { break 1; }
$l18 = $l22;
$t121 = ($l14 != $l14);
if ($t121) { break 1; }
$l18 = $l14;
$t122 = ($l22 != $l14);
if ($t122) { break 1; }
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l22))[1]))))[1];
} while (false);
F208::run(($l4 + 360) & 0xFFFFFFFF, $l18);
if (($addr = $l4 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2104, $t123);
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2096, $t124);
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2088, $t125);
$l18 = $l11;
do {
$t126 = ($l11 < $l17);
if ($t126) { break 1; }
$l18 = $l11;
$t127 = ($l17 != $l17);
if ($t127) { break 1; }
$l18 = $l17;
$t128 = ($l11 != $l17);
if ($t128) { break 1; }
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) | (\unpack('q', \pack('e', $l11))[1]))))[1];
} while (false);
F208::run(($l4 + 336) & 0xFFFFFFFF, $l18);
if (($addr = $l4 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2080, $t129);
if (($addr = $l4 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2072, $t130);
if (($addr = $l4 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2064, $t131);
F208::run(($l4 + 312) & 0xFFFFFFFF, \abs(($l14 - $l22)));
if (($addr = $l4 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2056, $t132);
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2048, $t133);
if (($addr = $l4 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2040, $t134);
F208::run(($l4 + 288) & 0xFFFFFFFF, \abs(($l17 - $l11)));
if (($addr = $l4 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2032, $t135);
if (($addr = $l4 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2024, $t136);
if (($addr = $l4 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2016, $t137);
F182::run(($l4 + 1040) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1245936);
$t138 = F195::run(($l4 + 1040) & 0xFFFFFFFF, 0.0);
$l18 = $t138;
do {
if (($addr = $l4 + 1040) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t139 = \ord($__bloodpdfEngineM[$addr]);
$t140 = ($t139 < 2);
if ($t140) { break 1; }
F178::run(($l4 + 1040) & 0xFFFFFFFF);
} while (false);
F208::run(($l4 + 264) & 0xFFFFFFFF, $l18);
__storeI64($l4 + 1984, 0);
__storeI64($l4 + 1976, 9);
__storeI32($l4 + 1972, 0);
__storeI32($l4 + 1968, 1090359);
if (($addr = $l4 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2008, $t141);
if (($addr = $l4 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2000, $t142);
if (($addr = $l4 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1992, $t143);
F191::run(($l4 + 2088) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t145 = ($t144 < 1);
if ($t145) { break 1; }
F64::run(($l4 + 2088) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 1968) & 0xFFFFFFFF, 1090275, 5, 850124173);
F191::run(($l4 + 2064) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t147 = ($t146 < 1);
if ($t147) { break 1; }
F64::run(($l4 + 2064) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 1968) & 0xFFFFFFFF, 1090698, 9, 850124173);
F191::run(($l4 + 2040) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t149 = ($t148 < 1);
if ($t149) { break 1; }
F64::run(($l4 + 2040) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 1968) & 0xFFFFFFFF, 1090385, 10, 850124173);
F191::run(($l4 + 2016) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t151 = ($t150 < 1);
if ($t151) { break 1; }
F64::run(($l4 + 2016) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 1968) & 0xFFFFFFFF, 1090281, 6, 850124173);
F191::run(($l4 + 1992) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t153 = ($t152 < 1);
if ($t153) { break 1; }
F64::run(($l4 + 1992) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 1968) & 0xFFFFFFFF, 1090600, 8, 850124173);
F191::run(($l4 + 2112) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t155 = ($t154 < 1);
if ($t155) { break 1; }
F64::run(($l4 + 2112) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 1968) & 0xFFFFFFFF, 1091186, 1, 850124173);
F187::run($l0, ($l4 + 1968) & 0xFFFFFFFF);
$l3 = 1;
if (($addr = $l4 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t157 = ($t156 < 1);
if ($t157) { break 7; }
F64::run(($l4 + 1968) & 0xFFFFFFFF);
break 7;
} while (false);
do {
if (($addr = $l4 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t159 = ($t158 < 1);
if ($t159) { break 1; }
F64::run(($l4 + 1872) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t161 = ($t160 < 1);
if ($t161) { break 5; }
$l3 = ($l4 + 1896) & 0xFFFFFFFF;
break 4;
} while (false);
if (($addr = $l21) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t163 = ($t162 === 1701734764);
if ($t163) { break 2; }
} while (false);
do {
$t164 = ($l19 < 1);
if ($t164) { break 1; }
F64::run(($l4 + 2160) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t166 = ($t165 < 1);
if ($t166) { break 1; }
F64::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
do {
$t167 = ($l8 < 1);
if ($t167) { break 1; }
F64::run(($l4 + 2208) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2232) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t168 = \ord($__bloodpdfEngineM[$addr]);
$t169 = ($t168 < 2);
if ($t169) { continue 7; }
break 6;
} while (false);
__storeI64($l4 + 2152, 0);
__storeI64($l4 + 2144, 10);
__storeI32($l4 + 2140, 0);
__storeI32($l4 + 2136, 1090937);
F208::run(($l4 + 504) & 0xFFFFFFFF, $l22);
if (($addr = $l4 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1264, $t170);
if (($addr = $l4 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1256, $t171);
if (($addr = $l4 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1248, $t172);
F191::run(($l4 + 1248) & 0xFFFFFFFF, ($l4 + 2136) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t174 = ($t173 < 1);
if ($t174) { break 1; }
F64::run(($l4 + 1248) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2136) & 0xFFFFFFFF, 1090930, 6, 850124173);
F208::run(($l4 + 480) & 0xFFFFFFFF, $l11);
if (($addr = $l4 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1240, $t175);
if (($addr = $l4 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1232, $t176);
if (($addr = $l4 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1224, $t177);
F191::run(($l4 + 1224) & 0xFFFFFFFF, ($l4 + 2136) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t179 = ($t178 < 1);
if ($t179) { break 1; }
F64::run(($l4 + 1224) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2136) & 0xFFFFFFFF, 1090923, 6, 850124173);
F208::run(($l4 + 456) & 0xFFFFFFFF, $l14);
if (($addr = $l4 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1216, $t180);
if (($addr = $l4 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1208, $t181);
if (($addr = $l4 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1200, $t182);
F191::run(($l4 + 1200) & 0xFFFFFFFF, ($l4 + 2136) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t184 = ($t183 < 1);
if ($t184) { break 1; }
F64::run(($l4 + 1200) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2136) & 0xFFFFFFFF, 1090916, 6, 850124173);
F208::run(($l4 + 432) & 0xFFFFFFFF, $l17);
if (($addr = $l4 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1192, $t185);
if (($addr = $l4 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1184, $t186);
if (($addr = $l4 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1176, $t187);
F191::run(($l4 + 1176) & 0xFFFFFFFF, ($l4 + 2136) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t189 = ($t188 < 1);
if ($t189) { break 1; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2136) & 0xFFFFFFFF, 1091186, 1, 850124173);
F187::run($l0, ($l4 + 2136) & 0xFFFFFFFF);
$l3 = 1;
if (($addr = $l4 + 2152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t191 = ($t190 < 1);
if ($t191) { break 3; }
F64::run(($l4 + 2136) & 0xFFFFFFFF);
break 3;
} while (false);
F64::run($l3);
} while (false);
$t192 = F21::run($l21, 1055711, 5);
$l3 = (int)(($t192 !== 0));
} while (false);
do {
$t193 = ($l8 < 1);
if ($t193) { break 1; }
F64::run(($l4 + 2208) & 0xFFFFFFFF);
} while (false);
do {
do {
$t194 = ($l3 === 0);
if ($t194) { break 1; }
__storeI64($l4 + 1816, 0);
__storeI64($l4 + 1808, 9);
__storeI32($l4 + 1804, 0);
__storeI32($l4 + 1800, 1090786);
F191::run(($l4 + 2184) & 0xFFFFFFFF, ($l4 + 1800) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t196 = ($t195 < 1);
if ($t196) { break 1; }
F64::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 1800) & 0xFFFFFFFF, 1090609, 16, 850124173);
F191::run(($l4 + 2160) & 0xFFFFFFFF, ($l4 + 1800) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t198 = ($t197 < 1);
if ($t198) { break 1; }
F64::run(($l4 + 2160) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 1800) & 0xFFFFFFFF, 1091186, 1, 850124173);
F187::run($l0, ($l4 + 1800) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t200 = ($t199 < 1);
if ($t200) { break 1; }
F64::run(($l4 + 1800) & 0xFFFFFFFF);
} while (false);
F480::run($l0, ($l4 + 2232) & 0xFFFFFFFF);
F187::run($l0, 1244832);
break 2;
} while (false);
do {
if (($addr = $l4 + 2176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t202 = ($t201 < 1);
if ($t202) { break 1; }
F64::run(($l4 + 2160) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t204 = ($t203 < 1);
if ($t204) { break 1; }
F64::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 3024) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1246296);
do {
if (($addr = $l4 + 2232) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t205 = \ord($__bloodpdfEngineM[$addr]);
$t206 = ($t205 < 2);
if ($t206) { break 1; }
F178::run(($l4 + 2232) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 768) & 0xFFFFFFFF, ($l4 + 3024) & 0xFFFFFFFF, 56);
F182::run(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1233720);
F189::run(($l4 + 240) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t207;
__storeI64($l4 + 3096, $l8);
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t208;
__storeI64($l4 + 3088, $l10);
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3080, $t209);
do {
if (($addr = $l4 + 2824) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t210 = \ord($__bloodpdfEngineM[$addr]);
$t211 = ($t210 < 2);
if ($t211) { break 1; }
F178::run(($l4 + 2824) & 0xFFFFFFFF);
if (($addr = $l4 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t212;
if (($addr = $l4 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t213;
} while (false);
do {
do {
do {
$t214 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l10) !== 0);
if ($t214) { break 1; }
$t215 = ($l8 < 1);
if ($t215) { break 3; }
break 2;
} while (false);
F182::run(($l4 + 2768) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1245840);
$t216 = F195::run(($l4 + 2768) & 0xFFFFFFFF, 12.0);
$l18 = $t216;
do {
if (($addr = $l4 + 2768) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t217 = \ord($__bloodpdfEngineM[$addr]);
$t218 = ($t217 < 2);
if ($t218) { break 1; }
F178::run(($l4 + 2768) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2712) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1245528);
$t219 = F195::run(($l4 + 2712) & 0xFFFFFFFF, 0.5);
$l23 = $t219;
do {
if (($addr = $l4 + 2712) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t220 = \ord($__bloodpdfEngineM[$addr]);
$t221 = ($t220 < 2);
if ($t221) { break 1; }
F178::run(($l4 + 2712) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 3024) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1245144);
$t222 = F2373::run(($l4 + 3024) & 0xFFFFFFFF, 1245288);
$l24 = $t222;
$t223 = F2373::run(($l4 + 3024) & 0xFFFFFFFF, 1246560);
$l25 = $t223;
F641::run(($l4 + 3000) & 0xFFFFFFFF, ($l4 + 3080) & 0xFFFFFFFF, 1234800);
$l10 = 0;
if (($addr = $l4 + 3016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t224;
if (($addr = $l4 + 3008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t225;
$l8 = $l26;
if (($addr = $l4 + 3000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t226;
$l3 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t227 = ($l8 === 0);
if ($t227) { break 2; }
$t228 = F225::run($l3);
$l19 = $t228;
$l10 = ((($l10 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN))) ? $l19 : $l10;
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F344::run($l9, $l26, $l20);
do {
do {
if (($addr = $l4 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t229;
if (($addr = $l4 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l8 < -6917529027641081856));
$l8 = ($l3) ? (((($l8 >> 56) & 255)) & 31) : $t230;
$t231 = (((int)(($l8 === 0))) === 0);
if ($t231) { break 1; }
$l3 = 0;
$l8 = 1;
break 2;
} while (false);
if (($addr = $l4 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t233 = F2374::run(($l3) ? (($l4 + 3080) & 0xFFFFFFFF) : $t232, $l8, 10);
$l8 = (\is_int($v64 = $t233 + 1) ? $v64 : __add64($t233, 1));
$l3 = (int)(($l8 === 0));
} while (false);
do {
$t234 = $l3 & 1;
if ($t234) { break 1; }
$l27 = ($l18 * (0.6)) * (__u64tof($l10));
$t235 = F2373::run(($l4 + 3024) & 0xFFFFFFFF, 1246176);
$l28 = ($l24 + $l27) + $t235;
$l29 = ($l18 * (1.2)) * (__u64tof($l8));
$l30 = $l25 + $l29;
$t236 = F2373::run(($l4 + 3024) & 0xFFFFFFFF, 1245024);
$l31 = $t236;
do {
if (($addr = $l4 + 3024) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t237 = \ord($__bloodpdfEngineM[$addr]);
$t238 = ($t237 < 2);
if ($t238) { break 1; }
F178::run(($l4 + 3024) & 0xFFFFFFFF);
} while (false);
$l32 = ($l22 + (($l14 - $l22) * $l23)) + ($l28 * (-0.5));
$l22 = $l30 + $l31;
$l14 = 0.0;
do {
$l13 = $l13 - $l28;
$t239 = (((int)(($l13 >= (0.0)))) === 0);
if ($t239) { break 1; }
$l14 = $l13;
$t240 = ($l13 != (0.0));
if ($t240) { break 1; }
$l14 = 0.0;
} while (false);
$l11 = ($l11 + (($l17 - $l11) * $l23)) + ($l22 * (-0.5));
$t241 = F236::run($l32, $l12, $l12 + $l14);
$l13 = $t241;
do {
do {
$l12 = $l16 - $l22;
$t242 = (((int)(($l12 >= (0.0)))) === 0);
if ($t242) { break 1; }
$t243 = ($l12 != (0.0));
if ($t243) { break 2; }
} while (false);
$l12 = 0.0;
} while (false);
$t244 = F236::run($l11, $l15, $l15 + $l12);
$l12 = $t244;
F182::run(($l4 + 2656) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1234608);
F189::run(($l4 + 216) & 0xFFFFFFFF, ($l4 + 2656) & 0xFFFFFFFF, 1088030, 0, 7, 0);
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2648, $t245);
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2640, $t246);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2632, $t247);
do {
if (($addr = $l4 + 2656) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t248 = \ord($__bloodpdfEngineM[$addr]);
$t249 = ($t248 < 2);
if ($t249) { break 1; }
F178::run(($l4 + 2656) & 0xFFFFFFFF);
} while (false);
F190::run(($l4 + 192) & 0xFFFFFFFF, ($l4 + 2632) & 0xFFFFFFFF);
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t250;
__storeI64($l4 + 2992, $l8);
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2984, $t251);
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2976, $t252);
do {
if (($addr = $l4 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t254 = ($t253 < 1);
if ($t254) { break 1; }
F64::run(($l4 + 2632) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2576) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1234224);
F189::run(($l4 + 168) & 0xFFFFFFFF, ($l4 + 2576) & 0xFFFFFFFF, 1058055, 0, 4, 0);
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t255;
__storeI64($l4 + 2568, $l10);
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2560, $t256);
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2552, $t257);
do {
if (($addr = $l4 + 2576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t258 = \ord($__bloodpdfEngineM[$addr]);
$t259 = ($t258 < 2);
if ($t259) { break 1; }
F178::run(($l4 + 2576) & 0xFFFFFFFF);
} while (false);
F190::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 2552) & 0xFFFFFFFF);
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t260;
__storeI64($l4 + 2968, $l19);
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2960, $t261);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2952, $t262);
do {
$t263 = ($l10 < 1);
if ($t263) { break 1; }
F64::run(($l4 + 2552) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2496) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1233864);
$t264 = F195::run(($l4 + 2496) & 0xFFFFFFFF, 0.0);
$l15 = $t264;
do {
if (($addr = $l4 + 2496) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t265 = \ord($__bloodpdfEngineM[$addr]);
$t266 = ($t265 < 2);
if ($t266) { break 1; }
F178::run(($l4 + 2496) & 0xFFFFFFFF);
} while (false);
F208::run(($l4 + 120) & 0xFFFFFFFF, $l15);
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t267;
__storeI64($l4 + 2944, $l10);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2936, $t268);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2928, $t269);
F182::run(($l4 + 2440) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1245936);
$t270 = F195::run(($l4 + 2440) & 0xFFFFFFFF, 3.0);
$l15 = $t270;
do {
if (($addr = $l4 + 2440) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t271 = \ord($__bloodpdfEngineM[$addr]);
$t272 = ($t271 < 2);
if ($t272) { break 1; }
F178::run(($l4 + 2440) & 0xFFFFFFFF);
} while (false);
F208::run(($l4 + 96) & 0xFFFFFFFF, $l15);
__storeI64($l4 + 2896, 0);
__storeI64($l4 + 2888, 9);
__storeI32($l4 + 2884, 0);
__storeI32($l4 + 2880, 1090359);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t273;
__storeI64($l4 + 2920, $l20);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2912, $t274);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2904, $t275);
F208::run(($l4 + 72) & 0xFFFFFFFF, $l13);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t276;
__storeI64($l4 + 2432, $l26);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2424, $t277);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2416, $t278);
F191::run(($l4 + 2416) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
do {
$t279 = ($l26 < 1);
if ($t279) { break 1; }
F64::run(($l4 + 2416) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2880) & 0xFFFFFFFF, 1090275, 5, 2401986447);
F208::run(($l4 + 48) & 0xFFFFFFFF, $l12);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t280;
__storeI64($l4 + 2408, $l26);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2400, $t281);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2392, $t282);
F191::run(($l4 + 2392) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
do {
$t283 = ($l26 < 1);
if ($t283) { break 1; }
F64::run(($l4 + 2392) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2880) & 0xFFFFFFFF, 1090698, 9, 2401986447);
F208::run(($l4 + 24) & 0xFFFFFFFF, $l28);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t284;
__storeI64($l4 + 2384, $l26);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2376, $t285);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2368, $t286);
F191::run(($l4 + 2368) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
do {
$t287 = ($l26 < 1);
if ($t287) { break 1; }
F64::run(($l4 + 2368) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2880) & 0xFFFFFFFF, 1090385, 10, 2401986447);
F208::run($l4, $l22);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t288;
__storeI64($l4 + 2360, $l26);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2352, $t289);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2344, $t290);
F191::run(($l4 + 2344) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
do {
$t291 = ($l26 < 1);
if ($t291) { break 1; }
F64::run(($l4 + 2344) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2880) & 0xFFFFFFFF, 1090281, 6, 2401986447);
F191::run(($l4 + 2904) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
do {
$t292 = ($l20 < 1);
if ($t292) { break 1; }
F64::run(($l4 + 2904) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2880) & 0xFFFFFFFF, 1090600, 8, 2401986447);
F191::run(($l4 + 2976) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
do {
$t293 = ($l8 < 1);
if ($t293) { break 1; }
F64::run(($l4 + 2976) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2880) & 0xFFFFFFFF, 1090785, 10, 2401986447);
F191::run(($l4 + 2952) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
do {
$t294 = ($l19 < 1);
if ($t294) { break 1; }
F64::run(($l4 + 2952) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2880) & 0xFFFFFFFF, 1090609, 16, 2401986447);
F191::run(($l4 + 2928) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
do {
$t295 = ($l10 < 1);
if ($t295) { break 1; }
F64::run(($l4 + 2928) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2880) & 0xFFFFFFFF, 1068167, 3, 2401986447);
F187::run($l0, ($l4 + 2880) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t297 = ($t296 < 1);
if ($t297) { break 1; }
F64::run(($l4 + 2880) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 2288, 0);
F204::run($l0, ($l4 + 3080) & 0xFFFFFFFF, ($l27 * (0.5)) + ($l24 + $l13), ($l29 * (0.5)) + ($l25 + $l12), 1247160, ($l4 + 768) & 0xFFFFFFFF, ($l4 + 2288) & 0xFFFFFFFF, $l18, 1234968);
if (($addr = $l4 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t299 = ($t298 > 0);
if ($t299) { break 2; }
break 3;
} while (false);
F45::run(1200993223, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l4 + 3080) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 768) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t300 = \ord($__bloodpdfEngineM[$addr]);
$t301 = ($t300 < 2);
if ($t301) { break 1; }
F178::run(($l4 + 768) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t303 = (($t302 ^ \PHP_INT_MIN) < (16777217 ^ \PHP_INT_MIN));
if ($t303) { continue 3; }
} while (false);
$__bloodpdfEngineG0 = ($l4 + 3104) & 0xFFFFFFFF;
return;
} while (false);
F178::run(($l4 + 2232) & 0xFFFFFFFF);
continue 1;
}
}
}
