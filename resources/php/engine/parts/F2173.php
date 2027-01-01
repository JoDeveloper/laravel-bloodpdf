<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2173 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l5 = ($__bloodpdfEngineG0 - 1584) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\f65(($l5 + 824) & 0xFFFFFFFF, $l1);
$l6 = (namespace\__loadI64($l5 + 840));
namespace\__storeI64($l5 + 928, $l6);
namespace\__storeI64($l5 + 920, (namespace\__loadI64($l5 + 832)));
namespace\__storeI64($l5 + 912, (namespace\__loadI64($l5 + 824)));
F887::run(($l5 + 800) & 0xFFFFFFFF, ($l5 + 912) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l5 + 816));
$l8 = (namespace\__loadI64($l5 + 808));
$l9 = (namespace\__loadI32($l5 + 804));
$l1 = (namespace\__loadI32($l5 + 800));
if ((($l6 < 1))) { goto B44; }
namespace\f64(($l5 + 912) & 0xFFFFFFFF);
B44:
namespace\__storeI32($l5 + 1164, $l9);
namespace\__storeI32($l5 + 1160, $l1);
namespace\__storeI64($l5 + 1176, $l7);
namespace\__storeI64($l5 + 1168, $l8);
$l9 = (int)(($l7 < -6917529027641081856));
$l8 = ($l9) ? (((($l7 >> 56) & 255)) & 31) : $l8;
if ((($l8 === 12))) { goto B55; }
if ((($l8 !== 0))) { goto B54; }
if ((($l7 < 1))) { goto B62; }
namespace\f64(($l5 + 1160) & 0xFFFFFFFF);
B62:
namespace\__storeI328($l0, 0);
goto B53;
B55:
if (((namespace\f21(($l9) ? (($l5 + 1160) & 0xFFFFFFFF) : $l1, 1053565, 12)))) { goto B54; }
if ((($l7 < 1))) { goto B73; }
namespace\f64(($l5 + 1160) & 0xFFFFFFFF);
B73:
if ((((namespace\__loadI328U($l2)) !== 1))) { goto B78; }
namespace\__storeI328($l0 + 40, 1);
namespace\__storeI328($l0, 1);
$l1 = (namespace\__loadI32($l2 + 1));
namespace\__storeF64($l0 + 32, namespace\__fdiv(((float)($l1 >> (24 & 31))), (255.0)));
namespace\__storeF64($l0 + 8, namespace\__fdiv(((float)($l1 & 255)), (255.0)));
namespace\__storeF64($l0 + 24, namespace\__fdiv(((float)(($l1 >> (16 & 31)) & 255)), (255.0)));
namespace\__storeF64($l0 + 16, namespace\__fdiv(((float)(($l1 >> (8 & 31)) & 255)), (255.0)));
goto B53;
B78:
namespace\__storeI328($l0, 0);
goto B53;
B54:
$l9 = ($l0 + 8) & 0xFFFFFFFF;
if (((((namespace\f66(($l5 + 1160) & 0xFFFFFFFF, 1241088)) & 1) === 0))) { goto B116; }
namespace\f67($l5, ($l5 + 1160) & 0xFFFFFFFF, 1, $l8);
$l7 = (namespace\__loadI64($l5 + 16));
$l8 = (namespace\__loadI64($l5 + 8));
$l2 = (namespace\__loadI32($l5 + 4));
$l1 = (namespace\__loadI32($l5));
if ((((namespace\__loadI64($l5 + 1176)) < 1))) { goto B129; }
namespace\f64(($l5 + 1160) & 0xFFFFFFFF);
B129:
namespace\__storeI32($l5 + 1140, $l2);
namespace\__storeI32($l5 + 1136, $l1);
namespace\__storeI64($l5 + 1152, $l7);
namespace\__storeI64($l5 + 1144, $l8);
$l2 = (int)(($l7 < -6917529027641081856));
$l8 = ($l2) ? (((($l7 >> 56) & 255)) & 31) : $l8;
if ((namespace\__ltu64(1, ((\is_int($v64 = $l8 + -3) ? $v64 : namespace\__add64($l8, -3)))))) { goto B139; }
$l6 = (F2108::run((namespace\__loadI328U((($l2) ? (($l5 + 1136) & 0xFFFFFFFF) : $l1)))));
if (((($l6 & 255) !== 1))) { goto B144; }
$l2 = (($l7 < -6917529027641081856)) ? (($l5 + 1136) & 0xFFFFFFFF) : $l1;
$l10 = (F2108::run((namespace\__loadI328U((($l2 + 1) & 0xFFFFFFFF)))));
if (((($l10 & 255) !== 1))) { goto B150; }
$l11 = (F2108::run((namespace\__loadI328U((($l2 + 2) & 0xFFFFFFFF)))));
if (((($l11 & 255) !== 1))) { goto B157; }
if ((($l8 !== 4))) { goto B164; }
$l1 = (namespace\__loadI328U(((((($l7 < -6917529027641081856)) ? (($l5 + 1136) & 0xFFFFFFFF) : $l1) + 3) & 0xFFFFFFFF)));
if ((($l7 < 1))) { goto B169; }
namespace\f64(($l5 + 1136) & 0xFFFFFFFF);
B169:
$l7 = (F2108::run($l1));
if (((($l7 & 255) !== 1))) { goto B115; }
$l1 = namespace\__mul32(((((($l7 >> 8) & 72057594037927935)) & 0xFFFFFFFF)), 17);
if (((($l1 >> (8 & 31)) === 0))) { goto B163; }
namespace\f45(470176938, 79);
namespace\__trap();
B164:
$l1 = 255;
if ((($l7 < 1))) { goto B163; }
namespace\f64(($l5 + 1136) & 0xFFFFFFFF);
B163:
$l2 = namespace\__mul32(((((($l6 >> 8) & 72057594037927935)) & 0xFFFFFFFF)), 17);
if (($l2 >> (8 & 31))) { goto B114; }
$l4 = namespace\__mul32(((((($l10 >> 8) & 72057594037927935)) & 0xFFFFFFFF)), 17);
if (($l4 >> (8 & 31))) { goto B113; }
$l3 = namespace\__mul32(((((($l11 >> 8) & 72057594037927935)) & 0xFFFFFFFF)), 17);
if (($l3 >> (8 & 31))) { goto B112; }
namespace\__storeI328($l5 + 911, $l1);
namespace\__storeI328($l5 + 910, $l3);
namespace\__storeI328($l5 + 909, $l4);
namespace\__storeI328($l5 + 908, $l2);
F2171::run($l9, ($l5 + 908) & 0xFFFFFFFF);
namespace\__storeI328($l0, 1);
goto B53;
B157:
if ((($l7 < 1))) { goto B206; }
namespace\f64(($l5 + 1136) & 0xFFFFFFFF);
B206:
namespace\__storeI328($l0, 0);
goto B53;
B150:
if ((($l7 < 1))) { goto B214; }
namespace\f64(($l5 + 1136) & 0xFFFFFFFF);
B214:
namespace\__storeI328($l0, 0);
goto B53;
B144:
if ((($l7 < 1))) { goto B222; }
namespace\f64(($l5 + 1136) & 0xFFFFFFFF);
B222:
namespace\__storeI328($l0, 0);
goto B53;
B139:
$l6 = (\is_int($v64 = $l8 + -6) ? $v64 : namespace\__add64($l8, -6));
if ((((2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B230; }
$t49 = ($l6 & 0xFFFFFFFF);
if ($t49 === 0) { goto B234; } elseif ($t49 === 1) { goto B230; } elseif ($t49 === 2) { goto B234; } else { goto B234; }
B234:
$l6 = (F2174::run(($l5 + 1136) & 0xFFFFFFFF, 0));
if (((($l6 & 255) === 1))) { goto B98; }
if ((($l7 < 1))) { goto B242; }
namespace\f64(($l5 + 1136) & 0xFFFFFFFF);
B242:
namespace\__storeI328($l0, 0);
goto B53;
B230:
if ((($l7 >= 1))) { goto B97; }
goto B96;
B116:
if (((((namespace\f888(($l5 + 1160) & 0xFFFFFFFF, 1245032)) & 1) === 0))) { goto B254; }
F1084::run(($l5 + 784) & 0xFFFFFFFF, ($l5 + 1160) & 0xFFFFFFFF, 1236392);
if (((((int)(((namespace\__loadI64($l5 + 784)) === 0))) === 0))) { goto B254; }
$l8 = (namespace\__loadI64($l5 + 792));
namespace\f67(($l5 + 760) & 0xFFFFFFFF, ($l5 + 1160) & 0xFFFFFFFF, 0, $l8);
$l7 = (namespace\__loadI64($l5 + 776));
namespace\__storeI64($l5 + 1128, $l7);
namespace\__storeI64($l5 + 1120, (namespace\__loadI64($l5 + 768)));
namespace\__storeI64($l5 + 1112, (namespace\__loadI64($l5 + 760)));
$l1 = (namespace\f63(1231304, ($l5 + 1112) & 0xFFFFFFFF));
if ((($l7 < 1))) { goto B274; }
namespace\f64(($l5 + 1112) & 0xFFFFFFFF);
B274:
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) <= namespace\__s32(4294967295)))) { goto B254; }
$l7 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((($l7 === 0))) { goto B111; }
$l8 = (namespace\__loadI64($l5 + 1176));
$t67 = namespace\__loadI64($l5 + 1168);
$l8 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t67;
$l6 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
if (((($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B110; }
namespace\f67(($l5 + 736) & 0xFFFFFFFF, ($l5 + 1160) & 0xFFFFFFFF, $l7, $l6);
namespace\__storeI64($l5 + 1104, (namespace\__loadI64($l5 + 752)));
namespace\__storeI64($l5 + 1096, (namespace\__loadI64($l5 + 744)));
namespace\__storeI64($l5 + 1088, (namespace\__loadI64($l5 + 736)));
if ((((namespace\__loadI64($l5 + 1176)) < 1))) { goto B298; }
namespace\f64(($l5 + 1160) & 0xFFFFFFFF);
B298:
$t74 = $l1;
if ($t74 === 0) { goto B306; } elseif ($t74 === 1) { goto B305; } else { goto B304; }
B306:
if ((($l4 < 16))) { goto B310; }
if ((((namespace\__loadI64($l5 + 1104)) < 1))) { goto B313; }
namespace\f64(($l5 + 1088) & 0xFFFFFFFF);
B313:
namespace\__storeI328($l0, 0);
goto B53;
B310:
F1055::run($l0, ($l5 + 1088) & 0xFFFFFFFF, $l2, $l3, ($l4 + 1) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l5 + 1104)) < 1))) { goto B53; }
namespace\f64(($l5 + 1088) & 0xFFFFFFFF);
goto B53;
B305:
if ((($l4 < 16))) { goto B329; }
if ((((namespace\__loadI64($l5 + 1104)) < 1))) { goto B332; }
namespace\f64(($l5 + 1088) & 0xFFFFFFFF);
B332:
namespace\__storeI328($l0, 0);
goto B53;
B329:
F1028::run(($l5 + 872) & 0xFFFFFFFF, ($l5 + 1088) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l5 + 1104)) < 1))) { goto B342; }
namespace\f64(($l5 + 1088) & 0xFFFFFFFF);
B342:
$l7 = (namespace\__loadI64($l5 + 888));
$l1 = (namespace\__loadI32($l5 + 872));
$l8 = (namespace\__loadI64($l5 + 880));
if ((($l8 === 2))) { goto B352; }
namespace\f325($l1, $l8, $l7);
namespace\__storeI328($l0, 0);
goto B53;
B352:
$l4 = ($l4 + 1) & 0xFFFFFFFF;
F2173::run(($l5 + 1320) & 0xFFFFFFFF, $l1, $l2, $l3, $l4);
if ((((namespace\__loadI328U($l5 + 1320)) === 1))) { goto B99; }
namespace\f325($l1, 2, $l7);
namespace\__storeI328($l0, 0);
goto B53;
B304:
namespace\f65(($l5 + 712) & 0xFFFFFFFF, ($l5 + 1088) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l5 + 728));
$l8 = (namespace\__loadI64($l5 + 720));
$l12 = (namespace\__loadI32($l5 + 716));
$l3 = (namespace\__loadI32($l5 + 712));
if ((((namespace\__loadI64($l5 + 1104)) < 1))) { goto B379; }
namespace\f64(($l5 + 1088) & 0xFFFFFFFF);
B379:
namespace\__storeI64($l5 + 1000, $l7);
namespace\__storeI64($l5 + 992, $l8);
namespace\__storeI32($l5 + 988, $l12);
namespace\__storeI32($l5 + 984, $l3);
if (((((namespace\f66(($l5 + 984) & 0xFFFFFFFF, 1231256)) & 1) === 0))) { goto B389; }
$l12 = (int)(($l7 < -6917529027641081856));
if ((namespace\__ltu64((($l12) ? (((($l7 >> 56) & 255)) & 31) : $l8), 5))) { goto B389; }
$l7 = (namespace\__loadI648U((($l12) ? ((($l5 + 984) & 0xFFFFFFFF) | 4) : (($l3 + 4) & 0xFFFFFFFF))));
if ((((32 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B389; }
if (((((((namespace\__shru64(4294981120, $l7)) & 0xFFFFFFFF)) & 1) === 0))) { goto B389; }
namespace\__fill($__bloodpdfEngineM, ($l5 + 1320) & 0xFFFFFFFF, 0, 72);
if ((($l4 > 15))) { goto B101; }
namespace\f65(($l5 + 592) & 0xFFFFFFFF, ($l5 + 984) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l5 + 608));
namespace\__storeI64($l5 + 1576, $l7);
$l8 = (namespace\__loadI64($l5 + 600));
namespace\__storeI64($l5 + 1568, $l8);
namespace\__storeI32($l5 + 1564, (namespace\__loadI32($l5 + 596)));
$l3 = (namespace\__loadI32($l5 + 592));
namespace\__storeI32($l5 + 1560, $l3);
if (((((namespace\f66(($l5 + 1560) & 0xFFFFFFFF, 1231256)) & 1) === 0))) { goto B418; }
$l12 = (int)(($l7 < -6917529027641081856));
$l8 = ($l12) ? (((($l7 >> 56) & 255)) & 31) : $l8;
if (((($l8 ^ \PHP_INT_MIN) < (5 ^ \PHP_INT_MIN)))) { goto B418; }
$l6 = (namespace\__loadI648U((($l12) ? ((($l5 + 1560) & 0xFFFFFFFF) | 4) : (($l3 + 4) & 0xFFFFFFFF))));
if ((((32 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B418; }
if (((((namespace\__shru64(4294981120, $l6)) & 0xFFFFFFFF)) & 1)) { goto B417; }
B418:
if ((($l7 < 1))) { goto B101; }
namespace\f64(($l5 + 1560) & 0xFFFFFFFF);
goto B101;
B417:
namespace\f67(($l5 + 568) & 0xFFFFFFFF, ($l5 + 1560) & 0xFFFFFFFF, 4, $l8);
$l7 = (namespace\__loadI64($l5 + 584));
namespace\__storeI64($l5 + 1456, $l7);
namespace\__storeI64($l5 + 1448, (namespace\__loadI64($l5 + 576)));
namespace\__storeI64($l5 + 1440, (namespace\__loadI64($l5 + 568)));
if ((((namespace\__loadI64($l5 + 1576)) < 1))) { goto B446; }
namespace\f64(($l5 + 1560) & 0xFFFFFFFF);
B446:
namespace\f65(($l5 + 544) & 0xFFFFFFFF, ($l5 + 1440) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l5 + 560));
namespace\__storeI64($l5 + 1552, $l8);
namespace\__storeI64($l5 + 1544, (namespace\__loadI64($l5 + 552)));
namespace\__storeI64($l5 + 1536, (namespace\__loadI64($l5 + 544)));
if ((($l7 < 1))) { goto B460; }
namespace\f64(($l5 + 1440) & 0xFFFFFFFF);
B460:
F1028::run(($l5 + 1512) & 0xFFFFFFFF, ($l5 + 1536) & 0xFFFFFFFF, 47);
if ((($l8 < 1))) { goto B466; }
namespace\f64(($l5 + 1536) & 0xFFFFFFFF);
B466:
$l13 = (namespace\__loadI32($l5 + 1512));
$l10 = (namespace\__loadI64($l5 + 1520));
if ((namespace\__ltu64(-3, ((\is_int($v64 = $l10 + -3) ? $v64 : namespace\__add64($l10, -3)))))) { goto B473; }
$t128 = namespace\__loadI64($l5 + 1528);
namespace\f325($l13, $l10, $t128);
goto B101;
B473:
namespace\f934(($l5 + 1416) & 0xFFFFFFFF, $l13);
$l11 = (namespace\__loadI64($l5 + 1432));
$l14 = (namespace\__loadI32($l5 + 1416));
$l6 = (namespace\__loadI64($l5 + 1424));
if ((((3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B487; }
namespace\f325($l14, $l6, $l11);
$t133 = namespace\__loadI64($l5 + 1528);
namespace\f325($l13, $l10, $t133);
goto B101;
B487:
$l3 = 0;
$l7 = (F2175::run($l14, $l2, 0, ($l4 + 1) & 0xFFFFFFFF));
if (((($l7 & 255) === 1))) { goto B103; }
namespace\f325($l14, $l6, $l11);
$t136 = namespace\__loadI64($l5 + 1528);
namespace\f325($l13, $l10, $t136);
goto B102;
B389:
if ((($l1 < 6))) { goto B507; }
if (((((F2176::run(($l5 + 984) & 0xFFFFFFFF)) & 1) === 0))) { goto B510; }
if ((((namespace\__loadI64($l5 + 1000)) < 1))) { goto B514; }
namespace\f64(($l5 + 984) & 0xFFFFFFFF);
B514:
namespace\__storeI328($l0, 0);
goto B53;
B510:
if ((($l1 !== 11))) { goto B507; }
F2177::run($l0, ($l5 + 984) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l5 + 1000)) < 1))) { goto B53; }
namespace\f64(($l5 + 984) & 0xFFFFFFFF);
goto B53;
B507:
F2178::run(($l5 + 848) & 0xFFFFFFFF, ($l5 + 984) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l5 + 1000)) < 1))) { goto B533; }
namespace\f64(($l5 + 984) & 0xFFFFFFFF);
B533:
$l8 = (namespace\__loadI64($l5 + 864));
$l2 = (namespace\__loadI32($l5 + 848));
$l7 = (namespace\__loadI64($l5 + 856));
if (((($l7 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B109; }
if ((((int)(($l1 > 5))) & ((int)(((4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))))) { goto B109; }
if ((($l1 <= 6))) { goto B549; }
$l15 = 1.0;
if ((($l7 !== 4))) { goto B553; }
F2179::run(($l5 + 616) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l5 + 616)) !== 1))) { goto B108; }
$t156 = namespace\__loadI64($l5 + 624);
$l15 = \unpack('e', \pack('q', $t156))[1];
B553:
F2180::run($l0, ($l1 + 4294967289) & 0xFFFFFFFF, $l2, ($l2 + 24) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF, $l15);
namespace\f325($l2, $l7, $l8);
goto B53;
B549:
$l4 = 255;
if (((($l7 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B568; }
F2179::run(($l5 + 696) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l5 + 696)) !== 1))) { goto B107; }
$t160 = namespace\__loadI64($l5 + 704);
$l4 = (F1679::run((\unpack('e', \pack('q', $t160))[1]) * (255.0)));
B568:
if ((($l1 > 3))) { goto B579; }
$l6 = (F2181::run($l2));
if (((($l6 & 255) !== 1))) { goto B582; }
$l10 = (F2181::run(($l2 + 24) & 0xFFFFFFFF));
if (((($l10 & 255) === 1))) { goto B587; }
namespace\f325($l2, $l7, $l8);
namespace\__storeI328($l0, 0);
goto B53;
B587:
$l11 = (F2181::run(($l2 + 48) & 0xFFFFFFFF));
namespace\f325($l2, $l7, $l8);
if (((($l11 & 255) !== 1))) { goto B104; }
namespace\__storeI328($l5 + 903, $l4);
namespace\__storeI328($l5 + 901, (((($l10 >> 8) & 72057594037927935)) & 0xFFFFFFFF));
namespace\__storeI328($l5 + 900, (((($l6 >> 8) & 72057594037927935)) & 0xFFFFFFFF));
namespace\__storeI648($l5 + 902, (($l11 >> 8) & 72057594037927935));
F2171::run($l9, ($l5 + 900) & 0xFFFFFFFF);
namespace\__storeI328($l0, 1);
goto B53;
B582:
namespace\f325($l2, $l7, $l8);
namespace\__storeI328($l0, 0);
goto B53;
B579:
F886::run(($l5 + 680) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI64($l5 + 680)) === 1))) { goto B105; }
namespace\f325($l2, $l7, $l8);
namespace\__storeI328($l0, 0);
goto B53;
B254:
$t171 = namespace\__loadI32($l5 + 1160);
$l7 = (namespace\__loadI64($l5 + 1176));
$l9 = (int)(($l7 < -6917529027641081856));
$l1 = ($l9) ? (($l5 + 1160) & 0xFFFFFFFF) : $t171;
$t173 = namespace\__loadI64($l5 + 1168);
$l7 = ($l9) ? (((($l7 >> 56) & 255)) & 31) : $t173;
if ((($l7 !== 11))) { goto B628; }
if (((namespace\f21($l1, 1051181, 11)))) { goto B627; }
$l7 = 1;
goto B626;
B628:
if ((!namespace\__ltu64(((\is_int($v64 = $l7 + -21) ? $v64 : namespace\__add64($l7, -21))), -18))) { goto B627; }
$l7 = 0;
goto B626;
B627:
$l7 = 0;
if ((((((((namespace\__loadI328U($l1)) & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25))) { goto B626; }
if (((namespace\f888(($l5 + 1160) & 0xFFFFFFFF, 1245032)) & 1)) { goto B626; }
$l7 = 0;
namespace\__storeI64($l5 + 1336, 0);
namespace\__storeI64($l5 + 1328, 1471);
namespace\__storeI32($l5 + 1320, 1077595);
namespace\__storeI32($l5 + 1324, 0);
$l1 = (namespace\f63(($l5 + 1320) & 0xFFFFFFFF, ($l5 + 1160) & 0xFFFFFFFF));
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < namespace\__s32(0)))) { goto B626; }
if ((($l1 >= 148))) { goto B106; }
$l1 = (($l1 * 3) & 0xFFFFFFFF);
$t185 = namespace\__loadI648U((($l1 + 1231378) & 0xFFFFFFFF));
$t186 = namespace\__loadI648U((($l1 + 1231377) & 0xFFFFFFFF));
$t187 = namespace\__loadI648U((($l1 + 1231376) & 0xFFFFFFFF));
$l7 = (((($t185 << (16 & 63)) | ($t186 << (8 & 63))) | $t187) << (8 & 63)) | 1095216660481;
B626:
if ((((namespace\__loadI64($l5 + 1176)) < 1))) { goto B668; }
namespace\f64(($l5 + 1160) & 0xFFFFFFFF);
B668:
if (((($l7 & 255) === 1))) { goto B675; }
$l1 = 0;
goto B674;
B675:
$l16 = namespace\__fdiv((namespace\__u64tof(((($l7 >> 32) & 4294967295)))), (255.0));
$l1 = ($l7 & 0xFFFFFFFF);
$l17 = namespace\__fdiv(((float)($l1 >> (24 & 31))), (255.0));
$l18 = namespace\__fdiv(((float)(($l1 >> (16 & 31)) & 255)), (255.0));
$l15 = namespace\__fdiv(((float)(($l1 >> (8 & 31)) & 255)), (255.0));
$l1 = 1;
B674:
namespace\__storeI328($l0 + 40, 1);
namespace\__storeF64($l0 + 32, $l16);
namespace\__storeF64($l0 + 24, $l17);
namespace\__storeF64($l0 + 16, $l18);
namespace\__storeF64($l0 + 8, $l15);
namespace\__storeI328($l0, $l1);
goto B53;
B115:
namespace\__storeI328($l0, 0);
goto B53;
B114:
namespace\f45(470176938, 87);
namespace\__trap();
B113:
namespace\f45(470176938, 90);
namespace\__trap();
B112:
namespace\f45(470176938, 93);
namespace\__trap();
B111:
namespace\f45(470176938, 180);
namespace\__trap();
B110:
namespace\f45(470176938, 183);
namespace\__trap();
B109:
namespace\f325($l2, $l7, $l8);
namespace\__storeI328($l0, 0);
goto B53;
B108:
namespace\f325($l2, 4, $l8);
namespace\__storeI328($l0, 0);
goto B53;
B107:
namespace\f325($l2, $l7, $l8);
namespace\__storeI328($l0, 0);
goto B53;
B106:
namespace\f48(559384866, 49);
namespace\__trap();
B105:
$l15 = (namespace\__loadF64($l5 + 688));
F889::run(($l5 + 960) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l5 + 960)) === 1))) { goto B732; }
namespace\f325($l2, $l7, $l8);
namespace\__storeI328($l0, 0);
goto B53;
B732:
$l18 = (namespace\__loadF64($l5 + 968));
F889::run(($l5 + 936) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF);
namespace\f325($l2, $l7, $l8);
if ((((namespace\__loadI328U($l5 + 936)) === 1))) { goto B744; }
namespace\__storeI328($l0, 0);
goto B53;
B744:
$l17 = namespace\__fdiv((namespace\__loadF64($l5 + 944)), (100.0));
$l18 = namespace\__fdiv($l18, (100.0));
if ((($l1 === 6))) { goto B755; }
F2002::run(($l5 + 656) & 0xFFFFFFFF, $l15, $l18, $l17);
$l15 = (namespace\__loadF64($l5 + 672));
$l18 = (namespace\__loadF64($l5 + 664));
$l17 = (namespace\__loadF64($l5 + 656));
goto B754;
B755:
F2004::run(($l5 + 632) & 0xFFFFFFFF, $l15, $l18, $l17);
$l15 = (namespace\__loadF64($l5 + 648));
$l18 = (namespace\__loadF64($l5 + 640));
$l17 = (namespace\__loadF64($l5 + 632));
B754:
$l1 = (F1679::run($l17 * (255.0)));
$l2 = (F1679::run($l18 * (255.0)));
namespace\__storeI328($l5 + 899, $l4);
namespace\__storeI328($l5 + 898, (F1679::run($l15 * (255.0))));
namespace\__storeI328($l5 + 897, $l2);
namespace\__storeI328($l5 + 896, $l1);
F2171::run($l9, ($l5 + 896) & 0xFFFFFFFF);
namespace\__storeI328($l0, 1);
goto B53;
B104:
namespace\__storeI328($l0, 0);
goto B53;
B103:
$l2 = (((($l7 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
namespace\__zero24($l5 + 1488);
$l4 = ($l14 + 24) & 0xFFFFFFFF;
$l7 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l7))) { goto B797; }
$l8 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l5 + 1408, $l8);
namespace\__storeI64($l5 + 1400, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l5 + 1392, (namespace\__loadI64($l4)));
if ((($l8 > 0))) { goto B810; }
if ((($l8 !== -5764607523034234880))) { goto B809; }
B810:
namespace\f73(($l5 + 1392) & 0xFFFFFFFF);
B809:
$l12 = (namespace\f74(($l5 + 1488) & 0xFFFFFFFF, 24, 545016983));
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l5 + 1408)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l5 + 1400)));
namespace\__storeI64($l12, (namespace\__loadI64($l5 + 1392)));
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B797:
namespace\f325($l14, $l6, $l11);
if ((($l10 === 2))) { goto B834; }
$t219 = namespace\__loadI64($l5 + 1528);
namespace\f325($l13, $l10, $t219);
$l4 = 0;
goto B833;
B834:
namespace\f65(($l5 + 520) & 0xFFFFFFFF, ($l13 + 24) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l5 + 536));
namespace\__storeI64($l5 + 1480, $l7);
$l8 = (namespace\__loadI64($l5 + 528));
namespace\__storeI64($l5 + 1472, $l8);
namespace\__storeI64($l5 + 1464, (namespace\__loadI64($l5 + 520)));
$t223 = namespace\__loadI64($l5 + 1528);
namespace\f325($l13, 2, $t223);
if (((((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l8) === 0))) { goto B832; }
namespace\__storeI64($l5 + 1207, (namespace\__loadI64($l5 + 1480)));
namespace\__storeI64($l5 + 1199, (namespace\__loadI64($l5 + 1472)));
namespace\__storeI64($l5 + 1191, (namespace\__loadI64($l5 + 1464)));
$l4 = 1;
B833:
namespace\__storeI64($l5 + 1276, (namespace\__loadI64($l5 + 1504)));
namespace\__storeI64($l5 + 1268, (namespace\__loadI64($l5 + 1496)));
namespace\__storeI64($l5 + 1260, (namespace\__loadI64($l5 + 1488)));
namespace\__storeI64($l5 + 1288, (namespace\__loadI64($l5 + 1184)));
namespace\__storeI64($l5 + 1296, (namespace\__loadI64($l5 + 1192)));
namespace\__storeI64($l5 + 1304, (namespace\__loadI64($l5 + 1200)));
namespace\__storeI64($l5 + 1311, (namespace\__loadI64($l5 + 1207)));
$l3 = 1;
goto B100;
B832:
if ((($l7 < 1))) { goto B880; }
namespace\f64(($l5 + 1464) & 0xFFFFFFFF);
B880:
$t236 = namespace\__loadI32($l5 + 1488);
$t237 = namespace\__loadI64($l5 + 1496);
$t238 = namespace\__loadI64($l5 + 1504);
namespace\f325($t236, $t237, $t238);
B102:
goto B100;
B101:
$l3 = 0;
B100:
namespace\__storeI32($l5 + 1328, $l2);
namespace\__storeI328($l5 + 1320, $l3);
namespace\__storeI64($l5 + 1332, (namespace\__loadI64($l5 + 1256)));
namespace\__storeI64($l5 + 1340, (namespace\__loadI64($l5 + 1264)));
namespace\__storeI64($l5 + 1348, (namespace\__loadI64($l5 + 1272)));
namespace\__storeI32($l5 + 1356, (namespace\__loadI32($l5 + 1280)));
namespace\__storeI328($l5 + 1360, $l4);
namespace\__storeI64($l5 + 1384, (namespace\__loadI64($l5 + 1311)));
namespace\__storeI64($l5 + 1377, (namespace\__loadI64($l5 + 1304)));
namespace\__storeI64($l5 + 1369, (namespace\__loadI64($l5 + 1296)));
namespace\__storeI64($l5 + 1361, (namespace\__loadI64($l5 + 1288)));
namespace\__copy($__bloodpdfEngineM, ($l5 + 1184) & 0xFFFFFFFF, ($l5 + 1320) & 0xFFFFFFFF, 72);
F2182::run(($l5 + 1184) & 0xFFFFFFFF, ($l5 + 1320) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l5 + 1184)) === 0))) { goto B923; }
$l2 = ($l5 + 1360) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l2 + 8));
namespace\__storeI64($l2 + 8, 0);
$l6 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 16, 0);
$l10 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 24, 0);
$l11 = (namespace\__loadI64($l2));
namespace\__storeI64($l2, 0);
$l2 = (namespace\__loadI32($l5 + 1336));
namespace\__storeI64($l5 + 1336, 0);
$l7 = (namespace\__loadI64($l5 + 1344));
namespace\__storeI64($l5 + 1344, 0);
$l19 = (namespace\__loadI64($l5 + 1352));
namespace\__storeI64($l5 + 1352, 0);
namespace\__storeI64($l5 + 1288, $l11);
namespace\__storeI64($l5 + 1296, $l8);
namespace\__storeI64($l5 + 1304, $l6);
namespace\__storeI64($l5 + 1312, $l10);
$t256 = namespace\__loadI328U($l5 + 1331);
$l15 = namespace\__fdiv(((float)$t256), (255.0));
$t257 = namespace\__loadI328U($l5 + 1328);
$l16 = (float)$t257;
$l20 = namespace\__fdiv($l16, (255.0));
$l21 = (F1661::run($l20));
$t259 = namespace\__loadI328U($l5 + 1329);
$l17 = (float)$t259;
$l22 = namespace\__fdiv($l17, (255.0));
$l23 = (F1661::run($l22));
$t261 = namespace\__loadI328U($l5 + 1330);
$l18 = (float)$t261;
$l24 = namespace\__fdiv($l18, (255.0));
$l25 = (F1661::run($l24));
$l4 = (($l1 < 4)) ? 0 : ((($l1 < 6)) ? 1 : (($l1 + 4294967292) & 0xFFFFFFFF));
$l1 = $l4 & 255;
if ((($l1 !== 7))) { goto B970; }
if ((($l7 === 4))) { goto B975; }
if ((((namespace\__loadI328U($l5 + 1288)) !== 1))) { goto B978; }
F1030::run(($l5 + 1288) & 0xFFFFFFFF);
B978:
namespace\f325($l2, $l7, $l19);
namespace\__storeI328($l0, 0);
goto B915;
B975:
namespace\__store24($l5 + 1488, 0, 78, 1087598);
$l1 = (namespace\f63(($l5 + 1488) & 0xFFFFFFFF, $l2));
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) > namespace\__s32(4294967295)))) { goto B992; }
if ((((namespace\__loadI328U($l5 + 1288)) !== 1))) { goto B997; }
F1030::run(($l5 + 1288) & 0xFFFFFFFF);
B997:
namespace\f325($l2, 4, $l19);
namespace\__storeI328($l0, 0);
goto B915;
B992:
F2008::run(($l5 + 216) & 0xFFFFFFFF, $l21, $l23, $l25);
$l9 = 1049815;
$l4 = 1050092;
$l3 = 1050355;
$l18 = (namespace\__loadF64($l5 + 232));
$l17 = (namespace\__loadF64($l5 + 224));
$l16 = (namespace\__loadF64($l5 + 216));
$t274 = $l1;
if ($t274 === 0) { goto B917; } elseif ($t274 === 1) { goto B1022; } elseif ($t274 === 2) { goto B1021; } elseif ($t274 === 3) { goto B1020; } elseif ($t274 === 4) { goto B1019; } elseif ($t274 === 5) { goto B1018; } elseif ($t274 === 6) { goto B916; } elseif ($t274 === 7) { goto B916; } else { goto B1017; }
B1022:
$l20 = $l21;
$l22 = $l23;
$l24 = $l25;
goto B917;
B1021:
$l20 = (F1666::run((($l16 * (2.493496911941425)) + ($l17 * (-0.9313836179191239))) + ($l18 * (-0.40271078445071684))));
$l22 = (F1666::run(($l18 * (0.023624685841943577)) + (($l17 * (1.7626640603183463)) + ($l16 * (-0.8294889695615747)))));
$l24 = (F1666::run(($l18 * (0.9568845240076872)) + (($l16 * (0.03584583024378447)) + ($l17 * (-0.07617238926804182)))));
goto B917;
B1020:
$l23 = ($l16 * (0.013444280632031142)) + ($l17 * (-0.11836239223101838));
$l25 = $l18 * (1.0151749943912054);
$l21 = ($l18 * (0.04155505740717561)) + (($l17 * (1.8759675015077206)) + ($l16 * (-0.9692436362808798)));
$l18 = (($l16 * (2.0415879038107465)) + ($l17 * (-0.5650069742788596))) + ($l18 * (-0.34473135077832956));
if (((((int)(($l18 < (0.0)))) === 0))) { goto B919; }
$t279 = F1662::run(-$l18, 0.4547069271758437);
$l20 = -$t279;
goto B918;
B1019:
F2010::run(($l5 + 192) & 0xFFFFFFFF, $l16, $l17, $l18);
$l17 = (namespace\__loadF64($l5 + 192));
$l16 = (namespace\__loadF64($l5 + 200));
$l18 = (namespace\__loadF64($l5 + 208));
$l20 = (F2183::run((($l17 * (1.3457989731028281)) + ($l16 * (-0.25558010007997534))) + ($l18 * (-0.05110628506753401))));
$l22 = (F2183::run(($l18 * (0.02053603239147973)) + (($l16 * (1.5082327413132781)) + ($l17 * (-0.5446224939028347)))));
$l24 = (F2183::run($l18 * (1.2119675456389454)));
goto B917;
B1018:
$l20 = (F2184::run((($l16 * (1.7166511879712674)) + ($l17 * (-0.35567078377639233))) + ($l18 * (-0.25336628137365974))));
$l22 = (F2184::run(($l18 * (0.01576854581391113)) + (($l17 * (1.6164812366349395)) + ($l16 * (-0.6666843518324892)))));
$l24 = (F2184::run(($l18 * (0.9421031212354738)) + (($l16 * (0.017639857445310783)) + ($l17 * (-0.042770613257808524)))));
goto B917;
B1017:
F2010::run(($l5 + 168) & 0xFFFFFFFF, $l16, $l17, $l18);
$l18 = (namespace\__loadF64($l5 + 184));
$l17 = (namespace\__loadF64($l5 + 176));
$l16 = (namespace\__loadF64($l5 + 168));
goto B916;
B970:
if ((($l1 > 6))) { goto B1082; }
if ((($l7 === 3))) { goto B1081; }
B1082:
if ((((namespace\__loadI328U($l5 + 1288)) !== 1))) { goto B1088; }
F1030::run(($l5 + 1288) & 0xFFFFFFFF);
B1088:
namespace\f325($l2, $l7, $l19);
namespace\__storeI328($l0, 0);
goto B915;
B1081:
$l3 = 1054262;
$l13 = 1060598;
$l12 = 1057273;
$l1 = $l4 & 255;
$t296 = $l1;
if ($t296 === 0) { goto B920; } elseif ($t296 === 1) { goto B1103; } elseif ($t296 === 2) { goto B1102; } elseif ($t296 === 3) { goto B1104; } elseif ($t296 === 4) { goto B1104; } else { goto B1101; }
B1104:
F1663::run(($l5 + 496) & 0xFFFFFFFF, $l21, $l23, $l25);
$l3 = 1056046;
$l18 = (namespace\__loadF64($l5 + 512));
$l17 = (namespace\__loadF64($l5 + 504));
$l16 = (namespace\__loadF64($l5 + 496));
if ((($l1 !== 3))) { goto B1117; }
$l12 = 1060832;
goto B920;
B1117:
$l21 = (F910::run($l17, $l18));
$l13 = 1056986;
$l12 = 1060558;
$l18 = (F22::run(namespace\__fdiv(((F1678::run($l18, $l17)) * (180.0)), (3.141592653589793)), 360.0));
if (((((int)(($l18 < (0.0)))) === 0))) { goto B921; }
$l18 = $l18 + (360.0);
if ((($l18 != (360.0)))) { goto B921; }
$l18 = 0.0;
goto B921;
B1103:
F2000::run(($l5 + 448) & 0xFFFFFFFF, $l20, $l22, $l24);
$l18 = (namespace\__loadF64($l5 + 464)) * (100.0);
$l17 = (namespace\__loadF64($l5 + 456)) * (100.0);
$l3 = 1056986;
$l13 = 1056046;
$l12 = 1053457;
$l16 = (namespace\__loadF64($l5 + 448));
goto B920;
B1102:
F2003::run(($l5 + 472) & 0xFFFFFFFF, $l20, $l22, $l24);
$l18 = (namespace\__loadF64($l5 + 488)) * (100.0);
$l17 = (namespace\__loadF64($l5 + 480)) * (100.0);
$l3 = 1056986;
$l12 = 1050481;
$l16 = (namespace\__loadF64($l5 + 472));
goto B920;
B1101:
F2005::run(($l5 + 424) & 0xFFFFFFFF, $l21, $l23, $l25);
$l3 = 1056046;
$l18 = (namespace\__loadF64($l5 + 440));
$l21 = (namespace\__loadF64($l5 + 432));
$l16 = (namespace\__loadF64($l5 + 424));
if ((($l1 !== 5))) { goto B922; }
$l12 = 1060832;
$l17 = $l21;
goto B920;
B923:
namespace\__storeI328($l0, 0);
if ((((namespace\__loadI328U($l5 + 1320)) !== 1))) { goto B915; }
F2185::run(($l5 + 1320) & 0xFFFFFFFF);
goto B915;
B922:
$l17 = (F910::run($l21, $l18));
$l13 = 1056986;
$l12 = 1060558;
$l18 = (F22::run(namespace\__fdiv(((F1678::run($l18, $l21)) * (180.0)), (3.141592653589793)), 360.0));
if (((((int)(($l18 < (0.0)))) === 0))) { goto B920; }
$l18 = $l18 + (360.0);
if ((($l18 != (360.0)))) { goto B920; }
$l18 = 0.0;
goto B920;
B921:
$l17 = $l21;
B920:
namespace\f75(($l5 + 408) & 0xFFFFFFFF, 0, 3, 0, 24, 297781247);
$l7 = (namespace\__loadI64($l5 + 416));
$l1 = (namespace\__loadI32($l5 + 408));
namespace\__store24($l1, 0, 1, $l3);
namespace\__storeI64((($l1 + 88) & 0xFFFFFFFF), 0);
namespace\__storeI64((($l1 + 80) & 0xFFFFFFFF), 5);
namespace\__storeI32((($l1 + 76) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l1 + 72) & 0xFFFFFFFF), 1060765);
namespace\__storeI64((($l1 + 64) & 0xFFFFFFFF), 0);
namespace\__storeI64((($l1 + 56) & 0xFFFFFFFF), 1);
namespace\__storeI32((($l1 + 52) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l1 + 48) & 0xFFFFFFFF), $l13);
namespace\__storeI64((($l1 + 40) & 0xFFFFFFFF), 0);
namespace\__storeI64((($l1 + 32) & 0xFFFFFFFF), 1);
namespace\__storeI32((($l1 + 28) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l1 + 24) & 0xFFFFFFFF), $l12);
namespace\f75(($l5 + 392) & 0xFFFFFFFF, 0, 3, 0, 8, 297781247);
$l8 = (namespace\__loadI64($l5 + 392));
$l3 = ($l8 & 0xFFFFFFFF);
namespace\__storeF64($l3, $l16);
namespace\__storeF64((($l3 + 24) & 0xFFFFFFFF), $l15);
namespace\__storeF64((($l3 + 16) & 0xFFFFFFFF), $l18);
namespace\__storeF64((($l3 + 8) & 0xFFFFFFFF), $l17);
F2186::run(($l5 + 368) & 0xFFFFFFFF, $l2, $l1, $l3);
namespace\__storeI64($l5 + 1272, (namespace\__loadI64($l5 + 384)));
namespace\__storeI64($l5 + 1264, (namespace\__loadI64($l5 + 376)));
namespace\__storeI64($l5 + 1256, (namespace\__loadI64($l5 + 368)));
F2186::run(($l5 + 344) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, $l1, $l3);
namespace\__storeI64($l5 + 1576, (namespace\__loadI64($l5 + 360)));
namespace\__storeI64($l5 + 1568, (namespace\__loadI64($l5 + 352)));
namespace\__storeI64($l5 + 1560, (namespace\__loadI64($l5 + 344)));
F2186::run(($l5 + 320) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
namespace\__storeI64($l5 + 1552, (namespace\__loadI64($l5 + 336)));
namespace\__storeI64($l5 + 1544, (namespace\__loadI64($l5 + 328)));
namespace\__storeI64($l5 + 1536, (namespace\__loadI64($l5 + 320)));
namespace\f325($l2, 3, $l19);
F2187::run(($l5 + 304) & 0xFFFFFFFF, ($l5 + 1288) & 0xFFFFFFFF, $l15, $l1, $l3);
$l10 = (namespace\__loadI64($l5 + 312));
$l6 = (namespace\__loadI64($l5 + 304));
namespace\f85($l8 & 4294967295);
namespace\f325($l1, 4, $l7);
if ((((namespace\__loadI328U($l5 + 1288)) !== 1))) { goto B1257; }
F1030::run(($l5 + 1288) & 0xFFFFFFFF);
B1257:
if ((($l6 !== 1))) { goto B1264; }
$l15 = \unpack('e', \pack('q', $l10))[1];
$l1 = $l4 & 255;
if ((($l1 <= 2))) { goto B1268; }
F2180::run($l0, ($l4 + 4294967293) & 0xFFFFFFFF, ($l5 + 1256) & 0xFFFFFFFF, ($l5 + 1560) & 0xFFFFFFFF, ($l5 + 1536) & 0xFFFFFFFF, $l15);
if ((((namespace\__loadI64($l5 + 1552)) < 1))) { goto B1273; }
namespace\f64(($l5 + 1536) & 0xFFFFFFFF);
B1273:
if ((((namespace\__loadI64($l5 + 1576)) < 1))) { goto B1279; }
namespace\f64(($l5 + 1560) & 0xFFFFFFFF);
B1279:
if ((((namespace\__loadI64($l5 + 1272)) < 1))) { goto B915; }
namespace\f64(($l5 + 1256) & 0xFFFFFFFF);
goto B915;
B1268:
$l2 = (F1679::run($l15 * (255.0)));
if (($l1)) { goto B1293; }
$l7 = (F2181::run(($l5 + 1256) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l5 + 1272)) < 1))) { goto B1298; }
namespace\f64(($l5 + 1256) & 0xFFFFFFFF);
B1298:
if (((($l7 & 255) !== 1))) { goto B1304; }
$l8 = (F2181::run(($l5 + 1560) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l5 + 1576)) < 1))) { goto B1309; }
namespace\f64(($l5 + 1560) & 0xFFFFFFFF);
B1309:
if (((($l8 & 255) !== 1))) { goto B1315; }
$l6 = (F2181::run(($l5 + 1536) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l5 + 1552)) < 1))) { goto B1320; }
namespace\f64(($l5 + 1536) & 0xFFFFFFFF);
B1320:
if (((($l6 & 255) !== 1))) { goto B1326; }
namespace\__storeI328($l5 + 1515, $l2);
namespace\__storeI328($l5 + 1513, (((($l8 >> 8) & 72057594037927935)) & 0xFFFFFFFF));
namespace\__storeI328($l5 + 1512, (((($l7 >> 8) & 72057594037927935)) & 0xFFFFFFFF));
namespace\__storeI648($l5 + 1514, (($l6 >> 8) & 72057594037927935));
F2171::run($l9, ($l5 + 1512) & 0xFFFFFFFF);
namespace\__storeI328($l0, 1);
goto B915;
B1326:
namespace\__storeI328($l0, 0);
goto B915;
B1315:
if ((((namespace\__loadI64($l5 + 1552)) < 1))) { goto B1340; }
namespace\f64(($l5 + 1536) & 0xFFFFFFFF);
B1340:
namespace\__storeI328($l0, 0);
goto B915;
B1304:
if ((((namespace\__loadI64($l5 + 1552)) < 1))) { goto B1349; }
namespace\f64(($l5 + 1536) & 0xFFFFFFFF);
B1349:
if ((((namespace\__loadI64($l5 + 1576)) < 1))) { goto B1355; }
namespace\f64(($l5 + 1560) & 0xFFFFFFFF);
B1355:
namespace\__storeI328($l0, 0);
goto B915;
B1293:
F886::run(($l5 + 288) & 0xFFFFFFFF, ($l5 + 1256) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l5 + 296));
$l7 = (namespace\__loadI64($l5 + 288));
if ((((namespace\__loadI64($l5 + 1272)) < 1))) { goto B1369; }
namespace\f64(($l5 + 1256) & 0xFFFFFFFF);
B1369:
if ((($l7 !== 1))) { goto B1375; }
F889::run(($l5 + 1512) & 0xFFFFFFFF, ($l5 + 1560) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l5 + 1576)) < 1))) { goto B1379; }
namespace\f64(($l5 + 1560) & 0xFFFFFFFF);
B1379:
if ((((namespace\__loadI328U($l5 + 1512)) !== 1))) { goto B1385; }
$l15 = (namespace\__loadF64($l5 + 1520));
F889::run(($l5 + 1512) & 0xFFFFFFFF, ($l5 + 1536) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l5 + 1552)) < 1))) { goto B1392; }
namespace\f64(($l5 + 1536) & 0xFFFFFFFF);
B1392:
if ((((namespace\__loadI328U($l5 + 1512)) !== 1))) { goto B1398; }
$l18 = \unpack('e', \pack('q', $l8))[1];
$l17 = namespace\__fdiv((namespace\__loadF64($l5 + 1520)), (100.0));
$l15 = namespace\__fdiv($l15, (100.0));
if (((($l4 & 255) === 1))) { goto B1406; }
F2004::run(($l5 + 264) & 0xFFFFFFFF, $l18, $l15, $l17);
$l15 = (namespace\__loadF64($l5 + 280));
$l18 = (namespace\__loadF64($l5 + 272));
$l17 = (namespace\__loadF64($l5 + 264));
goto B1263;
B1406:
F2002::run(($l5 + 240) & 0xFFFFFFFF, $l18, $l15, $l17);
$l15 = (namespace\__loadF64($l5 + 256));
$l18 = (namespace\__loadF64($l5 + 248));
$l17 = (namespace\__loadF64($l5 + 240));
goto B1263;
B1398:
namespace\__storeI328($l0, 0);
goto B915;
B1385:
if ((((namespace\__loadI64($l5 + 1552)) < 1))) { goto B1430; }
namespace\f64(($l5 + 1536) & 0xFFFFFFFF);
B1430:
namespace\__storeI328($l0, 0);
goto B915;
B1375:
if ((((namespace\__loadI64($l5 + 1552)) < 1))) { goto B1439; }
namespace\f64(($l5 + 1536) & 0xFFFFFFFF);
B1439:
if ((((namespace\__loadI64($l5 + 1576)) < 1))) { goto B1445; }
namespace\f64(($l5 + 1560) & 0xFFFFFFFF);
B1445:
namespace\__storeI328($l0, 0);
goto B915;
B1264:
if ((((namespace\__loadI64($l5 + 1552)) < 1))) { goto B1454; }
namespace\f64(($l5 + 1536) & 0xFFFFFFFF);
B1454:
if ((((namespace\__loadI64($l5 + 1576)) < 1))) { goto B1460; }
namespace\f64(($l5 + 1560) & 0xFFFFFFFF);
B1460:
if ((((namespace\__loadI64($l5 + 1272)) < 1))) { goto B1466; }
namespace\f64(($l5 + 1256) & 0xFFFFFFFF);
B1466:
namespace\__storeI328($l0, 0);
goto B915;
B1263:
$l1 = (F1679::run($l17 * (255.0)));
$l4 = (F1679::run($l18 * (255.0)));
namespace\__storeI328($l5 + 1515, $l2);
namespace\__storeI328($l5 + 1514, (F1679::run($l15 * (255.0))));
namespace\__storeI328($l5 + 1513, $l4);
namespace\__storeI328($l5 + 1512, $l1);
F2171::run($l9, ($l5 + 1512) & 0xFFFFFFFF);
namespace\__storeI328($l0, 1);
goto B915;
B919:
$l20 = (F1662::run($l18, 0.4547069271758437));
B918:
$l18 = $l25 + $l23;
if (((((int)(($l21 < (0.0)))) === 0))) { goto B1493; }
$t406 = F1662::run(-$l21, 0.4547069271758437);
$l22 = -$t406;
goto B1492;
B1493:
$l22 = (F1662::run($l21, 0.4547069271758437));
B1492:
if (((((int)(($l18 < (0.0)))) === 0))) { goto B1503; }
$t409 = F1662::run(-$l18, 0.4547069271758437);
$l24 = -$t409;
goto B917;
B1503:
$l24 = (F1662::run($l18, 0.4547069271758437));
B917:
$l9 = 1060598;
$l4 = 1057273;
$l3 = 1054262;
$l18 = $l24;
$l17 = $l22;
$l16 = $l20;
B916:
namespace\f75(($l5 + 152) & 0xFFFFFFFF, 0, 3, 0, 24, 297781247);
$l7 = (namespace\__loadI64($l5 + 160));
$l1 = (namespace\__loadI32($l5 + 152));
namespace\__store24($l1, 0, 1, $l3);
namespace\__storeI64((($l1 + 88) & 0xFFFFFFFF), 0);
namespace\__storeI64((($l1 + 80) & 0xFFFFFFFF), 5);
namespace\__storeI32((($l1 + 76) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l1 + 72) & 0xFFFFFFFF), 1060765);
namespace\__storeI64((($l1 + 64) & 0xFFFFFFFF), 0);
namespace\__storeI64((($l1 + 56) & 0xFFFFFFFF), 1);
namespace\__storeI32((($l1 + 52) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l1 + 48) & 0xFFFFFFFF), $l9);
namespace\__storeI64((($l1 + 40) & 0xFFFFFFFF), 0);
namespace\__storeI64((($l1 + 32) & 0xFFFFFFFF), 1);
namespace\__storeI32((($l1 + 28) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l1 + 24) & 0xFFFFFFFF), $l4);
namespace\f75(($l5 + 136) & 0xFFFFFFFF, 0, 3, 0, 8, 297781247);
$l8 = (namespace\__loadI64($l5 + 136));
$l9 = ($l8 & 0xFFFFFFFF);
namespace\__storeF64($l9, $l16);
namespace\__storeF64((($l9 + 24) & 0xFFFFFFFF), $l15);
namespace\__storeF64((($l9 + 16) & 0xFFFFFFFF), $l18);
namespace\__storeF64((($l9 + 8) & 0xFFFFFFFF), $l17);
F2186::run(($l5 + 112) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, $l1, $l9);
$l6 = (namespace\__loadI64($l5 + 128));
namespace\__storeI64($l5 + 1272, $l6);
namespace\__storeI64($l5 + 1264, (namespace\__loadI64($l5 + 120)));
namespace\__storeI64($l5 + 1256, (namespace\__loadI64($l5 + 112)));
F2186::run(($l5 + 88) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF, $l1, $l9);
$l10 = (namespace\__loadI64($l5 + 104));
namespace\__storeI64($l5 + 1576, $l10);
namespace\__storeI64($l5 + 1568, (namespace\__loadI64($l5 + 96)));
namespace\__storeI64($l5 + 1560, (namespace\__loadI64($l5 + 88)));
F2186::run(($l5 + 64) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF, $l1, $l9);
$l11 = (namespace\__loadI64($l5 + 80));
namespace\__storeI64($l5 + 1552, $l11);
namespace\__storeI64($l5 + 1544, (namespace\__loadI64($l5 + 72)));
namespace\__storeI64($l5 + 1536, (namespace\__loadI64($l5 + 64)));
F2187::run(($l5 + 48) & 0xFFFFFFFF, ($l5 + 1288) & 0xFFFFFFFF, $l15, $l1, $l9);
$l26 = (namespace\__loadI64($l5 + 56));
$l27 = (namespace\__loadI64($l5 + 48));
namespace\f85($l8 & 4294967295);
namespace\f325($l1, 4, $l7);
if ((((namespace\__loadI328U($l5 + 1288)) !== 1))) { goto B1580; }
F1030::run(($l5 + 1288) & 0xFFFFFFFF);
B1580:
if ((($l27 !== 1))) { goto B1586; }
namespace\__storeI64($l5 + 1516, 0);
namespace\__storeI32($l5 + 1512, 1098060);
namespace\__storeI64($l5 + 1524, 0);
namespace\__storeI32($l5 + 1532, 0);
namespace\f192($l2, ($l5 + 1512) & 0xFFFFFFFF);
namespace\f325($l2, 4, $l19);
namespace\f187(($l5 + 1512) & 0xFFFFFFFF, 1094620, 1, 297781247);
namespace\f192(($l5 + 1256) & 0xFFFFFFFF, ($l5 + 1512) & 0xFFFFFFFF);
if ((($l6 < 1))) { goto B1597; }
namespace\f64(($l5 + 1256) & 0xFFFFFFFF);
B1597:
namespace\f187(($l5 + 1512) & 0xFFFFFFFF, 1094620, 1, 297781247);
namespace\f192(($l5 + 1560) & 0xFFFFFFFF, ($l5 + 1512) & 0xFFFFFFFF);
if ((($l10 < 1))) { goto B1604; }
namespace\f64(($l5 + 1560) & 0xFFFFFFFF);
B1604:
$l15 = \unpack('e', \pack('q', $l26))[1];
namespace\f187(($l5 + 1512) & 0xFFFFFFFF, 1094620, 1, 297781247);
namespace\f192(($l5 + 1536) & 0xFFFFFFFF, ($l5 + 1512) & 0xFFFFFFFF);
if ((($l11 < 1))) { goto B1612; }
namespace\f64(($l5 + 1536) & 0xFFFFFFFF);
B1612:
namespace\f187(($l5 + 1512) & 0xFFFFFFFF, 1094609, 3, 297781247);
F2148::run(($l5 + 24) & 0xFFFFFFFF, $l15);
$l7 = (namespace\__loadI64($l5 + 40));
namespace\__storeI64($l5 + 1480, $l7);
namespace\__storeI64($l5 + 1472, (namespace\__loadI64($l5 + 32)));
namespace\__storeI64($l5 + 1464, (namespace\__loadI64($l5 + 24)));
namespace\f192(($l5 + 1464) & 0xFFFFFFFF, ($l5 + 1512) & 0xFFFFFFFF);
if ((($l7 < 1))) { goto B1627; }
namespace\f64(($l5 + 1464) & 0xFFFFFFFF);
B1627:
F2177::run($l0, ($l5 + 1512) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l5 + 1528)) < 1))) { goto B915; }
namespace\f64(($l5 + 1512) & 0xFFFFFFFF);
goto B915;
B1586:
if ((($l11 < 1))) { goto B1639; }
namespace\f64(($l5 + 1536) & 0xFFFFFFFF);
B1639:
if ((($l10 < 1))) { goto B1644; }
namespace\f64(($l5 + 1560) & 0xFFFFFFFF);
B1644:
if ((($l6 < 1))) { goto B1649; }
namespace\f64(($l5 + 1256) & 0xFFFFFFFF);
B1649:
namespace\f325($l2, 4, $l19);
namespace\__storeI328($l0, 0);
B915:
if ((((namespace\__loadI64($l5 + 1000)) < 1))) { goto B53; }
namespace\f64(($l5 + 984) & 0xFFFFFFFF);
goto B53;
B99:
$l12 = ($l5 + 1328) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l5 + 1048) & 0xFFFFFFFF, $l12, 40);
F2173::run(($l5 + 1320) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l2, $l3, $l4);
namespace\f325($l1, 2, $l7);
if ((((namespace\__loadI328U($l5 + 1320)) !== 1))) { goto B1667; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 1008) & 0xFFFFFFFF, $l12, 40);
namespace\__storeI328($l0, 1);
namespace\__copy($__bloodpdfEngineM, $l9, ($l3 & 1) ? (($l5 + 1008) & 0xFFFFFFFF) : (($l5 + 1048) & 0xFFFFFFFF), 40);
goto B53;
B1667:
namespace\__storeI328($l0, 0);
goto B53;
B98:
$l10 = (F2174::run(($l5 + 1136) & 0xFFFFFFFF, 2));
if (((($l10 & 255) === 1))) { goto B1679; }
if ((($l7 < 1))) { goto B1684; }
namespace\f64(($l5 + 1136) & 0xFFFFFFFF);
B1684:
namespace\__storeI328($l0, 0);
goto B53;
B1679:
$l11 = (F2174::run(($l5 + 1136) & 0xFFFFFFFF, 4));
if (((($l11 & 255) !== 1))) { goto B1696; }
if ((($l8 === 8))) { goto B1694; }
goto B1695;
B1696:
if ((($l7 < 1))) { goto B1705; }
namespace\f64(($l5 + 1136) & 0xFFFFFFFF);
B1705:
namespace\__storeI328($l0, 0);
goto B53;
B1695:
$l1 = 255;
if ((($l7 < 1))) { goto B1693; }
namespace\f64(($l5 + 1136) & 0xFFFFFFFF);
goto B1693;
B1694:
$l8 = (F2174::run(($l5 + 1136) & 0xFFFFFFFF, 6));
if ((($l7 < 1))) { goto B1721; }
namespace\f64(($l5 + 1136) & 0xFFFFFFFF);
B1721:
if (((($l8 & 255) !== 1))) { goto B1692; }
$l1 = (((($l8 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
B1693:
namespace\__storeI328($l5 + 907, $l1);
namespace\__storeI328($l5 + 906, (((($l11 >> 8) & 72057594037927935)) & 0xFFFFFFFF));
namespace\__storeI328($l5 + 905, (((($l10 >> 8) & 72057594037927935)) & 0xFFFFFFFF));
namespace\__storeI328($l5 + 904, (((($l6 >> 8) & 72057594037927935)) & 0xFFFFFFFF));
F2171::run($l9, ($l5 + 904) & 0xFFFFFFFF);
namespace\__storeI328($l0, 1);
goto B53;
B1692:
namespace\__storeI328($l0, 0);
goto B53;
B97:
namespace\f64(($l5 + 1136) & 0xFFFFFFFF);
B96:
namespace\__storeI328($l0, 0);
B53:
$__bloodpdfEngineG0 = ($l5 + 1584) & 0xFFFFFFFF;
}
}
