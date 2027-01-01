<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1233 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0;
$l45 = 0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0;
$l7 = ($__bloodpdfEngineG0 - 16320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ($l1 + 2496) & 0xFFFFFFFF;
F872::run(($l7 + 496) & 0xFFFFFFFF, $l8, $l3);
$l9 = (namespace\__loadI64($l7 + 512));
namespace\__storeI64($l7 + 16240, $l9);
namespace\__storeI64($l7 + 16232, (namespace\__loadI64($l7 + 504)));
namespace\__storeI64($l7 + 16224, (namespace\__loadI64($l7 + 496)));
$l10 = 0;
$t3 = namespace\__loadI64($l1 + 2432);
$l11 = $l3;
if ((!(($l11 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B57; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B57:
$t7 = namespace\__loadI64($l1 + 736);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B84; }
$l12 = ((namespace\__loadI32($l1 + 728)) + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F143::run(($l7 + 16192) & 0xFFFFFFFF, $l12, $l4);
F144::run(($l7 + 16160) & 0xFFFFFFFF, $l12);
F551::run(($l7 + 16128) & 0xFFFFFFFF, $l12, $l4);
$t10 = namespace\__loadI32($l12 + 1952);
$t11 = namespace\__loadI64((($l12 + 1960) & 0xFFFFFFFF));
$t12 = namespace\__loadI3216U($l12 + 3012);
$t13 = namespace\__loadI328U($l12 + 3049);
$t14 = namespace\__loadF64($l12 + 2960);
$l13 = (F1176::run($l2, $t10, $t11, $t12, $t13, $t14));
$l14 = (namespace\__loadF64($l12 + 2808));
$l15 = (($l14 > (0.0))) ? $l14 : (10.0);
$l16 = (F117::run($l2, $l13, $l15));
$l17 = (F118::run($l2, $l13, $l15));
$l18 = (namespace\__loadI328U($l12 + 3103));
$l19 = (namespace\__loadI328U($l12 + 3102));
$l20 = 1;
if (((F982::run($l8, $l3, 1239512)) & 1)) { goto B117; }
$l21 = (namespace\__loadI64($l1 + 2648));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B83; }
$l22 = (namespace\__loadI32($l1 + 2640));
$l23 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l24 = $l23;
$l23 = (namespace\__loadI32((($l22 + ((($l24 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l23 === 4294967295))) { goto B128; }
if (((((F528::run($l8, $l23, 1239320)) & 1) === 0))) { goto B136; }
if (((((F982::run($l8, $l23, 1239512)) & 1) === 0))) { goto B136; }
$l25 = 4294967295;
if ((!(($l23 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B144; }
$l26 = 4;
$l27 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l25 = 4294967295;
$l27 = (namespace\__loadI32((((($l22 + ((($l27 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + $l26) & 0xFFFFFFFF)));
if ((($l27 === 4294967295))) { goto B144; }
if ((!(($l27 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B82; }
$l26 = 8;
if ((((namespace\__loadI328U((((($l22 + ((($l27 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) !== 1))) { continue 1; }
$l25 = $l27;
if (((((F528::run($l8, $l27, 1246328)) & 1) === 0))) { continue 1; }
break;
}
B144:
if ((($l24 !== $l25))) { goto B117; }
B136:
if (((($l23 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
namespace\f48(569605648, 167);
namespace\__trap();
B128:
if (((namespace\__loadI328U($l12 + 3014)))) { goto B116; }
$l25 = 4293616421;
goto B115;
B117:
$l28 = 4278190080;
namespace\__storeI32($l7 + 1828, 4278190080);
$l29 = 1299609206;
$l25 = 4290290580;
$l27 = ($l12 + 3028) & 0xFFFFFFFF;
if (((((F105::run($l27, ($l7 + 1828) & 0xFFFFFFFF)) & 1) === 0))) { goto B114; }
$l30 = 84;
$l31 = 21504;
$l24 = 5505024;
goto B112;
B116:
$l25 = (namespace\__loadI32($l12 + 3015));
B115:
$l24 = (namespace\__loadI32($l12 + 3028));
$l28 = $l24 & 4278190080;
$l29 = 4285953654;
$l20 = 0;
goto B113;
B114:
$l24 = (namespace\__loadI32($l27));
$l28 = $l24 & 4278190080;
B113:
$l31 = $l24;
$l30 = $l24;
B112:
$l26 = 255;
$l32 = (($l30 & 255) | (($l31 & 65280) | ($l24 & 16711680))) | $l28;
namespace\__storeI32($l7 + 16124, $l32);
if ((($l20 === 0))) { goto B219; }
$l33 = 1299609206;
$l27 = 4290290580;
goto B218;
B219:
$l33 = 4285953654;
if (((namespace\__loadI328U($l12 + 3014)))) { goto B227; }
$l27 = 4294931712;
goto B218;
B227:
$l26 = 255;
$l27 = (namespace\__loadI32($l12 + 3015));
if (((((int)(((((((float)($l27 & 255)) * (0.2126)) + (((float)(($l27 >> (8 & 31)) & 255)) * (0.7152))) + (((float)(($l27 >> (16 & 31)) & 255)) * (0.0722))) > (180.0)))) === 0))) { goto B218; }
$l26 = 0;
B218:
$l34 = (F1347::run($l2, $l13, $l15));
$l22 = (namespace\f63(1239128, ($l7 + 16224) & 0xFFFFFFFF));
if ((($l9 < 1))) { goto B245; }
namespace\f64(($l7 + 16224) & 0xFFFFFFFF);
B245:
$l23 = ($l1 + 472) & 0xFFFFFFFF;
$t57 = $l22;
if ($t57 === 0) { goto B255; } elseif ($t57 === 1) { goto B254; } elseif ($t57 === 2) { goto B253; } elseif ($t57 === 3) { goto B252; } else { goto B251; }
B255:
F720::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1246832);
if (((namespace\__loadI328U($l7 + 520)))) { goto B68; }
$l21 = 0;
$l9 = 4;
$l22 = 0;
$l35 = 1050532;
goto B67;
B254:
$l27 = (F1368::run($l8, $l3, 1239464, 20));
$l22 = (F1368::run($l8, $l3, 1239584, 2));
$l36 = (F1177::run($l2, $l13, $l12));
$l14 = (namespace\__loadF64($l7 + 16192));
$l37 = (namespace\__loadF64($l7 + 16208));
$l17 = (namespace\__loadF64($l7 + 16200));
$l34 = (namespace\__loadF64($l7 + 16216));
$t67 = namespace\__loadF64($l12 + 2824);
$t68 = namespace\__loadI328U($l12 + 3102);
$t69 = namespace\__loadI328U($l12 + 3103);
$l38 = (F1187::run($l2, $l13, 1244624, $l15, $t67, $t68, $t69));
$l39 = (float)$l22;
$l40 = (($l37 > (0.0))) ? $l37 : (1.5);
$l41 = (($l14 > (0.0))) ? $l14 : (1.5);
$t71 = namespace\__loadF64($l7 + 16168);
$t72 = namespace\__loadF64($l7 + 16184);
$l42 = (($l17 > (0.0))) ? $l17 : (1.5);
$l43 = (($l34 > (0.0))) ? $l34 : (1.5);
$l14 = $l38 * (1.3333333333333333);
$l37 = $t71 + ($t72 + ($l42 + ($l43 + ((((\floor((((($l14 > (1.0))) ? $l14 : (($l15 * (1.3333333333333333)) * (0.6))) + (0.5)))) * ((float)$l27)) + (15.0)) * (0.75)))));
if ((($l37 < $l4))) { goto B76; }
if ((($l4 != $l4))) { goto B76; }
$l14 = $l4;
if ((($l37 != $l4))) { goto B75; }
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l37))[1]))))[1];
goto B75;
B253:
$l44 = (F982::run($l8, $l3, 1244600));
$l29 = (F1368::run($l8, $l3, 1244792, 0));
namespace\__zero24($l7 + 4392);
namespace\__storeI64($l7 + 4372, 0);
namespace\__storeI32($l7 + 4368, 1098060);
namespace\__storeI64($l7 + 4380, 0);
namespace\__storeI32($l7 + 4388, 0);
namespace\__storeI64($l7 + 4348, 0);
namespace\__storeI32($l7 + 4344, 1098060);
namespace\__storeI64($l7 + 4356, 0);
namespace\__storeI32($l7 + 4364, 0);
$l27 = 4294967295;
$l21 = (namespace\__loadI64($l1 + 2648));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B323; }
$l27 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B323:
goto B71;
B252:
$l14 = (F2441::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 20.0, 120.0));
$l4 = (F2441::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 4.5, 12.0));
F2224::run(($l7 + 480) & 0xFFFFFFFF, $l8, $l3, 1239608);
$l11 = (namespace\__loadI64($l7 + 488));
$l9 = (namespace\__loadI64($l7 + 480));
F2224::run(($l7 + 464) & 0xFFFFFFFF, $l8, $l3, 1239632);
$l21 = (namespace\__loadI64($l7 + 464));
$l15 = 0.0;
$l37 = (($l4 < (4.5))) ? $l4 : (4.5);
$l36 = ($l4 - $l37) * (0.5);
if (((((int)(($l36 >= (0.0)))) === 0))) { goto B347; }
$l15 = $l36;
if ((($l36 != (0.0)))) { goto B347; }
$l15 = 0.0;
B347:
$l45 = (namespace\__loadI64($l7 + 472));
namespace\__storeF64($l7 + 2552, $l37);
namespace\__storeF64($l7 + 2544, $l14);
namespace\__storeF64($l7 + 2536, $l15);
namespace\__storeI64($l7 + 2528, 0);
namespace\__storeI64($l7 + 2504, 0);
namespace\__storeI64($l7 + 2512, 0);
namespace\__storeI64($l7 + 2520, 0);
$l17 = $l37 * (0.5);
F1401::run(($l7 + 2504) & 0xFFFFFFFF, 0.0, $l15, $l14, $l37, $l17, 4293914607);
if ((($l21 === 1))) { goto B73; }
goto B74;
B251:
$l15 = (F2441::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 20.0, 100.0));
$l4 = (F2441::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 4.5, 12.0));
F2224::run(($l7 + 104) & 0xFFFFFFFF, $l8, $l3, 1239152);
$l14 = (namespace\__loadF64($l7 + 112));
$l21 = (namespace\__loadI64($l7 + 104));
F2224::run(($l7 + 88) & 0xFFFFFFFF, $l8, $l3, 1239608);
$l37 = (namespace\__loadF64($l7 + 96));
$l9 = (namespace\__loadI64($l7 + 88));
F2224::run(($l7 + 72) & 0xFFFFFFFF, $l8, $l3, 1239632);
$l38 = 0.0;
$l14 = (($l21 === 0)) ? (0.0) : $l14;
$t97 = namespace\__loadF64($l7 + 80);
$l5 = (((namespace\__loadI64($l7 + 72)) === 0)) ? $l14 : $t97;
$l36 = $l14;
$l37 = (($l9 === 0)) ? (1.0) : $l37;
if ((($l14 > $l37))) { goto B393; }
$l36 = $l14;
if ((($l37 != $l37))) { goto B393; }
$l36 = $l37;
if ((($l14 != $l37))) { goto B393; }
$l36 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l37))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
B393:
$l5 = (namespace\f353($l5, $l14, $l36));
if (((((int)(($l37 > $l14))) === 0))) { goto B407; }
$l38 = (namespace\f353(namespace\__fdiv(($l5 - $l14), ($l37 - $l14)), 0.0, 1.0));
B407:
F2224::run(($l7 + 56) & 0xFFFFFFFF, $l8, $l3, 1239560);
$t105 = namespace\__loadF64($l7 + 64);
$l36 = (namespace\f353((((namespace\__loadI64($l7 + 56)) === 0)) ? $l14 : $t105, $l14, $l37));
F2224::run(($l7 + 40) & 0xFFFFFFFF, $l8, $l3, 1239272);
$t108 = namespace\__loadF64($l7 + 48);
$l17 = (namespace\f353((((namespace\__loadI64($l7 + 40)) === 0)) ? $l37 : $t108, $l36, $l37));
F2224::run(($l7 + 24) & 0xFFFFFFFF, $l8, $l3, 1239248);
$t111 = namespace\__loadF64($l7 + 32);
$l14 = (namespace\f353((((namespace\__loadI64($l7 + 24)) === 0)) ? (($l14 + $l37) * (0.5)) : $t111, $l14, $l37));
if (((((int)(($l14 < $l36))) === 0))) { goto B424; }
if ((($l5 <= $l36))) { goto B78; }
if (((((int)(($l5 <= $l17))) === 0))) { goto B80; }
goto B79;
B424:
if ((($l14 > $l17))) { goto B81; }
$l22 = (($l5 >= $l36)) ? ((($l5 <= $l17)) ? 4279270416 : 4278237695) : 4278237695;
goto B77;
B84:
namespace\f48(569605648, 11);
namespace\__trap();
B83:
namespace\f48(569605648, 79);
namespace\__trap();
B82:
namespace\f48(569605648, 121);
namespace\__trap();
B81:
if ((($l5 >= $l17))) { goto B78; }
if ((($l5 >= $l36))) { goto B79; }
B80:
$l22 = 4278270936;
goto B77;
B79:
$l22 = 4278237695;
goto B77;
B78:
$l22 = 4279270416;
B77:
$l17 = 0.0;
$l14 = 0.0;
$l37 = (($l4 < (4.5))) ? $l4 : (4.5);
$l36 = ($l4 - $l37) * (0.5);
if (((((int)(($l36 >= (0.0)))) === 0))) { goto B466; }
$l14 = $l36;
if ((($l36 != (0.0)))) { goto B466; }
$l14 = 0.0;
B466:
namespace\__storeF64($l7 + 2496, $l37);
namespace\__storeF64($l7 + 2488, $l15);
namespace\__storeF64($l7 + 2480, $l14);
namespace\__storeI64($l7 + 2472, 0);
namespace\__storeI64($l7 + 2448, 0);
namespace\__storeI64($l7 + 2456, 0);
namespace\__storeI64($l7 + 2464, 0);
F2393::run(($l7 + 2448) & 0xFFFFFFFF);
F2394::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 2472) & 0xFFFFFFFF, 0.0);
F2394::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 2472) & 0xFFFFFFFF, $l37 * (0.5));
namespace\__storeI64($l7 + 528, 4607182418800017408);
namespace\__storeI328($l7 + 520, 5);
F921::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 520) & 0xFFFFFFFF);
F1401::run(($l7 + 2448) & 0xFFFFFFFF, 0.0, $l14, $l15, $l37, 0.0, 4293914607);
namespace\__storeI328($l7 + 2232, 0);
namespace\__storeI328($l7 + 1832, 0);
namespace\__storeI328($l7 + 2152, 0);
namespace\__storeI328($l7 + 2312, 0);
namespace\__storeI328($l7 + 1992, 0);
$l26 = ($l7 + 2352) & 0xFFFFFFFF;
namespace\__fill($__bloodpdfEngineM, $l26, 0, 48);
namespace\__storeI32($l7 + 2439, 0);
namespace\__storeI64($l7 + 2432, 0);
namespace\__storeI3216($l7 + 2443, 0);
namespace\__storeI64($l7 + 2400, 4607182418800017408);
namespace\__storeI328($l7 + 2445, 0);
namespace\__storeI64($l7 + 2424, 4607182418800017408);
namespace\__storeI64($l7 + 2416, 4607182418800017408);
namespace\__storeI64($l7 + 2408, 0);
namespace\__storeI328($l7 + 2442, 1);
namespace\__storeI32($l7 + 2433, 1299609206);
namespace\__storeI328($l7 + 2432, 1);
namespace\f75(($l7 + 8) & 0xFFFFFFFF, 0, 4, 0, 56, 1139211297);
$l21 = (namespace\__loadI64($l7 + 16));
$l27 = (namespace\__loadI32($l7 + 8));
namespace\__storeF64($l27 + 16, $l14);
namespace\__storeI64($l27 + 8, 0);
namespace\__storeI328($l27, 0);
namespace\__storeI328((($l27 + 224) & 0xFFFFFFFF), 3);
$l36 = $l37 + $l14;
namespace\__storeF64((($l27 + 184) & 0xFFFFFFFF), $l36);
namespace\__storeI64((($l27 + 176) & 0xFFFFFFFF), 0);
namespace\__storeI328((($l27 + 168) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l27 + 128) & 0xFFFFFFFF), $l36);
namespace\__storeF64((($l27 + 120) & 0xFFFFFFFF), $l15);
namespace\__storeI328((($l27 + 112) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l27 + 72) & 0xFFFFFFFF), $l14);
namespace\__storeF64((($l27 + 64) & 0xFFFFFFFF), $l15);
namespace\__storeI328((($l27 + 56) & 0xFFFFFFFF), 1);
namespace\__storeI64($l7 + 2360, 5);
namespace\__storeI32($l7 + 2356, 0);
namespace\__storeI64($l7 + 2368, $l21);
namespace\__storeI32($l7 + 2352, $l27);
$l36 = $l15 + (-1.5);
if (((((int)(($l36 >= (0.0)))) === 0))) { goto B531; }
$l17 = $l36;
if ((($l36 != (0.0)))) { goto B531; }
$l17 = 0.0;
B531:
$l5 = $l14 + (0.75);
$l34 = 0.0;
$l16 = 0.0;
$l14 = $l37 + (-1.5);
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B543; }
$l16 = $l14;
if ((($l14 != (0.0)))) { goto B543; }
$l16 = 0.0;
B543:
F1767::run($l26, 0.75, $l5, $l17, $l16);
F1402::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 1832) & 0xFFFFFFFF);
namespace\__storeI328($l7 + 520, 6);
F921::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 520) & 0xFFFFFFFF);
F2395::run(($l7 + 2448) & 0xFFFFFFFF);
$l37 = ($l15 * (1.3333333333333333)) + (-2.0);
if (((((int)(($l37 >= (0.0)))) === 0))) { goto B557; }
$l34 = $l37;
if ((($l37 != (0.0)))) { goto B557; }
$l34 = 0.0;
B557:
$l17 = \floor((($l38 * $l34) + (0.25)));
$l37 = 1.0;
if ((($l14 < (1.0)))) { goto B568; }
$l37 = $l14;
if ((($l14 != (1.0)))) { goto B568; }
$l37 = 1.0;
B568:
$l17 = $l17 * (0.75);
$l14 = 0.0;
if (((((int)(($l36 >= (0.0)))) === 0))) { goto B578; }
$l14 = $l36;
if ((($l36 != (0.0)))) { goto B578; }
$l14 = 0.0;
B578:
namespace\__storeF64($l7 + 1216, $l14);
namespace\__storeF64($l7 + 1208, $l5);
namespace\__storeI64($l7 + 1200, 4604930618986332160);
namespace\__storeF64($l7 + 1224, $l37);
F2392::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 1200) & 0xFFFFFFFF, $l37 * (0.5), $l17, $l22);
F1120::run($l0, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, $l15, $l4, ($l7 + 2448) & 0xFFFFFFFF, $l6);
goto B66;
B76:
$l14 = $l37;
B75:
$l34 = (F2441::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 30.0, $l14));
$t135 = namespace\__loadF64($l7 + 16160);
$t136 = namespace\__loadF64($l7 + 16176);
$l38 = (F2441::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 16.0, (((($l36 * $l39) + $l41) + $l40) + $t135) + $t136));
$l35 = (F2442::run($l12, $l20));
if (((($l35 & 1) === 0))) { goto B70; }
F2443::run(($l7 + 7816) & 0xFFFFFFFF, $l1, $l10, 1);
goto B69;
B74:
$l36 = $l37;
$l5 = (\floor(((($l14 * (1.3333333333333333)) * (0.2)) + (0.5)))) * (0.75);
if ((($l37 > $l5))) { goto B610; }
$l36 = $l37;
if ((($l5 != $l5))) { goto B610; }
if ((($l37 == $l5))) { goto B617; }
$l36 = $l5;
goto B610;
B617:
$l36 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) & (\unpack('q', \pack('e', $l37))[1]))))[1];
B610:
if ((($l36 < $l14))) { goto B626; }
if ((($l14 != $l14))) { goto B626; }
$l5 = $l14;
if ((($l36 != $l14))) { goto B625; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l36))[1]))))[1];
goto B625;
B626:
$l5 = $l36;
B625:
F1401::run(($l7 + 2504) & 0xFFFFFFFF, 0.0, $l15, $l5, $l37, $l17, $l27);
goto B72;
B73:
$l5 = 0.001;
$l36 = (($l9 === 0)) ? (1.0) : (\unpack('e', \pack('q', $l11))[1]);
if ((($l36 < (0.001)))) { goto B643; }
if ((($l36 != $l36))) { goto B643; }
$l5 = $l36;
if ((($l36 != (0.001)))) { goto B643; }
$l5 = 0.001;
B643:
$t149 = namespace\f353(namespace\__fdiv((\unpack('e', \pack('q', $l45))[1]), $l5), 0.0, 1.0);
F2392::run(($l7 + 2504) & 0xFFFFFFFF, ($l7 + 2528) & 0xFFFFFFFF, $l17, (\floor(((($l14 * (1.3333333333333333)) * $t149) + (1.0E-9)))) * (0.75), $l27);
B72:
$l34 = 1.0;
$l36 = 1.0;
$l5 = $l14 + (-0.75);
if ((($l5 < (1.0)))) { goto B659; }
$l36 = 1.0;
if ((($l5 != $l5))) { goto B659; }
$l36 = $l5;
if ((($l5 != (1.0)))) { goto B659; }
$l36 = 1.0;
B659:
$l37 = $l37 + (-0.75);
if ((($l37 < (1.0)))) { goto B671; }
$l34 = $l37;
if ((($l37 != (1.0)))) { goto B671; }
$l34 = 1.0;
B671:
$l15 = $l15 + (0.375);
$l37 = 0.0;
$l5 = $l17 + (-0.375);
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B682; }
$l37 = $l5;
if ((($l5 != (0.0)))) { goto B682; }
$l37 = 0.0;
B682:
F2444::run(($l7 + 2504) & 0xFFFFFFFF, 0.375, $l15, $l36, $l34, $l37, 2155247222);
F1120::run($l0, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, $l14, $l4, ($l7 + 2504) & 0xFFFFFFFF, $l6);
goto B66;
B71:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 4294967295))) { goto B703; }
$l9 = $l27;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B700; }
$t159 = namespace\__loadI32($l1 + 2640);
$l25 = (($l27 * 28) & 0xFFFFFFFF);
if ((((namespace\__loadI328U((((($t159 + $l25) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) !== 1))) { goto B697; }
if (((F528::run($l8, $l27, 1248464)) & 1)) { goto B714; }
if (((((F528::run($l8, $l27, 1249184)) & 1) === 0))) { goto B697; }
B714:
$l23 = (F528::run($l8, $l27, 1249184)) & 1;
if (($l23)) { goto B722; }
$l26 = $l27;
goto B702;
B722:
F720::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l27, 1247000);
if ((((namespace\__loadI328U($l7 + 520)) === 1))) { goto B732; }
$l21 = 0;
$l22 = 0;
$l26 = 1098060;
$l11 = 0;
goto B731;
B732:
$l11 = (namespace\__loadI64($l7 + 544));
$l21 = (namespace\__loadI64($l7 + 536));
$l22 = (namespace\__loadI32($l7 + 532));
$l26 = (namespace\__loadI32($l7 + 528));
B731:
namespace\__storeI64($l7 + 1528, $l11);
namespace\__storeI64($l7 + 1520, $l21);
namespace\__storeI32($l7 + 1516, $l22);
namespace\__storeI32($l7 + 1512, $l26);
namespace\f65(($l7 + 440) & 0xFFFFFFFF, ($l7 + 1512) & 0xFFFFFFFF);
$l21 = (namespace\__loadI64($l7 + 456));
namespace\__storeI64($l7 + 4336, $l21);
$l11 = (namespace\__loadI64($l7 + 448));
namespace\__storeI64($l7 + 4328, $l11);
namespace\__storeI64($l7 + 4320, (namespace\__loadI64($l7 + 440)));
if ((((namespace\__loadI64($l7 + 1528)) < 1))) { goto B764; }
namespace\f64(($l7 + 1512) & 0xFFFFFFFF);
B764:
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l11) === 0))) { goto B771; }
$l22 = (F68::run(($l7 + 4392) & 0xFFFFFFFF, 32, 1139211297));
namespace\__storeI328($l22 + 26, 0);
namespace\__storeI3216($l22 + 24, 256);
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l7 + 4336)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l7 + 4328)));
namespace\__storeI64($l22, (namespace\__loadI64($l7 + 4320)));
goto B770;
B771:
if ((($l21 < 1))) { goto B770; }
namespace\f64(($l7 + 4320) & 0xFFFFFFFF);
B770:
$l26 = 4294967295;
$t185 = namespace\__loadI64($l1 + 2648);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t185 ^ \PHP_INT_MIN)))) { goto B702; }
$l35 = 4;
$l22 = 0;
goto B701;
B703:
if ((($l44 ^ 4294967295) & ((int)(($l29 < 2))))) { goto B798; }
if ((((namespace\__loadI64($l7 + 4360)) < 1))) { goto B801; }
namespace\f64(($l7 + 4344) & 0xFFFFFFFF);
B801:
if ((((namespace\__loadI64($l7 + 4384)) < 1))) { goto B807; }
namespace\f64(($l7 + 4368) & 0xFFFFFFFF);
B807:
$l14 = 24.0;
$t192 = namespace\__loadI32($l12 + 1952);
$t193 = namespace\__loadI64((($l12 + 1960) & 0xFFFFFFFF));
$t194 = namespace\__loadI328U($l12 + 3049);
$t195 = namespace\__loadF64($l12 + 2960);
$l35 = (F1176::run($l2, $t192, $t193, 700, $t194, $t195));
$l45 = (namespace\__loadI64($l7 + 4400));
$l21 = $l45;
$l26 = (namespace\__loadI32($l7 + 4392));
$l27 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B826; }
$t200 = namespace\__loadI328U((($l27 + 26) & 0xFFFFFFFF));
$t201 = namespace\__loadI328U((($l27 + 25) & 0xFFFFFFFF));
$t202 = namespace\__loadF64($l12 + 2824);
$t203 = namespace\__loadI328U($l12 + 3102);
$t204 = namespace\__loadI328U($l12 + 3103);
$t205 = F1187::run($l2, ($t201) ? $l35 : $l13, $l27, $l15, $t202, $t203, $t204);
$l37 = ((($t200) ? (15.0) : (1.5)) + $t205) + (1.5);
$l14 = (($l37 > $l14)) ? $l37 : $l14;
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l27 = ($l27 + 32) & 0xFFFFFFFF;
continue 1;
}
B826:
namespace\__storeI64($l7 + 4288, (namespace\__loadI64($l12 + 1464)));
namespace\__storeI64($l7 + 4280, (namespace\__loadI64($l12 + 1456)));
namespace\__storeI64($l7 + 4272, (namespace\__loadI64($l12 + 1448)));
namespace\__storeI64($l7 + 4248, (namespace\__loadI64($l12 + 1472)));
namespace\__storeI64($l7 + 4256, (namespace\__loadI64($l12 + 1480)));
namespace\__storeI64($l7 + 4264, (namespace\__loadI64($l12 + 1488)));
$l25 = (F2442::run($l12, $l20));
if (((($l25 & 1) === 0))) { goto B857; }
F2443::run(($l7 + 4232) & 0xFFFFFFFF, $l1, $l10, 0);
goto B856;
B857:
F1938::run(($l7 + 4232) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, 4294967295, $l33, 1.5, 1);
B856:
$l39 = (namespace\__loadF64($l7 + 4240));
$l10 = (namespace\__loadI32($l7 + 4232));
$l42 = (namespace\__loadF64($l7 + 16176));
$l17 = (namespace\__loadF64($l7 + 16160));
namespace\f552(($l7 + 304) & 0xFFFFFFFF, ($l7 + 4272) & 0xFFFFFFFF, $l4);
$l38 = (namespace\__loadF64($l7 + 16184));
$l46 = (namespace\__loadF64($l7 + 16168));
$l36 = $l38 + $l46;
if ((((namespace\__loadI64($l7 + 304)) !== 1))) { goto B882; }
$l41 = 24.0;
$l21 = (namespace\__loadI64($l7 + 312));
$l14 = \unpack('e', \pack('q', $l21))[1];
if ((($l14 < (24.0)))) { goto B881; }
if ((($l14 != $l14))) { goto B881; }
$l41 = $l14;
if ((($l14 != (24.0)))) { goto B881; }
$l41 = \unpack('e', \pack('q', ($l21 & 4627448617123184640)))[1];
goto B881;
B882:
$l37 = 46.5;
$l14 = $l14 + (11.25);
if ((($l14 < (46.5)))) { goto B901; }
if ((($l14 != $l14))) { goto B901; }
$l37 = $l14;
if ((($l14 != (46.5)))) { goto B901; }
$l37 = 46.5;
B901:
$l41 = $l36 + $l37;
if ((($l41 < $l4))) { goto B881; }
if ((($l4 != $l4))) { goto B881; }
if ((($l41 == $l4))) { goto B917; }
$l41 = $l4;
goto B881;
B917:
$l41 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l41))[1]))))[1];
B881:
$l23 = ($l29) ? $l29 : 4;
$l14 = $l34 + (0.75);
$l37 = $l17 + $l42;
namespace\f552(($l7 + 288) & 0xFFFFFFFF, ($l7 + 4248) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l7 + 288)) !== 1))) { goto B930; }
$l34 = $l14;
$l21 = (namespace\__loadI64($l7 + 296));
$l4 = \unpack('e', \pack('q', $l21))[1];
if ((($l14 > $l4))) { goto B929; }
$l34 = $l14;
if ((($l4 != $l4))) { goto B929; }
$l34 = $l4;
if ((($l14 != $l4))) { goto B929; }
$l34 = \unpack('e', \pack('q', ($l21 & (\unpack('q', \pack('e', $l14))[1]))))[1];
goto B929;
B930:
$l34 = ($l14 * ((float)$l23)) + $l37;
B929:
$l43 = 0.0;
$l40 = 0.0;
$l4 = $l41 - $l36;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B953; }
$l40 = $l4;
if ((($l4 != (0.0)))) { goto B953; }
$l40 = 0.0;
B953:
$l21 = $l23;
$l37 = $l34 - $l37;
if (((((int)(($l37 >= (0.0)))) === 0))) { goto B963; }
$l43 = $l37;
if ((($l37 != (0.0)))) { goto B963; }
$l43 = 0.0;
B963:
namespace\__storeI64($l7 + 4208, 0);
namespace\__storeI64($l7 + 4216, 0);
namespace\__storeI64($l7 + 4224, 0);
$l37 = (\floor(((namespace\__fdiv($l40, (0.75))) + (1.0E-6)))) * (0.75);
$l27 = ((int)((($l21 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN)))) & ((int)(($l37 > (19.25))));
$l29 = (namespace\__loadI32($l1 + 2992));
$l22 = $l25 & 1;
if ((($l22 === 0))) { goto B979; }
F2237::run(($l7 + 4208) & 0xFFFFFFFF, $l36 + $l37, $l34, 0.75, $l33);
B979:
$l4 = $l37 + (-11.25);
$l36 = ($l22) ? $l17 : (0.0);
$l5 = ($l22) ? $l38 : (0.0);
if ((($l27 === 0))) { goto B988; }
$l47 = ($l5 + $l37) + (-11.25);
F2393::run(($l7 + 4208) & 0xFFFFFFFF);
if (($l25 & 1)) { goto B994; }
$l48 = $l43 + (0.375);
goto B993;
B994:
namespace\__storeF64($l7 + 1464, $l17);
namespace\__storeF64($l7 + 1456, $l38);
$l48 = $l43 + (0.375);
namespace\__storeF64($l7 + 1480, $l48);
namespace\__storeF64($l7 + 1472, $l37 + (0.375));
F2394::run(($l7 + 4208) & 0xFFFFFFFF, ($l7 + 1456) & 0xFFFFFFFF, 1.125);
B993:
namespace\__storeF64($l7 + 1448, $l48);
namespace\__storeI64($l7 + 1440, 4622733911263281152);
namespace\__storeF64($l7 + 1432, $l36);
namespace\__storeF64($l7 + 1424, $l47);
F2394::run(($l7 + 4208) & 0xFFFFFFFF, ($l7 + 1424) & 0xFFFFFFFF, 0.0);
F2421::run(($l7 + 4208) & 0xFFFFFFFF, $l47, $l36, 11.625, $l48, 4294638330);
F2421::run(($l7 + 4208) & 0xFFFFFFFF, $l47, $l36, 0.75, $l43, 4293454056);
F1401::run(($l7 + 4208) & 0xFFFFFFFF, ($l47 + (11.25)) + (-0.75), $l36, 0.75, $l43, 0.0, 4293783021);
$l48 = 1.0;
$l49 = (namespace\__fdiv($l43, (0.75))) + (-8.0);
if ((($l49 < (1.0)))) { goto B1016; }
$l48 = $l49;
if ((($l49 != (1.0)))) { goto B1016; }
$l48 = 1.0;
B1016:
$l49 = 8.0;
$l48 = (\floor((($l48 * (namespace\__fdiv(((float)$l23), (namespace\__u64tof($l45))))) + (0.5)))) * (0.75);
if ((($l48 < (8.0)))) { goto B1026; }
if ((($l48 != $l48))) { goto B1026; }
$l49 = $l48;
if ((($l48 != (8.0)))) { goto B1026; }
$l49 = 8.0;
B1026:
F1401::run(($l7 + 4208) & 0xFFFFFFFF, $l47 + (3.0), $l36 + (2.25), 6.0, $l49, 3.0, 973078528);
F2395::run(($l7 + 4208) & 0xFFFFFFFF);
B988:
$l4 = ($l27) ? $l4 : $l37;
if (((($l25 & 1) === 0))) { goto B1041; }
F2393::run(($l7 + 4208) & 0xFFFFFFFF);
namespace\__storeF64($l7 + 1416, $l43);
namespace\__storeF64($l7 + 1408, $l37);
namespace\__storeF64($l7 + 1400, $l17);
namespace\__storeF64($l7 + 1392, $l38);
F2394::run(($l7 + 4208) & 0xFFFFFFFF, ($l7 + 1392) & 0xFFFFFFFF, 0.75);
namespace\__storeF64($l7 + 1384, $l43);
namespace\__storeF64($l7 + 1376, $l4);
namespace\__storeF64($l7 + 1368, $l17);
namespace\__storeF64($l7 + 1360, $l38);
F2394::run(($l7 + 4208) & 0xFFFFFFFF, ($l7 + 1360) & 0xFFFFFFFF, 0.0);
B1041:
$l33 = ($l1 + 2776) & 0xFFFFFFFF;
F1401::run(($l7 + 4208) & 0xFFFFFFFF, $l5 + (-0.75), $l36 + (-0.75), $l4 + (0.75), $l43 + (1.5), 0.0, 4294967295);
$l11 = ((($l45 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? $l45 : $l21;
$l21 = 0;
$l28 = (($l30 & 255) | (($l31 & 65280) | ($l24 & 16711680))) ? $l32 : ((($l28 !== 4278190080)) ? $l32 : 4279242768);
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = ((($l21 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l21))) { goto B1062; }
$l37 = $l14 * (namespace\__u64tof($l21));
$l27 = ($l26 + $l22) & 0xFFFFFFFF;
$l23 = (namespace\__loadI328U((($l27 + 26) & 0xFFFFFFFF)));
$t254 = namespace\__loadI328U((($l27 + 24) & 0xFFFFFFFF));
$l8 = (namespace\__loadI328U((($l27 + 25) & 0xFFFFFFFF)));
$l12 = ($t254 & ($l8 ^ 1)) & 1;
if ((($l12 === 0))) { goto B1074; }
F1401::run(($l7 + 4208) & 0xFFFFFFFF, $l5, $l36 + $l37, $l4, $l14, 0.0, 4291743438);
B1074:
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l22 = ($l22 + 32) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64((($l27 + 16) & 0xFFFFFFFF)));
$t258 = namespace\__loadI64((($l27 + 8) & 0xFFFFFFFF));
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t258) === 0))) { continue 1; }
break;
}
namespace\__storeI32($l7 + 4204, ($l20) ? $l32 : (($l12) ? $l28 : $l32));
$t260 = F127::run($l2, $l33, ($l8 & 1) ? $l35 : $l13, ((($l26 + $l22) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF, $l15, ($l7 + 4204) & 0xFFFFFFFF, (($l23 & 1) ? (15.0) : (1.5)) + $l38, $l16 + ($l37 + $l17), $l39, 0.0, 1, $l19, $l18, 0);
$l24 = (($l24 & 65535) + 1) & 0xFFFFFFFF;
if (((($l24 & 65535) === $l24))) { continue 1; }
break;
}
namespace\f45(569605648, 2748);
namespace\__trap();
B1062:
$t262 = namespace\__loadI64($l7 + 4408);
F479::run($l26, $l45, $t262);
if (($l25 & 1)) { goto B699; }
namespace\__zero24($l7 + 4176);
namespace\__storeI64($l7 + 4168, 0);
namespace\__storeI64($l7 + 4136, (namespace\__loadI64($l7 + 16160)));
namespace\__storeI64($l7 + 4144, (namespace\__loadI64($l7 + 16168)));
namespace\__storeI64($l7 + 4152, (namespace\__loadI64($l7 + 16176)));
namespace\__storeI64($l7 + 4160, (namespace\__loadI64($l7 + 16184)));
goto B698;
B798:
$l21 = (namespace\__loadI64($l7 + 4384));
$t269 = namespace\__loadI64($l7 + 4376);
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t269) === 0))) { goto B1122; }
$l27 = ($l7 + 4368) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l7 + 4360)) < 1))) { goto B1120; }
$l22 = ($l7 + 4344) & 0xFFFFFFFF;
goto B1121;
B1122:
$l27 = ($l7 + 4344) & 0xFFFFFFFF;
if ((($l21 < 1))) { goto B1120; }
$l22 = ($l7 + 4368) & 0xFFFFFFFF;
B1121:
namespace\f64($l22);
B1120:
$l21 = (namespace\__loadI64($l27));
$l9 = (namespace\__loadI64($l27 + 8));
namespace\__storeI64($l7 + 4024, (namespace\__loadI64($l27 + 16)));
namespace\__storeI64($l7 + 4016, $l9);
namespace\__storeI64($l7 + 4008, $l21);
$t277 = namespace\__loadF64($l12 + 2824);
$t278 = namespace\__loadI328U($l12 + 3102);
$t279 = namespace\__loadI328U($l12 + 3103);
$l36 = (F1187::run($l2, $l13, 1244936, $l15, $t277, $t278, $t279)) * (4.0);
$l21 = 0;
$t281 = namespace\__loadF64($l12 + 2824);
$t282 = namespace\__loadI328U($l12 + 3102);
$t283 = namespace\__loadI328U($l12 + 3103);
$l14 = (F1187::run($l2, $l13, ($l7 + 4008) & 0xFFFFFFFF, $l15, $t281, $t282, $t283));
$l26 = (namespace\__loadI32($l7 + 4392));
$l9 = (namespace\__loadI64($l7 + 4400));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l27 = ((($l21 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l21))) { goto B1169; }
$l22 = ($l26 + $l27) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l22 + 25) & 0xFFFFFFFF))))) { goto B1174; }
$t290 = namespace\__loadI328U((($l22 + 26) & 0xFFFFFFFF));
$t291 = namespace\__loadF64($l12 + 2824);
$t292 = namespace\__loadI328U($l12 + 3102);
$t293 = namespace\__loadI328U($l12 + 3103);
$t294 = F1187::run($l2, $l13, $l22, $l15, $t291, $t292, $t293);
$l37 = (($t290) ? $l36 : (0.0)) + $t294;
if ((($l37 > $l14))) { goto B1168; }
B1174:
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l27 = ($l27 + 32) & 0xFFFFFFFF;
continue 1;
}
B1169:
$t296 = namespace\__loadI64($l7 + 4408);
F479::run($l26, $l9, $t296);
$l46 = (namespace\__loadF64($l7 + 16192));
$l47 = (namespace\__loadF64($l7 + 16208));
namespace\f552(($l7 + 376) & 0xFFFFFFFF, ($l12 + 1448) & 0xFFFFFFFF, $l4);
$l37 = (namespace\__loadF64($l7 + 16216));
$l41 = (($l37 > (3.0))) ? $l37 : (3.0);
$l37 = (namespace\__loadF64($l7 + 16200));
$l40 = (($l37 > (12.375))) ? $l37 : (12.375);
if ((((namespace\__loadI64($l7 + 376)) === 1))) { goto B1207; }
$l37 = 23.25;
$t303 = namespace\__loadF64($l7 + 16184);
$t304 = $l40 + ($l14 + $l41);
$l14 = $t303;
$l36 = (namespace\__loadF64($l7 + 16168));
$l38 = $l14 + $l36;
$l14 = $t304 + ((($l14 == (0.0))) ? ((($l36 == (0.0))) ? (1.5) : $l38) : $l38);
if ((($l14 < (23.25)))) { goto B1212; }
if ((($l14 != $l14))) { goto B1212; }
$l37 = $l14;
if ((($l14 != (23.25)))) { goto B1212; }
$l37 = 23.25;
B1212:
$l38 = (\floor((($l37 * (1.3333333333333333)) + (0.5)))) * (0.75);
if ((($l38 < $l4))) { goto B1206; }
if ((($l4 != $l4))) { goto B1206; }
if ((($l38 == $l4))) { goto B1234; }
$l38 = $l4;
goto B1206;
B1234:
$l38 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l38))[1]))))[1];
goto B1206;
B1207:
$l38 = 30.0;
$l21 = (namespace\__loadI64($l7 + 384));
$l14 = \unpack('e', \pack('q', $l21))[1];
if ((($l14 < (30.0)))) { goto B1206; }
if ((($l14 != $l14))) { goto B1206; }
$l38 = $l14;
if ((($l14 != (30.0)))) { goto B1206; }
$l38 = \unpack('e', \pack('q', ($l21 & 4629137466983448576)))[1];
B1206:
namespace\f552(($l7 + 360) & 0xFFFFFFFF, ($l12 + 1472) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l7 + 360)) !== 1))) { goto B1258; }
$l5 = 12.0;
$l21 = (namespace\__loadI64($l7 + 368));
$l14 = \unpack('e', \pack('q', $l21))[1];
if ((($l14 < (12.0)))) { goto B1257; }
if ((($l14 != $l14))) { goto B1257; }
$l5 = $l14;
if ((($l14 != (12.0)))) { goto B1257; }
$l5 = \unpack('e', \pack('q', ($l21 & 4622945017495814144)))[1];
goto B1257;
B1258:
$l5 = 16.5;
$l14 = $l34 + (3.0);
if ((($l14 < (16.5)))) { goto B1257; }
if ((($l14 != $l14))) { goto B1257; }
$l5 = $l14;
if ((($l14 != (16.5)))) { goto B1257; }
$l5 = 16.5;
B1257:
$l35 = (F2442::run($l12, $l20));
if (((($l35 & 1) === 0))) { goto B1288; }
F2443::run(($l7 + 3992) & 0xFFFFFFFF, $l1, $l10, 1);
goto B1287;
B1288:
F1938::run(($l7 + 3992) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, 4294967295, $l33, 1.5, 1);
B1287:
$l34 = 0.0;
$l43 = 0.0;
$l42 = (namespace\__loadF64($l7 + 16184));
$l48 = (namespace\__loadF64($l7 + 16168));
$l14 = ($l38 - $l42) - $l48;
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B1300; }
$l43 = $l14;
if ((($l14 != (0.0)))) { goto B1300; }
$l43 = 0.0;
B1300:
$l39 = (namespace\__loadF64($l7 + 16160));
$l49 = (namespace\__loadF64($l7 + 16176));
$l14 = ($l5 - $l39) - $l49;
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B1313; }
$l34 = $l14;
if ((($l14 != (0.0)))) { goto B1313; }
$l34 = 0.0;
B1313:
$l23 = (namespace\__loadI32($l7 + 3992));
$l21 = (namespace\__loadI64($l7 + 4024));
$t337 = namespace\__loadI64($l7 + 4016);
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t337) === 0))) { goto B1331; }
$t339 = namespace\__loadF64($l7 + 4000);
F1318::run(($l7 + 3680) & 0xFFFFFFFF, $l2, $l13, ($l7 + 4008) & 0xFFFFFFFF, $l15, ($l7 + 16124) & 0xFFFFFFFF, $l41 + $l42, (($l17 + ($l16 + $l34)) * (0.5)) + $l39, $t339, 0.0, $l19, $l18);
if ((((namespace\__loadI64($l7 + 4024)) < 1))) { goto B1339; }
namespace\f64(($l7 + 4008) & 0xFFFFFFFF);
B1339:
$l37 = 8.0;
$l14 = ($l43 - $l41) + (-11.0);
if ((($l14 < (8.0)))) { goto B1346; }
if ((($l14 != $l14))) { goto B1346; }
$l37 = $l14;
if ((($l14 != (8.0)))) { goto B1346; }
$l37 = 8.0;
B1346:
$l14 = (namespace\__loadF64($l7 + 3936));
if ((($l14 > ($l37 + (0.5))))) { goto B1330; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 3368) & 0xFFFFFFFF, ($l7 + 3680) & 0xFFFFFFFF, 312);
goto B1329;
B1331:
$l22 = 0;
$l26 = 0;
if ((($l21 < 1))) { goto B1328; }
namespace\f64(($l7 + 4008) & 0xFFFFFFFF);
$l26 = 0;
$l22 = 0;
goto B1328;
B1330:
if (((((int)(($l14 <= ($l37 + (0.01))))) === 0))) { goto B1373; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 3368) & 0xFFFFFFFF, ($l7 + 3680) & 0xFFFFFFFF, 312);
goto B1329;
B1373:
$l22 = (namespace\__loadI32($l7 + 3960));
$l27 = (F1294::run($l2, $l22));
namespace\__store24($l7 + 520, 0, 3, $l27);
$l4 = (namespace\__loadF64($l7 + 3912));
$l15 = (namespace\__loadF64($l7 + 3920));
$l36 = (F1187::run($l2, $l22, ($l7 + 520) & 0xFFFFFFFF, $l4, $l15, $l19, $l18));
if ((($l36 >= $l37))) { goto B1388; }
if (((namespace\__loadI328U($l7 + 3978)) & 1)) { goto B1388; }
F1034::run(($l7 + 16296) & 0xFFFFFFFF, ($l7 + 3800) & 0xFFFFFFFF);
namespace\__zero24($l7 + 16272);
$l14 = 0.0;
$l26 = ((int)(($l15 == (0.0)))) & ((int)((($l19 & 255) !== 1)));
$l21 = (namespace\__loadI64($l7 + 16304));
$l8 = (namespace\__loadI32($l7 + 16296));
$l27 = $l8;
goto B1387;
B1388:
$t359 = namespace\__loadF64($l7 + 3896);
$t360 = namespace\__loadF64($l7 + 3904);
F1318::run(($l7 + 3368) & 0xFFFFFFFF, $l2, $l22, ($l7 + 520) & 0xFFFFFFFF, $l4, ($l7 + 3973) & 0xFFFFFFFF, $t359, $t360, $l15, 0.0, $l19, $l18);
if ((((namespace\__loadI64($l7 + 536)) < 1))) { goto B1416; }
namespace\f64(($l7 + 520) & 0xFFFFFFFF);
B1416:
F126::run(($l7 + 3680) & 0xFFFFFFFF);
goto B1329;
B1387:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B1427; }
$t364 = namespace\__loadI32($l27);
$t365 = F1310::run($l2, $l22, $t364, $l4, $l26, $l18);
$l14 = $l14 + ($t365 + $l15);
if (((($l36 + $l14) > $l37))) { goto B1432; }
$t367 = namespace\__loadI32($l27);
namespace\f134(($l7 + 16272) & 0xFFFFFFFF, $t367);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l27 = ($l27 + 4) & 0xFFFFFFFF;
continue 1;
B1432:
break;
}
if (((((int)(((namespace\__loadI64($l7 + 16312)) === 0))) === 0))) { goto B1426; }
goto B1425;
B1427:
if ((((namespace\__loadI64($l7 + 16312)) === 0))) { goto B1425; }
B1426:
namespace\f85($l8);
B1425:
$l27 = (namespace\__loadI32($l7 + 16272));
$t373 = namespace\__loadI64($l7 + 16280);
F1036::run(($l7 + 336) & 0xFFFFFFFF, $l27, $t373);
namespace\__storeI32($l7 + 16252, 0);
namespace\__storeI64($l7 + 16264, (namespace\__loadI64($l7 + 352)));
namespace\__storeI64($l7 + 16256, (namespace\__loadI64($l7 + 344)));
namespace\__storeI32($l7 + 16248, (namespace\__loadI32($l7 + 336)));
if ((((namespace\__loadI64($l7 + 16288)) === 0))) { goto B1468; }
namespace\f85($l27);
B1468:
$t379 = namespace\__loadI32($l7 + 520);
$l21 = (namespace\__loadI64($l7 + 536));
$l27 = (int)(($l21 < -6917529027641081856));
$t381 = namespace\__loadI64($l7 + 528);
F92::run(($l7 + 16248) & 0xFFFFFFFF, ($l27) ? (($l7 + 520) & 0xFFFFFFFF) : $t379, ($l27) ? (((($l21 >> 56) & 255)) & 31) : $t381, 2100440179);
if ((((namespace\__loadI64($l7 + 536)) < 1))) { goto B1480; }
namespace\f64(($l7 + 520) & 0xFFFFFFFF);
B1480:
$t384 = namespace\__loadF64($l7 + 3896);
$t385 = namespace\__loadF64($l7 + 3904);
$t386 = namespace\__loadF64($l7 + 3928);
F1318::run(($l7 + 3368) & 0xFFFFFFFF, $l2, $l22, ($l7 + 16248) & 0xFFFFFFFF, $l4, ($l7 + 3973) & 0xFFFFFFFF, $t384, $t385, $l15, $t386, $l19, $l18);
if ((((namespace\__loadI64($l7 + 16264)) < 1))) { goto B1490; }
namespace\f64(($l7 + 16248) & 0xFFFFFFFF);
B1490:
F126::run(($l7 + 3680) & 0xFFFFFFFF);
B1329:
$l26 = (F125::run(($l1 + 2776) & 0xFFFFFFFF, ($l7 + 3368) & 0xFFFFFFFF));
F126::run(($l7 + 3368) & 0xFFFFFFFF);
$l22 = 1;
B1328:
namespace\__zero24($l7 + 3344);
$l27 = $l35 & 1;
if ((($l27 === 0))) { goto B1506; }
F2237::run(($l7 + 3344) & 0xFFFFFFFF, $l38, $l5, 0.001, 3212211830);
B1506:
$l8 = (int)(($l47 > (0.0)));
$l12 = (int)(($l46 > (0.0)));
$l4 = ($l27) ? $l39 : (0.0);
$l36 = ($l27) ? $l42 : (0.0);
namespace\__storeI328($l7 + 3128, 0);
namespace\__storeI328($l7 + 2728, 0);
namespace\__storeI328($l7 + 3048, 0);
namespace\__storeI328($l7 + 3208, 0);
namespace\__storeI328($l7 + 2888, 0);
namespace\__fill($__bloodpdfEngineM, ($l7 + 3248) & 0xFFFFFFFF, 0, 48);
namespace\__storeI32($l7 + 3335, 0);
namespace\__storeI64($l7 + 3328, 0);
namespace\__storeI328($l7 + 3341, 0);
namespace\__storeI64($l7 + 3320, 4607182418800017408);
namespace\__storeI64($l7 + 3312, 4607182418800017408);
namespace\__storeI64($l7 + 3304, 0);
namespace\__storeI64($l7 + 3296, 4607182418800017408);
$l14 = 4.0;
$l37 = $l43 + (-6.0);
if ((($l37 < (4.0)))) { goto B1530; }
$l14 = $l37;
if ((($l37 != (4.0)))) { goto B1530; }
$l14 = 4.0;
B1530:
$l37 = ($l8) ? $l47 : (1.5);
$l15 = ($l12) ? $l46 : (1.5);
namespace\f75(($l7 + 320) & 0xFFFFFFFF, 0, 2, 0, 56, 1139211297);
$l21 = (namespace\__loadI64($l7 + 328));
$l27 = (namespace\__loadI32($l7 + 320));
$l14 = $l36 + $l14;
namespace\__storeF64($l27 + 8, $l14 + (-3.0));
namespace\__storeI328($l27, 0);
$l4 = ($l34 * (0.5)) + $l4;
$l36 = $l4 + (-1.5);
namespace\__storeF64((($l27 + 128) & 0xFFFFFFFF), $l36);
namespace\__storeF64((($l27 + 120) & 0xFFFFFFFF), $l14 + (3.0));
namespace\__storeI328((($l27 + 112) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l27 + 72) & 0xFFFFFFFF), $l4 + (1.5));
namespace\__storeF64((($l27 + 64) & 0xFFFFFFFF), $l14);
namespace\__storeI328((($l27 + 56) & 0xFFFFFFFF), 1);
namespace\__storeF64($l27 + 16, $l36);
namespace\__storeI32($l7 + 3334, 4278190080);
namespace\__storeI328($l7 + 3333, 1);
namespace\__storeI64($l7 + 3256, 3);
namespace\__storeI32($l7 + 3252, 0);
namespace\__storeI3216($l7 + 3339, 0);
namespace\__storeI64($l7 + 3296, 4609434218613702656);
namespace\__storeI64($l7 + 3264, $l21);
namespace\__storeI32($l7 + 3248, $l27);
F1402::run(($l7 + 3344) & 0xFFFFFFFF, ($l7 + 2728) & 0xFFFFFFFF);
if (((($l35 & 1) === 0))) { goto B1568; }
namespace\__zero24($l7 + 2672);
namespace\__storeI64($l7 + 2664, 0);
$l41 = $l41 + $l42;
$l37 = $l37 + $l49;
$l40 = $l40 + $l48;
$l15 = $l15 + $l39;
goto B1567;
B1568:
namespace\__storeI64($l7 + 2688, (namespace\__loadI64($l7 + 16184)));
namespace\__storeI64($l7 + 2680, (namespace\__loadI64($l7 + 16176)));
namespace\__storeI64($l7 + 2672, (namespace\__loadI64($l7 + 16168)));
namespace\__storeI64($l7 + 2664, (namespace\__loadI64($l7 + 16160)));
B1567:
namespace\__storeF64($l7 + 2720, $l41);
namespace\__storeF64($l7 + 2712, $l37);
namespace\__storeF64($l7 + 2704, $l40);
namespace\__storeF64($l7 + 2696, $l15);
F2445::run(($l7 + 2560) & 0xFFFFFFFF, $l1, $l3, $l23, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 2696) & 0xFFFFFFFF, ($l7 + 2664) & 0xFFFFFFFF, $l38, $l5, $l26, $l22, $l6);
if (((($l35 & 1) === 0))) { goto B1596; }
namespace\__storeI64($l7 + 1272, 0);
namespace\__storeI64($l7 + 1264, 0);
namespace\__storeF64($l7 + 1280, $l38);
$l27 = ($l7 + 1264) & 0xFFFFFFFF;
goto B1595;
B1596:
namespace\__storeF64($l7 + 1248, $l43);
namespace\__storeF64($l7 + 1240, $l39);
namespace\__storeF64($l7 + 1232, $l42);
$l27 = ($l7 + 1232) & 0xFFFFFFFF;
$l5 = $l34;
B1595:
namespace\__storeF64($l27 + 24, $l5);
$l22 = ($l1 + 4104) & 0xFFFFFFFF;
F147::run(($l7 + 2560) & 0xFFFFFFFF, $l27, ($l1 + 3024) & 0xFFFFFFFF, $l22);
$l21 = (F148::run(($l7 + 2560) & 0xFFFFFFFF, $l22));
$l9 = (namespace\__loadI64($l1 + 4112));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B1614; }
$l27 = (namespace\__loadI32($l1 + 4104));
if ((((namespace\__loadI64($l1 + 4120)) !== 0))) { goto B1623; }
namespace\__store24($l7 + 520, 0, $l9, $l27);
namespace\f149(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$l27 = (namespace\__loadI32($l7 + 520));
$l9 = (namespace\__loadI64($l7 + 528));
namespace\__store24($l1 + 4104, (namespace\__loadI64($l7 + 536)), $l9, $l27);
B1623:
$l27 = ($l27 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
$t410 = namespace\__loadI32($l22);
$l1 = ($l27 + 248) & 0xFFFFFFFF;
$t411 = namespace\__loadI64($l1);
$l27 = ($l27 + 256) & 0xFFFFFFFF;
$t412 = namespace\__loadI64($l27);
F330::run($t410, $t411, $t412);
namespace\__storeI64($l27, (namespace\__loadI64($l7 + 3360)));
namespace\__storeI64($l1, (namespace\__loadI64($l7 + 3352)));
namespace\__storeI64($l22, (namespace\__loadI64($l7 + 3344)));
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 2560) & 0xFFFFFFFF, 104);
goto B66;
B1614:
namespace\f48(569605648, 3281);
namespace\__trap();
B1168:
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l14 = $l37;
continue 1;
}
B702:
$l22 = 1;
B701:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t416 = $l22;
if ($t416 === 0) { goto B1677; } elseif ($t416 === 1) { goto B1676; } else { goto B1676; }
B1677:
$l26 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 2640)) + ((($l27 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + $l35) & 0xFFFFFFFF)));
goto B1675;
B1676:
$l27 = $l26;
if ((($l27 === 4294967295))) { goto B1673; }
$t420 = namespace\__loadI64($l1 + 2648);
$l21 = $l27;
if ((!(($l21 ^ \PHP_INT_MIN) < ($t420 ^ \PHP_INT_MIN)))) { goto B1672; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l1 + 2640)) + ((($l27 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) !== 1))) { goto B1693; }
if (((((F528::run($l8, $l27, 1248464)) & 1) === 0))) { goto B1693; }
F873::run(($l7 + 416) & 0xFFFFFFFF, $l8, $l27);
namespace\__storeI32($l7 + 1492, 0);
namespace\__storeI64($l7 + 1504, (namespace\__loadI64($l7 + 432)));
namespace\__storeI64($l7 + 1496, (namespace\__loadI64($l7 + 424)));
namespace\__storeI32($l7 + 1488, (namespace\__loadI32($l7 + 416)));
namespace\f65(($l7 + 392) & 0xFFFFFFFF, ($l7 + 1488) & 0xFFFFFFFF);
$l45 = (namespace\__loadI64($l7 + 408));
namespace\__storeI64($l7 + 4312, $l45);
namespace\__storeI64($l7 + 4304, (namespace\__loadI64($l7 + 400)));
namespace\__storeI64($l7 + 4296, (namespace\__loadI64($l7 + 392)));
if ((((namespace\__loadI64($l7 + 1504)) < 1))) { goto B1717; }
namespace\f64(($l7 + 1488) & 0xFFFFFFFF);
B1717:
$l22 = (F982::run($l8, $l27, 1239224));
$l11 = (namespace\__loadI64($l7 + 4312));
namespace\__storeI64($l7 + 1184, $l11);
namespace\__storeI64($l7 + 1176, (namespace\__loadI64($l7 + 4304)));
namespace\__storeI64($l7 + 1168, (namespace\__loadI64($l7 + 4296)));
$l26 = $l22 & 1;
if ((($l11 > 0))) { goto B1734; }
if ((($l11 !== -5764607523034234880))) { goto B1733; }
B1734:
namespace\f73(($l7 + 1168) & 0xFFFFFFFF);
B1733:
namespace\__storeI328($l7 + 1194, $l23);
namespace\__storeI328($l7 + 1193, 0);
namespace\__storeI328($l7 + 1192, $l26);
$l22 = (F68::run(($l7 + 4392) & 0xFFFFFFFF, 32, 1139211297));
namespace\__storeI64($l22 + 24, (namespace\__loadI64($l7 + 1192)));
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l7 + 1184)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l7 + 1176)));
namespace\__storeI64($l22, (namespace\__loadI64($l7 + 1168)));
$l11 = (namespace\__loadI64($l7 + 4360));
$t447 = namespace\__loadI64($l7 + 4352);
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t447) !== 0))) { goto B1755; }
$l50 = (namespace\__loadI64($l7 + 4312));
namespace\__storeI64($l7 + 1160, $l50);
namespace\__storeI64($l7 + 1152, (namespace\__loadI64($l7 + 4304)));
namespace\__storeI64($l7 + 1144, (namespace\__loadI64($l7 + 4296)));
if ((($l50 > 0))) { goto B1769; }
if ((($l50 !== -5764607523034234880))) { goto B1768; }
B1769:
namespace\f73(($l7 + 1144) & 0xFFFFFFFF);
B1768:
if ((($l11 < 1))) { goto B1777; }
namespace\f64(($l7 + 4344) & 0xFFFFFFFF);
B1777:
namespace\__storeI64($l7 + 4360, (namespace\__loadI64($l7 + 1160)));
namespace\__storeI64($l7 + 4352, (namespace\__loadI64($l7 + 1152)));
namespace\__storeI64($l7 + 4344, (namespace\__loadI64($l7 + 1144)));
B1755:
if ((($l26 === 0))) { goto B1789; }
if ((((namespace\__loadI64($l7 + 4384)) < 1))) { goto B1792; }
namespace\f64(($l7 + 4368) & 0xFFFFFFFF);
B1792:
namespace\__storeI64($l7 + 4384, (namespace\__loadI64($l7 + 4312)));
namespace\__storeI64($l7 + 4376, (namespace\__loadI64($l7 + 4304)));
namespace\__storeI64($l7 + 4368, (namespace\__loadI64($l7 + 4296)));
goto B1693;
B1789:
if ((($l45 < 1))) { goto B1693; }
namespace\f64(($l7 + 4296) & 0xFFFFFFFF);
B1693:
$l26 = 4294967295;
if ((($l23 === 0))) { goto B1675; }
$t466 = namespace\__loadI64($l1 + 2648);
if (((($l21 ^ \PHP_INT_MIN) < ($t466 ^ \PHP_INT_MIN)))) { goto B1674; }
B1675:
$l22 = 1;
continue 1;
B1674:
$l35 = 8;
goto B1671;
B1673:
$l21 = (namespace\__loadI64($l1 + 2648));
goto B697;
B1672:
namespace\f48(569605648, 2186);
namespace\__trap();
B1671:
$l22 = 0;
continue 1;
}
B700:
namespace\f48(569605648, 2113);
namespace\__trap();
B699:
F2395::run(($l7 + 4208) & 0xFFFFFFFF);
namespace\__storeF64($l7 + 4192, $l38);
namespace\__storeF64($l7 + 4184, $l42);
namespace\__storeF64($l7 + 4176, $l46);
namespace\__storeF64($l7 + 4168, $l17);
namespace\__storeI64($l7 + 4136, 0);
namespace\__storeI64($l7 + 4144, 0);
namespace\__storeI64($l7 + 4152, 0);
namespace\__storeI64($l7 + 4160, 0);
B698:
F2445::run(($l7 + 4032) & 0xFFFFFFFF, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 4168) & 0xFFFFFFFF, ($l7 + 4136) & 0xFFFFFFFF, $l41, $l34, $l29, $l24, $l6);
if (((($l25 & 1) === 0))) { goto B1849; }
namespace\__storeI64($l7 + 1336, 0);
namespace\__storeI64($l7 + 1328, 0);
namespace\__storeF64($l7 + 1344, $l41);
$l27 = ($l7 + 1328) & 0xFFFFFFFF;
goto B1848;
B1849:
namespace\__storeF64($l7 + 1312, $l40);
namespace\__storeF64($l7 + 1304, $l17);
namespace\__storeF64($l7 + 1296, $l38);
$l27 = ($l7 + 1296) & 0xFFFFFFFF;
$l34 = $l43;
B1848:
namespace\__storeF64($l27 + 24, $l34);
$l22 = ($l1 + 4104) & 0xFFFFFFFF;
F147::run(($l7 + 4032) & 0xFFFFFFFF, $l27, ($l1 + 3024) & 0xFFFFFFFF, $l22);
if ((((namespace\__loadI64($l7 + 4216)) === 0))) { goto B1869; }
$l21 = (F148::run(($l7 + 4032) & 0xFFFFFFFF, $l22));
$l9 = (namespace\__loadI64($l1 + 4112));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B1867; }
$l27 = (namespace\__loadI32($l1 + 4104));
if ((((namespace\__loadI64($l1 + 4120)) !== 0))) { goto B1881; }
namespace\__store24($l7 + 520, 0, $l9, $l27);
namespace\f149(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$l27 = (namespace\__loadI32($l7 + 520));
$l9 = (namespace\__loadI64($l7 + 528));
namespace\__store24($l1 + 4104, (namespace\__loadI64($l7 + 536)), $l9, $l27);
B1881:
$l27 = ($l27 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
$t481 = namespace\__loadI32($l22);
$l1 = ($l27 + 248) & 0xFFFFFFFF;
$t482 = namespace\__loadI64($l1);
$l27 = ($l27 + 256) & 0xFFFFFFFF;
$t483 = namespace\__loadI64($l27);
F330::run($t481, $t482, $t483);
namespace\__storeI64($l27, (namespace\__loadI64($l7 + 4224)));
namespace\__storeI64($l1, (namespace\__loadI64($l7 + 4216)));
namespace\__storeI64($l22, (namespace\__loadI64($l7 + 4208)));
goto B1868;
B1869:
$t487 = namespace\__loadI32($l7 + 4208);
$t488 = namespace\__loadI64($l7 + 4224);
F330::run($t487, 0, $t488);
B1868:
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 4032) & 0xFFFFFFFF, 104);
goto B66;
B1867:
namespace\f48(569605648, 2824);
namespace\__trap();
B697:
$l27 = 4294967295;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { continue 1; }
$l27 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 2640)) + $l25) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
continue 1;
}
B70:
F1938::run(($l7 + 7816) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, ($l20) ? 1307570159 : 4294967295, $l29, 1.5, 1);
B69:
$l4 = (namespace\__loadF64($l7 + 7824));
$l12 = (namespace\__loadI32($l7 + 7816));
F544::run(($l7 + 4688) & 0xFFFFFFFF, $l23, $l12);
namespace\__storeI328($l7 + 7743, 3);
F873::run(($l7 + 264) & 0xFFFFFFFF, $l8, $l3);
namespace\__storeI32($l7 + 4668, 0);
namespace\__storeI64($l7 + 4680, (namespace\__loadI64($l7 + 280)));
namespace\__storeI64($l7 + 4672, (namespace\__loadI64($l7 + 272)));
namespace\__storeI32($l7 + 4664, (namespace\__loadI32($l7 + 264)));
F720::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1239392);
if (((namespace\__loadI328U($l7 + 520)))) { goto B1953; }
namespace\__storeI64($l7 + 4644, 0);
namespace\__storeI32($l7 + 4640, 1098060);
namespace\__storeI64($l7 + 4652, 0);
namespace\__storeI32($l7 + 4660, 0);
goto B1952;
B1953:
namespace\__storeI64($l7 + 4656, (namespace\__loadI64($l7 + 544)));
namespace\__storeI64($l7 + 4648, (namespace\__loadI64($l7 + 536)));
namespace\__storeI64($l7 + 4640, (namespace\__loadI64($l7 + 528)));
B1952:
namespace\f65(($l7 + 240) & 0xFFFFFFFF, ($l7 + 4664) & 0xFFFFFFFF);
$l21 = (namespace\__loadI64($l7 + 256));
namespace\__storeI64($l7 + 1616, $l21);
$l9 = (namespace\__loadI64($l7 + 248));
namespace\__storeI64($l7 + 1608, $l9);
namespace\__storeI64($l7 + 1600, (namespace\__loadI64($l7 + 240)));
$l9 = (($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9;
if ((($l21 < 1))) { goto B1980; }
namespace\f64(($l7 + 1600) & 0xFFFFFFFF);
B1980:
if ((($l9 === 0))) { goto B1988; }
$l21 = (namespace\__loadI64($l7 + 4656));
goto B1987;
B1988:
$l21 = (namespace\__loadI64($l7 + 4656));
$t509 = namespace\__loadI64($l7 + 4648);
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t509) === 0))) { goto B1987; }
$l27 = ($l7 + 4640) & 0xFFFFFFFF;
$l32 = 4285887861;
if ((((namespace\__loadI64($l7 + 4680)) < 1))) { goto B1985; }
$l22 = ($l7 + 4664) & 0xFFFFFFFF;
goto B1986;
B1987:
$l27 = ($l7 + 4664) & 0xFFFFFFFF;
if ((($l21 < 1))) { goto B1985; }
$l22 = ($l7 + 4640) & 0xFFFFFFFF;
B1986:
namespace\f64($l22);
B1985:
namespace\__storeI32($l7 + 4612, $l32);
$l21 = (namespace\__loadI64($l27 + 16));
namespace\__storeI64($l7 + 4632, $l21);
$l9 = (namespace\__loadI64($l27 + 8));
namespace\__storeI64($l7 + 4624, $l9);
namespace\__storeI64($l7 + 4616, (namespace\__loadI64($l27)));
$l8 = (namespace\__loadI32($l1 + 2992));
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9) === 0))) { goto B2027; }
$l37 = 10.0;
$l5 = (namespace\__loadF64($l7 + 16184));
$t520 = namespace\__loadF64($l7 + 16168);
$l14 = ((($l34 - $l43) - $l42) - $l5) - $t520;
if ((($l14 < (10.0)))) { goto B2031; }
if ((($l14 != $l14))) { goto B2031; }
$l37 = $l14;
if ((($l14 != (10.0)))) { goto B2031; }
$l37 = 10.0;
B2031:
F1593::run(($l7 + 520) & 0xFFFFFFFF, $l2, $l13, ($l7 + 4616) & 0xFFFFFFFF, $l15, $l37, ($l7 + 4688) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 4632)) < 1))) { goto B2046; }
namespace\f64(($l7 + 4616) & 0xFFFFFFFF);
B2046:
$l26 = ($l1 + 2776) & 0xFFFFFFFF;
$l17 = $l5 + $l43;
namespace\f854(($l7 + 4688) & 0xFFFFFFFF);
$l14 = (namespace\__loadF64($l7 + 16160)) + $l41;
$t527 = namespace\__loadF64($l7 + 16176);
$l5 = ($l38 - $t527) + (1.0);
$l11 = (namespace\__loadI64($l7 + 536));
$l9 = (namespace\__loadI64($l7 + 528));
$l23 = ($l9 & 0xFFFFFFFF);
$l21 = 0;
$l25 = (namespace\__loadI32($l7 + 520));
$l27 = $l25;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l21))) { goto B2070; }
$l37 = $l36 + $l14;
if (((((int)(($l37 > $l5))) === 0))) { goto B2075; }
F1595::run($l25, $l9, $l11);
$l23 = $l22;
goto B2026;
B2075:
$t533 = F127::run($l2, $l26, $l13, $l27, $l15, ($l7 + 4612) & 0xFFFFFFFF, $l17, $l16 + $l14, $l4, 0.0, 1, $l19, $l18, 0);
if ((($l21 === 65535))) { goto B2069; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l27 = ($l27 + 48) & 0xFFFFFFFF;
$l22 = ($l22 + 1) & 0xFFFFFFFF;
$l14 = $l37;
continue 1;
}
B2070:
F1595::run($l25, $l9, $l11);
goto B2026;
B2069:
namespace\f45(569605648, 1890);
namespace\__trap();
B2027:
if ((($l21 < 1))) { goto B2099; }
namespace\f64(($l7 + 4616) & 0xFFFFFFFF);
B2099:
namespace\f854(($l7 + 4688) & 0xFFFFFFFF);
$l23 = 0;
B2026:
if (((($l35 & 1) === 0))) { goto B2108; }
namespace\__storeI64($l7 + 4544, 0);
namespace\__storeI64($l7 + 4552, 0);
namespace\__storeI64($l7 + 4560, 0);
namespace\__storeI64($l7 + 4568, 0);
$t537 = namespace\__loadF64($l7 + 16184);
namespace\__storeF64($l7 + 4600, $l43 + $t537);
$t538 = namespace\__loadF64($l7 + 16176);
namespace\__storeF64($l7 + 4592, $l40 + $t538);
$t539 = namespace\__loadF64($l7 + 16168);
namespace\__storeF64($l7 + 4584, $l42 + $t539);
$t540 = namespace\__loadF64($l7 + 16160);
namespace\__storeF64($l7 + 4576, $l41 + $t540);
goto B2107;
B2108:
namespace\__storeF64($l7 + 4600, $l43);
namespace\__storeF64($l7 + 4592, $l40);
namespace\__storeF64($l7 + 4584, $l42);
namespace\__storeF64($l7 + 4576, $l41);
namespace\__storeI64($l7 + 4544, (namespace\__loadI64($l7 + 16160)));
namespace\__storeI64($l7 + 4552, (namespace\__loadI64($l7 + 16168)));
namespace\__storeI64($l7 + 4560, (namespace\__loadI64($l7 + 16176)));
namespace\__storeI64($l7 + 4568, (namespace\__loadI64($l7 + 16184)));
B2107:
F2445::run(($l7 + 4440) & 0xFFFFFFFF, $l1, $l3, $l12, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 4576) & 0xFFFFFFFF, ($l7 + 4544) & 0xFFFFFFFF, $l34, $l38, $l8, $l23, $l6);
$l37 = 0.0;
$l14 = 0.0;
$l4 = (namespace\__loadF64($l7 + 16184));
$t546 = namespace\__loadF64($l7 + 16168);
$l15 = ($l34 - $l4) - $t546;
if (((((int)(($l15 >= (0.0)))) === 0))) { goto B2141; }
$l14 = $l15;
if ((($l15 != (0.0)))) { goto B2141; }
$l14 = 0.0;
B2141:
$l36 = (namespace\__loadF64($l7 + 16160));
$t550 = namespace\__loadF64($l7 + 16176);
$l15 = ($l38 - $l36) - $t550;
if (((((int)(($l15 >= (0.0)))) === 0))) { goto B2153; }
$l37 = $l15;
if ((($l15 != (0.0)))) { goto B2153; }
$l37 = 0.0;
B2153:
namespace\__zero24($l7 + 4416);
$l27 = $l35 & 1;
if ((($l27 === 0))) { goto B2169; }
namespace\__storeI64($l7 + 1576, 0);
namespace\__storeI64($l7 + 1568, 0);
namespace\__storeF64($l7 + 1592, $l38);
namespace\__storeF64($l7 + 1584, $l34);
F147::run(($l7 + 4440) & 0xFFFFFFFF, ($l7 + 1568) & 0xFFFFFFFF, ($l1 + 3024) & 0xFFFFFFFF, ($l1 + 4104) & 0xFFFFFFFF);
F2237::run(($l7 + 4416) & 0xFFFFFFFF, $l34, $l38, 0.001, 3212211830);
goto B2168;
B2169:
namespace\__storeF64($l7 + 1560, $l37);
namespace\__storeF64($l7 + 1552, $l14);
namespace\__storeF64($l7 + 1544, $l36);
namespace\__storeF64($l7 + 1536, $l4);
F147::run(($l7 + 4440) & 0xFFFFFFFF, ($l7 + 1536) & 0xFFFFFFFF, ($l1 + 3024) & 0xFFFFFFFF, ($l1 + 4104) & 0xFFFFFFFF);
B2168:
if (((((int)(($l14 >= (12.0)))) === 0))) { goto B2187; }
if (((((int)(($l37 >= (12.0)))) === 0))) { goto B2187; }
$l14 = ($l14 + (($l27) ? $l4 : (0.0))) + (-1.5);
$l37 = ($l37 + (($l27) ? $l36 : (0.0))) + (-1.5);
F2446::run(($l7 + 4416) & 0xFFFFFFFF, $l14, $l37, 5.25, 2.25, 1929379840);
F2446::run(($l7 + 4416) & 0xFFFFFFFF, $l14, $l37, 4.5, 1.5, 1946157055);
B2187:
if ((((namespace\__loadI64($l7 + 4424)) === 0))) { goto B2199; }
$l21 = (F148::run(($l7 + 4440) & 0xFFFFFFFF, ($l1 + 4104) & 0xFFFFFFFF));
$l9 = (namespace\__loadI64($l1 + 4112));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B2197; }
$l27 = (namespace\__loadI32($l1 + 4104));
if ((((namespace\__loadI64($l1 + 4120)) !== 0))) { goto B2211; }
namespace\__store24($l7 + 520, 0, $l9, $l27);
namespace\f149(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$l27 = (namespace\__loadI32($l7 + 520));
$l9 = (namespace\__loadI64($l7 + 528));
namespace\__store24($l1 + 4104, (namespace\__loadI64($l7 + 536)), $l9, $l27);
B2211:
$l27 = ($l27 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
$t567 = namespace\__loadI32($l22);
$l1 = ($l27 + 248) & 0xFFFFFFFF;
$t568 = namespace\__loadI64($l1);
$l27 = ($l27 + 256) & 0xFFFFFFFF;
$t569 = namespace\__loadI64($l27);
F330::run($t567, $t568, $t569);
namespace\__storeI64($l27, (namespace\__loadI64($l7 + 4432)));
namespace\__storeI64($l1, (namespace\__loadI64($l7 + 4424)));
namespace\__storeI64($l22, (namespace\__loadI64($l7 + 4416)));
goto B2198;
B2199:
$t573 = namespace\__loadI32($l7 + 4416);
$t574 = namespace\__loadI64($l7 + 4432);
F330::run($t573, 0, $t574);
B2198:
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 4440) & 0xFFFFFFFF, 104);
goto B66;
B2197:
namespace\f48(569605648, 2071);
namespace\__trap();
B68:
$l21 = (namespace\__loadI64($l7 + 544));
$l9 = (namespace\__loadI64($l7 + 536));
$l22 = (namespace\__loadI32($l7 + 532));
$l35 = (namespace\__loadI32($l7 + 528));
B67:
namespace\__storeI64($l7 + 1808, $l9);
namespace\__storeI32($l7 + 1804, $l22);
namespace\__storeI32($l7 + 1800, $l35);
namespace\__storeI64($l7 + 1816, $l21);
F887::run(($l7 + 216) & 0xFFFFFFFF, ($l7 + 1800) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l7 + 232));
namespace\__storeI64($l7 + 16112, $l9);
namespace\__storeI64($l7 + 16104, (namespace\__loadI64($l7 + 224)));
namespace\__storeI64($l7 + 16096, (namespace\__loadI64($l7 + 216)));
if ((($l21 < 1))) { goto B2277; }
namespace\f64(($l7 + 1800) & 0xFFFFFFFF);
B2277:
$l22 = (namespace\f63(1239536, ($l7 + 16096) & 0xFFFFFFFF));
if ((($l9 < 1))) { goto B2284; }
namespace\f64(($l7 + 16096) & 0xFFFFFFFF);
B2284:
if (($l22)) { goto B2289; }
F679::run(($l7 + 15992) & 0xFFFFFFFF, 2, $l10);
F871::run($l1, ($l7 + 15992) & 0xFFFFFFFF, $l3, $l6);
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 15992) & 0xFFFFFFFF, 104);
goto B66;
B2289:
if ((($l22 > 2))) { goto B2297; }
namespace\f552(($l7 + 136) & 0xFFFFFFFF, ($l12 + 1448) & 0xFFFFFFFF, $l4);
$l14 = 9.75;
if ((((namespace\__loadI64($l7 + 136)) !== 1))) { goto B2302; }
$l14 = 6.0;
$l21 = (namespace\__loadI64($l7 + 144));
$l37 = \unpack('e', \pack('q', $l21))[1];
if ((($l37 < (6.0)))) { goto B2302; }
if ((($l37 != $l37))) { goto B2302; }
$l14 = $l37;
if ((($l37 != (6.0)))) { goto B2302; }
$l14 = \unpack('e', \pack('q', ($l21 & 4618441417868443648)))[1];
B2302:
if ((((namespace\__loadF64($l7 + 16128)) != (0.0)))) { goto B2319; }
if ((((namespace\__loadF64($l7 + 16136)) != (0.0)))) { goto B2319; }
if ((((namespace\__loadF64($l7 + 16144)) != (0.0)))) { goto B2319; }
if ((((namespace\__loadF64($l7 + 16152)) != (0.0)))) { goto B2319; }
namespace\__storeI64($l7 + 16136, 4612248968380809216);
namespace\__storeI64($l7 + 16128, 4612248968380809216);
$l35 = (int)(($l22 === 1));
namespace\__storeF64($l7 + 16152, ($l35) ? (3.0) : (3.75));
namespace\__storeF64($l7 + 16144, ($l35) ? (2.25) : (0.0));
B2319:
$l35 = (F982::run($l8, $l3, 1239296));
namespace\__zero24($l7 + 15968);
if ((($l22 !== 1))) { goto B2344; }
if (((($l35 & 1) === 0))) { goto B2347; }
F1401::run(($l7 + 15968) & 0xFFFFFFFF, 0.0, 0.0, $l14, $l14, 1.5, $l27);
namespace\__storeI328($l7 + 15752, 0);
namespace\__storeI328($l7 + 15352, 0);
namespace\__storeI328($l7 + 15672, 0);
namespace\__storeI328($l7 + 15832, 0);
namespace\__storeI328($l7 + 15512, 0);
namespace\__fill($__bloodpdfEngineM, ($l7 + 15872) & 0xFFFFFFFF, 0, 48);
namespace\__storeI32($l7 + 15959, 0);
namespace\__storeI64($l7 + 15952, 0);
namespace\__storeI328($l7 + 15965, 0);
namespace\__storeI64($l7 + 15944, 4607182418800017408);
namespace\__storeI64($l7 + 15936, 4607182418800017408);
namespace\__storeI64($l7 + 15928, 0);
namespace\__storeI64($l7 + 15920, 4607182418800017408);
namespace\f75(($l7 + 120) & 0xFFFFFFFF, 0, 2, 0, 56, 1139211297);
$l21 = (namespace\__loadI64($l7 + 128));
$l27 = (namespace\__loadI32($l7 + 120));
namespace\__storeF64($l27 + 16, $l14 * (0.5));
$l37 = $l14 * (0.2);
namespace\__storeF64($l27 + 8, $l37);
namespace\__storeI328($l27, 0);
namespace\__storeF64((($l27 + 128) & 0xFFFFFFFF), $l37);
namespace\__storeF64((($l27 + 120) & 0xFFFFFFFF), $l14 * (0.8));
namespace\__storeI328((($l27 + 112) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l27 + 72) & 0xFFFFFFFF), $l14 * (0.7));
namespace\__storeF64((($l27 + 64) & 0xFFFFFFFF), $l14 * (0.4));
namespace\__storeI328((($l27 + 56) & 0xFFFFFFFF), 1);
namespace\__storeI32($l7 + 15958, (((($l26 << (16 & 31)) & 0xFFFFFFFF) | (($l26 << (8 & 31)) & 0xFFFFFFFF)) | $l26) | 4278190080);
namespace\__storeI328($l7 + 15957, 1);
namespace\__storeI64($l7 + 15880, 3);
namespace\__storeI32($l7 + 15876, 0);
namespace\__storeI3216($l7 + 15963, 0);
namespace\__storeF64($l7 + 15920, $l14 * (0.16));
namespace\__storeI64($l7 + 15888, $l21);
namespace\__storeI32($l7 + 15872, $l27);
F1402::run(($l7 + 15968) & 0xFFFFFFFF, ($l7 + 15352) & 0xFFFFFFFF);
goto B2343;
B2347:
$l4 = 1.0;
$l36 = 1.0;
$l15 = 1.0;
$l37 = $l14 + (-0.3);
if ((($l37 < (1.0)))) { goto B2393; }
$l15 = 1.0;
$l36 = (($l37 == (1.0))) ? (1.0) : $l37;
if ((($l37 == (1.0)))) { goto B2393; }
$l15 = $l37;
B2393:
F1401::run(($l7 + 15968) & 0xFFFFFFFF, 0.15, 0.15, $l36, $l15, 1.5, 4294967295);
$l15 = 1.0;
$l37 = $l14 + (-0.75);
if ((($l37 < (1.0)))) { goto B2405; }
$l15 = 1.0;
$l4 = (($l37 == (1.0))) ? (1.0) : $l37;
if ((($l37 == (1.0)))) { goto B2405; }
$l15 = $l37;
B2405:
F2444::run(($l7 + 15968) & 0xFFFFFFFF, 0.375, 0.375, $l4, $l15, 1.5, $l33);
goto B2343;
B2344:
$l37 = $l14 * (0.4846153846153846);
$l15 = $l37 + $l37;
$l4 = ($l14 - $l15) * (0.5);
F1401::run(($l7 + 15968) & 0xFFFFFFFF, $l4, $l4, $l15, $l15, $l37, 4294967295);
$l37 = $l14 * (0.46153846153846156);
$l15 = $l37 + $l37;
$l4 = ($l14 - $l15) * (0.5);
$l22 = $l35 & 1;
F2444::run(($l7 + 15968) & 0xFFFFFFFF, $l4, $l4, $l15, $l15, $l37, ($l22) ? $l27 : $l33);
if ((($l22 === 0))) { goto B2343; }
$l37 = $l14 * (0.3);
$l15 = $l37 + $l37;
$l4 = ($l14 - $l15) * (0.5);
F1401::run(($l7 + 15968) & 0xFFFFFFFF, $l4, $l4, $l15, $l15, $l37, $l27);
B2343:
F1120::run($l0, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, $l14, $l14, ($l7 + 15968) & 0xFFFFFFFF, $l6);
goto B66;
B2297:
$t611 = ($l22 + 4294967293) & 0xFFFFFFFF;
if ($t611 === 0) { goto B2444; } elseif ($t611 === 1) { goto B2443; } else { goto B2442; }
B2444:
$l14 = (F2441::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 24.0, 96.75));
$l15 = (F2441::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 10.0, 12.0));
if ((((namespace\__loadF64($l7 + 16128)) != (0.0)))) { goto B2452; }
if ((((namespace\__loadF64($l7 + 16136)) != (0.0)))) { goto B2452; }
if ((((namespace\__loadF64($l7 + 16144)) != (0.0)))) { goto B2452; }
if ((((namespace\__loadF64($l7 + 16152)) != (0.0)))) { goto B2452; }
namespace\__storeI64($l7 + 16152, 4609434218613702656);
namespace\__storeI64($l7 + 16144, 4609434218613702656);
namespace\__storeI64($l7 + 16136, 4609434218613702656);
namespace\__storeI64($l7 + 16128, 4609434218613702656);
B2452:
F2224::run(($l7 + 200) & 0xFFFFFFFF, $l8, $l3, 1239152);
$l37 = (namespace\__loadF64($l7 + 208));
$l21 = (namespace\__loadI64($l7 + 200));
F2224::run(($l7 + 184) & 0xFFFFFFFF, $l8, $l3, 1239608);
$l4 = (namespace\__loadF64($l7 + 192));
$l9 = (namespace\__loadI64($l7 + 184));
F2224::run(($l7 + 168) & 0xFFFFFFFF, $l8, $l3, 1239632);
$l5 = (namespace\__loadF64($l7 + 176));
$l11 = (namespace\__loadI64($l7 + 168));
F2224::run(($l7 + 152) & 0xFFFFFFFF, $l8, $l3, 1239416);
$l36 = 0.5;
$l37 = (($l21 === 0)) ? (0.0) : $l37;
$l4 = (($l9 === 0)) ? (100.0) : $l4;
$l5 = (($l11 === 0)) ? (($l37 + $l4) * (0.5)) : $l5;
if ((((namespace\__loadI64($l7 + 152)) !== 1))) { goto B2490; }
$l17 = (namespace\__loadF64($l7 + 160));
if (((((int)(($l17 > (0.0)))) === 0))) { goto B2490; }
$l5 = (namespace\f353($l37 + ((\floor(((namespace\__fdiv(($l5 - $l37), $l17)) + (0.5)))) * $l17), $l37, $l4));
B2490:
if (((((int)(($l4 > $l37))) === 0))) { goto B2501; }
$l36 = (namespace\f353(namespace\__fdiv(($l5 - $l37), ($l4 - $l37)), 0.0, 1.0));
B2501:
$l37 = $l15 + (-6.0);
$l4 = 0.0;
$l5 = $l14 + (-11.25);
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B2509; }
$l4 = $l5;
if ((($l5 != (0.0)))) { goto B2509; }
$l4 = 0.0;
B2509:
$l37 = $l37 * (0.5);
namespace\__zero24($l7 + 15328);
$l5 = ($l36 * $l4) + (0.375);
$l4 = 2.0;
$l36 = $l14 + (-1.5);
if ((($l36 < (2.0)))) { goto B2524; }
if ((($l36 != $l36))) { goto B2524; }
$l4 = $l36;
if ((($l36 != (2.0)))) { goto B2524; }
$l4 = 2.0;
B2524:
namespace\__storeI64($l7 + 15320, 4618441417868443648);
namespace\__storeF64($l7 + 15312, $l4);
namespace\__storeF64($l7 + 15304, $l37);
namespace\__storeI64($l7 + 15296, 4604930618986332160);
F1401::run(($l7 + 15328) & 0xFFFFFFFF, 0.75, $l37, $l4, 6.0, 3.0, 4293914607);
$l4 = 0.0;
$l36 = ($l5 + (5.625)) + (-0.75);
if (((((int)(($l36 >= (0.0)))) === 0))) { goto B2541; }
$l4 = $l36;
if ((($l36 != (0.0)))) { goto B2541; }
$l4 = 0.0;
B2541:
F2392::run(($l7 + 15328) & 0xFFFFFFFF, ($l7 + 15296) & 0xFFFFFFFF, 3.0, $l4, $l25);
namespace\__storeI328($l7 + 15080, 0);
namespace\__storeI328($l7 + 14680, 0);
namespace\__storeI328($l7 + 15000, 0);
namespace\__storeI328($l7 + 15160, 0);
namespace\__storeI328($l7 + 14840, 0);
$l27 = ($l7 + 15200) & 0xFFFFFFFF;
namespace\__fill($__bloodpdfEngineM, $l27, 0, 48);
namespace\__storeI32($l7 + 15287, 0);
namespace\__storeI64($l7 + 15280, 0);
namespace\__storeI3216($l7 + 15291, 0);
namespace\__storeI64($l7 + 15248, 4607182418800017408);
namespace\__storeI328($l7 + 15293, 0);
namespace\__storeI64($l7 + 15272, 4607182418800017408);
namespace\__storeI64($l7 + 15264, 4607182418800017408);
namespace\__storeI64($l7 + 15256, 0);
$l36 = $l37 + (0.375);
$l4 = 2.0;
$l37 = $l14 + (-2.25);
if ((($l37 < (2.0)))) { goto B2568; }
if ((($l37 != $l37))) { goto B2568; }
$l4 = $l37;
if ((($l37 != (2.0)))) { goto B2568; }
$l4 = 2.0;
B2568:
F1767::run($l27, 1.125, $l36, $l4, 5.25);
namespace\__storeI32($l7 + 15286, 2155247222);
namespace\__storeI328($l7 + 15285, 1);
namespace\__storeI64($l7 + 15248, 4604930618986332160);
F1402::run(($l7 + 15328) & 0xFFFFFFFF, ($l7 + 14680) & 0xFFFFFFFF);
F1401::run(($l7 + 15328) & 0xFFFFFFFF, $l5, ($l15 + (-11.25)) * (0.5), 11.25, 11.25, 5.625, $l25);
F1120::run($l0, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, $l14, $l15, ($l7 + 15328) & 0xFFFFFFFF, $l6);
goto B66;
B2443:
$l14 = (F2441::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 14.0, 37.5));
$l37 = (F2441::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 12.0, 20.25));
F720::run(($l7 + 14624) & 0xFFFFFFFF, $l8, $l3, 1239632);
$l8 = 4278190080;
if ((((namespace\__loadI328U($l7 + 14624)) === 0))) { goto B2594; }
namespace\__storeI64($l7 + 14672, (namespace\__loadI64($l7 + 14648)));
namespace\__storeI64($l7 + 14664, (namespace\__loadI64($l7 + 14640)));
namespace\__storeI64($l7 + 14656, (namespace\__loadI64($l7 + 14632)));
$l21 = (F2411::run(($l7 + 14656) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l7 + 14672)) < 1))) { goto B2606; }
namespace\f64(($l7 + 14656) & 0xFFFFFFFF);
B2606:
if (((($l21 & 255) === 0))) { goto B2594; }
$l27 = (($l21 & 0xFFFFFFFF)) >> (8 & 31);
$l8 = (((((((($l21 >> 8) & 72057594037927935)) & 0xFFFFFFFF)) & 4278190080) | ($l27 & 16711680)) | ($l27 & 65280)) | ($l27 & 255);
B2594:
$l27 = 239;
$l26 = 239;
$l35 = 239;
$l22 = 255;
if ((((namespace\__loadI328U((($l12 + 3027) & 0xFFFFFFFF))) === 0))) { goto B2621; }
$l27 = (namespace\__loadI32($l12 + 3024));
$l22 = $l27 >> (24 & 31);
$l35 = $l27 >> (16 & 31);
$l26 = $l27 >> (8 & 31);
B2621:
F544::run(($l7 + 11496) & 0xFFFFFFFF, $l23, $l10);
namespace\__storeI64($l7 + 12312, 0);
namespace\__storeI64($l7 + 12304, 0);
namespace\__storeI64($l7 + 14192, 0);
namespace\__storeI64($l7 + 14199, 0);
namespace\__storeI64($l7 + 14208, 0);
namespace\__storeI64($l7 + 14215, 0);
namespace\__storeI64($l7 + 14224, 0);
namespace\__storeI64($l7 + 14231, 0);
namespace\__storeI64($l7 + 14240, 0);
namespace\__storeI64($l7 + 14247, 0);
namespace\__storeI64($l7 + 12296, -4647714812233515008);
namespace\__storeI64($l7 + 12288, -4647714812233515008);
$l35 = $l35 & 255;
$l26 = $l26 & 255;
$l27 = $l27 & 255;
namespace\__storeI32($l7 + 14520, (((($l22 << (24 & 31)) & 0xFFFFFFFF) | (($l35 << (16 & 31)) & 0xFFFFFFFF)) | (($l26 << (8 & 31)) & 0xFFFFFFFF)) | $l27);
$l27 = ((((int)(($l27 === 239))) & ((int)(($l26 === 239)))) & ((int)(($l35 === 239)))) & ((int)((($l22 & 255) === 255)));
$l15 = ($l27) ? (1.5) : (0.0);
namespace\__storeF64($l7 + 12280, $l15);
namespace\__storeF64($l7 + 12272, $l15);
namespace\__storeF64($l7 + 12264, $l15);
namespace\__storeF64($l7 + 12256, $l15);
$l22 = (F140::run($l23, ($l7 + 11496) & 0xFFFFFFFF));
namespace\__zero24($l7 + 11472);
F2444::run(($l7 + 11472) & 0xFFFFFFFF, 0.375, 0.375, $l14 + (-0.75), $l37 + (-0.75), $l15, ($l27) ? $l29 : 4278190080);
$l36 = 1.0;
$l15 = 1.0;
$l4 = $l14 + (-7.5);
if ((($l4 < (1.0)))) { goto B2662; }
$l15 = 1.0;
if ((($l4 != $l4))) { goto B2662; }
$l15 = $l4;
if ((($l4 != (1.0)))) { goto B2662; }
$l15 = 1.0;
B2662:
$l4 = $l37 + (-9.0);
if ((($l4 < (1.0)))) { goto B2674; }
if ((($l4 != $l4))) { goto B2674; }
$l36 = $l4;
if ((($l4 != (1.0)))) { goto B2674; }
$l36 = 1.0;
B2674:
F1401::run(($l7 + 11472) & 0xFFFFFFFF, 3.75, 4.5, $l15, $l36, 0.0, $l8);
$l36 = 1.0;
$l15 = 1.0;
$l4 = $l14 + (-8.25);
if ((($l4 < (1.0)))) { goto B2688; }
$l15 = 1.0;
if ((($l4 != $l4))) { goto B2688; }
$l15 = $l4;
if ((($l4 != (1.0)))) { goto B2688; }
$l15 = 1.0;
B2688:
$l27 = ($l7 + 1736) & 0xFFFFFFFF;
$l4 = $l37 + (-9.75);
if ((($l4 < (1.0)))) { goto B2701; }
if ((($l4 != $l4))) { goto B2701; }
$l36 = $l4;
if ((($l4 != (1.0)))) { goto B2701; }
$l36 = 1.0;
B2701:
F2444::run(($l7 + 11472) & 0xFFFFFFFF, 4.125, 4.875, $l15, $l36, 0.0, 4286019447);
namespace\__fill($__bloodpdfEngineM, $l27, 0, 64);
namespace\__storeI64($l7 + 1728, (namespace\__loadI64($l7 + 16152)));
namespace\__storeI64($l7 + 1720, (namespace\__loadI64($l7 + 16144)));
namespace\__storeI64($l7 + 1712, (namespace\__loadI64($l7 + 16136)));
namespace\__storeI64($l7 + 1704, (namespace\__loadI64($l7 + 16128)));
$l27 = (F145::run(($l1 + 3024) & 0xFFFFFFFF, ($l7 + 1704) & 0xFFFFFFFF));
namespace\__storeI64($l7 + 1680, 0);
namespace\__storeI64($l7 + 1672, 0);
namespace\__storeF64($l7 + 1696, $l37);
namespace\__storeF64($l7 + 1688, $l14);
namespace\__zero24($l7 + 520);
F146::run(($l7 + 11368) & 0xFFFFFFFF, 13, ($l7 + 1672) & 0xFFFFFFFF, $l22, $l27, 0, 0, ($l7 + 520) & 0xFFFFFFFF);
$l21 = (F148::run(($l7 + 11368) & 0xFFFFFFFF, ($l1 + 4104) & 0xFFFFFFFF));
$l9 = (namespace\__loadI64($l1 + 4112));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B2441; }
$l27 = (namespace\__loadI32($l1 + 4104));
if ((((namespace\__loadI64($l1 + 4120)) !== 0))) { goto B2740; }
namespace\__store24($l7 + 520, 0, $l9, $l27);
namespace\f149(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$l27 = (namespace\__loadI32($l7 + 520));
$l9 = (namespace\__loadI64($l7 + 528));
namespace\__store24($l1 + 4104, (namespace\__loadI64($l7 + 536)), $l9, $l27);
B2740:
$l27 = ($l27 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
$t686 = namespace\__loadI32($l22);
$l26 = ($l27 + 248) & 0xFFFFFFFF;
$t687 = namespace\__loadI64($l26);
$l27 = ($l27 + 256) & 0xFFFFFFFF;
$t688 = namespace\__loadI64($l27);
F330::run($t686, $t687, $t688);
namespace\__storeI64($l27, (namespace\__loadI64($l7 + 11488)));
namespace\__storeI64($l26, (namespace\__loadI64($l7 + 11480)));
namespace\__storeI64($l22, (namespace\__loadI64($l7 + 11472)));
F871::run($l1, ($l7 + 11368) & 0xFFFFFFFF, $l3, $l6);
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 11368) & 0xFFFFFFFF, 104);
goto B66;
B2442:
if ((((($l22 + 4294967291) & 0xFFFFFFFF) > 2))) { goto B2777; }
F720::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1239632);
if (((namespace\__loadI328U($l7 + 520)))) { goto B2784; }
$l21 = 0;
$l9 = 6;
$l26 = 0;
$l27 = 1051681;
$t695 = ($l22 + 4294967290) & 0xFFFFFFFF;
if ($t695 === 0) { goto B2781; } elseif ($t695 === 1) { goto B2783; } else { goto B2782; }
B2784:
$l9 = (namespace\__loadI64($l7 + 536));
$l26 = (namespace\__loadI32($l7 + 532));
$l27 = (namespace\__loadI32($l7 + 528));
$l21 = (namespace\__loadI64($l7 + 544));
goto B2781;
B2783:
$l9 = 5;
$l27 = 1052097;
goto B2781;
B2782:
$l9 = 0;
$l27 = 1098060;
$l21 = 0;
B2781:
namespace\__storeI32($l7 + 11348, $l26);
namespace\__storeI32($l7 + 11344, $l27);
namespace\__storeI64($l7 + 11360, $l21);
namespace\__storeI64($l7 + 11352, $l9);
$l37 = 0.0;
$l27 = (int)((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9) === 0));
if (($l27)) { goto B2818; }
$t701 = namespace\__loadF64($l12 + 2824);
$t702 = namespace\__loadI328U($l12 + 3102);
$t703 = namespace\__loadI328U($l12 + 3103);
$l37 = (F1187::run($l2, $l13, ($l7 + 11344) & 0xFFFFFFFF, $l15, $t701, $t702, $t703));
B2818:
$l14 = (namespace\__loadF64($l7 + 16216));
$l14 = (($l14 > (0.0))) ? $l14 : (4.5);
namespace\__storeF64($l7 + 11336, $l14);
$l36 = (namespace\__loadF64($l7 + 16192));
$l36 = (($l36 > (0.0))) ? $l36 : (0.75);
namespace\__storeF64($l7 + 11312, $l36);
$l17 = (namespace\__loadF64($l7 + 16208));
$l17 = (($l17 > (0.0))) ? $l17 : (0.75);
namespace\__storeF64($l7 + 11328, $l17);
$l38 = (namespace\__loadF64($l7 + 16200));
$l38 = (($l38 > (0.0))) ? $l38 : (4.5);
namespace\__storeF64($l7 + 11320, $l38);
$t709 = namespace\__loadF64($l7 + 16184);
$t710 = namespace\__loadF64($l7 + 16168);
$l4 = (F2441::run(($l12 + 1448) & 0xFFFFFFFF, $l4, ($l27) ? (12.0) : (16.0), (\ceil((((((($l37 + $l14) + $l38) + $t709) + $t710) * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)));
$t712 = namespace\__loadF64($l7 + 16160);
$t713 = namespace\__loadF64($l7 + 16176);
$l5 = (F2441::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 12.0, ((($l34 + $l36) + $l17) + $t712) + $t713));
namespace\__storeI32($l7 + 1668, 4293914607);
if (((((F105::run(($l12 + 3024) & 0xFFFFFFFF, ($l7 + 1668) & 0xFFFFFFFF)) & 1) === 0))) { goto B2440; }
if ((((namespace\__loadI328U($l12 + 2708)) !== 9))) { goto B2440; }
namespace\__storeI32($l7 + 1664, 4278190080);
if (((((F105::run(($l12 + 2704) & 0xFFFFFFFF, ($l7 + 1664) & 0xFFFFFFFF)) & 1) === 0))) { goto B2440; }
F544::run(($l7 + 8184) & 0xFFFFFFFF, $l23, $l10);
namespace\__storeI328($l7 + 10942, 0);
namespace\__storeI3216($l7 + 10940, 2);
namespace\__storeI32($l7 + 10936, $l29);
namespace\__storeI64($l7 + 10928, 4604930618986332160);
namespace\__storeI328($l7 + 10926, 0);
namespace\__storeI3216($l7 + 10924, 2);
namespace\__storeI32($l7 + 10920, $l29);
namespace\__storeI64($l7 + 10912, 4604930618986332160);
namespace\__storeI328($l7 + 10910, 0);
namespace\__storeI3216($l7 + 10908, 2);
namespace\__storeI32($l7 + 10904, $l29);
namespace\__storeI64($l7 + 10896, 4604930618986332160);
namespace\__storeI328($l7 + 10894, 0);
namespace\__storeI3216($l7 + 10892, 2);
namespace\__storeI32($l7 + 10888, $l29);
namespace\__storeI64($l7 + 10880, 4604930618986332160);
if (((((F1424::run(($l7 + 8944) & 0xFFFFFFFF)) & 1) === 0))) { goto B2880; }
namespace\__storeI64($l7 + 9000, 0);
namespace\__storeI64($l7 + 8992, 0);
namespace\__storeI64($l7 + 8984, -4647714812233515008);
namespace\__storeI64($l7 + 8976, -4647714812233515008);
namespace\__storeI64($l7 + 8968, 4609434218613702656);
namespace\__storeI64($l7 + 8960, 4609434218613702656);
namespace\__storeI64($l7 + 8952, 4609434218613702656);
namespace\__storeI64($l7 + 8944, 4609434218613702656);
B2880:
$l17 = (namespace\__loadF64($l7 + 11008));
$l22 = (F140::run($l23, ($l7 + 8184) & 0xFFFFFFFF));
goto B2437;
B2777:
F720::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1239632);
if ((((namespace\__loadI328U($l7 + 520)) === 1))) { goto B2901; }
$l9 = 0;
$l27 = 0;
$l26 = 1098060;
$l21 = 0;
goto B2900;
B2901:
$l21 = (namespace\__loadI64($l7 + 544));
$l9 = (namespace\__loadI64($l7 + 536));
$l27 = (namespace\__loadI32($l7 + 532));
$l26 = (namespace\__loadI32($l7 + 528));
B2900:
namespace\__storeI64($l7 + 8160, $l21);
namespace\__storeI64($l7 + 8152, $l9);
namespace\__storeI32($l7 + 8148, $l27);
namespace\__storeI32($l7 + 8144, $l26);
F720::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1239392);
if (((namespace\__loadI328U($l7 + 520)))) { goto B2926; }
namespace\__storeI64($l7 + 8124, 0);
namespace\__storeI32($l7 + 8120, 1098060);
namespace\__storeI64($l7 + 8132, 0);
namespace\__storeI32($l7 + 8140, 0);
goto B2925;
B2926:
namespace\__storeI64($l7 + 8136, (namespace\__loadI64($l7 + 544)));
namespace\__storeI64($l7 + 8128, (namespace\__loadI64($l7 + 536)));
namespace\__storeI64($l7 + 8120, (namespace\__loadI64($l7 + 528)));
B2925:
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9) !== 0))) { goto B2945; }
$l9 = (namespace\__loadI64($l7 + 8136));
$t738 = namespace\__loadI64($l7 + 8128);
$l32 = ((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t738) === 0)) ? $l32 : 4285887861;
$l27 = ($l7 + 8120) & 0xFFFFFFFF;
if ((($l21 < 1))) { goto B2943; }
$l22 = ($l7 + 8144) & 0xFFFFFFFF;
goto B2944;
B2945:
$l9 = (namespace\__loadI64($l7 + 8136));
if ((($l22 !== 8))) { goto B2960; }
if ((($l9 < 1))) { goto B2963; }
namespace\f64(($l7 + 8120) & 0xFFFFFFFF);
B2963:
namespace\__storeI64($l7 + 8100, 0);
namespace\__storeI32($l7 + 8096, 1098060);
namespace\__storeI64($l7 + 8108, 0);
namespace\__storeI32($l7 + 8116, 0);
F1034::run(($l7 + 8072) & 0xFFFFFFFF, ($l7 + 8144) & 0xFFFFFFFF);
if ((($l21 < 1))) { goto B2973; }
namespace\f64(($l7 + 8144) & 0xFFFFFFFF);
B2973:
$l21 = (namespace\__loadI64($l7 + 8080));
if ((((namespace\__loadI64($l7 + 8088)) === 0))) { goto B2980; }
namespace\f85((namespace\__loadI6432U($l7 + 8072)));
B2980:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l21 === 0))) === 0))) { goto B2989; }
$l27 = ($l7 + 8096) & 0xFFFFFFFF;
goto B2943;
B2989:
namespace\f187(($l7 + 8096) & 0xFFFFFFFF, 1048963, 3, 1139211297);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
continue 1;
}
B2960:
$l27 = ($l7 + 8144) & 0xFFFFFFFF;
if ((($l9 < 1))) { goto B2943; }
$l22 = ($l7 + 8120) & 0xFFFFFFFF;
B2944:
namespace\f64($l22);
B2943:
$l11 = (namespace\__loadI64($l27));
$l9 = (namespace\__loadI64($l27 + 8));
$l21 = (namespace\__loadI64($l27 + 16));
namespace\__storeI64($l7 + 8064, $l21);
namespace\__storeI64($l7 + 8056, $l9);
namespace\__storeI64($l7 + 8048, $l11);
$l37 = (namespace\__loadF64($l7 + 16192));
$l36 = (namespace\__loadF64($l7 + 16200));
$l17 = (namespace\__loadF64($l7 + 16208));
$l14 = (namespace\__loadF64($l7 + 16216));
$l27 = (F1368::run($l8, $l3, 1244792, 20));
$l38 = 0.0;
$l14 = (($l14 > (0.0))) ? $l14 : (1.5);
$l22 = (int)(($l17 > (0.0)));
$l36 = (($l36 > (0.0))) ? $l36 : (1.5);
$l26 = (int)(($l37 > (0.0)));
$l41 = $l15 * (1.3333333333333333);
$t758 = namespace\__loadF64($l12 + 2824);
$t759 = namespace\__loadI328U($l12 + 3102);
$t760 = namespace\__loadI328U($l12 + 3103);
$l43 = (F1187::run($l2, $l13, 1244624, $l15, $t758, $t759, $t760)) * (1.3333333333333333);
$t762 = \floor((($l41 * (1.05)) + (0.5)));
$l41 = \floor((((($l43 > (1.0))) ? $l43 : ($l41 * (0.525))) + (0.5)));
$l43 = $t762 - $l41;
if (((((int)(($l43 >= (0.0)))) === 0))) { goto B3031; }
$l38 = $l43;
if ((($l43 != (0.0)))) { goto B3031; }
$l38 = 0.0;
B3031:
$l17 = ($l22) ? $l17 : (0.75);
$l37 = ($l26) ? $l37 : (0.75);
$t765 = namespace\__loadF64($l7 + 16168);
$t766 = namespace\__loadF64($l7 + 16184);
$l38 = $t765 + ($t766 + ($l36 + ($l14 + ((($l41 * ((float)$l27)) + $l38) * (0.75)))));
if ((($l38 < $l4))) { goto B2439; }
if ((($l4 != $l4))) { goto B2439; }
$l41 = $l4;
if ((($l38 != $l4))) { goto B2438; }
$l41 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l38))[1]))))[1];
goto B2438;
B2441:
namespace\f48(569605648, 997);
namespace\__trap();
B2440:
F1938::run(($l7 + 8168) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, 4293914607, $l29, 0.0, 0);
$l17 = (namespace\__loadF64($l7 + 8176));
$l22 = (namespace\__loadI32($l7 + 8168));
goto B2437;
B2439:
$l41 = $l38;
B2438:
$l4 = (F2441::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 16.0, $l41));
$t773 = namespace\__loadF64($l7 + 16160);
$t774 = namespace\__loadF64($l7 + 16176);
$l5 = (F2441::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 12.0, ((($l34 + $l37) + $l17) + $t773) + $t774));
namespace\__storeI32($l7 + 1660, 4294967295);
if (((((F105::run(($l12 + 3024) & 0xFFFFFFFF, ($l7 + 1660) & 0xFFFFFFFF)) & 1) === 0))) { goto B3083; }
if ((((int)(((namespace\__loadI328U($l12 + 2708)) !== 8))) | $l20)) { goto B3083; }
$l27 = 1;
F2443::run(($l7 + 8032) & 0xFFFFFFFF, $l1, $l10, 1);
goto B3082;
B3083:
F1938::run(($l7 + 8032) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, ($l20) ? 1307570159 : 4294967295, $l29, 0.0, 1);
$l27 = 0;
B3082:
namespace\__storeI32($l7 + 8028, $l32);
$l22 = (namespace\__loadI32($l7 + 8032));
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9) === 0))) { goto B3102; }
$l26 = 1;
$t782 = namespace\__loadF64($l7 + 16184);
$t783 = namespace\__loadF64($l7 + 16160);
$t784 = namespace\__loadF64($l7 + 8040);
$l35 = (F127::run($l2, ($l1 + 2776) & 0xFFFFFFFF, $l13, ($l7 + 8048) & 0xFFFFFFFF, $l15, ($l7 + 8028) & 0xFFFFFFFF, $l14 + $t782, $l16 + ($t783 + $l37), $t784, 0.0, 1, $l19, $l18, 0));
if ((($l21 >= 1))) { goto B3101; }
goto B3100;
B3102:
$l26 = 0;
$l35 = 0;
if ((($l21 < 1))) { goto B3100; }
B3101:
namespace\f64(($l7 + 8048) & 0xFFFFFFFF);
B3100:
if ((($l27 === 0))) { goto B3123; }
namespace\__storeI64($l7 + 7960, 0);
namespace\__storeI64($l7 + 7968, 0);
namespace\__storeI64($l7 + 7976, 0);
namespace\__storeI64($l7 + 7984, 0);
$t789 = namespace\__loadF64($l7 + 16184);
namespace\__storeF64($l7 + 8016, $l14 + $t789);
$t790 = namespace\__loadF64($l7 + 16176);
namespace\__storeF64($l7 + 8008, $l17 + $t790);
$t791 = namespace\__loadF64($l7 + 16168);
namespace\__storeF64($l7 + 8000, $l36 + $t791);
$t792 = namespace\__loadF64($l7 + 16160);
namespace\__storeF64($l7 + 7992, $l37 + $t792);
goto B3122;
B3123:
namespace\__storeF64($l7 + 8016, $l14);
namespace\__storeF64($l7 + 8008, $l17);
namespace\__storeF64($l7 + 8000, $l36);
namespace\__storeF64($l7 + 7992, $l37);
namespace\__storeI64($l7 + 7960, (namespace\__loadI64($l7 + 16160)));
namespace\__storeI64($l7 + 7968, (namespace\__loadI64($l7 + 16168)));
namespace\__storeI64($l7 + 7976, (namespace\__loadI64($l7 + 16176)));
namespace\__storeI64($l7 + 7984, (namespace\__loadI64($l7 + 16184)));
B3122:
F2445::run(($l7 + 7856) & 0xFFFFFFFF, $l1, $l3, $l22, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 7992) & 0xFFFFFFFF, ($l7 + 7960) & 0xFFFFFFFF, $l4, $l5, $l35, $l26, $l6);
if ((($l27 === 0))) { goto B3155; }
namespace\__storeI64($l7 + 1632, 0);
namespace\__storeI64($l7 + 1624, 0);
namespace\__storeF64($l7 + 1648, $l5);
namespace\__storeF64($l7 + 1640, $l4);
$l27 = ($l1 + 4104) & 0xFFFFFFFF;
F147::run(($l7 + 7856) & 0xFFFFFFFF, ($l7 + 1624) & 0xFFFFFFFF, ($l1 + 3024) & 0xFFFFFFFF, $l27);
namespace\__zero24($l7 + 7832);
F2237::run(($l7 + 7832) & 0xFFFFFFFF, $l4, $l5, 0.001, 3212211830);
$l21 = (F148::run(($l7 + 7856) & 0xFFFFFFFF, $l27));
$l9 = (namespace\__loadI64($l1 + 4112));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B3154; }
$l27 = (namespace\__loadI32($l1 + 4104));
if ((((namespace\__loadI64($l1 + 4120)) !== 0))) { goto B3176; }
namespace\__store24($l7 + 520, 0, $l9, $l27);
namespace\f149(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$l27 = (namespace\__loadI32($l7 + 520));
$l9 = (namespace\__loadI64($l7 + 528));
namespace\__store24($l1 + 4104, (namespace\__loadI64($l7 + 536)), $l9, $l27);
B3176:
$l27 = ($l27 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
$t807 = namespace\__loadI32($l22);
$l1 = ($l27 + 248) & 0xFFFFFFFF;
$t808 = namespace\__loadI64($l1);
$l27 = ($l27 + 256) & 0xFFFFFFFF;
$t809 = namespace\__loadI64($l27);
F330::run($t807, $t808, $t809);
namespace\__storeI64($l27, (namespace\__loadI64($l7 + 7848)));
namespace\__storeI64($l1, (namespace\__loadI64($l7 + 7840)));
namespace\__storeI64($l22, (namespace\__loadI64($l7 + 7832)));
B3155:
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 7856) & 0xFFFFFFFF, 104);
goto B66;
B3154:
namespace\f48(569605648, 1604);
namespace\__trap();
B2437:
if (($l27)) { goto B3218; }
if ((($l13 < 14))) { goto B3222; }
$t815 = namespace\__loadI64($l2 + 32);
if ((!namespace\__ltu64(((($l13 + 4294967282) & 0xFFFFFFFF)), $t815))) { goto B3222; }
$l37 = (F1293::run(0.0, $l4, $l37, 1));
goto B3221;
B3222:
$l37 = (($l4 > $l37)) ? ((($l4 - $l37) * (0.5)) + (0.0)) : (0.0);
B3221:
if ((($l14 > $l37))) { goto B3234; }
if ((($l37 != $l37))) { goto B3234; }
if ((($l14 == $l37))) { goto B3239; }
$l14 = $l37;
goto B3234;
B3239:
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l37))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
B3234:
$l27 = 1;
$t821 = namespace\__loadF64($l7 + 16160);
$l26 = (F127::run($l2, ($l1 + 2776) & 0xFFFFFFFF, $l13, ($l7 + 11344) & 0xFFFFFFFF, $l15, ($l7 + 16124) & 0xFFFFFFFF, $l14, $l16 + ($t821 + $l36), $l17, 0.0, 1, $l19, $l18, 0));
if ((($l21 < 1))) { goto B3216; }
goto B3217;
B3218:
$l27 = 0;
$l26 = 0;
if ((($l21 < 1))) { goto B3216; }
B3217:
namespace\f64(($l7 + 11344) & 0xFFFFFFFF);
B3216:
F2445::run($l0, $l1, $l3, $l22, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 11312) & 0xFFFFFFFF, ($l7 + 16160) & 0xFFFFFFFF, $l4, $l5, $l26, $l27, $l6);
B66:
$__bloodpdfEngineG0 = ($l7 + 16320) & 0xFFFFFFFF;
}
}
