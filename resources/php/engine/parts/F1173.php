<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1173 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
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
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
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
$l34 = 0;
$l35 = 0.0;
$l36 = 0.0;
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
$l47 = 0;
$l4 = ($__bloodpdfEngineG0 - 5472) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__storeI328($l2 + 700, 0);
namespace\__zero24($l4 + 320);
namespace\__storeI64($l4 + 312, 0);
$l5 = (namespace\__loadI64($l2 + 296));
if ((($l5 === 0))) { goto B53; }
$l6 = ($l2 + 288) & 0xFFFFFFFF;
$l7 = (namespace\__loadI32($l6));
if (((F1174::run($l7, $l5)) & 1)) { goto B58; }
F1175::run($l6);
goto B53;
B58:
if ((((namespace\__loadI328U($l2 + 681)) !== 1))) { goto B68; }
namespace\__storeI328($l2 + 686, 0);
namespace\__storeI328($l2 + 681, 0);
$l8 = (namespace\__loadF64($l2 + 464));
namespace\__storeI64($l2 + 464, 0);
$l9 = (namespace\__loadF64($l2 + 472));
namespace\__storeI64($l2 + 472, 0);
$t9 = namespace\__loadF64($l2 + 576);
namespace\__storeF64($l2 + 576, ($l8 + $l9) + $t9);
B68:
$l10 = (namespace\__loadI32($l2 + 292));
namespace\__storeI64($l6, 0);
namespace\__storeI64($l6 + 8, 0);
$l11 = (namespace\__loadI64($l2 + 304));
namespace\__storeI64($l6 + 16, 0);
$l12 = (namespace\__loadI64($l0 + 736));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B94; }
$l6 = (namespace\__loadI328U($l2 + 192));
$l8 = (namespace\__loadF64($l2 + 152));
$l13 = (namespace\__loadI32($l0 + 728));
$l14 = ($l13 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI328U((($l14 + 3104) & 0xFFFFFFFF)));
if (((namespace\__loadI328U($l2 + 680)))) { goto B90; }
if ((((namespace\__loadI328U($l14 + 3035)) !== 18))) { goto B90; }
if (((namespace\__loadI328U($l14 + 3069)))) { goto B90; }
$t24 = namespace\__loadI32($l2 + 640);
F587::run(($l4 + 168) & 0xFFFFFFFF, ($l0 + 1752) & 0xFFFFFFFF, $t24);
$l16 = (namespace\__loadI64($l4 + 168));
if (((($l16 & 255) !== 1))) { goto B90; }
$l16 = (($l16 >> 32) & 4294967295);
if (((($l16 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B123; }
namespace\f48(1123697117, 108);
namespace\__trap();
B123:
$l17 = ($l13 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$t28 = namespace\__loadI32($l17 + 1952);
$t29 = namespace\__loadI64((($l17 + 1960) & 0xFFFFFFFF));
$t30 = namespace\__loadI3216U($l17 + 3012);
$t31 = namespace\__loadI328U($l17 + 3049);
$t32 = namespace\__loadF64($l17 + 2960);
$l18 = (F1176::run($l1, $t28, $t29, $t30, $t31, $t32));
$t34 = namespace\__loadF64($l17 + 2808);
$l9 = (F117::run($l1, $l18, $t34));
$t36 = namespace\__loadF64($l17 + 2808);
$l19 = (F118::run($l1, $l18, $t36));
$l20 = -$l19;
$t38 = namespace\__loadF64($l17 + 2816);
$t39 = namespace\__loadF64($l14 + 2816);
if ((($t38 == $t39))) { goto B93; }
goto B92;
B94:
namespace\f48(1123697117, 69);
namespace\__trap();
B93:
$t41 = namespace\__loadI328U($l17 + 3050);
$t42 = namespace\__loadI328U($l14 + 3050);
if ((($t41 !== $t42))) { goto B92; }
$t44 = namespace\__loadI328U($l17 + 3051);
$t45 = namespace\__loadI328U($l14 + 3051);
if ((($t44 !== $t45))) { goto B92; }
$l19 = $l9 - $l19;
goto B91;
B92:
$l19 = (F1177::run($l1, $l18, $l17));
B91:
F1178::run(($l4 + 2272) & 0xFFFFFFFF, $l1, $l18, $l17);
F257::run(($l4 + 152) & 0xFFFFFFFF, 352, (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1)), 2247394235);
namespace\__storeI64($l4 + 704, 0);
namespace\__storeI32($l4 + 700, 0);
namespace\__storeI64($l4 + 2348, 0);
namespace\__storeI32($l4 + 2344, 1098060);
namespace\__storeI64($l4 + 2356, 0);
namespace\__storeI32($l4 + 2364, 0);
namespace\__storeI64($l4 + 2212, 0);
namespace\__storeI32($l4 + 2208, 1098060);
namespace\__storeI328($l4 + 2200, 0);
namespace\__storeI64($l4 + 2220, 0);
namespace\__storeI32($l4 + 2228, 0);
namespace\__storeI32($l4 + 2524, $l18);
namespace\__storeI32($l4 + 2520, 4294967295);
namespace\__storeI64($l4 + 2512, -1);
namespace\__storeI64($l4 + 712, (namespace\__loadI64($l4 + 160)));
namespace\__storeI6432($l4 + 696, (namespace\__loadI64($l4 + 152)));
namespace\__storeI328($l4 + 2544, 0);
namespace\__storeI64($l4 + 2456, 4618441417868443648);
namespace\__storeI64($l4 + 2448, 4613937818241073152);
namespace\__storeI64($l4 + 2440, 4621256167635550208);
namespace\__storeI64($l4 + 2432, 4622945017495814144);
namespace\__storeI64($l4 + 2424, 0);
namespace\__storeF64($l4 + 2416, $l19);
namespace\__storeF64($l4 + 2408, $l20);
namespace\__storeF64($l4 + 2400, $l9);
namespace\__storeI64($l4 + 2392, 0);
namespace\__storeI32($l4 + 2528, 0);
namespace\__fill($__bloodpdfEngineM, ($l4 + 2464) & 0xFFFFFFFF, 0, 48);
namespace\__storeI32($l4 + 2540, 4294967295);
namespace\__storeI64($l4 + 2532, -1);
namespace\__storeI328($l4 + 2545, 0);
namespace\__storeI32($l4 + 2368, 1098060);
namespace\__storeI64($l4 + 2372, 0);
namespace\__storeI64($l4 + 2380, 0);
namespace\__storeI32($l4 + 2388, 0);
F1179::run(($l4 + 696) & 0xFFFFFFFF, ($l4 + 2200) & 0xFFFFFFFF);
$l16 = $l5;
$l14 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B210; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 344) & 0xFFFFFFFF, $l14, 352);
if ((($l11 !== 0))) { goto B216; }
F1180::run(($l4 + 344) & 0xFFFFFFFF);
B216:
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l14 = ($l14 + 352) & 0xFFFFFFFF;
F1179::run(($l4 + 696) & 0xFFFFFFFF, ($l4 + 344) & 0xFFFFFFFF);
continue 1;
}
B210:
$l16 = (namespace\__loadI64(0 + 1299160));
$l21 = $l16 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l21 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1)))) | ($l16 & -4294967296));
F1181::run($l7, (($l11 === 0)) ? $l5 : 0, $l11);
namespace\__storeI6432(0 + 1299160, $l16);
$l11 = (namespace\__loadI64($l4 + 712));
$l5 = (namespace\__loadI64($l4 + 704));
$l10 = (namespace\__loadI32($l4 + 700));
$l7 = (namespace\__loadI32($l4 + 696));
B90:
$l9 = ($l6) ? $l8 : (-1.0);
if (((namespace\__loadI328U($l2 + 698)))) { goto B243; }
namespace\__storeI328($l2 + 698, 1);
$t59 = namespace\__loadI32($l2 + 640);
F587::run(($l4 + 136) & 0xFFFFFFFF, ($l0 + 2008) & 0xFFFFFFFF, $t59);
$l16 = (namespace\__loadI64($l4 + 136));
if (((($l16 & 255) === 1))) { goto B250; }
$l6 = (namespace\__loadI32($l2 + 672));
if ((($l6 === 4294967295))) { goto B243; }
$l16 = $l6 << (32 & 63);
B250:
namespace\__storeI64($l4 + 2104, 0);
namespace\__storeI64($l4 + 2112, 0);
namespace\__storeI64($l4 + 2120, 0);
namespace\__storeI64($l4 + 2128, 0);
$l22 = (($l16 >> 32) & 4294967295);
$l23 = ($l22 & 0xFFFFFFFF);
$l24 = ($l4 + 1912) & 0xFFFFFFFF;
$l25 = ($l4 + 1456) & 0xFFFFFFFF;
$l26 = ($l4 + 1424) & 0xFFFFFFFF;
$l27 = ((($l4 + 1096) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = 0;
$l6 = 0;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l16))) { goto B243; }
$l14 = ($l7 + $l6) & 0xFFFFFFFF;
$l18 = (namespace\__loadI328U($l14));
$t66 = $l18;
if ($t66 === 0) { goto B279; } elseif ($t66 === 1) { goto B278; } elseif ($t66 === 2) { goto B278; } elseif ($t66 === 3) { goto B243; } else { goto B280; }
B280:
if ((($l18 !== 8))) { goto B278; }
goto B243;
B279:
$l21 = (namespace\__loadI64((($l14 + 24) & 0xFFFFFFFF)));
$t69 = namespace\__loadI64((($l14 + 16) & 0xFFFFFFFF));
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t69) === 0))) { goto B278; }
$l18 = ($l14 + 8) & 0xFFFFFFFF;
if (((F1182::run($l18)) & 1)) { goto B278; }
if (((namespace\__loadI328U($l14)))) { goto B243; }
$l21 = (namespace\__loadI64((($l14 + 24) & 0xFFFFFFFF)));
$t76 = namespace\__loadI64((($l14 + 16) & 0xFFFFFFFF));
$l28 = (($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t76;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l21 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B317; }
$l21 = 0;
goto B316;
B317:
F159::run(($l4 + 2200) & 0xFFFFFFFF, $l18, $l21);
if (((F1183::run((namespace\__loadI32($l4 + 2200)))) & 1)) { goto B315; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = (F1184::run($l18, $l21));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B316; }
F159::run(($l4 + 1488) & 0xFFFFFFFF, $l18, $l21);
if (((F1183::run((namespace\__loadI32($l4 + 1488)))) & 1)) { continue 1; }
break;
}
B316:
namespace\__storeI64($l4 + 5452, 0);
namespace\__storeI32($l4 + 5448, 1098060);
namespace\__storeI64($l4 + 5460, 0);
namespace\__storeI32($l4 + 5468, 0);
namespace\__storeI64($l4 + 5428, 0);
namespace\__storeI32($l4 + 5424, 1098060);
namespace\__storeI64($l4 + 5436, 0);
namespace\__storeI32($l4 + 5444, 0);
if ((($l21 === 0))) { goto B312; }
goto B311;
B315:
$l21 = (F1184::run($l18, $l21));
continue 1;
}
B312:
$l29 = (($l4 + 5424) & 0xFFFFFFFF) | 4;
$l21 = (namespace\__loadI64($l18 + 16));
namespace\__storeI64($l4 + 5416, $l21);
namespace\__storeI64($l4 + 5408, (namespace\__loadI64($l18 + 8)));
namespace\__storeI64($l4 + 5400, (namespace\__loadI64($l18)));
if ((($l21 > 0))) { goto B310; }
if ((($l21 === -5764607523034234880))) { goto B310; }
goto B309;
B311:
$l28 = (namespace\__loadI64((($l14 + 24) & 0xFFFFFFFF)));
$t94 = namespace\__loadI64((($l14 + 16) & 0xFFFFFFFF));
if ((namespace\__ltu64(((($l28 < -6917529027641081856)) ? (((($l28 >> 56) & 255)) & 31) : $t94), $l21))) { goto B373; }
namespace\f564(($l4 + 112) & 0xFFFFFFFF, $l18, 0, $l21, 0, 789259259);
$l30 = (namespace\__loadI64($l4 + 112));
namespace\__storeI64($l4 + 5400, $l30);
$l28 = (namespace\__loadI64($l4 + 128));
namespace\__storeI64($l4 + 5416, $l28);
$l31 = (namespace\__loadI64($l4 + 120));
namespace\__storeI64($l4 + 5408, $l31);
namespace\__storeI64($l4 + 1208, $l28);
namespace\__storeI64($l4 + 1192, $l30);
namespace\__storeI64($l4 + 1200, $l31);
if ((($l28 > 0))) { goto B393; }
if ((($l28 !== -5764607523034234880))) { goto B392; }
B393:
namespace\f73(($l4 + 1192) & 0xFFFFFFFF);
B392:
if ((($l28 < 1))) { goto B401; }
namespace\f64(($l4 + 5400) & 0xFFFFFFFF);
B401:
if ((((namespace\__loadI64($l4 + 5464)) < 1))) { goto B406; }
namespace\f64(($l4 + 5448) & 0xFFFFFFFF);
B406:
namespace\__storeI64($l4 + 5464, (namespace\__loadI64($l4 + 1208)));
namespace\__storeI64($l4 + 5456, (namespace\__loadI64($l4 + 1200)));
namespace\__storeI64($l4 + 5448, (namespace\__loadI64($l4 + 1192)));
$l28 = (namespace\__loadI64((($l14 + 24) & 0xFFFFFFFF)));
$t108 = namespace\__loadI64((($l14 + 16) & 0xFFFFFFFF));
namespace\f564(($l4 + 88) & 0xFFFFFFFF, $l18, $l21, (($l28 < -6917529027641081856)) ? (((($l28 >> 56) & 255)) & 31) : $t108, 0, 789259259);
$l28 = (namespace\__loadI64($l4 + 88));
namespace\__storeI64($l4 + 5376, $l28);
$l21 = (namespace\__loadI64($l4 + 104));
namespace\__storeI64($l4 + 5392, $l21);
$l30 = (namespace\__loadI64($l4 + 96));
namespace\__storeI64($l4 + 5384, $l30);
namespace\__storeI64($l4 + 1184, $l21);
namespace\__storeI64($l4 + 1168, $l28);
namespace\__storeI64($l4 + 1176, $l30);
if ((($l21 > 0))) { goto B435; }
if ((($l21 !== -5764607523034234880))) { goto B434; }
B435:
namespace\f73(($l4 + 1168) & 0xFFFFFFFF);
B434:
if ((($l21 < 1))) { goto B443; }
namespace\f64(($l4 + 5376) & 0xFFFFFFFF);
B443:
namespace\__storeI64($l4 + 5440, (namespace\__loadI64($l4 + 1184)));
namespace\__storeI64($l4 + 5432, (namespace\__loadI64($l4 + 1176)));
namespace\__storeI64($l4 + 5424, (namespace\__loadI64($l4 + 1168)));
goto B308;
B373:
namespace\f48(394629629, 64);
namespace\__trap();
B310:
namespace\f73(($l4 + 5400) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 5464)) < 1))) { goto B309; }
namespace\f64(($l4 + 5448) & 0xFFFFFFFF);
B309:
namespace\__storeI64($l29, 0);
namespace\__storeI64($l29 + 8, 0);
namespace\__storeI32($l29 + 16, 0);
namespace\__storeI64($l4 + 5464, (namespace\__loadI64($l4 + 5416)));
namespace\__storeI64($l4 + 5456, (namespace\__loadI64($l4 + 5408)));
namespace\__storeI64($l4 + 5448, (namespace\__loadI64($l4 + 5400)));
namespace\__storeI32($l4 + 5424, 1098060);
B308:
$l21 = (namespace\__loadI64((($l14 + 160) & 0xFFFFFFFF)));
namespace\__storeI64($l4 + 5368, $l21);
namespace\__storeI64($l4 + 5360, (namespace\__loadI64((($l14 + 152) & 0xFFFFFFFF))));
namespace\__storeI64($l4 + 5352, (namespace\__loadI64((($l14 + 144) & 0xFFFFFFFF))));
if ((($l21 > 0))) { goto B484; }
if ((($l21 !== -5764607523034234880))) { goto B483; }
B484:
namespace\f73(($l4 + 5352) & 0xFFFFFFFF);
B483:
$l18 = (namespace\__loadI32((($l14 + 328) & 0xFFFFFFFF)));
$l21 = (namespace\__loadI64($l4 + 5440));
$t130 = namespace\__loadI64($l4 + 5432);
if (((((int)((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t130) === 0))) === 0))) { goto B498; }
if ((($l21 < 1))) { goto B504; }
namespace\f64(($l4 + 5424) & 0xFFFFFFFF);
B504:
F257::run(($l4 + 72) & 0xFFFFFFFF, 352, $l5, 789259259);
$l21 = 0;
namespace\__storeI64($l4 + 5336, 0);
namespace\__storeI32($l4 + 5332, 0);
namespace\__storeI64($l4 + 5344, (namespace\__loadI64($l4 + 80)));
namespace\__storeI6432($l4 + 5328, (namespace\__loadI64($l4 + 72)));
$l14 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l21))) { goto B497; }
if ((($l16 === $l21))) { goto B522; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 2200) & 0xFFFFFFFF, $l14, 352);
F1180::run(($l4 + 2200) & 0xFFFFFFFF);
F1179::run(($l4 + 5328) & 0xFFFFFFFF, ($l4 + 2200) & 0xFFFFFFFF);
B522:
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l14 = ($l14 + 352) & 0xFFFFFFFF;
continue 1;
}
B498:
namespace\__storeI64($l27 + 16, (namespace\__loadI64($l4 + 5440)));
namespace\__storeI64($l27, (namespace\__loadI64($l4 + 5424)));
namespace\__storeI64($l27 + 8, (namespace\__loadI64($l4 + 5432)));
$l32 = (namespace\__loadI328U((($l14 + 130) & 0xFFFFFFFF)));
$l33 = (namespace\__loadI328U((($l14 + 129) & 0xFFFFFFFF)));
$l19 = (namespace\__loadF64((($l14 + 104) & 0xFFFFFFFF)));
$l20 = (namespace\__loadF64((($l14 + 96) & 0xFFFFFFFF)));
$l29 = (namespace\__loadI32((($l14 + 324) & 0xFFFFFFFF)));
$l28 = (namespace\__loadI64($l4 + 1120));
if ((($l28 > 0))) { goto B496; }
if ((($l28 === -5764607523034234880))) { goto B496; }
goto B495;
B497:
$l21 = (namespace\__loadI64($l4 + 5344));
$l28 = (namespace\__loadI64($l4 + 5336));
$l10 = (namespace\__loadI32($l4 + 5332));
$l14 = (namespace\__loadI32($l4 + 5328));
F1181::run($l7, $l5, $l11);
$l11 = $l21;
$l5 = $l28;
$l7 = $l14;
goto B494;
B496:
namespace\f73($l27);
B495:
$l27 = 0;
namespace\__storeI328($l4 + 1096, 0);
if ((($l11 !== 0))) { goto B576; }
namespace\__storeI64($l4 + 2216, 0);
namespace\__storeI64($l4 + 2208, $l5);
$l10 = 0;
namespace\__storeI32($l4 + 2204, 0);
namespace\__storeI32($l4 + 2200, $l7);
F1185::run(($l4 + 2200) & 0xFFFFFFFF, $l5, $l5, 789259259);
$l5 = (namespace\__loadI64($l4 + 2208));
$l7 = (namespace\__loadI32($l4 + 2200));
$l11 = (namespace\__loadI64($l4 + 2216));
$l27 = (int)(($l11 === 0));
B576:
$l14 = ($l7 + ((($l17 * 352) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l34 = (namespace\__loadI328U($l14));
if ((($l34 > 7))) { goto B594; }
if ((((1 << ($l34 & 31)) & 0xFFFFFFFF) & 180)) { goto B593; }
B594:
F1186::run($l14);
B593:
namespace\__copy($__bloodpdfEngineM, $l14, ($l4 + 1096) & 0xFFFFFFFF, 72);
$l20 = (F1187::run($l1, $l29, ($l4 + 5424) & 0xFFFFFFFF, $l20, $l19, $l33, $l32));
if ((($l21 < 1))) { goto B608; }
namespace\f64(($l4 + 5424) & 0xFFFFFFFF);
B608:
if ((($l27 === 0))) { goto B613; }
namespace\__storeI64($l4 + 2216, 0);
namespace\__storeI64($l4 + 2208, $l5);
$l10 = 0;
namespace\__storeI32($l4 + 2204, 0);
namespace\__storeI32($l4 + 2200, $l7);
F1185::run(($l4 + 2200) & 0xFFFFFFFF, $l5, $l5, 789259259);
$l11 = (namespace\__loadI64($l4 + 2216));
$l5 = (namespace\__loadI64($l4 + 2208));
$l7 = (namespace\__loadI32($l4 + 2200));
B613:
namespace\__storeF64((((($l7 + ((($l17 * 352) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 192) & 0xFFFFFFFF), $l20);
B494:
if ((!(($l22 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B633; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 2200) & 0xFFFFFFFF, ($l13 + ((($l23 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F136::run(($l4 + 2200) & 0xFFFFFFFF);
namespace\__zero24($l4 + 2176);
F1188::run(($l4 + 2144) & 0xFFFFFFFF, $l1, ($l4 + 2200) & 0xFFFFFFFF);
namespace\__storeI328($l4 + 2143, 0);
F1189::run(($l4 + 2176) & 0xFFFFFFFF, $l1, ($l4 + 5448) & 0xFFFFFFFF, ($l4 + 2200) & 0xFFFFFFFF, $l23, $l18, ($l4 + 5352) & 0xFFFFFFFF, 0, 0, ($l4 + 2144) & 0xFFFFFFFF, ($l4 + 2143) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 5464)) < 1))) { goto B644; }
namespace\f64(($l4 + 5448) & 0xFFFFFFFF);
B644:
$l21 = (namespace\__loadI64($l4 + 2184));
if ((($l21 !== 0))) { goto B650; }
$t170 = namespace\__loadI32($l4 + 2176);
$t171 = namespace\__loadI64($l4 + 2192);
F1181::run($t170, 0, $t171);
namespace\f854(($l4 + 2200) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 5368)) < 1))) { goto B243; }
namespace\f64(($l4 + 5352) & 0xFFFFFFFF);
goto B243;
B650:
if ((((namespace\__loadI328U($l4 + 5287)) === 0))) { goto B665; }
if ((((namespace\__loadI64($l4 + 5368)) < 1))) { goto B669; }
namespace\f64(($l4 + 5352) & 0xFFFFFFFF);
B669:
$l19 = (namespace\__loadF64($l2 + 160));
F143::run(($l4 + 720) & 0xFFFFFFFF, ($l4 + 2200) & 0xFFFFFFFF, $l19);
F144::run(($l4 + 1288) & 0xFFFFFFFF, ($l4 + 2200) & 0xFFFFFFFF);
F551::run(($l4 + 1216) & 0xFFFFFFFF, ($l4 + 2200) & 0xFFFFFFFF, $l19);
$l6 = ((namespace\__loadI32($l4 + 2176)) + 192) & 0xFFFFFFFF;
$l20 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B683; }
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$t181 = namespace\__loadF64($l6);
$l20 = $l20 + $t181;
$l6 = ($l6 + 352) & 0xFFFFFFFF;
continue 1;
}
B683:
$l35 = (namespace\__loadF64($l4 + 1296));
$l36 = (namespace\__loadF64($l4 + 1304));
namespace\f552(($l4 + 56) & 0xFFFFFFFF, ($l4 + 3648) & 0xFFFFFFFF, $l19);
$l37 = (namespace\__loadF64($l4 + 720));
$l38 = (namespace\__loadF64($l4 + 736));
$l39 = (namespace\__loadF64($l4 + 1288));
$l40 = ($l37 + $l38) + $l39;
$l41 = (namespace\__loadF64($l4 + 744));
$l42 = (namespace\__loadF64($l4 + 728));
$l43 = (namespace\__loadF64($l4 + 1312));
$l44 = ($l41 + $l42) + $l43;
if ((((namespace\__loadI64($l4 + 56)) !== 1))) { goto B714; }
$t192 = namespace\__loadI328U($l4 + 5237);
$t193 = namespace\__loadI64($l4 + 64);
$t194 = F553::run($t192, \unpack('e', \pack('q', $t193))[1], $l42, $l41, $l35, $l43);
$l20 = (F554::run(($l4 + 2200) & 0xFFFFFFFF, $t194, $l19, $l42, $l41, $l35, $l43));
B714:
$l40 = $l40 + $l36;
$l42 = $l44 + $l35;
namespace\__storeI64($l4 + 1088, (namespace\__loadI64($l4 + 2192)));
namespace\__storeI64($l4 + 1080, (namespace\__loadI64($l4 + 2184)));
namespace\__storeI64($l4 + 1072, (namespace\__loadI64($l4 + 2176)));
F1190::run(($l4 + 2104) & 0xFFFFFFFF, $l0, $l1, ($l4 + 1072) & 0xFFFFFFFF, $l43 + $l41, $l39 + $l37, $l20 + (2.0), $l23);
namespace\__storeI64($l4 + 2096, (namespace\__loadI64($l4 + 2120)));
namespace\__storeI64($l4 + 2088, (namespace\__loadI64($l4 + 2112)));
namespace\__storeI64($l4 + 2080, (namespace\__loadI64($l4 + 2104)));
$l35 = (namespace\__loadF64($l4 + 2128));
namespace\f552(($l4 + 40) & 0xFFFFFFFF, ($l4 + 3672) & 0xFFFFFFFF, $l8);
if ((((namespace\__loadI64($l4 + 40)) !== 1))) { goto B742; }
$t205 = namespace\__loadI328U($l4 + 5237);
$t206 = namespace\__loadI64($l4 + 48);
$l35 = (F1191::run($t205, \unpack('e', \pack('q', $t206))[1], $l37, $l38, $l39, $l36));
B742:
namespace\__storeI64($l26, (namespace\__loadI64($l4 + 720)));
namespace\__storeI64($l26 + 8, (namespace\__loadI64($l4 + 728)));
namespace\__storeI64($l26 + 16, (namespace\__loadI64($l4 + 736)));
namespace\__storeI64($l26 + 24, (namespace\__loadI64($l4 + 744)));
namespace\__storeI64($l25, (namespace\__loadI64($l4 + 1288)));
namespace\__storeI64($l25 + 8, (namespace\__loadI64($l4 + 1296)));
namespace\__storeI64($l25 + 16, (namespace\__loadI64($l4 + 1304)));
namespace\__storeI64($l25 + 24, (namespace\__loadI64($l4 + 1312)));
namespace\__storeI64($l4 + 1416, (namespace\__loadI64($l4 + 1240)));
namespace\__storeI64($l4 + 1408, (namespace\__loadI64($l4 + 1232)));
namespace\__storeI64($l4 + 1400, (namespace\__loadI64($l4 + 1224)));
namespace\__storeI64($l4 + 1392, (namespace\__loadI64($l4 + 1216)));
$l6 = (F1192::run($l0, ($l4 + 1392) & 0xFFFFFFFF));
namespace\__storeI64($l4 + 1368, 0);
namespace\__storeI64($l4 + 1360, 0);
namespace\__storeF64($l4 + 1384, $l40 + $l35);
namespace\__storeF64($l4 + 1376, $l42 + $l20);
F146::run(($l4 + 1488) & 0xFFFFFFFF, 0, ($l4 + 1360) & 0xFFFFFFFF, $l23, $l6, 0, 0, ($l4 + 2080) & 0xFFFFFFFF);
$t221 = namespace\__loadI328U($l4 + 5287);
$t222 = namespace\__loadI328U($l4 + 5288);
$t223 = namespace\__loadF64($l2 + 128);
$t224 = namespace\__loadF64($l2 + 576);
F964::run($l0, ($l4 + 1488) & 0xFFFFFFFF, ($l4 + 1216) & 0xFFFFFFFF, $t221, $t222, $t223, $l19, $l9, (int)((($l15 & 255) !== 0)), $t224, ($l2 + 312) & 0xFFFFFFFF, ($l2 + 264) & 0xFFFFFFFF);
namespace\f854(($l4 + 2200) & 0xFFFFFFFF);
namespace\__storeI328($l2 + 683, 1);
namespace\__storeI328($l2 + 680, 1);
goto B243;
B665:
F257::run(($l4 + 24) & 0xFFFFFFFF, 352, namespace\__add64(((\is_int($v64 = $l5 + $l21) ? $v64 : namespace\__add64($l5, $l21))), 2), 789259259);
$l12 = 0;
namespace\__storeI64($l4 + 1368, 0);
namespace\__storeI32($l4 + 1364, 0);
namespace\__storeI64($l4 + 1376, (namespace\__loadI64($l4 + 32)));
namespace\__storeI6432($l4 + 1360, (namespace\__loadI64($l4 + 24)));
$l14 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l12))) { goto B801; }
if ((($l5 === $l12))) { goto B632; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 1488) & 0xFFFFFFFF, $l14, 352);
$l14 = ($l14 + 352) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
F1180::run(($l4 + 1488) & 0xFFFFFFFF);
F1179::run(($l4 + 1360) & 0xFFFFFFFF, ($l4 + 1488) & 0xFFFFFFFF);
continue 1;
}
B801:
$l8 = (namespace\__loadF64($l2 + 160));
if (((((F135::run(($l4 + 2200) & 0xFFFFFFFF, $l8)) & 1) === 0))) { goto B819; }
F143::run(($l4 + 1488) & 0xFFFFFFFF, ($l4 + 2200) & 0xFFFFFFFF, $l8);
F144::run(($l4 + 720) & 0xFFFFFFFF, ($l4 + 2200) & 0xFFFFFFFF);
F551::run(($l4 + 1288) & 0xFFFFFFFF, ($l4 + 2200) & 0xFFFFFFFF, $l8);
$l10 = (namespace\__loadI32($l0 + 4624));
$l14 = ($l10 + 1) & 0xFFFFFFFF;
if ((($l14 === 0))) { goto B631; }
namespace\__storeI32($l0 + 4624, $l14);
$t234 = namespace\__loadI32($l4 + 4152);
$t235 = namespace\__loadI64($l4 + 4160);
$t236 = namespace\__loadI3216U($l4 + 5212);
$t237 = namespace\__loadI328U($l4 + 5249);
$l18 = (F1176::run($l1, $t234, $t235, $t236, $t237, 100.0));
$t239 = namespace\__loadF64($l4 + 5008);
$l35 = (F117::run($l1, $l18, $t239));
$t241 = namespace\__loadF64($l4 + 5008);
$l20 = (F118::run($l1, $l18, $t241));
$l8 = (F1177::run($l1, $l18, ($l4 + 2200) & 0xFFFFFFFF));
namespace\__storeI64($l4 + 2080, (namespace\__loadI64($l4 + 4752)));
namespace\__storeI64($l4 + 2088, (namespace\__loadI64($l4 + 4760)));
namespace\__storeI64($l4 + 2096, (namespace\__loadI64($l4 + 4768)));
$l14 = (namespace\__loadI328U($l4 + 5258));
$l27 = (namespace\__loadI328U($l4 + 5255));
$l41 = (namespace\__loadF64($l4 + 5032));
$l43 = (namespace\__loadF64($l4 + 5024));
$l25 = (namespace\__loadI328U($l4 + 5303));
$l26 = (namespace\__loadI328U($l4 + 5302));
$l29 = (namespace\__loadI32($l4 + 5228));
$l36 = (namespace\__loadF64($l4 + 5008));
$l33 = (namespace\__loadI328U($l4 + 5241));
$l32 = (namespace\__loadI328U($l4 + 5265));
$l34 = (namespace\__loadI328U($l4 + 5254));
$l37 = (namespace\__loadF64($l4 + 1504));
$l17 = (namespace\__loadI328U($l4 + 5262));
$l13 = (namespace\__loadI328U($l4 + 5266));
$l19 = (namespace\__loadF64($l4 + 1512));
$l39 = (namespace\__loadF64($l4 + 744));
$l40 = (namespace\__loadF64($l4 + 1496));
$l42 = (namespace\__loadF64($l4 + 728));
$l44 = (namespace\__loadF64($l4 + 1488));
$l38 = (namespace\__loadF64($l4 + 720));
$l45 = (namespace\__loadF64($l4 + 736));
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l4 + 5368)));
namespace\__storeI64($l24, (namespace\__loadI64($l4 + 5352)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l4 + 5360)));
$l46 = -$l20;
$l44 = $l44 + $l38;
$l20 = $l40 + $l42;
$l19 = $l19 + $l39;
$l47 = $l17 | (($l13 << (1 & 31)) & 0xFFFFFFFF);
$l37 = $l37 + $l45;
$l17 = ($l4 + 4752) & 0xFFFFFFFF;
$l13 = (namespace\__loadI328U($l4 + 5304));
$l21 = (namespace\__loadI64($l4 + 1928));
if ((($l21 > 0))) { goto B912; }
if ((($l21 !== -5764607523034234880))) { goto B911; }
B912:
namespace\f73($l24);
B911:
namespace\__storeI32($l4 + 2068, $l23);
namespace\__storeI32($l4 + 2064, $l10);
namespace\__storeF64($l4 + 2008, $l8);
namespace\__storeF64($l4 + 2000, $l8);
namespace\__storeF64($l4 + 1992, $l46);
namespace\__storeF64($l4 + 1984, $l35);
namespace\__storeF64($l4 + 1976, $l37);
namespace\__storeF64($l4 + 1968, $l44);
$l8 = (namespace\__loadF64($l4 + 1296));
namespace\__storeF64($l4 + 1960, $l8);
namespace\__storeF64($l4 + 1952, $l20);
$l35 = (namespace\__loadF64($l4 + 1312));
namespace\__storeF64($l4 + 1944, $l35);
namespace\__storeF64($l4 + 1936, $l19);
$l37 = (namespace\__loadF64($l4 + 2144));
$l39 = (namespace\__loadF64($l4 + 2152));
$l40 = (namespace\__loadF64($l4 + 2160));
$l42 = (namespace\__loadF64($l4 + 2168));
$l23 = (namespace\__loadI328U($l4 + 5285));
namespace\__storeF64($l4 + 1864, $l36);
namespace\__storeF64($l4 + 1872, $l43);
namespace\__storeF64($l4 + 1880, $l41);
namespace\__storeI32($l4 + 1892, $l29);
namespace\__storeI32($l4 + 2072, $l18);
namespace\__storeI328($l4 + 1904, $l47);
namespace\__storeI328($l4 + 1903, $l34);
namespace\__storeI328($l4 + 1901, $l32);
namespace\__storeI328($l4 + 1900, $l14);
namespace\__storeI328($l4 + 1899, $l27);
namespace\__storeI328($l4 + 1898, $l25);
namespace\__storeI328($l4 + 1897, $l26);
namespace\__storeI328($l4 + 1896, $l33);
namespace\__storeI32($l4 + 1888, 0);
namespace\__storeI328($l4 + 1902, 0);
namespace\__storeI64($l4 + 1856, (namespace\__loadI64($l4 + 2096)));
namespace\__storeI64($l4 + 1848, (namespace\__loadI64($l4 + 2088)));
namespace\__storeI64($l4 + 1840, (namespace\__loadI64($l4 + 2080)));
namespace\__storeI328($l4 + 2077, $l13);
namespace\__storeI328($l4 + 2076, $l23);
namespace\__storeF64($l4 + 2040, $l42);
namespace\__storeF64($l4 + 2032, $l40);
namespace\__storeF64($l4 + 2024, $l39);
namespace\__storeF64($l4 + 2016, $l37);
namespace\__storeI64($l4 + 2048, 0);
namespace\__storeI64($l4 + 2056, 0);
namespace\__copy($__bloodpdfEngineM, ($l4 + 1488) & 0xFFFFFFFF, ($l4 + 1840) & 0xFFFFFFFF, 240);
namespace\f73(($l4 + 1560) & 0xFFFFFFFF);
namespace\__storeI32($l4 + 728, (F1193::run(($l4 + 1488) & 0xFFFFFFFF)));
namespace\__storeI328($l4 + 720, 6);
namespace\__storeI32($l4 + 1340, (namespace\__loadI32($l4 + 5228)));
namespace\__storeI64($l4 + 1288, (namespace\__loadI64($l17)));
namespace\__storeI64($l4 + 1296, (namespace\__loadI64($l17 + 8)));
namespace\__storeI64($l4 + 1304, (namespace\__loadI64($l17 + 16)));
$l41 = (namespace\__loadF64($l4 + 5008));
$l43 = (namespace\__loadF64($l4 + 5024));
$l36 = (namespace\__loadF64($l4 + 5032));
$l14 = (namespace\__loadI328U($l4 + 5241));
$l27 = (namespace\__loadI3216U($l4 + 5302));
$l25 = (namespace\__loadI328U($l4 + 5255));
$l26 = (namespace\__loadI328U($l4 + 5258));
$l29 = (namespace\__loadI328U($l4 + 5262));
$l33 = (namespace\__loadI328U($l4 + 5266));
namespace\__storeI32($l4 + 1336, 0);
namespace\__storeI328($l4 + 1352, $l29 | (($l33 << (1 & 31)) & 0xFFFFFFFF));
namespace\__storeI328($l4 + 1348, $l26);
namespace\__storeI328($l4 + 1347, $l25);
namespace\__storeI3216($l4 + 1345, $l27);
namespace\__storeI328($l4 + 1344, $l14);
namespace\__storeF64($l4 + 1328, $l36);
namespace\__storeF64($l4 + 1320, $l43);
namespace\__storeF64($l4 + 1312, $l41);
namespace\__storeI328($l4 + 1350, 0);
namespace\__storeI328($l4 + 1349, (namespace\__loadI328U($l4 + 5265)));
namespace\__storeI328($l4 + 1351, (namespace\__loadI328U($l4 + 5254)));
F1194::run(($l4 + 1360) & 0xFFFFFFFF, ($l4 + 720) & 0xFFFFFFFF, ($l4 + 1288) & 0xFFFFFFFF, $l18, 0.0, 0.0, 0.0, 0.0, ($l4 + 5352) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l4 + 2192));
$l28 = (namespace\__loadI64($l4 + 2184));
$l21 = $l28;
$l27 = (namespace\__loadI32($l4 + 2176));
$l14 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B818; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 1488) & 0xFFFFFFFF, $l14, 352);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l14 = ($l14 + 352) & 0xFFFFFFFF;
F1179::run(($l4 + 1360) & 0xFFFFFFFF, ($l4 + 1488) & 0xFFFFFFFF);
continue 1;
}
B819:
namespace\f854(($l4 + 2200) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 5368)) < 1))) { goto B1043; }
namespace\f64(($l4 + 5352) & 0xFFFFFFFF);
B1043:
$l28 = (namespace\__loadI64($l4 + 2192));
$l12 = $l21;
$l17 = (namespace\__loadI32($l4 + 2176));
$l14 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B817; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 1488) & 0xFFFFFFFF, $l14, 352);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l14 = ($l14 + 352) & 0xFFFFFFFF;
F1179::run(($l4 + 1360) & 0xFFFFFFFF, ($l4 + 1488) & 0xFFFFFFFF);
continue 1;
}
B818:
$l21 = (namespace\__loadI64(0 + 1299160));
$l22 = $l21 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l22 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1)))) | ($l21 & -4294967296));
F1181::run($l27, ($l27) ? ((($l12 === 0)) ? $l28 : 0) : $l28, $l12);
namespace\__storeI6432(0 + 1299160, $l21);
namespace\f64($l24);
namespace\__storeI328($l4 + 769, $l13);
namespace\__storeI328($l4 + 768, $l23);
namespace\__storeF64($l4 + 760, $l35);
namespace\__storeF64($l4 + 752, $l19);
namespace\__storeF64($l4 + 744, $l8);
namespace\__storeF64($l4 + 736, $l20);
namespace\__storeI32($l4 + 728, $l10);
namespace\__storeI328($l4 + 720, 7);
namespace\__storeI32($l4 + 1268, (namespace\__loadI32($l4 + 5228)));
$l14 = (namespace\__loadI328U($l4 + 5262));
$l10 = (namespace\__loadI328U($l4 + 5266));
$l13 = (namespace\__loadI328U($l4 + 5241));
$l23 = (namespace\__loadI328U($l4 + 5255));
$l27 = (namespace\__loadI328U($l4 + 5258));
$l25 = (namespace\__loadI3216U($l4 + 5302));
$l8 = (namespace\__loadF64($l4 + 5032));
$l20 = (namespace\__loadF64($l4 + 5024));
namespace\__storeF64($l4 + 1240, (namespace\__loadF64($l4 + 5008)));
namespace\__storeF64($l4 + 1248, $l20);
namespace\__storeF64($l4 + 1256, $l8);
namespace\__storeI3216($l4 + 1273, $l25);
namespace\__storeI32($l4 + 1264, 0);
namespace\__storeI328($l4 + 1276, $l27);
namespace\__storeI328($l4 + 1275, $l23);
namespace\__storeI328($l4 + 1272, $l13);
namespace\__storeI64($l4 + 1232, (namespace\__loadI64($l17 + 16)));
namespace\__storeI64($l4 + 1224, (namespace\__loadI64($l17 + 8)));
namespace\__storeI64($l4 + 1216, (namespace\__loadI64($l17)));
namespace\__storeI328($l4 + 1280, $l14 | (($l10 << (1 & 31)) & 0xFFFFFFFF));
$l14 = (namespace\__loadI328U($l4 + 5265));
namespace\__storeI328($l4 + 1279, (namespace\__loadI328U($l4 + 5254)));
namespace\__storeI328($l4 + 1278, 0);
namespace\__storeI328($l4 + 1277, $l14);
namespace\f854(($l4 + 2200) & 0xFFFFFFFF);
F1194::run(($l4 + 1360) & 0xFFFFFFFF, ($l4 + 720) & 0xFFFFFFFF, ($l4 + 1216) & 0xFFFFFFFF, $l18, 0.0, 0.0, 0.0, 0.0, ($l4 + 5352) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 5368)) < 1))) { goto B816; }
namespace\f64(($l4 + 5352) & 0xFFFFFFFF);
goto B816;
B817:
$l12 = (namespace\__loadI64(0 + 1299160));
$l22 = $l12 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l22 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1)))) | ($l12 & -4294967296));
F1181::run($l17, ($l17) ? ((($l28 === 0)) ? $l21 : 0) : $l21, $l28);
namespace\__storeI6432(0 + 1299160, $l12);
B816:
$l6 = ($l7 + $l6) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l16 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1137; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 720) & 0xFFFFFFFF, $l6, 352);
$l6 = ($l6 + 352) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
F1180::run(($l4 + 720) & 0xFFFFFFFF);
F1179::run(($l4 + 1360) & 0xFFFFFFFF, ($l4 + 720) & 0xFFFFFFFF);
continue 1;
}
B1137:
$l16 = (namespace\__loadI64($l4 + 1376));
$l21 = (namespace\__loadI64($l4 + 1368));
$l10 = (namespace\__loadI32($l4 + 1364));
$l6 = (namespace\__loadI32($l4 + 1360));
F1181::run($l7, $l5, $l11);
$l11 = $l16;
$l5 = $l21;
$l7 = $l6;
goto B243;
B633:
namespace\f48(394629629, 253);
namespace\__trap();
B632:
namespace\f48(394629629, 473);
namespace\__trap();
B631:
namespace\f45(394629629, 508);
namespace\__trap();
B278:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l17 = ($l17 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 352) & 0xFFFFFFFF;
continue 1;
}
B243:
$l16 = 0;
if (((namespace\__loadI328U($l2 + 699)))) { goto B1180; }
namespace\__storeI328($l2 + 699, 1);
$t336 = namespace\__loadI32($l2 + 640);
F587::run(($l4 + 8) & 0xFFFFFFFF, ($l0 + 1880) & 0xFFFFFFFF, $t336);
$l16 = 1;
$l21 = (namespace\__loadI64($l4 + 8));
if (((($l21 & 255) === 1))) { goto B1188; }
$l6 = (namespace\__loadI32($l2 + 668));
$l21 = (($l6 === 4294967295)) ? 0 : (($l6 << (32 & 63)) | 1);
$l16 = $l21 & 1;
B1188:
$l16 = ($l21 & -4294967296) | $l16;
B1180:
namespace\__storeI64($l4 + 200, $l11);
namespace\__storeI64($l4 + 192, $l5);
namespace\__storeI32($l4 + 188, $l10);
namespace\__storeI32($l4 + 184, $l7);
$t340 = namespace\__loadF64($l2 + 128);
$t341 = namespace\__loadF64($l2 + 576);
$t342 = namespace\__loadF64($l2 + 160);
$t343 = namespace\__loadF64($l2 + 152);
$l14 = ($l2 + 264) & 0xFFFFFFFF;
F1195::run(($l4 + 312) & 0xFFFFFFFF, $l0, $l1, ($l4 + 184) & 0xFFFFFFFF, $t340, $t341, $t342, $t343, $l9, (int)((($l15 & 255) !== 0)), $l3, ($l16 & 0xFFFFFFFF), (((($l16 >> 32) & 4294967295)) & 0xFFFFFFFF), ($l2 + 312) & 0xFFFFFFFF, $l14);
$l8 = (namespace\__loadF64($l4 + 336));
$l5 = (namespace\__loadI64($l4 + 320));
if ((($l5 !== 0))) { goto B1213; }
if (((((int)(($l8 > (0.0)))) === 0))) { goto B1212; }
B1213:
namespace\__storeI328($l2 + 683, 1);
namespace\__storeI328($l2 + 680, 1);
B1212:
$l21 = (namespace\__loadI64($l4 + 328));
$l16 = $l5;
$l17 = (namespace\__loadI32($l4 + 312));
$l6 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B1230; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 208) & 0xFFFFFFFF, $l6, 104);
namespace\f114($l14, ($l4 + 208) & 0xFFFFFFFF);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l6 = ($l6 + 104) & 0xFFFFFFFF;
continue 1;
}
B1230:
$l16 = (namespace\__loadI64(0 + 1299160));
$l11 = $l16 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l11 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1)))) | ($l16 & -4294967296));
namespace\f154($l17, ($l17) ? ((($l21 === 0)) ? $l5 : 0) : $l5, $l21);
namespace\__storeI6432(0 + 1299160, $l16);
$t352 = namespace\__loadF64($l2 + 576);
namespace\__storeF64($l2 + 576, $l8 + $t352);
B53:
$__bloodpdfEngineG0 = ($l4 + 5472) & 0xFFFFFFFF;
}
}
