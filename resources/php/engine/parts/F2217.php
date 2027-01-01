<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2217 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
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
if ((($l9 >= 13))) { goto B33; }
$l13 = (namespace\__loadF64($l6 + 440));
F1893::run(($l12 + 160) & 0xFFFFFFFF, $l0, $l1, 1231936, 3.0, $l13);
$l14 = (namespace\__loadF64($l12 + 168));
$l15 = (namespace\__loadI64($l12 + 160));
F1893::run(($l12 + 144) & 0xFFFFFFFF, $l0, $l1, 1232008, 3.0, $l13);
$l14 = (($l15 === 0)) ? (3.0) : $l14;
if ((($l14 <= (0.0)))) { goto B33; }
$t5 = namespace\__loadF64($l12 + 152);
$l16 = (((namespace\__loadI64($l12 + 144)) === 0)) ? (3.0) : $t5;
if ((($l16 <= (0.0)))) { goto B33; }
F2206::run(($l12 + 120) & 0xFFFFFFFF, $l0, $l1, 1232032, 1232056);
$l17 = 0;
namespace\__storeI32($l12 + 1396, 0);
$l15 = (namespace\__loadI64($l12 + 136));
namespace\__storeI64($l12 + 1408, $l15);
$l18 = (namespace\__loadI64($l12 + 128));
namespace\__storeI64($l12 + 1400, $l18);
$l19 = (namespace\__loadI32($l12 + 120));
namespace\__storeI32($l12 + 1392, $l19);
$l20 = (int)(($l15 < -6917529027641081856));
if ((((($l20) ? (((($l15 >> 56) & 255)) & 31) : $l18) !== 14))) { goto B64; }
$l17 = (int)(((namespace\f21(($l20) ? (($l12 + 1392) & 0xFFFFFFFF) : $l19, 1057747, 14)) === 0));
B64:
if ((($l15 < 1))) { goto B71; }
namespace\f64(($l12 + 1392) & 0xFFFFFFFF);
B71:
if ((($l17 === 0))) { goto B77; }
$l21 = 1.0;
goto B76;
B77:
$l21 = (namespace\__loadF64($l6 + 400));
if ((($l21 <= (0.0)))) { goto B33; }
B76:
F1895::run(($l12 + 296) & 0xFFFFFFFF, $l0, $l1, 1232200);
if (((namespace\__loadI328U($l12 + 296)))) { goto B90; }
$l17 = 0;
$l19 = 1088553;
$l15 = 1;
$l18 = 0;
goto B89;
B90:
$l18 = (namespace\__loadI64($l12 + 320));
$l15 = (namespace\__loadI64($l12 + 312));
$l17 = (namespace\__loadI32($l12 + 308));
$l19 = (namespace\__loadI32($l12 + 304));
B89:
namespace\__zero24($l12 + 304);
namespace\__storeI64($l12 + 296, 0);
namespace\__storeI64($l12 + 1384, $l18);
namespace\__storeI64($l12 + 1376, $l15);
namespace\__storeI32($l12 + 1372, $l17);
namespace\__storeI32($l12 + 1368, $l19);
namespace\f65(($l12 + 96) & 0xFFFFFFFF, ($l12 + 1368) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l12 + 112));
namespace\__storeI64($l12 + 1480, $l22);
namespace\__storeI64($l12 + 1472, (namespace\__loadI64($l12 + 104)));
namespace\__storeI64($l12 + 1464, (namespace\__loadI64($l12 + 96)));
F1744::run(($l12 + 72) & 0xFFFFFFFF, ($l12 + 1464) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l12 + 88));
$l18 = (namespace\__loadI64($l12 + 80));
$l17 = (namespace\__loadI32($l12 + 72));
if ((($l22 < 1))) { goto B132; }
namespace\f64(($l12 + 1464) & 0xFFFFFFFF);
B132:
namespace\__storeI32($l12 + 1284, 0);
namespace\__storeI64($l12 + 1296, $l15);
namespace\__storeI64($l12 + 1288, $l18);
namespace\__storeI32($l12 + 1280, $l17);
$l19 = (int)(($l15 < -6917529027641081856));
$l17 = ($l19) ? (($l12 + 1280) & 0xFFFFFFFF) : $l17;
$l18 = ($l19) ? (((($l15 >> 56) & 255)) & 31) : $l18;
if ((($l18 === 18))) { goto B145; }
if ((($l18 !== 4))) { goto B144; }
if ((((namespace\__loadI32($l17)) !== 1869903201))) { goto B144; }
if ((($l15 < 1))) { goto B154; }
namespace\f64(($l12 + 1280) & 0xFFFFFFFF);
B154:
$l4 = $l4 * (57.29577951308232);
goto B143;
B145:
if (((namespace\f21($l17, 1057770, 18)))) { goto B144; }
if ((($l15 < 1))) { goto B165; }
namespace\f64(($l12 + 1280) & 0xFFFFFFFF);
B165:
$l4 = (($l5 & 1) ? ($l4 + (3.141592653589793)) : $l4) * (57.29577951308232);
goto B143;
B144:
F1885::run(($l12 + 1512) & 0xFFFFFFFF, ($l12 + 1280) & 0xFFFFFFFF, 0);
if ((((namespace\__loadI328U($l12 + 1512)) === 1))) { goto B174; }
$l4 = 0.0;
if ((($l15 < 1))) { goto B143; }
namespace\f64(($l12 + 1280) & 0xFFFFFFFF);
goto B143;
B174:
$l22 = (namespace\__loadI64($l12 + 1528));
$l4 = (namespace\__loadF64($l12 + 1520));
namespace\__storeI32($l12 + 1420, 0);
namespace\__storeI32($l12 + 1416, $l17);
namespace\__storeI64($l12 + 1432, (($l15 === 0)) ? 0 : -5764607523034234880);
namespace\__storeI64($l12 + 1424, $l18);
if ((!(($l18 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B192; }
namespace\f48(1166430868, 41);
namespace\__trap();
B192:
namespace\f521(($l12 + 48) & 0xFFFFFFFF, ($l12 + 1416) & 0xFFFFFFFF, $l22, $l18, 1, 2332861737);
namespace\__storeI64($l12 + 1456, (namespace\__loadI64($l12 + 64)));
namespace\__storeI64($l12 + 1448, (namespace\__loadI64($l12 + 56)));
namespace\__storeI64($l12 + 1440, (namespace\__loadI64($l12 + 48)));
namespace\f65(($l12 + 24) & 0xFFFFFFFF, ($l12 + 1440) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l12 + 40));
$l18 = (namespace\__loadI64($l12 + 32));
$l17 = (namespace\__loadI32($l12 + 28));
$l5 = (namespace\__loadI32($l12 + 24));
if ((((namespace\__loadI64($l12 + 1296)) < 1))) { goto B214; }
namespace\f64(($l12 + 1280) & 0xFFFFFFFF);
B214:
namespace\__storeI32($l12 + 1492, $l17);
namespace\__storeI32($l12 + 1488, $l5);
namespace\__storeI64($l12 + 1504, $l15);
namespace\__storeI64($l12 + 1496, $l18);
$l17 = 0;
$l18 = namespace\__add64(((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $l18), -3);
if ((((1 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B225; }
$t54 = ($l18 & 0xFFFFFFFF);
if ($t54 === 0) { goto B230; } elseif ($t54 === 1) { goto B229; } else { goto B230; }
B230:
if (((namespace\f21((($l15 < -6917529027641081856)) ? (($l12 + 1488) & 0xFFFFFFFF) : $l5, 1059863, 3)))) { goto B225; }
if ((($l15 < 1))) { goto B237; }
namespace\f64(($l12 + 1488) & 0xFFFFFFFF);
B237:
$l4 = $l4 * (57.29577951308232);
goto B143;
B229:
$l5 = (($l15 < -6917529027641081856)) ? (($l12 + 1488) & 0xFFFFFFFF) : $l5;
if ((((namespace\__loadI32($l5)) !== 1684107879))) { goto B245; }
if ((($l15 < 1))) { goto B250; }
namespace\f64(($l12 + 1488) & 0xFFFFFFFF);
B250:
$l4 = $l4 * (0.9);
goto B143;
B245:
$l17 = (int)(((namespace\__loadI32($l5)) === 1852994932));
B225:
if ((($l15 < 1))) { goto B261; }
namespace\f64(($l12 + 1488) & 0xFFFFFFFF);
B261:
$l4 = ($l17) ? ($l4 * (360.0)) : $l4;
B143:
if ((((namespace\__loadI64($l12 + 1384)) < 1))) { goto B268; }
namespace\f64(($l12 + 1368) & 0xFFFFFFFF);
B268:
$l23 = $l16 * $l21;
$l24 = $l14 * $l21;
F1887::run(($l12 + 8) & 0xFFFFFFFF, $l4 * (0.017453292519943295));
$l15 = 0;
namespace\__storeI64($l12 + 1352, 0);
namespace\__storeI64($l12 + 1360, 0);
$l4 = (namespace\__loadF64($l12 + 16));
namespace\__storeF64($l12 + 1344, $l4);
$l25 = (namespace\__loadF64($l12 + 8));
namespace\__storeF64($l12 + 1328, $l25);
namespace\__storeF64($l12 + 1320, $l4);
namespace\__storeF64($l12 + 1336, -$l25);
F1978::run(($l12 + 1280) & 0xFFFFFFFF, $l0, $l1);
if ((((namespace\__loadI328U($l12 + 1280)) !== 1))) { goto B292; }
$l16 = (namespace\__loadF64($l12 + 1312));
$l14 = (namespace\__loadF64($l12 + 1304));
$l4 = (namespace\__loadF64($l12 + 1296));
$l21 = (namespace\__loadF64($l12 + 1288));
F1895::run(($l12 + 264) & 0xFFFFFFFF, $l0, $l1, 1232080);
if (((namespace\__loadI328U($l12 + 264)))) { goto B291; }
$l18 = 13;
$l5 = 0;
$l17 = 1052020;
goto B290;
B292:
namespace\__fill($__bloodpdfEngineM, ($l12 + 1200) & 0xFFFFFFFF, 0, 40);
namespace\__storeF64($l12 + 1216, $l21);
namespace\__storeF64($l12 + 1192, $l21);
goto B289;
B291:
$l15 = (namespace\__loadI64($l12 + 288));
$l18 = (namespace\__loadI64($l12 + 280));
$l5 = (namespace\__loadI32($l12 + 276));
$l17 = (namespace\__loadI32($l12 + 272));
B290:
namespace\__storeI64($l12 + 1264, $l18);
namespace\__storeI32($l12 + 1260, $l5);
namespace\__storeI32($l12 + 1256, $l17);
namespace\__storeI64($l12 + 520, 0);
namespace\__storeI64($l12 + 528, 0);
namespace\__storeF64($l12 + 544, $l23);
namespace\__storeF64($l12 + 536, $l24);
namespace\__storeI64($l12 + 1272, $l15);
F2198::run(($l12 + 1192) & 0xFFFFFFFF, $l21, $l4, $l14, $l16, ($l12 + 520) & 0xFFFFFFFF, ($l12 + 1256) & 0xFFFFFFFF);
if ((($l15 < 1))) { goto B289; }
namespace\f64(($l12 + 1256) & 0xFFFFFFFF);
B289:
namespace\__storeF64($l12 + 1248, $l16);
namespace\__storeF64($l12 + 1240, $l14);
F1895::run(($l12 + 232) & 0xFFFFFFFF, $l0, $l1, 1232104);
if (((namespace\__loadI328U($l12 + 232)))) { goto B344; }
$l15 = 0;
$l5 = 0;
$l17 = 1088553;
$l18 = 1;
goto B343;
B344:
$l15 = (namespace\__loadI64($l12 + 256));
$l18 = (namespace\__loadI64($l12 + 248));
$l5 = (namespace\__loadI32($l12 + 244));
$l17 = (namespace\__loadI32($l12 + 240));
B343:
namespace\__storeI64($l12 + 504, $l18);
namespace\__storeI32($l12 + 500, $l5);
namespace\__storeI32($l12 + 496, $l17);
namespace\__storeI64($l12 + 512, $l15);
$l21 = (namespace\__loadF64($l0 + 264));
$l4 = (F2218::run(($l12 + 496) & 0xFFFFFFFF, $l14, $l13, 1245288, 1246176, $l21));
if ((($l15 < 1))) { goto B371; }
namespace\f64(($l12 + 496) & 0xFFFFFFFF);
B371:
F1895::run(($l12 + 200) & 0xFFFFFFFF, $l0, $l1, 1231696);
if (((namespace\__loadI328U($l12 + 200)))) { goto B378; }
$l15 = 0;
$l5 = 0;
$l17 = 1088553;
$l18 = 1;
goto B377;
B378:
$l15 = (namespace\__loadI64($l12 + 224));
$l18 = (namespace\__loadI64($l12 + 216));
$l5 = (namespace\__loadI32($l12 + 212));
$l17 = (namespace\__loadI32($l12 + 208));
B377:
namespace\__storeI64($l12 + 480, $l18);
namespace\__storeI32($l12 + 476, $l5);
namespace\__storeI32($l12 + 472, $l17);
namespace\__storeI64($l12 + 488, $l15);
$l13 = (F2218::run(($l12 + 472) & 0xFFFFFFFF, $l16, $l13, 1246560, 1245024, $l21));
if ((($l15 < 1))) { goto B403; }
namespace\f64(($l12 + 472) & 0xFFFFFFFF);
B403:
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
$t97 = namespace\__loadF64($l12 + 1232);
$t98 = namespace\__loadF64($l12 + 1200);
$t99 = namespace\__loadF64($l12 + 1216);
namespace\__storeF64($l12 + 464, -($t97 + (($l4 * $t98) + ($l13 * $t99))));
$t100 = namespace\__loadF64($l12 + 1224);
$t101 = namespace\__loadF64($l12 + 1192);
$t102 = namespace\__loadF64($l12 + 1208);
namespace\__storeF64($l12 + 456, -($t100 + (($l4 * $t101) + ($l13 * $t102))));
F1429::run(($l12 + 328) & 0xFFFFFFFF, ($l12 + 1320) & 0xFFFFFFFF, ($l12 + 424) & 0xFFFFFFFF);
F1429::run(($l12 + 1144) & 0xFFFFFFFF, ($l12 + 376) & 0xFFFFFFFF, ($l12 + 328) & 0xFFFFFFFF);
F1429::run(($l12 + 1096) & 0xFFFFFFFF, $l6, ($l12 + 1144) & 0xFFFFFFFF);
F1429::run(($l12 + 1048) & 0xFFFFFFFF, ($l12 + 1096) & 0xFFFFFFFF, ($l12 + 1192) & 0xFFFFFFFF);
$t103 = namespace\__loadI32($l6 + 474);
F1566::run(($l12 + 552) & 0xFFFFFFFF, ($l12 + 1048) & 0xFFFFFFFF, $t103);
F1979::run(($l12 + 552) & 0xFFFFFFFF, $l0, $l1, $l14, $l16, $l8, 0);
if ((((namespace\__loadI64($l12 + 848)) < 1))) { goto B433; }
namespace\f64(($l12 + 832) & 0xFFFFFFFF);
B433:
namespace\__storeI64($l12 + 836, 0);
namespace\__storeI32($l12 + 832, 1097352);
namespace\__storeI64($l12 + 844, 0);
namespace\__storeI32($l12 + 852, 0);
if ((((namespace\__loadI64($l12 + 872)) < 1))) { goto B443; }
namespace\f64(($l12 + 856) & 0xFFFFFFFF);
B443:
namespace\__storeI64($l12 + 860, 0);
namespace\__storeI32($l12 + 856, 1097352);
namespace\__storeI64($l12 + 868, 0);
namespace\__storeI32($l12 + 876, 0);
if ((((namespace\__loadI64($l12 + 896)) < 1))) { goto B453; }
namespace\f64(($l12 + 880) & 0xFFFFFFFF);
B453:
namespace\__storeI64($l12 + 884, 0);
namespace\__storeI32($l12 + 880, 1097352);
namespace\__storeI64($l12 + 892, 0);
namespace\__storeI32($l12 + 900, 0);
if (((namespace\__loadI328U($l12 + 1038)))) { goto B463; }
$l13 = (namespace\__loadF64($l12 + 968));
if ((($l13 <= (0.0)))) { goto B463; }
$t114 = namespace\__loadF64($l6 + 416);
$l13 = $l13 * $t114;
if (((((int)(($l13 < (0.999)))) === 0))) { goto B471; }
F1833::run($l11, $l13);
B471:
if (((namespace\__loadI328U($l12 + 1039)))) { goto B479; }
F2208::run(($l12 + 176) & 0xFFFFFFFF, 0.0, 0.0, $l24, $l23, ($l12 + 1096) & 0xFFFFFFFF);
F1842::run($l11, ($l12 + 176) & 0xFFFFFFFF, 0);
F2200::run($l0, $l1, ($l12 + 552) & 0xFFFFFFFF, $l14, $l16, $l7, $l8, ($l9 + 1) & 0xFFFFFFFF, $l10, $l11);
F1569::run(($l12 + 552) & 0xFFFFFFFF);
F1409::run($l11);
goto B478;
B479:
F2200::run($l0, $l1, ($l12 + 552) & 0xFFFFFFFF, $l14, $l16, $l7, $l8, ($l9 + 1) & 0xFFFFFFFF, $l10, $l11);
F1569::run(($l12 + 552) & 0xFFFFFFFF);
B478:
if (((((int)(($l13 < (0.999)))) === 0))) { goto B33; }
F1839::run($l11);
goto B33;
B463:
F1569::run(($l12 + 552) & 0xFFFFFFFF);
B33:
$__bloodpdfEngineG0 = ($l12 + 1536) & 0xFFFFFFFF;
}
}
