<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1229 {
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
$l33 = 0.0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0;
$l7 = ($__bloodpdfEngineG0 - 16320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ($l1 + 1472) & 0xFFFFFFFF;
F869::run(($l7 + 496) & 0xFFFFFFFF, $l8, $l3);
$l9 = (namespace\__loadI64($l7 + 512));
namespace\__storeI64($l7 + 16240, $l9);
namespace\__storeI64($l7 + 16232, (namespace\__loadI64($l7 + 504)));
namespace\__storeI64($l7 + 16224, (namespace\__loadI64($l7 + 496)));
$l10 = 0;
$t3 = namespace\__loadI64($l1 + 1424);
$l11 = $l3;
if ((!(($l11 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B57; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B57:
$t7 = namespace\__loadI64($l1 + 264);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B84; }
$l12 = ((namespace\__loadI32($l1 + 256)) + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F143::run(($l7 + 16192) & 0xFFFFFFFF, $l12, $l4);
F144::run(($l7 + 16160) & 0xFFFFFFFF, $l12);
F568::run(($l7 + 16128) & 0xFFFFFFFF, $l12, $l4);
$t10 = namespace\__loadI32($l12 + 1952);
$t11 = namespace\__loadI64((($l12 + 1960) & 0xFFFFFFFF));
$t12 = namespace\__loadI3216U($l12 + 3012);
$t13 = namespace\__loadI328U($l12 + 3049);
$t14 = namespace\__loadF64($l12 + 2960);
$l13 = (F1172::run($l2, $t10, $t11, $t12, $t13, $t14));
$l14 = (namespace\__loadF64($l12 + 2808));
$l15 = (($l14 > (0.0))) ? $l14 : (10.0);
$l16 = (F117::run($l2, $l13, $l15));
$l17 = (F118::run($l2, $l13, $l15));
$l18 = (namespace\__loadI328U($l12 + 3103));
$l19 = (namespace\__loadI328U($l12 + 3102));
$l20 = 1;
if (((F979::run($l8, $l3, 1239192)) & 1)) { goto B117; }
$l21 = (namespace\__loadI64($l1 + 1624));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B83; }
$l22 = (namespace\__loadI32($l1 + 1616));
$l23 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l24 = $l23;
$l23 = (namespace\__loadI32((($l22 + ((($l24 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l23 === 4294967295))) { goto B128; }
if (((((F548::run($l8, $l23, 1239000)) & 1) === 0))) { goto B136; }
if (((((F979::run($l8, $l23, 1239192)) & 1) === 0))) { goto B136; }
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
if (((((F548::run($l8, $l27, 1246008)) & 1) === 0))) { continue 1; }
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
$l23 = 4293616421;
goto B115;
B117:
$l28 = 4278190080;
namespace\__storeI32($l7 + 1828, 4278190080);
$l25 = 1299609206;
$l23 = 4290290580;
$l27 = ($l12 + 3028) & 0xFFFFFFFF;
if (((((F105::run($l27, ($l7 + 1828) & 0xFFFFFFFF)) & 1) === 0))) { goto B114; }
$l29 = 84;
$l30 = 21504;
$l24 = 5505024;
goto B112;
B116:
$l23 = (namespace\__loadI32($l12 + 3015));
B115:
$l24 = (namespace\__loadI32($l12 + 3028));
$l28 = $l24 & 4278190080;
$l25 = 4285953654;
$l20 = 0;
goto B113;
B114:
$l24 = (namespace\__loadI32($l27));
$l28 = $l24 & 4278190080;
B113:
$l30 = $l24;
$l29 = $l24;
B112:
$l26 = 255;
$l31 = (($l29 & 255) | (($l30 & 65280) | ($l24 & 16711680))) | $l28;
namespace\__storeI32($l7 + 16124, $l31);
if ((($l20 === 0))) { goto B219; }
$l32 = 1299609206;
$l27 = 4290290580;
goto B218;
B219:
$l32 = 4285953654;
if (((namespace\__loadI328U($l12 + 3014)))) { goto B227; }
$l27 = 4294931712;
goto B218;
B227:
$l26 = 255;
$l27 = (namespace\__loadI32($l12 + 3015));
if (((((int)(((((((float)($l27 & 255)) * (0.2126)) + (((float)(($l27 >> (8 & 31)) & 255)) * (0.7152))) + (((float)(($l27 >> (16 & 31)) & 255)) * (0.0722))) > (180.0)))) === 0))) { goto B218; }
$l26 = 0;
B218:
$l33 = (F1342::run($l2, $l13, $l15));
$l22 = (namespace\f63(1238808, ($l7 + 16224) & 0xFFFFFFFF));
if ((($l9 < 1))) { goto B245; }
namespace\f64(($l7 + 16224) & 0xFFFFFFFF);
B245:
$t57 = $l22;
if ($t57 === 0) { goto B254; } elseif ($t57 === 1) { goto B253; } elseif ($t57 === 2) { goto B252; } elseif ($t57 === 3) { goto B251; } else { goto B250; }
B254:
F726::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1246512);
if (((namespace\__loadI328U($l7 + 520)))) { goto B68; }
$l21 = 0;
$l9 = 4;
$l22 = 0;
$l34 = 1050532;
goto B67;
B253:
$l27 = (F1365::run($l8, $l3, 1239144, 20));
$l22 = (F1365::run($l8, $l3, 1239264, 2));
$l35 = (F1173::run($l2, $l13, $l12));
$l14 = (namespace\__loadF64($l7 + 16192));
$l36 = (namespace\__loadF64($l7 + 16208));
$l17 = (namespace\__loadF64($l7 + 16200));
$l33 = (namespace\__loadF64($l7 + 16216));
$t67 = namespace\__loadF64($l12 + 2824);
$t68 = namespace\__loadI328U($l12 + 3102);
$t69 = namespace\__loadI328U($l12 + 3103);
$l37 = (F1183::run($l2, $l13, 1244304, $l15, $t67, $t68, $t69));
$l38 = (float)$l22;
$l39 = (($l36 > (0.0))) ? $l36 : (1.5);
$l40 = (($l14 > (0.0))) ? $l14 : (1.5);
$t71 = namespace\__loadF64($l7 + 16168);
$t72 = namespace\__loadF64($l7 + 16184);
$l41 = (($l17 > (0.0))) ? $l17 : (1.5);
$l42 = (($l33 > (0.0))) ? $l33 : (1.5);
$l14 = $l37 * (1.3333333333333333);
$l36 = $t71 + ($t72 + ($l41 + ($l42 + ((((\floor((((($l14 > (1.0))) ? $l14 : (($l15 * (1.3333333333333333)) * (0.6))) + (0.5)))) * ((float)$l27)) + (15.0)) * (0.75)))));
if ((($l36 < $l4))) { goto B76; }
if ((($l4 != $l4))) { goto B76; }
$l14 = $l4;
if ((($l36 != $l4))) { goto B75; }
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l36))[1]))))[1];
goto B75;
B252:
$l43 = (F979::run($l8, $l3, 1244280));
$l44 = (F1365::run($l8, $l3, 1244472, 0));
namespace\__zero24($l7 + 4392);
namespace\__storeI64($l7 + 4372, 0);
namespace\__storeI32($l7 + 4368, 1097744);
namespace\__storeI64($l7 + 4380, 0);
namespace\__storeI32($l7 + 4388, 0);
namespace\__storeI64($l7 + 4348, 0);
namespace\__storeI32($l7 + 4344, 1097744);
namespace\__storeI64($l7 + 4356, 0);
namespace\__storeI32($l7 + 4364, 0);
$l27 = 4294967295;
$l21 = (namespace\__loadI64($l1 + 1624));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B322; }
$l27 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 1616)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B322:
goto B71;
B251:
$l14 = (F2439::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 20.0, 120.0));
$l4 = (F2439::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 4.5, 12.0));
F2221::run(($l7 + 480) & 0xFFFFFFFF, $l8, $l3, 1239288);
$l11 = (namespace\__loadI64($l7 + 488));
$l9 = (namespace\__loadI64($l7 + 480));
F2221::run(($l7 + 464) & 0xFFFFFFFF, $l8, $l3, 1239312);
$l21 = (namespace\__loadI64($l7 + 464));
$l15 = 0.0;
$l36 = (($l4 < (4.5))) ? $l4 : (4.5);
$l35 = ($l4 - $l36) * (0.5);
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B346; }
$l15 = $l35;
if ((($l35 != (0.0)))) { goto B346; }
$l15 = 0.0;
B346:
$l45 = (namespace\__loadI64($l7 + 472));
namespace\__storeF64($l7 + 2552, $l36);
namespace\__storeF64($l7 + 2544, $l14);
namespace\__storeF64($l7 + 2536, $l15);
namespace\__storeI64($l7 + 2528, 0);
namespace\__storeI64($l7 + 2504, 0);
namespace\__storeI64($l7 + 2512, 0);
namespace\__storeI64($l7 + 2520, 0);
$l17 = $l36 * (0.5);
F1396::run(($l7 + 2504) & 0xFFFFFFFF, 0.0, $l15, $l14, $l36, $l17, 4293914607);
if ((($l21 === 1))) { goto B73; }
goto B74;
B250:
$l15 = (F2439::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 20.0, 100.0));
$l4 = (F2439::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 4.5, 12.0));
F2221::run(($l7 + 104) & 0xFFFFFFFF, $l8, $l3, 1238832);
$l14 = (namespace\__loadF64($l7 + 112));
$l21 = (namespace\__loadI64($l7 + 104));
F2221::run(($l7 + 88) & 0xFFFFFFFF, $l8, $l3, 1239288);
$l36 = (namespace\__loadF64($l7 + 96));
$l9 = (namespace\__loadI64($l7 + 88));
F2221::run(($l7 + 72) & 0xFFFFFFFF, $l8, $l3, 1239312);
$l37 = 0.0;
$l14 = (($l21 === 0)) ? (0.0) : $l14;
$t97 = namespace\__loadF64($l7 + 80);
$l5 = (((namespace\__loadI64($l7 + 72)) === 0)) ? $l14 : $t97;
$l35 = $l14;
$l36 = (($l9 === 0)) ? (1.0) : $l36;
if ((($l14 > $l36))) { goto B392; }
$l35 = $l14;
if ((($l36 != $l36))) { goto B392; }
$l35 = $l36;
if ((($l14 != $l36))) { goto B392; }
$l35 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l36))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
B392:
$l5 = (namespace\f374($l5, $l14, $l35));
if (((((int)(($l36 > $l14))) === 0))) { goto B406; }
$l37 = (namespace\f374(namespace\__fdiv(($l5 - $l14), ($l36 - $l14)), 0.0, 1.0));
B406:
F2221::run(($l7 + 56) & 0xFFFFFFFF, $l8, $l3, 1239240);
$t105 = namespace\__loadF64($l7 + 64);
$l35 = (namespace\f374((((namespace\__loadI64($l7 + 56)) === 0)) ? $l14 : $t105, $l14, $l36));
F2221::run(($l7 + 40) & 0xFFFFFFFF, $l8, $l3, 1238952);
$t108 = namespace\__loadF64($l7 + 48);
$l17 = (namespace\f374((((namespace\__loadI64($l7 + 40)) === 0)) ? $l36 : $t108, $l35, $l36));
F2221::run(($l7 + 24) & 0xFFFFFFFF, $l8, $l3, 1238928);
$t111 = namespace\__loadF64($l7 + 32);
$l14 = (namespace\f374((((namespace\__loadI64($l7 + 24)) === 0)) ? (($l14 + $l36) * (0.5)) : $t111, $l14, $l36));
if (((((int)(($l14 < $l35))) === 0))) { goto B423; }
if ((($l5 <= $l35))) { goto B78; }
if (((((int)(($l5 <= $l17))) === 0))) { goto B80; }
goto B79;
B423:
if ((($l14 > $l17))) { goto B81; }
$l22 = (($l5 >= $l35)) ? ((($l5 <= $l17)) ? 4279270416 : 4278237695) : 4278237695;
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
if ((($l5 >= $l35))) { goto B79; }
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
$l36 = (($l4 < (4.5))) ? $l4 : (4.5);
$l35 = ($l4 - $l36) * (0.5);
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B465; }
$l14 = $l35;
if ((($l35 != (0.0)))) { goto B465; }
$l14 = 0.0;
B465:
namespace\__storeF64($l7 + 2496, $l36);
namespace\__storeF64($l7 + 2488, $l15);
namespace\__storeF64($l7 + 2480, $l14);
namespace\__storeI64($l7 + 2472, 0);
namespace\__storeI64($l7 + 2448, 0);
namespace\__storeI64($l7 + 2456, 0);
namespace\__storeI64($l7 + 2464, 0);
F2390::run(($l7 + 2448) & 0xFFFFFFFF);
F2391::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 2472) & 0xFFFFFFFF, 0.0);
F2391::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 2472) & 0xFFFFFFFF, $l36 * (0.5));
namespace\__storeI64($l7 + 528, 4607182418800017408);
namespace\__storeI328($l7 + 520, 5);
F918::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 520) & 0xFFFFFFFF);
F1396::run(($l7 + 2448) & 0xFFFFFFFF, 0.0, $l14, $l15, $l36, 0.0, 4293914607);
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
$l35 = $l36 + $l14;
namespace\__storeF64((($l27 + 184) & 0xFFFFFFFF), $l35);
namespace\__storeI64((($l27 + 176) & 0xFFFFFFFF), 0);
namespace\__storeI328((($l27 + 168) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l27 + 128) & 0xFFFFFFFF), $l35);
namespace\__storeF64((($l27 + 120) & 0xFFFFFFFF), $l15);
namespace\__storeI328((($l27 + 112) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l27 + 72) & 0xFFFFFFFF), $l14);
namespace\__storeF64((($l27 + 64) & 0xFFFFFFFF), $l15);
namespace\__storeI328((($l27 + 56) & 0xFFFFFFFF), 1);
namespace\__storeI64($l7 + 2360, 5);
namespace\__storeI32($l7 + 2356, 0);
namespace\__storeI64($l7 + 2368, $l21);
namespace\__storeI32($l7 + 2352, $l27);
$l35 = $l15 + (-1.5);
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B530; }
$l17 = $l35;
if ((($l35 != (0.0)))) { goto B530; }
$l17 = 0.0;
B530:
$l5 = $l14 + (0.75);
$l33 = 0.0;
$l16 = 0.0;
$l14 = $l36 + (-1.5);
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B542; }
$l16 = $l14;
if ((($l14 != (0.0)))) { goto B542; }
$l16 = 0.0;
B542:
F1768::run($l26, 0.75, $l5, $l17, $l16);
F1397::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 1832) & 0xFFFFFFFF);
namespace\__storeI328($l7 + 520, 6);
F918::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 520) & 0xFFFFFFFF);
F2392::run(($l7 + 2448) & 0xFFFFFFFF);
$l36 = ($l15 * (1.3333333333333333)) + (-2.0);
if (((((int)(($l36 >= (0.0)))) === 0))) { goto B556; }
$l33 = $l36;
if ((($l36 != (0.0)))) { goto B556; }
$l33 = 0.0;
B556:
$l17 = \floor((($l37 * $l33) + (0.25)));
$l36 = 1.0;
if ((($l14 < (1.0)))) { goto B567; }
$l36 = $l14;
if ((($l14 != (1.0)))) { goto B567; }
$l36 = 1.0;
B567:
$l17 = $l17 * (0.75);
$l14 = 0.0;
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B577; }
$l14 = $l35;
if ((($l35 != (0.0)))) { goto B577; }
$l14 = 0.0;
B577:
namespace\__storeF64($l7 + 1216, $l14);
namespace\__storeF64($l7 + 1208, $l5);
namespace\__storeI64($l7 + 1200, 4604930618986332160);
namespace\__storeF64($l7 + 1224, $l36);
F2389::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 1200) & 0xFFFFFFFF, $l36 * (0.5), $l17, $l22);
F1116::run($l0, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, $l15, $l4, ($l7 + 2448) & 0xFFFFFFFF, $l6);
goto B66;
B76:
$l14 = $l36;
B75:
$l33 = (F2439::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 30.0, $l14));
$t135 = namespace\__loadF64($l7 + 16160);
$t136 = namespace\__loadF64($l7 + 16176);
$l37 = (F2439::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 16.0, (((($l35 * $l38) + $l40) + $l39) + $t135) + $t136));
$l34 = (F2440::run($l12, $l20));
if (((($l34 & 1) === 0))) { goto B70; }
F2441::run(($l7 + 7816) & 0xFFFFFFFF, $l1, $l10, 1);
goto B69;
B74:
$l35 = $l36;
$l5 = (\floor(((($l14 * (1.3333333333333333)) * (0.2)) + (0.5)))) * (0.75);
if ((($l36 > $l5))) { goto B609; }
$l35 = $l36;
if ((($l5 != $l5))) { goto B609; }
if ((($l36 == $l5))) { goto B616; }
$l35 = $l5;
goto B609;
B616:
$l35 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) & (\unpack('q', \pack('e', $l36))[1]))))[1];
B609:
if ((($l35 < $l14))) { goto B625; }
if ((($l14 != $l14))) { goto B625; }
$l5 = $l14;
if ((($l35 != $l14))) { goto B624; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l35))[1]))))[1];
goto B624;
B625:
$l5 = $l35;
B624:
F1396::run(($l7 + 2504) & 0xFFFFFFFF, 0.0, $l15, $l5, $l36, $l17, $l27);
goto B72;
B73:
$l5 = 0.001;
$l35 = (($l9 === 0)) ? (1.0) : (\unpack('e', \pack('q', $l11))[1]);
if ((($l35 < (0.001)))) { goto B642; }
if ((($l35 != $l35))) { goto B642; }
$l5 = $l35;
if ((($l35 != (0.001)))) { goto B642; }
$l5 = 0.001;
B642:
$t149 = namespace\f374(namespace\__fdiv((\unpack('e', \pack('q', $l45))[1]), $l5), 0.0, 1.0);
F2389::run(($l7 + 2504) & 0xFFFFFFFF, ($l7 + 2528) & 0xFFFFFFFF, $l17, (\floor(((($l14 * (1.3333333333333333)) * $t149) + (1.0E-9)))) * (0.75), $l27);
B72:
$l33 = 1.0;
$l35 = 1.0;
$l5 = $l14 + (-0.75);
if ((($l5 < (1.0)))) { goto B658; }
$l35 = 1.0;
if ((($l5 != $l5))) { goto B658; }
$l35 = $l5;
if ((($l5 != (1.0)))) { goto B658; }
$l35 = 1.0;
B658:
$l36 = $l36 + (-0.75);
if ((($l36 < (1.0)))) { goto B670; }
$l33 = $l36;
if ((($l36 != (1.0)))) { goto B670; }
$l33 = 1.0;
B670:
$l15 = $l15 + (0.375);
$l36 = 0.0;
$l5 = $l17 + (-0.375);
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B681; }
$l36 = $l5;
if ((($l5 != (0.0)))) { goto B681; }
$l36 = 0.0;
B681:
F2442::run(($l7 + 2504) & 0xFFFFFFFF, 0.375, $l15, $l35, $l33, $l36, 2155247222);
F1116::run($l0, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, $l14, $l4, ($l7 + 2504) & 0xFFFFFFFF, $l6);
goto B66;
B71:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 4294967295))) { goto B702; }
$l9 = $l27;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B699; }
$t159 = namespace\__loadI32($l1 + 1616);
$l25 = (($l27 * 28) & 0xFFFFFFFF);
if ((((namespace\__loadI328U((((($t159 + $l25) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) !== 1))) { goto B696; }
if (((F548::run($l8, $l27, 1248144)) & 1)) { goto B713; }
if (((((F548::run($l8, $l27, 1248864)) & 1) === 0))) { goto B696; }
B713:
$l23 = (F548::run($l8, $l27, 1248864)) & 1;
if (($l23)) { goto B721; }
$l26 = $l27;
goto B701;
B721:
F726::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l27, 1246680);
if ((((namespace\__loadI328U($l7 + 520)) === 1))) { goto B731; }
$l21 = 0;
$l22 = 0;
$l26 = 1097744;
$l11 = 0;
goto B730;
B731:
$l11 = (namespace\__loadI64($l7 + 544));
$l21 = (namespace\__loadI64($l7 + 536));
$l22 = (namespace\__loadI32($l7 + 532));
$l26 = (namespace\__loadI32($l7 + 528));
B730:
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
if ((((namespace\__loadI64($l7 + 1528)) < 1))) { goto B763; }
namespace\f64(($l7 + 1512) & 0xFFFFFFFF);
B763:
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l11) === 0))) { goto B770; }
$l22 = (F68::run(($l7 + 4392) & 0xFFFFFFFF, 32, 1139211297));
namespace\__storeI328($l22 + 26, 0);
namespace\__storeI3216($l22 + 24, 256);
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l7 + 4336)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l7 + 4328)));
namespace\__storeI64($l22, (namespace\__loadI64($l7 + 4320)));
goto B769;
B770:
if ((($l21 < 1))) { goto B769; }
namespace\f64(($l7 + 4320) & 0xFFFFFFFF);
B769:
$l26 = 4294967295;
$t185 = namespace\__loadI64($l1 + 1624);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t185 ^ \PHP_INT_MIN)))) { goto B701; }
$l34 = 4;
$l22 = 0;
goto B700;
B702:
if ((($l43 ^ 4294967295) & ((int)(($l44 < 2))))) { goto B797; }
if ((((namespace\__loadI64($l7 + 4360)) < 1))) { goto B800; }
namespace\f64(($l7 + 4344) & 0xFFFFFFFF);
B800:
if ((((namespace\__loadI64($l7 + 4384)) < 1))) { goto B806; }
namespace\f64(($l7 + 4368) & 0xFFFFFFFF);
B806:
$l14 = 24.0;
$t192 = namespace\__loadI32($l12 + 1952);
$t193 = namespace\__loadI64((($l12 + 1960) & 0xFFFFFFFF));
$t194 = namespace\__loadI328U($l12 + 3049);
$t195 = namespace\__loadF64($l12 + 2960);
$l34 = (F1172::run($l2, $t192, $t193, 700, $t194, $t195));
$l45 = (namespace\__loadI64($l7 + 4400));
$l21 = $l45;
$l26 = (namespace\__loadI32($l7 + 4392));
$l27 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B825; }
$t200 = namespace\__loadI328U((($l27 + 26) & 0xFFFFFFFF));
$t201 = namespace\__loadI328U((($l27 + 25) & 0xFFFFFFFF));
$t202 = namespace\__loadF64($l12 + 2824);
$t203 = namespace\__loadI328U($l12 + 3102);
$t204 = namespace\__loadI328U($l12 + 3103);
$t205 = F1183::run($l2, ($t201) ? $l34 : $l13, $l27, $l15, $t202, $t203, $t204);
$l36 = ((($t200) ? (15.0) : (1.5)) + $t205) + (1.5);
$l14 = (($l36 > $l14)) ? $l36 : $l14;
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l27 = ($l27 + 32) & 0xFFFFFFFF;
continue 1;
}
B825:
namespace\__storeI64($l7 + 4288, (namespace\__loadI64($l12 + 1464)));
namespace\__storeI64($l7 + 4280, (namespace\__loadI64($l12 + 1456)));
namespace\__storeI64($l7 + 4272, (namespace\__loadI64($l12 + 1448)));
namespace\__storeI64($l7 + 4248, (namespace\__loadI64($l12 + 1472)));
namespace\__storeI64($l7 + 4256, (namespace\__loadI64($l12 + 1480)));
namespace\__storeI64($l7 + 4264, (namespace\__loadI64($l12 + 1488)));
$l25 = (F2440::run($l12, $l20));
if (((($l25 & 1) === 0))) { goto B856; }
F2441::run(($l7 + 4232) & 0xFFFFFFFF, $l1, $l10, 0);
goto B855;
B856:
F1938::run(($l7 + 4232) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, 4294967295, $l32, 1.5, 1);
B855:
$l38 = (namespace\__loadF64($l7 + 4240));
$l10 = (namespace\__loadI32($l7 + 4232));
$l41 = (namespace\__loadF64($l7 + 16176));
$l17 = (namespace\__loadF64($l7 + 16160));
namespace\f569(($l7 + 304) & 0xFFFFFFFF, ($l7 + 4272) & 0xFFFFFFFF, $l4);
$l37 = (namespace\__loadF64($l7 + 16184));
$l46 = (namespace\__loadF64($l7 + 16168));
$l35 = $l37 + $l46;
if ((((namespace\__loadI64($l7 + 304)) !== 1))) { goto B881; }
$l40 = 24.0;
$l21 = (namespace\__loadI64($l7 + 312));
$l14 = \unpack('e', \pack('q', $l21))[1];
if ((($l14 < (24.0)))) { goto B880; }
if ((($l14 != $l14))) { goto B880; }
$l40 = $l14;
if ((($l14 != (24.0)))) { goto B880; }
$l40 = \unpack('e', \pack('q', ($l21 & 4627448617123184640)))[1];
goto B880;
B881:
$l36 = 46.5;
$l14 = $l14 + (11.25);
if ((($l14 < (46.5)))) { goto B900; }
if ((($l14 != $l14))) { goto B900; }
$l36 = $l14;
if ((($l14 != (46.5)))) { goto B900; }
$l36 = 46.5;
B900:
$l40 = $l35 + $l36;
if ((($l40 < $l4))) { goto B880; }
if ((($l4 != $l4))) { goto B880; }
if ((($l40 == $l4))) { goto B916; }
$l40 = $l4;
goto B880;
B916:
$l40 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l40))[1]))))[1];
B880:
$l23 = ($l44) ? $l44 : 4;
$l14 = $l33 + (0.75);
$l36 = $l17 + $l41;
namespace\f569(($l7 + 288) & 0xFFFFFFFF, ($l7 + 4248) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l7 + 288)) !== 1))) { goto B929; }
$l33 = $l14;
$l21 = (namespace\__loadI64($l7 + 296));
$l4 = \unpack('e', \pack('q', $l21))[1];
if ((($l14 > $l4))) { goto B928; }
$l33 = $l14;
if ((($l4 != $l4))) { goto B928; }
$l33 = $l4;
if ((($l14 != $l4))) { goto B928; }
$l33 = \unpack('e', \pack('q', ($l21 & (\unpack('q', \pack('e', $l14))[1]))))[1];
goto B928;
B929:
$l33 = ($l14 * ((float)$l23)) + $l36;
B928:
$l42 = 0.0;
$l39 = 0.0;
$l4 = $l40 - $l35;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B952; }
$l39 = $l4;
if ((($l4 != (0.0)))) { goto B952; }
$l39 = 0.0;
B952:
$l21 = $l23;
$l36 = $l33 - $l36;
if (((((int)(($l36 >= (0.0)))) === 0))) { goto B962; }
$l42 = $l36;
if ((($l36 != (0.0)))) { goto B962; }
$l42 = 0.0;
B962:
namespace\__storeI64($l7 + 4208, 0);
namespace\__storeI64($l7 + 4216, 0);
namespace\__storeI64($l7 + 4224, 0);
$l36 = (\floor(((namespace\__fdiv($l39, (0.75))) + (1.0E-6)))) * (0.75);
$l27 = ((int)((($l21 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN)))) & ((int)(($l36 > (19.25))));
$l44 = (namespace\__loadI32($l1 + 1968));
$l22 = $l25 & 1;
if ((($l22 === 0))) { goto B978; }
F2234::run(($l7 + 4208) & 0xFFFFFFFF, $l35 + $l36, $l33, 0.75, $l32);
B978:
$l4 = $l36 + (-11.25);
$l35 = ($l22) ? $l17 : (0.0);
$l5 = ($l22) ? $l37 : (0.0);
if ((($l27 === 0))) { goto B987; }
$l47 = ($l5 + $l36) + (-11.25);
F2390::run(($l7 + 4208) & 0xFFFFFFFF);
if (($l25 & 1)) { goto B993; }
$l48 = $l42 + (0.375);
goto B992;
B993:
namespace\__storeF64($l7 + 1464, $l17);
namespace\__storeF64($l7 + 1456, $l37);
$l48 = $l42 + (0.375);
namespace\__storeF64($l7 + 1480, $l48);
namespace\__storeF64($l7 + 1472, $l36 + (0.375));
F2391::run(($l7 + 4208) & 0xFFFFFFFF, ($l7 + 1456) & 0xFFFFFFFF, 1.125);
B992:
namespace\__storeF64($l7 + 1448, $l48);
namespace\__storeI64($l7 + 1440, 4622733911263281152);
namespace\__storeF64($l7 + 1432, $l35);
namespace\__storeF64($l7 + 1424, $l47);
F2391::run(($l7 + 4208) & 0xFFFFFFFF, ($l7 + 1424) & 0xFFFFFFFF, 0.0);
F2419::run(($l7 + 4208) & 0xFFFFFFFF, $l47, $l35, 11.625, $l48, 4294638330);
F2419::run(($l7 + 4208) & 0xFFFFFFFF, $l47, $l35, 0.75, $l42, 4293454056);
F1396::run(($l7 + 4208) & 0xFFFFFFFF, ($l47 + (11.25)) + (-0.75), $l35, 0.75, $l42, 0.0, 4293783021);
$l48 = 1.0;
$l49 = (namespace\__fdiv($l42, (0.75))) + (-8.0);
if ((($l49 < (1.0)))) { goto B1015; }
$l48 = $l49;
if ((($l49 != (1.0)))) { goto B1015; }
$l48 = 1.0;
B1015:
$l49 = 8.0;
$l48 = (\floor((($l48 * (namespace\__fdiv(((float)$l23), (namespace\__u64tof($l45))))) + (0.5)))) * (0.75);
if ((($l48 < (8.0)))) { goto B1025; }
if ((($l48 != $l48))) { goto B1025; }
$l49 = $l48;
if ((($l48 != (8.0)))) { goto B1025; }
$l49 = 8.0;
B1025:
F1396::run(($l7 + 4208) & 0xFFFFFFFF, $l47 + (3.0), $l35 + (2.25), 6.0, $l49, 3.0, 973078528);
F2392::run(($l7 + 4208) & 0xFFFFFFFF);
B987:
$l4 = ($l27) ? $l4 : $l36;
if (((($l25 & 1) === 0))) { goto B1040; }
F2390::run(($l7 + 4208) & 0xFFFFFFFF);
namespace\__storeF64($l7 + 1416, $l42);
namespace\__storeF64($l7 + 1408, $l36);
namespace\__storeF64($l7 + 1400, $l17);
namespace\__storeF64($l7 + 1392, $l37);
F2391::run(($l7 + 4208) & 0xFFFFFFFF, ($l7 + 1392) & 0xFFFFFFFF, 0.75);
namespace\__storeF64($l7 + 1384, $l42);
namespace\__storeF64($l7 + 1376, $l4);
namespace\__storeF64($l7 + 1368, $l17);
namespace\__storeF64($l7 + 1360, $l37);
F2391::run(($l7 + 4208) & 0xFFFFFFFF, ($l7 + 1360) & 0xFFFFFFFF, 0.0);
B1040:
$l32 = ($l1 + 1752) & 0xFFFFFFFF;
F1396::run(($l7 + 4208) & 0xFFFFFFFF, $l5 + (-0.75), $l35 + (-0.75), $l4 + (0.75), $l42 + (1.5), 0.0, 4294967295);
$l11 = ((($l45 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? $l45 : $l21;
$l21 = 0;
$l28 = (($l29 & 255) | (($l30 & 65280) | ($l24 & 16711680))) ? $l31 : ((($l28 !== 4278190080)) ? $l31 : 4279242768);
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = ((($l21 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l21))) { goto B1061; }
$l36 = $l14 * (namespace\__u64tof($l21));
$l27 = ($l26 + $l22) & 0xFFFFFFFF;
$l23 = (namespace\__loadI328U((($l27 + 26) & 0xFFFFFFFF)));
$t254 = namespace\__loadI328U((($l27 + 24) & 0xFFFFFFFF));
$l8 = (namespace\__loadI328U((($l27 + 25) & 0xFFFFFFFF)));
$l12 = ($t254 & ($l8 ^ 1)) & 1;
if ((($l12 === 0))) { goto B1073; }
F1396::run(($l7 + 4208) & 0xFFFFFFFF, $l5, $l35 + $l36, $l4, $l14, 0.0, 4291743438);
B1073:
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l22 = ($l22 + 32) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64((($l27 + 16) & 0xFFFFFFFF)));
$t258 = namespace\__loadI64((($l27 + 8) & 0xFFFFFFFF));
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t258) === 0))) { continue 1; }
break;
}
namespace\__storeI32($l7 + 4204, ($l20) ? $l31 : (($l12) ? $l28 : $l31));
$t260 = F127::run($l2, $l32, ($l8 & 1) ? $l34 : $l13, ((($l26 + $l22) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF, $l15, ($l7 + 4204) & 0xFFFFFFFF, (($l23 & 1) ? (15.0) : (1.5)) + $l37, $l16 + ($l36 + $l17), $l38, 0.0, 1, $l19, $l18, 0);
$l24 = (($l24 & 65535) + 1) & 0xFFFFFFFF;
if (((($l24 & 65535) === $l24))) { continue 1; }
break;
}
namespace\f45(569605648, 2748);
namespace\__trap();
B1061:
$t262 = namespace\__loadI64($l7 + 4408);
F498::run($l26, $l45, $t262);
if (($l25 & 1)) { goto B698; }
namespace\__zero24($l7 + 4176);
namespace\__storeI64($l7 + 4168, 0);
namespace\__storeI64($l7 + 4136, (namespace\__loadI64($l7 + 16160)));
namespace\__storeI64($l7 + 4144, (namespace\__loadI64($l7 + 16168)));
namespace\__storeI64($l7 + 4152, (namespace\__loadI64($l7 + 16176)));
namespace\__storeI64($l7 + 4160, (namespace\__loadI64($l7 + 16184)));
goto B697;
B797:
$l21 = (namespace\__loadI64($l7 + 4384));
$t269 = namespace\__loadI64($l7 + 4376);
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t269) === 0))) { goto B1121; }
$l27 = ($l7 + 4368) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l7 + 4360)) < 1))) { goto B1119; }
$l22 = ($l7 + 4344) & 0xFFFFFFFF;
goto B1120;
B1121:
$l27 = ($l7 + 4344) & 0xFFFFFFFF;
if ((($l21 < 1))) { goto B1119; }
$l22 = ($l7 + 4368) & 0xFFFFFFFF;
B1120:
namespace\f64($l22);
B1119:
$l21 = (namespace\__loadI64($l27));
$l9 = (namespace\__loadI64($l27 + 8));
namespace\__storeI64($l7 + 4024, (namespace\__loadI64($l27 + 16)));
namespace\__storeI64($l7 + 4016, $l9);
namespace\__storeI64($l7 + 4008, $l21);
$t277 = namespace\__loadF64($l12 + 2824);
$t278 = namespace\__loadI328U($l12 + 3102);
$t279 = namespace\__loadI328U($l12 + 3103);
$l35 = (F1183::run($l2, $l13, 1244616, $l15, $t277, $t278, $t279)) * (4.0);
$l21 = 0;
$t281 = namespace\__loadF64($l12 + 2824);
$t282 = namespace\__loadI328U($l12 + 3102);
$t283 = namespace\__loadI328U($l12 + 3103);
$l14 = (F1183::run($l2, $l13, ($l7 + 4008) & 0xFFFFFFFF, $l15, $t281, $t282, $t283));
$l26 = (namespace\__loadI32($l7 + 4392));
$l9 = (namespace\__loadI64($l7 + 4400));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l27 = ((($l21 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l21))) { goto B1168; }
$l22 = ($l26 + $l27) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l22 + 25) & 0xFFFFFFFF))))) { goto B1173; }
$t290 = namespace\__loadI328U((($l22 + 26) & 0xFFFFFFFF));
$t291 = namespace\__loadF64($l12 + 2824);
$t292 = namespace\__loadI328U($l12 + 3102);
$t293 = namespace\__loadI328U($l12 + 3103);
$t294 = F1183::run($l2, $l13, $l22, $l15, $t291, $t292, $t293);
$l36 = (($t290) ? $l35 : (0.0)) + $t294;
if ((($l36 > $l14))) { goto B1167; }
B1173:
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l27 = ($l27 + 32) & 0xFFFFFFFF;
continue 1;
}
B1168:
$t296 = namespace\__loadI64($l7 + 4408);
F498::run($l26, $l9, $t296);
$l46 = (namespace\__loadF64($l7 + 16192));
$l47 = (namespace\__loadF64($l7 + 16208));
namespace\f569(($l7 + 376) & 0xFFFFFFFF, ($l12 + 1448) & 0xFFFFFFFF, $l4);
$l36 = (namespace\__loadF64($l7 + 16216));
$l40 = (($l36 > (3.0))) ? $l36 : (3.0);
$l36 = (namespace\__loadF64($l7 + 16200));
$l39 = (($l36 > (12.375))) ? $l36 : (12.375);
if ((((namespace\__loadI64($l7 + 376)) === 1))) { goto B1206; }
$l36 = 23.25;
$t303 = namespace\__loadF64($l7 + 16184);
$t304 = $l39 + ($l14 + $l40);
$l14 = $t303;
$l35 = (namespace\__loadF64($l7 + 16168));
$l37 = $l14 + $l35;
$l14 = $t304 + ((($l14 == (0.0))) ? ((($l35 == (0.0))) ? (1.5) : $l37) : $l37);
if ((($l14 < (23.25)))) { goto B1211; }
if ((($l14 != $l14))) { goto B1211; }
$l36 = $l14;
if ((($l14 != (23.25)))) { goto B1211; }
$l36 = 23.25;
B1211:
$l37 = (\floor((($l36 * (1.3333333333333333)) + (0.5)))) * (0.75);
if ((($l37 < $l4))) { goto B1205; }
if ((($l4 != $l4))) { goto B1205; }
if ((($l37 == $l4))) { goto B1233; }
$l37 = $l4;
goto B1205;
B1233:
$l37 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l37))[1]))))[1];
goto B1205;
B1206:
$l37 = 30.0;
$l21 = (namespace\__loadI64($l7 + 384));
$l14 = \unpack('e', \pack('q', $l21))[1];
if ((($l14 < (30.0)))) { goto B1205; }
if ((($l14 != $l14))) { goto B1205; }
$l37 = $l14;
if ((($l14 != (30.0)))) { goto B1205; }
$l37 = \unpack('e', \pack('q', ($l21 & 4629137466983448576)))[1];
B1205:
namespace\f569(($l7 + 360) & 0xFFFFFFFF, ($l12 + 1472) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l7 + 360)) !== 1))) { goto B1257; }
$l5 = 12.0;
$l21 = (namespace\__loadI64($l7 + 368));
$l14 = \unpack('e', \pack('q', $l21))[1];
if ((($l14 < (12.0)))) { goto B1256; }
if ((($l14 != $l14))) { goto B1256; }
$l5 = $l14;
if ((($l14 != (12.0)))) { goto B1256; }
$l5 = \unpack('e', \pack('q', ($l21 & 4622945017495814144)))[1];
goto B1256;
B1257:
$l5 = 16.5;
$l14 = $l33 + (3.0);
if ((($l14 < (16.5)))) { goto B1256; }
if ((($l14 != $l14))) { goto B1256; }
$l5 = $l14;
if ((($l14 != (16.5)))) { goto B1256; }
$l5 = 16.5;
B1256:
$l34 = (F2440::run($l12, $l20));
if (((($l34 & 1) === 0))) { goto B1287; }
F2441::run(($l7 + 3992) & 0xFFFFFFFF, $l1, $l10, 1);
goto B1286;
B1287:
F1938::run(($l7 + 3992) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, 4294967295, $l32, 1.5, 1);
B1286:
$l33 = 0.0;
$l42 = 0.0;
$l41 = (namespace\__loadF64($l7 + 16184));
$l48 = (namespace\__loadF64($l7 + 16168));
$l14 = ($l37 - $l41) - $l48;
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B1299; }
$l42 = $l14;
if ((($l14 != (0.0)))) { goto B1299; }
$l42 = 0.0;
B1299:
$l38 = (namespace\__loadF64($l7 + 16160));
$l49 = (namespace\__loadF64($l7 + 16176));
$l14 = ($l5 - $l38) - $l49;
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B1312; }
$l33 = $l14;
if ((($l14 != (0.0)))) { goto B1312; }
$l33 = 0.0;
B1312:
$l23 = (namespace\__loadI32($l7 + 3992));
$l21 = (namespace\__loadI64($l7 + 4024));
$t337 = namespace\__loadI64($l7 + 4016);
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t337) === 0))) { goto B1330; }
$t339 = namespace\__loadF64($l7 + 4000);
F1313::run(($l7 + 3680) & 0xFFFFFFFF, $l2, $l13, ($l7 + 4008) & 0xFFFFFFFF, $l15, ($l7 + 16124) & 0xFFFFFFFF, $l40 + $l41, (($l17 + ($l16 + $l33)) * (0.5)) + $l38, $t339, 0.0, $l19, $l18);
if ((((namespace\__loadI64($l7 + 4024)) < 1))) { goto B1338; }
namespace\f64(($l7 + 4008) & 0xFFFFFFFF);
B1338:
$l36 = 8.0;
$l14 = ($l42 - $l40) + (-11.0);
if ((($l14 < (8.0)))) { goto B1345; }
if ((($l14 != $l14))) { goto B1345; }
$l36 = $l14;
if ((($l14 != (8.0)))) { goto B1345; }
$l36 = 8.0;
B1345:
$l14 = (namespace\__loadF64($l7 + 3936));
if ((($l14 > ($l36 + (0.5))))) { goto B1329; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 3368) & 0xFFFFFFFF, ($l7 + 3680) & 0xFFFFFFFF, 312);
goto B1328;
B1330:
$l22 = 0;
$l26 = 0;
if ((($l21 < 1))) { goto B1327; }
namespace\f64(($l7 + 4008) & 0xFFFFFFFF);
$l26 = 0;
$l22 = 0;
goto B1327;
B1329:
if (((((int)(($l14 <= ($l36 + (0.01))))) === 0))) { goto B1372; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 3368) & 0xFFFFFFFF, ($l7 + 3680) & 0xFFFFFFFF, 312);
goto B1328;
B1372:
$l22 = (namespace\__loadI32($l7 + 3960));
$l27 = (F1289::run($l2, $l22));
namespace\__store24($l7 + 520, 0, 3, $l27);
$l4 = (namespace\__loadF64($l7 + 3912));
$l15 = (namespace\__loadF64($l7 + 3920));
$l35 = (F1183::run($l2, $l22, ($l7 + 520) & 0xFFFFFFFF, $l4, $l15, $l19, $l18));
if ((($l35 >= $l36))) { goto B1387; }
if (((namespace\__loadI328U($l7 + 3978)) & 1)) { goto B1387; }
F1030::run(($l7 + 16296) & 0xFFFFFFFF, ($l7 + 3800) & 0xFFFFFFFF);
namespace\__zero24($l7 + 16272);
$l14 = 0.0;
$l26 = ((int)(($l15 == (0.0)))) & ((int)((($l19 & 255) !== 1)));
$l21 = (namespace\__loadI64($l7 + 16304));
$l8 = (namespace\__loadI32($l7 + 16296));
$l27 = $l8;
goto B1386;
B1387:
$t359 = namespace\__loadF64($l7 + 3896);
$t360 = namespace\__loadF64($l7 + 3904);
F1313::run(($l7 + 3368) & 0xFFFFFFFF, $l2, $l22, ($l7 + 520) & 0xFFFFFFFF, $l4, ($l7 + 3973) & 0xFFFFFFFF, $t359, $t360, $l15, 0.0, $l19, $l18);
if ((((namespace\__loadI64($l7 + 536)) < 1))) { goto B1415; }
namespace\f64(($l7 + 520) & 0xFFFFFFFF);
B1415:
F126::run(($l7 + 3680) & 0xFFFFFFFF);
goto B1328;
B1386:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B1426; }
$t364 = namespace\__loadI32($l27);
$t365 = F1305::run($l2, $l22, $t364, $l4, $l26, $l18);
$l14 = $l14 + ($t365 + $l15);
if (((($l35 + $l14) > $l36))) { goto B1431; }
$t367 = namespace\__loadI32($l27);
namespace\f134(($l7 + 16272) & 0xFFFFFFFF, $t367);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l27 = ($l27 + 4) & 0xFFFFFFFF;
continue 1;
B1431:
break;
}
if (((((int)(((namespace\__loadI64($l7 + 16312)) === 0))) === 0))) { goto B1425; }
goto B1424;
B1426:
if ((((namespace\__loadI64($l7 + 16312)) === 0))) { goto B1424; }
B1425:
namespace\f85($l8);
B1424:
$l27 = (namespace\__loadI32($l7 + 16272));
$t373 = namespace\__loadI64($l7 + 16280);
F1032::run(($l7 + 336) & 0xFFFFFFFF, $l27, $t373);
namespace\__storeI32($l7 + 16252, 0);
namespace\__storeI64($l7 + 16264, (namespace\__loadI64($l7 + 352)));
namespace\__storeI64($l7 + 16256, (namespace\__loadI64($l7 + 344)));
namespace\__storeI32($l7 + 16248, (namespace\__loadI32($l7 + 336)));
if ((((namespace\__loadI64($l7 + 16288)) === 0))) { goto B1467; }
namespace\f85($l27);
B1467:
$t379 = namespace\__loadI32($l7 + 520);
$l21 = (namespace\__loadI64($l7 + 536));
$l27 = (int)(($l21 < -6917529027641081856));
$t381 = namespace\__loadI64($l7 + 528);
F92::run(($l7 + 16248) & 0xFFFFFFFF, ($l27) ? (($l7 + 520) & 0xFFFFFFFF) : $t379, ($l27) ? (((($l21 >> 56) & 255)) & 31) : $t381, 2100440179);
if ((((namespace\__loadI64($l7 + 536)) < 1))) { goto B1479; }
namespace\f64(($l7 + 520) & 0xFFFFFFFF);
B1479:
$t384 = namespace\__loadF64($l7 + 3896);
$t385 = namespace\__loadF64($l7 + 3904);
$t386 = namespace\__loadF64($l7 + 3928);
F1313::run(($l7 + 3368) & 0xFFFFFFFF, $l2, $l22, ($l7 + 16248) & 0xFFFFFFFF, $l4, ($l7 + 3973) & 0xFFFFFFFF, $t384, $t385, $l15, $t386, $l19, $l18);
if ((((namespace\__loadI64($l7 + 16264)) < 1))) { goto B1489; }
namespace\f64(($l7 + 16248) & 0xFFFFFFFF);
B1489:
F126::run(($l7 + 3680) & 0xFFFFFFFF);
B1328:
$l26 = (F125::run(($l1 + 1752) & 0xFFFFFFFF, ($l7 + 3368) & 0xFFFFFFFF));
F126::run(($l7 + 3368) & 0xFFFFFFFF);
$l22 = 1;
B1327:
namespace\__zero24($l7 + 3344);
$l27 = $l34 & 1;
if ((($l27 === 0))) { goto B1505; }
F2234::run(($l7 + 3344) & 0xFFFFFFFF, $l37, $l5, 0.001, 3212211830);
B1505:
$l8 = (int)(($l47 > (0.0)));
$l12 = (int)(($l46 > (0.0)));
$l4 = ($l27) ? $l38 : (0.0);
$l35 = ($l27) ? $l41 : (0.0);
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
$l36 = $l42 + (-6.0);
if ((($l36 < (4.0)))) { goto B1529; }
$l14 = $l36;
if ((($l36 != (4.0)))) { goto B1529; }
$l14 = 4.0;
B1529:
$l36 = ($l8) ? $l47 : (1.5);
$l15 = ($l12) ? $l46 : (1.5);
namespace\f75(($l7 + 320) & 0xFFFFFFFF, 0, 2, 0, 56, 1139211297);
$l21 = (namespace\__loadI64($l7 + 328));
$l27 = (namespace\__loadI32($l7 + 320));
$l14 = $l35 + $l14;
namespace\__storeF64($l27 + 8, $l14 + (-3.0));
namespace\__storeI328($l27, 0);
$l4 = ($l33 * (0.5)) + $l4;
$l35 = $l4 + (-1.5);
namespace\__storeF64((($l27 + 128) & 0xFFFFFFFF), $l35);
namespace\__storeF64((($l27 + 120) & 0xFFFFFFFF), $l14 + (3.0));
namespace\__storeI328((($l27 + 112) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l27 + 72) & 0xFFFFFFFF), $l4 + (1.5));
namespace\__storeF64((($l27 + 64) & 0xFFFFFFFF), $l14);
namespace\__storeI328((($l27 + 56) & 0xFFFFFFFF), 1);
namespace\__storeF64($l27 + 16, $l35);
namespace\__storeI32($l7 + 3334, 4278190080);
namespace\__storeI328($l7 + 3333, 1);
namespace\__storeI64($l7 + 3256, 3);
namespace\__storeI32($l7 + 3252, 0);
namespace\__storeI3216($l7 + 3339, 0);
namespace\__storeI64($l7 + 3296, 4609434218613702656);
namespace\__storeI64($l7 + 3264, $l21);
namespace\__storeI32($l7 + 3248, $l27);
F1397::run(($l7 + 3344) & 0xFFFFFFFF, ($l7 + 2728) & 0xFFFFFFFF);
if (((($l34 & 1) === 0))) { goto B1567; }
namespace\__zero24($l7 + 2672);
namespace\__storeI64($l7 + 2664, 0);
$l40 = $l40 + $l41;
$l36 = $l36 + $l49;
$l39 = $l39 + $l48;
$l15 = $l15 + $l38;
goto B1566;
B1567:
namespace\__storeI64($l7 + 2688, (namespace\__loadI64($l7 + 16184)));
namespace\__storeI64($l7 + 2680, (namespace\__loadI64($l7 + 16176)));
namespace\__storeI64($l7 + 2672, (namespace\__loadI64($l7 + 16168)));
namespace\__storeI64($l7 + 2664, (namespace\__loadI64($l7 + 16160)));
B1566:
namespace\__storeF64($l7 + 2720, $l40);
namespace\__storeF64($l7 + 2712, $l36);
namespace\__storeF64($l7 + 2704, $l39);
namespace\__storeF64($l7 + 2696, $l15);
F2443::run(($l7 + 2560) & 0xFFFFFFFF, $l1, $l3, $l23, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 2696) & 0xFFFFFFFF, ($l7 + 2664) & 0xFFFFFFFF, $l37, $l5, $l26, $l22, $l6);
if (((($l34 & 1) === 0))) { goto B1595; }
namespace\__storeI64($l7 + 1272, 0);
namespace\__storeI64($l7 + 1264, 0);
namespace\__storeF64($l7 + 1280, $l37);
$l27 = ($l7 + 1264) & 0xFFFFFFFF;
goto B1594;
B1595:
namespace\__storeF64($l7 + 1248, $l42);
namespace\__storeF64($l7 + 1240, $l38);
namespace\__storeF64($l7 + 1232, $l41);
$l27 = ($l7 + 1232) & 0xFFFFFFFF;
$l5 = $l33;
B1594:
namespace\__storeF64($l27 + 24, $l5);
$l22 = ($l1 + 3080) & 0xFFFFFFFF;
F147::run(($l7 + 2560) & 0xFFFFFFFF, $l27, ($l1 + 2000) & 0xFFFFFFFF, $l22);
$l21 = (F148::run(($l7 + 2560) & 0xFFFFFFFF, $l22));
$l9 = (namespace\__loadI64($l1 + 3088));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B1613; }
$l27 = (namespace\__loadI32($l1 + 3080));
if ((((namespace\__loadI64($l1 + 3096)) !== 0))) { goto B1622; }
namespace\__store24($l7 + 520, 0, $l9, $l27);
namespace\f149(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$l27 = (namespace\__loadI32($l7 + 520));
$l9 = (namespace\__loadI64($l7 + 528));
namespace\__store24($l1 + 3080, (namespace\__loadI64($l7 + 536)), $l9, $l27);
B1622:
$l27 = ($l27 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
$t410 = namespace\__loadI32($l22);
$l1 = ($l27 + 248) & 0xFFFFFFFF;
$t411 = namespace\__loadI64($l1);
$l27 = ($l27 + 256) & 0xFFFFFFFF;
$t412 = namespace\__loadI64($l27);
F351::run($t410, $t411, $t412);
namespace\__storeI64($l27, (namespace\__loadI64($l7 + 3360)));
namespace\__storeI64($l1, (namespace\__loadI64($l7 + 3352)));
namespace\__storeI64($l22, (namespace\__loadI64($l7 + 3344)));
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 2560) & 0xFFFFFFFF, 104);
goto B66;
B1613:
namespace\f48(569605648, 3281);
namespace\__trap();
B1167:
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l14 = $l36;
continue 1;
}
B701:
$l22 = 1;
B700:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t416 = $l22;
if ($t416 === 0) { goto B1676; } elseif ($t416 === 1) { goto B1675; } else { goto B1675; }
B1676:
$l26 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 1616)) + ((($l27 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + $l34) & 0xFFFFFFFF)));
goto B1674;
B1675:
$l27 = $l26;
if ((($l27 === 4294967295))) { goto B1672; }
$t420 = namespace\__loadI64($l1 + 1624);
$l21 = $l27;
if ((!(($l21 ^ \PHP_INT_MIN) < ($t420 ^ \PHP_INT_MIN)))) { goto B1671; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l1 + 1616)) + ((($l27 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) !== 1))) { goto B1692; }
if (((((F548::run($l8, $l27, 1248144)) & 1) === 0))) { goto B1692; }
F870::run(($l7 + 416) & 0xFFFFFFFF, $l8, $l27);
namespace\__storeI32($l7 + 1492, 0);
namespace\__storeI64($l7 + 1504, (namespace\__loadI64($l7 + 432)));
namespace\__storeI64($l7 + 1496, (namespace\__loadI64($l7 + 424)));
namespace\__storeI32($l7 + 1488, (namespace\__loadI32($l7 + 416)));
namespace\f65(($l7 + 392) & 0xFFFFFFFF, ($l7 + 1488) & 0xFFFFFFFF);
$l45 = (namespace\__loadI64($l7 + 408));
namespace\__storeI64($l7 + 4312, $l45);
namespace\__storeI64($l7 + 4304, (namespace\__loadI64($l7 + 400)));
namespace\__storeI64($l7 + 4296, (namespace\__loadI64($l7 + 392)));
if ((((namespace\__loadI64($l7 + 1504)) < 1))) { goto B1716; }
namespace\f64(($l7 + 1488) & 0xFFFFFFFF);
B1716:
$l22 = (F979::run($l8, $l27, 1238904));
$l11 = (namespace\__loadI64($l7 + 4312));
namespace\__storeI64($l7 + 1184, $l11);
namespace\__storeI64($l7 + 1176, (namespace\__loadI64($l7 + 4304)));
namespace\__storeI64($l7 + 1168, (namespace\__loadI64($l7 + 4296)));
$l26 = $l22 & 1;
if ((($l11 > 0))) { goto B1733; }
if ((($l11 !== -5764607523034234880))) { goto B1732; }
B1733:
namespace\f73(($l7 + 1168) & 0xFFFFFFFF);
B1732:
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
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t447) !== 0))) { goto B1754; }
$l50 = (namespace\__loadI64($l7 + 4312));
namespace\__storeI64($l7 + 1160, $l50);
namespace\__storeI64($l7 + 1152, (namespace\__loadI64($l7 + 4304)));
namespace\__storeI64($l7 + 1144, (namespace\__loadI64($l7 + 4296)));
if ((($l50 > 0))) { goto B1768; }
if ((($l50 !== -5764607523034234880))) { goto B1767; }
B1768:
namespace\f73(($l7 + 1144) & 0xFFFFFFFF);
B1767:
if ((($l11 < 1))) { goto B1776; }
namespace\f64(($l7 + 4344) & 0xFFFFFFFF);
B1776:
namespace\__storeI64($l7 + 4360, (namespace\__loadI64($l7 + 1160)));
namespace\__storeI64($l7 + 4352, (namespace\__loadI64($l7 + 1152)));
namespace\__storeI64($l7 + 4344, (namespace\__loadI64($l7 + 1144)));
B1754:
if ((($l26 === 0))) { goto B1788; }
if ((((namespace\__loadI64($l7 + 4384)) < 1))) { goto B1791; }
namespace\f64(($l7 + 4368) & 0xFFFFFFFF);
B1791:
namespace\__storeI64($l7 + 4384, (namespace\__loadI64($l7 + 4312)));
namespace\__storeI64($l7 + 4376, (namespace\__loadI64($l7 + 4304)));
namespace\__storeI64($l7 + 4368, (namespace\__loadI64($l7 + 4296)));
goto B1692;
B1788:
if ((($l45 < 1))) { goto B1692; }
namespace\f64(($l7 + 4296) & 0xFFFFFFFF);
B1692:
$l26 = 4294967295;
if ((($l23 === 0))) { goto B1674; }
$t466 = namespace\__loadI64($l1 + 1624);
if (((($l21 ^ \PHP_INT_MIN) < ($t466 ^ \PHP_INT_MIN)))) { goto B1673; }
B1674:
$l22 = 1;
continue 1;
B1673:
$l34 = 8;
goto B1670;
B1672:
$l21 = (namespace\__loadI64($l1 + 1624));
goto B696;
B1671:
namespace\f48(569605648, 2186);
namespace\__trap();
B1670:
$l22 = 0;
continue 1;
}
B699:
namespace\f48(569605648, 2113);
namespace\__trap();
B698:
F2392::run(($l7 + 4208) & 0xFFFFFFFF);
namespace\__storeF64($l7 + 4192, $l37);
namespace\__storeF64($l7 + 4184, $l41);
namespace\__storeF64($l7 + 4176, $l46);
namespace\__storeF64($l7 + 4168, $l17);
namespace\__storeI64($l7 + 4136, 0);
namespace\__storeI64($l7 + 4144, 0);
namespace\__storeI64($l7 + 4152, 0);
namespace\__storeI64($l7 + 4160, 0);
B697:
F2443::run(($l7 + 4032) & 0xFFFFFFFF, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 4168) & 0xFFFFFFFF, ($l7 + 4136) & 0xFFFFFFFF, $l40, $l33, $l44, $l24, $l6);
if (((($l25 & 1) === 0))) { goto B1848; }
namespace\__storeI64($l7 + 1336, 0);
namespace\__storeI64($l7 + 1328, 0);
namespace\__storeF64($l7 + 1344, $l40);
$l27 = ($l7 + 1328) & 0xFFFFFFFF;
goto B1847;
B1848:
namespace\__storeF64($l7 + 1312, $l39);
namespace\__storeF64($l7 + 1304, $l17);
namespace\__storeF64($l7 + 1296, $l37);
$l27 = ($l7 + 1296) & 0xFFFFFFFF;
$l33 = $l42;
B1847:
namespace\__storeF64($l27 + 24, $l33);
$l22 = ($l1 + 3080) & 0xFFFFFFFF;
F147::run(($l7 + 4032) & 0xFFFFFFFF, $l27, ($l1 + 2000) & 0xFFFFFFFF, $l22);
if ((((namespace\__loadI64($l7 + 4216)) === 0))) { goto B1868; }
$l21 = (F148::run(($l7 + 4032) & 0xFFFFFFFF, $l22));
$l9 = (namespace\__loadI64($l1 + 3088));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B1866; }
$l27 = (namespace\__loadI32($l1 + 3080));
if ((((namespace\__loadI64($l1 + 3096)) !== 0))) { goto B1880; }
namespace\__store24($l7 + 520, 0, $l9, $l27);
namespace\f149(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$l27 = (namespace\__loadI32($l7 + 520));
$l9 = (namespace\__loadI64($l7 + 528));
namespace\__store24($l1 + 3080, (namespace\__loadI64($l7 + 536)), $l9, $l27);
B1880:
$l27 = ($l27 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
$t481 = namespace\__loadI32($l22);
$l1 = ($l27 + 248) & 0xFFFFFFFF;
$t482 = namespace\__loadI64($l1);
$l27 = ($l27 + 256) & 0xFFFFFFFF;
$t483 = namespace\__loadI64($l27);
F351::run($t481, $t482, $t483);
namespace\__storeI64($l27, (namespace\__loadI64($l7 + 4224)));
namespace\__storeI64($l1, (namespace\__loadI64($l7 + 4216)));
namespace\__storeI64($l22, (namespace\__loadI64($l7 + 4208)));
goto B1867;
B1868:
$t487 = namespace\__loadI32($l7 + 4208);
$t488 = namespace\__loadI64($l7 + 4224);
F351::run($t487, 0, $t488);
B1867:
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 4032) & 0xFFFFFFFF, 104);
goto B66;
B1866:
namespace\f48(569605648, 2824);
namespace\__trap();
B696:
$l27 = 4294967295;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { continue 1; }
$l27 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 1616)) + $l25) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
continue 1;
}
B70:
F1938::run(($l7 + 7816) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, ($l20) ? 1307570159 : 4294967295, $l25, 1.5, 1);
B69:
$l4 = (namespace\__loadF64($l7 + 7824));
$l12 = (namespace\__loadI32($l7 + 7816));
F561::run(($l7 + 4688) & 0xFFFFFFFF, $l1, $l12);
namespace\__storeI328($l7 + 7743, 3);
F870::run(($l7 + 264) & 0xFFFFFFFF, $l8, $l3);
namespace\__storeI32($l7 + 4668, 0);
namespace\__storeI64($l7 + 4680, (namespace\__loadI64($l7 + 280)));
namespace\__storeI64($l7 + 4672, (namespace\__loadI64($l7 + 272)));
namespace\__storeI32($l7 + 4664, (namespace\__loadI32($l7 + 264)));
F726::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1239072);
if (((namespace\__loadI328U($l7 + 520)))) { goto B1952; }
namespace\__storeI64($l7 + 4644, 0);
namespace\__storeI32($l7 + 4640, 1097744);
namespace\__storeI64($l7 + 4652, 0);
namespace\__storeI32($l7 + 4660, 0);
goto B1951;
B1952:
namespace\__storeI64($l7 + 4656, (namespace\__loadI64($l7 + 544)));
namespace\__storeI64($l7 + 4648, (namespace\__loadI64($l7 + 536)));
namespace\__storeI64($l7 + 4640, (namespace\__loadI64($l7 + 528)));
B1951:
namespace\f65(($l7 + 240) & 0xFFFFFFFF, ($l7 + 4664) & 0xFFFFFFFF);
$l21 = (namespace\__loadI64($l7 + 256));
namespace\__storeI64($l7 + 1616, $l21);
$l9 = (namespace\__loadI64($l7 + 248));
namespace\__storeI64($l7 + 1608, $l9);
namespace\__storeI64($l7 + 1600, (namespace\__loadI64($l7 + 240)));
$l9 = (($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9;
if ((($l21 < 1))) { goto B1979; }
namespace\f64(($l7 + 1600) & 0xFFFFFFFF);
B1979:
if ((($l9 === 0))) { goto B1987; }
$l21 = (namespace\__loadI64($l7 + 4656));
goto B1986;
B1987:
$l21 = (namespace\__loadI64($l7 + 4656));
$t509 = namespace\__loadI64($l7 + 4648);
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t509) === 0))) { goto B1986; }
$l27 = ($l7 + 4640) & 0xFFFFFFFF;
$l31 = 4285887861;
if ((((namespace\__loadI64($l7 + 4680)) < 1))) { goto B1984; }
$l22 = ($l7 + 4664) & 0xFFFFFFFF;
goto B1985;
B1986:
$l27 = ($l7 + 4664) & 0xFFFFFFFF;
if ((($l21 < 1))) { goto B1984; }
$l22 = ($l7 + 4640) & 0xFFFFFFFF;
B1985:
namespace\f64($l22);
B1984:
namespace\__storeI32($l7 + 4612, $l31);
$l21 = (namespace\__loadI64($l27 + 16));
namespace\__storeI64($l7 + 4632, $l21);
$l9 = (namespace\__loadI64($l27 + 8));
namespace\__storeI64($l7 + 4624, $l9);
namespace\__storeI64($l7 + 4616, (namespace\__loadI64($l27)));
$l8 = (namespace\__loadI32($l1 + 1968));
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9) === 0))) { goto B2026; }
$l36 = 10.0;
$l5 = (namespace\__loadF64($l7 + 16184));
$t520 = namespace\__loadF64($l7 + 16168);
$l14 = ((($l33 - $l42) - $l41) - $l5) - $t520;
if ((($l14 < (10.0)))) { goto B2030; }
if ((($l14 != $l14))) { goto B2030; }
$l36 = $l14;
if ((($l14 != (10.0)))) { goto B2030; }
$l36 = 10.0;
B2030:
F1587::run(($l7 + 520) & 0xFFFFFFFF, $l2, $l13, ($l7 + 4616) & 0xFFFFFFFF, $l15, $l36, ($l7 + 4688) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 4632)) < 1))) { goto B2045; }
namespace\f64(($l7 + 4616) & 0xFFFFFFFF);
B2045:
$l26 = ($l1 + 1752) & 0xFFFFFFFF;
$l17 = $l5 + $l42;
namespace\f860(($l7 + 4688) & 0xFFFFFFFF);
$l14 = (namespace\__loadF64($l7 + 16160)) + $l40;
$t527 = namespace\__loadF64($l7 + 16176);
$l5 = ($l37 - $t527) + (1.0);
$l11 = (namespace\__loadI64($l7 + 536));
$l9 = (namespace\__loadI64($l7 + 528));
$l23 = ($l9 & 0xFFFFFFFF);
$l21 = 0;
$l25 = (namespace\__loadI32($l7 + 520));
$l27 = $l25;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l21))) { goto B2069; }
$l36 = $l35 + $l14;
if (((((int)(($l36 > $l5))) === 0))) { goto B2074; }
F1589::run($l25, $l9, $l11);
$l23 = $l22;
goto B2025;
B2074:
$t533 = F127::run($l2, $l26, $l13, $l27, $l15, ($l7 + 4612) & 0xFFFFFFFF, $l17, $l16 + $l14, $l4, 0.0, 1, $l19, $l18, 0);
if ((($l21 === 65535))) { goto B2068; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l27 = ($l27 + 48) & 0xFFFFFFFF;
$l22 = ($l22 + 1) & 0xFFFFFFFF;
$l14 = $l36;
continue 1;
}
B2069:
F1589::run($l25, $l9, $l11);
goto B2025;
B2068:
namespace\f45(569605648, 1890);
namespace\__trap();
B2026:
if ((($l21 < 1))) { goto B2098; }
namespace\f64(($l7 + 4616) & 0xFFFFFFFF);
B2098:
namespace\f860(($l7 + 4688) & 0xFFFFFFFF);
$l23 = 0;
B2025:
if (((($l34 & 1) === 0))) { goto B2107; }
namespace\__storeI64($l7 + 4544, 0);
namespace\__storeI64($l7 + 4552, 0);
namespace\__storeI64($l7 + 4560, 0);
namespace\__storeI64($l7 + 4568, 0);
$t537 = namespace\__loadF64($l7 + 16184);
namespace\__storeF64($l7 + 4600, $l42 + $t537);
$t538 = namespace\__loadF64($l7 + 16176);
namespace\__storeF64($l7 + 4592, $l39 + $t538);
$t539 = namespace\__loadF64($l7 + 16168);
namespace\__storeF64($l7 + 4584, $l41 + $t539);
$t540 = namespace\__loadF64($l7 + 16160);
namespace\__storeF64($l7 + 4576, $l40 + $t540);
goto B2106;
B2107:
namespace\__storeF64($l7 + 4600, $l42);
namespace\__storeF64($l7 + 4592, $l39);
namespace\__storeF64($l7 + 4584, $l41);
namespace\__storeF64($l7 + 4576, $l40);
namespace\__storeI64($l7 + 4544, (namespace\__loadI64($l7 + 16160)));
namespace\__storeI64($l7 + 4552, (namespace\__loadI64($l7 + 16168)));
namespace\__storeI64($l7 + 4560, (namespace\__loadI64($l7 + 16176)));
namespace\__storeI64($l7 + 4568, (namespace\__loadI64($l7 + 16184)));
B2106:
F2443::run(($l7 + 4440) & 0xFFFFFFFF, $l1, $l3, $l12, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 4576) & 0xFFFFFFFF, ($l7 + 4544) & 0xFFFFFFFF, $l33, $l37, $l8, $l23, $l6);
$l36 = 0.0;
$l14 = 0.0;
$l4 = (namespace\__loadF64($l7 + 16184));
$t546 = namespace\__loadF64($l7 + 16168);
$l15 = ($l33 - $l4) - $t546;
if (((((int)(($l15 >= (0.0)))) === 0))) { goto B2140; }
$l14 = $l15;
if ((($l15 != (0.0)))) { goto B2140; }
$l14 = 0.0;
B2140:
$l35 = (namespace\__loadF64($l7 + 16160));
$t550 = namespace\__loadF64($l7 + 16176);
$l15 = ($l37 - $l35) - $t550;
if (((((int)(($l15 >= (0.0)))) === 0))) { goto B2152; }
$l36 = $l15;
if ((($l15 != (0.0)))) { goto B2152; }
$l36 = 0.0;
B2152:
namespace\__zero24($l7 + 4416);
$l27 = $l34 & 1;
if ((($l27 === 0))) { goto B2168; }
namespace\__storeI64($l7 + 1576, 0);
namespace\__storeI64($l7 + 1568, 0);
namespace\__storeF64($l7 + 1592, $l37);
namespace\__storeF64($l7 + 1584, $l33);
F147::run(($l7 + 4440) & 0xFFFFFFFF, ($l7 + 1568) & 0xFFFFFFFF, ($l1 + 2000) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
F2234::run(($l7 + 4416) & 0xFFFFFFFF, $l33, $l37, 0.001, 3212211830);
goto B2167;
B2168:
namespace\__storeF64($l7 + 1560, $l36);
namespace\__storeF64($l7 + 1552, $l14);
namespace\__storeF64($l7 + 1544, $l35);
namespace\__storeF64($l7 + 1536, $l4);
F147::run(($l7 + 4440) & 0xFFFFFFFF, ($l7 + 1536) & 0xFFFFFFFF, ($l1 + 2000) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
B2167:
if (((((int)(($l14 >= (12.0)))) === 0))) { goto B2186; }
if (((((int)(($l36 >= (12.0)))) === 0))) { goto B2186; }
$l14 = ($l14 + (($l27) ? $l4 : (0.0))) + (-1.5);
$l36 = ($l36 + (($l27) ? $l35 : (0.0))) + (-1.5);
F2444::run(($l7 + 4416) & 0xFFFFFFFF, $l14, $l36, 5.25, 2.25, 1929379840);
F2444::run(($l7 + 4416) & 0xFFFFFFFF, $l14, $l36, 4.5, 1.5, 1946157055);
B2186:
if ((((namespace\__loadI64($l7 + 4424)) === 0))) { goto B2198; }
$l21 = (F148::run(($l7 + 4440) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF));
$l9 = (namespace\__loadI64($l1 + 3088));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B2196; }
$l27 = (namespace\__loadI32($l1 + 3080));
if ((((namespace\__loadI64($l1 + 3096)) !== 0))) { goto B2210; }
namespace\__store24($l7 + 520, 0, $l9, $l27);
namespace\f149(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$l27 = (namespace\__loadI32($l7 + 520));
$l9 = (namespace\__loadI64($l7 + 528));
namespace\__store24($l1 + 3080, (namespace\__loadI64($l7 + 536)), $l9, $l27);
B2210:
$l27 = ($l27 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
$t567 = namespace\__loadI32($l22);
$l1 = ($l27 + 248) & 0xFFFFFFFF;
$t568 = namespace\__loadI64($l1);
$l27 = ($l27 + 256) & 0xFFFFFFFF;
$t569 = namespace\__loadI64($l27);
F351::run($t567, $t568, $t569);
namespace\__storeI64($l27, (namespace\__loadI64($l7 + 4432)));
namespace\__storeI64($l1, (namespace\__loadI64($l7 + 4424)));
namespace\__storeI64($l22, (namespace\__loadI64($l7 + 4416)));
goto B2197;
B2198:
$t573 = namespace\__loadI32($l7 + 4416);
$t574 = namespace\__loadI64($l7 + 4432);
F351::run($t573, 0, $t574);
B2197:
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 4440) & 0xFFFFFFFF, 104);
goto B66;
B2196:
namespace\f48(569605648, 2071);
namespace\__trap();
B68:
$l21 = (namespace\__loadI64($l7 + 544));
$l9 = (namespace\__loadI64($l7 + 536));
$l22 = (namespace\__loadI32($l7 + 532));
$l34 = (namespace\__loadI32($l7 + 528));
B67:
namespace\__storeI64($l7 + 1808, $l9);
namespace\__storeI32($l7 + 1804, $l22);
namespace\__storeI32($l7 + 1800, $l34);
namespace\__storeI64($l7 + 1816, $l21);
F884::run(($l7 + 216) & 0xFFFFFFFF, ($l7 + 1800) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l7 + 232));
namespace\__storeI64($l7 + 16112, $l9);
namespace\__storeI64($l7 + 16104, (namespace\__loadI64($l7 + 224)));
namespace\__storeI64($l7 + 16096, (namespace\__loadI64($l7 + 216)));
if ((($l21 < 1))) { goto B2276; }
namespace\f64(($l7 + 1800) & 0xFFFFFFFF);
B2276:
$l22 = (namespace\f63(1239216, ($l7 + 16096) & 0xFFFFFFFF));
if ((($l9 < 1))) { goto B2283; }
namespace\f64(($l7 + 16096) & 0xFFFFFFFF);
B2283:
if (($l22)) { goto B2288; }
F691::run(($l7 + 15992) & 0xFFFFFFFF, 2, $l10);
F868::run($l1, ($l7 + 15992) & 0xFFFFFFFF, $l3, $l6);
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 15992) & 0xFFFFFFFF, 104);
goto B66;
B2288:
if ((($l22 > 2))) { goto B2296; }
namespace\f569(($l7 + 136) & 0xFFFFFFFF, ($l12 + 1448) & 0xFFFFFFFF, $l4);
$l14 = 9.75;
if ((((namespace\__loadI64($l7 + 136)) !== 1))) { goto B2301; }
$l14 = 6.0;
$l21 = (namespace\__loadI64($l7 + 144));
$l36 = \unpack('e', \pack('q', $l21))[1];
if ((($l36 < (6.0)))) { goto B2301; }
if ((($l36 != $l36))) { goto B2301; }
$l14 = $l36;
if ((($l36 != (6.0)))) { goto B2301; }
$l14 = \unpack('e', \pack('q', ($l21 & 4618441417868443648)))[1];
B2301:
if ((((namespace\__loadF64($l7 + 16128)) != (0.0)))) { goto B2318; }
if ((((namespace\__loadF64($l7 + 16136)) != (0.0)))) { goto B2318; }
if ((((namespace\__loadF64($l7 + 16144)) != (0.0)))) { goto B2318; }
if ((((namespace\__loadF64($l7 + 16152)) != (0.0)))) { goto B2318; }
namespace\__storeI64($l7 + 16136, 4612248968380809216);
namespace\__storeI64($l7 + 16128, 4612248968380809216);
$l34 = (int)(($l22 === 1));
namespace\__storeF64($l7 + 16152, ($l34) ? (3.0) : (3.75));
namespace\__storeF64($l7 + 16144, ($l34) ? (2.25) : (0.0));
B2318:
$l34 = (F979::run($l8, $l3, 1238976));
namespace\__zero24($l7 + 15968);
if ((($l22 !== 1))) { goto B2343; }
if (((($l34 & 1) === 0))) { goto B2346; }
F1396::run(($l7 + 15968) & 0xFFFFFFFF, 0.0, 0.0, $l14, $l14, 1.5, $l27);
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
$l36 = $l14 * (0.2);
namespace\__storeF64($l27 + 8, $l36);
namespace\__storeI328($l27, 0);
namespace\__storeF64((($l27 + 128) & 0xFFFFFFFF), $l36);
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
F1397::run(($l7 + 15968) & 0xFFFFFFFF, ($l7 + 15352) & 0xFFFFFFFF);
goto B2342;
B2346:
$l4 = 1.0;
$l35 = 1.0;
$l15 = 1.0;
$l36 = $l14 + (-0.3);
if ((($l36 < (1.0)))) { goto B2392; }
$l15 = 1.0;
$l35 = (($l36 == (1.0))) ? (1.0) : $l36;
if ((($l36 == (1.0)))) { goto B2392; }
$l15 = $l36;
B2392:
F1396::run(($l7 + 15968) & 0xFFFFFFFF, 0.15, 0.15, $l35, $l15, 1.5, 4294967295);
$l15 = 1.0;
$l36 = $l14 + (-0.75);
if ((($l36 < (1.0)))) { goto B2404; }
$l15 = 1.0;
$l4 = (($l36 == (1.0))) ? (1.0) : $l36;
if ((($l36 == (1.0)))) { goto B2404; }
$l15 = $l36;
B2404:
F2442::run(($l7 + 15968) & 0xFFFFFFFF, 0.375, 0.375, $l4, $l15, 1.5, $l32);
goto B2342;
B2343:
$l36 = $l14 * (0.4846153846153846);
$l15 = $l36 + $l36;
$l4 = ($l14 - $l15) * (0.5);
F1396::run(($l7 + 15968) & 0xFFFFFFFF, $l4, $l4, $l15, $l15, $l36, 4294967295);
$l36 = $l14 * (0.46153846153846156);
$l15 = $l36 + $l36;
$l4 = ($l14 - $l15) * (0.5);
$l22 = $l34 & 1;
F2442::run(($l7 + 15968) & 0xFFFFFFFF, $l4, $l4, $l15, $l15, $l36, ($l22) ? $l27 : $l32);
if ((($l22 === 0))) { goto B2342; }
$l36 = $l14 * (0.3);
$l15 = $l36 + $l36;
$l4 = ($l14 - $l15) * (0.5);
F1396::run(($l7 + 15968) & 0xFFFFFFFF, $l4, $l4, $l15, $l15, $l36, $l27);
B2342:
F1116::run($l0, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, $l14, $l14, ($l7 + 15968) & 0xFFFFFFFF, $l6);
goto B66;
B2296:
$t611 = ($l22 + 4294967293) & 0xFFFFFFFF;
if ($t611 === 0) { goto B2443; } elseif ($t611 === 1) { goto B2442; } else { goto B2441; }
B2443:
$l14 = (F2439::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 24.0, 96.75));
$l15 = (F2439::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 10.0, 12.0));
if ((((namespace\__loadF64($l7 + 16128)) != (0.0)))) { goto B2451; }
if ((((namespace\__loadF64($l7 + 16136)) != (0.0)))) { goto B2451; }
if ((((namespace\__loadF64($l7 + 16144)) != (0.0)))) { goto B2451; }
if ((((namespace\__loadF64($l7 + 16152)) != (0.0)))) { goto B2451; }
namespace\__storeI64($l7 + 16152, 4609434218613702656);
namespace\__storeI64($l7 + 16144, 4609434218613702656);
namespace\__storeI64($l7 + 16136, 4609434218613702656);
namespace\__storeI64($l7 + 16128, 4609434218613702656);
B2451:
F2221::run(($l7 + 200) & 0xFFFFFFFF, $l8, $l3, 1238832);
$l36 = (namespace\__loadF64($l7 + 208));
$l21 = (namespace\__loadI64($l7 + 200));
F2221::run(($l7 + 184) & 0xFFFFFFFF, $l8, $l3, 1239288);
$l4 = (namespace\__loadF64($l7 + 192));
$l9 = (namespace\__loadI64($l7 + 184));
F2221::run(($l7 + 168) & 0xFFFFFFFF, $l8, $l3, 1239312);
$l5 = (namespace\__loadF64($l7 + 176));
$l11 = (namespace\__loadI64($l7 + 168));
F2221::run(($l7 + 152) & 0xFFFFFFFF, $l8, $l3, 1239096);
$l35 = 0.5;
$l36 = (($l21 === 0)) ? (0.0) : $l36;
$l4 = (($l9 === 0)) ? (100.0) : $l4;
$l5 = (($l11 === 0)) ? (($l36 + $l4) * (0.5)) : $l5;
if ((((namespace\__loadI64($l7 + 152)) !== 1))) { goto B2489; }
$l17 = (namespace\__loadF64($l7 + 160));
if (((((int)(($l17 > (0.0)))) === 0))) { goto B2489; }
$l5 = (namespace\f374($l36 + ((\floor(((namespace\__fdiv(($l5 - $l36), $l17)) + (0.5)))) * $l17), $l36, $l4));
B2489:
if (((((int)(($l4 > $l36))) === 0))) { goto B2500; }
$l35 = (namespace\f374(namespace\__fdiv(($l5 - $l36), ($l4 - $l36)), 0.0, 1.0));
B2500:
$l36 = $l15 + (-6.0);
$l4 = 0.0;
$l5 = $l14 + (-11.25);
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B2508; }
$l4 = $l5;
if ((($l5 != (0.0)))) { goto B2508; }
$l4 = 0.0;
B2508:
$l36 = $l36 * (0.5);
namespace\__zero24($l7 + 15328);
$l5 = ($l35 * $l4) + (0.375);
$l4 = 2.0;
$l35 = $l14 + (-1.5);
if ((($l35 < (2.0)))) { goto B2523; }
if ((($l35 != $l35))) { goto B2523; }
$l4 = $l35;
if ((($l35 != (2.0)))) { goto B2523; }
$l4 = 2.0;
B2523:
namespace\__storeI64($l7 + 15320, 4618441417868443648);
namespace\__storeF64($l7 + 15312, $l4);
namespace\__storeF64($l7 + 15304, $l36);
namespace\__storeI64($l7 + 15296, 4604930618986332160);
F1396::run(($l7 + 15328) & 0xFFFFFFFF, 0.75, $l36, $l4, 6.0, 3.0, 4293914607);
$l4 = 0.0;
$l35 = ($l5 + (5.625)) + (-0.75);
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B2540; }
$l4 = $l35;
if ((($l35 != (0.0)))) { goto B2540; }
$l4 = 0.0;
B2540:
F2389::run(($l7 + 15328) & 0xFFFFFFFF, ($l7 + 15296) & 0xFFFFFFFF, 3.0, $l4, $l23);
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
$l35 = $l36 + (0.375);
$l4 = 2.0;
$l36 = $l14 + (-2.25);
if ((($l36 < (2.0)))) { goto B2567; }
if ((($l36 != $l36))) { goto B2567; }
$l4 = $l36;
if ((($l36 != (2.0)))) { goto B2567; }
$l4 = 2.0;
B2567:
F1768::run($l27, 1.125, $l35, $l4, 5.25);
namespace\__storeI32($l7 + 15286, 2155247222);
namespace\__storeI328($l7 + 15285, 1);
namespace\__storeI64($l7 + 15248, 4604930618986332160);
F1397::run(($l7 + 15328) & 0xFFFFFFFF, ($l7 + 14680) & 0xFFFFFFFF);
F1396::run(($l7 + 15328) & 0xFFFFFFFF, $l5, ($l15 + (-11.25)) * (0.5), 11.25, 11.25, 5.625, $l23);
F1116::run($l0, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, $l14, $l15, ($l7 + 15328) & 0xFFFFFFFF, $l6);
goto B66;
B2442:
$l14 = (F2439::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 14.0, 37.5));
$l36 = (F2439::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 12.0, 20.25));
F726::run(($l7 + 14624) & 0xFFFFFFFF, $l8, $l3, 1239312);
$l23 = 4278190080;
if ((((namespace\__loadI328U($l7 + 14624)) === 0))) { goto B2593; }
namespace\__storeI64($l7 + 14672, (namespace\__loadI64($l7 + 14648)));
namespace\__storeI64($l7 + 14664, (namespace\__loadI64($l7 + 14640)));
namespace\__storeI64($l7 + 14656, (namespace\__loadI64($l7 + 14632)));
$l21 = (F2408::run(($l7 + 14656) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l7 + 14672)) < 1))) { goto B2605; }
namespace\f64(($l7 + 14656) & 0xFFFFFFFF);
B2605:
if (((($l21 & 255) === 0))) { goto B2593; }
$l27 = (($l21 & 0xFFFFFFFF)) >> (8 & 31);
$l23 = (((((((($l21 >> 8) & 72057594037927935)) & 0xFFFFFFFF)) & 4278190080) | ($l27 & 16711680)) | ($l27 & 65280)) | ($l27 & 255);
B2593:
$l27 = 239;
$l26 = 239;
$l34 = 239;
$l22 = 255;
if ((((namespace\__loadI328U((($l12 + 3027) & 0xFFFFFFFF))) === 0))) { goto B2620; }
$l27 = (namespace\__loadI32($l12 + 3024));
$l22 = $l27 >> (24 & 31);
$l34 = $l27 >> (16 & 31);
$l26 = $l27 >> (8 & 31);
B2620:
F561::run(($l7 + 11496) & 0xFFFFFFFF, $l1, $l10);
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
$l34 = $l34 & 255;
$l26 = $l26 & 255;
$l27 = $l27 & 255;
namespace\__storeI32($l7 + 14520, (((($l22 << (24 & 31)) & 0xFFFFFFFF) | (($l34 << (16 & 31)) & 0xFFFFFFFF)) | (($l26 << (8 & 31)) & 0xFFFFFFFF)) | $l27);
$l27 = ((((int)(($l27 === 239))) & ((int)(($l26 === 239)))) & ((int)(($l34 === 239)))) & ((int)((($l22 & 255) === 255)));
$l15 = ($l27) ? (1.5) : (0.0);
namespace\__storeF64($l7 + 12280, $l15);
namespace\__storeF64($l7 + 12272, $l15);
namespace\__storeF64($l7 + 12264, $l15);
namespace\__storeF64($l7 + 12256, $l15);
$l22 = (F140::run($l1, ($l7 + 11496) & 0xFFFFFFFF));
namespace\__zero24($l7 + 11472);
F2442::run(($l7 + 11472) & 0xFFFFFFFF, 0.375, 0.375, $l14 + (-0.75), $l36 + (-0.75), $l15, ($l27) ? $l25 : 4278190080);
$l35 = 1.0;
$l15 = 1.0;
$l4 = $l14 + (-7.5);
if ((($l4 < (1.0)))) { goto B2661; }
$l15 = 1.0;
if ((($l4 != $l4))) { goto B2661; }
$l15 = $l4;
if ((($l4 != (1.0)))) { goto B2661; }
$l15 = 1.0;
B2661:
$l4 = $l36 + (-9.0);
if ((($l4 < (1.0)))) { goto B2673; }
if ((($l4 != $l4))) { goto B2673; }
$l35 = $l4;
if ((($l4 != (1.0)))) { goto B2673; }
$l35 = 1.0;
B2673:
F1396::run(($l7 + 11472) & 0xFFFFFFFF, 3.75, 4.5, $l15, $l35, 0.0, $l23);
$l35 = 1.0;
$l15 = 1.0;
$l4 = $l14 + (-8.25);
if ((($l4 < (1.0)))) { goto B2687; }
$l15 = 1.0;
if ((($l4 != $l4))) { goto B2687; }
$l15 = $l4;
if ((($l4 != (1.0)))) { goto B2687; }
$l15 = 1.0;
B2687:
$l27 = ($l7 + 1736) & 0xFFFFFFFF;
$l4 = $l36 + (-9.75);
if ((($l4 < (1.0)))) { goto B2700; }
if ((($l4 != $l4))) { goto B2700; }
$l35 = $l4;
if ((($l4 != (1.0)))) { goto B2700; }
$l35 = 1.0;
B2700:
F2442::run(($l7 + 11472) & 0xFFFFFFFF, 4.125, 4.875, $l15, $l35, 0.0, 4286019447);
namespace\__fill($__bloodpdfEngineM, $l27, 0, 64);
namespace\__storeI64($l7 + 1728, (namespace\__loadI64($l7 + 16152)));
namespace\__storeI64($l7 + 1720, (namespace\__loadI64($l7 + 16144)));
namespace\__storeI64($l7 + 1712, (namespace\__loadI64($l7 + 16136)));
namespace\__storeI64($l7 + 1704, (namespace\__loadI64($l7 + 16128)));
$l27 = (F145::run(($l1 + 2000) & 0xFFFFFFFF, ($l7 + 1704) & 0xFFFFFFFF));
namespace\__storeI64($l7 + 1680, 0);
namespace\__storeI64($l7 + 1672, 0);
namespace\__storeF64($l7 + 1696, $l36);
namespace\__storeF64($l7 + 1688, $l14);
namespace\__zero24($l7 + 520);
F146::run(($l7 + 11368) & 0xFFFFFFFF, 13, ($l7 + 1672) & 0xFFFFFFFF, $l22, $l27, 0, 0, ($l7 + 520) & 0xFFFFFFFF);
$l21 = (F148::run(($l7 + 11368) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF));
$l9 = (namespace\__loadI64($l1 + 3088));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B2440; }
$l27 = (namespace\__loadI32($l1 + 3080));
if ((((namespace\__loadI64($l1 + 3096)) !== 0))) { goto B2739; }
namespace\__store24($l7 + 520, 0, $l9, $l27);
namespace\f149(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$l27 = (namespace\__loadI32($l7 + 520));
$l9 = (namespace\__loadI64($l7 + 528));
namespace\__store24($l1 + 3080, (namespace\__loadI64($l7 + 536)), $l9, $l27);
B2739:
$l27 = ($l27 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
$t686 = namespace\__loadI32($l22);
$l26 = ($l27 + 248) & 0xFFFFFFFF;
$t687 = namespace\__loadI64($l26);
$l27 = ($l27 + 256) & 0xFFFFFFFF;
$t688 = namespace\__loadI64($l27);
F351::run($t686, $t687, $t688);
namespace\__storeI64($l27, (namespace\__loadI64($l7 + 11488)));
namespace\__storeI64($l26, (namespace\__loadI64($l7 + 11480)));
namespace\__storeI64($l22, (namespace\__loadI64($l7 + 11472)));
F868::run($l1, ($l7 + 11368) & 0xFFFFFFFF, $l3, $l6);
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 11368) & 0xFFFFFFFF, 104);
goto B66;
B2441:
if ((((($l22 + 4294967291) & 0xFFFFFFFF) > 2))) { goto B2776; }
F726::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1239312);
if (((namespace\__loadI328U($l7 + 520)))) { goto B2783; }
$l21 = 0;
$l9 = 6;
$l26 = 0;
$l27 = 1051765;
$t695 = ($l22 + 4294967290) & 0xFFFFFFFF;
if ($t695 === 0) { goto B2780; } elseif ($t695 === 1) { goto B2782; } else { goto B2781; }
B2783:
$l9 = (namespace\__loadI64($l7 + 536));
$l26 = (namespace\__loadI32($l7 + 532));
$l27 = (namespace\__loadI32($l7 + 528));
$l21 = (namespace\__loadI64($l7 + 544));
goto B2780;
B2782:
$l9 = 5;
$l27 = 1052181;
goto B2780;
B2781:
$l9 = 0;
$l27 = 1097744;
$l21 = 0;
B2780:
namespace\__storeI32($l7 + 11348, $l26);
namespace\__storeI32($l7 + 11344, $l27);
namespace\__storeI64($l7 + 11360, $l21);
namespace\__storeI64($l7 + 11352, $l9);
$l36 = 0.0;
$l27 = (int)((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9) === 0));
if (($l27)) { goto B2817; }
$t701 = namespace\__loadF64($l12 + 2824);
$t702 = namespace\__loadI328U($l12 + 3102);
$t703 = namespace\__loadI328U($l12 + 3103);
$l36 = (F1183::run($l2, $l13, ($l7 + 11344) & 0xFFFFFFFF, $l15, $t701, $t702, $t703));
B2817:
$l14 = (namespace\__loadF64($l7 + 16216));
$l14 = (($l14 > (0.0))) ? $l14 : (4.5);
namespace\__storeF64($l7 + 11336, $l14);
$l35 = (namespace\__loadF64($l7 + 16192));
$l35 = (($l35 > (0.0))) ? $l35 : (0.75);
namespace\__storeF64($l7 + 11312, $l35);
$l17 = (namespace\__loadF64($l7 + 16208));
$l17 = (($l17 > (0.0))) ? $l17 : (0.75);
namespace\__storeF64($l7 + 11328, $l17);
$l37 = (namespace\__loadF64($l7 + 16200));
$l37 = (($l37 > (0.0))) ? $l37 : (4.5);
namespace\__storeF64($l7 + 11320, $l37);
$t709 = namespace\__loadF64($l7 + 16184);
$t710 = namespace\__loadF64($l7 + 16168);
$l4 = (F2439::run(($l12 + 1448) & 0xFFFFFFFF, $l4, ($l27) ? (12.0) : (16.0), (\ceil((((((($l36 + $l14) + $l37) + $t709) + $t710) * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)));
$t712 = namespace\__loadF64($l7 + 16160);
$t713 = namespace\__loadF64($l7 + 16176);
$l5 = (F2439::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 12.0, ((($l33 + $l35) + $l17) + $t712) + $t713));
namespace\__storeI32($l7 + 1668, 4293914607);
if (((((F105::run(($l12 + 3024) & 0xFFFFFFFF, ($l7 + 1668) & 0xFFFFFFFF)) & 1) === 0))) { goto B2439; }
if ((((namespace\__loadI328U($l12 + 2708)) !== 9))) { goto B2439; }
namespace\__storeI32($l7 + 1664, 4278190080);
if (((((F105::run(($l12 + 2704) & 0xFFFFFFFF, ($l7 + 1664) & 0xFFFFFFFF)) & 1) === 0))) { goto B2439; }
F561::run(($l7 + 8184) & 0xFFFFFFFF, $l1, $l10);
namespace\__storeI328($l7 + 10942, 0);
namespace\__storeI3216($l7 + 10940, 2);
namespace\__storeI32($l7 + 10936, $l25);
namespace\__storeI64($l7 + 10928, 4604930618986332160);
namespace\__storeI328($l7 + 10926, 0);
namespace\__storeI3216($l7 + 10924, 2);
namespace\__storeI32($l7 + 10920, $l25);
namespace\__storeI64($l7 + 10912, 4604930618986332160);
namespace\__storeI328($l7 + 10910, 0);
namespace\__storeI3216($l7 + 10908, 2);
namespace\__storeI32($l7 + 10904, $l25);
namespace\__storeI64($l7 + 10896, 4604930618986332160);
namespace\__storeI328($l7 + 10894, 0);
namespace\__storeI3216($l7 + 10892, 2);
namespace\__storeI32($l7 + 10888, $l25);
namespace\__storeI64($l7 + 10880, 4604930618986332160);
if (((((F1419::run(($l7 + 8944) & 0xFFFFFFFF)) & 1) === 0))) { goto B2879; }
namespace\__storeI64($l7 + 9000, 0);
namespace\__storeI64($l7 + 8992, 0);
namespace\__storeI64($l7 + 8984, -4647714812233515008);
namespace\__storeI64($l7 + 8976, -4647714812233515008);
namespace\__storeI64($l7 + 8968, 4609434218613702656);
namespace\__storeI64($l7 + 8960, 4609434218613702656);
namespace\__storeI64($l7 + 8952, 4609434218613702656);
namespace\__storeI64($l7 + 8944, 4609434218613702656);
B2879:
$l17 = (namespace\__loadF64($l7 + 11008));
$l22 = (F140::run($l1, ($l7 + 8184) & 0xFFFFFFFF));
goto B2436;
B2776:
F726::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1239312);
if ((((namespace\__loadI328U($l7 + 520)) === 1))) { goto B2900; }
$l9 = 0;
$l27 = 0;
$l26 = 1097744;
$l21 = 0;
goto B2899;
B2900:
$l21 = (namespace\__loadI64($l7 + 544));
$l9 = (namespace\__loadI64($l7 + 536));
$l27 = (namespace\__loadI32($l7 + 532));
$l26 = (namespace\__loadI32($l7 + 528));
B2899:
namespace\__storeI64($l7 + 8160, $l21);
namespace\__storeI64($l7 + 8152, $l9);
namespace\__storeI32($l7 + 8148, $l27);
namespace\__storeI32($l7 + 8144, $l26);
F726::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1239072);
if (((namespace\__loadI328U($l7 + 520)))) { goto B2925; }
namespace\__storeI64($l7 + 8124, 0);
namespace\__storeI32($l7 + 8120, 1097744);
namespace\__storeI64($l7 + 8132, 0);
namespace\__storeI32($l7 + 8140, 0);
goto B2924;
B2925:
namespace\__storeI64($l7 + 8136, (namespace\__loadI64($l7 + 544)));
namespace\__storeI64($l7 + 8128, (namespace\__loadI64($l7 + 536)));
namespace\__storeI64($l7 + 8120, (namespace\__loadI64($l7 + 528)));
B2924:
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9) !== 0))) { goto B2944; }
$l9 = (namespace\__loadI64($l7 + 8136));
$t738 = namespace\__loadI64($l7 + 8128);
$l31 = ((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t738) === 0)) ? $l31 : 4285887861;
$l27 = ($l7 + 8120) & 0xFFFFFFFF;
if ((($l21 < 1))) { goto B2942; }
$l22 = ($l7 + 8144) & 0xFFFFFFFF;
goto B2943;
B2944:
$l9 = (namespace\__loadI64($l7 + 8136));
if ((($l22 !== 8))) { goto B2959; }
if ((($l9 < 1))) { goto B2962; }
namespace\f64(($l7 + 8120) & 0xFFFFFFFF);
B2962:
namespace\__storeI64($l7 + 8100, 0);
namespace\__storeI32($l7 + 8096, 1097744);
namespace\__storeI64($l7 + 8108, 0);
namespace\__storeI32($l7 + 8116, 0);
F1030::run(($l7 + 8072) & 0xFFFFFFFF, ($l7 + 8144) & 0xFFFFFFFF);
if ((($l21 < 1))) { goto B2972; }
namespace\f64(($l7 + 8144) & 0xFFFFFFFF);
B2972:
$l21 = (namespace\__loadI64($l7 + 8080));
if ((((namespace\__loadI64($l7 + 8088)) === 0))) { goto B2979; }
namespace\f85((namespace\__loadI6432U($l7 + 8072)));
B2979:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l21 === 0))) === 0))) { goto B2988; }
$l27 = ($l7 + 8096) & 0xFFFFFFFF;
goto B2942;
B2988:
namespace\f187(($l7 + 8096) & 0xFFFFFFFF, 1048963, 3, 1139211297);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
continue 1;
}
B2959:
$l27 = ($l7 + 8144) & 0xFFFFFFFF;
if ((($l9 < 1))) { goto B2942; }
$l22 = ($l7 + 8120) & 0xFFFFFFFF;
B2943:
namespace\f64($l22);
B2942:
$l11 = (namespace\__loadI64($l27));
$l9 = (namespace\__loadI64($l27 + 8));
$l21 = (namespace\__loadI64($l27 + 16));
namespace\__storeI64($l7 + 8064, $l21);
namespace\__storeI64($l7 + 8056, $l9);
namespace\__storeI64($l7 + 8048, $l11);
$l36 = (namespace\__loadF64($l7 + 16192));
$l35 = (namespace\__loadF64($l7 + 16200));
$l17 = (namespace\__loadF64($l7 + 16208));
$l14 = (namespace\__loadF64($l7 + 16216));
$l27 = (F1365::run($l8, $l3, 1244472, 20));
$l37 = 0.0;
$l14 = (($l14 > (0.0))) ? $l14 : (1.5);
$l22 = (int)(($l17 > (0.0)));
$l35 = (($l35 > (0.0))) ? $l35 : (1.5);
$l26 = (int)(($l36 > (0.0)));
$l40 = $l15 * (1.3333333333333333);
$t758 = namespace\__loadF64($l12 + 2824);
$t759 = namespace\__loadI328U($l12 + 3102);
$t760 = namespace\__loadI328U($l12 + 3103);
$l42 = (F1183::run($l2, $l13, 1244304, $l15, $t758, $t759, $t760)) * (1.3333333333333333);
$t762 = \floor((($l40 * (1.05)) + (0.5)));
$l40 = \floor((((($l42 > (1.0))) ? $l42 : ($l40 * (0.525))) + (0.5)));
$l42 = $t762 - $l40;
if (((((int)(($l42 >= (0.0)))) === 0))) { goto B3030; }
$l37 = $l42;
if ((($l42 != (0.0)))) { goto B3030; }
$l37 = 0.0;
B3030:
$l17 = ($l22) ? $l17 : (0.75);
$l36 = ($l26) ? $l36 : (0.75);
$t765 = namespace\__loadF64($l7 + 16168);
$t766 = namespace\__loadF64($l7 + 16184);
$l37 = $t765 + ($t766 + ($l35 + ($l14 + ((($l40 * ((float)$l27)) + $l37) * (0.75)))));
if ((($l37 < $l4))) { goto B2438; }
if ((($l4 != $l4))) { goto B2438; }
$l40 = $l4;
if ((($l37 != $l4))) { goto B2437; }
$l40 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l37))[1]))))[1];
goto B2437;
B2440:
namespace\f48(569605648, 997);
namespace\__trap();
B2439:
F1938::run(($l7 + 8168) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, 4293914607, $l25, 0.0, 0);
$l17 = (namespace\__loadF64($l7 + 8176));
$l22 = (namespace\__loadI32($l7 + 8168));
goto B2436;
B2438:
$l40 = $l37;
B2437:
$l4 = (F2439::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 16.0, $l40));
$t773 = namespace\__loadF64($l7 + 16160);
$t774 = namespace\__loadF64($l7 + 16176);
$l5 = (F2439::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 12.0, ((($l33 + $l36) + $l17) + $t773) + $t774));
namespace\__storeI32($l7 + 1660, 4294967295);
if (((((F105::run(($l12 + 3024) & 0xFFFFFFFF, ($l7 + 1660) & 0xFFFFFFFF)) & 1) === 0))) { goto B3082; }
if ((((int)(((namespace\__loadI328U($l12 + 2708)) !== 8))) | $l20)) { goto B3082; }
$l27 = 1;
F2441::run(($l7 + 8032) & 0xFFFFFFFF, $l1, $l10, 1);
goto B3081;
B3082:
F1938::run(($l7 + 8032) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, ($l20) ? 1307570159 : 4294967295, $l25, 0.0, 1);
$l27 = 0;
B3081:
namespace\__storeI32($l7 + 8028, $l31);
$l22 = (namespace\__loadI32($l7 + 8032));
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9) === 0))) { goto B3101; }
$l26 = 1;
$t782 = namespace\__loadF64($l7 + 16184);
$t783 = namespace\__loadF64($l7 + 16160);
$t784 = namespace\__loadF64($l7 + 8040);
$l34 = (F127::run($l2, ($l1 + 1752) & 0xFFFFFFFF, $l13, ($l7 + 8048) & 0xFFFFFFFF, $l15, ($l7 + 8028) & 0xFFFFFFFF, $l14 + $t782, $l16 + ($t783 + $l36), $t784, 0.0, 1, $l19, $l18, 0));
if ((($l21 >= 1))) { goto B3100; }
goto B3099;
B3101:
$l26 = 0;
$l34 = 0;
if ((($l21 < 1))) { goto B3099; }
B3100:
namespace\f64(($l7 + 8048) & 0xFFFFFFFF);
B3099:
if ((($l27 === 0))) { goto B3122; }
namespace\__storeI64($l7 + 7960, 0);
namespace\__storeI64($l7 + 7968, 0);
namespace\__storeI64($l7 + 7976, 0);
namespace\__storeI64($l7 + 7984, 0);
$t789 = namespace\__loadF64($l7 + 16184);
namespace\__storeF64($l7 + 8016, $l14 + $t789);
$t790 = namespace\__loadF64($l7 + 16176);
namespace\__storeF64($l7 + 8008, $l17 + $t790);
$t791 = namespace\__loadF64($l7 + 16168);
namespace\__storeF64($l7 + 8000, $l35 + $t791);
$t792 = namespace\__loadF64($l7 + 16160);
namespace\__storeF64($l7 + 7992, $l36 + $t792);
goto B3121;
B3122:
namespace\__storeF64($l7 + 8016, $l14);
namespace\__storeF64($l7 + 8008, $l17);
namespace\__storeF64($l7 + 8000, $l35);
namespace\__storeF64($l7 + 7992, $l36);
namespace\__storeI64($l7 + 7960, (namespace\__loadI64($l7 + 16160)));
namespace\__storeI64($l7 + 7968, (namespace\__loadI64($l7 + 16168)));
namespace\__storeI64($l7 + 7976, (namespace\__loadI64($l7 + 16176)));
namespace\__storeI64($l7 + 7984, (namespace\__loadI64($l7 + 16184)));
B3121:
F2443::run(($l7 + 7856) & 0xFFFFFFFF, $l1, $l3, $l22, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 7992) & 0xFFFFFFFF, ($l7 + 7960) & 0xFFFFFFFF, $l4, $l5, $l34, $l26, $l6);
if ((($l27 === 0))) { goto B3154; }
namespace\__storeI64($l7 + 1632, 0);
namespace\__storeI64($l7 + 1624, 0);
namespace\__storeF64($l7 + 1648, $l5);
namespace\__storeF64($l7 + 1640, $l4);
$l27 = ($l1 + 3080) & 0xFFFFFFFF;
F147::run(($l7 + 7856) & 0xFFFFFFFF, ($l7 + 1624) & 0xFFFFFFFF, ($l1 + 2000) & 0xFFFFFFFF, $l27);
namespace\__zero24($l7 + 7832);
F2234::run(($l7 + 7832) & 0xFFFFFFFF, $l4, $l5, 0.001, 3212211830);
$l21 = (F148::run(($l7 + 7856) & 0xFFFFFFFF, $l27));
$l9 = (namespace\__loadI64($l1 + 3088));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B3153; }
$l27 = (namespace\__loadI32($l1 + 3080));
if ((((namespace\__loadI64($l1 + 3096)) !== 0))) { goto B3175; }
namespace\__store24($l7 + 520, 0, $l9, $l27);
namespace\f149(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$l27 = (namespace\__loadI32($l7 + 520));
$l9 = (namespace\__loadI64($l7 + 528));
namespace\__store24($l1 + 3080, (namespace\__loadI64($l7 + 536)), $l9, $l27);
B3175:
$l27 = ($l27 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
$t807 = namespace\__loadI32($l22);
$l1 = ($l27 + 248) & 0xFFFFFFFF;
$t808 = namespace\__loadI64($l1);
$l27 = ($l27 + 256) & 0xFFFFFFFF;
$t809 = namespace\__loadI64($l27);
F351::run($t807, $t808, $t809);
namespace\__storeI64($l27, (namespace\__loadI64($l7 + 7848)));
namespace\__storeI64($l1, (namespace\__loadI64($l7 + 7840)));
namespace\__storeI64($l22, (namespace\__loadI64($l7 + 7832)));
B3154:
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 7856) & 0xFFFFFFFF, 104);
goto B66;
B3153:
namespace\f48(569605648, 1604);
namespace\__trap();
B2436:
if (($l27)) { goto B3217; }
if ((($l13 < 14))) { goto B3221; }
$t815 = namespace\__loadI64($l2 + 32);
if ((!namespace\__ltu64(((($l13 + 4294967282) & 0xFFFFFFFF)), $t815))) { goto B3221; }
$l36 = (F1288::run(0.0, $l4, $l36, 1));
goto B3220;
B3221:
$l36 = (($l4 > $l36)) ? ((($l4 - $l36) * (0.5)) + (0.0)) : (0.0);
B3220:
if ((($l14 > $l36))) { goto B3233; }
if ((($l36 != $l36))) { goto B3233; }
if ((($l14 == $l36))) { goto B3238; }
$l14 = $l36;
goto B3233;
B3238:
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l36))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
B3233:
$l27 = 1;
$t821 = namespace\__loadF64($l7 + 16160);
$l26 = (F127::run($l2, ($l1 + 1752) & 0xFFFFFFFF, $l13, ($l7 + 11344) & 0xFFFFFFFF, $l15, ($l7 + 16124) & 0xFFFFFFFF, $l14, $l16 + ($t821 + $l35), $l17, 0.0, 1, $l19, $l18, 0));
if ((($l21 < 1))) { goto B3215; }
goto B3216;
B3217:
$l27 = 0;
$l26 = 0;
if ((($l21 < 1))) { goto B3215; }
B3216:
namespace\f64(($l7 + 11344) & 0xFFFFFFFF);
B3215:
F2443::run($l0, $l1, $l3, $l22, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 11312) & 0xFFFFFFFF, ($l7 + 16160) & 0xFFFFFFFF, $l4, $l5, $l26, $l27, $l6);
B66:
$__bloodpdfEngineG0 = ($l7 + 16320) & 0xFFFFFFFF;
}
}
