<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F188 {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l2 = ($__bloodpdfEngineG0 - 2080) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 4);
if ($t1) { break 1; }
$t2 = F184::run($l1);
$l3 = $t2;
$t3 = ($l3 === 0);
if ($t3) { break 1; }
F187::run($l0, 1216720);
$l4 = ((($l3 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN))) ? $l3 : 64;
$l5 = ((($l2 + 1656) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l6 = ((($l2 + 2000) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l7 = 0;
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
$t4 = ($l7 === $l4);
if ($t4) { break 1; }
F193::run(($l2 + 1176) & 0xFFFFFFFF, $l1, $l7);
do {
do {
do {
do {
if (($addr = $l2 + 1176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t5;
$t6 = ($l8 !== 5);
if ($t6) { break 1; }
F182::run(($l2 + 1048) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1234920);
F189::run(($l2 + 944) & 0xFFFFFFFF, ($l2 + 1048) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t7;
if (($addr = $l2 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t8;
if (($addr = $l2 + 948) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t9;
if (($addr = $l2 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t10;
do {
if (($addr = $l2 + 1048) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = ($t11 < 2);
if ($t12) { break 1; }
F178::run(($l2 + 1048) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1168, 0);
__storeI64($l2 + 1160, 6);
__storeI32($l2 + 1156, 0);
__storeI32($l2 + 1152, 1088629);
F185::run(($l2 + 1152) & 0xFFFFFFFF, $l7);
__storeI32($l2 + 1028, $l10);
__storeI32($l2 + 1024, $l8);
__storeI64($l2 + 1040, $l9);
__storeI64($l2 + 1032, $l3);
__storeI64($l2 + 1944, 0);
__storeI64($l2 + 1952, 0);
__storeI64($l2 + 1960, 0);
$l10 = (int)(($l9 < -6917529027641081856));
$l3 = ($l10) ? (((($l9 >> 56) & 255)) & 31) : (((($l3 ^ \PHP_INT_MIN) < (128 ^ \PHP_INT_MIN))) ? $l3 : 128);
$l10 = ($l10) ? (($l2 + 1024) & 0xFFFFFFFF) : $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l3 === 0);
if ($t13) { break 2; }
do {
do {
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t14;
$t15 = (((($l8 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t15) { break 1; }
$t16 = ((((($l8 & 4294967263) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t16) { break 1; }
$l11 = $l8 & 255;
$t17 = ((($l11 + 4294967251) & 0xFFFFFFFF) < 2);
if ($t17) { break 1; }
$l12 = 95;
$t18 = ($l11 !== 95);
if ($t18) { break 2; }
} while (false);
$l12 = $l8;
} while (false);
F99::run(($l2 + 1944) & 0xFFFFFFFF, $l12);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
if (($addr = $l2 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t19;
$t20 = ($l3 !== 0);
if ($t20) { break 1; }
do {
if (($addr = $l2 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = ($t21 === 0);
if ($t22) { break 1; }
$t23 = __loadI6432U($l2 + 1944);
F85::run($t23);
} while (false);
if (($addr = $l2 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t24;
__storeI64($l2 + 2016, $l3);
if (($addr = $l2 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2008, $t25);
if (($addr = $l2 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2000, $t26);
do {
do {
$t27 = ($l3 > 0);
if ($t27) { break 1; }
$t28 = ($l3 !== -5764607523034234880);
if ($t28) { break 2; }
} while (false);
F73::run(($l2 + 2000) & 0xFFFFFFFF);
if (($addr = $l2 + 2016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t29;
} while (false);
$l8 = ($l2 + 2000) & 0xFFFFFFFF;
if (($addr = $l2 + 2008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t30;
if (($addr = $l2 + 2004) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t31;
break 2;
} while (false);
if (($addr = $l2 + 1944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t32;
F232::run(($l2 + 2000) & 0xFFFFFFFF, $l8, $l3);
do {
do {
if (($addr = $l2 + 2000) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$t34 = $t33;
if ($t34) { break 1; }
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1904, $t35);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1896, $t36);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1888, $t37);
if (($addr = $l2 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t39 = ($t38 === 0);
if ($t39) { break 2; }
F85::run($l8);
break 2;
} while (false);
do {
if (($addr = $l2 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t41 = ($t40 === 0);
if ($t41) { break 1; }
F85::run($l8);
} while (false);
if (($addr = $l2 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t42;
__storeI64($l2 + 1904, $l3);
if (($addr = $l2 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1896, $t43);
if (($addr = $l2 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1888, $t44);
do {
$t45 = ($l3 > 0);
if ($t45) { break 1; }
$t46 = ($l3 !== -5764607523034234880);
if ($t46) { break 2; }
} while (false);
F73::run(($l2 + 1888) & 0xFFFFFFFF);
} while (false);
$l8 = ($l2 + 1888) & 0xFFFFFFFF;
if (($addr = $l2 + 1904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t47;
if (($addr = $l2 + 1896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t48;
if (($addr = $l2 + 1892) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t49;
} while (false);
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t50;
do {
$t51 = ($l9 < 1);
if ($t51) { break 1; }
F64::run(($l2 + 1024) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t53 = ($t52 < 1);
if ($t53) { break 1; }
F64::run(($l2 + 1152) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1144, $l3);
__storeI64($l2 + 1136, $l13);
__storeI32($l2 + 1132, $l10);
__storeI32($l2 + 1128, $l8);
F182::run(($l2 + 968) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1246128);
F189::run(($l2 + 920) & 0xFFFFFFFF, ($l2 + 968) & 0xFFFFFFFF, 1054003, 0, 6, 0);
if (($addr = $l2 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t54;
if (($addr = $l2 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t55;
if (($addr = $l2 + 924) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t56;
if (($addr = $l2 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t57;
do {
if (($addr = $l2 + 968) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t58 = \ord($__bloodpdfEngineM[$addr]);
$t59 = ($t58 < 2);
if ($t59) { break 1; }
F178::run(($l2 + 968) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 1108, $l10);
__storeI32($l2 + 1104, $l8);
__storeI64($l2 + 1120, $l3);
__storeI64($l2 + 1112, $l9);
$l10 = 0;
$l12 = (int)(($l3 < -6917529027641081856));
$l9 = __add64((($l12) ? (((($l3 >> 56) & 255)) & 31) : $l9), -6);
$t60 = ((1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t60) { break 4; }
$t61 = ($l9 & 0xFFFFFFFF);
if ($t61 === 0) { break 2; } elseif ($t61 === 1) { break 3; } else { break 2; }
} while (false);
$t62 = ($l8 >= 2);
if ($t62) { break 12; }
break 13;
} while (false);
do {
$l8 = ($l12) ? (($l2 + 1104) & 0xFFFFFFFF) : $l8;
$t63 = F21::run($l8, 1054003, 6);
$t64 = ($t63 === 0);
if ($t64) { break 1; }
$t65 = F21::run($l8, 1055794, 6);
$t66 = $t65;
if ($t66) { break 3; }
do {
$t67 = ($l3 < 1);
if ($t67) { break 1; }
F64::run(($l2 + 1104) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 2000) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1228680);
$t68 = F233::run(($l2 + 2000) & 0xFFFFFFFF, 0.5);
$l14 = $t68;
do {
if (($addr = $l2 + 2000) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t69 = \ord($__bloodpdfEngineM[$addr]);
$t70 = ($t69 < 2);
if ($t70) { break 1; }
F178::run(($l2 + 2000) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 1944) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1228824);
$t71 = F233::run(($l2 + 1944) & 0xFFFFFFFF, 0.5);
$l15 = $t71;
do {
if (($addr = $l2 + 1944) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t72 = \ord($__bloodpdfEngineM[$addr]);
$t73 = ($t72 < 2);
if ($t73) { break 1; }
F178::run(($l2 + 1944) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 1888) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1233768);
$t74 = F233::run(($l2 + 1888) & 0xFFFFFFFF, 0.5);
$l16 = $t74;
do {
if (($addr = $l2 + 1888) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t75 = \ord($__bloodpdfEngineM[$addr]);
$t76 = ($t75 < 2);
if ($t76) { break 1; }
F178::run(($l2 + 1888) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 1832) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1228752);
$t77 = F233::run(($l2 + 1832) & 0xFFFFFFFF, $l14);
$l17 = $t77;
do {
if (($addr = $l2 + 1832) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t78 = \ord($__bloodpdfEngineM[$addr]);
$t79 = ($t78 < 2);
if ($t79) { break 1; }
F178::run(($l2 + 1832) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 1600) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1228896);
$t80 = F233::run(($l2 + 1600) & 0xFFFFFFFF, $l15);
$l18 = $t80;
do {
if (($addr = $l2 + 1600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t81 = \ord($__bloodpdfEngineM[$addr]);
$t82 = ($t81 < 2);
if ($t82) { break 1; }
F178::run(($l2 + 1600) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1672, 0);
__storeI64($l2 + 1664, 20);
__storeI32($l2 + 1660, 0);
__storeI32($l2 + 1656, 1090817);
F190::run(($l2 + 896) & 0xFFFFFFFF, ($l2 + 1128) & 0xFFFFFFFF);
if (($addr = $l2 + 912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t83;
__storeI64($l2 + 2072, $l3);
if (($addr = $l2 + 904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2064, $t84);
if (($addr = $l2 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2056, $t85);
F191::run(($l2 + 2056) & 0xFFFFFFFF, ($l2 + 1656) & 0xFFFFFFFF);
do {
$t86 = ($l3 < 1);
if ($t86) { break 1; }
F64::run(($l2 + 2056) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1656) & 0xFFFFFFFF, 1090308, 40, 2910665731);
F208::run(($l2 + 872) & 0xFFFFFFFF, $l14);
if (($addr = $l2 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t87;
__storeI64($l2 + 1824, $l3);
if (($addr = $l2 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1816, $t88);
if (($addr = $l2 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1808, $t89);
F191::run(($l2 + 1808) & 0xFFFFFFFF, ($l2 + 1656) & 0xFFFFFFFF);
do {
$t90 = ($l3 < 1);
if ($t90) { break 1; }
F64::run(($l2 + 1808) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1656) & 0xFFFFFFFF, 1090248, 6, 2910665731);
F208::run(($l2 + 848) & 0xFFFFFFFF, $l15);
if (($addr = $l2 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t91;
__storeI64($l2 + 1800, $l3);
if (($addr = $l2 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1792, $t92);
if (($addr = $l2 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1784, $t93);
F191::run(($l2 + 1784) & 0xFFFFFFFF, ($l2 + 1656) & 0xFFFFFFFF);
do {
$t94 = ($l3 < 1);
if ($t94) { break 1; }
F64::run(($l2 + 1784) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1656) & 0xFFFFFFFF, 1090520, 5, 2910665731);
F208::run(($l2 + 824) & 0xFFFFFFFF, $l16);
if (($addr = $l2 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t95;
__storeI64($l2 + 1776, $l3);
if (($addr = $l2 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1768, $t96);
if (($addr = $l2 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1760, $t97);
F191::run(($l2 + 1760) & 0xFFFFFFFF, ($l2 + 1656) & 0xFFFFFFFF);
do {
$t98 = ($l3 < 1);
if ($t98) { break 1; }
F64::run(($l2 + 1760) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1656) & 0xFFFFFFFF, 1090288, 6, 2910665731);
F208::run(($l2 + 800) & 0xFFFFFFFF, $l17);
if (($addr = $l2 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t99;
__storeI64($l2 + 1752, $l3);
if (($addr = $l2 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1744, $t100);
if (($addr = $l2 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1736, $t101);
F191::run(($l2 + 1736) & 0xFFFFFFFF, ($l2 + 1656) & 0xFFFFFFFF);
do {
$t102 = ($l3 < 1);
if ($t102) { break 1; }
F64::run(($l2 + 1736) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1656) & 0xFFFFFFFF, 1090241, 6, 2910665731);
F208::run(($l2 + 776) & 0xFFFFFFFF, $l18);
if (($addr = $l2 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t103;
__storeI64($l2 + 1728, $l3);
if (($addr = $l2 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1720, $t104);
if (($addr = $l2 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1712, $t105);
F191::run(($l2 + 1712) & 0xFFFFFFFF, ($l2 + 1656) & 0xFFFFFFFF);
do {
$t106 = ($l3 < 1);
if ($t106) { break 1; }
F64::run(($l2 + 1712) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1656) & 0xFFFFFFFF, 1068324, 2, 2910665731);
F187::run($l0, ($l2 + 1656) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t108 = ($t107 < 1);
if ($t108) { break 1; }
F64::run(($l2 + 1656) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 1520) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1216984);
F234::run($l0, ($l2 + 1520) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t109 = \ord($__bloodpdfEngineM[$addr]);
$t110 = ($t109 < 2);
if ($t110) { break 1; }
F178::run(($l2 + 1520) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1216792);
if (($addr = $l2 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t112 = ($t111 >= 1);
if ($t112) { break 11; }
break 12;
} while (false);
do {
$t113 = ($l3 < 1);
if ($t113) { break 1; }
F64::run(($l2 + 1104) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 2000) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1233984);
$t114 = F233::run(($l2 + 2000) & 0xFFFFFFFF, 0.0);
$l14 = $t114;
do {
if (($addr = $l2 + 2000) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t115 = \ord($__bloodpdfEngineM[$addr]);
$t116 = ($t115 < 2);
if ($t116) { break 1; }
F178::run(($l2 + 2000) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 1944) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1233504);
$t117 = F233::run(($l2 + 1944) & 0xFFFFFFFF, 0.0);
$l15 = $t117;
do {
if (($addr = $l2 + 1944) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t118 = \ord($__bloodpdfEngineM[$addr]);
$t119 = ($t118 < 2);
if ($t119) { break 1; }
F178::run(($l2 + 1944) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 1888) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1234464);
$t120 = F233::run(($l2 + 1888) & 0xFFFFFFFF, 0.0);
$l16 = $t120;
do {
if (($addr = $l2 + 1888) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t121 = \ord($__bloodpdfEngineM[$addr]);
$t122 = ($t121 < 2);
if ($t122) { break 1; }
F178::run(($l2 + 1888) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 1832) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1233744);
$t123 = F233::run(($l2 + 1832) & 0xFFFFFFFF, 1.0);
$l17 = $t123;
do {
if (($addr = $l2 + 1832) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t124 = \ord($__bloodpdfEngineM[$addr]);
$t125 = ($t124 < 2);
if ($t125) { break 1; }
F178::run(($l2 + 1832) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1536, 0);
__storeI64($l2 + 1528, 20);
__storeI32($l2 + 1524, 0);
__storeI32($l2 + 1520, 1090796);
F190::run(($l2 + 752) & 0xFFFFFFFF, ($l2 + 1128) & 0xFFFFFFFF);
if (($addr = $l2 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t126;
__storeI64($l2 + 1672, $l3);
if (($addr = $l2 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1664, $t127);
if (($addr = $l2 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1656, $t128);
F191::run(($l2 + 1656) & 0xFFFFFFFF, ($l2 + 1520) & 0xFFFFFFFF);
do {
$t129 = ($l3 < 1);
if ($t129) { break 1; }
F64::run(($l2 + 1656) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1520) & 0xFFFFFFFF, 1090948, 40, 3680081561);
F208::run(($l2 + 728) & 0xFFFFFFFF, $l14);
if (($addr = $l2 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t130;
__storeI64($l2 + 2072, $l3);
if (($addr = $l2 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2064, $t131);
if (($addr = $l2 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2056, $t132);
F191::run(($l2 + 2056) & 0xFFFFFFFF, ($l2 + 1520) & 0xFFFFFFFF);
do {
$t133 = ($l3 < 1);
if ($t133) { break 1; }
F64::run(($l2 + 2056) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1520) & 0xFFFFFFFF, 1090930, 6, 3680081561);
F208::run(($l2 + 704) & 0xFFFFFFFF, $l15);
if (($addr = $l2 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t134;
__storeI64($l2 + 1824, $l3);
if (($addr = $l2 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1816, $t135);
if (($addr = $l2 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1808, $t136);
F191::run(($l2 + 1808) & 0xFFFFFFFF, ($l2 + 1520) & 0xFFFFFFFF);
do {
$t137 = ($l3 < 1);
if ($t137) { break 1; }
F64::run(($l2 + 1808) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1520) & 0xFFFFFFFF, 1090923, 6, 3680081561);
F208::run(($l2 + 680) & 0xFFFFFFFF, $l16);
if (($addr = $l2 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t138;
__storeI64($l2 + 1800, $l3);
if (($addr = $l2 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1792, $t139);
if (($addr = $l2 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1784, $t140);
F191::run(($l2 + 1784) & 0xFFFFFFFF, ($l2 + 1520) & 0xFFFFFFFF);
do {
$t141 = ($l3 < 1);
if ($t141) { break 1; }
F64::run(($l2 + 1784) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1520) & 0xFFFFFFFF, 1090916, 6, 3680081561);
F208::run(($l2 + 656) & 0xFFFFFFFF, $l17);
if (($addr = $l2 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t142;
__storeI64($l2 + 1776, $l3);
if (($addr = $l2 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1768, $t143);
if (($addr = $l2 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1760, $t144);
F191::run(($l2 + 1760) & 0xFFFFFFFF, ($l2 + 1520) & 0xFFFFFFFF);
do {
$t145 = ($l3 < 1);
if ($t145) { break 1; }
F64::run(($l2 + 1760) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1520) & 0xFFFFFFFF, 1068324, 2, 3680081561);
F187::run($l0, ($l2 + 1520) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t147 = ($t146 < 1);
if ($t147) { break 1; }
F64::run(($l2 + 1520) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 1600) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1216984);
F234::run($l0, ($l2 + 1600) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t148 = \ord($__bloodpdfEngineM[$addr]);
$t149 = ($t148 < 2);
if ($t149) { break 1; }
F178::run(($l2 + 1600) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1216624);
if (($addr = $l2 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t151 = ($t150 >= 1);
if ($t151) { break 10; }
break 11;
} while (false);
$t152 = F21::run(($l12) ? (($l2 + 1104) & 0xFFFFFFFF) : $l8, 1054415, 7);
$l10 = (int)(($t152 === 0));
} while (false);
do {
$t153 = ($l3 < 1);
if ($t153) { break 1; }
F64::run(($l2 + 1104) & 0xFFFFFFFF);
} while (false);
do {
$t154 = ($l10 === 0);
if ($t154) { break 1; }
F182::run(($l2 + 1600) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1217032);
F235::run(($l2 + 1656) & 0xFFFFFFFF, ($l2 + 1600) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t155 = \ord($__bloodpdfEngineM[$addr]);
$t156 = ($t155 < 2);
if ($t156) { break 1; }
F178::run(($l2 + 1600) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 1656) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t157 = \ord($__bloodpdfEngineM[$addr]);
$t158 = ($t157 === 0);
if ($t158) { break 1; }
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1704, $t159);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1696, $t160);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1688, $t161);
do {
do {
$t162 = F66::run($l5, 1216912);
$t163 = $t162 & 1;
if ($t163) { break 1; }
$t164 = F66::run($l5, 1216840);
$t165 = (($t164 & 1) === 0);
if ($t165) { break 2; }
} while (false);
F182::run(($l2 + 2000) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1246992);
$t166 = F195::run(($l2 + 2000) & 0xFFFFFFFF, 1.0);
$l14 = $t166;
do {
if (($addr = $l2 + 2000) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t167 = \ord($__bloodpdfEngineM[$addr]);
$t168 = ($t167 < 2);
if ($t168) { break 1; }
F178::run(($l2 + 2000) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 1944) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1240312);
$l15 = (($l14 < (1.0))) ? (1.0) : ((($l14 > (4096.0))) ? (4096.0) : $l14);
$t169 = F195::run(($l2 + 1944) & 0xFFFFFFFF, 1.0);
$l14 = $t169;
do {
if (($addr = $l2 + 1944) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t170 = \ord($__bloodpdfEngineM[$addr]);
$t171 = ($t170 < 2);
if ($t171) { break 1; }
F178::run(($l2 + 1944) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 1888) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1216888);
$l16 = (($l14 < (1.0))) ? (1.0) : ((($l14 > (4096.0))) ? (4096.0) : $l14);
$t172 = F195::run(($l2 + 1888) & 0xFFFFFFFF, $l15);
$l14 = $t172;
do {
if (($addr = $l2 + 1888) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t173 = \ord($__bloodpdfEngineM[$addr]);
$t174 = ($t173 < 2);
if ($t174) { break 1; }
F178::run(($l2 + 1888) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 1832) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1216504);
$l17 = (($l14 < (1.0))) ? (1.0) : ((($l14 > (4096.0))) ? (4096.0) : $l14);
$t175 = F195::run(($l2 + 1832) & 0xFFFFFFFF, $l16);
$l14 = $t175;
do {
if (($addr = $l2 + 1832) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t176 = \ord($__bloodpdfEngineM[$addr]);
$t177 = ($t176 < 2);
if ($t177) { break 1; }
F178::run(($l2 + 1832) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1536, 0);
__storeI64($l2 + 1528, 13);
__storeI32($l2 + 1524, 0);
__storeI32($l2 + 1520, 1090838);
F191::run(($l2 + 1128) & 0xFFFFFFFF, ($l2 + 1520) & 0xFFFFFFFF);
F186::run(($l2 + 1520) & 0xFFFFFFFF, 1090668, 39, 3818846491);
F208::run(($l2 + 632) & 0xFFFFFFFF, $l17);
if (($addr = $l2 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t178;
__storeI64($l2 + 1824, $l3);
if (($addr = $l2 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1816, $t179);
if (($addr = $l2 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1808, $t180);
$l14 = (($l14 < (1.0))) ? (1.0) : ((($l14 > (4096.0))) ? (4096.0) : $l14);
F191::run(($l2 + 1808) & 0xFFFFFFFF, ($l2 + 1520) & 0xFFFFFFFF);
do {
$t181 = ($l3 < 1);
if ($t181) { break 1; }
F64::run(($l2 + 1808) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1520) & 0xFFFFFFFF, 1090385, 10, 3818846491);
F208::run(($l2 + 608) & 0xFFFFFFFF, $l14);
if (($addr = $l2 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t182;
__storeI64($l2 + 1800, $l3);
if (($addr = $l2 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1792, $t183);
if (($addr = $l2 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1784, $t184);
F191::run(($l2 + 1784) & 0xFFFFFFFF, ($l2 + 1520) & 0xFFFFFFFF);
do {
$t185 = ($l3 < 1);
if ($t185) { break 1; }
F64::run(($l2 + 1784) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1520) & 0xFFFFFFFF, 1068324, 2, 3818846491);
F187::run($l0, ($l2 + 1520) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t187 = ($t186 < 1);
if ($t187) { break 1; }
F64::run(($l2 + 1520) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 2072, 0);
__storeI64($l2 + 2064, 14);
__storeI32($l2 + 2060, 0);
__storeI32($l2 + 2056, 1090653);
F208::run(($l2 + 584) & 0xFFFFFFFF, $l15);
if (($addr = $l2 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t188;
__storeI64($l2 + 1776, $l3);
if (($addr = $l2 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1768, $t189);
if (($addr = $l2 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1760, $t190);
F191::run(($l2 + 1760) & 0xFFFFFFFF, ($l2 + 2056) & 0xFFFFFFFF);
do {
$t191 = ($l3 < 1);
if ($t191) { break 1; }
F64::run(($l2 + 1760) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 2056) & 0xFFFFFFFF, 1090385, 10, 3818846491);
F208::run(($l2 + 560) & 0xFFFFFFFF, $l16);
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t192;
__storeI64($l2 + 1752, $l3);
if (($addr = $l2 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1744, $t193);
if (($addr = $l2 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1736, $t194);
F191::run(($l2 + 1736) & 0xFFFFFFFF, ($l2 + 2056) & 0xFFFFFFFF);
do {
$t195 = ($l3 < 1);
if ($t195) { break 1; }
F64::run(($l2 + 1736) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 2056) & 0xFFFFFFFF, 1090708, 35, 3818846491);
F190::run(($l2 + 536) & 0xFFFFFFFF, ($l2 + 1688) & 0xFFFFFFFF);
if (($addr = $l2 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t196;
__storeI64($l2 + 1728, $l3);
if (($addr = $l2 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1720, $t197);
if (($addr = $l2 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1712, $t198);
F191::run(($l2 + 1712) & 0xFFFFFFFF, ($l2 + 2056) & 0xFFFFFFFF);
do {
$t199 = ($l3 < 1);
if ($t199) { break 1; }
F64::run(($l2 + 1712) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 2056) & 0xFFFFFFFF, 1067527, 13, 3818846491);
F187::run($l0, ($l2 + 2056) & 0xFFFFFFFF);
if (($addr = $l2 + 2072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t201 = ($t200 < 1);
if ($t201) { break 1; }
F64::run(($l2 + 2056) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t203 = ($t202 < 1);
if ($t203) { break 9; }
F64::run(($l2 + 1688) & 0xFFFFFFFF);
break 9;
} while (false);
F182::run(($l2 + 2000) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1244088);
$t204 = F195::run(($l2 + 2000) & 0xFFFFFFFF, 12.0);
$l14 = $t204;
$l15 = (($l14 > (512.0))) ? (512.0) : $l14;
$l8 = (int)(($l14 < (4.0)));
do {
if (($addr = $l2 + 2000) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t205 = \ord($__bloodpdfEngineM[$addr]);
$t206 = ($t205 < 2);
if ($t206) { break 1; }
F178::run(($l2 + 2000) & 0xFFFFFFFF);
} while (false);
$l14 = ($l8) ? (4.0) : $l15;
F182::run(($l2 + 1944) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1246992);
$t207 = F195::run(($l2 + 1944) & 0xFFFFFFFF, 1.0);
$l15 = $t207;
do {
if (($addr = $l2 + 1944) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t208 = \ord($__bloodpdfEngineM[$addr]);
$t209 = ($t208 < 2);
if ($t209) { break 1; }
F178::run(($l2 + 1944) & 0xFFFFFFFF);
} while (false);
$t210 = F236::run($l15, 0.25, $l14);
$l15 = $t210;
F182::run(($l2 + 1888) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1245264);
F189::run(($l2 + 512) & 0xFFFFFFFF, ($l2 + 1888) & 0xFFFFFFFF, 1088425, 0, 7, 0);
if (($addr = $l2 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1592, $t211);
if (($addr = $l2 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1584, $t212);
if (($addr = $l2 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1576, $t213);
do {
if (($addr = $l2 + 1888) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t214 = \ord($__bloodpdfEngineM[$addr]);
$t215 = ($t214 < 2);
if ($t215) { break 1; }
F178::run(($l2 + 1888) & 0xFFFFFFFF);
} while (false);
F190::run(($l2 + 488) & 0xFFFFFFFF, ($l2 + 1576) & 0xFFFFFFFF);
if (($addr = $l2 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2072, $t216);
if (($addr = $l2 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2064, $t217);
if (($addr = $l2 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2056, $t218);
do {
if (($addr = $l2 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t220 = ($t219 < 1);
if ($t220) { break 1; }
F64::run(($l2 + 1576) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 1832) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1234608);
F189::run(($l2 + 464) & 0xFFFFFFFF, ($l2 + 1832) & 0xFFFFFFFF, 1051181, 0, 11, 0);
if (($addr = $l2 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t221;
if (($addr = $l2 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t222;
if (($addr = $l2 + 468) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t223;
if (($addr = $l2 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t224;
do {
if (($addr = $l2 + 1832) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t225 = \ord($__bloodpdfEngineM[$addr]);
$t226 = ($t225 < 2);
if ($t226) { break 1; }
F178::run(($l2 + 1832) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1824, $l3);
__storeI64($l2 + 1816, $l9);
__storeI32($l2 + 1812, $l8);
__storeI32($l2 + 1808, $l10);
F182::run(($l2 + 1520) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF, 1217056);
F189::run(($l2 + 440) & 0xFFFFFFFF, ($l2 + 1520) & 0xFFFFFFFF, 1055754, 0, 8, 0);
if (($addr = $l2 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t227;
if (($addr = $l2 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t228;
if (($addr = $l2 + 444) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t229;
if (($addr = $l2 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t230;
do {
if (($addr = $l2 + 1520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t231 = \ord($__bloodpdfEngineM[$addr]);
$t232 = ($t231 < 2);
if ($t232) { break 1; }
F178::run(($l2 + 1520) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1800, $l3);
__storeI64($l2 + 1792, $l9);
__storeI32($l2 + 1788, $l10);
__storeI32($l2 + 1784, $l8);
__storeI64($l2 + 1776, 0);
__storeI64($l2 + 1768, 13);
__storeI32($l2 + 1764, 0);
__storeI32($l2 + 1760, 1090838);
F190::run(($l2 + 416) & 0xFFFFFFFF, ($l2 + 1128) & 0xFFFFFFFF);
if (($addr = $l2 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1512, $t233);
if (($addr = $l2 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1504, $t234);
if (($addr = $l2 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1496, $t235);
F191::run(($l2 + 1496) & 0xFFFFFFFF, ($l2 + 1760) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t237 = ($t236 < 1);
if ($t237) { break 1; }
F64::run(($l2 + 1496) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1760) & 0xFFFFFFFF, 1090668, 39, 2233915637);
F208::run(($l2 + 392) & 0xFFFFFFFF, $l14);
if (($addr = $l2 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1488, $t238);
if (($addr = $l2 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1480, $t239);
if (($addr = $l2 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1472, $t240);
F191::run(($l2 + 1472) & 0xFFFFFFFF, ($l2 + 1760) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t242 = ($t241 < 1);
if ($t242) { break 1; }
F64::run(($l2 + 1472) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1760) & 0xFFFFFFFF, 1090385, 10, 2233915637);
F208::run(($l2 + 368) & 0xFFFFFFFF, $l14);
if (($addr = $l2 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1464, $t243);
if (($addr = $l2 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1456, $t244);
if (($addr = $l2 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1448, $t245);
F191::run(($l2 + 1448) & 0xFFFFFFFF, ($l2 + 1760) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t247 = ($t246 < 1);
if ($t247) { break 1; }
F64::run(($l2 + 1448) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1760) & 0xFFFFFFFF, 1068324, 2, 2233915637);
F187::run($l0, ($l2 + 1760) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t249 = ($t248 < 1);
if ($t249) { break 1; }
F64::run(($l2 + 1760) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
if (($addr = $l2 + 1824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t250;
if (($addr = $l2 + 1816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l13 < -6917529027641081856));
$l19 = ($l10) ? (((($l13 >> 56) & 255)) & 31) : $t251;
$t252 = ($l19 === 0);
if ($t252) { break 1; }
do {
$t253 = ($l19 !== 11);
if ($t253) { break 1; }
if (($addr = $l2 + 1808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t255 = F21::run(($l10) ? (($l2 + 1808) & 0xFFFFFFFF) : $t254, 1051181, 11);
$t256 = $t255;
if ($t256) { break 1; }
$t257 = ($l13 < 1);
if ($t257) { break 4; }
$l10 = ($l2 + 1808) & 0xFFFFFFFF;
break 3;
} while (false);
__storeI64($l2 + 1752, 0);
__storeI64($l2 + 1744, 13);
__storeI32($l2 + 1740, 0);
__storeI32($l2 + 1736, 1090626);
F208::run(($l2 + 344) & 0xFFFFFFFF, $l14);
if (($addr = $l2 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1440, $t258);
if (($addr = $l2 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1432, $t259);
if (($addr = $l2 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1424, $t260);
F191::run(($l2 + 1424) & 0xFFFFFFFF, ($l2 + 1736) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t262 = ($t261 < 1);
if ($t262) { break 1; }
F64::run(($l2 + 1424) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1736) & 0xFFFFFFFF, 1090385, 10, 2233915637);
F208::run(($l2 + 320) & 0xFFFFFFFF, $l14);
if (($addr = $l2 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1416, $t263);
if (($addr = $l2 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1408, $t264);
if (($addr = $l2 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1400, $t265);
F191::run(($l2 + 1400) & 0xFFFFFFFF, ($l2 + 1736) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t267 = ($t266 < 1);
if ($t267) { break 1; }
F64::run(($l2 + 1400) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1736) & 0xFFFFFFFF, 1090600, 8, 2233915637);
F190::run(($l2 + 296) & 0xFFFFFFFF, ($l2 + 1808) & 0xFFFFFFFF);
if (($addr = $l2 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1392, $t268);
if (($addr = $l2 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1384, $t269);
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1376, $t270);
do {
if (($addr = $l2 + 1824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t272 = ($t271 < 1);
if ($t272) { break 1; }
F64::run(($l2 + 1808) & 0xFFFFFFFF);
} while (false);
F191::run(($l2 + 1376) & 0xFFFFFFFF, ($l2 + 1736) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t274 = ($t273 < 1);
if ($t274) { break 1; }
F64::run(($l2 + 1376) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1736) & 0xFFFFFFFF, 1068167, 3, 2233915637);
F187::run($l0, ($l2 + 1736) & 0xFFFFFFFF);
if (($addr = $l2 + 1752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t276 = ($t275 < 1);
if ($t276) { break 3; }
$l10 = ($l2 + 1736) & 0xFFFFFFFF;
break 2;
} while (false);
$t277 = ($l13 < 1);
if ($t277) { break 2; }
$l10 = ($l2 + 1808) & 0xFFFFFFFF;
} while (false);
F64::run($l10);
} while (false);
$l10 = (int)(($l3 < -6917529027641081856));
$l8 = ($l10) ? (($l2 + 1784) & 0xFFFFFFFF) : $l8;
do {
$l13 = ($l10) ? (((($l3 >> 56) & 255)) & 31) : $l9;
$l9 = (\is_int($v64 = $l13 + -4) ? $v64 : __add64($l13, -4));
$t278 = ((8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t278) { break 1; }
do {
do {
do {
do {
do {
$t279 = ($l9 & 0xFFFFFFFF);
if ($t279 === 0) { break 1; } elseif ($t279 === 1) { break 6; } elseif ($t279 === 2) { break 6; } elseif ($t279 === 3) { break 6; } elseif ($t279 === 4) { break 2; } elseif ($t279 === 5) { break 6; } elseif ($t279 === 6) { break 5; } elseif ($t279 === 7) { break 6; } elseif ($t279 === 8) { break 4; } else { break 1; }
} while (false);
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t280;
$t281 = ($l10 === 1684632167);
if ($t281) { break 2; }
$t282 = ($l10 !== 1937010532);
if ($t282) { break 5; }
do {
$t283 = ($l3 < 1);
if ($t283) { break 1; }
F64::run(($l2 + 1784) & 0xFFFFFFFF);
} while (false);
do {
$l16 = $l14 * (0.45);
$t284 = ($l15 < $l16);
if ($t284) { break 1; }
$t285 = ($l16 != $l16);
if ($t285) { break 1; }
do {
$t286 = ($l15 == $l16);
if ($t286) { break 1; }
$l15 = $l16;
break 2;
} while (false);
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) | (\unpack('q', \pack('e', $l15))[1]))))[1];
} while (false);
__storeI64($l2 + 1728, 0);
__storeI64($l2 + 1720, 12);
__storeI32($l2 + 1716, 0);
__storeI32($l2 + 1712, 1090295);
$l16 = $l14 * (0.25);
F208::run(($l2 + 128) & 0xFFFFFFFF, $l16);
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t287;
__storeI64($l2 + 1368, $l3);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1360, $t288);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1352, $t289);
F191::run(($l2 + 1352) & 0xFFFFFFFF, ($l2 + 1712) & 0xFFFFFFFF);
do {
$t290 = ($l3 < 1);
if ($t290) { break 1; }
F64::run(($l2 + 1352) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1712) & 0xFFFFFFFF, 1090248, 6, 2233915637);
F208::run(($l2 + 104) & 0xFFFFFFFF, $l16);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t291;
__storeI64($l2 + 1344, $l3);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1336, $t292);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1328, $t293);
F191::run(($l2 + 1328) & 0xFFFFFFFF, ($l2 + 1712) & 0xFFFFFFFF);
do {
$t294 = ($l3 < 1);
if ($t294) { break 1; }
F64::run(($l2 + 1328) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1712) & 0xFFFFFFFF, 1090520, 5, 2233915637);
F208::run(($l2 + 80) & 0xFFFFFFFF, $l15);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t295;
__storeI64($l2 + 1320, $l3);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1312, $t296);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1304, $t297);
F191::run(($l2 + 1304) & 0xFFFFFFFF, ($l2 + 1712) & 0xFFFFFFFF);
do {
$t298 = ($l3 < 1);
if ($t298) { break 1; }
F64::run(($l2 + 1304) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1712) & 0xFFFFFFFF, 1090600, 8, 2233915637);
F191::run(($l2 + 2056) & 0xFFFFFFFF, ($l2 + 1712) & 0xFFFFFFFF);
F186::run(($l2 + 1712) & 0xFFFFFFFF, 1068167, 3, 2233915637);
F187::run($l0, ($l2 + 1712) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t300 = ($t299 < 1);
if ($t300) { break 1; }
F64::run(($l2 + 1712) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1704, 0);
__storeI64($l2 + 1696, 12);
__storeI32($l2 + 1692, 0);
__storeI32($l2 + 1688, 1090295);
$l14 = $l14 * (0.75);
F208::run(($l2 + 56) & 0xFFFFFFFF, $l14);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t301;
__storeI64($l2 + 1296, $l3);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1288, $t302);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1280, $t303);
F191::run(($l2 + 1280) & 0xFFFFFFFF, ($l2 + 1688) & 0xFFFFFFFF);
do {
$t304 = ($l3 < 1);
if ($t304) { break 1; }
F64::run(($l2 + 1280) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1688) & 0xFFFFFFFF, 1090248, 6, 2233915637);
F208::run(($l2 + 32) & 0xFFFFFFFF, $l14);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t305;
__storeI64($l2 + 1272, $l3);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1264, $t306);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1256, $t307);
F191::run(($l2 + 1256) & 0xFFFFFFFF, ($l2 + 1688) & 0xFFFFFFFF);
do {
$t308 = ($l3 < 1);
if ($t308) { break 1; }
F64::run(($l2 + 1256) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1688) & 0xFFFFFFFF, 1090520, 5, 2233915637);
F208::run(($l2 + 8) & 0xFFFFFFFF, $l15);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t309;
__storeI64($l2 + 1248, $l3);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1240, $t310);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1232, $t311);
F191::run(($l2 + 1232) & 0xFFFFFFFF, ($l2 + 1688) & 0xFFFFFFFF);
do {
$t312 = ($l3 < 1);
if ($t312) { break 1; }
F64::run(($l2 + 1232) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1688) & 0xFFFFFFFF, 1090600, 8, 2233915637);
F191::run(($l2 + 2056) & 0xFFFFFFFF, ($l2 + 1688) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 2072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t313 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t314 = ($t313 < 1);
if ($t314) { break 1; }
F64::run(($l2 + 2056) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1688) & 0xFFFFFFFF, 1068167, 3, 2233915637);
F187::run($l0, ($l2 + 1688) & 0xFFFFFFFF);
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t316 = ($t315 < 1);
if ($t316) { break 12; }
$l8 = ($l2 + 1688) & 0xFFFFFFFF;
break 11;
} while (false);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t317 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t318 = ($t317 !== 7809632533413520758);
if ($t318) { break 4; }
do {
$t319 = ($l3 < 1);
if ($t319) { break 1; }
F64::run(($l2 + 1784) & 0xFFFFFFFF);
} while (false);
$l16 = $l14 * (0.5);
F237::run($l0, $l16, 0.0, $l16, $l14, ($l2 + 2056) & 0xFFFFFFFF, $l15);
if (($addr = $l2 + 2072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t320 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t321 = ($t320 < 1);
if ($t321) { break 11; }
$l8 = ($l2 + 2056) & 0xFFFFFFFF;
break 10;
} while (false);
do {
$t322 = ($l3 < 1);
if ($t322) { break 1; }
F64::run(($l2 + 1784) & 0xFFFFFFFF);
} while (false);
$l16 = $l14 * (0.5);
F237::run($l0, 0.0, $l16, $l14, $l16, ($l2 + 2056) & 0xFFFFFFFF, $l15);
F237::run($l0, $l16, 0.0, $l16, $l14, ($l2 + 2056) & 0xFFFFFFFF, $l15);
if (($addr = $l2 + 2072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t324 = ($t323 < 1);
if ($t324) { break 10; }
$l8 = ($l2 + 2056) & 0xFFFFFFFF;
break 9;
} while (false);
$t325 = F21::run($l8, 1059242, 12);
$t326 = $t325;
if ($t326) { break 2; }
do {
$t327 = ($l3 < 1);
if ($t327) { break 1; }
F64::run(($l2 + 1784) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1728, 0);
__storeI64($l2 + 1720, 13);
__storeI32($l2 + 1716, 0);
__storeI32($l2 + 1712, 1090626);
$l14 = $l14 * (0.5);
F208::run(($l2 + 272) & 0xFFFFFFFF, $l14);
if (($addr = $l2 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t328;
__storeI64($l2 + 1368, $l3);
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1360, $t329);
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1352, $t330);
F191::run(($l2 + 1352) & 0xFFFFFFFF, ($l2 + 1712) & 0xFFFFFFFF);
do {
$t331 = ($l3 < 1);
if ($t331) { break 1; }
F64::run(($l2 + 1352) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1712) & 0xFFFFFFFF, 1090385, 10, 2233915637);
F208::run(($l2 + 248) & 0xFFFFFFFF, $l14);
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t332;
__storeI64($l2 + 1344, $l3);
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1336, $t333);
if (($addr = $l2 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1328, $t334);
F191::run(($l2 + 1328) & 0xFFFFFFFF, ($l2 + 1712) & 0xFFFFFFFF);
do {
$t335 = ($l3 < 1);
if ($t335) { break 1; }
F64::run(($l2 + 1328) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1712) & 0xFFFFFFFF, 1090600, 8, 2233915637);
F191::run(($l2 + 2056) & 0xFFFFFFFF, ($l2 + 1712) & 0xFFFFFFFF);
F186::run(($l2 + 1712) & 0xFFFFFFFF, 1068167, 3, 2233915637);
F187::run($l0, ($l2 + 1712) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t337 = ($t336 < 1);
if ($t337) { break 1; }
F64::run(($l2 + 1712) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1704, 0);
__storeI64($l2 + 1696, 9);
__storeI32($l2 + 1692, 0);
__storeI32($l2 + 1688, 1090359);
F208::run(($l2 + 224) & 0xFFFFFFFF, $l14);
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t338 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t338;
__storeI64($l2 + 1320, $l3);
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t339 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1312, $t339);
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1304, $t340);
F191::run(($l2 + 1304) & 0xFFFFFFFF, ($l2 + 1688) & 0xFFFFFFFF);
do {
$t341 = ($l3 < 1);
if ($t341) { break 1; }
F64::run(($l2 + 1304) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1688) & 0xFFFFFFFF, 1090275, 5, 2233915637);
F208::run(($l2 + 200) & 0xFFFFFFFF, $l14);
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t342;
__storeI64($l2 + 1296, $l3);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t343 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1288, $t343);
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1280, $t344);
F191::run(($l2 + 1280) & 0xFFFFFFFF, ($l2 + 1688) & 0xFFFFFFFF);
do {
$t345 = ($l3 < 1);
if ($t345) { break 1; }
F64::run(($l2 + 1280) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1688) & 0xFFFFFFFF, 1090698, 9, 2233915637);
F208::run(($l2 + 176) & 0xFFFFFFFF, $l14);
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t346;
__storeI64($l2 + 1272, $l3);
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t347 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1264, $t347);
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1256, $t348);
F191::run(($l2 + 1256) & 0xFFFFFFFF, ($l2 + 1688) & 0xFFFFFFFF);
do {
$t349 = ($l3 < 1);
if ($t349) { break 1; }
F64::run(($l2 + 1256) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1688) & 0xFFFFFFFF, 1090385, 10, 2233915637);
F208::run(($l2 + 152) & 0xFFFFFFFF, $l14);
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t350;
__storeI64($l2 + 1248, $l3);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t351 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1240, $t351);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1232, $t352);
F191::run(($l2 + 1232) & 0xFFFFFFFF, ($l2 + 1688) & 0xFFFFFFFF);
do {
$t353 = ($l3 < 1);
if ($t353) { break 1; }
F64::run(($l2 + 1232) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1688) & 0xFFFFFFFF, 1090600, 8, 2233915637);
F191::run(($l2 + 2056) & 0xFFFFFFFF, ($l2 + 1688) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 2072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t355 = ($t354 < 1);
if ($t355) { break 1; }
F64::run(($l2 + 2056) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1688) & 0xFFFFFFFF, 1068167, 3, 2233915637);
F187::run($l0, ($l2 + 1688) & 0xFFFFFFFF);
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t357 = ($t356 < 1);
if ($t357) { break 9; }
$l8 = ($l2 + 1688) & 0xFFFFFFFF;
break 8;
} while (false);
$t358 = F21::run($l8, 1055743, 10);
$t359 = ($t358 === 0);
if ($t359) { break 6; }
} while (false);
F237::run($l0, 0.0, 0.0, $l14, $l14, ($l2 + 2056) & 0xFFFFFFFF, $l15);
$l10 = 0;
$t360 = ($l13 === 10);
if ($t360) { break 3; }
break 4;
} while (false);
if (($addr = $l2 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t362 = ($t361 < 1);
if ($t362) { break 9; }
break 8;
} while (false);
F187::run($l0, 1216408);
break 11;
} while (false);
$t363 = F21::run($l8, 1056687, 10);
$l10 = (int)(($t363 === 0));
} while (false);
do {
$t364 = ($l3 < 1);
if ($t364) { break 1; }
F64::run(($l2 + 1784) & 0xFFFFFFFF);
} while (false);
do {
$t365 = ($l10 === 0);
if ($t365) { break 1; }
F237::run($l0, $l14, 0.0, 0.0, $l14, ($l2 + 2056) & 0xFFFFFFFF, $l15);
if (($addr = $l2 + 2072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t367 = ($t366 < 1);
if ($t367) { break 4; }
$l8 = ($l2 + 2056) & 0xFFFFFFFF;
break 3;
} while (false);
if (($addr = $l2 + 2072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t369 = ($t368 < 1);
if ($t369) { break 3; }
$l8 = ($l2 + 2056) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t370 = ($l3 < 1);
if ($t370) { break 1; }
F64::run(($l2 + 1784) & 0xFFFFFFFF);
} while (false);
$l16 = $l14 * (0.5);
F237::run($l0, 0.0, $l16, $l14, $l16, ($l2 + 2056) & 0xFFFFFFFF, $l15);
if (($addr = $l2 + 2072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t372 = ($t371 < 1);
if ($t372) { break 2; }
$l8 = ($l2 + 2056) & 0xFFFFFFFF;
} while (false);
F64::run($l8);
} while (false);
F187::run($l0, 1216360);
} while (false);
if (($addr = $l2 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t374 = ($t373 < 1);
if ($t374) { break 2; }
} while (false);
F64::run(($l2 + 1128) & 0xFFFFFFFF);
} while (false);
F178::run(($l2 + 1176) & 0xFFFFFFFF);
} while (false);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 2080) & 0xFFFFFFFF;
}
}
