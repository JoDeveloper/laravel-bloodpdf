<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F407 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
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
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l3 = ($__bloodpdfEngineG0 - 1680) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__zero24($l3 + 920);
$l4 = ($l3 + 748) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l1 + 8));
$l6 = ((($l3 + 200) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF;
$l7 = ($l3 + 528) & 0xFFFFFFFF;
$l8 = ((($l3 + 584) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF;
$l9 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 14))) { goto B59; }
if ((($l5 === $l10))) { goto B58; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l1)) + $l9) & 0xFFFFFFFF))) !== 1))) { goto B66; }
$l11 = (((($l9 + 4294967295) & 0xFFFFFFFF) < 13)) ? $l9 : 0;
$l12 = $l11 & 255;
if ((($l12 <= 12))) { goto B72; }
$l13 = 1052738;
$l14 = 12;
goto B71;
B72:
$l13 = (namespace\__loadI32((($l12 << (2 & 31)) & 0xFFFFFFFF) + 1218704));
$l14 = (namespace\__loadI64((($l12 << (3 & 31)) & 0xFFFFFFFF) + 1218600));
B71:
F691::run(($l3 + 584) & 0xFFFFFFFF, $l11);
namespace\__fill($__bloodpdfEngineM, $l8, 0, 72);
namespace\__storeI64($l4, 0);
namespace\__storeI64($l4 + 8, 0);
namespace\__storeI32($l4 + 16, 0);
namespace\__storeI328($l3 + 772, 0);
namespace\__storeI32($l3 + 768, $l9);
namespace\__store24($l3 + 624, 0, $l14, $l13);
namespace\__storeI32($l3 + 744, 1098060);
namespace\__store24($l3 + 648, 0, $l14, $l13);
$t9 = F68::run(($l3 + 920) & 0xFFFFFFFF, 192, 491623999);
namespace\__copy($__bloodpdfEngineM, $t9, ($l3 + 584) & 0xFFFFFFFF, 192);
B66:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
B59:
$l15 = ((($l3 + 392) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l16 = ((($l3 + 392) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF;
$l17 = ($l3 + 460) & 0xFFFFFFFF;
$l18 = ((($l3 + 392) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l19 = (($l3 + 776) & 0xFFFFFFFF) | 4;
$l20 = (namespace\__loadI64($l1 + 32));
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l20))) { goto B124; }
$l9 = ($l10 & 0xFFFFFFFF);
$l21 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l10 = $l21;
$l22 = ((namespace\__loadI32($l1 + 24)) + ((($l9 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l22 + 1616)) !== 1))) { continue 1; }
$l14 = (namespace\__loadI64($l22 + 1168));
if ((!namespace\__ltu64(((\is_int($v64 = $l14 + -65536) ? $v64 : namespace\__add64($l14, -65536))), -65535))) { goto B135; }
$l4 = 1050946;
$l13 = 0;
$l10 = 26;
$l14 = 0;
goto B121;
B135:
$l12 = (namespace\__loadI32($l22 + 1304));
$l23 = (namespace\__loadI64($l22 + 1312));
$l24 = (int)(($l23 === 0));
$l4 = ($l24) ? 1299392 : $l12;
$t19 = namespace\__loadI32($l22 + 1160);
$l9 = (($l14 === 0)) ? 1299392 : $t19;
$l25 = ($l22 + 792) & 0xFFFFFFFF;
$l11 = (namespace\__loadI32($l22 + 1184));
$l5 = (namespace\__loadI64($l22 + 1192));
$l26 = 0;
namespace\__storeI64($l3 + 1368, 0);
namespace\__storeI64($l3 + 1376, 0);
namespace\__storeI64($l3 + 1384, 0);
$l13 = (namespace\__loadI32($l22 + 64));
$l27 = (namespace\__loadI64($l22 + 72));
$l28 = (namespace\__loadI32($l22 + 40));
$l29 = (namespace\__loadI64($l22 + 48));
$l30 = $l14 << (2 & 63);
namespace\f97(($l3 + 1344) & 0xFFFFFFFF, (\is_int($v64 = $l30 + 4) ? $v64 : namespace\__add64($l30, 4)));
$l31 = (($l29 === 0)) ? 1299392 : $l28;
$l32 = (($l27 === 0)) ? 1299392 : $l13;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = ($l9 + (((($l10 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l33 = ($l26 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l10))) { goto B183; }
F692::run(($l3 + 1344) & 0xFFFFFFFF, $l33);
$l8 = (namespace\__loadI3216U($l13));
if ((($l8 === 65535))) { goto B190; }
$t29 = namespace\__loadI3216U($l22 + 772);
if ((($l8 >= $t29))) { goto B190; }
$l34 = $l8;
$l8 = (F693::run($l22, $l34));
$l35 = (F693::run($l22, (\is_int($v64 = $l34 + 1) ? $v64 : namespace\__add64($l34, 1))));
if ((($l35 <= $l8))) { goto B190; }
$l34 = (namespace\__loadI6432U($l22 + 720));
$l36 = $l35;
if ((!namespace\__ltu64($l29, ((\is_int($v64 = $l34 + $l36) ? $v64 : namespace\__add64($l34, $l36)))))) { goto B189; }
B190:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l13 = ($l13 + 2) & 0xFFFFFFFF;
continue 1;
B189:
break;
}
$l37 = $l8;
$l38 = (\is_int($v64 = $l34 + $l37) ? $v64 : namespace\__add64($l34, $l37));
$l39 = (\is_int($v64 = $l36 - $l37) ? $v64 : namespace\__sub64($l36, $l37));
namespace\f213(($l3 + 1368) & 0xFFFFFFFF, ($l31 + (($l38 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l39);
if (((($l39 ^ \PHP_INT_MIN) < (10 ^ \PHP_INT_MIN)))) { goto B221; }
if (((namespace\__s32((namespace\__s16_32((F694::run($l31, $l29, $l38)) & 65535))) > namespace\__s32(4294967295)))) { goto B221; }
$l40 = (\is_int($v64 = $l38 + 2) ? $v64 : namespace\__add64($l38, 2));
$l34 = 10;
$l41 = (namespace\__loadI64($l3 + 1376));
$l8 = (namespace\__loadI32($l3 + 1368));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l36 = (\is_int($v64 = $l34 + 4) ? $v64 : namespace\__add64($l34, 4));
if (((($l36 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B176; }
if (((($l39 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B221; }
$l13 = (namespace\f695($l31, $l29, (\is_int($v64 = $l34 + $l38) ? $v64 : namespace\__add64($l34, $l38))));
$t44 = namespace\f695($l31, $l29, (\is_int($v64 = $l40 + $l34) ? $v64 : namespace\__add64($l40, $l34)));
F587::run(($l3 + 184) & 0xFFFFFFFF, $l25, $t44 & 65535);
$l36 = (\is_int($v64 = $l26 + $l34) ? $v64 : namespace\__add64($l26, $l34));
if (((($l36 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B177; }
$l37 = (\is_int($v64 = $l36 + 2) ? $v64 : namespace\__add64($l36, 2));
if (((($l37 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B178; }
$l36 = (namespace\__loadI64($l3 + 184));
F696::run($l8, $l41, $l37, ((($l36 & 255) === 1)) ? ((((($l36 >> 32) & 4294967295)) & 0xFFFFFFFF)) : 0);
$l34 = namespace\__add64((($l13 & 1) ? 8 : 6), $l34);
if (((($l13 & 8) === 0))) { goto B255; }
$l36 = 2;
goto B254;
B255:
if (((($l13 & 64) === 0))) { goto B261; }
$l36 = 4;
goto B254;
B261:
$l36 = (($l13 >> (4 & 31)) & 8);
B254:
$l34 = (\is_int($v64 = $l34 + $l36) ? $v64 : namespace\__add64($l34, $l36));
if (($l13 & 32)) { continue 1; }
break;
}
B221:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l26 = (namespace\__loadI64($l3 + 1376));
if (((($l26 & 3) === 0))) { continue 2; }
namespace\f99(($l3 + 1368) & 0xFFFFFFFF, 0);
continue 1;
}
B183:
break;
}
F692::run(($l3 + 1344) & 0xFFFFFFFF, $l33);
if ((($l26 !== 0))) { goto B289; }
F697::run(($l3 + 1368) & 0xFFFFFFFF, 0);
B289:
namespace\f97(($l3 + 1320) & 0xFFFFFFFF, $l30);
$l36 = (namespace\__loadI6416U($l22 + 768));
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l10))) { goto B298; }
$l13 = (namespace\__loadI3216U($l9));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B306; }
$l34 = (namespace\__loadI6416U($l11));
if ((($l34 === 65535))) { goto B306; }
$l33 = ((namespace\__divu64((namespace\__add64(((\is_int($v64 = $l34 * $l36) ? $v64 : namespace\__mul64($l34, $l36))), 500)), 1000)) & 0xFFFFFFFF);
goto B305;
B306:
$l33 = (F258::run($l22, $l13));
B305:
$l8 = 0;
$l35 = $l13 & 65535;
if ((($l35 === 65535))) { goto B320; }
$t62 = namespace\__loadI3216U($l22 + 772);
if ((($l35 >= $t62))) { goto B320; }
$l34 = $l13 & 65535;
$l26 = (namespace\__loadI6432U($l22 + 704));
$l13 = (namespace\__loadI3216U($l22 + 774));
if ((($l35 >= ($l13 & 65535)))) { goto B331; }
$l34 = namespace\__add64(($l34 << (2 & 63)), $l26);
if ((namespace\__ltu64($l29, ((\is_int($v64 = $l34 + 4) ? $v64 : namespace\__add64($l34, 4)))))) { goto B320; }
$l34 = (\is_int($v64 = $l34 + 2) ? $v64 : namespace\__add64($l34, 2));
goto B330;
B331:
$l30 = $l13 & 65535;
$l34 = namespace\__add64((namespace\__add64((((\is_int($v64 = $l34 - $l30) ? $v64 : namespace\__sub64($l34, $l30))) << (1 & 63)), ($l30 << (2 & 63)))), $l26);
if ((namespace\__ltu64($l29, ((\is_int($v64 = $l34 + 2) ? $v64 : namespace\__add64($l34, 2)))))) { goto B320; }
B330:
$l8 = (F694::run($l28, $l29, $l34));
B320:
F698::run(($l3 + 1320) & 0xFFFFFFFF, $l33);
F698::run(($l3 + 1320) & 0xFFFFFFFF, $l8);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l9 = ($l9 + 2) & 0xFFFFFFFF;
$l11 = ($l11 + 2) & 0xFFFFFFFF;
continue 1;
}
B298:
F699::run(($l3 + 1576) & 0xFFFFFFFF, $l32, $l27, 1751474532);
if (((namespace\__loadI328U($l3 + 1576)))) { goto B361; }
$l9 = (namespace\__loadI32($l3 + 1592));
namespace\f97(($l3 + 1296) & 0xFFFFFFFF, 54);
if ((namespace\__ltu64($l29, ((\is_int($v64 = $l9 + 54) ? $v64 : namespace\__add64($l9, 54)))))) { goto B359; }
namespace\f213(($l3 + 1296) & 0xFFFFFFFF, ($l28 + $l9) & 0xFFFFFFFF, 54);
$l9 = (namespace\__loadI32($l3 + 1296));
$l10 = (namespace\__loadI64($l3 + 1304));
F700::run($l9, $l10, 8, 0);
F696::run($l9, $l10, 50, 1);
F696::run($l9, $l10, 52, 0);
F699::run(($l3 + 1576) & 0xFFFFFFFF, $l32, $l27, 1751672161);
if ((((namespace\__loadI328U($l3 + 1576)) === 0))) { goto B360; }
$l14 = (namespace\__loadI64($l3 + 1600));
$l10 = (namespace\__loadI64($l3 + 1592));
$l13 = (namespace\__loadI32($l3 + 1588));
$l4 = (namespace\__loadI32($l3 + 1584));
if ((((namespace\__loadI64($l3 + 1312)) === 0))) { goto B390; }
namespace\f85($l9);
B390:
if ((((namespace\__loadI64($l3 + 1336)) === 0))) { goto B396; }
namespace\f85((namespace\__loadI6432U($l3 + 1320)));
B396:
if ((((namespace\__loadI64($l3 + 1360)) === 0))) { goto B403; }
namespace\f85((namespace\__loadI6432U($l3 + 1344)));
B403:
if (((((int)(((namespace\__loadI64($l3 + 1384)) === 0))) === 0))) { goto B122; }
goto B121;
B361:
$l14 = (namespace\__loadI64($l3 + 1600));
$l10 = (namespace\__loadI64($l3 + 1592));
$l13 = (namespace\__loadI32($l3 + 1588));
$l4 = (namespace\__loadI32($l3 + 1584));
if ((((namespace\__loadI64($l3 + 1336)) === 0))) { goto B423; }
namespace\f85((namespace\__loadI6432U($l3 + 1320)));
B423:
if ((((namespace\__loadI64($l3 + 1360)) === 0))) { goto B430; }
namespace\f85((namespace\__loadI6432U($l3 + 1344)));
B430:
if ((((namespace\__loadI64($l3 + 1384)) === 0))) { goto B121; }
goto B122;
B360:
$l13 = (namespace\__loadI32($l3 + 1592));
namespace\f97(($l3 + 1272) & 0xFFFFFFFF, 36);
if ((namespace\__ltu64($l29, ((\is_int($v64 = $l13 + 36) ? $v64 : namespace\__add64($l13, 36)))))) { goto B445; }
namespace\f213(($l3 + 1272) & 0xFFFFFFFF, ($l28 + $l13) & 0xFFFFFFFF, 36);
$l11 = (namespace\__loadI32($l3 + 1272));
$t107 = namespace\__loadI64($l3 + 1280);
$l13 = ($l14 & 0xFFFFFFFF);
F696::run($l11, $t107, 34, $l13);
F699::run(($l3 + 1576) & 0xFFFFFFFF, $l32, $l27, 1835104368);
if (((namespace\__loadI328U($l3 + 1576)))) { goto B123; }
$l9 = (namespace\__loadI32($l3 + 1592));
$l10 = (namespace\__loadI6432U($l3 + 1596));
namespace\f97(($l3 + 1248) & 0xFFFFFFFF, $l10);
if ((namespace\__ltu64($l29, ((\is_int($v64 = $l10 + $l9) ? $v64 : namespace\__add64($l10, $l9)))))) { goto B463; }
namespace\f213(($l3 + 1248) & 0xFFFFFFFF, ($l28 + $l9) & 0xFFFFFFFF, $l10);
$t113 = namespace\__loadI32($l3 + 1248);
$t114 = namespace\__loadI64($l3 + 1256);
F696::run($t113, $t114, 4, $l13);
namespace\__storeI64($l3 + 1152, (namespace\__loadI64($l3 + 1312)));
namespace\__storeI64($l3 + 1144, (namespace\__loadI64($l3 + 1304)));
namespace\__storeI64($l3 + 1136, (namespace\__loadI64($l3 + 1296)));
namespace\__storeI64($l3 + 1112, (namespace\__loadI64($l3 + 1272)));
namespace\__storeI64($l3 + 1120, (namespace\__loadI64($l3 + 1280)));
namespace\__storeI64($l3 + 1128, (namespace\__loadI64($l3 + 1288)));
namespace\__storeI64($l3 + 1088, (namespace\__loadI64($l3 + 1248)));
namespace\__storeI64($l3 + 1096, (namespace\__loadI64($l3 + 1256)));
namespace\__storeI64($l3 + 1104, (namespace\__loadI64($l3 + 1264)));
namespace\__storeI64($l3 + 1080, (namespace\__loadI64($l3 + 1336)));
namespace\__storeI64($l3 + 1072, (namespace\__loadI64($l3 + 1328)));
namespace\__storeI64($l3 + 1064, (namespace\__loadI64($l3 + 1320)));
namespace\__storeI64($l3 + 1040, (namespace\__loadI64($l3 + 1344)));
namespace\__storeI64($l3 + 1048, (namespace\__loadI64($l3 + 1352)));
namespace\__storeI64($l3 + 1056, (namespace\__loadI64($l3 + 1360)));
namespace\__storeI64($l3 + 1016, (namespace\__loadI64($l3 + 1368)));
namespace\__storeI64($l3 + 1024, (namespace\__loadI64($l3 + 1376)));
namespace\__storeI64($l3 + 1032, (namespace\__loadI64($l3 + 1384)));
$l10 = 0;
$l9 = 0;
$l14 = 0;
if (($l24)) { goto B509; }
namespace\f78(($l3 + 160) & 0xFFFFFFFF, 0, 0, 0, 8, $l23, 0, 2344548699);
$l9 = (namespace\__loadI32($l3 + 160));
$l14 = (namespace\__loadI64($l3 + 176));
B509:
namespace\__store24($l3 + 1576, $l14, 0, $l9);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === $l10))) { goto B522; }
$l9 = (namespace\__loadI32($l4));
if ((($l9 > 1114111))) { goto B527; }
namespace\__storeI64((namespace\f74(($l3 + 1576) & 0xFFFFFFFF, 8, 2344548699)), ($l9 << (32 & 63)) | $l10);
B527:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
B522:
$l8 = (namespace\__loadI32($l3 + 1576));
$l26 = (namespace\__loadI64($l3 + 1584));
F701::run($l8, $l26);
$l5 = 0;
namespace\__zero24($l3 + 1544);
$l24 = 0;
$l14 = 0;
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l36 = ((($l26 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l26;
$l9 = ($l8 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l42 = ($l5 & 0xFFFFFFFF);
$l11 = ((($l24 + (($l42 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = $l14;
if ((($l26 === $l10))) { goto B562; }
if ((($l36 !== $l10))) { goto B561; }
namespace\f48(1172274349, 43);
namespace\__trap();
B562:
if ((((namespace\__loadI64($l3 + 1592)) === 0))) { goto B571; }
namespace\f85($l8);
B571:
$l14 = 0;
namespace\__zero24($l3 + 1512);
namespace\__storeI64($l3 + 1608, 0);
namespace\__storeI64($l3 + 1616, 0);
namespace\__storeI64($l3 + 1624, 0);
namespace\__storeI64($l3 + 1488, 0);
namespace\__storeI64($l3 + 1496, 0);
namespace\__storeI64($l3 + 1504, 0);
$l25 = ($l24 + 12) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B588; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B593; }
$l10 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l4 = ((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l9 = ($l25 + $l4) & 0xFFFFFFFF;
$l4 = ($l24 + $l4) & 0xFFFFFFFF;
$l33 = (namespace\__loadI3216U($l4 + 4));
$l13 = $l33;
$l8 = (namespace\__loadI32($l4));
$l4 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l34 !== $l10))) { goto B613; }
$l14 = $l34;
goto B612;
B613:
if ((($l5 === $l10))) { goto B611; }
$l11 = (($l4 & 65535) + 1) & 0xFFFFFFFF;
$l12 = $l11 & 65535;
if ((($l12 !== $l11))) { goto B610; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$t153 = namespace\__loadI3216U((($l9 + 4294967292) & 0xFFFFFFFF));
if ((($l12 !== $t153))) { goto B612; }
$l11 = (($l13 & 65535) + 1) & 0xFFFFFFFF;
$l12 = $l11 & 65535;
if ((($l12 !== $l11))) { goto B609; }
if ((((namespace\__loadI3216U($l9)) === $l12))) { goto B608; }
$l14 = $l10;
B612:
namespace\__storeI3216((namespace\f74(($l3 + 1512) & 0xFFFFFFFF, 2, 2344548699)), $l8);
namespace\__storeI3216((namespace\f74(($l3 + 1608) & 0xFFFFFFFF, 2, 2344548699)), $l4);
namespace\__storeI3216((namespace\f74(($l3 + 1488) & 0xFFFFFFFF, 2, 2344548699)), ($l33 - $l8) & 0xFFFFFFFF);
continue 2;
B611:
namespace\f48(1172274349, 126);
namespace\__trap();
B610:
namespace\f45(1172274349, 130);
namespace\__trap();
B609:
namespace\f45(1172274349, 138);
namespace\__trap();
B608:
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
B593:
break;
}
namespace\f48(1172274349, 98);
namespace\__trap();
B588:
namespace\__storeI3216((namespace\f74(($l3 + 1512) & 0xFFFFFFFF, 2, 2344548699)), 65535);
namespace\__storeI3216((namespace\f74(($l3 + 1608) & 0xFFFFFFFF, 2, 2344548699)), 65535);
namespace\__storeI3216((namespace\f74(($l3 + 1488) & 0xFFFFFFFF, 2, 2344548699)), 1);
$l10 = (namespace\__loadI64($l3 + 1520));
$l11 = ($l10 & 0xFFFFFFFF);
$l13 = ($l11 << (1 & 31)) & 0xFFFFFFFF;
$l14 = $l13 & 65534;
$l9 = 2;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((namespace\__ltu64($l14, (($l9 & 65535) << (1 & 63))))) { goto B683; }
$l4 = (($l4 & 65535) + 1) & 0xFFFFFFFF;
if (((($l4 & 65535) !== $l4))) { goto B682; }
$l9 = ($l9 << (1 & 31)) & 0xFFFFFFFF;
continue 1;
}
B683:
namespace\__zero24($l3 + 1464);
F702::run(($l3 + 1464) & 0xFFFFFFFF, 1024);
F698::run(($l3 + 1464) & 0xFFFFFFFF, ((($l11 << (3 & 31)) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF);
F702::run(($l3 + 1464) & 0xFFFFFFFF, 0);
F698::run(($l3 + 1464) & 0xFFFFFFFF, $l13);
F698::run(($l3 + 1464) & 0xFFFFFFFF, $l9);
F698::run(($l3 + 1464) & 0xFFFFFFFF, $l4);
$l4 = (($l13 & 65535) - ($l9 & 65535)) & 0xFFFFFFFF;
if (((($l4 & 65535) !== $l4))) { goto B681; }
$l14 = 0;
$l26 = (namespace\__loadI64($l3 + 1616));
$l13 = (namespace\__loadI32($l3 + 1608));
$l9 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
F698::run(($l3 + 1464) & 0xFFFFFFFF, $l4);
if ((($l10 === $l14))) { goto B717; }
if ((($l26 !== $l14))) { goto B716; }
namespace\f48(1172274349, 260);
namespace\__trap();
B717:
if ((((namespace\__loadI64($l3 + 1624)) === 0))) { goto B680; }
namespace\f85($l13);
goto B680;
B716:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l4 = (namespace\__loadI3216U($l9));
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
B682:
namespace\f45(1172274349, 218);
namespace\__trap();
B681:
namespace\f45(1172274349, 252);
namespace\__trap();
B680:
$l4 = 0;
$l14 = $l10;
$l13 = (namespace\__loadI32($l3 + 1512));
$l9 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
F698::run(($l3 + 1464) & 0xFFFFFFFF, $l4);
if ((($l14 === 0))) { goto B749; }
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l4 = (namespace\__loadI3216U($l9));
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
B749:
if ((((namespace\__loadI64($l3 + 1528)) === 0))) { goto B762; }
namespace\f85($l13);
B762:
$l14 = 0;
$l26 = (namespace\__loadI64($l3 + 1496));
$l4 = (namespace\__loadI32($l3 + 1488));
$l9 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l14))) { goto B782; }
if ((($l26 !== $l14))) { goto B781; }
namespace\f48(1172274349, 279);
namespace\__trap();
B782:
if ((((namespace\__loadI64($l3 + 1504)) === 0))) { goto B790; }
namespace\f85($l4);
B790:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B796; }
F702::run(($l3 + 1464) & 0xFFFFFFFF, 0);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
continue 1;
}
B796:
$l36 = (namespace\__loadI64($l3 + 1480));
$l23 = (namespace\__loadI64($l3 + 1472));
$l43 = (namespace\__loadI32($l3 + 1464));
$l44 = (int)(!(($l34 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)));
if (($l44)) { goto B775; }
$l10 = 0;
namespace\__zero24($l3 + 1440);
$l26 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l10 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B776; }
$l9 = ($l10 & 0xFFFFFFFF);
$t192 = ($l42 + ($l9 ^ 4294967295)) & 0xFFFFFFFF;
$l9 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$l4 = ($l24 + $l9) & 0xFFFFFFFF;
$l12 = (namespace\__loadI32($l4));
$l45 = ($t192 + $l12) & 0xFFFFFFFF;
$l34 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l9 = ($l25 + $l9) & 0xFFFFFFFF;
$l33 = (namespace\__loadI3216U($l4 + 4));
$l4 = 0;
$l35 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = $l34;
if ((($l5 !== $l14))) { goto B840; }
$l8 = $l45;
$l14 = $l5;
goto B837;
B840:
$l8 = ($l12 + $l4) & 0xFFFFFFFF;
$l13 = ($l8 + 1) & 0xFFFFFFFF;
if ((($l13 === 0))) { goto B778; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
if ((((namespace\__loadI32((($l9 + 4294967292) & 0xFFFFFFFF))) === $l13))) { goto B853; }
$l8 = $l35;
$l14 = $l10;
goto B837;
B853:
$l34 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l11 = (namespace\__loadI3216U($l9));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l35 = $l13;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
if ((($l11 === (($l33 + $l4) & 0xFFFFFFFF)))) { continue 1; }
break;
}
B837:
F692::run(($l3 + 1440) & 0xFFFFFFFF, $l12);
F692::run(($l3 + 1440) & 0xFFFFFFFF, $l8);
F692::run(($l3 + 1440) & 0xFFFFFFFF, $l33);
$l26 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
if ((($l26 === 0))) { goto B777; }
$l10 = $l14;
continue 1;
}
B781:
$t202 = namespace\__loadI3216U($l9);
F698::run(($l3 + 1464) & 0xFFFFFFFF, $t202);
$l9 = ($l9 + 2) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B778:
namespace\f45(1172274349, 341);
namespace\__trap();
B777:
namespace\f45(1172274349, 383);
namespace\__trap();
B776:
if ((((namespace\__loadI64($l3 + 1560)) === 0))) { goto B895; }
namespace\f85($l24);
B895:
namespace\__zero24($l3 + 1416);
F702::run(($l3 + 1416) & 0xFFFFFFFF, 3072);
F702::run(($l3 + 1416) & 0xFFFFFFFF, 0);
namespace\f20(($l3 + 144) & 0xFFFFFFFF, $l26, 0, 12, 0);
if (((((int)(((namespace\__loadI64($l3 + 152)) === 0))) === 0))) { goto B908; }
$l10 = (namespace\__loadI64($l3 + 144));
$l14 = (\is_int($v64 = $l10 + 16) ? $v64 : namespace\__add64($l10, 16));
if (((($l14 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B907; }
F692::run(($l3 + 1416) & 0xFFFFFFFF, ($l14 & 0xFFFFFFFF));
F697::run(($l3 + 1416) & 0xFFFFFFFF, 0);
F692::run(($l3 + 1416) & 0xFFFFFFFF, ($l26 & 0xFFFFFFFF));
$l9 = (namespace\__loadI32($l3 + 1440));
$l10 = (namespace\__loadI64($l3 + 1448));
namespace\f213(($l3 + 1416) & 0xFFFFFFFF, (($l10 === 0)) ? 1299392 : $l9, $l10);
if ((((namespace\__loadI64($l3 + 1456)) === 0))) { goto B925; }
namespace\f85($l9);
B925:
$l4 = (int)(((namespace\__loadI64($l3 + 1432)) === 0));
$l9 = 2;
$l10 = (namespace\__loadI64($l3 + 1424));
$l13 = (namespace\__loadI32($l3 + 1416));
goto B774;
B908:
namespace\f45(1172274349, 403);
namespace\__trap();
B907:
namespace\f45(1172274349, 401);
namespace\__trap();
B775:
$l4 = 1;
$l13 = 0;
$l10 = 0;
if ((((namespace\__loadI64($l3 + 1560)) === 0))) { goto B949; }
namespace\f85($l24);
$l4 = 1;
B949:
$l9 = 1;
B774:
namespace\__zero24($l3 + 1392);
F702::run(($l3 + 1392) & 0xFFFFFFFF, 0);
F698::run(($l3 + 1392) & 0xFFFFFFFF, $l9);
F702::run(($l3 + 1392) & 0xFFFFFFFF, 768);
F702::run(($l3 + 1392) & 0xFFFFFFFF, 256);
$l9 = (($l9 << (3 & 31)) & 0xFFFFFFFF) | 4;
F692::run(($l3 + 1392) & 0xFFFFFFFF, $l9);
if (($l44)) { goto B972; }
F702::run(($l3 + 1392) & 0xFFFFFFFF, 768);
F702::run(($l3 + 1392) & 0xFFFFFFFF, 2560);
$l11 = ($l9 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((($l11 < $l9))) { goto B971; }
F692::run(($l3 + 1392) & 0xFFFFFFFF, $l11);
B972:
namespace\f213(($l3 + 1392) & 0xFFFFFFFF, (($l23 === 0)) ? 1299392 : $l43, $l23);
if ((($l36 === 0))) { goto B983; }
namespace\f85($l43);
B983:
if (($l44)) { goto B988; }
namespace\f213(($l3 + 1392) & 0xFFFFFFFF, (($l10 === 0)) ? 1299392 : $l13, $l10);
B988:
if (($l4)) { goto B993; }
namespace\f85($l13);
B993:
namespace\__storeI64($l3 + 1008, (namespace\__loadI64($l3 + 1408)));
namespace\__storeI64($l3 + 1000, (namespace\__loadI64($l3 + 1400)));
namespace\__storeI64($l3 + 992, (namespace\__loadI64($l3 + 1392)));
$l10 = (namespace\__loadI64((($l22 + 104) & 0xFFFFFFFF)));
$t227 = namespace\__loadI64((($l22 + 96) & 0xFFFFFFFF));
if (((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t227) === 0))) { goto B1005; }
$l10 = (namespace\__loadI64($l22 + 104));
namespace\__storeI64($l3 + 1592, $l10);
namespace\__storeI64($l3 + 1584, (namespace\__loadI64($l22 + 96)));
namespace\__storeI64($l3 + 1576, (namespace\__loadI64($l22 + 88)));
if ((($l10 > 0))) { goto B1018; }
if ((($l10 !== -5764607523034234880))) { goto B1004; }
B1018:
namespace\f73(($l3 + 1576) & 0xFFFFFFFF);
goto B1004;
B1005:
namespace\__store24($l3 + 1576, 0, 8, 1062103);
B1004:
$l10 = (namespace\__loadI64((($l22 + 128) & 0xFFFFFFFF)));
$t235 = namespace\__loadI64((($l22 + 120) & 0xFFFFFFFF));
if (((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t235) === 0))) { goto B1033; }
$l9 = ($l22 + 112) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l3 + 1560, $l10);
namespace\__storeI64($l3 + 1552, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l3 + 1544, (namespace\__loadI64($l9)));
if ((($l10 > 0))) { goto B1047; }
if ((($l10 !== -5764607523034234880))) { goto B1032; }
B1047:
namespace\f73(($l3 + 1544) & 0xFFFFFFFF);
goto B1032;
B1033:
namespace\__store24($l3 + 1544, 0, 15, 1052112);
B1032:
namespace\__zero24($l3 + 1512);
namespace\f75(($l3 + 128) & 0xFFFFFFFF, 0, 3, 0, 2, 820831263);
$l26 = (namespace\__loadI64($l3 + 128));
$l12 = ($l26 & 0xFFFFFFFF);
namespace\__storeI64($l12, 1688867040264193);
$l10 = (namespace\__loadI64($l3 + 1592));
namespace\__storeI64($l3 + 1432, $l10);
namespace\__storeI64($l3 + 1416, (namespace\__loadI64($l3 + 1576)));
namespace\__storeI64($l3 + 1424, (namespace\__loadI64($l3 + 1584)));
if ((($l10 > 0))) { goto B1077; }
if ((($l10 !== -5764607523034234880))) { goto B1076; }
B1077:
namespace\f73(($l3 + 1416) & 0xFFFFFFFF);
B1076:
$l14 = 0;
namespace\f75(($l3 + 112) & 0xFFFFFFFF, 0, 3, 0, 24, 820831263);
$l34 = (namespace\__loadI64($l3 + 120));
$l13 = (namespace\__loadI32($l3 + 112));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l3 + 1432)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l3 + 1424)));
namespace\__storeI64($l13, (namespace\__loadI64($l3 + 1416)));
namespace\__storeI64((($l13 + 40) & 0xFFFFFFFF), 0);
namespace\__storeI64((($l13 + 32) & 0xFFFFFFFF), 7);
namespace\__storeI32((($l13 + 28) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l13 + 24) & 0xFFFFFFFF), 1054222);
$t253 = namespace\__loadI64($l3 + 1576);
namespace\__storeI64((($l13 + 48) & 0xFFFFFFFF), $t253);
$t254 = namespace\__loadI64($l3 + 1584);
namespace\__storeI64((($l13 + 56) & 0xFFFFFFFF), $t254);
$t255 = namespace\__loadI64($l3 + 1592);
namespace\__storeI64((($l13 + 64) & 0xFFFFFFFF), $t255);
$t256 = namespace\__loadI64($l3 + 1544);
namespace\__storeI64((($l13 + 72) & 0xFFFFFFFF), $t256);
$t257 = namespace\__loadI64($l3 + 1552);
namespace\__storeI64((($l13 + 80) & 0xFFFFFFFF), $t257);
$t258 = namespace\__loadI64($l3 + 1560);
namespace\__storeI64((($l13 + 88) & 0xFFFFFFFF), $t258);
namespace\__zero24($l3 + 1608);
namespace\__zero24($l3 + 1488);
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 4))) { goto B1120; }
namespace\__storeI64($l3 + 1480, 0);
$l9 = ($l13 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t260 = namespace\__loadI32($l9);
$l5 = (namespace\__loadI64($l9 + 16));
$l4 = (int)(($l5 < -6917529027641081856));
namespace\__storeI32($l3 + 1464, ($l4) ? $l9 : $t260);
$t262 = namespace\__loadI64($l9 + 8);
namespace\__storeI64($l3 + 1472, ($l4) ? (((($l5 >> 56) & 255)) & 31) : $t262);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (F703::run(($l3 + 1464) & 0xFFFFFFFF));
if ((($l9 === 1114112))) { goto B1134; }
if ((($l9 > 65535))) { continue 1; }
F698::run(($l3 + 1512) & 0xFFFFFFFF, $l9);
continue 1;
}
B1134:
$t266 = namespace\f74(($l3 + 1608) & 0xFFFFFFFF, 2, 820831263);
$l9 = ($l14 & 0xFFFFFFFF);
namespace\__storeI3216($t266, $l9);
$l14 = (namespace\__loadI64($l3 + 1520));
$l9 = (((($l14 & 0xFFFFFFFF)) & 65535) - ($l9 & 65535)) & 0xFFFFFFFF;
if (((($l9 & 65535) !== $l9))) { goto B970; }
namespace\__storeI3216((namespace\f74(($l3 + 1488) & 0xFFFFFFFF, 2, 820831263)), $l9);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
}
B1120:
namespace\f325($l13, 4, $l34);
$l10 = 0;
namespace\__storeI64($l3 + 1440, 0);
namespace\__storeI64($l3 + 1448, 0);
namespace\__storeI64($l3 + 1456, 0);
$l23 = (namespace\__loadI64($l3 + 1528));
$l8 = (namespace\__loadI32($l3 + 1512));
$l9 = 0;
F702::run(($l3 + 1440) & 0xFFFFFFFF, 0);
F702::run(($l3 + 1440) & 0xFFFFFFFF, 1024);
$l4 = 54;
$l11 = (namespace\__loadI32($l3 + 1608));
$l34 = (namespace\__loadI64($l3 + 1616));
$l13 = (namespace\__loadI32($l3 + 1488));
$l5 = (namespace\__loadI64($l3 + 1496));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
F698::run(($l3 + 1440) & 0xFFFFFFFF, $l4);
if ((($l10 === 4))) { goto B1187; }
F702::run(($l3 + 1440) & 0xFFFFFFFF, 768);
F702::run(($l3 + 1440) & 0xFFFFFFFF, 256);
F702::run(($l3 + 1440) & 0xFFFFFFFF, 2308);
$t277 = namespace\__loadI3216U((($l12 + $l9) & 0xFFFFFFFF));
F698::run(($l3 + 1440) & 0xFFFFFFFF, $t277);
if ((($l5 !== $l10))) { goto B1186; }
namespace\f48(410415631, 119);
namespace\__trap();
B1187:
if ((((namespace\__loadI64($l3 + 1504)) === 0))) { goto B1200; }
namespace\f85($l13);
B1200:
if ((((namespace\__loadI64($l3 + 1624)) === 0))) { goto B1206; }
namespace\f85($l11);
B1206:
namespace\f85($l26 & 4294967295);
namespace\f213(($l3 + 1440) & 0xFFFFFFFF, (($l14 === 0)) ? 1299392 : $l8, $l14);
if ((($l23 === 0))) { goto B1214; }
namespace\f85($l8);
B1214:
namespace\__storeI64($l3 + 984, (namespace\__loadI64($l3 + 1456)));
namespace\__storeI64($l3 + 976, (namespace\__loadI64($l3 + 1448)));
namespace\__storeI64($l3 + 968, (namespace\__loadI64($l3 + 1440)));
namespace\__storeI64($l3 + 1576, 0);
namespace\__storeI64($l3 + 1584, 0);
namespace\__storeI64($l3 + 1592, 0);
F697::run(($l3 + 1576) & 0xFFFFFFFF, 768);
F704::run(($l3 + 1512) & 0xFFFFFFFF, $l32, $l27, 1886352244);
if ((((namespace\__loadI328U($l3 + 1512)) === 1))) { goto B1182; }
goto B968;
B1186:
$t289 = namespace\__loadI3216U((($l13 + $l9) & 0xFFFFFFFF));
F698::run(($l3 + 1440) & 0xFFFFFFFF, $t289);
if ((($l34 === $l10))) { goto B969; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l4 = (namespace\__loadI3216U((($l11 + $l9) & 0xFFFFFFFF)));
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
B1182:
if ((((namespace\__loadI32($l3 + 1528)) < 32))) { goto B968; }
$l9 = (namespace\__loadI32($l3 + 1524));
if ((namespace\__ltu64($l29, ((\is_int($v64 = $l9 + 32) ? $v64 : namespace\__add64($l9, 32)))))) { goto B968; }
namespace\f213(($l3 + 1576) & 0xFFFFFFFF, ((($l28 + $l9) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 28);
$l9 = ($l3 + 1544) & 0xFFFFFFFF;
goto B967;
B971:
namespace\f45(1172274349, 461);
namespace\__trap();
B970:
namespace\f45(410415631, 66);
namespace\__trap();
B969:
namespace\f48(410415631, 124);
namespace\__trap();
B968:
$l10 = 28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l10 === 0))) === 0))) { goto B1269; }
$l9 = ($l3 + 1544) & 0xFFFFFFFF;
goto B967;
B1269:
namespace\f99(($l3 + 1576) & 0xFFFFFFFF, 0);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
continue 1;
}
B967:
$l10 = (namespace\__loadI64($l3 + 1592));
namespace\__storeI64($l9 + 16, $l10);
$l14 = (namespace\__loadI64($l3 + 1584));
namespace\__storeI64($l9 + 8, $l14);
$l5 = (namespace\__loadI64($l3 + 1576));
namespace\__storeI64($l9, $l5);
namespace\__storeI64($l3 + 944, $l5);
namespace\__storeI64($l3 + 952, $l14);
namespace\__storeI64($l3 + 960, $l10);
F69::run(($l3 + 96) & 0xFFFFFFFF, 0, 8, 0, 32, 113519515);
$l10 = (namespace\__loadI64($l3 + 104));
$l9 = (namespace\__loadI32($l3 + 96));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l3 + 1152)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l3 + 1144)));
namespace\__storeI64($l9, (namespace\__loadI64($l3 + 1136)));
namespace\__storeI32($l9 + 24, 1751474532);
$t305 = namespace\__loadI64($l3 + 1112);
namespace\__storeI64((($l9 + 32) & 0xFFFFFFFF), $t305);
$t306 = namespace\__loadI64($l3 + 1120);
namespace\__storeI64((($l9 + 40) & 0xFFFFFFFF), $t306);
$t307 = namespace\__loadI64($l3 + 1128);
namespace\__storeI64((($l9 + 48) & 0xFFFFFFFF), $t307);
namespace\__storeI32((($l9 + 56) & 0xFFFFFFFF), 1751672161);
$t308 = namespace\__loadI64($l3 + 1088);
namespace\__storeI64((($l9 + 64) & 0xFFFFFFFF), $t308);
$t309 = namespace\__loadI64($l3 + 1096);
namespace\__storeI64((($l9 + 72) & 0xFFFFFFFF), $t309);
$t310 = namespace\__loadI64($l3 + 1104);
namespace\__storeI64((($l9 + 80) & 0xFFFFFFFF), $t310);
namespace\__storeI32((($l9 + 88) & 0xFFFFFFFF), 1835104368);
namespace\__storeI32((($l9 + 120) & 0xFFFFFFFF), 1752003704);
namespace\__storeI32((($l9 + 152) & 0xFFFFFFFF), 1819239265);
$t311 = namespace\__loadI64($l3 + 1080);
namespace\__storeI64((($l9 + 112) & 0xFFFFFFFF), $t311);
$t312 = namespace\__loadI64($l3 + 1072);
namespace\__storeI64((($l9 + 104) & 0xFFFFFFFF), $t312);
$t313 = namespace\__loadI64($l3 + 1064);
namespace\__storeI64((($l9 + 96) & 0xFFFFFFFF), $t313);
$t314 = namespace\__loadI64($l3 + 1056);
namespace\__storeI64((($l9 + 144) & 0xFFFFFFFF), $t314);
$t315 = namespace\__loadI64($l3 + 1048);
namespace\__storeI64((($l9 + 136) & 0xFFFFFFFF), $t315);
$t316 = namespace\__loadI64($l3 + 1040);
namespace\__storeI64((($l9 + 128) & 0xFFFFFFFF), $t316);
$t317 = namespace\__loadI64($l3 + 1032);
namespace\__storeI64((($l9 + 176) & 0xFFFFFFFF), $t317);
$t318 = namespace\__loadI64($l3 + 1024);
namespace\__storeI64((($l9 + 168) & 0xFFFFFFFF), $t318);
$t319 = namespace\__loadI64($l3 + 1016);
namespace\__storeI64((($l9 + 160) & 0xFFFFFFFF), $t319);
namespace\__storeI32((($l9 + 184) & 0xFFFFFFFF), 1735162214);
$t320 = namespace\__loadI64($l3 + 1008);
namespace\__storeI64((($l9 + 208) & 0xFFFFFFFF), $t320);
$t321 = namespace\__loadI64($l3 + 1000);
namespace\__storeI64((($l9 + 200) & 0xFFFFFFFF), $t321);
$t322 = namespace\__loadI64($l3 + 992);
namespace\__storeI64((($l9 + 192) & 0xFFFFFFFF), $t322);
namespace\__storeI32((($l9 + 216) & 0xFFFFFFFF), 1668112752);
$t323 = namespace\__loadI64($l3 + 984);
namespace\__storeI64((($l9 + 240) & 0xFFFFFFFF), $t323);
$t324 = namespace\__loadI64($l3 + 976);
namespace\__storeI64((($l9 + 232) & 0xFFFFFFFF), $t324);
$t325 = namespace\__loadI64($l3 + 968);
namespace\__storeI64((($l9 + 224) & 0xFFFFFFFF), $t325);
namespace\__storeI32((($l9 + 248) & 0xFFFFFFFF), 1851878757);
$t326 = namespace\__loadI64($l3 + 960);
namespace\__storeI64((($l9 + 272) & 0xFFFFFFFF), $t326);
$t327 = namespace\__loadI64($l3 + 952);
namespace\__storeI64((($l9 + 264) & 0xFFFFFFFF), $t327);
$t328 = namespace\__loadI64($l3 + 944);
namespace\__storeI64((($l9 + 256) & 0xFFFFFFFF), $t328);
namespace\__storeI32((($l9 + 280) & 0xFFFFFFFF), 1886352244);
namespace\__store24($l3 + 1224, $l10, 9, $l9);
namespace\__storeI32($l3 + 1220, 1886545264);
namespace\__storeI64($l3 + 1212, 7449362185239684973);
namespace\__storeI64($l3 + 1204, 7167043539125350194);
$l9 = ($l3 + 1204) & 0xFFFFFFFF;
$l10 = 5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B1369; }
$l4 = (namespace\__loadI32($l9));
F704::run(($l3 + 1184) & 0xFFFFFFFF, $l32, $l27, $l4);
if ((((namespace\__loadI328U($l3 + 1184)) !== 1))) { goto B1377; }
$l14 = (namespace\__loadI6432U($l3 + 1200));
if ((($l14 === 0))) { goto B1377; }
$l13 = (namespace\__loadI32($l3 + 1196));
if ((namespace\__ltu64($l29, ((\is_int($v64 = $l14 + $l13) ? $v64 : namespace\__add64($l14, $l13)))))) { goto B1377; }
namespace\f97(($l3 + 1160) & 0xFFFFFFFF, $l14);
namespace\f213(($l3 + 1160) & 0xFFFFFFFF, ($l31 + $l13) & 0xFFFFFFFF, $l14);
$l13 = (F68::run(($l3 + 1224) & 0xFFFFFFFF, 32, 113519515));
namespace\__storeI32($l13 + 24, $l4);
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l3 + 1176)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l3 + 1168)));
namespace\__storeI64($l13, (namespace\__loadI64($l3 + 1160)));
B1377:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
B1369:
$l10 = 1;
$l14 = (namespace\__loadI64($l3 + 1232));
$l29 = (((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : 1;
$l33 = 0;
$l23 = -1;
$l35 = (namespace\__loadI32($l3 + 1228));
$l34 = (namespace\__loadI64($l3 + 1240));
$l13 = (namespace\__loadI32($l3 + 1224));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l29))) { goto B1422; }
$l36 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l5 = $l23;
$l4 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B1430; }
$l26 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
if ((!(($l26 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1418; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1419; }
$l9 = ($l13 + $l4) & 0xFFFFFFFF;
$t349 = namespace\__loadI32((($l9 + 24) & 0xFFFFFFFF));
$t350 = namespace\__loadI32((($l9 + 56) & 0xFFFFFFFF));
if ((($t349 <= $t350))) { goto B1430; }
if ((($l34 !== 0))) { goto B1445; }
namespace\__storeI64($l3 + 1624, 0);
namespace\__storeI64($l3 + 1616, $l14);
$l35 = 0;
namespace\__storeI32($l3 + 1612, 0);
namespace\__storeI32($l3 + 1608, $l13);
F705::run(($l3 + 1608) & 0xFFFFFFFF, $l14, $l14);
$l34 = (namespace\__loadI64($l3 + 1624));
$l14 = (namespace\__loadI64($l3 + 1616));
$l13 = (namespace\__loadI32($l3 + 1608));
B1445:
$l9 = ($l13 + $l4) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 1600, (namespace\__loadI64($l9 + 24)));
namespace\__storeI64($l3 + 1592, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l3 + 1584, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l3 + 1576, (namespace\__loadI64($l9)));
namespace\__storeI64($l9, 0);
namespace\__storeI64($l9 + 8, 0);
namespace\__storeI64($l9 + 16, 0);
namespace\__storeI32($l9 + 24, 0);
if ((!(($l10 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1420; }
if ((($l34 !== 0))) { goto B1476; }
namespace\__storeI64($l3 + 1624, 0);
namespace\__storeI64($l3 + 1616, $l14);
$l35 = 0;
namespace\__storeI32($l3 + 1612, 0);
namespace\__storeI32($l3 + 1608, $l13);
F705::run(($l3 + 1608) & 0xFFFFFFFF, $l14, $l14);
$l34 = (namespace\__loadI64($l3 + 1624));
$l14 = (namespace\__loadI64($l3 + 1616));
$l13 = (namespace\__loadI32($l3 + 1608));
B1476:
$l9 = ($l13 + $l4) & 0xFFFFFFFF;
$l11 = ($l9 + 56) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 1568, (namespace\__loadI64($l11)));
$l12 = ($l9 + 48) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 1560, (namespace\__loadI64($l12)));
$l8 = ($l9 + 40) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 1552, (namespace\__loadI64($l8)));
$l9 = ($l9 + 32) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 1544, (namespace\__loadI64($l9)));
namespace\__storeI64($l9, (namespace\__loadI64($l3 + 1576)));
namespace\__storeI64($l8, (namespace\__loadI64($l3 + 1584)));
namespace\__storeI64($l12, (namespace\__loadI64($l3 + 1592)));
namespace\__storeI64($l11, (namespace\__loadI64($l3 + 1600)));
if ((!(($l26 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1421; }
if ((($l34 !== 0))) { goto B1515; }
namespace\__storeI64($l3 + 1624, 0);
namespace\__storeI64($l3 + 1616, $l14);
$l35 = 0;
namespace\__storeI32($l3 + 1612, 0);
namespace\__storeI32($l3 + 1608, $l13);
F705::run(($l3 + 1608) & 0xFFFFFFFF, $l14, $l14);
$l34 = (namespace\__loadI64($l3 + 1624));
$l14 = (namespace\__loadI64($l3 + 1616));
$l13 = (namespace\__loadI32($l3 + 1608));
B1515:
$l9 = ($l13 + $l4) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 1536, (namespace\__loadI64($l9 + 24)));
namespace\__storeI64($l3 + 1528, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l3 + 1520, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l3 + 1512, (namespace\__loadI64($l9)));
namespace\__storeI64($l9, (namespace\__loadI64($l3 + 1544)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l3 + 1552)));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l3 + 1560)));
namespace\__storeI64($l9 + 24, (namespace\__loadI64($l3 + 1568)));
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l4 = ($l4 + 4294967264) & 0xFFFFFFFF;
F427::run(($l3 + 1512) & 0xFFFFFFFF);
$l10 = $l26;
continue 1;
}
B1430:
namespace\__storeI64($l3 + 1232, $l14);
namespace\__storeI32($l3 + 1228, $l35);
namespace\__storeI32($l3 + 1224, $l13);
namespace\__storeI64($l3 + 1240, $l34);
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l33 = ($l33 + 32) & 0xFFFFFFFF;
$l10 = $l36;
continue 1;
}
B1422:
$l10 = $l14 << (4 & 63);
$l9 = 16;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((namespace\__ltu64($l10, (($l9 & 65535) << (1 & 63))))) { goto B1568; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l9 = ($l9 << (1 & 31)) & 0xFFFFFFFF;
continue 1;
}
B1568:
$l23 = 0;
namespace\__zero24($l3 + 1608);
F697::run(($l3 + 1608) & 0xFFFFFFFF, 256);
F698::run(($l3 + 1608) & 0xFFFFFFFF, ($l14 & 0xFFFFFFFF));
F698::run(($l3 + 1608) & 0xFFFFFFFF, $l9);
F698::run(($l3 + 1608) & 0xFFFFFFFF, $l4);
F698::run(($l3 + 1608) & 0xFFFFFFFF, ((($l10 & 0xFFFFFFFF)) - $l9) & 0xFFFFFFFF);
$l10 = $l10 | 12;
$l5 = $l14;
$l9 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 !== 0))) { goto B1593; }
$l10 = 0;
goto B1590;
B1593:
$t388 = namespace\__loadI32($l9);
$l4 = ($l9 + 8) & 0xFFFFFFFF;
$l26 = (namespace\__loadI64($l4));
$l11 = (F706::run((($l26 === 0)) ? 1299392 : $t388, $l26));
$l26 = (namespace\__loadI64($l4));
$l4 = (namespace\__loadI32((($l9 + 24) & 0xFFFFFFFF)));
F692::run(($l3 + 1608) & 0xFFFFFFFF, $l4);
F692::run(($l3 + 1608) & 0xFFFFFFFF, $l11);
F692::run(($l3 + 1608) & 0xFFFFFFFF, ($l10 & 0xFFFFFFFF));
F692::run(($l3 + 1608) & 0xFFFFFFFF, ($l26 & 0xFFFFFFFF));
$l23 = (($l4 === 1751474532)) ? $l10 : $l23;
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l9 = ($l9 + 32) & 0xFFFFFFFF;
$l10 = namespace\__add64((((\is_int($v64 = $l26 + 3) ? $v64 : namespace\__add64($l26, 3))) & 562949953421308), $l10);
continue 1;
}
B1590:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l14))) { goto B1623; }
$l9 = ($l13 + (((($l10 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t394 = namespace\__loadI32($l9);
$l5 = (namespace\__loadI64($l9 + 8));
namespace\f213(($l3 + 1608) & 0xFFFFFFFF, (($l5 === 0)) ? 1299392 : $t394, $l5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((namespace\__loadI328U($l3 + 1616)) & 3) === 0))) { goto B1622; }
namespace\f99(($l3 + 1608) & 0xFFFFFFFF, 0);
continue 1;
}
B1623:
$l10 = (namespace\__loadI64($l3 + 1616));
if ((($l23 !== 0))) { goto B1643; }
$l9 = (namespace\__loadI32($l3 + 1608));
goto B1642;
B1643:
$l9 = (namespace\__loadI32($l3 + 1608));
if ((namespace\__ltu64($l10, ((\is_int($v64 = $l23 + 12) ? $v64 : namespace\__add64($l23, 12)))))) { goto B1642; }
$t403 = F706::run((($l10 === 0)) ? 1299392 : $l9, $l10);
F700::run($l9, $l10, (\is_int($v64 = $l23 + 8) ? $v64 : namespace\__add64($l23, 8)), (2981146554 - $t403) & 0xFFFFFFFF);
B1642:
$l4 = (namespace\__loadI32($l3 + 1612));
$l5 = (namespace\__loadI64($l3 + 1624));
F707::run($l13, $l14, $l34);
namespace\__storeI64($l3 + 888, $l5);
namespace\__storeI64($l3 + 880, $l10);
namespace\__storeI32($l3 + 876, $l4);
namespace\__storeI32($l3 + 872, $l9);
goto B120;
B1622:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
}
B1421:
namespace\f48(409347378, 42);
namespace\__trap();
B1420:
namespace\f48(409347378, 38);
namespace\__trap();
B1419:
namespace\f48(409347378, 20);
namespace\__trap();
B1418:
namespace\f48(409347378, 14);
namespace\__trap();
B561:
$l14 = (namespace\__loadI6432U($l9));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B558; }
$l13 = ($l12 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32($l13));
if ((($l5 === 0))) { goto B1691; }
$l14 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l11)) === $l4))) { continue 1; }
B1691:
break;
}
$l14 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$t412 = namespace\f74(($l3 + 1544) & 0xFFFFFFFF, 8, 2344548699);
namespace\__storeI64($t412, (namespace\__loadI64($l13)));
$l34 = namespace\__add64($l34, (((int)(($l4 < 65535)))));
$l24 = (namespace\__loadI32($l3 + 1544));
$l5 = (namespace\__loadI64($l3 + 1552));
continue 1;
B558:
break;
}
namespace\f48(1172274349, 40);
namespace\__trap();
B463:
namespace\f48(56759757, 215);
namespace\__trap();
B445:
namespace\f48(56759757, 181);
namespace\__trap();
B359:
namespace\f48(56759757, 144);
namespace\__trap();
B178:
namespace\f45(819165120, 130);
namespace\__trap();
B177:
namespace\f45(819165120, 131);
namespace\__trap();
B176:
namespace\f45(819165120, 99);
namespace\__trap();
B124:
if (((($l2 & 1) === 0))) { goto B1736; }
if ((((namespace\__loadI64($l3 + 928)) !== 0))) { goto B1736; }
F691::run(($l3 + 200) & 0xFFFFFFFF, 0);
namespace\__storeI32($l3 + 384, 0);
namespace\__fill($__bloodpdfEngineM, $l6, 0, 72);
namespace\__storeI328($l3 + 388, 0);
namespace\__store24($l3 + 240, 0, 9, 1060800);
namespace\__storeI64($l3 + 364, 0);
namespace\__storeI32($l3 + 360, 1098060);
namespace\__store24($l3 + 264, 0, 9, 1060800);
namespace\__storeI64($l3 + 372, 0);
namespace\__storeI32($l3 + 380, 0);
$t419 = F68::run(($l3 + 920) & 0xFFFFFFFF, 192, 491623999);
namespace\__copy($__bloodpdfEngineM, $t419, ($l3 + 200) & 0xFFFFFFFF, 192);
B1736:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 936)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 928)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 920)));
$__bloodpdfEngineG0 = ($l3 + 1680) & 0xFFFFFFFF;
return;
B123:
$l14 = (namespace\__loadI64($l3 + 1600));
$l10 = (namespace\__loadI64($l3 + 1592));
$l13 = (namespace\__loadI32($l3 + 1588));
$l4 = (namespace\__loadI32($l3 + 1584));
if ((((namespace\__loadI64($l3 + 1288)) === 0))) { goto B1778; }
namespace\f85($l11);
B1778:
if ((((namespace\__loadI64($l3 + 1312)) === 0))) { goto B1784; }
namespace\f85($l9);
B1784:
if ((((namespace\__loadI64($l3 + 1336)) === 0))) { goto B1790; }
namespace\f85((namespace\__loadI6432U($l3 + 1320)));
B1790:
if ((((namespace\__loadI64($l3 + 1360)) === 0))) { goto B1797; }
namespace\f85((namespace\__loadI6432U($l3 + 1344)));
B1797:
if ((((namespace\__loadI64($l3 + 1384)) === 0))) { goto B121; }
B122:
namespace\f85((namespace\__loadI6432U($l3 + 1368)));
B121:
namespace\__storeI64($l3 + 912, $l14);
namespace\__storeI64($l3 + 904, $l10);
namespace\__storeI32($l3 + 900, $l13);
namespace\__storeI32($l3 + 896, $l4);
namespace\f64(($l3 + 896) & 0xFFFFFFFF);
namespace\__storeI64($l3 + 888, (namespace\__loadI64($l22 + 56)));
namespace\__storeI64($l3 + 880, (namespace\__loadI64($l22 + 48)));
namespace\__storeI64($l3 + 872, (namespace\__loadI64($l22 + 40)));
F260::run(($l3 + 872) & 0xFFFFFFFF);
B120:
$l9 = 0;
$l10 = 0;
$l14 = 0;
$l4 = 0;
$l5 = 0;
$l34 = (namespace\__loadI64($l22 + 1168));
if ((($l34 === 0))) { goto B1829; }
namespace\f78(($l3 + 72) & 0xFFFFFFFF, 0, 0, 0, 4, $l34, 0, 491623999);
$l14 = (namespace\__loadI64($l22 + 1168));
$l4 = (namespace\__loadI32($l3 + 72));
$l5 = (namespace\__loadI64($l3 + 88));
B1829:
$l11 = ($l22 + 1304) & 0xFFFFFFFF;
namespace\__store24($l3 + 848, $l5, 0, $l4);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l10))) { goto B1848; }
$t449 = namespace\__loadI64($l22 + 1192);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t449 ^ \PHP_INT_MIN)))) { goto B1847; }
$l4 = (namespace\__loadI3216U((((namespace\__loadI32($l22 + 1184)) + $l9) & 0xFFFFFFFF)));
if ((($l4 !== 65535))) { goto B1856; }
$t455 = namespace\__loadI3216U((((namespace\__loadI32($l22 + 1160)) + $l9) & 0xFFFFFFFF));
$l4 = (F708::run($l22, $t455));
B1856:
$l13 = (namespace\f74(($l3 + 848) & 0xFFFFFFFF, 4, 491623999));
namespace\__storeI3216($l13 + 2, $l4);
namespace\__storeI3216($l13, ($l10 & 0xFFFFFFFF));
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
B1848:
$l10 = (namespace\__loadI64((($l22 + 128) & 0xFFFFFFFF)));
$t459 = namespace\__loadI64((($l22 + 120) & 0xFFFFFFFF));
$l9 = ($l22 + (((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t459) === 0)) ? 1136 : 112)) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l9 + 16));
$t461 = namespace\__loadI64($l9 + 8);
$l4 = (int)(($l10 < -6917529027641081856));
$l10 = ($l4) ? (((($l10 >> 56) & 255)) & 31) : $t461;
namespace\f97(($l3 + 1656) & 0xFFFFFFFF, $l10);
$t462 = namespace\__loadI32($l9);
$l4 = ($l4) ? $l9 : $t462;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B1888; }
$l9 = (namespace\__loadI328U($l4));
if (((((($l9 + 4294967248) & 0xFFFFFFFF) & 255) < 10))) { goto B1894; }
if ((((((($l9 & 4294967263) + 4294967231) & 0xFFFFFFFF) & 255) < 26))) { goto B1894; }
$l13 = $l9 & 255;
if ((($l13 === 95))) { goto B1894; }
if ((($l13 !== 45))) { goto B1893; }
B1894:
namespace\f99(($l3 + 1656) & 0xFFFFFFFF, $l9);
B1893:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
B1888:
F709::run(($l3 + 48) & 0xFFFFFFFF, ($l3 + 1656) & 0xFFFFFFFF);
namespace\__storeI32($l3 + 1580, 0);
$l10 = (namespace\__loadI64($l3 + 64));
namespace\__storeI64($l3 + 1592, $l10);
$l14 = (namespace\__loadI64($l3 + 56));
namespace\__storeI64($l3 + 1584, $l14);
$l9 = (namespace\__loadI32($l3 + 48));
namespace\__storeI32($l3 + 1576, $l9);
if (((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $l14) !== 0))) { goto B1925; }
$l4 = (int)(($l10 < 1));
$l9 = 1051125;
$l14 = 13;
$l10 = 0;
if (($l4)) { goto B1925; }
namespace\f64(($l3 + 1576) & 0xFFFFFFFF);
B1925:
namespace\__store24($l3 + 824, $l10, $l14, $l9);
$l9 = (namespace\__loadI32($l22 + 1600));
$l4 = (namespace\__loadI32($l22 + 1168));
$l10 = 6;
namespace\f97(($l3 + 1632) & 0xFFFFFFFF, 6);
$l9 = ((namespace\__mul32($l9, 2654435761)) ^ ((($l4 * 40503) & 0xFFFFFFFF))) ^ 1513888638;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B1947; }
$l4 = namespace\__divu($l9, 26);
namespace\f99(($l3 + 1632) & 0xFFFFFFFF, (((((($l4 * 230) & 0xFFFFFFFF)) + $l9) & 0xFFFFFFFF) + 65) & 0xFFFFFFFF);
$l9 = ($l4 ^ ($l9 >> (5 & 31))) ^ 2654435769;
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
continue 1;
}
B1947:
F709::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 1632) & 0xFFFFFFFF);
$l9 = (namespace\__loadI32($l3 + 24));
$l10 = (namespace\__loadI64($l3 + 32));
$l14 = (namespace\__loadI64($l3 + 40));
namespace\__storeI64($l19, 0);
namespace\__storeI64($l19 + 8, 0);
namespace\__storeI32($l19 + 16, 0);
namespace\__storeI32($l3 + 804, 0);
namespace\__storeI32($l3 + 776, 1098060);
namespace\__storeI64($l3 + 816, $l14);
namespace\__storeI64($l3 + 808, $l10);
namespace\__storeI32($l3 + 800, $l9);
namespace\f192(($l3 + 800) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 816)) < 1))) { goto B1975; }
namespace\f64(($l3 + 800) & 0xFFFFFFFF);
B1975:
namespace\f187(($l3 + 776) & 0xFFFFFFFF, 1089380, 1, 491623999);
namespace\f192(($l3 + 824) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 840)) < 1))) { goto B1983; }
namespace\f64(($l3 + 824) & 0xFFFFFFFF);
B1983:
$t484 = namespace\__loadI32($l22 + 1304);
$l10 = (namespace\__loadI64($l22 + 1312));
$t486 = namespace\__loadI32($l22 + 1328);
$l14 = (namespace\__loadI64($l22 + 1336));
F710::run($l3, (($l10 === 0)) ? 1299392 : $t484, $l10, (($l14 === 0)) ? 1299392 : $t486, $l14);
$l9 = (namespace\__loadI32($l22 + 1600));
$l4 = (namespace\__loadI32($l3));
$l10 = (namespace\__loadI64($l3 + 8));
$l14 = (namespace\__loadI64($l3 + 16));
namespace\__copy($__bloodpdfEngineM, ($l3 + 392) & 0xFFFFFFFF, $l22, 40);
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l11 + 16)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l11 + 8)));
namespace\__storeI64($l7, (namespace\__loadI64($l11)));
F711::run($l7);
namespace\__storeI64($l17, 0);
namespace\__storeI64($l17 + 8, 0);
namespace\__storeI32($l17 + 16, 0);
namespace\__storeI64($l18, (namespace\__loadI64($l3 + 776)));
namespace\__storeI64($l18 + 8, (namespace\__loadI64($l3 + 784)));
namespace\__storeI64($l18 + 16, (namespace\__loadI64($l3 + 792)));
namespace\__storeI64($l16, (namespace\__loadI64($l3 + 872)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l3 + 880)));
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l3 + 888)));
namespace\__storeI32($l3 + 576, $l9);
namespace\__storeI328($l3 + 580, 1);
namespace\__storeI32($l3 + 456, 1098060);
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l3 + 864)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l3 + 856)));
namespace\__storeI64($l15, (namespace\__loadI64($l3 + 848)));
namespace\__store24($l3 + 552, $l14, $l10, $l4);
$t504 = F68::run(($l3 + 920) & 0xFFFFFFFF, 192, 491623999);
namespace\__copy($__bloodpdfEngineM, $t504, ($l3 + 392) & 0xFFFFFFFF, 192);
$l10 = $l21;
continue 1;
B1847:
break;
}
namespace\f48(245811999, 84);
namespace\__trap();
B58:
namespace\f48(245811999, 7);
namespace\__trap();
}
}
