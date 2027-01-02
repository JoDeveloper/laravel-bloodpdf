<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1643 {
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
namespace\__zero24($l15 + 1144);
namespace\__storeI64($l15 + 1120, 0);
namespace\__storeI64($l15 + 1128, 0);
namespace\__storeI64($l15 + 1136, 0);
$l16 = (namespace\__loadF64($l2 + 16));
if ((($l16 <= (1.0E-9)))) { goto B38; }
$l17 = (namespace\__loadF64($l2 + 24));
if ((($l17 <= (1.0E-9)))) { goto B38; }
if ((($l11 > 15))) { goto B47; }
$t5 = namespace\__loadI64($l6 + 312);
if ((((3 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B47; }
$l18 = ($l6 + 304) & 0xFFFFFFFF;
$l19 = 0;
namespace\f70(($l15 + 312) & 0xFFFFFFFF, 0, 0, 0, 4, 1205552715);
$l20 = (namespace\__loadI64($l15 + 320));
$l21 = (namespace\__loadI32($l15 + 312));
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
F1941::run(($l15 + 2168) & 0xFFFFFFFF, $l0, $l23);
if ((((namespace\__loadI328U($l15 + 2168)) === 0))) { goto B68; }
$l24 = (namespace\__loadI64($l15 + 2192));
$l20 = (F1639::run($l0, $l6, 4, $l22));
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
namespace\__storeI32((namespace\f69(($l15 + 2200) & 0xFFFFFFFF, 4, 1205552715)), $l23);
continue 1;
}
B68:
$l25 = (namespace\__loadI32($l15 + 2200));
$l24 = (namespace\__loadI64($l15 + 2208));
B67:
namespace\__storeI328($l15 + 2128, 0);
$l22 = (($l24 === 0)) ? 1299584 : $l25;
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
F2250::run(($l15 + 2128) & 0xFFFFFFFF, $l0, $l23);
B137:
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l21 = ($l21 + 4) & 0xFFFFFFFF;
if ((($l26 !== 4294967295))) { continue 1; }
break;
}
$l21 = 4294967295;
$l19 = (namespace\__loadI64($l0 + 152));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B150; }
$l21 = (namespace\__loadI32((((namespace\__loadI32($l0 + 144)) + ((($l23 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
B150:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l26 = 4294967295;
if ((($l21 === 4294967295))) { continue 2; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B126; }
$l21 = ((namespace\__loadI32($l0 + 144)) + ((($l21 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l21 + 26)) !== 1))) { goto B166; }
$l26 = $l23;
continue 2;
B166:
$l21 = (namespace\__loadI32($l21 + 8));
continue 1;
}
B130:
break;
}
if ((($l26 !== 4294967295))) { goto B182; }
if ((((namespace\__loadI64($l15 + 2216)) === 0))) { goto B185; }
namespace\f80($l25);
B185:
$l21 = 1;
if ((((namespace\__loadI64($l4 + 16)) === 0))) { goto B37; }
namespace\f80((namespace\__loadI6432U($l4)));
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
namespace\f80($l25);
B217:
$l21 = 1;
if ((((namespace\__loadI64($l4 + 16)) === 0))) { goto B37; }
namespace\f80((namespace\__loadI6432U($l4)));
goto B37;
B204:
F2276::run(($l15 + 288) & 0xFFFFFFFF, $l0, $l22, $l24, 1229952);
namespace\__storeI64($l15 + 1304, (namespace\__loadI64($l15 + 304)));
namespace\__storeI64($l15 + 1296, (namespace\__loadI64($l15 + 296)));
namespace\__storeI64($l15 + 1288, (namespace\__loadI64($l15 + 288)));
namespace\f65(($l15 + 264) & 0xFFFFFFFF, ($l15 + 1288) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l15 + 280));
namespace\__storeI64($l15 + 1280, $l19);
namespace\__storeI64($l15 + 1272, (namespace\__loadI64($l15 + 272)));
namespace\__storeI64($l15 + 1264, (namespace\__loadI64($l15 + 264)));
if ((((namespace\__loadI64($l15 + 1304)) < 1))) { goto B246; }
namespace\f64(($l15 + 1288) & 0xFFFFFFFF);
B246:
F1910::run(($l15 + 240) & 0xFFFFFFFF, ($l15 + 1264) & 0xFFFFFFFF);
$l21 = 0;
namespace\__storeI32($l15 + 900, 0);
$l20 = (namespace\__loadI64($l15 + 256));
namespace\__storeI64($l15 + 912, $l20);
$l28 = (namespace\__loadI64($l15 + 248));
namespace\__storeI64($l15 + 904, $l28);
$l23 = (namespace\__loadI32($l15 + 240));
namespace\__storeI32($l15 + 896, $l23);
if ((($l19 < 1))) { goto B264; }
namespace\f64(($l15 + 1264) & 0xFFFFFFFF);
B264:
$l29 = (int)(($l20 < -6917529027641081856));
if ((((($l29) ? (((($l20 >> 56) & 255)) & 31) : $l28) !== 14))) { goto B269; }
$l21 = (int)(((namespace\f21(($l29) ? (($l15 + 896) & 0xFFFFFFFF) : $l23, 1058232, 14)) === 0));
B269:
if ((($l20 < 1))) { goto B276; }
namespace\f64(($l15 + 896) & 0xFFFFFFFF);
B276:
$l30 = (namespace\__loadF64($l0 + 264));
$l31 = (namespace\__loadF64($l5 + 440));
F2276::run(($l15 + 216) & 0xFFFFFFFF, $l0, $l22, $l24, 1244864);
namespace\__storeI64($l15 + 1256, (namespace\__loadI64($l15 + 232)));
namespace\__storeI64($l15 + 1248, (namespace\__loadI64($l15 + 224)));
namespace\__storeI64($l15 + 1240, (namespace\__loadI64($l15 + 216)));
$t75 = namespace\__loadF64($l2);
$l32 = (F2277::run(($l15 + 1240) & 0xFFFFFFFF, $l21, $l8, $t75, $l16, $l31, $l30));
if ((((namespace\__loadI64($l15 + 1256)) < 1))) { goto B295; }
namespace\f64(($l15 + 1240) & 0xFFFFFFFF);
B295:
F2276::run(($l15 + 192) & 0xFFFFFFFF, $l0, $l22, $l24, 1244936);
namespace\__storeI64($l15 + 1232, (namespace\__loadI64($l15 + 208)));
namespace\__storeI64($l15 + 1224, (namespace\__loadI64($l15 + 200)));
namespace\__storeI64($l15 + 1216, (namespace\__loadI64($l15 + 192)));
$t82 = namespace\__loadF64($l2 + 8);
$l33 = (F2277::run(($l15 + 1216) & 0xFFFFFFFF, $l21, $l9, $t82, $l17, $l31, $l30));
if ((((namespace\__loadI64($l15 + 1232)) < 1))) { goto B311; }
namespace\f64(($l15 + 1216) & 0xFFFFFFFF);
B311:
F2276::run(($l15 + 168) & 0xFFFFFFFF, $l0, $l22, $l24, 1247936);
namespace\__storeI64($l15 + 1208, (namespace\__loadI64($l15 + 184)));
namespace\__storeI64($l15 + 1200, (namespace\__loadI64($l15 + 176)));
namespace\__storeI64($l15 + 1192, (namespace\__loadI64($l15 + 168)));
$l8 = (F2277::run(($l15 + 1192) & 0xFFFFFFFF, $l21, $l8, 0.0, $l16, $l31, $l30));
if ((((namespace\__loadI64($l15 + 1208)) < 1))) { goto B326; }
namespace\f64(($l15 + 1192) & 0xFFFFFFFF);
B326:
F2276::run(($l15 + 144) & 0xFFFFFFFF, $l0, $l22, $l24, 1241232);
namespace\__storeI64($l15 + 1184, (namespace\__loadI64($l15 + 160)));
namespace\__storeI64($l15 + 1176, (namespace\__loadI64($l15 + 152)));
namespace\__storeI64($l15 + 1168, (namespace\__loadI64($l15 + 144)));
$l9 = (F2277::run(($l15 + 1168) & 0xFFFFFFFF, $l21, $l9, 0.0, $l17, $l31, $l30));
if ((((namespace\__loadI64($l15 + 1184)) < 1))) { goto B341; }
namespace\f64(($l15 + 1168) & 0xFFFFFFFF);
B341:
if ((($l8 <= (1.0E-6)))) { goto B349; }
if ((($l9 <= (1.0E-6)))) { goto B349; }
F2276::run(($l15 + 120) & 0xFFFFFFFF, $l0, $l22, $l24, 1229904);
$l20 = (namespace\__loadI64($l15 + 136));
namespace\__storeI64($l15 + 2120, $l20);
$l19 = (namespace\__loadI64($l15 + 128));
namespace\__storeI64($l15 + 2112, $l19);
namespace\__storeI64($l15 + 2104, (namespace\__loadI64($l15 + 120)));
$l28 = ((($l20 >> 56) & 255)) & 31;
if (((((($l20 < -6917529027641081856)) ? $l28 : $l19) === 0))) { goto B348; }
F1909::run(($l15 + 1312) & 0xFFFFFFFF, ($l15 + 2104) & 0xFFFFFFFF);
$l20 = (namespace\__loadI64($l15 + 2120));
$l28 = ((($l20 >> 56) & 255)) & 31;
$l19 = (namespace\__loadI64($l15 + 2112));
goto B347;
B349:
if ((((namespace\__loadI64($l15 + 2216)) === 0))) { goto B374; }
namespace\f80($l25);
B374:
$l21 = 1;
if ((((namespace\__loadI64($l4 + 16)) === 0))) { goto B37; }
namespace\f80((namespace\__loadI6432U($l4)));
goto B37;
B348:
namespace\__fill($__bloodpdfEngineM, ($l15 + 1320) & 0xFFFFFFFF, 0, 40);
namespace\__storeI64($l15 + 1336, 4607182418800017408);
namespace\__storeI64($l15 + 1312, 4607182418800017408);
B347:
namespace\__storeI64($l15 + 2088, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l15 + 2080, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l15 + 2072, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l15 + 2064, (namespace\__loadI64($l3)));
$l19 = (($l20 < -6917529027641081856)) ? $l28 : $l19;
if ((($l20 < 1))) { goto B401; }
namespace\f64(($l15 + 2104) & 0xFFFFFFFF);
B401:
$l28 = 0;
if ((($l19 === 0))) { goto B408; }
F944::run(($l15 + 328) & 0xFFFFFFFF, ($l15 + 1312) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l15 + 328)) !== 1))) { goto B408; }
namespace\__copy($__bloodpdfEngineM, ($l15 + 2016) & 0xFFFFFFFF, ($l15 + 336) & 0xFFFFFFFF, 48);
$t119 = namespace\__loadF64($l3);
$t120 = namespace\__loadF64($l3 + 8);
$t121 = namespace\__loadF64($l3 + 16);
$t122 = namespace\__loadF64($l3 + 24);
F1638::run(($l15 + 1144) & 0xFFFFFFFF, $t119, $t120, $t121, $t122, 0.0, 0.0);
$l21 = (namespace\__loadI32($l15 + 1144));
$l20 = (namespace\__loadI64($l15 + 1152));
F1642::run(($l15 + 1120) & 0xFFFFFFFF, (($l20 === 0)) ? 1299584 : $l21, $l20, ($l15 + 2016) & 0xFFFFFFFF);
$l2 = (namespace\__loadI32($l15 + 1120));
$l20 = (namespace\__loadI64($l15 + 1128));
F1939::run(($l15 + 2064) & 0xFFFFFFFF, (($l20 === 0)) ? 1299584 : $l2, $l20);
$l34 = $l21;
$l28 = $l2;
goto B407;
B408:
$l34 = 0;
B407:
$l30 = (namespace\__loadF64($l15 + 2080));
$l35 = (namespace\__loadF64($l15 + 2088));
$l36 = (namespace\__loadF64($l15 + 2072));
$l31 = (namespace\__loadF64($l15 + 2064));
$l37 = \floor((namespace\__fdiv(($l31 - $l32), $l8)));
if (((((F2278::run($l37)) & 1) === 0))) { goto B444; }
$l30 = \ceil((namespace\__fdiv((($l31 + $l30) - $l32), $l8)));
if (((((F2278::run($l30)) & 1) === 0))) { goto B444; }
$l31 = \floor((namespace\__fdiv(($l36 - $l33), $l9)));
if (((((F2278::run($l31)) & 1) === 0))) { goto B444; }
$l36 = \ceil((namespace\__fdiv((($l36 + $l35) - $l33), $l9)));
if (((F2278::run($l36)) & 1)) { goto B443; }
B444:
if ((((namespace\__loadI64($l15 + 2216)) === 0))) { goto B464; }
namespace\f80($l25);
B464:
if ((((namespace\__loadI64($l4 + 16)) === 0))) { goto B470; }
namespace\f80((namespace\__loadI6432U($l4)));
B470:
if ((((namespace\__loadI64($l15 + 1160)) === 0))) { goto B477; }
namespace\f80($l34);
B477:
$l21 = 0;
if ((((namespace\__loadI64($l15 + 1136)) === 0))) { goto B37; }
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
namespace\__storeI64($l15 + 1096, 0);
namespace\__storeI64($l15 + 1088, 0);
namespace\__storeF64($l15 + 1112, $l9);
namespace\__storeF64($l15 + 1104, $l8);
F2276::run(($l15 + 24) & 0xFFFFFFFF, $l0, $l22, $l24, 1229784);
namespace\__storeI64($l15 + 1080, (namespace\__loadI64($l15 + 40)));
namespace\__storeI64($l15 + 1072, (namespace\__loadI64($l15 + 32)));
namespace\__storeI64($l15 + 1064, (namespace\__loadI64($l15 + 24)));
if ((((namespace\__loadI64($l15 + 2216)) === 0))) { goto B522; }
namespace\f80($l25);
B522:
F2251::run(($l15 + 1952) & 0xFFFFFFFF, $l35, $l16, $l17, $l14, ($l15 + 1088) & 0xFFFFFFFF, ($l15 + 1064) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l15 + 1080)) < 1))) { goto B529; }
namespace\f64(($l15 + 1064) & 0xFFFFFFFF);
B529:
namespace\__storeF64($l15 + 2008, $l14);
namespace\__storeF64($l15 + 2000, $l17);
goto B489;
B491:
if ((((namespace\__loadI64($l15 + 2216)) === 0))) { goto B539; }
namespace\f80($l25);
B539:
if ((((namespace\__loadI64($l4 + 16)) === 0))) { goto B545; }
namespace\f80((namespace\__loadI6432U($l4)));
B545:
if ((((namespace\__loadI64($l15 + 1160)) === 0))) { goto B552; }
namespace\f80($l34);
B552:
$l21 = 0;
if ((((namespace\__loadI64($l15 + 1136)) === 0))) { goto B37; }
goto B124;
B490:
F2276::run(($l15 + 96) & 0xFFFFFFFF, $l0, $l22, $l24, 1229448);
namespace\__storeI64($l15 + 1056, (namespace\__loadI64($l15 + 112)));
namespace\__storeI64($l15 + 1048, (namespace\__loadI64($l15 + 104)));
namespace\__storeI64($l15 + 1040, (namespace\__loadI64($l15 + 96)));
if ((((namespace\__loadI64($l15 + 2216)) === 0))) { goto B571; }
namespace\f80($l25);
B571:
namespace\f65(($l15 + 72) & 0xFFFFFFFF, ($l15 + 1040) & 0xFFFFFFFF);
$l24 = (namespace\__loadI64($l15 + 88));
namespace\__storeI64($l15 + 1032, $l24);
namespace\__storeI64($l15 + 1024, (namespace\__loadI64($l15 + 80)));
namespace\__storeI64($l15 + 1016, (namespace\__loadI64($l15 + 72)));
if ((((namespace\__loadI64($l15 + 1056)) < 1))) { goto B585; }
namespace\f64(($l15 + 1040) & 0xFFFFFFFF);
B585:
F1910::run(($l15 + 48) & 0xFFFFFFFF, ($l15 + 1016) & 0xFFFFFFFF);
$l21 = 0;
namespace\__storeI32($l15 + 876, 0);
$l20 = (namespace\__loadI64($l15 + 64));
namespace\__storeI64($l15 + 888, $l20);
$l19 = (namespace\__loadI64($l15 + 56));
namespace\__storeI64($l15 + 880, $l19);
$l2 = (namespace\__loadI32($l15 + 48));
namespace\__storeI32($l15 + 872, $l2);
if ((($l24 < 1))) { goto B603; }
namespace\f64(($l15 + 1016) & 0xFFFFFFFF);
B603:
$l23 = (int)(($l20 < -6917529027641081856));
if ((((($l23) ? (((($l20 >> 56) & 255)) & 31) : $l19) !== 17))) { goto B608; }
$l21 = (int)(((namespace\f21(($l23) ? (($l15 + 872) & 0xFFFFFFFF) : $l2, 1050237, 17)) === 0));
B608:
if ((($l20 < 1))) { goto B615; }
namespace\f64(($l15 + 872) & 0xFFFFFFFF);
B615:
namespace\__fill($__bloodpdfEngineM, ($l15 + 1960) & 0xFFFFFFFF, 0, 40);
if ((($l21 === 0))) { goto B621; }
namespace\__storeI64($l15 + 2008, 4607182418800017408);
namespace\__storeI64($l15 + 2000, 4607182418800017408);
namespace\__storeF64($l15 + 1976, $l17);
namespace\__storeF64($l15 + 1952, $l16);
$l14 = 1.0;
$l17 = 1.0;
goto B489;
B621:
namespace\__storeF64($l15 + 2008, $l9);
namespace\__storeF64($l15 + 2000, $l8);
namespace\__storeI64($l15 + 1976, 4607182418800017408);
namespace\__storeI64($l15 + 1952, 4607182418800017408);
$l14 = $l9;
$l17 = $l8;
B489:
F2260::run($l15, $l0, $l1, 1229664, 1229928);
namespace\__storeI32($l15 + 852, 0);
$l20 = (namespace\__loadI64($l15 + 16));
namespace\__storeI64($l15 + 864, $l20);
$l24 = (namespace\__loadI64($l15 + 8));
namespace\__storeI64($l15 + 856, $l24);
$l21 = (namespace\__loadI32($l15));
namespace\__storeI32($l15 + 848, $l21);
$l23 = 1;
$l2 = (int)(($l20 < -6917529027641081856));
if ((((($l2) ? (((($l20 >> 56) & 255)) & 31) : $l24) !== 7))) { goto B651; }
$l23 = (int)(((namespace\f21(($l2) ? (($l15 + 848) & 0xFFFFFFFF) : $l21, 1059043, 7)) !== 0));
B651:
if ((($l20 < 1))) { goto B658; }
namespace\f64(($l15 + 848) & 0xFFFFFFFF);
B658:
if (((((int)(($l10 < (0.999)))) === 0))) { goto B663; }
F1855::run($l13, $l10);
B663:
$t198 = namespace\__loadI328U($l5 + 481);
F1858::run($l13, $l4, $t198);
F1504::run(($l15 + 1904) & 0xFFFFFFFF, $l5, ($l15 + 1312) & 0xFFFFFFFF);
namespace\__storeI32((namespace\f69($l18, 4, 1205552715)), $l26);
$l1 = (namespace\__loadI32($l6 + 368));
$l3 = (namespace\__loadI32($l6 + 360));
$l21 = $l3;
$l4 = (int)(($l27 !== 0));
if (($l4)) { goto B678; }
$l21 = (namespace\__loadI32($l6 + 372));
namespace\__storeI32($l6 + 360, $l21);
namespace\__storeI32($l6 + 368, (namespace\__loadI32($l6 + 376)));
B678:
$l39 = namespace\__sat_s64($l36);
$l24 = namespace\__sat_s64($l31);
$l19 = namespace\__sat_s64($l30);
$l40 = namespace\__sat_s64($l37);
$l25 = (namespace\__loadI32($l6 + 364));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l2 = ($l15 + 976) & 0xFFFFFFFF;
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
namespace\__storeI32($l6 + 364, 0);
B712:
namespace\__storeI64($l2 + 8, 0);
namespace\__storeI64($l2, 0);
namespace\__storeF64($l15 + 1008, $l16);
namespace\__storeI64($l15 + 992, 4607182418800017408);
namespace\__storeI64($l15 + 968, 4607182418800017408);
namespace\__storeF64($l15 + 1000, $l32 + ($l8 * ((float)$l20)));
F1504::run(($l15 + 1856) & 0xFFFFFFFF, ($l15 + 1904) & 0xFFFFFFFF, ($l15 + 968) & 0xFFFFFFFF);
if ((($l23 === 0))) { goto B725; }
$l41 = (namespace\__loadI64($l13 + 8));
F2262::run(($l15 + 824) & 0xFFFFFFFF, 0.0, 0.0, $l8, $l9, ($l15 + 1856) & 0xFFFFFFFF);
F1858::run($l13, ($l15 + 824) & 0xFFFFFFFF, 0);
F1504::run(($l15 + 328) & 0xFFFFFFFF, ($l15 + 1856) & 0xFFFFFFFF, ($l15 + 1952) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l15 + 920) & 0xFFFFFFFF, ($l15 + 328) & 0xFFFFFFFF, 48);
$t213 = namespace\__loadI32($l5 + 474);
F1641::run(($l15 + 328) & 0xFFFFFFFF, ($l15 + 920) & 0xFFFFFFFF, $t213);
namespace\__copy($__bloodpdfEngineM, ($l15 + 1360) & 0xFFFFFFFF, ($l15 + 328) & 0xFFFFFFFF, 496);
F2254::run($l0, $l26, ($l15 + 1360) & 0xFFFFFFFF, $l17, $l14, $l6, $l7, $l11, $l12, $l13);
F1644::run(($l15 + 1360) & 0xFFFFFFFF);
F2279::run($l13, $l41, ($l15 + 1856) & 0xFFFFFFFF, $l8, $l9);
goto B724;
B725:
F1504::run(($l15 + 328) & 0xFFFFFFFF, ($l15 + 1856) & 0xFFFFFFFF, ($l15 + 1952) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l15 + 920) & 0xFFFFFFFF, ($l15 + 328) & 0xFFFFFFFF, 48);
$t214 = namespace\__loadI32($l5 + 474);
F1641::run(($l15 + 328) & 0xFFFFFFFF, ($l15 + 920) & 0xFFFFFFFF, $t214);
namespace\__copy($__bloodpdfEngineM, ($l15 + 1360) & 0xFFFFFFFF, ($l15 + 328) & 0xFFFFFFFF, 496);
F2254::run($l0, $l26, ($l15 + 1360) & 0xFFFFFFFF, $l17, $l14, $l6, $l7, $l11, $l12, $l13);
F1644::run(($l15 + 1360) & 0xFFFFFFFF);
B724:
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l21 = (namespace\__loadI32($l6 + 360));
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
namespace\__storeI32($l6 + 372, $l21);
namespace\__storeI32($l6 + 360, $l3);
namespace\__storeI32($l6 + 364, $l25);
$l2 = (namespace\__loadI32($l6 + 368));
namespace\__storeI32($l6 + 368, $l1);
namespace\__storeI32($l6 + 376, $l2);
B770:
F1482::run($l13);
if (((((int)(($l10 < (0.999)))) === 0))) { goto B782; }
F1852::run($l13);
B782:
if ((((namespace\__loadI64($l15 + 1160)) === 0))) { goto B787; }
namespace\f80($l34);
B787:
$l21 = (int)(($l21 < 65536));
if ((((namespace\__loadI64($l15 + 1136)) === 0))) { goto B37; }
goto B124;
B126:
namespace\f48(1861320752, 13);
namespace\__trap();
B125:
namespace\f45(602776357, 583);
namespace\__trap();
B124:
namespace\f80($l28);
goto B37;
B47:
$l21 = 0;
if ((((namespace\__loadI64($l4 + 16)) === 0))) { goto B37; }
namespace\f80((namespace\__loadI6432U($l4)));
goto B37;
B38:
$l21 = 1;
if ((((namespace\__loadI64($l4 + 16)) === 0))) { goto B37; }
namespace\f80((namespace\__loadI6432U($l4)));
B37:
$__bloodpdfEngineG0 = ($l15 + 2224) & 0xFFFFFFFF;
return $l21;
}
}
