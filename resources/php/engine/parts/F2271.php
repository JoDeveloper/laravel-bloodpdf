<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2271 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 1536) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
namespace\__zero24($l12 + 304);
namespace\__storeI64($l12 + 296, 0);
namespace\__storeI64($l12 + 264, 0);
namespace\__storeI64($l12 + 272, 0);
namespace\__storeI64($l12 + 280, 0);
namespace\__storeI64($l12 + 288, 0);
namespace\__storeI64($l12 + 232, 0);
namespace\__storeI64($l12 + 240, 0);
namespace\__storeI64($l12 + 248, 0);
namespace\__storeI64($l12 + 256, 0);
namespace\__storeI64($l12 + 200, 0);
namespace\__storeI64($l12 + 208, 0);
namespace\__storeI64($l12 + 216, 0);
namespace\__storeI64($l12 + 224, 0);
if ((($l9 > 12))) { goto B40; }
$l13 = (namespace\__loadI32($l7 + 360));
if ((($l13 >= 65536))) { goto B40; }
$l14 = ($l7 + 328) & 0xFFFFFFFF;
$t3 = namespace\__loadI64($l7 + 336);
$l15 = (\is_int($v64 = $t3 + 1) ? $v64 : namespace\__add64($t3, 1));
$l16 = (namespace\__loadI32($l7 + 328));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
if ((($l15 === 0))) { goto B52; }
$l17 = (namespace\__loadI32($l16));
$l16 = ($l16 + 4) & 0xFFFFFFFF;
if ((($l17 !== $l1))) { continue 1; }
goto B40;
}
B52:
namespace\__storeI32($l7 + 360, ($l13 + 1) & 0xFFFFFFFF);
$l18 = (namespace\__loadF64($l6 + 440));
F1915::run(($l12 + 160) & 0xFFFFFFFF, $l0, $l1, 1229640, 3.0, $l18);
$l19 = (namespace\__loadF64($l12 + 168));
$l15 = (namespace\__loadI64($l12 + 160));
F1915::run(($l12 + 144) & 0xFFFFFFFF, $l0, $l1, 1229712, 3.0, $l18);
$l19 = (($l15 === 0)) ? (3.0) : $l19;
if ((($l19 <= (0.0)))) { goto B40; }
$t12 = namespace\__loadF64($l12 + 152);
$l20 = (((namespace\__loadI64($l12 + 144)) === 0)) ? (3.0) : $t12;
if ((($l20 <= (0.0)))) { goto B40; }
F2260::run(($l12 + 120) & 0xFFFFFFFF, $l0, $l1, 1229736, 1229760);
$l16 = 0;
namespace\__storeI32($l12 + 1396, 0);
$l15 = (namespace\__loadI64($l12 + 136));
namespace\__storeI64($l12 + 1408, $l15);
$l21 = (namespace\__loadI64($l12 + 128));
namespace\__storeI64($l12 + 1400, $l21);
$l17 = (namespace\__loadI32($l12 + 120));
namespace\__storeI32($l12 + 1392, $l17);
$l13 = (int)(($l15 < -6917529027641081856));
if ((((($l13) ? (((($l15 >> 56) & 255)) & 31) : $l21) !== 14))) { goto B95; }
$l16 = (int)(((namespace\f21(($l13) ? (($l12 + 1392) & 0xFFFFFFFF) : $l17, 1058232, 14)) === 0));
B95:
if ((($l15 < 1))) { goto B102; }
namespace\f64(($l12 + 1392) & 0xFFFFFFFF);
B102:
if ((($l16 === 0))) { goto B108; }
$l22 = 1.0;
goto B107;
B108:
$l22 = (namespace\__loadF64($l6 + 400));
if ((($l22 <= (0.0)))) { goto B40; }
B107:
F1917::run(($l12 + 296) & 0xFFFFFFFF, $l0, $l1, 1229880);
if (((namespace\__loadI328U($l12 + 296)))) { goto B121; }
$l16 = 0;
$l17 = 1089388;
$l15 = 1;
$l21 = 0;
goto B120;
B121:
$l21 = (namespace\__loadI64($l12 + 320));
$l15 = (namespace\__loadI64($l12 + 312));
$l16 = (namespace\__loadI32($l12 + 308));
$l17 = (namespace\__loadI32($l12 + 304));
B120:
namespace\__zero24($l12 + 304);
namespace\__storeI64($l12 + 296, 0);
namespace\__storeI64($l12 + 1384, $l21);
namespace\__storeI64($l12 + 1376, $l15);
namespace\__storeI32($l12 + 1372, $l16);
namespace\__storeI32($l12 + 1368, $l17);
namespace\f65(($l12 + 96) & 0xFFFFFFFF, ($l12 + 1368) & 0xFFFFFFFF);
$l23 = (namespace\__loadI64($l12 + 112));
namespace\__storeI64($l12 + 1480, $l23);
namespace\__storeI64($l12 + 1472, (namespace\__loadI64($l12 + 104)));
namespace\__storeI64($l12 + 1464, (namespace\__loadI64($l12 + 96)));
F1910::run(($l12 + 72) & 0xFFFFFFFF, ($l12 + 1464) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l12 + 88));
$l21 = (namespace\__loadI64($l12 + 80));
$l16 = (namespace\__loadI32($l12 + 72));
if ((($l23 < 1))) { goto B163; }
namespace\f64(($l12 + 1464) & 0xFFFFFFFF);
B163:
namespace\__storeI32($l12 + 1284, 0);
namespace\__storeI64($l12 + 1296, $l15);
namespace\__storeI64($l12 + 1288, $l21);
namespace\__storeI32($l12 + 1280, $l16);
$l17 = (int)(($l15 < -6917529027641081856));
$l16 = ($l17) ? (($l12 + 1280) & 0xFFFFFFFF) : $l16;
$l21 = ($l17) ? (((($l15 >> 56) & 255)) & 31) : $l21;
if ((($l21 === 18))) { goto B176; }
if ((($l21 !== 4))) { goto B175; }
if (((namespace\f21($l16, 1054634, 4)))) { goto B175; }
if ((($l15 < 1))) { goto B185; }
namespace\f64(($l12 + 1280) & 0xFFFFFFFF);
B185:
$l4 = $l4 * (57.29577951308232);
goto B174;
B176:
if (((namespace\f21($l16, 1058255, 18)))) { goto B175; }
if ((($l15 < 1))) { goto B196; }
namespace\f64(($l12 + 1280) & 0xFFFFFFFF);
B196:
$l4 = (($l5 & 1) ? ($l4 + (3.141592653589793)) : $l4) * (57.29577951308232);
goto B174;
B175:
F1902::run(($l12 + 1512) & 0xFFFFFFFF, ($l12 + 1280) & 0xFFFFFFFF, 0);
if ((((namespace\__loadI328U($l12 + 1512)) === 1))) { goto B205; }
$l4 = 0.0;
if ((($l15 < 1))) { goto B174; }
namespace\f64(($l12 + 1280) & 0xFFFFFFFF);
goto B174;
B205:
$l23 = (namespace\__loadI64($l12 + 1528));
$l4 = (namespace\__loadF64($l12 + 1520));
namespace\__storeI32($l12 + 1420, 0);
namespace\__storeI32($l12 + 1416, $l16);
namespace\__storeI64($l12 + 1432, (($l15 === 0)) ? 0 : -5764607523034234880);
namespace\__storeI64($l12 + 1424, $l21);
if ((!(($l21 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B223; }
namespace\f48(1166430868, 41);
namespace\__trap();
B223:
namespace\f574(($l12 + 48) & 0xFFFFFFFF, ($l12 + 1416) & 0xFFFFFFFF, $l23, $l21, 1, 2332861737);
namespace\__storeI64($l12 + 1456, (namespace\__loadI64($l12 + 64)));
namespace\__storeI64($l12 + 1448, (namespace\__loadI64($l12 + 56)));
namespace\__storeI64($l12 + 1440, (namespace\__loadI64($l12 + 48)));
namespace\f65(($l12 + 24) & 0xFFFFFFFF, ($l12 + 1440) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l12 + 40));
$l21 = (namespace\__loadI64($l12 + 32));
$l17 = (namespace\__loadI32($l12 + 28));
$l16 = (namespace\__loadI32($l12 + 24));
if ((((namespace\__loadI64($l12 + 1296)) < 1))) { goto B245; }
namespace\f64(($l12 + 1280) & 0xFFFFFFFF);
B245:
namespace\__storeI32($l12 + 1492, $l17);
namespace\__storeI32($l12 + 1488, $l16);
namespace\__storeI64($l12 + 1504, $l15);
namespace\__storeI64($l12 + 1496, $l21);
$l17 = 0;
$l21 = namespace\__add64(((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $l21), -3);
if ((((1 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B256; }
$t61 = ($l21 & 0xFFFFFFFF);
if ($t61 === 0) { goto B261; } elseif ($t61 === 1) { goto B260; } else { goto B261; }
B261:
if (((namespace\f21((($l15 < -6917529027641081856)) ? (($l12 + 1488) & 0xFFFFFFFF) : $l16, 1060606, 3)))) { goto B256; }
if ((($l15 < 1))) { goto B268; }
namespace\f64(($l12 + 1488) & 0xFFFFFFFF);
B268:
$l4 = $l4 * (57.29577951308232);
goto B174;
B260:
$l16 = (($l15 < -6917529027641081856)) ? (($l12 + 1488) & 0xFFFFFFFF) : $l16;
if (((namespace\f21($l16, 1060605, 4)))) { goto B276; }
if ((($l15 < 1))) { goto B281; }
namespace\f64(($l12 + 1488) & 0xFFFFFFFF);
B281:
$l4 = $l4 * (0.9);
goto B174;
B276:
$l17 = (int)(((namespace\f21($l16, 1054733, 4)) === 0));
B256:
if ((($l15 < 1))) { goto B292; }
namespace\f64(($l12 + 1488) & 0xFFFFFFFF);
B292:
$l4 = ($l17) ? ($l4 * (360.0)) : $l4;
B174:
if ((((namespace\__loadI64($l12 + 1384)) < 1))) { goto B299; }
namespace\f64(($l12 + 1368) & 0xFFFFFFFF);
B299:
$l24 = $l20 * $l22;
$l25 = $l19 * $l22;
F1904::run(($l12 + 8) & 0xFFFFFFFF, $l4 * (0.017453292519943295));
$l15 = 0;
namespace\__storeI64($l12 + 1352, 0);
namespace\__storeI64($l12 + 1360, 0);
$l4 = (namespace\__loadF64($l12 + 16));
namespace\__storeF64($l12 + 1344, $l4);
$l26 = (namespace\__loadF64($l12 + 8));
namespace\__storeF64($l12 + 1328, $l26);
namespace\__storeF64($l12 + 1320, $l4);
namespace\__storeF64($l12 + 1336, -$l26);
F2250::run(($l12 + 1280) & 0xFFFFFFFF, $l0, $l1);
if ((((namespace\__loadI328U($l12 + 1280)) !== 1))) { goto B323; }
$l20 = (namespace\__loadF64($l12 + 1312));
$l19 = (namespace\__loadF64($l12 + 1304));
$l4 = (namespace\__loadF64($l12 + 1296));
$l22 = (namespace\__loadF64($l12 + 1288));
F1917::run(($l12 + 264) & 0xFFFFFFFF, $l0, $l1, 1229784);
if (((namespace\__loadI328U($l12 + 264)))) { goto B322; }
$l21 = 13;
$l16 = 0;
$l17 = 1052313;
goto B321;
B323:
namespace\__fill($__bloodpdfEngineM, ($l12 + 1200) & 0xFFFFFFFF, 0, 40);
namespace\__storeF64($l12 + 1216, $l22);
namespace\__storeF64($l12 + 1192, $l22);
goto B320;
B322:
$l15 = (namespace\__loadI64($l12 + 288));
$l21 = (namespace\__loadI64($l12 + 280));
$l16 = (namespace\__loadI32($l12 + 276));
$l17 = (namespace\__loadI32($l12 + 272));
B321:
namespace\__storeI64($l12 + 1264, $l21);
namespace\__storeI32($l12 + 1260, $l16);
namespace\__storeI32($l12 + 1256, $l17);
namespace\__storeI64($l12 + 520, 0);
namespace\__storeI64($l12 + 528, 0);
namespace\__storeF64($l12 + 544, $l24);
namespace\__storeF64($l12 + 536, $l25);
namespace\__storeI64($l12 + 1272, $l15);
F2251::run(($l12 + 1192) & 0xFFFFFFFF, $l22, $l4, $l19, $l20, ($l12 + 520) & 0xFFFFFFFF, ($l12 + 1256) & 0xFFFFFFFF);
if ((($l15 < 1))) { goto B320; }
namespace\f64(($l12 + 1256) & 0xFFFFFFFF);
B320:
namespace\__storeF64($l12 + 1248, $l20);
namespace\__storeF64($l12 + 1240, $l19);
$l22 = (namespace\__loadF64($l12 + 1192));
$l26 = (namespace\__loadF64($l12 + 1200));
$l27 = (namespace\__loadF64($l12 + 1208));
$l28 = (namespace\__loadF64($l12 + 1216));
$l29 = (namespace\__loadF64($l12 + 1224));
$l30 = (namespace\__loadF64($l12 + 1232));
F1917::run(($l12 + 232) & 0xFFFFFFFF, $l0, $l1, 1229808);
if (((namespace\__loadI328U($l12 + 232)))) { goto B387; }
$l15 = 0;
$l16 = 0;
$l17 = 1089388;
$l21 = 1;
goto B386;
B387:
$l15 = (namespace\__loadI64($l12 + 256));
$l21 = (namespace\__loadI64($l12 + 248));
$l16 = (namespace\__loadI32($l12 + 244));
$l17 = (namespace\__loadI32($l12 + 240));
B386:
namespace\__storeI64($l12 + 504, $l21);
namespace\__storeI32($l12 + 500, $l16);
namespace\__storeI32($l12 + 496, $l17);
namespace\__storeI64($l12 + 512, $l15);
$l31 = (namespace\__loadF64($l0 + 264));
$l4 = (F2272::run(($l12 + 496) & 0xFFFFFFFF, $l19, $l18, 1246232, 1247120, $l31));
if ((($l15 < 1))) { goto B414; }
namespace\f64(($l12 + 496) & 0xFFFFFFFF);
B414:
F1917::run(($l12 + 200) & 0xFFFFFFFF, $l0, $l1, 1229400);
if (((namespace\__loadI328U($l12 + 200)))) { goto B421; }
$l15 = 0;
$l16 = 0;
$l17 = 1089388;
$l21 = 1;
goto B420;
B421:
$l15 = (namespace\__loadI64($l12 + 224));
$l21 = (namespace\__loadI64($l12 + 216));
$l16 = (namespace\__loadI32($l12 + 212));
$l17 = (namespace\__loadI32($l12 + 208));
B420:
namespace\__storeI64($l12 + 480, $l21);
namespace\__storeI32($l12 + 476, $l16);
namespace\__storeI32($l12 + 472, $l17);
namespace\__storeI64($l12 + 488, $l15);
$l18 = (F2272::run(($l12 + 472) & 0xFFFFFFFF, $l20, $l18, 1247504, 1245968, $l31));
if ((($l15 < 1))) { goto B446; }
namespace\f64(($l12 + 472) & 0xFFFFFFFF);
B446:
namespace\__storeI64($l12 + 384, 0);
namespace\__storeI64($l12 + 376, 4607182418800017408);
namespace\__storeI64($l12 + 392, 0);
namespace\__storeF64($l12 + 416, $l3);
namespace\__storeF64($l12 + 408, $l2);
namespace\__storeI64($l12 + 400, 4607182418800017408);
namespace\__storeI64($l12 + 432, 0);
namespace\__storeI64($l12 + 424, 4607182418800017408);
namespace\__storeI64($l12 + 440, 0);
namespace\__storeI64($l12 + 448, 4607182418800017408);
namespace\__storeF64($l12 + 464, -($l30 + (($l4 * $l26) + ($l18 * $l28))));
namespace\__storeF64($l12 + 456, -($l29 + (($l4 * $l22) + ($l18 * $l27))));
F1504::run(($l12 + 328) & 0xFFFFFFFF, ($l12 + 1320) & 0xFFFFFFFF, ($l12 + 424) & 0xFFFFFFFF);
F1504::run(($l12 + 1144) & 0xFFFFFFFF, ($l12 + 376) & 0xFFFFFFFF, ($l12 + 328) & 0xFFFFFFFF);
F1504::run(($l12 + 1096) & 0xFFFFFFFF, $l6, ($l12 + 1144) & 0xFFFFFFFF);
F1504::run(($l12 + 1048) & 0xFFFFFFFF, ($l12 + 1096) & 0xFFFFFFFF, ($l12 + 1192) & 0xFFFFFFFF);
$t110 = namespace\__loadI32($l6 + 474);
F1641::run(($l12 + 552) & 0xFFFFFFFF, ($l12 + 1048) & 0xFFFFFFFF, $t110);
F2253::run(($l12 + 552) & 0xFFFFFFFF, $l0, $l1, $l19, $l20, $l8, 0);
if ((((namespace\__loadI64($l12 + 848)) < 1))) { goto B470; }
namespace\f64(($l12 + 832) & 0xFFFFFFFF);
B470:
namespace\__storeI64($l12 + 836, 0);
namespace\__storeI32($l12 + 832, 1098293);
namespace\__storeI64($l12 + 844, 0);
namespace\__storeI32($l12 + 852, 0);
if ((((namespace\__loadI64($l12 + 872)) < 1))) { goto B480; }
namespace\f64(($l12 + 856) & 0xFFFFFFFF);
B480:
namespace\__storeI64($l12 + 860, 0);
namespace\__storeI32($l12 + 856, 1098293);
namespace\__storeI64($l12 + 868, 0);
namespace\__storeI32($l12 + 876, 0);
if ((((namespace\__loadI64($l12 + 896)) < 1))) { goto B490; }
namespace\f64(($l12 + 880) & 0xFFFFFFFF);
B490:
namespace\__storeI64($l12 + 884, 0);
namespace\__storeI32($l12 + 880, 1098293);
namespace\__storeI64($l12 + 892, 0);
namespace\__storeI32($l12 + 900, 0);
if (((namespace\__loadI328U($l12 + 1038)))) { goto B501; }
$l3 = (namespace\__loadF64($l12 + 968));
if ((($l3 <= (0.0)))) { goto B501; }
$t121 = namespace\__loadF64($l6 + 416);
$l3 = $l3 * $t121;
if (((((int)(($l3 < (0.999)))) === 0))) { goto B509; }
F1855::run($l11, $l3);
B509:
$l16 = (namespace\__loadI328U($l12 + 1039));
if (($l16)) { goto B516; }
F2262::run(($l12 + 176) & 0xFFFFFFFF, 0.0, 0.0, $l25, $l24, ($l12 + 1096) & 0xFFFFFFFF);
F1858::run($l11, ($l12 + 176) & 0xFFFFFFFF, 0);
B516:
namespace\__storeI32((namespace\f69($l14, 4, 329487277)), $l1);
F2254::run($l0, $l1, ($l12 + 552) & 0xFFFFFFFF, $l19, $l20, $l7, $l8, ($l9 + 1) & 0xFFFFFFFF, $l10, $l11);
F1644::run(($l12 + 552) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l7 + 336));
$l21 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
if (((($l15 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B500; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B533; }
namespace\__storeI64($l7 + 336, $l21);
B533:
if (($l16)) { goto B538; }
F1482::run($l11);
B538:
if (((((int)(($l3 < (0.999)))) === 0))) { goto B40; }
F1852::run($l11);
goto B40;
B501:
F1644::run(($l12 + 552) & 0xFFFFFFFF);
goto B40;
B500:
namespace\f45(164743638, 302);
namespace\__trap();
B40:
$__bloodpdfEngineG0 = ($l12 + 1536) & 0xFFFFFFFF;
}
}
