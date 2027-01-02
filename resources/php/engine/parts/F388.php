<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F388 {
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
if ((($l10 === 14))) { goto B58; }
if ((($l5 === $l10))) { goto B57; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l1)) + $l9) & 0xFFFFFFFF))) !== 1))) { goto B65; }
$l11 = (((($l9 + 4294967295) & 0xFFFFFFFF) < 13)) ? $l9 : 0;
$l12 = $l11 & 255;
if ((($l12 <= 12))) { goto B71; }
$l13 = 1052804;
$l14 = 12;
goto B70;
B71:
$l13 = (namespace\__loadI32((($l12 << (2 & 31)) & 0xFFFFFFFF) + 1218896));
$l14 = (namespace\__loadI64((($l12 << (3 & 31)) & 0xFFFFFFFF) + 1218792));
B70:
F716::run(($l3 + 584) & 0xFFFFFFFF, $l11);
namespace\__fill($__bloodpdfEngineM, $l8, 0, 72);
namespace\__storeI64($l4, 0);
namespace\__storeI64($l4 + 8, 0);
namespace\__storeI32($l4 + 16, 0);
namespace\__storeI328($l3 + 772, 0);
namespace\__storeI32($l3 + 768, $l9);
namespace\__store24($l3 + 624, 0, $l14, $l13);
namespace\__storeI32($l3 + 744, 1098293);
namespace\__store24($l3 + 648, 0, $l14, $l13);
$t9 = F247::run(($l3 + 920) & 0xFFFFFFFF, 192, 491623999);
namespace\__copy($__bloodpdfEngineM, $t9, ($l3 + 584) & 0xFFFFFFFF, 192);
B65:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
B58:
$l15 = ((($l3 + 392) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l16 = ((($l3 + 392) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF;
$l17 = ($l3 + 460) & 0xFFFFFFFF;
$l18 = ((($l3 + 392) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l19 = (($l3 + 776) & 0xFFFFFFFF) | 4;
$l20 = (namespace\__loadI64($l1 + 32));
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l20))) { goto B123; }
$l9 = ($l10 & 0xFFFFFFFF);
$l21 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l10 = $l21;
$l22 = ((namespace\__loadI32($l1 + 24)) + ((($l9 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l22 + 1616)) !== 1))) { continue 1; }
$l14 = (namespace\__loadI64($l22 + 1168));
if ((!namespace\__ltu64(((\is_int($v64 = $l14 + -65536) ? $v64 : namespace\__add64($l14, -65536))), -65535))) { goto B134; }
$l4 = 1050969;
$l13 = 0;
$l10 = 26;
$l14 = 0;
goto B120;
B134:
$l12 = (namespace\__loadI32($l22 + 1304));
$l23 = (namespace\__loadI64($l22 + 1312));
$l24 = (int)(($l23 === 0));
$l4 = ($l24) ? 1299584 : $l12;
$t19 = namespace\__loadI32($l22 + 1160);
$l9 = (($l14 === 0)) ? 1299584 : $t19;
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
namespace\f93(($l3 + 1344) & 0xFFFFFFFF, (\is_int($v64 = $l30 + 4) ? $v64 : namespace\__add64($l30, 4)));
$l31 = (($l29 === 0)) ? 1299584 : $l28;
$l32 = (($l27 === 0)) ? 1299584 : $l13;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = ($l9 + (((($l10 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l33 = ($l26 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l10))) { goto B182; }
F717::run(($l3 + 1344) & 0xFFFFFFFF, $l33);
$l8 = (namespace\__loadI3216U($l13));
if ((($l8 === 65535))) { goto B189; }
$t29 = namespace\__loadI3216U($l22 + 772);
if ((($l8 >= $t29))) { goto B189; }
$l34 = $l8;
$l8 = (F718::run($l22, $l34));
$l35 = (F718::run($l22, (\is_int($v64 = $l34 + 1) ? $v64 : namespace\__add64($l34, 1))));
if ((($l35 <= $l8))) { goto B189; }
$l34 = (namespace\__loadI6432U($l22 + 720));
$l36 = $l35;
if ((!namespace\__ltu64($l29, ((\is_int($v64 = $l34 + $l36) ? $v64 : namespace\__add64($l34, $l36)))))) { goto B188; }
B189:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l13 = ($l13 + 2) & 0xFFFFFFFF;
continue 1;
B188:
break;
}
$l37 = $l8;
$l38 = (\is_int($v64 = $l34 + $l37) ? $v64 : namespace\__add64($l34, $l37));
$l39 = (\is_int($v64 = $l36 - $l37) ? $v64 : namespace\__sub64($l36, $l37));
namespace\f205(($l3 + 1368) & 0xFFFFFFFF, ($l28 + (($l38 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l39);
if (((($l39 ^ \PHP_INT_MIN) < (10 ^ \PHP_INT_MIN)))) { goto B220; }
if (((namespace\__s32((namespace\__s16_32((F719::run($l28, $l29, $l38)) & 65535))) > namespace\__s32(4294967295)))) { goto B220; }
$l34 = 10;
$l40 = (namespace\__loadI64($l3 + 1376));
$l8 = (namespace\__loadI32($l3 + 1368));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l36 = (\is_int($v64 = $l34 + 4) ? $v64 : namespace\__add64($l34, 4));
if (((($l36 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B175; }
if (((($l39 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B220; }
$l36 = (\is_int($v64 = $l34 + $l38) ? $v64 : namespace\__add64($l34, $l38));
$l13 = (namespace\f720($l31, $l29, $l36));
$t44 = namespace\f720($l31, $l29, (\is_int($v64 = $l36 + 2) ? $v64 : namespace\__add64($l36, 2)));
F597::run(($l3 + 184) & 0xFFFFFFFF, $l25, $t44 & 65535);
$l36 = (\is_int($v64 = $l26 + $l34) ? $v64 : namespace\__add64($l26, $l34));
if (((($l36 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B176; }
$l37 = (\is_int($v64 = $l36 + 2) ? $v64 : namespace\__add64($l36, 2));
if (((($l37 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B177; }
$l36 = (namespace\__loadI64($l3 + 184));
F721::run($l8, $l40, $l37, ((($l36 & 255) === 1)) ? ((((($l36 >> 32) & 4294967295)) & 0xFFFFFFFF)) : 0);
$l34 = namespace\__add64((($l13 & 1) ? 8 : 6), $l34);
if (((($l13 & 8) === 0))) { goto B254; }
$l36 = 2;
goto B253;
B254:
if (((($l13 & 64) === 0))) { goto B260; }
$l36 = 4;
goto B253;
B260:
$l36 = (($l13 >> (4 & 31)) & 8);
B253:
$l34 = (\is_int($v64 = $l34 + $l36) ? $v64 : namespace\__add64($l34, $l36));
if (($l13 & 32)) { continue 1; }
break;
}
B220:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l26 = (namespace\__loadI64($l3 + 1376));
if (((($l26 & 3) === 0))) { continue 2; }
namespace\f95(($l3 + 1368) & 0xFFFFFFFF, 0);
continue 1;
}
B182:
break;
}
F717::run(($l3 + 1344) & 0xFFFFFFFF, $l33);
if ((($l26 !== 0))) { goto B288; }
F722::run(($l3 + 1368) & 0xFFFFFFFF, 0);
B288:
namespace\f93(($l3 + 1320) & 0xFFFFFFFF, $l30);
$l36 = (namespace\__loadI6416U($l22 + 768));
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l10))) { goto B297; }
$l13 = (namespace\__loadI3216U($l9));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B305; }
$l34 = (namespace\__loadI6416U($l11));
if ((($l34 === 65535))) { goto B305; }
$l33 = ((namespace\__divu64((namespace\__add64(((\is_int($v64 = $l34 * $l36) ? $v64 : namespace\__mul64($l34, $l36))), 500)), 1000)) & 0xFFFFFFFF);
goto B304;
B305:
$l33 = (F252::run($l22, $l13));
B304:
$l8 = 0;
$l35 = $l13 & 65535;
if ((($l35 === 65535))) { goto B319; }
$t62 = namespace\__loadI3216U($l22 + 772);
if ((($l35 >= $t62))) { goto B319; }
$l34 = $l13 & 65535;
$l26 = (namespace\__loadI6432U($l22 + 704));
$l13 = (namespace\__loadI3216U($l22 + 774));
if ((($l35 >= ($l13 & 65535)))) { goto B330; }
$l34 = namespace\__add64(($l34 << (2 & 63)), $l26);
if ((namespace\__ltu64($l29, ((\is_int($v64 = $l34 + 4) ? $v64 : namespace\__add64($l34, 4)))))) { goto B319; }
$l34 = (\is_int($v64 = $l34 + 2) ? $v64 : namespace\__add64($l34, 2));
goto B329;
B330:
$l30 = $l13 & 65535;
$l34 = namespace\__add64((namespace\__add64((((\is_int($v64 = $l34 - $l30) ? $v64 : namespace\__sub64($l34, $l30))) << (1 & 63)), ($l30 << (2 & 63)))), $l26);
if ((namespace\__ltu64($l29, ((\is_int($v64 = $l34 + 2) ? $v64 : namespace\__add64($l34, 2)))))) { goto B319; }
B329:
$l8 = (F719::run($l28, $l29, $l34));
B319:
F723::run(($l3 + 1320) & 0xFFFFFFFF, $l33);
F723::run(($l3 + 1320) & 0xFFFFFFFF, $l8);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l9 = ($l9 + 2) & 0xFFFFFFFF;
$l11 = ($l11 + 2) & 0xFFFFFFFF;
continue 1;
}
B297:
F724::run(($l3 + 1576) & 0xFFFFFFFF, $l32, $l27, 1751474532);
if (((namespace\__loadI328U($l3 + 1576)))) { goto B360; }
$l9 = (namespace\__loadI32($l3 + 1592));
namespace\f93(($l3 + 1296) & 0xFFFFFFFF, 54);
if ((namespace\__ltu64($l29, ((\is_int($v64 = $l9 + 54) ? $v64 : namespace\__add64($l9, 54)))))) { goto B358; }
namespace\f205(($l3 + 1296) & 0xFFFFFFFF, ($l28 + $l9) & 0xFFFFFFFF, 54);
$l9 = (namespace\__loadI32($l3 + 1296));
$l10 = (namespace\__loadI64($l3 + 1304));
F725::run($l9, $l10, 8, 0);
F721::run($l9, $l10, 50, 1);
F721::run($l9, $l10, 52, 0);
F724::run(($l3 + 1576) & 0xFFFFFFFF, $l32, $l27, 1751672161);
if ((((namespace\__loadI328U($l3 + 1576)) === 0))) { goto B359; }
$l14 = (namespace\__loadI64($l3 + 1600));
$l10 = (namespace\__loadI64($l3 + 1592));
$l13 = (namespace\__loadI32($l3 + 1588));
$l4 = (namespace\__loadI32($l3 + 1584));
if ((((namespace\__loadI64($l3 + 1312)) === 0))) { goto B389; }
namespace\f80($l9);
B389:
if ((((namespace\__loadI64($l3 + 1336)) === 0))) { goto B395; }
namespace\f80((namespace\__loadI6432U($l3 + 1320)));
B395:
if ((((namespace\__loadI64($l3 + 1360)) === 0))) { goto B402; }
namespace\f80((namespace\__loadI6432U($l3 + 1344)));
B402:
if (((((int)(((namespace\__loadI64($l3 + 1384)) === 0))) === 0))) { goto B121; }
goto B120;
B360:
$l14 = (namespace\__loadI64($l3 + 1600));
$l10 = (namespace\__loadI64($l3 + 1592));
$l13 = (namespace\__loadI32($l3 + 1588));
$l4 = (namespace\__loadI32($l3 + 1584));
if ((((namespace\__loadI64($l3 + 1336)) === 0))) { goto B422; }
namespace\f80((namespace\__loadI6432U($l3 + 1320)));
B422:
if ((((namespace\__loadI64($l3 + 1360)) === 0))) { goto B429; }
namespace\f80((namespace\__loadI6432U($l3 + 1344)));
B429:
if ((((namespace\__loadI64($l3 + 1384)) === 0))) { goto B120; }
goto B121;
B359:
$l13 = (namespace\__loadI32($l3 + 1592));
namespace\f93(($l3 + 1272) & 0xFFFFFFFF, 36);
if ((namespace\__ltu64($l29, ((\is_int($v64 = $l13 + 36) ? $v64 : namespace\__add64($l13, 36)))))) { goto B444; }
namespace\f205(($l3 + 1272) & 0xFFFFFFFF, ($l28 + $l13) & 0xFFFFFFFF, 36);
$l11 = (namespace\__loadI32($l3 + 1272));
$t107 = namespace\__loadI64($l3 + 1280);
$l13 = ($l14 & 0xFFFFFFFF);
F721::run($l11, $t107, 34, $l13);
F724::run(($l3 + 1576) & 0xFFFFFFFF, $l32, $l27, 1835104368);
if (((namespace\__loadI328U($l3 + 1576)))) { goto B122; }
$l9 = (namespace\__loadI32($l3 + 1592));
$l10 = (namespace\__loadI6432U($l3 + 1596));
namespace\f93(($l3 + 1248) & 0xFFFFFFFF, $l10);
if ((namespace\__ltu64($l29, ((\is_int($v64 = $l10 + $l9) ? $v64 : namespace\__add64($l10, $l9)))))) { goto B462; }
namespace\f205(($l3 + 1248) & 0xFFFFFFFF, ($l28 + $l9) & 0xFFFFFFFF, $l10);
$t113 = namespace\__loadI32($l3 + 1248);
$t114 = namespace\__loadI64($l3 + 1256);
F721::run($t113, $t114, 4, $l13);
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
if (($l24)) { goto B508; }
namespace\f73(($l3 + 160) & 0xFFFFFFFF, 0, 0, 0, 8, $l23, 0, 2344548699);
$l9 = (namespace\__loadI32($l3 + 160));
$l14 = (namespace\__loadI64($l3 + 176));
B508:
namespace\__store24($l3 + 1576, $l14, 0, $l9);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === $l10))) { goto B521; }
$l9 = (namespace\__loadI32($l4));
if ((($l9 > 1114111))) { goto B526; }
namespace\__storeI64((namespace\f69(($l3 + 1576) & 0xFFFFFFFF, 8, 2344548699)), ($l9 << (32 & 63)) | $l10);
B526:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
B521:
$l8 = (namespace\__loadI32($l3 + 1576));
$l26 = (namespace\__loadI64($l3 + 1584));
F726::run($l8, $l26);
$l5 = 0;
namespace\__zero24($l3 + 1544);
$l24 = 0;
$l10 = 0;
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l8 + (((($l10 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l41 = ($l5 & 0xFFFFFFFF);
$l11 = ((($l24 + (($l41 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = $l10;
if ((($l26 !== $l14))) { goto B559; }
if ((((namespace\__loadI64($l3 + 1592)) === 0))) { goto B563; }
namespace\f80($l8);
B563:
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
if ((!(($l14 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B580; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B585; }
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
if ((($l34 !== $l10))) { goto B605; }
$l14 = $l34;
goto B604;
B605:
if ((($l5 === $l10))) { goto B603; }
$l11 = (($l4 & 65535) + 1) & 0xFFFFFFFF;
$l12 = $l11 & 65535;
if ((($l12 !== $l11))) { goto B602; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$t152 = namespace\__loadI3216U((($l9 + 4294967292) & 0xFFFFFFFF));
if ((($l12 !== $t152))) { goto B604; }
$l11 = (($l13 & 65535) + 1) & 0xFFFFFFFF;
$l12 = $l11 & 65535;
if ((($l12 !== $l11))) { goto B601; }
if ((((namespace\__loadI3216U($l9)) === $l12))) { goto B600; }
$l14 = $l10;
B604:
namespace\__storeI3216((namespace\f69(($l3 + 1512) & 0xFFFFFFFF, 2, 2344548699)), $l8);
namespace\__storeI3216((namespace\f69(($l3 + 1608) & 0xFFFFFFFF, 2, 2344548699)), $l4);
namespace\__storeI3216((namespace\f69(($l3 + 1488) & 0xFFFFFFFF, 2, 2344548699)), ($l33 - $l8) & 0xFFFFFFFF);
continue 2;
B603:
namespace\f48(1172274349, 126);
namespace\__trap();
B602:
namespace\f45(1172274349, 130);
namespace\__trap();
B601:
namespace\f45(1172274349, 138);
namespace\__trap();
B600:
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
B585:
break;
}
namespace\f48(1172274349, 98);
namespace\__trap();
B580:
namespace\__storeI3216((namespace\f69(($l3 + 1512) & 0xFFFFFFFF, 2, 2344548699)), 65535);
namespace\__storeI3216((namespace\f69(($l3 + 1608) & 0xFFFFFFFF, 2, 2344548699)), 65535);
namespace\__storeI3216((namespace\f69(($l3 + 1488) & 0xFFFFFFFF, 2, 2344548699)), 1);
$l10 = (namespace\__loadI64($l3 + 1520));
$l11 = ($l10 & 0xFFFFFFFF);
$l13 = ($l11 << (1 & 31)) & 0xFFFFFFFF;
$l14 = $l13 & 65534;
$l9 = 2;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((namespace\__ltu64($l14, (($l9 & 65535) << (1 & 63))))) { goto B676; }
$l4 = (($l4 & 65535) + 1) & 0xFFFFFFFF;
if (((($l4 & 65535) !== $l4))) { goto B675; }
$l9 = ($l9 << (1 & 31)) & 0xFFFFFFFF;
continue 1;
}
B676:
namespace\__zero24($l3 + 1464);
F727::run(($l3 + 1464) & 0xFFFFFFFF, 1024);
F723::run(($l3 + 1464) & 0xFFFFFFFF, ((($l11 << (3 & 31)) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF);
F727::run(($l3 + 1464) & 0xFFFFFFFF, 0);
F723::run(($l3 + 1464) & 0xFFFFFFFF, $l13);
F723::run(($l3 + 1464) & 0xFFFFFFFF, $l9);
F723::run(($l3 + 1464) & 0xFFFFFFFF, $l4);
$l9 = (($l13 & 65535) - ($l9 & 65535)) & 0xFFFFFFFF;
if (((($l9 & 65535) !== $l9))) { goto B697; }
F723::run(($l3 + 1464) & 0xFFFFFFFF, $l9);
$l14 = 0;
$l23 = (namespace\__loadI64($l3 + 1616));
$l4 = (namespace\__loadI32($l3 + 1608));
$l9 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l14))) { goto B711; }
if ((($l23 !== $l14))) { goto B710; }
namespace\f48(1172274349, 260);
namespace\__trap();
B711:
if ((((namespace\__loadI64($l3 + 1624)) === 0))) { goto B719; }
namespace\f80($l4);
B719:
F727::run(($l3 + 1464) & 0xFFFFFFFF, 0);
$l14 = $l10;
$l4 = (namespace\__loadI32($l3 + 1512));
$l9 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B730; }
$t175 = namespace\__loadI3216U($l9);
F723::run(($l3 + 1464) & 0xFFFFFFFF, $t175);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
B730:
if ((((namespace\__loadI64($l3 + 1528)) === 0))) { goto B742; }
namespace\f80($l4);
B742:
$l14 = 0;
$l23 = (namespace\__loadI64($l3 + 1496));
$l4 = (namespace\__loadI32($l3 + 1488));
$l9 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l14))) { goto B759; }
if ((($l23 !== $l14))) { goto B758; }
namespace\f48(1172274349, 279);
namespace\__trap();
B759:
if ((((namespace\__loadI64($l3 + 1504)) === 0))) { goto B767; }
namespace\f80($l4);
B767:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B773; }
F727::run(($l3 + 1464) & 0xFFFFFFFF, 0);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
continue 1;
}
B773:
$l36 = (namespace\__loadI64($l3 + 1480));
$l26 = (namespace\__loadI64($l3 + 1472));
$l42 = (namespace\__loadI32($l3 + 1464));
$l43 = (int)(!(($l34 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)));
if (($l43)) { goto B673; }
$l10 = 0;
namespace\__zero24($l3 + 1440);
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l10 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B674; }
$l9 = ($l10 & 0xFFFFFFFF);
$t190 = (($l9 ^ 4294967295) + $l41) & 0xFFFFFFFF;
$l9 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$l4 = ($l24 + $l9) & 0xFFFFFFFF;
$l12 = (namespace\__loadI32($l4));
$l44 = ($t190 + $l12) & 0xFFFFFFFF;
$l34 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l9 = ($l25 + $l9) & 0xFFFFFFFF;
$l33 = (namespace\__loadI3216U($l4 + 4));
$l4 = 0;
$l35 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = $l34;
if ((($l5 !== $l14))) { goto B817; }
$l8 = $l44;
$l14 = $l5;
goto B814;
B817:
$l8 = ($l12 + $l4) & 0xFFFFFFFF;
$l13 = ($l8 + 1) & 0xFFFFFFFF;
if ((($l13 === 0))) { goto B755; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
if ((((namespace\__loadI32((($l9 + 4294967292) & 0xFFFFFFFF))) === $l13))) { goto B830; }
$l8 = $l35;
$l14 = $l10;
goto B814;
B830:
$l34 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l11 = (namespace\__loadI3216U($l9));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l35 = $l13;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
if ((($l11 === (($l33 + $l4) & 0xFFFFFFFF)))) { continue 1; }
break;
}
B814:
F717::run(($l3 + 1440) & 0xFFFFFFFF, $l12);
F717::run(($l3 + 1440) & 0xFFFFFFFF, $l8);
F717::run(($l3 + 1440) & 0xFFFFFFFF, $l33);
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
if ((($l23 === 0))) { goto B754; }
$l10 = $l14;
continue 1;
}
B758:
$t200 = namespace\__loadI3216U($l9);
F723::run(($l3 + 1464) & 0xFFFFFFFF, $t200);
$l9 = ($l9 + 2) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B755:
namespace\f45(1172274349, 341);
namespace\__trap();
B754:
namespace\f45(1172274349, 383);
namespace\__trap();
B710:
$t201 = namespace\__loadI3216U($l9);
F723::run(($l3 + 1464) & 0xFFFFFFFF, $t201);
$l9 = ($l9 + 2) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B697:
namespace\f45(1172274349, 252);
namespace\__trap();
B675:
namespace\f45(1172274349, 218);
namespace\__trap();
B674:
if ((((namespace\__loadI64($l3 + 1560)) === 0))) { goto B885; }
namespace\f80($l24);
B885:
namespace\__zero24($l3 + 1416);
F727::run(($l3 + 1416) & 0xFFFFFFFF, 3072);
F727::run(($l3 + 1416) & 0xFFFFFFFF, 0);
namespace\f20(($l3 + 144) & 0xFFFFFFFF, $l23, 0, 12, 0);
if (((((int)(((namespace\__loadI64($l3 + 152)) === 0))) === 0))) { goto B898; }
$l10 = (namespace\__loadI64($l3 + 144));
$l14 = (\is_int($v64 = $l10 + 16) ? $v64 : namespace\__add64($l10, 16));
if (((($l14 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B897; }
F717::run(($l3 + 1416) & 0xFFFFFFFF, ($l14 & 0xFFFFFFFF));
F722::run(($l3 + 1416) & 0xFFFFFFFF, 0);
F717::run(($l3 + 1416) & 0xFFFFFFFF, ($l23 & 0xFFFFFFFF));
$l9 = (namespace\__loadI32($l3 + 1440));
$l10 = (namespace\__loadI64($l3 + 1448));
namespace\f205(($l3 + 1416) & 0xFFFFFFFF, (($l10 === 0)) ? 1299584 : $l9, $l10);
if ((((namespace\__loadI64($l3 + 1456)) === 0))) { goto B915; }
namespace\f80($l9);
B915:
$l4 = (int)(((namespace\__loadI64($l3 + 1432)) === 0));
$l9 = 2;
$l10 = (namespace\__loadI64($l3 + 1424));
$l13 = (namespace\__loadI32($l3 + 1416));
goto B672;
B898:
namespace\f45(1172274349, 403);
namespace\__trap();
B897:
namespace\f45(1172274349, 401);
namespace\__trap();
B673:
$l4 = 1;
$l13 = 0;
$l10 = 0;
if ((((namespace\__loadI64($l3 + 1560)) === 0))) { goto B939; }
namespace\f80($l24);
$l4 = 1;
B939:
$l9 = 1;
B672:
namespace\__zero24($l3 + 1392);
F727::run(($l3 + 1392) & 0xFFFFFFFF, 0);
F723::run(($l3 + 1392) & 0xFFFFFFFF, $l9);
F727::run(($l3 + 1392) & 0xFFFFFFFF, 768);
F727::run(($l3 + 1392) & 0xFFFFFFFF, 256);
$l9 = (($l9 << (3 & 31)) & 0xFFFFFFFF) | 4;
F717::run(($l3 + 1392) & 0xFFFFFFFF, $l9);
if (($l43)) { goto B962; }
F727::run(($l3 + 1392) & 0xFFFFFFFF, 768);
F727::run(($l3 + 1392) & 0xFFFFFFFF, 2560);
$l11 = ($l9 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((($l11 < $l9))) { goto B961; }
F717::run(($l3 + 1392) & 0xFFFFFFFF, $l11);
B962:
namespace\f205(($l3 + 1392) & 0xFFFFFFFF, (($l26 === 0)) ? 1299584 : $l42, $l26);
if ((($l36 === 0))) { goto B973; }
namespace\f80($l42);
B973:
if (($l43)) { goto B978; }
namespace\f205(($l3 + 1392) & 0xFFFFFFFF, (($l10 === 0)) ? 1299584 : $l13, $l10);
B978:
if (($l4)) { goto B983; }
namespace\f80($l13);
B983:
namespace\__storeI64($l3 + 1008, (namespace\__loadI64($l3 + 1408)));
namespace\__storeI64($l3 + 1000, (namespace\__loadI64($l3 + 1400)));
namespace\__storeI64($l3 + 992, (namespace\__loadI64($l3 + 1392)));
$l10 = (namespace\__loadI64((($l22 + 104) & 0xFFFFFFFF)));
$t226 = namespace\__loadI64((($l22 + 96) & 0xFFFFFFFF));
if (((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t226) === 0))) { goto B995; }
$l10 = (namespace\__loadI64($l22 + 104));
namespace\__storeI64($l3 + 1592, $l10);
namespace\__storeI64($l3 + 1584, (namespace\__loadI64($l22 + 96)));
namespace\__storeI64($l3 + 1576, (namespace\__loadI64($l22 + 88)));
if ((($l10 > 0))) { goto B1008; }
if ((($l10 !== -5764607523034234880))) { goto B994; }
B1008:
namespace\f115(($l3 + 1576) & 0xFFFFFFFF);
goto B994;
B995:
namespace\__store24($l3 + 1576, 0, 8, 1062315);
B994:
$l10 = (namespace\__loadI64((($l22 + 128) & 0xFFFFFFFF)));
$t234 = namespace\__loadI64((($l22 + 120) & 0xFFFFFFFF));
if (((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t234) === 0))) { goto B1023; }
$l9 = ($l22 + 112) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l3 + 1560, $l10);
namespace\__storeI64($l3 + 1552, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l3 + 1544, (namespace\__loadI64($l9)));
if ((($l10 > 0))) { goto B1037; }
if ((($l10 !== -5764607523034234880))) { goto B1022; }
B1037:
namespace\f115(($l3 + 1544) & 0xFFFFFFFF);
goto B1022;
B1023:
namespace\__store24($l3 + 1544, 0, 15, 1052164);
B1022:
namespace\__zero24($l3 + 1512);
namespace\f70(($l3 + 128) & 0xFFFFFFFF, 0, 3, 0, 2, 820831263);
$l23 = (namespace\__loadI64($l3 + 128));
$l11 = ($l23 & 0xFFFFFFFF);
namespace\__storeI64($l11, 1688867040264193);
$l10 = (namespace\__loadI64($l3 + 1592));
namespace\__storeI64($l3 + 1432, $l10);
namespace\__storeI64($l3 + 1416, (namespace\__loadI64($l3 + 1576)));
namespace\__storeI64($l3 + 1424, (namespace\__loadI64($l3 + 1584)));
if ((($l10 > 0))) { goto B1067; }
if ((($l10 !== -5764607523034234880))) { goto B1066; }
B1067:
namespace\f115(($l3 + 1416) & 0xFFFFFFFF);
B1066:
$l14 = 0;
namespace\f70(($l3 + 112) & 0xFFFFFFFF, 0, 3, 0, 24, 820831263);
$l34 = (namespace\__loadI64($l3 + 120));
$l13 = (namespace\__loadI32($l3 + 112));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l3 + 1432)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l3 + 1424)));
namespace\__storeI64($l13, (namespace\__loadI64($l3 + 1416)));
namespace\__storeI64((($l13 + 40) & 0xFFFFFFFF), 0);
namespace\__storeI64((($l13 + 32) & 0xFFFFFFFF), 7);
namespace\__storeI32((($l13 + 28) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l13 + 24) & 0xFFFFFFFF), 1054297);
$t252 = namespace\__loadI64($l3 + 1576);
namespace\__storeI64((($l13 + 48) & 0xFFFFFFFF), $t252);
$t253 = namespace\__loadI64($l3 + 1584);
namespace\__storeI64((($l13 + 56) & 0xFFFFFFFF), $t253);
$t254 = namespace\__loadI64($l3 + 1592);
namespace\__storeI64((($l13 + 64) & 0xFFFFFFFF), $t254);
$t255 = namespace\__loadI64($l3 + 1544);
namespace\__storeI64((($l13 + 72) & 0xFFFFFFFF), $t255);
$t256 = namespace\__loadI64($l3 + 1552);
namespace\__storeI64((($l13 + 80) & 0xFFFFFFFF), $t256);
$t257 = namespace\__loadI64($l3 + 1560);
namespace\__storeI64((($l13 + 88) & 0xFFFFFFFF), $t257);
namespace\__zero24($l3 + 1608);
namespace\__zero24($l3 + 1488);
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 4))) { goto B1110; }
namespace\__storeI64($l3 + 1480, 0);
$l9 = ($l13 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t259 = namespace\__loadI32($l9);
$l5 = (namespace\__loadI64($l9 + 16));
$l4 = (int)(($l5 < -6917529027641081856));
namespace\__storeI32($l3 + 1464, ($l4) ? $l9 : $t259);
$t261 = namespace\__loadI64($l9 + 8);
namespace\__storeI64($l3 + 1472, ($l4) ? (((($l5 >> 56) & 255)) & 31) : $t261);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (F728::run(($l3 + 1464) & 0xFFFFFFFF));
if ((($l9 === 1114112))) { goto B1124; }
if ((($l9 > 65535))) { continue 1; }
F723::run(($l3 + 1512) & 0xFFFFFFFF, $l9);
continue 1;
}
B1124:
$t265 = namespace\f69(($l3 + 1608) & 0xFFFFFFFF, 2, 820831263);
$l9 = ($l14 & 0xFFFFFFFF);
namespace\__storeI3216($t265, $l9);
$l14 = (namespace\__loadI64($l3 + 1520));
$l9 = (((($l14 & 0xFFFFFFFF)) & 65535) - ($l9 & 65535)) & 0xFFFFFFFF;
if (((($l9 & 65535) !== $l9))) { goto B960; }
namespace\__storeI3216((namespace\f69(($l3 + 1488) & 0xFFFFFFFF, 2, 820831263)), $l9);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
}
B1110:
namespace\f315($l13, 4, $l34);
$l10 = 0;
namespace\__storeI64($l3 + 1440, 0);
namespace\__storeI64($l3 + 1448, 0);
namespace\__storeI64($l3 + 1456, 0);
$l26 = (namespace\__loadI64($l3 + 1528));
$l12 = (namespace\__loadI32($l3 + 1512));
$l9 = 0;
F727::run(($l3 + 1440) & 0xFFFFFFFF, 0);
F727::run(($l3 + 1440) & 0xFFFFFFFF, 1024);
F727::run(($l3 + 1440) & 0xFFFFFFFF, 13824);
$l13 = (namespace\__loadI32($l3 + 1608));
$l34 = (namespace\__loadI64($l3 + 1616));
$l4 = (namespace\__loadI32($l3 + 1488));
$l5 = (namespace\__loadI64($l3 + 1496));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 4))) { goto B1176; }
F727::run(($l3 + 1440) & 0xFFFFFFFF, 768);
F727::run(($l3 + 1440) & 0xFFFFFFFF, 256);
F727::run(($l3 + 1440) & 0xFFFFFFFF, 2308);
$t276 = namespace\__loadI3216U((($l11 + $l9) & 0xFFFFFFFF));
F723::run(($l3 + 1440) & 0xFFFFFFFF, $t276);
if ((($l5 !== $l10))) { goto B1175; }
namespace\f48(410415631, 119);
namespace\__trap();
B1176:
if ((((namespace\__loadI64($l3 + 1504)) === 0))) { goto B1189; }
namespace\f80($l4);
B1189:
if ((((namespace\__loadI64($l3 + 1624)) === 0))) { goto B1195; }
namespace\f80($l13);
B1195:
namespace\f80($l23 & 4294967295);
namespace\f205(($l3 + 1440) & 0xFFFFFFFF, (($l14 === 0)) ? 1299584 : $l12, $l14);
if ((($l26 === 0))) { goto B1203; }
namespace\f80($l12);
B1203:
namespace\__storeI64($l3 + 984, (namespace\__loadI64($l3 + 1456)));
namespace\__storeI64($l3 + 976, (namespace\__loadI64($l3 + 1448)));
namespace\__storeI64($l3 + 968, (namespace\__loadI64($l3 + 1440)));
namespace\__storeI64($l3 + 1576, 0);
namespace\__storeI64($l3 + 1584, 0);
namespace\__storeI64($l3 + 1592, 0);
F722::run(($l3 + 1576) & 0xFFFFFFFF, 768);
F729::run(($l3 + 1512) & 0xFFFFFFFF, $l32, $l27, 1886352244);
if ((((namespace\__loadI328U($l3 + 1512)) === 1))) { goto B1172; }
goto B958;
B1175:
$t288 = namespace\__loadI3216U((($l4 + $l9) & 0xFFFFFFFF));
F723::run(($l3 + 1440) & 0xFFFFFFFF, $t288);
if ((($l34 === $l10))) { goto B959; }
$t290 = namespace\__loadI3216U((($l13 + $l9) & 0xFFFFFFFF));
F723::run(($l3 + 1440) & 0xFFFFFFFF, $t290);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
B1172:
if ((((namespace\__loadI32($l3 + 1528)) < 32))) { goto B958; }
$l9 = (namespace\__loadI32($l3 + 1524));
if ((namespace\__ltu64($l29, ((\is_int($v64 = $l9 + 32) ? $v64 : namespace\__add64($l9, 32)))))) { goto B958; }
namespace\f205(($l3 + 1576) & 0xFFFFFFFF, ((($l28 + $l9) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 28);
$l9 = ($l3 + 1544) & 0xFFFFFFFF;
goto B957;
B961:
namespace\f45(1172274349, 461);
namespace\__trap();
B960:
namespace\f45(410415631, 66);
namespace\__trap();
B959:
namespace\f48(410415631, 124);
namespace\__trap();
B958:
$l10 = 28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l10 === 0))) === 0))) { goto B1258; }
$l9 = ($l3 + 1544) & 0xFFFFFFFF;
goto B957;
B1258:
namespace\f95(($l3 + 1576) & 0xFFFFFFFF, 0);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
continue 1;
}
B957:
$l10 = (namespace\__loadI64($l3 + 1592));
namespace\__storeI64($l9 + 16, $l10);
$l14 = (namespace\__loadI64($l3 + 1584));
namespace\__storeI64($l9 + 8, $l14);
$l5 = (namespace\__loadI64($l3 + 1576));
namespace\__storeI64($l9, $l5);
namespace\__storeI64($l3 + 944, $l5);
namespace\__storeI64($l3 + 952, $l14);
namespace\__storeI64($l3 + 960, $l10);
F248::run(($l3 + 96) & 0xFFFFFFFF, 0, 8, 0, 32, 113519515);
$l10 = (namespace\__loadI64($l3 + 104));
$l9 = (namespace\__loadI32($l3 + 96));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l3 + 1152)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l3 + 1144)));
namespace\__storeI64($l9, (namespace\__loadI64($l3 + 1136)));
namespace\__storeI32($l9 + 24, 1751474532);
$t304 = namespace\__loadI64($l3 + 1112);
namespace\__storeI64((($l9 + 32) & 0xFFFFFFFF), $t304);
$t305 = namespace\__loadI64($l3 + 1120);
namespace\__storeI64((($l9 + 40) & 0xFFFFFFFF), $t305);
$t306 = namespace\__loadI64($l3 + 1128);
namespace\__storeI64((($l9 + 48) & 0xFFFFFFFF), $t306);
namespace\__storeI32((($l9 + 56) & 0xFFFFFFFF), 1751672161);
$t307 = namespace\__loadI64($l3 + 1088);
namespace\__storeI64((($l9 + 64) & 0xFFFFFFFF), $t307);
$t308 = namespace\__loadI64($l3 + 1096);
namespace\__storeI64((($l9 + 72) & 0xFFFFFFFF), $t308);
$t309 = namespace\__loadI64($l3 + 1104);
namespace\__storeI64((($l9 + 80) & 0xFFFFFFFF), $t309);
namespace\__storeI32((($l9 + 88) & 0xFFFFFFFF), 1835104368);
namespace\__storeI32((($l9 + 120) & 0xFFFFFFFF), 1752003704);
namespace\__storeI32((($l9 + 152) & 0xFFFFFFFF), 1819239265);
$t310 = namespace\__loadI64($l3 + 1080);
namespace\__storeI64((($l9 + 112) & 0xFFFFFFFF), $t310);
$t311 = namespace\__loadI64($l3 + 1072);
namespace\__storeI64((($l9 + 104) & 0xFFFFFFFF), $t311);
$t312 = namespace\__loadI64($l3 + 1064);
namespace\__storeI64((($l9 + 96) & 0xFFFFFFFF), $t312);
$t313 = namespace\__loadI64($l3 + 1056);
namespace\__storeI64((($l9 + 144) & 0xFFFFFFFF), $t313);
$t314 = namespace\__loadI64($l3 + 1048);
namespace\__storeI64((($l9 + 136) & 0xFFFFFFFF), $t314);
$t315 = namespace\__loadI64($l3 + 1040);
namespace\__storeI64((($l9 + 128) & 0xFFFFFFFF), $t315);
$t316 = namespace\__loadI64($l3 + 1032);
namespace\__storeI64((($l9 + 176) & 0xFFFFFFFF), $t316);
$t317 = namespace\__loadI64($l3 + 1024);
namespace\__storeI64((($l9 + 168) & 0xFFFFFFFF), $t317);
$t318 = namespace\__loadI64($l3 + 1016);
namespace\__storeI64((($l9 + 160) & 0xFFFFFFFF), $t318);
namespace\__storeI32((($l9 + 184) & 0xFFFFFFFF), 1735162214);
$t319 = namespace\__loadI64($l3 + 1008);
namespace\__storeI64((($l9 + 208) & 0xFFFFFFFF), $t319);
$t320 = namespace\__loadI64($l3 + 1000);
namespace\__storeI64((($l9 + 200) & 0xFFFFFFFF), $t320);
$t321 = namespace\__loadI64($l3 + 992);
namespace\__storeI64((($l9 + 192) & 0xFFFFFFFF), $t321);
namespace\__storeI32((($l9 + 216) & 0xFFFFFFFF), 1668112752);
$t322 = namespace\__loadI64($l3 + 984);
namespace\__storeI64((($l9 + 240) & 0xFFFFFFFF), $t322);
$t323 = namespace\__loadI64($l3 + 976);
namespace\__storeI64((($l9 + 232) & 0xFFFFFFFF), $t323);
$t324 = namespace\__loadI64($l3 + 968);
namespace\__storeI64((($l9 + 224) & 0xFFFFFFFF), $t324);
namespace\__storeI32((($l9 + 248) & 0xFFFFFFFF), 1851878757);
$t325 = namespace\__loadI64($l3 + 960);
namespace\__storeI64((($l9 + 272) & 0xFFFFFFFF), $t325);
$t326 = namespace\__loadI64($l3 + 952);
namespace\__storeI64((($l9 + 264) & 0xFFFFFFFF), $t326);
$t327 = namespace\__loadI64($l3 + 944);
namespace\__storeI64((($l9 + 256) & 0xFFFFFFFF), $t327);
namespace\__storeI32((($l9 + 280) & 0xFFFFFFFF), 1886352244);
namespace\__store24($l3 + 1224, $l10, 9, $l9);
namespace\__storeI32($l3 + 1220, 1886545264);
namespace\__storeI64($l3 + 1212, 7449362185239684973);
namespace\__storeI64($l3 + 1204, 7167043539125350194);
$l9 = ($l3 + 1204) & 0xFFFFFFFF;
$l10 = 5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B1358; }
$l4 = (namespace\__loadI32($l9));
F729::run(($l3 + 1184) & 0xFFFFFFFF, $l32, $l27, $l4);
if ((((namespace\__loadI328U($l3 + 1184)) !== 1))) { goto B1366; }
$l14 = (namespace\__loadI6432U($l3 + 1200));
if ((($l14 === 0))) { goto B1366; }
$l13 = (namespace\__loadI32($l3 + 1196));
if ((namespace\__ltu64($l29, ((\is_int($v64 = $l14 + $l13) ? $v64 : namespace\__add64($l14, $l13)))))) { goto B1366; }
namespace\f93(($l3 + 1160) & 0xFFFFFFFF, $l14);
namespace\f205(($l3 + 1160) & 0xFFFFFFFF, ($l31 + $l13) & 0xFFFFFFFF, $l14);
$l13 = (F247::run(($l3 + 1224) & 0xFFFFFFFF, 32, 113519515));
namespace\__storeI32($l13 + 24, $l4);
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l3 + 1176)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l3 + 1168)));
namespace\__storeI64($l13, (namespace\__loadI64($l3 + 1160)));
B1366:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
B1358:
$l10 = 1;
$l14 = (namespace\__loadI64($l3 + 1232));
$l27 = (((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : 1;
$l33 = 0;
$l26 = -1;
$l35 = (namespace\__loadI32($l3 + 1228));
$l34 = (namespace\__loadI64($l3 + 1240));
$l13 = (namespace\__loadI32($l3 + 1224));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l27))) { goto B1411; }
$l29 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l5 = $l26;
$l4 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B1419; }
$l23 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1407; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1408; }
$l9 = ($l13 + $l4) & 0xFFFFFFFF;
$t348 = namespace\__loadI32((($l9 + 24) & 0xFFFFFFFF));
$t349 = namespace\__loadI32((($l9 + 56) & 0xFFFFFFFF));
if ((($t348 <= $t349))) { goto B1419; }
if ((($l34 !== 0))) { goto B1434; }
namespace\__storeI64($l3 + 1624, 0);
namespace\__storeI64($l3 + 1616, $l14);
$l35 = 0;
namespace\__storeI32($l3 + 1612, 0);
namespace\__storeI32($l3 + 1608, $l13);
F730::run(($l3 + 1608) & 0xFFFFFFFF, $l14, $l14);
$l34 = (namespace\__loadI64($l3 + 1624));
$l14 = (namespace\__loadI64($l3 + 1616));
$l13 = (namespace\__loadI32($l3 + 1608));
B1434:
$l9 = ($l13 + $l4) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 1600, (namespace\__loadI64($l9 + 24)));
namespace\__storeI64($l3 + 1592, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l3 + 1584, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l3 + 1576, (namespace\__loadI64($l9)));
namespace\__storeI64($l9, 0);
namespace\__storeI64($l9 + 8, 0);
namespace\__storeI64($l9 + 16, 0);
namespace\__storeI32($l9 + 24, 0);
if ((!(($l10 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1409; }
if ((($l34 !== 0))) { goto B1465; }
namespace\__storeI64($l3 + 1624, 0);
namespace\__storeI64($l3 + 1616, $l14);
$l35 = 0;
namespace\__storeI32($l3 + 1612, 0);
namespace\__storeI32($l3 + 1608, $l13);
F730::run(($l3 + 1608) & 0xFFFFFFFF, $l14, $l14);
$l34 = (namespace\__loadI64($l3 + 1624));
$l14 = (namespace\__loadI64($l3 + 1616));
$l13 = (namespace\__loadI32($l3 + 1608));
B1465:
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
if ((!(($l23 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1410; }
if ((($l34 !== 0))) { goto B1504; }
namespace\__storeI64($l3 + 1624, 0);
namespace\__storeI64($l3 + 1616, $l14);
$l35 = 0;
namespace\__storeI32($l3 + 1612, 0);
namespace\__storeI32($l3 + 1608, $l13);
F730::run(($l3 + 1608) & 0xFFFFFFFF, $l14, $l14);
$l34 = (namespace\__loadI64($l3 + 1624));
$l14 = (namespace\__loadI64($l3 + 1616));
$l13 = (namespace\__loadI32($l3 + 1608));
B1504:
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
F408::run(($l3 + 1512) & 0xFFFFFFFF);
$l10 = $l23;
continue 1;
}
B1419:
namespace\__storeI64($l3 + 1232, $l14);
namespace\__storeI32($l3 + 1228, $l35);
namespace\__storeI32($l3 + 1224, $l13);
namespace\__storeI64($l3 + 1240, $l34);
$l26 = (\is_int($v64 = $l26 + -1) ? $v64 : namespace\__add64($l26, -1));
$l33 = ($l33 + 32) & 0xFFFFFFFF;
$l10 = $l29;
continue 1;
}
B1411:
$l10 = $l14 << (4 & 63);
$l9 = 16;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((namespace\__ltu64($l10, (($l9 & 65535) << (1 & 63))))) { goto B1557; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l9 = ($l9 << (1 & 31)) & 0xFFFFFFFF;
continue 1;
}
B1557:
$l26 = 0;
namespace\__zero24($l3 + 1608);
F722::run(($l3 + 1608) & 0xFFFFFFFF, 256);
F723::run(($l3 + 1608) & 0xFFFFFFFF, ($l14 & 0xFFFFFFFF));
F723::run(($l3 + 1608) & 0xFFFFFFFF, $l9);
F723::run(($l3 + 1608) & 0xFFFFFFFF, $l4);
F723::run(($l3 + 1608) & 0xFFFFFFFF, ((($l10 & 0xFFFFFFFF)) - $l9) & 0xFFFFFFFF);
$l10 = $l10 | 12;
$l5 = $l14;
$l9 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 !== 0))) { goto B1582; }
$l10 = 0;
goto B1579;
B1582:
$t387 = namespace\__loadI32($l9);
$l4 = ($l9 + 8) & 0xFFFFFFFF;
$l23 = (namespace\__loadI64($l4));
$l11 = (F731::run((($l23 === 0)) ? 1299584 : $t387, $l23));
$l23 = (namespace\__loadI64($l4));
$l4 = (namespace\__loadI32((($l9 + 24) & 0xFFFFFFFF)));
F717::run(($l3 + 1608) & 0xFFFFFFFF, $l4);
F717::run(($l3 + 1608) & 0xFFFFFFFF, $l11);
F717::run(($l3 + 1608) & 0xFFFFFFFF, ($l10 & 0xFFFFFFFF));
F717::run(($l3 + 1608) & 0xFFFFFFFF, ($l23 & 0xFFFFFFFF));
$l26 = (($l4 === 1751474532)) ? $l10 : $l26;
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l9 = ($l9 + 32) & 0xFFFFFFFF;
$l10 = namespace\__add64((((\is_int($v64 = $l23 + 3) ? $v64 : namespace\__add64($l23, 3))) & 562949953421308), $l10);
continue 1;
}
B1579:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l14))) { goto B1612; }
$l9 = ($l13 + (((($l10 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t393 = namespace\__loadI32($l9);
$l5 = (namespace\__loadI64($l9 + 8));
namespace\f205(($l3 + 1608) & 0xFFFFFFFF, (($l5 === 0)) ? 1299584 : $t393, $l5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((namespace\__loadI328U($l3 + 1616)) & 3) === 0))) { goto B1611; }
namespace\f95(($l3 + 1608) & 0xFFFFFFFF, 0);
continue 1;
}
B1612:
$l10 = (namespace\__loadI64($l3 + 1616));
if ((($l26 !== 0))) { goto B1632; }
$l9 = (namespace\__loadI32($l3 + 1608));
goto B1631;
B1632:
$l9 = (namespace\__loadI32($l3 + 1608));
if ((namespace\__ltu64($l10, ((\is_int($v64 = $l26 + 12) ? $v64 : namespace\__add64($l26, 12)))))) { goto B1631; }
$t402 = F731::run((($l10 === 0)) ? 1299584 : $l9, $l10);
F725::run($l9, $l10, (\is_int($v64 = $l26 + 8) ? $v64 : namespace\__add64($l26, 8)), (2981146554 - $t402) & 0xFFFFFFFF);
B1631:
$l4 = (namespace\__loadI32($l3 + 1612));
$l5 = (namespace\__loadI64($l3 + 1624));
F732::run($l13, $l14, $l34);
namespace\__storeI64($l3 + 888, $l5);
namespace\__storeI64($l3 + 880, $l10);
namespace\__storeI32($l3 + 876, $l4);
namespace\__storeI32($l3 + 872, $l9);
goto B119;
B1611:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
}
B1410:
namespace\f48(409347378, 42);
namespace\__trap();
B1409:
namespace\f48(409347378, 38);
namespace\__trap();
B1408:
namespace\f48(409347378, 20);
namespace\__trap();
B1407:
namespace\f48(409347378, 14);
namespace\__trap();
B559:
$l10 = (namespace\__loadI6432U($l9));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B556; }
$l13 = ($l12 + (((($l10 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32($l13));
if ((($l5 === 0))) { goto B1680; }
$l10 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l11)) === $l4))) { continue 1; }
B1680:
break;
}
$l10 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$t411 = namespace\f69(($l3 + 1544) & 0xFFFFFFFF, 8, 2344548699);
namespace\__storeI64($t411, (namespace\__loadI64($l13)));
$l34 = namespace\__add64($l34, (((int)(($l4 < 65535)))));
$l24 = (namespace\__loadI32($l3 + 1544));
$l5 = (namespace\__loadI64($l3 + 1552));
continue 1;
B556:
break;
}
namespace\f48(1172274349, 40);
namespace\__trap();
B462:
namespace\f48(56759757, 215);
namespace\__trap();
B444:
namespace\f48(56759757, 181);
namespace\__trap();
B358:
namespace\f48(56759757, 144);
namespace\__trap();
B177:
namespace\f45(819165120, 130);
namespace\__trap();
B176:
namespace\f45(819165120, 131);
namespace\__trap();
B175:
namespace\f45(819165120, 99);
namespace\__trap();
B123:
if (((($l2 & 1) === 0))) { goto B1725; }
if ((((namespace\__loadI64($l3 + 928)) !== 0))) { goto B1725; }
F716::run(($l3 + 200) & 0xFFFFFFFF, 0);
namespace\__storeI32($l3 + 384, 0);
namespace\__fill($__bloodpdfEngineM, $l6, 0, 72);
namespace\__storeI328($l3 + 388, 0);
namespace\__store24($l3 + 240, 0, 9, 1061002);
namespace\__storeI64($l3 + 364, 0);
namespace\__storeI32($l3 + 360, 1098293);
namespace\__store24($l3 + 264, 0, 9, 1061002);
namespace\__storeI64($l3 + 372, 0);
namespace\__storeI32($l3 + 380, 0);
$t418 = F247::run(($l3 + 920) & 0xFFFFFFFF, 192, 491623999);
namespace\__copy($__bloodpdfEngineM, $t418, ($l3 + 200) & 0xFFFFFFFF, 192);
B1725:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 936)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 928)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 920)));
$__bloodpdfEngineG0 = ($l3 + 1680) & 0xFFFFFFFF;
return;
B122:
$l14 = (namespace\__loadI64($l3 + 1600));
$l10 = (namespace\__loadI64($l3 + 1592));
$l13 = (namespace\__loadI32($l3 + 1588));
$l4 = (namespace\__loadI32($l3 + 1584));
if ((((namespace\__loadI64($l3 + 1288)) === 0))) { goto B1767; }
namespace\f80($l11);
B1767:
if ((((namespace\__loadI64($l3 + 1312)) === 0))) { goto B1773; }
namespace\f80($l9);
B1773:
if ((((namespace\__loadI64($l3 + 1336)) === 0))) { goto B1779; }
namespace\f80((namespace\__loadI6432U($l3 + 1320)));
B1779:
if ((((namespace\__loadI64($l3 + 1360)) === 0))) { goto B1786; }
namespace\f80((namespace\__loadI6432U($l3 + 1344)));
B1786:
if ((((namespace\__loadI64($l3 + 1384)) === 0))) { goto B120; }
B121:
namespace\f80((namespace\__loadI6432U($l3 + 1368)));
B120:
namespace\__storeI64($l3 + 912, $l14);
namespace\__storeI64($l3 + 904, $l10);
namespace\__storeI32($l3 + 900, $l13);
namespace\__storeI32($l3 + 896, $l4);
namespace\f64(($l3 + 896) & 0xFFFFFFFF);
namespace\__storeI64($l3 + 888, (namespace\__loadI64($l22 + 56)));
namespace\__storeI64($l3 + 880, (namespace\__loadI64($l22 + 48)));
namespace\__storeI64($l3 + 872, (namespace\__loadI64($l22 + 40)));
F254::run(($l3 + 872) & 0xFFFFFFFF);
B119:
$l9 = 0;
$l10 = 0;
$l14 = 0;
$l4 = 0;
$l5 = 0;
$l34 = (namespace\__loadI64($l22 + 1168));
if ((($l34 === 0))) { goto B1818; }
namespace\f73(($l3 + 72) & 0xFFFFFFFF, 0, 0, 0, 4, $l34, 0, 491623999);
$l14 = (namespace\__loadI64($l22 + 1168));
$l4 = (namespace\__loadI32($l3 + 72));
$l5 = (namespace\__loadI64($l3 + 88));
B1818:
$l11 = ($l22 + 1304) & 0xFFFFFFFF;
namespace\__store24($l3 + 848, $l5, 0, $l4);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l10))) { goto B1837; }
$t448 = namespace\__loadI64($l22 + 1192);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t448 ^ \PHP_INT_MIN)))) { goto B1836; }
$l4 = (namespace\__loadI3216U((((namespace\__loadI32($l22 + 1184)) + $l9) & 0xFFFFFFFF)));
if ((($l4 !== 65535))) { goto B1845; }
$t454 = namespace\__loadI3216U((((namespace\__loadI32($l22 + 1160)) + $l9) & 0xFFFFFFFF));
$l4 = (F733::run($l22, $t454));
B1845:
$l13 = (namespace\f69(($l3 + 848) & 0xFFFFFFFF, 4, 491623999));
namespace\__storeI3216($l13 + 2, $l4);
namespace\__storeI3216($l13, ($l10 & 0xFFFFFFFF));
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
B1837:
$l10 = (namespace\__loadI64((($l22 + 128) & 0xFFFFFFFF)));
$t458 = namespace\__loadI64((($l22 + 120) & 0xFFFFFFFF));
$l9 = ($l22 + (((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t458) === 0)) ? 1136 : 112)) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l9 + 16));
$t460 = namespace\__loadI64($l9 + 8);
$l4 = (int)(($l10 < -6917529027641081856));
$l10 = ($l4) ? (((($l10 >> 56) & 255)) & 31) : $t460;
namespace\f93(($l3 + 1656) & 0xFFFFFFFF, $l10);
$t461 = namespace\__loadI32($l9);
$l4 = ($l4) ? $l9 : $t461;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B1877; }
$l9 = (namespace\__loadI328U($l4));
if (((((($l9 + 4294967248) & 0xFFFFFFFF) & 255) < 10))) { goto B1883; }
if ((((((($l9 & 4294967263) + 4294967231) & 0xFFFFFFFF) & 255) < 26))) { goto B1883; }
$l13 = $l9 & 255;
if ((($l13 === 95))) { goto B1883; }
if ((($l13 !== 45))) { goto B1882; }
B1883:
namespace\f95(($l3 + 1656) & 0xFFFFFFFF, $l9);
B1882:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
B1877:
F734::run(($l3 + 48) & 0xFFFFFFFF, ($l3 + 1656) & 0xFFFFFFFF);
namespace\__storeI32($l3 + 1580, 0);
$l10 = (namespace\__loadI64($l3 + 64));
namespace\__storeI64($l3 + 1592, $l10);
$l14 = (namespace\__loadI64($l3 + 56));
namespace\__storeI64($l3 + 1584, $l14);
$l9 = (namespace\__loadI32($l3 + 48));
namespace\__storeI32($l3 + 1576, $l9);
if (((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $l14) !== 0))) { goto B1914; }
$l4 = (int)(($l10 < 1));
$l9 = 1051148;
$l14 = 13;
$l10 = 0;
if (($l4)) { goto B1914; }
namespace\f64(($l3 + 1576) & 0xFFFFFFFF);
B1914:
namespace\__store24($l3 + 824, $l10, $l14, $l9);
$l9 = (namespace\__loadI32($l22 + 1600));
$l4 = (namespace\__loadI32($l22 + 1168));
$l10 = 6;
namespace\f93(($l3 + 1632) & 0xFFFFFFFF, 6);
$l9 = ((namespace\__mul32($l9, 2654435761)) ^ ((($l4 * 40503) & 0xFFFFFFFF))) ^ 1513888638;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B1936; }
$l4 = namespace\__divu($l9, 26);
namespace\f95(($l3 + 1632) & 0xFFFFFFFF, (((((($l4 * 230) & 0xFFFFFFFF)) + $l9) & 0xFFFFFFFF) + 65) & 0xFFFFFFFF);
$l9 = ($l4 ^ ($l9 >> (5 & 31))) ^ 2654435769;
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
continue 1;
}
B1936:
F734::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 1632) & 0xFFFFFFFF);
$l9 = (namespace\__loadI32($l3 + 24));
$l10 = (namespace\__loadI64($l3 + 32));
$l14 = (namespace\__loadI64($l3 + 40));
namespace\__storeI64($l19, 0);
namespace\__storeI64($l19 + 8, 0);
namespace\__storeI32($l19 + 16, 0);
namespace\__storeI32($l3 + 804, 0);
namespace\__storeI32($l3 + 776, 1098293);
namespace\__storeI64($l3 + 816, $l14);
namespace\__storeI64($l3 + 808, $l10);
namespace\__storeI32($l3 + 800, $l9);
namespace\f184(($l3 + 800) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 816)) < 1))) { goto B1964; }
namespace\f64(($l3 + 800) & 0xFFFFFFFF);
B1964:
namespace\f179(($l3 + 776) & 0xFFFFFFFF, 1089613, 1, 491623999);
namespace\f184(($l3 + 824) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 840)) < 1))) { goto B1972; }
namespace\f64(($l3 + 824) & 0xFFFFFFFF);
B1972:
$t483 = namespace\__loadI32($l22 + 1304);
$l10 = (namespace\__loadI64($l22 + 1312));
$t485 = namespace\__loadI32($l22 + 1328);
$l14 = (namespace\__loadI64($l22 + 1336));
F735::run($l3, (($l10 === 0)) ? 1299584 : $t483, $l10, (($l14 === 0)) ? 1299584 : $t485, $l14);
$l9 = (namespace\__loadI32($l22 + 1600));
$l4 = (namespace\__loadI32($l3));
$l10 = (namespace\__loadI64($l3 + 8));
$l14 = (namespace\__loadI64($l3 + 16));
namespace\__copy($__bloodpdfEngineM, ($l3 + 392) & 0xFFFFFFFF, $l22, 40);
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l11 + 16)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l11 + 8)));
namespace\__storeI64($l7, (namespace\__loadI64($l11)));
F736::run($l7);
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
namespace\__storeI32($l3 + 456, 1098293);
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l3 + 864)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l3 + 856)));
namespace\__storeI64($l15, (namespace\__loadI64($l3 + 848)));
namespace\__store24($l3 + 552, $l14, $l10, $l4);
$t503 = F247::run(($l3 + 920) & 0xFFFFFFFF, 192, 491623999);
namespace\__copy($__bloodpdfEngineM, $t503, ($l3 + 392) & 0xFFFFFFFF, 192);
$l10 = $l21;
continue 1;
B1836:
break;
}
namespace\f48(245811999, 84);
namespace\__trap();
B57:
namespace\f48(245811999, 7);
namespace\__trap();
}
}
