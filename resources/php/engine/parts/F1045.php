<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1045 {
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
if (((namespace\f21($l10, 1055886, 3)))) { goto B106; }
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
if ((((namespace\f21($l4, 1055985, 7)) === 0))) { goto B150; }
if (((namespace\f21($l4, 1051369, 7)))) { goto B99; }
$l4 = (namespace\__loadI328U($l0 + 3104));
$l2 = (namespace\__loadI328U($l0 + 3105));
$l9 = (namespace\__loadI328U($l0 + 3106));
namespace\__copy($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, $l1, 3128);
F136::run(($l7 + 5256) & 0xFFFFFFFF);
namespace\f860($l0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 5256) & 0xFFFFFFFF, 3128);
$l10 = ($l0 + 3104) & 0xFFFFFFFF;
$l12 = ($l0 + 3105) & 0xFFFFFFFF;
$l1 = ($l0 + 3106) & 0xFFFFFFFF;
goto B144;
B150:
$l9 = (namespace\__loadI328U($l0 + 3106));
$l2 = (namespace\__loadI328U($l0 + 3105));
$l4 = (namespace\__loadI328U($l0 + 3104));
F837::run(($l7 + 5256) & 0xFFFFFFFF);
namespace\f860($l0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 5256) & 0xFFFFFFFF, 3128);
$l1 = ($l0 + 3106) & 0xFFFFFFFF;
$l12 = ($l0 + 3105) & 0xFFFFFFFF;
$l10 = ($l0 + 3104) & 0xFFFFFFFF;
goto B144;
B145:
$t25 = namespace\__loadI32($l4);
if (((namespace\f21((($l8 < -6917529027641081856)) ? $l4 : $t25, 1052048, 5)))) { goto B99; }
$l9 = (namespace\__loadI328U($l0 + 3106));
$l2 = (namespace\__loadI328U($l0 + 3105));
$l4 = (namespace\__loadI328U($l0 + 3104));
F982::run(($l7 + 5256) & 0xFFFFFFFF, $l1);
namespace\f860($l0);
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
if (((namespace\f21($l10, 1056226, 28)))) { goto B106; }
goto B101;
B124:
if (((namespace\f21($l10, 1059121, 14)))) { goto B106; }
$l2 = 0;
goto B122;
B123:
if (((namespace\f21($l10, 1054439, 9)))) { goto B106; }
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
$t44 = (namespace\f63(1219280, $l4));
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
if (((namespace\f21($l10, 1054439, 9)))) { goto B114; }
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
$l2 = (int)(((namespace\f21($l4, 1059317, 7)) === 0));
goto B272;
B283:
if (((namespace\f21($l4, 1052048, 5)))) { goto B272; }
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
if ((((namespace\f21($l10, 1056234, 20)) === 0))) { goto B101; }
goto B106;
B107:
if (((namespace\f21($l10, 1052078, 21)))) { goto B106; }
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
if (((namespace\f21($l4, 1055985, 7)))) { goto B346; }
B348:
namespace\__storeI328($l0 + 2304, 0);
namespace\__storeI64($l0 + 2296, 0);
namespace\__storeI64($l0 + 2288, 0);
goto B100;
B347:
if ((((namespace\f21($l4, 1052048, 5)) === 0))) { goto B345; }
goto B105;
B346:
if (((namespace\f21($l4, 1051369, 7)))) { goto B105; }
B345:
namespace\__storeI64($l0 + 2304, (namespace\__loadI64($l1 + 2304)));
namespace\__storeI64($l0 + 2296, (namespace\__loadI64($l1 + 2296)));
namespace\__storeI64($l0 + 2288, (namespace\__loadI64($l1 + 2288)));
goto B100;
B106:
$l13 = (namespace\f343($l4, 1236072));
$l9 = $l13 & 1;
if ((($l9 === 0))) { goto B385; }
if (((((namespace\f343($l4, 1219904)) & 1) === 0))) { goto B391; }
if ((($l8 !== 6))) { goto B395; }
if (((namespace\f21($l10, 1051920, 6)))) { goto B395; }
if (((((namespace\f66($l4, 1219904)) & 1) === 0))) { goto B395; }
if (((namespace\f885($l4, 1244712)) & 1)) { goto B385; }
B395:
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B408; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B408:
namespace\__store24($l0 + 1280, 0, 11, 1089975);
goto B385;
B391:
if (((((namespace\f343($l4, 1235544)) & 1) === 0))) { goto B385; }
F889::run(($l7 + 5216) & 0xFFFFFFFF, $l3, $l6);
if (((namespace\__loadI328U($l7 + 5216)))) { goto B385; }
F886::run(($l7 + 5192) & 0xFFFFFFFF, $l3);
if (((namespace\__loadI328U($l7 + 5192)))) { goto B385; }
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B431; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B431:
namespace\__store24($l0 + 1280, 0, 7, 1089987);
B385:
$l12 = (F1046::run($l2));
if (($l9)) { goto B445; }
if ((((namespace\__loadI64($l0 + 1336)) !== 0))) { goto B445; }
if ((((namespace\__loadI64((($l1 + 1336) & 0xFFFFFFFF))) === 0))) { goto B444; }
B445:
$l9 = (namespace\__loadI32($l1 + 1328));
$l11 = (namespace\__loadI64($l1 + 1336));
$l14 = ($l0 + 1328) & 0xFFFFFFFF;
if (((((F1047::run(1218720, $l12)) & 1) === 0))) { goto B462; }
F925::run($l14, $l2);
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
$l9 = (($l11 === 0)) ? 1299072 : $l9;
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
F926::run(($l7 + 5256) & 0xFFFFFFFF);
$t134 = namespace\f74($l14, 80, 3197809227);
namespace\__copy($__bloodpdfEngineM, $t134, ($l7 + 5256) & 0xFFFFFFFF, 80);
B489:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l9 = ($l9 + 80) & 0xFFFFFFFF;
continue 1;
}
B473:
$t135 = namespace\__loadI32($l4);
if ((((namespace\f21((($l15 < -6917529027641081856)) ? $l4 : $t135, 1052048, 5)) === 0))) { goto B444; }
goto B460;
B462:
$l9 = 1054352;
$l11 = 10;
$l15 = 13;
$l17 = 1055314;
$t138 = ($l12 + 4294967150) & 0xFFFFFFFF;
if ($t138 === 0) { goto B531; } elseif ($t138 === 1) { goto B526; } elseif ($t138 === 2) { goto B530; } elseif ($t138 === 3) { goto B529; } elseif ($t138 === 4) { goto B525; } elseif ($t138 === 5) { goto B528; } elseif ($t138 === 6) { goto B527; } else { goto B532; }
B532:
if ((($l12 === 19))) { goto B524; }
if ((($l12 !== 24))) { goto B444; }
F930::run($l14, 1241320, $l3, $l6);
goto B444;
B531:
if (((($l5 & 1) === 0))) { goto B543; }
$l9 = 1051835;
$l11 = 12;
$l15 = 11;
$l17 = 1052005;
goto B526;
B543:
$l9 = 1052005;
$l11 = 11;
$l15 = 12;
$l17 = 1051835;
goto B526;
B530:
if (((($l5 & 1) === 0))) { goto B558; }
$l9 = 1051848;
$l11 = 13;
$l15 = 12;
$l17 = 1052017;
goto B526;
B558:
$l9 = 1052017;
$l11 = 12;
$l15 = 13;
$l17 = 1051848;
goto B526;
B529:
$l9 = 1054363;
$l11 = 11;
$l15 = 14;
$l17 = 1055328;
goto B526;
B528:
if (((($l5 & 1) === 0))) { goto B579; }
$l9 = 1051856;
$l11 = 5;
$l15 = 4;
$l17 = 1052025;
goto B526;
B579:
$l9 = 1052025;
$l11 = 4;
$l15 = 5;
$l17 = 1051856;
goto B526;
B527:
$l9 = 1054371;
$l11 = 3;
$l15 = 6;
$l17 = 1055336;
B526:
namespace\__store24($l7 + 9224, 0, $l11, $l9);
namespace\__store24($l7 + 10280, 0, $l15, $l17);
F925::run($l14, ($l7 + 9224) & 0xFFFFFFFF);
F925::run($l14, ($l7 + 10280) & 0xFFFFFFFF);
namespace\f931(($l7 + 8824) & 0xFFFFFFFF, $l3);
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
F929::run($l14, ($l7 + 9224) & 0xFFFFFFFF, $l9, $l6);
F929::run($l14, ($l7 + 10280) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 5272)) < 1))) { goto B614; }
namespace\f64(($l7 + 5256) & 0xFFFFFFFF);
B614:
namespace\f346($l9, $l11, $l15);
goto B444;
B525:
F930::run($l14, 1245360, $l3, $l6);
goto B444;
B524:
F930::run($l14, 1241416, $l3, $l6);
goto B444;
B461:
if ((((namespace\f21($l17, 1055985, 7)) === 0))) { goto B444; }
B460:
F929::run($l14, $l2, $l3, $l6);
B444:
$t167 = namespace\__loadI32($l4);
$l11 = (namespace\__loadI64($l4 + 16));
$l9 = (int)(($l11 < -6917529027641081856));
$l14 = ($l9) ? $l4 : $t167;
$t169 = namespace\__loadI64($l4 + 8);
$l11 = ($l9) ? (((($l11 >> 56) & 255)) & 31) : $t169;
if ((($l11 !== 7))) { goto B699; }
if ((((namespace\f21($l14, 1051369, 7)) === 0))) { goto B697; }
if (((namespace\f21($l14, 1055985, 7)))) { goto B695; }
if ((($l12 !== 85))) { goto B698; }
goto B695;
B699:
if ((($l11 !== 5))) { goto B695; }
if (((namespace\f21($l14, 1052048, 5)))) { goto B695; }
$l15 = (\is_int($v64 = $l8 + -9) ? $v64 : namespace\__add64($l8, -9));
if ((((12 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B719; }
$t180 = ($l15 & 0xFFFFFFFF);
if ($t180 === 0) { goto B727; } elseif ($t180 === 1) { goto B719; } elseif ($t180 === 2) { goto B724; } elseif ($t180 === 3) { goto B725; } elseif ($t180 === 4) { goto B719; } elseif ($t180 === 5) { goto B726; } elseif ($t180 === 6) { goto B723; } elseif ($t180 === 7) { goto B719; } elseif ($t180 === 8) { goto B719; } elseif ($t180 === 9) { goto B719; } elseif ($t180 === 10) { goto B719; } elseif ($t180 === 11) { goto B719; } elseif ($t180 === 12) { goto B728; } else { goto B727; }
B728:
if ((((namespace\f21($l10, 1052078, 21)) === 0))) { goto B697; }
goto B719;
B727:
if ((((namespace\f21($l10, 1054439, 9)) === 0))) { goto B697; }
goto B719;
B726:
if ((((namespace\f21($l10, 1059121, 14)) === 0))) { goto B697; }
goto B719;
B725:
if ((((namespace\f21($l10, 1059146, 12)) === 0))) { goto B697; }
goto B719;
B724:
if ((((namespace\f21($l10, 1050397, 11)) === 0))) { goto B697; }
goto B719;
B723:
if ((((namespace\f21($l10, 1058512, 15)) === 0))) { goto B697; }
B719:
$t193 = F1046::run($l2);
$l9 = (F1047::run(1225464, $t193));
if ((($l12 !== 85))) { goto B696; }
if (($l9 & 1)) { goto B696; }
if (((namespace\f21($l14, 1052048, 5)))) { goto B695; }
B698:
$l9 = 0;
goto B696;
B697:
$l9 = 1;
B696:
$l17 = (F1048::run($l2));
if (((($l17 >= 0x80000000 ? $l17 - 0x100000000 : $l17) < namespace\__s32(0)))) { goto B695; }
if (((($l9 & 1) === 0))) { goto B781; }
F1049::run($l0, $l1, $l17);
goto B694;
B781:
F837::run(($l7 + 5256) & 0xFFFFFFFF);
F1049::run($l0, ($l7 + 5256) & 0xFFFFFFFF, $l17);
namespace\f860(($l7 + 5256) & 0xFFFFFFFF);
goto B694;
B695:
$l9 = 1;
if (((((namespace\f66($l2, 1241440)) & 1) === 0))) { goto B793; }
$t204 = namespace\__loadI32($l0 + 3028);
if (((F1050::run(($l0 + 2696) & 0xFFFFFFFF, ($l0 + 2712) & 0xFFFFFFFF, ($l0 + 2728) & 0xFFFFFFFF, ($l0 + 2744) & 0xFFFFFFFF, $l2, $l3, $t204, $l6, $l5)) & 1)) { goto B99; }
B793:
if ((($l8 !== 11))) { goto B803; }
if (((namespace\f21($l10, 1058422, 11)))) { goto B803; }
if (((((namespace\f66($l3, 1241032)) & 1) === 0))) { goto B802; }
if (((namespace\f343($l3, 1219256)) & 1)) { goto B802; }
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
$l2 = (namespace\f343($l4, 1218944));
if ((((($l12 + 4294967283) & 0xFFFFFFFF) > 4294967291))) { goto B846; }
if (((($l2 & 1) === 0))) { goto B846; }
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B855; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B855:
namespace\__store24($l0 + 1280, 0, 8, 1089960);
B846:
if ((($l8 === 23))) { goto B868; }
if ((($l8 !== 15))) { goto B867; }
if (((namespace\f21($l10, 1054402, 15)))) { goto B867; }
goto B866;
B868:
if ((((namespace\f21($l10, 1054394, 23)) === 0))) { goto B866; }
B867:
if (((($l13 & ((int)(($l12 !== 150)))) === 0))) { goto B882; }
if (((((namespace\f343($l4, 1220120)) & 1) === 0))) { goto B882; }
F1051::run(($l7 + 5136) & 0xFFFFFFFF, $l4, 1220120);
if (((namespace\__loadI328U($l7 + 5136)))) { goto B889; }
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B893; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B893:
namespace\__store24($l0 + 1280, 0, 11, 1089938);
goto B882;
B889:
namespace\__storeI64($l7 + 5184, (namespace\__loadI64($l7 + 5160)));
namespace\__storeI64($l7 + 5176, (namespace\__loadI64($l7 + 5152)));
namespace\__storeI64($l7 + 5168, (namespace\__loadI64($l7 + 5144)));
namespace\__storeI328($l7 + 3411, 1);
namespace\__storeI32($l7 + 3412, (namespace\__loadI32($l0 + 3028)));
F1052::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 5168) & 0xFFFFFFFF, ($l7 + 3411) & 0xFFFFFFFF, 0, 1);
$l2 = (namespace\__loadI328U($l7 + 5256));
if ((($l2 !== 1))) { goto B915; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 8384) & 0xFFFFFFFF, ($l7 + 5264) & 0xFFFFFFFF, 40);
F1053::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
B915:
if ((((namespace\__loadI64($l7 + 5184)) < 1))) { goto B923; }
namespace\f64(($l7 + 5168) & 0xFFFFFFFF);
B923:
if ((($l2 === 1))) { goto B882; }
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B931; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B931:
namespace\__store24($l0 + 1280, 0, 11, 1089938);
B882:
$l9 = 0;
if (((($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) < namespace\__s32(0)))) { goto B99; }
$t255 = $l12;
if ($t255 === 0) { goto B1152; } elseif ($t255 === 1) { goto B1252; } elseif ($t255 === 2) { goto B1153; } elseif ($t255 === 3) { goto B1154; } elseif ($t255 === 4) { goto B1251; } elseif ($t255 === 5) { goto B1251; } elseif ($t255 === 6) { goto B1250; } elseif ($t255 === 7) { goto B1249; } elseif ($t255 === 8) { goto B1155; } elseif ($t255 === 9) { goto B1248; } elseif ($t255 === 10) { goto B1248; } elseif ($t255 === 11) { goto B1248; } elseif ($t255 === 12) { goto B1248; } elseif ($t255 === 13) { goto B1247; } elseif ($t255 === 14) { goto B1156; } elseif ($t255 === 15) { goto B1247; } elseif ($t255 === 16) { goto B1247; } elseif ($t255 === 17) { goto B1247; } elseif ($t255 === 18) { goto B1247; } elseif ($t255 === 19) { goto B1246; } elseif ($t255 === 20) { goto B1248; } elseif ($t255 === 21) { goto B1248; } elseif ($t255 === 22) { goto B1248; } elseif ($t255 === 23) { goto B1248; } elseif ($t255 === 24) { goto B1246; } elseif ($t255 === 25) { goto B1248; } elseif ($t255 === 26) { goto B1248; } elseif ($t255 === 27) { goto B1248; } elseif ($t255 === 28) { goto B1248; } elseif ($t255 === 29) { goto B1157; } elseif ($t255 === 30) { goto B1245; } elseif ($t255 === 31) { goto B1245; } elseif ($t255 === 32) { goto B1245; } elseif ($t255 === 33) { goto B1245; } elseif ($t255 === 34) { goto B1158; } elseif ($t255 === 35) { goto B1244; } elseif ($t255 === 36) { goto B993; } elseif ($t255 === 37) { goto B993; } elseif ($t255 === 38) { goto B993; } elseif ($t255 === 39) { goto B1244; } elseif ($t255 === 40) { goto B1159; } elseif ($t255 === 41) { goto B996; } elseif ($t255 === 42) { goto B1160; } elseif ($t255 === 43) { goto B997; } elseif ($t255 === 44) { goto B1161; } elseif ($t255 === 45) { goto B1162; } elseif ($t255 === 46) { goto B1163; } elseif ($t255 === 47) { goto B1164; } elseif ($t255 === 48) { goto B1165; } elseif ($t255 === 49) { goto B1166; } elseif ($t255 === 50) { goto B1000; } elseif ($t255 === 51) { goto B1000; } elseif ($t255 === 52) { goto B1167; } elseif ($t255 === 53) { goto B1010; } elseif ($t255 === 54) { goto B1168; } elseif ($t255 === 55) { goto B1012; } elseif ($t255 === 56) { goto B1169; } elseif ($t255 === 57) { goto B1170; } elseif ($t255 === 58) { goto B1171; } elseif ($t255 === 59) { goto B1015; } elseif ($t255 === 60) { goto B1172; } elseif ($t255 === 61) { goto B1173; } elseif ($t255 === 62) { goto B1174; } elseif ($t255 === 63) { goto B1175; } elseif ($t255 === 64) { goto B1176; } elseif ($t255 === 65) { goto B1021; } elseif ($t255 === 66) { goto B1021; } elseif ($t255 === 67) { goto B1177; } elseif ($t255 === 68) { goto B1178; } elseif ($t255 === 69) { goto B1179; } elseif ($t255 === 70) { goto B1180; } elseif ($t255 === 71) { goto B1030; } elseif ($t255 === 72) { goto B1030; } elseif ($t255 === 73) { goto B1181; } elseif ($t255 === 74) { goto B1182; } elseif ($t255 === 75) { goto B1184; } elseif ($t255 === 76) { goto B1185; } elseif ($t255 === 77) { goto B1186; } elseif ($t255 === 78) { goto B1187; } elseif ($t255 === 79) { goto B1188; } elseif ($t255 === 80) { goto B1189; } elseif ($t255 === 81) { goto B1190; } elseif ($t255 === 82) { goto B1045; } elseif ($t255 === 83) { goto B1045; } elseif ($t255 === 84) { goto B1247; } elseif ($t255 === 85) { goto B1191; } elseif ($t255 === 86) { goto B1192; } elseif ($t255 === 87) { goto B1046; } elseif ($t255 === 88) { goto B1046; } elseif ($t255 === 89) { goto B1047; } elseif ($t255 === 90) { goto B1047; } elseif ($t255 === 91) { goto B1047; } elseif ($t255 === 92) { goto B1047; } elseif ($t255 === 93) { goto B1048; } elseif ($t255 === 94) { goto B1048; } elseif ($t255 === 95) { goto B1049; } elseif ($t255 === 96) { goto B1049; } elseif ($t255 === 97) { goto B1193; } elseif ($t255 === 98) { goto B1194; } elseif ($t255 === 99) { goto B1195; } elseif ($t255 === 100) { goto B1196; } elseif ($t255 === 101) { goto B1197; } elseif ($t255 === 102) { goto B1198; } elseif ($t255 === 103) { goto B1199; } elseif ($t255 === 104) { goto B1050; } elseif ($t255 === 105) { goto B1050; } elseif ($t255 === 106) { goto B1200; } elseif ($t255 === 107) { goto B1051; } elseif ($t255 === 108) { goto B1051; } elseif ($t255 === 109) { goto B1052; } elseif ($t255 === 110) { goto B1052; } elseif ($t255 === 111) { goto B1201; } elseif ($t255 === 112) { goto B1202; } elseif ($t255 === 113) { goto B1065; } elseif ($t255 === 114) { goto B1066; } elseif ($t255 === 115) { goto B1067; } elseif ($t255 === 116) { goto B1068; } elseif ($t255 === 117) { goto B1203; } elseif ($t255 === 118) { goto B1069; } elseif ($t255 === 119) { goto B1204; } elseif ($t255 === 120) { goto B1205; } elseif ($t255 === 121) { goto B1206; } elseif ($t255 === 122) { goto B1207; } elseif ($t255 === 123) { goto B1074; } elseif ($t255 === 124) { goto B1248; } elseif ($t255 === 125) { goto B1075; } elseif ($t255 === 126) { goto B1065; } elseif ($t255 === 127) { goto B1066; } elseif ($t255 === 128) { goto B1067; } elseif ($t255 === 129) { goto B1068; } elseif ($t255 === 130) { goto B1076; } elseif ($t255 === 131) { goto B1208; } elseif ($t255 === 132) { goto B1077; } elseif ($t255 === 133) { goto B1077; } elseif ($t255 === 134) { goto B1209; } elseif ($t255 === 135) { goto B1210; } elseif ($t255 === 136) { goto B1211; } elseif ($t255 === 137) { goto B1085; } elseif ($t255 === 138) { goto B1085; } elseif ($t255 === 139) { goto B1085; } elseif ($t255 === 140) { goto B1085; } elseif ($t255 === 141) { goto B1085; } elseif ($t255 === 142) { goto B1085; } elseif ($t255 === 143) { goto B1086; } elseif ($t255 === 144) { goto B1086; } elseif ($t255 === 145) { goto B1212; } elseif ($t255 === 146) { goto B1087; } elseif ($t255 === 147) { goto B1087; } elseif ($t255 === 148) { goto B1087; } elseif ($t255 === 149) { goto B1087; } elseif ($t255 === 150) { goto B1246; } elseif ($t255 === 151) { goto B1087; } elseif ($t255 === 152) { goto B1087; } elseif ($t255 === 153) { goto B1213; } elseif ($t255 === 154) { goto B1214; } elseif ($t255 === 155) { goto B1215; } elseif ($t255 === 156) { goto B1216; } elseif ($t255 === 157) { goto B1217; } elseif ($t255 === 158) { goto B1218; } elseif ($t255 === 159) { goto B1219; } elseif ($t255 === 160) { goto B1220; } elseif ($t255 === 161) { goto B1221; } elseif ($t255 === 162) { goto B1077; } elseif ($t255 === 163) { goto B1104; } elseif ($t255 === 164) { goto B1222; } elseif ($t255 === 165) { goto B1223; } elseif ($t255 === 166) { goto B1224; } elseif ($t255 === 167) { goto B1225; } elseif ($t255 === 168) { goto B1112; } elseif ($t255 === 169) { goto B1112; } elseif ($t255 === 170) { goto B1226; } elseif ($t255 === 171) { goto B1115; } elseif ($t255 === 172) { goto B1116; } elseif ($t255 === 173) { goto B1227; } elseif ($t255 === 174) { goto B1228; } elseif ($t255 === 175) { goto B1229; } elseif ($t255 === 176) { goto B1230; } elseif ($t255 === 177) { goto B1231; } elseif ($t255 === 178) { goto B1232; } elseif ($t255 === 179) { goto B1233; } elseif ($t255 === 180) { goto B1121; } elseif ($t255 === 181) { goto B1234; } elseif ($t255 === 182) { goto B1235; } elseif ($t255 === 183) { goto B1236; } elseif ($t255 === 184) { goto B1129; } elseif ($t255 === 185) { goto B1237; } elseif ($t255 === 186) { goto B1238; } elseif ($t255 === 187) { goto B1239; } elseif ($t255 === 188) { goto B1139; } elseif ($t255 === 189) { goto B1139; } elseif ($t255 === 190) { goto B1140; } elseif ($t255 === 191) { goto B1240; } elseif ($t255 === 192) { goto B1241; } elseif ($t255 === 193) { goto B1144; } elseif ($t255 === 194) { goto B1144; } elseif ($t255 === 195) { goto B1145; } elseif ($t255 === 196) { goto B1146; } elseif ($t255 === 197) { goto B1146; } elseif ($t255 === 198) { goto B1146; } elseif ($t255 === 199) { goto B1147; } elseif ($t255 === 200) { goto B1147; } elseif ($t255 === 201) { goto B1242; } elseif ($t255 === 202) { goto B99; } elseif ($t255 === 203) { goto B1243; } else { goto B99; }
B1252:
if (((namespace\f66($l4, 1218920)) & 1)) { goto B951; }
goto B950;
B1251:
$l4 = (F1054::run($l4)) & 255;
if ((($l4 === 5))) { goto B99; }
if ((($l12 !== 4))) { goto B955; }
namespace\__storeI328($l0 + 3039, $l4);
$t261 = namespace\__loadI328U($l0 + 3040);
namespace\__storeI328($l0 + 3038, ($l4) ? $l4 : $t261);
goto B694;
B1250:
$l9 = 0;
$l4 = (namespace\f63(1219328, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
if ((($l4 < 3))) { goto B1277; }
$l4 = (namespace\__loadI328U($l1 + 3041));
B1277:
namespace\__storeI328($l0 + 3041, $l4);
goto B694;
B1249:
if ((($l11 === 4))) { goto B957; }
goto B956;
B1248:
F889::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B99; }
namespace\__storeI64($l7 + 5080, (namespace\__loadI64($l7 + 5280)));
namespace\__storeI64($l7 + 5072, (namespace\__loadI64($l7 + 5272)));
namespace\__storeI64($l7 + 5064, (namespace\__loadI64($l7 + 5264)));
$t272 = ($l12 + 4294967287) & 0xFFFFFFFF;
if ($t272 === 0) { goto B959; } elseif ($t272 === 1) { goto B960; } elseif ($t272 === 2) { goto B961; } elseif ($t272 === 3) { goto B962; } elseif ($t272 === 4) { goto B971; } elseif ($t272 === 5) { goto B971; } elseif ($t272 === 6) { goto B971; } elseif ($t272 === 7) { goto B971; } elseif ($t272 === 8) { goto B971; } elseif ($t272 === 9) { goto B971; } elseif ($t272 === 10) { goto B971; } elseif ($t272 === 11) { goto B963; } elseif ($t272 === 12) { goto B964; } elseif ($t272 === 13) { goto B965; } elseif ($t272 === 14) { goto B966; } elseif ($t272 === 15) { goto B971; } elseif ($t272 === 16) { goto B967; } elseif ($t272 === 17) { goto B968; } elseif ($t272 === 18) { goto B969; } elseif ($t272 === 19) { goto B970; } else { goto B971; }
B1247:
F1055::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6, (int)(($l12 === 84)));
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B99; }
namespace\__storeI64($l7 + 5056, (namespace\__loadI64($l7 + 5280)));
namespace\__storeI64($l7 + 5048, (namespace\__loadI64($l7 + 5272)));
namespace\__storeI64($l7 + 5040, (namespace\__loadI64($l7 + 5264)));
$t278 = ($l12 + 4294967283) & 0xFFFFFFFF;
if ($t278 === 0) { goto B972; } elseif ($t278 === 1) { goto B977; } elseif ($t278 === 2) { goto B973; } elseif ($t278 === 3) { goto B974; } elseif ($t278 === 4) { goto B975; } elseif ($t278 === 5) { goto B976; } else { goto B977; }
B1246:
F1056::run(($l7 + 4832) & 0xFFFFFFFF, $l3, $l6);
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
B1245:
namespace\f931(($l7 + 8384) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 8400));
$l4 = (namespace\__loadI32($l7 + 8384));
$l11 = (namespace\__loadI64($l7 + 8392));
if ((!namespace\__ltu64(-3, ((\is_int($v64 = $l11 + -3) ? $v64 : namespace\__add64($l11, -3)))))) { goto B988; }
F889::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B988; }
$l19 = (namespace\__loadF64($l7 + 5272));
$l20 = (namespace\__loadF64($l7 + 5264));
$t304 = ((namespace\__loadI328U($l7 + 5280)) + 4294967295) & 0xFFFFFFFF;
if ($t304 === 0) { goto B1374; } elseif ($t304 === 1) { goto B1373; } elseif ($t304 === 2) { goto B1372; } else { goto B988; }
B1374:
$l2 = 0;
if (((((int)(($l20 < (0.0)))) === 0))) { goto B1371; }
goto B988;
B1373:
$l20 = 0.0;
if ((($l19 < (0.0)))) { goto B988; }
B1372:
$l2 = (F1057::run($l19));
B1371:
$l10 = ($l12 + 4294967266) & 0xFFFFFFFF;
if ((($l11 !== 2))) { goto B1400; }
F889::run(($l7 + 5256) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
namespace\f346($l4, 2, $l8);
$l9 = 0;
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B99; }
$l21 = (namespace\__loadF64($l7 + 5272));
$l19 = (namespace\__loadF64($l7 + 5264));
$l4 = (namespace\__loadI328U($l7 + 5280));
$t314 = ($l4 + 4294967295) & 0xFFFFFFFF;
if ($t314 === 0) { goto B1399; } elseif ($t314 === 1) { goto B1398; } elseif ($t314 === 2) { goto B1397; } else { goto B99; }
B1400:
namespace\f346($l4, 1, $l8);
$t315 = $l10 & 255;
if ($t315 === 0) { goto B1395; } elseif ($t315 === 1) { goto B1394; } elseif ($t315 === 2) { goto B1393; } else { goto B1392; }
B1399:
if ((($l19 < (0.0)))) { goto B99; }
$l22 = (($l4 === 2)) ? (0.0) : (namespace\__f32($l19));
$l4 = 0;
goto B1396;
B1398:
if ((($l21 < (0.0)))) { goto B99; }
B1397:
$l22 = (($l4 === 2)) ? (0.0) : (namespace\__f32($l19));
$l4 = (F1057::run($l21));
B1396:
$t319 = $l10 & 255;
if ($t319 === 0) { goto B1438; } elseif ($t319 === 1) { goto B1437; } elseif ($t319 === 2) { goto B1436; } else { goto B1435; }
B1438:
namespace\__storeI3216($l0 + 816, $l4);
namespace\__storeI3216($l0 + 808, $l2);
namespace\__storeF32($l0 + 792, $l22);
goto B989;
B1437:
namespace\__storeI3216($l0 + 818, $l4);
namespace\__storeI3216($l0 + 810, $l2);
namespace\__storeF32($l0 + 796, $l22);
goto B990;
B1436:
namespace\__storeI3216($l0 + 820, $l4);
namespace\__storeI3216($l0 + 812, $l2);
namespace\__storeF32($l0 + 800, $l22);
goto B991;
B1435:
namespace\__storeI3216($l0 + 822, $l4);
namespace\__storeI3216($l0 + 814, $l2);
namespace\__storeF32($l0 + 804, $l22);
goto B992;
B1395:
namespace\__storeI3216($l0 + 816, 0);
namespace\__storeI3216($l0 + 808, $l2);
namespace\__storeI32($l0 + 792, 3212836864);
goto B989;
B1394:
namespace\__storeI3216($l0 + 818, 0);
namespace\__storeI3216($l0 + 810, $l2);
namespace\__storeI32($l0 + 796, 3212836864);
goto B990;
B1393:
namespace\__storeI3216($l0 + 820, 0);
namespace\__storeI3216($l0 + 812, $l2);
namespace\__storeI32($l0 + 800, 3212836864);
goto B991;
B1392:
namespace\__storeI3216($l0 + 822, 0);
namespace\__storeI3216($l0 + 814, $l2);
namespace\__storeI32($l0 + 804, 3212836864);
goto B992;
B1244:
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
if ((((namespace\__loadI328U($l0 + 600)) !== 1))) { goto B1505; }
F137::run($l28);
B1505:
namespace\__storeI328($l0 + 600, 0);
$l31 = ($l0 + 176) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0 + 176)) !== 1))) { goto B1513; }
F138::run($l31);
B1513:
namespace\__storeI328($l0 + 176, 0);
$l32 = ($l0 + 1016) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0 + 1016)) !== 1))) { goto B1521; }
F562::run($l32);
B1521:
namespace\__storeI328($l0 + 1016, 0);
$l33 = ($l0 + 2504) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2520)) < 1))) { goto B1529; }
namespace\f64($l33);
B1529:
$l4 = ($l4 << (16 & 31)) & 0xFFFFFFFF;
namespace\__storeI64($l0 + 2508, 0);
namespace\__storeI32($l0 + 2504, 1097744);
namespace\__storeI64($l0 + 2516, 0);
namespace\__storeI32($l0 + 2524, 0);
$l34 = (int)(($l12 !== 39));
if (($l34)) { goto B1540; }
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
B1540:
$l35 = ($l0 + 2528) & 0xFFFFFFFF;
$l36 = $l2 | $l4;
F1024::run(($l7 + 10000) & 0xFFFFFFFF, $l3, 44);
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
if ((($l59 === $l55))) { goto B1598; }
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
namespace\__storeI32($l7 + 5664, 1097744);
namespace\__storeI64($l45 + 15, 0);
namespace\__storeI64($l45 + 8, 0);
namespace\__storeI64($l45, 0);
$l60 = 1;
namespace\__storeI3216($l7 + 5691, 1);
$l4 = ($l56 + (namespace\__mul32((($l59 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l61 = 0;
$l12 = 0;
if (($l57)) { goto B1627; }
$l8 = namespace\__remu64($l59, $l37);
if ((($l8 !== 0))) { goto B1631; }
namespace\__copy($__bloodpdfEngineM, $l53, ($l7 + 10280) & 0xFFFFFFFF, 56);
namespace\__copy($__bloodpdfEngineM, $l52, ($l7 + 10224) & 0xFFFFFFFF, 48);
$l12 = $l36;
$l60 = $l30;
$l61 = $l29;
goto B1630;
B1631:
$l2 = ($l23 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l53, ($l2 + 4294967160) & 0xFFFFFFFF, 56);
namespace\__copy($__bloodpdfEngineM, $l52, ($l2 + 4294967216) & 0xFFFFFFFF, 48);
$l9 = ($l2 + 4294967288) & 0xFFFFFFFF;
$t342 = namespace\__loadI3216U($l9);
$t343 = namespace\__loadI328U((($l9 + 2) & 0xFFFFFFFF));
$l12 = $t342 | (($t343 << (16 & 31)) & 0xFFFFFFFF);
$l61 = (namespace\__loadI328U((($l2 + 4294967292) & 0xFFFFFFFF)));
$l60 = (namespace\__loadI328U((($l2 + 4294967291) & 0xFFFFFFFF)));
B1630:
namespace\__storeI3216($l7 + 5688, $l12);
namespace\__storeI328($l14, $l12 >> (16 & 31));
namespace\__storeI328($l7 + 5692, $l61);
namespace\__storeI328($l7 + 5691, $l60);
B1627:
$l62 = (\is_int($v64 = $l59 + 1) ? $v64 : namespace\__add64($l59, 1));
F1024::run(($l7 + 9944) & 0xFFFFFFFF, $l4, 47);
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
if ((($l63 === $l65))) { goto B1597; }
namespace\__storeI64($l5, 0);
namespace\__storeI64($l5 + 8, 0);
namespace\__storeI32($l5 + 16, 0);
namespace\__storeI32($l7 + 10112, 1097744);
namespace\f931(($l7 + 9888) & 0xFFFFFFFF, ($l66 + (namespace\__mul32((($l63 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l70 = (\is_int($v64 = $l63 + 1) ? $v64 : namespace\__add64($l63, 1));
$l71 = (namespace\__loadI64($l7 + 9904));
$l72 = (namespace\__loadI64($l7 + 9896));
$l8 = $l72;
$l18 = (namespace\__loadI32($l7 + 9888));
$l4 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B1702; }
F884::run(($l7 + 224) & 0xFFFFFFFF, $l4);
$l15 = (namespace\__loadI64($l7 + 240));
namespace\__storeI64($l7 + 10072, $l15);
namespace\__storeI64($l7 + 10064, (namespace\__loadI64($l7 + 232)));
namespace\__storeI64($l7 + 10056, (namespace\__loadI64($l7 + 224)));
if (((((namespace\f66(($l7 + 10056) & 0xFFFFFFFF, 1240240)) & 1) === 0))) { goto B1713; }
if ((($l15 < 1))) { goto B1717; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B1717:
F1058::run(($l7 + 200) & 0xFFFFFFFF, $l4, 0);
$l2 = (int)(($l11 < 1));
$l11 = (namespace\__loadI64($l7 + 216));
$l16 = (namespace\__loadI64($l7 + 208));
$l9 = (namespace\__loadI32($l7 + 204));
$l10 = (namespace\__loadI32($l7 + 200));
if (($l2)) { goto B1732; }
namespace\f64($l46);
B1732:
namespace\__storeI64($l7 + 5680, $l11);
namespace\__storeI64($l7 + 5672, $l16);
namespace\__storeI32($l7 + 5668, $l9);
namespace\__storeI32($l7 + 5664, $l10);
goto B1695;
B1713:
$l2 = (F1059::run(($l7 + 10056) & 0xFFFFFFFF)) & 255;
if ((($l2 === 4))) { goto B1743; }
if ((((namespace\__loadI64($l7 + 10072)) < 1))) { goto B1748; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B1748:
$l9 = $l1 & 255;
$l1 = 2;
$t369 = $l9;
if ($t369 === 0) { goto B1757; } elseif ($t369 === 1) { goto B1756; } else { goto B1695; }
B1757:
$l12 = ((F1060::run($l2, $l2)) & 0xFFFFFFFF);
namespace\__storeI328($l14, $l12 >> (16 & 31));
namespace\__storeI3216($l7 + 5688, $l12);
$l1 = 1;
$l3 = $l2;
goto B1695;
B1756:
$l12 = ((F1060::run($l3, $l2)) & 0xFFFFFFFF);
namespace\__storeI328($l14, $l12 >> (16 & 31));
namespace\__storeI3216($l7 + 5688, $l12);
goto B1695;
B1743:
$l15 = (F1061::run(($l7 + 10056) & 0xFFFFFFFF));
if (((($l15 & 255) === 1))) { goto B1696; }
if (((namespace\f66(($l7 + 10056) & 0xFFFFFFFF, 1236400)) & 1)) { goto B1780; }
if (((((namespace\f66(($l7 + 10056) & 0xFFFFFFFF, 1236448)) & 1) === 0))) { goto B1779; }
B1780:
if ((((namespace\__loadI64($l7 + 10072)) < 1))) { goto B1788; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B1788:
$t380 = namespace\__loadI32($l0 + 3028);
F1062::run(($l7 + 9224) & 0xFFFFFFFF, $l4, $t380, $l6);
if ((((namespace\__loadI328U($l7 + 9224)) === 0))) { goto B1695; }
namespace\__copy($__bloodpdfEngineM, $l13, $l42, 56);
if (((($l17 & 255) !== 1))) { goto B1800; }
F562::run($l48);
B1800:
$l17 = 1;
namespace\__storeI328($l7 + 5496, 1);
namespace\__copy($__bloodpdfEngineM, $l47, ($l7 + 8824) & 0xFFFFFFFF, 63);
goto B1695;
B1779:
$l2 = (namespace\__loadI32($l0 + 3028));
F1063::run(($l7 + 9064) & 0xFFFFFFFF, $l4, $l2, $l6);
if ((((namespace\__loadI328U($l7 + 9064)) === 0))) { goto B1813; }
if ((((namespace\__loadI64($l7 + 10072)) < 1))) { goto B1817; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B1817:
namespace\__copy($__bloodpdfEngineM, $l13, $l39, 152);
if (((($l68 & 255) === 1))) { goto B1698; }
goto B1697;
B1813:
F1064::run(($l7 + 8984) & 0xFFFFFFFF, $l4, $l2, $l6);
if ((((namespace\__loadI328U($l7 + 8984)) === 0))) { goto B1829; }
if ((((namespace\__loadI64($l7 + 10072)) < 1))) { goto B1833; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B1833:
namespace\__copy($__bloodpdfEngineM, $l13, $l38, 72);
if (((($l67 & 255) === 1))) { goto B1700; }
goto B1699;
B1829:
if (($l34)) { goto B1849; }
$l9 = (F1065::run(($l7 + 10056) & 0xFFFFFFFF)) & 255;
if ((($l9 === 3))) { goto B1852; }
if ((((namespace\__loadI64($l7 + 10072)) < 1))) { goto B1857; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B1857:
$l2 = $l69 & 255;
if (($l2)) { goto B1863; }
namespace\__storeI328($l7 + 5691, $l9);
$l60 = $l9;
B1863:
namespace\__storeI328($l7 + 5692, $l9);
$l69 = ($l2 + 1) & 0xFFFFFFFF;
if (((($l69 & 255) !== $l69))) { goto B1701; }
$l61 = $l9;
goto B1695;
B1852:
$t402 = namespace\__loadI328U($l0 + 3119);
$l15 = (F1066::run($l4, $l2, $t402));
if (((($l15 & 255) !== 1))) { goto B1877; }
$l2 = (((($l15 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10072)) < 1))) { goto B1884; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B1884:
namespace\__storeI32($l0 + 3024, $l2);
goto B1695;
B1877:
$l2 = 1;
$l15 = (namespace\__loadI64($l7 + 10072));
$t408 = namespace\__loadI64($l7 + 10064);
$l9 = (int)(($l15 < -6917529027641081856));
$l73 = namespace\__add64((($l9) ? (((($l15 >> 56) & 255)) & 31) : $t408), -4);
if ((((2 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B1845; }
$t410 = namespace\__loadI32($l7 + 10056);
$l9 = ($l9) ? (($l7 + 10056) & 0xFFFFFFFF) : $t410;
$t411 = ($l73 & 0xFFFFFFFF);
if ($t411 === 0) { goto B1848; } elseif ($t411 === 1) { goto B1846; } elseif ($t411 === 2) { goto B1847; } else { goto B1848; }
B1849:
if ((((namespace\__loadI64($l7 + 10072)) < 1))) { goto B1695; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
goto B1695;
B1848:
if ((((namespace\__loadI32($l9)) !== 1701736302))) { goto B1845; }
if ((($l15 < 1))) { goto B1695; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
goto B1695;
B1847:
if (((namespace\f21($l9, 1055844, 6)))) { goto B1845; }
if ((($l15 < 1))) { goto B1695; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
goto B1695;
B1846:
if ((((namespace\f21($l9, 1059694, 5)) === 0))) { goto B1844; }
$l2 = (int)(((namespace\f21($l9, 1056000, 5)) !== 0));
B1845:
if ((($l15 < 1))) { goto B1934; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B1934:
if ((($l2 === 0))) { goto B1695; }
$t425 = namespace\__loadI32($l4);
$l15 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$l2 = (int)(($l15 < -6917529027641081856));
$t427 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
F92::run(($l7 + 10112) & 0xFFFFFFFF, ($l2) ? $l4 : $t425, ($l2) ? (((($l15 >> 56) & 255)) & 31) : $t427, 3932425071);
namespace\f187(($l7 + 10112) & 0xFFFFFFFF, 1094304, 1, 3932425071);
goto B1695;
B1844:
if ((($l15 < 1))) { goto B1695; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
goto B1695;
B1702:
namespace\f346($l18, $l72, $l71);
$l8 = (namespace\__loadI64($l7 + 10128));
$t430 = namespace\__loadI64($l7 + 10120);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t430) === 0))) { goto B1957; }
if (((((int)(($l63 === 0))) === 0))) { goto B1956; }
F1067::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF, $l6, 0.0);
if ((((namespace\__loadI64($l7 + 10128)) < 1))) { goto B1966; }
namespace\f64(($l7 + 10112) & 0xFFFFFFFF);
B1966:
namespace\__storeI64($l43, (namespace\__loadI64($l44)));
namespace\__storeI64($l43 + 8, (namespace\__loadI64($l44 + 8)));
namespace\__storeI64($l43 + 16, (namespace\__loadI64($l44 + 16)));
namespace\__storeI64($l7 + 10184, (namespace\__loadI64($l7 + 8840)));
namespace\__storeI64($l7 + 10176, (namespace\__loadI64($l7 + 8832)));
namespace\__storeI64($l7 + 10168, (namespace\__loadI64($l7 + 8824)));
namespace\__copy($__bloodpdfEngineM, $l52, ($l7 + 10168) & 0xFFFFFFFF, 48);
$l63 = $l70;
continue 2;
B1957:
$l63 = $l70;
if ((($l8 < 1))) { continue 2; }
namespace\f64(($l7 + 10112) & 0xFFFFFFFF);
$l63 = $l70;
continue 2;
B1956:
F1068::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 10128)) < 1))) { goto B1996; }
namespace\f64(($l7 + 10112) & 0xFFFFFFFF);
B1996:
namespace\__copy($__bloodpdfEngineM, $l53, ($l7 + 8824) & 0xFFFFFFFF, 56);
$l63 = $l70;
continue 2;
B1701:
namespace\f45(1966212535, 318);
namespace\__trap();
B1700:
F137::run($l50);
B1699:
$l67 = 1;
namespace\__storeI328($l7 + 5416, 1);
namespace\__copy($__bloodpdfEngineM, $l49, ($l7 + 8824) & 0xFFFFFFFF, 79);
goto B1695;
B1698:
F138::run(($l7 + 5256) & 0xFFFFFFFF);
B1697:
$l68 = 1;
namespace\__storeI328($l7 + 5256, 1);
namespace\__copy($__bloodpdfEngineM, $l51, ($l7 + 8824) & 0xFFFFFFFF, 159);
goto B1695;
B1696:
$l12 = (($l15 & 0xFFFFFFFF)) >> (8 & 31);
if ((((namespace\__loadI64($l7 + 10072)) < 1))) { goto B2024; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B2024:
namespace\__storeI328($l14, $l12 >> (16 & 31));
namespace\__storeI3216($l7 + 5688, $l12);
$l1 = 2;
B1695:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
break;
}
B1598:
namespace\f346($l56, $l55, $l54);
F139::run($l23, $l24, $l25);
goto B694;
B1597:
namespace\f346($l66, $l65, $l64);
$l4 = ((((int)((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l16) !== 0))) | ((int)((($l67 & 255) !== 0)))) | ((int)((($l68 & 255) !== 0)))) | ((int)((($l17 & 255) !== 0)));
if ((($l59 === 0))) { goto B2049; }
if ((($l4 === 0))) { goto B2048; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 8384) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, 440);
namespace\__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 440);
$t448 = namespace\f74($l35, 440, 3932425071);
namespace\__copy($__bloodpdfEngineM, $t448, ($l7 + 8384) & 0xFFFFFFFF, 440);
$l59 = $l62;
continue 1;
B2049:
if (($l57 | $l4)) { goto B2047; }
F1069::run(($l7 + 5256) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 440);
$l59 = $l62;
continue 1;
B2048:
F1069::run(($l7 + 5256) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 440);
$l59 = $l62;
continue 1;
B2047:
$l8 = (namespace\__loadI64($l46));
namespace\__storeI64($l46, 0);
$l11 = (namespace\__loadI64($l46 + 8));
namespace\__storeI64($l46 + 8, 0);
$l15 = (namespace\__loadI64($l46 + 16));
namespace\__storeI64($l46 + 16, 0);
namespace\__storeI64($l7 + 9848, $l15);
namespace\__storeI64($l7 + 9840, $l11);
namespace\__storeI64($l7 + 9832, $l8);
if ((((namespace\__loadI64($l0 + 2520)) < 1))) { goto B2085; }
namespace\f64($l33);
B2085:
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l7 + 9848)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l7 + 9840)));
namespace\__storeI64($l33, (namespace\__loadI64($l7 + 9832)));
namespace\__copy($__bloodpdfEngineM, ($l7 + 8824) & 0xFFFFFFFF, $l50, 80);
namespace\__fill($__bloodpdfEngineM, $l50, 0, 80);
if ((((namespace\__loadI328U($l28)) !== 1))) { goto B2099; }
F137::run($l28);
B2099:
namespace\__copy($__bloodpdfEngineM, $l28, ($l7 + 8824) & 0xFFFFFFFF, 80);
namespace\__copy($__bloodpdfEngineM, ($l7 + 8824) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, 160);
namespace\__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 160);
if ((((namespace\__loadI328U($l31)) !== 1))) { goto B2108; }
F138::run($l31);
B2108:
namespace\__copy($__bloodpdfEngineM, $l31, ($l7 + 8824) & 0xFFFFFFFF, 160);
namespace\__copy($__bloodpdfEngineM, ($l7 + 8824) & 0xFFFFFFFF, $l48, 64);
namespace\__fill($__bloodpdfEngineM, $l48, 0, 64);
if ((((namespace\__loadI328U($l32)) !== 1))) { goto B2117; }
F562::run($l32);
B2117:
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
B1243:
if ((($l11 !== 4))) { goto B1151; }
if ((((namespace\__loadI32($l14)) === 1869903201))) { goto B1150; }
goto B99;
B1242:
$l8 = (\is_int($v64 = $l11 + -11) ? $v64 : namespace\__add64($l11, -11));
if ((((2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B99; }
$t468 = ($l8 & 0xFFFFFFFF);
if ($t468 === 0) { goto B1148; } elseif ($t468 === 1) { goto B99; } elseif ($t468 === 2) { goto B1149; } else { goto B1148; }
B1241:
if ((($l11 !== 6))) { goto B2147; }
if (((namespace\f21($l14, 1055962, 6)))) { goto B2147; }
$t472 = namespace\__loadI32($l0 + 2672);
$t473 = namespace\__loadI64($l0 + 2680);
$t474 = namespace\__loadI64($l0 + 2688);
F997::run($t472, $t473, $t474);
namespace\__zero24($l0 + 2672);
goto B100;
B2147:
namespace\__zero24($l7 + 8384);
F1024::run(($l7 + 9224) & 0xFFFFFFFF, $l3, 44);
$l9 = ($l7 + 5264) & 0xFFFFFFFF;
$l70 = (namespace\__loadI64($l7 + 9240));
$l71 = (namespace\__loadI64($l7 + 9232));
$l8 = $l71;
$l1 = (namespace\__loadI32($l7 + 9224));
$l4 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B2182; }
namespace\f931(($l7 + 10280) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 10296));
$l2 = (namespace\__loadI32($l7 + 10280));
$l15 = (namespace\__loadI64($l7 + 10288));
if (((((int)(($l15 === 0))) === 0))) { goto B2190; }
namespace\f346($l2, 0, $l11);
goto B2177;
B2190:
F1070::run(($l7 + 5256) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI328U($l7 + 5256)) === 0))) { goto B2203; }
$l16 = (namespace\__loadI64($l7 + 5280));
$t486 = namespace\__loadI64($l7 + 5272);
if (((((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t486) !== 4))) { goto B2207; }
if ((($l15 === 1))) { goto B2199; }
F884::run(($l7 + 2968) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$l10 = (namespace\__loadI32($l7 + 2968));
$l12 = (namespace\__loadI32($l7 + 2972));
$l63 = (namespace\__loadI64($l7 + 2976));
$l16 = (namespace\__loadI64($l7 + 2984));
namespace\f346($l2, $l15, $l11);
namespace\__storeI64($l7 + 8840, $l16);
namespace\__storeI64($l7 + 8832, $l63);
namespace\__storeI32($l7 + 8828, $l12);
namespace\__storeI32($l7 + 8824, $l10);
$l2 = (int)(($l16 < -6917529027641081856));
$l11 = namespace\__add64((($l2) ? (((($l16 >> 56) & 255)) & 31) : $l63), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B2200; }
$l2 = ($l2) ? (($l7 + 8824) & 0xFFFFFFFF) : $l10;
$t494 = ($l11 & 0xFFFFFFFF);
if ($t494 === 0) { goto B2201; } elseif ($t494 === 1) { goto B2202; } else { goto B2201; }
B2207:
if ((($l16 < 1))) { goto B2203; }
namespace\f64($l9);
B2203:
namespace\f346($l2, $l15, $l11);
goto B2177;
B2202:
if (((namespace\f21($l2, 1057231, 3)))) { goto B2200; }
$l10 = 0;
if ((($l16 < 1))) { goto B2178; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
goto B2178;
B2201:
if ((((namespace\__loadI3216U($l2)) === 28271))) { goto B2179; }
B2200:
$l11 = (F1029::run(($l7 + 8824) & 0xFFFFFFFF));
$l2 = (((($l11 >> 32) & 4294967295)) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 8840)) >= 1))) { goto B2181; }
goto B2180;
B2199:
namespace\f346($l2, 1, $l11);
$l10 = 1;
goto B2178;
B2182:
namespace\f346($l1, $l71, $l70);
$l4 = (namespace\__loadI32($l7 + 8384));
$l8 = (namespace\__loadI64($l7 + 8392));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B2278; }
$l11 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$t508 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l11 < -6917529027641081856));
if ((((($l2) ? (((($l11 >> 56) & 255)) & 31) : $t508) !== 4))) { goto B2276; }
$t510 = namespace\__loadI32($l4);
$l2 = ($l2) ? $l4 : $t510;
if ((((namespace\__loadI32($l2)) !== 1836412532))) { goto B2287; }
namespace\__storeI328($l0 + 3103, (int)(((namespace\__loadI32((($l4 + 24) & 0xFFFFFFFF))) !== 0)));
B2287:
if ((((namespace\__loadI32($l2)) !== 1667330662))) { goto B2277; }
if ((((namespace\__loadI32((($l4 + 24) & 0xFFFFFFFF))) === 0))) { goto B2277; }
namespace\__storeI328($l0 + 3103, 2);
goto B2276;
B2278:
$t518 = namespace\__loadI32($l0 + 2672);
$t519 = namespace\__loadI64($l0 + 2680);
$t520 = namespace\__loadI64($l0 + 2688);
F997::run($t518, $t519, $t520);
namespace\__storeI64($l0 + 2688, (namespace\__loadI64($l7 + 8400)));
namespace\__storeI64($l0 + 2680, (namespace\__loadI64($l7 + 8392)));
namespace\__storeI64($l0 + 2672, (namespace\__loadI64($l7 + 8384)));
goto B100;
B2277:
if ((((namespace\__loadI32($l2)) === 1634167148))) { goto B2317; }
if ((((namespace\__loadI32($l2)) !== 1885564275))) { goto B2276; }
namespace\__storeI328($l0 + 3101, (int)(((namespace\__loadI32((($l4 + 24) & 0xFFFFFFFF))) !== 0)));
goto B2276;
B2317:
namespace\__storeI328($l0 + 3102, (int)(((namespace\__loadI32((($l4 + 24) & 0xFFFFFFFF))) === 0)));
B2276:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
B2181:
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B2180:
$l10 = ((($l11 & 255) === 0)) ? 1 : $l2;
goto B2178;
B2179:
$l10 = 1;
if ((($l16 < 1))) { goto B2178; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B2178:
$l2 = (F68::run(($l7 + 8384) & 0xFFFFFFFF, 32, 2145620787));
namespace\__storeI32($l2 + 24, $l10);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l2, (namespace\__loadI64($l9)));
B2177:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B1240:
$l8 = (\is_int($v64 = $l11 + -3) ? $v64 : namespace\__add64($l11, -3));
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B99; }
$t536 = ($l8 & 0xFFFFFFFF);
if ($t536 === 0) { goto B1143; } elseif ($t536 === 1) { goto B1142; } else { goto B1143; }
B1239:
if ((($l11 === 6))) { goto B1135; }
if ((($l11 === 12))) { goto B1136; }
goto B1134;
B1238:
$t540 = (namespace\f63(1219784, $l4));
if ($t540 === 0) { goto B1131; } elseif ($t540 === 1) { goto B1132; } else { goto B99; }
B1237:
F1071::run(($l7 + 3592) & 0xFFFFFFFF, $l3);
$l15 = (namespace\__loadI64($l7 + 3608));
$l8 = (namespace\__loadI64($l7 + 3600));
$l4 = (namespace\__loadI32($l7 + 3592));
if ((((namespace\__loadI328U($l7 + 3616)) === 0))) { goto B1130; }
$l2 = (namespace\__loadI32($l7 + 3596));
$t547 = namespace\__loadI32($l0 + 2600);
$t548 = namespace\__loadI64($l0 + 2608);
$t549 = namespace\__loadI64($l0 + 2616);
F873::run($t547, $t548, $t549);
namespace\__storeI64($l0 + 2616, $l15);
namespace\__storeI64($l0 + 2608, $l8);
namespace\__storeI32($l0 + 2604, $l2);
namespace\__storeI32($l0 + 2600, $l4);
goto B100;
B1236:
$t551 = (namespace\f63(1219016, $l4));
if ($t551 === 0) { goto B1126; } elseif ($t551 === 1) { goto B1127; } elseif ($t551 === 2) { goto B1128; } else { goto B99; }
B1235:
$t553 = (namespace\f63(1219496, $l4));
if ($t553 === 0) { goto B1123; } elseif ($t553 === 1) { goto B1124; } elseif ($t553 === 2) { goto B1125; } else { goto B99; }
B1234:
namespace\f931(($l7 + 3624) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 3632));
if (((((int)(($l11 === 0))) === 0))) { goto B1122; }
$t556 = namespace\__loadI32($l7 + 3624);
$t557 = namespace\__loadI64($l7 + 3640);
namespace\f346($t556, 0, $t557);
goto B99;
B1233:
$l4 = (F1072::run($l4)) & 255;
if ((($l4 === 16))) { goto B99; }
namespace\__storeI328($l0 + 3044, $l4);
goto B100;
B1232:
$t560 = namespace\__loadI32($l0 + 3028);
F1073::run(($l7 + 3696) & 0xFFFFFFFF, $l3, $t560, $l6);
if ((((namespace\__loadI328U($l7 + 3696)) === 0))) { goto B99; }
$l4 = ($l0 + 1928) & 0xFFFFFFFF;
$l2 = ($l7 + 3704) & 0xFFFFFFFF;
if (((((int)(((namespace\__loadI64($l0 + 1944)) === 0))) === 0))) { goto B1120; }
goto B1119;
B1231:
namespace\f931(($l7 + 3728) & 0xFFFFFFFF, $l4);
$l1 = (namespace\__loadI32($l7 + 3728));
$l11 = (namespace\__loadI64($l7 + 3736));
if ((!namespace\__ltu64(((\is_int($v64 = $l11 + -3) ? $v64 : namespace\__add64($l11, -3))), -2))) { goto B1118; }
$t568 = namespace\__loadI64($l7 + 3744);
namespace\f346($l1, $l11, $t568);
goto B99;
B1230:
namespace\f65(($l7 + 2824) & 0xFFFFFFFF, $l3);
$l15 = (namespace\__loadI64($l7 + 2840));
namespace\__storeI64($l7 + 5272, $l15);
namespace\__storeI64($l7 + 5264, (namespace\__loadI64($l7 + 2832)));
namespace\__storeI64($l7 + 5256, (namespace\__loadI64($l7 + 2824)));
F884::run(($l7 + 2800) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2816));
$l11 = (namespace\__loadI64($l7 + 2808));
$l2 = (namespace\__loadI32($l7 + 2804));
$l4 = (namespace\__loadI32($l7 + 2800));
if ((($l15 < 1))) { goto B2464; }
namespace\f64(($l7 + 5256) & 0xFFFFFFFF);
B2464:
namespace\__storeI32($l7 + 8388, $l2);
namespace\__storeI32($l7 + 8384, $l4);
namespace\__storeI64($l7 + 8400, $l8);
namespace\__storeI64($l7 + 8392, $l11);
$l2 = (int)(($l8 < -6917529027641081856));
if ((((($l2) ? (((($l8 >> 56) & 255)) & 31) : $l11) !== 4))) { goto B2474; }
if ((((namespace\__loadI32((($l2) ? (($l7 + 8384) & 0xFFFFFFFF) : $l4))) !== 1701736302))) { goto B2474; }
$l4 = 0;
if ((($l8 >= 1))) { goto B2482; }
goto B2473;
B2482:
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
goto B2473;
B2474:
namespace\f931(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B2491; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B2491:
$l4 = (namespace\__loadI32($l7 + 8824));
$l8 = (namespace\__loadI64($l7 + 8832));
if ((namespace\__ltu64(((\is_int($v64 = $l8 + -4) ? $v64 : namespace\__add64($l8, -4))), -3))) { goto B1117; }
F1074::run(($l7 + 2784) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 2784)) !== 1))) { goto B1117; }
$l15 = (namespace\__loadI64($l7 + 2792));
$l11 = $l15;
if ((!((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2509; }
F1074::run(($l7 + 2768) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 2768)) !== 1))) { goto B1117; }
$l11 = (namespace\__loadI64($l7 + 2776));
if ((($l8 !== 3))) { goto B2509; }
F1074::run(($l7 + 2752) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2752));
$t594 = namespace\__loadI64($l7 + 8840);
namespace\f346($l4, 3, $t594);
$l4 = 1;
if ((($l8 !== 1))) { goto B99; }
goto B2473;
B2509:
$t596 = namespace\__loadI64($l7 + 8840);
namespace\f346($l4, $l8, $t596);
$l4 = 1;
B2473:
namespace\__storeI64($l0 + 976, $l11);
namespace\__storeI64($l0 + 968, $l15);
$l9 = 1;
namespace\__storeI328($l0 + 960, 1);
namespace\__storeI328($l0 + 952, $l4);
goto B99;
B1229:
namespace\__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 48);
namespace\f65(($l7 + 2728) & 0xFFFFFFFF, $l3);
$l15 = (namespace\__loadI64($l7 + 2744));
namespace\__storeI64($l7 + 8400, $l15);
namespace\__storeI64($l7 + 8392, (namespace\__loadI64($l7 + 2736)));
namespace\__storeI64($l7 + 8384, (namespace\__loadI64($l7 + 2728)));
F884::run(($l7 + 2704) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2720));
$l11 = (namespace\__loadI64($l7 + 2712));
$l2 = (namespace\__loadI32($l7 + 2708));
$l4 = (namespace\__loadI32($l7 + 2704));
if ((($l15 < 1))) { goto B2559; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B2559:
namespace\__storeI32($l7 + 8828, $l2);
namespace\__storeI32($l7 + 8824, $l4);
namespace\__storeI64($l7 + 8840, $l8);
namespace\__storeI64($l7 + 8832, $l11);
$l2 = (int)(($l8 < -6917529027641081856));
if ((((($l2) ? (((($l8 >> 56) & 255)) & 31) : $l11) !== 4))) { goto B2569; }
if ((((namespace\__loadI32((($l2) ? (($l7 + 8824) & 0xFFFFFFFF) : $l4))) !== 1701736302))) { goto B2569; }
$l4 = 0;
$l2 = 2;
if ((($l8 >= 1))) { goto B2578; }
goto B2568;
B2578:
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
goto B2568;
B2569:
namespace\f931(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 8840)) < 1))) { goto B2587; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B2587:
$l4 = (namespace\__loadI32($l7 + 9224));
$l11 = (namespace\__loadI64($l7 + 9232));
$l8 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if ((((3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2599; }
$t614 = ($l8 & 0xFFFFFFFF);
if ($t614 === 0) { goto B2606; } elseif ($t614 === 1) { goto B2605; } elseif ($t614 === 2) { goto B2599; } elseif ($t614 === 3) { goto B2598; } else { goto B2606; }
B2606:
F883::run(($l7 + 2608) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 2616));
$l11 = (namespace\__loadI64($l7 + 2608));
$t617 = namespace\__loadI64($l7 + 9240);
namespace\f346($l4, 1, $t617);
if ((($l11 !== 1))) { goto B103; }
$l4 = 1;
$l2 = 2;
goto B2568;
B2605:
$l2 = ($l7 + 5280) & 0xFFFFFFFF;
if (((((namespace\f386(1235496, $l4)) & 1) === 0))) { goto B2626; }
$l8 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 5272, $l8);
namespace\__storeI64($l7 + 5264, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 5256, (namespace\__loadI64($l4)));
if ((($l8 > 0))) { goto B2638; }
if ((($l8 !== -5764607523034234880))) { goto B2637; }
B2638:
namespace\f73(($l7 + 5256) & 0xFFFFFFFF);
B2637:
namespace\__storeI64($l2 + 16, (namespace\__loadI64((($l4 + 40) & 0xFFFFFFFF))));
namespace\__storeI64($l2 + 8, (namespace\__loadI64((($l4 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l2, (namespace\__loadI64((($l4 + 24) & 0xFFFFFFFF))));
$l8 = (namespace\__loadI64($l7 + 5296));
if ((($l8 > 0))) { goto B2625; }
if ((($l8 === -5764607523034234880))) { goto B2625; }
goto B2624;
B2626:
$l9 = ($l4 + 24) & 0xFFFFFFFF;
if (((((namespace\f386(1235496, $l9)) & 1) === 0))) { goto B2597; }
$l8 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l7 + 5272, $l8);
namespace\__storeI64($l7 + 5264, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l7 + 5256, (namespace\__loadI64($l9)));
if ((($l8 > 0))) { goto B2672; }
if ((($l8 !== -5764607523034234880))) { goto B2671; }
B2672:
namespace\f73(($l7 + 5256) & 0xFFFFFFFF);
B2671:
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l2, (namespace\__loadI64($l4)));
$l8 = (namespace\__loadI64($l7 + 5296));
if ((($l8 > 0))) { goto B2625; }
if ((($l8 !== -5764607523034234880))) { goto B2624; }
B2625:
namespace\f73($l2);
B2624:
$t645 = namespace\__loadI64($l7 + 9240);
namespace\f346($l4, 2, $t645);
namespace\__storeI32($l7 + 10224, (namespace\__loadI32($l7 + 5256)));
namespace\__storeI64($l7 + 10280, (namespace\__loadI64($l2)));
namespace\__storeI64($l7 + 10288, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l7 + 10296, (namespace\__loadI64($l2 + 16)));
$l16 = (namespace\__loadI64($l7 + 5264));
$l11 = (namespace\__loadI64($l7 + 5272));
F883::run(($l7 + 2624) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2632));
$l15 = (namespace\__loadI64($l7 + 2624));
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B2714; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B2714:
if ((($l15 !== 1))) { goto B2720; }
$l4 = (int)(($l11 < -6917529027641081856));
$l15 = ($l4) ? (((($l11 >> 56) & 255)) & 31) : $l16;
if ((($l15 !== 1))) { goto B2723; }
$t658 = namespace\__loadI32($l7 + 10224);
if ((((namespace\__loadI328U((($l4) ? (($l7 + 10224) & 0xFFFFFFFF) : $t658))) !== 122))) { goto B2723; }
$l4 = 1;
$l2 = 2;
if ((($l11 < 1))) { goto B2595; }
namespace\f64(($l7 + 5256) & 0xFFFFFFFF);
goto B2568;
B2723:
$l4 = 0;
$l19 = (F219::run((\unpack('e', \pack('q', $l8))[1]) * (0.017453292519943295)));
if ((($l15 !== 1))) { goto B2742; }
$t664 = namespace\__loadI32($l7 + 10224);
$l4 = (int)(((namespace\__loadI328U(((($l11 < -6917529027641081856)) ? (($l7 + 10224) & 0xFFFFFFFF) : $t664))) === 120));
B2742:
if ((($l11 < 1))) { goto B2749; }
namespace\f64(($l7 + 5256) & 0xFFFFFFFF);
B2749:
$l20 = ($l4) ? $l19 : (1.0);
$l8 = ($l4) ? 4607182418800017408 : (\unpack('q', \pack('e', $l19))[1]);
$l2 = 1;
$l4 = 1;
goto B2568;
B2720:
if ((($l11 < 1))) { goto B103; }
namespace\f64(($l7 + 5256) & 0xFFFFFFFF);
goto B103;
B2599:
$t668 = namespace\__loadI64($l7 + 9240);
namespace\f346($l4, $l11, $t668);
goto B103;
B2598:
F887::run(($l7 + 2688) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 2688)) === 1))) { goto B2596; }
$t671 = namespace\__loadI64($l7 + 9240);
namespace\f346($l4, 4, $t671);
goto B103;
B2597:
$t672 = namespace\__loadI64($l7 + 9240);
namespace\f346($l4, 2, $t672);
goto B103;
B2596:
$l11 = (namespace\__loadI64($l7 + 2696));
F887::run(($l7 + 2672) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 2672)) === 1))) { goto B2784; }
$t676 = namespace\__loadI64($l7 + 9240);
namespace\f346($l4, 4, $t676);
goto B103;
B2784:
$l15 = (namespace\__loadI64($l7 + 2680));
F887::run(($l7 + 2656) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 2656)) !== 1))) { goto B2796; }
$l20 = (namespace\__loadF64($l7 + 2664));
F883::run(($l7 + 2640) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$l19 = (namespace\__loadF64($l7 + 2648));
$l8 = (namespace\__loadI64($l7 + 2640));
$t683 = namespace\__loadI64($l7 + 9240);
namespace\f346($l4, 4, $t683);
if ((($l8 === 1))) { goto B2795; }
goto B103;
B2796:
$t685 = namespace\__loadI64($l7 + 9240);
namespace\f346($l4, 4, $t685);
goto B103;
B2795:
$l8 = 0;
$l4 = 1;
$l2 = 2;
if (((($l11 & 9223372036854775807) !== 0))) { goto B2595; }
if (((($l15 & 9223372036854775807) !== 0))) { goto B2595; }
if ((($l20 == (0.0)))) { goto B2595; }
$l8 = \unpack('q', \pack('e', ((($l20 < (0.0))) ? (-$l19) : $l19)))[1];
goto B2568;
B2595:
B2568:
namespace\__storeF64($l0 + 912, $l20);
namespace\__storeI64($l0 + 904, $l8);
namespace\__storeI328($l0 + 896, $l2);
namespace\__storeI328($l0 + 888, $l4);
goto B100;
B1228:
namespace\f65(($l7 + 2584) & 0xFFFFFFFF, $l3);
$l11 = (namespace\__loadI64($l7 + 2600));
namespace\__storeI64($l7 + 8400, $l11);
namespace\__storeI64($l7 + 8392, (namespace\__loadI64($l7 + 2592)));
namespace\__storeI64($l7 + 8384, (namespace\__loadI64($l7 + 2584)));
F884::run(($l7 + 2560) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2576));
namespace\__storeI64($l7 + 8840, $l8);
$l15 = (namespace\__loadI64($l7 + 2568));
namespace\__storeI64($l7 + 8832, $l15);
namespace\__storeI32($l7 + 8828, (namespace\__loadI32($l7 + 2564)));
$l2 = (namespace\__loadI32($l7 + 2560));
namespace\__storeI32($l7 + 8824, $l2);
$l4 = 0;
$l9 = (int)(($l8 < -6917529027641081856));
if ((((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l15) !== 4))) { goto B2857; }
$l4 = (int)(((namespace\__loadI32((($l9) ? (($l7 + 8824) & 0xFFFFFFFF) : $l2))) === 1701736302));
B2857:
if ((($l8 < 1))) { goto B2864; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B2864:
if ((($l4 === 0))) { goto B2871; }
$l4 = 0;
if ((($l11 >= 1))) { goto B2875; }
goto B2870;
B2875:
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
goto B2870;
B2871:
namespace\f931(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
if ((($l11 < 1))) { goto B2884; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B2884:
$l11 = (namespace\__loadI64($l7 + 9240));
$l4 = (namespace\__loadI32($l7 + 9224));
$l8 = (namespace\__loadI64($l7 + 9232));
if ((!namespace\__ltu64(-4, ((\is_int($v64 = $l8 + -4) ? $v64 : namespace\__add64($l8, -4)))))) { goto B2869; }
F889::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B2869; }
$l21 = (namespace\__loadF64($l7 + 5264));
$l19 = 0.0;
$l20 = 0.0;
$l2 = (namespace\__loadI328U($l7 + 5280));
$t710 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ($t710 === 0) { goto B2905; } elseif ($t710 === 1) { goto B2906; } elseif ($t710 === 2) { goto B2906; } else { goto B2869; }
B2906:
$l20 = (namespace\__loadF64($l7 + 5272));
B2905:
$l74 = (($l2 === 2)) ? (0.0) : $l21;
$l21 = 0.0;
if ((($l8 === 1))) { goto B2917; }
F889::run(($l7 + 5256) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B2869; }
$l19 = (namespace\__loadF64($l7 + 5264));
$l21 = 0.0;
$l2 = (namespace\__loadI328U($l7 + 5280));
$t717 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ($t717 === 0) { goto B2927; } elseif ($t717 === 1) { goto B2928; } elseif ($t717 === 2) { goto B2928; } else { goto B2869; }
B2928:
$l21 = (namespace\__loadF64($l7 + 5272));
B2927:
$l19 = (($l2 === 2)) ? (0.0) : $l19;
if ((($l8 !== 3))) { goto B2917; }
F889::run(($l7 + 5256) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF, $l6);
namespace\f346($l4, 3, $l11);
$l4 = 1;
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B103; }
if ((((namespace\__loadI328U($l7 + 5280)) !== 1))) { goto B103; }
goto B2870;
B2917:
namespace\f346($l4, $l8, $l11);
$l4 = 1;
B2870:
namespace\__storeF64($l0 + 864, $l21);
namespace\__storeF64($l0 + 856, $l20);
namespace\__storeF64($l0 + 848, $l19);
namespace\__storeF64($l0 + 840, $l74);
namespace\__storeI328($l0 + 832, 0);
namespace\__storeI328($l0 + 824, $l4);
goto B100;
B2869:
namespace\f346($l4, $l8, $l11);
goto B103;
B1227:
F1075::run(($l7 + 2544) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI64($l7 + 2544)) !== 1))) { goto B99; }
namespace\__storeI64($l0 + 2960, (namespace\__loadI64($l7 + 2552)));
goto B100;
B1226:
$t728 = (namespace\f63(1219832, $l4));
if ($t728 === 0) { goto B1113; } elseif ($t728 === 1) { goto B1113; } elseif ($t728 === 2) { goto B1114; } elseif ($t728 === 3) { goto B1114; } else { goto B99; }
B1225:
namespace\f931(($l7 + 3776) & 0xFFFFFFFF, $l4);
$l10 = (namespace\__loadI32($l7 + 3776));
$l15 = (namespace\__loadI64($l7 + 3784));
if (((((int)(($l15 === 0))) === 0))) { goto B1111; }
$t732 = namespace\__loadI64($l7 + 3792);
namespace\f346($l10, 0, $t732);
goto B99;
B1224:
F1024::run(($l7 + 3896) & 0xFFFFFFFF, $l3, 47);
$l4 = (namespace\__loadI32($l7 + 3896));
$l8 = (namespace\__loadI64($l7 + 3904));
if ((!namespace\__ltu64(((\is_int($v64 = $l8 + -3) ? $v64 : namespace\__add64($l8, -3))), -2))) { goto B1110; }
$t736 = namespace\__loadI64($l7 + 3912);
namespace\f346($l4, $l8, $t736);
goto B99;
B1223:
if ((($l11 === 4))) { goto B1109; }
goto B1108;
B1222:
$t739 = (namespace\f63(1219736, $l4));
if ($t739 === 0) { goto B1105; } elseif ($t739 === 1) { goto B1106; } elseif ($t739 === 2) { goto B1107; } else { goto B99; }
B1221:
$t741 = (namespace\f63(1219712, $l4));
if ($t741 === 0) { goto B1102; } elseif ($t741 === 1) { goto B1103; } else { goto B99; }
B1220:
$t743 = (namespace\f63(1219856, $l4));
if ($t743 === 0) { goto B1100; } elseif ($t743 === 1) { goto B1101; } else { goto B99; }
B1219:
$t745 = (namespace\f63(1219976, $l4));
if ($t745 === 0) { goto B1098; } elseif ($t745 === 1) { goto B1099; } else { goto B99; }
B1218:
$l9 = (F1076::run($l0, $l4, $l3, 0, $l6));
goto B99;
B1217:
$t748 = (namespace\f63(1219760, $l4));
if ($t748 === 0) { goto B1096; } elseif ($t748 === 1) { goto B1097; } else { goto B99; }
B1216:
namespace\f931(($l7 + 4024) & 0xFFFFFFFF, $l4);
$l4 = (namespace\__loadI32($l7 + 4024));
$l8 = (namespace\__loadI64($l7 + 4032));
if ((!namespace\__ltu64(((\is_int($v64 = $l8 + -3) ? $v64 : namespace\__add64($l8, -3))), -2))) { goto B1095; }
$t752 = namespace\__loadI64($l7 + 4040);
namespace\f346($l4, $l8, $t752);
goto B99;
B1215:
namespace\f65(($l7 + 2360) & 0xFFFFFFFF, $l3);
namespace\__storeI64($l7 + 5272, (namespace\__loadI64($l7 + 2376)));
namespace\__storeI64($l7 + 5264, (namespace\__loadI64($l7 + 2368)));
namespace\__storeI64($l7 + 5256, (namespace\__loadI64($l7 + 2360)));
F884::run(($l7 + 2336) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2352));
namespace\__storeI64($l7 + 8400, $l8);
namespace\__storeI64($l7 + 8392, (namespace\__loadI64($l7 + 2344)));
namespace\__storeI64($l7 + 8384, (namespace\__loadI64($l7 + 2336)));
$l4 = (namespace\f343(($l7 + 8384) & 0xFFFFFFFF, 1220992));
if ((($l8 < 1))) { goto B3055; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B3055:
if (((($l4 & 1) === 0))) { goto B3061; }
F1024::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, 47);
if ((((namespace\__loadI64($l7 + 5272)) < 1))) { goto B3065; }
namespace\f64(($l7 + 5256) & 0xFFFFFFFF);
B3065:
$l4 = (namespace\__loadI32($l7 + 8824));
$l8 = (namespace\__loadI64($l7 + 8832));
if ((($l8 === 2))) { goto B3060; }
$t767 = namespace\__loadI64($l7 + 8840);
namespace\f346($l4, $l8, $t767);
goto B1183;
B3061:
if ((((namespace\__loadI64($l7 + 5272)) < 1))) { goto B3081; }
namespace\f64(($l7 + 5256) & 0xFFFFFFFF);
B3081:
$l9 = 0;
if (((((F1077::run($l0, $l3, $l6)) & 1) === 0))) { goto B99; }
namespace\__storeI328($l0 + 3093, 0);
$l4 = ($l0 + 2216) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2232)) === 0))) { goto B3093; }
namespace\f85((namespace\__loadI6432U($l4)));
B3093:
namespace\__zero24($l4);
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2256)) === 0))) { goto B3104; }
namespace\f85((namespace\__loadI6432U($l4)));
B3104:
namespace\__zero24($l4);
goto B1138;
B3060:
namespace\f65(($l7 + 2312) & 0xFFFFFFFF, $l4);
namespace\__storeI64($l7 + 9240, (namespace\__loadI64($l7 + 2328)));
namespace\__storeI64($l7 + 9232, (namespace\__loadI64($l7 + 2320)));
namespace\__storeI64($l7 + 9224, (namespace\__loadI64($l7 + 2312)));
namespace\f65(($l7 + 2288) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
namespace\__storeI64($l7 + 10296, (namespace\__loadI64($l7 + 2304)));
namespace\__storeI64($l7 + 10288, (namespace\__loadI64($l7 + 2296)));
namespace\__storeI64($l7 + 10280, (namespace\__loadI64($l7 + 2288)));
$t784 = namespace\__loadI64($l7 + 8840);
namespace\f346($l4, 2, $t784);
F884::run(($l7 + 2264) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2280));
namespace\__storeI64($l7 + 10240, $l8);
namespace\__storeI64($l7 + 10232, (namespace\__loadI64($l7 + 2272)));
namespace\__storeI64($l7 + 10224, (namespace\__loadI64($l7 + 2264)));
F884::run(($l7 + 2240) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 2256));
namespace\__storeI64($l7 + 10184, $l11);
namespace\__storeI64($l7 + 10176, (namespace\__loadI64($l7 + 2248)));
namespace\__storeI64($l7 + 10168, (namespace\__loadI64($l7 + 2240)));
$t791 = namespace\__loadI32($l0 + 2168);
$t792 = namespace\__loadI64($l0 + 2176);
$t793 = namespace\__loadI64($l0 + 2184);
F1078::run($t791, $t792, $t793);
namespace\__zero24($l0 + 2168);
if (((((namespace\f343(($l7 + 10224) & 0xFFFFFFFF, 1220992)) & 1) === 0))) { goto B3155; }
if ((($l11 < 1))) { goto B3159; }
namespace\f64(($l7 + 10168) & 0xFFFFFFFF);
B3159:
$l4 = (namespace\f343(($l7 + 10224) & 0xFFFFFFFF, 1220968));
if ((($l8 < 1))) { goto B3166; }
namespace\f64(($l7 + 10224) & 0xFFFFFFFF);
B3166:
namespace\__storeI328($l0 + 3093, ($l4 & 1) ? 2 : 0);
namespace\__storeI64($l7 + 10112, 0);
namespace\__storeI64($l7 + 10120, 0);
namespace\__storeI64($l7 + 10128, 0);
namespace\f931(($l7 + 10056) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B3176; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B3176:
$l16 = (namespace\__loadI64($l7 + 10072));
$l63 = (namespace\__loadI64($l7 + 10064));
$l11 = $l63;
$l12 = (namespace\__loadI32($l7 + 10056));
$l4 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B3194; }
F884::run(($l7 + 2168) & 0xFFFFFFFF, $l4);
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
if ((((4 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B3193; }
$t810 = ($l15 & 0xFFFFFFFF);
if ($t810 === 0) { goto B3215; } elseif ($t810 === 1) { goto B3193; } elseif ($t810 === 2) { goto B3193; } elseif ($t810 === 3) { goto B3193; } elseif ($t810 === 4) { goto B3214; } else { goto B3215; }
B3215:
$l2 = (int)(((namespace\f21(($l10) ? (($l7 + 10056) & 0xFFFFFFFF) : $l9, 1058004, 5)) !== 0));
goto B3193;
B3214:
if (((namespace\f21(($l10) ? (($l7 + 10056) & 0xFFFFFFFF) : $l9, 1050376, 9)))) { goto B3193; }
if ((($l8 < 1))) { goto B3192; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
goto B3192;
B3194:
namespace\f346($l12, $l63, $l16);
$l4 = (namespace\__loadI32($l7 + 10112));
$l8 = (namespace\__loadI64($l7 + 10120));
F698::run(($l7 + 2144) & 0xFFFFFFFF, (($l8 === 0)) ? 1299072 : $l4, $l8);
$l8 = (namespace\__loadI64($l7 + 2160));
namespace\__storeI64($l7 + 10016, $l8);
$l11 = (namespace\__loadI64($l7 + 2152));
namespace\__storeI64($l7 + 10008, $l11);
namespace\__storeI64($l7 + 10000, (namespace\__loadI64($l7 + 2144)));
if ((((namespace\__loadI64($l7 + 10128)) === 0))) { goto B3245; }
namespace\f85($l4);
B3245:
if (((((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0))) === 0))) { goto B3252; }
if ((($l8 < 1))) { goto B3255; }
namespace\f64(($l7 + 10000) & 0xFFFFFFFF);
B3255:
namespace\__zero24($l7 + 9944);
goto B3251;
B3252:
F1079::run(($l7 + 9944) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF, $l6);
if ((($l8 <= 0))) { goto B3251; }
namespace\f64(($l7 + 10000) & 0xFFFFFFFF);
B3251:
$l4 = ($l0 + 2216) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2232)) === 0))) { goto B3271; }
namespace\f85((namespace\__loadI6432U($l4)));
B3271:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9960)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9952)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9944)));
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2256)) === 0))) { goto B3285; }
namespace\f85((namespace\__loadI6432U($l4)));
B3285:
namespace\__zero24($l4);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2088)) === 0))) { goto B3296; }
namespace\f85((namespace\__loadI6432U($l4)));
B3296:
namespace\__zero24($l4);
F1079::run(($l7 + 9888) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B3307; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B3307:
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2064)) === 0))) { goto B3314; }
namespace\f85((namespace\__loadI6432U($l4)));
B3314:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9904)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9896)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9888)));
goto B1138;
B3193:
if ((($l8 < 1))) { goto B3329; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B3329:
if ((($l2 === 0))) { goto B3192; }
if ((((namespace\__loadI64($l7 + 10120)) === 0))) { goto B3336; }
namespace\f99(($l7 + 10112) & 0xFFFFFFFF, 32);
B3336:
$t849 = namespace\__loadI32($l4);
$l8 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$l2 = (int)(($l8 < -6917529027641081856));
$t851 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
namespace\f98(($l7 + 10112) & 0xFFFFFFFF, ($l2) ? $l4 : $t849, ($l2) ? (((($l8 >> 56) & 255)) & 31) : $t851);
B3192:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B3155:
if ((($l8 < 1))) { goto B3354; }
namespace\f64(($l7 + 10224) & 0xFFFFFFFF);
B3354:
if (((((namespace\f343(($l7 + 10168) & 0xFFFFFFFF, 1220992)) & 1) === 0))) { goto B3359; }
$l4 = (namespace\f343(($l7 + 10168) & 0xFFFFFFFF, 1220968));
if ((($l11 < 1))) { goto B3365; }
namespace\f64(($l7 + 10168) & 0xFFFFFFFF);
B3365:
namespace\__storeI328($l0 + 3093, ($l4 & 1) ? 3 : 1);
namespace\__storeI64($l7 + 10112, 0);
namespace\__storeI64($l7 + 10120, 0);
namespace\__storeI64($l7 + 10128, 0);
namespace\f931(($l7 + 10056) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B3375; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B3375:
$l16 = (namespace\__loadI64($l7 + 10072));
$l63 = (namespace\__loadI64($l7 + 10064));
$l11 = $l63;
$l12 = (namespace\__loadI32($l7 + 10056));
$l4 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B3393; }
F884::run(($l7 + 2216) & 0xFFFFFFFF, $l4);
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
if ((((4 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B3392; }
$t868 = ($l15 & 0xFFFFFFFF);
if ($t868 === 0) { goto B3414; } elseif ($t868 === 1) { goto B3392; } elseif ($t868 === 2) { goto B3392; } elseif ($t868 === 3) { goto B3392; } elseif ($t868 === 4) { goto B3413; } else { goto B3414; }
B3414:
$l2 = (int)(((namespace\f21(($l10) ? (($l7 + 10056) & 0xFFFFFFFF) : $l9, 1058004, 5)) !== 0));
goto B3392;
B3413:
if (((namespace\f21(($l10) ? (($l7 + 10056) & 0xFFFFFFFF) : $l9, 1050376, 9)))) { goto B3392; }
if ((($l8 < 1))) { goto B3391; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
goto B3391;
B3393:
namespace\f346($l12, $l63, $l16);
$l4 = (namespace\__loadI32($l7 + 10112));
$l8 = (namespace\__loadI64($l7 + 10120));
F698::run(($l7 + 2192) & 0xFFFFFFFF, (($l8 === 0)) ? 1299072 : $l4, $l8);
$l8 = (namespace\__loadI64($l7 + 2208));
namespace\__storeI64($l7 + 10016, $l8);
$l11 = (namespace\__loadI64($l7 + 2200));
namespace\__storeI64($l7 + 10008, $l11);
namespace\__storeI64($l7 + 10000, (namespace\__loadI64($l7 + 2192)));
if ((((namespace\__loadI64($l7 + 10128)) === 0))) { goto B3444; }
namespace\f85($l4);
B3444:
if (((((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0))) === 0))) { goto B3451; }
if ((($l8 < 1))) { goto B3454; }
namespace\f64(($l7 + 10000) & 0xFFFFFFFF);
B3454:
namespace\__zero24($l7 + 9944);
goto B3450;
B3451:
F1079::run(($l7 + 9944) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF, $l6);
if ((($l8 <= 0))) { goto B3450; }
namespace\f64(($l7 + 10000) & 0xFFFFFFFF);
B3450:
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2256)) === 0))) { goto B3470; }
namespace\f85((namespace\__loadI6432U($l4)));
B3470:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9960)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9952)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9944)));
$l4 = ($l0 + 2216) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2232)) === 0))) { goto B3484; }
namespace\f85((namespace\__loadI6432U($l4)));
B3484:
namespace\__zero24($l4);
F1079::run(($l7 + 9888) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B3495; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B3495:
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2088)) === 0))) { goto B3502; }
namespace\f85((namespace\__loadI6432U($l4)));
B3502:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9904)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9896)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9888)));
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2064)) === 0))) { goto B3516; }
namespace\f85((namespace\__loadI6432U($l4)));
B3516:
namespace\__zero24($l4);
goto B1138;
B3392:
if ((($l8 < 1))) { goto B3528; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B3528:
if ((($l2 === 0))) { goto B3391; }
if ((((namespace\__loadI64($l7 + 10120)) === 0))) { goto B3535; }
namespace\f99(($l7 + 10112) & 0xFFFFFFFF, 32);
B3535:
$t907 = namespace\__loadI32($l4);
$l8 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$l2 = (int)(($l8 < -6917529027641081856));
$t909 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
namespace\f98(($l7 + 10112) & 0xFFFFFFFF, ($l2) ? $l4 : $t907, ($l2) ? (((($l8 >> 56) & 255)) & 31) : $t909);
B3391:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B3359:
if ((($l11 < 1))) { goto B3553; }
namespace\f64(($l7 + 10168) & 0xFFFFFFFF);
B3553:
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B3558; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B3558:
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B1183; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
goto B1183;
B1214:
$l9 = (F1077::run($l0, $l3, $l6));
goto B99;
B1213:
$l8 = (\is_int($v64 = $l11 + -4) ? $v64 : namespace\__add64($l11, -4));
if ((!((2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B3574; }
$l8 = (\is_int($v64 = $l11 + -16) ? $v64 : namespace\__add64($l11, -16));
if ((((3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1088; }
$t918 = ($l8 & 0xFFFFFFFF);
if ($t918 === 0) { goto B1090; } elseif ($t918 === 1) { goto B1088; } elseif ($t918 === 2) { goto B1088; } elseif ($t918 === 3) { goto B1092; } else { goto B1090; }
B3574:
$t919 = ($l8 & 0xFFFFFFFF);
if ($t919 === 0) { goto B1094; } elseif ($t919 === 1) { goto B1088; } elseif ($t919 === 2) { goto B1093; } else { goto B1094; }
B1212:
F1071::run(($l7 + 4128) & 0xFFFFFFFF, $l3);
namespace\__storeI64($l7 + 4120, (namespace\__loadI64($l7 + 4144)));
namespace\__storeI64($l7 + 4112, (namespace\__loadI64($l7 + 4136)));
namespace\__storeI64($l7 + 4104, (namespace\__loadI64($l7 + 4128)));
$l4 = (namespace\__loadI328U($l7 + 4152));
$t924 = namespace\__loadI32($l0 + 2144);
$t925 = namespace\__loadI64($l0 + 2152);
$t926 = namespace\__loadI64($l0 + 2160);
F873::run($t924, $t925, $t926);
namespace\__storeI328($l0 + 3086, $l4);
namespace\__storeI64($l0 + 2160, (namespace\__loadI64($l7 + 4120)));
namespace\__storeI64($l0 + 2152, (namespace\__loadI64($l7 + 4112)));
namespace\__storeI64($l0 + 2144, (namespace\__loadI64($l7 + 4104)));
goto B100;
B1211:
$t931 = (namespace\f63(1219184, $l4));
if ($t931 === 0) { goto B1083; } elseif ($t931 === 1) { goto B1084; } else { goto B99; }
B1210:
namespace\__storeI64($l7 + 5256, 0);
namespace\__storeI64($l7 + 5264, 0);
namespace\__storeI64($l7 + 5272, 0);
namespace\f931(($l7 + 8384) & 0xFFFFFFFF, $l3);
$l15 = (namespace\__loadI64($l7 + 8400));
$l16 = (namespace\__loadI64($l7 + 8392));
$l8 = $l16;
$l2 = (namespace\__loadI32($l7 + 8384));
$l4 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B3625; }
F1080::run(($l7 + 2080) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI64($l7 + 2080)) !== 1))) { goto B3631; }
$l11 = (namespace\__loadI64($l7 + 2088));
namespace\__storeI64((namespace\f74(($l7 + 5256) & 0xFFFFFFFF, 8, 1499350083)), $l11);
B3631:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B3625:
namespace\f346($l2, $l16, $l15);
$l8 = (namespace\__loadI64($l7 + 5272));
$l4 = (namespace\__loadI32($l7 + 5256));
$l11 = (namespace\__loadI64($l7 + 5264));
if ((((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1081; }
$t944 = ($l11 & 0xFFFFFFFF);
if ($t944 === 0) { goto B1082; } elseif ($t944 === 1) { goto B1080; } else { goto B1082; }
B1209:
$t946 = (namespace\f63(1220096, $l4));
if ($t946 === 0) { goto B1078; } elseif ($t946 === 1) { goto B1079; } else { goto B99; }
B1208:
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
F884::run(($l7 + 1984) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2000));
namespace\__storeI64($l7 + 10072, $l8);
$l15 = (namespace\__loadI64($l7 + 1992));
namespace\__storeI64($l7 + 10064, $l15);
namespace\__storeI32($l7 + 10060, (namespace\__loadI32($l7 + 1988)));
$l2 = (namespace\__loadI32($l7 + 1984));
namespace\__storeI32($l7 + 10056, $l2);
$l4 = 0;
$l9 = (int)(($l8 < -6917529027641081856));
if ((((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l15) !== 4))) { goto B3690; }
$l4 = (int)(((namespace\__loadI32((($l9) ? (($l7 + 10056) & 0xFFFFFFFF) : $l2))) === 1701736302));
B3690:
if ((($l8 < 1))) { goto B3697; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B3697:
if (($l4)) { goto B3705; }
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l16) !== 0))) { goto B3704; }
B3705:
if ((($l11 < 1))) { goto B3711; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B3711:
namespace\__zero24($l7 + 10000);
goto B3703;
B3704:
F1024::run(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF, 44);
if ((($l11 < 1))) { goto B3722; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B3722:
$l4 = (namespace\__loadI32($l7 + 9224));
$l70 = (namespace\__loadI64($l7 + 9232));
$l11 = $l70;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B3732; }
namespace\f65(($l7 + 1960) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 1976));
namespace\__storeI64($l7 + 10296, $l8);
$l15 = (namespace\__loadI64($l7 + 1968));
namespace\__storeI64($l7 + 10288, $l15);
namespace\__storeI64($l7 + 10280, (namespace\__loadI64($l7 + 1960)));
if (((((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l15) === 0))) === 0))) { goto B3747; }
if ((($l8 < 1))) { goto B3746; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
goto B3746;
B3747:
F1081::run(($l7 + 1944) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF, 1244616);
if ((((namespace\__loadI64($l7 + 1944)) !== 0))) { goto B3758; }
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
if ((((namespace\__loadI64($l7 + 10184)) < 1))) { goto B3780; }
namespace\f64(($l7 + 10168) & 0xFFFFFFFF);
B3780:
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
if ((($l15 === 0))) { goto B3702; }
$l63 = (namespace\__loadI64($l7 + 10296));
$t982 = namespace\__loadI64($l7 + 10288);
namespace\f67(($l7 + 1872) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF, $l15, (($l63 < -6917529027641081856)) ? (((($l63 >> 56) & 255)) & 31) : $t982);
$l15 = (namespace\__loadI64($l7 + 1888));
$l63 = (namespace\__loadI64($l7 + 1880));
$l2 = (namespace\__loadI32($l7 + 1876));
$l9 = (namespace\__loadI32($l7 + 1872));
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B3801; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B3801:
namespace\__storeI64($l7 + 10128, $l15);
namespace\__storeI64($l7 + 10120, $l63);
namespace\__storeI32($l7 + 10116, $l2);
namespace\__storeI32($l7 + 10112, $l9);
namespace\f65(($l7 + 1848) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l7 + 1864));
$l63 = (namespace\__loadI64($l7 + 1856));
$l2 = (namespace\__loadI32($l7 + 1852));
$l9 = (namespace\__loadI32($l7 + 1848));
if ((((namespace\__loadI64($l7 + 10128)) < 1))) { goto B3820; }
namespace\f64(($l7 + 10112) & 0xFFFFFFFF);
B3820:
namespace\__storeI64($l7 + 10240, $l15);
namespace\__storeI64($l7 + 10232, $l63);
namespace\__storeI32($l7 + 10228, $l2);
namespace\__storeI32($l7 + 10224, $l9);
F1071::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 10224) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10240)) < 1))) { goto B3831; }
namespace\f64(($l7 + 10224) & 0xFFFFFFFF);
B3831:
$l10 = (namespace\__loadI32($l7 + 5260));
$l9 = (namespace\__loadI32($l7 + 5256));
namespace\__storeI64($l7 + 5256, 0);
$l15 = (namespace\__loadI64($l7 + 5264));
namespace\__storeI64($l7 + 5264, 0);
$l63 = (namespace\__loadI64($l7 + 5272));
namespace\__storeI64($l7 + 5272, 0);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l16) === 0))) { goto B3757; }
if ((((namespace\__loadI328U($l7 + 5280)) === 0))) { goto B3756; }
$l2 = (namespace\f74(($l7 + 8384) & 0xFFFFFFFF, 48, 4168146017));
namespace\__storeI64($l2 + 40, $l63);
namespace\__storeI64($l2 + 32, $l15);
namespace\__storeI32($l2 + 28, $l10);
namespace\__storeI32($l2 + 24, $l9);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l7 + 10808)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l7 + 10800)));
namespace\__storeI64($l2, (namespace\__loadI64($l7 + 10792)));
goto B3746;
B3758:
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B3746; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
goto B3746;
B3757:
F873::run($l9, $l15, $l63);
if ((($l8 < 1))) { goto B3746; }
namespace\f64(($l7 + 10792) & 0xFFFFFFFF);
goto B3746;
B3756:
F873::run($l9, $l15, $l63);
if ((($l8 < 1))) { goto B3746; }
namespace\f64(($l7 + 10792) & 0xFFFFFFFF);
B3746:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B3732:
$t1012 = namespace\__loadI32($l7 + 9224);
$t1013 = namespace\__loadI64($l7 + 9240);
namespace\f346($t1012, $l70, $t1013);
namespace\__storeI64($l7 + 10016, (namespace\__loadI64($l7 + 8400)));
namespace\__storeI64($l7 + 10008, (namespace\__loadI64($l7 + 8392)));
namespace\__storeI64($l7 + 10000, (namespace\__loadI64($l7 + 8384)));
B3703:
$t1017 = namespace\__loadI32($l0 + 2360);
$t1018 = namespace\__loadI64($l0 + 2368);
$t1019 = namespace\__loadI64($l0 + 2376);
F1082::run($t1017, $t1018, $t1019);
namespace\__storeI64($l0 + 2376, (namespace\__loadI64($l7 + 10016)));
namespace\__storeI64($l0 + 2368, (namespace\__loadI64($l7 + 10008)));
namespace\__storeI64($l0 + 2360, (namespace\__loadI64($l7 + 10000)));
$l9 = 1;
goto B99;
B3702:
namespace\f45(2084073008, 50);
namespace\__trap();
B1207:
$t1024 = (namespace\f63(1219592, $l4));
if ($t1024 === 0) { goto B1072; } elseif ($t1024 === 1) { goto B1073; } else { goto B99; }
B1206:
namespace\__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 72);
namespace\__fill($__bloodpdfEngineM, ($l7 + 8384) & 0xFFFFFFFF, 0, 72);
namespace\f65(($l7 + 1800) & 0xFFFFFFFF, $l3);
namespace\__storeI64($l7 + 10296, (namespace\__loadI64($l7 + 1816)));
namespace\__storeI64($l7 + 10288, (namespace\__loadI64($l7 + 1808)));
namespace\__storeI64($l7 + 10280, (namespace\__loadI64($l7 + 1800)));
F884::run(($l7 + 1776) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1792));
namespace\__storeI64($l7 + 10240, $l8);
$l11 = (namespace\__loadI64($l7 + 1784));
namespace\__storeI64($l7 + 10232, $l11);
namespace\__storeI32($l7 + 10228, (namespace\__loadI32($l7 + 1780)));
$l4 = (namespace\__loadI32($l7 + 1776));
namespace\__storeI32($l7 + 10224, $l4);
$l2 = (int)(($l8 < -6917529027641081856));
$l11 = ($l2) ? (((($l8 >> 56) & 255)) & 31) : $l11;
if ((($l11 !== 4))) { goto B3944; }
if ((((namespace\__loadI32((($l2) ? (($l7 + 10224) & 0xFFFFFFFF) : $l4))) !== 1701736302))) { goto B3944; }
if ((($l8 < 1))) { goto B3943; }
namespace\f64(($l7 + 10224) & 0xFFFFFFFF);
goto B3943;
B3944:
if ((($l8 < 1))) { goto B3957; }
namespace\f64(($l7 + 10224) & 0xFFFFFFFF);
B3957:
if ((($l11 !== 0))) { goto B3942; }
B3943:
$l6 = 0;
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B3941; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
goto B3941;
B3942:
namespace\f931(($l7 + 10168) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B3973; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B3973:
$l48 = ($l7 + 10777) & 0xFFFFFFFF;
$l46 = ($l7 + 10754) & 0xFFFFFFFF;
$l43 = ($l7 + 10729) & 0xFFFFFFFF;
$l18 = ($l7 + 10722) & 0xFFFFFFFF;
$l42 = ($l7 + 10697) & 0xFFFFFFFF;
namespace\__storeI64($l7 + 10116, 0);
namespace\__storeI32($l7 + 10112, 1097744);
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
if ((($l15 === $l8))) { goto B4001; }
F884::run(($l7 + 1752) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 1768));
namespace\__storeI64($l7 + 10072, $l11);
namespace\__storeI64($l7 + 10064, (namespace\__loadI64($l7 + 1760)));
namespace\__storeI64($l7 + 10056, (namespace\__loadI64($l7 + 1752)));
$l2 = (namespace\f63(1220336, ($l7 + 10056) & 0xFFFFFFFF));
if ((($l11 < 1))) { goto B4016; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B4016:
if ((($l2 < 7))) { goto B4000; }
$l11 = (namespace\__loadI64($l7 + 10128));
$t1053 = namespace\__loadI64($l7 + 10120);
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t1053) !== 0))) { goto B4023; }
$l16 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 9456, $l16);
namespace\__storeI64($l7 + 9448, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 9440, (namespace\__loadI64($l4)));
if ((($l16 > 0))) { goto B4037; }
if ((($l16 !== -5764607523034234880))) { goto B4036; }
B4037:
namespace\f73(($l7 + 9440) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 10128));
B4036:
if ((($l11 < 1))) { goto B4047; }
namespace\f64(($l7 + 10112) & 0xFFFFFFFF);
B4047:
namespace\__storeI64($l7 + 10128, (namespace\__loadI64($l7 + 9456)));
namespace\__storeI64($l7 + 10120, (namespace\__loadI64($l7 + 9448)));
namespace\__storeI64($l7 + 10112, (namespace\__loadI64($l7 + 9440)));
B4023:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B4001:
namespace\f346($l10, $l15, $l63);
$l8 = (namespace\__loadI64($l7 + 10128));
$t1066 = namespace\__loadI64($l7 + 10120);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t1066) === 0))) { goto B4065; }
namespace\f65(($l7 + 1728) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1744));
$l11 = (namespace\__loadI64($l7 + 1736));
$l4 = (namespace\__loadI32($l7 + 1732));
$l2 = (namespace\__loadI32($l7 + 1728));
if ((((namespace\__loadI64($l7 + 10128)) < 1))) { goto B4080; }
namespace\f64(($l7 + 10112) & 0xFFFFFFFF);
B4080:
namespace\__storeI64($l7 + 10016, $l8);
namespace\__storeI64($l7 + 10008, $l11);
namespace\__storeI32($l7 + 10004, $l4);
namespace\__storeI32($l7 + 10000, $l2);
F884::run(($l7 + 1704) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1720));
namespace\__storeI64($l7 + 9960, $l8);
namespace\__storeI64($l7 + 9952, (namespace\__loadI64($l7 + 1712)));
namespace\__storeI64($l7 + 9944, (namespace\__loadI64($l7 + 1704)));
if (((namespace\f885(($l7 + 9944) & 0xFFFFFFFF, 1244712)) & 1)) { goto B4098; }
if ((($l8 < 1))) { goto B4102; }
namespace\f64(($l7 + 9944) & 0xFFFFFFFF);
B4102:
$l6 = 0;
if ((((namespace\__loadI64($l7 + 10016)) < 1))) { goto B3941; }
namespace\f64(($l7 + 10000) & 0xFFFFFFFF);
goto B3941;
B4098:
F1081::run(($l7 + 1688) & 0xFFFFFFFF, ($l7 + 9944) & 0xFFFFFFFF, 1236072);
if ((((namespace\__loadI64($l7 + 1688)) !== 0))) { goto B4129; }
$l8 = (namespace\__loadI64($l7 + 1696));
namespace\f67(($l7 + 1664) & 0xFFFFFFFF, ($l7 + 9944) & 0xFFFFFFFF, 0, $l8);
$l11 = (namespace\__loadI64($l7 + 1680));
namespace\__storeI64($l7 + 9904, $l11);
namespace\__storeI64($l7 + 9896, (namespace\__loadI64($l7 + 1672)));
namespace\__storeI64($l7 + 9888, (namespace\__loadI64($l7 + 1664)));
if ((((namespace\__loadI64($l7 + 9960)) < 1))) { goto B4143; }
namespace\f64(($l7 + 9944) & 0xFFFFFFFF);
B4143:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((($l8 === 0))) { goto B4123; }
$l15 = (namespace\__loadI64($l7 + 10016));
$t1092 = namespace\__loadI64($l7 + 10008);
$l15 = (($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t1092;
$l16 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
if (((($l15 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B4124; }
namespace\f67(($l7 + 1640) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF, $l8, $l16);
namespace\__storeI64($l7 + 9568, (namespace\__loadI64($l7 + 1656)));
namespace\__storeI64($l7 + 9560, (namespace\__loadI64($l7 + 1648)));
namespace\__storeI64($l7 + 9552, (namespace\__loadI64($l7 + 1640)));
if ((((namespace\__loadI64($l7 + 10016)) < 1))) { goto B4166; }
namespace\f64(($l7 + 10000) & 0xFFFFFFFF);
B4166:
namespace\f65(($l7 + 1616) & 0xFFFFFFFF, ($l7 + 9552) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1632));
$l15 = (namespace\__loadI64($l7 + 1624));
$l4 = (namespace\__loadI32($l7 + 1620));
$l2 = (namespace\__loadI32($l7 + 1616));
if ((((namespace\__loadI64($l7 + 9568)) < 1))) { goto B4181; }
namespace\f64(($l7 + 9552) & 0xFFFFFFFF);
B4181:
namespace\__storeI64($l7 + 9848, $l8);
namespace\__storeI64($l7 + 9840, $l15);
namespace\__storeI32($l7 + 9836, $l4);
namespace\__storeI32($l7 + 9832, $l2);
$l4 = (namespace\f63(1220408, ($l7 + 9888) & 0xFFFFFFFF));
if ((($l11 < 1))) { goto B4193; }
namespace\f64(($l7 + 9888) & 0xFFFFFFFF);
B4193:
$t1107 = $l4;
if ($t1107 === 0) { goto B4128; } elseif ($t1107 === 1) { goto B4127; } elseif ($t1107 === 2) { goto B4126; } elseif ($t1107 === 3) { goto B4125; } elseif ($t1107 === 4) { goto B4121; } else { goto B4122; }
B4129:
if ((((namespace\__loadI64($l7 + 9960)) < 1))) { goto B4201; }
namespace\f64(($l7 + 9944) & 0xFFFFFFFF);
B4201:
$l6 = 0;
if ((((namespace\__loadI64($l7 + 10016)) < 1))) { goto B3941; }
namespace\f64(($l7 + 10000) & 0xFFFFFFFF);
goto B3941;
B4128:
F884::run(($l7 + 1448) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 1464));
namespace\__storeI64($l7 + 9240, $l11);
namespace\__storeI64($l7 + 9232, (namespace\__loadI64($l7 + 1456)));
namespace\__storeI64($l7 + 9224, (namespace\__loadI64($l7 + 1448)));
F1081::run(($l7 + 1432) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF, 1220456);
if ((((namespace\__loadI64($l7 + 1432)) === 0))) { goto B4116; }
if ((($l11 < 1))) { goto B4226; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B4226:
$l8 = (namespace\__loadI64($l7 + 9848));
$t1119 = namespace\__loadI64($l7 + 9840);
$l8 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t1119;
goto B4115;
B4127:
F1083::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 9848)) < 1))) { goto B4238; }
namespace\f64(($l7 + 9832) & 0xFFFFFFFF);
B4238:
namespace\__storeI64($l7 + 9240, (namespace\__loadI64($l7 + 5272)));
namespace\__storeI64($l7 + 9232, (namespace\__loadI64($l7 + 5264)));
namespace\__storeI64($l7 + 9224, (namespace\__loadI64($l7 + 5256)));
F1084::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B4251; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B4251:
if (((namespace\__loadI328U($l7 + 8824)))) { goto B4258; }
$l42 = 1;
goto B4257;
B4258:
namespace\__storeI64($l7 + 10672, (namespace\__loadI64($l7 + 8833)));
namespace\__storeI64($l7 + 10679, (namespace\__loadI64($l7 + 8840)));
namespace\__storeI32($l7 + 10664, (namespace\__loadI32($l7 + 8858)));
namespace\__storeI3216($l7 + 10668, (namespace\__loadI3216U($l7 + 8862)));
$l18 = (namespace\__loadI328U($l7 + 8857));
$l10 = (namespace\__loadI328U($l7 + 8856));
$l8 = (namespace\__loadI64($l7 + 8848));
$l42 = (namespace\__loadI328U($l7 + 8832));
B4257:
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
goto B3940;
B4126:
F1083::run(($l7 + 8384) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 9848)) < 1))) { goto B4307; }
namespace\f64(($l7 + 9832) & 0xFFFFFFFF);
B4307:
namespace\__storeI64($l7 + 9240, (namespace\__loadI64($l7 + 8400)));
namespace\__storeI64($l7 + 9232, (namespace\__loadI64($l7 + 8392)));
namespace\__storeI64($l7 + 9224, (namespace\__loadI64($l7 + 8384)));
namespace\f931(($l7 + 9776) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B4320; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B4320:
$l4 = 1;
$l15 = (namespace\__loadI64($l7 + 9792));
$l2 = (namespace\__loadI32($l7 + 9776));
$l11 = (namespace\__loadI64($l7 + 9784));
$l12 = (int)(($l11 === 0));
if ((($l12 === 0))) { goto B4331; }
$l42 = 1;
goto B4118;
B4331:
F1084::run(($l7 + 8824) & 0xFFFFFFFF, $l2, $l6);
if (((namespace\__loadI328U($l7 + 8824)))) { goto B4342; }
$l42 = 1;
goto B4341;
B4342:
namespace\__storeI64($l7 + 10672, (namespace\__loadI64($l7 + 8833)));
namespace\__storeI64($l7 + 10679, (namespace\__loadI64($l7 + 8840)));
namespace\__storeI32($l7 + 10664, (namespace\__loadI32($l7 + 8858)));
namespace\__storeI3216($l7 + 10668, (namespace\__loadI3216U($l7 + 8862)));
$l18 = (namespace\__loadI328U($l7 + 8857));
$l10 = (namespace\__loadI328U($l7 + 8856));
$l8 = (namespace\__loadI64($l7 + 8848));
$l42 = (namespace\__loadI328U($l7 + 8832));
B4341:
if ((($l11 === 1))) { goto B4118; }
F1084::run(($l7 + 8824) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, $l6);
namespace\f346($l2, $l11, $l15);
if (((namespace\__loadI328U($l7 + 8824)))) { goto B4370; }
$l4 = 1;
goto B4117;
B4370:
namespace\__storeI64($l7 + 10648, (namespace\__loadI64($l7 + 8833)));
namespace\__storeI64($l7 + 10655, (namespace\__loadI64($l7 + 8840)));
namespace\__storeI32($l7 + 10640, (namespace\__loadI32($l7 + 8858)));
namespace\__storeI3216($l7 + 10644, (namespace\__loadI3216U($l7 + 8862)));
$l4 = (namespace\__loadI328U($l7 + 8832));
$l16 = (namespace\__loadI64($l7 + 8848));
$l47 = (namespace\__loadI328U($l7 + 8856));
$l68 = (namespace\__loadI328U($l7 + 8857));
goto B4117;
B4125:
F1024::run(($l7 + 9776) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l7 + 9848)) < 1))) { goto B4396; }
namespace\f64(($l7 + 9832) & 0xFFFFFFFF);
B4396:
$l14 = (namespace\__loadI32($l7 + 9776));
$l16 = (namespace\__loadI64($l7 + 9784));
if (((((int)(($l16 === 0))) === 0))) { goto B4405; }
$l10 = 0;
$l11 = 0;
goto B4404;
B4405:
namespace\f65(($l7 + 1496) & 0xFFFFFFFF, $l14);
$l11 = (namespace\__loadI64($l7 + 1512));
namespace\__storeI64($l7 + 9512, $l11);
namespace\__storeI64($l7 + 9504, (namespace\__loadI64($l7 + 1504)));
namespace\__storeI64($l7 + 9496, (namespace\__loadI64($l7 + 1496)));
F884::run(($l7 + 1472) & 0xFFFFFFFF, ($l7 + 9496) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1488));
$l15 = (namespace\__loadI64($l7 + 1480));
$l2 = (namespace\__loadI32($l7 + 1476));
$l4 = (namespace\__loadI32($l7 + 1472));
if ((($l11 < 1))) { goto B4431; }
namespace\f64(($l7 + 9496) & 0xFFFFFFFF);
B4431:
namespace\__storeI32($l7 + 9724, $l2);
namespace\__storeI32($l7 + 9720, $l4);
namespace\__storeI64($l7 + 9736, $l8);
namespace\__storeI64($l7 + 9728, $l15);
$l11 = 0;
$l2 = (int)(($l8 < -6917529027641081856));
if ((((($l2) ? (((($l8 >> 56) & 255)) & 31) : $l15) !== 7))) { goto B4443; }
$l4 = ($l2) ? (($l7 + 9720) & 0xFFFFFFFF) : $l4;
if ((((namespace\f21($l4, 1060234, 7)) === 0))) { goto B4442; }
$l11 = ((int)(((namespace\f21($l4, 1054507, 7)) === 0)));
B4443:
$l10 = 0;
if ((($l8 >= 1))) { goto B4441; }
goto B4404;
B4442:
$l11 = 1;
$l10 = 1;
if ((($l8 < 1))) { goto B4404; }
B4441:
namespace\f64(($l7 + 9720) & 0xFFFFFFFF);
B4404:
namespace\__zero24($l7 + 9664);
$l8 = (\is_int($v64 = $l16 - $l11) ? $v64 : namespace\__sub64($l16, $l11));
$l8 = ((($l16 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? 0 : $l8;
$l4 = ($l14 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l12 = ($l7 + 9232) & 0xFFFFFFFF;
$l1 = ((($l7 + 8824) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B4479; }
namespace\f931(($l7 + 9384) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 9400));
$l2 = (namespace\__loadI32($l7 + 9384));
$l15 = (namespace\__loadI64($l7 + 9392));
if ((!((1 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B4478; }
$l20 = (namespace\__loadF64($l6));
$l19 = (namespace\__loadF64($l6 + 8));
$l21 = (namespace\__loadF64($l6 + 16));
$l74 = (namespace\__loadF64($l6 + 24));
F1085::run(($l7 + 9224) & 0xFFFFFFFF, $l2, $l20, $l19, $l21, $l74);
if ((((namespace\__loadI328U($l7 + 9224)) !== 1))) { goto B4478; }
namespace\__storeI64($l7 + 9624, (namespace\__loadI64($l12 + 16)));
namespace\__storeI64($l7 + 9616, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l7 + 9608, (namespace\__loadI64($l12)));
F1085::run(($l7 + 9224) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, $l20, $l19, $l21, $l74);
namespace\f346($l2, $l15, $l11);
if ((((namespace\__loadI328U($l7 + 9224)) !== 1))) { goto B4476; }
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l12 + 16)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l1, (namespace\__loadI64($l12)));
namespace\__storeI64($l7 + 8824, (namespace\__loadI64($l7 + 9608)));
namespace\__storeI64($l7 + 8832, (namespace\__loadI64($l7 + 9616)));
namespace\__storeI64($l7 + 8840, (namespace\__loadI64($l7 + 9624)));
$t1220 = namespace\f74(($l7 + 9664) & 0xFFFFFFFF, 48, 3310737105);
namespace\__copy($__bloodpdfEngineM, $t1220, ($l7 + 8824) & 0xFFFFFFFF, 48);
goto B4476;
B4479:
$t1221 = namespace\__loadI64($l7 + 9792);
namespace\f346($l14, $l16, $t1221);
$t1222 = namespace\__loadI64($l7 + 9672);
if ((((2 ^ \PHP_INT_MIN) < ($t1222 ^ \PHP_INT_MIN)))) { goto B4477; }
$l6 = 0;
if ((((namespace\__loadI64($l7 + 9680)) === 0))) { goto B3941; }
namespace\f85((namespace\__loadI6432U($l7 + 9664)));
goto B3941;
B4478:
namespace\f346($l2, $l15, $l11);
goto B4476;
B4477:
namespace\__storeI64($l7 + 10672, (namespace\__loadI64($l7 + 9665)));
namespace\__storeI64($l7 + 10679, (namespace\__loadI64($l7 + 9672)));
$l6 = 5;
$l8 = (namespace\__loadI64($l7 + 9680));
$l42 = (namespace\__loadI328U($l7 + 9664));
goto B4120;
B4476:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B4124:
namespace\f45(1655368552, 96);
namespace\__trap();
B4123:
namespace\f45(1655368552, 93);
namespace\__trap();
B4122:
$l6 = 0;
if ((((namespace\__loadI64($l7 + 9848)) < 1))) { goto B3941; }
namespace\f64(($l7 + 9832) & 0xFFFFFFFF);
goto B3941;
B4121:
F1024::run(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l7 + 9848)) < 1))) { goto B4576; }
namespace\f64(($l7 + 9832) & 0xFFFFFFFF);
B4576:
namespace\__storeI64($l7 + 9780, 0);
namespace\__storeI32($l7 + 9776, 1097744);
namespace\__storeI64($l7 + 9788, 0);
namespace\__storeI32($l7 + 9796, 0);
$l11 = (namespace\__loadI64($l7 + 9232));
if (((($l11 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B4587; }
$l4 = (namespace\__loadI32($l7 + 9224));
namespace\f65(($l7 + 1568) & 0xFFFFFFFF, $l4);
$l15 = (namespace\__loadI64($l7 + 1584));
namespace\__storeI64($l7 + 9736, $l15);
namespace\__storeI64($l7 + 9728, (namespace\__loadI64($l7 + 1576)));
namespace\__storeI64($l7 + 9720, (namespace\__loadI64($l7 + 1568)));
F884::run(($l7 + 1544) & 0xFFFFFFFF, ($l7 + 9720) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1560));
namespace\__storeI64($l7 + 9680, $l8);
$l16 = (namespace\__loadI64($l7 + 1552));
namespace\__storeI64($l7 + 9672, $l16);
namespace\__storeI32($l7 + 9668, (namespace\__loadI32($l7 + 1548)));
$l2 = (namespace\__loadI32($l7 + 1544));
namespace\__storeI32($l7 + 9664, $l2);
if ((($l15 < 1))) { goto B4614; }
namespace\f64(($l7 + 9720) & 0xFFFFFFFF);
B4614:
$l10 = 0;
$l12 = (int)(($l8 < -6917529027641081856));
if ((((($l12) ? (((($l8 >> 56) & 255)) & 31) : $l16) !== 7))) { goto B4620; }
$l10 = (int)(((namespace\f21(($l12) ? (($l7 + 9664) & 0xFFFFFFFF) : $l2, 1060234, 7)) === 0));
B4620:
if ((($l8 < 1))) { goto B4627; }
namespace\f64(($l7 + 9664) & 0xFFFFFFFF);
B4627:
namespace\f65(($l7 + 1520) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l7 + 1520));
$l16 = (namespace\__loadI64($l7 + 1528));
$l8 = (namespace\__loadI64($l7 + 1536));
$t1252 = namespace\__loadI64($l7 + 9240);
namespace\f346($l4, $l11, $t1252);
namespace\__storeI64($l7 + 9792, $l8);
namespace\__storeI64($l7 + 9784, $l16);
namespace\__storeI64($l7 + 9776, $l15);
goto B4586;
B4587:
$l4 = (namespace\__loadI32($l7 + 9224));
if ((($l11 === 1))) { goto B4649; }
$l8 = 0;
$t1255 = namespace\__loadI64($l7 + 9240);
namespace\f346($l4, 0, $t1255);
goto B4648;
B4649:
namespace\f65(($l7 + 1592) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 1592));
$l15 = (namespace\__loadI64($l7 + 1600));
$l8 = (namespace\__loadI64($l7 + 1608));
$t1259 = namespace\__loadI64($l7 + 9240);
namespace\f346($l4, 1, $t1259);
namespace\__storeI64($l7 + 9792, $l8);
namespace\__storeI64($l7 + 9784, $l15);
namespace\__storeI64($l7 + 9776, $l11);
B4648:
$l10 = 0;
B4586:
F1070::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 9776) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B4673; }
namespace\f64(($l7 + 9776) & 0xFFFFFFFF);
B4673:
$l6 = 0;
if ((((namespace\__loadI328U($l7 + 8824)) === 0))) { goto B3941; }
$l8 = (namespace\__loadI64($l7 + 8848));
$t1264 = namespace\__loadI64($l7 + 8840);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t1264) === 0))) { goto B4119; }
namespace\__storeI64($l7 + 10672, (namespace\__loadI64($l7 + 8833)));
namespace\__storeI64($l7 + 10679, (namespace\__loadI64($l7 + 8840)));
$l6 = 6;
$l42 = (namespace\__loadI328U($l7 + 8832));
B4120:
$l18 = $l9;
goto B3940;
B4119:
if ((($l8 < 1))) { goto B3941; }
namespace\f64(($l7 + 8832) & 0xFFFFFFFF);
goto B3941;
B4118:
namespace\f346($l2, $l11, $l15);
if ((($l12 === 0))) { goto B4704; }
goto B4117;
B4704:
namespace\__storeI64($l7 + 10655, (namespace\__loadI64($l7 + 10679)));
namespace\__storeI64($l7 + 10648, (namespace\__loadI64($l7 + 10672)));
namespace\__storeI32($l7 + 10640, (namespace\__loadI32($l7 + 10664)));
namespace\__storeI3216($l7 + 10644, (namespace\__loadI3216U($l7 + 10668)));
$l47 = $l10;
$l68 = $l18;
$l16 = $l8;
$l4 = $l42;
B4117:
namespace\__storeI32($l7 + 8824, (namespace\__loadI32($l7 + 8425)));
namespace\__storeI32($l7 + 8827, (namespace\__loadI32($l7 + 8428)));
namespace\__storeI64($l7 + 8831, (namespace\__loadI64($l7 + 8432)));
$l19 = (namespace\__loadF64($l7 + 8448));
$l20 = (namespace\__loadF64($l7 + 8440));
$l6 = 4;
$l66 = (namespace\__loadI328U($l7 + 8424));
$l11 = (namespace\__loadI64($l7 + 8416));
$l15 = (namespace\__loadI64($l7 + 8408));
goto B3940;
B4116:
$l8 = (namespace\__loadI64($l7 + 1440));
if ((($l11 < 1))) { goto B4115; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B4115:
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
if ((($l11 < 1))) { goto B4763; }
namespace\f64(($l7 + 9720) & 0xFFFFFFFF);
B4763:
$l11 = (namespace\__loadI64($l7 + 9848));
$t1293 = namespace\__loadI64($l7 + 9840);
$l16 = (($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t1293;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B4771; }
namespace\f67(($l7 + 1360) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, (\is_int($v64 = $l8 + 7) ? $v64 : namespace\__add64($l8, 7)), $l16);
$l8 = (namespace\__loadI64($l7 + 1376));
namespace\__storeI64($l7 + 9680, $l8);
namespace\__storeI64($l7 + 9672, (namespace\__loadI64($l7 + 1368)));
namespace\__storeI64($l7 + 9664, (namespace\__loadI64($l7 + 1360)));
if ((((namespace\__loadI64($l7 + 9848)) < 1))) { goto B4786; }
namespace\f64(($l7 + 9832) & 0xFFFFFFFF);
B4786:
namespace\f65(($l7 + 1336) & 0xFFFFFFFF, ($l7 + 9664) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 1352));
namespace\__storeI64($l7 + 9624, $l11);
namespace\__storeI64($l7 + 9616, (namespace\__loadI64($l7 + 1344)));
namespace\__storeI64($l7 + 9608, (namespace\__loadI64($l7 + 1336)));
if ((($l8 < 1))) { goto B4800; }
namespace\f64(($l7 + 9664) & 0xFFFFFFFF);
B4800:
F1086::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 9608) & 0xFFFFFFFF, $l6);
if ((($l11 < 1))) { goto B4806; }
namespace\f64(($l7 + 9608) & 0xFFFFFFFF);
B4806:
if (((namespace\__loadI328U($l7 + 8824)))) { goto B4769; }
namespace\__storeI64($l7 + 9503, 0);
namespace\__storeI64($l7 + 9496, 0);
goto B4770;
B4771:
if ((($l11 < 1))) { goto B4818; }
namespace\f64(($l7 + 9832) & 0xFFFFFFFF);
B4818:
namespace\__storeI64($l7 + 9503, 0);
namespace\__storeI64($l7 + 9496, 0);
B4770:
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
goto B4768;
B4769:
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
B4768:
F1056::run(($l7 + 10688) & 0xFFFFFFFF, ($l7 + 9776) & 0xFFFFFFFF, $l6);
if ((($l15 < 1))) { goto B4879; }
namespace\f64(($l7 + 9776) & 0xFFFFFFFF);
B4879:
if ((((namespace\__loadI328U($l7 + 10688)) === 1))) { goto B4884; }
$l6 = 0;
goto B3941;
B4884:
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
goto B3940;
B4065:
if ((($l8 < 1))) { goto B4942; }
namespace\f64(($l7 + 10112) & 0xFFFFFFFF);
B4942:
$l6 = $l12 & 1;
$l42 = $l9;
goto B3940;
B4000:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l9 = ((namespace\__shru64(50462976, ((($l2 << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
$l12 = 1;
continue 1;
}
B3941:
B3940:
if (((((((namespace\__loadI328U($l0)) + 4294967291) & 0xFFFFFFFF) & 255) < 2))) { goto B1071; }
goto B1070;
B1205:
F1067::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6, 50.0);
namespace\__storeI64($l7 + 8400, (namespace\__loadI64($l7 + 5272)));
namespace\__storeI64($l7 + 8392, (namespace\__loadI64($l7 + 5264)));
namespace\__storeI64($l7 + 8384, (namespace\__loadI64($l7 + 5256)));
namespace\__storeI64($l7 + 8408, (namespace\__loadI64($l7 + 5280)));
namespace\__storeI64($l7 + 8416, (namespace\__loadI64($l7 + 5288)));
namespace\__storeI64($l7 + 8424, (namespace\__loadI64($l7 + 5296)));
namespace\__copy($__bloodpdfEngineM, ($l0 + 1136) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF, 48);
$l9 = 1;
goto B99;
B1204:
$l9 = 0;
$l4 = (namespace\f63(1218968, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
namespace\__storeI328($l0 + 3089, (($l4 < 4)) ? $l4 : 4);
$l9 = 1;
goto B99;
B1203:
F1080::run(($l7 + 1152) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI64($l7 + 1152)) !== 1))) { goto B99; }
namespace\__storeI64($l0 + 2920, (namespace\__loadI64($l7 + 1160)));
$l9 = 1;
goto B99;
B1202:
$t1366 = (namespace\f63(1219232, $l4));
if ($t1366 === 0) { goto B1059; } elseif ($t1366 === 1) { goto B1060; } elseif ($t1366 === 2) { goto B1061; } elseif ($t1366 === 3) { goto B1062; } elseif ($t1366 === 4) { goto B1063; } elseif ($t1366 === 5) { goto B1064; } else { goto B99; }
B1201:
$t1368 = (namespace\f63(1220000, $l4));
if ($t1368 === 0) { goto B1053; } elseif ($t1368 === 1) { goto B1054; } elseif ($t1368 === 2) { goto B1055; } elseif ($t1368 === 3) { goto B1056; } elseif ($t1368 === 4) { goto B1057; } elseif ($t1368 === 5) { goto B1058; } else { goto B99; }
B1200:
$l4 = (F1087::run($l4)) & 255;
if ((($l4 === 10))) { goto B99; }
namespace\__storeI328($l0 + 3090, $l4);
$l9 = 1;
goto B99;
B1199:
$l2 = (namespace\f343($l4, 1219112));
$l4 = (namespace\f343($l4, 1220968)) & 1;
namespace\__storeI328($l0 + 3093, ($l2 & 1) ? (($l4) ? 3 : 1) : (($l4) ? 2 : 0));
$l9 = 1;
goto B99;
B1198:
if (((((namespace\f343($l3, 1233864)) & 1) === 0))) { goto B5022; }
F1024::run(($l7 + 8384) & 0xFFFFFFFF, $l3, 47);
$l11 = 4;
$l8 = (namespace\__loadI64($l7 + 8392));
if ((!((4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B5028; }
$t1377 = namespace\__loadI32($l7 + 8384);
$t1378 = namespace\__loadI64($l7 + 8400);
namespace\f346($t1377, $l8, $t1378);
goto B99;
B5028:
if (((((int)(($l8 === 0))) === 0))) { goto B5039; }
$l15 = 0;
$l4 = 0;
$l2 = 1054502;
$l9 = 0;
goto B5038;
B5039:
$t1380 = namespace\__loadI32($l7 + 8384);
namespace\f65(($l7 + 1064) & 0xFFFFFFFF, $t1380);
$l4 = (int)(($l8 !== 1));
$l15 = (namespace\__loadI64($l7 + 1080));
$l11 = (namespace\__loadI64($l7 + 1072));
$l9 = (namespace\__loadI32($l7 + 1068));
$l2 = (namespace\__loadI32($l7 + 1064));
B5038:
namespace\__storeI64($l7 + 8840, $l15);
namespace\__storeI64($l7 + 8832, $l11);
namespace\__storeI32($l7 + 8828, $l9);
namespace\__storeI32($l7 + 8824, $l2);
if ((($l4 === 0))) { goto B5065; }
$t1386 = namespace\__loadI32($l7 + 8384);
namespace\f65(($l7 + 1040) & 0xFFFFFFFF, ($t1386 + 24) & 0xFFFFFFFF);
namespace\__storeI64($l7 + 10016, (namespace\__loadI64($l7 + 1056)));
namespace\__storeI64($l7 + 10008, (namespace\__loadI64($l7 + 1048)));
namespace\__storeI64($l7 + 10000, (namespace\__loadI64($l7 + 1040)));
goto B5064;
B5065:
if (((((F1088::run(($l7 + 8824) & 0xFFFFFFFF)) & 1) === 0))) { goto B5078; }
$l11 = (namespace\__loadI64($l7 + 8840));
namespace\__storeI64($l7 + 10016, $l11);
namespace\__storeI64($l7 + 10008, (namespace\__loadI64($l7 + 8832)));
namespace\__storeI64($l7 + 10000, (namespace\__loadI64($l7 + 8824)));
if ((($l11 > 0))) { goto B5089; }
if ((($l11 !== -5764607523034234880))) { goto B5064; }
B5089:
namespace\f73(($l7 + 10000) & 0xFFFFFFFF);
goto B5064;
B5078:
namespace\__store24($l7 + 10000, 0, 4, 1054502);
B5064:
namespace\__storeI64($l7 + 9240, (namespace\__loadI64($l7 + 10016)));
namespace\__storeI64($l7 + 9232, (namespace\__loadI64($l7 + 10008)));
namespace\__storeI64($l7 + 9224, (namespace\__loadI64($l7 + 10000)));
if (((($l8 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B5110; }
$t1401 = namespace\__loadI32($l7 + 8384);
namespace\f65(($l7 + 1016) & 0xFFFFFFFF, ($t1401 + 48) & 0xFFFFFFFF);
namespace\__storeI64($l7 + 9960, (namespace\__loadI64($l7 + 1032)));
namespace\__storeI64($l7 + 9952, (namespace\__loadI64($l7 + 1024)));
namespace\__storeI64($l7 + 9944, (namespace\__loadI64($l7 + 1016)));
goto B5109;
B5110:
if (((((F1088::run(($l7 + 8824) & 0xFFFFFFFF)) & 1) === 0))) { goto B5123; }
$l11 = (namespace\__loadI64($l7 + 8840));
namespace\__storeI64($l7 + 9960, $l11);
namespace\__storeI64($l7 + 9952, (namespace\__loadI64($l7 + 8832)));
namespace\__storeI64($l7 + 9944, (namespace\__loadI64($l7 + 8824)));
if ((($l11 > 0))) { goto B5134; }
if ((($l11 !== -5764607523034234880))) { goto B5109; }
B5134:
namespace\f73(($l7 + 9944) & 0xFFFFFFFF);
goto B5109;
B5123:
namespace\__store24($l7 + 9944, 0, 4, 1054502);
B5109:
namespace\__storeI64($l7 + 10296, (namespace\__loadI64($l7 + 9960)));
namespace\__storeI64($l7 + 10288, (namespace\__loadI64($l7 + 9952)));
namespace\__storeI64($l7 + 10280, (namespace\__loadI64($l7 + 9944)));
$l4 = (namespace\__loadI32($l7 + 8384));
if ((($l8 !== 4))) { goto B5157; }
namespace\f65(($l7 + 992) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
namespace\__storeI64($l7 + 9904, (namespace\__loadI64($l7 + 1008)));
namespace\__storeI64($l7 + 9896, (namespace\__loadI64($l7 + 1000)));
namespace\__storeI64($l7 + 9888, (namespace\__loadI64($l7 + 992)));
$t1420 = namespace\__loadI64($l7 + 8400);
namespace\f346($l4, 4, $t1420);
goto B5156;
B5157:
$t1421 = namespace\__loadI64($l7 + 8400);
namespace\f346($l4, $l8, $t1421);
if (((((F1088::run(($l7 + 9224) & 0xFFFFFFFF)) & 1) === 0))) { goto B5173; }
$l8 = (namespace\__loadI64($l7 + 9240));
namespace\__storeI64($l7 + 9904, $l8);
namespace\__storeI64($l7 + 9896, (namespace\__loadI64($l7 + 9232)));
namespace\__storeI64($l7 + 9888, (namespace\__loadI64($l7 + 9224)));
if ((($l8 > 0))) { goto B5184; }
if ((($l8 !== -5764607523034234880))) { goto B5156; }
B5184:
namespace\f73(($l7 + 9888) & 0xFFFFFFFF);
goto B5156;
B5173:
namespace\__store24($l7 + 9888, 0, 4, 1054502);
B5156:
namespace\__storeI64($l7 + 10240, (namespace\__loadI64($l7 + 9904)));
namespace\__storeI64($l7 + 10232, (namespace\__loadI64($l7 + 9896)));
namespace\__storeI64($l7 + 10224, (namespace\__loadI64($l7 + 9888)));
namespace\__storeI64($l7 + 10172, 0);
namespace\__storeI32($l7 + 10168, 1097744);
namespace\__storeI64($l7 + 10180, 0);
namespace\__storeI32($l7 + 10188, 0);
namespace\f192(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 10168) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 8840)) < 1))) { goto B5209; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B5209:
namespace\f187(($l7 + 10168) & 0xFFFFFFFF, 1094293, 3, 4054531921);
namespace\f192(($l7 + 10280) & 0xFFFFFFFF, ($l7 + 10168) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B5217; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B5217:
F1089::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 10168) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10184)) < 1))) { goto B5224; }
namespace\f64(($l7 + 10168) & 0xFFFFFFFF);
B5224:
$l4 = ($l0 + 512) & 0xFFFFFFFF;
F1090::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l7 + 5256) & 0xFFFFFFFF, 88);
namespace\__storeI64($l7 + 10116, 0);
namespace\__storeI32($l7 + 10112, 1097744);
namespace\__storeI64($l7 + 10124, 0);
namespace\__storeI32($l7 + 10132, 0);
namespace\f192(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B5238; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B5238:
namespace\f187(($l7 + 10112) & 0xFFFFFFFF, 1094293, 3, 4054531921);
namespace\f192(($l7 + 10224) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10240)) < 1))) { goto B5246; }
namespace\f64(($l7 + 10224) & 0xFFFFFFFF);
B5246:
F1089::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10128)) < 1))) { goto B5253; }
namespace\f64(($l7 + 10112) & 0xFFFFFFFF);
B5253:
$l4 = ($l0 + 424) & 0xFFFFFFFF;
F1090::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l7 + 5256) & 0xFFFFFFFF, 88);
if ((((namespace\__loadI64($l0 + 2208)) < 1))) { goto B5262; }
namespace\f64(($l0 + 2192) & 0xFFFFFFFF);
B5262:
namespace\__storeI64($l0 + 2196, 0);
namespace\__storeI32($l0 + 2192, 1097744);
namespace\__storeI64($l0 + 2204, 0);
namespace\__storeI32($l0 + 2212, 0);
goto B694;
B5022:
namespace\f65(($l7 + 1112) & 0xFFFFFFFF, $l3);
namespace\__storeI64($l7 + 10072, (namespace\__loadI64($l7 + 1128)));
namespace\__storeI64($l7 + 10064, (namespace\__loadI64($l7 + 1120)));
namespace\__storeI64($l7 + 10056, (namespace\__loadI64($l7 + 1112)));
if (((((int)((((F1029::run(($l7 + 10056) & 0xFFFFFFFF)) & 255) === 0))) === 0))) { goto B5282; }
F884::run(($l7 + 1088) & 0xFFFFFFFF, ($l7 + 10056) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1104));
namespace\__storeI64($l7 + 9848, $l8);
namespace\__storeI64($l7 + 9840, (namespace\__loadI64($l7 + 1096)));
namespace\__storeI64($l7 + 9832, (namespace\__loadI64($l7 + 1088)));
$l4 = (namespace\f66(($l7 + 9832) & 0xFFFFFFFF, 1233792));
if ((($l8 < 1))) { goto B5296; }
namespace\f64(($l7 + 9832) & 0xFFFFFFFF);
B5296:
if (((($l4 & 1) === 0))) { goto B5281; }
B5282:
F1089::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 10056) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10072)) < 1))) { goto B5305; }
namespace\f64(($l7 + 10056) & 0xFFFFFFFF);
B5305:
$l4 = ($l0 + 512) & 0xFFFFFFFF;
F1090::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l7 + 5256) & 0xFFFFFFFF, 88);
F1090::run(($l0 + 424) & 0xFFFFFFFF);
namespace\__storeI64($l0 + 428, 0);
namespace\__storeI32($l0 + 424, 1097744);
namespace\__storeI64($l0 + 436, 0);
namespace\__storeI32($l0 + 444, 0);
namespace\__storeI64($l0 + 452, 0);
namespace\__storeI32($l0 + 448, 1097744);
namespace\__storeI64($l0 + 460, 0);
namespace\__storeI32($l0 + 468, 0);
namespace\__storeI64($l0 + 476, 0);
namespace\__storeI32($l0 + 472, 1097744);
namespace\__storeI64($l0 + 484, 0);
namespace\__storeI64($l0 + 492, 0);
namespace\__storeI64($l0 + 500, 1);
if ((((namespace\__loadI64($l0 + 2208)) < 1))) { goto B5328; }
namespace\f64(($l0 + 2192) & 0xFFFFFFFF);
B5328:
namespace\__storeI64($l0 + 2196, 0);
namespace\__storeI32($l0 + 2192, 1097744);
namespace\__storeI64($l0 + 2204, 0);
namespace\__storeI32($l0 + 2212, 0);
goto B694;
B5281:
namespace\__storeI64($l7 + 9792, (namespace\__loadI64($l7 + 10072)));
namespace\__storeI64($l7 + 9784, (namespace\__loadI64($l7 + 10064)));
namespace\__storeI64($l7 + 9776, (namespace\__loadI64($l7 + 10056)));
$l4 = ($l0 + 2192) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2208)) < 1))) { goto B5347; }
namespace\f64($l4);
B5347:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9792)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9784)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9776)));
F1090::run(($l0 + 512) & 0xFFFFFFFF);
namespace\__storeI64($l0 + 516, 0);
namespace\__storeI32($l0 + 512, 1097744);
namespace\__storeI64($l0 + 524, 0);
namespace\__storeI32($l0 + 532, 0);
namespace\__storeI64($l0 + 540, 0);
namespace\__storeI32($l0 + 536, 1097744);
namespace\__storeI64($l0 + 548, 0);
namespace\__storeI32($l0 + 556, 0);
namespace\__storeI64($l0 + 564, 0);
namespace\__storeI32($l0 + 560, 1097744);
namespace\__storeI64($l0 + 572, 0);
namespace\__storeI64($l0 + 580, 0);
namespace\__storeI64($l0 + 588, 1);
F1090::run(($l0 + 424) & 0xFFFFFFFF);
namespace\__storeI64($l0 + 428, 0);
namespace\__storeI32($l0 + 424, 1097744);
namespace\__storeI64($l0 + 436, 0);
namespace\__storeI32($l0 + 444, 0);
namespace\__storeI64($l0 + 452, 0);
namespace\__storeI32($l0 + 448, 1097744);
namespace\__storeI64($l0 + 460, 0);
namespace\__storeI32($l0 + 468, 0);
namespace\__storeI64($l0 + 476, 0);
namespace\__storeI32($l0 + 472, 1097744);
namespace\__storeI64($l0 + 484, 0);
namespace\__storeI64($l0 + 492, 0);
namespace\__storeI64($l0 + 500, 1);
goto B694;
B1197:
namespace\__storeI64($l7 + 8384, 0);
namespace\__storeI64($l7 + 8392, 0);
namespace\__storeI64($l7 + 8400, 0);
namespace\f65(($l7 + 968) & 0xFFFFFFFF, $l3);
$l15 = (namespace\__loadI64($l7 + 984));
namespace\__storeI64($l7 + 8840, $l15);
$l16 = (namespace\__loadI64($l7 + 976));
namespace\__storeI64($l7 + 8832, $l16);
namespace\__storeI64($l7 + 8824, (namespace\__loadI64($l7 + 968)));
F884::run(($l7 + 944) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 960));
namespace\__storeI64($l7 + 10296, $l8);
$l11 = (namespace\__loadI64($l7 + 952));
namespace\__storeI64($l7 + 10288, $l11);
namespace\__storeI32($l7 + 10284, (namespace\__loadI32($l7 + 948)));
$l2 = (namespace\__loadI32($l7 + 944));
namespace\__storeI32($l7 + 10280, $l2);
$l4 = 0;
$l9 = (int)(($l8 < -6917529027641081856));
if ((((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l11) !== 4))) { goto B5414; }
$l4 = (int)(((namespace\__loadI32((($l9) ? (($l7 + 10280) & 0xFFFFFFFF) : $l2))) === 1701736302));
B5414:
if ((($l8 < 1))) { goto B5421; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B5421:
if ((($l4 === 0))) { goto B5429; }
if ((($l15 < 1))) { goto B5432; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B5432:
namespace\__zero24($l7 + 4352);
goto B5428;
B5429:
$l8 = 0;
$l11 = (($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $l16;
if ((($l11 !== 0))) { goto B5443; }
$l8 = 0;
$l4 = 0;
if ((($l15 < 1))) { goto B5427; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
$l8 = 0;
goto B5427;
B5443:
$l9 = ($l7 + 5264) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B5463; }
$t1484 = namespace\__loadI32($l7 + 8824);
$l15 = (namespace\__loadI64($l7 + 8840));
$l4 = (((($l15 < -6917529027641081856)) ? (($l7 + 8824) & 0xFFFFFFFF) : $t1484) + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = (namespace\__loadI328U($l4));
if ((($l2 === 34))) { goto B5462; }
if ((($l2 === 39))) { goto B5462; }
if ((($l2 > 32))) { goto B5461; }
if (((((((namespace\__shru64(4294981120, $l2)) & 0xFFFFFFFF)) & 1) === 0))) { goto B5461; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
B5463:
if ((((namespace\__loadI64($l7 + 8840)) < 1))) { goto B5483; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B5483:
$l4 = (namespace\__loadI32($l7 + 8384));
$l8 = (namespace\__loadI64($l7 + 8392));
if ((($l8 === 0))) { goto B5460; }
if (((((F1091::run($l4, $l8)) & 1) === 0))) { goto B5460; }
namespace\__storeI64($l7 + 4368, (namespace\__loadI64($l7 + 8400)));
namespace\__storeI64($l7 + 4360, (namespace\__loadI64($l7 + 8392)));
namespace\__storeI64($l7 + 4352, (namespace\__loadI64($l7 + 8384)));
goto B5428;
B5462:
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l8 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 !== $l8))) { goto B5511; }
$l8 = $l11;
goto B5459;
B5511:
if ((((namespace\__loadI328U($l4)) === $l2))) { goto B5459; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B5461:
if ((($l15 < 1))) { goto B5456; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
goto B5456;
B5460:
$l11 = (namespace\__loadI64($l7 + 8400));
goto B5426;
B5459:
namespace\f67(($l7 + 920) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF, $l15, $l8);
namespace\__storeI64($l7 + 9240, (namespace\__loadI64($l7 + 936)));
namespace\__storeI64($l7 + 9232, (namespace\__loadI64($l7 + 928)));
namespace\__storeI64($l7 + 9224, (namespace\__loadI64($l7 + 920)));
F1092::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B5542; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B5542:
if ((((namespace\__loadI328U($l7 + 5256)) === 0))) { goto B5548; }
$l8 = namespace\__add64($l8, (((int)((($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))))));
$l4 = (namespace\f74(($l7 + 8384) & 0xFFFFFFFF, 24, 4018314813));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l4, (namespace\__loadI64($l9)));
continue 1;
B5548:
break;
}
if ((((namespace\__loadI64($l7 + 8840)) < 1))) { goto B5456; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B5456:
$l11 = (namespace\__loadI64($l7 + 8400));
$l8 = (namespace\__loadI64($l7 + 8392));
$l4 = (namespace\__loadI32($l7 + 8384));
goto B5426;
B5428:
$t1522 = namespace\__loadI32($l0 + 2168);
$t1523 = namespace\__loadI64($l0 + 2176);
$t1524 = namespace\__loadI64($l0 + 2184);
F1078::run($t1522, $t1523, $t1524);
namespace\__storeI64($l0 + 2184, (namespace\__loadI64($l7 + 4368)));
namespace\__storeI64($l0 + 2176, (namespace\__loadI64($l7 + 4360)));
namespace\__storeI64($l0 + 2168, (namespace\__loadI64($l7 + 4352)));
$l9 = 1;
goto B99;
B5427:
$l11 = 0;
B5426:
F1078::run($l4, $l8, $l11);
$l9 = 0;
goto B99;
B1196:
F1093::run(($l0 + 512) & 0xFFFFFFFF, $l3);
$l9 = 1;
goto B99;
B1195:
F1094::run(($l0 + 512) & 0xFFFFFFFF, $l3);
$l9 = 1;
goto B99;
B1194:
F1093::run(($l0 + 424) & 0xFFFFFFFF, $l3);
$l9 = 1;
goto B99;
B1193:
F1094::run(($l0 + 424) & 0xFFFFFFFF, $l3);
$l9 = 1;
goto B99;
B1192:
$l8 = (F1029::run($l4));
if (((($l8 & 255) !== 1))) { goto B99; }
namespace\__storeI6432($l0 + 2992, (($l8 >> 32) & 4294967295));
$l9 = 1;
goto B99;
B1191:
$l12 = ($l0 + 1328) & 0xFFFFFFFF;
F925::run($l12, 1220632);
$t1531 = (namespace\f63(1220656, $l4));
if ($t1531 === 0) { goto B5626; } elseif ($t1531 === 1) { goto B5625; } elseif ($t1531 === 2) { goto B5624; } else { goto B5623; }
B5626:
namespace\__storeI64($l0 + 2864, 0);
namespace\__storeI64($l0 + 2856, 0);
namespace\__storeI64($l0 + 2024, 0);
namespace\__storeI64($l0 + 2032, 0);
namespace\__storeI328($l0 + 2040, 0);
goto B1138;
B5625:
namespace\__storeI64($l0 + 2864, 4607182418800017408);
namespace\__storeI64($l0 + 2856, 4607182418800017408);
namespace\__storeI64($l0 + 2024, 0);
namespace\__storeI64($l0 + 2032, 0);
namespace\__storeI328($l0 + 2040, 0);
goto B1138;
B5624:
namespace\__storeI64($l0 + 2864, 4607182418800017408);
namespace\__storeI64($l0 + 2856, 0);
namespace\__storeI64($l0 + 2024, 0);
namespace\__storeI64($l0 + 2032, 0);
namespace\__storeI328($l0 + 2040, 0);
goto B1138;
B5623:
namespace\f931(($l7 + 8384) & 0xFFFFFFFF, $l3);
$l16 = (namespace\__loadI64($l7 + 8392));
if ((namespace\__ltu64(-4, ((\is_int($v64 = $l16 + -4) ? $v64 : namespace\__add64($l16, -4)))))) { goto B5653; }
$t1534 = namespace\__loadI32($l7 + 8384);
$t1535 = namespace\__loadI64($l7 + 8400);
namespace\f346($t1534, $l16, $t1535);
goto B1183;
B5653:
namespace\__zero24($l7 + 8824);
namespace\__storeI64($l7 + 9228, 0);
namespace\__storeI32($l7 + 9224, 1097744);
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
if ((($l16 === $l8))) { goto B5689; }
F884::run(($l7 + 896) & 0xFFFFFFFF, $l4);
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
if ((((3 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B5684; }
$l9 = ($l10) ? (($l7 + 10280) & 0xFFFFFFFF) : $l9;
$t1544 = ($l15 & 0xFFFFFFFF);
if ($t1544 === 0) { goto B5688; } elseif ($t1544 === 1) { goto B5684; } elseif ($t1544 === 2) { goto B5684; } elseif ($t1544 === 3) { goto B5687; } else { goto B5688; }
B5689:
namespace\f346($l1, $l16, $l70);
$l8 = (namespace\__loadI64($l7 + 8832));
$l4 = (int)(($l8 !== 0));
if (($l4)) { goto B5685; }
if (($l14 & 255)) { goto B5685; }
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B5721; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B5721:
if ((((namespace\__loadI64($l7 + 8840)) === 0))) { goto B1183; }
namespace\f85((namespace\__loadI6432U($l7 + 8824)));
goto B1183;
B5688:
if ((((namespace\__loadI32($l9)) === 1869903201))) { goto B5686; }
goto B5684;
B5687:
if (((namespace\f21($l9, 1051173, 7)))) { goto B5684; }
B5686:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if (((($l14 & 255) === 0))) { goto B5744; }
if ((($l11 < 1))) { goto B5747; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B5747:
namespace\f346($l1, $l16, $l70);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B5753; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B5753:
if ((((namespace\__loadI64($l7 + 8840)) === 0))) { goto B1183; }
namespace\f85((namespace\__loadI6432U($l7 + 8824)));
goto B1183;
B5744:
$l4 = (int)(((namespace\__loadI64($l7 + 8832)) !== 0));
$l3 = 0;
if ((($l63 !== 7))) { goto B5769; }
$l3 = ((namespace\f21($l9, 1051173, 7))) ? 0 : 9;
B5769:
$l2 = $l4 | $l2;
$l21 = 0.0;
$l14 = 1;
$l19 = 0.0;
if ((($l11 < 1))) { continue 2; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
$l19 = 0.0;
continue 2;
B5685:
if (($l4)) { goto B5788; }
namespace\__storeI64($l0 + 2856, 4607182418800017408);
$l11 = (namespace\__loadI64($l7 + 8840));
goto B5787;
B5788:
$l4 = (namespace\__loadI32($l7 + 8824));
namespace\__storeF64($l0 + 2856, (namespace\__loadF64($l4)));
$l11 = (namespace\__loadI64($l7 + 8840));
if ((($l8 === 1))) { goto B5787; }
$l20 = (namespace\__loadF64((($l4 + 8) & 0xFFFFFFFF)));
if (((((int)(($l11 === 0))) === 0))) { goto B5786; }
goto B5785;
B5787:
if (((((int)(($l11 === 0))) === 0))) { goto B5810; }
$l20 = 1.0;
goto B5785;
B5810:
$l20 = 1.0;
$l4 = (namespace\__loadI32($l7 + 8824));
B5786:
namespace\f85($l4);
B5785:
namespace\__storeF64($l0 + 2864, $l20);
if (($l14 & 255)) { goto B5824; }
$l19 = 0.0;
$l3 = 2;
$l21 = 0.0;
goto B5823;
B5824:
namespace\__storeI32($l7 + 5259, (namespace\__loadI32($l7 + 10171)));
namespace\__storeI32($l7 + 5256, (namespace\__loadI32($l7 + 10168)));
B5823:
namespace\__storeI328($l0 + 2040, $l3);
namespace\__storeF64($l0 + 2032, $l19);
namespace\__storeF64($l0 + 2024, $l21);
namespace\__storeI32($l0 + 2041, (namespace\__loadI32($l7 + 5256)));
namespace\__storeI32($l0 + 2044, (namespace\__loadI32($l7 + 5259)));
$l8 = (namespace\__loadI64($l7 + 9240));
$t1584 = namespace\__loadI64($l7 + 9232);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t1584) === 0))) { goto B5844; }
F929::run($l12, 1220632, ($l7 + 9224) & 0xFFFFFFFF, $l6);
if ((($l8 < 1))) { goto B1138; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
goto B1138;
B5844:
if ((($l8 < 1))) { goto B1138; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
goto B1138;
B5684:
F887::run(($l7 + 880) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 888));
$l15 = (namespace\__loadI64($l7 + 880));
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B5866; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B5866:
$l63 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((($l15 !== 1))) { goto B5681; }
$l20 = \unpack('e', \pack('q', $l11))[1];
if (((((((int)(($l20 < (0.0)))) | $l2) & 1) === 0))) { goto B5875; }
namespace\f346($l1, $l16, $l70);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B5880; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B5880:
if ((((namespace\__loadI64($l7 + 8840)) === 0))) { goto B1183; }
namespace\f85((namespace\__loadI6432U($l7 + 8824)));
goto B1183;
B5875:
$t1599 = namespace\__loadI64($l7 + 8832);
if ((((1 ^ \PHP_INT_MIN) < ($t1599 ^ \PHP_INT_MIN)))) { goto B5893; }
namespace\__storeI64((namespace\f74(($l7 + 8824) & 0xFFFFFFFF, 8, 1969480345)), $l11);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = 0;
continue 1;
B5893:
break;
}
if (($l14 & 255)) { goto B5906; }
$l21 = 0.0;
$l14 = 1;
$l19 = 0.0;
$l3 = 1;
$l8 = $l63;
$l2 = 1;
if ((($l20 == (0.0)))) { continue 1; }
namespace\f346($l1, $l16, $l70);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B5918; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B5918:
if ((((namespace\__loadI64($l7 + 8840)) === 0))) { goto B1183; }
namespace\f85((namespace\__loadI6432U($l7 + 8824)));
goto B1183;
B5906:
namespace\f346($l1, $l16, $l70);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B5932; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B5932:
if ((((namespace\__loadI64($l7 + 8840)) === 0))) { goto B1183; }
namespace\f85((namespace\__loadI6432U($l7 + 8824)));
goto B1183;
B5681:
F1055::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6, 1);
if ((((namespace\__loadI328U($l7 + 5256)) === 1))) { goto B5946; }
namespace\f346($l1, $l16, $l70);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B5951; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B5951:
if ((((namespace\__loadI64($l7 + 8840)) === 0))) { goto B1183; }
namespace\f85((namespace\__loadI6432U($l7 + 8824)));
goto B1183;
B5946:
namespace\__storeI32($l7 + 10112, (namespace\__loadI32($l17)));
namespace\__storeI32($l7 + 10115, (namespace\__loadI32($l17 + 3)));
if (((($l14 & 255) === 0))) { goto B5968; }
namespace\f346($l1, $l16, $l70);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B5972; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B5972:
if ((((namespace\__loadI64($l7 + 8840)) === 0))) { goto B1183; }
namespace\f85((namespace\__loadI6432U($l7 + 8824)));
goto B1183;
B5968:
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
if ((($l8 > 0))) { goto B6005; }
if ((($l8 !== -5764607523034234880))) { goto B6004; }
B6005:
namespace\f73(($l7 + 10224) & 0xFFFFFFFF);
B6004:
$l4 = (int)(($l11 !== 0));
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B6014; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B6014:
$l2 = $l4 | $l2;
namespace\__storeI64($l7 + 9240, (namespace\__loadI64($l7 + 10240)));
namespace\__storeI64($l7 + 9232, (namespace\__loadI64($l7 + 10232)));
namespace\__storeI64($l7 + 9224, (namespace\__loadI64($l7 + 10224)));
$l14 = 1;
$l8 = $l63;
continue 1;
}
B1190:
$t1645 = namespace\__loadI328U($l0 + 3074);
$l4 = (F882::run($l4)) & 255;
namespace\__storeI328($l0 + 3074, (($l4 === 9)) ? $t1645 : $l4);
$l9 = 1;
goto B99;
B1189:
$t1647 = namespace\__loadI328U($l0 + 3073);
$l4 = (F1095::run($l4)) & 255;
namespace\__storeI328($l0 + 3073, (($l4 === 8)) ? $t1647 : $l4);
$l9 = 1;
goto B99;
B1188:
$l4 = (F61::run($l4)) & 255;
if ((($l4 === 12))) { goto B99; }
namespace\__storeI328($l0 + 3072, $l4);
$l9 = 1;
goto B99;
B1187:
namespace\f931(($l7 + 4584) & 0xFFFFFFFF, $l4);
$l10 = (namespace\__loadI32($l7 + 4584));
$l11 = (namespace\__loadI64($l7 + 4592));
if ((namespace\__ltu64(((\is_int($v64 = $l11 + -3) ? $v64 : namespace\__add64($l11, -3))), -2))) { goto B1043; }
$l12 = 0;
$l8 = 0;
$l16 = (namespace\__loadI64($l7 + 4600));
$l1 = 0;
$l2 = 0;
$l9 = 0;
goto B1044;
B1186:
$t1656 = (namespace\f63(1219040, $l4));
if ($t1656 === 0) { goto B1040; } elseif ($t1656 === 1) { goto B1041; } elseif ($t1656 === 2) { goto B1042; } else { goto B99; }
B1185:
$t1658 = (namespace\f63(1219544, $l4));
if ($t1658 === 0) { goto B1036; } elseif ($t1658 === 1) { goto B1037; } elseif ($t1658 === 2) { goto B1038; } elseif ($t1658 === 3) { goto B1039; } else { goto B99; }
B1184:
namespace\f931(($l7 + 5256) & 0xFFFFFFFF, $l3);
$l16 = (namespace\__loadI64($l7 + 5264));
if ((($l16 !== 0))) { goto B6079; }
$t1661 = namespace\__loadI32($l7 + 5256);
$t1662 = namespace\__loadI64($l7 + 5272);
namespace\f346($t1661, 0, $t1662);
goto B1183;
B6079:
namespace\__storeI64($l7 + 8388, 0);
namespace\__storeI32($l7 + 8384, 1097744);
namespace\__storeI64($l7 + 8396, 0);
namespace\__storeI32($l7 + 8404, 0);
namespace\__storeI64($l7 + 8828, 0);
namespace\__storeI32($l7 + 8824, 1097744);
namespace\__storeI64($l7 + 8836, 0);
namespace\__storeI32($l7 + 8844, 0);
namespace\__storeI64($l7 + 9228, 0);
namespace\__storeI32($l7 + 9224, 1097744);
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
if ((($l11 === 0))) { goto B6119; }
F884::run(($l7 + 840) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 856));
namespace\__storeI64($l7 + 10296, $l8);
$l15 = (namespace\__loadI64($l7 + 848));
namespace\__storeI64($l7 + 10288, $l15);
namespace\__storeI32($l7 + 10284, (namespace\__loadI32($l7 + 844)));
$l2 = (namespace\__loadI32($l7 + 840));
namespace\__storeI32($l7 + 10280, $l2);
$l9 = (int)(($l8 < -6917529027641081856));
$l15 = namespace\__add64((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l15), -6);
if ((((1 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B6134; }
$l2 = ($l9) ? (($l7 + 10280) & 0xFFFFFFFF) : $l2;
$t1671 = ($l15 & 0xFFFFFFFF);
if ($t1671 === 0) { goto B6140; } elseif ($t1671 === 1) { goto B6141; } else { goto B6140; }
B6141:
if (((namespace\f21($l2, 1059184, 7)))) { goto B6134; }
$l6 = 0;
if ((($l8 < 1))) { goto B6114; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
goto B6114;
B6140:
if ((((namespace\f21($l2, 1059198, 6)) === 0))) { goto B6115; }
B6134:
if (((((namespace\f66(($l7 + 10280) & 0xFFFFFFFF, 1240240)) & 1) === 0))) { goto B6158; }
if ((($l8 < 1))) { goto B6162; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B6162:
F1058::run(($l7 + 816) & 0xFFFFFFFF, $l4, 0);
$l8 = (namespace\__loadI64($l7 + 832));
namespace\__storeI64($l7 + 10240, $l8);
$l15 = (namespace\__loadI64($l7 + 824));
namespace\__storeI64($l7 + 10232, $l15);
namespace\__storeI64($l7 + 10224, (namespace\__loadI64($l7 + 816)));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l15) === 0))) { goto B6176; }
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B6179; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B6179:
namespace\__storeI64($l7 + 9240, (namespace\__loadI64($l7 + 10240)));
namespace\__storeI64($l7 + 9232, (namespace\__loadI64($l7 + 10232)));
namespace\__storeI64($l7 + 9224, (namespace\__loadI64($l7 + 10224)));
goto B6114;
B6176:
if ((($l8 < 1))) { goto B6193; }
namespace\f64(($l7 + 10224) & 0xFFFFFFFF);
B6193:
namespace\f346($l3, $l16, $l63);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B6199; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B6199:
if ((((namespace\__loadI64($l7 + 8840)) < 1))) { goto B6205; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B6205:
if ((((namespace\__loadI64($l7 + 8400)) < 1))) { goto B1183; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
goto B1183;
B6158:
F1070::run(($l7 + 10608) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI328U($l7 + 10608)) === 0))) { goto B6116; }
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B6221; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B6221:
if ((((namespace\__loadI64($l7 + 8400)) >= 1))) { goto B6118; }
goto B6117;
B6119:
namespace\f346($l3, $l16, $l63);
namespace\__storeI328($l0 + 3068, $l1);
$l4 = ($l0 + 1976) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1992)) < 1))) { goto B6235; }
namespace\f64($l4);
B6235:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 8400)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 8392)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 8384)));
$l4 = ($l0 + 2624) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2640)) < 1))) { goto B6248; }
namespace\f64($l4);
B6248:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 8840)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 8832)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 8824)));
$l9 = 1;
namespace\__storeI328($l0 + 3069, $l6 & 1);
$l4 = ($l0 + 2000) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2016)) < 1))) { goto B6263; }
namespace\f64($l4);
B6263:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9240)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9232)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9224)));
goto B99;
B6118:
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B6117:
namespace\__storeI64($l7 + 8400, (namespace\__loadI64($l12 + 16)));
namespace\__storeI64($l7 + 8392, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l7 + 8384, (namespace\__loadI64($l12)));
if ((((namespace\__loadI64($l7 + 8840)) < 1))) { goto B6285; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B6285:
namespace\__storeI64($l10, 0);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI32($l10 + 16, 0);
namespace\__storeI32($l7 + 8824, 1097744);
$l1 = 20;
goto B6114;
B6116:
$l1 = (F1096::run(($l7 + 10280) & 0xFFFFFFFF)) & 255;
if ((((namespace\__loadI64($l7 + 10296)) < 1))) { goto B6300; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B6300:
if ((($l1 === 21))) { goto B6306; }
if ((((namespace\__loadI64($l7 + 8400)) < 1))) { goto B6309; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B6309:
namespace\__storeI64($l14, 0);
namespace\__storeI64($l14 + 8, 0);
namespace\__storeI32($l14 + 16, 0);
namespace\__storeI32($l7 + 8384, 1097744);
if ((((namespace\__loadI64($l7 + 8840)) < 1))) { goto B6319; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B6319:
namespace\__storeI64($l10, 0);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI32($l10 + 16, 0);
namespace\__storeI32($l7 + 8824, 1097744);
goto B6114;
B6306:
if (((namespace\f343($l4, 1236072)) & 1)) { goto B6331; }
if ((((namespace\__loadI64($l7 + 8400)) < 1))) { goto B6335; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B6335:
namespace\__storeI64($l14, 0);
namespace\__storeI64($l14 + 8, 0);
namespace\__storeI32($l14 + 16, 0);
namespace\__storeI32($l7 + 8384, 1097744);
namespace\__storeI64($l7 + 10168, (namespace\__loadI64($l4)));
namespace\__storeI64($l7 + 10176, (namespace\__loadI64($l4 + 8)));
$l8 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 10184, $l8);
if ((($l8 > 0))) { goto B6353; }
if ((($l8 !== -5764607523034234880))) { goto B6352; }
B6353:
namespace\f73(($l7 + 10168) & 0xFFFFFFFF);
B6352:
if ((((namespace\__loadI64($l7 + 8840)) < 1))) { goto B6361; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B6361:
namespace\__storeI64($l7 + 8840, (namespace\__loadI64($l7 + 10184)));
namespace\__storeI64($l7 + 8832, (namespace\__loadI64($l7 + 10176)));
namespace\__storeI64($l7 + 8824, (namespace\__loadI64($l7 + 10168)));
$l1 = 4;
goto B6114;
B6331:
namespace\f346($l3, $l16, $l63);
if ((((namespace\__loadI64($l7 + 9240)) < 1))) { goto B6377; }
namespace\f64(($l7 + 9224) & 0xFFFFFFFF);
B6377:
if ((((namespace\__loadI64($l7 + 8840)) < 1))) { goto B6383; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B6383:
if ((((namespace\__loadI64($l7 + 8400)) < 1))) { goto B1183; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
goto B1183;
B6115:
$l6 = 1;
if ((($l8 < 1))) { goto B6114; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B6114:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B1183:
$l9 = 0;
goto B99;
B1182:
$t1752 = (namespace\f63(1220072, $l4));
if ($t1752 === 0) { goto B1034; } elseif ($t1752 === 1) { goto B1035; } else { goto B99; }
B1181:
F1070::run(($l7 + 4632) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI328U($l7 + 4632)) === 0))) { goto B1033; }
namespace\__storeI328($l0 + 3068, 20);
$l4 = ($l0 + 1976) & 0xFFFFFFFF;
$l2 = ($l7 + 4640) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1992)) >= 1))) { goto B1032; }
goto B1031;
B1180:
$t1758 = (namespace\f63(1218992, $l4));
if ($t1758 === 0) { goto B1027; } elseif ($t1758 === 1) { goto B1028; } elseif ($t1758 === 2) { goto B1029; } else { goto B99; }
B1179:
if ((($l11 !== 9))) { goto B1026; }
namespace\__storeI328($l0 + 3062, (int)(((namespace\f21($l14, 1055880, 9)) === 0)));
$l4 = 0;
goto B1025;
B1178:
$l9 = 0;
$l4 = (namespace\f63(1219448, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
namespace\__storeI328($l0 + 3106, (($l4 < 5)) ? $l4 : 5);
$l9 = 1;
goto B99;
B1177:
$t1764 = (namespace\f63(1219424, $l4));
if ($t1764 === 0) { goto B1022; } elseif ($t1764 === 1) { goto B1023; } else { goto B99; }
B1176:
$l9 = 0;
$l4 = (namespace\f63(1219088, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
namespace\__storeI328($l0 + 3098, (($l4 < 6)) ? $l4 : 6);
$l9 = 1;
goto B99;
B1175:
$t1768 = (namespace\f63(1219952, $l4));
if ($t1768 === 0) { goto B1019; } elseif ($t1768 === 1) { goto B1020; } else { goto B99; }
B1174:
if ((($l11 === 4))) { goto B1018; }
if ((($l11 !== 9))) { goto B1017; }
if (((namespace\f21($l14, 1051026, 9)))) { goto B1017; }
$l9 = 1;
namespace\__storeI328($l0 + 3100, 1);
namespace\__storeI64($l0 + 2936, 0);
namespace\__storeI64($l0 + 2944, 0);
goto B99;
B1173:
$l4 = (F1097::run($l4)) & 255;
if ((($l4 === 5))) { goto B99; }
namespace\__storeI328($l0 + 3099, $l4);
$l9 = 1;
goto B99;
B1172:
$t1775 = namespace\__loadI32($l0 + 3028);
$l8 = (F1098::run($l3, $t1775));
if (((($l8 & 255) !== 1))) { goto B99; }
$l9 = 1;
namespace\__storeI328($l0 + 3019, 1);
namespace\__storeI6432($l0 + 3020, (($l8 >> 8) & 72057594037927935));
goto B99;
B1171:
namespace\f931(($l7 + 8384) & 0xFFFFFFFF, $l3);
$l17 = (namespace\__loadI32($l7 + 8384));
$l63 = (namespace\__loadI64($l7 + 8392));
if ((($l63 !== 0))) { goto B6495; }
$t1781 = namespace\__loadI64($l7 + 8400);
namespace\f346($l17, 0, $t1781);
goto B99;
B6495:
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
if ((($l11 === 0))) { goto B6526; }
F884::run(($l7 + 768) & 0xFFFFFFFF, $l4);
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
if ((((8 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B6521; }
$t1789 = ($l15 & 0xFFFFFFFF);
if ($t1789 === 0) { goto B6522; } elseif ($t1789 === 1) { goto B6521; } elseif ($t1789 === 2) { goto B6521; } elseif ($t1789 === 3) { goto B6521; } elseif ($t1789 === 4) { goto B6523; } elseif ($t1789 === 5) { goto B6525; } elseif ($t1789 === 6) { goto B6521; } elseif ($t1789 === 7) { goto B6521; } elseif ($t1789 === 8) { goto B6524; } else { goto B6522; }
B6526:
namespace\f346($l17, $l63, $l70);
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
B6525:
if (((namespace\f21($l2, 1058268, 9)))) { goto B6521; }
$l3 = 1;
if ((($l8 < 1))) { goto B6519; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
goto B6519;
B6524:
if (((namespace\f21($l2, 1056750, 12)))) { goto B6521; }
$l14 = 1;
if ((($l8 < 1))) { goto B6519; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
goto B6519;
B6523:
if ((((namespace\__loadI64($l2)) !== 7308895159765530223))) { goto B6521; }
$l1 = 1;
if ((($l8 < 1))) { goto B6519; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
goto B6519;
B6522:
if ((((namespace\__loadI32($l2)) === 1701736302))) { goto B6520; }
B6521:
$l9 = (F1097::run(($l7 + 8824) & 0xFFFFFFFF)) & 255;
if ((($l9 === 5))) { goto B6594; }
if ((($l8 < 1))) { goto B6593; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
goto B6593;
B6594:
$l9 = 0;
if ((($l16 === 4))) { goto B6608; }
if ((($l16 !== 9))) { goto B6607; }
$l9 = (int)(((namespace\f21($l2, 1051026, 9)) === 0));
goto B6607;
B6608:
if ((((namespace\__loadI32($l2)) !== 1869903201))) { goto B6607; }
$l12 = 0;
$l20 = 0.0;
if ((($l8 < 1))) { goto B6606; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
goto B6606;
B6607:
if ((($l8 < 1))) { goto B6627; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B6627:
if ((($l9 === 0))) { goto B6605; }
$l20 = 0.0;
$l12 = 1;
B6606:
$l19 = 0.0;
goto B6519;
B6605:
$t1812 = namespace\__loadI32($l0 + 3028);
$l8 = (F1098::run($l4, $t1812));
if (((($l8 & 255) !== 1))) { goto B6640; }
$l13 = (((($l8 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
$l5 = 1;
goto B6519;
B6640:
F889::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B6651; }
$l20 = (namespace\__loadF64($l7 + 5272));
$l12 = 0;
$l19 = 0.0;
$t1819 = ((namespace\__loadI328U($l7 + 5280)) + 4294967295) & 0xFFFFFFFF;
if ($t1819 === 0) { goto B6659; } elseif ($t1819 === 1) { goto B6519; } else { goto B6651; }
B6659:
$l19 = (namespace\__loadF64($l7 + 5264));
$l20 = 0.0;
goto B6519;
B6651:
namespace\f346($l17, $l63, $l70);
goto B104;
B6593:
$l10 = $l9;
goto B6519;
B6520:
$l1 = 0;
if ((($l8 < 1))) { goto B6676; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B6676:
$l14 = 0;
$l3 = 0;
B6519:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B1170:
$l4 = (namespace\f63(1219304, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) <= namespace\__s32(4294967295)))) { goto B1014; }
namespace\__storeI328($l0 + 2568, 0);
namespace\__storeI64($l0 + 2560, 0);
namespace\__storeI64($l0 + 2552, 0);
namespace\__storeI328($l0 + 3058, (($l4 < 7)) ? $l4 : 7);
$l9 = 1;
goto B99;
B1169:
F887::run(($l7 + 752) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 752)) !== 1))) { goto B1013; }
$l8 = (namespace\__loadI64($l7 + 760));
if (((((int)(((\unpack('e', \pack('q', $l8))[1]) >= (0.0)))) === 0))) { goto B99; }
namespace\__storeI328($l0 + 3057, 0);
namespace\__storeI64($l0 + 2848, $l8);
goto B694;
B1168:
namespace\f931(($l7 + 4696) & 0xFFFFFFFF, $l4);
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
B1167:
$l9 = 0;
$l2 = (namespace\f63(1219664, $l4));
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < namespace\__s32(0)))) { goto B99; }
$l4 = 0;
$t1833 = $l2;
if ($t1833 === 0) { goto B1001; } elseif ($t1833 === 1) { goto B1002; } elseif ($t1833 === 2) { goto B1003; } elseif ($t1833 === 3) { goto B1004; } elseif ($t1833 === 4) { goto B1005; } elseif ($t1833 === 5) { goto B1006; } elseif ($t1833 === 6) { goto B1007; } elseif ($t1833 === 7) { goto B1008; } else { goto B1009; }
B1166:
$t1834 = namespace\__loadF64($l6);
$l9 = (F1028::run($l0, $l3, $t1834, $l6));
goto B99;
B1165:
F1099::run(($l7 + 5256) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B99; }
$l4 = (namespace\__loadI328U($l7 + 5264));
namespace\__storeF64($l0 + 2952, (namespace\__loadF64($l7 + 5272)));
namespace\__storeI328($l0 + 3049, $l4);
goto B694;
B1164:
if (((((namespace\f386(1219688, $l4)) & 1) === 0))) { goto B999; }
$t1842 = namespace\__loadI3216U($l1 + 3012);
namespace\__storeI3216($l0 + 3012, (F1023::run($l3, $t1842)));
goto B694;
B1163:
F1025::run(($l7 + 688) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI64($l7 + 688)) !== 1))) { goto B99; }
namespace\__storeI64($l0 + 2808, (namespace\__loadI64($l7 + 696)));
goto B694;
B1162:
F1027::run(($l7 + 4720) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI64($l7 + 4728)) === 0))) { goto B998; }
$t1849 = namespace\__loadI32($l0 + 1952);
$t1850 = namespace\__loadI64($l0 + 1960);
$t1851 = namespace\__loadI64($l0 + 1968);
namespace\f346($t1849, $t1850, $t1851);
namespace\__storeI64($l0 + 1968, (namespace\__loadI64($l7 + 4736)));
namespace\__storeI64($l0 + 1960, (namespace\__loadI64($l7 + 4728)));
namespace\__storeI64($l0 + 1952, (namespace\__loadI64($l7 + 4720)));
goto B694;
B1161:
$t1855 = namespace\__loadI3216U($l1 + 3012);
$l9 = (F1022::run($l0, $l3, $l6, $t1855));
goto B99;
B1160:
namespace\f931(($l7 + 8824) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 8840));
$l4 = (namespace\__loadI32($l7 + 8824));
$l11 = (namespace\__loadI64($l7 + 8832));
if (((($l11 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B6795; }
$l15 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 8400, $l15);
namespace\__storeI64($l7 + 8392, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 8384, (namespace\__loadI64($l4)));
if ((($l15 > 0))) { goto B6808; }
if ((($l15 !== -5764607523034234880))) { goto B6807; }
B6808:
namespace\f73(($l7 + 8384) & 0xFFFFFFFF);
B6807:
$l2 = ((($l7 + 10560) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
namespace\f187(($l7 + 8384) & 0xFFFFFFFF, 1094304, 1, 3247544739);
$l9 = ($l4 + 24) & 0xFFFFFFFF;
$t1866 = namespace\__loadI32($l9);
$l15 = (namespace\__loadI64((($l4 + 40) & 0xFFFFFFFF)));
$t1868 = $l9;
$l9 = (int)(($l15 < -6917529027641081856));
$t1869 = namespace\__loadI64((($l4 + 32) & 0xFFFFFFFF));
F92::run(($l7 + 8384) & 0xFFFFFFFF, ($l9) ? $t1868 : $t1866, ($l9) ? (((($l15 >> 56) & 255)) & 31) : $t1869, 3247544739);
namespace\f346($l4, $l11, $l8);
F1067::run(($l7 + 10560) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF, $l6, 50.0);
$l4 = ($l7 + 10560) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l7 + 8400)) < 1))) { goto B6794; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
goto B6794;
B6795:
$l2 = ((($l7 + 10512) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
namespace\f346($l4, $l11, $l8);
F1067::run(($l7 + 10512) & 0xFFFFFFFF, $l3, $l6, 50.0);
$l4 = ($l7 + 10512) & 0xFFFFFFFF;
B6794:
namespace\__storeI64($l7 + 5272, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l7 + 5264, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 5256, (namespace\__loadI64($l4)));
namespace\__storeI64($l7 + 5280, (namespace\__loadI64($l2)));
namespace\__storeI64($l7 + 5288, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l7 + 5296, (namespace\__loadI64($l2 + 16)));
namespace\__copy($__bloodpdfEngineM, ($l0 + 1184) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, 48);
goto B694;
B1159:
if ((($l11 === 4))) { goto B995; }
goto B994;
B1158:
$t1879 = namespace\__loadI32($l0 + 3028);
$t1880 = namespace\__loadI328U($l0 + 3119);
$l8 = (F1066::run($l3, $t1879, $t1880));
if (((($l8 & 255) !== 1))) { goto B99; }
namespace\__storeI6432($l0 + 3024, (($l8 >> 8) & 72057594037927935));
goto B694;
B1157:
F1086::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B99; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 4768) & 0xFFFFFFFF, ($l7 + 5264) & 0xFFFFFFFF, 64);
namespace\__copy($__bloodpdfEngineM, ($l0 + 760) & 0xFFFFFFFF, ($l7 + 4768) & 0xFFFFFFFF, 64);
goto B694;
B1156:
if (((namespace\f66($l4, 1219904)) & 1)) { goto B985; }
goto B984;
B1155:
if (((namespace\f885($l4, 1246968)) & 1)) { goto B958; }
F887::run(($l7 + 144) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 144)) !== 1))) { goto B99; }
$t1891 = namespace\__loadI64($l7 + 152);
namespace\__storeF64($l0 + 2792, (namespace\f374(\unpack('e', \pack('q', $t1891))[1], 0.0, 1.0)));
goto B694;
B1154:
namespace\f931(($l7 + 5088) & 0xFFFFFFFF, $l4);
$l4 = (namespace\__loadI32($l7 + 5088));
$l8 = (namespace\__loadI64($l7 + 5096));
if ((!namespace\__ltu64(((\is_int($v64 = $l8 + -3) ? $v64 : namespace\__add64($l8, -3))), -2))) { goto B954; }
$t1896 = namespace\__loadI64($l7 + 5104);
namespace\f346($l4, $l8, $t1896);
goto B99;
B1153:
$t1898 = (namespace\f63(1219376, $l4));
if ($t1898 === 0) { goto B952; } elseif ($t1898 === 1) { goto B953; } else { goto B99; }
B1152:
$l4 = (namespace\f63(1219352, $l4));
if ((($l11 === 12))) { goto B947; }
if ((($l11 === 19))) { goto B948; }
goto B946;
B1151:
if ((($l11 !== 7))) { goto B99; }
if (((namespace\f21($l14, 1059317, 7)))) { goto B99; }
B1150:
namespace\__storeI328($l0 + 3056, (int)(($l11 !== 4)));
goto B100;
B1149:
if (((namespace\f21($l14, 1060404, 13)))) { goto B99; }
namespace\__storeI328($l0 + 3054, 0);
goto B100;
B1148:
$t1908 = ((namespace\__loadI328U($l14)) + 4294967181) & 0xFFFFFFFF;
if ($t1908 === 0) { goto B6935; } elseif ($t1908 === 1) { goto B99; } elseif ($t1908 === 2) { goto B99; } elseif ($t1908 === 3) { goto B6936; } else { goto B99; }
B6936:
$l4 = (namespace\__loadI328U((($l14 + 9) & 0xFFFFFFFF)));
if ((($l4 === 108))) { goto B6933; }
if ((($l4 !== 114))) { goto B99; }
if ((((namespace\f21($l14, 1055610, 11)) === 0))) { goto B6934; }
goto B99;
B6935:
$l4 = (namespace\__loadI328U((($l14 + 9) & 0xFFFFFFFF)));
if ((($l4 === 108))) { goto B6932; }
if ((($l4 !== 114))) { goto B99; }
if (((namespace\f21($l14, 1055598, 11)))) { goto B99; }
B6934:
$l9 = 1;
namespace\__storeI328($l0 + 3054, 1);
goto B99;
B6933:
if (((namespace\f21($l14, 1053638, 11)))) { goto B99; }
goto B6931;
B6932:
if (((namespace\f21($l14, 1053626, 11)))) { goto B99; }
B6931:
namespace\__storeI328($l0 + 3054, 2);
goto B100;
B1147:
if (((((namespace\f386(1219808, $l4)) & 1) === 0))) { goto B99; }
if ((($l11 !== 9))) { goto B6982; }
$l4 = 1;
if ((((namespace\f21($l14, 1052236, 9)) === 0))) { goto B6981; }
if ((((namespace\f21($l14, 1055008, 9)) === 0))) { goto B6981; }
B6982:
$l4 = 0;
B6981:
namespace\__storeI328($l0 + 3042, $l4);
goto B100;
B1146:
if ((($l11 !== 4))) { goto B7001; }
if ((((namespace\__loadI32($l14)) === 1701736302))) { goto B7000; }
B7001:
if (((((namespace\f343($l4, 1221440)) & 1) === 0))) { goto B99; }
if ((($l11 !== 4))) { goto B6999; }
B7000:
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B6999; }
namespace\__storeI64($l7 + 3420, 0);
namespace\__storeI32($l7 + 3416, 1097744);
namespace\__storeI64($l7 + 3428, 0);
namespace\__storeI32($l7 + 3436, 0);
goto B6998;
B6999:
$l11 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l7 + 3432, $l11);
namespace\__storeI64($l7 + 3424, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l7 + 3416, (namespace\__loadI64($l3)));
if ((($l11 > 0))) { goto B7030; }
if ((($l11 !== -5764607523034234880))) { goto B6998; }
B7030:
namespace\f73(($l7 + 3416) & 0xFFFFFFFF);
B6998:
$l2 = ($l0 + 1856) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1872)) < 1))) { goto B7039; }
namespace\f64($l2);
B7039:
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l7 + 3432)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l7 + 3424)));
namespace\__storeI64($l2, (namespace\__loadI64($l7 + 3416)));
$l9 = 1;
if ((($l8 !== 4))) { goto B99; }
if ((((namespace\__loadI32($l10)) !== 1802723693))) { goto B99; }
namespace\__storeI328($l0 + 3042, (namespace\f343($l4, 1219880)) & 1);
goto B100;
B1145:
namespace\__zero24($l7 + 3512);
F1024::run(($l7 + 3488) & 0xFFFFFFFF, $l4, 44);
$l15 = (namespace\__loadI64($l7 + 3496));
$l8 = $l15;
$l10 = (namespace\__loadI32($l7 + 3488));
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B7071; }
namespace\f65(($l7 + 2992) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 3008));
namespace\__storeI64($l7 + 3192, $l11);
namespace\__storeI64($l7 + 3184, (namespace\__loadI64($l7 + 3000)));
namespace\__storeI64($l7 + 3176, (namespace\__loadI64($l7 + 2992)));
$l2 = (F1072::run(($l7 + 3176) & 0xFFFFFFFF)) & 255;
if ((($l11 < 1))) { goto B7086; }
namespace\f64(($l7 + 3176) & 0xFFFFFFFF);
B7086:
if ((($l2 === 16))) { goto B7091; }
namespace\__storeI328((namespace\f74(($l7 + 3512) & 0xFFFFFFFF, 1, 495802353)), $l2);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
B7091:
break;
}
$t1962 = namespace\__loadI64($l7 + 3504);
namespace\f346($l10, $l15, $t1962);
if ((((namespace\__loadI64($l7 + 3528)) === 0))) { goto B99; }
namespace\f85((namespace\__loadI6432U($l7 + 3512)));
goto B99;
B7071:
$t1966 = namespace\__loadI64($l7 + 3504);
namespace\f346($l10, $l15, $t1966);
if ((((namespace\__loadI64($l7 + 3520)) === 0))) { goto B7113; }
$l4 = ($l0 + 1832) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1848)) === 0))) { goto B7118; }
namespace\f85((namespace\__loadI6432U($l4)));
B7118:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 3528)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 3520)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 3512)));
goto B100;
B7113:
if ((((namespace\__loadI64($l7 + 3528)) === 0))) { goto B99; }
namespace\f85((namespace\__loadI6432U($l7 + 3512)));
goto B99;
B1144:
$t1978 = namespace\__loadI32($l0 + 3028);
F1073::run(($l7 + 3536) & 0xFFFFFFFF, $l3, $t1978, $l6);
if ((((namespace\__loadI328U($l7 + 3536)) === 0))) { goto B99; }
$l4 = ($l0 + 1808) & 0xFFFFFFFF;
$l2 = ($l7 + 3544) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1824)) === 0))) { goto B7147; }
namespace\f85((namespace\__loadI6432U($l4)));
B7147:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4, (namespace\__loadI64($l2)));
goto B100;
B1143:
if (((namespace\f21($l14, 1055886, 3)))) { goto B99; }
goto B1141;
B1142:
if ((((namespace\__loadI32($l14)) === 1701736302))) { goto B7167; }
if ((((namespace\__loadI32($l14)) === 1869903201))) { goto B1141; }
goto B99;
B7167:
namespace\__storeI328($l0 + 3123, 1);
goto B100;
B1141:
namespace\__storeI328($l0 + 3123, 0);
goto B100;
B1140:
$t1993 = namespace\__loadI32($l0 + 3028);
F1100::run(($l7 + 3568) & 0xFFFFFFFF, $l3, $t1993, $l6, 1);
if ((($l11 !== 4))) { goto B7185; }
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B7185; }
$l8 = (namespace\__loadI64($l7 + 3576));
goto B7184;
B7185:
$l8 = (namespace\__loadI64($l7 + 3576));
F1024::run(($l7 + 3200) & 0xFFFFFFFF, $l3, 44);
$t1999 = namespace\__loadI32($l7 + 3200);
$l11 = (namespace\__loadI64($l7 + 3208));
$t2001 = namespace\__loadI64($l7 + 3216);
namespace\f346($t1999, $l11, $t2001);
if ((($l8 === $l11))) { goto B7184; }
if ((((namespace\__loadI64($l7 + 3584)) === 0))) { goto B99; }
namespace\f85((namespace\__loadI6432U($l7 + 3568)));
goto B99;
B7184:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l10 = (namespace\__loadI32($l7 + 3568));
$l4 = ($l10 + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
if ((($l8 === 0))) { goto B7216; }
if (((namespace\__loadI328U((($l4 + 12) & 0xFFFFFFFF))) & 1)) { goto B7222; }
if ((((namespace\__loadF64($l4)) != (0.0)))) { goto B7222; }
$l2 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l4 = ($l4 + 40) & 0xFFFFFFFF;
if (((((int)(((namespace\__loadF64($l2)) < (0.0)))) === 0))) { continue 1; }
B7222:
break;
}
if ((((namespace\__loadI64($l7 + 3584)) === 0))) { goto B99; }
namespace\f85($l10);
goto B99;
B7216:
$l4 = ($l0 + 2648) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2664)) === 0))) { goto B7244; }
namespace\f85((namespace\__loadI6432U($l4)));
B7244:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 3584)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 3576)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 3568)));
goto B100;
B1139:
if ((($l11 !== 4))) { goto B7259; }
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B7259; }
if ((((namespace\__loadI64($l0 + 1896)) < 1))) { goto B7265; }
namespace\f64(($l0 + 1880) & 0xFFFFFFFF);
B7265:
namespace\__storeI64($l0 + 1884, 0);
namespace\__storeI32($l0 + 1880, 1097744);
namespace\__storeI64($l0 + 1892, 0);
namespace\__storeI32($l0 + 1900, 0);
$l9 = 1;
if ((((namespace\__loadI328U($l0 + 680)) !== 1))) { goto B7276; }
F137::run(($l0 + 680) & 0xFFFFFFFF);
B7276:
namespace\__storeI328($l0 + 3120, 1);
namespace\__storeI64($l0 + 2976, 4636737291354636288);
namespace\__storeI328($l0 + 680, 0);
goto B99;
B7259:
namespace\f931(($l7 + 9224) & 0xFFFFFFFF, $l3);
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
if ((($l8 === 0))) { goto B7304; }
if (($l9 & 1)) { goto B7310; }
$t2034 = namespace\__loadI32($l0 + 3028);
F1064::run(($l7 + 5256) & 0xFFFFFFFF, $l2, $t2034, $l6);
if (((namespace\__loadI328U($l7 + 5256)))) { goto B7315; }
$l9 = 0;
goto B7309;
B7315:
namespace\__copy($__bloodpdfEngineM, $l14, $l1, 72);
if ((((namespace\__loadI328U($l10)) !== 1))) { goto B7323; }
F137::run($l10);
B7323:
$l9 = 1;
namespace\__storeI328($l10, 1);
namespace\__copy($__bloodpdfEngineM, $l12, ($l7 + 8384) & 0xFFFFFFFF, 79);
goto B7309;
B7310:
$l11 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$t2040 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l11 < -6917529027641081856));
$l11 = namespace\__add64((($l9) ? (((($l11 >> 56) & 255)) & 31) : $t2040), -1);
if ((((3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B7303; }
$t2042 = ($l11 & 0xFFFFFFFF);
if ($t2042 === 0) { goto B7342; } elseif ($t2042 === 1) { goto B7303; } elseif ($t2042 === 2) { goto B7303; } elseif ($t2042 === 3) { goto B7343; } else { goto B7342; }
B7343:
$t2043 = namespace\__loadI32($l2);
if ((((namespace\__loadI32((($l9) ? $l2 : $t2043))) === 1819044198))) { goto B7341; }
goto B7303;
B7342:
$t2046 = namespace\__loadI32($l2);
if ((((namespace\__loadI328U((($l9) ? $l2 : $t2046))) !== 47))) { goto B7303; }
B7341:
$l9 = 1;
B7309:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
B7304:
namespace\f346($l17, $l16, $l15);
$l2 = 1;
if (($l9 & 1)) { goto B7302; }
if (((namespace\f343($l4, 1227624)) & 1)) { goto B7369; }
$l9 = 0;
if (((((namespace\f343($l4, 1236400)) & 1) === 0))) { goto B99; }
B7369:
if ((((namespace\__loadI328U($l10)) !== 1))) { goto B7378; }
F137::run($l10);
B7378:
namespace\__storeI328($l10, 0);
namespace\__storeI64($l7 + 8384, (namespace\__loadI64($l3)));
namespace\__storeI64($l7 + 8392, (namespace\__loadI64($l3 + 8)));
$l8 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l7 + 8400, $l8);
if ((($l8 > 0))) { goto B7393; }
if ((($l8 !== -5764607523034234880))) { goto B7392; }
B7393:
namespace\f73(($l7 + 8384) & 0xFFFFFFFF);
B7392:
$l4 = ($l0 + 1880) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1896)) < 1))) { goto B7402; }
namespace\f64($l4);
B7402:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 8400)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 8392)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 8384)));
goto B1138;
B7303:
namespace\f65(($l7 + 2944) & 0xFFFFFFFF, $l2);
$l63 = (namespace\__loadI64($l7 + 2944));
$l11 = (namespace\__loadI64($l7 + 2952));
$l8 = (namespace\__loadI64($l7 + 2960));
namespace\f346($l17, $l16, $l15);
namespace\__storeI64($l7 + 8400, $l8);
namespace\__storeI64($l7 + 8392, $l11);
namespace\__storeI64($l7 + 8384, $l63);
if (((namespace\f885(($l7 + 8384) & 0xFFFFFFFF, 1246968)) & 1)) { goto B7428; }
F887::run(($l7 + 2928) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 2936));
$l8 = (namespace\__loadI64($l7 + 2928));
if ((((namespace\__loadI64($l7 + 8400)) < 1))) { goto B7437; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B7437:
if ((($l8 === 1))) { goto B7427; }
$l2 = 1;
goto B7302;
B7428:
$l8 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11;
$l11 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
if (((($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1137; }
namespace\f67(($l7 + 2904) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF, 0, $l11);
$l8 = (namespace\__loadI64($l7 + 2920));
namespace\__storeI64($l7 + 8840, $l8);
namespace\__storeI64($l7 + 8832, (namespace\__loadI64($l7 + 2912)));
namespace\__storeI64($l7 + 8824, (namespace\__loadI64($l7 + 2904)));
if ((((namespace\__loadI64($l7 + 8400)) < 1))) { goto B7460; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B7460:
F887::run(($l7 + 2888) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l7 + 2896));
$l11 = (namespace\__loadI64($l7 + 2888));
if ((($l8 < 1))) { goto B7471; }
namespace\f64(($l7 + 8824) & 0xFFFFFFFF);
B7471:
$l2 = 1;
if ((($l11 !== 1))) { goto B7302; }
$l20 = (namespace\f374(\unpack('e', \pack('q', $l15))[1], 0.0, 100.0));
goto B7301;
B7427:
$l20 = 0.0;
$l2 = 0;
$l19 = \unpack('e', \pack('q', $l11))[1];
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B7301; }
$l20 = 0.0;
if ((($l19 == (0.0)))) { goto B7301; }
$l20 = $l19;
goto B7301;
B7302:
$l20 = 100.0;
B7301:
$l8 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l7 + 10296, $l8);
namespace\__storeI64($l7 + 10288, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l7 + 10280, (namespace\__loadI64($l3)));
if ((($l8 > 0))) { goto B7504; }
if ((($l8 !== -5764607523034234880))) { goto B7503; }
B7504:
namespace\f73(($l7 + 10280) & 0xFFFFFFFF);
B7503:
$l4 = ($l0 + 1880) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1896)) < 1))) { goto B7513; }
namespace\f64($l4);
B7513:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 10296)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 10288)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 10280)));
namespace\__storeI328($l0 + 3120, $l2);
namespace\__storeF64($l0 + 2976, $l20);
B1138:
$l9 = 1;
goto B99;
B1137:
namespace\f45(1210956568, 86);
namespace\__trap();
B1136:
if (((namespace\f21($l14, 1052919, 12)))) { goto B1134; }
$l4 = 1;
goto B1133;
B1135:
if (((namespace\f21($l14, 1055962, 6)))) { goto B1134; }
$l4 = 0;
goto B1133;
B1134:
$l4 = 3;
B1133:
namespace\__storeI328($l0 + 3103, $l4);
goto B100;
B1132:
namespace\__storeI328($l0 + 3118, 1);
goto B100;
B1131:
namespace\__storeI328($l0 + 3118, 0);
goto B100;
B1130:
F873::run($l4, $l8, $l15);
$l8 = (\is_int($v64 = $l11 + -4) ? $v64 : namespace\__add64($l11, -4));
if ((((2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B99; }
$t2104 = ($l8 & 0xFFFFFFFF);
if ($t2104 === 0) { goto B7562; } elseif ($t2104 === 1) { goto B99; } elseif ($t2104 === 2) { goto B7563; } else { goto B7562; }
B7563:
if (((namespace\f21($l14, 1055962, 6)))) { goto B99; }
goto B7561;
B7562:
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B99; }
B7561:
$t2109 = namespace\__loadI32($l0 + 2600);
$t2110 = namespace\__loadI64($l0 + 2608);
$t2111 = namespace\__loadI64($l0 + 2616);
F873::run($t2109, $t2110, $t2111);
namespace\__zero24($l0 + 2600);
goto B100;
B1129:
if ((($l11 !== 4))) { goto B7585; }
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B7585; }
namespace\__storeI328($l0 + 3125, 0);
goto B100;
B7585:
$l8 = (F1029::run($l4));
if (((($l8 & 255) !== 1))) { goto B99; }
$l8 = (($l8 >> 32) & 4294967295);
if ((((((($l8 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF) > 63))) { goto B99; }
namespace\__storeI648($l0 + 3125, $l8);
goto B100;
B1128:
namespace\__storeI328($l0 + 3117, 2);
goto B100;
B1127:
namespace\__storeI328($l0 + 3117, 1);
goto B100;
B1126:
namespace\__storeI328($l0 + 3117, 0);
goto B100;
B1125:
namespace\__storeI328($l0 + 3116, 2);
goto B100;
B1124:
namespace\__storeI328($l0 + 3116, 1);
goto B100;
B1123:
namespace\__storeI328($l0 + 3116, 0);
goto B100;
B1122:
$l2 = (namespace\__loadI32($l7 + 3624));
if ((($l11 !== 1))) { goto B7624; }
$l8 = (namespace\__loadI64($l2 + 16));
$t2121 = namespace\__loadI64($l2 + 8);
$l4 = (int)(($l8 < -6917529027641081856));
if ((((($l4) ? (((($l8 >> 56) & 255)) & 31) : $t2121) !== 4))) { goto B7624; }
$t2123 = namespace\__loadI32($l2);
if ((((namespace\__loadI32((($l4) ? $l2 : $t2123))) !== 1701736302))) { goto B7624; }
$t2126 = namespace\__loadI64($l7 + 3640);
namespace\f346($l2, 1, $t2126);
namespace\__storeI3216($l0 + 3047, 0);
goto B100;
B7624:
$l9 = 0;
$l8 = 0;
$l15 = (namespace\__loadI64($l7 + 3640));
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l2 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l8))) { goto B7655; }
$t2130 = (namespace\f63(1219640, $l4));
if ($t2130 === 0) { goto B7654; } elseif ($t2130 === 1) { goto B7654; } elseif ($t2130 === 2) { goto B7651; } elseif ($t2130 === 3) { goto B7653; } elseif ($t2130 === 4) { goto B7660; } elseif ($t2130 === 5) { goto B7660; } elseif ($t2130 === 6) { goto B7660; } else { goto B7652; }
B7660:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B7655:
namespace\f346($l2, $l11, $l15);
namespace\__storeI328($l0 + 3048, $l9 & 1);
namespace\__storeI328($l0 + 3047, $l10 & 1);
goto B100;
B7654:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l9 = 1;
goto B7650;
B7653:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l9 = 1;
continue 1;
B7652:
namespace\f346($l2, $l11, $l15);
goto B103;
B7651:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
B7650:
$l10 = 1;
continue 1;
}
B1121:
if ((($l11 !== 4))) { goto B7692; }
if ((((namespace\__loadI32($l14)) !== 1869903201))) { goto B7692; }
namespace\__storeI3216($l0 + 3045, 0);
goto B100;
B7692:
F1024::run(($l7 + 3672) & 0xFFFFFFFF, $l4, 44);
$l11 = 0;
$l10 = (namespace\__loadI32($l7 + 3672));
$l16 = (namespace\__loadI64($l7 + 3680));
if ((($l16 !== 0))) { goto B7705; }
$t2137 = namespace\__loadI64($l7 + 3688);
namespace\f346($l10, 0, $t2137);
goto B99;
B7705:
$l12 = 0;
$l63 = (namespace\__loadI64($l7 + 3688));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l10 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l2 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l11))) { goto B7726; }
namespace\f65(($l7 + 2864) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 2880));
namespace\__storeI64($l7 + 3664, $l8);
$l15 = (namespace\__loadI64($l7 + 2872));
namespace\__storeI64($l7 + 3656, $l15);
namespace\__storeI64($l7 + 3648, (namespace\__loadI64($l7 + 2864)));
if (((((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l15) === 0))) === 0))) { goto B7738; }
if ((($l8 < 1))) { goto B7741; }
namespace\f64(($l7 + 3648) & 0xFFFFFFFF);
B7741:
namespace\f346($l10, $l16, $l63);
goto B103;
B7738:
if (((namespace\f386(1219568, ($l7 + 3648) & 0xFFFFFFFF)) & 1)) { goto B7725; }
$l9 = (namespace\f386(1219400, ($l7 + 3648) & 0xFFFFFFFF));
if ((($l8 >= 1))) { goto B7724; }
goto B7723;
B7726:
namespace\f346($l10, $l16, $l63);
namespace\__storeI328($l0 + 3046, $l12 & 1);
namespace\__storeI328($l0 + 3045, $l2 & 1);
goto B100;
B7725:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l12 = 1;
if ((($l8 < 1))) { continue 2; }
namespace\f64(($l7 + 3648) & 0xFFFFFFFF);
continue 2;
B7724:
namespace\f64(($l7 + 3648) & 0xFFFFFFFF);
B7723:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = $l9 | $l2;
continue 1;
}
break;
}
B1120:
namespace\f85((namespace\__loadI6432U($l4)));
B1119:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4, (namespace\__loadI64($l2)));
goto B100;
B1118:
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
if ((($l11 === $l8))) { goto B7803; }
$l9 = (F1065::run($l4)) & 255;
if ((($l9 === 3))) { goto B7802; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l10 = $l2 & 1;
$l2 = 1;
$l12 = $l9;
if ((($l10 === 0))) { continue 1; }
goto B7801;
}
B7803:
namespace\f346($l1, $l11, $l15);
if ((((($l2 | $l14) & 1) === 0))) { goto B104; }
namespace\__storeI328($l0 + 3043, $l12);
namespace\__storeF64($l0 + 2800, $l20);
goto B100;
B7802:
F1080::run(($l7 + 2848) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI64($l7 + 2848)) !== 1))) { goto B7801; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$t2162 = namespace\__loadI64($l7 + 2856);
$l20 = \unpack('e', \pack('q', $t2162))[1];
$l4 = $l14 | ((int)(($l20 < (0.0))));
$l14 = 1;
if (((($l4 & 1) === 0))) { continue 1; }
B7801:
break;
}
namespace\f346($l1, $l11, $l15);
goto B103;
B1117:
$t2164 = namespace\__loadI64($l7 + 8840);
namespace\f346($l4, $l8, $t2164);
goto B99;
B1116:
if ((($l11 !== 4))) { goto B7850; }
if ((((namespace\__loadI32($l14)) !== 1869903201))) { goto B7850; }
namespace\__storeI32($l0 + 3015, 0);
namespace\__storeI328($l0 + 3014, 0);
goto B100;
B7850:
$t2168 = namespace\__loadI32($l0 + 3028);
$l8 = (F1098::run($l3, $t2168));
if (((($l8 & 255) !== 1))) { goto B99; }
namespace\__storeI328($l0 + 3014, 1);
namespace\__storeI6432($l0 + 3015, (($l8 >> 8) & 72057594037927935));
goto B100;
B1115:
if ((($l11 !== 4))) { goto B7869; }
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B7869; }
if ((((namespace\__loadI64($l0 + 2016)) < 1))) { goto B7875; }
namespace\f64(($l0 + 2000) & 0xFFFFFFFF);
B7875:
namespace\__storeI64($l0 + 2004, 0);
namespace\__storeI32($l0 + 2000, 1097744);
namespace\__storeI64($l0 + 2012, 0);
namespace\__storeI32($l0 + 2020, 0);
goto B100;
B7869:
F1058::run(($l7 + 2520) & 0xFFFFFFFF, $l3, 0);
$l8 = (namespace\__loadI64($l7 + 2536));
namespace\__storeI64($l7 + 3768, $l8);
$l11 = (namespace\__loadI64($l7 + 2528));
namespace\__storeI64($l7 + 3760, $l11);
namespace\__storeI64($l7 + 3752, (namespace\__loadI64($l7 + 2520)));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0))) { goto B7896; }
$l4 = ($l0 + 2000) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2016)) < 1))) { goto B7900; }
namespace\f64($l4);
B7900:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 3768)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 3760)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 3752)));
goto B100;
B7896:
if ((($l8 < 1))) { goto B104; }
namespace\f64(($l7 + 3752) & 0xFFFFFFFF);
goto B103;
B1114:
namespace\__storeI328($l0 + 3114, 0);
goto B100;
B1113:
namespace\__storeI328($l0 + 3114, 1);
goto B100;
B1112:
if ((($l11 !== 4))) { goto B7925; }
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B7925; }
namespace\__storeI328($l0 + 3112, 0);
namespace\__storeI32($l0 + 3008, 0);
goto B100;
B7925:
F887::run(($l7 + 2504) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 2504)) !== 1))) { goto B99; }
$l20 = (namespace\__loadF64($l7 + 2512));
if (((((int)(($l20 >= (1.0)))) === 0))) { goto B99; }
if ((((namespace\__ftrunc($l20)) != $l20))) { goto B99; }
namespace\__storeI328($l0 + 3112, (int)(($l12 === 169)));
namespace\__storeI32($l0 + 3008, namespace\__sat_u32($l20));
goto B100;
B1111:
$l9 = 0;
$l8 = 0;
$l16 = (namespace\__loadI64($l7 + 3792));
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = namespace\__mul32((($l8 & 0xFFFFFFFF)), 24);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l8))) { goto B7957; }
$l2 = ($l10 + $l4) & 0xFFFFFFFF;
if (((namespace\f386(1219616, $l2)) & 1)) { goto B7962; }
namespace\f346($l10, $l15, $l16);
goto B103;
B7962:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$t2199 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l11 < -6917529027641081856));
$l11 = namespace\__add64((($l2) ? (((($l11 >> 56) & 255)) & 31) : $t2199), -4);
if ((((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
$l4 = ((($l10 + $l4) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
$t2201 = ($l11 & 0xFFFFFFFF);
if ($t2201 === 0) { goto B7982; } elseif ($t2201 === 1) { goto B7983; } else { goto B7982; }
B7983:
$t2202 = namespace\__loadI32($l4);
$l12 = ((int)(((namespace\f21(($l2) ? $l4 : $t2202, 1051862, 5)) === 0))) | $l12;
continue 1;
B7982:
$t2204 = namespace\__loadI32($l4);
$l9 = ((int)(((namespace\__loadI32((($l2) ? $l4 : $t2204))) === 1802658148))) | $l9;
continue 1;
B7957:
break;
}
namespace\f346($l10, $l15, $l16);
namespace\__storeI328($l0 + 3119, ($l9 & ($l12 ^ 4294967295)) & 1);
goto B100;
B1110:
namespace\f65(($l7 + 2480) & 0xFFFFFFFF, $l4);
$l16 = (namespace\__loadI64($l7 + 2496));
namespace\__storeI64($l7 + 3888, $l16);
namespace\__storeI64($l7 + 3880, (namespace\__loadI64($l7 + 2488)));
namespace\__storeI64($l7 + 3872, (namespace\__loadI64($l7 + 2480)));
F884::run(($l7 + 2456) & 0xFFFFFFFF, ($l7 + 3872) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 2472));
namespace\__storeI64($l7 + 3864, $l11);
$l15 = (namespace\__loadI64($l7 + 2464));
namespace\__storeI64($l7 + 3856, $l15);
namespace\__storeI32($l7 + 3852, (namespace\__loadI32($l7 + 2460)));
$l9 = (namespace\__loadI32($l7 + 2456));
namespace\__storeI32($l7 + 3848, $l9);
$l2 = 0;
$l10 = (int)(($l11 < -6917529027641081856));
if ((((($l10) ? (((($l11 >> 56) & 255)) & 31) : $l15) !== 4))) { goto B8024; }
$l2 = (int)(((namespace\__loadI32((($l10) ? (($l7 + 3848) & 0xFFFFFFFF) : $l9))) === 1701736302));
B8024:
if ((($l11 < 1))) { goto B8031; }
namespace\f64(($l7 + 3848) & 0xFFFFFFFF);
B8031:
if ((($l2 === 0))) { goto B8037; }
if ((($l16 < 1))) { goto B8040; }
namespace\f64(($l7 + 3872) & 0xFFFFFFFF);
B8040:
namespace\__storeI64($l7 + 3828, 0);
namespace\__storeI32($l7 + 3824, 1097744);
namespace\__storeI64($l7 + 3836, 0);
namespace\__storeI32($l7 + 3844, 0);
goto B8036;
B8037:
namespace\__storeI64($l7 + 3840, (namespace\__loadI64($l7 + 3888)));
namespace\__storeI64($l7 + 3832, (namespace\__loadI64($l7 + 3880)));
namespace\__storeI64($l7 + 3824, (namespace\__loadI64($l7 + 3872)));
B8036:
if ((($l8 !== 2))) { goto B8059; }
namespace\f65(($l7 + 2432) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2448));
namespace\__storeI64($l7 + 3240, $l8);
namespace\__storeI64($l7 + 3232, (namespace\__loadI64($l7 + 2440)));
namespace\__storeI64($l7 + 3224, (namespace\__loadI64($l7 + 2432)));
$t2225 = namespace\__loadI64($l7 + 3912);
namespace\f346($l4, 2, $t2225);
F884::run(($l7 + 2408) & 0xFFFFFFFF, ($l7 + 3224) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 2424));
namespace\__storeI64($l7 + 3816, $l11);
namespace\__storeI64($l7 + 3808, (namespace\__loadI64($l7 + 2416)));
namespace\__storeI64($l7 + 3800, (namespace\__loadI64($l7 + 2408)));
if ((($l8 < 1))) { goto B8080; }
namespace\f64(($l7 + 3224) & 0xFFFFFFFF);
B8080:
$l2 = (namespace\f63(1219736, ($l7 + 3800) & 0xFFFFFFFF));
if ((($l11 < 1))) { goto B8087; }
namespace\f64(($l7 + 3800) & 0xFFFFFFFF);
B8087:
if ((($l2 < 3))) { goto B8058; }
if ((((namespace\__loadI64($l7 + 3840)) >= 1))) { goto B692; }
goto B104;
B8059:
$t2235 = namespace\__loadI64($l7 + 3912);
namespace\f346($l4, 1, $t2235);
$l2 = 0;
B8058:
$l4 = ($l0 + 2480) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2496)) < 1))) { goto B8104; }
namespace\f64($l4);
B8104:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 3840)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 3832)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 3824)));
namespace\__storeI328($l0 + 3108, $l2);
goto B100;
B1109:
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B1108; }
if ((((namespace\__loadI64($l0 + 2496)) < 1))) { goto B8122; }
namespace\f64(($l0 + 2480) & 0xFFFFFFFF);
B8122:
namespace\__storeI64($l0 + 2484, 0);
namespace\__storeI32($l0 + 2480, 1097744);
namespace\__storeI64($l0 + 2492, 0);
namespace\__storeI32($l0 + 2500, 0);
goto B100;
B1108:
namespace\f65(($l7 + 2384) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 2400));
namespace\__storeI64($l7 + 3936, $l8);
$l11 = (namespace\__loadI64($l7 + 2392));
namespace\__storeI64($l7 + 3928, $l11);
namespace\__storeI64($l7 + 3920, (namespace\__loadI64($l7 + 2384)));
if (((((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0))) === 0))) { goto B8143; }
if ((($l8 < 1))) { goto B99; }
namespace\f64(($l7 + 3920) & 0xFFFFFFFF);
goto B99;
B8143:
$l4 = ($l0 + 2480) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2496)) < 1))) { goto B8152; }
namespace\f64($l4);
B8152:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 3936)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 3928)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 3920)));
goto B100;
B1107:
namespace\__storeI328($l0 + 3108, 2);
goto B100;
B1106:
namespace\__storeI328($l0 + 3108, 1);
goto B100;
B1105:
namespace\__storeI328($l0 + 3108, 0);
goto B100;
B1104:
if ((($l11 !== 4))) { goto B8176; }
if ((((namespace\__loadI32($l14)) === 1701736302))) { goto B8175; }
if ((((namespace\__loadI32($l14)) !== 1869903201))) { goto B8176; }
namespace\__storeI328($l0 + 3107, 0);
$t2260 = namespace\__loadI32($l0 + 2456);
$t2261 = namespace\__loadI64($l0 + 2464);
$t2262 = namespace\__loadI64($l0 + 2472);
namespace\f346($t2260, $t2261, $t2262);
namespace\__zero24($l0 + 2456);
goto B100;
B8176:
F1071::run(($l7 + 3968) & 0xFFFFFFFF, $l3);
$l16 = (namespace\__loadI64($l7 + 3984));
$l15 = (namespace\__loadI64($l7 + 3976));
$l10 = (namespace\__loadI32($l7 + 3968));
if (((namespace\__loadI328U($l7 + 3992)))) { goto B8202; }
F873::run($l10, $l15, $l16);
goto B99;
B8202:
namespace\__zero24($l7 + 3944);
$l8 = $l15;
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B8218; }
if (((namespace\__loadI328U($l4)))) { goto B8221; }
$l11 = (namespace\__loadI64((($l4 + 24) & 0xFFFFFFFF)));
namespace\__storeI64($l7 + 3032, $l11);
namespace\__storeI64($l7 + 3024, (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF))));
namespace\__storeI64($l7 + 3016, (namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF))));
if ((($l11 > 0))) { goto B8217; }
if ((($l11 === -5764607523034234880))) { goto B8217; }
goto B8216;
B8221:
F873::run($l10, $l15, $l16);
$t2276 = namespace\__loadI32($l7 + 3944);
$t2277 = namespace\__loadI64($l7 + 3952);
$t2278 = namespace\__loadI64($l7 + 3960);
namespace\f346($t2276, $t2277, $t2278);
goto B99;
B8218:
F873::run($l10, $l15, $l16);
$l8 = (namespace\__loadI64($l7 + 3952));
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B8246; }
$t2281 = namespace\__loadI32($l7 + 3944);
$t2282 = namespace\__loadI64($l7 + 3960);
namespace\f346($t2281, $l8, $t2282);
goto B99;
B8246:
if (((($l8 & 1) === 0))) { goto B8256; }
$t2284 = namespace\__loadI32($l7 + 3944);
$t2285 = namespace\__loadI64($l7 + 3960);
namespace\f346($t2284, $l8, $t2285);
goto B99;
B8256:
namespace\__storeI328($l0 + 3107, 0);
$t2286 = namespace\__loadI32($l0 + 2456);
$t2287 = namespace\__loadI64($l0 + 2464);
$t2288 = namespace\__loadI64($l0 + 2472);
namespace\f346($t2286, $t2287, $t2288);
namespace\__storeI64($l0 + 2472, (namespace\__loadI64($l7 + 3960)));
namespace\__storeI64($l0 + 2464, (namespace\__loadI64($l7 + 3952)));
namespace\__storeI64($l0 + 2456, (namespace\__loadI64($l7 + 3944)));
goto B100;
B8217:
namespace\f73(($l7 + 3016) & 0xFFFFFFFF);
B8216:
$l2 = (namespace\f74(($l7 + 3944) & 0xFFFFFFFF, 24, 495802353));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l7 + 3032)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l7 + 3024)));
namespace\__storeI64($l2, (namespace\__loadI64($l7 + 3016)));
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 112) & 0xFFFFFFFF;
continue 1;
}
B8175:
namespace\__storeI328($l0 + 3107, 1);
$t2296 = namespace\__loadI32($l0 + 2456);
$t2297 = namespace\__loadI64($l0 + 2464);
$t2298 = namespace\__loadI64($l0 + 2472);
namespace\f346($t2296, $t2297, $t2298);
namespace\__zero24($l0 + 2456);
goto B100;
B1103:
namespace\__storeI328($l0 + 3096, 1);
goto B100;
B1102:
namespace\__storeI328($l0 + 3096, 0);
goto B100;
B1101:
namespace\__storeI328($l0 + 3095, 1);
goto B100;
B1100:
namespace\__storeI328($l0 + 3095, 0);
goto B100;
B1099:
namespace\__storeI328($l0 + 3111, 1);
goto B100;
B1098:
namespace\__storeI328($l0 + 3111, 0);
goto B100;
B1097:
namespace\__storeI328($l0 + 3081, 1);
goto B100;
B1096:
namespace\__storeI328($l0 + 3081, 0);
goto B100;
B1095:
$l2 = (F1087::run($l4)) & 255;
if ((($l2 === 10))) { goto B8330; }
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B8328; }
goto B8329;
B8330:
$t2302 = namespace\__loadI64($l7 + 4040);
namespace\f346($l4, $l8, $t2302);
goto B99;
B8329:
$l11 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 3456, $l11);
namespace\__storeI64($l7 + 3448, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 3440, (namespace\__loadI64($l4)));
if ((($l11 > 0))) { goto B8327; }
if ((($l11 !== -5764607523034234880))) { goto B8326; }
goto B8327;
B8328:
$l11 = (namespace\__loadI64((($l4 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l7 + 3456, $l11);
namespace\__storeI64($l7 + 3448, (namespace\__loadI64((($l4 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l7 + 3440, (namespace\__loadI64((($l4 + 24) & 0xFFFFFFFF))));
if ((($l11 > 0))) { goto B8327; }
if ((($l11 !== -5764607523034234880))) { goto B8326; }
B8327:
namespace\f73(($l7 + 3440) & 0xFFFFFFFF);
B8326:
namespace\__storeI64($l7 + 4016, (namespace\__loadI64($l7 + 3456)));
namespace\__storeI64($l7 + 4008, (namespace\__loadI64($l7 + 3448)));
namespace\__storeI64($l7 + 4000, (namespace\__loadI64($l7 + 3440)));
$l10 = (F61::run(($l7 + 4000) & 0xFFFFFFFF)) & 255;
if ((((namespace\__loadI64($l7 + 4016)) < 1))) { goto B8378; }
namespace\f64(($l7 + 4000) & 0xFFFFFFFF);
B8378:
$t2319 = namespace\__loadI64($l7 + 4040);
namespace\f346($l4, $l8, $t2319);
if ((($l10 === 12))) { goto B99; }
namespace\__storeI328($l0 + 3072, $l10);
namespace\__storeI328($l0 + 3090, $l2);
goto B100;
B1094:
if ((((namespace\__loadI32($l14)) === 1701736302))) { goto B1091; }
goto B1088;
B1093:
$t2323 = namespace\__loadI6432U((($l14 + 2) & 0xFFFFFFFF));
$t2324 = namespace\__loadI6432U($l14);
if ((((($t2323 << (32 & 63)) | $t2324) !== 7809643567067066222))) { goto B1088; }
goto B1089;
B1092:
if (((namespace\f21($l14, 1053139, 19)))) { goto B1088; }
B1091:
$l9 = 1;
namespace\__storeI328($l0 + 3102, 1);
goto B99;
B1090:
if (((namespace\f21($l14, 1053142, 16)))) { goto B1088; }
B1089:
namespace\__storeI328($l0 + 3102, 0);
goto B100;
B1088:
namespace\__storeI328($l0 + 3102, 2);
goto B100;
B1087:
F1101::run(($l7 + 4048) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI328U($l7 + 4048)) !== 1))) { goto B694; }
$l2 = ($l7 + 4056) & 0xFFFFFFFF;
$l9 = ((($l7 + 4048) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l10 = $l5 & (((int)(($l12 === 151))) | (((int)(($l12 === 146))) | ((int)(($l12 === 148)))));
$l4 = ($l10) ? $l2 : $l9;
$l2 = ($l10) ? $l9 : $l2;
$t2332 = ($l12 + 4294967150) & 0xFFFFFFFF;
if ($t2332 === 0) { goto B8435; } elseif ($t2332 === 1) { goto B8434; } elseif ($t2332 === 2) { goto B8433; } elseif ($t2332 === 3) { goto B8432; } elseif ($t2332 === 4) { goto B8430; } elseif ($t2332 === 5) { goto B8431; } else { goto B8430; }
B8435:
namespace\__storeI64($l0 + 1680, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1672, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1664, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1616, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1624, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1632, (namespace\__loadI64($l4 + 16)));
goto B100;
B8434:
namespace\__storeI64($l0 + 1608, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1600, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1592, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1640, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1648, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1656, (namespace\__loadI64($l4 + 16)));
goto B100;
B8433:
namespace\__storeI64($l0 + 1776, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1768, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1760, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1712, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1720, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1728, (namespace\__loadI64($l4 + 16)));
goto B100;
B8432:
namespace\__storeI64($l0 + 1704, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1696, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1688, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1736, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1744, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1752, (namespace\__loadI64($l4 + 16)));
goto B100;
B8431:
namespace\__storeI64($l0 + 1440, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1432, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1424, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1376, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1384, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1392, (namespace\__loadI64($l4 + 16)));
goto B100;
B8430:
namespace\__storeI64($l0 + 1368, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1360, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1352, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1400, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1408, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1416, (namespace\__loadI64($l4 + 16)));
goto B100;
B1086:
$l8 = (F1029::run($l4));
if (((($l8 & 255) !== 1))) { goto B99; }
$l4 = (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(1)))) { goto B99; }
if ((($l12 !== 143))) { goto B8530; }
namespace\__storeI32($l0 + 2996, $l4);
goto B100;
B8530:
namespace\__storeI32($l0 + 3000, $l4);
goto B100;
B1085:
namespace\f65(($l7 + 2120) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 2136));
namespace\__storeI64($l7 + 5272, $l8);
namespace\__storeI64($l7 + 5264, (namespace\__loadI64($l7 + 2128)));
namespace\__storeI64($l7 + 5256, (namespace\__loadI64($l7 + 2120)));
F884::run(($l7 + 2096) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 2112));
namespace\__storeI64($l7 + 8400, $l11);
namespace\__storeI64($l7 + 8392, (namespace\__loadI64($l7 + 2104)));
namespace\__storeI64($l7 + 8384, (namespace\__loadI64($l7 + 2096)));
if ((($l8 < 1))) { goto B8555; }
namespace\f64(($l7 + 5256) & 0xFFFFFFFF);
B8555:
$l4 = (namespace\f63(1224896, ($l7 + 8384) & 0xFFFFFFFF));
if ((($l11 < 1))) { goto B8562; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B8562:
if ((($l4 >= 11))) { goto B99; }
$l4 = (namespace\__loadI328U($l4 + 1224920));
if ((($l12 > 138))) { goto B8571; }
namespace\__storeI328($l0 + 3082, $l4);
goto B100;
B8571:
if ((($l12 > 140))) { goto B8577; }
namespace\__storeI328($l0 + 3083, $l4);
goto B100;
B8577:
namespace\__storeI328($l0 + 3084, $l4);
goto B100;
B1084:
namespace\__storeI328($l0 + 3080, 0);
goto B100;
B1083:
namespace\__storeI328($l0 + 3080, 1);
goto B100;
B1082:
if ((($l8 === 0))) { goto B99; }
namespace\f85($l4);
goto B99;
B1081:
namespace\__storeF64($l0 + 2904, (namespace\__loadF64($l4)));
$l20 = (namespace\__loadF64((($l4 + 8) & 0xFFFFFFFF)));
if ((($l8 === 0))) { goto B8601; }
namespace\f85($l4);
B8601:
namespace\__storeF64($l0 + 2912, $l20);
$l9 = 1;
goto B99;
B1080:
$l20 = (namespace\__loadF64($l4));
namespace\__storeF64($l0 + 2904, $l20);
if ((($l8 === 0))) { goto B8613; }
namespace\f85($l4);
B8613:
namespace\__storeF64($l0 + 2912, $l20);
$l9 = 1;
goto B99;
B1079:
namespace\__storeI328($l0 + 3079, 0);
$l9 = 1;
goto B99;
B1078:
namespace\__storeI328($l0 + 3079, 1);
$l9 = 1;
goto B99;
B1077:
namespace\__storeI64($l7 + 5256, 0);
namespace\__storeI64($l7 + 5264, 0);
namespace\__storeI64($l7 + 5272, 0);
namespace\f65(($l7 + 2056) & 0xFFFFFFFF, $l3);
$l11 = (namespace\__loadI64($l7 + 2072));
namespace\__storeI64($l7 + 8400, $l11);
$l16 = (namespace\__loadI64($l7 + 2064));
namespace\__storeI64($l7 + 8392, $l16);
namespace\__storeI64($l7 + 8384, (namespace\__loadI64($l7 + 2056)));
F884::run(($l7 + 2032) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2048));
namespace\__storeI64($l7 + 10296, $l8);
$l15 = (namespace\__loadI64($l7 + 2040));
namespace\__storeI64($l7 + 10288, $l15);
namespace\__storeI32($l7 + 10284, (namespace\__loadI32($l7 + 2036)));
$l2 = (namespace\__loadI32($l7 + 2032));
namespace\__storeI32($l7 + 10280, $l2);
$l4 = 0;
$l9 = (int)(($l8 < -6917529027641081856));
if ((((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l15) !== 4))) { goto B8655; }
$l4 = (int)(((namespace\__loadI32((($l9) ? (($l7 + 10280) & 0xFFFFFFFF) : $l2))) === 1701736302));
B8655:
if ((($l8 < 1))) { goto B8662; }
namespace\f64(($l7 + 10280) & 0xFFFFFFFF);
B8662:
if (($l4)) { goto B8669; }
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l16) !== 0))) { goto B8668; }
B8669:
if ((($l11 < 1))) { goto B8675; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B8675:
namespace\__zero24($l7 + 4160);
goto B8667;
B8668:
namespace\f931(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
if ((($l11 < 1))) { goto B8686; }
namespace\f64(($l7 + 8384) & 0xFFFFFFFF);
B8686:
$l10 = (int)(($l12 === 133));
$l9 = (namespace\__loadI32($l7 + 8824));
$l15 = (namespace\__loadI64($l7 + 8832));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l8 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B8697; }
$l4 = ($l9 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 9240, $l11);
namespace\__storeI64($l7 + 9232, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 9224, (namespace\__loadI64($l4)));
if ((($l11 > 0))) { goto B8711; }
if ((($l11 !== -5764607523034234880))) { goto B8710; }
B8711:
namespace\f73(($l7 + 9224) & 0xFFFFFFFF);
B8710:
$l11 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if (((($l11 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B8720; }
$l2 = $l10;
goto B8719;
B8720:
$l2 = $l10;
$l16 = (F1029::run(($l9 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if (((($l16 & 255) !== 1))) { goto B8719; }
$l11 = (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2));
$l2 = (((($l16 >> 32) & 4294967295)) & 0xFFFFFFFF);
B8719:
$l4 = (F68::run(($l7 + 5256) & 0xFFFFFFFF, 32, 1834559415));
namespace\__storeI32($l4 + 24, $l2);
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9240)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9232)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9224)));
$l8 = $l11;
continue 1;
}
B8697:
$t2421 = namespace\__loadI64($l7 + 8840);
namespace\f346($l9, $l15, $t2421);
namespace\__storeI64($l7 + 4176, (namespace\__loadI64($l7 + 5272)));
namespace\__storeI64($l7 + 4168, (namespace\__loadI64($l7 + 5264)));
namespace\__storeI64($l7 + 4160, (namespace\__loadI64($l7 + 5256)));
B8667:
if ((($l12 !== 132))) { goto B8757; }
$t2426 = namespace\__loadI32($l0 + 2384);
$t2427 = namespace\__loadI64($l0 + 2392);
$t2428 = namespace\__loadI64($l0 + 2400);
F1102::run($t2426, $t2427, $t2428);
namespace\__storeI64($l0 + 2400, (namespace\__loadI64($l7 + 4176)));
namespace\__storeI64($l0 + 2392, (namespace\__loadI64($l7 + 4168)));
namespace\__storeI64($l0 + 2384, (namespace\__loadI64($l7 + 4160)));
$l9 = 1;
goto B99;
B8757:
if ((($l12 !== 133))) { goto B8773; }
$t2433 = namespace\__loadI32($l0 + 2432);
$t2434 = namespace\__loadI64($l0 + 2440);
$t2435 = namespace\__loadI64($l0 + 2448);
F1102::run($t2433, $t2434, $t2435);
namespace\__storeI64($l0 + 2448, (namespace\__loadI64($l7 + 4176)));
namespace\__storeI64($l0 + 2440, (namespace\__loadI64($l7 + 4168)));
namespace\__storeI64($l0 + 2432, (namespace\__loadI64($l7 + 4160)));
$l9 = 1;
goto B99;
B8773:
$t2439 = namespace\__loadI32($l0 + 2408);
$t2440 = namespace\__loadI64($l0 + 2416);
$t2441 = namespace\__loadI64($l0 + 2424);
F1102::run($t2439, $t2440, $t2441);
namespace\__storeI64($l0 + 2424, (namespace\__loadI64($l7 + 4176)));
namespace\__storeI64($l0 + 2416, (namespace\__loadI64($l7 + 4168)));
namespace\__storeI64($l0 + 2408, (namespace\__loadI64($l7 + 4160)));
$l9 = 1;
goto B99;
B1076:
if ((($l11 !== 4))) { goto B8803; }
if ((((namespace\__loadI32($l14)) !== 1869903201))) { goto B8803; }
$l8 = 0;
$l4 = 0;
$l2 = 1097744;
$l11 = 0;
goto B8802;
B8803:
namespace\f65(($l7 + 1824) & 0xFFFFFFFF, $l3);
$l11 = (namespace\__loadI64($l7 + 1840));
$l8 = (namespace\__loadI64($l7 + 1832));
$l4 = (namespace\__loadI32($l7 + 1828));
$l2 = (namespace\__loadI32($l7 + 1824));
B8802:
if ((((namespace\__loadI64($l0 + 2352)) < 1))) { goto B8825; }
namespace\f64(($l0 + 2336) & 0xFFFFFFFF);
B8825:
namespace\__storeI64($l0 + 2352, $l11);
namespace\__storeI64($l0 + 2344, $l8);
namespace\__storeI32($l0 + 2340, $l4);
namespace\__storeI32($l0 + 2336, $l2);
$l9 = 1;
goto B99;
B1075:
namespace\f931(($l7 + 4192) & 0xFFFFFFFF, $l4);
$l10 = ($l0 + 2281) & 0xFFFFFFFF;
$l9 = ($l7 + 5281) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64($l7 + 4200));
$l8 = $l15;
$l12 = (namespace\__loadI32($l7 + 4192));
$l4 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B8847; }
$l11 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$t2458 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l11 < -6917529027641081856));
if ((((($l2) ? (((($l11 >> 56) & 255)) & 31) : $t2458) !== 4))) { goto B8853; }
$t2460 = namespace\__loadI32($l4);
if ((((namespace\__loadI32((($l2) ? $l4 : $t2460))) === 1869903201))) { goto B8852; }
B8853:
F889::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B8866; }
namespace\__storeI32($l7 + 4184, (namespace\__loadI32($l9)));
namespace\__storeI32($l7 + 4187, (namespace\__loadI32($l9 + 3)));
if ((((namespace\__loadI328U($l7 + 5280)) !== 1))) { goto B8852; }
$l20 = (namespace\__loadF64($l7 + 5272));
namespace\__storeF64($l0 + 2264, (namespace\__loadF64($l7 + 5264)));
namespace\__storeI328($l0 + 2280, 1);
namespace\__storeI32($l10, (namespace\__loadI32($l7 + 4184)));
namespace\__storeI32($l10 + 3, (namespace\__loadI32($l7 + 4187)));
namespace\__storeF64($l0 + 2272, $l20);
goto B8852;
B8866:
$l11 = (F1029::run($l4));
if (((($l11 & 255) !== 1))) { goto B8852; }
$l2 = (((($l11 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) <= namespace\__s32(0)))) { goto B8852; }
namespace\__storeI32($l0 + 3004, $l2);
B8852:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B8847:
$t2476 = namespace\__loadI64($l7 + 4208);
namespace\f346($l12, $l15, $t2476);
$l9 = 1;
goto B99;
B1074:
if ((($l11 !== 4))) { goto B8908; }
if ((((namespace\__loadI32($l14)) !== 1869903201))) { goto B8908; }
namespace\__storeI32($l0 + 3004, 0);
$l9 = 1;
goto B99;
B8908:
$l8 = (F1029::run($l4));
if (((($l8 & 255) !== 1))) { goto B99; }
$l4 = (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(1)))) { goto B99; }
namespace\__storeI32($l0 + 3004, $l4);
$l9 = 1;
goto B99;
B1073:
namespace\__storeI328($l0 + 3094, 0);
$l9 = 1;
goto B99;
B1072:
namespace\__storeI328($l0 + 3094, 1);
$l9 = 1;
goto B99;
B1071:
F1103::run($l0);
B1070:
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
B1069:
if ((($l11 !== 4))) { goto B8994; }
if ((((namespace\__loadI32($l14)) !== 1869903201))) { goto B8994; }
namespace\__storeI64($l0 + 2928, 0);
$l9 = 1;
goto B99;
B8994:
namespace\f65(($l7 + 1312) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 1328));
namespace\__storeI64($l7 + 4256, $l8);
$l11 = (namespace\__loadI64($l7 + 1320));
namespace\__storeI64($l7 + 4248, $l11);
namespace\__storeI64($l7 + 4240, (namespace\__loadI64($l7 + 1312)));
if (((((namespace\f66(($l7 + 4240) & 0xFFFFFFFF, 1219208)) & 1) === 0))) { goto B9017; }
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
if ((($l15 < 1))) { goto B9038; }
namespace\f64(($l7 + 3272) & 0xFFFFFFFF);
B9038:
if ((((namespace\__loadI64($l7 + 4256)) >= 1))) { goto B9016; }
goto B9015;
B9017:
if (((((namespace\f885(($l7 + 4240) & 0xFFFFFFFF, 1219064)) & 1) === 0))) { goto B9014; }
$l8 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11;
$l11 = (\is_int($v64 = $l8 + -5) ? $v64 : namespace\__add64($l8, -5));
if (((($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B9013; }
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
if ((($l15 < 1))) { goto B9072; }
namespace\f64(($l7 + 3248) & 0xFFFFFFFF);
B9072:
if ((((namespace\__loadI64($l7 + 4256)) < 1))) { goto B9015; }
B9016:
namespace\f64(($l7 + 4240) & 0xFFFFFFFF);
B9015:
namespace\__storeI64($l7 + 4256, $l8);
namespace\__storeI64($l7 + 4248, $l11);
namespace\__storeI32($l7 + 4244, $l4);
namespace\__storeI32($l7 + 4240, $l2);
B9014:
if (((((namespace\f343(($l7 + 4240) & 0xFFFFFFFF, 1233864)) & 1) === 0))) { goto B9090; }
F1024::run(($l7 + 4216) & 0xFFFFFFFF, ($l7 + 4240) & 0xFFFFFFFF, 47);
if ((((namespace\__loadI64($l7 + 4256)) < 1))) { goto B9095; }
namespace\f64(($l7 + 4240) & 0xFFFFFFFF);
B9095:
$l4 = (namespace\__loadI32($l7 + 4216));
$l8 = (namespace\__loadI64($l7 + 4224));
if ((($l8 !== 2))) { goto B9089; }
F887::run(($l7 + 1184) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 1184)) !== 1))) { goto B9088; }
$l20 = (namespace\__loadF64($l7 + 1192));
F887::run(($l7 + 1168) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l19 = (namespace\__loadF64($l7 + 1176));
$l8 = (namespace\__loadI64($l7 + 1168));
$t2538 = namespace\__loadI64($l7 + 4232);
namespace\f346($l4, 2, $t2538);
if ((($l8 !== 1))) { goto B99; }
if (((((int)(($l20 > (0.0)))) === 0))) { goto B99; }
if (((((int)(($l19 > (0.0)))) === 0))) { goto B99; }
namespace\__storeF64($l0 + 2928, namespace\__fdiv($l20, $l19));
$l9 = 1;
goto B99;
B9090:
F887::run(($l7 + 1200) & 0xFFFFFFFF, ($l7 + 4240) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1208));
$l11 = (namespace\__loadI64($l7 + 1200));
if ((((namespace\__loadI64($l7 + 4256)) < 1))) { goto B9135; }
namespace\f64(($l7 + 4240) & 0xFFFFFFFF);
B9135:
if ((($l11 !== 1))) { goto B99; }
if (((((int)(((\unpack('e', \pack('q', $l8))[1]) > (0.0)))) === 0))) { goto B99; }
namespace\__storeI64($l0 + 2928, $l8);
$l9 = 1;
goto B99;
B9089:
$t2548 = namespace\__loadI64($l7 + 4232);
namespace\f346($l4, $l8, $t2548);
goto B99;
B9088:
$t2549 = namespace\__loadI64($l7 + 4232);
namespace\f346($l4, 2, $t2549);
goto B99;
B9013:
namespace\f45(247901176, 2999);
namespace\__trap();
B1068:
$t2550 = namespace\__loadI32($l0 + 3028);
$l8 = (F1098::run($l3, $t2550));
if (((($l8 & 255) !== 1))) { goto B99; }
$l4 = (((($l8 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
if ((($l12 !== 116))) { goto B9166; }
$l9 = 1;
namespace\__storeI328($l0 + 2774, 1);
namespace\__storeI32($l0 + 2768, $l4);
goto B99;
B9166:
$l9 = 1;
namespace\__storeI328($l0 + 2790, 1);
namespace\__storeI32($l0 + 2784, $l4);
goto B99;
B1067:
$l4 = (F1104::run($l4)) & 255;
if ((($l4 === 10))) { goto B99; }
if ((($l12 !== 115))) { goto B9183; }
namespace\__storeI328($l0 + 2772, $l4);
$l9 = 1;
goto B99;
B9183:
namespace\__storeI328($l0 + 2788, $l4);
$l9 = 1;
goto B99;
B1066:
F1105::run(($l7 + 1136) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI64($l7 + 1136)) !== 1))) { goto B99; }
$l8 = (namespace\__loadI64($l7 + 1144));
if ((($l12 !== 114))) { goto B9200; }
$l9 = 1;
namespace\__storeI328($l0 + 2773, 1);
namespace\__storeI64($l0 + 2760, $l8);
goto B99;
B9200:
$l9 = 1;
namespace\__storeI328($l0 + 2789, 1);
namespace\__storeI64($l0 + 2776, $l8);
goto B99;
B1065:
$t2561 = namespace\__loadI32($l0 + 3028);
F1106::run(($l7 + 4264) & 0xFFFFFFFF, $l3, $t2561, $l6);
if ((($l12 !== 113))) { goto B9215; }
namespace\__storeI328($l0 + 2774, (namespace\__loadI328U($l7 + 4278)));
namespace\__storeI3216($l0 + 2772, (namespace\__loadI3216U($l7 + 4276)));
namespace\__storeI32($l0 + 2768, (namespace\__loadI32($l7 + 4272)));
namespace\__storeF64($l0 + 2760, (namespace\__loadF64($l7 + 4264)));
$l9 = 1;
goto B99;
B9215:
namespace\__storeI64($l0 + 2784, (namespace\__loadI64($l7 + 4272)));
namespace\__storeI64($l0 + 2776, (namespace\__loadI64($l7 + 4264)));
$l9 = 1;
goto B99;
B1064:
$l9 = 1;
namespace\__storeI328($l0 + 3088, ($l5 & 1) ? 1 : 2);
goto B99;
B1063:
$l9 = 1;
namespace\__storeI328($l0 + 3088, ($l5 & 1) ? 2 : 1);
goto B99;
B1062:
namespace\__storeI328($l0 + 3088, 0);
$l9 = 1;
goto B99;
B1061:
namespace\__storeI328($l0 + 3088, 3);
$l9 = 1;
goto B99;
B1060:
namespace\__storeI328($l0 + 3088, 2);
$l9 = 1;
goto B99;
B1059:
$l9 = 1;
namespace\__storeI328($l0 + 3088, 1);
goto B99;
B1058:
$l9 = 1;
namespace\__storeI328($l0 + 3115, 1);
namespace\__storeI328($l0 + 3087, 0);
goto B99;
B1057:
namespace\__storeI328($l0 + 3115, 0);
$l9 = 1;
namespace\__storeI328($l0 + 3087, ($l5 & 1) ? 1 : 2);
goto B99;
B1056:
namespace\__storeI328($l0 + 3115, 0);
$l9 = 1;
namespace\__storeI328($l0 + 3087, ($l5 & 1) ? 2 : 1);
goto B99;
B1055:
namespace\__storeI328($l0 + 3115, 0);
namespace\__storeI328($l0 + 3087, 0);
$l9 = 1;
goto B99;
B1054:
namespace\__storeI328($l0 + 3115, 0);
namespace\__storeI328($l0 + 3087, 2);
$l9 = 1;
goto B99;
B1053:
namespace\__storeI328($l0 + 3115, 0);
$l9 = 1;
namespace\__storeI328($l0 + 3087, 1);
goto B99;
B1052:
namespace\f931(($l7 + 4304) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 4312));
if ((namespace\__ltu64(-3, ((\is_int($v64 = $l8 + -3) ? $v64 : namespace\__add64($l8, -3)))))) { goto B9291; }
$t2571 = namespace\__loadI32($l7 + 4304);
$t2572 = namespace\__loadI64($l7 + 4320);
namespace\f346($t2571, $l8, $t2572);
goto B99;
B9291:
$l4 = (namespace\__loadI32($l7 + 4304));
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B9305; }
$l11 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 3480, $l11);
namespace\__storeI64($l7 + 3472, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 3464, (namespace\__loadI64($l4)));
if ((($l11 > 0))) { goto B9304; }
if ((($l11 === -5764607523034234880))) { goto B9304; }
goto B9303;
B9305:
$l11 = (namespace\__loadI64((($l4 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l7 + 3480, $l11);
namespace\__storeI64($l7 + 3472, (namespace\__loadI64((($l4 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l7 + 3464, (namespace\__loadI64((($l4 + 24) & 0xFFFFFFFF))));
if ((($l11 > 0))) { goto B9304; }
if ((($l11 !== -5764607523034234880))) { goto B9303; }
B9304:
namespace\f73(($l7 + 3464) & 0xFFFFFFFF);
B9303:
$l11 = (namespace\__loadI64($l7 + 3480));
namespace\__storeI64($l7 + 4296, $l11);
$l15 = (namespace\__loadI64($l7 + 3472));
namespace\__storeI64($l7 + 4288, $l15);
namespace\__storeI64($l7 + 4280, (namespace\__loadI64($l7 + 3464)));
$l2 = (int)(($l11 < -6917529027641081856));
if ((((($l2) ? (((($l11 >> 56) & 255)) & 31) : $l15) !== 8))) { goto B9344; }
$t2589 = namespace\__loadI32($l7 + 4280);
if ((((namespace\__loadI64((($l2) ? (($l7 + 4280) & 0xFFFFFFFF) : $t2589))) !== 7308895159548338530))) { goto B9344; }
$l2 = 2;
if ((($l11 < 1))) { goto B9343; }
namespace\f64(($l7 + 3464) & 0xFFFFFFFF);
goto B9343;
B9344:
$l2 = (F1107::run(($l7 + 4280) & 0xFFFFFFFF)) & 255;
if ((($l11 < 1))) { goto B9360; }
namespace\f64(($l7 + 4280) & 0xFFFFFFFF);
B9360:
if ((($l2 !== 8))) { goto B9343; }
$t2596 = namespace\__loadI64($l7 + 4320);
namespace\f346($l4, $l8, $t2596);
goto B99;
B9343:
if ((($l12 === 109))) { goto B9371; }
$l10 = (F882::run($l4));
$t2599 = namespace\__loadI64($l7 + 4320);
namespace\f346($l4, $l8, $t2599);
$l4 = $l10 & 255;
if ((($l4 === 9))) { goto B99; }
namespace\__storeI328($l0 + 3092, $l2);
namespace\__storeI328($l0 + 3074, $l4);
$l9 = 1;
goto B99;
B9371:
$l10 = (F1095::run($l4));
$t2602 = namespace\__loadI64($l7 + 4320);
namespace\f346($l4, $l8, $t2602);
$l4 = $l10 & 255;
if ((($l4 === 8))) { goto B99; }
namespace\__storeI328($l0 + 3091, $l2);
namespace\__storeI328($l0 + 3073, $l4);
$l9 = 1;
goto B99;
B1051:
$l4 = (F1107::run($l4)) & 255;
if ((($l4 === 8))) { goto B99; }
if ((($l12 !== 107))) { goto B9402; }
namespace\__storeI328($l0 + 3091, $l4);
$l9 = 1;
goto B99;
B9402:
namespace\__storeI328($l0 + 3092, $l4);
$l9 = 1;
goto B99;
B1050:
F1079::run(($l7 + 4328) & 0xFFFFFFFF, $l3, $l6);
if ((($l12 === 104))) { goto B9416; }
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
if (((((int)(((namespace\__loadI64($l0 + 2256)) === 0))) === 0))) { goto B9415; }
goto B9414;
B9416:
$l4 = ($l0 + 2216) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2232)) === 0))) { goto B9426; }
namespace\f85((namespace\__loadI6432U($l4)));
B9426:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4344)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 4336)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 4328)));
$l9 = 1;
goto B99;
B9415:
namespace\f85((namespace\__loadI6432U($l4)));
B9414:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4344)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 4336)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 4328)));
$l9 = 1;
goto B99;
B1049:
F1089::run(($l7 + 4376) & 0xFFFFFFFF, $l3);
if ((($l12 !== 95))) { goto B9455; }
$l4 = ($l0 + 424) & 0xFFFFFFFF;
F1090::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l7 + 4376) & 0xFFFFFFFF, 88);
$l9 = 1;
goto B99;
B9455:
$l4 = ($l0 + 512) & 0xFFFFFFFF;
F1090::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l7 + 4376) & 0xFFFFFFFF, 88);
$l9 = 1;
goto B99;
B1048:
$l2 = ((($l7 + 4512) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
if ((($l11 !== 7))) { goto B9474; }
if ((((namespace\f21($l14, 1059641, 7)) === 0))) { goto B9473; }
B9474:
if (((namespace\f66($l4, 1230960)) & 1)) { goto B9473; }
if (((((namespace\f66($l4, 1231032)) & 1) === 0))) { goto B9472; }
B9473:
namespace\__fill($__bloodpdfEngineM, ($l7 + 4512) & 0xFFFFFFFF, 0, 48);
$l4 = 1;
goto B9471;
B9472:
F1108::run(($l7 + 4512) & 0xFFFFFFFF, $l3, $l6);
$l4 = 0;
B9471:
namespace\__storeI64($l7 + 4504, (namespace\__loadI64($l7 + 4528)));
namespace\__storeI64($l7 + 4496, (namespace\__loadI64($l7 + 4520)));
namespace\__storeI64($l7 + 4488, (namespace\__loadI64($l7 + 4512)));
namespace\__storeI64($l7 + 4464, (namespace\__loadI64($l2)));
namespace\__storeI64($l7 + 4472, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l7 + 4480, (namespace\__loadI64($l2 + 16)));
if ((($l12 !== 93))) { goto B9507; }
namespace\__storeI328($l0 + 3077, $l4);
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2064)) === 0))) { goto B9512; }
namespace\f85((namespace\__loadI6432U($l4)));
B9512:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4504)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 4496)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 4488)));
$t2641 = namespace\__loadI32($l0 + 2096);
$t2642 = namespace\__loadI64($l0 + 2104);
$t2643 = namespace\__loadI64($l0 + 2112);
F1078::run($t2641, $t2642, $t2643);
namespace\__storeI64($l0 + 2112, (namespace\__loadI64($l7 + 4480)));
namespace\__storeI64($l0 + 2104, (namespace\__loadI64($l7 + 4472)));
namespace\__storeI64($l0 + 2096, (namespace\__loadI64($l7 + 4464)));
$l9 = 1;
goto B99;
B9507:
namespace\__storeI328($l0 + 3078, $l4);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2088)) === 0))) { goto B9540; }
namespace\f85((namespace\__loadI6432U($l4)));
B9540:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4504)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 4496)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 4488)));
$t2653 = namespace\__loadI32($l0 + 2120);
$t2654 = namespace\__loadI64($l0 + 2128);
$t2655 = namespace\__loadI64($l0 + 2136);
F1078::run($t2653, $t2654, $t2655);
namespace\__storeI64($l0 + 2136, (namespace\__loadI64($l7 + 4480)));
namespace\__storeI64($l0 + 2128, (namespace\__loadI64($l7 + 4472)));
namespace\__storeI64($l0 + 2120, (namespace\__loadI64($l7 + 4464)));
$l9 = 1;
goto B99;
B1047:
F1109::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B99; }
$l19 = (namespace\__loadF64($l7 + 5272));
$l20 = (namespace\__loadF64($l7 + 5264));
$l4 = (namespace\__loadI328U($l7 + 5280)) & 1;
if ((($l12 >= 91))) { goto B9576; }
namespace\__storeI328($l0 + 3075, $l4);
namespace\__storeF64($l0 + 2888, $l19);
namespace\__storeF64($l0 + 2872, $l20);
$l9 = 1;
goto B99;
B9576:
namespace\__storeI328($l0 + 3076, $l4);
namespace\__storeF64($l0 + 2896, $l19);
namespace\__storeF64($l0 + 2880, $l20);
$l9 = 1;
goto B99;
B1046:
namespace\f931(($l7 + 4560) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 4568));
if ((namespace\__ltu64(-3, ((\is_int($v64 = $l8 + -3) ? $v64 : namespace\__add64($l8, -3)))))) { goto B9592; }
$t2667 = namespace\__loadI32($l7 + 4560);
$t2668 = namespace\__loadI64($l7 + 4576);
namespace\f346($t2667, $l8, $t2668);
goto B99;
B9592:
$l4 = (namespace\__loadI32($l7 + 4560));
F1109::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) === 1))) { goto B9605; }
$t2672 = namespace\__loadI64($l7 + 4576);
namespace\f346($l4, $l8, $t2672);
goto B99;
B9605:
$l2 = (namespace\__loadI328U($l7 + 5280));
$l19 = (namespace\__loadF64($l7 + 5272));
$l20 = (namespace\__loadF64($l7 + 5264));
if ((($l8 !== 2))) { goto B9620; }
F1109::run(($l7 + 5256) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
$t2677 = namespace\__loadI64($l7 + 4576);
namespace\f346($l4, 2, $t2677);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B99; }
$l21 = (namespace\__loadF64($l7 + 5264));
$l74 = (namespace\__loadF64($l7 + 5272));
$l4 = (namespace\__loadI328U($l7 + 5280));
goto B9619;
B9620:
$t2683 = namespace\__loadI64($l7 + 4576);
namespace\f346($l4, $l8, $t2683);
$l4 = $l2;
$l21 = $l20;
$l74 = $l19;
B9619:
namespace\__storeI328($l0 + 3075, $l2 & 1);
namespace\__storeF64($l0 + 2888, $l19);
namespace\__storeF64($l0 + 2872, $l20);
namespace\__storeF64($l0 + 2896, $l74);
namespace\__storeF64($l0 + 2880, $l21);
$l9 = 1;
namespace\__storeI328($l0 + 3076, $l4 & 1);
goto B99;
B1045:
F887::run(($l7 + 864) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 864)) !== 1))) { goto B99; }
$t2686 = namespace\__loadI64($l7 + 872);
$l20 = \unpack('e', \pack('q', $t2686))[1];
$l20 = (($l20 < (0.0))) ? (0.0) : $l20;
if ((($l12 !== 82))) { goto B9659; }
namespace\__storeF64($l0 + 2856, $l20);
$l9 = 1;
goto B99;
B9659:
namespace\__storeF64($l0 + 2864, $l20);
$l9 = 1;
goto B99;
B1044:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l10 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l8))) { goto B9684; }
$l15 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$t2690 = (namespace\f63(1219520, $l4));
if ($t2690 === 0) { goto B9683; } elseif ($t2690 === 1) { goto B9682; } elseif ($t2690 === 2) { goto B9681; } elseif ($t2690 === 3) { goto B9680; } elseif ($t2690 === 4) { goto B9676; } elseif ($t2690 === 5) { goto B9675; } elseif ($t2690 === 6) { goto B9674; } else { goto B9673; }
B9684:
namespace\f346($l10, $l11, $l16);
namespace\__storeI328($l0 + 3071, $l12);
namespace\__storeI328($l0 + 3070, $l9);
$l9 = 1;
goto B99;
B9683:
if (($l2 & 1)) { goto B9673; }
$l9 = 0;
goto B9679;
B9682:
$l9 = 1;
if (((($l2 & 1) === 0))) { goto B9679; }
goto B9673;
B9681:
if (($l2 & 1)) { goto B9673; }
$l9 = 2;
goto B9679;
B9680:
if (($l2 & 1)) { goto B9673; }
$l9 = 3;
B9679:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = 1;
continue 1;
}
B9676:
$l4 = $l1 & 1;
$l8 = $l15;
$l1 = 1;
$l12 = 0;
if ((($l4 === 0))) { continue 1; }
goto B9673;
B9675:
$l12 = 1;
$l4 = $l1 & 1;
$l8 = $l15;
$l1 = 1;
if (($l4)) { goto B9673; }
continue 1;
B9674:
$l4 = $l1 & 1;
$l12 = 2;
$l8 = $l15;
$l1 = 1;
if ((($l4 === 0))) { continue 1; }
B9673:
break;
}
namespace\f346($l10, $l11, $l16);
$l9 = 0;
goto B99;
B1043:
$t2698 = namespace\__loadI64($l7 + 4600);
namespace\f346($l10, $l11, $t2698);
goto B99;
B1042:
namespace\__storeI328($l0 + 3071, 2);
$l9 = 1;
goto B99;
B1041:
$l9 = 1;
namespace\__storeI328($l0 + 3071, 1);
goto B99;
B1040:
namespace\__storeI328($l0 + 3071, 0);
$l9 = 1;
goto B99;
B1039:
namespace\__storeI328($l0 + 3070, 3);
$l9 = 1;
goto B99;
B1038:
namespace\__storeI328($l0 + 3070, 2);
$l9 = 1;
goto B99;
B1037:
$l9 = 1;
namespace\__storeI328($l0 + 3070, 1);
goto B99;
B1036:
namespace\__storeI328($l0 + 3070, 0);
$l9 = 1;
goto B99;
B1035:
namespace\__storeI328($l0 + 3069, 0);
$l9 = 1;
goto B99;
B1034:
$l9 = 1;
namespace\__storeI328($l0 + 3069, 1);
goto B99;
B1033:
$l4 = (F1096::run($l3)) & 255;
if ((($l4 === 21))) { goto B9794; }
namespace\__storeI328($l0 + 3068, $l4);
if ((((namespace\__loadI64($l0 + 1992)) >= 1))) { goto B9793; }
goto B9792;
B9794:
namespace\f65(($l7 + 792) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 808));
namespace\__storeI64($l7 + 4624, $l8);
$l11 = (namespace\__loadI64($l7 + 800));
namespace\__storeI64($l7 + 4616, $l11);
namespace\__storeI64($l7 + 4608, (namespace\__loadI64($l7 + 792)));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0))) { goto B9816; }
if (((namespace\f343(($l7 + 4608) & 0xFFFFFFFF, 1244616)) & 1)) { goto B9815; }
if (((namespace\f343(($l7 + 4608) & 0xFFFFFFFF, 1236072)) & 1)) { goto B9814; }
namespace\__storeI328($l0 + 3068, 4);
if ((((namespace\__loadI64($l0 + 1992)) < 1))) { goto B9826; }
namespace\f64(($l0 + 1976) & 0xFFFFFFFF);
B9826:
namespace\__storeI64($l0 + 1980, 0);
namespace\__storeI32($l0 + 1976, 1097744);
namespace\__storeI64($l0 + 1988, 0);
namespace\__storeI32($l0 + 1996, 0);
$l4 = ($l0 + 2624) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2640)) < 1))) { goto B9837; }
namespace\f64($l4);
B9837:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4624)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 4616)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 4608)));
$l9 = 1;
goto B99;
B9816:
if ((($l8 < 1))) { goto B99; }
namespace\f64(($l7 + 4608) & 0xFFFFFFFF);
goto B99;
B9815:
if ((($l8 < 1))) { goto B99; }
namespace\f64(($l7 + 4608) & 0xFFFFFFFF);
goto B99;
B9814:
if ((($l8 < 1))) { goto B99; }
namespace\f64(($l7 + 4608) & 0xFFFFFFFF);
goto B99;
B9793:
namespace\f64(($l0 + 1976) & 0xFFFFFFFF);
B9792:
namespace\__storeI64($l0 + 1980, 0);
namespace\__storeI32($l0 + 1976, 1097744);
namespace\__storeI64($l0 + 1988, 0);
namespace\__storeI32($l0 + 1996, 0);
if ((((namespace\__loadI64($l0 + 2640)) < 1))) { goto B9873; }
namespace\f64(($l0 + 2624) & 0xFFFFFFFF);
B9873:
namespace\__storeI64($l0 + 2628, 0);
namespace\__storeI32($l0 + 2624, 1097744);
namespace\__storeI64($l0 + 2636, 0);
namespace\__storeI32($l0 + 2644, 0);
$l9 = 1;
goto B99;
B1032:
namespace\f64($l4);
B1031:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4, (namespace\__loadI64($l2)));
if ((((namespace\__loadI64($l0 + 2640)) < 1))) { goto B9894; }
namespace\f64(($l0 + 2624) & 0xFFFFFFFF);
B9894:
namespace\__storeI64($l0 + 2628, 0);
namespace\__storeI32($l0 + 2624, 1097744);
namespace\__storeI64($l0 + 2636, 0);
namespace\__storeI32($l0 + 2644, 0);
$l9 = 1;
goto B99;
B1030:
$l9 = 1;
namespace\__storeI328($l0 + 3066, (namespace\f386(1219472, $l4)) & 1);
$l4 = 0;
if ((($l11 !== 8))) { goto B9911; }
$l4 = (int)(((namespace\__loadI64($l14)) === 7310016644531187297));
B9911:
namespace\__storeI328($l0 + 3067, $l4);
goto B99;
B1029:
namespace\__storeI3216($l0 + 3064, 256);
$l9 = 1;
goto B99;
B1028:
namespace\__storeI3216($l0 + 3064, 0);
$l9 = 1;
goto B99;
B1027:
$l9 = 1;
namespace\__storeI3216($l0 + 3064, 1);
goto B99;
B1026:
namespace\__storeI328($l0 + 3062, 0);
if ((($l11 !== 8))) { goto B1024; }
$l4 = (int)(((namespace\__loadI64($l14)) === 7812726301368083819));
B1025:
namespace\__storeI328($l0 + 3063, $l4);
$l9 = 1;
goto B99;
B1024:
namespace\__storeI328($l0 + 3063, 0);
$l9 = 1;
if ((($l11 !== 10))) { goto B99; }
if (((namespace\f21($l14, 1059430, 10)))) { goto B99; }
$l9 = 1;
namespace\__storeI328($l0 + 3066, 1);
goto B99;
B1023:
namespace\__storeI3216($l0 + 3104, 0);
$l9 = 1;
goto B99;
B1022:
$l9 = 1;
namespace\__storeI3216($l0 + 3104, 1);
goto B99;
B1021:
$l9 = 0;
$l4 = (namespace\f63(1219160, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
if ((($l12 === 65))) { goto B9966; }
if ((($l4 > 4))) { goto B99; }
B9966:
namespace\__storeI328($l0 + 3101, (($l4 < 5)) ? (((namespace\__shru64(8606712321, ($l4 << (3 & 63)))) & 0xFFFFFFFF)) : 0);
$l9 = 1;
if ((($l12 !== 65))) { goto B99; }
namespace\__storeI328($l0 + 3102, 0);
namespace\__storeI328($l0 + 3103, (int)(($l4 === 5)));
goto B99;
B1020:
namespace\__storeI328($l0 + 3097, 0);
$l9 = 1;
goto B99;
B1019:
$l9 = 1;
namespace\__storeI328($l0 + 3097, 1);
goto B99;
B1018:
if ((((namespace\__loadI32($l14)) === 1869903201))) { goto B1016; }
B1017:
F889::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B99; }
$t2746 = ((namespace\__loadI328U($l7 + 5280)) + 4294967295) & 0xFFFFFFFF;
if ($t2746 === 0) { goto B9996; } elseif ($t2746 === 1) { goto B9997; } else { goto B99; }
B9997:
$l20 = (namespace\__loadF64($l7 + 5272));
namespace\__storeI328($l0 + 3100, 0);
namespace\__storeI64($l0 + 2936, 0);
namespace\__storeF64($l0 + 2944, $l20);
$l9 = 1;
goto B99;
B9996:
$l20 = (namespace\__loadF64($l7 + 5264));
namespace\__storeI328($l0 + 3100, 0);
namespace\__storeF64($l0 + 2936, $l20);
namespace\__storeI64($l0 + 2944, 0);
$l9 = 1;
goto B99;
B1016:
namespace\__storeI64($l0 + 2936, 0);
namespace\__storeI328($l0 + 3100, 0);
namespace\__storeI64($l0 + 2944, 0);
$l9 = 1;
goto B99;
B1015:
if ((($l11 !== 4))) { goto B10024; }
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B10024; }
namespace\__storeI328($l0 + 3061, 0);
namespace\__storeI3216($l0 + 3059, 0);
$l9 = 1;
goto B99;
B10024:
namespace\f931(($l7 + 4664) & 0xFFFFFFFF, $l4);
$l8 = 0;
$l12 = (namespace\__loadI32($l7 + 4664));
$l15 = (namespace\__loadI64($l7 + 4672));
if ((($l15 !== 0))) { goto B10039; }
$t2755 = namespace\__loadI64($l7 + 4680);
namespace\f346($l12, 0, $t2755);
goto B99;
B10039:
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
if ((($l11 === $l8))) { goto B10061; }
$l9 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = 1;
$t2759 = (namespace\f63(1219136, $l4));
if ($t2759 === 0) { continue 1; } elseif ($t2759 === 1) { goto B10059; } elseif ($t2759 === 2) { goto B10058; } else { goto B10060; }
}
B10061:
namespace\f346($l12, $l15, $l16);
$l9 = 1;
namespace\__storeI328($l0 + 3061, $l1 & 1);
namespace\__storeI328($l0 + 3060, $l14 & 1);
namespace\__storeI328($l0 + 3059, $l10 & 1);
goto B99;
B10060:
namespace\f346($l12, $l15, $l16);
$l9 = 0;
goto B99;
B10059:
$l14 = 1;
goto B10057;
B10058:
$l1 = 1;
B10057:
$l2 = $l10;
continue 1;
}
B1014:
F889::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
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
B1013:
F1080::run(($l7 + 736) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI64($l7 + 736)) !== 1))) { goto B99; }
$l8 = (namespace\__loadI64($l7 + 744));
if (((((int)(((\unpack('e', \pack('q', $l8))[1]) >= (0.0)))) === 0))) { goto B99; }
$l9 = 1;
namespace\__storeI328($l0 + 3057, 1);
namespace\__storeI64($l0 + 2848, $l8);
goto B99;
B1012:
$l9 = 0;
$l4 = (namespace\f63(1220024, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
if ((($l4 < 6))) { goto B10140; }
$l4 = (namespace\__loadI328U($l1 + 3055));
B10140:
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
if ((($l15 === $l8))) { goto B10165; }
$l4 = ($l12 + $l2) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$t2780 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l11 < -6917529027641081856));
$l11 = namespace\__add64((($l9) ? (((($l11 >> 56) & 255)) & 31) : $t2780), -7);
if ((((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10162; }
$l16 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$t2782 = ($l11 & 0xFFFFFFFF);
if ($t2782 === 0) { goto B10163; } elseif ($t2782 === 1) { goto B10162; } elseif ($t2782 === 2) { goto B10164; } else { goto B10163; }
B10165:
namespace\f346($l12, $l15, $l63);
$l9 = 1;
if (((($l10 & 1) === 0))) { goto B104; }
namespace\__storeF64($l0 + 2968, $l20);
namespace\__storeF64($l0 + 2840, $l19);
namespace\__storeI328($l0 + 3122, $l14 & 1);
namespace\__storeI328($l0 + 3121, $l1 & 1);
goto B99;
B10164:
$t2784 = namespace\__loadI32($l4);
if (((namespace\f21(($l9) ? $l4 : $t2784, 1058322, 9)))) { goto B10162; }
$l4 = 1;
if (($l14 & 1)) { goto B10158; }
continue 3;
B10163:
$t2788 = namespace\__loadI32($l4);
if ((((namespace\f21(($l9) ? $l4 : $t2788, 1057038, 7)) === 0))) { goto B10159; }
B10162:
F889::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 5256)) !== 1))) { goto B10158; }
if (($l10 & 1)) { goto B10158; }
$l19 = (namespace\__loadF64($l7 + 5264));
$l20 = 0.0;
$t2796 = ((namespace\__loadI328U($l7 + 5280)) + 4294967295) & 0xFFFFFFFF;
if ($t2796 === 0) { goto B10213; } elseif ($t2796 === 1) { goto B10214; } else { goto B10158; }
B10214:
$l20 = (namespace\__loadF64($l7 + 5272));
$l19 = 0.0;
B10213:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
$l10 = 1;
continue 1;
}
B10159:
$l4 = 1;
if (((($l1 & 1) === 0))) { continue 1; }
B10158:
break;
}
break;
}
namespace\f346($l12, $l15, $l63);
goto B104;
B1010:
$l9 = 0;
$l4 = (namespace\f63(1220048, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
if ((($l4 < 4))) { goto B10245; }
$l4 = (namespace\__loadI328U($l1 + 3053));
B10245:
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
if ((($l11 !== 6))) { goto B10284; }
if (((namespace\f21($l14, 1055962, 6)))) { goto B10284; }
$l8 = 0;
goto B10283;
B10284:
F1080::run(($l7 + 720) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI64($l7 + 720)) !== 1))) { goto B99; }
$l8 = (namespace\__loadI64($l7 + 728));
B10283:
if ((($l12 !== 50))) { goto B10300; }
namespace\__storeI64($l0 + 2824, $l8);
goto B694;
B10300:
namespace\__storeI64($l0 + 2832, $l8);
goto B694;
B999:
F887::run(($l7 + 704) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 704)) !== 1))) { goto B99; }
$l20 = (namespace\__loadF64($l7 + 712));
if (((((int)(($l20 >= (1.0)))) === 0))) { goto B99; }
if (((((int)(($l20 <= (1000.0)))) === 0))) { goto B99; }
$l20 = (namespace\f374($l20, 100.0, 900.0));
namespace\__storeI3216($l0 + 3012, (($l20 != $l20)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l20, (0.0))), (65535.0))))));
goto B694;
B998:
$t2818 = namespace\__loadI32($l7 + 4720);
$t2819 = namespace\__loadI64($l7 + 4736);
namespace\f346($t2818, 0, $t2819);
goto B99;
B997:
if ((($l11 !== 12))) { goto B10329; }
if (((namespace\f21($l14, 1053523, 12)))) { goto B10329; }
namespace\__storeI32($l0 + 3028, (namespace\__loadI32($l1 + 3028)));
goto B694;
B10329:
$t2824 = namespace\__loadI32($l1 + 3028);
$t2825 = namespace\__loadI328U($l0 + 3119);
$l8 = (F1066::run($l3, $t2824, $t2825));
if (((($l8 & 255) !== 1))) { goto B99; }
namespace\__storeI6432($l0 + 3028, (($l8 >> 8) & 72057594037927935));
goto B694;
B996:
if ((($l11 !== 4))) { goto B10348; }
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B10348; }
$l4 = ($l0 + 1904) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1920)) === 0))) { goto B10355; }
namespace\f85((namespace\__loadI6432U($l4)));
B10355:
namespace\__zero24($l4);
goto B694;
B10348:
namespace\__zero24($l7 + 10488);
namespace\f65(($l7 + 664) & 0xFFFFFFFF, $l3);
namespace\__storeI64($l7 + 10480, (namespace\__loadI64($l7 + 680)));
namespace\__storeI64($l7 + 10472, (namespace\__loadI64($l7 + 672)));
namespace\__storeI64($l7 + 10464, (namespace\__loadI64($l7 + 664)));
F884::run(($l7 + 640) & 0xFFFFFFFF, ($l7 + 10464) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 656));
namespace\__storeI64($l7 + 9376, $l8);
$l11 = (namespace\__loadI64($l7 + 648));
namespace\__storeI64($l7 + 9368, $l11);
namespace\__storeI32($l7 + 9364, (namespace\__loadI32($l7 + 644)));
$l2 = (namespace\__loadI32($l7 + 640));
namespace\__storeI32($l7 + 9360, $l2);
$l4 = 0;
$l9 = (int)(($l8 < -6917529027641081856));
if ((((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l11) !== 4))) { goto B10390; }
$l4 = (int)(((namespace\__loadI32((($l9) ? (($l7 + 9360) & 0xFFFFFFFF) : $l2))) === 1701736302));
B10390:
if ((($l8 < 1))) { goto B10397; }
namespace\f64(($l7 + 9360) & 0xFFFFFFFF);
B10397:
$l8 = (namespace\__loadI64($l7 + 10480));
if (($l4)) { goto B10405; }
$t2846 = namespace\__loadI64($l7 + 10472);
$l15 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t2846;
if ((($l15 !== 0))) { goto B10404; }
B10405:
if ((($l8 < 1))) { goto B104; }
namespace\f64(($l7 + 10464) & 0xFFFFFFFF);
goto B104;
B10404:
$l10 = ((($l7 + 10000) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ((($l7 + 9776) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l1 = ((($l7 + 9720) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l3 = ((($l7 + 9440) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = ((($l7 + 9384) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l12 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l8 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B10433; }
$t2850 = namespace\__loadI32($l7 + 10464);
$l2 = (((namespace\__loadI64($l7 + 10480)) < -6917529027641081856)) ? (($l7 + 10464) & 0xFFFFFFFF) : $t2850;
$l4 = ($l2 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 !== $l8))) { goto B10442; }
$l8 = $l15;
goto B10432;
B10442:
$l11 = (namespace\__loadI648U($l4));
if ((((32 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10432; }
if (((((((namespace\__shru64(4294981120, $l11)) & 0xFFFFFFFF)) & 1) === 0))) { goto B10432; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B10433:
if ((((namespace\__loadI64($l7 + 10480)) >= 1))) { goto B10431; }
goto B10429;
B10432:
$l16 = ((($l8 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : $l8;
$l4 = ($l2 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (int)(($l16 === $l11));
if (($l9)) { goto B10467; }
$l2 = (namespace\__loadI328U($l4));
if ((($l2 === 40))) { goto B10473; }
if ((($l2 > 32))) { goto B10478; }
if (((((namespace\__shru64(4294981120, $l2)) & 0xFFFFFFFF)) & 1)) { goto B10473; }
B10478:
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
B10473:
break;
}
$l16 = $l11;
B10467:
namespace\f67(($l7 + 616) & 0xFFFFFFFF, ($l7 + 10464) & 0xFFFFFFFF, $l8, $l16);
$l8 = (namespace\__loadI64($l7 + 632));
namespace\__storeI64($l7 + 10352, $l8);
namespace\__storeI64($l7 + 10344, (namespace\__loadI64($l7 + 624)));
namespace\__storeI64($l7 + 10336, (namespace\__loadI64($l7 + 616)));
F884::run(($l7 + 592) & 0xFFFFFFFF, ($l7 + 10336) & 0xFFFFFFFF);
$l70 = (namespace\__loadI64($l7 + 608));
namespace\__storeI64($l7 + 10456, $l70);
namespace\__storeI64($l7 + 10448, (namespace\__loadI64($l7 + 600)));
namespace\__storeI64($l7 + 10440, (namespace\__loadI64($l7 + 592)));
if ((($l8 < 1))) { goto B10508; }
namespace\f64(($l7 + 10336) & 0xFFFFFFFF);
B10508:
if (($l9)) { goto B10513; }
$t2871 = namespace\__loadI32($l7 + 10464);
$l4 = (((((namespace\__loadI64($l7 + 10480)) < -6917529027641081856)) ? (($l7 + 10464) & 0xFFFFFFFF) : $t2871) + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l4)) === 40))) { goto B10430; }
B10513:
if ((($l70 < 1))) { goto B10523; }
namespace\f64(($l7 + 10440) & 0xFFFFFFFF);
B10523:
if ((((namespace\__loadI64($l7 + 10480)) < 1))) { goto B10429; }
B10431:
namespace\f64(($l7 + 10464) & 0xFFFFFFFF);
goto B10429;
B10430:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l11 = ((($l16 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : $l16;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l2 = 0;
$l8 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 !== $l8))) { goto B10542; }
$l63 = $l11;
goto B10427;
B10542:
$l9 = (namespace\__loadI328U($l4));
if ((($l9 !== 41))) { goto B10548; }
if (($l2)) { goto B10548; }
$l63 = $l8;
goto B10427;
B10548:
$t2882 = ($l9 + 4294967256) & 0xFFFFFFFF;
if ($t2882 === 0) { goto B10560; } elseif ($t2882 === 1) { goto B10559; } else { goto B10558; }
B10560:
$l2 = ($l2 + 1) & 0xFFFFFFFF;
if (($l2)) { goto B10558; }
namespace\f45(9434904, 133);
namespace\__trap();
B10559:
$l9 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ((($l9 > $l2))) { goto B10428; }
$l2 = $l9;
B10558:
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B10429:
$l8 = (namespace\__loadI64($l7 + 10504));
$l4 = (namespace\__loadI32($l7 + 10488));
$l11 = (namespace\__loadI64($l7 + 10496));
if (((((int)(($l11 === 0))) === 0))) { goto B10584; }
$l9 = 0;
if ((($l8 === 0))) { goto B99; }
namespace\f85($l4);
goto B99;
B10584:
$l2 = (namespace\__loadI32($l7 + 10492));
if ((((namespace\__loadI64($l0 + 1920)) === 0))) { goto B10597; }
namespace\f85((namespace\__loadI6432U($l0 + 1904)));
B10597:
namespace\__storeI64($l0 + 1920, $l8);
namespace\__storeI64($l0 + 1912, $l11);
namespace\__storeI32($l0 + 1908, $l2);
namespace\__storeI32($l0 + 1904, $l4);
goto B694;
B10428:
namespace\f45(9434904, 144);
namespace\__trap();
B10427:
namespace\f67(($l7 + 568) & 0xFFFFFFFF, ($l7 + 10464) & 0xFFFFFFFF, $l16, $l63);
namespace\__storeI64($l7 + 10432, (namespace\__loadI64($l7 + 584)));
namespace\__storeI64($l7 + 10424, (namespace\__loadI64($l7 + 576)));
namespace\__storeI64($l7 + 10416, (namespace\__loadI64($l7 + 568)));
F1024::run(($l7 + 9336) & 0xFFFFFFFF, ($l7 + 10416) & 0xFFFFFFFF, 44);
$l4 = (int)(($l11 !== $l8));
if ((((namespace\__loadI64($l7 + 10432)) < 1))) { goto B10622; }
namespace\f64(($l7 + 10416) & 0xFFFFFFFF);
B10622:
$l8 = $l4;
$l16 = (namespace\__loadI64($l7 + 9352));
$l11 = (namespace\__loadI64($l7 + 9344));
$l4 = (namespace\__loadI32($l7 + 9336));
$l2 = (namespace\f63(1218680, ($l7 + 10440) & 0xFFFFFFFF));
if ((($l70 < 1))) { goto B10637; }
namespace\f64(($l7 + 10440) & 0xFFFFFFFF);
B10637:
$l8 = (\is_int($v64 = $l63 + $l8) ? $v64 : namespace\__add64($l63, $l8));
$t2904 = $l2;
if ($t2904 === 0) { goto B10674; } elseif ($t2904 === 1) { goto B10672; } elseif ($t2904 === 2) { goto B10672; } elseif ($t2904 === 3) { goto B10671; } elseif ($t2904 === 4) { goto B10671; } elseif ($t2904 === 5) { goto B10671; } elseif ($t2904 === 6) { goto B10670; } elseif ($t2904 === 7) { goto B10669; } elseif ($t2904 === 8) { goto B10669; } elseif ($t2904 === 9) { goto B10669; } elseif ($t2904 === 10) { goto B10667; } elseif ($t2904 === 11) { goto B10664; } elseif ($t2904 === 12) { goto B10675; } elseif ($t2904 === 13) { goto B10663; } elseif ($t2904 === 14) { goto B10662; } elseif ($t2904 === 15) { goto B10670; } elseif ($t2904 === 16) { goto B10668; } elseif ($t2904 === 17) { goto B10661; } elseif ($t2904 === 18) { goto B10665; } elseif ($t2904 === 19) { goto B10665; } elseif ($t2904 === 20) { goto B10660; } else { goto B10643; }
B10675:
if ((((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10673; }
goto B10643;
B10674:
if ((($l11 === 0))) { goto B10643; }
B10673:
F888::run(($l7 + 9312) & 0xFFFFFFFF, $l4, $l6);
$t2907 = namespace\__loadF64($l7 + 9328);
$l2 = (namespace\__loadI328U($l7 + 9312));
$l21 = ($l2) ? $t2907 : (0.0);
$t2909 = namespace\__loadF64($l7 + 9320);
$l74 = ($l2) ? $t2909 : (0.0);
if ((($l11 === 1))) { goto B10659; }
F888::run(($l7 + 9288) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
namespace\f346($l4, $l11, $l16);
$l20 = 0.0;
$l19 = 0.0;
if ((((namespace\__loadI328U($l7 + 9288)) === 0))) { goto B10644; }
$l19 = (namespace\__loadF64($l7 + 9304));
$l20 = (namespace\__loadF64($l7 + 9296));
goto B10644;
B10672:
if ((($l11 === 0))) { goto B10654; }
F888::run(($l7 + 10392) & 0xFFFFFFFF, $l4, $l6);
namespace\f346($l4, $l11, $l16);
if ((((namespace\__loadI328U($l7 + 10392)) !== 1))) { continue 1; }
$l20 = (namespace\__loadF64($l7 + 10408));
$l19 = (namespace\__loadF64($l7 + 10400));
if ((($l2 !== 1))) { goto B10719; }
namespace\__storeI64($l7 + 8416, 0);
namespace\__storeF64($l7 + 8408, $l20);
namespace\__storeI64($l7 + 8400, 0);
namespace\__storeF64($l7 + 8392, $l19);
namespace\__storeI328($l7 + 8384, 0);
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
continue 1;
B10719:
namespace\__storeF64($l7 + 8856, $l20);
namespace\__storeI64($l7 + 8848, 0);
namespace\__storeF64($l7 + 8840, $l19);
namespace\__storeI64($l7 + 8832, 0);
namespace\__storeI328($l7 + 8824, 0);
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
continue 1;
B10671:
if ((($l11 === 0))) { goto B10654; }
F887::run(($l7 + 264) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 264)) !== 1))) { goto B10643; }
$l20 = (namespace\__loadF64($l7 + 272));
if ((($l2 !== 3))) { goto B10658; }
if ((($l11 === 1))) { goto B10748; }
F887::run(($l7 + 248) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l19 = (namespace\__loadF64($l7 + 256));
$l63 = (namespace\__loadI64($l7 + 248));
namespace\f346($l4, $l11, $l16);
$l19 = (($l63 === 0)) ? $l20 : $l19;
goto B10645;
B10748:
namespace\f346($l4, 1, $l16);
$l19 = $l20;
goto B10645;
B10670:
if ((($l11 === 0))) { goto B10654; }
F883::run(($l7 + 280) & 0xFFFFFFFF, $l4);
$l70 = (namespace\__loadI64($l7 + 288));
$l63 = (namespace\__loadI64($l7 + 280));
namespace\f346($l4, $l11, $l16);
if ((($l63 !== 1))) { continue 1; }
namespace\__storeI328($l7 + 10280, 2);
namespace\__storeI64($l7 + 10288, $l70);
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
continue 1;
B10669:
if ((($l11 === 0))) { goto B10654; }
F883::run(($l7 + 312) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 312)) !== 1))) { goto B10643; }
$l63 = (namespace\__loadI64($l7 + 320));
if ((($l2 !== 7))) { goto B10787; }
if ((($l11 === 1))) { goto B10657; }
F883::run(($l7 + 296) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l71 = (namespace\__loadI64($l7 + 304));
$l70 = (namespace\__loadI64($l7 + 296));
namespace\f346($l4, $l11, $l16);
if ((($l70 !== 1))) { goto B10646; }
namespace\__storeI64($l7 + 10232, $l63);
namespace\__storeI328($l7 + 10224, 3);
namespace\__storeI64($l7 + 10240, $l71);
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10224) & 0xFFFFFFFF);
continue 1;
B10787:
namespace\f346($l4, $l11, $l16);
if ((($l2 !== 9))) { goto B10646; }
namespace\__storeI64($l7 + 10176, $l63);
namespace\__storeI328($l7 + 10168, 5);
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10168) & 0xFFFFFFFF);
continue 1;
B10668:
if ((!((15 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10643; }
goto B10666;
B10667:
if ((!((5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10643; }
B10666:
F887::run(($l7 + 408) & 0xFFFFFFFF, $l4);
$l20 = (namespace\__loadF64($l7 + 416));
$l70 = (namespace\__loadI64($l7 + 408));
F887::run(($l7 + 392) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l19 = (namespace\__loadF64($l7 + 400));
$l71 = (namespace\__loadI64($l7 + 392));
$l2 = (int)(($l2 === 10));
$l9 = ($l4 + (($l2) ? 48 : 96)) & 0xFFFFFFFF;
F887::run(($l7 + 376) & 0xFFFFFFFF, $l9);
$l21 = (namespace\__loadF64($l7 + 384));
$l72 = (namespace\__loadI64($l7 + 376));
F887::run(($l7 + 360) & 0xFFFFFFFF, ($l9 + 24) & 0xFFFFFFFF);
$l63 = ($l2) ? 4 : 12;
if ((!(($l63 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10656; }
$l65 = (namespace\__loadI64($l7 + 360));
$l74 = (namespace\__loadF64($l7 + 368));
F887::run(($l7 + 344) & 0xFFFFFFFF, ($l4 + (namespace\__mul32((($l63 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l63 = $l63 | 1;
if ((!(($l63 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10655; }
$l59 = (namespace\__loadI64($l7 + 352));
$l62 = (namespace\__loadI64($l7 + 344));
F887::run(($l7 + 328) & 0xFFFFFFFF, ($l4 + (namespace\__mul32((($l63 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l63 = (namespace\__loadI64($l7 + 328));
$l78 = (namespace\__loadF64($l7 + 336));
namespace\f346($l4, $l11, $l16);
namespace\__storeF64($l7 + 10096, (($l62 === 0)) ? (0.0) : ((\unpack('e', \pack('q', $l59))[1]) * (0.75)));
namespace\__storeF64($l7 + 10088, (($l65 === 0)) ? (1.0) : $l74);
namespace\__storeF64($l7 + 10080, (($l72 === 0)) ? (0.0) : $l21);
namespace\__storeF64($l7 + 10072, (($l71 === 0)) ? (0.0) : $l19);
namespace\__storeF64($l7 + 10064, (($l70 === 0)) ? (1.0) : $l20);
namespace\__storeI328($l7 + 10056, 6);
namespace\__storeF64($l7 + 10104, (($l63 === 0)) ? (0.0) : ($l78 * (0.75)));
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10056) & 0xFFFFFFFF);
continue 1;
B10665:
if ((($l11 === 0))) { goto B10654; }
F883::run(($l7 + 488) & 0xFFFFFFFF, $l4);
$l70 = (namespace\__loadI64($l7 + 496));
$l63 = (namespace\__loadI64($l7 + 488));
namespace\f346($l4, $l11, $l16);
if ((($l63 !== 1))) { continue 1; }
if (((($l12 & 1) === 0))) { goto B10880; }
namespace\__storeI64($l7 + 9672, $l70);
namespace\__storeI328($l7 + 9664, (($l2 === 18)) ? 8 : 9);
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9664) & 0xFFFFFFFF);
$l12 = 1;
continue 1;
B10880:
$l20 = (F219::run((\unpack('e', \pack('q', $l70))[1]) * (0.017453292519943295)));
namespace\__storeI328($l7 + 9608, 1);
$l4 = (int)(($l2 === 18));
namespace\__storeF64($l7 + 9624, ($l4) ? $l20 : (1.0));
namespace\__storeF64($l7 + 9616, ($l4) ? (1.0) : $l20);
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9608) & 0xFFFFFFFF);
$l12 = 0;
continue 1;
B10664:
if ((($l11 === 0))) { goto B10654; }
F889::run(($l7 + 10360) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 10360)) === 0))) { goto B10648; }
namespace\f346($l4, $l11, $l16);
goto B10647;
B10663:
if ((($l11 === 0))) { goto B10654; }
F887::run(($l7 + 440) & 0xFFFFFFFF, $l4);
$l63 = (namespace\__loadI64($l7 + 440));
namespace\f346($l4, $l11, $l16);
if ((($l63 === 0))) { continue 1; }
namespace\__storeI64($l7 + 9960, 4607182418800017408);
namespace\__storeI64($l7 + 9952, 4607182418800017408);
namespace\__storeI328($l7 + 9944, 1);
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9944) & 0xFFFFFFFF);
continue 1;
B10662:
if ((!((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10643; }
F887::run(($l7 + 472) & 0xFFFFFFFF, $l4);
$l20 = (namespace\__loadF64($l7 + 480));
$l63 = (namespace\__loadI64($l7 + 472));
F887::run(($l7 + 456) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l19 = (namespace\__loadF64($l7 + 464));
$l70 = (namespace\__loadI64($l7 + 456));
namespace\f346($l4, $l11, $l16);
namespace\__storeF64($l7 + 9896, (($l63 === 0)) ? (1.0) : $l20);
namespace\__storeI328($l7 + 9888, 1);
namespace\__storeF64($l7 + 9904, (($l70 === 0)) ? (1.0) : $l19);
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9888) & 0xFFFFFFFF);
continue 1;
B10661:
if ((($l11 === 0))) { goto B10654; }
F889::run(($l7 + 10360) & 0xFFFFFFFF, $l4, $l6);
namespace\f346($l4, $l11, $l16);
if ((((namespace\__loadI328U($l7 + 10360)) !== 1))) { goto B10649; }
if ((((namespace\__loadI328U($l7 + 10384)) !== 1))) { goto B10948; }
$l20 = (namespace\__loadF64($l7 + 10368));
if ((($l20 > (0.0)))) { goto B10650; }
B10948:
namespace\__storeI64($l14, 0);
namespace\__storeI64($l14 + 8, 0);
namespace\__storeI64($l14 + 16, 0);
namespace\__storeI64($l14 + 24, 0);
namespace\__storeI328($l7 + 9776, 0);
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9776) & 0xFFFFFFFF);
$l12 = 1;
continue 1;
B10660:
if ((!((3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10643; }
F887::run(($l7 + 552) & 0xFFFFFFFF, $l4);
$l74 = (namespace\__loadF64($l7 + 560));
$l70 = (namespace\__loadI64($l7 + 552));
F887::run(($l7 + 536) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l20 = (namespace\__loadF64($l7 + 544));
$l71 = (namespace\__loadI64($l7 + 536));
F887::run(($l7 + 520) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$l78 = (namespace\__loadF64($l7 + 528));
$l72 = (namespace\__loadI64($l7 + 520));
F883::run(($l7 + 504) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$l19 = (namespace\__loadF64($l7 + 512));
$l63 = (namespace\__loadI64($l7 + 504));
namespace\f346($l4, $l11, $l16);
if ((($l63 !== 1))) { continue 1; }
$l21 = (($l71 === 0)) ? (0.0) : $l20;
$l20 = (($l72 === 0)) ? (0.0) : $l78;
$l74 = (($l70 === 0)) ? (0.0) : $l74;
$l4 = (int)(($l74 != (0.0)));
if (($l4)) { goto B10993; }
if ((($l21 != (0.0)))) { goto B10993; }
if ((($l20 != (0.0)))) { goto B10651; }
B10993:
$l78 = (($l74 * $l74) + ($l21 * $l21)) + ($l20 * $l20);
if ((($l20 != (0.0)))) { goto B10652; }
if ((($l78 > (0.0)))) { goto B10653; }
goto B10652;
B10659:
namespace\f346($l4, 1, $l16);
$l20 = 0.0;
$l19 = 0.0;
goto B10644;
B10658:
namespace\f346($l4, $l11, $l16);
$l4 = (int)(($l2 === 4));
$l19 = ($l4) ? (1.0) : $l20;
$l20 = ($l4) ? $l20 : (1.0);
goto B10645;
B10657:
namespace\f346($l4, 1, $l16);
goto B10646;
B10656:
namespace\f48(9434904, 438);
namespace\__trap();
B10655:
namespace\f48(9434904, 447);
namespace\__trap();
B10654:
namespace\f346($l4, 0, $l16);
continue 1;
B10653:
if ((($l12 | ($l4 & ((int)(($l21 != (0.0)))))) & 1)) { goto B10652; }
$l20 = (F219::run($l19 * (0.017453292519943295)));
namespace\__storeI328($l7 + 9496, 1);
$l4 = (int)(($l74 == (0.0)));
namespace\__storeF64($l7 + 9512, ($l4) ? (1.0) : $l20);
namespace\__storeF64($l7 + 9504, ($l4) ? $l20 : (1.0));
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9496) & 0xFFFFFFFF);
$l12 = 0;
continue 1;
B10652:
if ((($l78 != (0.0)))) { goto B11045; }
namespace\__storeI64($l3, 0);
namespace\__storeI64($l3 + 8, 0);
namespace\__storeI64($l3 + 16, 0);
namespace\__storeI64($l3 + 24, 0);
namespace\__storeI328($l7 + 9440, 0);
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9440) & 0xFFFFFFFF);
continue 1;
B11045:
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
$t3005 = $l78 + $l78;
$l78 = $l81 * $l82;
namespace\__storeF64($l7 + 9416, (1.0) - ($t3005 * $l78));
$l19 = namespace\__fdiv($l21, $l19);
$l21 = ($l19 * $l19) + $l83;
namespace\__storeF64($l7 + 9392, (1.0) - (($l21 + $l21) * $l78));
$l19 = ($l74 * $l19) * $l78;
$l20 = $l20 * ($l79 * $l80);
$l21 = $l19 - $l20;
namespace\__storeF64($l7 + 9408, $l21 + $l21);
$l20 = $l20 + $l19;
namespace\__storeF64($l7 + 9400, $l20 + $l20);
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9384) & 0xFFFFFFFF);
continue 1;
B10651:
namespace\__storeI328($l7 + 9552, 2);
namespace\__storeF64($l7 + 9560, (($l20 < (0.0))) ? (-$l19) : $l19);
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9552) & 0xFFFFFFFF);
continue 1;
B10650:
namespace\__storeF64($l7 + 9840, $l20);
namespace\__storeI328($l7 + 9832, 7);
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF);
$l12 = 1;
continue 1;
B10649:
namespace\__storeI64($l1, 0);
namespace\__storeI64($l1 + 8, 0);
namespace\__storeI64($l1 + 16, 0);
namespace\__storeI64($l1 + 24, 0);
namespace\__storeI328($l7 + 9720, 0);
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9720) & 0xFFFFFFFF);
$l12 = 1;
continue 1;
B10648:
F887::run(($l7 + 424) & 0xFFFFFFFF, $l4);
$l63 = (namespace\__loadI64($l7 + 424));
namespace\f346($l4, $l11, $l16);
if ((($l63 === 0))) { continue 1; }
B10647:
namespace\__storeI64($l10, 0);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI64($l10 + 16, 0);
namespace\__storeI64($l10 + 24, 0);
namespace\__storeI328($l7 + 10000, 0);
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF);
continue 1;
B10646:
namespace\__storeI64($l7 + 10120, $l63);
namespace\__storeI328($l7 + 10112, 4);
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
continue 1;
B10645:
namespace\__storeF64($l7 + 9240, $l19);
namespace\__storeF64($l7 + 9232, $l20);
namespace\__storeI328($l7 + 9224, 1);
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
continue 1;
B10644:
namespace\__storeF64($l7 + 5288, $l19);
namespace\__storeF64($l7 + 5280, $l21);
namespace\__storeF64($l7 + 5272, $l20);
namespace\__storeF64($l7 + 5264, $l74);
namespace\__storeI328($l7 + 5256, 0);
F890::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF);
continue 1;
B10643:
namespace\f346($l4, $l11, $l16);
continue 1;
}
B995:
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B994; }
$l4 = ($l0 + 1784) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1800)) === 0))) { goto B11150; }
namespace\f85((namespace\__loadI6432U($l4)));
B11150:
namespace\__zero24($l4);
goto B694;
B994:
$l9 = 0;
$t3013 = namespace\__loadI32($l0 + 3028);
F1100::run(($l7 + 4744) & 0xFFFFFFFF, $l3, $t3013, $l6, 0);
if (((((int)(((namespace\__loadI64($l7 + 4752)) === 0))) === 0))) { goto B11165; }
if ((((namespace\__loadI64($l7 + 4760)) === 0))) { goto B99; }
namespace\f85((namespace\__loadI6432U($l7 + 4744)));
goto B99;
B11165:
$l4 = ($l0 + 1784) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1800)) === 0))) { goto B11177; }
namespace\f85((namespace\__loadI6432U($l4)));
B11177:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4760)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 4752)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 4744)));
goto B694;
B993:
F1110::run($l0, $l12, $l3, $l6);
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
namespace\f346($l4, $l11, $l8);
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
if (((((namespace\f885($l4, 1244712)) & 1) === 0))) { goto B984; }
$l8 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if (((($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B983; }
namespace\f67(($l7 + 176) & 0xFFFFFFFF, $l4, 10, $l8);
$l8 = (namespace\__loadI64($l7 + 192));
namespace\__storeI64($l7 + 3328, $l8);
namespace\__storeI64($l7 + 3320, (namespace\__loadI64($l7 + 184)));
namespace\__storeI64($l7 + 3312, (namespace\__loadI64($l7 + 176)));
F1024::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 3312) & 0xFFFFFFFF, 44);
if ((($l8 < 1))) { goto B11277; }
namespace\f64(($l7 + 3312) & 0xFFFFFFFF);
B11277:
$l8 = (namespace\__loadI64($l7 + 5272));
$l4 = (namespace\__loadI32($l7 + 5256));
$l11 = (namespace\__loadI64($l7 + 5264));
if ((($l11 !== 2))) { goto B982; }
$l11 = (namespace\__loadI64($l4 + 16));
$t3061 = namespace\__loadI64($l4 + 8);
$l2 = (int)(($l11 < -6917529027641081856));
if ((((($l2) ? (((($l11 >> 56) & 255)) & 31) : $t3061) !== 4))) { goto B981; }
$t3063 = namespace\__loadI32($l4);
if ((((namespace\__loadI32((($l2) ? $l4 : $t3063))) !== 1869903201))) { goto B981; }
$l11 = (namespace\__loadI64((($l4 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l7 + 4976, $l11);
namespace\__storeI64($l7 + 4968, (namespace\__loadI64((($l4 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l7 + 4960, (namespace\__loadI64((($l4 + 24) & 0xFFFFFFFF))));
if ((($l11 > 0))) { goto B11308; }
if ((($l11 !== -5764607523034234880))) { goto B11307; }
B11308:
namespace\f73(($l7 + 4960) & 0xFFFFFFFF);
B11307:
namespace\f346($l4, 2, $l8);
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
F1111::run(($l7 + 160) & 0xFFFFFFFF, ($l7 + 4960) & 0xFFFFFFFF, ($l7 + 3296) & 0xFFFFFFFF, $l20);
if ((((namespace\__loadI64($l7 + 160)) === 0))) { goto B11335; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 3048) & 0xFFFFFFFF, ($l7 + 4960) & 0xFFFFFFFF, 80);
$l9 = 1;
if ((((namespace\__loadI328U($l0 + 336)) !== 1))) { goto B11341; }
F916::run(($l0 + 336) & 0xFFFFFFFF);
B11341:
namespace\__storeI328($l0 + 336, 1);
namespace\__copy($__bloodpdfEngineM, ($l0 + 337) & 0xFFFFFFFF, ($l7 + 3041) & 0xFFFFFFFF, 87);
namespace\__storeI328($l0 + 1488, 0);
namespace\__storeI64($l0 + 1480, 0);
namespace\__storeI64($l0 + 1472, 0);
goto B99;
B11335:
namespace\f64(($l7 + 4960) & 0xFFFFFFFF);
goto B978;
B984:
$l9 = 0;
F1055::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6, 0);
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
namespace\f346($l4, $l11, $l8);
goto B978;
B981:
namespace\f346($l4, 2, $l8);
goto B978;
B980:
F916::run($l4);
B979:
namespace\__storeI328($l4, 0);
goto B99;
B978:
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B11395; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B11395:
namespace\__storeI64($l0 + 1296, 0);
namespace\__storeI64($l0 + 1288, 11);
$l9 = 0;
namespace\__storeI32($l0 + 1284, 0);
namespace\__storeI32($l0 + 1280, 1089975);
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
if (((($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B11560; }
namespace\f67(($l7 + 120) & 0xFFFFFFFF, $l4, 0, $l8);
$l8 = (namespace\__loadI64($l7 + 136));
namespace\__storeI64($l7 + 3352, $l8);
namespace\__storeI64($l7 + 3344, (namespace\__loadI64($l7 + 128)));
namespace\__storeI64($l7 + 3336, (namespace\__loadI64($l7 + 120)));
F887::run(($l7 + 104) & 0xFFFFFFFF, ($l7 + 3336) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l7 + 112));
$l11 = (namespace\__loadI64($l7 + 104));
if ((($l8 < 1))) { goto B11577; }
namespace\f64(($l7 + 3336) & 0xFFFFFFFF);
B11577:
if ((($l11 !== 1))) { goto B99; }
namespace\__storeF64($l0 + 2792, (namespace\f374(namespace\__fdiv((\unpack('e', \pack('q', $l15))[1]), (100.0)), 0.0, 1.0)));
goto B694;
B11560:
namespace\f45(247901176, 789);
namespace\__trap();
B957:
if ((((namespace\__loadI32($l14)) !== 1869903201))) { goto B956; }
namespace\__storeI32($l0 + 2984, 2294967296);
goto B694;
B956:
$l8 = (F1029::run($l4));
if (((($l8 & 255) !== 1))) { goto B99; }
namespace\__storeI6432($l0 + 2984, (($l8 >> 32) & 4294967295));
goto B694;
B955:
namespace\__storeI328($l0 + 3040, $l4);
$t3161 = namespace\__loadI328U($l0 + 3039);
namespace\__storeI328($l0 + 3038, ($l4) ? $l4 : $t3161);
goto B694;
B954:
$l2 = (F1054::run($l4)) & 255;
if ((($l2 === 5))) { goto B11611; }
if ((($l8 !== 2))) { goto B11610; }
$l10 = (F1054::run(($l4 + 24) & 0xFFFFFFFF));
$t3166 = namespace\__loadI64($l7 + 5104);
namespace\f346($l4, 2, $t3166);
$l4 = $l10 & 255;
if ((($l4 !== 5))) { goto B11609; }
goto B99;
B11611:
$t3168 = namespace\__loadI64($l7 + 5104);
namespace\f346($l4, $l8, $t3168);
goto B99;
B11610:
$t3169 = namespace\__loadI64($l7 + 5104);
namespace\f346($l4, $l8, $t3169);
$l4 = $l2;
B11609:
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
if (((((namespace\f885($l4, 1244712)) & 1) === 0))) { goto B950; }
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
if ((($l8 < 1))) { goto B11668; }
namespace\f64(($l7 + 3128) & 0xFFFFFFFF);
B11668:
$l8 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if (((($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B949; }
namespace\f67(($l7 + 32) & 0xFFFFFFFF, ($l7 + 3384) & 0xFFFFFFFF, 8, $l8);
$l16 = (namespace\__loadI64($l7 + 48));
namespace\__storeI64($l7 + 3376, $l16);
namespace\__storeI64($l7 + 3368, (namespace\__loadI64($l7 + 40)));
namespace\__storeI64($l7 + 3360, (namespace\__loadI64($l7 + 32)));
if ((($l15 < 1))) { goto B11684; }
namespace\f64(($l7 + 3384) & 0xFFFFFFFF);
B11684:
namespace\f65(($l7 + 8) & 0xFFFFFFFF, ($l7 + 3360) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 24));
$l8 = (namespace\__loadI64($l7 + 16));
$l2 = (namespace\__loadI32($l7 + 12));
$l4 = (namespace\__loadI32($l7 + 8));
if ((($l16 < 1))) { goto B11698; }
namespace\f64(($l7 + 3360) & 0xFFFFFFFF);
B11698:
namespace\__storeI32($l7 + 5116, $l2);
namespace\__storeI32($l7 + 5112, $l4);
namespace\__storeI64($l7 + 5128, $l11);
namespace\__storeI64($l7 + 5120, $l8);
$l2 = (int)(($l11 < -6917529027641081856));
$l8 = ($l2) ? (((($l11 >> 56) & 255)) & 31) : $l8;
if ((($l8 === 0))) { goto B11708; }
$l4 = ($l2) ? (($l7 + 5112) & 0xFFFFFFFF) : $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B11707; }
$l2 = (namespace\__loadI328U($l4));
if ((((int)(($l2 < 33))) & (((namespace\__shru64(4294981120, $l2)) & 0xFFFFFFFF)))) { goto B11708; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
if (((($l2 & 254) !== 40))) { continue 1; }
break;
}
B11708:
if ((($l11 < 1))) { goto B99; }
namespace\f64(($l7 + 5112) & 0xFFFFFFFF);
goto B99;
B11707:
namespace\__storeI328($l0 + 3036, 0);
$l4 = ($l0 + 2576) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2592)) < 1))) { goto B11736; }
namespace\f64($l4);
B11736:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 5128)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 5120)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 5112)));
goto B694;
B950:
$l9 = 0;
$l4 = (namespace\f63(1219928, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
if ((((namespace\__loadI64($l0 + 2592)) < 1))) { goto B11755; }
namespace\f64(($l0 + 2576) & 0xFFFFFFFF);
B11755:
namespace\__storeI64($l0 + 2580, 0);
namespace\__storeI32($l0 + 2576, 1097744);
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
$l2 = (namespace\__loadI328U($l4 + 1220144));
B945:
namespace\__storeI328($l0 + 3035, $l2);
goto B694;
B866:
$l9 = (F1076::run($l0, $l4, $l3, 1, $l6));
goto B99;
B802:
if ((($l11 !== 4))) { goto B693; }
if ((((namespace\__loadI32($l14)) !== 1701736302))) { goto B693; }
if ((((namespace\__loadI64($l0 + 1320)) < 1))) { goto B11807; }
namespace\f64(($l0 + 1304) & 0xFFFFFFFF);
B11807:
namespace\__storeI64($l0 + 1308, 0);
namespace\__storeI32($l0 + 1304, 1097744);
namespace\__storeI64($l0 + 1316, 0);
namespace\__storeI32($l0 + 1324, 0);
B694:
$l9 = 1;
goto B99;
B693:
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B11821; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B11821:
namespace\__storeI64($l0 + 1296, 0);
namespace\__storeI64($l0 + 1288, 11);
$l9 = 0;
namespace\__storeI32($l0 + 1284, 0);
namespace\__storeI32($l0 + 1280, 1058422);
goto B99;
B692:
namespace\f64(($l7 + 3824) & 0xFFFFFFFF);
goto B103;
B105:
F889::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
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
$t3230 = namespace\__loadI64($l4 + 8);
$l2 = (int)(($l8 < -6917529027641081856));
$l8 = namespace\__add64((($l2) ? (((($l8 >> 56) & 255)) & 31) : $t3230), -5);
if ((((2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B99; }
$t3232 = namespace\__loadI32($l4);
$l4 = ($l2) ? $l4 : $t3232;
$t3233 = ($l8 & 0xFFFFFFFF);
if ($t3233 === 0) { goto B11882; } elseif ($t3233 === 1) { goto B99; } elseif ($t3233 === 2) { goto B11881; } else { goto B11882; }
B11882:
$t3234 = namespace\__loadI6432U((($l4 + 1) & 0xFFFFFFFF));
$t3235 = namespace\__loadI6432U($l4);
$l8 = ($t3234 << (32 & 63)) | $t3235;
if ((($l8 === 7305798934770314355))) { goto B11880; }
if ((($l8 === 7308901756768840803))) { goto B11879; }
if ((($l8 === 8387236799033077365))) { goto B11880; }
goto B99;
B11881:
$t3239 = namespace\__loadI6432U((($l4 + 3) & 0xFFFFFFFF));
$t3240 = namespace\__loadI6432U($l4);
$l8 = ($t3239 << (32 & 63)) | $t3240;
if ((($l8 === 8388361560772865641))) { goto B11878; }
if ((($l8 !== 7809639177727340137))) { goto B99; }
B11880:
namespace\__storeI328($l0 + 3085, 0);
goto B100;
B11879:
$l9 = 1;
namespace\__storeI328($l0 + 3085, 1);
goto B99;
B11878:
namespace\__storeI328($l0 + 3085, (namespace\__loadI328U($l1 + 3085)));
B100:
$l9 = 1;
B99:
$__bloodpdfEngineG0 = ($l7 + 10816) & 0xFFFFFFFF;
return $l9;
}
}
