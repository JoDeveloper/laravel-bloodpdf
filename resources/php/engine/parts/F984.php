<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F984 {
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
if (((((F980::run($l0, $l1)) & 1) === 0))) { goto B51; }
namespace\__store24($l4 + 3384, 0, 6, 1051721);
namespace\__store24($l4 + 3360, 0, 5, 1056482);
$l13 = (($l4 + 3312) & 0xFFFFFFFF) | 4;
$l7 = ($l4 + 3360) & 0xFFFFFFFF;
$l14 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B88; }
F666::run(($l4 + 1352) & 0xFFFFFFFF, $l0, $l1, $l7);
if (((namespace\__loadI328U($l4 + 1352)))) { goto B93; }
$l15 = 0;
$l16 = 0;
$l17 = 1097352;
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
if (((((namespace\f66(($l4 + 3336) & 0xFFFFFFFF, 1233312)) & 1) === 0))) { goto B139; }
B140:
if ((($l15 < 1))) { goto B86; }
$l16 = ($l4 + 3336) & 0xFFFFFFFF;
goto B87;
B139:
F889::run(($l4 + 1056) & 0xFFFFFFFF, ($l4 + 3336) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 1056)) === 0))) === 0))) { goto B154; }
$l16 = ($l4 + 3336) & 0xFFFFFFFF;
goto B153;
B154:
namespace\__storeI64($l13, 0);
namespace\__storeI64($l13 + 8, 0);
namespace\__storeI32($l13 + 16, 0);
namespace\__storeI32($l4 + 3312, 1097352);
namespace\f191(($l4 + 3336) & 0xFFFFFFFF, ($l4 + 3312) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 3352)) < 1))) { goto B166; }
namespace\f64(($l4 + 3336) & 0xFFFFFFFF);
B166:
namespace\f186(($l4 + 3312) & 0xFFFFFFFF, 1050208, 2, 1879813331);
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
F2136::run($l3, $l7, ($l4 + 2080) & 0xFFFFFFFF, 0);
if ((((namespace\__loadI64($l4 + 3304)) <= 0))) { goto B86; }
$l16 = ($l4 + 3288) & 0xFFFFFFFF;
goto B87;
B88:
F2137::run(($l4 + 3360) & 0xFFFFFFFF);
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
F2138::run(($l4 + 136) & 0xFFFFFFFF, $l0, $l15);
$l19 = (namespace\__loadI64($l4 + 152));
namespace\__storeI64($l4 + 2024, $l19);
namespace\__storeI64($l4 + 2016, (namespace\__loadI64($l4 + 144)));
namespace\__storeI64($l4 + 2008, (namespace\__loadI64($l4 + 136)));
F670::run(($l4 + 112) & 0xFFFFFFFF, ($l4 + 2008) & 0xFFFFFFFF);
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
namespace\__storeI32($l4 + 1984, 1085412);
namespace\__storeI32($l4 + 1988, 0);
$l17 = (namespace\f63(($l4 + 1984) & 0xFFFFFFFF, ($l4 + 3264) & 0xFFFFFFFF));
if (((($l17 >= 0x80000000 ? $l17 - 0x100000000 : $l17) < namespace\__s32(0)))) { goto B252; }
F2042::run(($l4 + 40) & 0xFFFFFFFF, $l0, $l15);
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
F889::run($l4, ($l4 + 3240) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4)) !== 0))) { goto B288; }
$l19 = (namespace\__loadI64($l4 + 3256));
$l5 = (namespace\__loadI64($l4 + 3248));
$l16 = (namespace\__loadI32($l4 + 3244));
goto B284;
B288:
namespace\__storeI64($l13, 0);
namespace\__storeI64($l13 + 8, 0);
namespace\__storeI32($l13 + 16, 0);
namespace\__storeI32($l4 + 3216, 1097352);
namespace\f191(($l4 + 3240) & 0xFFFFFFFF, ($l4 + 3216) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 3256)) < 1))) { goto B305; }
namespace\f64(($l4 + 3240) & 0xFFFFFFFF);
B305:
namespace\f186(($l4 + 3216) & 0xFFFFFFFF, 1050208, 2, 1879813331);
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
namespace\f73(($l4 + 3408) & 0xFFFFFFFF);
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
$t74 = namespace\f74($l3, 80, 1820341023);
namespace\__copy($__bloodpdfEngineM, $t74, ($l4 + 3408) & 0xFFFFFFFF, 80);
if ((($l18 >= 1))) { goto B251; }
goto B250;
B252:
namespace\__store24($l4 + 1936, 0, 400, 1074362);
if (((namespace\f383(($l4 + 1936) & 0xFFFFFFFF, ($l4 + 3264) & 0xFFFFFFFF)) & 1)) { goto B357; }
if ((($l18 >= 1))) { goto B251; }
goto B250;
B357:
F2042::run(($l4 + 88) & 0xFFFFFFFF, $l0, $l15);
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
F2136::run($l3, ($l4 + 3264) & 0xFFFFFFFF, ($l4 + 3192) & 0xFFFFFFFF, $l7);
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
namespace\__storeI32($l4 + 3160, 1097352);
namespace\__storeI64($l4 + 3172, 0);
namespace\__storeI32($l4 + 3180, 0);
namespace\__storeI64($l4 + 3140, 0);
namespace\__storeI32($l4 + 3136, 1097352);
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
if (((namespace\f383(1230440, ($l4 + 1240) & 0xFFFFFFFF)) & 1)) { goto B451; }
$l22 = 0;
if ((($l19 !== 5))) { goto B451; }
$l22 = 0;
if (((namespace\f21($l12, 1050608, 5)))) { goto B451; }
F666::run(($l4 + 1320) & 0xFFFFFFFF, $l0, $l1, 1246128);
if (((namespace\__loadI328U($l4 + 1320)))) { goto B464; }
$l7 = 0;
$l16 = 1097352;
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
F670::run(($l4 + 1008) & 0xFFFFFFFF, ($l4 + 1864) & 0xFFFFFFFF);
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
$l22 = (int)(((namespace\f21(($l16) ? (($l4 + 1296) & 0xFFFFFFFF) : $l7, 1058916, 5)) === 0));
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
$l24 = ($l2 + 2312) & 0xFFFFFFFF;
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
if ((($l14 === 0))) { goto B599; }
$t125 = namespace\__loadI64($l0 + 176);
if ((!(($l15 ^ \PHP_INT_MIN) < ($t125 ^ \PHP_INT_MIN)))) { goto B599; }
$l7 = (namespace\__loadI32((((namespace\__loadI32($l0 + 168)) + $l16) & 0xFFFFFFFF)));
if ((($l7 >= $l8))) { goto B598; }
namespace\__store24($l4 + 1840, 0, 165, 1084482);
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
F2042::run(($l4 + 984) & 0xFFFFFFFF, $l0, $l15);
$l18 = (namespace\__loadI64($l4 + 1000));
namespace\__storeI64($l4 + 3128, $l18);
namespace\__storeI64($l4 + 3120, (namespace\__loadI64($l4 + 992)));
namespace\__storeI64($l4 + 3112, (namespace\__loadI64($l4 + 984)));
$t138 = $l7;
if ($t138 === 0) { goto B655; } elseif ($t138 === 1) { goto B654; } elseif ($t138 === 2) { goto B641; } elseif ($t138 === 3) { goto B653; } elseif ($t138 === 4) { goto B652; } elseif ($t138 === 5) { goto B651; } elseif ($t138 === 6) { goto B650; } elseif ($t138 === 7) { goto B648; } elseif ($t138 === 8) { goto B649; } elseif ($t138 === 9) { goto B646; } elseif ($t138 === 10) { goto B640; } elseif ($t138 === 11) { goto B639; } elseif ($t138 === 12) { goto B638; } elseif ($t138 === 13) { goto B645; } elseif ($t138 === 14) { goto B644; } elseif ($t138 === 15) { goto B644; } elseif ($t138 === 16) { goto B644; } elseif ($t138 === 17) { goto B644; } elseif ($t138 === 18) { goto B643; } elseif ($t138 === 19) { goto B643; } elseif ($t138 === 20) { goto B637; } elseif ($t138 === 21) { goto B642; } else { goto B636; }
B655:
namespace\f65(($l4 + 368) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 384));
namespace\__storeI64($l4 + 3104, $l18);
$l33 = (namespace\__loadI64($l4 + 376));
namespace\__storeI64($l4 + 3096, $l33);
namespace\__storeI64($l4 + 3088, (namespace\__loadI64($l4 + 368)));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B668; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B668:
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0))) { goto B674; }
if ((((namespace\__loadI64($l2 + 2328)) < 1))) { goto B677; }
namespace\f64($l24);
B677:
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l4 + 3104)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l4 + 3096)));
namespace\__storeI64($l24, (namespace\__loadI64($l4 + 3088)));
goto B561;
B674:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3088) & 0xFFFFFFFF);
goto B561;
B654:
namespace\f65(($l4 + 416) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l33 = (namespace\__loadI64($l4 + 432));
$l18 = (namespace\__loadI64($l4 + 424));
$l7 = (namespace\__loadI32($l4 + 420));
$l17 = (namespace\__loadI32($l4 + 416));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B705; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B705:
namespace\__storeI64($l4 + 1824, $l18);
namespace\__storeI32($l4 + 1820, $l7);
namespace\__storeI32($l4 + 1816, $l17);
namespace\__storeI64($l4 + 1832, $l33);
F670::run(($l4 + 392) & 0xFFFFFFFF, ($l4 + 1816) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 408));
$l34 = (namespace\__loadI64($l4 + 400));
$l17 = (namespace\__loadI32($l4 + 396));
$l7 = (namespace\__loadI32($l4 + 392));
if ((($l33 < 1))) { goto B724; }
namespace\f64(($l4 + 1816) & 0xFFFFFFFF);
B724:
namespace\__storeI32($l4 + 3068, $l17);
namespace\__storeI32($l4 + 3064, $l7);
namespace\__storeI64($l4 + 3080, $l18);
namespace\__storeI64($l4 + 3072, $l34);
$l17 = 0;
$l35 = (int)(($l18 < -6917529027641081856));
$l33 = namespace\__add64((($l35) ? (((($l18 >> 56) & 255)) & 31) : $l34), -3);
if ((((1 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B734; }
$t163 = ($l33 & 0xFFFFFFFF);
if ($t163 === 0) { goto B740; } elseif ($t163 === 1) { goto B739; } else { goto B740; }
B740:
$l7 = ($l35) ? (($l4 + 3064) & 0xFFFFFFFF) : $l7;
if ((((namespace\f21($l7, 1055395, 3)) === 0))) { goto B744; }
if (((namespace\f21($l7, 1053247, 3)))) { goto B734; }
if ((($l18 < 1))) { goto B752; }
namespace\f64(($l4 + 3064) & 0xFFFFFFFF);
B752:
namespace\__storeI3216($l2 + 3104, 0);
$l10 = 1;
goto B561;
B744:
if ((($l18 < 1))) { goto B761; }
namespace\f64(($l4 + 3064) & 0xFFFFFFFF);
B761:
$l10 = 1;
namespace\__storeI3216($l2 + 3104, 1);
goto B561;
B739:
$l17 = (int)(((namespace\__loadI32((($l35) ? (($l4 + 3064) & 0xFFFFFFFF) : $l7))) === 1869903201));
B734:
if ((($l18 < 1))) { goto B773; }
namespace\f64(($l4 + 3064) & 0xFFFFFFFF);
B773:
if ((($l17 === 0))) { goto B561; }
$l10 = 1;
namespace\__storeI328($l2 + 3105, 1);
goto B561;
B653:
namespace\f65(($l4 + 576) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l33 = (namespace\__loadI64($l4 + 592));
$l18 = (namespace\__loadI64($l4 + 584));
$l7 = (namespace\__loadI32($l4 + 580));
$l17 = (namespace\__loadI32($l4 + 576));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B793; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B793:
namespace\__storeI64($l4 + 1752, $l18);
namespace\__storeI32($l4 + 1748, $l7);
namespace\__storeI32($l4 + 1744, $l17);
namespace\__storeI64($l4 + 1760, $l33);
F670::run(($l4 + 552) & 0xFFFFFFFF, ($l4 + 1744) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 568));
$l34 = (namespace\__loadI64($l4 + 560));
$l17 = (namespace\__loadI32($l4 + 556));
$l7 = (namespace\__loadI32($l4 + 552));
if ((($l33 < 1))) { goto B812; }
namespace\f64(($l4 + 1744) & 0xFFFFFFFF);
B812:
namespace\__storeI64($l4 + 3008, $l18);
namespace\__storeI64($l4 + 3000, $l34);
namespace\__storeI32($l4 + 2996, $l17);
namespace\__storeI32($l4 + 2992, $l7);
if ((((5 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B568; }
$t185 = ($l30 & 0xFFFFFFFF);
if ($t185 === 0) { goto B825; } elseif ($t185 === 1) { goto B568; } elseif ($t185 === 2) { goto B568; } elseif ($t185 === 3) { goto B824; } elseif ($t185 === 4) { goto B568; } elseif ($t185 === 5) { goto B823; } else { goto B825; }
B825:
if ((((namespace\__loadI3216U($l12)) !== 29288))) { goto B568; }
if ((((namespace\__loadI64($l4 + 3152)) < 1))) { goto B832; }
namespace\f64(($l4 + 3136) & 0xFFFFFFFF);
B832:
namespace\__storeI64($l4 + 3152, (namespace\__loadI64($l4 + 3008)));
namespace\__storeI64($l4 + 3144, (namespace\__loadI64($l4 + 3000)));
namespace\__storeI64($l4 + 3136, (namespace\__loadI64($l4 + 2992)));
goto B561;
B824:
if ((((namespace\f21($l12, 1058726, 5)) === 0))) { goto B567; }
goto B568;
B823:
if (((namespace\f21($l12, 1054473, 7)))) { goto B568; }
$l17 = (int)(($l18 < -6917529027641081856));
$l33 = namespace\__add64((($l17) ? (((($l18 >> 56) & 255)) & 31) : $l34), -3);
if ((((3 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B568; }
$l17 = ($l17) ? (($l4 + 2992) & 0xFFFFFFFF) : $l7;
$t198 = ($l33 & 0xFFFFFFFF);
if ($t198 === 0) { goto B861; } elseif ($t198 === 1) { goto B568; } elseif ($t198 === 2) { goto B568; } elseif ($t198 === 3) { goto B860; } else { goto B861; }
B861:
if (((namespace\f21($l17, 1054172, 3)))) { goto B568; }
goto B859;
B860:
if (((namespace\f21($l17, 1055137, 6)))) { goto B568; }
B859:
F2139::run($l3, 1230656, ($l4 + 2992) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2992) & 0xFFFFFFFF);
goto B561;
B652:
namespace\__storeI64($l4 + 1208, -5764607523034234880);
namespace\__storeI64($l4 + 1200, $l19);
namespace\__storeI32($l4 + 1196, 0);
namespace\__storeI32($l4 + 1192, $l12);
if (((namespace\f383(1230104, ($l4 + 1192) & 0xFFFFFFFF)) & 1)) { goto B569; }
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B651:
namespace\__storeI64($l4 + 1184, -5764607523034234880);
namespace\__storeI64($l4 + 1176, $l19);
namespace\__storeI32($l4 + 1172, 0);
namespace\__storeI32($l4 + 1168, $l12);
if (((namespace\f383(1230272, ($l4 + 1168) & 0xFFFFFFFF)) & 1)) { goto B570; }
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B650:
if ((($l19 === 5))) { goto B574; }
goto B573;
B649:
namespace\__storeI64($l4 + 1160, -5764607523034234880);
namespace\__storeI64($l4 + 1152, $l19);
namespace\__storeI32($l4 + 1148, 0);
namespace\__storeI32($l4 + 1144, $l12);
if (((((namespace\f383(1230512, ($l4 + 1144) & 0xFFFFFFFF)) & 1) === 0))) { goto B647; }
goto B575;
B648:
namespace\__storeI64($l4 + 1136, -5764607523034234880);
namespace\__storeI64($l4 + 1128, $l19);
namespace\__storeI32($l4 + 1124, 0);
namespace\__storeI32($l4 + 1120, $l12);
if (((namespace\f383(1229960, ($l4 + 1120) & 0xFFFFFFFF)) & 1)) { goto B575; }
B647:
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B646:
if ((($l19 === 5))) { goto B580; }
if ((($l19 !== 3))) { goto B578; }
if (((namespace\f21($l12, 1056982, 3)))) { goto B578; }
$l23 = 0.0;
goto B579;
B645:
if ((($l19 === 5))) { goto B593; }
goto B592;
B644:
if ((($l19 !== 4))) { goto B950; }
if ((((namespace\__loadI32($l12)) !== 2036625250))) { goto B950; }
F2140::run(($l4 + 896) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 912));
$l33 = (namespace\__loadI64($l4 + 904));
$l17 = (namespace\__loadI32($l4 + 900));
$l35 = (namespace\__loadI32($l4 + 896));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B965; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B965:
namespace\__storeI32($l4 + 2604, $l17);
namespace\__storeI32($l4 + 2600, $l35);
namespace\__storeI64($l4 + 2616, $l18);
namespace\__storeI64($l4 + 2608, $l33);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0))) { goto B949; }
$t234 = ($l7 + 4294967282) & 0xFFFFFFFF;
if ($t234 === 0) { goto B947; } elseif ($t234 === 1) { goto B948; } elseif ($t234 === 2) { goto B947; } else { goto B948; }
B950:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B949:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2600) & 0xFFFFFFFF);
goto B561;
B948:
F2139::run($l3, 1230224, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1230488, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2600) & 0xFFFFFFFF);
goto B561;
B947:
F2139::run($l3, 1230584, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1229672, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2600) & 0xFFFFFFFF);
goto B561;
B643:
if ((($l22 === 0))) { goto B1005; }
F2141::run(($l4 + 944) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l33 = (namespace\__loadI64($l4 + 952));
$l18 = (namespace\__loadI64($l4 + 944));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1013; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1013:
if ((($l18 !== 1))) { goto B561; }
namespace\__storeI64($l29, 0);
namespace\__storeI64($l29 + 8, 0);
namespace\__storeI32($l29 + 16, 0);
namespace\__storeI32($l4 + 2576, 1097352);
F2142::run(($l4 + 920) & 0xFFFFFFFF, \unpack('e', \pack('q', $l33))[1]);
namespace\__storeI64($l4 + 1544, (namespace\__loadI64($l4 + 936)));
namespace\__storeI64($l4 + 1536, (namespace\__loadI64($l4 + 928)));
namespace\__storeI64($l4 + 1528, (namespace\__loadI64($l4 + 920)));
namespace\f191(($l4 + 1528) & 0xFFFFFFFF, ($l4 + 2576) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1544)) < 1))) { goto B1033; }
namespace\f64(($l4 + 1528) & 0xFFFFFFFF);
B1033:
namespace\f186(($l4 + 2576) & 0xFFFFFFFF, 1050208, 2, 1879813331);
$l18 = (namespace\__loadI64($l4 + 2592));
if ((($l7 !== 18))) { goto B1004; }
F2139::run($l3, 1230584, ($l4 + 2576) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1229672, ($l4 + 2576) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2576) & 0xFFFFFFFF);
goto B561;
B1005:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B1004:
F2139::run($l3, 1230224, ($l4 + 2576) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1230488, ($l4 + 2576) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2576) & 0xFFFFFFFF);
goto B561;
B642:
if ((($l19 === 4))) { goto B597; }
goto B596;
B641:
if ((($l19 !== 2))) { goto B565; }
if ((((namespace\__loadI3216U($l12)) === 27759))) { goto B1069; }
if ((((namespace\__loadI3216U($l12)) !== 26988))) { goto B566; }
B1069:
namespace\f65(($l4 + 440) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 456));
namespace\__storeI64($l4 + 1808, $l18);
namespace\__storeI64($l4 + 1800, (namespace\__loadI64($l4 + 448)));
namespace\__storeI64($l4 + 1792, (namespace\__loadI64($l4 + 440)));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1085; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1085:
$l7 = (namespace\f63(1229912, ($l4 + 1792) & 0xFFFFFFFF));
if ((($l18 < 1))) { goto B1093; }
namespace\f64(($l4 + 1792) & 0xFFFFFFFF);
B1093:
if ((($l7 <= 8))) { goto B563; }
$l18 = 0;
$l7 = 1097352;
goto B562;
B640:
if ((((2 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B586; }
$t270 = ($l30 & 0xFFFFFFFF);
if ($t270 === 0) { goto B588; } elseif ($t270 === 1) { goto B586; } elseif ($t270 === 2) { goto B587; } else { goto B588; }
B639:
if ((($l18 < 1))) { goto B1109; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1109:
if ((($l19 !== 2))) { goto B561; }
$l21 = ((int)(((namespace\__loadI3216U($l12)) === 29288))) | $l21;
goto B561;
B638:
if ((($l19 !== 2))) { goto B591; }
if ((((namespace\__loadI3216U($l12)) !== 29288))) { goto B590; }
goto B589;
B637:
if ((($l18 < 1))) { goto B1127; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1127:
if ((($l19 === 2))) { goto B594; }
goto B561;
B636:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B599:
$l7 = (int)((($l31 & 255) === 1));
$l23 = \unpack('e', \pack('q', $l32))[1];
goto B420;
B598:
namespace\f48(939906665, 219);
namespace\__trap();
B597:
if ((((namespace\__loadI32($l12)) !== 1953394534))) { goto B596; }
namespace\f65(($l4 + 960) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 976));
$l33 = (namespace\__loadI64($l4 + 968));
$l7 = (namespace\__loadI32($l4 + 964));
$l17 = (namespace\__loadI32($l4 + 960));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1160; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1160:
namespace\__storeI32($l4 + 2556, $l7);
namespace\__storeI32($l4 + 2552, $l17);
namespace\__storeI64($l4 + 2568, $l18);
namespace\__storeI64($l4 + 2560, $l33);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0))) { goto B595; }
F2139::run($l3, 1230320, ($l4 + 2552) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2552) & 0xFFFFFFFF);
goto B561;
B596:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B595:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2552) & 0xFFFFFFFF);
goto B561;
B594:
if ((((namespace\__loadI3216U($l12)) === 25716))) { goto B1188; }
if ((((namespace\__loadI3216U($l12)) !== 26740))) { goto B561; }
B1188:
F2139::run($l3, 1229408, 1230416, ($l4 + 3188) & 0xFFFFFFFF);
goto B561;
B593:
if (((namespace\f21($l12, 1058726, 5)))) { goto B592; }
namespace\f65(($l4 + 872) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 888));
$l33 = (namespace\__loadI64($l4 + 880));
$l7 = (namespace\__loadI32($l4 + 876));
$l17 = (namespace\__loadI32($l4 + 872));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1211; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1211:
namespace\__storeI64($l4 + 1560, $l33);
namespace\__storeI32($l4 + 1556, $l7);
namespace\__storeI32($l4 + 1552, $l17);
namespace\__storeI64($l4 + 1568, $l18);
F670::run(($l4 + 848) & 0xFFFFFFFF, ($l4 + 1552) & 0xFFFFFFFF);
$l33 = (namespace\__loadI64($l4 + 864));
$l34 = (namespace\__loadI64($l4 + 856));
$l7 = (namespace\__loadI32($l4 + 852));
$l17 = (namespace\__loadI32($l4 + 848));
if ((($l18 < 1))) { goto B1230; }
namespace\f64(($l4 + 1552) & 0xFFFFFFFF);
B1230:
namespace\__storeI64($l4 + 2688, $l34);
namespace\__storeI32($l4 + 2684, $l7);
namespace\__storeI32($l4 + 2680, $l17);
namespace\__storeI64($l4 + 2696, $l33);
$l7 = (namespace\f383(1229384, ($l4 + 2680) & 0xFFFFFFFF));
if ((($l33 < 1))) { goto B1241; }
namespace\f64(($l4 + 2680) & 0xFFFFFFFF);
B1241:
if (((($l7 & 1) === 0))) { goto B561; }
F2139::run($l3, 1230608, 1229504, ($l4 + 3188) & 0xFFFFFFFF);
F666::run(($l4 + 2624) & 0xFFFFFFFF, $l0, $l1, 1241056);
if ((((namespace\__loadI328U($l4 + 2624)) === 0))) { goto B1250; }
namespace\__storeI64($l4 + 2672, (namespace\__loadI64($l25 + 16)));
namespace\__storeI64($l4 + 2664, (namespace\__loadI64($l25 + 8)));
namespace\__storeI64($l4 + 2656, (namespace\__loadI64($l25)));
$l23 = (F2143::run(($l4 + 2656) & 0xFFFFFFFF, 1.0));
if ((((namespace\__loadI64($l4 + 2672)) < 1))) { goto B1262; }
namespace\f64(($l4 + 2656) & 0xFFFFFFFF);
B1262:
if ((($l23 > (0.0)))) { goto B561; }
B1250:
F2139::run($l3, 1229696, 1232248, ($l4 + 3188) & 0xFFFFFFFF);
goto B561;
B592:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B591:
if ((($l19 !== 4))) { goto B590; }
if ((((namespace\__loadI32($l12)) === 1953394534))) { goto B589; }
B590:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B589:
namespace\f65(($l4 + 824) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 840));
$l33 = (namespace\__loadI64($l4 + 832));
$l7 = (namespace\__loadI32($l4 + 828));
$l17 = (namespace\__loadI32($l4 + 824));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1299; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1299:
namespace\__storeI32($l4 + 2708, $l7);
namespace\__storeI32($l4 + 2704, $l17);
namespace\__storeI64($l4 + 2720, $l18);
namespace\__storeI64($l4 + 2712, $l33);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0))) { goto B1309; }
if ((($l19 !== 2))) { goto B1312; }
if ((((namespace\__loadI3216U($l12)) !== 29288))) { goto B1312; }
if ((((namespace\__loadI64($l4 + 3176)) < 1))) { goto B1318; }
namespace\f64(($l4 + 3160) & 0xFFFFFFFF);
B1318:
namespace\__storeI64($l4 + 3176, (namespace\__loadI64($l4 + 2720)));
namespace\__storeI64($l4 + 3168, (namespace\__loadI64($l4 + 2712)));
namespace\__storeI64($l4 + 3160, (namespace\__loadI64($l4 + 2704)));
goto B561;
B1312:
F2139::run($l3, 1245264, ($l4 + 2704) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2704) & 0xFFFFFFFF);
goto B561;
B1309:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2704) & 0xFFFFFFFF);
goto B561;
B588:
if ((((namespace\__loadI3216U($l12)) === 29288))) { goto B581; }
goto B586;
B587:
if ((((namespace\__loadI32($l12)) !== 1953394534))) { goto B586; }
namespace\f65(($l4 + 800) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 816));
$l33 = (namespace\__loadI64($l4 + 808));
$l7 = (namespace\__loadI32($l4 + 804));
$l17 = (namespace\__loadI32($l4 + 800));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1360; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1360:
namespace\__storeI32($l4 + 2756, $l7);
namespace\__storeI32($l4 + 2752, $l17);
namespace\__storeI64($l4 + 2768, $l18);
namespace\__storeI64($l4 + 2760, $l33);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0))) { goto B585; }
$l7 = 1;
if (((namespace\f66(($l4 + 2752) & 0xFFFFFFFF, 1235736)) & 1)) { goto B1373; }
$l7 = (namespace\f66(($l4 + 2752) & 0xFFFFFFFF, 1233312));
B1373:
$l18 = (F1027::run(($l4 + 2752) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l4 + 2768)) < 1))) { goto B1382; }
namespace\f64(($l4 + 2752) & 0xFFFFFFFF);
B1382:
if (((($l18 & 255) !== 1))) { goto B561; }
$l17 = (((($l18 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (($l7 & 1)) { goto B584; }
$l7 = $l17;
goto B583;
B586:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B585:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2752) & 0xFFFFFFFF);
goto B561;
B584:
$l7 = ($l17 + 3) & 0xFFFFFFFF;
if (((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) < ($l17 >= 0x80000000 ? $l17 - 0x100000000 : $l17)))) { goto B582; }
B583:
if (((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) <= namespace\__s32(6)))) { goto B1411; }
$l18 = 9;
$l7 = 1058802;
goto B1410;
B1411:
$l7 = ((((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) > namespace\__s32(1))) ? $l7 : 1) + 4294967295) & 0xFFFFFFFF;
$l18 = (namespace\__loadI64((($l7 << (3 & 31)) & 0xFFFFFFFF) + 1230920));
$l7 = (namespace\__loadI32((($l7 << (2 & 31)) & 0xFFFFFFFF) + 1230896));
B1410:
namespace\__store24($l4 + 2728, 0, $l18, $l7);
F2139::run($l3, 1230032, ($l4 + 2728) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
goto B561;
B582:
namespace\f45(939906665, 727);
namespace\__trap();
B581:
namespace\f65(($l4 + 776) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 792));
$l33 = (namespace\__loadI64($l4 + 784));
$l7 = (namespace\__loadI32($l4 + 780));
$l17 = (namespace\__loadI32($l4 + 776));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1443; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1443:
namespace\__storeI64($l4 + 1592, $l18);
namespace\__storeI64($l4 + 1584, $l33);
namespace\__storeI32($l4 + 1580, $l7);
namespace\__storeI32($l4 + 1576, $l17);
F889::run(($l4 + 760) & 0xFFFFFFFF, ($l4 + 1576) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 768));
$l33 = (namespace\__loadI64($l4 + 760));
if ((((namespace\__loadI64($l4 + 1592)) < 1))) { goto B1458; }
namespace\f64(($l4 + 1576) & 0xFFFFFFFF);
B1458:
$l7 = ((int)(($l33 === 1))) & ((int)(((\unpack('e', \pack('q', $l18))[1]) > (0.0))));
$l32 = ($l7) ? $l18 : $l32;
$l31 = ($l7) ? 1 : $l31;
goto B561;
B580:
if (((namespace\f21($l12, 1058726, 5)))) { goto B578; }
$l23 = 1.0;
B579:
$l23 = (F2143::run(($l4 + 3112) & 0xFFFFFFFF, $l23));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1476; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1476:
if (((((int)(($l23 > (0.0)))) === 0))) { goto B561; }
namespace\__storeI64($l28, 0);
namespace\__storeI64($l28 + 8, 0);
namespace\__storeI32($l28 + 16, 0);
namespace\__storeI32($l4 + 2776, 1097352);
F2142::run(($l4 + 736) & 0xFFFFFFFF, $l23);
namespace\__storeI64($l4 + 1640, (namespace\__loadI64($l4 + 752)));
namespace\__storeI64($l4 + 1632, (namespace\__loadI64($l4 + 744)));
namespace\__storeI64($l4 + 1624, (namespace\__loadI64($l4 + 736)));
namespace\f191(($l4 + 1624) & 0xFFFFFFFF, ($l4 + 2776) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1640)) < 1))) { goto B1496; }
namespace\f64(($l4 + 1624) & 0xFFFFFFFF);
B1496:
namespace\f186(($l4 + 2776) & 0xFFFFFFFF, 1050208, 2, 1879813331);
F2139::run($l3, 1229864, ($l4 + 2776) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2792)) < 1))) { goto B1504; }
namespace\f64(($l4 + 2776) & 0xFFFFFFFF);
B1504:
if ((($l19 !== 5))) { goto B577; }
if (((namespace\f21($l12, 1058726, 5)))) { goto B577; }
$l18 = 6;
$l7 = 1051842;
goto B576;
B578:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
goto B561;
B577:
$l18 = 5;
$l7 = 1059456;
B576:
namespace\__store24($l4 + 1600, 0, $l18, $l7);
F2139::run($l3, 1229696, ($l4 + 1600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
goto B561;
B575:
F2140::run(($l4 + 712) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 728));
$l33 = (namespace\__loadI64($l4 + 720));
$l17 = (namespace\__loadI32($l4 + 716));
$l35 = (namespace\__loadI32($l4 + 712));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1543; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1543:
namespace\__storeI32($l4 + 2804, $l17);
namespace\__storeI32($l4 + 2800, $l35);
namespace\__storeI64($l4 + 2816, $l18);
namespace\__storeI64($l4 + 2808, $l33);
if (((((int)((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0))) === 0))) { goto B1553; }
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2800) & 0xFFFFFFFF);
goto B561;
B1553:
namespace\__storeI64($l4 + 1664, 0);
namespace\__storeI32($l4 + 1652, 0);
$l7 = (int)(($l7 === 7));
namespace\__storeI64($l4 + 1656, ($l7) ? 5 : 6);
namespace\__storeI32($l4 + 1648, ($l7) ? 1056482 : 1051721);
F2139::run($l3, ($l4 + 1648) & 0xFFFFFFFF, ($l4 + 2800) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2800) & 0xFFFFFFFF);
goto B561;
B574:
if (((namespace\f21($l12, 1058726, 5)))) { goto B573; }
namespace\f65(($l4 + 688) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 704));
$l33 = (namespace\__loadI64($l4 + 696));
$l7 = (namespace\__loadI32($l4 + 692));
$l17 = (namespace\__loadI32($l4 + 688));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1584; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1584:
namespace\__storeI64($l4 + 2864, $l18);
namespace\__storeI64($l4 + 2856, $l33);
namespace\__storeI32($l4 + 2852, $l7);
namespace\__storeI32($l4 + 2848, $l17);
F889::run(($l4 + 672) & 0xFFFFFFFF, ($l4 + 2848) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 672)) !== 1))) { goto B572; }
$t414 = namespace\__loadI64($l4 + 680);
if (((((int)(((\unpack('e', \pack('q', $t414))[1]) >= (0.0)))) === 0))) { goto B571; }
namespace\__storeI64($l27, 0);
namespace\__storeI64($l27 + 8, 0);
namespace\__storeI32($l27 + 16, 0);
namespace\__storeI32($l4 + 2824, 1097352);
namespace\f191(($l4 + 2848) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2864)) < 1))) { goto B1606; }
namespace\f64(($l4 + 2848) & 0xFFFFFFFF);
B1606:
namespace\f186(($l4 + 2824) & 0xFFFFFFFF, 1050208, 2, 1879813331);
F2139::run($l3, 1229480, ($l4 + 2824) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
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
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1646; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1646:
namespace\__storeI32($l4 + 2876, $l7);
namespace\__storeI32($l4 + 2872, $l17);
namespace\__storeI64($l4 + 2888, $l18);
namespace\__storeI64($l4 + 2880, $l33);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0))) { goto B1656; }
F2139::run($l3, 1230176, ($l4 + 2872) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2872) & 0xFFFFFFFF);
goto B561;
B1656:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2872) & 0xFFFFFFFF);
goto B561;
B569:
namespace\f65(($l4 + 624) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 640));
$l33 = (namespace\__loadI64($l4 + 632));
$l7 = (namespace\__loadI32($l4 + 628));
$l17 = (namespace\__loadI32($l4 + 624));
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1679; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1679:
namespace\__storeI64($l4 + 1680, $l33);
namespace\__storeI32($l4 + 1676, $l7);
namespace\__storeI32($l4 + 1672, $l17);
namespace\__storeI64($l4 + 1688, $l18);
F670::run(($l4 + 600) & 0xFFFFFFFF, ($l4 + 1672) & 0xFFFFFFFF);
$l33 = (namespace\__loadI64($l4 + 616));
$l34 = (namespace\__loadI64($l4 + 608));
$l7 = (namespace\__loadI32($l4 + 604));
$l17 = (namespace\__loadI32($l4 + 600));
if ((($l18 < 1))) { goto B1698; }
namespace\f64(($l4 + 1672) & 0xFFFFFFFF);
B1698:
namespace\__storeI64($l4 + 2912, $l33);
namespace\__storeI64($l4 + 2904, $l34);
namespace\__storeI32($l4 + 2900, $l7);
namespace\__storeI32($l4 + 2896, $l17);
if (((((namespace\f383(1229432, ($l4 + 2896) & 0xFFFFFFFF)) & 1) === 0))) { goto B1707; }
F2139::run($l3, 1230560, ($l4 + 2896) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$l9 = 1;
if ((($l33 < 1))) { goto B561; }
namespace\f64(($l4 + 2896) & 0xFFFFFFFF);
goto B561;
B1707:
if ((($l33 < 1))) { goto B561; }
namespace\f64(($l4 + 2896) & 0xFFFFFFFF);
goto B561;
B568:
if ((($l22 === 0))) { goto B1735; }
$l36 = (namespace\f63(1229792, ($l4 + 2992) & 0xFFFFFFFF));
if ((($l18 < 1))) { goto B1740; }
namespace\f64(($l4 + 2992) & 0xFFFFFFFF);
B1740:
$l37 = 1097352;
$l33 = 0;
$l35 = 1;
$l7 = 1058519;
$l18 = 6;
$l38 = 0;
$l17 = 0;
$t452 = $l36;
if ($t452 === 0) { goto B1733; } elseif ($t452 === 1) { goto B1732; } elseif ($t452 === 2) { goto B1731; } elseif ($t452 === 3) { goto B1730; } elseif ($t452 === 4) { goto B1723; } elseif ($t452 === 5) { goto B1723; } elseif ($t452 === 6) { goto B1723; } elseif ($t452 === 7) { goto B1734; } elseif ($t452 === 8) { goto B1734; } elseif ($t452 === 9) { goto B1729; } elseif ($t452 === 10) { goto B1728; } else { goto B1727; }
B1735:
$l17 = (int)(($l18 < -6917529027641081856));
if ((((($l17) ? (((($l18 >> 56) & 255)) & 31) : $l34) !== 6))) { goto B1726; }
if (((namespace\f21(($l17) ? (($l4 + 2992) & 0xFFFFFFFF) : $l7, 1053570, 6)))) { goto B1726; }
if ((($l18 < 1))) { goto B1761; }
namespace\f64(($l4 + 2992) & 0xFFFFFFFF);
B1761:
F2139::run($l3, 1229624, 1230200, ($l4 + 3188) & 0xFFFFFFFF);
goto B561;
B1734:
$l7 = 1058114;
goto B1724;
B1733:
$l37 = 1051826;
$l33 = 4;
goto B1725;
B1732:
$l37 = 1051657;
$l33 = 5;
goto B1725;
B1731:
$l7 = 1054172;
$l18 = 3;
$l17 = 0;
goto B1723;
B1730:
$l7 = 1058502;
$l18 = 23;
$l17 = 1;
$l35 = 1;
goto B1723;
B1729:
$l7 = 1054144;
goto B1724;
B1728:
$l7 = 1055137;
$l17 = 0;
goto B1723;
B1727:
$l7 = 1097352;
$l18 = 0;
$l35 = 1;
$l17 = 0;
$l38 = 1;
$l33 = 0;
$l37 = 1097352;
goto B1723;
B1726:
if (((((namespace\f383(1229816, ($l4 + 2992) & 0xFFFFFFFF)) & 1) === 0))) { goto B1807; }
F2139::run($l3, 1229624, ($l4 + 2992) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2992) & 0xFFFFFFFF);
goto B561;
B1807:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2992) & 0xFFFFFFFF);
goto B561;
B1725:
$l7 = 1054172;
$l18 = 3;
$l17 = 0;
$l38 = 0;
$l35 = 0;
goto B1723;
B1724:
$l18 = 8;
$l17 = 0;
B1723:
namespace\__store24($l4 + 2968, 0, $l33, $l37);
namespace\__store24($l4 + 2944, 0, $l18, $l7);
if (($l35)) { goto B1840; }
F2139::run($l3, 1229552, ($l4 + 2968) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
B1840:
if ((($l17 === 0))) { goto B1847; }
if (((namespace\f21($l7, 1058502, 23)))) { goto B1847; }
F666::run(($l4 + 1264) & 0xFFFFFFFF, $l0, $l1, 1240312);
if (((namespace\__loadI328U($l4 + 1264)))) { goto B1846; }
$l18 = 0;
$l7 = 0;
$l17 = 1097352;
$l33 = 0;
goto B1845;
B1847:
if (($l38)) { goto B561; }
F2139::run($l3, 1230560, ($l4 + 2944) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
goto B561;
B1846:
$l33 = (namespace\__loadI64($l4 + 1288));
$l18 = (namespace\__loadI64($l4 + 1280));
$l7 = (namespace\__loadI32($l4 + 1276));
$l17 = (namespace\__loadI32($l4 + 1272));
B1845:
namespace\__zero24($l4 + 1272);
namespace\__storeI64($l4 + 1264, 0);
namespace\__storeI64($l4 + 1736, $l33);
namespace\__storeI64($l4 + 1728, $l18);
namespace\__storeI32($l4 + 1724, $l7);
namespace\__storeI32($l4 + 1720, $l17);
F2141::run(($l4 + 536) & 0xFFFFFFFF, ($l4 + 1720) & 0xFFFFFFFF);
$l33 = (namespace\__loadI64($l4 + 544));
$l18 = (namespace\__loadI64($l4 + 536));
if ((((namespace\__loadI64($l4 + 1736)) < 1))) { goto B1890; }
namespace\f64(($l4 + 1720) & 0xFFFFFFFF);
B1890:
if ((($l18 !== 1))) { goto B1896; }
namespace\__storeI64($l26, 0);
namespace\__storeI64($l26 + 8, 0);
namespace\__storeI32($l26 + 16, 0);
namespace\__storeI32($l4 + 2920, 1097352);
F2142::run(($l4 + 512) & 0xFFFFFFFF, ((\unpack('e', \pack('q', $l33))[1]) * (-0.5)) + (0.0));
namespace\__storeI64($l4 + 1712, (namespace\__loadI64($l4 + 528)));
namespace\__storeI64($l4 + 1704, (namespace\__loadI64($l4 + 520)));
namespace\__storeI64($l4 + 1696, (namespace\__loadI64($l4 + 512)));
namespace\f191(($l4 + 1696) & 0xFFFFFFFF, ($l4 + 2920) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1712)) < 1))) { goto B1911; }
namespace\f64(($l4 + 1696) & 0xFFFFFFFF);
B1911:
namespace\f186(($l4 + 2920) & 0xFFFFFFFF, 1050208, 2, 1879813331);
F2139::run($l3, 1230560, ($l4 + 2920) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2936)) < 1))) { goto B561; }
namespace\f64(($l4 + 2920) & 0xFFFFFFFF);
goto B561;
B1896:
F2139::run($l3, 1230560, 1247160, ($l4 + 3188) & 0xFFFFFFFF);
goto B561;
B567:
$l17 = (int)(($l18 < -6917529027641081856));
$l33 = namespace\__add64((($l17) ? (((($l18 >> 56) & 255)) & 31) : $l34), -4);
if ((((2 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B1928; }
$l7 = ($l17) ? (($l4 + 2992) & 0xFFFFFFFF) : $l7;
$t485 = ($l33 & 0xFFFFFFFF);
if ($t485 === 0) { goto B1935; } elseif ($t485 === 1) { goto B1936; } elseif ($t485 === 2) { goto B1937; } else { goto B1935; }
B1937:
if (((namespace\f21($l7, 1053570, 6)))) { goto B1928; }
if ((($l18 < 1))) { goto B1944; }
namespace\f64(($l4 + 2992) & 0xFFFFFFFF);
B1944:
F2139::run($l3, 1230584, 1229840, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1229672, 1229840, ($l4 + 3188) & 0xFFFFFFFF);
goto B561;
B1936:
if ((((namespace\f21($l7, 1051657, 5)) === 0))) { goto B1934; }
goto B1928;
B1935:
if ((((namespace\__loadI32($l7)) !== 1952867692))) { goto B1928; }
B1934:
F2139::run($l3, 1229552, ($l4 + 2992) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2992) & 0xFFFFFFFF);
goto B561;
B1928:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 2992) & 0xFFFFFFFF);
goto B561;
B566:
if ((((namespace\__loadI3216U($l12)) === 27765))) { goto B564; }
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
if ((((namespace\__loadI64($l4 + 3128)) < 1))) { goto B1991; }
namespace\f64(($l4 + 3112) & 0xFFFFFFFF);
B1991:
namespace\__storeI64($l4 + 1776, $l18);
namespace\__storeI32($l4 + 1772, $l7);
namespace\__storeI32($l4 + 1768, $l17);
namespace\__storeI64($l4 + 1784, $l33);
F670::run(($l4 + 464) & 0xFFFFFFFF, ($l4 + 1768) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 480));
$l34 = (namespace\__loadI64($l4 + 472));
$l7 = (namespace\__loadI32($l4 + 468));
$l17 = (namespace\__loadI32($l4 + 464));
if ((($l33 < 1))) { goto B2010; }
namespace\f64(($l4 + 1768) & 0xFFFFFFFF);
B2010:
namespace\__storeI64($l4 + 3032, $l18);
namespace\__storeI64($l4 + 3024, $l34);
namespace\__storeI32($l4 + 3020, $l7);
namespace\__storeI32($l4 + 3016, $l17);
if (((((namespace\f383(1230128, ($l4 + 3016) & 0xFFFFFFFF)) & 1) === 0))) { goto B2019; }
F2139::run($l3, 1230392, ($l4 + 3016) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3016) & 0xFFFFFFFF);
goto B561;
B2019:
if ((($l18 < 1))) { goto B561; }
namespace\f64(($l4 + 3016) & 0xFFFFFFFF);
goto B561;
B563:
$l18 = (namespace\__loadI64((($l7 << (3 & 31)) & 0xFFFFFFFF) + 1230824));
$l7 = (namespace\__loadI32((($l7 << (2 & 31)) & 0xFFFFFFFF) + 1230788));
B562:
namespace\__storeI64($l4 + 3056, 0);
namespace\__storeI32($l4 + 3044, 0);
namespace\__storeI32($l4 + 3040, $l7);
namespace\__storeI64($l4 + 3048, $l18);
if ((($l18 === 0))) { goto B561; }
F2139::run($l3, 1230392, ($l4 + 3040) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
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
if ((($l19 !== 2))) { goto B2062; }
if ((((namespace\__loadI3216U($l12)) !== 29288))) { goto B2062; }
$l15 = (namespace\__loadI64($l4 + 3176));
$t520 = namespace\__loadI64($l4 + 3168);
$l14 = (($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t520;
if (((((((int)(($l14 !== 0))) | $l21) & 1) === 0))) { goto B2061; }
if ((($l14 === 0))) { goto B2060; }
$l14 = (namespace\__loadI64($l4 + 3176));
namespace\__storeI64($l4 + 2072, $l14);
namespace\__storeI64($l4 + 2064, (namespace\__loadI64($l4 + 3168)));
namespace\__storeI64($l4 + 2056, (namespace\__loadI64($l4 + 3160)));
if ((($l14 > 0))) { goto B2084; }
if ((($l14 !== -5764607523034234880))) { goto B2083; }
B2084:
namespace\f73(($l4 + 2056) & 0xFFFFFFFF);
B2083:
if ((($l15 < 1))) { goto B2059; }
namespace\f64(($l4 + 3160) & 0xFFFFFFFF);
goto B2059;
B2062:
if ((((namespace\__loadI64($l4 + 3152)) < 1))) { goto B2097; }
namespace\f64(($l4 + 3136) & 0xFFFFFFFF);
B2097:
if ((((namespace\__loadI64($l4 + 3176)) < 1))) { goto B2103; }
namespace\f64(($l4 + 3160) & 0xFFFFFFFF);
B2103:
$l7 = 0;
if ((($l19 !== 3))) { goto B2056; }
$l7 = 1;
if (((((int)(((namespace\f21($l12, 1056082, 3)) !== 0))) | $l10) & 1)) { goto B2056; }
$l7 = 1;
namespace\__storeI328($l2 + 3105, 1);
goto B2056;
B2061:
if ((($l15 < 1))) { goto B2057; }
$l16 = ($l4 + 3160) & 0xFFFFFFFF;
goto B2058;
B2060:
if ((($l15 < 1))) { goto B2125; }
namespace\f64(($l4 + 3160) & 0xFFFFFFFF);
B2125:
namespace\__store24($l4 + 2056, 0, 7, 1088374);
B2059:
namespace\__storeI64($l4 + 2544, (namespace\__loadI64($l4 + 2072)));
namespace\__storeI64($l4 + 2536, (namespace\__loadI64($l4 + 2064)));
namespace\__storeI64($l4 + 2528, (namespace\__loadI64($l4 + 2056)));
F2139::run($l3, 1229696, 1229744, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1230008, ($l4 + 2056) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1230176, ($l4 + 2056) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2544)) < 1))) { goto B2057; }
$l16 = ($l4 + 2528) & 0xFFFFFFFF;
B2058:
namespace\f64($l16);
B2057:
if ((($l7 === 0))) { goto B2151; }
if (((((int)(($l23 <= (1.0)))) === 0))) { goto B2154; }
F2139::run($l3, 1230368, 1230056, ($l4 + 3188) & 0xFFFFFFFF);
goto B2151;
B2154:
namespace\__storeI64($l4 + 2508, 0);
namespace\__storeI32($l4 + 2504, 1097352);
namespace\__storeI64($l4 + 2516, 0);
namespace\__storeI32($l4 + 2524, 0);
F2142::run(($l4 + 344) & 0xFFFFFFFF, $l23 + (-2.0));
namespace\__storeI64($l4 + 1520, (namespace\__loadI64($l4 + 360)));
namespace\__storeI64($l4 + 1512, (namespace\__loadI64($l4 + 352)));
namespace\__storeI64($l4 + 1504, (namespace\__loadI64($l4 + 344)));
namespace\f191(($l4 + 1504) & 0xFFFFFFFF, ($l4 + 2504) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 1520)) < 1))) { goto B2172; }
namespace\f64(($l4 + 1504) & 0xFFFFFFFF);
B2172:
namespace\f186(($l4 + 2504) & 0xFFFFFFFF, 1050208, 2, 1879813331);
F2139::run($l3, 1240312, ($l4 + 2504) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2520)) < 1))) { goto B2151; }
namespace\f64(($l4 + 2504) & 0xFFFFFFFF);
B2151:
$l15 = (namespace\__loadI64($l4 + 3152));
$t553 = namespace\__loadI64($l4 + 3144);
$l18 = (($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t553;
$l14 = (\is_int($v64 = $l18 + -4) ? $v64 : namespace\__add64($l18, -4));
if ((((2 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2187; }
$t555 = ($l14 & 0xFFFFFFFF);
if ($t555 === 0) { goto B2197; } elseif ($t555 === 1) { goto B2196; } elseif ($t555 === 2) { goto B2195; } else { goto B2197; }
B2197:
$l7 = (namespace\__loadI32($l4 + 3136));
if ((((namespace\__loadI32(((($l15 < -6917529027641081856)) ? (($l4 + 3136) & 0xFFFFFFFF) : $l7))) !== 1952867692))) { goto B2187; }
$l14 = 3;
$l17 = 1050207;
goto B2185;
B2196:
$l7 = (namespace\__loadI32($l4 + 3136));
if (((namespace\f21((($l15 < -6917529027641081856)) ? (($l4 + 3136) & 0xFFFFFFFF) : $l7, 1051657, 5)))) { goto B2187; }
goto B2186;
B2195:
$l7 = (namespace\__loadI32($l4 + 3136));
if ((((namespace\f21((($l15 < -6917529027641081856)) ? (($l4 + 3136) & 0xFFFFFFFF) : $l7, 1053570, 6)) === 0))) { goto B2186; }
B2187:
$l7 = 0;
if ((($l15 < 1))) { goto B2056; }
namespace\f64(($l4 + 3136) & 0xFFFFFFFF);
goto B2056;
B2186:
$l14 = 4;
$l17 = 1054303;
B2185:
namespace\__storeI64($l4 + 1496, 0);
namespace\__storeI64($l4 + 1488, $l14);
$l16 = 0;
namespace\__storeI32($l4 + 1484, 0);
namespace\__storeI32($l4 + 1480, $l17);
F2139::run($l3, 1230584, ($l4 + 1480) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l18 !== 5))) { goto B2238; }
$l16 = (int)(((namespace\f21((($l15 < -6917529027641081856)) ? (($l4 + 3136) & 0xFFFFFFFF) : $l7, 1051657, 5)) === 0));
B2238:
if ((($l15 < 1))) { goto B2244; }
namespace\f64(($l4 + 3136) & 0xFFFFFFFF);
B2244:
namespace\__storeI64($l4 + 1472, 0);
$l7 = 0;
namespace\__storeI32($l4 + 1460, 0);
namespace\__storeI64($l4 + 1464, ($l16) ? 3 : 4);
namespace\__storeI32($l4 + 1456, ($l16) ? 1050207 : 1054303);
F2139::run($l3, 1229672, ($l4 + 1456) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
B2056:
if (((($l10 & 1) === 0))) { goto B2256; }
if ((($l7 === 0))) { goto B2259; }
if ((((namespace\f21($l12, 1056082, 3)) === 0))) { goto B2256; }
if ((((namespace\f21($l12, 1054377, 3)) === 0))) { goto B2256; }
B2259:
if ((($l19 !== 6))) { goto B2269; }
if ((((namespace\f21($l12, 1050551, 6)) === 0))) { goto B207; }
B2269:
F2139::run($l3, 1230080, 1230248, ($l4 + 3188) & 0xFFFFFFFF);
B2256:
if ((($l19 !== 2))) { goto B2280; }
if ((((namespace\__loadI3216U($l12)) === 25716))) { goto B2279; }
if ((((namespace\__loadI3216U($l12)) === 26740))) { goto B2279; }
if ((((namespace\__loadI6416U($l12)) !== 29300))) { goto B207; }
goto B2278;
B2280:
if ((($l19 !== 5))) { goto B207; }
$t586 = namespace\__loadI6432U((($l12 + 1) & 0xFFFFFFFF));
$t587 = namespace\__loadI6432U($l12);
$l15 = ($t586 << (32 & 63)) | $t587;
if ((($l15 === 7233173975518767220))) { goto B2278; }
if ((($l15 === 8390047116561442420))) { goto B2278; }
if ((($l15 !== 8747238844642845300))) { goto B207; }
goto B2278;
B2279:
$l12 = ($l4 + 2456) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 4294967295))) { goto B207; }
if ((($l16 > 3))) { goto B207; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B2318; }
$l7 = ($l6 + ((($l11 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7 + 26)) !== 1))) { goto B207; }
$l17 = (namespace\__loadI3216U($l7 + 24));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B2317; }
$l8 = (namespace\__loadI32($l7));
$l7 = ($l13 + ((($l17 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t599 = namespace\__loadI32($l7);
$l15 = (namespace\__loadI64($l7 + 16));
$l17 = (int)(($l15 < -6917529027641081856));
$l1 = ($l17) ? $l7 : $t599;
$t601 = namespace\__loadI64($l7 + 8);
$l15 = ($l17) ? (((($l15 >> 56) & 255)) & 31) : $t601;
$l7 = 1;
if (($l9 & 1)) { goto B2315; }
namespace\__storeI64($l4 + 1112, -5764607523034234880);
namespace\__storeI64($l4 + 1104, $l15);
namespace\__storeI32($l4 + 1100, 0);
namespace\__storeI32($l4 + 1096, $l1);
if (((((namespace\f383(1230464, ($l4 + 1096) & 0xFFFFFFFF)) & 1) === 0))) { goto B2316; }
F666::run(($l4 + 2448) & 0xFFFFFFFF, $l0, $l11, 1230152);
if ((((namespace\__loadI328U($l4 + 2448)) === 0))) { goto B2316; }
namespace\__storeI64($l4 + 2496, (namespace\__loadI64($l12 + 16)));
namespace\__storeI64($l4 + 2488, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l4 + 2480, (namespace\__loadI64($l12)));
namespace\f65(($l4 + 272) & 0xFFFFFFFF, ($l4 + 2480) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 288));
$l14 = (namespace\__loadI64($l4 + 280));
$l17 = (namespace\__loadI32($l4 + 276));
$l9 = (namespace\__loadI32($l4 + 272));
if ((((namespace\__loadI64($l4 + 2496)) < 1))) { goto B2368; }
namespace\f64(($l4 + 2480) & 0xFFFFFFFF);
B2368:
namespace\__storeI64($l4 + 1440, $l14);
namespace\__storeI32($l4 + 1436, $l17);
namespace\__storeI32($l4 + 1432, $l9);
namespace\__storeI64($l4 + 1448, $l18);
F670::run(($l4 + 248) & 0xFFFFFFFF, ($l4 + 1432) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l4 + 264));
$l19 = (namespace\__loadI64($l4 + 256));
$l17 = (namespace\__loadI32($l4 + 252));
$l9 = (namespace\__loadI32($l4 + 248));
if ((($l18 < 1))) { goto B2387; }
namespace\f64(($l4 + 1432) & 0xFFFFFFFF);
B2387:
namespace\__storeI64($l4 + 2440, $l14);
namespace\__storeI64($l4 + 2432, $l19);
namespace\__storeI32($l4 + 2428, $l17);
namespace\__storeI32($l4 + 2424, $l9);
$l17 = (namespace\f383(1229432, ($l4 + 2424) & 0xFFFFFFFF));
if (((($l17 & 1) === 0))) { goto B2397; }
F2139::run($l3, 1230560, ($l4 + 2424) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((($l14 >= 1))) { goto B2396; }
goto B2315;
B2397:
$l7 = 0;
if ((($l14 < 1))) { goto B2315; }
B2396:
namespace\f64(($l4 + 2424) & 0xFFFFFFFF);
$l7 = $l17;
goto B2315;
B2318:
namespace\f48(939906665, 1140);
namespace\__trap();
B2317:
namespace\f48(939906665, 1155);
namespace\__trap();
B2316:
$l7 = 0;
B2315:
if ((($l15 !== 5))) { goto B2424; }
if ((((namespace\f21($l1, 1058726, 5)) === 0))) { goto B2423; }
B2424:
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l9 = $l7;
$l11 = $l8;
continue 1;
B2423:
break;
}
F666::run(($l4 + 2368) & 0xFFFFFFFF, $l0, $l11, 1229576);
if ((((namespace\__loadI328U($l4 + 2368)) === 0))) { goto B2439; }
namespace\__storeI64($l4 + 2416, (namespace\__loadI64($l4 + 2392)));
namespace\__storeI64($l4 + 2408, (namespace\__loadI64($l4 + 2384)));
namespace\__storeI64($l4 + 2400, (namespace\__loadI64($l4 + 2376)));
namespace\f65(($l4 + 224) & 0xFFFFFFFF, ($l4 + 2400) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 2360, (namespace\__loadI64($l4 + 240)));
namespace\__storeI64($l4 + 2352, (namespace\__loadI64($l4 + 232)));
namespace\__storeI64($l4 + 2344, (namespace\__loadI64($l4 + 224)));
if ((((namespace\__loadI64($l4 + 2416)) < 1))) { goto B2456; }
namespace\f64(($l4 + 2400) & 0xFFFFFFFF);
B2456:
if (((namespace\f887(($l4 + 2344) & 0xFFFFFFFF, 1229936)) & 1)) { goto B2464; }
if (((namespace\f887(($l4 + 2344) & 0xFFFFFFFF, 1229888)) & 1)) { goto B2464; }
if (((((namespace\f887(($l4 + 2344) & 0xFFFFFFFF, 1246584)) & 1) === 0))) { goto B2463; }
B2464:
F2139::run($l3, 1245144, ($l4 + 2344) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2360)) < 1))) { goto B2439; }
$l7 = ($l4 + 2344) & 0xFFFFFFFF;
goto B2462;
B2463:
F889::run(($l4 + 208) & 0xFFFFFFFF, ($l4 + 2344) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 208)) !== 1))) { goto B2484; }
$t648 = namespace\__loadI64($l4 + 216);
if (((((int)(((\unpack('e', \pack('q', $t648))[1]) >= (0.0)))) === 0))) { goto B2483; }
namespace\__storeI64($l4 + 2324, 0);
namespace\__storeI32($l4 + 2320, 1097352);
namespace\__storeI64($l4 + 2332, 0);
namespace\__storeI32($l4 + 2340, 0);
namespace\f191(($l4 + 2344) & 0xFFFFFFFF, ($l4 + 2320) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2360)) < 1))) { goto B2496; }
namespace\f64(($l4 + 2344) & 0xFFFFFFFF);
B2496:
namespace\f186(($l4 + 2320) & 0xFFFFFFFF, 1050208, 2, 1879813331);
F2139::run($l3, 1245144, ($l4 + 2320) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 2336)) < 1))) { goto B2439; }
$l7 = ($l4 + 2320) & 0xFFFFFFFF;
goto B2462;
B2484:
if ((((namespace\__loadI64($l4 + 2360)) < 1))) { goto B2439; }
$l7 = ($l4 + 2344) & 0xFFFFFFFF;
goto B2462;
B2483:
if ((((namespace\__loadI64($l4 + 2360)) < 1))) { goto B2439; }
$l7 = ($l4 + 2344) & 0xFFFFFFFF;
B2462:
namespace\f64($l7);
B2439:
F666::run(($l4 + 2264) & 0xFFFFFFFF, $l0, $l11, 1241056);
if ((((namespace\__loadI328U($l4 + 2264)) === 0))) { goto B2524; }
namespace\__storeI64($l4 + 2312, (namespace\__loadI64($l4 + 2288)));
namespace\__storeI64($l4 + 2304, (namespace\__loadI64($l4 + 2280)));
namespace\__storeI64($l4 + 2296, (namespace\__loadI64($l4 + 2272)));
$l23 = (F2143::run(($l4 + 2296) & 0xFFFFFFFF, 1.0));
if ((((namespace\__loadI64($l4 + 2312)) < 1))) { goto B2536; }
namespace\f64(($l4 + 2296) & 0xFFFFFFFF);
B2536:
if (((((int)(($l23 > (0.0)))) === 0))) { goto B2524; }
F2139::run($l3, 1229864, 1230344, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1229696, 1229984, ($l4 + 3188) & 0xFFFFFFFF);
B2524:
F666::run(($l4 + 2208) & 0xFFFFFFFF, $l0, $l11, 1229456);
if ((((namespace\__loadI328U($l4 + 2208)) === 0))) { goto B207; }
namespace\__storeI64($l4 + 2256, (namespace\__loadI64($l4 + 2232)));
namespace\__storeI64($l4 + 2248, (namespace\__loadI64($l4 + 2224)));
namespace\__storeI64($l4 + 2240, (namespace\__loadI64($l4 + 2216)));
namespace\f65(($l4 + 184) & 0xFFFFFFFF, ($l4 + 2240) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 200));
namespace\__storeI64($l4 + 1424, $l18);
namespace\__storeI64($l4 + 1416, (namespace\__loadI64($l4 + 192)));
namespace\__storeI64($l4 + 1408, (namespace\__loadI64($l4 + 184)));
if ((((namespace\__loadI64($l4 + 2256)) < 1))) { goto B2565; }
namespace\f64(($l4 + 2240) & 0xFFFFFFFF);
B2565:
F670::run(($l4 + 160) & 0xFFFFFFFF, ($l4 + 1408) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l4 + 176));
$l14 = (namespace\__loadI64($l4 + 168));
$l7 = (namespace\__loadI32($l4 + 164));
$l0 = (namespace\__loadI32($l4 + 160));
if ((($l18 < 1))) { goto B2580; }
namespace\f64(($l4 + 1408) & 0xFFFFFFFF);
B2580:
namespace\__storeI32($l4 + 2188, $l7);
namespace\__storeI32($l4 + 2184, $l0);
namespace\__storeI64($l4 + 2200, $l15);
namespace\__storeI64($l4 + 2192, $l14);
$l7 = 0;
$l14 = namespace\__add64(((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $l14), -3);
if ((((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2591; }
$t683 = ($l14 & 0xFFFFFFFF);
if ($t683 === 0) { goto B2596; } elseif ($t683 === 1) { goto B2595; } else { goto B2596; }
B2596:
if (((namespace\f21((($l15 < -6917529027641081856)) ? (($l4 + 2184) & 0xFFFFFFFF) : $l0, 1055687, 3)))) { goto B2591; }
if ((($l15 < 1))) { goto B2603; }
namespace\f64(($l4 + 2184) & 0xFFFFFFFF);
B2603:
F2139::run($l3, 1229864, 1230344, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1229696, 1229744, ($l4 + 3188) & 0xFFFFFFFF);
goto B207;
B2595:
$l0 = (($l15 < -6917529027641081856)) ? (($l4 + 2184) & 0xFFFFFFFF) : $l0;
if ((((namespace\__loadI32($l0)) === 1936486243))) { goto B2590; }
$l7 = (int)(((namespace\__loadI32($l0)) === 1701736302));
B2591:
if ((($l15 < 1))) { goto B2619; }
namespace\f64(($l4 + 2184) & 0xFFFFFFFF);
B2619:
if ((($l7 === 0))) { goto B207; }
F2139::run($l3, 1229696, 1232632, ($l4 + 3188) & 0xFFFFFFFF);
goto B207;
B2590:
if ((($l15 < 1))) { goto B2629; }
namespace\f64(($l4 + 2184) & 0xFFFFFFFF);
B2629:
F2139::run($l3, 1229648, 1230344, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1230296, 1230344, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1229768, 1229744, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1230680, 1229744, ($l4 + 3188) & 0xFFFFFFFF);
goto B207;
B2278:
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 4294967295))) { goto B207; }
if ((($l7 > 2))) { goto B207; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B2644; }
$l16 = ($l6 + ((($l11 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l16 + 26)) !== 1))) { goto B207; }
$l17 = (namespace\__loadI3216U($l16 + 24));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B2643; }
$l1 = (namespace\__loadI32($l16));
$l16 = ($l13 + ((($l17 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64($l16 + 16));
$t702 = namespace\__loadI64($l16 + 8);
$l17 = (int)(($l15 < -6917529027641081856));
if ((((($l17) ? (((($l15 >> 56) & 255)) & 31) : $t702) !== 5))) { goto B2664; }
$t704 = namespace\__loadI32($l16);
if ((((namespace\f21(($l17) ? $l16 : $t704, 1058726, 5)) === 0))) { goto B2663; }
B2664:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l11 = $l1;
continue 1;
B2663:
break;
}
F666::run(($l4 + 2128) & 0xFFFFFFFF, $l0, $l11, 1229456);
if ((((namespace\__loadI328U($l4 + 2128)) === 0))) { goto B207; }
namespace\__storeI64($l4 + 2176, (namespace\__loadI64($l4 + 2152)));
namespace\__storeI64($l4 + 2168, (namespace\__loadI64($l4 + 2144)));
namespace\__storeI64($l4 + 2160, (namespace\__loadI64($l4 + 2136)));
namespace\f65(($l4 + 320) & 0xFFFFFFFF, ($l4 + 2160) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 336));
namespace\__storeI64($l4 + 1400, $l18);
namespace\__storeI64($l4 + 1392, (namespace\__loadI64($l4 + 328)));
namespace\__storeI64($l4 + 1384, (namespace\__loadI64($l4 + 320)));
if ((((namespace\__loadI64($l4 + 2176)) >= 1))) { goto B2642; }
goto B2641;
B2644:
namespace\f48(939906665, 1392);
namespace\__trap();
B2643:
namespace\f48(939906665, 1407);
namespace\__trap();
B2642:
namespace\f64(($l4 + 2160) & 0xFFFFFFFF);
B2641:
F670::run(($l4 + 296) & 0xFFFFFFFF, ($l4 + 1384) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l4 + 312));
$l14 = (namespace\__loadI64($l4 + 304));
$l7 = (namespace\__loadI32($l4 + 300));
$l0 = (namespace\__loadI32($l4 + 296));
if ((($l18 < 1))) { goto B2723; }
namespace\f64(($l4 + 1384) & 0xFFFFFFFF);
B2723:
namespace\__storeI64($l4 + 2120, $l15);
namespace\__storeI64($l4 + 2112, $l14);
namespace\__storeI32($l4 + 2108, $l7);
namespace\__storeI32($l4 + 2104, $l0);
if ((($l19 !== 2))) { goto B2736; }
if ((((namespace\__loadI3216U($l12)) !== 29300))) { goto B2735; }
$l7 = (int)(($l15 < -6917529027641081856));
if ((((($l7) ? (((($l15 >> 56) & 255)) & 31) : $l14) !== 4))) { goto B2735; }
if ((((namespace\__loadI32((($l7) ? (($l4 + 2104) & 0xFFFFFFFF) : $l0))) !== 1937207154))) { goto B2735; }
if ((($l15 < 1))) { goto B2733; }
namespace\f64(($l4 + 2104) & 0xFFFFFFFF);
goto B2733;
B2736:
if ((($l19 !== 5))) { goto B2735; }
if ((((namespace\f21($l12, 1050011, 5)) === 0))) { goto B2734; }
if ((((namespace\f21($l12, 1059871, 5)) === 0))) { goto B2734; }
if ((((namespace\f21($l12, 1050892, 5)) === 0))) { goto B2734; }
B2735:
if ((($l15 < 1))) { goto B207; }
namespace\f64(($l4 + 2104) & 0xFFFFFFFF);
goto B207;
B2734:
$l7 = (int)(($l15 < -6917529027641081856));
if ((((($l7) ? (((($l15 >> 56) & 255)) & 31) : $l14) !== 6))) { goto B2732; }
$l0 = (namespace\f21(($l7) ? (($l4 + 2104) & 0xFFFFFFFF) : $l0, 1052563, 6));
if ((($l15 < 1))) { goto B2775; }
namespace\f64(($l4 + 2104) & 0xFFFFFFFF);
B2775:
if (($l0)) { goto B207; }
B2733:
F2139::run($l3, 1230632, 1230344, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1230368, 1230344, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1229600, 1229744, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1229720, 1229744, ($l4 + 3188) & 0xFFFFFFFF);
goto B207;
B2732:
if ((($l15 < 1))) { goto B207; }
namespace\f64(($l4 + 2104) & 0xFFFFFFFF);
B207:
$__bloodpdfEngineG0 = ($l4 + 3488) & 0xFFFFFFFF;
}
}
