<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1511 {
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
$t0 = __loadI32($l7);
$l10 = $t0;
$t1 = __loadI64($l7 + 8);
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
$t3 = __loadI32($l15);
$l16 = ($l14 + 432) & 0xFFFFFFFF;
$t4 = __loadF64($l16);
$t5 = F117::run($l6, $t3, $t4);
$l17 = $t5;
$t6 = __loadI32($l15);
$t7 = __loadF64($l16);
$t8 = F118::run($l6, $t6, $t7);
__storeF64($l9 + 1304, $l17 - $t8);
$t9 = __loadF64((($l14 + 392) & 0xFFFFFFFF));
$t10 = __loadF64((($l14 + 384) & 0xFFFFFFFF));
$l18 = $t10;
__storeF64($l9 + 1296, $t9 - $l18);
$t11 = __loadF64((($l14 + 416) & 0xFFFFFFFF));
__storeF64($l9 + 1288, $t11 - $l17);
$t12 = __loadF64((($l14 + 408) & 0xFFFFFFFF));
__storeF64($l9 + 1280, $l18 + $t12);
F1512::run(($l9 + 1984) & 0xFFFFFFFF, ($l9 + 1312) & 0xFFFFFFFF, ($l9 + 1280) & 0xFFFFFFFF, (int)(($l13 !== 0)));
$t13 = __loadI64($l9 + 2008);
__storeI64($l9 + 1336, $t13);
$t14 = __loadI64($l9 + 2000);
__storeI64($l9 + 1328, $t14);
$t15 = __loadI64($l9 + 1992);
__storeI64($l9 + 1320, $t15);
$t16 = __loadI64($l9 + 1984);
__storeI64($l9 + 1312, $t16);
$l12 = ($l12 + 464) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
$l19 = ($l9 + 2504) & 0xFFFFFFFF;
$l20 = ($l9 + 2584) & 0xFFFFFFFF;
$l21 = ($l9 + 2304) & 0xFFFFFFFF;
$l22 = ($l9 + 1176) & 0xFFFFFFFF;
$l23 = ((($l9 + 816) & 0xFFFFFFFF) + 312) & 0xFFFFFFFF;
$t17 = __loadI64($l7 + 16);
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
F1513::run(($l9 + 352) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 816) & 0xFFFFFFFF, ($l9 + 352) & 0xFFFFFFFF, 464);
do {
do {
$t20 = __loadI328U($l9 + 1273);
$t21 = ($t20 !== 1);
if ($t21) { break 1; }
F1514::run(($l9 + 352) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t22 = __loadI328U($l9 + 1272);
$l12 = $t22;
$t23 = $l12;
if ($t23) { break 1; }
F1375::run($l8, $l23);
} while (false);
$t24 = __loadI328U($l9 + 1118);
$l7 = $t24;
$t25 = __loadI328U($l9 + 1104);
$l16 = $t25;
do {
do {
do {
$t26 = __loadI64($l9 + 1192);
$l25 = $t26;
$t27 = __loadI64($l9 + 1184);
$l15 = (int)((((($l25 < -6917529027641081856)) ? ((__shru64($l25, 56)) & 31) : $t27) === 0));
$t28 = $l15;
if ($t28) { break 1; }
$t29 = (($l16 & $l7) === 0);
if ($t29) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 1984) & 0xFFFFFFFF, ($l9 + 352) & 0xFFFFFFFF, 312);
F1392::run(($l9 + 1984) & 0xFFFFFFFF);
F1376::run($l8, ($l9 + 1984) & 0xFFFFFFFF);
$t30 = $l15;
if ($t30) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 40) & 0xFFFFFFFF, ($l9 + 352) & 0xFFFFFFFF, 312);
F1392::run(($l9 + 40) & 0xFFFFFFFF);
__storeI32($l9 + 333, ($l16) ? 4278190080 : 0);
F1515::run($l8);
F75::run($l9, 0, 0, 0, 312, 1834967845);
$t31 = __loadI64($l9 + 8);
$l25 = $t31;
$t32 = __loadI32($l9);
$l26 = $t32;
__copy($__bloodpdfEngineM, $l26, ($l9 + 40) & 0xFFFFFFFF, 312);
__storeI64($l9 + 32, $l25);
__storeI64($l9 + 24, 1);
__storeI32($l9 + 20, 0);
__storeI32($l9 + 16, $l26);
F76::run($l8, ($l9 + 16) & 0xFFFFFFFF, 1);
$t33 = __loadI32($l9 + 1096);
$l26 = $t33;
$t34 = __loadF64($l9 + 1248);
$l18 = $t34;
$t35 = F117::run($l6, $l26, $l18);
$l17 = $l18 * (0.5);
$l27 = $l17 * (0.5);
$l28 = $t35 + $l27;
$t36 = F118::run($l6, $l26, $l18);
$l27 = $l28 - ($t36 - $l27);
__storeF64($l9 + 2648, $l27);
$t37 = __loadF64($l9 + 1232);
$l28 = $t37 - $l28;
__storeF64($l9 + 2632, $l28);
$t38 = __loadF64($l9 + 1208);
$t39 = __loadF64($l9 + 1200);
$l29 = $t39;
$l30 = ($l17 + $l17) + ($t38 - $l29);
__storeF64($l9 + 2640, $l30);
$t40 = __loadF64($l9 + 1224);
$l29 = ($l29 + $t40) - $l17;
__storeF64($l9 + 2624, $l29);
$l17 = 0.0;
F1516::run(($l9 + 2600) & 0xFFFFFFFF, $l29, $l28, $l30, $l27, 0.0, 0.0);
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
$t42 = __loadF64($l9 + 704);
$l30 = $t42;
$t43 = __loadF64($l9 + 696);
$l29 = $t43;
$t44 = __loadF64($l9 + 680);
$l28 = $t44;
$t45 = __loadF64($l9 + 672);
$l17 = $t45;
$t46 = __loadF64($l9 + 1152);
$l27 = $t46;
$t47 = __loadF64($l9 + 1128);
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
$t48 = F1517::run($l0, $l1, 1, $l22);
$t49 = (($t48 & 255) !== 0);
if ($t49) { break 1; }
do {
$t50 = F1517::run($l0, $l1, 4, $l22);
$l25 = $t50;
$t51 = (($l25 & 255) !== 1);
if ($t51) { break 1; }
$l32 = ((__shru64($l25, 32)) & 0xFFFFFFFF);
do {
$t52 = $l12;
if ($t52) { break 1; }
F855::run(($l9 + 1440) & 0xFFFFFFFF, $l23);
do {
do {
$t53 = __loadI328U($l9 + 1440);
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
$t55 = __loadF64($l9 + 1488);
$l30 = $t55;
$t56 = __loadF64($l9 + 1480);
$l29 = $t56;
$t57 = __loadF64($l9 + 1464);
$l28 = $t57;
$t58 = __loadF64($l9 + 1456);
$l17 = $t58;
$t59 = __loadF64($l9 + 1472);
$l27 = $t59;
$t60 = __loadF64($l9 + 1448);
$l31 = $t60;
} while (false);
__storeF64($l9 + 1424, $l29);
__storeF64($l9 + 1400, $l17);
__storeF64($l9 + 1416, $l27);
__storeF64($l9 + 1392, $l31);
__storeF64($l9 + 1432, $l30);
__storeF64($l9 + 1408, $l28);
F1518::run($l8, ($l9 + 1392) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 1936) & 0xFFFFFFFF, $l23, 48);
$t61 = __loadI32($l9 + 1264);
F1519::run(($l9 + 1440) & 0xFFFFFFFF, $l23, $t61);
__storeF64($l9 + 1880, $l18);
$t62 = __loadI32($l9 + 2600);
$l26 = $t62;
$t63 = __loadI64($l9 + 2608);
$l25 = $t63;
F1520::run(($l9 + 1368) & 0xFFFFFFFF, (($l25 === 0)) ? 1298624 : $l26, $l25, $l23);
$t64 = __loadF64($l9 + 1256);
$t65 = F1521::run($l0, $l32, ($l9 + 1312) & 0xFFFFFFFF, ($l9 + 2624) & 0xFFFFFFFF, ($l9 + 1368) & 0xFFFFFFFF, ($l9 + 1440) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $t64, $l5, $l6, $l8, 16384.0);
$l32 = $t65;
F1522::run(($l9 + 1440) & 0xFFFFFFFF);
do {
$t66 = (($l32 & 1) === 0);
if ($t66) { break 1; }
F1523::run(($l9 + 1984) & 0xFFFFFFFF);
$t67 = __loadI64($l9 + 2616);
$t68 = ($t67 === 0);
if ($t68) { break 5; }
F85::run($l26);
break 5;
} while (false);
$t69 = __loadI32($l9 + 1268);
__storeI32($l9 + 2585, $t69);
__storeI328($l9 + 2584, 1);
break 3;
} while (false);
F1523::run(($l9 + 1984) & 0xFFFFFFFF);
$t70 = __loadI64($l9 + 2616);
$t71 = ($t70 === 0);
if ($t71) { break 3; }
$t72 = __loadI6432U($l9 + 2600);
F85::run($t72);
break 3;
} while (false);
$t73 = __loadI32($l9 + 1264);
$l26 = $t73;
F1524::run(($l9 + 1440) & 0xFFFFFFFF, $l0, $l1, $l2, $l22, ($l9 + 1312) & 0xFFFFFFFF, ($l9 + 1936) & 0xFFFFFFFF, $l3, $l4, $l26);
__copy($__bloodpdfEngineM, $l21, ($l9 + 1440) & 0xFFFFFFFF, 80);
__storeI328($l9 + 1392, 0);
F1525::run(($l9 + 1440) & 0xFFFFFFFF, $l0, $l1, $l2, $l22, ($l9 + 1312) & 0xFFFFFFFF, ($l9 + 1392) & 0xFFFFFFFF, ($l9 + 1936) & 0xFFFFFFFF, $l3, $l4, $l26);
__copy($__bloodpdfEngineM, ($l9 + 1984) & 0xFFFFFFFF, ($l9 + 1440) & 0xFFFFFFFF, 160);
$t74 = __loadI32($l9 + 2600);
$l26 = $t74;
$t75 = __loadI64($l9 + 2608);
$l25 = $t75;
} while (false);
F1520::run(($l9 + 1344) & 0xFFFFFFFF, (($l25 === 0)) ? 1298624 : $l26, $l25, ($l9 + 1936) & 0xFFFFFFFF);
do {
$t76 = __loadI64($l9 + 2616);
$t77 = ($t76 === 0);
if ($t77) { break 1; }
F85::run($l26);
} while (false);
$t78 = __loadI64($l9 + 1360);
__storeI64($l19 + 16, $t78);
$t79 = __loadI64($l9 + 1352);
__storeI64($l19 + 8, $t79);
$t80 = __loadI64($l9 + 1344);
__storeI64($l19, $t80);
$t81 = __loadF64($l9 + 1256);
__storeF64($l9 + 2568, $t81);
F1382::run($l8, ($l9 + 1984) & 0xFFFFFFFF);
} while (false);
F1377::run($l8);
$t82 = $l15;
if ($t82) { break 1; }
$t83 = ($l16 === 0);
if ($t83) { break 1; }
$t84 = $l7 & 1;
if ($t84) { break 1; }
__copy($__bloodpdfEngineM, ($l9 + 1984) & 0xFFFFFFFF, ($l9 + 816) & 0xFFFFFFFF, 312);
F1392::run(($l9 + 1984) & 0xFFFFFFFF);
F1376::run($l8, ($l9 + 1984) & 0xFFFFFFFF);
} while (false);
F1514::run(($l9 + 816) & 0xFFFFFFFF);
$t85 = $l12;
if ($t85) { break 1; }
F1377::run($l8);
} while (false);
$l13 = __add64($l13, -1);
$l14 = ($l14 + 464) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t86 = __loadI64(0 + 1298392);
$l13 = $t86;
$l25 = $l13 & 4294967295;
__storeI64(0 + 1298392, ((($l25 === 4294967295)) ? 4294967295 : (__add64($l25, 1))) | ($l13 & -4294967296));
F1526::run($l10, ($l10) ? ((($l24 === 0)) ? $l11 : 0) : $l11, $l24);
__storeI6432(0 + 1298392, $l13);
$__bloodpdfEngineG0 = ($l9 + 2656) & 0xFFFFFFFF;
}
}
