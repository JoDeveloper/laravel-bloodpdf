<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F177 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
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
$l15 = 0.0;
$l16 = 0.0;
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
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0;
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
$l48 = 0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 5824) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F182::run(($l2 + 2552) & 0xFFFFFFFF, $l1, 1246992);
F183::run(($l2 + 1520) & 0xFFFFFFFF, ($l2 + 2552) & 0xFFFFFFFF);
if (($addr = $l2 + 1528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l2 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
do {
if (($addr = $l2 + 2552) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 < 2);
if ($t3) { break 1; }
F178::run(($l2 + 2552) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 2496) & 0xFFFFFFFF, $l1, 1240312);
$l3 = (($l4 === 0)) ? 0 : $l3;
F183::run(($l2 + 1504) & 0xFFFFFFFF, ($l2 + 2496) & 0xFFFFFFFF);
if (($addr = $l2 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
if (($addr = $l2 + 1504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
do {
if (($addr = $l2 + 2496) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = ($t6 < 2);
if ($t7) { break 1; }
F178::run(($l2 + 2496) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 2896) & 0xFFFFFFFF, $l1, 1247760);
F182::run(($l2 + 2840) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1247208);
if (($addr = $l2 + 2840) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t8;
do {
do {
do {
do {
do {
do {
do {
$t9 = __ltu64(4095, ((\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1))));
if ($t9) { break 1; }
$l4 = (($l5 === 0)) ? 0 : $l4;
$t10 = __ltu64(4095, ((\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1))));
if ($t10) { break 1; }
$t11 = (($l1 & 255) !== 4);
if ($t11) { break 1; }
$t12 = F184::run(($l2 + 2840) & 0xFFFFFFFF);
$l6 = $t12;
$t13 = ($l6 === 0);
if ($t13) { break 2; }
__storeI64($l2 + 2832, 0);
__storeI64($l2 + 2824, 0);
__storeI64($l2 + 2816, 0);
__storeI64($l2 + 2808, 0);
__storeI64($l2 + 2800, 12);
__storeI32($l2 + 2796, 0);
__storeI32($l2 + 2792, 1090640);
F185::run(($l2 + 2792) & 0xFFFFFFFF, $l3);
F186::run(($l2 + 2792) & 0xFFFFFFFF, 1090385, 10, 2053508037);
F185::run(($l2 + 2792) & 0xFFFFFFFF, $l4);
F186::run(($l2 + 2792) & 0xFFFFFFFF, 1093871, 15, 2053508037);
F185::run(($l2 + 2792) & 0xFFFFFFFF, $l3);
F186::run(($l2 + 2792) & 0xFFFFFFFF, 1093912, 1, 2053508037);
F185::run(($l2 + 2792) & 0xFFFFFFFF, $l4);
F186::run(($l2 + 2792) & 0xFFFFFFFF, 1068285, 37, 2053508037);
F187::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 2792) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 < 1);
if ($t15) { break 1; }
F64::run(($l2 + 2792) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 2440) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1216936);
F188::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 2440) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 2440) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$t17 = ($t16 < 2);
if ($t17) { break 1; }
F178::run(($l2 + 2440) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 2384) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1234608);
F189::run(($l2 + 1480) & 0xFFFFFFFF, ($l2 + 2384) & 0xFFFFFFFF, 1051181, 0, 11, 0);
if (($addr = $l2 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t18;
if (($addr = $l2 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t19;
if (($addr = $l2 + 1484) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t20;
if (($addr = $l2 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t21;
do {
if (($addr = $l2 + 2384) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$t23 = ($t22 < 2);
if ($t23) { break 1; }
F178::run(($l2 + 2384) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 2772, $l8);
__storeI32($l2 + 2768, $l1);
__storeI64($l2 + 2784, $l5);
__storeI64($l2 + 2776, $l7);
do {
$l8 = (int)(($l5 < -6917529027641081856));
$t24 = ((($l8) ? (((($l5 >> 56) & 255)) & 31) : $l7) !== 11);
if ($t24) { break 1; }
$t25 = F21::run(($l8) ? (($l2 + 2768) & 0xFFFFFFFF) : $l1, 1051181, 11);
$t26 = ($t25 === 0);
if ($t26) { break 5; }
} while (false);
__storeI64($l2 + 2760, 0);
__storeI64($l2 + 2752, 13);
__storeI32($l2 + 2748, 0);
__storeI32($l2 + 2744, 1090626);
F185::run(($l2 + 2744) & 0xFFFFFFFF, $l3);
F186::run(($l2 + 2744) & 0xFFFFFFFF, 1090385, 10, 2053508037);
F185::run(($l2 + 2744) & 0xFFFFFFFF, $l4);
F186::run(($l2 + 2744) & 0xFFFFFFFF, 1090600, 8, 2053508037);
F190::run(($l2 + 1456) & 0xFFFFFFFF, ($l2 + 2768) & 0xFFFFFFFF);
if (($addr = $l2 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2376, $t27);
if (($addr = $l2 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2368, $t28);
if (($addr = $l2 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2360, $t29);
do {
if (($addr = $l2 + 2784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t31 = ($t30 < 1);
if ($t31) { break 1; }
F64::run(($l2 + 2768) & 0xFFFFFFFF);
} while (false);
F191::run(($l2 + 2360) & 0xFFFFFFFF, ($l2 + 2744) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 2376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 < 1);
if ($t33) { break 1; }
F64::run(($l2 + 2360) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 2744) & 0xFFFFFFFF, 1068167, 3, 2053508037);
F187::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 2744) & 0xFFFFFFFF);
if (($addr = $l2 + 2760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t35 = ($t34 < 1);
if ($t35) { break 6; }
$l1 = ($l2 + 2744) & 0xFFFFFFFF;
break 5;
} while (false);
$t36 = (($l1 & 255) < 2);
if ($t36) { break 2; }
} while (false);
F178::run(($l2 + 2840) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 2896) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
$t38 = ($t37 < 2);
if ($t38) { break 1; }
F178::run(($l2 + 2896) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 4;
} while (false);
$t39 = ($l5 < 1);
if ($t39) { break 2; }
$l1 = ($l2 + 2768) & 0xFFFFFFFF;
} while (false);
F64::run($l1);
} while (false);
F182::run(($l2 + 2304) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1216744);
F192::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 2304) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 2304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
$t41 = ($t40 < 2);
if ($t41) { break 1; }
F178::run(($l2 + 2304) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 2248) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1246272);
F182::run(($l2 + 2192) & 0xFFFFFFFF, ($l2 + 2248) & 0xFFFFFFFF, 1246128);
do {
if (($addr = $l2 + 2248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
$t43 = ($t42 < 2);
if ($t43) { break 1; }
F178::run(($l2 + 2248) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
F189::run(($l2 + 1432) & 0xFFFFFFFF, ($l2 + 2192) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t44;
__storeI64($l2 + 1624, $l5);
if (($addr = $l2 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t45;
__storeI64($l2 + 1616, $l7);
if (($addr = $l2 + 1436) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 1612, $t46);
if (($addr = $l2 + 1432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t47;
__storeI32($l2 + 1608, $l8);
do {
if (($addr = $l2 + 2192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
$t49 = ($t48 < 2);
if ($t49) { break 1; }
F178::run(($l2 + 2192) & 0xFFFFFFFF);
} while (false);
do {
$l9 = (int)(($l5 < -6917529027641081856));
$t50 = ((($l9) ? (((($l5 >> 56) & 255)) & 31) : $l7) !== 5);
if ($t50) { break 1; }
$t51 = F21::run(($l9) ? (($l2 + 1608) & 0xFFFFFFFF) : $l8, 1057551, 5);
$l1 = (int)(($t51 === 0));
} while (false);
do {
$t52 = ($l5 < 1);
if ($t52) { break 1; }
F64::run(($l2 + 1608) & 0xFFFFFFFF);
} while (false);
$l10 = 0;
do {
$t53 = ($l1 === 0);
if ($t53) { break 1; }
F182::run(($l2 + 2136) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1246008);
F182::run(($l2 + 2080) & 0xFFFFFFFF, ($l2 + 2136) & 0xFFFFFFFF, 1246128);
do {
if (($addr = $l2 + 2136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
$t55 = ($t54 < 2);
if ($t55) { break 1; }
F178::run(($l2 + 2136) & 0xFFFFFFFF);
} while (false);
$l10 = 0;
F189::run(($l2 + 1408) & 0xFFFFFFFF, ($l2 + 2080) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t56;
__storeI64($l2 + 1600, $l5);
if (($addr = $l2 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t57;
__storeI64($l2 + 1592, $l7);
if (($addr = $l2 + 1412) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 1588, $t58);
if (($addr = $l2 + 1408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t59;
__storeI32($l2 + 1584, $l1);
do {
if (($addr = $l2 + 2080) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t60 = \ord($__bloodpdfEngineM[$addr]);
$t61 = ($t60 < 2);
if ($t61) { break 1; }
F178::run(($l2 + 2080) & 0xFFFFFFFF);
} while (false);
do {
$l8 = (int)(($l5 < -6917529027641081856));
$t62 = ((($l8) ? (((($l5 >> 56) & 255)) & 31) : $l7) !== 5);
if ($t62) { break 1; }
$t63 = F21::run(($l8) ? (($l2 + 1584) & 0xFFFFFFFF) : $l1, 1057551, 5);
$l10 = (int)(($t63 === 0));
} while (false);
$t64 = ($l5 < 1);
if ($t64) { break 1; }
F64::run(($l2 + 1584) & 0xFFFFFFFF);
} while (false);
$l11 = __u64tof($l4);
$l12 = __u64tof($l3);
$l4 = 0;
$l13 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t65 = ($l6 === $l4);
if ($t65) { break 1; }
F193::run(($l2 + 2688) & 0xFFFFFFFF, ($l2 + 2840) & 0xFFFFFFFF, $l4);
F182::run(($l2 + 3784) & 0xFFFFFFFF, ($l2 + 2688) & 0xFFFFFFFF, 1246128);
do {
if (($addr = $l2 + 2688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t66 = \ord($__bloodpdfEngineM[$addr]);
$t67 = ($t66 < 2);
if ($t67) { break 1; }
F178::run(($l2 + 2688) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 2024) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 56);
F189::run(($l2 + 1384) & 0xFFFFFFFF, ($l2 + 2024) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 1400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t68;
if (($addr = $l2 + 1392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t69;
if (($addr = $l2 + 1388) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t70;
if (($addr = $l2 + 1384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t71;
do {
if (($addr = $l2 + 2024) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t72 = \ord($__bloodpdfEngineM[$addr]);
$t73 = ($t72 < 2);
if ($t73) { break 1; }
F178::run(($l2 + 2024) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 2668, $l8);
__storeI32($l2 + 2664, $l1);
__storeI64($l2 + 2680, $l3);
__storeI64($l2 + 2672, $l5);
$l9 = 1;
$l8 = (int)(($l3 < -6917529027641081856));
$l5 = __add64((($l8) ? (((($l3 >> 56) & 255)) & 31) : $l5), -3);
$t74 = ((6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t74) { break 2; }
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t75 = ($l5 & 0xFFFFFFFF);
if ($t75 === 0) { break 8; } elseif ($t75 === 1) { break 2; } elseif ($t75 === 2) { break 6; } elseif ($t75 === 3) { break 4; } elseif ($t75 === 4) { break 1; } elseif ($t75 === 5) { break 11; } elseif ($t75 === 6) { break 3; } else { break 8; }
} while (false);
$t76 = F21::run(($l8) ? (($l2 + 2664) & 0xFFFFFFFF) : $l1, 1053518, 7);
$t77 = ($t76 === 0);
if ($t77) { break 4; }
break 10;
} while (false);
$t78 = __loadI32((($l8) ? (($l2 + 2664) & 0xFFFFFFFF) : $l1));
$t79 = ($t78 !== 1701734764);
if ($t79) { break 9; }
break 10;
} while (false);
$t80 = F21::run(($l8) ? (($l2 + 2664) & 0xFFFFFFFF) : $l1, 1060178, 9);
$t81 = ($t80 === 0);
if ($t81) { break 4; }
break 8;
} while (false);
$l1 = ($l8) ? (($l2 + 2664) & 0xFFFFFFFF) : $l1;
$t82 = F21::run($l1, 1058549, 6);
$t83 = $t82;
if ($t83) { break 5; }
} while (false);
$l10 = 1;
$l14 = 1;
$t84 = ($l3 >= 1);
if ($t84) { break 8; }
break 9;
} while (false);
$t85 = F21::run(($l8) ? (($l2 + 2664) & 0xFFFFFFFF) : $l1, 1054010, 5);
$t86 = $t85;
if ($t86) { break 5; }
} while (false);
$l13 = 1;
$t87 = ($l3 >= 1);
if ($t87) { break 6; }
break 7;
} while (false);
$l1 = ($l8) ? (($l2 + 2664) & 0xFFFFFFFF) : $l1;
$t88 = F21::run($l1, 1054016, 3);
$t89 = ($t88 === 0);
if ($t89) { break 4; }
$t90 = F21::run($l1, 1058798, 3);
$l9 = (int)(($t90 !== 0));
break 3;
} while (false);
$t91 = F21::run($l1, 1055157, 6);
$t92 = $t91;
if ($t92) { break 2; }
$t93 = ($l3 < 1);
if ($t93) { break 5; }
break 4;
} while (false);
do {
do {
do {
do {
do {
do {
$t94 = (($l14 & 1) === 0);
if ($t94) { break 1; }
F182::run(($l2 + 1968) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1234536);
do {
if (($addr = $l2 + 1968) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t95 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t95;
$t96 = ($l1 < 2);
if ($t96) { break 1; }
F178::run(($l2 + 1968) & 0xFFFFFFFF);
$t97 = ($l1 !== 4);
if ($t97) { break 1; }
F194::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, $l12, $l11);
break 5;
} while (false);
$t98 = (($l10 & 1) === 0);
if ($t98) { break 2; }
F182::run(($l2 + 4184) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1246272);
F182::run(($l2 + 4128) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1246008);
F182::run(($l2 + 4072) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1247208);
$l8 = 0;
$l15 = 10.0;
$l5 = 0;
$t99 = F184::run(($l2 + 4072) & 0xFFFFFFFF);
$l6 = $t99;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t100 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t100) { break 2; }
F193::run(($l2 + 4016) & 0xFFFFFFFF, ($l2 + 4072) & 0xFFFFFFFF, $l5);
F182::run(($l2 + 3960) & 0xFFFFFFFF, ($l2 + 4016) & 0xFFFFFFFF, 1247472);
F182::run(($l2 + 3784) & 0xFFFFFFFF, ($l2 + 4016) & 0xFFFFFFFF, 1245816);
do {
if (($addr = $l2 + 4016) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t101 = \ord($__bloodpdfEngineM[$addr]);
$t102 = ($t101 < 2);
if ($t102) { break 1; }
F178::run(($l2 + 4016) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 3648) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 56);
$t103 = F195::run(($l2 + 3648) & 0xFFFFFFFF, 6.0);
$l20 = $t103;
do {
if (($addr = $l2 + 3648) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t104 = \ord($__bloodpdfEngineM[$addr]);
$t105 = ($t104 < 2);
if ($t105) { break 1; }
F178::run(($l2 + 3648) & 0xFFFFFFFF);
} while (false);
$l3 = 0;
$t106 = F184::run(($l2 + 3960) & 0xFFFFFFFF);
$l4 = $t106;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t107 = ($l4 === $l3);
if ($t107) { break 1; }
F193::run(($l2 + 3904) & 0xFFFFFFFF, ($l2 + 3960) & 0xFFFFFFFF, $l3);
if (($addr = $l2 + 3904) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t108 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t108;
$t109 = ($l1 === 5);
if ($t109) { break 2; }
$t110 = ($l1 < 2);
if ($t110) { break 3; }
F178::run(($l2 + 3904) & 0xFFFFFFFF);
break 3;
} while (false);
do {
if (($addr = $l2 + 3960) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t111 = \ord($__bloodpdfEngineM[$addr]);
$t112 = ($t111 < 2);
if ($t112) { break 1; }
F178::run(($l2 + 3960) & 0xFFFFFFFF);
} while (false);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 4;
} while (false);
F182::run(($l2 + 3592) & 0xFFFFFFFF, ($l2 + 3904) & 0xFFFFFFFF, 1243920);
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l2 + 3592) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t113 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t113;
$t114 = ($l1 < 2);
if ($t114) { break 1; }
F178::run(($l2 + 3592) & 0xFFFFFFFF);
break 2;
} while (false);
$t115 = ($l1 === 0);
if ($t115) { break 2; }
} while (false);
F182::run(($l2 + 3536) & 0xFFFFFFFF, ($l2 + 3904) & 0xFFFFFFFF, 1243992);
if (($addr = $l2 + 3536) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t116 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t116;
$t117 = ($l1 < 2);
if ($t117) { break 2; }
F178::run(($l2 + 3536) & 0xFFFFFFFF);
break 3;
} while (false);
F178::run(($l2 + 3904) & 0xFFFFFFFF);
break 5;
} while (false);
$t118 = ($l1 === 0);
if ($t118) { break 2; }
} while (false);
F182::run(($l2 + 3480) & 0xFFFFFFFF, ($l2 + 3904) & 0xFFFFFFFF, 1243920);
$t119 = F195::run(($l2 + 3480) & 0xFFFFFFFF, 0.0);
$l21 = $t119;
do {
if (($addr = $l2 + 3480) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t120 = \ord($__bloodpdfEngineM[$addr]);
$t121 = ($t120 < 2);
if ($t121) { break 1; }
F178::run(($l2 + 3480) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 3424) & 0xFFFFFFFF, ($l2 + 3904) & 0xFFFFFFFF, 1243992);
$t122 = F195::run(($l2 + 3424) & 0xFFFFFFFF, 0.0);
$l22 = $t122;
do {
if (($addr = $l2 + 3424) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t123 = \ord($__bloodpdfEngineM[$addr]);
$t124 = ($t123 < 2);
if ($t124) { break 1; }
F178::run(($l2 + 3424) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 3784) & 0xFFFFFFFF, ($l2 + 3904) & 0xFFFFFFFF, 1233768);
F182::run(($l2 + 5744) & 0xFFFFFFFF, ($l2 + 3904) & 0xFFFFFFFF, 1245816);
F178::run(($l2 + 3904) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l2 + 3368) & 0xFFFFFFFF, ($l2 + 5744) & 0xFFFFFFFF, 56);
$t125 = F195::run(($l2 + 3368) & 0xFFFFFFFF, $l20);
$l23 = $t125;
do {
if (($addr = $l2 + 3368) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t126 = \ord($__bloodpdfEngineM[$addr]);
$t127 = ($t126 < 2);
if ($t127) { break 1; }
F178::run(($l2 + 3368) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 3312) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 56);
$t128 = F195::run(($l2 + 3312) & 0xFFFFFFFF, $l23 * (0.5));
$l23 = $t128;
do {
if (($addr = $l2 + 3312) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t129 = \ord($__bloodpdfEngineM[$addr]);
$t130 = ($t129 < 2);
if ($t130) { break 1; }
F178::run(($l2 + 3312) & 0xFFFFFFFF);
} while (false);
$t131 = F196::run($l15, $l23 + (2.0));
$l15 = $t131;
$t132 = $l8 & 1;
if ($t132) { break 2; }
$l8 = 1;
$l16 = $l22;
$l17 = $l22;
$l18 = $l21;
$l19 = $l21;
break 3;
} while (false);
F178::run(($l2 + 3904) & 0xFFFFFFFF);
break 2;
} while (false);
$t133 = F197::run($l19, $l21);
$l19 = $t133;
$t134 = F196::run($l18, $l21);
$l18 = $t134;
$t135 = F197::run($l17, $l22);
$l17 = $t135;
$t136 = F196::run($l16, $l22);
$l16 = $t136;
$l8 = 1;
} while (false);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
break;
}
} while (false);
do {
$t137 = $l8 & 1;
if ($t137) { break 1; }
do {
if (($addr = $l2 + 4072) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t138 = \ord($__bloodpdfEngineM[$addr]);
$t139 = ($t138 < 2);
if ($t139) { break 1; }
F178::run(($l2 + 4072) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 4128) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t140 = \ord($__bloodpdfEngineM[$addr]);
$t141 = ($t140 < 2);
if ($t141) { break 1; }
F178::run(($l2 + 4128) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 4184) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t142 = \ord($__bloodpdfEngineM[$addr]);
$t143 = ($t142 < 2);
if ($t143) { break 5; }
$l1 = ($l2 + 4184) & 0xFFFFFFFF;
break 4;
} while (false);
F198::run(($l2 + 1360) & 0xFFFFFFFF, ($l2 + 4184) & 0xFFFFFFFF, $l19, $l18);
if (($addr = $l2 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t144;
if (($addr = $l2 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t145;
if (($addr = $l2 + 1360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t146;
F198::run(($l2 + 1336) & 0xFFFFFFFF, ($l2 + 4128) & 0xFFFFFFFF, $l17, $l16);
if (($addr = $l2 + 1352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t147;
if (($addr = $l2 + 1344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t148;
if (($addr = $l2 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t149;
F199::run(($l2 + 3872) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, $l12, $l11);
F182::run(($l2 + 3256) & 0xFFFFFFFF, ($l2 + 4128) & 0xFFFFFFFF, 1248216);
do {
if (($addr = $l2 + 3256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t150 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t150;
$t151 = ($l1 < 2);
if ($t151) { break 1; }
F178::run(($l2 + 3256) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 3200) & 0xFFFFFFFF, ($l2 + 4184) & 0xFFFFFFFF, 1248216);
$l21 = ($l1) ? (60.0) : (42.0);
do {
if (($addr = $l2 + 3200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t152 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t152;
$t153 = ($l1 < 2);
if ($t153) { break 1; }
F178::run(($l2 + 3200) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 3880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t154;
if (($addr = $l2 + 3888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t156 = F196::run($l21, $l15);
if (($addr = $l2 + 3872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t157;
$l19 = $t156 + $l21;
$t158 = F196::run($l15, 22.0);
$t159 = F196::run(1.0, ($t155 - ($l19 - $l21)) - $t158);
$l25 = $t159;
if (($addr = $l2 + 3896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t161 = F196::run(($l1) ? (48.0) : (32.0), $l15);
$t162 = F196::run(1.0, ($t160 - $l15) - $t161);
$l26 = $t162;
F182::run(($l2 + 3144) & 0xFFFFFFFF, ($l2 + 4184) & 0xFFFFFFFF, 1245336);
if (($addr = $l2 + 3144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t163 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t163;
$l8 = (int)(($l1 === 1));
if (($addr = $l2 + 3152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t164 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t164;
do {
$t165 = ($l1 < 2);
if ($t165) { break 1; }
F178::run(($l2 + 3144) & 0xFFFFFFFF);
} while (false);
$l27 = $l15 + $l22;
$l1 = $l8 & $l9;
F182::run(($l2 + 3088) & 0xFFFFFFFF, ($l2 + 4128) & 0xFFFFFFFF, 1245336);
if (($addr = $l2 + 3088) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t166 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t166;
if (($addr = $l2 + 3096) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t167 = \ord($__bloodpdfEngineM[$addr]);
$l9 = ((int)(($l8 === 1))) & $t167;
do {
$t168 = ($l8 < 2);
if ($t168) { break 1; }
F178::run(($l2 + 3088) & 0xFFFFFFFF);
} while (false);
__storeI328($l2 + 3865, $l9);
__storeI328($l2 + 3864, $l1);
__storeF64($l2 + 3856, $l24);
__storeF64($l2 + 3848, $l20);
__storeF64($l2 + 3840, $l17);
__storeF64($l2 + 3832, $l16);
__storeF64($l2 + 3824, $l18);
__storeF64($l2 + 3816, $l23);
__storeF64($l2 + 3808, $l26);
__storeF64($l2 + 3800, $l25);
__storeF64($l2 + 3792, $l27);
__storeF64($l2 + 3784, $l19);
F182::run(($l2 + 3728) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1245480);
F182::run(($l2 + 5744) & 0xFFFFFFFF, ($l2 + 4184) & 0xFFFFFFFF, 1247376);
F182::run(($l2 + 5688) & 0xFFFFFFFF, ($l2 + 4128) & 0xFFFFFFFF, 1247376);
F182::run(($l2 + 5448) & 0xFFFFFFFF, ($l2 + 4184) & 0xFFFFFFFF, 1246248);
if (($addr = $l2 + 5456) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t169 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 5448) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t170 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t170;
$l8 = (($l1 === 1)) ? $t169 : 2;
$l8 = ((int)((($l8 & 255) === 2))) | $l8;
do {
$t171 = ($l1 < 2);
if ($t171) { break 1; }
F178::run(($l2 + 5448) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
do {
$t172 = (($l8 & 1) === 0);
if ($t172) { break 1; }
F182::run(($l2 + 5392) & 0xFFFFFFFF, ($l2 + 5744) & 0xFFFFFFFF, 1246248);
if (($addr = $l2 + 5400) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t173 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 5392) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t174 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t174;
$l1 = (($l8 === 1)) ? $t173 : 2;
$l1 = ((int)((($l1 & 255) === 2))) | $l1;
$t175 = ($l8 < 2);
if ($t175) { break 1; }
F178::run(($l2 + 5392) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 5336) & 0xFFFFFFFF, ($l2 + 4128) & 0xFFFFFFFF, 1246248);
if (($addr = $l2 + 5344) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t176 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 5336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t177 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t177;
$l9 = (($l8 === 1)) ? $t176 : 2;
$l9 = ((int)((($l9 & 255) === 2))) | $l9;
do {
$t178 = ($l8 < 2);
if ($t178) { break 1; }
F178::run(($l2 + 5336) & 0xFFFFFFFF);
} while (false);
$l8 = 0;
do {
$t179 = (($l9 & 1) === 0);
if ($t179) { break 1; }
F182::run(($l2 + 5208) & 0xFFFFFFFF, ($l2 + 5688) & 0xFFFFFFFF, 1246248);
if (($addr = $l2 + 5216) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t180 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 5208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t181 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t181;
$l8 = (($l9 === 1)) ? $t180 : 2;
$l8 = ((int)((($l8 & 255) === 2))) | $l8;
$t182 = ($l9 < 2);
if ($t182) { break 1; }
F178::run(($l2 + 5208) & 0xFFFFFFFF);
} while (false);
$l15 = $l27 + $l26;
$l28 = $l18 + ($l20 * (1.0E-7));
$l3 = 0;
$l1 = $l1 & 1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t183 = ($l3 === 512);
if ($t183) { break 2; }
do {
$l21 = $l23 + ($l20 * (__u64tof($l3)));
$t184 = (((int)(($l21 > $l28))) === 0);
if ($t184) { break 1; }
if (($addr = $l2 + 5744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t185 = \ord($__bloodpdfEngineM[$addr]);
$t186 = ($t185 >= 2);
if ($t186) { break 4; }
break 5;
} while (false);
$t187 = F200::run(($l2 + 3784) & 0xFFFFFFFF, $l21);
$l22 = $t187;
do {
$t188 = ($l1 === 0);
if ($t188) { break 1; }
F182::run(($l2 + 5152) & 0xFFFFFFFF, ($l2 + 5744) & 0xFFFFFFFF, 1246344);
F201::run(($l2 + 2816) & 0xFFFFFFFF, $l22, $l27, $l22, $l15, ($l2 + 5152) & 0xFFFFFFFF, 1246224);
if (($addr = $l2 + 5152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t189 = \ord($__bloodpdfEngineM[$addr]);
$t190 = ($t189 < 2);
if ($t190) { break 1; }
F178::run(($l2 + 5152) & 0xFFFFFFFF);
} while (false);
F202::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 4184) & 0xFFFFFFFF, ($l2 + 3728) & 0xFFFFFFFF, $l21, $l22, $l15, 1);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
if (($addr = $l2 + 5744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t191 = \ord($__bloodpdfEngineM[$addr]);
$t192 = ($t191 < 2);
if ($t192) { break 2; }
} while (false);
F178::run(($l2 + 5744) & 0xFFFFFFFF);
} while (false);
$l28 = $l19 + $l25;
$l20 = $l17 + ($l24 * (1.0E-7));
$l3 = 0;
$l1 = $l8 & 1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t193 = ($l3 === 512);
if ($t193) { break 2; }
do {
$l21 = $l16 + ($l24 * (__u64tof($l3)));
$t194 = (((int)(($l21 > $l20))) === 0);
if ($t194) { break 1; }
if (($addr = $l2 + 5688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t195 = \ord($__bloodpdfEngineM[$addr]);
$t196 = ($t195 >= 2);
if ($t196) { break 4; }
break 5;
} while (false);
$t197 = F203::run(($l2 + 3784) & 0xFFFFFFFF, $l21);
$l22 = $t197;
do {
$t198 = ($l1 === 0);
if ($t198) { break 1; }
F182::run(($l2 + 5096) & 0xFFFFFFFF, ($l2 + 5688) & 0xFFFFFFFF, 1246344);
F201::run(($l2 + 2816) & 0xFFFFFFFF, $l19, $l22, $l28, $l22, ($l2 + 5096) & 0xFFFFFFFF, 1246224);
if (($addr = $l2 + 5096) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t199 = \ord($__bloodpdfEngineM[$addr]);
$t200 = ($t199 < 2);
if ($t200) { break 1; }
F178::run(($l2 + 5096) & 0xFFFFFFFF);
} while (false);
F202::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 4128) & 0xFFFFFFFF, ($l2 + 3728) & 0xFFFFFFFF, $l21, $l19, $l22, 0);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
if (($addr = $l2 + 5688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t201 = \ord($__bloodpdfEngineM[$addr]);
$t202 = ($t201 < 2);
if ($t202) { break 2; }
} while (false);
F178::run(($l2 + 5688) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 5632) & 0xFFFFFFFF, ($l2 + 4184) & 0xFFFFFFFF, 1245984);
F182::run(($l2 + 5576) & 0xFFFFFFFF, ($l2 + 4128) & 0xFFFFFFFF, 1245984);
F182::run(($l2 + 5040) & 0xFFFFFFFF, ($l2 + 4184) & 0xFFFFFFFF, 1246248);
if (($addr = $l2 + 5048) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t203 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 5040) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t204 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t204;
$l8 = (($l1 === 1)) ? $t203 : 2;
$l8 = ((int)((($l8 & 255) === 2))) | $l8;
do {
$t205 = ($l1 < 2);
if ($t205) { break 1; }
F178::run(($l2 + 5040) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t206 = (($l8 & 1) === 0);
if ($t206) { break 1; }
F182::run(($l2 + 4984) & 0xFFFFFFFF, ($l2 + 5632) & 0xFFFFFFFF, 1246248);
if (($addr = $l2 + 4992) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t207 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 4984) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t208 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t208;
$l8 = (($l1 === 1)) ? $t207 : 2;
$l8 = ((int)((($l8 & 255) === 2))) | $l8;
do {
$t209 = ($l1 < 2);
if ($t209) { break 1; }
F178::run(($l2 + 4984) & 0xFFFFFFFF);
} while (false);
$t210 = (($l8 & 1) === 0);
if ($t210) { break 2; }
F182::run(($l2 + 4928) & 0xFFFFFFFF, ($l2 + 5632) & 0xFFFFFFFF, 1246344);
do {
if (($addr = $l2 + 5632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t211 = \ord($__bloodpdfEngineM[$addr]);
$t212 = ($t211 < 2);
if ($t212) { break 1; }
F178::run(($l2 + 5632) & 0xFFFFFFFF);
} while (false);
F201::run(($l2 + 2816) & 0xFFFFFFFF, $l19, $l15, $l28, $l15, ($l2 + 4928) & 0xFFFFFFFF, 1244736);
if (($addr = $l2 + 4928) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t213 = \ord($__bloodpdfEngineM[$addr]);
$t214 = ($t213 < 2);
if ($t214) { break 4; }
$l1 = ($l2 + 4928) & 0xFFFFFFFF;
break 3;
} while (false);
if (($addr = $l2 + 5632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t215 = \ord($__bloodpdfEngineM[$addr]);
$t216 = ($t215 < 2);
if ($t216) { break 3; }
$l1 = ($l2 + 5632) & 0xFFFFFFFF;
break 2;
} while (false);
if (($addr = $l2 + 5632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t217 = \ord($__bloodpdfEngineM[$addr]);
$t218 = ($t217 < 2);
if ($t218) { break 2; }
$l1 = ($l2 + 5632) & 0xFFFFFFFF;
} while (false);
F178::run($l1);
} while (false);
F182::run(($l2 + 4872) & 0xFFFFFFFF, ($l2 + 4128) & 0xFFFFFFFF, 1246248);
if (($addr = $l2 + 4880) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t219 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 4872) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t220 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t220;
$l8 = (($l1 === 1)) ? $t219 : 2;
$l8 = ((int)((($l8 & 255) === 2))) | $l8;
do {
$t221 = ($l1 < 2);
if ($t221) { break 1; }
F178::run(($l2 + 4872) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t222 = (($l8 & 1) === 0);
if ($t222) { break 1; }
F182::run(($l2 + 4816) & 0xFFFFFFFF, ($l2 + 5576) & 0xFFFFFFFF, 1246248);
if (($addr = $l2 + 4824) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t223 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 4816) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t224 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t224;
$l8 = (($l1 === 1)) ? $t223 : 2;
$l8 = ((int)((($l8 & 255) === 2))) | $l8;
do {
$t225 = ($l1 < 2);
if ($t225) { break 1; }
F178::run(($l2 + 4816) & 0xFFFFFFFF);
} while (false);
$t226 = (($l8 & 1) === 0);
if ($t226) { break 2; }
F182::run(($l2 + 4520) & 0xFFFFFFFF, ($l2 + 5576) & 0xFFFFFFFF, 1246344);
do {
if (($addr = $l2 + 5576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t227 = \ord($__bloodpdfEngineM[$addr]);
$t228 = ($t227 < 2);
if ($t228) { break 1; }
F178::run(($l2 + 5576) & 0xFFFFFFFF);
} while (false);
F201::run(($l2 + 2816) & 0xFFFFFFFF, $l19, $l27, $l19, $l15, ($l2 + 4520) & 0xFFFFFFFF, 1244736);
if (($addr = $l2 + 4520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t229 = \ord($__bloodpdfEngineM[$addr]);
$t230 = ($t229 < 2);
if ($t230) { break 4; }
$l1 = ($l2 + 4520) & 0xFFFFFFFF;
break 3;
} while (false);
if (($addr = $l2 + 5576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t231 = \ord($__bloodpdfEngineM[$addr]);
$t232 = ($t231 < 2);
if ($t232) { break 3; }
$l1 = ($l2 + 5576) & 0xFFFFFFFF;
break 2;
} while (false);
if (($addr = $l2 + 5576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t233 = \ord($__bloodpdfEngineM[$addr]);
$t234 = ($t233 < 2);
if ($t234) { break 2; }
$l1 = ($l2 + 5576) & 0xFFFFFFFF;
} while (false);
F178::run($l1);
} while (false);
F182::run(($l2 + 4464) & 0xFFFFFFFF, ($l2 + 4184) & 0xFFFFFFFF, 1248216);
F189::run(($l2 + 1312) & 0xFFFFFFFF, ($l2 + 4464) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 1328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t235;
__storeI64($l2 + 2992, $l3);
if (($addr = $l2 + 1320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2984, $t236);
if (($addr = $l2 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2976, $t237);
do {
if (($addr = $l2 + 4464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t238 = \ord($__bloodpdfEngineM[$addr]);
$t239 = ($t238 < 2);
if ($t239) { break 1; }
F178::run(($l2 + 4464) & 0xFFFFFFFF);
} while (false);
__storeI328($l2 + 4408, 0);
F204::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 2976) & 0xFFFFFFFF, $l19 + ($l25 * (0.5)), $l15 + (34.0), 1247160, ($l2 + 3728) & 0xFFFFFFFF, ($l2 + 4408) & 0xFFFFFFFF, 12.0, 1246608);
do {
$t240 = ($l3 < 1);
if ($t240) { break 1; }
F64::run(($l2 + 2976) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l2 + 3032) & 0xFFFFFFFF, 0, 48);
F205::run(($l2 + 4352) & 0xFFFFFFFF);
F206::run(($l2 + 3032) & 0xFFFFFFFF, 1246056, ($l2 + 4352) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 4352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t241 = \ord($__bloodpdfEngineM[$addr]);
$t242 = ($t241 < 2);
if ($t242) { break 1; }
F178::run(($l2 + 4352) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 4296) & 0xFFFFFFFF, ($l2 + 4128) & 0xFFFFFFFF, 1248216);
F189::run(($l2 + 1288) & 0xFFFFFFFF, ($l2 + 4296) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t243;
__storeI64($l2 + 5816, $l3);
if (($addr = $l2 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 5808, $t244);
if (($addr = $l2 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 5800, $t245);
do {
if (($addr = $l2 + 4296) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t246 = \ord($__bloodpdfEngineM[$addr]);
$t247 = ($t246 < 2);
if ($t247) { break 1; }
F178::run(($l2 + 4296) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 3048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4264, $t248);
if (($addr = $l2 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4256, $t249);
if (($addr = $l2 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4248, $t250);
if (($addr = $l2 + 3056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4272, $t251);
if (($addr = $l2 + 3064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4280, $t252);
if (($addr = $l2 + 3072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4288, $t253);
__storeI328($l2 + 4240, 5);
F204::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 5800) & 0xFFFFFFFF, 11.0, $l27 + ($l26 * (0.5)), 1247160, ($l2 + 4240) & 0xFFFFFFFF, ($l2 + 3728) & 0xFFFFFFFF, 12.0, 1246608);
do {
$t254 = ($l3 < 1);
if ($t254) { break 1; }
F64::run(($l2 + 5800) & 0xFFFFFFFF);
} while (false);
F178::run(($l2 + 4240) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 3728) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t255 = \ord($__bloodpdfEngineM[$addr]);
$t256 = ($t255 < 2);
if ($t256) { break 1; }
F178::run(($l2 + 3728) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 4128) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t257 = \ord($__bloodpdfEngineM[$addr]);
$t258 = ($t257 < 2);
if ($t258) { break 1; }
F178::run(($l2 + 4128) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 4184) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t259 = \ord($__bloodpdfEngineM[$addr]);
$t260 = ($t259 < 2);
if ($t260) { break 1; }
F178::run(($l2 + 4184) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 3032) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1244712);
F192::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 3032) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 3032) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t261 = \ord($__bloodpdfEngineM[$addr]);
$t262 = ($t261 < 2);
if ($t262) { break 1; }
F178::run(($l2 + 3032) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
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
do {
do {
$t263 = F184::run(($l2 + 4072) & 0xFFFFFFFF);
$t264 = !(($l6 ^ \PHP_INT_MIN) < ($t263 ^ \PHP_INT_MIN));
if ($t264) { break 1; }
F193::run(($l2 + 4240) & 0xFFFFFFFF, ($l2 + 4072) & 0xFFFFFFFF, $l6);
F182::run(($l2 + 2976) & 0xFFFFFFFF, ($l2 + 4240) & 0xFFFFFFFF, 1246128);
F189::run(($l2 + 312) & 0xFFFFFFFF, ($l2 + 2976) & 0xFFFFFFFF, 1053518, 0, 7, 0);
if (($addr = $l2 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t265;
if (($addr = $l2 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t266;
if (($addr = $l2 + 316) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t267;
if (($addr = $l2 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t268;
do {
if (($addr = $l2 + 2976) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t269 = \ord($__bloodpdfEngineM[$addr]);
$t270 = ($t269 < 2);
if ($t270) { break 1; }
F178::run(($l2 + 2976) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 3708, $l8);
__storeI32($l2 + 3704, $l1);
__storeI64($l2 + 3720, $l3);
__storeI64($l2 + 3712, $l4);
$l8 = 0;
$l9 = (int)(($l3 < -6917529027641081856));
$l4 = __add64((($l9) ? (((($l3 >> 56) & 255)) & 31) : $l4), -4);
$t271 = ((3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t271) { break 6; }
$t272 = ($l4 & 0xFFFFFFFF);
if ($t272 === 0) { break 5; } elseif ($t272 === 1) { break 6; } elseif ($t272 === 2) { break 3; } elseif ($t272 === 3) { break 2; } else { break 5; }
} while (false);
if (($addr = $l2 + 4072) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t273 = \ord($__bloodpdfEngineM[$addr]);
$t274 = ($t273 < 2);
if ($t274) { break 14; }
$l1 = ($l2 + 4072) & 0xFFFFFFFF;
break 13;
} while (false);
$t275 = F21::run(($l9) ? (($l2 + 3704) & 0xFFFFFFFF) : $l1, 1053518, 7);
$t276 = $t275;
if ($t276) { break 4; }
$t277 = ($l3 >= 1);
if ($t277) { break 2; }
break 5;
} while (false);
$t278 = F21::run(($l9) ? (($l2 + 3704) & 0xFFFFFFFF) : $l1, 1058549, 6);
$t279 = $t278;
if ($t279) { break 3; }
$t280 = ($l3 < 1);
if ($t280) { break 4; }
} while (false);
F64::run(($l2 + 3704) & 0xFFFFFFFF);
break 3;
} while (false);
$t281 = __loadI32((($l9) ? (($l2 + 3704) & 0xFFFFFFFF) : $l1));
$l8 = (int)(($t281 === 1701734764));
} while (false);
do {
$t282 = ($l3 < 1);
if ($t282) { break 1; }
F64::run(($l2 + 3704) & 0xFFFFFFFF);
} while (false);
$t283 = ($l8 === 0);
if ($t283) { break 2; }
} while (false);
F207::run(($l2 + 288) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, $l6);
if (($addr = $l2 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t284;
__storeI64($l2 + 2968, $l29);
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2960, $t285);
if (($addr = $l2 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2952, $t286);
F182::run(($l2 + 5152) & 0xFFFFFFFF, ($l2 + 4240) & 0xFFFFFFFF, 1246128);
F189::run(($l2 + 264) & 0xFFFFFFFF, ($l2 + 5152) & 0xFFFFFFFF, 1053518, 0, 7, 0);
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t287;
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t288;
if (($addr = $l2 + 268) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t289;
if (($addr = $l2 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t290;
do {
if (($addr = $l2 + 5152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t291 = \ord($__bloodpdfEngineM[$addr]);
$t292 = ($t291 < 2);
if ($t292) { break 1; }
F178::run(($l2 + 5152) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 5804, $l8);
__storeI32($l2 + 5800, $l1);
__storeI64($l2 + 5808, $l3);
__storeI64($l2 + 5816, $l7);
F182::run(($l2 + 5744) & 0xFFFFFFFF, ($l2 + 4240) & 0xFFFFFFFF, 1247472);
F182::run(($l2 + 5688) & 0xFFFFFFFF, ($l2 + 4240) & 0xFFFFFFFF, 1245360);
F182::run(($l2 + 5632) & 0xFFFFFFFF, ($l2 + 4240) & 0xFFFFFFFF, 1246344);
F182::run(($l2 + 5576) & 0xFFFFFFFF, ($l2 + 4240) & 0xFFFFFFFF, 1244496);
F182::run(($l2 + 5096) & 0xFFFFFFFF, ($l2 + 4240) & 0xFFFFFFFF, 1246968);
$l9 = 0;
do {
$l10 = (int)(($l7 < -6917529027641081856));
$l30 = ($l10) ? (((($l7 >> 56) & 255)) & 31) : $l3;
$t293 = ($l30 !== 4);
if ($t293) { break 1; }
$t294 = __loadI32((($l10) ? (($l2 + 5800) & 0xFFFFFFFF) : $l1));
$l9 = (int)(($t294 === 1701734764));
} while (false);
if (($addr = $l2 + 5104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t295 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t295;
do {
if (($addr = $l2 + 5096) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t296 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t296;
$t297 = ($l14 < 2);
if ($t297) { break 1; }
F178::run(($l2 + 5096) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 5040) & 0xFFFFFFFF, ($l2 + 4240) & 0xFFFFFFFF, 1244856);
if (($addr = $l2 + 5048) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t298 = \ord($__bloodpdfEngineM[$addr]);
$l31 = $t298;
do {
if (($addr = $l2 + 5040) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t299 = \ord($__bloodpdfEngineM[$addr]);
$l32 = $t299;
$t300 = ($l32 < 2);
if ($t300) { break 1; }
F178::run(($l2 + 5040) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 4984) & 0xFFFFFFFF, ($l2 + 4240) & 0xFFFFFFFF, 1246080);
F189::run(($l2 + 240) & 0xFFFFFFFF, ($l2 + 4984) & 0xFFFFFFFF, 1058526, 0, 6, 0);
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t301;
__storeI64($l2 + 5568, $l33);
if (($addr = $l2 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 5560, $t302);
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 5552, $t303);
do {
if (($addr = $l2 + 4984) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t304 = \ord($__bloodpdfEngineM[$addr]);
$t305 = ($t304 < 2);
if ($t305) { break 1; }
F178::run(($l2 + 4984) & 0xFFFFFFFF);
} while (false);
$l14 = (int)(($l14 === 1));
F182::run(($l2 + 4928) & 0xFFFFFFFF, ($l2 + 4240) & 0xFFFFFFFF, 1245816);
$t306 = F195::run(($l2 + 4928) & 0xFFFFFFFF, 6.0);
$l28 = $t306;
do {
if (($addr = $l2 + 4928) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t307 = \ord($__bloodpdfEngineM[$addr]);
$t308 = ($t307 < 2);
if ($t308) { break 1; }
F178::run(($l2 + 4928) & 0xFFFFFFFF);
} while (false);
$l8 = ($l14) ? $l8 : 2;
F182::run(($l2 + 4352) & 0xFFFFFFFF, ($l2 + 4240) & 0xFFFFFFFF, 1246848);
F182::run(($l2 + 4872) & 0xFFFFFFFF, ($l2 + 4240) & 0xFFFFFFFF, 1246848);
if (($addr = $l2 + 4872) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t309 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t309;
if (($addr = $l2 + 4880) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t310 = \ord($__bloodpdfEngineM[$addr]);
$l34 = ((int)(($l14 === 1))) & $t310;
do {
$t311 = ($l14 < 2);
if ($t311) { break 1; }
F178::run(($l2 + 4872) & 0xFFFFFFFF);
} while (false);
$l14 = $l8 & 255;
$l32 = (int)(($l32 === 1));
if (($addr = $l2 + 4352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t312 = \ord($__bloodpdfEngineM[$addr]);
$l35 = $t312;
$t313 = F195::run(($l2 + 4352) & 0xFFFFFFFF, ($l34) ? (0.5) : (0.0));
$l26 = $t313;
do {
$t314 = ($l35 < 2);
if ($t314) { break 1; }
F178::run(($l2 + 4352) & 0xFFFFFFFF);
} while (false);
$l14 = (int)(($l14 === 2));
$l31 = $l32 & $l31;
F182::run(($l2 + 4816) & 0xFFFFFFFF, ($l2 + 4240) & 0xFFFFFFFF, 1244568);
$t315 = F195::run(($l2 + 4816) & 0xFFFFFFFF, 0.0);
$l27 = $t315;
do {
if (($addr = $l2 + 4816) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t316 = \ord($__bloodpdfEngineM[$addr]);
$t317 = ($t316 < 2);
if ($t317) { break 1; }
F178::run(($l2 + 4816) & 0xFFFFFFFF);
} while (false);
$l9 = ($l14) ? $l9 : $l8;
$l36 = 0;
__storeI64($l2 + 5544, 0);
__storeI64($l2 + 5536, 0);
__storeI64($l2 + 5528, 0);
__storeI64($l2 + 5504, 0);
__storeI64($l2 + 5512, 0);
__storeI64($l2 + 5520, 0);
$l14 = $l31 ^ 1;
$l32 = ($l10) ? (($l2 + 5800) & 0xFFFFFFFF) : $l1;
$l25 = 0.0;
$l10 = 0;
$t318 = F203::run(($l2 + 3784) & 0xFFFFFFFF, 0.0);
$l15 = $t318;
$l4 = 0;
$l3 = 0;
$l19 = 0.0;
$l20 = 0.0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t319 = F184::run(($l2 + 5744) & 0xFFFFFFFF);
$l5 = $t319;
$l5 = ((($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l3;
if (($addr = $l2 + 5528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t320 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t320;
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t321 = ($l5 === $l3);
if ($t321) { break 1; }
F193::run(($l2 + 5448) & 0xFFFFFFFF, ($l2 + 5744) & 0xFFFFFFFF, $l3);
F182::run(($l2 + 5392) & 0xFFFFFFFF, ($l2 + 5448) & 0xFFFFFFFF, 1243920);
F182::run(($l2 + 5336) & 0xFFFFFFFF, ($l2 + 5448) & 0xFFFFFFFF, 1243992);
$t322 = F195::run(($l2 + 5392) & 0xFFFFFFFF, 0.0);
$l21 = $t322;
$t323 = F195::run(($l2 + 5336) & 0xFFFFFFFF, 0.0);
$l22 = $t323;
$l1 = ((((int)(($l21 < $l23))) | ((int)(($l22 < $l16)))) | ((int)(($l21 > $l18)))) | ((int)(($l22 > $l17)));
if (($addr = $l2 + 5392) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t324 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t324;
$t325 = ($l8 < 2);
if ($t325) { break 2; }
F178::run(($l2 + 5392) & 0xFFFFFFFF);
break 3;
} while (false);
__storeI64($l2 + 5536, $l4);
do {
$t326 = ($l33 < 1);
if ($t326) { break 1; }
F64::run(($l2 + 5552) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 5688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t327 = \ord($__bloodpdfEngineM[$addr]);
$t328 = ($t327 < 2);
if ($t328) { break 1; }
F178::run(($l2 + 5688) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 5744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t329 = \ord($__bloodpdfEngineM[$addr]);
$t330 = ($t329 < 2);
if ($t330) { break 1; }
F178::run(($l2 + 5744) & 0xFFFFFFFF);
} while (false);
$t331 = ($l7 >= 1);
if ($t331) { break 14; }
break 15;
} while (false);
$t332 = $l8;
if ($t332) { break 1; }
if (($addr = $l2 + 5336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t333 = \ord($__bloodpdfEngineM[$addr]);
$t334 = ($t333 < 2);
if ($t334) { break 2; }
F178::run(($l2 + 5336) & 0xFFFFFFFF);
break 2;
} while (false);
do {
if (($addr = $l2 + 5336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t335 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t335;
$t336 = ($l8 < 2);
if ($t336) { break 1; }
F178::run(($l2 + 5336) & 0xFFFFFFFF);
} while (false);
$t337 = ((($l1 ^ 4294967295) & ((int)(($l8 !== 0)))) === 0);
if ($t337) { break 1; }
__storeI64($l2 + 5536, $l4);
$t338 = F200::run(($l2 + 3784) & 0xFFFFFFFF, $l21);
$l21 = $t338;
$t339 = F203::run(($l2 + 3784) & 0xFFFFFFFF, $l22);
$l22 = $t339;
$t340 = (($l9 & 1) === 0);
if ($t340) { break 10; }
$t341 = $l10 & 1;
if ($t341) { break 3; }
__storeI64($l2 + 5328, 0);
__storeI32($l2 + 5316, 0);
__storeI32($l2 + 5312, 1061183);
__storeI64($l2 + 5320, 1);
F208::run(($l2 + 216) & 0xFFFFFFFF, $l21);
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4808, $t342);
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t343 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4800, $t343);
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4792, $t344);
F191::run(($l2 + 4792) & 0xFFFFFFFF, ($l2 + 5312) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 4808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t345 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t346 = ($t345 < 1);
if ($t346) { break 1; }
F64::run(($l2 + 4792) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 5312) & 0xFFFFFFFF, 1093912, 1, 3270693371);
F208::run(($l2 + 192) & 0xFFFFFFFF, $l22);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t347 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4784, $t347);
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4776, $t348);
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4768, $t349);
F191::run(($l2 + 4768) & 0xFFFFFFFF, ($l2 + 5312) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 4784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t351 = ($t350 < 1);
if ($t351) { break 1; }
F64::run(($l2 + 4768) & 0xFFFFFFFF);
} while (false);
F187::run(($l2 + 5528) & 0xFFFFFFFF, ($l2 + 5312) & 0xFFFFFFFF);
if (($addr = $l2 + 5328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t353 = ($t352 >= 1);
if ($t353) { break 4; }
$l10 = 1;
$l25 = $l22;
$l19 = $l21;
$l20 = $l21;
break 10;
} while (false);
do {
if (($addr = $l2 + 5448) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t354 = \ord($__bloodpdfEngineM[$addr]);
$t355 = ($t354 < 2);
if ($t355) { break 1; }
F178::run(($l2 + 5448) & 0xFFFFFFFF);
} while (false);
do {
$t356 = (($l9 & ($l1 | $l14)) !== 1);
if ($t356) { break 1; }
F209::run(($l2 + 2816) & 0xFFFFFFFF, $l31, $l4, $l20, $l15, $l19, $l15, ($l2 + 5632) & 0xFFFFFFFF, ($l2 + 5576) & 0xFFFFFFFF, ($l2 + 2952) & 0xFFFFFFFF);
$l10 = 0;
$l4 = 0;
} while (false);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
$t357 = ($l26 > (0.0));
if ($t357) { break 2; }
__storeI64($l2 + 5280, 0);
__storeI64($l2 + 5272, 2);
__storeI32($l2 + 5268, 0);
__storeI32($l2 + 5264, 1061224);
F208::run(($l2 + 168) & 0xFFFFFFFF, $l21);
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4616, $t358);
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4608, $t359);
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t360 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4600, $t360);
F191::run(($l2 + 4600) & 0xFFFFFFFF, ($l2 + 5264) & 0xFFFFFFFF);
if (($addr = $l2 + 4616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t362 = ($t361 >= 1);
if ($t362) { break 3; }
break 4;
} while (false);
$l1 = ($l2 + 5312) & 0xFFFFFFFF;
$l20 = $l21;
break 4;
} while (false);
__storeI64($l2 + 5304, 0);
__storeI64($l2 + 5296, 2);
__storeI32($l2 + 5292, 0);
__storeI32($l2 + 5288, 1065477);
$l24 = ($l26 * ($l21 - $l19)) * (0.5);
F208::run(($l2 + 120) & 0xFFFFFFFF, $l19 + $l24);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4760, $t363);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t364 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4752, $t364);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4744, $t365);
F191::run(($l2 + 4744) & 0xFFFFFFFF, ($l2 + 5288) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 4760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t367 = ($t366 < 1);
if ($t367) { break 1; }
F64::run(($l2 + 4744) & 0xFFFFFFFF);
} while (false);
$l19 = $l21 - $l24;
F186::run(($l2 + 5288) & 0xFFFFFFFF, 1093912, 1, 3270693371);
F208::run(($l2 + 96) & 0xFFFFFFFF, $l25);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4736, $t368);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t369 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4728, $t369);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4720, $t370);
F191::run(($l2 + 4720) & 0xFFFFFFFF, ($l2 + 5288) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 4736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t372 = ($t371 < 1);
if ($t372) { break 1; }
F64::run(($l2 + 4720) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 5288) & 0xFFFFFFFF, 1093912, 1, 3270693371);
F208::run(($l2 + 72) & 0xFFFFFFFF, $l19);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4712, $t373);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4704, $t374);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t375 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4696, $t375);
F191::run(($l2 + 4696) & 0xFFFFFFFF, ($l2 + 5288) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 4712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t376 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t377 = ($t376 < 1);
if ($t377) { break 1; }
F64::run(($l2 + 4696) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 5288) & 0xFFFFFFFF, 1093912, 1, 3270693371);
F208::run(($l2 + 48) & 0xFFFFFFFF, $l22);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t378 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4688, $t378);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4680, $t379);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4672, $t380);
F191::run(($l2 + 4672) & 0xFFFFFFFF, ($l2 + 5288) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 4688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t382 = ($t381 < 1);
if ($t382) { break 1; }
F64::run(($l2 + 4672) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 5288) & 0xFFFFFFFF, 1093912, 1, 3270693371);
F208::run(($l2 + 24) & 0xFFFFFFFF, $l21);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4664, $t383);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4656, $t384);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4648, $t385);
F191::run(($l2 + 4648) & 0xFFFFFFFF, ($l2 + 5288) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 4664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t387 = ($t386 < 1);
if ($t387) { break 1; }
F64::run(($l2 + 4648) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 5288) & 0xFFFFFFFF, 1093912, 1, 3270693371);
F208::run($l2, $l22);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t388 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4640, $t388);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t389 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4632, $t389);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4624, $t390);
F191::run(($l2 + 4624) & 0xFFFFFFFF, ($l2 + 5288) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 4640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t392 = ($t391 < 1);
if ($t392) { break 1; }
F64::run(($l2 + 4624) & 0xFFFFFFFF);
} while (false);
F187::run(($l2 + 5528) & 0xFFFFFFFF, ($l2 + 5288) & 0xFFFFFFFF);
if (($addr = $l2 + 5304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t393 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t394 = ($t393 < 1);
if ($t394) { break 4; }
$l1 = ($l2 + 5288) & 0xFFFFFFFF;
break 3;
} while (false);
F64::run(($l2 + 4600) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 5264) & 0xFFFFFFFF, 1093912, 1, 3270693371);
F208::run(($l2 + 144) & 0xFFFFFFFF, $l22);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t395 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4592, $t395);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4584, $t396);
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4576, $t397);
F191::run(($l2 + 4576) & 0xFFFFFFFF, ($l2 + 5264) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 4592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t399 = ($t398 < 1);
if ($t399) { break 1; }
F64::run(($l2 + 4576) & 0xFFFFFFFF);
} while (false);
F187::run(($l2 + 5528) & 0xFFFFFFFF, ($l2 + 5264) & 0xFFFFFFFF);
if (($addr = $l2 + 5280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t400 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t401 = ($t400 < 1);
if ($t401) { break 2; }
$l1 = ($l2 + 5264) & 0xFFFFFFFF;
} while (false);
F64::run($l1);
} while (false);
$l10 = 1;
$l25 = $l22;
$l19 = $l21;
} while (false);
F182::run(($l2 + 4520) & 0xFFFFFFFF, ($l2 + 5448) & 0xFFFFFFFF, 1245360);
F210::run(($l2 + 4296) & 0xFFFFFFFF, ($l2 + 5688) & 0xFFFFFFFF, ($l2 + 4520) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 4520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t402 = \ord($__bloodpdfEngineM[$addr]);
$t403 = ($t402 < 2);
if ($t403) { break 1; }
F178::run(($l2 + 4520) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 5208) & 0xFFFFFFFF, ($l2 + 4296) & 0xFFFFFFFF, 56);
F182::run(($l2 + 4464) & 0xFFFFFFFF, ($l2 + 5448) & 0xFFFFFFFF, 1245816);
$t404 = F195::run(($l2 + 4464) & 0xFFFFFFFF, $l28);
$l24 = $t404;
do {
if (($addr = $l2 + 4464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t405 = \ord($__bloodpdfEngineM[$addr]);
$t406 = ($t405 < 2);
if ($t406) { break 1; }
F178::run(($l2 + 4464) & 0xFFFFFFFF);
} while (false);
do {
do {
$t407 = ($l30 !== 6);
if ($t407) { break 1; }
$t408 = F21::run($l32, 1058549, 6);
$t409 = $t408;
if ($t409) { break 1; }
F182::run(($l2 + 4296) & 0xFFFFFFFF, ($l2 + 5448) & 0xFFFFFFFF, 1233768);
do {
if (($addr = $l2 + 5448) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t410 = \ord($__bloodpdfEngineM[$addr]);
$t411 = ($t410 < 2);
if ($t411) { break 1; }
F178::run(($l2 + 5448) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 4408) & 0xFFFFFFFF, ($l2 + 4296) & 0xFFFFFFFF, 56);
$t412 = F195::run(($l2 + 4408) & 0xFFFFFFFF, $l24 * (0.5));
$l24 = $t412;
if (($addr = $l2 + 4408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t413 = \ord($__bloodpdfEngineM[$addr]);
$t414 = ($t413 < 2);
if ($t414) { break 2; }
F178::run(($l2 + 4408) & 0xFFFFFFFF);
break 2;
} while (false);
do {
if (($addr = $l2 + 5448) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t415 = \ord($__bloodpdfEngineM[$addr]);
$t416 = ($t415 < 2);
if ($t416) { break 1; }
F178::run(($l2 + 5448) & 0xFFFFFFFF);
} while (false);
$l24 = $l24 * (0.5);
} while (false);
F211::run(($l2 + 5504) & 0xFFFFFFFF, $l21, $l22, $l24 + $l24, ($l2 + 5552) & 0xFFFFFFFF, $l27, ($l2 + 5208) & 0xFFFFFFFF, ($l2 + 2952) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 5208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t417 = \ord($__bloodpdfEngineM[$addr]);
$t418 = ($t417 < 2);
if ($t418) { break 1; }
F178::run(($l2 + 5208) & 0xFFFFFFFF);
} while (false);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
if (($addr = $l2 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 5512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t420 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t420;
if (($addr = $l2 + 5536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t421;
$t422 = __ltu64((__add64(((\is_int($v64 = $t419 + $l36) ? $v64 : __add64($t419, $l36))), $l4)), 16777217);
if ($t422) { continue 1; }
break;
}
do {
$t423 = ($l33 < 1);
if ($t423) { break 1; }
F64::run(($l2 + 5552) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 5688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t424 = \ord($__bloodpdfEngineM[$addr]);
$t425 = ($t424 < 2);
if ($t425) { break 1; }
F178::run(($l2 + 5688) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 5744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t426 = \ord($__bloodpdfEngineM[$addr]);
$t427 = ($t426 < 2);
if ($t427) { break 1; }
F178::run(($l2 + 5744) & 0xFFFFFFFF);
} while (false);
$t428 = ($l7 < 1);
if ($t428) { break 2; }
} while (false);
F64::run(($l2 + 5800) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t429 = (($l9 & 1) === 0);
if ($t429) { break 1; }
if (($addr = $l2 + 5528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t430 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t430;
F209::run(($l2 + 2816) & 0xFFFFFFFF, $l1, $l4, $l20, $l15, $l19, $l15, ($l2 + 5632) & 0xFFFFFFFF, ($l2 + 5576) & 0xFFFFFFFF, ($l2 + 2952) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 5544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t431 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t432 = ($t431 === 0);
if ($t432) { break 1; }
F85::run($l1);
} while (false);
do {
if (($addr = $l2 + 5576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t433 = \ord($__bloodpdfEngineM[$addr]);
$t434 = ($t433 < 2);
if ($t434) { break 1; }
F178::run(($l2 + 5576) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 5632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t435 = \ord($__bloodpdfEngineM[$addr]);
$t436 = ($t435 >= 2);
if ($t436) { break 2; }
break 3;
} while (false);
do {
if (($addr = $l2 + 5544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t438 = ($t437 === 0);
if ($t438) { break 1; }
$t439 = __loadI6432U($l2 + 5528);
F85::run($t439);
} while (false);
do {
if (($addr = $l2 + 5576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t440 = \ord($__bloodpdfEngineM[$addr]);
$t441 = ($t440 < 2);
if ($t441) { break 1; }
F178::run(($l2 + 5576) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 5632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t442 = \ord($__bloodpdfEngineM[$addr]);
$t443 = ($t442 < 2);
if ($t443) { break 2; }
} while (false);
F178::run(($l2 + 5632) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 5504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t444;
F212::run(($l2 + 2816) & 0xFFFFFFFF, (($l36 === 0)) ? 1298688 : $l1, $l36);
do {
if (($addr = $l2 + 5520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t445 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t446 = ($t445 === 0);
if ($t446) { break 1; }
F85::run($l1);
} while (false);
do {
$t447 = ($l29 < 1);
if ($t447) { break 1; }
F64::run(($l2 + 2952) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 4240) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t448 = \ord($__bloodpdfEngineM[$addr]);
$t449 = ($t448 >= 2);
if ($t449) { break 2; }
break 3;
} while (false);
if (($addr = $l2 + 4240) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t450 = \ord($__bloodpdfEngineM[$addr]);
$t451 = ($t450 < 2);
if ($t451) { break 2; }
} while (false);
F178::run(($l2 + 4240) & 0xFFFFFFFF);
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
$t452 = $l13 & 1;
if ($t452) { break 4; }
F182::run(($l2 + 1912) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1244712);
F192::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 1912) & 0xFFFFFFFF);
if (($addr = $l2 + 1912) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t453 = \ord($__bloodpdfEngineM[$addr]);
$t454 = ($t453 < 2);
if ($t454) { break 5; }
F178::run(($l2 + 1912) & 0xFFFFFFFF);
break 5;
} while (false);
F213::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, $l12, $l11);
break 2;
} while (false);
F178::run($l1);
} while (false);
$t455 = (($l13 & 1) === 0);
if ($t455) { break 2; }
} while (false);
F214::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, $l12, $l11);
} while (false);
$l37 = $l12 + (-3.0);
$l20 = $l11 * (0.5);
$l16 = $l12 * (0.5);
$l21 = (($l12 < $l11)) ? $l12 : $l11;
$l28 = $l21 * (0.5);
$l18 = $l21 * (0.38);
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t456 = F184::run(($l2 + 2840) & 0xFFFFFFFF);
$t457 = !(($l4 ^ \PHP_INT_MIN) < ($t456 ^ \PHP_INT_MIN));
if ($t457) { break 1; }
F193::run(($l2 + 2608) & 0xFFFFFFFF, ($l2 + 2840) & 0xFFFFFFFF, $l4);
F182::run(($l2 + 1856) & 0xFFFFFFFF, ($l2 + 2608) & 0xFFFFFFFF, 1246128);
F189::run(($l2 + 808) & 0xFFFFFFFF, ($l2 + 1856) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t458 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t458;
__storeI64($l2 + 1576, $l3);
if (($addr = $l2 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t459;
__storeI64($l2 + 1568, $l5);
if (($addr = $l2 + 812) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 1564, $t460);
if (($addr = $l2 + 808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t461;
__storeI32($l2 + 1560, $l8);
do {
if (($addr = $l2 + 1856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t462 = \ord($__bloodpdfEngineM[$addr]);
$t463 = ($t462 < 2);
if ($t463) { break 1; }
F178::run(($l2 + 1856) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
do {
$l9 = (int)(($l3 < -6917529027641081856));
$t464 = ((($l9) ? (((($l3 >> 56) & 255)) & 31) : $l5) !== 3);
if ($t464) { break 1; }
$t465 = F21::run(($l9) ? (($l2 + 1560) & 0xFFFFFFFF) : $l8, 1058798, 3);
$l1 = (int)(($t465 === 0));
} while (false);
do {
$t466 = ($l3 < 1);
if ($t466) { break 1; }
F64::run(($l2 + 1560) & 0xFFFFFFFF);
} while (false);
do {
$t467 = $l1;
if ($t467) { break 1; }
F182::run(($l2 + 1800) & 0xFFFFFFFF, ($l2 + 2608) & 0xFFFFFFFF, 1246128);
F189::run(($l2 + 784) & 0xFFFFFFFF, ($l2 + 1800) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t468 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t468;
__storeI64($l2 + 1552, $l3);
if (($addr = $l2 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t469 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t469;
__storeI64($l2 + 1544, $l5);
if (($addr = $l2 + 788) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t470 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 1540, $t470);
if (($addr = $l2 + 784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t471;
__storeI32($l2 + 1536, $l8);
do {
if (($addr = $l2 + 1800) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t472 = \ord($__bloodpdfEngineM[$addr]);
$t473 = ($t472 < 2);
if ($t473) { break 1; }
F178::run(($l2 + 1800) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
do {
$l9 = (int)(($l3 < -6917529027641081856));
$t474 = ((($l9) ? (((($l3 >> 56) & 255)) & 31) : $l5) !== 6);
if ($t474) { break 1; }
$t475 = F21::run(($l9) ? (($l2 + 1536) & 0xFFFFFFFF) : $l8, 1055157, 6);
$l1 = (int)(($t475 === 0));
} while (false);
do {
$t476 = ($l3 < 1);
if ($t476) { break 1; }
F64::run(($l2 + 1536) & 0xFFFFFFFF);
} while (false);
$t477 = ($l1 === 0);
if ($t477) { break 3; }
F182::run(($l2 + 3784) & 0xFFFFFFFF, ($l2 + 2608) & 0xFFFFFFFF, 1216456);
do {
if (($addr = $l2 + 2608) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t478 = \ord($__bloodpdfEngineM[$addr]);
$t479 = ($t478 < 2);
if ($t479) { break 1; }
F178::run(($l2 + 2608) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 1744) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 56);
F192::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 1744) & 0xFFFFFFFF);
if (($addr = $l2 + 1744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t480 = \ord($__bloodpdfEngineM[$addr]);
$t481 = ($t480 < 2);
if ($t481) { break 6; }
$l1 = ($l2 + 1744) & 0xFFFFFFFF;
break 5;
} while (false);
F182::run(($l2 + 5096) & 0xFFFFFFFF, ($l2 + 2608) & 0xFFFFFFFF, 1247472);
do {
do {
do {
do {
do {
do {
if (($addr = $l2 + 5096) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t482 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t482;
$t483 = ($l1 !== 4);
if ($t483) { break 1; }
$t484 = F184::run(($l2 + 5096) & 0xFFFFFFFF);
$l5 = $t484;
$t485 = ($l5 === 0);
if ($t485) { break 2; }
F182::run(($l2 + 5040) & 0xFFFFFFFF, ($l2 + 2608) & 0xFFFFFFFF, 1216312);
if (($addr = $l2 + 5040) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t486 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t486;
$t487 = ($l1 !== 4);
if ($t487) { break 3; }
$l17 = $l16;
do {
$t488 = F184::run(($l2 + 5040) & 0xFFFFFFFF);
$t489 = ($t488 === 0);
if ($t489) { break 1; }
F193::run(($l2 + 4296) & 0xFFFFFFFF, ($l2 + 5040) & 0xFFFFFFFF, 0);
$t490 = F215::run(($l2 + 4296) & 0xFFFFFFFF, $l12, $l16);
$l17 = $t490;
if (($addr = $l2 + 4296) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t491 = \ord($__bloodpdfEngineM[$addr]);
$t492 = ($t491 < 2);
if ($t492) { break 1; }
F178::run(($l2 + 4296) & 0xFFFFFFFF);
} while (false);
$t493 = F184::run(($l2 + 5040) & 0xFFFFFFFF);
$t494 = ((1 ^ \PHP_INT_MIN) < ($t493 ^ \PHP_INT_MIN));
if ($t494) { break 4; }
$l1 = ($l2 + 5040) & 0xFFFFFFFF;
$l24 = $l20;
break 5;
} while (false);
$t495 = ($l1 < 2);
if ($t495) { break 8; }
} while (false);
F178::run(($l2 + 5096) & 0xFFFFFFFF);
break 7;
} while (false);
$l17 = $l16;
$l24 = $l20;
$t496 = ($l1 < 2);
if ($t496) { break 3; }
$l1 = ($l2 + 5040) & 0xFFFFFFFF;
$l17 = $l16;
$l24 = $l20;
break 2;
} while (false);
F193::run(($l2 + 4240) & 0xFFFFFFFF, ($l2 + 5040) & 0xFFFFFFFF, 1);
F178::run(($l2 + 5040) & 0xFFFFFFFF);
$t497 = F215::run(($l2 + 4240) & 0xFFFFFFFF, $l11, $l20);
$l24 = $t497;
if (($addr = $l2 + 4240) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t498 = \ord($__bloodpdfEngineM[$addr]);
$t499 = ($t498 < 2);
if ($t499) { break 2; }
$l1 = ($l2 + 4240) & 0xFFFFFFFF;
} while (false);
F178::run($l1);
} while (false);
F182::run(($l2 + 4984) & 0xFFFFFFFF, ($l2 + 2608) & 0xFFFFFFFF, 1234944);
do {
do {
do {
do {
if (($addr = $l2 + 4984) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t500 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t500;
$t501 = ($l1 !== 4);
if ($t501) { break 1; }
do {
do {
$t502 = F184::run(($l2 + 4984) & 0xFFFFFFFF);
$t503 = (((int)(($t502 === 0))) === 0);
if ($t503) { break 1; }
$l23 = 0.0;
break 2;
} while (false);
F193::run(($l2 + 4184) & 0xFFFFFFFF, ($l2 + 4984) & 0xFFFFFFFF, 0);
$t504 = F216::run(($l2 + 4184) & 0xFFFFFFFF, $l28, 0.0);
$l23 = $t504;
if (($addr = $l2 + 4184) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t505 = \ord($__bloodpdfEngineM[$addr]);
$t506 = ($t505 < 2);
if ($t506) { break 1; }
F178::run(($l2 + 4184) & 0xFFFFFFFF);
} while (false);
$t507 = F184::run(($l2 + 4984) & 0xFFFFFFFF);
$t508 = (($t507 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t508) { break 2; }
F193::run(($l2 + 4128) & 0xFFFFFFFF, ($l2 + 4984) & 0xFFFFFFFF, 1);
F178::run(($l2 + 4984) & 0xFFFFFFFF);
$t509 = F216::run(($l2 + 4128) & 0xFFFFFFFF, $l28, $l18);
$l15 = $t509;
if (($addr = $l2 + 4128) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t510 = \ord($__bloodpdfEngineM[$addr]);
$t511 = ($t510 < 2);
if ($t511) { break 4; }
$l1 = ($l2 + 4128) & 0xFFFFFFFF;
break 3;
} while (false);
$l23 = 0.0;
$l15 = $l18;
$t512 = ($l1 === 0);
if ($t512) { break 3; }
} while (false);
$t513 = F216::run(($l2 + 4984) & 0xFFFFFFFF, $l28, $l18);
$l15 = $t513;
$t514 = ($l1 === 1);
if ($t514) { break 2; }
$l1 = ($l2 + 4984) & 0xFFFFFFFF;
} while (false);
F178::run($l1);
} while (false);
do {
$t515 = ($l15 <= (1.0E-6));
if ($t515) { break 1; }
$t516 = ($l15 < $l23);
if ($t516) { break 1; }
F182::run(($l2 + 4072) & 0xFFFFFFFF, ($l2 + 2608) & 0xFFFFFFFF, 1232776);
$t517 = F195::run(($l2 + 4072) & 0xFFFFFFFF, 90.0);
$l19 = $t517;
do {
if (($addr = $l2 + 4072) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t518 = \ord($__bloodpdfEngineM[$addr]);
$t519 = ($t518 < 2);
if ($t519) { break 1; }
F178::run(($l2 + 4072) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 4016) & 0xFFFFFFFF, ($l2 + 2608) & 0xFFFFFFFF, 1216480);
$t520 = F195::run(($l2 + 4016) & 0xFFFFFFFF, $l19 + (-360.0));
$l27 = $t520;
do {
if (($addr = $l2 + 4016) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t521 = \ord($__bloodpdfEngineM[$addr]);
$t522 = ($t521 < 2);
if ($t522) { break 1; }
F178::run(($l2 + 4016) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 3960) & 0xFFFFFFFF, ($l2 + 2608) & 0xFFFFFFFF, 1216672);
if (($addr = $l2 + 3968) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t523 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 3960) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t524 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t524;
$l8 = (($l1 === 1)) ? $t523 : 2;
$l9 = (int)((($l8 & 255) === 2));
do {
$t525 = ($l1 < 2);
if ($t525) { break 1; }
F178::run(($l2 + 3960) & 0xFFFFFFFF);
} while (false);
$l1 = $l9 | $l8;
$l21 = 0.0;
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t526 = ($l5 === $l3);
if ($t526) { break 2; }
F193::run(($l2 + 3904) & 0xFFFFFFFF, ($l2 + 5096) & 0xFFFFFFFF, $l3);
F217::run(($l2 + 3784) & 0xFFFFFFFF, ($l2 + 3904) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 3904) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t527 = \ord($__bloodpdfEngineM[$addr]);
$t528 = ($t527 < 2);
if ($t528) { break 1; }
F178::run(($l2 + 3904) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 3728) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 56);
$t529 = F195::run(($l2 + 3728) & 0xFFFFFFFF, 0.0);
$l22 = $t529;
do {
if (($addr = $l2 + 3728) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t530 = \ord($__bloodpdfEngineM[$addr]);
$t531 = ($t530 < 2);
if ($t531) { break 1; }
F178::run(($l2 + 3728) & 0xFFFFFFFF);
} while (false);
$l21 = (($l22 > (0.0))) ? ($l21 + $l22) : $l21;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
do {
$t532 = (((int)(($l21 <= (0.0)))) === 0);
if ($t532) { break 1; }
F178::run(($l2 + 5096) & 0xFFFFFFFF);
break 5;
} while (false);
$l22 = (\abs(($l19 - $l27))) * (0.017453292519943295);
$l22 = (($l22 <= (1.0E-6))) ? (6.283185307179586) : $l22;
$l26 = (($l22 > (6.283185307179586))) ? (6.283185307179586) : $l22;
$l27 = ($l1 & 1) ? (1.0) : (-1.0);
$l22 = ((90.0) - $l19) * (0.017453292519943295);
F182::run(($l2 + 3648) & 0xFFFFFFFF, ($l2 + 2608) & 0xFFFFFFFF, 1216648);
$t533 = F195::run(($l2 + 3648) & 0xFFFFFFFF, 0.0);
$l25 = $t533;
do {
if (($addr = $l2 + 3648) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t534 = \ord($__bloodpdfEngineM[$addr]);
$t535 = ($t534 < 2);
if ($t535) { break 1; }
F178::run(($l2 + 3648) & 0xFFFFFFFF);
} while (false);
$l19 = $l22 + (-1.5707963267948966);
F182::run(($l2 + 4928) & 0xFFFFFFFF, ($l2 + 2608) & 0xFFFFFFFF, 1245360);
F182::run(($l2 + 4872) & 0xFFFFFFFF, ($l2 + 2608) & 0xFFFFFFFF, 1246296);
F182::run(($l2 + 4816) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1245480);
$l6 = 0;
__storeI64($l2 + 5520, 0);
__storeI64($l2 + 5512, 0);
__storeI64($l2 + 5504, 0);
$l38 = $l26 * (0.25);
$l22 = $l25 * (0.017453292519943295);
$l38 = (($l22 < (0.0))) ? (0.0) : ((($l22 > $l38)) ? $l38 : $l22);
$l39 = $l38 * (0.5);
$l40 = ($l27 * $l38) * (0.5);
$l41 = $l23 + (($l15 - $l23) * (0.5));
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t536 = F184::run(($l2 + 5096) & 0xFFFFFFFF);
$l5 = $t536;
$l5 = ((($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l3;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t537 = ($l5 === $l3);
if ($t537) { break 2; }
F193::run(($l2 + 4520) & 0xFFFFFFFF, ($l2 + 5096) & 0xFFFFFFFF, $l3);
F217::run(($l2 + 3592) & 0xFFFFFFFF, ($l2 + 4520) & 0xFFFFFFFF);
$t538 = F195::run(($l2 + 3592) & 0xFFFFFFFF, 0.0);
$l22 = $t538;
do {
if (($addr = $l2 + 3592) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t539 = \ord($__bloodpdfEngineM[$addr]);
$t540 = ($t539 < 2);
if ($t540) { break 1; }
F178::run(($l2 + 3592) & 0xFFFFFFFF);
} while (false);
$t541 = (((int)(($l22 <= (0.0)))) === 0);
if ($t541) { break 3; }
do {
if (($addr = $l2 + 4520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t542 = \ord($__bloodpdfEngineM[$addr]);
$t543 = ($t542 < 2);
if ($t543) { break 1; }
F178::run(($l2 + 4520) & 0xFFFFFFFF);
} while (false);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
do {
if (($addr = $l2 + 4816) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t544 = \ord($__bloodpdfEngineM[$addr]);
$t545 = ($t544 < 2);
if ($t545) { break 1; }
F178::run(($l2 + 4816) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 4872) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t546 = \ord($__bloodpdfEngineM[$addr]);
$t547 = ($t546 < 2);
if ($t547) { break 1; }
F178::run(($l2 + 4872) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 4928) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t548 = \ord($__bloodpdfEngineM[$addr]);
$t549 = ($t548 >= 2);
if ($t549) { break 2; }
break 3;
} while (false);
F182::run(($l2 + 4464) & 0xFFFFFFFF, ($l2 + 4520) & 0xFFFFFFFF, 1245360);
F210::run(($l2 + 3784) & 0xFFFFFFFF, ($l2 + 4928) & 0xFFFFFFFF, ($l2 + 4464) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 4464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t550 = \ord($__bloodpdfEngineM[$addr]);
$t551 = ($t550 < 2);
if ($t551) { break 1; }
F178::run(($l2 + 4464) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 4408) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 56);
F182::run(($l2 + 3536) & 0xFFFFFFFF, ($l2 + 4408) & 0xFFFFFFFF, 1245264);
F207::run(($l2 + 760) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, $l3);
if (($addr = $l2 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t552 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 764) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t553 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t554 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t555 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F189::run(($l2 + 736) & 0xFFFFFFFF, ($l2 + 3536) & 0xFFFFFFFF, $t552, $t553, $t554, $t555);
if (($addr = $l2 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t556 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t556;
if (($addr = $l2 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t557 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t557;
if (($addr = $l2 + 740) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t558 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t558;
if (($addr = $l2 + 736) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t559 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t559;
do {
if (($addr = $l2 + 3536) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t560 = \ord($__bloodpdfEngineM[$addr]);
$t561 = ($t560 < 2);
if ($t561) { break 1; }
F178::run(($l2 + 3536) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 5328, $l5);
__storeI64($l2 + 5320, $l6);
__storeI32($l2 + 5316, $l8);
__storeI32($l2 + 5312, $l9);
F182::run(($l2 + 3784) & 0xFFFFFFFF, ($l2 + 4520) & 0xFFFFFFFF, 1217008);
F182::run(($l2 + 3480) & 0xFFFFFFFF, ($l2 + 2608) & 0xFFFFFFFF, 1217008);
$t562 = F195::run(($l2 + 3480) & 0xFFFFFFFF, 0.0);
$l25 = $t562;
do {
if (($addr = $l2 + 3480) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t563 = \ord($__bloodpdfEngineM[$addr]);
$t564 = ($t563 < 2);
if ($t564) { break 1; }
F178::run(($l2 + 3480) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 3424) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 56);
$t565 = F195::run(($l2 + 3424) & 0xFFFFFFFF, $l25);
$l42 = $t565;
do {
if (($addr = $l2 + 3424) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t566 = \ord($__bloodpdfEngineM[$addr]);
$t567 = ($t566 < 2);
if ($t567) { break 1; }
F178::run(($l2 + 3424) & 0xFFFFFFFF);
} while (false);
$l25 = __fdiv(($l26 * $l22), $l21);
F182::run(($l2 + 3368) & 0xFFFFFFFF, ($l2 + 4520) & 0xFFFFFFFF, 1238520);
if (($addr = $l2 + 3368) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t568 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t568;
if (($addr = $l2 + 3376) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t569 = \ord($__bloodpdfEngineM[$addr]);
$l9 = ((int)(($l8 === 1))) & $t569;
do {
$t570 = ($l8 < 2);
if ($t570) { break 1; }
F178::run(($l2 + 3368) & 0xFFFFFFFF);
} while (false);
$l43 = $l25 - $l38;
$l44 = 0.0;
$l45 = $l27 * $l25;
$l46 = $l19 + ($l45 * (0.5));
$l47 = 0.0;
do {
$l42 = ($l9) ? $l42 : (0.0);
$t571 = ($l42 == (0.0));
if ($t571) { break 1; }
$t572 = F218::run($l46);
$l44 = $l42 * $t572;
$t573 = F219::run($l46);
$l47 = $l42 * $t573;
} while (false);
do {
do {
do {
do {
do {
do {
$t574 = (((int)(($l43 > (1.0E-6)))) === 0);
if ($t574) { break 1; }
F187::run(($l2 + 2816) & 0xFFFFFFFF, 1234824);
$l42 = $l17 + $l44;
$l44 = $l24 + $l47;
$l47 = $l40 + $l19;
$l43 = $l19 + ($l27 * ($l25 - $l39));
F220::run(($l2 + 2816) & 0xFFFFFFFF, $l42, $l44, $l23, $l15, $l47, $l43, $l1);
F187::run(($l2 + 2816) & 0xFFFFFFFF, 1232824);
F190::run(($l2 + 712) & 0xFFFFFFFF, ($l2 + 5312) & 0xFFFFFFFF);
if (($addr = $l2 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t575 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t575;
if (($addr = $l2 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t576 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t576;
if (($addr = $l2 + 716) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t577 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t577;
if (($addr = $l2 + 712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t578 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t578;
do {
if (($addr = $l2 + 5328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t579 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t580 = ($t579 < 1);
if ($t580) { break 1; }
F64::run(($l2 + 5312) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 5272, $l6);
__storeI32($l2 + 5268, $l8);
__storeI32($l2 + 5264, $l9);
__storeI64($l2 + 5280, $l5);
F187::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 5264) & 0xFFFFFFFF);
do {
$t581 = ($l5 < 1);
if ($t581) { break 1; }
F64::run(($l2 + 5264) & 0xFFFFFFFF);
} while (false);
F187::run(($l2 + 2816) & 0xFFFFFFFF, 1235208);
do {
$t582 = F221::run(($l2 + 4408) & 0xFFFFFFFF, 1233864, 0.0);
$l25 = $t582;
$t583 = (((int)(($l25 > (0.0)))) === 0);
if ($t583) { break 1; }
F187::run(($l2 + 2816) & 0xFFFFFFFF, 1216288);
F182::run(($l2 + 3312) & 0xFFFFFFFF, ($l2 + 4408) & 0xFFFFFFFF, 1234224);
F189::run(($l2 + 688) & 0xFFFFFFFF, ($l2 + 3312) & 0xFFFFFFFF, 1057036, 0, 7, 0);
if (($addr = $l2 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t584 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t584;
if (($addr = $l2 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t585 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t585;
if (($addr = $l2 + 692) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t586 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t586;
if (($addr = $l2 + 688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t587 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t587;
do {
if (($addr = $l2 + 3312) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t588 = \ord($__bloodpdfEngineM[$addr]);
$t589 = ($t588 < 2);
if ($t589) { break 1; }
F178::run(($l2 + 3312) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 4808, $l5);
__storeI64($l2 + 4800, $l6);
__storeI32($l2 + 4796, $l8);
__storeI32($l2 + 4792, $l9);
F190::run(($l2 + 664) & 0xFFFFFFFF, ($l2 + 4792) & 0xFFFFFFFF);
if (($addr = $l2 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t590 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t590;
if (($addr = $l2 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t591 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t591;
if (($addr = $l2 + 668) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t592 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t592;
if (($addr = $l2 + 664) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t593 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t593;
do {
if (($addr = $l2 + 4808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t594 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t595 = ($t594 < 1);
if ($t595) { break 1; }
F64::run(($l2 + 4792) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 4776, $l6);
__storeI32($l2 + 4772, $l8);
__storeI32($l2 + 4768, $l9);
__storeI64($l2 + 4784, $l5);
F187::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 4768) & 0xFFFFFFFF);
do {
$t596 = ($l5 < 1);
if ($t596) { break 1; }
F64::run(($l2 + 4768) & 0xFFFFFFFF);
} while (false);
F187::run(($l2 + 2816) & 0xFFFFFFFF, 1232752);
F222::run(($l2 + 2816) & 0xFFFFFFFF, $l25);
F187::run(($l2 + 2816) & 0xFFFFFFFF, 1235208);
} while (false);
$t597 = F221::run(($l2 + 4408) & 0xFFFFFFFF, 1234272, 1.0);
$l25 = $t597;
do {
if (($addr = $l2 + 4408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t598 = \ord($__bloodpdfEngineM[$addr]);
$t599 = ($t598 < 2);
if ($t599) { break 1; }
F178::run(($l2 + 4408) & 0xFFFFFFFF);
} while (false);
do {
$t600 = (((int)(($l25 < (0.999)))) === 0);
if ($t600) { break 1; }
F187::run(($l2 + 2816) & 0xFFFFFFFF, 1216768);
F222::run(($l2 + 2816) & 0xFFFFFFFF, (($l25 < (0.0))) ? (0.0) : $l25);
F187::run(($l2 + 2816) & 0xFFFFFFFF, 1235208);
} while (false);
F187::run(($l2 + 2816) & 0xFFFFFFFF, 1244832);
F182::run(($l2 + 3256) & 0xFFFFFFFF, ($l2 + 4520) & 0xFFFFFFFF, 1246296);
F210::run(($l2 + 3784) & 0xFFFFFFFF, ($l2 + 4872) & 0xFFFFFFFF, ($l2 + 3256) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 3256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t601 = \ord($__bloodpdfEngineM[$addr]);
$t602 = ($t601 < 2);
if ($t602) { break 1; }
F178::run(($l2 + 3256) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 4352) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 56);
F182::run(($l2 + 3784) & 0xFFFFFFFF, ($l2 + 4520) & 0xFFFFFFFF, 1248216);
F189::run(($l2 + 640) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t603 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t603;
__storeI64($l2 + 5704, $l5);
if (($addr = $l2 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t604 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t604;
__storeI64($l2 + 5696, $l6);
if (($addr = $l2 + 644) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t605 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t605;
__storeI32($l2 + 5692, $l8);
if (($addr = $l2 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t606 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t606;
__storeI32($l2 + 5688, $l9);
do {
if (($addr = $l2 + 3784) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t607 = \ord($__bloodpdfEngineM[$addr]);
$t608 = ($t607 < 2);
if ($t608) { break 1; }
F178::run(($l2 + 3784) & 0xFFFFFFFF);
} while (false);
do {
$t609 = (((int)((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6) === 0))) === 0);
if ($t609) { break 1; }
do {
$t610 = ($l5 < 1);
if ($t610) { break 1; }
F64::run(($l2 + 5688) & 0xFFFFFFFF);
} while (false);
F217::run(($l2 + 5744) & 0xFFFFFFFF, ($l2 + 4520) & 0xFFFFFFFF);
$t611 = F195::run(($l2 + 5744) & 0xFFFFFFFF, 0.0);
$l25 = $t611;
do {
if (($addr = $l2 + 5744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t612 = \ord($__bloodpdfEngineM[$addr]);
$t613 = ($t612 < 2);
if ($t613) { break 1; }
F178::run(($l2 + 5744) & 0xFFFFFFFF);
} while (false);
F208::run(($l2 + 616) & 0xFFFFFFFF, $l25);
if (($addr = $l2 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t614 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t614;
if (($addr = $l2 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t615 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t615;
if (($addr = $l2 + 620) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t616 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t616;
if (($addr = $l2 + 616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t617 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t617;
} while (false);
do {
if (($addr = $l2 + 4520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t618 = \ord($__bloodpdfEngineM[$addr]);
$t619 = ($t618 < 2);
if ($t619) { break 1; }
F178::run(($l2 + 4520) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 4760, $l5);
__storeI64($l2 + 4752, $l6);
__storeI32($l2 + 4748, $l8);
__storeI32($l2 + 4744, $l9);
F182::run(($l2 + 5576) & 0xFFFFFFFF, ($l2 + 4352) & 0xFFFFFFFF, 1246248);
if (($addr = $l2 + 5584) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t620 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 5576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t621 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t621;
$l9 = (($l8 === 1)) ? $t620 : 2;
$l9 = ((int)((($l9 & 255) === 2))) | $l9;
do {
$t622 = ($l8 < 2);
if ($t622) { break 1; }
F178::run(($l2 + 5576) & 0xFFFFFFFF);
} while (false);
$t623 = (($l9 & 1) === 0);
if ($t623) { break 5; }
F182::run(($l2 + 5448) & 0xFFFFFFFF, ($l2 + 4352) & 0xFFFFFFFF, 1245528);
F189::run(($l2 + 592) & 0xFFFFFFFF, ($l2 + 5448) & 0xFFFFFFFF, 1058985, 0, 7, 0);
if (($addr = $l2 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t624 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t624;
if (($addr = $l2 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t625 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t625;
if (($addr = $l2 + 596) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t626 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t626;
if (($addr = $l2 + 592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t627 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t627;
do {
if (($addr = $l2 + 5448) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t628 = \ord($__bloodpdfEngineM[$addr]);
$t629 = ($t628 < 2);
if ($t629) { break 1; }
F178::run(($l2 + 5448) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 2992, $l7);
__storeI64($l2 + 2984, $l36);
__storeI32($l2 + 2980, $l9);
__storeI32($l2 + 2976, $l8);
F182::run(($l2 + 5688) & 0xFFFFFFFF, ($l2 + 4352) & 0xFFFFFFFF, 1246320);
if (($addr = $l2 + 5688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t630 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t630;
$t631 = $l9;
if ($t631) { break 2; }
$t632 = (((int)((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6) === 0))) === 0);
if ($t632) { break 3; }
F208::run(($l2 + 472) & 0xFFFFFFFF, $l22);
if (($addr = $l2 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t633 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t633;
__storeI64($l2 + 5568, $l6);
if (($addr = $l2 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t634 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 5560, $t634);
if (($addr = $l2 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t635 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 5552, $t635);
break 4;
} while (false);
do {
if (($addr = $l2 + 5328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t636 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t637 = ($t636 < 1);
if ($t637) { break 1; }
F64::run(($l2 + 5312) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 4408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t638 = \ord($__bloodpdfEngineM[$addr]);
$t639 = ($t638 < 2);
if ($t639) { break 1; }
F178::run(($l2 + 4408) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 4520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t640 = \ord($__bloodpdfEngineM[$addr]);
$t641 = ($t640 < 2);
if ($t641) { break 5; }
F178::run(($l2 + 4520) & 0xFFFFFFFF);
break 5;
} while (false);
$l25 = __fdiv(($l22 * (100.0)), $l21);
F182::run(($l2 + 5392) & 0xFFFFFFFF, ($l2 + 2608) & 0xFFFFFFFF, 1248216);
F189::run(($l2 + 568) & 0xFFFFFFFF, ($l2 + 5392) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t642 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t642;
__storeI64($l2 + 5544, $l29);
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t643 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 5536, $t643);
if (($addr = $l2 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t644 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 5528, $t644);
do {
if (($addr = $l2 + 5392) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t645 = \ord($__bloodpdfEngineM[$addr]);
$t646 = ($t645 < 2);
if ($t646) { break 1; }
F178::run(($l2 + 5392) & 0xFFFFFFFF);
} while (false);
F208::run(($l2 + 544) & 0xFFFFFFFF, $l22);
if (($addr = $l2 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t647 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t647;
__storeI64($l2 + 3800, $l33);
if (($addr = $l2 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t648 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 3792, $t648);
if (($addr = $l2 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t649 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 3784, $t649);
F208::run(($l2 + 520) & 0xFFFFFFFF, $l25);
if (($addr = $l2 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t650 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t650;
__storeI64($l2 + 5760, $l30);
if (($addr = $l2 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t651 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 5752, $t651);
if (($addr = $l2 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t652 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 5744, $t652);
F223::run(($l2 + 496) & 0xFFFFFFFF, ($l2 + 5688) & 0xFFFFFFFF, ($l2 + 5528) & 0xFFFFFFFF, ($l2 + 4744) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, ($l2 + 5744) & 0xFFFFFFFF);
if (($addr = $l2 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t653 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t653;
if (($addr = $l2 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t654 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t654;
if (($addr = $l2 + 500) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t655 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t655;
if (($addr = $l2 + 496) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t656 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t656;
do {
$t657 = ($l33 < 1);
if ($t657) { break 1; }
F64::run(($l2 + 3784) & 0xFFFFFFFF);
} while (false);
do {
$t658 = ($l30 < 1);
if ($t658) { break 1; }
F64::run(($l2 + 5744) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 5552, $l10);
__storeI32($l2 + 5556, $l14);
__storeI64($l2 + 5560, $l48);
__storeI64($l2 + 5568, $l6);
do {
$t659 = ($l29 < 1);
if ($t659) { break 1; }
F64::run(($l2 + 5528) & 0xFFFFFFFF);
} while (false);
$t660 = ($l9 === 1);
if ($t660) { break 2; }
F178::run(($l2 + 5688) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l2 + 4760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t661 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t661;
__storeI64($l2 + 5568, $l6);
if (($addr = $l2 + 4752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t662 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 5560, $t662);
if (($addr = $l2 + 4744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t663 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 5552, $t663);
do {
$t664 = ($l6 > 0);
if ($t664) { break 1; }
$t665 = ($l6 !== -5764607523034234880);
if ($t665) { break 2; }
} while (false);
F73::run(($l2 + 5552) & 0xFFFFFFFF);
if (($addr = $l2 + 5568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t666 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t666;
} while (false);
if (($addr = $l2 + 5568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t667 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 3888, $t667);
if (($addr = $l2 + 5560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t668 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t668;
__storeI64($l2 + 3880, $l29);
if (($addr = $l2 + 5552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t669 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 3872, $t669);
do {
do {
$t670 = (((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l29) !== 0);
if ($t670) { break 1; }
do {
if (($addr = $l2 + 3888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t671 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t672 = ($t671 < 1);
if ($t672) { break 1; }
F64::run(($l2 + 3872) & 0xFFFFFFFF);
} while (false);
$t673 = ($l7 < 1);
if ($t673) { break 3; }
$l8 = ($l2 + 2976) & 0xFFFFFFFF;
break 2;
} while (false);
$t674 = F221::run(($l2 + 4816) & 0xFFFFFFFF, 1245840, 12.0);
$t675 = F221::run(($l2 + 4352) & 0xFFFFFFFF, 1245840, $t674);
$l22 = $t675;
$l25 = ($l47 + $l43) * (0.5);
$t676 = F218::run($l25);
$l47 = $t676;
$l9 = 0;
do {
do {
do {
$l14 = (int)(($l7 < -6917529027641081856));
$t677 = ((($l14) ? (((($l7 >> 56) & 255)) & 31) : $l36) !== 6);
if ($t677) { break 1; }
$l8 = ($l14) ? (($l2 + 2976) & 0xFFFFFFFF) : $l8;
$t678 = F21::run($l8, 1053570, 6);
$t679 = ($t678 === 0);
if ($t679) { break 2; }
$t680 = F21::run($l8, 1058999, 6);
$l9 = (int)(($t680 === 0));
} while (false);
do {
$t681 = ($l7 < 1);
if ($t681) { break 1; }
F64::run(($l2 + 2976) & 0xFFFFFFFF);
} while (false);
$t682 = ($l9 === 0);
if ($t682) { break 2; }
F224::run(($l2 + 360) & 0xFFFFFFFF, $l42, $l44, $l41, $l25);
if (($addr = $l2 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t683 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t684 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F204::run(($l2 + 5504) & 0xFFFFFFFF, ($l2 + 3872) & 0xFFFFFFFF, $t683, $t684, 1247160, ($l2 + 4352) & 0xFFFFFFFF, ($l2 + 4816) & 0xFFFFFFFF, $l22, 1247232);
if (($addr = $l2 + 3888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t685 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t686 = ($t685 < 1);
if ($t686) { break 4; }
$l8 = ($l2 + 3872) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t687 = ($l7 < 1);
if ($t687) { break 1; }
F64::run(($l2 + 2976) & 0xFFFFFFFF);
} while (false);
F204::run(($l2 + 5504) & 0xFFFFFFFF, ($l2 + 3872) & 0xFFFFFFFF, $l42, $l44, 1247160, ($l2 + 4352) & 0xFFFFFFFF, ($l2 + 4816) & 0xFFFFFFFF, $l22, 1247232);
if (($addr = $l2 + 3888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t688 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t689 = ($t688 < 1);
if ($t689) { break 3; }
$l8 = ($l2 + 3872) & 0xFFFFFFFF;
break 2;
} while (false);
F182::run(($l2 + 5336) & 0xFFFFFFFF, ($l2 + 2608) & 0xFFFFFFFF, 1216576);
F182::run(($l2 + 5208) & 0xFFFFFFFF, ($l2 + 5336) & 0xFFFFFFFF, 1246704);
do {
if (($addr = $l2 + 5336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t690 = \ord($__bloodpdfEngineM[$addr]);
$t691 = ($t690 < 2);
if ($t691) { break 1; }
F178::run(($l2 + 5336) & 0xFFFFFFFF);
} while (false);
$t692 = F195::run(($l2 + 5208) & 0xFFFFFFFF, 15.0);
$l43 = $t692;
do {
if (($addr = $l2 + 5208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t693 = \ord($__bloodpdfEngineM[$addr]);
$t694 = ($t693 < 2);
if ($t694) { break 1; }
F178::run(($l2 + 5208) & 0xFFFFFFFF);
} while (false);
$l8 = (int)(($l47 >= (0.0)));
F224::run(($l2 + 456) & 0xFFFFFFFF, $l42, $l44, $l15 + $l43, $l25);
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t695 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t695;
if (($addr = $l2 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t696 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t696;
F182::run(($l2 + 5632) & 0xFFFFFFFF, ($l2 + 2608) & 0xFFFFFFFF, 1216576);
F182::run(($l2 + 5152) & 0xFFFFFFFF, ($l2 + 5632) & 0xFFFFFFFF, 1246248);
if (($addr = $l2 + 5160) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t697 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 5152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t698 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t698;
$l14 = (($l9 === 1)) ? $t697 : 2;
$l14 = ((int)((($l14 & 255) === 2))) | $l14;
do {
$t699 = ($l9 < 2);
if ($t699) { break 1; }
F178::run(($l2 + 5152) & 0xFFFFFFFF);
} while (false);
$l43 = ($l8) ? (1.0) : (-1.0);
$l50 = 3.0;
do {
$l9 = $l14 & 1;
$t700 = ($l9 === 0);
if ($t700) { break 1; }
$t701 = F221::run(($l2 + 5632) & 0xFFFFFFFF, 1216816, 10.0);
$l50 = $t701 + (3.0);
} while (false);
__storeI64($l2 + 5816, 0);
__storeI32($l2 + 5804, 0);
$l8 = (int)(($l43 > (0.0)));
__storeI64($l2 + 5808, ($l8) ? 5 : 3);
__storeI32($l2 + 5800, ($l8) ? 1050812 : 1059339);
$t702 = F225::run(($l2 + 3872) & 0xFFFFFFFF);
$l51 = ($l22 * (__u64tof($t702))) * (0.56);
do {
do {
$t703 = ($l8 === 0);
if ($t703) { break 1; }
$l51 = ($l12 - $l51) + (-3.0);
$l51 = (($l51 < (3.0))) ? (3.0) : $l51;
$l50 = $l49 + $l50;
$l50 = (($l50 < (3.0))) ? (3.0) : ((($l50 > $l51)) ? $l51 : $l50);
break 2;
} while (false);
$l51 = $l51 + (3.0);
$l51 = (($l51 > (3.0))) ? $l51 : (3.0);
$l50 = $l49 - $l50;
$l50 = (($l50 < $l51)) ? $l51 : ((($l50 > $l37)) ? $l37 : $l50);
} while (false);
$l49 = $l22 * (0.75);
$l51 = $l11 + ($l22 * (-0.35));
$l47 = (($l47 < $l49)) ? $l49 : ((($l47 > $l51)) ? $l51 : $l47);
do {
do {
do {
$t704 = ($l9 === 0);
if ($t704) { break 1; }
F224::run(($l2 + 440) & 0xFFFFFFFF, $l42, $l44, $l15, $l25);
if (($addr = $l2 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t705 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t705;
if (($addr = $l2 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t706 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l51 = $t706;
$t707 = F221::run(($l2 + 5632) & 0xFFFFFFFF, 1246704, 15.0);
F224::run(($l2 + 424) & 0xFFFFFFFF, $l42, $l44, $l15 + $t707, $l25);
if (($addr = $l2 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t708 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t708;
if (($addr = $l2 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t709 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l52 = $t709;
F182::run(($l2 + 3784) & 0xFFFFFFFF, ($l2 + 5632) & 0xFFFFFFFF, 1246344);
F187::run(($l2 + 5504) & 0xFFFFFFFF, 1216864);
F222::run(($l2 + 5504) & 0xFFFFFFFF, $l51);
F99::run(($l2 + 5504) & 0xFFFFFFFF, 44);
F222::run(($l2 + 5504) & 0xFFFFFFFF, $l49);
F99::run(($l2 + 5504) & 0xFFFFFFFF, 32);
F222::run(($l2 + 5504) & 0xFFFFFFFF, $l52);
F99::run(($l2 + 5504) & 0xFFFFFFFF, 44);
F222::run(($l2 + 5504) & 0xFFFFFFFF, $l25);
F99::run(($l2 + 5504) & 0xFFFFFFFF, 32);
F222::run(($l2 + 5504) & 0xFFFFFFFF, $l50 + ($l43 * (-3.0)));
F99::run(($l2 + 5504) & 0xFFFFFFFF, 44);
F222::run(($l2 + 5504) & 0xFFFFFFFF, $l47);
F187::run(($l2 + 5504) & 0xFFFFFFFF, 1232488);
F182::run(($l2 + 5744) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 1245264);
F189::run(($l2 + 400) & 0xFFFFFFFF, ($l2 + 5744) & 0xFFFFFFFF, 1060032, 0, 7, 0);
if (($addr = $l2 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t710 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t710;
__storeI64($l2 + 3104, $l6);
if (($addr = $l2 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t711 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 3096, $t711);
if (($addr = $l2 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t712 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 3088, $t712);
do {
if (($addr = $l2 + 5744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t713 = \ord($__bloodpdfEngineM[$addr]);
$t714 = ($t713 < 2);
if ($t714) { break 1; }
F178::run(($l2 + 5744) & 0xFFFFFFFF);
} while (false);
F190::run(($l2 + 376) & 0xFFFFFFFF, ($l2 + 3088) & 0xFFFFFFFF);
if (($addr = $l2 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t715 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t715;
__storeI64($l2 + 3048, $l7);
if (($addr = $l2 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t716 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 3040, $t716);
if (($addr = $l2 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t717 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 3032, $t717);
do {
$t718 = ($l6 < 1);
if ($t718) { break 1; }
F64::run(($l2 + 3088) & 0xFFFFFFFF);
} while (false);
F187::run(($l2 + 5504) & 0xFFFFFFFF, ($l2 + 3032) & 0xFFFFFFFF);
do {
$t719 = ($l7 < 1);
if ($t719) { break 1; }
F64::run(($l2 + 3032) & 0xFFFFFFFF);
} while (false);
F187::run(($l2 + 5504) & 0xFFFFFFFF, 1232752);
$t720 = F221::run(($l2 + 3784) & 0xFFFFFFFF, 1246992, 1.0);
$l25 = $t720;
do {
if (($addr = $l2 + 3784) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t721 = \ord($__bloodpdfEngineM[$addr]);
$t722 = ($t721 < 2);
if ($t722) { break 1; }
F178::run(($l2 + 3784) & 0xFFFFFFFF);
} while (false);
F222::run(($l2 + 5504) & 0xFFFFFFFF, $l25);
F187::run(($l2 + 5504) & 0xFFFFFFFF, 1232704);
if (($addr = $l2 + 5632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t723 = \ord($__bloodpdfEngineM[$addr]);
$t724 = ($t723 >= 2);
if ($t724) { break 2; }
break 3;
} while (false);
if (($addr = $l2 + 5632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t725 = \ord($__bloodpdfEngineM[$addr]);
$t726 = ($t725 < 2);
if ($t726) { break 2; }
} while (false);
F178::run(($l2 + 5632) & 0xFFFFFFFF);
} while (false);
F204::run(($l2 + 5504) & 0xFFFFFFFF, ($l2 + 3872) & 0xFFFFFFFF, $l50, $l47, ($l2 + 5800) & 0xFFFFFFFF, ($l2 + 4352) & 0xFFFFFFFF, ($l2 + 4816) & 0xFFFFFFFF, $l22, 1247232);
if (($addr = $l2 + 3888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t727 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t728 = ($t727 <= 0);
if ($t728) { break 2; }
$l8 = ($l2 + 3872) & 0xFFFFFFFF;
} while (false);
F64::run($l8);
} while (false);
do {
$t729 = ($l5 < 1);
if ($t729) { break 1; }
F64::run(($l2 + 4744) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 4352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t730 = \ord($__bloodpdfEngineM[$addr]);
$t731 = ($t730 < 2);
if ($t731) { break 1; }
F178::run(($l2 + 4352) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 3200) & 0xFFFFFFFF, ($l2 + 2608) & 0xFFFFFFFF, 1234632);
F193::run(($l2 + 3784) & 0xFFFFFFFF, ($l2 + 3200) & 0xFFFFFFFF, $l3);
do {
if (($addr = $l2 + 3200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t732 = \ord($__bloodpdfEngineM[$addr]);
$t733 = ($t732 < 2);
if ($t733) { break 1; }
F178::run(($l2 + 3200) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 3144) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 56);
F189::run(($l2 + 336) & 0xFFFFFFFF, ($l2 + 3144) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t734 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t734;
if (($addr = $l2 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t735 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t735;
if (($addr = $l2 + 340) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t736 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t736;
if (($addr = $l2 + 336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t737 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t737;
do {
if (($addr = $l2 + 3144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t738 = \ord($__bloodpdfEngineM[$addr]);
$t739 = ($t738 < 2);
if ($t739) { break 1; }
F178::run(($l2 + 3144) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 5292, $l8);
__storeI32($l2 + 5288, $l9);
__storeI64($l2 + 5304, $l5);
__storeI64($l2 + 5296, $l6);
do {
$t740 = (((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6) === 0);
if ($t740) { break 1; }
F226::run(($l2 + 5504) & 0xFFFFFFFF, ($l2 + 2608) & 0xFFFFFFFF, ($l2 + 5288) & 0xFFFFFFFF, $l42, $l44, $l46, $l23, $l15, ($l2 + 4816) & 0xFFFFFFFF, 1247232);
if (($addr = $l2 + 5304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t741 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t742 = ($t741 < 1);
if ($t742) { break 2; }
F64::run(($l2 + 5288) & 0xFFFFFFFF);
break 2;
} while (false);
$t743 = ($l5 < 1);
if ($t743) { break 1; }
F64::run(($l2 + 5288) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t744 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 5512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t745 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t745;
$t746 = __ltu64(((\is_int($v64 = $t744 + $l6) ? $v64 : __add64($t744, $l6))), 16777217);
if ($t746) { break 3; }
do {
if (($addr = $l2 + 4816) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t747 = \ord($__bloodpdfEngineM[$addr]);
$t748 = ($t747 < 2);
if ($t748) { break 1; }
F178::run(($l2 + 4816) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 4872) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t749 = \ord($__bloodpdfEngineM[$addr]);
$t750 = ($t749 < 2);
if ($t750) { break 1; }
F178::run(($l2 + 4872) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 4928) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t751 = \ord($__bloodpdfEngineM[$addr]);
$t752 = ($t751 < 2);
if ($t752) { break 2; }
} while (false);
F178::run(($l2 + 4928) & 0xFFFFFFFF);
} while (false);
F178::run(($l2 + 5096) & 0xFFFFFFFF);
if (($addr = $l2 + 5504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t753 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t753;
F212::run(($l2 + 2816) & 0xFFFFFFFF, (($l6 === 0)) ? 1298688 : $l1, $l6);
if (($addr = $l2 + 5520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t754 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t755 = ($t754 === 0);
if ($t755) { break 6; }
F85::run($l1);
break 6;
} while (false);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l19 = $l19 + $l45;
continue 1;
}
} while (false);
F178::run(($l2 + 5096) & 0xFFFFFFFF);
break 3;
} while (false);
F182::run(($l2 + 1688) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1216336);
F192::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 1688) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t756 = \ord($__bloodpdfEngineM[$addr]);
$t757 = ($t756 < 2);
if ($t757) { break 1; }
F178::run(($l2 + 1688) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 3784) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1247616);
do {
do {
do {
do {
if (($addr = $l2 + 3784) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t758 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t758;
$t759 = ($l1 !== 5);
if ($t759) { break 1; }
F182::run(($l2 + 5392) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 1246248);
if (($addr = $l2 + 5400) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t760 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 5392) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t761 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t761;
$l8 = (($l1 === 1)) ? $t760 : 2;
$l8 = ((int)((($l8 & 255) === 2))) | $l8;
do {
$t762 = ($l1 < 2);
if ($t762) { break 1; }
F178::run(($l2 + 5392) & 0xFFFFFFFF);
} while (false);
$t763 = $l8 & 1;
if ($t763) { break 2; }
$l1 = ($l2 + 3784) & 0xFFFFFFFF;
break 3;
} while (false);
$t764 = ($l1 < 2);
if ($t764) { break 3; }
$l1 = ($l2 + 3784) & 0xFFFFFFFF;
break 2;
} while (false);
F182::run(($l2 + 5744) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1245480);
F182::run(($l2 + 5688) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 1245480);
F182::run(($l2 + 5336) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 1233720);
F189::run(($l2 + 1264) & 0xFFFFFFFF, ($l2 + 5336) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 1280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t765 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t765;
__storeI64($l2 + 4536, $l5);
if (($addr = $l2 + 1272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t766 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4528, $t766);
if (($addr = $l2 + 1264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t767 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4520, $t767);
do {
if (($addr = $l2 + 5336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t768 = \ord($__bloodpdfEngineM[$addr]);
$t769 = ($t768 < 2);
if ($t769) { break 1; }
F178::run(($l2 + 5336) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 5208) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 1216696);
F189::run(($l2 + 1240) & 0xFFFFFFFF, ($l2 + 5208) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t770 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4480, $t770);
if (($addr = $l2 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t771 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4472, $t771);
if (($addr = $l2 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t772 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4464, $t772);
do {
if (($addr = $l2 + 5208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t773 = \ord($__bloodpdfEngineM[$addr]);
$t774 = ($t773 < 2);
if ($t774) { break 1; }
F178::run(($l2 + 5208) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 5632) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 1216960);
F182::run(($l2 + 5152) & 0xFFFFFFFF, ($l2 + 5688) & 0xFFFFFFFF, 1245840);
$t775 = F195::run(($l2 + 5152) & 0xFFFFFFFF, 18.0);
$l21 = $t775;
do {
if (($addr = $l2 + 5152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t776 = \ord($__bloodpdfEngineM[$addr]);
$t777 = ($t776 < 2);
if ($t777) { break 1; }
F178::run(($l2 + 5152) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 5096) & 0xFFFFFFFF, ($l2 + 5632) & 0xFFFFFFFF, 1245840);
$t778 = F195::run(($l2 + 5096) & 0xFFFFFFFF, 12.0);
$l22 = $t778;
do {
if (($addr = $l2 + 5096) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t779 = \ord($__bloodpdfEngineM[$addr]);
$t780 = ($t779 < 2);
if ($t780) { break 1; }
F178::run(($l2 + 5096) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 4472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t781 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t781;
if (($addr = $l2 + 4480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t782 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t782;
F182::run(($l2 + 5576) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 1245288);
$l1 = 0;
F189::run(($l2 + 1216) & 0xFFFFFFFF, ($l2 + 5576) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t783 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t783;
__storeI64($l2 + 4424, $l3);
if (($addr = $l2 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t784 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t784;
__storeI64($l2 + 4416, $l7);
if (($addr = $l2 + 1220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t785 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 4412, $t785);
if (($addr = $l2 + 1216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t786 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t786;
__storeI32($l2 + 4408, $l9);
$l8 = (int)((((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l6) === 0));
$l15 = ($l21 + $l22) + (6.0);
do {
do {
$l4 = __add64(((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l7), -5);
$t787 = ((1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t787) { break 1; }
do {
do {
$t788 = ($l4 & 0xFFFFFFFF);
if ($t788 === 0) { break 2; } elseif ($t788 === 1) { break 1; } else { break 2; }
} while (false);
$t789 = F21::run((($l3 < -6917529027641081856)) ? (($l2 + 4408) & 0xFFFFFFFF) : $l9, 1053570, 6);
$t790 = $t789;
if ($t790) { break 2; }
$l4 = 6;
$l1 = 1058519;
$t791 = ($l3 < 1);
if ($t791) { break 3; }
F64::run(($l2 + 4408) & 0xFFFFFFFF);
break 3;
} while (false);
$t792 = F21::run((($l3 < -6917529027641081856)) ? (($l2 + 4408) & 0xFFFFFFFF) : $l9, 1051657, 5);
$l1 = (int)(($t792 === 0));
} while (false);
do {
$t793 = ($l3 < 1);
if ($t793) { break 1; }
F64::run(($l2 + 4408) & 0xFFFFFFFF);
} while (false);
$l4 = ($l1) ? 3 : 5;
$l1 = ($l1) ? 1059339 : 1050812;
} while (false);
$l23 = ($l8) ? $l21 : $l15;
__storeI64($l2 + 4368, 0);
__storeI64($l2 + 4360, $l4);
__storeI32($l2 + 4356, 0);
__storeI32($l2 + 4352, $l1);
$t794 = F227::run(($l2 + 5576) & 0xFFFFFFFF, $l12, 0.0, 6.0);
$l15 = $t794;
do {
if (($addr = $l2 + 5576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t795 = \ord($__bloodpdfEngineM[$addr]);
$t796 = ($t795 < 2);
if ($t796) { break 1; }
F178::run(($l2 + 5576) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 5040) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 1246560);
F178::run(($l2 + 3784) & 0xFFFFFFFF);
$t797 = F227::run(($l2 + 5040) & 0xFFFFFFFF, $l11, $l23, 6.0);
$l23 = $t797;
do {
if (($addr = $l2 + 5040) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t798 = \ord($__bloodpdfEngineM[$addr]);
$t799 = ($t798 < 2);
if ($t799) { break 1; }
F178::run(($l2 + 5040) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l2 + 4816) & 0xFFFFFFFF, 0, 48);
__storeI64($l2 + 5008, 0);
__storeI64($l2 + 5000, 4);
__storeI32($l2 + 4996, 0);
__storeI32($l2 + 4992, 1059370);
__storeI328($l2 + 4984, 3);
F206::run(($l2 + 4816) & 0xFFFFFFFF, 1233816, ($l2 + 4984) & 0xFFFFFFFF);
F178::run(($l2 + 4984) & 0xFFFFFFFF);
F228::run(($l2 + 4928) & 0xFFFFFFFF, $l21);
F206::run(($l2 + 4816) & 0xFFFFFFFF, 1245840, ($l2 + 4928) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 4928) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t800 = \ord($__bloodpdfEngineM[$addr]);
$t801 = ($t800 < 2);
if ($t801) { break 1; }
F178::run(($l2 + 4928) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 4832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t802 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4896, $t802);
if (($addr = $l2 + 4824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t803 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4888, $t803);
if (($addr = $l2 + 4816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t804 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4880, $t804);
if (($addr = $l2 + 4840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t805 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4904, $t805);
if (($addr = $l2 + 4848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t806 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4912, $t806);
if (($addr = $l2 + 4856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t807 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4920, $t807);
__storeI328($l2 + 4872, 5);
F210::run(($l2 + 5448) & 0xFFFFFFFF, ($l2 + 5744) & 0xFFFFFFFF, ($l2 + 4872) & 0xFFFFFFFF);
F178::run(($l2 + 4872) & 0xFFFFFFFF);
F204::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 4520) & 0xFFFFFFFF, $l15, ($l21 * (0.5)) + $l23, ($l2 + 4352) & 0xFFFFFFFF, ($l2 + 5688) & 0xFFFFFFFF, ($l2 + 5448) & 0xFFFFFFFF, $l21, 1216264);
do {
if (($addr = $l2 + 5448) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t808 = \ord($__bloodpdfEngineM[$addr]);
$t809 = ($t808 < 2);
if ($t809) { break 1; }
F178::run(($l2 + 5448) & 0xFFFFFFFF);
if (($addr = $l2 + 4536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t810 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t810;
} while (false);
do {
$t811 = ($l5 < 1);
if ($t811) { break 1; }
F64::run(($l2 + 4520) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 5688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t812 = \ord($__bloodpdfEngineM[$addr]);
$t813 = ($t812 < 2);
if ($t813) { break 1; }
F178::run(($l2 + 5688) & 0xFFFFFFFF);
} while (false);
F204::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 4464) & 0xFFFFFFFF, $l15, ($l22 * (0.5)) + (($l21 + $l23) + (6.0)), ($l2 + 4352) & 0xFFFFFFFF, ($l2 + 5632) & 0xFFFFFFFF, ($l2 + 5744) & 0xFFFFFFFF, $l22, 1216432);
do {
if (($addr = $l2 + 4368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t814 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t815 = ($t814 < 1);
if ($t815) { break 1; }
F64::run(($l2 + 4352) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 5632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t816 = \ord($__bloodpdfEngineM[$addr]);
$t817 = ($t816 < 2);
if ($t817) { break 1; }
F178::run(($l2 + 5632) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 4480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t818 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t819 = ($t818 < 1);
if ($t819) { break 1; }
F64::run(($l2 + 4464) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 5744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t820 = \ord($__bloodpdfEngineM[$addr]);
$t821 = ($t820 <= 1);
if ($t821) { break 2; }
$l1 = ($l2 + 5744) & 0xFFFFFFFF;
} while (false);
F178::run($l1);
} while (false);
F182::run(($l2 + 4520) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1245624);
do {
do {
do {
if (($addr = $l2 + 4520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t822 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t822;
$t823 = ($l1 !== 5);
if ($t823) { break 1; }
F182::run(($l2 + 4464) & 0xFFFFFFFF, ($l2 + 4520) & 0xFFFFFFFF, 1246248);
if (($addr = $l2 + 4472) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t824 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 4464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t825 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t825;
$l8 = (($l1 === 1)) ? $t824 : 2;
$l8 = ((int)((($l8 & 255) === 2))) | $l8;
do {
$t826 = ($l1 < 2);
if ($t826) { break 1; }
F178::run(($l2 + 4464) & 0xFFFFFFFF);
} while (false);
$t827 = (($l8 & 1) === 0);
if ($t827) { break 2; }
__storeI64($l2 + 4312, 0);
__storeI64($l2 + 4304, 0);
__storeI64($l2 + 4296, 0);
$l9 = ((($l2 + 4408) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l10 = ((($l2 + 4352) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l29 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t828 = F184::run(($l2 + 2840) & 0xFFFFFFFF);
$t829 = !(($l29 ^ \PHP_INT_MIN) < ($t828 ^ \PHP_INT_MIN));
if ($t829) { break 1; }
F193::run(($l2 + 3784) & 0xFFFFFFFF, ($l2 + 2840) & 0xFFFFFFFF, $l29);
F182::run(($l2 + 5392) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 1246128);
F189::run(($l2 + 1000) & 0xFFFFFFFF, ($l2 + 5392) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t830 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t830;
if (($addr = $l2 + 1008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t831 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t831;
if (($addr = $l2 + 1004) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t832 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t832;
if (($addr = $l2 + 1000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t833 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t833;
do {
if (($addr = $l2 + 5392) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t834 = \ord($__bloodpdfEngineM[$addr]);
$t835 = ($t834 < 2);
if ($t835) { break 1; }
F178::run(($l2 + 5392) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 4244, $l8);
__storeI32($l2 + 4240, $l1);
__storeI64($l2 + 4256, $l3);
__storeI64($l2 + 4248, $l4);
do {
do {
do {
$l14 = (int)(($l3 < -6917529027641081856));
$l4 = ($l14) ? (((($l3 >> 56) & 255)) & 31) : $l4;
$t836 = ($l4 === 9);
if ($t836) { break 1; }
$l8 = 0;
$t837 = ($l4 !== 3);
if ($t837) { break 2; }
$t838 = F21::run(($l14) ? (($l2 + 4240) & 0xFFFFFFFF) : $l1, 1058798, 3);
$t839 = $t838;
if ($t839) { break 2; }
$t840 = ($l3 < 1);
if ($t840) { break 3; }
F64::run(($l2 + 4240) & 0xFFFFFFFF);
break 3;
} while (false);
$t841 = F21::run(($l14) ? (($l2 + 4240) & 0xFFFFFFFF) : $l1, 1060178, 9);
$l8 = (int)(($t841 === 0));
} while (false);
do {
$t842 = ($l3 < 1);
if ($t842) { break 1; }
F64::run(($l2 + 4240) & 0xFFFFFFFF);
} while (false);
$t843 = ($l8 === 0);
if ($t843) { break 4; }
} while (false);
$t844 = (((int)(($l29 === 0))) === 0);
if ($t844) { break 2; }
F182::run(($l2 + 5744) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 1247472);
$l3 = 0;
$t845 = F184::run(($l2 + 5744) & 0xFFFFFFFF);
$l36 = $t845;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t846 = ($l36 === $l3);
if ($t846) { break 1; }
F193::run(($l2 + 5688) & 0xFFFFFFFF, ($l2 + 5744) & 0xFFFFFFFF, $l3);
F182::run(($l2 + 5336) & 0xFFFFFFFF, ($l2 + 5688) & 0xFFFFFFFF, 1248216);
F189::run(($l2 + 880) & 0xFFFFFFFF, ($l2 + 5336) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t847 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t847;
__storeI64($l2 + 4200, $l4);
if (($addr = $l2 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t848 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t848;
__storeI64($l2 + 4192, $l5);
if (($addr = $l2 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t849 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4184, $t849);
do {
if (($addr = $l2 + 5336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t850 = \ord($__bloodpdfEngineM[$addr]);
$t851 = ($t850 < 2);
if ($t851) { break 1; }
F178::run(($l2 + 5336) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 4872) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 1245360);
F182::run(($l2 + 4816) & 0xFFFFFFFF, ($l2 + 5688) & 0xFFFFFFFF, 1245360);
do {
if (($addr = $l2 + 5688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t852 = \ord($__bloodpdfEngineM[$addr]);
$t853 = ($t852 < 2);
if ($t853) { break 1; }
F178::run(($l2 + 5688) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 5208) & 0xFFFFFFFF, ($l2 + 4872) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, ($l2 + 5152) & 0xFFFFFFFF, ($l2 + 4816) & 0xFFFFFFFF, 56);
F210::run(($l2 + 4872) & 0xFFFFFFFF, ($l2 + 5208) & 0xFFFFFFFF, ($l2 + 5152) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 5208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t854 = \ord($__bloodpdfEngineM[$addr]);
$t855 = ($t854 < 2);
if ($t855) { break 1; }
F178::run(($l2 + 5208) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 5152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t856 = \ord($__bloodpdfEngineM[$addr]);
$t857 = ($t856 < 2);
if ($t857) { break 1; }
F178::run(($l2 + 5152) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 5632) & 0xFFFFFFFF, ($l2 + 4872) & 0xFFFFFFFF, 56);
F182::run(($l2 + 4872) & 0xFFFFFFFF, ($l2 + 5632) & 0xFFFFFFFF, 1245264);
do {
if (($addr = $l2 + 5632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t858 = \ord($__bloodpdfEngineM[$addr]);
$t859 = ($t858 < 2);
if ($t859) { break 1; }
F178::run(($l2 + 5632) & 0xFFFFFFFF);
} while (false);
F207::run(($l2 + 856) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, $l3);
if (($addr = $l2 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t860 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t860;
if (($addr = $l2 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t861 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t861;
if (($addr = $l2 + 860) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t862 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t862;
if (($addr = $l2 + 856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t863 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t863;
__copy($__bloodpdfEngineM, ($l2 + 5096) & 0xFFFFFFFF, ($l2 + 4872) & 0xFFFFFFFF, 56);
F189::run(($l2 + 832) & 0xFFFFFFFF, ($l2 + 5096) & 0xFFFFFFFF, $l8, $l1, $l7, $l6);
if (($addr = $l2 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t864 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t864;
__storeI64($l2 + 4144, $l6);
if (($addr = $l2 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t865 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4136, $t865);
if (($addr = $l2 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t866 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4128, $t866);
do {
if (($addr = $l2 + 5096) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t867 = \ord($__bloodpdfEngineM[$addr]);
$t868 = ($t867 < 2);
if ($t868) { break 1; }
F178::run(($l2 + 5096) & 0xFFFFFFFF);
} while (false);
$t869 = (((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5) === 0);
if ($t869) { break 2; }
if (($addr = $l2 + 4128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t870 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t870);
if (($addr = $l2 + 4136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t871 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t871);
if (($addr = $l2 + 4144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t872 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t872);
if (($addr = $l2 + 4200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t873 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4424, $t873);
if (($addr = $l2 + 4192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t874 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4416, $t874);
if (($addr = $l2 + 4184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t875 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4408, $t875);
$t876 = F74::run(($l2 + 4296) & 0xFFFFFFFF, 48, 4137426987);
__copy($__bloodpdfEngineM, $t876, ($l2 + 4408) & 0xFFFFFFFF, 48);
break 3;
} while (false);
do {
if (($addr = $l2 + 5744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t877 = \ord($__bloodpdfEngineM[$addr]);
$t878 = ($t877 < 2);
if ($t878) { break 1; }
F178::run(($l2 + 5744) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 3784) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t879 = \ord($__bloodpdfEngineM[$addr]);
$t880 = ($t879 < 2);
if ($t880) { break 7; }
F178::run(($l2 + 3784) & 0xFFFFFFFF);
break 7;
} while (false);
do {
$t881 = ($l6 < 1);
if ($t881) { break 1; }
F64::run(($l2 + 4128) & 0xFFFFFFFF);
} while (false);
$t882 = ($l4 < 1);
if ($t882) { break 1; }
F64::run(($l2 + 4184) & 0xFFFFFFFF);
} while (false);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
if (($addr = $l2 + 4312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t883 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t883;
if (($addr = $l2 + 4304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t884 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t884;
if (($addr = $l2 + 4296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t885 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t885;
F182::run(($l2 + 3784) & 0xFFFFFFFF, ($l2 + 4520) & 0xFFFFFFFF, 1247472);
F182::run(($l2 + 5576) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1245480);
F182::run(($l2 + 5448) & 0xFFFFFFFF, ($l2 + 4520) & 0xFFFFFFFF, 1245480);
F210::run(($l2 + 5744) & 0xFFFFFFFF, ($l2 + 5576) & 0xFFFFFFFF, ($l2 + 5448) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 5576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t886 = \ord($__bloodpdfEngineM[$addr]);
$t887 = ($t886 < 2);
if ($t887) { break 1; }
F178::run(($l2 + 5576) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 5448) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t888 = \ord($__bloodpdfEngineM[$addr]);
$t889 = ($t888 < 2);
if ($t889) { break 1; }
F178::run(($l2 + 5448) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 5392) & 0xFFFFFFFF, ($l2 + 5744) & 0xFFFFFFFF, 1245840);
$t890 = F195::run(($l2 + 5392) & 0xFFFFFFFF, 12.0);
$l22 = $t890;
do {
if (($addr = $l2 + 5392) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t891 = \ord($__bloodpdfEngineM[$addr]);
$t892 = ($t891 < 2);
if ($t892) { break 1; }
F178::run(($l2 + 5392) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 5336) & 0xFFFFFFFF, ($l2 + 4520) & 0xFFFFFFFF, 1216600);
$t893 = F195::run(($l2 + 5336) & 0xFFFFFFFF, 14.0);
$l15 = $t893;
do {
if (($addr = $l2 + 5336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t894 = \ord($__bloodpdfEngineM[$addr]);
$t895 = ($t894 < 2);
if ($t895) { break 1; }
F178::run(($l2 + 5336) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 5208) & 0xFFFFFFFF, ($l2 + 4520) & 0xFFFFFFFF, 1246680);
$t896 = F195::run(($l2 + 5208) & 0xFFFFFFFF, 10.0);
$l17 = $t896;
do {
if (($addr = $l2 + 5208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t897 = \ord($__bloodpdfEngineM[$addr]);
$t898 = ($t897 < 2);
if ($t898) { break 1; }
F178::run(($l2 + 5208) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 5152) & 0xFFFFFFFF, ($l2 + 4520) & 0xFFFFFFFF, 1216552);
$t899 = F195::run(($l2 + 5152) & 0xFFFFFFFF, 14.0);
$l23 = $t899;
do {
if (($addr = $l2 + 5152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t900 = \ord($__bloodpdfEngineM[$addr]);
$t901 = ($t900 < 2);
if ($t901) { break 1; }
F178::run(($l2 + 5152) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 5096) & 0xFFFFFFFF, ($l2 + 4520) & 0xFFFFFFFF, 1232200);
$l31 = 0;
F189::run(($l2 + 1192) & 0xFFFFFFFF, ($l2 + 5096) & 0xFFFFFFFF, 1055743, 0, 10, 0);
if (($addr = $l2 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t902 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t902;
__storeI64($l2 + 4088, $l3);
if (($addr = $l2 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t903 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t903;
__storeI64($l2 + 4080, $l4);
if (($addr = $l2 + 1196) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t904 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 4076, $t904);
if (($addr = $l2 + 1192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t905 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t905;
__storeI32($l2 + 4072, $l1);
do {
if (($addr = $l2 + 5096) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t906 = \ord($__bloodpdfEngineM[$addr]);
$t907 = ($t906 < 2);
if ($t907) { break 1; }
F178::run(($l2 + 5096) & 0xFFFFFFFF);
} while (false);
do {
$l8 = (int)(($l3 < -6917529027641081856));
$t908 = ((($l8) ? (((($l3 >> 56) & 255)) & 31) : $l4) !== 8);
if ($t908) { break 1; }
$t909 = __loadI64((($l8) ? (($l2 + 4072) & 0xFFFFFFFF) : $l1));
$l31 = (int)(($t909 === 7809632533413520758));
} while (false);
do {
$t910 = ($l3 < 1);
if ($t910) { break 1; }
F64::run(($l2 + 4072) & 0xFFFFFFFF);
} while (false);
$t911 = F196::run($l17, $l22);
$l18 = $t911;
__storeI64($l2 + 4888, 0);
__storeI64($l2 + 4880, 0);
__storeI64($l2 + 4872, 0);
$l29 = $l6;
do {
if (($addr = $l2 + 3784) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t912 = \ord($__bloodpdfEngineM[$addr]);
$l32 = $t912;
$t913 = ($l32 !== 4);
if ($t913) { break 1; }
$t914 = F184::run(($l2 + 3784) & 0xFFFFFFFF);
$l29 = $t914;
} while (false);
$l16 = $l15 + (5.0);
$l13 = (int)(($l32 === 4));
$l7 = 0;
$l20 = 0.0;
$l19 = 0.0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t915 = ($l7 === $l29);
if ($t915) { break 1; }
$l3 = $l7;
$t916 = ($l13 === 0);
if ($t916) { break 4; }
F193::run(($l2 + 5040) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, $l7);
F189::run(($l2 + 1168) & 0xFFFFFFFF, ($l2 + 5040) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t917 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t917;
if (($addr = $l2 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t918 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t918;
if (($addr = $l2 + 1172) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t919 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t919;
if (($addr = $l2 + 1168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t920 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t920;
do {
if (($addr = $l2 + 5040) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t921 = \ord($__bloodpdfEngineM[$addr]);
$t922 = ($t921 < 2);
if ($t922) { break 1; }
F178::run(($l2 + 5040) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 4820, $l8);
__storeI64($l2 + 4832, $l36);
__storeI64($l2 + 4824, $l3);
$l8 = (int)(($l36 < -6917529027641081856));
$l5 = ($l8) ? (((($l36 >> 56) & 255)) & 31) : $l3;
$l9 = ($l5 & 0xFFFFFFFF);
__storeI32($l2 + 4816, $l1);
$l14 = ($l8) ? (($l2 + 4816) & 0xFFFFFFFF) : $l1;
$l3 = 0;
$l1 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t923 = ($l6 === $l3);
if ($t923) { break 3; }
do {
$t924 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l4 = $t924;
$t925 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l8 = (int)(($l4 < -6917529027641081856));
$t926 = ((($l8) ? (((($l4 >> 56) & 255)) & 31) : $t925) !== $l5);
if ($t926) { break 1; }
$t927 = ($l5 === 0);
if ($t927) { break 5; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t928 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t929 = F21::run(($l8) ? $l1 : $t928, $l14, $l9);
$t930 = ($t929 === 0);
if ($t930) { break 5; }
} while (false);
$l1 = ($l1 + 48) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
do {
$t931 = ($l32 < 2);
if ($t931) { break 1; }
F178::run(($l2 + 3784) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 4984) & 0xFFFFFFFF, ($l2 + 4520) & 0xFFFFFFFF, 1245288);
$t932 = F227::run(($l2 + 4984) & 0xFFFFFFFF, $l12, $l19, ($l12 - $l19) * (0.5));
$l24 = $t932;
do {
if (($addr = $l2 + 4984) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t933 = \ord($__bloodpdfEngineM[$addr]);
$t934 = ($t933 < 2);
if ($t934) { break 1; }
F178::run(($l2 + 4984) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 5688) & 0xFFFFFFFF, ($l2 + 4520) & 0xFFFFFFFF, 1245024);
$t935 = F229::run(($l2 + 2896) & 0xFFFFFFFF);
$l21 = $t935;
F182::run(($l2 + 5632) & 0xFFFFFFFF, ($l2 + 4520) & 0xFFFFFFFF, 1246560);
F178::run(($l2 + 4520) & 0xFFFFFFFF);
if (($addr = $l2 + 5688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t936 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t936;
$t937 = ($l1 === 0);
if ($t937) { break 6; }
do {
if (($addr = $l2 + 5632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t938 = \ord($__bloodpdfEngineM[$addr]);
$t939 = ($t938 < 2);
if ($t939) { break 1; }
F178::run(($l2 + 5632) & 0xFFFFFFFF);
} while (false);
$t940 = F215::run(($l2 + 5688) & 0xFFFFFFFF, $l11, 6.0);
$l21 = $t940;
do {
$t941 = ($l1 === 1);
if ($t941) { break 1; }
F178::run(($l2 + 5688) & 0xFFFFFFFF);
} while (false);
$l12 = ($l11 - $l21) - $l20;
break 7;
} while (false);
$t942 = ($l36 < 1);
if ($t942) { break 3; }
F64::run(($l2 + 4816) & 0xFFFFFFFF);
break 3;
} while (false);
$t943 = ($l36 < 1);
if ($t943) { break 1; }
F64::run(($l2 + 4816) & 0xFFFFFFFF);
} while (false);
$t944 = !(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t944) { break 1; }
if (($addr = $l2 + 4880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t945 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = (($t945 === 0)) ? (0.0) : $l23;
$t946 = F225::run(($l10 + (__mul32((($l3 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF);
$l24 = $l16 + (($l22 * (__u64tof($t946))) * (0.58));
do {
do {
$t947 = ($l31 === 0);
if ($t947) { break 1; }
$t948 = F196::run($l19, $l24);
$l19 = $t948;
break 2;
} while (false);
$l19 = $l21 + ($l19 + $l24);
} while (false);
$t949 = F74::run(($l2 + 4872) & 0xFFFFFFFF, 8, 3814884723);
__storeI64($t949, $l3);
$l20 = ($l31) ? (($l18 + $l20) + $l21) : $l18;
} while (false);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
continue 1;
}
} while (false);
$l1 = 0;
F189::run(($l2 + 1144) & 0xFFFFFFFF, ($l2 + 5632) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t950 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t950;
__storeI64($l2 + 4032, $l3);
if (($addr = $l2 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t951 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t951;
__storeI64($l2 + 4024, $l4);
if (($addr = $l2 + 1148) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t952 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 4020, $t952);
if (($addr = $l2 + 1144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t953 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t953;
__storeI32($l2 + 4016, $l8);
do {
$l9 = (int)(($l3 < -6917529027641081856));
$t954 = ((($l9) ? (((($l3 >> 56) & 255)) & 31) : $l4) !== 3);
if ($t954) { break 1; }
$t955 = F21::run(($l9) ? (($l2 + 4016) & 0xFFFFFFFF) : $l8, 1054172, 3);
$l1 = (int)(($t955 === 0));
} while (false);
do {
$t956 = ($l3 < 1);
if ($t956) { break 1; }
F64::run(($l2 + 4016) & 0xFFFFFFFF);
} while (false);
$l12 = $l21 + (6.0);
do {
$t957 = ($l1 === 0);
if ($t957) { break 1; }
if (($addr = $l2 + 5632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t958 = \ord($__bloodpdfEngineM[$addr]);
$t959 = ($t958 < 2);
if ($t959) { break 2; }
F178::run(($l2 + 5632) & 0xFFFFFFFF);
break 2;
} while (false);
$t960 = F227::run(($l2 + 5632) & 0xFFFFFFFF, $l11, $l20, $l12);
$l12 = $t960;
if (($addr = $l2 + 5632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t961 = \ord($__bloodpdfEngineM[$addr]);
$t962 = ($t961 <= 1);
if ($t962) { break 1; }
F178::run(($l2 + 5632) & 0xFFFFFFFF);
} while (false);
$l28 = $l23 + $l18;
$l20 = $l17 * (0.5);
$l11 = $l18 * (0.5);
if (($addr = $l2 + 4872) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t963 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t963;
if (($addr = $l2 + 4880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t964 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t964;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = $l11 + $l12;
$l19 = $l18 - $l20;
$l1 = ($l9 + (((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l21 = $l24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t965 = ($l5 === $l3);
if ($t965) { break 1; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t966 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t966;
$t967 = (($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t967) { break 2; }
F48::run(1907442361, 254);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l2 + 4888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t968 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t969 = ($t968 === 0);
if ($t969) { break 1; }
F85::run($l9);
} while (false);
do {
if (($addr = $l2 + 5744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t970 = \ord($__bloodpdfEngineM[$addr]);
$t971 = ($t970 < 2);
if ($t971) { break 1; }
F178::run(($l2 + 5744) & 0xFFFFFFFF);
} while (false);
F230::run($l10, $l6, $l33);
break 10;
} while (false);
$l8 = ($l10 + (__mul32((($l4 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
F190::run(($l2 + 1120) & 0xFFFFFFFF, ($l8 + 24) & 0xFFFFFFFF);
__storeI64($l2 + 4368, 0);
__storeI64($l2 + 4360, 9);
__storeI32($l2 + 4356, 0);
__storeI32($l2 + 4352, 1090359);
if (($addr = $l2 + 1136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t972 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4424, $t972);
if (($addr = $l2 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t973 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4416, $t973);
if (($addr = $l2 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t974 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4408, $t974);
F208::run(($l2 + 1096) & 0xFFFFFFFF, $l21);
if (($addr = $l2 + 1112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t975 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4312, $t975);
if (($addr = $l2 + 1104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t976 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4304, $t976);
if (($addr = $l2 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t977 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4296, $t977);
F191::run(($l2 + 4296) & 0xFFFFFFFF, ($l2 + 4352) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 4312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t978 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t979 = ($t978 < 1);
if ($t979) { break 1; }
F64::run(($l2 + 4296) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 4352) & 0xFFFFFFFF, 1090275, 5, 3814884723);
F208::run(($l2 + 1072) & 0xFFFFFFFF, $l19);
if (($addr = $l2 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t980 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4256, $t980);
if (($addr = $l2 + 1080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t981 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4248, $t981);
if (($addr = $l2 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t982 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4240, $t982);
F191::run(($l2 + 4240) & 0xFFFFFFFF, ($l2 + 4352) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 4256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t983 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t984 = ($t983 < 1);
if ($t984) { break 1; }
F64::run(($l2 + 4240) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 4352) & 0xFFFFFFFF, 1090698, 9, 3814884723);
F208::run(($l2 + 1048) & 0xFFFFFFFF, $l15);
if (($addr = $l2 + 1064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t985 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4200, $t985);
if (($addr = $l2 + 1056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t986 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4192, $t986);
if (($addr = $l2 + 1048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t987 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4184, $t987);
F191::run(($l2 + 4184) & 0xFFFFFFFF, ($l2 + 4352) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 4200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t988 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t989 = ($t988 < 1);
if ($t989) { break 1; }
F64::run(($l2 + 4184) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 4352) & 0xFFFFFFFF, 1090385, 10, 3814884723);
F208::run(($l2 + 1024) & 0xFFFFFFFF, $l17);
if (($addr = $l2 + 1040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t990 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4144, $t990);
if (($addr = $l2 + 1032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t991 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4136, $t991);
if (($addr = $l2 + 1024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t992 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4128, $t992);
F191::run(($l2 + 4128) & 0xFFFFFFFF, ($l2 + 4352) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 4144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t993 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t994 = ($t993 < 1);
if ($t994) { break 1; }
F64::run(($l2 + 4128) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 4352) & 0xFFFFFFFF, 1090593, 15, 3814884723);
F191::run(($l2 + 4408) & 0xFFFFFFFF, ($l2 + 4352) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 4424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t995 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t996 = ($t995 < 1);
if ($t996) { break 1; }
F64::run(($l2 + 4408) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 4352) & 0xFFFFFFFF, 1068167, 3, 3814884723);
F187::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 4352) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 4368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t997 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t998 = ($t997 < 1);
if ($t998) { break 1; }
F64::run(($l2 + 4352) & 0xFFFFFFFF);
} while (false);
__storeI328($l2 + 4928, 0);
F204::run(($l2 + 2816) & 0xFFFFFFFF, $l8, ($l15 + $l21) + (5.0), $l18, 1229312, ($l2 + 5744) & 0xFFFFFFFF, ($l2 + 4928) & 0xFFFFFFFF, $l22, 1247232);
do {
$t999 = ($l31 === 0);
if ($t999) { break 1; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l12 = $l28 + $l12;
continue 3;
} while (false);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t1000 = F225::run($l8);
$l21 = $l21 + ($l23 + ($l16 + (($l22 * (__u64tof($t1000))) * (0.58))));
continue 1;
}
break;
}
} while (false);
if (($addr = $l2 + 3784) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1001 = \ord($__bloodpdfEngineM[$addr]);
$t1002 = ($t1001 < 2);
if ($t1002) { break 2; }
F178::run(($l2 + 3784) & 0xFFFFFFFF);
break 2;
} while (false);
F182::run(($l2 + 5040) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 1248216);
F189::run(($l2 + 976) & 0xFFFFFFFF, ($l2 + 5040) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1003 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1003;
__storeI64($l2 + 4088, $l3);
if (($addr = $l2 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1004 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1004;
__storeI64($l2 + 4080, $l4);
if (($addr = $l2 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1005 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4072, $t1005);
do {
if (($addr = $l2 + 5040) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1006 = \ord($__bloodpdfEngineM[$addr]);
$t1007 = ($t1006 < 2);
if ($t1007) { break 1; }
F178::run(($l2 + 5040) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 5576) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 1245360);
F182::run(($l2 + 4872) & 0xFFFFFFFF, ($l2 + 3784) & 0xFFFFFFFF, 1246344);
do {
if (($addr = $l2 + 3784) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1008 = \ord($__bloodpdfEngineM[$addr]);
$t1009 = ($t1008 < 2);
if ($t1009) { break 1; }
F178::run(($l2 + 3784) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 5448) & 0xFFFFFFFF, ($l2 + 4872) & 0xFFFFFFFF, 56);
F182::run(($l2 + 4872) & 0xFFFFFFFF, ($l2 + 5448) & 0xFFFFFFFF, 1245264);
do {
if (($addr = $l2 + 5448) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1010 = \ord($__bloodpdfEngineM[$addr]);
$t1011 = ($t1010 < 2);
if ($t1011) { break 1; }
F178::run(($l2 + 5448) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 4816) & 0xFFFFFFFF, ($l2 + 5576) & 0xFFFFFFFF, 1245264);
do {
if (($addr = $l2 + 5576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1012 = \ord($__bloodpdfEngineM[$addr]);
$t1013 = ($t1012 < 2);
if ($t1013) { break 1; }
F178::run(($l2 + 5576) & 0xFFFFFFFF);
} while (false);
F207::run(($l2 + 952) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, $l29);
if (($addr = $l2 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1014 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1014;
if (($addr = $l2 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1015 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1015;
if (($addr = $l2 + 956) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1016 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1016;
if (($addr = $l2 + 952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1017 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1017;
__copy($__bloodpdfEngineM, ($l2 + 4984) & 0xFFFFFFFF, ($l2 + 4816) & 0xFFFFFFFF, 56);
F189::run(($l2 + 928) & 0xFFFFFFFF, ($l2 + 4984) & 0xFFFFFFFF, $l8, $l1, $l6, $l5);
if (($addr = $l2 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1018 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1018;
if (($addr = $l2 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1019 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1019;
if (($addr = $l2 + 932) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1020 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1020;
if (($addr = $l2 + 928) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1021 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1021;
do {
if (($addr = $l2 + 4984) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1022 = \ord($__bloodpdfEngineM[$addr]);
$t1023 = ($t1022 < 2);
if ($t1023) { break 1; }
F178::run(($l2 + 4984) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 4928) & 0xFFFFFFFF, ($l2 + 4872) & 0xFFFFFFFF, 56);
F189::run(($l2 + 904) & 0xFFFFFFFF, ($l2 + 4928) & 0xFFFFFFFF, $l8, $l1, $l6, $l5);
if (($addr = $l2 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1024 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1024;
__storeI64($l2 + 4032, $l5);
if (($addr = $l2 + 912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1025 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4024, $t1025);
if (($addr = $l2 + 904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1026 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4016, $t1026);
do {
if (($addr = $l2 + 4928) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1027 = \ord($__bloodpdfEngineM[$addr]);
$t1028 = ($t1027 < 2);
if ($t1028) { break 1; }
F178::run(($l2 + 4928) & 0xFFFFFFFF);
} while (false);
do {
$t1029 = (((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4) === 0);
if ($t1029) { break 1; }
if (($addr = $l2 + 4016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1030 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t1030);
if (($addr = $l2 + 4024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1031 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t1031);
if (($addr = $l2 + 4032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1032 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t1032);
if (($addr = $l2 + 4088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1033 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4368, $t1033);
if (($addr = $l2 + 4080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1034 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4360, $t1034);
if (($addr = $l2 + 4072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1035 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 4352, $t1035);
$t1036 = F74::run(($l2 + 4296) & 0xFFFFFFFF, 48, 4137426987);
__copy($__bloodpdfEngineM, $t1036, ($l2 + 4352) & 0xFFFFFFFF, 48);
break 2;
} while (false);
do {
$t1037 = ($l5 < 1);
if ($t1037) { break 1; }
F64::run(($l2 + 4016) & 0xFFFFFFFF);
} while (false);
$t1038 = ($l3 < 1);
if ($t1038) { break 1; }
F64::run(($l2 + 4072) & 0xFFFFFFFF);
} while (false);
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
continue 1;
}
} while (false);
$t1039 = ($l1 < 2);
if ($t1039) { break 2; }
} while (false);
F178::run(($l2 + 4520) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 2840) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1040 = \ord($__bloodpdfEngineM[$addr]);
$t1041 = ($t1040 < 2);
if ($t1041) { break 1; }
F178::run(($l2 + 2840) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 1632) & 0xFFFFFFFF, ($l2 + 2896) & 0xFFFFFFFF, 1216528);
do {
if (($addr = $l2 + 2896) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1042 = \ord($__bloodpdfEngineM[$addr]);
$t1043 = ($t1042 < 2);
if ($t1043) { break 1; }
F178::run(($l2 + 2896) & 0xFFFFFFFF);
} while (false);
F192::run(($l2 + 2816) & 0xFFFFFFFF, ($l2 + 1632) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1044 = \ord($__bloodpdfEngineM[$addr]);
$t1045 = ($t1044 < 2);
if ($t1045) { break 1; }
F178::run(($l2 + 1632) & 0xFFFFFFFF);
} while (false);
F187::run(($l2 + 2816) & 0xFFFFFFFF, 1216384);
if (($addr = $l2 + 2832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1046 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t1046);
if (($addr = $l2 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1047 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t1047);
if (($addr = $l2 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1048 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t1048);
break 11;
} while (false);
if (($addr = $l2 + 2608) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1049 = \ord($__bloodpdfEngineM[$addr]);
$t1050 = ($t1049 < 2);
if ($t1050) { break 3; }
$l1 = ($l2 + 2608) & 0xFFFFFFFF;
break 2;
} while (false);
if (($addr = $l2 + 2608) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1051 = \ord($__bloodpdfEngineM[$addr]);
$t1052 = ($t1051 < 2);
if ($t1052) { break 2; }
$l1 = ($l2 + 2608) & 0xFFFFFFFF;
} while (false);
F178::run($l1);
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 1;
}
} while (false);
do {
$t1053 = ($l3 < 1);
if ($t1053) { break 1; }
F64::run(($l2 + 2664) & 0xFFFFFFFF);
} while (false);
$t1054 = ($l9 === 0);
if ($t1054) { break 3; }
do {
if (($addr = $l2 + 2832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1055 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1056 = ($t1055 === 0);
if ($t1056) { break 1; }
$t1057 = __loadI6432U($l2 + 2816);
F85::run($t1057);
} while (false);
F178::run(($l2 + 2840) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 2896) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1058 = \ord($__bloodpdfEngineM[$addr]);
$t1059 = ($t1058 < 2);
if ($t1059) { break 1; }
F178::run(($l2 + 2896) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 5;
} while (false);
$l14 = 1;
$t1060 = ($l3 < 1);
if ($t1060) { break 2; }
} while (false);
F64::run(($l2 + 2664) & 0xFFFFFFFF);
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 5824) & 0xFFFFFFFF;
}
}
