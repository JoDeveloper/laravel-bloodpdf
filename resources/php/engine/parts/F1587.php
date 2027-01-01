<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1587 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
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
$l29 = 0.0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l9 = ($__bloodpdfEngineG0 - 2752) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
F1851::run(($l9 + 2640) & 0xFFFFFFFF, $l3);
F1851::run(($l9 + 2624) & 0xFFFFFFFF, $l4);
F1851::run(($l9 + 2608) & 0xFFFFFFFF, $l5);
F1851::run(($l9 + 2592) & 0xFFFFFFFF, $l6);
if (((((F1852::run(($l9 + 2640) & 0xFFFFFFFF, ($l9 + 2624) & 0xFFFFFFFF, ($l9 + 2608) & 0xFFFFFFFF, ($l9 + 2592) & 0xFFFFFFFF)) & 1) === 0))) { goto B39; }
$l10 = (namespace\__loadF64($l9 + 2640));
$l3 = (F1419::run($l2));
if (($l3 & 1)) { goto B45; }
$l4 = (namespace\__loadI328U($l9 + 2652));
if ((($l4 === 2))) { goto B50; }
if ((($l4 !== 5))) { goto B45; }
if (((((int)(($l10 >= (1.5)))) === 0))) { goto B45; }
B50:
$l11 = (namespace\__loadF64($l1 + 16));
$l12 = (namespace\__loadF64($l1 + 24));
F1550::run(($l9 + 2528) & 0xFFFFFFFF, $l2, $l11, $l12);
if ((($l4 !== 2))) { goto B66; }
$l13 = (namespace\__loadF64($l1 + 8));
$l14 = (namespace\__loadF64($l1));
$l15 = 0.0;
$l16 = 0.0;
$l17 = $l10 + $l10;
$l18 = $l11 - $l17;
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B75; }
$l16 = $l18;
if ((($l18 != (0.0)))) { goto B75; }
$l16 = 0.0;
B75:
$l18 = $l10 + $l13;
$l19 = $l10 + $l14;
$l17 = $l12 - $l17;
if (((((int)(($l17 >= (0.0)))) === 0))) { goto B87; }
$l15 = $l17;
if ((($l17 != (0.0)))) { goto B87; }
$l15 = 0.0;
B87:
namespace\__storeF64($l9 + 2520, $l15);
namespace\__storeF64($l9 + 2512, $l16);
namespace\__storeF64($l9 + 2504, $l18);
namespace\__storeF64($l9 + 2496, $l19);
F1401::run(($l9 + 2432) & 0xFFFFFFFF, ($l9 + 2528) & 0xFFFFFFFF, $l10);
F1550::run(($l9 + 2368) & 0xFFFFFFFF, ($l9 + 2432) & 0xFFFFFFFF, $l16, $l15);
$t18 = namespace\__loadF64($l9 + 2368);
$t19 = namespace\__loadF64($l9 + 2432);
$t20 = namespace\__loadF64($l9 + 2376);
$t21 = namespace\__loadF64($l9 + 2440);
$t22 = namespace\__loadF64($l9 + 2384);
$t23 = namespace\__loadF64($l9 + 2448);
$t24 = namespace\__loadF64($l9 + 2392);
$t25 = namespace\__loadF64($l9 + 2456);
if (((((int)((((((\abs(($t18 - $t19))) + (\abs(($t20 - $t21)))) + (\abs(($t22 - $t23)))) + (\abs(($t24 - $t25)))) < (0.001)))) === 0))) { goto B65; }
if (((((int)(($l16 > (0.0)))) === 0))) { goto B65; }
if (((((int)(($l15 > (0.0)))) === 0))) { goto B65; }
$t29 = namespace\__loadF64($l9 + 2528);
$t30 = namespace\__loadF32($l9 + 2560);
if (((((F1964::run($t29, $t30, $l10)) & 1) === 0))) { goto B65; }
$t33 = namespace\__loadF64($l9 + 2536);
$t34 = namespace\__loadF32($l9 + 2564);
if (((((F1964::run($t33, $t34, $l10)) & 1) === 0))) { goto B65; }
$t37 = namespace\__loadF64($l9 + 2544);
$t38 = namespace\__loadF32($l9 + 2568);
if (((((F1964::run($t37, $t38, $l10)) & 1) === 0))) { goto B65; }
$t41 = namespace\__loadF64($l9 + 2552);
$t42 = namespace\__loadF32($l9 + 2572);
if (((((F1964::run($t41, $t42, $l10)) & 1) === 0))) { goto B65; }
namespace\__storeF64($l9 + 952, $l12 - $l10);
namespace\__storeF64($l9 + 944, $l11 - $l10);
$l11 = $l10 * (0.5);
namespace\__storeF64($l9 + 936, $l11 + $l13);
namespace\__storeF64($l9 + 928, $l11 + $l14);
F1401::run(($l9 + 864) & 0xFFFFFFFF, ($l9 + 2528) & 0xFFFFFFFF, $l11);
$t45 = namespace\__loadI32($l9 + 2648);
F1834::run($l0, ($l9 + 928) & 0xFFFFFFFF, ($l9 + 864) & 0xFFFFFFFF, $t45, $l10, 2);
goto B37;
B66:
$l18 = 1.0;
$l16 = \floor((namespace\__fdiv(((\floor((($l10 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0))));
if ((($l16 < (1.0)))) { goto B147; }
if ((($l16 != $l16))) { goto B147; }
$l18 = $l16;
if ((($l16 != (1.0)))) { goto B147; }
$l18 = 1.0;
B147:
$l15 = (namespace\__loadF64($l1 + 8));
$l13 = (namespace\__loadF64($l1));
$l14 = 0.0;
$l17 = 0.0;
$l16 = $l18 * (0.75);
$l18 = $l16 + $l16;
$l19 = $l11 - $l18;
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B164; }
$l17 = $l19;
if ((($l19 != (0.0)))) { goto B164; }
$l17 = 0.0;
B164:
$l19 = $l16 + $l15;
$l20 = $l13 + $l16;
$l18 = $l12 - $l18;
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B177; }
$l14 = $l18;
if ((($l18 != (0.0)))) { goto B177; }
$l14 = 0.0;
B177:
namespace\__storeF64($l9 + 2360, $l14);
namespace\__storeF64($l9 + 2352, $l17);
namespace\__storeF64($l9 + 2344, $l19);
namespace\__storeF64($l9 + 2336, $l20);
F1401::run(($l9 + 800) & 0xFFFFFFFF, ($l9 + 2528) & 0xFFFFFFFF, $l16);
F1550::run(($l9 + 736) & 0xFFFFFFFF, ($l9 + 800) & 0xFFFFFFFF, $l17, $l14);
$l2 = ($l9 + 2648) & 0xFFFFFFFF;
F1854::run($l0, $l1, ($l9 + 2528) & 0xFFFFFFFF, ($l9 + 2336) & 0xFFFFFFFF, ($l9 + 736) & 0xFFFFFFFF, $l2);
$l14 = 0.0;
$l17 = 0.0;
$l16 = $l10 - $l16;
$l18 = $l16 + $l16;
$l19 = $l11 - $l18;
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B196; }
$l17 = $l19;
if ((($l19 != (0.0)))) { goto B196; }
$l17 = 0.0;
B196:
$l19 = $l15 + $l16;
$l20 = $l13 + $l16;
$l18 = $l12 - $l18;
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B209; }
$l14 = $l18;
if ((($l18 != (0.0)))) { goto B209; }
$l14 = 0.0;
B209:
namespace\__storeF64($l9 + 2328, $l14);
namespace\__storeF64($l9 + 2320, $l17);
namespace\__storeF64($l9 + 2312, $l19);
namespace\__storeF64($l9 + 2304, $l20);
$l18 = 0.0;
$l19 = 0.0;
$l20 = $l10 + $l10;
$l11 = $l11 - $l20;
if (((((int)(($l11 >= (0.0)))) === 0))) { goto B224; }
$l19 = $l11;
if ((($l11 != (0.0)))) { goto B224; }
$l19 = 0.0;
B224:
$l11 = $l10 + $l15;
$l15 = $l10 + $l13;
$l12 = $l12 - $l20;
if (((((int)(($l12 >= (0.0)))) === 0))) { goto B236; }
$l18 = $l12;
if ((($l12 != (0.0)))) { goto B236; }
$l18 = 0.0;
B236:
namespace\__storeF64($l9 + 2296, $l18);
namespace\__storeF64($l9 + 2288, $l19);
namespace\__storeF64($l9 + 2280, $l11);
namespace\__storeF64($l9 + 2272, $l15);
F1401::run(($l9 + 672) & 0xFFFFFFFF, ($l9 + 2528) & 0xFFFFFFFF, $l16);
F1550::run(($l9 + 544) & 0xFFFFFFFF, ($l9 + 672) & 0xFFFFFFFF, $l17, $l14);
F1401::run(($l9 + 608) & 0xFFFFFFFF, ($l9 + 2528) & 0xFFFFFFFF, $l10);
F1550::run(($l9 + 480) & 0xFFFFFFFF, ($l9 + 608) & 0xFFFFFFFF, $l19, $l18);
F1854::run($l0, ($l9 + 2304) & 0xFFFFFFFF, ($l9 + 544) & 0xFFFFFFFF, ($l9 + 2272) & 0xFFFFFFFF, ($l9 + 480) & 0xFFFFFFFF, $l2);
goto B37;
B65:
F1854::run($l0, $l1, ($l9 + 2528) & 0xFFFFFFFF, ($l9 + 2496) & 0xFFFFFFFF, ($l9 + 2368) & 0xFFFFFFFF, ($l9 + 2648) & 0xFFFFFFFF);
goto B37;
B45:
if ((((($l7 & $l3) & 1) === 0))) { goto B38; }
if (((((namespace\__loadI328U($l9 + 2652)) & 255) !== 2))) { goto B38; }
$l12 = (namespace\__loadF64($l1 + 16));
$l11 = $l10 + $l10;
if (((((int)(($l12 > $l11))) === 0))) { goto B38; }
$l15 = (namespace\__loadF64($l1 + 24));
if (((((int)(($l15 > $l11))) === 0))) { goto B38; }
namespace\__storeI328($l9 + 1976, 0);
namespace\__storeI328($l9 + 2056, 0);
namespace\__storeI328($l9 + 1656, 0);
namespace\__storeI328($l9 + 2136, 0);
namespace\__storeI328($l9 + 1816, 0);
$l11 = (namespace\__loadF64($l1));
$l16 = (namespace\__loadF64($l1 + 8));
$l1 = ($l9 + 2176) & 0xFFFFFFFF;
namespace\__fill($__bloodpdfEngineM, $l1, 0, 48);
namespace\__storeI32($l9 + 2263, 0);
namespace\__storeI64($l9 + 2256, 0);
namespace\__storeI3216($l9 + 2267, 0);
namespace\__storeI64($l9 + 2224, 4607182418800017408);
namespace\__storeI328($l9 + 2269, 0);
namespace\__storeI64($l9 + 2248, 4607182418800017408);
namespace\__storeI64($l9 + 2240, 4607182418800017408);
namespace\__storeI64($l9 + 2232, 0);
$l12 = $l12 + $l11;
$l15 = $l15 + $l16;
F1299::run($l1, $l11, $l16, $l12, $l15);
F1299::run($l1, $l10 + $l11, $l10 + $l16, $l12 - $l10, $l15 - $l10);
namespace\__storeI328($l9 + 2266, 1);
namespace\__storeI328($l9 + 2256, 1);
namespace\__storeI32($l9 + 2257, (namespace\__loadI32($l9 + 2648)));
F1414::run($l0, ($l9 + 1656) & 0xFFFFFFFF);
goto B37;
B39:
$t73 = namespace\__loadF64($l9 + 2592);
$l3 = (namespace\__loadI328U($l9 + 2604));
$l10 = (($l3 < 2)) ? (0.0) : $t73;
$t75 = namespace\__loadF64($l9 + 2608);
$l4 = (namespace\__loadI328U($l9 + 2620));
$l12 = (($l4 < 2)) ? (0.0) : $t75;
$t77 = namespace\__loadF64($l9 + 2624);
$l5 = (namespace\__loadI328U($l9 + 2636));
$l11 = (($l5 < 2)) ? (0.0) : $t77;
$t79 = namespace\__loadF64($l9 + 2640);
$l6 = (namespace\__loadI328U($l9 + 2652));
$l16 = (($l6 < 2)) ? (0.0) : $t79;
if (((((int)(($l16 <= (0.0)))) === 0))) { goto B315; }
if (((((int)(($l11 <= (0.0)))) === 0))) { goto B315; }
if (((((int)(($l12 <= (0.0)))) === 0))) { goto B315; }
if ((($l10 <= (0.0)))) { goto B37; }
B315:
if (((F1419::run($l2)) & 1)) { goto B329; }
$l19 = (namespace\__loadF64($l1 + 16));
$l18 = (namespace\__loadF64($l1 + 24));
F1550::run(($l9 + 1592) & 0xFFFFFFFF, $l2, $l19, $l18);
$l17 = 0.0;
$l14 = 0.0;
$l15 = ($l19 - $l10) - $l11;
if (((((int)(($l15 >= (0.0)))) === 0))) { goto B340; }
$l14 = $l15;
if ((($l15 != (0.0)))) { goto B340; }
$l14 = 0.0;
B340:
$l15 = ($l18 - $l16) - $l12;
if (((((int)(($l15 >= (0.0)))) === 0))) { goto B349; }
$l17 = $l15;
if ((($l15 != (0.0)))) { goto B349; }
$l17 = 0.0;
B349:
namespace\__storeF64($l9 + 1584, $l17);
namespace\__storeF64($l9 + 1576, $l14);
namespace\__storeF64($l9 + 368, $l12);
namespace\__storeF64($l9 + 360, $l11);
namespace\__storeF64($l9 + 352, $l16);
$l15 = (namespace\__loadF64($l1 + 8));
namespace\__storeF64($l9 + 1568, $l16 + $l15);
namespace\__storeF64($l9 + 376, $l10);
$l13 = (namespace\__loadF64($l1));
namespace\__storeF64($l9 + 1560, $l10 + $l13);
F1402::run(($l9 + 288) & 0xFFFFFFFF, ($l9 + 1592) & 0xFFFFFFFF, ($l9 + 352) & 0xFFFFFFFF);
F1550::run(($l9 + 1496) & 0xFFFFFFFF, ($l9 + 288) & 0xFFFFFFFF, $l14, $l17);
$l21 = (namespace\__loadF64($l9 + 1616));
$l20 = (namespace\__loadF64($l9 + 1592));
if (((((int)(($l16 <= (0.0)))) === 0))) { goto B376; }
if (((((int)(($l10 > (0.0)))) === 0))) { goto B376; }
if (((((int)(($l11 <= (0.0)))) === 0))) { goto B376; }
if (((((int)(($l12 <= (0.0)))) === 0))) { goto B376; }
if (((((int)(($l20 <= (0.0)))) === 0))) { goto B376; }
if (((((int)(($l21 <= (0.0)))) === 0))) { goto B376; }
if ((($l3 !== 2))) { goto B376; }
if (((((namespace\__loadI328U($l9 + 2603)) & 255) === 0))) { goto B376; }
F974::run($l0, $l1, ($l9 + 1592) & 0xFFFFFFFF);
namespace\__storeF64($l9 + 280, $l18);
namespace\__storeF64($l9 + 272, $l10);
namespace\__storeF64($l9 + 264, $l15);
namespace\__storeF64($l9 + 256, $l13);
$t106 = namespace\__loadI32($l9 + 2600);
F1853::run($l0, ($l9 + 256) & 0xFFFFFFFF, $t106);
F1409::run($l0);
goto B37;
B376:
namespace\__zero24($l9 + 1472);
if ((((namespace\__loadI328U($l8)) === 0))) { goto B408; }
$l22 = $l19 + $l13;
$l23 = (namespace\__loadF64($l8 + 16));
$l24 = (namespace\__loadF64($l8 + 8));
$t111 = namespace\__loadF64($l8 + 24);
$l25 = $l24 + $t111;
$l26 = (namespace\__loadF64($l8 + 32));
if ((($l13 < ($l24 + (-0.001))))) { goto B421; }
if ((($l15 < ($l23 + (-0.001))))) { goto B421; }
if ((($l22 > ($l25 + (0.001))))) { goto B421; }
if (((((int)((($l18 + $l15) > (($l23 + $l26) + (0.001))))) === 0))) { goto B408; }
B421:
$l27 = $l13;
if ((($l13 > $l24))) { goto B432; }
$l27 = $l13;
if ((($l24 != $l24))) { goto B432; }
if ((($l13 == $l24))) { goto B438; }
$l27 = $l24;
goto B432;
B438:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l24))[1]) & (\unpack('q', \pack('e', $l13))[1]))))[1];
B432:
$l24 = $l15;
if ((($l15 > $l23))) { goto B447; }
$l24 = $l15;
if ((($l23 != $l23))) { goto B447; }
$l24 = $l23;
if ((($l15 != $l23))) { goto B447; }
$l24 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
B447:
if ((($l22 < $l25))) { goto B458; }
if ((($l25 != $l25))) { goto B458; }
if ((($l22 == $l25))) { goto B463; }
$l22 = $l25;
goto B458;
B463:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) | (\unpack('q', \pack('e', $l22))[1]))))[1];
B458:
$l25 = $l18 + $l15;
$l23 = $l23 + $l26;
if ((($l25 < $l23))) { goto B471; }
if ((($l23 != $l23))) { goto B471; }
if ((($l25 == $l23))) { goto B478; }
$l25 = $l23;
goto B471;
B478:
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) | (\unpack('q', \pack('e', $l25))[1]))))[1];
B471:
if (((((int)(($l22 > $l27))) === 0))) { goto B408; }
if (((((int)(($l25 > $l24))) === 0))) { goto B408; }
F1300::run(($l9 + 1472) & 0xFFFFFFFF, $l22, $l24);
F1301::run(($l9 + 1472) & 0xFFFFFFFF, $l27, $l24);
F1301::run(($l9 + 1472) & 0xFFFFFFFF, $l27, $l25);
F1301::run(($l9 + 1472) & 0xFFFFFFFF, $l22, $l25);
F1302::run(($l9 + 1472) & 0xFFFFFFFF);
goto B407;
B408:
F1848::run(($l9 + 1472) & 0xFFFFFFFF, $l1, ($l9 + 1592) & 0xFFFFFFFF);
B407:
if (((((int)(($l14 > (0.0)))) === 0))) { goto B499; }
if (((((int)(($l17 > (0.0)))) === 0))) { goto B499; }
F1848::run(($l9 + 1472) & 0xFFFFFFFF, ($l9 + 1560) & 0xFFFFFFFF, ($l9 + 1496) & 0xFFFFFFFF);
B499:
F974::run($l0, $l1, ($l9 + 1592) & 0xFFFFFFFF);
F1965::run($l0, ($l9 + 1472) & 0xFFFFFFFF, 1);
$l28 = (namespace\__loadF32($l9 + 1624));
$l23 = (($l28 >= (0.0))) ? $l28 : $l20;
$l22 = (namespace\__loadF64($l9 + 1600));
$t135 = F1966::run($l10, $l11, $l22, $l20, $l19, $l14);
$l28 = (namespace\__loadF32($l9 + 1636));
$l25 = (($l28 >= (0.0))) ? $l28 : $l21;
$t137 = F1966::run($l16, $l12, $l25, $l23, $l18, $l17);
F1967::run(($l9 + 48) & 0xFFFFFFFF, $l10, $l16, $l20, $l23, $t135, $t137);
$l28 = (namespace\__loadF32($l9 + 1628));
$l24 = (($l28 >= (0.0))) ? $l28 : $l22;
$l26 = (namespace\__loadF64($l9 + 48));
$t140 = F1966::run($l11, $l10, $l20, $l22, $l19, $l14);
$l28 = (namespace\__loadF32($l9 + 1632));
$l20 = (namespace\__loadF64($l9 + 1608));
$l27 = (($l28 >= (0.0))) ? $l28 : $l20;
$t143 = F1966::run($l16, $l12, $l27, $l24, $l18, $l17);
F1967::run(($l9 + 32) & 0xFFFFFFFF, $l11, $l16, $l22, $l24, $t140, $t143);
$l22 = (namespace\__loadF64($l9 + 32));
$l29 = (namespace\__loadF64($l9 + 40));
$t146 = F1966::run($l11, $l10, $l21, $l20, $l19, $l14);
$t147 = F1966::run($l12, $l16, $l24, $l27, $l18, $l17);
F1967::run(($l9 + 16) & 0xFFFFFFFF, $l11, $l12, $l20, $l27, $t146, $t147);
$l24 = (namespace\__loadF64($l9 + 16));
$l27 = (namespace\__loadF64($l9 + 24));
$t150 = F1966::run($l10, $l11, $l20, $l21, $l19, $l14);
$t151 = F1966::run($l12, $l16, $l23, $l25, $l18, $l17);
F1967::run($l9, $l10, $l12, $l21, $l25, $t150, $t151);
$t152 = namespace\__loadF64($l9 + 56);
$l17 = $l15 + $t152;
namespace\__storeF64($l9 + 1464, $l17);
$l20 = $l13 + $l26;
namespace\__storeF64($l9 + 1456, $l20);
$l21 = $l15 + $l29;
namespace\__storeF64($l9 + 1448, $l21);
$l14 = $l19 + $l13;
$l19 = $l14 - $l22;
namespace\__storeF64($l9 + 1440, $l19);
namespace\__storeF64($l9 + 1432, $l15);
namespace\__storeF64($l9 + 1424, $l14);
namespace\__storeF64($l9 + 1416, $l15);
namespace\__storeF64($l9 + 1408, $l13);
$l23 = (namespace\__loadF64($l9));
$l22 = (namespace\__loadF64($l9 + 8));
$l16 = ($l16 * (0.5)) + $l15;
F1968::run($l0, ($l9 + 2640) & 0xFFFFFFFF, ($l9 + 1408) & 0xFFFFFFFF, $l1, ($l9 + 1592) & 0xFFFFFFFF, $l13, $l16, $l14, $l16);
$l16 = $l18 + $l15;
$l18 = $l16 - $l22;
namespace\__storeF64($l9 + 1400, $l18);
$l23 = $l13 + $l23;
namespace\__storeF64($l9 + 1392, $l23);
$l22 = $l16 - $l27;
namespace\__storeF64($l9 + 1384, $l22);
$l24 = $l14 - $l24;
namespace\__storeF64($l9 + 1376, $l24);
namespace\__storeF64($l9 + 1368, $l16);
namespace\__storeF64($l9 + 1360, $l14);
namespace\__storeF64($l9 + 1352, $l16);
namespace\__storeF64($l9 + 1344, $l13);
$l12 = $l16 - ($l12 * (0.5));
F1968::run($l0, ($l9 + 2608) & 0xFFFFFFFF, ($l9 + 1344) & 0xFFFFFFFF, $l1, ($l9 + 1592) & 0xFFFFFFFF, $l13, $l12, $l14, $l12);
namespace\__storeF64($l9 + 1336, $l16);
namespace\__storeF64($l9 + 1328, $l13);
namespace\__storeF64($l9 + 1320, $l18);
namespace\__storeF64($l9 + 1312, $l23);
namespace\__storeF64($l9 + 1304, $l17);
namespace\__storeF64($l9 + 1296, $l20);
namespace\__storeF64($l9 + 1288, $l15);
namespace\__storeF64($l9 + 1280, $l13);
$l10 = ($l10 * (0.5)) + $l13;
F1968::run($l0, ($l9 + 2592) & 0xFFFFFFFF, ($l9 + 1280) & 0xFFFFFFFF, $l1, ($l9 + 1592) & 0xFFFFFFFF, $l10, $l15, $l10, $l16);
namespace\__storeF64($l9 + 1272, $l16);
namespace\__storeF64($l9 + 1264, $l14);
namespace\__storeF64($l9 + 1256, $l22);
namespace\__storeF64($l9 + 1248, $l24);
namespace\__storeF64($l9 + 1240, $l21);
namespace\__storeF64($l9 + 1232, $l19);
namespace\__storeF64($l9 + 1224, $l15);
namespace\__storeF64($l9 + 1216, $l14);
$l10 = $l14 - ($l11 * (0.5));
F1968::run($l0, ($l9 + 2624) & 0xFFFFFFFF, ($l9 + 1216) & 0xFFFFFFFF, $l1, ($l9 + 1592) & 0xFFFFFFFF, $l10, $l15, $l10, $l16);
F1409::run($l0);
goto B37;
B329:
$l19 = (namespace\__loadF64($l1 + 16));
$l13 = (namespace\__loadF64($l1));
$l18 = (namespace\__loadF64($l1 + 24));
$l15 = (namespace\__loadF64($l1 + 8));
namespace\__storeF64($l9 + 2656, $l16);
namespace\__storeI64($l9 + 2664, (namespace\__loadI64($l9 + 2640)));
namespace\__storeI64($l9 + 2672, (namespace\__loadI64($l9 + 2648)));
namespace\__storeF64($l9 + 2680, $l11);
namespace\__storeI64($l9 + 2688, (namespace\__loadI64($l9 + 2624)));
namespace\__storeI64($l9 + 2696, (namespace\__loadI64($l9 + 2632)));
namespace\__storeF64($l9 + 2704, $l12);
namespace\__storeI64($l9 + 2712, (namespace\__loadI64($l9 + 2608)));
namespace\__storeI64($l9 + 2720, (namespace\__loadI64($l9 + 2616)));
namespace\__storeF64($l9 + 2728, $l10);
namespace\__storeI64($l9 + 2736, (namespace\__loadI64($l9 + 2592)));
namespace\__storeI64($l9 + 2744, (namespace\__loadI64($l9 + 2600)));
$l17 = $l15 + $l18;
$l14 = $l13 + $l19;
$l7 = ($l9 + 2632) & 0xFFFFFFFF;
$l8 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l7 + (namespace\__mul32((($l30 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === 4))) { goto B645; }
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
if ((((namespace\__loadF64($l1)) <= (0.0)))) { continue 1; }
break;
}
if ((((namespace\__loadI328U($l1 + 20)) !== 2))) { goto B641; }
$l1 = (namespace\__loadI32($l1 + 16));
$l34 = $l1 >> (24 & 31);
if ((($l34 === 0))) { goto B641; }
$l35 = $l1 >> (16 & 31);
$l36 = $l1 >> (8 & 31);
if (($l2 & 1)) { goto B667; }
$l2 = 1;
$l8 = $l1;
$l31 = $l36;
$l32 = $l35;
$l33 = $l34;
continue 1;
B667:
if (((($l8 & 255) !== ($l1 & 255)))) { goto B641; }
if (((($l31 & 255) !== ($l36 & 255)))) { goto B641; }
if (((($l32 & 255) !== ($l35 & 255)))) { goto B641; }
$l2 = 1;
if (((($l33 & 255) === $l34))) { continue 1; }
goto B641;
B645:
break;
}
$l30 = ($l2 & 1) ? ((((((($l33 & 255) << (24 & 63)) | (($l32 & 255) << (16 & 63))) | (($l31 & 255) << (8 & 63))) | ($l8 & 255)) << (8 & 63)) | 1) : 0;
if (((($l30 & 1) === 0))) { goto B641; }
$l37 = (($l30 >> 32) & 4294967295);
$l1 = ($l37 & 0xFFFFFFFF);
$l2 = (((($l30 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
if (((((int)(($l16 > (0.0)))) === 0))) { goto B696; }
if (((((int)(($l19 > (0.0)))) === 0))) { goto B696; }
$l20 = $l16;
if ((($l16 < $l18))) { goto B702; }
$l20 = $l16;
if ((($l18 != $l18))) { goto B702; }
$l20 = $l18;
if ((($l16 != $l18))) { goto B702; }
$l20 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
B702:
namespace\__storeF64($l9 + 248, $l20);
namespace\__storeF64($l9 + 240, $l19);
namespace\__storeF64($l9 + 232, $l15);
namespace\__storeF64($l9 + 224, $l13);
F1853::run($l0, ($l9 + 224) & 0xFFFFFFFF, (($l1 << (24 & 31)) & 0xFFFFFFFF) | ($l2 & 16777215));
B696:
if (((((int)(($l12 > (0.0)))) === 0))) { goto B719; }
$l20 = 0.0;
if (((((int)(($l19 > (0.0)))) === 0))) { goto B719; }
$l21 = $l18 - $l16;
if (((((int)(($l21 >= (0.0)))) === 0))) { goto B725; }
$l20 = $l21;
if ((($l21 != (0.0)))) { goto B725; }
$l20 = 0.0;
B725:
$l21 = $l12;
if ((($l12 < $l20))) { goto B735; }
if ((($l12 == $l20))) { goto B738; }
$l21 = $l20;
goto B735;
B738:
$l21 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) | (\unpack('q', \pack('e', $l12))[1]))))[1];
B735:
if (((((int)(($l21 > (0.0)))) === 0))) { goto B719; }
namespace\__storeF64($l9 + 208, $l19);
namespace\__storeF64($l9 + 192, $l13);
namespace\__storeF64($l9 + 216, $l21);
namespace\__storeF64($l9 + 200, $l17 - $l21);
F1853::run($l0, ($l9 + 192) & 0xFFFFFFFF, (($l1 << (24 & 31)) & 0xFFFFFFFF) | ($l2 & 16777215));
B719:
$l3 = (int)(($l37 === 255));
if (($l3)) { goto B754; }
$l18 = ($l18 - $l16) - $l12;
if (((((int)(($l18 > (0.0)))) === 0))) { goto B37; }
B754:
$l16 = ($l3) ? $l15 : ($l16 + $l15);
$l3 = (int)(($l18 > (0.0)));
if (((((int)(($l10 > (0.0)))) === 0))) { goto B764; }
if (((((int)(($l18 > (0.0)))) === 0))) { goto B764; }
$l12 = $l10;
if ((($l10 < $l19))) { goto B770; }
$l12 = $l10;
if ((($l19 != $l19))) { goto B770; }
$l12 = $l19;
if ((($l10 != $l19))) { goto B770; }
$l12 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) | (\unpack('q', \pack('e', $l10))[1]))))[1];
B770:
namespace\__storeF64($l9 + 184, $l18);
namespace\__storeF64($l9 + 176, $l12);
namespace\__storeF64($l9 + 168, $l16);
namespace\__storeF64($l9 + 160, $l13);
F1853::run($l0, ($l9 + 160) & 0xFFFFFFFF, (($l1 << (24 & 31)) & 0xFFFFFFFF) | ($l2 & 16777215));
$l3 = 1;
B764:
if (((((int)(($l11 > (0.0)))) === 0))) { goto B37; }
if ((($l3 === 0))) { goto B37; }
$l12 = 0.0;
$l10 = $l19 - $l10;
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B793; }
$l12 = $l10;
if ((($l10 != (0.0)))) { goto B793; }
$l12 = 0.0;
B793:
if ((($l11 < $l12))) { goto B802; }
if ((($l11 == $l12))) { goto B805; }
$l11 = $l12;
goto B802;
B805:
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l12))[1]) | (\unpack('q', \pack('e', $l11))[1]))))[1];
B802:
if (((((int)(($l11 > (0.0)))) === 0))) { goto B37; }
namespace\__storeF64($l9 + 152, $l18);
namespace\__storeF64($l9 + 136, $l16);
namespace\__storeF64($l9 + 144, $l11);
namespace\__storeF64($l9 + 128, $l14 - $l11);
F1853::run($l0, ($l9 + 128) & 0xFFFFFFFF, (($l1 << (24 & 31)) & 0xFFFFFFFF) | ($l2 & 16777215));
goto B37;
B641:
$l1 = 1;
if ((($l10 <= (0.0)))) { goto B823; }
$t207 = namespace\__loadI328U($l9 + 2603);
$l1 = ((int)(($l3 === 2))) & ((int)(($t207 === 255)));
B823:
if ((($l11 <= (0.0)))) { goto B829; }
$t209 = namespace\__loadI328U($l9 + 2635);
$l1 = $l1 & (((int)(($l5 === 2))) & ((int)(($t209 === 255))));
B829:
if (((((int)(($l16 > (0.0)))) === 0))) { goto B836; }
$t211 = namespace\__loadI328U($l9 + 2651);
if (((($l1 & (((int)(($l6 === 2))) & ((int)(($t211 === 255))))) !== 1))) { goto B836; }
$l20 = $l16;
if ((($l16 < $l18))) { goto B843; }
$l20 = $l16;
if ((($l18 != $l18))) { goto B843; }
$l20 = $l18;
if ((($l16 != $l18))) { goto B843; }
$l20 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
B843:
namespace\__storeF64($l9 + 120, $l20);
namespace\__storeF64($l9 + 112, $l19);
namespace\__storeF64($l9 + 104, $l15);
namespace\__storeF64($l9 + 96, $l13);
$t216 = namespace\__loadI32($l9 + 2648);
F1853::run($l0, ($l9 + 96) & 0xFFFFFFFF, $t216);
goto B835;
B836:
namespace\__storeF64($l9 + 1176, $l15);
namespace\__storeF64($l9 + 1168, $l14);
namespace\__storeF64($l9 + 1160, $l15);
namespace\__storeF64($l9 + 1152, $l13);
$l20 = $l16 + $l15;
namespace\__storeF64($l9 + 1208, $l20);
namespace\__storeF64($l9 + 1200, $l10 + $l13);
namespace\__storeF64($l9 + 1192, $l20);
namespace\__storeF64($l9 + 1184, $l14 - $l11);
$l20 = ($l16 * (0.5)) + $l15;
F1969::run($l0, ($l9 + 2640) & 0xFFFFFFFF, ($l9 + 1152) & 0xFFFFFFFF, $l13, $l20, $l14, $l20, 1);
B835:
if (((((int)(($l12 > (0.0)))) === 0))) { goto B875; }
$t218 = namespace\__loadI328U($l9 + 2619);
if (((($l1 & (((int)(($l4 === 2))) & ((int)(($t218 === 255))))) !== 1))) { goto B875; }
$l20 = 0.0;
$l18 = $l18 - $l16;
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B882; }
$l20 = $l18;
if ((($l18 != (0.0)))) { goto B882; }
$l20 = 0.0;
B882:
$l18 = $l12;
if ((($l12 < $l20))) { goto B892; }
if ((($l12 == $l20))) { goto B895; }
$l18 = $l20;
goto B892;
B895:
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) | (\unpack('q', \pack('e', $l12))[1]))))[1];
B892:
if (((((int)(($l18 > (0.0)))) === 0))) { goto B874; }
namespace\__storeF64($l9 + 80, $l19);
namespace\__storeF64($l9 + 64, $l13);
namespace\__storeF64($l9 + 88, $l18);
namespace\__storeF64($l9 + 72, $l17 - $l18);
$t225 = namespace\__loadI32($l9 + 2616);
F1853::run($l0, ($l9 + 64) & 0xFFFFFFFF, $t225);
goto B874;
B875:
namespace\__storeF64($l9 + 1112, $l17);
namespace\__storeF64($l9 + 1104, $l14);
namespace\__storeF64($l9 + 1096, $l17);
namespace\__storeF64($l9 + 1088, $l13);
$l18 = $l17 - $l12;
namespace\__storeF64($l9 + 1144, $l18);
namespace\__storeF64($l9 + 1136, $l10 + $l13);
namespace\__storeF64($l9 + 1128, $l18);
namespace\__storeF64($l9 + 1120, $l14 - $l11);
$l18 = $l17 + ($l12 * (-0.5));
F1969::run($l0, ($l9 + 2608) & 0xFFFFFFFF, ($l9 + 1088) & 0xFFFFFFFF, $l13, $l18, $l14, $l18, 0);
B874:
namespace\__storeF64($l9 + 1048, $l17);
namespace\__storeF64($l9 + 1040, $l13);
namespace\__storeF64($l9 + 1032, $l15);
namespace\__storeF64($l9 + 1024, $l13);
$l16 = $l16 + $l15;
namespace\__storeF64($l9 + 1080, $l16);
$l18 = $l10 + $l13;
namespace\__storeF64($l9 + 1072, $l18);
$l12 = $l17 - $l12;
namespace\__storeF64($l9 + 1064, $l12);
namespace\__storeF64($l9 + 1056, $l18);
$l10 = ($l10 * (0.5)) + $l13;
F1969::run($l0, ($l9 + 2592) & 0xFFFFFFFF, ($l9 + 1024) & 0xFFFFFFFF, $l10, $l15, $l10, $l17, 1);
namespace\__storeF64($l9 + 1016, $l16);
$l10 = $l14 - $l11;
namespace\__storeF64($l9 + 1008, $l10);
namespace\__storeF64($l9 + 1000, $l12);
namespace\__storeF64($l9 + 992, $l10);
namespace\__storeF64($l9 + 984, $l17);
namespace\__storeF64($l9 + 976, $l14);
namespace\__storeF64($l9 + 968, $l15);
namespace\__storeF64($l9 + 960, $l14);
$l10 = $l14 - ($l11 * (0.5));
F1969::run($l0, ($l9 + 2624) & 0xFFFFFFFF, ($l9 + 960) & 0xFFFFFFFF, $l10, $l15, $l10, $l17, 0);
goto B37;
B38:
$l11 = (namespace\__loadF64($l1 + 16));
if (((((int)(($l11 > $l10))) === 0))) { goto B951; }
$l12 = (namespace\__loadF64($l1 + 24));
if (((((int)(($l12 > $l10))) === 0))) { goto B951; }
namespace\__storeF64($l9 + 472, $l12 - $l10);
namespace\__storeF64($l9 + 464, $l11 - $l10);
$l11 = $l10 * (0.5);
$t230 = namespace\__loadF64($l1 + 8);
namespace\__storeF64($l9 + 456, $l11 + $t230);
$t231 = namespace\__loadF64($l1);
namespace\__storeF64($l9 + 448, $l11 + $t231);
F1401::run(($l9 + 384) & 0xFFFFFFFF, $l2, $l11);
$t232 = namespace\__loadI32($l9 + 2648);
$t233 = namespace\__loadI328U($l9 + 2652);
F1834::run($l0, ($l9 + 448) & 0xFFFFFFFF, ($l9 + 384) & 0xFFFFFFFF, $t232, $l10, $t233);
goto B37;
B951:
$t234 = namespace\__loadI32($l9 + 2648);
F1553::run($l0, $l1, $l2, $t234);
B37:
$__bloodpdfEngineG0 = ($l9 + 2752) & 0xFFFFFFFF;
}
}
