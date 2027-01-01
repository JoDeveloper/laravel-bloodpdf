<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F347 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l5 = ($__bloodpdfEngineG0 - 3712) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__fill($__bloodpdfEngineM, ($l5 + 2616) & 0xFFFFFFFF, 0, 176);
__fill($__bloodpdfEngineM, ($l5 + 2272) & 0xFFFFFFFF, 0, 176);
__fill($__bloodpdfEngineM, ($l5 + 1928) & 0xFFFFFFFF, 0, 176);
if (($addr = $l1 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
__storeF64($l0 + 2024, $l6);
if (($addr = $l1 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
__storeF64($l0 + 2032, $l7);
if (($addr = $l1 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2;
__storeF64($l0 + 2040, $l8);
if (($addr = $l1 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
__storeF64($l0 + 2048, $l9);
__storeI64($l5 + 3688, 0);
__storeI64($l5 + 3696, 0);
__storeI64($l5 + 3704, 0);
F187::run(($l5 + 3688) & 0xFFFFFFFF, 1217920);
F729::run(($l5 + 3688) & 0xFFFFFFFF, $l6);
F187::run(($l5 + 3688) & 0xFFFFFFFF, 1217968);
F729::run(($l5 + 3688) & 0xFFFFFFFF, $l7);
F187::run(($l5 + 3688) & 0xFFFFFFFF, 1218016);
F729::run(($l5 + 3688) & 0xFFFFFFFF, $l8);
F187::run(($l5 + 3688) & 0xFFFFFFFF, 1217992);
F729::run(($l5 + 3688) & 0xFFFFFFFF, $l9);
F187::run(($l5 + 3688) & 0xFFFFFFFF, 1217872);
F264::run($l5, ($l5 + 3688) & 0xFFFFFFFF);
__storeI32($l5 + 1524, 0);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1536, $t4);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1528, $t5);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l5 + 1520, $t6);
F730::run(($l5 + 3408) & 0xFFFFFFFF, ($l5 + 1520) & 0xFFFFFFFF);
do {
if (($addr = $l5 + 1536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t7 < 1);
if ($t8) { break 1; }
F64::run(($l5 + 1520) & 0xFFFFFFFF);
} while (false);
$t9 = F731::run(($l5 + 3408) & 0xFFFFFFFF, 1218064);
$l1 = $t9;
$t10 = F731::run(($l5 + 3408) & 0xFFFFFFFF, 1218040);
$l10 = $t10;
F730::run(($l5 + 24) & 0xFFFFFFFF, ($l0 + 1880) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l5 + 3128) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, 280);
F730::run(($l5 + 24) & 0xFFFFFFFF, ($l0 + 1904) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l5 + 2848) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, 280);
F732::run(($l5 + 3408) & 0xFFFFFFFF, ($l5 + 3128) & 0xFFFFFFFF, $l1);
F732::run(($l5 + 3408) & 0xFFFFFFFF, ($l5 + 2848) & 0xFFFFFFFF, $l10);
$l11 = ($l0 + 1952) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$t13 = __loadI6432U($l11);
F85::run($t13);
} while (false);
__storeI64($l11 + 16, 0);
__storeI64($l11 + 8, 0);
__storeI64($l11, 0);
$l1 = ($l0 + 1976) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 1992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = __loadI6432U($l1);
F85::run($t16);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l12 = ($l0 + 1928) & 0xFFFFFFFF;
$l10 = ($l5 + 2824) & 0xFFFFFFFF;
if (($addr = $l5 + 3560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t17;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t18 = ($l13 === 0);
if ($t18) { break 1; }
F666::run(($l5 + 2816) & 0xFFFFFFFF, ($l5 + 3408) & 0xFFFFFFFF, $l1, 1224528);
if (($addr = $l5 + 2816) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$t20 = ($t19 === 0);
if ($t20) { break 5; }
if (($addr = $l5 + 2840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t21;
do {
$t22 = F733::run($l10, 1217896);
$t23 = (($t22 & 1) === 0);
if ($t23) { break 1; }
do {
$t24 = ($l14 < 1);
if ($t24) { break 1; }
F64::run($l10);
} while (false);
$t25 = F734::run(($l5 + 3408) & 0xFFFFFFFF, $l1, 1244976);
$l15 = $t25;
$t26 = F74::run($l11, 8, 1102528187);
$l16 = $t26;
__storeI328($l16 + 4, 0);
__storeI32($l16, $l15);
break 6;
} while (false);
$t27 = F733::run($l10, 1217944);
$t28 = $t27 & 1;
if ($t28) { break 2; }
$t29 = F733::run($l10, 1247616);
$l15 = $t29;
$t30 = ($l14 >= 1);
if ($t30) { break 3; }
break 4;
} while (false);
__storeI64($l5 + 2808, 0);
__storeI64($l5 + 2800, 0);
__storeI64($l5 + 2792, 0);
__storeI64($l5 + 1512, 0);
__storeI64($l5 + 1504, 490);
__storeI32($l5 + 1500, 0);
__storeI32($l5 + 1496, 1049297);
F353::run(($l5 + 2616) & 0xFFFFFFFF, ($l5 + 1496) & 0xFFFFFFFF, 1000, $l6, $l7);
if (($addr = $l5 + 2784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t31;
__copy($__bloodpdfEngineM, ($l5 + 2448) & 0xFFFFFFFF, ($l5 + 2616) & 0xFFFFFFFF, 168);
$t32 = F74::run(($l5 + 2792) & 0xFFFFFFFF, 168, 1102528187);
__copy($__bloodpdfEngineM, $t32, ($l5 + 2448) & 0xFFFFFFFF, 168);
if (($addr = $l5 + 3376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t33;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = ($l13 === 0);
if ($t34) { break 2; }
if (($addr = $l5 + 3368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F353::run(($l5 + 2272) & 0xFFFFFFFF, ($t35 + $l10) & 0xFFFFFFFF, $l1, $l6, $l7);
__copy($__bloodpdfEngineM, ($l5 + 2104) & 0xFFFFFFFF, ($l5 + 2272) & 0xFFFFFFFF, 168);
__fill($__bloodpdfEngineM, ($l5 + 2272) & 0xFFFFFFFF, 0, 168);
if (($addr = $l5 + 2440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t36;
$t37 = F74::run(($l5 + 2792) & 0xFFFFFFFF, 168, 1102528187);
__copy($__bloodpdfEngineM, $t37, ($l5 + 2104) & 0xFFFFFFFF, 168);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l10 = ($l10 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F337::run(($l5 + 3128) & 0xFFFFFFFF);
if (($addr = $l5 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t38;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = ($l13 === 0);
if ($t39) { break 2; }
if (($addr = $l5 + 3088) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F353::run(($l5 + 1928) & 0xFFFFFFFF, ($t40 + $l10) & 0xFFFFFFFF, $l1, $l6, $l7);
__copy($__bloodpdfEngineM, ($l5 + 1760) & 0xFFFFFFFF, ($l5 + 1928) & 0xFFFFFFFF, 168);
__fill($__bloodpdfEngineM, ($l5 + 1928) & 0xFFFFFFFF, 0, 168);
if (($addr = $l5 + 2096) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t41;
$t42 = F74::run(($l5 + 2792) & 0xFFFFFFFF, 168, 1102528187);
__copy($__bloodpdfEngineM, $t42, ($l5 + 1760) & 0xFFFFFFFF, 168);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l10 = ($l10 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F337::run(($l5 + 2848) & 0xFFFFFFFF);
if (($addr = $l5 + 2792) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t43;
if (($addr = $l5 + 2800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t44;
F354::run(($l5 + 1592) & 0xFFFFFFFF, $l1, $l13);
if (($addr = $l5 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F355::run($l1, $l13, $t45);
do {
$t46 = (($l3 & 1) === 0);
if ($t46) { break 1; }
if (($addr = $l5 + 1640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 1648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F283::run(($l5 + 1568) & 0xFFFFFFFF, $l2, $t47, $t48);
if (($addr = $l5 + 1576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t49;
$l13 = $l14;
if (($addr = $l5 + 1568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t50;
$l1 = $l15;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t51 = ($l13 === 0);
if ($t51) { break 2; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1560, $t52);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1552, $t53);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1544, $t54);
$t55 = F74::run($l4, 24, 1102528187);
$l10 = $t55;
if (($addr = $l5 + 1560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t56);
if (($addr = $l5 + 1552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t57);
if (($addr = $l5 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t58);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t59 = __loadI64(0 + 1298456);
$l13 = $t59;
$l17 = $l13 & 4294967295;
__storeI64(0 + 1298456, ((($l17 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1)))) | ($l13 & -4294967296));
if (($addr = $l5 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t60;
F344::run($l15, ($l15) ? ((($l17 === 0)) ? $l14 : 0) : $l14, $l17);
__storeI6432(0 + 1298456, $l13);
} while (false);
F735::run(($l5 + 24) & 0xFFFFFFFF, ($l5 + 3408) & 0xFFFFFFFF, ($l5 + 1592) & 0xFFFFFFFF, $l6, $l7);
F359::run(($l5 + 1592) & 0xFFFFFFFF);
F338::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l5 + 24) & 0xFFFFFFFF, 1472);
__copy($__bloodpdfEngineM, ($l5 + 24) & 0xFFFFFFFF, ($l5 + 3408) & 0xFFFFFFFF, 280);
$l1 = ($l0 + 1472) & 0xFFFFFFFF;
F337::run($l1);
__copy($__bloodpdfEngineM, $l1, ($l5 + 24) & 0xFFFFFFFF, 280);
$__bloodpdfEngineG0 = ($l5 + 3712) & 0xFFFFFFFF;
return;
} while (false);
do {
$t61 = ($l14 < 1);
if ($t61) { break 1; }
F64::run($l10);
} while (false);
$t62 = F734::run(($l5 + 3408) & 0xFFFFFFFF, $l1, 1244976);
$l15 = $t62;
$t63 = F74::run($l11, 8, 1102528187);
$l16 = $t63;
__storeI328($l16 + 4, 1);
__storeI32($l16, $l15);
break 3;
} while (false);
F64::run($l10);
} while (false);
$t64 = (($l15 & 1) === 0);
if ($t64) { break 1; }
$t65 = F734::run(($l5 + 3408) & 0xFFFFFFFF, $l1, $l12);
} while (false);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
}
}
