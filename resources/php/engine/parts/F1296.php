<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1296 {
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
$l46 = 0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0;
$l7 = ($__bloodpdfEngineG0 - 16448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ($l1 + 2496) & 0xFFFFFFFF;
F906::run(($l7 + 488) & 0xFFFFFFFF, $l8, $l3);
$l9 = (namespace\__loadI64($l7 + 504));
namespace\__storeI64($l7 + 16368, $l9);
namespace\__storeI64($l7 + 16360, (namespace\__loadI64($l7 + 496)));
namespace\__storeI64($l7 + 16352, (namespace\__loadI64($l7 + 488)));
$l10 = 0;
$t3 = namespace\__loadI64($l1 + 2432);
$l11 = $l3;
if ((!(($l11 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B58; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B58:
$t7 = namespace\__loadI64($l1 + 736);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B85; }
$l12 = ((namespace\__loadI32($l1 + 728)) + ((($l10 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F138::run(($l7 + 16320) & 0xFFFFFFFF, $l12, $l4);
F139::run(($l7 + 16288) & 0xFFFFFFFF, $l12);
F561::run(($l7 + 16256) & 0xFFFFFFFF, $l12, $l4);
$t10 = namespace\__loadI32($l12 + 1976);
$t11 = namespace\__loadI64((($l12 + 1984) & 0xFFFFFFFF));
$t12 = namespace\__loadI3216U($l12 + 3036);
$t13 = namespace\__loadI328U($l12 + 3073);
$t14 = namespace\__loadF64($l12 + 2984);
$l13 = (F1239::run($l2, $t10, $t11, $t12, $t13, $t14));
$l14 = (namespace\__loadF64($l12 + 2832));
$l15 = (($l14 > (0.0))) ? $l14 : (10.0);
$l16 = (F110::run($l2, $l13, $l15));
$l17 = (F111::run($l2, $l13, $l15));
$l18 = (namespace\__loadI328U($l12 + 3127));
$l19 = (namespace\__loadI328U($l12 + 3126));
$l20 = 1;
if (((F1019::run($l8, $l3, 1239728)) & 1)) { goto B118; }
$l21 = (namespace\__loadI64($l1 + 2648));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B84; }
$l22 = (namespace\__loadI32($l1 + 2640));
$l23 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l24 = $l23;
$l23 = (namespace\__loadI32((($l22 + ((($l24 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l23 === 4294967295))) { goto B129; }
if (((((F536::run($l8, $l23, 1239536)) & 1) === 0))) { goto B137; }
if (((((F1019::run($l8, $l23, 1239728)) & 1) === 0))) { goto B137; }
$l25 = 4294967295;
if ((!(($l23 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B145; }
$l25 = (namespace\__loadI32((($l22 + ((($l23 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
B145:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l26 = 4294967295;
if ((($l25 === 4294967295))) { goto B151; }
if ((!(($l25 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B83; }
$l27 = ($l22 + ((($l25 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l27 + 26)) !== 1))) { goto B159; }
$l26 = $l25;
if (((F536::run($l8, $l25, 1246568)) & 1)) { goto B151; }
B159:
$l25 = (namespace\__loadI32($l27 + 8));
continue 1;
}
B151:
if ((($l24 !== $l26))) { goto B118; }
B137:
if (((($l23 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
namespace\f48(569605648, 167);
namespace\__trap();
B129:
if (((namespace\__loadI328U($l12 + 3038)))) { goto B117; }
$l26 = 4293616421;
goto B116;
B118:
$l28 = 4278190080;
namespace\__storeI32($l7 + 1820, 4278190080);
$l22 = 1299609206;
$l26 = 4290290580;
$l25 = ($l12 + 3052) & 0xFFFFFFFF;
if (((((F101::run($l25, ($l7 + 1820) & 0xFFFFFFFF)) & 1) === 0))) { goto B115; }
$l29 = 84;
$l30 = 21504;
$l31 = 5505024;
goto B113;
B117:
$l26 = (namespace\__loadI32($l12 + 3039));
B116:
$l31 = (namespace\__loadI32($l12 + 3052));
$l28 = $l31 & 4278190080;
$l20 = 0;
$l22 = 4285953654;
goto B114;
B115:
$l31 = (namespace\__loadI32($l25));
$l28 = $l31 & 4278190080;
B114:
$l30 = $l31;
$l29 = $l31;
B113:
$l32 = (($l29 & 255) | (($l30 & 65280) | ($l31 & 16711680))) | $l28;
namespace\__storeI32($l7 + 16252, $l32);
if ((($l20 === 0))) { goto B223; }
$l27 = 4290290580;
$l33 = 1299609206;
goto B222;
B223:
$l33 = 4285953654;
if (((namespace\__loadI328U($l12 + 3038)))) { goto B231; }
$l27 = 4294931712;
goto B222;
B231:
$l27 = (namespace\__loadI32($l12 + 3039));
B222:
$l34 = (F1339::run($l2, $l13, $l15));
$l25 = (namespace\f63(1239344, ($l7 + 16352) & 0xFFFFFFFF));
if ((($l9 < 1))) { goto B245; }
namespace\f64(($l7 + 16352) & 0xFFFFFFFF);
B245:
$t57 = $l25;
if ($t57 === 0) { goto B254; } elseif ($t57 === 1) { goto B253; } elseif ($t57 === 2) { goto B252; } elseif ($t57 === 3) { goto B251; } else { goto B250; }
B254:
F285::run(($l7 + 512) & 0xFFFFFFFF, $l8, $l3, 1247072);
if (((namespace\__loadI328U($l7 + 512)))) { goto B69; }
$l21 = 0;
$l9 = 4;
$l25 = 0;
$l35 = 1050546;
goto B68;
B253:
$l25 = (F1363::run($l8, $l3, 1239680, 20));
$l27 = (F1363::run($l8, $l3, 1239800, 2));
$l36 = (F1240::run($l2, $l13, $l12));
$l14 = (namespace\__loadF64($l7 + 16320));
$l37 = (namespace\__loadF64($l7 + 16336));
$l17 = (namespace\__loadF64($l7 + 16328));
$l38 = (namespace\__loadF64($l7 + 16344));
$t67 = namespace\__loadF64($l12 + 2848);
$t68 = namespace\__loadI328U($l12 + 3126);
$t69 = namespace\__loadI328U($l12 + 3127);
$l39 = (F1250::run($l2, $l13, 1244864, $l15, $t67, $t68, $t69));
$l40 = (float)$l27;
$l41 = (($l37 > (0.0))) ? $l37 : (1.5);
$l34 = (($l14 > (0.0))) ? $l14 : (1.5);
$t71 = namespace\__loadF64($l7 + 16296);
$t72 = namespace\__loadF64($l7 + 16312);
$l42 = (($l17 > (0.0))) ? $l17 : (1.5);
$l43 = (($l38 > (0.0))) ? $l38 : (1.5);
$l14 = $l39 * (1.3333333333333333);
$l14 = $t71 + ($t72 + ($l42 + ($l43 + ((((\floor((((($l14 > (1.0))) ? $l14 : (($l15 * (1.3333333333333333)) * (0.6))) + (0.5)))) * ((float)$l25)) + (15.0)) * (0.75)))));
if ((($l14 < $l4))) { goto B77; }
if ((($l4 != $l4))) { goto B77; }
$l37 = $l4;
if ((($l14 != $l4))) { goto B76; }
$l37 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
goto B76;
B252:
$l44 = (F1019::run($l8, $l3, 1244840));
$l45 = (F1363::run($l8, $l3, 1245032, 0));
namespace\__zero24($l7 + 4480);
namespace\__storeI64($l7 + 4460, 0);
namespace\__storeI32($l7 + 4456, 1098293);
namespace\__storeI64($l7 + 4468, 0);
namespace\__storeI32($l7 + 4476, 0);
namespace\__storeI64($l7 + 4436, 0);
namespace\__storeI32($l7 + 4432, 1098293);
namespace\__storeI64($l7 + 4444, 0);
namespace\__storeI32($l7 + 4452, 0);
$l25 = 4294967295;
$l21 = (namespace\__loadI64($l1 + 2648));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B322; }
$l25 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
B322:
goto B72;
B251:
$l14 = (F2545::run(($l12 + 1472) & 0xFFFFFFFF, $l4, 20.0, 120.0));
$l4 = (F2545::run(($l12 + 1496) & 0xFFFFFFFF, $l5, 4.5, 12.0));
F2273::run(($l7 + 472) & 0xFFFFFFFF, $l8, $l3, 1239824);
$l11 = (namespace\__loadI64($l7 + 480));
$l9 = (namespace\__loadI64($l7 + 472));
F2273::run(($l7 + 456) & 0xFFFFFFFF, $l8, $l3, 1239848);
$l21 = (namespace\__loadI64($l7 + 456));
$l15 = 0.0;
$l37 = (($l4 < (4.5))) ? $l4 : (4.5);
$l36 = ($l4 - $l37) * (0.5);
if (((((int)(($l36 >= (0.0)))) === 0))) { goto B346; }
$l15 = $l36;
if ((($l36 != (0.0)))) { goto B346; }
$l15 = 0.0;
B346:
$l46 = (namespace\__loadI64($l7 + 464));
namespace\__storeF64($l7 + 3000, $l37);
namespace\__storeF64($l7 + 2992, $l14);
namespace\__storeF64($l7 + 2984, $l15);
namespace\__storeI64($l7 + 2976, 0);
namespace\__storeI64($l7 + 2952, 0);
namespace\__storeI64($l7 + 2960, 0);
namespace\__storeI64($l7 + 2968, 0);
$l17 = $l37 * (0.5);
F1399::run(($l7 + 2952) & 0xFFFFFFFF, 0.0, $l15, $l14, $l37, $l17, 4293914607);
if ((($l21 === 1))) { goto B74; }
goto B75;
B250:
$l15 = (F2545::run(($l12 + 1472) & 0xFFFFFFFF, $l4, 20.0, 100.0));
$l4 = (F2545::run(($l12 + 1496) & 0xFFFFFFFF, $l5, 4.5, 12.0));
F2273::run(($l7 + 96) & 0xFFFFFFFF, $l8, $l3, 1239368);
$l14 = (namespace\__loadF64($l7 + 104));
$l21 = (namespace\__loadI64($l7 + 96));
F2273::run(($l7 + 80) & 0xFFFFFFFF, $l8, $l3, 1239824);
$l37 = (namespace\__loadF64($l7 + 88));
$l9 = (namespace\__loadI64($l7 + 80));
F2273::run(($l7 + 64) & 0xFFFFFFFF, $l8, $l3, 1239848);
$l38 = 0.0;
$l14 = (($l21 === 0)) ? (0.0) : $l14;
$t97 = namespace\__loadF64($l7 + 72);
$l5 = (((namespace\__loadI64($l7 + 64)) === 0)) ? $l14 : $t97;
$l36 = $l14;
$l37 = (($l9 === 0)) ? (1.0) : $l37;
if ((($l14 > $l37))) { goto B392; }
$l36 = $l14;
if ((($l37 != $l37))) { goto B392; }
$l36 = $l37;
if ((($l14 != $l37))) { goto B392; }
$l36 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l37))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
B392:
$l5 = (namespace\f290($l5, $l14, $l36));
if (((((int)(($l37 > $l14))) === 0))) { goto B406; }
$l38 = (namespace\f290(namespace\__fdiv(($l5 - $l14), ($l37 - $l14)), 0.0, 1.0));
B406:
F2273::run(($l7 + 48) & 0xFFFFFFFF, $l8, $l3, 1239776);
$t105 = namespace\__loadF64($l7 + 56);
$l36 = (namespace\f290((((namespace\__loadI64($l7 + 48)) === 0)) ? $l14 : $t105, $l14, $l37));
F2273::run(($l7 + 32) & 0xFFFFFFFF, $l8, $l3, 1239488);
$t108 = namespace\__loadF64($l7 + 40);
$l17 = (namespace\f290((((namespace\__loadI64($l7 + 32)) === 0)) ? $l37 : $t108, $l36, $l37));
F2273::run(($l7 + 16) & 0xFFFFFFFF, $l8, $l3, 1239464);
$t111 = namespace\__loadF64($l7 + 24);
$l14 = (namespace\f290((((namespace\__loadI64($l7 + 16)) === 0)) ? (($l14 + $l37) * (0.5)) : $t111, $l14, $l37));
if (((((int)(($l14 < $l36))) === 0))) { goto B423; }
if ((($l5 <= $l36))) { goto B79; }
if (((((int)(($l5 <= $l17))) === 0))) { goto B81; }
goto B80;
B423:
if ((($l14 > $l17))) { goto B82; }
$l27 = (($l5 >= $l36)) ? ((($l5 <= $l17)) ? 4279270416 : 4278237695) : 4278237695;
goto B78;
B85:
namespace\f48(569605648, 11);
namespace\__trap();
B84:
namespace\f48(569605648, 79);
namespace\__trap();
B83:
namespace\f48(569605648, 121);
namespace\__trap();
B82:
if ((($l5 >= $l17))) { goto B79; }
if ((($l5 >= $l36))) { goto B80; }
B81:
$l27 = 4278270936;
goto B78;
B80:
$l27 = 4278237695;
goto B78;
B79:
$l27 = 4279270416;
B78:
$l17 = 0.0;
$l14 = 0.0;
$l37 = (($l4 < (4.5))) ? $l4 : (4.5);
$l36 = ($l4 - $l37) * (0.5);
if (((((int)(($l36 >= (0.0)))) === 0))) { goto B465; }
$l14 = $l36;
if ((($l36 != (0.0)))) { goto B465; }
$l14 = 0.0;
B465:
namespace\__storeF64($l7 + 2944, $l37);
namespace\__storeF64($l7 + 2936, $l15);
namespace\__storeF64($l7 + 2928, $l14);
namespace\__storeI64($l7 + 2920, 0);
namespace\__storeI64($l7 + 2896, 0);
namespace\__storeI64($l7 + 2904, 0);
namespace\__storeI64($l7 + 2912, 0);
F2477::run(($l7 + 2896) & 0xFFFFFFFF);
F2478::run(($l7 + 2896) & 0xFFFFFFFF, ($l7 + 2920) & 0xFFFFFFFF, 0.0);
F2478::run(($l7 + 2896) & 0xFFFFFFFF, ($l7 + 2920) & 0xFFFFFFFF, $l37 * (0.5));
namespace\__storeI64($l7 + 520, 4607182418800017408);
namespace\__storeI328($l7 + 512, 5);
F955::run(($l7 + 2896) & 0xFFFFFFFF, ($l7 + 512) & 0xFFFFFFFF);
F1399::run(($l7 + 2896) & 0xFFFFFFFF, 0.0, $l14, $l15, $l37, 0.0, 4293914607);
namespace\__storeI328($l7 + 2680, 0);
namespace\__storeI328($l7 + 2280, 0);
namespace\__storeI328($l7 + 2600, 0);
namespace\__storeI328($l7 + 2760, 0);
namespace\__storeI328($l7 + 2440, 0);
$l26 = ($l7 + 2800) & 0xFFFFFFFF;
namespace\__fill($__bloodpdfEngineM, $l26, 0, 48);
namespace\__storeI64($l7 + 2885, 0);
namespace\__storeI64($l7 + 2880, 0);
namespace\__storeI64($l7 + 2872, 4607182418800017408);
namespace\__storeI64($l7 + 2864, 4607182418800017408);
namespace\__storeI64($l7 + 2856, 0);
namespace\__storeI64($l7 + 2848, 4607182418800017408);
namespace\__storeI328($l7 + 2893, 0);
namespace\__storeI328($l7 + 2890, 1);
namespace\__storeI32($l7 + 2881, 1299609206);
namespace\__storeI328($l7 + 2880, 1);
namespace\f70($l7, 0, 4, 0, 56, 1139211297);
$l21 = (namespace\__loadI64($l7 + 8));
$l25 = (namespace\__loadI32($l7));
namespace\__storeF64($l25 + 16, $l14);
namespace\__storeI64($l25 + 8, 0);
namespace\__storeI328($l25, 0);
namespace\__storeI328((($l25 + 224) & 0xFFFFFFFF), 3);
$l36 = $l37 + $l14;
namespace\__storeF64((($l25 + 184) & 0xFFFFFFFF), $l36);
namespace\__storeI64((($l25 + 176) & 0xFFFFFFFF), 0);
namespace\__storeI328((($l25 + 168) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l25 + 128) & 0xFFFFFFFF), $l36);
namespace\__storeF64((($l25 + 120) & 0xFFFFFFFF), $l15);
namespace\__storeI328((($l25 + 112) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l25 + 72) & 0xFFFFFFFF), $l14);
namespace\__storeF64((($l25 + 64) & 0xFFFFFFFF), $l15);
namespace\__storeI328((($l25 + 56) & 0xFFFFFFFF), 1);
namespace\__storeI64($l7 + 2808, 5);
namespace\__storeI32($l7 + 2804, 0);
namespace\__storeI64($l7 + 2816, $l21);
namespace\__storeI32($l7 + 2800, $l25);
$l36 = $l15 + (-1.5);
if (((((int)(($l36 >= (0.0)))) === 0))) { goto B529; }
$l17 = $l36;
if ((($l36 != (0.0)))) { goto B529; }
$l17 = 0.0;
B529:
$l5 = $l14 + (0.75);
$l34 = 0.0;
$l16 = 0.0;
$l14 = $l37 + (-1.5);
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B541; }
$l16 = $l14;
if ((($l14 != (0.0)))) { goto B541; }
$l16 = 0.0;
B541:
F2522::run($l26, 0.75, $l5, $l17, $l16);
F1400::run(($l7 + 2896) & 0xFFFFFFFF, ($l7 + 2280) & 0xFFFFFFFF);
namespace\__storeI328($l7 + 512, 6);
F955::run(($l7 + 2896) & 0xFFFFFFFF, ($l7 + 512) & 0xFFFFFFFF);
F2479::run(($l7 + 2896) & 0xFFFFFFFF);
$l37 = ($l15 * (1.3333333333333333)) + (-2.0);
if (((((int)(($l37 >= (0.0)))) === 0))) { goto B555; }
$l34 = $l37;
if ((($l37 != (0.0)))) { goto B555; }
$l34 = 0.0;
B555:
$l17 = \floor((($l38 * $l34) + (0.25)));
$l37 = 1.0;
if ((($l14 < (1.0)))) { goto B566; }
$l37 = $l14;
if ((($l14 != (1.0)))) { goto B566; }
$l37 = 1.0;
B566:
$l17 = $l17 * (0.75);
$l14 = 0.0;
if (((((int)(($l36 >= (0.0)))) === 0))) { goto B576; }
$l14 = $l36;
if ((($l36 != (0.0)))) { goto B576; }
$l14 = 0.0;
B576:
namespace\__storeF64($l7 + 1208, $l14);
namespace\__storeF64($l7 + 1200, $l5);
namespace\__storeI64($l7 + 1192, 4604930618986332160);
namespace\__storeF64($l7 + 1216, $l37);
F2476::run(($l7 + 2896) & 0xFFFFFFFF, ($l7 + 1192) & 0xFFFFFFFF, $l37 * (0.5), $l17, $l27);
F1157::run($l0, $l1, $l3, $l10, ($l7 + 16256) & 0xFFFFFFFF, $l15, $l4, ($l7 + 2896) & 0xFFFFFFFF, $l6);
goto B67;
B77:
$l37 = $l14;
B76:
$l38 = (F2545::run(($l12 + 1472) & 0xFFFFFFFF, $l4, 30.0, $l37));
$t135 = namespace\__loadF64($l7 + 16288);
$t136 = namespace\__loadF64($l7 + 16304);
$l39 = (F2545::run(($l12 + 1496) & 0xFFFFFFFF, $l5, 16.0, (((($l36 * $l40) + $l34) + $l41) + $t135) + $t136));
$l35 = (F2546::run($l12, $l20));
if (((($l35 & 1) === 0))) { goto B71; }
F2547::run(($l7 + 7904) & 0xFFFFFFFF, $l1, $l10, 1);
goto B70;
B75:
$l36 = $l37;
$l5 = (\floor(((($l14 * (1.3333333333333333)) * (0.2)) + (0.5)))) * (0.75);
if ((($l37 > $l5))) { goto B608; }
$l36 = $l37;
if ((($l5 != $l5))) { goto B608; }
if ((($l37 == $l5))) { goto B615; }
$l36 = $l5;
goto B608;
B615:
$l36 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) & (\unpack('q', \pack('e', $l37))[1]))))[1];
B608:
if ((($l36 < $l14))) { goto B624; }
if ((($l14 != $l14))) { goto B624; }
$l5 = $l14;
if ((($l36 != $l14))) { goto B623; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l36))[1]))))[1];
goto B623;
B624:
$l5 = $l36;
B623:
F1399::run(($l7 + 2952) & 0xFFFFFFFF, 0.0, $l15, $l5, $l37, $l17, $l27);
goto B73;
B74:
$l5 = 0.001;
$l36 = (($l9 === 0)) ? (1.0) : (\unpack('e', \pack('q', $l11))[1]);
if ((($l36 < (0.001)))) { goto B641; }
if ((($l36 != $l36))) { goto B641; }
$l5 = $l36;
if ((($l36 != (0.001)))) { goto B641; }
$l5 = 0.001;
B641:
$t149 = namespace\f290(namespace\__fdiv((\unpack('e', \pack('q', $l46))[1]), $l5), 0.0, 1.0);
F2476::run(($l7 + 2952) & 0xFFFFFFFF, ($l7 + 2976) & 0xFFFFFFFF, $l17, (\floor(((($l14 * (1.3333333333333333)) * $t149) + (1.0E-9)))) * (0.75), $l27);
B73:
$l34 = 1.0;
$l36 = 1.0;
$l5 = $l14 + (-0.75);
if ((($l5 < (1.0)))) { goto B657; }
$l36 = 1.0;
if ((($l5 != $l5))) { goto B657; }
$l36 = $l5;
if ((($l5 != (1.0)))) { goto B657; }
$l36 = 1.0;
B657:
$l37 = $l37 + (-0.75);
if ((($l37 < (1.0)))) { goto B669; }
$l34 = $l37;
if ((($l37 != (1.0)))) { goto B669; }
$l34 = 1.0;
B669:
$l15 = $l15 + (0.375);
$l37 = 0.0;
$l5 = $l17 + (-0.375);
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B680; }
$l37 = $l5;
if ((($l5 != (0.0)))) { goto B680; }
$l37 = 0.0;
B680:
F2548::run(($l7 + 2952) & 0xFFFFFFFF, 0.375, $l15, $l36, $l34, $l37, 2155247222);
F1157::run($l0, $l1, $l3, $l10, ($l7 + 16256) & 0xFFFFFFFF, $l14, $l4, ($l7 + 2952) & 0xFFFFFFFF, $l6);
goto B67;
B72:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l25 === 4294967295))) { goto B701; }
$l9 = $l25;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B698; }
$t159 = namespace\__loadI32($l1 + 2640);
$l23 = (($l25 * 28) & 0xFFFFFFFF);
if ((((namespace\__loadI328U((($t159 + $l23) & 0xFFFFFFFF) + 26)) !== 1))) { goto B695; }
if (((F536::run($l8, $l25, 1248704)) & 1)) { goto B712; }
if (((((F536::run($l8, $l25, 1249400)) & 1) === 0))) { goto B695; }
B712:
$l22 = (F536::run($l8, $l25, 1249400));
$l24 = $l22 & 1;
if (($l24)) { goto B720; }
$l26 = $l25;
goto B700;
B720:
F285::run(($l7 + 512) & 0xFFFFFFFF, $l8, $l25, 1247240);
if ((((namespace\__loadI328U($l7 + 512)) === 1))) { goto B731; }
$l21 = 0;
$l27 = 0;
$l26 = 1098293;
$l11 = 0;
goto B730;
B731:
$l11 = (namespace\__loadI64($l7 + 536));
$l21 = (namespace\__loadI64($l7 + 528));
$l27 = (namespace\__loadI32($l7 + 524));
$l26 = (namespace\__loadI32($l7 + 520));
B730:
namespace\__storeI64($l7 + 1520, $l11);
namespace\__storeI64($l7 + 1512, $l21);
namespace\__storeI32($l7 + 1508, $l27);
namespace\__storeI32($l7 + 1504, $l26);
namespace\f65(($l7 + 432) & 0xFFFFFFFF, ($l7 + 1504) & 0xFFFFFFFF);
$l21 = (namespace\__loadI64($l7 + 448));
namespace\__storeI64($l7 + 4424, $l21);
$l11 = (namespace\__loadI64($l7 + 440));
namespace\__storeI64($l7 + 4416, $l11);
namespace\__storeI64($l7 + 4408, (namespace\__loadI64($l7 + 432)));
if ((((namespace\__loadI64($l7 + 1520)) < 1))) { goto B763; }
namespace\f64(($l7 + 1504) & 0xFFFFFFFF);
B763:
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l11) === 0))) { goto B770; }
$l27 = (F247::run(($l7 + 4480) & 0xFFFFFFFF, 32, 1139211297));
namespace\__storeI328($l27 + 26, 0);
namespace\__storeI3216($l27 + 24, 256);
namespace\__storeI64($l27 + 16, (namespace\__loadI64($l7 + 4424)));
namespace\__storeI64($l27 + 8, (namespace\__loadI64($l7 + 4416)));
namespace\__storeI64($l27, (namespace\__loadI64($l7 + 4408)));
goto B769;
B770:
if ((($l21 < 1))) { goto B769; }
namespace\f64(($l7 + 4408) & 0xFFFFFFFF);
B769:
$l26 = 4294967295;
$t185 = namespace\__loadI64($l1 + 2648);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t185 ^ \PHP_INT_MIN)))) { goto B700; }
$l35 = 4;
$l27 = 0;
goto B699;
B701:
if ((($l44 ^ 4294967295) & ((int)(($l45 < 2))))) { goto B797; }
if ((((namespace\__loadI64($l7 + 4448)) < 1))) { goto B800; }
namespace\f64(($l7 + 4432) & 0xFFFFFFFF);
B800:
if ((((namespace\__loadI64($l7 + 4472)) < 1))) { goto B806; }
namespace\f64(($l7 + 4456) & 0xFFFFFFFF);
B806:
$l14 = 24.0;
$t192 = namespace\__loadI32($l12 + 1976);
$t193 = namespace\__loadI64((($l12 + 1984) & 0xFFFFFFFF));
$t194 = namespace\__loadI328U($l12 + 3073);
$t195 = namespace\__loadF64($l12 + 2984);
$l8 = (F1239::run($l2, $t192, $t193, 700, $t194, $t195));
$l46 = (namespace\__loadI64($l7 + 4488));
$l21 = $l46;
$l26 = (namespace\__loadI32($l7 + 4480));
$l25 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B825; }
$t200 = namespace\__loadI328U((($l25 + 26) & 0xFFFFFFFF));
$t201 = namespace\__loadI328U((($l25 + 25) & 0xFFFFFFFF));
$t202 = namespace\__loadF64($l12 + 2848);
$t203 = namespace\__loadI328U($l12 + 3126);
$t204 = namespace\__loadI328U($l12 + 3127);
$t205 = F1250::run($l2, ($t201) ? $l8 : $l13, $l25, $l15, $t202, $t203, $t204);
$l37 = ((($t200) ? (15.0) : (1.5)) + $t205) + (1.5);
$l14 = (($l37 > $l14)) ? $l37 : $l14;
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l25 = ($l25 + 32) & 0xFFFFFFFF;
continue 1;
}
B825:
namespace\__storeI64($l7 + 4376, (namespace\__loadI64($l12 + 1488)));
namespace\__storeI64($l7 + 4368, (namespace\__loadI64($l12 + 1480)));
namespace\__storeI64($l7 + 4360, (namespace\__loadI64($l12 + 1472)));
namespace\__storeI64($l7 + 4336, (namespace\__loadI64($l12 + 1496)));
namespace\__storeI64($l7 + 4344, (namespace\__loadI64($l12 + 1504)));
namespace\__storeI64($l7 + 4352, (namespace\__loadI64($l12 + 1512)));
$l12 = (F2546::run($l12, $l20));
if (((($l12 & 1) === 0))) { goto B856; }
F2547::run(($l7 + 4320) & 0xFFFFFFFF, $l1, $l10, 0);
goto B855;
B856:
F1960::run(($l7 + 4320) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16288) & 0xFFFFFFFF, 4294967295, $l33, 1.5, 1);
B855:
$l40 = (namespace\__loadF64($l7 + 4328));
$l10 = (namespace\__loadI32($l7 + 4320));
$l42 = (namespace\__loadF64($l7 + 16304));
$l17 = (namespace\__loadF64($l7 + 16288));
namespace\f562(($l7 + 296) & 0xFFFFFFFF, ($l7 + 4360) & 0xFFFFFFFF, $l4);
$l38 = (namespace\__loadF64($l7 + 16312));
$l47 = (namespace\__loadF64($l7 + 16296));
$l36 = $l38 + $l47;
if ((((namespace\__loadI64($l7 + 296)) !== 1))) { goto B881; }
$l39 = 24.0;
$l21 = (namespace\__loadI64($l7 + 304));
$l14 = \unpack('e', \pack('q', $l21))[1];
if ((($l14 < (24.0)))) { goto B880; }
if ((($l14 != $l14))) { goto B880; }
$l39 = $l14;
if ((($l14 != (24.0)))) { goto B880; }
$l39 = \unpack('e', \pack('q', ($l21 & 4627448617123184640)))[1];
goto B880;
B881:
$l37 = 46.5;
$l14 = $l14 + (11.25);
if ((($l14 < (46.5)))) { goto B900; }
if ((($l14 != $l14))) { goto B900; }
$l37 = $l14;
if ((($l14 != (46.5)))) { goto B900; }
$l37 = 46.5;
B900:
$l39 = $l36 + $l37;
if ((($l39 < $l4))) { goto B880; }
if ((($l4 != $l4))) { goto B880; }
if ((($l39 == $l4))) { goto B916; }
$l39 = $l4;
goto B880;
B916:
$l39 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l39))[1]))))[1];
B880:
$l35 = ($l45) ? $l45 : 4;
$l14 = $l34 + (0.75);
$l37 = $l17 + $l42;
namespace\f562(($l7 + 280) & 0xFFFFFFFF, ($l7 + 4336) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l7 + 280)) !== 1))) { goto B929; }
$l34 = $l14;
$l21 = (namespace\__loadI64($l7 + 288));
$l4 = \unpack('e', \pack('q', $l21))[1];
if ((($l14 > $l4))) { goto B928; }
$l34 = $l14;
if ((($l4 != $l4))) { goto B928; }
$l34 = $l4;
if ((($l14 != $l4))) { goto B928; }
$l34 = \unpack('e', \pack('q', ($l21 & (\unpack('q', \pack('e', $l14))[1]))))[1];
goto B928;
B929:
$l34 = ($l14 * ((float)$l35)) + $l37;
B928:
$l43 = 0.0;
$l41 = 0.0;
$l4 = $l39 - $l36;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B952; }
$l41 = $l4;
if ((($l4 != (0.0)))) { goto B952; }
$l41 = 0.0;
B952:
$l21 = $l35;
$l37 = $l34 - $l37;
if (((((int)(($l37 >= (0.0)))) === 0))) { goto B962; }
$l43 = $l37;
if ((($l37 != (0.0)))) { goto B962; }
$l43 = 0.0;
B962:
namespace\__storeI64($l7 + 4296, 0);
namespace\__storeI64($l7 + 4304, 0);
namespace\__storeI64($l7 + 4312, 0);
$l37 = (\floor(((namespace\__fdiv($l41, (0.75))) + (1.0E-6)))) * (0.75);
$l25 = ((int)((($l21 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN)))) & ((int)(($l37 > (19.25))));
$l45 = (namespace\__loadI32($l1 + 2992));
$l27 = $l12 & 1;
if ((($l27 === 0))) { goto B978; }
F2286::run(($l7 + 4296) & 0xFFFFFFFF, $l36 + $l37, $l34, 0.75, $l33);
B978:
$l4 = $l37 + (-11.25);
$l36 = ($l27) ? $l17 : (0.0);
$l5 = ($l27) ? $l38 : (0.0);
if ((($l25 === 0))) { goto B987; }
$l48 = ($l5 + $l37) + (-11.25);
F2477::run(($l7 + 4296) & 0xFFFFFFFF);
if (($l12 & 1)) { goto B993; }
$l49 = $l43 + (0.375);
goto B992;
B993:
namespace\__storeF64($l7 + 1456, $l17);
namespace\__storeF64($l7 + 1448, $l38);
$l49 = $l43 + (0.375);
namespace\__storeF64($l7 + 1472, $l49);
namespace\__storeF64($l7 + 1464, $l37 + (0.375));
F2478::run(($l7 + 4296) & 0xFFFFFFFF, ($l7 + 1448) & 0xFFFFFFFF, 1.125);
B992:
namespace\__storeF64($l7 + 1440, $l49);
namespace\__storeI64($l7 + 1432, 4622733911263281152);
namespace\__storeF64($l7 + 1424, $l36);
namespace\__storeF64($l7 + 1416, $l48);
F2478::run(($l7 + 4296) & 0xFFFFFFFF, ($l7 + 1416) & 0xFFFFFFFF, 0.0);
F2510::run(($l7 + 4296) & 0xFFFFFFFF, $l48, $l36, 11.625, $l49, 4294638330);
F2510::run(($l7 + 4296) & 0xFFFFFFFF, $l48, $l36, 0.75, $l43, 4293454056);
F1399::run(($l7 + 4296) & 0xFFFFFFFF, ($l48 + (11.25)) + (-0.75), $l36, 0.75, $l43, 0.0, 4293783021);
$l49 = 1.0;
$l50 = (namespace\__fdiv($l43, (0.75))) + (-8.0);
if ((($l50 < (1.0)))) { goto B1015; }
$l49 = $l50;
if ((($l50 != (1.0)))) { goto B1015; }
$l49 = 1.0;
B1015:
$l50 = 8.0;
$l49 = (\floor((((namespace\__fdiv(((float)$l35), (namespace\__u64tof($l46)))) * $l49) + (0.5)))) * (0.75);
if ((($l49 < (8.0)))) { goto B1025; }
if ((($l49 != $l49))) { goto B1025; }
$l50 = $l49;
if ((($l49 != (8.0)))) { goto B1025; }
$l50 = 8.0;
B1025:
F1399::run(($l7 + 4296) & 0xFFFFFFFF, $l48 + (3.0), $l36 + (2.25), 6.0, $l50, 3.0, 973078528);
F2479::run(($l7 + 4296) & 0xFFFFFFFF);
B987:
$l4 = ($l25) ? $l4 : $l37;
if (((($l12 & 1) === 0))) { goto B1040; }
F2477::run(($l7 + 4296) & 0xFFFFFFFF);
namespace\__storeF64($l7 + 1408, $l43);
namespace\__storeF64($l7 + 1400, $l37);
namespace\__storeF64($l7 + 1392, $l17);
namespace\__storeF64($l7 + 1384, $l38);
F2478::run(($l7 + 4296) & 0xFFFFFFFF, ($l7 + 1384) & 0xFFFFFFFF, 0.75);
namespace\__storeF64($l7 + 1376, $l43);
namespace\__storeF64($l7 + 1368, $l4);
namespace\__storeF64($l7 + 1360, $l17);
namespace\__storeF64($l7 + 1352, $l38);
F2478::run(($l7 + 4296) & 0xFFFFFFFF, ($l7 + 1352) & 0xFFFFFFFF, 0.0);
B1040:
$l33 = ($l1 + 2776) & 0xFFFFFFFF;
F1399::run(($l7 + 4296) & 0xFFFFFFFF, $l5 + (-0.75), $l36 + (-0.75), $l4 + (0.75), $l43 + (1.5), 0.0, 4294967295);
$l11 = ((($l46 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? $l46 : $l21;
$l21 = 0;
$l31 = (($l29 & 255) | (($l30 & 65280) | ($l31 & 16711680))) ? $l32 : ((($l28 !== 4278190080)) ? $l32 : 4279242768);
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l27 = ((($l21 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l21))) { goto B1061; }
$l37 = $l14 * (namespace\__u64tof($l21));
$l25 = ($l26 + $l27) & 0xFFFFFFFF;
$l35 = (namespace\__loadI328U((($l25 + 26) & 0xFFFFFFFF)));
$t254 = namespace\__loadI328U((($l25 + 24) & 0xFFFFFFFF));
$l22 = (namespace\__loadI328U((($l25 + 25) & 0xFFFFFFFF)));
$l23 = ($t254 & ($l22 ^ 1)) & 1;
if ((($l23 === 0))) { goto B1073; }
F1399::run(($l7 + 4296) & 0xFFFFFFFF, $l5, $l36 + $l37, $l4, $l14, 0.0, 4291743438);
B1073:
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l27 = ($l27 + 32) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64((($l25 + 16) & 0xFFFFFFFF)));
$t258 = namespace\__loadI64((($l25 + 8) & 0xFFFFFFFF));
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t258) === 0))) { continue 1; }
break;
}
namespace\__storeI32($l7 + 4292, ($l20) ? $l32 : (($l23) ? $l31 : $l32));
$t260 = F121::run($l2, $l33, ($l22 & 1) ? $l8 : $l13, ((($l26 + $l27) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF, $l15, ($l7 + 4292) & 0xFFFFFFFF, (($l35 & 1) ? (15.0) : (1.5)) + $l38, $l16 + ($l37 + $l17), $l40, 0.0, 1, $l19, $l18, 0);
$l24 = (($l24 & 65535) + 1) & 0xFFFFFFFF;
if (((($l24 & 65535) === $l24))) { continue 1; }
break;
}
namespace\f45(569605648, 2748);
namespace\__trap();
B1061:
$t262 = namespace\__loadI64($l7 + 4496);
F468::run($l26, $l46, $t262);
if (($l12 & 1)) { goto B697; }
namespace\__zero24($l7 + 4264);
namespace\__storeI64($l7 + 4256, 0);
namespace\__storeI64($l7 + 2168, (namespace\__loadI64($l7 + 16288)));
namespace\__storeI64($l7 + 2176, (namespace\__loadI64($l7 + 16296)));
namespace\__storeI64($l7 + 2184, (namespace\__loadI64($l7 + 16304)));
namespace\__storeI64($l7 + 2192, (namespace\__loadI64($l7 + 16312)));
goto B696;
B797:
$l21 = (namespace\__loadI64($l7 + 4472));
$t269 = namespace\__loadI64($l7 + 4464);
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t269) === 0))) { goto B1121; }
$l25 = ($l7 + 4456) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l7 + 4448)) < 1))) { goto B1119; }
$l27 = ($l7 + 4432) & 0xFFFFFFFF;
goto B1120;
B1121:
$l25 = ($l7 + 4432) & 0xFFFFFFFF;
if ((($l21 < 1))) { goto B1119; }
$l27 = ($l7 + 4456) & 0xFFFFFFFF;
B1120:
namespace\f64($l27);
B1119:
$l21 = (namespace\__loadI64($l25));
$l9 = (namespace\__loadI64($l25 + 8));
namespace\__storeI64($l7 + 4136, (namespace\__loadI64($l25 + 16)));
namespace\__storeI64($l7 + 4128, $l9);
namespace\__storeI64($l7 + 4120, $l21);
$t277 = namespace\__loadF64($l12 + 2848);
$t278 = namespace\__loadI328U($l12 + 3126);
$t279 = namespace\__loadI328U($l12 + 3127);
$l36 = (F1250::run($l2, $l13, 1245176, $l15, $t277, $t278, $t279)) * (4.0);
$l21 = 0;
$t281 = namespace\__loadF64($l12 + 2848);
$t282 = namespace\__loadI328U($l12 + 3126);
$t283 = namespace\__loadI328U($l12 + 3127);
$l14 = (F1250::run($l2, $l13, ($l7 + 4120) & 0xFFFFFFFF, $l15, $t281, $t282, $t283));
$l26 = (namespace\__loadI32($l7 + 4480));
$l9 = (namespace\__loadI64($l7 + 4488));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l25 = ((($l21 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l21))) { goto B1168; }
$l27 = ($l26 + $l25) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l27 + 25) & 0xFFFFFFFF))))) { goto B1173; }
$t290 = namespace\__loadI328U((($l27 + 26) & 0xFFFFFFFF));
$t291 = namespace\__loadF64($l12 + 2848);
$t292 = namespace\__loadI328U($l12 + 3126);
$t293 = namespace\__loadI328U($l12 + 3127);
$t294 = F1250::run($l2, $l13, $l27, $l15, $t291, $t292, $t293);
$l37 = (($t290) ? $l36 : (0.0)) + $t294;
if ((($l37 > $l14))) { goto B1167; }
B1173:
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l25 = ($l25 + 32) & 0xFFFFFFFF;
continue 1;
}
B1168:
$t296 = namespace\__loadI64($l7 + 4496);
F468::run($l26, $l9, $t296);
$l47 = (namespace\__loadF64($l7 + 16320));
$l48 = (namespace\__loadF64($l7 + 16336));
namespace\f562(($l7 + 368) & 0xFFFFFFFF, ($l12 + 1472) & 0xFFFFFFFF, $l4);
$l37 = (namespace\__loadF64($l7 + 16344));
$l39 = (($l37 > (3.0))) ? $l37 : (3.0);
$l37 = (namespace\__loadF64($l7 + 16328));
$l41 = (($l37 > (12.375))) ? $l37 : (12.375);
if ((((namespace\__loadI64($l7 + 368)) === 1))) { goto B1206; }
$l37 = 23.25;
$t303 = namespace\__loadF64($l7 + 16312);
$t304 = $l41 + ($l14 + $l39);
$l14 = $t303;
$l36 = (namespace\__loadF64($l7 + 16296));
$l38 = $l14 + $l36;
$l14 = $t304 + ((($l14 == (0.0))) ? ((($l36 == (0.0))) ? (1.5) : $l38) : $l38);
if ((($l14 < (23.25)))) { goto B1211; }
if ((($l14 != $l14))) { goto B1211; }
$l37 = $l14;
if ((($l14 != (23.25)))) { goto B1211; }
$l37 = 23.25;
B1211:
$l38 = (\floor((($l37 * (1.3333333333333333)) + (0.5)))) * (0.75);
if ((($l38 < $l4))) { goto B1205; }
if ((($l4 != $l4))) { goto B1205; }
if ((($l38 == $l4))) { goto B1233; }
$l38 = $l4;
goto B1205;
B1233:
$l38 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l38))[1]))))[1];
goto B1205;
B1206:
$l38 = 30.0;
$l21 = (namespace\__loadI64($l7 + 376));
$l14 = \unpack('e', \pack('q', $l21))[1];
if ((($l14 < (30.0)))) { goto B1205; }
if ((($l14 != $l14))) { goto B1205; }
$l38 = $l14;
if ((($l14 != (30.0)))) { goto B1205; }
$l38 = \unpack('e', \pack('q', ($l21 & 4629137466983448576)))[1];
B1205:
namespace\f562(($l7 + 352) & 0xFFFFFFFF, ($l12 + 1496) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l7 + 352)) !== 1))) { goto B1257; }
$l5 = 12.0;
$l21 = (namespace\__loadI64($l7 + 360));
$l14 = \unpack('e', \pack('q', $l21))[1];
if ((($l14 < (12.0)))) { goto B1256; }
if ((($l14 != $l14))) { goto B1256; }
$l5 = $l14;
if ((($l14 != (12.0)))) { goto B1256; }
$l5 = \unpack('e', \pack('q', ($l21 & 4622945017495814144)))[1];
goto B1256;
B1257:
$l5 = 16.5;
$l14 = $l34 + (3.0);
if ((($l14 < (16.5)))) { goto B1256; }
if ((($l14 != $l14))) { goto B1256; }
$l5 = $l14;
if ((($l14 != (16.5)))) { goto B1256; }
$l5 = 16.5;
B1256:
$l8 = (F2546::run($l12, $l20));
if (((($l8 & 1) === 0))) { goto B1287; }
F2547::run(($l7 + 4104) & 0xFFFFFFFF, $l1, $l10, 1);
goto B1286;
B1287:
F1960::run(($l7 + 4104) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16288) & 0xFFFFFFFF, 4294967295, $l33, 1.5, 1);
B1286:
$l43 = 0.0;
$l34 = 0.0;
$l42 = (namespace\__loadF64($l7 + 16312));
$l49 = (namespace\__loadF64($l7 + 16296));
$l14 = ($l38 - $l42) - $l49;
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B1299; }
$l34 = $l14;
if ((($l14 != (0.0)))) { goto B1299; }
$l34 = 0.0;
B1299:
$l40 = (namespace\__loadF64($l7 + 16288));
$l50 = (namespace\__loadF64($l7 + 16304));
$l14 = ($l5 - $l40) - $l50;
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B1312; }
$l43 = $l14;
if ((($l14 != (0.0)))) { goto B1312; }
$l43 = 0.0;
B1312:
$l35 = (namespace\__loadI32($l7 + 4104));
$l21 = (namespace\__loadI64($l7 + 4136));
$t337 = namespace\__loadI64($l7 + 4128);
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t337) === 0))) { goto B1330; }
$t339 = namespace\__loadF64($l7 + 4112);
F1307::run(($l7 + 3792) & 0xFFFFFFFF, $l2, $l13, ($l7 + 4120) & 0xFFFFFFFF, $l15, ($l7 + 16252) & 0xFFFFFFFF, $l39 + $l42, (($l17 + ($l16 + $l43)) * (0.5)) + $l40, $t339, 0.0, $l19, $l18);
if ((((namespace\__loadI64($l7 + 4136)) < 1))) { goto B1338; }
namespace\f64(($l7 + 4120) & 0xFFFFFFFF);
B1338:
$l37 = 8.0;
$l14 = ($l34 - $l39) + (-11.0);
if ((($l14 < (8.0)))) { goto B1345; }
if ((($l14 != $l14))) { goto B1345; }
$l37 = $l14;
if ((($l14 != (8.0)))) { goto B1345; }
$l37 = 8.0;
B1345:
$l14 = (namespace\__loadF64($l7 + 4048));
if ((($l14 > ($l37 + (0.5))))) { goto B1329; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 1856) & 0xFFFFFFFF, ($l7 + 3792) & 0xFFFFFFFF, 312);
goto B1328;
B1330:
$l27 = 0;
$l26 = 0;
if ((($l21 < 1))) { goto B1327; }
namespace\f64(($l7 + 4120) & 0xFFFFFFFF);
$l26 = 0;
$l27 = 0;
goto B1327;
B1329:
if (((((int)(($l14 <= ($l37 + (0.01))))) === 0))) { goto B1372; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 1856) & 0xFFFFFFFF, ($l7 + 3792) & 0xFFFFFFFF, 312);
goto B1328;
B1372:
$l27 = (namespace\__loadI32($l7 + 4072));
$l25 = (F1457::run($l2, $l27));
namespace\__store24($l7 + 512, 0, 3, $l25);
$l4 = (namespace\__loadF64($l7 + 4024));
$l15 = (namespace\__loadF64($l7 + 4032));
$l36 = (F1250::run($l2, $l27, ($l7 + 512) & 0xFFFFFFFF, $l4, $l15, $l19, $l18));
if ((($l36 >= $l37))) { goto B1387; }
if (((namespace\__loadI328U($l7 + 4090)) & 1)) { goto B1387; }
F1067::run(($l7 + 16424) & 0xFFFFFFFF, ($l7 + 3912) & 0xFFFFFFFF);
namespace\__zero24($l7 + 16400);
$l14 = 0.0;
$l26 = ((int)(($l15 == (0.0)))) & ((int)((($l19 & 255) !== 1)));
$l21 = (namespace\__loadI64($l7 + 16432));
$l22 = (namespace\__loadI32($l7 + 16424));
$l25 = $l22;
goto B1386;
B1387:
$t359 = namespace\__loadF64($l7 + 4008);
$t360 = namespace\__loadF64($l7 + 4016);
F1307::run(($l7 + 1856) & 0xFFFFFFFF, $l2, $l27, ($l7 + 512) & 0xFFFFFFFF, $l4, ($l7 + 4085) & 0xFFFFFFFF, $t359, $t360, $l15, 0.0, $l19, $l18);
if ((((namespace\__loadI64($l7 + 528)) < 1))) { goto B1415; }
namespace\f64(($l7 + 512) & 0xFFFFFFFF);
B1415:
F120::run(($l7 + 3792) & 0xFFFFFFFF);
goto B1328;
B1386:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B1426; }
$t364 = namespace\__loadI32($l25);
$t365 = F1302::run($l2, $l27, $t364, $l4, $l26, $l18);
$l14 = $l14 + ($t365 + $l15);
if (((($l36 + $l14) > $l37))) { goto B1431; }
$t367 = namespace\__loadI32($l25);
namespace\f128(($l7 + 16400) & 0xFFFFFFFF, $t367);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l25 = ($l25 + 4) & 0xFFFFFFFF;
continue 1;
B1431:
break;
}
if (((((int)(((namespace\__loadI64($l7 + 16440)) === 0))) === 0))) { goto B1425; }
goto B1424;
B1426:
if ((((namespace\__loadI64($l7 + 16440)) === 0))) { goto B1424; }
B1425:
namespace\f80($l22);
B1424:
$l25 = (namespace\__loadI32($l7 + 16400));
$t373 = namespace\__loadI64($l7 + 16408);
F1069::run(($l7 + 328) & 0xFFFFFFFF, $l25, $t373);
namespace\__storeI32($l7 + 16380, 0);
namespace\__storeI64($l7 + 16392, (namespace\__loadI64($l7 + 344)));
namespace\__storeI64($l7 + 16384, (namespace\__loadI64($l7 + 336)));
namespace\__storeI32($l7 + 16376, (namespace\__loadI32($l7 + 328)));
if ((((namespace\__loadI64($l7 + 16416)) === 0))) { goto B1467; }
namespace\f80($l25);
B1467:
$t379 = namespace\__loadI32($l7 + 512);
$l21 = (namespace\__loadI64($l7 + 528));
$l25 = (int)(($l21 < -6917529027641081856));
$t381 = namespace\__loadI64($l7 + 520);
F88::run(($l7 + 16376) & 0xFFFFFFFF, ($l25) ? (($l7 + 512) & 0xFFFFFFFF) : $t379, ($l25) ? (((($l21 >> 56) & 255)) & 31) : $t381, 2100440179);
if ((((namespace\__loadI64($l7 + 528)) < 1))) { goto B1479; }
namespace\f64(($l7 + 512) & 0xFFFFFFFF);
B1479:
$t384 = namespace\__loadF64($l7 + 4008);
$t385 = namespace\__loadF64($l7 + 4016);
$t386 = namespace\__loadF64($l7 + 4040);
F1307::run(($l7 + 1856) & 0xFFFFFFFF, $l2, $l27, ($l7 + 16376) & 0xFFFFFFFF, $l4, ($l7 + 4085) & 0xFFFFFFFF, $t384, $t385, $l15, $t386, $l19, $l18);
if ((((namespace\__loadI64($l7 + 16392)) < 1))) { goto B1489; }
namespace\f64(($l7 + 16376) & 0xFFFFFFFF);
B1489:
F120::run(($l7 + 3792) & 0xFFFFFFFF);
B1328:
$l26 = (F119::run(($l1 + 2776) & 0xFFFFFFFF, ($l7 + 1856) & 0xFFFFFFFF));
F120::run(($l7 + 1856) & 0xFFFFFFFF);
$l27 = 1;
B1327:
namespace\__zero24($l7 + 3768);
$l25 = $l8 & 1;
if ((($l25 === 0))) { goto B1505; }
F2286::run(($l7 + 3768) & 0xFFFFFFFF, $l38, $l5, 0.001, 3212211830);
B1505:
$l22 = (int)(($l48 > (0.0)));
$l23 = (int)(($l47 > (0.0)));
$l4 = ($l25) ? $l40 : (0.0);
$l36 = ($l25) ? $l42 : (0.0);
namespace\__storeI328($l7 + 3552, 0);
namespace\__storeI328($l7 + 3152, 0);
namespace\__storeI328($l7 + 3472, 0);
namespace\__storeI328($l7 + 3632, 0);
namespace\__storeI328($l7 + 3312, 0);
namespace\__fill($__bloodpdfEngineM, ($l7 + 3672) & 0xFFFFFFFF, 0, 48);
namespace\__storeI64($l7 + 3744, 4607182418800017408);
namespace\__storeI64($l7 + 3736, 4607182418800017408);
namespace\__storeI64($l7 + 3728, 0);
namespace\__storeI64($l7 + 3720, 4607182418800017408);
namespace\__storeI64($l7 + 3757, 0);
namespace\__storeI64($l7 + 3752, 0);
namespace\__storeI328($l7 + 3765, 0);
$l15 = 4.0;
$l14 = $l34 + (-6.0);
if ((($l14 < (4.0)))) { goto B1529; }
$l15 = $l14;
if ((($l14 != (4.0)))) { goto B1529; }
$l15 = 4.0;
B1529:
$l14 = ($l22) ? $l48 : (1.5);
$l37 = ($l23) ? $l47 : (1.5);
namespace\f70(($l7 + 312) & 0xFFFFFFFF, 0, 2, 0, 56, 1139211297);
$l21 = (namespace\__loadI64($l7 + 320));
$l25 = (namespace\__loadI32($l7 + 312));
$l15 = $l36 + $l15;
namespace\__storeF64($l25 + 8, $l15 + (-3.0));
namespace\__storeI328($l25, 0);
$l4 = ($l43 * (0.5)) + $l4;
$l36 = $l4 + (-1.5);
namespace\__storeF64((($l25 + 128) & 0xFFFFFFFF), $l36);
namespace\__storeF64((($l25 + 120) & 0xFFFFFFFF), $l15 + (3.0));
namespace\__storeI328((($l25 + 112) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l25 + 72) & 0xFFFFFFFF), $l4 + (1.5));
namespace\__storeF64((($l25 + 64) & 0xFFFFFFFF), $l15);
namespace\__storeI328((($l25 + 56) & 0xFFFFFFFF), 1);
namespace\__storeF64($l25 + 16, $l36);
namespace\__storeI32($l7 + 3758, 4278190080);
namespace\__storeI328($l7 + 3757, 1);
namespace\__storeI64($l7 + 3680, 3);
namespace\__storeI32($l7 + 3676, 0);
namespace\__storeI3216($l7 + 3763, 0);
namespace\__storeI64($l7 + 3720, 4609434218613702656);
namespace\__storeI64($l7 + 3688, $l21);
namespace\__storeI32($l7 + 3672, $l25);
F1400::run(($l7 + 3768) & 0xFFFFFFFF, ($l7 + 3152) & 0xFFFFFFFF);
if (((($l8 & 1) === 0))) { goto B1567; }
namespace\__zero24($l7 + 1832);
namespace\__storeI64($l7 + 1824, 0);
$l39 = $l39 + $l42;
$l14 = $l14 + $l50;
$l41 = $l41 + $l49;
$l37 = $l37 + $l40;
goto B1566;
B1567:
namespace\__storeI64($l7 + 1848, (namespace\__loadI64($l7 + 16312)));
namespace\__storeI64($l7 + 1840, (namespace\__loadI64($l7 + 16304)));
namespace\__storeI64($l7 + 1832, (namespace\__loadI64($l7 + 16296)));
namespace\__storeI64($l7 + 1824, (namespace\__loadI64($l7 + 16288)));
B1566:
namespace\__storeF64($l7 + 3144, $l39);
namespace\__storeF64($l7 + 3136, $l14);
namespace\__storeF64($l7 + 3128, $l41);
namespace\__storeF64($l7 + 3120, $l37);
F2549::run(($l7 + 3008) & 0xFFFFFFFF, $l1, $l3, $l35, ($l7 + 16256) & 0xFFFFFFFF, ($l7 + 3120) & 0xFFFFFFFF, ($l7 + 1824) & 0xFFFFFFFF, $l38, $l5, $l26, $l27, $l6);
if (((($l8 & 1) === 0))) { goto B1595; }
namespace\__storeI64($l7 + 1264, 0);
namespace\__storeI64($l7 + 1256, 0);
namespace\__storeF64($l7 + 1272, $l38);
$l25 = ($l7 + 1256) & 0xFFFFFFFF;
goto B1594;
B1595:
namespace\__storeF64($l7 + 1240, $l34);
namespace\__storeF64($l7 + 1232, $l40);
namespace\__storeF64($l7 + 1224, $l42);
$l25 = ($l7 + 1224) & 0xFFFFFFFF;
$l5 = $l43;
B1594:
namespace\__storeF64($l25 + 24, $l5);
$t401 = namespace\__loadI32($l1 + 3152);
$t402 = namespace\__loadI64($l1 + 3160);
$l27 = ($l1 + 4352) & 0xFFFFFFFF;
F142::run(($l7 + 3008) & 0xFFFFFFFF, $l25, $t401, $t402, $l27);
$l21 = (F143::run(($l7 + 3008) & 0xFFFFFFFF, $l27));
$l9 = (namespace\__loadI64($l1 + 4360));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B1615; }
$l25 = (namespace\__loadI32($l1 + 4352));
if ((((namespace\__loadI64($l1 + 4368)) !== 0))) { goto B1624; }
namespace\__store24($l7 + 512, 0, $l9, $l25);
namespace\f144(($l7 + 512) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$l25 = (namespace\__loadI32($l7 + 512));
$l9 = (namespace\__loadI64($l7 + 520));
namespace\__store24($l1 + 4352, (namespace\__loadI64($l7 + 528)), $l9, $l25);
B1624:
$l25 = ($l25 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$t412 = namespace\__loadI32($l25 + 240);
$t413 = namespace\__loadI64($l25 + 248);
$t414 = namespace\__loadI64($l25 + 256);
F300::run($t412, $t413, $t414);
namespace\__storeI64($l25 + 256, (namespace\__loadI64($l7 + 3784)));
namespace\__storeI64($l25 + 248, (namespace\__loadI64($l7 + 3776)));
namespace\__storeI64($l25 + 240, (namespace\__loadI64($l7 + 3768)));
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 3008) & 0xFFFFFFFF, 112);
goto B67;
B1615:
namespace\f48(569605648, 3281);
namespace\__trap();
B1167:
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l14 = $l37;
continue 1;
}
B700:
$l27 = 1;
B699:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t418 = $l27;
if ($t418 === 0) { goto B1675; } elseif ($t418 === 1) { goto B1674; } else { goto B1674; }
B1675:
$l26 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 2640)) + ((($l25 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + $l35) & 0xFFFFFFFF)));
goto B1673;
B1674:
$l25 = $l26;
if ((($l25 === 4294967295))) { goto B1671; }
$t422 = namespace\__loadI64($l1 + 2648);
$l21 = $l25;
if ((!(($l21 ^ \PHP_INT_MIN) < ($t422 ^ \PHP_INT_MIN)))) { goto B1670; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l1 + 2640)) + ((($l25 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26)) !== 1))) { goto B1691; }
if (((((F536::run($l8, $l25, 1248704)) & 1) === 0))) { goto B1691; }
F908::run(($l7 + 408) & 0xFFFFFFFF, $l8, $l25);
namespace\__storeI32($l7 + 1484, 0);
namespace\__storeI64($l7 + 1496, (namespace\__loadI64($l7 + 424)));
namespace\__storeI64($l7 + 1488, (namespace\__loadI64($l7 + 416)));
namespace\__storeI32($l7 + 1480, (namespace\__loadI32($l7 + 408)));
namespace\f65(($l7 + 384) & 0xFFFFFFFF, ($l7 + 1480) & 0xFFFFFFFF);
$l46 = (namespace\__loadI64($l7 + 400));
namespace\__storeI64($l7 + 4400, $l46);
namespace\__storeI64($l7 + 4392, (namespace\__loadI64($l7 + 392)));
namespace\__storeI64($l7 + 4384, (namespace\__loadI64($l7 + 384)));
if ((((namespace\__loadI64($l7 + 1496)) < 1))) { goto B1715; }
namespace\f64(($l7 + 1480) & 0xFFFFFFFF);
B1715:
$l27 = (F1019::run($l8, $l25, 1239440));
$l11 = (namespace\__loadI64($l7 + 4400));
namespace\__storeI64($l7 + 1176, $l11);
namespace\__storeI64($l7 + 1168, (namespace\__loadI64($l7 + 4392)));
namespace\__storeI64($l7 + 1160, (namespace\__loadI64($l7 + 4384)));
$l26 = $l27 & 1;
if ((($l11 > 0))) { goto B1732; }
if ((($l11 !== -5764607523034234880))) { goto B1731; }
B1732:
namespace\f115(($l7 + 1160) & 0xFFFFFFFF);
B1731:
namespace\__storeI328($l7 + 1186, $l24);
namespace\__storeI328($l7 + 1185, 0);
namespace\__storeI328($l7 + 1184, $l26);
$l27 = (F247::run(($l7 + 4480) & 0xFFFFFFFF, 32, 1139211297));
namespace\__storeI64($l27 + 24, (namespace\__loadI64($l7 + 1184)));
namespace\__storeI64($l27 + 16, (namespace\__loadI64($l7 + 1176)));
namespace\__storeI64($l27 + 8, (namespace\__loadI64($l7 + 1168)));
namespace\__storeI64($l27, (namespace\__loadI64($l7 + 1160)));
$l11 = (namespace\__loadI64($l7 + 4448));
$t449 = namespace\__loadI64($l7 + 4440);
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t449) !== 0))) { goto B1753; }
$l51 = (namespace\__loadI64($l7 + 4400));
namespace\__storeI64($l7 + 1152, $l51);
namespace\__storeI64($l7 + 1144, (namespace\__loadI64($l7 + 4392)));
namespace\__storeI64($l7 + 1136, (namespace\__loadI64($l7 + 4384)));
if ((($l51 > 0))) { goto B1767; }
if ((($l51 !== -5764607523034234880))) { goto B1766; }
B1767:
namespace\f115(($l7 + 1136) & 0xFFFFFFFF);
B1766:
if ((($l11 < 1))) { goto B1775; }
namespace\f64(($l7 + 4432) & 0xFFFFFFFF);
B1775:
namespace\__storeI64($l7 + 4448, (namespace\__loadI64($l7 + 1152)));
namespace\__storeI64($l7 + 4440, (namespace\__loadI64($l7 + 1144)));
namespace\__storeI64($l7 + 4432, (namespace\__loadI64($l7 + 1136)));
B1753:
if ((($l26 === 0))) { goto B1787; }
if ((((namespace\__loadI64($l7 + 4472)) < 1))) { goto B1790; }
namespace\f64(($l7 + 4456) & 0xFFFFFFFF);
B1790:
namespace\__storeI64($l7 + 4472, (namespace\__loadI64($l7 + 4400)));
namespace\__storeI64($l7 + 4464, (namespace\__loadI64($l7 + 4392)));
namespace\__storeI64($l7 + 4456, (namespace\__loadI64($l7 + 4384)));
goto B1691;
B1787:
if ((($l46 < 1))) { goto B1691; }
namespace\f64(($l7 + 4384) & 0xFFFFFFFF);
B1691:
$l26 = 4294967295;
$t467 = namespace\__loadI64($l1 + 2648);
if (($l22 & ((int)((($l21 ^ \PHP_INT_MIN) < ($t467 ^ \PHP_INT_MIN)))))) { goto B1672; }
B1673:
$l27 = 1;
continue 1;
B1672:
$l35 = 8;
goto B1669;
B1671:
$l21 = (namespace\__loadI64($l1 + 2648));
goto B695;
B1670:
namespace\f48(569605648, 2186);
namespace\__trap();
B1669:
$l27 = 0;
continue 1;
}
B698:
namespace\f48(569605648, 2113);
namespace\__trap();
B697:
F2479::run(($l7 + 4296) & 0xFFFFFFFF);
namespace\__storeF64($l7 + 4280, $l38);
namespace\__storeF64($l7 + 4272, $l42);
namespace\__storeF64($l7 + 4264, $l47);
namespace\__storeF64($l7 + 4256, $l17);
namespace\__storeI64($l7 + 2168, 0);
namespace\__storeI64($l7 + 2176, 0);
namespace\__storeI64($l7 + 2184, 0);
namespace\__storeI64($l7 + 2192, 0);
B696:
F2549::run(($l7 + 4144) & 0xFFFFFFFF, $l1, $l3, $l10, ($l7 + 16256) & 0xFFFFFFFF, ($l7 + 4256) & 0xFFFFFFFF, ($l7 + 2168) & 0xFFFFFFFF, $l39, $l34, $l45, $l24, $l6);
if (((($l12 & 1) === 0))) { goto B1845; }
namespace\__storeI64($l7 + 1328, 0);
namespace\__storeI64($l7 + 1320, 0);
namespace\__storeF64($l7 + 1336, $l39);
$l25 = ($l7 + 1320) & 0xFFFFFFFF;
goto B1844;
B1845:
namespace\__storeF64($l7 + 1304, $l41);
namespace\__storeF64($l7 + 1296, $l17);
namespace\__storeF64($l7 + 1288, $l38);
$l25 = ($l7 + 1288) & 0xFFFFFFFF;
$l34 = $l43;
B1844:
namespace\__storeF64($l25 + 24, $l34);
$t471 = namespace\__loadI32($l1 + 3152);
$t472 = namespace\__loadI64($l1 + 3160);
$l27 = ($l1 + 4352) & 0xFFFFFFFF;
F142::run(($l7 + 4144) & 0xFFFFFFFF, $l25, $t471, $t472, $l27);
if ((((namespace\__loadI64($l7 + 4304)) === 0))) { goto B1867; }
$l21 = (F143::run(($l7 + 4144) & 0xFFFFFFFF, $l27));
$l9 = (namespace\__loadI64($l1 + 4360));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B1865; }
$l25 = (namespace\__loadI32($l1 + 4352));
if ((((namespace\__loadI64($l1 + 4368)) !== 0))) { goto B1879; }
namespace\__store24($l7 + 512, 0, $l9, $l25);
namespace\f144(($l7 + 512) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$l25 = (namespace\__loadI32($l7 + 512));
$l9 = (namespace\__loadI64($l7 + 520));
namespace\__store24($l1 + 4352, (namespace\__loadI64($l7 + 528)), $l9, $l25);
B1879:
$l25 = ($l25 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$t484 = namespace\__loadI32($l25 + 240);
$t485 = namespace\__loadI64($l25 + 248);
$t486 = namespace\__loadI64($l25 + 256);
F300::run($t484, $t485, $t486);
namespace\__storeI64($l25 + 256, (namespace\__loadI64($l7 + 4312)));
namespace\__storeI64($l25 + 248, (namespace\__loadI64($l7 + 4304)));
namespace\__storeI64($l25 + 240, (namespace\__loadI64($l7 + 4296)));
goto B1866;
B1867:
$t490 = namespace\__loadI32($l7 + 4296);
$t491 = namespace\__loadI64($l7 + 4312);
F300::run($t490, 0, $t491);
B1866:
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 4144) & 0xFFFFFFFF, 112);
goto B67;
B1865:
namespace\f48(569605648, 2824);
namespace\__trap();
B695:
$l25 = 4294967295;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { continue 1; }
$l25 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2640)) + $l23) & 0xFFFFFFFF) + 8));
continue 1;
}
B71:
F1960::run(($l7 + 7904) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16288) & 0xFFFFFFFF, ($l20) ? 1307570159 : 4294967295, $l22, 1.5, 1);
B70:
$l4 = (namespace\__loadF64($l7 + 7912));
$t496 = namespace\__loadI32($l1 + 728);
$t497 = namespace\__loadI64($l1 + 736);
$l22 = (namespace\__loadI32($l7 + 7904));
F554::run(($l7 + 4752) & 0xFFFFFFFF, $t496, $t497, $l22);
namespace\__storeI328($l7 + 7831, 3);
F908::run(($l7 + 256) & 0xFFFFFFFF, $l8, $l3);
namespace\__storeI32($l7 + 4732, 0);
namespace\__storeI64($l7 + 4744, (namespace\__loadI64($l7 + 272)));
namespace\__storeI64($l7 + 4736, (namespace\__loadI64($l7 + 264)));
namespace\__storeI32($l7 + 4728, (namespace\__loadI32($l7 + 256)));
F285::run(($l7 + 512) & 0xFFFFFFFF, $l8, $l3, 1239608);
if (((namespace\__loadI328U($l7 + 512)))) { goto B1950; }
namespace\__storeI64($l7 + 4708, 0);
namespace\__storeI32($l7 + 4704, 1098293);
namespace\__storeI64($l7 + 4716, 0);
namespace\__storeI32($l7 + 4724, 0);
goto B1949;
B1950:
namespace\__storeI64($l7 + 4720, (namespace\__loadI64($l7 + 536)));
namespace\__storeI64($l7 + 4712, (namespace\__loadI64($l7 + 528)));
namespace\__storeI64($l7 + 4704, (namespace\__loadI64($l7 + 520)));
B1949:
namespace\f65(($l7 + 232) & 0xFFFFFFFF, ($l7 + 4728) & 0xFFFFFFFF);
$l21 = (namespace\__loadI64($l7 + 248));
namespace\__storeI64($l7 + 1608, $l21);
$l9 = (namespace\__loadI64($l7 + 240));
namespace\__storeI64($l7 + 1600, $l9);
namespace\__storeI64($l7 + 1592, (namespace\__loadI64($l7 + 232)));
$l9 = (($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9;
if ((($l21 < 1))) { goto B1977; }
namespace\f64(($l7 + 1592) & 0xFFFFFFFF);
B1977:
if ((($l9 === 0))) { goto B1985; }
$l21 = (namespace\__loadI64($l7 + 4720));
goto B1984;
B1985:
$l21 = (namespace\__loadI64($l7 + 4720));
$t514 = namespace\__loadI64($l7 + 4712);
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t514) === 0))) { goto B1984; }
$l25 = ($l7 + 4704) & 0xFFFFFFFF;
$l32 = 4285887861;
if ((((namespace\__loadI64($l7 + 4744)) < 1))) { goto B1982; }
$l27 = ($l7 + 4728) & 0xFFFFFFFF;
goto B1983;
B1984:
$l25 = ($l7 + 4728) & 0xFFFFFFFF;
if ((($l21 < 1))) { goto B1982; }
$l27 = ($l7 + 4704) & 0xFFFFFFFF;
B1983:
namespace\f64($l27);
B1982:
namespace\__storeI32($l7 + 4676, $l32);
$l21 = (namespace\__loadI64($l25 + 16));
namespace\__storeI64($l7 + 4696, $l21);
$l9 = (namespace\__loadI64($l25 + 8));
namespace\__storeI64($l7 + 4688, $l9);
namespace\__storeI64($l7 + 4680, (namespace\__loadI64($l25)));
$l23 = (namespace\__loadI32($l1 + 2992));
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9) === 0))) { goto B2024; }
$l37 = 10.0;
$l5 = (namespace\__loadF64($l7 + 16312));
$t525 = namespace\__loadF64($l7 + 16296);
$l14 = ((($l38 - $l43) - $l42) - $l5) - $t525;
if ((($l14 < (10.0)))) { goto B2028; }
if ((($l14 != $l14))) { goto B2028; }
$l37 = $l14;
if ((($l14 != (10.0)))) { goto B2028; }
$l37 = 10.0;
B2028:
F1664::run(($l7 + 512) & 0xFFFFFFFF, $l2, $l13, ($l7 + 4680) & 0xFFFFFFFF, $l15, $l37, ($l7 + 4752) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 4696)) < 1))) { goto B2043; }
namespace\f64(($l7 + 4680) & 0xFFFFFFFF);
B2043:
$l26 = ($l1 + 2776) & 0xFFFFFFFF;
$l17 = $l5 + $l43;
namespace\f888(($l7 + 4752) & 0xFFFFFFFF);
$l14 = (namespace\__loadF64($l7 + 16288)) + $l34;
$t532 = namespace\__loadF64($l7 + 16304);
$l5 = ($l39 - $t532) + (1.0);
$l11 = (namespace\__loadI64($l7 + 528));
$l9 = (namespace\__loadI64($l7 + 520));
$l8 = ($l9 & 0xFFFFFFFF);
$l21 = 0;
$l12 = (namespace\__loadI32($l7 + 512));
$l25 = $l12;
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l21))) { goto B2067; }
$l37 = $l36 + $l14;
if (((((int)(($l37 > $l5))) === 0))) { goto B2072; }
F1666::run($l12, $l9, $l11);
$l8 = $l27;
goto B2023;
B2072:
$t538 = F121::run($l2, $l26, $l13, $l25, $l15, ($l7 + 4676) & 0xFFFFFFFF, $l17, $l16 + $l14, $l4, 0.0, 1, $l19, $l18, 0);
if ((($l21 === 65535))) { goto B2066; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l25 = ($l25 + 48) & 0xFFFFFFFF;
$l27 = ($l27 + 1) & 0xFFFFFFFF;
$l14 = $l37;
continue 1;
}
B2067:
F1666::run($l12, $l9, $l11);
goto B2023;
B2066:
namespace\f45(569605648, 1890);
namespace\__trap();
B2024:
if ((($l21 < 1))) { goto B2096; }
namespace\f64(($l7 + 4680) & 0xFFFFFFFF);
B2096:
namespace\f888(($l7 + 4752) & 0xFFFFFFFF);
$l8 = 0;
B2023:
if (((($l35 & 1) === 0))) { goto B2105; }
namespace\__storeI64($l7 + 2200, 0);
namespace\__storeI64($l7 + 2208, 0);
namespace\__storeI64($l7 + 2216, 0);
namespace\__storeI64($l7 + 2224, 0);
$l36 = (namespace\__loadF64($l7 + 16312));
$l43 = $l43 + $l36;
$t543 = namespace\__loadF64($l7 + 16288);
$l34 = $l34 + $t543;
$l4 = (namespace\__loadF64($l7 + 16296));
$l42 = $l42 + $l4;
$t545 = namespace\__loadF64($l7 + 16304);
$l41 = $l41 + $t545;
$l15 = $l36;
goto B2104;
B2105:
namespace\__storeI64($l7 + 2224, (namespace\__loadI64($l7 + 16312)));
namespace\__storeI64($l7 + 2216, (namespace\__loadI64($l7 + 16304)));
namespace\__storeI64($l7 + 2208, (namespace\__loadI64($l7 + 16296)));
namespace\__storeI64($l7 + 2200, (namespace\__loadI64($l7 + 16288)));
$l36 = 0.0;
$l4 = (namespace\__loadF64($l7 + 16296));
$l15 = (namespace\__loadF64($l7 + 16312));
B2104:
namespace\__storeF64($l7 + 4648, $l42);
namespace\__storeF64($l7 + 4664, $l43);
namespace\__storeF64($l7 + 4640, $l34);
namespace\__storeF64($l7 + 4656, $l41);
F2549::run(($l7 + 4528) & 0xFFFFFFFF, $l1, $l3, $l22, ($l7 + 16256) & 0xFFFFFFFF, ($l7 + 4640) & 0xFFFFFFFF, ($l7 + 2200) & 0xFFFFFFFF, $l38, $l39, $l23, $l8, $l6);
$l37 = 0.0;
$l14 = 0.0;
$l4 = ($l38 - $l15) - $l4;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B2146; }
$l14 = $l4;
if ((($l4 != (0.0)))) { goto B2146; }
$l14 = 0.0;
B2146:
$l5 = (namespace\__loadF64($l7 + 16288));
$t555 = namespace\__loadF64($l7 + 16304);
$l4 = ($l39 - $l5) - $t555;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B2155; }
$l37 = $l4;
if ((($l4 != (0.0)))) { goto B2155; }
$l37 = 0.0;
B2155:
namespace\__zero24($l7 + 4504);
$l25 = $l35 & 1;
if ((($l25 === 0))) { goto B2171; }
namespace\__storeI64($l7 + 1568, 0);
namespace\__storeI64($l7 + 1560, 0);
namespace\__storeF64($l7 + 1584, $l39);
namespace\__storeF64($l7 + 1576, $l38);
$t559 = namespace\__loadI32($l1 + 3152);
$t560 = namespace\__loadI64($l1 + 3160);
F142::run(($l7 + 4528) & 0xFFFFFFFF, ($l7 + 1560) & 0xFFFFFFFF, $t559, $t560, ($l1 + 4352) & 0xFFFFFFFF);
F2286::run(($l7 + 4504) & 0xFFFFFFFF, $l38, $l39, 0.001, 3212211830);
goto B2170;
B2171:
namespace\__storeF64($l7 + 1552, $l37);
namespace\__storeF64($l7 + 1544, $l14);
namespace\__storeF64($l7 + 1536, $l5);
namespace\__storeF64($l7 + 1528, $l15);
$t561 = namespace\__loadI32($l1 + 3152);
$t562 = namespace\__loadI64($l1 + 3160);
F142::run(($l7 + 4528) & 0xFFFFFFFF, ($l7 + 1528) & 0xFFFFFFFF, $t561, $t562, ($l1 + 4352) & 0xFFFFFFFF);
B2170:
if (((((int)(($l14 >= (12.0)))) === 0))) { goto B2193; }
if (((((int)(($l37 >= (12.0)))) === 0))) { goto B2193; }
$l14 = ($l14 + $l36) + (-1.5);
$l37 = ($l37 + (($l25) ? $l5 : (0.0))) + (-1.5);
F2550::run(($l7 + 4504) & 0xFFFFFFFF, $l14, $l37, 5.25, 2.25, 1929379840);
F2550::run(($l7 + 4504) & 0xFFFFFFFF, $l14, $l37, 4.5, 1.5, 1946157055);
B2193:
if ((((namespace\__loadI64($l7 + 4512)) === 0))) { goto B2205; }
$l21 = (F143::run(($l7 + 4528) & 0xFFFFFFFF, ($l1 + 4352) & 0xFFFFFFFF));
$l9 = (namespace\__loadI64($l1 + 4360));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B2203; }
$l25 = (namespace\__loadI32($l1 + 4352));
if ((((namespace\__loadI64($l1 + 4368)) !== 0))) { goto B2217; }
namespace\__store24($l7 + 512, 0, $l9, $l25);
namespace\f144(($l7 + 512) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$l25 = (namespace\__loadI32($l7 + 512));
$l9 = (namespace\__loadI64($l7 + 520));
namespace\__store24($l1 + 4352, (namespace\__loadI64($l7 + 528)), $l9, $l25);
B2217:
$l25 = ($l25 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$t576 = namespace\__loadI32($l25 + 240);
$t577 = namespace\__loadI64($l25 + 248);
$t578 = namespace\__loadI64($l25 + 256);
F300::run($t576, $t577, $t578);
namespace\__storeI64($l25 + 256, (namespace\__loadI64($l7 + 4520)));
namespace\__storeI64($l25 + 248, (namespace\__loadI64($l7 + 4512)));
namespace\__storeI64($l25 + 240, (namespace\__loadI64($l7 + 4504)));
goto B2204;
B2205:
$t582 = namespace\__loadI32($l7 + 4504);
$t583 = namespace\__loadI64($l7 + 4520);
F300::run($t582, 0, $t583);
B2204:
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 4528) & 0xFFFFFFFF, 112);
goto B67;
B2203:
namespace\f48(569605648, 2071);
namespace\__trap();
B69:
$l21 = (namespace\__loadI64($l7 + 536));
$l9 = (namespace\__loadI64($l7 + 528));
$l25 = (namespace\__loadI32($l7 + 524));
$l35 = (namespace\__loadI32($l7 + 520));
B68:
namespace\__storeI64($l7 + 1800, $l9);
namespace\__storeI32($l7 + 1796, $l25);
namespace\__storeI32($l7 + 1792, $l35);
namespace\__storeI64($l7 + 1808, $l21);
F284::run(($l7 + 208) & 0xFFFFFFFF, ($l7 + 1792) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l7 + 224));
namespace\__storeI64($l7 + 16240, $l9);
namespace\__storeI64($l7 + 16232, (namespace\__loadI64($l7 + 216)));
namespace\__storeI64($l7 + 16224, (namespace\__loadI64($l7 + 208)));
if ((($l21 < 1))) { goto B2280; }
namespace\f64(($l7 + 1792) & 0xFFFFFFFF);
B2280:
$l25 = (namespace\f63(1239752, ($l7 + 16224) & 0xFFFFFFFF));
if ((($l9 < 1))) { goto B2287; }
namespace\f64(($l7 + 16224) & 0xFFFFFFFF);
B2287:
if (($l25)) { goto B2292; }
F703::run(($l7 + 16112) & 0xFFFFFFFF, 2, $l10);
F905::run($l1, ($l7 + 16112) & 0xFFFFFFFF, $l3, $l6);
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 16112) & 0xFFFFFFFF, 112);
goto B67;
B2292:
if ((($l25 > 2))) { goto B2300; }
namespace\f562(($l7 + 128) & 0xFFFFFFFF, ($l12 + 1472) & 0xFFFFFFFF, $l4);
$l14 = 9.75;
if ((((namespace\__loadI64($l7 + 128)) !== 1))) { goto B2305; }
$l14 = 6.0;
$l21 = (namespace\__loadI64($l7 + 136));
$l37 = \unpack('e', \pack('q', $l21))[1];
if ((($l37 < (6.0)))) { goto B2305; }
if ((($l37 != $l37))) { goto B2305; }
$l14 = $l37;
if ((($l37 != (6.0)))) { goto B2305; }
$l14 = \unpack('e', \pack('q', ($l21 & 4618441417868443648)))[1];
B2305:
if ((((namespace\__loadF64($l7 + 16256)) != (0.0)))) { goto B2322; }
if ((((namespace\__loadF64($l7 + 16264)) != (0.0)))) { goto B2322; }
if ((((namespace\__loadF64($l7 + 16272)) != (0.0)))) { goto B2322; }
if ((((namespace\__loadF64($l7 + 16280)) != (0.0)))) { goto B2322; }
namespace\__storeI64($l7 + 16264, 4612248968380809216);
namespace\__storeI64($l7 + 16256, 4612248968380809216);
$l26 = (int)(($l25 === 1));
namespace\__storeF64($l7 + 16280, ($l26) ? (3.0) : (3.75));
namespace\__storeF64($l7 + 16272, ($l26) ? (2.25) : (0.0));
B2322:
$l26 = (F1019::run($l8, $l3, 1239512));
namespace\__zero24($l7 + 16088);
if ((($l25 !== 1))) { goto B2347; }
if (((($l26 & 1) === 0))) { goto B2350; }
F1399::run(($l7 + 16088) & 0xFFFFFFFF, 0.0, 0.0, $l14, $l14, 1.5, $l27);
namespace\__storeI328($l7 + 15872, 0);
namespace\__storeI328($l7 + 15472, 0);
namespace\__storeI328($l7 + 15792, 0);
namespace\__storeI328($l7 + 15952, 0);
namespace\__storeI328($l7 + 15632, 0);
namespace\__fill($__bloodpdfEngineM, ($l7 + 15992) & 0xFFFFFFFF, 0, 48);
namespace\__storeI64($l7 + 16064, 4607182418800017408);
namespace\__storeI64($l7 + 16056, 4607182418800017408);
namespace\__storeI64($l7 + 16048, 0);
namespace\__storeI64($l7 + 16040, 4607182418800017408);
namespace\__storeI64($l7 + 16077, 0);
namespace\__storeI64($l7 + 16072, 0);
namespace\__storeI328($l7 + 16085, 0);
namespace\f70(($l7 + 112) & 0xFFFFFFFF, 0, 2, 0, 56, 1139211297);
$l21 = (namespace\__loadI64($l7 + 120));
$l25 = (namespace\__loadI32($l7 + 112));
namespace\__storeF64($l25 + 16, $l14 * (0.5));
$l37 = $l14 * (0.2);
namespace\__storeF64($l25 + 8, $l37);
namespace\__storeI328($l25, 0);
namespace\__storeF64((($l25 + 128) & 0xFFFFFFFF), $l37);
namespace\__storeF64((($l25 + 120) & 0xFFFFFFFF), $l14 * (0.8));
namespace\__storeI328((($l25 + 112) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l25 + 72) & 0xFFFFFFFF), $l14 * (0.7));
namespace\__storeF64((($l25 + 64) & 0xFFFFFFFF), $l14 * (0.4));
namespace\__storeI328((($l25 + 56) & 0xFFFFFFFF), 1);
$l27 = (((((((float)($l27 & 255)) * (0.2126)) + (((float)(($l27 >> (8 & 31)) & 255)) * (0.7152))) + (((float)(($l27 >> (16 & 31)) & 255)) * (0.0722))) > (180.0))) ? 0 : 255;
namespace\__storeI32($l7 + 16078, (((($l27 << (16 & 31)) & 0xFFFFFFFF) | (($l27 << (8 & 31)) & 0xFFFFFFFF)) | $l27) | 4278190080);
namespace\__storeI328($l7 + 16077, 1);
namespace\__storeI64($l7 + 16000, 3);
namespace\__storeI32($l7 + 15996, 0);
namespace\__storeI3216($l7 + 16083, 0);
namespace\__storeF64($l7 + 16040, $l14 * (0.16));
namespace\__storeI64($l7 + 16008, $l21);
namespace\__storeI32($l7 + 15992, $l25);
F1400::run(($l7 + 16088) & 0xFFFFFFFF, ($l7 + 15472) & 0xFFFFFFFF);
goto B2346;
B2350:
$l4 = 1.0;
$l36 = 1.0;
$l15 = 1.0;
$l37 = $l14 + (-0.3);
if ((($l37 < (1.0)))) { goto B2397; }
$l15 = 1.0;
$l36 = (($l37 == (1.0))) ? (1.0) : $l37;
if ((($l37 == (1.0)))) { goto B2397; }
$l15 = $l37;
B2397:
F1399::run(($l7 + 16088) & 0xFFFFFFFF, 0.15, 0.15, $l36, $l15, 1.5, 4294967295);
$l15 = 1.0;
$l37 = $l14 + (-0.75);
if ((($l37 < (1.0)))) { goto B2409; }
$l15 = 1.0;
$l4 = (($l37 == (1.0))) ? (1.0) : $l37;
if ((($l37 == (1.0)))) { goto B2409; }
$l15 = $l37;
B2409:
F2548::run(($l7 + 16088) & 0xFFFFFFFF, 0.375, 0.375, $l4, $l15, 1.5, $l33);
goto B2346;
B2347:
$l37 = $l14 * (0.4846153846153846);
$l15 = $l37 + $l37;
$l4 = ($l14 - $l15) * (0.5);
F1399::run(($l7 + 16088) & 0xFFFFFFFF, $l4, $l4, $l15, $l15, $l37, 4294967295);
$l37 = $l14 * (0.46153846153846156);
$l15 = $l37 + $l37;
$l4 = ($l14 - $l15) * (0.5);
$l25 = $l26 & 1;
F2548::run(($l7 + 16088) & 0xFFFFFFFF, $l4, $l4, $l15, $l15, $l37, ($l25) ? $l27 : $l33);
if ((($l25 === 0))) { goto B2346; }
$l37 = $l14 * (0.3);
$l15 = $l37 + $l37;
$l4 = ($l14 - $l15) * (0.5);
F1399::run(($l7 + 16088) & 0xFFFFFFFF, $l4, $l4, $l15, $l15, $l37, $l27);
B2346:
F1157::run($l0, $l1, $l3, $l10, ($l7 + 16256) & 0xFFFFFFFF, $l14, $l14, ($l7 + 16088) & 0xFFFFFFFF, $l6);
goto B67;
B2300:
$l27 = ($l1 + 472) & 0xFFFFFFFF;
$t620 = ($l25 + 4294967293) & 0xFFFFFFFF;
if ($t620 === 0) { goto B2449; } elseif ($t620 === 1) { goto B2448; } else { goto B2447; }
B2449:
$l14 = (F2545::run(($l12 + 1472) & 0xFFFFFFFF, $l4, 24.0, 96.75));
$l15 = (F2545::run(($l12 + 1496) & 0xFFFFFFFF, $l5, 10.0, 12.0));
if ((((namespace\__loadF64($l7 + 16256)) != (0.0)))) { goto B2457; }
if ((((namespace\__loadF64($l7 + 16264)) != (0.0)))) { goto B2457; }
if ((((namespace\__loadF64($l7 + 16272)) != (0.0)))) { goto B2457; }
if ((((namespace\__loadF64($l7 + 16280)) != (0.0)))) { goto B2457; }
namespace\__storeI64($l7 + 16280, 4609434218613702656);
namespace\__storeI64($l7 + 16272, 4609434218613702656);
namespace\__storeI64($l7 + 16264, 4609434218613702656);
namespace\__storeI64($l7 + 16256, 4609434218613702656);
B2457:
F2273::run(($l7 + 192) & 0xFFFFFFFF, $l8, $l3, 1239368);
$l37 = (namespace\__loadF64($l7 + 200));
$l21 = (namespace\__loadI64($l7 + 192));
F2273::run(($l7 + 176) & 0xFFFFFFFF, $l8, $l3, 1239824);
$l4 = (namespace\__loadF64($l7 + 184));
$l9 = (namespace\__loadI64($l7 + 176));
F2273::run(($l7 + 160) & 0xFFFFFFFF, $l8, $l3, 1239848);
$l5 = (namespace\__loadF64($l7 + 168));
$l11 = (namespace\__loadI64($l7 + 160));
F2273::run(($l7 + 144) & 0xFFFFFFFF, $l8, $l3, 1239632);
$l36 = 0.5;
$l37 = (($l21 === 0)) ? (0.0) : $l37;
$l4 = (($l9 === 0)) ? (100.0) : $l4;
$l5 = (($l11 === 0)) ? (($l37 + $l4) * (0.5)) : $l5;
if ((((namespace\__loadI64($l7 + 144)) !== 1))) { goto B2495; }
$l17 = (namespace\__loadF64($l7 + 152));
if (((((int)(($l17 > (0.0)))) === 0))) { goto B2495; }
$l5 = (namespace\f290($l37 + ((\floor(((namespace\__fdiv(($l5 - $l37), $l17)) + (0.5)))) * $l17), $l37, $l4));
B2495:
if (((((int)(($l4 > $l37))) === 0))) { goto B2506; }
$l36 = (namespace\f290(namespace\__fdiv(($l5 - $l37), ($l4 - $l37)), 0.0, 1.0));
B2506:
$l37 = $l15 + (-6.0);
$l4 = 0.0;
$l5 = $l14 + (-11.25);
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B2514; }
$l4 = $l5;
if ((($l5 != (0.0)))) { goto B2514; }
$l4 = 0.0;
B2514:
$l37 = $l37 * (0.5);
namespace\__zero24($l7 + 15448);
$l5 = ($l36 * $l4) + (0.375);
$l4 = 2.0;
$l36 = $l14 + (-1.5);
if ((($l36 < (2.0)))) { goto B2529; }
if ((($l36 != $l36))) { goto B2529; }
$l4 = $l36;
if ((($l36 != (2.0)))) { goto B2529; }
$l4 = 2.0;
B2529:
namespace\__storeI64($l7 + 15440, 4618441417868443648);
namespace\__storeF64($l7 + 15432, $l4);
namespace\__storeF64($l7 + 15424, $l37);
namespace\__storeI64($l7 + 15416, 4604930618986332160);
F1399::run(($l7 + 15448) & 0xFFFFFFFF, 0.75, $l37, $l4, 6.0, 3.0, 4293914607);
$l4 = 0.0;
$l36 = ($l5 + (5.625)) + (-0.75);
if (((((int)(($l36 >= (0.0)))) === 0))) { goto B2546; }
$l4 = $l36;
if ((($l36 != (0.0)))) { goto B2546; }
$l4 = 0.0;
B2546:
F2476::run(($l7 + 15448) & 0xFFFFFFFF, ($l7 + 15416) & 0xFFFFFFFF, 3.0, $l4, $l26);
namespace\__storeI328($l7 + 15200, 0);
namespace\__storeI328($l7 + 14800, 0);
namespace\__storeI328($l7 + 15120, 0);
namespace\__storeI328($l7 + 15280, 0);
namespace\__storeI328($l7 + 14960, 0);
$l25 = ($l7 + 15320) & 0xFFFFFFFF;
namespace\__fill($__bloodpdfEngineM, $l25, 0, 48);
namespace\__storeI64($l7 + 15392, 4607182418800017408);
namespace\__storeI64($l7 + 15384, 4607182418800017408);
namespace\__storeI64($l7 + 15376, 0);
namespace\__storeI64($l7 + 15368, 4607182418800017408);
namespace\__storeI64($l7 + 15405, 0);
namespace\__storeI64($l7 + 15400, 0);
namespace\__storeI328($l7 + 15413, 0);
$l36 = $l37 + (0.375);
$l4 = 2.0;
$l37 = $l14 + (-2.25);
if ((($l37 < (2.0)))) { goto B2572; }
if ((($l37 != $l37))) { goto B2572; }
$l4 = $l37;
if ((($l37 != (2.0)))) { goto B2572; }
$l4 = 2.0;
B2572:
F2522::run($l25, 1.125, $l36, $l4, 5.25);
namespace\__storeI32($l7 + 15406, 2155247222);
namespace\__storeI328($l7 + 15405, 1);
namespace\__storeI64($l7 + 15368, 4604930618986332160);
F1400::run(($l7 + 15448) & 0xFFFFFFFF, ($l7 + 14800) & 0xFFFFFFFF);
F1399::run(($l7 + 15448) & 0xFFFFFFFF, $l5, ($l15 + (-11.25)) * (0.5), 11.25, 11.25, 5.625, $l26);
F1157::run($l0, $l1, $l3, $l10, ($l7 + 16256) & 0xFFFFFFFF, $l14, $l15, ($l7 + 15448) & 0xFFFFFFFF, $l6);
goto B67;
B2448:
$l14 = (F2545::run(($l12 + 1472) & 0xFFFFFFFF, $l4, 14.0, 37.5));
$l37 = (F2545::run(($l12 + 1496) & 0xFFFFFFFF, $l5, 12.0, 20.25));
F285::run(($l7 + 14744) & 0xFFFFFFFF, $l8, $l3, 1239848);
$l23 = 4278190080;
if ((((namespace\__loadI328U($l7 + 14744)) === 0))) { goto B2598; }
namespace\__storeI64($l7 + 14792, (namespace\__loadI64($l7 + 14768)));
namespace\__storeI64($l7 + 14784, (namespace\__loadI64($l7 + 14760)));
namespace\__storeI64($l7 + 14776, (namespace\__loadI64($l7 + 14752)));
$l21 = (F2497::run(($l7 + 14776) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l7 + 14792)) < 1))) { goto B2610; }
namespace\f64(($l7 + 14776) & 0xFFFFFFFF);
B2610:
if (((($l21 & 255) === 0))) { goto B2598; }
$l25 = (($l21 & 0xFFFFFFFF)) >> (8 & 31);
$l23 = (((((((($l21 >> 8) & 72057594037927935)) & 0xFFFFFFFF)) & 4278190080) | ($l25 & 16711680)) | ($l25 & 65280)) | ($l25 & 255);
B2598:
$l25 = 239;
$l8 = 239;
$l35 = 239;
$l26 = 255;
if ((((namespace\__loadI328U((($l12 + 3051) & 0xFFFFFFFF))) === 0))) { goto B2625; }
$l25 = (namespace\__loadI32($l12 + 3048));
$l26 = $l25 >> (24 & 31);
$l35 = $l25 >> (16 & 31);
$l8 = $l25 >> (8 & 31);
B2625:
$t668 = namespace\__loadI32($l1 + 728);
$t669 = namespace\__loadI64($l1 + 736);
F554::run(($l7 + 11592) & 0xFFFFFFFF, $t668, $t669, $l10);
$l35 = $l35 & 255;
$l8 = $l8 & 255;
$l25 = $l25 & 255;
namespace\__storeI32($l7 + 14640, (((($l26 << (24 & 31)) & 0xFFFFFFFF) | (($l35 << (16 & 31)) & 0xFFFFFFFF)) | (($l8 << (8 & 31)) & 0xFFFFFFFF)) | $l25);
namespace\__fill($__bloodpdfEngineM, ($l7 + 14312) & 0xFFFFFFFF, 0, 63);
namespace\__storeI64($l7 + 12392, -4647714812233515008);
namespace\__storeI64($l7 + 12384, -4647714812233515008);
$l25 = ((((int)(($l25 === 239))) & ((int)(($l8 === 239)))) & ((int)(($l35 === 239)))) & ((int)((($l26 & 255) === 255)));
$l15 = ($l25) ? (1.5) : (0.0);
namespace\__storeF64($l7 + 12376, $l15);
namespace\__storeF64($l7 + 12368, $l15);
namespace\__storeF64($l7 + 12360, $l15);
namespace\__storeF64($l7 + 12352, $l15);
namespace\__storeI64($l7 + 2264, 0);
namespace\__storeI64($l7 + 12400, 0);
namespace\__storeI64($l7 + 2272, 0);
namespace\__storeI64($l7 + 12408, 0);
$l27 = (F134::run($l27, ($l7 + 11592) & 0xFFFFFFFF));
namespace\__zero24($l7 + 11568);
F2548::run(($l7 + 11568) & 0xFFFFFFFF, 0.375, 0.375, $l14 + (-0.75), $l37 + (-0.75), $l15, ($l25) ? $l22 : 4278190080);
$l36 = 1.0;
$l15 = 1.0;
$l4 = $l14 + (-7.5);
if ((($l4 < (1.0)))) { goto B2663; }
$l15 = 1.0;
if ((($l4 != $l4))) { goto B2663; }
$l15 = $l4;
if ((($l4 != (1.0)))) { goto B2663; }
$l15 = 1.0;
B2663:
$l4 = $l37 + (-9.0);
if ((($l4 < (1.0)))) { goto B2675; }
if ((($l4 != $l4))) { goto B2675; }
$l36 = $l4;
if ((($l4 != (1.0)))) { goto B2675; }
$l36 = 1.0;
B2675:
F1399::run(($l7 + 11568) & 0xFFFFFFFF, 3.75, 4.5, $l15, $l36, 0.0, $l23);
$l36 = 1.0;
$l15 = 1.0;
$l4 = $l14 + (-8.25);
if ((($l4 < (1.0)))) { goto B2689; }
$l15 = 1.0;
if ((($l4 != $l4))) { goto B2689; }
$l15 = $l4;
if ((($l4 != (1.0)))) { goto B2689; }
$l15 = 1.0;
B2689:
$l25 = ($l7 + 1728) & 0xFFFFFFFF;
$l4 = $l37 + (-9.75);
if ((($l4 < (1.0)))) { goto B2702; }
if ((($l4 != $l4))) { goto B2702; }
$l36 = $l4;
if ((($l4 != (1.0)))) { goto B2702; }
$l36 = 1.0;
B2702:
F2548::run(($l7 + 11568) & 0xFFFFFFFF, 4.125, 4.875, $l15, $l36, 0.0, 4286019447);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 64);
namespace\__storeI64($l7 + 1720, (namespace\__loadI64($l7 + 16280)));
namespace\__storeI64($l7 + 1712, (namespace\__loadI64($l7 + 16272)));
namespace\__storeI64($l7 + 1704, (namespace\__loadI64($l7 + 16264)));
namespace\__storeI64($l7 + 1696, (namespace\__loadI64($l7 + 16256)));
$l25 = (F140::run(($l1 + 3024) & 0xFFFFFFFF, ($l7 + 1696) & 0xFFFFFFFF));
namespace\__storeI64($l7 + 1672, 0);
namespace\__storeI64($l7 + 1664, 0);
namespace\__storeF64($l7 + 1688, $l37);
namespace\__storeF64($l7 + 1680, $l14);
namespace\__zero24($l7 + 512);
F141::run(($l7 + 11456) & 0xFFFFFFFF, 13, ($l7 + 1664) & 0xFFFFFFFF, $l27, $l25, 0, 0, ($l7 + 512) & 0xFFFFFFFF);
$l21 = (F143::run(($l7 + 11456) & 0xFFFFFFFF, ($l1 + 4352) & 0xFFFFFFFF));
$l9 = (namespace\__loadI64($l1 + 4360));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B2446; }
$l25 = (namespace\__loadI32($l1 + 4352));
if ((((namespace\__loadI64($l1 + 4368)) !== 0))) { goto B2741; }
namespace\__store24($l7 + 512, 0, $l9, $l25);
namespace\f144(($l7 + 512) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$l25 = (namespace\__loadI32($l7 + 512));
$l9 = (namespace\__loadI64($l7 + 520));
namespace\__store24($l1 + 4352, (namespace\__loadI64($l7 + 528)), $l9, $l25);
B2741:
$l25 = ($l25 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$t697 = namespace\__loadI32($l25 + 240);
$t698 = namespace\__loadI64($l25 + 248);
$t699 = namespace\__loadI64($l25 + 256);
F300::run($t697, $t698, $t699);
namespace\__storeI64($l25 + 256, (namespace\__loadI64($l7 + 11584)));
namespace\__storeI64($l25 + 248, (namespace\__loadI64($l7 + 11576)));
namespace\__storeI64($l25 + 240, (namespace\__loadI64($l7 + 11568)));
F905::run($l1, ($l7 + 11456) & 0xFFFFFFFF, $l3, $l6);
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 11456) & 0xFFFFFFFF, 112);
goto B67;
B2447:
if ((((($l25 + 4294967291) & 0xFFFFFFFF) > 2))) { goto B2775; }
F285::run(($l7 + 512) & 0xFFFFFFFF, $l8, $l3, 1239848);
if (((namespace\__loadI328U($l7 + 512)))) { goto B2782; }
$l21 = 0;
$l9 = 6;
$l8 = 0;
$l26 = 1051715;
$t706 = ($l25 + 4294967290) & 0xFFFFFFFF;
if ($t706 === 0) { goto B2779; } elseif ($t706 === 1) { goto B2781; } else { goto B2780; }
B2782:
$l9 = (namespace\__loadI64($l7 + 528));
$l8 = (namespace\__loadI32($l7 + 524));
$l26 = (namespace\__loadI32($l7 + 520));
$l21 = (namespace\__loadI64($l7 + 536));
goto B2779;
B2781:
$l9 = 5;
$l26 = 1052149;
goto B2779;
B2780:
$l9 = 0;
$l26 = 1098293;
$l21 = 0;
B2779:
namespace\__storeI32($l7 + 11436, $l8);
namespace\__storeI32($l7 + 11432, $l26);
namespace\__storeI64($l7 + 11448, $l21);
namespace\__storeI64($l7 + 11440, $l9);
$l37 = 0.0;
$l25 = (int)((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9) === 0));
if (($l25)) { goto B2816; }
$t712 = namespace\__loadF64($l12 + 2848);
$t713 = namespace\__loadI328U($l12 + 3126);
$t714 = namespace\__loadI328U($l12 + 3127);
$l37 = (F1250::run($l2, $l13, ($l7 + 11432) & 0xFFFFFFFF, $l15, $t712, $t713, $t714));
B2816:
$l14 = (namespace\__loadF64($l7 + 16344));
$l14 = (($l14 > (0.0))) ? $l14 : (4.5);
namespace\__storeF64($l7 + 11424, $l14);
$l36 = (namespace\__loadF64($l7 + 16320));
$l36 = (($l36 > (0.0))) ? $l36 : (0.75);
namespace\__storeF64($l7 + 11400, $l36);
$l17 = (namespace\__loadF64($l7 + 16336));
$l17 = (($l17 > (0.0))) ? $l17 : (0.75);
namespace\__storeF64($l7 + 11416, $l17);
$l38 = (namespace\__loadF64($l7 + 16328));
$l38 = (($l38 > (0.0))) ? $l38 : (4.5);
namespace\__storeF64($l7 + 11408, $l38);
$t720 = namespace\__loadF64($l7 + 16312);
$t721 = namespace\__loadF64($l7 + 16296);
$l4 = (F2545::run(($l12 + 1472) & 0xFFFFFFFF, $l4, ($l25) ? (12.0) : (16.0), (\ceil((((((($l37 + $l14) + $l38) + $t720) + $t721) * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)));
$t723 = namespace\__loadF64($l7 + 16288);
$t724 = namespace\__loadF64($l7 + 16304);
$l5 = (F2545::run(($l12 + 1496) & 0xFFFFFFFF, $l5, 12.0, ((($l34 + $l36) + $l17) + $t723) + $t724));
namespace\__storeI32($l7 + 1660, 4293914607);
if (((((F101::run(($l12 + 3048) & 0xFFFFFFFF, ($l7 + 1660) & 0xFFFFFFFF)) & 1) === 0))) { goto B2445; }
if ((((namespace\__loadI328U($l12 + 2732)) !== 9))) { goto B2445; }
namespace\__storeI32($l7 + 1656, 4278190080);
if (((((F101::run(($l12 + 2728) & 0xFFFFFFFF, ($l7 + 1656) & 0xFFFFFFFF)) & 1) === 0))) { goto B2445; }
$t732 = namespace\__loadI32($l1 + 728);
$t733 = namespace\__loadI64($l1 + 736);
F554::run(($l7 + 8248) & 0xFFFFFFFF, $t732, $t733, $l10);
namespace\__storeI328($l7 + 11030, 0);
namespace\__storeI3216($l7 + 11028, 2);
namespace\__storeI32($l7 + 11024, $l22);
namespace\__storeI64($l7 + 11016, 4604930618986332160);
namespace\__storeI328($l7 + 11014, 0);
namespace\__storeI3216($l7 + 11012, 2);
namespace\__storeI32($l7 + 11008, $l22);
namespace\__storeI64($l7 + 11000, 4604930618986332160);
namespace\__storeI328($l7 + 10998, 0);
namespace\__storeI3216($l7 + 10996, 2);
namespace\__storeI32($l7 + 10992, $l22);
namespace\__storeI64($l7 + 10984, 4604930618986332160);
namespace\__storeI328($l7 + 10982, 0);
namespace\__storeI3216($l7 + 10980, 2);
namespace\__storeI32($l7 + 10976, $l22);
namespace\__storeI64($l7 + 10968, 4604930618986332160);
if (((((F1495::run(($l7 + 9008) & 0xFFFFFFFF)) & 1) === 0))) { goto B2880; }
namespace\__storeI64($l7 + 9048, -4647714812233515008);
namespace\__storeI64($l7 + 9040, -4647714812233515008);
namespace\__storeI64($l7 + 9064, 0);
namespace\__storeI64($l7 + 9056, 0);
namespace\__storeI64($l7 + 9032, 4609434218613702656);
namespace\__storeI64($l7 + 9024, 4609434218613702656);
namespace\__storeI64($l7 + 9016, 4609434218613702656);
namespace\__storeI64($l7 + 9008, 4609434218613702656);
B2880:
$l17 = (namespace\__loadF64($l7 + 11096));
$l27 = (F134::run($l27, ($l7 + 8248) & 0xFFFFFFFF));
goto B2442;
B2775:
F285::run(($l7 + 512) & 0xFFFFFFFF, $l8, $l3, 1239848);
if ((((namespace\__loadI328U($l7 + 512)) === 1))) { goto B2901; }
$l9 = 0;
$l27 = 0;
$l26 = 1098293;
$l21 = 0;
goto B2900;
B2901:
$l21 = (namespace\__loadI64($l7 + 536));
$l9 = (namespace\__loadI64($l7 + 528));
$l27 = (namespace\__loadI32($l7 + 524));
$l26 = (namespace\__loadI32($l7 + 520));
B2900:
namespace\__storeI64($l7 + 8224, $l21);
namespace\__storeI64($l7 + 8216, $l9);
namespace\__storeI32($l7 + 8212, $l27);
namespace\__storeI32($l7 + 8208, $l26);
F285::run(($l7 + 512) & 0xFFFFFFFF, $l8, $l3, 1239608);
if (((namespace\__loadI328U($l7 + 512)))) { goto B2926; }
namespace\__storeI64($l7 + 8188, 0);
namespace\__storeI32($l7 + 8184, 1098293);
namespace\__storeI64($l7 + 8196, 0);
namespace\__storeI32($l7 + 8204, 0);
goto B2925;
B2926:
namespace\__storeI64($l7 + 8200, (namespace\__loadI64($l7 + 536)));
namespace\__storeI64($l7 + 8192, (namespace\__loadI64($l7 + 528)));
namespace\__storeI64($l7 + 8184, (namespace\__loadI64($l7 + 520)));
B2925:
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9) !== 0))) { goto B2945; }
$l9 = (namespace\__loadI64($l7 + 8200));
$t751 = namespace\__loadI64($l7 + 8192);
$l32 = ((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t751) === 0)) ? $l32 : 4285887861;
$l25 = ($l7 + 8184) & 0xFFFFFFFF;
if ((($l21 < 1))) { goto B2943; }
$l27 = ($l7 + 8208) & 0xFFFFFFFF;
goto B2944;
B2945:
$l9 = (namespace\__loadI64($l7 + 8200));
if ((($l25 !== 8))) { goto B2960; }
if ((($l9 < 1))) { goto B2963; }
namespace\f64(($l7 + 8184) & 0xFFFFFFFF);
B2963:
namespace\__storeI64($l7 + 8164, 0);
namespace\__storeI32($l7 + 8160, 1098293);
namespace\__storeI64($l7 + 8172, 0);
namespace\__storeI32($l7 + 8180, 0);
F1067::run(($l7 + 8136) & 0xFFFFFFFF, ($l7 + 8208) & 0xFFFFFFFF);
if ((($l21 < 1))) { goto B2973; }
namespace\f64(($l7 + 8208) & 0xFFFFFFFF);
B2973:
$l21 = (namespace\__loadI64($l7 + 8144));
if ((((namespace\__loadI64($l7 + 8152)) === 0))) { goto B2980; }
namespace\f80((namespace\__loadI6432U($l7 + 8136)));
B2980:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l21 === 0))) === 0))) { goto B2989; }
$l25 = ($l7 + 8160) & 0xFFFFFFFF;
goto B2943;
B2989:
namespace\f179(($l7 + 8160) & 0xFFFFFFFF, 1048963, 3, 1139211297);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
continue 1;
}
B2960:
$l25 = ($l7 + 8208) & 0xFFFFFFFF;
if ((($l9 < 1))) { goto B2943; }
$l27 = ($l7 + 8184) & 0xFFFFFFFF;
B2944:
namespace\f64($l27);
B2943:
$l11 = (namespace\__loadI64($l25));
$l9 = (namespace\__loadI64($l25 + 8));
$l21 = (namespace\__loadI64($l25 + 16));
namespace\__storeI64($l7 + 8128, $l21);
namespace\__storeI64($l7 + 8120, $l9);
namespace\__storeI64($l7 + 8112, $l11);
$l37 = (namespace\__loadF64($l7 + 16320));
$l36 = (namespace\__loadF64($l7 + 16328));
$l17 = (namespace\__loadF64($l7 + 16336));
$l14 = (namespace\__loadF64($l7 + 16344));
$l25 = (F1363::run($l8, $l3, 1245032, 20));
$l38 = 0.0;
$l14 = (($l14 > (0.0))) ? $l14 : (1.5);
$l27 = (int)(($l17 > (0.0)));
$l36 = (($l36 > (0.0))) ? $l36 : (1.5);
$l26 = (int)(($l37 > (0.0)));
$l39 = $l15 * (1.3333333333333333);
$t771 = namespace\__loadF64($l12 + 2848);
$t772 = namespace\__loadI328U($l12 + 3126);
$t773 = namespace\__loadI328U($l12 + 3127);
$l43 = (F1250::run($l2, $l13, 1244864, $l15, $t771, $t772, $t773)) * (1.3333333333333333);
$t775 = \floor((($l39 * (1.05)) + (0.5)));
$l39 = \floor((((($l43 > (1.0))) ? $l43 : ($l39 * (0.525))) + (0.5)));
$l43 = $t775 - $l39;
if (((((int)(($l43 >= (0.0)))) === 0))) { goto B3031; }
$l38 = $l43;
if ((($l43 != (0.0)))) { goto B3031; }
$l38 = 0.0;
B3031:
$l17 = ($l27) ? $l17 : (0.75);
$l37 = ($l26) ? $l37 : (0.75);
$t778 = namespace\__loadF64($l7 + 16296);
$t779 = namespace\__loadF64($l7 + 16312);
$l38 = $t778 + ($t779 + ($l36 + ($l14 + ((($l39 * ((float)$l25)) + $l38) * (0.75)))));
if ((($l38 < $l4))) { goto B2444; }
if ((($l4 != $l4))) { goto B2444; }
$l39 = $l4;
if ((($l38 != $l4))) { goto B2443; }
$l39 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l38))[1]))))[1];
goto B2443;
B2446:
namespace\f48(569605648, 997);
namespace\__trap();
B2445:
F1960::run(($l7 + 8232) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16288) & 0xFFFFFFFF, 4293914607, $l22, 0.0, 0);
$l17 = (namespace\__loadF64($l7 + 8240));
$l27 = (namespace\__loadI32($l7 + 8232));
goto B2442;
B2444:
$l39 = $l38;
B2443:
$l4 = (F2545::run(($l12 + 1472) & 0xFFFFFFFF, $l4, 16.0, $l39));
$t786 = namespace\__loadF64($l7 + 16288);
$t787 = namespace\__loadF64($l7 + 16304);
$l5 = (F2545::run(($l12 + 1496) & 0xFFFFFFFF, $l5, 12.0, ((($l34 + $l37) + $l17) + $t786) + $t787));
namespace\__storeI32($l7 + 1652, 4294967295);
if (((((F101::run(($l12 + 3048) & 0xFFFFFFFF, ($l7 + 1652) & 0xFFFFFFFF)) & 1) === 0))) { goto B3083; }
if ((((int)(((namespace\__loadI328U($l12 + 2732)) !== 8))) | $l20)) { goto B3083; }
$l25 = 1;
F2547::run(($l7 + 8096) & 0xFFFFFFFF, $l1, $l10, 1);
goto B3082;
B3083:
F1960::run(($l7 + 8096) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16288) & 0xFFFFFFFF, ($l20) ? 1307570159 : 4294967295, $l22, 0.0, 1);
$l25 = 0;
B3082:
namespace\__storeI32($l7 + 8092, $l32);
$l27 = (namespace\__loadI32($l7 + 8096));
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9) === 0))) { goto B3102; }
$l26 = 1;
$t795 = namespace\__loadF64($l7 + 16312);
$t796 = namespace\__loadF64($l7 + 16288);
$t797 = namespace\__loadF64($l7 + 8104);
$l8 = (F121::run($l2, ($l1 + 2776) & 0xFFFFFFFF, $l13, ($l7 + 8112) & 0xFFFFFFFF, $l15, ($l7 + 8092) & 0xFFFFFFFF, $l14 + $t795, $l16 + ($t796 + $l37), $t797, 0.0, 1, $l19, $l18, 0));
if ((($l21 >= 1))) { goto B3101; }
goto B3100;
B3102:
$l26 = 0;
$l8 = 0;
if ((($l21 < 1))) { goto B3100; }
B3101:
namespace\f64(($l7 + 8112) & 0xFFFFFFFF);
B3100:
if ((($l25 === 0))) { goto B3123; }
namespace\__storeI64($l7 + 2232, 0);
namespace\__storeI64($l7 + 2240, 0);
namespace\__storeI64($l7 + 2248, 0);
namespace\__storeI64($l7 + 2256, 0);
$t802 = namespace\__loadF64($l7 + 16312);
$l14 = $l14 + $t802;
$t803 = namespace\__loadF64($l7 + 16288);
$l37 = $l37 + $t803;
$t804 = namespace\__loadF64($l7 + 16296);
$l36 = $l36 + $t804;
$t805 = namespace\__loadF64($l7 + 16304);
$l17 = $l17 + $t805;
goto B3122;
B3123:
namespace\__storeI64($l7 + 2256, (namespace\__loadI64($l7 + 16312)));
namespace\__storeI64($l7 + 2248, (namespace\__loadI64($l7 + 16304)));
namespace\__storeI64($l7 + 2240, (namespace\__loadI64($l7 + 16296)));
namespace\__storeI64($l7 + 2232, (namespace\__loadI64($l7 + 16288)));
B3122:
namespace\__storeF64($l7 + 8064, $l36);
namespace\__storeF64($l7 + 8080, $l14);
namespace\__storeF64($l7 + 8056, $l37);
namespace\__storeF64($l7 + 8072, $l17);
F2549::run(($l7 + 7944) & 0xFFFFFFFF, $l1, $l3, $l27, ($l7 + 16256) & 0xFFFFFFFF, ($l7 + 8056) & 0xFFFFFFFF, ($l7 + 2232) & 0xFFFFFFFF, $l4, $l5, $l8, $l26, $l6);
if ((($l25 === 0))) { goto B3155; }
namespace\__storeI64($l7 + 1624, 0);
namespace\__storeI64($l7 + 1616, 0);
namespace\__storeF64($l7 + 1640, $l5);
namespace\__storeF64($l7 + 1632, $l4);
$t811 = namespace\__loadI32($l1 + 3152);
$t812 = namespace\__loadI64($l1 + 3160);
$l25 = ($l1 + 4352) & 0xFFFFFFFF;
F142::run(($l7 + 7944) & 0xFFFFFFFF, ($l7 + 1616) & 0xFFFFFFFF, $t811, $t812, $l25);
namespace\__zero24($l7 + 7920);
F2286::run(($l7 + 7920) & 0xFFFFFFFF, $l4, $l5, 0.001, 3212211830);
$l21 = (F143::run(($l7 + 7944) & 0xFFFFFFFF, $l25));
$l9 = (namespace\__loadI64($l1 + 4360));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B3154; }
$l25 = (namespace\__loadI32($l1 + 4352));
if ((((namespace\__loadI64($l1 + 4368)) !== 0))) { goto B3178; }
namespace\__store24($l7 + 512, 0, $l9, $l25);
namespace\f144(($l7 + 512) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$l25 = (namespace\__loadI32($l7 + 512));
$l9 = (namespace\__loadI64($l7 + 520));
namespace\__store24($l1 + 4352, (namespace\__loadI64($l7 + 528)), $l9, $l25);
B3178:
$l25 = ($l25 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$t822 = namespace\__loadI32($l25 + 240);
$t823 = namespace\__loadI64($l25 + 248);
$t824 = namespace\__loadI64($l25 + 256);
F300::run($t822, $t823, $t824);
namespace\__storeI64($l25 + 256, (namespace\__loadI64($l7 + 7936)));
namespace\__storeI64($l25 + 248, (namespace\__loadI64($l7 + 7928)));
namespace\__storeI64($l25 + 240, (namespace\__loadI64($l7 + 7920)));
B3155:
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 7944) & 0xFFFFFFFF, 112);
goto B67;
B3154:
namespace\f48(569605648, 1604);
namespace\__trap();
B2442:
if (($l25)) { goto B3217; }
if ((($l13 < 14))) { goto B3221; }
$t830 = namespace\__loadI64($l2 + 32);
if ((!namespace\__ltu64(((($l13 + 4294967282) & 0xFFFFFFFF)), $t830))) { goto B3221; }
$l37 = (F1456::run(0.0, $l4, $l37, 1));
goto B3220;
B3221:
$l37 = (($l4 > $l37)) ? ((($l4 - $l37) * (0.5)) + (0.0)) : (0.0);
B3220:
if ((($l37 < $l14))) { goto B3233; }
if ((($l37 != $l37))) { goto B3233; }
if ((($l37 == $l14))) { goto B3238; }
$l14 = $l37;
goto B3233;
B3238:
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l37))[1]))))[1];
B3233:
$l25 = 1;
$t836 = namespace\__loadF64($l7 + 16288);
$l26 = (F121::run($l2, ($l1 + 2776) & 0xFFFFFFFF, $l13, ($l7 + 11432) & 0xFFFFFFFF, $l15, ($l7 + 16252) & 0xFFFFFFFF, $l14, $l16 + ($t836 + $l36), $l17, 0.0, 1, $l19, $l18, 0));
if ((($l21 < 1))) { goto B3215; }
goto B3216;
B3217:
$l25 = 0;
$l26 = 0;
if ((($l21 < 1))) { goto B3215; }
B3216:
namespace\f64(($l7 + 11432) & 0xFFFFFFFF);
B3215:
F2549::run($l0, $l1, $l3, $l27, ($l7 + 16256) & 0xFFFFFFFF, ($l7 + 11400) & 0xFFFFFFFF, ($l7 + 16288) & 0xFFFFFFFF, $l4, $l5, $l26, $l25, $l6);
B67:
$__bloodpdfEngineG0 = ($l7 + 16448) & 0xFFFFFFFF;
}
}
