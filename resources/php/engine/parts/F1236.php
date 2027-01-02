<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1236 {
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
$l18 = 0.0;
$l19 = 0.0;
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
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0;
$l4 = ($__bloodpdfEngineG0 - 5504) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__storeI328($l2 + 756, 0);
namespace\__zero24($l4 + 328);
namespace\__storeI64($l4 + 320, 0);
$l5 = (namespace\__loadI64($l2 + 352));
if ((($l5 === 0))) { goto B56; }
$l6 = ($l2 + 344) & 0xFFFFFFFF;
$l7 = (namespace\__loadI32($l6));
if (((F1237::run($l7, $l5)) & 1)) { goto B61; }
F1238::run($l6);
goto B56;
B61:
if ((((namespace\__loadI328U($l2 + 737)) !== 1))) { goto B71; }
namespace\__storeI328($l2 + 742, 0);
namespace\__storeI328($l2 + 737, 0);
$l8 = (namespace\__loadF64($l2 + 520));
namespace\__storeI64($l2 + 520, 0);
$l9 = (namespace\__loadF64($l2 + 528));
namespace\__storeI64($l2 + 528, 0);
$t9 = namespace\__loadF64($l2 + 632);
namespace\__storeF64($l2 + 632, ($l8 + $l9) + $t9);
B71:
$l10 = (namespace\__loadI32($l2 + 348));
namespace\__storeI64($l6, 0);
namespace\__storeI64($l6 + 8, 0);
$l11 = (namespace\__loadI64($l2 + 360));
namespace\__storeI64($l6 + 16, 0);
$l12 = (namespace\__loadI64($l0 + 736));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B97; }
$l6 = (namespace\__loadI328U($l2 + 192));
$l8 = (namespace\__loadF64($l2 + 152));
$l13 = (namespace\__loadI32($l0 + 728));
$l14 = ($l13 + ((($l3 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI328U($l14 + 3128));
if (((namespace\__loadI328U($l2 + 736)))) { goto B93; }
if ((((namespace\__loadI328U($l14 + 3059)) !== 18))) { goto B93; }
if (((namespace\__loadI328U($l14 + 3093)))) { goto B93; }
$t24 = namespace\__loadI32($l2 + 696);
F597::run(($l4 + 168) & 0xFFFFFFFF, ($l0 + 1752) & 0xFFFFFFFF, $t24);
$l16 = (namespace\__loadI64($l4 + 168));
if (((($l16 & 255) !== 1))) { goto B93; }
$l16 = (($l16 >> 32) & 4294967295);
if (((($l16 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B126; }
namespace\f48(1123697117, 108);
namespace\__trap();
B126:
$l13 = ($l13 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 3152))) & 0xFFFFFFFF;
$t28 = namespace\__loadI32($l13 + 1976);
$t29 = namespace\__loadI64((($l13 + 1984) & 0xFFFFFFFF));
$t30 = namespace\__loadI3216U($l13 + 3036);
$t31 = namespace\__loadI328U($l13 + 3073);
$t32 = namespace\__loadF64($l13 + 2984);
$l17 = (F1239::run($l1, $t28, $t29, $t30, $t31, $t32));
$t34 = namespace\__loadF64($l13 + 2832);
$l9 = (F110::run($l1, $l17, $t34));
$t36 = namespace\__loadF64($l13 + 2832);
$l18 = (F111::run($l1, $l17, $t36));
$l19 = -$l18;
$t38 = namespace\__loadF64($l13 + 2840);
$t39 = namespace\__loadF64($l14 + 2840);
if ((($t38 == $t39))) { goto B96; }
goto B95;
B97:
namespace\f48(1123697117, 69);
namespace\__trap();
B96:
$t41 = namespace\__loadI328U($l13 + 3074);
$t42 = namespace\__loadI328U($l14 + 3074);
if ((($t41 !== $t42))) { goto B95; }
$t44 = namespace\__loadI328U($l13 + 3075);
$t45 = namespace\__loadI328U($l14 + 3075);
if ((($t44 !== $t45))) { goto B95; }
$l18 = $l9 - $l18;
goto B94;
B95:
$l18 = (F1240::run($l1, $l17, $l13));
B94:
F1241::run(($l4 + 2280) & 0xFFFFFFFF, $l1, $l17, $l13);
F251::run(($l4 + 152) & 0xFFFFFFFF, 352, (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1)), 2247394235);
namespace\__storeI64($l4 + 712, 0);
namespace\__storeI32($l4 + 708, 0);
namespace\__storeI64($l4 + 2356, 0);
namespace\__storeI32($l4 + 2352, 1098293);
namespace\__storeI64($l4 + 2364, 0);
namespace\__storeI32($l4 + 2372, 0);
namespace\__storeI64($l4 + 2220, 0);
namespace\__storeI32($l4 + 2216, 1098293);
namespace\__storeI328($l4 + 2208, 0);
namespace\__storeI64($l4 + 2228, 0);
namespace\__storeI32($l4 + 2236, 0);
namespace\__storeI32($l4 + 2532, $l17);
namespace\__storeI32($l4 + 2528, 4294967295);
namespace\__storeI64($l4 + 2520, -1);
namespace\__storeI64($l4 + 720, (namespace\__loadI64($l4 + 160)));
namespace\__storeI6432($l4 + 704, (namespace\__loadI64($l4 + 152)));
namespace\__storeI64($l4 + 2456, 4613937818241073152);
namespace\__storeI64($l4 + 2448, 4621256167635550208);
namespace\__storeI64($l4 + 2440, 4622945017495814144);
namespace\__storeI64($l4 + 2432, 0);
namespace\__storeI328($l4 + 2552, 0);
namespace\__storeI64($l4 + 2464, 4618441417868443648);
namespace\__storeF64($l4 + 2424, $l18);
namespace\__storeF64($l4 + 2416, $l19);
namespace\__storeF64($l4 + 2408, $l9);
namespace\__storeI64($l4 + 2400, 0);
namespace\__fill($__bloodpdfEngineM, ($l4 + 2472) & 0xFFFFFFFF, 0, 48);
namespace\__storeI64($l4 + 2544, -1);
namespace\__storeI64($l4 + 2536, -4294967296);
namespace\__storeI328($l4 + 2553, 0);
namespace\__storeI32($l4 + 2376, 1098293);
namespace\__storeI64($l4 + 2380, 0);
namespace\__storeI64($l4 + 2388, 0);
namespace\__storeI32($l4 + 2396, 0);
F1242::run(($l4 + 704) & 0xFFFFFFFF, ($l4 + 2208) & 0xFFFFFFFF);
$l12 = $l5;
$l14 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B212; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 352) & 0xFFFFFFFF, $l14, 352);
if ((($l11 !== 0))) { goto B218; }
F1243::run(($l4 + 352) & 0xFFFFFFFF);
B218:
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l14 = ($l14 + 352) & 0xFFFFFFFF;
F1242::run(($l4 + 704) & 0xFFFFFFFF, ($l4 + 352) & 0xFFFFFFFF);
continue 1;
}
B212:
$l12 = (namespace\__loadI64(0 + 1299352));
$l16 = $l12 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l16 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1)))) | ($l12 & -4294967296));
F1244::run($l7, (($l11 === 0)) ? $l5 : 0, $l11);
namespace\__storeI6432(0 + 1299352, $l12);
$l11 = (namespace\__loadI64($l4 + 720));
$l5 = (namespace\__loadI64($l4 + 712));
$l10 = (namespace\__loadI32($l4 + 708));
$l7 = (namespace\__loadI32($l4 + 704));
B93:
$l9 = ($l6) ? $l8 : (-1.0);
if (((namespace\__loadI328U($l2 + 754)))) { goto B245; }
namespace\__storeI328($l2 + 754, 1);
$t59 = namespace\__loadI32($l2 + 696);
F597::run(($l4 + 136) & 0xFFFFFFFF, ($l0 + 2008) & 0xFFFFFFFF, $t59);
$l12 = (namespace\__loadI64($l4 + 136));
if (((($l12 & 255) === 1))) { goto B252; }
$l6 = (namespace\__loadI32($l2 + 728));
if ((($l6 === 4294967295))) { goto B245; }
$l12 = $l6 << (32 & 63);
B252:
namespace\__storeI64($l4 + 2112, 0);
namespace\__storeI64($l4 + 2120, 0);
namespace\__storeI64($l4 + 2128, 0);
namespace\__storeI64($l4 + 2136, 0);
$l20 = (($l12 >> 32) & 4294967295);
$l21 = ($l20 & 0xFFFFFFFF);
$l22 = ($l4 + 1920) & 0xFFFFFFFF;
$l23 = ($l4 + 1464) & 0xFFFFFFFF;
$l24 = ($l4 + 1432) & 0xFFFFFFFF;
$l25 = ((($l4 + 1104) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l13 = 0;
$l6 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l12))) { goto B245; }
$l14 = ($l7 + $l6) & 0xFFFFFFFF;
$l17 = (namespace\__loadI328U($l14));
$t66 = $l17;
if ($t66 === 0) { goto B281; } elseif ($t66 === 1) { goto B280; } elseif ($t66 === 2) { goto B280; } elseif ($t66 === 3) { goto B245; } else { goto B282; }
B282:
if ((($l17 !== 8))) { goto B280; }
goto B245;
B281:
$l16 = (namespace\__loadI64((($l14 + 24) & 0xFFFFFFFF)));
$t69 = namespace\__loadI64((($l14 + 16) & 0xFFFFFFFF));
if (((((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t69) === 0))) { goto B280; }
$l17 = ($l14 + 8) & 0xFFFFFFFF;
if (((F1245::run($l17)) & 1)) { goto B280; }
if (((namespace\__loadI328U($l14)))) { goto B245; }
$l16 = (namespace\__loadI64((($l14 + 24) & 0xFFFFFFFF)));
$t76 = namespace\__loadI64((($l14 + 16) & 0xFFFFFFFF));
$l26 = (($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t76;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l16 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B319; }
$l16 = 0;
goto B318;
B319:
F155::run(($l4 + 2208) & 0xFFFFFFFF, $l17, $l16);
if (((F1246::run((namespace\__loadI32($l4 + 2208)))) & 1)) { goto B317; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = (F1247::run($l17, $l16));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B318; }
F155::run(($l4 + 1496) & 0xFFFFFFFF, $l17, $l16);
if (((F1246::run((namespace\__loadI32($l4 + 1496)))) & 1)) { continue 1; }
break;
}
B318:
namespace\__storeI64($l4 + 5484, 0);
namespace\__storeI32($l4 + 5480, 1098293);
namespace\__storeI64($l4 + 5492, 0);
namespace\__storeI32($l4 + 5500, 0);
namespace\__storeI64($l4 + 5460, 0);
namespace\__storeI32($l4 + 5456, 1098293);
namespace\__storeI64($l4 + 5468, 0);
namespace\__storeI32($l4 + 5476, 0);
if ((($l16 === 0))) { goto B314; }
goto B313;
B317:
$l16 = (F1247::run($l17, $l16));
continue 1;
}
B314:
$l27 = (($l4 + 5456) & 0xFFFFFFFF) | 4;
$l16 = (namespace\__loadI64($l17 + 16));
namespace\__storeI64($l4 + 5448, $l16);
namespace\__storeI64($l4 + 5440, (namespace\__loadI64($l17 + 8)));
namespace\__storeI64($l4 + 5432, (namespace\__loadI64($l17)));
if ((($l16 > 0))) { goto B312; }
if ((($l16 === -5764607523034234880))) { goto B312; }
goto B311;
B313:
$l26 = (namespace\__loadI64((($l14 + 24) & 0xFFFFFFFF)));
$t94 = namespace\__loadI64((($l14 + 16) & 0xFFFFFFFF));
if ((namespace\__ltu64(((($l26 < -6917529027641081856)) ? (((($l26 >> 56) & 255)) & 31) : $t94), $l16))) { goto B375; }
namespace\f574(($l4 + 112) & 0xFFFFFFFF, $l17, 0, $l16, 0, 789259259);
$l28 = (namespace\__loadI64($l4 + 112));
namespace\__storeI64($l4 + 5432, $l28);
$l26 = (namespace\__loadI64($l4 + 128));
namespace\__storeI64($l4 + 5448, $l26);
$l29 = (namespace\__loadI64($l4 + 120));
namespace\__storeI64($l4 + 5440, $l29);
namespace\__storeI64($l4 + 1216, $l26);
namespace\__storeI64($l4 + 1200, $l28);
namespace\__storeI64($l4 + 1208, $l29);
if ((($l26 > 0))) { goto B395; }
if ((($l26 !== -5764607523034234880))) { goto B394; }
B395:
namespace\f115(($l4 + 1200) & 0xFFFFFFFF);
B394:
if ((($l26 < 1))) { goto B403; }
namespace\f64(($l4 + 5432) & 0xFFFFFFFF);
B403:
if ((((namespace\__loadI64($l4 + 5496)) < 1))) { goto B408; }
namespace\f64(($l4 + 5480) & 0xFFFFFFFF);
B408:
namespace\__storeI64($l4 + 5496, (namespace\__loadI64($l4 + 1216)));
namespace\__storeI64($l4 + 5488, (namespace\__loadI64($l4 + 1208)));
namespace\__storeI64($l4 + 5480, (namespace\__loadI64($l4 + 1200)));
$l26 = (namespace\__loadI64((($l14 + 24) & 0xFFFFFFFF)));
$t108 = namespace\__loadI64((($l14 + 16) & 0xFFFFFFFF));
namespace\f574(($l4 + 88) & 0xFFFFFFFF, $l17, $l16, (($l26 < -6917529027641081856)) ? (((($l26 >> 56) & 255)) & 31) : $t108, 0, 789259259);
$l26 = (namespace\__loadI64($l4 + 88));
namespace\__storeI64($l4 + 5408, $l26);
$l16 = (namespace\__loadI64($l4 + 104));
namespace\__storeI64($l4 + 5424, $l16);
$l28 = (namespace\__loadI64($l4 + 96));
namespace\__storeI64($l4 + 5416, $l28);
namespace\__storeI64($l4 + 1192, $l16);
namespace\__storeI64($l4 + 1176, $l26);
namespace\__storeI64($l4 + 1184, $l28);
if ((($l16 > 0))) { goto B437; }
if ((($l16 !== -5764607523034234880))) { goto B436; }
B437:
namespace\f115(($l4 + 1176) & 0xFFFFFFFF);
B436:
if ((($l16 < 1))) { goto B445; }
namespace\f64(($l4 + 5408) & 0xFFFFFFFF);
B445:
namespace\__storeI64($l4 + 5472, (namespace\__loadI64($l4 + 1192)));
namespace\__storeI64($l4 + 5464, (namespace\__loadI64($l4 + 1184)));
namespace\__storeI64($l4 + 5456, (namespace\__loadI64($l4 + 1176)));
goto B310;
B375:
namespace\f48(394629629, 64);
namespace\__trap();
B312:
namespace\f115(($l4 + 5432) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 5496)) < 1))) { goto B311; }
namespace\f64(($l4 + 5480) & 0xFFFFFFFF);
B311:
namespace\__storeI64($l27, 0);
namespace\__storeI64($l27 + 8, 0);
namespace\__storeI32($l27 + 16, 0);
namespace\__storeI64($l4 + 5496, (namespace\__loadI64($l4 + 5448)));
namespace\__storeI64($l4 + 5488, (namespace\__loadI64($l4 + 5440)));
namespace\__storeI64($l4 + 5480, (namespace\__loadI64($l4 + 5432)));
namespace\__storeI32($l4 + 5456, 1098293);
B310:
$l16 = (namespace\__loadI64($l14 + 160));
namespace\__storeI64($l4 + 5400, $l16);
namespace\__storeI64($l4 + 5392, (namespace\__loadI64($l14 + 152)));
namespace\__storeI64($l4 + 5384, (namespace\__loadI64($l14 + 144)));
if ((($l16 > 0))) { goto B486; }
if ((($l16 !== -5764607523034234880))) { goto B485; }
B486:
namespace\f115(($l4 + 5384) & 0xFFFFFFFF);
B485:
$l17 = (namespace\__loadI32($l14 + 328));
$l16 = (namespace\__loadI64($l4 + 5472));
$t130 = namespace\__loadI64($l4 + 5464);
if (((((int)((((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t130) === 0))) === 0))) { goto B500; }
if ((($l16 < 1))) { goto B506; }
namespace\f64(($l4 + 5456) & 0xFFFFFFFF);
B506:
F251::run(($l4 + 72) & 0xFFFFFFFF, 352, $l5, 789259259);
$l16 = 0;
namespace\__storeI64($l4 + 5368, 0);
namespace\__storeI32($l4 + 5364, 0);
namespace\__storeI64($l4 + 5376, (namespace\__loadI64($l4 + 80)));
namespace\__storeI6432($l4 + 5360, (namespace\__loadI64($l4 + 72)));
$l14 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l16))) { goto B499; }
if ((($l12 === $l16))) { goto B524; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 2208) & 0xFFFFFFFF, $l14, 352);
F1243::run(($l4 + 2208) & 0xFFFFFFFF);
F1242::run(($l4 + 5360) & 0xFFFFFFFF, ($l4 + 2208) & 0xFFFFFFFF);
B524:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l14 = ($l14 + 352) & 0xFFFFFFFF;
continue 1;
}
B500:
namespace\__storeI64($l25 + 16, (namespace\__loadI64($l4 + 5472)));
namespace\__storeI64($l25, (namespace\__loadI64($l4 + 5456)));
namespace\__storeI64($l25 + 8, (namespace\__loadI64($l4 + 5464)));
$l30 = (namespace\__loadI328U($l14 + 130));
$l31 = (namespace\__loadI328U($l14 + 129));
$l18 = (namespace\__loadF64($l14 + 104));
$l19 = (namespace\__loadF64($l14 + 96));
$l27 = (namespace\__loadI32($l14 + 324));
$l26 = (namespace\__loadI64($l4 + 1128));
if ((($l26 > 0))) { goto B498; }
if ((($l26 === -5764607523034234880))) { goto B498; }
goto B497;
B499:
$l16 = (namespace\__loadI64($l4 + 5376));
$l26 = (namespace\__loadI64($l4 + 5368));
$l10 = (namespace\__loadI32($l4 + 5364));
$l14 = (namespace\__loadI32($l4 + 5360));
F1244::run($l7, $l5, $l11);
$l11 = $l16;
$l5 = $l26;
$l7 = $l14;
goto B496;
B498:
namespace\f115($l25);
B497:
$l25 = 0;
namespace\__storeI328($l4 + 1104, 0);
if ((($l11 !== 0))) { goto B578; }
namespace\__storeI64($l4 + 2224, 0);
namespace\__storeI64($l4 + 2216, $l5);
$l10 = 0;
namespace\__storeI32($l4 + 2212, 0);
namespace\__storeI32($l4 + 2208, $l7);
F1248::run(($l4 + 2208) & 0xFFFFFFFF, $l5, $l5, 789259259);
$l5 = (namespace\__loadI64($l4 + 2216));
$l7 = (namespace\__loadI32($l4 + 2208));
$l11 = (namespace\__loadI64($l4 + 2224));
$l25 = (int)(($l11 === 0));
B578:
$l14 = ($l7 + ((($l13 * 352) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l32 = (namespace\__loadI328U($l14));
if ((($l32 > 7))) { goto B596; }
if ((((1 << ($l32 & 31)) & 0xFFFFFFFF) & 180)) { goto B595; }
B596:
F1249::run($l14);
B595:
namespace\__copy($__bloodpdfEngineM, $l14, ($l4 + 1104) & 0xFFFFFFFF, 72);
$l19 = (F1250::run($l1, $l27, ($l4 + 5456) & 0xFFFFFFFF, $l19, $l18, $l31, $l30));
if ((($l16 < 1))) { goto B610; }
namespace\f64(($l4 + 5456) & 0xFFFFFFFF);
B610:
if ((($l25 === 0))) { goto B615; }
namespace\__storeI64($l4 + 2224, 0);
namespace\__storeI64($l4 + 2216, $l5);
$l10 = 0;
namespace\__storeI32($l4 + 2212, 0);
namespace\__storeI32($l4 + 2208, $l7);
F1248::run(($l4 + 2208) & 0xFFFFFFFF, $l5, $l5, 789259259);
$l11 = (namespace\__loadI64($l4 + 2224));
$l5 = (namespace\__loadI64($l4 + 2216));
$l7 = (namespace\__loadI32($l4 + 2208));
B615:
namespace\__storeF64((($l7 + ((($l13 * 352) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 192, $l19);
B496:
$t165 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t165 ^ \PHP_INT_MIN)))) { goto B635; }
$t167 = namespace\__loadI32($l0 + 728);
namespace\__copy($__bloodpdfEngineM, ($l4 + 2208) & 0xFFFFFFFF, ($t167 + ((($l21 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3152);
F130::run(($l4 + 2208) & 0xFFFFFFFF);
namespace\__zero24($l4 + 2184);
F1251::run(($l4 + 2152) & 0xFFFFFFFF, $l1, ($l4 + 2208) & 0xFFFFFFFF);
namespace\__storeI328($l4 + 2151, 0);
$l19 = (namespace\__loadF64($l4 + 2152));
$l18 = (namespace\__loadF64($l4 + 2160));
$l33 = (namespace\__loadF64($l4 + 2168));
$l34 = (namespace\__loadF64($l4 + 2176));
F1252::run(($l4 + 2184) & 0xFFFFFFFF, $l1, ($l4 + 5480) & 0xFFFFFFFF, ($l4 + 2208) & 0xFFFFFFFF, $l21, $l17, ($l4 + 5384) & 0xFFFFFFFF, 0, 0, $l19, $l18, $l33, $l34, ($l4 + 2151) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 5496)) < 1))) { goto B656; }
namespace\f64(($l4 + 5480) & 0xFFFFFFFF);
B656:
$l16 = (namespace\__loadI64($l4 + 2192));
if ((($l16 !== 0))) { goto B662; }
$t176 = namespace\__loadI32($l4 + 2184);
$t177 = namespace\__loadI64($l4 + 2200);
F1244::run($t176, 0, $t177);
namespace\f888(($l4 + 2208) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 5400)) < 1))) { goto B245; }
namespace\f64(($l4 + 5384) & 0xFFFFFFFF);
goto B245;
B662:
if ((((namespace\__loadI328U($l4 + 5319)) === 0))) { goto B677; }
if ((((namespace\__loadI64($l4 + 5400)) < 1))) { goto B681; }
namespace\f64(($l4 + 5384) & 0xFFFFFFFF);
B681:
$l18 = (namespace\__loadF64($l2 + 160));
F138::run(($l4 + 728) & 0xFFFFFFFF, ($l4 + 2208) & 0xFFFFFFFF, $l18);
F139::run(($l4 + 1296) & 0xFFFFFFFF, ($l4 + 2208) & 0xFFFFFFFF);
F561::run(($l4 + 1224) & 0xFFFFFFFF, ($l4 + 2208) & 0xFFFFFFFF, $l18);
$l6 = ((namespace\__loadI32($l4 + 2184)) + 192) & 0xFFFFFFFF;
$l19 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B695; }
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$t187 = namespace\__loadF64($l6);
$l19 = $l19 + $t187;
$l6 = ($l6 + 352) & 0xFFFFFFFF;
continue 1;
}
B695:
$l33 = (namespace\__loadF64($l4 + 1304));
$l35 = (namespace\__loadF64($l4 + 1312));
namespace\f562(($l4 + 56) & 0xFFFFFFFF, ($l4 + 3680) & 0xFFFFFFFF, $l18);
$l36 = (namespace\__loadF64($l4 + 728));
$l37 = (namespace\__loadF64($l4 + 744));
$l38 = (namespace\__loadF64($l4 + 1296));
$l39 = ($l36 + $l37) + $l38;
$l34 = (namespace\__loadF64($l4 + 752));
$l40 = (namespace\__loadF64($l4 + 736));
$l41 = (namespace\__loadF64($l4 + 1320));
$l42 = ($l34 + $l40) + $l41;
if ((((namespace\__loadI64($l4 + 56)) !== 1))) { goto B726; }
$t198 = namespace\__loadI328U($l4 + 5269);
$t199 = namespace\__loadI64($l4 + 64);
$t200 = F563::run($t198, \unpack('e', \pack('q', $t199))[1], $l40, $l34, $l33, $l41);
$l19 = (F564::run(($l4 + 2208) & 0xFFFFFFFF, $t200, $l18, $l40, $l34, $l33, $l41));
B726:
$l39 = $l39 + $l35;
$l40 = $l42 + $l33;
namespace\__storeI64($l4 + 1096, (namespace\__loadI64($l4 + 2200)));
namespace\__storeI64($l4 + 1088, (namespace\__loadI64($l4 + 2192)));
namespace\__storeI64($l4 + 1080, (namespace\__loadI64($l4 + 2184)));
F1253::run(($l4 + 2112) & 0xFFFFFFFF, $l0, $l1, ($l4 + 1080) & 0xFFFFFFFF, $l41 + $l34, $l38 + $l36, $l19 + (2.0), $l21);
namespace\__storeI64($l4 + 2104, (namespace\__loadI64($l4 + 2128)));
namespace\__storeI64($l4 + 2096, (namespace\__loadI64($l4 + 2120)));
namespace\__storeI64($l4 + 2088, (namespace\__loadI64($l4 + 2112)));
$l33 = (namespace\__loadF64($l4 + 2136));
namespace\f562(($l4 + 40) & 0xFFFFFFFF, ($l4 + 3704) & 0xFFFFFFFF, $l8);
if ((((namespace\__loadI64($l4 + 40)) !== 1))) { goto B754; }
$t211 = namespace\__loadI328U($l4 + 5269);
$t212 = namespace\__loadI64($l4 + 48);
$l33 = (F1254::run($t211, \unpack('e', \pack('q', $t212))[1], $l36, $l37, $l38, $l35));
B754:
namespace\__storeI64($l24, (namespace\__loadI64($l4 + 728)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l4 + 736)));
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l4 + 744)));
namespace\__storeI64($l24 + 24, (namespace\__loadI64($l4 + 752)));
namespace\__storeI64($l23, (namespace\__loadI64($l4 + 1296)));
namespace\__storeI64($l23 + 8, (namespace\__loadI64($l4 + 1304)));
namespace\__storeI64($l23 + 16, (namespace\__loadI64($l4 + 1312)));
namespace\__storeI64($l23 + 24, (namespace\__loadI64($l4 + 1320)));
namespace\__storeI64($l4 + 1424, (namespace\__loadI64($l4 + 1248)));
namespace\__storeI64($l4 + 1416, (namespace\__loadI64($l4 + 1240)));
namespace\__storeI64($l4 + 1408, (namespace\__loadI64($l4 + 1232)));
namespace\__storeI64($l4 + 1400, (namespace\__loadI64($l4 + 1224)));
$l6 = (F1255::run($l0, ($l4 + 1400) & 0xFFFFFFFF));
namespace\__storeI64($l4 + 1376, 0);
namespace\__storeI64($l4 + 1368, 0);
namespace\__storeF64($l4 + 1392, $l39 + $l33);
namespace\__storeF64($l4 + 1384, $l40 + $l19);
F141::run(($l4 + 1496) & 0xFFFFFFFF, 0, ($l4 + 1368) & 0xFFFFFFFF, $l21, $l6, 0, 0, ($l4 + 2088) & 0xFFFFFFFF);
$t227 = namespace\__loadI328U($l4 + 5319);
$t228 = namespace\__loadI328U($l4 + 5320);
$t229 = namespace\__loadF64($l2 + 128);
$t230 = namespace\__loadF64($l2 + 632);
F1001::run($l0, ($l4 + 1496) & 0xFFFFFFFF, ($l4 + 1224) & 0xFFFFFFFF, $t227, $t228, $t229, $l18, $l9, (int)((($l15 & 255) !== 0)), $t230, ($l2 + 368) & 0xFFFFFFFF, ($l2 + 320) & 0xFFFFFFFF);
namespace\f888(($l4 + 2208) & 0xFFFFFFFF);
namespace\__storeI328($l2 + 739, 1);
namespace\__storeI328($l2 + 736, 1);
goto B245;
B677:
F251::run(($l4 + 24) & 0xFFFFFFFF, 352, namespace\__add64(((\is_int($v64 = $l5 + $l16) ? $v64 : namespace\__add64($l5, $l16))), 2), 789259259);
$l26 = 0;
namespace\__storeI64($l4 + 1376, 0);
namespace\__storeI32($l4 + 1372, 0);
namespace\__storeI64($l4 + 1384, (namespace\__loadI64($l4 + 32)));
namespace\__storeI6432($l4 + 1368, (namespace\__loadI64($l4 + 24)));
$l14 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l26))) { goto B813; }
if ((($l5 === $l26))) { goto B634; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 1496) & 0xFFFFFFFF, $l14, 352);
$l14 = ($l14 + 352) & 0xFFFFFFFF;
$l26 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
F1243::run(($l4 + 1496) & 0xFFFFFFFF);
F1242::run(($l4 + 1368) & 0xFFFFFFFF, ($l4 + 1496) & 0xFFFFFFFF);
continue 1;
}
B813:
$l8 = (namespace\__loadF64($l2 + 160));
if (((((F129::run(($l4 + 2208) & 0xFFFFFFFF, $l8)) & 1) === 0))) { goto B831; }
F138::run(($l4 + 1496) & 0xFFFFFFFF, ($l4 + 2208) & 0xFFFFFFFF, $l8);
F139::run(($l4 + 728) & 0xFFFFFFFF, ($l4 + 2208) & 0xFFFFFFFF);
F561::run(($l4 + 1296) & 0xFFFFFFFF, ($l4 + 2208) & 0xFFFFFFFF, $l8);
$l10 = (namespace\__loadI32($l0 + 4920));
$l14 = ($l10 + 1) & 0xFFFFFFFF;
if ((($l14 === 0))) { goto B633; }
namespace\__storeI32($l0 + 4920, $l14);
$t240 = namespace\__loadI32($l4 + 4184);
$t241 = namespace\__loadI64($l4 + 4192);
$t242 = namespace\__loadI3216U($l4 + 5244);
$t243 = namespace\__loadI328U($l4 + 5281);
$l17 = (F1239::run($l1, $t240, $t241, $t242, $t243, 100.0));
$t245 = namespace\__loadF64($l4 + 5040);
$l36 = (F110::run($l1, $l17, $t245));
$t247 = namespace\__loadF64($l4 + 5040);
$l41 = (F111::run($l1, $l17, $t247));
$l8 = (F1240::run($l1, $l17, ($l4 + 2208) & 0xFFFFFFFF));
namespace\__storeI64($l4 + 2088, (namespace\__loadI64($l4 + 4784)));
namespace\__storeI64($l4 + 2096, (namespace\__loadI64($l4 + 4792)));
namespace\__storeI64($l4 + 2104, (namespace\__loadI64($l4 + 4800)));
$l14 = (namespace\__loadI328U($l4 + 5290));
$l23 = (namespace\__loadI328U($l4 + 5287));
$l38 = (namespace\__loadF64($l4 + 5064));
$l39 = (namespace\__loadF64($l4 + 5056));
$l24 = (namespace\__loadI328U($l4 + 5335));
$l27 = (namespace\__loadI328U($l4 + 5334));
$l31 = (namespace\__loadI32($l4 + 5260));
$l40 = (namespace\__loadF64($l4 + 5040));
$l30 = (namespace\__loadI328U($l4 + 5273));
$l32 = (namespace\__loadI328U($l4 + 5297));
$l43 = (namespace\__loadI328U($l4 + 5286));
$l42 = (namespace\__loadF64($l4 + 1512));
$l13 = (namespace\__loadI328U($l4 + 5294));
$l25 = (namespace\__loadI328U($l4 + 5298));
$l35 = (namespace\__loadF64($l4 + 1520));
$l37 = (namespace\__loadF64($l4 + 752));
$l44 = (namespace\__loadF64($l4 + 1504));
$l45 = (namespace\__loadF64($l4 + 736));
$l46 = (namespace\__loadF64($l4 + 1496));
$l47 = (namespace\__loadF64($l4 + 728));
$l48 = (namespace\__loadF64($l4 + 744));
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l4 + 5400)));
namespace\__storeI64($l22, (namespace\__loadI64($l4 + 5384)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l4 + 5392)));
$l49 = -$l41;
$l46 = $l46 + $l47;
$l41 = $l44 + $l45;
$l35 = $l35 + $l37;
$l50 = $l13 | (($l25 << (1 & 31)) & 0xFFFFFFFF);
$l42 = $l42 + $l48;
$l13 = ($l4 + 4784) & 0xFFFFFFFF;
$l25 = (namespace\__loadI328U($l4 + 5336));
$l16 = (namespace\__loadI64($l4 + 1936));
if ((($l16 > 0))) { goto B924; }
if ((($l16 !== -5764607523034234880))) { goto B923; }
B924:
namespace\f115($l22);
B923:
namespace\__storeI32($l4 + 2076, $l21);
namespace\__storeI32($l4 + 2072, $l10);
namespace\__storeF64($l4 + 2016, $l8);
namespace\__storeF64($l4 + 2008, $l8);
namespace\__storeF64($l4 + 2000, $l49);
namespace\__storeF64($l4 + 1992, $l36);
namespace\__storeF64($l4 + 1984, $l42);
namespace\__storeF64($l4 + 1976, $l46);
$l8 = (namespace\__loadF64($l4 + 1304));
namespace\__storeF64($l4 + 1968, $l8);
namespace\__storeF64($l4 + 1960, $l41);
$l36 = (namespace\__loadF64($l4 + 1320));
namespace\__storeF64($l4 + 1952, $l36);
namespace\__storeF64($l4 + 1944, $l35);
namespace\__storeI64($l4 + 1848, (namespace\__loadI64($l4 + 2088)));
namespace\__storeI64($l4 + 1856, (namespace\__loadI64($l4 + 2096)));
namespace\__storeI64($l4 + 1864, (namespace\__loadI64($l4 + 2104)));
$l21 = (namespace\__loadI328U($l4 + 5317));
namespace\__storeF64($l4 + 2032, $l18);
namespace\__storeF64($l4 + 2024, $l19);
namespace\__storeI32($l4 + 2080, $l17);
namespace\__storeI328($l4 + 1912, $l50);
namespace\__storeI328($l4 + 1911, $l43);
namespace\__storeI328($l4 + 1910, 0);
namespace\__storeI328($l4 + 1909, $l32);
namespace\__storeI328($l4 + 1908, $l14);
namespace\__storeI328($l4 + 1907, $l23);
namespace\__storeI328($l4 + 1906, $l24);
namespace\__storeI328($l4 + 1905, $l27);
namespace\__storeI328($l4 + 1904, $l30);
namespace\__storeI32($l4 + 1900, $l31);
namespace\__storeI32($l4 + 1896, 0);
namespace\__storeF64($l4 + 1888, $l38);
namespace\__storeF64($l4 + 1880, $l39);
namespace\__storeF64($l4 + 1872, $l40);
namespace\__storeI328($l4 + 2085, $l25);
namespace\__storeI328($l4 + 2084, $l21);
namespace\__storeF64($l4 + 2040, $l33);
namespace\__storeF64($l4 + 2048, $l34);
namespace\__storeI64($l4 + 2064, 0);
namespace\__storeI64($l4 + 2056, 0);
namespace\__copy($__bloodpdfEngineM, ($l4 + 1496) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF, 240);
namespace\f115(($l4 + 1568) & 0xFFFFFFFF);
namespace\__storeI32($l4 + 736, (F1256::run(($l4 + 1496) & 0xFFFFFFFF)));
namespace\__storeI328($l4 + 728, 6);
namespace\__storeI32($l4 + 1348, (namespace\__loadI32($l4 + 5260)));
namespace\__storeI64($l4 + 1296, (namespace\__loadI64($l13)));
namespace\__storeI64($l4 + 1304, (namespace\__loadI64($l13 + 8)));
namespace\__storeI64($l4 + 1312, (namespace\__loadI64($l13 + 16)));
$l19 = (namespace\__loadF64($l4 + 5040));
$l18 = (namespace\__loadF64($l4 + 5056));
$l33 = (namespace\__loadF64($l4 + 5064));
$l14 = (namespace\__loadI328U($l4 + 5273));
$l23 = (namespace\__loadI3216U($l4 + 5334));
$l24 = (namespace\__loadI328U($l4 + 5287));
$l27 = (namespace\__loadI328U($l4 + 5290));
$l31 = (namespace\__loadI328U($l4 + 5294));
$l30 = (namespace\__loadI328U($l4 + 5298));
namespace\__storeI32($l4 + 1344, 0);
namespace\__storeI328($l4 + 1360, $l31 | (($l30 << (1 & 31)) & 0xFFFFFFFF));
namespace\__storeI328($l4 + 1356, $l27);
namespace\__storeI328($l4 + 1355, $l24);
namespace\__storeI3216($l4 + 1353, $l23);
namespace\__storeI328($l4 + 1352, $l14);
namespace\__storeF64($l4 + 1336, $l33);
namespace\__storeF64($l4 + 1328, $l18);
namespace\__storeF64($l4 + 1320, $l19);
namespace\__storeI328($l4 + 1358, 0);
namespace\__storeI328($l4 + 1357, (namespace\__loadI328U($l4 + 5297)));
namespace\__storeI328($l4 + 1359, (namespace\__loadI328U($l4 + 5286)));
F1257::run(($l4 + 1368) & 0xFFFFFFFF, ($l4 + 728) & 0xFFFFFFFF, ($l4 + 1296) & 0xFFFFFFFF, $l17, 0.0, 0.0, 0.0, 0.0, ($l4 + 5384) & 0xFFFFFFFF);
$l26 = (namespace\__loadI64($l4 + 2200));
$l20 = (namespace\__loadI64($l4 + 2192));
$l16 = $l20;
$l23 = (namespace\__loadI32($l4 + 2184));
$l14 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B830; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 1496) & 0xFFFFFFFF, $l14, 352);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l14 = ($l14 + 352) & 0xFFFFFFFF;
F1242::run(($l4 + 1368) & 0xFFFFFFFF, ($l4 + 1496) & 0xFFFFFFFF);
continue 1;
}
B831:
namespace\f888(($l4 + 2208) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 5400)) < 1))) { goto B1047; }
namespace\f64(($l4 + 5384) & 0xFFFFFFFF);
B1047:
$l20 = (namespace\__loadI64($l4 + 2200));
$l26 = $l16;
$l13 = (namespace\__loadI32($l4 + 2184));
$l14 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l26 === 0))) { goto B829; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 1496) & 0xFFFFFFFF, $l14, 352);
$l26 = (\is_int($v64 = $l26 + -1) ? $v64 : namespace\__add64($l26, -1));
$l14 = ($l14 + 352) & 0xFFFFFFFF;
F1242::run(($l4 + 1368) & 0xFFFFFFFF, ($l4 + 1496) & 0xFFFFFFFF);
continue 1;
}
B830:
$l16 = (namespace\__loadI64(0 + 1299352));
$l28 = $l16 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l28 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1)))) | ($l16 & -4294967296));
F1244::run($l23, ($l23) ? ((($l26 === 0)) ? $l20 : 0) : $l20, $l26);
namespace\__storeI6432(0 + 1299352, $l16);
namespace\f64($l22);
namespace\__storeI328($l4 + 777, $l25);
namespace\__storeI328($l4 + 776, $l21);
namespace\__storeF64($l4 + 768, $l36);
namespace\__storeF64($l4 + 760, $l35);
namespace\__storeF64($l4 + 752, $l8);
namespace\__storeF64($l4 + 744, $l41);
namespace\__storeI32($l4 + 736, $l10);
namespace\__storeI328($l4 + 728, 7);
namespace\__storeI32($l4 + 1276, (namespace\__loadI32($l4 + 5260)));
$l14 = (namespace\__loadI328U($l4 + 5294));
$l10 = (namespace\__loadI328U($l4 + 5298));
$l21 = (namespace\__loadI328U($l4 + 5273));
$l25 = (namespace\__loadI328U($l4 + 5287));
$l23 = (namespace\__loadI328U($l4 + 5290));
$l24 = (namespace\__loadI3216U($l4 + 5334));
$l8 = (namespace\__loadF64($l4 + 5064));
$l19 = (namespace\__loadF64($l4 + 5056));
namespace\__storeF64($l4 + 1248, (namespace\__loadF64($l4 + 5040)));
namespace\__storeF64($l4 + 1256, $l19);
namespace\__storeF64($l4 + 1264, $l8);
namespace\__storeI3216($l4 + 1281, $l24);
namespace\__storeI32($l4 + 1272, 0);
namespace\__storeI328($l4 + 1284, $l23);
namespace\__storeI328($l4 + 1283, $l25);
namespace\__storeI328($l4 + 1280, $l21);
namespace\__storeI64($l4 + 1240, (namespace\__loadI64($l13 + 16)));
namespace\__storeI64($l4 + 1232, (namespace\__loadI64($l13 + 8)));
namespace\__storeI64($l4 + 1224, (namespace\__loadI64($l13)));
namespace\__storeI328($l4 + 1288, $l14 | (($l10 << (1 & 31)) & 0xFFFFFFFF));
$l14 = (namespace\__loadI328U($l4 + 5297));
namespace\__storeI328($l4 + 1287, (namespace\__loadI328U($l4 + 5286)));
namespace\__storeI328($l4 + 1286, 0);
namespace\__storeI328($l4 + 1285, $l14);
namespace\f888(($l4 + 2208) & 0xFFFFFFFF);
F1257::run(($l4 + 1368) & 0xFFFFFFFF, ($l4 + 728) & 0xFFFFFFFF, ($l4 + 1224) & 0xFFFFFFFF, $l17, 0.0, 0.0, 0.0, 0.0, ($l4 + 5384) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 5400)) < 1))) { goto B828; }
namespace\f64(($l4 + 5384) & 0xFFFFFFFF);
goto B828;
B829:
$l26 = (namespace\__loadI64(0 + 1299352));
$l28 = $l26 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l28 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1)))) | ($l26 & -4294967296));
F1244::run($l13, ($l13) ? ((($l20 === 0)) ? $l16 : 0) : $l16, $l20);
namespace\__storeI6432(0 + 1299352, $l26);
B828:
$l6 = ($l7 + $l6) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l12 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1141; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 728) & 0xFFFFFFFF, $l6, 352);
$l6 = ($l6 + 352) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
F1243::run(($l4 + 728) & 0xFFFFFFFF);
F1242::run(($l4 + 1368) & 0xFFFFFFFF, ($l4 + 728) & 0xFFFFFFFF);
continue 1;
}
B1141:
$l12 = (namespace\__loadI64($l4 + 1384));
$l16 = (namespace\__loadI64($l4 + 1376));
$l10 = (namespace\__loadI32($l4 + 1372));
$l6 = (namespace\__loadI32($l4 + 1368));
F1244::run($l7, $l5, $l11);
$l11 = $l12;
$l5 = $l16;
$l7 = $l6;
goto B245;
B635:
namespace\f48(394629629, 253);
namespace\__trap();
B634:
namespace\f48(394629629, 473);
namespace\__trap();
B633:
namespace\f45(394629629, 508);
namespace\__trap();
B280:
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 352) & 0xFFFFFFFF;
continue 1;
}
B245:
$l12 = 0;
if (((namespace\__loadI328U($l2 + 755)))) { goto B1184; }
namespace\__storeI328($l2 + 755, 1);
$t338 = namespace\__loadI32($l2 + 696);
F597::run(($l4 + 8) & 0xFFFFFFFF, ($l0 + 1880) & 0xFFFFFFFF, $t338);
$l12 = 1;
$l16 = (namespace\__loadI64($l4 + 8));
if (((($l16 & 255) === 1))) { goto B1192; }
$l6 = (namespace\__loadI32($l2 + 724));
$l16 = (($l6 === 4294967295)) ? 0 : (($l6 << (32 & 63)) | 1);
$l12 = $l16 & 1;
B1192:
$l12 = ($l16 & -4294967296) | $l12;
B1184:
namespace\__storeI64($l4 + 200, $l11);
namespace\__storeI64($l4 + 192, $l5);
namespace\__storeI32($l4 + 188, $l10);
namespace\__storeI32($l4 + 184, $l7);
$t342 = namespace\__loadF64($l2 + 128);
$t343 = namespace\__loadF64($l2 + 632);
$t344 = namespace\__loadF64($l2 + 160);
$t345 = namespace\__loadF64($l2 + 152);
$l14 = ($l2 + 320) & 0xFFFFFFFF;
F1258::run(($l4 + 320) & 0xFFFFFFFF, $l0, $l1, ($l4 + 184) & 0xFFFFFFFF, $t342, $t343, $t344, $t345, $l9, (int)((($l15 & 255) !== 0)), $l3, ($l12 & 0xFFFFFFFF), (((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF), ($l2 + 368) & 0xFFFFFFFF, $l14);
$l8 = (namespace\__loadF64($l4 + 344));
$l5 = (namespace\__loadI64($l4 + 328));
if ((($l5 !== 0))) { goto B1217; }
if (((((int)(($l8 > (0.0)))) === 0))) { goto B1216; }
B1217:
namespace\__storeI328($l2 + 739, 1);
namespace\__storeI328($l2 + 736, 1);
B1216:
$l16 = (namespace\__loadI64($l4 + 336));
$l12 = $l5;
$l13 = (namespace\__loadI32($l4 + 320));
$l6 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B1234; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 208) & 0xFFFFFFFF, $l6, 112);
namespace\f145($l14, ($l4 + 208) & 0xFFFFFFFF);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l6 = ($l6 + 112) & 0xFFFFFFFF;
continue 1;
}
B1234:
$l12 = (namespace\__loadI64(0 + 1299352));
$l11 = $l12 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l11 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1)))) | ($l12 & -4294967296));
namespace\f150($l13, ($l13) ? ((($l16 === 0)) ? $l5 : 0) : $l5, $l16);
namespace\__storeI6432(0 + 1299352, $l12);
$t354 = namespace\__loadF64($l2 + 632);
namespace\__storeF64($l2 + 632, $l8 + $t354);
B56:
$__bloodpdfEngineG0 = ($l4 + 5504) & 0xFFFFFFFF;
}
}
