<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2375 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 3104) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (($l4 + 2208) & 0xFFFFFFFF) | 1;
$l6 = $l3 & 1;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = (F185::run($l2));
if ((((4095 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B38; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B38; }
F194::run(($l4 + 2232) & 0xFFFFFFFF, $l2, $l7);
namespace\f183(($l4 + 1744) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1234760);
$t3 = namespace\__loadI328U($l4 + 1752);
$l3 = (namespace\__loadI328U($l4 + 1744));
$l9 = (($l3 === 1)) ? $t3 : 2;
$l9 = ((int)((($l9 & 255) === 2))) | $l9;
if ((($l3 < 2))) { goto B50; }
namespace\f179(($l4 + 1744) & 0xFFFFFFFF);
B50:
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
if (((($l9 & 1) === 0))) { goto B57; }
namespace\f183(($l4 + 1688) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1234952);
$l3 = (namespace\__loadI328U($l4 + 1688));
$t8 = namespace\__loadI328U($l4 + 1696);
$l9 = ((int)(($l3 === 1))) & $t8;
if ((($l3 < 2))) { goto B65; }
namespace\f179(($l4 + 1688) & 0xFFFFFFFF);
B65:
if ((($l6 === $l9))) { goto B56; }
B57:
if ((((namespace\__loadI328U($l4 + 2232)) < 2))) { continue 1; }
goto B37;
B56:
namespace\f183(($l4 + 1632) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1246832);
namespace\f190(($l4 + 744) & 0xFFFFFFFF, ($l4 + 1632) & 0xFFFFFFFF, 1058451, 0, 4, 0);
$l8 = (namespace\__loadI64($l4 + 760));
$l10 = (namespace\__loadI64($l4 + 752));
$l9 = (namespace\__loadI32($l4 + 748));
$l3 = (namespace\__loadI32($l4 + 744));
if ((((namespace\__loadI328U($l4 + 1632)) < 2))) { goto B88; }
namespace\f179(($l4 + 1632) & 0xFFFFFFFF);
B88:
namespace\__storeI64($l4 + 2224, $l8);
namespace\__storeI64($l4 + 2216, $l10);
namespace\__storeI32($l4 + 2212, $l9);
namespace\__storeI32($l4 + 2208, $l3);
namespace\f183(($l4 + 1576) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1234688);
$l11 = (namespace\f196(($l4 + 1576) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l4 + 1576)) < 2))) { goto B101; }
namespace\f179(($l4 + 1576) & 0xFFFFFFFF);
B101:
$l12 = (namespace\__loadF64($l1));
$l13 = (namespace\__loadF64($l1 + 16));
namespace\f183(($l4 + 1520) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1234208);
$l14 = (namespace\f196(($l4 + 1520) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l4 + 1520)) < 2))) { goto B114; }
namespace\f179(($l4 + 1520) & 0xFFFFFFFF);
B114:
$l15 = (namespace\__loadF64($l1 + 8));
$l16 = (namespace\__loadF64($l1 + 24));
namespace\f183(($l4 + 1464) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1235168);
$l17 = (namespace\f196(($l4 + 1464) & 0xFFFFFFFF, 1.0));
if ((((namespace\__loadI328U($l4 + 1464)) < 2))) { goto B127; }
namespace\f179(($l4 + 1464) & 0xFFFFFFFF);
B127:
namespace\f183(($l4 + 1408) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1234448);
$l18 = (namespace\f196(($l4 + 1408) & 0xFFFFFFFF, 1.0));
if ((((namespace\__loadI328U($l4 + 1408)) < 2))) { goto B136; }
namespace\f179(($l4 + 1408) & 0xFFFFFFFF);
B136:
namespace\f183(($l4 + 1352) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1235600);
namespace\f190(($l4 + 720) & 0xFFFFFFFF, ($l4 + 1352) & 0xFFFFFFFF, 1088594, 0, 7, 0);
$l19 = (namespace\__loadI64($l4 + 736));
$l20 = (namespace\__loadI64($l4 + 728));
$l9 = (namespace\__loadI32($l4 + 724));
$l21 = (namespace\__loadI32($l4 + 720));
if ((((namespace\__loadI328U($l4 + 1352)) < 2))) { goto B152; }
namespace\f179(($l4 + 1352) & 0xFFFFFFFF);
B152:
namespace\__storeI64($l4 + 1344, $l19);
namespace\__storeI64($l4 + 1336, $l20);
namespace\__storeI32($l4 + 1332, $l9);
namespace\__storeI32($l4 + 1328, $l21);
F191::run(($l4 + 696) & 0xFFFFFFFF, ($l4 + 1328) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l4 + 712));
$l20 = (namespace\__loadI64($l4 + 704));
$l9 = (namespace\__loadI32($l4 + 700));
$l21 = (namespace\__loadI32($l4 + 696));
if ((((namespace\__loadI64($l4 + 1344)) < 1))) { goto B171; }
namespace\f64(($l4 + 1328) & 0xFFFFFFFF);
B171:
namespace\__storeI64($l4 + 2200, $l19);
namespace\__storeI64($l4 + 2192, $l20);
namespace\__storeI32($l4 + 2188, $l9);
namespace\__storeI32($l4 + 2184, $l21);
namespace\f183(($l4 + 1272) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1234592);
$l22 = (namespace\f196(($l4 + 1272) & 0xFFFFFFFF, 2.0));
if ((((namespace\__loadI328U($l4 + 1272)) < 2))) { goto B184; }
namespace\f179(($l4 + 1272) & 0xFFFFFFFF);
B184:
F209::run(($l4 + 672) & 0xFFFFFFFF, $l22);
$l19 = (namespace\__loadI64($l4 + 688));
namespace\__storeI64($l4 + 2176, $l19);
namespace\__storeI64($l4 + 2168, (namespace\__loadI64($l4 + 680)));
namespace\__storeI64($l4 + 2160, (namespace\__loadI64($l4 + 672)));
$l9 = (int)(($l8 < -6917529027641081856));
$l10 = namespace\__add64((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l10), -3);
if ((((2 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B202; }
$l22 = $l12 + ($l11 * $l13);
$l11 = $l15 + (((1.0) - $l14) * $l16);
$l14 = $l12 + ($l13 * $l17);
$l17 = $l15 + ($l16 * ((1.0) - $l18));
$l21 = ($l9) ? (($l4 + 2208) & 0xFFFFFFFF) : $l3;
$t54 = ($l10 & 0xFFFFFFFF);
if ($t54 === 0) { goto B214; } elseif ($t54 === 1) { goto B212; } elseif ($t54 === 2) { goto B215; } else { goto B214; }
B215:
$t55 = namespace\__loadI6432U((($l9) ? $l5 : (($l3 + 1) & 0xFFFFFFFF)));
$t56 = namespace\__loadI6432U($l21);
$l10 = ($t55 << (32 & 63)) | $t56;
if ((($l10 === 7810757299196289388))) { goto B199; }
if ((($l10 !== 8389759083152502640))) { goto B202; }
namespace\f183(($l4 + 984) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1240752);
namespace\f190(($l4 + 648) & 0xFFFFFFFF, ($l4 + 984) & 0xFFFFFFFF, 1057313, 0, 7, 0);
$l10 = (namespace\__loadI64($l4 + 664));
$l19 = (namespace\__loadI64($l4 + 656));
$l3 = (namespace\__loadI32($l4 + 652));
$l9 = (namespace\__loadI32($l4 + 648));
if ((((namespace\__loadI328U($l4 + 984)) < 2))) { goto B236; }
namespace\f179(($l4 + 984) & 0xFFFFFFFF);
B236:
namespace\__storeI64($l4 + 976, $l10);
namespace\__storeI64($l4 + 968, $l19);
namespace\__storeI32($l4 + 964, $l3);
namespace\__storeI32($l4 + 960, $l9);
F191::run(($l4 + 624) & 0xFFFFFFFF, ($l4 + 960) & 0xFFFFFFFF);
$l10 = (namespace\__loadI64($l4 + 640));
$l19 = (namespace\__loadI64($l4 + 632));
$l3 = (namespace\__loadI32($l4 + 628));
$l9 = (namespace\__loadI32($l4 + 624));
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B255; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B255:
namespace\__storeI64($l4 + 1960, $l10);
namespace\__storeI64($l4 + 1952, $l19);
namespace\__storeI32($l4 + 1948, $l3);
namespace\__storeI32($l4 + 1944, $l9);
namespace\f183(($l4 + 904) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1235648);
$l18 = (namespace\f196(($l4 + 904) & 0xFFFFFFFF, 10.0));
if ((((namespace\__loadI328U($l4 + 904)) < 2))) { goto B268; }
namespace\f179(($l4 + 904) & 0xFFFFFFFF);
B268:
F209::run(($l4 + 600) & 0xFFFFFFFF, $l18);
namespace\__storeI64($l4 + 1936, (namespace\__loadI64($l4 + 616)));
namespace\__storeI64($l4 + 1928, (namespace\__loadI64($l4 + 608)));
namespace\__storeI64($l4 + 1920, (namespace\__loadI64($l4 + 600)));
F209::run(($l4 + 576) & 0xFFFFFFFF, ($l22 + $l14) * (0.5));
namespace\__storeI64($l4 + 1912, (namespace\__loadI64($l4 + 592)));
namespace\__storeI64($l4 + 1904, (namespace\__loadI64($l4 + 584)));
namespace\__storeI64($l4 + 1896, (namespace\__loadI64($l4 + 576)));
F209::run(($l4 + 552) & 0xFFFFFFFF, ($l11 + $l17) * (0.5));
namespace\__storeI64($l4 + 1888, (namespace\__loadI64($l4 + 568)));
namespace\__storeI64($l4 + 1880, (namespace\__loadI64($l4 + 560)));
namespace\__storeI64($l4 + 1872, (namespace\__loadI64($l4 + 552)));
namespace\f183(($l4 + 848) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1234352);
$l18 = (namespace\f196(($l4 + 848) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l4 + 848)) < 2))) { goto B298; }
namespace\f179(($l4 + 848) & 0xFFFFFFFF);
B298:
namespace\__store24($l4 + 1848, 0, 12, 1091003);
namespace\f192(($l4 + 1896) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
namespace\f187(($l4 + 1848) & 0xFFFFFFFF, 1090956, 6, 850124173);
namespace\f192(($l4 + 1872) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
namespace\f187(($l4 + 1848) & 0xFFFFFFFF, 1091228, 5, 850124173);
namespace\f192(($l4 + 1920) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1936)) < 1))) { goto B313; }
namespace\f64(($l4 + 1920) & 0xFFFFFFFF);
B313:
namespace\f187(($l4 + 1848) & 0xFFFFFFFF, 1091308, 8, 850124173);
namespace\f192(($l4 + 1944) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1960)) < 1))) { goto B321; }
namespace\f64(($l4 + 1944) & 0xFFFFFFFF);
B321:
namespace\f187(($l4 + 1848) & 0xFFFFFFFF, 1091894, 1, 850124173);
namespace\f188($l0, ($l4 + 1848) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1864)) < 1))) { goto B329; }
namespace\f64(($l4 + 1848) & 0xFFFFFFFF);
B329:
if ((($l18 == (0.0)))) { goto B213; }
namespace\__store24($l4 + 1824, 0, 19, 1090624);
F209::run(($l4 + 528) & 0xFFFFFFFF, $l18);
namespace\__storeI64($l4 + 840, (namespace\__loadI64($l4 + 544)));
namespace\__storeI64($l4 + 832, (namespace\__loadI64($l4 + 536)));
namespace\__storeI64($l4 + 824, (namespace\__loadI64($l4 + 528)));
namespace\f192(($l4 + 824) & 0xFFFFFFFF, ($l4 + 1824) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 840)) < 1))) { goto B349; }
namespace\f64(($l4 + 824) & 0xFFFFFFFF);
B349:
namespace\f187(($l4 + 1824) & 0xFFFFFFFF, 1094620, 1, 850124173);
namespace\f192(($l4 + 1896) & 0xFFFFFFFF, ($l4 + 1824) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1912)) < 1))) { goto B357; }
namespace\f64(($l4 + 1896) & 0xFFFFFFFF);
B357:
namespace\f187(($l4 + 1824) & 0xFFFFFFFF, 1094620, 1, 850124173);
namespace\f192(($l4 + 1872) & 0xFFFFFFFF, ($l4 + 1824) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1888)) < 1))) { goto B365; }
namespace\f64(($l4 + 1872) & 0xFFFFFFFF);
B365:
namespace\f187(($l4 + 1824) & 0xFFFFFFFF, 1091893, 2, 850124173);
namespace\f188($l0, ($l4 + 1824) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1840)) < 1))) { goto B199; }
$l3 = ($l4 + 1824) & 0xFFFFFFFF;
goto B200;
B214:
$t104 = namespace\__loadI648U((($l9) ? $l5 : (($l3 + 1) & 0xFFFFFFFF)));
$t105 = namespace\__loadI648U($l21);
$t106 = namespace\__loadI648U((($l21 + 2) & 0xFFFFFFFF));
if (((((($t104 << (8 & 63)) | $t105) | ($t106 << (16 & 63))) !== 7892834))) { goto B202; }
namespace\f183(($l4 + 1120) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1240752);
namespace\f190(($l4 + 408) & 0xFFFFFFFF, ($l4 + 1120) & 0xFFFFFFFF, 1058378, 0, 4, 0);
$l10 = (namespace\__loadI64($l4 + 424));
$l19 = (namespace\__loadI64($l4 + 416));
$l3 = (namespace\__loadI32($l4 + 412));
$l9 = (namespace\__loadI32($l4 + 408));
if ((((namespace\__loadI328U($l4 + 1120)) < 2))) { goto B394; }
namespace\f179(($l4 + 1120) & 0xFFFFFFFF);
B394:
namespace\__storeI64($l4 + 1112, $l10);
namespace\__storeI64($l4 + 1104, $l19);
namespace\__storeI32($l4 + 1100, $l3);
namespace\__storeI32($l4 + 1096, $l9);
F191::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 1096) & 0xFFFFFFFF);
$l10 = (namespace\__loadI64($l4 + 400));
$l19 = (namespace\__loadI64($l4 + 392));
$l3 = (namespace\__loadI32($l4 + 388));
$l9 = (namespace\__loadI32($l4 + 384));
if ((((namespace\__loadI64($l4 + 1112)) < 1))) { goto B413; }
namespace\f64(($l4 + 1096) & 0xFFFFFFFF);
B413:
namespace\__storeI64($l4 + 2128, $l10);
namespace\__storeI64($l4 + 2120, $l19);
namespace\__storeI32($l4 + 2116, $l3);
namespace\__storeI32($l4 + 2112, $l9);
$l18 = $l22;
if ((($l22 < $l14))) { goto B424; }
$l18 = $l22;
if ((($l14 != $l14))) { goto B424; }
$l18 = $l14;
if ((($l22 != $l14))) { goto B424; }
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l22))[1]))))[1];
B424:
F209::run(($l4 + 360) & 0xFFFFFFFF, $l18);
namespace\__storeI64($l4 + 2104, (namespace\__loadI64($l4 + 376)));
namespace\__storeI64($l4 + 2096, (namespace\__loadI64($l4 + 368)));
namespace\__storeI64($l4 + 2088, (namespace\__loadI64($l4 + 360)));
$l18 = $l11;
if ((($l11 < $l17))) { goto B443; }
$l18 = $l11;
if ((($l17 != $l17))) { goto B443; }
$l18 = $l17;
if ((($l11 != $l17))) { goto B443; }
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) | (\unpack('q', \pack('e', $l11))[1]))))[1];
B443:
F209::run(($l4 + 336) & 0xFFFFFFFF, $l18);
namespace\__storeI64($l4 + 2080, (namespace\__loadI64($l4 + 352)));
namespace\__storeI64($l4 + 2072, (namespace\__loadI64($l4 + 344)));
namespace\__storeI64($l4 + 2064, (namespace\__loadI64($l4 + 336)));
F209::run(($l4 + 312) & 0xFFFFFFFF, \abs(($l14 - $l22)));
namespace\__storeI64($l4 + 2056, (namespace\__loadI64($l4 + 328)));
namespace\__storeI64($l4 + 2048, (namespace\__loadI64($l4 + 320)));
namespace\__storeI64($l4 + 2040, (namespace\__loadI64($l4 + 312)));
F209::run(($l4 + 288) & 0xFFFFFFFF, \abs(($l17 - $l11)));
namespace\__storeI64($l4 + 2032, (namespace\__loadI64($l4 + 304)));
namespace\__storeI64($l4 + 2024, (namespace\__loadI64($l4 + 296)));
namespace\__storeI64($l4 + 2016, (namespace\__loadI64($l4 + 288)));
namespace\f183(($l4 + 1040) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1246640);
$l18 = (namespace\f196(($l4 + 1040) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l4 + 1040)) < 2))) { goto B478; }
namespace\f179(($l4 + 1040) & 0xFFFFFFFF);
B478:
F209::run(($l4 + 264) & 0xFFFFFFFF, $l18);
namespace\__store24($l4 + 1968, 0, 9, 1091067);
namespace\__storeI64($l4 + 2008, (namespace\__loadI64($l4 + 280)));
namespace\__storeI64($l4 + 2000, (namespace\__loadI64($l4 + 272)));
namespace\__storeI64($l4 + 1992, (namespace\__loadI64($l4 + 264)));
namespace\f192(($l4 + 2088) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2104)) < 1))) { goto B496; }
namespace\f64(($l4 + 2088) & 0xFFFFFFFF);
B496:
namespace\f187(($l4 + 1968) & 0xFFFFFFFF, 1090983, 5, 850124173);
namespace\f192(($l4 + 2064) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2080)) < 1))) { goto B504; }
namespace\f64(($l4 + 2064) & 0xFFFFFFFF);
B504:
namespace\f187(($l4 + 1968) & 0xFFFFFFFF, 1091406, 9, 850124173);
namespace\f192(($l4 + 2040) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2056)) < 1))) { goto B512; }
namespace\f64(($l4 + 2040) & 0xFFFFFFFF);
B512:
namespace\f187(($l4 + 1968) & 0xFFFFFFFF, 1091093, 10, 850124173);
namespace\f192(($l4 + 2016) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2032)) < 1))) { goto B520; }
namespace\f64(($l4 + 2016) & 0xFFFFFFFF);
B520:
namespace\f187(($l4 + 1968) & 0xFFFFFFFF, 1090989, 6, 850124173);
namespace\f192(($l4 + 1992) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2008)) < 1))) { goto B528; }
namespace\f64(($l4 + 1992) & 0xFFFFFFFF);
B528:
namespace\f187(($l4 + 1968) & 0xFFFFFFFF, 1091308, 8, 850124173);
namespace\f192(($l4 + 2112) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2128)) < 1))) { goto B536; }
namespace\f64(($l4 + 2112) & 0xFFFFFFFF);
B536:
namespace\f187(($l4 + 1968) & 0xFFFFFFFF, 1091894, 1, 850124173);
namespace\f188($l0, ($l4 + 1968) & 0xFFFFFFFF);
$l3 = 1;
if ((((namespace\__loadI64($l4 + 1984)) < 1))) { goto B198; }
namespace\f64(($l4 + 1968) & 0xFFFFFFFF);
goto B198;
B213:
if ((((namespace\__loadI64($l4 + 1888)) < 1))) { goto B551; }
namespace\f64(($l4 + 1872) & 0xFFFFFFFF);
B551:
if ((((namespace\__loadI64($l4 + 1912)) < 1))) { goto B199; }
$l3 = ($l4 + 1896) & 0xFFFFFFFF;
goto B200;
B212:
if ((((namespace\__loadI32($l21)) === 1701734764))) { goto B201; }
B202:
if ((($l19 < 1))) { goto B567; }
namespace\f64(($l4 + 2160) & 0xFFFFFFFF);
B567:
if ((((namespace\__loadI64($l4 + 2200)) < 1))) { goto B572; }
namespace\f64(($l4 + 2184) & 0xFFFFFFFF);
B572:
if ((($l8 < 1))) { goto B578; }
namespace\f64(($l4 + 2208) & 0xFFFFFFFF);
B578:
if ((((namespace\__loadI328U($l4 + 2232)) < 2))) { continue 1; }
goto B37;
B201:
namespace\__store24($l4 + 2136, 0, 10, 1091645);
F209::run(($l4 + 504) & 0xFFFFFFFF, $l22);
namespace\__storeI64($l4 + 1264, (namespace\__loadI64($l4 + 520)));
namespace\__storeI64($l4 + 1256, (namespace\__loadI64($l4 + 512)));
namespace\__storeI64($l4 + 1248, (namespace\__loadI64($l4 + 504)));
namespace\f192(($l4 + 1248) & 0xFFFFFFFF, ($l4 + 2136) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1264)) < 1))) { goto B600; }
namespace\f64(($l4 + 1248) & 0xFFFFFFFF);
B600:
namespace\f187(($l4 + 2136) & 0xFFFFFFFF, 1091638, 6, 850124173);
F209::run(($l4 + 480) & 0xFFFFFFFF, $l11);
namespace\__storeI64($l4 + 1240, (namespace\__loadI64($l4 + 496)));
namespace\__storeI64($l4 + 1232, (namespace\__loadI64($l4 + 488)));
namespace\__storeI64($l4 + 1224, (namespace\__loadI64($l4 + 480)));
namespace\f192(($l4 + 1224) & 0xFFFFFFFF, ($l4 + 2136) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1240)) < 1))) { goto B615; }
namespace\f64(($l4 + 1224) & 0xFFFFFFFF);
B615:
namespace\f187(($l4 + 2136) & 0xFFFFFFFF, 1091631, 6, 850124173);
F209::run(($l4 + 456) & 0xFFFFFFFF, $l14);
namespace\__storeI64($l4 + 1216, (namespace\__loadI64($l4 + 472)));
namespace\__storeI64($l4 + 1208, (namespace\__loadI64($l4 + 464)));
namespace\__storeI64($l4 + 1200, (namespace\__loadI64($l4 + 456)));
namespace\f192(($l4 + 1200) & 0xFFFFFFFF, ($l4 + 2136) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1216)) < 1))) { goto B630; }
namespace\f64(($l4 + 1200) & 0xFFFFFFFF);
B630:
namespace\f187(($l4 + 2136) & 0xFFFFFFFF, 1091624, 6, 850124173);
F209::run(($l4 + 432) & 0xFFFFFFFF, $l17);
namespace\__storeI64($l4 + 1192, (namespace\__loadI64($l4 + 448)));
namespace\__storeI64($l4 + 1184, (namespace\__loadI64($l4 + 440)));
namespace\__storeI64($l4 + 1176, (namespace\__loadI64($l4 + 432)));
namespace\f192(($l4 + 1176) & 0xFFFFFFFF, ($l4 + 2136) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1192)) < 1))) { goto B645; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
B645:
namespace\f187(($l4 + 2136) & 0xFFFFFFFF, 1091894, 1, 850124173);
namespace\f188($l0, ($l4 + 2136) & 0xFFFFFFFF);
$l3 = 1;
if ((((namespace\__loadI64($l4 + 2152)) < 1))) { goto B198; }
namespace\f64(($l4 + 2136) & 0xFFFFFFFF);
goto B198;
B200:
namespace\f64($l3);
B199:
$l3 = (int)(((namespace\f21($l21, 1055952, 5)) !== 0));
B198:
if ((($l8 < 1))) { goto B665; }
namespace\f64(($l4 + 2208) & 0xFFFFFFFF);
B665:
if ((($l3 === 0))) { goto B671; }
namespace\__store24($l4 + 1800, 0, 9, 1091494);
namespace\f192(($l4 + 2184) & 0xFFFFFFFF, ($l4 + 1800) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2200)) < 1))) { goto B679; }
namespace\f64(($l4 + 2184) & 0xFFFFFFFF);
B679:
namespace\f187(($l4 + 1800) & 0xFFFFFFFF, 1091317, 16, 850124173);
namespace\f192(($l4 + 2160) & 0xFFFFFFFF, ($l4 + 1800) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2176)) < 1))) { goto B687; }
namespace\f64(($l4 + 2160) & 0xFFFFFFFF);
B687:
namespace\f187(($l4 + 1800) & 0xFFFFFFFF, 1091894, 1, 850124173);
namespace\f188($l0, ($l4 + 1800) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1816)) < 1))) { goto B695; }
namespace\f64(($l4 + 1800) & 0xFFFFFFFF);
B695:
F525::run($l0, ($l4 + 2232) & 0xFFFFFFFF);
namespace\f188($l0, 1245536);
goto B670;
B671:
if ((((namespace\__loadI64($l4 + 2176)) < 1))) { goto B705; }
namespace\f64(($l4 + 2160) & 0xFFFFFFFF);
B705:
if ((((namespace\__loadI64($l4 + 2200)) < 1))) { goto B670; }
namespace\f64(($l4 + 2184) & 0xFFFFFFFF);
B670:
namespace\f183(($l4 + 3024) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 1247000);
if ((((namespace\__loadI328U($l4 + 2232)) < 2))) { goto B717; }
namespace\f179(($l4 + 2232) & 0xFFFFFFFF);
B717:
namespace\__copy($__bloodpdfEngineM, ($l4 + 768) & 0xFFFFFFFF, ($l4 + 3024) & 0xFFFFFFFF, 56);
namespace\f183(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1234424);
namespace\f190(($l4 + 240) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF, 1098060, 0, 0, 0);
$l8 = (namespace\__loadI64($l4 + 256));
namespace\__storeI64($l4 + 3096, $l8);
$l10 = (namespace\__loadI64($l4 + 248));
namespace\__storeI64($l4 + 3088, $l10);
namespace\__storeI64($l4 + 3080, (namespace\__loadI64($l4 + 240)));
if ((((namespace\__loadI328U($l4 + 2824)) < 2))) { goto B734; }
namespace\f179(($l4 + 2824) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l4 + 3096));
$l10 = (namespace\__loadI64($l4 + 3088));
B734:
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l10) !== 0))) { goto B746; }
if ((($l8 < 1))) { goto B744; }
goto B745;
B746:
namespace\f183(($l4 + 2768) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1246544);
$l18 = (namespace\f196(($l4 + 2768) & 0xFFFFFFFF, 12.0));
if ((((namespace\__loadI328U($l4 + 2768)) < 2))) { goto B756; }
namespace\f179(($l4 + 2768) & 0xFFFFFFFF);
B756:
namespace\f183(($l4 + 2712) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1246232);
$l23 = (namespace\f196(($l4 + 2712) & 0xFFFFFFFF, 0.5));
if ((((namespace\__loadI328U($l4 + 2712)) < 2))) { goto B765; }
namespace\f179(($l4 + 2712) & 0xFFFFFFFF);
B765:
namespace\f183(($l4 + 3024) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1245848);
$l24 = (F2382::run(($l4 + 3024) & 0xFFFFFFFF, 1245992));
$l25 = (F2382::run(($l4 + 3024) & 0xFFFFFFFF, 1247264));
F684::run(($l4 + 3000) & 0xFFFFFFFF, ($l4 + 3080) & 0xFFFFFFFF, 1235504);
$l10 = 0;
$l20 = (namespace\__loadI64($l4 + 3016));
$l26 = (namespace\__loadI64($l4 + 3008));
$l8 = $l26;
$l9 = (namespace\__loadI32($l4 + 3000));
$l3 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B786; }
$l19 = (F226::run($l3));
$l10 = ((($l10 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN))) ? $l19 : $l10;
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
B786:
namespace\f325($l9, $l26, $l20);
$l8 = (namespace\__loadI64($l4 + 3096));
$t230 = namespace\__loadI64($l4 + 3088);
$l3 = (int)(($l8 < -6917529027641081856));
$l8 = ($l3) ? (((($l8 >> 56) & 255)) & 31) : $t230;
if (((((int)(($l8 === 0))) === 0))) { goto B801; }
$l3 = 0;
$l8 = 1;
goto B800;
B801:
$t232 = namespace\__loadI32($l4 + 3080);
$t233 = F2383::run(($l3) ? (($l4 + 3080) & 0xFFFFFFFF) : $t232, $l8, 10);
$l8 = (\is_int($v64 = $t233 + 1) ? $v64 : namespace\__add64($t233, 1));
$l3 = (int)(($l8 === 0));
B800:
if (($l3 & 1)) { goto B818; }
$l27 = ($l18 * (0.6)) * (namespace\__u64tof($l10));
$t235 = F2382::run(($l4 + 3024) & 0xFFFFFFFF, 1246880);
$l28 = ($l24 + $l27) + $t235;
$l29 = ($l18 * (1.2)) * (namespace\__u64tof($l8));
$l30 = $l25 + $l29;
$l31 = (F2382::run(($l4 + 3024) & 0xFFFFFFFF, 1245728));
if ((((namespace\__loadI328U($l4 + 3024)) < 2))) { goto B828; }
namespace\f179(($l4 + 3024) & 0xFFFFFFFF);
B828:
$l32 = ($l22 + (($l14 - $l22) * $l23)) + ($l28 * (-0.5));
$l22 = $l30 + $l31;
$l14 = 0.0;
$l13 = $l13 - $l28;
if (((((int)(($l13 >= (0.0)))) === 0))) { goto B837; }
$l14 = $l13;
if ((($l13 != (0.0)))) { goto B837; }
$l14 = 0.0;
B837:
$l11 = ($l11 + (($l17 - $l11) * $l23)) + ($l22 * (-0.5));
$l13 = (F237::run($l32, $l12, $l12 + $l14));
$l12 = $l16 - $l22;
if (((((int)(($l12 >= (0.0)))) === 0))) { goto B850; }
if ((($l12 != (0.0)))) { goto B849; }
B850:
$l12 = 0.0;
B849:
$l12 = (F237::run($l11, $l15, $l15 + $l12));
namespace\f183(($l4 + 2656) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1235312);
namespace\f190(($l4 + 216) & 0xFFFFFFFF, ($l4 + 2656) & 0xFFFFFFFF, 1088632, 0, 7, 0);
namespace\__storeI64($l4 + 2648, (namespace\__loadI64($l4 + 232)));
namespace\__storeI64($l4 + 2640, (namespace\__loadI64($l4 + 224)));
namespace\__storeI64($l4 + 2632, (namespace\__loadI64($l4 + 216)));
if ((((namespace\__loadI328U($l4 + 2656)) < 2))) { goto B869; }
namespace\f179(($l4 + 2656) & 0xFFFFFFFF);
B869:
F191::run(($l4 + 192) & 0xFFFFFFFF, ($l4 + 2632) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l4 + 208));
namespace\__storeI64($l4 + 2992, $l8);
namespace\__storeI64($l4 + 2984, (namespace\__loadI64($l4 + 200)));
namespace\__storeI64($l4 + 2976, (namespace\__loadI64($l4 + 192)));
if ((((namespace\__loadI64($l4 + 2648)) < 1))) { goto B883; }
namespace\f64(($l4 + 2632) & 0xFFFFFFFF);
B883:
namespace\f183(($l4 + 2576) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1234928);
namespace\f190(($l4 + 168) & 0xFFFFFFFF, ($l4 + 2576) & 0xFFFFFFFF, 1058378, 0, 4, 0);
$l10 = (namespace\__loadI64($l4 + 184));
namespace\__storeI64($l4 + 2568, $l10);
namespace\__storeI64($l4 + 2560, (namespace\__loadI64($l4 + 176)));
namespace\__storeI64($l4 + 2552, (namespace\__loadI64($l4 + 168)));
if ((((namespace\__loadI328U($l4 + 2576)) < 2))) { goto B898; }
namespace\f179(($l4 + 2576) & 0xFFFFFFFF);
B898:
F191::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 2552) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l4 + 160));
namespace\__storeI64($l4 + 2968, $l19);
namespace\__storeI64($l4 + 2960, (namespace\__loadI64($l4 + 152)));
namespace\__storeI64($l4 + 2952, (namespace\__loadI64($l4 + 144)));
if ((($l10 < 1))) { goto B912; }
namespace\f64(($l4 + 2552) & 0xFFFFFFFF);
B912:
namespace\f183(($l4 + 2496) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1234568);
$l15 = (namespace\f196(($l4 + 2496) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l4 + 2496)) < 2))) { goto B920; }
namespace\f179(($l4 + 2496) & 0xFFFFFFFF);
B920:
F209::run(($l4 + 120) & 0xFFFFFFFF, $l15);
$l10 = (namespace\__loadI64($l4 + 136));
namespace\__storeI64($l4 + 2944, $l10);
namespace\__storeI64($l4 + 2936, (namespace\__loadI64($l4 + 128)));
namespace\__storeI64($l4 + 2928, (namespace\__loadI64($l4 + 120)));
namespace\f183(($l4 + 2440) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1246640);
$l15 = (namespace\f196(($l4 + 2440) & 0xFFFFFFFF, 3.0));
if ((((namespace\__loadI328U($l4 + 2440)) < 2))) { goto B937; }
namespace\f179(($l4 + 2440) & 0xFFFFFFFF);
B937:
F209::run(($l4 + 96) & 0xFFFFFFFF, $l15);
namespace\__store24($l4 + 2880, 0, 9, 1091067);
$l20 = (namespace\__loadI64($l4 + 112));
namespace\__storeI64($l4 + 2920, $l20);
namespace\__storeI64($l4 + 2912, (namespace\__loadI64($l4 + 104)));
namespace\__storeI64($l4 + 2904, (namespace\__loadI64($l4 + 96)));
F209::run(($l4 + 72) & 0xFFFFFFFF, $l13);
$l26 = (namespace\__loadI64($l4 + 88));
namespace\__storeI64($l4 + 2432, $l26);
namespace\__storeI64($l4 + 2424, (namespace\__loadI64($l4 + 80)));
namespace\__storeI64($l4 + 2416, (namespace\__loadI64($l4 + 72)));
namespace\f192(($l4 + 2416) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
if ((($l26 < 1))) { goto B964; }
namespace\f64(($l4 + 2416) & 0xFFFFFFFF);
B964:
namespace\f187(($l4 + 2880) & 0xFFFFFFFF, 1090983, 5, 2401986447);
F209::run(($l4 + 48) & 0xFFFFFFFF, $l12);
$l26 = (namespace\__loadI64($l4 + 64));
namespace\__storeI64($l4 + 2408, $l26);
namespace\__storeI64($l4 + 2400, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l4 + 2392, (namespace\__loadI64($l4 + 48)));
namespace\f192(($l4 + 2392) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
if ((($l26 < 1))) { goto B979; }
namespace\f64(($l4 + 2392) & 0xFFFFFFFF);
B979:
namespace\f187(($l4 + 2880) & 0xFFFFFFFF, 1091406, 9, 2401986447);
F209::run(($l4 + 24) & 0xFFFFFFFF, $l28);
$l26 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 2384, $l26);
namespace\__storeI64($l4 + 2376, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l4 + 2368, (namespace\__loadI64($l4 + 24)));
namespace\f192(($l4 + 2368) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
if ((($l26 < 1))) { goto B994; }
namespace\f64(($l4 + 2368) & 0xFFFFFFFF);
B994:
namespace\f187(($l4 + 2880) & 0xFFFFFFFF, 1091093, 10, 2401986447);
F209::run($l4, $l22);
$l26 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 2360, $l26);
namespace\__storeI64($l4 + 2352, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l4 + 2344, (namespace\__loadI64($l4)));
namespace\f192(($l4 + 2344) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
if ((($l26 < 1))) { goto B1009; }
namespace\f64(($l4 + 2344) & 0xFFFFFFFF);
B1009:
namespace\f187(($l4 + 2880) & 0xFFFFFFFF, 1090989, 6, 2401986447);
namespace\f192(($l4 + 2904) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
if ((($l20 < 1))) { goto B1016; }
namespace\f64(($l4 + 2904) & 0xFFFFFFFF);
B1016:
namespace\f187(($l4 + 2880) & 0xFFFFFFFF, 1091308, 8, 2401986447);
namespace\f192(($l4 + 2976) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B1023; }
namespace\f64(($l4 + 2976) & 0xFFFFFFFF);
B1023:
namespace\f187(($l4 + 2880) & 0xFFFFFFFF, 1091493, 10, 2401986447);
namespace\f192(($l4 + 2952) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
if ((($l19 < 1))) { goto B1030; }
namespace\f64(($l4 + 2952) & 0xFFFFFFFF);
B1030:
namespace\f187(($l4 + 2880) & 0xFFFFFFFF, 1091317, 16, 2401986447);
namespace\f192(($l4 + 2928) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF);
if ((($l10 < 1))) { goto B1037; }
namespace\f64(($l4 + 2928) & 0xFFFFFFFF);
B1037:
namespace\f187(($l4 + 2880) & 0xFFFFFFFF, 1068769, 3, 2401986447);
namespace\f188($l0, ($l4 + 2880) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2896)) < 1))) { goto B1044; }
namespace\f64(($l4 + 2880) & 0xFFFFFFFF);
B1044:
namespace\__storeI328($l4 + 2288, 0);
F205::run($l0, ($l4 + 3080) & 0xFFFFFFFF, ($l27 * (0.5)) + ($l24 + $l13), ($l29 * (0.5)) + ($l25 + $l12), 1247864, ($l4 + 768) & 0xFFFFFFFF, ($l4 + 2288) & 0xFFFFFFFF, $l18, 1235672);
if ((((namespace\__loadI64($l4 + 3096)) > 0))) { goto B745; }
goto B744;
B818:
namespace\f45(1200993223, 65);
namespace\__trap();
B745:
namespace\f64(($l4 + 3080) & 0xFFFFFFFF);
B744:
if ((((namespace\__loadI328U($l4 + 768)) < 2))) { goto B1062; }
namespace\f179(($l4 + 768) & 0xFFFFFFFF);
B1062:
if (((((namespace\__loadI64($l0 + 8)) ^ \PHP_INT_MIN) < (16777217 ^ \PHP_INT_MIN)))) { continue 1; }
B38:
$__bloodpdfEngineG0 = ($l4 + 3104) & 0xFFFFFFFF;
return;
B37:
namespace\f179(($l4 + 2232) & 0xFFFFFFFF);
continue 1;
}
}
}
