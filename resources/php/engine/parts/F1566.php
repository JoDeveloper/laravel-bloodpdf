<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1566 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l15 = ($__bloodpdfEngineG0 - 2224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l15;
namespace\__zero24($l15 + 1152);
namespace\__storeI64($l15 + 1128, 0);
namespace\__storeI64($l15 + 1136, 0);
namespace\__storeI64($l15 + 1144, 0);
$l16 = (namespace\__loadF64($l2 + 16));
if ((($l16 <= (1.0E-9)))) { goto B38; }
$l17 = (namespace\__loadF64($l2 + 24));
if ((($l17 <= (1.0E-9)))) { goto B38; }
if ((($l11 > 15))) { goto B47; }
$t5 = namespace\__loadI64($l6 + 312);
if ((((3 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B47; }
$l18 = ($l6 + 304) & 0xFFFFFFFF;
$l19 = 0;
namespace\f75(($l15 + 320) & 0xFFFFFFFF, 0, 0, 0, 4, 1205552715);
$l20 = (namespace\__loadI64($l15 + 328));
$l21 = (namespace\__loadI32($l15 + 320));
namespace\__storeI32($l21, $l1);
namespace\__storeI64($l15 + 2208, 1);
namespace\__storeI32($l15 + 2204, 0);
namespace\__storeI64($l15 + 2216, $l20);
namespace\__storeI32($l15 + 2200, $l21);
$l22 = ($l15 + 2176) & 0xFFFFFFFF;
$l23 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === 8))) { goto B68; }
F1921::run(($l15 + 2168) & 0xFFFFFFFF, $l0, $l23);
if ((((namespace\__loadI328U($l15 + 2168)) === 0))) { goto B68; }
$l24 = (namespace\__loadI64($l15 + 2192));
$l20 = (F1562::run($l0, $l6, 4, $l22));
if ((($l24 < 1))) { goto B81; }
namespace\f64($l22);
B81:
if (((($l20 & 255) !== 1))) { goto B68; }
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
$l23 = (((($l20 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l20 = -1;
$l24 = (namespace\__loadI64($l15 + 2208));
$l25 = (namespace\__loadI32($l15 + 2200));
$l21 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
if ((($l24 === $l20))) { goto B96; }
$l26 = (namespace\__loadI32($l21));
$l21 = ($l21 + 4) & 0xFFFFFFFF;
if ((($l26 !== $l23))) { continue 1; }
goto B67;
}
B96:
namespace\__storeI32((namespace\f74(($l15 + 2200) & 0xFFFFFFFF, 4, 1205552715)), $l23);
continue 1;
}
B68:
$l25 = (namespace\__loadI32($l15 + 2200));
$l24 = (namespace\__loadI64($l15 + 2208));
B67:
namespace\__storeI328($l15 + 2128, 0);
$l22 = (($l24 === 0)) ? 1299072 : $l25;
$l20 = 0;
$l26 = 4294967295;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = ($l25 + (((($l20 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l20))) { goto B130; }
$l23 = (namespace\__loadI32($l21));
if (((namespace\__loadI328U($l15 + 2128)))) { goto B137; }
F1982::run(($l15 + 2128) & 0xFFFFFFFF, $l0, $l23);
B137:
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l21 = ($l21 + 4) & 0xFFFFFFFF;
if ((($l26 !== 4294967295))) { continue 1; }
break;
}
$l21 = 4294967295;
$l19 = (namespace\__loadI64($l0 + 152));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B150; }
$l21 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 144)) + ((($l23 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B150:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l26 = 4294967295;
if ((($l21 === 4294967295))) { continue 2; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B126; }
$l21 = ((namespace\__loadI32($l0 + 144)) + ((($l21 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l21 + 26) & 0xFFFFFFFF))) !== 1))) { goto B166; }
$l26 = $l23;
continue 2;
B166:
$l21 = (namespace\__loadI32((($l21 + 8) & 0xFFFFFFFF)));
continue 1;
}
B130:
break;
}
if ((($l26 !== 4294967295))) { goto B182; }
if ((((namespace\__loadI64($l15 + 2216)) === 0))) { goto B185; }
namespace\f85($l25);
B185:
$l21 = 1;
if ((((namespace\__loadI64($l4 + 16)) === 0))) { goto B37; }
namespace\f85((namespace\__loadI6432U($l4)));
goto B37;
B182:
$l27 = (namespace\__loadI64($l6 + 312));
$l20 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l21 = (namespace\__loadI32($l6 + 304));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
if ((($l20 === 0))) { goto B204; }
$l23 = (namespace\__loadI32($l21));
$l21 = ($l21 + 4) & 0xFFFFFFFF;
if ((($l23 !== $l26))) { continue 1; }
break;
}
if ((((namespace\__loadI64($l15 + 2216)) === 0))) { goto B217; }
namespace\f85($l25);
B217:
$l21 = 1;
if ((((namespace\__loadI64($l4 + 16)) === 0))) { goto B37; }
namespace\f85((namespace\__loadI6432U($l4)));
goto B37;
B204:
F2224::run(($l15 + 296) & 0xFFFFFFFF, $l0, $l22, $l24, 1232080);
namespace\__storeI64($l15 + 1312, (namespace\__loadI64($l15 + 312)));
namespace\__storeI64($l15 + 1304, (namespace\__loadI64($l15 + 304)));
namespace\__storeI64($l15 + 1296, (namespace\__loadI64($l15 + 296)));
namespace\f65(($l15 + 272) & 0xFFFFFFFF, ($l15 + 1296) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l15 + 288));
namespace\__storeI64($l15 + 1288, $l19);
namespace\__storeI64($l15 + 1280, (namespace\__loadI64($l15 + 280)));
namespace\__storeI64($l15 + 1272, (namespace\__loadI64($l15 + 272)));
if ((((namespace\__loadI64($l15 + 1312)) < 1))) { goto B246; }
namespace\f64(($l15 + 1296) & 0xFFFFFFFF);
B246:
F1742::run(($l15 + 248) & 0xFFFFFFFF, ($l15 + 1272) & 0xFFFFFFFF);
$l21 = 0;
namespace\__storeI32($l15 + 908, 0);
$l20 = (namespace\__loadI64($l15 + 264));
namespace\__storeI64($l15 + 920, $l20);
$l28 = (namespace\__loadI64($l15 + 256));
namespace\__storeI64($l15 + 912, $l28);
$l23 = (namespace\__loadI32($l15 + 248));
namespace\__storeI32($l15 + 904, $l23);
if ((($l19 < 1))) { goto B264; }
namespace\f64(($l15 + 1272) & 0xFFFFFFFF);
B264:
$l29 = (int)(($l20 < -6917529027641081856));
if ((((($l29) ? (((($l20 >> 56) & 255)) & 31) : $l28) !== 14))) { goto B269; }
$l21 = (int)(((namespace\f21(($l29) ? (($l15 + 904) & 0xFFFFFFFF) : $l23, 1057946, 14)) === 0));
B269:
if ((($l20 < 1))) { goto B276; }
namespace\f64(($l15 + 904) & 0xFFFFFFFF);
B276:
$l30 = (namespace\__loadF64($l0 + 264));
$l31 = (namespace\__loadF64($l5 + 440));
F2224::run(($l15 + 224) & 0xFFFFFFFF, $l0, $l22, $l24, 1244304);
namespace\__storeI64($l15 + 1264, (namespace\__loadI64($l15 + 240)));
namespace\__storeI64($l15 + 1256, (namespace\__loadI64($l15 + 232)));
namespace\__storeI64($l15 + 1248, (namespace\__loadI64($l15 + 224)));
$t75 = namespace\__loadF64($l2);
$l32 = (F2225::run(($l15 + 1248) & 0xFFFFFFFF, $l21, $l8, $t75, $l16, $l31, $l30));
if ((((namespace\__loadI64($l15 + 1264)) < 1))) { goto B295; }
namespace\f64(($l15 + 1248) & 0xFFFFFFFF);
B295:
F2224::run(($l15 + 200) & 0xFFFFFFFF, $l0, $l22, $l24, 1244376);
namespace\__storeI64($l15 + 1240, (namespace\__loadI64($l15 + 216)));
namespace\__storeI64($l15 + 1232, (namespace\__loadI64($l15 + 208)));
namespace\__storeI64($l15 + 1224, (namespace\__loadI64($l15 + 200)));
$t82 = namespace\__loadF64($l2 + 8);
$l33 = (F2225::run(($l15 + 1224) & 0xFFFFFFFF, $l21, $l9, $t82, $l17, $l31, $l30));
if ((((namespace\__loadI64($l15 + 1240)) < 1))) { goto B311; }
namespace\f64(($l15 + 1224) & 0xFFFFFFFF);
B311:
F2224::run(($l15 + 176) & 0xFFFFFFFF, $l0, $l22, $l24, 1247376);
namespace\__storeI64($l15 + 1216, (namespace\__loadI64($l15 + 192)));
namespace\__storeI64($l15 + 1208, (namespace\__loadI64($l15 + 184)));
namespace\__storeI64($l15 + 1200, (namespace\__loadI64($l15 + 176)));
$l8 = (F2225::run(($l15 + 1200) & 0xFFFFFFFF, $l21, $l8, 0.0, $l16, $l31, $l30));
if ((((namespace\__loadI64($l15 + 1216)) < 1))) { goto B326; }
namespace\f64(($l15 + 1200) & 0xFFFFFFFF);
B326:
F2224::run(($l15 + 152) & 0xFFFFFFFF, $l0, $l22, $l24, 1240696);
namespace\__storeI64($l15 + 1192, (namespace\__loadI64($l15 + 168)));
namespace\__storeI64($l15 + 1184, (namespace\__loadI64($l15 + 160)));
namespace\__storeI64($l15 + 1176, (namespace\__loadI64($l15 + 152)));
$l9 = (F2225::run(($l15 + 1176) & 0xFFFFFFFF, $l21, $l9, 0.0, $l17, $l31, $l30));
if ((((namespace\__loadI64($l15 + 1192)) < 1))) { goto B341; }
namespace\f64(($l15 + 1176) & 0xFFFFFFFF);
B341:
if ((($l8 <= (1.0E-6)))) { goto B349; }
if ((($l9 <= (1.0E-6)))) { goto B349; }
F2224::run(($l15 + 128) & 0xFFFFFFFF, $l0, $l22, $l24, 1232032);
$l20 = (namespace\__loadI64($l15 + 144));
namespace\__storeI64($l15 + 2120, $l20);
$l19 = (namespace\__loadI64($l15 + 136));
namespace\__storeI64($l15 + 2112, $l19);
namespace\__storeI64($l15 + 2104, (namespace\__loadI64($l15 + 128)));
$l28 = ((($l20 >> 56) & 255)) & 31;
if (((((($l20 < -6917529027641081856)) ? $l28 : $l19) === 0))) { goto B348; }
F1891::run(($l15 + 2056) & 0xFFFFFFFF, ($l15 + 2104) & 0xFFFFFFFF);
$l20 = (namespace\__loadI64($l15 + 2120));
$l28 = ((($l20 >> 56) & 255)) & 31;
$l19 = (namespace\__loadI64($l15 + 2112));
goto B347;
B349:
if ((((namespace\__loadI64($l15 + 2216)) === 0))) { goto B374; }
namespace\f85($l25);
B374:
$l21 = 1;
if ((((namespace\__loadI64($l4 + 16)) === 0))) { goto B37; }
namespace\f85((namespace\__loadI6432U($l4)));
goto B37;
B348:
namespace\__fill($__bloodpdfEngineM, ($l15 + 2064) & 0xFFFFFFFF, 0, 40);
namespace\__storeI64($l15 + 2080, 4607182418800017408);
namespace\__storeI64($l15 + 2056, 4607182418800017408);
B347:
namespace\__storeI64($l15 + 2048, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l15 + 2040, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l15 + 2032, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l15 + 2024, (namespace\__loadI64($l3)));
$l19 = (($l20 < -6917529027641081856)) ? $l28 : $l19;
if ((($l20 < 1))) { goto B401; }
namespace\f64(($l15 + 2104) & 0xFFFFFFFF);
B401:
$l28 = 0;
if ((($l19 === 0))) { goto B408; }
F906::run(($l15 + 336) & 0xFFFFFFFF, ($l15 + 2056) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l15 + 336)) !== 1))) { goto B408; }
namespace\__copy($__bloodpdfEngineM, ($l15 + 1976) & 0xFFFFFFFF, ($l15 + 344) & 0xFFFFFFFF, 48);
$t119 = namespace\__loadF64($l3);
$t120 = namespace\__loadF64($l3 + 8);
$t121 = namespace\__loadF64($l3 + 16);
$t122 = namespace\__loadF64($l3 + 24);
F1561::run(($l15 + 1152) & 0xFFFFFFFF, $t119, $t120, $t121, $t122, 0.0, 0.0);
$l21 = (namespace\__loadI32($l15 + 1152));
$l20 = (namespace\__loadI64($l15 + 1160));
F1565::run(($l15 + 1128) & 0xFFFFFFFF, (($l20 === 0)) ? 1299072 : $l21, $l20, ($l15 + 1976) & 0xFFFFFFFF);
$l2 = (namespace\__loadI32($l15 + 1128));
$l20 = (namespace\__loadI64($l15 + 1136));
F1919::run(($l15 + 2024) & 0xFFFFFFFF, (($l20 === 0)) ? 1299072 : $l2, $l20);
$l34 = $l21;
$l28 = $l2;
goto B407;
B408:
$l34 = 0;
B407:
$l30 = (namespace\__loadF64($l15 + 2040));
$l35 = (namespace\__loadF64($l15 + 2048));
$l36 = (namespace\__loadF64($l15 + 2032));
$l31 = (namespace\__loadF64($l15 + 2024));
$l37 = \floor((namespace\__fdiv(($l31 - $l32), $l8)));
if (((((F2226::run($l37)) & 1) === 0))) { goto B444; }
$l30 = \ceil((namespace\__fdiv((($l31 + $l30) - $l32), $l8)));
if (((((F2226::run($l30)) & 1) === 0))) { goto B444; }
$l31 = \floor((namespace\__fdiv(($l36 - $l33), $l9)));
if (((((F2226::run($l31)) & 1) === 0))) { goto B444; }
$l36 = \ceil((namespace\__fdiv((($l36 + $l35) - $l33), $l9)));
if (((F2226::run($l36)) & 1)) { goto B443; }
B444:
if ((((namespace\__loadI64($l15 + 2216)) === 0))) { goto B464; }
namespace\f85($l25);
B464:
if ((((namespace\__loadI64($l4 + 16)) === 0))) { goto B470; }
namespace\f85((namespace\__loadI6432U($l4)));
B470:
if ((((namespace\__loadI64($l15 + 1168)) === 0))) { goto B477; }
namespace\f85($l34);
B477:
$l21 = 0;
if ((((namespace\__loadI64($l15 + 1144)) === 0))) { goto B37; }
goto B124;
B443:
$l35 = $l30 - $l37;
if ((($l35 <= (0.0)))) { goto B491; }
$l38 = $l36 - $l31;
if ((($l38 <= (0.0)))) { goto B491; }
if (((($l35 * $l38) > $l14))) { goto B491; }
if ((((namespace\__loadI328U($l15 + 2128)) !== 1))) { goto B490; }
$l14 = (namespace\__loadF64($l15 + 2160));
$l17 = (namespace\__loadF64($l15 + 2152));
$l16 = (namespace\__loadF64($l15 + 2144));
$l35 = (namespace\__loadF64($l15 + 2136));
namespace\__storeI64($l15 + 1104, 0);
namespace\__storeI64($l15 + 1096, 0);
namespace\__storeF64($l15 + 1120, $l9);
namespace\__storeF64($l15 + 1112, $l8);
F2224::run(($l15 + 32) & 0xFFFFFFFF, $l0, $l22, $l24, 1231912);
namespace\__storeI64($l15 + 1088, (namespace\__loadI64($l15 + 48)));
namespace\__storeI64($l15 + 1080, (namespace\__loadI64($l15 + 40)));
namespace\__storeI64($l15 + 1072, (namespace\__loadI64($l15 + 32)));
if ((((namespace\__loadI64($l15 + 2216)) === 0))) { goto B522; }
namespace\f85($l25);
B522:
F2200::run(($l15 + 1912) & 0xFFFFFFFF, $l35, $l16, $l17, $l14, ($l15 + 1096) & 0xFFFFFFFF, ($l15 + 1072) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l15 + 1088)) < 1))) { goto B529; }
namespace\f64(($l15 + 1072) & 0xFFFFFFFF);
B529:
namespace\__storeF64($l15 + 1968, $l14);
namespace\__storeF64($l15 + 1960, $l17);
goto B489;
B491:
if ((((namespace\__loadI64($l15 + 2216)) === 0))) { goto B539; }
namespace\f85($l25);
B539:
if ((((namespace\__loadI64($l4 + 16)) === 0))) { goto B545; }
namespace\f85((namespace\__loadI6432U($l4)));
B545:
if ((((namespace\__loadI64($l15 + 1168)) === 0))) { goto B552; }
namespace\f85($l34);
B552:
$l21 = 0;
if ((((namespace\__loadI64($l15 + 1144)) === 0))) { goto B37; }
goto B124;
B490:
F2224::run(($l15 + 104) & 0xFFFFFFFF, $l0, $l22, $l24, 1231576);
namespace\__storeI64($l15 + 1064, (namespace\__loadI64($l15 + 120)));
namespace\__storeI64($l15 + 1056, (namespace\__loadI64($l15 + 112)));
namespace\__storeI64($l15 + 1048, (namespace\__loadI64($l15 + 104)));
if ((((namespace\__loadI64($l15 + 2216)) === 0))) { goto B571; }
namespace\f85($l25);
B571:
namespace\f65(($l15 + 80) & 0xFFFFFFFF, ($l15 + 1048) & 0xFFFFFFFF);
$l24 = (namespace\__loadI64($l15 + 96));
namespace\__storeI64($l15 + 1040, $l24);
namespace\__storeI64($l15 + 1032, (namespace\__loadI64($l15 + 88)));
namespace\__storeI64($l15 + 1024, (namespace\__loadI64($l15 + 80)));
if ((((namespace\__loadI64($l15 + 1064)) < 1))) { goto B585; }
namespace\f64(($l15 + 1048) & 0xFFFFFFFF);
B585:
F1742::run(($l15 + 56) & 0xFFFFFFFF, ($l15 + 1024) & 0xFFFFFFFF);
$l21 = 0;
namespace\__storeI32($l15 + 884, 0);
$l20 = (namespace\__loadI64($l15 + 72));
namespace\__storeI64($l15 + 896, $l20);
$l19 = (namespace\__loadI64($l15 + 64));
namespace\__storeI64($l15 + 888, $l19);
$l2 = (namespace\__loadI32($l15 + 56));
namespace\__storeI32($l15 + 880, $l2);
if ((($l24 < 1))) { goto B603; }
namespace\f64(($l15 + 1024) & 0xFFFFFFFF);
B603:
$l23 = (int)(($l20 < -6917529027641081856));
if ((((($l23) ? (((($l20 >> 56) & 255)) & 31) : $l19) !== 17))) { goto B608; }
$l21 = (int)(((namespace\f21(($l23) ? (($l15 + 880) & 0xFFFFFFFF) : $l2, 1050228, 17)) === 0));
B608:
if ((($l20 < 1))) { goto B615; }
namespace\f64(($l15 + 880) & 0xFFFFFFFF);
B615:
namespace\__fill($__bloodpdfEngineM, ($l15 + 1920) & 0xFFFFFFFF, 0, 40);
if ((($l21 === 0))) { goto B621; }
namespace\__storeI64($l15 + 1968, 4607182418800017408);
namespace\__storeI64($l15 + 1960, 4607182418800017408);
namespace\__storeF64($l15 + 1936, $l17);
namespace\__storeF64($l15 + 1912, $l16);
$l14 = 1.0;
$l17 = 1.0;
goto B489;
B621:
namespace\__storeF64($l15 + 1968, $l9);
namespace\__storeF64($l15 + 1960, $l8);
namespace\__storeI64($l15 + 1936, 4607182418800017408);
namespace\__storeI64($l15 + 1912, 4607182418800017408);
$l14 = $l9;
$l17 = $l8;
B489:
F2208::run(($l15 + 8) & 0xFFFFFFFF, $l0, $l1, 1231792, 1232056);
namespace\__storeI32($l15 + 860, 0);
$l20 = (namespace\__loadI64($l15 + 24));
namespace\__storeI64($l15 + 872, $l20);
$l24 = (namespace\__loadI64($l15 + 16));
namespace\__storeI64($l15 + 864, $l24);
$l21 = (namespace\__loadI32($l15 + 8));
namespace\__storeI32($l15 + 856, $l21);
$l23 = 1;
$l2 = (int)(($l20 < -6917529027641081856));
if ((((($l2) ? (((($l20 >> 56) & 255)) & 31) : $l24) !== 7))) { goto B651; }
$l23 = (int)(((namespace\f21(($l2) ? (($l15 + 856) & 0xFFFFFFFF) : $l21, 1058740, 7)) !== 0));
B651:
if ((($l20 < 1))) { goto B658; }
namespace\f64(($l15 + 856) & 0xFFFFFFFF);
B658:
if (((((int)(($l10 < (0.999)))) === 0))) { goto B663; }
F1833::run($l13, $l10);
B663:
$t198 = namespace\__loadI328U($l5 + 481);
F1842::run($l13, $l4, $t198);
F1428::run(($l15 + 1864) & 0xFFFFFFFF, $l5, ($l15 + 2056) & 0xFFFFFFFF);
namespace\__storeI32((namespace\f74($l18, 4, 1205552715)), $l26);
$l1 = (namespace\__loadI32($l6 + 344));
$l3 = (namespace\__loadI32($l6 + 336));
$l21 = $l3;
$l4 = (int)(($l27 !== 0));
if (($l4)) { goto B678; }
$l21 = (namespace\__loadI32($l6 + 348));
namespace\__storeI32($l6 + 336, $l21);
namespace\__storeI32($l6 + 344, (namespace\__loadI32($l6 + 352)));
B678:
$l39 = namespace\__sat_s64($l36);
$l24 = namespace\__sat_s64($l31);
$l19 = namespace\__sat_s64($l30);
$l40 = namespace\__sat_s64($l37);
$l25 = (namespace\__loadI32($l6 + 340));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l2 = ($l15 + 984) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 >= $l39))) { goto B696; }
if ((($l21 > 65535))) { goto B696; }
$l16 = $l33 + ($l9 * ((float)$l24));
$l20 = $l40;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 >= $l19))) { goto B705; }
if ((($l21 > 65535))) { goto B705; }
if (($l4)) { goto B712; }
namespace\__storeI32($l6 + 340, 0);
B712:
namespace\__storeI64($l2 + 8, 0);
namespace\__storeI64($l2, 0);
namespace\__storeF64($l15 + 1016, $l16);
namespace\__storeI64($l15 + 1000, 4607182418800017408);
namespace\__storeI64($l15 + 976, 4607182418800017408);
namespace\__storeF64($l15 + 1008, $l32 + ($l8 * ((float)$l20)));
F1428::run(($l15 + 1816) & 0xFFFFFFFF, ($l15 + 1864) & 0xFFFFFFFF, ($l15 + 976) & 0xFFFFFFFF);
if ((($l23 === 0))) { goto B725; }
$l41 = (namespace\__loadI64($l13 + 8));
F2210::run(($l15 + 832) & 0xFFFFFFFF, 0.0, 0.0, $l8, $l9, ($l15 + 1816) & 0xFFFFFFFF);
F1842::run($l13, ($l15 + 832) & 0xFFFFFFFF, 0);
F1428::run(($l15 + 336) & 0xFFFFFFFF, ($l15 + 1816) & 0xFFFFFFFF, ($l15 + 1912) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l15 + 928) & 0xFFFFFFFF, ($l15 + 336) & 0xFFFFFFFF, 48);
$t213 = namespace\__loadI32($l5 + 474);
F1564::run(($l15 + 336) & 0xFFFFFFFF, ($l15 + 928) & 0xFFFFFFFF, $t213);
namespace\__copy($__bloodpdfEngineM, ($l15 + 1320) & 0xFFFFFFFF, ($l15 + 336) & 0xFFFFFFFF, 496);
F2202::run($l0, $l26, ($l15 + 1320) & 0xFFFFFFFF, $l17, $l14, $l6, $l7, $l11, $l12, $l13);
F1567::run(($l15 + 1320) & 0xFFFFFFFF);
F2227::run($l13, $l41, ($l15 + 1816) & 0xFFFFFFFF, $l8, $l9);
goto B724;
B725:
F1428::run(($l15 + 336) & 0xFFFFFFFF, ($l15 + 1816) & 0xFFFFFFFF, ($l15 + 1912) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l15 + 928) & 0xFFFFFFFF, ($l15 + 336) & 0xFFFFFFFF, 48);
$t214 = namespace\__loadI32($l5 + 474);
F1564::run(($l15 + 336) & 0xFFFFFFFF, ($l15 + 928) & 0xFFFFFFFF, $t214);
namespace\__copy($__bloodpdfEngineM, ($l15 + 1320) & 0xFFFFFFFF, ($l15 + 336) & 0xFFFFFFFF, 496);
F2202::run($l0, $l26, ($l15 + 1320) & 0xFFFFFFFF, $l17, $l14, $l6, $l7, $l11, $l12, $l13);
F1567::run(($l15 + 1320) & 0xFFFFFFFF);
B724:
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l21 = (namespace\__loadI32($l6 + 336));
continue 1;
}
B705:
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
continue 1;
}
B696:
$l20 = (namespace\__loadI64($l6 + 312));
$l24 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
if (((($l20 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B125; }
if ((!(($l24 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B765; }
namespace\__storeI64($l6 + 312, $l24);
B765:
if ((($l27 !== 0))) { goto B770; }
namespace\__storeI32($l6 + 348, $l21);
namespace\__storeI32($l6 + 336, $l3);
namespace\__storeI32($l6 + 340, $l25);
$l2 = (namespace\__loadI32($l6 + 344));
namespace\__storeI32($l6 + 344, $l1);
namespace\__storeI32($l6 + 352, $l2);
B770:
F1409::run($l13);
if (((((int)(($l10 < (0.999)))) === 0))) { goto B782; }
F1839::run($l13);
B782:
if ((((namespace\__loadI64($l15 + 1168)) === 0))) { goto B787; }
namespace\f85($l34);
B787:
$l21 = (int)(($l21 < 65536));
if ((((namespace\__loadI64($l15 + 1144)) === 0))) { goto B37; }
goto B124;
B126:
namespace\f48(1861320752, 13);
namespace\__trap();
B125:
namespace\f45(602776357, 583);
namespace\__trap();
B124:
namespace\f85($l28);
goto B37;
B47:
$l21 = 0;
if ((((namespace\__loadI64($l4 + 16)) === 0))) { goto B37; }
namespace\f85((namespace\__loadI6432U($l4)));
goto B37;
B38:
$l21 = 1;
if ((((namespace\__loadI64($l4 + 16)) === 0))) { goto B37; }
namespace\f85((namespace\__loadI6432U($l4)));
B37:
$__bloodpdfEngineG0 = ($l15 + 2224) & 0xFFFFFFFF;
return $l21;
}
}
