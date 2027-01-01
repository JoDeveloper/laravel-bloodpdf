<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F265 {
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
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0.0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0;
$l80 = 0;
$l81 = 0;
$l82 = 0;
$l83 = 0;
$l84 = 0;
$l85 = 0;
$l86 = 0;
$l87 = 0;
$l88 = 0;
$l89 = 0;
$l90 = 0;
$l3 = ($__bloodpdfEngineG0 - 2032) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__storeI32($l3 + 1592, 0);
namespace\__storeI64($l3 + 1584, 0);
namespace\__storeI64($l3 + 1576, 0);
namespace\__storeI64($l3 + 1552, 0);
namespace\__storeI64($l3 + 1560, 0);
namespace\__storeI32($l3 + 1568, 0);
namespace\__storeI64($l3 + 1384, 0);
namespace\__storeI64($l3 + 1392, 0);
namespace\__storeI64($l3 + 1400, 0);
namespace\__storeI64($l3 + 1336, 0);
namespace\__storeI64($l3 + 1344, 0);
namespace\__storeI64($l3 + 1352, 0);
namespace\__fill($__bloodpdfEngineM, ($l3 + 1240) & 0xFFFFFFFF, 0, 48);
$l4 = (namespace\__loadI64($l1 + 8));
if (((($l4 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B106; }
$l5 = (namespace\__loadI32($l1));
$l6 = (F712::run($l5, $l4, 0));
if ((($l6 === 2001684018))) { goto B114; }
if ((($l6 !== 2001684038))) { goto B106; }
$l7 = 0;
$l8 = 0;
if ((!(($l4 ^ \PHP_INT_MIN) < (44 ^ \PHP_INT_MIN)))) { goto B125; }
$l6 = 1050701;
$l9 = 19;
goto B111;
B125:
$l10 = (F712::run($l5, $l4, 4));
if ((($l10 === 65536))) { goto B132; }
if ((($l10 !== 1330926671))) { goto B137; }
$l6 = 1089909;
$l9 = 79;
goto B111;
B137:
if ((($l10 === 1953658213))) { goto B132; }
if ((($l10 !== 1953784678))) { goto B113; }
$l6 = 1059978;
$l9 = 52;
goto B111;
B132:
$t12 = F712::run($l5, $l4, 8);
if ((($l4 === $t12))) { goto B152; }
$l6 = 1057530;
$l9 = 36;
goto B111;
B152:
$l11 = (namespace\f695($l5, $l4, 12));
if (((((($l11 + 4294967039) & 0xFFFFFFFF) & 65535) >= 65280))) { goto B160; }
$l6 = 1050973;
$l9 = 24;
goto B111;
B160:
if (((((namespace\f695($l5, $l4, 14)) & 65535) === 0))) { goto B169; }
$l6 = 1059773;
$l9 = 27;
goto B111;
B169:
$l12 = $l11 & 65535;
$l13 = (\is_int($v64 = $l12 * 20) ? $v64 : namespace\__mul64($l12, 20));
$l14 = (\is_int($v64 = $l13 + 44) ? $v64 : namespace\__add64($l13, 44));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B177; }
$l6 = 1049911;
$l9 = 30;
goto B111;
B177:
$l15 = (F712::run($l5, $l4, 16));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B187; }
$l6 = 1052135;
goto B112;
B187:
$l16 = (F712::run($l5, $l4, 24));
$l9 = 28;
$l17 = (F712::run($l5, $l4, 28));
$l6 = (F712::run($l5, $l4, 32));
if (($l16)) { goto B203; }
if (((($l6 | $l17) === 0))) { goto B202; }
$l6 = 1054114;
goto B111;
B203:
$l6 = 1053365;
$l9 = 33;
$l18 = $l16;
if (((($l18 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B111; }
if ((($l17 === 0))) { goto B111; }
if (((($l4 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B111; }
if ((namespace\__ltu64(((\is_int($v64 = $l4 - $l18) ? $v64 : namespace\__sub64($l4, $l18))), $l17))) { goto B111; }
B202:
$l16 = (F712::run($l5, $l4, 36));
$l17 = (F712::run($l5, $l4, 40));
if (($l16)) { goto B228; }
if ((($l17 === 0))) { goto B227; }
$l6 = 1054050;
$l9 = 33;
goto B111;
B228:
$l6 = 1053332;
$l9 = 32;
$l18 = $l16;
if (((($l18 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B111; }
if ((($l17 === 0))) { goto B111; }
if (((($l4 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B111; }
if ((namespace\__ltu64(((\is_int($v64 = $l4 - $l18) ? $v64 : namespace\__sub64($l4, $l18))), $l17))) { goto B111; }
B227:
$l17 = 0;
$l18 = 0;
$l19 = ($l12 << (4 & 63)) | 12;
$l20 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l18))) { goto B253; }
$l7 = 0;
$l8 = 0;
$l16 = (F712::run($l5, $l4, (\is_int($v64 = $l18 + 44) ? $v64 : namespace\__add64($l18, 44))));
if ((($l18 === 0))) { goto B262; }
if ((($l16 > $l17))) { goto B262; }
$l6 = 1059926;
$l9 = 51;
goto B111;
B262:
$l17 = (F712::run($l5, $l4, (\is_int($v64 = $l18 + 48) ? $v64 : namespace\__add64($l18, 48))));
$l21 = (F712::run($l5, $l4, (\is_int($v64 = $l18 + 52) ? $v64 : namespace\__add64($l18, 52))));
$l22 = (F712::run($l5, $l4, (\is_int($v64 = $l18 + 56) ? $v64 : namespace\__add64($l18, 56))));
if ((($l21 <= $l22))) { goto B273; }
$l6 = 1056571;
$l9 = 49;
goto B111;
B273:
$l6 = 1059821;
$l9 = 32;
$l23 = $l17;
if (((($l23 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B111; }
$l8 = 0;
if (((($l23 & 3) !== 0))) { goto B111; }
if (((($l4 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B111; }
if ((namespace\__ltu64(((\is_int($v64 = $l4 - $l23) ? $v64 : namespace\__sub64($l4, $l23))), $l21))) { goto B111; }
$l6 = 1052213;
$l9 = 47;
$l23 = ((\is_int($v64 = $l22 + 3) ? $v64 : namespace\__add64($l22, 3))) & 8589934588;
if (((($l2 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B111; }
$l18 = (\is_int($v64 = $l18 + 20) ? $v64 : namespace\__add64($l18, 20));
$l17 = $l16;
$l20 = (\is_int($v64 = $l20 + $l23) ? $v64 : namespace\__add64($l20, $l23));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { continue 1; }
goto B111;
}
B253:
if ((($l20 === $l15))) { goto B309; }
$l6 = 1056936;
$l7 = 0;
$l8 = 0;
$l9 = 27;
goto B111;
B309:
$l6 = 0;
$l17 = $l11 & 65535;
$l7 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = ($l7 << (1 & 31)) & 0xFFFFFFFF;
if (((($l16 & 65534) > $l17))) { goto B322; }
$l6 = (($l6 & 65535) + 1) & 0xFFFFFFFF;
if (((($l6 & 65535) !== $l6))) { goto B321; }
$l7 = $l16;
continue 1;
}
B322:
if (((($l7 & 65535) >= 4096))) { goto B335; }
$l16 = ($l7 << (4 & 31)) & 0xFFFFFFFF;
$l7 = (((($l11 << (4 & 31)) & 0xFFFFFFFF) & 65520) - ($l16 & 65520)) & 0xFFFFFFFF;
if (((($l7 & 65520) !== $l7))) { goto B338; }
namespace\f97(($l3 + 2000) & 0xFFFFFFFF, $l15);
F692::run(($l3 + 2000) & 0xFFFFFFFF, $l10);
F698::run(($l3 + 2000) & 0xFFFFFFFF, $l11);
F698::run(($l3 + 2000) & 0xFFFFFFFF, $l16);
F698::run(($l3 + 2000) & 0xFFFFFFFF, $l6);
F698::run(($l3 + 2000) & 0xFFFFFFFF, $l7);
$l18 = (\is_int($v64 = $l12 * 20) ? $v64 : namespace\__mul64($l12, 20));
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 !== $l9))) { goto B353; }
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l12))) { goto B362; }
$l8 = (\is_int($v64 = $l9 * 20) ? $v64 : namespace\__mul64($l9, 20));
$l6 = (F712::run($l5, $l4, (\is_int($v64 = $l8 + 48) ? $v64 : namespace\__add64($l8, 48))));
$l7 = (F712::run($l5, $l4, (\is_int($v64 = $l8 + 52) ? $v64 : namespace\__add64($l8, 52))));
$l10 = (F712::run($l5, $l4, (\is_int($v64 = $l8 + 56) ? $v64 : namespace\__add64($l8, 56))));
$l8 = $l7;
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l8 + $l6) ? $v64 : namespace\__add64($l8, $l6)))))) { goto B361; }
$l6 = ($l5 + $l6) & 0xFFFFFFFF;
if ((($l7 >= $l10))) { goto B360; }
$l18 = $l10;
F1251::run(($l3 + 1752) & 0xFFFFFFFF, $l6, $l8, $l18);
$l6 = (namespace\__loadI32($l3 + 1760));
if (((namespace\__loadI328U($l3 + 1752)))) { goto B383; }
$l8 = (namespace\__loadI64($l3 + 1776));
if ((((namespace\__loadI64($l3 + 1768)) === $l18))) { goto B382; }
if ((($l8 === 0))) { goto B392; }
namespace\f85($l6);
B392:
$l6 = 1056898;
$l7 = 0;
$l9 = 37;
$l8 = 0;
if ((((namespace\__loadI64($l3 + 2016)) === 0))) { goto B111; }
namespace\f85((namespace\__loadI6432U($l3 + 2000)));
goto B111;
B383:
$l8 = (namespace\__loadI64($l3 + 1776));
$l9 = (namespace\__loadI64($l3 + 1768));
$l7 = (namespace\__loadI32($l3 + 1764));
if ((((namespace\__loadI64($l3 + 2016)) === 0))) { goto B111; }
namespace\f85((namespace\__loadI6432U($l3 + 2000)));
goto B111;
B382:
namespace\f213(($l3 + 2000) & 0xFFFFFFFF, $l6, $l18);
if ((($l8 === 0))) { goto B359; }
namespace\f85($l6);
goto B359;
B362:
$l9 = (namespace\__loadI64($l3 + 2016));
$l4 = (namespace\__loadI64($l3 + 2008));
$l6 = (namespace\__loadI32($l3 + 2004));
$l7 = (namespace\__loadI32($l3 + 2000));
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B435; }
namespace\f85($l5);
B435:
namespace\__storeI64($l1 + 16, $l9);
namespace\__storeI64($l1 + 8, $l4);
namespace\__storeI32($l1 + 4, $l6);
namespace\__storeI32($l1, $l7);
goto B106;
B361:
namespace\f48(100968852, 491);
namespace\__trap();
B360:
namespace\f213(($l3 + 2000) & 0xFFFFFFFF, $l6, $l8);
B359:
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((namespace\__loadI328U($l3 + 2008)) & 3) === 0))) { continue 2; }
namespace\f99(($l3 + 2000) & 0xFFFFFFFF, 0);
continue 1;
}
break;
}
B353:
$l7 = (F712::run($l5, $l4, (\is_int($v64 = $l9 + 44) ? $v64 : namespace\__add64($l9, 44))));
$l6 = (F712::run($l5, $l4, (\is_int($v64 = $l9 + 56) ? $v64 : namespace\__add64($l9, 56))));
$l10 = (F712::run($l5, $l4, (\is_int($v64 = $l9 + 60) ? $v64 : namespace\__add64($l9, 60))));
F692::run(($l3 + 2000) & 0xFFFFFFFF, $l7);
F692::run(($l3 + 2000) & 0xFFFFFFFF, $l10);
F692::run(($l3 + 2000) & 0xFFFFFFFF, ($l19 & 0xFFFFFFFF));
F692::run(($l3 + 2000) & 0xFFFFFFFF, $l6);
$l8 = namespace\__add64($l19, (((\is_int($v64 = $l6 + 3) ? $v64 : namespace\__add64($l6, 3))) & 8589934588));
if (((($l8 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B474; }
$l9 = (\is_int($v64 = $l9 + 20) ? $v64 : namespace\__add64($l9, 20));
$l19 = $l8;
continue 1;
B474:
break;
}
namespace\f45(100968852, 452);
namespace\__trap();
B338:
namespace\f45(100968852, 380);
namespace\__trap();
B335:
namespace\f45(100968852, 376);
namespace\__trap();
B321:
namespace\f45(100968852, 369);
namespace\__trap();
B114:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B496; }
namespace\f85($l5);
B496:
namespace\__store24($l0 + 8, 0, 65, 1089662);
$l6 = 1;
goto B105;
B113:
$l6 = 1089837;
B112:
$l9 = 43;
B111:
namespace\__storeI64($l0 + 24, $l8);
namespace\__storeI64($l0 + 16, $l9);
namespace\__storeI32($l0 + 12, $l7);
namespace\__storeI32($l0 + 8, $l6);
$l6 = 1;
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B105; }
namespace\f85($l5);
goto B105;
B106:
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B524; }
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B527; }
namespace\f85((namespace\__loadI6432U($l1)));
B527:
namespace\__store24($l0 + 8, 0, 33, 1052179);
$l6 = 1;
goto B105;
B524:
$l17 = (namespace\__loadI32($l1));
if ((((11 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B543; }
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B546; }
namespace\f85($l17);
B546:
namespace\__store24($l0 + 8, 0, 18, 1050682);
$l6 = 1;
goto B105;
B543:
$l6 = (F712::run($l17, $l4, 0));
if ((($l6 === 65536))) { goto B559; }
if ((($l6 === 1953658213))) { goto B559; }
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B566; }
namespace\f85($l17);
B566:
namespace\__store24($l0 + 8, 0, 49, 1089787);
$l6 = 1;
goto B105;
B559:
$l6 = (namespace\f695($l17, $l4, 4));
$l18 = $l6 & 65535;
$l8 = $l18 << (4 & 63);
if ((!namespace\__ltu64($l4, ($l8 | 12)))) { goto B579; }
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B586; }
namespace\f85($l17);
B586:
namespace\__store24($l0 + 8, 0, 29, 1049881);
$l6 = 1;
goto B105;
B579:
$l7 = (int)(($l4 === 0));
$l2 = 0;
$l5 = 0;
$l9 = 0;
if (((($l6 & 65535) === 0))) { goto B603; }
namespace\f78(($l3 + 328) & 0xFFFFFFFF, 0, 0, 0, 16, $l18, 0, 2273162859);
$l5 = (namespace\__loadI32($l3 + 328));
$l9 = (namespace\__loadI64($l3 + 344));
B603:
$l24 = ($l0 + 8) & 0xFFFFFFFF;
$l25 = ($l3 + 560) & 0xFFFFFFFF;
$l26 = ($l3 + 536) & 0xFFFFFFFF;
$l27 = ($l3 + 512) & 0xFFFFFFFF;
$l22 = ($l3 + 680) & 0xFFFFFFFF;
$l28 = ($l3 + 1128) & 0xFFFFFFFF;
$l21 = ($l3 + 752) & 0xFFFFFFFF;
$l6 = ($l7) ? 1299392 : $l17;
namespace\__store24($l3 + 1704, $l9, 0, $l5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l2))) { goto B624; }
$l10 = (F712::run($l6, $l4, (\is_int($v64 = $l2 + 12) ? $v64 : namespace\__add64($l2, 12))));
$l9 = (\is_int($v64 = $l2 + 16) ? $v64 : namespace\__add64($l2, 16));
$l11 = (F712::run($l6, $l4, $l9));
$l7 = (F712::run($l6, $l4, (\is_int($v64 = $l2 + 20) ? $v64 : namespace\__add64($l2, 20))));
$l16 = (F712::run($l6, $l4, (\is_int($v64 = $l2 + 24) ? $v64 : namespace\__add64($l2, 24))));
if ((!namespace\__ltu64($l4, ((\is_int($v64 = $l16 + $l7) ? $v64 : namespace\__add64($l16, $l7)))))) { goto B636; }
if ((((namespace\__loadI64($l3 + 1720)) === 0))) { goto B641; }
namespace\f85((namespace\__loadI6432U($l3 + 1704)));
B641:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B648; }
namespace\f85($l17);
B648:
namespace\__store24($l0 + 8, 0, 41, 1057488);
$l6 = 1;
goto B105;
B636:
$l5 = (namespace\f74(($l3 + 1704) & 0xFFFFFFFF, 16, 2273162859));
namespace\__storeI32($l5 + 12, $l16);
namespace\__storeI32($l5 + 8, $l7);
namespace\__storeI32($l5 + 4, $l11);
namespace\__storeI32($l5, $l10);
$l2 = $l9;
continue 1;
}
B624:
$l10 = (namespace\__loadI32($l3 + 1704));
$l2 = (namespace\__loadI64($l3 + 1712));
$l5 = (($l2 === 0)) ? 1299392 : $l10;
F699::run(($l3 + 1752) & 0xFFFFFFFF, $l5, $l2, 1751474532);
if (((namespace\__loadI328U($l3 + 1752)))) { goto B685; }
$l7 = (namespace\__loadI32($l3 + 1772));
$l9 = (namespace\__loadI6432U($l3 + 1768));
F699::run(($l3 + 1752) & 0xFFFFFFFF, $l5, $l2, 1751672161);
if (((namespace\__loadI328U($l3 + 1752)))) { goto B684; }
$l11 = (namespace\__loadI32($l3 + 1772));
$l8 = (namespace\__loadI6432U($l3 + 1768));
F699::run(($l3 + 1752) & 0xFFFFFFFF, $l5, $l2, 1835104368);
if (((namespace\__loadI328U($l3 + 1752)))) { goto B683; }
$l16 = (namespace\__loadI32($l3 + 1772));
$l18 = (namespace\__loadI6432U($l3 + 1768));
F699::run(($l3 + 1752) & 0xFFFFFFFF, $l5, $l2, 1752003704);
if (((namespace\__loadI328U($l3 + 1752)))) { goto B682; }
$l29 = (namespace\__loadI32($l3 + 1772));
$l30 = (namespace\__loadI32($l3 + 1768));
F699::run(($l3 + 1752) & 0xFFFFFFFF, $l5, $l2, 1668112752);
if (((namespace\__loadI328U($l3 + 1752)))) { goto B681; }
$l31 = (namespace\__loadI32($l3 + 1772));
$l14 = (namespace\__loadI6432U($l3 + 1768));
F699::run(($l3 + 1752) & 0xFFFFFFFF, $l5, $l2, 1819239265);
if (((namespace\__loadI328U($l3 + 1752)))) { goto B680; }
$l32 = (namespace\__loadI32($l3 + 1772));
$l33 = (namespace\__loadI32($l3 + 1768));
F699::run(($l3 + 1752) & 0xFFFFFFFF, $l5, $l2, 1735162214);
if (((namespace\__loadI328U($l3 + 1752)))) { goto B679; }
if ((($l7 < 54))) { goto B678; }
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l9 + 54) ? $v64 : namespace\__add64($l9, 54)))))) { goto B678; }
$l34 = (namespace\__loadI32($l3 + 1772));
$l35 = (namespace\__loadI32($l3 + 1768));
$l36 = (namespace\f695($l17, $l4, (\is_int($v64 = $l9 + 18) ? $v64 : namespace\__add64($l9, 18))));
if (($l36 & 65535)) { goto B677; }
if ((((namespace\__loadI64($l3 + 1720)) === 0))) { goto B749; }
namespace\f85($l10);
B749:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B755; }
namespace\f85($l17);
B755:
namespace\__store24($l0 + 8, 0, 26, 1089130);
$l6 = 1;
goto B105;
B685:
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l3 + 1776)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l3 + 1768)));
namespace\__storeI64($l24, (namespace\__loadI64($l3 + 1760)));
if ((((namespace\__loadI64($l3 + 1720)) === 0))) { goto B774; }
namespace\f85($l10);
B774:
$l6 = 1;
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B105; }
namespace\f85($l17);
goto B105;
B684:
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l3 + 1776)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l3 + 1768)));
namespace\__storeI64($l24, (namespace\__loadI64($l3 + 1760)));
if ((((namespace\__loadI64($l3 + 1720)) === 0))) { goto B793; }
namespace\f85($l10);
B793:
$l6 = 1;
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B105; }
namespace\f85($l17);
goto B105;
B683:
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l3 + 1776)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l3 + 1768)));
namespace\__storeI64($l24, (namespace\__loadI64($l3 + 1760)));
if ((((namespace\__loadI64($l3 + 1720)) === 0))) { goto B812; }
namespace\f85($l10);
B812:
$l6 = 1;
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B105; }
namespace\f85($l17);
goto B105;
B682:
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l3 + 1776)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l3 + 1768)));
namespace\__storeI64($l24, (namespace\__loadI64($l3 + 1760)));
if ((((namespace\__loadI64($l3 + 1720)) === 0))) { goto B831; }
namespace\f85($l10);
B831:
$l6 = 1;
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B105; }
namespace\f85($l17);
goto B105;
B681:
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l3 + 1776)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l3 + 1768)));
namespace\__storeI64($l24, (namespace\__loadI64($l3 + 1760)));
if ((((namespace\__loadI64($l3 + 1720)) === 0))) { goto B850; }
namespace\f85($l10);
B850:
$l6 = 1;
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B105; }
namespace\f85($l17);
goto B105;
B680:
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l3 + 1776)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l3 + 1768)));
namespace\__storeI64($l24, (namespace\__loadI64($l3 + 1760)));
if ((((namespace\__loadI64($l3 + 1720)) === 0))) { goto B869; }
namespace\f85($l10);
B869:
$l6 = 1;
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B105; }
namespace\f85($l17);
goto B105;
B679:
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l3 + 1776)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l3 + 1768)));
namespace\__storeI64($l24, (namespace\__loadI64($l3 + 1760)));
if ((((namespace\__loadI64($l3 + 1720)) === 0))) { goto B888; }
namespace\f85($l10);
B888:
$l6 = 1;
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B105; }
namespace\f85($l17);
goto B105;
B678:
if ((((namespace\__loadI64($l3 + 1720)) === 0))) { goto B901; }
namespace\f85($l10);
B901:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B907; }
namespace\f85($l17);
B907:
namespace\__store24($l0 + 8, 0, 26, 1058974);
$l6 = 1;
goto B105;
B677:
$l37 = (F694::run($l17, $l4, (\is_int($v64 = $l9 + 36) ? $v64 : namespace\__add64($l9, 36))));
$l38 = (F694::run($l17, $l4, (\is_int($v64 = $l9 + 38) ? $v64 : namespace\__add64($l9, 38))));
$l39 = (F694::run($l17, $l4, (\is_int($v64 = $l9 + 40) ? $v64 : namespace\__add64($l9, 40))));
$l40 = (F694::run($l17, $l4, (\is_int($v64 = $l9 + 42) ? $v64 : namespace\__add64($l9, 42))));
$l7 = (namespace\f695($l17, $l4, (\is_int($v64 = $l9 + 44) ? $v64 : namespace\__add64($l9, 44))));
$l41 = (F694::run($l17, $l4, (\is_int($v64 = $l9 + 50) ? $v64 : namespace\__add64($l9, 50))));
if (((($l41 & 65535) < 2))) { goto B930; }
if ((((namespace\__loadI64($l3 + 1720)) === 0))) { goto B935; }
namespace\f85($l10);
B935:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B941; }
namespace\f85($l17);
B941:
namespace\__store24($l0 + 8, 0, 28, 1052384);
$l6 = 1;
goto B105;
B930:
if ((($l11 < 36))) { goto B956; }
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l8 + 36) ? $v64 : namespace\__add64($l8, 36)))))) { goto B956; }
$l42 = (F694::run($l17, $l4, (\is_int($v64 = $l8 + 4) ? $v64 : namespace\__add64($l8, 4))));
$l43 = (F694::run($l17, $l4, (\is_int($v64 = $l8 + 6) ? $v64 : namespace\__add64($l8, 6))));
$l44 = (F694::run($l17, $l4, (\is_int($v64 = $l8 + 8) ? $v64 : namespace\__add64($l8, 8))));
$l45 = (namespace\f695($l17, $l4, (\is_int($v64 = $l8 + 34) ? $v64 : namespace\__add64($l8, 34))));
if ((($l16 < 6))) { goto B955; }
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l18 + 6) ? $v64 : namespace\__add64($l18, 6)))))) { goto B955; }
$l46 = (namespace\f695($l17, $l4, (\is_int($v64 = $l18 + 4) ? $v64 : namespace\__add64($l18, 4))));
if (($l46 & 65535)) { goto B954; }
if ((((namespace\__loadI64($l3 + 1720)) === 0))) { goto B977; }
namespace\f85($l10);
B977:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B983; }
namespace\f85($l17);
B983:
namespace\__store24($l0 + 8, 0, 16, 1053136);
$l6 = 1;
goto B105;
B956:
if ((((namespace\__loadI64($l3 + 1720)) === 0))) { goto B996; }
namespace\f85($l10);
B996:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B1002; }
namespace\f85($l17);
B1002:
namespace\__store24($l0 + 8, 0, 26, 1059001);
$l6 = 1;
goto B105;
B955:
if ((((namespace\__loadI64($l3 + 1720)) === 0))) { goto B1015; }
namespace\f85($l10);
B1015:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B1021; }
namespace\f85($l17);
B1021:
namespace\__store24($l0 + 8, 0, 26, 1058947);
$l6 = 1;
goto B105;
B954:
F704::run(($l3 + 1684) & 0xFFFFFFFF, $l5, $l2, 1330851634);
$l11 = $l7 & 1;
$l47 = ($l11) ? 130 : 80;
$l48 = ($l11) ? 700 : 400;
$l49 = $l7 & 2;
$l7 = namespace\__s16_32($l42 & 65535);
$l50 = namespace\__divs32($l7, 2);
$l51 = namespace\__divs32(((($l7 * 7) & 0xFFFFFFFF)), 10);
if ((((namespace\__loadI328U($l3 + 1684)) !== 1))) { goto B1042; }
$l7 = (namespace\__loadI32($l3 + 1700));
if ((($l7 < 78))) { goto B1042; }
$l9 = (namespace\__loadI6432U($l3 + 1696));
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l9 + $l7) ? $v64 : namespace\__add64($l9, $l7)))))) { goto B1042; }
$l52 = (namespace\f695($l17, $l4, $l9));
$l11 = (namespace\f695($l17, $l4, (\is_int($v64 = $l9 + 4) ? $v64 : namespace\__add64($l9, 4))));
$l11 = ((((($l11 + 4294967196) & 0xFFFFFFFF) & 65535) < 901)) ? $l11 : $l48;
$l16 = $l11 & 65535;
$l53 = (namespace\f695($l17, $l4, (\is_int($v64 = $l9 + 62) ? $v64 : namespace\__add64($l9, 62))));
$l48 = (($l53 & 32) >> (5 & 31)) ? ((($l16 < 600)) ? 700 : $l11) : $l11;
$l47 = (($l16 > 599)) ? 135 : $l47;
$l49 = ($l53 & 1) | $l49;
if ((($l7 < 90))) { goto B1042; }
if (((($l52 & 65535) < 2))) { goto B1042; }
$l7 = (F694::run($l17, $l4, (\is_int($v64 = $l9 + 86) ? $v64 : namespace\__add64($l9, 86))));
$l50 = ((namespace\__s32((namespace\__s16_32($l7 & 65535))) > namespace\__s32(0))) ? $l7 : $l50;
$l7 = (F694::run($l17, $l4, (\is_int($v64 = $l9 + 88) ? $v64 : namespace\__add64($l9, 88))));
$l51 = ((namespace\__s32((namespace\__s16_32($l7 & 65535))) > namespace\__s32(0))) ? $l7 : $l51;
B1042:
F704::run(($l3 + 1664) & 0xFFFFFFFF, $l5, $l2, 1886352244);
$l7 = $l36 & 65535;
$l54 = namespace\__divu(((($l7 * 6) & 0xFFFFFFFF)), 100);
$l55 = (0 - (namespace\__divu($l7, 10))) & 0xFFFFFFFF;
$l56 = 0.0;
$l57 = 32;
if ((((namespace\__loadI328U($l3 + 1664)) !== 1))) { goto B1082; }
if ((((namespace\__loadI32($l3 + 1680)) < 16))) { goto B1082; }
$l9 = (namespace\__loadI6432U($l3 + 1676));
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l9 + 16) ? $v64 : namespace\__add64($l9, 16)))))) { goto B1082; }
$l7 = (F712::run($l17, $l4, (\is_int($v64 = $l9 + 4) ? $v64 : namespace\__add64($l9, 4))));
$l11 = (F694::run($l17, $l4, (\is_int($v64 = $l9 + 8) ? $v64 : namespace\__add64($l9, 8))));
$l55 = ($l11 & 65535) ? $l11 : $l55;
$l11 = (F694::run($l17, $l4, (\is_int($v64 = $l9 + 10) ? $v64 : namespace\__add64($l9, 10))));
$l54 = ((namespace\__s32((namespace\__s16_32($l11 & 65535))) > namespace\__s32(0))) ? $l11 : $l54;
$l57 = ((F712::run($l17, $l4, (\is_int($v64 = $l9 + 12) ? $v64 : namespace\__add64($l9, 12))))) ? 33 : 32;
$l56 = ((float)($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7)) * (1.52587890625E-5);
B1082:
namespace\__storeI64($l3 + 1644, 0);
namespace\__storeI32($l3 + 1640, 1098060);
namespace\__storeI64($l3 + 1652, 0);
namespace\__storeI32($l3 + 1660, 0);
namespace\__storeI64($l3 + 1620, 0);
namespace\__storeI32($l3 + 1616, 1098060);
namespace\__storeI64($l3 + 1628, 0);
namespace\__storeI32($l3 + 1636, 0);
F704::run(($l3 + 1596) & 0xFFFFFFFF, $l5, $l2, 1851878757);
if ((((namespace\__loadI328U($l3 + 1596)) !== 1))) { goto B1114; }
$l58 = (($l3 + 1616) & 0xFFFFFFFF) | 4;
$l59 = (($l3 + 1640) & 0xFFFFFFFF) | 4;
$l8 = (namespace\__loadI6432U($l3 + 1612));
if (((($l8 ^ \PHP_INT_MIN) < (6 ^ \PHP_INT_MIN)))) { goto B1121; }
$l11 = (namespace\__loadI32($l3 + 1608));
$l9 = $l11;
$l12 = (\is_int($v64 = $l8 + $l9) ? $v64 : namespace\__add64($l8, $l9));
if (((($l4 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B1121; }
$l16 = (namespace\f695($l17, $l4, (\is_int($v64 = $l9 + 2) ? $v64 : namespace\__add64($l9, 2))));
$l7 = (namespace\f695($l17, $l4, (\is_int($v64 = $l9 + 4) ? $v64 : namespace\__add64($l9, 4))));
namespace\__storeI64($l3 + 1756, 0);
namespace\__storeI32($l3 + 1752, 1098060);
namespace\__storeI64($l3 + 1764, 0);
namespace\__storeI32($l3 + 1772, 0);
namespace\__storeI64($l3 + 2004, 0);
namespace\__storeI32($l3 + 2000, 1098060);
namespace\__storeI64($l3 + 2012, 0);
namespace\__storeI32($l3 + 2020, 0);
$l23 = (\is_int($v64 = $l9 + 6) ? $v64 : namespace\__add64($l9, 6));
$l13 = $l16 & 65535;
$l60 = ($l17 + (($l11 + ($l7 & 65535)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l19 = namespace\__add64(($l7 & 65535), $l9);
$l61 = (($l3 + 1952) & 0xFFFFFFFF) | 4;
$l62 = (($l3 + 2000) & 0xFFFFFFFF) | 4;
$l63 = (($l3 + 1752) & 0xFFFFFFFF) | 4;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l13))) { goto B1152; }
$l9 = namespace\__add64($l23, ((\is_int($v64 = $l8 * 12) ? $v64 : namespace\__mul64($l8, 12))));
if ((namespace\__ltu64($l12, ((\is_int($v64 = $l9 + 12) ? $v64 : namespace\__add64($l9, 12)))))) { goto B1152; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l16 = (namespace\f695($l17, $l4, $l9));
$l53 = (namespace\f695($l17, $l4, (\is_int($v64 = $l9 + 2) ? $v64 : namespace\__add64($l9, 2))));
$l11 = (namespace\f695($l17, $l4, (\is_int($v64 = $l9 + 6) ? $v64 : namespace\__add64($l9, 6))));
$l7 = (namespace\f695($l17, $l4, (\is_int($v64 = $l9 + 8) ? $v64 : namespace\__add64($l9, 8))));
$l52 = (namespace\f695($l17, $l4, (\is_int($v64 = $l9 + 10) ? $v64 : namespace\__add64($l9, 10))));
$l18 = namespace\__add64($l19, ($l52 & 65535));
$l9 = $l7 & 65535;
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l18 + $l9) ? $v64 : namespace\__add64($l18, $l9)))))) { continue 1; }
$l64 = $l11 & 65535;
$l65 = (int)(($l64 === 6));
if (($l65)) { goto B1175; }
if ((($l64 !== 1))) { continue 1; }
B1175:
$l7 = $l16 & 65535;
$l16 = (int)(($l7 === 3));
if (($l16)) { goto B1187; }
if (($l7)) { goto B1186; }
F1116::run(($l3 + 280) & 0xFFFFFFFF, $l17, $l4, $l18, $l9);
namespace\__storeI32($l3 + 1956, 0);
$l9 = (namespace\__loadI64($l3 + 296));
namespace\__storeI64($l3 + 1968, $l9);
$l18 = (namespace\__loadI64($l3 + 288));
namespace\__storeI64($l3 + 1960, $l18);
namespace\__storeI32($l3 + 1952, (namespace\__loadI32($l3 + 280)));
goto B1183;
B1187:
$l7 = $l53 & 65535;
if ((($l7 === 10))) { goto B1206; }
if ((($l7 !== 1))) { goto B1185; }
B1206:
F1116::run(($l3 + 256) & 0xFFFFFFFF, $l17, $l4, $l18, $l9);
namespace\__storeI32($l3 + 1956, 0);
$l9 = (namespace\__loadI64($l3 + 272));
namespace\__storeI64($l3 + 1968, $l9);
$l18 = (namespace\__loadI64($l3 + 264));
namespace\__storeI64($l3 + 1960, $l18);
namespace\__storeI32($l3 + 1952, (namespace\__loadI32($l3 + 256)));
goto B1183;
B1186:
if ((($l7 !== 1))) { goto B1185; }
if (((($l53 & 65535) === 0))) { goto B1184; }
B1185:
namespace\__storeI64($l61, 0);
namespace\__storeI64($l61 + 8, 0);
namespace\__storeI32($l61 + 16, 0);
namespace\__storeI32($l3 + 1952, 1098060);
continue 1;
B1184:
namespace\f97(($l3 + 1728) & 0xFFFFFFFF, $l9);
$l7 = ($l60 + ($l52 & 65535)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B1238; }
$l11 = (namespace\__loadI328U($l7));
if (((((($l11 + 4294967264) & 0xFFFFFFFF) & 255) > 94))) { goto B1243; }
namespace\f99(($l3 + 1728) & 0xFFFFFFFF, $l11);
B1243:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
B1238:
F709::run(($l3 + 304) & 0xFFFFFFFF, ($l3 + 1728) & 0xFFFFFFFF);
namespace\__storeI32($l3 + 1956, 0);
$l9 = (namespace\__loadI64($l3 + 320));
namespace\__storeI64($l3 + 1968, $l9);
$l18 = (namespace\__loadI64($l3 + 312));
namespace\__storeI64($l3 + 1960, $l18);
namespace\__storeI32($l3 + 1952, (namespace\__loadI32($l3 + 304)));
B1183:
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l18) === 0))) { goto B1269; }
if ((($l64 === 1))) { goto B1268; }
if ((($l65 === 0))) { goto B1267; }
$l18 = (namespace\__loadI64($l3 + 2016));
if (($l16)) { goto B1278; }
$t317 = namespace\__loadI64($l3 + 2008);
if (((((int)((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t317) === 0))) === 0))) { goto B1266; }
B1278:
if ((($l18 < 1))) { goto B1285; }
namespace\f64(($l3 + 2000) & 0xFFFFFFFF);
B1285:
namespace\__storeI64($l3 + 2016, (namespace\__loadI64($l3 + 1968)));
namespace\__storeI64($l3 + 2008, (namespace\__loadI64($l3 + 1960)));
namespace\__storeI64($l3 + 2000, (namespace\__loadI64($l3 + 1952)));
continue 1;
B1269:
if ((($l9 < 1))) { continue 1; }
namespace\f64(($l3 + 1952) & 0xFFFFFFFF);
continue 1;
B1268:
$l18 = (namespace\__loadI64($l3 + 1768));
if (($l16)) { goto B1305; }
$t326 = namespace\__loadI64($l3 + 1760);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t326) !== 0))) { goto B1267; }
B1305:
if ((($l18 < 1))) { goto B1312; }
namespace\f64(($l3 + 1752) & 0xFFFFFFFF);
B1312:
namespace\__storeI64($l3 + 1768, (namespace\__loadI64($l3 + 1968)));
namespace\__storeI64($l3 + 1760, (namespace\__loadI64($l3 + 1960)));
namespace\__storeI64($l3 + 1752, (namespace\__loadI64($l3 + 1952)));
continue 1;
B1267:
if ((($l9 < 1))) { continue 1; }
namespace\f64(($l3 + 1952) & 0xFFFFFFFF);
continue 1;
B1266:
if ((($l9 < 1))) { continue 1; }
namespace\f64(($l3 + 1952) & 0xFFFFFFFF);
continue 1;
}
B1152:
namespace\__storeI64($l3 + 1576, (namespace\__loadI64($l63)));
namespace\__storeI64($l3 + 1584, (namespace\__loadI64($l63 + 8)));
namespace\__storeI32($l3 + 1592, (namespace\__loadI32($l63 + 16)));
namespace\__storeI64($l3 + 1552, (namespace\__loadI64($l62)));
namespace\__storeI64($l3 + 1560, (namespace\__loadI64($l62 + 8)));
namespace\__storeI32($l3 + 1568, (namespace\__loadI32($l62 + 16)));
$l7 = (namespace\__loadI32($l3 + 2000));
$l11 = (namespace\__loadI32($l3 + 1752));
goto B1120;
B1121:
namespace\__storeI32($l3 + 1592, 0);
namespace\__storeI64($l3 + 1584, 0);
namespace\__storeI64($l3 + 1576, 0);
namespace\__storeI64($l3 + 1552, 0);
namespace\__storeI64($l3 + 1560, 0);
namespace\__storeI32($l3 + 1568, 0);
$l7 = 1098060;
$l11 = 1098060;
B1120:
namespace\__storeI64($l59, (namespace\__loadI64($l3 + 1576)));
namespace\__storeI64($l59 + 8, (namespace\__loadI64($l3 + 1584)));
namespace\__storeI32($l59 + 16, (namespace\__loadI32($l3 + 1592)));
namespace\__storeI64($l58, (namespace\__loadI64($l3 + 1552)));
namespace\__storeI64($l58 + 8, (namespace\__loadI64($l3 + 1560)));
namespace\__storeI32($l58 + 16, (namespace\__loadI32($l3 + 1568)));
namespace\__storeI32($l3 + 1640, $l11);
namespace\__storeI64($l3 + 1576, 0);
namespace\__storeI64($l3 + 1584, 0);
namespace\__storeI32($l3 + 1592, 0);
namespace\__storeI32($l3 + 1616, $l7);
namespace\__storeI64($l3 + 1552, 0);
namespace\__storeI32($l3 + 1568, 0);
namespace\__storeI64($l3 + 1560, 0);
B1114:
$l23 = $l46 & 65535;
$l9 = ((\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1))) << ((($l41 & 65535) ? 2 : 1) & 63);
if (((($l32 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B1384; }
$l12 = $l33;
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l9 + $l12) ? $v64 : namespace\__add64($l9, $l12)))))) { goto B1384; }
$l66 = $l45 & 65535;
$l67 = $l30;
$l13 = namespace\__add64(($l23 << (1 & 63)), 2);
$l7 = 0;
$l9 = 0;
$l53 = $l41 & 65535;
$l8 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = $l7;
if ((($l13 === $l9))) { goto B1399; }
if (($l53)) { goto B1406; }
$l7 = (((namespace\f695($l6, $l4, (\is_int($v64 = $l12 + $l9) ? $v64 : namespace\__add64($l12, $l9)))) & 65535) << (1 & 31)) & 0xFFFFFFFF;
goto B1405;
B1406:
$l7 = (F712::run($l6, $l4, $l8));
B1405:
if ((($l7 > $l34))) { goto B1416; }
$l8 = (\is_int($v64 = $l8 + 4) ? $v64 : namespace\__add64($l8, 4));
$l11 = (int)(($l9 === 0));
$l18 = (\is_int($v64 = $l9 + 2) ? $v64 : namespace\__add64($l9, 2));
$l9 = $l18;
if (($l11)) { continue 1; }
$l9 = $l18;
if ((($l7 >= $l16))) { continue 1; }
B1416:
break;
}
if ((((namespace\__loadI64($l3 + 1632)) < 1))) { goto B1431; }
namespace\f64(($l3 + 1616) & 0xFFFFFFFF);
B1431:
if ((((namespace\__loadI64($l3 + 1656)) < 1))) { goto B1437; }
namespace\f64(($l3 + 1640) & 0xFFFFFFFF);
B1437:
if ((((namespace\__loadI64($l3 + 1720)) === 0))) { goto B1443; }
namespace\f85($l10);
B1443:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B1449; }
namespace\f85($l17);
B1449:
namespace\__store24($l0 + 8, 0, 48, 1052016);
$l6 = 1;
goto B105;
B1399:
namespace\__zero24($l3 + 1528);
namespace\__storeI64($l3 + 1504, 0);
namespace\__storeI64($l3 + 1512, 0);
namespace\__storeI64($l3 + 1520, 0);
namespace\__storeI64($l3 + 1480, 0);
namespace\__storeI64($l3 + 1488, 0);
namespace\__storeI64($l3 + 1496, 0);
if ((($l31 < 4))) { goto B1476; }
if (((($l4 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1476; }
$l19 = $l31;
if ((namespace\__ltu64(((\is_int($v64 = $l4 - $l14) ? $v64 : namespace\__sub64($l4, $l14))), $l19))) { goto B1476; }
$l68 = (\is_int($v64 = $l14 + 6) ? $v64 : namespace\__add64($l14, 6));
$l12 = (\is_int($v64 = $l19 + $l14) ? $v64 : namespace\__add64($l19, $l14));
$l20 = (namespace\f695($l6, $l4, (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2)))) & 65535;
$l16 = 0;
$l69 = 0;
$l8 = 0;
$l17 = 0;
$l70 = 0;
$l71 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = namespace\__add64($l68, ($l8 << (3 & 63)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l8))) { goto B1497; }
if ((namespace\__ltu64($l12, ((\is_int($v64 = $l9 + 6) ? $v64 : namespace\__add64($l9, 6)))))) { goto B1497; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l10 = (namespace\f695($l6, $l4, (\is_int($v64 = $l9 + -2) ? $v64 : namespace\__add64($l9, -2))));
$l11 = (namespace\f695($l6, $l4, $l9));
$l7 = (F712::run($l6, $l4, (\is_int($v64 = $l9 + 2) ? $v64 : namespace\__add64($l9, 2))));
$l15 = $l7;
$l18 = (\is_int($v64 = $l19 - $l15) ? $v64 : namespace\__sub64($l19, $l15));
$l13 = (\is_int($v64 = $l9 + 8) ? $v64 : namespace\__add64($l9, 8));
$l9 = $l13;
if ((($l7 > $l31))) { continue 1; }
$l9 = $l13;
if (((($l18 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
$l9 = (\is_int($v64 = $l15 + $l14) ? $v64 : namespace\__add64($l15, $l14));
$l7 = (namespace\f695($l6, $l4, $l9)) & 65535;
if ((($l7 === 4))) { goto B1523; }
if ((($l7 !== 12))) { goto B1522; }
$l7 = $l11 & 65535;
$l10 = $l10 & 65535;
$l11 = ($l10) ? 1 : ((($l7 === 4)) ? 2 : 1);
$l7 = (($l10 === 3)) ? ((($l7 === 10)) ? 3 : $l11) : $l11;
$t379 = $l7;
$l7 = (int)(($l7 > $l16));
$l16 = ($l7) ? $t379 : $l16;
$l69 = ($l7) ? $l9 : $l69;
continue 1;
B1523:
$l7 = $l11 & 65535;
$l10 = $l10 & 65535;
$l11 = ($l10) ? 1 : ((($l7 === 3)) ? 2 : 1);
$l7 = (($l10 === 3)) ? ((($l7 === 1)) ? 3 : $l11) : $l11;
$t380 = $l7;
$l7 = (int)(($l7 > $l17));
$l17 = ($l7) ? $t380 : $l17;
$l71 = ($l7) ? $l9 : $l71;
continue 1;
B1522:
$l70 = ($l7) ? $l70 : ((($l70 === 0)) ? $l9 : $l70);
continue 1;
B1497:
break;
}
if ((($l69 === 0))) { goto B1556; }
$l9 = (\is_int($v64 = $l69 + 16) ? $v64 : namespace\__add64($l69, 16));
if (((($l12 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B1556; }
$l7 = (F712::run($l6, $l4, (\is_int($v64 = $l69 + 4) ? $v64 : namespace\__add64($l69, 4))));
$l10 = (F712::run($l6, $l4, (\is_int($v64 = $l69 + 12) ? $v64 : namespace\__add64($l69, 12))));
$l8 = $l7;
$l14 = (($l7 < 16)) ? $l12 : ((namespace\__ltu64(((\is_int($v64 = $l12 - $l69) ? $v64 : namespace\__sub64($l12, $l69))), $l8)) ? $l12 : ((\is_int($v64 = $l69 + $l8) ? $v64 : namespace\__add64($l69, $l8))));
$l9 = (\is_int($v64 = $l14 - $l9) ? $v64 : namespace\__sub64($l14, $l9));
if (((($l14 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B1474; }
$l9 = namespace\__divu64($l9, 12);
$l8 = $l10;
$l13 = ((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l9 : $l8;
$l19 = (\is_int($v64 = $l69 + 16) ? $v64 : namespace\__add64($l69, 16));
$l16 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = namespace\__add64($l19, ((\is_int($v64 = $l8 * 12) ? $v64 : namespace\__mul64($l8, 12))));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l8))) { goto B1556; }
$l18 = (\is_int($v64 = $l9 + 12) ? $v64 : namespace\__add64($l9, 12));
if (((($l14 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B1556; }
$l10 = (F712::run($l6, $l4, $l9));
$l7 = (F712::run($l6, $l4, (\is_int($v64 = $l9 + 4) ? $v64 : namespace\__add64($l9, 4))));
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l11 = (F712::run($l6, $l4, (\is_int($v64 = $l9 + 8) ? $v64 : namespace\__add64($l9, 8))));
$l9 = $l18;
if ((($l10 > $l7))) { continue 1; }
break;
}
if ((((namespace\__loadI64($l3 + 1512)) === 0))) { goto B1599; }
if ((($l10 <= $l16))) { goto B1556; }
B1599:
$l16 = (namespace\f74(($l3 + 1504) & 0xFFFFFFFF, 12, 2144288249));
namespace\__storeI32($l16 + 8, $l11);
namespace\__storeI32($l16 + 4, $l7);
namespace\__storeI32($l16, $l10);
$l16 = $l7;
continue 1;
}
B1556:
$l64 = 0;
if ((($l71 === 0))) { goto B1616; }
$l14 = (\is_int($v64 = $l71 + 14) ? $v64 : namespace\__add64($l71, 14));
if (((($l12 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1616; }
$l7 = (namespace\f695($l6, $l4, (\is_int($v64 = $l71 + 2) ? $v64 : namespace\__add64($l71, 2))));
$l10 = (namespace\f695($l6, $l4, (\is_int($v64 = $l71 + 6) ? $v64 : namespace\__add64($l71, 6))));
if (((($l10 & 65535) < 2))) { goto B1616; }
$l9 = $l10;
if (((($l9 & 1) & 0xFFFFFFFF))) { goto B1616; }
$l8 = $l7 & 65535;
$l20 = ((($l7 & 65535) < 14)) ? $l12 : ((namespace\__ltu64(((\is_int($v64 = $l12 - $l71) ? $v64 : namespace\__sub64($l12, $l71))), $l8)) ? $l12 : ((\is_int($v64 = $l71 + $l8) ? $v64 : namespace\__add64($l71, $l8))));
$l8 = (\is_int($v64 = $l20 - $l71) ? $v64 : namespace\__sub64($l20, $l71));
if (((($l20 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1473; }
$l9 = $l9 & 65535;
if ((namespace\__ltu64($l8, (namespace\__add64(($l9 << (2 & 63)), 16))))) { goto B1616; }
$l13 = (($l9 >> 1) & 9223372036854775807);
$l19 = namespace\__add64(((\is_int($v64 = $l71 + $l9) ? $v64 : namespace\__add64($l71, $l9))), 16);
$l15 = (\is_int($v64 = $l19 + $l9) ? $v64 : namespace\__add64($l19, $l9));
$l69 = (\is_int($v64 = $l15 + $l9) ? $v64 : namespace\__add64($l15, $l9));
$l16 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = $l8 << (1 & 63);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l18;
if ((($l13 === $l8))) { goto B1648; }
$l7 = (namespace\f695($l6, $l4, (\is_int($v64 = $l14 + $l9) ? $v64 : namespace\__add64($l14, $l9))));
$l18 = (\is_int($v64 = $l9 + 2) ? $v64 : namespace\__add64($l9, 2));
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l10 = (namespace\f695($l6, $l4, (\is_int($v64 = $l19 + $l9) ? $v64 : namespace\__add64($l19, $l9))));
$l11 = $l7 & 65535;
if (((($l10 & 65535) > $l11))) { continue 1; }
break;
}
if ((((namespace\__loadI64($l3 + 1536)) === 0))) { goto B1665; }
if ((($l11 <= ($l16 & 65535)))) { goto B1648; }
B1665:
$l16 = (F694::run($l6, $l4, (\is_int($v64 = $l9 + $l15) ? $v64 : namespace\__add64($l9, $l15))));
$l9 = (\is_int($v64 = $l69 + $l9) ? $v64 : namespace\__add64($l69, $l9));
$l17 = (namespace\f695($l6, $l4, $l9));
$l11 = (namespace\f74(($l3 + 1528) & 0xFFFFFFFF, 12, 2144288249));
namespace\__storeI3216($l11 + 10, $l17);
namespace\__storeI3216($l11 + 8, $l16);
namespace\__storeI3216($l11 + 6, $l7);
namespace\__storeI3216($l11 + 4, $l10);
namespace\__storeI6432($l11, $l9);
$l16 = $l7;
continue 1;
B1648:
break;
}
$l64 = ($l20 & 0xFFFFFFFF);
B1616:
if ((($l70 === 0))) { goto B1475; }
if ((namespace\__ltu64($l12, ((\is_int($v64 = $l70 + 262) ? $v64 : namespace\__add64($l70, 262)))))) { goto B1475; }
$l7 = ((($l6 + (($l70 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 6) & 0xFFFFFFFF;
$l9 = 256;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B1475; }
$l10 = (namespace\__loadI328U($l7));
namespace\__storeI328((namespace\f74(($l3 + 1480) & 0xFFFFFFFF, 1, 2144288249)), $l10);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
B1476:
namespace\__store24($l0 + 8, 0, 24, 1058895);
if ((((namespace\__loadI64($l3 + 1632)) < 1))) { goto B1714; }
namespace\f64(($l3 + 1616) & 0xFFFFFFFF);
B1714:
if ((((namespace\__loadI64($l3 + 1656)) < 1))) { goto B1720; }
namespace\f64(($l3 + 1640) & 0xFFFFFFFF);
B1720:
if ((((namespace\__loadI64($l3 + 1720)) === 0))) { goto B1726; }
namespace\f85($l10);
B1726:
$l6 = 1;
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B105; }
namespace\f85($l17);
goto B105;
B1475:
F704::run(($l3 + 1460) & 0xFFFFFFFF, $l5, $l2, 1801810542);
if ((((namespace\__loadI328U($l3 + 1460)) === 1))) { goto B1472; }
namespace\__zero24($l3 + 1432);
goto B1471;
B1474:
namespace\f45(1072144124, 239);
namespace\__trap();
B1473:
namespace\f45(1072144124, 369);
namespace\__trap();
B1472:
$l9 = (namespace\__loadI6432U($l3 + 1476));
$l8 = (namespace\__loadI6432U($l3 + 1472));
namespace\__zero24($l3 + 1752);
if (((($l9 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B1761; }
$l14 = (\is_int($v64 = $l9 + $l8) ? $v64 : namespace\__add64($l9, $l8));
if (((($l4 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1761; }
if (((((namespace\f695($l6, $l4, $l8)) & 65535) === 0))) { goto B1767; }
namespace\__zero24($l3 + 1432);
goto B1471;
B1767:
$l18 = (\is_int($v64 = $l8 + 4) ? $v64 : namespace\__add64($l8, 4));
$l12 = (namespace\f695($l6, $l4, (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2)))) & 65535;
$l9 = 0;
$l8 = 0;
$l70 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = ((int)(((63 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) | ((int)(((65535 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN))));
$l20 = (\is_int($v64 = 65536 - $l70) ? $v64 : namespace\__sub64(65536, $l70));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l18;
if ((($l12 === $l8))) { goto B1786; }
$l13 = (\is_int($v64 = $l9 + 6) ? $v64 : namespace\__add64($l9, 6));
if (($l11 | ((int)((($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))))) { goto B1786; }
$l7 = (namespace\f695($l6, $l4, (\is_int($v64 = $l9 + 2) ? $v64 : namespace\__add64($l9, 2))));
$l10 = $l7 & 65535;
if ((($l10 < 6))) { goto B1786; }
$l18 = namespace\__add64($l9, ($l7 & 65535));
$l7 = (namespace\f695($l6, $l4, (\is_int($v64 = $l9 + 4) ? $v64 : namespace\__add64($l9, 4))));
if ((($l10 < 14))) { goto B1804; }
if (((($l7 & 65285) !== 1))) { goto B1804; }
$l19 = (\is_int($v64 = $l9 + 14) ? $v64 : namespace\__add64($l9, 14));
if (((($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B1804; }
$l15 = namespace\__divu64((namespace\__sub64((((($l18 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l18 : $l14), $l19)), 6);
$l69 = namespace\__divu64(((\is_int($v64 = $l4 - $l19) ? $v64 : namespace\__sub64($l4, $l19))), 6);
$l15 = ((($l15 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN))) ? $l15 : $l69;
$l15 = ((($l15 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l15 : $l20;
$l13 = (namespace\f695($l6, $l4, $l13)) & 65535;
$l15 = ((($l15 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l15 : $l13;
if ((($l15 !== 0))) { goto B1803; }
B1804:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
B1803:
break;
}
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l13 = (\is_int($v64 = $l9 + 16) ? $v64 : namespace\__add64($l9, 16));
$l7 = 0;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = $l7;
if ((($l15 !== $l9))) { goto B1835; }
$l9 = $l15;
goto B1831;
B1835:
$t447 = namespace\f695($l6, $l4, (\is_int($v64 = $l13 + -2) ? $v64 : namespace\__add64($l13, -2)));
$t448 = namespace\f695($l6, $l4, $l13);
$l7 = (($t447 << (16 & 31)) & 0xFFFFFFFF) | ($t448 & 65535);
$l13 = (\is_int($v64 = $l13 + 6) ? $v64 : namespace\__add64($l13, 6));
$l10 = (int)(($l9 === 0));
$l20 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l9 = $l20;
if (($l10)) { continue 1; }
$l9 = $l20;
if ((($l7 >= $l11))) { continue 1; }
break;
}
$l9 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
B1831:
$l7 = (namespace\f74(($l3 + 1752) & 0xFFFFFFFF, 8, 1551604579));
namespace\__storeI328($l7 + 6, (int)(!(($l9 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))));
namespace\__storeI6416($l7 + 4, $l15);
namespace\__storeI6432($l7, $l19);
$l70 = (\is_int($v64 = $l15 + $l70) ? $v64 : namespace\__add64($l15, $l70));
$l9 = (namespace\__loadI64($l3 + 1760));
continue 1;
B1786:
break;
}
namespace\__storeI64($l3 + 1448, (namespace\__loadI64($l3 + 1768)));
namespace\__storeI64($l3 + 1440, (namespace\__loadI64($l3 + 1760)));
namespace\__storeI64($l3 + 1432, (namespace\__loadI64($l3 + 1752)));
goto B1471;
B1761:
namespace\__zero24($l3 + 1432);
B1471:
F704::run(($l3 + 1412) & 0xFFFFFFFF, $l5, $l2, 1196445523);
if ((((namespace\__loadI328U($l3 + 1412)) !== 1))) { goto B1885; }
$l58 = (namespace\__loadI32($l3 + 1428));
$l59 = (namespace\__loadI32($l3 + 1424));
$l72 = 0;
namespace\__storeI64($l3 + 2000, 0);
namespace\__storeI64($l3 + 2008, 0);
namespace\__storeI64($l3 + 2016, 0);
F1947::run(($l3 + 1752) & 0xFFFFFFFF, $l6, $l4, $l59, $l58);
if ((((namespace\__loadI328U($l3 + 1752)) !== 1))) { goto B1899; }
$l13 = (namespace\__loadI64($l3 + 1784));
$l71 = (namespace\__loadI64($l3 + 1776));
$l70 = (namespace\__loadI64($l3 + 1768));
$l9 = (namespace\__loadI64($l3 + 1760));
namespace\__storeI64($l3 + 1896, 7235441220202623598);
F1948::run(($l3 + 1752) & 0xFFFFFFFF, $l6, $l4, $l9, $l13, $l71, ($l3 + 1896) & 0xFFFFFFFF, 2);
$l68 = (namespace\__loadI64($l3 + 1760));
if (((((int)(($l68 === 0))) === 0))) { goto B1898; }
if ((((namespace\__loadI64($l3 + 1768)) === 0))) { goto B1917; }
namespace\f85((namespace\__loadI6432U($l3 + 1752)));
B1917:
$l72 = 0;
B1899:
namespace\__storeI64($l3 + 1400, $l72);
namespace\__storeI64($l3 + 1392, $l72);
namespace\__storeI64($l3 + 1384, $l72);
$l65 = 0;
goto B1883;
B1898:
$l73 = 0;
$l74 = 0;
if (((($l46 & 65535) > 4096))) { goto B1934; }
$l73 = ((namespace\f272($l23, 8, 1921416453)) & 0xFFFFFFFF);
$l74 = $l23;
B1934:
$l72 = (\is_int($v64 = $l70 + 2) ? $v64 : namespace\__add64($l70, 2));
$l53 = (int)((($l72 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)));
$l75 = ($l13 & 0xFFFFFFFF);
$l31 = (namespace\__loadI32($l3 + 1752));
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = $l19;
if ((($l18 === $l68))) { goto B1884; }
$l19 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
$l17 = ($l18 & 0xFFFFFFFF);
$l9 = (namespace\__loadI6416U((($l31 + (($l17 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { continue 1; }
if (($l53)) { goto B1974; }
$l9 = namespace\__add64($l72, ($l9 << (1 & 63)));
if (((($l9 ^ \PHP_INT_MIN) < ($l72 ^ \PHP_INT_MIN)))) { goto B1962; }
$t479 = namespace\f695($l6, $l4, $l9);
$l14 = namespace\__add64($l70, ($t479 & 65535));
if (((($l14 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B1961; }
$l9 = (\is_int($v64 = $l14 + 6) ? $v64 : namespace\__add64($l14, 6));
if (((($l9 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1960; }
if (((($l13 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { continue 1; }
$l7 = (namespace\f695($l6, $l4, $l14));
$l8 = (namespace\f695($l6, $l4, (\is_int($v64 = $l14 + 4) ? $v64 : namespace\__add64($l14, 4)))) & 65535;
$l12 = namespace\__add64($l9, ($l8 << (1 & 63)));
if (((($l12 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B1959; }
if (((($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { continue 1; }
$l76 = 1 << ($l18 & 63);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { continue 2; }
$t488 = namespace\f695($l6, $l4, $l9);
$l18 = namespace\__add64($l14, ($t488 & 65535));
if (((($l18 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1958; }
F2020::run(($l3 + 1952) & 0xFFFFFFFF, $l6, $l4, $l13, 9, $l7, $l18);
if ((((namespace\__loadI3216U($l3 + 1952)) !== 2))) { goto B2008; }
$l18 = (namespace\__loadI64($l3 + 1960));
$l12 = (\is_int($v64 = $l18 + 10) ? $v64 : namespace\__add64($l18, 10));
if (((($l12 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B1957; }
if (((($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B2008; }
$l16 = (namespace\f695($l6, $l4, $l18));
$t496 = namespace\f695($l6, $l4, (\is_int($v64 = $l18 + 2) ? $v64 : namespace\__add64($l18, 2)));
$l15 = namespace\__add64($l18, ($t496 & 65535));
if (((($l15 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B1956; }
$l10 = (namespace\f695($l6, $l4, (\is_int($v64 = $l18 + 4) ? $v64 : namespace\__add64($l18, 4))));
$l11 = (namespace\f695($l6, $l4, (\is_int($v64 = $l18 + 6) ? $v64 : namespace\__add64($l18, 6))));
$l20 = (F2024::run($l10));
$l69 = (F2024::run($l11));
if (((($l10 & 4) === 0))) { goto B2008; }
$t503 = (($l16 & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t503 === 0) { goto B2037; } elseif ($t503 === 1) { goto B2036; } else { goto B2008; }
B2037:
$l52 = (namespace\f695($l6, $l4, (\is_int($v64 = $l18 + 8) ? $v64 : namespace\__add64($l18, 8))));
$l77 = namespace\__add64($l12, (($l52 & 65535) << (1 & 63)));
if (((($l77 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B1955; }
if (((($l13 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN)))) { goto B2008; }
F863::run(($l3 + 1864) & 0xFFFFFFFF, $l6, $l4, $l15, $l13, $l76, $l73, $l74);
$l77 = (\is_int($v64 = $l20 + 2) ? $v64 : namespace\__add64($l20, 2));
if (((($l77 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B1954; }
$l12 = (\is_int($v64 = $l77 + $l69) ? $v64 : namespace\__add64($l77, $l69));
if (((($l12 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN)))) { goto B1953; }
$l61 = (namespace\__loadI3216U($l3 + 1866));
$l62 = (namespace\__loadI3216U($l3 + 1864));
$l63 = 0;
$l60 = 0;
$l65 = 0;
goto B2035;
B2036:
$l77 = (\is_int($v64 = $l18 + 16) ? $v64 : namespace\__add64($l18, 16));
if (((($l77 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B1952; }
if (((($l13 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN)))) { goto B2008; }
$t513 = namespace\f695($l6, $l4, (\is_int($v64 = $l18 + 8) ? $v64 : namespace\__add64($l18, 8)));
$l78 = namespace\__add64($l18, ($t513 & 65535));
if (((($l78 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B1951; }
$t515 = namespace\f695($l6, $l4, $l12);
$l79 = namespace\__add64($l18, ($t515 & 65535));
if (((($l79 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B1950; }
$l52 = (namespace\f695($l6, $l4, (\is_int($v64 = $l18 + 12) ? $v64 : namespace\__add64($l18, 12))));
$l65 = (namespace\f695($l6, $l4, (\is_int($v64 = $l18 + 14) ? $v64 : namespace\__add64($l18, 14))));
$l12 = (\is_int($v64 = $l20 + $l69) ? $v64 : namespace\__add64($l20, $l69));
if (((($l12 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B1949; }
$l20 = namespace\__mul64(($l65 & 65535), ($l52 & 65535));
if ((namespace\__ltu64(((\is_int($v64 = $l20 + -262145) ? $v64 : namespace\__add64($l20, -262145))), -262144))) { goto B2008; }
namespace\f20(($l3 + 240) & 0xFFFFFFFF, $l20, 0, $l12, 0);
if (((((int)(((namespace\__loadI64($l3 + 248)) === 0))) === 0))) { goto B1948; }
$t523 = namespace\__loadI64($l3 + 240);
$l20 = (\is_int($v64 = $l77 + $t523) ? $v64 : namespace\__add64($l77, $t523));
if (((($l20 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN)))) { goto B1947; }
if (((($l13 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B2008; }
F863::run(($l3 + 1840) & 0xFFFFFFFF, $l6, $l4, $l15, $l13, $l76, $l73, $l74);
$l60 = ($l79 & 0xFFFFFFFF);
$l63 = ($l78 & 0xFFFFFFFF);
$l61 = (namespace\__loadI3216U($l3 + 1842));
$l62 = (namespace\__loadI3216U($l3 + 1840));
B2035:
$l11 = (namespace\f74(($l3 + 2000) & 0xFFFFFFFF, 36, 1921416453));
namespace\__storeI3216($l11 + 34, $l61);
namespace\__storeI3216($l11 + 32, $l62);
namespace\__storeI3216($l11 + 30, (((($l10 << (1 & 31)) & 0xFFFFFFFF) & 2) + ($l10 & 2)) & 0xFFFFFFFF);
namespace\__storeI6416($l11 + 28, $l12);
namespace\__storeI3216($l11 + 26, $l65);
namespace\__storeI3216($l11 + 24, $l52);
namespace\__storeI3216($l11 + 22, $l16);
namespace\__storeI3216($l11 + 20, $l17);
namespace\__storeI32($l11 + 16, $l75);
namespace\__storeI32($l11 + 12, $l60);
namespace\__storeI32($l11 + 8, $l63);
namespace\__storeI6432($l11 + 4, $l15);
namespace\__storeI6432($l11, $l18);
B2008:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l9 = (\is_int($v64 = $l9 + 2) ? $v64 : namespace\__add64($l9, 2));
continue 1;
}
B1974:
break;
}
namespace\f45(960708226, 78);
namespace\__trap();
B1962:
namespace\f45(960708226, 77);
namespace\__trap();
B1961:
namespace\f45(960708226, 72);
namespace\__trap();
B1960:
namespace\f45(960708226, 87);
namespace\__trap();
B1959:
namespace\f45(960708226, 107);
namespace\__trap();
B1958:
namespace\f45(960708226, 132);
namespace\__trap();
B1957:
namespace\f45(960708226, 151);
namespace\__trap();
B1956:
namespace\f45(960708226, 162);
namespace\__trap();
B1955:
namespace\f45(960708226, 206);
namespace\__trap();
B1954:
namespace\f45(960708226, 225);
namespace\__trap();
B1953:
namespace\f45(960708226, 224);
namespace\__trap();
B1952:
namespace\f45(960708226, 258);
namespace\__trap();
B1951:
namespace\f45(960708226, 263);
namespace\__trap();
B1950:
namespace\f45(960708226, 272);
namespace\__trap();
B1949:
namespace\f45(960708226, 299);
namespace\__trap();
B1948:
namespace\f45(960708226, 317);
namespace\__trap();
B1947:
namespace\f45(960708226, 313);
namespace\__trap();
B1885:
$l74 = 0;
namespace\__zero24($l3 + 1360);
namespace\__storeI64($l3 + 1384, 0);
namespace\__storeI64($l3 + 1392, 0);
namespace\__storeI64($l3 + 1400, 0);
namespace\__storeI64($l3 + 1336, 0);
namespace\__storeI64($l3 + 1344, 0);
namespace\__storeI64($l3 + 1352, 0);
$l52 = 0;
$l65 = 0;
$l72 = 0;
goto B1882;
B1884:
if ((((namespace\__loadI64($l3 + 1768)) === 0))) { goto B2194; }
namespace\f85($l31);
B2194:
$l72 = 0;
if ((((namespace\__loadI64($l3 + 2008)) === 0))) { goto B2202; }
$l65 = $l73;
$l72 = $l74;
goto B2201;
B2202:
$l65 = 0;
if ((($l74 === 0))) { goto B2201; }
namespace\f85($l73);
B2201:
namespace\__storeI64($l3 + 1400, (namespace\__loadI64($l3 + 2016)));
namespace\__storeI64($l3 + 1392, (namespace\__loadI64($l3 + 2008)));
namespace\__storeI64($l3 + 1384, (namespace\__loadI64($l3 + 2000)));
B1883:
$l9 = (namespace\__loadI64($l3 + 1384));
$l74 = 0;
namespace\__storeI64($l3 + 1384, 0);
namespace\__storeI64($l3 + 1360, $l9);
$l9 = (namespace\__loadI64($l3 + 1392));
namespace\__storeI64($l3 + 1392, 0);
namespace\__storeI64($l3 + 1368, $l9);
$l9 = (namespace\__loadI64($l3 + 1400));
namespace\__storeI64($l3 + 1400, 0);
namespace\__storeI64($l3 + 1376, $l9);
namespace\__storeI64($l3 + 2000, 0);
namespace\__storeI64($l3 + 2008, 0);
namespace\__storeI64($l3 + 2016, 0);
F1947::run(($l3 + 1752) & 0xFFFFFFFF, $l6, $l4, $l59, $l58);
if ((((namespace\__loadI328U($l3 + 1752)) !== 1))) { goto B2254; }
$l13 = (namespace\__loadI64($l3 + 1784));
$l69 = (namespace\__loadI64($l3 + 1776));
$l20 = (namespace\__loadI64($l3 + 1768));
$l9 = (namespace\__loadI64($l3 + 1760));
namespace\__storeI64($l3 + 1960, 7092174824870671981);
namespace\__storeI64($l3 + 1952, 7884515880806216299);
F1948::run(($l3 + 1752) & 0xFFFFFFFF, $l6, $l4, $l9, $l13, $l69, ($l3 + 1952) & 0xFFFFFFFF, 4);
$l15 = (namespace\__loadI64($l3 + 1760));
$l74 = 0;
$l59 = 0;
if (((($l46 & 65535) > 4096))) { goto B2273; }
$l74 = 0;
$l59 = 0;
if ((($l15 === 0))) { goto B2273; }
$l59 = ((namespace\f272($l23, 8, 2567956003)) & 0xFFFFFFFF);
$l74 = $l23;
B2273:
$l70 = (\is_int($v64 = $l20 + 2) ? $v64 : namespace\__add64($l20, 2));
$l53 = (int)((($l70 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)));
$l63 = ($l13 & 0xFFFFFFFF);
$l16 = (namespace\__loadI32($l3 + 1752));
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === $l15))) { goto B2239; }
$l7 = ($l18 & 0xFFFFFFFF);
$l19 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
$l18 = $l19;
$l11 = (namespace\__loadI3216U((($l16 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l12 = $l11 & 65535;
if ((!(($l12 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { continue 1; }
if (($l53)) { goto B2253; }
$l9 = namespace\__add64($l70, ($l12 << (1 & 63)));
if (((($l9 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B2252; }
$t556 = namespace\f695($l6, $l4, $l9);
$l14 = namespace\__add64($l20, ($t556 & 65535));
if (((($l14 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B2251; }
$l9 = (\is_int($v64 = $l14 + 6) ? $v64 : namespace\__add64($l14, 6));
if (((($l9 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2250; }
$l18 = $l19;
if (((($l13 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { continue 1; }
$l7 = (namespace\f695($l6, $l4, $l14));
$l52 = (namespace\f695($l6, $l4, (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2))));
$l8 = (namespace\f695($l6, $l4, (\is_int($v64 = $l14 + 4) ? $v64 : namespace\__add64($l14, 4)))) & 65535;
$l71 = namespace\__add64($l9, ($l8 << (1 & 63)));
if (((($l71 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B2249; }
$l18 = $l19;
if (((($l13 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { continue 1; }
$l58 = 0;
if (((($l52 & 16) === 0))) { goto B2330; }
$l18 = (\is_int($v64 = $l71 + 2) ? $v64 : namespace\__add64($l71, 2));
if (((($l18 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B2248; }
if (((($l13 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B2330; }
$l58 = (namespace\f695($l6, $l4, $l71));
B2330:
$l78 = 1 << ($l12 & 63);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l8 === 0))) === 0))) { goto B2344; }
$l18 = $l19;
continue 2;
B2344:
$t570 = namespace\f695($l6, $l4, $l9);
$l18 = namespace\__add64($l14, ($t570 & 65535));
if (((($l18 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2247; }
F2020::run(($l3 + 1896) & 0xFFFFFFFF, $l6, $l4, $l13, 9, $l7, $l18);
$l10 = (namespace\__loadI3216U($l3 + 1896));
if (((((($l10 + 4294967289) & 0xFFFFFFFF) & 65535) < 65533))) { goto B2355; }
$l18 = (namespace\__loadI64($l3 + 1904));
$l12 = (\is_int($v64 = $l18 + 12) ? $v64 : namespace\__add64($l18, 12));
if (((($l12 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B2246; }
if (((($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B2355; }
if (((((namespace\f695($l6, $l4, $l18)) & 65535) !== 1))) { goto B2355; }
$t579 = namespace\f695($l6, $l4, (\is_int($v64 = $l18 + 2) ? $v64 : namespace\__add64($l18, 2)));
$l12 = namespace\__add64($l18, ($t579 & 65535));
if (((($l12 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B2245; }
$t581 = namespace\f695($l6, $l4, (\is_int($v64 = $l18 + 4) ? $v64 : namespace\__add64($l18, 4)));
$l71 = namespace\__add64($l18, ($t581 & 65535));
if (((($l71 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B2244; }
$l17 = (namespace\f695($l6, $l4, (\is_int($v64 = $l18 + 6) ? $v64 : namespace\__add64($l18, 6))));
$t584 = namespace\f695($l6, $l4, (\is_int($v64 = $l18 + 8) ? $v64 : namespace\__add64($l18, 8)));
$l77 = namespace\__add64($l18, ($t584 & 65535));
if (((($l77 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B2243; }
$t586 = namespace\f695($l6, $l4, (\is_int($v64 = $l18 + 10) ? $v64 : namespace\__add64($l18, 10)));
$l76 = namespace\__add64($l18, ($t586 & 65535));
if (((($l76 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B2242; }
if (((($l17 & 65535) === 0))) { goto B2355; }
$l68 = (\is_int($v64 = $l12 + 4) ? $v64 : namespace\__add64($l12, 4));
if (((($l68 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B2241; }
if (((($l13 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B2355; }
$l68 = (\is_int($v64 = $l71 + 4) ? $v64 : namespace\__add64($l71, 4));
if (((($l68 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B2240; }
if (((($l13 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B2355; }
F863::run(($l3 + 1864) & 0xFFFFFFFF, $l6, $l4, $l12, $l13, $l78, $l59, $l74);
$l61 = (namespace\__loadI32($l3 + 1864));
F863::run(($l3 + 1840) & 0xFFFFFFFF, $l6, $l4, $l71, $l13, 0, 0, 0);
$l62 = (namespace\__loadI32($l3 + 1840));
$l31 = (namespace\f74(($l3 + 2000) & 0xFFFFFFFF, 44, 2567956003));
namespace\__storeI328($l31 + 40, $l10);
namespace\__storeI32($l31 + 36, $l62);
namespace\__storeI32($l31 + 32, $l61);
namespace\__storeI3216($l31 + 30, $l17);
namespace\__storeI3216($l31 + 28, $l58);
namespace\__storeI3216($l31 + 26, $l52);
namespace\__storeI3216($l31 + 24, $l11);
namespace\__storeI32($l31 + 20, $l63);
namespace\__storeI6432($l31 + 16, $l76);
namespace\__storeI6432($l31 + 12, $l77);
namespace\__storeI6432($l31 + 8, $l71);
namespace\__storeI6432($l31 + 4, $l12);
namespace\__storeI6432($l31, $l18);
B2355:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l9 = (\is_int($v64 = $l9 + 2) ? $v64 : namespace\__add64($l9, 2));
continue 1;
}
break;
}
B2254:
namespace\__zero24($l3 + 1336);
$l52 = 0;
goto B1882;
B2253:
namespace\f45(1283978001, 88);
namespace\__trap();
B2252:
namespace\f45(1283978001, 87);
namespace\__trap();
B2251:
namespace\f45(1283978001, 82);
namespace\__trap();
B2250:
namespace\f45(1283978001, 97);
namespace\__trap();
B2249:
namespace\f45(1283978001, 123);
namespace\__trap();
B2248:
namespace\f45(1283978001, 142);
namespace\__trap();
B2247:
namespace\f45(1283978001, 177);
namespace\__trap();
B2246:
namespace\f45(1283978001, 205);
namespace\__trap();
B2245:
namespace\f45(1283978001, 217);
namespace\__trap();
B2244:
namespace\f45(1283978001, 226);
namespace\__trap();
B2243:
namespace\f45(1283978001, 241);
namespace\__trap();
B2242:
namespace\f45(1283978001, 250);
namespace\__trap();
B2241:
namespace\f45(1283978001, 265);
namespace\__trap();
B2240:
namespace\f45(1283978001, 270);
namespace\__trap();
B2239:
if ((((namespace\__loadI64($l3 + 1768)) === 0))) { goto B2477; }
namespace\f85($l16);
B2477:
if ((((namespace\__loadI64($l3 + 2008)) === 0))) { goto B2484; }
$l52 = $l59;
goto B2483;
B2484:
$l7 = (int)(($l74 === 0));
$l52 = 0;
$l74 = 0;
if (($l7)) { goto B2483; }
namespace\f85($l59);
B2483:
namespace\__storeI64($l3 + 1352, (namespace\__loadI64($l3 + 2016)));
namespace\__storeI64($l3 + 1344, (namespace\__loadI64($l3 + 2008)));
namespace\__storeI64($l3 + 1336, (namespace\__loadI64($l3 + 2000)));
B1882:
namespace\__storeI64($l3 + 1328, (namespace\__loadI64($l3 + 1352)));
namespace\__storeI64($l3 + 1320, (namespace\__loadI64($l3 + 1344)));
namespace\__storeI64($l3 + 1312, (namespace\__loadI64($l3 + 1336)));
namespace\__storeI64($l3 + 1336, 0);
namespace\__storeI64($l3 + 1344, 0);
namespace\__storeI64($l3 + 1352, 0);
F704::run(($l3 + 1292) & 0xFFFFFFFF, $l5, $l2, 1196643650);
if ((((namespace\__loadI328U($l3 + 1292)) !== 1))) { goto B2521; }
$l31 = (namespace\__loadI32($l3 + 1308));
$l53 = (namespace\__loadI32($l3 + 1304));
namespace\__storeI64($l3 + 2000, 0);
namespace\__storeI64($l3 + 2008, 0);
namespace\__storeI64($l3 + 2016, 0);
F1947::run(($l3 + 1752) & 0xFFFFFFFF, $l6, $l4, $l53, $l31);
if ((((namespace\__loadI328U($l3 + 1752)) !== 1))) { goto B2520; }
$l20 = (namespace\__loadI64($l3 + 1784));
$l12 = (namespace\__loadI64($l3 + 1776));
$l13 = (namespace\__loadI64($l3 + 1768));
$l9 = (namespace\__loadI64($l3 + 1760));
namespace\__storeI32($l3 + 1816, 1818847073);
F1948::run(($l3 + 1752) & 0xFFFFFFFF, $l6, $l4, $l9, $l20, $l12, ($l3 + 1816) & 0xFFFFFFFF, 1);
$l19 = (namespace\__loadI64($l3 + 1760));
if (((((int)(($l19 === 0))) === 0))) { goto B2546; }
if ((((namespace\__loadI64($l3 + 1768)) === 0))) { goto B2551; }
namespace\f85((namespace\__loadI6432U($l3 + 1752)));
B2551:
namespace\__zero24($l3 + 1240);
goto B2516;
B2546:
$l78 = (\is_int($v64 = $l13 + 6) ? $v64 : namespace\__add64($l13, 6));
$l15 = (\is_int($v64 = $l13 + 2) ? $v64 : namespace\__add64($l13, 2));
$l11 = (int)((($l15 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)));
$l18 = 0;
$l17 = (namespace\__loadI32($l3 + 1752));
$l9 = 0;
$l68 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = ((int)(((16383 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) | ((int)(((65535 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN))));
$l7 = ($l17 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === $l9))) { goto B2519; }
if (($l10)) { goto B2571; }
$l8 = (namespace\__loadI6416U($l7));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B2591; }
if (($l11)) { goto B2572; }
$l8 = namespace\__add64($l15, ($l8 << (1 & 63)));
if (((($l8 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B2573; }
$l69 = (namespace\f695($l6, $l4, $l8)) & 65535;
$l8 = (\is_int($v64 = $l13 + $l69) ? $v64 : namespace\__add64($l13, $l69));
if (((($l8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B2574; }
$l14 = (\is_int($v64 = $l8 + 6) ? $v64 : namespace\__add64($l8, 6));
if (((($l14 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2575; }
if (((($l20 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2591; }
$l16 = (namespace\f695($l6, $l4, $l8));
$l71 = (namespace\f695($l6, $l4, (\is_int($v64 = $l8 + 4) ? $v64 : namespace\__add64($l8, 4)))) & 65535;
$l70 = namespace\__add64($l14, ($l71 << (1 & 63)));
if (((($l70 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2576; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B2590; }
B2591:
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
B2590:
break;
}
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l80 = (\is_int($v64 = $l78 + $l69) ? $v64 : namespace\__add64($l78, $l69));
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = ((int)(((16383 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) | ((int)(((65535 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN))));
$l69 = namespace\__add64($l80, ($l14 << (1 & 63)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l71 === $l14))) { continue 3; }
$l76 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
if (($l7)) { continue 3; }
$t639 = namespace\f695($l6, $l4, $l69);
$l70 = namespace\__add64($l8, ($t639 & 65535));
if (((($l70 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2577; }
F2020::run(($l3 + 1840) & 0xFFFFFFFF, $l6, $l4, $l20, 7, $l16, $l70);
if ((((namespace\__loadI3216U($l3 + 1840)) !== 4))) { goto B2648; }
$l70 = (namespace\__loadI64($l3 + 1848));
$l77 = (\is_int($v64 = $l70 + 6) ? $v64 : namespace\__add64($l70, 6));
if (((($l77 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B2578; }
if (((($l20 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN)))) { goto B2648; }
if (((((namespace\f695($l6, $l4, $l70)) & 65535) !== 1))) { goto B2648; }
$l81 = (\is_int($v64 = $l70 + 2) ? $v64 : namespace\__add64($l70, 2));
$t648 = namespace\f695($l6, $l4, $l81);
$l82 = namespace\__add64($l70, ($t648 & 65535));
if (((($l82 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B2579; }
$l83 = (namespace\f695($l6, $l4, (\is_int($v64 = $l70 + 4) ? $v64 : namespace\__add64($l70, 4)))) & 65535;
$l79 = namespace\__add64($l77, ($l83 << (1 & 63)));
if (((($l79 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN)))) { goto B2634; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l79 ^ \PHP_INT_MIN)))) { goto B2647; }
B2648:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l69 = (\is_int($v64 = $l69 + 2) ? $v64 : namespace\__add64($l69, 2));
continue 1;
B2647:
break;
}
F2045::run(($l3 + 1952) & 0xFFFFFFFF, $l6, $l4, $l82, $l20);
$l14 = (namespace\__loadI64($l3 + 1960));
$l82 = ((($l14 ^ \PHP_INT_MIN) < ($l83 ^ \PHP_INT_MIN))) ? $l14 : $l83;
$l69 = 0;
$l59 = (namespace\__loadI32($l3 + 1952));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = ((int)(((16383 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) | ((int)(((65535 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN))));
$l79 = namespace\__add64($l77, ($l69 << (1 & 63)));
$l7 = ($l59 + (((($l69 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l82 === $l69))) { goto B2700; }
if (($l10)) { goto B2706; }
$l58 = (namespace\__loadI3216U($l7));
$l84 = (namespace\f695($l6, $l4, $l79)) & 65535;
$l14 = (\is_int($v64 = $l70 + $l84) ? $v64 : namespace\__add64($l70, $l84));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B2705; }
namespace\f45(1063070921, 234);
namespace\__trap();
B2706:
$l14 = $l76;
if ((((namespace\__loadI64($l3 + 1968)) === 0))) { continue 3; }
goto B2694;
B2705:
$l83 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
if (((($l83 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2699; }
if (((($l20 ^ \PHP_INT_MIN) < ($l83 ^ \PHP_INT_MIN)))) { goto B2729; }
$l85 = (namespace\f695($l6, $l4, $l14)) & 65535;
$l86 = namespace\__add64($l83, ($l85 << (1 & 63)));
if (((($l86 ^ \PHP_INT_MIN) < ($l83 ^ \PHP_INT_MIN)))) { goto B2698; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN)))) { goto B2728; }
B2729:
$l69 = (\is_int($v64 = $l69 + 1) ? $v64 : namespace\__add64($l69, 1));
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l79 = (\is_int($v64 = $l79 + 2) ? $v64 : namespace\__add64($l79, 2));
continue 1;
B2728:
break;
}
$l69 = (\is_int($v64 = $l69 + 1) ? $v64 : namespace\__add64($l69, 1));
$l87 = $l58;
$l88 = (\is_int($v64 = $l68 + $l85) ? $v64 : namespace\__add64($l68, $l85));
$l62 = ($l58 << (16 & 31)) & 0xFFFFFFFF;
$l89 = (\is_int($v64 = $l81 + $l84) ? $v64 : namespace\__add64($l81, $l84));
$l83 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l84 = namespace\__add64($l89, ($l83 << (1 & 63)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l85 !== $l83))) { goto B2758; }
$l68 = $l88;
continue 3;
B2758:
if ((((16383 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B2693; }
if ((((65535 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B2693; }
$t670 = namespace\f695($l6, $l4, $l84);
$l79 = namespace\__add64($l14, ($t670 & 65535));
if (((($l79 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2697; }
$l86 = (\is_int($v64 = $l79 + 4) ? $v64 : namespace\__add64($l79, 4));
if (((($l86 ^ \PHP_INT_MIN) < ($l79 ^ \PHP_INT_MIN)))) { goto B2696; }
if (((($l20 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN)))) { goto B2776; }
$l7 = (namespace\f695($l6, $l4, $l79));
if (((((namespace\f695($l6, $l4, (\is_int($v64 = $l79 + 2) ? $v64 : namespace\__add64($l79, 2)))) & 65535) !== 2))) { goto B2776; }
$l90 = (\is_int($v64 = $l79 + 6) ? $v64 : namespace\__add64($l79, 6));
if (((($l90 ^ \PHP_INT_MIN) < ($l79 ^ \PHP_INT_MIN)))) { goto B2695; }
if (((($l20 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)))) { goto B2776; }
$l61 = (namespace\f695($l6, $l4, $l86));
$l10 = $l46 & 65535;
if ((($l10 <= $l58))) { goto B2776; }
$l63 = $l61 & 65535;
if ((($l10 <= $l63))) { goto B2776; }
if ((($l10 <= ($l7 & 65535)))) { goto B2776; }
$l10 = (F1482::run($l6, $l4, $l67, $l66, $l23, $l87));
$l61 = (F1482::run($l6, $l4, $l67, $l66, $l23, $l61 & 65535));
$l10 = (((F1482::run($l6, $l4, $l67, $l66, $l23, $l7 & 65535)) & 65535) - ((($l61 & 65535) + ($l10 & 65535)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if ((((($l10 + 32768) & 0xFFFFFFFF) < 65536))) { goto B2775; }
B2776:
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
$l83 = (\is_int($v64 = $l83 + 1) ? $v64 : namespace\__add64($l83, 1));
$l84 = (\is_int($v64 = $l84 + 2) ? $v64 : namespace\__add64($l84, 2));
continue 1;
B2775:
break;
}
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
$l83 = (\is_int($v64 = $l83 + 1) ? $v64 : namespace\__add64($l83, 1));
$l61 = (namespace\f74(($l3 + 2000) & 0xFFFFFFFF, 8, 2126141843));
namespace\__storeI3216($l61 + 6, $l10);
namespace\__storeI3216($l61 + 4, $l7);
namespace\__storeI32($l61, $l62 | $l63);
$l18 = (namespace\__loadI64($l3 + 2008));
continue 1;
}
B2700:
$l14 = $l76;
if ((((namespace\__loadI64($l3 + 1968)) === 0))) { continue 2; }
goto B2694;
B2699:
namespace\f45(1063070921, 249);
namespace\__trap();
B2698:
namespace\f45(1063070921, 263);
namespace\__trap();
B2697:
namespace\f45(1063070921, 295);
namespace\__trap();
B2696:
namespace\f45(1063070921, 310);
namespace\__trap();
B2695:
namespace\f45(1063070921, 332);
namespace\__trap();
B2694:
namespace\f85($l59);
$l14 = $l76;
continue 2;
B2693:
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
continue 1;
}
B2634:
break;
}
break;
}
namespace\f45(1063070921, 189);
namespace\__trap();
B2579:
namespace\f45(1063070921, 171);
namespace\__trap();
B2578:
namespace\f45(1063070921, 153);
namespace\__trap();
B2577:
namespace\f45(1063070921, 134);
namespace\__trap();
B2576:
namespace\f45(1063070921, 102);
namespace\__trap();
B2575:
namespace\f45(1063070921, 82);
namespace\__trap();
B2574:
namespace\f45(1063070921, 67);
namespace\__trap();
B2573:
namespace\f45(1063070921, 72);
namespace\__trap();
B2572:
namespace\f45(1063070921, 73);
namespace\__trap();
B2571:
if (((((int)(((namespace\__loadI64($l3 + 1768)) === 0))) === 0))) { goto B2518; }
goto B2517;
B2521:
$l53 = 0;
namespace\__fill($__bloodpdfEngineM, ($l3 + 1240) & 0xFFFFFFFF, 0, 48);
$l31 = 0;
goto B2515;
B2520:
namespace\__zero24($l3 + 1240);
goto B2516;
B2519:
if ((((namespace\__loadI64($l3 + 1768)) === 0))) { goto B2517; }
B2518:
namespace\f85($l17);
B2517:
if (((($l18 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B2908; }
$l9 = 0;
namespace\f78(($l3 + 216) & 0xFFFFFFFF, 0, 0, 0, 8, $l18, 0, 2126141843);
namespace\__storeI64($l3 + 1904, 0);
namespace\__storeI32($l3 + 1900, 0);
namespace\__storeI64($l3 + 1912, (namespace\__loadI64($l3 + 232)));
namespace\__storeI6432($l3 + 1896, (namespace\__loadI64($l3 + 216)));
$l17 = (namespace\__loadI32($l3 + 2000));
$l7 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === $l9))) { goto B2922; }
$l8 = (namespace\__loadI6432U($l7));
namespace\__storeI64((namespace\f74(($l3 + 1896) & 0xFFFFFFFF, 8, 2126141843)), ($l8 << (32 & 63)) | $l9);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B2922:
$l58 = (namespace\__loadI32($l3 + 1896));
$l9 = (namespace\__loadI64($l3 + 1904));
F701::run($l58, $l9);
namespace\f78(($l3 + 192) & 0xFFFFFFFF, 0, 0, 0, 8, $l18, 0, 2126141843);
namespace\__storeI64($l3 + 1872, 0);
namespace\__storeI32($l3 + 1868, 0);
namespace\__storeI64($l3 + 1880, (namespace\__loadI64($l3 + 208)));
namespace\__storeI6432($l3 + 1864, (namespace\__loadI64($l3 + 192)));
$l7 = $l58;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B2952; }
$l8 = (namespace\__loadI6432U($l7));
if (((($l8 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B2951; }
namespace\f48(1063070921, 453);
namespace\__trap();
B2952:
if ((((namespace\__loadI64($l3 + 1912)) === 0))) { goto B2962; }
namespace\f85($l58);
B2962:
if ((((namespace\__loadI64($l3 + 2016)) === 0))) { goto B2968; }
namespace\f85($l17);
B2968:
namespace\__storeI64($l3 + 1256, (namespace\__loadI64($l3 + 1880)));
namespace\__storeI64($l3 + 1248, (namespace\__loadI64($l3 + 1872)));
namespace\__storeI64($l3 + 1240, (namespace\__loadI64($l3 + 1864)));
goto B2516;
B2951:
$l10 = ($l17 + (((($l8 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l11 = (namespace\__loadI32($l10 + 4));
$l10 = (namespace\__loadI32($l10));
$l8 = (namespace\__loadI64($l3 + 1872));
if ((($l8 === 0))) { goto B2988; }
if ((((namespace\__loadI32((((((namespace\__loadI32($l3 + 1864)) + (((($l8 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF))) === $l10))) { goto B2987; }
B2988:
$l16 = (namespace\f74(($l3 + 1864) & 0xFFFFFFFF, 8, 2126141843));
namespace\__storeI32($l16 + 4, $l11);
namespace\__storeI32($l16, $l10);
B2987:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
B2908:
namespace\__storeI64($l3 + 1256, (namespace\__loadI64($l3 + 2016)));
namespace\__storeI64($l3 + 1248, (namespace\__loadI64($l3 + 2008)));
namespace\__storeI64($l3 + 1240, (namespace\__loadI64($l3 + 2000)));
B2516:
namespace\__storeI64($l3 + 2000, 0);
namespace\__storeI64($l3 + 2008, 0);
namespace\__storeI64($l3 + 2016, 0);
F1947::run(($l3 + 1752) & 0xFFFFFFFF, $l6, $l4, $l53, $l31);
if ((((namespace\__loadI328U($l3 + 1752)) !== 1))) { goto B3022; }
$l20 = (namespace\__loadI64($l3 + 1784));
$l12 = (namespace\__loadI64($l3 + 1776));
$l13 = (namespace\__loadI64($l3 + 1768));
$l9 = (namespace\__loadI64($l3 + 1760));
namespace\__storeI32($l3 + 1792, 1818847073);
F1948::run(($l3 + 1952) & 0xFFFFFFFF, $l6, $l4, $l9, $l20, $l12, ($l3 + 1792) & 0xFFFFFFFF, 1);
$l23 = (namespace\__loadI64($l3 + 1960));
if (((((int)(($l23 === 0))) === 0))) { goto B3036; }
if ((((namespace\__loadI64($l3 + 1968)) === 0))) { goto B3041; }
namespace\f85((namespace\__loadI6432U($l3 + 1952)));
B3041:
namespace\__zero24($l3 + 1264);
goto B2515;
B3036:
$l83 = (\is_int($v64 = $l13 + 6) ? $v64 : namespace\__add64($l13, 6));
$l19 = (\is_int($v64 = $l13 + 2) ? $v64 : namespace\__add64($l13, 2));
$l11 = (int)((($l19 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)));
$l18 = 0;
$l17 = (namespace\__loadI32($l3 + 1952));
$l9 = 0;
$l67 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = ((int)(((16383 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) | ((int)(((65535 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN))));
$l7 = ($l17 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === $l9))) { goto B3021; }
if (($l10)) { goto B3061; }
$l8 = (namespace\__loadI6416U($l7));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B3081; }
if (($l11)) { goto B3062; }
$l8 = namespace\__add64($l19, ($l8 << (1 & 63)));
if (((($l8 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B3063; }
$l15 = (namespace\f695($l6, $l4, $l8)) & 65535;
$l8 = (\is_int($v64 = $l13 + $l15) ? $v64 : namespace\__add64($l13, $l15));
if (((($l8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B3064; }
$l14 = (\is_int($v64 = $l8 + 6) ? $v64 : namespace\__add64($l8, 6));
if (((($l14 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B3065; }
if (((($l20 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B3081; }
$l16 = (namespace\f695($l6, $l4, $l8));
$l70 = (namespace\f695($l6, $l4, (\is_int($v64 = $l8 + 4) ? $v64 : namespace\__add64($l8, 4)))) & 65535;
$l69 = namespace\__add64($l14, ($l70 << (1 & 63)));
if (((($l69 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B3066; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B3080; }
B3081:
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
B3080:
break;
}
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l76 = (\is_int($v64 = $l83 + $l15) ? $v64 : namespace\__add64($l83, $l15));
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = ((int)(((16383 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) | ((int)(((65535 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN))));
$l15 = namespace\__add64($l76, ($l14 << (1 & 63)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l70 === $l14))) { continue 3; }
$l66 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
if (($l7)) { continue 3; }
$t755 = namespace\f695($l6, $l4, $l15);
$l69 = namespace\__add64($l8, ($t755 & 65535));
if (((($l69 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B3067; }
F2020::run(($l3 + 1816) & 0xFFFFFFFF, $l6, $l4, $l20, 7, $l16, $l69);
if ((((namespace\__loadI3216U($l3 + 1816)) !== 4))) { goto B3138; }
$l69 = (namespace\__loadI64($l3 + 1824));
$l71 = (\is_int($v64 = $l69 + 6) ? $v64 : namespace\__add64($l69, 6));
if (((($l71 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B3068; }
if (((($l20 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B3138; }
if (((((namespace\f695($l6, $l4, $l69)) & 65535) !== 1))) { goto B3138; }
$l79 = (\is_int($v64 = $l69 + 2) ? $v64 : namespace\__add64($l69, 2));
$t764 = namespace\f695($l6, $l4, $l79);
$l78 = namespace\__add64($l69, ($t764 & 65535));
if (((($l78 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B3069; }
$l77 = (namespace\f695($l6, $l4, (\is_int($v64 = $l69 + 4) ? $v64 : namespace\__add64($l69, 4)))) & 65535;
$l68 = namespace\__add64($l71, ($l77 << (1 & 63)));
if (((($l68 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B3124; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B3137; }
B3138:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l15 = (\is_int($v64 = $l15 + 2) ? $v64 : namespace\__add64($l15, 2));
continue 1;
B3137:
break;
}
F2045::run(($l3 + 1896) & 0xFFFFFFFF, $l6, $l4, $l78, $l20);
$l14 = (namespace\__loadI64($l3 + 1904));
$l78 = ((($l14 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN))) ? $l14 : $l77;
$l15 = 0;
$l59 = (namespace\__loadI32($l3 + 1896));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = ((int)(((16383 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) | ((int)(((65535 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN))));
$l68 = namespace\__add64($l71, ($l15 << (1 & 63)));
$l7 = ($l59 + (((($l15 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l78 === $l15))) { goto B3189; }
if (($l10)) { goto B3195; }
$l58 = (namespace\__loadI3216U($l7));
$l80 = (namespace\f695($l6, $l4, $l68)) & 65535;
$l14 = (\is_int($v64 = $l69 + $l80) ? $v64 : namespace\__add64($l69, $l80));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B3194; }
namespace\f45(1181763650, 229);
namespace\__trap();
B3195:
$l14 = $l66;
if ((((namespace\__loadI64($l3 + 1912)) === 0))) { continue 3; }
goto B3184;
B3194:
$l77 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
if (((($l77 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B3188; }
if (((($l20 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN)))) { goto B3218; }
$l81 = (namespace\f695($l6, $l4, $l14)) & 65535;
$l82 = namespace\__add64($l77, ($l81 << (1 & 63)));
if (((($l82 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN)))) { goto B3187; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l82 ^ \PHP_INT_MIN)))) { goto B3217; }
B3218:
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l68 = (\is_int($v64 = $l68 + 2) ? $v64 : namespace\__add64($l68, 2));
continue 1;
B3217:
break;
}
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l86 = (\is_int($v64 = $l67 + $l81) ? $v64 : namespace\__add64($l67, $l81));
$l63 = ($l58 << (16 & 31)) & 0xFFFFFFFF;
$l84 = (\is_int($v64 = $l79 + $l80) ? $v64 : namespace\__add64($l79, $l80));
$l77 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l80 = namespace\__add64($l84, ($l77 << (1 & 63)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l81 !== $l77))) { goto B3246; }
$l67 = $l86;
continue 3;
B3246:
if ((((16383 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B3183; }
if ((((65535 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN)))) { goto B3183; }
$t786 = namespace\f695($l6, $l4, $l80);
$l68 = namespace\__add64($l14, ($t786 & 65535));
if (((($l68 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B3186; }
$l82 = (\is_int($v64 = $l68 + 8) ? $v64 : namespace\__add64($l68, 8));
if (((($l82 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B3185; }
if (((($l20 ^ \PHP_INT_MIN) < ($l82 ^ \PHP_INT_MIN)))) { goto B3264; }
$l7 = (namespace\f695($l6, $l4, $l68));
if (((((namespace\f695($l6, $l4, (\is_int($v64 = $l68 + 2) ? $v64 : namespace\__add64($l68, 2)))) & 65535) !== 3))) { goto B3264; }
$l61 = (namespace\f695($l6, $l4, (\is_int($v64 = $l68 + 4) ? $v64 : namespace\__add64($l68, 4))));
$l62 = (namespace\f695($l6, $l4, (\is_int($v64 = $l68 + 6) ? $v64 : namespace\__add64($l68, 6))));
$l10 = $l46 & 65535;
if ((($l10 <= ($l7 & 65535)))) { goto B3264; }
if ((($l10 <= $l58))) { goto B3264; }
$l61 = $l61 & 65535;
if ((($l10 <= $l61))) { goto B3264; }
if ((($l10 > ($l62 & 65535)))) { goto B3263; }
B3264:
$l67 = (\is_int($v64 = $l67 + 1) ? $v64 : namespace\__add64($l67, 1));
$l77 = (\is_int($v64 = $l77 + 1) ? $v64 : namespace\__add64($l77, 1));
$l80 = (\is_int($v64 = $l80 + 2) ? $v64 : namespace\__add64($l80, 2));
continue 1;
B3263:
break;
}
$l67 = (\is_int($v64 = $l67 + 1) ? $v64 : namespace\__add64($l67, 1));
$l77 = (\is_int($v64 = $l77 + 1) ? $v64 : namespace\__add64($l77, 1));
$l10 = (namespace\f74(($l3 + 2000) & 0xFFFFFFFF, 8, 2363527301));
namespace\__storeI3216($l10 + 6, $l7);
namespace\__storeI3216($l10 + 4, $l62);
namespace\__storeI32($l10, $l63 | $l61);
$l18 = (namespace\__loadI64($l3 + 2008));
continue 1;
}
B3189:
$l14 = $l66;
if ((((namespace\__loadI64($l3 + 1912)) === 0))) { continue 2; }
goto B3184;
B3188:
namespace\f45(1181763650, 244);
namespace\__trap();
B3187:
namespace\f45(1181763650, 258);
namespace\__trap();
B3186:
namespace\f45(1181763650, 290);
namespace\__trap();
B3185:
namespace\f45(1181763650, 305);
namespace\__trap();
B3184:
namespace\f85($l59);
$l14 = $l66;
continue 2;
B3183:
$l67 = (\is_int($v64 = $l67 + 1) ? $v64 : namespace\__add64($l67, 1));
continue 1;
}
B3124:
break;
}
break;
}
namespace\f45(1181763650, 184);
namespace\__trap();
B3069:
namespace\f45(1181763650, 166);
namespace\__trap();
B3068:
namespace\f45(1181763650, 154);
namespace\__trap();
B3067:
namespace\f45(1181763650, 134);
namespace\__trap();
B3066:
namespace\f45(1181763650, 102);
namespace\__trap();
B3065:
namespace\f45(1181763650, 82);
namespace\__trap();
B3064:
namespace\f45(1181763650, 67);
namespace\__trap();
B3063:
namespace\f45(1181763650, 72);
namespace\__trap();
B3062:
namespace\f45(1181763650, 73);
namespace\__trap();
B3061:
if (((((int)(((namespace\__loadI64($l3 + 1968)) === 0))) === 0))) { goto B3020; }
goto B3019;
B3022:
namespace\__zero24($l3 + 1264);
goto B2515;
B3021:
if ((((namespace\__loadI64($l3 + 1968)) === 0))) { goto B3019; }
B3020:
namespace\f85($l17);
B3019:
if (((($l18 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B3379; }
$l4 = 0;
namespace\f78(($l3 + 168) & 0xFFFFFFFF, 0, 0, 0, 8, $l18, 0, 2363527301);
namespace\__storeI64($l3 + 1872, 0);
namespace\__storeI32($l3 + 1868, 0);
namespace\__storeI64($l3 + 1880, (namespace\__loadI64($l3 + 184)));
namespace\__storeI6432($l3 + 1864, (namespace\__loadI64($l3 + 168)));
$l17 = (namespace\__loadI32($l3 + 2000));
$l6 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === $l4))) { goto B3393; }
$l9 = (namespace\__loadI6432U($l6));
$l8 = (namespace\__loadI6416U((($l6 + 4) & 0xFFFFFFFF)));
namespace\__storeI64((namespace\f74(($l3 + 1864) & 0xFFFFFFFF, 8, 2363527301)), (($l9 << (32 & 63)) | ($l8 << (16 & 63))) | $l4);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B3393:
$l58 = (namespace\__loadI32($l3 + 1864));
$l4 = (namespace\__loadI64($l3 + 1872));
F701::run($l58, $l4);
namespace\f78(($l3 + 144) & 0xFFFFFFFF, 0, 0, 0, 8, $l18, 0, 2363527301);
namespace\__storeI64($l3 + 1848, 0);
namespace\__storeI32($l3 + 1844, 0);
namespace\__storeI64($l3 + 1856, (namespace\__loadI64($l3 + 160)));
namespace\__storeI6432($l3 + 1840, (namespace\__loadI64($l3 + 144)));
$l6 = $l58;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B3425; }
$l9 = (namespace\__loadI6416U($l6));
if (((($l9 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B3424; }
namespace\f48(1181763650, 418);
namespace\__trap();
B3425:
if ((((namespace\__loadI64($l3 + 1880)) === 0))) { goto B3435; }
namespace\f85($l58);
B3435:
if ((((namespace\__loadI64($l3 + 2016)) === 0))) { goto B3441; }
namespace\f85($l17);
B3441:
namespace\__storeI64($l3 + 1280, (namespace\__loadI64($l3 + 1856)));
namespace\__storeI64($l3 + 1272, (namespace\__loadI64($l3 + 1848)));
namespace\__storeI64($l3 + 1264, (namespace\__loadI64($l3 + 1840)));
goto B2515;
B3424:
$l7 = ($l17 + (((($l9 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l16 = (namespace\__loadI3216U($l7 + 6));
$l11 = (namespace\__loadI3216U($l7 + 4));
$l10 = (namespace\__loadI32($l7));
$l9 = (namespace\__loadI64($l3 + 1848));
if ((($l9 === 0))) { goto B3463; }
$l7 = ((namespace\__loadI32($l3 + 1840)) + (((($l9 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if ((((namespace\__loadI32((($l7 + 4294967288) & 0xFFFFFFFF))) !== $l10))) { goto B3463; }
if ((((namespace\__loadI3216U((($l7 + 4294967292) & 0xFFFFFFFF))) === ($l11 & 65535)))) { goto B3462; }
B3463:
$l7 = (namespace\f74(($l3 + 1840) & 0xFFFFFFFF, 8, 2363527301));
namespace\__storeI3216($l7 + 6, $l16);
namespace\__storeI3216($l7 + 4, $l11);
namespace\__storeI32($l7, $l10);
B3462:
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 1;
}
B3379:
namespace\__storeI64($l3 + 1280, (namespace\__loadI64($l3 + 2016)));
namespace\__storeI64($l3 + 1272, (namespace\__loadI64($l3 + 2008)));
namespace\__storeI64($l3 + 1264, (namespace\__loadI64($l3 + 2000)));
B2515:
namespace\__storeI64($l3 + 1232, (namespace\__loadI64($l3 + 1256)));
namespace\__storeI64($l3 + 1224, (namespace\__loadI64($l3 + 1248)));
namespace\__storeI64($l3 + 1216, (namespace\__loadI64($l3 + 1240)));
namespace\__storeI64($l3 + 1240, 0);
namespace\__storeI64($l3 + 1248, 0);
namespace\__storeI64($l3 + 1256, 0);
$l4 = (namespace\__loadI64($l3 + 1264));
namespace\__storeI64($l3 + 1264, 0);
namespace\__storeI64($l3 + 1192, $l4);
$l4 = (namespace\__loadI64($l3 + 1272));
namespace\__storeI64($l3 + 1272, 0);
namespace\__storeI64($l3 + 1200, $l4);
$l4 = (namespace\__loadI64($l3 + 1280));
namespace\__storeI64($l3 + 1280, 0);
namespace\__storeI64($l3 + 1208, $l4);
F704::run(($l3 + 1172) & 0xFFFFFFFF, $l5, $l2, 1195656518);
$l7 = (namespace\__loadI32($l3 + 1184));
$l10 = (namespace\__loadI32($l3 + 1188));
$l11 = (namespace\__loadI328U($l3 + 1172));
F704::run(($l3 + 356) & 0xFFFFFFFF, $l5, $l2, 1719034226);
$l16 = (namespace\__loadI328U($l3 + 356));
$l6 = (F1789::run($l55, $l36));
$l5 = (F1789::run($l54, $l36));
$l17 = (F1789::run($l42, $l36));
$l42 = (F1789::run($l43, $l36));
$l43 = (F1789::run($l44, $l36));
$l44 = (F1789::run($l51, $l36));
$l58 = (F1789::run($l50, $l36));
$l37 = (F1789::run($l37, $l36));
$l38 = (F1789::run($l38, $l36));
$l39 = (F1789::run($l39, $l36));
$l40 = (F1789::run($l40, $l36));
namespace\__fill($__bloodpdfEngineM, $l22, 0, 48);
namespace\__fill($__bloodpdfEngineM, $l21, 0, 264);
namespace\__storeI64($l28 + 8, 0);
namespace\__storeI64($l28, 0);
namespace\__storeI64($l27, (namespace\__loadI64($l3 + 1528)));
namespace\__storeI64($l27 + 8, (namespace\__loadI64($l3 + 1536)));
namespace\__storeI64($l27 + 16, (namespace\__loadI64($l3 + 1544)));
namespace\__storeI64($l26, (namespace\__loadI64($l3 + 1504)));
namespace\__storeI64($l26 + 8, (namespace\__loadI64($l3 + 1512)));
namespace\__storeI64($l26 + 16, (namespace\__loadI64($l3 + 1520)));
namespace\__storeI64($l25, (namespace\__loadI64($l3 + 1480)));
namespace\__storeI64($l25 + 8, (namespace\__loadI64($l3 + 1488)));
namespace\__storeI64($l25 + 16, (namespace\__loadI64($l3 + 1496)));
namespace\__storeI64($l3 + 432, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l3 + 424, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l3 + 416, (namespace\__loadI64($l1)));
namespace\__storeI64($l3 + 440, (namespace\__loadI64($l3 + 1704)));
namespace\__storeI64($l3 + 448, (namespace\__loadI64($l3 + 1712)));
namespace\__storeI64($l3 + 456, (namespace\__loadI64($l3 + 1720)));
namespace\__storeI64($l3 + 464, (namespace\__loadI64($l3 + 1640)));
namespace\__storeI64($l3 + 472, (namespace\__loadI64($l3 + 1648)));
namespace\__storeI64($l3 + 480, (namespace\__loadI64($l3 + 1656)));
namespace\__storeI3216($l3 + 1144, $l36);
namespace\__storeI3216($l3 + 1146, $l41);
namespace\__storeI3216($l3 + 1148, $l46);
namespace\__storeI3216($l3 + 1150, $l45);
namespace\__storeI3216($l3 + 1152, $l48);
namespace\__storeI3216($l3 + 388, 1000);
namespace\__storeI3216($l3 + 410, $l6);
namespace\__storeI3216($l3 + 412, $l5);
namespace\__storeI3216($l3 + 1154, $l6);
namespace\__storeI3216($l3 + 1156, $l5);
namespace\__storeI3216($l3 + 408, $l47);
namespace\__storeI3216($l3 + 406, $l40);
namespace\__storeI3216($l3 + 404, $l39);
namespace\__storeI3216($l3 + 402, $l38);
namespace\__storeI3216($l3 + 400, $l37);
namespace\__storeI3216($l3 + 398, $l58);
namespace\__storeI3216($l3 + 396, $l44);
namespace\__storeI3216($l3 + 394, $l43);
namespace\__storeI3216($l3 + 392, $l42);
namespace\__storeI3216($l3 + 390, $l17);
namespace\__storeI64($l3 + 504, (namespace\__loadI64($l3 + 1632)));
namespace\__storeI64($l3 + 496, (namespace\__loadI64($l3 + 1624)));
namespace\__storeI64($l3 + 488, (namespace\__loadI64($l3 + 1616)));
namespace\__storeF64($l3 + 376, $l56);
$l1 = ((int)(($l49 !== 0))) | ((int)(($l56 != (0.0))));
namespace\__storeI328($l3 + 1158, $l1);
namespace\__storeI32($l3 + 384, (($l1) ? 64 : 0) | $l57);
namespace\__storeI32($l3 + 1120, $l64);
$l1 = (int)(($l11 === 1));
namespace\__storeI32($l3 + 1116, ($l1) ? $l10 : 0);
namespace\__storeI32($l3 + 1112, ($l1) ? $l7 : 0);
namespace\__storeI32($l3 + 1108, $l31);
namespace\__storeI32($l3 + 1104, $l53);
namespace\__storeI32($l3 + 1100, $l34);
namespace\__storeI32($l3 + 1096, $l35);
namespace\__storeI32($l3 + 1092, $l32);
namespace\__storeI32($l3 + 1088, $l33);
namespace\__storeI32($l3 + 1084, $l29);
namespace\__storeI32($l3 + 1080, $l30);
namespace\__storeI64($l3 + 584, (namespace\__loadI64($l3 + 1432)));
namespace\__storeI64($l3 + 592, (namespace\__loadI64($l3 + 1440)));
namespace\__storeI64($l3 + 600, (namespace\__loadI64($l3 + 1448)));
namespace\__storeI64($l3 + 608, (namespace\__loadI64($l3 + 1360)));
namespace\__storeI64($l3 + 616, (namespace\__loadI64($l3 + 1368)));
namespace\__storeI64($l3 + 624, (namespace\__loadI64($l3 + 1376)));
namespace\__storeI64($l3 + 648, (namespace\__loadI64($l3 + 1232)));
namespace\__storeI64($l3 + 640, (namespace\__loadI64($l3 + 1224)));
namespace\__storeI64($l3 + 632, (namespace\__loadI64($l3 + 1216)));
namespace\__storeI64($l3 + 672, (namespace\__loadI64($l3 + 1208)));
namespace\__storeI64($l3 + 664, (namespace\__loadI64($l3 + 1200)));
namespace\__storeI64($l3 + 656, (namespace\__loadI64($l3 + 1192)));
namespace\__storeI64($l3 + 744, (namespace\__loadI64($l3 + 1328)));
namespace\__storeI64($l3 + 736, (namespace\__loadI64($l3 + 1320)));
namespace\__storeI64($l3 + 728, (namespace\__loadI64($l3 + 1312)));
namespace\__storeI32($l3 + 1124, 0);
namespace\__storeI328($l3 + 1161, 0);
namespace\__storeI3216($l3 + 1159, 0);
namespace\__store24($l3 + 1040, $l74, $l74, $l52);
namespace\__store24($l3 + 1016, $l72, $l72, $l65);
namespace\__storeI64($l3 + 1072, 0);
namespace\__storeI64($l3 + 1064, 0);
namespace\__storeI328($l3 + 1162, $l16);
$l1 = (namespace\__loadI3216U($l3 + 1148));
if ((($l1 > 8192))) { goto B3674; }
$l2 = $l1;
$l6 = 0;
$l9 = 0;
if ((($l1 === 0))) { goto B3682; }
namespace\f78(($l3 + 120) & 0xFFFFFFFF, 0, 0, 0, 2, $l2, 0, 3665366707);
$l6 = (namespace\__loadI32($l3 + 120));
$l9 = (namespace\__loadI64($l3 + 136));
B3682:
$l4 = 0;
$l1 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l4))) { goto B3693; }
namespace\__storeI3216($l1, (F258::run(($l3 + 376) & 0xFFFFFFFF, ($l4 & 0xFFFFFFFF))));
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B3693:
if ((((namespace\__loadI64($l3 + 864)) === 0))) { goto B3705; }
namespace\f85((namespace\__loadI6432U($l3 + 848)));
B3705:
namespace\__store24($l3 + 848, $l9, $l2, $l6);
B3674:
namespace\f78(($l3 + 96) & 0xFFFFFFFF, 0, 0, 0, 2, 128, 0, 3665366707);
namespace\__storeI64($l3 + 1872, 0);
namespace\__storeI32($l3 + 1868, 0);
namespace\__storeI64($l3 + 1880, (namespace\__loadI64($l3 + 112)));
namespace\__storeI6432($l3 + 1864, (namespace\__loadI64($l3 + 96)));
namespace\f78(($l3 + 72) & 0xFFFFFFFF, 0, 0, 0, 2, 128, 0, 3665366707);
namespace\__storeI64($l3 + 1848, 0);
namespace\__storeI32($l3 + 1844, 0);
namespace\__storeI64($l3 + 1856, (namespace\__loadI64($l3 + 88)));
namespace\__storeI6432($l3 + 1840, (namespace\__loadI64($l3 + 72)));
$l1 = 0;
$l5 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 128))) { goto B3733; }
$l6 = (F79::run(($l3 + 376) & 0xFFFFFFFF, $l1));
namespace\__storeI3216((namespace\f74(($l3 + 1864) & 0xFFFFFFFF, 2, 3665366707)), $l6);
$l7 = (F708::run(($l3 + 376) & 0xFFFFFFFF, $l6));
namespace\__storeI3216((namespace\f74(($l3 + 1840) & 0xFFFFFFFF, 2, 3665366707)), $l7);
$l5 = ((((int)(($l1 < 32))) | ((int)(($l1 === 127)))) | ((int)((($l6 & 65535) !== 0)))) & $l5;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B3733:
namespace\f78(($l3 + 48) & 0xFFFFFFFF, 0, 0, 0, 2, 256, 0, 3665366707);
namespace\__storeI64($l3 + 1824, 0);
namespace\__storeI32($l3 + 1820, 0);
namespace\__storeI64($l3 + 1832, (namespace\__loadI64($l3 + 64)));
namespace\__storeI6432($l3 + 1816, (namespace\__loadI64($l3 + 48)));
$l1 = 1536;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 1792))) { goto B3760; }
$l6 = (F79::run(($l3 + 376) & 0xFFFFFFFF, $l1));
namespace\__storeI3216((namespace\f74(($l3 + 1816) & 0xFFFFFFFF, 2, 3665366707)), $l6);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l7 = ((int)((($l6 & 65535) !== 0))) | $l7;
continue 1;
}
B3760:
if (((($l7 & 1) === 0))) { goto B3775; }
$l1 = ($l3 + 800) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l3 + 816)) === 0))) { goto B3779; }
namespace\f85((namespace\__loadI6432U($l3 + 800)));
B3779:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l3 + 1832)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l3 + 1824)));
namespace\__storeI64($l1, (namespace\__loadI64($l3 + 1816)));
goto B3774;
B3775:
if ((((namespace\__loadI64($l3 + 1832)) === 0))) { goto B3774; }
namespace\f85((namespace\__loadI6432U($l3 + 1816)));
B3774:
$l4 = (namespace\__loadI64($l3 + 1872));
$l18 = (((32 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : 32;
$l13 = 0;
$l10 = (namespace\__loadI32($l3 + 1864));
$l11 = (namespace\__loadI32($l3 + 632));
$l8 = (namespace\__loadI64($l3 + 640));
$l14 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l11 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l4))) { goto B3819; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l6 = (namespace\__loadI32($l1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
if ((($l6 < 65536))) { continue 1; }
break;
}
$l7 = $l6 >> (16 & 31);
$l9 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l10 + (((($l9 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = $l9;
if ((($l2 === 127))) { continue 3; }
if ((($l18 === $l2))) { goto B3815; }
$l9 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l6 = (namespace\__loadI3216U($l1));
$l1 = ($l1 + 2) & 0xFFFFFFFF;
if ((($l6 !== $l7))) { continue 1; }
break;
}
if ((((63 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B3852; }
$l13 = (1 << ($l2 & 63)) | $l13;
continue 1;
B3852:
$l14 = (1 << (((\is_int($v64 = $l2 + -64) ? $v64 : namespace\__add64($l2, -64))) & 63)) | $l14;
continue 1;
}
B3819:
break;
}
namespace\f78(($l3 + 24) & 0xFFFFFFFF, 0, 0, 0, 2, 128, 0, 3665366707);
namespace\__storeI64($l3 + 1800, 0);
namespace\__storeI32($l3 + 1796, 0);
namespace\__storeI64($l3 + 1808, (namespace\__loadI64($l3 + 40)));
namespace\__storeI6432($l3 + 1792, (namespace\__loadI64($l3 + 24)));
$l1 = 128;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 256))) { goto B3872; }
$l6 = (F79::run(($l3 + 376) & 0xFFFFFFFF, $l1));
namespace\__storeI3216((namespace\f74(($l3 + 1792) & 0xFFFFFFFF, 2, 3665366707)), $l6);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B3872:
$l1 = ($l3 + 824) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l3 + 840)) === 0))) { goto B3886; }
namespace\f85((namespace\__loadI6432U($l3 + 824)));
B3886:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l3 + 1808)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l3 + 1800)));
namespace\__storeI64($l1, (namespace\__loadI64($l3 + 1792)));
if ((((namespace\__loadI64($l3 + 768)) === 0))) { goto B3899; }
namespace\f85((namespace\__loadI6432U($l3 + 752)));
B3899:
namespace\__storeI64($l21 + 16, (namespace\__loadI64($l3 + 1880)));
namespace\__storeI64($l21 + 8, (namespace\__loadI64($l3 + 1872)));
namespace\__storeI64($l21, (namespace\__loadI64($l3 + 1864)));
$l1 = ($l3 + 776) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l3 + 792)) === 0))) { goto B3913; }
namespace\f85((namespace\__loadI6432U($l3 + 776)));
B3913:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l3 + 1856)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l3 + 1848)));
namespace\__storeI64($l1, (namespace\__loadI64($l3 + 1840)));
namespace\__storeI64($l3 + 1072, $l14);
namespace\__storeI64($l3 + 1064, $l13);
namespace\__storeI328($l3 + 1159, $l5 & 1);
$t969 = namespace\__loadI64($l3 + 616);
$t970 = namespace\__loadI64($l3 + 592);
namespace\__storeI328($l3 + 1160, (int)((($t969 | $t970) !== 0)));
$t971 = namespace\__loadI32($l3 + 416);
$l2 = (namespace\__loadI64($l3 + 424));
$l5 = (($l2 === 0)) ? 1299392 : $t971;
$l10 = (namespace\__loadI3216U($l3 + 1148));
$l8 = $l10 & 65535;
$l18 = (namespace\__loadI6432U($l3 + 1112));
if ((($l18 === 0))) { goto B3812; }
$l7 = (namespace\__loadI32($l3 + 1116));
if ((($l7 < 6))) { goto B3812; }
$l13 = (\is_int($v64 = $l7 + $l18) ? $v64 : namespace\__add64($l7, $l18));
if (((($l2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B3812; }
$l1 = (namespace\f695($l5, $l2, (\is_int($v64 = $l18 + 4) ? $v64 : namespace\__add64($l18, 4))));
if (((($l1 & 65535) === 0))) { goto B3813; }
if (((($l10 & 65535) > 8192))) { goto B3813; }
$l4 = namespace\__add64(($l1 & 65535), $l18);
$l23 = (\is_int($v64 = $l4 + 4) ? $v64 : namespace\__add64($l4, 4));
if (((($l13 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B3813; }
if (($l10 & 65535)) { goto B3961; }
$l11 = 0;
goto B3960;
B3961:
$l11 = ((namespace\f272($l8, 1, 3952531833)) & 0xFFFFFFFF);
B3960:
$t986 = (((namespace\f695($l5, $l2, $l4)) & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t986 === 0) { goto B3971; } elseif ($t986 === 1) { goto B3970; } else { goto B3814; }
B3971:
$l14 = (\is_int($v64 = $l4 + 6) ? $v64 : namespace\__add64($l4, 6));
if (((($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B3814; }
$l1 = (namespace\f695($l5, $l2, (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2))));
$l4 = (namespace\f695($l5, $l2, $l23)) & 65535;
if ((namespace\__ltu64($l13, (namespace\__add64(($l4 << (1 & 63)), $l14))))) { goto B3814; }
$l9 = $l1 & 65535;
$l1 = ($l11 + ($l1 & 65535)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B3814; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B3991; }
namespace\__storeI328($l1, (namespace\f695($l5, $l2, $l14)));
B3991:
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
continue 1;
}
B3970:
$l19 = (namespace\f695($l5, $l2, (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2)))) & 65535;
if ((namespace\__ltu64($l13, (namespace\__add64(((\is_int($v64 = $l19 * 6) ? $v64 : namespace\__mul64($l19, 6))), $l23))))) { goto B3814; }
$l16 = $l10 & 65535;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l19))) { goto B3814; }
$l14 = namespace\__add64(((\is_int($v64 = $l9 * 6) ? $v64 : namespace\__mul64($l9, 6))), $l23);
$l1 = (namespace\f695($l5, $l2, $l14));
$l6 = (namespace\f695($l5, $l2, (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2))));
$l4 = ((($l6 & 65535) < $l16)) ? (namespace\__add64(($l6 & 65535), 1)) : $l8;
$l12 = namespace\__sub64($l4, ($l1 & 65535));
$l4 = ((($l4 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? 0 : $l12;
$l1 = ($l11 + ($l1 & 65535)) & 0xFFFFFFFF;
$l6 = (namespace\f695($l5, $l2, (\is_int($v64 = $l14 + 4) ? $v64 : namespace\__add64($l14, 4))));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B4025; }
namespace\__storeI328($l1, $l6);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B4025:
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B3815:
namespace\f48(1832683353, 130);
namespace\__trap();
B3814:
if ((((namespace\__loadI64($l3 + 888)) === 0))) { goto B4043; }
namespace\f85((namespace\__loadI6432U($l3 + 872)));
B4043:
namespace\__store24($l3 + 872, $l8, $l8, $l11);
B3813:
if ((($l7 < 14))) { goto B3812; }
$l1 = (namespace\f695($l5, $l2, (\is_int($v64 = $l18 + 12) ? $v64 : namespace\__add64($l18, 12))));
if (((($l1 & 65535) === 0))) { goto B3812; }
$l18 = namespace\__add64(($l1 & 65535), $l18);
$l9 = (\is_int($v64 = $l18 + 4) ? $v64 : namespace\__add64($l18, 4));
if (((($l13 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B3812; }
namespace\__storeI6432($l3 + 1124, $l18);
$l6 = (namespace\f695($l5, $l2, (\is_int($v64 = $l18 + 2) ? $v64 : namespace\__add64($l18, 2))));
if (((($l6 & 65535) === 0))) { goto B3812; }
if (((($l10 & 65535) > 4096))) { goto B3812; }
if ((namespace\__ltu64($l13, (namespace\__add64((($l6 & 65535) << (2 & 63)), $l9))))) { goto B3812; }
if (($l10 & 65535)) { goto B4075; }
$l1 = 0;
goto B4074;
B4075:
$l1 = ((namespace\f272($l8, 8, 3952531833)) & 0xFFFFFFFF);
B4074:
$l6 = $l6 & 65535;
$l14 = ((($l6 < 64)) ? $l6 : 64);
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l4))) { goto B4087; }
$t1015 = F712::run($l5, $l2, $l9);
F863::run(($l3 + 2028) & 0xFFFFFFFF, $l5, $l2, (\is_int($v64 = $l18 + $t1015) ? $v64 : namespace\__add64($l18, $t1015)), $l13, 1 << ($l4 & 63), $l1, $l8);
$l9 = (\is_int($v64 = $l9 + 4) ? $v64 : namespace\__add64($l9, 4));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B4087:
if ((((namespace\__loadI64($l3 + 912)) === 0))) { goto B4099; }
namespace\f85((namespace\__loadI6432U($l3 + 896)));
B4099:
namespace\__store24($l3 + 896, $l8, $l8, $l1);
B3812:
$l9 = (namespace\__loadI6432U($l3 + 1104));
if ((($l9 === 0))) { goto B4112; }
$l1 = (namespace\__loadI32($l3 + 1108));
if ((($l1 < 10))) { goto B4112; }
$l18 = (\is_int($v64 = $l1 + $l9) ? $v64 : namespace\__add64($l1, $l9));
if (((($l2 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B4112; }
$l4 = namespace\__add64(((namespace\f695($l5, $l2, (\is_int($v64 = $l9 + 8) ? $v64 : namespace\__add64($l9, 8)))) & 65535), $l9);
$l14 = (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2));
if (((($l18 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B4112; }
$l11 = (namespace\f695($l5, $l2, $l4));
if (((($l11 & 65535) === 0))) { goto B4112; }
$l19 = $l11 & 65535;
if ((namespace\__ltu64($l18, (namespace\__add64(($l19 << (1 & 63)), $l14))))) { goto B4112; }
namespace\f78($l3, 0, 0, 0, 4, (\is_int($v64 = $l19 * 5) ? $v64 : namespace\__mul64($l19, 5)), 0, 3952531833);
namespace\__storeI64($l3 + 2008, 0);
namespace\__storeI32($l3 + 2004, 0);
namespace\__storeI64($l3 + 2016, (namespace\__loadI64($l3 + 16)));
namespace\__storeI6432($l3 + 2000, (namespace\__loadI64($l3)));
$l14 = (namespace\f272($l19, 4, 3952531833));
$l26 = 0;
if (((((namespace\__loadI64($l3 + 760)) ^ \PHP_INT_MIN) < (33 ^ \PHP_INT_MIN)))) { goto B4146; }
$l26 = (namespace\__loadI3216U((((namespace\__loadI32($l3 + 752)) + 64) & 0xFFFFFFFF)));
B4146:
$l16 = ($l14 & 0xFFFFFFFF);
$l67 = (\is_int($v64 = $l4 + 6) ? $v64 : namespace\__add64($l4, 6));
$l66 = (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2));
$l13 = 0;
$l14 = 0;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = namespace\__add64($l66, ($l14 << (1 & 63)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === $l14))) { goto B4160; }
$l15 = (namespace\f695($l5, $l2, $l12)) & 65535;
$l23 = (\is_int($v64 = $l4 + $l15) ? $v64 : namespace\__add64($l4, $l15));
$l20 = (\is_int($v64 = $l23 + 6) ? $v64 : namespace\__add64($l23, 6));
if (((($l18 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B4169; }
$l6 = (namespace\f695($l5, $l2, $l23));
$l1 = (namespace\f695($l5, $l2, (\is_int($v64 = $l23 + 2) ? $v64 : namespace\__add64($l23, 2))));
$l70 = (namespace\f695($l5, $l2, (\is_int($v64 = $l23 + 4) ? $v64 : namespace\__add64($l23, 4)))) & 65535;
$l20 = namespace\__add64(($l70 << (1 & 63)), $l20);
if ((!(($l18 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B4168; }
B4169:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l12 = (\is_int($v64 = $l12 + 2) ? $v64 : namespace\__add64($l12, 2));
continue 1;
B4168:
break;
}
$l27 = 0;
if (((($l1 & 16) === 0))) { goto B4193; }
if ((namespace\__ltu64($l18, ((\is_int($v64 = $l20 + 2) ? $v64 : namespace\__add64($l20, 2)))))) { goto B4193; }
$l27 = (namespace\f695($l5, $l2, $l20)) & 65535;
B4193:
$l72 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l32 = $l1 & 65535;
$l77 = namespace\__divu64($l13, 5);
$l68 = (\is_int($v64 = $l67 + $l15) ? $v64 : namespace\__add64($l67, $l15));
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = namespace\__add64($l68, ($l12 << (1 & 63)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l70 === $l12))) { goto B4215; }
$t1047 = namespace\f695($l5, $l2, $l20);
F2020::run(($l3 + 1984) & 0xFFFFFFFF, $l5, $l2, $l18, 7, $l6, namespace\__add64($l23, ($t1047 & 65535)));
$l1 = (namespace\__loadI3216U($l3 + 1984));
if ((($l1 > 6))) { goto B4223; }
if ((((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 118) === 0))) { goto B4223; }
$l15 = (namespace\__loadI64($l3 + 1992));
$l69 = (\is_int($v64 = $l15 + 6) ? $v64 : namespace\__add64($l15, 6));
if (((($l69 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B4214; }
if (((($l18 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B4223; }
$l7 = (namespace\f695($l5, $l2, $l15));
if ((($l1 !== 5))) { goto B4243; }
if (((($l7 & 65535) !== 3))) { goto B4242; }
$l71 = 0;
if (((((namespace\f695($l5, $l2, (\is_int($v64 = $l15 + 2) ? $v64 : namespace\__add64($l15, 2)))) & 65535) === 0))) { goto B4239; }
if ((!namespace\__ltu64($l18, ((\is_int($v64 = $l15 + 8) ? $v64 : namespace\__add64($l15, 8)))))) { goto B4240; }
goto B4239;
B4243:
if ((($l1 !== 6))) { goto B4242; }
if (((($l7 & 65535) === 3))) { goto B4241; }
B4242:
$l69 = (\is_int($v64 = $l15 + 2) ? $v64 : namespace\__add64($l15, 2));
goto B4240;
B4241:
$l71 = 0;
$t1062 = namespace\f695($l5, $l2, (\is_int($v64 = $l15 + 2) ? $v64 : namespace\__add64($l15, 2)));
$l69 = namespace\__add64($l15, (($t1062 & 65535) << (1 & 63)));
if ((namespace\__ltu64($l18, ((\is_int($v64 = $l69 + 8) ? $v64 : namespace\__add64($l69, 8)))))) { goto B4239; }
$l69 = (\is_int($v64 = $l69 + 4) ? $v64 : namespace\__add64($l69, 4));
if (((((namespace\f695($l5, $l2, $l69)) & 65535) === 0))) { goto B4239; }
$l69 = (\is_int($v64 = $l69 + 2) ? $v64 : namespace\__add64($l69, 2));
B4240:
$t1066 = namespace\f695($l5, $l2, $l69);
$l71 = namespace\__add64($l15, ($t1066 & 65535));
B4239:
if ((($l71 === 0))) { goto B4223; }
if ((namespace\__ltu64($l18, ((\is_int($v64 = $l71 + 4) ? $v64 : namespace\__add64($l71, 4)))))) { goto B4223; }
F863::run(($l3 + 1980) & 0xFFFFFFFF, $l5, $l2, $l71, $l18, 0, 0, 0);
$l17 = (namespace\__loadI3216U($l3 + 1980));
$l21 = (namespace\__loadI3216U($l3 + 1982));
if ((($l17 > $l21))) { goto B4223; }
if (((($l13 ^ \PHP_INT_MIN) < (327675 ^ \PHP_INT_MIN)))) { goto B4222; }
B4223:
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l20 = (\is_int($v64 = $l20 + 2) ? $v64 : namespace\__add64($l20, 2));
continue 1;
B4222:
break;
}
$l31 = $l26 & 65535;
if ((($l25 | ((int)(($l31 === 0)))) & 1)) { goto B4210; }
if ((($l31 < $l17))) { goto B4212; }
if ((($l31 <= $l21))) { goto B4213; }
goto B4212;
B4215:
namespace\__storeI32((($l16 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), ((((namespace\__divu64($l13, 5)) & 0xFFFFFFFF)) & 65535) | (((($l77 & 0xFFFFFFFF)) << (16 & 31)) & 0xFFFFFFFF));
$l14 = $l72;
continue 2;
B4214:
namespace\f45(1976265916, 558);
namespace\__trap();
B4213:
if (((((int)((((F969::run($l5, $l2, $l71, $l18, $l26)) & 255) === 0))) === 0))) { goto B4211; }
B4212:
$l25 = 0;
if ((($l1 !== 6))) { goto B4210; }
if (((($l7 & 65535) !== 3))) { goto B4210; }
$l76 = (\is_int($v64 = $l15 + 2) ? $v64 : namespace\__add64($l15, 2));
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === 3))) { goto B4210; }
$l13 = (\is_int($v64 = $l76 + 2) ? $v64 : namespace\__add64($l76, 2));
if (((($l13 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN)))) { goto B4209; }
if (((($l18 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B4210; }
$l69 = (namespace\f695($l5, $l2, $l76)) & 65535;
$l76 = namespace\__add64(($l69 << (1 & 63)), $l13);
if (((($l18 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN)))) { goto B4210; }
$l31 = (int)(($l20 === 1));
$l74 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l20 = $l74;
if (($l31)) { continue 1; }
$l20 = (\is_int($v64 = $l69 + 1) ? $v64 : namespace\__add64($l69, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l69 = (\is_int($v64 = $l13 + 2) ? $v64 : namespace\__add64($l13, 2));
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
if (((((int)(($l20 === 0))) === 0))) { goto B4348; }
$l20 = $l74;
continue 2;
B4348:
$l31 = (namespace\f695($l5, $l2, $l13));
$l13 = $l69;
if (((((F969::run($l5, $l2, namespace\__add64($l15, ($l31 & 65535)), $l18, $l26)) & 255) === 0))) { continue 1; }
break;
}
break;
}
B4211:
$l25 = 1;
B4210:
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
namespace\__storeI32((namespace\f74(($l3 + 2000) & 0xFFFFFFFF, 4, 3952531833)), (($l7 << (16 & 31)) & 0xFFFFFFFF) | ((($l1 << (24 & 31)) & 0xFFFFFFFF) | $l32));
namespace\__storeI32((namespace\f74(($l3 + 2000) & 0xFFFFFFFF, 4, 3952531833)), (($l17 << (16 & 31)) & 0xFFFFFFFF) | $l21);
namespace\__storeI6432((namespace\f74(($l3 + 2000) & 0xFFFFFFFF, 4, 3952531833)), $l15);
namespace\__storeI6432((namespace\f74(($l3 + 2000) & 0xFFFFFFFF, 4, 3952531833)), $l71);
namespace\__storeI32((namespace\f74(($l3 + 2000) & 0xFFFFFFFF, 4, 3952531833)), $l27);
$l13 = (namespace\__loadI64($l3 + 2008));
continue 1;
B4209:
break;
}
break;
}
namespace\f45(1976265916, 730);
namespace\__trap();
B4160:
namespace\__storeI32($l3 + 1776, 1818847073);
namespace\__storeI64($l3 + 1768, 8245080910679927156);
namespace\__storeI64($l3 + 1760, 7882817126634450529);
namespace\__storeI64($l3 + 1752, 7598539507618770288);
$l12 = 0;
namespace\__storeI64($l3 + 1952, 0);
namespace\__storeI64($l3 + 1960, 0);
namespace\__storeI64($l3 + 1968, 0);
namespace\__storeI64($l3 + 1936, 0);
namespace\__storeI64($l3 + 1944, 0);
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 7))) { goto B4401; }
$l1 = (namespace\__loadI32((((($l3 + 1752) & 0xFFFFFFFF) + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l14 !== 5))) { goto B4409; }
namespace\__storeI32($l3 + 1932, 1667329140);
namespace\__storeI32($l3 + 1928, $l1);
F862::run(($l3 + 1896) & 0xFFFFFFFF, $l5, $l2, $l9, $l18, 1634885986, ($l3 + 1928) & 0xFFFFFFFF, 2);
goto B4408;
B4409:
namespace\__storeI32($l3 + 1924, $l1);
F862::run(($l3 + 1896) & 0xFFFFFFFF, $l5, $l2, $l9, $l18, 1634885986, ($l3 + 1924) & 0xFFFFFFFF, 1);
B4408:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l4 = (namespace\__loadI64($l3 + 1904));
$l7 = (namespace\__loadI32($l3 + 1896));
$l1 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B4426; }
$l6 = (namespace\__loadI3216U($l1));
namespace\__storeI3216((namespace\f74(($l3 + 1952) & 0xFFFFFFFF, 2, 3952531833)), $l6);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l1 = ($l1 + 2) & 0xFFFFFFFF;
continue 1;
}
B4426:
if ((((namespace\__loadI64($l3 + 1912)) === 0))) { goto B4440; }
namespace\f85($l7);
B4440:
$l12 = (namespace\__loadI64($l3 + 1960));
namespace\__storeI6416((((($l3 + 1936) & 0xFFFFFFFF) + (((($l14 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l12);
continue 1;
}
B4401:
$t1107 = namespace\__loadI3216U($l3 + 1946);
$t1108 = namespace\__loadI3216U($l3 + 1938);
if ((($t1107 <= $t1108))) { goto B4452; }
$l1 = $l10 & 65535;
if ((($l1 > 4096))) { goto B4452; }
if (($l1)) { goto B4461; }
$l6 = 0;
goto B4460;
B4461:
$l6 = ((namespace\f272($l8, 8, 3952531833)) & 0xFFFFFFFF);
B4460:
$l17 = ((namespace\__loadI32($l3 + 2000)) + 12) & 0xFFFFFFFF;
$l23 = 0;
$l7 = (namespace\__loadI32($l3 + 1952));
$l10 = $l11 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l23;
if ((($l9 === $l12))) { goto B4476; }
$l23 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l1 = (namespace\__loadI3216U((($l7 + (((($l9 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l10 <= $l1))) { continue 1; }
$l11 = (namespace\__loadI32((($l16 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l1 = $l11 >> (16 & 31);
$l11 = $l11 & 65535;
$l20 = $l1;
$l4 = namespace\__sub64((((($l1 > $l11)) ? $l1 : $l11)), $l20);
$l14 = 1 << ($l9 & 63);
$l1 = ($l17 + ((($l1 * 20) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = namespace\__add64(((\is_int($v64 = $l20 * 5) ? $v64 : namespace\__mul64($l20, 5))), 3);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { continue 2; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B4111; }
$t1121 = namespace\__loadI6432U($l1);
F863::run(($l3 + 1892) & 0xFFFFFFFF, $l5, $l2, $t1121, $l18, $l14, $l6, $l8);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l9 = (\is_int($v64 = $l9 + 5) ? $v64 : namespace\__add64($l9, 5));
$l1 = ($l1 + 20) & 0xFFFFFFFF;
continue 1;
}
break;
}
B4476:
if ((((namespace\__loadI64($l3 + 1008)) === 0))) { goto B4512; }
namespace\f85((namespace\__loadI6432U($l3 + 992)));
B4512:
namespace\__store24($l3 + 992, $l8, $l8, $l6);
B4452:
namespace\__storeI328($l3 + 1161, $l25 & 1);
$l1 = ($l3 + 920) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l3 + 936)) === 0))) { goto B4526; }
namespace\f85((namespace\__loadI6432U($l3 + 920)));
B4526:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l3 + 2016)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l3 + 2008)));
namespace\__storeI64($l1, (namespace\__loadI64($l3 + 2000)));
if ((((namespace\__loadI64($l3 + 960)) === 0))) { goto B4539; }
namespace\f85((namespace\__loadI6432U($l3 + 944)));
B4539:
namespace\__store24($l3 + 944, $l19, $l19, $l16);
$l1 = ($l3 + 968) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l3 + 984)) === 0))) { goto B4551; }
namespace\f85((namespace\__loadI6432U($l3 + 968)));
B4551:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l3 + 1968)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l3 + 1960)));
namespace\__storeI64($l1, (namespace\__loadI64($l3 + 1952)));
namespace\__storeI64($l28, (namespace\__loadI64($l3 + 1936)));
namespace\__storeI64($l28 + 8, (namespace\__loadI64($l3 + 1944)));
B4112:
F1946::run(($l3 + 1752) & 0xFFFFFFFF, ($l3 + 376) & 0xFFFFFFFF, 1953396077);
if ((((namespace\__loadI64($l3 + 696)) === 0))) { goto B4570; }
namespace\f85((namespace\__loadI6432U($l3 + 680)));
B4570:
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l3 + 1768)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l3 + 1760)));
namespace\__storeI64($l22, (namespace\__loadI64($l3 + 1752)));
F1946::run(($l3 + 2000) & 0xFFFFFFFF, ($l3 + 376) & 0xFFFFFFFF, 1718772067);
$l1 = ($l3 + 704) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l3 + 720)) === 0))) { goto B4585; }
namespace\f85((namespace\__loadI6432U($l3 + 704)));
B4585:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l3 + 2016)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l3 + 2008)));
namespace\__storeI64($l1, (namespace\__loadI64($l3 + 2000)));
namespace\__copy($__bloodpdfEngineM, $l24, ($l3 + 376) & 0xFFFFFFFF, 792);
$l6 = 0;
goto B105;
B4111:
namespace\f48(1976265916, 1028);
namespace\__trap();
B1384:
if ((((namespace\__loadI64($l3 + 1632)) < 1))) { goto B4605; }
namespace\f64(($l3 + 1616) & 0xFFFFFFFF);
B4605:
if ((((namespace\__loadI64($l3 + 1656)) < 1))) { goto B4611; }
namespace\f64(($l3 + 1640) & 0xFFFFFFFF);
B4611:
if ((((namespace\__loadI64($l3 + 1720)) === 0))) { goto B4617; }
namespace\f85($l10);
B4617:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B4623; }
namespace\f85($l17);
B4623:
namespace\__store24($l0 + 8, 0, 26, 1059028);
$l6 = 1;
B105:
namespace\__storeI328($l0, $l6);
$__bloodpdfEngineG0 = ($l3 + 2032) & 0xFFFFFFFF;
}
}
