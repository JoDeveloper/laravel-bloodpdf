<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1023 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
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
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l4 = ($__bloodpdfEngineG0 - 3488) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__zero24($l4 + 1360);
namespace\__storeI64($l4 + 1352, 0);
namespace\__storeI64($l4 + 1320, 0);
namespace\__storeI64($l4 + 1328, 0);
namespace\__storeI64($l4 + 1336, 0);
namespace\__storeI64($l4 + 1344, 0);
namespace\__storeI64($l4 + 1264, 0);
namespace\__storeI64($l4 + 1272, 0);
namespace\__storeI64($l4 + 1280, 0);
namespace\__storeI64($l4 + 1288, 0);
$l5 = (namespace\__loadI64($l0 + 152));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B52; }
$l6 = (namespace\__loadI32($l0 + 144));
$l7 = ($l6 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI328U($l7 + 27));
$l9 = (namespace\__loadI32($l7 + 16));
$l10 = (namespace\__loadI32($l7 + 12));
$l11 = (namespace\__loadI32($l7));
$l12 = (namespace\__loadI3216U($l7 + 24));
if (((((F1018::run($l0, $l1)) & 1) === 0))) { goto B51; }
namespace\__store24($l4 + 3384, 0, 6, 1051888);
namespace\__store24($l4 + 3360, 0, 5, 1056909);
$l13 = (($l4 + 3312) & 0xFFFFFFFF) | 4;
$l7 = ($l4 + 3360) & 0xFFFFFFFF;
$l14 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B88; }
F285::run(($l4 + 1352) & 0xFFFFFFFF, $l0, $l1, $l7);
if (((namespace\__loadI328U($l4 + 1352)))) { goto B93; }
$l15 = 0;
$l16 = 0;
$l17 = 1098293;
$l18 = 0;
goto B92;
B93:
$l18 = (namespace\__loadI64($l4 + 1376));
$l15 = (namespace\__loadI64($l4 + 1368));
$l16 = (namespace\__loadI32($l4 + 1364));
$l17 = (namespace\__loadI32($l4 + 1360));
B92:
namespace\__zero24($l4 + 1360);
namespace\__storeI64($l4 + 1352, 0);
namespace\__storeI64($l4 + 2048, $l18);
namespace\__storeI64($l4 + 2040, $l15);
namespace\__storeI32($l4 + 2036, $l16);
namespace\__storeI32($l4 + 2032, $l17);
namespace\f65(($l4 + 1072) & 0xFFFFFFFF, ($l4 + 2032) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l4 + 1088));
$l18 = (namespace\__loadI64($l4 + 1080));
$l16 = (namespace\__loadI32($l4 + 1076));
$l17 = (namespace\__loadI32($l4 + 1072));
if ((((namespace\__loadI64($l4 + 2048)) < 1))) { goto B129; }
namespace\f64(($l4 + 2032) & 0xFFFFFFFF);
B129:
namespace\__storeI32($l4 + 3340, $l16);
namespace\__storeI32($l4 + 3336, $l17);
namespace\__storeI64($l4 + 3352, $l15);
namespace\__storeI64($l4 + 3344, $l18);
if (((((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $l18) === 0))) { goto B140; }
if (((((namespace\f66(($l4 + 3336) & 0xFFFFFFFF, 1233424)) & 1) === 0))) { goto B139; }
B140:
if ((($l15 < 1))) { goto B86; }
$l16 = ($l4 + 3336) & 0xFFFFFFFF;
goto B87;
B139:
F925::run(($l4 + 1056) & 0xFFFFFFFF, ($l4 + 3336) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 1056)) === 0))) === 0))) { goto B154; }
$l16 = ($l4 + 3336) & 0xFFFFFFFF;
goto B153;
B154:
namespace\__storeI64($l13, 0);
namespace\__storeI64($l13 + 8, 0);
namespace\__storeI32($l13 + 16, 0);
namespace\__storeI32($l4 + 3312, 1098293);
namespace\f184(($l4 + 3336) & 0xFFFFFFFF, ($l4 + 3312) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 3352)) < 1))) { goto B166; }
namespace\f64(($l4 + 3336) & 0xFFFFFFFF);
B166:
namespace\f179(($l4 + 3312) & 0xFFFFFFFF, 1050217, 2, 1879813331);
$l16 = ($l4 + 3312) & 0xFFFFFFFF;
B153:
$l15 = (namespace\__loadI64($l16 + 16));
namespace\__storeI64($l4 + 2096, $l15);
$l18 = (namespace\__loadI64($l16 + 8));
namespace\__storeI64($l4 + 2088, $l18);
$l19 = (namespace\__loadI64($l16));
namespace\__storeI64($l4 + 2080, $l19);
namespace\__storeI64($l4 + 3288, $l19);
namespace\__storeI64($l4 + 3296, $l18);
namespace\__storeI64($l4 + 3304, $l15);
F2185::run($l3, $l7, ($l4 + 2080) & 0xFFFFFFFF, 0);
if ((((namespace\__loadI64($l4 + 3304)) <= 0))) { goto B86; }
$l16 = ($l4 + 3288) & 0xFFFFFFFF;
goto B87;
B88:
F2186::run(($l4 + 3360) & 0xFFFFFFFF);
goto B51;
B87:
namespace\f64($l16);
B86:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
}
B52:
namespace\f48(939906665, 4);
namespace\__trap();
B51:
if (((($l8 & 1) === 0))) { goto B208; }
$l1 = ($l4 + 3456) & 0xFFFFFFFF;
$l13 = (($l4 + 3216) & 0xFFFFFFFF) | 4;
$l14 = $l9;
$l15 = $l10;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B207; }
F2187::run(($l4 + 136) & 0xFFFFFFFF, $l0, $l15);
$l19 = (namespace\__loadI64($l4 + 152));
namespace\__storeI64($l4 + 2024, $l19);
namespace\__storeI64($l4 + 2016, (namespace\__loadI64($l4 + 144)));
namespace\__storeI64($l4 + 2008, (namespace\__loadI64($l4 + 136)));
F284::run(($l4 + 112) & 0xFFFFFFFF, ($l4 + 2008) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 128));
$l5 = (namespace\__loadI64($l4 + 120));
$l16 = (namespace\__loadI32($l4 + 116));
$l17 = (namespace\__loadI32($l4 + 112));
if ((($l19 < 1))) { goto B237; }
namespace\f64(($l4 + 2008) & 0xFFFFFFFF);
B237:
namespace\__storeI64($l4 + 3280, $l18);
namespace\__storeI64($l4 + 3272, $l5);
namespace\__storeI32($l4 + 3268, $l16);
namespace\__storeI32($l4 + 3264, $l17);
namespace\__storeI64($l4 + 2000, 0);
namespace\__storeI64($l4 + 1992, 118);
namespace\__storeI32($l4 + 1984, 1086244);
namespace\__storeI32($l4 + 1988, 0);
$l17 = (namespace\f63(($l4 + 1984) & 0xFFFFFFFF, ($l4 + 3264) & 0xFFFFFFFF));
if (((($l17 >= 0x80000000 ? $l17 - 0x100000000 : $l17) < namespace\__s32(0)))) { goto B252; }
F2082::run(($l4 + 40) & 0xFFFFFFFF, $l0, $l15);
namespace\__storeI64($l4 + 1976, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l4 + 1968, (namespace\__loadI64($l4 + 48)));
namespace\__storeI64($l4 + 1960, (namespace\__loadI64($l4 + 40)));
namespace\f65(($l4 + 16) & 0xFFFFFFFF, ($l4 + 1960) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l4 + 32));
$l5 = (namespace\__loadI64($l4 + 24));
$l16 = (namespace\__loadI32($l4 + 20));
$l11 = (namespace\__loadI32($l4 + 16));
if ((((namespace\__loadI64($l4 + 1976)) < 1))) { goto B273; }
namespace\f64(($l4 + 1960) & 0xFFFFFFFF);
B273:
namespace\__storeI64($l4 + 3256, $l19);
namespace\__storeI64($l4 + 3248, $l5);
namespace\__storeI32($l4 + 3244, $l16);
namespace\__storeI32($l4 + 3240, $l11);
$l11 = ($l4 + 3240) & 0xFFFFFFFF;
if ((($l17 >= 3))) { goto B284; }
F925::run($l4, ($l4 + 3240) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4)) !== 0))) { goto B288; }
$l19 = (namespace\__loadI64($l4 + 3256));
$l5 = (namespace\__loadI64($l4 + 3248));
$l16 = (namespace\__loadI32($l4 + 3244));
goto B284;
B288:
namespace\__storeI64($l13, 0);
namespace\__storeI64($l13 + 8, 0);
namespace\__storeI32($l13 + 16, 0);
namespace\__storeI32($l4 + 3216, 1098293);
namespace\f184(($l4 + 3240) & 0xFFFFFFFF, ($l4 + 3216) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 3256)) < 1))) { goto B305; }
namespace\f64(($l4 + 3240) & 0xFFFFFFFF);
B305:
namespace\f179(($l4 + 3216) & 0xFFFFFFFF, 1050217, 2, 1879813331);
$l11 = ($l4 + 3216) & 0xFFFFFFFF;
$l19 = (namespace\__loadI64($l4 + 3232));
$l5 = (namespace\__loadI64($l4 + 3224));
$l16 = (namespace\__loadI32($l4 + 3220));
B284:
$l17 = (namespace\__loadI32($l11));
$l20 = (namespace\__loadI64($l4 + 3280));
namespace\__storeI64($l4 + 3424, $l20);
namespace\__storeI64($l4 + 3416, (namespace\__loadI64($l4 + 3272)));
namespace\__storeI64($l4 + 3408, (namespace\__loadI64($l4 + 3264)));
if ((($l20 > 0))) { goto B330; }
if ((($l20 !== -5764607523034234880))) { goto B329; }
B330:
namespace\f115(($l4 + 3408) & 0xFFFFFFFF);
B329:
namespace\__storeI64($l1, 0);
namespace\__storeI64($l1 + 8, 0);
namespace\__storeI32($l1 + 16, 0);
namespace\__storeI328($l4 + 3480, 1);
namespace\__storeI64($l4 + 3448, $l19);
namespace\__storeI64($l4 + 3440, $l5);
namespace\__storeI32($l4 + 3436, $l16);
namespace\__storeI32($l4 + 3432, $l17);
namespace\__storeI32($l4 + 3476, $l7);
$t74 = namespace\f69($l3, 80, 1820341023);
namespace\__copy($__bloodpdfEngineM, $t74, ($l4 + 3408) & 0xFFFFFFFF, 80);
if ((($l18 >= 1))) { goto B251; }
goto B250;
B252:
namespace\__store24($l4 + 1936, 0, 400, 1075194);
if (((namespace\f341(($l4 + 1936) & 0xFFFFFFFF, ($l4 + 3264) & 0xFFFFFFFF)) & 1)) { goto B357; }
if ((($l18 >= 1))) { goto B251; }
goto B250;
B357:
F2082::run(($l4 + 88) & 0xFFFFFFFF, $l0, $l15);
namespace\__storeI64($l4 + 1928, (namespace\__loadI64($l4 + 104)));
namespace\__storeI64($l4 + 1920, (namespace\__loadI64($l4 + 96)));
namespace\__storeI64($l4 + 1912, (namespace\__loadI64($l4 + 88)));
namespace\f65(($l4 + 64) & 0xFFFFFFFF, ($l4 + 1912) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l4 + 80));
$l5 = (namespace\__loadI64($l4 + 72));
$l16 = (namespace\__loadI32($l4 + 68));
$l17 = (namespace\__loadI32($l4 + 64));
if ((((namespace\__loadI64($l4 + 1928)) < 1))) { goto B381; }
namespace\f64(($l4 + 1912) & 0xFFFFFFFF);
B381:
namespace\__storeI32($l4 + 3196, $l16);
namespace\__storeI32($l4 + 3192, $l17);
namespace\__storeI64($l4 + 3208, $l19);
namespace\__storeI64($l4 + 3200, $l5);
if (((((($l19 < -6917529027641081856)) ? (((($l19 >> 56) & 255)) & 31) : $l5) === 0))) { goto B391; }
F2185::run($l3, ($l4 + 3264) & 0xFFFFFFFF, ($l4 + 3192) & 0xFFFFFFFF, $l7);
if ((($l19 < 1))) { goto B395; }
namespace\f64(($l4 + 3192) & 0xFFFFFFFF);
B395:
if ((($l18 >= 1))) { goto B251; }
goto B250;
B391:
if ((($l19 < 1))) { goto B404; }
namespace\f64(($l4 + 3192) & 0xFFFFFFFF);
B404:
if ((($l18 < 1))) { goto B250; }
B251:
namespace\f64(($l4 + 3264) & 0xFFFFFFFF);
B250:
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
B208:
$l20 = (namespace\__loadI64($l0 + 224));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B421; }
$l21 = 0;
namespace\__storeI32($l4 + 3188, 0);
namespace\__storeI64($l4 + 3164, 0);
namespace\__storeI32($l4 + 3160, 1098293);
namespace\__storeI64($l4 + 3172, 0);
namespace\__storeI32($l4 + 3180, 0);
namespace\__storeI64($l4 + 3140, 0);
namespace\__storeI32($l4 + 3136, 1098293);
namespace\__storeI64($l4 + 3148, 0);
namespace\__storeI32($l4 + 3156, 0);
namespace\__storeI64($l4 + 1256, -5764607523034234880);
namespace\__storeI32($l4 + 1244, 0);
$l13 = (namespace\__loadI32($l0 + 216));
$l7 = ($l13 + ((($l12 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t96 = namespace\__loadI32($l7);
$l15 = (namespace\__loadI64($l7 + 16));
$l16 = (int)(($l15 < -6917529027641081856));
$l12 = ($l16) ? $l7 : $t96;
namespace\__storeI32($l4 + 1240, $l12);
$t98 = namespace\__loadI64($l7 + 8);
$l19 = ($l16) ? (((($l15 >> 56) & 255)) & 31) : $t98;
namespace\__storeI64($l4 + 1248, $l19);
$l22 = 1;
if (((namespace\f341(1228144, ($l4 + 1240) & 0xFFFFFFFF)) & 1)) { goto B451; }
$l22 = 0;
if ((($l19 !== 5))) { goto B451; }
$l22 = 0;
if (((namespace\f21($l12, 1050622, 5)))) { goto B451; }
F285::run(($l4 + 1320) & 0xFFFFFFFF, $l0, $l1, 1247072);
if (((namespace\__loadI328U($l4 + 1320)))) { goto B464; }
$l7 = 0;
$l16 = 1098293;
$l15 = 0;
$l14 = 0;
goto B463;
B464:
$l14 = (namespace\__loadI64($l4 + 1344));
$l15 = (namespace\__loadI64($l4 + 1336));
$l7 = (namespace\__loadI32($l4 + 1332));
$l16 = (namespace\__loadI32($l4 + 1328));
B463:
namespace\__zero24($l4 + 1328);
namespace\__storeI64($l4 + 1320, 0);
namespace\__storeI64($l4 + 1904, $l14);
namespace\__storeI64($l4 + 1896, $l15);
namespace\__storeI32($l4 + 1892, $l7);
namespace\__storeI32($l4 + 1888, $l16);
namespace\f65(($l4 + 1032) & 0xFFFFFFFF, ($l4 + 1888) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l4 + 1048));
namespace\__storeI64($l4 + 1880, $l14);
namespace\__storeI64($l4 + 1872, (namespace\__loadI64($l4 + 1040)));
namespace\__storeI64($l4 + 1864, (namespace\__loadI64($l4 + 1032)));
if ((((namespace\__loadI64($l4 + 1904)) < 1))) { goto B499; }
namespace\f64(($l4 + 1888) & 0xFFFFFFFF);
B499:
F284::run(($l4 + 1008) & 0xFFFFFFFF, ($l4 + 1864) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l4 + 1024));
namespace\__storeI64($l4 + 1312, $l15);
$l18 = (namespace\__loadI64($l4 + 1016));
namespace\__storeI64($l4 + 1304, $l18);
namespace\__storeI32($l4 + 1300, (namespace\__loadI32($l4 + 1012)));
$l7 = (namespace\__loadI32($l4 + 1008));
namespace\__storeI32($l4 + 1296, $l7);
if ((($l14 < 1))) { goto B517; }
namespace\f64(($l4 + 1864) & 0xFFFFFFFF);
B517:
$l22 = 0;
$l16 = (int)(($l15 < -6917529027641081856));
if ((((($l16) ? (((($l15 >> 56) & 255)) & 31) : $l18) !== 5))) { goto B523; }
$l22 = (int)(((namespace\f21(($l16) ? (($l4 + 1296) & 0xFFFFFFFF) : $l7, 1059418, 5)) === 0));
B523:
if ((($l15 < 1))) { goto B451; }
namespace\f64(($l4 + 1296) & 0xFFFFFFFF);
B451:
if (($l9)) { goto B534; }
$l23 = 0.0;
$l7 = 0;
$l10 = 0;
$l9 = 0;
goto B420;
B534:
$l16 = (($l10 * 12) & 0xFFFFFFFF);
$l24 = ($l2 + 2336) & 0xFFFFFFFF;
$l25 = ((($l4 + 2624) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l8 = ($l20 & 0xFFFFFFFF);
$l26 = (($l4 + 2920) & 0xFFFFFFFF) | 4;
$l27 = (($l4 + 2824) & 0xFFFFFFFF) | 4;
$l28 = (($l4 + 2776) & 0xFFFFFFFF) | 4;
$l29 = (($l4 + 2576) & 0xFFFFFFFF) | 4;
$l14 = $l9;
$l15 = $l10;
$l30 = (\is_int($v64 = $l19 + -2) ? $v64 : namespace\__add64($l19, -2));
$l21 = 0;
$l31 = 0;
$l32 = 0;
$l10 = 0;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B598; }
$t125 = namespace\__loadI64($l0 + 176);
if ((!(($l15 ^ \PHP_INT_MIN) < ($t125 ^ \PHP_INT_MIN)))) { goto B598; }
$l7 = (namespace\__loadI32((((namespace\__loadI32($l0 + 168)) + $l16) & 0xFFFFFFFF)));
if ((($l7 >= $l8))) { goto B597; }
namespace\__store24($l4 + 1840, 0, 165, 1085314);
namespace\__storeI64($l4 + 1232, -5764607523034234880);
namespace\__storeI32($l4 + 1220, 0);
$l7 = ($l13 + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t130 = namespace\__loadI32($l7);
$l18 = (namespace\__loadI64($l7 + 16));
$l17 = (int)(($l18 < -6917529027641081856));
namespace\__storeI32($l4 + 1216, ($l17) ? $l7 : $t130);
$t132 = namespace\__loadI64($l7 + 8);
namespace\__storeI64($l4 + 1224, ($l17) ? (((($l18 >> 56) & 255)) & 31) : $t132);
$l7 = (namespace\f63(($l4 + 1840) & 0xFFFFFFFF, ($l4 + 1216) & 0xFFFFFFFF));
if (((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) < namespace\__s32(0)))) { goto B561; }
F2082::run(($l4 + 984) & 0xFFFFFFFF, $l0, $l15);
$l18 = (namespace\__loadI64($l4 + 1000));
namespace\__storeI64($l4 + 3128, $l18);
namespace\__storeI64($l4 + 3120, (namespace\__loadI64($l4 + 992)));
namespace\__storeI64($l4 + 3112, (namespace\__loadI64($l4 + 984)));
$t138 = $l7;
if ($t138 === 0) { goto B654; } elseif ($t138 === 1) { goto B653; } elseif ($t138 === 2) { goto B640; } elseif ($t138 === 3) { goto B652; } elseif ($t138 === 4) { goto B651; } elseif ($t138 === 5) { goto B650; } elseif ($t138 === 6) { goto B649; } elseif ($t138 === 7) { goto B647; } elseif ($t138 === 8) { goto B648; } elseif ($t138 === 9) { goto B645; } elseif ($t138 === 10) { goto B639; } elseif ($t138 === 11) { goto B638; } elseif ($t138 === 12) { goto B637; } elseif ($t138 === 13) { goto B644; } elseif ($t138 === 14) { goto B643; } elseif ($t138 === 15) { goto B643; } elseif ($t138 === 16) { goto B643; } elseif ($t138 === 17) { goto B643; } elseif ($t138 === 18) { goto B642; } elseif ($t138 === 19) { goto B642; } elseif ($t138 === 20) { goto B636; } elseif ($t138 === 21) { goto B641; } else { goto B635; }
B654:
namespace\f65(($l4 + 368) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 384));
namespace\__storeI64($l4 + 3104, $l18);
$l33 = (namespace\__loadI64($l4 + 376));
namespace\__storeI64($l4 + 3096, $l33);
namespace\__storeI64($l4 + 3088, (namespace\__loadI64($l4 + 368)));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B667; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B667:
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0))) { goto B673; }
if ((((namespace\__loadI64($l2 + 2352)) < 1))) { goto B676; }
namespace\f64($l24);
B676:
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l4 + 3104)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l4 + 3096)));
namespace\__storeI64($l24, (namespace\__loadI64($l4 + 3088)));
goto B561;
B673:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3088) & 0xFFFFFFFF);
goto B561;
B653:
namespace\f65(($l4 + 416) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l33 = (namespace\__loadI64($l4 + 432));
$l18 = (namespace\__loadI64($l4 + 424));
$l7 = (namespace\__loadI32($l4 + 420));
$l17 = (namespace\__loadI32($l4 + 416));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B704; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B704:
namespace\__storeI64($l4 + 1824, $l18);
namespace\__storeI32($l4 + 1820, $l7);
namespace\__storeI32($l4 + 1816, $l17);
namespace\__storeI64($l4 + 1832, $l33);
F284::run(($l4 + 392) & 0xFFFFFFFF, ($l4 + 1816) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 408));
$l34 = (namespace\__loadI64($l4 + 400));
$l17 = (namespace\__loadI32($l4 + 396));
$l7 = (namespace\__loadI32($l4 + 392));
if ((($l33 < 1))) { goto B723; }
namespace\f64(($l4 + 1816) & 0xFFFFFFFF);
B723:
namespace\__storeI32($l4 + 3068, $l17);
namespace\__storeI32($l4 + 3064, $l7);
namespace\__storeI64($l4 + 3080, $l18);
namespace\__storeI64($l4 + 3072, $l34);
$l17 = 0;
$l35 = (int)(($l18 < -6917529027641081856));
$l33 = namespace\__add64((($l35) ? (((($l18 >> 56) & 255)) & 31) : $l34), -3);
if ((((1 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B733; }
$t163 = ($l33 & 0xFFFFFFFF);
if ($t163 === 0) { goto B739; } elseif ($t163 === 1) { goto B738; } else { goto B739; }
B739:
$l7 = ($l35) ? (($l4 + 3064) & 0xFFFFFFFF) : $l7;
if ((((namespace\f21($l7, 1055750, 3)) === 0))) { goto B743; }
if (((namespace\f21($l7, 1053563, 3)))) { goto B733; }
if ((($l18 < 1))) { goto B751; }
namespace\f64(($l4 + 3064) & 0xFFFFFFFF);
B751:
namespace\__storeI3216($l2 + 3128, 0);
$l10 = 1;
goto B561;
B743:
if ((($l18 < 1))) { goto B760; }
namespace\f64(($l4 + 3064) & 0xFFFFFFFF);
B760:
$l10 = 1;
namespace\__storeI3216($l2 + 3128, 1);
goto B561;
B738:
$l17 = (int)(((namespace\f21(($l35) ? (($l4 + 3064) & 0xFFFFFFFF) : $l7, 1054634, 4)) === 0));
B733:
if ((($l18 < 1))) { goto B772; }
namespace\f64(($l4 + 3064) & 0xFFFFFFFF);
B772:
if ((($l17 === 0))) { goto B561; }
$l10 = 1;
namespace\__storeI328($l2 + 3129, 1);
goto B561;
B652:
namespace\f65(($l4 + 576) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l33 = (namespace\__loadI64($l4 + 592));
$l18 = (namespace\__loadI64($l4 + 584));
$l7 = (namespace\__loadI32($l4 + 580));
$l17 = (namespace\__loadI32($l4 + 576));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B792; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B792:
namespace\__storeI64($l4 + 1752, $l18);
namespace\__storeI32($l4 + 1748, $l7);
namespace\__storeI32($l4 + 1744, $l17);
namespace\__storeI64($l4 + 1760, $l33);
F284::run(($l4 + 552) & 0xFFFFFFFF, ($l4 + 1744) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 568));
$l34 = (namespace\__loadI64($l4 + 560));
$l17 = (namespace\__loadI32($l4 + 556));
$l7 = (namespace\__loadI32($l4 + 552));
if ((($l33 < 1))) { goto B811; }
namespace\f64(($l4 + 1744) & 0xFFFFFFFF);
B811:
namespace\__storeI64($l4 + 3008, $l18);
namespace\__storeI64($l4 + 3000, $l34);
namespace\__storeI32($l4 + 2996, $l17);
namespace\__storeI32($l4 + 2992, $l7);
if ((((5 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B568; }
$t185 = ($l30 & 0xFFFFFFFF);
if ($t185 === 0) { goto B824; } elseif ($t185 === 1) { goto B568; } elseif ($t185 === 2) { goto B568; } elseif ($t185 === 3) { goto B823; } elseif ($t185 === 4) { goto B568; } elseif ($t185 === 5) { goto B822; } else { goto B824; }
B824:
if (((namespace\f21($l12, 1053771, 2)))) { goto B568; }
if ((((namespace\__loadI64($l4 + 3152)) < 1))) { goto B831; }
namespace\f64(($l4 + 3136) & 0xFFFFFFFF);
B831:
namespace\__storeI64($l4 + 3152, (namespace\__loadI64($l4 + 3008)));
namespace\__storeI64($l4 + 3144, (namespace\__loadI64($l4 + 3000)));
namespace\__storeI64($l4 + 3136, (namespace\__loadI64($l4 + 2992)));
goto B561;
B823:
if ((((namespace\f21($l12, 1059228, 5)) === 0))) { goto B567; }
goto B568;
B822:
if (((namespace\f21($l12, 1054807, 7)))) { goto B568; }
$l17 = (int)(($l18 < -6917529027641081856));
$l33 = namespace\__add64((($l17) ? (((($l18 >> 56) & 255)) & 31) : $l34), -3);
if ((((3 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B568; }
$l17 = ($l17) ? (($l4 + 2992) & 0xFFFFFFFF) : $l7;
$t198 = ($l33 & 0xFFFFFFFF);
if ($t198 === 0) { goto B860; } elseif ($t198 === 1) { goto B568; } elseif ($t198 === 2) { goto B568; } elseif ($t198 === 3) { goto B859; } else { goto B860; }
B860:
if (((namespace\f21($l17, 1054498, 3)))) { goto B568; }
goto B858;
B859:
if (((namespace\f21($l17, 1055486, 6)))) { goto B568; }
B858:
F2188::run($l3, 1228360, ($l4 + 2992) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2992) & 0xFFFFFFFF);
goto B561;
B651:
namespace\__storeI64($l4 + 1208, -5764607523034234880);
namespace\__storeI64($l4 + 1200, $l19);
namespace\__storeI32($l4 + 1196, 0);
namespace\__storeI32($l4 + 1192, $l12);
if (((namespace\f341(1227808, ($l4 + 1192) & 0xFFFFFFFF)) & 1)) { goto B569; }
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B650:
namespace\__storeI64($l4 + 1184, -5764607523034234880);
namespace\__storeI64($l4 + 1176, $l19);
namespace\__storeI32($l4 + 1172, 0);
namespace\__storeI32($l4 + 1168, $l12);
if (((namespace\f341(1227976, ($l4 + 1168) & 0xFFFFFFFF)) & 1)) { goto B570; }
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B649:
if ((($l19 === 5))) { goto B574; }
goto B573;
B648:
namespace\__storeI64($l4 + 1160, -5764607523034234880);
namespace\__storeI64($l4 + 1152, $l19);
namespace\__storeI32($l4 + 1148, 0);
namespace\__storeI32($l4 + 1144, $l12);
if (((((namespace\f341(1228216, ($l4 + 1144) & 0xFFFFFFFF)) & 1) === 0))) { goto B646; }
goto B575;
B647:
namespace\__storeI64($l4 + 1136, -5764607523034234880);
namespace\__storeI64($l4 + 1128, $l19);
namespace\__storeI32($l4 + 1124, 0);
namespace\__storeI32($l4 + 1120, $l12);
if (((namespace\f341(1227664, ($l4 + 1120) & 0xFFFFFFFF)) & 1)) { goto B575; }
B646:
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B645:
if ((($l19 === 5))) { goto B580; }
if ((($l19 !== 3))) { goto B578; }
if (((namespace\f21($l12, 1057409, 3)))) { goto B578; }
$l23 = 0.0;
goto B579;
B644:
if ((($l19 === 5))) { goto B592; }
goto B591;
B643:
if ((($l19 !== 4))) { goto B949; }
if (((namespace\f21($l12, 1050021, 4)))) { goto B949; }
F2189::run(($l4 + 896) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 912));
$l33 = (namespace\__loadI64($l4 + 904));
$l17 = (namespace\__loadI32($l4 + 900));
$l35 = (namespace\__loadI32($l4 + 896));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B964; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B964:
namespace\__storeI32($l4 + 2604, $l17);
namespace\__storeI32($l4 + 2600, $l35);
namespace\__storeI64($l4 + 2616, $l18);
namespace\__storeI64($l4 + 2608, $l33);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0))) { goto B948; }
$t234 = ($l7 + 4294967282) & 0xFFFFFFFF;
if ($t234 === 0) { goto B946; } elseif ($t234 === 1) { goto B947; } elseif ($t234 === 2) { goto B946; } else { goto B947; }
B949:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B948:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2600) & 0xFFFFFFFF);
goto B561;
B947:
F2188::run($l3, 1227928, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2188::run($l3, 1228192, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2600) & 0xFFFFFFFF);
goto B561;
B946:
F2188::run($l3, 1228288, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2188::run($l3, 1227376, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2600) & 0xFFFFFFFF);
goto B561;
B642:
if ((($l22 === 0))) { goto B1004; }
F2190::run(($l4 + 944) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l33 = (namespace\__loadI64($l4 + 952));
$l18 = (namespace\__loadI64($l4 + 944));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1012; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1012:
if ((($l18 !== 1))) { goto B561; }
namespace\__storeI64($l29, 0);
namespace\__storeI64($l29 + 8, 0);
namespace\__storeI32($l29 + 16, 0);
namespace\__storeI32($l4 + 2576, 1098293);
F2191::run(($l4 + 920) & 0xFFFFFFFF, \unpack('e', \pack('q', $l33))[1]);
namespace\__storeI64($l4 + 1544, (namespace\__loadI64($l4 + 936)));
namespace\__storeI64($l4 + 1536, (namespace\__loadI64($l4 + 928)));
namespace\__storeI64($l4 + 1528, (namespace\__loadI64($l4 + 920)));
namespace\f184(($l4 + 1528) & 0xFFFFFFFF, ($l4 + 2576) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1544)) < 1))) { goto B1032; }
namespace\f64(($l4 + 1528) & 0xFFFFFFFF);
B1032:
namespace\f179(($l4 + 2576) & 0xFFFFFFFF, 1050217, 2, 1879813331);
$l18 = (namespace\__loadI64($l4 + 2592));
if ((($l7 !== 18))) { goto B1003; }
F2188::run($l3, 1228288, ($l4 + 2576) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2188::run($l3, 1227376, ($l4 + 2576) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2576) & 0xFFFFFFFF);
goto B561;
B1004:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B1003:
F2188::run($l3, 1227928, ($l4 + 2576) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2188::run($l3, 1228192, ($l4 + 2576) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2576) & 0xFFFFFFFF);
goto B561;
B641:
if ((($l19 === 4))) { goto B596; }
goto B595;
B640:
if ((($l19 !== 2))) { goto B565; }
if ((((namespace\f21($l12, 1055930, 2)) === 0))) { goto B1068; }
if (((namespace\f21($l12, 1056452, 2)))) { goto B566; }
B1068:
namespace\f65(($l4 + 440) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 456));
namespace\__storeI64($l4 + 1808, $l18);
namespace\__storeI64($l4 + 1800, (namespace\__loadI64($l4 + 448)));
namespace\__storeI64($l4 + 1792, (namespace\__loadI64($l4 + 440)));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1084; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1084:
$l7 = (namespace\f63(1227616, ($l4 + 1792) & 0xFFFFFFFF));
if ((($l18 < 1))) { goto B1092; }
namespace\f64(($l4 + 1792) & 0xFFFFFFFF);
B1092:
if ((($l7 <= 8))) { goto B563; }
$l18 = 0;
$l7 = 1098293;
goto B562;
B639:
if ((((2 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B585; }
$t270 = ($l30 & 0xFFFFFFFF);
if ($t270 === 0) { goto B587; } elseif ($t270 === 1) { goto B585; } elseif ($t270 === 2) { goto B586; } else { goto B587; }
B638:
if ((($l18 < 1))) { goto B1108; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1108:
if ((($l19 !== 2))) { goto B561; }
$l21 = ((int)(((namespace\f21($l12, 1053771, 2)) === 0))) | $l21;
goto B561;
B637:
if ((($l19 !== 2))) { goto B590; }
if (((namespace\f21($l12, 1053771, 2)))) { goto B589; }
goto B588;
B636:
if ((($l18 < 1))) { goto B1126; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1126:
if ((($l19 === 2))) { goto B593; }
goto B561;
B635:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B598:
$l7 = (int)((($l31 & 255) === 1));
$l23 = \unpack('e', \pack('q', $l32))[1];
goto B420;
B597:
namespace\f48(939906665, 219);
namespace\__trap();
B596:
if (((namespace\f21($l12, 1051054, 4)))) { goto B595; }
namespace\f65(($l4 + 960) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 976));
$l33 = (namespace\__loadI64($l4 + 968));
$l7 = (namespace\__loadI32($l4 + 964));
$l17 = (namespace\__loadI32($l4 + 960));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1159; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1159:
namespace\__storeI32($l4 + 2556, $l7);
namespace\__storeI32($l4 + 2552, $l17);
namespace\__storeI64($l4 + 2568, $l18);
namespace\__storeI64($l4 + 2560, $l33);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0))) { goto B594; }
F2188::run($l3, 1228024, ($l4 + 2552) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2552) & 0xFFFFFFFF);
goto B561;
B595:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B594:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2552) & 0xFFFFFFFF);
goto B561;
B593:
if ((((namespace\f21($l12, 1059766, 2)) === 0))) { goto B1187; }
if (((namespace\f21($l12, 1056970, 2)))) { goto B561; }
B1187:
F2188::run($l3, 1227112, 1228120, ($l4 + 3188) & 0xFFFFFFFF);
goto B561;
B592:
if (((namespace\f21($l12, 1059228, 5)))) { goto B591; }
namespace\f65(($l4 + 872) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 888));
$l33 = (namespace\__loadI64($l4 + 880));
$l7 = (namespace\__loadI32($l4 + 876));
$l17 = (namespace\__loadI32($l4 + 872));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1210; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1210:
namespace\__storeI64($l4 + 1560, $l33);
namespace\__storeI32($l4 + 1556, $l7);
namespace\__storeI32($l4 + 1552, $l17);
namespace\__storeI64($l4 + 1568, $l18);
F284::run(($l4 + 848) & 0xFFFFFFFF, ($l4 + 1552) & 0xFFFFFFFF);
$l33 = (namespace\__loadI64($l4 + 864));
$l34 = (namespace\__loadI64($l4 + 856));
$l7 = (namespace\__loadI32($l4 + 852));
$l17 = (namespace\__loadI32($l4 + 848));
if ((($l18 < 1))) { goto B1229; }
namespace\f64(($l4 + 1552) & 0xFFFFFFFF);
B1229:
namespace\__storeI64($l4 + 2688, $l34);
namespace\__storeI32($l4 + 2684, $l7);
namespace\__storeI32($l4 + 2680, $l17);
namespace\__storeI64($l4 + 2696, $l33);
$l7 = (namespace\f341(1227088, ($l4 + 2680) & 0xFFFFFFFF));
if ((($l33 < 1))) { goto B1240; }
namespace\f64(($l4 + 2680) & 0xFFFFFFFF);
B1240:
if (((($l7 & 1) === 0))) { goto B561; }
F2188::run($l3, 1228312, 1227208, ($l4 + 3188) & 0xFFFFFFFF);
F285::run(($l4 + 2624) & 0xFFFFFFFF, $l0, $l1, 1242000);
if ((((namespace\__loadI328U($l4 + 2624)) === 0))) { goto B1249; }
namespace\__storeI64($l4 + 2672, (namespace\__loadI64($l25 + 16)));
namespace\__storeI64($l4 + 2664, (namespace\__loadI64($l25 + 8)));
namespace\__storeI64($l4 + 2656, (namespace\__loadI64($l25)));
$l23 = (F2192::run(($l4 + 2656) & 0xFFFFFFFF, 1.0));
if ((((namespace\__loadI64($l4 + 2672)) < 1))) { goto B1261; }
namespace\f64(($l4 + 2656) & 0xFFFFFFFF);
B1261:
if ((($l23 > (0.0)))) { goto B561; }
B1249:
F2188::run($l3, 1227400, 1229928, ($l4 + 3188) & 0xFFFFFFFF);
goto B561;
B591:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B590:
if ((($l19 !== 4))) { goto B589; }
if ((((namespace\f21($l12, 1051054, 4)) === 0))) { goto B588; }
B589:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B588:
namespace\f65(($l4 + 824) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 840));
$l33 = (namespace\__loadI64($l4 + 832));
$l7 = (namespace\__loadI32($l4 + 828));
$l17 = (namespace\__loadI32($l4 + 824));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1298; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1298:
namespace\__storeI32($l4 + 2708, $l7);
namespace\__storeI32($l4 + 2704, $l17);
namespace\__storeI64($l4 + 2720, $l18);
namespace\__storeI64($l4 + 2712, $l33);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0))) { goto B1308; }
if ((($l19 !== 2))) { goto B1311; }
if (((namespace\f21($l12, 1053771, 2)))) { goto B1311; }
if ((((namespace\__loadI64($l4 + 3176)) < 1))) { goto B1317; }
namespace\f64(($l4 + 3160) & 0xFFFFFFFF);
B1317:
namespace\__storeI64($l4 + 3176, (namespace\__loadI64($l4 + 2720)));
namespace\__storeI64($l4 + 3168, (namespace\__loadI64($l4 + 2712)));
namespace\__storeI64($l4 + 3160, (namespace\__loadI64($l4 + 2704)));
goto B561;
B1311:
F2188::run($l3, 1246208, ($l4 + 2704) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2704) & 0xFFFFFFFF);
goto B561;
B1308:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2704) & 0xFFFFFFFF);
goto B561;
B587:
if ((((namespace\f21($l12, 1053771, 2)) === 0))) { goto B581; }
goto B585;
B586:
if (((namespace\f21($l12, 1051054, 4)))) { goto B585; }
namespace\f65(($l4 + 800) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 816));
$l33 = (namespace\__loadI64($l4 + 808));
$l7 = (namespace\__loadI32($l4 + 804));
$l17 = (namespace\__loadI32($l4 + 800));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1359; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1359:
namespace\__storeI32($l4 + 2756, $l7);
namespace\__storeI32($l4 + 2752, $l17);
namespace\__storeI64($l4 + 2768, $l18);
namespace\__storeI64($l4 + 2760, $l33);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0))) { goto B584; }
$l7 = 1;
if (((namespace\f66(($l4 + 2752) & 0xFFFFFFFF, 1235976)) & 1)) { goto B1372; }
$l7 = (namespace\f66(($l4 + 2752) & 0xFFFFFFFF, 1233424));
B1372:
$l18 = (F1066::run(($l4 + 2752) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l4 + 2768)) < 1))) { goto B1381; }
namespace\f64(($l4 + 2752) & 0xFFFFFFFF);
B1381:
if (((($l18 & 255) !== 1))) { goto B561; }
$l18 = $l18 >> (32 & 63);
$l18 = ($l7 & 1) ? ((\is_int($v64 = $l18 + 3) ? $v64 : namespace\__add64($l18, 3))) : $l18;
if ((($l18 <= 6))) { goto B583; }
$l18 = 9;
$l7 = 1059304;
goto B582;
B585:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B584:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2752) & 0xFFFFFFFF);
goto B561;
B583:
$l7 = (((((($l18 > 1)) ? $l18 : 1) & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$l18 = (namespace\__loadI64((($l7 << (3 & 31)) & 0xFFFFFFFF) + 1228624));
$l7 = (namespace\__loadI32((($l7 << (2 & 31)) & 0xFFFFFFFF) + 1228600));
B582:
namespace\__store24($l4 + 2728, 0, $l18, $l7);
F2188::run($l3, 1227736, ($l4 + 2728) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
goto B561;
B581:
namespace\f65(($l4 + 776) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 792));
$l33 = (namespace\__loadI64($l4 + 784));
$l7 = (namespace\__loadI32($l4 + 780));
$l17 = (namespace\__loadI32($l4 + 776));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1429; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1429:
namespace\__storeI64($l4 + 1592, $l18);
namespace\__storeI64($l4 + 1584, $l33);
namespace\__storeI32($l4 + 1580, $l7);
namespace\__storeI32($l4 + 1576, $l17);
F925::run(($l4 + 760) & 0xFFFFFFFF, ($l4 + 1576) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 768));
$l33 = (namespace\__loadI64($l4 + 760));
if ((((namespace\__loadI64($l4 + 1592)) < 1))) { goto B1444; }
namespace\f64(($l4 + 1576) & 0xFFFFFFFF);
B1444:
$l7 = ((int)(($l33 === 1))) & ((int)(((\unpack('e', \pack('q', $l18))[1]) > (0.0))));
$l32 = ($l7) ? $l18 : $l32;
$l31 = ($l7) ? 1 : $l31;
goto B561;
B580:
if (((namespace\f21($l12, 1059228, 5)))) { goto B578; }
$l23 = 1.0;
B579:
$l23 = (F2192::run(($l4 + 3112) & 0xFFFFFFFF, $l23));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1462; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1462:
if (((((int)(($l23 > (0.0)))) === 0))) { goto B561; }
namespace\__storeI64($l28, 0);
namespace\__storeI64($l28 + 8, 0);
namespace\__storeI32($l28 + 16, 0);
namespace\__storeI32($l4 + 2776, 1098293);
F2191::run(($l4 + 736) & 0xFFFFFFFF, $l23);
namespace\__storeI64($l4 + 1640, (namespace\__loadI64($l4 + 752)));
namespace\__storeI64($l4 + 1632, (namespace\__loadI64($l4 + 744)));
namespace\__storeI64($l4 + 1624, (namespace\__loadI64($l4 + 736)));
namespace\f184(($l4 + 1624) & 0xFFFFFFFF, ($l4 + 2776) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1640)) < 1))) { goto B1482; }
namespace\f64(($l4 + 1624) & 0xFFFFFFFF);
B1482:
namespace\f179(($l4 + 2776) & 0xFFFFFFFF, 1050217, 2, 1879813331);
F2188::run($l3, 1227568, ($l4 + 2776) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2792)) < 1))) { goto B1490; }
namespace\f64(($l4 + 2776) & 0xFFFFFFFF);
B1490:
if ((($l19 !== 5))) { goto B577; }
if (((namespace\f21($l12, 1059228, 5)))) { goto B577; }
$l18 = 6;
$l7 = 1052009;
goto B576;
B578:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B577:
$l18 = 5;
$l7 = 1059994;
B576:
namespace\__store24($l4 + 1600, 0, $l18, $l7);
F2188::run($l3, 1227400, ($l4 + 1600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
goto B561;
B575:
F2189::run(($l4 + 712) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 728));
$l33 = (namespace\__loadI64($l4 + 720));
$l17 = (namespace\__loadI32($l4 + 716));
$l35 = (namespace\__loadI32($l4 + 712));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1529; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1529:
namespace\__storeI32($l4 + 2804, $l17);
namespace\__storeI32($l4 + 2800, $l35);
namespace\__storeI64($l4 + 2816, $l18);
namespace\__storeI64($l4 + 2808, $l33);
if (((((int)((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0))) === 0))) { goto B1539; }
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2800) & 0xFFFFFFFF);
goto B561;
B1539:
namespace\__storeI64($l4 + 1664, 0);
namespace\__storeI32($l4 + 1652, 0);
$l7 = (int)(($l7 === 7));
namespace\__storeI64($l4 + 1656, ($l7) ? 5 : 6);
namespace\__storeI32($l4 + 1648, ($l7) ? 1056909 : 1051888);
F2188::run($l3, ($l4 + 1648) & 0xFFFFFFFF, ($l4 + 2800) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2800) & 0xFFFFFFFF);
goto B561;
B574:
if (((namespace\f21($l12, 1059228, 5)))) { goto B573; }
namespace\f65(($l4 + 688) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 704));
$l33 = (namespace\__loadI64($l4 + 696));
$l7 = (namespace\__loadI32($l4 + 692));
$l17 = (namespace\__loadI32($l4 + 688));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1570; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1570:
namespace\__storeI64($l4 + 2864, $l18);
namespace\__storeI64($l4 + 2856, $l33);
namespace\__storeI32($l4 + 2852, $l7);
namespace\__storeI32($l4 + 2848, $l17);
F925::run(($l4 + 672) & 0xFFFFFFFF, ($l4 + 2848) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 672)) !== 1))) { goto B572; }
$t412 = namespace\__loadI64($l4 + 680);
if (((((int)(((\unpack('e', \pack('q', $t412))[1]) >= (0.0)))) === 0))) { goto B571; }
namespace\__storeI64($l27, 0);
namespace\__storeI64($l27 + 8, 0);
namespace\__storeI32($l27 + 16, 0);
namespace\__storeI32($l4 + 2824, 1098293);
namespace\f184(($l4 + 2848) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2864)) < 1))) { goto B1592; }
namespace\f64(($l4 + 2848) & 0xFFFFFFFF);
B1592:
namespace\f179(($l4 + 2824) & 0xFFFFFFFF, 1050217, 2, 1879813331);
F2188::run($l3, 1227184, ($l4 + 2824) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2840)) < 1))) { goto B561; }
namespace\f64(($l4 + 2824) & 0xFFFFFFFF);
goto B561;
B573:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B572:
if ((((namespace\__loadI64($l4 + 2864)) < 1))) { goto B561; }
namespace\f64(($l4 + 2848) & 0xFFFFFFFF);
goto B561;
B571:
if ((((namespace\__loadI64($l4 + 2864)) < 1))) { goto B561; }
namespace\f64(($l4 + 2848) & 0xFFFFFFFF);
goto B561;
B570:
namespace\f65(($l4 + 648) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 664));
$l33 = (namespace\__loadI64($l4 + 656));
$l7 = (namespace\__loadI32($l4 + 652));
$l17 = (namespace\__loadI32($l4 + 648));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1632; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1632:
namespace\__storeI32($l4 + 2876, $l7);
namespace\__storeI32($l4 + 2872, $l17);
namespace\__storeI64($l4 + 2888, $l18);
namespace\__storeI64($l4 + 2880, $l33);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0))) { goto B1642; }
F2188::run($l3, 1227880, ($l4 + 2872) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2872) & 0xFFFFFFFF);
goto B561;
B1642:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2872) & 0xFFFFFFFF);
goto B561;
B569:
namespace\f65(($l4 + 624) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 640));
$l33 = (namespace\__loadI64($l4 + 632));
$l7 = (namespace\__loadI32($l4 + 628));
$l17 = (namespace\__loadI32($l4 + 624));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1665; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1665:
namespace\__storeI64($l4 + 1680, $l33);
namespace\__storeI32($l4 + 1676, $l7);
namespace\__storeI32($l4 + 1672, $l17);
namespace\__storeI64($l4 + 1688, $l18);
F284::run(($l4 + 600) & 0xFFFFFFFF, ($l4 + 1672) & 0xFFFFFFFF);
$l33 = (namespace\__loadI64($l4 + 616));
$l34 = (namespace\__loadI64($l4 + 608));
$l7 = (namespace\__loadI32($l4 + 604));
$l17 = (namespace\__loadI32($l4 + 600));
if ((($l18 < 1))) { goto B1684; }
namespace\f64(($l4 + 1672) & 0xFFFFFFFF);
B1684:
namespace\__storeI64($l4 + 2912, $l33);
namespace\__storeI64($l4 + 2904, $l34);
namespace\__storeI32($l4 + 2900, $l7);
namespace\__storeI32($l4 + 2896, $l17);
if (((((namespace\f341(1227136, ($l4 + 2896) & 0xFFFFFFFF)) & 1) === 0))) { goto B1693; }
F2188::run($l3, 1228264, ($l4 + 2896) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$l9 = 1;
if ((($l33 < 1))) { goto B561; }
namespace\f64(($l4 + 2896) & 0xFFFFFFFF);
goto B561;
B1693:
if ((($l33 < 1))) { goto B561; }
namespace\f64(($l4 + 2896) & 0xFFFFFFFF);
goto B561;
B568:
if ((($l22 === 0))) { goto B1721; }
$l36 = (namespace\f63(1227496, ($l4 + 2992) & 0xFFFFFFFF));
if ((($l18 < 1))) { goto B1726; }
namespace\f64(($l4 + 2992) & 0xFFFFFFFF);
B1726:
$l37 = 1098293;
$l33 = 0;
$l35 = 1;
$l7 = 1059021;
$l18 = 6;
$l38 = 0;
$l17 = 0;
$t450 = $l36;
if ($t450 === 0) { goto B1719; } elseif ($t450 === 1) { goto B1718; } elseif ($t450 === 2) { goto B1717; } elseif ($t450 === 3) { goto B1716; } elseif ($t450 === 4) { goto B1709; } elseif ($t450 === 5) { goto B1709; } elseif ($t450 === 6) { goto B1709; } elseif ($t450 === 7) { goto B1720; } elseif ($t450 === 8) { goto B1720; } elseif ($t450 === 9) { goto B1715; } elseif ($t450 === 10) { goto B1714; } else { goto B1713; }
B1721:
$l17 = (int)(($l18 < -6917529027641081856));
if ((((($l17) ? (((($l18 >> 56) & 255)) & 31) : $l34) !== 6))) { goto B1712; }
if (((namespace\f21(($l17) ? (($l4 + 2992) & 0xFFFFFFFF) : $l7, 1053886, 6)))) { goto B1712; }
if ((($l18 < 1))) { goto B1747; }
namespace\f64(($l4 + 2992) & 0xFFFFFFFF);
B1747:
F2188::run($l3, 1227328, 1227904, ($l4 + 3188) & 0xFFFFFFFF);
goto B561;
B1720:
$l7 = 1058608;
goto B1710;
B1719:
$l37 = 1051993;
$l33 = 4;
goto B1711;
B1718:
$l37 = 1051824;
$l33 = 5;
goto B1711;
B1717:
$l7 = 1054498;
$l18 = 3;
$l17 = 0;
goto B1709;
B1716:
$l7 = 1059004;
$l18 = 23;
$l17 = 1;
$l35 = 1;
goto B1709;
B1715:
$l7 = 1054470;
goto B1710;
B1714:
$l7 = 1055486;
$l17 = 0;
goto B1709;
B1713:
$l7 = 1098293;
$l18 = 0;
$l35 = 1;
$l17 = 0;
$l38 = 1;
$l33 = 0;
$l37 = 1098293;
goto B1709;
B1712:
if (((((namespace\f341(1227520, ($l4 + 2992) & 0xFFFFFFFF)) & 1) === 0))) { goto B1793; }
F2188::run($l3, 1227328, ($l4 + 2992) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2992) & 0xFFFFFFFF);
goto B561;
B1793:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2992) & 0xFFFFFFFF);
goto B561;
B1711:
$l7 = 1054498;
$l18 = 3;
$l17 = 0;
$l38 = 0;
$l35 = 0;
goto B1709;
B1710:
$l18 = 8;
$l17 = 0;
B1709:
namespace\__store24($l4 + 2968, 0, $l33, $l37);
namespace\__store24($l4 + 2944, 0, $l18, $l7);
if (($l35)) { goto B1826; }
F2188::run($l3, 1227256, ($l4 + 2968) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
B1826:
if ((($l17 === 0))) { goto B1833; }
if (((namespace\f21($l7, 1059004, 23)))) { goto B1833; }
F285::run(($l4 + 1264) & 0xFFFFFFFF, $l0, $l1, 1241232);
if (((namespace\__loadI328U($l4 + 1264)))) { goto B1832; }
$l18 = 0;
$l7 = 0;
$l17 = 1098293;
$l33 = 0;
goto B1831;
B1833:
if (($l38)) { goto B561; }
F2188::run($l3, 1228264, ($l4 + 2944) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
goto B561;
B1832:
$l33 = (namespace\__loadI64($l4 + 1288));
$l18 = (namespace\__loadI64($l4 + 1280));
$l7 = (namespace\__loadI32($l4 + 1276));
$l17 = (namespace\__loadI32($l4 + 1272));
B1831:
namespace\__zero24($l4 + 1272);
namespace\__storeI64($l4 + 1264, 0);
namespace\__storeI64($l4 + 1736, $l33);
namespace\__storeI64($l4 + 1728, $l18);
namespace\__storeI32($l4 + 1724, $l7);
namespace\__storeI32($l4 + 1720, $l17);
F2190::run(($l4 + 536) & 0xFFFFFFFF, ($l4 + 1720) & 0xFFFFFFFF);
$l33 = (namespace\__loadI64($l4 + 544));
$l18 = (namespace\__loadI64($l4 + 536));
if ((((namespace\__loadI64($l4 + 1736)) < 1))) { goto B1876; }
namespace\f64(($l4 + 1720) & 0xFFFFFFFF);
B1876:
if ((($l18 !== 1))) { goto B1882; }
namespace\__storeI64($l26, 0);
namespace\__storeI64($l26 + 8, 0);
namespace\__storeI32($l26 + 16, 0);
namespace\__storeI32($l4 + 2920, 1098293);
F2191::run(($l4 + 512) & 0xFFFFFFFF, ((\unpack('e', \pack('q', $l33))[1]) * (-0.5)) + (0.0));
namespace\__storeI64($l4 + 1712, (namespace\__loadI64($l4 + 528)));
namespace\__storeI64($l4 + 1704, (namespace\__loadI64($l4 + 520)));
namespace\__storeI64($l4 + 1696, (namespace\__loadI64($l4 + 512)));
namespace\f184(($l4 + 1696) & 0xFFFFFFFF, ($l4 + 2920) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1712)) < 1))) { goto B1897; }
namespace\f64(($l4 + 1696) & 0xFFFFFFFF);
B1897:
namespace\f179(($l4 + 2920) & 0xFFFFFFFF, 1050217, 2, 1879813331);
F2188::run($l3, 1228264, ($l4 + 2920) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2936)) < 1))) { goto B561; }
namespace\f64(($l4 + 2920) & 0xFFFFFFFF);
goto B561;
B1882:
F2188::run($l3, 1228264, 1248104, ($l4 + 3188) & 0xFFFFFFFF);
goto B561;
B567:
$l17 = (int)(($l18 < -6917529027641081856));
$l33 = namespace\__add64((($l17) ? (((($l18 >> 56) & 255)) & 31) : $l34), -4);
if ((((2 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B1914; }
$l7 = ($l17) ? (($l4 + 2992) & 0xFFFFFFFF) : $l7;
$t483 = ($l33 & 0xFFFFFFFF);
if ($t483 === 0) { goto B1921; } elseif ($t483 === 1) { goto B1922; } elseif ($t483 === 2) { goto B1923; } else { goto B1921; }
B1923:
if (((namespace\f21($l7, 1053886, 6)))) { goto B1914; }
if ((($l18 < 1))) { goto B1930; }
namespace\f64(($l4 + 2992) & 0xFFFFFFFF);
B1930:
F2188::run($l3, 1228288, 1227544, ($l4 + 3188) & 0xFFFFFFFF);
F2188::run($l3, 1227376, 1227544, ($l4 + 3188) & 0xFFFFFFFF);
goto B561;
B1922:
if ((((namespace\f21($l7, 1051824, 5)) === 0))) { goto B1920; }
goto B1914;
B1921:
if (((namespace\f21($l7, 1051993, 4)))) { goto B1914; }
B1920:
F2188::run($l3, 1227256, ($l4 + 2992) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2992) & 0xFFFFFFFF);
goto B561;
B1914:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2992) & 0xFFFFFFFF);
goto B561;
B566:
if ((((namespace\f21($l12, 1055747, 2)) === 0))) { goto B564; }
B565:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B564:
namespace\f65(($l4 + 488) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l33 = (namespace\__loadI64($l4 + 504));
$l18 = (namespace\__loadI64($l4 + 496));
$l7 = (namespace\__loadI32($l4 + 492));
$l17 = (namespace\__loadI32($l4 + 488));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1977; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1977:
namespace\__storeI64($l4 + 1776, $l18);
namespace\__storeI32($l4 + 1772, $l7);
namespace\__storeI32($l4 + 1768, $l17);
namespace\__storeI64($l4 + 1784, $l33);
F284::run(($l4 + 464) & 0xFFFFFFFF, ($l4 + 1768) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 480));
$l34 = (namespace\__loadI64($l4 + 472));
$l7 = (namespace\__loadI32($l4 + 468));
$l17 = (namespace\__loadI32($l4 + 464));
if ((($l33 < 1))) { goto B1996; }
namespace\f64(($l4 + 1768) & 0xFFFFFFFF);
B1996:
namespace\__storeI64($l4 + 3032, $l18);
namespace\__storeI64($l4 + 3024, $l34);
namespace\__storeI32($l4 + 3020, $l7);
namespace\__storeI32($l4 + 3016, $l17);
if (((((namespace\f341(1227832, ($l4 + 3016) & 0xFFFFFFFF)) & 1) === 0))) { goto B2005; }
F2188::run($l3, 1228096, ($l4 + 3016) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3016) & 0xFFFFFFFF);
goto B561;
B2005:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3016) & 0xFFFFFFFF);
goto B561;
B563:
$l18 = (namespace\__loadI64((($l7 << (3 & 31)) & 0xFFFFFFFF) + 1228528));
$l7 = (namespace\__loadI32((($l7 << (2 & 31)) & 0xFFFFFFFF) + 1228492));
B562:
namespace\__storeI64($l4 + 3056, 0);
namespace\__storeI32($l4 + 3044, 0);
namespace\__storeI32($l4 + 3040, $l7);
namespace\__storeI64($l4 + 3048, $l18);
if ((($l18 === 0))) { goto B561; }
F2188::run($l3, 1228096, ($l4 + 3040) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
B561:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l16 = ($l16 + 12) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
continue 1;
}
B421:
namespace\f48(939906665, 145);
namespace\__trap();
B420:
if ((($l19 !== 2))) { goto B2048; }
if (((namespace\f21($l12, 1053771, 2)))) { goto B2048; }
$l15 = (namespace\__loadI64($l4 + 3176));
$t518 = namespace\__loadI64($l4 + 3168);
$l14 = (($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t518;
if (((((((int)(($l14 !== 0))) | $l21) & 1) === 0))) { goto B2047; }
if ((($l14 === 0))) { goto B2046; }
$l14 = (namespace\__loadI64($l4 + 3176));
namespace\__storeI64($l4 + 2072, $l14);
namespace\__storeI64($l4 + 2064, (namespace\__loadI64($l4 + 3168)));
namespace\__storeI64($l4 + 2056, (namespace\__loadI64($l4 + 3160)));
if ((($l14 > 0))) { goto B2070; }
if ((($l14 !== -5764607523034234880))) { goto B2069; }
B2070:
namespace\f115(($l4 + 2056) & 0xFFFFFFFF);
B2069:
if ((($l15 < 1))) { goto B2045; }
namespace\f64(($l4 + 3160) & 0xFFFFFFFF);
goto B2045;
B2048:
if ((((namespace\__loadI64($l4 + 3152)) < 1))) { goto B2083; }
namespace\f64(($l4 + 3136) & 0xFFFFFFFF);
B2083:
if ((((namespace\__loadI64($l4 + 3176)) < 1))) { goto B2089; }
namespace\f64(($l4 + 3160) & 0xFFFFFFFF);
B2089:
$l7 = 0;
if ((($l19 !== 3))) { goto B2042; }
$l7 = 1;
if (((((int)(((namespace\f21($l12, 1056468, 3)) !== 0))) | $l10) & 1)) { goto B2042; }
$l7 = 1;
namespace\__storeI328($l2 + 3129, 1);
goto B2042;
B2047:
if ((($l15 < 1))) { goto B2043; }
$l16 = ($l4 + 3160) & 0xFFFFFFFF;
goto B2044;
B2046:
if ((($l15 < 1))) { goto B2111; }
namespace\f64(($l4 + 3160) & 0xFFFFFFFF);
B2111:
namespace\__store24($l4 + 2056, 0, 7, 1089221);
B2045:
namespace\__storeI64($l4 + 2544, (namespace\__loadI64($l4 + 2072)));
namespace\__storeI64($l4 + 2536, (namespace\__loadI64($l4 + 2064)));
namespace\__storeI64($l4 + 2528, (namespace\__loadI64($l4 + 2056)));
F2188::run($l3, 1227400, 1227448, ($l4 + 3188) & 0xFFFFFFFF);
F2188::run($l3, 1227712, ($l4 + 2056) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2188::run($l3, 1227880, ($l4 + 2056) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2544)) < 1))) { goto B2043; }
$l16 = ($l4 + 2528) & 0xFFFFFFFF;
B2044:
namespace\f64($l16);
B2043:
if ((($l7 === 0))) { goto B2137; }
if (((((int)(($l23 <= (1.0)))) === 0))) { goto B2140; }
F2188::run($l3, 1228072, 1227760, ($l4 + 3188) & 0xFFFFFFFF);
goto B2137;
B2140:
namespace\__storeI64($l4 + 2508, 0);
namespace\__storeI32($l4 + 2504, 1098293);
namespace\__storeI64($l4 + 2516, 0);
namespace\__storeI32($l4 + 2524, 0);
F2191::run(($l4 + 344) & 0xFFFFFFFF, $l23 + (-2.0));
namespace\__storeI64($l4 + 1520, (namespace\__loadI64($l4 + 360)));
namespace\__storeI64($l4 + 1512, (namespace\__loadI64($l4 + 352)));
namespace\__storeI64($l4 + 1504, (namespace\__loadI64($l4 + 344)));
namespace\f184(($l4 + 1504) & 0xFFFFFFFF, ($l4 + 2504) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1520)) < 1))) { goto B2158; }
namespace\f64(($l4 + 1504) & 0xFFFFFFFF);
B2158:
namespace\f179(($l4 + 2504) & 0xFFFFFFFF, 1050217, 2, 1879813331);
F2188::run($l3, 1241232, ($l4 + 2504) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2520)) < 1))) { goto B2137; }
namespace\f64(($l4 + 2504) & 0xFFFFFFFF);
B2137:
$l15 = (namespace\__loadI64($l4 + 3152));
$t551 = namespace\__loadI64($l4 + 3144);
$l18 = (($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t551;
$l14 = (\is_int($v64 = $l18 + -4) ? $v64 : namespace\__add64($l18, -4));
if ((((2 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2173; }
$t553 = ($l14 & 0xFFFFFFFF);
if ($t553 === 0) { goto B2183; } elseif ($t553 === 1) { goto B2182; } elseif ($t553 === 2) { goto B2181; } else { goto B2183; }
B2183:
$l7 = (namespace\__loadI32($l4 + 3136));
if (((namespace\f21((($l15 < -6917529027641081856)) ? (($l4 + 3136) & 0xFFFFFFFF) : $l7, 1051993, 4)))) { goto B2173; }
$l14 = 3;
$l17 = 1050216;
goto B2171;
B2182:
$l7 = (namespace\__loadI32($l4 + 3136));
if (((namespace\f21((($l15 < -6917529027641081856)) ? (($l4 + 3136) & 0xFFFFFFFF) : $l7, 1051824, 5)))) { goto B2173; }
goto B2172;
B2181:
$l7 = (namespace\__loadI32($l4 + 3136));
if ((((namespace\f21((($l15 < -6917529027641081856)) ? (($l4 + 3136) & 0xFFFFFFFF) : $l7, 1053886, 6)) === 0))) { goto B2172; }
B2173:
$l7 = 0;
if ((($l15 < 1))) { goto B2042; }
namespace\f64(($l4 + 3136) & 0xFFFFFFFF);
goto B2042;
B2172:
$l14 = 4;
$l17 = 1054634;
B2171:
namespace\__storeI64($l4 + 1496, 0);
namespace\__storeI64($l4 + 1488, $l14);
$l16 = 0;
namespace\__storeI32($l4 + 1484, 0);
namespace\__storeI32($l4 + 1480, $l17);
F2188::run($l3, 1228288, ($l4 + 1480) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 !== 5))) { goto B2224; }
$l16 = (int)(((namespace\f21((($l15 < -6917529027641081856)) ? (($l4 + 3136) & 0xFFFFFFFF) : $l7, 1051824, 5)) === 0));
B2224:
if ((($l15 < 1))) { goto B2230; }
namespace\f64(($l4 + 3136) & 0xFFFFFFFF);
B2230:
namespace\__storeI64($l4 + 1472, 0);
$l7 = 0;
namespace\__storeI32($l4 + 1460, 0);
namespace\__storeI64($l4 + 1464, ($l16) ? 3 : 4);
namespace\__storeI32($l4 + 1456, ($l16) ? 1050216 : 1054634);
F2188::run($l3, 1227376, ($l4 + 1456) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
B2042:
if (((($l10 & 1) === 0))) { goto B2242; }
if ((($l7 === 0))) { goto B2245; }
if ((((namespace\f21($l12, 1056468, 3)) === 0))) { goto B2242; }
if ((((namespace\f21($l12, 1054711, 3)) === 0))) { goto B2242; }
B2245:
if ((($l19 !== 6))) { goto B2255; }
if ((((namespace\f21($l12, 1050565, 6)) === 0))) { goto B207; }
B2255:
F2188::run($l3, 1227784, 1227952, ($l4 + 3188) & 0xFFFFFFFF);
B2242:
if ((($l19 !== 2))) { goto B2266; }
if ((((namespace\f21($l12, 1059766, 2)) === 0))) { goto B2265; }
if ((((namespace\f21($l12, 1056970, 2)) === 0))) { goto B2265; }
if ((((namespace\__loadI6416U($l12)) !== 29300))) { goto B207; }
goto B2264;
B2266:
if ((($l19 !== 5))) { goto B207; }
$t584 = namespace\__loadI6432U((($l12 + 1) & 0xFFFFFFFF));
$t585 = namespace\__loadI6432U($l12);
$l15 = ($t584 << (32 & 63)) | $t585;
if ((($l15 === 7233173975518767220))) { goto B2264; }
if ((($l15 === 8390047116561442420))) { goto B2264; }
if ((($l15 !== 8747238844642845300))) { goto B207; }
goto B2264;
B2265:
$l12 = ($l4 + 2456) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 4294967295))) { goto B207; }
if ((($l16 > 3))) { goto B207; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B2304; }
$l7 = ($l6 + ((($l11 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7 + 26)) !== 1))) { goto B207; }
$l17 = (namespace\__loadI3216U($l7 + 24));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B2303; }
$l8 = (namespace\__loadI32($l7));
$l7 = ($l13 + ((($l17 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t597 = namespace\__loadI32($l7);
$l15 = (namespace\__loadI64($l7 + 16));
$l17 = (int)(($l15 < -6917529027641081856));
$l1 = ($l17) ? $l7 : $t597;
$t599 = namespace\__loadI64($l7 + 8);
$l15 = ($l17) ? (((($l15 >> 56) & 255)) & 31) : $t599;
$l7 = 1;
if (($l9 & 1)) { goto B2301; }
namespace\__storeI64($l4 + 1112, -5764607523034234880);
namespace\__storeI64($l4 + 1104, $l15);
namespace\__storeI32($l4 + 1100, 0);
namespace\__storeI32($l4 + 1096, $l1);
if (((((namespace\f341(1228168, ($l4 + 1096) & 0xFFFFFFFF)) & 1) === 0))) { goto B2302; }
F285::run(($l4 + 2448) & 0xFFFFFFFF, $l0, $l11, 1227856);
if ((((namespace\__loadI328U($l4 + 2448)) === 0))) { goto B2302; }
namespace\__storeI64($l4 + 2496, (namespace\__loadI64($l12 + 16)));
namespace\__storeI64($l4 + 2488, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l4 + 2480, (namespace\__loadI64($l12)));
namespace\f65(($l4 + 272) & 0xFFFFFFFF, ($l4 + 2480) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l4 + 288));
$l18 = (namespace\__loadI64($l4 + 280));
$l17 = (namespace\__loadI32($l4 + 276));
$l9 = (namespace\__loadI32($l4 + 272));
if ((((namespace\__loadI64($l4 + 2496)) < 1))) { goto B2354; }
namespace\f64(($l4 + 2480) & 0xFFFFFFFF);
B2354:
namespace\__storeI64($l4 + 1440, $l18);
namespace\__storeI32($l4 + 1436, $l17);
namespace\__storeI32($l4 + 1432, $l9);
namespace\__storeI64($l4 + 1448, $l14);
F284::run(($l4 + 248) & 0xFFFFFFFF, ($l4 + 1432) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 264));
$l19 = (namespace\__loadI64($l4 + 256));
$l17 = (namespace\__loadI32($l4 + 252));
$l9 = (namespace\__loadI32($l4 + 248));
if ((($l14 < 1))) { goto B2373; }
namespace\f64(($l4 + 1432) & 0xFFFFFFFF);
B2373:
namespace\__storeI64($l4 + 2440, $l18);
namespace\__storeI64($l4 + 2432, $l19);
namespace\__storeI32($l4 + 2428, $l17);
namespace\__storeI32($l4 + 2424, $l9);
$l17 = (namespace\f341(1227136, ($l4 + 2424) & 0xFFFFFFFF));
if (((($l17 & 1) === 0))) { goto B2383; }
F2188::run($l3, 1228264, ($l4 + 2424) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 >= 1))) { goto B2382; }
goto B2301;
B2383:
$l7 = 0;
if ((($l18 < 1))) { goto B2301; }
B2382:
namespace\f64(($l4 + 2424) & 0xFFFFFFFF);
$l7 = $l17;
goto B2301;
B2304:
namespace\f48(939906665, 1143);
namespace\__trap();
B2303:
namespace\f48(939906665, 1158);
namespace\__trap();
B2302:
$l7 = 0;
B2301:
if ((($l15 !== 5))) { goto B2410; }
if ((((namespace\f21($l1, 1059228, 5)) === 0))) { goto B2409; }
B2410:
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l9 = $l7;
$l11 = $l8;
continue 1;
B2409:
break;
}
F285::run(($l4 + 2368) & 0xFFFFFFFF, $l0, $l11, 1227280);
if ((((namespace\__loadI328U($l4 + 2368)) === 0))) { goto B2425; }
namespace\__storeI64($l4 + 2416, (namespace\__loadI64($l4 + 2392)));
namespace\__storeI64($l4 + 2408, (namespace\__loadI64($l4 + 2384)));
namespace\__storeI64($l4 + 2400, (namespace\__loadI64($l4 + 2376)));
namespace\f65(($l4 + 224) & 0xFFFFFFFF, ($l4 + 2400) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 2360, (namespace\__loadI64($l4 + 240)));
namespace\__storeI64($l4 + 2352, (namespace\__loadI64($l4 + 232)));
namespace\__storeI64($l4 + 2344, (namespace\__loadI64($l4 + 224)));
if ((((namespace\__loadI64($l4 + 2416)) < 1))) { goto B2442; }
namespace\f64(($l4 + 2400) & 0xFFFFFFFF);
B2442:
if (((namespace\f923(($l4 + 2344) & 0xFFFFFFFF, 1227640)) & 1)) { goto B2450; }
if (((namespace\f923(($l4 + 2344) & 0xFFFFFFFF, 1227592)) & 1)) { goto B2450; }
if (((((namespace\f923(($l4 + 2344) & 0xFFFFFFFF, 1247528)) & 1) === 0))) { goto B2449; }
B2450:
F2188::run($l3, 1246088, ($l4 + 2344) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2360)) < 1))) { goto B2425; }
$l7 = ($l4 + 2344) & 0xFFFFFFFF;
goto B2448;
B2449:
F925::run(($l4 + 208) & 0xFFFFFFFF, ($l4 + 2344) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 208)) !== 1))) { goto B2470; }
$t646 = namespace\__loadI64($l4 + 216);
if (((((int)(((\unpack('e', \pack('q', $t646))[1]) >= (0.0)))) === 0))) { goto B2469; }
namespace\__storeI64($l4 + 2324, 0);
namespace\__storeI32($l4 + 2320, 1098293);
namespace\__storeI64($l4 + 2332, 0);
namespace\__storeI32($l4 + 2340, 0);
namespace\f184(($l4 + 2344) & 0xFFFFFFFF, ($l4 + 2320) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2360)) < 1))) { goto B2482; }
namespace\f64(($l4 + 2344) & 0xFFFFFFFF);
B2482:
namespace\f179(($l4 + 2320) & 0xFFFFFFFF, 1050217, 2, 1879813331);
F2188::run($l3, 1246088, ($l4 + 2320) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2336)) < 1))) { goto B2425; }
$l7 = ($l4 + 2320) & 0xFFFFFFFF;
goto B2448;
B2470:
if ((((namespace\__loadI64($l4 + 2360)) < 1))) { goto B2425; }
$l7 = ($l4 + 2344) & 0xFFFFFFFF;
goto B2448;
B2469:
if ((((namespace\__loadI64($l4 + 2360)) < 1))) { goto B2425; }
$l7 = ($l4 + 2344) & 0xFFFFFFFF;
B2448:
namespace\f64($l7);
B2425:
F285::run(($l4 + 2264) & 0xFFFFFFFF, $l0, $l11, 1242000);
if ((((namespace\__loadI328U($l4 + 2264)) === 0))) { goto B2510; }
namespace\__storeI64($l4 + 2312, (namespace\__loadI64($l4 + 2288)));
namespace\__storeI64($l4 + 2304, (namespace\__loadI64($l4 + 2280)));
namespace\__storeI64($l4 + 2296, (namespace\__loadI64($l4 + 2272)));
$l23 = (F2192::run(($l4 + 2296) & 0xFFFFFFFF, 1.0));
if ((((namespace\__loadI64($l4 + 2312)) < 1))) { goto B2522; }
namespace\f64(($l4 + 2296) & 0xFFFFFFFF);
B2522:
if (((((int)(($l23 > (0.0)))) === 0))) { goto B2510; }
F2188::run($l3, 1227568, 1228048, ($l4 + 3188) & 0xFFFFFFFF);
F2188::run($l3, 1227400, 1227688, ($l4 + 3188) & 0xFFFFFFFF);
B2510:
F285::run(($l4 + 2208) & 0xFFFFFFFF, $l0, $l11, 1227160);
if ((((namespace\__loadI328U($l4 + 2208)) === 0))) { goto B207; }
namespace\__storeI64($l4 + 2256, (namespace\__loadI64($l4 + 2232)));
namespace\__storeI64($l4 + 2248, (namespace\__loadI64($l4 + 2224)));
namespace\__storeI64($l4 + 2240, (namespace\__loadI64($l4 + 2216)));
namespace\f65(($l4 + 184) & 0xFFFFFFFF, ($l4 + 2240) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 200));
namespace\__storeI64($l4 + 1424, $l18);
namespace\__storeI64($l4 + 1416, (namespace\__loadI64($l4 + 192)));
namespace\__storeI64($l4 + 1408, (namespace\__loadI64($l4 + 184)));
if ((((namespace\__loadI64($l4 + 2256)) < 1))) { goto B2551; }
namespace\f64(($l4 + 2240) & 0xFFFFFFFF);
B2551:
F284::run(($l4 + 160) & 0xFFFFFFFF, ($l4 + 1408) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l4 + 176));
$l14 = (namespace\__loadI64($l4 + 168));
$l7 = (namespace\__loadI32($l4 + 164));
$l0 = (namespace\__loadI32($l4 + 160));
if ((($l18 < 1))) { goto B2566; }
namespace\f64(($l4 + 1408) & 0xFFFFFFFF);
B2566:
namespace\__storeI32($l4 + 2188, $l7);
namespace\__storeI32($l4 + 2184, $l0);
namespace\__storeI64($l4 + 2200, $l15);
namespace\__storeI64($l4 + 2192, $l14);
$l7 = 0;
$l14 = namespace\__add64(((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $l14), -3);
if ((((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2577; }
$t681 = ($l14 & 0xFFFFFFFF);
if ($t681 === 0) { goto B2582; } elseif ($t681 === 1) { goto B2581; } else { goto B2582; }
B2582:
if (((namespace\f21((($l15 < -6917529027641081856)) ? (($l4 + 2184) & 0xFFFFFFFF) : $l0, 1056051, 3)))) { goto B2577; }
if ((($l15 < 1))) { goto B2589; }
namespace\f64(($l4 + 2184) & 0xFFFFFFFF);
B2589:
F2188::run($l3, 1227568, 1228048, ($l4 + 3188) & 0xFFFFFFFF);
F2188::run($l3, 1227400, 1227448, ($l4 + 3188) & 0xFFFFFFFF);
goto B207;
B2581:
$l0 = (($l15 < -6917529027641081856)) ? (($l4 + 2184) & 0xFFFFFFFF) : $l0;
if ((((namespace\f21($l0, 1053040, 4)) === 0))) { goto B2576; }
$l7 = (int)(((namespace\f21($l0, 1058549, 4)) === 0));
B2577:
if ((($l15 < 1))) { goto B2605; }
namespace\f64(($l4 + 2184) & 0xFFFFFFFF);
B2605:
if ((($l7 === 0))) { goto B207; }
F2188::run($l3, 1227400, 1230312, ($l4 + 3188) & 0xFFFFFFFF);
goto B207;
B2576:
if ((($l15 < 1))) { goto B2615; }
namespace\f64(($l4 + 2184) & 0xFFFFFFFF);
B2615:
F2188::run($l3, 1227352, 1228048, ($l4 + 3188) & 0xFFFFFFFF);
F2188::run($l3, 1228000, 1228048, ($l4 + 3188) & 0xFFFFFFFF);
F2188::run($l3, 1227472, 1227448, ($l4 + 3188) & 0xFFFFFFFF);
F2188::run($l3, 1228384, 1227448, ($l4 + 3188) & 0xFFFFFFFF);
goto B207;
B2264:
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 4294967295))) { goto B207; }
if ((($l7 > 2))) { goto B207; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B2630; }
$l16 = ($l6 + ((($l11 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l16 + 26)) !== 1))) { goto B207; }
$l17 = (namespace\__loadI3216U($l16 + 24));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B2629; }
$l1 = (namespace\__loadI32($l16));
$l16 = ($l13 + ((($l17 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64($l16 + 16));
$t700 = namespace\__loadI64($l16 + 8);
$l17 = (int)(($l15 < -6917529027641081856));
if ((((($l17) ? (((($l15 >> 56) & 255)) & 31) : $t700) !== 5))) { goto B2650; }
$t702 = namespace\__loadI32($l16);
if ((((namespace\f21(($l17) ? $l16 : $t702, 1059228, 5)) === 0))) { goto B2649; }
B2650:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l11 = $l1;
continue 1;
B2649:
break;
}
F285::run(($l4 + 2128) & 0xFFFFFFFF, $l0, $l11, 1227160);
if ((((namespace\__loadI328U($l4 + 2128)) === 0))) { goto B207; }
namespace\__storeI64($l4 + 2176, (namespace\__loadI64($l4 + 2152)));
namespace\__storeI64($l4 + 2168, (namespace\__loadI64($l4 + 2144)));
namespace\__storeI64($l4 + 2160, (namespace\__loadI64($l4 + 2136)));
namespace\f65(($l4 + 320) & 0xFFFFFFFF, ($l4 + 2160) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 336));
namespace\__storeI64($l4 + 1400, $l18);
namespace\__storeI64($l4 + 1392, (namespace\__loadI64($l4 + 328)));
namespace\__storeI64($l4 + 1384, (namespace\__loadI64($l4 + 320)));
if ((((namespace\__loadI64($l4 + 2176)) >= 1))) { goto B2628; }
goto B2627;
B2630:
namespace\f48(939906665, 1395);
namespace\__trap();
B2629:
namespace\f48(939906665, 1410);
namespace\__trap();
B2628:
namespace\f64(($l4 + 2160) & 0xFFFFFFFF);
B2627:
F284::run(($l4 + 296) & 0xFFFFFFFF, ($l4 + 1384) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l4 + 312));
$l14 = (namespace\__loadI64($l4 + 304));
$l7 = (namespace\__loadI32($l4 + 300));
$l0 = (namespace\__loadI32($l4 + 296));
if ((($l18 < 1))) { goto B2709; }
namespace\f64(($l4 + 1384) & 0xFFFFFFFF);
B2709:
namespace\__storeI64($l4 + 2120, $l15);
namespace\__storeI64($l4 + 2112, $l14);
namespace\__storeI32($l4 + 2108, $l7);
namespace\__storeI32($l4 + 2104, $l0);
if ((($l19 !== 2))) { goto B2722; }
if (((namespace\f21($l12, 1053564, 2)))) { goto B2721; }
$l7 = (int)(($l15 < -6917529027641081856));
if ((((($l7) ? (((($l15 >> 56) & 255)) & 31) : $l14) !== 4))) { goto B2721; }
if (((namespace\f21(($l7) ? (($l4 + 2104) & 0xFFFFFFFF) : $l0, 1052526, 4)))) { goto B2721; }
if ((($l15 < 1))) { goto B2719; }
namespace\f64(($l4 + 2104) & 0xFFFFFFFF);
goto B2719;
B2722:
if ((($l19 !== 5))) { goto B2721; }
if ((((namespace\f21($l12, 1050020, 5)) === 0))) { goto B2720; }
if ((((namespace\f21($l12, 1060614, 5)) === 0))) { goto B2720; }
if ((((namespace\f21($l12, 1050906, 5)) === 0))) { goto B2720; }
B2721:
if ((($l15 < 1))) { goto B207; }
namespace\f64(($l4 + 2104) & 0xFFFFFFFF);
goto B207;
B2720:
$l7 = (int)(($l15 < -6917529027641081856));
if ((((($l7) ? (((($l15 >> 56) & 255)) & 31) : $l14) !== 6))) { goto B2718; }
$l0 = (namespace\f21(($l7) ? (($l4 + 2104) & 0xFFFFFFFF) : $l0, 1052870, 6));
if ((($l15 < 1))) { goto B2761; }
namespace\f64(($l4 + 2104) & 0xFFFFFFFF);
B2761:
if (($l0)) { goto B207; }
B2719:
F2188::run($l3, 1228336, 1228048, ($l4 + 3188) & 0xFFFFFFFF);
F2188::run($l3, 1228072, 1228048, ($l4 + 3188) & 0xFFFFFFFF);
F2188::run($l3, 1227304, 1227448, ($l4 + 3188) & 0xFFFFFFFF);
F2188::run($l3, 1227424, 1227448, ($l4 + 3188) & 0xFFFFFFFF);
goto B207;
B2718:
if ((($l15 < 1))) { goto B207; }
namespace\f64(($l4 + 2104) & 0xFFFFFFFF);
B207:
$__bloodpdfEngineG0 = ($l4 + 3488) & 0xFFFFFFFF;
}
}
