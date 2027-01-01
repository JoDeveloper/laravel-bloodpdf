<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F255 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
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
$l55 = 0.0;
$l56 = 0;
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
$l2 = ($__bloodpdfEngineG0 - 1968) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__storeI32($l2 + 1528, 0);
namespace\__storeI64($l2 + 1520, 0);
namespace\__storeI64($l2 + 1512, 0);
namespace\__storeI64($l2 + 1488, 0);
namespace\__storeI64($l2 + 1496, 0);
namespace\__storeI32($l2 + 1504, 0);
namespace\__storeI64($l2 + 1320, 0);
namespace\__storeI64($l2 + 1328, 0);
namespace\__storeI64($l2 + 1336, 0);
namespace\__storeI64($l2 + 1272, 0);
namespace\__storeI64($l2 + 1280, 0);
namespace\__storeI64($l2 + 1288, 0);
namespace\__fill($__bloodpdfEngineM, ($l2 + 1176) & 0xFFFFFFFF, 0, 48);
$l3 = (namespace\__loadI32($l1));
$l4 = (namespace\__loadI64($l1 + 8));
if (((($l4 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B104; }
$l5 = (F256::run($l3, $l4, 0));
if ((($l5 === 2001684018))) { goto B112; }
if ((($l5 === 2001684038))) { goto B117; }
$l6 = $l3;
goto B109;
B117:
$l7 = 0;
$l8 = 0;
if ((!(($l4 ^ \PHP_INT_MIN) < (44 ^ \PHP_INT_MIN)))) { goto B125; }
$l5 = 1050701;
$l9 = 19;
goto B110;
B125:
$l10 = (F256::run($l3, $l4, 4));
if ((($l10 === 65536))) { goto B132; }
if ((($l10 !== 1330926671))) { goto B137; }
$l5 = 1089651;
$l9 = 79;
goto B110;
B137:
if ((($l10 === 1953658213))) { goto B132; }
if ((($l10 !== 1953784678))) { goto B111; }
$l5 = 1059818;
$l9 = 52;
goto B110;
B132:
$t12 = F256::run($l3, $l4, 8);
if ((($l4 === $t12))) { goto B152; }
$l5 = 1057452;
$l9 = 36;
goto B110;
B152:
$l11 = (namespace\f257($l3, $l4, 12));
if (((((($l11 + 4294967039) & 0xFFFFFFFF) & 65535) >= 65280))) { goto B160; }
$l5 = 1050973;
$l9 = 24;
goto B110;
B160:
if (((((namespace\f257($l3, $l4, 14)) & 65535) === 0))) { goto B169; }
$l5 = 1059613;
$l9 = 27;
goto B110;
B169:
$l12 = $l11 & 65535;
$l13 = (\is_int($v64 = $l12 * 20) ? $v64 : namespace\__mul64($l12, 20));
$l14 = (\is_int($v64 = $l13 + 44) ? $v64 : namespace\__add64($l13, 44));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B177; }
$l5 = 1049911;
$l9 = 30;
goto B110;
B177:
$l15 = (F256::run($l3, $l4, 16));
if ((($l15 <= 67108864))) { goto B187; }
$l5 = 1051674;
$l9 = 39;
goto B110;
B187:
$l16 = (F256::run($l3, $l4, 24));
$l9 = 28;
$l6 = (F256::run($l3, $l4, 28));
$l5 = (F256::run($l3, $l4, 32));
if (($l16)) { goto B204; }
if (((($l5 | $l6) === 0))) { goto B203; }
$l5 = 1054072;
goto B110;
B204:
$l5 = 1053323;
$l9 = 33;
$l17 = $l16;
if (((($l17 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B110; }
if ((($l6 === 0))) { goto B110; }
if (((($l4 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B110; }
if ((namespace\__ltu64(((\is_int($v64 = $l4 - $l17) ? $v64 : namespace\__sub64($l4, $l17))), $l6))) { goto B110; }
B203:
$l16 = (F256::run($l3, $l4, 36));
$l6 = (F256::run($l3, $l4, 40));
if (($l16)) { goto B229; }
if ((($l6 === 0))) { goto B228; }
$l5 = 1054008;
$l9 = 33;
goto B110;
B229:
$l5 = 1053290;
$l9 = 32;
$l17 = $l16;
if (((($l17 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B110; }
if ((($l6 === 0))) { goto B110; }
if (((($l4 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B110; }
if ((namespace\__ltu64(((\is_int($v64 = $l4 - $l17) ? $v64 : namespace\__sub64($l4, $l17))), $l6))) { goto B110; }
B228:
$l18 = $l15;
$l6 = 0;
$l17 = 0;
$l19 = ($l12 << (4 & 63)) | 12;
$l20 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l17))) { goto B255; }
$l7 = 0;
$l8 = 0;
$l16 = (F256::run($l3, $l4, (\is_int($v64 = $l17 + 44) ? $v64 : namespace\__add64($l17, 44))));
if ((($l17 === 0))) { goto B264; }
if ((($l16 > $l6))) { goto B264; }
$l5 = 1059766;
$l9 = 51;
goto B110;
B264:
$l6 = (F256::run($l3, $l4, (\is_int($v64 = $l17 + 48) ? $v64 : namespace\__add64($l17, 48))));
$l15 = (F256::run($l3, $l4, (\is_int($v64 = $l17 + 52) ? $v64 : namespace\__add64($l17, 52))));
$l21 = (F256::run($l3, $l4, (\is_int($v64 = $l17 + 56) ? $v64 : namespace\__add64($l17, 56))));
if ((($l15 <= $l21))) { goto B275; }
$l5 = 1056493;
$l9 = 49;
goto B110;
B275:
$l5 = 1059661;
$l9 = 32;
$l22 = $l6;
if (((($l22 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B110; }
$l8 = 0;
if (((($l22 & 3) !== 0))) { goto B110; }
if (((($l4 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B110; }
if ((namespace\__ltu64(((\is_int($v64 = $l4 - $l22) ? $v64 : namespace\__sub64($l4, $l22))), $l15))) { goto B110; }
$l5 = 1051714;
$l9 = 43;
$l22 = ((\is_int($v64 = $l21 + 3) ? $v64 : namespace\__add64($l21, 3))) & 8589934588;
if ((((67108864 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B110; }
$l17 = (\is_int($v64 = $l17 + 20) ? $v64 : namespace\__add64($l17, 20));
$l6 = $l16;
$l20 = (\is_int($v64 = $l20 + $l22) ? $v64 : namespace\__add64($l20, $l22));
if ((!((67108864 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { continue 1; }
goto B110;
}
B255:
if ((($l20 === $l18))) { goto B311; }
$l5 = 1056858;
$l7 = 0;
$l8 = 0;
$l9 = 27;
goto B110;
B311:
$l5 = 0;
$l6 = $l11 & 65535;
$l7 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = ($l7 << (1 & 31)) & 0xFFFFFFFF;
if (((($l16 & 65534) > $l6))) { goto B324; }
$l5 = (($l5 & 65535) + 1) & 0xFFFFFFFF;
if (((($l5 & 65535) !== $l5))) { goto B323; }
$l7 = $l16;
continue 1;
}
B324:
if (((($l7 & 65535) >= 4096))) { goto B337; }
$l16 = ($l7 << (4 & 31)) & 0xFFFFFFFF;
$l7 = (((($l11 << (4 & 31)) & 0xFFFFFFFF) & 65520) - ($l16 & 65520)) & 0xFFFFFFFF;
if (((($l7 & 65520) !== $l7))) { goto B340; }
namespace\f97(($l2 + 1936) & 0xFFFFFFFF, $l18);
F258::run(($l2 + 1936) & 0xFFFFFFFF, $l10);
F259::run(($l2 + 1936) & 0xFFFFFFFF, $l11);
F259::run(($l2 + 1936) & 0xFFFFFFFF, $l16);
F259::run(($l2 + 1936) & 0xFFFFFFFF, $l5);
F259::run(($l2 + 1936) & 0xFFFFFFFF, $l7);
$l17 = (\is_int($v64 = $l12 * 20) ? $v64 : namespace\__mul64($l12, 20));
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 !== $l9))) { goto B355; }
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l12))) { goto B364; }
$l8 = (\is_int($v64 = $l9 * 20) ? $v64 : namespace\__mul64($l9, 20));
$l5 = (F256::run($l3, $l4, (\is_int($v64 = $l8 + 48) ? $v64 : namespace\__add64($l8, 48))));
$l7 = (F256::run($l3, $l4, (\is_int($v64 = $l8 + 52) ? $v64 : namespace\__add64($l8, 52))));
$l10 = (F256::run($l3, $l4, (\is_int($v64 = $l8 + 56) ? $v64 : namespace\__add64($l8, 56))));
$l8 = $l7;
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l8 + $l5) ? $v64 : namespace\__add64($l8, $l5)))))) { goto B363; }
$l5 = ($l3 + $l5) & 0xFFFFFFFF;
if ((($l7 >= $l10))) { goto B362; }
$l17 = $l10;
F260::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l8, $l17);
$l5 = (namespace\__loadI32($l2 + 1696));
if (((namespace\__loadI328U($l2 + 1688)))) { goto B385; }
$l8 = (namespace\__loadI64($l2 + 1712));
if ((((namespace\__loadI64($l2 + 1704)) === $l17))) { goto B384; }
if ((($l8 === 0))) { goto B394; }
namespace\f85($l5);
B394:
$l5 = 1056820;
$l7 = 0;
$l9 = 37;
$l8 = 0;
if ((((namespace\__loadI64($l2 + 1952)) === 0))) { goto B110; }
namespace\f85((namespace\__loadI6432U($l2 + 1936)));
goto B110;
B385:
$l8 = (namespace\__loadI64($l2 + 1712));
$l9 = (namespace\__loadI64($l2 + 1704));
$l7 = (namespace\__loadI32($l2 + 1700));
if ((((namespace\__loadI64($l2 + 1952)) === 0))) { goto B110; }
namespace\f85((namespace\__loadI6432U($l2 + 1936)));
goto B110;
B384:
F213::run(($l2 + 1936) & 0xFFFFFFFF, $l5, $l17);
if ((($l8 === 0))) { goto B361; }
namespace\f85($l5);
goto B361;
B364:
$l9 = (namespace\__loadI64($l2 + 1952));
$l4 = (namespace\__loadI64($l2 + 1944));
$l5 = (namespace\__loadI32($l2 + 1940));
$l6 = (namespace\__loadI32($l2 + 1936));
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B437; }
namespace\f85($l3);
B437:
namespace\__storeI64($l1 + 16, $l9);
namespace\__storeI64($l1 + 8, $l4);
namespace\__storeI32($l1 + 4, $l5);
namespace\__storeI32($l1, $l6);
goto B109;
B363:
namespace\f48(100968852, 493);
namespace\__trap();
B362:
F213::run(($l2 + 1936) & 0xFFFFFFFF, $l5, $l8);
B361:
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((namespace\__loadI328U($l2 + 1944)) & 3) === 0))) { continue 2; }
namespace\f99(($l2 + 1936) & 0xFFFFFFFF, 0);
continue 1;
}
break;
}
B355:
$l7 = (F256::run($l3, $l4, (\is_int($v64 = $l9 + 44) ? $v64 : namespace\__add64($l9, 44))));
$l5 = (F256::run($l3, $l4, (\is_int($v64 = $l9 + 56) ? $v64 : namespace\__add64($l9, 56))));
$l10 = (F256::run($l3, $l4, (\is_int($v64 = $l9 + 60) ? $v64 : namespace\__add64($l9, 60))));
F258::run(($l2 + 1936) & 0xFFFFFFFF, $l7);
F258::run(($l2 + 1936) & 0xFFFFFFFF, $l10);
F258::run(($l2 + 1936) & 0xFFFFFFFF, ($l19 & 0xFFFFFFFF));
F258::run(($l2 + 1936) & 0xFFFFFFFF, $l5);
$l8 = namespace\__add64($l19, (((\is_int($v64 = $l5 + 3) ? $v64 : namespace\__add64($l5, 3))) & 8589934588));
if (((($l8 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B476; }
$l9 = (\is_int($v64 = $l9 + 20) ? $v64 : namespace\__add64($l9, 20));
$l19 = $l8;
continue 1;
B476:
break;
}
namespace\f45(100968852, 454);
namespace\__trap();
B340:
namespace\f45(100968852, 382);
namespace\__trap();
B337:
namespace\f45(100968852, 378);
namespace\__trap();
B323:
namespace\f45(100968852, 371);
namespace\__trap();
B112:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B498; }
namespace\f85($l3);
B498:
namespace\__store24($l0 + 8, 0, 65, 1089404);
$l5 = 1;
goto B102;
B111:
$l5 = 1089579;
$l9 = 43;
B110:
namespace\__storeI64($l0 + 24, $l8);
namespace\__storeI64($l0 + 16, $l9);
namespace\__storeI32($l0 + 12, $l7);
namespace\__storeI32($l0 + 8, $l5);
$l5 = 1;
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B102; }
namespace\f85($l3);
goto B102;
B109:
if ((((11 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B103; }
$l3 = $l6;
B104:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B529; }
namespace\f85($l3);
B529:
namespace\__store24($l0 + 8, 0, 18, 1050682);
$l5 = 1;
goto B102;
B103:
$l3 = (F256::run($l6, $l4, 0));
if ((($l3 === 65536))) { goto B542; }
if ((($l3 === 1953658213))) { goto B542; }
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B549; }
namespace\f85($l6);
B549:
namespace\__store24($l0 + 8, 0, 49, 1089529);
$l5 = 1;
goto B102;
B542:
$l3 = (namespace\f257($l6, $l4, 4));
$l8 = $l3 & 65535;
$l17 = $l8 << (4 & 63);
if ((!namespace\__ltu64($l4, ($l17 | 12)))) { goto B562; }
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B569; }
namespace\f85($l6);
B569:
namespace\__store24($l0 + 8, 0, 29, 1049881);
$l5 = 1;
goto B102;
B562:
$l7 = (int)(($l4 === 0));
$l9 = 0;
$l5 = 0;
$l14 = 0;
if (((($l3 & 65535) === 0))) { goto B586; }
namespace\f78(($l2 + 264) & 0xFFFFFFFF, 0, 0, 0, 16, $l8, 0, 2977779443);
$l5 = (namespace\__loadI32($l2 + 264));
$l14 = (namespace\__loadI64($l2 + 280));
B586:
$l15 = ($l0 + 8) & 0xFFFFFFFF;
$l23 = ($l2 + 496) & 0xFFFFFFFF;
$l24 = ($l2 + 472) & 0xFFFFFFFF;
$l25 = ($l2 + 448) & 0xFFFFFFFF;
$l26 = ($l2 + 616) & 0xFFFFFFFF;
$l27 = ($l2 + 1064) & 0xFFFFFFFF;
$l21 = ($l2 + 688) & 0xFFFFFFFF;
$l3 = ($l7) ? 1299072 : $l6;
namespace\__store24($l2 + 1640, $l14, 0, $l5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l9))) { goto B607; }
$l10 = (F256::run($l3, $l4, (\is_int($v64 = $l9 + 12) ? $v64 : namespace\__add64($l9, 12))));
$l8 = (\is_int($v64 = $l9 + 16) ? $v64 : namespace\__add64($l9, 16));
$l11 = (F256::run($l3, $l4, $l8));
$l7 = (F256::run($l3, $l4, (\is_int($v64 = $l9 + 20) ? $v64 : namespace\__add64($l9, 20))));
$l16 = (F256::run($l3, $l4, (\is_int($v64 = $l9 + 24) ? $v64 : namespace\__add64($l9, 24))));
if ((!namespace\__ltu64($l4, ((\is_int($v64 = $l16 + $l7) ? $v64 : namespace\__add64($l16, $l7)))))) { goto B619; }
if ((((namespace\__loadI64($l2 + 1656)) === 0))) { goto B624; }
namespace\f85((namespace\__loadI6432U($l2 + 1640)));
B624:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B631; }
namespace\f85($l6);
B631:
namespace\__store24($l0 + 8, 0, 41, 1057410);
$l5 = 1;
goto B102;
B619:
$l5 = (namespace\f74(($l2 + 1640) & 0xFFFFFFFF, 16, 2977779443));
namespace\__storeI32($l5 + 12, $l16);
namespace\__storeI32($l5 + 8, $l7);
namespace\__storeI32($l5 + 4, $l11);
namespace\__storeI32($l5, $l10);
$l9 = $l8;
continue 1;
}
B607:
$l10 = (namespace\__loadI32($l2 + 1640));
$l9 = (namespace\__loadI64($l2 + 1648));
$l5 = (($l9 === 0)) ? 1299072 : $l10;
F261::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1751474532);
if (((namespace\__loadI328U($l2 + 1688)))) { goto B668; }
$l7 = (namespace\__loadI32($l2 + 1708));
$l8 = (namespace\__loadI6432U($l2 + 1704));
F261::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1751672161);
if (((namespace\__loadI328U($l2 + 1688)))) { goto B667; }
$l11 = (namespace\__loadI32($l2 + 1708));
$l17 = (namespace\__loadI6432U($l2 + 1704));
F261::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1835104368);
if (((namespace\__loadI328U($l2 + 1688)))) { goto B666; }
$l16 = (namespace\__loadI32($l2 + 1708));
$l14 = (namespace\__loadI6432U($l2 + 1704));
F261::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1752003704);
if (((namespace\__loadI328U($l2 + 1688)))) { goto B665; }
$l28 = (namespace\__loadI32($l2 + 1708));
$l29 = (namespace\__loadI32($l2 + 1704));
F261::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1668112752);
if (((namespace\__loadI328U($l2 + 1688)))) { goto B664; }
$l30 = (namespace\__loadI32($l2 + 1708));
$l13 = (namespace\__loadI6432U($l2 + 1704));
F261::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1819239265);
if (((namespace\__loadI328U($l2 + 1688)))) { goto B663; }
$l31 = (namespace\__loadI32($l2 + 1708));
$l32 = (namespace\__loadI32($l2 + 1704));
F261::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1735162214);
if (((namespace\__loadI328U($l2 + 1688)))) { goto B662; }
if ((($l7 < 54))) { goto B661; }
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l8 + 54) ? $v64 : namespace\__add64($l8, 54)))))) { goto B661; }
$l33 = (namespace\__loadI32($l2 + 1708));
$l34 = (namespace\__loadI32($l2 + 1704));
$l35 = (namespace\f257($l6, $l4, (\is_int($v64 = $l8 + 18) ? $v64 : namespace\__add64($l8, 18))));
if (($l35 & 65535)) { goto B660; }
if ((((namespace\__loadI64($l2 + 1656)) === 0))) { goto B732; }
namespace\f85($l10);
B732:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B738; }
namespace\f85($l6);
B738:
namespace\__store24($l0 + 8, 0, 26, 1088920);
$l5 = 1;
goto B102;
B668:
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l2 + 1712)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l2 + 1704)));
namespace\__storeI64($l15, (namespace\__loadI64($l2 + 1696)));
if ((((namespace\__loadI64($l2 + 1656)) === 0))) { goto B757; }
namespace\f85($l10);
B757:
$l5 = 1;
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B102; }
namespace\f85($l6);
goto B102;
B667:
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l2 + 1712)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l2 + 1704)));
namespace\__storeI64($l15, (namespace\__loadI64($l2 + 1696)));
if ((((namespace\__loadI64($l2 + 1656)) === 0))) { goto B776; }
namespace\f85($l10);
B776:
$l5 = 1;
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B102; }
namespace\f85($l6);
goto B102;
B666:
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l2 + 1712)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l2 + 1704)));
namespace\__storeI64($l15, (namespace\__loadI64($l2 + 1696)));
if ((((namespace\__loadI64($l2 + 1656)) === 0))) { goto B795; }
namespace\f85($l10);
B795:
$l5 = 1;
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B102; }
namespace\f85($l6);
goto B102;
B665:
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l2 + 1712)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l2 + 1704)));
namespace\__storeI64($l15, (namespace\__loadI64($l2 + 1696)));
if ((((namespace\__loadI64($l2 + 1656)) === 0))) { goto B814; }
namespace\f85($l10);
B814:
$l5 = 1;
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B102; }
namespace\f85($l6);
goto B102;
B664:
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l2 + 1712)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l2 + 1704)));
namespace\__storeI64($l15, (namespace\__loadI64($l2 + 1696)));
if ((((namespace\__loadI64($l2 + 1656)) === 0))) { goto B833; }
namespace\f85($l10);
B833:
$l5 = 1;
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B102; }
namespace\f85($l6);
goto B102;
B663:
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l2 + 1712)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l2 + 1704)));
namespace\__storeI64($l15, (namespace\__loadI64($l2 + 1696)));
if ((((namespace\__loadI64($l2 + 1656)) === 0))) { goto B852; }
namespace\f85($l10);
B852:
$l5 = 1;
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B102; }
namespace\f85($l6);
goto B102;
B662:
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l2 + 1712)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l2 + 1704)));
namespace\__storeI64($l15, (namespace\__loadI64($l2 + 1696)));
if ((((namespace\__loadI64($l2 + 1656)) === 0))) { goto B871; }
namespace\f85($l10);
B871:
$l5 = 1;
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B102; }
namespace\f85($l6);
goto B102;
B661:
if ((((namespace\__loadI64($l2 + 1656)) === 0))) { goto B884; }
namespace\f85($l10);
B884:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B890; }
namespace\f85($l6);
B890:
namespace\__store24($l0 + 8, 0, 26, 1058850);
$l5 = 1;
goto B102;
B660:
$l36 = (F262::run($l6, $l4, (\is_int($v64 = $l8 + 36) ? $v64 : namespace\__add64($l8, 36))));
$l37 = (F262::run($l6, $l4, (\is_int($v64 = $l8 + 38) ? $v64 : namespace\__add64($l8, 38))));
$l38 = (F262::run($l6, $l4, (\is_int($v64 = $l8 + 40) ? $v64 : namespace\__add64($l8, 40))));
$l39 = (F262::run($l6, $l4, (\is_int($v64 = $l8 + 42) ? $v64 : namespace\__add64($l8, 42))));
$l7 = (namespace\f257($l6, $l4, (\is_int($v64 = $l8 + 44) ? $v64 : namespace\__add64($l8, 44))));
$l40 = (F262::run($l6, $l4, (\is_int($v64 = $l8 + 50) ? $v64 : namespace\__add64($l8, 50))));
if (((($l40 & 65535) < 2))) { goto B913; }
if ((((namespace\__loadI64($l2 + 1656)) === 0))) { goto B918; }
namespace\f85($l10);
B918:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B924; }
namespace\f85($l6);
B924:
namespace\__store24($l0 + 8, 0, 28, 1052342);
$l5 = 1;
goto B102;
B913:
if ((($l11 < 36))) { goto B939; }
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l17 + 36) ? $v64 : namespace\__add64($l17, 36)))))) { goto B939; }
$l41 = (F262::run($l6, $l4, (\is_int($v64 = $l17 + 4) ? $v64 : namespace\__add64($l17, 4))));
$l42 = (F262::run($l6, $l4, (\is_int($v64 = $l17 + 6) ? $v64 : namespace\__add64($l17, 6))));
$l43 = (F262::run($l6, $l4, (\is_int($v64 = $l17 + 8) ? $v64 : namespace\__add64($l17, 8))));
$l44 = (namespace\f257($l6, $l4, (\is_int($v64 = $l17 + 34) ? $v64 : namespace\__add64($l17, 34))));
if ((($l16 < 6))) { goto B938; }
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l14 + 6) ? $v64 : namespace\__add64($l14, 6)))))) { goto B938; }
$l45 = (namespace\f257($l6, $l4, (\is_int($v64 = $l14 + 4) ? $v64 : namespace\__add64($l14, 4))));
if (($l45 & 65535)) { goto B937; }
if ((((namespace\__loadI64($l2 + 1656)) === 0))) { goto B960; }
namespace\f85($l10);
B960:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B966; }
namespace\f85($l6);
B966:
namespace\__store24($l0 + 8, 0, 16, 1053094);
$l5 = 1;
goto B102;
B939:
if ((((namespace\__loadI64($l2 + 1656)) === 0))) { goto B979; }
namespace\f85($l10);
B979:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B985; }
namespace\f85($l6);
B985:
namespace\__store24($l0 + 8, 0, 26, 1058877);
$l5 = 1;
goto B102;
B938:
if ((((namespace\__loadI64($l2 + 1656)) === 0))) { goto B998; }
namespace\f85($l10);
B998:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B1004; }
namespace\f85($l6);
B1004:
namespace\__store24($l0 + 8, 0, 26, 1058823);
$l5 = 1;
goto B102;
B937:
F263::run(($l2 + 1620) & 0xFFFFFFFF, $l5, $l9, 1330851634);
$l11 = $l7 & 1;
$l46 = ($l11) ? 130 : 80;
$l47 = ($l11) ? 700 : 400;
$l48 = $l7 & 2;
$l7 = namespace\__s16_32($l41 & 65535);
$l49 = namespace\__divs32($l7, 2);
$l50 = namespace\__divs32(((($l7 * 7) & 0xFFFFFFFF)), 10);
if ((((namespace\__loadI328U($l2 + 1620)) !== 1))) { goto B1025; }
$l7 = (namespace\__loadI32($l2 + 1636));
if ((($l7 < 78))) { goto B1025; }
$l8 = (namespace\__loadI6432U($l2 + 1632));
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l8 + $l7) ? $v64 : namespace\__add64($l8, $l7)))))) { goto B1025; }
$l51 = (namespace\f257($l6, $l4, $l8));
$l11 = (namespace\f257($l6, $l4, (\is_int($v64 = $l8 + 4) ? $v64 : namespace\__add64($l8, 4))));
$l11 = ((((($l11 + 4294967196) & 0xFFFFFFFF) & 65535) < 901)) ? $l11 : $l47;
$l16 = $l11 & 65535;
$l52 = (namespace\f257($l6, $l4, (\is_int($v64 = $l8 + 62) ? $v64 : namespace\__add64($l8, 62))));
$l47 = (($l52 & 32) >> (5 & 31)) ? ((($l16 < 600)) ? 700 : $l11) : $l11;
$l46 = (($l16 > 599)) ? 135 : $l46;
$l48 = ($l52 & 1) | $l48;
if ((($l7 < 90))) { goto B1025; }
if (((($l51 & 65535) < 2))) { goto B1025; }
$l7 = (F262::run($l6, $l4, (\is_int($v64 = $l8 + 86) ? $v64 : namespace\__add64($l8, 86))));
$l49 = ((namespace\__s32((namespace\__s16_32($l7 & 65535))) > namespace\__s32(0))) ? $l7 : $l49;
$l7 = (F262::run($l6, $l4, (\is_int($v64 = $l8 + 88) ? $v64 : namespace\__add64($l8, 88))));
$l50 = ((namespace\__s32((namespace\__s16_32($l7 & 65535))) > namespace\__s32(0))) ? $l7 : $l50;
B1025:
F263::run(($l2 + 1600) & 0xFFFFFFFF, $l5, $l9, 1886352244);
$l7 = $l35 & 65535;
$l53 = namespace\__divu(((($l7 * 6) & 0xFFFFFFFF)), 100);
$l54 = (0 - (namespace\__divu($l7, 10))) & 0xFFFFFFFF;
$l55 = 0.0;
$l56 = 32;
if ((((namespace\__loadI328U($l2 + 1600)) !== 1))) { goto B1065; }
if ((((namespace\__loadI32($l2 + 1616)) < 16))) { goto B1065; }
$l8 = (namespace\__loadI6432U($l2 + 1612));
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l8 + 16) ? $v64 : namespace\__add64($l8, 16)))))) { goto B1065; }
$l7 = (F256::run($l6, $l4, (\is_int($v64 = $l8 + 4) ? $v64 : namespace\__add64($l8, 4))));
$l11 = (F262::run($l6, $l4, (\is_int($v64 = $l8 + 8) ? $v64 : namespace\__add64($l8, 8))));
$l54 = ($l11 & 65535) ? $l11 : $l54;
$l11 = (F262::run($l6, $l4, (\is_int($v64 = $l8 + 10) ? $v64 : namespace\__add64($l8, 10))));
$l53 = ((namespace\__s32((namespace\__s16_32($l11 & 65535))) > namespace\__s32(0))) ? $l11 : $l53;
$l56 = ((F256::run($l6, $l4, (\is_int($v64 = $l8 + 12) ? $v64 : namespace\__add64($l8, 12))))) ? 33 : 32;
$l55 = ((float)($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7)) * (1.52587890625E-5);
B1065:
namespace\__storeI64($l2 + 1580, 0);
namespace\__storeI32($l2 + 1576, 1097744);
namespace\__storeI64($l2 + 1588, 0);
namespace\__storeI32($l2 + 1596, 0);
namespace\__storeI64($l2 + 1556, 0);
namespace\__storeI32($l2 + 1552, 1097744);
namespace\__storeI64($l2 + 1564, 0);
namespace\__storeI32($l2 + 1572, 0);
F263::run(($l2 + 1532) & 0xFFFFFFFF, $l5, $l9, 1851878757);
if ((((namespace\__loadI328U($l2 + 1532)) !== 1))) { goto B1097; }
$l57 = (($l2 + 1552) & 0xFFFFFFFF) | 4;
$l58 = (($l2 + 1576) & 0xFFFFFFFF) | 4;
$l17 = (namespace\__loadI6432U($l2 + 1548));
if (((($l17 ^ \PHP_INT_MIN) < (6 ^ \PHP_INT_MIN)))) { goto B1104; }
$l11 = (namespace\__loadI32($l2 + 1544));
$l8 = $l11;
$l22 = (\is_int($v64 = $l17 + $l8) ? $v64 : namespace\__add64($l17, $l8));
if (((($l4 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B1104; }
$l16 = (namespace\f257($l6, $l4, (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2))));
$l7 = (namespace\f257($l6, $l4, (\is_int($v64 = $l8 + 4) ? $v64 : namespace\__add64($l8, 4))));
namespace\__storeI64($l2 + 1692, 0);
namespace\__storeI32($l2 + 1688, 1097744);
namespace\__storeI64($l2 + 1700, 0);
namespace\__storeI32($l2 + 1708, 0);
namespace\__storeI64($l2 + 1940, 0);
namespace\__storeI32($l2 + 1936, 1097744);
namespace\__storeI64($l2 + 1948, 0);
namespace\__storeI32($l2 + 1956, 0);
$l19 = (\is_int($v64 = $l8 + 6) ? $v64 : namespace\__add64($l8, 6));
$l12 = $l16 & 65535;
$l59 = ($l6 + (($l11 + ($l7 & 65535)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l20 = namespace\__add64(($l7 & 65535), $l8);
$l60 = (($l2 + 1888) & 0xFFFFFFFF) | 4;
$l61 = (($l2 + 1936) & 0xFFFFFFFF) | 4;
$l62 = (($l2 + 1688) & 0xFFFFFFFF) | 4;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l12))) { goto B1135; }
$l8 = namespace\__add64($l19, ((\is_int($v64 = $l17 * 12) ? $v64 : namespace\__mul64($l17, 12))));
if ((namespace\__ltu64($l22, ((\is_int($v64 = $l8 + 12) ? $v64 : namespace\__add64($l8, 12)))))) { goto B1135; }
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$l16 = (namespace\f257($l6, $l4, $l8));
$l52 = (namespace\f257($l6, $l4, (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2))));
$l11 = (namespace\f257($l6, $l4, (\is_int($v64 = $l8 + 6) ? $v64 : namespace\__add64($l8, 6))));
$l7 = (namespace\f257($l6, $l4, (\is_int($v64 = $l8 + 8) ? $v64 : namespace\__add64($l8, 8))));
$l51 = (namespace\f257($l6, $l4, (\is_int($v64 = $l8 + 10) ? $v64 : namespace\__add64($l8, 10))));
$l14 = namespace\__add64($l20, ($l51 & 65535));
$l8 = $l7 & 65535;
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l14 + $l8) ? $v64 : namespace\__add64($l14, $l8)))))) { continue 1; }
$l63 = $l11 & 65535;
$l64 = (int)(($l63 === 6));
if (($l64)) { goto B1158; }
if ((($l63 !== 1))) { continue 1; }
B1158:
$l7 = $l16 & 65535;
$l16 = (int)(($l7 === 3));
if (($l16)) { goto B1170; }
if (($l7)) { goto B1169; }
F264::run(($l2 + 216) & 0xFFFFFFFF, $l6, $l4, $l14, $l8);
namespace\__storeI32($l2 + 1892, 0);
$l8 = (namespace\__loadI64($l2 + 232));
namespace\__storeI64($l2 + 1904, $l8);
$l14 = (namespace\__loadI64($l2 + 224));
namespace\__storeI64($l2 + 1896, $l14);
namespace\__storeI32($l2 + 1888, (namespace\__loadI32($l2 + 216)));
goto B1166;
B1170:
$l7 = $l52 & 65535;
if ((($l7 === 10))) { goto B1189; }
if ((($l7 !== 1))) { goto B1168; }
B1189:
F264::run(($l2 + 192) & 0xFFFFFFFF, $l6, $l4, $l14, $l8);
namespace\__storeI32($l2 + 1892, 0);
$l8 = (namespace\__loadI64($l2 + 208));
namespace\__storeI64($l2 + 1904, $l8);
$l14 = (namespace\__loadI64($l2 + 200));
namespace\__storeI64($l2 + 1896, $l14);
namespace\__storeI32($l2 + 1888, (namespace\__loadI32($l2 + 192)));
goto B1166;
B1169:
if ((($l7 !== 1))) { goto B1168; }
if (((($l52 & 65535) === 0))) { goto B1167; }
B1168:
namespace\__storeI64($l60, 0);
namespace\__storeI64($l60 + 8, 0);
namespace\__storeI32($l60 + 16, 0);
namespace\__storeI32($l2 + 1888, 1097744);
continue 1;
B1167:
namespace\f97(($l2 + 1664) & 0xFFFFFFFF, $l8);
$l7 = ($l59 + ($l51 & 65535)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B1221; }
$l11 = (namespace\__loadI328U($l7));
if (((((($l11 + 4294967264) & 0xFFFFFFFF) & 255) > 94))) { goto B1226; }
namespace\f99(($l2 + 1664) & 0xFFFFFFFF, $l11);
B1226:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
B1221:
F265::run(($l2 + 240) & 0xFFFFFFFF, ($l2 + 1664) & 0xFFFFFFFF);
namespace\__storeI32($l2 + 1892, 0);
$l8 = (namespace\__loadI64($l2 + 256));
namespace\__storeI64($l2 + 1904, $l8);
$l14 = (namespace\__loadI64($l2 + 248));
namespace\__storeI64($l2 + 1896, $l14);
namespace\__storeI32($l2 + 1888, (namespace\__loadI32($l2 + 240)));
B1166:
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l14) === 0))) { goto B1252; }
if ((($l63 === 1))) { goto B1251; }
if ((($l64 === 0))) { goto B1250; }
$l14 = (namespace\__loadI64($l2 + 1952));
if (($l16)) { goto B1261; }
$t312 = namespace\__loadI64($l2 + 1944);
if (((((int)((((($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $t312) === 0))) === 0))) { goto B1249; }
B1261:
if ((($l14 < 1))) { goto B1268; }
namespace\f64(($l2 + 1936) & 0xFFFFFFFF);
B1268:
namespace\__storeI64($l2 + 1952, (namespace\__loadI64($l2 + 1904)));
namespace\__storeI64($l2 + 1944, (namespace\__loadI64($l2 + 1896)));
namespace\__storeI64($l2 + 1936, (namespace\__loadI64($l2 + 1888)));
continue 1;
B1252:
if ((($l8 < 1))) { continue 1; }
namespace\f64(($l2 + 1888) & 0xFFFFFFFF);
continue 1;
B1251:
$l14 = (namespace\__loadI64($l2 + 1704));
if (($l16)) { goto B1288; }
$t321 = namespace\__loadI64($l2 + 1696);
if (((((($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $t321) !== 0))) { goto B1250; }
B1288:
if ((($l14 < 1))) { goto B1295; }
namespace\f64(($l2 + 1688) & 0xFFFFFFFF);
B1295:
namespace\__storeI64($l2 + 1704, (namespace\__loadI64($l2 + 1904)));
namespace\__storeI64($l2 + 1696, (namespace\__loadI64($l2 + 1896)));
namespace\__storeI64($l2 + 1688, (namespace\__loadI64($l2 + 1888)));
continue 1;
B1250:
if ((($l8 < 1))) { continue 1; }
namespace\f64(($l2 + 1888) & 0xFFFFFFFF);
continue 1;
B1249:
if ((($l8 < 1))) { continue 1; }
namespace\f64(($l2 + 1888) & 0xFFFFFFFF);
continue 1;
}
B1135:
namespace\__storeI64($l2 + 1512, (namespace\__loadI64($l62)));
namespace\__storeI64($l2 + 1520, (namespace\__loadI64($l62 + 8)));
namespace\__storeI32($l2 + 1528, (namespace\__loadI32($l62 + 16)));
namespace\__storeI64($l2 + 1488, (namespace\__loadI64($l61)));
namespace\__storeI64($l2 + 1496, (namespace\__loadI64($l61 + 8)));
namespace\__storeI32($l2 + 1504, (namespace\__loadI32($l61 + 16)));
$l7 = (namespace\__loadI32($l2 + 1936));
$l11 = (namespace\__loadI32($l2 + 1688));
goto B1103;
B1104:
namespace\__storeI32($l2 + 1528, 0);
namespace\__storeI64($l2 + 1520, 0);
namespace\__storeI64($l2 + 1512, 0);
namespace\__storeI64($l2 + 1488, 0);
namespace\__storeI64($l2 + 1496, 0);
namespace\__storeI32($l2 + 1504, 0);
$l7 = 1097744;
$l11 = 1097744;
B1103:
namespace\__storeI64($l58, (namespace\__loadI64($l2 + 1512)));
namespace\__storeI64($l58 + 8, (namespace\__loadI64($l2 + 1520)));
namespace\__storeI32($l58 + 16, (namespace\__loadI32($l2 + 1528)));
namespace\__storeI64($l57, (namespace\__loadI64($l2 + 1488)));
namespace\__storeI64($l57 + 8, (namespace\__loadI64($l2 + 1496)));
namespace\__storeI32($l57 + 16, (namespace\__loadI32($l2 + 1504)));
namespace\__storeI32($l2 + 1576, $l11);
namespace\__storeI64($l2 + 1512, 0);
namespace\__storeI64($l2 + 1520, 0);
namespace\__storeI32($l2 + 1528, 0);
namespace\__storeI32($l2 + 1552, $l7);
namespace\__storeI64($l2 + 1488, 0);
namespace\__storeI32($l2 + 1504, 0);
namespace\__storeI64($l2 + 1496, 0);
B1097:
$l65 = $l45 & 65535;
$l8 = ((\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1))) << ((($l40 & 65535) ? 2 : 1) & 63);
if (((($l31 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1367; }
$l22 = $l32;
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l8 + $l22) ? $v64 : namespace\__add64($l8, $l22)))))) { goto B1367; }
$l66 = $l44 & 65535;
$l67 = $l29;
$l12 = namespace\__add64(($l65 << (1 & 63)), 2);
$l7 = 0;
$l8 = 0;
$l52 = $l40 & 65535;
$l17 = $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = $l7;
if ((($l12 === $l8))) { goto B1382; }
if (($l52)) { goto B1389; }
$l7 = (((namespace\f257($l3, $l4, (\is_int($v64 = $l22 + $l8) ? $v64 : namespace\__add64($l22, $l8)))) & 65535) << (1 & 31)) & 0xFFFFFFFF;
goto B1388;
B1389:
$l7 = (F256::run($l3, $l4, $l17));
B1388:
if ((($l7 > $l33))) { goto B1399; }
$l17 = (\is_int($v64 = $l17 + 4) ? $v64 : namespace\__add64($l17, 4));
$l11 = (int)(($l8 === 0));
$l14 = (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2));
$l8 = $l14;
if (($l11)) { continue 1; }
$l8 = $l14;
if ((($l7 >= $l16))) { continue 1; }
B1399:
break;
}
if ((((namespace\__loadI64($l2 + 1568)) < 1))) { goto B1414; }
namespace\f64(($l2 + 1552) & 0xFFFFFFFF);
B1414:
if ((((namespace\__loadI64($l2 + 1592)) < 1))) { goto B1420; }
namespace\f64(($l2 + 1576) & 0xFFFFFFFF);
B1420:
if ((((namespace\__loadI64($l2 + 1656)) === 0))) { goto B1426; }
namespace\f85($l10);
B1426:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B1432; }
namespace\f85($l6);
B1432:
namespace\__store24($l0 + 8, 0, 48, 1052100);
$l5 = 1;
goto B102;
B1382:
namespace\__zero24($l2 + 1464);
namespace\__storeI64($l2 + 1440, 0);
namespace\__storeI64($l2 + 1448, 0);
namespace\__storeI64($l2 + 1456, 0);
namespace\__storeI64($l2 + 1416, 0);
namespace\__storeI64($l2 + 1424, 0);
namespace\__storeI64($l2 + 1432, 0);
if ((($l30 < 4))) { goto B1459; }
if (((($l4 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B1459; }
$l22 = $l30;
if ((namespace\__ltu64(((\is_int($v64 = $l4 - $l13) ? $v64 : namespace\__sub64($l4, $l13))), $l22))) { goto B1459; }
$l68 = (\is_int($v64 = $l13 + 6) ? $v64 : namespace\__add64($l13, 6));
$l20 = (\is_int($v64 = $l22 + $l13) ? $v64 : namespace\__add64($l22, $l13));
$l18 = (namespace\f257($l3, $l4, (\is_int($v64 = $l13 + 2) ? $v64 : namespace\__add64($l13, 2)))) & 65535;
$l16 = 0;
$l69 = 0;
$l17 = 0;
$l6 = 0;
$l70 = 0;
$l71 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = namespace\__add64($l68, ($l17 << (3 & 63)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === $l17))) { goto B1480; }
if ((namespace\__ltu64($l20, ((\is_int($v64 = $l8 + 6) ? $v64 : namespace\__add64($l8, 6)))))) { goto B1480; }
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$l10 = (namespace\f257($l3, $l4, (\is_int($v64 = $l8 + -2) ? $v64 : namespace\__add64($l8, -2))));
$l11 = (namespace\f257($l3, $l4, $l8));
$l7 = (F256::run($l3, $l4, (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2))));
$l19 = $l7;
$l14 = (\is_int($v64 = $l22 - $l19) ? $v64 : namespace\__sub64($l22, $l19));
$l12 = (\is_int($v64 = $l8 + 8) ? $v64 : namespace\__add64($l8, 8));
$l8 = $l12;
if ((($l7 > $l30))) { continue 1; }
$l8 = $l12;
if (((($l14 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
$l8 = (\is_int($v64 = $l19 + $l13) ? $v64 : namespace\__add64($l19, $l13));
$l7 = (namespace\f257($l3, $l4, $l8)) & 65535;
if ((($l7 === 4))) { goto B1506; }
if ((($l7 !== 12))) { goto B1505; }
$l7 = $l11 & 65535;
$l10 = $l10 & 65535;
$l11 = ($l10) ? 1 : ((($l7 === 4)) ? 2 : 1);
$l7 = (($l10 === 3)) ? ((($l7 === 10)) ? 3 : $l11) : $l11;
$t374 = $l7;
$l7 = (int)(($l7 > $l16));
$l16 = ($l7) ? $t374 : $l16;
$l69 = ($l7) ? $l8 : $l69;
continue 1;
B1506:
$l7 = $l11 & 65535;
$l10 = $l10 & 65535;
$l11 = ($l10) ? 1 : ((($l7 === 3)) ? 2 : 1);
$l7 = (($l10 === 3)) ? ((($l7 === 1)) ? 3 : $l11) : $l11;
$t375 = $l7;
$l7 = (int)(($l7 > $l6));
$l6 = ($l7) ? $t375 : $l6;
$l71 = ($l7) ? $l8 : $l71;
continue 1;
B1505:
$l70 = ($l7) ? $l70 : ((($l70 === 0)) ? $l8 : $l70);
continue 1;
B1480:
break;
}
if ((($l69 === 0))) { goto B1539; }
$l8 = (\is_int($v64 = $l69 + 16) ? $v64 : namespace\__add64($l69, 16));
if (((($l20 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1539; }
$l7 = (F256::run($l3, $l4, (\is_int($v64 = $l69 + 4) ? $v64 : namespace\__add64($l69, 4))));
$l10 = (F256::run($l3, $l4, (\is_int($v64 = $l69 + 12) ? $v64 : namespace\__add64($l69, 12))));
$l17 = $l7;
$l13 = (($l7 < 16)) ? $l20 : ((namespace\__ltu64(((\is_int($v64 = $l20 - $l69) ? $v64 : namespace\__sub64($l20, $l69))), $l17)) ? $l20 : ((\is_int($v64 = $l69 + $l17) ? $v64 : namespace\__add64($l69, $l17))));
$l8 = (\is_int($v64 = $l13 - $l8) ? $v64 : namespace\__sub64($l13, $l8));
if (((($l13 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1457; }
$l8 = namespace\__divu64($l8, 12);
$l17 = $l10;
$l12 = ((($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN))) ? $l8 : $l17;
$l22 = (\is_int($v64 = $l69 + 16) ? $v64 : namespace\__add64($l69, 16));
$l16 = 0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = namespace\__add64($l22, ((\is_int($v64 = $l17 * 12) ? $v64 : namespace\__mul64($l17, 12))));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l17))) { goto B1539; }
$l14 = (\is_int($v64 = $l8 + 12) ? $v64 : namespace\__add64($l8, 12));
if (((($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1539; }
$l10 = (F256::run($l3, $l4, $l8));
$l7 = (F256::run($l3, $l4, (\is_int($v64 = $l8 + 4) ? $v64 : namespace\__add64($l8, 4))));
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$l11 = (F256::run($l3, $l4, (\is_int($v64 = $l8 + 8) ? $v64 : namespace\__add64($l8, 8))));
$l8 = $l14;
if ((($l10 > $l7))) { continue 1; }
break;
}
if ((((namespace\__loadI64($l2 + 1448)) === 0))) { goto B1582; }
if ((($l10 <= $l16))) { goto B1539; }
B1582:
$l16 = (namespace\f74(($l2 + 1440) & 0xFFFFFFFF, 12, 2144288249));
namespace\__storeI32($l16 + 8, $l11);
namespace\__storeI32($l16 + 4, $l7);
namespace\__storeI32($l16, $l10);
$l16 = $l7;
continue 1;
}
B1539:
$l59 = 0;
if ((($l71 === 0))) { goto B1599; }
$l13 = (\is_int($v64 = $l71 + 14) ? $v64 : namespace\__add64($l71, 14));
if (((($l20 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B1599; }
$l7 = (namespace\f257($l3, $l4, (\is_int($v64 = $l71 + 2) ? $v64 : namespace\__add64($l71, 2))));
$l10 = (namespace\f257($l3, $l4, (\is_int($v64 = $l71 + 6) ? $v64 : namespace\__add64($l71, 6))));
if (((($l10 & 65535) < 2))) { goto B1599; }
$l8 = $l10;
if (((($l8 & 1) & 0xFFFFFFFF))) { goto B1599; }
$l17 = $l7 & 65535;
$l68 = ((($l7 & 65535) < 14)) ? $l20 : ((namespace\__ltu64(((\is_int($v64 = $l20 - $l71) ? $v64 : namespace\__sub64($l20, $l71))), $l17)) ? $l20 : ((\is_int($v64 = $l71 + $l17) ? $v64 : namespace\__add64($l71, $l17))));
$l17 = (\is_int($v64 = $l68 - $l71) ? $v64 : namespace\__sub64($l68, $l71));
if (((($l68 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1456; }
$l8 = $l8 & 65535;
if ((namespace\__ltu64($l17, (namespace\__add64(($l8 << (2 & 63)), 16))))) { goto B1599; }
$l12 = (($l8 >> 1) & 9223372036854775807);
$l22 = namespace\__add64(((\is_int($v64 = $l71 + $l8) ? $v64 : namespace\__add64($l71, $l8))), 16);
$l19 = (\is_int($v64 = $l22 + $l8) ? $v64 : namespace\__add64($l22, $l8));
$l18 = (\is_int($v64 = $l19 + $l8) ? $v64 : namespace\__add64($l19, $l8));
$l16 = 0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = $l17 << (1 & 63);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = $l14;
if ((($l12 === $l17))) { goto B1631; }
$l7 = (namespace\f257($l3, $l4, (\is_int($v64 = $l13 + $l8) ? $v64 : namespace\__add64($l13, $l8))));
$l14 = (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2));
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$l10 = (namespace\f257($l3, $l4, (\is_int($v64 = $l22 + $l8) ? $v64 : namespace\__add64($l22, $l8))));
$l11 = $l7 & 65535;
if (((($l10 & 65535) > $l11))) { continue 1; }
break;
}
if ((((namespace\__loadI64($l2 + 1472)) === 0))) { goto B1648; }
if ((($l11 <= ($l16 & 65535)))) { goto B1631; }
B1648:
$l16 = (F262::run($l3, $l4, (\is_int($v64 = $l8 + $l19) ? $v64 : namespace\__add64($l8, $l19))));
$l8 = (\is_int($v64 = $l18 + $l8) ? $v64 : namespace\__add64($l18, $l8));
$l6 = (namespace\f257($l3, $l4, $l8));
$l11 = (namespace\f74(($l2 + 1464) & 0xFFFFFFFF, 12, 2144288249));
namespace\__storeI3216($l11 + 10, $l6);
namespace\__storeI3216($l11 + 8, $l16);
namespace\__storeI3216($l11 + 6, $l7);
namespace\__storeI3216($l11 + 4, $l10);
namespace\__storeI6432($l11, $l8);
$l16 = $l7;
continue 1;
B1631:
break;
}
$l59 = ($l68 & 0xFFFFFFFF);
B1599:
if ((($l70 === 0))) { goto B1458; }
if ((namespace\__ltu64($l20, ((\is_int($v64 = $l70 + 262) ? $v64 : namespace\__add64($l70, 262)))))) { goto B1458; }
$l7 = ((($l3 + (($l70 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 6) & 0xFFFFFFFF;
$l8 = 256;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B1458; }
$l10 = (namespace\__loadI328U($l7));
namespace\__storeI328((namespace\f74(($l2 + 1416) & 0xFFFFFFFF, 1, 2144288249)), $l10);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
B1459:
namespace\__store24($l0 + 8, 0, 24, 1058771);
if ((((namespace\__loadI64($l2 + 1568)) < 1))) { goto B1697; }
namespace\f64(($l2 + 1552) & 0xFFFFFFFF);
B1697:
if ((((namespace\__loadI64($l2 + 1592)) < 1))) { goto B1703; }
namespace\f64(($l2 + 1576) & 0xFFFFFFFF);
B1703:
if ((((namespace\__loadI64($l2 + 1656)) === 0))) { goto B1709; }
namespace\f85($l10);
B1709:
$l5 = 1;
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B102; }
namespace\f85($l6);
goto B102;
B1458:
F263::run(($l2 + 1396) & 0xFFFFFFFF, $l5, $l9, 1801810542);
if ((((namespace\__loadI328U($l2 + 1396)) === 1))) { goto B1455; }
namespace\__zero24($l2 + 1368);
goto B1454;
B1457:
namespace\f45(1072144124, 239);
namespace\__trap();
B1456:
namespace\f45(1072144124, 369);
namespace\__trap();
B1455:
$l8 = (namespace\__loadI6432U($l2 + 1412));
$l17 = (namespace\__loadI6432U($l2 + 1408));
namespace\__zero24($l2 + 1688);
if (((($l8 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B1744; }
$l20 = (\is_int($v64 = $l8 + $l17) ? $v64 : namespace\__add64($l8, $l17));
if (((($l4 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B1744; }
if (((((namespace\f257($l3, $l4, $l17)) & 65535) === 0))) { goto B1750; }
namespace\__zero24($l2 + 1368);
goto B1454;
B1750:
$l14 = (\is_int($v64 = $l17 + 4) ? $v64 : namespace\__add64($l17, 4));
$l70 = (namespace\f257($l3, $l4, (\is_int($v64 = $l17 + 2) ? $v64 : namespace\__add64($l17, 2)))) & 65535;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === $l70))) { goto B1763; }
$l8 = (\is_int($v64 = $l14 + 6) ? $v64 : namespace\__add64($l14, 6));
if (((($l20 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1763; }
$l16 = (namespace\f257($l3, $l4, (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2))));
$l19 = $l16 & 65535;
if (((((namespace\f257($l3, $l4, (\is_int($v64 = $l14 + 4) ? $v64 : namespace\__add64($l14, 4)))) & 65285) !== 1))) { goto B1774; }
$l18 = (\is_int($v64 = $l14 + 14) ? $v64 : namespace\__add64($l14, 14));
if (((($l20 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B1774; }
$l17 = namespace\__divu64(((\is_int($v64 = $l20 - $l18) ? $v64 : namespace\__sub64($l20, $l18))), 6);
$l13 = namespace\__divu64(((\is_int($v64 = $l4 - $l18) ? $v64 : namespace\__sub64($l4, $l18))), 6);
$l17 = ((($l17 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l17 : $l13;
$l8 = (namespace\f257($l3, $l4, $l8)) & 65535;
$l12 = ((($l17 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l17 : $l8;
if ((($l12 === 0))) { goto B1774; }
$l17 = (\is_int($v64 = $l14 + 16) ? $v64 : namespace\__add64($l14, 16));
$l7 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = $l7;
if ((($l12 !== $l8))) { goto B1796; }
$l8 = $l12;
goto B1792;
B1796:
$t440 = namespace\f257($l3, $l4, (\is_int($v64 = $l17 + -2) ? $v64 : namespace\__add64($l17, -2)));
$t441 = namespace\f257($l3, $l4, $l17);
$l7 = (($t440 << (16 & 31)) & 0xFFFFFFFF) | ($t441 & 65535);
$l17 = (\is_int($v64 = $l17 + 6) ? $v64 : namespace\__add64($l17, 6));
$l10 = (int)(($l8 === 0));
$l13 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l8 = $l13;
if (($l10)) { continue 1; }
$l8 = $l13;
if ((($l7 >= $l11))) { continue 1; }
break;
}
$l8 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
B1792:
$l7 = (namespace\f74(($l2 + 1688) & 0xFFFFFFFF, 8, 1551604579));
namespace\__storeI328($l7 + 6, (int)(!(($l8 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))));
namespace\__storeI6416($l7 + 4, $l12);
namespace\__storeI6432($l7, $l18);
B1774:
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l14 = (\is_int($v64 = $l14 + $l19) ? $v64 : namespace\__add64($l14, $l19));
if (((($l16 & 65535) > 5))) { continue 1; }
break;
}
B1763:
namespace\__storeI64($l2 + 1384, (namespace\__loadI64($l2 + 1704)));
namespace\__storeI64($l2 + 1376, (namespace\__loadI64($l2 + 1696)));
namespace\__storeI64($l2 + 1368, (namespace\__loadI64($l2 + 1688)));
goto B1454;
B1744:
namespace\__zero24($l2 + 1368);
B1454:
F263::run(($l2 + 1348) & 0xFFFFFFFF, $l5, $l9, 1196445523);
if ((((namespace\__loadI328U($l2 + 1348)) !== 1))) { goto B1847; }
$l72 = (namespace\__loadI32($l2 + 1364));
$l73 = (namespace\__loadI32($l2 + 1360));
$l74 = 0;
namespace\__storeI64($l2 + 1936, 0);
namespace\__storeI64($l2 + 1944, 0);
namespace\__storeI64($l2 + 1952, 0);
F266::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l73, $l72);
if ((((namespace\__loadI328U($l2 + 1688)) !== 1))) { goto B1861; }
$l12 = (namespace\__loadI64($l2 + 1720));
$l71 = (namespace\__loadI64($l2 + 1712));
$l68 = (namespace\__loadI64($l2 + 1704));
$l8 = (namespace\__loadI64($l2 + 1696));
namespace\__storeI64($l2 + 1832, 7235441220202623598);
F267::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l8, $l12, ($l2 + 1832) & 0xFFFFFFFF, 2);
$l69 = (namespace\__loadI64($l2 + 1696));
if (((((int)(($l69 === 0))) === 0))) { goto B1860; }
if ((((namespace\__loadI64($l2 + 1704)) === 0))) { goto B1879; }
namespace\f85((namespace\__loadI6432U($l2 + 1688)));
B1879:
$l74 = 0;
B1861:
namespace\__storeI64($l2 + 1336, $l74);
namespace\__storeI64($l2 + 1328, $l74);
namespace\__storeI64($l2 + 1320, $l74);
$l62 = 0;
goto B1845;
B1860:
$l61 = 0;
$l75 = 0;
if (((($l45 & 65535) > 4096))) { goto B1896; }
$l61 = ((namespace\f268($l65, 8, 1921416453)) & 0xFFFFFFFF);
$l75 = $l65;
B1896:
$l76 = (\is_int($v64 = $l68 + 2) ? $v64 : namespace\__add64($l68, 2));
$l52 = (int)((($l76 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)));
$l62 = ($l12 & 0xFFFFFFFF);
$l30 = (namespace\__loadI32($l2 + 1688));
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = $l19;
if ((($l14 === $l69))) { goto B1846; }
$l19 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l6 = ($l14 & 0xFFFFFFFF);
$l8 = (namespace\__loadI6416U((($l30 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { continue 1; }
if (($l52)) { goto B1936; }
$l8 = namespace\__add64($l76, ($l8 << (1 & 63)));
if (((($l8 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN)))) { goto B1924; }
$t472 = namespace\f257($l3, $l4, $l8);
$l13 = namespace\__add64($l68, ($t472 & 65535));
if (((($l13 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B1923; }
$l8 = (\is_int($v64 = $l13 + 6) ? $v64 : namespace\__add64($l13, 6));
if (((($l8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B1922; }
if (((($l12 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { continue 1; }
$l7 = (namespace\f257($l3, $l4, $l13));
$l17 = (namespace\f257($l3, $l4, (\is_int($v64 = $l13 + 4) ? $v64 : namespace\__add64($l13, 4)))) & 65535;
$l22 = namespace\__add64($l8, ($l17 << (1 & 63)));
if (((($l22 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1921; }
if (((($l12 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { continue 1; }
$l77 = 1 << ($l14 & 63);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === 0))) { continue 2; }
$t481 = namespace\f257($l3, $l4, $l8);
$l14 = namespace\__add64($l13, ($t481 & 65535));
if (((($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B1920; }
F269::run(($l2 + 1888) & 0xFFFFFFFF, $l3, $l4, $l12, 9, $l7, $l14);
if ((((namespace\__loadI3216U($l2 + 1888)) !== 2))) { goto B1970; }
$l14 = (namespace\__loadI64($l2 + 1896));
$l22 = (\is_int($v64 = $l14 + 10) ? $v64 : namespace\__add64($l14, 10));
if (((($l22 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1919; }
if (((($l12 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B1970; }
$l16 = (namespace\f257($l3, $l4, $l14));
$t489 = namespace\f257($l3, $l4, (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2)));
$l18 = namespace\__add64($l14, ($t489 & 65535));
if (((($l18 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1918; }
$l10 = (namespace\f257($l3, $l4, (\is_int($v64 = $l14 + 4) ? $v64 : namespace\__add64($l14, 4))));
$l11 = (namespace\f257($l3, $l4, (\is_int($v64 = $l14 + 6) ? $v64 : namespace\__add64($l14, 6))));
$l20 = (F270::run($l10));
$l70 = (F270::run($l11));
if (((($l10 & 4) === 0))) { goto B1970; }
$t496 = (($l16 & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t496 === 0) { goto B1999; } elseif ($t496 === 1) { goto B1998; } else { goto B1970; }
B1999:
$l51 = (namespace\f257($l3, $l4, (\is_int($v64 = $l14 + 8) ? $v64 : namespace\__add64($l14, 8))));
$l78 = namespace\__add64($l22, (($l51 & 65535) << (1 & 63)));
if (((($l78 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B1917; }
if (((($l12 ^ \PHP_INT_MIN) < ($l78 ^ \PHP_INT_MIN)))) { goto B1970; }
F271::run(($l2 + 1800) & 0xFFFFFFFF, $l3, $l4, $l18, $l12, $l77, $l61, $l75);
$l78 = (\is_int($v64 = $l20 + 2) ? $v64 : namespace\__add64($l20, 2));
if (((($l78 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B1916; }
$l22 = (\is_int($v64 = $l78 + $l70) ? $v64 : namespace\__add64($l78, $l70));
if (((($l22 ^ \PHP_INT_MIN) < ($l78 ^ \PHP_INT_MIN)))) { goto B1915; }
$l64 = (namespace\__loadI3216U($l2 + 1802));
$l57 = (namespace\__loadI3216U($l2 + 1800));
$l58 = 0;
$l60 = 0;
$l63 = 0;
goto B1997;
B1998:
$l78 = (\is_int($v64 = $l14 + 16) ? $v64 : namespace\__add64($l14, 16));
if (((($l78 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1914; }
if (((($l12 ^ \PHP_INT_MIN) < ($l78 ^ \PHP_INT_MIN)))) { goto B1970; }
$t506 = namespace\f257($l3, $l4, (\is_int($v64 = $l14 + 8) ? $v64 : namespace\__add64($l14, 8)));
$l79 = namespace\__add64($l14, ($t506 & 65535));
if (((($l79 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1913; }
$t508 = namespace\f257($l3, $l4, $l22);
$l80 = namespace\__add64($l14, ($t508 & 65535));
if (((($l80 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1912; }
$l51 = (namespace\f257($l3, $l4, (\is_int($v64 = $l14 + 12) ? $v64 : namespace\__add64($l14, 12))));
$l63 = (namespace\f257($l3, $l4, (\is_int($v64 = $l14 + 14) ? $v64 : namespace\__add64($l14, 14))));
$l22 = (\is_int($v64 = $l20 + $l70) ? $v64 : namespace\__add64($l20, $l70));
if (((($l22 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B1911; }
$l20 = namespace\__mul64(($l63 & 65535), ($l51 & 65535));
if ((namespace\__ltu64(((\is_int($v64 = $l20 + -262145) ? $v64 : namespace\__add64($l20, -262145))), -262144))) { goto B1970; }
namespace\f20(($l2 + 176) & 0xFFFFFFFF, $l20, 0, $l22, 0);
if (((((int)(((namespace\__loadI64($l2 + 184)) === 0))) === 0))) { goto B1910; }
$t516 = namespace\__loadI64($l2 + 176);
$l20 = (\is_int($v64 = $l78 + $t516) ? $v64 : namespace\__add64($l78, $t516));
if (((($l20 ^ \PHP_INT_MIN) < ($l78 ^ \PHP_INT_MIN)))) { goto B1909; }
if (((($l12 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B1970; }
F271::run(($l2 + 1776) & 0xFFFFFFFF, $l3, $l4, $l18, $l12, $l77, $l61, $l75);
$l60 = ($l80 & 0xFFFFFFFF);
$l58 = ($l79 & 0xFFFFFFFF);
$l64 = (namespace\__loadI3216U($l2 + 1778));
$l57 = (namespace\__loadI3216U($l2 + 1776));
B1997:
$l11 = (namespace\f74(($l2 + 1936) & 0xFFFFFFFF, 36, 1921416453));
namespace\__storeI3216($l11 + 34, $l64);
namespace\__storeI3216($l11 + 32, $l57);
namespace\__storeI3216($l11 + 30, (((($l10 << (1 & 31)) & 0xFFFFFFFF) & 2) + ($l10 & 2)) & 0xFFFFFFFF);
namespace\__storeI6416($l11 + 28, $l22);
namespace\__storeI3216($l11 + 26, $l63);
namespace\__storeI3216($l11 + 24, $l51);
namespace\__storeI3216($l11 + 22, $l16);
namespace\__storeI3216($l11 + 20, $l6);
namespace\__storeI32($l11 + 16, $l62);
namespace\__storeI32($l11 + 12, $l60);
namespace\__storeI32($l11 + 8, $l58);
namespace\__storeI6432($l11 + 4, $l18);
namespace\__storeI6432($l11, $l14);
B1970:
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : namespace\__add64($l17, -1));
$l8 = (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2));
continue 1;
}
B1936:
break;
}
namespace\f45(960708226, 77);
namespace\__trap();
B1924:
namespace\f45(960708226, 76);
namespace\__trap();
B1923:
namespace\f45(960708226, 71);
namespace\__trap();
B1922:
namespace\f45(960708226, 86);
namespace\__trap();
B1921:
namespace\f45(960708226, 106);
namespace\__trap();
B1920:
namespace\f45(960708226, 131);
namespace\__trap();
B1919:
namespace\f45(960708226, 150);
namespace\__trap();
B1918:
namespace\f45(960708226, 161);
namespace\__trap();
B1917:
namespace\f45(960708226, 205);
namespace\__trap();
B1916:
namespace\f45(960708226, 224);
namespace\__trap();
B1915:
namespace\f45(960708226, 223);
namespace\__trap();
B1914:
namespace\f45(960708226, 257);
namespace\__trap();
B1913:
namespace\f45(960708226, 262);
namespace\__trap();
B1912:
namespace\f45(960708226, 271);
namespace\__trap();
B1911:
namespace\f45(960708226, 298);
namespace\__trap();
B1910:
namespace\f45(960708226, 316);
namespace\__trap();
B1909:
namespace\f45(960708226, 312);
namespace\__trap();
B1847:
$l80 = 0;
namespace\__zero24($l2 + 1296);
namespace\__storeI64($l2 + 1320, 0);
namespace\__storeI64($l2 + 1328, 0);
namespace\__storeI64($l2 + 1336, 0);
namespace\__storeI64($l2 + 1272, 0);
namespace\__storeI64($l2 + 1280, 0);
namespace\__storeI64($l2 + 1288, 0);
$l61 = 0;
$l62 = 0;
$l74 = 0;
goto B1844;
B1846:
if ((((namespace\__loadI64($l2 + 1704)) === 0))) { goto B2156; }
namespace\f85($l30);
B2156:
$l74 = 0;
if ((((namespace\__loadI64($l2 + 1944)) === 0))) { goto B2164; }
$l62 = $l61;
$l74 = $l75;
goto B2163;
B2164:
$l62 = 0;
if ((($l75 === 0))) { goto B2163; }
namespace\f85($l61);
B2163:
namespace\__storeI64($l2 + 1336, (namespace\__loadI64($l2 + 1952)));
namespace\__storeI64($l2 + 1328, (namespace\__loadI64($l2 + 1944)));
namespace\__storeI64($l2 + 1320, (namespace\__loadI64($l2 + 1936)));
B1845:
$l8 = (namespace\__loadI64($l2 + 1320));
$l80 = 0;
namespace\__storeI64($l2 + 1320, 0);
namespace\__storeI64($l2 + 1296, $l8);
$l8 = (namespace\__loadI64($l2 + 1328));
namespace\__storeI64($l2 + 1328, 0);
namespace\__storeI64($l2 + 1304, $l8);
$l8 = (namespace\__loadI64($l2 + 1336));
namespace\__storeI64($l2 + 1336, 0);
namespace\__storeI64($l2 + 1312, $l8);
namespace\__storeI64($l2 + 1936, 0);
namespace\__storeI64($l2 + 1944, 0);
namespace\__storeI64($l2 + 1952, 0);
F266::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l73, $l72);
if ((((namespace\__loadI328U($l2 + 1688)) !== 1))) { goto B2216; }
$l12 = (namespace\__loadI64($l2 + 1720));
$l70 = (namespace\__loadI64($l2 + 1712));
$l20 = (namespace\__loadI64($l2 + 1704));
$l8 = (namespace\__loadI64($l2 + 1696));
namespace\__storeI64($l2 + 1896, 7092174824870671981);
namespace\__storeI64($l2 + 1888, 7884515880806216299);
F267::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l8, $l12, ($l2 + 1888) & 0xFFFFFFFF, 4);
$l18 = (namespace\__loadI64($l2 + 1696));
$l80 = 0;
$l58 = 0;
if (((($l45 & 65535) > 4096))) { goto B2235; }
$l80 = 0;
$l58 = 0;
if ((($l18 === 0))) { goto B2235; }
$l58 = ((namespace\f268($l65, 8, 2567956003)) & 0xFFFFFFFF);
$l80 = $l65;
B2235:
$l68 = (\is_int($v64 = $l20 + 2) ? $v64 : namespace\__add64($l20, 2));
$l52 = (int)((($l68 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)));
$l60 = ($l12 & 0xFFFFFFFF);
$l6 = (namespace\__loadI32($l2 + 1688));
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l18))) { goto B2201; }
$l7 = ($l14 & 0xFFFFFFFF);
$l19 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l14 = $l19;
$l11 = (namespace\__loadI3216U((($l6 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l22 = $l11 & 65535;
if ((!(($l22 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { continue 1; }
if (($l52)) { goto B2215; }
$l8 = namespace\__add64($l68, ($l22 << (1 & 63)));
if (((($l8 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B2214; }
$t549 = namespace\f257($l3, $l4, $l8);
$l13 = namespace\__add64($l20, ($t549 & 65535));
if (((($l13 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B2213; }
$l8 = (\is_int($v64 = $l13 + 6) ? $v64 : namespace\__add64($l13, 6));
if (((($l8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B2212; }
$l14 = $l19;
if (((($l12 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { continue 1; }
$l7 = (namespace\f257($l3, $l4, $l13));
$l51 = (namespace\f257($l3, $l4, (\is_int($v64 = $l13 + 2) ? $v64 : namespace\__add64($l13, 2))));
$l17 = (namespace\f257($l3, $l4, (\is_int($v64 = $l13 + 4) ? $v64 : namespace\__add64($l13, 4)))) & 65535;
$l69 = namespace\__add64($l8, ($l17 << (1 & 63)));
if (((($l69 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2211; }
$l14 = $l19;
if (((($l12 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { continue 1; }
$l63 = 0;
if (((($l51 & 16) === 0))) { goto B2292; }
$l14 = (\is_int($v64 = $l69 + 2) ? $v64 : namespace\__add64($l69, 2));
if (((($l14 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B2210; }
if (((($l12 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2292; }
$l63 = (namespace\f257($l3, $l4, $l69));
B2292:
$l77 = 1 << ($l22 & 63);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l17 === 0))) === 0))) { goto B2306; }
$l14 = $l19;
continue 2;
B2306:
$t563 = namespace\f257($l3, $l4, $l8);
$l14 = namespace\__add64($l13, ($t563 & 65535));
if (((($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B2209; }
F269::run(($l2 + 1832) & 0xFFFFFFFF, $l3, $l4, $l12, 9, $l7, $l14);
$l10 = (namespace\__loadI3216U($l2 + 1832));
if (((((($l10 + 4294967289) & 0xFFFFFFFF) & 65535) < 65533))) { goto B2317; }
$l14 = (namespace\__loadI64($l2 + 1840));
$l22 = (\is_int($v64 = $l14 + 12) ? $v64 : namespace\__add64($l14, 12));
if (((($l22 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2208; }
if (((($l12 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B2317; }
if (((((namespace\f257($l3, $l4, $l14)) & 65535) !== 1))) { goto B2317; }
$t572 = namespace\f257($l3, $l4, (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2)));
$l22 = namespace\__add64($l14, ($t572 & 65535));
if (((($l22 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2207; }
$t574 = namespace\f257($l3, $l4, (\is_int($v64 = $l14 + 4) ? $v64 : namespace\__add64($l14, 4)));
$l69 = namespace\__add64($l14, ($t574 & 65535));
if (((($l69 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2206; }
$l16 = (namespace\f257($l3, $l4, (\is_int($v64 = $l14 + 6) ? $v64 : namespace\__add64($l14, 6))));
$t577 = namespace\f257($l3, $l4, (\is_int($v64 = $l14 + 8) ? $v64 : namespace\__add64($l14, 8)));
$l76 = namespace\__add64($l14, ($t577 & 65535));
if (((($l76 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2205; }
$t579 = namespace\f257($l3, $l4, (\is_int($v64 = $l14 + 10) ? $v64 : namespace\__add64($l14, 10)));
$l78 = namespace\__add64($l14, ($t579 & 65535));
if (((($l78 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2204; }
if (((($l16 & 65535) === 0))) { goto B2317; }
$l71 = (\is_int($v64 = $l22 + 4) ? $v64 : namespace\__add64($l22, 4));
if (((($l71 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B2203; }
if (((($l12 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B2317; }
$l71 = (\is_int($v64 = $l69 + 4) ? $v64 : namespace\__add64($l69, 4));
if (((($l71 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B2202; }
if (((($l12 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B2317; }
F271::run(($l2 + 1800) & 0xFFFFFFFF, $l3, $l4, $l22, $l12, $l77, $l58, $l80);
$l64 = (namespace\__loadI32($l2 + 1800));
F271::run(($l2 + 1776) & 0xFFFFFFFF, $l3, $l4, $l69, $l12, 0, 0, 0);
$l57 = (namespace\__loadI32($l2 + 1776));
$l30 = (namespace\f74(($l2 + 1936) & 0xFFFFFFFF, 44, 2567956003));
namespace\__storeI328($l30 + 40, $l10);
namespace\__storeI32($l30 + 36, $l57);
namespace\__storeI32($l30 + 32, $l64);
namespace\__storeI3216($l30 + 30, $l16);
namespace\__storeI3216($l30 + 28, $l63);
namespace\__storeI3216($l30 + 26, $l51);
namespace\__storeI3216($l30 + 24, $l11);
namespace\__storeI32($l30 + 20, $l60);
namespace\__storeI6432($l30 + 16, $l78);
namespace\__storeI6432($l30 + 12, $l76);
namespace\__storeI6432($l30 + 8, $l69);
namespace\__storeI6432($l30 + 4, $l22);
namespace\__storeI6432($l30, $l14);
B2317:
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : namespace\__add64($l17, -1));
$l8 = (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2));
continue 1;
}
break;
}
B2216:
namespace\__zero24($l2 + 1272);
$l61 = 0;
goto B1844;
B2215:
namespace\f45(1283978001, 87);
namespace\__trap();
B2214:
namespace\f45(1283978001, 86);
namespace\__trap();
B2213:
namespace\f45(1283978001, 81);
namespace\__trap();
B2212:
namespace\f45(1283978001, 96);
namespace\__trap();
B2211:
namespace\f45(1283978001, 122);
namespace\__trap();
B2210:
namespace\f45(1283978001, 141);
namespace\__trap();
B2209:
namespace\f45(1283978001, 176);
namespace\__trap();
B2208:
namespace\f45(1283978001, 204);
namespace\__trap();
B2207:
namespace\f45(1283978001, 216);
namespace\__trap();
B2206:
namespace\f45(1283978001, 225);
namespace\__trap();
B2205:
namespace\f45(1283978001, 240);
namespace\__trap();
B2204:
namespace\f45(1283978001, 249);
namespace\__trap();
B2203:
namespace\f45(1283978001, 264);
namespace\__trap();
B2202:
namespace\f45(1283978001, 269);
namespace\__trap();
B2201:
if ((((namespace\__loadI64($l2 + 1704)) === 0))) { goto B2439; }
namespace\f85($l6);
B2439:
if ((((namespace\__loadI64($l2 + 1944)) === 0))) { goto B2446; }
$l61 = $l58;
goto B2445;
B2446:
$l7 = (int)(($l80 === 0));
$l61 = 0;
$l80 = 0;
if (($l7)) { goto B2445; }
namespace\f85($l58);
B2445:
namespace\__storeI64($l2 + 1288, (namespace\__loadI64($l2 + 1952)));
namespace\__storeI64($l2 + 1280, (namespace\__loadI64($l2 + 1944)));
namespace\__storeI64($l2 + 1272, (namespace\__loadI64($l2 + 1936)));
B1844:
namespace\__storeI64($l2 + 1264, (namespace\__loadI64($l2 + 1288)));
namespace\__storeI64($l2 + 1256, (namespace\__loadI64($l2 + 1280)));
namespace\__storeI64($l2 + 1248, (namespace\__loadI64($l2 + 1272)));
namespace\__storeI64($l2 + 1272, 0);
namespace\__storeI64($l2 + 1280, 0);
namespace\__storeI64($l2 + 1288, 0);
F263::run(($l2 + 1228) & 0xFFFFFFFF, $l5, $l9, 1196643650);
if ((((namespace\__loadI328U($l2 + 1228)) !== 1))) { goto B2494; }
$l58 = (namespace\__loadI32($l2 + 1244));
$l60 = (namespace\__loadI32($l2 + 1240));
namespace\__storeI64($l2 + 1936, 0);
namespace\__storeI64($l2 + 1944, 0);
namespace\__storeI64($l2 + 1952, 0);
F266::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l60, $l58);
if ((((namespace\__loadI328U($l2 + 1688)) !== 1))) { goto B2506; }
$l12 = (namespace\__loadI64($l2 + 1720));
$l81 = (namespace\__loadI64($l2 + 1712));
$l82 = (namespace\__loadI64($l2 + 1704));
$l8 = (namespace\__loadI64($l2 + 1696));
namespace\__storeI32($l2 + 1776, 1818847073);
F267::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l8, $l12, ($l2 + 1776) & 0xFFFFFFFF, 1);
$l83 = (namespace\__loadI64($l2 + 1696));
if (((((int)(($l83 === 0))) === 0))) { goto B2520; }
if ((((namespace\__loadI64($l2 + 1704)) === 0))) { goto B2525; }
namespace\f85((namespace\__loadI6432U($l2 + 1688)));
B2525:
namespace\__zero24($l2 + 1176);
goto B2478;
B2520:
$l84 = (\is_int($v64 = $l82 + 2) ? $v64 : namespace\__add64($l82, 2));
$l57 = (int)((($l84 ^ \PHP_INT_MIN) < ($l82 ^ \PHP_INT_MIN)));
$l8 = 0;
$l64 = (namespace\__loadI32($l2 + 1688));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l83))) { goto B2479; }
$l7 = ($l8 & 0xFFFFFFFF);
$l79 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l8 = $l79;
$l17 = (namespace\__loadI6416U((($l64 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN)))) { continue 1; }
if (($l57)) { goto B2493; }
$l8 = namespace\__add64($l84, ($l17 << (1 & 63)));
if (((($l8 ^ \PHP_INT_MIN) < ($l84 ^ \PHP_INT_MIN)))) { goto B2492; }
$t621 = namespace\f257($l3, $l4, $l8);
$l71 = namespace\__add64($l82, ($t621 & 65535));
if (((($l71 ^ \PHP_INT_MIN) < ($l82 ^ \PHP_INT_MIN)))) { goto B2491; }
$l77 = (\is_int($v64 = $l71 + 6) ? $v64 : namespace\__add64($l71, 6));
if (((($l77 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B2490; }
$l8 = $l79;
if (((($l12 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN)))) { continue 1; }
$l52 = (namespace\f257($l3, $l4, $l71));
$l75 = (namespace\f257($l3, $l4, (\is_int($v64 = $l71 + 4) ? $v64 : namespace\__add64($l71, 4)))) & 65535;
$l17 = namespace\__add64($l77, ($l75 << (1 & 63)));
if (((($l17 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN)))) { goto B2489; }
$l8 = $l79;
if (((($l12 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { continue 1; }
$l68 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l68 !== $l75))) { goto B2581; }
$l8 = $l79;
continue 2;
B2581:
$t630 = namespace\f257($l3, $l4, namespace\__add64(($l68 << (1 & 63)), $l77));
$l8 = namespace\__add64($l71, ($t630 & 65535));
if (((($l8 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B2488; }
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
F269::run(($l2 + 1800) & 0xFFFFFFFF, $l3, $l4, $l12, 7, $l52, $l8);
if ((((namespace\__loadI3216U($l2 + 1800)) !== 4))) { continue 1; }
$l70 = (namespace\__loadI64($l2 + 1808));
$l69 = (\is_int($v64 = $l70 + 6) ? $v64 : namespace\__add64($l70, 6));
if (((($l69 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B2487; }
if (((($l12 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { continue 1; }
if (((((namespace\f257($l3, $l4, $l70)) & 65535) !== 1))) { continue 1; }
$t639 = namespace\f257($l3, $l4, (\is_int($v64 = $l70 + 2) ? $v64 : namespace\__add64($l70, 2)));
$l14 = namespace\__add64($l70, ($t639 & 65535));
if (((($l14 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B2486; }
$l8 = (namespace\f257($l3, $l4, (\is_int($v64 = $l70 + 4) ? $v64 : namespace\__add64($l70, 4)))) & 65535;
$l17 = namespace\__add64($l69, ($l8 << (1 & 63)));
if (((($l17 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B2485; }
if (((($l12 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { continue 1; }
F272::run(($l2 + 1888) & 0xFFFFFFFF, $l3, $l4, $l14, $l12);
$l17 = (namespace\__loadI64($l2 + 1896));
$l78 = ((($l17 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l17 : $l8;
$l20 = 0;
$l30 = (namespace\__loadI32($l2 + 1888));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l78))) { goto B2627; }
$l16 = (namespace\__loadI3216U((($l30 + (((($l20 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$t648 = namespace\f257($l3, $l4, namespace\__add64(($l20 << (1 & 63)), $l69));
$l14 = namespace\__add64($l70, ($t648 & 65535));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B2626; }
namespace\f45(1063070921, 187);
namespace\__trap();
B2627:
if ((((namespace\__loadI64($l2 + 1904)) === 0))) { continue 2; }
namespace\f85($l30);
continue 2;
B2626:
$l22 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
if (((($l22 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2484; }
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l76 = $l16;
if (((($l12 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { continue 1; }
$l19 = (namespace\f257($l3, $l4, $l14)) & 65535;
$l8 = namespace\__add64($l22, ($l19 << (1 & 63)));
if (((($l8 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B2483; }
if (((($l12 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { continue 1; }
$l51 = ($l16 << (16 & 31)) & 0xFFFFFFFF;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l19))) { continue 2; }
$t658 = namespace\f257($l3, $l4, namespace\__add64(($l17 << (1 & 63)), $l22));
$l8 = namespace\__add64($l14, ($t658 & 65535));
if (((($l8 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2482; }
$l13 = (\is_int($v64 = $l8 + 4) ? $v64 : namespace\__add64($l8, 4));
if (((($l13 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2481; }
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
if (((($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { continue 1; }
$l10 = (namespace\f257($l3, $l4, $l8));
if (((((namespace\f257($l3, $l4, (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2)))) & 65535) !== 2))) { continue 1; }
$l18 = (\is_int($v64 = $l8 + 6) ? $v64 : namespace\__add64($l8, 6));
if (((($l18 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2480; }
if (((($l12 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { continue 1; }
$l11 = (namespace\f257($l3, $l4, $l13));
$l7 = $l45 & 65535;
if ((($l7 <= $l16))) { continue 1; }
$l6 = $l11 & 65535;
if ((($l7 <= $l6))) { continue 1; }
if ((($l7 <= ($l10 & 65535)))) { continue 1; }
$l7 = (F273::run($l3, $l4, $l67, $l66, $l65, $l76));
$l11 = (F273::run($l3, $l4, $l67, $l66, $l65, $l11 & 65535));
$l63 = (((F273::run($l3, $l4, $l67, $l66, $l65, $l10 & 65535)) & 65535) - ((($l11 & 65535) + ($l7 & 65535)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if ((((($l63 + 32768) & 0xFFFFFFFF) > 65535))) { continue 1; }
$t675 = namespace\__loadI64($l2 + 1944);
$l8 = (\is_int($v64 = $t675 + 1) ? $v64 : namespace\__add64($t675, 1));
$l6 = $l51 | $l6;
$l7 = (namespace\__loadI32($l2 + 1936));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
if ((($l8 === 0))) { goto B2708; }
$l11 = (namespace\__loadI32($l7));
$l7 = ($l7 + 8) & 0xFFFFFFFF;
if ((($l11 === $l6))) { continue 2; }
continue 1;
}
B2708:
$l7 = (namespace\f74(($l2 + 1936) & 0xFFFFFFFF, 8, 2126141843));
namespace\__storeI3216($l7 + 6, $l63);
namespace\__storeI3216($l7 + 4, $l10);
namespace\__storeI32($l7, $l6);
continue 1;
}
break;
}
break;
}
break;
}
B2506:
namespace\__zero24($l2 + 1176);
goto B2478;
B2494:
$l60 = 0;
namespace\__fill($__bloodpdfEngineM, ($l2 + 1176) & 0xFFFFFFFF, 0, 48);
$l58 = 0;
goto B2477;
B2493:
namespace\f45(1063070921, 52);
namespace\__trap();
B2492:
namespace\f45(1063070921, 51);
namespace\__trap();
B2491:
namespace\f45(1063070921, 46);
namespace\__trap();
B2490:
namespace\f45(1063070921, 61);
namespace\__trap();
B2489:
namespace\f45(1063070921, 81);
namespace\__trap();
B2488:
namespace\f45(1063070921, 100);
namespace\__trap();
B2487:
namespace\f45(1063070921, 119);
namespace\__trap();
B2486:
namespace\f45(1063070921, 137);
namespace\__trap();
B2485:
namespace\f45(1063070921, 155);
namespace\__trap();
B2484:
namespace\f45(1063070921, 202);
namespace\__trap();
B2483:
namespace\f45(1063070921, 216);
namespace\__trap();
B2482:
namespace\f45(1063070921, 230);
namespace\__trap();
B2481:
namespace\f45(1063070921, 245);
namespace\__trap();
B2480:
namespace\f45(1063070921, 267);
namespace\__trap();
B2479:
if ((((namespace\__loadI64($l2 + 1704)) === 0))) { goto B2788; }
namespace\f85($l64);
B2788:
$l17 = (namespace\__loadI64($l2 + 1944));
if (((($l17 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B2794; }
namespace\f78(($l2 + 152) & 0xFFFFFFFF, 0, 0, 0, 8, $l17, 0, 2126141843);
namespace\__storeI64($l2 + 1840, 0);
namespace\__storeI32($l2 + 1836, 0);
namespace\__storeI64($l2 + 1848, (namespace\__loadI64($l2 + 168)));
namespace\__storeI6432($l2 + 1832, (namespace\__loadI64($l2 + 152)));
$l8 = $l17;
$l16 = (namespace\__loadI32($l2 + 1936));
$l7 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B2810; }
$l14 = (namespace\__loadI6432U($l7));
$l13 = (namespace\__loadI6416U((($l7 + 4) & 0xFFFFFFFF)));
$l12 = (namespace\__loadI6416U((($l7 + 6) & 0xFFFFFFFF)));
namespace\__storeI64((namespace\f74(($l2 + 1832) & 0xFFFFFFFF, 8, 2126141843)), $l12 | (($l13 << (16 & 63)) | ($l14 << (32 & 63))));
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
B2810:
$l11 = (namespace\__loadI32($l2 + 1832));
$l8 = (namespace\__loadI64($l2 + 1840));
F274::run($l11, $l8);
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B2837; }
if (((((int)(($l17 === 0))) === 0))) { goto B2836; }
namespace\f48(1063070921, 432);
namespace\__trap();
B2837:
if ((((namespace\__loadI64($l2 + 1848)) === 0))) { goto B2794; }
namespace\f85($l11);
goto B2794;
B2836:
$l10 = ($l16 + $l7) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64((($l11 + $l7) & 0xFFFFFFFF)));
namespace\__storeI6416((($l10 + 6) & 0xFFFFFFFF), $l14);
namespace\__storeI6416((($l10 + 4) & 0xFFFFFFFF), (($l14 >> 16) & 281474976710655));
namespace\__storeI6432($l10, (($l14 >> 32) & 4294967295));
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : namespace\__add64($l17, -1));
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
B2794:
namespace\__storeI64($l2 + 1192, (namespace\__loadI64($l2 + 1952)));
namespace\__storeI64($l2 + 1184, (namespace\__loadI64($l2 + 1944)));
namespace\__storeI64($l2 + 1176, (namespace\__loadI64($l2 + 1936)));
B2478:
namespace\__storeI64($l2 + 1936, 0);
namespace\__storeI64($l2 + 1944, 0);
namespace\__storeI64($l2 + 1952, 0);
F266::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l60, $l58);
if ((((namespace\__loadI328U($l2 + 1688)) !== 1))) { goto B2888; }
$l22 = (namespace\__loadI64($l2 + 1720));
$l77 = (namespace\__loadI64($l2 + 1712));
$l76 = (namespace\__loadI64($l2 + 1704));
$l8 = (namespace\__loadI64($l2 + 1696));
namespace\__storeI32($l2 + 1776, 1818847073);
F267::run(($l2 + 1888) & 0xFFFFFFFF, $l3, $l4, $l8, $l22, ($l2 + 1776) & 0xFFFFFFFF, 1);
$l78 = (namespace\__loadI64($l2 + 1896));
if (((((int)(($l78 === 0))) === 0))) { goto B2902; }
if ((((namespace\__loadI64($l2 + 1904)) === 0))) { goto B2907; }
namespace\f85((namespace\__loadI6432U($l2 + 1888)));
B2907:
namespace\__zero24($l2 + 1200);
goto B2477;
B2902:
$l75 = (\is_int($v64 = $l76 + 2) ? $v64 : namespace\__add64($l76, 2));
$l57 = (int)((($l75 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN)));
$l8 = 0;
$l64 = (namespace\__loadI32($l2 + 1888));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l78))) { goto B2874; }
$l7 = ($l8 & 0xFFFFFFFF);
$l71 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l8 = $l71;
$l17 = (namespace\__loadI6416U((($l64 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN)))) { continue 1; }
if (($l57)) { goto B2887; }
$l8 = namespace\__add64($l75, ($l17 << (1 & 63)));
if (((($l8 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN)))) { goto B2886; }
$t720 = namespace\f257($l3, $l4, $l8);
$l68 = namespace\__add64($l76, ($t720 & 65535));
if (((($l68 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN)))) { goto B2885; }
$l67 = (\is_int($v64 = $l68 + 6) ? $v64 : namespace\__add64($l68, 6));
if (((($l67 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B2884; }
$l8 = $l71;
if (((($l22 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN)))) { continue 1; }
$l63 = (namespace\f257($l3, $l4, $l68));
$l69 = (namespace\f257($l3, $l4, (\is_int($v64 = $l68 + 4) ? $v64 : namespace\__add64($l68, 4)))) & 65535;
$l17 = namespace\__add64($l67, ($l69 << (1 & 63)));
if (((($l17 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN)))) { goto B2883; }
$l8 = $l71;
if (((($l22 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { continue 1; }
$l65 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 !== $l69))) { goto B2963; }
$l8 = $l71;
continue 2;
B2963:
$t729 = namespace\f257($l3, $l4, namespace\__add64(($l65 << (1 & 63)), $l67));
$l8 = namespace\__add64($l68, ($t729 & 65535));
if (((($l8 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B2882; }
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
F269::run(($l2 + 1800) & 0xFFFFFFFF, $l3, $l4, $l22, 7, $l63, $l8);
if ((((namespace\__loadI3216U($l2 + 1800)) !== 4))) { continue 1; }
$l18 = (namespace\__loadI64($l2 + 1808));
$l70 = (\is_int($v64 = $l18 + 6) ? $v64 : namespace\__add64($l18, 6));
if (((($l70 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B2881; }
if (((($l22 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { continue 1; }
if (((((namespace\f257($l3, $l4, $l18)) & 65535) !== 1))) { continue 1; }
$t738 = namespace\f257($l3, $l4, (\is_int($v64 = $l18 + 2) ? $v64 : namespace\__add64($l18, 2)));
$l14 = namespace\__add64($l18, ($t738 & 65535));
if (((($l14 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B2880; }
$l8 = (namespace\f257($l3, $l4, (\is_int($v64 = $l18 + 4) ? $v64 : namespace\__add64($l18, 4)))) & 65535;
$l17 = namespace\__add64($l70, ($l8 << (1 & 63)));
if (((($l17 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B2879; }
if (((($l22 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { continue 1; }
F272::run(($l2 + 1832) & 0xFFFFFFFF, $l3, $l4, $l14, $l22);
$l17 = (namespace\__loadI64($l2 + 1840));
$l66 = ((($l17 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l17 : $l8;
$l20 = 0;
$l51 = (namespace\__loadI32($l2 + 1832));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l66))) { goto B3009; }
$l30 = (namespace\__loadI3216U((($l51 + (((($l20 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$t747 = namespace\f257($l3, $l4, namespace\__add64(($l20 << (1 & 63)), $l70));
$l14 = namespace\__add64($l18, ($t747 & 65535));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B3008; }
namespace\f45(1181763650, 182);
namespace\__trap();
B3009:
if ((((namespace\__loadI64($l2 + 1848)) === 0))) { continue 2; }
namespace\f85($l51);
continue 2;
B3008:
$l12 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
if (((($l12 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2878; }
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
if (((($l22 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { continue 1; }
$l19 = (namespace\f257($l3, $l4, $l14)) & 65535;
$l8 = namespace\__add64($l12, ($l19 << (1 & 63)));
if (((($l8 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B2877; }
if (((($l22 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { continue 1; }
$l52 = ($l30 << (16 & 31)) & 0xFFFFFFFF;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l19))) { continue 2; }
$t757 = namespace\f257($l3, $l4, namespace\__add64(($l17 << (1 & 63)), $l12));
$l8 = namespace\__add64($l14, ($t757 & 65535));
if (((($l8 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2876; }
$l13 = (\is_int($v64 = $l8 + 8) ? $v64 : namespace\__add64($l8, 8));
if (((($l13 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2875; }
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
if (((($l22 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { continue 1; }
$l16 = (namespace\f257($l3, $l4, $l8));
if (((((namespace\f257($l3, $l4, (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2)))) & 65535) !== 3))) { continue 1; }
$l10 = (namespace\f257($l3, $l4, (\is_int($v64 = $l8 + 4) ? $v64 : namespace\__add64($l8, 4))));
$l6 = (namespace\f257($l3, $l4, (\is_int($v64 = $l8 + 6) ? $v64 : namespace\__add64($l8, 6))));
$l7 = $l45 & 65535;
if ((($l7 <= ($l16 & 65535)))) { continue 1; }
if ((($l7 <= $l30))) { continue 1; }
$l10 = $l10 & 65535;
if ((($l7 <= $l10))) { continue 1; }
$l11 = $l6 & 65535;
if ((($l7 <= $l11))) { continue 1; }
$l10 = $l52 | $l10;
$l7 = (namespace\__loadI32($l2 + 1936));
$l8 = (namespace\__loadI64($l2 + 1944));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B3081; }
if ((((namespace\__loadI32($l7)) !== $l10))) { goto B3086; }
if ((((namespace\__loadI3216U((($l7 + 4) & 0xFFFFFFFF))) === $l11))) { continue 2; }
B3086:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
B3081:
$l7 = (namespace\f74(($l2 + 1936) & 0xFFFFFFFF, 8, 2363527301));
namespace\__storeI3216($l7 + 6, $l16);
namespace\__storeI3216($l7 + 4, $l6);
namespace\__storeI32($l7, $l10);
continue 1;
}
break;
}
break;
}
break;
}
B2888:
namespace\__zero24($l2 + 1200);
goto B2477;
B2887:
namespace\f45(1181763650, 52);
namespace\__trap();
B2886:
namespace\f45(1181763650, 51);
namespace\__trap();
B2885:
namespace\f45(1181763650, 46);
namespace\__trap();
B2884:
namespace\f45(1181763650, 61);
namespace\__trap();
B2883:
namespace\f45(1181763650, 81);
namespace\__trap();
B2882:
namespace\f45(1181763650, 100);
namespace\__trap();
B2881:
namespace\f45(1181763650, 120);
namespace\__trap();
B2880:
namespace\f45(1181763650, 132);
namespace\__trap();
B2879:
namespace\f45(1181763650, 150);
namespace\__trap();
B2878:
namespace\f45(1181763650, 197);
namespace\__trap();
B2877:
namespace\f45(1181763650, 211);
namespace\__trap();
B2876:
namespace\f45(1181763650, 225);
namespace\__trap();
B2875:
namespace\f45(1181763650, 240);
namespace\__trap();
B2874:
if ((((namespace\__loadI64($l2 + 1904)) === 0))) { goto B3157; }
namespace\f85($l64);
B3157:
namespace\__storeI64($l2 + 1216, (namespace\__loadI64($l2 + 1952)));
namespace\__storeI64($l2 + 1208, (namespace\__loadI64($l2 + 1944)));
namespace\__storeI64($l2 + 1200, (namespace\__loadI64($l2 + 1936)));
B2477:
namespace\__storeI64($l2 + 1168, (namespace\__loadI64($l2 + 1192)));
namespace\__storeI64($l2 + 1160, (namespace\__loadI64($l2 + 1184)));
namespace\__storeI64($l2 + 1152, (namespace\__loadI64($l2 + 1176)));
namespace\__storeI64($l2 + 1176, 0);
namespace\__storeI64($l2 + 1184, 0);
namespace\__storeI64($l2 + 1192, 0);
$l4 = (namespace\__loadI64($l2 + 1200));
namespace\__storeI64($l2 + 1200, 0);
namespace\__storeI64($l2 + 1128, $l4);
$l4 = (namespace\__loadI64($l2 + 1208));
namespace\__storeI64($l2 + 1208, 0);
namespace\__storeI64($l2 + 1136, $l4);
$l4 = (namespace\__loadI64($l2 + 1216));
namespace\__storeI64($l2 + 1216, 0);
namespace\__storeI64($l2 + 1144, $l4);
F263::run(($l2 + 1108) & 0xFFFFFFFF, $l5, $l9, 1195656518);
$l7 = (namespace\__loadI32($l2 + 1120));
$l10 = (namespace\__loadI32($l2 + 1124));
$l11 = (namespace\__loadI328U($l2 + 1108));
F263::run(($l2 + 292) & 0xFFFFFFFF, $l5, $l9, 1719034226);
$l16 = (namespace\__loadI328U($l2 + 292));
$l3 = (F275::run($l54, $l35));
$l5 = (F275::run($l53, $l35));
$l6 = (F275::run($l41, $l35));
$l30 = (F275::run($l42, $l35));
$l52 = (F275::run($l43, $l35));
$l41 = (F275::run($l50, $l35));
$l51 = (F275::run($l49, $l35));
$l36 = (F275::run($l36, $l35));
$l37 = (F275::run($l37, $l35));
$l38 = (F275::run($l38, $l35));
$l39 = (F275::run($l39, $l35));
namespace\__fill($__bloodpdfEngineM, $l26, 0, 48);
namespace\__fill($__bloodpdfEngineM, $l21, 0, 264);
namespace\__storeI64($l27 + 8, 0);
namespace\__storeI64($l27, 0);
namespace\__storeI64($l25, (namespace\__loadI64($l2 + 1464)));
namespace\__storeI64($l25 + 8, (namespace\__loadI64($l2 + 1472)));
namespace\__storeI64($l25 + 16, (namespace\__loadI64($l2 + 1480)));
namespace\__storeI64($l24, (namespace\__loadI64($l2 + 1440)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l2 + 1448)));
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l2 + 1456)));
namespace\__storeI64($l23, (namespace\__loadI64($l2 + 1416)));
namespace\__storeI64($l23 + 8, (namespace\__loadI64($l2 + 1424)));
namespace\__storeI64($l23 + 16, (namespace\__loadI64($l2 + 1432)));
namespace\__storeI64($l2 + 368, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l2 + 360, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l2 + 352, (namespace\__loadI64($l1)));
namespace\__storeI64($l2 + 376, (namespace\__loadI64($l2 + 1640)));
namespace\__storeI64($l2 + 384, (namespace\__loadI64($l2 + 1648)));
namespace\__storeI64($l2 + 392, (namespace\__loadI64($l2 + 1656)));
namespace\__storeI64($l2 + 400, (namespace\__loadI64($l2 + 1576)));
namespace\__storeI64($l2 + 408, (namespace\__loadI64($l2 + 1584)));
namespace\__storeI64($l2 + 416, (namespace\__loadI64($l2 + 1592)));
namespace\__storeI3216($l2 + 1080, $l35);
namespace\__storeI3216($l2 + 1082, $l40);
namespace\__storeI3216($l2 + 1084, $l45);
namespace\__storeI3216($l2 + 1086, $l44);
namespace\__storeI3216($l2 + 1088, $l47);
namespace\__storeI3216($l2 + 324, 1000);
namespace\__storeI3216($l2 + 346, $l3);
namespace\__storeI3216($l2 + 348, $l5);
namespace\__storeI3216($l2 + 1090, $l3);
namespace\__storeI3216($l2 + 1092, $l5);
namespace\__storeI3216($l2 + 344, $l46);
namespace\__storeI3216($l2 + 342, $l39);
namespace\__storeI3216($l2 + 340, $l38);
namespace\__storeI3216($l2 + 338, $l37);
namespace\__storeI3216($l2 + 336, $l36);
namespace\__storeI3216($l2 + 334, $l51);
namespace\__storeI3216($l2 + 332, $l41);
namespace\__storeI3216($l2 + 330, $l52);
namespace\__storeI3216($l2 + 328, $l30);
namespace\__storeI3216($l2 + 326, $l6);
namespace\__storeI64($l2 + 440, (namespace\__loadI64($l2 + 1568)));
namespace\__storeI64($l2 + 432, (namespace\__loadI64($l2 + 1560)));
namespace\__storeI64($l2 + 424, (namespace\__loadI64($l2 + 1552)));
namespace\__storeF64($l2 + 312, $l55);
$l1 = ((int)(($l48 !== 0))) | ((int)(($l55 != (0.0))));
namespace\__storeI328($l2 + 1094, $l1);
namespace\__storeI32($l2 + 320, (($l1) ? 64 : 0) | $l56);
namespace\__storeI32($l2 + 1056, $l59);
$l1 = (int)(($l11 === 1));
namespace\__storeI32($l2 + 1052, ($l1) ? $l10 : 0);
namespace\__storeI32($l2 + 1048, ($l1) ? $l7 : 0);
namespace\__storeI32($l2 + 1044, $l58);
namespace\__storeI32($l2 + 1040, $l60);
namespace\__storeI32($l2 + 1036, $l33);
namespace\__storeI32($l2 + 1032, $l34);
namespace\__storeI32($l2 + 1028, $l31);
namespace\__storeI32($l2 + 1024, $l32);
namespace\__storeI32($l2 + 1020, $l28);
namespace\__storeI32($l2 + 1016, $l29);
namespace\__storeI64($l2 + 520, (namespace\__loadI64($l2 + 1368)));
namespace\__storeI64($l2 + 528, (namespace\__loadI64($l2 + 1376)));
namespace\__storeI64($l2 + 536, (namespace\__loadI64($l2 + 1384)));
namespace\__storeI64($l2 + 544, (namespace\__loadI64($l2 + 1296)));
namespace\__storeI64($l2 + 552, (namespace\__loadI64($l2 + 1304)));
namespace\__storeI64($l2 + 560, (namespace\__loadI64($l2 + 1312)));
namespace\__storeI64($l2 + 584, (namespace\__loadI64($l2 + 1168)));
namespace\__storeI64($l2 + 576, (namespace\__loadI64($l2 + 1160)));
namespace\__storeI64($l2 + 568, (namespace\__loadI64($l2 + 1152)));
namespace\__storeI64($l2 + 608, (namespace\__loadI64($l2 + 1144)));
namespace\__storeI64($l2 + 600, (namespace\__loadI64($l2 + 1136)));
namespace\__storeI64($l2 + 592, (namespace\__loadI64($l2 + 1128)));
namespace\__storeI64($l2 + 680, (namespace\__loadI64($l2 + 1264)));
namespace\__storeI64($l2 + 672, (namespace\__loadI64($l2 + 1256)));
namespace\__storeI64($l2 + 664, (namespace\__loadI64($l2 + 1248)));
namespace\__storeI32($l2 + 1060, 0);
namespace\__storeI328($l2 + 1097, 0);
namespace\__storeI3216($l2 + 1095, 0);
namespace\__store24($l2 + 976, $l80, $l80, $l61);
namespace\__store24($l2 + 952, $l74, $l74, $l62);
namespace\__storeI64($l2 + 1008, 0);
namespace\__storeI64($l2 + 1000, 0);
namespace\__storeI328($l2 + 1098, $l16);
$l1 = (namespace\__loadI3216U($l2 + 1084));
if ((($l1 > 8192))) { goto B3349; }
$l9 = $l1;
$l3 = 0;
$l8 = 0;
if ((($l1 === 0))) { goto B3357; }
namespace\f78(($l2 + 128) & 0xFFFFFFFF, 0, 0, 0, 2, $l9, 0, 3665366707);
$l3 = (namespace\__loadI32($l2 + 128));
$l8 = (namespace\__loadI64($l2 + 144));
B3357:
$l4 = 0;
$l1 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l4))) { goto B3368; }
namespace\__storeI3216($l1, (F276::run(($l2 + 312) & 0xFFFFFFFF, ($l4 & 0xFFFFFFFF))));
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B3368:
if ((((namespace\__loadI64($l2 + 800)) === 0))) { goto B3380; }
namespace\f85((namespace\__loadI6432U($l2 + 784)));
B3380:
namespace\__store24($l2 + 784, $l8, $l9, $l3);
B3349:
namespace\f78(($l2 + 104) & 0xFFFFFFFF, 0, 0, 0, 2, 128, 0, 3665366707);
namespace\__storeI64($l2 + 1808, 0);
namespace\__storeI32($l2 + 1804, 0);
namespace\__storeI64($l2 + 1816, (namespace\__loadI64($l2 + 120)));
namespace\__storeI6432($l2 + 1800, (namespace\__loadI64($l2 + 104)));
namespace\f78(($l2 + 80) & 0xFFFFFFFF, 0, 0, 0, 2, 128, 0, 3665366707);
namespace\__storeI64($l2 + 1784, 0);
namespace\__storeI32($l2 + 1780, 0);
namespace\__storeI64($l2 + 1792, (namespace\__loadI64($l2 + 96)));
namespace\__storeI6432($l2 + 1776, (namespace\__loadI64($l2 + 80)));
$l1 = 0;
$l5 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 128))) { goto B3408; }
$l3 = (F79::run(($l2 + 312) & 0xFFFFFFFF, $l1));
namespace\__storeI3216((namespace\f74(($l2 + 1800) & 0xFFFFFFFF, 2, 3665366707)), $l3);
$l7 = (F277::run(($l2 + 312) & 0xFFFFFFFF, $l3));
namespace\__storeI3216((namespace\f74(($l2 + 1776) & 0xFFFFFFFF, 2, 3665366707)), $l7);
$l5 = ((((int)(($l1 < 32))) | ((int)(($l1 === 127)))) | ((int)((($l3 & 65535) !== 0)))) & $l5;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B3408:
namespace\f78(($l2 + 56) & 0xFFFFFFFF, 0, 0, 0, 2, 256, 0, 3665366707);
namespace\__storeI64($l2 + 1760, 0);
namespace\__storeI32($l2 + 1756, 0);
namespace\__storeI64($l2 + 1768, (namespace\__loadI64($l2 + 72)));
namespace\__storeI6432($l2 + 1752, (namespace\__loadI64($l2 + 56)));
$l1 = 1536;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 1792))) { goto B3435; }
$l3 = (F79::run(($l2 + 312) & 0xFFFFFFFF, $l1));
namespace\__storeI3216((namespace\f74(($l2 + 1752) & 0xFFFFFFFF, 2, 3665366707)), $l3);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l7 = ((int)((($l3 & 65535) !== 0))) | $l7;
continue 1;
}
B3435:
if (((($l7 & 1) === 0))) { goto B3450; }
$l1 = ($l2 + 736) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l2 + 752)) === 0))) { goto B3454; }
namespace\f85((namespace\__loadI6432U($l2 + 736)));
B3454:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l2 + 1768)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l2 + 1760)));
namespace\__storeI64($l1, (namespace\__loadI64($l2 + 1752)));
goto B3449;
B3450:
if ((((namespace\__loadI64($l2 + 1768)) === 0))) { goto B3449; }
namespace\f85((namespace\__loadI6432U($l2 + 1752)));
B3449:
$l4 = (namespace\__loadI64($l2 + 1808));
$l14 = (((32 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : 32;
$l12 = 0;
$l10 = (namespace\__loadI32($l2 + 1800));
$l11 = (namespace\__loadI32($l2 + 568));
$l17 = (namespace\__loadI64($l2 + 576));
$l13 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l11 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l4))) { goto B3494; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l3 = (namespace\__loadI32($l1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
if ((($l3 < 65536))) { continue 1; }
break;
}
$l7 = $l3 >> (16 & 31);
$l8 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l10 + (((($l8 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l8;
if ((($l9 === 127))) { continue 3; }
if ((($l14 === $l9))) { goto B3490; }
$l8 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l3 = (namespace\__loadI3216U($l1));
$l1 = ($l1 + 2) & 0xFFFFFFFF;
if ((($l3 !== $l7))) { continue 1; }
break;
}
if ((((63 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B3527; }
$l12 = (1 << ($l9 & 63)) | $l12;
continue 1;
B3527:
$l13 = (1 << (((\is_int($v64 = $l9 + -64) ? $v64 : namespace\__add64($l9, -64))) & 63)) | $l13;
continue 1;
}
B3494:
break;
}
namespace\f78(($l2 + 32) & 0xFFFFFFFF, 0, 0, 0, 2, 128, 0, 3665366707);
namespace\__storeI64($l2 + 1736, 0);
namespace\__storeI32($l2 + 1732, 0);
namespace\__storeI64($l2 + 1744, (namespace\__loadI64($l2 + 48)));
namespace\__storeI6432($l2 + 1728, (namespace\__loadI64($l2 + 32)));
$l1 = 128;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 256))) { goto B3547; }
$l3 = (F79::run(($l2 + 312) & 0xFFFFFFFF, $l1));
namespace\__storeI3216((namespace\f74(($l2 + 1728) & 0xFFFFFFFF, 2, 3665366707)), $l3);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B3547:
$l1 = ($l2 + 760) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l2 + 776)) === 0))) { goto B3561; }
namespace\f85((namespace\__loadI6432U($l2 + 760)));
B3561:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l2 + 1744)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l2 + 1736)));
namespace\__storeI64($l1, (namespace\__loadI64($l2 + 1728)));
if ((((namespace\__loadI64($l2 + 704)) === 0))) { goto B3574; }
namespace\f85((namespace\__loadI6432U($l2 + 688)));
B3574:
namespace\__storeI64($l21 + 16, (namespace\__loadI64($l2 + 1816)));
namespace\__storeI64($l21 + 8, (namespace\__loadI64($l2 + 1808)));
namespace\__storeI64($l21, (namespace\__loadI64($l2 + 1800)));
$l1 = ($l2 + 712) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l2 + 728)) === 0))) { goto B3588; }
namespace\f85((namespace\__loadI6432U($l2 + 712)));
B3588:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l2 + 1792)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l2 + 1784)));
namespace\__storeI64($l1, (namespace\__loadI64($l2 + 1776)));
namespace\__storeI64($l2 + 1008, $l13);
namespace\__storeI64($l2 + 1000, $l12);
namespace\__storeI328($l2 + 1095, $l5 & 1);
$t909 = namespace\__loadI64($l2 + 552);
$t910 = namespace\__loadI64($l2 + 528);
namespace\__storeI328($l2 + 1096, (int)((($t909 | $t910) !== 0)));
$t911 = namespace\__loadI32($l2 + 352);
$l9 = (namespace\__loadI64($l2 + 360));
$l5 = (($l9 === 0)) ? 1299072 : $t911;
$l10 = (namespace\__loadI3216U($l2 + 1084));
$l17 = $l10 & 65535;
$l14 = (namespace\__loadI6432U($l2 + 1048));
if ((($l14 === 0))) { goto B3487; }
$l7 = (namespace\__loadI32($l2 + 1052));
if ((($l7 < 6))) { goto B3487; }
$l12 = (\is_int($v64 = $l7 + $l14) ? $v64 : namespace\__add64($l7, $l14));
if (((($l9 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B3487; }
$l1 = (namespace\f257($l5, $l9, (\is_int($v64 = $l14 + 4) ? $v64 : namespace\__add64($l14, 4))));
if (((($l1 & 65535) === 0))) { goto B3488; }
if (((($l10 & 65535) > 8192))) { goto B3488; }
$l4 = namespace\__add64(($l1 & 65535), $l14);
$l19 = (\is_int($v64 = $l4 + 4) ? $v64 : namespace\__add64($l4, 4));
if (((($l12 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B3488; }
if (($l10 & 65535)) { goto B3636; }
$l11 = 0;
goto B3635;
B3636:
$l11 = ((namespace\f268($l17, 1, 3952531833)) & 0xFFFFFFFF);
B3635:
$t926 = (((namespace\f257($l5, $l9, $l4)) & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t926 === 0) { goto B3646; } elseif ($t926 === 1) { goto B3645; } else { goto B3489; }
B3646:
$l13 = (\is_int($v64 = $l4 + 6) ? $v64 : namespace\__add64($l4, 6));
if (((($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B3489; }
$l1 = (namespace\f257($l5, $l9, (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2))));
$l4 = (namespace\f257($l5, $l9, $l19)) & 65535;
if ((namespace\__ltu64($l12, (namespace\__add64(($l4 << (1 & 63)), $l13))))) { goto B3489; }
$l8 = $l1 & 65535;
$l1 = ($l11 + ($l1 & 65535)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B3489; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B3666; }
namespace\__storeI328($l1, (namespace\f257($l5, $l9, $l13)));
B3666:
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 2) ? $v64 : namespace\__add64($l13, 2));
continue 1;
}
B3645:
$l20 = (namespace\f257($l5, $l9, (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2)))) & 65535;
if ((namespace\__ltu64($l12, (namespace\__add64(((\is_int($v64 = $l20 * 6) ? $v64 : namespace\__mul64($l20, 6))), $l19))))) { goto B3489; }
$l16 = $l10 & 65535;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l20))) { goto B3489; }
$l13 = namespace\__add64(((\is_int($v64 = $l8 * 6) ? $v64 : namespace\__mul64($l8, 6))), $l19);
$l1 = (namespace\f257($l5, $l9, $l13));
$l3 = (namespace\f257($l5, $l9, (\is_int($v64 = $l13 + 2) ? $v64 : namespace\__add64($l13, 2))));
$l4 = ((($l3 & 65535) < $l16)) ? (namespace\__add64(($l3 & 65535), 1)) : $l17;
$l22 = namespace\__sub64($l4, ($l1 & 65535));
$l4 = ((($l4 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? 0 : $l22;
$l1 = ($l11 + ($l1 & 65535)) & 0xFFFFFFFF;
$l3 = (namespace\f257($l5, $l9, (\is_int($v64 = $l13 + 4) ? $v64 : namespace\__add64($l13, 4))));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B3700; }
namespace\__storeI328($l1, $l3);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B3700:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B3490:
namespace\f48(1832683353, 130);
namespace\__trap();
B3489:
if ((((namespace\__loadI64($l2 + 824)) === 0))) { goto B3718; }
namespace\f85((namespace\__loadI6432U($l2 + 808)));
B3718:
namespace\__store24($l2 + 808, $l17, $l17, $l11);
B3488:
if ((($l7 < 14))) { goto B3487; }
$l1 = (namespace\f257($l5, $l9, (\is_int($v64 = $l14 + 12) ? $v64 : namespace\__add64($l14, 12))));
if (((($l1 & 65535) === 0))) { goto B3487; }
$l14 = namespace\__add64(($l1 & 65535), $l14);
$l8 = (\is_int($v64 = $l14 + 4) ? $v64 : namespace\__add64($l14, 4));
if (((($l12 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B3487; }
namespace\__storeI6432($l2 + 1060, $l14);
$l3 = (namespace\f257($l5, $l9, (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2))));
if (((($l3 & 65535) === 0))) { goto B3487; }
if (((($l10 & 65535) > 4096))) { goto B3487; }
if ((namespace\__ltu64($l12, (namespace\__add64((($l3 & 65535) << (2 & 63)), $l8))))) { goto B3487; }
if (($l10 & 65535)) { goto B3750; }
$l1 = 0;
goto B3749;
B3750:
$l1 = ((namespace\f268($l17, 8, 3952531833)) & 0xFFFFFFFF);
B3749:
$l3 = $l3 & 65535;
$l13 = ((($l3 < 64)) ? $l3 : 64);
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l4))) { goto B3762; }
$t955 = F256::run($l5, $l9, $l8);
F271::run(($l2 + 1964) & 0xFFFFFFFF, $l5, $l9, (\is_int($v64 = $l14 + $t955) ? $v64 : namespace\__add64($l14, $t955)), $l12, 1 << ($l4 & 63), $l1, $l17);
$l8 = (\is_int($v64 = $l8 + 4) ? $v64 : namespace\__add64($l8, 4));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B3762:
if ((((namespace\__loadI64($l2 + 848)) === 0))) { goto B3774; }
namespace\f85((namespace\__loadI6432U($l2 + 832)));
B3774:
namespace\__store24($l2 + 832, $l17, $l17, $l1);
B3487:
$l8 = (namespace\__loadI6432U($l2 + 1040));
if ((($l8 === 0))) { goto B3787; }
$l1 = (namespace\__loadI32($l2 + 1044));
if ((($l1 < 10))) { goto B3787; }
$l14 = (\is_int($v64 = $l1 + $l8) ? $v64 : namespace\__add64($l1, $l8));
if (((($l9 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B3787; }
$l4 = namespace\__add64(((namespace\f257($l5, $l9, (\is_int($v64 = $l8 + 8) ? $v64 : namespace\__add64($l8, 8)))) & 65535), $l8);
$l13 = (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2));
if (((($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B3787; }
$l11 = (namespace\f257($l5, $l9, $l4));
if (((($l11 & 65535) === 0))) { goto B3787; }
$l20 = $l11 & 65535;
if ((namespace\__ltu64($l14, (namespace\__add64(($l20 << (1 & 63)), $l13))))) { goto B3787; }
namespace\f78(($l2 + 8) & 0xFFFFFFFF, 0, 0, 0, 4, (\is_int($v64 = $l20 * 5) ? $v64 : namespace\__mul64($l20, 5)), 0, 3952531833);
namespace\__storeI64($l2 + 1944, 0);
namespace\__storeI32($l2 + 1940, 0);
namespace\__storeI64($l2 + 1952, (namespace\__loadI64($l2 + 24)));
namespace\__storeI6432($l2 + 1936, (namespace\__loadI64($l2 + 8)));
$l13 = (namespace\f268($l20, 4, 3952531833));
$l24 = 0;
if (((((namespace\__loadI64($l2 + 696)) ^ \PHP_INT_MIN) < (33 ^ \PHP_INT_MIN)))) { goto B3821; }
$l24 = (namespace\__loadI3216U((((namespace\__loadI32($l2 + 688)) + 64) & 0xFFFFFFFF)));
B3821:
$l16 = ($l13 & 0xFFFFFFFF);
$l69 = (\is_int($v64 = $l4 + 6) ? $v64 : namespace\__add64($l4, 6));
$l67 = (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2));
$l12 = 0;
$l13 = 0;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = namespace\__add64($l67, ($l13 << (1 & 63)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l13))) { goto B3835; }
$l65 = (namespace\f257($l5, $l9, $l22)) & 65535;
$l19 = (\is_int($v64 = $l4 + $l65) ? $v64 : namespace\__add64($l4, $l65));
$l18 = (\is_int($v64 = $l19 + 6) ? $v64 : namespace\__add64($l19, 6));
if (((($l14 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B3844; }
$l3 = (namespace\f257($l5, $l9, $l19));
$l1 = (namespace\f257($l5, $l9, (\is_int($v64 = $l19 + 2) ? $v64 : namespace\__add64($l19, 2))));
$l68 = (namespace\f257($l5, $l9, (\is_int($v64 = $l19 + 4) ? $v64 : namespace\__add64($l19, 4)))) & 65535;
$l18 = namespace\__add64(($l68 << (1 & 63)), $l18);
if ((!(($l14 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B3843; }
B3844:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l22 = (\is_int($v64 = $l22 + 2) ? $v64 : namespace\__add64($l22, 2));
continue 1;
B3843:
break;
}
$l25 = 0;
if (((($l1 & 16) === 0))) { goto B3868; }
if ((namespace\__ltu64($l14, ((\is_int($v64 = $l18 + 2) ? $v64 : namespace\__add64($l18, 2)))))) { goto B3868; }
$l25 = (namespace\f257($l5, $l9, $l18)) & 65535;
B3868:
$l76 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l31 = $l1 & 65535;
$l78 = namespace\__divu64($l12, 5);
$l71 = (\is_int($v64 = $l69 + $l65) ? $v64 : namespace\__add64($l69, $l65));
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = namespace\__add64($l71, ($l22 << (1 & 63)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l68 === $l22))) { goto B3890; }
$t987 = namespace\f257($l5, $l9, $l18);
F269::run(($l2 + 1920) & 0xFFFFFFFF, $l5, $l9, $l14, 7, $l3, namespace\__add64($l19, ($t987 & 65535)));
$l1 = (namespace\__loadI3216U($l2 + 1920));
if ((($l1 > 6))) { goto B3898; }
if ((((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 118) === 0))) { goto B3898; }
$l65 = (namespace\__loadI64($l2 + 1928));
$l70 = (\is_int($v64 = $l65 + 6) ? $v64 : namespace\__add64($l65, 6));
if (((($l70 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN)))) { goto B3889; }
if (((($l14 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B3898; }
$l7 = (namespace\f257($l5, $l9, $l65));
if ((($l1 !== 5))) { goto B3918; }
if (((($l7 & 65535) !== 3))) { goto B3917; }
$l66 = 0;
if (((((namespace\f257($l5, $l9, (\is_int($v64 = $l65 + 2) ? $v64 : namespace\__add64($l65, 2)))) & 65535) === 0))) { goto B3914; }
if ((!namespace\__ltu64($l14, ((\is_int($v64 = $l65 + 8) ? $v64 : namespace\__add64($l65, 8)))))) { goto B3915; }
goto B3914;
B3918:
if ((($l1 !== 6))) { goto B3917; }
if (((($l7 & 65535) === 3))) { goto B3916; }
B3917:
$l70 = (\is_int($v64 = $l65 + 2) ? $v64 : namespace\__add64($l65, 2));
goto B3915;
B3916:
$l66 = 0;
$t1002 = namespace\f257($l5, $l9, (\is_int($v64 = $l65 + 2) ? $v64 : namespace\__add64($l65, 2)));
$l70 = namespace\__add64($l65, (($t1002 & 65535) << (1 & 63)));
if ((namespace\__ltu64($l14, ((\is_int($v64 = $l70 + 8) ? $v64 : namespace\__add64($l70, 8)))))) { goto B3914; }
$l70 = (\is_int($v64 = $l70 + 4) ? $v64 : namespace\__add64($l70, 4));
if (((((namespace\f257($l5, $l9, $l70)) & 65535) === 0))) { goto B3914; }
$l70 = (\is_int($v64 = $l70 + 2) ? $v64 : namespace\__add64($l70, 2));
B3915:
$t1006 = namespace\f257($l5, $l9, $l70);
$l66 = namespace\__add64($l65, ($t1006 & 65535));
B3914:
if ((($l66 === 0))) { goto B3898; }
if ((namespace\__ltu64($l14, ((\is_int($v64 = $l66 + 4) ? $v64 : namespace\__add64($l66, 4)))))) { goto B3898; }
F271::run(($l2 + 1916) & 0xFFFFFFFF, $l5, $l9, $l66, $l14, 0, 0, 0);
$l6 = (namespace\__loadI3216U($l2 + 1916));
$l21 = (namespace\__loadI3216U($l2 + 1918));
if ((($l6 > $l21))) { goto B3898; }
if (((($l12 ^ \PHP_INT_MIN) < (327675 ^ \PHP_INT_MIN)))) { goto B3897; }
B3898:
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l18 = (\is_int($v64 = $l18 + 2) ? $v64 : namespace\__add64($l18, 2));
continue 1;
B3897:
break;
}
$l30 = $l24 & 65535;
if ((($l23 | ((int)(($l30 === 0)))) & 1)) { goto B3885; }
if ((($l30 < $l6))) { goto B3887; }
if ((($l30 <= $l21))) { goto B3888; }
goto B3887;
B3890:
namespace\__storeI32((($l16 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), ((((namespace\__divu64($l12, 5)) & 0xFFFFFFFF)) & 65535) | (((($l78 & 0xFFFFFFFF)) << (16 & 31)) & 0xFFFFFFFF));
$l13 = $l76;
continue 2;
B3889:
namespace\f45(1976265916, 558);
namespace\__trap();
B3888:
if (((((int)((((F278::run($l5, $l9, $l66, $l14, $l24)) & 255) === 0))) === 0))) { goto B3886; }
B3887:
$l23 = 0;
if ((($l1 !== 6))) { goto B3885; }
if (((($l7 & 65535) !== 3))) { goto B3885; }
$l77 = (\is_int($v64 = $l65 + 2) ? $v64 : namespace\__add64($l65, 2));
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === 3))) { goto B3885; }
$l12 = (\is_int($v64 = $l77 + 2) ? $v64 : namespace\__add64($l77, 2));
if (((($l12 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN)))) { goto B3884; }
if (((($l14 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B3885; }
$l70 = (namespace\f257($l5, $l9, $l77)) & 65535;
$l77 = namespace\__add64(($l70 << (1 & 63)), $l12);
if (((($l14 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN)))) { goto B3885; }
$l30 = (int)(($l18 === 1));
$l75 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
$l18 = $l75;
if (($l30)) { continue 1; }
$l18 = (\is_int($v64 = $l70 + 1) ? $v64 : namespace\__add64($l70, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l70 = (\is_int($v64 = $l12 + 2) ? $v64 : namespace\__add64($l12, 2));
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
if (((((int)(($l18 === 0))) === 0))) { goto B4023; }
$l18 = $l75;
continue 2;
B4023:
$l30 = (namespace\f257($l5, $l9, $l12));
$l12 = $l70;
if (((((F278::run($l5, $l9, namespace\__add64($l65, ($l30 & 65535)), $l14, $l24)) & 255) === 0))) { continue 1; }
break;
}
break;
}
B3886:
$l23 = 1;
B3885:
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
namespace\__storeI32((namespace\f74(($l2 + 1936) & 0xFFFFFFFF, 4, 3952531833)), (($l7 << (16 & 31)) & 0xFFFFFFFF) | ((($l1 << (24 & 31)) & 0xFFFFFFFF) | $l31));
namespace\__storeI32((namespace\f74(($l2 + 1936) & 0xFFFFFFFF, 4, 3952531833)), (($l6 << (16 & 31)) & 0xFFFFFFFF) | $l21);
namespace\__storeI6432((namespace\f74(($l2 + 1936) & 0xFFFFFFFF, 4, 3952531833)), $l65);
namespace\__storeI6432((namespace\f74(($l2 + 1936) & 0xFFFFFFFF, 4, 3952531833)), $l66);
namespace\__storeI32((namespace\f74(($l2 + 1936) & 0xFFFFFFFF, 4, 3952531833)), $l25);
$l12 = (namespace\__loadI64($l2 + 1944));
continue 1;
B3884:
break;
}
break;
}
namespace\f45(1976265916, 730);
namespace\__trap();
B3835:
namespace\__storeI32($l2 + 1712, 1818847073);
namespace\__storeI64($l2 + 1704, 8245080910679927156);
namespace\__storeI64($l2 + 1696, 7882817126634450529);
namespace\__storeI64($l2 + 1688, 7598539507618770288);
$l22 = 0;
namespace\__storeI64($l2 + 1888, 0);
namespace\__storeI64($l2 + 1896, 0);
namespace\__storeI64($l2 + 1904, 0);
namespace\__storeI64($l2 + 1872, 0);
namespace\__storeI64($l2 + 1880, 0);
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 7))) { goto B4076; }
$l1 = (namespace\__loadI32((((($l2 + 1688) & 0xFFFFFFFF) + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l13 !== 5))) { goto B4084; }
namespace\__storeI32($l2 + 1868, 1667329140);
namespace\__storeI32($l2 + 1864, $l1);
F279::run(($l2 + 1832) & 0xFFFFFFFF, $l5, $l9, $l8, $l14, 1634885986, ($l2 + 1864) & 0xFFFFFFFF, 2);
goto B4083;
B4084:
namespace\__storeI32($l2 + 1860, $l1);
F279::run(($l2 + 1832) & 0xFFFFFFFF, $l5, $l9, $l8, $l14, 1634885986, ($l2 + 1860) & 0xFFFFFFFF, 1);
B4083:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l4 = (namespace\__loadI64($l2 + 1840));
$l7 = (namespace\__loadI32($l2 + 1832));
$l1 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B4101; }
$l3 = (namespace\__loadI3216U($l1));
namespace\__storeI3216((namespace\f74(($l2 + 1888) & 0xFFFFFFFF, 2, 3952531833)), $l3);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l1 = ($l1 + 2) & 0xFFFFFFFF;
continue 1;
}
B4101:
if ((((namespace\__loadI64($l2 + 1848)) === 0))) { goto B4115; }
namespace\f85($l7);
B4115:
$l22 = (namespace\__loadI64($l2 + 1896));
namespace\__storeI6416((((($l2 + 1872) & 0xFFFFFFFF) + (((($l13 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l22);
continue 1;
}
B4076:
$t1047 = namespace\__loadI3216U($l2 + 1882);
$t1048 = namespace\__loadI3216U($l2 + 1874);
if ((($t1047 <= $t1048))) { goto B4127; }
$l1 = $l10 & 65535;
if ((($l1 > 4096))) { goto B4127; }
if (($l1)) { goto B4136; }
$l3 = 0;
goto B4135;
B4136:
$l3 = ((namespace\f268($l17, 8, 3952531833)) & 0xFFFFFFFF);
B4135:
$l6 = ((namespace\__loadI32($l2 + 1936)) + 12) & 0xFFFFFFFF;
$l19 = 0;
$l7 = (namespace\__loadI32($l2 + 1888));
$l10 = $l11 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = $l19;
if ((($l8 === $l22))) { goto B4151; }
$l19 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l1 = (namespace\__loadI3216U((($l7 + (((($l8 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l10 <= $l1))) { continue 1; }
$l11 = (namespace\__loadI32((($l16 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l1 = $l11 >> (16 & 31);
$l11 = $l11 & 65535;
$l18 = $l1;
$l4 = namespace\__sub64((((($l1 > $l11)) ? $l1 : $l11)), $l18);
$l13 = 1 << ($l8 & 63);
$l1 = ($l6 + ((($l1 * 20) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = namespace\__add64(((\is_int($v64 = $l18 * 5) ? $v64 : namespace\__mul64($l18, 5))), 3);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { continue 2; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B3786; }
$t1061 = namespace\__loadI6432U($l1);
F271::run(($l2 + 1828) & 0xFFFFFFFF, $l5, $l9, $t1061, $l14, $l13, $l3, $l17);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l8 = (\is_int($v64 = $l8 + 5) ? $v64 : namespace\__add64($l8, 5));
$l1 = ($l1 + 20) & 0xFFFFFFFF;
continue 1;
}
break;
}
B4151:
if ((((namespace\__loadI64($l2 + 944)) === 0))) { goto B4187; }
namespace\f85((namespace\__loadI6432U($l2 + 928)));
B4187:
namespace\__store24($l2 + 928, $l17, $l17, $l3);
B4127:
namespace\__storeI328($l2 + 1097, $l23 & 1);
$l1 = ($l2 + 856) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l2 + 872)) === 0))) { goto B4201; }
namespace\f85((namespace\__loadI6432U($l2 + 856)));
B4201:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l2 + 1952)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l2 + 1944)));
namespace\__storeI64($l1, (namespace\__loadI64($l2 + 1936)));
if ((((namespace\__loadI64($l2 + 896)) === 0))) { goto B4214; }
namespace\f85((namespace\__loadI6432U($l2 + 880)));
B4214:
namespace\__store24($l2 + 880, $l20, $l20, $l16);
$l1 = ($l2 + 904) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l2 + 920)) === 0))) { goto B4226; }
namespace\f85((namespace\__loadI6432U($l2 + 904)));
B4226:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l2 + 1904)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l2 + 1896)));
namespace\__storeI64($l1, (namespace\__loadI64($l2 + 1888)));
namespace\__storeI64($l27, (namespace\__loadI64($l2 + 1872)));
namespace\__storeI64($l27 + 8, (namespace\__loadI64($l2 + 1880)));
B3787:
F280::run(($l2 + 1688) & 0xFFFFFFFF, ($l2 + 312) & 0xFFFFFFFF, 1953396077);
if ((((namespace\__loadI64($l2 + 632)) === 0))) { goto B4245; }
namespace\f85((namespace\__loadI6432U($l2 + 616)));
B4245:
namespace\__storeI64($l26 + 16, (namespace\__loadI64($l2 + 1704)));
namespace\__storeI64($l26 + 8, (namespace\__loadI64($l2 + 1696)));
namespace\__storeI64($l26, (namespace\__loadI64($l2 + 1688)));
F280::run(($l2 + 1936) & 0xFFFFFFFF, ($l2 + 312) & 0xFFFFFFFF, 1718772067);
$l1 = ($l2 + 640) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l2 + 656)) === 0))) { goto B4260; }
namespace\f85((namespace\__loadI6432U($l2 + 640)));
B4260:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l2 + 1952)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l2 + 1944)));
namespace\__storeI64($l1, (namespace\__loadI64($l2 + 1936)));
namespace\__copy($__bloodpdfEngineM, $l15, ($l2 + 312) & 0xFFFFFFFF, 792);
$l5 = 0;
goto B102;
B3786:
namespace\f48(1976265916, 1028);
namespace\__trap();
B1367:
if ((((namespace\__loadI64($l2 + 1568)) < 1))) { goto B4280; }
namespace\f64(($l2 + 1552) & 0xFFFFFFFF);
B4280:
if ((((namespace\__loadI64($l2 + 1592)) < 1))) { goto B4286; }
namespace\f64(($l2 + 1576) & 0xFFFFFFFF);
B4286:
if ((((namespace\__loadI64($l2 + 1656)) === 0))) { goto B4292; }
namespace\f85($l10);
B4292:
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B4298; }
namespace\f85($l6);
B4298:
namespace\__store24($l0 + 8, 0, 26, 1058904);
$l5 = 1;
B102:
namespace\__storeI328($l0, $l5);
$__bloodpdfEngineG0 = ($l2 + 1968) & 0xFFFFFFFF;
}
}
