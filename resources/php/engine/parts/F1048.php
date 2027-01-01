<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1048 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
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
$l74 = 0.0;
$l75 = 0.0;
$l76 = 0.0;
$l77 = 0.0;
$l78 = 0.0;
$l79 = 0.0;
$l80 = 0.0;
$l81 = 0.0;
$l82 = 0.0;
$l83 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 10816) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
namespace\__fill($__bloodpdfEngineM, ($l7 + 4512) & 0xFFFFFFFF, 0, 48);
namespace\__zero24($l7 + 4136);
namespace\__storeI64($l7 + 4128, 0);
namespace\__storeI64($l7 + 3968, 0);
namespace\__storeI64($l7 + 3976, 0);
namespace\__storeI64($l7 + 3984, 0);
namespace\__storeI64($l7 + 3992, 0);
namespace\__storeI64($l7 + 3592, 0);
namespace\__storeI64($l7 + 3600, 0);
namespace\__storeI64($l7 + 3608, 0);
namespace\__storeI64($l7 + 3616, 0);
$t0 = namespace\__loadI32($l2);
$l8 = (namespace\__loadI64($l2 + 16));
$l9 = (int)(($l8 < -6917529027641081856));
$l10 = ($l9) ? $l2 : $t0;
$t2 = namespace\__loadI64($l2 + 8);
$l8 = ($l9) ? (((($l8 >> 56) & 255)) & 31) : $t2;
$l11 = (\is_int($v64 = $l8 + -20) ? $v64 : namespace\__add64($l8, -20));
if ((!((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B116; }
if ((($l8 === 28))) { goto B125; }
if ((($l8 === 9))) { goto B123; }
if ((($l8 === 14))) { goto B124; }
if ((($l8 !== 3))) { goto B106; }
if (((namespace\f21($l10, 1055928, 3)))) { goto B106; }
$l9 = 0;
$l8 = (namespace\__loadI64($l4 + 16));
$t11 = namespace\__loadI64($l4 + 8);
$l11 = namespace\__add64(((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t11), -5);
if ((((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B99; }
$t13 = ($l11 & 0xFFFFFFFF);
if ($t13 === 0) { goto B145; } elseif ($t13 === 1) { goto B99; } elseif ($t13 === 2) { goto B146; } else { goto B145; }
B146:
$t14 = namespace\__loadI32($l4);
$l4 = (($l8 < -6917529027641081856)) ? $l4 : $t14;
if ((((namespace\f21($l4, 1056027, 7)) === 0))) { goto B150; }
if (((namespace\f21($l4, 1051369, 7)))) { goto B99; }
$l4 = (namespace\__loadI328U($l0 + 3104));
$l2 = (namespace\__loadI328U($l0 + 3105));
$l9 = (namespace\__loadI328U($l0 + 3106));
namespace\__copy($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, $l1, 3128);
F136::run(($l7 + 5256) & 0xFFFFFFFF);
namespace\f854($l0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 5256) & 0xFFFFFFFF, 3128);
$l10 = ($l0 + 3104) & 0xFFFFFFFF;
$l12 = ($l0 + 3105) & 0xFFFFFFFF;
$l1 = ($l0 + 3106) & 0xFFFFFFFF;
goto B144;
B150:
$l9 = (namespace\__loadI328U($l0 + 3106));
$l2 = (namespace\__loadI328U($l0 + 3105));
$l4 = (namespace\__loadI328U($l0 + 3104));
F831::run(($l7 + 5256) & 0xFFFFFFFF);
namespace\f854($l0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 5256) & 0xFFFFFFFF, 3128);
$l1 = ($l0 + 3106) & 0xFFFFFFFF;
$l12 = ($l0 + 3105) & 0xFFFFFFFF;
$l10 = ($l0 + 3104) & 0xFFFFFFFF;
goto B144;
B145:
$t25 = namespace\__loadI32($l4);
if (((namespace\f21((($l8 < -6917529027641081856)) ? $l4 : $t25, 1051964, 5)))) { goto B99; }
$l9 = (namespace\__loadI328U($l0 + 3106));
$l2 = (namespace\__loadI328U($l0 + 3105));
$l4 = (namespace\__loadI328U($l0 + 3104));
F985::run(($l7 + 5256) & 0xFFFFFFFF, $l1);
namespace\f854($l0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 5256) & 0xFFFFFFFF, 3128);
$l1 = ($l0 + 3106) & 0xFFFFFFFF;
$l12 = ($l0 + 3105) & 0xFFFFFFFF;
$l10 = ($l0 + 3104) & 0xFFFFFFFF;
B144:
namespace\__storeI328($l12, $l2);
namespace\__storeI328($l10, $l4);
namespace\__storeI328($l1, $l9);
goto B100;
B125:
if (((namespace\f21($l10, 1056268, 28)))) { goto B106; }
goto B101;
B124:
if (((namespace\f21($l10, 1059281, 14)))) { goto B106; }
$l2 = 0;
goto B122;
B123:
if (((namespace\f21($l10, 1054481, 9)))) { goto B106; }
$l8 = (namespace\__loadI64($l4 + 16));
$t38 = namespace\__loadI64($l4 + 8);
$l12 = (int)(($l8 < -6917529027641081856));
if ((((($l12) ? (((($l8 >> 56) & 255)) & 31) : $t38) === 4))) { goto B224; }
$l2 = 1;
goto B122;
B224:
$l2 = 1;
$l9 = 1;
$t40 = namespace\__loadI32($l4);
if ((((namespace\__loadI32((($l12) ? $l4 : $t40))) === 1869903201))) { goto B115; }
B122:
$l9 = 0;
$t44 = (namespace\f63(1219840, $l4));
if ($t44 === 0) { goto B242; } elseif ($t44 === 1) { goto B242; } elseif ($t44 === 2) { goto B242; } elseif ($t44 === 3) { goto B242; } elseif ($t44 === 4) { goto B242; } elseif ($t44 === 5) { goto B243; } elseif ($t44 === 6) { goto B244; } elseif ($t44 === 7) { goto B244; } else { goto B99; }
B244:
$l9 = (int)((((((namespace\__loadI328U($l1 + 3055)) + 4294967293) & 0xFFFFFFFF) & 255) < 254));
if (($l2)) { goto B115; }
goto B114;
B243:
if ((($l2 === 0))) { goto B112; }
$l9 = 0;
goto B115;
B242:
if ((($l2 === 0))) { goto B113; }
$l9 = 1;
goto B115;
B116:
$t49 = ($l11 & 0xFFFFFFFF);
if ($t49 === 0) { goto B108; } elseif ($t49 === 1) { goto B107; } else { goto B108; }
B115:
if (((namespace\f21($l10, 1054481, 9)))) { goto B114; }
$l2 = 0;
$l8 = (namespace\__loadI64($l4 + 16));
$t53 = namespace\__loadI64($l4 + 8);
$l10 = (int)(($l8 < -6917529027641081856));
$l8 = namespace\__add64((($l10) ? (((($l8 >> 56) & 255)) & 31) : $t53), -5);
if ((((2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B272; }
$t55 = namespace\__loadI32($l4);
$l4 = ($l10) ? $l4 : $t55;
$t56 = ($l8 & 0xFFFFFFFF);
if ($t56 === 0) { goto B283; } elseif ($t56 === 1) { goto B272; } elseif ($t56 === 2) { goto B284; } else { goto B283; }
B284:
if ((((namespace\f21($l4, 1051369, 7)) === 0))) { goto B282; }
$l2 = (int)(((namespace\f21($l4, 1059477, 7)) === 0));
goto B272;
B283:
if (((namespace\f21($l4, 1051964, 5)))) { goto B272; }
B282:
$l2 = (namespace\__loadI328U($l1 + 3056));
B272:
namespace\__storeI328($l0 + 3056, $l2 & 1);
B114:
if ((($l9 === 0))) { goto B112; }
B113:
$l4 = 0;
$l2 = (namespace\__loadI328U($l0 + 3055));
$t65 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ($t65 === 0) { goto B109; } elseif ($t65 === 1) { goto B111; } else { goto B110; }
B112:
$l4 = (namespace\__loadI328U($l0 + 3055));
if (((((57 >> ($l4 & 31)) & 1) === 0))) { goto B109; }
$l4 = ((namespace\__shru64(2203351777281, ((($l4 << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
goto B109;
B111:
$l4 = 3;
goto B109;
B110:
$l4 = $l2;
B109:
namespace\__storeI328($l0 + 3055, $l4);
goto B100;
B108:
if ((((namespace\f21($l10, 1056276, 20)) === 0))) { goto B101; }
goto B106;
B107:
if (((namespace\f21($l10, 1051994, 21)))) { goto B106; }
$l8 = (namespace\__loadI64($l4 + 16));
$t73 = namespace\__loadI64($l4 + 8);
$l2 = (int)(($l8 < -6917529027641081856));
$l8 = namespace\__add64((($l2) ? (((($l8 >> 56) & 255)) & 31) : $t73), -4);
if ((((3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B105; }
$t75 = namespace\__loadI32($l4);
$l4 = ($l2) ? $l4 : $t75;
$t76 = ($l8 & 0xFFFFFFFF);
if ($t76 === 0) { goto B350; } elseif ($t76 === 1) { goto B347; } elseif ($t76 === 2) { goto B105; } elseif ($t76 === 3) { goto B349; } else { goto B350; }
B350:
if ((((namespace\__loadI32($l4)) === 1869903201))) { goto B348; }
goto B105;
B349:
if (((namespace\f21($l4, 1056027, 7)))) { goto B346; }
B348:
namespace\__storeI328($l0 + 2304, 0);
namespace\__storeI64($l0 + 2296, 0);
namespace\__storeI64($l0 + 2288, 0);
goto B100;
B347:
if ((((namespace\f21($l4, 1051964, 5)) === 0))) { goto B345; }
goto B105;
B346:
if (((namespace\f21($l4, 1051369, 7)))) { goto B105; }
B345:
namespace\__storeI64($l0 + 2304, (namespace\__loadI64($l1 + 2304)));
namespace\__storeI64($l0 + 2296, (namespace\__loadI64($l1 + 2296)));
namespace\__storeI64($l0 + 2288, (namespace\__loadI64($l1 + 2288)));
goto B100;
B106:
$l13 = (namespace\f322($l4, 1236392));
$l9 = $l13 & 1;
if ((($l9 === 0))) { goto B385; }
if (((((namespace\f322($l4, 1220464)) & 1) === 0))) { goto B391; }
if ((($l8 !== 6))) { goto B395; }
if (((namespace\f21($l10, 1051836, 6)))) { goto B395; }
if (((((namespace\f66($l4, 1220464)) & 1) === 0))) { goto B395; }
if (((namespace\f888($l4, 1245032)) & 1)) { goto B385; }
B395:
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B408; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B408:
namespace\__store24($l0 + 1280, 0, 11, 1090291);
goto B385;
B391:
if (((((namespace\f322($l4, 1235864)) & 1) === 0))) { goto B385; }
F892::run(($l7 + 5216) & 0xFFFFFFFF, $l3, $l6);
if (((namespace\__loadI328U($l7 + 5216)))) { goto B385; }
F889::run(($l7 + 5192) & 0xFFFFFFFF, $l3);
if (((namespace\__loadI328U($l7 + 5192)))) { goto B385; }
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B431; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B431:
namespace\__store24($l0 + 1280, 0, 7, 1090303);
B385:
$l12 = (F1049::run($l2));
if (($l9)) { goto B445; }
if ((((namespace\__loadI64($l0 + 1336)) !== 0))) { goto B445; }
if ((((namespace\__loadI64((($l1 + 1336) & 0xFFFFFFFF))) === 0))) { goto B444; }
B445:
$l9 = (namespace\__loadI32($l1 + 1328));
$l11 = (namespace\__loadI64($l1 + 1336));
$l14 = ($l0 + 1328) & 0xFFFFFFFF;
if (((((F1050::run(1219280, $l12)) & 1) === 0))) { goto B462; }
F928::run($l14, $l2);
$l15 = (namespace\__loadI64($l4 + 16));
$t120 = namespace\__loadI64($l4 + 8);
$l16 = namespace\__add64(((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t120), -5);
if ((((2 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B460; }
$t122 = ($l16 & 0xFFFFFFFF);
if ($t122 === 0) { goto B473; } elseif ($t122 === 1) { goto B460; } elseif ($t122 === 2) { goto B474; } else { goto B473; }
B474:
$t123 = namespace\__loadI32($l4);
$l17 = (($l15 < -6917529027641081856)) ? $l4 : $t123;
if (((namespace\f21($l17, 1051369, 7)))) { goto B461; }
$l9 = (($l11 === 0)) ? 1299392 : $l9;
$l18 = ($l8 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B444; }
$l15 = (namespace\__loadI64((($l9 + 16) & 0xFFFFFFFF)));
$t128 = namespace\__loadI64((($l9 + 8) & 0xFFFFFFFF));
$l17 = (int)(($l15 < -6917529027641081856));
if ((((($l17) ? (((($l15 >> 56) & 255)) & 31) : $t128) !== $l8))) { goto B489; }
if ((($l8 === 0))) { goto B496; }
$t131 = namespace\__loadI32($l9);
if (((namespace\f21(($l17) ? $l9 : $t131, $l10, $l18)))) { goto B489; }
B496:
namespace\__copy($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, $l9, 80);
F929::run(($l7 + 5256) & 0xFFFFFFFF);
$t134 = namespace\f74($l14, 80, 3197809227);
namespace\__copy($__bloodpdfEngineM, $t134, ($l7 + 5256) & 0xFFFFFFFF, 80);
B489:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l9 = ($l9 + 80) & 0xFFFFFFFF;
continue 1;
}
B473:
$t135 = namespace\__loadI32($l4);
if ((((namespace\f21((($l15 < -6917529027641081856)) ? $l4 : $t135, 1051964, 5)) === 0))) { goto B444; }
goto B460;
B462:
$l9 = 1054394;
$l11 = 10;
$l15 = 13;
$l17 = 1055356;
$t138 = ($l12 + 4294967150) & 0xFFFFFFFF;
if ($t138 === 0) { goto B531; } elseif ($t138 === 1) { goto B526; } elseif ($t138 === 2) { goto B530; } elseif ($t138 === 3) { goto B529; } elseif ($t138 === 4) { goto B525; } elseif ($t138 === 5) { goto B528; } elseif ($t138 === 6) { goto B527; } else { goto B532; }
B532:
if ((($l12 === 19))) { goto B524; }
if ((($l12 !== 24))) { goto B444; }
F933::run($l14, 1241640, $l3, $l6);
goto B444;
B531:
if (((($l5 & 1) === 0))) { goto B543; }
$l9 = 1051751;
$l11 = 12;
$l15 = 11;
$l17 = 1051921;
goto B526;
B543:
$l9 = 1051921;
$l11 = 11;
$l15 = 12;
$l17 = 1051751;
goto B526;
B530:
if (((($l5 & 1) === 0))) { goto B558; }
$l9 = 1051764;
$l11 = 13;
$l15 = 12;
$l17 = 1051933;
goto B526;
B558:
$l9 = 1051933;
$l11 = 12;
$l15 = 13;
$l17 = 1051764;
goto B526;
B529:
$l9 = 1054405;
$l11 = 11;
$l15 = 14;
$l17 = 1055370;
goto B526;
B528:
if (((($l5 & 1) === 0))) { goto B579; }
$l9 = 1051772;
$l11 = 5;
$l15 = 4;
$l17 = 1051941;
goto B526;
B579:
$l9 = 1051941;
$l11 = 4;
$l15 = 5;
$l17 = 1051772;
goto B526;
B527:
$l9 = 1054413;
$l11 = 3;
$l15 = 6;
$l17 = 1055378;
B526:
namespace\__store24($l7 + 9224, 0, $l11, $l9);
namespace\__store24($l7 + 10280, 0, $l15, $l17);
F928::run($l14, ($l7 + 9224) & 0xFFFFFFFF);
F928::run($l14, ($l7 + 10280) & 0xFFFFFFFF);
namespace\f934(($l7 + 8824) & 0xFFFFFFFF, $l3);
$l15 = (namespace\__loadI64($l7 + 8840));
$l9 = (namespace\__loadI32($l7 + 8824));
$l11 = (namespace\__loadI64($l7 + 8832));
if ((namespace\__ltu64(((\is_int($v64 = $l11 + -3) ? $v64 : namespace\__add64($l11, -3))), -2))) { goto B614; }
if ((((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B621; }
$t149 = ($l11 & 0xFFFFFFFF);
if ($t149 === 0) { goto B625; } elseif ($t149 === 1) { goto B621; } elseif ($t149 === 2) { goto B624; } else { goto B625; }
B625:
namespace\f48(1670654724, 23);
namespace\__trap();
B624:
$l16 = (namespace\__loadI64((($l9 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l7 + 8400, $l16);
namespace\__storeI64($l7 + 8392, (namespace\__loadI64((($l9 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l7 + 8384, (namespace\__loadI64((($l9 + 24) & 0xFFFFFFFF))));
if ((($l16 > 0))) { goto B620; }
if ((($l16 === -5764607523034234880))) { goto B620; }
goto B619;
B621:
$l16 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l7 + 8400, $l16);
namespace\__storeI64($l7 + 8392, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l7 + 8384, (namespace\__loadI64($l9)));
if ((($l16 > 0))) { goto B620; }
if ((($l16 !== -5764607523034234880))) { goto B619; }
B620:
namespace\f73(($l7 + 8384) & 0xFFFFFFFF);
B619:
namespace\__storeI64($l7 + 5272, (namespace\__loadI64($l7 + 8400)));
namespace\__storeI64($l7 + 5264, (namespace\__loadI64($l7 + 8392)));
namespace\__storeI64($l7 + 5256, (namespace\__loadI64($l7 + 8384)));
F932::run($l14, ($l7 + 9224) & 0xFFFFFFFF, $l9, $l6);
F932::run($l14, ($l7 + 10280) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 5272)) < 1))) { goto B614; }
namespace\f64(($l7 + 5256) & 0xFFFFFFFF);
B614:
namespace\f325($l9, $l11, $l15);
goto B444;
B525:
F933::run($l14, 1245680, $l3, $l6);
goto B444;
B524:
F933::run($l14, 1241736, $l3, $l6);
goto B444;
B461:
if ((((namespace\f21($l17, 1056027, 7)) === 0))) { goto B444; }
B460:
F932::run($l14, $l2, $l3, $l6);
B444:
$t167 = namespace\__loadI32($l4);
$l11 = (namespace\__loadI64($l4 + 16));
$l9 = (int)(($l11 < -6917529027641081856));
$l14 = ($l9) ? $l4 : $t167;
$t169 = namespace\__loadI64($l4 + 8);
$l11 = ($l9) ? (((($l11 >> 56) & 255)) & 31) : $t169;
if ((($l11 !== 7))) { goto B699; }
if ((((namespace\f21($l14, 1051369, 7)) === 0))) { goto B697; }
if (((namespace\f21($l14, 1056027, 7)))) { goto B695; }
if ((($l12 !== 85))) { goto B698; }
goto B695;
B699:
if ((($l11 !== 5))) { goto B695; }
if (((namespace\f21($l14, 1051964, 5)))) { goto B695; }
$l15 = (\is_int($v64 = $l8 + -9) ? $v64 : namespace\__add64($l8, -9));
if ((((12 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B719; }
$t180 = ($l15 & 0xFFFFFFFF);
if ($t180 === 0) { goto B727; } elseif ($t180 === 1) { goto B719; } elseif ($t180 === 2) { goto B724; } elseif ($t180 === 3) { goto B725; } elseif ($t180 === 4) { goto B719; } elseif ($t180 === 5) { goto B726; } elseif ($t180 === 6) { goto B723; } elseif ($t180 === 7) { goto B719; } elseif ($t180 === 8) { goto B719; } elseif ($t180 === 9) { goto B719; } elseif ($t180 === 10) { goto B719; } elseif ($t180 === 11) { goto B719; } elseif ($t180 === 12) { goto B728; } else { goto B727; }
B728:
if ((((namespace\f21($l10, 1051994, 21)) === 0))) { goto B697; }
goto B719;
B727:
if ((((namespace\f21($l10, 1054481, 9)) === 0))) { goto B697; }
goto B719;
B726:
if ((((namespace\f21($l10, 1059281, 14)) === 0))) { goto B697; }
goto B719;
B725:
if ((((namespace\f21($l10, 1059306, 12)) === 0))) { goto B697; }
goto B719;
B724:
if ((((namespace\f21($l10, 1050397, 11)) === 0))) { goto B697; }
goto B719;
B723:
if ((((namespace\f21($l10, 1058636, 15)) === 0))) { goto B697; }
B719:
$t193 = F1049::run($l2);
$l9 = (F1050::run(1225784, $t193));
if ((($l12 !== 85))) { goto B696; }
if (($l9 & 1)) { goto B696; }
if (((namespace\f21($l14, 1051964, 5)))) { goto B695; }
B698:
$l9 = 0;
goto B696;
B697:
$l9 = 1;
B696:
$l17 = (F1051::run($l2));
if (((($l17 >= 0x80000000 ? $l17 - 0x100000000 : $l17) < namespace\__s32(0)))) { goto B695; }
if (((($l9 & 1) === 0))) { goto B781; }
F1052::run($l0, $l1, $l17);
goto B694;
B781:
F831::run(($l7 + 5256) & 0xFFFFFFFF);
F1052::run($l0, ($l7 + 5256) & 0xFFFFFFFF, $l17);
namespace\f854(($l7 + 5256) & 0xFFFFFFFF);
goto B694;
B695:
$l9 = 1;
if (((((namespace\f66($l2, 1241760)) & 1) === 0))) { goto B793; }
$t204 = namespace\__loadI32($l0 + 3028);
if (((F1053::run(($l0 + 2696) & 0xFFFFFFFF, ($l0 + 2712) & 0xFFFFFFFF, ($l0 + 2728) & 0xFFFFFFFF, ($l0 + 2744) & 0xFFFFFFFF, $l2, $l3, $t204, $l6, $l5)) & 1)) { goto B99; }
B793:
if ((($l8 !== 11))) { goto B803; }
if (((namespace\f21($l10, 1058546, 11)))) { goto B803; }
if (((((namespace\f66($l3, 1241352)) & 1) === 0))) { goto B802; }
if (((namespace\f322($l3, 1219816)) & 1)) { goto B802; }
$l8 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l7 + 3168, $l8);
namespace\__storeI64($l7 + 3160, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l7 + 3152, (namespace\__loadI64($l3)));
if ((($l8 > 0))) { goto B823; }
if ((($l8 !== -5764607523034234880))) { goto B822; }
B823:
namespace\f73(($l7 + 3152) & 0xFFFFFFFF);
B822:
$l4 = ($l0 + 1304) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1320)) < 1))) { goto B832; }
namespace\f64($l4);
B832:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 3168)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 3160)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 3152)));
goto B694;
B803:
if (((($l13 & 1) === 0))) { goto B846; }
$l2 = (namespace\f322($l4, 1219504));
if ((((($l12 + 4294967283) & 0xFFFFFFFF) > 4294967291))) { goto B846; }
if (((($l2 & 1) === 0))) { goto B846; }
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B855; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B855:
namespace\__store24($l0 + 1280, 0, 8, 1090276);
B846:
if ((($l8 === 23))) { goto B868; }
if ((($l8 !== 15))) { goto B867; }
if (((namespace\f21($l10, 1054444, 15)))) { goto B867; }
goto B866;
B868:
if ((((namespace\f21($l10, 1054436, 23)) === 0))) { goto B866; }
B867:
if (((($l13 & ((int)(($l12 !== 150)))) === 0))) { goto B882; }
if (((((namespace\f322($l4, 1220680)) & 1) === 0))) { goto B882; }
F1054::run(($l7 + 5136) & 0xFFFFFFFF, $l4, 1220680);
if (((namespace\__loadI328U($l7 + 5136)))) { goto B889; }
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B893; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B893:
namespace\__store24($l0 + 1280, 0, 11, 1090254);
goto B882;
B889:
namespace\__storeI64($l7 + 5184, (namespace\__loadI64($l7 + 5160)));
namespace\__storeI64($l7 + 5176, (namespace\__loadI64($l7 + 5152)));
namespace\__storeI64($l7 + 5168, (namespace\__loadI64($l7 + 5144)));
namespace\__storeI328($l7 + 3411, 1);
namespace\__storeI32($l7 + 3412, (namespace\__loadI32($l0 + 3028)));
F1055::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 5168) & 0xFFFFFFFF, ($l7 + 3411) & 0xFFFFFFFF, 0, 1);
$l2 = (namespace\__loadI328U($l7 + 5256));
if ((($l2 !== 1))) { goto B915; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 8384) & 0xFFFFFFFF, ($l7 + 5264) & 0xFFFFFFFF, 40);
F1056::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
B915:
if ((((namespace\__loadI64($l7 + 5184)) < 1))) { goto B923; }
namespace\f64(($l7 + 5168) & 0xFFFFFFFF);
B923:
if ((($l2 === 1))) { goto B882; }
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B931; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B931:
namespace\__store24($l0 + 1280, 0, 11, 1090254);
B882:
$l9 = 0;
if (((($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) < namespace\__s32(0)))) { goto B99; }
$t255 = $l12;
if ($t255 === 0) { goto B1154; } elseif ($t255 === 1) { goto B1254; } elseif ($t255 === 2) { goto B1155; } elseif ($t255 === 3) { goto B1156; } elseif ($t255 === 4) { goto B1253; } elseif ($t255 === 5) { goto B1253; } elseif ($t255 === 6) { goto B1252; } elseif ($t255 === 7) { goto B1251; } elseif ($t255 === 8) { goto B1157; } elseif ($t255 === 9) { goto B1250; } elseif ($t255 === 10) { goto B1250; } elseif ($t255 === 11) { goto B1250; } elseif ($t255 === 12) { goto B1250; } elseif ($t255 === 13) { goto B1249; } elseif ($t255 === 14) { goto B1158; } elseif ($t255 === 15) { goto B1249; } elseif ($t255 === 16) { goto B1249; } elseif ($t255 === 17) { goto B1249; } elseif ($t255 === 18) { goto B1249; } elseif ($t255 === 19) { goto B1248; } elseif ($t255 === 20) { goto B1250; } elseif ($t255 === 21) { goto B1250; } elseif ($t255 === 22) { goto B1250; } elseif ($t255 === 23) { goto B1250; } elseif ($t255 === 24) { goto B1248; } elseif ($t255 === 25) { goto B1250; } elseif ($t255 === 26) { goto B1250; } elseif ($t255 === 27) { goto B1250; } elseif ($t255 === 28) { goto B1250; } elseif ($t255 === 29) { goto B1159; } elseif ($t255 === 30) { goto B1247; } elseif ($t255 === 31) { goto B1247; } elseif ($t255 === 32) { goto B1247; } elseif ($t255 === 33) { goto B1247; } elseif ($t255 === 34) { goto B1160; } elseif ($t255 === 35) { goto B1246; } elseif ($t255 === 36) { goto B993; } elseif ($t255 === 37) { goto B993; } elseif ($t255 === 38) { goto B993; } elseif ($t255 === 39) { goto B1246; } elseif ($t255 === 40) { goto B1161; } elseif ($t255 === 41) { goto B996; } elseif ($t255 === 42) { goto B1162; } elseif ($t255 === 43) { goto B997; } elseif ($t255 === 44) { goto B1163; } elseif ($t255 === 45) { goto B1164; } elseif ($t255 === 46) { goto B1165; } elseif ($t255 === 47) { goto B1166; } elseif ($t255 === 48) { goto B1167; } elseif ($t255 === 49) { goto B1168; } elseif ($t255 === 50) { goto B1000; } elseif ($t255 === 51) { goto B1000; } elseif ($t255 === 52) { goto B1169; } elseif ($t255 === 53) { goto B1010; } elseif ($t255 === 54) { goto B1170; } elseif ($t255 === 55) { goto B1012; } elseif ($t255 === 56) { goto B1171; } elseif ($t255 === 57) { goto B1172; } elseif ($t255 === 58) { goto B1173; } elseif ($t255 === 59) { goto B1017; } elseif ($t255 === 60) { goto B1174; } elseif ($t255 === 61) { goto B1175; } elseif ($t255 === 62) { goto B1176; } elseif ($t255 === 63) { goto B1177; } elseif ($t255 === 64) { goto B1178; } elseif ($t255 === 65) { goto B1023; } elseif ($t255 === 66) { goto B1023; } elseif ($t255 === 67) { goto B1179; } elseif ($t255 === 68) { goto B1180; } elseif ($t255 === 69) { goto B1181; } elseif ($t255 === 70) { goto B1182; } elseif ($t255 === 71) { goto B1032; } elseif ($t255 === 72) { goto B1032; } elseif ($t255 === 73) { goto B1183; } elseif ($t255 === 74) { goto B1184; } elseif ($t255 === 75) { goto B1186; } elseif ($t255 === 76) { goto B1187; } elseif ($t255 === 77) { goto B1188; } elseif ($t255 === 78) { goto B1189; } elseif ($t255 === 79) { goto B1190; } elseif ($t255 === 80) { goto B1191; } elseif ($t255 === 81) { goto B1192; } elseif ($t255 === 82) { goto B1047; } elseif ($t255 === 83) { goto B1047; } elseif ($t255 === 84) { goto B1249; } elseif ($t255 === 85) { goto B1193; } elseif ($t255 === 86) { goto B1194; } elseif ($t255 === 87) { goto B1048; } elseif ($t255 === 88) { goto B1048; } elseif ($t255 === 89) { goto B1049; } elseif ($t255 === 90) { goto B1049; } elseif ($t255 === 91) { goto B1049; } elseif ($t255 === 92) { goto B1049; } elseif ($t255 === 93) { goto B1050; } elseif ($t255 === 94) { goto B1050; } elseif ($t255 === 95) { goto B1051; } elseif ($t255 === 96) { goto B1051; } elseif ($t255 === 97) { goto B1195; } elseif ($t255 === 98) { goto B1196; } elseif ($t255 === 99) { goto B1197; } elseif ($t255 === 100) { goto B1198; } elseif ($t255 === 101) { goto B1199; } elseif ($t255 === 102) { goto B1200; } elseif ($t255 === 103) { goto B1201; } elseif ($t255 === 104) { goto B1052; } elseif ($t255 === 105) { goto B1052; } elseif ($t255 === 106) { goto B1202; } elseif ($t255 === 107) { goto B1053; } elseif ($t255 === 108) { goto B1053; } elseif ($t255 === 109) { goto B1054; } elseif ($t255 === 110) { goto B1054; } elseif ($t255 === 111) { goto B1203; } elseif ($t255 === 112) { goto B1204; } elseif ($t255 === 113) { goto B1067; } elseif ($t255 === 114) { goto B1068; } elseif ($t255 === 115) { goto B1069; } elseif ($t255 === 116) { goto B1070; } elseif ($t255 === 117) { goto B1205; } elseif ($t255 === 118) { goto B1071; } elseif ($t255 === 119) { goto B1206; } elseif ($t255 === 120) { goto B1207; } elseif ($t255 === 121) { goto B1208; } elseif ($t255 === 122) { goto B1209; } elseif ($t255 === 123) { goto B1076; } elseif ($t255 === 124) { goto B1250; } elseif ($t255 === 125) { goto B1077; } elseif ($t255 === 126) { goto B1067; } elseif ($t255 === 127) { goto B1068; } elseif ($t255 === 128) { goto B1069; } elseif ($t255 === 129) { goto B1070; } elseif ($t255 === 130) { goto B1078; } elseif ($t255 === 131) { goto B1210; } elseif ($t255 === 132) { goto B1079; } elseif ($t255 === 133) { goto B1079; } elseif ($t255 === 134) { goto B1211; } elseif ($t255 === 135) { goto B1212; } elseif ($t255 === 136) { goto B1213; } elseif ($t255 === 137) { goto B1087; } elseif ($t255 === 138) { goto B1087; } elseif ($t255 === 139) { goto B1087; } elseif ($t255 === 140) { goto B1087; } elseif ($t255 === 141) { goto B1087; } elseif ($t255 === 142) { goto B1087; } elseif ($t255 === 143) { goto B1088; } elseif ($t255 === 144) { goto B1088; } elseif ($t255 === 145) { goto B1214; } elseif ($t255 === 146) { goto B1089; } elseif ($t255 === 147) { goto B1089; } elseif ($t255 === 148) { goto B1089; } elseif ($t255 === 149) { goto B1089; } elseif ($t255 === 150) { goto B1248; } elseif ($t255 === 151) { goto B1089; } elseif ($t255 === 152) { goto B1089; } elseif ($t255 === 153) { goto B1215; } elseif ($t255 === 154) { goto B1216; } elseif ($t255 === 155) { goto B1217; } elseif ($t255 === 156) { goto B1218; } elseif ($t255 === 157) { goto B1219; } elseif ($t255 === 158) { goto B1220; } elseif ($t255 === 159) { goto B1221; } elseif ($t255 === 160) { goto B1222; } elseif ($t255 === 161) { goto B1223; } elseif ($t255 === 162) { goto B1079; } elseif ($t255 === 163) { goto B1106; } elseif ($t255 === 164) { goto B1224; } elseif ($t255 === 165) { goto B1225; } elseif ($t255 === 166) { goto B1226; } elseif ($t255 === 167) { goto B1227; } elseif ($t255 === 168) { goto B1114; } elseif ($t255 === 169) { goto B1114; } elseif ($t255 === 170) { goto B1228; } elseif ($t255 === 171) { goto B1117; } elseif ($t255 === 172) { goto B1118; } elseif ($t255 === 173) { goto B1229; } elseif ($t255 === 174) { goto B1230; } elseif ($t255 === 175) { goto B1231; } elseif ($t255 === 176) { goto B1232; } elseif ($t255 === 177) { goto B1233; } elseif ($t255 === 178) { goto B1234; } elseif ($t255 === 179) { goto B1235; } elseif ($t255 === 180) { goto B1123; } elseif ($t255 === 181) { goto B1236; } elseif ($t255 === 182) { goto B1237; } elseif ($t255 === 183) { goto B1238; } elseif ($t255 === 184) { goto B1131; } elseif ($t255 === 185) { goto B1239; } elseif ($t255 === 186) { goto B1240; } elseif ($t255 === 187) { goto B1241; } elseif ($t255 === 188) { goto B1141; } elseif ($t255 === 189) { goto B1141; } elseif ($t255 === 190) { goto B1142; } elseif ($t255 === 191) { goto B1242; } elseif ($t255 === 192) { goto B1243; } elseif ($t255 === 193) { goto B1146; } elseif ($t255 === 194) { goto B1146; } elseif ($t255 === 195) { goto B1147; } elseif ($t255 === 196) { goto B1148; } elseif ($t255 === 197) { goto B1148; } elseif ($t255 === 198) { goto B1148; } elseif ($t255 === 199) { goto B1149; } elseif ($t255 === 200) { goto B1149; } elseif ($t255 === 201) { goto B1244; } elseif ($t255 === 202) { goto B99; } elseif ($t255 === 203) { goto B1245; } else { goto B99; }
B1254:
if (((namespace\f66($l4, 1219480)) & 1)) { goto B951; }
goto B950;
B1253:
$l4 = (F1057::run($l4)) & 255;
if ((($l4 === 5))) { goto B99; }
if ((($l12 !== 4))) { goto B955; }
namespace\__storeI328($l0 + 3039, $l4);
$t261 = namespace\__loadI328U($l0 + 3040);
namespace\__storeI328($l0 + 3038, ($l4) ? $l4 : $t261);
goto B694;
B1252:
$l9 = 0;
$l4 = (namespace\f63(1219888, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
if ((($l4 < 3))) { goto B1279; }
$l4 = (namespace\__loadI328U($l1 + 3041));
B1279:
namespace\__storeI328($l0 + 3041, $l4);
goto B694;
B1251:
if ((($l11 === 4))) { goto B957; }
goto B956;
B1250:
F892::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B99; }
namespace\__storeI64($l7 + 5080, (namespace\__loadI64($l7 + 5280)));
namespace\__storeI64($l7 + 5072, (namespace\__loadI64($l7 + 5272)));
namespace\__storeI64($l7 + 5064, (namespace\__loadI64($l7 + 5264)));
$t272 = ($l12 + 4294967287) & 0xFFFFFFFF;
if ($t272 === 0) { goto B959; } elseif ($t272 === 1) { goto B960; } elseif ($t272 === 2) { goto B961; } elseif ($t272 === 3) { goto B962; } elseif ($t272 === 4) { goto B971; } elseif ($t272 === 5) { goto B971; } elseif ($t272 === 6) { goto B971; } elseif ($t272 === 7) { goto B971; } elseif ($t272 === 8) { goto B971; } elseif ($t272 === 9) { goto B971; } elseif ($t272 === 10) { goto B971; } elseif ($t272 === 11) { goto B963; } elseif ($t272 === 12) { goto B964; } elseif ($t272 === 13) { goto B965; } elseif ($t272 === 14) { goto B966; } elseif ($t272 === 15) { goto B971; } elseif ($t272 === 16) { goto B967; } elseif ($t272 === 17) { goto B968; } elseif ($t272 === 18) { goto B969; } elseif ($t272 === 19) { goto B970; } else { goto B971; }
B1249:
F1058::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6, (int)(($l12 === 84)));
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B99; }
namespace\__storeI64($l7 + 5056, (namespace\__loadI64($l7 + 5280)));
namespace\__storeI64($l7 + 5048, (namespace\__loadI64($l7 + 5272)));
namespace\__storeI64($l7 + 5040, (namespace\__loadI64($l7 + 5264)));
$t278 = ($l12 + 4294967283) & 0xFFFFFFFF;
if ($t278 === 0) { goto B972; } elseif ($t278 === 1) { goto B977; } elseif ($t278 === 2) { goto B973; } elseif ($t278 === 3) { goto B974; } elseif ($t278 === 4) { goto B975; } elseif ($t278 === 5) { goto B976; } else { goto B977; }
B1248:
F1059::run(($l7 + 4832) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI328U($l7 + 4832)) !== 1))) { goto B99; }
$l9 = ($l7 + 4912) & 0xFFFFFFFF;
$l2 = ($l7 + 4888) & 0xFFFFFFFF;
$l4 = ((($l7 + 4832) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l10 = ($l7 + 4840) & 0xFFFFFFFF;
if ((($l12 === 19))) { goto B986; }
if ((($l12 !== 24))) { goto B987; }
namespace\__storeI64($l0 + 1704, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l0 + 1696, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l0 + 1688, (namespace\__loadI64($l10)));
namespace\__storeI64($l0 + 1712, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1720, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1728, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l0 + 1736, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1744, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1752, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1776, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l0 + 1768, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l0 + 1760, (namespace\__loadI64($l9)));
goto B694;
B1247:
namespace\f934(($l7 + 8384) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 8400));
$l4 = (namespace\__loadI32($l7 + 8384));
$l11 = (namespace\__loadI64($l7 + 8392));
if ((!namespace\__ltu64(-3, ((\is_int($v64 = $l11 + -3) ? $v64 : namespace\__add64($l11, -3)))))) { goto B988; }
F892::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B988; }
$l19 = (namespace\__loadF64($l7 + 5272));
$l20 = (namespace\__loadF64($l7 + 5264));
$t304 = ((namespace\__loadI328U($l7 + 5280)) + 4294967295) & 0xFFFFFFFF;
if ($t304 === 0) { goto B1376; } elseif ($t304 === 1) { goto B1375; } elseif ($t304 === 2) { goto B1374; } else { goto B988; }
B1376:
$l2 = 0;
if (((((int)(($l20 < (0.0)))) === 0))) { goto B1373; }
goto B988;
B1375:
$l20 = 0.0;
if ((($l19 < (0.0)))) { goto B988; }
B1374:
$l2 = (F1060::run($l19));
B1373:
$l10 = ($l12 + 4294967266) & 0xFFFFFFFF;
if ((($l11 !== 2))) { goto B1402; }
F892::run(($l7 + 5256) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
namespace\f325($l4, 2, $l8);
$l9 = 0;
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B99; }
$l21 = (namespace\__loadF64($l7 + 5272));
$l19 = (namespace\__loadF64($l7 + 5264));
$l4 = (namespace\__loadI328U($l7 + 5280));
$t314 = ($l4 + 4294967295) & 0xFFFFFFFF;
if ($t314 === 0) { goto B1401; } elseif ($t314 === 1) { goto B1400; } elseif ($t314 === 2) { goto B1399; } else { goto B99; }
B1402:
namespace\f325($l4, 1, $l8);
$t315 = $l10 & 255;
if ($t315 === 0) { goto B1397; } elseif ($t315 === 1) { goto B1396; } elseif ($t315 === 2) { goto B1395; } else { goto B1394; }
B1401:
if ((($l19 < (0.0)))) { goto B99; }
$l22 = (($l4 === 2)) ? (0.0) : (namespace\__f32($l19));
$l4 = 0;
goto B1398;
B1400:
if ((($l21 < (0.0)))) { goto B99; }
B1399:
$l22 = (($l4 === 2)) ? (0.0) : (namespace\__f32($l19));
$l4 = (F1060::run($l21));
B1398:
$t319 = $l10 & 255;
if ($t319 === 0) { goto B1440; } elseif ($t319 === 1) { goto B1439; } elseif ($t319 === 2) { goto B1438; } else { goto B1437; }
B1440:
namespace\__storeI3216($l0 + 816, $l4);
namespace\__storeI3216($l0 + 808, $l2);
namespace\__storeF32($l0 + 792, $l22);
goto B989;
B1439:
namespace\__storeI3216($l0 + 818, $l4);
namespace\__storeI3216($l0 + 810, $l2);
namespace\__storeF32($l0 + 796, $l22);
goto B990;
B1438:
namespace\__storeI3216($l0 + 820, $l4);
namespace\__storeI3216($l0 + 812, $l2);
namespace\__storeF32($l0 + 800, $l22);
goto B991;
B1437:
namespace\__storeI3216($l0 + 822, $l4);
namespace\__storeI3216($l0 + 814, $l2);
namespace\__storeF32($l0 + 804, $l22);
goto B992;
B1397:
namespace\__storeI3216($l0 + 816, 0);
namespace\__storeI3216($l0 + 808, $l2);
namespace\__storeI32($l0 + 792, 3212836864);
goto B989;
B1396:
namespace\__storeI3216($l0 + 818, 0);
namespace\__storeI3216($l0 + 810, $l2);
namespace\__storeI32($l0 + 796, 3212836864);
goto B990;
B1395:
namespace\__storeI3216($l0 + 820, 0);
namespace\__storeI3216($l0 + 812, $l2);
namespace\__storeI32($l0 + 800, 3212836864);
goto B991;
B1394:
namespace\__storeI3216($l0 + 822, 0);
namespace\__storeI3216($l0 + 814, $l2);
namespace\__storeI32($l0 + 804, 3212836864);
goto B992;
B1246:
namespace\__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 440);
$l23 = (namespace\__loadI32($l0 + 2528));
namespace\__storeI64($l0 + 2528, 0);
$l24 = (namespace\__loadI64($l0 + 2536));
namespace\__storeI64($l0 + 2536, 0);
$l25 = (namespace\__loadI64($l0 + 2544));
namespace\__storeI64($l0 + 2544, 0);
$l26 = ($l0 + 1080) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l7 + 10280) & 0xFFFFFFFF, $l26, 56);
$l27 = ($l0 + 1232) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l7 + 10224) & 0xFFFFFFFF, $l27, 48);
$l28 = ($l0 + 600) & 0xFFFFFFFF;
$l4 = (namespace\__loadI328U((($l0 + 3034) & 0xFFFFFFFF)));
$l2 = (namespace\__loadI3216U($l0 + 3032));
$l29 = (namespace\__loadI328U($l0 + 3109));
$l30 = (namespace\__loadI328U($l0 + 3110));
if ((((namespace\__loadI328U($l0 + 600)) !== 1))) { goto B1507; }
F137::run($l28);
B1507:
namespace\__storeI328($l0 + 600, 0);
$l31 = ($l0 + 176) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0 + 176)) !== 1))) { goto B1515; }
F138::run($l31);
B1515:
namespace\__storeI328($l0 + 176, 0);
$l32 = ($l0 + 1016) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0 + 1016)) !== 1))) { goto B1523; }
F545::run($l32);
B1523:
namespace\__storeI328($l0 + 1016, 0);
$l33 = ($l0 + 2504) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2520)) < 1))) { goto B1531; }
namespace\f64($l33);
B1531:
$l4 = ($l4 << (16 & 31)) & 0xFFFFFFFF;
namespace\__storeI64($l0 + 2508, 0);
namespace\__storeI32($l0 + 2504, 1098060);
namespace\__storeI64($l0 + 2516, 0);
namespace\__storeI32($l0 + 2524, 0);
$l34 = (int)(($l12 !== 39));
if (($l34)) { goto B1542; }
namespace\__storeI32($l0 + 3024, 0);
namespace\__storeI328($l7 + 8400, 0);
namespace\__storeI64($l7 + 8392, 0);
namespace\__storeI64($l7 + 8384, 0);
namespace\__storeI64($l7 + 8408, 0);
namespace\__storeI64($l7 + 8416, 0);
namespace\__storeI328($l7 + 8424, 0);
namespace\__copy($__bloodpdfEngineM, $l26, ($l7 + 8384) & 0xFFFFFFFF, 48);
namespace\__storeI328($l0 + 1128, 0);
namespace\__storeI64($l27 + 8, 0);
namespace\__storeI64($l27, 0);
namespace\__storeI64($l0 + 1256, 0);
namespace\__storeI328($l0 + 1248, 2);
namespace\__storeI64($l0 + 1264, 0);
namespace\__storeI3216($l0 + 3033, 0);
namespace\__storeI328($l0 + 3032, 0);
namespace\__storeI328($l0 + 1272, 2);
namespace\__storeI3216($l0 + 3109, 256);
B1542:
$l35 = ($l0 + 2528) & 0xFFFFFFFF;
$l36 = $l2 | $l4;
F1028::run(($l7 + 10000) & 0xFFFFFFFF, $l3, 44);
$l37 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l38 = ((($l7 + 8984) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l39 = ((($l7 + 9064) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l40 = ($l7 + 5640) & 0xFFFFFFFF;
$l41 = ($l7 + 5584) & 0xFFFFFFFF;
$l42 = ((($l7 + 9224) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l43 = ((($l7 + 10168) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l44 = ((($l7 + 8824) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l45 = ($l7 + 5668) & 0xFFFFFFFF;
$l46 = ($l7 + 5664) & 0xFFFFFFFF;
$l47 = ($l7 + 5497) & 0xFFFFFFFF;
$l48 = ($l7 + 5496) & 0xFFFFFFFF;
$l13 = ($l7 + 8831) & 0xFFFFFFFF;
$l49 = ($l7 + 5417) & 0xFFFFFFFF;
$l50 = ((($l7 + 5256) & 0xFFFFFFFF) + 160) & 0xFFFFFFFF;
$l51 = (($l7 + 5256) & 0xFFFFFFFF) | 1;
$l5 = (($l7 + 10112) & 0xFFFFFFFF) | 4;
$l52 = ($l7 + 5616) & 0xFFFFFFFF;
$l53 = ($l7 + 5560) & 0xFFFFFFFF;
$l54 = (namespace\__loadI64($l7 + 10016));
$l55 = (namespace\__loadI64($l7 + 10008));
$l56 = (namespace\__loadI32($l7 + 10000));
$l57 = (int)(($l12 === 39));
$l58 = ($l0 + 3034) & 0xFFFFFFFF;
$l14 = ($l7 + 5690) & 0xFFFFFFFF;
$l59 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l59 === $l55))) { goto B1600; }
$l3 = 0;
namespace\__storeI328($l53 + 16, 0);
namespace\__storeI64($l53 + 8, 0);
namespace\__storeI64($l53, 0);
namespace\__storeI64($l41, 0);
namespace\__storeI64($l41 + 8, 0);
namespace\__storeI328($l41 + 16, 0);
namespace\__storeI64($l52, 0);
namespace\__storeI64($l52 + 8, 0);
namespace\__storeI64($l40, 0);
namespace\__storeI64($l40 + 8, 0);
namespace\__storeI328($l7 + 5632, 2);
namespace\__storeI328($l7 + 5608, 0);
namespace\__storeI328($l7 + 5656, 2);
namespace\__storeI328($l7 + 5416, 0);
namespace\__storeI328($l7 + 5496, 0);
namespace\__storeI328($l7 + 5256, 0);
namespace\__storeI32($l7 + 5664, 1098060);
namespace\__storeI64($l45 + 15, 0);
namespace\__storeI64($l45 + 8, 0);
namespace\__storeI64($l45, 0);
$l60 = 1;
namespace\__storeI3216($l7 + 5691, 1);
$l4 = ($l56 + (namespace\__mul32((($l59 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l61 = 0;
$l12 = 0;
if (($l57)) { goto B1629; }
$l8 = namespace\__remu64($l59, $l37);
if ((($l8 !== 0))) { goto B1633; }
namespace\__copy($__bloodpdfEngineM, $l53, ($l7 + 10280) & 0xFFFFFFFF, 56);
namespace\__copy($__bloodpdfEngineM, $l52, ($l7 + 10224) & 0xFFFFFFFF, 48);
$l12 = $l36;
$l60 = $l30;
$l61 = $l29;
goto B1632;
B1633:
$l2 = ($l23 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l53, ($l2 + 4294967160) & 0xFFFFFFFF, 56);
namespace\__copy($__bloodpdfEngineM, $l52, ($l2 + 4294967216) & 0xFFFFFFFF, 48);
$l9 = ($l2 + 4294967288) & 0xFFFFFFFF;
$t342 = namespace\__loadI3216U($l9);
$t343 = namespace\__loadI328U((($l9 + 2) & 0xFFFFFFFF));
$l12 = $t342 | (($t343 << (16 & 31)) & 0xFFFFFFFF);
$l61 = (namespace\__loadI328U((($l2 + 4294967292) & 0xFFFFFFFF)));
$l60 = (namespace\__loadI328U((($l2 + 4294967291) & 0xFFFFFFFF)));
B1632:
namespace\__storeI3216($l7 + 5688, $l12);
namespace\__storeI328($l14, $l12 >> (16 & 31));
namespace\__storeI328($l7 + 5692, $l61);
namespace\__storeI328($l7 + 5691, $l60);
B1629:
$l62 = (\is_int($v64 = $l59 + 1) ? $v64 : namespace\__add64($l59, 1));
F1028::run(($l7 + 9944) & 0xFFFFFFFF, $l4, 47);
$l63 = 0;
$l64 = (namespace\__loadI64($l7 + 9960));
$l65 = (namespace\__loadI64($l7 + 9952));
$l66 = (namespace\__loadI32($l7 + 9944));
$l16 = 0;
$l11 = 0;
$l17 = 0;
$l67 = 0;
$l68 = 0;
$l1 = 0;
$l69 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l63 === $l65))) { goto B1599; }
namespace\__storeI64($l5, 0);
namespace\__storeI64($l5 + 8, 0);
namespace\__storeI32($l5 + 16, 0);
namespace\__storeI32($l7 + 10112, 1098060);
namespace\f934(($l7 + 9888) & 0xFFFFFFFF, ($l66 + (namespace\__mul32((($l63 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l70 = (\is_int($v64 = $l63 + 1) ? $v64 : namespace\__add64($l63, 1));
$l71 = (namespace\__loadI64($l7 + 9904));
$l72 = (namespace\__loadI64($l7 + 9896));
$l8 = $l72;
$l18 = (namespace\__loadI32($l7 + 9888));
$l4 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B1704; }
F887::run(($l7 + 224) & 0xFFFFFFFF, $l4);
$l15 = (namespace\__loadI64($l7 + 240));
namespace\__storeI64($l7 + 10072, $l15);
namespace\__storeI64($l7 + 10064, (namespace\__loadI64($l7 + 232)));
namespace\__storeI64($l7 + 10056, (namespace\__loadI64($l7 + 224)));
if (((((namespace\f66(($l7 + 10056) & 0xFFFFFFFF, 1240560)) & 1) === 0))) { goto B1715; }
if ((($l15 < 1))) { goto B1719; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B1719:
F1061::run(($l7 + 200) & 0xFFFFFFFF, $l4, 0);
$l2 = (int)(($l11 < 1));
$l11 = (namespace\__loadI64($l7 + 216));
$l16 = (namespace\__loadI64($l7 + 208));
$l9 = (namespace\__loadI32($l7 + 204));
$l10 = (namespace\__loadI32($l7 + 200));
if (($l2)) { goto B1734; }
namespace\f64($l46);
B1734:
namespace\__storeI64($l7 + 5680, $l11);
namespace\__storeI64($l7 + 5672, $l16);
namespace\__storeI32($l7 + 5668, $l9);
namespace\__storeI32($l7 + 5664, $l10);
goto B1697;
B1715:
$l2 = (F1062::run(($l7 + 10056) & 0xFFFFFFFF)) & 255;
if ((($l2 === 4))) { goto B1745; }
if ((((namespace\__loadI64($l7 + 10072)) < 1))) { goto B1750; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B1750:
$l9 = $l1 & 255;
$l1 = 2;
$t369 = $l9;
if ($t369 === 0) { goto B1759; } elseif ($t369 === 1) { goto B1758; } else { goto B1697; }
B1759:
$l12 = ((F1063::run($l2, $l2)) & 0xFFFFFFFF);
namespace\__storeI328($l14, $l12 >> (16 & 31));
namespace\__storeI3216($l7 + 5688, $l12);
$l1 = 1;
$l3 = $l2;
goto B1697;
B1758:
$l12 = ((F1063::run($l3, $l2)) & 0xFFFFFFFF);
namespace\__storeI328($l14, $l12 >> (16 & 31));
namespace\__storeI3216($l7 + 5688, $l12);
goto B1697;
B1745:
$l15 = (F1064::run(($l7 + 10056) & 0xFFFFFFFF));
if (((($l15 & 255) === 1))) { goto B1698; }
if (((namespace\f66(($l7 + 10056) & 0xFFFFFFFF, 1236720)) & 1)) { goto B1782; }
if (((((namespace\f66(($l7 + 10056) & 0xFFFFFFFF, 1236768)) & 1) === 0))) { goto B1781; }
B1782:
if ((((namespace\__loadI64($l7 + 10072)) < 1))) { goto B1790; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B1790:
$t380 = namespace\__loadI32($l0 + 3028);
F1065::run(($l7 + 9224) & 0xFFFFFFFF, $l4, $t380, $l6);
if ((((namespace\__loadI328U($l7 + 9224)) === 0))) { goto B1697; }
namespace\__copy($__bloodpdfEngineM, $l13, $l42, 56);
if (((($l17 & 255) !== 1))) { goto B1802; }
F545::run($l48);
B1802:
$l17 = 1;
namespace\__storeI328($l7 + 5496, 1);
namespace\__copy($__bloodpdfEngineM, $l47, ($l7 + 8824) & 0xFFFFFFFF, 63);
goto B1697;
B1781:
$l2 = (namespace\__loadI32($l0 + 3028));
F1066::run(($l7 + 9064) & 0xFFFFFFFF, $l4, $l2, $l6);
if ((((namespace\__loadI328U($l7 + 9064)) === 0))) { goto B1815; }
if ((((namespace\__loadI64($l7 + 10072)) < 1))) { goto B1819; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B1819:
namespace\__copy($__bloodpdfEngineM, $l13, $l39, 152);
if (((($l68 & 255) === 1))) { goto B1700; }
goto B1699;
B1815:
F1067::run(($l7 + 8984) & 0xFFFFFFFF, $l4, $l2, $l6);
if ((((namespace\__loadI328U($l7 + 8984)) === 0))) { goto B1831; }
if ((((namespace\__loadI64($l7 + 10072)) < 1))) { goto B1835; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B1835:
namespace\__copy($__bloodpdfEngineM, $l13, $l38, 72);
if (((($l67 & 255) === 1))) { goto B1702; }
goto B1701;
B1831:
if (($l34)) { goto B1851; }
$l9 = (F1068::run(($l7 + 10056) & 0xFFFFFFFF)) & 255;
if ((($l9 === 3))) { goto B1854; }
if ((((namespace\__loadI64($l7 + 10072)) < 1))) { goto B1859; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B1859:
$l2 = $l69 & 255;
if (($l2)) { goto B1865; }
namespace\__storeI328($l7 + 5691, $l9);
$l60 = $l9;
B1865:
namespace\__storeI328($l7 + 5692, $l9);
$l69 = ($l2 + 1) & 0xFFFFFFFF;
if (((($l69 & 255) !== $l69))) { goto B1703; }
$l61 = $l9;
goto B1697;
B1854:
$t402 = namespace\__loadI328U($l0 + 3119);
$l15 = (F1069::run($l4, $l2, $t402));
if (((($l15 & 255) !== 1))) { goto B1879; }
$l2 = (((($l15 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10072)) < 1))) { goto B1886; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B1886:
namespace\__storeI32($l0 + 3024, $l2);
goto B1697;
B1879:
$l2 = 1;
$l15 = (namespace\__loadI64($l7 + 10072));
$t408 = namespace\__loadI64($l7 + 10064);
$l9 = (int)(($l15 < -6917529027641081856));
$l73 = namespace\__add64((($l9) ? (((($l15 >> 56) & 255)) & 31) : $t408), -4);
if ((((2 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B1847; }
$t410 = namespace\__loadI32($l7 + 10056);
$l9 = ($l9) ? (($l7 + 10056) & 0xFFFFFFFF) : $t410;
$t411 = ($l73 & 0xFFFFFFFF);
if ($t411 === 0) { goto B1850; } elseif ($t411 === 1) { goto B1848; } elseif ($t411 === 2) { goto B1849; } else { goto B1850; }
B1851:
if ((((namespace\__loadI64($l7 + 10072)) < 1))) { goto B1697; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
goto B1697;
B1850:
if ((((namespace\__loadI32($l9)) !== 1701736302))) { goto B1847; }
if ((($l15 < 1))) { goto B1697; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
goto B1697;
B1849:
if (((namespace\f21($l9, 1055886, 6)))) { goto B1847; }
if ((($l15 < 1))) { goto B1697; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
goto B1697;
B1848:
if ((((namespace\f21($l9, 1059854, 5)) === 0))) { goto B1846; }
$l2 = (int)(((namespace\f21($l9, 1056042, 5)) !== 0));
B1847:
if ((($l15 < 1))) { goto B1936; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B1936:
if ((($l2 === 0))) { goto B1697; }
$t425 = namespace\__loadI32($l4);
$l15 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$l2 = (int)(($l15 < -6917529027641081856));
$t427 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
F92::run(($l7 + 10112) & 0xFFFFFFFF, ($l2) ? $l4 : $t425, ($l2) ? (((($l15 >> 56) & 255)) & 31) : $t427, 3932425071);
namespace\f187(($l7 + 10112) & 0xFFFFFFFF, 1094620, 1, 3932425071);
goto B1697;
B1846:
if ((($l15 < 1))) { goto B1697; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
goto B1697;
B1704:
namespace\f325($l18, $l72, $l71);
$l8 = (namespace\__loadI64($l7 + 10128));
$t430 = namespace\__loadI64($l7 + 10120);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t430) === 0))) { goto B1959; }
if (((((int)(($l63 === 0))) === 0))) { goto B1958; }
F1070::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF, $l6, 0.0);
if ((((namespace\__loadI64($l7 + 10128)) < 1))) { goto B1968; }
namespace\f64(($l7 + 10112) & 0xFFFFFFFF);
B1968:
namespace\__storeI64($l43, (namespace\__loadI64($l44)));
namespace\__storeI64($l43 + 8, (namespace\__loadI64($l44 + 8)));
namespace\__storeI64($l43 + 16, (namespace\__loadI64($l44 + 16)));
namespace\__storeI64($l7 + 10184, (namespace\__loadI64($l7 + 8840)));
namespace\__storeI64($l7 + 10176, (namespace\__loadI64($l7 + 8832)));
namespace\__storeI64($l7 + 10168, (namespace\__loadI64($l7 + 8824)));
namespace\__copy($__bloodpdfEngineM, $l52, ($l7 + 10168) & 0xFFFFFFFF, 48);
$l63 = $l70;
continue 2;
B1959:
$l63 = $l70;
if ((($l8 < 1))) { continue 2; }
namespace\f64(($l7 + 10112) & 0xFFFFFFFF);
$l63 = $l70;
continue 2;
B1958:
F1071::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 10128)) < 1))) { goto B1998; }
namespace\f64(($l7 + 10112) & 0xFFFFFFFF);
B1998:
namespace\__copy($__bloodpdfEngineM, $l53, ($l7 + 8824) & 0xFFFFFFFF, 56);
$l63 = $l70;
continue 2;
B1703:
namespace\f45(1966212535, 318);
namespace\__trap();
B1702:
F137::run($l50);
B1701:
$l67 = 1;
namespace\__storeI328($l7 + 5416, 1);
namespace\__copy($__bloodpdfEngineM, $l49, ($l7 + 8824) & 0xFFFFFFFF, 79);
goto B1697;
B1700:
F138::run(($l7 + 5256) & 0xFFFFFFFF);
B1699:
$l68 = 1;
namespace\__storeI328($l7 + 5256, 1);
namespace\__copy($__bloodpdfEngineM, $l51, ($l7 + 8824) & 0xFFFFFFFF, 159);
goto B1697;
B1698:
$l12 = (($l15 & 0xFFFFFFFF)) >> (8 & 31);
if ((((namespace\__loadI64($l7 + 10072)) < 1))) { goto B2026; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B2026:
namespace\__storeI328($l14, $l12 >> (16 & 31));
namespace\__storeI3216($l7 + 5688, $l12);
$l1 = 2;
B1697:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
break;
}
B1600:
namespace\f325($l56, $l55, $l54);
F139::run($l23, $l24, $l25);
goto B694;
B1599:
namespace\f325($l66, $l65, $l64);
$l4 = ((((int)((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l16) !== 0))) | ((int)((($l67 & 255) !== 0)))) | ((int)((($l68 & 255) !== 0)))) | ((int)((($l17 & 255) !== 0)));
if ((($l59 === 0))) { goto B2051; }
if ((($l4 === 0))) { goto B2050; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 8384) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, 440);
namespace\__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 440);
$t448 = namespace\f74($l35, 440, 3932425071);
namespace\__copy($__bloodpdfEngineM, $t448, ($l7 + 8384) & 0xFFFFFFFF, 440);
$l59 = $l62;
continue 1;
B2051:
if (($l57 | $l4)) { goto B2049; }
F1072::run(($l7 + 5256) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 440);
$l59 = $l62;
continue 1;
B2050:
F1072::run(($l7 + 5256) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 440);
$l59 = $l62;
continue 1;
B2049:
$l8 = (namespace\__loadI64($l46));
namespace\__storeI64($l46, 0);
$l11 = (namespace\__loadI64($l46 + 8));
namespace\__storeI64($l46 + 8, 0);
$l15 = (namespace\__loadI64($l46 + 16));
namespace\__storeI64($l46 + 16, 0);
namespace\__storeI64($l7 + 9848, $l15);
namespace\__storeI64($l7 + 9840, $l11);
namespace\__storeI64($l7 + 9832, $l8);
if ((((namespace\__loadI64($l0 + 2520)) < 1))) { goto B2087; }
namespace\f64($l33);
B2087:
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l7 + 9848)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l7 + 9840)));
namespace\__storeI64($l33, (namespace\__loadI64($l7 + 9832)));
namespace\__copy($__bloodpdfEngineM, ($l7 + 8824) & 0xFFFFFFFF, $l50, 80);
namespace\__fill($__bloodpdfEngineM, $l50, 0, 80);
if ((((namespace\__loadI328U($l28)) !== 1))) { goto B2101; }
F137::run($l28);
B2101:
namespace\__copy($__bloodpdfEngineM, $l28, ($l7 + 8824) & 0xFFFFFFFF, 80);
namespace\__copy($__bloodpdfEngineM, ($l7 + 8824) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, 160);
namespace\__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 160);
if ((((namespace\__loadI328U($l31)) !== 1))) { goto B2110; }
F138::run($l31);
B2110:
namespace\__copy($__bloodpdfEngineM, $l31, ($l7 + 8824) & 0xFFFFFFFF, 160);
namespace\__copy($__bloodpdfEngineM, ($l7 + 8824) & 0xFFFFFFFF, $l48, 64);
namespace\__fill($__bloodpdfEngineM, $l48, 0, 64);
if ((((namespace\__loadI328U($l32)) !== 1))) { goto B2119; }
F545::run($l32);
B2119:
namespace\__copy($__bloodpdfEngineM, $l32, ($l7 + 8824) & 0xFFFFFFFF, 64);
namespace\__copy($__bloodpdfEngineM, $l27, $l52, 48);
namespace\__copy($__bloodpdfEngineM, $l26, $l53, 56);
namespace\__storeI328($l58, $l12 >> (16 & 31));
namespace\__storeI3216($l0 + 3032, $l12);
namespace\__storeI328($l0 + 3110, $l60);
namespace\__storeI328($l0 + 3109, $l61);
$l59 = $l62;
continue 1;
}
B1245:
if ((($l11 !== 4))) { goto B1153; }
if ((((namespace\__loadI32($l14)) === 1869903201))) { goto B1152; }
goto B99;
B1244:
$l8 = (\is_int($v64 = $l11 + -11) ? $v64 : namespace\__add64($l11, -11));
if ((((2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B99; }
$t468 = ($l8 & 0xFFFFFFFF);
if ($t468 === 0) { goto B1150; } elseif ($t468 === 1) { goto B99; } elseif ($t468 === 2) { goto B1151; } else { goto B1150; }
B1243:
if ((($l11 !== 6))) { goto B2149; }
if (((namespace\f21($l14, 1056004, 6)))) { goto B2149; }
$t472 = namespace\__loadI32($l0 + 2672);
$t473 = namespace\__loadI64($l0 + 2680);
$t474 = namespace\__loadI64($l0 + 2688);
F1000::run($t472, $t473, $t474);
namespace\__zero24($l0 + 2672);
goto B100;
B2149:
namespace\__zero24($l7 + 8384);
F1028::run(($l7 + 9224) & 0xFFFFFFFF, $l3, 44);
$l9 = ($l7 + 5264) & 0xFFFFFFFF;
$l70 = (namespace\__loadI64($l7 + 9240));
$l71 = (namespace\__loadI64($l7 + 9232));
$l8 = $l71;
$l1 = (namespace\__loadI32($l7 + 9224));
$l4 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B2184; }
namespace\f934(($l7 + 10280) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 10296));
$l2 = (namespace\__loadI32($l7 + 10280));
$l15 = (namespace\__loadI64($l7 + 10288));
if (((((int)(($l15 === 0))) === 0))) { goto B2192; }
namespace\f325($l2, 0, $l11);
goto B2179;
B2192:
F1073::run(($l7 + 5256) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI328U($l7 + 5256)) === 0))) { goto B2205; }
$l16 = (namespace\__loadI64($l7 + 5280));
$t486 = namespace\__loadI64($l7 + 5272);
if (((((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t486) !== 4))) { goto B2209; }
if ((($l15 === 1))) { goto B2201; }
F887::run(($l7 + 2968) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$l10 = (namespace\__loadI32($l7 + 2968));
$l12 = (namespace\__loadI32($l7 + 2972));
$l63 = (namespace\__loadI64($l7 + 2976));
$l16 = (namespace\__loadI64($l7 + 2984));
namespace\f325($l2, $l15, $l11);
namespace\__storeI64($l7 + 8840, $l16);
namespace\__storeI64($l7 + 8832, $l63);
namespace\__storeI32($l7 + 8828, $l12);
namespace\__storeI32($l7 + 8824, $l10);
$l2 = (int)(($l16 < -6917529027641081856));
$l11 = namespace\__add64((($l2) ? (((($l16 >> 56) & 255)) & 31) : $l63), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B2202; }
$l2 = ($l2) ? (($l7 + 8824) & 0xFFFFFFFF) : $l10;
$t494 = ($l11 & 0xFFFFFFFF);
if ($t494 === 0) { goto B2203; } elseif ($t494 === 1) { goto B2204; } else { goto B2203; }
B2209:
if ((($l16 < 1))) { goto B2205; }
namespace\f64($l9);
B2205:
namespace\f325($l2, $l15, $l11);
goto B2179;
B2204:
if (((namespace\f21($l2, 1057309, 3)))) { goto B2202; }
$l10 = 0;
if ((($l16 < 1))) { goto B2180; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
goto B2180;
B2203:
if ((((namespace\__loadI3216U($l2)) === 28271))) { goto B2181; }
B2202:
$l11 = (F1033::run(($l7 + 8824) & 0xFFFFFFFF));
$l2 = (((($l11 >> 32) & 4294967295)) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 8840)) >= 1))) { goto B2183; }
goto B2182;
B2201:
namespace\f325($l2, 1, $l11);
$l10 = 1;
goto B2180;
B2184:
namespace\f325($l1, $l71, $l70);
$l4 = (namespace\__loadI32($l7 + 8384));
$l8 = (namespace\__loadI64($l7 + 8392));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B2280; }
$l11 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$t508 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l11 < -6917529027641081856));
if ((((($l2) ? (((($l11 >> 56) & 255)) & 31) : $t508) !== 4))) { goto B2278; }
$t510 = namespace\__loadI32($l4);
$l2 = ($l2) ? $l4 : $t510;
if ((((namespace\__loadI32($l2)) !== 1836412532))) { goto B2289; }
namespace\__storeI328($l0 + 3103, (int)(((namespace\__loadI32((($l4 + 24) & 0xFFFFFFFF))) !== 0)));
B2289:
if ((((namespace\__loadI32($l2)) !== 1667330662))) { goto B2279; }
if ((((namespace\__loadI32((($l4 + 24) & 0xFFFFFFFF))) === 0))) { goto B2279; }
namespace\__storeI328($l0 + 3103, 2);
goto B2278;
B2280:
$t518 = namespace\__loadI32($l0 + 2672);
$t519 = namespace\__loadI64($l0 + 2680);
$t520 = namespace\__loadI64($l0 + 2688);
F1000::run($t518, $t519, $t520);
namespace\__storeI64($l0 + 2688, (namespace\__loadI64($l7 + 8400)));
namespace\__storeI64($l0 + 2680, (namespace\__loadI64($l7 + 8392)));
namespace\__storeI64($l0 + 2672, (namespace\__loadI64($l7 + 8384)));
goto B100;
B2279:
if ((((namespace\__loadI32($l2)) === 1634167148))) { goto B2319; }
if ((((namespace\__loadI32($l2)) !== 1885564275))) { goto B2278; }
namespace\__storeI328($l0 + 3101, (int)(((namespace\__loadI32((($l4 + 24) & 0xFFFFFFFF))) !== 0)));
goto B2278;
B2319:
namespace\__storeI328($l0 + 3102, (int)(((namespace\__loadI32((($l4 + 24) & 0xFFFFFFFF))) === 0)));
B2278:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
B2183:
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B2182:
$l10 = ((($l11 & 255) === 0)) ? 1 : $l2;
goto B2180;
B2181:
$l10 = 1;
if ((($l16 < 1))) { goto B2180; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B2180:
$l2 = (F68::run(($l7 + 8384) & 0xFFFFFFFF, 32, 2145620787));
namespace\__storeI32($l2 + 24, $l10);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l2, (namespace\__loadI64($l9)));
B2179:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B1242:
$l8 = (\is_int($v64 = $l11 + -3) ? $v64 : namespace\__add64($l11, -3));
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B99; }
$t536 = ($l8 & 0xFFFFFFFF);
if ($t536 === 0) { goto B1145; } elseif ($t536 === 1) { goto B1144; } else { goto B1145; }
B1241:
if ((($l11 === 6))) { goto B1137; }
if ((($l11 === 12))) { goto B1138; }
goto B1136;
B1240:
$t540 = (namespace\f63(1220344, $l4));
if ($t540 === 0) { goto B1133; } elseif ($t540 === 1) { goto B1134; } else { goto B99; }
B1239:
F1074::run(($l7 + 3592) & 0xFFFFFFFF, $l3);
$l15 = (namespace\__loadI64($l7 + 3608));
$l8 = (namespace\__loadI64($l7 + 3600));
$l4 = (namespace\__loadI32($l7 + 3592));
if ((((namespace\__loadI328U($l7 + 3616)) === 0))) { goto B1132; }
$l2 = (namespace\__loadI32($l7 + 3596));
$t547 = namespace\__loadI32($l0 + 2600);
$t548 = namespace\__loadI64($l0 + 2608);
$t549 = namespace\__loadI64($l0 + 2616);
F876::run($t547, $t548, $t549);
namespace\__storeI64($l0 + 2616, $l15);
namespace\__storeI64($l0 + 2608, $l8);
namespace\__storeI32($l0 + 2604, $l2);
namespace\__storeI32($l0 + 2600, $l4);
goto B100;
B1238:
$t551 = (namespace\f63(1219576, $l4));
if ($t551 === 0) { goto B1128; } elseif ($t551 === 1) { goto B1129; } elseif ($t551 === 2) { goto B1130; } else { goto B99; }
B1237:
$t553 = (namespace\f63(1220056, $l4));
if ($t553 === 0) { goto B1125; } elseif ($t553 === 1) { goto B1126; } elseif ($t553 === 2) { goto B1127; } else { goto B99; }
B1236:
namespace\f934(($l7 + 3624) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 3632));
if (((((int)(($l11 === 0))) === 0))) { goto B1124; }
$t556 = namespace\__loadI32($l7 + 3624);
$t557 = namespace\__loadI64($l7 + 3640);
namespace\f325($t556, 0, $t557);
goto B99;
B1235:
$l4 = (F1075::run($l4)) & 255;
if ((($l4 === 16))) { goto B99; }
namespace\__storeI328($l0 + 3044, $l4);
goto B100;
B1234:
$t560 = namespace\__loadI32($l0 + 3028);
F1076::run(($l7 + 3696) & 0xFFFFFFFF, $l3, $t560, $l6);
if ((((namespace\__loadI328U($l7 + 3696)) === 0))) { goto B99; }
$l4 = ($l0 + 1928) & 0xFFFFFFFF;
$l2 = ($l7 + 3704) & 0xFFFFFFFF;
if (((((int)(((namespace\__loadI64($l0 + 1944)) === 0))) === 0))) { goto B1122; }
goto B1121;
B1233:
namespace\f934(($l7 + 3728) & 0xFFFFFFFF, $l4);
$l1 = (namespace\__loadI32($l7 + 3728));
$l11 = (namespace\__loadI64($l7 + 3736));
if ((!namespace\__ltu64(((\is_int($v64 = $l11 + -3) ? $v64 : namespace\__add64($l11, -3))), -2))) { goto B1120; }
$t568 = namespace\__loadI64($l7 + 3744);
namespace\f325($l1, $l11, $t568);
goto B99;
B1232:
namespace\f65(($l7 + 2824) & 0xFFFFFFFF, $l3);
$l15 = (namespace\__loadI64($l7 + 2840));
namespace\__storeI64($l7 + 5272, $l15);
namespace\__storeI64($l7 + 5264, (namespace\__loadI64($l7 + 2832)));
namespace\__storeI64($l7 + 5256, (namespace\__loadI64($l7 + 2824)));
F887::run(($l7 + 2800) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2816));
$l11 = (namespace\__loadI64($l7 + 2808));
$l2 = (namespace\__loadI32($l7 + 2804));
$l4 = (namespace\__loadI32($l7 + 2800));
if ((($l15 < 1))) { goto B2466; }
namespace\f64(($l7 + 5256) & 0xFFFFFFFF);
B2466:
namespace\__storeI32($l7 + 8388, $l2);
namespace\__storeI32($l7 + 8384, $l4);
namespace\__storeI64($l7 + 8400, $l8);
namespace\__storeI64($l7 + 8392, $l11);
$l2 = (int)(($l8 < -6917529027641081856));
if ((((($l2) ? (((($l8 >> 56) & 255)) & 31) : $l11) !== 4))) { goto B2476; }
if ((((namespace\__loadI32((($l2) ? (($l7 + 8384) & 0xFFFFFFFF) : $l4))) !== 1701736302))) { goto B2476; }
$l4 = 0;
if ((($l8 >= 1))) { goto B2484; }
goto B2475;
B2484:
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
goto B2475;
B2476:
namespace\f934(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B2493; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B2493:
$l4 = (namespace\__loadI32($l7 + 8824));
$l8 = (namespace\__loadI64($l7 + 8832));
if ((namespace\__ltu64(((\is_int($v64 = $l8 + -4) ? $v64 : namespace\__add64($l8, -4))), -3))) { goto B1119; }
F1077::run(($l7 + 2784) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 2784)) !== 1))) { goto B1119; }
$l15 = (namespace\__loadI64($l7 + 2792));
$l11 = $l15;
if ((!((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2511; }
F1077::run(($l7 + 2768) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 2768)) !== 1))) { goto B1119; }
$l11 = (namespace\__loadI64($l7 + 2776));
if ((($l8 !== 3))) { goto B2511; }
F1077::run(($l7 + 2752) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2752));
$t594 = namespace\__loadI64($l7 + 8840);
namespace\f325($l4, 3, $t594);
$l4 = 1;
if ((($l8 !== 1))) { goto B99; }
goto B2475;
B2511:
$t596 = namespace\__loadI64($l7 + 8840);
namespace\f325($l4, $l8, $t596);
$l4 = 1;
B2475:
namespace\__storeI64($l0 + 976, $l11);
namespace\__storeI64($l0 + 968, $l15);
$l9 = 1;
namespace\__storeI328($l0 + 960, 1);
namespace\__storeI328($l0 + 952, $l4);
goto B99;
B1231:
namespace\__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 48);
namespace\f65(($l7 + 2728) & 0xFFFFFFFF, $l3);
$l15 = (namespace\__loadI64($l7 + 2744));
namespace\__storeI64($l7 + 8400, $l15);
namespace\__storeI64($l7 + 8392, (namespace\__loadI64($l7 + 2736)));
namespace\__storeI64($l7 + 8384, (namespace\__loadI64($l7 + 2728)));
F887::run(($l7 + 2704) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2720));
$l11 = (namespace\__loadI64($l7 + 2712));
$l2 = (namespace\__loadI32($l7 + 2708));
$l4 = (namespace\__loadI32($l7 + 2704));
if ((($l15 < 1))) { goto B2561; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B2561:
namespace\__storeI32($l7 + 8828, $l2);
namespace\__storeI32($l7 + 8824, $l4);
namespace\__storeI64($l7 + 8840, $l8);
namespace\__storeI64($l7 + 8832, $l11);
$l2 = (int)(($l8 < -6917529027641081856));
if ((((($l2) ? (((($l8 >> 56) & 255)) & 31) : $l11) !== 4))) { goto B2571; }
if ((((namespace\__loadI32((($l2) ? (($l7 + 8824) & 0xFFFFFFFF) : $l4))) !== 1701736302))) { goto B2571; }
$l4 = 0;
$l2 = 2;
if ((($l8 >= 1))) { goto B2580; }
goto B2570;
B2580:
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
goto B2570;
B2571:
namespace\f934(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 8840)) < 1))) { goto B2589; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B2589:
$l4 = (namespace\__loadI32($l7 + 9224));
$l11 = (namespace\__loadI64($l7 + 9232));
$l8 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if ((((3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2601; }
$t614 = ($l8 & 0xFFFFFFFF);
if ($t614 === 0) { goto B2608; } elseif ($t614 === 1) { goto B2607; } elseif ($t614 === 2) { goto B2601; } elseif ($t614 === 3) { goto B2600; } else { goto B2608; }
B2608:
F886::run(($l7 + 2608) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 2616));
$l11 = (namespace\__loadI64($l7 + 2608));
$t617 = namespace\__loadI64($l7 + 9240);
namespace\f325($l4, 1, $t617);
if ((($l11 !== 1))) { goto B103; }
$l4 = 1;
$l2 = 2;
goto B2570;
B2607:
$l2 = ($l7 + 5280) & 0xFFFFFFFF;
if (((((namespace\f365(1235816, $l4)) & 1) === 0))) { goto B2628; }
$l8 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 5272, $l8);
namespace\__storeI64($l7 + 5264, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 5256, (namespace\__loadI64($l4)));
if ((($l8 > 0))) { goto B2640; }
if ((($l8 !== -5764607523034234880))) { goto B2639; }
B2640:
namespace\f73(($l7 + 5256) & 0xFFFFFFFF);
B2639:
namespace\__storeI64($l2 + 16, (namespace\__loadI64((($l4 + 40) & 0xFFFFFFFF))));
namespace\__storeI64($l2 + 8, (namespace\__loadI64((($l4 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l2, (namespace\__loadI64((($l4 + 24) & 0xFFFFFFFF))));
$l8 = (namespace\__loadI64($l7 + 5296));
if ((($l8 > 0))) { goto B2627; }
if ((($l8 === -5764607523034234880))) { goto B2627; }
goto B2626;
B2628:
$l9 = ($l4 + 24) & 0xFFFFFFFF;
if (((((namespace\f365(1235816, $l9)) & 1) === 0))) { goto B2599; }
$l8 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l7 + 5272, $l8);
namespace\__storeI64($l7 + 5264, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l7 + 5256, (namespace\__loadI64($l9)));
if ((($l8 > 0))) { goto B2674; }
if ((($l8 !== -5764607523034234880))) { goto B2673; }
B2674:
namespace\f73(($l7 + 5256) & 0xFFFFFFFF);
B2673:
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l2, (namespace\__loadI64($l4)));
$l8 = (namespace\__loadI64($l7 + 5296));
if ((($l8 > 0))) { goto B2627; }
if ((($l8 !== -5764607523034234880))) { goto B2626; }
B2627:
namespace\f73($l2);
B2626:
$t645 = namespace\__loadI64($l7 + 9240);
namespace\f325($l4, 2, $t645);
namespace\__storeI32($l7 + 10224, (namespace\__loadI32($l7 + 5256)));
namespace\__storeI64($l7 + 10280, (namespace\__loadI64($l2)));
namespace\__storeI64($l7 + 10288, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l7 + 10296, (namespace\__loadI64($l2 + 16)));
$l16 = (namespace\__loadI64($l7 + 5264));
$l11 = (namespace\__loadI64($l7 + 5272));
F886::run(($l7 + 2624) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2632));
$l15 = (namespace\__loadI64($l7 + 2624));
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B2716; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B2716:
if ((($l15 !== 1))) { goto B2722; }
$l4 = (int)(($l11 < -6917529027641081856));
$l15 = ($l4) ? (((($l11 >> 56) & 255)) & 31) : $l16;
if ((($l15 !== 1))) { goto B2725; }
$t658 = namespace\__loadI32($l7 + 10224);
if ((((namespace\__loadI328U((($l4) ? (($l7 + 10224) & 0xFFFFFFFF) : $t658))) !== 122))) { goto B2725; }
$l4 = 1;
$l2 = 2;
if ((($l11 < 1))) { goto B2597; }
namespace\f64(($l7 + 5256) & 0xFFFFFFFF);
goto B2570;
B2725:
$l4 = 0;
$l19 = (F219::run((\unpack('e', \pack('q', $l8))[1]) * (0.017453292519943295)));
if ((($l15 !== 1))) { goto B2744; }
$t664 = namespace\__loadI32($l7 + 10224);
$l4 = (int)(((namespace\__loadI328U(((($l11 < -6917529027641081856)) ? (($l7 + 10224) & 0xFFFFFFFF) : $t664))) === 120));
B2744:
if ((($l11 < 1))) { goto B2751; }
namespace\f64(($l7 + 5256) & 0xFFFFFFFF);
B2751:
$l20 = ($l4) ? $l19 : (1.0);
$l8 = ($l4) ? 4607182418800017408 : (\unpack('q', \pack('e', $l19))[1]);
$l2 = 1;
$l4 = 1;
goto B2570;
B2722:
if ((($l11 < 1))) { goto B103; }
namespace\f64(($l7 + 5256) & 0xFFFFFFFF);
goto B103;
B2601:
$t668 = namespace\__loadI64($l7 + 9240);
namespace\f325($l4, $l11, $t668);
goto B103;
B2600:
F890::run(($l7 + 2688) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 2688)) === 1))) { goto B2598; }
$t671 = namespace\__loadI64($l7 + 9240);
namespace\f325($l4, 4, $t671);
goto B103;
B2599:
$t672 = namespace\__loadI64($l7 + 9240);
namespace\f325($l4, 2, $t672);
goto B103;
B2598:
$l11 = (namespace\__loadI64($l7 + 2696));
F890::run(($l7 + 2672) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 2672)) === 1))) { goto B2786; }
$t676 = namespace\__loadI64($l7 + 9240);
namespace\f325($l4, 4, $t676);
goto B103;
B2786:
$l15 = (namespace\__loadI64($l7 + 2680));
F890::run(($l7 + 2656) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 2656)) !== 1))) { goto B2798; }
$l20 = (namespace\__loadF64($l7 + 2664));
F886::run(($l7 + 2640) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$l19 = (namespace\__loadF64($l7 + 2648));
$l8 = (namespace\__loadI64($l7 + 2640));
$t683 = namespace\__loadI64($l7 + 9240);
namespace\f325($l4, 4, $t683);
if ((($l8 === 1))) { goto B2797; }
goto B103;
B2798:
$t685 = namespace\__loadI64($l7 + 9240);
namespace\f325($l4, 4, $t685);
goto B103;
B2797:
$l8 = 0;
$l4 = 1;
$l2 = 2;
if (((($l11 & 9223372036854775807) !== 0))) { goto B2597; }
if (((($l15 & 9223372036854775807) !== 0))) { goto B2597; }
if ((($l20 == (0.0)))) { goto B2597; }
$l8 = \unpack('q', \pack('e', ((($l20 < (0.0))) ? (-$l19) : $l19)))[1];
goto B2570;
B2597:
B2570:
namespace\__storeF64($l0 + 912, $l20);
namespace\__storeI64($l0 + 904, $l8);
namespace\__storeI328($l0 + 896, $l2);
namespace\__storeI328($l0 + 888, $l4);
goto B100;
B1230:
namespace\f65(($l7 + 2584) & 0xFFFFFFFF, $l3);
$l11 = (namespace\__loadI64($l7 + 2600));
namespace\__storeI64($l7 + 8400, $l11);
namespace\__storeI64($l7 + 8392, (namespace\__loadI64($l7 + 2592)));
namespace\__storeI64($l7 + 8384, (namespace\__loadI64($l7 + 2584)));
F887::run(($l7 + 2560) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2576));
namespace\__storeI64($l7 + 8840, $l8);
$l15 = (namespace\__loadI64($l7 + 2568));
namespace\__storeI64($l7 + 8832, $l15);
namespace\__storeI32($l7 + 8828, (namespace\__loadI32($l7 + 2564)));
$l2 = (namespace\__loadI32($l7 + 2560));
namespace\__storeI32($l7 + 8824, $l2);
$l4 = 0;
$l9 = (int)(($l8 < -6917529027641081856));
if ((((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l15) !== 4))) { goto B2859; }
$l4 = (int)(((namespace\__loadI32((($l9) ? (($l7 + 8824) & 0xFFFFFFFF) : $l2))) === 1701736302));
B2859:
if ((($l8 < 1))) { goto B2866; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B2866:
if ((($l4 === 0))) { goto B2873; }
$l4 = 0;
if ((($l11 >= 1))) { goto B2877; }
goto B2872;
B2877:
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
goto B2872;
B2873:
namespace\f934(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
if ((($l11 < 1))) { goto B2886; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B2886:
$l11 = (namespace\__loadI64($l7 + 9240));
$l4 = (namespace\__loadI32($l7 + 9224));
$l8 = (namespace\__loadI64($l7 + 9232));
if ((!namespace\__ltu64(-4, ((\is_int($v64 = $l8 + -4) ? $v64 : namespace\__add64($l8, -4)))))) { goto B2871; }
F892::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B2871; }
$l21 = (namespace\__loadF64($l7 + 5264));
$l19 = 0.0;
$l20 = 0.0;
$l2 = (namespace\__loadI328U($l7 + 5280));
$t710 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ($t710 === 0) { goto B2907; } elseif ($t710 === 1) { goto B2908; } elseif ($t710 === 2) { goto B2908; } else { goto B2871; }
B2908:
$l20 = (namespace\__loadF64($l7 + 5272));
B2907:
$l74 = (($l2 === 2)) ? (0.0) : $l21;
$l21 = 0.0;
if ((($l8 === 1))) { goto B2919; }
F892::run(($l7 + 5256) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B2871; }
$l19 = (namespace\__loadF64($l7 + 5264));
$l21 = 0.0;
$l2 = (namespace\__loadI328U($l7 + 5280));
$t717 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ($t717 === 0) { goto B2929; } elseif ($t717 === 1) { goto B2930; } elseif ($t717 === 2) { goto B2930; } else { goto B2871; }
B2930:
$l21 = (namespace\__loadF64($l7 + 5272));
B2929:
$l19 = (($l2 === 2)) ? (0.0) : $l19;
if ((($l8 !== 3))) { goto B2919; }
F892::run(($l7 + 5256) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF, $l6);
namespace\f325($l4, 3, $l11);
$l4 = 1;
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B103; }
if ((((namespace\__loadI328U($l7 + 5280)) !== 1))) { goto B103; }
goto B2872;
B2919:
namespace\f325($l4, $l8, $l11);
$l4 = 1;
B2872:
namespace\__storeF64($l0 + 864, $l21);
namespace\__storeF64($l0 + 856, $l20);
namespace\__storeF64($l0 + 848, $l19);
namespace\__storeF64($l0 + 840, $l74);
namespace\__storeI328($l0 + 832, 0);
namespace\__storeI328($l0 + 824, $l4);
goto B100;
B2871:
namespace\f325($l4, $l8, $l11);
goto B103;
B1229:
F1078::run(($l7 + 2544) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI64($l7 + 2544)) !== 1))) { goto B99; }
namespace\__storeI64($l0 + 2960, (namespace\__loadI64($l7 + 2552)));
goto B100;
B1228:
$t728 = (namespace\f63(1220392, $l4));
if ($t728 === 0) { goto B1115; } elseif ($t728 === 1) { goto B1115; } elseif ($t728 === 2) { goto B1116; } elseif ($t728 === 3) { goto B1116; } else { goto B99; }
B1227:
namespace\f934(($l7 + 3776) & 0xFFFFFFFF, $l4);
$l10 = (namespace\__loadI32($l7 + 3776));
$l15 = (namespace\__loadI64($l7 + 3784));
if (((((int)(($l15 === 0))) === 0))) { goto B1113; }
$t732 = namespace\__loadI64($l7 + 3792);
namespace\f325($l10, 0, $t732);
goto B99;
B1226:
F1028::run(($l7 + 3896) & 0xFFFFFFFF, $l3, 47);
$l4 = (namespace\__loadI32($l7 + 3896));
$l8 = (namespace\__loadI64($l7 + 3904));
if ((!namespace\__ltu64(((\is_int($v64 = $l8 + -3) ? $v64 : namespace\__add64($l8, -3))), -2))) { goto B1112; }
$t736 = namespace\__loadI64($l7 + 3912);
namespace\f325($l4, $l8, $t736);
goto B99;
B1225:
if ((($l11 === 4))) { goto B1111; }
goto B1110;
B1224:
$t739 = (namespace\f63(1220296, $l4));
if ($t739 === 0) { goto B1107; } elseif ($t739 === 1) { goto B1108; } elseif ($t739 === 2) { goto B1109; } else { goto B99; }
B1223:
$t741 = (namespace\f63(1220272, $l4));
if ($t741 === 0) { goto B1104; } elseif ($t741 === 1) { goto B1105; } else { goto B99; }
B1222:
$t743 = (namespace\f63(1220416, $l4));
if ($t743 === 0) { goto B1102; } elseif ($t743 === 1) { goto B1103; } else { goto B99; }
B1221:
$t745 = (namespace\f63(1220536, $l4));
if ($t745 === 0) { goto B1100; } elseif ($t745 === 1) { goto B1101; } else { goto B99; }
B1220:
$l9 = (F1079::run($l0, $l4, $l3, 0, $l6));
goto B99;
B1219:
$t748 = (namespace\f63(1220320, $l4));
if ($t748 === 0) { goto B1098; } elseif ($t748 === 1) { goto B1099; } else { goto B99; }
B1218:
namespace\f934(($l7 + 4024) & 0xFFFFFFFF, $l4);
$l4 = (namespace\__loadI32($l7 + 4024));
$l8 = (namespace\__loadI64($l7 + 4032));
if ((!namespace\__ltu64(((\is_int($v64 = $l8 + -3) ? $v64 : namespace\__add64($l8, -3))), -2))) { goto B1097; }
$t752 = namespace\__loadI64($l7 + 4040);
namespace\f325($l4, $l8, $t752);
goto B99;
B1217:
namespace\f65(($l7 + 2360) & 0xFFFFFFFF, $l3);
namespace\__storeI64($l7 + 5272, (namespace\__loadI64($l7 + 2376)));
namespace\__storeI64($l7 + 5264, (namespace\__loadI64($l7 + 2368)));
namespace\__storeI64($l7 + 5256, (namespace\__loadI64($l7 + 2360)));
F887::run(($l7 + 2336) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2352));
namespace\__storeI64($l7 + 8400, $l8);
namespace\__storeI64($l7 + 8392, (namespace\__loadI64($l7 + 2344)));
namespace\__storeI64($l7 + 8384, (namespace\__loadI64($l7 + 2336)));
$l4 = (namespace\f322(($l7 + 8384) & 0xFFFFFFFF, 1221528));
if ((($l8 < 1))) { goto B3057; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B3057:
if (((($l4 & 1) === 0))) { goto B3063; }
F1028::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, 47);
if ((((namespace\__loadI64($l7 + 5272)) < 1))) { goto B3067; }
namespace\f64(($l7 + 5256) & 0xFFFFFFFF);
B3067:
$l4 = (namespace\__loadI32($l7 + 8824));
$l8 = (namespace\__loadI64($l7 + 8832));
if ((($l8 === 2))) { goto B3062; }
$t767 = namespace\__loadI64($l7 + 8840);
namespace\f325($l4, $l8, $t767);
goto B1185;
B3063:
if ((((namespace\__loadI64($l7 + 5272)) < 1))) { goto B3083; }
namespace\f64(($l7 + 5256) & 0xFFFFFFFF);
B3083:
$l9 = 0;
if (((((F1080::run($l0, $l3, $l6)) & 1) === 0))) { goto B99; }
namespace\__storeI328($l0 + 3093, 0);
$l4 = ($l0 + 2216) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2232)) === 0))) { goto B3095; }
namespace\f85((namespace\__loadI6432U($l4)));
B3095:
namespace\__zero24($l4);
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2256)) === 0))) { goto B3106; }
namespace\f85((namespace\__loadI6432U($l4)));
B3106:
namespace\__zero24($l4);
goto B1140;
B3062:
namespace\f65(($l7 + 2312) & 0xFFFFFFFF, $l4);
namespace\__storeI64($l7 + 9240, (namespace\__loadI64($l7 + 2328)));
namespace\__storeI64($l7 + 9232, (namespace\__loadI64($l7 + 2320)));
namespace\__storeI64($l7 + 9224, (namespace\__loadI64($l7 + 2312)));
namespace\f65(($l7 + 2288) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
namespace\__storeI64($l7 + 10296, (namespace\__loadI64($l7 + 2304)));
namespace\__storeI64($l7 + 10288, (namespace\__loadI64($l7 + 2296)));
namespace\__storeI64($l7 + 10280, (namespace\__loadI64($l7 + 2288)));
$t784 = namespace\__loadI64($l7 + 8840);
namespace\f325($l4, 2, $t784);
F887::run(($l7 + 2264) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2280));
namespace\__storeI64($l7 + 10240, $l8);
namespace\__storeI64($l7 + 10232, (namespace\__loadI64($l7 + 2272)));
namespace\__storeI64($l7 + 10224, (namespace\__loadI64($l7 + 2264)));
F887::run(($l7 + 2240) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 2256));
namespace\__storeI64($l7 + 10184, $l11);
namespace\__storeI64($l7 + 10176, (namespace\__loadI64($l7 + 2248)));
namespace\__storeI64($l7 + 10168, (namespace\__loadI64($l7 + 2240)));
$t791 = namespace\__loadI32($l0 + 2168);
$t792 = namespace\__loadI64($l0 + 2176);
$t793 = namespace\__loadI64($l0 + 2184);
F1081::run($t791, $t792, $t793);
namespace\__zero24($l0 + 2168);
if (((((namespace\f322(($l7 + 10224) & 0xFFFFFFFF, 1221528)) & 1) === 0))) { goto B3157; }
if ((($l11 < 1))) { goto B3161; }
namespace\f64(($l7 + 10168) & 0xFFFFFFFF);
B3161:
$l4 = (namespace\f322(($l7 + 10224) & 0xFFFFFFFF, 1221504));
if ((($l8 < 1))) { goto B3168; }
namespace\f64(($l7 + 10224) & 0xFFFFFFFF);
B3168:
namespace\__storeI328($l0 + 3093, ($l4 & 1) ? 2 : 0);
namespace\__storeI64($l7 + 10112, 0);
namespace\__storeI64($l7 + 10120, 0);
namespace\__storeI64($l7 + 10128, 0);
namespace\f934(($l7 + 10056) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B3178; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B3178:
$l16 = (namespace\__loadI64($l7 + 10072));
$l63 = (namespace\__loadI64($l7 + 10064));
$l11 = $l63;
$l12 = (namespace\__loadI32($l7 + 10056));
$l4 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B3196; }
F887::run(($l7 + 2168) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 2184));
namespace\__storeI64($l7 + 10072, $l8);
$l15 = (namespace\__loadI64($l7 + 2176));
namespace\__storeI64($l7 + 10064, $l15);
namespace\__storeI32($l7 + 10060, (namespace\__loadI32($l7 + 2172)));
$l9 = (namespace\__loadI32($l7 + 2168));
namespace\__storeI32($l7 + 10056, $l9);
$l2 = 1;
$l10 = (int)(($l8 < -6917529027641081856));
$l15 = namespace\__add64((($l10) ? (((($l8 >> 56) & 255)) & 31) : $l15), -5);
if ((((4 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B3195; }
$t810 = ($l15 & 0xFFFFFFFF);
if ($t810 === 0) { goto B3217; } elseif ($t810 === 1) { goto B3195; } elseif ($t810 === 2) { goto B3195; } elseif ($t810 === 3) { goto B3195; } elseif ($t810 === 4) { goto B3216; } else { goto B3217; }
B3217:
$l2 = (int)(((namespace\f21(($l10) ? (($l7 + 10056) & 0xFFFFFFFF) : $l9, 1058128, 5)) !== 0));
goto B3195;
B3216:
if (((namespace\f21(($l10) ? (($l7 + 10056) & 0xFFFFFFFF) : $l9, 1050376, 9)))) { goto B3195; }
if ((($l8 < 1))) { goto B3194; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
goto B3194;
B3196:
namespace\f325($l12, $l63, $l16);
$l4 = (namespace\__loadI32($l7 + 10112));
$l8 = (namespace\__loadI64($l7 + 10120));
F682::run(($l7 + 2144) & 0xFFFFFFFF, (($l8 === 0)) ? 1299392 : $l4, $l8);
$l8 = (namespace\__loadI64($l7 + 2160));
namespace\__storeI64($l7 + 10016, $l8);
$l11 = (namespace\__loadI64($l7 + 2152));
namespace\__storeI64($l7 + 10008, $l11);
namespace\__storeI64($l7 + 10000, (namespace\__loadI64($l7 + 2144)));
if ((((namespace\__loadI64($l7 + 10128)) === 0))) { goto B3247; }
namespace\f85($l4);
B3247:
if (((((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0))) === 0))) { goto B3254; }
if ((($l8 < 1))) { goto B3257; }
namespace\f64(($l7 + 10000) & 0xFFFFFFFF);
B3257:
namespace\__zero24($l7 + 9944);
goto B3253;
B3254:
F1082::run(($l7 + 9944) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF, $l6);
if ((($l8 <= 0))) { goto B3253; }
namespace\f64(($l7 + 10000) & 0xFFFFFFFF);
B3253:
$l4 = ($l0 + 2216) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2232)) === 0))) { goto B3273; }
namespace\f85((namespace\__loadI6432U($l4)));
B3273:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9960)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9952)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9944)));
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2256)) === 0))) { goto B3287; }
namespace\f85((namespace\__loadI6432U($l4)));
B3287:
namespace\__zero24($l4);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2088)) === 0))) { goto B3298; }
namespace\f85((namespace\__loadI6432U($l4)));
B3298:
namespace\__zero24($l4);
F1082::run(($l7 + 9888) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B3309; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B3309:
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2064)) === 0))) { goto B3316; }
namespace\f85((namespace\__loadI6432U($l4)));
B3316:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9904)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9896)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9888)));
goto B1140;
B3195:
if ((($l8 < 1))) { goto B3331; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B3331:
if ((($l2 === 0))) { goto B3194; }
if ((((namespace\__loadI64($l7 + 10120)) === 0))) { goto B3338; }
namespace\f99(($l7 + 10112) & 0xFFFFFFFF, 32);
B3338:
$t849 = namespace\__loadI32($l4);
$l8 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$l2 = (int)(($l8 < -6917529027641081856));
$t851 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
namespace\f98(($l7 + 10112) & 0xFFFFFFFF, ($l2) ? $l4 : $t849, ($l2) ? (((($l8 >> 56) & 255)) & 31) : $t851);
B3194:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B3157:
if ((($l8 < 1))) { goto B3356; }
namespace\f64(($l7 + 10224) & 0xFFFFFFFF);
B3356:
if (((((namespace\f322(($l7 + 10168) & 0xFFFFFFFF, 1221528)) & 1) === 0))) { goto B3361; }
$l4 = (namespace\f322(($l7 + 10168) & 0xFFFFFFFF, 1221504));
if ((($l11 < 1))) { goto B3367; }
namespace\f64(($l7 + 10168) & 0xFFFFFFFF);
B3367:
namespace\__storeI328($l0 + 3093, ($l4 & 1) ? 3 : 1);
namespace\__storeI64($l7 + 10112, 0);
namespace\__storeI64($l7 + 10120, 0);
namespace\__storeI64($l7 + 10128, 0);
namespace\f934(($l7 + 10056) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B3377; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B3377:
$l16 = (namespace\__loadI64($l7 + 10072));
$l63 = (namespace\__loadI64($l7 + 10064));
$l11 = $l63;
$l12 = (namespace\__loadI32($l7 + 10056));
$l4 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B3395; }
F887::run(($l7 + 2216) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 2232));
namespace\__storeI64($l7 + 10072, $l8);
$l15 = (namespace\__loadI64($l7 + 2224));
namespace\__storeI64($l7 + 10064, $l15);
namespace\__storeI32($l7 + 10060, (namespace\__loadI32($l7 + 2220)));
$l9 = (namespace\__loadI32($l7 + 2216));
namespace\__storeI32($l7 + 10056, $l9);
$l2 = 1;
$l10 = (int)(($l8 < -6917529027641081856));
$l15 = namespace\__add64((($l10) ? (((($l8 >> 56) & 255)) & 31) : $l15), -5);
if ((((4 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B3394; }
$t868 = ($l15 & 0xFFFFFFFF);
if ($t868 === 0) { goto B3416; } elseif ($t868 === 1) { goto B3394; } elseif ($t868 === 2) { goto B3394; } elseif ($t868 === 3) { goto B3394; } elseif ($t868 === 4) { goto B3415; } else { goto B3416; }
B3416:
$l2 = (int)(((namespace\f21(($l10) ? (($l7 + 10056) & 0xFFFFFFFF) : $l9, 1058128, 5)) !== 0));
goto B3394;
B3415:
if (((namespace\f21(($l10) ? (($l7 + 10056) & 0xFFFFFFFF) : $l9, 1050376, 9)))) { goto B3394; }
if ((($l8 < 1))) { goto B3393; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
goto B3393;
B3395:
namespace\f325($l12, $l63, $l16);
$l4 = (namespace\__loadI32($l7 + 10112));
$l8 = (namespace\__loadI64($l7 + 10120));
F682::run(($l7 + 2192) & 0xFFFFFFFF, (($l8 === 0)) ? 1299392 : $l4, $l8);
$l8 = (namespace\__loadI64($l7 + 2208));
namespace\__storeI64($l7 + 10016, $l8);
$l11 = (namespace\__loadI64($l7 + 2200));
namespace\__storeI64($l7 + 10008, $l11);
namespace\__storeI64($l7 + 10000, (namespace\__loadI64($l7 + 2192)));
if ((((namespace\__loadI64($l7 + 10128)) === 0))) { goto B3446; }
namespace\f85($l4);
B3446:
if (((((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0))) === 0))) { goto B3453; }
if ((($l8 < 1))) { goto B3456; }
namespace\f64(($l7 + 10000) & 0xFFFFFFFF);
B3456:
namespace\__zero24($l7 + 9944);
goto B3452;
B3453:
F1082::run(($l7 + 9944) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF, $l6);
if ((($l8 <= 0))) { goto B3452; }
namespace\f64(($l7 + 10000) & 0xFFFFFFFF);
B3452:
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2256)) === 0))) { goto B3472; }
namespace\f85((namespace\__loadI6432U($l4)));
B3472:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9960)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9952)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9944)));
$l4 = ($l0 + 2216) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2232)) === 0))) { goto B3486; }
namespace\f85((namespace\__loadI6432U($l4)));
B3486:
namespace\__zero24($l4);
F1082::run(($l7 + 9888) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B3497; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B3497:
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2088)) === 0))) { goto B3504; }
namespace\f85((namespace\__loadI6432U($l4)));
B3504:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9904)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9896)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9888)));
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2064)) === 0))) { goto B3518; }
namespace\f85((namespace\__loadI6432U($l4)));
B3518:
namespace\__zero24($l4);
goto B1140;
B3394:
if ((($l8 < 1))) { goto B3530; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B3530:
if ((($l2 === 0))) { goto B3393; }
if ((((namespace\__loadI64($l7 + 10120)) === 0))) { goto B3537; }
namespace\f99(($l7 + 10112) & 0xFFFFFFFF, 32);
B3537:
$t907 = namespace\__loadI32($l4);
$l8 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$l2 = (int)(($l8 < -6917529027641081856));
$t909 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
namespace\f98(($l7 + 10112) & 0xFFFFFFFF, ($l2) ? $l4 : $t907, ($l2) ? (((($l8 >> 56) & 255)) & 31) : $t909);
B3393:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B3361:
if ((($l11 < 1))) { goto B3555; }
namespace\f64(($l7 + 10168) & 0xFFFFFFFF);
B3555:
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B3560; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B3560:
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B1185; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
goto B1185;
B1216:
$l9 = (F1080::run($l0, $l3, $l6));
goto B99;
B1215:
$l8 = (\is_int($v64 = $l11 + -4) ? $v64 : namespace\__add64($l11, -4));
if ((!((2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B3576; }
$l8 = (\is_int($v64 = $l11 + -16) ? $v64 : namespace\__add64($l11, -16));
if ((((3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1090; }
$t918 = ($l8 & 0xFFFFFFFF);
if ($t918 === 0) { goto B1092; } elseif ($t918 === 1) { goto B1090; } elseif ($t918 === 2) { goto B1090; } elseif ($t918 === 3) { goto B1094; } else { goto B1092; }
B3576:
$t919 = ($l8 & 0xFFFFFFFF);
if ($t919 === 0) { goto B1096; } elseif ($t919 === 1) { goto B1090; } elseif ($t919 === 2) { goto B1095; } else { goto B1096; }
B1214:
F1074::run(($l7 + 4128) & 0xFFFFFFFF, $l3);
namespace\__storeI64($l7 + 4120, (namespace\__loadI64($l7 + 4144)));
namespace\__storeI64($l7 + 4112, (namespace\__loadI64($l7 + 4136)));
namespace\__storeI64($l7 + 4104, (namespace\__loadI64($l7 + 4128)));
$l4 = (namespace\__loadI328U($l7 + 4152));
$t924 = namespace\__loadI32($l0 + 2144);
$t925 = namespace\__loadI64($l0 + 2152);
$t926 = namespace\__loadI64($l0 + 2160);
F876::run($t924, $t925, $t926);
namespace\__storeI328($l0 + 3086, $l4);
namespace\__storeI64($l0 + 2160, (namespace\__loadI64($l7 + 4120)));
namespace\__storeI64($l0 + 2152, (namespace\__loadI64($l7 + 4112)));
namespace\__storeI64($l0 + 2144, (namespace\__loadI64($l7 + 4104)));
goto B100;
B1213:
$t931 = (namespace\f63(1219744, $l4));
if ($t931 === 0) { goto B1085; } elseif ($t931 === 1) { goto B1086; } else { goto B99; }
B1212:
namespace\__storeI64($l7 + 5256, 0);
namespace\__storeI64($l7 + 5264, 0);
namespace\__storeI64($l7 + 5272, 0);
namespace\f934(($l7 + 8384) & 0xFFFFFFFF, $l3);
$l15 = (namespace\__loadI64($l7 + 8400));
$l16 = (namespace\__loadI64($l7 + 8392));
$l8 = $l16;
$l2 = (namespace\__loadI32($l7 + 8384));
$l4 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B3627; }
F1083::run(($l7 + 2080) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI64($l7 + 2080)) !== 1))) { goto B3633; }
$l11 = (namespace\__loadI64($l7 + 2088));
namespace\__storeI64((namespace\f74(($l7 + 5256) & 0xFFFFFFFF, 8, 1499350083)), $l11);
B3633:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B3627:
namespace\f325($l2, $l16, $l15);
$l8 = (namespace\__loadI64($l7 + 5272));
$l4 = (namespace\__loadI32($l7 + 5256));
$l11 = (namespace\__loadI64($l7 + 5264));
if ((((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1083; }
$t944 = ($l11 & 0xFFFFFFFF);
if ($t944 === 0) { goto B1084; } elseif ($t944 === 1) { goto B1082; } else { goto B1084; }
B1211:
$t946 = (namespace\f63(1220656, $l4));
if ($t946 === 0) { goto B1080; } elseif ($t946 === 1) { goto B1081; } else { goto B99; }
B1210:
namespace\__storeI64($l7 + 8384, 0);
namespace\__storeI64($l7 + 8392, 0);
namespace\__storeI64($l7 + 8400, 0);
namespace\__storeI64($l7 + 5256, 0);
namespace\__storeI64($l7 + 5264, 0);
namespace\__storeI64($l7 + 5272, 0);
namespace\__storeI64($l7 + 5280, 0);
namespace\f65(($l7 + 2008) & 0xFFFFFFFF, $l3);
$l11 = (namespace\__loadI64($l7 + 2024));
namespace\__storeI64($l7 + 8840, $l11);
$l16 = (namespace\__loadI64($l7 + 2016));
namespace\__storeI64($l7 + 8832, $l16);
namespace\__storeI64($l7 + 8824, (namespace\__loadI64($l7 + 2008)));
F887::run(($l7 + 1984) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2000));
namespace\__storeI64($l7 + 10072, $l8);
$l15 = (namespace\__loadI64($l7 + 1992));
namespace\__storeI64($l7 + 10064, $l15);
namespace\__storeI32($l7 + 10060, (namespace\__loadI32($l7 + 1988)));
$l2 = (namespace\__loadI32($l7 + 1984));
namespace\__storeI32($l7 + 10056, $l2);
$l4 = 0;
$l9 = (int)(($l8 < -6917529027641081856));
if ((((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l15) !== 4))) { goto B3692; }
$l4 = (int)(((namespace\__loadI32((($l9) ? (($l7 + 10056) & 0xFFFFFFFF) : $l2))) === 1701736302));
B3692:
if ((($l8 < 1))) { goto B3699; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B3699:
if (($l4)) { goto B3707; }
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l16) !== 0))) { goto B3706; }
B3707:
if ((($l11 < 1))) { goto B3713; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B3713:
namespace\__zero24($l7 + 10000);
goto B3705;
B3706:
F1028::run(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF, 44);
if ((($l11 < 1))) { goto B3724; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B3724:
$l4 = (namespace\__loadI32($l7 + 9224));
$l70 = (namespace\__loadI64($l7 + 9232));
$l11 = $l70;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B3734; }
namespace\f65(($l7 + 1960) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 1976));
namespace\__storeI64($l7 + 10296, $l8);
$l15 = (namespace\__loadI64($l7 + 1968));
namespace\__storeI64($l7 + 10288, $l15);
namespace\__storeI64($l7 + 10280, (namespace\__loadI64($l7 + 1960)));
if (((((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l15) === 0))) === 0))) { goto B3749; }
if ((($l8 < 1))) { goto B3748; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
goto B3748;
B3749:
F1084::run(($l7 + 1944) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF, 1244936);
if ((((namespace\__loadI64($l7 + 1944)) !== 0))) { goto B3760; }
$l15 = (namespace\__loadI64($l7 + 1952));
namespace\f67(($l7 + 1920) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF, 0, $l15);
namespace\__storeI64($l7 + 10184, (namespace\__loadI64($l7 + 1936)));
namespace\__storeI64($l7 + 10176, (namespace\__loadI64($l7 + 1928)));
namespace\__storeI64($l7 + 10168, (namespace\__loadI64($l7 + 1920)));
namespace\f65(($l7 + 1896) & 0xFFFFFFFF, ($l7 + 10168) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1912));
namespace\__storeI64($l7 + 10808, $l8);
$l16 = (namespace\__loadI64($l7 + 1904));
namespace\__storeI64($l7 + 10800, $l16);
namespace\__storeI64($l7 + 10792, (namespace\__loadI64($l7 + 1896)));
if ((((namespace\__loadI64($l7 + 10184)) < 1))) { goto B3782; }
namespace\f64(($l7 + 10168) & 0xFFFFFFFF);
B3782:
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
if ((($l15 === 0))) { goto B3704; }
$l63 = (namespace\__loadI64($l7 + 10296));
$t982 = namespace\__loadI64($l7 + 10288);
namespace\f67(($l7 + 1872) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF, $l15, (($l63 < -6917529027641081856)) ? (((($l63 >> 56) & 255)) & 31) : $t982);
$l15 = (namespace\__loadI64($l7 + 1888));
$l63 = (namespace\__loadI64($l7 + 1880));
$l2 = (namespace\__loadI32($l7 + 1876));
$l9 = (namespace\__loadI32($l7 + 1872));
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B3803; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B3803:
namespace\__storeI64($l7 + 10128, $l15);
namespace\__storeI64($l7 + 10120, $l63);
namespace\__storeI32($l7 + 10116, $l2);
namespace\__storeI32($l7 + 10112, $l9);
namespace\f65(($l7 + 1848) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l7 + 1864));
$l63 = (namespace\__loadI64($l7 + 1856));
$l2 = (namespace\__loadI32($l7 + 1852));
$l9 = (namespace\__loadI32($l7 + 1848));
if ((((namespace\__loadI64($l7 + 10128)) < 1))) { goto B3822; }
namespace\f64(($l7 + 10112) & 0xFFFFFFFF);
B3822:
namespace\__storeI64($l7 + 10240, $l15);
namespace\__storeI64($l7 + 10232, $l63);
namespace\__storeI32($l7 + 10228, $l2);
namespace\__storeI32($l7 + 10224, $l9);
F1074::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 10224) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10240)) < 1))) { goto B3833; }
namespace\f64(($l7 + 10224) & 0xFFFFFFFF);
B3833:
$l10 = (namespace\__loadI32($l7 + 5260));
$l9 = (namespace\__loadI32($l7 + 5256));
namespace\__storeI64($l7 + 5256, 0);
$l15 = (namespace\__loadI64($l7 + 5264));
namespace\__storeI64($l7 + 5264, 0);
$l63 = (namespace\__loadI64($l7 + 5272));
namespace\__storeI64($l7 + 5272, 0);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l16) === 0))) { goto B3759; }
if ((((namespace\__loadI328U($l7 + 5280)) === 0))) { goto B3758; }
$l2 = (namespace\f74(($l7 + 8384) & 0xFFFFFFFF, 48, 4168146017));
namespace\__storeI64($l2 + 40, $l63);
namespace\__storeI64($l2 + 32, $l15);
namespace\__storeI32($l2 + 28, $l10);
namespace\__storeI32($l2 + 24, $l9);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l7 + 10808)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l7 + 10800)));
namespace\__storeI64($l2, (namespace\__loadI64($l7 + 10792)));
goto B3748;
B3760:
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B3748; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
goto B3748;
B3759:
F876::run($l9, $l15, $l63);
if ((($l8 < 1))) { goto B3748; }
namespace\f64(($l7 + 10792) & 0xFFFFFFFF);
goto B3748;
B3758:
F876::run($l9, $l15, $l63);
if ((($l8 < 1))) { goto B3748; }
namespace\f64(($l7 + 10792) & 0xFFFFFFFF);
B3748:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B3734:
$t1012 = namespace\__loadI32($l7 + 9224);
$t1013 = namespace\__loadI64($l7 + 9240);
namespace\f325($t1012, $l70, $t1013);
namespace\__storeI64($l7 + 10016, (namespace\__loadI64($l7 + 8400)));
namespace\__storeI64($l7 + 10008, (namespace\__loadI64($l7 + 8392)));
namespace\__storeI64($l7 + 10000, (namespace\__loadI64($l7 + 8384)));
B3705:
$t1017 = namespace\__loadI32($l0 + 2360);
$t1018 = namespace\__loadI64($l0 + 2368);
$t1019 = namespace\__loadI64($l0 + 2376);
F1085::run($t1017, $t1018, $t1019);
namespace\__storeI64($l0 + 2376, (namespace\__loadI64($l7 + 10016)));
namespace\__storeI64($l0 + 2368, (namespace\__loadI64($l7 + 10008)));
namespace\__storeI64($l0 + 2360, (namespace\__loadI64($l7 + 10000)));
$l9 = 1;
goto B99;
B3704:
namespace\f45(2084073008, 50);
namespace\__trap();
B1209:
$t1024 = (namespace\f63(1220152, $l4));
if ($t1024 === 0) { goto B1074; } elseif ($t1024 === 1) { goto B1075; } else { goto B99; }
B1208:
namespace\__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 72);
namespace\__fill($__bloodpdfEngineM, ($l7 + 8384) & 0xFFFFFFFF, 0, 72);
namespace\f65(($l7 + 1800) & 0xFFFFFFFF, $l3);
namespace\__storeI64($l7 + 10296, (namespace\__loadI64($l7 + 1816)));
namespace\__storeI64($l7 + 10288, (namespace\__loadI64($l7 + 1808)));
namespace\__storeI64($l7 + 10280, (namespace\__loadI64($l7 + 1800)));
F887::run(($l7 + 1776) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1792));
namespace\__storeI64($l7 + 10240, $l8);
$l11 = (namespace\__loadI64($l7 + 1784));
namespace\__storeI64($l7 + 10232, $l11);
namespace\__storeI32($l7 + 10228, (namespace\__loadI32($l7 + 1780)));
$l4 = (namespace\__loadI32($l7 + 1776));
namespace\__storeI32($l7 + 10224, $l4);
$l2 = (int)(($l8 < -6917529027641081856));
$l11 = ($l2) ? (((($l8 >> 56) & 255)) & 31) : $l11;
if ((($l11 !== 4))) { goto B3946; }
if ((((namespace\__loadI32((($l2) ? (($l7 + 10224) & 0xFFFFFFFF) : $l4))) !== 1701736302))) { goto B3946; }
if ((($l8 < 1))) { goto B3945; }
namespace\f64(($l7 + 10224) & 0xFFFFFFFF);
goto B3945;
B3946:
if ((($l8 < 1))) { goto B3959; }
namespace\f64(($l7 + 10224) & 0xFFFFFFFF);
B3959:
if ((($l11 !== 0))) { goto B3944; }
B3945:
$l6 = 0;
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B3943; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
goto B3943;
B3944:
namespace\f934(($l7 + 10168) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B3975; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B3975:
$l48 = ($l7 + 10777) & 0xFFFFFFFF;
$l46 = ($l7 + 10754) & 0xFFFFFFFF;
$l43 = ($l7 + 10729) & 0xFFFFFFFF;
$l18 = ($l7 + 10722) & 0xFFFFFFFF;
$l42 = ($l7 + 10697) & 0xFFFFFFFF;
namespace\__storeI64($l7 + 10116, 0);
namespace\__storeI32($l7 + 10112, 1098060);
namespace\__storeI64($l7 + 10124, 0);
$l9 = 0;
namespace\__storeI32($l7 + 10132, 0);
$l63 = (namespace\__loadI64($l7 + 10184));
$l15 = (namespace\__loadI64($l7 + 10176));
$l10 = (namespace\__loadI32($l7 + 10168));
$l8 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l10 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l8))) { goto B4003; }
F887::run(($l7 + 1752) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 1768));
namespace\__storeI64($l7 + 10072, $l11);
namespace\__storeI64($l7 + 10064, (namespace\__loadI64($l7 + 1760)));
namespace\__storeI64($l7 + 10056, (namespace\__loadI64($l7 + 1752)));
$l2 = (namespace\f63(1220896, ($l7 + 10056) & 0xFFFFFFFF));
if ((($l11 < 1))) { goto B4018; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B4018:
if ((($l2 < 7))) { goto B4002; }
$l11 = (namespace\__loadI64($l7 + 10128));
$t1053 = namespace\__loadI64($l7 + 10120);
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t1053) !== 0))) { goto B4025; }
$l16 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 9456, $l16);
namespace\__storeI64($l7 + 9448, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 9440, (namespace\__loadI64($l4)));
if ((($l16 > 0))) { goto B4039; }
if ((($l16 !== -5764607523034234880))) { goto B4038; }
B4039:
namespace\f73(($l7 + 9440) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 10128));
B4038:
if ((($l11 < 1))) { goto B4049; }
namespace\f64(($l7 + 10112) & 0xFFFFFFFF);
B4049:
namespace\__storeI64($l7 + 10128, (namespace\__loadI64($l7 + 9456)));
namespace\__storeI64($l7 + 10120, (namespace\__loadI64($l7 + 9448)));
namespace\__storeI64($l7 + 10112, (namespace\__loadI64($l7 + 9440)));
B4025:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B4003:
namespace\f325($l10, $l15, $l63);
$l8 = (namespace\__loadI64($l7 + 10128));
$t1066 = namespace\__loadI64($l7 + 10120);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t1066) === 0))) { goto B4067; }
namespace\f65(($l7 + 1728) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1744));
$l11 = (namespace\__loadI64($l7 + 1736));
$l4 = (namespace\__loadI32($l7 + 1732));
$l2 = (namespace\__loadI32($l7 + 1728));
if ((((namespace\__loadI64($l7 + 10128)) < 1))) { goto B4082; }
namespace\f64(($l7 + 10112) & 0xFFFFFFFF);
B4082:
namespace\__storeI64($l7 + 10016, $l8);
namespace\__storeI64($l7 + 10008, $l11);
namespace\__storeI32($l7 + 10004, $l4);
namespace\__storeI32($l7 + 10000, $l2);
F887::run(($l7 + 1704) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1720));
namespace\__storeI64($l7 + 9960, $l8);
namespace\__storeI64($l7 + 9952, (namespace\__loadI64($l7 + 1712)));
namespace\__storeI64($l7 + 9944, (namespace\__loadI64($l7 + 1704)));
if (((namespace\f888(($l7 + 9944) & 0xFFFFFFFF, 1245032)) & 1)) { goto B4100; }
if ((($l8 < 1))) { goto B4104; }
namespace\f64(($l7 + 9944) & 0xFFFFFFFF);
B4104:
$l6 = 0;
if ((((namespace\__loadI64($l7 + 10016)) < 1))) { goto B3943; }
namespace\f64(($l7 + 10000) & 0xFFFFFFFF);
goto B3943;
B4100:
F1084::run(($l7 + 1688) & 0xFFFFFFFF, ($l7 + 9944) & 0xFFFFFFFF, 1236392);
if ((((namespace\__loadI64($l7 + 1688)) !== 0))) { goto B4131; }
$l8 = (namespace\__loadI64($l7 + 1696));
namespace\f67(($l7 + 1664) & 0xFFFFFFFF, ($l7 + 9944) & 0xFFFFFFFF, 0, $l8);
$l11 = (namespace\__loadI64($l7 + 1680));
namespace\__storeI64($l7 + 9904, $l11);
namespace\__storeI64($l7 + 9896, (namespace\__loadI64($l7 + 1672)));
namespace\__storeI64($l7 + 9888, (namespace\__loadI64($l7 + 1664)));
if ((((namespace\__loadI64($l7 + 9960)) < 1))) { goto B4145; }
namespace\f64(($l7 + 9944) & 0xFFFFFFFF);
B4145:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((($l8 === 0))) { goto B4125; }
$l15 = (namespace\__loadI64($l7 + 10016));
$t1092 = namespace\__loadI64($l7 + 10008);
$l15 = (($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t1092;
$l16 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
if (((($l15 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B4126; }
namespace\f67(($l7 + 1640) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF, $l8, $l16);
namespace\__storeI64($l7 + 9568, (namespace\__loadI64($l7 + 1656)));
namespace\__storeI64($l7 + 9560, (namespace\__loadI64($l7 + 1648)));
namespace\__storeI64($l7 + 9552, (namespace\__loadI64($l7 + 1640)));
if ((((namespace\__loadI64($l7 + 10016)) < 1))) { goto B4168; }
namespace\f64(($l7 + 10000) & 0xFFFFFFFF);
B4168:
namespace\f65(($l7 + 1616) & 0xFFFFFFFF, ($l7 + 9552) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1632));
$l15 = (namespace\__loadI64($l7 + 1624));
$l4 = (namespace\__loadI32($l7 + 1620));
$l2 = (namespace\__loadI32($l7 + 1616));
if ((((namespace\__loadI64($l7 + 9568)) < 1))) { goto B4183; }
namespace\f64(($l7 + 9552) & 0xFFFFFFFF);
B4183:
namespace\__storeI64($l7 + 9848, $l8);
namespace\__storeI64($l7 + 9840, $l15);
namespace\__storeI32($l7 + 9836, $l4);
namespace\__storeI32($l7 + 9832, $l2);
$l4 = (namespace\f63(1220968, ($l7 + 9888) & 0xFFFFFFFF));
if ((($l11 < 1))) { goto B4195; }
namespace\f64(($l7 + 9888) & 0xFFFFFFFF);
B4195:
$t1107 = $l4;
if ($t1107 === 0) { goto B4130; } elseif ($t1107 === 1) { goto B4129; } elseif ($t1107 === 2) { goto B4128; } elseif ($t1107 === 3) { goto B4127; } elseif ($t1107 === 4) { goto B4123; } else { goto B4124; }
B4131:
if ((((namespace\__loadI64($l7 + 9960)) < 1))) { goto B4203; }
namespace\f64(($l7 + 9944) & 0xFFFFFFFF);
B4203:
$l6 = 0;
if ((((namespace\__loadI64($l7 + 10016)) < 1))) { goto B3943; }
namespace\f64(($l7 + 10000) & 0xFFFFFFFF);
goto B3943;
B4130:
F887::run(($l7 + 1448) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 1464));
namespace\__storeI64($l7 + 9240, $l11);
namespace\__storeI64($l7 + 9232, (namespace\__loadI64($l7 + 1456)));
namespace\__storeI64($l7 + 9224, (namespace\__loadI64($l7 + 1448)));
F1084::run(($l7 + 1432) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF, 1221016);
if ((((namespace\__loadI64($l7 + 1432)) === 0))) { goto B4118; }
if ((($l11 < 1))) { goto B4228; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B4228:
$l8 = (namespace\__loadI64($l7 + 9848));
$t1119 = namespace\__loadI64($l7 + 9840);
$l8 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t1119;
goto B4117;
B4129:
F1086::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 9848)) < 1))) { goto B4240; }
namespace\f64(($l7 + 9832) & 0xFFFFFFFF);
B4240:
namespace\__storeI64($l7 + 9240, (namespace\__loadI64($l7 + 5272)));
namespace\__storeI64($l7 + 9232, (namespace\__loadI64($l7 + 5264)));
namespace\__storeI64($l7 + 9224, (namespace\__loadI64($l7 + 5256)));
F1087::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B4253; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B4253:
if (((namespace\__loadI328U($l7 + 8824)))) { goto B4260; }
$l42 = 1;
goto B4259;
B4260:
namespace\__storeI64($l7 + 10672, (namespace\__loadI64($l7 + 8833)));
namespace\__storeI64($l7 + 10679, (namespace\__loadI64($l7 + 8840)));
namespace\__storeI32($l7 + 10664, (namespace\__loadI32($l7 + 8858)));
namespace\__storeI3216($l7 + 10668, (namespace\__loadI3216U($l7 + 8862)));
$l18 = (namespace\__loadI328U($l7 + 8857));
$l10 = (namespace\__loadI328U($l7 + 8856));
$l8 = (namespace\__loadI64($l7 + 8848));
$l42 = (namespace\__loadI328U($l7 + 8832));
B4259:
namespace\__storeI64($l7 + 10648, (namespace\__loadI64($l7 + 5281)));
namespace\__storeI64($l7 + 10655, (namespace\__loadI64($l7 + 5288)));
namespace\__storeI32($l7 + 10640, (namespace\__loadI32($l7 + 5306)));
namespace\__storeI3216($l7 + 10644, (namespace\__loadI3216U($l7 + 5310)));
$l6 = 3;
$l11 = (namespace\__loadI64($l7 + 5320));
$l15 = (namespace\__loadI64($l7 + 5312));
$l68 = (namespace\__loadI328U($l7 + 5305));
$l47 = (namespace\__loadI328U($l7 + 5304));
$l16 = (namespace\__loadI64($l7 + 5296));
$l4 = (namespace\__loadI328U($l7 + 5280));
$l66 = $l9;
goto B3942;
B4128:
F1086::run(($l7 + 8384) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 9848)) < 1))) { goto B4309; }
namespace\f64(($l7 + 9832) & 0xFFFFFFFF);
B4309:
namespace\__storeI64($l7 + 9240, (namespace\__loadI64($l7 + 8400)));
namespace\__storeI64($l7 + 9232, (namespace\__loadI64($l7 + 8392)));
namespace\__storeI64($l7 + 9224, (namespace\__loadI64($l7 + 8384)));
namespace\f934(($l7 + 9776) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B4322; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B4322:
$l4 = 1;
$l15 = (namespace\__loadI64($l7 + 9792));
$l2 = (namespace\__loadI32($l7 + 9776));
$l11 = (namespace\__loadI64($l7 + 9784));
$l12 = (int)(($l11 === 0));
if ((($l12 === 0))) { goto B4333; }
$l42 = 1;
goto B4120;
B4333:
F1087::run(($l7 + 8824) & 0xFFFFFFFF, $l2, $l6);
if (((namespace\__loadI328U($l7 + 8824)))) { goto B4344; }
$l42 = 1;
goto B4343;
B4344:
namespace\__storeI64($l7 + 10672, (namespace\__loadI64($l7 + 8833)));
namespace\__storeI64($l7 + 10679, (namespace\__loadI64($l7 + 8840)));
namespace\__storeI32($l7 + 10664, (namespace\__loadI32($l7 + 8858)));
namespace\__storeI3216($l7 + 10668, (namespace\__loadI3216U($l7 + 8862)));
$l18 = (namespace\__loadI328U($l7 + 8857));
$l10 = (namespace\__loadI328U($l7 + 8856));
$l8 = (namespace\__loadI64($l7 + 8848));
$l42 = (namespace\__loadI328U($l7 + 8832));
B4343:
if ((($l11 === 1))) { goto B4120; }
F1087::run(($l7 + 8824) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, $l6);
namespace\f325($l2, $l11, $l15);
if (((namespace\__loadI328U($l7 + 8824)))) { goto B4372; }
$l4 = 1;
goto B4119;
B4372:
namespace\__storeI64($l7 + 10648, (namespace\__loadI64($l7 + 8833)));
namespace\__storeI64($l7 + 10655, (namespace\__loadI64($l7 + 8840)));
namespace\__storeI32($l7 + 10640, (namespace\__loadI32($l7 + 8858)));
namespace\__storeI3216($l7 + 10644, (namespace\__loadI3216U($l7 + 8862)));
$l4 = (namespace\__loadI328U($l7 + 8832));
$l16 = (namespace\__loadI64($l7 + 8848));
$l47 = (namespace\__loadI328U($l7 + 8856));
$l68 = (namespace\__loadI328U($l7 + 8857));
goto B4119;
B4127:
F1028::run(($l7 + 9776) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l7 + 9848)) < 1))) { goto B4398; }
namespace\f64(($l7 + 9832) & 0xFFFFFFFF);
B4398:
$l14 = (namespace\__loadI32($l7 + 9776));
$l16 = (namespace\__loadI64($l7 + 9784));
if (((((int)(($l16 === 0))) === 0))) { goto B4407; }
$l10 = 0;
$l11 = 0;
goto B4406;
B4407:
namespace\f65(($l7 + 1496) & 0xFFFFFFFF, $l14);
$l11 = (namespace\__loadI64($l7 + 1512));
namespace\__storeI64($l7 + 9512, $l11);
namespace\__storeI64($l7 + 9504, (namespace\__loadI64($l7 + 1504)));
namespace\__storeI64($l7 + 9496, (namespace\__loadI64($l7 + 1496)));
F887::run(($l7 + 1472) & 0xFFFFFFFF, ($l7 + 9496) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1488));
$l15 = (namespace\__loadI64($l7 + 1480));
$l2 = (namespace\__loadI32($l7 + 1476));
$l4 = (namespace\__loadI32($l7 + 1472));
if ((($l11 < 1))) { goto B4433; }
namespace\f64(($l7 + 9496) & 0xFFFFFFFF);
B4433:
namespace\__storeI32($l7 + 9724, $l2);
namespace\__storeI32($l7 + 9720, $l4);
namespace\__storeI64($l7 + 9736, $l8);
namespace\__storeI64($l7 + 9728, $l15);
$l11 = 0;
$l2 = (int)(($l8 < -6917529027641081856));
if ((((($l2) ? (((($l8 >> 56) & 255)) & 31) : $l15) !== 7))) { goto B4445; }
$l4 = ($l2) ? (($l7 + 9720) & 0xFFFFFFFF) : $l4;
if ((((namespace\f21($l4, 1060394, 7)) === 0))) { goto B4444; }
$l11 = ((int)(((namespace\f21($l4, 1054549, 7)) === 0)));
B4445:
$l10 = 0;
if ((($l8 >= 1))) { goto B4443; }
goto B4406;
B4444:
$l11 = 1;
$l10 = 1;
if ((($l8 < 1))) { goto B4406; }
B4443:
namespace\f64(($l7 + 9720) & 0xFFFFFFFF);
B4406:
namespace\__zero24($l7 + 9664);
$l8 = (\is_int($v64 = $l16 - $l11) ? $v64 : namespace\__sub64($l16, $l11));
$l8 = ((($l16 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? 0 : $l8;
$l4 = ($l14 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l12 = ($l7 + 9232) & 0xFFFFFFFF;
$l1 = ((($l7 + 8824) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B4481; }
namespace\f934(($l7 + 9384) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 9400));
$l2 = (namespace\__loadI32($l7 + 9384));
$l15 = (namespace\__loadI64($l7 + 9392));
if ((!((1 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B4480; }
$l20 = (namespace\__loadF64($l6));
$l19 = (namespace\__loadF64($l6 + 8));
$l21 = (namespace\__loadF64($l6 + 16));
$l74 = (namespace\__loadF64($l6 + 24));
F1088::run(($l7 + 9224) & 0xFFFFFFFF, $l2, $l20, $l19, $l21, $l74);
if ((((namespace\__loadI328U($l7 + 9224)) !== 1))) { goto B4480; }
namespace\__storeI64($l7 + 9624, (namespace\__loadI64($l12 + 16)));
namespace\__storeI64($l7 + 9616, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l7 + 9608, (namespace\__loadI64($l12)));
F1088::run(($l7 + 9224) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, $l20, $l19, $l21, $l74);
namespace\f325($l2, $l15, $l11);
if ((((namespace\__loadI328U($l7 + 9224)) !== 1))) { goto B4478; }
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l12 + 16)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l1, (namespace\__loadI64($l12)));
namespace\__storeI64($l7 + 8824, (namespace\__loadI64($l7 + 9608)));
namespace\__storeI64($l7 + 8832, (namespace\__loadI64($l7 + 9616)));
namespace\__storeI64($l7 + 8840, (namespace\__loadI64($l7 + 9624)));
$t1220 = namespace\f74(($l7 + 9664) & 0xFFFFFFFF, 48, 3310737105);
namespace\__copy($__bloodpdfEngineM, $t1220, ($l7 + 8824) & 0xFFFFFFFF, 48);
goto B4478;
B4481:
$t1221 = namespace\__loadI64($l7 + 9792);
namespace\f325($l14, $l16, $t1221);
$t1222 = namespace\__loadI64($l7 + 9672);
if ((((2 ^ \PHP_INT_MIN) < ($t1222 ^ \PHP_INT_MIN)))) { goto B4479; }
$l6 = 0;
if ((((namespace\__loadI64($l7 + 9680)) === 0))) { goto B3943; }
namespace\f85((namespace\__loadI6432U($l7 + 9664)));
goto B3943;
B4480:
namespace\f325($l2, $l15, $l11);
goto B4478;
B4479:
namespace\__storeI64($l7 + 10672, (namespace\__loadI64($l7 + 9665)));
namespace\__storeI64($l7 + 10679, (namespace\__loadI64($l7 + 9672)));
$l6 = 5;
$l8 = (namespace\__loadI64($l7 + 9680));
$l42 = (namespace\__loadI328U($l7 + 9664));
goto B4122;
B4478:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B4126:
namespace\f45(1655368552, 96);
namespace\__trap();
B4125:
namespace\f45(1655368552, 93);
namespace\__trap();
B4124:
$l6 = 0;
if ((((namespace\__loadI64($l7 + 9848)) < 1))) { goto B3943; }
namespace\f64(($l7 + 9832) & 0xFFFFFFFF);
goto B3943;
B4123:
F1028::run(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l7 + 9848)) < 1))) { goto B4578; }
namespace\f64(($l7 + 9832) & 0xFFFFFFFF);
B4578:
namespace\__storeI64($l7 + 9780, 0);
namespace\__storeI32($l7 + 9776, 1098060);
namespace\__storeI64($l7 + 9788, 0);
namespace\__storeI32($l7 + 9796, 0);
$l11 = (namespace\__loadI64($l7 + 9232));
if (((($l11 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B4589; }
$l4 = (namespace\__loadI32($l7 + 9224));
namespace\f65(($l7 + 1568) & 0xFFFFFFFF, $l4);
$l15 = (namespace\__loadI64($l7 + 1584));
namespace\__storeI64($l7 + 9736, $l15);
namespace\__storeI64($l7 + 9728, (namespace\__loadI64($l7 + 1576)));
namespace\__storeI64($l7 + 9720, (namespace\__loadI64($l7 + 1568)));
F887::run(($l7 + 1544) & 0xFFFFFFFF, ($l7 + 9720) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1560));
namespace\__storeI64($l7 + 9680, $l8);
$l16 = (namespace\__loadI64($l7 + 1552));
namespace\__storeI64($l7 + 9672, $l16);
namespace\__storeI32($l7 + 9668, (namespace\__loadI32($l7 + 1548)));
$l2 = (namespace\__loadI32($l7 + 1544));
namespace\__storeI32($l7 + 9664, $l2);
if ((($l15 < 1))) { goto B4616; }
namespace\f64(($l7 + 9720) & 0xFFFFFFFF);
B4616:
$l10 = 0;
$l12 = (int)(($l8 < -6917529027641081856));
if ((((($l12) ? (((($l8 >> 56) & 255)) & 31) : $l16) !== 7))) { goto B4622; }
$l10 = (int)(((namespace\f21(($l12) ? (($l7 + 9664) & 0xFFFFFFFF) : $l2, 1060394, 7)) === 0));
B4622:
if ((($l8 < 1))) { goto B4629; }
namespace\f64(($l7 + 9664) & 0xFFFFFFFF);
B4629:
namespace\f65(($l7 + 1520) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l7 + 1520));
$l16 = (namespace\__loadI64($l7 + 1528));
$l8 = (namespace\__loadI64($l7 + 1536));
$t1252 = namespace\__loadI64($l7 + 9240);
namespace\f325($l4, $l11, $t1252);
namespace\__storeI64($l7 + 9792, $l8);
namespace\__storeI64($l7 + 9784, $l16);
namespace\__storeI64($l7 + 9776, $l15);
goto B4588;
B4589:
$l4 = (namespace\__loadI32($l7 + 9224));
if ((($l11 === 1))) { goto B4651; }
$l8 = 0;
$t1255 = namespace\__loadI64($l7 + 9240);
namespace\f325($l4, 0, $t1255);
goto B4650;
B4651:
namespace\f65(($l7 + 1592) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 1592));
$l15 = (namespace\__loadI64($l7 + 1600));
$l8 = (namespace\__loadI64($l7 + 1608));
$t1259 = namespace\__loadI64($l7 + 9240);
namespace\f325($l4, 1, $t1259);
namespace\__storeI64($l7 + 9792, $l8);
namespace\__storeI64($l7 + 9784, $l15);
namespace\__storeI64($l7 + 9776, $l11);
B4650:
$l10 = 0;
B4588:
F1073::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 9776) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B4675; }
namespace\f64(($l7 + 9776) & 0xFFFFFFFF);
B4675:
$l6 = 0;
if ((((namespace\__loadI328U($l7 + 8824)) === 0))) { goto B3943; }
$l8 = (namespace\__loadI64($l7 + 8848));
$t1264 = namespace\__loadI64($l7 + 8840);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t1264) === 0))) { goto B4121; }
namespace\__storeI64($l7 + 10672, (namespace\__loadI64($l7 + 8833)));
namespace\__storeI64($l7 + 10679, (namespace\__loadI64($l7 + 8840)));
$l6 = 6;
$l42 = (namespace\__loadI328U($l7 + 8832));
B4122:
$l18 = $l9;
goto B3942;
B4121:
if ((($l8 < 1))) { goto B3943; }
namespace\f64(($l7 + 8832) & 0xFFFFFFFF);
goto B3943;
B4120:
namespace\f325($l2, $l11, $l15);
if ((($l12 === 0))) { goto B4706; }
goto B4119;
B4706:
namespace\__storeI64($l7 + 10655, (namespace\__loadI64($l7 + 10679)));
namespace\__storeI64($l7 + 10648, (namespace\__loadI64($l7 + 10672)));
namespace\__storeI32($l7 + 10640, (namespace\__loadI32($l7 + 10664)));
namespace\__storeI3216($l7 + 10644, (namespace\__loadI3216U($l7 + 10668)));
$l47 = $l10;
$l68 = $l18;
$l16 = $l8;
$l4 = $l42;
B4119:
namespace\__storeI32($l7 + 8824, (namespace\__loadI32($l7 + 8425)));
namespace\__storeI32($l7 + 8827, (namespace\__loadI32($l7 + 8428)));
namespace\__storeI64($l7 + 8831, (namespace\__loadI64($l7 + 8432)));
$l19 = (namespace\__loadF64($l7 + 8448));
$l20 = (namespace\__loadF64($l7 + 8440));
$l6 = 4;
$l66 = (namespace\__loadI328U($l7 + 8424));
$l11 = (namespace\__loadI64($l7 + 8416));
$l15 = (namespace\__loadI64($l7 + 8408));
goto B3942;
B4118:
$l8 = (namespace\__loadI64($l7 + 1440));
if ((($l11 < 1))) { goto B4117; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B4117:
namespace\f67(($l7 + 1408) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, 0, $l8);
$l11 = (namespace\__loadI64($l7 + 1424));
namespace\__storeI64($l7 + 9736, $l11);
namespace\__storeI64($l7 + 9728, (namespace\__loadI64($l7 + 1416)));
namespace\__storeI64($l7 + 9720, (namespace\__loadI64($l7 + 1408)));
namespace\f65(($l7 + 1384) & 0xFFFFFFFF, ($l7 + 9720) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l7 + 1400));
namespace\__storeI64($l7 + 9792, $l15);
namespace\__storeI64($l7 + 9784, (namespace\__loadI64($l7 + 1392)));
namespace\__storeI64($l7 + 9776, (namespace\__loadI64($l7 + 1384)));
if ((($l11 < 1))) { goto B4765; }
namespace\f64(($l7 + 9720) & 0xFFFFFFFF);
B4765:
$l11 = (namespace\__loadI64($l7 + 9848));
$t1293 = namespace\__loadI64($l7 + 9840);
$l16 = (($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t1293;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B4773; }
namespace\f67(($l7 + 1360) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, (\is_int($v64 = $l8 + 7) ? $v64 : namespace\__add64($l8, 7)), $l16);
$l8 = (namespace\__loadI64($l7 + 1376));
namespace\__storeI64($l7 + 9680, $l8);
namespace\__storeI64($l7 + 9672, (namespace\__loadI64($l7 + 1368)));
namespace\__storeI64($l7 + 9664, (namespace\__loadI64($l7 + 1360)));
if ((((namespace\__loadI64($l7 + 9848)) < 1))) { goto B4788; }
namespace\f64(($l7 + 9832) & 0xFFFFFFFF);
B4788:
namespace\f65(($l7 + 1336) & 0xFFFFFFFF, ($l7 + 9664) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 1352));
namespace\__storeI64($l7 + 9624, $l11);
namespace\__storeI64($l7 + 9616, (namespace\__loadI64($l7 + 1344)));
namespace\__storeI64($l7 + 9608, (namespace\__loadI64($l7 + 1336)));
if ((($l8 < 1))) { goto B4802; }
namespace\f64(($l7 + 9664) & 0xFFFFFFFF);
B4802:
F1089::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 9608) & 0xFFFFFFFF, $l6);
if ((($l11 < 1))) { goto B4808; }
namespace\f64(($l7 + 9608) & 0xFFFFFFFF);
B4808:
if (((namespace\__loadI328U($l7 + 8824)))) { goto B4771; }
namespace\__storeI64($l7 + 9503, 0);
namespace\__storeI64($l7 + 9496, 0);
goto B4772;
B4773:
if ((($l11 < 1))) { goto B4820; }
namespace\f64(($l7 + 9832) & 0xFFFFFFFF);
B4820:
namespace\__storeI64($l7 + 9503, 0);
namespace\__storeI64($l7 + 9496, 0);
B4772:
$l20 = 0.0;
$l2 = 0;
$l75 = -1.0;
$l12 = 0;
$l1 = 0;
$l14 = 0;
$l3 = 0;
$l17 = 0;
$l5 = 0;
$l13 = 0;
$l19 = 0.0;
$l76 = -1.0;
$l77 = -1.0;
$l22 = -1.0;
$l44 = 0;
goto B4770;
B4771:
namespace\__storeI64($l7 + 9496, (namespace\__loadI64($l7 + 8849)));
namespace\__storeI64($l7 + 9503, (namespace\__loadI64($l7 + 8856)));
$l19 = (namespace\__loadF64($l7 + 8840));
$l20 = (namespace\__loadF64($l7 + 8832));
$l13 = (namespace\__loadI3216U($l7 + 8894));
$l5 = (namespace\__loadI3216U($l7 + 8892));
$l17 = (namespace\__loadI3216U($l7 + 8890));
$l3 = (namespace\__loadI3216U($l7 + 8888));
$l14 = (namespace\__loadI3216U($l7 + 8886));
$l1 = (namespace\__loadI3216U($l7 + 8884));
$l12 = (namespace\__loadI3216U($l7 + 8882));
$l2 = (namespace\__loadI3216U($l7 + 8880));
$l44 = (namespace\__loadI328U($l7 + 8848));
$l22 = (namespace\__loadF32($l7 + 8864));
$l77 = (namespace\__loadF32($l7 + 8868));
$l76 = (namespace\__loadF32($l7 + 8872));
$l75 = (namespace\__loadF32($l7 + 8876));
B4770:
F1059::run(($l7 + 10688) & 0xFFFFFFFF, ($l7 + 9776) & 0xFFFFFFFF, $l6);
if ((($l15 < 1))) { goto B4881; }
namespace\f64(($l7 + 9776) & 0xFFFFFFFF);
B4881:
if ((((namespace\__loadI328U($l7 + 10688)) === 1))) { goto B4886; }
$l6 = 0;
goto B3943;
B4886:
namespace\__storeI64($l7 + 10672, (namespace\__loadI64($l42)));
namespace\__storeI64($l7 + 10679, (namespace\__loadI64($l42 + 7)));
namespace\__storeI32($l7 + 10664, (namespace\__loadI32($l18)));
namespace\__storeI3216($l7 + 10668, (namespace\__loadI3216U($l18 + 4)));
$l42 = (namespace\__loadI328U($l7 + 10696));
$l8 = (namespace\__loadI64($l7 + 10712));
$l10 = (namespace\__loadI328U($l7 + 10720));
$l18 = (namespace\__loadI328U($l7 + 10721));
$l4 = (namespace\__loadI328U($l7 + 10728));
$l16 = (namespace\__loadI64($l7 + 10744));
$l47 = (namespace\__loadI328U($l7 + 10752));
$l68 = (namespace\__loadI328U($l7 + 10753));
$l15 = (namespace\__loadI64($l7 + 10760));
$l11 = (namespace\__loadI64($l7 + 10768));
$l66 = (namespace\__loadI328U($l7 + 10776));
namespace\__storeI64($l7 + 10655, (namespace\__loadI64($l43 + 7)));
namespace\__storeI64($l7 + 10648, (namespace\__loadI64($l43)));
namespace\__storeI3216($l7 + 10644, (namespace\__loadI3216U($l46 + 4)));
namespace\__storeI32($l7 + 10640, (namespace\__loadI32($l46)));
namespace\__storeI64($l7 + 8831, (namespace\__loadI64($l48 + 7)));
namespace\__storeI64($l7 + 8824, (namespace\__loadI64($l48)));
namespace\__storeI64($l7 + 9391, (namespace\__loadI64($l7 + 9503)));
namespace\__storeI64($l7 + 9384, (namespace\__loadI64($l7 + 9496)));
$l6 = 2;
$l48 = $l9;
$l9 = $l44;
goto B3942;
B4067:
if ((($l8 < 1))) { goto B4944; }
namespace\f64(($l7 + 10112) & 0xFFFFFFFF);
B4944:
$l6 = $l12 & 1;
$l42 = $l9;
goto B3942;
B4002:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l9 = ((namespace\__shru64(50462976, ((($l2 << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
$l12 = 1;
continue 1;
}
B3943:
B3942:
if (((((((namespace\__loadI328U($l0)) + 4294967291) & 0xFFFFFFFF) & 255) < 2))) { goto B1073; }
goto B1072;
B1207:
F1070::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6, 50.0);
namespace\__storeI64($l7 + 8400, (namespace\__loadI64($l7 + 5272)));
namespace\__storeI64($l7 + 8392, (namespace\__loadI64($l7 + 5264)));
namespace\__storeI64($l7 + 8384, (namespace\__loadI64($l7 + 5256)));
namespace\__storeI64($l7 + 8408, (namespace\__loadI64($l7 + 5280)));
namespace\__storeI64($l7 + 8416, (namespace\__loadI64($l7 + 5288)));
namespace\__storeI64($l7 + 8424, (namespace\__loadI64($l7 + 5296)));
namespace\__copy($__bloodpdfEngineM, ($l0 + 1136) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF, 48);
$l9 = 1;
goto B99;
B1206:
$l9 = 0;
$l4 = (namespace\f63(1219528, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
namespace\__storeI328($l0 + 3089, (($l4 < 4)) ? $l4 : 4);
$l9 = 1;
goto B99;
B1205:
F1083::run(($l7 + 1152) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI64($l7 + 1152)) !== 1))) { goto B99; }
namespace\__storeI64($l0 + 2920, (namespace\__loadI64($l7 + 1160)));
$l9 = 1;
goto B99;
B1204:
$t1366 = (namespace\f63(1219792, $l4));
if ($t1366 === 0) { goto B1061; } elseif ($t1366 === 1) { goto B1062; } elseif ($t1366 === 2) { goto B1063; } elseif ($t1366 === 3) { goto B1064; } elseif ($t1366 === 4) { goto B1065; } elseif ($t1366 === 5) { goto B1066; } else { goto B99; }
B1203:
$t1368 = (namespace\f63(1220560, $l4));
if ($t1368 === 0) { goto B1055; } elseif ($t1368 === 1) { goto B1056; } elseif ($t1368 === 2) { goto B1057; } elseif ($t1368 === 3) { goto B1058; } elseif ($t1368 === 4) { goto B1059; } elseif ($t1368 === 5) { goto B1060; } else { goto B99; }
B1202:
$l4 = (F1090::run($l4)) & 255;
if ((($l4 === 10))) { goto B99; }
namespace\__storeI328($l0 + 3090, $l4);
$l9 = 1;
goto B99;
B1201:
$l2 = (namespace\f322($l4, 1219672));
$l4 = (namespace\f322($l4, 1221504)) & 1;
namespace\__storeI328($l0 + 3093, ($l2 & 1) ? (($l4) ? 3 : 1) : (($l4) ? 2 : 0));
$l9 = 1;
goto B99;
B1200:
if (((((namespace\f322($l3, 1234184)) & 1) === 0))) { goto B5024; }
F1028::run(($l7 + 8384) & 0xFFFFFFFF, $l3, 47);
$l11 = 4;
$l8 = (namespace\__loadI64($l7 + 8392));
if ((!((4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B5030; }
$t1377 = namespace\__loadI32($l7 + 8384);
$t1378 = namespace\__loadI64($l7 + 8400);
namespace\f325($t1377, $l8, $t1378);
goto B99;
B5030:
if (((((int)(($l8 === 0))) === 0))) { goto B5041; }
$l15 = 0;
$l4 = 0;
$l2 = 1054544;
$l9 = 0;
goto B5040;
B5041:
$t1380 = namespace\__loadI32($l7 + 8384);
namespace\f65(($l7 + 1064) & 0xFFFFFFFF, $t1380);
$l4 = (int)(($l8 !== 1));
$l15 = (namespace\__loadI64($l7 + 1080));
$l11 = (namespace\__loadI64($l7 + 1072));
$l9 = (namespace\__loadI32($l7 + 1068));
$l2 = (namespace\__loadI32($l7 + 1064));
B5040:
namespace\__storeI64($l7 + 8840, $l15);
namespace\__storeI64($l7 + 8832, $l11);
namespace\__storeI32($l7 + 8828, $l9);
namespace\__storeI32($l7 + 8824, $l2);
if ((($l4 === 0))) { goto B5067; }
$t1386 = namespace\__loadI32($l7 + 8384);
namespace\f65(($l7 + 1040) & 0xFFFFFFFF, ($t1386 + 24) & 0xFFFFFFFF);
namespace\__storeI64($l7 + 10016, (namespace\__loadI64($l7 + 1056)));
namespace\__storeI64($l7 + 10008, (namespace\__loadI64($l7 + 1048)));
namespace\__storeI64($l7 + 10000, (namespace\__loadI64($l7 + 1040)));
goto B5066;
B5067:
if (((((F1091::run(($l7 + 8824) & 0xFFFFFFFF)) & 1) === 0))) { goto B5080; }
$l11 = (namespace\__loadI64($l7 + 8840));
namespace\__storeI64($l7 + 10016, $l11);
namespace\__storeI64($l7 + 10008, (namespace\__loadI64($l7 + 8832)));
namespace\__storeI64($l7 + 10000, (namespace\__loadI64($l7 + 8824)));
if ((($l11 > 0))) { goto B5091; }
if ((($l11 !== -5764607523034234880))) { goto B5066; }
B5091:
namespace\f73(($l7 + 10000) & 0xFFFFFFFF);
goto B5066;
B5080:
namespace\__store24($l7 + 10000, 0, 4, 1054544);
B5066:
namespace\__storeI64($l7 + 9240, (namespace\__loadI64($l7 + 10016)));
namespace\__storeI64($l7 + 9232, (namespace\__loadI64($l7 + 10008)));
namespace\__storeI64($l7 + 9224, (namespace\__loadI64($l7 + 10000)));
if (((($l8 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B5112; }
$t1401 = namespace\__loadI32($l7 + 8384);
namespace\f65(($l7 + 1016) & 0xFFFFFFFF, ($t1401 + 48) & 0xFFFFFFFF);
namespace\__storeI64($l7 + 9960, (namespace\__loadI64($l7 + 1032)));
namespace\__storeI64($l7 + 9952, (namespace\__loadI64($l7 + 1024)));
namespace\__storeI64($l7 + 9944, (namespace\__loadI64($l7 + 1016)));
goto B5111;
B5112:
if (((((F1091::run(($l7 + 8824) & 0xFFFFFFFF)) & 1) === 0))) { goto B5125; }
$l11 = (namespace\__loadI64($l7 + 8840));
namespace\__storeI64($l7 + 9960, $l11);
namespace\__storeI64($l7 + 9952, (namespace\__loadI64($l7 + 8832)));
namespace\__storeI64($l7 + 9944, (namespace\__loadI64($l7 + 8824)));
if ((($l11 > 0))) { goto B5136; }
if ((($l11 !== -5764607523034234880))) { goto B5111; }
B5136:
namespace\f73(($l7 + 9944) & 0xFFFFFFFF);
goto B5111;
B5125:
namespace\__store24($l7 + 9944, 0, 4, 1054544);
B5111:
namespace\__storeI64($l7 + 10296, (namespace\__loadI64($l7 + 9960)));
namespace\__storeI64($l7 + 10288, (namespace\__loadI64($l7 + 9952)));
namespace\__storeI64($l7 + 10280, (namespace\__loadI64($l7 + 9944)));
$l4 = (namespace\__loadI32($l7 + 8384));
if ((($l8 !== 4))) { goto B5159; }
namespace\f65(($l7 + 992) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
namespace\__storeI64($l7 + 9904, (namespace\__loadI64($l7 + 1008)));
namespace\__storeI64($l7 + 9896, (namespace\__loadI64($l7 + 1000)));
namespace\__storeI64($l7 + 9888, (namespace\__loadI64($l7 + 992)));
$t1420 = namespace\__loadI64($l7 + 8400);
namespace\f325($l4, 4, $t1420);
goto B5158;
B5159:
$t1421 = namespace\__loadI64($l7 + 8400);
namespace\f325($l4, $l8, $t1421);
if (((((F1091::run(($l7 + 9224) & 0xFFFFFFFF)) & 1) === 0))) { goto B5175; }
$l8 = (namespace\__loadI64($l7 + 9240));
namespace\__storeI64($l7 + 9904, $l8);
namespace\__storeI64($l7 + 9896, (namespace\__loadI64($l7 + 9232)));
namespace\__storeI64($l7 + 9888, (namespace\__loadI64($l7 + 9224)));
if ((($l8 > 0))) { goto B5186; }
if ((($l8 !== -5764607523034234880))) { goto B5158; }
B5186:
namespace\f73(($l7 + 9888) & 0xFFFFFFFF);
goto B5158;
B5175:
namespace\__store24($l7 + 9888, 0, 4, 1054544);
B5158:
namespace\__storeI64($l7 + 10240, (namespace\__loadI64($l7 + 9904)));
namespace\__storeI64($l7 + 10232, (namespace\__loadI64($l7 + 9896)));
namespace\__storeI64($l7 + 10224, (namespace\__loadI64($l7 + 9888)));
namespace\__storeI64($l7 + 10172, 0);
namespace\__storeI32($l7 + 10168, 1098060);
namespace\__storeI64($l7 + 10180, 0);
namespace\__storeI32($l7 + 10188, 0);
namespace\f192(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 10168) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 8840)) < 1))) { goto B5211; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B5211:
namespace\f187(($l7 + 10168) & 0xFFFFFFFF, 1094609, 3, 4054531921);
namespace\f192(($l7 + 10280) & 0xFFFFFFFF, ($l7 + 10168) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B5219; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B5219:
F1092::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 10168) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10184)) < 1))) { goto B5226; }
namespace\f64(($l7 + 10168) & 0xFFFFFFFF);
B5226:
$l4 = ($l0 + 512) & 0xFFFFFFFF;
F1093::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l7 + 5256) & 0xFFFFFFFF, 88);
namespace\__storeI64($l7 + 10116, 0);
namespace\__storeI32($l7 + 10112, 1098060);
namespace\__storeI64($l7 + 10124, 0);
namespace\__storeI32($l7 + 10132, 0);
namespace\f192(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B5240; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B5240:
namespace\f187(($l7 + 10112) & 0xFFFFFFFF, 1094609, 3, 4054531921);
namespace\f192(($l7 + 10224) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10240)) < 1))) { goto B5248; }
namespace\f64(($l7 + 10224) & 0xFFFFFFFF);
B5248:
F1092::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10128)) < 1))) { goto B5255; }
namespace\f64(($l7 + 10112) & 0xFFFFFFFF);
B5255:
$l4 = ($l0 + 424) & 0xFFFFFFFF;
F1093::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l7 + 5256) & 0xFFFFFFFF, 88);
if ((((namespace\__loadI64($l0 + 2208)) < 1))) { goto B5264; }
namespace\f64(($l0 + 2192) & 0xFFFFFFFF);
B5264:
namespace\__storeI64($l0 + 2196, 0);
namespace\__storeI32($l0 + 2192, 1098060);
namespace\__storeI64($l0 + 2204, 0);
namespace\__storeI32($l0 + 2212, 0);
goto B694;
B5024:
namespace\f65(($l7 + 1112) & 0xFFFFFFFF, $l3);
namespace\__storeI64($l7 + 10072, (namespace\__loadI64($l7 + 1128)));
namespace\__storeI64($l7 + 10064, (namespace\__loadI64($l7 + 1120)));
namespace\__storeI64($l7 + 10056, (namespace\__loadI64($l7 + 1112)));
if (((((int)((((F1033::run(($l7 + 10056) & 0xFFFFFFFF)) & 255) === 0))) === 0))) { goto B5284; }
F887::run(($l7 + 1088) & 0xFFFFFFFF, ($l7 + 10056) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1104));
namespace\__storeI64($l7 + 9848, $l8);
namespace\__storeI64($l7 + 9840, (namespace\__loadI64($l7 + 1096)));
namespace\__storeI64($l7 + 9832, (namespace\__loadI64($l7 + 1088)));
$l4 = (namespace\f66(($l7 + 9832) & 0xFFFFFFFF, 1234112));
if ((($l8 < 1))) { goto B5298; }
namespace\f64(($l7 + 9832) & 0xFFFFFFFF);
B5298:
if (((($l4 & 1) === 0))) { goto B5283; }
B5284:
F1092::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 10056) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10072)) < 1))) { goto B5307; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B5307:
$l4 = ($l0 + 512) & 0xFFFFFFFF;
F1093::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l7 + 5256) & 0xFFFFFFFF, 88);
F1093::run(($l0 + 424) & 0xFFFFFFFF);
namespace\__storeI64($l0 + 428, 0);
namespace\__storeI32($l0 + 424, 1098060);
namespace\__storeI64($l0 + 436, 0);
namespace\__storeI32($l0 + 444, 0);
namespace\__storeI64($l0 + 452, 0);
namespace\__storeI32($l0 + 448, 1098060);
namespace\__storeI64($l0 + 460, 0);
namespace\__storeI32($l0 + 468, 0);
namespace\__storeI64($l0 + 476, 0);
namespace\__storeI32($l0 + 472, 1098060);
namespace\__storeI64($l0 + 484, 0);
namespace\__storeI64($l0 + 492, 0);
namespace\__storeI64($l0 + 500, 1);
if ((((namespace\__loadI64($l0 + 2208)) < 1))) { goto B5330; }
namespace\f64(($l0 + 2192) & 0xFFFFFFFF);
B5330:
namespace\__storeI64($l0 + 2196, 0);
namespace\__storeI32($l0 + 2192, 1098060);
namespace\__storeI64($l0 + 2204, 0);
namespace\__storeI32($l0 + 2212, 0);
goto B694;
B5283:
namespace\__storeI64($l7 + 9792, (namespace\__loadI64($l7 + 10072)));
namespace\__storeI64($l7 + 9784, (namespace\__loadI64($l7 + 10064)));
namespace\__storeI64($l7 + 9776, (namespace\__loadI64($l7 + 10056)));
$l4 = ($l0 + 2192) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2208)) < 1))) { goto B5349; }
namespace\f64($l4);
B5349:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9792)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9784)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9776)));
F1093::run(($l0 + 512) & 0xFFFFFFFF);
namespace\__storeI64($l0 + 516, 0);
namespace\__storeI32($l0 + 512, 1098060);
namespace\__storeI64($l0 + 524, 0);
namespace\__storeI32($l0 + 532, 0);
namespace\__storeI64($l0 + 540, 0);
namespace\__storeI32($l0 + 536, 1098060);
namespace\__storeI64($l0 + 548, 0);
namespace\__storeI32($l0 + 556, 0);
namespace\__storeI64($l0 + 564, 0);
namespace\__storeI32($l0 + 560, 1098060);
namespace\__storeI64($l0 + 572, 0);
namespace\__storeI64($l0 + 580, 0);
namespace\__storeI64($l0 + 588, 1);
F1093::run(($l0 + 424) & 0xFFFFFFFF);
namespace\__storeI64($l0 + 428, 0);
namespace\__storeI32($l0 + 424, 1098060);
namespace\__storeI64($l0 + 436, 0);
namespace\__storeI32($l0 + 444, 0);
namespace\__storeI64($l0 + 452, 0);
namespace\__storeI32($l0 + 448, 1098060);
namespace\__storeI64($l0 + 460, 0);
namespace\__storeI32($l0 + 468, 0);
namespace\__storeI64($l0 + 476, 0);
namespace\__storeI32($l0 + 472, 1098060);
namespace\__storeI64($l0 + 484, 0);
namespace\__storeI64($l0 + 492, 0);
namespace\__storeI64($l0 + 500, 1);
goto B694;
B1199:
namespace\__storeI64($l7 + 8384, 0);
namespace\__storeI64($l7 + 8392, 0);
namespace\__storeI64($l7 + 8400, 0);
namespace\f65(($l7 + 968) & 0xFFFFFFFF, $l3);
$l15 = (namespace\__loadI64($l7 + 984));
namespace\__storeI64($l7 + 8840, $l15);
$l16 = (namespace\__loadI64($l7 + 976));
namespace\__storeI64($l7 + 8832, $l16);
namespace\__storeI64($l7 + 8824, (namespace\__loadI64($l7 + 968)));
F887::run(($l7 + 944) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 960));
namespace\__storeI64($l7 + 10296, $l8);
$l11 = (namespace\__loadI64($l7 + 952));
namespace\__storeI64($l7 + 10288, $l11);
namespace\__storeI32($l7 + 10284, (namespace\__loadI32($l7 + 948)));
$l2 = (namespace\__loadI32($l7 + 944));
namespace\__storeI32($l7 + 10280, $l2);
$l4 = 0;
$l9 = (int)(($l8 < -6917529027641081856));
if ((((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l11) !== 4))) { goto B5416; }
$l4 = (int)(((namespace\__loadI32((($l9) ? (($l7 + 10280) & 0xFFFFFFFF) : $l2))) === 1701736302));
B5416:
if ((($l8 < 1))) { goto B5423; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B5423:
if ((($l4 === 0))) { goto B5431; }
if ((($l15 < 1))) { goto B5434; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B5434:
namespace\__zero24($l7 + 4352);
goto B5430;
B5431:
$l8 = 0;
$l11 = (($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $l16;
if ((($l11 !== 0))) { goto B5445; }
$l8 = 0;
$l4 = 0;
if ((($l15 < 1))) { goto B5429; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
$l8 = 0;
goto B5429;
B5445:
$l9 = ($l7 + 5264) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B5465; }
$t1484 = namespace\__loadI32($l7 + 8824);
$l15 = (namespace\__loadI64($l7 + 8840));
$l4 = (((($l15 < -6917529027641081856)) ? (($l7 + 8824) & 0xFFFFFFFF) : $t1484) + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = (namespace\__loadI328U($l4));
if ((($l2 === 34))) { goto B5464; }
if ((($l2 === 39))) { goto B5464; }
if ((($l2 > 32))) { goto B5463; }
if (((((((namespace\__shru64(4294981120, $l2)) & 0xFFFFFFFF)) & 1) === 0))) { goto B5463; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
B5465:
if ((((namespace\__loadI64($l7 + 8840)) < 1))) { goto B5485; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B5485:
$l4 = (namespace\__loadI32($l7 + 8384));
$l8 = (namespace\__loadI64($l7 + 8392));
if ((($l8 === 0))) { goto B5462; }
if (((((F1094::run($l4, $l8)) & 1) === 0))) { goto B5462; }
namespace\__storeI64($l7 + 4368, (namespace\__loadI64($l7 + 8400)));
namespace\__storeI64($l7 + 4360, (namespace\__loadI64($l7 + 8392)));
namespace\__storeI64($l7 + 4352, (namespace\__loadI64($l7 + 8384)));
goto B5430;
B5464:
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l8 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 !== $l8))) { goto B5513; }
$l8 = $l11;
goto B5461;
B5513:
if ((((namespace\__loadI328U($l4)) === $l2))) { goto B5461; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B5463:
if ((($l15 < 1))) { goto B5458; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
goto B5458;
B5462:
$l11 = (namespace\__loadI64($l7 + 8400));
goto B5428;
B5461:
namespace\f67(($l7 + 920) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF, $l15, $l8);
namespace\__storeI64($l7 + 9240, (namespace\__loadI64($l7 + 936)));
namespace\__storeI64($l7 + 9232, (namespace\__loadI64($l7 + 928)));
namespace\__storeI64($l7 + 9224, (namespace\__loadI64($l7 + 920)));
F1095::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B5544; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B5544:
if ((((namespace\__loadI328U($l7 + 5256)) === 0))) { goto B5550; }
$l8 = namespace\__add64($l8, (((int)((($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))))));
$l4 = (namespace\f74(($l7 + 8384) & 0xFFFFFFFF, 24, 4018314813));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l4, (namespace\__loadI64($l9)));
continue 1;
B5550:
break;
}
if ((((namespace\__loadI64($l7 + 8840)) < 1))) { goto B5458; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B5458:
$l11 = (namespace\__loadI64($l7 + 8400));
$l8 = (namespace\__loadI64($l7 + 8392));
$l4 = (namespace\__loadI32($l7 + 8384));
goto B5428;
B5430:
$t1522 = namespace\__loadI32($l0 + 2168);
$t1523 = namespace\__loadI64($l0 + 2176);
$t1524 = namespace\__loadI64($l0 + 2184);
F1081::run($t1522, $t1523, $t1524);
namespace\__storeI64($l0 + 2184, (namespace\__loadI64($l7 + 4368)));
namespace\__storeI64($l0 + 2176, (namespace\__loadI64($l7 + 4360)));
namespace\__storeI64($l0 + 2168, (namespace\__loadI64($l7 + 4352)));
$l9 = 1;
goto B99;
B5429:
$l11 = 0;
B5428:
F1081::run($l4, $l8, $l11);
$l9 = 0;
goto B99;
B1198:
F1096::run(($l0 + 512) & 0xFFFFFFFF, $l3);
$l9 = 1;
goto B99;
B1197:
F1097::run(($l0 + 512) & 0xFFFFFFFF, $l3);
$l9 = 1;
goto B99;
B1196:
F1096::run(($l0 + 424) & 0xFFFFFFFF, $l3);
$l9 = 1;
goto B99;
B1195:
F1097::run(($l0 + 424) & 0xFFFFFFFF, $l3);
$l9 = 1;
goto B99;
B1194:
$l8 = (F1033::run($l4));
if (((($l8 & 255) !== 1))) { goto B99; }
namespace\__storeI6432($l0 + 2992, (($l8 >> 32) & 4294967295));
$l9 = 1;
goto B99;
B1193:
$l12 = ($l0 + 1328) & 0xFFFFFFFF;
F928::run($l12, 1221192);
$t1531 = (namespace\f63(1221216, $l4));
if ($t1531 === 0) { goto B5628; } elseif ($t1531 === 1) { goto B5627; } elseif ($t1531 === 2) { goto B5626; } else { goto B5625; }
B5628:
namespace\__storeI64($l0 + 2864, 0);
namespace\__storeI64($l0 + 2856, 0);
namespace\__storeI64($l0 + 2024, 0);
namespace\__storeI64($l0 + 2032, 0);
namespace\__storeI328($l0 + 2040, 0);
goto B1140;
B5627:
namespace\__storeI64($l0 + 2864, 4607182418800017408);
namespace\__storeI64($l0 + 2856, 4607182418800017408);
namespace\__storeI64($l0 + 2024, 0);
namespace\__storeI64($l0 + 2032, 0);
namespace\__storeI328($l0 + 2040, 0);
goto B1140;
B5626:
namespace\__storeI64($l0 + 2864, 4607182418800017408);
namespace\__storeI64($l0 + 2856, 0);
namespace\__storeI64($l0 + 2024, 0);
namespace\__storeI64($l0 + 2032, 0);
namespace\__storeI328($l0 + 2040, 0);
goto B1140;
B5625:
namespace\f934(($l7 + 8384) & 0xFFFFFFFF, $l3);
$l16 = (namespace\__loadI64($l7 + 8392));
if ((namespace\__ltu64(-4, ((\is_int($v64 = $l16 + -4) ? $v64 : namespace\__add64($l16, -4)))))) { goto B5655; }
$t1534 = namespace\__loadI32($l7 + 8384);
$t1535 = namespace\__loadI64($l7 + 8400);
namespace\f325($t1534, $l16, $t1535);
goto B1185;
B5655:
namespace\__zero24($l7 + 8824);
namespace\__storeI64($l7 + 9228, 0);
namespace\__storeI32($l7 + 9224, 1098060);
namespace\__storeI64($l7 + 9236, 0);
namespace\__storeI32($l7 + 9244, 0);
$l17 = ($l7 + 5281) & 0xFFFFFFFF;
$l70 = (namespace\__loadI64($l7 + 8400));
$l1 = (namespace\__loadI32($l7 + 8384));
$l14 = 0;
$l8 = 0;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l1 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l8))) { goto B5691; }
F887::run(($l7 + 896) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 912));
namespace\__storeI64($l7 + 10296, $l11);
$l15 = (namespace\__loadI64($l7 + 904));
namespace\__storeI64($l7 + 10288, $l15);
namespace\__storeI32($l7 + 10284, (namespace\__loadI32($l7 + 900)));
$l9 = (namespace\__loadI32($l7 + 896));
namespace\__storeI32($l7 + 10280, $l9);
$l10 = (int)(($l11 < -6917529027641081856));
$l63 = ($l10) ? (((($l11 >> 56) & 255)) & 31) : $l15;
$l15 = (\is_int($v64 = $l63 + -4) ? $v64 : namespace\__add64($l63, -4));
if ((((3 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B5686; }
$l9 = ($l10) ? (($l7 + 10280) & 0xFFFFFFFF) : $l9;
$t1544 = ($l15 & 0xFFFFFFFF);
if ($t1544 === 0) { goto B5690; } elseif ($t1544 === 1) { goto B5686; } elseif ($t1544 === 2) { goto B5686; } elseif ($t1544 === 3) { goto B5689; } else { goto B5690; }
B5691:
namespace\f325($l1, $l16, $l70);
$l8 = (namespace\__loadI64($l7 + 8832));
$l4 = (int)(($l8 !== 0));
if (($l4)) { goto B5687; }
if (($l14 & 255)) { goto B5687; }
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B5723; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B5723:
if ((((namespace\__loadI64($l7 + 8840)) === 0))) { goto B1185; }
namespace\f85((namespace\__loadI6432U($l7 + 8824)));
goto B1185;
B5690:
if ((((namespace\__loadI32($l9)) === 1869903201))) { goto B5688; }
goto B5686;
B5689:
if (((namespace\f21($l9, 1051173, 7)))) { goto B5686; }
B5688:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if (((($l14 & 255) === 0))) { goto B5746; }
if ((($l11 < 1))) { goto B5749; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B5749:
namespace\f325($l1, $l16, $l70);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B5755; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B5755:
if ((((namespace\__loadI64($l7 + 8840)) === 0))) { goto B1185; }
namespace\f85((namespace\__loadI6432U($l7 + 8824)));
goto B1185;
B5746:
$l4 = (int)(((namespace\__loadI64($l7 + 8832)) !== 0));
$l3 = 0;
if ((($l63 !== 7))) { goto B5771; }
$l3 = ((namespace\f21($l9, 1051173, 7))) ? 0 : 9;
B5771:
$l2 = $l4 | $l2;
$l21 = 0.0;
$l14 = 1;
$l19 = 0.0;
if ((($l11 < 1))) { continue 2; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
$l19 = 0.0;
continue 2;
B5687:
if (($l4)) { goto B5790; }
namespace\__storeI64($l0 + 2856, 4607182418800017408);
$l11 = (namespace\__loadI64($l7 + 8840));
goto B5789;
B5790:
$l4 = (namespace\__loadI32($l7 + 8824));
namespace\__storeF64($l0 + 2856, (namespace\__loadF64($l4)));
$l11 = (namespace\__loadI64($l7 + 8840));
if ((($l8 === 1))) { goto B5789; }
$l20 = (namespace\__loadF64((($l4 + 8) & 0xFFFFFFFF)));
if (((((int)(($l11 === 0))) === 0))) { goto B5788; }
goto B5787;
B5789:
if (((((int)(($l11 === 0))) === 0))) { goto B5812; }
$l20 = 1.0;
goto B5787;
B5812:
$l20 = 1.0;
$l4 = (namespace\__loadI32($l7 + 8824));
B5788:
namespace\f85($l4);
B5787:
namespace\__storeF64($l0 + 2864, $l20);
if (($l14 & 255)) { goto B5826; }
$l19 = 0.0;
$l3 = 2;
$l21 = 0.0;
goto B5825;
B5826:
namespace\__storeI32($l7 + 5259, (namespace\__loadI32($l7 + 10171)));
namespace\__storeI32($l7 + 5256, (namespace\__loadI32($l7 + 10168)));
B5825:
namespace\__storeI328($l0 + 2040, $l3);
namespace\__storeF64($l0 + 2032, $l19);
namespace\__storeF64($l0 + 2024, $l21);
namespace\__storeI32($l0 + 2041, (namespace\__loadI32($l7 + 5256)));
namespace\__storeI32($l0 + 2044, (namespace\__loadI32($l7 + 5259)));
$l8 = (namespace\__loadI64($l7 + 9240));
$t1584 = namespace\__loadI64($l7 + 9232);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t1584) === 0))) { goto B5846; }
F932::run($l12, 1221192, ($l7 + 9224) & 0xFFFFFFFF, $l6);
if ((($l8 < 1))) { goto B1140; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
goto B1140;
B5846:
if ((($l8 < 1))) { goto B1140; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
goto B1140;
B5686:
F890::run(($l7 + 880) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 888));
$l15 = (namespace\__loadI64($l7 + 880));
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B5868; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B5868:
$l63 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((($l15 !== 1))) { goto B5683; }
$l20 = \unpack('e', \pack('q', $l11))[1];
if (((((((int)(($l20 < (0.0)))) | $l2) & 1) === 0))) { goto B5877; }
namespace\f325($l1, $l16, $l70);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B5882; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B5882:
if ((((namespace\__loadI64($l7 + 8840)) === 0))) { goto B1185; }
namespace\f85((namespace\__loadI6432U($l7 + 8824)));
goto B1185;
B5877:
$t1599 = namespace\__loadI64($l7 + 8832);
if ((((1 ^ \PHP_INT_MIN) < ($t1599 ^ \PHP_INT_MIN)))) { goto B5895; }
namespace\__storeI64((namespace\f74(($l7 + 8824) & 0xFFFFFFFF, 8, 1969480345)), $l11);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = 0;
continue 1;
B5895:
break;
}
if (($l14 & 255)) { goto B5908; }
$l21 = 0.0;
$l14 = 1;
$l19 = 0.0;
$l3 = 1;
$l8 = $l63;
$l2 = 1;
if ((($l20 == (0.0)))) { continue 1; }
namespace\f325($l1, $l16, $l70);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B5920; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B5920:
if ((((namespace\__loadI64($l7 + 8840)) === 0))) { goto B1185; }
namespace\f85((namespace\__loadI6432U($l7 + 8824)));
goto B1185;
B5908:
namespace\f325($l1, $l16, $l70);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B5934; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B5934:
if ((((namespace\__loadI64($l7 + 8840)) === 0))) { goto B1185; }
namespace\f85((namespace\__loadI6432U($l7 + 8824)));
goto B1185;
B5683:
F1058::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6, 1);
if ((((namespace\__loadI328U($l7 + 5256)) === 1))) { goto B5948; }
namespace\f325($l1, $l16, $l70);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B5953; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B5953:
if ((((namespace\__loadI64($l7 + 8840)) === 0))) { goto B1185; }
namespace\f85((namespace\__loadI6432U($l7 + 8824)));
goto B1185;
B5948:
namespace\__storeI32($l7 + 10112, (namespace\__loadI32($l17)));
namespace\__storeI32($l7 + 10115, (namespace\__loadI32($l17 + 3)));
if (((($l14 & 255) === 0))) { goto B5970; }
namespace\f325($l1, $l16, $l70);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B5974; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B5974:
if ((((namespace\__loadI64($l7 + 8840)) === 0))) { goto B1185; }
namespace\f85((namespace\__loadI6432U($l7 + 8824)));
goto B1185;
B5970:
$l3 = (namespace\__loadI328U($l7 + 5280));
$l19 = (namespace\__loadF64($l7 + 5272));
$l21 = (namespace\__loadF64($l7 + 5264));
namespace\__storeI32($l7 + 10168, (namespace\__loadI32($l7 + 10112)));
namespace\__storeI32($l7 + 10171, (namespace\__loadI32($l7 + 10115)));
namespace\__storeI64($l7 + 10224, (namespace\__loadI64($l4)));
namespace\__storeI64($l7 + 10232, (namespace\__loadI64($l4 + 8)));
$l8 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 10240, $l8);
$l11 = (namespace\__loadI64($l7 + 8832));
if ((($l8 > 0))) { goto B6007; }
if ((($l8 !== -5764607523034234880))) { goto B6006; }
B6007:
namespace\f73(($l7 + 10224) & 0xFFFFFFFF);
B6006:
$l4 = (int)(($l11 !== 0));
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B6016; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B6016:
$l2 = $l4 | $l2;
namespace\__storeI64($l7 + 9240, (namespace\__loadI64($l7 + 10240)));
namespace\__storeI64($l7 + 9232, (namespace\__loadI64($l7 + 10232)));
namespace\__storeI64($l7 + 9224, (namespace\__loadI64($l7 + 10224)));
$l14 = 1;
$l8 = $l63;
continue 1;
}
B1192:
$t1645 = namespace\__loadI328U($l0 + 3074);
$l4 = (F885::run($l4)) & 255;
namespace\__storeI328($l0 + 3074, (($l4 === 9)) ? $t1645 : $l4);
$l9 = 1;
goto B99;
B1191:
$t1647 = namespace\__loadI328U($l0 + 3073);
$l4 = (F1098::run($l4)) & 255;
namespace\__storeI328($l0 + 3073, (($l4 === 8)) ? $t1647 : $l4);
$l9 = 1;
goto B99;
B1190:
$l4 = (F61::run($l4)) & 255;
if ((($l4 === 12))) { goto B99; }
namespace\__storeI328($l0 + 3072, $l4);
$l9 = 1;
goto B99;
B1189:
namespace\f934(($l7 + 4584) & 0xFFFFFFFF, $l4);
$l10 = (namespace\__loadI32($l7 + 4584));
$l11 = (namespace\__loadI64($l7 + 4592));
if ((namespace\__ltu64(((\is_int($v64 = $l11 + -3) ? $v64 : namespace\__add64($l11, -3))), -2))) { goto B1045; }
$l12 = 0;
$l8 = 0;
$l16 = (namespace\__loadI64($l7 + 4600));
$l1 = 0;
$l2 = 0;
$l9 = 0;
goto B1046;
B1188:
$t1656 = (namespace\f63(1219600, $l4));
if ($t1656 === 0) { goto B1042; } elseif ($t1656 === 1) { goto B1043; } elseif ($t1656 === 2) { goto B1044; } else { goto B99; }
B1187:
$t1658 = (namespace\f63(1220104, $l4));
if ($t1658 === 0) { goto B1038; } elseif ($t1658 === 1) { goto B1039; } elseif ($t1658 === 2) { goto B1040; } elseif ($t1658 === 3) { goto B1041; } else { goto B99; }
B1186:
namespace\f934(($l7 + 5256) & 0xFFFFFFFF, $l3);
$l16 = (namespace\__loadI64($l7 + 5264));
if ((($l16 !== 0))) { goto B6081; }
$t1661 = namespace\__loadI32($l7 + 5256);
$t1662 = namespace\__loadI64($l7 + 5272);
namespace\f325($t1661, 0, $t1662);
goto B1185;
B6081:
namespace\__storeI64($l7 + 8388, 0);
namespace\__storeI32($l7 + 8384, 1098060);
namespace\__storeI64($l7 + 8396, 0);
namespace\__storeI32($l7 + 8404, 0);
namespace\__storeI64($l7 + 8828, 0);
namespace\__storeI32($l7 + 8824, 1098060);
namespace\__storeI64($l7 + 8836, 0);
namespace\__storeI32($l7 + 8844, 0);
namespace\__storeI64($l7 + 9228, 0);
namespace\__storeI32($l7 + 9224, 1098060);
namespace\__storeI64($l7 + 9236, 0);
namespace\__storeI32($l7 + 9244, 0);
$l12 = ($l7 + 10616) & 0xFFFFFFFF;
$l10 = (($l7 + 8824) & 0xFFFFFFFF) | 4;
$l14 = (($l7 + 8384) & 0xFFFFFFFF) | 4;
$l63 = (namespace\__loadI64($l7 + 5272));
$l11 = $l16;
$l3 = (namespace\__loadI32($l7 + 5256));
$l4 = $l3;
$l6 = 0;
$l1 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B6121; }
F887::run(($l7 + 840) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 856));
namespace\__storeI64($l7 + 10296, $l8);
$l15 = (namespace\__loadI64($l7 + 848));
namespace\__storeI64($l7 + 10288, $l15);
namespace\__storeI32($l7 + 10284, (namespace\__loadI32($l7 + 844)));
$l2 = (namespace\__loadI32($l7 + 840));
namespace\__storeI32($l7 + 10280, $l2);
$l9 = (int)(($l8 < -6917529027641081856));
$l15 = namespace\__add64((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l15), -6);
if ((((1 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B6136; }
$l2 = ($l9) ? (($l7 + 10280) & 0xFFFFFFFF) : $l2;
$t1671 = ($l15 & 0xFFFFFFFF);
if ($t1671 === 0) { goto B6142; } elseif ($t1671 === 1) { goto B6143; } else { goto B6142; }
B6143:
if (((namespace\f21($l2, 1059344, 7)))) { goto B6136; }
$l6 = 0;
if ((($l8 < 1))) { goto B6116; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
goto B6116;
B6142:
if ((((namespace\f21($l2, 1059358, 6)) === 0))) { goto B6117; }
B6136:
if (((((namespace\f66(($l7 + 10280) & 0xFFFFFFFF, 1240560)) & 1) === 0))) { goto B6160; }
if ((($l8 < 1))) { goto B6164; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B6164:
F1061::run(($l7 + 816) & 0xFFFFFFFF, $l4, 0);
$l8 = (namespace\__loadI64($l7 + 832));
namespace\__storeI64($l7 + 10240, $l8);
$l15 = (namespace\__loadI64($l7 + 824));
namespace\__storeI64($l7 + 10232, $l15);
namespace\__storeI64($l7 + 10224, (namespace\__loadI64($l7 + 816)));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l15) === 0))) { goto B6178; }
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B6181; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B6181:
namespace\__storeI64($l7 + 9240, (namespace\__loadI64($l7 + 10240)));
namespace\__storeI64($l7 + 9232, (namespace\__loadI64($l7 + 10232)));
namespace\__storeI64($l7 + 9224, (namespace\__loadI64($l7 + 10224)));
goto B6116;
B6178:
if ((($l8 < 1))) { goto B6195; }
namespace\f64(($l7 + 10224) & 0xFFFFFFFF);
B6195:
namespace\f325($l3, $l16, $l63);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B6201; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B6201:
if ((((namespace\__loadI64($l7 + 8840)) < 1))) { goto B6207; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B6207:
if ((((namespace\__loadI64($l7 + 8400)) < 1))) { goto B1185; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
goto B1185;
B6160:
F1073::run(($l7 + 10608) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI328U($l7 + 10608)) === 0))) { goto B6118; }
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B6223; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B6223:
if ((((namespace\__loadI64($l7 + 8400)) >= 1))) { goto B6120; }
goto B6119;
B6121:
namespace\f325($l3, $l16, $l63);
namespace\__storeI328($l0 + 3068, $l1);
$l4 = ($l0 + 1976) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1992)) < 1))) { goto B6237; }
namespace\f64($l4);
B6237:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 8400)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 8392)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 8384)));
$l4 = ($l0 + 2624) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2640)) < 1))) { goto B6250; }
namespace\f64($l4);
B6250:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 8840)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 8832)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 8824)));
$l9 = 1;
namespace\__storeI328($l0 + 3069, $l6 & 1);
$l4 = ($l0 + 2000) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2016)) < 1))) { goto B6265; }
namespace\f64($l4);
B6265:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9240)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9232)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9224)));
goto B99;
B6120:
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B6119:
namespace\__storeI64($l7 + 8400, (namespace\__loadI64($l12 + 16)));
namespace\__storeI64($l7 + 8392, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l7 + 8384, (namespace\__loadI64($l12)));
if ((((namespace\__loadI64($l7 + 8840)) < 1))) { goto B6287; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B6287:
namespace\__storeI64($l10, 0);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI32($l10 + 16, 0);
namespace\__storeI32($l7 + 8824, 1098060);
$l1 = 20;
goto B6116;
B6118:
$l1 = (F1099::run(($l7 + 10280) & 0xFFFFFFFF)) & 255;
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B6302; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B6302:
if ((($l1 === 21))) { goto B6308; }
if ((((namespace\__loadI64($l7 + 8400)) < 1))) { goto B6311; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B6311:
namespace\__storeI64($l14, 0);
namespace\__storeI64($l14 + 8, 0);
namespace\__storeI32($l14 + 16, 0);
namespace\__storeI32($l7 + 8384, 1098060);
if ((((namespace\__loadI64($l7 + 8840)) < 1))) { goto B6321; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B6321:
namespace\__storeI64($l10, 0);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI32($l10 + 16, 0);
namespace\__storeI32($l7 + 8824, 1098060);
goto B6116;
B6308:
if (((namespace\f322($l4, 1236392)) & 1)) { goto B6333; }
if ((((namespace\__loadI64($l7 + 8400)) < 1))) { goto B6337; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B6337:
namespace\__storeI64($l14, 0);
namespace\__storeI64($l14 + 8, 0);
namespace\__storeI32($l14 + 16, 0);
namespace\__storeI32($l7 + 8384, 1098060);
namespace\__storeI64($l7 + 10168, (namespace\__loadI64($l4)));
namespace\__storeI64($l7 + 10176, (namespace\__loadI64($l4 + 8)));
$l8 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 10184, $l8);
if ((($l8 > 0))) { goto B6355; }
if ((($l8 !== -5764607523034234880))) { goto B6354; }
B6355:
namespace\f73(($l7 + 10168) & 0xFFFFFFFF);
B6354:
if ((((namespace\__loadI64($l7 + 8840)) < 1))) { goto B6363; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B6363:
namespace\__storeI64($l7 + 8840, (namespace\__loadI64($l7 + 10184)));
namespace\__storeI64($l7 + 8832, (namespace\__loadI64($l7 + 10176)));
namespace\__storeI64($l7 + 8824, (namespace\__loadI64($l7 + 10168)));
$l1 = 4;
goto B6116;
B6333:
namespace\f325($l3, $l16, $l63);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B6379; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B6379:
if ((((namespace\__loadI64($l7 + 8840)) < 1))) { goto B6385; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B6385:
if ((((namespace\__loadI64($l7 + 8400)) < 1))) { goto B1185; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
goto B1185;
B6117:
$l6 = 1;
if ((($l8 < 1))) { goto B6116; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B6116:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B1185:
$l9 = 0;
goto B99;
B1184:
$t1752 = (namespace\f63(1220632, $l4));
if ($t1752 === 0) { goto B1036; } elseif ($t1752 === 1) { goto B1037; } else { goto B99; }
B1183:
F1073::run(($l7 + 4632) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI328U($l7 + 4632)) === 0))) { goto B1035; }
namespace\__storeI328($l0 + 3068, 20);
$l4 = ($l0 + 1976) & 0xFFFFFFFF;
$l2 = ($l7 + 4640) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1992)) >= 1))) { goto B1034; }
goto B1033;
B1182:
$t1758 = (namespace\f63(1219552, $l4));
if ($t1758 === 0) { goto B1029; } elseif ($t1758 === 1) { goto B1030; } elseif ($t1758 === 2) { goto B1031; } else { goto B99; }
B1181:
if ((($l11 !== 9))) { goto B1028; }
namespace\__storeI328($l0 + 3062, (int)(((namespace\f21($l14, 1055922, 9)) === 0)));
$l4 = 0;
goto B1027;
B1180:
$l9 = 0;
$l4 = (namespace\f63(1220008, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
namespace\__storeI328($l0 + 3106, (($l4 < 5)) ? $l4 : 5);
$l9 = 1;
goto B99;
B1179:
$t1764 = (namespace\f63(1219984, $l4));
if ($t1764 === 0) { goto B1024; } elseif ($t1764 === 1) { goto B1025; } else { goto B99; }
B1178:
$l9 = 0;
$l4 = (namespace\f63(1219648, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
namespace\__storeI328($l0 + 3098, (($l4 < 6)) ? $l4 : 6);
$l9 = 1;
goto B99;
B1177:
$t1768 = (namespace\f63(1220512, $l4));
if ($t1768 === 0) { goto B1021; } elseif ($t1768 === 1) { goto B1022; } else { goto B99; }
B1176:
if ((($l11 === 4))) { goto B1020; }
if ((($l11 !== 9))) { goto B1019; }
if (((namespace\f21($l14, 1051026, 9)))) { goto B1019; }
$l9 = 1;
namespace\__storeI328($l0 + 3100, 1);
namespace\__storeI64($l0 + 2936, 0);
namespace\__storeI64($l0 + 2944, 0);
goto B99;
B1175:
$l4 = (F1100::run($l4)) & 255;
if ((($l4 === 5))) { goto B99; }
namespace\__storeI328($l0 + 3099, $l4);
$l9 = 1;
goto B99;
B1174:
$t1775 = namespace\__loadI32($l0 + 3028);
$l8 = (F1101::run($l3, $t1775));
if (((($l8 & 255) !== 1))) { goto B99; }
$l9 = 1;
namespace\__storeI328($l0 + 3019, 1);
namespace\__storeI6432($l0 + 3020, (($l8 >> 8) & 72057594037927935));
goto B99;
B1173:
namespace\f934(($l7 + 8384) & 0xFFFFFFFF, $l3);
$l17 = (namespace\__loadI32($l7 + 8384));
$l63 = (namespace\__loadI64($l7 + 8392));
if ((($l63 !== 0))) { goto B6497; }
$t1781 = namespace\__loadI64($l7 + 8400);
namespace\f325($l17, 0, $t1781);
goto B99;
B6497:
$l10 = 0;
$l20 = 0.0;
$l70 = (namespace\__loadI64($l7 + 8400));
$l11 = $l63;
$l4 = $l17;
$l12 = 0;
$l19 = 0.0;
$l5 = 0;
$l13 = 0;
$l1 = 0;
$l14 = 0;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B6528; }
F887::run(($l7 + 768) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 784));
namespace\__storeI64($l7 + 8840, $l8);
$l15 = (namespace\__loadI64($l7 + 776));
namespace\__storeI64($l7 + 8832, $l15);
namespace\__storeI32($l7 + 8828, (namespace\__loadI32($l7 + 772)));
$l2 = (namespace\__loadI32($l7 + 768));
namespace\__storeI32($l7 + 8824, $l2);
$l9 = (int)(($l8 < -6917529027641081856));
$l2 = ($l9) ? (($l7 + 8824) & 0xFFFFFFFF) : $l2;
$l16 = ($l9) ? (((($l8 >> 56) & 255)) & 31) : $l15;
$l15 = (\is_int($v64 = $l16 + -4) ? $v64 : namespace\__add64($l16, -4));
if ((((8 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B6523; }
$t1789 = ($l15 & 0xFFFFFFFF);
if ($t1789 === 0) { goto B6524; } elseif ($t1789 === 1) { goto B6523; } elseif ($t1789 === 2) { goto B6523; } elseif ($t1789 === 3) { goto B6523; } elseif ($t1789 === 4) { goto B6525; } elseif ($t1789 === 5) { goto B6527; } elseif ($t1789 === 6) { goto B6523; } elseif ($t1789 === 7) { goto B6523; } elseif ($t1789 === 8) { goto B6526; } else { goto B6524; }
B6528:
namespace\f325($l17, $l63, $l70);
namespace\__storeI328($l0 + 3099, $l10);
namespace\__storeI328($l0 + 3061, $l1 & 1);
namespace\__storeI328($l0 + 3060, $l14 & 1);
namespace\__storeI328($l0 + 3059, $l3 & 1);
namespace\__storeI32($l0 + 3020, $l13);
namespace\__storeI328($l0 + 3019, $l5);
namespace\__storeI328($l0 + 3100, $l12 & 1);
namespace\__storeF64($l0 + 2936, $l19);
namespace\__storeF64($l0 + 2944, $l20);
goto B694;
B6527:
if (((namespace\f21($l2, 1058392, 9)))) { goto B6523; }
$l3 = 1;
if ((($l8 < 1))) { goto B6521; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
goto B6521;
B6526:
if (((namespace\f21($l2, 1056828, 12)))) { goto B6523; }
$l14 = 1;
if ((($l8 < 1))) { goto B6521; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
goto B6521;
B6525:
if ((((namespace\__loadI64($l2)) !== 7308895159765530223))) { goto B6523; }
$l1 = 1;
if ((($l8 < 1))) { goto B6521; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
goto B6521;
B6524:
if ((((namespace\__loadI32($l2)) === 1701736302))) { goto B6522; }
B6523:
$l9 = (F1100::run(($l7 + 8824) & 0xFFFFFFFF)) & 255;
if ((($l9 === 5))) { goto B6596; }
if ((($l8 < 1))) { goto B6595; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
goto B6595;
B6596:
$l9 = 0;
if ((($l16 === 4))) { goto B6610; }
if ((($l16 !== 9))) { goto B6609; }
$l9 = (int)(((namespace\f21($l2, 1051026, 9)) === 0));
goto B6609;
B6610:
if ((((namespace\__loadI32($l2)) !== 1869903201))) { goto B6609; }
$l12 = 0;
$l20 = 0.0;
if ((($l8 < 1))) { goto B6608; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
goto B6608;
B6609:
if ((($l8 < 1))) { goto B6629; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B6629:
if ((($l9 === 0))) { goto B6607; }
$l20 = 0.0;
$l12 = 1;
B6608:
$l19 = 0.0;
goto B6521;
B6607:
$t1812 = namespace\__loadI32($l0 + 3028);
$l8 = (F1101::run($l4, $t1812));
if (((($l8 & 255) !== 1))) { goto B6642; }
$l13 = (((($l8 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
$l5 = 1;
goto B6521;
B6642:
F892::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B6653; }
$l20 = (namespace\__loadF64($l7 + 5272));
$l12 = 0;
$l19 = 0.0;
$t1819 = ((namespace\__loadI328U($l7 + 5280)) + 4294967295) & 0xFFFFFFFF;
if ($t1819 === 0) { goto B6661; } elseif ($t1819 === 1) { goto B6521; } else { goto B6653; }
B6661:
$l19 = (namespace\__loadF64($l7 + 5264));
$l20 = 0.0;
goto B6521;
B6653:
namespace\f325($l17, $l63, $l70);
goto B104;
B6595:
$l10 = $l9;
goto B6521;
B6522:
$l1 = 0;
if ((($l8 < 1))) { goto B6678; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B6678:
$l14 = 0;
$l3 = 0;
B6521:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B1172:
$l4 = (namespace\f63(1219864, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) <= namespace\__s32(4294967295)))) { goto B1016; }
namespace\__storeI328($l0 + 2568, 0);
namespace\__storeI64($l0 + 2560, 0);
namespace\__storeI64($l0 + 2552, 0);
namespace\__storeI328($l0 + 3058, (($l4 < 7)) ? $l4 : 7);
$l9 = 1;
goto B99;
B1171:
F890::run(($l7 + 752) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 752)) !== 1))) { goto B1013; }
$l8 = (namespace\__loadI64($l7 + 760));
$l20 = \unpack('e', \pack('q', $l8))[1];
if (((((int)(($l20 >= (0.0)))) === 0))) { goto B99; }
$l19 = 256.0;
if (((((int)(($l20 < (256.0)))) === 0))) { goto B1015; }
$l19 = $l20;
goto B1014;
B1170:
namespace\f934(($l7 + 4696) & 0xFFFFFFFF, $l4);
$l20 = 0.0;
$l4 = 0;
$l16 = 0;
$l63 = (namespace\__loadI64($l7 + 4712));
$l15 = (namespace\__loadI64($l7 + 4704));
$l12 = (namespace\__loadI32($l7 + 4696));
$l1 = 0;
$l19 = 0.0;
$l10 = 0;
goto B1011;
B1169:
$l9 = 0;
$l2 = (namespace\f63(1220224, $l4));
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < namespace\__s32(0)))) { goto B99; }
$l4 = 0;
$t1834 = $l2;
if ($t1834 === 0) { goto B1001; } elseif ($t1834 === 1) { goto B1002; } elseif ($t1834 === 2) { goto B1003; } elseif ($t1834 === 3) { goto B1004; } elseif ($t1834 === 4) { goto B1005; } elseif ($t1834 === 5) { goto B1006; } elseif ($t1834 === 6) { goto B1007; } elseif ($t1834 === 7) { goto B1008; } else { goto B1009; }
B1168:
$t1835 = namespace\__loadF64($l6);
$l9 = (F1032::run($l0, $l3, $t1835, $l6));
goto B99;
B1167:
F1102::run(($l7 + 5256) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B99; }
$l4 = (namespace\__loadI328U($l7 + 5264));
namespace\__storeF64($l0 + 2952, (namespace\__loadF64($l7 + 5272)));
namespace\__storeI328($l0 + 3049, $l4);
goto B694;
B1166:
if (((((namespace\f365(1220248, $l4)) & 1) === 0))) { goto B999; }
$t1843 = namespace\__loadI3216U($l1 + 3012);
namespace\__storeI3216($l0 + 3012, (F1027::run($l3, $t1843)));
goto B694;
B1165:
F1029::run(($l7 + 688) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI64($l7 + 688)) !== 1))) { goto B99; }
namespace\__storeI64($l0 + 2808, (namespace\__loadI64($l7 + 696)));
goto B694;
B1164:
F1031::run(($l7 + 4720) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI64($l7 + 4728)) === 0))) { goto B998; }
$t1850 = namespace\__loadI32($l0 + 1952);
$t1851 = namespace\__loadI64($l0 + 1960);
$t1852 = namespace\__loadI64($l0 + 1968);
namespace\f325($t1850, $t1851, $t1852);
namespace\__storeI64($l0 + 1968, (namespace\__loadI64($l7 + 4736)));
namespace\__storeI64($l0 + 1960, (namespace\__loadI64($l7 + 4728)));
namespace\__storeI64($l0 + 1952, (namespace\__loadI64($l7 + 4720)));
goto B694;
B1163:
$t1856 = namespace\__loadI3216U($l1 + 3012);
$l9 = (F1026::run($l0, $l3, $l6, $t1856));
goto B99;
B1162:
namespace\f934(($l7 + 8824) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 8840));
$l4 = (namespace\__loadI32($l7 + 8824));
$l11 = (namespace\__loadI64($l7 + 8832));
if (((($l11 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B6800; }
$l15 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 8400, $l15);
namespace\__storeI64($l7 + 8392, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 8384, (namespace\__loadI64($l4)));
if ((($l15 > 0))) { goto B6813; }
if ((($l15 !== -5764607523034234880))) { goto B6812; }
B6813:
namespace\f73(($l7 + 8384) & 0xFFFFFFFF);
B6812:
$l2 = ((($l7 + 10560) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
namespace\f187(($l7 + 8384) & 0xFFFFFFFF, 1094620, 1, 3247544739);
$l9 = ($l4 + 24) & 0xFFFFFFFF;
$t1867 = namespace\__loadI32($l9);
$l15 = (namespace\__loadI64((($l4 + 40) & 0xFFFFFFFF)));
$t1869 = $l9;
$l9 = (int)(($l15 < -6917529027641081856));
$t1870 = namespace\__loadI64((($l4 + 32) & 0xFFFFFFFF));
F92::run(($l7 + 8384) & 0xFFFFFFFF, ($l9) ? $t1869 : $t1867, ($l9) ? (((($l15 >> 56) & 255)) & 31) : $t1870, 3247544739);
namespace\f325($l4, $l11, $l8);
F1070::run(($l7 + 10560) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF, $l6, 50.0);
$l4 = ($l7 + 10560) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l7 + 8400)) < 1))) { goto B6799; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
goto B6799;
B6800:
$l2 = ((($l7 + 10512) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
namespace\f325($l4, $l11, $l8);
F1070::run(($l7 + 10512) & 0xFFFFFFFF, $l3, $l6, 50.0);
$l4 = ($l7 + 10512) & 0xFFFFFFFF;
B6799:
namespace\__storeI64($l7 + 5272, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l7 + 5264, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 5256, (namespace\__loadI64($l4)));
namespace\__storeI64($l7 + 5280, (namespace\__loadI64($l2)));
namespace\__storeI64($l7 + 5288, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l7 + 5296, (namespace\__loadI64($l2 + 16)));
namespace\__copy($__bloodpdfEngineM, ($l0 + 1184) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, 48);
goto B694;
B1161:
if ((($l11 === 4))) { goto B995; }
goto B994;
B1160:
$t1880 = namespace\__loadI32($l0 + 3028);
$t1881 = namespace\__loadI328U($l0 + 3119);
$l8 = (F1069::run($l3, $t1880, $t1881));
if (((($l8 & 255) !== 1))) { goto B99; }
namespace\__storeI6432($l0 + 3024, (($l8 >> 8) & 72057594037927935));
goto B694;
B1159:
F1089::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B99; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 4768) & 0xFFFFFFFF, ($l7 + 5264) & 0xFFFFFFFF, 64);
namespace\__copy($__bloodpdfEngineM, ($l0 + 760) & 0xFFFFFFFF, ($l7 + 4768) & 0xFFFFFFFF, 64);
goto B694;
B1158:
if (((namespace\f66($l4, 1220464)) & 1)) { goto B985; }
goto B984;
B1157:
if (((namespace\f888($l4, 1247288)) & 1)) { goto B958; }
F890::run(($l7 + 144) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 144)) !== 1))) { goto B99; }
$t1892 = namespace\__loadI64($l7 + 152);
namespace\__storeF64($l0 + 2792, (namespace\f353(\unpack('e', \pack('q', $t1892))[1], 0.0, 1.0)));
goto B694;
B1156:
namespace\f934(($l7 + 5088) & 0xFFFFFFFF, $l4);
$l4 = (namespace\__loadI32($l7 + 5088));
$l8 = (namespace\__loadI64($l7 + 5096));
if ((!namespace\__ltu64(((\is_int($v64 = $l8 + -3) ? $v64 : namespace\__add64($l8, -3))), -2))) { goto B954; }
$t1897 = namespace\__loadI64($l7 + 5104);
namespace\f325($l4, $l8, $t1897);
goto B99;
B1155:
$t1899 = (namespace\f63(1219936, $l4));
if ($t1899 === 0) { goto B952; } elseif ($t1899 === 1) { goto B953; } else { goto B99; }
B1154:
$l4 = (namespace\f63(1219912, $l4));
if ((($l11 === 12))) { goto B947; }
if ((($l11 === 19))) { goto B948; }
goto B946;
B1153:
if ((($l11 !== 7))) { goto B99; }
if (((namespace\f21($l14, 1059477, 7)))) { goto B99; }
B1152:
namespace\__storeI328($l0 + 3056, (int)(($l11 !== 4)));
goto B100;
B1151:
if (((namespace\f21($l14, 1060564, 13)))) { goto B99; }
namespace\__storeI328($l0 + 3054, 0);
goto B100;
B1150:
$t1909 = ((namespace\__loadI328U($l14)) + 4294967181) & 0xFFFFFFFF;
if ($t1909 === 0) { goto B6940; } elseif ($t1909 === 1) { goto B99; } elseif ($t1909 === 2) { goto B99; } elseif ($t1909 === 3) { goto B6941; } else { goto B99; }
B6941:
$l4 = (namespace\__loadI328U((($l14 + 9) & 0xFFFFFFFF)));
if ((($l4 === 108))) { goto B6938; }
if ((($l4 !== 114))) { goto B99; }
if ((((namespace\f21($l14, 1055652, 11)) === 0))) { goto B6939; }
goto B99;
B6940:
$l4 = (namespace\__loadI328U((($l14 + 9) & 0xFFFFFFFF)));
if ((($l4 === 108))) { goto B6937; }
if ((($l4 !== 114))) { goto B99; }
if (((namespace\f21($l14, 1055640, 11)))) { goto B99; }
B6939:
$l9 = 1;
namespace\__storeI328($l0 + 3054, 1);
goto B99;
B6938:
if (((namespace\f21($l14, 1053680, 11)))) { goto B99; }
goto B6936;
B6937:
if (((namespace\f21($l14, 1053668, 11)))) { goto B99; }
B6936:
namespace\__storeI328($l0 + 3054, 2);
goto B100;
B1149:
if (((((namespace\f365(1220368, $l4)) & 1) === 0))) { goto B99; }
if ((($l11 !== 9))) { goto B6987; }
$l4 = 1;
if ((((namespace\f21($l14, 1052278, 9)) === 0))) { goto B6986; }
if ((((namespace\f21($l14, 1055050, 9)) === 0))) { goto B6986; }
B6987:
$l4 = 0;
B6986:
namespace\__storeI328($l0 + 3042, $l4);
goto B100;
B1148:
if ((($l11 !== 4))) { goto B7006; }
if ((((namespace\__loadI32($l14)) === 1701736302))) { goto B7005; }
B7006:
if (((((namespace\f322($l4, 1221976)) & 1) === 0))) { goto B99; }
if ((($l11 !== 4))) { goto B7004; }
B7005:
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B7004; }
namespace\__storeI64($l7 + 3420, 0);
namespace\__storeI32($l7 + 3416, 1098060);
namespace\__storeI64($l7 + 3428, 0);
namespace\__storeI32($l7 + 3436, 0);
goto B7003;
B7004:
$l11 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l7 + 3432, $l11);
namespace\__storeI64($l7 + 3424, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l7 + 3416, (namespace\__loadI64($l3)));
if ((($l11 > 0))) { goto B7035; }
if ((($l11 !== -5764607523034234880))) { goto B7003; }
B7035:
namespace\f73(($l7 + 3416) & 0xFFFFFFFF);
B7003:
$l2 = ($l0 + 1856) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1872)) < 1))) { goto B7044; }
namespace\f64($l2);
B7044:
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l7 + 3432)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l7 + 3424)));
namespace\__storeI64($l2, (namespace\__loadI64($l7 + 3416)));
$l9 = 1;
if ((($l8 !== 4))) { goto B99; }
if ((((namespace\__loadI32($l10)) !== 1802723693))) { goto B99; }
namespace\__storeI328($l0 + 3042, (namespace\f322($l4, 1220440)) & 1);
goto B100;
B1147:
namespace\__zero24($l7 + 3512);
F1028::run(($l7 + 3488) & 0xFFFFFFFF, $l4, 44);
$l15 = (namespace\__loadI64($l7 + 3496));
$l8 = $l15;
$l10 = (namespace\__loadI32($l7 + 3488));
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B7076; }
namespace\f65(($l7 + 2992) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 3008));
namespace\__storeI64($l7 + 3192, $l11);
namespace\__storeI64($l7 + 3184, (namespace\__loadI64($l7 + 3000)));
namespace\__storeI64($l7 + 3176, (namespace\__loadI64($l7 + 2992)));
$l2 = (F1075::run(($l7 + 3176) & 0xFFFFFFFF)) & 255;
if ((($l11 < 1))) { goto B7091; }
namespace\f64(($l7 + 3176) & 0xFFFFFFFF);
B7091:
if ((($l2 === 16))) { goto B7096; }
namespace\__storeI328((namespace\f74(($l7 + 3512) & 0xFFFFFFFF, 1, 495802353)), $l2);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
B7096:
break;
}
$t1963 = namespace\__loadI64($l7 + 3504);
namespace\f325($l10, $l15, $t1963);
if ((((namespace\__loadI64($l7 + 3528)) === 0))) { goto B99; }
namespace\f85((namespace\__loadI6432U($l7 + 3512)));
goto B99;
B7076:
$t1967 = namespace\__loadI64($l7 + 3504);
namespace\f325($l10, $l15, $t1967);
if ((((namespace\__loadI64($l7 + 3520)) === 0))) { goto B7118; }
$l4 = ($l0 + 1832) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1848)) === 0))) { goto B7123; }
namespace\f85((namespace\__loadI6432U($l4)));
B7123:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 3528)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 3520)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 3512)));
goto B100;
B7118:
if ((((namespace\__loadI64($l7 + 3528)) === 0))) { goto B99; }
namespace\f85((namespace\__loadI6432U($l7 + 3512)));
goto B99;
B1146:
$t1979 = namespace\__loadI32($l0 + 3028);
F1076::run(($l7 + 3536) & 0xFFFFFFFF, $l3, $t1979, $l6);
if ((((namespace\__loadI328U($l7 + 3536)) === 0))) { goto B99; }
$l4 = ($l0 + 1808) & 0xFFFFFFFF;
$l2 = ($l7 + 3544) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1824)) === 0))) { goto B7152; }
namespace\f85((namespace\__loadI6432U($l4)));
B7152:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4, (namespace\__loadI64($l2)));
goto B100;
B1145:
if (((namespace\f21($l14, 1055928, 3)))) { goto B99; }
goto B1143;
B1144:
if ((((namespace\__loadI32($l14)) === 1701736302))) { goto B7172; }
if ((((namespace\__loadI32($l14)) === 1869903201))) { goto B1143; }
goto B99;
B7172:
namespace\__storeI328($l0 + 3123, 1);
goto B100;
B1143:
namespace\__storeI328($l0 + 3123, 0);
goto B100;
B1142:
$t1994 = namespace\__loadI32($l0 + 3028);
F1103::run(($l7 + 3568) & 0xFFFFFFFF, $l3, $t1994, $l6, 1);
if ((($l11 !== 4))) { goto B7190; }
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B7190; }
$l8 = (namespace\__loadI64($l7 + 3576));
goto B7189;
B7190:
$l8 = (namespace\__loadI64($l7 + 3576));
F1028::run(($l7 + 3200) & 0xFFFFFFFF, $l3, 44);
$t2000 = namespace\__loadI32($l7 + 3200);
$l11 = (namespace\__loadI64($l7 + 3208));
$t2002 = namespace\__loadI64($l7 + 3216);
namespace\f325($t2000, $l11, $t2002);
if ((($l8 === $l11))) { goto B7189; }
if ((((namespace\__loadI64($l7 + 3584)) === 0))) { goto B99; }
namespace\f85((namespace\__loadI6432U($l7 + 3568)));
goto B99;
B7189:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l10 = (namespace\__loadI32($l7 + 3568));
$l4 = ($l10 + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
if ((($l8 === 0))) { goto B7221; }
if (((namespace\__loadI328U((($l4 + 12) & 0xFFFFFFFF))) & 1)) { goto B7227; }
if ((((namespace\__loadF64($l4)) != (0.0)))) { goto B7227; }
$l2 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l4 = ($l4 + 40) & 0xFFFFFFFF;
if (((((int)(((namespace\__loadF64($l2)) < (0.0)))) === 0))) { continue 1; }
B7227:
break;
}
if ((((namespace\__loadI64($l7 + 3584)) === 0))) { goto B99; }
namespace\f85($l10);
goto B99;
B7221:
$l4 = ($l0 + 2648) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2664)) === 0))) { goto B7249; }
namespace\f85((namespace\__loadI6432U($l4)));
B7249:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 3584)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 3576)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 3568)));
goto B100;
B1141:
if ((($l11 !== 4))) { goto B7264; }
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B7264; }
if ((((namespace\__loadI64($l0 + 1896)) < 1))) { goto B7270; }
namespace\f64(($l0 + 1880) & 0xFFFFFFFF);
B7270:
namespace\__storeI64($l0 + 1884, 0);
namespace\__storeI32($l0 + 1880, 1098060);
namespace\__storeI64($l0 + 1892, 0);
namespace\__storeI32($l0 + 1900, 0);
$l9 = 1;
if ((((namespace\__loadI328U($l0 + 680)) !== 1))) { goto B7281; }
F137::run(($l0 + 680) & 0xFFFFFFFF);
B7281:
namespace\__storeI328($l0 + 3120, 1);
namespace\__storeI64($l0 + 2976, 4636737291354636288);
namespace\__storeI328($l0 + 680, 0);
goto B99;
B7264:
namespace\f934(($l7 + 9224) & 0xFFFFFFFF, $l3);
$l12 = ($l0 + 681) & 0xFFFFFFFF;
$l10 = ($l0 + 680) & 0xFFFFFFFF;
$l1 = ((($l7 + 5256) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ($l7 + 8391) & 0xFFFFFFFF;
$l9 = 0;
$l15 = (namespace\__loadI64($l7 + 9240));
$l16 = (namespace\__loadI64($l7 + 9232));
$l8 = $l16;
$l17 = (namespace\__loadI32($l7 + 9224));
$l2 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B7309; }
if (($l9 & 1)) { goto B7315; }
$t2035 = namespace\__loadI32($l0 + 3028);
F1067::run(($l7 + 5256) & 0xFFFFFFFF, $l2, $t2035, $l6);
if (((namespace\__loadI328U($l7 + 5256)))) { goto B7320; }
$l9 = 0;
goto B7314;
B7320:
namespace\__copy($__bloodpdfEngineM, $l14, $l1, 72);
if ((((namespace\__loadI328U($l10)) !== 1))) { goto B7328; }
F137::run($l10);
B7328:
$l9 = 1;
namespace\__storeI328($l10, 1);
namespace\__copy($__bloodpdfEngineM, $l12, ($l7 + 8384) & 0xFFFFFFFF, 79);
goto B7314;
B7315:
$l11 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$t2041 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l11 < -6917529027641081856));
$l11 = namespace\__add64((($l9) ? (((($l11 >> 56) & 255)) & 31) : $t2041), -1);
if ((((3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B7308; }
$t2043 = ($l11 & 0xFFFFFFFF);
if ($t2043 === 0) { goto B7347; } elseif ($t2043 === 1) { goto B7308; } elseif ($t2043 === 2) { goto B7308; } elseif ($t2043 === 3) { goto B7348; } else { goto B7347; }
B7348:
$t2044 = namespace\__loadI32($l2);
if ((((namespace\__loadI32((($l9) ? $l2 : $t2044))) === 1819044198))) { goto B7346; }
goto B7308;
B7347:
$t2047 = namespace\__loadI32($l2);
if ((((namespace\__loadI328U((($l9) ? $l2 : $t2047))) !== 47))) { goto B7308; }
B7346:
$l9 = 1;
B7314:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
B7309:
namespace\f325($l17, $l16, $l15);
$l2 = 1;
if (($l9 & 1)) { goto B7307; }
if (((namespace\f322($l4, 1227944)) & 1)) { goto B7374; }
$l9 = 0;
if (((((namespace\f322($l4, 1236720)) & 1) === 0))) { goto B99; }
B7374:
if ((((namespace\__loadI328U($l10)) !== 1))) { goto B7383; }
F137::run($l10);
B7383:
namespace\__storeI328($l10, 0);
namespace\__storeI64($l7 + 8384, (namespace\__loadI64($l3)));
namespace\__storeI64($l7 + 8392, (namespace\__loadI64($l3 + 8)));
$l8 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l7 + 8400, $l8);
if ((($l8 > 0))) { goto B7398; }
if ((($l8 !== -5764607523034234880))) { goto B7397; }
B7398:
namespace\f73(($l7 + 8384) & 0xFFFFFFFF);
B7397:
$l4 = ($l0 + 1880) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1896)) < 1))) { goto B7407; }
namespace\f64($l4);
B7407:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 8400)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 8392)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 8384)));
goto B1140;
B7308:
namespace\f65(($l7 + 2944) & 0xFFFFFFFF, $l2);
$l63 = (namespace\__loadI64($l7 + 2944));
$l11 = (namespace\__loadI64($l7 + 2952));
$l8 = (namespace\__loadI64($l7 + 2960));
namespace\f325($l17, $l16, $l15);
namespace\__storeI64($l7 + 8400, $l8);
namespace\__storeI64($l7 + 8392, $l11);
namespace\__storeI64($l7 + 8384, $l63);
if (((namespace\f888(($l7 + 8384) & 0xFFFFFFFF, 1247288)) & 1)) { goto B7433; }
F890::run(($l7 + 2928) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 2936));
$l8 = (namespace\__loadI64($l7 + 2928));
if ((((namespace\__loadI64($l7 + 8400)) < 1))) { goto B7442; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B7442:
if ((($l8 === 1))) { goto B7432; }
$l2 = 1;
goto B7307;
B7433:
$l8 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11;
$l11 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
if (((($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1139; }
namespace\f67(($l7 + 2904) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF, 0, $l11);
$l8 = (namespace\__loadI64($l7 + 2920));
namespace\__storeI64($l7 + 8840, $l8);
namespace\__storeI64($l7 + 8832, (namespace\__loadI64($l7 + 2912)));
namespace\__storeI64($l7 + 8824, (namespace\__loadI64($l7 + 2904)));
if ((((namespace\__loadI64($l7 + 8400)) < 1))) { goto B7465; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B7465:
F890::run(($l7 + 2888) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l7 + 2896));
$l11 = (namespace\__loadI64($l7 + 2888));
if ((($l8 < 1))) { goto B7476; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B7476:
$l2 = 1;
if ((($l11 !== 1))) { goto B7307; }
$l20 = (namespace\f353(\unpack('e', \pack('q', $l15))[1], 0.0, 100.0));
goto B7306;
B7432:
$l20 = 0.0;
$l2 = 0;
$l19 = \unpack('e', \pack('q', $l11))[1];
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B7306; }
$l20 = 0.0;
if ((($l19 == (0.0)))) { goto B7306; }
$l20 = $l19;
goto B7306;
B7307:
$l20 = 100.0;
B7306:
$l8 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l7 + 10296, $l8);
namespace\__storeI64($l7 + 10288, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l7 + 10280, (namespace\__loadI64($l3)));
if ((($l8 > 0))) { goto B7509; }
if ((($l8 !== -5764607523034234880))) { goto B7508; }
B7509:
namespace\f73(($l7 + 10280) & 0xFFFFFFFF);
B7508:
$l4 = ($l0 + 1880) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1896)) < 1))) { goto B7518; }
namespace\f64($l4);
B7518:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 10296)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 10288)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 10280)));
namespace\__storeI328($l0 + 3120, $l2);
namespace\__storeF64($l0 + 2976, $l20);
B1140:
$l9 = 1;
goto B99;
B1139:
namespace\f45(1210956568, 86);
namespace\__trap();
B1138:
if (((namespace\f21($l14, 1052961, 12)))) { goto B1136; }
$l4 = 1;
goto B1135;
B1137:
if (((namespace\f21($l14, 1056004, 6)))) { goto B1136; }
$l4 = 0;
goto B1135;
B1136:
$l4 = 3;
B1135:
namespace\__storeI328($l0 + 3103, $l4);
goto B100;
B1134:
namespace\__storeI328($l0 + 3118, 1);
goto B100;
B1133:
namespace\__storeI328($l0 + 3118, 0);
goto B100;
B1132:
F876::run($l4, $l8, $l15);
$l8 = (\is_int($v64 = $l11 + -4) ? $v64 : namespace\__add64($l11, -4));
if ((((2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B99; }
$t2105 = ($l8 & 0xFFFFFFFF);
if ($t2105 === 0) { goto B7567; } elseif ($t2105 === 1) { goto B99; } elseif ($t2105 === 2) { goto B7568; } else { goto B7567; }
B7568:
if (((namespace\f21($l14, 1056004, 6)))) { goto B99; }
goto B7566;
B7567:
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B99; }
B7566:
$t2110 = namespace\__loadI32($l0 + 2600);
$t2111 = namespace\__loadI64($l0 + 2608);
$t2112 = namespace\__loadI64($l0 + 2616);
F876::run($t2110, $t2111, $t2112);
namespace\__zero24($l0 + 2600);
goto B100;
B1131:
if ((($l11 !== 4))) { goto B7590; }
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B7590; }
namespace\__storeI328($l0 + 3125, 0);
goto B100;
B7590:
$l8 = (F1033::run($l4));
if (((($l8 & 255) !== 1))) { goto B99; }
$l8 = (($l8 >> 32) & 4294967295);
if ((((((($l8 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF) > 63))) { goto B99; }
namespace\__storeI648($l0 + 3125, $l8);
goto B100;
B1130:
namespace\__storeI328($l0 + 3117, 2);
goto B100;
B1129:
namespace\__storeI328($l0 + 3117, 1);
goto B100;
B1128:
namespace\__storeI328($l0 + 3117, 0);
goto B100;
B1127:
namespace\__storeI328($l0 + 3116, 2);
goto B100;
B1126:
namespace\__storeI328($l0 + 3116, 1);
goto B100;
B1125:
namespace\__storeI328($l0 + 3116, 0);
goto B100;
B1124:
$l2 = (namespace\__loadI32($l7 + 3624));
if ((($l11 !== 1))) { goto B7629; }
$l8 = (namespace\__loadI64($l2 + 16));
$t2122 = namespace\__loadI64($l2 + 8);
$l4 = (int)(($l8 < -6917529027641081856));
if ((((($l4) ? (((($l8 >> 56) & 255)) & 31) : $t2122) !== 4))) { goto B7629; }
$t2124 = namespace\__loadI32($l2);
if ((((namespace\__loadI32((($l4) ? $l2 : $t2124))) !== 1701736302))) { goto B7629; }
$t2127 = namespace\__loadI64($l7 + 3640);
namespace\f325($l2, 1, $t2127);
namespace\__storeI3216($l0 + 3047, 0);
goto B100;
B7629:
$l9 = 0;
$l8 = 0;
$l15 = (namespace\__loadI64($l7 + 3640));
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l2 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l8))) { goto B7660; }
$t2131 = (namespace\f63(1220200, $l4));
if ($t2131 === 0) { goto B7659; } elseif ($t2131 === 1) { goto B7659; } elseif ($t2131 === 2) { goto B7656; } elseif ($t2131 === 3) { goto B7658; } elseif ($t2131 === 4) { goto B7665; } elseif ($t2131 === 5) { goto B7665; } elseif ($t2131 === 6) { goto B7665; } else { goto B7657; }
B7665:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B7660:
namespace\f325($l2, $l11, $l15);
namespace\__storeI328($l0 + 3048, $l9 & 1);
namespace\__storeI328($l0 + 3047, $l10 & 1);
goto B100;
B7659:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l9 = 1;
goto B7655;
B7658:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l9 = 1;
continue 1;
B7657:
namespace\f325($l2, $l11, $l15);
goto B103;
B7656:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
B7655:
$l10 = 1;
continue 1;
}
B1123:
if ((($l11 !== 4))) { goto B7697; }
if ((((namespace\__loadI32($l14)) !== 1869903201))) { goto B7697; }
namespace\__storeI3216($l0 + 3045, 0);
goto B100;
B7697:
F1028::run(($l7 + 3672) & 0xFFFFFFFF, $l4, 44);
$l11 = 0;
$l10 = (namespace\__loadI32($l7 + 3672));
$l16 = (namespace\__loadI64($l7 + 3680));
if ((($l16 !== 0))) { goto B7710; }
$t2138 = namespace\__loadI64($l7 + 3688);
namespace\f325($l10, 0, $t2138);
goto B99;
B7710:
$l12 = 0;
$l63 = (namespace\__loadI64($l7 + 3688));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l10 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l2 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l11))) { goto B7731; }
namespace\f65(($l7 + 2864) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 2880));
namespace\__storeI64($l7 + 3664, $l8);
$l15 = (namespace\__loadI64($l7 + 2872));
namespace\__storeI64($l7 + 3656, $l15);
namespace\__storeI64($l7 + 3648, (namespace\__loadI64($l7 + 2864)));
if (((((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l15) === 0))) === 0))) { goto B7743; }
if ((($l8 < 1))) { goto B7746; }
namespace\f64(($l7 + 3648) & 0xFFFFFFFF);
B7746:
namespace\f325($l10, $l16, $l63);
goto B103;
B7743:
if (((namespace\f365(1220128, ($l7 + 3648) & 0xFFFFFFFF)) & 1)) { goto B7730; }
$l9 = (namespace\f365(1219960, ($l7 + 3648) & 0xFFFFFFFF));
if ((($l8 >= 1))) { goto B7729; }
goto B7728;
B7731:
namespace\f325($l10, $l16, $l63);
namespace\__storeI328($l0 + 3046, $l12 & 1);
namespace\__storeI328($l0 + 3045, $l2 & 1);
goto B100;
B7730:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l12 = 1;
if ((($l8 < 1))) { continue 2; }
namespace\f64(($l7 + 3648) & 0xFFFFFFFF);
continue 2;
B7729:
namespace\f64(($l7 + 3648) & 0xFFFFFFFF);
B7728:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = $l9 | $l2;
continue 1;
}
break;
}
B1122:
namespace\f85((namespace\__loadI6432U($l4)));
B1121:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4, (namespace\__loadI64($l2)));
goto B100;
B1120:
$l12 = 1;
$l14 = 0;
$l8 = 0;
$l15 = (namespace\__loadI64($l7 + 3744));
$l2 = 0;
$l20 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l1 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l8))) { goto B7808; }
$l9 = (F1068::run($l4)) & 255;
if ((($l9 === 3))) { goto B7807; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l10 = $l2 & 1;
$l2 = 1;
$l12 = $l9;
if ((($l10 === 0))) { continue 1; }
goto B7806;
}
B7808:
namespace\f325($l1, $l11, $l15);
if ((((($l2 | $l14) & 1) === 0))) { goto B104; }
namespace\__storeI328($l0 + 3043, $l12);
namespace\__storeF64($l0 + 2800, $l20);
goto B100;
B7807:
F1083::run(($l7 + 2848) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI64($l7 + 2848)) !== 1))) { goto B7806; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$t2163 = namespace\__loadI64($l7 + 2856);
$l20 = \unpack('e', \pack('q', $t2163))[1];
$l4 = $l14 | ((int)(($l20 < (0.0))));
$l14 = 1;
if (((($l4 & 1) === 0))) { continue 1; }
B7806:
break;
}
namespace\f325($l1, $l11, $l15);
goto B103;
B1119:
$t2165 = namespace\__loadI64($l7 + 8840);
namespace\f325($l4, $l8, $t2165);
goto B99;
B1118:
if ((($l11 !== 4))) { goto B7855; }
if ((((namespace\__loadI32($l14)) !== 1869903201))) { goto B7855; }
namespace\__storeI32($l0 + 3015, 0);
namespace\__storeI328($l0 + 3014, 0);
goto B100;
B7855:
$t2169 = namespace\__loadI32($l0 + 3028);
$l8 = (F1101::run($l3, $t2169));
if (((($l8 & 255) !== 1))) { goto B99; }
namespace\__storeI328($l0 + 3014, 1);
namespace\__storeI6432($l0 + 3015, (($l8 >> 8) & 72057594037927935));
goto B100;
B1117:
if ((($l11 !== 4))) { goto B7874; }
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B7874; }
if ((((namespace\__loadI64($l0 + 2016)) < 1))) { goto B7880; }
namespace\f64(($l0 + 2000) & 0xFFFFFFFF);
B7880:
namespace\__storeI64($l0 + 2004, 0);
namespace\__storeI32($l0 + 2000, 1098060);
namespace\__storeI64($l0 + 2012, 0);
namespace\__storeI32($l0 + 2020, 0);
goto B100;
B7874:
F1061::run(($l7 + 2520) & 0xFFFFFFFF, $l3, 0);
$l8 = (namespace\__loadI64($l7 + 2536));
namespace\__storeI64($l7 + 3768, $l8);
$l11 = (namespace\__loadI64($l7 + 2528));
namespace\__storeI64($l7 + 3760, $l11);
namespace\__storeI64($l7 + 3752, (namespace\__loadI64($l7 + 2520)));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0))) { goto B7901; }
$l4 = ($l0 + 2000) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2016)) < 1))) { goto B7905; }
namespace\f64($l4);
B7905:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 3768)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 3760)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 3752)));
goto B100;
B7901:
if ((($l8 < 1))) { goto B104; }
namespace\f64(($l7 + 3752) & 0xFFFFFFFF);
goto B103;
B1116:
namespace\__storeI328($l0 + 3114, 0);
goto B100;
B1115:
namespace\__storeI328($l0 + 3114, 1);
goto B100;
B1114:
if ((($l11 !== 4))) { goto B7930; }
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B7930; }
namespace\__storeI328($l0 + 3112, 0);
namespace\__storeI32($l0 + 3008, 0);
goto B100;
B7930:
F890::run(($l7 + 2504) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 2504)) !== 1))) { goto B99; }
$l20 = (namespace\__loadF64($l7 + 2512));
if (((((int)(($l20 >= (1.0)))) === 0))) { goto B99; }
if ((((namespace\__ftrunc($l20)) != $l20))) { goto B99; }
namespace\__storeI328($l0 + 3112, (int)(($l12 === 169)));
namespace\__storeI32($l0 + 3008, namespace\__sat_u32($l20));
goto B100;
B1113:
$l9 = 0;
$l8 = 0;
$l16 = (namespace\__loadI64($l7 + 3792));
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = namespace\__mul32((($l8 & 0xFFFFFFFF)), 24);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l8))) { goto B7962; }
$l2 = ($l10 + $l4) & 0xFFFFFFFF;
if (((namespace\f365(1220176, $l2)) & 1)) { goto B7967; }
namespace\f325($l10, $l15, $l16);
goto B103;
B7967:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$t2200 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l11 < -6917529027641081856));
$l11 = namespace\__add64((($l2) ? (((($l11 >> 56) & 255)) & 31) : $t2200), -4);
if ((((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
$l4 = ((($l10 + $l4) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
$t2202 = ($l11 & 0xFFFFFFFF);
if ($t2202 === 0) { goto B7987; } elseif ($t2202 === 1) { goto B7988; } else { goto B7987; }
B7988:
$t2203 = namespace\__loadI32($l4);
$l12 = ((int)(((namespace\f21(($l2) ? $l4 : $t2203, 1051778, 5)) === 0))) | $l12;
continue 1;
B7987:
$t2205 = namespace\__loadI32($l4);
$l9 = ((int)(((namespace\__loadI32((($l2) ? $l4 : $t2205))) === 1802658148))) | $l9;
continue 1;
B7962:
break;
}
namespace\f325($l10, $l15, $l16);
namespace\__storeI328($l0 + 3119, ($l9 & ($l12 ^ 4294967295)) & 1);
goto B100;
B1112:
namespace\f65(($l7 + 2480) & 0xFFFFFFFF, $l4);
$l16 = (namespace\__loadI64($l7 + 2496));
namespace\__storeI64($l7 + 3888, $l16);
namespace\__storeI64($l7 + 3880, (namespace\__loadI64($l7 + 2488)));
namespace\__storeI64($l7 + 3872, (namespace\__loadI64($l7 + 2480)));
F887::run(($l7 + 2456) & 0xFFFFFFFF, ($l7 + 3872) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 2472));
namespace\__storeI64($l7 + 3864, $l11);
$l15 = (namespace\__loadI64($l7 + 2464));
namespace\__storeI64($l7 + 3856, $l15);
namespace\__storeI32($l7 + 3852, (namespace\__loadI32($l7 + 2460)));
$l9 = (namespace\__loadI32($l7 + 2456));
namespace\__storeI32($l7 + 3848, $l9);
$l2 = 0;
$l10 = (int)(($l11 < -6917529027641081856));
if ((((($l10) ? (((($l11 >> 56) & 255)) & 31) : $l15) !== 4))) { goto B8029; }
$l2 = (int)(((namespace\__loadI32((($l10) ? (($l7 + 3848) & 0xFFFFFFFF) : $l9))) === 1701736302));
B8029:
if ((($l11 < 1))) { goto B8036; }
namespace\f64(($l7 + 3848) & 0xFFFFFFFF);
B8036:
if ((($l2 === 0))) { goto B8042; }
if ((($l16 < 1))) { goto B8045; }
namespace\f64(($l7 + 3872) & 0xFFFFFFFF);
B8045:
namespace\__storeI64($l7 + 3828, 0);
namespace\__storeI32($l7 + 3824, 1098060);
namespace\__storeI64($l7 + 3836, 0);
namespace\__storeI32($l7 + 3844, 0);
goto B8041;
B8042:
namespace\__storeI64($l7 + 3840, (namespace\__loadI64($l7 + 3888)));
namespace\__storeI64($l7 + 3832, (namespace\__loadI64($l7 + 3880)));
namespace\__storeI64($l7 + 3824, (namespace\__loadI64($l7 + 3872)));
B8041:
if ((($l8 !== 2))) { goto B8064; }
namespace\f65(($l7 + 2432) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2448));
namespace\__storeI64($l7 + 3240, $l8);
namespace\__storeI64($l7 + 3232, (namespace\__loadI64($l7 + 2440)));
namespace\__storeI64($l7 + 3224, (namespace\__loadI64($l7 + 2432)));
$t2226 = namespace\__loadI64($l7 + 3912);
namespace\f325($l4, 2, $t2226);
F887::run(($l7 + 2408) & 0xFFFFFFFF, ($l7 + 3224) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 2424));
namespace\__storeI64($l7 + 3816, $l11);
namespace\__storeI64($l7 + 3808, (namespace\__loadI64($l7 + 2416)));
namespace\__storeI64($l7 + 3800, (namespace\__loadI64($l7 + 2408)));
if ((($l8 < 1))) { goto B8085; }
namespace\f64(($l7 + 3224) & 0xFFFFFFFF);
B8085:
$l2 = (namespace\f63(1220296, ($l7 + 3800) & 0xFFFFFFFF));
if ((($l11 < 1))) { goto B8092; }
namespace\f64(($l7 + 3800) & 0xFFFFFFFF);
B8092:
if ((($l2 < 3))) { goto B8063; }
if ((((namespace\__loadI64($l7 + 3840)) >= 1))) { goto B692; }
goto B104;
B8064:
$t2236 = namespace\__loadI64($l7 + 3912);
namespace\f325($l4, 1, $t2236);
$l2 = 0;
B8063:
$l4 = ($l0 + 2480) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2496)) < 1))) { goto B8109; }
namespace\f64($l4);
B8109:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 3840)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 3832)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 3824)));
namespace\__storeI328($l0 + 3108, $l2);
goto B100;
B1111:
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B1110; }
if ((((namespace\__loadI64($l0 + 2496)) < 1))) { goto B8127; }
namespace\f64(($l0 + 2480) & 0xFFFFFFFF);
B8127:
namespace\__storeI64($l0 + 2484, 0);
namespace\__storeI32($l0 + 2480, 1098060);
namespace\__storeI64($l0 + 2492, 0);
namespace\__storeI32($l0 + 2500, 0);
goto B100;
B1110:
namespace\f65(($l7 + 2384) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 2400));
namespace\__storeI64($l7 + 3936, $l8);
$l11 = (namespace\__loadI64($l7 + 2392));
namespace\__storeI64($l7 + 3928, $l11);
namespace\__storeI64($l7 + 3920, (namespace\__loadI64($l7 + 2384)));
if (((((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0))) === 0))) { goto B8148; }
if ((($l8 < 1))) { goto B99; }
namespace\f64(($l7 + 3920) & 0xFFFFFFFF);
goto B99;
B8148:
$l4 = ($l0 + 2480) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2496)) < 1))) { goto B8157; }
namespace\f64($l4);
B8157:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 3936)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 3928)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 3920)));
goto B100;
B1109:
namespace\__storeI328($l0 + 3108, 2);
goto B100;
B1108:
namespace\__storeI328($l0 + 3108, 1);
goto B100;
B1107:
namespace\__storeI328($l0 + 3108, 0);
goto B100;
B1106:
if ((($l11 !== 4))) { goto B8181; }
if ((((namespace\__loadI32($l14)) === 1701736302))) { goto B8180; }
if ((((namespace\__loadI32($l14)) !== 1869903201))) { goto B8181; }
namespace\__storeI328($l0 + 3107, 0);
$t2261 = namespace\__loadI32($l0 + 2456);
$t2262 = namespace\__loadI64($l0 + 2464);
$t2263 = namespace\__loadI64($l0 + 2472);
namespace\f325($t2261, $t2262, $t2263);
namespace\__zero24($l0 + 2456);
goto B100;
B8181:
F1074::run(($l7 + 3968) & 0xFFFFFFFF, $l3);
$l16 = (namespace\__loadI64($l7 + 3984));
$l15 = (namespace\__loadI64($l7 + 3976));
$l10 = (namespace\__loadI32($l7 + 3968));
if (((namespace\__loadI328U($l7 + 3992)))) { goto B8207; }
F876::run($l10, $l15, $l16);
goto B99;
B8207:
namespace\__zero24($l7 + 3944);
$l8 = $l15;
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B8223; }
if (((namespace\__loadI328U($l4)))) { goto B8226; }
$l11 = (namespace\__loadI64((($l4 + 24) & 0xFFFFFFFF)));
namespace\__storeI64($l7 + 3032, $l11);
namespace\__storeI64($l7 + 3024, (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF))));
namespace\__storeI64($l7 + 3016, (namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF))));
if ((($l11 > 0))) { goto B8222; }
if ((($l11 === -5764607523034234880))) { goto B8222; }
goto B8221;
B8226:
F876::run($l10, $l15, $l16);
$t2277 = namespace\__loadI32($l7 + 3944);
$t2278 = namespace\__loadI64($l7 + 3952);
$t2279 = namespace\__loadI64($l7 + 3960);
namespace\f325($t2277, $t2278, $t2279);
goto B99;
B8223:
F876::run($l10, $l15, $l16);
$l8 = (namespace\__loadI64($l7 + 3952));
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B8251; }
$t2282 = namespace\__loadI32($l7 + 3944);
$t2283 = namespace\__loadI64($l7 + 3960);
namespace\f325($t2282, $l8, $t2283);
goto B99;
B8251:
if (((($l8 & 1) === 0))) { goto B8261; }
$t2285 = namespace\__loadI32($l7 + 3944);
$t2286 = namespace\__loadI64($l7 + 3960);
namespace\f325($t2285, $l8, $t2286);
goto B99;
B8261:
namespace\__storeI328($l0 + 3107, 0);
$t2287 = namespace\__loadI32($l0 + 2456);
$t2288 = namespace\__loadI64($l0 + 2464);
$t2289 = namespace\__loadI64($l0 + 2472);
namespace\f325($t2287, $t2288, $t2289);
namespace\__storeI64($l0 + 2472, (namespace\__loadI64($l7 + 3960)));
namespace\__storeI64($l0 + 2464, (namespace\__loadI64($l7 + 3952)));
namespace\__storeI64($l0 + 2456, (namespace\__loadI64($l7 + 3944)));
goto B100;
B8222:
namespace\f73(($l7 + 3016) & 0xFFFFFFFF);
B8221:
$l2 = (namespace\f74(($l7 + 3944) & 0xFFFFFFFF, 24, 495802353));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l7 + 3032)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l7 + 3024)));
namespace\__storeI64($l2, (namespace\__loadI64($l7 + 3016)));
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 112) & 0xFFFFFFFF;
continue 1;
}
B8180:
namespace\__storeI328($l0 + 3107, 1);
$t2297 = namespace\__loadI32($l0 + 2456);
$t2298 = namespace\__loadI64($l0 + 2464);
$t2299 = namespace\__loadI64($l0 + 2472);
namespace\f325($t2297, $t2298, $t2299);
namespace\__zero24($l0 + 2456);
goto B100;
B1105:
namespace\__storeI328($l0 + 3096, 1);
goto B100;
B1104:
namespace\__storeI328($l0 + 3096, 0);
goto B100;
B1103:
namespace\__storeI328($l0 + 3095, 1);
goto B100;
B1102:
namespace\__storeI328($l0 + 3095, 0);
goto B100;
B1101:
namespace\__storeI328($l0 + 3111, 1);
goto B100;
B1100:
namespace\__storeI328($l0 + 3111, 0);
goto B100;
B1099:
namespace\__storeI328($l0 + 3081, 1);
goto B100;
B1098:
namespace\__storeI328($l0 + 3081, 0);
goto B100;
B1097:
$l2 = (F1090::run($l4)) & 255;
if ((($l2 === 10))) { goto B8335; }
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B8333; }
goto B8334;
B8335:
$t2303 = namespace\__loadI64($l7 + 4040);
namespace\f325($l4, $l8, $t2303);
goto B99;
B8334:
$l11 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 3456, $l11);
namespace\__storeI64($l7 + 3448, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 3440, (namespace\__loadI64($l4)));
if ((($l11 > 0))) { goto B8332; }
if ((($l11 !== -5764607523034234880))) { goto B8331; }
goto B8332;
B8333:
$l11 = (namespace\__loadI64((($l4 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l7 + 3456, $l11);
namespace\__storeI64($l7 + 3448, (namespace\__loadI64((($l4 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l7 + 3440, (namespace\__loadI64((($l4 + 24) & 0xFFFFFFFF))));
if ((($l11 > 0))) { goto B8332; }
if ((($l11 !== -5764607523034234880))) { goto B8331; }
B8332:
namespace\f73(($l7 + 3440) & 0xFFFFFFFF);
B8331:
namespace\__storeI64($l7 + 4016, (namespace\__loadI64($l7 + 3456)));
namespace\__storeI64($l7 + 4008, (namespace\__loadI64($l7 + 3448)));
namespace\__storeI64($l7 + 4000, (namespace\__loadI64($l7 + 3440)));
$l10 = (F61::run(($l7 + 4000) & 0xFFFFFFFF)) & 255;
if ((((namespace\__loadI64($l7 + 4016)) < 1))) { goto B8383; }
namespace\f64(($l7 + 4000) & 0xFFFFFFFF);
B8383:
$t2320 = namespace\__loadI64($l7 + 4040);
namespace\f325($l4, $l8, $t2320);
if ((($l10 === 12))) { goto B99; }
namespace\__storeI328($l0 + 3072, $l10);
namespace\__storeI328($l0 + 3090, $l2);
goto B100;
B1096:
if ((((namespace\__loadI32($l14)) === 1701736302))) { goto B1093; }
goto B1090;
B1095:
$t2324 = namespace\__loadI6432U((($l14 + 2) & 0xFFFFFFFF));
$t2325 = namespace\__loadI6432U($l14);
if ((((($t2324 << (32 & 63)) | $t2325) !== 7809643567067066222))) { goto B1090; }
goto B1091;
B1094:
if (((namespace\f21($l14, 1053181, 19)))) { goto B1090; }
B1093:
$l9 = 1;
namespace\__storeI328($l0 + 3102, 1);
goto B99;
B1092:
if (((namespace\f21($l14, 1053184, 16)))) { goto B1090; }
B1091:
namespace\__storeI328($l0 + 3102, 0);
goto B100;
B1090:
namespace\__storeI328($l0 + 3102, 2);
goto B100;
B1089:
F1104::run(($l7 + 4048) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI328U($l7 + 4048)) !== 1))) { goto B694; }
$l2 = ($l7 + 4056) & 0xFFFFFFFF;
$l9 = ((($l7 + 4048) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l10 = $l5 & (((int)(($l12 === 151))) | (((int)(($l12 === 146))) | ((int)(($l12 === 148)))));
$l4 = ($l10) ? $l2 : $l9;
$l2 = ($l10) ? $l9 : $l2;
$t2333 = ($l12 + 4294967150) & 0xFFFFFFFF;
if ($t2333 === 0) { goto B8440; } elseif ($t2333 === 1) { goto B8439; } elseif ($t2333 === 2) { goto B8438; } elseif ($t2333 === 3) { goto B8437; } elseif ($t2333 === 4) { goto B8435; } elseif ($t2333 === 5) { goto B8436; } else { goto B8435; }
B8440:
namespace\__storeI64($l0 + 1680, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1672, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1664, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1616, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1624, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1632, (namespace\__loadI64($l4 + 16)));
goto B100;
B8439:
namespace\__storeI64($l0 + 1608, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1600, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1592, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1640, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1648, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1656, (namespace\__loadI64($l4 + 16)));
goto B100;
B8438:
namespace\__storeI64($l0 + 1776, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1768, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1760, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1712, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1720, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1728, (namespace\__loadI64($l4 + 16)));
goto B100;
B8437:
namespace\__storeI64($l0 + 1704, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1696, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1688, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1736, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1744, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1752, (namespace\__loadI64($l4 + 16)));
goto B100;
B8436:
namespace\__storeI64($l0 + 1440, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1432, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1424, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1376, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1384, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1392, (namespace\__loadI64($l4 + 16)));
goto B100;
B8435:
namespace\__storeI64($l0 + 1368, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1360, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1352, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1400, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1408, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1416, (namespace\__loadI64($l4 + 16)));
goto B100;
B1088:
$l8 = (F1033::run($l4));
if (((($l8 & 255) !== 1))) { goto B99; }
$l4 = (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(1)))) { goto B99; }
if ((($l12 !== 143))) { goto B8535; }
namespace\__storeI32($l0 + 2996, $l4);
goto B100;
B8535:
namespace\__storeI32($l0 + 3000, $l4);
goto B100;
B1087:
namespace\f65(($l7 + 2120) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 2136));
namespace\__storeI64($l7 + 5272, $l8);
namespace\__storeI64($l7 + 5264, (namespace\__loadI64($l7 + 2128)));
namespace\__storeI64($l7 + 5256, (namespace\__loadI64($l7 + 2120)));
F887::run(($l7 + 2096) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 2112));
namespace\__storeI64($l7 + 8400, $l11);
namespace\__storeI64($l7 + 8392, (namespace\__loadI64($l7 + 2104)));
namespace\__storeI64($l7 + 8384, (namespace\__loadI64($l7 + 2096)));
if ((($l8 < 1))) { goto B8560; }
namespace\f64(($l7 + 5256) & 0xFFFFFFFF);
B8560:
$l4 = (namespace\f63(1224728, ($l7 + 8384) & 0xFFFFFFFF));
if ((($l11 < 1))) { goto B8567; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B8567:
if ((($l4 >= 11))) { goto B99; }
$l4 = (namespace\__loadI328U($l4 + 1224776));
if ((($l12 > 138))) { goto B8576; }
namespace\__storeI328($l0 + 3082, $l4);
goto B100;
B8576:
if ((($l12 > 140))) { goto B8582; }
namespace\__storeI328($l0 + 3083, $l4);
goto B100;
B8582:
namespace\__storeI328($l0 + 3084, $l4);
goto B100;
B1086:
namespace\__storeI328($l0 + 3080, 0);
goto B100;
B1085:
namespace\__storeI328($l0 + 3080, 1);
goto B100;
B1084:
if ((($l8 === 0))) { goto B99; }
namespace\f85($l4);
goto B99;
B1083:
namespace\__storeF64($l0 + 2904, (namespace\__loadF64($l4)));
$l20 = (namespace\__loadF64((($l4 + 8) & 0xFFFFFFFF)));
if ((($l8 === 0))) { goto B8606; }
namespace\f85($l4);
B8606:
namespace\__storeF64($l0 + 2912, $l20);
$l9 = 1;
goto B99;
B1082:
$l20 = (namespace\__loadF64($l4));
namespace\__storeF64($l0 + 2904, $l20);
if ((($l8 === 0))) { goto B8618; }
namespace\f85($l4);
B8618:
namespace\__storeF64($l0 + 2912, $l20);
$l9 = 1;
goto B99;
B1081:
namespace\__storeI328($l0 + 3079, 0);
$l9 = 1;
goto B99;
B1080:
namespace\__storeI328($l0 + 3079, 1);
$l9 = 1;
goto B99;
B1079:
namespace\__storeI64($l7 + 5256, 0);
namespace\__storeI64($l7 + 5264, 0);
namespace\__storeI64($l7 + 5272, 0);
namespace\f65(($l7 + 2056) & 0xFFFFFFFF, $l3);
$l11 = (namespace\__loadI64($l7 + 2072));
namespace\__storeI64($l7 + 8400, $l11);
$l16 = (namespace\__loadI64($l7 + 2064));
namespace\__storeI64($l7 + 8392, $l16);
namespace\__storeI64($l7 + 8384, (namespace\__loadI64($l7 + 2056)));
F887::run(($l7 + 2032) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2048));
namespace\__storeI64($l7 + 10296, $l8);
$l15 = (namespace\__loadI64($l7 + 2040));
namespace\__storeI64($l7 + 10288, $l15);
namespace\__storeI32($l7 + 10284, (namespace\__loadI32($l7 + 2036)));
$l2 = (namespace\__loadI32($l7 + 2032));
namespace\__storeI32($l7 + 10280, $l2);
$l4 = 0;
$l9 = (int)(($l8 < -6917529027641081856));
if ((((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l15) !== 4))) { goto B8660; }
$l4 = (int)(((namespace\__loadI32((($l9) ? (($l7 + 10280) & 0xFFFFFFFF) : $l2))) === 1701736302));
B8660:
if ((($l8 < 1))) { goto B8667; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B8667:
if (($l4)) { goto B8674; }
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l16) !== 0))) { goto B8673; }
B8674:
if ((($l11 < 1))) { goto B8680; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B8680:
namespace\__zero24($l7 + 4160);
goto B8672;
B8673:
namespace\f934(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
if ((($l11 < 1))) { goto B8691; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B8691:
$l10 = (int)(($l12 === 133));
$l9 = (namespace\__loadI32($l7 + 8824));
$l15 = (namespace\__loadI64($l7 + 8832));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l8 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B8702; }
$l4 = ($l9 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 9240, $l11);
namespace\__storeI64($l7 + 9232, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 9224, (namespace\__loadI64($l4)));
if ((($l11 > 0))) { goto B8716; }
if ((($l11 !== -5764607523034234880))) { goto B8715; }
B8716:
namespace\f73(($l7 + 9224) & 0xFFFFFFFF);
B8715:
$l11 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if (((($l11 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B8725; }
$l2 = $l10;
goto B8724;
B8725:
$l2 = $l10;
$l16 = (F1033::run(($l9 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if (((($l16 & 255) !== 1))) { goto B8724; }
$l11 = (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2));
$l2 = (((($l16 >> 32) & 4294967295)) & 0xFFFFFFFF);
B8724:
$l4 = (F68::run(($l7 + 5256) & 0xFFFFFFFF, 32, 1834559415));
namespace\__storeI32($l4 + 24, $l2);
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9240)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9232)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9224)));
$l8 = $l11;
continue 1;
}
B8702:
$t2422 = namespace\__loadI64($l7 + 8840);
namespace\f325($l9, $l15, $t2422);
namespace\__storeI64($l7 + 4176, (namespace\__loadI64($l7 + 5272)));
namespace\__storeI64($l7 + 4168, (namespace\__loadI64($l7 + 5264)));
namespace\__storeI64($l7 + 4160, (namespace\__loadI64($l7 + 5256)));
B8672:
if ((($l12 !== 132))) { goto B8762; }
$t2427 = namespace\__loadI32($l0 + 2384);
$t2428 = namespace\__loadI64($l0 + 2392);
$t2429 = namespace\__loadI64($l0 + 2400);
F1105::run($t2427, $t2428, $t2429);
namespace\__storeI64($l0 + 2400, (namespace\__loadI64($l7 + 4176)));
namespace\__storeI64($l0 + 2392, (namespace\__loadI64($l7 + 4168)));
namespace\__storeI64($l0 + 2384, (namespace\__loadI64($l7 + 4160)));
$l9 = 1;
goto B99;
B8762:
if ((($l12 !== 133))) { goto B8778; }
$t2434 = namespace\__loadI32($l0 + 2432);
$t2435 = namespace\__loadI64($l0 + 2440);
$t2436 = namespace\__loadI64($l0 + 2448);
F1105::run($t2434, $t2435, $t2436);
namespace\__storeI64($l0 + 2448, (namespace\__loadI64($l7 + 4176)));
namespace\__storeI64($l0 + 2440, (namespace\__loadI64($l7 + 4168)));
namespace\__storeI64($l0 + 2432, (namespace\__loadI64($l7 + 4160)));
$l9 = 1;
goto B99;
B8778:
$t2440 = namespace\__loadI32($l0 + 2408);
$t2441 = namespace\__loadI64($l0 + 2416);
$t2442 = namespace\__loadI64($l0 + 2424);
F1105::run($t2440, $t2441, $t2442);
namespace\__storeI64($l0 + 2424, (namespace\__loadI64($l7 + 4176)));
namespace\__storeI64($l0 + 2416, (namespace\__loadI64($l7 + 4168)));
namespace\__storeI64($l0 + 2408, (namespace\__loadI64($l7 + 4160)));
$l9 = 1;
goto B99;
B1078:
if ((($l11 !== 4))) { goto B8808; }
if ((((namespace\__loadI32($l14)) !== 1869903201))) { goto B8808; }
$l8 = 0;
$l4 = 0;
$l2 = 1098060;
$l11 = 0;
goto B8807;
B8808:
namespace\f65(($l7 + 1824) & 0xFFFFFFFF, $l3);
$l11 = (namespace\__loadI64($l7 + 1840));
$l8 = (namespace\__loadI64($l7 + 1832));
$l4 = (namespace\__loadI32($l7 + 1828));
$l2 = (namespace\__loadI32($l7 + 1824));
B8807:
if ((((namespace\__loadI64($l0 + 2352)) < 1))) { goto B8830; }
namespace\f64(($l0 + 2336) & 0xFFFFFFFF);
B8830:
namespace\__storeI64($l0 + 2352, $l11);
namespace\__storeI64($l0 + 2344, $l8);
namespace\__storeI32($l0 + 2340, $l4);
namespace\__storeI32($l0 + 2336, $l2);
$l9 = 1;
goto B99;
B1077:
namespace\f934(($l7 + 4192) & 0xFFFFFFFF, $l4);
$l10 = ($l0 + 2281) & 0xFFFFFFFF;
$l9 = ($l7 + 5281) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64($l7 + 4200));
$l8 = $l15;
$l12 = (namespace\__loadI32($l7 + 4192));
$l4 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B8852; }
$l11 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$t2459 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l11 < -6917529027641081856));
if ((((($l2) ? (((($l11 >> 56) & 255)) & 31) : $t2459) !== 4))) { goto B8858; }
$t2461 = namespace\__loadI32($l4);
if ((((namespace\__loadI32((($l2) ? $l4 : $t2461))) === 1869903201))) { goto B8857; }
B8858:
F892::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B8871; }
namespace\__storeI32($l7 + 4184, (namespace\__loadI32($l9)));
namespace\__storeI32($l7 + 4187, (namespace\__loadI32($l9 + 3)));
if ((((namespace\__loadI328U($l7 + 5280)) !== 1))) { goto B8857; }
$l20 = (namespace\__loadF64($l7 + 5272));
namespace\__storeF64($l0 + 2264, (namespace\__loadF64($l7 + 5264)));
namespace\__storeI328($l0 + 2280, 1);
namespace\__storeI32($l10, (namespace\__loadI32($l7 + 4184)));
namespace\__storeI32($l10 + 3, (namespace\__loadI32($l7 + 4187)));
namespace\__storeF64($l0 + 2272, $l20);
goto B8857;
B8871:
$l11 = (F1033::run($l4));
if (((($l11 & 255) !== 1))) { goto B8857; }
$l2 = (((($l11 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) <= namespace\__s32(0)))) { goto B8857; }
namespace\__storeI32($l0 + 3004, $l2);
B8857:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B8852:
$t2477 = namespace\__loadI64($l7 + 4208);
namespace\f325($l12, $l15, $t2477);
$l9 = 1;
goto B99;
B1076:
if ((($l11 !== 4))) { goto B8913; }
if ((((namespace\__loadI32($l14)) !== 1869903201))) { goto B8913; }
namespace\__storeI32($l0 + 3004, 0);
$l9 = 1;
goto B99;
B8913:
$l8 = (F1033::run($l4));
if (((($l8 & 255) !== 1))) { goto B99; }
$l4 = (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(1)))) { goto B99; }
namespace\__storeI32($l0 + 3004, $l4);
$l9 = 1;
goto B99;
B1075:
namespace\__storeI328($l0 + 3094, 0);
$l9 = 1;
goto B99;
B1074:
namespace\__storeI328($l0 + 3094, 1);
$l9 = 1;
goto B99;
B1073:
F1106::run($l0);
B1072:
namespace\__storeI328($l0 + 8, $l42);
namespace\__storeI328($l0, $l6);
namespace\__storeI64($l0 + 9, (namespace\__loadI64($l7 + 10672)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l7 + 10679)));
namespace\__storeI328($l0 + 33, $l18);
namespace\__storeI328($l0 + 32, $l10);
namespace\__storeI64($l0 + 24, $l8);
namespace\__storeI32($l0 + 34, (namespace\__loadI32($l7 + 10664)));
namespace\__storeI3216($l0 + 38, (namespace\__loadI3216U($l7 + 10668)));
namespace\__storeI328($l0 + 40, $l4);
namespace\__storeI64($l0 + 41, (namespace\__loadI64($l7 + 10648)));
namespace\__storeI64($l0 + 48, (namespace\__loadI64($l7 + 10655)));
namespace\__storeI328($l0 + 65, $l68);
namespace\__storeI328($l0 + 64, $l47);
namespace\__storeI64($l0 + 56, $l16);
namespace\__storeI64($l0 + 72, $l15);
namespace\__storeI64($l0 + 80, $l11);
namespace\__storeI328($l0 + 88, $l66);
namespace\__storeI328($l0 + 120, $l9);
namespace\__storeF64($l0 + 112, $l19);
namespace\__storeF64($l0 + 104, $l20);
namespace\__storeI32($l0 + 66, (namespace\__loadI32($l7 + 10640)));
namespace\__storeI3216($l0 + 70, (namespace\__loadI3216U($l7 + 10644)));
namespace\__storeI64($l0 + 89, (namespace\__loadI64($l7 + 8824)));
namespace\__storeI64($l0 + 96, (namespace\__loadI64($l7 + 8831)));
namespace\__storeI64($l0 + 121, (namespace\__loadI64($l7 + 9384)));
namespace\__storeI64($l0 + 128, (namespace\__loadI64($l7 + 9391)));
namespace\__storeI3216($l0 + 158, $l14);
namespace\__storeI3216($l0 + 156, $l1);
namespace\__storeI3216($l0 + 154, $l12);
namespace\__storeI3216($l0 + 152, $l2);
namespace\__storeI328($l0 + 168, $l48);
namespace\__storeF32($l0 + 148, $l75);
namespace\__storeF32($l0 + 144, $l76);
namespace\__storeF32($l0 + 140, $l77);
namespace\__storeF32($l0 + 136, $l22);
namespace\__storeI3216($l0 + 160, $l3);
namespace\__storeI3216($l0 + 162, $l17);
namespace\__storeI3216($l0 + 164, $l5);
namespace\__storeI3216($l0 + 166, $l13);
$l9 = 1;
goto B99;
B1071:
if ((($l11 !== 4))) { goto B8999; }
if ((((namespace\__loadI32($l14)) !== 1869903201))) { goto B8999; }
namespace\__storeI64($l0 + 2928, 0);
$l9 = 1;
goto B99;
B8999:
namespace\f65(($l7 + 1312) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 1328));
namespace\__storeI64($l7 + 4256, $l8);
$l11 = (namespace\__loadI64($l7 + 1320));
namespace\__storeI64($l7 + 4248, $l11);
namespace\__storeI64($l7 + 4240, (namespace\__loadI64($l7 + 1312)));
if (((((namespace\f66(($l7 + 4240) & 0xFFFFFFFF, 1219768)) & 1) === 0))) { goto B9022; }
namespace\f67(($l7 + 1240) & 0xFFFFFFFF, ($l7 + 4240) & 0xFFFFFFFF, 5, (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11);
$l15 = (namespace\__loadI64($l7 + 1256));
namespace\__storeI64($l7 + 3288, $l15);
namespace\__storeI64($l7 + 3280, (namespace\__loadI64($l7 + 1248)));
namespace\__storeI64($l7 + 3272, (namespace\__loadI64($l7 + 1240)));
namespace\f65(($l7 + 1216) & 0xFFFFFFFF, ($l7 + 3272) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1232));
$l11 = (namespace\__loadI64($l7 + 1224));
$l4 = (namespace\__loadI32($l7 + 1220));
$l2 = (namespace\__loadI32($l7 + 1216));
if ((($l15 < 1))) { goto B9043; }
namespace\f64(($l7 + 3272) & 0xFFFFFFFF);
B9043:
if ((((namespace\__loadI64($l7 + 4256)) >= 1))) { goto B9021; }
goto B9020;
B9022:
if (((((namespace\f888(($l7 + 4240) & 0xFFFFFFFF, 1219624)) & 1) === 0))) { goto B9019; }
$l8 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11;
$l11 = (\is_int($v64 = $l8 + -5) ? $v64 : namespace\__add64($l8, -5));
if (((($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B9018; }
namespace\f67(($l7 + 1288) & 0xFFFFFFFF, ($l7 + 4240) & 0xFFFFFFFF, 0, $l11);
$l15 = (namespace\__loadI64($l7 + 1304));
namespace\__storeI64($l7 + 3264, $l15);
namespace\__storeI64($l7 + 3256, (namespace\__loadI64($l7 + 1296)));
namespace\__storeI64($l7 + 3248, (namespace\__loadI64($l7 + 1288)));
namespace\f65(($l7 + 1264) & 0xFFFFFFFF, ($l7 + 3248) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1280));
$l11 = (namespace\__loadI64($l7 + 1272));
$l4 = (namespace\__loadI32($l7 + 1268));
$l2 = (namespace\__loadI32($l7 + 1264));
if ((($l15 < 1))) { goto B9077; }
namespace\f64(($l7 + 3248) & 0xFFFFFFFF);
B9077:
if ((((namespace\__loadI64($l7 + 4256)) < 1))) { goto B9020; }
B9021:
namespace\f64(($l7 + 4240) & 0xFFFFFFFF);
B9020:
namespace\__storeI64($l7 + 4256, $l8);
namespace\__storeI64($l7 + 4248, $l11);
namespace\__storeI32($l7 + 4244, $l4);
namespace\__storeI32($l7 + 4240, $l2);
B9019:
if (((((namespace\f322(($l7 + 4240) & 0xFFFFFFFF, 1234184)) & 1) === 0))) { goto B9095; }
F1028::run(($l7 + 4216) & 0xFFFFFFFF, ($l7 + 4240) & 0xFFFFFFFF, 47);
if ((((namespace\__loadI64($l7 + 4256)) < 1))) { goto B9100; }
namespace\f64(($l7 + 4240) & 0xFFFFFFFF);
B9100:
$l4 = (namespace\__loadI32($l7 + 4216));
$l8 = (namespace\__loadI64($l7 + 4224));
if ((($l8 !== 2))) { goto B9094; }
F890::run(($l7 + 1184) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 1184)) !== 1))) { goto B9093; }
$l20 = (namespace\__loadF64($l7 + 1192));
F890::run(($l7 + 1168) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l19 = (namespace\__loadF64($l7 + 1176));
$l8 = (namespace\__loadI64($l7 + 1168));
$t2539 = namespace\__loadI64($l7 + 4232);
namespace\f325($l4, 2, $t2539);
if ((($l8 !== 1))) { goto B99; }
if (((((int)(($l20 > (0.0)))) === 0))) { goto B99; }
if (((((int)(($l19 > (0.0)))) === 0))) { goto B99; }
namespace\__storeF64($l0 + 2928, namespace\__fdiv($l20, $l19));
$l9 = 1;
goto B99;
B9095:
F890::run(($l7 + 1200) & 0xFFFFFFFF, ($l7 + 4240) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1208));
$l11 = (namespace\__loadI64($l7 + 1200));
if ((((namespace\__loadI64($l7 + 4256)) < 1))) { goto B9140; }
namespace\f64(($l7 + 4240) & 0xFFFFFFFF);
B9140:
if ((($l11 !== 1))) { goto B99; }
if (((((int)(((\unpack('e', \pack('q', $l8))[1]) > (0.0)))) === 0))) { goto B99; }
namespace\__storeI64($l0 + 2928, $l8);
$l9 = 1;
goto B99;
B9094:
$t2549 = namespace\__loadI64($l7 + 4232);
namespace\f325($l4, $l8, $t2549);
goto B99;
B9093:
$t2550 = namespace\__loadI64($l7 + 4232);
namespace\f325($l4, 2, $t2550);
goto B99;
B9018:
namespace\f45(247901176, 3003);
namespace\__trap();
B1070:
$t2551 = namespace\__loadI32($l0 + 3028);
$l8 = (F1101::run($l3, $t2551));
if (((($l8 & 255) !== 1))) { goto B99; }
$l4 = (((($l8 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
if ((($l12 !== 116))) { goto B9171; }
$l9 = 1;
namespace\__storeI328($l0 + 2774, 1);
namespace\__storeI32($l0 + 2768, $l4);
goto B99;
B9171:
$l9 = 1;
namespace\__storeI328($l0 + 2790, 1);
namespace\__storeI32($l0 + 2784, $l4);
goto B99;
B1069:
$l4 = (F1107::run($l4)) & 255;
if ((($l4 === 10))) { goto B99; }
if ((($l12 !== 115))) { goto B9188; }
namespace\__storeI328($l0 + 2772, $l4);
$l9 = 1;
goto B99;
B9188:
namespace\__storeI328($l0 + 2788, $l4);
$l9 = 1;
goto B99;
B1068:
F1108::run(($l7 + 1136) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI64($l7 + 1136)) !== 1))) { goto B99; }
$l8 = (namespace\__loadI64($l7 + 1144));
if ((($l12 !== 114))) { goto B9205; }
$l9 = 1;
namespace\__storeI328($l0 + 2773, 1);
namespace\__storeI64($l0 + 2760, $l8);
goto B99;
B9205:
$l9 = 1;
namespace\__storeI328($l0 + 2789, 1);
namespace\__storeI64($l0 + 2776, $l8);
goto B99;
B1067:
$t2562 = namespace\__loadI32($l0 + 3028);
F1109::run(($l7 + 4264) & 0xFFFFFFFF, $l3, $t2562, $l6);
if ((($l12 !== 113))) { goto B9220; }
namespace\__storeI328($l0 + 2774, (namespace\__loadI328U($l7 + 4278)));
namespace\__storeI3216($l0 + 2772, (namespace\__loadI3216U($l7 + 4276)));
namespace\__storeI32($l0 + 2768, (namespace\__loadI32($l7 + 4272)));
namespace\__storeF64($l0 + 2760, (namespace\__loadF64($l7 + 4264)));
$l9 = 1;
goto B99;
B9220:
namespace\__storeI64($l0 + 2784, (namespace\__loadI64($l7 + 4272)));
namespace\__storeI64($l0 + 2776, (namespace\__loadI64($l7 + 4264)));
$l9 = 1;
goto B99;
B1066:
$l9 = 1;
namespace\__storeI328($l0 + 3088, ($l5 & 1) ? 1 : 2);
goto B99;
B1065:
$l9 = 1;
namespace\__storeI328($l0 + 3088, ($l5 & 1) ? 2 : 1);
goto B99;
B1064:
namespace\__storeI328($l0 + 3088, 0);
$l9 = 1;
goto B99;
B1063:
namespace\__storeI328($l0 + 3088, 3);
$l9 = 1;
goto B99;
B1062:
namespace\__storeI328($l0 + 3088, 2);
$l9 = 1;
goto B99;
B1061:
$l9 = 1;
namespace\__storeI328($l0 + 3088, 1);
goto B99;
B1060:
$l9 = 1;
namespace\__storeI328($l0 + 3115, 1);
namespace\__storeI328($l0 + 3087, 0);
goto B99;
B1059:
namespace\__storeI328($l0 + 3115, 0);
$l9 = 1;
namespace\__storeI328($l0 + 3087, ($l5 & 1) ? 1 : 2);
goto B99;
B1058:
namespace\__storeI328($l0 + 3115, 0);
$l9 = 1;
namespace\__storeI328($l0 + 3087, ($l5 & 1) ? 2 : 1);
goto B99;
B1057:
namespace\__storeI328($l0 + 3115, 0);
namespace\__storeI328($l0 + 3087, 0);
$l9 = 1;
goto B99;
B1056:
namespace\__storeI328($l0 + 3115, 0);
namespace\__storeI328($l0 + 3087, 2);
$l9 = 1;
goto B99;
B1055:
namespace\__storeI328($l0 + 3115, 0);
$l9 = 1;
namespace\__storeI328($l0 + 3087, 1);
goto B99;
B1054:
namespace\f934(($l7 + 4304) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 4312));
if ((namespace\__ltu64(-3, ((\is_int($v64 = $l8 + -3) ? $v64 : namespace\__add64($l8, -3)))))) { goto B9296; }
$t2572 = namespace\__loadI32($l7 + 4304);
$t2573 = namespace\__loadI64($l7 + 4320);
namespace\f325($t2572, $l8, $t2573);
goto B99;
B9296:
$l4 = (namespace\__loadI32($l7 + 4304));
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B9310; }
$l11 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 3480, $l11);
namespace\__storeI64($l7 + 3472, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 3464, (namespace\__loadI64($l4)));
if ((($l11 > 0))) { goto B9309; }
if ((($l11 === -5764607523034234880))) { goto B9309; }
goto B9308;
B9310:
$l11 = (namespace\__loadI64((($l4 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l7 + 3480, $l11);
namespace\__storeI64($l7 + 3472, (namespace\__loadI64((($l4 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l7 + 3464, (namespace\__loadI64((($l4 + 24) & 0xFFFFFFFF))));
if ((($l11 > 0))) { goto B9309; }
if ((($l11 !== -5764607523034234880))) { goto B9308; }
B9309:
namespace\f73(($l7 + 3464) & 0xFFFFFFFF);
B9308:
$l11 = (namespace\__loadI64($l7 + 3480));
namespace\__storeI64($l7 + 4296, $l11);
$l15 = (namespace\__loadI64($l7 + 3472));
namespace\__storeI64($l7 + 4288, $l15);
namespace\__storeI64($l7 + 4280, (namespace\__loadI64($l7 + 3464)));
$l2 = (int)(($l11 < -6917529027641081856));
if ((((($l2) ? (((($l11 >> 56) & 255)) & 31) : $l15) !== 8))) { goto B9349; }
$t2590 = namespace\__loadI32($l7 + 4280);
if ((((namespace\__loadI64((($l2) ? (($l7 + 4280) & 0xFFFFFFFF) : $t2590))) !== 7308895159548338530))) { goto B9349; }
$l2 = 2;
if ((($l11 < 1))) { goto B9348; }
namespace\f64(($l7 + 3464) & 0xFFFFFFFF);
goto B9348;
B9349:
$l2 = (F1110::run(($l7 + 4280) & 0xFFFFFFFF)) & 255;
if ((($l11 < 1))) { goto B9365; }
namespace\f64(($l7 + 4280) & 0xFFFFFFFF);
B9365:
if ((($l2 !== 8))) { goto B9348; }
$t2597 = namespace\__loadI64($l7 + 4320);
namespace\f325($l4, $l8, $t2597);
goto B99;
B9348:
if ((($l12 === 109))) { goto B9376; }
$l10 = (F885::run($l4));
$t2600 = namespace\__loadI64($l7 + 4320);
namespace\f325($l4, $l8, $t2600);
$l4 = $l10 & 255;
if ((($l4 === 9))) { goto B99; }
namespace\__storeI328($l0 + 3092, $l2);
namespace\__storeI328($l0 + 3074, $l4);
$l9 = 1;
goto B99;
B9376:
$l10 = (F1098::run($l4));
$t2603 = namespace\__loadI64($l7 + 4320);
namespace\f325($l4, $l8, $t2603);
$l4 = $l10 & 255;
if ((($l4 === 8))) { goto B99; }
namespace\__storeI328($l0 + 3091, $l2);
namespace\__storeI328($l0 + 3073, $l4);
$l9 = 1;
goto B99;
B1053:
$l4 = (F1110::run($l4)) & 255;
if ((($l4 === 8))) { goto B99; }
if ((($l12 !== 107))) { goto B9407; }
namespace\__storeI328($l0 + 3091, $l4);
$l9 = 1;
goto B99;
B9407:
namespace\__storeI328($l0 + 3092, $l4);
$l9 = 1;
goto B99;
B1052:
F1082::run(($l7 + 4328) & 0xFFFFFFFF, $l3, $l6);
if ((($l12 === 104))) { goto B9421; }
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
if (((((int)(((namespace\__loadI64($l0 + 2256)) === 0))) === 0))) { goto B9420; }
goto B9419;
B9421:
$l4 = ($l0 + 2216) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2232)) === 0))) { goto B9431; }
namespace\f85((namespace\__loadI6432U($l4)));
B9431:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4344)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 4336)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 4328)));
$l9 = 1;
goto B99;
B9420:
namespace\f85((namespace\__loadI6432U($l4)));
B9419:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4344)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 4336)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 4328)));
$l9 = 1;
goto B99;
B1051:
F1092::run(($l7 + 4376) & 0xFFFFFFFF, $l3);
if ((($l12 !== 95))) { goto B9460; }
$l4 = ($l0 + 424) & 0xFFFFFFFF;
F1093::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l7 + 4376) & 0xFFFFFFFF, 88);
$l9 = 1;
goto B99;
B9460:
$l4 = ($l0 + 512) & 0xFFFFFFFF;
F1093::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l7 + 4376) & 0xFFFFFFFF, 88);
$l9 = 1;
goto B99;
B1050:
$l2 = ((($l7 + 4512) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
if ((($l11 !== 7))) { goto B9479; }
if ((((namespace\f21($l14, 1059801, 7)) === 0))) { goto B9478; }
B9479:
if (((namespace\f66($l4, 1231280)) & 1)) { goto B9478; }
if (((((namespace\f66($l4, 1231352)) & 1) === 0))) { goto B9477; }
B9478:
namespace\__fill($__bloodpdfEngineM, ($l7 + 4512) & 0xFFFFFFFF, 0, 48);
$l4 = 1;
goto B9476;
B9477:
F1111::run(($l7 + 4512) & 0xFFFFFFFF, $l3, $l6);
$l4 = 0;
B9476:
namespace\__storeI64($l7 + 4504, (namespace\__loadI64($l7 + 4528)));
namespace\__storeI64($l7 + 4496, (namespace\__loadI64($l7 + 4520)));
namespace\__storeI64($l7 + 4488, (namespace\__loadI64($l7 + 4512)));
namespace\__storeI64($l7 + 4464, (namespace\__loadI64($l2)));
namespace\__storeI64($l7 + 4472, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l7 + 4480, (namespace\__loadI64($l2 + 16)));
if ((($l12 !== 93))) { goto B9512; }
namespace\__storeI328($l0 + 3077, $l4);
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2064)) === 0))) { goto B9517; }
namespace\f85((namespace\__loadI6432U($l4)));
B9517:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4504)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 4496)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 4488)));
$t2642 = namespace\__loadI32($l0 + 2096);
$t2643 = namespace\__loadI64($l0 + 2104);
$t2644 = namespace\__loadI64($l0 + 2112);
F1081::run($t2642, $t2643, $t2644);
namespace\__storeI64($l0 + 2112, (namespace\__loadI64($l7 + 4480)));
namespace\__storeI64($l0 + 2104, (namespace\__loadI64($l7 + 4472)));
namespace\__storeI64($l0 + 2096, (namespace\__loadI64($l7 + 4464)));
$l9 = 1;
goto B99;
B9512:
namespace\__storeI328($l0 + 3078, $l4);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2088)) === 0))) { goto B9545; }
namespace\f85((namespace\__loadI6432U($l4)));
B9545:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4504)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 4496)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 4488)));
$t2654 = namespace\__loadI32($l0 + 2120);
$t2655 = namespace\__loadI64($l0 + 2128);
$t2656 = namespace\__loadI64($l0 + 2136);
F1081::run($t2654, $t2655, $t2656);
namespace\__storeI64($l0 + 2136, (namespace\__loadI64($l7 + 4480)));
namespace\__storeI64($l0 + 2128, (namespace\__loadI64($l7 + 4472)));
namespace\__storeI64($l0 + 2120, (namespace\__loadI64($l7 + 4464)));
$l9 = 1;
goto B99;
B1049:
F1112::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B99; }
$l19 = (namespace\__loadF64($l7 + 5272));
$l20 = (namespace\__loadF64($l7 + 5264));
$l4 = (namespace\__loadI328U($l7 + 5280)) & 1;
if ((($l12 >= 91))) { goto B9581; }
namespace\__storeI328($l0 + 3075, $l4);
namespace\__storeF64($l0 + 2888, $l19);
namespace\__storeF64($l0 + 2872, $l20);
$l9 = 1;
goto B99;
B9581:
namespace\__storeI328($l0 + 3076, $l4);
namespace\__storeF64($l0 + 2896, $l19);
namespace\__storeF64($l0 + 2880, $l20);
$l9 = 1;
goto B99;
B1048:
namespace\f934(($l7 + 4560) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 4568));
if ((namespace\__ltu64(-3, ((\is_int($v64 = $l8 + -3) ? $v64 : namespace\__add64($l8, -3)))))) { goto B9597; }
$t2668 = namespace\__loadI32($l7 + 4560);
$t2669 = namespace\__loadI64($l7 + 4576);
namespace\f325($t2668, $l8, $t2669);
goto B99;
B9597:
$l4 = (namespace\__loadI32($l7 + 4560));
F1112::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) === 1))) { goto B9610; }
$t2673 = namespace\__loadI64($l7 + 4576);
namespace\f325($l4, $l8, $t2673);
goto B99;
B9610:
$l2 = (namespace\__loadI328U($l7 + 5280));
$l19 = (namespace\__loadF64($l7 + 5272));
$l20 = (namespace\__loadF64($l7 + 5264));
if ((($l8 !== 2))) { goto B9625; }
F1112::run(($l7 + 5256) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
$t2678 = namespace\__loadI64($l7 + 4576);
namespace\f325($l4, 2, $t2678);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B99; }
$l21 = (namespace\__loadF64($l7 + 5264));
$l74 = (namespace\__loadF64($l7 + 5272));
$l4 = (namespace\__loadI328U($l7 + 5280));
goto B9624;
B9625:
$t2684 = namespace\__loadI64($l7 + 4576);
namespace\f325($l4, $l8, $t2684);
$l4 = $l2;
$l21 = $l20;
$l74 = $l19;
B9624:
namespace\__storeI328($l0 + 3075, $l2 & 1);
namespace\__storeF64($l0 + 2888, $l19);
namespace\__storeF64($l0 + 2872, $l20);
namespace\__storeF64($l0 + 2896, $l74);
namespace\__storeF64($l0 + 2880, $l21);
$l9 = 1;
namespace\__storeI328($l0 + 3076, $l4 & 1);
goto B99;
B1047:
F890::run(($l7 + 864) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 864)) !== 1))) { goto B99; }
$t2687 = namespace\__loadI64($l7 + 872);
$l20 = \unpack('e', \pack('q', $t2687))[1];
$l20 = (($l20 < (0.0))) ? (0.0) : $l20;
if ((($l12 !== 82))) { goto B9664; }
namespace\__storeF64($l0 + 2856, $l20);
$l9 = 1;
goto B99;
B9664:
namespace\__storeF64($l0 + 2864, $l20);
$l9 = 1;
goto B99;
B1046:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l10 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l8))) { goto B9689; }
$l15 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$t2691 = (namespace\f63(1220080, $l4));
if ($t2691 === 0) { goto B9688; } elseif ($t2691 === 1) { goto B9687; } elseif ($t2691 === 2) { goto B9686; } elseif ($t2691 === 3) { goto B9685; } elseif ($t2691 === 4) { goto B9681; } elseif ($t2691 === 5) { goto B9680; } elseif ($t2691 === 6) { goto B9679; } else { goto B9678; }
B9689:
namespace\f325($l10, $l11, $l16);
namespace\__storeI328($l0 + 3071, $l12);
namespace\__storeI328($l0 + 3070, $l9);
$l9 = 1;
goto B99;
B9688:
if (($l2 & 1)) { goto B9678; }
$l9 = 0;
goto B9684;
B9687:
$l9 = 1;
if (((($l2 & 1) === 0))) { goto B9684; }
goto B9678;
B9686:
if (($l2 & 1)) { goto B9678; }
$l9 = 2;
goto B9684;
B9685:
if (($l2 & 1)) { goto B9678; }
$l9 = 3;
B9684:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = 1;
continue 1;
}
B9681:
$l4 = $l1 & 1;
$l8 = $l15;
$l1 = 1;
$l12 = 0;
if ((($l4 === 0))) { continue 1; }
goto B9678;
B9680:
$l12 = 1;
$l4 = $l1 & 1;
$l8 = $l15;
$l1 = 1;
if (($l4)) { goto B9678; }
continue 1;
B9679:
$l4 = $l1 & 1;
$l12 = 2;
$l8 = $l15;
$l1 = 1;
if ((($l4 === 0))) { continue 1; }
B9678:
break;
}
namespace\f325($l10, $l11, $l16);
$l9 = 0;
goto B99;
B1045:
$t2699 = namespace\__loadI64($l7 + 4600);
namespace\f325($l10, $l11, $t2699);
goto B99;
B1044:
namespace\__storeI328($l0 + 3071, 2);
$l9 = 1;
goto B99;
B1043:
$l9 = 1;
namespace\__storeI328($l0 + 3071, 1);
goto B99;
B1042:
namespace\__storeI328($l0 + 3071, 0);
$l9 = 1;
goto B99;
B1041:
namespace\__storeI328($l0 + 3070, 3);
$l9 = 1;
goto B99;
B1040:
namespace\__storeI328($l0 + 3070, 2);
$l9 = 1;
goto B99;
B1039:
$l9 = 1;
namespace\__storeI328($l0 + 3070, 1);
goto B99;
B1038:
namespace\__storeI328($l0 + 3070, 0);
$l9 = 1;
goto B99;
B1037:
namespace\__storeI328($l0 + 3069, 0);
$l9 = 1;
goto B99;
B1036:
$l9 = 1;
namespace\__storeI328($l0 + 3069, 1);
goto B99;
B1035:
$l4 = (F1099::run($l3)) & 255;
if ((($l4 === 21))) { goto B9799; }
namespace\__storeI328($l0 + 3068, $l4);
if ((((namespace\__loadI64($l0 + 1992)) >= 1))) { goto B9798; }
goto B9797;
B9799:
namespace\f65(($l7 + 792) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 808));
namespace\__storeI64($l7 + 4624, $l8);
$l11 = (namespace\__loadI64($l7 + 800));
namespace\__storeI64($l7 + 4616, $l11);
namespace\__storeI64($l7 + 4608, (namespace\__loadI64($l7 + 792)));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0))) { goto B9821; }
if (((namespace\f322(($l7 + 4608) & 0xFFFFFFFF, 1244936)) & 1)) { goto B9820; }
if (((namespace\f322(($l7 + 4608) & 0xFFFFFFFF, 1236392)) & 1)) { goto B9819; }
namespace\__storeI328($l0 + 3068, 4);
if ((((namespace\__loadI64($l0 + 1992)) < 1))) { goto B9831; }
namespace\f64(($l0 + 1976) & 0xFFFFFFFF);
B9831:
namespace\__storeI64($l0 + 1980, 0);
namespace\__storeI32($l0 + 1976, 1098060);
namespace\__storeI64($l0 + 1988, 0);
namespace\__storeI32($l0 + 1996, 0);
$l4 = ($l0 + 2624) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2640)) < 1))) { goto B9842; }
namespace\f64($l4);
B9842:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4624)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 4616)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 4608)));
$l9 = 1;
goto B99;
B9821:
if ((($l8 < 1))) { goto B99; }
namespace\f64(($l7 + 4608) & 0xFFFFFFFF);
goto B99;
B9820:
if ((($l8 < 1))) { goto B99; }
namespace\f64(($l7 + 4608) & 0xFFFFFFFF);
goto B99;
B9819:
if ((($l8 < 1))) { goto B99; }
namespace\f64(($l7 + 4608) & 0xFFFFFFFF);
goto B99;
B9798:
namespace\f64(($l0 + 1976) & 0xFFFFFFFF);
B9797:
namespace\__storeI64($l0 + 1980, 0);
namespace\__storeI32($l0 + 1976, 1098060);
namespace\__storeI64($l0 + 1988, 0);
namespace\__storeI32($l0 + 1996, 0);
if ((((namespace\__loadI64($l0 + 2640)) < 1))) { goto B9878; }
namespace\f64(($l0 + 2624) & 0xFFFFFFFF);
B9878:
namespace\__storeI64($l0 + 2628, 0);
namespace\__storeI32($l0 + 2624, 1098060);
namespace\__storeI64($l0 + 2636, 0);
namespace\__storeI32($l0 + 2644, 0);
$l9 = 1;
goto B99;
B1034:
namespace\f64($l4);
B1033:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4, (namespace\__loadI64($l2)));
if ((((namespace\__loadI64($l0 + 2640)) < 1))) { goto B9899; }
namespace\f64(($l0 + 2624) & 0xFFFFFFFF);
B9899:
namespace\__storeI64($l0 + 2628, 0);
namespace\__storeI32($l0 + 2624, 1098060);
namespace\__storeI64($l0 + 2636, 0);
namespace\__storeI32($l0 + 2644, 0);
$l9 = 1;
goto B99;
B1032:
$l9 = 1;
namespace\__storeI328($l0 + 3066, (namespace\f365(1220032, $l4)) & 1);
$l4 = 0;
if ((($l11 !== 8))) { goto B9916; }
$l4 = (int)(((namespace\__loadI64($l14)) === 7310016644531187297));
B9916:
namespace\__storeI328($l0 + 3067, $l4);
goto B99;
B1031:
namespace\__storeI3216($l0 + 3064, 256);
$l9 = 1;
goto B99;
B1030:
namespace\__storeI3216($l0 + 3064, 0);
$l9 = 1;
goto B99;
B1029:
$l9 = 1;
namespace\__storeI3216($l0 + 3064, 1);
goto B99;
B1028:
namespace\__storeI328($l0 + 3062, 0);
if ((($l11 !== 8))) { goto B1026; }
$l4 = (int)(((namespace\__loadI64($l14)) === 7812726301368083819));
B1027:
namespace\__storeI328($l0 + 3063, $l4);
$l9 = 1;
goto B99;
B1026:
namespace\__storeI328($l0 + 3063, 0);
$l9 = 1;
if ((($l11 !== 10))) { goto B99; }
if (((namespace\f21($l14, 1059590, 10)))) { goto B99; }
$l9 = 1;
namespace\__storeI328($l0 + 3066, 1);
goto B99;
B1025:
namespace\__storeI3216($l0 + 3104, 0);
$l9 = 1;
goto B99;
B1024:
$l9 = 1;
namespace\__storeI3216($l0 + 3104, 1);
goto B99;
B1023:
$l9 = 0;
$l4 = (namespace\f63(1219720, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
if ((($l12 === 65))) { goto B9971; }
if ((($l4 > 4))) { goto B99; }
B9971:
namespace\__storeI328($l0 + 3101, (($l4 < 5)) ? (((namespace\__shru64(8606712321, ($l4 << (3 & 63)))) & 0xFFFFFFFF)) : 0);
$l9 = 1;
if ((($l12 !== 65))) { goto B99; }
namespace\__storeI328($l0 + 3102, 0);
namespace\__storeI328($l0 + 3103, (int)(($l4 === 5)));
goto B99;
B1022:
namespace\__storeI328($l0 + 3097, 0);
$l9 = 1;
goto B99;
B1021:
$l9 = 1;
namespace\__storeI328($l0 + 3097, 1);
goto B99;
B1020:
if ((((namespace\__loadI32($l14)) === 1869903201))) { goto B1018; }
B1019:
F892::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B99; }
$t2747 = ((namespace\__loadI328U($l7 + 5280)) + 4294967295) & 0xFFFFFFFF;
if ($t2747 === 0) { goto B10001; } elseif ($t2747 === 1) { goto B10002; } else { goto B99; }
B10002:
$l20 = (namespace\__loadF64($l7 + 5272));
namespace\__storeI328($l0 + 3100, 0);
namespace\__storeI64($l0 + 2936, 0);
namespace\__storeF64($l0 + 2944, $l20);
$l9 = 1;
goto B99;
B10001:
$l20 = (namespace\__loadF64($l7 + 5264));
namespace\__storeI328($l0 + 3100, 0);
namespace\__storeF64($l0 + 2936, $l20);
namespace\__storeI64($l0 + 2944, 0);
$l9 = 1;
goto B99;
B1018:
namespace\__storeI64($l0 + 2936, 0);
namespace\__storeI328($l0 + 3100, 0);
namespace\__storeI64($l0 + 2944, 0);
$l9 = 1;
goto B99;
B1017:
if ((($l11 !== 4))) { goto B10029; }
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B10029; }
namespace\__storeI328($l0 + 3061, 0);
namespace\__storeI3216($l0 + 3059, 0);
$l9 = 1;
goto B99;
B10029:
namespace\f934(($l7 + 4664) & 0xFFFFFFFF, $l4);
$l8 = 0;
$l12 = (namespace\__loadI32($l7 + 4664));
$l15 = (namespace\__loadI64($l7 + 4672));
if ((($l15 !== 0))) { goto B10044; }
$t2756 = namespace\__loadI64($l7 + 4680);
namespace\f325($l12, 0, $t2756);
goto B99;
B10044:
$l11 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l2 = 0;
$l16 = (namespace\__loadI64($l7 + 4680));
$l1 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l12 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = $l2;
$l4 = $l9;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((($l11 === $l8))) { goto B10066; }
$l9 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = 1;
$t2760 = (namespace\f63(1219696, $l4));
if ($t2760 === 0) { continue 1; } elseif ($t2760 === 1) { goto B10064; } elseif ($t2760 === 2) { goto B10063; } else { goto B10065; }
}
B10066:
namespace\f325($l12, $l15, $l16);
$l9 = 1;
namespace\__storeI328($l0 + 3061, $l1 & 1);
namespace\__storeI328($l0 + 3060, $l14 & 1);
namespace\__storeI328($l0 + 3059, $l10 & 1);
goto B99;
B10065:
namespace\f325($l12, $l15, $l16);
$l9 = 0;
goto B99;
B10064:
$l14 = 1;
goto B10062;
B10063:
$l1 = 1;
B10062:
$l2 = $l10;
continue 1;
}
B1016:
F892::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B99; }
$l4 = (namespace\__loadI328U($l7 + 5280));
namespace\__storeI32($l7 + 4688, (namespace\__loadI32($l7 + 5281)));
namespace\__storeI32($l7 + 4691, (namespace\__loadI32($l7 + 5284)));
if (((((($l4 + 4294967295) & 0xFFFFFFFF) & 255) >= 2))) { goto B99; }
$l20 = (namespace\__loadF64($l7 + 5272));
namespace\__storeF64($l0 + 2552, (namespace\__loadF64($l7 + 5264)));
namespace\__storeI328($l0 + 2568, $l4);
namespace\__storeI328($l0 + 3058, 0);
namespace\__storeI32($l0 + 2569, (namespace\__loadI32($l7 + 4688)));
namespace\__storeI32($l0 + 2572, (namespace\__loadI32($l7 + 4691)));
namespace\__storeF64($l0 + 2560, $l20);
$l9 = 1;
goto B99;
B1015:
if ((($l20 != (256.0)))) { goto B1014; }
$l19 = \unpack('e', \pack('q', ($l8 | 4643211215818981376)))[1];
B1014:
namespace\__storeI328($l0 + 3057, 0);
namespace\__storeF64($l0 + 2848, $l19);
goto B694;
B1013:
F1083::run(($l7 + 736) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI64($l7 + 736)) !== 1))) { goto B99; }
$l8 = (namespace\__loadI64($l7 + 744));
$l20 = \unpack('e', \pack('q', $l8))[1];
if (((((int)(($l20 >= (0.0)))) === 0))) { goto B99; }
$l19 = 100000.0;
if (((((int)(($l20 < (100000.0)))) === 0))) { goto B10146; }
$l19 = $l20;
goto B10145;
B10146:
if ((($l20 != (100000.0)))) { goto B10145; }
$l19 = \unpack('e', \pack('q', ($l8 | 4681608360884174848)))[1];
B10145:
$l9 = 1;
namespace\__storeI328($l0 + 3057, 1);
namespace\__storeF64($l0 + 2848, $l19);
goto B99;
B1012:
$l9 = 0;
$l4 = (namespace\f63(1220584, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
if ((($l4 < 6))) { goto B10166; }
$l4 = (namespace\__loadI328U($l1 + 3055));
B10166:
namespace\__storeI328($l0 + 3055, $l4);
goto B694;
B1011:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = $l4;
$l4 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = $l4;
$l2 = namespace\__mul32((($l16 & 0xFFFFFFFF)), 24);
$l8 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l8))) { goto B10191; }
$l4 = ($l12 + $l2) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$t2784 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l11 < -6917529027641081856));
$l11 = namespace\__add64((($l9) ? (((($l11 >> 56) & 255)) & 31) : $t2784), -7);
if ((((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10188; }
$l16 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$t2786 = ($l11 & 0xFFFFFFFF);
if ($t2786 === 0) { goto B10189; } elseif ($t2786 === 1) { goto B10188; } elseif ($t2786 === 2) { goto B10190; } else { goto B10189; }
B10191:
namespace\f325($l12, $l15, $l63);
$l9 = 1;
if (((($l10 & 1) === 0))) { goto B104; }
namespace\__storeF64($l0 + 2968, $l20);
namespace\__storeF64($l0 + 2840, $l19);
namespace\__storeI328($l0 + 3122, $l14 & 1);
namespace\__storeI328($l0 + 3121, $l1 & 1);
goto B99;
B10190:
$t2788 = namespace\__loadI32($l4);
if (((namespace\f21(($l9) ? $l4 : $t2788, 1058446, 9)))) { goto B10188; }
$l4 = 1;
if (($l14 & 1)) { goto B10184; }
continue 3;
B10189:
$t2792 = namespace\__loadI32($l4);
if ((((namespace\f21(($l9) ? $l4 : $t2792, 1057116, 7)) === 0))) { goto B10185; }
B10188:
F892::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B10184; }
if (($l10 & 1)) { goto B10184; }
$l19 = (namespace\__loadF64($l7 + 5264));
$l20 = 0.0;
$t2800 = ((namespace\__loadI328U($l7 + 5280)) + 4294967295) & 0xFFFFFFFF;
if ($t2800 === 0) { goto B10239; } elseif ($t2800 === 1) { goto B10240; } else { goto B10184; }
B10240:
$l20 = (namespace\__loadF64($l7 + 5272));
$l19 = 0.0;
B10239:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
$l10 = 1;
continue 1;
}
B10185:
$l4 = 1;
if (((($l1 & 1) === 0))) { continue 1; }
B10184:
break;
}
break;
}
namespace\f325($l12, $l15, $l63);
goto B104;
B1010:
$l9 = 0;
$l4 = (namespace\f63(1220608, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
if ((($l4 < 4))) { goto B10271; }
$l4 = (namespace\__loadI328U($l1 + 3053));
B10271:
namespace\__storeI328($l0 + 3053, $l4);
goto B694;
B1009:
$l4 = (namespace\__loadI328U($l1 + 3052));
$l4 = (($l4 === 4)) ? 1 : $l4;
goto B1001;
B1008:
$l4 = 6;
goto B1001;
B1007:
$l4 = (namespace\__loadI328U($l1 + 3052));
goto B1001;
B1006:
$l4 = 3;
goto B1001;
B1005:
$l4 = 5;
goto B1001;
B1004:
$l4 = 2;
goto B1001;
B1003:
$l4 = 1;
goto B1001;
B1002:
$l4 = 4;
B1001:
namespace\__storeI328($l0 + 3052, $l4);
goto B694;
B1000:
if ((($l11 !== 6))) { goto B10310; }
if (((namespace\f21($l14, 1056004, 6)))) { goto B10310; }
$l8 = 0;
goto B10309;
B10310:
F1083::run(($l7 + 720) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI64($l7 + 720)) !== 1))) { goto B99; }
$l8 = (namespace\__loadI64($l7 + 728));
B10309:
if ((($l12 !== 50))) { goto B10326; }
namespace\__storeI64($l0 + 2824, $l8);
goto B694;
B10326:
namespace\__storeI64($l0 + 2832, $l8);
goto B694;
B999:
F890::run(($l7 + 704) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 704)) !== 1))) { goto B99; }
$l20 = (namespace\__loadF64($l7 + 712));
if (((((int)(($l20 >= (1.0)))) === 0))) { goto B99; }
if (((((int)(($l20 <= (1000.0)))) === 0))) { goto B99; }
$l20 = (namespace\f353($l20, 100.0, 900.0));
namespace\__storeI3216($l0 + 3012, (($l20 != $l20)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l20, (0.0))), (65535.0))))));
goto B694;
B998:
$t2822 = namespace\__loadI32($l7 + 4720);
$t2823 = namespace\__loadI64($l7 + 4736);
namespace\f325($t2822, 0, $t2823);
goto B99;
B997:
if ((($l11 !== 12))) { goto B10355; }
if (((namespace\f21($l14, 1053565, 12)))) { goto B10355; }
namespace\__storeI32($l0 + 3028, (namespace\__loadI32($l1 + 3028)));
goto B694;
B10355:
$t2828 = namespace\__loadI32($l1 + 3028);
$t2829 = namespace\__loadI328U($l0 + 3119);
$l8 = (F1069::run($l3, $t2828, $t2829));
if (((($l8 & 255) !== 1))) { goto B99; }
namespace\__storeI6432($l0 + 3028, (($l8 >> 8) & 72057594037927935));
goto B694;
B996:
if ((($l11 !== 4))) { goto B10374; }
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B10374; }
$l4 = ($l0 + 1904) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1920)) === 0))) { goto B10381; }
namespace\f85((namespace\__loadI6432U($l4)));
B10381:
namespace\__zero24($l4);
goto B694;
B10374:
namespace\__zero24($l7 + 10488);
namespace\f65(($l7 + 664) & 0xFFFFFFFF, $l3);
namespace\__storeI64($l7 + 10480, (namespace\__loadI64($l7 + 680)));
namespace\__storeI64($l7 + 10472, (namespace\__loadI64($l7 + 672)));
namespace\__storeI64($l7 + 10464, (namespace\__loadI64($l7 + 664)));
F887::run(($l7 + 640) & 0xFFFFFFFF, ($l7 + 10464) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 656));
namespace\__storeI64($l7 + 9376, $l8);
$l11 = (namespace\__loadI64($l7 + 648));
namespace\__storeI64($l7 + 9368, $l11);
namespace\__storeI32($l7 + 9364, (namespace\__loadI32($l7 + 644)));
$l2 = (namespace\__loadI32($l7 + 640));
namespace\__storeI32($l7 + 9360, $l2);
$l4 = 0;
$l9 = (int)(($l8 < -6917529027641081856));
if ((((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l11) !== 4))) { goto B10416; }
$l4 = (int)(((namespace\__loadI32((($l9) ? (($l7 + 9360) & 0xFFFFFFFF) : $l2))) === 1701736302));
B10416:
if ((($l8 < 1))) { goto B10423; }
namespace\f64(($l7 + 9360) & 0xFFFFFFFF);
B10423:
$l8 = (namespace\__loadI64($l7 + 10480));
if (($l4)) { goto B10431; }
$t2850 = namespace\__loadI64($l7 + 10472);
$l15 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t2850;
if ((($l15 !== 0))) { goto B10430; }
B10431:
if ((($l8 < 1))) { goto B104; }
namespace\f64(($l7 + 10464) & 0xFFFFFFFF);
goto B104;
B10430:
$l10 = ((($l7 + 10000) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ((($l7 + 9776) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l1 = ((($l7 + 9720) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l3 = ((($l7 + 9440) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = ((($l7 + 9384) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l12 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l8 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B10459; }
$t2854 = namespace\__loadI32($l7 + 10464);
$l2 = (((namespace\__loadI64($l7 + 10480)) < -6917529027641081856)) ? (($l7 + 10464) & 0xFFFFFFFF) : $t2854;
$l4 = ($l2 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 !== $l8))) { goto B10468; }
$l8 = $l15;
goto B10458;
B10468:
$l11 = (namespace\__loadI648U($l4));
if ((((32 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10458; }
if (((((((namespace\__shru64(4294981120, $l11)) & 0xFFFFFFFF)) & 1) === 0))) { goto B10458; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B10459:
if ((((namespace\__loadI64($l7 + 10480)) >= 1))) { goto B10457; }
goto B10455;
B10458:
$l16 = ((($l8 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : $l8;
$l4 = ($l2 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (int)(($l16 === $l11));
if (($l9)) { goto B10493; }
$l2 = (namespace\__loadI328U($l4));
if ((($l2 === 40))) { goto B10499; }
if ((($l2 > 32))) { goto B10504; }
if (((((namespace\__shru64(4294981120, $l2)) & 0xFFFFFFFF)) & 1)) { goto B10499; }
B10504:
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
B10499:
break;
}
$l16 = $l11;
B10493:
namespace\f67(($l7 + 616) & 0xFFFFFFFF, ($l7 + 10464) & 0xFFFFFFFF, $l8, $l16);
$l8 = (namespace\__loadI64($l7 + 632));
namespace\__storeI64($l7 + 10352, $l8);
namespace\__storeI64($l7 + 10344, (namespace\__loadI64($l7 + 624)));
namespace\__storeI64($l7 + 10336, (namespace\__loadI64($l7 + 616)));
F887::run(($l7 + 592) & 0xFFFFFFFF, ($l7 + 10336) & 0xFFFFFFFF);
$l70 = (namespace\__loadI64($l7 + 608));
namespace\__storeI64($l7 + 10456, $l70);
namespace\__storeI64($l7 + 10448, (namespace\__loadI64($l7 + 600)));
namespace\__storeI64($l7 + 10440, (namespace\__loadI64($l7 + 592)));
if ((($l8 < 1))) { goto B10534; }
namespace\f64(($l7 + 10336) & 0xFFFFFFFF);
B10534:
if (($l9)) { goto B10539; }
$t2875 = namespace\__loadI32($l7 + 10464);
$l4 = (((((namespace\__loadI64($l7 + 10480)) < -6917529027641081856)) ? (($l7 + 10464) & 0xFFFFFFFF) : $t2875) + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l4)) === 40))) { goto B10456; }
B10539:
if ((($l70 < 1))) { goto B10549; }
namespace\f64(($l7 + 10440) & 0xFFFFFFFF);
B10549:
if ((((namespace\__loadI64($l7 + 10480)) < 1))) { goto B10455; }
B10457:
namespace\f64(($l7 + 10464) & 0xFFFFFFFF);
goto B10455;
B10456:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l11 = ((($l16 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : $l16;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l2 = 0;
$l8 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 !== $l8))) { goto B10568; }
$l63 = $l11;
goto B10453;
B10568:
$l9 = (namespace\__loadI328U($l4));
if ((($l9 !== 41))) { goto B10574; }
if (($l2)) { goto B10574; }
$l63 = $l8;
goto B10453;
B10574:
$t2886 = ($l9 + 4294967256) & 0xFFFFFFFF;
if ($t2886 === 0) { goto B10586; } elseif ($t2886 === 1) { goto B10585; } else { goto B10584; }
B10586:
$l2 = ($l2 + 1) & 0xFFFFFFFF;
if (($l2)) { goto B10584; }
namespace\f45(9434904, 133);
namespace\__trap();
B10585:
$l9 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ((($l9 > $l2))) { goto B10454; }
$l2 = $l9;
B10584:
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B10455:
$l8 = (namespace\__loadI64($l7 + 10504));
$l4 = (namespace\__loadI32($l7 + 10488));
$l11 = (namespace\__loadI64($l7 + 10496));
if (((((int)(($l11 === 0))) === 0))) { goto B10610; }
$l9 = 0;
if ((($l8 === 0))) { goto B99; }
namespace\f85($l4);
goto B99;
B10610:
$l2 = (namespace\__loadI32($l7 + 10492));
if ((((namespace\__loadI64($l0 + 1920)) === 0))) { goto B10623; }
namespace\f85((namespace\__loadI6432U($l0 + 1904)));
B10623:
namespace\__storeI64($l0 + 1920, $l8);
namespace\__storeI64($l0 + 1912, $l11);
namespace\__storeI32($l0 + 1908, $l2);
namespace\__storeI32($l0 + 1904, $l4);
goto B694;
B10454:
namespace\f45(9434904, 144);
namespace\__trap();
B10453:
namespace\f67(($l7 + 568) & 0xFFFFFFFF, ($l7 + 10464) & 0xFFFFFFFF, $l16, $l63);
namespace\__storeI64($l7 + 10432, (namespace\__loadI64($l7 + 584)));
namespace\__storeI64($l7 + 10424, (namespace\__loadI64($l7 + 576)));
namespace\__storeI64($l7 + 10416, (namespace\__loadI64($l7 + 568)));
F1028::run(($l7 + 9336) & 0xFFFFFFFF, ($l7 + 10416) & 0xFFFFFFFF, 44);
$l4 = (int)(($l11 !== $l8));
if ((((namespace\__loadI64($l7 + 10432)) < 1))) { goto B10648; }
namespace\f64(($l7 + 10416) & 0xFFFFFFFF);
B10648:
$l8 = $l4;
$l16 = (namespace\__loadI64($l7 + 9352));
$l11 = (namespace\__loadI64($l7 + 9344));
$l4 = (namespace\__loadI32($l7 + 9336));
$l2 = (namespace\f63(1219240, ($l7 + 10440) & 0xFFFFFFFF));
if ((($l70 < 1))) { goto B10663; }
namespace\f64(($l7 + 10440) & 0xFFFFFFFF);
B10663:
$l8 = (\is_int($v64 = $l63 + $l8) ? $v64 : namespace\__add64($l63, $l8));
$t2908 = $l2;
if ($t2908 === 0) { goto B10700; } elseif ($t2908 === 1) { goto B10698; } elseif ($t2908 === 2) { goto B10698; } elseif ($t2908 === 3) { goto B10697; } elseif ($t2908 === 4) { goto B10697; } elseif ($t2908 === 5) { goto B10697; } elseif ($t2908 === 6) { goto B10696; } elseif ($t2908 === 7) { goto B10695; } elseif ($t2908 === 8) { goto B10695; } elseif ($t2908 === 9) { goto B10695; } elseif ($t2908 === 10) { goto B10693; } elseif ($t2908 === 11) { goto B10690; } elseif ($t2908 === 12) { goto B10701; } elseif ($t2908 === 13) { goto B10689; } elseif ($t2908 === 14) { goto B10688; } elseif ($t2908 === 15) { goto B10696; } elseif ($t2908 === 16) { goto B10694; } elseif ($t2908 === 17) { goto B10687; } elseif ($t2908 === 18) { goto B10691; } elseif ($t2908 === 19) { goto B10691; } elseif ($t2908 === 20) { goto B10686; } else { goto B10669; }
B10701:
if ((((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10699; }
goto B10669;
B10700:
if ((($l11 === 0))) { goto B10669; }
B10699:
F891::run(($l7 + 9312) & 0xFFFFFFFF, $l4, $l6);
$t2911 = namespace\__loadF64($l7 + 9328);
$l2 = (namespace\__loadI328U($l7 + 9312));
$l21 = ($l2) ? $t2911 : (0.0);
$t2913 = namespace\__loadF64($l7 + 9320);
$l74 = ($l2) ? $t2913 : (0.0);
if ((($l11 === 1))) { goto B10685; }
F891::run(($l7 + 9288) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
namespace\f325($l4, $l11, $l16);
$l20 = 0.0;
$l19 = 0.0;
if ((((namespace\__loadI328U($l7 + 9288)) === 0))) { goto B10670; }
$l19 = (namespace\__loadF64($l7 + 9304));
$l20 = (namespace\__loadF64($l7 + 9296));
goto B10670;
B10698:
if ((($l11 === 0))) { goto B10680; }
F891::run(($l7 + 10392) & 0xFFFFFFFF, $l4, $l6);
namespace\f325($l4, $l11, $l16);
if ((((namespace\__loadI328U($l7 + 10392)) !== 1))) { continue 1; }
$l20 = (namespace\__loadF64($l7 + 10408));
$l19 = (namespace\__loadF64($l7 + 10400));
if ((($l2 !== 1))) { goto B10745; }
namespace\__storeI64($l7 + 8416, 0);
namespace\__storeF64($l7 + 8408, $l20);
namespace\__storeI64($l7 + 8400, 0);
namespace\__storeF64($l7 + 8392, $l19);
namespace\__storeI328($l7 + 8384, 0);
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
continue 1;
B10745:
namespace\__storeF64($l7 + 8856, $l20);
namespace\__storeI64($l7 + 8848, 0);
namespace\__storeF64($l7 + 8840, $l19);
namespace\__storeI64($l7 + 8832, 0);
namespace\__storeI328($l7 + 8824, 0);
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
continue 1;
B10697:
if ((($l11 === 0))) { goto B10680; }
F890::run(($l7 + 264) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 264)) !== 1))) { goto B10669; }
$l20 = (namespace\__loadF64($l7 + 272));
if ((($l2 !== 3))) { goto B10684; }
if ((($l11 === 1))) { goto B10774; }
F890::run(($l7 + 248) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l19 = (namespace\__loadF64($l7 + 256));
$l63 = (namespace\__loadI64($l7 + 248));
namespace\f325($l4, $l11, $l16);
$l19 = (($l63 === 0)) ? $l20 : $l19;
goto B10671;
B10774:
namespace\f325($l4, 1, $l16);
$l19 = $l20;
goto B10671;
B10696:
if ((($l11 === 0))) { goto B10680; }
F886::run(($l7 + 280) & 0xFFFFFFFF, $l4);
$l70 = (namespace\__loadI64($l7 + 288));
$l63 = (namespace\__loadI64($l7 + 280));
namespace\f325($l4, $l11, $l16);
if ((($l63 !== 1))) { continue 1; }
namespace\__storeI328($l7 + 10280, 2);
namespace\__storeI64($l7 + 10288, $l70);
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
continue 1;
B10695:
if ((($l11 === 0))) { goto B10680; }
F886::run(($l7 + 312) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 312)) !== 1))) { goto B10669; }
$l63 = (namespace\__loadI64($l7 + 320));
if ((($l2 !== 7))) { goto B10813; }
if ((($l11 === 1))) { goto B10683; }
F886::run(($l7 + 296) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l71 = (namespace\__loadI64($l7 + 304));
$l70 = (namespace\__loadI64($l7 + 296));
namespace\f325($l4, $l11, $l16);
if ((($l70 !== 1))) { goto B10672; }
namespace\__storeI64($l7 + 10232, $l63);
namespace\__storeI328($l7 + 10224, 3);
namespace\__storeI64($l7 + 10240, $l71);
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10224) & 0xFFFFFFFF);
continue 1;
B10813:
namespace\f325($l4, $l11, $l16);
if ((($l2 !== 9))) { goto B10672; }
namespace\__storeI64($l7 + 10176, $l63);
namespace\__storeI328($l7 + 10168, 5);
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10168) & 0xFFFFFFFF);
continue 1;
B10694:
if ((!((15 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10669; }
goto B10692;
B10693:
if ((!((5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10669; }
B10692:
F890::run(($l7 + 408) & 0xFFFFFFFF, $l4);
$l20 = (namespace\__loadF64($l7 + 416));
$l70 = (namespace\__loadI64($l7 + 408));
F890::run(($l7 + 392) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l19 = (namespace\__loadF64($l7 + 400));
$l71 = (namespace\__loadI64($l7 + 392));
$l2 = (int)(($l2 === 10));
$l9 = ($l4 + (($l2) ? 48 : 96)) & 0xFFFFFFFF;
F890::run(($l7 + 376) & 0xFFFFFFFF, $l9);
$l21 = (namespace\__loadF64($l7 + 384));
$l72 = (namespace\__loadI64($l7 + 376));
F890::run(($l7 + 360) & 0xFFFFFFFF, ($l9 + 24) & 0xFFFFFFFF);
$l63 = ($l2) ? 4 : 12;
if ((!(($l63 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10682; }
$l65 = (namespace\__loadI64($l7 + 360));
$l74 = (namespace\__loadF64($l7 + 368));
F890::run(($l7 + 344) & 0xFFFFFFFF, ($l4 + (namespace\__mul32((($l63 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l63 = $l63 | 1;
if ((!(($l63 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10681; }
$l59 = (namespace\__loadI64($l7 + 352));
$l62 = (namespace\__loadI64($l7 + 344));
F890::run(($l7 + 328) & 0xFFFFFFFF, ($l4 + (namespace\__mul32((($l63 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l63 = (namespace\__loadI64($l7 + 328));
$l78 = (namespace\__loadF64($l7 + 336));
namespace\f325($l4, $l11, $l16);
namespace\__storeF64($l7 + 10096, (($l62 === 0)) ? (0.0) : ((\unpack('e', \pack('q', $l59))[1]) * (0.75)));
namespace\__storeF64($l7 + 10088, (($l65 === 0)) ? (1.0) : $l74);
namespace\__storeF64($l7 + 10080, (($l72 === 0)) ? (0.0) : $l21);
namespace\__storeF64($l7 + 10072, (($l71 === 0)) ? (0.0) : $l19);
namespace\__storeF64($l7 + 10064, (($l70 === 0)) ? (1.0) : $l20);
namespace\__storeI328($l7 + 10056, 6);
namespace\__storeF64($l7 + 10104, (($l63 === 0)) ? (0.0) : ($l78 * (0.75)));
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10056) & 0xFFFFFFFF);
continue 1;
B10691:
if ((($l11 === 0))) { goto B10680; }
F886::run(($l7 + 488) & 0xFFFFFFFF, $l4);
$l70 = (namespace\__loadI64($l7 + 496));
$l63 = (namespace\__loadI64($l7 + 488));
namespace\f325($l4, $l11, $l16);
if ((($l63 !== 1))) { continue 1; }
if (((($l12 & 1) === 0))) { goto B10906; }
namespace\__storeI64($l7 + 9672, $l70);
namespace\__storeI328($l7 + 9664, (($l2 === 18)) ? 8 : 9);
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9664) & 0xFFFFFFFF);
$l12 = 1;
continue 1;
B10906:
$l20 = (F219::run((\unpack('e', \pack('q', $l70))[1]) * (0.017453292519943295)));
namespace\__storeI328($l7 + 9608, 1);
$l4 = (int)(($l2 === 18));
namespace\__storeF64($l7 + 9624, ($l4) ? $l20 : (1.0));
namespace\__storeF64($l7 + 9616, ($l4) ? (1.0) : $l20);
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9608) & 0xFFFFFFFF);
$l12 = 0;
continue 1;
B10690:
if ((($l11 === 0))) { goto B10680; }
F892::run(($l7 + 10360) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 10360)) === 0))) { goto B10674; }
namespace\f325($l4, $l11, $l16);
goto B10673;
B10689:
if ((($l11 === 0))) { goto B10680; }
F890::run(($l7 + 440) & 0xFFFFFFFF, $l4);
$l63 = (namespace\__loadI64($l7 + 440));
namespace\f325($l4, $l11, $l16);
if ((($l63 === 0))) { continue 1; }
namespace\__storeI64($l7 + 9960, 4607182418800017408);
namespace\__storeI64($l7 + 9952, 4607182418800017408);
namespace\__storeI328($l7 + 9944, 1);
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9944) & 0xFFFFFFFF);
continue 1;
B10688:
if ((!((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10669; }
F890::run(($l7 + 472) & 0xFFFFFFFF, $l4);
$l20 = (namespace\__loadF64($l7 + 480));
$l63 = (namespace\__loadI64($l7 + 472));
F890::run(($l7 + 456) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l19 = (namespace\__loadF64($l7 + 464));
$l70 = (namespace\__loadI64($l7 + 456));
namespace\f325($l4, $l11, $l16);
namespace\__storeF64($l7 + 9896, (($l63 === 0)) ? (1.0) : $l20);
namespace\__storeI328($l7 + 9888, 1);
namespace\__storeF64($l7 + 9904, (($l70 === 0)) ? (1.0) : $l19);
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9888) & 0xFFFFFFFF);
continue 1;
B10687:
if ((($l11 === 0))) { goto B10680; }
F892::run(($l7 + 10360) & 0xFFFFFFFF, $l4, $l6);
namespace\f325($l4, $l11, $l16);
if ((((namespace\__loadI328U($l7 + 10360)) !== 1))) { goto B10675; }
if ((((namespace\__loadI328U($l7 + 10384)) !== 1))) { goto B10974; }
$l20 = (namespace\__loadF64($l7 + 10368));
if ((($l20 > (0.0)))) { goto B10676; }
B10974:
namespace\__storeI64($l14, 0);
namespace\__storeI64($l14 + 8, 0);
namespace\__storeI64($l14 + 16, 0);
namespace\__storeI64($l14 + 24, 0);
namespace\__storeI328($l7 + 9776, 0);
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9776) & 0xFFFFFFFF);
$l12 = 1;
continue 1;
B10686:
if ((!((3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10669; }
F890::run(($l7 + 552) & 0xFFFFFFFF, $l4);
$l74 = (namespace\__loadF64($l7 + 560));
$l70 = (namespace\__loadI64($l7 + 552));
F890::run(($l7 + 536) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l20 = (namespace\__loadF64($l7 + 544));
$l71 = (namespace\__loadI64($l7 + 536));
F890::run(($l7 + 520) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$l78 = (namespace\__loadF64($l7 + 528));
$l72 = (namespace\__loadI64($l7 + 520));
F886::run(($l7 + 504) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$l19 = (namespace\__loadF64($l7 + 512));
$l63 = (namespace\__loadI64($l7 + 504));
namespace\f325($l4, $l11, $l16);
if ((($l63 !== 1))) { continue 1; }
$l21 = (($l71 === 0)) ? (0.0) : $l20;
$l20 = (($l72 === 0)) ? (0.0) : $l78;
$l74 = (($l70 === 0)) ? (0.0) : $l74;
$l4 = (int)(($l74 != (0.0)));
if (($l4)) { goto B11019; }
if ((($l21 != (0.0)))) { goto B11019; }
if ((($l20 != (0.0)))) { goto B10677; }
B11019:
$l78 = (($l74 * $l74) + ($l21 * $l21)) + ($l20 * $l20);
if ((($l20 != (0.0)))) { goto B10678; }
if ((($l78 > (0.0)))) { goto B10679; }
goto B10678;
B10685:
namespace\f325($l4, 1, $l16);
$l20 = 0.0;
$l19 = 0.0;
goto B10670;
B10684:
namespace\f325($l4, $l11, $l16);
$l4 = (int)(($l2 === 4));
$l19 = ($l4) ? (1.0) : $l20;
$l20 = ($l4) ? $l20 : (1.0);
goto B10671;
B10683:
namespace\f325($l4, 1, $l16);
goto B10672;
B10682:
namespace\f48(9434904, 438);
namespace\__trap();
B10681:
namespace\f48(9434904, 447);
namespace\__trap();
B10680:
namespace\f325($l4, 0, $l16);
continue 1;
B10679:
if ((($l12 | ($l4 & ((int)(($l21 != (0.0)))))) & 1)) { goto B10678; }
$l20 = (F219::run($l19 * (0.017453292519943295)));
namespace\__storeI328($l7 + 9496, 1);
$l4 = (int)(($l74 == (0.0)));
namespace\__storeF64($l7 + 9512, ($l4) ? (1.0) : $l20);
namespace\__storeF64($l7 + 9504, ($l4) ? $l20 : (1.0));
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9496) & 0xFFFFFFFF);
$l12 = 0;
continue 1;
B10678:
if ((($l78 != (0.0)))) { goto B11071; }
namespace\__storeI64($l3, 0);
namespace\__storeI64($l3 + 8, 0);
namespace\__storeI64($l3 + 16, 0);
namespace\__storeI64($l3 + 24, 0);
namespace\__storeI328($l7 + 9440, 0);
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9440) & 0xFFFFFFFF);
continue 1;
B11071:
$l19 = $l19 * (0.008726646259971648);
$l79 = (F220::run($l19));
$l80 = (F219::run($l19));
$l81 = (F220::run($l19));
$l82 = (F220::run($l19));
namespace\__storeI64($l17, 0);
namespace\__storeI64($l17 + 8, 0);
namespace\__storeI328($l7 + 9384, 6);
$l19 = sqrt($l78);
$l74 = namespace\__fdiv($l74, $l19);
$l20 = namespace\__fdiv($l20, $l19);
$l83 = $l20 * $l20;
$l78 = ($l74 * $l74) + $l83;
$t3009 = $l78 + $l78;
$l78 = $l81 * $l82;
namespace\__storeF64($l7 + 9416, (1.0) - ($t3009 * $l78));
$l19 = namespace\__fdiv($l21, $l19);
$l21 = ($l19 * $l19) + $l83;
namespace\__storeF64($l7 + 9392, (1.0) - (($l21 + $l21) * $l78));
$l19 = ($l74 * $l19) * $l78;
$l20 = $l20 * ($l79 * $l80);
$l21 = $l19 - $l20;
namespace\__storeF64($l7 + 9408, $l21 + $l21);
$l20 = $l20 + $l19;
namespace\__storeF64($l7 + 9400, $l20 + $l20);
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9384) & 0xFFFFFFFF);
continue 1;
B10677:
namespace\__storeI328($l7 + 9552, 2);
namespace\__storeF64($l7 + 9560, (($l20 < (0.0))) ? (-$l19) : $l19);
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9552) & 0xFFFFFFFF);
continue 1;
B10676:
namespace\__storeF64($l7 + 9840, $l20);
namespace\__storeI328($l7 + 9832, 7);
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF);
$l12 = 1;
continue 1;
B10675:
namespace\__storeI64($l1, 0);
namespace\__storeI64($l1 + 8, 0);
namespace\__storeI64($l1 + 16, 0);
namespace\__storeI64($l1 + 24, 0);
namespace\__storeI328($l7 + 9720, 0);
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9720) & 0xFFFFFFFF);
$l12 = 1;
continue 1;
B10674:
F890::run(($l7 + 424) & 0xFFFFFFFF, $l4);
$l63 = (namespace\__loadI64($l7 + 424));
namespace\f325($l4, $l11, $l16);
if ((($l63 === 0))) { continue 1; }
B10673:
namespace\__storeI64($l10, 0);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI64($l10 + 16, 0);
namespace\__storeI64($l10 + 24, 0);
namespace\__storeI328($l7 + 10000, 0);
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF);
continue 1;
B10672:
namespace\__storeI64($l7 + 10120, $l63);
namespace\__storeI328($l7 + 10112, 4);
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
continue 1;
B10671:
namespace\__storeF64($l7 + 9240, $l19);
namespace\__storeF64($l7 + 9232, $l20);
namespace\__storeI328($l7 + 9224, 1);
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
continue 1;
B10670:
namespace\__storeF64($l7 + 5288, $l19);
namespace\__storeF64($l7 + 5280, $l21);
namespace\__storeF64($l7 + 5272, $l20);
namespace\__storeF64($l7 + 5264, $l74);
namespace\__storeI328($l7 + 5256, 0);
F893::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF);
continue 1;
B10669:
namespace\f325($l4, $l11, $l16);
continue 1;
}
B995:
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B994; }
$l4 = ($l0 + 1784) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1800)) === 0))) { goto B11176; }
namespace\f85((namespace\__loadI6432U($l4)));
B11176:
namespace\__zero24($l4);
goto B694;
B994:
$l9 = 0;
$t3017 = namespace\__loadI32($l0 + 3028);
F1103::run(($l7 + 4744) & 0xFFFFFFFF, $l3, $t3017, $l6, 0);
if (((((int)(((namespace\__loadI64($l7 + 4752)) === 0))) === 0))) { goto B11191; }
if ((((namespace\__loadI64($l7 + 4760)) === 0))) { goto B99; }
namespace\f85((namespace\__loadI6432U($l7 + 4744)));
goto B99;
B11191:
$l4 = ($l0 + 1784) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1800)) === 0))) { goto B11203; }
namespace\f85((namespace\__loadI6432U($l4)));
B11203:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4760)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 4752)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 4744)));
goto B694;
B993:
F1113::run($l0, $l12, $l3, $l6);
goto B694;
B992:
namespace\__storeF64($l0 + 784, $l20);
goto B694;
B991:
namespace\__storeF64($l0 + 776, $l20);
goto B694;
B990:
namespace\__storeF64($l0 + 768, $l20);
goto B694;
B989:
namespace\__storeF64($l0 + 760, $l20);
goto B694;
B988:
namespace\f325($l4, $l11, $l8);
goto B104;
B987:
namespace\__storeI64($l0 + 1368, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l0 + 1360, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l0 + 1352, (namespace\__loadI64($l10)));
namespace\__storeI64($l0 + 1376, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1384, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1392, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l0 + 1400, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1408, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1416, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1440, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l0 + 1432, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l0 + 1424, (namespace\__loadI64($l9)));
goto B694;
B986:
namespace\__storeI64($l0 + 1608, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l0 + 1600, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l0 + 1592, (namespace\__loadI64($l10)));
namespace\__storeI64($l0 + 1616, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1624, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1632, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l0 + 1640, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1648, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1656, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1680, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l0 + 1672, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l0 + 1664, (namespace\__loadI64($l9)));
goto B694;
B985:
if (((((namespace\f888($l4, 1245032)) & 1) === 0))) { goto B984; }
$l8 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if (((($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B983; }
namespace\f67(($l7 + 176) & 0xFFFFFFFF, $l4, 10, $l8);
$l8 = (namespace\__loadI64($l7 + 192));
namespace\__storeI64($l7 + 3328, $l8);
namespace\__storeI64($l7 + 3320, (namespace\__loadI64($l7 + 184)));
namespace\__storeI64($l7 + 3312, (namespace\__loadI64($l7 + 176)));
F1028::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 3312) & 0xFFFFFFFF, 44);
if ((($l8 < 1))) { goto B11303; }
namespace\f64(($l7 + 3312) & 0xFFFFFFFF);
B11303:
$l8 = (namespace\__loadI64($l7 + 5272));
$l4 = (namespace\__loadI32($l7 + 5256));
$l11 = (namespace\__loadI64($l7 + 5264));
if ((($l11 !== 2))) { goto B982; }
$l11 = (namespace\__loadI64($l4 + 16));
$t3065 = namespace\__loadI64($l4 + 8);
$l2 = (int)(($l11 < -6917529027641081856));
if ((((($l2) ? (((($l11 >> 56) & 255)) & 31) : $t3065) !== 4))) { goto B981; }
$t3067 = namespace\__loadI32($l4);
if ((((namespace\__loadI32((($l2) ? $l4 : $t3067))) !== 1869903201))) { goto B981; }
$l11 = (namespace\__loadI64((($l4 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l7 + 4976, $l11);
namespace\__storeI64($l7 + 4968, (namespace\__loadI64((($l4 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l7 + 4960, (namespace\__loadI64((($l4 + 24) & 0xFFFFFFFF))));
if ((($l11 > 0))) { goto B11334; }
if ((($l11 !== -5764607523034234880))) { goto B11333; }
B11334:
namespace\f73(($l7 + 4960) & 0xFFFFFFFF);
B11333:
namespace\f325($l4, 2, $l8);
namespace\__storeI64($l7 + 3296, 0);
namespace\__storeI64($l7 + 3304, 0);
namespace\__storeF64($l7 + 5032, (namespace\__loadF64($l6 + 72)));
namespace\__storeF64($l7 + 5024, (namespace\__loadF64($l6 + 64)));
namespace\__storeF64($l7 + 5016, (namespace\__loadF64($l6 + 40)));
$l20 = (namespace\__loadF64($l6 + 24));
namespace\__storeF64($l7 + 5008, $l20);
namespace\__storeF64($l7 + 5000, (namespace\__loadF64($l6 + 16)));
namespace\__storeF64($l7 + 4992, (namespace\__loadF64($l6 + 8)));
namespace\__storeF64($l7 + 4984, (namespace\__loadF64($l6)));
F1114::run(($l7 + 160) & 0xFFFFFFFF, ($l7 + 4960) & 0xFFFFFFFF, ($l7 + 3296) & 0xFFFFFFFF, $l20);
if ((((namespace\__loadI64($l7 + 160)) === 0))) { goto B11361; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 3048) & 0xFFFFFFFF, ($l7 + 4960) & 0xFFFFFFFF, 80);
$l9 = 1;
if ((((namespace\__loadI328U($l0 + 336)) !== 1))) { goto B11367; }
F919::run(($l0 + 336) & 0xFFFFFFFF);
B11367:
namespace\__storeI328($l0 + 336, 1);
namespace\__copy($__bloodpdfEngineM, ($l0 + 337) & 0xFFFFFFFF, ($l7 + 3041) & 0xFFFFFFFF, 87);
namespace\__storeI328($l0 + 1488, 0);
namespace\__storeI64($l0 + 1480, 0);
namespace\__storeI64($l0 + 1472, 0);
goto B99;
B11361:
namespace\f64(($l7 + 4960) & 0xFFFFFFFF);
goto B978;
B984:
$l9 = 0;
F1058::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6, 0);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B99; }
$l8 = (namespace\__loadI64($l7 + 5280));
namespace\__storeI64($l7 + 4952, $l8);
$l11 = (namespace\__loadI64($l7 + 5272));
namespace\__storeI64($l7 + 4944, $l11);
$l15 = (namespace\__loadI64($l7 + 5264));
namespace\__storeI64($l7 + 4936, $l15);
namespace\__storeI64($l0 + 1488, $l8);
namespace\__storeI64($l0 + 1480, $l11);
namespace\__storeI64($l0 + 1472, $l15);
$l4 = ($l0 + 336) & 0xFFFFFFFF;
$l9 = 1;
if ((((namespace\__loadI328U($l0 + 336)) === 1))) { goto B980; }
goto B979;
B983:
namespace\f45(247901176, 931);
namespace\__trap();
B982:
namespace\f325($l4, $l11, $l8);
goto B978;
B981:
namespace\f325($l4, 2, $l8);
goto B978;
B980:
F919::run($l4);
B979:
namespace\__storeI328($l4, 0);
goto B99;
B978:
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B11421; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B11421:
namespace\__storeI64($l0 + 1296, 0);
namespace\__storeI64($l0 + 1288, 11);
$l9 = 0;
namespace\__storeI32($l0 + 1284, 0);
namespace\__storeI32($l0 + 1280, 1090291);
goto B99;
B977:
namespace\__storeI64($l0 + 2040, (namespace\__loadI64($l7 + 5056)));
namespace\__storeI64($l0 + 2032, (namespace\__loadI64($l7 + 5048)));
namespace\__storeI64($l0 + 2024, (namespace\__loadI64($l7 + 5040)));
goto B694;
B976:
namespace\__storeI64($l0 + 1584, (namespace\__loadI64($l7 + 5056)));
namespace\__storeI64($l0 + 1576, (namespace\__loadI64($l7 + 5048)));
namespace\__storeI64($l0 + 1568, (namespace\__loadI64($l7 + 5040)));
goto B694;
B975:
namespace\__storeI64($l0 + 1560, (namespace\__loadI64($l7 + 5056)));
namespace\__storeI64($l0 + 1552, (namespace\__loadI64($l7 + 5048)));
namespace\__storeI64($l0 + 1544, (namespace\__loadI64($l7 + 5040)));
goto B694;
B974:
namespace\__storeI64($l0 + 1536, (namespace\__loadI64($l7 + 5056)));
namespace\__storeI64($l0 + 1528, (namespace\__loadI64($l7 + 5048)));
namespace\__storeI64($l0 + 1520, (namespace\__loadI64($l7 + 5040)));
goto B694;
B973:
namespace\__storeI64($l0 + 1512, (namespace\__loadI64($l7 + 5056)));
namespace\__storeI64($l0 + 1504, (namespace\__loadI64($l7 + 5048)));
namespace\__storeI64($l0 + 1496, (namespace\__loadI64($l7 + 5040)));
goto B694;
B972:
namespace\__storeI64($l0 + 1464, (namespace\__loadI64($l7 + 5056)));
namespace\__storeI64($l0 + 1456, (namespace\__loadI64($l7 + 5048)));
namespace\__storeI64($l0 + 1448, (namespace\__loadI64($l7 + 5040)));
goto B694;
B971:
namespace\__storeI64($l0 + 2280, (namespace\__loadI64($l7 + 5080)));
namespace\__storeI64($l0 + 2272, (namespace\__loadI64($l7 + 5072)));
namespace\__storeI64($l0 + 2264, (namespace\__loadI64($l7 + 5064)));
goto B694;
B970:
namespace\__storeI64($l0 + 1776, (namespace\__loadI64($l7 + 5080)));
namespace\__storeI64($l0 + 1768, (namespace\__loadI64($l7 + 5072)));
namespace\__storeI64($l0 + 1760, (namespace\__loadI64($l7 + 5064)));
goto B694;
B969:
namespace\__storeI64($l0 + 1752, (namespace\__loadI64($l7 + 5080)));
namespace\__storeI64($l0 + 1744, (namespace\__loadI64($l7 + 5072)));
namespace\__storeI64($l0 + 1736, (namespace\__loadI64($l7 + 5064)));
goto B694;
B968:
namespace\__storeI64($l0 + 1728, (namespace\__loadI64($l7 + 5080)));
namespace\__storeI64($l0 + 1720, (namespace\__loadI64($l7 + 5072)));
namespace\__storeI64($l0 + 1712, (namespace\__loadI64($l7 + 5064)));
goto B694;
B967:
namespace\__storeI64($l0 + 1704, (namespace\__loadI64($l7 + 5080)));
namespace\__storeI64($l0 + 1696, (namespace\__loadI64($l7 + 5072)));
namespace\__storeI64($l0 + 1688, (namespace\__loadI64($l7 + 5064)));
goto B694;
B966:
namespace\__storeI64($l0 + 1680, (namespace\__loadI64($l7 + 5080)));
namespace\__storeI64($l0 + 1672, (namespace\__loadI64($l7 + 5072)));
namespace\__storeI64($l0 + 1664, (namespace\__loadI64($l7 + 5064)));
goto B694;
B965:
namespace\__storeI64($l0 + 1656, (namespace\__loadI64($l7 + 5080)));
namespace\__storeI64($l0 + 1648, (namespace\__loadI64($l7 + 5072)));
namespace\__storeI64($l0 + 1640, (namespace\__loadI64($l7 + 5064)));
goto B694;
B964:
namespace\__storeI64($l0 + 1632, (namespace\__loadI64($l7 + 5080)));
namespace\__storeI64($l0 + 1624, (namespace\__loadI64($l7 + 5072)));
namespace\__storeI64($l0 + 1616, (namespace\__loadI64($l7 + 5064)));
goto B694;
B963:
namespace\__storeI64($l0 + 1608, (namespace\__loadI64($l7 + 5080)));
namespace\__storeI64($l0 + 1600, (namespace\__loadI64($l7 + 5072)));
namespace\__storeI64($l0 + 1592, (namespace\__loadI64($l7 + 5064)));
goto B694;
B962:
namespace\__storeI64($l0 + 1440, (namespace\__loadI64($l7 + 5080)));
namespace\__storeI64($l0 + 1432, (namespace\__loadI64($l7 + 5072)));
namespace\__storeI64($l0 + 1424, (namespace\__loadI64($l7 + 5064)));
goto B694;
B961:
namespace\__storeI64($l0 + 1416, (namespace\__loadI64($l7 + 5080)));
namespace\__storeI64($l0 + 1408, (namespace\__loadI64($l7 + 5072)));
namespace\__storeI64($l0 + 1400, (namespace\__loadI64($l7 + 5064)));
goto B694;
B960:
namespace\__storeI64($l0 + 1392, (namespace\__loadI64($l7 + 5080)));
namespace\__storeI64($l0 + 1384, (namespace\__loadI64($l7 + 5072)));
namespace\__storeI64($l0 + 1376, (namespace\__loadI64($l7 + 5064)));
goto B694;
B959:
namespace\__storeI64($l0 + 1368, (namespace\__loadI64($l7 + 5080)));
namespace\__storeI64($l0 + 1360, (namespace\__loadI64($l7 + 5072)));
namespace\__storeI64($l0 + 1352, (namespace\__loadI64($l7 + 5064)));
goto B694;
B958:
$l8 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if (((($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B11586; }
namespace\f67(($l7 + 120) & 0xFFFFFFFF, $l4, 0, $l8);
$l8 = (namespace\__loadI64($l7 + 136));
namespace\__storeI64($l7 + 3352, $l8);
namespace\__storeI64($l7 + 3344, (namespace\__loadI64($l7 + 128)));
namespace\__storeI64($l7 + 3336, (namespace\__loadI64($l7 + 120)));
F890::run(($l7 + 104) & 0xFFFFFFFF, ($l7 + 3336) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l7 + 112));
$l11 = (namespace\__loadI64($l7 + 104));
if ((($l8 < 1))) { goto B11603; }
namespace\f64(($l7 + 3336) & 0xFFFFFFFF);
B11603:
if ((($l11 !== 1))) { goto B99; }
namespace\__storeF64($l0 + 2792, (namespace\f353(namespace\__fdiv((\unpack('e', \pack('q', $l15))[1]), (100.0)), 0.0, 1.0)));
goto B694;
B11586:
namespace\f45(247901176, 789);
namespace\__trap();
B957:
if ((((namespace\__loadI32($l14)) !== 1869903201))) { goto B956; }
namespace\__storeI32($l0 + 2984, 2294967296);
goto B694;
B956:
$l8 = (F1033::run($l4));
if (((($l8 & 255) !== 1))) { goto B99; }
namespace\__storeI6432($l0 + 2984, (($l8 >> 32) & 4294967295));
goto B694;
B955:
namespace\__storeI328($l0 + 3040, $l4);
$t3165 = namespace\__loadI328U($l0 + 3039);
namespace\__storeI328($l0 + 3038, ($l4) ? $l4 : $t3165);
goto B694;
B954:
$l2 = (F1057::run($l4)) & 255;
if ((($l2 === 5))) { goto B11637; }
if ((($l8 !== 2))) { goto B11636; }
$l10 = (F1057::run(($l4 + 24) & 0xFFFFFFFF));
$t3170 = namespace\__loadI64($l7 + 5104);
namespace\f325($l4, 2, $t3170);
$l4 = $l10 & 255;
if ((($l4 !== 5))) { goto B11635; }
goto B99;
B11637:
$t3172 = namespace\__loadI64($l7 + 5104);
namespace\f325($l4, $l8, $t3172);
goto B99;
B11636:
$t3173 = namespace\__loadI64($l7 + 5104);
namespace\f325($l4, $l8, $t3173);
$l4 = $l2;
B11635:
namespace\__storeI328($l0 + 3040, $l4);
namespace\__storeI328($l0 + 3039, $l2);
namespace\__storeI328($l0 + 3038, ($l2) ? $l2 : $l4);
goto B694;
B953:
namespace\__storeI328($l0 + 3037, 0);
goto B694;
B952:
$l9 = 1;
namespace\__storeI328($l0 + 3037, 1);
goto B99;
B951:
if (((((namespace\f888($l4, 1245032)) & 1) === 0))) { goto B950; }
namespace\f65(($l7 + 80) & 0xFFFFFFFF, $l3);
$l15 = (namespace\__loadI64($l7 + 96));
namespace\__storeI64($l7 + 3400, $l15);
namespace\__storeI64($l7 + 3392, (namespace\__loadI64($l7 + 88)));
namespace\__storeI64($l7 + 3384, (namespace\__loadI64($l7 + 80)));
namespace\f65(($l7 + 56) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 72));
namespace\__storeI64($l7 + 3144, $l8);
$l11 = (namespace\__loadI64($l7 + 64));
namespace\__storeI64($l7 + 3136, $l11);
namespace\__storeI64($l7 + 3128, (namespace\__loadI64($l7 + 56)));
$l11 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11;
if ((($l8 < 1))) { goto B11694; }
namespace\f64(($l7 + 3128) & 0xFFFFFFFF);
B11694:
$l8 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if (((($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B949; }
namespace\f67(($l7 + 32) & 0xFFFFFFFF, ($l7 + 3384) & 0xFFFFFFFF, 8, $l8);
$l16 = (namespace\__loadI64($l7 + 48));
namespace\__storeI64($l7 + 3376, $l16);
namespace\__storeI64($l7 + 3368, (namespace\__loadI64($l7 + 40)));
namespace\__storeI64($l7 + 3360, (namespace\__loadI64($l7 + 32)));
if ((($l15 < 1))) { goto B11710; }
namespace\f64(($l7 + 3384) & 0xFFFFFFFF);
B11710:
namespace\f65(($l7 + 8) & 0xFFFFFFFF, ($l7 + 3360) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 24));
$l8 = (namespace\__loadI64($l7 + 16));
$l2 = (namespace\__loadI32($l7 + 12));
$l4 = (namespace\__loadI32($l7 + 8));
if ((($l16 < 1))) { goto B11724; }
namespace\f64(($l7 + 3360) & 0xFFFFFFFF);
B11724:
namespace\__storeI32($l7 + 5116, $l2);
namespace\__storeI32($l7 + 5112, $l4);
namespace\__storeI64($l7 + 5128, $l11);
namespace\__storeI64($l7 + 5120, $l8);
$l2 = (int)(($l11 < -6917529027641081856));
$l8 = ($l2) ? (((($l11 >> 56) & 255)) & 31) : $l8;
if ((($l8 === 0))) { goto B11734; }
$l4 = ($l2) ? (($l7 + 5112) & 0xFFFFFFFF) : $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B11733; }
$l2 = (namespace\__loadI328U($l4));
if ((((int)(($l2 < 33))) & (((namespace\__shru64(4294981120, $l2)) & 0xFFFFFFFF)))) { goto B11734; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
if (((($l2 & 254) !== 40))) { continue 1; }
break;
}
B11734:
if ((($l11 < 1))) { goto B99; }
namespace\f64(($l7 + 5112) & 0xFFFFFFFF);
goto B99;
B11733:
namespace\__storeI328($l0 + 3036, 0);
$l4 = ($l0 + 2576) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2592)) < 1))) { goto B11762; }
namespace\f64($l4);
B11762:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 5128)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 5120)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 5112)));
goto B694;
B950:
$l9 = 0;
$l4 = (namespace\f63(1220488, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
if ((((namespace\__loadI64($l0 + 2592)) < 1))) { goto B11781; }
namespace\f64(($l0 + 2576) & 0xFFFFFFFF);
B11781:
namespace\__storeI64($l0 + 2580, 0);
namespace\__storeI32($l0 + 2576, 1098060);
namespace\__storeI64($l0 + 2588, 0);
namespace\__storeI32($l0 + 2596, 0);
namespace\__storeI328($l0 + 3036, (($l4 < 4)) ? $l4 : 4);
goto B694;
B949:
namespace\f45(247901176, 543);
namespace\__trap();
B948:
if (((namespace\f21($l14, 1050301, 19)))) { goto B946; }
namespace\__storeI328($l0 + 3113, 0);
$l2 = 5;
goto B945;
B947:
if (((namespace\f21($l14, 1050288, 12)))) { goto B946; }
namespace\__storeI328($l0 + 3113, 0);
$l2 = 4;
goto B945;
B946:
$l9 = 0;
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
namespace\__storeI328($l0 + 3113, (int)(((($l4 + 4294967275) & 0xFFFFFFFF) < 2)));
$l2 = 3;
if ((($l4 > 21))) { goto B945; }
$l2 = (namespace\__loadI328U($l4 + 1220704));
B945:
namespace\__storeI328($l0 + 3035, $l2);
goto B694;
B866:
$l9 = (F1079::run($l0, $l4, $l3, 1, $l6));
goto B99;
B802:
if ((($l11 !== 4))) { goto B693; }
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B693; }
if ((((namespace\__loadI64($l0 + 1320)) < 1))) { goto B11833; }
namespace\f64(($l0 + 1304) & 0xFFFFFFFF);
B11833:
namespace\__storeI64($l0 + 1308, 0);
namespace\__storeI32($l0 + 1304, 1098060);
namespace\__storeI64($l0 + 1316, 0);
namespace\__storeI32($l0 + 1324, 0);
B694:
$l9 = 1;
goto B99;
B693:
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B11847; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B11847:
namespace\__storeI64($l0 + 1296, 0);
namespace\__storeI64($l0 + 1288, 11);
$l9 = 0;
namespace\__storeI32($l0 + 1284, 0);
namespace\__storeI32($l0 + 1280, 1058546);
goto B99;
B692:
namespace\f64(($l7 + 3824) & 0xFFFFFFFF);
goto B103;
B105:
F892::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B103; }
$l4 = (namespace\__loadI328U($l7 + 5280));
namespace\__storeI32($l7 + 5248, (namespace\__loadI32($l7 + 5281)));
namespace\__storeI32($l7 + 5251, (namespace\__loadI32($l7 + 5284)));
if (((((($l4 + 4294967295) & 0xFFFFFFFF) & 255) < 2))) { goto B102; }
B104:
$l9 = 0;
goto B99;
B103:
$l9 = 0;
goto B99;
B102:
$l20 = (namespace\__loadF64($l7 + 5272));
namespace\__storeF64($l0 + 2288, (namespace\__loadF64($l7 + 5264)));
namespace\__storeI328($l0 + 2304, $l4);
namespace\__storeI32($l0 + 2305, (namespace\__loadI32($l7 + 5248)));
namespace\__storeI32($l0 + 2308, (namespace\__loadI32($l7 + 5251)));
namespace\__storeF64($l0 + 2296, $l20);
goto B100;
B101:
$l9 = 0;
$l8 = (namespace\__loadI64($l4 + 16));
$t3234 = namespace\__loadI64($l4 + 8);
$l2 = (int)(($l8 < -6917529027641081856));
$l8 = namespace\__add64((($l2) ? (((($l8 >> 56) & 255)) & 31) : $t3234), -5);
if ((((2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B99; }
$t3236 = namespace\__loadI32($l4);
$l4 = ($l2) ? $l4 : $t3236;
$t3237 = ($l8 & 0xFFFFFFFF);
if ($t3237 === 0) { goto B11908; } elseif ($t3237 === 1) { goto B99; } elseif ($t3237 === 2) { goto B11907; } else { goto B11908; }
B11908:
$t3238 = namespace\__loadI6432U((($l4 + 1) & 0xFFFFFFFF));
$t3239 = namespace\__loadI6432U($l4);
$l8 = ($t3238 << (32 & 63)) | $t3239;
if ((($l8 === 7305798934770314355))) { goto B11906; }
if ((($l8 === 7308901756768840803))) { goto B11905; }
if ((($l8 === 8387236799033077365))) { goto B11906; }
goto B99;
B11907:
$t3243 = namespace\__loadI6432U((($l4 + 3) & 0xFFFFFFFF));
$t3244 = namespace\__loadI6432U($l4);
$l8 = ($t3243 << (32 & 63)) | $t3244;
if ((($l8 === 8388361560772865641))) { goto B11904; }
if ((($l8 !== 7809639177727340137))) { goto B99; }
B11906:
namespace\__storeI328($l0 + 3085, 0);
goto B100;
B11905:
$l9 = 1;
namespace\__storeI328($l0 + 3085, 1);
goto B99;
B11904:
namespace\__storeI328($l0 + 3085, (namespace\__loadI328U($l1 + 3085)));
B100:
$l9 = 1;
B99:
$__bloodpdfEngineG0 = ($l7 + 10816) & 0xFFFFFFFF;
return $l9;
}
}
