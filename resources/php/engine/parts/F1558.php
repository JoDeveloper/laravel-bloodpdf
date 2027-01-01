<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1558 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0;
$l9 = ($__bloodpdfEngineG0 - 2656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
__storeI64($l9 + 1336, 0);
__storeI64($l9 + 1328, 0);
__storeI64($l9 + 1320, 0);
__storeI64($l9 + 1312, 0);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t0;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1;
$l12 = 0;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l11 === $l13);
if ($t2) { break 2; }
$l14 = ($l10 + $l12) & 0xFFFFFFFF;
$l15 = ($l14 + 280) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = ($l14 + 432) & 0xFFFFFFFF;
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t5 = F116::run($l6, $t3, $t4);
$l17 = $t5;
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t8 = F117::run($l6, $t6, $t7);
__storeF64($l9 + 1304, $l17 - $t8);
$t9 = __loadF64((($l14 + 392) & 0xFFFFFFFF));
$t10 = __loadF64((($l14 + 384) & 0xFFFFFFFF));
$l18 = $t10;
__storeF64($l9 + 1296, $t9 - $l18);
$t11 = __loadF64((($l14 + 416) & 0xFFFFFFFF));
__storeF64($l9 + 1288, $t11 - $l17);
$t12 = __loadF64((($l14 + 408) & 0xFFFFFFFF));
__storeF64($l9 + 1280, $l18 + $t12);
F1559::run(($l9 + 1984) & 0xFFFFFFFF, ($l9 + 1312) & 0xFFFFFFFF, ($l9 + 1280) & 0xFFFFFFFF, (int)(($l13 !== 0)));
if (($addr = $l9 + 2008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1336, $t13);
if (($addr = $l9 + 2000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1328, $t14);
if (($addr = $l9 + 1992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1320, $t15);
if (($addr = $l9 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1312, $t16);
$l12 = ($l12 + 464) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
continue 1;
}
} while (false);
$l19 = ($l9 + 2504) & 0xFFFFFFFF;
$l20 = ($l9 + 2584) & 0xFFFFFFFF;
$l21 = ($l9 + 2304) & 0xFFFFFFFF;
$l22 = ($l9 + 1176) & 0xFFFFFFFF;
$l23 = ((($l9 + 816) & 0xFFFFFFFF) + 312) & 0xFFFFFFFF;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t17;
$l13 = $l11;
$l14 = $l10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l13 === 0);
if ($t18) { break 2; }
__copy($__bloodpdfEngineM, ($l9 + 352) & 0xFFFFFFFF, $l14, 464);
do {
$t19 = ($l24 !== 0);
if ($t19) { break 1; }
F1560::run(($l9 + 352) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 816) & 0xFFFFFFFF, ($l9 + 352) & 0xFFFFFFFF, 464);
do {
do {
if (($addr = $l9 + 1273) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$t21 = ($t20 !== 1);
if ($t21) { break 1; }
F1561::run(($l9 + 352) & 0xFFFFFFFF);
break 2;
} while (false);
do {
if (($addr = $l9 + 1272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t22;
$t23 = $l12;
if ($t23) { break 1; }
F1407::run($l8, $l23);
} while (false);
if (($addr = $l9 + 1118) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t24;
if (($addr = $l9 + 1104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t25;
do {
do {
do {
if (($addr = $l9 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t26;
if (($addr = $l9 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = (int)((((($l25 < -6917529027641081856)) ? (((($l25 >> 56) & 255)) & 31) : $t27) === 0));
$t28 = $l15;
if ($t28) { break 1; }
$t29 = (($l16 & $l7) === 0);
if ($t29) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 1984) & 0xFFFFFFFF, ($l9 + 352) & 0xFFFFFFFF, 312);
F1424::run(($l9 + 1984) & 0xFFFFFFFF);
F1408::run($l8, ($l9 + 1984) & 0xFFFFFFFF);
$t30 = $l15;
if ($t30) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 40) & 0xFFFFFFFF, ($l9 + 352) & 0xFFFFFFFF, 312);
F1424::run(($l9 + 40) & 0xFFFFFFFF);
__storeI32($l9 + 333, ($l16) ? 4278190080 : 0);
F1562::run($l8);
F75::run($l9, 0, 0, 0, 312, 1834967845);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t31;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t32;
__copy($__bloodpdfEngineM, $l26, ($l9 + 40) & 0xFFFFFFFF, 312);
__storeI64($l9 + 32, $l25);
__storeI64($l9 + 24, 1);
__storeI32($l9 + 20, 0);
__storeI32($l9 + 16, $l26);
F76::run($l8, ($l9 + 16) & 0xFFFFFFFF, 1);
if (($addr = $l9 + 1096) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t33;
if (($addr = $l9 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t34;
$t35 = F116::run($l6, $l26, $l18);
$l17 = $l18 * (0.5);
$l27 = $l17 * (0.5);
$l28 = $t35 + $l27;
$t36 = F117::run($l6, $l26, $l18);
$l27 = $l28 - ($t36 - $l27);
__storeF64($l9 + 2648, $l27);
if (($addr = $l9 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t37 - $l28;
__storeF64($l9 + 2632, $l28);
if (($addr = $l9 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t39;
$l30 = ($l17 + $l17) + ($t38 - $l29);
__storeF64($l9 + 2640, $l30);
if (($addr = $l9 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = ($l29 + $t40) - $l17;
__storeF64($l9 + 2624, $l29);
$l17 = 0.0;
F1563::run(($l9 + 2600) & 0xFFFFFFFF, $l29, $l28, $l30, $l27, 0.0, 0.0);
__storeI328($l9 + 2384, 0);
__storeI328($l9 + 1984, 0);
__storeI328($l9 + 2304, 0);
__storeI328($l9 + 2464, 0);
__storeI328($l9 + 2144, 0);
__fill($__bloodpdfEngineM, $l19, 0, 48);
__storeI32($l20 + 7, 0);
__storeI64($l20, 0);
__storeI3216($l9 + 2595, 0);
__storeI64($l9 + 2552, 4607182418800017408);
__storeI328($l9 + 2597, 0);
__storeI64($l9 + 2576, 4607182418800017408);
__storeI64($l9 + 2568, 4607182418800017408);
__storeI64($l9 + 2560, 0);
do {
do {
$t41 = $l12;
if ($t41) { break 1; }
$l27 = 1.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 1.0;
break 2;
} while (false);
if (($addr = $l9 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t42;
if (($addr = $l9 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t43;
if (($addr = $l9 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t44;
if (($addr = $l9 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t45;
if (($addr = $l9 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t46;
if (($addr = $l9 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t47;
} while (false);
__storeF64($l9 + 1968, $l29);
__storeF64($l9 + 1944, $l17);
__storeF64($l9 + 1960, $l27);
__storeF64($l9 + 1936, $l31);
__storeF64($l9 + 1976, $l30);
__storeF64($l9 + 1952, $l28);
do {
do {
do {
$t48 = F1564::run($l0, $l1, 1, $l22);
$t49 = (($t48 & 255) !== 0);
if ($t49) { break 1; }
do {
$t50 = F1564::run($l0, $l1, 4, $l22);
$l25 = $t50;
$t51 = (($l25 & 255) !== 1);
if ($t51) { break 1; }
$l32 = (((($l25 >> 32) & 4294967295)) & 0xFFFFFFFF);
do {
$t52 = $l12;
if ($t52) { break 1; }
F910::run(($l9 + 1440) & 0xFFFFFFFF, $l23);
do {
do {
if (($addr = $l9 + 1440) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
$t54 = ($t53 === 1);
if ($t54) { break 1; }
$l17 = 0.0;
$l27 = 1.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 1.0;
break 2;
} while (false);
if (($addr = $l9 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t55;
if (($addr = $l9 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t56;
if (($addr = $l9 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t57;
if (($addr = $l9 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t58;
if (($addr = $l9 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t59;
if (($addr = $l9 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t60;
} while (false);
__storeF64($l9 + 1424, $l29);
__storeF64($l9 + 1400, $l17);
__storeF64($l9 + 1416, $l27);
__storeF64($l9 + 1392, $l31);
__storeF64($l9 + 1432, $l30);
__storeF64($l9 + 1408, $l28);
F1565::run($l8, ($l9 + 1392) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 1936) & 0xFFFFFFFF, $l23, 48);
if (($addr = $l9 + 1264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1566::run(($l9 + 1440) & 0xFFFFFFFF, $l23, $t61);
__storeF64($l9 + 1880, $l18);
if (($addr = $l9 + 2600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t62;
if (($addr = $l9 + 2608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t63;
F1567::run(($l9 + 1368) & 0xFFFFFFFF, (($l25 === 0)) ? 1298688 : $l26, $l25, $l23);
if (($addr = $l9 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t65 = F1568::run($l0, $l32, ($l9 + 1312) & 0xFFFFFFFF, ($l9 + 2624) & 0xFFFFFFFF, ($l9 + 1368) & 0xFFFFFFFF, ($l9 + 1440) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $t64, $l5, $l6, $l8, 16384.0);
$l32 = $t65;
F1569::run(($l9 + 1440) & 0xFFFFFFFF);
do {
$t66 = (($l32 & 1) === 0);
if ($t66) { break 1; }
F1570::run(($l9 + 1984) & 0xFFFFFFFF);
if (($addr = $l9 + 2616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t68 = ($t67 === 0);
if ($t68) { break 5; }
F85::run($l26);
break 5;
} while (false);
if (($addr = $l9 + 1268) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l9 + 2585, $t69);
__storeI328($l9 + 2584, 1);
break 3;
} while (false);
F1570::run(($l9 + 1984) & 0xFFFFFFFF);
if (($addr = $l9 + 2616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t71 = ($t70 === 0);
if ($t71) { break 3; }
$t72 = __loadI6432U($l9 + 2600);
F85::run($t72);
break 3;
} while (false);
if (($addr = $l9 + 1264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t73;
F1571::run(($l9 + 1440) & 0xFFFFFFFF, $l0, $l1, $l2, $l22, ($l9 + 1312) & 0xFFFFFFFF, ($l9 + 1936) & 0xFFFFFFFF, $l3, $l4, $l26);
__copy($__bloodpdfEngineM, $l21, ($l9 + 1440) & 0xFFFFFFFF, 80);
__storeI328($l9 + 1392, 0);
F1572::run(($l9 + 1440) & 0xFFFFFFFF, $l0, $l1, $l2, $l22, ($l9 + 1312) & 0xFFFFFFFF, ($l9 + 1392) & 0xFFFFFFFF, ($l9 + 1936) & 0xFFFFFFFF, $l3, $l4, $l26);
__copy($__bloodpdfEngineM, ($l9 + 1984) & 0xFFFFFFFF, ($l9 + 1440) & 0xFFFFFFFF, 160);
if (($addr = $l9 + 2600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t74;
if (($addr = $l9 + 2608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t75;
} while (false);
F1567::run(($l9 + 1344) & 0xFFFFFFFF, (($l25 === 0)) ? 1298688 : $l26, $l25, ($l9 + 1936) & 0xFFFFFFFF);
do {
if (($addr = $l9 + 2616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t77 = ($t76 === 0);
if ($t77) { break 1; }
F85::run($l26);
} while (false);
if (($addr = $l9 + 1360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 16, $t78);
if (($addr = $l9 + 1352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 8, $t79);
if (($addr = $l9 + 1344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19, $t80);
if (($addr = $l9 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 2568, $t81);
F1414::run($l8, ($l9 + 1984) & 0xFFFFFFFF);
} while (false);
F1409::run($l8);
$t82 = $l15;
if ($t82) { break 1; }
$t83 = ($l16 === 0);
if ($t83) { break 1; }
$t84 = $l7 & 1;
if ($t84) { break 1; }
__copy($__bloodpdfEngineM, ($l9 + 1984) & 0xFFFFFFFF, ($l9 + 816) & 0xFFFFFFFF, 312);
F1424::run(($l9 + 1984) & 0xFFFFFFFF);
F1408::run($l8, ($l9 + 1984) & 0xFFFFFFFF);
} while (false);
F1561::run(($l9 + 816) & 0xFFFFFFFF);
$t85 = $l12;
if ($t85) { break 1; }
F1409::run($l8);
} while (false);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l14 = ($l14 + 464) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t86 = __loadI64(0 + 1298456);
$l13 = $t86;
$l25 = $l13 & 4294967295;
__storeI64(0 + 1298456, ((($l25 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l25 + 1) ? $v64 : __add64($l25, 1)))) | ($l13 & -4294967296));
F1573::run($l10, ($l10) ? ((($l24 === 0)) ? $l11 : 0) : $l11, $l24);
__storeI6432(0 + 1298456, $l13);
$__bloodpdfEngineG0 = ($l9 + 2656) & 0xFFFFFFFF;
}
}
